<?php

/*

    test/unit/html/phrase.php - testing of the phrase display functions
    -------------------------
  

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

use Zukunft\ZukunftCom\main\php\web\component\component_exe as component_ui;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list as formula_list_ui;
use Zukunft\ZukunftCom\main\php\web\helper\config as config_ui;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\helper\list_size;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value_list as value_list_ui;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Config;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_components;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_results;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class phrase_ui_tests
{
    function run(test_cleanup $t): void
    {
        global $ui_sys;

        $html = new html_base();
        $t_wrd = new test_words($t);
        $t_trp = new test_triples($t);
        $t_val = new test_values($t);
        $t_phr = new test_phrases($t);
        $t_frm = new test_formulas($t);
        $list = new ui_list();
        $msg = new user_message();

        // start the test section (ts)
        $ts = 'unit ui html phrase ';
        $t->header($ts);

        $wrd = new phrase($t_wrd->word()->phrase()->api_json());
        $trp = new phrase($t_trp->triple_pi()->phrase()->api_json());
        $test_page = $html->text_h2('Phrase display test');
        $test_page .= 'word phrase with tooltip: ' . $wrd->name_tip() . '<br>';
        $test_page .= 'word phrase with link: ' . $wrd->name_link() . '<br>';
        $test_page .= 'triple phrase with tooltip: ' . $trp->name_tip() . '<br>';
        $test_page .= 'triple phrase with link: ' . $trp->name_link() . '<br>';
        $test_page .= 'triple phrase with link to a given page: '
            . $trp->name_link_to($html->url_back(views::TABLE_ID, $trp->id())) . '<br>';

        // the table view renders the values of a phrase with one column per related phrase;
        // word.html shows the word case, so here the triple case, because the component type
        // is used by one view for both phrase classes
        $dto = new data_object();
        // the cache has no column definitions and a unit test has no api to load them from
        $dto->online = false;
        $dto->val_lst = $t_val->value_list_zh_impact_ui();
        $trp_zh_city = $t_trp->zh_city_ui();
        $test_page .= $html->text_h2('values of ' . $trp_zh_city->name() . ' as a table');
        // the page shows the table with the header that names the selected phrase, but without
        // the border, because the page already groups the tables by a title
        $test_page .= 'as table: ' . $list->table_with_related_columns(
                $trp_zh_city, $msg, $dto, true, false) . '<br>';

        // the table of the global issues as shown on the start page: the start phrase is the
        // "global problem" triple, and the data object carries the solution_prio.json data via
        // the create factories - the cost and gain values of the problems, the triples that
        // link each problem to "global problem" and the table column definitions
        $dto_prio = new data_object();
        // offline with the sort definitions in the cache, because else the table loads them from the pod
        $dto_prio->online = false;
        $dto_prio->val_lst = $t_val->value_list_solution_prio_ui();
        $dto_prio->phr_lst = $t_phr->list_global_problems_sorted_ui();
        $trp_problem = $t_trp->global_problem_ui();
        $test_page .= $html->text_h2($trp_problem->name() . ' as a table');
        $test_page .= 'as table: ' . $list->table_with_related_columns(
                $trp_problem, $msg, $dto_prio, true, false) . '<br>';
        $t->html_page_test($test_page, 'phrase', 'phrase', $msg);

        $t->subheader($ts . 'api mapper');

        // the class of the api json selects the object, so a triple json fills the phrase with the triple
        $test_name = 'the api mapper sets the triple of the phrase';
        $phr_map = new phrase();
        $phr_map->api_mapper(json_decode($t_trp->triple_pi()->phrase()->api_json(), true), $msg);
        $t->assert($test_name, $phr_map->name(), triple_names::PI_SYMBOL_NAME);
        $msg->reset();

        // without the class the mapper cannot know if the phrase is a word or a triple, so it reports it
        $test_name = 'the api mapper reports a phrase without the class';
        $phr_map = new phrase();
        $api_json = [json_fields::ID => word_names::MATH_ID, json_fields::NAME => word_names::MATH];
        $t->assert_false($test_name, $phr_map->api_mapper($api_json, $msg));
        $msg->reset();

        $t->subheader($ts . 'debug id');

        // the phrase uses the combine object debug text, which names the word behind it
        $test_name = 'shows the name of the word';
        $phr_dsp = new phrase($t_wrd->word()->phrase()->api_json());
        $dsp = $phr_dsp->dsp_id();
        $t->assert_text_contains($test_name, $dsp, word_names::MATH);

        // negative: a phrase without an object has no name to show
        $test_name = 'shows no name for a phrase without an object';
        $phr_dsp = new phrase();
        $phr_dsp->set_obj(null);
        $dsp = $phr_dsp->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, word_names::MATH);

        $t->subheader($ts . 'shown unit');
        // the calculator editor shows a number with these phrases as its unit (system_page::calculator_editor_types)
        $unit_lst = $t_phr->list_units_cache_ui();
        $test_name = 'a measure word is a shown unit';
        $phr_unit = $unit_lst->get_by_name(word_names::KWH, $msg);
        $t->assert_true($test_name, $phr_unit->is_shown_unit($msg));
        $msg->reset();
        $test_name = 'percent is a shown unit';
        $phr_unit = $unit_lst->get_by_name(words::PCT, $msg);
        $t->assert_true($test_name, $phr_unit->is_shown_unit($msg));
        $msg->reset();
        $test_name = 'a scaling word is a shown unit';
        $phr_unit = $unit_lst->get_by_name(word_names::MIO, $msg);
        $t->assert_true($test_name, $phr_unit->is_shown_unit($msg));
        $msg->reset();
        // negative: the hidden scaling word "one" is needed only for the calculation, so "5 one" is never shown
        $test_name = 'the hidden scaling word is not a shown unit';
        $phr_unit = $unit_lst->get_by_name(word_names::ONE, $msg);
        $t->assert_false($test_name, $phr_unit->is_shown_unit($msg));
        $msg->reset();
        $test_name = 'a word without a type is not a shown unit';
        $phr_unit = $unit_lst->get_by_name(word_names::MATH, $msg);
        $t->assert_false($test_name, $phr_unit->is_shown_unit($msg));
        $msg->reset();

        $t->subheader($ts . 'unit symbol');
        // the symbol of a quotient or a product is derived from the symbols of its parts; the preload is emptied,
        // because it knows symbols too
        $phr_sys_keep = $ui_sys->typ_lst_cache->phr_sys;
        $phr_lst_keep = $ui_sys->phr_lst;
        $test_name = 'a quotient of a quotient joins the second divisor with a middle dot';
        $ui_sys->typ_lst_cache->phr_sys = new phrase_list_ui();
        $sym_lst = $t_phr->list_unit_part_symbol_cache_ui();
        $ui_sys->phr_lst = $sym_lst;
        $phr_unit = $sym_lst->get_by_name(triple_names::KWH_PER_KWP_YEAR, $msg);
        $t->assert($test_name, $phr_unit?->symbol_name($msg), word_names::KWH_PER_KWP_YEAR_SYMBOL);
        $msg->reset();
        $test_name = 'a quotient of two words without a symbol shows their names with a slash';
        $phr_unit = $sym_lst->get_by_name(triple_names::CHF_PER_MWH, $msg);
        $t->assert($test_name, $phr_unit?->symbol_name($msg), words::CHF . chars::DIV . word_names::MWH);
        $msg->reset();
        $test_name = 'a product shows the dot operator';
        $phr_unit = $sym_lst->get_by_name(triple_names::KILOWATT_HOUR, $msg);
        $kwh_txt = word_names::KILOWATT . chars::UNIT_TIMES . word_names::HOUR;
        $t->assert($test_name, $phr_unit?->symbol_name($msg), $kwh_txt);
        $msg->reset();
        $test_name = 'a quotient by a product puts the product in brackets';
        $phr_unit = $sym_lst->get_by_name(triple_names::CHF_PER_KILOWATT_HOUR, $msg);
        $chf_kwh_txt = words::CHF . chars::DIV . chars::BRACKET_OPEN . $kwh_txt . chars::BRACKET_CLOSE;
        $t->assert($test_name, $phr_unit?->symbol_name($msg), $chf_kwh_txt);
        $msg->reset();
        // negative: a word without a symbol has none, so that the caller names it like any other phrase
        $test_name = 'a word without a symbol has none';
        $phr_unit = $sym_lst->get_by_name(word_names::MWH, $msg);
        $t->assert($test_name, $phr_unit?->symbol_name($msg), '');
        $msg->reset();
        // the symbol "a" stands also for year (duration unit) of the same page e.g. the lifetime of the NPP page,
        // which qualifies year, so it is the same unit and "a" stays the symbol of year e.g. "CHF/a"
        $test_name = 'a symbol of a qualifier of the phrase on the same page stays its symbol';
        $sym_lst = $t_phr->list_unit_part_ambiguous_symbol_cache_ui(true);
        $ui_sys->phr_lst = $sym_lst;
        $phr_unit = $sym_lst->get_by_name(triple_names::KWH_PER_KWP_YEAR, $msg);
        $t->assert($test_name, $phr_unit?->symbol_name($msg), word_names::KWH_PER_KWP_YEAR_SYMBOL);
        $msg->reset();
        // negative: an unrelated meaning with a longer name on the same page takes the symbol from year
        $test_name = '... but not a symbol of an unrelated phrase on the same page';
        $sym_lst = $t_phr->list_unit_part_ambiguous_symbol_cache_ui(false);
        $ui_sys->phr_lst = $sym_lst;
        $phr_unit = $sym_lst->get_by_name(triple_names::KWH_PER_KWP_YEAR, $msg);
        $kwh_kwp_txt = word_names::KWH . chars::DIV . word_names::KWP;
        $t->assert($test_name, $phr_unit?->symbol_name($msg), $kwh_kwp_txt . chars::UNIT_DIVISOR_JOIN . words::YEAR_CAP);
        $msg->reset();
        // negative: an own symbol wins over the derived one, which would be kWh/kWp·year without the symbol of year
        $test_name = 'a quotient with an own symbol shows it';
        $sym_lst = $t_phr->list_unit_own_symbol_cache_ui();
        $ui_sys->phr_lst = $sym_lst;
        $phr_unit = $sym_lst->get_by_name(triple_names::KWH_PER_KWP_YEAR, $msg);
        $t->assert($test_name, $phr_unit?->symbol_name($msg), word_names::KWH_PER_KWP_YEAR_SYMBOL);
        $msg->reset();
        $test_name = 'a product with an own symbol shows it';
        $phr_unit = $sym_lst->get_by_name(triple_names::KILOWATT_HOUR, $msg);
        $t->assert($test_name, $phr_unit?->symbol_name($msg), word_names::KWH);
        $msg->reset();
        $test_name = '... and a quotient by it needs no brackets';
        $phr_unit = $sym_lst->get_by_name(triple_names::CHF_PER_KILOWATT_HOUR, $msg);
        $t->assert($test_name, $phr_unit?->symbol_name($msg), words::CHF . chars::DIV . word_names::KWH);
        $msg->reset();
        $ui_sys->typ_lst_cache->phr_sys = $phr_sys_keep;
        $ui_sys->phr_lst = $phr_lst_keep;

        $t->subheader($ts . 'default view');
        // a phrase with an own view e.g. the calculator of a PV installation is linked to that
        // view with the phrase id, which is negative for a triple (frontend::dbo_for_url)
        $trp_msk = $t_trp->triple_pi();
        $trp_msk->set_view_id(views::CALCULATOR_ID);
        $phr_msk = new phrase($trp_msk->phrase()->api_json());
        $test_name = 'a phrase with a default phrase view links to that view';
        $t->assert_text_contains($test_name, $phr_msk->name_link(), url_var::MASK . '=' . views::CALCULATOR_ID);
        $test_name = '... with the phrase id';
        $t->assert_text_contains($test_name, $phr_msk->name_link(), 'id=' . $phr_msk->id());
        $t->assert_true($test_name, $phr_msk->id() < 0);
        $this->simple_calculator_link_tests($t);
        // negative: a default view that is not a phrase view cannot take the phrase id, so the
        // phrase is linked to the triple view
        $trp_msk->set_view_id(views::MATH_CONST_ID);
        $phr_msk = new phrase($trp_msk->phrase()->api_json());
        $test_name = 'a phrase with a default view that is no phrase view links to the triple view';
        $t->assert_text_contains($test_name, $phr_msk->name_link(), url_var::MASK . '=' . views::TRIPLE_ID);
        // negative: a phrase without a default view links to the triple view
        $test_name = 'a phrase without a default view links to the triple view';
        $t->assert_text_contains($test_name, $trp->name_link(), url_var::MASK . '=' . views::TRIPLE_ID);
        // negative: the page of a word is the word view and never the triple view
        $test_name = 'the page url of a word does not open the triple view';
        $wrd_page_url = $wrd->phrase_page_url();
        $t->assert_text_not_contains($test_name, $wrd_page_url, url_var::MASK . '=' . views::TRIPLE_ID);

        $t->subheader($ts . 'calculator');
        // like climate_change_costs.json a calculator explains the numbers of all phrases that it
        // refines, e.g. the cost calculator the potential loss of global warming; which calculator
        // a number opens is tested with the start page table in value_list_ui_tests
        $calc_lst = $t_phr->list_global_warming_loss_calculator_ui(true);
        $no_calc_lst = $t_phr->list_global_warming_calculator_ui(0);
        $test_name = 'a triple by which a phrase with the calculator view refines a phrase is a calculator refinement';
        $calc_lnk = $calc_lst->get_by_name(triple_names::GLOBAL_WARMING_COST_CALCULATOR_LOSS, $msg);
        $t->assert_true($test_name, $calc_lnk->is_calculator_refinement());
        // negative: a refining phrase without the calculator view is no calculator
        $test_name = 'a triple by which a phrase without the calculator view refines is no calculator refinement';
        $no_calc_lnk = $no_calc_lst->get_by_name(triple_names::GLOBAL_WARMING_COST_CALCULATOR, $msg);
        $t->assert_false($test_name, $no_calc_lnk->is_calculator_refinement());
        $test_name = 'a triple with another verb is no calculator refinement';
        $gw_trp = $calc_lst->get_by_name(triple_names::GLOBAL_WARMING, $msg);
        $t->assert_false($test_name, $gw_trp->is_calculator_refinement());
        $test_name = 'the calculators of the links are listed once each';
        $calc_count = $calc_lst->calculators()->count();
        $t->assert($test_name, $calc_count, 2);
        $test_name = 'a link of a phrase without the calculator view adds no calculator';
        $no_calc_count = $no_calc_lst->calculators()->count();
        $t->assert($test_name, $no_calc_count, 0);
        $test_name = 'a calculator refines the problem and the measure of the numbers that it explains';
        $calc_refines = $calc_lst->calculator_refines();
        $loss_calc = $calc_refines[-triple_names::GLOBAL_CLIMATE_CHANGE_COST_ID] ?? [];
        $loss_refines = $loss_calc[phrase_list_ui::CALC_REFINED] ?? [];
        $t->assert($test_name, $loss_refines, [-triple_names::GLOBAL_WARMING_ID, -triple_names::POTENTIAL_LOSS_ID]);
        $test_name = '... and is opened with its own view';
        $t->assert($test_name, $loss_calc[phrase_list_ui::CALC_VIEW] ?? 0, views::CALCULATOR_ID);
        $test_name = 'a phrase without the calculator view refines nothing for a number';
        $t->assert($test_name, $no_calc_lst->calculator_refines(), []);

        $t->subheader($ts . 'all rows style');
        // the ranking has as many rows as the unit config allows, so the cut is forced with the
        // list size of the url; a table component cuts the rows with the more link, unless the
        // component has the style "all rows", which a use case page sets, because the chain of
        // its results is the page; a list size in the url still wins over the style
        global $ui_sys;
        $t_cmp = new test_components($t);
        $dto_prio->typ_lst_cache = $ui_sys->typ_lst_cache;
        $cut_rows = 2;
        $url_cut = [url_var::DISPLAY_LIST_SIZE => $cut_rows];
        $cmp_tbl = new component_ui($t_cmp->component_table()->api_json());
        $tbl_cut = $cmp_tbl->dsp_entries($trp_problem, $msg, '', 0, $dto_prio, null, '', true, $url_cut);
        $test_name = 'a table component cuts the rows to the list size with the more link';
        $t->assert_text_contains($test_name, $tbl_cut, msg_id::MORE->text());
        $t->assert($test_name, substr_count($tbl_cut, '<' . html_base::TR . '>'), $cut_rows + 2);
        $cmp_all = new component_ui($t_cmp->component_table_all_rows()->api_json());
        $tbl_all = $cmp_all->dsp_entries($trp_problem, $msg, '', 0, $dto_prio, null, '', true);
        $test_name = '... and with the all rows style it shows every row without a more row';
        $t->assert_text_not_contains($test_name, $tbl_all, msg_id::MORE->text());
        // the style stands for the list size "all" of the url, so both show the same rows
        $url_all = [url_var::DISPLAY_LIST_SIZE => value_list_ui::LIMIT_ALL];
        $tbl_url_all = $cmp_tbl->dsp_entries($trp_problem, $msg, '', 0, $dto_prio, null, '', true, $url_all);
        $t->assert($test_name, substr_count($tbl_all, '<' . html_base::TR . '>'),
            substr_count($tbl_url_all, '<' . html_base::TR . '>'));
        $test_name = '... but the list size of the url still cuts the rows';
        $t->assert_text_contains($test_name,
            $cmp_all->dsp_entries($trp_problem, $msg, '', 0, $dto_prio, null, '', true, $url_cut), msg_id::MORE->text());

        $t->subheader($ts . 'related phrases of the row phrase');
        // a related phrases component with a row phrase lists the phrases of that phrase instead of the
        // page phrase, e.g. the global problems for the problem definition of the global problem view
        $test_name = 'the related phrases of the row phrase are listed';
        $cmp_rel = new component_ui($t_cmp->component_phrases_related_global_problem()->api_json());
        $rel_html = $cmp_rel->dsp_entries($t_trp->global_warming_ui(), $msg, '', 0, $dto_prio, null, '', true);
        // the list shows only the first config::LIMIT_NAME_LIST phrases by impact and name, so the check uses
        // one of them that is not the page phrase
        $t->assert_text_contains($test_name, $rel_html, triple_names::POPULISM_PROBLEM);
        // negative: the cache holds the column definitions of the table too, which link no row phrase
        $test_name = '... and not a phrase that is not linked to the row phrase';
        $t->assert_text_not_contains($test_name, $rel_html, triple_names::COLUMN_COST);

        $t->subheader($ts . 'table with related columns');
        $tbl_html = $list->table_with_related_columns($trp_zh_city, $msg, $dto);
        $test_name = 'the values of a triple are shown as a table';
        $t->assert_text_contains($test_name, $tbl_html, '<table');
        // negative: this table has fewer rows than the configured limit, so nothing is cut off
        // and a "... and n more" row would tell the user about rows that do not exist
        $test_name = 'a table below the row limit has no more row';
        $t->assert_text_not_contains($test_name, $tbl_html, msg_id::MORE->text());
        // the page phrase is the context of every row, so the row is named by the remaining
        // phrase of the value, e.g. "Zurich" for the value of "Zurich" and "Zurich (city)"
        $test_name = 'the other phrase of the value is shown as the row name';
        $t->assert_text_contains($test_name, $tbl_html, '>' . word_names::ZH . '</a>');
        // the page phrase names the table in the header, so it must not be repeated in a row;
        // the rows are the part behind the header row and the row shows the name of a phrase,
        // not its key, so the check uses the phrase name
        $test_name = 'the phrase of the page is not repeated as a row name';
        $lib = new library();
        $t->assert_text_not_contains($test_name,
            $lib->str_right_of($tbl_html, '</tr>'), triple_names::CITY_ZH_NAME);

        // the header names the selected phrase centred above the table, so that a table taken
        // out of its page still says what it is about
        $test_name = 'with the header the selected phrase is linked above the table';
        $tbl_header = $list->table_with_related_columns($trp_zh_city, $msg, $dto, true, true);
        $t->assert_text_contains($test_name,
            $lib->str_left_of($tbl_header, '<table'), '>' . triple_names::CITY_ZH_NAME . '</a>');
        $test_name = '... and the header is centred';
        $t->assert_text_contains($test_name, $tbl_header, styles::TEXT_CENTER);
        $test_name = 'without the header the table starts with the column row';
        $tbl_no_header = $list->table_with_related_columns($trp_zh_city, $msg, $dto, false, true);
        $t->assert_text_not_contains($test_name,
            $lib->str_left_of($tbl_no_header, '<table'), triple_names::CITY_ZH_NAME);
        $test_name = '... but the rows are still shown';
        $t->assert_text_contains($test_name, $tbl_no_header, '<table');

        // the border is switched off where the page already groups the tables by a title
        $test_name = 'the default design has no lines between the cells';
        $t->assert_text_contains($test_name, $tbl_header, 'table-borderless');
        $test_name = 'the design with lines has the lines between the cells';
        $tbl_bordered = $list->table_with_related_columns($trp_zh_city, $msg, $dto, true, true,
            [url_var::DISPLAY_LIST_DESIGN => words::BORDERED]);
        $t->assert_text_contains($test_name, $tbl_bordered, 'table-bordered');
        $test_name = 'without the border the table has no lines between the cells';
        $tbl_no_border = $list->table_with_related_columns($trp_zh_city, $msg, $dto, true, false);
        $t->assert_text_not_contains($test_name, $tbl_no_border, 'table-bordered');

        // one row shows one item of the phrase, so the header stays in the singular and small
        $test_name = 'a table with one row names the phrase in the singular';
        $t->assert_text_contains($test_name,
            $lib->str_left_of($tbl_header, '<table'), '>' . triple_names::CITY_ZH_NAME . '</a>');
        $test_name = '... in the smaller label size';
        $t->assert_text_contains($test_name,
            $lib->str_left_of($tbl_header, '<table'), '<' . html_base::H5 . '>');

        // a calculated number of the page phrase is shown in the same table as its values; the
        // cache is offline, so the table shows the result it has and loads none from the api
        $t_res = new test_results($t);
        $dto->set_result_list($t_res->result_list_zh_city_ui());
        $test_name = 'the result of the page phrase is shown as a row named by its other phrase';
        $t->assert_text_contains($test_name,
            $list->table_with_related_columns($trp_zh_city, $msg, $dto), '>' . word_names::INHABITANTS . '</a>');

        $t->subheader($ts . 'global issues table');
        // the "global problem" phrase is in no value group: the values of "global warming" and
        // "populism" are found via the problem triples of the data object phrase list
        $tbl_html = $list->table_with_related_columns($trp_problem, $msg, $dto_prio);
        $test_name = 'the values of the problems linked to the page phrase are shown';
        $t->assert_text_contains($test_name, $tbl_html, '<table');
        $test_name = '... incl. the global warming problem';
        $t->assert_text_contains($test_name, $tbl_html, triple_names::GLOBAL_WARMING);
        $test_name = '... and the populism problem';
        $t->assert_text_contains($test_name, $tbl_html, word_names::POPULISM);
        $test_name = '... with the cost of the global warming problem';
        $t->assert_text_contains($test_name, $tbl_html, '31.5');
        // a page must not fill the screen, because the user messages are shown below the view,
        // so the table shows at most the configured number of rows of list_size, which the value list uses too;
        // the unit tests use an empty frontend config, so that here the fallback is the effective limit
        $test_name = 'the short list of a unit test has the fallback size';
        $row_limit = list_size::short_list($msg);
        $t->assert($test_name, $row_limit, Config::LIMIT_SHORT_LIST);
        $test_name = '... and the more list too';
        $more_limit = list_size::more_list($msg);
        $t->assert($test_name, $more_limit, Config::LIMIT_MORE_LIST);
        // one row per problem plus the header row; only the problems linked to "global problem"
        // are rows of this table, so it stays within the limit and is not cut
        $test_name = 'the table shows at most the configured number of rows';
        $t->assert_true($test_name,
            substr_count($tbl_html, '<' . html_base::TR . '>') <= $row_limit + 1);

        // with more rows than the limit the table ends with a "... and n more" row, so that the
        // rows which do not fit are not lost but reachable
        $cut_limit = 2;
        $rel_lst = $t_phr->list_global_problems_ui();
        $tbl_cut = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg, $t_phr->list_global_problem_context_ui(), $rel_lst->column_ids(),
            false, true, $rel_lst, $cut_limit);
        // the shown rows plus the header row and the "... and n more" row
        $test_name = 'a table with more rows than the limit is cut to the limit';
        $t->assert($test_name,
            substr_count($tbl_cut, '<' . html_base::TR . '>'), $cut_limit + 2);
        $test_name = '... and the last row tells that more rows exist';
        $t->assert_text_contains($test_name, $tbl_cut, msg_id::MORE->text());
        $test_name = '... as a link to the view with all values of the page phrase';
        $t->assert_text_contains($test_name, $tbl_cut,
            url_var::MASK . '=' . views::PHRASE_VALUES_ID);

        // if the page of the table is known, the url names the list size and the tail calls
        // the same page with the size of the next list version instead (docs/llm/frontend.md
        // "Short, more and all"), so the reader stays on the page and sees more rows of it;
        // the more size is the config.yaml value, which the unit test reads from the cache
        // (see list_size::more_list), so it is expected to equal the fallback const
        $page_url = [url_var::MASK => views::START_ID, url_var::DISPLAY_LIST_SIZE => $cut_limit];
        $tbl_page = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg, $t_phr->list_global_problem_context_ui(), $rel_lst->column_ids(),
            false, true, $rel_lst, null, $page_url);
        $test_name = 'the url names the number of rows shown';
        $t->assert($test_name, substr_count($tbl_page, '<' . html_base::TR . '>'), $cut_limit + 2);
        $test_name = '... and the more tail calls the same page with the size of the more list';
        $t->assert_text_contains($test_name, $tbl_page,
            url_var::DISPLAY_LIST_SIZE . '=' . Config::LIMIT_MORE_LIST);
        // negative: the tail leads to the same page and not to the view with all values
        $test_name = '... and not the view with all values of the page phrase';
        $t->assert_text_not_contains($test_name, $tbl_page,
            url_var::MASK . '=' . views::PHRASE_VALUES_ID);
        // the url names the list page as well: the second page starts behind the rows of the
        // first page and its tail counts only the rows behind itself
        $test_name = 'the first list page starts with the most relevant problem';
        $t->assert_text_contains($test_name, $tbl_page, '>' . triple_names::GLOBAL_WARMING . '</a>');
        $page_url[url_var::DISPLAY_LIST_PAGE] = 1;
        $tbl_page_two = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg, $t_phr->list_global_problem_context_ui(), $rel_lst->column_ids(),
            false, true, $rel_lst, null, $page_url);
        $test_name = 'the second list page does not repeat the first page';
        $t->assert_text_not_contains($test_name, $tbl_page_two, '>' . triple_names::GLOBAL_WARMING . '</a>');
        $test_name = '... but starts with the row behind the first page';
        $t->assert_text_contains($test_name, $tbl_page_two, '>' . word_names::POVERTY . '</a>');
        // the rows behind the second page are all rows without the two pages, so the count is
        // taken from the table with every row instead of assuming the size of the fixture
        $tbl_all = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg, $t_phr->list_global_problem_context_ui(), $rel_lst->column_ids(),
            false, true, $rel_lst, value_list_ui::LIMIT_ALL);
        $rest = substr_count($tbl_all, '<' . html_base::TR . '>') - 1 - 2 * $cut_limit;
        $test_name = '... and its tail counts the rows behind the second page only';
        $t->assert_text_contains($test_name, $tbl_page_two,
            msg_id::AND_MORE_BEFORE->text() . ' ' . $rest . ' ' . msg_id::MORE->text());
        // more than one row shows more than one item of the phrase, so the header uses the
        // plural; the "global problem" triple has none, so the English plural is guessed
        $test_name = 'a table with several rows names the phrase in the plural';
        $tbl_plural = $list->table_with_related_columns($trp_problem, $msg, $dto_prio, true, false);
        $t->assert_text_contains($test_name, $lib->str_left_of($tbl_plural, '<table'),
            '>' . triple_names::GLOBAL_PROBLEM . languages::DEFAULT_PLURAL_SUFFIX . '</a>');
        $test_name = '... centred above the table';
        $t->assert_text_contains($test_name,
            $lib->str_left_of($tbl_plural, '<table'), styles::TEXT_CENTER);
        // a table of several items is a list of its own, so its header is a bigger headline
        $test_name = '... in the bigger headline size';
        $t->assert_text_contains($test_name,
            $lib->str_left_of($tbl_plural, '<table'), '<' . html_base::H4 . '>');
        $test_name = '... and the gain of the populism solution';
        $t->assert_text_contains($test_name, $tbl_html, '34.1');
        // a scaling or measure phrase describes the number, so the row is the problem and not
        // the problem per unit; the unit belongs to the column like in the target layout of the
        // view-validation of solution_prio.json, which heads a column "potential loss
        // (trillion EUR / year)"
        $test_name = 'the scaling of a value does not name a row';
        $t->assert_text_not_contains($test_name,
            $lib->str_right_of($tbl_html, '</tr>'), '>' . word_names::BILLION . '</a>');
        $test_name = 'the measure of a value does not name a row';
        $t->assert_text_not_contains($test_name,
            $lib->str_right_of($tbl_html, '</tr>'), '>' . word_names::EUR . '</a>');
        // every value of this table is a potential loss or a potential gain, so "potential"
        // describes the whole table and cannot tell one row from another; it is named once in
        // the header and the row is left with the problem alone, like the solution column shows
        // only the solution; a list of one value keeps its phrases (see the zh row name above)
        $test_name = 'the header names a phrase of every value behind the phrase of the page';
        $t->assert($test_name, $lib->html_to_text($lib->str_left_of($tbl_plural, '<table')),
            triple_names::GLOBAL_PROBLEM . languages::DEFAULT_PLURAL_SUFFIX
            . ', ' . word_names::POTENTIAL);
        $test_name = '... and no row of the table repeats it';
        $t->assert_text_not_contains($test_name, $lib->str_right_of($tbl_plural, '<table'),
            '>' . word_names::POTENTIAL . '</a>');
        // without the header there is no place to name it, so it is left out instead of being
        // repeated in every row
        $test_name = 'without a header a phrase of every value is not shown';
        $t->assert_text_not_contains($test_name, $tbl_html, '>' . word_names::POTENTIAL . '</a>');
        // the values carry the triples "potential loss" and "potential gain", whose common part
        // "potential" the table header names already, so the column is headed by the other part
        $test_name = 'the column of the potential loss is headed by the loss';
        $tbl_header_row = $lib->str_left_of($tbl_html, '</tr>');
        $t->assert_text_contains($test_name, $tbl_header_row, '>' . word_names::LOSS . '</a>');
        // negative: if every value carries the triple as a whole, no part of it names the table,
        // so the column keeps the name of the triple
        $test_name = 'a triple that every value carries heads its column with its full name';
        $tbl_losses = $t_val->value_list_solution_prio_losses_ui()->table_by_related_columns(
            $msg, $t_phr->list_global_problem_context_ui(), $rel_lst->column_ids(),
            false, true, $rel_lst);
        $t->assert_text_contains($test_name, $lib->str_left_of($tbl_losses, '</tr>'),
            '>' . triple_names::POTENTIAL_LOSS . '</a>');
        // without the definition the impact ranking would head that column by "potential", which
        // every value of the table carries and which therefore tells the reader nothing
        $test_name = '... instead of a phrase that every value carries';
        $t->assert_text_not_contains($test_name, $tbl_header_row, '>' . word_names::POTENTIAL . '</a>');
        // no value carries the phrase "solution", but the solutions are linked to it, so that
        // column names the solution of the problem row instead of a number
        $test_name = 'the solution column is headed by the solution phrase';
        $t->assert_text_contains($test_name, $tbl_header_row, '>' . word_names::SOLUTION . '</a>');
        $test_name = '... and shows the solution of the problem';
        $t->assert_text_contains($test_name, $tbl_html, '>' . triple_names::REDUCE_EMISSIONS . '</a>');
        // the solution is shown in its column, so it does not name the row any more; the text up
        // to the first closing cell is the header row plus the label of the first row
        $test_name = '... which is therefore no longer part of the row name';
        $t->assert_text_not_contains($test_name,
            $lib->str_left_of($tbl_html, '</' . html_base::TD . '>'), triple_names::REDUCE_EMISSIONS);
        // a phrase column is defined by the same column tiers as a value column, so it stands
        // where the definition puts it: the solution column between the loss and the gain column
        // instead of behind every column that holds a value; the cost column is defined too, but
        // no value carries it and no phrase is linked to it, so it is not shown, while the
        // reason column has a linked reason and is shown empty between the loss and the solution
        // column; the loss of the reason has no column, because no value of this table carries a
        // reason; so the table shows five columns, the value columns each headed by their unit
        // behind a translatable "in", the reason and the solution column without a unit;
        // the columns are selected in the edit menu of the navbar, so the header has no menu cell
        $test_name = 'the header shows the columns in the defined order with their unit';
        $unit_sep = ' ' . msg_id::VALUE_TBL_UNIT->text() . ' ';
        $header_txt = $lib->html_to_text($tbl_header_row);
        $header_expected = word_names::PROBLEM
            . ' ' . word_names::LOSS . $unit_sep . word_names::TRILLION . ' ' . word_names::EUR
            . ' ' . word_names::REASON
            . ' ' . word_names::SOLUTION
            . ' ' . word_names::GAIN . $unit_sep . word_names::BILLION . ' ' . word_names::HTP;
        $t->assert($test_name, $header_txt, $header_expected);

        // negative: a phrase column exists only where a definition names it, so without the
        // definitions the same values show no solution column and the impact ranking alone
        // decides which phrase heads which column
        $test_name = 'without a column definition no column names a phrase of the row';
        $tbl_ranked = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg, $t_phr->list_global_problem_context_ui(), [], false, true,
            $t_phr->list_global_problems_ui());
        $ranked_header = $lib->str_left_of($tbl_ranked, '</tr>');
        $t->assert_text_not_contains($test_name, $ranked_header, '>' . word_names::SOLUTION . '</a>');
        // the page phrase heads the row column only if its own phrase is a defined column, so
        // without the definitions that header stays empty although the page phrase is unchanged
        $test_name = '... and the row column has no header';
        $t->assert_text_contains($test_name, $ranked_header,
            '<' . html_base::TH . '></' . html_base::TH . '>');
        $test_name = '... but no value is dropped from the table';
        $t->assert_text_contains($test_name, $tbl_ranked, '31.5');

        $test_name = 'without the problem links no value matches the page phrase';
        $dto_no_links = new data_object();
        // offline, because an online cache loads the values of the linked phrases from the pod
        // (ui_list::child_values), which the links missing in the cache are meant to rule out
        $dto_no_links->online = false;
        $dto_no_links->val_lst = $t_val->value_list_solution_prio_ui();
        $t->assert($test_name, $list->table_with_related_columns($trp_problem, $msg, $dto_no_links), '');

        // the table page of "global warming reason": the phrase has no value of its own, so
        // the table shows the values of the reasons linked to it, one row per reason; offline,
        // because the cache carries the links and the values like the start page cache
        $test_name = 'the reasons page shows the reason with the biggest loss';
        $dto_reasons = new data_object();
        $dto_reasons->online = false;
        $dto_reasons->val_lst = $t_val->value_list_solution_prio_reasons_ui();
        $dto_reasons->phr_lst = $t_phr->list_global_warming_reasons_ui();
        $tbl_reasons = $list->table_with_related_columns($t_trp->global_warming_reason_ui(), $msg, $dto_reasons);
        $t->assert_text_contains($test_name, $tbl_reasons, '>' . triple_names::CLIMATE_GAS_EMISSIONS . '</a>');
        $test_name = '... and the reason with the smaller loss in a row of its own';
        $t->assert_text_contains($test_name, $tbl_reasons, '>' . triple_names::HEAT_MORTALITY . '</a>');
        // the page phrase is built from "reason", so that word heads the row column
        $test_name = '... with the row column headed by the reason';
        $hdr_reasons = $lib->str_left_of($tbl_reasons, '</tr>');
        $t->assert($test_name, $lib->str_left_of($lib->html_to_text($hdr_reasons), ' '), word_names::REASON);
        // negative: on the start page the reason is a phrase column, here it names the rows only
        $test_name = '... and not by a reason column too';
        $t->assert($test_name, substr_count($hdr_reasons, '>' . word_names::REASON . '</a>'), 1);
        // the row column names the reason, so the loss of a reason is the potential loss of the row,
        // which is a major column, and the simple table shows it
        $test_name = 'the simple reasons table shows the loss of the reason';
        $major_url = [url_var::DISPLAY_LIST_COLUMNS => value_list_ui::COLUMN_TIERS_EX_MAIN];
        $tbl_major = $list->table_with_related_columns(
            $t_trp->global_warming_reason_ui(), $msg, $dto_reasons, false, true, $major_url);
        $t->assert_text_contains($test_name, $lib->html_to_text($tbl_major), '31.5');
        // negative: the main column of the loss of a reason is left to the start page
        $test_name = '... in the potential loss column and not in the column of the loss of a reason';
        $t->assert_text_not_contains($test_name, $lib->str_left_of($tbl_major, '</tr>'), triple_names::POTENTIAL_LOSS_OF_REASON);
        // the gain of the solution of a reason, which the start page leaves out, is shown here
        $test_name = 'the reasons page shows the solution of a reason';
        $dto_rsn_sol = new data_object();
        $dto_rsn_sol->online = false;
        $dto_rsn_sol->val_lst = $t_val->value_list_solution_prio_reason_solution_ui();
        // the solution research has the highest impact, so the impact order puts its reason heat
        // mortality first; the numbers are no impact, because the loss and the gain have different
        // units, which the preferred order never compares (docs/llm/frontend.md)
        // selected by the reason too, because the ranking values name research as the solution of poverty as well
        $dto_rsn_sol->val_lst->get_by_names([triple_names::HEAT_MORTALITY, word_names::RESEARCH])->phr_lst()
            ->get_by_name(word_names::RESEARCH, $msg)->obj()->impact = impacts::MAX;
        $dto_rsn_sol->phr_lst = $t_phr->list_global_warming_reasons_ui();
        $tbl_rsn_sol = $list->table_with_related_columns($t_trp->global_warming_reason_ui(), $msg, $dto_rsn_sol);
        $t->assert_text_contains($test_name, $tbl_rsn_sol, '>' . word_names::RESEARCH . '</a>');
        $test_name = '... in the solution column';
        $t->assert_text_contains($test_name, $lib->str_left_of($tbl_rsn_sol, '</tr>'), '>' . word_names::SOLUTION . '</a>');
        // the impact of the solution of the heat mortality puts that reason first by impact,
        // but the default sort order of the live page sorts the reasons by the loss they cause
        $test_name = 'the reasons page sorts the reasons by their loss';
        $dto_rsn_sol->add_phrases($t_phr->list_sort_definitions_ui(), $msg);
        $tbl_sorted = $list->table_with_related_columns($t_trp->global_warming_reason_ui(), $msg, $dto_rsn_sol);
        $t->assert_text_order($test_name, $tbl_sorted,
            '>' . triple_names::CLIMATE_GAS_EMISSIONS . '</a>', '>' . triple_names::HEAT_MORTALITY . '</a>');
        // negative: without the default sort order the rows keep the impact order
        $test_name = '... and without the sort order by their impact';
        $t->assert_text_order($test_name, $tbl_rsn_sol,
            '>' . triple_names::HEAT_MORTALITY . '</a>', '>' . triple_names::CLIMATE_GAS_EMISSIONS . '</a>');
        // the table page of "global warming solution" shows a row per solution with the reason it
        // solves and its gain for that reason
        $test_name = 'the solutions page shows a row per solution';
        $dto_sol = new data_object();
        $dto_sol->online = false;
        $dto_sol->val_lst = $t_val->value_list_global_warming_solutions_ui();
        $dto_sol->phr_lst = $t_phr->list_global_warming_solutions_with_reasons_ui();
        $tbl_sol = $list->table_with_related_columns($t_trp->global_warming_solution_ui(), $msg, $dto_sol);
        $t->assert_text_contains($test_name, $tbl_sol, '>' . triple_names::CLIMATE_ADAPTATION . '</a>');
        $test_name = '... with the row column headed by the solution';
        $t->assert($test_name, $lib->str_left_of($lib->html_to_text($lib->str_left_of($tbl_sol, '</tr>')), ' '),
            word_names::SOLUTION);
        // the reduction of the emissions has a gain for the climate gas emissions shown in its row
        // and a gain for the whole problem, which is a number of a wider scope
        $test_name = '... and the gain of the solution for the reason shown';
        $row_rce = $lib->html_to_text($lib->str_left_of(
            $lib->str_right_of($tbl_sol, '>' . triple_names::REDUCE_EMISSIONS . '</a>'), '</tr>'));
        $t->assert_text_contains($test_name, $row_rce, '30');
        // negative: a cell never shows two numbers of one thing
        $test_name = '... without the gain for the whole problem in the same cell';
        $t->assert_text_not_contains($test_name, $row_rce, '35.2');
        // negative: the gain of the solution for a reason is no row of its own beside the solution,
        // because "reason" is the phrase column of the climate gas emissions and no value column
        $test_name = '... and the solution in one row only';
        $t->assert($test_name, substr_count($tbl_sol, '>' . triple_names::REDUCE_EMISSIONS . '</a>'), 1);
        // negative: without the links to "global warming reason" the page finds no reason
        $test_name = 'without the reason links the reasons page shows no table';
        $dto_no_reasons = new data_object();
        $dto_no_reasons->online = false;
        $dto_no_reasons->val_lst = $t_val->value_list_solution_prio_reasons_ui();
        $dto_no_reasons->phr_lst = $t_phr->list_global_problems_two_reasons_ui();
        $t->assert($test_name, $list->table_with_related_columns($t_trp->global_warming_reason_ui(), $msg, $dto_no_reasons), '');

        $t->subheader($ts . 'mixed scaling');

        // a column shows its numbers in one scaling, so the loss of 1'800 billion EUR is shown as 1.8 in the column of
        // the losses in trillion EUR; the scaling formulas are preloaded like on a pod
        $frm_sys_keep = $ui_sys->typ_lst_cache->frm_sys;
        $ui_sys->typ_lst_cache->frm_sys = $t_frm->formula_list_scaling_ui();
        $csv_url = [url_var::DISPLAY_LIST_CSV => url_var::TRUE];
        $test_name = 'a loss in billion EUR is shown in the column of the losses in trillion EUR';
        $mix_lst = $t_val->value_list_solution_prio_mixed_scaling_ui();
        $mix_lst->table_by_related_columns($msg, $t_phr->list_global_problem_context_ui(), $rel_lst->column_ids(),
            false, true, $rel_lst, value_list_ui::LIMIT_ALL, $csv_url);
        $t->assert_text_not_contains($test_name, $mix_lst->table_csv, word_names::BILLION . ' ' . word_names::EUR);
        $test_name = '... converted to trillion EUR';
        $mix_row = $lib->str_left_of_or_all($lib->str_right_of($mix_lst->table_csv, triple_names::PROPRIETARY_SOFTWARE), "\n");
        $t->assert_text_contains($test_name, $mix_row, ',1.8,');
        // negative: a scaling without a formula to one cannot be converted, so its numbers keep a column of their own
        $test_name = 'without the scaling formulas the loss in billion EUR has a column of its own';
        $ui_sys->typ_lst_cache->frm_sys = new formula_list_ui();
        $own_lst = $t_val->value_list_solution_prio_mixed_scaling_ui();
        $own_lst->table_by_related_columns($msg, $t_phr->list_global_problem_context_ui(), $rel_lst->column_ids(),
            false, true, $rel_lst, value_list_ui::LIMIT_ALL, $csv_url);
        $t->assert_text_contains($test_name, $own_lst->table_csv, word_names::BILLION . ' ' . word_names::EUR);
        $ui_sys->typ_lst_cache->frm_sys = $frm_sys_keep;

        $t->subheader($ts . 'triple list');

        // the table editor lists the columns of each column tier
        $test_name = 'the columns are listed below their tier';
        $dto_col = new data_object();
        // offline, because a unit test has no api to load the tiers and the parents from
        $dto_col->online = false;
        $dto_col->add_phrases($t_phr->list_column_tiers_ui(), $msg);
        $typ_id = $dto_col->phr_lst->get_by_name(triple_names::SYSTEM_COLUMN, $msg)->id();
        $col_html = $list->triples_of_types($t_trp->populism_solution_ui(), $typ_id, $msg, $dto_col);
        $t->assert_text_contains($test_name, $col_html, triple_names::COLUMN_PROBLEM);
        $test_name = '... below the name of the tier';
        $t->assert_text_contains($test_name, $col_html, triple_names::SYSTEM_COLUMN_MAJOR);
        $test_name = '... and the columns of the next tier below its name';
        $t->assert_text_contains($test_name,
            $lib->str_right_of($col_html, triple_names::SYSTEM_COLUMN_MINOR), triple_names::COLUMN_COST);
        $test_name = '... but not below the name of the tier before';
        $t->assert_text_not_contains($test_name,
            $lib->str_left_of($col_html, triple_names::SYSTEM_COLUMN_MINOR), triple_names::COLUMN_COST);
        $test_name = 'the columns of one tier are shown behind each other';
        $col_major = $lib->str_left_of($col_html, triple_names::SYSTEM_COLUMN_MINOR);
        // right of the first column, because e.g. the style of the tier box can contain a comma too
        $t->assert_text_order($test_name, $lib->str_right_of($col_major, triple_names::COLUMN_PROBLEM),
            ', ', triple_names::COLUMN_SOLUTION);
        $test_name = '... each with a delete icon';
        $del_url = url_var::MASK . '=' . views::TRIPLE_DEL_ID . '&amp;' . url_var::ID . '=';
        $t->assert_text_contains($test_name, $col_major, $del_url . triple_names::COLUMN_PROBLEM_ID);
        $t->assert_text_contains($test_name, $col_major, $del_url . triple_names::COLUMN_SOLUTION_ID);
        // negative: the delete icon of a column is only shown in the column of its tier
        $test_name = '... but not for a column of another tier';
        $t->assert_text_not_contains($test_name, $col_major, $del_url . triple_names::COLUMN_COST_ID);
        $test_name = 'the tier has an add icon for a new column of the tier';
        $t->assert_text_contains($test_name, $col_major,
            url_var::MASK . '=' . views::TRIPLE_ADD_ID . '&amp;' . url_var::PHRASE_TO . '=' . -triple_names::SYSTEM_COLUMN_MAJOR_ID);
        // negative: the add icon of the major tier does not add a column to the minor tier
        $test_name = '... but not for a column of another tier';
        $t->assert_text_not_contains($test_name, $col_major,
            url_var::PHRASE_TO . '=' . -triple_names::SYSTEM_COLUMN_MINOR_ID);
        $test_name = 'without a phrase nothing is listed';
        $t->assert($test_name, $list->triples_of_types(null, $typ_id, $msg, $dto_col), '');
        $t->html_page_test($html->text_h2('Triple list test') . $col_html, 'triples of types', 'triples_of_types', $msg);

        // negative: the component type can be assigned to any object by a view, so a class
        // that is not a phrase must say so instead of silently showing nothing
        // this block stays last, because the frontend user_message has no reset() to clear
        // the expected warning for a following test
        $test_name = 'a class that is not a phrase shows no table';
        $frm = $t_frm->formula_increase_ui();
        $t->assert($test_name, $list->table_with_related_columns($frm, $msg, $dto), '');
        // the report is a warning, which informs the user but keeps the message ok,
        // so check for the message id instead of the ok status
        $test_name = 'a class that is not a phrase reports that the table is not implemented';
        $t->assert_true($test_name, $msg->has_msg_id(msg_id::TABLE_COLUMNS_NOT_IMPLEMENTED));
    }

    /**
     * the link of a phrase with a simple calculator, which the config of the user can change to the full page
     *
     * @param test_cleanup $t the test environment with the test users
     * @return void
     */
    private function simple_calculator_link_tests(test_cleanup $t): void
    {
        global $ui_sys;
        $t_val = new test_values($t);
        $cfg_keep = $ui_sys->cfg;
        $simple_url = url_var::MASK . '=' . views::SIMPLE_CALCULATOR_ID . '&';
        $full_url = url_var::MASK . '=' . views::CALCULATOR_ID . '&';
        $trp = new test_triples($t)->triple_pi();
        $trp->set_view_id(views::SIMPLE_CALCULATOR_ID);
        $phr = new phrase($trp->phrase()->api_json());

        $test_name = 'a phrase with a simple calculator links to it without a config value';
        $ui_sys->cfg = new config_ui();
        $link = $phr->name_link();
        $t->assert_text_contains($test_name, $link, $simple_url);
        $test_name = '... and with the config value of config.yaml';
        $cfg_simple = $t_val->value_list_config_calculator_view(views::SIMPLE_CALCULATOR_NAME);
        $ui_sys->cfg = new config_ui($cfg_simple->api_json([api_types::INCL_PHRASES]));
        $link = $phr->name_link();
        $t->assert_text_contains($test_name, $link, $simple_url);
        // negative: a user can prefer the full page
        $test_name = '... but to the full page if the config of the user names it';
        $cfg_full = $t_val->value_list_config_calculator_view(views::CALCULATOR_NAME);
        $ui_sys->cfg = new config_ui($cfg_full->api_json([api_types::INCL_PHRASES]));
        $link = $phr->name_link();
        $t->assert_text_contains($test_name, $link, $full_url);
        // negative: a phrase that a user has switched to the full page keeps it with every config
        $test_name = 'a phrase with the full calculator as its own view links to the full page';
        $ui_sys->cfg = new config_ui($cfg_simple->api_json([api_types::INCL_PHRASES]));
        $trp->set_view_id(views::CALCULATOR_ID);
        $phr_full = new phrase($trp->phrase()->api_json());
        $link = $phr_full->name_link();
        $t->assert_text_contains($test_name, $link, $full_url);
        $ui_sys->cfg = $cfg_keep;
    }

}