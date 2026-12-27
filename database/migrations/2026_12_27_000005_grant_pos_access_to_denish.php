<?php

use App\Models\User;
use App\Services\DatabaseSwitcherService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $connections = app()->environment('testing')
            ? [config('database.default')]
            : [DatabaseSwitcherService::PRIMARY_CONNECTION, DatabaseSwitcherService::SECONDARY_CONNECTION];

        foreach (array_unique($connections) as $connection) {
            if (! Schema::connection($connection)->hasTable('users')) {
                continue;
            }

            $db = DB::connection($connection);
            $existing = $db->table('users')
                ->whereRaw('LOWER(email) = ?', ['denish@gmail.com'])
                ->first();

            if (! $existing) {
                continue;
            }

            $updates = [
                'email_verified_at' => $existing->email_verified_at ?? $now,
                'updated_at' => $now,
            ];

            if (($existing->role ?? User::ROLE_USER) === User::ROLE_USER) {
                $updates['role'] = User::ROLE_ADMIN;
            }

            $db->table('users')->where('id', $existing->id)->update($updates);
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve POS access for denish@gmail.com.
    }
};
