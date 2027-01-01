<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\test\php\const\formula_names;

/**
 * the objects of a backend import list that are ready to be added to the database
 */
final class CfgGetReadyTest extends TestCase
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

    public function test_get_ready_component_list(): void
    {
        $test_name = 'a component with a name is ready';
        $msg = new user_message($this->usr);
        $cmp = new component($this->usr);
        $cmp->set(0, components::WORD_NAME);
        $cmp_lst = new component_list($this->usr);
        $cmp_lst->add_by_key($cmp);
        $add_lst = $cmp_lst->get_ready($msg);
        $cmp_names = $add_lst->names();
        $this->assertSame([components::WORD_NAME], $cmp_names, $test_name);

        $test_name = 'a component without id and name is not ready and reported';
        $cmp_lst = new component_list($this->usr);
        $cmp_lst->set_lst([new component($this->usr)]);
        $add_lst = $cmp_lst->get_ready($msg);
        $cmp_cnt = $add_lst->count();
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertSame(0, $cmp_cnt, $test_name);
        $this->assertContains(msg_id::IMPORT_COMPONENT_NOT_READY, $msg_ids, $test_name);
    }

    public function test_get_ready_formula_list(): void
    {
        $test_name = 'a formula with an expression is ready';
        $msg = new user_message($this->usr);
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $frm->ref_text = formula_names::SCALE_TO_SEC_EXP_REF;
        $frm_lst = new formula_list($this->usr);
        $frm_lst->add($frm);
        $add_lst = $frm_lst->get_ready($msg);
        $frm_names = $add_lst->names();
        $this->assertSame([formula_names::SCALE_TO_SEC], $frm_names, $test_name);

        $test_name = 'a formula without expression is not ready and reported';
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $frm_lst = new formula_list($this->usr);
        $frm_lst->add($frm);
        $add_lst = $frm_lst->get_ready($msg);
        $frm_cnt = $add_lst->count();
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertSame(0, $frm_cnt, $test_name);
        $this->assertContains(msg_id::IMPORT_FORMULA_NOT_READY, $msg_ids, $test_name);
    }

}
