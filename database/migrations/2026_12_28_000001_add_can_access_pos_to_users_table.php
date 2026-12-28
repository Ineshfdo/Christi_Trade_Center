<?php

use App\Models\User;
use App\Services\DatabaseSwitcherService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $connections = app()->environment('testing')
            ? [config('database.default')]
            : [DatabaseSwitcherService::PRIMARY_CONNECTION, DatabaseSwitcherService::SECONDARY_CONNECTION];

        foreach (array_unique($connections) as $connection) {
            if (! Schema::connection($connection)->hasTable('users')) {
                continue;
            }

            if (! Schema::connection($connection)->hasColumn('users', 'can_access_pos')) {
                Schema::connection($connection)->table('users', function (Blueprint $table) {
                    $table->boolean('can_access_pos')->default(false)->after('role');
                });
            }

            DB::connection($connection)
                ->table('users')
                ->whereIn(DB::raw('LOWER(email)'), [
                    strtolower(User::SUPERADMIN_EMAIL),
                    strtolower(User::PROTECTED_PRIMARY_ADMIN_EMAIL),
                ])
                ->update([
                    'can_access_pos' => true,
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        $connections = app()->environment('testing')
            ? [config('database.default')]
            : [DatabaseSwitcherService::PRIMARY_CONNECTION, DatabaseSwitcherService::SECONDARY_CONNECTION];

        foreach (array_unique($connections) as $connection) {
            if (Schema::connection($connection)->hasTable('users')
                && Schema::connection($connection)->hasColumn('users', 'can_access_pos')) {
                Schema::connection($connection)->table('users', function (Blueprint $table) {
                    $table->dropColumn('can_access_pos');
                });
            }
        }
    }
};
