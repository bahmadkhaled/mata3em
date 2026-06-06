<?php

namespace App\Support;

class ImpersonationLog
{
    public static function write(string $message): void
    {
        $line = '['.now()->toDateTimeString().'] '.$message.PHP_EOL;
        file_put_contents(storage_path('logs/impersonation.log'), $line, FILE_APPEND | LOCK_EX);
    }
}
