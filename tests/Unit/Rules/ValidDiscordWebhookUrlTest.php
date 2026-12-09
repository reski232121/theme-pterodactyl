<?php

namespace Tests\Unit\Rules;

use Pterodactyl\Rules\ValidDiscordWebhookUrl;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ValidDiscordWebhookUrlTest extends TestCase
{
    #[DataProvider('validUrls')]
    public function testAcceptsDiscordWebhookUrls(string $url): void
    {
        $this->assertTrue(ValidDiscordWebhookUrl::isValid($url), $url);
    }

    #[DataProvider('invalidUrls')]
    public function testRejectsOtherUrls(?string $url): void
    {
        $this->assertFalse(ValidDiscordWebhookUrl::isValid($url), (string) $url);
    }

    public static function validUrls(): array
    {
        return [
            ['https://discord.com/api/webhooks/123456789012345678/abcdefghijklmnopqrstuvwxyzABCDEFGH'],
            ['https://discordapp.com/api/webhooks/987654321098765432/AbCdEfGhIjKlMnOpQrStUvWxYz0123456789'],
        ];
    }

    public static function invalidUrls(): array
    {
        return [
            'empty' => [null],
            'http' => ['http://discord.com/api/webhooks/123456789012345678/abcdefghijklmnopqrstuvwxyzABCDEFGH'],
            'internal host' => ['https://127.0.0.1/api/webhooks/123456789012345678/abcdefghijklmnopqrstuvwxyzABCDEFGH'],
            'lookalike host' => ['https://discord.com.evil.test/api/webhooks/123456789012345678/abcdefghijklmnopqrstuvwxyzABCDEFGH'],
            'short token' => ['https://discord.com/api/webhooks/123/abc'],
            'plain url' => ['https://example.com/hook'],
        ];
    }
}
