<?php

namespace Pterodactyl\Http\Controllers\Api\Client\Servers;

use Illuminate\Http\Response;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\Database;
use Pterodactyl\Facades\Activity;
use Pterodactyl\Models\Permission;
use Pterodactyl\Models\DatabaseHost;
use Pterodactyl\Models\AutomaticPhpMyAdmin;
use Pterodactyl\Exceptions\DisplayException;
use Illuminate\Http\Resources\Json\JsonResource;
use Pterodactyl\Services\Databases\DatabasePasswordService;
use Pterodactyl\Transformers\Api\Client\DatabaseTransformer;
use Pterodactyl\Services\Databases\DatabaseManagementService;
use Pterodactyl\Services\Databases\DeployServerDatabaseService;
use Pterodactyl\Http\Controllers\Api\Client\ClientApiController;
use Pterodactyl\Http\Requests\Api\Client\Servers\Databases\GetDatabasesRequest;
use Pterodactyl\Http\Requests\Api\Client\Servers\Databases\StoreDatabaseRequest;
use Pterodactyl\Http\Requests\Api\Client\Servers\Databases\DeleteDatabaseRequest;
use Pterodactyl\Http\Requests\Api\Client\Servers\Databases\RotatePasswordRequest;
use Pterodactyl\Http\Requests\Api\Client\Servers\Databases\GetTokenDatabaseRequest;

class DatabaseController extends ClientApiController
{
    /**
     * DatabaseController constructor.
     */
    public function __construct(
        private DeployServerDatabaseService $deployDatabaseService,
        private DatabaseManagementService $managementService,
        private DatabasePasswordService $passwordService,
    ) {
        parent::__construct();
    }

    /**
     * Return all the databases that belong to the given server.
     */
    public function index(GetDatabasesRequest $request, Server $server): array
    {
        return $this->fractal->collection($server->databases)
            ->transformWith($this->getTransformer(DatabaseTransformer::class))
            ->toArray();
    }

    /**
     * Create a new database for the given server and return it.
     *
     * @throws \Throwable
     * @throws \Pterodactyl\Exceptions\Service\Database\TooManyDatabasesException
     * @throws \Pterodactyl\Exceptions\Service\Database\DatabaseClientFeatureNotEnabledException
     */
    public function store(StoreDatabaseRequest $request, Server $server): array
    {
        $database = Activity::event('server:database.create')->transaction(function ($log) use ($request, $server) {
            if ($server->databases()->lockForUpdate()->count() >= $server->database_limit) {
                throw new DisplayException('Cannot create additional databases on this server: limit has been reached.');
            }

            $database = $this->deployDatabaseService->handle($server, $request->validated());

            $log->subject($database)->property('name', $database->database);

            return $database;
        });

        return $this->fractal->item($database)
            ->parseIncludes(['password'])
            ->transformWith($this->getTransformer(DatabaseTransformer::class))
            ->toArray();
    }

    /**
     * Rotates the password for the given server model and returns a fresh instance to
     * the caller.
     *
     * @throws \Throwable
     */
    public function rotatePassword(RotatePasswordRequest $request, Server $server, Database $database): array
    {
        Activity::event('server:database.rotate-password')
            ->subject($database)
            ->property('name', $database->database)
            ->transaction(fn () => $this->passwordService->handle($database));

        return $this->fractal->item($database->refresh())
            ->parseIncludes(['password'])
            ->transformWith($this->getTransformer(DatabaseTransformer::class))
            ->toArray();
    }

    /**
     * Removes a database from the server.
     *
     * @throws \Pterodactyl\Exceptions\Repository\RecordNotFoundException
     */
    public function delete(DeleteDatabaseRequest $request, Server $server, Database $database): Response
    {
        $this->managementService->delete($database);

        Activity::event('server:database.delete')
            ->subject($database)
            ->property('name', $database->database)
            ->log();

        return new Response('', Response::HTTP_NO_CONTENT);
    }

    /**
     * Create a one time login token for the phpMyAdmin installation that is
     * linked to this database host.
     */
    public function getToken(GetTokenDatabaseRequest $request, Server $server, Database $database): JsonResource
    {
        $user = $request->user();

        if (!$user->can(Permission::ACTION_DATABASE_READ, $server) || !$user->can(Permission::ACTION_DATABASE_UPDATE, $server)) {
            throw new \Illuminate\Auth\Access\AuthorizationException('You do not have permission to read or update this database.');
        }

        if (!$user->can(Permission::ACTION_DATABASE_VIEW_PASSWORD, $server)) {
            throw new \Illuminate\Auth\Access\AuthorizationException('You do not have permission to view this database password.');
        }

        $automatic_pma = AutomaticPhpMyAdmin::query()
            ->where('linked_database_host', $database->database_host_id)
            ->first()
            ?? AutomaticPhpMyAdmin::query()->whereNull('linked_database_host')->firstOrFail();

        if (!$automatic_pma->isReadyForToken()) {
            throw new DisplayException('This database cannot be opened in phpMyAdmin yet. Ask an administrator to complete the phpMyAdmin entry and use a strong encryption key and IV.');
        }

        $serverId = $automatic_pma->phpmyadmin_server_id;
        if (!$automatic_pma->linked_database_host) {
            $hostIds = DatabaseHost::query()->pluck('id')->toArray();
            $offset = array_search($database->database_host_id, $hostIds);
            $serverId += $offset === false ? 0 : $offset;
        }

        $payload = [
            'phpmyadmin_server_id' => $serverId,
            'database_username' => $database->username,
            'database_password' => $this->managementService->getPasswordFromDatabase($database),
        ];

        $encryption = openssl_encrypt(
            json_encode($payload),
            'AES-128-CTR',
            $automatic_pma->encryption_key,
            0,
            $automatic_pma->encryption_iv
        );

        Activity::event('server:database.view-on-phpmyadmin')
            ->subject($database)
            ->property('name', $database->database)
            ->log();

        return new JsonResource([
            'encryption' => $encryption,
            'url' => $automatic_pma->url,
            'cookie_domain' => $automatic_pma->cookie_domain,
            'cookie_name' => $automatic_pma->cookie_name,
        ]);
    }
}
