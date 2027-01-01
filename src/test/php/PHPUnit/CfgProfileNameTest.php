<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;

final class CfgProfileNameTest extends TestCase
{

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_profile_name_user(): void
    {
        $test_name = 'the profile of a user is named by the preloaded profile list';
        $usr = CfgSandboxFixture::user_ip_only();
        $pro_name = $usr->profile_name();
        $this->assertSame(user_profiles::NORMAL_NAME, $pro_name, $test_name);

        $test_name = 'a user whose profile is not known has no profile name';
        $usr = CfgSandboxFixture::user();
        $usr->profile_id = null;
        $pro_name = $usr->profile_name();
        $this->assertNull($pro_name, $test_name);
    }

}
