<?php

/*

    test/php/unit_write/horizontal_write_tests.php - common write test for the main objects
    ----------------------------------------------

    perform the same database write test for the main database objects
  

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

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_ENUM . 'change_fields.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\create\test_mappers;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class horizontal_write_tests
{

    function run(test_cleanup $t): void
    {
        global $sys;

        // init
        $lib = new library();
        $msg = new user_message($t->usr1);
        $t_map = new test_mappers($t);
        $t_wrd = new test_words($t);
        $cac = new data_object($t->usr1);
        $t->name = 'horizontal db write->';

        // start the test section (ts)
        $ts = 'db write horizontal ';
        $t->header($ts);

        $ids = [];

        $t->subheader($ts . 'insert');
        foreach (def::MAIN_CLASSES as $class) {

            // TODO Prio 1 add link and value classes
            if (in_array($class, def::NAME_CLASSES)) {

                // each class reports its own problems, because save() writes nothing after an earlier problem
                $msg->reset();
                $test_name = 'insert ' . $lib->class_to_name($class) . ' via SQL function';
                $obj = $t_map->class_to_add_object($class, $msg, $cac);
                $t->assert_save($test_name, $obj, $msg);

                // remember the word to be able to use it for a proper triple
                if ($obj::class == word::class) {
                    $cac->add_word($obj, $msg);
                }

                // remember the verb to be able to use it for a proper triple
                if ($obj::class == verb::class) {
                    $cac->add_verb($obj, $msg);
                    $sys->add_verb($obj);
                }

                // create a second word for a proper triple
                if ($class == word::class) {
                    $wrd2 = $t_wrd->word_add_via_api();
                    $wrd2->save($msg);
                    $cac->add_word($wrd2, $msg);
                }

                $test_name = 'reload ' . $lib->class_to_name($class) . ' and check differences';
                $ids[$class] = $obj->id();  // remember id for update and delete loops
                $check_obj = $obj->clone_reset(true);
                $check_obj->load_by_id($ids[$class], $msg);
                $diff = $check_obj->diff_msg($obj);
                $t->assert_msg($test_name, $diff);

                $test_name = 'reload ' . $lib->class_to_name($class) . ' by name and check differences';
                $check_obj->reset(true);
                $check_obj->load_by_name($obj->name(), $msg);
                $diff = $check_obj->diff_msg($obj);
                $t->assert_msg($test_name, $diff);
            }
        }

        $t->subheader($ts . 'update');
        foreach (def::MAIN_CLASSES as $class) {

            // TODO Prio 1 add link and value classes
            if (in_array($class, def::NAME_CLASSES)) {
                // each class reports its own problems, because save() writes nothing after an earlier problem
                $msg->reset();
                // reload the object
                $obj = $t_map->class_to_object($class, $t->usr1);
                $obj->load_by_id($ids[$class], $msg);

                // set the sql creation types
                $sc_par_lst = [];
                if (!in_array($class, def::CLASSES_NO_CHANGE_LOG)) {
                    $sc_par_lst = [sql_type::LOG];
                }

                $test_name = 'update ' . $lib->class_to_name($class) . ' via SQL function';
                $obj->fill($t_map->class_to_add_filled_object($class, $cac), $t->usr1);
                $t->assert_save($test_name, $obj, $msg, $sc_par_lst);

                $test_name = 'reload filled ' . $lib->class_to_name($class) . ' and check differences';
                $check_obj = $obj->clone_reset(true);
                $check_obj->load_by_id($ids[$class], $msg);
                $diff = $check_obj->diff_msg($obj);
                $t->assert_msg($test_name, $diff);

                $msg_upd = $msg->clone_reset();
                if (in_array($obj::class, def::ONLY_ADMIN_CAN_RENAME_CLASSES)) {
                    $test_name = 'rename ' . $lib->class_to_name($class) . ' without privileges returns error';
                    $existing_name = $t_map->class_to_base_object($class)->name();
                    $obj->set_name($existing_name);
                    $t->assert_false($test_name, $obj->save($msg));
                    $t->assert_text_contains($test_name, $msg->text(), msg_id::NO_PRIVILEGES->value);
                    $msg_upd->usr = $t->user_system();
                }

                $test_name = 'rename ' . $lib->class_to_name($class) . ' to existing name returns error';
                $existing_name = $t_map->class_to_base_object($class)->name();
                $obj->set_name($existing_name);
                $t->assert_false($test_name, $obj->save($msg_upd));
                $t->assert_text_contains($test_name, $msg_upd->text(), msg_id::ALREADY_EXISTS->value);

                // reset the message for the next test
                $msg->reset();

                // TODO Prio 1 test if renaming to name that this user has excluded does not returns an error message

            }
        }

        $t->subheader($ts . 'delete');
        $class_lst_rev = array_reverse(def::MAIN_CLASSES);
        foreach ($class_lst_rev as $class) {

            // TODO Prio 1 add link and value classes
            if (in_array($class, def::NAME_CLASSES)) {

                // each class reports its own problems, because a delete does nothing after an earlier problem
                $msg->reset();
                // reload the object
                $obj = $t_map->class_to_object($class, $t->usr1);
                $obj->load_by_id($ids[$class], $msg);

                // set the sql creation types
                $sc_par_lst = [];
                if (!in_array($class, def::CLASSES_NO_CHANGE_LOG)) {
                    $sc_par_lst = [sql_type::LOG];
                }

                // use the system user to delete critical classes
                if (in_array($class, def::NO_DELETE_CLASSES)) {
                    $msg->usr = $t->usr_system;
                } else {
                    $msg->usr = $t->usr1;
                }

                $test_name = 'delete ' . $lib->class_to_name($class) . ' via SQL function';
                $t->assert_delete($test_name, $obj, $msg, $sc_par_lst);
                $t->cleanup_change_log_of_deleted([$obj]);
                // the counterpart of the add to the verb cache above, because a later test e.g. the
                // update put of a triple with the test verb expects it to be unknown
                if ($obj::class == verb::class) {
                    $sys->typ_lst->vrb->unset_by_id($ids[$class]);
                }

                $test_name = 'reload ' . $lib->class_to_name($class) . ' and check that it has been remove';
                // before the reload, which resets the object of a deleted row
                $del_name = $obj->name();
                $t->assert_false($test_name, $obj->load_by_id($ids[$class], $msg));

                // the word of the formula name goes with the formula (formula::del_links)
                if ($class == formula::class) {
                    $test_name = '... and the word of the formula name "' . $del_name . '" has been removed';
                    $frm_wrd = new word($t->usr1);
                    $t->assert($test_name, $frm_wrd->load_by_name($del_name, $msg), 0);
                }

                // delete the second word used for a proper triple creation
                if ($class == word::class) {
                    $wrd2 = $t_wrd->word_add_via_api();
                    $wrd2->load_by_name($wrd2->name(), $msg);
                    $wrd2->del($msg);
                    $t->cleanup_change_log_of_deleted([$wrd2]);
                }
            }

        }

        // TODO Prio 2 fill in the tests
        $t->subheader($ts . 'save');
        $t->subheader($ts . 'remove');

        // test if there are any test leftovers in the database and report which
        $t->check_cleanup($msg, library::class_to_name(sandbox::class));

    }


}
