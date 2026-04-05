<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Konfigurasi extends Model
{
    protected $table = 'konfigurasi';

    protected $fillable = ['key', 'value', 'keterangan'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("config_{$key}", 3600, function () use ($key, $default) {
            $config = static::where('key', $key)->first();
            return $config ? $config->value : $default;
        });
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("config_{$key}");
    }
}
