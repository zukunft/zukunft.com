<?php

/*

    test/php/unit_write/word_tests.php - write test words to the database and check the results
    ----------------------------------

    just the special test cases not covered by the horizontal write tests
  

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

use DateTime;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_FORMULA . 'formula_link.php';
include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::MODEL_VALUE . 'value_text.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'values.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_ENUM . 'change_fields.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'protection_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'url_var.php';
include_once test_paths::CONST . 'formula_names.php';
include_once test_paths::CONST . 'word_names.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\log\change_log_named;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\all_tests;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;

class word_write_tests
{

    function run(test_cleanup $t): void
    {
        global $sys;

        // init
        $t_wrd = new test_words($t);
        $t_frm = new test_formulas($t);
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);
        $t->name = 'word db write->';

        // start the test section (ts)
        $ts = 'db write word ';
        $t->header($ts);

        // the price word is named only by the expression of the ratio formula of create_test_formulas
        $test_name = 'the price word of create_test_formulas is loaded';
        $wrd_price = $t_db->load_word($msg, word_names::TEST_PRICE);
        $t->assert_greater_zero($test_name, $wrd_price->id());
        // the element rows that used_by_data reads are written only by element_refresh, like the import does
        $test_name = 'the elements of the ratio formula are written';
        $frm_ratio = $t_db->load_formula(formula_names::SYSTEM_TEST_RATIO);
        $elm_msg = new user_message($t->usr1);
        $is_refreshed = $frm_ratio->element_refresh($elm_msg);
        // assert and not assert_true, because only assert measures the time also if the result is fine
        $t->assert($test_name, $is_refreshed, true, $t::TIMEOUT_LIMIT_DB_MULTI, $elm_msg->text());
        $test_name = 'a word that only a formula expression names is used by data';
        $is_used = $wrd_price->used_by_data($msg);
        $t->assert($test_name, $is_used, true, $t::TIMEOUT_LIMIT_DB_MULTI);

        // TODO Prio 1 add this cleanup before the test to all write tests
        $t_wrd->cleanup_without_created($ts);

        $t->subheader($ts . 'prepared');
        $test_name = 'add word ' . word_names::TEST_ADD_VIA_FUNC . ' via sql function';
        $t->assert_write_via_func_or_sql($test_name, $t_wrd->word_add_by_func(), true);

        $t->subheader($ts . 'sandbox for ' . word_names::TEST_ADD);
        $t->assert_write_named($t_wrd->word_filled_add(), word_names::TEST_ADD, $msg);

        $test_name = 'test saving word type ' . phrase_type_shared::TIME . ' by adding add time word ' . word_names::TEST_2021;
        $wrd_time = $t_db->test_word($msg, word_names::TEST_2021, phrase_type_shared::TIME);
        $result = $wrd_time->is_type(phrase_type_shared::TIME);
        $t->assert($test_name, $result, true);

        // is time
        $result = $wrd_time->is_time();
        $t->assert('word->is_time for ' . word_names::TEST_2021, $result, true);

        // is not measure
        $result = $wrd_time->is_measure();
        $t->assert('word->is_measure for ' . word_names::TEST_2021, $result, false);

        // is measure
        $wrd_measure = $t_db->test_word($msg, word_names::TEST_CHF, phrase_type_shared::MEASURE);
        $result = $wrd_measure->is_measure();
        $t->assert('word->is_measure for ' . word_names::TEST_CHF, $result, true);

        // is not scaling
        $result = $wrd_measure->is_scaling();
        $t->assert('word->is_scaling for ' . word_names::TEST_CHF, $result, false);

        // is scaling
        $wrd_scaling = $t_db->test_word($msg, word_names::MIO, phrase_type_shared::SCALING);
        $result = $wrd_scaling->is_scaling();
        $t->assert('word->is_scaling for ' . word_names::MIO, $result, true);

        // is not percent
        $result = $wrd_scaling->is_percent();
        $t->assert('word->is_percent for ' . word_names::MIO, $result, false);

        // is percent
        $wrd_pct = $t_db->test_word($msg, words::PCT, phrase_type_shared::PERCENT);
        $result = $wrd_pct->is_percent();
        $t->assert('word->is_percent for ' . words::PCT, $result, true);

        // next word
        $wrd_time_next = $t_db->test_word($msg, word_names::TEST_2022, phrase_type_shared::TIME);
        $t_db->test_triple($msg, word_names::TEST_2022, verbs::FOLLOW, word_names::TEST_2021);
        $target = $wrd_time_next->name();
        $wrd_next = $wrd_time->next($msg);
        $result = $wrd_next->name();
        $t->assert('word->next for ' . word_names::TEST_2021, $result, $target);

        $target = $wrd_time->name();
        $wrd_prior = $wrd_time_next->prior($msg);
        $result = $wrd_prior->name();
        $t->assert('word->prior for ' . word_names::TEST_2022, $result, $target);

        // load the main test words
        $wrd_read = $t_db->load_word($msg, word_names::MATH);

        // create a parent test word
        $wrd_parent = $t_db->test_word($msg, word_names::TEST_PARENT);
        $wrd_parent->add_child($wrd_read, $msg);

        // word children, so get all children of a parent
        // e.g. Zurich is s children of canton
        $phr_lst = $wrd_parent->children($msg);
        $target = word_names::MATH;
        if ($phr_lst->does_contain($wrd_read)) {
            $result = $wrd_read->name_dsp();
        } else {
            $result = '';
        }
        $t->assert('word->children for "' . word_names::TEST_PARENT . '"', $result, $target,
            $t::TIMEOUT_LIMIT_DB, 'out of ' . $phr_lst->dsp_id());

        // ... word children excluding the start word, so the list of children should not include the parent
        // e.g. the list of cantons does not include the word canton itself
        $target = '';
        if ($phr_lst->does_contain($wrd_parent)) {
            $result = $wrd_read->name_dsp();
        } else {
            $result = '';
        }
        $t->assert('word->children for "' . word_names::TEST_PARENT . '" excluding the start word', $result, $target,
            $t::TIMEOUT_LIMIT, 'out of ' . $phr_lst->dsp_id());

        // TODO Prio 2 move read only tests like this to the db read or unit tests
        // word are, which includes all words related to the parent
        // e.g. which is for parent canton the phrase "Zurich (canton)", but not, as tested later, the phrase "Zurich (city)"
        //      "cantons are Zurich, Bern, ... and valid is also everything related to the Word canton itself"
        $phr_lst = $wrd_parent->are($msg);
        $target = $wrd_read->name();
        if ($phr_lst->does_contain($wrd_parent)) {
            $result = $wrd_read->name();
        } else {
            $result = '';
        }
        $t->assert('word->are for "' . word_names::TEST_PARENT . '"', $result, $target, $t::TIMEOUT_LIMIT, 'out of ' . $phr_lst->dsp_id());

        // ... word are including the start word
        // e.g. to get also formulas related to cantons all formulas related to "Zurich (canton)" and the word "canton" itself must be selected
        $target = $wrd_read->name();
        if ($phr_lst->does_contain($wrd_read)) {
            $result = $wrd_read->name();
        } else {
            $result = '';
        }
        $t->assert('word->are for "' . word_names::TEST_PARENT . '" including the start word', $result, $target, $t::TIMEOUT_LIMIT, 'out of ' . $phr_lst->dsp_id());

        // word parents
        $phr_lst = $wrd_read->parents($msg);
        $target = $wrd_parent->name();
        if ($phr_lst->does_contain($wrd_parent)) {
            $result = $wrd_parent->name();
        } else {
            $result = '';
        }
        $t->assert('word->parents for "' . word_names::MATH . '"', $result, $target, $t::TIMEOUT_LIMIT, 'out of ' . $phr_lst->dsp_id());

        // ... word parents excluding the start word
        $target = '';
        if ($phr_lst->does_contain($wrd_read)) {
            $result = $wrd_read->name();
        } else {
            $result = '';
        }
        $t->assert('word->parents for "' . word_names::MATH . '" excluding the start word', $result, $target, $t::TIMEOUT_LIMIT, 'out of ' . $phr_lst->dsp_id());

        // create category test words for "Zurich is a canton" and "Zurich is a city"
        // which implies that canton contains Zurich and city contains Zurich
        // to avoid conflicts the test words actually used are 'System Test Word Category e.g. canton' as category word
        // and 'System Test Word Member e.g. Zurich' as member
        $wrd_canton = $t_db->test_word($msg, word_names::CANTON);
        $wrd_city = $t_db->test_word($msg, word_names::CITY);
        $wrd_ZH = $t_db->test_word($msg, word_names::ZH);
        $t_db->test_triple($msg, word_names::ZH, verbs::IS, word_names::CANTON);
        $t_db->test_triple($msg, word_names::ZH, verbs::IS, word_names::CITY);

        // word is e.g. Zurich as a canton ...
        $target = $wrd_canton->name();
        $phr_lst = $wrd_ZH->is_phrases($msg);
        if ($phr_lst->does_contain($wrd_canton)) {
            $result = $wrd_canton->name();
        } else {
            $result = '';
        }
        $t->assert('word->is "' . word_names::ZH . '"', $result, $target, $t::TIMEOUT_LIMIT, 'out of ' . $phr_lst->dsp_id());

        // ... and Zurich is a city
        $target = $wrd_city->name();
        $phr_lst = $wrd_ZH->is_phrases($msg);
        if ($phr_lst->does_contain($wrd_city)) {
            $result = $wrd_city->name();
        } else {
            $result = '';
        }
        $t->assert('word->and is "' . word_names::ZH . '"', $result, $target, $t::TIMEOUT_LIMIT, 'out of ' . $phr_lst->dsp_id());

        // ... word is including the start word
        $target = $wrd_ZH->name();
        if ($phr_lst->does_contain($wrd_ZH)) {
            $result = $wrd_ZH->name();
        } else {
            $result = '';
        }
        $t->assert('word->is for "' . word_names::ZH . '" including the start word', $result, $target, $t::TIMEOUT_LIMIT, 'out of ' . $phr_lst->dsp_id());

        // create the test words and relations for a parent child relation without inheritance
        // e.g. ...
        $wrd_cf = $t_db->test_word($msg, word_names::TEST_CASH_FLOW);
        $wrd_tax = $t_db->test_word($msg, word_names::TEST_TAX_REPORT);
        $t_db->test_triple($msg, word_names::TEST_TAX_REPORT, verbs::PART_NAME, word_names::TEST_CASH_FLOW);

        // create the test words and relations many mixed relations
        // e.g. a financial report
        $wrd_report = $t_db->test_word($msg, word_names::TEST_FIN_REPORT);
        $t_db->test_triple($msg, word_names::TEST_CASH_FLOW, verbs::IS, word_names::TEST_FIN_REPORT);
        // the financial report word is used only by the cash flow triple just created
        $test_name = 'a word that only a triple uses is used by data';
        $is_used = $wrd_report->used_by_data($msg);
        $t->assert($test_name, $is_used, true, $t::TIMEOUT_LIMIT_DB_MULTI);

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

        // word is part
        $target = $wrd_cf->name();
        $phr_lst = $wrd_tax->is_part($msg);
        if ($phr_lst->does_contain($wrd_cf)) {
            $result = $wrd_cf->name();
        } else {
            $result = '';
        }
        $t->assert('word->is_part for "' . word_names::TEST_TAX_REPORT . '"', $result, $target, $t::TIMEOUT_LIMIT, 'out of ' . $phr_lst->dsp_id());

        $test_name = 'check if saving a word with an existing name (' . word_names::MATH . ') merges the word and creates an info message for the user';
        $wrd_new = new word($t->usr1);
        $wrd_new->set(word_names::CONST_ID, word_names::MATH);
        $msg = new user_message($t->usr1);
        $wrd_new->save($msg);
        $result = $msg->text();
        $target = 'A word with the name "'.word_names::MATH.'" already exists. Please use another word name.';
        $t->assert($test_name, $result, $target, $t::TIMEOUT_LIMIT_DB);

        $test_name = 'creating a new word with the name "' . word_names::TEST_ADD . '" does not return any error messages';
        $wrd_add = new word($t->usr1);
        $wrd_add->set_name(word_names::TEST_ADD);
        $msg = new user_message($t->usr1);
        $wrd_add->save($msg);
        $result = $msg->text();
        $t->assert($test_name, $result, '', $t::TIMEOUT_LIMIT_DB);

        // a word without an own default view and without parents still offers the system
        // default word view, so the views tab of the word page is never empty
        $test_name = '... and the related views fall back to the default word view';
        $wrd_add->load_views_related($msg);
        $t->assert_false($test_name, $wrd_add->views_related->is_empty());

        $test_name = '... check if the word creation with the name "' . word_names::TEST_ADD . '" has been logged';
        if ($wrd_add->id() > 0) {
            $log_ui = $t->log_last_ui_by_field($wrd_add, change_fields::FLD_WORD_NAME, $wrd_add->id(), $msg);
            $result = $log_ui->dsp(true);
            $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . users::SYSTEM_TEST_NAME . ' added ';
            // re-adding a word that a previous test left excluded can land in the user sandbox
            // row, which the change log shows with 'user' after the action
            if ($log_ui->is_user_sandbox_change()) {
                $target .= msg_id::LOG_USER->value . ' ';
            }
            $target .= '"' . word_names::TEST_ADD . '"';
            $t->assert($test_name, $result, $target);
        }

        $test_name = 'trying to create a new word with the name "' . word_names::TEST_ADD . '" again automatically merges the word with existing word if no unique key differs';
        $wrd_add = new word($t->usr1);
        $wrd_add->set_name(word_names::TEST_ADD);
        $wrd_add->description = word_names::TEST_ADD_COM;
        $msg = new user_message($t->usr1);
        $wrd_add->save($msg);
        $result = $msg->text();
        $t->assert($test_name, $result, '', $t::TIMEOUT_LIMIT_DB);

        $test_name = 'trying to create a new word with the name "' . word_names::TEST_ADD . '" again can be used to add a unique id e.g. the code_id "' . word_names::TEST_ADD_CODE_ID . '"';
        $wrd_add = new word($t->usr1);
        $wrd_add->set_name(word_names::TEST_ADD);
        $wrd_add->code_id = word_names::TEST_ADD_CODE_ID;
        $wrd_add->save($msg);
        $result = $msg->text();
        $t->assert($test_name, $result, '', $t::TIMEOUT_LIMIT_DB);

        $test_name = 'trying to create a new word with the name "' . word_names::TEST_ADD . '" again is rejected if an unique key differs';
        $wrd_add = new word($t->usr1);
        $wrd_add->set_name(word_names::TEST_ADD);
        $wrd_add->code_id = words::SYSTEM_CODE_ID;
        $msg = new user_message($t->usr1);
        $wrd_add->save($msg);
        $result = $msg->text();
        $target = 'A word with the name "'.word_names::TEST_ADD.'" already exists. Please use another word name.';
        $t->assert($test_name, $result, $target, $t::TIMEOUT_LIMIT_DB);
        $msg->reset();

        // before the owner tests, which set the owner of the standard row back to the first user
        $this->assert_translations($t, $ts);

        // before the protection tests, because the admin protection would also protect the owner of the standard row
        $t->subheader($ts . 'owner');
        $test_name = 'the owner of "' . word_names::TEST_ADD . '" is loaded';
        $wrd_own = $t_db->load_word($msg, word_names::TEST_ADD);
        $own_before = $wrd_own->owner_id();
        $own_loaded = $wrd_own->load_owner($msg);
        $t->assert_true($test_name, $own_loaded);
        $msg->reset();
        $test_name = '... and a word without owner takes the ownership for its user';
        $wrd_own = $t_db->load_word($msg, word_names::TEST_ADD);
        $wrd_own->set_owner_id(null);
        $wrd_own->load_owner($msg);
        $own_id = $wrd_own->owner_id();
        $t->assert($test_name, $own_id, $t->usr1->id());
        $msg->reset();
        // the owner of the standard row is set back, if a previous run has left it to another user
        if ($own_before != null and $own_before != $t->usr1->id()) {
            $wrd_own->set_owner($own_before, $msg);
        }
        // negative: a word that is not in the database has no owner
        $test_name = '... but a word without id loads no owner';
        $wrd_no_id = new word($t->usr1);
        $own_loaded = $wrd_no_id->load_owner($msg);
        $t->assert_false($test_name, $own_loaded);
        $msg->reset();

        $t->subheader($ts . 'protection');
        $test_name = 'the owner can raise the protection of "' . word_names::TEST_ADD . '" to admin';
        $wrd_prt = $t_db->load_word($msg, word_names::TEST_ADD);
        $wrd_prt->set_protection_by_code_id(protection_types::ADMIN);
        $msg = new user_message($t->usr1);
        $wrd_prt->save($msg);
        $wrd_db = $t_db->load_word($msg, word_names::TEST_ADD);
        $t->assert($test_name, $wrd_db->protection_id(), $sys->typ_lst->ptc_typ->id(protection_types::ADMIN), $t::TIMEOUT_LIMIT_DB);

        $test_name = 'a re-import without the protection field keeps the admin protection';
        $wrd_prt = $t_db->load_word($msg, word_names::TEST_ADD);
        $wrd_prt->set_protection_id(null);
        $wrd_prt->description = word_names::TEST_RENAMED;
        $msg = new user_message($t->usr1);
        $wrd_prt->save($msg);
        $wrd_db = $t_db->load_word($msg, word_names::TEST_ADD);
        $t->assert($test_name, $wrd_db->protection_id(), $sys->typ_lst->ptc_typ->id(protection_types::ADMIN), $t::TIMEOUT_LIMIT_DB);
        // restore the description so that the later description log tests are not affected
        $wrd_prt = $t_db->load_word($msg, word_names::TEST_ADD);
        $wrd_prt->description = word_names::TEST_ADD_COM;
        $msg = new user_message($t->usr1);
        $wrd_prt->save($msg);

        $test_name = 'a normal user cannot reduce the protection level';
        $wrd_prt = $t_db->load_word($msg, word_names::TEST_ADD, $t->usr_normal);
        $wrd_prt->set_protection_by_code_id(protection_types::NO_PROTECT);
        $msg = new user_message($t->usr_normal);
        $wrd_prt->save($msg);
        $wrd_db = $t_db->load_word($msg, word_names::TEST_ADD);
        $t->assert($test_name, $wrd_db->protection_id(), $sys->typ_lst->ptc_typ->id(protection_types::ADMIN), $t::TIMEOUT_LIMIT_DB);
        $test_name = '... and the denied reduction is reported to the user';
        $t->assert_text_contains($test_name, $msg->all_message_text(), word_names::TEST_ADD);
        // negative: the refused change writes nothing, so the user does not use the word afterwards
        $test_name = '... and leaves no user row';
        $wrd_normal = $t_db->load_word($msg, word_names::TEST_ADD, $t->usr_normal);
        $t->assert_false($test_name, $wrd_normal->has_usr_cfg());

        // the word name cannot be used for a verb, triple or formula any more; the message depends on the class,
        // so each save is checked to be refused with the word name, and a wrongly saved object is removed again
        // before the assert, so that it does not stay in the database
        $test_name = 'a verb cannot have the name of a word';
        $clash_msg = new user_message($t->usr1);
        $vrb = new verb();
        $vrb->set_user($t->usr1);
        $vrb->set_name(word_names::TEST_ADD);
        $vrb->save($clash_msg);
        $this->del_if_saved($vrb, $t);
        $t->assert_msg_false($test_name, $clash_msg, word_names::TEST_ADD);
        // the triple links the test word to a seed word, so that no seed triple is renamed
        $test_name = '... nor a triple';
        $trp = new triple($t->usr1);
        $trp->set_from($t_db->load_word($clash_msg, word_names::TEST_ADD)->phrase());
        $trp->set_verb($sys->verb(verbs::IS));
        $trp->set_to($t_db->load_word($clash_msg, words::MATH)->phrase());
        $trp->set_name(word_names::TEST_ADD);
        $trp->save($clash_msg);
        $this->del_if_saved($trp, $t);
        $t->assert_msg_false($test_name, $clash_msg, word_names::TEST_ADD);
        $test_name = '... nor a formula';
        $frm = new formula($t->usr1);
        $frm->set_name(word_names::TEST_ADD);
        $frm->usr_text = formula_names::INCREASE_EXP;
        $frm->save($clash_msg);
        $this->del_if_saved($frm, $t);
        $t->assert_msg_false($test_name, $clash_msg, word_names::TEST_ADD);


        $t->subheader($ts . 'user log');

        // ... test if the new word has been created
        // use a fresh message, because the message of the protection tests above carries the
        // normal user and a rename with a normal user word object would end up in the user
        // overlay row instead of the standard row
        $msg = new user_message($t->usr1);
        $wrd_added = $t_db->load_word($msg, word_names::TEST_ADD);
        $wrd_added->load_by_name(word_names::TEST_ADD, $msg);
        if ($wrd_added->id() > 0) {
            $result = $wrd_added->name();
        }
        $target = word_names::TEST_ADD;
        $t->assert('word->load of added word "' . word_names::TEST_ADD . '"', $result, $target);

        $test_name = 'check if the word "' . word_names::TEST_ADD . '" can be renamed to "' . word_names::TEST_RENAMED . '"';
        $wrd_added->set_name(word_names::TEST_RENAMED);
        $msg = new user_message($t->usr1);
        $t->assert_true($test_name, $wrd_added->save($msg), $t::TIMEOUT_LIMIT_DB);

        // check if the word renaming was successful
        // reset the result of the previous test, so that a not found word is reported
        // as an empty result and not with the name of the previous test
        $result = '';
        $wrd_renamed = new word($t->usr1);
        if ($wrd_renamed->load_by_name(word_names::TEST_RENAMED, $msg)) {
            if ($wrd_renamed->id() > 0) {
                $result = $wrd_renamed->name();
            }
        }
        $target = word_names::TEST_RENAMED;
        $t->assert('word->load renamed word "' . word_names::TEST_RENAMED . '"', $result, $target);

        // check if the word parameters can be added
        $wrd_renamed->plural = word_names::TEST_RENAMED . 's';
        $wrd_renamed->description = word_names::TEST_RENAMED . ' description';
        $wrd_renamed->type_id = $sys->typ_lst->phr_typ->id(phrase_type_shared::OTHER);
        $msg = new user_message($t->usr1);
        $wrd_renamed->save($msg);
        $result = $msg->get_last_message();
        $target = '';
        $t->assert('word->save all word fields beside the name for "' . word_names::TEST_RENAMED . '"', $result,
            $target, $t::TIMEOUT_LIMIT_DB_MULTI);

        // check if the word parameters have been added
        $wrd_reloaded = $t_db->load_word($msg, word_names::TEST_RENAMED);
        $result = $wrd_reloaded->plural;
        $target = word_names::TEST_RENAMED . 's';
        $t->assert('word->load plural for "' . word_names::TEST_RENAMED . '"', $result, $target);
        $result = $wrd_reloaded->description;
        $target = word_names::TEST_RENAMED . ' description';
        $t->assert('word->load description for "' . word_names::TEST_RENAMED . '"', $result, $target);
        $result = $wrd_reloaded->type_id;
        $target = $sys->typ_lst->phr_typ->id(phrase_type_shared::OTHER);
        $t->assert('word->load type_id for "' . word_names::TEST_RENAMED . '"', $result, $target);

        // check if the word parameter adding have been logged; the field changes are written to
        // the user sandbox row and shown with 'user' after the action if usr1 cannot change the
        // standard row e.g. because a previous run has left the standard row to another owner;
        // all three fields are written by the same save, so the marker of the plural row is reused
        $log_ui = $t->log_last_ui_by_field($wrd_reloaded, change_fields::FLD_WORD_PLURAL, $wrd_reloaded->id(), $msg);
        $usr_marker = $log_ui->is_user_sandbox_change() ? msg_id::LOG_USER->value . ' ' : '';
        $result = $log_ui->dsp(true);
        $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . users::SYSTEM_TEST_NAME . ' added ' . $usr_marker . '"' . word_names::TEST_RENAMED . 's"';
        $t->assert('word->load plural for "' . word_names::TEST_RENAMED . '" logged', $result, $target);
        $result = $t->log_last_by_field($wrd_reloaded, $msg, fields::FLD_DESCRIPTION, $wrd_reloaded->id(), true);
        $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . users::SYSTEM_TEST_NAME . ' changed ' . $usr_marker . 'to "' . word_names::TEST_RENAMED . ' description" from "' . word_names::TEST_ADD_COM . '"';
        $t->assert('word->load description for "' . word_names::TEST_RENAMED . '" logged', $result, $target);
        $t->assert('word->load ref_2 for "' . word_names::TEST_RENAMED . '" logged', $result, $target);
        $result = $t->log_last_by_field($wrd_reloaded, $msg, change_fields::FLD_PHRASE_TYPE, $wrd_reloaded->id(), true);
        $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . users::SYSTEM_TEST_NAME . ' added ' . $usr_marker . '"differentiator filler"';
        $t->assert('word->load type_id for "' . word_names::TEST_RENAMED . '" logged', $result, $target);

        $test_name = 'check if a user-specific word is created if another user changes the word to ' . word_names::TEST_RENAMED;
        $wrd_usr2 = new word($t->usr2);
        $wrd_usr2->load_by_name(word_names::TEST_RENAMED, $msg);
        $wrd_usr2->plural = word_names::TEST_RENAMED . 's2';
        $wrd_usr2->description = word_names::TEST_RENAMED . ' description2';
        $wrd_usr2->type_id = $sys->typ_lst->phr_typ->id(phrase_type_shared::TIME);
        $t->assert_true($test_name, $wrd_usr2->save($msg), $t::TIMEOUT_LIMIT_DB_MULTI);

        // check if a user-specific word changes have been saved
        $wrd_usr2_reloaded = new word($t->usr2);
        $wrd_usr2_reloaded->load_by_name(word_names::TEST_RENAMED, $msg);
        $result = $wrd_usr2_reloaded->plural;
        $target = word_names::TEST_RENAMED . 's2';
        $t->assert('word->load plural for "' . word_names::TEST_RENAMED . '"', $result, $target);
        $result = $wrd_usr2_reloaded->description;
        $target = word_names::TEST_RENAMED . ' description2';
        $t->assert('word->load description for "' . word_names::TEST_RENAMED . '"', $result, $target);
        $result = $wrd_usr2_reloaded->type_id;
        $target = $sys->typ_lst->phr_typ->id(phrase_type_shared::TIME);
        $t->assert('word->load type_id for "' . word_names::TEST_RENAMED . '"', $result, $target);

        // ... and the user overwrites for the 'my' tab list the changed field with both values
        $test_name = 'the user overwrites list the plural with the user and the standard value';
        $usr_ovr = $wrd_usr2_reloaded->user_overwrites_api_array(new user_message($t->usr2));
        $ovr_key = array_search(word_fields::FLD_PLURAL, array_column($usr_ovr, json_fields::FIELD));
        $t->assert_true($test_name, $ovr_key !== false);
        if ($ovr_key !== false) {
            $test_name = '... with the user value of the plural';
            $t->assert($test_name, $usr_ovr[$ovr_key][json_fields::USR_VALUE], word_names::TEST_RENAMED . 's2');
            $test_name = '... and a standard value that differs from the user value';
            $t->assert_true($test_name, $usr_ovr[$ovr_key][json_fields::STD_VALUE] != word_names::TEST_RENAMED . 's2');
        }

        // check the word for the original user remains unchanged
        $wrd_reloaded = $t_db->load_word($msg, word_names::TEST_RENAMED);
        $result = $wrd_reloaded->plural;
        $target = word_names::TEST_RENAMED . 's';
        $t->assert('word->load plural for "' . word_names::TEST_RENAMED . '" unchanged for user 1', $result, $target);

        // ... and the shared overwrite of user 2 is listed for user 1 in the others tab data
        $test_name = 'the other overwrites list the plural of the partner user';
        $oth_ovr = $wrd_reloaded->other_overwrites_api_array(new user_message($t->usr1));
        $oth_found = false;
        foreach ($oth_ovr as $oth_row) {
            if ($oth_row[json_fields::FIELD] == word_fields::FLD_PLURAL
                and $oth_row[json_fields::USER_NAME] == users::SYSTEM_TEST_PARTNER_NAME
                and $oth_row[json_fields::USR_VALUE] == word_names::TEST_RENAMED . 's2') {
                $oth_found = true;
            }
        }
        $t->assert_true($test_name, $oth_found);
        $result = $wrd_reloaded->description;
        $target = word_names::TEST_RENAMED . ' description';
        $t->assert('word->load description for "' . word_names::TEST_RENAMED . '" unchanged for user 1', $result, $target);
        $result = $wrd_reloaded->type_id;
        $target = $sys->typ_lst->phr_typ->id(phrase_type_shared::OTHER);
        $t->assert('word->load type_id for "' . word_names::TEST_RENAMED . '" unchanged for user 1', $result, $target);

        // TODO Prio 2 check that the changed word name cannot be used for a verb, triple or formula anymore

        $test_name = 'check if undo all specific changes removes the user word ' . word_names::TEST_RENAMED;
        $wrd_usr2 = new word($t->usr2);
        $wrd_usr2->load_by_name(word_names::TEST_RENAMED, $msg);
        $wrd_usr2->plural = word_names::TEST_RENAMED . 's';
        $wrd_usr2->description = word_names::TEST_RENAMED . ' description';
        $wrd_usr2->type_id = $sys->typ_lst->phr_typ->id(phrase_type_shared::OTHER);
        $t->assert_true($test_name, $wrd_usr2->save($msg), $t::TIMEOUT_LIMIT_DB_MULTI);

        // check if a user-specific word changes have been saved
        $wrd_usr2_reloaded = new word($t->usr2);
        $wrd_usr2_reloaded->load_by_name(word_names::TEST_RENAMED, $msg);
        $result = $wrd_usr2_reloaded->plural;
        $target = word_names::TEST_RENAMED . 's';
        $t->assert('word->load plural for "' . word_names::TEST_RENAMED . '" unchanged now also for user 2', $result, $target);
        $result = $wrd_usr2_reloaded->description;
        $target = word_names::TEST_RENAMED . ' description';
        $t->assert('word->load description for "' . word_names::TEST_RENAMED . '" unchanged now also for user 2', $result, $target);
        $result = $wrd_usr2_reloaded->type_id;
        $target = $sys->typ_lst->phr_typ->id(phrase_type_shared::OTHER);
        $t->assert('word->load type_id for "' . word_names::TEST_RENAMED . '" unchanged now also for user 2', $result, $target);

        // display
        // the phrase page of phrase 1 as the calling page becomes the back part of the link
        $phr_id = 1;
        $back_part = '&amp;' . url_var::BACK . url_var::MASK . '=' . views::PHRASE_ID
            . '&amp;' . url_var::BACK . url_var::ID . '=' . $phr_id;
        $target = '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ID . '&amp;id=' . $wrd_read->id() . $back_part . '" title="' . word_names::MATH_COM . '">' . word_names::MATH . '</a>';
        $wrd_read_ui = new word_ui($wrd_read->api_json());
        $result = $wrd_read_ui->name_link([url_var::MASK => views::PHRASE_ID, url_var::ID => $phr_id]);
        $t->assert('word->display "' . word_names::MATH . '"', $result, $target);

        // the frontend load of an existing word fills the object from the api
        $test_name = 'frontend load by id fills the word from the api';
        $msg_ui = new user_message_ui();
        $wrd_load_ui = new word_ui();
        $t->assert_true($test_name, $wrd_load_ui->load_by_id($wrd_read->id(), $msg_ui));
        $t->assert($test_name . ' name', $wrd_load_ui->name(), word_names::MATH);

        // check if user 2 can exclude a word without influencing user 1
        $wrd_usr1 = $t_db->load_word($msg, word_names::TEST_RENAMED);
        $wrd_usr2 = $t_db->load_word($msg, word_names::TEST_RENAMED, $t->usr2);
        $msg_usr2 = new user_message($t->usr2);
        $wrd_usr2->del($msg_usr2);
        $wrd_usr2_reloaded = $t_db->load_word($msg, word_names::TEST_RENAMED, $t->usr2);
        $target = '';
        $result = $wrd_usr2_reloaded->name_dsp();
        $t->assert('user 2 has deleted word "' . word_names::TEST_RENAMED . '"', $result, $target);
        $wrd_usr1_reloaded = $t_db->load_word($msg, word_names::TEST_RENAMED);
        $target = $wrd_usr1->name_dsp();
        $result = $wrd_usr1_reloaded->name_dsp();
        $t->assert('but the word "' . word_names::TEST_RENAMED . '" is still the same for user 1', $result, $target);
        $test_name = '... and user 2 is told that the used word has only been hidden for user 2';
        $del_txt = $msg_usr2->text();
        $t->assert($test_name, $del_txt, $this->excluded_notice($t, word_names::TEST_RENAMED));

        $test_name = 'delete the word also for user 1';
        $del_id = $wrd_usr1_reloaded->id();
        $del_msg = new user_message($t->usr1);
        // the owner and the other user who still uses the word decide if the word is deleted or only excluded
        $del_users = 'owner ' . $wrd_usr1_reloaded->owner_id() . ', changer ' . $wrd_usr1_reloaded->changer($del_msg) . ': ';
        $wrd_usr1_reloaded->del($del_msg);
        $wrd_usr1_deleted = new word($t->usr1);
        $wrd_usr1_deleted->load_by_name(word_names::TEST_RENAMED, $msg);
        $t->assert($test_name, $wrd_usr1_deleted->id(), 0, $t::TIMEOUT_LIMIT_DB, $del_users . $del_msg->all_message_text());

        // the frontend load of the deleted word reports a clean not-found message to the user
        // instead of mapping the backend error json (e.g. for a stale link to a deleted object)
        $test_name = 'frontend load by the deleted id reports the word as not found';
        $wrd_del_ui = new word_ui();
        $t->assert_false($test_name, $wrd_del_ui->load_by_id($del_id, $msg_ui));
        $t->assert_true($test_name . ' message', $msg_ui->has_msg_id(msg_id::OBJECT_NOT_FOUND));

        // TODO Prio 2 test the creation of a new scaling word e.g. dozen for 12
        //      and adding a related formula and calculating values based on the added formula
        // TODO Prio 2 test the creation of a new time word e.g. year 2042

        // TODO Prio 2 redo the user-specific word changes including changing the default view
        // check if the user-specific changes can be removed with one click

        // check if the deletion request has been logged
        //$wrd = new word($t->usr1);

        // check if the deletion has been requested
        //$wrd = new word($t->usr1);

        // confirm the deletion requested
        //$wrd = new word($t->usr1);

        // check if the confirmation of the deletion requested has been logged
        //$wrd = new word($t->usr1);

        // check if the word has been deleted
        //$wrd = new word($t->usr1);

        // review and check if still needed
        // main word from url
        /*
        $wrd = new word($t->usr1);
        $wrd->usr = $t->usr1;
        $wrd->main_wrd_from_txt($wrd_read->id() . ',' . $wrd_read->id);
        $target = word::TEST_NAME_READ;
        $result = $wrd_by_name->name();
        $t->assert('word->main_wrd_from_txt', $result, $target);
        */

        // controlled deletion of the share test word before the fallback cleanup: it is created by the
        // normal user (see create_test_words), so load it as that owner and request the deletion as that
        // owner, then assert the row is really gone instead of leaving it for the fallback cleanup below;
        // the share price value of create_test_values and the formula links of create_test_formula_links
        // are removed first, because del() only excludes a used word
        $test_name = 'a word that only formulas are linked to is used by data';
        // a message of its own, so that the asserts show the reason of this delete and not an earlier message
        $del_msg = new user_message($t->usr1);
        $val_share = $t_db->load_value([word_names::TEST_SHARE, word_names::TEST_CHF]);
        $val_share->del($del_msg);
        // the value is created by usr1 (see test_db_load::add_value), so the delete removes the row and does not exclude it
        $val_test_name = 'the share price value is deleted';
        $val_chk = $t_db->load_value([word_names::TEST_SHARE, word_names::TEST_CHF]);
        $val_left = $val_chk->is_saved();
        $val_reason = '';
        if ($val_left) {
            $val_reason = $del_msg->text() . ' owner id: ' . $val_chk->owner_id()
                . ' changer id: ' . $val_chk->changer($del_msg) . ' excluded: ' . var_export($val_chk->is_excluded(), true);
        }
        $t->assert($val_test_name, $val_left, false, $t::TIMEOUT_LIMIT_DB_MULTI, $val_reason);
        $wrd_share = $t_db->load_word($del_msg, word_names::TEST_SHARE);
        $is_used = $wrd_share->used_by_data($del_msg);
        $t->assert_true($test_name, $is_used);
        // negative: without the formula links nothing uses the word any more
        $test_name = '... but not any more without the formula links';
        foreach ([formula_names::SYSTEM_TEST_RATIO, formula_names::SYSTEM_TEST_SECTOR] as $frm_name) {
            $frm_lnk = new formula_link($t->usr1);
            $frm_lnk->load_by_link($t_db->load_formula($frm_name), $wrd_share->phrase(), $del_msg);
            $frm_lnk->del($del_msg);
        }
        // only the value, because a formula link logs to the link changes, which this cleanup does not cover
        $t->cleanup_change_log_of_deleted([$val_share]);
        $is_used = $wrd_share->used_by_data($del_msg);
        $used_by = $is_used ? $this->used_by_text($wrd_share) : '';
        $t->assert($test_name, $is_used, false, $t::TIMEOUT_LIMIT_DB_MULTI, $used_by);
        $test_name = 'delete word "' . word_names::TEST_SHARE . '"';
        $wrd_share->del($del_msg);
        $wrd_share_deleted = new word($t->usr1);
        $wrd_share_deleted->load_by_name(word_names::TEST_SHARE, $del_msg);
        $share_id = $wrd_share_deleted->id();
        // an empty used by text means that not the data, but the owner or the changes of another user keep the word
        $del_reason = $del_msg->text();
        if ($share_id != 0) {
            $del_reason .= ' used by: ' . $this->used_by_text($wrd_share_deleted)
                . ' owner id: ' . $wrd_share_deleted->owner_id() . ' user id: ' . $t->usr1->id();
        }
        $t->assert($test_name, $share_id, 0, $t::TIMEOUT_LIMIT_DB_MULTI, $del_reason);
        // negative: a word that nothing uses any more is deleted, so it is not reported as only hidden
        $test_name = '... and the user is not told that the word has only been hidden';
        $del_txt = $del_msg->text();
        $t->assert_text_not_contains($test_name, $del_txt, $this->excluded_notice($t, word_names::TEST_SHARE));

        $this->assert_delete_quoted_name($t, $ts);
        $this->assert_delete_usage($t, $ts);

        // cleanup - fallback delete
        $t_wrd->cleanup_without_created($ts);
        // cleanup - including related formulas
        $t_frm->cleanup($ts);

        // test if there are any test leftovers in the database and report which
        $t->check_cleanup($msg, library::class_to_name(word::class));

    }

    /**
     * the same parts as word::used_by_data, so that a failed check shows what still uses the word
     *
     * @param word $wrd the word that is expected to be no longer used
     * @return string the objects that still use the word, empty if nothing uses it
     */
    /**
     * the translation of a word: the owner writes the standard, another user an own row only if it differs,
     * the load in a language reads the translation of the user before the standard and the default language
     * stays unchanged (docs/llm/dev-log/2026-12-07_language_L2a.md)
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function assert_translations(test_cleanup $t, string $ts): void
    {
        $t_db = new test_db_load($t);
        $t->subheader($ts . 'translation');
        $msg = new user_message($t->usr1);
        // the language of a request is the field of the message that the api entry point sets
        $msg_de = new user_message($t->usr1);
        $msg_de->lan_id = languages::TRANSLATE_ID;
        $msg_de2 = new user_message($t->usr2);
        $msg_de2->lan_id = languages::TRANSLATE_ID;
        $name_de = word_names::TEST_ADD . ' ' . languages::TRANSLATE;
        $name_de2 = $name_de . ' 2';

        $test_name = 'the owner adds the standard translation';
        $wrd = $t_db->load_word($msg, word_names::TEST_ADD);
        $wrd_id = $wrd->id();
        $this->save_translation($wrd, $name_de, $msg);
        $wrd_de = new word($t->usr1);
        $wrd_de->load_by_id($wrd_id, $msg_de);
        $t->assert($test_name, $wrd_de->name(), $name_de, $t::TIMEOUT_LIMIT_DB, $msg_de->text());
        $test_name = '... the name in the default language is unchanged';
        $wrd_en = new word($t->usr1);
        $wrd_en->load_by_id($wrd_id, $msg);
        $t->assert($test_name, $wrd_en->name(), word_names::TEST_ADD);
        $test_name = '... and the translated name finds the word in its language';
        $wrd_by_name = new word($t->usr1);
        $found_id = $wrd_by_name->load_by_name_in_language($name_de, languages::TRANSLATE_ID, $msg);
        $t->assert($test_name, $found_id, $wrd_id);
        $test_name = '... but not in the default language';
        $wrd_by_name = new word($t->usr1);
        $found_id = $wrd_by_name->load_by_name($name_de, $msg);
        $t->assert($test_name, $found_id, 0);

        $test_name = 'another user adds an own translation';
        $wrd2 = $t_db->load_word(new user_message($t->usr2), word_names::TEST_ADD);
        $this->save_translation($wrd2, $name_de2, $msg_de2);
        $wrd_de = new word($t->usr2);
        $wrd_de->load_by_id($wrd_id, $msg_de2);
        $t->assert($test_name, $wrd_de->name(), $name_de2, $t::TIMEOUT_LIMIT_DB, $msg_de2->text());
        $test_name = '... which the owner does not see';
        $wrd_de = new word($t->usr1);
        $wrd_de->load_by_id($wrd_id, $msg_de);
        $t->assert($test_name, $wrd_de->name(), $name_de);
        $test_name = '... and is removed if it is the same as the standard';
        $this->save_translation($wrd2, $name_de, $msg_de2);
        $rows = $this->translation_users($wrd, $msg);
        $t->assert($test_name, $rows, [$t->usr1->id()]);

        $test_name = 'the owner changes the standard translation';
        $this->save_translation($wrd, $name_de2, $msg);
        $wrd_de = new word($t->usr2);
        $wrd_de->load_by_id($wrd_id, $msg_de2);
        $t->assert($test_name, $wrd_de->name(), $name_de2);
        $test_name = '... and the row of the owner stays also if it is the same as the default language';
        $this->save_translation($wrd, word_names::TEST_ADD, $msg);
        $rows = $this->translation_users($wrd, $msg);
        $t->assert($test_name, $rows, [$t->usr1->id()]);

        // negative: a translated name that another word already has in the language is refused
        $test_name = 'a translated name that another word has in the language is refused';
        $this->save_translation($wrd, $name_de, $msg);
        $wrd_other = $t_db->load_word($msg, word_names::TEST_2021);
        $other_msg = new user_message($t->usr1);
        $this->save_translation($wrd_other, $name_de, $other_msg);
        $t->assert_text_contains($test_name, $other_msg->text(), $name_de);

        $test_name = 'a new owner takes over the standard translation';
        $wrd_adm = $t_db->load_word(new user_message($t->usr_admin), word_names::TEST_ADD);
        $msg_adm = new user_message($t->usr_admin);
        $wrd_adm->take_ownership($t->usr2, $msg_adm);
        $rows = $this->translation_users($wrd, $msg);
        $t->assert($test_name, $rows, [$t->usr2->id()], $t::TIMEOUT_LIMIT_DB, $msg_adm->text());
        $test_name = '... and the change log names the admin who has requested the new owner';
        $log_ui = $t->log_last_ui_by_field($wrd, change_fields::FLD_USER_ID, $wrd_id, $msg);
        $log_usr_id = $log_ui->usr?->id();
        $t->assert($test_name, $log_usr_id, $t->usr_admin->id());
        // negative: the new owner has not requested the change, so it is the changed value and not the user of the entry
        $test_name = '... and the new owner only as the changed value';
        $new_owner_id = (string)$t->usr2->id();
        $t->assert($test_name, $log_ui->new_value, $new_owner_id);
        $test_name = '... also for the translation that is moved to the new owner';
        $log_ui = $t->log_last_ui_by_field($wrd, change_fields::FLD_WORD_NAME, $wrd_id, $msg);
        $log_usr_id = $log_ui->usr?->id();
        $t->assert($test_name, $log_usr_id, $t->usr_admin->id());
        // the first user is the owner again for the following tests
        $wrd_adm = $t_db->load_word(new user_message($t->usr_admin), word_names::TEST_ADD);
        $wrd_adm->take_ownership($t->usr1, $msg_adm);

        $test_name = 'the owner removes the standard translation';
        $wrd = $t_db->load_word($msg, word_names::TEST_ADD);
        $this->save_translation($wrd, '', $msg);
        $rows = $this->translation_users($wrd, $msg);
        $t->assert($test_name, $rows, []);
        $msg->reset();

        $this->assert_translation_delete($t, $ts);
    }

    /**
     * the delete of a word removes its translations of every user and language, which would else keep the
     * foreign key to the deleted standard row, and logs each removal with its language
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function assert_translation_delete(test_cleanup $t, string $ts): void
    {
        global $sys;

        $t_db = new test_db_load($t);
        $t->subheader($ts . 'delete with translations');
        $msg = new user_message($t->usr1);
        $msg2 = new user_message($t->usr2);
        $name_de = word_names::TEST_ADD_GROUP_PRIME . ' ' . languages::TRANSLATE;
        $wrd = $t_db->test_word($msg, word_names::TEST_ADD_GROUP_PRIME);
        $wrd_id = $wrd->id();
        $this->save_translation($wrd, $name_de, $msg);
        $wrd2 = $t_db->load_word($msg2, word_names::TEST_ADD_GROUP_PRIME);
        $this->save_translation($wrd2, $name_de . ' 2', $msg2);
        $test_name = 'the word has the translation of the owner and of another user';
        $rows = $this->translation_users($wrd, $msg);
        $t->assert($test_name, $rows, [$t->usr1->id(), $t->usr2->id()]);

        $test_name = 'a word with translations of two users is deleted';
        $wrd->del($msg);
        $wrd_del = new word($t->usr1);
        $wrd_del->load_by_id($wrd_id, $msg);
        $t->assert($test_name, $wrd_del->id(), 0, $t::TIMEOUT_LIMIT_DB, $msg->text());
        $test_name = '... together with its translations';
        $rows = $this->translation_users($wrd, $msg);
        $t->assert($test_name, $rows, []);
        $test_name = '... and the change log names the language of a removed translation';
        $usr_tbl_id = new sql_creator()->table_id(word::class, new sql_type_list([sql_type::USER]));
        $fld_id = $sys->typ_lst->cng_fld->id($usr_tbl_id . word_fields::FLD_NAME);
        $log = new change($t->usr1);
        $log->load_by_field_row_and_language($fld_id, $wrd_id, languages::TRANSLATE_ID, $msg);
        $t->assert($test_name, $log->language_id, languages::TRANSLATE_ID);
        $msg->reset();

        // the change log of the deleted test word is found by its reserved name in the logged values
        $t->cleanup_change_log(new word($t->usr1), [word_names::TEST_ADD_GROUP_PRIME]);
    }

    /**
     * the name of a deleted word is a parameter of the prepared delete call, so a quote is logged unchanged and
     * never ends the text of the sql (security finding 2)
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function assert_delete_quoted_name(test_cleanup $t, string $ts): void
    {
        $t_db = new test_db_load($t);
        $t->subheader($ts . 'delete of a name with a quote');
        $msg = new user_message($t->usr1);

        $test_name = 'the delete of a word with a quote logs the name with the quote';
        $old_value = $this->deleted_name_logged($t, word_names::TEST_QUOTED, $msg);
        $t->assert($test_name, $old_value, word_names::TEST_QUOTED, $t::TIMEOUT_LIMIT_DB, $msg->text());
        // negative: the doubled quote of the sample call never reaches the database
        $test_name = '... and not with a doubled quote';
        $t->assert_text_not_contains($test_name, $old_value ?? '', "O''Brien");
        $test_name = '... and the word is deleted';
        $t->assert($test_name, $t_db->load_word($msg, word_names::TEST_QUOTED)->id(), 0);
        // the control: a name without a quote is logged the same way
        $test_name = 'the delete of a word without a quote logs the name';
        $old_value = $this->deleted_name_logged($t, word_names::TEST_UNQUOTED, $msg);
        $t->assert($test_name, $old_value, word_names::TEST_UNQUOTED, $t::TIMEOUT_LIMIT_DB, $msg->text());

        $t->cleanup_change_log(new word($t->usr1), [word_names::TEST_QUOTED, word_names::TEST_UNQUOTED]);
    }

    /**
     * @param test_cleanup $t the test environment
     * @param string $name the reserved test name of the word that is added and deleted
     * @param user_message $msg with the user who adds and deletes the word and to collect the problems
     * @return string|null the old value of the name in the change log row of the delete
     */
    private function deleted_name_logged(test_cleanup $t, string $name, user_message $msg): ?string
    {
        $t_db = new test_db_load($t);
        $wrd = $t_db->test_word($msg, $name);
        $wrd_id = $wrd->id();
        $wrd->del($msg);
        $log_ui = $t->log_last_ui_by_field($wrd, change_fields::FLD_WORD_NAME, $wrd_id, $msg);
        return $log_ui->old_value;
    }

    /**
     * the usage check of a word delete counts also a triple that the deleting user has excluded and a text value,
     * so a used word is only excluded and not deleted for everybody (security finding 16)
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function assert_delete_usage(test_cleanup $t, string $ts): void
    {
        $t_db = new test_db_load($t);
        $t->subheader($ts . 'usage check of a delete');
        $msg = new user_message($t->usr1);
        $msg2 = new user_message($t->usr2);

        $trp = $t_db->test_triple($msg, word_names::TEST_USED_BY_EXCLUDED, verbs::IS, word_names::TEST_PARENT);
        $trp2 = $t_db->load_triple($msg2, word_names::TEST_USED_BY_EXCLUDED, verbs::IS, word_names::TEST_PARENT);
        $trp2->del($msg2);
        $wrd2 = $t_db->load_word($msg2, word_names::TEST_USED_BY_EXCLUDED);
        $test_name = 'a triple that the deleting user has excluded is hidden for the user';
        $trp_lst = new triple_list($t->usr2);
        $trp_lst->load_by_phr($wrd2->phrase(), $msg2);
        $t->assert_true($test_name, $trp_lst->is_empty());
        $test_name = '... but still uses the word';
        $t->assert_true($test_name, $wrd2->used_by_data($msg2));
        // negative: without the triple nothing uses the word
        $test_name = 'without the triple the word is not used';
        $trp->del($msg);
        $wrd = $t_db->load_word($msg, word_names::TEST_USED_BY_EXCLUDED);
        $t->assert_false($test_name, $wrd->used_by_data($msg));
        $wrd->del($msg);

        $wrd_txt = $t_db->test_word($msg, word_names::TEST_USED_BY_TEXT);
        $grp = $t_db->load_phrase_list([word_names::TEST_USED_BY_TEXT])->get_grp_id($msg);
        $val_txt = new value_text($t->usr1, values::TEXT, $grp);
        $val_txt->save($msg);
        $test_name = 'a word used only by a text value is used by data';
        $t->assert_true($test_name, $wrd_txt->used_by_data($msg));
        // negative: without the text value nothing uses the word
        $test_name = '... but not any more without the text value';
        $val_txt->del($msg);
        $t->assert_false($test_name, $wrd_txt->used_by_data($msg));
        $wrd_txt->del($msg);
        $test_name = '... and the words are deleted';
        $wrd_ids = [
            $t_db->load_word($msg, word_names::TEST_USED_BY_EXCLUDED)->id(),
            $t_db->load_word($msg, word_names::TEST_USED_BY_TEXT)->id()
        ];
        $t->assert($test_name, $wrd_ids, [0, 0], $t::TIMEOUT_LIMIT_DB, $msg->text());

        $t->cleanup_change_log_of_deleted([$trp, $val_txt, $wrd, $wrd_txt]);
    }

    /**
     * @param word $wrd the word with the user who writes the translation
     * @param string $name the name in the language; empty to remove the translation of the user
     * @param user_message $msg to collect the problems of the save
     */
    private function save_translation(word $wrd, string $name, user_message $msg): void
    {
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $name;
        $wrd->trl_lst = new translation_list();
        $wrd->trl_lst->add($trl);
        $wrd->save_translations($msg);
    }

    /**
     * @param word $wrd the word as loaded from the database
     * @param user_message $msg to collect the problems of the load
     * @return array the ids of the users that have a translation of the word, sorted
     */
    private function translation_users(word $wrd, user_message $msg): array
    {
        global $db_con;
        $qp = $wrd->load_sql_translations($db_con->sql_creator());
        $db_rows = $db_con->get($qp, $msg, 'translation test');
        // a failed read is reported on $msg and gives no user
        if (!is_array($db_rows)) {
            $db_rows = [];
        }
        $usr_ids = array_column($db_rows, user_db::FLD_ID);
        sort($usr_ids);
        return $usr_ids;
    }

    private function used_by_text(word $wrd): string
    {
        $msg = new user_message($wrd->get_user());
        $phr = $wrd->phrase();
        $val_lst = new value_list($wrd->get_user());
        $val_lst->load_by_phr($phr, $msg, 1);
        $res_lst = new result_list($wrd->get_user());
        $res_lst->load_by_phrase($phr, $msg);
        $frm_lst = new formula_list($wrd->get_user());
        $frm_lst->load_by_phr($phr, $msg);
        $frm_ref_lst = new formula_list($wrd->get_user());
        $frm_ref_lst->load_by_word_ref($wrd, $msg);
        $trp_lst = new triple_list($wrd->get_user());
        $trp_lst->load_by_phr($phr, $msg);
        $parts = [
            'values' => $val_lst,
            'results' => $res_lst,
            'linked formulas' => $frm_lst,
            'formula expressions' => $frm_ref_lst,
            'triples' => $trp_lst
        ];
        $result = '';
        foreach ($parts as $part => $lst) {
            if (!$lst->is_empty()) {
                $result .= $part . ': ' . $lst->dsp_id() . '; ';
            }
        }
        return $result . $msg->text();
    }

    /**
     * @param test_cleanup $t the test environment with the test users
     * @param string $name the name of the word that del() has only excluded
     * @return string the notice of del() that the used word has only been hidden for the user
     */
    private function excluded_notice(test_cleanup $t, string $name): string
    {
        $exp_msg = new user_message($t->usr1);
        $exp_msg->add(msg_id::DELETE_EXCLUDED_IN_USE, [
            msg_id::VAR_CLASS_NAME => library::class_to_name_translated(word::class),
            msg_id::VAR_NAME => $name
        ], true);
        return $exp_msg->text();
    }

    /**
     * create some fixed words that are used for db read unit testing
     * these words are not expected to be changed and cannot be changed by the normal users
     *
     * @param all_tests|a_selected_test $t
     * @return void
     */
    function create_test_words(all_tests|a_selected_test $t): void
    {
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);
        $msg_sys = new user_message($t->usr_system);

        // start the test section (ts)
        $ts = 'db create test words ';
        $t->header($ts);

        // Check words with types
        // TODO Prio 2 move outside create_test_words
        foreach (word_names::WORDS_SCALING as $word_name) {
            $t_db->test_word($msg_sys, $word_name, phrase_type_shared::SCALING);
        }
        foreach (word_names::WORDS_SCALING_HIDDEN as $word_name) {
            $t_db->test_word($msg_sys, $word_name, phrase_type_shared::SCALING_HIDDEN);
        }
        foreach (word_names::WORDS_PERCENT as $word_name) {
            $t_db->test_word($msg_sys, $word_name, phrase_type_shared::PERCENT);
        }

        foreach (word_names::TEST_WORDS_CREATE as $word_name) {
            $t_db->test_word($msg, $word_name, null);
        }
        foreach (word_names::TEST_WORDS_MEASURE as $word_name) {
            $t_db->test_word($msg, $word_name, phrase_type_shared::MEASURE);
        }
        foreach (word_names::TEST_WORDS_SCALING as $word_name) {
            $t_db->test_word($msg, $word_name, phrase_type_shared::SCALING);
        }
        $prev_word_name = null;
        foreach (word_names::TEST_WORDS_TIME_YEAR as $word_name) {
            $t_db->test_triple($msg, $word_name, verbs::IS, words::YEAR_CAP);
            $t_db->test_word($msg, $word_name, phrase_type_shared::TIME);
            if ($prev_word_name != null) {
                $t_db->test_triple($msg, $word_name, verbs::FOLLOW, $prev_word_name);
            }
            $prev_word_name = $word_name;
        }
    }

    /**
     * remove an object that a test expects to be refused, so that a wrongly saved row does not stay in the database
     * @param verb|triple|formula $obj the object whose save is expected to be refused
     * @param test_cleanup $t the test environment with the test user
     */
    private function del_if_saved(verb|triple|formula $obj, test_cleanup $t): void
    {
        if ($obj->id() > 0) {
            $obj->del(new user_message($t->usr1)); // not reported: the assert of the refused save reports the wrongly saved object
        }
    }

}
