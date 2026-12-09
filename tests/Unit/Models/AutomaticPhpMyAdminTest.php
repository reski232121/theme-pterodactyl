<?php

namespace Tests\Unit\Models;

use PHPUnit\Framework\TestCase;
use Pterodactyl\Models\AutomaticPhpMyAdmin;

class AutomaticPhpMyAdminTest extends TestCase
{
    public function testStrongSecretsAreAccepted()
    {
        $this->assertTrue(AutomaticPhpMyAdmin::isStrongSecret('Abcd1234!xyz9876'));
        $this->assertTrue(AutomaticPhpMyAdmin::isStrongSecret('aB3$aB3$aB3$aB3$'));
        $this->assertTrue(AutomaticPhpMyAdmin::isStrongSecret('Zyxw987!abcd1234'));
    }

    public function testWeakSecretsAreRejected()
    {
        $this->assertFalse(AutomaticPhpMyAdmin::isStrongSecret(null));
        $this->assertFalse(AutomaticPhpMyAdmin::isStrongSecret(''));
        $this->assertFalse(AutomaticPhpMyAdmin::isStrongSecret('short'));
        $this->assertFalse(AutomaticPhpMyAdmin::isStrongSecret('abcdefghijklmnop'));
        $this->assertFalse(AutomaticPhpMyAdmin::isStrongSecret('1234567890123456'));
        $this->assertFalse(AutomaticPhpMyAdmin::isStrongSecret('supersecretvector'));
        $this->assertFalse(AutomaticPhpMyAdmin::isStrongSecret('Abcd1234!xyz98765'));
    }

    public function testEntryIsReadyOnlyWhenEveryValueIsValid()
    {
        $ready = (new AutomaticPhpMyAdmin())->forceFill([
            'url' => 'https://phpmyadmin.example.com',
            'cookie_name' => 'pmatoken',
            'cookie_domain' => '.example.com',
            'encryption_key' => 'Abcd1234!xyz9876',
            'encryption_iv' => 'Zyxw987!abcd1234',
        ]);

        $this->assertTrue($ready->isReadyForToken());

        $insecureUrl = clone $ready;
        $insecureUrl->url = 'http://phpmyadmin.example.com';
        $this->assertFalse($insecureUrl->isReadyForToken());

        $missingCookie = clone $ready;
        $missingCookie->cookie_domain = '';
        $this->assertFalse($missingCookie->isReadyForToken());

        $weakKey = clone $ready;
        $weakKey->encryption_key = 'supersecretvector';
        $this->assertFalse($weakKey->isReadyForToken());
    }
}
