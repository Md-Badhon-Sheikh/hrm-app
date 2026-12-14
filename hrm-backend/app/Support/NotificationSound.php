<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Notification sound chosen in Admin → Company settings → Notifications.
 *
 * Every key except "default" and "silent" is a sound file bundled in the
 * mobile app (android/app/src/main/res/raw/<key>.mp3) and copied to
 * public/sounds/<key>.mp3 for the preview player in the admin panel.
 * The app creates one Android notification channel per sound with the ids
 * returned by channel(), so the two sides must stay in step.
 */
class NotificationSound
{
    public const OPTIONS = [
        'alert_tones' => 'Alert tone',
        'chime' => 'Chime',
        'ding' => 'Ding',
        'bell' => 'Bell',
        'pop' => 'Pop',
        'soft_tone' => 'Soft tone',
        'default' => "Phone's default sound",
        'silent' => 'Silent (no sound)',
    ];

    public const DEFAULT = 'alert_tones';

    public static function current(): string
    {
        $s = (string) Setting::get('notification_sound', self::DEFAULT);

        return array_key_exists($s, self::OPTIONS) ? $s : self::DEFAULT;
    }

    public static function channel(string $sound): string
    {
        return 'hrm_'.$sound;
    }

    /** Has a preview file in public/sounds. */
    public static function hasFile(?string $sound): bool
    {
        return $sound && ! in_array($sound, ['default', 'silent'], true) && array_key_exists($sound, self::OPTIONS);
    }
}
