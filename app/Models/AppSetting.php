<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $table = 'app_settings';

    protected $fillable = ['key', 'value'];

    /** @var array<string,mixed> */
    protected static array $cache = [];

    public static function get(string $key, mixed $default = null): mixed
    {
        if (! isset(static::$cache[$key])) {
            $setting = static::where('key', $key)->first();
            static::$cache[$key] = $setting?->value;
        }

        return static::$cache[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        static::$cache[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset(static::$cache[$key]);
    }

    /** Return all settings as an associative array. */
    public static function allSettings(): array
    {
        return static::all()->pluck('value', 'key')->toArray();
    }
}
