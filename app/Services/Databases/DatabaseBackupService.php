<?php

namespace Pterodactyl\Services\Databases;

use Carbon\Carbon;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\Database;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Pterodactyl\Models\DatabaseBackup;
use Symfony\Component\Process\Process;

/**
 * Writes a SQL dump of one server database to the panel storage.
 *
 * The dump uses the mysqldump program on the panel host. The database
 * credentials never appear in the process list: they are written to a
 * temporary option file that only the panel user can read.
 */
class DatabaseBackupService
{
    private const IDENTIFIER = '/^[A-Za-z0-9_]+$/';

    private const HOST = '/^[A-Za-z0-9.\-:]+$/';

    public function __construct(private DatabaseManagementService $managementService)
    {
    }

    /**
     * Dump a database and store the record. A failed dump removes the partial
     * file and throws, so the caller can log the reason.
     */
    public function create(Server $server, Database $database, string $name): DatabaseBackup
    {
        $fileName = sprintf('s%d-d%d-%s.sql', $server->id, $database->id, Carbon::now()->format('Ymd-His'));
        $directory = $this->directory($server);
        $path = $directory . '/' . $fileName;

        File::ensureDirectoryExists($directory, 0750);

        try {
            $this->dump($database, $path);
        } catch (\Throwable $exception) {
            if (is_file($path)) {
                @unlink($path);
            }

            throw $exception;
        }

        return DatabaseBackup::query()->create([
            'server_id' => $server->id,
            'database_id' => $database->id,
            'name' => mb_substr(trim($name), 0, 191) ?: $database->database,
            'file_name' => $fileName,
            'bytes' => (int) filesize($path),
            'is_successful' => true,
        ]);
    }

    /**
     * Remove the stored file and the record.
     */
    public function delete(DatabaseBackup $backup): void
    {
        $path = $this->path($backup);

        if (is_file($path)) {
            @unlink($path);
        }

        $backup->delete();
    }

    /**
     * Absolute path of the stored SQL file.
     */
    public function path(DatabaseBackup $backup): string
    {
        return $this->directory($backup->server) . '/' . $backup->file_name;
    }

    private function directory(Server $server): string
    {
        return storage_path('app/database-backups/' . $server->uuid);
    }

    private function dump(Database $database, string $path): void
    {
        $host = $database->host;

        if (!$host) {
            throw new \RuntimeException('The database host of this database does not exist.');
        }

        if (!preg_match(self::IDENTIFIER, $database->database) || !preg_match(self::IDENTIFIER, $database->username)) {
            throw new \RuntimeException('The database name or username has characters that are not allowed.');
        }

        if (!preg_match(self::HOST, (string) $host->host)) {
            throw new \RuntimeException('The database host address has characters that are not allowed.');
        }

        if (preg_match('/[\r\n]/', $database->password)) {
            throw new \RuntimeException('The database password has a line break and cannot be used.');
        }

        $binary = (string) config('backup.database.mysqldump', 'mysqldump');
        if (str_contains($binary, '/') && !is_executable($binary)) {
            throw new \RuntimeException(sprintf('The mysqldump program was not found at %s.', $binary));
        }

        $options = $this->optionFile($database, $host->host, (int) $host->port);

        try {
            $process = new Process([
                $binary,
                '--defaults-extra-file=' . $options,
                '--single-transaction',
                '--quick',
                '--skip-lock-tables',
                '--no-tablespaces',
                '--default-character-set=utf8mb4',
                '--result-file=' . $path,
                $database->database,
            ]);
            $process->setTimeout((int) config('backup.database.timeout', 900));
            $process->run();

            if (!$process->isSuccessful()) {
                $error = trim($process->getErrorOutput()) ?: 'The database dump failed.';

                throw new \RuntimeException($this->safeError($error, $database));
            }
        } finally {
            @unlink($options);
        }

        if (!is_file($path) || filesize($path) < 1) {
            throw new \RuntimeException('The database dump is empty. Check the mysqldump program on the panel host.');
        }

        // The dump holds every row of the database, so only the panel user
        // should be able to read it.
        @chmod($path, 0640);
    }

    /**
     * Write a temporary MySQL option file with the credentials.
     */
    private function optionFile(Database $database, string $host, int $port): string
    {
        $options = tempnam(sys_get_temp_dir(), 'zerosix-db-');
        if ($options === false) {
            throw new \RuntimeException('The panel cannot create a temporary file for the database dump.');
        }

        $password = str_replace(['\\', '"'], ['\\\\', '\\"'], $this->managementService->getPasswordFromDatabase($database));

        $content = "[client]\n"
            . 'host="' . $host . "\"\n"
            . 'port=' . max(1, min(65535, $port)) . "\n"
            . 'user="' . $database->username . "\"\n"
            . 'password="' . $password . "\"\n";

        file_put_contents($options, $content);
        @chmod($options, 0600);

        return $options;
    }

    /**
     * Keep the credentials out of the stored error text.
     */
    private function safeError(string $error, Database $database): string
    {
        $error = str_replace([(string) $database->password, $database->username], '***', $error);

        return mb_substr(trim(strip_tags($error)), 0, 500);
    }

    /**
     * Log one line for a database backup that could not be created.
     */
    public function logFailure(Database $database, \Throwable $exception): void
    {
        Log::warning(sprintf(
            'Database backup failed for %s (server #%s): %s',
            $database->database,
            $database->server_id,
            $exception->getMessage()
        ));
    }
}
