<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgMessageFromInvalidTest extends TestCase
{
    // the name of the object that cannot be linked is shown for the object and once more within the link
    private const int NAME_AND_LINK = 2;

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

    public function test_message_from_invalid_component_link(): void
    {
        $test_name = 'the component link names the view that cannot be linked';
        $msg = new user_message();
        $cmp_lnk = $this->start_view_word_link();
        $cmp_lnk->message_from_invalid($msg);
        $msg_txt = $msg->text();
        $name_cnt = substr_count($msg_txt, views::START_NAME);
        $this->assertSame(self::NAME_AND_LINK, $name_cnt, $test_name);
        $msg->reset();

        $test_name = 'a component link without view is still reported';
        $cmp_lnk = new component_link($this->usr);
        $cmp_lnk->message_from_invalid($msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
    }

    public function test_message_from_invalid_formula_link(): void
    {
        $test_name = 'the formula link names the formula that cannot be linked';
        $msg = new user_message();
        $frm_lnk = $this->scale_minute_link();
        $frm_lnk->message_from_invalid($msg);
        $msg_txt = $msg->text();
        $this->assertStringContainsString(formula_names::SCALE_TO_SEC, $msg_txt, $test_name);
        $msg->reset();

        $test_name = 'a formula link without formula is still reported';
        $frm_lnk = new formula_link($this->usr);
        $frm_lnk->message_from_invalid($msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
    }

    public function test_message_from_invalid_sandbox_link(): void
    {
        $test_name = 'the triple names the from phrase that cannot be linked';
        $msg = new user_message();
        $trp = CfgSandboxFixture::triple($this->usr);
        $trp->message_from_invalid($msg);
        $msg_txt = $msg->text();
        $name_cnt = substr_count($msg_txt, word_names::CONST_NAME);
        $this->assertSame(self::NAME_AND_LINK, $name_cnt, $test_name);
        $msg->reset();

        $test_name = 'a triple without from phrase is still reported';
        $trp = new triple($this->usr);
        $trp->message_from_invalid($msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
    }

    public function test_message_from_invalid_term_view(): void
    {
        $test_name = 'the term view link names the view that cannot be linked';
        $msg = new user_message();
        $trm_msk = $this->start_view_math_link();
        $trm_msk->message_from_invalid($msg);
        $msg_txt = $msg->text();
        $name_cnt = substr_count($msg_txt, views::START_NAME);
        $this->assertSame(self::NAME_AND_LINK, $name_cnt, $test_name);
        $msg->reset();

        $test_name = 'a term view link without view is still reported';
        $trm_msk = new term_view($this->usr);
        $trm_msk->message_from_invalid($msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
    }

    /**
     * @return component_link the word component on the start view
     */
    private function start_view_word_link(): component_link
    {
        $cmp = new component($this->usr);
        $cmp->set(components::WORD_ID, components::WORD_NAME);
        $cmp_lnk = new component_link($this->usr);
        $cmp_lnk->set_view(CfgSandboxFixture::view($this->usr, views::START_ID, views::START_NAME));
        $cmp_lnk->set_component($cmp);
        return $cmp_lnk;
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

    /**
     * @return term_view the start view linked to the word mathematics
     */
    private function start_view_math_link(): term_view
    {
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $trm_msk = new term_view($this->usr);
        $trm_msk->set_view(CfgSandboxFixture::view($this->usr, views::START_ID, views::START_NAME));
        $trm_msk->set_term($wrd->term());
        return $trm_msk;
    }

}
