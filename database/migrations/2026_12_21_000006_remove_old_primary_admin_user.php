<?php

use App\Services\DatabaseSwitcherService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $email = 'ineshkavinda2.0@gmail.com';

        foreach (DatabaseSwitcherService::migrationConnections() as $connection) {
            try {
                if (! Schema::connection($connection)->hasTable('users')) {
                    continue;
                }

                $db = DB::connection($connection);
                $user = $db->table('users')->where('email', $email)->first();

                if ($user) {
                    if (Schema::connection($connection)->hasTable('sessions')) {
                        $db->table('sessions')->where('user_id', $user->id)->delete();
                    }
                    $db->table('users')->where('id', $user->id)->delete();
                }
            } catch (\Throwable $e) {
                if ($connection === DatabaseSwitcherService::PRIMARY_CONNECTION) {
                    throw $e;
                }
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty.
    }
};
