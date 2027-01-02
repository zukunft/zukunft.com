<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\html_names;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebComponentTest extends TestCase
{
    // the text that word_name shows for a component that is not of the phrase name type
    private const string MISSING_TYPE_TEXT = 'Missing component type';
    // the header of the form to add a component, which form_edit has as a fixed text
    private const string HEADER_ADD = 'Create a view component';
    // the preselected option of a selector, which is followed by the name of the entry
    private const string SELECTED_TEXT = ' selected >' . component_types::TEXT;
    private const string SELECTED_DEFAULT = ' selected >' . component_types::SHOW_NAME;
    // the component name as sub title and as summary line and the description as paragraph
    private const string SUB_TITLE = '<' . html_base::H5 . '>' . components::WORD_NAME;
    private const string SUMMARY = '<' . html_base::SUMMARY . '>' . components::WORD_NAME;
    private const string PARAGRAPH = '<' . html_base::P . '>' . components::WORD_COM;
    // the hidden fields with the opening value of a form field (see db_object::add_pre_value)
    private const string PRE_TYPE_TEXT = 'name="' . url_var::PRE . url_var::COMPONENT_TYPE . '" value="'
        . component_types::TEXT_ID . '"';
    private const string PRE_TYPE_DEFAULT = 'name="' . url_var::PRE . url_var::COMPONENT_TYPE . '" value="'
        . component_types::SHOW_NAME_ID . '"';
    private const string PRE_STYLE = 'name="' . url_var::PRE . url_var::STYLE . '" value="'
        . view_styles::COL_SM_4_ID . '"';
    private const string PRE_STYLE_NONE = 'name="' . url_var::PRE . url_var::STYLE . '" value=""';
    private const string PRE_FORMULA = 'name="' . url_var::PRE . url_var::FORMULA . '" value="'
        . formula_names::SCALE_TO_SEC_ID . '"';
    private const string PRE_FORMULA_NONE = 'name="' . url_var::PRE . url_var::FORMULA . '" value="0"';
    // the datalist option of the phrase pi, which carries the id as data attribute
    private const string OPTION_PI = html_names::DATA_VALUE . '="' . word_names::PI_ID . '"';
    // the hidden field with the id of the component that the edit form changes
    private const string HIDDEN_ID = 'name="' . url_var::ID . '" value="' . components::WORD_ID . '"';
    // the link to the edit view of the component, which is named by its code id without the view cache
    private const string LINK_EDIT = url_var::MASK . url_var::EQ . views::COMPONENT_EDIT . '&amp;'
        . url_var::ID . url_var::EQ . components::WORD_ID . '"';
    // a user given text with html, which is shown escaped
    private const string TEXT_HTML = '<b>' . components::WORD_NAME . '</b>';
    // the end tag of a collapsed block
    private const string DETAILS_END = '</' . html_base::DETAILS . '>';
    // the texts of the log tests and a url value that is no number
    private const string ERR_TEXT = 'the component type list is missing';
    private const string DEBUG_TEXT = 'the component is shown';
    private const string NOT_A_NUMBER = 'col';

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;
    private mixed $previousMtr = null;
    private mixed $previousDebug = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        global $debug;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $this->previousDebug = $debug ?? null;
        $ui_sys = (object)['typ_lst_cache' => $this->type_cache()];
        // the selectors and forms label their fields in the system language
        $mtr = new Translator();
        $debug = 0;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        global $debug;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
        $mtr = $this->previousMtr;
        $debug = $this->previousDebug;
    }

    public function test_pos_type_code_id(): void
    {
        $test_name = 'the code id of the position type is taken from the type list';
        $typ_lst = $this->type_cache();
        $cmp = new component();
        $pos_code_id = $cmp->pos_type_code_id($typ_lst);
        $this->assertSame(position_types::DEFAULT, $pos_code_id, $test_name);

        $test_name = 'without a type list the position type has no code id and the missing list is an error';
        global $sys;
        $sys = $this->busy_log_writer();
        $pos_code_id = $cmp->pos_type_code_id(null);
        $err_cnt = $sys->errors;
        $this->assertSame('', $pos_code_id, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_style_code_id(): void
    {
        $test_name = 'the code id of the style is taken from the type list';
        $typ_lst = $this->type_cache();
        $cmp = new component();
        $cmp->style_id = view_styles::COL_SM_4_ID;
        $sty_code_id = $cmp->style_code_id($typ_lst);
        $this->assertSame(view_styles::COL_SM_4, $sty_code_id, $test_name);

        $test_name = 'a component without style has no style code id';
        $cmp = new component();
        $sty_code_id = $cmp->style_code_id($typ_lst);
        $this->assertSame('', $sty_code_id, $test_name);
    }

    public function test_no_row_style(): void
    {
        $test_name = 'a name field uses the style for the component and not for the row';
        $cmp = new component();
        $no_row = $cmp->no_row_style(component_types::FORM_FIELD_NAME);
        $this->assertTrue($no_row, $test_name);

        $test_name = 'a text uses the style for the row';
        $no_row = $cmp->no_row_style(component_types::TEXT);
        $this->assertFalse($no_row, $test_name);
    }

    public function test_needs_row_components(): void
    {
        $test_name = 'a button sets its own rows';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $cmp = new component();
        $cmp->set_type_id(component_types::FORM_BUTTON_SAVE_ID);
        $own_rows = $cmp->needs_row_components($typ_lst, $msg);
        $this->assertTrue($own_rows, $test_name);

        $test_name = 'a text gets the rows of the view';
        $cmp->set_type_id(component_types::TEXT_ID);
        $own_rows = $cmp->needs_row_components($typ_lst, $msg);
        $this->assertFalse($own_rows, $test_name);
    }

    public function test_word_name(): void
    {
        $test_name = 'a phrase name component shows the name of the phrase';
        $msg = new user_message();
        $phr = WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI);
        $cmp = new component();
        $cmp->set_type_id(component_types::PHRASE_NAME_ID);
        $phr_name = $cmp->word_name($phr, $msg);
        $this->assertSame(word_names::PI, $phr_name, $test_name);

        $test_name = 'a component of another type shows that the phrase name type is missing';
        $cmp->set_type_id(component_types::TEXT_ID);
        $phr_name = $cmp->word_name($phr, $msg);
        $this->assertSame(self::MISSING_TYPE_TEXT, $phr_name, $test_name);
    }

    public function test_get_style_id(): void
    {
        $test_name = 'the style id of a component is the id of its style';
        $cmp = new component();
        $cmp->style_id = view_styles::COL_SM_4_ID;
        $sty_id = $cmp->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'a component without style has no style id';
        $cmp = new component();
        $sty_id = $cmp->get_style_id();
        $this->assertNull($sty_id, $test_name);
    }

    public function test_type_code_id(): void
    {
        $test_name = 'the code id of the component type is taken from the type list';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $cmp = new component();
        $cmp->set_type_id(component_types::TEXT_ID);
        $typ_code_id = $cmp->type_code_id($typ_lst, $msg);
        $this->assertSame(component_types::TEXT, $typ_code_id, $test_name);

        $test_name = 'a component without type has no type code id and the missing type is an error';
        global $sys;
        $sys = $this->busy_log_writer();
        $cmp = new component();
        $typ_code_id = $cmp->type_code_id($typ_lst, $msg);
        $err_cnt = $sys->errors;
        $this->assertSame('', $typ_code_id, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_is_button(): void
    {
        $test_name = 'a save button is a button';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $cmp = new component();
        $cmp->set_type_id(component_types::FORM_BUTTON_SAVE_ID);
        $is_btn = $cmp->is_button($typ_lst, $msg);
        $this->assertTrue($is_btn, $test_name);

        $test_name = 'a text is no button';
        $cmp->set_type_id(component_types::TEXT_ID);
        $is_btn = $cmp->is_button($typ_lst, $msg);
        $this->assertFalse($is_btn, $test_name);
    }

    public function test_is_hidden(): void
    {
        $test_name = 'the end of a form is hidden';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $cmp = new component();
        $cmp->set_type_id(component_types::FORM_END_ID);
        $is_hidden = $cmp->is_hidden($typ_lst, $msg);
        $this->assertTrue($is_hidden, $test_name);

        $test_name = 'a text is not hidden';
        $cmp->set_type_id(component_types::TEXT_ID);
        $is_hidden = $cmp->is_hidden($typ_lst, $msg);
        $this->assertFalse($is_hidden, $test_name);
    }

    public function test_is_list_group(): void
    {
        $test_name = 'a sub title combines several lists';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $cmp = new component();
        $cmp->set_type_id(component_types::SYSTEM_SUB_TITLE_ID);
        $is_grp = $cmp->is_list_group($typ_lst, $msg);
        $this->assertTrue($is_grp, $test_name);

        $test_name = 'a text combines no lists';
        $cmp->set_type_id(component_types::TEXT_ID);
        $is_grp = $cmp->is_list_group($typ_lst, $msg);
        $this->assertFalse($is_grp, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the component type field is changed by the url var of the component type';
        $cmp = new component();
        $fld_to_url = $cmp->db_fld_to_url();
        $url_key = $fld_to_url[component_fields::FLD_TYPE];
        $this->assertSame(url_var::COMPONENT_TYPE, $url_key, $test_name);

        $test_name = 'the id of a component is not changed by a url var';
        $fld_to_url = $cmp->db_fld_to_url();
        $this->assertArrayNotHasKey(component_fields::FLD_ID, $fld_to_url, $test_name);
    }

    public function test_component_type_selector(): void
    {
        $test_name = 'the type of the component is preselected and sent as the opening value';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $cmp = new component();
        $cmp->set_type_id(component_types::TEXT_ID);
        $sel_html = $cmp->component_type_selector(views::COMPONENT_EDIT, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_TYPE_TEXT, $sel_html, $test_name);

        $test_name = 'a component without type preselects the default type';
        $cmp = new component();
        $sel_html = $cmp->component_type_selector(views::COMPONENT_ADD, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_TYPE_DEFAULT, $sel_html, $test_name);
    }

    public function test_type_selector(): void
    {
        $test_name = 'the type of the component is preselected';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $cmp = new component();
        $cmp->set_type_id(component_types::TEXT_ID);
        $sel_html = $cmp->type_selector(views::COMPONENT_EDIT, $typ_lst, $msg);
        $this->assertStringContainsString(self::SELECTED_TEXT, $sel_html, $test_name);

        $test_name = 'a component without type has the default type selected';
        $cmp = new component();
        $sel_html = $cmp->type_selector(views::COMPONENT_ADD, $typ_lst, $msg);
        $this->assertStringContainsString(self::SELECTED_DEFAULT, $sel_html, $test_name);
    }

    public function test_style_selector(): void
    {
        $test_name = 'the style of the component is preselected and sent as the opening value';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $cmp = new component();
        $cmp->style_id = view_styles::COL_SM_4_ID;
        $sel_html = $cmp->style_selector(views::COMPONENT_EDIT, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_STYLE, $sel_html, $test_name);

        $test_name = 'a component without style has no opening style';
        $cmp = new component();
        $sel_html = $cmp->style_selector(views::COMPONENT_ADD, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_STYLE_NONE, $sel_html, $test_name);
    }

    public function test_formula_selector(): void
    {
        $test_name = 'the formula of the component is preselected and sent as the opening value';
        $frm_lst = $this->formula_list();
        $cmp = new component();
        $cmp->formula_id = formula_names::SCALE_TO_SEC_ID;
        $sel_html = $cmp->formula_selector(views::COMPONENT_EDIT, $frm_lst);
        $this->assertStringContainsString(self::PRE_FORMULA, $sel_html, $test_name);

        $test_name = 'a component without formula sends the zero id as the opening formula';
        $cmp = new component();
        $sel_html = $cmp->formula_selector(views::COMPONENT_ADD, $frm_lst);
        $this->assertStringContainsString(self::PRE_FORMULA_NONE, $sel_html, $test_name);
    }

    public function test_phrase_selector(): void
    {
        $test_name = 'the phrases of the list are suggested with their id';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI), $msg);
        $cmp = new component();
        $sel_html = $cmp->phrase_selector($phr_lst, url_var::PHRASE_ROW, views::COMPONENT_EDIT);
        $this->assertStringContainsString(self::OPTION_PI, $sel_html, $test_name);

        $test_name = 'an empty phrase list suggests no phrase';
        $sel_html = $cmp->phrase_selector(new phrase_list(), url_var::PHRASE_ROW, views::COMPONENT_EDIT);
        $this->assertStringNotContainsString(self::OPTION_PI, $sel_html, $test_name);
    }

    public function test_name_sub_title(): void
    {
        $test_name = 'the name of the component is shown as a sub title';
        $cmp = new component();
        $cmp->set_name(components::WORD_NAME);
        $sub_title = $cmp->name_sub_title();
        $this->assertStringContainsString(self::SUB_TITLE, $sub_title, $test_name);

        $test_name = 'a name with html is shown escaped';
        $cmp->set_name(self::TEXT_HTML);
        $sub_title = $cmp->name_sub_title();
        $this->assertStringNotContainsString(self::TEXT_HTML, $sub_title, $test_name);
    }

    public function test_description_text(): void
    {
        $test_name = 'the description of the component is shown as a paragraph';
        $cmp = new component();
        $cmp->set_description(components::WORD_COM);
        $desc_txt = $cmp->description_text();
        $this->assertStringContainsString(self::PARAGRAPH, $desc_txt, $test_name);

        $test_name = 'a description with html is shown escaped';
        $cmp->set_description(self::TEXT_HTML);
        $desc_txt = $cmp->description_text();
        $this->assertStringNotContainsString(self::TEXT_HTML, $desc_txt, $test_name);
    }

    public function test_details_start(): void
    {
        $test_name = 'the collapsed block has the name of the component as the summary line';
        $cmp = new component();
        $cmp->set_name(components::WORD_NAME);
        $start = $cmp->details_start();
        $this->assertStringContainsString(self::SUMMARY, $start, $test_name);

        $test_name = 'a name with html is shown escaped in the summary line';
        $cmp->set_name(self::TEXT_HTML);
        $start = $cmp->details_start();
        $this->assertStringNotContainsString(self::TEXT_HTML, $start, $test_name);
    }

    public function test_details_end(): void
    {
        $test_name = 'the end closes the collapsed block';
        $cmp = new component();
        $cmp->set_name(components::WORD_NAME);
        $end = $cmp->details_end();
        $this->assertSame(self::DETAILS_END, $end, $test_name);

        $test_name = 'the end shows no name, because the summary line is part of the start';
        $end = $cmp->details_end();
        $this->assertStringNotContainsString(components::WORD_NAME, $end, $test_name);
    }

    public function test_name_link(): void
    {
        $test_name = 'the name of a component links to the edit view of the component';
        $cmp = new component();
        $cmp->set_id(components::WORD_ID);
        $cmp->set_name(components::WORD_NAME);
        $lnk_html = $cmp->name_link();
        $this->assertStringContainsString(self::LINK_EDIT, $lnk_html, $test_name);

        $test_name = 'a component name with html is shown as text and not as html';
        $cmp->set_name(self::TEXT_HTML);
        $lnk_html = $cmp->name_link();
        $this->assertStringNotContainsString(self::TEXT_HTML, $lnk_html, $test_name);
    }

    public function test_form_edit(): void
    {
        $test_name = 'the edit form of a component sends the id of the changed component';
        $cmp = new component();
        $cmp->set_id(components::WORD_ID);
        $cmp->set_name(components::WORD_NAME);
        $frm_html = $cmp->form_edit('', '', '', '', '');
        $this->assertStringContainsString(self::HIDDEN_ID, $frm_html, $test_name);

        $test_name = 'the form of a component without id adds a new component';
        $cmp = new component();
        $frm_html = $cmp->form_edit('', '', '', '', '');
        $this->assertStringContainsString(self::HEADER_ADD, $frm_html, $test_name);
    }

    public function test_log_err(): void
    {
        global $sys;

        $test_name = 'an error of a component is counted and shown with its text';
        $sys = $this->busy_log_writer(true);
        $cmp = new component();
        ob_start();
        $cmp->log_err(self::ERR_TEXT);
        $err_out = ob_get_clean();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(self::ERR_TEXT, $err_out, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'without the echo of errors the error is counted but not shown';
        $sys = $this->busy_log_writer();
        ob_start();
        $cmp->log_err(self::ERR_TEXT);
        $err_out = ob_get_clean();
        $err_cnt = $sys->errors;
        $this->assertSame('', $err_out, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_log_debug(): void
    {
        global $debug;

        $test_name = 'a debug message of a component is shown above the fixed debug levels';
        $debug = url_var::DEBUG_LEVEL_MAX_FIXED + 1;
        $cmp = new component();
        ob_start();
        $cmp->log_debug(self::DEBUG_TEXT);
        $dbg_out = ob_get_clean();
        $this->assertStringContainsString(self::DEBUG_TEXT, $dbg_out, $test_name);

        $test_name = 'without debug level a debug message is not shown';
        $debug = 0;
        ob_start();
        $cmp->log_debug(self::DEBUG_TEXT);
        $dbg_out = ob_get_clean();
        $this->assertSame('', $dbg_out, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the style of the component is taken from the url';
        $msg = new user_message();
        $cmp = new component();
        $cmp->url_mapper([url_var::ID => components::WORD_ID, url_var::STYLE => view_styles::COL_SM_4_ID], $msg);
        $sty_id = $cmp->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'a style in the url that is no number sets no style';
        $cmp = new component();
        $cmp->url_mapper([url_var::ID => components::WORD_ID, url_var::STYLE => self::NOT_A_NUMBER], $msg);
        $sty_id = $cmp->get_style_id();
        $this->assertNull($sty_id, $test_name);
    }

    /**
     * a writer of the system log that is busy, because writing the log needs the db consts of env.php,
     * so it drops the log entry but counts the error
     * @param bool $echo_errors true to show an error at the moment it happens like in a test run
     * @return object the system object with only the vars that log_err reads and writes
     */
    private function busy_log_writer(bool $echo_errors = false): object
    {
        return (object)[
            'log_writing' => true,
            'log_dropped' => 0,
            'echo_errors' => $echo_errors,
            'api_answer' => false,
            'errors' => 0,
            'error_texts' => [],
            'error_links' => [],
        ];
    }

    /**
     * @return formula_list the formulas that a calculated component can show, here only scale minute to sec
     */
    private function formula_list(): formula_list
    {
        $msg = new user_message(); // not reported: a helper, whose list the asserts of the formula selector read
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TO_SEC_ID);
        $frm->set_name(formula_names::SCALE_TO_SEC);
        $frm_lst = new formula_list();
        $frm_lst->add($frm, $msg);
        return $frm_lst;
    }

    /**
     * @return type_lists the type cache with the component types, the default position type and one style
     */
    private function type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose code ids the asserts read
        $typ_lst = new type_lists();
        $typ_lst->set_component_types([
            WebSmallFixture::type_json(
                component_types::FORM_BUTTON_SAVE_ID,
                component_types::FORM_BUTTON_SAVE,
                component_types::FORM_BUTTON_SAVE
            ),
            WebSmallFixture::type_json(component_types::TEXT_ID, component_types::TEXT, component_types::TEXT),
            WebSmallFixture::type_json(
                component_types::PHRASE_NAME_ID, component_types::PHRASE_NAME, component_types::PHRASE_NAME),
            WebSmallFixture::type_json(
                component_types::FORM_END_ID, component_types::FORM_END, component_types::FORM_END),
            WebSmallFixture::type_json(
                component_types::SYSTEM_SUB_TITLE_ID,
                component_types::SYSTEM_SUB_TITLE,
                component_types::SYSTEM_SUB_TITLE
            ),
            WebSmallFixture::type_json(
                component_types::SHOW_NAME_ID, component_types::SHOW_NAME, component_types::SHOW_NAME),
        ], $msg);
        $typ_lst->set_position_types([
            WebSmallFixture::type_json(position_types::DEFAULT_ID, position_types::DEFAULT, position_types::BELOW_NAME),
        ], $msg);
        $typ_lst->set_view_styles([
            WebSmallFixture::type_json(view_styles::COL_SM_4_ID, view_styles::COL_SM_4, view_styles::COL_SM_4_NAME),
        ], $msg);
        return $typ_lst;
    }
}
