<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\helper\object_mapper;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;

/**
 * the default view and style functions of each backend class that declares them, tested on an object of that class
 */
final class CfgViewAndStyleTest extends TestCase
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

    public function test_get_view_id(): void
    {
        $test_name = 'the view of a phrase is the view of its word';
        $usr = CfgSandboxFixture::user();
        $wrd = CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH);
        $wrd->set_view_id(views::WORD_ID);
        $msk_id = $wrd->phrase()->get_view_id();
        $this->assertSame(views::WORD_ID, $msk_id, $test_name);

        $test_name = 'a phrase of a word without view has the view id zero';
        $wrd = CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH);
        $msk_id = $wrd->phrase()->get_view_id();
        $this->assertSame(0, $msk_id, $test_name);

        $test_name = 'the view of a formula is the remembered view';
        $frm = new formula($usr);
        $frm->set_view_id(views::WORD_ID);
        $msk_id = $frm->get_view_id();
        $this->assertSame(views::WORD_ID, $msk_id, $test_name);

        $test_name = 'a formula without view has the view id zero';
        $frm = new formula($usr);
        $msk_id = $frm->get_view_id();
        $this->assertSame(0, $msk_id, $test_name);
    }

    public function test_set_view_id(): void
    {
        $test_name = 'the view id of a source is remembered';
        $usr = CfgSandboxFixture::user();
        $src = new source($usr);
        $src->set_view_id(views::SOURCE_ID);
        $msk_id = $src->get_view_id();
        $this->assertSame(views::SOURCE_ID, $msk_id, $test_name);

        $test_name = 'a second view id of a source replaces the first';
        $src->set_view_id(views::WORD_ID);
        $msk_id = $src->get_view_id();
        $this->assertSame(views::WORD_ID, $msk_id, $test_name);

        $test_name = 'the view id of a formula is remembered';
        $frm = new formula($usr);
        $frm->set_view_id(views::WORD_ID);
        $msk_id = $frm->get_view_id();
        $this->assertSame(views::WORD_ID, $msk_id, $test_name);

        $test_name = 'the view id zero leaves a formula without preferred view';
        $frm->set_view_id(0);
        $msk_id = $frm->get_view_id();
        $this->assertSame(0, $msk_id, $test_name);
    }

    public function test_get_view(): void
    {
        $test_name = 'the view of a triple is the remembered view';
        $usr = CfgSandboxFixture::user();
        $trp = CfgSandboxFixture::triple($usr);
        $trp->set_view_id(views::MATH_CONST_ID);
        $msk_id = $trp->get_view()->id();
        $this->assertSame(views::MATH_CONST_ID, $msk_id, $test_name);

        $test_name = 'a triple without view has no view';
        $trp = CfgSandboxFixture::triple($usr);
        $msk = $trp->get_view();
        $this->assertNull($msk, $test_name);

        $test_name = 'the view of a component link is the view of the link';
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_view(CfgSandboxFixture::view($usr, views::WORD_ID, views::WORD_NAME));
        $msk_name = $cmp_lnk->get_view()->name();
        $this->assertSame(views::WORD_NAME, $msk_name, $test_name);

        $test_name = 'the view of a new component link has no id';
        $cmp_lnk = new component_link($usr);
        $msk_id = $cmp_lnk->get_view()->id();
        $this->assertSame(0, $msk_id, $test_name);
    }

    public function test_get_view_of_object_mapper(): void
    {
        $test_name = 'the view of a json object is created from its view json';
        $msg = new user_message(CfgSandboxFixture::user());
        $map = new object_mapper();
        $json = [json_fields::VIEW => [json_fields::NAME => views::WORD_NAME]];
        $msk_name = $map->get_view($json, $msg)->name();
        $this->assertSame(views::WORD_NAME, $msk_name, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a json object without view has no view';
        $msk = $map->get_view([json_fields::NAME => views::WORD_NAME], $msg);
        $this->assertNull($msk, $test_name);

        $test_name = 'a view name that the import has not created is reported';
        $map->get_view([json_fields::VIEW => views::WORD_NAME], $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::VIEW_MISSING_IMPORT, $err_id, $test_name);
    }

    public function test_get_style_id(): void
    {
        $test_name = 'the style id of a view is the id of the set style';
        $msk = CfgSandboxFixture::view(CfgSandboxFixture::user(), views::WORD_ID, views::WORD_NAME);
        $msk->set_style_by_id(view_styles::COL_SM_4_ID);
        $sty_id = $msk->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'a view without style has no style id';
        $msk = CfgSandboxFixture::view(CfgSandboxFixture::user(), views::WORD_ID, views::WORD_NAME);
        $sty_id = $msk->get_style_id();
        $this->assertNull($sty_id, $test_name);
    }

}
