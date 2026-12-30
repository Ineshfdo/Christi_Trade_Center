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
        $email = 'denish@gmail.com';
        $password = <<<'PWD'
fgyWT@#61LL
PWD;
        $hashed = Hash::make($password);
        $now = now();

        $upsertUser = function (string $connection) use ($email, $hashed, $now): void {
            if (! Schema::connection($connection)->hasTable('users')) {
                return;
            }

            $db = DB::connection($connection);
            $hasPosColumn = Schema::connection($connection)->hasColumn('users', 'can_access_pos');
            $existing = $db->table('users')
                ->whereRaw('LOWER(email) = ?', [strtolower($email)])
                ->first();

            if ($existing) {
                $updates = [
                    'email' => $email,
                    'name' => ! empty(trim((string) ($existing->name ?? ''))) ? $existing->name : 'Denish',
                    'password' => $hashed,
                    'role' => User::ROLE_ADMIN,
                    'email_verified_at' => $existing->email_verified_at ?? $now,
                    'updated_at' => $now,
                ];

                if ($hasPosColumn) {
                    $updates['can_access_pos'] = true;
                }

                $db->table('users')->where('id', $existing->id)->update($updates);
            } else {
                $insert = [
                    'name' => 'Denish',
                    'email' => $email,
                    'password' => $hashed,
                    'role' => User::ROLE_ADMIN,
                    'email_verified_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if ($hasPosColumn) {
                    $insert['can_access_pos'] = true;
                }

                $db->table('users')->insert($insert);
            }
        };

        foreach (DatabaseSwitcherService::migrationConnections() as $connection) {
            try {
                $upsertUser($connection);
            } catch (\Throwable $e) {
                if ($connection !== DatabaseSwitcherService::SECONDARY_CONNECTION) {
                    throw $e;
                }
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve admin and POS access for denish@gmail.com.
    }
};
