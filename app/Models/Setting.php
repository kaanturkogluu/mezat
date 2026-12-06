<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    private const CACHE_KEY = 'site_settings_map';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * @return array<string, ?string>
     */
    public static function allMap(): array
    {
        if (! Schema::hasTable('settings')) {
            return [];
        }

        /** @var array<string, ?string> $settings */
        $settings = Cache::remember(self::CACHE_KEY, 3600, function (): array {
            return self::query()->pluck('value', 'key')->all();
        });

        return $settings;
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $map = self::allMap();

        if (! array_key_exists($key, $map) || $map[$key] === null || $map[$key] === '') {
            return $default;
        }

        return $map[$key];
    }

    public static function setValue(string $key, ?string $value): void
    {
        self::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget(self::CACHE_KEY);
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
