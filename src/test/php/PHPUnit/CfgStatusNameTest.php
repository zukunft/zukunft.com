<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;

final class CfgStatusNameTest extends TestCase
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

    public function test_status_name_sys_log(): void
    {
        $test_name = 'the status of a system log entry is named by the preloaded status list';
        $slg = new sys_log();
        $slg->status_id = sys_log_statuum::OPEN_ID;
        $sta_name = $slg->status_name();
        $this->assertSame(sys_log_statuum::OPEN_NAME, $sta_name, $test_name);

        $test_name = 'a system log entry without status has no status name';
        $slg = new sys_log();
        $sta_name = $slg->status_name();
        $this->assertSame('', $sta_name, $test_name);
    }

}
