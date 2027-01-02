<?php

/*

    test/unit/html/value_list.php - testing of the value list html frontend functions
    -----------------------------
  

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

use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\html_names;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\value\value_list as value_list_ui;
use Zukunft\ZukunftCom\main\php\web\value\table_chart;
use Zukunft\ZukunftCom\main\php\web\ref\source as source_ui;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_value as sandbox_value_ui;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\files as files_shared;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\main\php\shared\const\results;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\helper\Config as shared_config;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\chart_types;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\table_forms;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_results;
use Zukunft\ZukunftCom\test\php\create\test_sources;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\utils\test_lib;

class value_list_ui_tests
{

    // the German name of the scaling trillion (solution_prio.json) and the qualifier that tells it from the number
    const string SCALING_DE = 'Billion';
    const string SCALING_QUALIFIER_DE = ' (Skalierung)';

    function run(test_cleanup $t): void
    {
        // init
        $html = new html_base();
        $tl = new test_lib();
        $t_wrd = new test_words($t);
        $t_trp = new test_triples($t);
        $t_val = new test_values($t);
        $t_phr = new test_phrases($t);
        $t_src = new test_sources($t);
        $lib = new library();
        $msg = new user_message();
        $msg_ui = new user_message_ui();
        $ui = new frontend('unit ui html reference list');
        $cac_msg = new user_message_ui();
        // the cache is created by the dev user, because the system views set a code id,
        // which the normal test user is not permitted to do (see user::can_set_code_id)
        // TODO Prio 2 check if a user with less permissions can be used
        $dto = $tl->ui_test_cache($t->usr_dev, $t, $cac_msg);
        $ui->set_cache($dto);

        // start the test section (ts)
        $ts = 'unit ui html value list ';
        $t->header($ts);

        // create a test set of phrase
        $phr_inhabitant = $t_wrd->word_inhabitant()->phrase();

        // create a test set of phrase groups
        $phr_lst_context = new phrase_list($t->usr1);
        $phr_lst_context->add($phr_inhabitant);
        $phr_lst_context_ui = new phrase_list_ui($phr_lst_context->api_json());

        // create the value list and the table to display the results
        // TODO Prio 3 move the measure phrase behind the number e.g. speed of light 299'792'458 m/s instead of speed of light m/s 299'792'458
        // TODO Prio 2 format numbers
        // TODO Prio 3 use one phrase for city of Zurich
        // TODO Prio 3 optional "(in mio)" formatting for scale words
        // TODO Prio 3 move time words to column headline
        // TODO Prio 3 use language based plural for inhabitant
        // TODO Prio 3 if the row phrases have parent child relations by default display sub rows e.g. countries and cantons
        // TODO Prio 3 if the col phrases have parent child relations by default display sub col e.g. year and quarter by using a phrase tree object?
        // TODO Prio 3 add buttons to or empty cells for easy adding new related values
        $lst_zh_ui = $t_val->value_list_zh_ui();
        $lst_math_ui = $t_val->value_list_math_ui();

        // TODO Prio 2 add a sample to show a list of words and some values related to the words e.g. all companies with the main ratios

        $test_page = $html->text_h2('Value list display test');
        $test_page .= 'as list: ' . $html->lf() .  $lst_math_ui->list($msg_ui, $phr_lst_context_ui) . '<br>';
        $test_page .= 'as long list: ' . $html->lf() .  $t_val->list_all_ui($msg)->list($msg_ui, $phr_lst_context_ui) . '<br>';
        $test_page .= 'as long list with small page: ' . $html->lf() .  $t_val->list_all_ui($msg)->list($msg_ui, $phr_lst_context_ui, [], '', 4) . '<br><br>';
        $test_page .= 'with units: ' . $html->lf() .  $t_val->list_all_ui($msg)->list_unit($msg_ui,7) . '<br><br>';
        $table_html = $t_val->value_list_most_relevant_ui()->list_most_relevant($msg_ui);
        $test_page .= 'as short and grouped list: ' . $table_html . '<br>';
        // the same values in the standard, none grouped format: all phrases of a value, then its number
        $test_page .= 'same values in standard / none grouped format: ' . $t_val->value_list_most_relevant_ui()->list($msg_ui) . '<br>';
        $test_page .= 'as table without context: ' . $lst_zh_ui->table($msg_ui) . '<br>';
        // create the same table as above, but within a context
        $header_html = $phr_lst_context_ui->headline();
        $table_html = $lst_zh_ui->table($msg_ui, $phr_lst_context_ui);
        $test_page .= 'as table with context: ' . $header_html . $table_html . '<br>';
        // the ranking of the start page as the two charts of value_list::table_to_svg
        $rank_lst = $t_phr->list_global_problems_ui();
        $rank_ctx = $t_phr->list_global_problem_context_ui();
        $svg_bars = $t_val->value_list_solution_prio_ui()->table_to_svg(
            chart_types::RANGE_BARS, $msg_ui, $rank_ctx, $rank_lst->column_ids(), $rank_lst,
            value_list_ui::LIMIT_ALL);
        $test_page .= 'as range bars: ' . $html->lf() . $svg_bars . '<br>';
        // a chart names its columns by the phrase, which selects a column by its id
        $gain_loss = [$t_wrd->word_gain_ui()->phrase(), $t_wrd->word_loss_ui()->phrase()];
        $svg_points = $t_val->value_list_solution_prio_ui()->table_to_svg(
            chart_types::SCATTER, $msg_ui, $rank_ctx, $rank_lst->column_ids(), $rank_lst,
            value_list_ui::LIMIT_ALL, [], false, false, $gain_loss);
        $test_page .= 'as scatter plot: ' . $html->lf() . $svg_points . '<br>';
        $t->html_page_test($test_page, 'value_list', 'value_list', $msg_ui);

        $t->subheader($ts . 'api mapper');
        $test_name = 'the api mapper adds every value of the api json';
        $val_lst_ui = new value_list_ui();
        $val_lst_ui->api_mapper($t_val->value_list_math()->api_json_array([api_types::INCL_PHRASES], $msg));
        $t->assert($test_name, $val_lst_ui->count(), $t_val->value_list_math()->count());
        $test_name = 'the api mapper reports a value without id';
        $val_lst_ui = new value_list_ui();
        $api_json = [[json_fields::NUMBER => values::PI]];
        $t->assert_false($test_name, $val_lst_ui->api_mapper($api_json)->is_ok());
        // the answer with each phrase once gives the same values as the answer with the phrases in each value
        $old_json = $t_val->value_list_math()->api_json_array([api_types::INCL_PHRASES], $msg);
        $once_json = $t_val->value_list_math()->api_json_array([api_types::INCL_PHRASES, api_types::PHRASES_ONCE], $msg);
        $old_lst = new value_list_ui();
        $old_lst->api_mapper($old_json);
        $once_lst = new value_list_ui();
        $once_msg = $once_lst->api_mapper($once_json);
        $old_values = $this->numbers_with_names($old_lst);
        $once_values = $this->numbers_with_names($once_lst);
        $test_name = 'the answer with each phrase once gives the same values and phrases';
        $t->assert($test_name, $once_values, $old_values);
        $test_name = '... without a message';
        $once_ok = $once_msg->is_ok();
        $t->assert_true($test_name, $once_ok);
        // negative: a phrase id that the phrase list of the answer does not contain is reported
        $unknown_json = $once_json;
        $unknown_json[json_fields::PHRASES] = [];
        $unknown_ok = new value_list_ui()->api_mapper($unknown_json)->is_ok();
        $test_name = 'a phrase id that the answer does not name is reported';
        $t->assert_false($test_name, $unknown_ok);

        $t->subheader($ts . 'user config');

        $cfg = new config($t_val->value_list_all($msg)->api_json([api_types::INCL_PHRASES]));
        $test_name = 'a loaded config value is returned by the phrase names';
        // get_by returns the display value, so the number is rounded for the user
        $t->assert($test_name, $cfg->get_by([word_names::PI_SYMBOL], $msg_ui), round(values::PI_LONG, 2));
        $test_name = 'a missing config value returns the given default';
        $t->assert($test_name, $cfg->get_by([words::POD], $msg_ui, 7), 7);

        // the number of entries shown at once must always come from config.yaml, so that an admin
        // can change it without a code update; the *_LIST consts are only the fallback used until
        // the config is loaded, so each list needs its own key and must never borrow the key of
        // another list (e.g. the value list used to read the link list limit)
        $yaml = yaml_parse_file(files_shared::CONFIG_YAML);
        $yaml_limits = $yaml[words::THIS_SYSTEM][triples::SYSTEM_CONFIG][words::USER][words::DEFAULT]
            [words::FRONTEND][words::LISTS][words::LIMIT] ?? [];
        $list_keys = [triples::VALUE_LIST, triples::PHRASE_LIST, triples::FORMULA_LIST];
        foreach ($list_keys as $list_key) {
            $test_name = 'the ' . $list_key . ' limit is defined in config.yaml';
            $t->assert_greater_zero($test_name, $yaml_limits[$list_key][words::SYS_CONF_VALUE] ?? 0);
        }
        $test_name = 'each list limit has its own config key';
        $t->assert($test_name, count(array_unique($list_keys)), count($list_keys));

        $t->subheader($ts . 'sort by impact');
        $impact_lst = $t_val->value_list_zh_impact_ui();
        $impact_lst->sort_by_impact($msg_ui);
        $test_name = 'the value of the phrase with the highest impact is first';
        $t->assert_text_order($test_name, $impact_lst->list($msg_ui), triple_names::COMPANY_ZURICH, triple_names::CITY_ZH_NAME);
        // two values with the same impact and number must not be ordered by the volatile group id
        // (packed from the seed-assigned word ids), but by the stable group name, so the rendered
        // order stays the same across test database rebuilds ("Zurich" sorts before "city")
        $test_name = 'a number tie is broken by the group name for a stable order';
        $t->assert_text_order($test_name, $t_val->value_list_number_tie_ui()->list($msg_ui), word_names::ZH, word_names::CITY);
        // a number is compared only with a number of the same unit, so the values are grouped by
        // their unit (gram before kWh) and within the unit the bigger number is first
        $unit_lst = $t_val->value_list_sort_units_ui();
        $gram_val = $unit_lst->get_by_names([word_names::GRAM]);
        $big_kwh_val = $unit_lst->get_by_names([word_names::CANTON, word_names::KWH]);
        $small_kwh_val = $unit_lst->get_by_names([word_names::ZH, word_names::KWH]);
        $unit_lst->sort_by_impact($msg_ui);
        $test_name = 'the numbers are compared only within the same unit';
        $t->assert($test_name, array_map(fn($val) => $val->name(), $unit_lst->lst()),
            [$gram_val->name(), $big_kwh_val->name(), $small_kwh_val->name()]);
        $test_name = 'sort by impact of an empty value list renders nothing';
        $t->assert($test_name, new value_list_ui()->list($msg_ui), '');

        // a value is added once, also if a filter finds it twice e.g. by the page phrase and by a child
        $t->subheader($ts . 'add');

        // a value that is not yet in the list is added
        $test_name = 'a new value is added';
        $add_lst = new value_list_ui();
        $val = $t_val->value_ch_ui();
        $added = $add_lst->add($val, $msg_ui);
        $t->assert_true($test_name, $added);
        $msg_ui->reset();

        // negative: a value that is already in the list is not added again
        $test_name = 'a value that is already in the list is not added again';
        $add_lst = new value_list_ui();
        $add_lst->add($val, $msg_ui);
        $added = $add_lst->add($val, $msg_ui);
        $t->assert_false($test_name, $added);
        $msg_ui->reset();

        // the refused double leaves the list with one entry
        $test_name = '... so the list keeps one entry';
        $add_lst = new value_list_ui();
        $add_lst->add($val, $msg_ui);
        $add_lst->add($val, $msg_ui);
        $cnt = $add_lst->count();
        $t->assert($test_name, $cnt, 1);
        $msg_ui->reset();

        // a value without an id is not yet in the database, so it is never a double
        $test_name = 'a second value without an id is added';
        $add_lst = new value_list_ui();
        $add_lst->add($t_val->value_add_ui(), $msg_ui);
        $added = $add_lst->add($t_val->value_add_ui(), $msg_ui);
        $t->assert_true($test_name, $added);
        $msg_ui->reset();

        // a value and a result of the same phrases have the same id, e.g. a measured total and its
        // formula, so the value is kept and the result is only reported if its number differs
        $t_res = new test_results($t);
        $test_name = 'a result of the phrases of a value is not added';
        $add_lst = $t_val->value_list_zh_city_ui(results::TV_PRIO_LOSS_HTP);
        $add_lst->add_results($t_res->result_list_zh_city_ui(), $msg_ui);
        $cnt = $add_lst->count();
        $t->assert($test_name, $cnt, 1);
        $test_name = '... and not reported if its number is the same';
        $same_ok = $msg_ui->is_ok();
        $t->assert_true($test_name, $same_ok);
        $msg_ui->reset();
        $test_name = '... but reported if its number differs from the value';
        $add_lst = $t_val->value_list_zh_city_ui(values::SAMPLE_FLOAT);
        $add_lst->add_results($t_res->result_list_zh_city_ui(), $msg_ui);
        $has_diff = $msg_ui->has_msg_id(msg_id::RESULT_DIFFERS_FROM_VALUE);
        $t->assert_true($test_name, $has_diff);
        $msg_ui->reset();
        // negative: a result that is really added twice is still a double
        $test_name = 'a result that is already in the list is reported as double';
        $add_lst = new value_list_ui();
        $add_lst->add_results($t_res->result_list_zh_city_ui(), $msg_ui);
        $add_lst->add_results($t_res->result_list_zh_city_ui(), $msg_ui);
        $has_double = $msg_ui->has_msg_id(msg_id::LIST_DOUBLE_ENTRY);
        $t->assert_true($test_name, $has_double);
        $msg_ui->reset();

        $t->subheader($ts . 'most relevant');
        // a limit above the fixture size, so that these blocks test the grouping and the order;
        // the total limit and the tails are tested in the blocks below
        $mr_html = $t_val->value_list_most_relevant_ui()->list_most_relevant($msg_ui, limit: 10);
        $test_name = 'the newest time group (2022) is shown before the older one (2021)';
        $t->assert_text_order($test_name, $mr_html, word_names::YEAR_2022, word_names::YEAR_2021);
        $test_name = 'the time groups are shown before the repeated-phrase group';
        $t->assert_text_order($test_name, $mr_html, word_names::YEAR_2021, word_names::ABB);
        $test_name = 'the repeated-phrase group is shown before the ungrouped values';
        $t->assert_text_order($test_name, $mr_html, word_names::ABB, word_names::PI);
        $test_name = 'most relevant of an empty value list renders nothing';
        $t->assert($test_name, new value_list_ui()->list_most_relevant($msg_ui), '');

        // a group must not fill the whole screen, so that the user messages below the view
        // stay visible without scrolling (see docs/llm/frontend.md)
        $grp_html = $t_val->value_list_large_group_ui()->list_most_relevant($msg_ui);
        $test_name = 'a group with more values than the limit ends with the more tail';
        $t->assert_text_contains($test_name, $grp_html, msg_id::MORE->text());
        $test_name = 'a group shows only the configured number of values';
        // one list item per shown value plus one for the more tail
        $t->assert($test_name, substr_count($grp_html, '<' . html_base::LI . '>'),
            shared_config::LIMIT_VALUE_LIST + 1);
        $test_name = 'a group that fits shows all values without a more tail';
        $t->assert_text_not_contains($test_name, $mr_html, msg_id::MORE->text());

        // the limit is a page total: many small groups must not show more values than one big
        // group, so groups are rendered newest first until the total is reached and all other
        // values are behind one more tail (docs/llm/frontend.md "a page never fills the screen")
        $many_html = $t_val->value_list_many_year_groups_ui()->list_most_relevant($msg_ui);
        $test_name = 'the total of all groups is limited to the configured number of values';
        // one list item per shown value plus one for the single more tail
        $t->assert($test_name, substr_count($many_html, '<' . html_base::LI . '>'),
            shared_config::LIMIT_VALUE_LIST + 1);
        $test_name = 'the values of the skipped groups are counted in the more tail';
        $t->assert_text_contains($test_name, $many_html,
            msg_id::AND_MORE_BEFORE->text() . ' 8 ' . msg_id::MORE->text());
        $test_name = 'the newest year group is shown';
        $t->assert_text_contains($test_name, $many_html, word_names::YEAR_2025);
        $test_name = 'the oldest year group is behind the more tail';
        $t->assert_text_not_contains($test_name, $many_html, word_names::YEAR_2019);

        // the variance bounds are shown only if the page asks for them (url_var::DISPLAY_LIST_VARIANCE)
        // and then in the format of the start page behind their centre value
        $test_name = 'without the variance the bounds of a grouped list are left out';
        $mr_plain = $lib->html_to_text($t_val->value_list_variance_ui()->list_most_relevant($msg_ui));
        $t->assert_text_not_contains($test_name, $mr_plain, triple_names::SYSTEM_VARIANCE_LOW);
        $t->assert_text_not_contains($test_name, $mr_plain, '0.88');
        $test_name = '... but the centre value is shown';
        $t->assert_text_contains($test_name, $mr_plain, '2.2' . sandbox_value_ui::QUALITY_MARK_ASSUMED);
        $test_name = 'with the variance the bounds are shown behind their centre value';
        $mr_variance = $lib->html_to_text($t_val->value_list_variance_ui()->list_most_relevant(
            $msg_ui, with_variance: true));
        $t->assert_text_contains($test_name, $mr_variance, ' (0.88 – 5.5)');
        $test_name = '... and not as values of their own';
        $t->assert_text_not_contains($test_name, $mr_variance, triple_names::SYSTEM_VARIANCE_HIGH);
        $test_name = 'a bound without its centre value is shown like a value';
        $mr_bounds = $lib->html_to_text($t_val->value_list_bounds_only_ui()->list_most_relevant(
            $msg_ui, with_variance: true));
        $t->assert_text_contains($test_name, $mr_bounds, triple_names::SYSTEM_VARIANCE_LOW);
        $t->assert_text_not_contains($test_name, $mr_bounds, ' (0.88');

        $t->subheader($ts . 'columns');
        $col_html = $t_val->value_list_most_relevant_ui()->columns_by_phrase($msg_ui);
        $test_name = 'the columns are combined to one wrapping row';
        $t->assert_text_contains($test_name, $col_html, 'class="row');
        $test_name = 'each column gets the min width that lets four columns fit on the widest screen';
        $t->assert_text_contains($test_name, $col_html,
            'min-width: min(' . (int)round(def::FALLBACK_WIDE_SIDE_WIDTH / position_types::MAX_SIDE_COLUMNS) . 'px, 100%)');
        $test_name = 'the phrase used by most values heads the first column';
        $t->assert_text_contains($test_name, $col_html, styles::VALUE_GROUP_TITLE);
        $test_name = 'the column phrase is shown before its values';
        $t->assert_text_order($test_name, $col_html, word_names::ABB, word_names::PI);
        $test_name = 'never more columns than fit on the widest screen';
        $t->assert_true($test_name,
            substr_count($col_html, 'class="col"') <= position_types::MAX_SIDE_COLUMNS);
        $test_name = 'the columns of an empty value list render nothing';
        $t->assert($test_name, new value_list_ui()->columns_by_phrase($msg_ui), '');
        $test_name = 'without the variance the value columns leave out the bounds';
        $col_plain = $lib->html_to_text($t_val->value_list_variance_ui()->columns_by_phrase($msg_ui));
        $t->assert_text_not_contains($test_name, $col_plain, '0.88');
        $test_name = 'with the variance the value columns show the bounds behind their centre value';
        $col_variance = $lib->html_to_text($t_val->value_list_variance_ui()->columns_by_phrase(
            $msg_ui, with_variance: true));
        $t->assert_text_contains($test_name, $col_variance, ' (0.88 – 5.5)');

        $t->subheader($ts . 'table with related columns');
        // the row limit is checked below, so the column checks ask for every row; else the value
        // that shares no column phrase would be behind the limit and only reachable via the link
        $tbl_html = $t_val->value_list_most_relevant_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), [], false, true, null, value_list_ui::LIMIT_ALL);
        $test_name = 'the values are shown as a table';
        $t->assert_text_contains($test_name, $tbl_html, '<table');
        $test_name = 'the top left header cell is empty, because the row phrases differ per row';
        $t->assert_text_contains($test_name, $tbl_html, '<th></th>');
        $test_name = 'the phrase used by most values heads a column';
        $t->assert_text_contains($test_name, $tbl_html, word_names::INHABITANTS);
        $test_name = 'a second phrase used by several values heads a further column';
        $t->assert_text_contains($test_name, $tbl_html, word_names::ABB);
        $test_name = 'the value that shares no column phrase is still shown';
        $t->assert_text_contains($test_name, $tbl_html, word_names::PI);
        // one header cell per column phrase, plus the empty top left cell, the "Values" cell
        // of the values that share no column phrase and the "..." cell of the column menu
        $test_name = 'never more phrase columns than fit on the widest screen';
        $t->assert_true($test_name,
            substr_count($tbl_html, '<th') <= position_types::MAX_SIDE_COLUMNS + 3);
        $test_name = 'the header is shown before the first row';
        $t->assert_text_order($test_name, $tbl_html, '<th', '<td');

        // a table that is a grid of its columns leaves out the value that shares no column phrase
        // instead of adding a row and the "Values" column for it
        $tbl_grid = $t_val->value_list_most_relevant_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), [], false, true, null, value_list_ui::LIMIT_ALL, [], true);
        $test_name = 'a grid of the columns leaves out the value without a column phrase';
        $t->assert_text_not_contains($test_name, $tbl_grid, '>' . word_names::PI . '</a>');
        $test_name = '... and has no column for the values without a column phrase';
        $t->assert_text_not_contains($test_name, $tbl_grid,
            '<th>' . msg_id::FORM_SUB_TITLE_VALUES->text() . '</th>');

        // a page must not fill the screen, so with the configured limit the rows that do not fit
        // are reachable via the "... and n more" row instead of being shown
        $tbl_cut = $t_val->value_list_most_relevant_ui()->table_by_related_columns($msg_ui);
        $test_name = 'a table with more rows than the limit ends with a more row';
        $t->assert_text_contains($test_name, $tbl_cut, msg_id::MORE->text());
        $test_name = '... so the row behind the limit is not shown';
        $t->assert_text_not_contains($test_name, $tbl_cut, '>' . word_names::PI . '</a>');
        // the rest column exists because of the data and not because the reader asked for it, so
        // it is left out if its only value is in a row that the table does not show
        $test_name = '... and the column of the values without a column phrase stays away';
        $t->assert_text_not_contains($test_name, $tbl_cut,
            '<th>' . msg_id::FORM_SUB_TITLE_VALUES->text() . '</th>');

        // a value tagged "low" or "high" is a bound of the variance of the value with
        // the same phrases, so it is shown behind that centre value instead of in a row of its
        // own, and the qualifier "assumed" names no row either, so the problem keeps one row
        // (see the view-validation of solution_prio.json)
        $tbl_variance = $t_val->value_list_variance_ui()->table_by_related_columns($msg_ui);
        // the values are assumed, so the centre value is followed by the "a" mark, which the
        // bounds share with it and do not repeat (see sandbox_value::quality_mark)
        $centre_txt = '2.2' . sandbox_value_ui::QUALITY_MARK_ASSUMED;
        $test_name = 'the variance bounds are shown behind their centre value';
        $t->assert_text_contains($test_name, $lib->html_to_text($tbl_variance), $centre_txt . ' (0.88 – 5.5)');
        // the four loss values (centre, both bounds and the confidence) share one row; the gain
        // is carried by one value only, so it heads no column and names a row of its own, which
        // is the header row plus two rows
        $test_name = '... so the bounds and the qualifier name no row of their own';
        $t->assert($test_name, substr_count($tbl_variance, '<' . html_base::TR . '>'), 3);
        $test_name = '... and a value without a source is followed by the "-" mark';
        $t->assert_text_contains($test_name, $lib->html_to_text($tbl_variance), '35.2' . sandbox_value_ui::QUALITY_MARK_NO_SOURCE);
        $test_name = '... and a value without bounds is shown without brackets';
        $t->assert_text_not_contains($test_name, $lib->html_to_text($tbl_variance),
            '35.2' . sandbox_value_ui::QUALITY_MARK_NO_SOURCE . ' (');
        // a simple table shows the numbers only and the edit menu of the navbar links to the same
        // page with the variance switched on, which wins over the default of the caller
        $tbl_plain = $t_val->value_list_variance_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), [], false, true, null, null,
            [url_var::MASK => views::START_ID], false, value_list_ui::COLUMN_TIERS_ALL, false);
        $test_name = 'without the variance the centre value is shown alone';
        $t->assert_text_contains($test_name, $lib->html_to_text($tbl_plain), '2.2');
        $t->assert_text_not_contains($test_name, $lib->html_to_text($tbl_plain), $centre_txt . ' (');
        $test_name = '... and the edit menu links to the page with the variance';
        $variance_par = url_var::DISPLAY_LIST_VARIANCE . '=' . url_var::TRUE;
        $variance_menu = $t_val->value_list_variance_ui()->columns_menu_items([url_var::MASK => views::START_ID]);
        $t->assert_text_contains($test_name, $variance_menu, $variance_par);
        // negative: the table itself has no link to the variance, because its menu is in the navbar
        $test_name = '... but the table does not';
        $t->assert_text_not_contains($test_name, $tbl_plain, $variance_par);
        $tbl_url = $t_val->value_list_variance_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), [], false, true, null, null,
            [url_var::DISPLAY_LIST_VARIANCE => url_var::TRUE], false, value_list_ui::COLUMN_TIERS_ALL, false);
        $test_name = 'the url switches the variance on although the caller has switched it off';
        $t->assert_text_contains($test_name, $lib->html_to_text($tbl_url), $centre_txt . ' (0.88 – 5.5)');
        $test_name = 'the estimate qualifier of a value is the tooltip of its cell';
        $t->assert_text_contains($test_name, $tbl_variance, 'title="' . word_names::ASSUMED . ', ');
        // a value tagged "confidence" says how sure the value with the same subject is, so it is
        // the tooltip of that value and no value or row of its own
        $test_name = 'the confidence of a value is the tooltip of its cell';
        $t->assert_text_contains($test_name, $tbl_variance, word_names::CONFIDENCE . ' ');
        $test_name = '... and not a value of the cell';
        $t->assert_text_not_contains($test_name, $lib->html_to_text($tbl_variance), '5.5), ');
        // the confidence is a share, so its unit differs from the unit of the loss, but it still
        // follows the loss instead of opening a column of its own unit
        $unit_sep = ' ' . msg_id::VALUE_TBL_UNIT->text() . ' ';
        $test_name = '... nor a column of its own unit';
        $t->assert($test_name, substr_count(
            $lib->html_to_text($lib->str_left_of($tbl_variance, '</tr>')), word_names::LOSS . $unit_sep), 1);
        // each number of a cell has its own tooltip, so the source of a value is the title of the link to its number
        $test_name = 'the link of the number shows the source and below it the url of the source';
        $src_lst = $t_val->value_list_variance_ui();
        foreach ($src_lst->lst() as $val) {
            $val->src = new source_ui($t_src->source_reserved()->api_json());
        }
        $tbl_src = $src_lst->table_by_related_columns($msg_ui);
        $src_tip = htmlspecialchars(sources::SIB . "\n" . sources::SIB_URL, ENT_QUOTES);
        $link_src_title = '/<' . html_base::A . ' [^>]*title="' . preg_quote($src_tip, '/') . '"/';
        $t->assert_true($test_name, preg_match($link_src_title, $tbl_src) == 1);
        // negative: the cell title keeps only the qualifiers and does not repeat the source
        $test_name = '... and the cell title does not repeat the source';
        $qualifier_start = preg_quote('title="' . word_names::ASSUMED . ', ' . word_names::CONFIDENCE . ' ', '/');
        $cell_src_title = '/' . $qualifier_start . '[^"]*' . preg_quote(htmlspecialchars(sources::SIB, ENT_QUOTES), '/') . '/';
        $t->assert_false($test_name, preg_match($cell_src_title, $tbl_src) == 1);

        // a confidence value often names less than the value it qualifies, e.g. the confidence of
        // the loss of a problem qualifies the loss of the solution of that problem, which names
        // the solution too; the confidence follows that value as well, because otherwise its
        // share opens a second column of the same phrase that shows no number
        // the solution is a column of its own here, so that the value and its confidence share a
        // row although only the value names the solution (see solution_prio.json)
        $wider_lst = $t_phr->list_global_problems_ui();
        $tbl_wider = $t_val->value_list_confidence_wider_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $wider_lst->column_ids(), false, true, $wider_lst);
        $hdr_wider = $lib->html_to_text($lib->str_left_of($tbl_wider, '</tr>'));
        $test_name = 'a confidence that names less than its value opens no column of its own';
        $t->assert($test_name, substr_count($hdr_wider, word_names::LOSS . $unit_sep), 1);
        $test_name = '... and is the tooltip of the value it qualifies';
        $t->assert_text_contains($test_name, $tbl_wider, word_names::CONFIDENCE . ' ');
        // negative: the confidence is no value and no row of its own, so the table has the header
        // row and the one row of the problem
        $test_name = '... and no value of the cell';
        $t->assert($test_name, substr_count($tbl_wider, '<' . html_base::TR . '>'), 2);

        // several confidence values that qualify no value are not compared with each other
        $tbl_unmatched = $t_val->value_list_confidence_unmatched_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $wider_lst->column_ids(), false, true, $wider_lst);
        $hdr_unmatched = $lib->html_to_text($lib->str_left_of($tbl_unmatched, '</tr>'));
        $test_name = 'two confidence values that qualify no value keep the column of the value';
        $t->assert_text_contains($test_name, $hdr_unmatched, word_names::LOSS . $unit_sep);
        // negative: they share the column of their unit and do not open one each
        $test_name = '... and do not open a column each';
        $t->assert($test_name, substr_count($hdr_unmatched, word_names::LOSS . $unit_sep) <= 2, true);

        // a column shows one measure, so a phrase with values in two units gets one column per
        // unit, the unit of the most relevant value first, and no value is lost; the "loss"
        // column is defined here, because the two values differ in their unit only, so without
        // the definition "loss" is a phrase that every value carries and heads no column
        $loss_lst = $t_phr->list_columns_loss_ui();
        $tbl_units = $t_val->value_list_two_units_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst);
        $hdr_units = $lib->html_to_text($lib->str_left_of($tbl_units, '</tr>'));
        $test_name = 'a phrase with values in two units gets one column per unit';
        $t->assert($test_name, substr_count($hdr_units, word_names::LOSS . $unit_sep), 2);
        $test_name = '... the unit of the most relevant value first';
        $t->assert_text_order($test_name, $hdr_units, word_names::EUR, word_names::HTP);
        $test_name = '... and a cell holds the values of its unit only';
        $t->assert_text_not_contains($test_name, $lib->html_to_text($tbl_units), '2.2, ');

        // only the table of the major tier alone keeps one number per column, so the second
        // unit is shown as soon as the main columns are shown too
        $tbl_unit_major = $t_val->value_list_two_units_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst,
            null, [], false, value_list_ui::COLUMN_TIERS_EX_MAIN);
        $hdr_unit_major = $lib->html_to_text($lib->str_left_of($tbl_unit_major, '</tr>'));
        $test_name = 'the major columns show one unit per column';
        $t->assert($test_name, substr_count($hdr_unit_major, word_names::LOSS . $unit_sep), 1);
        // the unit of most values leads, so the start page shows the potential loss in trillion
        // EUR of every problem and not the one bigger potential loss in HTP of a single problem
        $tbl_unit_most = $t_val->value_list_unit_majority_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst,
            null, [], false, value_list_ui::COLUMN_TIERS_EX_MAIN);
        $hdr_unit_most = $lib->html_to_text($lib->str_left_of($tbl_unit_most, '</tr>'));
        $test_name = 'the major column shows the unit of most values';
        $t->assert_text_contains($test_name, $hdr_unit_most, word_names::EUR);
        // negative: the unit of the single bigger number is left to the full table
        $test_name = '... and not the unit of the single biggest number';
        $t->assert_text_not_contains($test_name, $hdr_unit_most, word_names::HTP);
        // with the minor columns a further unit is shown only if it has a number in every row,
        // so the potential loss in HTP of global warming alone is left to the full table
        $tbl_unit_part = $t_val->value_list_unit_majority_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst,
            null, [], false, value_list_ui::COLUMN_TIERS_EX_MARGINAL);
        $hdr_unit_part = $lib->html_to_text($lib->str_left_of($tbl_unit_part, '</tr>'));
        $test_name = 'the minor columns leave out a unit that only some rows have';
        $t->assert_text_not_contains($test_name, $hdr_unit_part, word_names::HTP);
        // negative: the full table shows every unit
        $tbl_unit_all = $t_val->value_list_unit_majority_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst);
        $hdr_unit_all = $lib->html_to_text($lib->str_left_of($tbl_unit_all, '</tr>'));
        $test_name = '... but the full table shows it';
        $t->assert_text_contains($test_name, $hdr_unit_all, word_names::HTP);
        $tbl_unit_minor = $t_val->value_list_two_units_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst,
            null, [], false, value_list_ui::COLUMN_TIERS_EX_MARGINAL);
        $hdr_unit_minor = $lib->html_to_text($lib->str_left_of($tbl_unit_minor, '</tr>'));
        $test_name = '... and with the minor columns every unit is shown';
        $t->assert($test_name, substr_count($hdr_unit_minor, word_names::LOSS . $unit_sep), 2);
        $test_name = '... as a minor column, which is hidden below a wide screen';
        $t->assert_text_contains($test_name, $tbl_unit_minor, '<th class="' . styles::COL_MINOR . '">');
        // negative: a further unit is a minor column and a table shows only the columns of its
        // tiers, so the main columns keep one unit per column, e.g. the start page with the
        // reason columns shows the loss in trillion EUR only and not also in percent
        $tbl_unit_main = $t_val->value_list_two_units_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst,
            null, [], false, value_list_ui::COLUMN_TIERS_EX_MINOR);
        $hdr_unit_main = $lib->html_to_text($lib->str_left_of($tbl_unit_main, '</tr>'));
        $test_name = 'the main columns show no minor column';
        $t->assert($test_name, substr_count($hdr_unit_main, word_names::LOSS . $unit_sep), 1);

        // a column defined per unit shows the unit of the higher tier first, even if another unit
        // has more values, e.g. the start page shows the potential gain in trillion EUR, which
        // has the unit of the loss, and not the gain in billion HTP
        $gain_lst = $t_phr->list_columns_gain_units_ui();
        $tbl_gain_major = $t_val->value_list_gain_units_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $gain_lst->column_ids(), false, true, $gain_lst,
            null, [], false, value_list_ui::COLUMN_TIERS_EX_MAIN);
        $hdr_gain_major = $lib->html_to_text($lib->str_left_of($tbl_gain_major, '</tr>'));
        $test_name = 'the major column shows the unit that its definition names';
        $t->assert_text_contains($test_name, $hdr_gain_major, word_names::EUR);
        $test_name = '... and not the unit of the most values, which is a minor column';
        $t->assert_text_not_contains($test_name, $hdr_gain_major, word_names::HTP);
        // negative: without a definition per unit the unit of the most values fills the column
        $any_lst = $t_phr->list_columns_potential_gain_ui();
        $tbl_gain_any = $t_val->value_list_gain_units_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $any_lst->column_ids(), false, true, $any_lst,
            null, [], false, value_list_ui::COLUMN_TIERS_EX_MAIN);
        $hdr_gain_any = $lib->html_to_text($lib->str_left_of($tbl_gain_any, '</tr>'));
        $test_name = 'without a unit definition the major column shows the unit of the most values';
        $t->assert_text_contains($test_name, $hdr_gain_any, word_names::HTP);

        $this->table_own_columns_tests($t);
        $this->table_design_tests($t);
        $this->table_bar_tests($t);
        $this->table_csv_tests($t);
        $this->table_language_tests($t);

        // a unit can be a triple, e.g. "gram per kWh", which the import types "measure unit" like
        // its words (see pv_switzerland_co2.json), so the header puts it behind the "in" too
        $tbl_unit_trp = $t_val->value_list_unit_triple_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst);
        $hdr_unit_trp = $lib->html_to_text($lib->str_left_of($tbl_unit_trp, '</tr>'));
        $test_name = 'a unit triple typed measure is shown behind the "in" of the column header';
        $t->assert_text_contains($test_name, $hdr_unit_trp,
            word_names::LOSS . $unit_sep . triple_names::GRAM_PER_KWH);
        // negative: the unit triple heads no column of its own and does not name a row
        $test_name = '... and heads no column of its own';
        $t->assert($test_name, substr_count($hdr_unit_trp, triple_names::GRAM_PER_KWH), 1);

        // a phrase typed "measure non unit" names what is measured e.g. "GDP" of a loss stated as
        // a share of the GDP; it describes the number like a unit, so the header names it behind
        // the unit and the table has no row or column for it, although it is no number type
        $tbl_non_unit = $t_val->value_list_measure_non_unit_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst);
        $hdr_non_unit = $lib->html_to_text($lib->str_left_of($tbl_non_unit, '</tr>'));
        $test_name = 'what is measured is named behind the unit of the column header';
        $t->assert_text_contains($test_name, $hdr_non_unit,
            word_names::LOSS . $unit_sep . words::PCT . ' ' . word_names::GDP);
        $test_name = '... and heads no column of its own';
        $t->assert($test_name, substr_count($hdr_non_unit, word_names::GDP), 1);
        // negative: the problems name the rows, so the table has the header row and one row
        // per problem and no row for the GDP
        $test_name = '... nor a row of its own';
        $t->assert($test_name, substr_count($tbl_non_unit, '<' . html_base::TR . '>'), 3);

        // a defined column can be a triple that no value carries but whose two parts the values
        // carry, e.g. "potential loss" for the values with "potential" and "loss"; it takes those
        // values before the column of one of its parts, because it names more of their phrases
        $rel_lst = $t_phr->list_columns_potential_loss_ui();
        $tbl_parts = $t_val->value_list_variance_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $rel_lst->column_ids(), false, true, $rel_lst);
        $hdr_parts = $lib->html_to_text($lib->str_left_of($tbl_parts, '</tr>'));
        $test_name = 'a column of two phrases takes the values that carry both';
        $t->assert_text_contains($test_name, $hdr_parts,
            word_names::POTENTIAL . ' ' . word_names::LOSS . $unit_sep);
        $test_name = '... and the column of one of the two phrases stays away';
        $t->assert($test_name, substr_count($hdr_parts, word_names::LOSS . $unit_sep), 1);
        // negative: without the column of the two phrases the values stay in the column of the
        // one phrase they carry
        $rel_lst = $t_phr->list_columns_loss_ui();
        $tbl_one = $t_val->value_list_variance_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $rel_lst->column_ids(), false, true, $rel_lst);
        $hdr_one = $lib->html_to_text($lib->str_left_of($tbl_one, '</tr>'));
        $test_name = 'without the column of two phrases the column of the one phrase is used';
        $t->assert_text_contains($test_name, $hdr_one, word_names::LOSS . $unit_sep);
        $t->assert_text_not_contains($test_name, $hdr_one, word_names::POTENTIAL . ' ' . word_names::LOSS);

        // every defined column is shown, because the tiers hide the columns per screen size, so
        // the number of columns that fit on the widest screen limits only the columns that the
        // data suggests; the defined columns give one column header each plus the row name header,
        // because the column menu is in the edit menu of the navbar
        $rel_lst = $t_phr->list_columns_ordered_ui();
        $tbl_def = $t_val->value_list_defined_columns_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $rel_lst->column_ids(), false, true, $rel_lst);
        $test_name = 'every defined column is shown even above the number that fit on the widest screen';
        $th_count = substr_count($tbl_def, '<th');
        $th_expected = count($rel_lst->column_ids()) + 1;
        $t->assert($test_name, $th_count, $th_expected);

        // the tier of a defined column says on which screens it is shown: a minor column carries
        // the class that hides it below a wide screen, a major column has no class and is shown
        // on every screen; "cost" is a minor and "loss" a major column
        $test_name = 'a minor column is hidden below a wide screen';
        $t->assert_text_contains($test_name, $tbl_def, '<th class="' . styles::COL_MINOR . '">');
        $test_name = 'a major column is shown on every screen';
        $t->assert_text_not_contains($test_name, $tbl_one, styles::COL_MINOR);
        // negative: a column that the data suggests has no tier and therefore no class
        $test_name = 'a column without a definition is shown on every screen';
        $t->assert_text_not_contains($test_name, $tbl_html, styles::COL_MINOR);

        // a simple table shows the major columns only, so the minor column "cost" is left to the
        // full table; the columns are selected in the edit menu of the navbar, so no header cell
        // is the "..." menu
        $tbl_major = $t_val->value_list_defined_columns_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $rel_lst->column_ids(), false, true, $rel_lst,
            null, [], false, value_list_ui::COLUMN_TIERS_EX_MAIN);
        $hdr_major = $lib->html_to_text($lib->str_left_of($tbl_major, '</tr>'));
        $hdr_def = $lib->html_to_text($lib->str_left_of($tbl_def, '</tr>'));
        $test_name = 'a simple table leaves out the minor column';
        $t->assert_text_not_contains($test_name, $hdr_major, word_names::COST);
        $test_name = '... but keeps the major columns';
        $t->assert_text_contains($test_name, $hdr_major, word_names::LOSS);
        // negative: the menu to show more columns is in the navbar, not in the header
        $test_name = '... and has no "..." header';
        $dots = msg_id::THREE_POINTS->text();
        $t->assert_text_not_contains($test_name, $hdr_major, $dots);
        $test_name = 'the full table shows the minor column';
        $t->assert_text_contains($test_name, $hdr_def, word_names::COST);
        // negative: the way back to fewer columns is the edit menu of the navbar
        $test_name = '... and has no "..." header either';
        $t->assert_text_not_contains($test_name, $hdr_def, $dots);

        // the reason of a problem is a phrase column like the solution and the loss that the
        // reason causes a value column of its own: its value carries the problem, the word
        // "reason", the reason and the potential loss, so the defined column "potential loss of
        // reason" takes it before the "potential loss" column of the problem (see
        // value_list::column_parts); both are main columns, so the table with the main tier
        // shows them and the simple table of the major columns leaves them out
        // every value carries "potential", so the table header names it once and the column
        // of the problem is headed "loss" like in the ranking without a reason (see column_head)
        $tbl_reason = $t_val->value_list_solution_prio_reason_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst,
            value_list_ui::LIMIT_ALL, [], false, value_list_ui::COLUMN_TIERS_EX_MINOR);
        $hdr_reason = $lib->html_to_text($lib->str_left_of($tbl_reason, '</tr>'));
        $test_name = 'the reason column names the reason of the problem';
        $t->assert_text_contains($test_name, $tbl_reason, '>' . triple_names::CLIMATE_GAS_EMISSIONS . '</a>');
        $test_name = 'the loss of the reason has a column of its own behind the reason column';
        $t->assert_text_order($test_name, $hdr_reason, word_names::REASON, triple_names::POTENTIAL_LOSS_OF_REASON . $unit_sep);
        $test_name = '... and both stand left of the solution column';
        $t->assert_text_order($test_name, $hdr_reason, triple_names::POTENTIAL_LOSS_OF_REASON . $unit_sep, word_names::SOLUTION);
        $test_name = '... and the loss of the problem keeps its column';
        $t->assert($test_name, substr_count($hdr_reason, word_names::LOSS . $unit_sep), 1);
        $test_name = '... so the cell of the problem shows its loss alone';
        $t->assert_text_not_contains($test_name, $lib->html_to_text($tbl_reason),
            '31.5' . sandbox_value_ui::QUALITY_MARK_NO_SOURCE . ', ');
        $test_name = 'a main column is hidden on a small screen';
        $t->assert_text_contains($test_name, $tbl_reason, '<th class="' . styles::COL_MAIN . '">');
        $tbl_reason_major = $t_val->value_list_solution_prio_reason_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst,
            value_list_ui::LIMIT_ALL, [], false, value_list_ui::COLUMN_TIERS_EX_MAIN);
        $test_name = 'the simple table leaves out the reason and its loss';
        $t->assert_text_not_contains($test_name,
            $lib->html_to_text($lib->str_left_of($tbl_reason_major, '</tr>')), word_names::REASON);
        // negative: without a value that names a reason the loss of the reason has no column,
        // while the reason column is defined and therefore shown although it is empty
        $tbl_no_reason = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst,
            value_list_ui::LIMIT_ALL, [], false, value_list_ui::COLUMN_TIERS_EX_MINOR);
        $hdr_no_reason = $lib->html_to_text($lib->str_left_of($tbl_no_reason, '</tr>'));
        $test_name = 'without a reason value the loss of the reason has no column';
        $t->assert_text_not_contains($test_name, $hdr_no_reason, triple_names::POTENTIAL_LOSS_OF_REASON);
        $test_name = '... but the defined reason column is shown';
        $t->assert_text_contains($test_name, $hdr_no_reason, word_names::REASON);

        // a problem with two solutions shows the solution of its biggest gain, followed by
        // ", ..." that links to the page of the problem, where all its solutions are listed
        $start_url = [url_var::MASK => views::START_ID];
        $tbl_two = $t_val->value_list_solution_prio_two_solutions_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst,
            value_list_ui::LIMIT_ALL, $start_url);
        $more_tip = msg_id::TABLE_MORE_PHRASES_TIP->text();
        $test_name = 'a problem with two solutions shows the first solution with ", ..."';
        $t->assert_text_contains($test_name, $tbl_two, '>' . triple_names::REDUCE_EMISSIONS . '</a>, <a ');
        $test_name = '... once, because only global warming has two solutions';
        $t->assert($test_name, substr_count($tbl_two, $more_tip), 1);
        // the gain cell shows the gain of the solution shown, not also the gain of the second
        // solution, which a reader would take for a gain of the solution shown
        $test_name = '... and the gain of the solution shown';
        $txt_two = $lib->html_to_text($tbl_two);
        $t->assert_text_contains($test_name, $txt_two, '35.2' . sandbox_value_ui::QUALITY_MARK_NO_SOURCE);
        // negative: the gain of the second solution is left to the page of the problem
        $test_name = '... without the gain of the second solution in the same cell';
        $t->assert_text_not_contains($test_name, $txt_two, '35.2' . sandbox_value_ui::QUALITY_MARK_NO_SOURCE . ', ');
        // the solution with the biggest gain is shown, whatever the order of the values, e.g. a
        // second solution of global warming with a gain of 50 instead of 35.2
        $tbl_big = $t_val->value_list_solution_prio_bigger_second_solution_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst,
            value_list_ui::LIMIT_ALL, $start_url);
        $test_name = 'the solution with the biggest gain is shown with ", ..."';
        $t->assert_text_contains($test_name, $tbl_big, '>' . triple_names::BASIC_INCOME . '</a>, <a ');
        $txt_big = $lib->html_to_text($tbl_big);
        $test_name = '... with its gain';
        $t->assert_text_contains($test_name, $txt_big, '50' . sandbox_value_ui::QUALITY_MARK_NO_SOURCE);
        // negative: the smaller gain of the other solution is no number of the row any more
        $test_name = '... and not the smaller gain of the other solution';
        $t->assert_text_not_contains($test_name, $txt_big, '35.2' . sandbox_value_ui::QUALITY_MARK_NO_SOURCE);
        $test_name = '... which links to the page of the problem';
        $t->assert_text_contains($test_name, $tbl_two,
            url_var::MASK . '=' . views::TRIPLE_ID . '&amp;' . url_var::ID . '=' . triple_names::GLOBAL_WARMING_ID);
        // negative: with one solution per problem no cell has ", ..."
        $test_name = 'a problem with one solution shows no ", ..."';
        $tbl_one_each = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst,
            value_list_ui::LIMIT_ALL, $start_url);
        $t->assert_text_not_contains($test_name, $tbl_one_each, $more_tip);

        // a problem with two reasons shows the reason with the biggest loss, and if the triple
        // "global warming reason" names the table of the reasons, ", ..." links to its table page
        $test_name = 'a problem with two reasons shows the reason with the biggest loss with ", ..."';
        $gw_reasons = $t_phr->list_global_warming_reasons_ui();
        $tbl_reasons = $t_val->value_list_solution_prio_reasons_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_reasons->column_ids(), false, true, $gw_reasons,
            value_list_ui::LIMIT_ALL, $start_url);
        $t->assert_text_contains($test_name, $tbl_reasons, '>' . triple_names::CLIMATE_GAS_EMISSIONS . '</a>, <a ');
        $test_name = '... which links to the table page of the triple "global warming reason"';
        $t->assert_text_contains($test_name, $tbl_reasons,
            url_var::MASK . '=' . views::TABLE_ID . '&amp;' . url_var::ID . '=-' . triple_names::GLOBAL_WARMING_REASON_ID);
        // negative: the table is a phrase page, so the id of the triple would open the word with that id
        $test_name = '... by the phrase id and not by the triple id';
        $t->assert_text_not_contains($test_name, $tbl_reasons,
            url_var::ID . '=' . triple_names::GLOBAL_WARMING_REASON_ID);
        // negative: without the triple that names the table of the reasons ", ..." links to the
        // page of the problem like for two solutions
        $test_name = 'without "global warming reason" the ", ..." of the reason links to the page of the problem';
        $two_reasons = $t_phr->list_global_problems_two_reasons_ui();
        $tbl_no_lst = $t_val->value_list_solution_prio_reasons_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $two_reasons->column_ids(), false, true, $two_reasons,
            value_list_ui::LIMIT_ALL, $start_url);
        $t->assert_text_contains($test_name, $tbl_no_lst,
            url_var::MASK . '=' . views::TRIPLE_ID . '&amp;' . url_var::ID . '=' . triple_names::GLOBAL_WARMING_ID);
        $test_name = '... and not to a table page';
        $t->assert_text_not_contains($test_name, $tbl_no_lst, url_var::MASK . '=' . views::TABLE_ID . '&amp;');
        // "global warming solution" links a second solution, whose gain is no number of the row,
        // so the solution cell shows ", ..." with the link to the table page of the solutions
        $test_name = 'a problem with a second linked solution shows ", ..." behind its solution';
        $gw_solutions = $t_phr->list_global_warming_solutions_ui();
        $tbl_sol = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_solutions->column_ids(), false, true, $gw_solutions,
            value_list_ui::LIMIT_ALL, $start_url);
        $t->assert_text_contains($test_name, $tbl_sol, '>' . triple_names::REDUCE_EMISSIONS . '</a>, <a ');
        $test_name = '... which links to the table page of the triple "global warming solution"';
        $t->assert_text_contains($test_name, $tbl_sol,
            url_var::MASK . '=' . views::TABLE_ID . '&amp;' . url_var::ID . '=-' . triple_names::GLOBAL_WARMING_SOLUTION_ID);
        // negative: if the triple links only the solution shown, the table names no other one
        $test_name = 'a list triple with only the solution shown adds no ", ..."';
        $gw_one_sol = $t_phr->list_global_warming_one_solution_ui();
        $tbl_one_sol = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_one_sol->column_ids(), false, true, $gw_one_sol,
            value_list_ui::LIMIT_ALL, $start_url);
        $t->assert_text_not_contains($test_name, $tbl_one_sol, $more_tip);
        // like the problems of problem_main_reasons.json, a row with the loss of its main reason
        // only shows ", ..." if the triple "<problem> reason" links more reasons, which the table
        // page lists once they have a loss
        $test_name = 'a problem with one reason value but more linked reasons shows ", ..." behind its reason';
        $tbl_one_rsn = $t_val->value_list_solution_prio_reason_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_reasons->column_ids(), false, true, $gw_reasons,
            value_list_ui::LIMIT_ALL, $start_url);
        $t->assert_text_contains($test_name, $tbl_one_rsn, '>' . triple_names::CLIMATE_GAS_EMISSIONS . '</a>, <a ');
        // negative: if the triple links only the reason shown, e.g. like proprietary software
        // without a list of its reasons, the reason cell has no ", ..."
        $test_name = 'a list triple with only the reason shown adds no ", ..."';
        $gw_one_rsn = $t_phr->list_global_warming_one_reason_ui();
        $tbl_one_lst = $t_val->value_list_solution_prio_reason_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_one_rsn->column_ids(), false, true, $gw_one_rsn,
            value_list_ui::LIMIT_ALL, $start_url);
        $t->assert_text_not_contains($test_name, $tbl_one_lst, $more_tip);
        // a value that names a reason and a solution is the gain of the solution of the reason,
        // which the reasons page shows, so the row keeps the solution of the problem although
        // the gain of the solution of the reason is bigger
        $test_name = 'the solution of a reason adds no ", ..." to the solution of the problem';
        $tbl_rsn_sol = $t_val->value_list_solution_prio_reason_solution_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_reasons->column_ids(), false, true, $gw_reasons,
            value_list_ui::LIMIT_ALL, $start_url);
        $t->assert($test_name, substr_count($tbl_rsn_sol, $more_tip), 1);
        // negative: the gain of the solution of the reason is no number of the problem row
        $test_name = '... and its gain is not shown on the start page';
        $t->assert_text_not_contains($test_name, $lib->html_to_text($tbl_rsn_sol),
            '50' . sandbox_value_ui::QUALITY_MARK_NO_SOURCE);

        // the "..." is the more relevant link, but small, so the solution in front of it opens
        // the table page of "global warming solution" as well
        $test_name = 'the solution in front of ", ..." links to the same table page as the "..."';
        $sol_lst_url = url_var::MASK . '=' . views::TABLE_ID . '&amp;' . url_var::ID . '=-'
            . triple_names::GLOBAL_WARMING_SOLUTION_ID;
        $sol_lst_links = substr_count($tbl_sol, $sol_lst_url);
        $t->assert($test_name, $sol_lst_links, 2);
        // negative: without ", ..." the solution opens its own page
        $test_name = 'a solution without ", ..." links to its own page';
        $t->assert_text_contains($test_name, $tbl_one_sol,
            url_var::MASK . '=' . views::TRIPLE_ID . '&amp;' . url_var::ID . '=' . triple_names::REDUCE_EMISSIONS_ID);
        $test_name = '... and not to the table page of the solutions';
        $t->assert_text_not_contains($test_name, $tbl_one_sol, url_var::MASK . '=' . views::TABLE_ID . '&amp;');

        // a calculator that refines only the problem explains every number of its row, so the row
        // name, the loss and the gain of global warming open it
        $gw_calc = $t_phr->list_global_warming_calculator_ui();
        $tbl_calc = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_calc->column_ids(), false, true, $gw_calc,
            value_list_ui::LIMIT_ALL, $start_url);
        $calc_url = url_var::MASK . '=' . views::CALCULATOR_ID . '&amp;' . url_var::ID . '=-'
            . triple_names::GLOBAL_CLIMATE_CHANGE_COST_ID;
        $test_name = 'a problem with a calculator opens it from its name, its loss and its gain';
        $calc_links = substr_count($tbl_calc, $calc_url);
        $t->assert($test_name, $calc_links, 3);
        $test_name = '... with the quality mark inside the link of the number';
        $t->assert_text_contains($test_name, $tbl_calc, '31.5<' . html_names::SUP . '>');
        $test_name = '... instead of the page of the problem';
        $t->assert_text_not_contains($test_name, $tbl_calc,
            url_var::MASK . '=' . views::TRIPLE_ID . '&amp;' . url_var::ID . '=' . triple_names::GLOBAL_WARMING_ID);
        // negative: a problem that no calculator refines keeps the link to its own page
        $test_name = 'a problem without a calculator keeps the link to its page';
        $t->assert_text_contains($test_name, $tbl_calc,
            url_var::MASK . '=' . views::WORD_ID . '&amp;' . url_var::ID . '=' . word_names::POPULISM_ID);
        $test_name = 'without a refining calculator no row opens a calculator';
        $t->assert_text_not_contains($test_name, $tbl_one_each, url_var::MASK . '=' . views::CALCULATOR_ID . '&amp;');
        $test_name = '... and the quality mark stays behind the link of the number';
        $t->assert_text_contains($test_name, $tbl_one_each, '31.5</' . html_base::A . '><' . html_names::SUP . '>');
        $test_name = 'a refining phrase without the calculator view opens no calculator';
        $gw_no_calc = $t_phr->list_global_warming_calculator_ui(0);
        $tbl_no_calc = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_no_calc->column_ids(), false, true, $gw_no_calc,
            value_list_ui::LIMIT_ALL, $start_url);
        $t->assert_text_not_contains($test_name, $tbl_no_calc, url_var::MASK . '=' . views::CALCULATOR_ID . '&amp;');
        // a phrase with a simple calculator has it as its default view, so the same links open the simple page
        $test_name = 'a problem with a simple calculator opens it from its name, its loss and its gain';
        $gw_simple = $t_phr->list_global_warming_calculator_ui(views::SIMPLE_CALCULATOR_ID);
        $tbl_simple = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_simple->column_ids(), false, true, $gw_simple,
            value_list_ui::LIMIT_ALL, $start_url);
        $simple_links = substr_count($tbl_simple, url_var::MASK . '=' . views::SIMPLE_CALCULATOR_ID . '&amp;'
            . url_var::ID . '=-' . triple_names::GLOBAL_CLIMATE_CHANGE_COST_ID);
        $t->assert($test_name, $simple_links, 3);
        $test_name = '... and not the full calculator';
        $t->assert_text_not_contains($test_name, $tbl_simple, $calc_url);

        // like climate_change_costs.json each calculator refines the problem and the measure of its
        // number, so each number opens its own calculator and the row name the one of its first number
        $test_name = 'the loss and the row name open the loss calculator';
        $gw_loss_gain = $t_phr->list_global_warming_loss_calculator_ui(true);
        $tbl_loss_gain = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_loss_gain->column_ids(), false, true, $gw_loss_gain,
            value_list_ui::LIMIT_ALL, $start_url);
        $loss_gain_links = substr_count($tbl_loss_gain, $calc_url);
        $t->assert($test_name, $loss_gain_links, 2);
        $test_name = 'the gain opens the gain calculator';
        $gain_calc_url = url_var::MASK . '=' . views::CALCULATOR_ID . '&amp;' . url_var::ID . '=-'
            . triple_names::CBAM_GAIN_CALCULATOR_ID;
        $gain_links = substr_count($tbl_loss_gain, $gain_calc_url);
        $t->assert($test_name, $gain_links, 1);
        $test_name = '... with the quality mark inside the link of the gain';
        $t->assert_text_contains($test_name, $tbl_loss_gain, '35.2<' . html_names::SUP . '>');
        // negative: a calculator that refines the problem and the loss does not open from the gain
        $test_name = 'a loss calculator opens from the loss and the row name only';
        $gw_loss = $t_phr->list_global_warming_loss_calculator_ui();
        $tbl_loss = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_loss->column_ids(), false, true, $gw_loss,
            value_list_ui::LIMIT_ALL, $start_url);
        $loss_links = substr_count($tbl_loss, $calc_url);
        $t->assert($test_name, $loss_links, 2);
        $test_name = '... so the gain keeps the link to its value with the quality mark behind it';
        $t->assert_text_contains($test_name, $tbl_loss, '35.2</' . html_base::A . '><' . html_names::SUP . '>');
        // the calculator that refines the most phrases of a number wins, so the gain opens the gain
        // calculator, although the calculator that refines only the problem matches it too
        $test_name = 'the gain opens the calculator that refines more of its phrases';
        $gw_most = $t_phr->list_global_warming_calculator_ui(views::CALCULATOR_ID, true);
        $tbl_most = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $gw_most->column_ids(), false, true, $gw_most,
            value_list_ui::LIMIT_ALL, $start_url);
        $most_gain_links = substr_count($tbl_most, $gain_calc_url);
        $t->assert($test_name, $most_gain_links, 1);
        $test_name = '... and the loss and the row name the calculator of the problem';
        $most_problem_links = substr_count($tbl_most, $calc_url);
        $t->assert($test_name, $most_problem_links, 2);

        // the edit menu of the navbar selects the columns of the table, so it offers every column
        // tier and each of them once with and once without the variance
        $page_url = [url_var::MASK => views::START_ID];
        $tbl_page = $t_val->value_list_defined_columns_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $rel_lst->column_ids(), false, true, $rel_lst,
            null, $page_url, false, value_list_ui::COLUMN_TIERS_EX_MAIN);
        // negative: the table itself has no "..." menu any more
        $test_name = 'the table has no column menu, because the edit menu of the navbar offers it';
        $t->assert_text_not_contains($test_name, $tbl_page, '<' . html_base::DETAILS);
        $tbl_menu = $t_val->value_list_defined_columns_ui()->columns_menu_items($page_url);
        $test_name = 'the column entries of the edit menu need no javascript';
        $t->assert_text_not_contains($test_name, $tbl_menu, '<script');
        foreach (value_list_ui::COLUMN_TIER_NAMES as $tiers => $msg_tier) {
            $test_name = 'the column menu offers ' . $msg_tier->text();
            $t->assert_text_contains($test_name, $lib->html_to_text($tbl_menu), $msg_tier->text());
            // the entry of one tier without and the entry with the variance of each number
            $t->assert_text_contains($test_name, $tbl_menu,
                url_var::DISPLAY_LIST_COLUMNS . '=' . $tiers . '&amp;'
                . url_var::DISPLAY_LIST_VARIANCE . '=' . url_var::FALSE);
            $t->assert_text_contains($test_name, $tbl_menu,
                url_var::DISPLAY_LIST_COLUMNS . '=' . $tiers . '&amp;'
                . url_var::DISPLAY_LIST_VARIANCE . '=' . url_var::TRUE);
        }
        $test_name = '... and names the entry with the variance';
        $t->assert_text_contains($test_name, $lib->html_to_text($tbl_menu),
            msg_id::TABLE_COLUMNS_ALL->text() . ' ' . msg_id::TABLE_COLUMNS_WITH_VARIANCE->text());
        // the menu selects the columns and the form of the table, each below its own sub header
        $test_name = 'the column entries are below the sub header columns and values';
        $t->assert_text_order($test_name, $tbl_menu,
            'class="' . styles::MENU_HEADER . '">' . msg_id::TABLE_MENU_COLUMNS->text(),
            msg_id::TABLE_COLUMNS_MAJOR->text());
        $test_name = 'the form entries are below the sub header as';
        $t->assert_text_order($test_name, $tbl_menu,
            'class="' . styles::MENU_HEADER . '">' . msg_id::TABLE_MENU_AS->text(),
            msg_id::TABLE_AS_TABLE_CHART->text());
        // the tooltip of a column entry says what it shows and names the columns of the table
        $test_name = 'the tooltip of the major entry says that it shows only the major columns';
        $t->assert_text_contains($test_name, $tbl_menu, msg_id::TABLE_COLUMNS_MAJOR_TIP->text());
        $test_name = '... and the one with the variance that it adds the variance';
        $t->assert_text_contains($test_name, $tbl_menu, msg_id::TABLE_COLUMNS_MAJOR_VARIANCE_TIP->text());
        // negative: without the column names of a table the tooltip names no columns
        $names_tip = $lib->msg_var_replace(msg_id::TABLE_COLUMNS_NAMES_TIP->text(), msg_id::VAR_NAME_LIST, '');
        $test_name = '... but without a table on the page no column names';
        $t->assert_text_not_contains($test_name, $tbl_menu, $names_tip);
        $tbl_lst = $t_val->value_list_defined_columns_ui();
        $tbl_lst->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $rel_lst->column_ids(), false, true, $rel_lst,
            null, $page_url, false, value_list_ui::COLUMN_TIERS_EX_MAIN);
        $major_names = $tbl_lst->tier_names[value_list_ui::COLUMN_TIERS_EX_MAIN] ?? [];
        $all_names = $tbl_lst->tier_names[value_list_ui::COLUMN_TIERS_ALL] ?? [];
        $test_name = 'the table keeps the names of the major columns';
        $t->assert_contains($test_name, $major_names, word_names::LOSS);
        // negative: the minor column is no major column
        $test_name = '... without the minor column';
        $t->assert_contains_not($test_name, $major_names, word_names::COST);
        $test_name = '... which all columns include';
        $t->assert_contains($test_name, $all_names, word_names::COST);
        $names_menu = $tbl_lst->columns_menu_items($page_url, $tbl_lst->tier_names);
        $major_tip = msg_id::TABLE_COLUMNS_MAJOR_TIP->text() . ' ' . $names_tip;
        $test_name = 'the tooltip of the major entry names the major columns of the table';
        $t->assert_text_order($test_name, $names_menu, $major_tip, word_names::LOSS);
        // the form shown is not offered again: the table page offers the chart and the table
        // with the chart, the chart page the table and the table with the chart
        // negative: without the url of the page no version can be linked, so there are no entries
        $test_name = 'the column menu of an unknown page has no entries';
        $unknown_menu = $t_val->value_list_defined_columns_ui()->columns_menu_items([]);
        $t->assert($test_name, $unknown_menu, '');
        $chart_url = [url_var::MASK => views::START_ID, url_var::DISPLAY_LIST_AS => table_forms::CHART->value];
        $chart_menu = $t_val->value_list_defined_columns_ui()->columns_menu_items($chart_url);
        foreach (table_forms::cases() as $form) {
            $form_entry = url_var::DISPLAY_LIST_AS . '=' . $form->value . '" '
                . html_base::TITLE_HTML . '="' . $form->tip_msg_id()->text() . '">' . $form->msg_id()->text();
            $test_name = 'the table menu offers the table ' . $form->value;
            if ($form == table_forms::TABLE) {
                $t->assert_text_not_contains($test_name, $tbl_menu, $form_entry);
            } else {
                $t->assert_text_contains($test_name, $tbl_menu, $form_entry);
            }
            $test_name = 'the chart menu offers the table ' . $form->value;
            if ($form == table_forms::CHART) {
                $t->assert_text_not_contains($test_name, $chart_menu, $form_entry);
            } else {
                $t->assert_text_contains($test_name, $chart_menu, $form_entry);
            }
        }
        // the charts of a table are data: the chart triples assigned to the default chart type;
        // compared by the chart type values and the names of the columns, so that a difference can be printed
        $test_name = 'the ranking defines the range bars of the loss and the scatter plot of the gain against the effort';
        $ranking_charts = [
            [chart_types::RANGE_BARS->value, [triple_names::POTENTIAL_LOSS]],
            [chart_types::SCATTER->value, [triple_names::POTENTIAL_GAIN, triple_names::INITIAL_EFFORT]],
        ];
        $charts = $t_phr->list_global_problems_ui()->chart_definitions($msg_ui);
        $t->assert($test_name, $this->chart_names($charts), $ranking_charts);
        // the api delivers the chart type word and the column pair nested in the chart triple of
        // the assignment, so the charts are found without a list entry for the word or the pair
        $test_name = 'the chart type and the columns are read from the phrases nested in the assignment';
        $charts = $t_phr->list_chart_assignments_ui()->chart_definitions($msg_ui);
        $t->assert($test_name, $this->chart_names($charts), $ranking_charts);
        // the api sends the name of the tier in the language of the page e.g. "Standard-Diagrammtyp (System)"
        $test_name = 'the charts of a tier with a name in another language are found by its code id';
        $charts = $t_phr->list_chart_assignments_de_ui()->chart_definitions($msg_ui);
        $t->assert($test_name, $this->chart_names($charts), $ranking_charts);
        // negative: a triple named like the tier in German, but without the code id of the tier, assigns no chart
        $test_name = 'a tier with a name in another language but without code id assigns no chart';
        $t->assert($test_name, $t_phr->list_chart_assignments_de_without_code_id_ui()->chart_definitions($msg_ui), []);
        $test_name = 'a chart type word without code id is reported and its chart left out';
        $t->assert($test_name, $t_phr->list_chart_without_type_ui()->chart_definitions($msg_ui), []);
        $t->assert_text_contains($test_name, $msg_ui->get_last_message_translated(), triple_names::RANGE_BARS);
        $msg_ui->reset();
        $test_name = 'a list without chart definitions defines no chart';
        $t->assert($test_name, $rel_lst->chart_definitions($msg_ui), []);
        // a table with the major columns only shows the charts of the major tier instead, e.g. the
        // leverage plot of the gain against the loss of the initial start page
        $test_name = 'the table with the major columns only shows the leverage plot of the gain against the loss';
        $all_lst = $t_phr->list_global_problems_all_ui();
        $charts = $all_lst->chart_definitions($msg_ui, true);
        $t->assert($test_name, $this->chart_names($charts),
            [[chart_types::LEVERAGE->value, [triple_names::POTENTIAL_GAIN, triple_names::POTENTIAL_LOSS]]]);
        // negative: a table with more columns keeps the default charts
        $test_name = '... and a table with more columns the default charts';
        $charts = $all_lst->chart_definitions($msg_ui);
        $t->assert($test_name, $this->chart_names($charts), $ranking_charts);
        // negative: without a major chart the major columns keep the default charts
        $test_name = '... and without a major chart the major columns keep the default charts';
        $charts = $t_phr->list_global_problems_ui()->chart_definitions($msg_ui, true);
        $t->assert($test_name, $this->chart_names($charts), $ranking_charts);
        // the chart triple "potential gain and potential loss" links the gain to the loss column,
        // but a defined column names no row phrase, so the gain of a solution stays in its row
        $test_name = 'with the major chart definitions the table keeps the gain of the solution';
        $tbl_all = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $all_lst->column_ids(), false, true, $all_lst, value_list_ui::LIMIT_ALL);
        $t->assert_text_contains($test_name, $lib->html_to_text($tbl_all), '35.2' . sandbox_value_ui::QUALITY_MARK_NO_SOURCE);

        // the api sends the related phrases in the language of the page, but the phrases of the numbers in the default
        // language, so the table joins the numbers with their columns, rows and charts by the phrase id
        $test_name = 'a table with the definitions in another language has the numbers in the same columns and rows';
        $ren_lst = $t_phr->list_global_problems_renamed_ui();
        $tbl_ren = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $ren_lst->column_ids(), false, true, $ren_lst, value_list_ui::LIMIT_ALL);
        // the table of the default language is the expected value, because only the suffix of the names may differ;
        // the table itself is covered by the snapshot of the start page
        $tbl_en = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, value_list_ui::LIMIT_ALL);
        $tbl_ren_en = str_replace(test_phrases::RENAMED_SUFFIX, '', $tbl_ren);
        $t->assert($test_name, $tbl_ren_en, $tbl_en);
        // a phrase column is headed by the phrase of the definition, the value columns by the phrases of the numbers
        $test_name = '... and the phrase column named in the language of the definitions';
        $t->assert_text_contains($test_name, $lib->html_to_text($tbl_ren), word_names::SOLUTION . test_phrases::RENAMED_SUFFIX);
        $test_name = 'the charts of the definitions in another language find their columns';
        $ren_model = $t_val->value_list_solution_prio_ui()->chart_model(
            $msg_ui, $rank_ctx, $ren_lst->column_ids(), $ren_lst, value_list_ui::LIMIT_ALL);
        [$bars_type, $bars_cols] = $ren_lst->chart_definitions($msg_ui)[0];
        $svg_ren = value_list_ui::model_to_svg($ren_model, $bars_type, $msg_ui, $rank_ctx, $bars_cols);
        $bar_count = substr_count($svg_ren, 'class="bar"');
        $row_count = count($t_val->solution_prio_rows());
        $t->assert($test_name, $bar_count, $row_count);
        // negative: e.g. "Die Tabelle hat keine Wertspalte "potenzieller Verlust" für das Diagramm" of the German start view
        $test_name = '... without a column reported as missing';
        $t->assert_msg_id_not($test_name, $msg_ui, msg_id::CHART_COLUMN_NOT_FOUND);
        $msg_ui->reset();

        // the leverage plot names each point by its row and shows the lines of an equal gain per
        // loss, like global-problems-top4_scatter.svg
        $svg_leverage = $t_val->value_list_solution_prio_ui()->table_to_svg(
            chart_types::LEVERAGE, $msg_ui, $rank_ctx, $rank_lst->column_ids(), $rank_lst,
            value_list_ui::LIMIT_ALL, [], false, false, $gain_loss);
        $test_name = 'the leverage plot draws one point per problem';
        $t->assert($test_name, substr_count($svg_leverage, 'class="pt"'), count($t_val->solution_prio_rows()));
        $test_name = '... named by the problem beside the point';
        $t->assert_text_contains($test_name, $svg_leverage, '>' . triple_names::GLOBAL_WARMING . '</text>');
        $test_name = '... with the dashed lines of an equal gain per loss';
        $t->assert_text_contains($test_name, $svg_leverage, 'class="ratio"');
        $test_name = '... the quarter of a big loss and a big gain named';
        $t->assert_text_contains($test_name, $svg_leverage, msg_id::CHART_QUADRANT_HIGH->text() . ' ' . word_names::LOSS);
        $test_name = '... and the gain per loss of each point in its tooltip';
        $t->assert_text_contains($test_name, $svg_leverage,
            word_names::GAIN . ' ' . msg_id::CHART_PER->text() . ' ' . word_names::LOSS . table_chart::LABEL_SEP);
        // negative: the numbered legend of the scatter plot is not needed, because each point is named
        $test_name = '... without the numbered legend of the scatter plot';
        $t->assert_text_not_contains($test_name, $svg_leverage, 'class="lg"');
        // each point is named by its problem, so the page phrase names the chart
        $test_name = '... named by the page phrase, because each point is named by its problem';
        $t->assert_text_contains($test_name, $svg_leverage, 'aria-label="' . triple_names::GLOBAL_PROBLEM);

        // with a reason in the reason column, which stands before the solution column, the
        // scatter plot of the gain is still named by the solution, because a gain value names
        // the solution and no gain value names the reason
        $svg_reason = $t_val->value_list_solution_prio_reason_ui()->table_to_svg(
            chart_types::SCATTER, $msg_ui, $rank_ctx, $rank_lst->column_ids(), $rank_lst,
            value_list_ui::LIMIT_ALL, [], false, false, $gain_loss);
        $test_name = 'a filled reason column does not name the scatter plot of the gain';
        $t->assert_text_contains($test_name, $svg_reason, 'aria-label="' . word_names::SOLUTION);
        $test_name = '... nor its legend';
        $t->assert_text_contains($test_name, $svg_reason, '<tspan class="n">1</tspan>  ' . triple_names::REDUCE_EMISSIONS . ' <tspan');
        // negative: the reason is no name of a point
        $test_name = '... so the reason is no name of a point';
        $t->assert_text_not_contains($test_name, $svg_reason, '  ' . triple_names::CLIMATE_GAS_EMISSIONS);

        $test_name = 'the table of an empty value list renders nothing';
        $t->assert($test_name, new value_list_ui()->table_by_related_columns($msg_ui), '');
        // with the page phrase as context the phrase of the page is not repeated in the table
        $tbl_ctx = $t_val->value_list_most_relevant_ui()
            ->table_by_related_columns($msg_ui, $phr_lst_context_ui);
        $test_name = 'the context phrase is not used as a column headline';
        $t->assert_text_not_contains($test_name, $tbl_ctx, word_names::INHABITANTS);
        // the header names the context phrase centred above the table, so that a table taken
        // out of its page still says what it is about
        $test_name = 'with the header the context phrase is linked above the table';
        $tbl_header = $t_val->value_list_most_relevant_ui()
            ->table_by_related_columns($msg_ui, $phr_lst_context_ui, [], true);
        $t->assert_text_contains($test_name,
            $lib->str_left_of($tbl_header, '<table'), '>' . word_names::INHABITANTS . '</a>');

        $t->subheader($ts . 'row order');
        // the url can ask for another order of the rows than the impact: the phrase id of a
        // column and the condition, e.g. the smallest potential loss first; the rows are
        // sorted before they are cut, so the short list shows the first rows of that order
        $loss_id = $t_trp->potential_loss()->phrase()->id();
        $gain_id = $t_trp->potential_gain()->phrase()->id();
        $problem_id = $t_wrd->word_problem()->phrase()->id();
        $solution_id = $t_wrd->solution()->phrase()->id();
        $rank_url = [url_var::MASK => views::START_ID];
        $asc_url = $rank_url + [url_var::DISPLAY_LIST_ORDER => table_orders::NUMERIC_ASC->url_value($loss_id)];
        $tbl_asc = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, null, $asc_url);
        $test_name = 'the smallest number of the column is first if the url asks for it';
        $t->assert_text_order($test_name, $tbl_asc, triple_names::PROPRIETARY_SOFTWARE, triple_names::GDP_MISMEASUREMENT);
        $test_name = '... and the biggest is cut away, because the rows are sorted before the cut';
        $t->assert_text_not_contains($test_name, $tbl_asc, '>' . triple_names::GLOBAL_WARMING . '</a>');
        $test_name = '... and the links of the "..." menu keep the order of the page';
        $t->assert_text_contains($test_name, $tbl_asc,
            url_var::DISPLAY_LIST_ORDER . '=' . table_orders::NUMERIC_ASC->url_value($loss_id));
        // the biggest number of another column first changes the impact order, e.g. the gain
        // of the disinformation solution is bigger than the gain of the health solution
        // although the loss of the health problem is bigger
        $desc_url = $rank_url + [url_var::DISPLAY_LIST_ORDER => table_orders::NUMERIC_DESC->url_value($gain_id)];
        $tbl_desc = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, value_list_ui::LIMIT_ALL, $desc_url);
        $test_name = 'the biggest number of another column first changes the impact order';
        $t->assert_text_order($test_name, $tbl_desc, word_names::DISINFORMATION, word_names::HEALTH);
        // the solution basic income has the highest impact, so the impact order puts its problem
        // wealth concentration first; the numbers are no impact, because the loss and the gain have
        // different units, which the preferred order never compares (docs/llm/frontend.md)
        $rank_impact_lst = $t_val->value_list_solution_prio_ui();
        $rank_impact_lst->get_by_names([triple_names::WEALTH_CONCENTRATION, triple_names::BASIC_INCOME])->phr_lst()
            ->get_by_name(triple_names::BASIC_INCOME, $msg_ui)->obj()->impact = impacts::MAX;
        $tbl_impact = $rank_impact_lst->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, value_list_ui::LIMIT_ALL, $rank_url);
        $test_name = '... which the table without an order keeps';
        $t->assert_text_order($test_name, $tbl_impact, word_names::HEALTH, word_names::DISINFORMATION);
        // the populism and the poverty solution have the same gain, so the sub order decides
        // between them and the sub sub order if the sub order leaves them equal as well
        $sub_url = $desc_url + [url_var::DISPLAY_LIST_ORDER_SUB => table_orders::ALPHA_DESC->url_value($problem_id)];
        $tbl_sub = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, value_list_ui::LIMIT_ALL, $sub_url);
        $test_name = 'the sub order sorts the rows that the prime order leaves equal';
        $t->assert_text_order($test_name, $tbl_sub, word_names::POVERTY, word_names::POPULISM);
        $test_name = '... which keep the impact order without the sub order';
        $t->assert_text_order($test_name, $tbl_desc, word_names::POPULISM, word_names::POVERTY);
        $sub_sub_url = $desc_url + [
                url_var::DISPLAY_LIST_ORDER_SUB => table_orders::NUMERIC_ASC->url_value($gain_id),
                url_var::DISPLAY_LIST_ORDER_SUB_SUB => table_orders::ALPHA_DESC->url_value($problem_id)];
        $tbl_sub_sub = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, value_list_ui::LIMIT_ALL, $sub_sub_url);
        $test_name = 'the sub sub order sorts the rows that the prime and the sub order leave equal';
        $t->assert_text_order($test_name, $tbl_sub_sub, word_names::POVERTY, word_names::POPULISM);
        // the row column is sorted by the names of the row phrases without regard to the case
        $alpha_url = $rank_url + [url_var::DISPLAY_LIST_ORDER => table_orders::ALPHA_ASC->url_value($problem_id)];
        $tbl_alpha = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, value_list_ui::LIMIT_ALL, $alpha_url);
        $test_name = 'the rows are sorted by their name if the url names the row column';
        $t->assert_text_order($test_name, $tbl_alpha, word_names::EDUCATION, triple_names::GDP_MISMEASUREMENT);
        $t->assert_text_order($test_name, $tbl_alpha, triple_names::GDP_MISMEASUREMENT, triple_names::GLOBAL_WARMING);
        // a phrase column is sorted by the name of the phrase shown in the row
        $sol_url = $rank_url + [url_var::DISPLAY_LIST_ORDER => table_orders::ALPHA_DESC->url_value($solution_id)];
        $tbl_sol = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, value_list_ui::LIMIT_ALL, $sol_url);
        $test_name = 'the rows are sorted by the phrase of a phrase column';
        $t->assert_text_order($test_name, $tbl_sol, word_names::TAXES, triple_names::REDUCE_EMISSIONS);
        // with the parents the names of the parent phrases within the related phrases come
        // before the name, so "GDP mismeasurement" without a parent is before "global problem
        // education" and the second parent "potential" moves "global warming" behind "populism"
        $parent_lst = $t_phr->list_global_problems_second_parent_ui();
        $parent_url = $rank_url + [url_var::DISPLAY_LIST_ORDER => table_orders::ALPHA_PARENT_ASC->url_value($problem_id)];
        $tbl_parent = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $parent_lst->column_ids(), false, true, $parent_lst, value_list_ui::LIMIT_ALL, $parent_url);
        $test_name = 'the names of the parents come before the name of the row phrase';
        $t->assert_text_order($test_name, $tbl_parent, triple_names::GDP_MISMEASUREMENT, word_names::EDUCATION);
        $test_name = '... so a second parent moves the row';
        $t->assert_text_order($test_name, $tbl_parent, word_names::POPULISM, triple_names::GLOBAL_WARMING);
        $t->assert_text_order($test_name, $tbl_parent, triple_names::GLOBAL_WARMING, word_names::POVERTY);
        // each column header ends with an up and a down icon, which link to the same page with
        // the rows sorted by the column: the numbers of a value column, the names of the row
        // column and of a phrase column
        $test_name = 'a value column header has the up icon that sorts the smallest number on top';
        $t->assert_text_contains($test_name, $tbl_impact, '<i class="' . icons::SORT_UP . '">');
        $t->assert_text_contains($test_name, $tbl_impact,
            url_var::DISPLAY_LIST_ORDER . '=' . table_orders::NUMERIC_ASC->url_value($loss_id) . '"');
        $test_name = '... and the down icon that sorts the biggest on top';
        $t->assert_text_contains($test_name, $tbl_impact, '<i class="' . icons::SORT_DOWN . '">');
        $t->assert_text_contains($test_name, $tbl_impact,
            url_var::DISPLAY_LIST_ORDER . '=' . table_orders::NUMERIC_DESC->url_value($loss_id) . '"');
        $test_name = 'the row column and a phrase column sort by the names';
        $t->assert_text_contains($test_name, $tbl_impact,
            url_var::DISPLAY_LIST_ORDER . '=' . table_orders::ALPHA_ASC->url_value($problem_id) . '"');
        $t->assert_text_contains($test_name, $tbl_impact,
            url_var::DISPLAY_LIST_ORDER . '=' . table_orders::ALPHA_DESC->url_value($solution_id) . '"');
        $test_name = '... with the tooltip that says what the icon does';
        $t->assert_text_contains($test_name, $tbl_impact, 'title="' . msg_id::TABLE_SORT_UP_TIP->text() . '"');
        // a click on another column keeps the previous order as the sub order, so that the
        // sub orders can be reached without typing the url; the same column sorted again
        // replaces its previous order instead of repeating it as the sub order
        $test_name = 'the icon of another column moves the shown order to the sub order';
        $t->assert_text_contains($test_name, $tbl_asc,
            url_var::DISPLAY_LIST_ORDER . '=' . table_orders::NUMERIC_DESC->url_value($gain_id) . '&amp;'
            . url_var::DISPLAY_LIST_ORDER_SUB . '=' . table_orders::NUMERIC_ASC->url_value($loss_id) . '"');
        $test_name = '... and the icon of the sorted column replaces the shown order';
        $t->assert_text_contains($test_name, $tbl_asc,
            url_var::DISPLAY_LIST_ORDER . '=' . table_orders::NUMERIC_DESC->url_value($loss_id) . '"');
        $test_name = '... which is marked as the order shown';
        $t->assert_text_contains($test_name, $tbl_asc, 'class="' . styles::SORT_ICON . ' ' . styles::SORT_ACTIVE . '"');
        $t->assert_text_not_contains($test_name, $tbl_impact, styles::SORT_ACTIVE);
        // negative: a table that does not know its page has no icon, because it cannot link
        $test_name = 'a table without the page url shows no sort icon';
        $t->assert_text_not_contains($test_name, $tbl_html, icons::SORT_UP);
        // the default order of a table is data: the order triple "<condition> of <column>"
        // assigned to the default sort order tier, read like the chart definitions
        $test_name = 'the ranking defines the biggest potential loss on top as its default order';
        $sorted_lst = $t_phr->list_global_problems_sorted_ui();
        $t->assert($test_name, array_map(fn(array $order) => [$order[0]->value, $order[1]->name()],
            $sorted_lst->sort_definitions($msg_ui)), [[table_orders::NUMERIC_DESC->value, triple_names::POTENTIAL_LOSS]]);
        $test_name = 'a list without sort definitions defines no order';
        $t->assert($test_name, $rank_lst->sort_definitions($msg_ui), []);
        $test_name = 'a condition word without code id is reported and its order left out';
        $t->assert($test_name, $t_phr->list_sort_without_condition_ui()->sort_definitions($msg_ui), []);
        $t->assert_text_contains($test_name, $msg_ui->get_last_message_translated(), triple_names::NUMERIC_DESCENDING);
        $msg_ui->reset();
        // without an order in the url the rows follow the default order, which puts the health
        // problem with the bigger loss before the wealth concentration with the bigger gain
        $tbl_default = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $sorted_lst->column_ids(), false, true, $sorted_lst, value_list_ui::LIMIT_ALL, $rank_url);
        $test_name = 'without an order in the url the rows follow the default order of the definition';
        $t->assert_text_order($test_name, $tbl_default, word_names::HEALTH, triple_names::WEALTH_CONCENTRATION);
        $test_name = '... which differs from the impact order of a table without a definition';
        $t->assert_text_order($test_name, $tbl_impact, triple_names::WEALTH_CONCENTRATION, word_names::HEALTH);
        $test_name = '... and the down icon of the loss column is marked as the order shown';
        $t->assert_text_contains($test_name, $tbl_default, 'class="' . styles::SORT_ICON . ' ' . styles::SORT_ACTIVE . '"');
        $test_name = '... which the icon of another column keeps as the sub order';
        $t->assert_text_contains($test_name, $tbl_default,
            url_var::DISPLAY_LIST_ORDER . '=' . table_orders::NUMERIC_DESC->url_value($gain_id) . '&amp;'
            . url_var::DISPLAY_LIST_ORDER_SUB . '=' . table_orders::NUMERIC_DESC->url_value($loss_id) . '"');
        $tbl_url_wins = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $sorted_lst->column_ids(), false, true, $sorted_lst, value_list_ui::LIMIT_ALL, $alpha_url);
        $test_name = 'an order in the url wins over the default order';
        $t->assert_text_order($test_name, $tbl_url_wins, word_names::EDUCATION, triple_names::GLOBAL_WARMING);
        // negative: a default order of a column that the table does not have is reported
        $t_val->value_list_most_relevant_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), [], false, true, $sorted_lst, null, $rank_url);
        $test_name = 'a default order of a column that the table does not have is reported';
        $t->assert_true($test_name, $msg_ui->has_msg_id(msg_id::TABLE_ORDER_UNKNOWN));
        $t->assert_text_contains($test_name, $msg_ui->get_last_message_translated(), triple_names::POTENTIAL_LOSS);
        $msg_ui->reset();
        // the chart shows the same rows as the table, so it draws them in the order of the url
        $svg_asc = $t_val->value_list_solution_prio_ui()->table_to_svg(
            chart_types::RANGE_BARS, $msg_ui, $rank_ctx, $rank_lst->column_ids(), $rank_lst,
            value_list_ui::LIMIT_ALL, $asc_url);
        $test_name = 'the chart draws the rows in the order of the url like the table';
        $t->assert_text_order($test_name, $svg_asc, triple_names::PROPRIETARY_SOFTWARE, triple_names::GLOBAL_WARMING);
        // negative: an order that names no column of the table or an unknown condition is
        // reported and the rows keep the impact order
        $bad_url = $rank_url + [url_var::DISPLAY_LIST_ORDER => table_orders::NUMERIC_ASC->url_value(999999)];
        $tbl_bad = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, null, $bad_url);
        $test_name = 'an order that names no column of the table is reported';
        $t->assert_true($test_name, $msg_ui->has_msg_id(msg_id::TABLE_ORDER_UNKNOWN));
        $t->assert_text_contains($test_name, $msg_ui->get_last_message_translated(), '999999');
        $msg_ui->reset();
        $test_name = '... and the rows keep the impact order';
        $t->assert_text_order($test_name, $tbl_bad, triple_names::GLOBAL_WARMING, word_names::POPULISM);
        $cond_url = $rank_url + [url_var::DISPLAY_LIST_ORDER => $loss_id . table_orders::ID_SEP . 'biggest'];
        $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, null, $cond_url);
        $test_name = 'an unknown condition is reported';
        $t->assert_true($test_name, $msg_ui->has_msg_id(msg_id::TABLE_ORDER_UNKNOWN));
        $msg_ui->reset();
        $test_name = 'a table without an order in the url reports nothing';
        $t->assert_false($test_name, $msg_ui->has_msg_id(msg_id::TABLE_ORDER_UNKNOWN));
        // the url value names the phrase id of the column and the condition
        $test_name = 'an order url value is read back to the phrase id and the condition';
        [$phr_id, $cond] = table_orders::parse(table_orders::ALPHA_DESC->url_value(-45));
        $t->assert($test_name, $phr_id, -45);
        $t->assert($test_name, $cond?->value ?? '', table_orders::ALPHA_DESC->value);
        // the id and the condition are read on their own, so the caller can say which part is wrong
        $test_name = 'a value without a phrase id names no column but still the condition';
        [$phr_id, $cond] = table_orders::parse('x' . table_orders::ID_SEP . table_orders::ALPHA_DESC->value);
        $t->assert($test_name, $phr_id, 0);
        $t->assert($test_name, $cond?->value ?? '', table_orders::ALPHA_DESC->value);
        $test_name = 'a value with an unknown condition names the column but no condition';
        [$phr_id, $cond] = table_orders::parse('12' . table_orders::ID_SEP . 'biggest');
        $t->assert($test_name, $phr_id, 12);
        $t->assert($test_name, $cond?->value ?? '', '');
        $test_name = 'a row without a key is behind the rows with a key for both directions';
        $t->assert($test_name, table_orders::NUMERIC_DESC->compare(null, 1.0), 1);
        $t->assert($test_name, table_orders::NUMERIC_ASC->compare(1.0, null), -1);
        $t->assert($test_name, table_orders::ALPHA_ASC->compare(null, null), 0);
        $test_name = 'the names are compared without regard to the case';
        $t->assert_true($test_name, table_orders::ALPHA_ASC->compare(word_names::EDUCATION, triple_names::GDP_MISMEASUREMENT) < 0);
        $t->assert_true($test_name, table_orders::ALPHA_DESC->compare(word_names::EDUCATION, triple_names::GDP_MISMEASUREMENT) > 0);

        $t->subheader($ts . 'more tail');
        $tail_html = $t_val->list_all_ui($msg)->list($msg_ui, $phr_lst_context_ui, [], '', 1);
        $test_name = 'the more tail is a link to the phrase values view';
        $t->assert_text_contains($test_name, $tail_html, url_var::MASK . '=' . views::PHRASE_VALUES_ID);
        $test_name = 'the more tail link selects the page phrase';
        $t->assert_text_contains($test_name, $tail_html, 'id=' . $phr_inhabitant->id());
        $lst_all_ui = $t_val->list_all_ui($msg);
        $tail_plain = $lst_all_ui->list($msg_ui, new phrase_list_ui(), [], '', 1);
        $test_name = 'without a page phrase the more tail has no link';
        $t->assert_text_not_contains($test_name, $tail_plain, url_var::MASK . '=' . views::PHRASE_VALUES_ID);
        $test_name = 'without a page phrase the more count is still shown';
        $t->assert_text_contains($test_name, $tail_plain, msg_id::MORE->text());
        $variance_par = url_var::DISPLAY_LIST_VARIANCE . '=' . url_var::TRUE;
        $test_name = 'the more tail of a list without the variance does not ask for it';
        $t->assert_text_not_contains($test_name, $tail_html, $variance_par);
        $test_name = 'the more tail of a list with the variance opens the next version with the variance';
        $tail_variance = $t_val->list_all_ui($msg)->list($msg_ui, $phr_lst_context_ui, [], '', 1, null, true);
        $t->assert_text_contains($test_name, $tail_variance, $variance_par);
        $test_name = '... and the more tail of a grouped list too';
        $tail_grouped = $t_val->list_all_ui($msg)->list_most_relevant(
            $msg_ui, $phr_lst_context_ui, limit: 1, with_variance: true);
        $t->assert_text_contains($test_name, $tail_grouped, $variance_par);
        $test_name = 'without the variance the plain list leaves out the bounds';
        $lst_plain = $lib->html_to_text($t_val->value_list_variance_ui()->list($msg_ui));
        $t->assert_text_not_contains($test_name, $lst_plain, '0.88');
        $test_name = 'with the variance the plain list shows the bounds behind their centre value';
        $lst_variance = $lib->html_to_text($t_val->value_list_variance_ui()->list($msg_ui, with_variance: true));
        $t->assert_text_contains($test_name, $lst_variance, ' (0.88 – 5.5)');

        // the tail tells the user that the list is shortened, so it must be the last entry
        // and it must only be there if the list really does not show every value
        $test_name = 'a shortened list ends with the more tail';
        $t->assert_text_ends($test_name, $tail_plain, msg_id::MORE->text());
        $test_name = 'the more tail counts the values that are not shown';
        $t->assert_text_contains($test_name, $tail_plain,
            msg_id::AND_MORE_BEFORE->text() . ' ' . ($lst_all_ui->count() - 1) . ' ' . msg_id::MORE->text());
        $full_html = $lst_all_ui->list($msg_ui, $phr_lst_context_ui, [], '', $lst_all_ui->count());
        $test_name = 'a list that shows every value has no more tail';
        $t->assert_text_not_contains($test_name, $full_html, msg_id::MORE->text());

        $t->subheader($ts . 'table to svg');
        // the chart shows the rows of the table, so the column definitions of the page phrase
        // select the plotted column like a table column ($svg_bars and $svg_points see above)
        $test_name = 'the ranking is drawn as range bars';
        $t->assert_text_contains($test_name, $svg_bars, '<svg');
        $test_name = '... with one row per problem';
        $t->assert($test_name, substr_count($svg_bars, 'class="bar"'), count($t_val->solution_prio_rows()));
        $test_name = '... never named like the bootstrap row class, which would stretch the bars';
        $t->assert_text_not_contains($test_name, $svg_bars, 'class="row"');
        $test_name = '... the biggest loss on top';
        $t->assert_text_order($test_name, $svg_bars, triple_names::GLOBAL_WARMING, word_names::POPULISM);
        $test_name = '... and the solution of the problem in the tooltip';
        $t->assert_text_contains($test_name, $svg_bars, triple_names::REDUCE_EMISSIONS);
        // the variance of a number is the bar behind the dot and the bounds are named in the
        // tooltip like in the table cell, with the assumed mark behind the centre number
        $svg_range = $t_val->value_list_variance_ui()->table_to_svg(chart_types::RANGE_BARS, $msg_ui);
        $test_name = 'the variance bounds are named in the tooltip like in the table';
        $t->assert_text_contains($test_name, $svg_range, $centre_txt . ' ' . word_names::TRILLION . ' '
            . word_names::EUR . value_list_ui::VARIANCE_START . '0.88' . value_list_ui::VARIANCE_SEP . '5.5' . value_list_ui::VARIANCE_END);
        $test_name = '... and drawn as the bar of the row';
        $t->assert($test_name, substr_count($svg_range, 'class="rng"'), 1);
        $test_name = 'the ranking is drawn as a scatter plot of the gain against the loss';
        $t->assert($test_name, substr_count($svg_points, 'class="pt"'), count($t_val->solution_prio_rows()));
        $test_name = '... with the solutions numbered in the legend';
        $t->assert_text_contains($test_name, $svg_points, '<tspan class="n">1</tspan>  ' . triple_names::REDUCE_EMISSIONS);
        // the reason column stands before the solution column but no value of the ranking
        // names a reason, so the empty column neither names the points nor the chart
        $test_name = '... named by the solution column and not by the empty reason column before it';
        $t->assert_text_contains($test_name, $svg_points, 'aria-label="' . word_names::SOLUTION);
        $t->assert_text_not_contains($test_name, $svg_points, word_names::REASON);
        $test_name = '... and the axes named by the plotted columns';
        $t->assert_text_contains($test_name, $svg_points,
            word_names::GAIN . ' ' . msg_id::CHART_VERSUS->text() . ' ' . word_names::LOSS);
        // negative: a column that the table does not have is reported instead of plotting another
        $svg_none = $t_val->value_list_variance_ui()->table_to_svg(
            chart_types::RANGE_BARS, $msg_ui, chart_cols: [$t_wrd->word_pi_ui()->phrase()]);
        $test_name = 'a column that the table does not have draws no chart';
        $t->assert($test_name, $svg_none, '');
        $test_name = '... and is reported to the user';
        $t->assert_true($test_name, $msg_ui->has_msg_id(msg_id::CHART_COLUMN_NOT_FOUND));
        $test_name = '... by the name of the column';
        $msg_txt = $msg_ui->text();
        $t->assert_text_contains($test_name, $msg_txt, word_names::PI);
        $msg_ui->reset();
        $test_name = 'an empty value list draws no chart';
        $t->assert($test_name, new value_list_ui()->table_to_svg(chart_types::RANGE_BARS, $msg_ui), '');
        // the charts of one table share one table model, because creating the model is the slow part
        $rank_model = $t_val->value_list_solution_prio_ui()->chart_model(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), $rank_lst, value_list_ui::LIMIT_ALL);
        $test_name = 'the range bars drawn from the shared table model are the range bars of the table';
        $t->assert($test_name, value_list_ui::model_to_svg($rank_model, chart_types::RANGE_BARS, $msg_ui, $rank_ctx), $svg_bars);
        $test_name = '... and the scatter plot drawn from the same model is the scatter plot of the table';
        $t->assert($test_name, value_list_ui::model_to_svg($rank_model, chart_types::SCATTER, $msg_ui, $rank_ctx,
            $gain_loss), $svg_points);
        // negative: without a number there is no model to share
        $test_name = 'an empty value list has no table model for the charts';
        $t->assert_null($test_name, new value_list_ui()->chart_model($msg_ui));

        // TODO Prio 2 add a test that if a view contains beside the "2023 (year)"
        //      no other phrase that contains the word "2023"
        //      the "(year)" is not shown to the user, because the user will assume i

        // TODO Prio 2 add s test that if a view contains the word "city"
        //      or many cities and never a "canton"
        //      and the phrase "Zurich (city)" is shown
        //      only "Zurich" without "(city)" is used
        //      because the user will assume "city of Zurich"
        //      on mouseover show the complete phrase name with the description


    }

    /**
     * a table with own columns that name their unit shows only these columns unless the url asks for the other values
     *
     * @param test_cleanup $t the test environment with the test users
     * @return void
     */
    private function table_own_columns_tests(test_cleanup $t): void
    {
        $lib = new library();
        $msg_ui = new user_message_ui();
        $t_trp = new test_triples($t);
        $t_val = new test_values($t);
        $t_phr = new test_phrases($t);
        $rel_lst = $t_phr->list_table_definition_units_ui([$t_trp->potential_gain_in_htp()]);
        $page = $rel_lst->get_by_name(triple_names::CITY_ZH_NAME, $msg_ui);
        $ctx_lst = new phrase_list_ui();
        $ctx_lst->add_phrase($page);
        $cols = new calculator($page, $rel_lst)->table_column_ids();

        $test_name = 'an own column names its unit';
        $t->assert($test_name, $cols, [-triple_names::POTENTIAL_GAIN_IN_HTP_ID]);

        $lst = $t_val->value_list_gain_units_ui();
        $tbl = $lst->table_by_related_columns($msg_ui, $ctx_lst, $cols, false, true, $rel_lst);
        $hdr = $lib->html_to_text($lib->str_left_of($tbl, '</tr>'));
        $test_name = 'the table shows the own column in its unit';
        $t->assert_text_contains($test_name, $hdr, word_names::HTP);
        $test_name = '... but not the values in another unit';
        $t->assert_text_not_contains($test_name, $hdr, word_names::EUR);
        $test_name = '... and says that it has own columns for the menu';
        $t->assert_true($test_name, $lst->own_columns);

        $url_all = [url_var::DISPLAY_LIST_UNMATCHED => url_var::TRUE];
        $tbl_all = $lst->table_by_related_columns($msg_ui, $ctx_lst, $cols, false, true, $rel_lst, null, $url_all);
        $hdr_all = $lib->html_to_text($lib->str_left_of($tbl_all, '</tr>'));
        $test_name = 'the url shows also the values in another unit';
        $t->assert_text_contains($test_name, $hdr_all, word_names::EUR);
        $test_name = '... behind the own column';
        $t->assert_text_contains($test_name, $lib->str_left_of($hdr_all, word_names::EUR), word_names::HTP);

        $order_lst = $t_phr->list_table_definition_units_ui([$t_trp->potential_gain_in_eur(), $t_trp->potential_gain_in_htp()]);
        $order_page = $order_lst->get_by_name(triple_names::CITY_ZH_NAME, $msg_ui);
        $order_cols = new calculator($order_page, $order_lst)->table_column_ids();
        $tbl_order = $t_val->value_list_gain_units_ui()->table_by_related_columns(
            $msg_ui, $ctx_lst, $order_cols, false, true, $order_lst);
        $hdr_order = $lib->html_to_text($lib->str_left_of($tbl_order, '</tr>'));
        $test_name = 'the own columns keep their order, not the order of the most values';
        $t->assert_text_contains($test_name, $lib->str_left_of($hdr_order, word_names::HTP), word_names::EUR);

        // an own column can name a phrase of the row instead of a number
        $sol_lst = $t_phr->list_global_problems_ui();
        $sol_lst->merge($t_phr->list_table_definition_units_ui([$t_trp->potential_loss(), new test_words($t)->solution()]), $msg_ui);
        $sol_ctx = $t_phr->list_global_problem_context_ui();
        $sol_ctx->add_phrase($sol_lst->get_by_name(triple_names::CITY_ZH_NAME, $msg_ui));
        $sol_cols = new calculator($sol_lst->get_by_name(triple_names::CITY_ZH_NAME, $msg_ui), $sol_lst)->table_column_ids();
        $tbl_sol = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $sol_ctx, $sol_cols, false, true, $sol_lst);
        $test_name = 'an own phrase column stays in the table';
        $t->assert_text_contains($test_name, $lib->str_left_of($tbl_sol, '</tr>'), '>' . word_names::SOLUTION . '</a>');

        // negative: a grid of its columns e.g. the ranking of the start page has fixed columns
        $grid =$t_val->value_list_gain_units_ui();
        $tbl_grid = $grid->table_by_related_columns($msg_ui, $ctx_lst, [], false, true, $rel_lst, null, [], true);
        $test_name = 'a grid ignores the own columns';
        $t->assert_text_contains($test_name, $lib->html_to_text($tbl_grid), word_names::EUR);
        $test_name = '... and has no own columns for the menu';
        $t->assert_false($test_name, $grid->own_columns);

        // negative: a table without own columns keeps every value and offers no entry for the other values
        $no_def =$t_val->value_list_gain_units_ui();
        $tbl_no_def = $no_def->table_by_related_columns($msg_ui, new phrase_list_ui(), [], false, true);
        $test_name = 'a table without own columns shows all units';
        $t->assert_text_contains($test_name, $lib->html_to_text($tbl_no_def), word_names::EUR);
        $test_name = '... and has no own columns for the menu';
        $t->assert_false($test_name, $no_def->own_columns);

        $url_page = [url_var::MASK => views::TABLE_ID];
        $test_name = 'the menu of a table with own columns offers the other values';
        $t->assert_text_contains($test_name, $lst->columns_menu_items($url_page, [], true), url_var::DISPLAY_LIST_UNMATCHED . '=' . url_var::TRUE);
        $test_name = '... and hides them again';
        $menu_all = $lst->columns_menu_items([...$url_page, ...$url_all], [], true);
        $t->assert_text_contains($test_name, $lib->html_to_text($menu_all), msg_id::TABLE_UNMATCHED_HIDE->text());
        $test_name = '... but the menu of another table does not';
        $t->assert_text_not_contains($test_name, $lst->columns_menu_items($url_page), url_var::DISPLAY_LIST_UNMATCHED);
    }

    /**
     * the url asks for the complete table as csv and the edit menu offers it
     *
     * @param test_cleanup $t the test environment with the test users
     * @return void
     */
    private function table_csv_tests(test_cleanup $t): void
    {
        $msg_ui = new user_message_ui();
        $t_val = new test_values($t);
        $url_csv = [url_var::DISPLAY_LIST_CSV => url_var::TRUE];

        $lst = $t_val->value_list_gain_units_ui();
        $lst->table_by_related_columns($msg_ui, new phrase_list_ui(), [], false, true, null, null, $url_csv);
        $test_name = 'the csv has the unit in the header';
        $t->assert_text_contains($test_name, $lst->table_csv, word_names::HTP);
        $test_name = '... and the number without rounding';
        $t->assert_text_contains($test_name, $lst->table_csv, '320.01');

        // the complete table is exported, also the rows behind the limit of the page
        $cut = $t_val->value_list_gain_units_ui();
        $cut->table_by_related_columns($msg_ui, new phrase_list_ui(), [], false, true, null, 1, $url_csv);
        $test_name = 'the csv has also the rows behind the limit of the page';
        $t->assert_text_contains($test_name, $cut->table_csv, '26.4');

        // negative: without the url var no csv is created
        $no_csv = $t_val->value_list_gain_units_ui();
        $no_csv->table_by_related_columns($msg_ui, new phrase_list_ui(), [], false, true);
        $test_name = 'without the url var the table has no csv';
        $t->assert($test_name, $no_csv->table_csv, '');

        $test_name = 'the edit menu offers the csv';
        $menu = $lst->export_menu_items([url_var::MASK => views::TABLE_ID, url_var::DISPLAY_LIST_AS => table_forms::CHART->value]);
        $t->assert_text_contains($test_name, $menu, url_var::DISPLAY_LIST_CSV . '=' . url_var::TRUE);
        // negative: the csv is offered below the im- and export sub header and not with the columns
        $test_name = '... but not with the columns and the form of the table';
        $menu = $lst->columns_menu_items([url_var::MASK => views::TABLE_ID, url_var::DISPLAY_LIST_AS => table_forms::CHART->value]);
        $t->assert_text_not_contains($test_name, $menu, url_var::DISPLAY_LIST_CSV);
        // negative: a page without a known url has no menu entries
        $test_name = '... and not if the page is not known';
        $t->assert($test_name, $lst->export_menu_items([]), '');
    }

    /**
     * the api sends the phrases of the numbers in the default language, so a page in another language loads them once
     * more by their ids in the language of the page, and the table and its charts show these names
     *
     * @param test_cleanup $t the test environment with the test users
     * @return void
     */
    private function table_language_tests(test_cleanup $t): void
    {
        $lib = new library();
        $msg_ui = new user_message_ui();
        $t_val = new test_values($t);
        $t_phr = new test_phrases($t);
        $rank_lst = $t_phr->list_global_problems_ui();
        $rank_ctx = $t_phr->list_global_problem_context_ui();
        $tbl_en = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, value_list_ui::LIMIT_ALL);

        $test_name = 'the phrases loaded in the language of the page are those of the numbers and the sides of their triples';
        $lst = $t_val->value_list_solution_prio_ui();
        $phr_ids = $lst->phrase_list_with_sides()->ids();
        $t->assert_contains($test_name, $phr_ids, [-triple_names::POTENTIAL_LOSS_ID, word_names::LOSS_ID]);
        // negative: a phrase that is no phrase of a number and no side of its triples is not loaded
        $test_name = '... but not the phrase of a column without numbers';
        $t->assert_contains_not($test_name, $phr_ids, [word_names::SOLUTION_ID]);

        $test_name = 'a table in another language names its rows by the phrases in the language of the page';
        $lan_lst = $t_val->value_list_solution_prio_ui();
        $lan_lst->lan_phr_lst = $t_val->phrase_list_solution_prio_renamed_ui();
        $tbl_lan = $lan_lst->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, value_list_ui::LIMIT_ALL);
        $tbl_lan_txt = $lib->html_to_text($tbl_lan);
        $t->assert_text_contains($test_name, $tbl_lan_txt, word_names::POPULISM . test_phrases::RENAMED_SUFFIX);
        $test_name = '... and its solutions';
        $t->assert_text_contains($test_name, $tbl_lan_txt, triple_names::REDUCE_EMISSIONS . test_phrases::RENAMED_SUFFIX);
        $test_name = '... and the units of its columns';
        $t->assert_text_contains($test_name, $tbl_lan_txt, word_names::TRILLION . test_phrases::RENAMED_SUFFIX);
        $test_name = '... and the columns of its column menu';
        $tier_names = implode(', ', $lan_lst->tier_names[value_list_ui::COLUMN_TIERS_ALL] ?? []);
        $t->assert_text_contains($test_name, $tier_names, test_phrases::RENAMED_SUFFIX);
        // the checks of a phrase of a number by its name in the default language, e.g. the assumed mark and the
        // variance, use the phrases of the numbers, so the table differs only by the names
        $test_name = '... and shows the numbers like the table in the default language';
        $tbl_lan_en = str_replace(test_phrases::RENAMED_SUFFIX, '', $tbl_lan);
        $t->assert($test_name, $tbl_lan_en, $tbl_en);
        // negative: a phrase that the call in the language of the page has not returned keeps the name of the number
        $test_name = '... but a phrase without a name in the language of the page keeps the name of the number';
        $part_lst = $t_val->phrase_list_solution_prio_renamed_ui();
        $part_lst->unset_by_id(word_names::POPULISM_ID);
        $lan_lst = $t_val->value_list_solution_prio_ui();
        $lan_lst->lan_phr_lst = $part_lst;
        $tbl_part = $lib->html_to_text($lan_lst->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, value_list_ui::LIMIT_ALL));
        $t->assert_text_not_contains($test_name, $tbl_part, word_names::POPULISM . test_phrases::RENAMED_SUFFIX);

        $test_name = 'the chart of a table in another language names its bars by the language of the page';
        $lan_lst = $t_val->value_list_solution_prio_ui();
        $lan_lst->lan_phr_lst = $t_val->phrase_list_solution_prio_renamed_ui();
        $lan_model = $lan_lst->chart_model($msg_ui, $rank_ctx, $rank_lst->column_ids(), $rank_lst, value_list_ui::LIMIT_ALL);
        $svg_lan = value_list_ui::model_to_svg($lan_model, chart_types::RANGE_BARS, $msg_ui, $rank_ctx);
        $t->assert_text_contains($test_name, $svg_lan, word_names::POPULISM . test_phrases::RENAMED_SUFFIX);
        // negative: a chart in the default language keeps the names of the numbers
        $test_name = '... but a chart in the default language the names of the numbers';
        $en_model = $t_val->value_list_solution_prio_ui()->chart_model(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), $rank_lst, value_list_ui::LIMIT_ALL);
        $svg_en = value_list_ui::model_to_svg($en_model, chart_types::RANGE_BARS, $msg_ui, $rank_ctx);
        $t->assert_text_not_contains($test_name, $svg_en, test_phrases::RENAMED_SUFFIX);

        // e.g. "Billion (Skalierung)" is the German name of the scaling trillion, which the brackets tell from the
        // number "Billion", but a column header names a number already
        $test_name = 'a unit of a column header is named without the qualifier in brackets';
        $qual_lst = $t_val->phrase_list_solution_prio_renamed_ui();
        $qual_lst->get(word_names::TRILLION_ID)?->set_name(self::SCALING_DE . self::SCALING_QUALIFIER_DE);
        $lan_lst = $t_val->value_list_solution_prio_ui();
        $lan_lst->lan_phr_lst = $qual_lst;
        $tbl_qual = $lan_lst->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), false, true, $rank_lst, value_list_ui::LIMIT_ALL);
        $tbl_qual_txt = $lib->html_to_text($tbl_qual);
        $t->assert_text_contains($test_name, $tbl_qual_txt, self::SCALING_DE);
        // negative: the qualifier is not shown in the header, but in the tooltip
        $test_name = '... and without the qualifier in the text';
        $t->assert_text_not_contains($test_name, $tbl_qual_txt, self::SCALING_QUALIFIER_DE);
        $test_name = '... but with the full name in the tooltip';
        $t->assert_text_contains($test_name, $tbl_qual, 'title="' . self::SCALING_DE . self::SCALING_QUALIFIER_DE);

        // the plural of a phrase is guessed for the default language only, e.g. "globales Problems" would be wrong
        $test_name = 'the header of a table in another language guesses no plural of the default language';
        $msg_de = new user_message_ui(); // the message of a page with q=de
        $msg_de->lan = languages::TRANSLATE;
        $tbl_de = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_de, $rank_ctx, $rank_lst->column_ids(), true, true, $rank_lst, value_list_ui::LIMIT_ALL);
        $head_de = $lib->html_to_text($lib->str_left_of($tbl_de, '<table'));
        $t->assert_text_not_contains($test_name, $head_de, triple_names::GLOBAL_PROBLEM . languages::DEFAULT_PLURAL_SUFFIX);
        // e.g. the api sends the plural of solution_prio.json in the language of the page
        $test_name = '... but shows the plural of the triple in the language of the page';
        $ctx_de = $t_phr->list_global_problem_context_ui(triple_names::GLOBAL_PROBLEM_PLURAL_DE);
        $tbl_de = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_de, $ctx_de, $rank_lst->column_ids(), true, true, $rank_lst, value_list_ui::LIMIT_ALL);
        $head_de = $lib->html_to_text($lib->str_left_of($tbl_de, '<table'));
        $t->assert_text_contains($test_name, $head_de, triple_names::GLOBAL_PROBLEM_PLURAL_DE);
        $test_name = '... also in the title of the chart';
        $de_model = $t_val->value_list_solution_prio_ui()->chart_model(
            $msg_de, $ctx_de, $rank_lst->column_ids(), $rank_lst, value_list_ui::LIMIT_ALL);
        $svg_de = value_list_ui::model_to_svg($de_model, chart_types::RANGE_BARS, $msg_de, $ctx_de);
        $t->assert_text_contains($test_name, $svg_de, triple_names::GLOBAL_PROBLEM_PLURAL_DE);
        // negative: a triple without plural has no plural in the title of another language
        $test_name = '... but not for a triple without plural';
        $svg_de = value_list_ui::model_to_svg($de_model, chart_types::RANGE_BARS, $msg_de, $rank_ctx);
        $t->assert_text_not_contains($test_name, $svg_de, triple_names::GLOBAL_PROBLEM . languages::DEFAULT_PLURAL_SUFFIX);
        // negative: the header of a page in the default language has the guessed plural
        $test_name = '... but in the default language it has';
        $tbl_head = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $rank_ctx, $rank_lst->column_ids(), true, true, $rank_lst, value_list_ui::LIMIT_ALL);
        $head_en = $lib->html_to_text($lib->str_left_of($tbl_head, '<table'));
        $t->assert_text_contains($test_name, $head_en, triple_names::GLOBAL_PROBLEM . languages::DEFAULT_PLURAL_SUFFIX);
        // the plural of solution_prio.json is the guessed one, so the page in the default language does not change
        $test_name = '... which is the same table as with the plural of the triple';
        $ctx_en = $t_phr->list_global_problem_context_ui(triple_names::GLOBAL_PROBLEM_PLURAL);
        $tbl_plural = $t_val->value_list_solution_prio_ui()->table_by_related_columns(
            $msg_ui, $ctx_en, $rank_lst->column_ids(), true, true, $rank_lst, value_list_ui::LIMIT_ALL);
        $t->assert($test_name, $tbl_plural, $tbl_head);
    }

    /**
     * in the color mode a value table shows each number as a bar compared with the biggest number of the same unit
     *
     * @param test_cleanup $t the test environment with the test users
     * @return void
     */
    private function table_bar_tests(test_cleanup $t): void
    {
        global $ui_sys;

        $msg_ui = new user_message_ui();
        $t_val = new test_values($t);
        $t_phr = new test_phrases($t);
        $loss_lst = $t_phr->list_columns_loss_ui();
        $bar = html_base::STYLE . '="' . html_base::BAR_LENGTH;
        $cfg_keep = $ui_sys->cfg;

        // negative: the html of another mode is not changed
        $test_name = 'the light mode shows no bar';
        $light_lst = $t_val->value_list_unit_majority_ui();
        $tbl_light = $light_lst->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst);
        $t->assert_text_not_contains($test_name, $tbl_light, $bar);
        $test_name = '... and does not mark the numbers';
        $t->assert_text_not_contains($test_name, $tbl_light, styles::NUMBER . '">');

        // 2.2 and 4 trillion EUR and a single number in HTP
        $cfg_lst = $t_val->value_list_config_number([triples::COLOUR_MODE], def::MODE_COLOR);
        $ui_sys->cfg = new config($cfg_lst->api_json([api_types::INCL_PHRASES]));
        $test_name = 'the color mode shows a number as the share of the biggest number of its unit';
        $color_lst = $t_val->value_list_unit_majority_ui();
        $tbl_color = $color_lst->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst);
        $t->assert_text_contains($test_name, $tbl_color, $bar . '0.550"');
        $test_name = '... and the biggest number of each unit as the full bar';
        $t->assert($test_name, substr_count($tbl_color, $bar . '1.000"'), 2);
        $test_name = '... but no bar in a cell without a number';
        $t->assert($test_name, substr_count($tbl_color, $bar), 3);
        $test_name = '... and marks the numbers';
        $t->assert_text_contains($test_name, $tbl_color, styles::NUMBER . '">');

        // negative: 2.2 trillion EUR has a bar, but the negative percent has none
        $test_name = 'a negative number has no bar';
        $tbl_negative = $t_val->value_list_two_units_ui()->table_by_related_columns(
            $msg_ui, new phrase_list_ui(), $loss_lst->column_ids(), false, true, $loss_lst);
        $t->assert($test_name, substr_count($tbl_negative, $bar), 1);

        $ui_sys->cfg = $cfg_keep;
    }

    /**
     * a value table has no lines and no background by default and the url can select another design
     *
     * @param test_cleanup $t the test environment with the test users
     * @return void
     */
    private function table_design_tests(test_cleanup $t): void
    {
        $msg_ui = new user_message_ui();
        $t_val = new test_values($t);
        $rows = '<tr><td>1</td></tr>';
        $html = new html_base();

        $test_name = 'the default table design has no lines';
        $t->assert_text_contains($test_name, $html->tbl_design($rows, [], $msg_ui), 'table-borderless');
        $test_name = '... and no background';
        $t->assert_text_not_contains($test_name, $html->tbl_design($rows, [], $msg_ui), 'table-striped');
        $test_name = '... which the value table uses';
        $tbl = $t_val->value_list_variance_ui()->table_by_related_columns($msg_ui);
        $t->assert_text_contains($test_name, $tbl, 'table-borderless');

        $url_design = [url_var::DISPLAY_LIST_DESIGN => words::BORDERED];
        $bordered = $html->tbl_design($rows, $url_design, $msg_ui);
        $test_name = 'the url selects the design with lines';
        $t->assert_text_contains($test_name, $bordered, 'table-bordered');
        $test_name = '... and the background';
        $t->assert_text_contains($test_name, $bordered, 'table-striped');
        $test_name = '... in the colours of the page';
        $t->assert_text_contains($test_name, $bordered, '--bs-table-border-color: var(--page-' . words::RULE . ')');

        // negative: an unknown design falls back to the default and says so
        $test_name = 'an unknown design uses the default design';
        $unknown_url = [url_var::DISPLAY_LIST_DESIGN => 'unknown design'];
        $unknown = $html->tbl_design($rows, $unknown_url, $msg_ui);
        $t->assert_text_contains($test_name, $unknown, 'table-borderless');
        $test_name = '... and tells the user';
        $t->assert_text_contains($test_name, $msg_ui->text(), 'unknown design');
        $msg_ui->reset();

        $test_name = '... and a striped row has the same text colour';
        $t->assert_text_contains($test_name, $bordered, '--bs-table-striped-color: var(--page-' . words::GREY . ')');

        $url_page = [url_var::MASK => views::TABLE_ID];
        $menu = $t_val->value_list_variance_ui()->columns_menu_items($url_page);
        $test_name = 'the menu offers the other design';
        $t->assert_text_contains($test_name, $menu, url_var::DISPLAY_LIST_DESIGN . '=' . words::BORDERED);
        // negative: the design shown is not offered again
        $test_name = '... but not the design shown';
        $t->assert_text_not_contains($test_name, $menu, url_var::DISPLAY_LIST_DESIGN . '=' . words::PLAIN);
        $test_name = 'the menu of the design with lines offers the default design';
        $menu_bordered = $t_val->value_list_variance_ui()->columns_menu_items([...$url_page, ...$url_design]);
        $t->assert_text_contains($test_name, $menu_bordered, url_var::DISPLAY_LIST_DESIGN . '=' . words::PLAIN);
    }

    /**
     * @param value_list_ui $lst the mapped values
     * @return array per value the number and the names of its phrases, to compare two mappings
     */
    private function numbers_with_names(value_list_ui $lst): array
    {
        $result = [];
        foreach ($lst->lst() as $val) {
            $names = $val->phr_lst()->names();
            sort($names);
            $result[] = $val->number() . ': ' . implode(', ', $names);
        }
        return $result;
    }

    /**
     * @param array $charts per chart the chart type and the phrases of the plotted columns (phrase_list::chart_definitions)
     * @return array per chart the value of the chart type and the names of the columns, so that a difference can be printed
     */
    private function chart_names(array $charts): array
    {
        return array_map(fn(array $chart) => [$chart[0]->value, array_map(fn($phr) => $phr->name(), $chart[1])], $charts);
    }

}