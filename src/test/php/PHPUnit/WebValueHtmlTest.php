<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\element\element;
use Zukunft\ZukunftCom\main\php\web\element\element_group;
use Zukunft\ZukunftCom\main\php\web\figure\figure_list;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\phrase\term_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\result\result_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the html of the values, results, figures and their lists and groups, whose links need the url of this pod
 */
final class WebValueHtmlTest extends TestCase
{
    // the start of a link, which every phrase link has
    private const string LINK_START = '<' . html_base::A . ' ' . html_base::HREF;
    // the start of a table header cell
    private const string TH_START = '<' . html_base::TH;
    // the url var of an id, which a link to a new object does not have
    private const string ID_PAR = url_var::ID . url_var::EQ;
    // the id of the Pi value or result in a link
    private const string ID_PI = self::ID_PAR . values::PI_ID;
    // the views that a link opens, named by the code id, because the db-free test has no view ids
    private const string MASK_PAR = url_var::MASK . url_var::EQ;
    private const string MASK_VALUE = self::MASK_PAR . views::VALUE;
    private const string MASK_VALUE_ADD = self::MASK_PAR . views::VALUE_ADD_DETAIL;
    private const string MASK_VALUE_EDIT = self::MASK_PAR . views::VALUE_EDIT;
    private const string MASK_VALUE_DEL = self::MASK_PAR . views::VALUE_DEL;
    private const string MASK_RESULT_EDIT = self::MASK_PAR . views::RESULT_EDIT;
    private const string MASK_REF_EDIT = self::MASK_PAR . views::REF_EDIT;
    // the number of figures of a list of the Pi result and the Pi value
    private const int FIGURES_RESULT_AND_VALUE = 2;

    private mixed $ui_sys_keep = null;
    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $ui_sys, $mtr;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->mtr_keep = $mtr ?? null;
        // the phrase types name the unit of a number and the translator the tooltips of the buttons and marks
        $ui_sys = WebPhraseFixture::request_cache();
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys, $mtr;
        $ui_sys = $this->ui_sys_keep;
        $mtr = $this->mtr_keep;
    }

    public function test_value_dsp_tbl(): void
    {
        $test_name = 'the table cell of a value that the user has changed is in the user colour';
        $msg = new user_message();
        $val = $this->value_pi();
        $val->set_is_std(false);
        $cell_html = $val->dsp_tbl($msg);
        $this->assertStringContainsString(styles::STYLE_USER, $cell_html, $test_name);

        $test_name = 'the table cell of a standard value is not in the user colour';
        $val = $this->value_pi();
        $cell_html = $val->dsp_tbl($msg);
        $this->assertStringNotContainsString(styles::STYLE_USER, $cell_html, $test_name);
    }

    public function test_value_dsp_tbl_std(): void
    {
        $test_name = 'the standard table cell of a value links the edit view of the value';
        $msg = new user_message();
        $val = $this->value_pi();
        $cell_html = $val->dsp_tbl_std($msg);
        $this->assertStringContainsString(self::MASK_VALUE_EDIT, $cell_html, $test_name);
        $this->assertStringContainsString(self::ID_PI, $cell_html, $test_name);

        $test_name = 'the standard table cell is not in the user colour';
        $cell_html = $val->dsp_tbl_std($msg);
        $this->assertStringNotContainsString(styles::STYLE_USER, $cell_html, $test_name);
    }

    public function test_value_dsp_tbl_usr(): void
    {
        $test_name = 'the user table cell of a value is in the user colour';
        $msg = new user_message();
        $val = $this->value_pi();
        $cell_html = $val->dsp_tbl_usr($msg);
        $this->assertStringContainsString(styles::STYLE_USER, $cell_html, $test_name);

        $test_name = 'the user table cell of a new value links no id';
        $val = new value();
        $cell_html = $val->dsp_tbl_usr($msg);
        $this->assertStringNotContainsString(self::ID_PAR, $cell_html, $test_name);
    }

    public function test_value_with_unit_and_info(): void
    {
        $test_name = 'the measure of a value is named behind the number';
        $msg = new user_message();
        $kwh = WebPhraseFixture::word_phrase(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID);
        $val = $this->value_of(values::PI_ID, values::PI, [$this->pi(), $kwh]);
        $val_html = $val->with_unit_and_info($msg);
        $this->assertStringContainsString(word_names::KWH, $val_html, $test_name);

        $test_name = 'a value without phrases links no phrase';
        $val = new value();
        $val_html = $val->with_unit_and_info($msg);
        $this->assertStringNotContainsString(self::LINK_START, $val_html, $test_name);
    }

    public function test_value_btn_add(): void
    {
        $test_name = 'the add button of a value opens the add view with the group of the value';
        $val = $this->value_pi();
        $btn_html = $val->btn_add();
        $this->assertStringContainsString(self::MASK_VALUE_ADD, $btn_html, $test_name);
        $this->assertStringContainsString(self::ID_PI, $btn_html, $test_name);

        $test_name = 'the add button of a new value presets no group';
        $val = new value();
        $btn_html = $val->btn_add();
        $this->assertStringNotContainsString(self::ID_PAR, $btn_html, $test_name);
    }

    public function test_value_btn_edit(): void
    {
        $test_name = 'the edit button of a value opens the edit view of the value';
        $val = $this->value_pi();
        $btn_html = $val->btn_edit();
        $this->assertStringContainsString(self::MASK_VALUE_EDIT, $btn_html, $test_name);
        $this->assertStringContainsString(self::ID_PI, $btn_html, $test_name);

        $test_name = 'the edit button of a new value names no value';
        $val = new value();
        $btn_html = $val->btn_edit();
        $this->assertStringNotContainsString(self::ID_PAR, $btn_html, $test_name);
    }

    public function test_value_btn_del(): void
    {
        $test_name = 'the delete button of a value opens the delete view of the value';
        $val = $this->value_pi();
        $btn_html = $val->btn_del();
        $this->assertStringContainsString(self::MASK_VALUE_DEL, $btn_html, $test_name);
        $this->assertStringContainsString(self::ID_PI, $btn_html, $test_name);

        $test_name = 'the delete button of a new value names no value';
        $val = new value();
        $btn_html = $val->btn_del();
        $this->assertStringNotContainsString(self::ID_PAR, $btn_html, $test_name);
    }

    public function test_value_name_link(): void
    {
        $test_name = 'the name link of a value links its phrases';
        $msg = new user_message();
        $val = $this->value_pi();
        $lnk_html = $val->name_link($msg);
        $this->assertStringContainsString(word_names::MATH, $lnk_html, $test_name);

        $test_name = 'the name link of a value does not link the phrases of the header again';
        $val = $this->value_pi();
        $lnk_html = $val->name_link($msg, $this->math_list($msg));
        $this->assertStringNotContainsString(word_names::MATH, $lnk_html, $test_name);
    }

    public function test_value_ref_selector(): void
    {
        $test_name = 'the reference of a phrase of the value can be changed with the change icon';
        $msg = new user_message();
        $val = $this->value_pi();
        $sel_html = $val->ref_selector(views::VALUE_EDIT, $msg, '', $this->pi_refs($msg));
        $this->assertStringContainsString(self::MASK_REF_EDIT, $sel_html, $test_name);

        $test_name = 'a value whose phrases have no reference shows no change icon';
        $val = $this->value_of(values::E_ID, values::E, [$this->zh()]);
        $sel_html = $val->ref_selector(views::VALUE_EDIT, $msg, '', $this->pi_refs($msg));
        $this->assertStringNotContainsString(self::MASK_REF_EDIT, $sel_html, $test_name);
    }

    public function test_value_list_list_unit(): void
    {
        $test_name = 'the list with units names the measure behind the number';
        $msg = new user_message();
        $kwh = WebPhraseFixture::word_phrase(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID);
        $val_lst = new value_list();
        $val_lst->add($this->value_of(values::PI_ID, values::PI, [$this->pi(), $kwh]), $msg);
        $lst_html = $val_lst->list_unit($msg);
        $this->assertStringContainsString(word_names::KWH, $lst_html, $test_name);

        $test_name = 'an empty value list shows nothing';
        $val_lst = new value_list();
        $lst_html = $val_lst->list_unit($msg);
        $this->assertSame('', $lst_html, $test_name);
    }

    public function test_value_list_table_header_by_related_columns(): void
    {
        $test_name = 'the header of a table of one value names the phrase of the page';
        $msg = new user_message();
        $val_lst = new value_list();
        $val_lst->add($this->value_pi(), $msg);
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY), $msg);
        $head_html = $val_lst->table_header_by_related_columns($msg, $phr_lst);
        $this->assertStringContainsString(word_names::CITY, $head_html, $test_name);

        $test_name = 'an empty value list has no header';
        $val_lst = new value_list();
        $head_html = $val_lst->table_header_by_related_columns($msg, $phr_lst);
        $this->assertSame('', $head_html, $test_name);
    }

    public function test_value_list_table(): void
    {
        $test_name = 'each row of the value table names the phrase that the header does not name';
        $msg = new user_message();
        $val_lst = new value_list();
        $val_lst->add($this->value_pi(), $msg);
        $val_lst->add($this->value_of(values::E_ID, values::E, [$this->zh(), $this->math()]), $msg);
        $tbl_html = $val_lst->table($msg);
        $this->assertStringContainsString(word_names::ZH, $tbl_html, $test_name);

        $test_name = 'the table of an empty value list has no header';
        $val_lst = new value_list();
        $tbl_html = $val_lst->table($msg);
        $this->assertStringNotContainsString(self::TH_START, $tbl_html, $test_name);
    }

    public function test_sandbox_value_number_symbols(): void
    {
        $test_name = 'the symbol of the scaling is shown behind the number';
        global $ui_sys;
        $msg = new user_message();
        $ui_sys = $this->mio_symbol_cache();
        $mio = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $val = $this->value_of(values::PI_ID, values::PI, [$this->pi(), $mio]);
        $sym_html = $val->number_symbols($msg);
        $this->assertStringContainsString(word_names::MIO_SHORT, $sym_html, $test_name);

        $test_name = 'a number without a scaling or a measure has no symbol';
        $val = $this->value_pi();
        $sym_html = $val->number_symbols($msg);
        $this->assertSame('', $sym_html, $test_name);
    }

    public function test_sandbox_value_phrase_link_list(): void
    {
        $test_name = 'the phrases of a number are linked';
        $msg = new user_message();
        $val = $this->value_pi();
        $lnk_html = $val->phrase_link_list($msg);
        $this->assertStringContainsString(word_names::MATH, $lnk_html, $test_name);

        $test_name = 'the phrases of the header are not linked again for the number';
        $lnk_html = $val->phrase_link_list($msg, $this->math_list($msg));
        $this->assertStringNotContainsString(word_names::MATH, $lnk_html, $test_name);
    }

    public function test_sandbox_value_value_edit_link(): void
    {
        $test_name = 'the number of a value links the page of the value';
        $msg = new user_message();
        $val = $this->value_pi();
        $num_html = $val->value_edit_link($msg);
        $this->assertStringContainsString(self::MASK_VALUE, $num_html, $test_name);

        $test_name = 'the number of a result links the page of the result and not of a value';
        $res = $this->result_pi();
        $num_html = $res->value_edit_link($msg);
        $this->assertStringNotContainsString(self::MASK_VALUE, $num_html, $test_name);
    }

    public function test_result_display_linked(): void
    {
        $test_name = 'the phrases of a result are linked';
        $res = $this->result_pi();
        $lnk_html = $res->display_linked();
        $this->assertStringContainsString(word_names::MATH, $lnk_html, $test_name);

        $test_name = 'the phrases of the header are not linked again for the result';
        $msg = new user_message();
        $res = $this->result_pi();
        $lnk_html = $res->display_linked($this->math_list($msg));
        $this->assertStringNotContainsString(word_names::MATH, $lnk_html, $test_name);
    }

    public function test_result_expression_figures_link(): void
    {
        $test_name = 'the formula of a result links each number used';
        $msg = new user_message();
        $res = $this->result_pi();
        $res->expression_parts = [$this->value_pi()->figure()];
        $exp_html = $res->expression_figures_link($msg);
        $this->assertStringContainsString(self::ID_PI, $exp_html, $test_name);

        $test_name = 'a result without the numbers used shows no formula';
        $res = $this->result_pi();
        $exp_html = $res->expression_figures_link($msg);
        $this->assertSame('', $exp_html, $test_name);
    }

    public function test_result_expression_latex_link(): void
    {
        $test_name = 'the latex of the formula of a result links its terms';
        $msg = new user_message();
        $res = $this->result_pi();
        $res->frm = $this->formula_with_term_pi($msg);
        $ltx_html = $res->expression_latex_link();
        $this->assertStringContainsString(self::LINK_START, $ltx_html, $test_name);

        $test_name = 'a result without a formula has no latex';
        $res = $this->result_pi();
        $ltx_html = $res->expression_latex_link();
        $this->assertSame('', $ltx_html, $test_name);
    }

    public function test_result_list_display_linked(): void
    {
        $test_name = 'the result list links the phrases of its results';
        $res_lst = new result_list();
        $res_lst->add_result($this->result_pi());
        $lst_html = $res_lst->display_linked();
        $this->assertStringContainsString(word_names::MATH, $lst_html, $test_name);

        $test_name = 'an empty result list links nothing';
        $res_lst = new result_list();
        $lst_html = $res_lst->display_linked();
        $this->assertSame('', $lst_html, $test_name);
    }

    public function test_result_list_table(): void
    {
        $test_name = 'each row of the result table names the phrase that the header does not name';
        $msg = new user_message();
        $res_lst = new result_list();
        $res_lst->add_result($this->result_pi());
        $res = $this->result_pi();
        $res->set_id(values::E_ID);
        $res->grp = new group();
        $res->grp->add($this->zh());
        $res->grp->add($this->math());
        $res_lst->add_result($res);
        $tbl_html = $res_lst->table($msg);
        $this->assertStringContainsString(word_names::ZH, $tbl_html, $test_name);

        $test_name = 'the table of an empty result list has no header';
        $res_lst = new result_list();
        $tbl_html = $res_lst->table($msg);
        $this->assertStringNotContainsString(self::TH_START, $tbl_html, $test_name);
    }

    public function test_group_name_link_list(): void
    {
        $test_name = 'the name link list of a group links its phrases';
        $grp = $this->group_pi();
        $lnk_html = $grp->name_link_list();
        $this->assertStringContainsString(word_names::MATH, $lnk_html, $test_name);

        $test_name = 'the name link list does not link the phrases of the header again';
        $msg = new user_message();
        $grp = $this->group_pi();
        $lnk_html = $grp->name_link_list($this->math_list($msg));
        $this->assertStringNotContainsString(word_names::MATH, $lnk_html, $test_name);
    }

    public function test_group_phrase_link_list(): void
    {
        $test_name = 'the phrases of a group are linked';
        $grp = $this->group_pi();
        $lnk_html = $grp->phrase_link_list();
        $this->assertStringContainsString(word_names::MATH, $lnk_html, $test_name);

        $test_name = 'the phrases of the header are not linked again for the group';
        $msg = new user_message();
        $lnk_html = $grp->phrase_link_list($this->math_list($msg));
        $this->assertStringNotContainsString(word_names::MATH, $lnk_html, $test_name);
    }

    public function test_figure_display_linked(): void
    {
        $test_name = 'the figure of a result opens the result edit view';
        $msg = new user_message();
        $fig = $this->result_pi()->figure();
        $fig_html = $fig->display_linked($msg);
        $this->assertStringContainsString(self::MASK_RESULT_EDIT, $fig_html, $test_name);

        $test_name = 'the figure of a value opens the value edit view and not the result edit view';
        $fig = $this->value_pi()->figure();
        $fig_html = $fig->display_linked($msg);
        $this->assertStringNotContainsString(self::MASK_RESULT_EDIT, $fig_html, $test_name);
    }

    public function test_figure_name_linked(): void
    {
        $test_name = 'the figure links the phrases of its number';
        $fig = $this->value_pi()->figure();
        $lnk_html = $fig->name_linked();
        $this->assertStringContainsString(word_names::MATH, $lnk_html, $test_name);

        $test_name = 'the figure does not link the phrases of the header again';
        $msg = new user_message();
        $lnk_html = $fig->name_linked($this->math_list($msg));
        $this->assertStringNotContainsString(word_names::MATH, $lnk_html, $test_name);
    }

    public function test_figure_list_display_linked(): void
    {
        $test_name = 'the figure list links the edit view of each figure';
        $msg = new user_message();
        $fig_lst = $this->figures_pi($msg);
        $lst_html = $fig_lst->display_linked($msg);
        $this->assertStringContainsString(self::MASK_RESULT_EDIT, $lst_html, $test_name);
        $this->assertStringContainsString(self::MASK_VALUE_EDIT, $lst_html, $test_name);

        $test_name = 'an empty figure list links nothing';
        $fig_lst = new figure_list();
        $lst_html = $fig_lst->display_linked($msg);
        $this->assertSame('', $lst_html, $test_name);
    }

    public function test_figure_list_names_linked(): void
    {
        $test_name = 'the figure list has a link for each figure';
        $msg = new user_message();
        $fig_lst = $this->figures_pi($msg);
        $lnk_lst = $fig_lst->names_linked($msg);
        $cnt = count($lnk_lst);
        $this->assertSame(self::FIGURES_RESULT_AND_VALUE, $cnt, $test_name);

        $test_name = 'an empty figure list has no link';
        $fig_lst = new figure_list();
        $lnk_lst = $fig_lst->names_linked($msg);
        $this->assertSame([], $lnk_lst, $test_name);
    }

    public function test_element_group_dsp_names(): void
    {
        $test_name = 'the names of the elements of a formula are linked to their terms';
        $msg = new user_message();
        $wrd = new word();
        $wrd->set_id(word_names::ZH_ID);
        $wrd->set_name(word_names::ZH);
        $elm = new element();
        $elm->obj = $wrd;
        $elm_grp = new element_group();
        $elm_grp->add($elm, $msg);
        $elm_html = $elm_grp->dsp_names();
        $this->assertStringContainsString(word_names::ZH, $elm_html, $test_name);

        $test_name = 'an element without a term links nothing';
        $elm_grp = new element_group();
        $elm_grp->add(new element(), $msg);
        $elm_html = $elm_grp->dsp_names();
        $this->assertStringNotContainsString(self::LINK_START, $elm_html, $test_name);
    }

    /**
     * @return value the number Pi of the words Pi and mathematics as the api sends it
     */
    private function value_pi(): value
    {
        return $this->value_of(values::PI_ID, values::PI, [$this->pi(), $this->math()]);
    }

    /**
     * @param int $id the group id of the value
     * @param float $number the number of the value
     * @param phrase[] $phrases the phrases of the value group
     * @return value the value as the api sends it
     */
    private function value_of(int $id, float $number, array $phrases): value
    {
        $val = new value();
        $val->set_id($id);
        $val->number = $number;
        foreach ($phrases as $phr) {
            $val->grp->add($phr);
        }
        return $val;
    }

    /**
     * @return result the number Pi of the words Pi and mathematics as if calculated by the formula increase
     */
    private function result_pi(): result
    {
        $frm = new formula();
        $frm->set_id(formula_names::INCREASE_ID);
        $frm->set_name(formula_names::INCREASE);
        $res = new result();
        $res->set_id(values::PI_ID);
        $res->number = values::PI;
        $res->grp->add($this->pi());
        $res->grp->add($this->math());
        $res->frm = $frm;
        return $res;
    }

    /**
     * @return group the group of the words Pi and mathematics
     */
    private function group_pi(): group
    {
        $grp = new group();
        $grp->add($this->pi());
        $grp->add($this->math());
        return $grp;
    }

    /**
     * @param user_message $msg to report a figure that is added twice
     * @return figure_list the figures of the Pi result and of the Pi value
     */
    private function figures_pi(user_message $msg): figure_list
    {
        $fig_lst = new figure_list();
        $fig_lst->add($this->result_pi()->figure(), $msg);
        $fig_lst->add($this->value_pi()->figure(), $msg);
        return $fig_lst;
    }

    /**
     * @param user_message $msg to report a term that is added twice
     * @return formula the formula increase with the latex of the word Pi and Pi in its term list
     */
    private function formula_with_term_pi(user_message $msg): formula
    {
        $wrd = new word();
        $wrd->set_id(word_names::PI_ID);
        $wrd->set_name(word_names::PI);
        $trm_lst = new term_list();
        $trm_lst->add($wrd->term(), $msg);
        $frm = new formula();
        $frm->set_id(formula_names::INCREASE_ID);
        $frm->set_name(formula_names::INCREASE);
        $frm->set_latex('\text{' . word_names::PI . '}');
        $frm->trm_lst = $trm_lst;
        return $frm;
    }

    /**
     * @param user_message $msg to report a reference that is added twice
     * @return ref_list the wikidata reference of the word Pi
     */
    private function pi_refs(user_message $msg): ref_list
    {
        $ref = new ref();
        $ref->set_id(refs::PI_ID);
        $ref->set_phrase($this->pi());
        $ref->set_external_key(refs::PI_KEY);
        $ref_lst = new ref_list();
        $ref_lst->add($ref, $msg);
        return $ref_lst;
    }

    /**
     * @param user_message $msg to report a phrase that is added twice
     * @return phrase_list the word mathematics as the phrase of a header
     */
    private function math_list(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list();
        $phr_lst->add($this->math(), $msg);
        return $phr_lst;
    }

    /**
     * @return phrase the word Pi
     */
    private function pi(): phrase
    {
        return WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI);
    }

    /**
     * @return phrase the word mathematics
     */
    private function math(): phrase
    {
        return WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
    }

    /**
     * @return phrase the word Zurich
     */
    private function zh(): phrase
    {
        return WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
    }

    /**
     * @return data_object the request cache with the scaling million, its symbol mio and the triple that links them
     */
    private function mio_symbol_cache(): data_object
    {
        $msg = new user_message(); // not reported: a helper, whose phrases the asserts of the number symbols read
        $phr_mio = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $phr_sym = WebPhraseFixture::word_phrase(
            word_names::MIO_SHORT_ID, word_names::MIO_SHORT, phrase_types::SCALING_ID);
        $vrb = WebPhraseFixture::named_verb(verbs::SYMBOL_ID, verbs::SYMBOL, verbs::SYMBOL_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::MIO_SYMBOL_ID, triple_names::MIO_SYMBOL, $phr_sym, $vrb, $phr_mio);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_mio, $msg);
        $phr_lst->add($phr_sym, $msg);
        $phr_lst->add($trp->phrase(), $msg);
        $dto = WebPhraseFixture::request_cache();
        $dto->phr_lst = $phr_lst;
        return $dto;
    }
}
