<?php

/*

    test/php/unit_write/value_tests.php - write test VALUES to the database and check the results
    -----------------------------------
  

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

include_once paths::MODEL_GROUP . 'group.php';
include_once paths::SHARED_CONST . 'groups.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_ENUM . 'change_fields.php';
include_once paths::SHARED_TYPES . 'share_types.php';
include_once paths::SHARED . 'group_id_url.php';
include_once paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_prime;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\figure\figure as figure_ui;
use Zukunft\ZukunftCom\main\php\web\log\change_log_named;
use Zukunft\ZukunftCom\main\php\web\value\value as value_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Config as shared_config;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\utils\test_lib;

class value_write_tests
{

    // const only used for these write tests
    const int NUMBER_TEST = 123456789;
    const int NUMBER_ADD2 = 234567890;
    const int NUMBER_ADD = 987654321;
    const int NUMBER_CHANGED = 23456;

    function run(test_cleanup $t): void
    {
        global $ui_sys;
        global $mtr;

        // init
        $t->name = 'value->';
        $t_val = new test_values($t);
        $t_wrd = new test_words($t);
        $t_phr = new test_phrases($t);
        $t_db = new test_db_load($t);
        $tl = new test_lib();
        $lib = new library();
        $msg = new user_message($t->usr1);
        $msg_ui = new user_message_ui();
        // the values that this test adds, which it removes itself before its test words (see the cleanup at the end)
        $val_ids = [];

        // start the test section (ts)
        $ts = 'db write value ';
        $t->header($ts);
        // cleanup any leftovers of a previous failed test run (values first because they use words)
        $t_val->cleanup($ts);
        $t_wrd->cleanup_without_created($ts);

        $t->subheader($ts . 'prepare');
        $t->assert_write_named($t_wrd->word_filled_add(), word_names::TEST_ADD, $msg);

        $t->subheader($ts . 'create');
        $test_name = 'create test word used for test values';


        // test another rebuild_grp_id by value id
        $chk_phr_grp = $t_db->load_word_list(array(
            word_names::CANTON,
            word_names::ZH,
            word_names::INHABITANTS,
            word_names::MIO,
            word_names::YEAR_2020))->get_grp($msg);
        $chk_val = new value($t->usr1);
        // the id is set by the group also if no row is found, so the found row is remembered for the assert
        $chk_found = false;
        if ($chk_phr_grp != null) {
            $chk_found = $chk_val->load_by_grp($chk_phr_grp, $msg);
        }
        if (!$chk_val->is_id_set()) {
            $chk_phr_grp = $t_db->load_word_list(array(
                word_names::CANTON,
                word_names::ZH,
                word_names::INHABITANTS,
                word_names::MIO))->get_grp($msg);
            $chk_val = new value($t->usr1);
            if ($chk_phr_grp != null) {
                $chk_found = $chk_val->load_by_grp($chk_phr_grp, $msg);
            }
        }
        if (!$chk_val->is_id_set()) {
            $result = 'No value found for ' . $chk_phr_grp->dsp_id() . '.';
            $t->assert(', value->check for value id "' . $chk_phr_grp->dsp_id() . '"', $result, true, $t::TIMEOUT_LIMIT_DB_MULTI);
        } else {
            $result = $chk_val->check($msg);
            $t->assert(', value->check for value id "' . $chk_phr_grp->dsp_id() . '"', $result, true, $t::TIMEOUT_LIMIT_DB_MULTI);

            // ... and check the number
            $result = $chk_val->number();
            $target = values::CANTON_ZH_INHABITANTS_2020_IN_MIO;
            $load_info = '';
            if ($result != $target) {
                $load_info = $chk_found ? 'row found' : 'no row found';
                $load_info .= ', excluded: ' . var_export($chk_val->is_excluded(), true) . ' ' . $msg->text();
                // the group of create_test_values is based on a phrase list and not on a word list
                $phr_lst_create = $t_db->load_phrase_list([word_names::CANTON, word_names::ZH,
                    word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2020]);
                $load_info .= ', group of create_test_values: ' . $phr_lst_create->get_grp_id($msg, false)?->id();
                // the values that really exist for the canton Zurich
                $info_msg = new user_message($t->usr1);
                $zh_val_lst = new value_list($t->usr1);
                $zh_val_lst->load_by_phr($t_db->load_word($info_msg, word_names::ZH)->phrase(), $info_msg);
                $load_info .= ', values of ' . word_names::ZH . ': ' . $zh_val_lst->dsp_id() . ' ' . $info_msg->text();
            }
            $t->assert(', value->load for "' . $chk_phr_grp->dsp_id() . '"', $result, $target,
                $t::TIMEOUT_LIMIT, $load_info);

            // ... and check the words loaded
            $result = $chk_val->name();
            $target = word_names::YEAR_2020 . ','
                . word_names::CANTON . ','
                . word_names::INHABITANTS . ','
                . word_names::MIO . ','
                . word_names::ZH;
            $t->assert(', value->load words', $result, $target);

            // ... and check the word reloading by group
            $chk_val->phr_lst()->set_lst(array());
            $chk_val->load_phrases($msg);
            if (!$chk_val->phr_lst()->is_empty()) {
                // TODO Prio 3 check if sort is needed
                //$chk_val->phr_lst()->wlsort();
                $result = $lib->dsp_array($chk_val->phr_names());
            } else {
                $result = '';
            }
            $t->assert(', value->load_phrases reloaded words', $result, $target);
        }

        // test load the word list object
        $phr_lst = $t_db->load_word_list(array(
            word_names::CANTON,
            word_names::ZH,
            word_names::INHABITANTS,
            word_names::MIO,
            word_names::YEAR_2020));
        //$phr_lst->ex_time($msg);
        $grp = $phr_lst->get_grp($msg);
        if (!$grp->is_id_set()) {
            $result = 'No word list found.';
        } else {
            $val = new value($t->usr1);
            $val->load_by_grp($grp, $msg);
            $result = '';
            if (!$val->is_id_set()) {
                $result = 'No value found for ' . $val->dsp_id() . '.';
            } else {
                if ($val->grp() != null) {
                    if ($val->phr_lst()->words() != null) {
                        $val_lst = $val->phr_lst()->names();
                        $result = array_diff($val_lst, $phr_lst->names());
                    }
                }
            }
        }
        $target = array();
        $t->assert(', value->load for group id "' . $grp->id() . '"', $result, $target);

        // test the formatting of a value (percent)
        $pct_val = $t_db->load_value(array(
            word_names::CANTON,
            word_names::ZH,
            words::CH,
            word_names::INHABITANTS,
            words::PCT,
            word_names::YEAR_2020));
        $api_msg = $pct_val->api_json([api_types::INCL_PHRASES]);
        $val_ui = new value_ui($api_msg);
        // the percent sign is not coded but given by the triple "% is symbol for percent" of
        // scaling.json, which normally reaches the page with the initial cache load; it is set here
        // as a phrase of the page, so that this test does not depend on the cache of the test setup
        $phr_lst_keep = $ui_sys->phr_lst;
        $ui_sys->phr_lst = $t_phr->list_percent_symbol_cache_ui();
        $result = $val_ui->value($msg_ui);
        $ui_sys->phr_lst = $phr_lst_keep;
        $target = number_format(round(values::SAMPLE_PCT * 100, 2), 2)
            . value_ui::UNIT_SEPARATOR . word_names::PERCENT_SYMBOL;
        $t->assert(', value->val_formatted for ' . $pct_val->dsp_id(), $result, $target);

        // test the scaling of a value
        // the scaling itself and the user messages for missing scaling types
        // are covered by the unit tests in value_tests "scaling"
        $phr_lst = $t_db->load_phrase_list(array(words::CH, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2020));
        $dest_phr_lst = new phrase_list($t->usr1);
        $dest_phr_lst->load_by_names(array(word_names::INHABITANTS, word_names::ONE), $msg);
        $mio_val = new value($t->usr1);
        $mio_val->load_by_grp($phr_lst->get_grp_id($msg), $msg);
        $result = $mio_val->scale($dest_phr_lst, $msg);
        $target = values::CH_INHABITANTS_2020_IN_MIO * 1000000;
        $t->assert(', value->val_scaling for a word list ' . $phr_lst->dsp_id(), $result, $target);
        $t->assert_true(', value->val_scaling reports no problem', $msg->is_ok());

        // test the figure object creation
        $phr_lst = $t_db->load_phrase_list(array(word_names::CANTON, word_names::ZH, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2020));
        $mio_val = new value($t->usr1);
        $mio_val->load_by_grp($phr_lst->get_grp_id($msg), $msg);
        $mio_val_ui = new value_ui();
        $mio_val_ui->set_from_json($mio_val->api_json([api_types::INCL_PHRASES]), $msg_ui);
        $fig = $mio_val->figure();
        $fig_ui = $tl->ui_obj($fig, new figure_ui());
        $result = $fig_ui->display_linked($msg_ui, [url_var::MASK => views::PHRASE_ID, url_var::ID => 1]);
        // the phrase id 1 given as the back parameter becomes the phrase page as the back part
        $back_part = '&amp;' . url_var::BACK . url_var::MASK . '=' . views::PHRASE_ID
            . '&amp;' . url_var::BACK . url_var::ID . '=1';
        // the group id of the value contains a '+', so the link names it in its short url form
        // without the '+' (see html_base::url_back and group_id_url)
        $grp_id_url = rawurlencode(group_id_url::to_url($mio_val_ui->id()));
        // the figure of a value opens the value edit view
        $target = '<a href="/http/view.php?m=' . views::VALUE_EDIT_ID . '&amp;id=' . $grp_id_url . $back_part . '">1.55</a>';
        $t->assert(', value->figure->display_linked for word list ' . $phr_lst->dsp_id(), $result, $target);

        // test the HTML code creation
        $result = $mio_val_ui->value($msg_ui);
        $target = number_format(values::CANTON_ZH_INHABITANTS_2020_IN_MIO, 2, shared_config::DEFAULT_DEC_POINT, shared_config::DEFAULT_THOUSAND_SEP);
        $t->assert(', value->display', $result, $target);

        // test the HTML code creation including the hyperlink
        $result = $mio_val_ui->value_edit($msg_ui, [url_var::MASK => views::PHRASE_ID, url_var::ID => 1]);
        // followed by the quality mark of the value e.g. the "-" of a missing source (see sandbox_value::quality_mark)
        $target = '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::VALUE_DEFAULT_ID . '&amp;id=' . $grp_id_url . $back_part . '">1.55</a>'
            . $mio_val_ui->quality_mark();
        $t->assert(', value->display_linked', $result, $target);

        // change the number to force using the thousand separator
        $mio_val_ui->number = values::SAMPLE_INT;
        $result = $mio_val_ui->value_edit($msg_ui, [url_var::MASK => views::PHRASE_ID, url_var::ID => 1]);
        $target = '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::VALUE_DEFAULT_ID . '&amp;id=' . $grp_id_url . $back_part . '">123\'456</a>'
            . $mio_val_ui->quality_mark();
        $t->assert(', value->display_linked', $result, $target);

        // convert the user input for the database
        $mio_val->usr_value = values::SAMPLE_FLOAT_HIGH_QUOTE_FORM;
        $result = $mio_val->convert();
        $target = values::SAMPLE_INT;
        $t->assert(', value->convert user input', $result, $target);

        // convert the user input with space for the database
        $mio_val->usr_value = values::SAMPLE_FLOAT_SPACE_FORM;
        $result = $mio_val->convert();
        $target = values::SAMPLE_INT;
        $t->assert(', value->convert user input', $result, $target);

        // the word tests delete the renamed test word again, so it is created here like the
        // triple tests do (see triple_write_tests), because a group that misses one of its
        // phrases names the value of the remaining seed phrases (see load_phrase_group)
        $t_db->test_word($msg, word_names::TEST_RENAMED);

        // test adding a value in the database
        // as it is call from value_add.php with all phrases in an id list including the time phrase,
        // so the time phrase must be excluded
        $phr_grp = $t_db->load_phrase_group(array(word_names::TEST_RENAMED, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2020));
        $add_val = new value($t->usr1);
        $add_val->set_grp($phr_grp);
        $add_val->set_number(values::SAMPLE_BIG);
        // the save depends on the group, which is empty if a phrase name is missing (see load_phrase_group)
        if (!$phr_grp->phrase_list()->is_empty()) {
            $add_val->save($msg);
        }
        $result = $msg->get_last_message();
        $target = '';
        $t->assert(', value->save ' . $add_val->number() . ' for ' . $phr_grp->dsp_id() . ' by user "' . $t->usr1->name . '"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);
        $t->test_val_ids[] = $add_val->id();
        $val_ids[] = $add_val->id();


        // ... check if the value adding has been logged
        if ($add_val->is_id_set()) {
            $val_class = change_values_norm::class;
            if ($add_val->is_prime()) {
                $val_class = change_values_prime::class;
            } elseif ($add_val->is_big()) {
                $val_class = change_values_big::class;
            }
            $result = $t->log_last_by_field($add_val, $msg, change_fields::FLD_NUMERIC_VALUE, $add_val->id(), true);
        }
        $target = users::SYSTEM_TEST_NAME . ' added ' . self::NUMBER_TEST;
        // TODO Prio 2 activate
        //$t->assert(', value->save logged for "' . $phr_grp->name() . '"', $result, $target);

        // ... check if the value has been added
        $added_val = new value($t->usr1);
        $added_val->load_by_grp($phr_grp, $msg);
        $result = $added_val->number();
        $target = self::NUMBER_TEST;
        $t->assert(', value->load the value previous saved for "' . $phr_grp->name() . '"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);
        // remember the added value id to be able to remove the test
        $added_val_id = $added_val->id();
        $t->test_val_ids[] = $added_val->id();
        $val_ids[] = $added_val->id();

        // test if a value with the same phrases, but different time can be added
        $phr_grp2 = $t_db->load_phrase_group(array(word_names::TEST_RENAMED, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2019));
        $add_val2 = new value($t->usr1);
        $add_val2->set_grp($phr_grp2);
        $add_val2->set_number(values::SAMPLE_BIGGER);
        if (!$phr_grp2->phrase_list()->is_empty()) {
            $add_val2->save($msg);
        }
        $result = $msg->get_last_message();
        $target = '';
        $t->assert(', value->save ' . $add_val2->number() . ' for ' . $phr_grp2->name() . ' by user "' . $t->usr1->name . '"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);

        // the database has no foreign key on the phrases of a value, so the phrase ids of a new value are
        // checked before its save (see db_object::add_via_api), because each page would else show the
        // number with a phrase without name
        $test_name = 'the phrases of a new value are found in the database';
        $val_good = new value($t->usr1);
        $val_good->set_grp($phr_grp2->phrase_list()->get_grp_id($msg));
        $good_msg = new user_message($t->usr1);
        $t->assert_true($test_name, $val_good->phrases_in_db($good_msg));
        $test_name = '... without a message';
        $t->assert_msg($test_name, $good_msg);
        // negative: a phrase id that names no word or triple
        $test_name = 'a value with a phrase that is not in the database is refused';
        $add_lst = clone $phr_grp2->phrase_list();
        $add_lst->add_id(triple_names::MISSING_PHRASE_ID);
        $val_bad = new value($t->usr1);
        $val_bad->set_grp($add_lst->get_grp_id($msg));
        $val_bad->set_number(values::SAMPLE_BIGGER);
        $chk_msg = new user_message($t->usr1);
        $t->assert_false($test_name, $val_bad->phrases_in_db($chk_msg));
        $test_name = '... and the user is told that a phrase of the number is not in the database';
        $not_found_txt = explode(msg_id::VAR_END, $mtr->txt(msg_id::VALUE_PHRASE_NOT_FOUND))[1];
        $t->assert_msg_false($test_name, $chk_msg, $not_found_txt);
        // negative: no phrase is found, so the message names the value by its number
        $test_name = 'a value without any phrase of the database is named by its number';
        $none_lst = new phrase_list($t->usr1);
        $none_lst->add_id(triple_names::MISSING_PHRASE_ID);
        $val_none = new value($t->usr1);
        $val_none->set_grp($none_lst->get_grp_id($msg));
        $val_none->set_number(values::SAMPLE_BIGGER);
        $none_msg = new user_message($t->usr1);
        $val_none->phrases_in_db($none_msg);
        $t->assert_msg_false($test_name, $none_msg, (string)values::SAMPLE_BIGGER);

        // test if a value with time stamp can be saved
        /*
        $phr_lst_ts = test_phrase_list(array(words::TN_RENAMED, words::TN_INHABITANTS, words::TN_MIO));
        $add_val_ts = new value($t->usr1);
        $add_val_ts->ids = $phr_lst_ts->ids;
        $add_val_ts->set_number(TV_ABB_PRICE_20200515;
        $add_val_ts->time_stamp = new DateTime('2020-05-15');
        $add_val_ts->save($usr_msg);
        $result = $usr_msg->get_last_message();
        $target = '';
        $t->assert(', value->save ' . $add_val_ts->number() . ' for ' . $phr_lst_ts->name() . ' and ' . $add_val_ts->time_stamp->format(DateTimeInterface::ATOM) . ' by user "' . $t->usr1->name . '"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);
        */

        // ... check if the value adding has been logged
        if ($add_val->is_id_set()) {
            $result = $t->log_last_by_field($add_val2, $msg, change_fields::FLD_NUMERIC_VALUE, $add_val2->id(), true);
        }
        $target = users::SYSTEM_TEST_NAME . ' added ' . self::NUMBER_ADD2;
        // TODO Prio 2 activate
        //$t->assert(', value->save logged for "' . $phr_grp2->name() . '"', $result, $target);

        // ... check if the value has been added
        $added_val2 = new value($t->usr1);
        $added_val2->load_by_grp($phr_grp2, $msg);
        $result = $added_val2->number();
        $target = self::NUMBER_ADD2;
        $t->assert(', value->load the value previous saved for "' . $phr_grp2->name() . '"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);
        // remember the added value id to be able to remove the test
        $t->test_val_ids[] = $added_val2->id();
        $val_ids[] = $added_val2->id();

        // check if the value can be changed
        // the user who has added the value owns it and has no user row, so a change goes to the standard row
        $test_name = 'the added value is owned by the user who has added it';
        $added_val = new value($t->usr1);
        $added_val->load_by_id($added_val_id, $msg);
        $owner_id = $added_val->owner_id();
        $t->assert($test_name, $owner_id, $t->usr1->id());
        $test_name = '... and the user has no user row of it';
        $t->assert_false($test_name, $added_val->has_usr_cfg());
        $added_val->set_number(self::NUMBER_ADD);
        $added_val->save($msg);
        $result = $msg->get_last_message();
        $target = '';
        $t->assert(', word->save update value id "' . $added_val_id . '" from  "' . $add_val->number() . '" to "' . $added_val->number() . '".', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);

        // ... check if the value change has been logged
        if ($added_val->is_id_set()) {
            $result = $t->log_last_by_field($added_val, $msg, change_fields::FLD_NUMERIC_VALUE, $added_val->id(), true);
        }
        // the change of the owner is logged for the standard row, so without the user marker
        $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . users::SYSTEM_TEST_NAME
            . ' changed to "' . self::NUMBER_ADD . '" from "' . self::NUMBER_TEST . '"';
        $test_name = '... and the change of the value is logged';
        $t->assert($test_name, $result, $target);
        // tell if the change has gone to the user row or only its log names the user table
        $test_name = 'the change of the owner is written to the standard row';
        $std_val = new value($t->usr1);
        $std_val->load_standard($added_val_id, $msg);
        $t->assert($test_name, $std_val->number(), self::NUMBER_ADD);
        $test_name = '... and not to a user row of the owner';
        $chg_val = new value($t->usr1);
        $chg_val->load_by_id($added_val_id, $msg);
        $t->assert_false($test_name, $chg_val->has_usr_cfg());

        // ... check if the value has really been updated
        $added_val = new value($t->usr1);
        $added_val->load_by_id($added_val_id, $msg);
        $result = $added_val->number();
        $target = self::NUMBER_ADD;
        $t->assert(', value->load the value previous updated for "' . word_names::TEST_RENAMED . '"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);

        // check if a user-specific value is created if another user changes the value
        // TODO Prio 2 check loaded value matches the value for usr1
        $val_usr2 = new value($t->usr2);
        $val_usr2->load_by_id($added_val_id, $msg);
        $val_usr2->set_number(self::NUMBER_CHANGED);
        $val_usr2->save($msg);
        $result = $msg->get_last_message();
        $target = '';
        $t->assert(', value->save ' . $val_usr2->number() . ' for ' . $phr_lst->name() . ' and user "' . $t->usr2->name . '"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);

        // ... check if the value change for the other user has been logged
        $val_usr2 = new value($t->usr2);
        $val_usr2->load_by_id($added_val_id, $msg);
        if ($val_usr2->is_id_set()) {
            $result = $t->log_last_by_field($val_usr2, $msg, change_fields::FLD_NUMERIC_VALUE, $val_usr2->id(),
                true);
        }
        $target = users::SYSTEM_TEST_PARTNER_NAME . ' changed to "' . self::NUMBER_CHANGED . '" from "' . self::NUMBER_ADD . '"';
        // TODO Prio 2 activate
        //$t->assert(', value->save logged for user "' . $t->usr2->name . '"', $result, $target);

        // ... check if the value has really been updated
        $added_val_usr2 = new value($t->usr2);
        $added_val_usr2->load_by_grp($phr_grp, $msg);
        $result = $added_val_usr2->number();
        $target = self::NUMBER_CHANGED;
        $t->assert(', value->load the value previous updated for "' . $phr_grp->name() . '" by user "' . $t->usr2->name . '"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);

        // ... check if the value for the original user remains unchanged
        $added_val = new value($t->usr1);
        $added_val->load_by_grp($phr_grp, $msg);
        $result = $added_val->number();
        $target = self::NUMBER_ADD;
        $t->assert(', value->load for user "' . $t->usr1->name . '" is still', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);

        // check if undo all specific changes removes the user value
        $test_name = 'change to ' . $val_usr2->number() . ' for ' . $phr_grp->name() . ' and user "' . $t->usr2->name . '" should undo the user change';
        $added_val_usr2 = new value($t->usr2);
        $added_val_usr2->load_by_grp($phr_grp, $msg);
        $added_val_usr2->set_number(self::NUMBER_ADD);
        $added_val_usr2->save($msg);
        $result = $msg->get_last_message();
        $target = '';
        $t->assert($ts . $test_name, $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);

        // ... check if the undo has been logged; the number of the other user matches the standard
        // again, so the user values row is deleted and the log shows the number that the user had,
        // with 'user' after the action
        $val_usr2 = new value($t->usr2);
        $val_usr2->load_by_grp($phr_grp, $msg);
        $usr_marker = '';
        if ($val_usr2->is_id_set()) {
            $log_ui = $t->log_last_ui_by_field($val_usr2, change_fields::FLD_NUMERIC_VALUE, $val_usr2->id(), $msg);
            $usr_marker = $log_ui->is_user_sandbox_change() ? msg_id::LOG_USER->value . ' ' : '';
            $result = $log_ui->dsp(true);
        }
        $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . users::SYSTEM_TEST_PARTNER_NAME . ' ' . msg_id::LOG_DEL->value . ' ' . $usr_marker . '"' . self::NUMBER_CHANGED . '"';
        $t->assert(', value->save logged for user "' . $t->usr2->name . '"', $result, $target);

        // ... check if the value has really been changed back
        $added_val_usr2 = new value($t->usr2);
        $added_val_usr2->load_by_grp($phr_grp, $msg);
        $result = $added_val_usr2->number();
        $target = self::NUMBER_ADD;
        $t->assert(', value->load the value previous updated for "' . $phr_grp->name() . '" by user "' . $t->usr2->name . '"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);

        // the delete gives a value that another user has changed to this user
        $own_val = new value($t->usr1);
        $own_val->load_by_id($added_val_id, $msg);
        $t->write_multi_owner($own_val, 'the value of ' . $phr_grp->name());

        // test adding a value
        // if the word is not used, the user can add or remove words
        // if a value is used adding another word should create a new value
        // but if the new value with the added word already exists the values should be merged after a confirmation by the user

        // test to remove a word from the value
        /*$added_val = New value;
        $added_val->id = $added_val_id;
        $added_val->usr = $t->usr1;
        $added_val->load();
        $wrd_to_del = load_word(words::TN_CHF);
        $result = $added_val->del_wrd($wrd_to_del->id);
        $wrd_lst = $added_val->wrd_lst;
        $result = $wrd_lst->does_contain(words::TN_CHF);
        $target = false;
        $t->assert(', value->add_wrd has "'.words::TN_CHF.'" been removed from the word list of the value', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);

        // test to link an additional word to a value
        $added_val = New value;
        $added_val->id = $added_val_id;
        $added_val->usr = $t->usr1;
        $added_val->load();
        $wrd_to_add = load_word(TW_EUR);
        $result = $added_val->add_wrd($wrd_to_add->id);
        // load word list
        $wrd_lst = $added_val->wrd_lst;
        // does the word list contain TW_EUR
        $result = $wrd_lst->does_contain(TW_EUR);
        $target = true;
        $t->assert(', value->add_wrd has "'.TW_EUR.'" been added to the word list of the value', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);
        */

        /*
         * remove the test values just added
         */

        /*
        $added_val = new value($t->usr1);
        $added_val->load_by_id($added_val_id);
        $added_val->del($usr_msg);

        $val_usr2 = new value($t->usr2);
        $val_usr2->load_by_grp($phr_grp);
        $val_usr2->del($usr_msg);
        */

        // the word tests rename the added test word away, so it is created here like the ref
        // tests do (see ref_write_tests), because a group that misses one of its phrases names
        // the value of the remaining seed phrases (see load_phrase_group)
        $t_db->test_word($msg, word_names::TEST_ADD);

        // the group name that the user types in the detailed value add form is written with the new value
        $t->subheader($ts . 'given group name');
        // the asserts above do not reset the message and the save is skipped if the message is not ok
        $msg->reset();
        $test_name = 'a new value with a given group name is saved';
        $named_phr_names = [word_names::TEST_ADD, word_names::INHABITANTS];
        $named_grp = $t_db->load_phrase_group($named_phr_names);
        $named_grp->set_name(groups::TN_VALUE_ADD);
        $named_val = new value($t->usr1);
        $named_val->set_grp($named_grp);
        $named_val->set_number(values::SAMPLE_INT);
        $named_val->save($msg);
        $t->test_val_ids[] = $named_val->id();
        $val_ids[] = $named_val->id();
        $t->assert_msg($test_name, $msg);
        $msg->reset();
        $test_name = '... and the group row has the given name';
        $db_grp = new group($t->usr1);
        $db_grp->load_by_id($named_grp->id(), $msg);
        $t->assert($test_name, $db_grp->name_given(), groups::TN_VALUE_ADD);
        $msg->reset();
        $test_name = '... which is loaded with the value, so that the change value view can show it';
        $db_val = new value($t->usr1);
        $db_val->load_by_id($named_val->id(), $msg);
        $db_val->load_objects($msg);
        $named_json = $db_val->api_json_array([api_types::INCL_PHRASES], $msg);
        $t->assert($test_name, $named_json[json_fields::NAME] ?? '', groups::TN_VALUE_ADD);
        $msg->reset();
        $test_name = 'a new value without a given group name writes no group row';
        $unnamed_grp = new group($t->usr1);
        $unnamed_grp->load_by_id($phr_grp2->id(), $msg);
        $t->assert_false($test_name, $unnamed_grp->is_saved());
        $msg->reset();
        $test_name = 'the description of a value without a given group name is saved without an internal error';
        $added_val2->set_description(groups::TN_READ_COM);
        $added_val2->save($msg);
        $t->assert_msg($test_name, $msg);
        $msg->reset();
        $test_name = '... in a group row without a name';
        $unnamed_grp = new group($t->usr1);
        $unnamed_grp->load_by_id($phr_grp2->id(), $msg);
        $t->assert($test_name, $unnamed_grp->get_description(), groups::TN_READ_COM);
        $t->assert($test_name, $unnamed_grp->name_given(), '');
        $msg->reset();
        // the group row of the description is not deleted by the value cleanup
        $unnamed_phr_names = [word_names::TEST_RENAMED, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2019];
        $t->cleanup_change_log_group($unnamed_grp, ['', $unnamed_phr_names]);
        $unnamed_grp->del($msg);
        $msg->reset();
        $test_name = 'the description changed in the change value view is written to the group row';
        $named_val->set_description(groups::TN_READ_COM);
        $named_val->save($msg);
        $t->assert_msg($test_name, $msg);
        $msg->reset();
        $test_name = '... and keeps the given group name';
        $db_grp = new group($t->usr1);
        $db_grp->load_by_id($named_grp->id(), $msg);
        $t->assert($test_name, $db_grp->get_description(), groups::TN_READ_COM);
        $t->assert($test_name, $db_grp->name_given(), groups::TN_VALUE_ADD);
        $msg->reset();
        // the value cleanup deletes the value but not its named group and a change log entry
        // must never point to a deleted group row
        $t->cleanup_change_log_group($db_grp, [groups::TN_VALUE_ADD, $named_phr_names]);
        $db_grp->del($msg);

        // the values of an imported list are independent, so a value that is not saved never stops the next one
        $t->subheader($ts . 'list save');
        $msg->reset();
        $test_name = 'a value without number of a list is not saved and reported';
        $null_val = new value($t->usr1);
        $null_val->set_grp($t_db->load_phrase_group([word_names::TEST_ADD, word_names::YEAR_2020]));
        $lst_val = new value($t->usr1);
        $lst_val->set_grp($t_db->load_phrase_group([word_names::TEST_ADD, word_names::MIO]));
        $lst_val->set_number(values::SAMPLE_INT);
        $val_lst = new value_list($t->usr1);
        $val_lst->add($null_val);
        $val_lst->add($lst_val);
        $val_lst->save($msg, new import());
        $t->test_val_ids[] = $lst_val->id();
        $val_ids[] = $lst_val->id();
        $exp_msg = new user_message();
        $exp_msg->add(msg_id::NULL_VALUE_NOT_SAVED, [msg_id::VAR_ID => $null_val->dsp_id()]);
        $t->assert_msg_false($test_name, $msg, $exp_msg->text());
        $test_name = '... but the next value of the list is saved';
        $db_val = new value($t->usr1);
        $db_val->load_by_id($lst_val->id(), $msg);
        $t->assert($test_name, $db_val->number(), values::SAMPLE_INT);
        $msg->reset();

        // a name of an imported value list that is no phrase would else save the number without this phrase
        $test_name = 'a value of a value list whose name is no phrase is not saved and reported';
        $lst_json = [
            json_fields::CONTEXT => [word_names::TEST_ADD],
            json_fields::VALUES => [
                [word_names::TEST_NOT_IN_DB => values::SAMPLE_INT],
                [word_names::YEAR_2019 => values::SAMPLE_INT],
            ],
        ];
        $imp_lst = new value_list($t->usr1);
        $imp_lst->import_obj($lst_json, $msg);
        $exp_msg = new user_message();
        $exp_msg->add(msg_id::VALUE_PHRASE_NOT_FOUND, [msg_id::VAR_NAME => word_names::TEST_NOT_IN_DB]);
        $t->assert_msg_false($test_name, $msg, $exp_msg->text());
        // the values of a list are independent, so the refused name does not stop the next value
        $test_name = '... but the next value with a known name is saved';
        $known_val = new value($t->usr1);
        $known_val->load_by_grp($t_db->load_phrase_group([word_names::TEST_ADD, word_names::YEAR_2019]), $msg);
        $t->test_val_ids[] = $known_val->id();
        $val_ids[] = $known_val->id();
        $t->assert($test_name, $known_val->number(), values::SAMPLE_INT);
        $msg->reset();

        $this->run_del_owner_change($t);
        $this->run_private($t);

        // cleanup - the values of this test first, because a test word that a value uses is only excluded and not
        // deleted by the word cleanup below (see word::used_by_data)
        $t->cleanup_test_values($val_ids, $msg);
        // cleanup - fallback delete
        $t_val->cleanup($ts);
        $t_wrd->cleanup_without_created($ts);

        // test if there are any test leftovers in the database and report which
        $t->check_cleanup($msg, library::class_to_name(value::class));

    }

    /**
     * the owner removes a value that another user has changed, so the other user becomes the owner with the own number
     * as the standard; public to run it also alone from the selected tests
     *
     * @param test_cleanup $t the test environment with the test users
     * @return void
     */
    function run_del_owner_change(test_cleanup $t): void
    {
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);
        $chk_msg = new user_message($t->usr1);
        $usr2_msg = new user_message($t->usr2);
        $t->subheader('db write value delete by the owner');

        $t_db->test_word($msg, word_names::TEST_ADD);
        $val = $t_db->test_value([word_names::TEST_ADD, word_names::INHABITANTS, word_names::YEAR_2020], self::NUMBER_ADD);
        $val_id = $val->id();
        $t->test_val_ids[] = $val_id;
        $val_usr2 = new value($t->usr2);
        $val_usr2->load_by_id($val_id, $usr2_msg);
        $val_usr2->set_number(self::NUMBER_CHANGED);
        $val_usr2->save($usr2_msg);

        $test_name = 'the owner removes a value that another user has changed';
        $val->del($msg);
        $t->assert_msg($test_name, $msg, $t::TIMEOUT_LIMIT_DB_MULTI);
        $test_name = '... is removed for the owner';
        $val_chk = new value($t->usr1);
        $removed = ($val_chk->load_by_id($val_id, $chk_msg) == 0 or $val_chk->is_excluded() === true);
        $t->assert_true($test_name, $removed);
        $test_name = '... and the second user is the owner';
        $val_std = new value($t->usr1);
        $val_std->load_standard($val_id, $chk_msg);
        $t->assert($test_name, $val_std->owner_id(), $t->usr2->id, $t::TIMEOUT_LIMIT_DB, $msg->all_message_text());
        $test_name = '... whose number is the standard';
        $t->assert($test_name, $val_std->number(), self::NUMBER_CHANGED);
        $test_name = '... and who still sees the number';
        $val_left = new value($t->usr2);
        $val_left->load_by_id($val_id, $usr2_msg);
        $t->assert($test_name, $val_left->number(), self::NUMBER_CHANGED);

        // negative: the first user has excluded the value, so no other user uses it any more
        $test_name = 'the value is deleted if also the second user removes it';
        $val_left->del($usr2_msg);
        $val_gone = new value($t->usr_system);
        $val_gone->load_by_id($val_id, $chk_msg);
        $t->assert_false($test_name, $val_gone->is_saved());
        $test_name = '... and if it is added again, it is not removed for the first user';
        $val_again = $t_db->test_value([word_names::TEST_ADD, word_names::INHABITANTS, word_names::YEAR_2020], self::NUMBER_ADD);
        $val_chk = new value($t->usr1);
        $val_chk->load_by_id($val_id, $chk_msg);
        $t->assert_false($test_name, $val_chk->is_excluded() === true);
        $val_again->del($msg);
        $t->cleanup_change_log_of_deleted([$val]);
    }

    /**
     * the share type that the owner has saved hides the value from another user, who does not get it by the delete
     * public to run it also alone from the selected tests
     *
     * @param test_cleanup $t the test environment with the test users
     * @return void
     */
    function run_private(test_cleanup $t): void
    {
        global $sys;

        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);
        // a user without admin or test profile, because these may read every object (see sandbox_multi::is_readable_by)
        $msg_normal = new user_message($t->usr_normal);
        $t->subheader('db write private value');

        $t_db->test_word($msg, word_names::TEST_ADD);
        $val = $t_db->test_value([word_names::TEST_ADD, word_names::INHABITANTS, word_names::YEAR_2020], self::NUMBER_ADD);
        $val_id = $val->id();
        $t->test_val_ids[] = $val_id;
        $val_normal = new value($t->usr_normal);
        $val_normal->load_by_id($val_id, $msg_normal);
        $test_name = 'a value without share type is readable by another user';
        $t->assert_true($test_name, $val_normal->is_readable_by($t->usr_normal));
        $val_normal->set_number(self::NUMBER_CHANGED);
        $val_normal->save($msg_normal);

        // private again at the end, so that the delete below is the delete of a private value
        foreach ([share_types::PRIVATE, share_types::PUBLIC, share_types::PRIVATE] as $share) {
            $val->set_share_id($sys->typ_lst->shr_typ->id($share));
            $val->save($msg);
            $test_name = 'only a public value of the owner is readable by another user: ' . $share;
            $val_normal = new value($t->usr_normal);
            $val_normal->load_by_id($val_id, $msg_normal);
            $t->assert($test_name, $val_normal->is_readable_by($t->usr_normal), $share == share_types::PUBLIC);
        }
        $test_name = '... but the other user still sees the own number';
        $t->assert_true($test_name, $val_normal->reduce_to_readable($t->usr_normal, $msg_normal));
        $t->assert($test_name, $val_normal->number(), self::NUMBER_CHANGED);
        $test_name = '... and can save the same number as the owner';
        $val_same = new value($t->usr_normal, self::NUMBER_ADD, $val->grp());
        $val_same->save($msg_normal);
        $t->assert_msg($test_name, $msg_normal, $t::TIMEOUT_LIMIT_DB_MULTI);
        $val_normal = new value($t->usr_normal);
        $val_normal->load_by_id($val_id, $msg_normal);
        $val_normal->reduce_to_readable($t->usr_normal, $msg_normal);
        $t->assert($test_name, $val_normal->number(), self::NUMBER_ADD);
        $test_name = '... and the owner reads the value';
        $val_own = new value($t->usr1);
        $val_own->load_by_id($val_id, $msg);
        $t->assert_true($test_name, $val_own->is_readable_by($t->usr1));

        $test_name = 'the delete by the owner removes the private value with the user row of the other user';
        $val_own->del($msg);
        $t->assert_msg($test_name, $msg, $t::TIMEOUT_LIMIT_DB_MULTI);
        $val_gone = new value($t->usr_system);
        $val_gone->load_by_id($val_id, $msg);
        $t->assert_false($test_name, $val_gone->is_saved());
        $t->cleanup_change_log_of_deleted([$val]);
    }

    function create_test_values(test_cleanup|a_selected_test $t): void
    {
        $t_db = new test_db_load($t);

        // start the test section (ts)
        $ts = 'db create test values ';
        $t->header($ts);

        // add a number with a concrete time value
        // e.g. inhabitants in the canton of zurich in the year 2020
        // used to test if loading the value without time returns this value a the last available
        $t_db->test_value(array(
            word_names::CANTON,
            word_names::ZH,
            word_names::INHABITANTS,
            word_names::MIO,
            word_names::YEAR_2020
        ),
            values::CANTON_ZH_INHABITANTS_2020_IN_MIO);

        // add a number with a triple without time definition
        // e.g. the inhabitants in the city of zurich
        // using the triple zurich (city) instead of two single words
        // used to test if requesting the value with the separate words returns the value
        $t_db->test_value(array(
            triple_names::CITY_ZH,
            word_names::INHABITANTS
        ),
            values::CITY_ZH_INHABITANTS_2019);

        // ... same with the concrete year
        $t_db->test_value(array(
            triple_names::CITY_ZH,
            word_names::INHABITANTS,
            word_names::YEAR_2019
        ),
            values::CITY_ZH_INHABITANTS_2019);

        // add the number of inhabitants in switzerland without time definition
        $t_db->test_value(array(
            words::CH,
            word_names::INHABITANTS,
            word_names::MIO
        ),
            values::CH_INHABITANTS_2020_IN_MIO);

        // ... same with the concrete year
        $t_db->test_value(array(
            words::CH,
            word_names::INHABITANTS,
            word_names::MIO,
            word_names::YEAR_2020
        ),
            values::CH_INHABITANTS_2020_IN_MIO);

        // ... same with the previous year
        $t_db->test_value(array(
            words::CH,
            word_names::INHABITANTS,
            word_names::MIO,
            word_names::YEAR_2019
        ),
            values::CH_INHABITANTS_2019_IN_MIO);

        // add the percentage of inhabitants in canton Zurich compared to Switzerland for calculation validation
        $t_db->test_value(array(
            word_names::CANTON,
            word_names::ZH,
            words::CH,
            word_names::INHABITANTS,
            words::PCT,
            word_names::YEAR_2020
        ),
            values::SAMPLE_PCT);

        // add the increase of inhabitants in Switzerland from 2019 to 2020 for calculation validation
        $t_db->test_value(array(
            words::CH,
            word_names::INHABITANTS,
            word_names::TEST_INCREASE,
            words::PCT,
            word_names::YEAR_2020
        ),
            values::INCREASE);

        // add some simple number for formula testing
        $t_db->test_value(array(
            word_names::TEST_SHARE,
            word_names::TEST_CHF
        ),
            values::SHARE_PRICE);

        $t_db->test_value(array(
            word_names::TEST_EARNING,
            word_names::TEST_CHF
        ),
            values::EARNINGS_PER_SHARE);

    }
}