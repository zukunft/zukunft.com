<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;

final class CfgViewTest extends TestCase
{
    // a style code id that view_styles.csv does not have
    private const string UNKNOWN_STYLE = 'not-a-style';

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgViewFixture::system_with_types();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_add_component(): void
    {
        $test_name = 'a component added to a view is placed at the first position';
        $usr = new user();
        $msk = $this->start_view($usr);
        $cmp_lnk = $this->word_component_link($usr);
        $msg = $msk->add_component($cmp_lnk);
        $pos = $cmp_lnk->get_pos();
        $this->assertTrue($msg->is_ok(), $test_name);
        $this->assertSame(1, $pos, $test_name);

        $test_name = 'a component with an empty name is not added and the reason is reported';
        $usr = new user();
        $msk = $this->start_view($usr);
        $cmp = new component($usr);
        $cmp->set_name('');
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_component($cmp);
        $msg = $msk->add_component($cmp_lnk);
        $cmp_cnt = $msk->component_links();
        $this->assertFalse($msg->is_ok(), $test_name);
        $this->assertSame(0, $cmp_cnt, $test_name);
    }

    public function test_component_links(): void
    {
        $test_name = 'a view with one added component has one component link';
        $usr = new user();
        $msk = $this->start_view($usr);
        $msk->add_component($this->word_component_link($usr));
        $cmp_cnt = $msk->component_links();
        $this->assertSame(1, $cmp_cnt, $test_name);

        $test_name = 'a new view has no component link';
        $msk = $this->start_view(new user());
        $cmp_cnt = $msk->component_links();
        $this->assertSame(0, $cmp_cnt, $test_name);

        $test_name = 'a view with an added component has components';
        $usr = new user();
        $msk = $this->start_view($usr);
        $msk->add_component($this->word_component_link($usr));
        $has_cmp = $msk->has_components();
        $this->assertTrue($has_cmp, $test_name);

        $test_name = 'a new view has no components';
        $msk = $this->start_view(new user());
        $has_cmp = $msk->has_components();
        $this->assertFalse($has_cmp, $test_name);
    }

    public function test_style(): void
    {
        $test_name = 'the style set by its id returns the style with the id';
        $msk = $this->start_view(new user());
        $msk->set_style_by_id(view_styles::COL_SM_8_ID);
        $style = $msk->get_style();
        $sty_code_id = $style->get_code_id();
        $this->assertSame(view_styles::COL_SM_8, $sty_code_id, $test_name);

        $test_name = 'the style id null removes the style';
        $msk = $this->start_view(new user());
        $msk->set_style_by_id(view_styles::COL_SM_8_ID);
        $msk->set_style_by_id(null);
        $style = $msk->get_style();
        $this->assertNull($style, $test_name);

        $test_name = 'the style set by its code id returns the id of the style';
        $usr = new user();
        $msg = new user_message($usr);
        $msk = $this->start_view($usr);
        $msk->set_style(view_styles::COL_SM_8, $msg);
        $sty_id = $msk->get_style_id();
        $this->assertSame(view_styles::COL_SM_8_ID, $sty_id, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'an unknown style code id is reported and removes the style';
        $usr = new user();
        $msg = new user_message($usr);
        $msk = $this->start_view($usr);
        $msk->set_style_by_id(view_styles::COL_SM_8_ID);
        $msk->set_style(self::UNKNOWN_STYLE, $msg);
        $style = $msk->get_style();
        $msg_txt = $msg->text();
        $this->assertNull($style, $test_name);
        $this->assertStringContainsString(self::UNKNOWN_STYLE, $msg_txt, $test_name);
    }

    public function test_type(): void
    {
        $test_name = 'the type of a view is named by the type list';
        $msk = $this->start_view(new user());
        $msk->type_id = view_types::DEFAULT_ID;
        $typ_name = $msk->type_name();
        $this->assertSame(view_types::DEFAULT_NAME, $typ_name, $test_name);

        $test_name = 'a view without type has an empty type name';
        $msk = $this->start_view(new user());
        $typ_name = $msk->type_name();
        $this->assertSame('', $typ_name, $test_name);

        $test_name = 'the type of a view gives the code id of the type';
        $msk = $this->start_view(new user());
        $msk->type_id = view_types::DEFAULT_ID;
        $typ_code_id = $msk->type_code_id();
        $this->assertSame(view_types::DEFAULT, $typ_code_id, $test_name);

        $test_name = 'a view without type has no type code id';
        $msk = $this->start_view(new user());
        $typ_code_id = $msk->type_code_id();
        $this->assertNull($typ_code_id, $test_name);
    }

    /**
     * @param user $usr the user of the view
     * @return view the start view known by its id and name
     */
    private function start_view(user $usr): view
    {
        $msk = new view($usr);
        $msk->set(views::START_ID, views::START_NAME);
        return $msk;
    }

    /**
     * @param user $usr the user of the link
     * @return component_link the link to the component that shows a word, without view and position
     */
    private function word_component_link(user $usr): component_link
    {
        $cmp = new component($usr);
        $cmp->set(components::WORD_ID, components::WORD_NAME);
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_component($cmp);
        return $cmp_lnk;
    }

}
