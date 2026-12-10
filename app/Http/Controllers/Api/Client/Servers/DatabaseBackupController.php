<?php

namespace Pterodactyl\Http\Controllers\Api\Client\Servers;

use Pterodactyl\Models\Server;
use Pterodactyl\Facades\Activity;
use Pterodactyl\Models\DatabaseBackup;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Pterodactyl\Services\Databases\DatabaseBackupService;
use Pterodactyl\Http\Controllers\Api\Client\ClientApiController;
use Pterodactyl\Http\Requests\Api\Client\Servers\Databases\GetDatabaseBackupsRequest;
use Pterodactyl\Http\Requests\Api\Client\Servers\Databases\DownloadDatabaseBackupRequest;

class DatabaseBackupController extends ClientApiController
{
    public function __construct(private DatabaseBackupService $backupService)
    {
        parent::__construct();
    }

    /**
     * List the automatic SQL dumps of the databases of this server.
     */
    public function index(GetDatabaseBackupsRequest $request, Server $server): array
    {
        $backups = $server->databaseBackups()
            ->successful()
            ->with('database')
            ->orderByDesc('created_at')
            ->get();

        return [
            'object' => 'list',
            'data' => $backups->map(fn (DatabaseBackup $backup) => [
                'object' => DatabaseBackup::RESOURCE_NAME,
                'attributes' => [
                    'id' => $backup->id,
                    'database' => $backup->database?->database,
                    'name' => $backup->name,
                    'bytes' => $backup->bytes,
                    'created_at' => $backup->created_at?->toIso8601String(),
                ],
            ])->values()->all(),
        ];
    }

    /**
     * Send the SQL file of one backup to the client.
     */
    public function download(DownloadDatabaseBackupRequest $request, Server $server, string $backup): BinaryFileResponse
    {
        /** @var DatabaseBackup $model */
        $model = $server->databaseBackups()->successful()->findOrFail($backup);
        $path = $this->backupService->path($model);

        abort_unless(is_file($path), 404, 'The database backup file is missing on the panel.');

        Activity::event('server:database.backup.download')
            ->subject($model->database)
            ->property('name', $model->name)
            ->log();

        return response()->download($path, $model->file_name, ['Content-Type' => 'application/sql']);
    }
}
