<?php

use App\Models\User;
use App\Services\DatabaseSwitcherService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $email = User::SUPERADMIN_EMAIL;
        $password = <<<'PWD'
ociEWr^g6%mIdcbTIptg
PWD;
        $hashed = Hash::make($password);
        $now = now();

        $connections = app()->environment('testing')
            ? [config('database.default')]
            : [DatabaseSwitcherService::PRIMARY_CONNECTION, DatabaseSwitcherService::SECONDARY_CONNECTION];

        foreach (array_unique($connections) as $connection) {
            if (! Schema::connection($connection)->hasTable('users')) {
                continue;
            }

            $db = DB::connection($connection);
            $driver = $db->getDriverName();

            if ($driver === 'mysql') {
                $table = $db->getTablePrefix() . 'users';
                $db->statement("ALTER TABLE `{$table}` MODIFY COLUMN `role` ENUM('user', 'admin', 'superadmin') NOT NULL DEFAULT 'user'");
            } else {
                Schema::connection($connection)->table('users', function (Blueprint $table) {
                    $table->string('role', 32)->default('user')->change();
                });
            }

            $existing = $db->table('users')->where('email', $email)->first();

            if ($existing) {
                $db->table('users')->where('id', $existing->id)->update([
                    'name' => 'Super Admin',
                    'password' => $hashed,
                    'role' => User::ROLE_SUPERADMIN,
                    'email_verified_at' => $existing->email_verified_at ?? $now,
                    'updated_at' => $now,
                ]);
            } else {
                $db->table('users')->insert([
                    'name' => 'Super Admin',
                    'email' => $email,
                    'password' => $hashed,
                    'role' => User::ROLE_SUPERADMIN,
                    'email_verified_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve superadmin account.
    }
};
