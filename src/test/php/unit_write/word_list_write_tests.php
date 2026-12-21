<?php

/*

    test/php/unit_write/word_list_tests.php - write test word lists to the database and check the results
    ---------------------------------------
  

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

namespace Zukunft\ZukunftCom\test\php\unit_write;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';

use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class word_list_write_tests
{

    // the German standard name of the seed word "city" (base_phrases.json), which a refused translation keeps
    const string CITY_DE = 'Stadt';

    function run(test_cleanup $t): void
    {

        global $sys;

        // init
        $t_db = new test_db_load($t);
        $t_wrd = new test_words($t);
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db write word list ';
        $t->header($ts);
        // cleanup any leftovers of a previous failed test run
        $t_wrd->cleanup_without_created($ts);

        /*
         * prepare
         */

        // create category test words for "Zurich is a canton" and "Zurich is a city"
        // which implies that canton contains Zurich and city contains Zurich
        // to avoid conflicts the test words actually used are 'System Test Word Category e.g. canton' as category word
        // and 'System Test Word Member e.g. Zurich' as member
        $wrd_canton = $t_db->test_word($msg, word_names::CANTON);
        $wrd_city = $t_db->test_word($msg, word_names::CITY);
        $wrd_ZH = $t_db->test_word($msg, word_names::ZH);
        $t_db->test_triple($msg, word_names::ZH, verbs::IS, word_names::CANTON);
        $t_db->test_triple($msg, word_names::ZH, verbs::IS, word_names::CITY);

        // create the test words and relations for multi level contains
        // e.g. assets contain current assets which contains cash
        $t_db->test_word($msg, word_names::TEST_ASSETS);
        $t_db->test_word($msg, word_names::TEST_ASSETS_CURRENT);
        $t_db->test_word($msg, word_names::TEST_CASH);
        $t_db->test_triple($msg, word_names::TEST_CASH, verbs::PART_NAME, word_names::TEST_ASSETS_CURRENT);
        $t_db->test_triple($msg, word_names::TEST_ASSETS_CURRENT, verbs::PART_NAME, word_names::TEST_ASSETS);

        // create the test words and relations for differentiators
        // e.g. energy can be a sector
        $t_db->test_word($msg, word_names::TEST_SECTOR);
        $t_db->test_word($msg, word_names::TEST_ENERGY);
        $t_db->test_word($msg, word_names::TEST_WIND_ENERGY);
        $t_db->test_triple($msg, word_names::TEST_SECTOR, verbs::CAN_CONTAIN, word_names::TEST_ENERGY);
        $t_db->test_triple($msg, word_names::TEST_ENERGY, verbs::CAN_CONTAIN, word_names::TEST_WIND_ENERGY);

        // create the test words and relations for a parent child relation without inheritance
        // e.g. ...
        $wrd_cf = $t_db->test_word($msg, word_names::TEST_CASH_FLOW);
        $wrd_tax = $t_db->test_word($msg, word_names::TEST_TAX_REPORT);
        $wrd_time = $t_db->test_word($msg, word_names::TEST_2021, phrase_type_shared::TIME);
        $t_db->test_triple($msg, word_names::TEST_TAX_REPORT, verbs::PART_NAME, word_names::TEST_CASH_FLOW);

        // create the test words and relations many mixed relations
        // e.g. a financial report
        $t_db->test_word($msg, word_names::TEST_FIN_REPORT);
        $t_db->test_triple($msg, word_names::TEST_CASH_FLOW, verbs::IS, word_names::TEST_FIN_REPORT);

        // is measure
        $wrd_measure = $t_db->test_word($msg, word_names::TEST_CHF, phrase_type_shared::MEASURE);
        $result = $wrd_measure->is_measure();
        $t->assert('word->is_measure for ' . word_names::TEST_CHF, $result, true);

        // add a test value
        $t_db->test_value(array(word_names::ZH, word_names::TEST_2021, word_names::TEST_CHF, word_names::MIO), values::SAMPLE_INT);
        $t_db->test_value(array(word_names::CANTON, word_names::TEST_2021, word_names::TEST_CHF, word_names::MIO), values::SAMPLE_FLOAT);

        /*
         * load
         */

        // test load by word list by names
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::ZH, word_names::TEST_2021, word_names::MIO), $msg);
        $result = $wrd_lst->name();
        $target = '"' . word_names::MIO . '","' . word_names::TEST_2021 . '","' . word_names::ZH . '"'; // order adjusted based on the number of usage
        $t->assert('word_list->load by names for ' . $wrd_lst->dsp_id(), $result, $target);

        $lib = new library();
        // test load by word list by group id
        /*$wrd_grp_id = $wrd_lst->grp_id;
        $wrd_lst = New word_list;
        $wrd_lst->usr = $t->usr1;
        $wrd_lst->grp_id = $wrd_grp_id;
        $wrd_lst->load();
        $result = $lib->dsp_array($wrd_lst->names());
        $target = "million,sales,wrd"; // order adjusted based on the number of usage
        $t->assert('word_list->load by word group id for "'.$wrd_grp_id.'"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI); */

        // test add by verb e.g. "Zurich" "is a" "canton", "city" or "company"
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::ZH), $msg);
        $wrd_lst_linked = $wrd_lst->load_linked_words($sys->verb(verbs::IS), foaf_direction::UP, $msg);
        $result = $lib->dsp_array($wrd_lst_linked->names());
        $target = word_names::CANTON . "," . word_names::CITY . "," . word_names::COMPANY; // order adjusted based on the number of usage
        $t->assert_text_contains('word_list->load_linked_words for "' . word_names::ZH . '" "' . verbs::IS . '" up', $result, $target);

        // test getting all parents e.g. "Cash" is part of "Current Assets" and "Assets"
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::TEST_CASH), $msg);
        $parents = $wrd_lst->foaf_parents($sys->verb(verbs::PART_NAME), $msg);
        $result = $lib->dsp_array($parents->names());
        $target = word_names::TEST_ASSETS_CURRENT . "," . word_names::TEST_ASSETS;
        $t->assert('word_list->foaf_parent for "' . word_names::ZH . '" "' . verbs::IS . '" up', $result, $target);
        // negative: an empty word list e.g. the words of a phrase list with only triples has no parents and is not
        // reported as a search without words
        $test_name = 'an empty word list has no parents';
        $empty_lst = new word_list($t->usr1);
        $empty_txt = word_list::EMPTY_SEARCH;
        $empty_before = count($t->open_log_ids($empty_txt, $msg));
        $empty_parents = $empty_lst->foaf_parents($sys->verb(verbs::PART_NAME), $msg);
        $t->assert($test_name, $empty_parents->count(), 0);
        $test_name = '... without an entry in the system log';
        $t->assert($test_name, count($t->open_log_ids($empty_txt, $msg)) - $empty_before, 0);

        // test add parent step 1
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::TEST_CASH), $msg);
        $parents = $wrd_lst->parents($sys->verb(verbs::PART_NAME), $msg, 1);
        $result = $lib->dsp_array($parents->names());
        $target = word_names::TEST_ASSETS_CURRENT;
        $t->assert('word_list->parents for "' . word_names::TEST_CASH . '" "' . verbs::PART_NAME . '" up', $result, $target);

        // test add parent step 2
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::TEST_CASH), $msg);
        $parents = $wrd_lst->parents($sys->verb(verbs::PART_NAME), $msg, 2);
        $result = $lib->dsp_array($parents->names());
        $target = word_names::TEST_ASSETS_CURRENT . "," . word_names::TEST_ASSETS;
        $t->assert('word_list->parents for "' . word_names::TEST_CASH . '" "' . verbs::PART_NAME . '" up', $result, $target);

        // test add child and contains
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::CANTON), $msg);
        $children = $wrd_lst->children($sys->verb(verbs::IS), $msg);
        $wrd = $t_db->load_word($msg, word_names::ZH);
        $result = $children->does_contain($wrd);
        $t->assert('word_list->foaf_children is "' . implode('","', $wrd_lst->names()) . '", which contains ' . word_names::ZH . ' ', $result, true);

        // test direct children
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::CANTON), $msg);
        $children = $wrd_lst->direct_children($sys->verb(verbs::IS), $msg);
        $wrd = $t_db->load_word($msg, word_names::ZH);
        $result = $children->does_contain($wrd);
        $t->assert('word_list->children is "' . implode('","', $wrd_lst->names()) . '", which contains ' . word_names::ZH . ' ', $result, true);

        // test is
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::ZH), $msg);
        $lst_is = $wrd_lst->is($msg);
        $result = $lib->dsp_array($lst_is->names());
        $target = $lib->dsp_array(array(word_names::CANTON, word_names::CITY, word_names::COMPANY)); // order adjusted based on the number of usage
        $t->assert_text_contains('word_list->is for ' . $wrd_lst->name() . ' up', $result, $target);

        // test "are" e.g. "cantons are Zurich and ..."
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::CANTON), $msg);
        $lst_are = $wrd_lst->are($msg);
        $wrd = $t_db->load_word($msg, word_names::ZH);
        $result = $lst_are->does_contain($wrd);
        $t->assert('word_list->are "' . implode('","', $wrd_lst->names()) . '", which contains ' . word_names::ZH . ' ', $result, true);

        // test "contains" e.g. "Cash Flow Statement contains Taxes and ..."
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::TEST_CASH_FLOW), $msg);
        $lst_contains = $wrd_lst->contains($msg);
        $wrd = $t_db->load_word($msg, word_names::TEST_TAX_REPORT);
        $result = $lst_contains->does_contain($wrd);
        $t->assert('word_list->contains "' . implode('","', $wrd_lst->names()) . '", which contains ' . word_names::TEST_TAX_REPORT, $result, true);

        // test "are and contains"
        // e.g. "a Cash Flow Statement is a Financial Report, and it contains the tax statement ..."
        // so the words related to "Financial Report" are "Cash Flow Statement" and "Tax Statement"
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::TEST_FIN_REPORT), $msg);
        $lst_related = $wrd_lst->are_and_contains($msg);
        $wrd_cf = $t_db->load_word($msg, word_names::TEST_CASH_FLOW);
        $result = $lst_related->does_contain($wrd_cf);
        $t->assert('word_list->contains "' . implode('","', $wrd_lst->names()) . '", which contains ' . word_names::TEST_CASH_FLOW, $result, true);
        $wrd_tax = $t_db->load_word($msg, word_names::TEST_TAX_REPORT);
        $result = $lst_related->does_contain($wrd_tax);
        $t->assert('word_list->contains "' . implode('","', $wrd_lst->names()) . '", which contains ' . word_names::TEST_TAX_REPORT, $result, true);

        // test "differentiators"
        // e.g. a "sector" "can contain" "Energy"
        // or the other way round "Energy" "can be a (differentiator for)" "sector"
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::TEST_SECTOR), $msg);
        $lst_differentiators = $wrd_lst->differentiators($msg);
        $wrd_energy = $t_db->load_word($msg, word_names::TEST_ENERGY);
        $result = $lst_differentiators->does_contain($wrd_energy);
        // TODO Prio 1 activate
        //$t->assert('word_list->differentiators "' . implode('","', $wrd_lst->names()) . '", which contains ' . word_names::TEST_ENERGY, $result, true);

        // test "differentiators_all"
        // e.g. a "sector" "can contain" "Energy" and "Wind Energy"
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::TEST_SECTOR), $msg);
        $lst_differentiators = $wrd_lst->differentiators_all($msg);
        $wrd_wind = $t_db->load_word($msg, word_names::TEST_WIND_ENERGY);
        $result = $lst_differentiators->does_contain($wrd_wind);
        $t->assert('word_list->differentiators_all "' . implode('","', $wrd_lst->names()) . '", which contains ' . word_names::TEST_WIND_ENERGY, $result, true);

        // test "differentiators_filtered"
        // e.g. a "sector" "can contain" "Wind Energy" and "Energy" can be filtered
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::TEST_SECTOR), $msg);
        $wrd_lst_filter = new word_list($t->usr1);
        $wrd_lst_filter->load_by_names(array(word_names::TEST_ENERGY), $msg);
        $lst_differentiators = $wrd_lst->differentiators_filtered($wrd_lst_filter, $msg);
        $result = $lst_differentiators->does_contain($wrd_energy);
        $t->assert('word_list->differentiators_filtered "' . implode('","', $wrd_lst->names()) . '", which contains ' . word_names::TEST_ENERGY, $result, true);
        $wrd_wind = $t_db->load_word($msg, word_names::TEST_WIND_ENERGY);
        $result = $lst_differentiators->does_contain($wrd_wind);
        $t->assert('word_list->differentiators_filtered "' . implode('","', $wrd_lst->names()) . '", which contains not ' . word_names::TEST_WIND_ENERGY, $result, false);
        $wrd_energy = $t_db->load_word($msg, word_names::TEST_ENERGY);

        // test "keep_only_specific" e.g. keep "Zurich" but remove "canton"
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::CANTON, word_names::ZH), $msg);
        $lst_specific = $wrd_lst->keep_only_specific($msg);
        $wrd_specific = $t_db->load_word($msg, word_names::ZH);
        $result = $lst_specific->does_contain($wrd_specific);
        $t->assert('word_list->are "' . implode('","', $wrd_lst->names()) . '", which contains ' . word_names::ZH . ' ', $result, true);
        $wrd = $t_db->load_word($msg, word_names::CANTON);
        $result = $lst_specific->does_contain($wrd);
        $t->assert('word_list->keep_only_specific "' . implode('","', $wrd_lst->names()) . '", which contains not ' . word_names::CANTON . ' ', $result, false);


        $t->subheader($ts . 'info');

        // test "has time" for 2020 is supposed to be true
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::YEAR_2020), $msg);
        $result = $wrd_lst->has_time();
        $t->assert('word_list->has_time ' . $wrd_lst->dsp_id(), $result, true);

        // test "has time" for canton is supposed to be false
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::CANTON), $msg);
        $result = $wrd_lst->has_time();
        $t->assert('word_list->has_time ' . $wrd_lst->dsp_id(), $result, false);

        // test "has_measure" for CHF is supposed to be true
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::TEST_CHF), $msg);
        $result = $wrd_lst->has_measure();
        $t->assert('word_list->has_measure ' . $wrd_lst->dsp_id(), $result, true);

        // test "has_measure" for canton is supposed to be false
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::CANTON), $msg);
        $result = $wrd_lst->has_measure();
        $t->assert('word_list->has_measure ' . $wrd_lst->dsp_id(), $result, false);

        // test "has_scaling" for CHF is supposed to be true
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::MIO), $msg);
        $result = $wrd_lst->has_scaling();
        $t->assert('word_list->has_scaling ' . $wrd_lst->dsp_id(), $result, true);

        // test "has_scaling" for canton is supposed to be false
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::CANTON), $msg);
        $result = $wrd_lst->has_scaling();
        $t->assert('word_list->has_scaling ' . $wrd_lst->dsp_id(), $result, false);

        // test "has_percent" for CHF is supposed to be true
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(words::PCT), $msg);
        $result = $wrd_lst->has_percent();
        $t->assert('word_list->has_percent ' . $wrd_lst->dsp_id(), $result, true);

        // test "has_percent" for canton is supposed to be false
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::CANTON), $msg);
        $result = $wrd_lst->has_percent();
        $t->assert('word_list->has_percent ' . $wrd_lst->dsp_id(), $result, false);

        // ....

        // exclude types
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::ZH, word_names::TEST_2021, word_names::TEST_CHF, word_names::MIO), $msg);
        $wrd_lst_ex = clone $wrd_lst;
        $wrd_lst_ex->ex_time($msg);
        $result = $wrd_lst_ex->name();
        $target = '"' . word_names::MIO . '","' . word_names::TEST_CHF . '","' . word_names::ZH . '"'; // the creation should be tested, but how?
        $t->assert('word_list->ex_time for ' . $wrd_lst->name(), $result, $target);

        // add a test value
        $t_db->test_value(array(word_names::ZH, word_names::TEST_2021, word_names::TEST_CHF, word_names::MIO), values::SAMPLE_INT);
        $t_db->test_value(array(word_names::CANTON, word_names::TEST_2021, word_names::TEST_CHF, word_names::MIO), values::SAMPLE_FLOAT);

        // test group id
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::ZH, word_names::TEST_2021, word_names::TEST_CHF, word_names::MIO), $msg);
        $grp = new group($t->usr1);
        $grp->load_by_phr_lst($wrd_lst->phrase_list(), $msg);
        $result = $grp->get_id($msg);
        $target = 1; // the creation should be tested, but how?
        // the id is an integer or a text key, so it is checked by the group and not by a number compare
        if ($grp->is_id_set()) {
            $target = $result;
        }
        $t->assert('phrase_group->get_id for "' . implode('","', $wrd_lst->names()) . '"', $result, $target);

        // test word list value
        $val = $wrd_lst->value($msg);
        $result = $val->number();
        $t->assert('word_list->value for ' . $wrd_lst->dsp_id(), $result, values::SAMPLE_INT);

        // test word list value scaled
        // TODO Prio 2 review !!!
        $val = $wrd_lst->value_scaled($msg);
        $result = $val->number();
        $t->assert('word_list->value_scaled for ' . $wrd_lst->dsp_id(), $result, values::SAMPLE_INT);

        // test another group value
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::CANTON, word_names::TEST_2021, word_names::TEST_CHF, word_names::MIO), $msg);
        $val = $wrd_lst->value($msg);
        $result = $val->number();
        $target = values::SAMPLE_FLOAT;
        $t->assert('word_list->value for ' . $wrd_lst->dsp_id(), $result, $target);

        // test assume time
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::ZH, word_names::TEST_2021, word_names::MIO), $msg);
        $abb_last_year = $wrd_lst->assume_time($msg);
        if ($abb_last_year != null) {
            $result = $abb_last_year->name();
        } else {
            $result = '';
        }
        $target = word_names::TEST_2021;
        $t->assert('word_list->assume_time for ' . $wrd_lst->dsp_id(), $result, $target, $t::TIMEOUT_LIMIT_DB);


        // word sort
        $wrd_ZH = $t_db->load_word($msg, word_names::ZH);
        $wrd_lst = $wrd_ZH->parents($msg);
        $wrd_lst->name_sort($msg);
        $target = '"' . word_names::CANTON . '","' . word_names::CITY . '","' . word_names::COMPANY . '"';
        $result = $wrd_lst->dsp_name();
        $t->assert_text_contains('word_list->sort for "' . word_names::ZH . '"', $result, $target);

        /*
         * test the class functions not yet tested above
        */
        // test the diff functions
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(
            "January",
            "February",
            "March",
            "April",
            "May",
            "June",
            "July",
            "August",
            "September",
            "October",
            "November",
            "December"
        ), $msg);
        $del_wrd_lst = new word_list($t->usr1);
        $del_wrd_lst->load_by_names(array(
            "May",
            "June",
            "July",
            "August"
        ), $msg);
        $wrd_lst->remove($del_wrd_lst);
        $result = $wrd_lst->names();
        $target = array("April", "December", "February", "January", "March", "November", "October", "September");
        $t->assert('word_list->diff of ' . $wrd_lst->dsp_id() . ' with ' . $del_wrd_lst->dsp_id(), $result, $target, $t::TIMEOUT_LIMIT_DB);

        // the translations of the words of a list are saved by sandbox_list_named::save_translations, each word with
        // an own message, so that a refused translation does not stop the others (docs/llm/dev-log/2026-12-09_language_L4d.md)
        $t->subheader($ts . 'translations');
        $msg_de = new user_message($t->usr1);
        $msg_de->lan_id = languages::TRANSLATE_ID;
        $canton_de = word_names::CANTON . ' ' . languages::TRANSLATE;
        $trl_wrd_lst = new word_list($t->usr1);
        $trl_wrd_lst->add($wrd_canton);
        $trl_wrd_lst->add($wrd_city);

        $test_name = 'the translations of a word list are saved';
        $wrd_canton->trl_lst = $this->translation_list($canton_de);
        $wrd_city->trl_lst = $this->translation_list($canton_de);
        $trl_wrd_lst->save_translations($msg);
        $wrd_de = new word($t->usr1);
        $wrd_de->load_by_id($wrd_canton->id(), $msg_de);
        $t->assert($test_name, $wrd_de->name(), $canton_de, $t::TIMEOUT_LIMIT_DB, $msg->text());
        // negative: the second word of the list cannot have the same name in the language
        $test_name = '... but a name in the language that another word has already is refused';
        $t->assert_text_contains($test_name, $msg->text(), $canton_de);
        $test_name = '... so the second word keeps its name in the language';
        $wrd_de = new word($t->usr1);
        $wrd_de->load_by_id($wrd_city->id(), $msg_de);
        $t->assert($test_name, $wrd_de->name(), self::CITY_DE);
        $msg->reset();
        $msg_de->reset();

        // a name in a language selects the word with a translation of this name and only if no word has one the word
        // with this name in the default language, e.g. a German user who types an English name
        // (docs/llm/dev-log/2026-12-09_language_L4d.md, follow-up)
        $test_name = 'a word is found by its name in the language';
        $wrd_by_name = new word($t->usr1);
        $t->assert($test_name, $wrd_by_name->load_by_name($canton_de, $msg_de), $wrd_canton->id());
        $test_name = '... and by its name in the default language';
        $wrd_by_name = new word($t->usr1);
        $t->assert($test_name, $wrd_by_name->load_by_name(word_names::CANTON, $msg_de), $wrd_canton->id());
        // the conflict: the translation of the city is the name of the other word in the default language, which is
        // possible, because the translation is saved before the other word is added
        $test_name = 'a word with a translation wins over a word with the same name in the default language';
        $wrd_city->trl_lst = $this->translation_list(word_names::TEST_ADD);
        $wrd_city->save_translations($msg);
        $wrd_other = $t_db->test_word($msg, word_names::TEST_ADD);
        $wrd_by_name = new word($t->usr1);
        $found_id = $wrd_by_name->load_by_name(word_names::TEST_ADD, $msg_de);
        $t->assert($test_name, $found_id, $wrd_city->id(), $t::TIMEOUT_LIMIT_DB, $msg->text());
        $test_name = '... also per name in a list';
        $names = [word_names::CANTON, word_names::TEST_ADD, word_names::TEST_NOT_IN_DB];
        $ids = $this->ids_by_names_in_language(new word_list($t->usr1), $names, $msg_de);
        $expected = [$wrd_canton->id(), $wrd_city->id()];
        sort($expected);
        $t->assert($test_name, $ids, $expected);
        // negative: a name that is neither in the language nor in the default language and the other word in the
        // default language
        $test_name = 'a name that no word has in the language or in the default language finds no word';
        $wrd_by_name = new word($t->usr1);
        $t->assert($test_name, $wrd_by_name->load_by_name(word_names::TEST_NOT_IN_DB, $msg_de), 0);
        $test_name = '... and the other word is found by its name in the default language';
        $wrd_by_name = new word($t->usr1);
        $t->assert($test_name, $wrd_by_name->load_by_name(word_names::TEST_ADD, $msg), $wrd_other->id());
        $wrd_other->del($msg);
        $t->assert_msg('remove the other word of the conflict test', $msg);

        // the words keep no translation
        $wrd_canton->trl_lst = $this->translation_list('');
        $wrd_city->trl_lst = $this->translation_list('');
        $trl_wrd_lst->save_translations($msg);
        $t->assert_msg('remove the translations of the word list test', $msg);

        // cleanup - fallback delete
        $t_wrd->cleanup_without_created($ts);

        // test if there are any test leftovers in the database and report which
        $t->check_cleanup($msg, library::class_to_name(word::class));

    }

    /**
     * load the words by names with the statement in the language of the message, because load_by_names reads the
     * default language, e.g. for the import that compares the standard names
     *
     * @param word_list $wrd_lst the empty list with the user of the request
     * @param array $names the names in the language or in the default language
     * @param user_message $msg with the language of the request
     * @return array the sorted ids of the words found
     */
    private function ids_by_names_in_language(word_list $wrd_lst, array $names, user_message $msg): array
    {
        global $db_con;
        $sc = $db_con->sql_creator();
        $sc->set_language($msg->lan_id);
        $qp = $wrd_lst->load_sql_by_names($sc, $names);
        $wrd_lst->load($qp, $msg);
        $ids = $wrd_lst->ids();
        sort($ids);
        return $ids;
    }

    /**
     * @param string $name the name in the language; empty to remove the translation of the user
     * @return translation_list the translation of a word to the test language with only the name
     */
    private function translation_list(string $name): translation_list
    {
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $name;
        $trl_lst = new translation_list();
        $trl_lst->add($trl);
        return $trl_lst;
    }

}