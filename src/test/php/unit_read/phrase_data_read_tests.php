<?php

/*

    test/php/unit_read/phrase_data_read_tests.php - database unit testing of the phrase data of api/phraseData
    ---------------------------------------------

    the phrase data of the example PV installation contains at least the objects of the hand made
    sample api/phrase_data/phrase_data_pv_install.json; the use case is user data, so the objects are compared by
    their names and never by their database ids (docs/llm/json_structure.md "Use case files")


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

    Copyright (c) 1995-2026 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\unit_read;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::EXPORT . 'phrase_data.php';
include_once paths::MODEL_IMPORT . 'convert_csv.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'phrase_data_walks.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::CONST . 'triple_names.php';
include_once test_paths::CONST . 'word_names.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\cfg\export\phrase_data;
use Zukunft\ZukunftCom\main\php\cfg\import\convert_csv;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\phrase_data_walks;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class phrase_data_read_tests
{

    // the separator of the parts of a triple or value key e.g. "PV|is an acronym for|photovoltaic"
    const string KEY_SEP = '|';
    // the context and the source of the conversion of the sample csv of a bank statement (import_tests)
    const string CSV_CONTEXT = triple_names::PARENT_PORTFOLIO;
    const string CSV_SOURCE = 'bank statement 040270501213 of 06.02.26';
    // the json fields of the objects that the phrase data contains without the results
    const array OBJECT_FIELDS = [
        json_fields::WORDS,
        json_fields::TRIPLES,
        json_fields::FORMULAS,
        json_fields::SOURCES,
        json_fields::VALUES
    ];
    // the json fields of the lists of a hand made sample whose ids are the ids of the database
    const array SAMPLE_ID_FIELDS = [
        json_fields::SELECTION,
        json_fields::WORDS,
        json_fields::TRIPLES,
        json_fields::FORMULAS,
        json_fields::SOURCES,
        json_fields::VALUES
    ];
    // a json text with an id in a description, which is not an id of the json, and the paths of its two ids
    const string SAMPLE_ID_TEXT = '{"words": [{"id": 1, "name": "a"}, {"id": 2, "description": "the \"id\": 3"}]}';
    const string SAMPLE_ID_FIRST = 'words/0/id';
    const string SAMPLE_ID_SECOND = 'words/1/id';
    const string SAMPLE_ID_UPDATED = '{"words": [{"id": 1, "name": "a"}, {"id": 7, "description": "the \"id\": 3"}]}';
    // a json text with more ids in the text than in the json e.g. of a json that cannot be read
    const string SAMPLE_ID_BROKEN = '{"words": [{"id": 1}, {"id": 2';
    // the German name and description of two words of the PV installation (solution_prio.json)
    const string ANNUAL_DE = 'jährlich';
    const string ANNUAL_COM_DE = 'über ein Jahr gemessen';
    const string GROSS_DE = 'brutto';
    // the German name of a word that the scripts of the calculator page find by its English name
    const string CONFIDENCE_DE = 'Konfidenz';
    // the one source of the PV installation with a German name (pv_lifetime_balance.json)
    const string ORIENTATION_SOURCE = 'Orientation yield table, 30° tilt: S 100 %, SE/SW 95 %, E/W 82 %, N 59 %';
    const string ORIENTATION_SOURCE_DE = 'Ertragstabelle nach Ausrichtung, 30° Neigung: S 100 %, SO/SW 95 %, O/W 82 %, N 59 %';

    function run(test_cleanup $t): void
    {
        global $sys;

        // init
        $lib = new library();
        $phd = new phrase_data();
        $msg = new user_message($t->usr1);
        $t->name = 'phrase data read db->';

        // start the test section (ts)
        $ts = 'db read phrase data ';
        $t->header($ts);

        // the use case objects are selected by name, because their ids follow the import order
        $test_name = 'the example PV installation of the sample is loaded';
        $sample = json_decode(file_get_contents(test_files::PHRASE_DATA_PV_INSTALL), true);
        $phr = new phrase($t->usr1);
        $phr->load_by_name(triple_names::EXAMPLE_PV_INSTALLATION, $msg);
        $t->assert_msg($test_name, $msg);
        $msg->reset();

        // the sample is the expected minimum of the from walk: the answer may contain more objects
        // than the sample e.g. the other values of a walked triple, but never less, and the overhead
        // is limited by the test tolerance of the configuration
        $t->subheader($ts . 'from walk of the example PV installation');
        $test_name = 'the phrase data contains every word of the sample';
        // with the results, so that the written actual file has the numbers of the calculator editor
        $vars = $phd->export_json($phr->id(), phrase_data_walks::FROM, true, $msg);
        $t->write_api_actual_file(test_files::PHRASE_DATA_PV_INSTALL, $vars);
        $test_name = 'the sample has the database id of each object';
        $t->assert_sample_ids($test_name, test_files::PHRASE_DATA_PV_INSTALL, $this->sample_id_changes($t, $sample, $vars));
        $test_name = 'the phrase data contains every word of the sample';
        $names = $this->names($vars[json_fields::WORDS] ?? []);
        $t->assert_contains($test_name, $names, $this->names($sample[json_fields::WORDS]), $t::TIMEOUT_LIMIT_IMPORT);
        $t->assert_msg($test_name, $msg);
        $msg->reset();
        $test_name = '... with the description of each word';
        $descriptions = $this->descriptions($vars[json_fields::WORDS] ?? []);
        $t->assert_contains($test_name, $descriptions, $this->descriptions($sample[json_fields::WORDS]));
        $test_name = '... every triple';
        $trp_keys = $this->triple_keys($vars[json_fields::TRIPLES] ?? []);
        $t->assert_contains($test_name, $trp_keys, $this->triple_keys($sample[json_fields::TRIPLES]));
        // negative: the walk follows only the calculator triples, not the general triples of a row phrase
        $test_name = '... but not a general triple of a row phrase';
        $trp_names = $this->names($vars[json_fields::TRIPLES] ?? []);
        $t->assert_contains_not($test_name, $trp_names, [triple_names::COAL_ELECTRICITY]);
        $test_name = '... every formula';
        $frm_names = $this->names($vars[json_fields::FORMULAS] ?? []);
        $t->assert_contains($test_name, $frm_names, $this->names($sample[json_fields::FORMULAS]));
        $test_name = '... every source';
        $src_names = $this->names($vars[json_fields::SOURCES] ?? []);
        $t->assert_contains($test_name, $src_names, $this->names($sample[json_fields::SOURCES]));
        $test_name = '... every value';
        $val_keys = $this->value_keys($vars[json_fields::VALUES] ?? []);
        $t->assert_contains($test_name, $val_keys, $this->value_keys($sample[json_fields::VALUES]));
        $test_name = '... with the description of each value';
        $val_descriptions = $this->value_descriptions($vars[json_fields::VALUES] ?? []);
        $t->assert_contains($test_name, $val_descriptions, $this->value_descriptions($sample[json_fields::VALUES]));
        // the values are exported without a reload, so the walk sets the source of each value
        $test_name = '... with the source of each value';
        $val_sources = $this->value_sources($vars[json_fields::VALUES] ?? []);
        $t->assert_contains($test_name, $val_sources, $this->value_sources($sample[json_fields::VALUES]));
        // negative: neither a value without source nor a value whose source the list has not loaded names an empty one
        $test_name = '... but never an empty source';
        $empty_sources = $this->count_empty_field($vars[json_fields::VALUES] ?? [], json_fields::SOURCE_NAME);
        $t->assert($test_name, $empty_sources, 0);
        $test_name = '... and the database id of each object';
        $objects = $this->objects($vars);
        $without_id = $this->names_without_id($objects);
        $t->assert($test_name, $without_id, []);
        $test_name = '... and not much more objects than the sample';
        $max_count = $this->max_object_count($sample);
        $obj_count = count($objects);
        $t->assert_max($test_name, $max_count, $obj_count);
        $test_name = 'the header names the type of the data';
        $type = $vars[json_fields::TYPE_NAME] ?? '';
        $t->assert($test_name, $type, $lib->class_to_api_route(phrase_data::class));
        $test_name = '... and the requested phrase as the selection';
        $selection = $this->names($vars[json_fields::SELECTION] ?? []);
        $t->assert($test_name, $selection, [triple_names::EXAMPLE_PV_INSTALLATION]);
        $test_name = '... and the results because they are requested';
        $t->assert_key_exists($test_name, json_fields::RESULTS, $vars);
        // the results are exported without a reload, so their list load sets their phrases and the walk their formula
        $test_name = '... and each exported result names its phrases';
        $res_objs = $vars[json_fields::RESULTS] ?? [];
        $without_words = $this->count_without_field($res_objs, json_fields::WORDS);
        $t->assert($test_name, $without_words, 0);
        $test_name = '... and the formula that has created it';
        $without_frm = $this->count_without_field($res_objs, json_fields::FORMULA_NAME);
        $t->assert($test_name, $without_frm, 0);
        // the context selects the operands, so that e.g. the calculator can list the values that a result uses
        $test_name = '... and its context';
        $without_ctx = $this->count_without_field($res_objs, json_fields::CONTEXT);
        $t->assert($test_name, $without_ctx, 0);
        // negative: a client resolves the phrase names by the data, so no name of a result is unknown
        $test_name = '... whose phrases are all part of the data';
        $phr_names = array_merge(
            $this->names($vars[json_fields::WORDS] ?? []),
            $this->names($vars[json_fields::TRIPLES] ?? []));
        $t->assert($test_name, $this->result_names_not_in($res_objs, $phr_names), []);
        // the phrases are collected in several steps, of which each loads only the missing phrases
        $test_name = '... like the phrases that each triple is built from';
        $sides = $this->triple_sides($vars[json_fields::TRIPLES] ?? []);
        $t->assert($test_name, array_values(array_diff($sides, $phr_names)), []);
        // negative: a phrase found by more than one step is not added twice
        $test_name = '... and no phrase is part of the data twice';
        $wrd_ids = array_column($vars[json_fields::WORDS] ?? [], json_fields::ID);
        $trp_ids = array_column($vars[json_fields::TRIPLES] ?? [], json_fields::ID);
        $doubles = count($wrd_ids) - count(array_unique($wrd_ids)) + count($trp_ids) - count(array_unique($trp_ids));
        $t->assert($test_name, $doubles, 0);
        // negative: no result of another page e.g. the stored result of a use case value of a walked phrase
        $test_name = '... and that names the requested phrase';
        $other_res = $this->values_by_phrase($res_objs, triple_names::EXAMPLE_PV_INSTALLATION, false);
        $t->assert($test_name, $this->value_keys($other_res), []);

        $this->run_language($t, $phr, $vars);

        $t->subheader($ts . 'from walk of a repeated input');
        $test_name = 'the phrase data of a repeated input contains its instances';
        $phr_split = new phrase($t->usr1);
        $phr_split->load_by_name(triple_names::EXAMPLE_PORTFOLIO_SPLIT, $msg);
        $split_vars = $phd->export_json($phr_split->id(), phrase_data_walks::FROM, false, $msg);
        // read before the assert, which starts the next section of the time report
        $split_times = $sys->times->section_report();
        $split_sample = json_decode(file_get_contents(test_files::PHRASE_DATA_PORTFOLIO_SPLIT), true);
        $split_ids = $this->sample_id_changes($t, $split_sample, $split_vars);
        $split_names = $this->names($split_vars[json_fields::TRIPLES] ?? []);
        $t->assert_contains($test_name, $split_names, [triple_names::FIRST_CHILD_PORTFOLIO_INSTANCE], $t::TIMEOUT_LIMIT_IMPORT);
        $t->assert_msg($test_name, $msg);
        $msg->reset();
        $test_name = 'the sample of the portfolio split has the database id of each object';
        $t->assert_sample_ids($test_name, test_files::PHRASE_DATA_PORTFOLIO_SPLIT, $split_ids);
        // negative: the instances are only added for the page that has the repeated input
        $test_name = '... but a page without the repeated input does not';
        $t->assert_contains_not($test_name, $trp_names, [triple_names::FIRST_CHILD_PORTFOLIO_INSTANCE]);
        // a slow phrase data names in the time report which part of it takes the time besides the database
        $test_name = 'the time report of the phrase data names the walk';
        $t->assert_text_contains($test_name, $split_times, system_time_type::PHRASE_DATA_WALK);
        $test_name = '... and the completion of the phrases';
        $t->assert_text_contains($test_name, $split_times, system_time_type::PHRASE_DATA_PHRASES);
        $test_name = '... and the json of the answer';
        $t->assert_text_contains($test_name, $split_times, system_time_type::PHRASE_DATA_EXPORT);

        $t->subheader($ts . 'from walk of a page independent table');
        $test_name = 'the phrase data of a page independent table contains the results of its rows';
        $split_res_vars = $phd->export_json($phr_split->id(), phrase_data_walks::FROM, true, $msg);
        $split_res = $split_res_vars[json_fields::RESULTS] ?? [];
        $row_res = $this->values_by_phrase($split_res, triple_names::UNIT_VALUE, true);
        $t->assert_true($test_name, count($row_res) > 0);
        $msg->reset();
        // negative: a page without such a table has only the results of its own phrase
        $test_name = '... but a page without such a table does not';
        $other_row_res = $this->values_by_phrase($res_objs, triple_names::UNIT_VALUE, true);
        $t->assert($test_name, $this->value_keys($other_row_res), []);
        // the count of a row is limited by its original quantity, a value of plain words only
        $test_name = 'the phrase data of a page independent table contains the values of its rows';
        $split_vals = $split_res_vars[json_fields::VALUES] ?? [];
        $row_vals = $this->values_by_phrase($split_vals, word_names::LISP, true);
        $t->assert($test_name, count($this->values_by_phrase($row_vals, word_names::ORIGINAL, true)), 1);
        // negative: a page without such a table has no value of these rows
        $test_name = '... but a page without such a table does not';
        $other_row_vals = $this->values_by_phrase($vars[json_fields::VALUES] ?? [], word_names::LISP, true);
        $t->assert($test_name, $this->value_keys($other_row_vals), []);

        // the csv of the rates states a rate per 1 or 100 units of the foreign currency (fx_rate_convention.json)
        $t->subheader($ts . 'from walk of a page with exchange rates');
        $test_name = 'the phrase data of a page with a rate in CHF per DKK contains the quotation unit of DKK';
        $qu_vals = $this->values_by_phrase($split_vals, triples::QUOTATION_UNIT, true);
        $dkk_qu_vals = $this->values_by_phrase($qu_vals, word_names::DKK, true);
        $dkk_numbers = array_map(fn(array $val) => (string)($val[json_fields::NUMBER] ?? ''), $dkk_qu_vals);
        $t->assert($test_name, $dkk_numbers, ['100']);
        // negative: a page without an exchange rate has no quotation unit
        $test_name = '... but a page without a rate does not';
        $other_qu_vals = $this->values_by_phrase($vars[json_fields::VALUES] ?? [], triples::QUOTATION_UNIT, true);
        $t->assert($test_name, $this->value_keys($other_qu_vals), []);

        // the import file is the expected minimum of the walk of a phrase with own columns: the
        // definition of its table, its rows with their abbreviations, parents, values and sources
        $t->subheader($ts . 'from walk of a phrase with own columns');
        $test_name = 'the phrase data of an own table contains every word of its import file';
        $tbl_sample = json_decode(file_get_contents(files::TABLE_EDITOR_SAMPLE_FILE), true);
        $phr_tbl = new phrase($t->usr1);
        $phr_tbl->load_by_name($tbl_sample[json_fields::SELECTION][0] ?? '', $msg);
        $tbl_vars = $phd->export_json($phr_tbl->id(), phrase_data_walks::FROM, true, $msg);
        $t->write_api_actual_file(test_files::PHRASE_DATA_TABLE_EDITOR, $tbl_vars);
        // a word of an expression that is also a formula e.g. prior is part of the data as the formula
        $tbl_frm_names = $this->names($tbl_vars[json_fields::FORMULAS] ?? []);
        $tbl_wrd_names = array_merge($this->names($tbl_vars[json_fields::WORDS] ?? []), $tbl_frm_names);
        $t->assert_contains($test_name, $tbl_wrd_names, $this->names($tbl_sample[json_fields::WORDS]), $t::TIMEOUT_LIMIT_IMPORT);
        $t->assert_msg($test_name, $msg);
        $msg->reset();
        $test_name = '... every triple, also the rows below the phrase';
        $tbl_trp_keys = $this->triple_keys($tbl_vars[json_fields::TRIPLES] ?? []);
        $t->assert_contains($test_name, $tbl_trp_keys, $this->triple_keys($tbl_sample[json_fields::TRIPLES]));
        $test_name = '... every formula';
        $t->assert_contains($test_name, $tbl_frm_names, $this->names($tbl_sample[json_fields::FORMULAS]));
        $test_name = '... every source';
        $t->assert_contains($test_name, $this->names($tbl_vars[json_fields::SOURCES] ?? []), $this->names($tbl_sample[json_fields::SOURCES]));
        $test_name = '... every value, also of the parent rows';
        $t->assert_contains($test_name, $this->value_keys($tbl_vars[json_fields::VALUES] ?? []), $this->value_keys($tbl_sample[json_fields::VALUES]));
        // negative: the walk stops at the table keywords, which every table definition links to
        $test_name = '... and not much more objects than the import file';
        $t->assert_max($test_name, $this->max_object_count($tbl_sample), count($this->objects($tbl_vars)));
        $test_name = '... with a parent row';
        $tbl_trp_names = $this->names($tbl_vars[json_fields::TRIPLES] ?? []);
        $t->assert_contains($test_name, $tbl_trp_names, [triple_names::ABB_ELECTRIFICATION]);
        // negative: the rows are added only for the phrase with own columns
        $test_name = '... but a page without own columns has none of these rows';
        $t->assert_contains_not($test_name, $trp_names, [triple_names::ABB_ELECTRIFICATION]);
        // negative: the walk of a triple ends before its word, because e.g. sector is shared by every page
        $test_name = '... and none of the triples of the word that the phrase is built from';
        $t->assert_contains_not($test_name, $tbl_trp_names, [triple_names::PUBLIC_SECTOR]);
        // negative: export is only a side of the keyword export (system), so the formula that the PV page assigns to it is not added
        $test_name = '... and no formula of a word that only names a triple';
        $t->assert_contains_not($test_name, $tbl_frm_names, [formula_names::DELIVERED_ELECTRICITY]);

        // a text of a calculator page names its sources by a placeholder, also a source of which the page has no
        // value e.g. the press release of the sale of Robotics in an argument of the ABB share decision
        $t->subheader($ts . 'from walk of a page whose texts name sources');
        $test_name = 'the phrase data of the ABB share decision contains every source that a text names';
        $phr_abb = new phrase($t->usr1);
        $phr_abb->load_by_name(triple_names::ABB_SHARE_DECISION, $msg);
        $abb_vars = $phd->export_json($phr_abb->id(), phrase_data_walks::FROM, false, $msg);
        $abb_src_names = $this->names($abb_vars[json_fields::SOURCES] ?? []);
        $abb_text_src_names = $this->text_source_names($abb_vars);
        $t->assert_contains($test_name, $abb_src_names, $abb_text_src_names, $t::TIMEOUT_LIMIT_IMPORT);
        $t->assert_msg($test_name, $msg);
        $msg->reset();
        $test_name = '... also one of which the page has no value';
        $abb_val_src_names = $this->value_source_names($abb_vars[json_fields::VALUES] ?? []);
        $t->assert_true($test_name, array_diff($abb_text_src_names, $abb_val_src_names) != []);
        // negative: no other source of the database e.g. one of the use case file that neither a text nor a value names
        $test_name = '... but no source that neither a text nor a value names';
        $other_src_names = array_values(array_diff($abb_src_names, $abb_text_src_names, $abb_val_src_names));
        $t->assert($test_name, $other_src_names, []);
        // the page phrase is a kind of decision of the ABB share, so the walk adds the values of its from side
        $test_name = 'the phrase data of the ABB share decision contains the values of the share e.g. the price';
        $abb_file = json_decode(file_get_contents(files::SHARE_BUY_SELL_ABB_FILE), true);
        $abb_file_vals = $abb_file[json_fields::VALUES] ?? [];
        $abb_vals = $abb_vars[json_fields::VALUES] ?? [];
        $abb_share_keys = $this->value_keys($this->values_by_phrase($abb_file_vals, triple_names::ABB_SHARE, true));
        $abb_val_keys = $this->value_keys($abb_vals);
        $t->assert_contains($test_name, $abb_val_keys, $abb_share_keys);
        // negative: no value of another triple of the shared word ABB e.g. a row of the table editor sample
        $test_name = '... but no value of another phrase of ABB';
        $abb_other_vals = $this->values_by_phrase($abb_vals, triple_names::ABB_ELECTRIFICATION, true);
        $t->assert($test_name, $abb_other_vals, []);

        // the format of a csv as phrases is a use case file, whose definition convert_csv reads from the database by
        // the walk of the format phrase, so the import file is the expected minimum of the walk (docs/json_structure.md
        // "csv format")
        $t->subheader($ts . 'from walk of a csv format');
        $test_name = 'the phrase data of a csv format contains every triple of its import file';
        $fmt_file = json_decode(file_get_contents(files::BANK_POSITION_CSV_FILE), true);
        $fmt_name = $fmt_file[json_fields::SELECTION][0] ?? '';
        $phr_fmt = new phrase($t->usr1);
        $phr_fmt->load_by_name($fmt_name, $msg);
        $fmt_vars = $phd->export_json($phr_fmt->id(), phrase_data_walks::FROM, false, $msg);
        $fmt_trp_keys = $this->triple_keys($fmt_vars[json_fields::TRIPLES] ?? []);
        // the missing triples by name, because the diff of two long sorted lists shows only the end of the longer one
        $missing_keys = array_values(array_diff($this->triple_keys($fmt_file[json_fields::TRIPLES]), $fmt_trp_keys));
        $t->assert($test_name, $missing_keys, [], $t::TIMEOUT_LIMIT_IMPORT);
        $t->assert_msg($test_name, $msg);
        $msg->reset();
        $test_name = '... and every value template';
        $fmt_val_keys = $this->value_keys($fmt_vars[json_fields::VALUES] ?? []);
        $t->assert_contains($test_name, $fmt_val_keys, $this->value_keys($fmt_file[json_fields::VALUES]));
        $test_name = 'convert_csv converts the sample csv with the exported definition to the values of the import file';
        $csv_txt = file_get_contents(test_files::IMPORT_PORTFOLIO_CSV_SAMPLE);
        $db_csv_json = $this->csv_json($fmt_vars, $fmt_name, $csv_txt, $msg);
        $file_csv_json = $this->csv_json($fmt_file, $fmt_name, $csv_txt, $msg);
        $db_csv_vals = $this->csv_values($db_csv_json);
        $file_csv_vals = $this->csv_values($file_csv_json);
        $t->assert($test_name, $db_csv_vals, $file_csv_vals, $t::TIMEOUT_LIMIT_FILE);
        $t->assert_msg($test_name, $msg);
        $msg->reset();
        // the triples too, because e.g. a missing "is part of" of each position changes no value; at least those of the
        // file, because the exported definition has also the is a links of other pages between its phrases e.g. stock
        // price is a price, which the conversion writes as a declared triple between two used phrases
        $test_name = '... and to at least the triples of the import file';
        $db_csv_trp_keys = $this->triple_keys($db_csv_json[json_fields::TRIPLES] ?? []);
        $file_csv_trp_keys = $this->triple_keys($file_csv_json[json_fields::TRIPLES] ?? []);
        $t->assert_contains($test_name, $db_csv_trp_keys, $file_csv_trp_keys);
        // negative: the export of a page that is no csv format has no triple to the keywords of a format
        $test_name = '... but the export of a page is no csv format';
        $no_fmt_ok = new convert_csv()->set_format($split_vars, triple_names::EXAMPLE_PORTFOLIO_SPLIT, $msg);
        $t->assert($test_name, $no_fmt_ok, false);
        $msg->reset();

        $t->subheader($ts . 'value walk of the example PV installation');
        $test_name = 'the value walk contains every value of the sample that names the phrase';
        $val_vars = $phd->export_json($phr->id(), phrase_data_walks::VALUE, false, $msg);
        $val_keys = $this->value_keys($val_vars[json_fields::VALUES] ?? []);
        $phr_vals = $this->values_by_phrase($sample[json_fields::VALUES], triple_names::EXAMPLE_PV_INSTALLATION, true);
        $t->assert_contains($test_name, $val_keys, $this->value_keys($phr_vals), $t::TIMEOUT_LIMIT_IMPORT);
        $t->assert_msg($test_name, $msg);
        $msg->reset();
        $test_name = '... and only values that name the phrase';
        $walk_vals = $val_vars[json_fields::VALUES] ?? [];
        $other_vals = $this->values_by_phrase($walk_vals, triple_names::EXAMPLE_PV_INSTALLATION, false);
        $other_keys = $this->value_keys($other_vals);
        $t->assert($test_name, $other_keys, []);
        // negative: a value of the sample without the phrase e.g. a yield factor is not part of the value walk
        $test_name = '... but not the values of the sample without the phrase';
        $sample_other = $this->values_by_phrase($sample[json_fields::VALUES], triple_names::EXAMPLE_PV_INSTALLATION, false);
        $t->assert_contains_not($test_name, $val_keys, $this->value_keys($sample_other));
        // negative: the results are only added on request, because they are calculated data
        $test_name = '... and no results because they are not requested';
        $t->assert_key_not_exists($test_name, json_fields::RESULTS, $val_vars);

        $test_name = 'the received api json is written next to the expected file';
        $actual_name = basename($t->api_actual_path(test_files::PHRASE_DATA_PV_INSTALL));
        $t->assert($test_name, $actual_name,
            test_files::PHRASE_DATA_PV_INSTALL_NAME . test_files::API_ACTUAL_SUFFIX . test_files::JSON);
        // negative: a file without extension gets only the suffix and no extension
        $test_name = '... and a file without extension gets no extension';
        $no_ext_path = test_paths::API_PHRASE_DATA_RES . test_files::PHRASE_DATA_PV_INSTALL_NAME;
        $no_ext_name = basename($t->api_actual_path($no_ext_path));
        $t->assert($test_name, $no_ext_name, test_files::PHRASE_DATA_PV_INSTALL_NAME . test_files::API_ACTUAL_SUFFIX);

        // the ids of a hand made sample are updated in its text, so that everything else stays as it is
        $test_name = 'an id of a sample is replaced in its text';
        $id_text = $t->sample_with_ids(self::SAMPLE_ID_TEXT, [self::SAMPLE_ID_SECOND => 7]);
        $t->assert($test_name, $id_text, self::SAMPLE_ID_UPDATED);
        $test_name = '... by the path of the id in the json';
        $t->assert($test_name, $t->sample_id_path(json_fields::WORDS, 1), self::SAMPLE_ID_SECOND);
        // negative: without a new id the text stays as it is, also the id named in a description
        $test_name = '... and without a new id the text stays as it is';
        $t->assert($test_name, $t->sample_with_ids(self::SAMPLE_ID_TEXT, []), self::SAMPLE_ID_TEXT);
        // negative: a text whose ids cannot be matched to its json is not updated
        $test_name = 'a sample that cannot be read gets no new ids';
        $t->assert($test_name, $t->sample_with_ids(self::SAMPLE_ID_BROKEN, [self::SAMPLE_ID_FIRST => 7]), '');
        // the database id is found by the name, the link of a triple or the phrases of a value
        $test_name = 'a sample word with another id gets the id of the database';
        $id_sample = [json_fields::WORDS => [[json_fields::ID => 1, json_fields::NAME => word_names::ZH]]];
        $id_vars = [json_fields::WORDS => [[json_fields::ID => 2, json_fields::NAME => word_names::ZH]]];
        $t->assert($test_name, $this->sample_id_changes($t, $id_sample, $id_vars), [self::SAMPLE_ID_FIRST => 2]);
        // negative: a sample with the ids of the database has nothing to update
        $test_name = '... but a word with the id of the database keeps it';
        $t->assert($test_name, $this->sample_id_changes($t, $id_vars, $id_vars), []);

        // negative: a phrase that does not exist has no data and the user is told why
        $test_name = 'the phrase data of a missing phrase is empty';
        $missing_vars = $phd->export_json(triple_names::MISSING_PHRASE_ID, phrase_data_walks::DEFAULT, false, $msg);
        $missing_times = $sys->times->section_report();
        $t->assert($test_name, $missing_vars, []);
        $test_name = '... so its time report names no part of the phrase data';
        $t->assert_text_not_contains($test_name, $missing_times, system_time_type::PHRASE_DATA_WALK);
        $test_name = '... and names the missing phrase id';
        $t->assert_msg_false($test_name, $msg, (string)triple_names::MISSING_PHRASE_ID);
        $msg->reset();

        // the tooltip of a phrase is its description, so a description lost by a later import is
        // reported here by its name and not only as one changed line of a page snapshot
        $t->subheader($ts . 'descriptions of the imported phrases');
        $test_name = 'each word with a description in an import file keeps a description';
        $wrd_lst = new word_list($t->usr1);
        $t->assert($test_name, $this->names_without_description($wrd_lst, json_fields::WORDS, $msg), []);
        $test_name = 'each triple with a description in an import file keeps a description';
        $trp_lst = new triple_list($t->usr1);
        $t->assert($test_name, $this->names_without_description($trp_lst, json_fields::TRIPLES, $msg), []);
        // negative: the check would find a name that has no description
        $test_name = 'the check of the descriptions finds a word without a description';
        $no_desc = new word($t->usr1);
        $no_desc->set_name(word_names::LISP);
        $no_lst = new word_list($t->usr1);
        $no_lst->add($no_desc);
        $t->assert($test_name, $this->without_description([word_names::LISP], $no_lst), [word_names::LISP]);
    }

    /**
     * the phrase data of the example PV installation in German as the calculator page with q=de gets it: the names
     * and descriptions in German and each reference with the German name, but a name that the scripts of the page
     * find by its name in English (docs/json_structure.md "Language")
     *
     * @param test_cleanup $t the test environment with the test users
     * @param phrase $phr the example PV installation
     * @param array $vars the phrase data of the example PV installation in the default language
     * @return void
     */
    private function run_language(test_cleanup $t, phrase $phr, array $vars): void
    {
        $phd = new phrase_data();
        $t->subheader('db read phrase data from walk of the example PV installation in German');
        $msg_de = new user_message($t->usr1); // the message of a request with q=de
        $msg_de->lan_id = languages::TRANSLATE_ID;
        // the export in German writes a warning for each name without translation, which are closed again below
        $msg_adm = new user_message($t->usr_admin); // the admin who closes the warnings
        $log_id_before = $t->newest_open_log_id($msg_adm);

        $test_name = 'the German phrase data has the German names of the words';
        $vars_de = $phd->export_json($phr->id(), phrase_data_walks::FROM, true, $msg_de);
        $names_de = $this->names($vars_de[json_fields::WORDS] ?? []);
        $t->assert_contains($test_name, $names_de, [self::ANNUAL_DE, self::GROSS_DE], $t::TIMEOUT_LIMIT_IMPORT);
        $t->assert_msg($test_name, $msg_de);
        $msg_de->reset();
        $test_name = '... with the German description';
        $descriptions_de = $this->descriptions($vars_de[json_fields::WORDS] ?? []);
        $t->assert_contains($test_name, $descriptions_de, [self::ANNUAL_DE . self::KEY_SEP . self::ANNUAL_COM_DE]);
        // negative: each word is named once, so the English name of a translated word is gone
        $test_name = '... and not the English names';
        $t->assert_contains_not($test_name, $names_de, [word_names::ANNUAL, word_names::GROSS]);
        $test_name = '... but the English name of a word that the scripts find by its name';
        $t->assert_contains($test_name, $names_de, [words::CONFIDENCE]);
        // negative: the German name of such a word is not used
        $test_name = '... and not its German name';
        $t->assert_contains_not($test_name, $names_de, [self::CONFIDENCE_DE]);
        $test_name = '... and the triples name their phrases by the German names';
        $sides_de = $this->triple_sides($vars_de[json_fields::TRIPLES] ?? []);
        $t->assert_contains($test_name, $sides_de, [self::ANNUAL_DE, self::GROSS_DE]);
        // negative: no triple names a word by the English name, which the data no longer has
        $test_name = '... and not by the English names';
        $t->assert_contains_not($test_name, $sides_de, [word_names::ANNUAL, word_names::GROSS]);
        // negative: a client resolves the phrase names by the data, so no name of a result is unknown also in German
        $test_name = '... and the phrases of each result are part of the German data';
        $phr_names_de = array_merge($names_de, $this->names($vars_de[json_fields::TRIPLES] ?? []));
        $t->assert($test_name, $this->result_names_not_in($vars_de[json_fields::RESULTS] ?? [], $phr_names_de), []);
        // a source with a German name is named by it e.g. the orientation table of the PV installation
        $test_name = '... and a source with a German name by it';
        $src_names_de = $this->names($vars_de[json_fields::SOURCES] ?? []);
        $t->assert_contains($test_name, $src_names_de, [self::ORIENTATION_SOURCE_DE]);
        // negative: the English name of the translated source is gone
        $test_name = '... and not by its English name';
        $t->assert_contains_not($test_name, $src_names_de, [self::ORIENTATION_SOURCE]);
        // the other sources of the PV installation have no German name, so they keep their English names
        $test_name = '... and the sources without German name by their English names';
        $src_names = $this->names($vars[json_fields::SOURCES] ?? []);
        $t->assert($test_name, array_values(array_diff($src_names_de, [self::ORIENTATION_SOURCE_DE])),
            array_values(array_diff($src_names, [self::ORIENTATION_SOURCE])));
        // negative: no value names a source that the German data does not have
        $test_name = '... and each value names a source of the German data';
        $val_src_names_de = $this->value_source_names($vars_de[json_fields::VALUES] ?? []);
        $t->assert($test_name, array_values(array_diff($val_src_names_de, $src_names_de)), []);

        // negative: the request in the default language is unchanged
        $test_name = 'the English phrase data has no German name';
        $t->assert_contains_not($test_name, $this->names($vars[json_fields::WORDS] ?? []), [self::ANNUAL_DE, self::GROSS_DE]);
        $test_name = '... but the English names';
        $t->assert_contains($test_name, $this->names($vars[json_fields::WORDS] ?? []), [word_names::ANNUAL, word_names::GROSS]);

        // closed here and not only by the cleanup at the end of the write tests, because a run that stops before
        // its database recreate would leave them to the read tests of the next run (sys_log_read_tests)
        $test_name = 'the warnings of the names without translation of the German phrase data are closed again';
        $t->close_missing_since($log_id_before, $msg_adm);
        $open_cnt = count($t->open_missing_since($log_id_before, $msg_adm));
        $t->assert($test_name, $open_cnt, 0, $t::TIMEOUT_LIMIT_DB, $msg_adm->text());
        $msg_adm->reset();
    }

    /**
     * @param array $objects the json of triples
     * @return array the sorted names of the from and to phrases of the triples, each once
     */
    private function triple_sides(array $objects): array
    {
        $result = [];
        foreach ($objects as $obj) {
            foreach ([json_fields::EX_FROM, json_fields::EX_TO] as $fld) {
                $name = $obj[$fld] ?? '';
                if ($name != '' and !in_array($name, $result)) {
                    $result[] = $name;
                }
            }
        }
        sort($result);
        return $result;
    }

    /**
     * @param word_list|triple_list $lst an empty list to load the phrases of the import files
     * @param string $field the json field of the phrases in an import file
     * @param user_message $msg to report a problem of the load
     * @return array the sorted names that an import file describes, but that have no description in the database
     */
    private function names_without_description(word_list|triple_list $lst, string $field, user_message $msg): array
    {
        $names = [];
        // only the files of the db setup, because a word of a base data file that is not imported
        // can be in the database by another file without a description
        foreach (files::SAMPLE_VIEW_DATA_FILES as $filename) {
            $json = json_decode(file_get_contents($filename), true);
            foreach ($json[$field] ?? [] as $obj) {
                if (($obj[json_fields::DESCRIPTION] ?? '') != '' and ($obj[json_fields::NAME] ?? '') != '') {
                    $names[$obj[json_fields::NAME]] = $obj[json_fields::NAME];
                }
            }
        }
        $lst->load_by_names(array_values($names), $msg);
        return $this->without_description(array_values($names), $lst);
    }

    /**
     * @param array $names the names that should have a description
     * @param word_list|triple_list $lst the phrases as loaded from the database
     * @return array the sorted names that are in the list without a description; a name that the list does not have is reported by the import tests
     */
    private function without_description(array $names, word_list|triple_list $lst): array
    {
        $result = [];
        foreach ($lst->lst() as $phr) {
            if (in_array($phr->name(), $names) and ($phr->get_description() ?? '') == '') {
                $result[] = $phr->name();
            }
        }
        sort($result);
        return $result;
    }

    /**
     * @param array $sample the json of the expected minimal phrase data
     * @return int the max number of objects that the answer may have, the objects of the sample plus the test tolerance
     */
    private function max_object_count(array $sample): int
    {
        global $cfg;
        $tolerance = $cfg->get_by([words::TEST, words::TOLERANCE, words::PERCENT], def::FALLBACK_TEST_TOLERANCE);
        $count = count($this->objects($sample));
        return (int)floor($count * (1 + $tolerance));
    }

    /**
     * @param array $vars the json of the phrase data
     * @return array the words, triples, formulas, sources and values of the data in one list
     */
    private function objects(array $vars): array
    {
        $result = [];
        foreach (self::OBJECT_FIELDS as $fld) {
            $result = array_merge($result, $vars[$fld] ?? []);
        }
        return $result;
    }

    /**
     * @param array $objects the json of values
     * @return array the sorted phrase names and the description of each value with a description
     */
    private function value_descriptions(array $objects): array
    {
        $result = [];
        foreach ($objects as $obj) {
            if (array_key_exists(json_fields::DESCRIPTION, $obj)) {
                $phr_names = $obj[json_fields::WORDS] ?? [];
                sort($phr_names);
                $result[] = implode(self::KEY_SEP, $phr_names) . self::KEY_SEP . $obj[json_fields::DESCRIPTION];
            }
        }
        sort($result);
        return $result;
    }

    /**
     * @param array $objects the json of values
     * @return array the sorted phrase names and the source name of each value with a source
     */
    private function value_sources(array $objects): array
    {
        $result = [];
        foreach ($objects as $obj) {
            if (array_key_exists(json_fields::SOURCE_NAME, $obj)) {
                $phr_names = $obj[json_fields::WORDS] ?? [];
                sort($phr_names);
                $result[] = implode(self::KEY_SEP, $phr_names) . self::KEY_SEP . $obj[json_fields::SOURCE_NAME];
            }
        }
        sort($result);
        return $result;
    }

    /**
     * @param array $values the json of values
     * @param string $phr_name the name of a phrase e.g. example PV installation
     * @param bool $with_phrase true for the values that name the phrase, false for the other values
     * @return array the values that name resp. do not name the phrase
     */
    private function values_by_phrase(array $values, string $phr_name, bool $with_phrase): array
    {
        $result = [];
        foreach ($values as $val) {
            if (in_array($phr_name, $val[json_fields::WORDS] ?? []) == $with_phrase) {
                $result[] = $val;
            }
        }
        return $result;
    }

    /**
     * @param test_cleanup $t the test environment that names the path of an id
     * @param array $sample the json of a hand made sample with database ids e.g. of phrase_data_pv_install.json
     * @param array $vars the phrase data of the same phrase from the database
     * @return array the id of the database by the path of each id of the sample that differs e.g.
     *               ["words/3/id" => 134]; an object whose key is not unique in the sample or in the database keeps
     *               its id, because its object of the database cannot be told
     */
    private function sample_id_changes(test_cleanup $t, array $sample, array $vars): array
    {
        $result = [];
        foreach (self::SAMPLE_ID_FIELDS as $fld) {
            $objects = $sample[$fld] ?? [];
            $db_ids = $this->ids_by_unique_key($fld, $vars[$fld] ?? []);
            $sample_ids = $this->ids_by_unique_key($fld, $objects);
            foreach ($objects as $pos => $obj) {
                $key = $this->id_key($fld, $obj);
                $is_known = (array_key_exists($key, $sample_ids) and array_key_exists($key, $db_ids));
                if ($is_known and (string)$db_ids[$key] != (string)$sample_ids[$key]) {
                    $result[$t->sample_id_path($fld, $pos)] = $this->id_of_type($db_ids[$key], $sample_ids[$key]);
                }
            }
        }
        return $result;
    }

    /**
     * @param string $fld the json field of the list e.g. json_fields::TRIPLES
     * @param array $objects the json of the objects of the list
     * @return array the id by the key of each object with an id whose key is unique in the list
     */
    private function ids_by_unique_key(string $fld, array $objects): array
    {
        $ids = [];
        $counts = [];
        foreach ($objects as $obj) {
            $key = $this->id_key($fld, $obj);
            $counts[$key] = ($counts[$key] ?? 0) + 1;
            if (array_key_exists(json_fields::ID, $obj)) {
                $ids[$key] = $obj[json_fields::ID];
            }
        }
        // a name of digits e.g. "2018" is an int key of a php array
        return array_filter($ids, fn(int|string $key) => $counts[$key] == 1, ARRAY_FILTER_USE_KEY);
    }

    /**
     * @param string $fld the json field of the list e.g. json_fields::TRIPLES
     * @param array $obj the json of one object of the list
     * @return string the key that finds the object in the database: the link of a triple, because the link is the
     *                identity of a triple, the sorted phrases of a value and the name of every other object
     */
    private function id_key(string $fld, array $obj): string
    {
        if ($fld == json_fields::TRIPLES) {
            $result = $this->triple_keys([$obj])[0];
        } elseif ($fld == json_fields::VALUES) {
            $result = $this->value_keys([$obj])[0];
        } else {
            $result = (string)($obj[json_fields::NAME] ?? '');
        }
        return $result;
    }

    /**
     * @param int|string $db_id the id of the database
     * @param int|string $sample_id the id of the sample
     * @return int|string the id of the database as a text if the sample has a text e.g. the id of the selection
     *                    and as a number if the sample has a number and the database id is one
     */
    private function id_of_type(int|string $db_id, int|string $sample_id): int|string
    {
        $result = $db_id;
        if (is_string($sample_id)) {
            $result = (string)$db_id;
        } elseif (ctype_digit((string)$db_id)) {
            $result = (int)$db_id;
        }
        return $result;
    }

    /**
     * @param array $objects the json of words, formulas, sources or of the selection
     * @return array the sorted names of the objects
     */
    private function names(array $objects): array
    {
        $result = [];
        foreach ($objects as $obj) {
            $result[] = $obj[json_fields::NAME] ?? '';
        }
        sort($result);
        return $result;
    }

    /**
     * @param array $vars the phrase data with the words and the triples
     * @return array the sorted names of the sources that a description names by a placeholder, each once
     */
    private function text_source_names(array $vars): array
    {
        $texts = [];
        foreach ([...$vars[json_fields::WORDS] ?? [], ...$vars[json_fields::TRIPLES] ?? []] as $obj) {
            $texts[] = $obj[json_fields::DESCRIPTION] ?? '';
        }
        preg_match_all(phrase_data::SOURCE_PLACEHOLDER_PATTERN, implode(' ', $texts), $found);
        $result = array_values(array_unique($found[1]));
        sort($result);
        return $result;
    }

    /**
     * @param array $values the json of values
     * @return array the sorted names of the sources of the values, each once
     */
    private function value_source_names(array $values): array
    {
        $result = [];
        foreach ($values as $val) {
            $name = $val[json_fields::SOURCE_NAME] ?? '';
            if ($name != '' and !in_array($name, $result)) {
                $result[] = $name;
            }
        }
        sort($result);
        return $result;
    }

    /**
     * @param array $objects the json of words
     * @return array the sorted name and description of each word with a description
     */
    private function descriptions(array $objects): array
    {
        $result = [];
        foreach ($objects as $obj) {
            if (array_key_exists(json_fields::DESCRIPTION, $obj)) {
                $result[] = $obj[json_fields::NAME] . self::KEY_SEP . $obj[json_fields::DESCRIPTION];
            }
        }
        sort($result);
        return $result;
    }

    /**
     * @param array $objects the json of triples
     * @return array the sorted from, verb and to of each triple, which is unique within the data
     */
    private function triple_keys(array $objects): array
    {
        $result = [];
        foreach ($objects as $obj) {
            $result[] = implode(self::KEY_SEP, [
                $obj[json_fields::EX_FROM] ?? '',
                $obj[json_fields::EX_VERB] ?? '',
                $obj[json_fields::EX_TO] ?? ''
            ]);
        }
        sort($result);
        return $result;
    }

    /**
     * @param array $fmt the definition of the csv format e.g. the import file or its export from the database
     * @param string $format the name of the phrase of the format e.g. bank position csv
     * @param string $csv the text of the csv
     * @param user_message $msg to collect the messages of the conversion
     * @return array the import json that convert_csv writes from the csv by the definition
     */
    private function csv_json(array $fmt, string $format, string $csv, user_message $msg): array
    {
        $conv = new convert_csv();
        $conv->set_format($fmt, $format, $msg);
        return json_decode($conv->convert($csv, [self::CSV_CONTEXT], self::CSV_SOURCE, $msg), true) ?? [];
    }

    /**
     * the values of a converted csv compared as text, because the definition exported from the database has the
     * database id of each declaration, which the json copies
     *
     * @param array $json the import json that convert_csv has written (csv_json)
     * @return array per value its sorted phrase names and its number, sorted
     */
    private function csv_values(array $json): array
    {
        $result = [];
        foreach ($json[json_fields::VALUES] ?? [] as $val) {
            $phr_names = $val[json_fields::WORDS] ?? [];
            sort($phr_names);
            $result[] = implode(self::KEY_SEP, $phr_names) . ' = ' . ($val[json_fields::NUMBER] ?? '');
        }
        sort($result);
        return $result;
    }

    /**
     * @param array $objects the json of values
     * @return array the sorted phrase names of each value, which select the value
     */
    private function value_keys(array $objects): array
    {
        $result = [];
        foreach ($objects as $obj) {
            $phr_names = $obj[json_fields::WORDS] ?? [];
            sort($phr_names);
            $result[] = implode(self::KEY_SEP, $phr_names);
        }
        sort($result);
        return $result;
    }

    /**
     * @param array $objects the json of the objects of the data
     * @return array the name or the phrases of each object without a database id, to show which ones miss it
     */
    private function names_without_id(array $objects): array
    {
        $result = [];
        foreach ($objects as $obj) {
            if (!$this->has_db_id($obj)) {
                $phr_names = $obj[json_fields::WORDS] ?? [];
                $result[] = $obj[json_fields::NAME] ?? implode(self::KEY_SEP, $phr_names);
            }
        }
        return $result;
    }

    /**
     * @param array $objects the json of the objects of the data e.g. the results
     * @param string $fld the json field that each object should have e.g. the words
     * @return int the number of objects without the field or with an empty field e.g. a null formula name
     */
    private function count_without_field(array $objects, string $fld): int
    {
        $result = 0;
        foreach ($objects as $obj) {
            if (empty($obj[$fld] ?? null)) {
                $result++;
            }
        }
        return $result;
    }

    /**
     * @param array $objects the json of the objects of the data e.g. the values
     * @param string $fld the json field that an object has only with a text e.g. the source
     * @return int the number of objects that have the field, but with an empty text
     */
    private function count_empty_field(array $objects, string $fld): int
    {
        $result = 0;
        foreach ($objects as $obj) {
            if (array_key_exists($fld, $obj) and $obj[$fld] == '') {
                $result++;
            }
        }
        return $result;
    }

    /**
     * @param array $results the json of the results of the data
     * @param array $phr_names the names of the words and triples of the data
     * @return array the sorted phrase names of the results and of their context that are not in the given names
     */
    private function result_names_not_in(array $results, array $phr_names): array
    {
        $result = [];
        foreach ($results as $res) {
            $names = array_merge($res[json_fields::WORDS] ?? [], $res[json_fields::CONTEXT] ?? []);
            $result = array_merge($result, array_diff($names, $phr_names));
        }
        $result = array_values(array_unique($result));
        sort($result);
        return $result;
    }

    /**
     * @param array $obj the json of one object of the data
     * @return bool true if the object has a database id that is neither zero nor empty
     */
    private function has_db_id(array $obj): bool
    {
        // a value id can be a text key, so it is never compared with a number
        $id = $obj[json_fields::ID] ?? null;
        return ($id !== null and $id !== 0 and $id !== '');
    }

}
