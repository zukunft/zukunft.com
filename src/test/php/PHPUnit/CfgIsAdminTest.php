<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;

final class CfgIsAdminTest extends TestCase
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

    public function test_is_admin_user(): void
    {
        $test_name = 'a user with the admin profile has admin rights';
        $usr = CfgSandboxFixture::user();
        $usr->profile_id = user_profiles::ADMIN_ID;
        $is_admin = $usr->is_admin();
        $this->assertTrue($is_admin, $test_name);

        $test_name = 'a user with a confirmed email has no admin rights';
        $usr = CfgSandboxFixture::user();
        $is_admin = $usr->is_admin();
        $this->assertFalse($is_admin, $test_name);
    }

}
