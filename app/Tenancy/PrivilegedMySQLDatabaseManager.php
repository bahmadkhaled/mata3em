<?php

declare(strict_types=1);

namespace App\Tenancy;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\TenantDatabaseManagers\MySQLDatabaseManager;

/**
 * Creates/drops tenant databases with a privileged connection, then grants the
 * application user access to each tenant database for migrations and runtime.
 */
class PrivilegedMySQLDatabaseManager extends MySQLDatabaseManager
{
    protected function privilegedConnection(): Connection
    {
        $name = config('tenancy.database.admin_connection', 'mysql_admin');

        return DB::connection($name);
    }

    public function createDatabase(TenantWithDatabase $tenant): bool
    {
        $database = $tenant->database()->getName();
        $admin = $this->privilegedConnection();
        $charset = $admin->getConfig('charset') ?? 'utf8mb4';
        $collation = $admin->getConfig('collation') ?? 'utf8mb4_unicode_ci';

        $created = $admin->statement(
            "CREATE DATABASE `{$database}` CHARACTER SET `{$charset}` COLLATE `{$collation}`"
        );

        if ($created) {
            $this->grantAppUserAccess($admin, $database);
        }

        return $created;
    }

    public function deleteDatabase(TenantWithDatabase $tenant): bool
    {
        return $this->privilegedConnection()->statement(
            "DROP DATABASE IF EXISTS `{$tenant->database()->getName()}`"
        );
    }

    public function databaseExists(string $name): bool
    {
        return (bool) $this->privilegedConnection()->select(
            'SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?',
            [$name]
        );
    }

    protected function grantAppUserAccess(Connection $admin, string $database): void
    {
        $appUser = config('database.connections.'.config('tenancy.database.central_connection', 'mysql').'.username');

        if (! $appUser) {
            return;
        }

        $admin->statement("GRANT ALL PRIVILEGES ON `{$database}`.* TO '{$appUser}'@'%'");
        $admin->statement('FLUSH PRIVILEGES');
    }
}
