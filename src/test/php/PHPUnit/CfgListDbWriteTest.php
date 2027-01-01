<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\element_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the functions of the db write list, tested with a formula element list, which has no own select by name
 */
final class CfgListDbWriteTest extends TestCase
{
    // the prepared statement that deletes an element without change log, because an element is derived data
    private const string ELM_DELETE = 'element_delete';

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_select_by_name(): void
    {
        $test_name = 'only the element of the given name is selected';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $elm = $this->element($usr, CfgSandboxFixture::word($usr, word_names::PI_ID, word_names::PI));
        $elm_lst = new element_list($usr);
        $elm_lst->add($elm);
        $elm_lst->add($this->element($usr, CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH)));
        $sel_lst = $elm_lst->select_by_name([word_names::PI], $msg);
        $elements = $sel_lst->lst();
        $this->assertSame([$elm], $elements, $test_name);

        $test_name = 'no element is selected by a name that is not in the list';
        $sel_lst = $elm_lst->select_by_name([word_names::ZH], $msg);
        $elements = $sel_lst->lst();
        $this->assertSame([], $elements, $test_name);
    }

    public function test_sql_insert_no_log(): void
    {
        $test_name = 'the insert of an element that is ready for the database is created';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $elm = $this->ready_element($usr, formula_names::SCALE_TO_SEC_EXP_REF);
        $elm_lst = new element_list($usr);
        $elm_lst->add($elm);
        $ins_lst = $elm_lst->sql_insert_no_log(new sql_creator(), $msg);
        $obj_names = $ins_lst->object_names();
        $this->assertSame([word_names::MINUTE], $obj_names, $test_name);

        $test_name = 'the element of a formula without expression is skipped and the reason is reported';
        $elm_lst = new element_list($usr);
        $elm_lst->add($this->ready_element($usr, null));
        $ins_lst = $elm_lst->sql_insert_no_log(new sql_creator(), $msg);
        $ins_cnt = $ins_lst->count();
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(0, $ins_cnt, $test_name);
        $this->assertSame(msg_id::FORMULA_EXPRESSION_MISSING, $err_id, $test_name);
    }

    public function test_sql_delete_no_log(): void
    {
        $test_name = 'an element is deleted without change log';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $elm = $this->ready_element($usr, formula_names::SCALE_TO_SEC_EXP_REF);
        $elm->id = formula_names::SCALE_TO_SEC_ID;
        $elm_lst = new element_list($usr);
        $elm_lst->add($elm);
        $del_lst = $elm_lst->sql_delete_no_log(new sql_creator(), $msg);
        $del_names = $del_lst->names();
        $this->assertSame([self::ELM_DELETE], $del_names, $test_name);

        $test_name = 'a list without elements creates no delete';
        $empty_lst = new element_list($usr);
        $del_lst = $empty_lst->sql_delete_no_log(new sql_creator(), $msg);
        $del_cnt = $del_lst->count();
        $this->assertSame(0, $del_cnt, $test_name);
    }

    public function test_sql_delete_call_with_par(): void
    {
        $test_name = 'a list without elements creates no delete call';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $empty_lst = new element_list($usr);
        $del_lst = $empty_lst->sql_delete_call_with_par(new sql_creator(), $msg);
        $del_cnt = $del_lst->count();
        $this->assertSame(0, $del_cnt, $test_name);
    }

    /**
     * @param user $usr the user of the formula element
     * @param word $wrd the word that the formula element uses
     * @return element the formula element of the word
     */
    private function element(user $usr, word $wrd): element
    {
        $elm = new element($usr);
        $elm->obj = $wrd;
        return $elm;
    }

    /**
     * needs the global system cache for the element type
     * @param user $usr the user of the formula element
     * @param string|null $ref_text the expression of the formula in the database format or null for none
     * @return element the word "minute" as a word selector of the formula "scale minute to sec"
     */
    private function ready_element(user $usr, ?string $ref_text): element
    {
        global $sys;
        $frm = new formula($usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $frm->ref_text = $ref_text;
        $elm = $this->element($usr, CfgSandboxFixture::word($usr, word_names::MINUTE_ID, word_names::MINUTE));
        $elm->frm = $frm;
        $elm->typ_id = $sys->typ_lst->elm_typ->id(element_types::WORD_SELECTOR);
        return $elm;
    }

}
