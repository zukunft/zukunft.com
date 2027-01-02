<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_list;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the functions of the sandbox link list, tested with a view relation list and a formula link list
 */
final class CfgSandboxLinkListTest extends TestCase
{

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

    public function test_add_link_by_key(): void
    {
        $test_name = 'a link with both views is added by its key';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $mrl_lst = new view_relation_list($usr);
        $added = $mrl_lst->add_link_by_key(CfgSandboxFixture::view_relation($usr), $msg);
        $mrl_cnt = $mrl_lst->count();
        $this->assertTrue($added, $test_name);
        $this->assertSame(1, $mrl_cnt, $test_name);

        $test_name = 'a link of a formula without expression is not added and the reason is reported';
        $frm = new formula($usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $frm_lnk = new formula_link($usr);
        $frm_lnk->set_formula($frm);
        $frm_lnk->set_phrase(CfgSandboxFixture::word($usr, word_names::PI_ID, word_names::PI)->phrase());
        $frm_lnk_lst = new formula_link_list($usr);
        $added = $frm_lnk_lst->add_link_by_key($frm_lnk, $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($added, $test_name);
        $this->assertSame([msg_id::FORMULA_EXPRESSION_MISSING], $msg_ids, $test_name);
    }

    public function test_filter_readable_by(): void
    {
        $test_name = 'the owner may read the own private link';
        $usr = CfgSandboxFixture::user();
        $mrl = CfgSandboxFixture::view_relation($usr);
        $mrl->set_share(share_types::PRIVATE);
        $mrl->set_owner_id($usr->id());
        $mrl_lst = new view_relation_list($usr);
        $mrl_lst->add_link($mrl);
        $mrl_lst->filter_readable_by($usr);
        $mrl_cnt = $mrl_lst->count();
        $this->assertSame(1, $mrl_cnt, $test_name);

        $test_name = 'another user cannot read the private link';
        $mrl_lst->filter_readable_by(CfgSandboxFixture::user_ip_only());
        $mrl_cnt = $mrl_lst->count();
        $this->assertSame(0, $mrl_cnt, $test_name);
    }

}
