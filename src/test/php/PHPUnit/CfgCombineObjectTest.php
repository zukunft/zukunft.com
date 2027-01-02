<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgCombineObjectTest extends TestCase
{

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        $sys = CfgPhraseFixture::system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_set_obj(): void
    {
        $test_name = 'a phrase of a word covers the triple that is set';
        $phr = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH)->phrase();
        $trp = CfgPhraseFixture::linked_triple();
        $phr->set_obj($trp);
        $obj = $phr->obj();
        $this->assertSame($trp, $obj, $test_name);

        $test_name = 'a phrase set to no object covers no object';
        $phr = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH)->phrase();
        $phr->set_obj(null);
        $obj = $phr->obj();
        $this->assertNull($obj, $test_name);
    }

    public function test_db_ready(): void
    {
        $test_name = 'a figure of a value with group and user can be added to the database';
        $usr = new user();
        $msg = new user_message($usr);
        $val = new value($usr);
        $val->set_grp(CfgSandboxFixture::group($usr, [words::MATH_ID, word_names::PI_ID]));
        $fig = $val->figure();
        $is_ready = $fig->db_ready($msg);
        $this->assertTrue($is_ready, $test_name);
        $msg->reset();

        $test_name = 'a figure of a value without group cannot be added and the missing id is reported';
        $fig = new figure($usr);
        $is_ready = $fig->db_ready($msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ready, $test_name);
        $this->assertSame(msg_id::VALUE_ID_MISSING, $err_id, $test_name);
    }

}
