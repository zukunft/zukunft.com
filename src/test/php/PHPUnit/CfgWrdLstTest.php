<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgWrdLstTest extends TestCase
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

    public function test_wrd_lst_phrase(): void
    {
        $test_name = 'the words of a triple phrase are the words of the triple';
        $msg = new user_message($this->usr);
        $phr = CfgSandboxFixture::triple($this->usr)->phrase();
        $wrd_lst = $phr->wrd_lst($msg);
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::CONST_NAME, words::MATH], $wrd_names, $test_name);

        $test_name = 'a phrase of a triple with a from without id is reported and has only the to word';
        global $sys;
        $phr = $this->triple_without_from_id()->phrase();
        $wrd_lst = $phr->wrd_lst($msg);
        $wrd_names = $wrd_lst->names();
        $err_cnt = $sys->errors;
        $this->assertSame([words::MATH], $wrd_names, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_wrd_lst_triple(): void
    {
        $test_name = 'the words of a triple are the from and the to word';
        $msg = new user_message($this->usr);
        $trp = CfgSandboxFixture::triple($this->usr);
        $wrd_lst = $trp->wrd_lst($msg);
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::CONST_NAME, words::MATH], $wrd_names, $test_name);

        $test_name = 'a triple with a from without id is reported and has only the to word';
        global $sys;
        $trp = $this->triple_without_from_id();
        $wrd_lst = $trp->wrd_lst($msg);
        $wrd_names = $wrd_lst->names();
        $err_cnt = $sys->errors;
        $this->assertSame([words::MATH], $wrd_names, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    /**
     * @return triple "mathematical constant" with the word "constant" as from, which has no database id
     */
    private function triple_without_from_id(): triple
    {
        $trp = CfgSandboxFixture::triple($this->usr);
        $trp->set_from(CfgSandboxFixture::word($this->usr, 0, word_names::CONST_NAME)->phrase());
        return $trp;
    }

}
