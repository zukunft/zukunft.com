<?php

/*

    test/php/unit_write/verb_tests.php - write test verbs to the database and check the results
    ----------------------------------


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

include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_TYPES . 'verbs.php';

use DateTime;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\web\log\change_log_named;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_verbs;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class verb_write_tests
{

    function run(test_cleanup $t): void
    {
        global $sys;

        // init
        $t_vrb = new test_verbs($t);
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db write verb ';
        $t->header($ts);
        $t_vrb->cleanup($ts);

        $test_name = 'check the loading of the "' . verbs::IS . ')" verb';
        $vrb = new verb;
        $vrb->set_user($t->usr1);
        $vrb->load_by_id($sys->typ_lst->vrb->id(verbs::IS), $msg);
        $t->assert($test_name, $vrb->name(), verbs::IS_NAME);

        // a verb shares the term namespace with the words, triples and formulas
        $test_name = 'a verb with the name of a word is refused';
        $vrb = new verb;
        $vrb->set_user($t->usr1);
        $vrb->set_name(word_names::ZH);
        $t->assert_false($test_name, $vrb->save($msg));

        $test_name = '... with the message that a word uses the name';
        $target = 'A word with the name "' . word_names::ZH . '" already exists';
        $t->assert_text_contains($test_name, $msg->text(), $target);
        $msg->reset();

        // the negative case: a verb with an unused name is added and removed again
        $test_name = 'test the creation of a new verb with name "' . verbs::TEST_ADD_NAME . ')" verb';
        $vrb = new verb;
        $vrb->set_user($t->usr1);
        $vrb->set_name(verbs::TEST_ADD_NAME);
        $t->assert_true($test_name, $vrb->save($msg));

        // the change log text starts with the fixed time of the test mode (change_log_named::dsp)
        $log_time = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i');
        $test_name = '... test if adding the verb is part of the change log';
        $result = $t->log_last_by_user();
        $target = $log_time . ' ' . users::SYSTEM_TEST_NAME . ' added "' . verbs::TEST_ADD_NAME . '"';
        $t->assert($test_name, $result, $target);

        $test_name = 'test verb not yet used can be deleted';
        $vrb = new verb;
        $vrb->load_by_name(verbs::TEST_ADD_NAME, $msg);
        // TODO Prio 2 this setting of the user should actually not be needed
        $vrb->set_user($t->usr1);
        $t->assert_true($test_name, $vrb->del($msg));

        $test_name = '... test if deleting the verb is part of the change log';
        $result = $t->log_last_by_user();
        $target = $log_time . ' ' . users::SYSTEM_TEST_NAME . ' deleted "' . verbs::TEST_ADD_NAME . '"';
        $t->assert($test_name, $result, $target);

        // the mapping does not write to the database, so import_obj saves the new verb before the triple
        $t->subheader($ts . 'import of a triple with a new verb');
        $test_name = 'a triple import without to phrase fails';
        $trp = new triple($t->usr1);
        $imp_ok = $trp->import_obj([
            json_fields::EX_FROM => word_names::MATH,
            json_fields::EX_VERB => verbs::TEST_ADD_NAME,
            json_fields::EX_TO => ''
        ], $msg);
        $t->assert_false($test_name, $imp_ok);
        $msg->reset();
        // negative: the verb of a failed import is not saved
        $test_name = '... and does not save its new verb';
        $vrb = new verb;
        $vrb_id = $vrb->load_by_name(verbs::TEST_ADD_NAME, $msg);
        $t->assert($test_name, $vrb_id, 0);
        $msg->reset();
        $test_name = 'the import of a triple with a new verb saves the verb';
        $trp = new triple($t->usr1);
        $trp->import_obj([
            json_fields::EX_FROM => word_names::MATH,
            json_fields::EX_VERB => verbs::TEST_ADD_NAME,
            json_fields::EX_TO => word_names::PI
        ], $msg);
        $vrb = new verb;
        $vrb_id = $vrb->load_by_name(verbs::TEST_ADD_NAME, $msg);
        $t->assert_greater_zero($test_name, $vrb_id);
        $test_name = '... and the triple uses the saved verb';
        $trp_vrb_id = $trp->get_verb_id();
        $t->assert($test_name, $trp_vrb_id, $vrb_id);
        $test_name = '... and shows its name';
        $trp_vrb_name = $trp->get_verb_name();
        $t->assert($test_name, $trp_vrb_name, verbs::TEST_ADD_NAME);
        // the usage check comes before the last used verb of every user is cleared
        $test_name = '... and an admin cannot delete the verb while the triple uses it';
        $msg_adm = new user_message($t->usr_admin);
        $t->usr2->update_last_used(user_db::FLD_VERB, $vrb_id, $msg);
        $vrb->set_user($t->usr_admin);
        $t->assert_false($test_name, $vrb->del($msg_adm));
        $test_name = '... and is told';
        $t->assert_text_contains($test_name, $msg_adm->text(), verbs::TEST_ADD_NAME);
        $test_name = '... and the last used verb of a user is kept';
        $usr = new user();
        $usr->load_by_id($t->usr2->id(), $msg);
        $usr_vrb_id = $usr->vrb?->id();
        $t->assert($test_name, $usr_vrb_id, $vrb_id);
        // the triple first, because a used verb is not deleted
        $test_name = '... and the verb can be deleted after the triple';
        $trp->del($msg);
        $vrb->set_user($t->usr1);
        $t->assert_true($test_name, $vrb->del($msg));
        $test_name = '... which clears the last used verb of the user';
        $usr = new user();
        $usr->load_by_id($t->usr2->id(), $msg);
        $usr_vrb_id = $usr->vrb?->id();
        $t->assert_null($test_name, $usr_vrb_id);
        $msg->reset();

        // TODO Prio 2 add more tests e.g. that a verb name cannot be used for a word any more


        $t->subheader($ts . 'list');

        // check the loading of the "is a" verb
        $wrd_ZH = $t_db->load_word($msg, word_names::ZH);
        $vrb_lst = $wrd_ZH->link_types(foaf_direction::UP, $msg);
        $t->assert_contains('verb_list->link_types ', $vrb_lst->db_id_list(), [verbs::IS_NAME]);

        $t_vrb->cleanup($ts);

        // test if there are any test leftovers in the database and report which
        $t->check_cleanup($msg, library::class_to_name(verb::class));

    }

}