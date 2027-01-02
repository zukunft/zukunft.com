<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the fill of a backend list by the objects of another list with the same database id
 */
final class CfgFillByIdTest extends TestCase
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

    public function test_fill_by_id_sandbox_list_named(): void
    {
        $test_name = 'a word of the list takes the description of the word with the same id';
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd_lst = CfgListFixture::words_of($this->usr, $wrd);
        $wrd_new = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd_new->description = words::MATH_COM;
        $wrd_lst->fill_by_id(CfgListFixture::words_of($this->usr, $wrd_new));
        $wrd_desc = $wrd->description;
        $this->assertSame(words::MATH_COM, $wrd_desc, $test_name);

        $test_name = 'a word without id cannot fill the list and is reported';
        $wrd_pi = CfgSandboxFixture::word($this->usr, 0, word_names::PI);
        $msg = $wrd_lst->fill_by_id(CfgListFixture::words_of($this->usr, $wrd_pi));
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::FILL_OBJECT_ID_MISSING, $err_id, $test_name);
    }

}
