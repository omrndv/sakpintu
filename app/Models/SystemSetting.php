<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    public const CACHE_KEY = 'sakpintu:system_settings:all';

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'key',
        'value',
    ];

    protected static function booted(): void
    {
        static::saved(static fn () => static::clearCache());
        static::deleted(static fn () => static::clearCache());
    }

    public static function clearCache(): void
    {
        app()->forgetInstance(self::CACHE_KEY);
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, mixed>
     */
    public static function allMap(): array
    {
        if (app()->bound(self::CACHE_KEY)) {
            return app()->make(self::CACHE_KEY);
        }

        try {
            $map = Cache::remember(
                self::CACHE_KEY,
                600,
                static fn (): array => static::query()->pluck('value', 'key')->all()
            );
            app()->instance(self::CACHE_KEY, $map);

            return $map;
        } catch (\Throwable) {
            return [];
        }
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $map = static::allMap();

        return array_key_exists($key, $map) && $map[$key] !== null ? $map[$key] : $default;
    }

    public static function setValue(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value === null ? null : (string) $value]
        );
        static::clearCache();
    }

    /**
     * @return array<string, mixed>
     */
    public static function allWithDefaults(): array
    {
        return [
            'sla_verification_hours' => (int) static::getValue('sla_verification_hours', 24),
            'maintenance_mode' => static::getValue('maintenance_mode', '0') === '1',
            'allow_public_reports' => static::getValue('allow_public_reports', '1') === '1',
            'allow_rule_suggestions' => static::getValue('allow_rule_suggestions', '1') === '1',
            'enable_loket_pulse' => static::getValue('enable_loket_pulse', '1') === '1',
            'enable_live_chat_widget' => static::getValue('enable_live_chat_widget', '1') === '1',
            'enable_saka_ai_auto_reply' => static::getValue('enable_saka_ai_auto_reply', '1') === '1',
            'enable_saka_voice_tts' => static::getValue('enable_saka_voice_tts', '1') === '1',
            'mask_reporter_identity' => static::getValue('mask_reporter_identity', '1') === '1',
            'require_radar_override_reason' => static::getValue('require_radar_override_reason', '1') === '1',
            'announcement_enabled' => static::getValue('announcement_enabled', '0') === '1',
            'announcement_level' => (string) static::getValue('announcement_level', 'info'),
            'announcement_text' => (string) static::getValue('announcement_text', ''),
            'compress_limit_mpaspor_kb' => (int) static::getValue('compress_limit_mpaspor_kb', 200),
            'compress_limit_oss_skck_kb' => (int) static::getValue('compress_limit_oss_skck_kb', 500),
            'compress_limit_arsip_a4_kb' => (int) static::getValue('compress_limit_arsip_a4_kb', 1500),
        ];
    }
}
