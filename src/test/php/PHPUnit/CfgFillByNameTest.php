<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;

/**
 * the fill of the objects without database id of a backend list by the objects of another list with the same name
 */
final class CfgFillByNameTest extends TestCase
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

    public function test_fill_by_name_sandbox_list_named(): void
    {
        $test_name = 'a word without id takes the id of the word with the same name';
        $msg = new user_message($this->usr);
        $wrd = CfgSandboxFixture::word($this->usr, 0, words::MATH);
        $wrd_lst = CfgListFixture::words_of($this->usr, $wrd);
        $wrd_db = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $wrd_lst->fill_by_name(CfgListFixture::words_of($this->usr, $wrd_db), $msg);
        $wrd_id = $wrd->id();
        $this->assertSame(words::MATH_ID, $wrd_id, $test_name);

        $test_name = 'a word without id and name cannot be filled and is reported';
        $wrd_lst = new word_list($this->usr);
        $wrd_lst->set_lst([new word($this->usr)]);
        $is_ok = $wrd_lst->fill_by_name(CfgListFixture::words_of($this->usr, $wrd_db), $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::USED_OBJECT_ID_AND_NAME_MISSING, $err_id, $test_name);
    }

    public function test_fill_by_name_triple_list(): void
    {
        $test_name = 'a triple without id takes the id of the triple with the same name';
        $msg = new user_message($this->usr);
        $trp = CfgSandboxFixture::triple($this->usr);
        $trp->id = 0;
        $trp_lst = new triple_list($this->usr);
        $trp_lst->add_by_key($trp);
        $db_lst = new triple_list($this->usr);
        $db_lst->add(CfgSandboxFixture::triple($this->usr));
        $trp_lst->fill_by_name($db_lst, $msg);
        $trp_id = $trp->id();
        $this->assertSame(triple_names::MATH_CONST_ID, $trp_id, $test_name);

        $test_name = 'a triple without id that is missing in the given list is reported';
        $trp = CfgSandboxFixture::triple($this->usr);
        $trp->id = 0;
        $trp_lst = new triple_list($this->usr);
        $trp_lst->add_by_key($trp);
        $is_ok = $trp_lst->fill_by_name(new triple_list($this->usr), $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::ADDED_OBJECT_NOT_FOUND, $err_id, $test_name);
    }

    public function test_fill_by_name_formula_list(): void
    {
        $test_name = 'a formula without id takes the id of the formula with the same name';
        $msg = new user_message($this->usr);
        $frm = $this->formula_scale(0);
        $frm_lst = new formula_list($this->usr);
        $frm_lst->add_by_key($frm);
        $db_lst = new formula_list($this->usr);
        $db_lst->add($this->formula_scale(formula_names::SCALE_TO_SEC_ID));
        $frm_lst->fill_by_name($db_lst, $msg);
        $frm_id = $frm->id();
        $this->assertSame(formula_names::SCALE_TO_SEC_ID, $frm_id, $test_name);

        $test_name = 'a formula without id that is missing in the given list is reported';
        $frm_lst = new formula_list($this->usr);
        $frm_lst->add_by_key($this->formula_scale(0));
        $is_ok = $frm_lst->fill_by_name(new formula_list($this->usr), $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::ADDED_OBJECT_NOT_FOUND, $err_id, $test_name);
    }

    /**
     * @param int $id the database id of the formula or 0 for a formula that is not yet saved
     * @return formula the scale formula with its expression, which a list needs to hold the formula
     */
    private function formula_scale(int $id): formula
    {
        $frm = new formula($this->usr);
        $frm->set($id, formula_names::SCALE_TO_SEC);
        $frm->ref_text = formula_names::SCALE_TO_SEC_EXP_REF;
        return $frm;
    }

}
