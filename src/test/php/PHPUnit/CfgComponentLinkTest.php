<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;

final class CfgComponentLinkTest extends TestCase
{
    // the name of the link type "always" in component_link_types.csv, because component_link_type has no name const
    private const string ALWAYS_NAME = 'always';
    // a link type id that component_link_types.csv does not have
    private const int UNKNOWN_TYPE_ID = 999;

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

    public function test_pos_type(): void
    {
        $test_name = 'the position type set by its id returns the id';
        $cmp_lnk = new component_link(new user());
        $cmp_lnk->set_pos_type_by_id(position_types::SAME_LINE_ID);
        $pos_typ_id = $cmp_lnk->get_pos_type_id();
        $this->assertSame(position_types::SAME_LINE_ID, $pos_typ_id, $test_name);

        $test_name = 'the position type id null removes the position type id';
        $cmp_lnk = new component_link(new user());
        $cmp_lnk->set_pos_type_by_id(null);
        $pos_typ_id = $cmp_lnk->get_pos_type_id();
        $this->assertNull($pos_typ_id, $test_name);

        $test_name = 'the position type set by its id returns its code id';
        $cmp_lnk = new component_link(new user());
        $cmp_lnk->set_pos_type_by_id(position_types::SAME_LINE_ID);
        $pos_code_id = $cmp_lnk->get_pos_type_code_id();
        $this->assertSame(position_types::SAME_LINE, $pos_code_id, $test_name);

        $test_name = 'without position type the code id is null';
        $cmp_lnk = new component_link(new user());
        $cmp_lnk->set_pos_type_by_id(null);
        $pos_code_id = $cmp_lnk->get_pos_type_code_id();
        $this->assertNull($pos_code_id, $test_name);

        $test_name = 'the position type is the type with the id';
        $cmp_lnk = new component_link(new user());
        $cmp_lnk->set_pos_type_by_id(position_types::SAME_LINE_ID);
        $cmp_pos_typ = $cmp_lnk->get_pos_type();
        $pos_typ_id = $cmp_pos_typ->id();
        $this->assertSame(position_types::SAME_LINE_ID, $pos_typ_id, $test_name);

        $test_name = 'without position type no type is returned';
        $cmp_lnk = new component_link(new user());
        $cmp_lnk->set_pos_type_by_id(null);
        $cmp_pos_typ = $cmp_lnk->get_pos_type();
        $this->assertNull($cmp_pos_typ, $test_name);
    }

    public function test_set_view(): void
    {
        $test_name = 'the view of the link gives its id';
        $usr = new user();
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_view($this->start_view($usr));
        $msk_id = $cmp_lnk->view_id();
        $this->assertSame(views::START_ID, $msk_id, $test_name);

        $test_name = 'a view without id leaves the view id of the link zero';
        $usr = new user();
        $msk = new view($usr);
        $msk->set_name(views::START_NAME);
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_view($msk);
        $msk_id = $cmp_lnk->view_id();
        $this->assertSame(0, $msk_id, $test_name);
    }

    public function test_set_component(): void
    {
        $test_name = 'the component of the link gives its id';
        $usr = new user();
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_component($this->word_component($usr));
        $cmp_id = $cmp_lnk->component_id();
        $this->assertSame(components::WORD_ID, $cmp_id, $test_name);

        $test_name = 'a component without id leaves the component id of the link zero';
        $usr = new user();
        $cmp = new component($usr);
        $cmp->set_name(components::WORD_NAME);
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_component($cmp);
        $cmp_id = $cmp_lnk->component_id();
        $this->assertSame(0, $cmp_id, $test_name);
    }

    public function test_set_link_objects(): void
    {
        $test_name = 'the view and the component are copied to the other link';
        $usr = new user();
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_view($this->start_view($usr));
        $cmp_lnk->set_component($this->word_component($usr));
        $lnk_new = $cmp_lnk->set_link_objects(new component_link($usr));
        $msk_id = $lnk_new->view_id();
        $cmp_id = $lnk_new->component_id();
        $this->assertSame(views::START_ID, $msk_id, $test_name);
        $this->assertSame(components::WORD_ID, $cmp_id, $test_name);

        $test_name = 'a link without view and component removes them from the other link';
        $usr = new user();
        $lnk_new = new component_link($usr);
        $lnk_new->set_view($this->start_view($usr));
        $lnk_new->set_component($this->word_component($usr));
        $cmp_lnk = new component_link($usr);
        $lnk_new = $cmp_lnk->set_link_objects($lnk_new);
        $msk_id = $lnk_new->view_id();
        $cmp_id = $lnk_new->component_id();
        $this->assertSame(0, $msk_id, $test_name);
        $this->assertSame(0, $cmp_id, $test_name);
    }

    public function test_style(): void
    {
        $test_name = 'the style of the link is used before the style of the component';
        $usr = new user();
        $cmp = $this->word_component($usr);
        $cmp->set_style_by_id(view_styles::COL_SM_8_ID);
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_component($cmp);
        $cmp_lnk->set_style_by_id(view_styles::COL_SM_4_ID);
        $style = $cmp_lnk->get_style();
        $sty_id = $style->id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'the style id null of the link uses the style of the component';
        $usr = new user();
        $cmp = $this->word_component($usr);
        $cmp->set_style_by_id(view_styles::COL_SM_8_ID);
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_component($cmp);
        $cmp_lnk->set_style_by_id(null);
        $style = $cmp_lnk->get_style();
        $sty_id = $style->id();
        $this->assertSame(view_styles::COL_SM_8_ID, $sty_id, $test_name);

        $test_name = 'without a style of the component the style of the view is used';
        $usr = new user();
        $msk = $this->start_view($usr);
        $msk->set_style_by_id(view_styles::TEXT_LEFT_ID);
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_view($msk);
        $style = $cmp_lnk->get_style();
        $sty_id = $style->id();
        $this->assertSame(view_styles::TEXT_LEFT_ID, $sty_id, $test_name);

        $test_name = 'a link without any style has no style';
        $cmp_lnk = new component_link(new user());
        $style = $cmp_lnk->get_style();
        $this->assertNull($style, $test_name);

        $test_name = 'the style set by its code id returns the id of the style';
        $cmp_lnk = new component_link(new user());
        $cmp_lnk->set_style(view_styles::COL_SM_4);
        $sty_id = $cmp_lnk->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'the style code id null removes the style of the link';
        $cmp_lnk = new component_link(new user());
        $cmp_lnk->set_style(view_styles::COL_SM_4);
        $cmp_lnk->set_style(null);
        $sty_id = $cmp_lnk->get_style_id();
        $this->assertNull($sty_id, $test_name);
    }

    public function test_predicate(): void
    {
        $test_name = 'the link type of a new link is the default link type';
        $cmp_lnk = new component_link(new user());
        $lnk_typ_name = $cmp_lnk->predicate_name();
        $this->assertSame(self::ALWAYS_NAME, $lnk_typ_name, $test_name);

        $test_name = 'a link without link type has no link type name';
        $cmp_lnk = new component_link(new user());
        $cmp_lnk->set_predicate_id(null);
        $lnk_typ_name = $cmp_lnk->predicate_name();
        $this->assertSame('', $lnk_typ_name, $test_name);

        $test_name = 'the link type code id of a new link is the default code id';
        $cmp_lnk = new component_link(new user());
        $lnk_code_id = $cmp_lnk->get_predicate_code_id();
        $this->assertSame(component_link_type::DEFAULT, $lnk_code_id, $test_name);

        $test_name = 'an unknown link type id is named instead of the code id';
        $cmp_lnk = new component_link(new user());
        $cmp_lnk->set_predicate_id(self::UNKNOWN_TYPE_ID);
        $lnk_code_id = $cmp_lnk->get_predicate_code_id();
        $id_txt = strval(self::UNKNOWN_TYPE_ID);
        $this->assertStringContainsString($id_txt, $lnk_code_id, $test_name);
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
     * @param user $usr the user of the component
     * @return component the component that shows a word, known by its id and name
     */
    private function word_component(user $usr): component
    {
        $cmp = new component($usr);
        $cmp->set(components::WORD_ID, components::WORD_NAME);
        return $cmp;
    }

}
