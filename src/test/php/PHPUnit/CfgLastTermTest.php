<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\words;

final class CfgLastTermTest extends TestCase
{

    private mixed $sys_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    // a user without last term loads the default word, which needs the database
    public function test_last_term_user(): void
    {
        $test_name = 'the last term with its name is used without a database read';
        $msg = new user_message($this->usr); // not reported: a set last term is returned without a load
        $this->usr->trm = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH)->term();
        $trm_name = $this->usr->last_term($msg)->name();
        $this->assertSame(words::MATH, $trm_name, $test_name);

        $test_name = 'a last term without id cannot be loaded, so it stays without name';
        $this->usr->trm = new term($this->usr);
        $trm_name = $this->usr->last_term($msg)->name();
        $this->assertNull($trm_name, $test_name);
    }

}
