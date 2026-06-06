<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SystemStatus
{
    public static function lastCentralBackup(): ?string
    {
        $manifestPath = storage_path('app/backup/moviyum-central/manifest.txt');
        if (! File::exists($manifestPath)) {
            $alt = storage_path('app/backups');
            $files = glob($alt.'/**/*.zip') ?: glob($alt.'/*.zip') ?: [];
            if ($files) {
                rsort($files);

                return date('Y-m-d H:i:s', filemtime($files[0]));
            }

            return null;
        }

        return date('Y-m-d H:i:s', filemtime($manifestPath));
    }

    public static function lastTenantBackup(): ?string
    {
        $log = storage_path('logs/backup.log');
        if (! File::exists($log)) {
            $files = glob(storage_path('app/backups/tenants/*.sql.gz')) ?: [];
            if ($files) {
                rsort($files);

                return date('Y-m-d H:i:s', filemtime($files[0]));
            }

            return null;
        }

        $lines = array_filter(explode("\n", File::get($log)));

        return $lines ? trim(substr(end($lines), 1, 19)) : null;
    }

    public static function diskFreeGb(): string
    {
        $free = @disk_free_space(storage_path());

        return $free ? number_format($free / 1024 / 1024 / 1024, 2).' GB' : '—';
    }

    public static function failedJobsCount(): int
    {
        if (! DB::getSchemaBuilder()->hasTable('failed_jobs')) {
            return 0;
        }

        return (int) DB::table('failed_jobs')->count();
    }
}
