<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\component\component_link;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\test\php\create\test_const;

final class WebComponentLinkTest extends TestCase
{
    // the hidden fields with the opening value of a form field (see db_object::add_pre_value)
    private const string PRE_POS_TYPE = 'name="' . url_var::PRE . url_var::POSITION_TYPE . '" value="'
        . position_types::BELOW_ID . '"';
    private const string PRE_POS_TYPE_NONE = 'name="' . url_var::PRE . url_var::POSITION_TYPE . '" value=""';
    private const string PRE_STYLE = 'name="' . url_var::PRE . url_var::STYLE . '" value="'
        . view_styles::COL_SM_4_ID . '"';
    private const string PRE_STYLE_NONE = 'name="' . url_var::PRE . url_var::STYLE . '" value=""';
    // a url value that is no number
    private const string NOT_A_NUMBER = 'below';
    // the names of the start view and the word component as the body of their links
    private const string START_LINK_BODY = '>' . views::START_NAME . '</' . html_base::A . '>';
    private const string WORD_LINK_BODY = '>' . components::WORD_NAME . '</' . html_base::A . '>';

    private mixed $ui_sys_keep = null;
    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->mtr_keep = $mtr ?? null;
        // the selectors label their fields in the system language
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->ui_sys_keep;
        $mtr = $this->mtr_keep;
    }

    public function test_set_view(): void
    {
        $test_name = 'the view of the component link is set';
        $cmp_lnk = new component_link();
        $cmp_lnk->set_view($this->view(views::START_ID, views::START_NAME));
        $msk = $cmp_lnk->get_view();
        $msk_name = $msk?->name();
        $this->assertSame(views::START_NAME, $msk_name, $test_name);

        $test_name = 'the view of the component link is removed';
        $cmp_lnk->set_view(null);
        $msk = $cmp_lnk->get_view();
        $this->assertNull($msk, $test_name);
    }

    public function test_set_view_id(): void
    {
        $test_name = 'the view of the component link is set by its id';
        $cmp_lnk = new component_link();
        $cmp_lnk->set_view_id(views::START_ID);
        $msk = $cmp_lnk->get_view();
        $msk_id = $msk?->id();
        $this->assertSame(views::START_ID, $msk_id, $test_name);

        $test_name = 'a view set by its id has no name, so the component link has none';
        $cmp_lnk->set_view($this->view(views::START_ID, views::START_NAME));
        $cmp_lnk->set_component($this->component(components::WORD_ID, components::WORD_NAME));
        $cmp_lnk->set_view_id(views::START_ID);
        $lnk_name = $cmp_lnk->name();
        $this->assertSame('', $lnk_name, $test_name);
    }

    public function test_set_component_id(): void
    {
        $test_name = 'the component of the link is set by its id';
        $cmp_lnk = new component_link();
        $cmp_lnk->set_component_id(components::WORD_ID);
        $cmp = $cmp_lnk->get_component();
        $cmp_id = $cmp?->id();
        $this->assertSame(components::WORD_ID, $cmp_id, $test_name);

        $test_name = 'a component set by its id has no name, so the component link has none';
        $cmp_lnk->set_view($this->view(views::START_ID, views::START_NAME));
        $cmp_lnk->set_component($this->component(components::WORD_ID, components::WORD_NAME));
        $cmp_lnk->set_component_id(components::WORD_ID);
        $lnk_name = $cmp_lnk->name();
        $this->assertSame('', $lnk_name, $test_name);
    }

    public function test_name_linked(): void
    {
        $test_name = 'the view and the component of a link are both linked';
        $cmp_lnk = new component_link();
        $cmp_lnk->set_view($this->view(views::START_ID, views::START_NAME));
        $cmp_lnk->set_component($this->component(components::WORD_ID, components::WORD_NAME));
        $lnk_html = $cmp_lnk->name_linked();
        $this->assertStringContainsString(self::START_LINK_BODY, $lnk_html, $test_name);
        $this->assertStringContainsString(self::WORD_LINK_BODY, $lnk_html, $test_name);

        $test_name = 'a new link of an add form without linked objects links nothing';
        $cmp_lnk = new component_link();
        $lnk_html = $cmp_lnk->name_linked();
        $this->assertSame('', $lnk_html, $test_name);
    }

    public function test_get_component(): void
    {
        $test_name = 'the linked component is returned with its name';
        $cmp_lnk = new component_link();
        $cmp_lnk->set_component($this->component(components::WORD_ID, components::WORD_NAME));
        $cmp = $cmp_lnk->get_component();
        $cmp_name = $cmp?->name();
        $this->assertSame(components::WORD_NAME, $cmp_name, $test_name);

        $test_name = 'a new component link has no component';
        $cmp_lnk = new component_link();
        $cmp = $cmp_lnk->get_component();
        $this->assertNull($cmp, $test_name);
    }

    public function test_get_style_id(): void
    {
        $test_name = 'the style of the api message overwrites the style of the linked component';
        $msg = new user_message();
        $cmp_lnk = new component_link();
        $lnk_json = [json_fields::ID => test_const::LINK_ID, json_fields::STYLE => view_styles::COL_SM_4_ID];
        $cmp_lnk->api_mapper($lnk_json, $msg);
        $sty_id = $cmp_lnk->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'a component link without style keeps the style of the component';
        $cmp_lnk = new component_link();
        $sty_id = $cmp_lnk->get_style_id();
        $this->assertNull($sty_id, $test_name);
    }

    public function test_link_type(): void
    {
        $test_name = 'the link type of a component link is its position type from the request cache';
        global $ui_sys;
        $ui_sys = $this->position_cache();
        $cmp_lnk = new component_link();
        $cmp_lnk->pos_type_id = position_types::BELOW_ID;
        $lnk_typ = $cmp_lnk->link_type();
        $typ_code_id = $lnk_typ?->get_code_id();
        $this->assertSame(position_types::BELOW, $typ_code_id, $test_name);

        $test_name = 'a component link with the default position has no link type';
        $cmp_lnk = new component_link();
        $lnk_typ = $cmp_lnk->link_type();
        $this->assertNull($lnk_typ, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the position type field is changed by the url var of the position type';
        $cmp_lnk = new component_link();
        $fld_to_url = $cmp_lnk->db_fld_to_url();
        $url_key = $fld_to_url[component_fields::FLD_POS_TYPE];
        $this->assertSame(url_var::POSITION_TYPE, $url_key, $test_name);

        $test_name = 'the linked component is not changed by a url var of the component link';
        $fld_to_url = $cmp_lnk->db_fld_to_url();
        $this->assertArrayNotHasKey(component_fields::FLD_ID, $fld_to_url, $test_name);
    }

    public function test_component_pos_type_selector(): void
    {
        $test_name = 'the position type of the link is preselected and sent as the opening value';
        $typ_lst = $this->type_cache();
        $cmp_lnk = new component_link();
        $cmp_lnk->pos_type_id = position_types::BELOW_ID;
        $sel_html = $cmp_lnk->component_pos_type_selector(views::COMPONENT_LINK_EDIT, $typ_lst);
        $this->assertStringContainsString(self::PRE_POS_TYPE, $sel_html, $test_name);

        $test_name = 'a link without position type has no opening position type';
        $cmp_lnk = new component_link();
        $sel_html = $cmp_lnk->component_pos_type_selector(views::COMPONENT_LINK_ADD, $typ_lst);
        $this->assertStringContainsString(self::PRE_POS_TYPE_NONE, $sel_html, $test_name);
    }

    public function test_component_style_selector(): void
    {
        $test_name = 'the style of the link is preselected and sent as the opening value';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $cmp_lnk = new component_link();
        $cmp_lnk->url_mapper([url_var::ID => test_const::LINK_ID, url_var::STYLE => view_styles::COL_SM_4_ID], $msg);
        $sel_html = $cmp_lnk->component_style_selector(views::COMPONENT_LINK_EDIT, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_STYLE, $sel_html, $test_name);

        $test_name = 'a link without style has no opening style';
        $cmp_lnk = new component_link();
        $sel_html = $cmp_lnk->component_style_selector(views::COMPONENT_LINK_ADD, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_STYLE_NONE, $sel_html, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the position type of the link is taken from the url';
        $msg = new user_message();
        $cmp_lnk = new component_link();
        $url_arr = [url_var::ID => test_const::LINK_ID, url_var::POSITION_TYPE => position_types::BELOW_ID];
        $cmp_lnk->url_mapper($url_arr, $msg);
        $pos_typ_id = $cmp_lnk->pos_type_id;
        $this->assertSame(position_types::BELOW_ID, $pos_typ_id, $test_name);

        $test_name = 'a position type in the url that is no number sets no position type';
        $cmp_lnk = new component_link();
        $cmp_lnk->url_mapper([url_var::ID => test_const::LINK_ID, url_var::POSITION_TYPE => self::NOT_A_NUMBER], $msg);
        $pos_typ_id = $cmp_lnk->pos_type_id;
        $this->assertNull($pos_typ_id, $test_name);
    }

    /**
     * @param int $id the id of the view
     * @param string $name the name of the view
     * @return view the view with the id and the name
     */
    private function view(int $id, string $name): view
    {
        $msk = new view();
        $msk->set_id($id);
        $msk->set_name($name);
        return $msk;
    }

    /**
     * @param int $id the id of the component
     * @param string $name the name of the component
     * @return component the component with the id and the name
     */
    private function component(int $id, string $name): component
    {
        $cmp = new component();
        $cmp->set_id($id);
        $cmp->set_name($name);
        return $cmp;
    }

    /**
     * @return data_object the request cache with the position type below
     */
    private function position_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose position type the asserts read
        $typ_lst = new type_lists();
        $typ_lst->set_position_types([
            WebSmallFixture::type_json(position_types::BELOW_ID, position_types::BELOW, position_types::BELOW_NAME),
        ], $msg);
        $dto = new data_object();
        $dto->typ_lst_cache = $typ_lst;
        return $dto;
    }

    /**
     * @return type_lists the type cache with the position type below and one style
     */
    private function type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts of the selectors read
        $typ_lst = new type_lists();
        $typ_lst->set_position_types([
            WebSmallFixture::type_json(position_types::BELOW_ID, position_types::BELOW, position_types::BELOW_NAME),
        ], $msg);
        $typ_lst->set_view_styles([
            WebSmallFixture::type_json(view_styles::COL_SM_4_ID, view_styles::COL_SM_4, view_styles::COL_SM_4_NAME),
        ], $msg);
        return $typ_lst;
    }
}
