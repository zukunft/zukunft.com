<?php

/*

    test/php/unit_write_workflow/value_write_url_tests.php - the add value workflows incl. db write
    -----------------------------------------------------

    runs the same add value workflows as value_url_tests, but with do_it true so that the confirmed
    add really writes the value; the snapshots go into the parallel workflow_write folder
    (see docs/llm/testing.md)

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

namespace Zukunft\ZukunftCom\test\php\unit_write_workflow;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::SHARED_CONST . 'sources.php';
include_once paths::SHARED_CONST . 'values.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED . 'url_var.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VALUE . 'value.php';
include_once test_paths::CONST . 'triple_names.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CONST . 'workflows.php';
include_once test_paths::CREATE . 'test_db_load.php';
include_once test_paths::CREATE . 'test_values.php';
include_once test_paths::CREATE . 'test_words.php';
include_once test_paths::UNIT_WORKFLOW . 'value_url_tests.php';

use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\value\value as value_ui;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\const\workflows;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\unit_workflow\value_url_tests;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class value_write_url_tests extends value_url_tests
{

    // the phrases of the values that the add value workflows and the calculator save write on the test words
    const array TEST_VALUE_GROUPS = [
        [word_names::TEST_ADD, word_names::TEST_ADD_TO],
        [word_names::CITY, word_names::TEST_ADD, word_names::TEST_ADD_TO],
        [word_names::CITY, word_names::TEST_ADD_TO, word_names::CANTON],
    ];

    function run(test_cleanup $t): void
    {

        // load the shared frontend run state and print the section header
        $this->init($t, 'value url write->', 'url write value ');

        // the add value views select the phrases of the new value by id, so the reserved test words
        // must be in the database; the word and triple write workflows add and delete them again,
        // so this run creates them itself instead of depending on the order of the other workflows
        $this->create_test_phrases($t);
        // the values and their change log of an interrupted run are removed before the workflows, because the test
        // words get the same ids again, so the history of a new value would show the changes of the earlier run
        $this->cleanup_test_value_rows($t);
        $this->assert_no_value_history($t);

        // run the same workflows as value_url_tests but with do_it true so each add is persisted
        $this->add_value_workflow(workflows::WF_ADD_VALUE_NBR, true);
        $this->add_value_with_phrase_workflow(workflows::WF_ADD_VALUE_WITH_PHRASE_NBR, true);
        $this->add_value_remove_phrase_workflow(workflows::WF_ADD_VALUE_REMOVE_PHRASE_NBR, true);
        $this->add_value_details_workflow(workflows::WF_ADD_VALUE_DETAILS_NBR, true);
        // names the group of the value that the add_value workflow has written above
        $this->change_value_group_workflow(workflows::WF_CHANGE_VALUE_GROUP_NBR, true);
        // changes the number of the same value
        $this->calculator_save_write($t);
        // gives the same value a source
        $this->value_source_write($t);
        // the names of the phrases that the url of the add value view gives only by their id
        $this->value_phrase_names_write($t);

        // the values and test words of this run are removed by this run, so that the later
        // cleanups find no value that keeps the test words in use (see word::used_by_data)
        $t->subheader($this->ts . 'cleanup');
        $this->cleanup_test_values($t);
        $t->cleanup_last_used();

    }

    /**
     * the add value view gets the phrases of the new value only by their id, so the page loads their names from the
     * backend for its title and the tooltips of its view links (see frontend::render_url)
     *
     * @param test_cleanup $t the test environment
     */
    private function value_phrase_names_write(test_cleanup $t): void
    {
        $t_wrd = new test_words($t);
        $t_val = new test_values($t);
        $msg_ui = new user_message_ui();
        $msg_ui->usr = $this->usr;

        $test_name = 'a phrase of a value given only by its id gets its name from the backend';
        $val = $t_val->value_add_ui();
        $val->set_phrases_by_is_list([$t_wrd->word_city()->phrase()->id()], $msg_ui);
        $val->load_missing_phrase_names($msg_ui);
        $t->assert($test_name, $val->name(), word_names::CITY);
        $msg_ui->reset();
        // negative: an id that names no phrase keeps the value without a name, which the user is told
        $test_name = 'a phrase id that names no phrase is reported';
        $val = $t_val->value_add_ui();
        $val->set_phrases_by_is_list([triple_names::MISSING_PHRASE_ID], $msg_ui);
        $val->load_missing_phrase_names($msg_ui);
        $t->assert_text_contains($test_name, $msg_ui->text(), (string)triple_names::MISSING_PHRASE_ID);
        $msg_ui->reset();
    }

    /**
     * the confirmed save of a value with a source makes the source the default of the next value of
     * the requesting user (see user::save_last_used), unlike the save of a value without a source
     *
     * @param test_cleanup $t the test environment
     */
    private function value_source_write(test_cleanup $t): void
    {
        $t_wrd = new test_words($t);
        $msg_ui = new user_message_ui();
        $msg_ui->usr = $this->usr;
        $msg = new user_message($t->usr1);
        $t->subheader($this->ts . 'last used source');
        // negative: the add value workflows and the calculator save above have no source
        $test_name = 'a value saved without a source sets no last used source';
        $usr_db = $t->user_from_db($t->usr1);
        $t->assert_null($test_name, $usr_db->source_id());

        $test_name = 'the source of a saved value is the last used source of the user';
        $one = $t_wrd->word_id_or_fixed(word_names::TEST_ADD, word_names::TEST_ADD_ID);
        $two = $t_wrd->word_id_or_fixed(word_names::TEST_ADD_TO, word_names::TEST_ADD_TO_ID);
        $val = new value($t->usr1);
        $val->load_by_id($this->value_id([$one, $two]), $msg);
        $val_ui = new value_ui($val->api_json([api_types::INCL_PHRASES]));
        $val_ui->set_source_id(sources::SIB_ID);
        $upd_msg = $val_ui->update($msg_ui);
        $usr_db = $t->user_from_db($t->usr1);
        $t->assert($test_name, $usr_db->source_id(), sources::SIB_ID);
        $test_name = '... after a save without a problem';
        $t->assert_msg($test_name, $upd_msg);
        $test_name = '... but not of another user';
        $usr2_db = $t->user_from_db($t->usr2);
        $t->assert_null($test_name, $usr2_db->source_id());
        $t->assert_msg($test_name, $msg);
    }

    /**
     * remove the values that the add value workflows and the calculator save have written,
     * with their change log, and then the test words that create_test_phrases has added
     *
     * @param test_cleanup $t the test environment
     */
    private function cleanup_test_values(test_cleanup $t): void
    {
        $this->cleanup_test_value_rows($t);
        $wrd = new word($t->usr1);
        $t->cleanup_change_log($wrd, [word_names::TEST_ADD, word_names::TEST_ADD_TO]);
        foreach ([word_names::TEST_ADD, word_names::TEST_ADD_TO] as $wrd_name) {
            $t->write_named_cleanup($wrd, $wrd_name);
        }
    }

    /**
     * remove the values that the add value workflows and the calculator save write on the test words, with their
     * change log, but not the test words: after the workflows, and before them for the leftovers of an interrupted run
     *
     * @param test_cleanup $t the test environment
     */
    private function cleanup_test_value_rows(test_cleanup $t): void
    {
        new test_values($t)->cleanup_objects($this->ts, self::TEST_VALUE_GROUPS, new value($t->usr1));
    }

    /**
     * check that the cleanup has left no change log of an earlier run on the values of the test words, because the
     * next value of the same phrases gets the same group id and would show that history in the workflow snapshots
     *
     * @param test_cleanup $t the test environment
     */
    private function assert_no_value_history(test_cleanup $t): void
    {
        $msg = new user_message($t->usr1);
        foreach (self::TEST_VALUE_GROUPS as $names) {
            $val_names = implode(', ', $names);
            $test_name = 'the change log of the value of ' . $val_names . ' is read';
            $phr_lst = new phrase_list($t->usr1);
            $phr_lst->load_by_names($names, $msg);
            // without all its phrases the value cannot exist, so it has no change log
            $log_cnt = 0;
            if ($phr_lst->count() == count($names)) {
                $grp = new group($t->usr1);
                $grp->set_phrase_list($phr_lst);
                $log_cnt = $t->value_change_log_count($grp->id(), $msg);
            }
            $t->assert_msg($test_name, $msg, $t::TIMEOUT_LIMIT_DB_MULTI);
            $msg->reset();
            // checked without a repair, so that an entry that cleanup_objects has left fails the test
            $test_name = 'the value of ' . $val_names . ' has no change log of an earlier run';
            $t->assert($test_name, (string)$log_cnt, '0');
        }
    }

    /**
     * the save of a calculator page writes the changed number to the value that the add value
     * workflow has written and confirms it with the label and the new number as a link to the value
     *
     * @param test_cleanup $t the test environment
     */
    private function calculator_save_write(test_cleanup $t): void
    {
        global $mtr;
        $html = new html_base();
        $t_wrd = new test_words($t);
        // the frontend message of the save and the backend message of the check load
        $msg_ui = new user_message_ui();
        $msg_ui->usr = $this->usr;
        $msg = new user_message($t->usr1);
        $t->subheader($this->ts . 'calculator save');
        $one = $t_wrd->word_id_or_fixed(word_names::TEST_ADD, word_names::TEST_ADD_ID);
        $two = $t_wrd->word_id_or_fixed(word_names::TEST_ADD_TO, word_names::TEST_ADD_TO_ID);
        $val_id = $this->value_id([$one, $two]);
        $field = (string)$one;
        $shown_key = url_var::PRE . url_var::NUMERIC_VALUE . $field;
        $form = [
            url_var::MASK => views::CALCULATOR_ID,
            url_var::ID => $one,
            url_var::ACTION => url_var::ACTION_SAVE,
            url_var::NUMERIC_VALUE . $field => (string)values::SAMPLE_INT,
            url_var::GROUP . $field => (string)$val_id,
            $shown_key => $html->number_value(values::SAMPLE_FLOAT),
            url_var::NAME . $field => word_names::TEST_ADD,
        ];

        $test_name = 'the calculator save confirms the saved number with the label';
        $this->ui->url_to_action($form, $msg_ui, $this->req->dto, true);
        $info = $msg_ui->get_last_done_html();
        $t->assert_text_contains($test_name, $info, word_names::TEST_ADD);
        $test_name = '... and the new number as a link';
        $t->assert_text_contains($test_name, $info, '>' . values::SAMPLE_INT . '</' . html_base::A . '>');
        $msg_ui->reset();
        $test_name = '... and has written the number to the value';
        $val = new value($t->usr1);
        $val->load_by_id($val_id, $msg);
        // the number is compared as text, because assert takes no float
        $t->assert($test_name, (string)$val->number(), (string)values::SAMPLE_INT);
        $t->assert_msg($test_name, $msg);
        $msg->reset();

        // negative: the same number again is no change, so nothing is saved or confirmed
        $test_name = 'a save of the shown number saves nothing';
        $form[$shown_key] = (string)values::SAMPLE_INT;
        $this->ui->url_to_action($form, $msg_ui, $this->req->dto, true);
        $t->assert($test_name, $msg_ui->get_last_info(), $mtr->txt(msg_id::CALCULATOR_NOTHING_CHANGED));
        $test_name = '... and confirms no saved number';
        $t->assert($test_name, $msg_ui->get_last_done_html(), '');
        $msg_ui->reset();
    }

    /**
     * make sure that the reserved test words used as the phrases of the new values exist
     *
     * @param test_cleanup $t the test environment
     */
    private function create_test_phrases(test_cleanup $t): void
    {
        $msg = new user_message($t->usr1); // a buffer for the test setup, asserted below
        $t_db = new test_db_load($t);
        $t_db->test_word($msg, word_names::TEST_ADD);
        $t_db->test_word($msg, word_names::TEST_ADD_TO);
        $t->assert_msg('the phrases of the new value exist', $msg);
    }

}
