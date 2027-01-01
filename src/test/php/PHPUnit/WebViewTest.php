<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\button;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebViewTest extends TestCase
{
    // the class of the logo link and the grey style of the link of the view that has shown the object
    private const string LOGO = html_base::CLASS_HTML . '="' . html_base::CLASS_LOGO . '"';
    private const string GREY = html_base::CLASS_HTML . '="' . styles::STYLE_GREY . '"';
    // the link that shows pi with the start view and the link that opens the edit view of pi to switch to it
    private const string LINK_PI_START = url_var::MASK . url_var::EQ . views::START_ID . '&amp;'
        . url_var::ID . url_var::EQ . word_names::PI_ID . '"';
    private const string LINK_SWITCH_PI = url_var::MASK . url_var::EQ . views::WORD_EDIT . '&amp;'
        . url_var::ID . url_var::EQ . word_names::PI_ID . '&amp;' . url_var::VIEW . url_var::EQ . views::START_ID . '"';
    // the name of the start view as the body of its link
    private const string START_LINK_BODY = '>' . views::START_NAME . '</' . html_base::A . '>';

    private mixed $ui_sys_keep = null;
    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->mtr_keep = $mtr ?? null;
        // the buttons and the tooltips of the links are in the system language
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->ui_sys_keep;
        $mtr = $this->mtr_keep;
    }

    public function test_sandbox_fld_order(): void
    {
        $test_name = 'the change preview of a view shows the view fields in the order of the view fields';
        $msk = new view();
        $fld_lst = $msk->sandbox_fld_order();
        $this->assertSame(view_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'a view has no plural, so the change preview orders no plural field';
        $fld_lst = $msk->sandbox_fld_order();
        $this->assertNotContains(word_fields::FLD_PLURAL, $fld_lst, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the view type field is changed by the url var of the view type';
        $msk = new view();
        $fld_to_url = $msk->db_fld_to_url();
        $url_key = $fld_to_url[view_fields::FLD_TYPE];
        $this->assertSame(url_var::VIEW_TYPE, $url_key, $test_name);

        $test_name = 'the id of a view is not changed by a url var';
        $fld_to_url = $msk->db_fld_to_url();
        $this->assertArrayNotHasKey(view_fields::FLD_ID, $fld_to_url, $test_name);
    }

    public function test_get_style_id(): void
    {
        $test_name = 'the style id of a view is the id of its style';
        $msk = new view();
        $msk->set_style_id(view_styles::COL_SM_4_ID);
        $sty_id = $msk->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'a view without style has no style id';
        $msk = new view();
        $sty_id = $msk->get_style_id();
        $this->assertNull($sty_id, $test_name);
    }

    public function test_type_code_id(): void
    {
        $test_name = 'the code id of the view type is taken from the request cache';
        global $ui_sys;
        $ui_sys = $this->view_type_cache();
        $msg = new user_message();
        $msk = new view();
        $msk->set_type_id(view_types::DEFAULT_ID);
        $typ_code_id = $msk->type_code_id($msg);
        $this->assertSame(view_types::DEFAULT, $typ_code_id, $test_name);

        $test_name = 'a view without type has no type code id';
        $msk = new view();
        $typ_code_id = $msk->type_code_id($msg);
        $this->assertSame('', $typ_code_id, $test_name);
    }

    public function test_dsp_navbar(): void
    {
        $test_name = 'the navbar of a view shows the user of the request';
        $msg = new user_message();
        $msk = $this->start_view();
        $dto = new data_object();
        $dto->usr = WebUserFixture::admin($msg);
        $navbar = $msk->dsp_navbar($dto);
        $this->assertStringContainsString(users::SYSTEM_ADMIN_NAME, $navbar, $test_name);

        $test_name = 'a view without id shows no navbar';
        $msk = new view();
        // the error text, which the view echoes, is not part of the navbar
        ob_start();
        $navbar = $msk->dsp_navbar();
        ob_end_clean();
        $this->assertSame('', $navbar, $test_name);
    }

    public function test_dsp_navbar_html_no_view(): void
    {
        $test_name = 'the navbar without view shows the user of the request';
        global $ui_sys;
        $msg = new user_message();
        $dto = new data_object();
        $dto->usr = WebUserFixture::admin($msg);
        $ui_sys = $dto;
        $msk = $this->start_view();
        $navbar = $msk->dsp_navbar_html_no_view();
        $this->assertStringContainsString(users::SYSTEM_ADMIN_NAME, $navbar, $test_name);

        $test_name = 'the navbar without view offers no change of the view';
        $navbar = $msk->dsp_navbar_html_no_view();
        $this->assertStringNotContainsString(button::IMG_EDIT_FA, $navbar, $test_name);
    }

    public function test_dsp_navbar_simple(): void
    {
        $test_name = 'the simple navbar shows the logo of the pod';
        $msk = $this->start_view();
        $navbar = $msk->dsp_navbar_simple();
        $this->assertStringContainsString(self::LOGO, $navbar, $test_name);

        $test_name = 'the simple navbar offers no change of the view';
        $navbar = $msk->dsp_navbar_simple();
        $this->assertStringNotContainsString(button::IMG_EDIT_FA, $navbar, $test_name);
    }

    public function test_open_link(): void
    {
        $test_name = 'the open link shows the object with the view';
        $msk = $this->start_view();
        $lnk_html = $msk->open_link(word_names::PI_ID, word_names::PI);
        $this->assertStringContainsString(self::LINK_PI_START, $lnk_html, $test_name);

        $test_name = 'the open link of a view that has not shown the object is not grey';
        $lnk_html = $msk->open_link(word_names::PI_ID, word_names::PI);
        $this->assertStringNotContainsString(self::GREY, $lnk_html, $test_name);
    }

    public function test_used_link(): void
    {
        $test_name = 'the link of the view that has shown the object is grey';
        $msk = $this->start_view();
        $lnk_html = $msk->used_link(word_names::PI_ID, word_names::PI);
        $this->assertStringContainsString(self::GREY, $lnk_html, $test_name);

        $test_name = 'without object name the tooltip of the link has no placeholder of the name';
        $lnk_html = $msk->used_link(word_names::PI_ID);
        $this->assertStringNotContainsString(msg_id::VAR_START, $lnk_html, $test_name);
    }

    public function test_switch_link(): void
    {
        $test_name = 'the switch link opens the edit view of the object with the view to switch to';
        $msk = $this->start_view();
        $lnk_html = $msk->switch_link(word_names::PI_ID, views::WORD_EDIT, word_names::PI);
        $this->assertStringContainsString(self::LINK_SWITCH_PI, $lnk_html, $test_name);

        $test_name = 'the switch link shows the switch icon instead of the name of the view';
        $lnk_html = $msk->switch_link(word_names::PI_ID, views::WORD_EDIT, word_names::PI);
        $this->assertStringNotContainsString(self::START_LINK_BODY, $lnk_html, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the type of the view is taken from the url var of the view type';
        $msg = new user_message();
        $msk = new view();
        $msk->url_mapper([url_var::ID => views::START_ID, url_var::VIEW_TYPE => view_types::DEFAULT_ID], $msg);
        $typ_id = $msk->type_id($msg);
        $this->assertSame(view_types::DEFAULT_ID, $typ_id, $test_name);

        $test_name = 'a url without view type leaves the view without type';
        $msk = new view();
        $msk->url_mapper([url_var::ID => views::START_ID], $msg);
        $typ_id = $msk->type_id($msg);
        $this->assertNull($typ_id, $test_name);
    }

    /**
     * @return data_object the request cache with the default view type
     */
    private function view_type_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose view type the asserts read
        $typ_lst = new type_lists();
        $typ_lst->set_view_types([
            WebSmallFixture::type_json(view_types::DEFAULT_ID, view_types::DEFAULT, view_types::DEFAULT_NAME),
        ], $msg);
        $dto = new data_object();
        $dto->typ_lst_cache = $typ_lst;
        return $dto;
    }

    /**
     * @return view the start view with its id and name, as the api sends it
     */
    private function start_view(): view
    {
        $msk = new view();
        $msk->set_id(views::START_ID);
        $msk->set_name(views::START_NAME);
        return $msk;
    }
}
