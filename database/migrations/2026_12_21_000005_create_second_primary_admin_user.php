<?php

use App\Models\User;
use App\Services\DatabaseSwitcherService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $email = 'ineshfernando123@gmail.com';
        $password = <<<'PWD'
}8Q#%]<(y`9v2)0k:/if"Fx#kw1"P7&Y
PWD;
        $hashed = Hash::make($password);
        $now = now();

        $upsertUser = function (string $connection) use ($email, $hashed, $now): void {
            if (! Schema::connection($connection)->hasTable('users')) {
                return;
            }

            $db = DB::connection($connection);
            $existing = $db->table('users')->where('email', $email)->first();

            if ($existing) {
                $db->table('users')->where('id', $existing->id)->update([
                    'password' => $hashed,
                    'role' => User::ROLE_ADMIN,
                    'email_verified_at' => $existing->email_verified_at ?? $now,
                    'updated_at' => $now,
                ]);
            } else {
                $db->table('users')->insert([
                    'name' => 'Inesh Fernando',
                    'email' => $email,
                    'password' => $hashed,
                    'role' => User::ROLE_ADMIN,
                    'email_verified_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        };

        foreach (DatabaseSwitcherService::migrationConnections() as $connection) {
            try {
                $upsertUser($connection);
            } catch (\Throwable $e) {
                if ($connection === DatabaseSwitcherService::PRIMARY_CONNECTION) {
                    throw $e;
                }
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve primary admin account.
    }
};
