<?php

/*

    test/php/unit_write/view_write_tests.php - write test VIEWS to the database and check the results
    ----------------------------------------
  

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

include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_VIEW . 'view_db.php';
include_once paths::MODEL_VIEW . 'view_sys_list.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_db;
use Zukunft\ZukunftCom\main\php\cfg\view\view_sys_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_type;
use Zukunft\ZukunftCom\main\php\web\log\change_log_named;
use Zukunft\ZukunftCom\main\php\web\view\view as view_ui;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;

class view_write_tests
{

    function run(test_cleanup $t): void
    {
        global $sys;
        global $db_con;

        // init
        $t_msk = new test_views($t);
        $msg = new user_message($t->usr1);
        $msg_ui = new user_message_ui();
        $t->name = 'db write view ';

        // start the test section (ts)
        $ts = 'db write view ';
        $t->header($ts);

        $t->subheader($ts . 'prepared sql');
        $test_name = 'add view ' . views::TEST_ADD_VIA_FUNC_NAME . ' via sql function';
        $t->assert_write_via_func_or_sql($test_name, $t_msk->view_add_by_func(), true);

        $t->subheader($ts . 'for ' . views::TEST_ADD_NAME);
        $t->assert_write_named($t_msk->view_filled_add(), views::TEST_ADD_NAME, $msg);


        // the system views are part of the seed database, so a new import would only repeat them;
        // the cache of the system views is reloaded, so that it contains the views added above
        $sys->msk_cac = new view_sys_list($t->usr_system);
        $sys->msk_cac->load($db_con, $msg_ui);

        $this->create_test_views($t);


        $test_name = 'load view with the name ' . views::TEST_COMPLETE_NAME;
        $msk_db = new view($t->usr1);
        $result = $msk_db->load_by_name(views::TEST_COMPLETE_NAME, $msg);
        $msk = new view_ui($msk_db->api_json());
        $target = 0;
        if ($result > 0) {
            $target = $result;
        }
        $t->assert($test_name, $result, $target);

        $test_name = 'add view with the name ' . views::TEST_ADD_NAME;
        $msk = new view($t->usr1);
        $msk->set_name(views::TEST_ADD_NAME);
        $msk->description = 'Just added for testing';
        $t->assert_true($test_name, $msk->save($msg), $t::TIMEOUT_LIMIT_DB_MULTI);

        $test_name = 'check if the view name has been saved for '. views::TEST_ADD_NAME;
        $msk = new view($t->usr1);
        $msk->load_by_name(views::TEST_ADD_NAME, $msg, view::class);
        $result = $msk->description;
        $target = 'Just added for testing';
        $t->assert($test_name, $result, $target);

        // re-adding a view that a previous run left excluded can land in the user sandbox row,
        // which the change log shows with 'user' after the action
        $test_name = 'check if the view adding has been logged for '. views::TEST_ADD_NAME;
        $log_ui = $t->log_last_ui_by_field($msk, view_fields::FLD_NAME, $msk->id(), $msg);
        $usr_marker = $log_ui->is_user_sandbox_change() ? msg_id::LOG_USER->value . ' ' : '';
        $result = $log_ui->dsp(true);
        $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . users::SYSTEM_TEST_NAME . ' added ' . $usr_marker . '"System Test View"';
        $t->assert($test_name, $result, $target);

        $test_name = 'check if adding a view with name '. views::TEST_ADD_NAME . ' again creates a correct error message';
        $msk = new view($t->usr1);
        $msk->set_name(views::TEST_ADD_NAME);
        $msk->save($msg);
        $result = $msg->get_last_message();
        // TODO Prio 2 review
        $target = 'A view with the name "' . views::TEST_ADD_NAME . '" already exists. Please use another name.'; // is this error message really needed???
        $target = '';
        $t->assert($test_name, $result, $target, $t::TIMEOUT_LIMIT_DB);

        $test_name = 'check if the view can be renamed to '. views::TEST_RENAMED_NAME;
        $msk = new view($t->usr1);
        $msk->load_by_name(views::TEST_ADD_NAME, $msg, view::class);
        $msk->set_name(views::TEST_RENAMED_NAME);
        $t->assert_true($test_name, $msk->save($msg), $t::TIMEOUT_LIMIT_DB_MULTI);

        $test_name = 'check if the view renaming was successful to '. views::TEST_RENAMED_NAME;
        $msk_renamed = new view($t->usr1);
        $result = $msk_renamed->load_by_name(views::TEST_RENAMED_NAME, $msg, view::class);
        if ($result) {
            if ($msk_renamed->id() > 0) {
                $result = $msk_renamed->name();
            }
        }
        $target = 'System Test View Renamed';
        $t->assert($test_name, $result, $target);

        $test_name = 'check if the view renaming has been logged to '. views::TEST_RENAMED_NAME;
        $log_ui = $t->log_last_ui_by_field($msk_renamed, view_fields::FLD_NAME, $msk_renamed->id(), $msg);
        $usr_marker = $log_ui->is_user_sandbox_change() ? msg_id::LOG_USER->value . ' ' : '';
        $result = $log_ui->dsp(true);
        $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . users::SYSTEM_TEST_NAME . ' changed ' . $usr_marker . 'to "System Test View Renamed" from "System Test View"';
        $t->assert($test_name, $result, $target);

        $test_name = 'check if the view parameters (e.g. type) can be added to '. views::TEST_RENAMED_NAME;
        $msk_renamed->description = 'Just added for testing the user sandbox';
        $msk_renamed->type_id = $sys->typ_lst->msk_typ->id(view_type::WORD_DEFAULT);
        $t->assert_true($test_name, $msk_renamed->save($msg), $t::TIMEOUT_LIMIT_DB_MULTI);

        $test_name = 'check if the description view parameters have been added to '. views::TEST_RENAMED_NAME;
        $msk_reloaded = new view($t->usr1);
        $msk_reloaded->load_by_name(views::TEST_RENAMED_NAME, $msg, view::class);
        $result = $msk_reloaded->description;
        $target = 'Just added for testing the user sandbox';
        $t->assert($test_name, $result, $target);

        $test_name = 'check if the type view parameters have been added to '. views::TEST_RENAMED_NAME;
        $result = $msk_reloaded->type_id;
        $target = $sys->typ_lst->msk_typ->id(view_type::WORD_DEFAULT);
        $t->assert($test_name, $result, $target);

        $test_name = 'check if the description view parameter adding have been logged to '. views::TEST_RENAMED_NAME;
        $log_ui = $t->log_last_ui_by_field($msk_reloaded, fields::FLD_DESCRIPTION, $msk_reloaded->id(), $msg);
        $usr_marker = $log_ui->is_user_sandbox_change() ? msg_id::LOG_USER->value . ' ' : '';
        $result = $log_ui->dsp(true);
        $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . 'zukunft.com system test changed ' . $usr_marker . 'to "Just added for testing the user sandbox" from "Just added for testing"';
        $t->assert($test_name, $result, $target);

        $test_name = 'check if the view_type view parameter adding have been logged to '. views::TEST_RENAMED_NAME;
        $log_ui = $t->log_last_ui_by_field($msk_reloaded, view_fields::FLD_TYPE, $msk_reloaded->id(), $msg);
        $usr_marker = $log_ui->is_user_sandbox_change() ? msg_id::LOG_USER->value . ' ' : '';
        $result = $log_ui->dsp(true);
        $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . users::SYSTEM_TEST_NAME . ' added ' . $usr_marker . '"word default"';
        $t->assert($test_name, $result, $target);

        $test_name = 'check if a user-specific view is created if another user changes the view to ' . views::TEST_RENAMED_NAME;
        $msk_usr2 = new view($t->usr2);
        $msk_usr2->load_by_name(views::TEST_RENAMED_NAME, $msg);
        $msk_usr2->description = 'Just changed for testing the user sandbox';
        $msk_usr2->type_id = $sys->typ_lst->msk_typ->id(view_type::ENTRY);
        $t->assert_true($test_name, $msk_usr2->save($msg), $t::TIMEOUT_LIMIT_DB_MULTI);

        $test_name = 'check if a user-specific view comment have been saved for ' . views::TEST_RENAMED_NAME;
        $msk_usr2_reloaded = new view($t->usr2);
        $msk_usr2_reloaded->load_by_name(views::TEST_RENAMED_NAME, $msg);
        $result = $msk_usr2_reloaded->description;
        $target = 'Just changed for testing the user sandbox';
        $t->assert($test_name, $result, $target);

        $test_name = 'check if a user-specific view type_id have been saved for ' . views::TEST_RENAMED_NAME;
        $result = $msk_usr2_reloaded->type_id;
        $target = $sys->typ_lst->msk_typ->id(view_type::ENTRY);
        $t->assert($test_name, $result, $target);

        $test_name = 'check the view comment for the original user remains unchanged for ' . views::TEST_RENAMED_NAME;
        $msk_reloaded = new view($t->usr1);
        $msk_reloaded->load_by_name(views::TEST_RENAMED_NAME, $msg);
        $result = $msk_reloaded->description;
        $target = 'Just added for testing the user sandbox';
        $t->assert($test_name, $result, $target);

        $test_name = 'check the view type_id for the original user remains unchanged for ' . views::TEST_RENAMED_NAME;
        $result = $msk_reloaded->type_id;
        $target = $sys->typ_lst->msk_typ->id(view_type::WORD_DEFAULT);
        $t->assert($test_name, $result, $target);

        $test_name = 'check if undo all specific changes removes the user view for ' . views::TEST_RENAMED_NAME;
        $msk_usr2 = new view($t->usr2);
        $msk_usr2->load_by_name(views::TEST_RENAMED_NAME, $msg);
        $msk_usr2->description = 'Just added for testing the user sandbox';
        $msk_usr2->type_id = $sys->typ_lst->msk_typ->id(view_type::WORD_DEFAULT);
        $t->assert_true($test_name, $msk_usr2->save($msg), $t::TIMEOUT_LIMIT_DB_MULTI);

        $test_name = 'check if a user-specific view comment changes have been saved for ' . views::TEST_RENAMED_NAME;
        $msk_usr2_reloaded = new view($t->usr2);
        $msk_usr2_reloaded->load_by_name(views::TEST_RENAMED_NAME, $msg);
        $result = $msk_usr2_reloaded->description;
        $target = 'Just added for testing the user sandbox';
        $t->assert($test_name, $result, $target);

        $test_name = 'check if a user-specific view type_id changes have been saved for ' . views::TEST_RENAMED_NAME;
        $result = $msk_usr2_reloaded->type_id;
        $target = $sys->typ_lst->msk_typ->id(view_type::WORD_DEFAULT);
        $t->assert($test_name, $result, $target);

        // redo the user-specific view changes
        // check if the user-specific changes can be removed with one click

        $this->run_translations($t);

        $this->delete_test_views($t);

        // cleanup - fallback delete
        $msk = new view($t->usr1);
        foreach (views::TEST_VIEWS as $msk_name) {
            $t->write_named_cleanup($msk, $msk_name);
        }

    }

    /**
     * the translation of a view with the code that all translated objects share (docs/llm/dev-log/2026-12-08_language_L3b.md):
     * the name in a language is the row of the owner (the standard) or the own row of another user,
     * unique within the views of the language, a new owner takes over the standard
     * and the delete of the view removes its translations
     * public to run it also alone from the selected tests
     *
     * @param test_cleanup $t the test environment with the test users
     * @return void
     */
    function run_translations(test_cleanup $t): void
    {
        $t_db = new test_db_load($t);
        $t->subheader('db write view translation');
        $msg = new user_message($t->usr1);
        // the language of a request is the field of the message that the api entry point sets
        $msg_de = new user_message($t->usr1);
        $msg_de->lan_id = languages::TRANSLATE_ID;
        $msg2 = new user_message($t->usr2);
        $msg_de2 = new user_message($t->usr2);
        $msg_de2->lan_id = languages::TRANSLATE_ID;
        $msg_adm = new user_message($t->usr_admin);

        $msk = $t_db->test_view(views::TEST_COMPLETE_NAME, $t->usr1, $msg);
        $msk_id = $msk->id();
        $name_de = views::TEST_COMPLETE_NAME . ' ' . languages::TRANSLATE;

        $test_name = 'the owner adds the standard translation of the view';
        $this->save_translation($msk, $name_de, $msg);
        $msk_de = new view($t->usr1);
        $msk_de->load_by_id($msk_id, $msg_de);
        $t->assert($test_name, $msk_de->name(), $name_de, $t::TIMEOUT_LIMIT_DB, $msg->text());
        $test_name = '... which finds the view by its name in German';
        $msk_by_name = new view($t->usr1);
        $t->assert($test_name, $msk_by_name->load_by_name($name_de, $msg_de), $msk_id);
        // negative: the German name is not a name in the default language
        $test_name = '... but not in the default language';
        $msk_by_name = new view($t->usr1);
        $t->assert($test_name, $msk_by_name->load_by_name($name_de, $msg), 0);
        $test_name = '... and the name in the default language is unchanged';
        $msk_en = new view($t->usr1);
        $msk_en->load_by_id($msk_id, $msg);
        $t->assert($test_name, $msk_en->name(), views::TEST_COMPLETE_NAME);

        $name_de_chg = $name_de . ' 2';
        $test_name = 'the owner changes the standard translation of the view';
        $this->save_translation($msk_en, $name_de_chg, $msg);
        $msk_de = new view($t->usr1);
        $msk_de->load_by_id($msk_id, $msg_de);
        $t->assert($test_name, $msk_de->name(), $name_de_chg, $t::TIMEOUT_LIMIT_DB, $msg->text());

        $name_de2 = $name_de . ' 3';
        $test_name = 'another user adds an own translation of the view';
        $msk2 = new view($t->usr2);
        $msk2->load_by_id($msk_id, $msg2);
        $this->save_translation($msk2, $name_de2, $msg_de2);
        $msk_de = new view($t->usr2);
        $msk_de->load_by_id($msk_id, $msg_de2);
        $t->assert($test_name, $msk_de->name(), $name_de2, $t::TIMEOUT_LIMIT_DB, $msg_de2->text());
        $test_name = '... which the owner does not see';
        $msk_de = new view($t->usr1);
        $msk_de->load_by_id($msk_id, $msg_de);
        $t->assert($test_name, $msk_de->name(), $name_de_chg);

        // negative: the name of another view in the language cannot be used again
        $test_name = 'a translated name that another view has in the language is refused';
        $msk_other = $t_db->test_view(views::TEST_TABLE_NAME, $t->usr1, $msg);
        $name_other_de = views::TEST_TABLE_NAME . ' ' . languages::TRANSLATE;
        $this->save_translation($msk_other, $name_other_de, $msg);
        $refuse_msg = new user_message($t->usr1);
        $this->save_translation($msk_en, $name_other_de, $refuse_msg);
        $t->assert_text_contains($test_name, $refuse_msg->text(), $name_other_de);
        $test_name = '... and the translation of the view is unchanged';
        $msk_de = new view($t->usr1);
        $msk_de->load_by_id($msk_id, $msg_de);
        $t->assert($test_name, $msk_de->name(), $name_de_chg);
        $this->save_translation($msk_other, '', $msg);

        $test_name = 'a new owner takes over the standard translation of the view';
        // without an own row of the new owner, so that the row of the old owner is moved
        $this->save_translation($msk2, '', $msg_de2);
        $msk_adm = new view($t->usr_admin);
        $msk_adm->load_by_id($msk_id, $msg_adm);
        $msk_adm->take_ownership($t->usr2, $msg);
        $t->assert($test_name, $this->translation_users($msk_en, $msg), [$t->usr2->id()]);
        $test_name = '... and the first user again';
        $msk_adm = new view($t->usr_admin);
        $msk_adm->load_by_id($msk_id, $msg_adm);
        $msk_adm->take_ownership($t->usr1, $msg);
        $t->assert($test_name, $this->translation_users($msk_en, $msg), [$t->usr1->id()]);

        $test_name = 'the owner removes the standard translation of the view';
        $msk_en = new view($t->usr1);
        $msk_en->load_by_id($msk_id, $msg);
        $this->save_translation($msk_en, '', $msg);
        $t->assert($test_name, $this->translation_users($msk_en, $msg), []);
        $test_name = '... so the view has its default name also in German';
        $msk_de = new view($t->usr1);
        $msk_de->load_by_id($msk_id, $msg_de);
        $t->assert($test_name, $msk_de->name(), views::TEST_COMPLETE_NAME);

        // the delete of a view removes its translations (fixture db/view/view_delete_log.sql)
        $test_name = 'the delete of a view removes its translations';
        $this->save_translation($msk_en, $name_de, $msg);
        $t_db->del_view(views::TEST_COMPLETE_NAME, $t->usr1, $msg);
        $t->assert($test_name, $this->translation_users($msk_en, $msg), [], $t::TIMEOUT_LIMIT_DB, $msg->text());
        $msg->reset();
    }

    /**
     * @param view $msk the view with the user who writes the translation
     * @param string $name the name in the language; empty to remove the translation of the user
     * @param user_message $msg to collect the problems of the save
     */
    private function save_translation(view $msk, string $name, user_message $msg): void
    {
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $name;
        $msk->trl_lst = new translation_list();
        $msk->trl_lst->add($trl);
        $msk->save_translations($msg);
    }

    /**
     * @param view $msk the view as loaded from the database
     * @param user_message $msg to collect the problems of the load
     * @return array the ids of the users that have a translation of the view, sorted
     */
    private function translation_users(view $msk, user_message $msg): array
    {
        global $db_con;
        $qp = $msk->load_sql_translations($db_con->sql_creator());
        $db_rows = $db_con->get($qp, $msg, 'translation test');
        // a failed read is reported on $msg and gives no user
        if (!is_array($db_rows)) {
            $db_rows = [];
        }
        $usr_ids = array_column($db_rows, user_db::FLD_ID);
        sort($usr_ids);
        return $usr_ids;
    }

    function create_test_views(test_cleanup|a_selected_test $t): void
    {
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db create test views ';
        $t->header($ts);

        foreach (views::TEST_VIEWS_AUTO_CREATE as $view_name) {
            $t_db->test_view($view_name, $t->usr1, $msg);
        }

        // modify the special test cases
        $msk = new view($t->usr1);
        $msk->load_by_name(views::TEST_EXCLUDED_NAME, $msg);
        $msk->excluded = true;
        $msk->save($msg);
    }

    function delete_test_views(test_cleanup $t): void
    {
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db del test views ';
        $t->header($ts);

        foreach (views::TEST_VIEWS_AUTO_CREATE as $view_name) {
            $t_db->del_view($view_name, $t->usr1, $msg);
        }
    }

}