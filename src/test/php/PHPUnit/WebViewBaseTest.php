<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_base;

/**
 * the functions that a view inherits from the view base, called on a view, because the view base has no var name
 */
final class WebViewBaseTest extends TestCase
{
    // the id of the entry type in view_types.csv, for which view_types has only the code id
    private const int TYPE_ENTRY_ID = 2;
    // the hidden fields with the opening value of a form field (see db_object::add_pre_value)
    private const string PRE_TYPE_ENTRY = 'name="' . url_var::PRE . url_var::VIEW_TYPE . '" value="'
        . self::TYPE_ENTRY_ID . '"';
    private const string PRE_TYPE_DEFAULT = 'name="' . url_var::PRE . url_var::VIEW_TYPE . '" value="'
        . view_types::DEFAULT_ID . '"';
    private const string PRE_STYLE = 'name="' . url_var::PRE . url_var::STYLE . '" value="'
        . view_styles::COL_SM_4_ID . '"';
    private const string PRE_STYLE_NONE = 'name="' . url_var::PRE . url_var::STYLE . '" value=""';
    // the start of the navbar html of a view (see view::dsp_navbar_bs)
    private const string NAVBAR_START = '<nav';
    // the link to the edit view of the start view, which is named by its code id without the view cache
    private const string LINK_START_EDIT = url_var::MASK . url_var::EQ . views::VIEW_EDIT . '&amp;'
        . url_var::ID . url_var::EQ . views::START_ID . '"';
    // a view name with html, which is shown escaped
    private const string NAME_HTML = '<b>' . views::START_NAME . '</b>';

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $ui_sys = null;
        // the selectors label their fields in the system language
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
        $mtr = $this->previousMtr;
    }

    public function test_dsp_navbar(): void
    {
        global $sys;

        $test_name = 'the navbar of the base view is an error text that names the class and is logged';
        $sys = $this->busy_log_writer();
        $navbar = new view_base()->dsp_navbar();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(view_base::class, $navbar, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the base view shows no navbar html, because only a child view knows its navbar';
        $navbar = new view_base()->dsp_navbar();
        $this->assertStringNotContainsString(self::NAVBAR_START, $navbar, $test_name);
    }

    public function test_name_link(): void
    {
        $test_name = 'the name of a view links to the edit view of the view';
        $msk = new view();
        $msk->set_id(views::START_ID);
        $msk->set_name(views::START_NAME);
        $lnk_html = $msk->name_link();
        $this->assertStringContainsString(self::LINK_START_EDIT, $lnk_html, $test_name);

        $test_name = 'a view name with html is shown as text and not as html';
        $msk->set_name(self::NAME_HTML);
        $lnk_html = $msk->name_link();
        $this->assertStringNotContainsString(self::NAME_HTML, $lnk_html, $test_name);
    }

    public function test_view_type_selector(): void
    {
        $test_name = 'the type of the view is preselected and sent as the opening value';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $msk = new view();
        $msk->set_type_id(self::TYPE_ENTRY_ID);
        $sel_html = $msk->view_type_selector(views::VIEW_EDIT, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_TYPE_ENTRY, $sel_html, $test_name);

        $test_name = 'a view without type preselects the default type';
        $msk = new view();
        $sel_html = $msk->view_type_selector(views::VIEW_ADD, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_TYPE_DEFAULT, $sel_html, $test_name);
    }

    public function test_style_selector(): void
    {
        $test_name = 'the style of the view is preselected and sent as the opening value';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $msk = new view();
        $msk->set_style_id(view_styles::COL_SM_4_ID);
        $sel_html = $msk->style_selector(views::VIEW_EDIT, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_STYLE, $sel_html, $test_name);

        $test_name = 'a view without style has no opening style';
        $msk = new view();
        $sel_html = $msk->style_selector(views::VIEW_ADD, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_STYLE_NONE, $sel_html, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the style of the view is taken from the url';
        $msg = new user_message();
        $msk = new view();
        $msk->url_mapper([url_var::ID => views::START_ID, url_var::STYLE => view_styles::COL_SM_4_ID], $msg);
        $sty_id = $msk->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'a url without style leaves the view without style';
        $msk = new view();
        $msk->url_mapper([url_var::ID => views::START_ID], $msg);
        $sty_id = $msk->get_style_id();
        $this->assertNull($sty_id, $test_name);
    }

    /**
     * a writer of the system log that is busy, because writing the log needs the db consts of env.php,
     * so it drops the log entry but counts the error
     * @return object the system object with only the vars that log_err reads and writes
     */
    private function busy_log_writer(): object
    {
        return (object)[
            'log_writing' => true,
            'log_dropped' => 0,
            'echo_errors' => false,
            'errors' => 0,
            'error_texts' => [],
            'error_links' => [],
        ];
    }

    /**
     * @return type_lists the type cache with the default and the entry view type and one style
     */
    private function type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts of the selectors read
        $typ_lst = new type_lists();
        $typ_lst->set_view_types([
            WebSmallFixture::type_json(view_types::DEFAULT_ID, view_types::DEFAULT, view_types::DEFAULT_NAME),
            WebSmallFixture::type_json(self::TYPE_ENTRY_ID, view_types::ENTRY, view_types::ENTRY),
        ], $msg);
        $typ_lst->set_view_styles([
            WebSmallFixture::type_json(view_styles::COL_SM_4_ID, view_styles::COL_SM_4, view_styles::COL_SM_4_NAME),
        ], $msg);
        return $typ_lst;
    }
}
