<?php

namespace Pterodactyl\Tests\Unit\Extensions\Activity;

use Pterodactyl\Tests\TestCase;
use Pterodactyl\Models\ActivityLog;
use Pterodactyl\Extensions\ActivityLog\ActivityDescription;

class ActivityDescriptionTest extends TestCase
{
    public function testEventNamesMapToNestedTranslationKeys()
    {
        $this->assertSame('activity.auth.success', ActivityDescription::keyFor('auth:success'));
        $this->assertSame('activity.user.api-key.create', ActivityDescription::keyFor('user:api-key.create'));
        $this->assertSame('activity.server.power.start', ActivityDescription::keyFor('server:power.start'));
    }

    public function testKnownEventsUseTheirTranslation()
    {
        $this->assertSame('Logged in', ActivityDescription::forLog($this->log('auth:success')));
        $this->assertSame('Changed password', ActivityDescription::forLog($this->log('user:account.password-changed')));
    }

    public function testUnknownEventsFallBackToAReadableName()
    {
        $this->assertSame('Custom Thing', ActivityDescription::forLog($this->log('server:custom-thing')));
        $this->assertSame('Mystery', ActivityDescription::forLog($this->log('auth:mystery')));
    }

    private function log(string $event): ActivityLog
    {
        $log = new ActivityLog();
        $log->event = $event;

        return $log;
    }
}
