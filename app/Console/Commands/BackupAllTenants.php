<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class BackupAllTenants extends Command
{
    protected $signature = 'Mata3em:backup-tenants';

    protected $description = 'Backup all tenant databases using mysqldump';

    public function handle(): int
    {
        $driver = config('database.default');
        if (! in_array(config("database.connections.{$driver}.driver"), ['mysql', 'mariadb'], true)) {
            $this->warn('Tenant mysqldump backups require MySQL/MariaDB. Skipping.');

            return self::SUCCESS;
        }

        $dir = storage_path('app/backups/tenants');
        File::ensureDirectoryExists($dir);

        $host = config('database.connections.mysql.host');
        $user = config('database.connections.mysql.username');
        $pass = config('database.connections.mysql.password');
        $prefix = config('tenancy.database.prefix', 'tenant');

        foreach (Tenant::query()->cursor() as $tenant) {
            $dbName = $prefix.$tenant->id;
            $filename = "backup-{$dbName}-".now()->format('Y-m-d-His').'.sql.gz';
            $path = $dir.DIRECTORY_SEPARATOR.$filename;

            $passArg = $pass !== '' && $pass !== null ? '-p'.escapeshellarg($pass) : '';
            $command = sprintf(
                'mysqldump -h%s -u%s %s %s 2>&1 | gzip > %s',
                escapeshellarg($host),
                escapeshellarg($user),
                $passArg,
                escapeshellarg($dbName),
                escapeshellarg($path)
            );

            exec($command, $output, $returnCode);

            if ($returnCode !== 0) {
                Log::error("Backup failed for tenant: {$tenant->id}", ['output' => $output]);
                $this->error("Failed: {$tenant->id}");
            } else {
                Log::info("Backup succeeded: {$filename}");
                $this->info("Backed up: {$tenant->id}");
            }
        }

        foreach (glob($dir.'/*.sql.gz') ?: [] as $file) {
            if (filemtime($file) < strtotime('-7 days')) {
                @unlink($file);
            }
        }

        file_put_contents(
            storage_path('logs/backup.log'),
            '['.now()->toDateTimeString().'] Tenant backups completed'.PHP_EOL,
            FILE_APPEND
        );

        return self::SUCCESS;
    }
}
