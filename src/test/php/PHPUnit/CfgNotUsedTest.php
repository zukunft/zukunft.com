<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;

/**
 * only the object without id, because the usage by the other users is read from the database
 */
final class CfgNotUsedTest extends TestCase
{
    // the missing id is reported once as an internal error
    private const int ERRORS_ONE = 1;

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

    public function test_not_used_formula_map(): void
    {
        $test_name = 'a formula without id cannot be checked for its usage';
        global $sys;
        $msg = new user_message();
        $frm = new formula($this->usr);
        $frm->not_used($msg);
        $err_cnt = $sys->errors;
        $this->assertSame(self::ERRORS_ONE, $err_cnt, $test_name);
    }

    public function test_not_used_source(): void
    {
        $test_name = 'a source without id cannot be checked for its usage';
        global $sys;
        $msg = new user_message();
        $src = new source($this->usr);
        $src->not_used($msg);
        $err_cnt = $sys->errors;
        $this->assertSame(self::ERRORS_ONE, $err_cnt, $test_name);
    }

    public function test_not_used_triple(): void
    {
        $test_name = 'a triple without id cannot be checked for its usage';
        global $sys;
        $msg = new user_message();
        $trp = new triple($this->usr);
        $trp->not_used($msg);
        $err_cnt = $sys->errors;
        $this->assertSame(self::ERRORS_ONE, $err_cnt, $test_name);
    }

    public function test_not_used_value_base(): void
    {
        $test_name = 'a value without id cannot be checked for its usage';
        global $sys;
        $msg = new user_message();
        $val = new value($this->usr);
        $val->not_used($msg);
        $err_cnt = $sys->errors;
        $this->assertSame(self::ERRORS_ONE, $err_cnt, $test_name);
    }

}
