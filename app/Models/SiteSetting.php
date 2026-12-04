<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        if (! Schema::hasTable('site_settings')) {
            return $default;
        }

        $val = Cache::remember("site_setting:{$key}", 300, function () use ($key) {
            return static::query()->where('key', $key)->value('value');
        });

        return ($val !== null && $val !== '') ? $val : $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget("site_setting:{$key}");
    }

    public static function getBool(string $key, bool $default = false): bool
    {
        if (! Schema::hasTable('site_settings')) {
            return $default;
        }

        $val = Cache::remember("site_setting:{$key}", 300, function () use ($key) {
            return static::query()->where('key', $key)->value('value');
        });

        if ($val === null) {
            return $default;
        }

        return filter_var($val, FILTER_VALIDATE_BOOLEAN);
    }

    public static function setBool(string $key, bool $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value ? '1' : '0']
        );

        Cache::forget("site_setting:{$key}");
    }
}
