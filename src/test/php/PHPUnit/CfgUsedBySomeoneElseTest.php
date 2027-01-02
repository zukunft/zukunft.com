<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * only the object of another owner, because whether someone else has changed an own object is read from the database
 */
final class CfgUsedBySomeoneElseTest extends TestCase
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

    public function test_used_by_someone_else_sandbox(): void
    {
        $test_name = 'a source of another owner is used by someone else';
        $msg = new user_message();
        $src = new source($this->usr);
        $src->set(sources::SIB_ID, sources::SIB);
        $src->set_owner_id(users::DEV_ID);
        $is_used = $src->used_by_someone_else($msg);
        $this->assertTrue($is_used, $test_name);
    }

    public function test_used_by_someone_else_sandbox_multi(): void
    {
        $test_name = 'a value of another owner is used by someone else';
        $msg = new user_message();
        $val = new value($this->usr, null, new group($this->usr, values::PI_ID));
        $val->set_owner_id(users::DEV_ID);
        $is_used = $val->used_by_someone_else($msg);
        $this->assertTrue($is_used, $test_name);
    }

    public function test_used_by_someone_else_triple(): void
    {
        $test_name = 'a triple of another owner is used by someone else';
        $msg = new user_message();
        $trp = CfgSandboxFixture::triple($this->usr);
        $trp->set_owner_id(users::DEV_ID);
        $is_used = $trp->used_by_someone_else($msg);
        $this->assertTrue($is_used, $test_name);
    }

    public function test_used_by_someone_else_word(): void
    {
        $test_name = 'a word of another owner is used by someone else';
        $msg = new user_message();
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd->set_owner_id(users::DEV_ID);
        $is_used = $wrd->used_by_someone_else($msg);
        $this->assertTrue($is_used, $test_name);
    }

}
