<?php

namespace Pterodactyl\Rules;

use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Accepts only Discord webhook addresses. A user must not be able to make the
 * panel send requests to an internal address.
 */
class ValidDiscordWebhookUrl implements ValidationRule
{
    private const PATTERN = '#^https://(?:discord\.com|discordapp\.com)/api/webhooks/\d{5,32}/[A-Za-z0-9_\-]{20,120}$#';

    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (!is_string($value) || !preg_match(self::PATTERN, $value)) {
            $fail('The :attribute must be a Discord webhook URL such as https://discord.com/api/webhooks/123456789/abc.');
        }
    }

    public static function isValid(?string $url): bool
    {
        return is_string($url) && $url !== '' && preg_match(self::PATTERN, $url) === 1;
    }
}
