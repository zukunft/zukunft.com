<?php

/*

    test/php/unit_write/language_write_tests.php - the translations of the objects other than words in the database
    --------------------------------------------

    the description translation of a source, component and link, which the write test of each object calls with its
    own test object, the warning of a missing translation in the system log and the translated name that a verb
    has in the translation file (docs/llm/log/2026-12-09_language_L4a.md)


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

namespace Zukunft\ZukunftCom\test\php\unit_write;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::DB . 'sql_creator.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_SYSTEM . 'sys_log.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'sys_log_statuum.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CREATE . 'test_db_load.php';
include_once test_paths::CREATE . 'test_views.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class language_write_tests
{

    /**
     * the language tests that are not part of the write test of one object
     *
     * @param test_cleanup $t the test environment with the test users
     * @return void
     */
    function run(test_cleanup $t): void
    {
        $ts = 'db write language ';
        $t->header($ts);
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);

        // a test word without translation, which is removed again at the end
        $wrd = $t_db->test_word($msg, word_names::TEST_FILL_UP);
        $this->run_log_missing($t, $ts, $wrd);
        $this->run_name_of_verb($t, $ts, $wrd);

        // the term view has no own write test with a fixed test object (see view_link_write_tests)
        $t->subheader($ts . 'term view');
        $trm_msk = new test_views($t)->term_view_filled_add();
        $trm_msk->save($msg);
        $this->run_description_translation($t, $trm_msk, views::TEST_ADD_COM . ' ' . languages::TRANSLATE);

        // cleanup through the logged delete; the change log rows go with the cleanup of the reserved test names
        $test_name = 'the test word for the translations is removed again';
        $wrd->del($msg);
        $t->assert_msg($test_name, $msg, $t::TIMEOUT_LIMIT_DB_MULTI);
        $msg->reset();
    }

    /**
     * add, change and remove the translation of the description of an object in the database, which the load in
     * the language shows, which leaves the default language unchanged and whose change log names the language;
     * public, because the write test of each translatable object calls it with its own test object
     *
     * @param test_cleanup $t the test environment with the test users
     * @param sandbox $sbx the object in the database with the first test user, its owner or not
     * @param string $txt_de the German description, which starts with a reserved test name,
     *                       so that the cleanup of the change log finds it
     * @return void
     */
    function run_description_translation(test_cleanup $t, sandbox $sbx, string $txt_de): void
    {
        $obj_name = library::class_to_name($sbx::class);
        $msg = new user_message($t->usr1);
        // the language of a request is the field of the message that the api entry point sets
        $msg_de = new user_message($t->usr1);
        $msg_de->lan_id = languages::TRANSLATE_ID;
        $txt_en = $this->description_loaded($sbx, $msg);

        $test_name = 'the German description of a ' . $obj_name . ' is added';
        $this->save_description($sbx, $txt_de, $msg);
        $t->assert($test_name, $this->description_loaded($sbx, $msg_de), $txt_de, $t::TIMEOUT_LIMIT_DB, $msg->text());
        // negative: a translation is no change of the default language, whose description can be empty e.g. of a ref
        $test_name = '... and the description of the default language is unchanged';
        $t->assert_same($test_name, $this->description_loaded($sbx, $msg), $txt_en);
        $test_name = '... and the change log names the language of the translation';
        $t->assert($test_name, $this->logged_language($sbx, $msg), languages::TRANSLATE_ID);

        $txt_de_chg = $txt_de . ' 2';
        $test_name = 'the German description of a ' . $obj_name . ' is changed';
        $this->save_description($sbx, $txt_de_chg, $msg);
        $t->assert($test_name, $this->description_loaded($sbx, $msg_de), $txt_de_chg, $t::TIMEOUT_LIMIT_DB, $msg->text());

        $test_name = 'the German description of a ' . $obj_name . ' is removed';
        $this->save_description($sbx, '', $msg);
        $t->assert($test_name, $this->translation_users($sbx, $msg), [], $t::TIMEOUT_LIMIT_DB, $msg->text());
        $test_name = '... so the ' . $obj_name . ' has the description of the default language also in German';
        $t->assert_same($test_name, $this->description_loaded($sbx, $msg_de), $txt_en);
        $msg->reset();
    }

    /**
     * the warning of a name without translation is written once to the system log, also if the name is loaded
     * again by another request, and never for a load in the default language
     *
     * @param test_cleanup $t the test environment with the test users
     * @param string $ts the name of the test section
     * @param word $wrd a test word without translation
     * @return void
     */
    private function run_log_missing(test_cleanup $t, string $ts, word $wrd): void
    {
        $t->subheader($ts . 'missing translation');
        $msg = new user_message($t->usr1);
        $msg_de = new user_message($t->usr1);
        $msg_de->lan_id = languages::TRANSLATE_ID;
        $msg_adm = new user_message($t->usr_admin); // the admin who closes the warnings
        $txt_de = $this->missing_text($wrd, languages::TRANSLATE_ID);
        $txt_en = $this->missing_text($wrd, languages::DEFAULT_ID);
        // the open warning of an earlier test run would be found instead of the new one
        $this->close_log($txt_de, $msg_adm);

        $test_name = 'the German load of a word without translation writes a warning to the system log';
        $wrd_de = new word($t->usr1);
        $wrd_de->load_by_id($wrd->id(), $msg_de);
        $t->assert($test_name, $this->open_log_count($txt_de, $msg), 1, $t::TIMEOUT_LIMIT_DB);

        // the gap is in the data, so the warning does not keep the user of the request, e.g. the guest user of an ip
        // of a page in German, which could not be removed anymore
        $test_name = '... with the system user and not with the user of the request';
        $t->assert($test_name, $this->open_log_user_ids($txt_de, $msg), [users::SYSTEM_ID], $t::TIMEOUT_LIMIT_DB);

        // negative: the next request finds the open warning, which the memory of this request would hide
        $test_name = '... but not a second one on the next load';
        $this->forget_logged($txt_de, $msg_de);
        $wrd_de = new word($t->usr1);
        $wrd_de->load_by_id($wrd->id(), $msg_de);
        $t->assert($test_name, $this->open_log_count($txt_de, $msg), 1, $t::TIMEOUT_LIMIT_DB);

        // negative: a name in the default language is no missing translation
        $test_name = 'the load in the default language writes no warning';
        $wrd_en = new word($t->usr1);
        $wrd_en->load_by_id($wrd->id(), $msg);
        $t->assert($test_name, $this->open_log_count($txt_en, $msg), 0, $t::TIMEOUT_LIMIT_DB);

        // the warning is not left open for the admin, because the test word is removed again
        $test_name = 'the warning of the test is closed again';
        $this->close_log($txt_de, $msg_adm);
        $t->assert($test_name, $this->open_log_count($txt_de, $msg), 0, $t::TIMEOUT_LIMIT_DB, $msg_adm->text());
        $msg_adm->reset();
        $msg->reset();
    }

    /**
     * a verb has no user rows, so its name in a language is the text of the translation file,
     * which a translated name of a word must not have
     *
     * @param test_cleanup $t the test environment with the test users
     * @param string $ts the name of the test section
     * @param word $wrd a test word without translation of the first test user
     * @return void
     */
    private function run_name_of_verb(test_cleanup $t, string $ts, word $wrd): void
    {
        global $sys;
        $t->subheader($ts . 'name of a verb');
        $msg = new user_message($t->usr1);
        $msg_de = new user_message($t->usr1);
        $msg_de->lan_id = languages::TRANSLATE_ID;
        $vrb = $sys->verb(verbs::IS);
        $vrb_de = $vrb->name_translated($sys->typ_lst->vrb->translator(languages::TRANSLATE_ID)) ?? '';

        // the message names the verb, so the refusal is not caused by a word or triple with the same name
        $test_name = 'the German name of a verb is refused as the German name of a word';
        $refuse_msg = new user_message($t->usr1);
        $this->save_name($wrd, $vrb_de, $refuse_msg);
        $t->assert_text_contains($test_name, $refuse_msg->text(), $vrb->dsp_id());
        $test_name = '... and the word has no translation';
        $t->assert($test_name, $this->translation_users($wrd, $msg), [], $t::TIMEOUT_LIMIT_DB, $msg->text());

        // negative: a German name that no term has is saved
        $name_de = word_names::TEST_FILL_UP . ' ' . languages::TRANSLATE;
        $test_name = 'a German name that no term has is saved';
        $this->save_name($wrd, $name_de, $msg);
        $wrd_de = new word($t->usr1);
        $wrd_de->load_by_id($wrd->id(), $msg_de);
        $t->assert($test_name, $wrd_de->name(), $name_de, $t::TIMEOUT_LIMIT_DB, $msg->text());
        $this->save_name($wrd, '', $msg);
        $msg->reset();
    }

    /**
     * @param sandbox $sbx the object with the user who writes the translation
     * @param string $txt the description in German; empty to remove the translation of the user
     * @param user_message $msg to collect the problems of the save
     */
    private function save_description(sandbox $sbx, string $txt, user_message $msg): void
    {
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->description = $txt;
        $sbx->trl_lst = new translation_list();
        $sbx->trl_lst->add($trl);
        $sbx->save_translations($msg);
    }

    /**
     * @param word $wrd the word with the user who writes the translation
     * @param string $name the name in German; empty to remove the translation of the user
     * @param user_message $msg to collect the problems of the save e.g. that the name is used
     */
    private function save_name(word $wrd, string $name, user_message $msg): void
    {
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $name;
        $wrd->trl_lst = new translation_list();
        $wrd->trl_lst->add($trl);
        $wrd->save_translations($msg);
    }

    /**
     * @param sandbox $sbx the object in the database with the user who loads it
     * @param user_message $msg with the language of the load
     * @return string|null the description of the object as the user sees it in the language
     */
    private function description_loaded(sandbox $sbx, user_message $msg): ?string
    {
        $obj = $sbx->clone_reset(true);
        $obj->load_by_id($sbx->id(), $msg);
        return $obj->description;
    }

    /**
     * @param sandbox $sbx the object in the database
     * @param user_message $msg to collect the problems of the load
     * @return int|null the language of the last change log entry of the description of the user rows of the object
     */
    private function logged_language(sandbox $sbx, user_message $msg): ?int
    {
        global $sys;
        $usr_tbl_id = new sql_creator()->table_id($sbx::class, new sql_type_list([sql_type::USER]));
        $fld_id = $sys->typ_lst->cng_fld->id($usr_tbl_id . fields::FLD_DESCRIPTION);
        $log = new change($msg->usr);
        $log->load_by_field_row_and_language($fld_id, $sbx->id(), languages::TRANSLATE_ID, $msg);
        return $log->language_id;
    }

    /**
     * @param sandbox $sbx the object as loaded from the database
     * @param user_message $msg to collect the problems of the load
     * @return array the ids of the users that have a translation of the object, sorted
     */
    private function translation_users(sandbox $sbx, user_message $msg): array
    {
        global $db_con;
        $qp = $sbx->load_sql_translations($db_con->sql_creator());
        $db_rows = $db_con->get($qp, $msg, 'translation test');
        // a failed read is reported on $msg and gives no user
        if (!is_array($db_rows)) {
            $db_rows = [];
        }
        $usr_ids = array_column($db_rows, user_db::FLD_ID);
        sort($usr_ids);
        return $usr_ids;
    }

    /**
     * @param word $wrd the word without translation
     * @param int $lan_id the language of the load
     * @return string the text of the warning that translation::log_missing writes for the word and the language
     */
    private function missing_text(word $wrd, int $lan_id): string
    {
        global $mtr;
        global $sys;
        $lib = new library();
        return $lib->msg_var_text([[msg_id::TRANSLATION_MISSING, [
            msg_id::VAR_CLASS_NAME => $lib->class_to_name(word::class),
            msg_id::VAR_NAME => $wrd->name(),
            msg_id::VAR_LANGUAGE => $sys->typ_lst->lan->code_id($lan_id)
        ]]], $mtr);
    }

    /**
     * @param string $txt the text of the warning
     * @param user_message $msg to collect the problems of the load
     * @return int the number of the warnings with this text that are not yet resolved
     */
    private function open_log_count(string $txt, user_message $msg): int
    {
        return count($this->open_log_ids($txt, $msg));
    }

    /**
     * @param string $txt the text of the warning
     * @param user_message $msg to collect the problems of the load
     * @return array the ids of the warnings with this text that are not yet resolved
     */
    private function open_log_ids(string $txt, user_message $msg): array
    {
        global $db_con;
        $qp = new translation(languages::TRANSLATE_ID)->load_sql_open_log($db_con->sql_creator(), $txt);
        $db_rows = $db_con->get($qp, $msg, 'missing translation test');
        // a failed read is reported on $msg and gives no warning
        if (!is_array($db_rows)) {
            $db_rows = [];
        }
        return array_column($db_rows, sys_log_db::FLD_ID);
    }

    /**
     * @param string $txt the text of the warning
     * @param user_message $msg to collect the problems of the load
     * @return array the user of each open warning with the text, 0 for a warning without user
     */
    private function open_log_user_ids(string $txt, user_message $msg): array
    {
        $usr_ids = [];
        foreach ($this->open_log_ids($txt, $msg) as $log_id) {
            $log = new sys_log();
            $log->load_by_id((int)$log_id, $msg);
            $usr = $log->get_user();
            if ($usr == null) {
                $usr_ids[] = 0;
            } else {
                $usr_ids[] = $usr->id();
            }
        }
        return $usr_ids;
    }

    /**
     * close the open warnings of the test like an admin on the page of the system log, because a row of the
     * system log is never deleted, but closed with a change log entry that shows who has closed it
     * @param string $txt the text of the warning
     * @param user_message $msg with the admin who closes the warnings and to collect the problems of the close
     */
    private function close_log(string $txt, user_message $msg): void
    {
        global $sys;
        foreach ($this->open_log_ids($txt, $msg) as $log_id) {
            // loaded first, because the save writes every field that differs from the database row
            $log = new sys_log();
            $log->load_by_id((int)$log_id, $msg);
            $log->status_id = $sys->typ_lst->sys_log_sta->id(sys_log_statuum::CLOSED);
            $log->save($msg);
        }
    }

    /**
     * the memory of the written messages is per request, so a test of the next request removes the warning there
     * @param string $txt the text of the warning
     * @param user_message $msg with the user of the warning
     */
    private function forget_logged(string $txt, user_message $msg): void
    {
        global $sys;
        // the same key as log_msg uses
        $key = $msg->usr->id() . substr($txt, 0, 200);
        $sys->log_msg_lst = array_values(array_diff($sys->log_msg_lst, [$key]));
    }

}
