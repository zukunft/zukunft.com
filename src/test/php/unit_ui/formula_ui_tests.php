<?php

/*

    test/unit/html/formula.php - testing of the html frontend functions for formulas
    --------------------------
  

    This file is part of zukunft.com - calc with words

    zukunft.com is free software: you can redistribute it and/or modify it
    under the terms of the GNU General Public License as
    published by the Free Software Foundation, either version 3 of
    the License, or (at your option) any later version.
    zukunft.com is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with zukunft.com. If not, see <http://www.gnu.org/licenses/agpl.html>.

    To contact the authors write to:
    Timon Zielonka <timon@zukunft.com>

    Copyright (c) 1995-2022 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\unit_ui;

use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::LOG . 'change_log_list.php';
include_once html_paths::SHARED_CONST . 'chars.php';
include_once html_paths::SHARED_TYPES . 'formula_types.php';

use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_base;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_preview;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link as formula_link_ui;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list;
use Zukunft\ZukunftCom\main\php\web\result\result_list;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_log;
use Zukunft\ZukunftCom\test\php\create\test_results;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class formula_ui_tests
{
    function run(test_cleanup $t): void
    {
        global $mtr;
        $html = new html_base();
        $t_frm = new test_formulas($t);
        $msg = new user_message();
        $base_url = THIS_URL;
        $lan = languages::DEFAULT;
        $url_arr = [url_var::MASK => views::FORMULA_ID, url_var::ID => formula_names::INCREASE_ID];

        // start the test section (ts)
        $ts = 'unit ui html formula ';
        $t->header($ts);

        $frm = new formula($t_frm->formula()->api_json());
        $test_page = $html->text_h2('formula display test');
        $test_page .= 'with tooltip: ' . $frm->name_tip() . '<br>';
        $test_page .= 'with link: ' . $frm->name_link() . '<br>';
        $test_page .= $html->text_h2('buttons');
        $test_page .= 'add button: ' . $frm->btn_add($url_arr, $base_url) . '<br>';
        $test_page .= 'edit button: ' . $frm->btn_edit($url_arr, $base_url) . '<br>';
        $test_page .= 'del button: ' . $frm->btn_del($url_arr, $base_url) . '<br>';
        $test_page .= $t->dsp_title_named_edit($frm, $msg);

        // the formula page title shows the formula name with its assigned phrases as subtitle,
        // e.g. "increase" with the assigned "year" phrase
        $frm_increase = $t_frm->formula_increase_ui();
        $test_page .= $t->dsp_title_formula($frm_increase, $msg);

        // the expression in latex format with a tooltip and a link for each term, e.g. the
        // "definition of joule" formula joule = ( kg * metre * metre ) / ( second * second )
        $frm_joule = $t_frm->formula_joule_ui();
        $test_page .= $html->text_h2('expression in latex format with term links');
        $test_page .= 'latex with links: ' . $frm_joule->expression_latex_link() . '<br>';

        // the increase formula expression in latex format with a tooltip and a link for each
        // term (percent, this and prior)
        $frm_increase_linked = $t_frm->formula_increase_ui(true);
        $test_page .= $html->text_h2('increase expression in latex format with term links');
        $test_page .= 'latex with links: ' . $frm_increase_linked->expression_latex_link() . '<br>';

        // expression_latex shows the same expression in latex format without the term links,
        // e.g. the increase formula "percent = ( this - prior ) / prior"
        $test_page .= $html->text_h2('increase expression in latex format without term links');
        $test_page .= 'latex without links: ' . $frm_increase->expression_latex() . '<br>';

        // the expression on the formula page shows each term as a link and drops the double
        // quotes that delimit a term name in the expression, e.g. percent = ( this - prior ) / prior
        $test_name = 'the expression with term links shows each term as a link';
        $exp_html = $frm_increase_linked->expression_named_link();
        $t->assert_text_contains($test_name, $exp_html, '>' . word_names::THIS_NAME . '</a>');
        $test_name = 'the expression with term links drops the quotes around a linked term name';
        $t->assert_text_not_contains($test_name, $exp_html,
            chars::TERM_DELIMITER . word_names::THIS_NAME . chars::TERM_DELIMITER);
        // a name that matches no term of the term list keeps its quotes, so the user sees
        // which name of the expression is not resolved to a term
        $test_name = 'a term name without a matching term keeps the quotes';
        $exp_unlinked = $frm_increase->expression_named_link();
        $t->assert_text_contains($test_name, $exp_unlinked,
            chars::TERM_DELIMITER . word_names::THIS_NAME . chars::TERM_DELIMITER);

        // the validated expression beside the expression field of the formula form shows the same
        // format as the formula page, and the terms are resolved again by the validate button of
        // the field, so the column has no refresh of its own (see ui_base::expression_link)
        $test_name = 'the validated expression column shows the terms as links';
        $exp_col = new ui_base()->expression_link($frm_increase_linked);
        $t->assert_text_contains($test_name, $exp_col, '>' . word_names::THIS_NAME . '</a>');
        $test_name = '... without the quotes around a linked term name';
        $t->assert_text_not_contains($test_name, $exp_col,
            chars::TERM_DELIMITER . word_names::THIS_NAME . chars::TERM_DELIMITER);
        $test_name = '... and without a refresh of its own';
        $t->assert_text_not_contains($test_name, $exp_col, url_var::REFRESH_TERMS);
        $test_name = 'a formula without an expression shows no validated expression column';
        $t->assert($test_name, new ui_base()->expression_link(new formula()), '');

        // the latex markup of the propagation of uncertainty formulas is rendered as html without
        // a latex engine: "\approx" as the almost equal sign, "\left|" and "\right|" as the bars
        // without the size hints, "\ln" as the plain function name, "\sqrt{}" as the root sign,
        // "\sum" with its limits as subscript and superscript and "_i" as a subscript
        $frm_power = new formula($t_frm->formula_increase()->api_json());
        $frm_power->set_latex(formula_names::PROPAGATION_POWER_LATEX);
        $latex_html = $frm_power->expression_latex();
        $test_name = 'the almost equal sign of the latex is rendered as html';
        $t->assert_text_contains($test_name, $latex_html, '&asymp;');
        $test_name = 'the bars of the latex are shown without the size hints';
        $t->assert_text_contains($test_name, $latex_html, '| <span class="' . styles::FRAC . '">');
        $test_name = 'no latex command is left in the rendered power formula';
        $t->assert_text_not_contains($test_name, $latex_html, '\\');
        $frm_error = new formula($t_frm->formula_increase()->api_json());
        $frm_error->set_latex(formula_names::STD_ERROR_OF_MEAN_LATEX);
        $test_name = 'a root inside a fraction is rendered as the root sign with the argument in brackets';
        $t->assert_text_contains($test_name, $frm_error->expression_latex(),
            '<span class="' . styles::FRAC_DEN . '">&radic;(n)</span>');
        $frm_order = new formula($t_frm->formula_increase()->api_json());
        $frm_order->set_latex(formula_names::PROPAGATION_FIRST_ORDER_LATEX);
        $latex_html = $frm_order->expression_latex();
        $test_name = 'the sum sign is rendered with its limits as subscript and superscript';
        $t->assert_text_contains($test_name, $latex_html, '&sum;<sub>i=1</sub><sup>n</sup>');
        $test_name = 'the index of a term is rendered as a subscript';
        $t->assert_text_contains($test_name, $latex_html, 'variance of x<sub>i</sub>');
        // a latex command that the renderer does not know stays as it is written, so the user
        // still sees the intended markup instead of a silently dropped part of the expression
        $frm_unknown = new formula($t_frm->formula_increase()->api_json());
        $frm_unknown->set_latex('\text{x} \alpha');
        $test_name = 'an unknown latex command is kept as it is written';
        $t->assert_text_contains($test_name, $frm_unknown->expression_latex(), '\alpha');
        // a "^" or "_" inside the html of a term link, e.g. in the tooltip description, is no
        // latex markup, so the link html stays untouched
        $frm_tip = $t_frm->formula_increase_ui(true);
        $frm_tip->set_latex('\text{' . word_names::THIS_NAME . '}_i');
        $latex_html = $frm_tip->expression_latex_link();
        $test_name = 'the index after a term link is a subscript';
        $t->assert_text_contains($test_name, $latex_html, '</a><sub>i</sub>');

        // the changes of the increase formula as a table, e.g. the name and expression added
        $t_log = new test_log($t);
        $api_typ_lst = new api_type_list([api_types::TEST_MODE]);
        $log_lst = new change_log_list($t_log->log_list_formula_increase()->api_json($api_typ_lst));
        $test_page .= $html->text_h2('changes of the formula increase');
        $test_page .= $log_lst->tbl();

        // the results of the increase formula as a table of the result phrases and the value
        $t_res = new test_results($t);
        $list = new ui_list();
        $res_cfg = new data_object();
        $res_cfg->set_result_list(new result_list(
            $t_res->result_list()->api_json([api_types::TEST_MODE, api_types::INCL_PHRASES])));
        $test_page .= $html->text_h2('results of the formula increase');
        $test_page .= $list->results_related($frm_increase, $msg, $res_cfg);

        // the assigned-phrases component shows only the phrases the formula is assigned to (the
        // "year" carried by the increase formula), never the full phrase list; test_mode true so
        // the assigned list carried by the formula is used without an api reload
        $assigned = $list->phrases_of_formula($frm_increase, $msg, null, true);
        // building the assigned phrases list reads and writes to the database, so a db timeout is used
        $test_name = 'assigned phrases of the increase formula show the assigned "year"';
        $t->assert_text_contains($test_name, $assigned, words::YEAR_CAP, $t::TIMEOUT_LIMIT_DB);
        $test_name = 'assigned phrases of the increase formula exclude a not assigned phrase';
        $t->assert_text_not_contains($test_name, $assigned, words::PERCENT);
        $test_page .= $html->text_h2('assigned phrases of the formula increase');
        $test_page .= $assigned;

        // the values of the phrases used by the increase formula shown as a table,
        // e.g. the inhabitants of the regions that the increase is calculated for
        $t_val = new test_values($t);
        $test_page .= $html->text_h2('values of the phrases used for the formula increase');
        $test_page .= $t_val->value_list_zh_ui()->table($msg);

        $t->html_page_test($test_page, 'formula', 'formula', $msg, $base_url, $lan);

        $t->subheader($ts . 'view tab box');

        // the formula default view shows the same tab box as the word default view (see
        // base_views.json formula_default): a views tab with the views that can show the formula,
        // a changes tab with its change log and a my tab with the user overwrites of the session
        // user; the backend fills the three lists under the INCL_RELATED flag, so this block first
        // checks the api round trip and then the rendering of the tabs
        global $ui_sys;
        global $mtr;
        $t_msk = new test_views($t);
        $t_usr = new test_users();
        $frm_related = $t_frm->formula_increase();
        $frm_related->views_related = $t_msk->view_list_word();
        $frm_related->changes_related = $t_log->log_list_formula_increase();
        // test mode so the backend emits the two given lists without loading them from the database
        $frm_json = json_decode($frm_related->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]), true);

        $test_name = 'the views of a formula are sent to the frontend';
        $t->assert_true($test_name, ($frm_json[json_fields::VIEWS] ?? []) != []);
        $test_name = 'the changes of a formula are sent to the frontend';
        $t->assert_true($test_name, ($frm_json[json_fields::CHANGES] ?? []) != []);

        // the overwrites are read from the user sandbox table, which the test mode skips, so the
        // 'my' and 'others' rows are added here like on the word and the triple page
        $frm_json[json_fields::USER_OVERWRITES] = [
            [
                json_fields::FIELD => fields::FLD_DESCRIPTION,
                json_fields::USR_VALUE => 'my formula description',
                json_fields::STD_VALUE => 'the standard formula description',
            ],
        ];
        $frm_tab = new formula(json_encode($frm_json));

        $test_name = 'the views of a formula reach the frontend formula object';
        $t->assert_true($test_name, $frm_tab->view_lst != null and !$frm_tab->view_lst->is_empty());
        $test_name = 'the changes of a formula reach the frontend formula object';
        $t->assert_true($test_name, $frm_tab->chg_log != null and !$frm_tab->chg_log->is_empty());

        $views_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_VIEWS)) . '"';
        $log_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_LOG)) . '"';
        $my_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_MY)) . '"';
        $usr_tab_keep = $ui_sys->usr ?? null;
        // the user comes from the factory, because the my tab is only shown to a user with an id
        $ui_sys->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $tab_html = $list->view_tab_box($frm_tab, $msg, true);

        // the views of the formula are offered by the edit menu of the navbar, so the page has no views tab
        $test_name = 'the formula page shows no views tab';
        $t->assert_text_not_contains($test_name, $tab_html, $views_tab_ref);
        $test_name = '... but the edit menu offers a view that can show the formula';
        $menu_html = $frm_tab->menu_view_items_ui($frm_tab->view_lst);
        $t->assert_text_contains($test_name, $menu_html, views::SCIENCE);
        // the switch button must open the edit view of the shown object, so on a formula page the
        // formula edit view and never the word edit view (see view::switch_link)
        $test_name = '... with a switch button that opens the formula edit view';
        $t->assert_text_contains($test_name, $menu_html,
            url_var::MASK . '=' . views::FORMULA_EDIT_ID
            . '&amp;' . url_var::ID . '=' . formula_names::INCREASE_ID);

        $test_name = 'the formula page shows the changes tab';
        $t->assert_text_contains($test_name, $tab_html, $log_tab_ref);
        $test_name = '... with the change that added the formula';
        $t->assert_text_contains($test_name, $tab_html, formula_names::INCREASE);

        $test_name = 'the user with formula overwrites sees the my tab';
        $t->assert_text_contains($test_name, $tab_html, $my_tab_ref);
        $test_name = '... with the user value and the standard value of the overwritten field';
        $t->assert_text_contains($test_name, $tab_html, 'my formula description');
        $t->assert_text_contains($test_name, $tab_html, 'the standard formula description');

        // a formula loaded without the related data has no my tab
        $frm_plain = new formula($t_frm->formula_increase()->api_json());
        $plain_html = $list->view_tab_box($frm_plain, $msg, true);
        $test_name = 'a formula without overwrites shows no my tab';
        $t->assert_text_not_contains($test_name, $plain_html, $my_tab_ref);

        $test_name = 'without a logged in user the formula page shows no my tab';
        unset($ui_sys->usr);
        $t->assert_text_not_contains($test_name, $list->view_tab_box($frm_tab, $msg, true), $my_tab_ref);

        // restore the session user for the following tests
        if ($usr_tab_keep == null) {
            unset($ui_sys->usr);
        } else {
            $ui_sys->usr = $usr_tab_keep;
        }

        // the formula form posts the type as url_var::FORMULA_TYPE, so a type change is only saved
        // if the url mapper reads that key and not the generic url_var::TYPE of the parent
        $t->subheader($ts . 'type');

        $test_name = 'the formula type of the form url is mapped';
        $frm_typ = new formula();
        $frm_typ->url_mapper([
            url_var::ID => formula_names::SCALE_TO_SEC_ID,
            url_var::NAME => formula_names::SCALE_TO_SEC,
            url_var::FORMULA_TYPE => formula_types::CALC_ID
        ], $msg);
        $t->assert($test_name, $frm_typ->type_id($msg), formula_types::CALC_ID);
        $msg->reset();
        $test_name = '... and the page url of a formula names the type by the same key';
        $t->assert($test_name, $frm_typ->to_url_array($msg)[url_var::FORMULA_TYPE] ?? '',
            formula_types::CALC_ID);
        $test_name = '... so the page url has no generic type key that no form posts';
        $t->assert($test_name, $frm_typ->to_url_array($msg)[url_var::TYPE] ?? '', '');
        $msg->reset();
        $test_name = 'a form url without the type leaves the formula type unset';
        $frm_no_typ = new formula();
        $frm_no_typ->url_mapper([
            url_var::ID => formula_names::SCALE_TO_SEC_ID,
            url_var::NAME => formula_names::SCALE_TO_SEC
        ], $msg);
        $t->assert($test_name, $frm_no_typ->type_id($msg) ?? '', '');
        $msg->reset();

        $t->subheader($ts . 'rejected url values');
        $frm_url = [
            url_var::ID => formula_names::SCALE_TO_SEC_ID,
            url_var::NAME => formula_names::SCALE_TO_SEC
        ];
        $test_name = 'an empty view id in the url is not reported';
        $frm_rej = new formula();
        $frm_rej->url_mapper($frm_url + [url_var::VIEW => ''], $msg);
        $t->assert_true($test_name, $msg->is_ok());
        // negative: a text is no id, so it is not used and the user is told
        $test_name = 'a text as the view id in the url is not used';
        $frm_rej = new formula();
        $frm_rej->url_mapper($frm_url + [url_var::VIEW => word_names::MATH], $msg);
        $t->assert_null($test_name, $frm_rej->view_id());
        $test_name = '... but reported';
        $t->assert_msg_false($test_name, $msg, word_names::MATH);
        $test_name = 'a list as the expression in the url is not used';
        $frm_rej = new formula();
        $frm_rej->url_mapper($frm_url + [url_var::USER_EXPRESSION => [word_names::MATH]], $msg);
        $t->assert($test_name, $frm_rej->get_usr_text(), '');
        $test_name = '... but reported with the field name';
        $t->assert_msg_false($test_name, $msg, "'" . url_var::USER_EXPRESSION . "'");

        // the confirm view reads the value before the change only from the '8'-prefixed url vars,
        // so the type selector must also post the opening type, because otherwise the confirm view
        // shows 'not set' as the old type even if the formula has always had a type (see url_var::PRE)
        $typ_lst = $ui_sys->typ_lst_cache;
        $typ_this_id = $typ_lst->frm_typ->id(formula_types::THIS);
        $pre_calc = $html->form_hidden(
            url_var::PRE . url_var::FORMULA_TYPE, (string)formula_types::CALC_ID);

        $test_name = 'the formula type selector posts the opening type as pre value';
        $typ_sel = $frm_typ->formula_type_selector(views::FORMULA_EDIT, $msg, $typ_lst);
        $t->assert_text_contains($test_name, $typ_sel, $pre_calc);
        $msg->reset();

        $test_name = '... and a re-render keeps the opening type of the url, not the selected type';
        $frm_upd = new formula();
        $frm_upd->url_mapper([
            url_var::ID => formula_names::SCALE_TO_SEC_ID,
            url_var::NAME => formula_names::SCALE_TO_SEC,
            url_var::FORMULA_TYPE => (string)$typ_this_id,
            url_var::PRE . url_var::FORMULA_TYPE => (string)formula_types::CALC_ID
        ], $msg);
        $typ_sel_chg = $frm_upd->formula_type_selector(views::FORMULA_EDIT, $msg, $typ_lst);
        $t->assert_text_contains($test_name, $typ_sel_chg, $pre_calc);
        $msg->reset();

        $test_name = '... so the confirm view names the type before the change';
        $typ_chg_url = [
            url_var::FORMULA_TYPE => (string)$typ_this_id,
            url_var::PRE . url_var::FORMULA_TYPE => (string)formula_types::CALC_ID
        ];
        $typ_chg_html = new ui_preview()->popup_changes($msg, $typ_chg_url, $frm_upd, true);
        $t->assert_text_contains($test_name, $typ_chg_html,
            $typ_lst->frm_typ->name(formula_types::CALC_ID));
        $test_name = '... and does not show the type before the change as not set';
        $t->assert_text_not_contains($test_name, $typ_chg_html, $mtr->txt(msg_id::NOT_SET));
        $msg->reset();

        // add_pre_value is the shared part of every selector that a confirm view diffs, so it is
        // tested here once for the type and used the same way for the style, source and formula
        $sel_dummy = $html->form_hidden(url_var::FORMULA_TYPE, (string)formula_types::CALC_ID);

        $test_name = 'a selector without a pre value in the url sends the shown value as pre value';
        $frm_empty = new formula();
        $sel_pre = $frm_empty->add_pre_value(
            $sel_dummy, url_var::FORMULA_TYPE, (string)formula_types::CALC_ID);
        $t->assert_text_contains($test_name, $sel_pre, $pre_calc);
        $test_name = '... and keeps the selector itself';
        $t->assert_text_contains($test_name, $sel_pre, $sel_dummy);

        // negative: the value just selected by the user must never become the baseline of the save
        $test_name = 'a selector keeps the opening value of the url as pre value';
        $sel_chg = $frm_upd->add_pre_value(
            $sel_dummy, url_var::FORMULA_TYPE, (string)$typ_this_id);
        $t->assert_text_contains($test_name, $sel_chg, $pre_calc);
        $test_name = '... so the selected value is not used as the value before the change';
        $t->assert_text_not_contains($test_name, $sel_chg,
            $html->form_hidden(url_var::PRE . url_var::FORMULA_TYPE, (string)$typ_this_id));

        // type_selector_with_pre renders the complete form field of a type, so the field name and
        // the name of its pre value both come from the type list and can never disagree
        $test_name = 'a type selector preselects the given type';
        $sel_typ = $frm_empty->type_selector_with_pre($typ_lst->frm_typ, views::FORMULA_EDIT, $typ_this_id);
        $t->assert_text_contains($test_name, $sel_typ,
            '<option value="' . $typ_this_id . '"  selected >');
        $test_name = '... and names the field and its pre value by the url var of the type list';
        $t->assert_text_contains($test_name, $sel_typ, 'name="' . url_var::FORMULA_TYPE . '"');
        $t->assert_text_contains($test_name, $sel_typ,
            $html->form_hidden(url_var::PRE . url_var::FORMULA_TYPE, (string)$typ_this_id));

        // negative: an object without a type gets the default of the list, not an empty selection
        $test_name = 'a type selector without a type preselects the default of the list';
        $sel_def = $frm_empty->type_selector_with_pre($typ_lst->frm_typ, views::FORMULA_EDIT, null);
        $t->assert_text_contains($test_name, $sel_def, $pre_calc);

        $t->subheader($ts . 'link title');

        // the formula link default page shows the generated link name as the page title with the
        // linked formula and phrase as links in the subtitle (see base_views.json
        // formula_link_default); a page request (INCL_RELATED) carries the names of the linked
        // objects, so that the subtitle links have a text and not only a target
        $lnk = new formula_link_ui($t_frm->formula_link_filled_included()->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]));
        $sfm = new system_form();
        $ttl_html = $sfm->title_link($lnk, $msg);
        $test_name = 'the formula link title names the linked formula';
        $t->assert_text_contains($test_name, $ttl_html, formula_names::SCALE_TO_SEC);
        $test_name = '... and the linked phrase in the subtitle';
        $t->assert_text_contains($test_name, $ttl_html, word_names::MINUTE);
        $test_name = 'the formula link title links to the formula link edit view';
        $t->assert_text_contains($test_name, $ttl_html, url_var::MASK . '=' . views::FORMULA_LINK_EDIT_ID);
        $test_name = 'the formula link title has a subtitle for the share and protection';
        $t->assert_text_contains($test_name, $ttl_html, styles::SUBTITLE);

        // the page url carries only the ids of the linked objects, so the names of the subtitle
        // links come from the request cache
        $test_name = 'the formula link title of a page url names the linked objects';
        $lnk_url = new formula_link_ui();
        $lnk_url->url_mapper([
            url_var::ID => test_const::LINK_ID,
            url_var::FORMULA => (string)formula_names::SCALE_TO_SEC_ID,
            url_var::PHRASE => (string)word_names::MINUTE_ID
        ], $msg, $ui_sys);
        $url_html = $sfm->title_link($lnk_url, $msg);
        $t->assert_text_contains($test_name, $url_html, formula_names::SCALE_TO_SEC);
        $t->assert_text_contains($test_name . ' and the phrase', $url_html, word_names::MINUTE);

        // negative: the name is no id, so no phrase is linked and the user is told
        $msg->reset();
        $test_name = 'a phrase name instead of the phrase id in the url of a formula link is not used';
        $lnk_rej = new formula_link_ui();
        $lnk_rej->url_mapper([url_var::ID => test_const::LINK_ID, url_var::PHRASE => word_names::MINUTE], $msg);
        $t->assert($test_name, $lnk_rej->phrase()->id(), 0);
        $test_name = '... but reported';
        $t->assert_msg_false($test_name, $msg, word_names::MINUTE);
        $test_name = 'the phrase id of an api message is used';
        $lnk_api = new formula_link_ui();
        $lnk_api->api_mapper([
            json_fields::ID => test_const::LINK_ID,
            json_fields::PHRASE_ID => word_names::MINUTE_ID
        ], $msg);
        $t->assert($test_name, $lnk_api->phrase()->id(), word_names::MINUTE_ID);
        $msg->reset();
        $test_name = '... but a phrase name instead of the id is reported';
        $lnk_api->api_mapper([
            json_fields::ID => test_const::LINK_ID,
            json_fields::PHRASE_ID => word_names::MINUTE
        ], $msg);
        $t->assert_msg_false($test_name, $msg, word_names::MINUTE);
        $test_name = '... and also a phrase name instead of the phrase object';
        $lnk_api->api_mapper([
            json_fields::ID => test_const::LINK_ID,
            json_fields::PHRASE => word_names::MINUTE
        ], $msg);
        $t->assert_msg_false($test_name, $msg, "'" . json_fields::PHRASE . "'");

        // a fresh formula link of an add form has no share and protection and no linked objects
        // with names, so no empty subtitle brackets are shown
        $test_name = 'a fresh formula link shows no subtitle';
        $lnk_new = new formula_link_ui();
        $t->assert_text_not_contains($test_name, $sfm->title_link($lnk_new, $msg), styles::SUBTITLE);
        // ... and an empty name, never a 'objects not set' placeholder as the page title
        $test_name = 'a fresh formula link has an empty name';
        $t->assert($test_name, $lnk_new->name(), '');

        $t->subheader($ts . 'link fields');

        // the fields of the formula link default page (see base_views.json)
        $test_name = 'the link type of a formula link is shown with its user-readable name and its label';
        $t->assert($test_name, $sfm->show_link_type($lnk),
            $t->labeled(msg_id::SHOW_FIELD_LINK_TYPE, formula_link_types::TIME_PERIOD_NAME));
        $test_name = 'a formula link without a type shows only the link type label';
        $t->assert($test_name, $sfm->show_link_type($lnk_new),
            $t->labeled(msg_id::SHOW_FIELD_LINK_TYPE, ''));

        $test_name = 'the order number of a formula link is shown with its label';
        $t->assert($test_name, $sfm->show_order_nbr($lnk),
            $t->labeled(msg_id::SHOW_FIELD_ORDER_NBR, (string)test_const::FORMULA_LINK_ORDER_NBR));
        $test_name = 'a formula link without an order number shows only the order number label';
        $t->assert($test_name, $sfm->show_order_nbr($lnk_new),
            $t->labeled(msg_id::SHOW_FIELD_ORDER_NBR, ''));

        $test_name = 'the description of a formula link is shown';
        $t->assert($test_name, $sfm->show_description($lnk), test_const::FORMULA_LINK_COM);
        $test_name = 'a formula link without a description shows an empty text';
        $t->assert($test_name, $sfm->show_description($lnk_new), '');

        // the same fields for a page requested by url instead of by api
        $test_name = 'the link type and the order number of a page url are shown';
        $lnk_fld_url = new formula_link_ui();
        $lnk_fld_url->url_mapper([
            url_var::ID => test_const::LINK_ID,
            url_var::TYPE => (string)formula_link_types::TIME_PERIOD_ID,
            url_var::FORMULA_LINK_PRIO => (string)test_const::FORMULA_LINK_ORDER_NBR,
            url_var::DESCRIPTION => test_const::FORMULA_LINK_COM,
            url_var::OWNER => users::SYSTEM_TEST_NAME
        ], $msg, $ui_sys);
        $t->assert($test_name, $sfm->show_link_type($lnk_fld_url),
            $t->labeled(msg_id::SHOW_FIELD_LINK_TYPE, formula_link_types::TIME_PERIOD_NAME));
        $t->assert($test_name . ' and the order number', $sfm->show_order_nbr($lnk_fld_url),
            $t->labeled(msg_id::SHOW_FIELD_ORDER_NBR, (string)test_const::FORMULA_LINK_ORDER_NBR));
        $t->assert($test_name . ' and the description', $sfm->show_description($lnk_fld_url),
            test_const::FORMULA_LINK_COM);

        $test_name = 'the owner of a formula link is shown';
        $t->assert($test_name, $sfm->show_owner($lnk_fld_url), users::SYSTEM_TEST_NAME);
        $test_name = 'a formula link without a known owner shows an empty text';
        $t->assert($test_name, $sfm->show_owner($lnk_new), '');

        // the undo link of the my tab needs the value before the change from the page url
        $test_name = 'the page url of a formula link carries the order number';
        $t->assert($test_name, $lnk->to_url_array($msg)[url_var::FORMULA_LINK_PRIO] ?? '',
            test_const::FORMULA_LINK_ORDER_NBR);
        $test_name = 'the page url of a formula link without an order number has no order number';
        $t->assert($test_name, $lnk_new->to_url_array($msg)[url_var::FORMULA_LINK_PRIO] ?? '', '');
        $test_name = 'the page url of a formula link carries the description';
        $t->assert($test_name, $lnk->to_url_array($msg)[url_var::DESCRIPTION] ?? '',
            test_const::FORMULA_LINK_COM);
        $test_name = 'the page url of a formula link without a description has no description';
        $t->assert($test_name, $lnk_new->to_url_array($msg)[url_var::DESCRIPTION] ?? '', '');

        $test_name = 'the order number db field is mapped to its url var';
        $t->assert($test_name, $lnk->db_fld_to_url()[fields::FLD_ORDER_NBR] ?? '',
            url_var::FORMULA_LINK_PRIO);
        $test_name = 'the description db field is mapped to its url var';
        $t->assert($test_name, $lnk->db_fld_to_url()[fields::FLD_DESCRIPTION] ?? '',
            url_var::DESCRIPTION);
        $test_name = 'a db field that a formula link does not have has no url var';
        $t->assert($test_name, $lnk->db_fld_to_url()[fields::FLD_STYLE] ?? '', '');

        $t->subheader($ts . 'link preview');

        // the confirm page names the two linked objects in one line above the change table,
        // because they are the link itself and not a field that the user has changed;
        // test mode, because the names come from the request cache and not from the backend
        $test_name = 'the formula link preview names the linked formula';
        $lnk_txt = $lnk_url->link_preview($msg, true);
        $t->assert_text_contains($test_name, $lnk_txt, formula_names::SCALE_TO_SEC);
        $test_name = 'the formula link preview names the linked phrase';
        $t->assert_text_contains($test_name, $lnk_txt, word_names::MINUTE);
        $test_name = 'a formula link without linked objects has no preview text';
        $t->assert($test_name, $lnk_new->link_preview($msg, true), '');

        // the change table of a link lists only the editable fields, so the ids of the linked
        // objects are no longer shown as a changed field
        $preview = new ui_preview();
        $lnk_chg_url = [
            url_var::MASK => (string)views::FORMULA_LINK_ADD_ID,
            url_var::FORMULA => (string)formula_names::SCALE_TO_SEC_ID,
            url_var::PHRASE => (string)word_names::MINUTE_ID,
            url_var::DESCRIPTION => test_const::FORMULA_LINK_COM
        ];
        $test_name = 'the confirm preview of a formula link does not list the phrase id';
        $lnk_chg_html = $preview->popup_changes($msg, $lnk_chg_url, $lnk_url, true);
        $t->assert_text_not_contains($test_name, $lnk_chg_html, url_var::std_to_human(url_var::PHRASE));
        $test_name = 'the confirm preview of a formula link lists the changed description';
        $t->assert_text_contains($test_name, $lnk_chg_html, test_const::FORMULA_LINK_COM);
        $test_name = 'the confirm title of a formula link is the link itself';
        $lnk_title = $preview->popup_title(views::FORMULA_LINK_ADD, msg_id::FORM_TITLE_CONFIRM_ADD,
            $lnk_url, $lnk_chg_url, $msg, true);
        $t->assert_text_contains($test_name, $lnk_title, $html->text_h2($html->esc($lnk_txt)));
        $test_name = 'the confirm title of a formula link does not name the class';
        $t->assert_text_not_contains($test_name, $lnk_title, $mtr->txt(msg_id::FORM_TITLE_CONFIRM_ADD));
        $test_name = 'the change table of a formula link does not repeat the link';
        $t->assert_text_not_contains($test_name, $lnk_chg_html, $lnk_txt);

        $test_name = 'a human url key has no human key of its own';
        $no_human_key = url_var::std_to_human(url_var::NAME_HUMAN);
        $t->assert($test_name, $no_human_key, '');

        // a formula added from a word page carries the phrase as '7'-prefixed link var, so the new
        // formula gets its link with the same confirm; a link var that a link may not name is dropped
        $test_name = 'the link of a new formula links the phrase of the calling page';
        $frm_add_url = [
            url_var::MASK => views::FORMULA_ADD_ID,
            url_var::NAME => formula_names::INCREASE,
            url_var::LINK . url_var::PHRASE => word_names::MINUTE_ID,
            url_var::LINK . url_var::ID => formula_names::SCALE_TO_SEC_ID
        ];
        $lnk = $frm->link_of_new($frm_add_url, $msg, $ui_sys);
        $t->assert($test_name, $lnk?->phrase()->id(), word_names::MINUTE_ID);
        $test_name = '... to the new formula';
        $t->assert($test_name, $lnk?->formula()?->name(), $frm->name());
        $test_name = 'a link var that a link may not name is not mapped';
        $t->assert($test_name, $lnk?->id(), 0);
        $test_name = 'a new formula without link vars gets no link';
        $lnk = $frm->link_of_new([url_var::NAME => formula_names::INCREASE], $msg, $ui_sys);
        $t->assert_true($test_name, $lnk === null);

        // the confirm page shows the formula link that the same confirm button creates
        $test_name = 'the confirm page of a new formula shows the link that is created with it';
        $link_title = $mtr->txt(msg_id::INFO_CONFIRM_LINK);
        $frm_add_html = $preview->popup_changes($msg, $frm_add_url, $frm, true);
        $t->assert_text_contains($test_name, $frm_add_html, $link_title);
        $test_name = '... and names the linked phrase';
        $t->assert_text_contains($test_name, $frm_add_html, word_names::MINUTE);
        $test_name = 'the confirm page leaves the hidden link vars to the back component';
        $link_field = 'name="' . url_var::LINK . url_var::PHRASE . '"';
        $t->assert_text_not_contains($test_name, $frm_add_html, $link_field);
        $test_name = 'the confirm page of a new formula without link vars shows no link section';
        unset($frm_add_url[url_var::LINK . url_var::PHRASE]);
        $no_link_html = $preview->popup_changes($msg, $frm_add_url, $frm, true);
        $t->assert_text_not_contains($test_name, $no_link_html, $link_title);

        $t->subheader($ts . 'link tabs');

        // the tab box of the link default page; a link has no related views, so no views tab
        $lnk_related = $t_frm->formula_link_filled_included();
        $lnk_related->changes_related = $t_log->log_list_formula_link();
        // test mode so the backend emits the given change list without a database load
        $lnk_json = json_decode($lnk_related->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]), true);

        $test_name = 'the changes of a formula link are sent to the frontend';
        $t->assert_true($test_name, ($lnk_json[json_fields::CHANGES] ?? []) != []);

        // the test mode reads no overlay rows, so the 'my' row is added here
        $lnk_json[json_fields::USER_OVERWRITES] = [
            [
                json_fields::FIELD => fields::FLD_ORDER_NBR,
                json_fields::USR_VALUE => (string)test_const::FORMULA_LINK_ORDER_NBR,
                json_fields::STD_VALUE => '',
            ],
        ];
        $lnk_tab = new formula_link_ui(json_encode($lnk_json));

        $test_name = 'the changes of a formula link reach the frontend link object';
        $t->assert_true($test_name, $lnk_tab->chg_log != null and !$lnk_tab->chg_log->is_empty());

        // the my tab is only shown to a user with an id
        $usr_lnk_keep = $ui_sys->usr ?? null;
        $ui_sys->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $tab_html = $list->view_tab_box($lnk_tab, $msg, true);

        $test_name = 'the formula link page shows the changes tab';
        $t->assert_text_contains($test_name, $tab_html, $log_tab_ref);
        $test_name = 'the formula link page shows the my tab';
        $t->assert_text_contains($test_name, $tab_html, $my_tab_ref);
        $test_name = 'a formula link has no related views, so no views tab is shown';
        $t->assert_text_not_contains($test_name, $tab_html, $views_tab_ref);

        $test_name = 'a formula link without overwrites shows no my tab';
        $lnk_plain = new formula_link_ui($t_frm->formula_link_filled_included()->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]));
        $t->assert_text_not_contains($test_name, $list->view_tab_box($lnk_plain, $msg, true), $my_tab_ref);

        // restore the session user for the following tests
        if ($usr_lnk_keep == null) {
            unset($ui_sys->usr);
        } else {
            $ui_sys->usr = $usr_lnk_keep;
        }

        $t->subheader($ts . 'api mapper');
        $test_name = 'the latex of the api json is the latex of the formula';
        $frm_json = json_decode($t_frm->formula()->api_json(), true);
        $frm = new formula();
        $frm->api_mapper($frm_json, $msg);
        $t->assert($test_name, $frm->get_latex(), formula_names::SCALE_TO_SEC_LATEX);
        $msg->reset();
        $test_name = 'the mapper reports a formula without id';
        unset($frm_json[json_fields::ID]);
        $frm = new formula();
        $t->assert_false($test_name, $frm->api_mapper($frm_json, $msg));
        $msg->reset();

    }

}