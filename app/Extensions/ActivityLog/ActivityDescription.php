<?php

namespace Pterodactyl\Extensions\ActivityLog;

use Illuminate\Support\Str;
use Pterodactyl\Models\ActivityLog;
use Illuminate\Support\Facades\Lang;

/**
 * Activity events are recorded as "namespace:event" (for example
 * "auth:success" or "user:api-key.create"), while the translation files nest
 * them as arrays ("activity.auth.success"). Laravel's dot notation cannot see a
 * colon, so the admin log has to translate the key before looking it up.
 */
final class ActivityDescription
{
    /**
     * Build the translation key for a recorded event name.
     */
    public static function keyFor(string $event): string
    {
        return 'activity.' . str_replace(':', '.', $event);
    }

    /**
     * Readable text for an event without a translation, using its last segment.
     */
    public static function fallback(string $event): string
    {
        $segments = preg_split('/[:.]/', $event) ?: [];
        $last = end($segments) ?: $event;

        return Str::headline(str_replace(['-', '_'], ' ', $last));
    }

    /**
     * Translate a log entry, falling back to a readable event name.
     */
    public static function forLog(ActivityLog $log): string
    {
        $key = self::keyFor($log->event);

        if (!Lang::has($key)) {
            return self::fallback($log->event);
        }

        return __($key, $log->properties?->toArray() ?? []);
    }
}
