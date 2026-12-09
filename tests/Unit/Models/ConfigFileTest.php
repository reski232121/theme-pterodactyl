<?php

namespace Tests\Unit\Models;

use Pterodactyl\Models\ConfigFile;
use PHPUnit\Framework\TestCase;

class ConfigFileTest extends TestCase
{
    public function testRelativePathsAreAllowed()
    {
        $this->assertTrue(ConfigFile::isAllowedPath('server.properties'));
        $this->assertTrue(ConfigFile::isAllowedPath('configs/server.cfg'));
        $this->assertTrue(ConfigFile::isAllowedPath('plugins/Essentials/config.yml'));
    }

    public function testAbsoluteAndParentPathsAreRejected()
    {
        $this->assertFalse(ConfigFile::isAllowedPath('/etc/passwd'));
        $this->assertFalse(ConfigFile::isAllowedPath('../server.properties'));
        $this->assertFalse(ConfigFile::isAllowedPath('configs/../../server.properties'));
        $this->assertFalse(ConfigFile::isAllowedPath('~/.ssh/config'));
        $this->assertFalse(ConfigFile::isAllowedPath('configs\\server.properties'));
        $this->assertFalse(ConfigFile::isAllowedPath(''));
        $this->assertFalse(ConfigFile::isAllowedPath("server\0.properties"));
    }
}
