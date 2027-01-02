<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebFormulaTest extends TestCase
{
    // the user expression of the diameter formula as it is shown, with the quotes escaped against stored xss
    private const string DIAMETER_ESCAPED = '= &quot;' . word_names::CIRCUMFERENCE . '&quot; / &quot;'
        . word_names::PI . '&quot;';
    // the row id of the view type "formula" in db_code_links/view_types.csv, which has no const
    private const int FORMULA_VIEW_TYPE_ID = 18;
    // the option of the calc type as the type selector shows it, preselected or only offered
    private const string SELECTED_CALC = '<option value="' . formula_types::CALC_ID . '"  selected >'
        . formula_types::CALC_NAME . '</option>';
    private const string CALC_OPTION_TEXT = '>' . formula_types::CALC_NAME . '<';
    // the preselected option of the formula view, which the view of this test is named after by its code id
    private const string SELECTED_FORMULA_VIEW = '<option value="' . views::FORMULA_ID . '"  selected >'
        . views::FORMULA . '</option>';
    // the links to the page and to the edit view of a formula, which are named by their code id without the view cache
    private const string LINK_SCALE_TO_SEC = url_var::MASK . url_var::EQ . views::FORMULA . '&amp;'
        . url_var::ID . url_var::EQ . formula_names::SCALE_TO_SEC_ID . '"';
    private const string LINK_EDIT_SCALE_TO_SEC = url_var::MASK . url_var::EQ . views::FORMULA_EDIT . '&amp;'
        . url_var::ID . url_var::EQ . formula_names::SCALE_TO_SEC_ID . '"';
    // a formula name with html, which is shown escaped
    private const string NAME_HTML = '<b>' . formula_names::SCALE_TO_SEC . '</b>';

    private mixed $previousMtr = null;
    private mixed $previousUiSys = null;
    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $mtr, $ui_sys, $sys;
        $this->previousMtr = $mtr ?? null;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $ui_sys = null;
        $sys = null;
        // a translator that shows the message id, so that no selector text depends on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }

    protected function tearDown(): void
    {
        global $mtr, $ui_sys, $sys;
        $mtr = $this->previousMtr;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
    }

    public function test_api_par_from_url(): void
    {
        $test_name = 'a refresh asks the backend to recalculate the field of the refresh';
        $frm = new formula();
        $api_par = $frm->api_par_from_url([
            url_var::REFRESH => url_var::REFRESH_LATEX,
            url_var::USER_EXPRESSION => formula_names::DIAMETER,
        ]);
        $refresh = $api_par[url_var::REFRESH];
        $this->assertSame(url_var::REFRESH_LATEX, $refresh, $test_name);

        $test_name = 'a page request without refresh needs no additional api parameter';
        $api_par = $frm->api_par_from_url([url_var::USER_EXPRESSION => formula_names::DIAMETER]);
        $this->assertSame([], $api_par, $test_name);
    }

    public function test_dsp_type_selector(): void
    {
        $test_name = 'the formula type selector offers the formula types';
        $frm = new formula();
        $sel_html = $frm->dsp_type_selector(views::FORMULA_EDIT, $this->formula_type_cache());
        $this->assertStringContainsString(self::CALC_OPTION_TEXT, $sel_html, $test_name);

        $test_name = 'without type list the selector logs the missing cache and takes the request cache';
        global $ui_sys, $sys;
        $ui_sys = (object)['typ_lst_cache' => $this->formula_type_cache()];
        $sys = $this->busy_log_writer();
        $sel_html = $frm->dsp_type_selector(views::FORMULA_EDIT, null);
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
        $this->assertStringContainsString(self::CALC_OPTION_TEXT, $sel_html, $test_name);
    }

    public function test_formula_type_selector(): void
    {
        $test_name = 'the type of the formula is preselected';
        $msg = new user_message();
        $frm = new formula();
        $frm->set_type_id(formula_types::CALC_ID);
        $sel_html = $frm->formula_type_selector(views::FORMULA_EDIT, $msg, $this->formula_type_cache());
        $this->assertStringContainsString(self::SELECTED_CALC, $sel_html, $test_name);

        $test_name = 'without type list the type is preselected from the request cache and the missing list is logged';
        global $ui_sys, $sys;
        $ui_sys = (object)['typ_lst_cache' => $this->formula_type_cache()];
        $sys = $this->busy_log_writer();
        $sel_html = $frm->formula_type_selector(views::FORMULA_EDIT, $msg, null);
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
        $this->assertStringContainsString(self::SELECTED_CALC, $sel_html, $test_name);
    }

    public function test_expression_latex_link(): void
    {
        $test_name = 'the latex expression is shown as html, e.g. the fraction of the increase';
        $frm = new formula();
        $frm->set_latex(formula_names::INCREASE_LATEX);
        $ltx_html = $frm->expression_latex_link();
        $this->assertStringContainsString(styles::FRAC, $ltx_html, $test_name);

        $test_name = 'a formula without latex shows no latex expression';
        $frm = new formula();
        $ltx_html = $frm->expression_latex_link();
        $this->assertSame('', $ltx_html, $test_name);
    }

    public function test_expression_link(): void
    {
        $test_name = 'the user expression is shown on one line with the quotes around the term names';
        $frm = new formula();
        $frm->set_usr_text(formula_names::DIAMETER);
        $exp_html = $frm->expression_link();
        $this->assertStringContainsString(formula_names::DIAMETER, $exp_html, $test_name);
        $this->assertStringContainsString(styles::TEXT_NOWRAP, $exp_html, $test_name);

        $test_name = 'a formula without user expression shows no expression';
        $frm = new formula();
        $exp_html = $frm->expression_link();
        $this->assertSame('', $exp_html, $test_name);
    }

    public function test_name_link(): void
    {
        $test_name = 'the name of a formula links to the page of the formula';
        $frm = $this->scale_to_sec();
        $lnk_html = $frm->name_link();
        $this->assertStringContainsString(self::LINK_SCALE_TO_SEC, $lnk_html, $test_name);

        $test_name = 'a formula name with html is shown as text and not as html';
        $frm->set_name(self::NAME_HTML);
        $lnk_html = $frm->name_link();
        $this->assertStringNotContainsString(self::NAME_HTML, $lnk_html, $test_name);
    }

    public function test_edit_link(): void
    {
        $test_name = 'the edit link of a formula opens the edit view of the formula';
        $frm = $this->scale_to_sec();
        $lnk_html = $frm->edit_link();
        $this->assertStringContainsString(self::LINK_EDIT_SCALE_TO_SEC, $lnk_html, $test_name);

        $test_name = 'the edit link has no tooltip, because it would only repeat the name';
        $lnk_html = $frm->edit_link();
        $this->assertStringNotContainsString(html_base::TITLE_HTML, $lnk_html, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the user expression of the url is the expression of the formula';
        $msg = new user_message();
        $url_arr = [
            url_var::ACTION => url_var::CRUD_CREATE,
            url_var::NAME => formula_names::SCALE_TO_SEC,
            url_var::USER_EXPRESSION => formula_names::SCALE_TO_SEC_EXP,
        ];
        $frm = new formula();
        $frm->url_mapper($url_arr, $msg);
        $usr_exp = $frm->get_usr_text();
        $this->assertSame(formula_names::SCALE_TO_SEC_EXP, $usr_exp, $test_name);

        $test_name = 'the expression of the url is outdated after a refresh of the expression';
        $url_arr[url_var::REFRESH] = url_var::REFRESH_EXPRESSION;
        $frm = new formula();
        $frm->url_mapper($url_arr, $msg);
        $usr_exp = $frm->get_usr_text();
        $this->assertSame('', $usr_exp, $test_name);
    }

    public function test_view_selector(): void
    {
        $test_name = 'the view of the formula is preselected';
        global $ui_sys;
        $msg = new user_message();
        $ui_sys = $this->view_type_cache();
        $frm = new formula();
        $frm->view_id = views::FORMULA_ID;
        $sel_html = $frm->view_selector(views::FORMULA_EDIT, $this->formula_and_word_view($msg), $msg);
        $this->assertStringContainsString(self::SELECTED_FORMULA_VIEW, $sel_html, $test_name);

        $test_name = 'a view that is not made for formulas is not offered';
        $sel_html = $frm->view_selector(views::FORMULA_EDIT, $this->formula_and_word_view($msg), $msg);
        $this->assertStringNotContainsString(views::WORD_NAME, $sel_html, $test_name);
    }

    public function test_has_verb(): void
    {
        $test_name = 'a formula that uses the verb of in its expression has the verb';
        $frm = new formula();
        $frm->set_ref_text(formula_names::PARTS_IN_PERCENT_DB);
        $vrb = WebPhraseFixture::named_verb(verbs::OF_ID, verbs::OF, verbs::OF_NAME);
        $has_vrb = $frm->has_verb($vrb);
        $this->assertTrue($has_vrb, $test_name);

        $test_name = 'a formula that does not use the verb is a in its expression has not the verb';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $has_vrb = $frm->has_verb($vrb);
        $this->assertFalse($has_vrb, $test_name);
    }

    public function test_impact(): void
    {
        $test_name = 'the impact of a formula is the impact that the backend has calculated';
        $frm = new formula();
        $frm->impact = impacts::HIGH;
        $impact = $frm->impact();
        $this->assertSame(impacts::HIGH, $impact, $test_name);

        $test_name = 'a new formula has the impact zero';
        $frm = new formula();
        $impact = $frm->impact();
        $this->assertSame(0.0, $impact, $test_name);
    }

    public function test_need_all(): void
    {
        $test_name = 'a formula that needs all values is calculated only if all values are set';
        $frm = new formula();
        $frm->need_all_val = true;
        $need_all = $frm->need_all();
        $this->assertTrue($need_all, $test_name);

        $test_name = 'a new formula is calculated also if some values are missing';
        $frm = new formula();
        $need_all = $frm->need_all();
        $this->assertFalse($need_all, $test_name);
    }

    public function test_user_expression(): void
    {
        $test_name = 'the user expression is shown with escaped quotes';
        $frm = new formula();
        $frm->set_usr_text(formula_names::DIAMETER);
        $usr_exp = $frm->user_expression();
        $this->assertSame(self::DIAMETER_ESCAPED, $usr_exp, $test_name);

        $test_name = 'a formula without user expression shows an empty expression';
        $frm = new formula();
        $usr_exp = $frm->user_expression();
        $this->assertSame('', $usr_exp, $test_name);
    }

    public function test_sandbox_fld_order(): void
    {
        $test_name = 'the change preview shows the fields of a formula in the order of all formula fields';
        $frm = new formula();
        $fld_lst = $frm->sandbox_fld_order();
        $this->assertSame(formula_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'the field order of a formula has no field of a source e.g. the doi';
        $fld_lst = $frm->sandbox_fld_order();
        $this->assertNotContains(fields::FLD_DOI, $fld_lst, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the all needed field of a formula is posted as the need all url var';
        $frm = new formula();
        $fld_map = $frm->db_fld_to_url();
        $need_all_var = $fld_map[formula_fields::FLD_ALL_NEEDED];
        $this->assertSame(url_var::NEED_ALL, $need_all_var, $test_name);

        $test_name = 'the last update of a formula is set by the system and no form may post it';
        $fld_map = $frm->db_fld_to_url();
        $this->assertArrayNotHasKey(fields::FLD_LAST_UPDATE, $fld_map, $test_name);
    }

    /**
     * @return type_lists the type cache with the calc formula type
     */
    private function formula_type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a helper, whose type the asserts of the type selectors read
        $typ_lst = new type_lists();
        $typ_lst->set_formula_types([WebSmallFixture::type_json(
            formula_types::CALC_ID, formula_types::CALC, formula_types::CALC_NAME)], $msg);
        return $typ_lst;
    }

    /**
     * @return data_object the request cache with the default view type and the view type for formulas
     */
    private function view_type_cache(): data_object
    {
        $msg = new user_message(); // not reported: a helper, whose view types the asserts of test_view_selector read
        $typ_lst = new type_lists();
        $typ_lst->set_view_types([
            WebSmallFixture::type_json(view_types::DEFAULT_ID, view_types::DEFAULT, view_types::DEFAULT_NAME),
            WebSmallFixture::type_json(self::FORMULA_VIEW_TYPE_ID, view_types::FORMULA, view_types::FORMULA),
        ], $msg);
        $dto = new data_object();
        $dto->typ_lst_cache = $typ_lst;
        return $dto;
    }

    /**
     * @param user_message $msg to report a view that is added twice
     * @return view_list the formula view, which is made for formulas, and the word view, which is not
     */
    private function formula_and_word_view(user_message $msg): view_list
    {
        $msk_lst = new view_list();
        $msk = new view();
        $msk->set_id(views::FORMULA_ID);
        $msk->set_name(views::FORMULA);
        $msk->set_type_id(self::FORMULA_VIEW_TYPE_ID);
        $msk_lst->add($msk, $msg);
        $msk = new view();
        $msk->set_id(views::WORD_ID);
        $msk->set_name(views::WORD_NAME);
        $msk->set_type_id(view_types::DEFAULT_ID);
        $msk_lst->add($msk, $msg);
        return $msk_lst;
    }

    /**
     * a writer of the system log that is busy, because writing the log needs the db consts of env.php,
     * so that a logged error is only counted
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
     * @return formula the formula to scale minutes to seconds with its id and name, as the api sends it
     */
    private function scale_to_sec(): formula
    {
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TO_SEC_ID);
        $frm->set_name(formula_names::SCALE_TO_SEC);
        return $frm;
    }
}
