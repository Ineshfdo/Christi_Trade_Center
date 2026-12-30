<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class DatabaseSwitcherService
{
    public const PRIMARY_CONNECTION = 'mysql';
    public const SECONDARY_CONNECTION = 'mysql_db2';
    public const DB1 = 'db1';
    public const DB2 = 'db2';
    public const SETTING_KEY = 'active_database';
    public const SECONDARY_PREFIX = 'db2_';

    /**
     * Product catalog tables that must be empty in Database 2.
     */
    public const PRODUCT_TABLES = [
        'products',
        'perfumes',
        'toys',
        'cosmetics',
        'custom_products',
    ];

    /**
     * Connections that data/schema migrations should update.
     *
     * @return list<string>
     */
    public static function migrationConnections(): array
    {
        $default = (string) config('database.default', self::PRIMARY_CONNECTION);

        if (app()->environment('testing') || $default !== self::PRIMARY_CONNECTION) {
            return [$default];
        }

        return [self::PRIMARY_CONNECTION, self::SECONDARY_CONNECTION];
    }

    /**
     * Return 'db1' or 'db2' from the primary database's site_settings table.
     */
    public function getActiveDatabase(): string
    {
        try {
            if (! Schema::connection(self::PRIMARY_CONNECTION)->hasTable('site_settings')) {
                return self::DB1;
            }

            $value = DB::connection(self::PRIMARY_CONNECTION)
                ->table('site_settings')
                ->where('key', self::SETTING_KEY)
                ->value('value');

            return $value === self::DB2 ? self::DB2 : self::DB1;
        } catch (Throwable) {
            return self::DB1;
        }
    }

    /**
     * Apply the active database connection for web requests.
     * Sessions and cache remain pinned to the primary connection so admin auth persists across toggles.
     */
    public function applyActiveConnection(): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        if ($this->getActiveDatabase() !== self::DB2) {
            return;
        }

        if (! $this->isSecondaryReady()) {
            return;
        }

        config([
            'database.default' => self::SECONDARY_CONNECTION,
            'session.connection' => self::PRIMARY_CONNECTION,
            'cache.stores.database.connection' => self::PRIMARY_CONNECTION,
        ]);

        DB::setDefaultConnection(self::SECONDARY_CONNECTION);
    }

    /**
     * Check whether Database 2 tables have been initialized.
     */
    public function isSecondaryReady(): bool
    {
        try {
            $schema = Schema::connection(self::SECONDARY_CONNECTION);

            return $schema->hasTable('users') && $schema->hasTable('products');
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Clone all tables from Database 1 (Primary, read-only) into Database 2 (db2_* prefix),
     * keeping all users, orders, settings, and banners while removing all products.
     */
    public function syncSecondaryFromPrimary(): array
    {
        $primary = DB::connection(self::PRIMARY_CONNECTION);
        $rawTables = $primary->select('SHOW TABLES');
        $baseTables = [];

        foreach ($rawTables as $row) {
            $table = (string) current((array) $row);
            if ($table === '' || str_starts_with($table, self::SECONDARY_PREFIX)) {
                continue;
            }
            $baseTables[] = $table;
        }

        $copiedTables = 0;
        $emptiedProductTables = 0;

        $primary->statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            foreach ($baseTables as $table) {
                $target = self::SECONDARY_PREFIX . $table;
                $primary->statement("DROP TABLE IF EXISTS `{$target}`");
                $primary->statement("CREATE TABLE `{$target}` LIKE `{$table}`");

                if (in_array($table, self::PRODUCT_TABLES, true)) {
                    $emptiedProductTables++;
                    continue;
                }

                // Skip copying ephemeral session/cache locks; sessions/cache stay on primary
                if (in_array($table, ['sessions', 'cache', 'cache_locks'], true)) {
                    $copiedTables++;
                    continue;
                }

                $primary->statement("INSERT INTO `{$target}` SELECT * FROM `{$table}`");
                $copiedTables++;
            }
        } finally {
            $primary->statement('SET FOREIGN_KEY_CHECKS=1');
        }

        Cache::flush();

        return [
            'copied_tables' => $copiedTables,
            'emptied_product_tables' => $emptiedProductTables,
        ];
    }

    /**
     * Switch active database between 'db1' (Primary, protected) and 'db2' (Clean catalog, no products).
     */
    public function switchTo(string $target): void
    {
        $target = $target === self::DB2 ? self::DB2 : self::DB1;

        if ($target === self::DB2 && ! $this->isSecondaryReady()) {
            $this->syncSecondaryFromPrimary();
        }

        $primary = DB::connection(self::PRIMARY_CONNECTION);
        $exists = $primary->table('site_settings')->where('key', self::SETTING_KEY)->exists();

        if ($exists) {
            $primary->table('site_settings')
                ->where('key', self::SETTING_KEY)
                ->update(['value' => $target, 'updated_at' => now()]);
        } else {
            $primary->table('site_settings')
                ->insert([
                    'key' => self::SETTING_KEY,
                    'value' => $target,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        // Keep db2_site_settings in sync if present
        try {
            if (Schema::connection(self::SECONDARY_CONNECTION)->hasTable('site_settings')) {
                $db2 = DB::connection(self::SECONDARY_CONNECTION);
                if ($db2->table('site_settings')->where('key', self::SETTING_KEY)->exists()) {
                    $db2->table('site_settings')
                        ->where('key', self::SETTING_KEY)
                        ->update(['value' => $target, 'updated_at' => now()]);
                } else {
                    $db2->table('site_settings')
                        ->insert([
                            'key' => self::SETTING_KEY,
                            'value' => $target,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                }
            }
        } catch (Throwable) {
            // Non-fatal if secondary is not initialized yet
        }

        Cache::flush();
    }

    /**
     * Return summary counts for Database 2 for display in the Admin UI.
     */
    public function getSecondaryStats(): array
    {
        if (! $this->isSecondaryReady()) {
            return [
                'ready' => false,
                'users_count' => 0,
                'products_count' => 0,
            ];
        }

        $db2 = DB::connection(self::SECONDARY_CONNECTION);
        $productsCount = 0;
        foreach (self::PRODUCT_TABLES as $table) {
            if (Schema::connection(self::SECONDARY_CONNECTION)->hasTable($table)) {
                $productsCount += (int) $db2->table($table)->count();
            }
        }

        return [
            'ready' => true,
            'users_count' => (int) $db2->table('users')->count(),
            'products_count' => $productsCount,
        ];
    }
}
