<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Throwable;

class Site
{
    private const CACHE_KEY = 'site-settings';
    private static ?array $memo = null;

    public static function all(): array
    {
        if (self::$memo !== null) {
            return self::$memo;
        }

        try {
            return self::$memo = Cache::rememberForever(self::CACHE_KEY, fn () => Setting::pluck('value', 'key')->all());
        } catch (Throwable) {
            return self::$memo = []; // jedwali bado halipo (mfano wakati wa migrate)
        }
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = self::all()[$key] ?? null;

        return filled($value) ? $value : ($default ?? config("site_settings.fields.{$key}.default"));
    }

    public static function save(array $values): void
    {
        $allowed = array_keys(config('site_settings.fields'));

        foreach (array_intersect_key($values, array_flip($allowed)) as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        self::flush();
    }

    public static function reset(): void
    {
        Setting::query()->delete();
        self::flush();
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        self::$memo = null;
    }

    private static function color(string $key): string
    {
        $value = (string) self::get($key);

        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? strtolower($value) : strtolower(config("site_settings.fields.{$key}.default"));
    }

    private static function rgb(string $hex): array
    {
        $h = ltrim($hex, '#');

        return [hexdec(substr($h, 0, 2)), hexdec(substr($h, 2, 2)), hexdec(substr($h, 4, 2))];
    }

    private static function mix(array $a, array $b, float $weightOfB): array
    {
        return array_map(fn ($x, $y) => (int) round($x * (1 - $weightOfB) + $y * $weightOfB), $a, $b);
    }

    private static function hex(array $c): string
    {
        return sprintf('#%02x%02x%02x', ...$c);
    }

        private static function fg(string $hex): string
    {
        [$r, $g, $b] = self::rgb($hex);

        return ((0.299 * $r + 0.587 * $g + 0.114 * $b) / 255) > 0.6 ? '#1d273b' : '#ffffff';
    }

    /** Rangi zote zinazohitajika na Tabler, zikikokotolewa kutoka rangi kuu moja. */
    public static function theme(): array
    {
        $primary = self::color('primary_color');
        $rgb = self::rgb($primary);
        $luma = (0.299 * $rgb[0] + 0.587 * $rgb[1] + 0.114 * $rgb[2]) / 255;
        $lt = self::mix($rgb, [255, 255, 255], 0.9);

        $header = self::color('header_color');
        $hero = self::color('hero_color');
        $hero2 = self::color('hero_color_2');
        $footer = self::color('footer_color');
        $sidebar = self::color('sidebar_color');

        return [
            'primary' => $primary,
            'primary_rgb' => implode(', ', $rgb),
            'primary_fg' => $luma > 0.65 ? '#1d273b' : '#ffffff', // maandishi yasome vizuri juu ya rangi
            'primary_darken' => self::hex(self::mix($rgb, [0, 0, 0], 0.15)),
            'primary_lt' => self::hex($lt),
            'primary_lt_rgb' => implode(', ', $lt),
            'sidebar' => self::color('sidebar_color'),
            'sidebar_fg' => self::fg($sidebar),
            'header' => $header,
            'header_fg' => self::fg($header),
            'hero' => $hero,
            'hero_2' => $hero2,
            'hero_fg' => self::fg($hero) === self::fg($hero2) ? self::fg($hero) : self::fg($hero),
            'footer' => $footer,
            'footer_fg' => self::fg($footer),
        ];
    }

    
}