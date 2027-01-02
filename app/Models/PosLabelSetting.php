<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class PosLabelSetting extends Model
{
    public const DEFAULT_KEY = 'default';

    protected $fillable = [
        'preset_key',
        'size_key',
        'rotation',
        'reg_no',
        'settings',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    public static function getSavedDefault(): ?array
    {
        try {
            if (! Schema::hasTable('pos_label_settings')) {
                return null;
            }

            $record = static::query()
                ->where('preset_key', self::DEFAULT_KEY)
                ->first();

            if (! $record) {
                return null;
            }

            return [
                'size_key' => (string) ($record->size_key ?: '50x50'),
                'rotation' => (string) ($record->rotation ?: '0'),
                'reg_no' => $record->reg_no !== null ? (string) $record->reg_no : null,
                'settings' => is_array($record->settings) ? $record->settings : [],
                'updated_at' => $record->updated_at?->toIso8601String(),
            ];
        } catch (\Throwable) {
            return null;
        }
    }
}
