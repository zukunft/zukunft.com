<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgLogUpdFieldTest extends TestCase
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

    public function test_log_upd_field_sandbox(): void
    {
        $test_name = 'the field change of the owner of a word is logged for the word table';
        $msg = new user_message();
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd->set_owner_id(users::SYSTEM_TEST_ID);
        $log = $wrd->log_upd_field($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::WORD, $tbl_name, $test_name);

        $test_name = 'the field change of a word of another owner is logged for the user word table';
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd->set_owner_id(users::DEV_ID);
        $log = $wrd->log_upd_field($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::WORD_USR, $tbl_name, $test_name);
    }

    public function test_log_upd_field_sandbox_multi(): void
    {
        $test_name = 'the field change of the owner of a value is logged for the value table';
        $msg = new user_message();
        $val = $this->value_pi();
        $val->set_owner_id(users::SYSTEM_TEST_ID);
        $log = $val->log_upd_field($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::VALUE, $tbl_name, $test_name);

        $test_name = 'the field change of a value of another owner is logged for the user value table';
        $val = $this->value_pi();
        $val->set_owner_id(users::DEV_ID);
        $log = $val->log_upd_field($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::VALUE_USR, $tbl_name, $test_name);
    }

    public function test_log_upd_field_triple(): void
    {
        $test_name = 'the field change of the owner of a triple is logged for the triple table';
        $msg = new user_message();
        $trp = CfgSandboxFixture::triple($this->usr);
        $trp->set_owner_id(users::SYSTEM_TEST_ID);
        $log = $trp->log_upd_field($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::TRIPLE, $tbl_name, $test_name);

        $test_name = 'the field change of a triple of another owner is logged for the user triple table';
        $trp = CfgSandboxFixture::triple($this->usr);
        $trp->set_owner_id(users::DEV_ID);
        $log = $trp->log_upd_field($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::TRIPLE_USR, $tbl_name, $test_name);
    }

    public function test_log_upd_field_formula_link(): void
    {
        $test_name = 'the field change of the owner of a formula link is logged for the link table';
        $msg = new user_message();
        $frm_lnk = $this->scale_minute_link();
        $frm_lnk->set_owner_id(users::SYSTEM_TEST_ID);
        $log = $frm_lnk->log_upd_field($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::FORMULA_LINK, $tbl_name, $test_name);

        $test_name = 'the field change of a formula link of another owner is logged for the user link table';
        $frm_lnk = $this->scale_minute_link();
        $frm_lnk->set_owner_id(users::DEV_ID);
        $log = $frm_lnk->log_upd_field($msg);
        $tbl_name = $log->table();
        $this->assertSame(change_tables::FORMULA_LINK_USR, $tbl_name, $test_name);
    }

    /**
     * @return value the pi value, whose id is the id of its group
     */
    private function value_pi(): value
    {
        return new value($this->usr, null, new group($this->usr, values::PI_ID));
    }

    /**
     * @return formula_link the formula "scale minute to sec" linked to the word minute
     */
    private function scale_minute_link(): formula_link
    {
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $wrd = CfgSandboxFixture::word($this->usr, word_names::MINUTE_ID, word_names::MINUTE);
        $frm_lnk = new formula_link($this->usr);
        $frm_lnk->set_formula($frm);
        $frm_lnk->set_phrase($wrd->phrase());
        return $frm_lnk;
    }

}
