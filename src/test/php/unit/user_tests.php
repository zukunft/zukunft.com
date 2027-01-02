<?php

/*

    test/unit/user.php - unit testing of the user functions
    ------------------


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

namespace Zukunft\ZukunftCom\test\php\unit;

use DateTime;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\server_guard;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log_sum_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile_list;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\enum\user_statuum;
use Zukunft\ZukunftCom\main\php\shared\enum\user_types;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_sources;
use Zukunft\ZukunftCom\test\php\create\test_terms;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_types;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_verbs;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class user_tests
{

    // dummy pod secrets of the unit test, no real secret (see server_guard::is_frontend_call)
    const string POD_SECRET = 'system test dummy pod secret';
    const string POD_SECRET_OTHER = 'system test other dummy pod secret';
    // the api of another server, which never gets the pod secret (see rest_call::frontend_headers)
    const string URL_OTHER_SERVER = 'https://system-test.example.com/api/';
    // a dummy password below user::PW_MIN_LEN, no real secret
    const string PW_TOO_SHORT = 'dummy';

    function run(test_cleanup $t): void
    {
        global $sys;

        $msg = new user_message();

        // init
        $db_con = new sql_db();
        $sc = new sql_creator();
        $t_usr = new test_users($t);
        $t_val = new test_values($t);
        $t->name = 'user->';
        $t->resource_path = 'db/user/';
        $t->usr_admin = $t_usr->user_sys_admin();


        // start the test section (ts)
        $ts = 'unit user ';
        $t->header($ts);

        $t->subheader($ts . 'sql setup');
        $usr_test = new user();
        $t->assert_sql_table_create($usr_test);
        $t->assert_sql_index_create($usr_test);
        $t->assert_sql_foreign_key_create($usr_test);

        $t->subheader($ts . 'requesting user of a message');
        $test_name = 'a message with a user has the requesting user for a change';
        $t->assert_true($test_name, new user_message($t->usr1)->has_user_for(users::TEST_USER_NAME));
        // negative: a message without a user reports the missing user
        $test_name = '... but a message without a user has not';
        $no_usr_msg = new user_message();
        $t->assert_false($test_name, $no_usr_msg->has_user_for(users::TEST_USER_NAME));
        $test_name = '... which is reported';
        $t->assert_false($test_name, $no_usr_msg->is_ok());
        $test_name = 'the change log names the requesting user if the sql has one';
        $req_lst = new sql_type_list([sql_type::REQUESTING_USER]);
        $t->assert($test_name, new user_message($t->usr1)->log_user($req_lst, $t->usr2)->id(), $t->usr1->id());
        // negative: without a requesting user the user of the row is logged
        $test_name = '... and else the user of the row';
        $t->assert($test_name, new user_message($t->usr1)->log_user(new sql_type_list(), $t->usr2)->id(), $t->usr2->id());

        $t->subheader($ts . 'log sql setup');
        $usr_log = new user_log();
        $t->assert_sql_table_create($usr_log);
        $t->assert_sql_index_create($usr_log);
        $t->assert_sql_foreign_key_create($usr_log);

        $t->subheader($ts . 'log sql');
        $usr_log = $t_usr->user_log();
        $t->assert_sql_insert($sc, $usr_log);
        // the counts of a request are added to the database values, so a request written at the same time is not lost
        $usr_log_db = $t_usr->user_log_open();
        $usr_log = clone $usr_log_db;
        $start = (float)strtotime(test_users::TV_USER_LOG_START) + 1;
        $usr_log->count_request(users::SYSTEM_TEST_ID, $start, $start + test_users::TV_USER_LOG_SEC, true);
        $t->assert_sql_update($sc, $usr_log, $usr_log_db);
        $usr_log = new user_log();
        $since = new DateTime(test_users::TV_USER_LOG_START);
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_log->load_sql_open($sc, users::SYSTEM_TEST_ID, $since);
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $usr_log->load_sql_open($sc, users::SYSTEM_TEST_ID, $since);
        $t->assert_qp($qp, $sc->db_type);
        // the oldest sessions are moved to the archive and removed without change log
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_log->load_sql_old($sc, $since, user_log::ARCHIVE_LIMIT);
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $usr_log->load_sql_old($sc, $since, user_log::ARCHIVE_LIMIT);
        $t->assert_qp($qp, $sc->db_type);
        // the sessions of the dashboard days summed per user for the users with the most server time
        $usr_log_sum_lst = new user_log_sum_list();
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_log_sum_lst->load_sql($sc, $since, def::FALLBACK_USER_LOG_DASHBOARD_TOP);
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $usr_log_sum_lst->load_sql($sc, $since, def::FALLBACK_USER_LOG_DASHBOARD_TOP);
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_log->del_sql_without_log($sc, [1, 2]);
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $usr_log->del_sql_without_log($sc, [1, 2]);
        $t->assert_qp($qp, $sc->db_type);
        // the sessions of a user are removed before the user is deleted
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_log->del_sql_by_user_without_log($sc, users::SYSTEM_TEST_ID);
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $usr_log->del_sql_by_user_without_log($sc, users::SYSTEM_TEST_ID);
        $t->assert_qp($qp, $sc->db_type);

        $t->subheader($ts . 'log count');
        $test_name = 'the first request starts the session with one request';
        $usr_log = $t_usr->user_log();
        $t->assert($test_name, $usr_log->requests, 1);
        $test_name = '... and its milliseconds';
        $t->assert($test_name, $usr_log->request_time, test_users::TV_USER_LOG_MS);
        $test_name = '... but a read request is not counted as update';
        $t->assert($test_name, $usr_log->updated, 0);
        $test_name = '... and its time neither';
        $t->assert($test_name, $usr_log->update_time, 0);
        $test_name = 'a write request is counted as update';
        $usr_log = $t_usr->user_log_open();
        $usr_log->count_request(users::SYSTEM_TEST_ID, $start, $start + test_users::TV_USER_LOG_SEC, true);
        $t->assert($test_name, $usr_log->updated, 1);
        $test_name = '... with its milliseconds';
        $t->assert($test_name, $usr_log->update_time, test_users::TV_USER_LOG_MS);
        $test_name = '... and as the second request of the open session';
        $t->assert($test_name, $usr_log->requests, 2);
        $test_name = '... which keeps the start of the session';
        $first_start = new DateTime(test_users::TV_USER_LOG_START);
        $t->assert($test_name, $usr_log->session_start->getTimestamp(), $first_start->getTimestamp());
        $test_name = '... but moves the end to the second request';
        $t->assert($test_name, $usr_log->session_end->getTimestamp(), (int)($start + test_users::TV_USER_LOG_SEC));
        // negative: a read request of the open session leaves the update count unchanged
        $test_name = 'a read request of the open session is not counted as update';
        $usr_log_read = $t_usr->user_log_open();
        $usr_log_read->count_request(users::SYSTEM_TEST_ID, $start, $start + test_users::TV_USER_LOG_SEC, false);
        $t->assert($test_name, $usr_log_read->updated, 0);

        $t->subheader($ts . 'log session gap');
        // the config.yaml gap is the same as the fallback
        $test_name = 'a request continues the session that has ended within the configured gap';
        $end = (float)strtotime(test_users::TV_USER_LOG_START);
        $since = user_log::since($end);
        $t->assert($test_name, $since->getTimestamp(), (int)$end - def::FALLBACK_USER_LOG_SESSION_GAP);
        $test_name = '... so a session that has ended before the request is not always continued';
        $t->assert_true($test_name, $since->getTimestamp() < (int)$end);

        $t->subheader($ts . 'log switches');
        $usr_normal = $t_usr->user_sys_normal();
        // the counted user is the session user, so no user is loaded
        // not user_sys_normal, because the normal profile is the ip only profile of a user without login
        $usr_login = $t_usr->user_sys_admin();
        $msg_login = new user_message($usr_login); // the request message of a user with login
        $usr_ip = $t_usr->user_ip_loaded();
        $msg_ip = new user_message($usr_ip); // the request message of a user without login
        $all_off = $t_val->config_cache_switch(config_numbers::USER_LOG_ALLOWED_NAMES, false);
        $ip_off = $t_val->config_cache_switch(config_numbers::IP_USER_LOG_ALLOWED_NAMES, false);
        $test_name = 'the user log is written during the setup without config';
        $t->assert_true($test_name, user_log::allowed($msg_login, $usr_login->id(), null));
        $test_name = 'the user log is written if no switch is set';
        $t->assert_true($test_name, user_log::allowed($msg_ip, $usr_ip->id(), $t_val->config_empty()));
        $test_name = 'the user log is not written if it is switched off for all users';
        $t->assert_false($test_name, user_log::allowed($msg_login, $usr_login->id(), $all_off));
        $test_name = 'the user log of a user with login is written if it is switched off for ip users';
        $t->assert_true($test_name, user_log::allowed($msg_login, $usr_login->id(), $ip_off));
        $test_name = 'the user log of an ip user is not written if it is switched off for ip users';
        $t->assert_false($test_name, user_log::allowed($msg_ip, $usr_ip->id(), $ip_off));

        $t->subheader($ts . 'log archive');
        $test_name = 'the archive is outside the web root by default';
        $t->assert($test_name, user_log::archive_dir(null), rtrim(paths::USER_LOG_ARCHIVE, DIRECTORY_SEPARATOR));
        $test_name = 'a pod without the archive path uses the default';
        $t->assert($test_name, user_log::archive_dir($t_val->config_empty()), user_log::archive_dir(null));
        $test_name = 'a session is archived after the default max age';
        $max_age = new DateTime()->modify('-' . def::FALLBACK_USER_LOG_MAX_AGE_DAYS . ' days');
        $diff = abs(user_log::archive_before(null)->getTimestamp() - $max_age->getTimestamp());
        // a few seconds can pass between the two times
        $t->assert_true($test_name, $diff < test_users::TV_USER_LOG_TOLERANCE_SEC);
        $test_name = 'a session that has ended one day within the max age is not archived';
        $young_end = new DateTime()->modify('-' . (def::FALLBACK_USER_LOG_MAX_AGE_DAYS - 1) . ' days');
        $t->assert_false($test_name, $young_end < user_log::archive_before(null));

        $t->subheader($ts . 'data user id');
        $test_name = 'an own pod call is counted for the browsing user';
        $t->assert($test_name, $usr_normal->data_user_id(users::SYSTEM_TEST_PARTNER_ID, true), users::SYSTEM_TEST_PARTNER_ID);
        $test_name = 'an admin may name the data user';
        $t->assert($test_name, $t->usr_admin->data_user_id(users::SYSTEM_TEST_PARTNER_ID), users::SYSTEM_TEST_PARTNER_ID);
        $test_name = 'a normal user cannot name another data user';
        $t->assert($test_name, $usr_normal->data_user_id(users::SYSTEM_TEST_PARTNER_ID), users::SYSTEM_TEST_NORMAL_ID);
        $test_name = 'a request without data user is counted for the session user';
        $t->assert($test_name, $usr_normal->data_user_id(0, true), users::SYSTEM_TEST_NORMAL_ID);


        $t->subheader($ts . 'sql read');
        $usr_test = new user();
        $t->assert_sql_by_id($sc, $usr_test);
        $t->assert_sql_by_name($sc, $usr_test);
        $this->assert_sql_by_email($t, $db_con, $usr_test);
        $this->assert_sql_by_name_or_email($t, $db_con, $usr_test);
        $this->assert_sql_by_ip($t, $db_con, $usr_test);
        $this->assert_sql_by_profile($t, $db_con, $usr_test);
        // the user of a request as long as the connection may only read
        foreach (sql_db::DB_LIST as $db_type) {
            $sc->reset($db_type);
            $qp = $usr_test->load_sql_without_critical($sc, users::SYSTEM_TEST_ID);
            $t->assert_qp($qp, $db_type);
            $sc->reset($db_type);
            $qp = $usr_test->load_sql_by_code_id_without_critical($sc, users::LOCALHOST_CODE_ID);
            $t->assert_qp($qp, $db_type);
        }
        $qp = $usr_test->load_sql_ids_by_ip(users::TEST_USER_IP);
        $t->assert_qp($qp, sql_db::POSTGRES);
        $test_name = 'a user row without the critical fields can be mapped';
        $db_row = $t_usr->to_db_row($t_usr->sandbox_user());
        unset($db_row[user_db::FLD_IP_ADDR], $db_row[user_db::FLD_EMAIL]);
        $t->assert_true($test_name, new user()->row_mapper($db_row, new user_message($t->usr1)));

        $t->subheader($ts . 'sql write insert');
        $usr_ip = $t_usr->user_filled($t);
        $t->assert_sql_insert($sc, $usr_ip, [sql_type::LOG]);
        $usr_test = $t_usr->user_sys_test();
        $t->assert_sql_insert($sc, $usr_test, [sql_type::LOG]);

        // negative: without a requesting user on the message the sql creation is refused
        // with a reported message instead of a fatal, because the change log needs the user
        $test_name = 'insert sql creation without a requesting user reports the missing user';
        $msg_no_usr = new user_message();
        $usr_ip->sql_insert($sc, $msg_no_usr, new sql_type_list([sql_type::LOG]));
        $t->assert_false($test_name, $msg_no_usr->is_ok());

        $t->subheader($ts . 'sql write update');
        $usr_changed = $usr_test->cloned(users::SYSTEM_TEST_PARTNER_NAME);
        $usr_changed->created = $usr_test->created;
        $t->assert_sql_update($sc, $usr_changed, $usr_test, [sql_type::LOG]);
        $t->assert_sql_update($sc, $usr_changed, $usr_test);
        // the admin changes the own row
        $usr_own = clone $usr_test;
        $usr_own->id = $t->usr_admin->id();
        $usr_own_changed = clone $usr_changed;
        $usr_own_changed->id = $usr_own->id();
        $t->assert_sql_update($sc, $usr_own_changed, $usr_own, [sql_type::LOG]);
        $log_lst = new sql_type_list([sql_type::LOG]);
        $where_id = 'WHERE ' . user_db::FLD_ID . ' = ' . sql::PAR_PREFIX . user_db::FLD_ID . ';';
        $req_par = sql::PAR_PREFIX . sql::FLD_LOG_REQ_USER;
        foreach (sql_db::DB_LIST as $db_type) {
            $sc->reset($db_type);
            $qp = $usr_changed->sql_update($sc, $usr_test, new user_message($t->usr_admin), $log_lst);
            $test_name = 'the change of a user by the admin selects the row of the user in ' . $db_type;
            $t->assert_text_contains($test_name, $qp->sql, $where_id);
            $test_name = '... with the id of the user';
            $t->assert_true($test_name, in_array($usr_changed->id(), $qp->par, true));
            $test_name = '... and the change log names the admin';
            $t->assert_text_contains($test_name, $qp->sql, 'SELECT  ' . $req_par . ',');
            // negative: a user who changes the own row needs no second id
            $sc->reset($db_type);
            $qp = $usr_changed->sql_update($sc, $usr_test, new user_message($usr_test), $log_lst);
            $test_name = '... but a user who changes the own row is also the user of the change log';
            $t->assert_text_not_contains($test_name, $qp->sql, $req_par);
            $test_name = '... and is selected by the own id';
            $t->assert($test_name, (string)$qp->par[0], (string)$usr_changed->id());
        }

        $t->subheader($ts . 'sql write delete');
        $t->assert_sql_delete($sc, $usr_test, [sql_type::LOG]);

        $t->subheader($ts . 'sql write last used');
        // the default of the next value or triple and its removal with the deleted source or verb
        foreach ([user_db::FLD_SOURCE => sources::SIB_ID, user_db::FLD_VERB => verbs::IS_ID] as $fld => $id) {
            foreach (sql_db::DB_LIST as $db_type) {
                $sc->reset($db_type);
                $qp = $usr_test->sql_update_last_used($sc, $fld, $id);
                $t->assert_qp($qp, $db_type);
                $sc->reset($db_type);
                $qp = $usr_test->sql_clear_last_used($sc, $fld, $id);
                $t->assert_qp($qp, $db_type);
            }
        }
        $test_name = 'the last used source is written without change log';
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_test->sql_update_last_used($sc, user_db::FLD_SOURCE, sources::SIB_ID);
        $t->assert_text_not_contains($test_name, $qp->sql, $db_con->get_table_name(change::class));
        $test_name = 'the removal of a deleted source as default is written without change log';
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_test->sql_clear_last_used($sc, user_db::FLD_SOURCE, sources::SIB_ID);
        $t->assert_text_not_contains($test_name, $qp->sql, $db_con->get_table_name(change::class));

        $t->subheader($ts . 'last used');
        $t_src = new test_sources($t);
        $t_trp = new test_triples($t);
        $t_wrd = new test_words($t);
        $test_name = 'a saved source becomes the last used source';
        $src = $usr_test->source_to_remember($t_src->source_reserved());
        $t->assert($test_name, $src?->id(), sources::SIB_ID);
        // negative: neither a word nor a value without source names a source
        $test_name = 'a saved word names no last used source';
        $src = $usr_test->source_to_remember($t_wrd->word());
        $t->assert_null($test_name, $src?->id());
        $test_name = 'a saved value without a source names no last used source';
        $src = $usr_test->source_to_remember($t_val->value($msg));
        $t->assert_null($test_name, $src?->id());
        $test_name = 'a saved verb becomes the last used verb';
        $vrb = $usr_test->verb_to_remember(test_verbs::verb_part());
        $t->assert($test_name, $vrb?->id(), verbs::PART_ID);
        $test_name = 'the verb of a saved triple becomes the last used verb';
        $vrb = $usr_test->verb_to_remember($t_trp->triple());
        $t->assert($test_name, $vrb?->id(), verbs::PART_ID);
        // negative: a word names no verb
        $test_name = 'a saved word names no last used verb';
        $vrb = $usr_test->verb_to_remember($t_wrd->word());
        $t->assert_null($test_name, $vrb?->id());
        // negative: a user without database row cannot remember a default
        $test_name = 'the default of a user without database row is refused with a message';
        $msg_no_row = new user_message();
        $usr_no_row = new user();
        $usr_no_row->update_last_used(user_db::FLD_SOURCE, sources::SIB_ID, $msg_no_row);
        $t->assert_text_contains($test_name, $msg_no_row->text(), user_db::FLD_SOURCE);

        $test_usr_list = new user_list($usr_test);
        // TODO Prio 2 include all value tables
        $this->assert_sql_count_changes($t, $db_con, $test_usr_list);
        $this->assert_sql_count_user_rows($t, $db_con, $test_usr_list);


        $t->subheader($ts . 'api');

        $usr_test = $t_usr->user_sys_test();
        $t->assert_api($usr_test);


        $t->subheader($ts . 'im- and export');
        $json_file = 'unit/user/user_import.json';
        $t->assert_json_file(new user(), $json_file, $t->usr_admin);

        // without a database connection the import only maps the user, like the import of the other objects
        $test_name = 'the import of a user without database maps the user';
        $imp_usr = new user();
        $imp_msg = new user_message($t->usr_admin);
        $imp_msg->log_test_only = true;
        $imp_usr->import_obj([json_fields::NAME => users::SYSTEM_TEST_NORMAL_NAME], $imp_msg);
        $t->assert($test_name, $imp_usr->name(), users::SYSTEM_TEST_NORMAL_NAME);
        // negative: no save is tried, so no internal error of a read without connection is kept on the message
        $test_name = '... without a database read';
        $t->assert($test_name, $imp_msg->log_test_txt, '');

        // the activation key confirms the email, so only an admin or the system may import it
        $key_json = [
            json_fields::NAME => users::SYSTEM_TEST_NORMAL_NAME,
            json_fields::ACTIVATION_KEY => users::TEST_USER_ACTIVATION_KEY
        ];
        $test_name = 'an admin imports the activation key of a user';
        $key_usr = new user();
        $key_usr->import_mapper($key_json, new user_message($t->usr_admin));
        $t->assert($test_name, $key_usr->activation_key, users::TEST_USER_ACTIVATION_KEY);
        // negative: e.g. a user who confirms an email that is not the own
        $test_name = '... but a normal user does not';
        $key_usr = new user();
        $key_msg = new user_message($t->usr_normal);
        $key_usr->import_mapper($key_json, $key_msg);
        $t->assert_null($test_name, $key_usr->activation_key);
        $test_name = '... and is told';
        $t->assert_false($test_name, $key_msg->is_ok());
        $test_name = '... and an api request never sets the activation key, not even of an admin';
        $key_usr = new user();
        $key_usr->api_mapper($key_json, new user_message($t->usr_admin));
        $t->assert_null($test_name, $key_usr->activation_key);
        // negative: the key that the backend has set is kept by the mapping of an api request
        $test_name = '... but keeps the key that the backend has set';
        $key_usr = new user();
        $key_usr->activation_key = users::TEST_USER_ACTIVATION_KEY;
        $key_usr->api_mapper([json_fields::NAME => users::SYSTEM_TEST_NORMAL_NAME], new user_message($t->usr_admin));
        $t->assert($test_name, $key_usr->activation_key, users::TEST_USER_ACTIVATION_KEY);

        // the activation key is the account activation secret, so it must never be serialized:
        // a user with the key set keeps it on the backend object but neither the export json nor
        // the api json may contain it, otherwise an export, backup or api read leaks a working key
        $usr_key = $t_usr->user_filled($t);
        $test_name = 'the activation key stays available on the backend object';
        $t->assert_true($test_name, $usr_key->activation_key == users::TEST_USER_ACTIVATION_KEY);
        $test_name = 'the export json does not leak the activation key';
        // without loading the linked objects e.g. the components of the last view, because a unit test has no database
        $t->assert_false($test_name, key_exists(json_fields::ACTIVATION_KEY, $usr_key->export_json($msg, [], false)));
        $test_name = 'the api json does not leak the activation key';
        $usr_key_api = json_decode($usr_key->api_json(), true);
        $t->assert_false($test_name, key_exists(json_fields::ACTIVATION_KEY, $usr_key_api));

        // the public core api json is shown to any requester e.g. as the user page title,
        // so it carries the name (which is public anyway as the author of every change log
        // entry) but never the email or any other personal field
        $test_name = 'the public core api json contains the user name';
        $usr_core_api = json_decode($usr_key->api_json_core([], $msg), true);
        $t->assert($test_name, $usr_core_api[json_fields::NAME] ?? '', users::TEST_USER_NAME);
        $test_name = 'the public core api json does not contain the email';
        $t->assert_false($test_name, key_exists(json_fields::EMAIL, $usr_core_api));
        // negative: an ip user has no name, and the api message drops the empty name
        $test_name = 'the public core api json of an ip user has no name';
        $usr_ip_core = $t_usr->user_ip();
        $usr_ip_core_api = json_decode($usr_ip_core->api_json_core([], $msg), true);
        $t->assert_false($test_name, key_exists(json_fields::NAME, $usr_ip_core_api));
        $msg->reset();

        // the name of a user is exported
        $test_name = 'export name';
        $usr_exp = $t_usr->user_ip_loaded();
        $exp = $usr_exp->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::NAME], users::TEST_USER_NAME);
        $msg->reset();

        // negative: an empty field is left out e.g. the missing name of an ip user
        $test_name = 'export no empty name';
        $usr_exp = $t_usr->user_ip();
        $exp = $usr_exp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::NAME, $exp);
        $msg->reset();

        // a user that uses the sandbox exports the flag
        $test_name = 'export sandbox usage';
        $usr_exp = $t_usr->sandbox_user();
        $exp = $usr_exp->export_json($msg, [], false);
        $t->assert_true($test_name, $exp[json_fields::USES_SANDBOX]);
        $msg->reset();

        // negative: the default false of the sandbox usage is not exported
        $test_name = 'export no default sandbox usage';
        $usr_exp = $t_usr->non_sandbox_user();
        $exp = $usr_exp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::USES_SANDBOX, $exp);
        $msg->reset();

        // the last used source of a user is exported as a nested object
        $test_name = 'export last source';
        $usr_exp = $t_usr->user_filled($t);
        $exp = $usr_exp->export_json($msg, [], false);
        $src_exp = $exp[json_fields::SOURCE];
        $t->assert($test_name, $src_exp[json_fields::NAME], sources::SIB);
        $msg->reset();

        // negative: a user without last used source exports no source
        $test_name = 'export no last source';
        $usr_exp = $t_usr->user_ip_loaded();
        $exp = $usr_exp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::SOURCE, $exp);
        $msg->reset();

        // the last used view of a user is exported as a nested object
        $test_name = 'export last view';
        $usr_exp = $t_usr->user_filled($t);
        $exp = $usr_exp->export_json($msg, [], false);
        $msk_exp = $exp[json_fields::VIEW];
        $t->assert($test_name, $msk_exp[json_fields::NAME], views::START_NAME);
        $msg->reset();

        // negative: a user without last used view exports no view
        $test_name = 'export no last view';
        $usr_exp = $t_usr->user_ip_loaded();
        $exp = $usr_exp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::VIEW, $exp);
        $msg->reset();


        $t->subheader($ts . 'change permission');

        // a user without login has the ip only profile, an admin has a login
        $test_name = 'a user with the ip only profile is an ip user';
        $usr_ip = $t_usr->user_filled($t);
        $t->assert_true($test_name, $usr_ip->is_ip_user());
        $test_name = 'the admin user is not an ip user';
        $t->assert_false($test_name, $t->usr_admin->is_ip_user());

        // by default config.yaml does not permit the changes of an ip user
        $test_name = 'the ip user is blocked while the pod does not permit the changes of an ip user';
        $t->assert_true($test_name, $usr_ip->is_blocked());
        $test_name = 'a user with a login is never blocked by the ip user permission';
        $t->assert_false($test_name, $t->usr_admin->is_blocked());

        // the default profile of a new user object is the ip user profile
        // so any system function that creates a user object without loading it from the database
        // needs to set the system profile to be able to change the database (e.g. sql_db->load_db_code_link_file)
        $test_name = 'a new user object without profile is an ip user';
        $t->assert_true($test_name, (new user())->is_ip_user());
        $test_name = 'the virtual system user is never an ip user';
        $t->assert_false($test_name, user::system()->is_ip_user());
        $test_name = 'the virtual system user of e.g. the initial database setup is not blocked';
        $t->assert_false($test_name, user::system()->is_blocked());

        // the database version check on the program start runs before
        // the user profiles can be loaded from the database,
        // so the virtual system user must be able to change data with an empty profile list
        global $sys;
        $usr_ip_loaded = $t_usr->user_ip_loaded();
        $usr_pro_loaded = $sys->typ_lst->usr_pro;
        $sys->typ_lst->usr_pro = new user_profile_list();
        $test_name = 'the virtual system user can change data before the user profiles are loaded';
        $t->assert_true($test_name, user::system()->is_unique());
        $test_name = 'a user with the ip profile cannot change data before the user profiles are loaded';
        $t->assert_false($test_name, $usr_ip_loaded->is_unique());
        $sys->typ_lst->usr_pro = $usr_pro_loaded;

        // the delete of a user removes its cache and log rows first, so the rights are checked before
        $test_name = 'a normal user cannot delete another user';
        $del_usr = $t_usr->user_sys_admin();
        $del_msg = new user_message($t->usr_normal);
        $t->assert_false($test_name, $del_usr->del($del_msg));
        $test_name = '... and is told before anything is deleted';
        $t->assert_false($test_name, $del_msg->is_ok());
        $test_name = 'an admin may delete another user';
        $t->assert_true($test_name, $t_usr->user_sys_normal()->can_be_deleted_by(new user_message($t->usr_admin)));
        // negative: the system user e.g. of the setup would else be lost by a click of an admin
        $test_name = '... but not a system user';
        $t->assert_false($test_name, $t->usr_system->can_be_deleted_by(new user_message($t->usr_admin)));
        $test_name = 'the system may delete a user';
        $t->assert_true($test_name, $t_usr->user_sys_normal()->can_be_deleted_by(new user_message($t->usr_system)));


        $t->subheader($ts . 'data user permission');

        // an api request may pass a data user id (url_var::USER) to load another user's data, but a
        // normal or ip user must not use it to read a foreign user's private data (idor); only an
        // admin or the system user may switch, otherwise the session user's own data is loaded
        $usr_attacker = new user();
        $usr_attacker->id = users::TEST_USER_ID;
        $usr_attacker->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::NORMAL);
        $test_name = 'a normal user cannot load the system user via the data user parameter';
        $t->assert($test_name, $usr_attacker->data_user(users::SYSTEM_ID, $msg)->id(), users::TEST_USER_ID);
        $test_name = 'the data user parameter is ignored for the session user own id';
        $t->assert($test_name, $usr_attacker->data_user(users::TEST_USER_ID, $msg)->id(), users::TEST_USER_ID);
        // the own pod flag is set by the api entry scripts via server_guard::from_own_frontend, never
        // from a request value, so an external caller can never combine it with the user parameter
        $this->data_user_flag_tests($t);
        $test_name = 'without the own pod flag the data user request of a normal user stays blocked';
        $t->assert($test_name, $usr_attacker->data_user(users::SYSTEM_ID, $msg, false)->id(), users::TEST_USER_ID);
        $test_name = 'the own pod flag without a requested user keeps the session user';
        $t->assert($test_name, $usr_attacker->data_user(0, $msg, true)->id(), users::TEST_USER_ID);


        $t->subheader($ts . 'sandbox usage');

        // the sandbox usage flag is part of every user row fetch,
        // so that the request routing can serve cached pages without an additional query
        $test_name = 'the sandbox usage flag is always part of the user row fetch';
        $t->assert_true($test_name, in_array(user_db::FLD_USES_SANDBOX, user_db::FLD_NAMES));
        $test_name = 'a user with sandbox changes is mapped to use the sandbox';
        $usr = new user();
        $usr->row_mapper($t_usr->to_db_row($t_usr->sandbox_user()), $msg);
        $t->assert_true($test_name, $usr->uses_sandbox);
        $test_name = 'a user without sandbox changes is mapped to not use the sandbox';
        $usr = new user();
        $usr->row_mapper($t_usr->to_db_row($t_usr->non_sandbox_user()), $msg);
        $t->assert_false($test_name, $usr->uses_sandbox);
        $test_name = 'a user row of a not yet upgraded pod does not use the sandbox';
        $usr = new user();
        $db_row = $t_usr->to_db_row($t_usr->sandbox_user());
        unset($db_row[user_db::FLD_USES_SANDBOX]);
        $usr->row_mapper($db_row, $msg);
        $t->assert_false($test_name, $usr->uses_sandbox);

        // adding a sandbox row switches the user to the sandbox usage (see sandbox->add_usr_cfg);
        // without a database id the flag is only changed in memory e.g. for this unit test
        $test_name = 'adding a sandbox row switches the user to sandbox usage';
        $usr = new user();
        $msg = new user_message($t->usr_admin);
        $usr->set_uses_sandbox($msg);
        $t->assert_true($test_name, $usr->uses_sandbox);
        $test_name = 'switching to sandbox usage reports no problem';
        $t->assert_true($test_name, $msg->is_ok());
        $test_name = 'a user already using the sandbox is not saved again';
        $usr = $t_usr->sandbox_user();
        $usr->set_uses_sandbox($msg);
        $t->assert_true($test_name, $usr->uses_sandbox and $msg->is_ok());

        // the flag is part of the api json, so that an admin can switch it via the frontend
        $test_name = 'the sandbox usage flag reaches the frontend via the api json';
        $api_json = json_decode($t_usr->sandbox_user()->api_json(), true);
        $t->assert_true($test_name, $api_json[json_fields::USES_SANDBOX]);
        $test_name = 'the sandbox usage flag is mapped from the api json';
        $usr = new user();
        $msg = new user_message($t->usr_admin);
        $usr->api_mapper([json_fields::USES_SANDBOX => 1], $msg);
        $t->assert_true($test_name, $usr->uses_sandbox);
        $test_name = 'an api json without the flag maps to not use the sandbox';
        $usr = new user();
        $usr->api_mapper([], $msg);
        $t->assert_false($test_name, $usr->uses_sandbox);


        $t->subheader($ts . 'the password of a user of 0.0.2 is not moved');

        $name = users::TEST_USER_NAME;
        $mail = users::SYSTEM_TEST_EMAIL;
        $test_name = 'a user without a password is told why the reset is needed if the name and the email match';
        $old_usr = new user();
        $old_usr->set(users::SYSTEM_TEST_ID, $name, $mail);
        $t->assert_true($test_name, $old_usr->is_password_not_moved($name, $mail));
        // negative: the reset loads the account also by the name or the email alone, which must not confirm the account
        $test_name = '... but not with the email of another user';
        $t->assert_false($test_name, $old_usr->is_password_not_moved($name, users::SYSTEM_TEST_PARTNER_EMAIL));
        $test_name = '... nor with the name of another user';
        $t->assert_false($test_name, $old_usr->is_password_not_moved(users::TEST_USER_NAME_UPDATED, $mail));
        $test_name = '... nor with the name only';
        $t->assert_false($test_name, $old_usr->is_password_not_moved($name, ''));
        $test_name = '... nor with the email only';
        $t->assert_false($test_name, $old_usr->is_password_not_moved('', $mail));
        $test_name = '... nor for an unknown user';
        $t->assert_false($test_name, new user()->is_password_not_moved($name, $mail));
        $test_name = '... nor for a system user';
        $code_usr = clone $old_usr;
        $code_usr->code_id = users::SYSTEM_TEST_CODE_ID;
        $t->assert_false($test_name, $code_usr->is_password_not_moved($name, $mail));
        $test_name = '... nor after the password reset';
        $old_usr->set_password_hash(user::DUMMY_PW_HASH);
        $t->assert_false($test_name, $old_usr->is_password_not_moved($name, $mail));


        $t->subheader($ts . 'logon secrets preserved on save');

        // the api json never carries the logon secrets, so in a user rebuilt from it the
        // password and the activation key are null, meaning "not loaded", never "clear";
        // a save of such a user e.g. via set_uses_sandbox must keep the stored values
        $msg = new user_message($t->usr_admin);
        $db_usr = $t_usr->sandbox_user();
        $db_usr->set_password_hash(user::DUMMY_PW_HASH);
        $db_usr->activation_key = 'dummy activation key hash for unit test';
        $upd_usr = $t_usr->sandbox_user();
        $upd_usr->uses_sandbox = true;
        $db_usr->uses_sandbox = false;
        $chg_lst = $upd_usr->db_fields_changed($db_usr, $msg);
        $test_name = 'the sandbox usage switch is saved';
        $t->assert_true($test_name, $chg_lst->has_name(user_db::FLD_USES_SANDBOX));
        $test_name = 'a not loaded password never overwrites the stored hash';
        $t->assert_false($test_name, $chg_lst->has_name(user_db::FLD_PASSWORD));
        $test_name = 'a not loaded activation key never overwrites the stored key';
        $t->assert_false($test_name, $chg_lst->has_name(user_db::FLD_ACTIVATION_KEY));

        // a real password change (a new hash is set) is still detected and written
        $upd_usr->set_password_hash('changed dummy password hash for unit test');
        $chg_lst = $upd_usr->db_fields_changed($db_usr, $msg);
        $test_name = 'a new password hash is saved';
        $t->assert_true($test_name, $chg_lst->has_name(user_db::FLD_PASSWORD));
        // negative: the stored hash set again is no change
        $test_name = 'the stored password hash set again is not saved';
        $same_pw_usr = $t_usr->sandbox_user();
        $same_pw_usr->set_password_hash(user::DUMMY_PW_HASH);
        $chg_lst_same = $same_pw_usr->db_fields_changed($db_usr, $msg);
        $t->assert_false($test_name, $chg_lst_same->has_name(user_db::FLD_PASSWORD));

        // a used activation key is cleared with '' (see frontend::action_login_activate),
        // so the clearing is still detected and written
        $upd_usr->activation_key = '';
        $chg_lst = $upd_usr->db_fields_changed($db_usr, $msg);
        $test_name = 'clearing a used activation key is saved';
        $t->assert_true($test_name, $chg_lst->has_name(user_db::FLD_ACTIVATION_KEY));


        $t->subheader($ts . 'type and status preserved on save');

        // api_mapper keeps a missing type and status null (not specified), so a save of a
        // json-born user keeps the stored values instead of resetting them to guest and active
        $msg = new user_message($t->usr_admin);
        $json_usr = new user();
        $json_usr->api_mapper([json_fields::USES_SANDBOX => 1], $msg);
        $test_name = 'a missing type in the api json maps to null';
        $t->assert_true($test_name, $json_usr->type_id === null);
        $test_name = 'a missing status in the api json maps to null';
        $t->assert_true($test_name, $json_usr->status_id === null);
        $db_usr = $t_usr->non_sandbox_user();
        $db_usr->type_id = 2;
        $db_usr->status_id = 3;
        $chg_lst = $json_usr->db_fields_changed($db_usr, $msg);
        $test_name = 'a not specified type never overwrites the stored type';
        $t->assert_false($test_name, $chg_lst->has_name(user_db::FLD_TYPE_ID));
        $test_name = 'a not specified status never overwrites the stored status';
        $t->assert_false($test_name, $chg_lst->has_name(user_db::FLD_STATUS));

        // an explicit type and status change is still detected and written
        // and the status survives the api round trip (sent under json_fields::STATUS)
        $api_json = [json_fields::TYPE => 4, json_fields::STATUS => 5];
        $upd_usr = new user();
        $upd_usr->api_mapper($api_json, $msg);
        $test_name = 'the status is mapped from the api json';
        $t->assert_true($test_name, $upd_usr->status_id == 5);
        $chg_lst = $upd_usr->db_fields_changed($db_usr, $msg);
        $test_name = 'a changed type is saved';
        $t->assert_true($test_name, $chg_lst->has_name(user_db::FLD_TYPE_ID));
        $test_name = 'a changed status is saved';
        $t->assert_true($test_name, $chg_lst->has_name(user_db::FLD_STATUS));


        $t->subheader($ts . 'api mapper');

        $test_name = 'the user mapper sets the name';
        $json_usr = new user();
        $json_usr->api_mapper(json_decode($t_usr->user_sys_normal()->api_json(), true), $msg);
        $t->assert($test_name, $json_usr->name(), users::SYSTEM_TEST_NORMAL_NAME);
        $msg->reset();

        // a json without the profile e.g. of the user edit leaves it not specified, so the save keeps the stored one
        $test_name = 'the user mapper leaves the profile empty if the json has none';
        $api_json = json_decode($t_usr->user_sys_admin()->api_json(), true);
        unset($api_json[json_fields::PROFILE_ID]);
        $json_usr = new user();
        $json_usr->api_mapper($api_json, $msg);
        $t->assert_null($test_name, $json_usr->profile_id);
        $msg->reset();

        $test_name = 'the message mapper sets the user';
        $map_msg = new user_message();
        $map_msg->api_mapper([json_fields::USER => json_decode($t->usr1->api_json(), true)]);
        $t->assert($test_name, $map_msg->usr?->name(), $t->usr1->name());

        // negative: a json without a user leaves the message without a user
        $test_name = 'the message mapper leaves a missing user empty';
        $map_msg = new user_message();
        $map_msg->api_mapper([]);
        $t->assert_null($test_name, $map_msg->usr?->name());


        $t->subheader($ts . 'api json array');

        // the email is sent to the user himself or an admin
        $test_name = 'email';
        $usr_arr = $t_usr->user_filled($t);
        $vars = $usr_arr->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::EMAIL] ?? null, users::TEST_USER_MAIL);
        $msg->reset();

        // negative: the activation key and the ip address are never sent over the api
        $test_name = 'no activation key';
        $usr_arr = $t_usr->user_filled($t);
        $vars = $usr_arr->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::ACTIVATION_KEY, $vars);
        $t->assert_key_not_exists($test_name . ' and no ip', json_fields::IP_ADDR, $vars);
        // the hash is searched in every field, also of the nested objects, and with the slashes of the hash unescaped
        $test_name = '... and no password hash in any field';
        $api_txt = json_encode($vars, JSON_UNESCAPED_SLASHES);
        $t->assert_text_not_contains($test_name, $api_txt, users::TEST_USER_PASSWORD_FIX_HASH);
        $msg->reset();

        // negative: an empty field is not sent at all
        $test_name = 'no empty email';
        $usr_arr = $t_usr->user_add();
        $vars = $usr_arr->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::EMAIL, $vars);
        $msg->reset();

        // the last used view of a user is sent by its id
        $test_name = 'view id';
        $usr_arr = $t_usr->user_filled($t);
        $trm = new test_terms($t)->term();
        $vars = $usr_arr->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::VIEW_ID] ?? null, views::START_ID);
        $t->assert($test_name . ' term', $vars[json_fields::TERM_ID], $trm->id());
        $t->assert($test_name . ' source', $vars[json_fields::SOURCE_ID] ?? null, sources::SIB_ID);
        $msg->reset();

        // negative: with the objects included the last used view is nested instead of its id
        $test_name = 'nested view';
        $usr_arr = $t_usr->user_filled($t);
        $typ_lst = [api_types::INCL_VIEWS, api_types::INCL_TERMS, api_types::INCL_SOURCES];
        $vars = $usr_arr->api_json_array($typ_lst, $msg);
        $t->assert($test_name, $vars[json_fields::VIEW][json_fields::ID] ?? null, views::START_ID);
        $t->assert_key_not_exists($test_name . ' without id', json_fields::VIEW_ID, $vars);
        $t->assert_key_not_exists($test_name . ' term without id', json_fields::TERM_ID, $vars);
        $t->assert_key_not_exists($test_name . ' source without id', json_fields::SOURCE_ID, $vars);
        $msg->reset();

        // the right level of a user profile is part of the api message
        $test_name = 'profile right level';
        $t_typ = new test_types($t);
        $usr_prf = $t_typ->user_profile();
        $vars = $usr_prf->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::RIGHT_LEVEL] ?? null, user_profiles::NORMAL_LEVEL);
        $msg->reset();

        // negative: a profile without a right level sends an empty right level
        $test_name = 'profile without right level';
        $usr_prf = $t_typ->user_profile();
        $usr_prf->right_level = null;
        $vars = $usr_prf->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::RIGHT_LEVEL] ?? null);
        $msg->reset();

        // the summed sessions of a user are sent with the user and the number of requests
        $test_name = 'log sum requests';
        $sum = $t_usr->log_sum();
        $vars = $sum->api_json_array();
        $t->assert($test_name, $vars[json_fields::REQUESTS] ?? null, test_users::TV_USER_LOG_REQUESTS);
        $t->assert($test_name . ' user', $vars[json_fields::ID] ?? null, users::SYSTEM_TEST_ID);
        $msg->reset();

        // negative: a sum row without a user sends no user and no requests
        $test_name = 'log sum without user';
        $sum = $t_usr->log_sum();
        $sum->row_mapper([]);
        $vars = $sum->api_json_array();
        $t->assert($test_name, $vars[json_fields::ID] ?? null, 0);
        $t->assert($test_name . ' and no requests', $vars[json_fields::REQUESTS] ?? null, 0);
        $msg->reset();

        // the list of the summed sessions sends one entry per user
        $test_name = 'log sum list';
        $sum_lst = $t_usr->log_sum_list();
        $vars = $sum_lst->api_json_array();
        $t->assert($test_name, $vars[0][json_fields::ID] ?? null, users::SYSTEM_TEST_ID);
        $msg->reset();

        // negative: an empty list of summed sessions sends an empty list
        $test_name = 'empty log sum list';
        $sum_lst = $t_usr->log_sum_list_empty();
        $vars = $sum_lst->api_json_array();
        $t->assert($test_name, $vars, []);
        $msg->reset();


        $t->subheader($ts . 'log sum add');

        // the summed sessions of a user are added to the list
        $test_name = 'add a log sum';
        $sum_lst = $t_usr->log_sum_list_empty();
        $sum_lst->add($t_usr->log_sum());
        $vars = $sum_lst->api_json_array();
        $first = $vars[0];
        $t->assert($test_name, $first[json_fields::ID], users::SYSTEM_TEST_ID);


        $t->subheader($ts . 'last used ip saved on login');

        // a logged in user connecting from a new ip must get its last used ip updated in the user
        // table; needs_ip_update decides this so get() can persist the new ip via save_user
        $ip_usr = $t_usr->user_ip_loaded();
        $test_name = 'a new ip of a logged in user is saved';
        $t->assert_true($test_name, $ip_usr->needs_ip_update(users::TEST_IP));

        $test_name = 'the unchanged ip is not saved again';
        $t->assert_false($test_name, $ip_usr->needs_ip_update(users::TEST_USER_IP));

        $test_name = 'an empty request ip never overwrites the stored ip';
        $t->assert_false($test_name, $ip_usr->needs_ip_update(''));

        // an anonymous user without a database id (id 0) is not persisted by ip
        $test_name = 'a user without a database id is not updated by ip';
        $t->assert_false($test_name, $t_usr->user_ip()->needs_ip_update(users::TEST_IP));


        $t->subheader($ts . 'anonymous user of an ip');

        // over the web an ip names only the anonymous user of the ip, which carries the ip as its name and as its ip,
        // e.g. the anonymous user of the loopback ip that shares the ip with the local admin (see user::get)
        $test_name = 'the anonymous row of the request ip is the user of the ip';
        $t->assert_true($test_name, $t_usr->user_anonymous()->is_anonymous_of(users::TEST_USER_IP));
        // negative: a user with a login keeps its last ip, which must never hand the account to a visitor
        $test_name = '... but not a user with a login whose last ip it is';
        $t->assert_false($test_name, $t_usr->user_ip_loaded()->is_anonymous_of(users::TEST_USER_IP));
        $test_name = '... and not the anonymous user of another ip';
        $t->assert_false($test_name, $t_usr->user_anonymous()->is_anonymous_of(users::TEST_IP));

        // the pod itself is one fixed visitor, so that no user is added for e.g. the ip ::1
        $test_name = 'the user localhost is the visitor for the requests of the pod itself';
        $pod_usr = new user();
        $pod_usr->set(users::TEST_USER_ID, users::LOCALHOST_NAME);
        $pod_usr->code_id = users::LOCALHOST_CODE_ID;
        $pod_usr->profile_id = user_profiles::NORMAL_ID;
        $t->assert_true($test_name, $pod_usr->is_pod_visitor());
        $test_name = '... but not with the profile of an admin';
        $pod_usr->profile_id = user_profiles::ADMIN_ID;
        $t->assert_false($test_name, $pod_usr->is_pod_visitor());
        $test_name = '... nor another anonymous user';
        $t->assert_false($test_name, $t_usr->user_anonymous()->is_pod_visitor());
        $test_name = 'the setup creates the user localhost only with the rights of an anonymous user';
        $sys_users = json_decode(file_get_contents(files::SYSTEM_USERS), true)[json_fields::USERS];
        $pod_rows = array_filter($sys_users, fn(array $row) => $row[json_fields::CODE_ID] == users::LOCALHOST_CODE_ID);
        $t->assert($test_name, array_column($pod_rows, json_fields::PROFILE), [user_profiles::IP_ONLY]);


        $t->subheader($ts . 'call of the own frontend');

        // the own frontend names the visitor of its api calls only with the pod secret of the .env and only from the
        // own pod, because the calls come from the ip of the pod without the session of the visitor
        $test_name = 'a call of the own pod with the pod secret is a call of the own frontend';
        $t->assert_true($test_name, server_guard::is_frontend_call(self::POD_SECRET, self::POD_SECRET, true));
        $test_name = '... but not with another secret';
        $t->assert_false($test_name, server_guard::is_frontend_call(self::POD_SECRET_OTHER, self::POD_SECRET, true));
        $test_name = '... and not from outside of the pod';
        $t->assert_false($test_name, server_guard::is_frontend_call(self::POD_SECRET, self::POD_SECRET, false));
        // an empty secret switches the calls of the own frontend off, so a call without the header never matches
        $test_name = '... and never on a pod without pod secret';
        $t->assert_false($test_name, server_guard::is_frontend_call('', '', true));

        $test_name = 'the own frontend sends the pod secret and the visitor with each api call';
        $headers = rest_call::frontend_headers(THIS_URL, self::POD_SECRET, users::TEST_USER_ID);
        $expected = [
            api::POD_SECRET_HEADER . ': ' . self::POD_SECRET,
            api::POD_USER_HEADER . ': ' . users::TEST_USER_ID
        ];
        $t->assert($test_name, $headers, $expected);
        $test_name = '... but nothing on a pod without pod secret';
        $headers = rest_call::frontend_headers(THIS_URL, '', users::TEST_USER_ID);
        $t->assert($test_name, $headers, []);
        // negative: e.g. a call of the api of another pod never gets the secret of this pod
        $test_name = '... and nothing to another server';
        $headers = rest_call::frontend_headers(self::URL_OTHER_SERVER, self::POD_SECRET, users::TEST_USER_ID);
        $t->assert($test_name, $headers, []);
        // without a pod secret the api answers each page of the tests as the anonymous user of the ip of the pod
        // e.g. the phrase data of the js pages; the secret itself is never part of the test message
        $test_name = 'the .env of the tests has a pod secret, so that the pages are built for the test user';
        $t->assert_true($test_name, server_guard::is_frontend_call(POD_SECRET, POD_SECRET, true));
        // negative: the secret of the .env is checked and not only set
        $test_name = '... which a call without the secret does not match';
        $t->assert_false($test_name, server_guard::is_frontend_call('', POD_SECRET, true));


        $t->subheader($ts . 'profile privilege escalation');

        // the profile is a critical field that must not be trusted from the request json; api_mapper
        // maps it faithfully (a round trip must preserve the real profile) and the escalation is
        // refused before the database write in enforce_profile_privilege (called by save_user)
        $admin_profile_id = $sys->typ_lst->usr_pro->id(user_profiles::ADMIN);
        $test_name = 'api_mapper maps the requested profile faithfully';
        $usr = new user();
        $msg = new user_message($t->usr_normal);
        $usr->api_mapper([json_fields::PROFILE_ID => $admin_profile_id], $msg);
        $t->assert($test_name, $usr->profile_id, $admin_profile_id);

        // a normal user cannot raise a user record from the normal to the admin profile
        $test_name = 'a normal user cannot set the admin profile';
        $allowed = $usr->enforce_profile_privilege(
            $admin_profile_id, user_profiles::NORMAL_ID, $t->usr_normal, $msg);
        $t->assert($test_name, $allowed, user_profiles::NORMAL_ID);
        $test_name = 'the profile escalation attempt is reported to the user';
        $t->assert_text_contains($test_name, $msg->all_message_text(), 'cannot be updated due to missing privileges');

        // an admin may legitimately set the admin profile
        $test_name = 'an admin can set the admin profile';
        $msg = new user_message($t->usr_admin);
        $allowed = $usr->enforce_profile_privilege(
            $admin_profile_id, user_profiles::NORMAL_ID, $t->usr_admin, $msg);
        $t->assert($test_name, $allowed, $admin_profile_id);
        $this->critical_field_tests($t);

        // fill takes the flag from the given object, because false also means not yet set
        $test_name = 'fill sets the sandbox usage from the given user';
        $usr = new user();
        $usr->fill($t_usr->sandbox_user(), $t->usr_admin);
        $t->assert_true($test_name, $usr->uses_sandbox);
        $test_name = 'fill does not unset the sandbox usage';
        $usr = $t_usr->sandbox_user();
        $usr->fill($t_usr->non_sandbox_user(), $t->usr_admin);
        $t->assert_true($test_name, $usr->uses_sandbox);

        // a changed flag is detected as a difference e.g. to select the fields to save
        $test_name = 'a changed sandbox usage is detected as a diff';
        $msg = new user_message($t->usr_admin);
        $t->assert_false($test_name, $t_usr->sandbox_user()->no_diff($t_usr->non_sandbox_user(), $msg));
        $test_name = 'an unchanged sandbox usage is no diff';
        $t->assert_true($test_name, $t_usr->sandbox_user()->no_diff($t_usr->sandbox_user(), $msg));

        // the flag can be moved to another pod via im- and export
        $test_name = 'the sandbox usage flag is mapped from an import json';
        $usr = new user();
        $msg = new user_message($t->usr_admin);
        $usr->import_mapper([json_fields::USES_SANDBOX => true], $msg);
        $t->assert_true($test_name, $usr->uses_sandbox);
        $test_name = 'an import json without the flag maps to not use the sandbox';
        $usr = new user();
        $usr->import_mapper([], $msg);
        $t->assert_false($test_name, $usr->uses_sandbox);
        $test_name = 'the sandbox usage flag is part of the export json';
        $t->assert_true($test_name, $t_usr->sandbox_user()->export_json($msg, [], false)[json_fields::USES_SANDBOX] ?? false);
        $test_name = 'the default false is not exported';
        $t->assert_false(
            $test_name, key_exists(json_fields::USES_SANDBOX, $t_usr->non_sandbox_user()->export_json($msg, [], false)));


        $t->subheader($ts . 'code id privilege');

        // a permission of a user is always based on the profile and never on the code id,
        // because the code id only selects a user e.g. the system test user 1 or 2
        // (see docs/llm/state-and-messages.md)
        $test_name = 'a user with the test profile is a system test user';
        $usr_sys_test = $t_usr->user_sys_test();
        $t->assert_true($test_name, $usr_sys_test->is_system_test());
        $test_name = 'a system test user can set the code id of an object';
        $t->assert_true($test_name, $usr_sys_test->can_set_code_id());
        $test_name = 'a user with the normal profile is not a system test user';
        $t->assert_false($test_name, $t->usr_normal->is_system_test());
        $test_name = 'a normal user cannot set the code id of an object';
        $t->assert_false($test_name, $t->usr_normal->can_set_code_id());


        $t->subheader($ts . 'critical import fields');

        // only an admin or a system user may import the status or the code id of a user,
        // because e.g. the status could activate a user that an admin has set to read only
        $test_name = 'an admin imports the status of a user';
        $usr = new user();
        $msg = new user_message($t->usr_admin);
        $sta_json = [json_fields::NAME => users::SYSTEM_TEST_NORMAL_NAME, json_fields::STATUS => user_statuum::READ_ONLY];
        $usr->import_mapper($sta_json, $msg);
        $t->assert($test_name, $usr->status_id, user_statuum::READ_ONLY_ID);
        $msg->reset();
        $test_name = 'a normal user cannot import the status of a user';
        $msg->usr = $t->usr_normal;
        $usr->import_mapper($sta_json, $msg);
        $t->assert_msg_false($test_name, $msg, user_db::FLD_STATUS);
        $test_name = 'a normal user cannot import the code id of a user';
        $cod_json = [json_fields::NAME => users::SYSTEM_TEST_NORMAL_NAME, json_fields::CODE_ID => users::SYSTEM_TEST_NORMAL_CODE_ID];
        $usr->import_mapper($cod_json, $msg);
        $t->assert_msg_false($test_name, $msg, fields::FLD_CODE_ID);
        // like on the save (enforce_code_id_privilege), because the code id selects e.g. the local admin user
        $test_name = '... and neither can an admin';
        $msg->reset();
        $msg->usr = $t->usr_admin;
        $adm_usr = new user();
        $adm_usr->import_mapper($cod_json, $msg);
        $t->assert_null($test_name, $adm_usr->code_id);
        $test_name = '... and is told';
        $t->assert_msg_false($test_name, $msg, fields::FLD_CODE_ID);
        // negative: the system and the system test user still import the code id
        $test_name = 'a system test user imports the code id of a user';
        $msg->usr = $t_usr->user_sys_test();
        $usr->import_mapper($cod_json, $msg);
        $t->assert($test_name, $usr->code_id, users::SYSTEM_TEST_NORMAL_CODE_ID);
        $msg->reset();


        $t->subheader($ts . 'activation key at rest');

        // a password reset / activation key is stored only as a sha256 hash with a short validity,
        // so a database read cannot recover a working key; the cleartext is compared via hash_equals
        $key = users::TEST_USER_ACTIVATION_KEY;
        $usr_key = new user();
        $usr_key->set_activation_key($key);
        $usr_key->db_now = new DateTime();
        $test_name = 'the stored key is the sha256 hash, not the cleartext';
        $t->assert($test_name, $usr_key->activation_key, hash('sha256', $key));
        $test_name = 'the cleartext key itself is never stored';
        $t->assert_false($test_name, $usr_key->activation_key == $key);
        $test_name = 'the correct key is accepted while valid';
        $t->assert_true($test_name, $usr_key->activation_key_valid($key));
        $test_name = 'a wrong key is rejected';
        $t->assert_false($test_name, $usr_key->activation_key_valid('000000'));
        // move the validity end into the past to check that an expired key is refused
        $timeout = new DateTime();
        $timeout->modify('-1 hour');
        $usr_key->activation_timeout = $timeout;
        $test_name = 'an expired key is no longer reported as active';
        $t->assert_false($test_name, $usr_key->has_active_activation_key());
        $test_name = 'the correct key is rejected once expired';
        $t->assert_false($test_name, $usr_key->activation_key_valid($key));


        $t->subheader($ts . 'a system user never logs in');

        $log_usr = new user();
        $log_usr->set(users::TEST_USER_ID, users::TEST_SIGNUP_NAME, users::TEST_SIGNUP_EMAIL);
        $log_usr->set_activation_key($key);
        $test_name = 'an admin can log in';
        $log_usr->profile_id = user_profiles::ADMIN_ID;
        $t->assert_true($test_name, $log_usr->can_login());
        $test_name = '... and use the key of a password reset';
        $t->assert_true($test_name, $log_usr->activation_key_valid($key));
        $test_name = '... but not a user with a profile above the admin';
        $log_usr->profile_id = user_profiles::ADMIN_ID + 1;
        $t->assert_false($test_name, $log_usr->can_login());
        $test_name = '... also not with a valid key';
        $t->assert_false($test_name, $log_usr->activation_key_valid($key));
        $log_usr->profile_id = user_profiles::NORMAL_ID;
        foreach ([users::SYSTEM_ADMIN_NAME, strtoupper(users::SYSTEM_NAME), users::LOCALHOST_NAME] as $sys_name) {
            $test_name = '... nor the system user ' . $sys_name . ' with any profile';
            $log_usr->name = $sys_name;
            $t->assert_false($test_name, $log_usr->can_login());
        }
        $test_name = '... but a user with the pod name within the name';
        $log_usr->name = 'fan of ' . users::SYSTEM_NAME_PREFIX;
        $t->assert_true($test_name, $log_usr->can_login());


        $t->subheader($ts . 'activation key expiry without db_now');

        // a loaded user never has db_now set (it is not among the queried fields), so the expiry check
        // must fall back to the real now; otherwise an expired reset link stays a permanent takeover token
        $usr_load = new user();
        $usr_load->set_activation_key($key);
        $test_name = 'a fresh key is active even when db_now is not set';
        $t->assert_true($test_name, $usr_load->has_active_activation_key());
        $expired = new DateTime();
        $expired->modify('-1 hour');
        $usr_load->activation_timeout = $expired;
        $test_name = 'an expired key is inactive even when db_now is not set';
        $t->assert_false($test_name, $usr_load->has_active_activation_key());


        $t->subheader($ts . 'signup confirmation');

        // the key of the signup mail stays valid for a day, the reset key only for an hour
        $test_name = 'the signup key is still valid after the validity of a reset key';
        $usr_sgn_key = new user();
        $usr_sgn_key->set_activation_key($key, user::SIGNUP_KEY_VALIDITY);
        $reset_end = new DateTime();
        $reset_end->modify(user::ACTIVATION_KEY_VALIDITY);
        $t->assert_true($test_name, $usr_sgn_key->activation_timeout > $reset_end);
        $test_name = '... but the reset key is not';
        $t->assert_false($test_name, $usr_load->activation_timeout > $reset_end);

        // only the signup system user may raise a new account to the reserved name and the confirmed email
        $usr_sgn = $t_usr->user_signup();
        $test_name = 'the user with the signup profile is the signup user';
        $t->assert_true($test_name, $usr_sgn->is_signup());
        $usr_nrm = $t_usr->user_sys_normal();
        $test_name = 'a normal user is not the signup user';
        $t->assert_false($test_name, $usr_nrm->is_signup());
        $test_name = 'the signup user may confirm the email of an account';
        $t->assert_true($test_name, $usr_sgn->can_set_profile($sys->typ_lst->usr_pro->id(user_profiles::EMAIL)));
        $test_name = '... but may not make it an admin';
        $t->assert_false($test_name, $usr_sgn->can_set_profile($sys->typ_lst->usr_pro->id(user_profiles::ADMIN)));

        $test_name = 'the signup reserves the name of a new account';
        $usr_new = $t_usr->user_signed_up(user_profiles::IP_ONLY);
        $usr_new->raise_signup_profile(user_profiles::NAME_ONLY, $usr_sgn, $msg);
        $t->assert($test_name, $usr_new->profile_id, $sys->typ_lst->usr_pro->id(user_profiles::NAME_ONLY));
        $msg->reset();
        $test_name = 'the activation link confirms the email';
        $usr_new->raise_signup_profile(user_profiles::EMAIL, $usr_sgn, $msg);
        $t->assert($test_name, $usr_new->profile_id, $sys->typ_lst->usr_pro->id(user_profiles::EMAIL));
        $msg->reset();
        $test_name = 'a second signup step never lowers the confirmed email';
        $usr_new->raise_signup_profile(user_profiles::NAME_ONLY, $usr_sgn, $msg);
        $t->assert($test_name, $usr_new->profile_id, $sys->typ_lst->usr_pro->id(user_profiles::EMAIL));
        $msg->reset();
        $test_name = 'the activation link of an admin keeps the admin profile';
        $usr_adm = $t_usr->user_sys_admin();
        $usr_adm->raise_signup_profile(user_profiles::EMAIL, $usr_sgn, $msg);
        $t->assert($test_name, $usr_adm->profile_id, $sys->typ_lst->usr_pro->id(user_profiles::ADMIN));
        $msg->reset();
        $test_name = 'a normal user cannot confirm the email of another account';
        $usr_new = $t_usr->user_signed_up(user_profiles::NAME_ONLY);
        $t->assert_false($test_name, $usr_new->raise_signup_profile(user_profiles::EMAIL, $usr_nrm, $msg));
        $test_name = '... which is reported';
        $t->assert_text_contains($test_name, $msg->text(), users::SYSTEM_TEST_NORMAL_NAME);
        $test_name = '... and keeps the reserved name';
        $t->assert($test_name, $usr_new->profile_id, $sys->typ_lst->usr_pro->id(user_profiles::NAME_ONLY));
        $msg->reset();
        // the activation saves the account as the account itself, so the save checks the profile with the signup user
        $test_name = 'the save of the activation by the account itself keeps the confirmed email';
        $usr_db = $t_usr->user_signed_up(user_profiles::NAME_ONLY);
        $usr_act = $t_usr->user_signed_up(user_profiles::NAME_ONLY);
        $usr_act->raise_signup_profile(user_profiles::EMAIL, $usr_sgn, $msg);
        $usr_act->enforce_critical_fields($usr_db, $usr_act, $msg);
        $t->assert($test_name, $usr_act->profile_id, $sys->typ_lst->usr_pro->id(user_profiles::EMAIL));
        $msg->reset();
        // negative: without the raise by the signup user e.g. an api request of the account itself
        $test_name = '... but the account itself cannot confirm its own email';
        $usr_self = $t_usr->user_signed_up(user_profiles::NAME_ONLY);
        $usr_self->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::EMAIL);
        $usr_self->enforce_critical_fields($usr_db, $usr_self, $msg);
        $t->assert($test_name, $usr_self->profile_id, $sys->typ_lst->usr_pro->id(user_profiles::NAME_ONLY));
        $msg->reset();


        $t->subheader($ts . 'diff message');

        // the diff message tells a human which fields differ e.g. to explain a rejected update
        $test_name = 'equal users have no diff message';
        $msg = $t_usr->sandbox_user()->diff_msg($t_usr->sandbox_user());
        $t->assert($test_name, $msg->all_message_text(), '');
        $test_name = 'the diff message names the changed field';
        $msg = $t_usr->sandbox_user()->diff_msg($t_usr->non_sandbox_user());
        $t->assert_text_contains($test_name, $msg->all_message_text(), user_db::FLD_USES_SANDBOX);
        $test_name = 'the diff message contains the email change';
        $usr_chg = $t_usr->sandbox_user();
        $usr_chg->email = users::TEST_USER_MAIL_UPDATED;
        $msg = $usr_chg->diff_msg($t_usr->sandbox_user());
        $t->assert_text_contains($test_name, $msg->all_message_text(), users::TEST_USER_MAIL_UPDATED);
        $test_name = 'a changed password is never part of the diff message';
        $usr_chg = $t_usr->sandbox_user();
        $usr_chg->set_password_hash(users::TEST_USER_PASSWORD_FIX_HASH);
        $msg = $usr_chg->diff_msg($t_usr->sandbox_user());
        $t->assert_false($test_name, str_contains(
            $msg->all_message_text(), users::TEST_USER_PASSWORD_FIX_HASH));


        $t->subheader($ts . 'debug id');

        // the debug id of a loaded user shows the database id
        $test_name = 'user with id';
        $usr = $t_usr->user_filled_loaded($t);
        $dsp = $usr->dsp_id();
        $id_txt = (string)users::TEST_USER_ID;
        $t->assert_text_contains($test_name, $dsp, $id_txt);

        // negative: a user that is not yet saved has no database id
        $test_name = 'user without id';
        $usr = $t_usr->user_filled($t);
        $dsp = $usr->dsp_id();
        $id_txt = (string)users::TEST_USER_ID;
        $t->assert_text_not_contains($test_name, $dsp, $id_txt);


        $t->subheader($ts . 'rights and fields');
        $this->right_tests($t);
        $this->profile_tests($t);
        $this->field_tests($t);

    }

    /**
     * a save without the profile or the code id keeps them, and only a privileged user may change them
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function critical_field_tests(test_cleanup $t): void
    {
        global $sys;

        $t_usr = new test_users($t);
        $normal_id = $sys->typ_lst->usr_pro->id(user_profiles::NORMAL);
        $admin_id = $sys->typ_lst->usr_pro->id(user_profiles::ADMIN);
        $db_usr = $t_usr->user_sys_admin();
        $db_usr->code_id = users::SYSTEM_ADMIN_CODE_ID;
        $edit_json = [json_fields::ID => users::SYSTEM_ADMIN_ID, json_fields::NAME => users::SYSTEM_ADMIN_NAME];
        $chg_json = $edit_json + [json_fields::PROFILE_ID => $normal_id];
        $msg = new user_message($t->usr_admin);

        // e.g. the user edit page sends neither the profile nor the code id
        $test_name = 'an edit without the profile keeps the profile';
        $upd_usr = new user();
        $upd_usr->api_mapper($edit_json, $msg);
        $upd_usr->enforce_critical_fields($db_usr, $t->usr_admin, $msg);
        $chg_lst = $upd_usr->db_fields_changed($db_usr, $msg);
        $t->assert_false($test_name, $chg_lst->has_name(user_db::FLD_PROFILE));
        $test_name = '... and the code id';
        $t->assert_false($test_name, $chg_lst->has_name(fields::FLD_CODE_ID));
        $test_name = '... without a message';
        $t->assert_true($test_name, $msg->is_ok());

        $test_name = 'an admin changes the profile';
        $upd_usr = new user();
        $upd_usr->api_mapper($chg_json, $msg);
        $upd_usr->enforce_critical_fields($db_usr, $t->usr_admin, $msg);
        $chg_lst = $upd_usr->db_fields_changed($db_usr, $msg);
        $t->assert_true($test_name, $chg_lst->has_name(user_db::FLD_PROFILE));
        // negative: a normal user cannot set the profile of another user
        $test_name = 'a normal user cannot change the profile';
        $usr_msg = new user_message($t->usr_normal);
        $upd_usr = new user();
        $upd_usr->api_mapper($chg_json, $usr_msg);
        $upd_usr->enforce_critical_fields($db_usr, $t->usr_normal, $usr_msg);
        $t->assert($test_name, $upd_usr->profile_id, $admin_id);
        $test_name = '... and is told';
        $t->assert_false($test_name, $usr_msg->is_ok());

        $test_name = 'a new user without profile gets the normal profile';
        $new_id = $upd_usr->enforce_profile_privilege(null, null, $t->usr_admin, $msg);
        $t->assert($test_name, $new_id, $normal_id);

        // the code id selects e.g. the local admin, so only a system user may change it
        // the system test user with its test profile, because the profile of usr1 depends on the test run
        $test_name = 'a system user changes the code id';
        $sys_test_usr = $t_usr->user_sys_test();
        $sys_msg = new user_message($sys_test_usr);
        $code_id = $db_usr->enforce_code_id_privilege(users::DEV_CODE_ID, users::SYSTEM_ADMIN_CODE_ID, $sys_test_usr, $sys_msg);
        $t->assert($test_name, $code_id, users::DEV_CODE_ID);
        $test_name = 'an admin cannot change the code id';
        $code_id = $db_usr->enforce_code_id_privilege(users::DEV_CODE_ID, users::SYSTEM_ADMIN_CODE_ID, $t->usr_admin, $msg);
        $t->assert($test_name, $code_id, users::SYSTEM_ADMIN_CODE_ID);
        $test_name = '... and is told';
        $t->assert_false($test_name, $msg->is_ok());
        $msg->reset();
        $test_name = 'a normal user cannot change the code id';
        $usr_msg = new user_message($t->usr_normal);
        $code_id = $db_usr->enforce_code_id_privilege(users::DEV_CODE_ID, users::SYSTEM_ADMIN_CODE_ID, $t->usr_normal, $usr_msg);
        $t->assert($test_name, $code_id, users::SYSTEM_ADMIN_CODE_ID);
        $usr_msg->reset();

        // the api mapper maps the code id faithfully for the check before the save ...
        $test_name = 'the api mapper maps the code id';
        $upd_usr = new user();
        $upd_usr->api_mapper([json_fields::CODE_ID => users::DEV_CODE_ID], $msg);
        $t->assert($test_name, $upd_usr->code_id, users::DEV_CODE_ID);
        // ... whereas the import mapper refuses it right away
        $imp_json = [json_fields::NAME => users::SYSTEM_TEST_NORMAL_NAME, json_fields::CODE_ID => users::DEV_CODE_ID];
        $test_name = 'a system user imports the code id';
        $imp_usr = new user();
        $imp_usr->import_mapper($imp_json, $sys_msg);
        $t->assert($test_name, $imp_usr->code_id, users::DEV_CODE_ID);
        // negative: the common json mapper does not set the code id before the check of the import mapper
        $test_name = 'a normal user does not import the code id';
        $imp_usr = new user();
        $imp_usr->import_mapper($imp_json, $usr_msg);
        $t->assert_null($test_name, $imp_usr->code_id);

        // e.g. the user edit page or a user import without the email, the type or the status
        $active_id = $sys->typ_lst->usr_sta->id(user_statuum::ACTIVE);
        $guest_id = $sys->typ_lst->usr_typ->id(user_types::GUEST);
        $db_usr->type_id = $guest_id;
        $db_usr->status_id = user_statuum::READ_ONLY_ID;
        $adm_msg = new user_message($t->usr_admin);
        $test_name = 'an edit without the email keeps the email';
        $upd_usr = new user();
        $upd_usr->api_mapper($edit_json, $adm_msg);
        $chg_lst = $upd_usr->db_fields_changed($db_usr, $adm_msg);
        $t->assert_false($test_name, $chg_lst->has_name(user_db::FLD_EMAIL));
        // the api edit without type and status is tested in "type and status preserved on save"
        $test_name = 'an import without the type and the status keeps the type';
        $imp_usr = new user();
        $imp_usr->import_mapper([json_fields::NAME => users::SYSTEM_ADMIN_NAME], $adm_msg);
        $chg_lst = $imp_usr->db_fields_changed($db_usr, $adm_msg);
        $t->assert_false($test_name, $chg_lst->has_name(user_db::FLD_TYPE_ID));
        $test_name = '... and the status e.g. read only that an admin has set';
        $t->assert_false($test_name, $chg_lst->has_name(user_db::FLD_STATUS));
        // negative: a given email or status is changed
        $test_name = 'an edit with another email changes the email';
        $upd_usr = new user();
        $upd_usr->api_mapper($edit_json + [json_fields::EMAIL => users::DEV_EMAIL], $adm_msg);
        $chg_lst = $upd_usr->db_fields_changed($db_usr, $adm_msg);
        $t->assert_true($test_name, $chg_lst->has_name(user_db::FLD_EMAIL));
        $test_name = 'an admin imports another status';
        $imp_usr = new user();
        $imp_usr->import_mapper([json_fields::NAME => users::SYSTEM_ADMIN_NAME, json_fields::STATUS => user_statuum::ACTIVE], $adm_msg);
        $chg_lst = $imp_usr->db_fields_changed($db_usr, $adm_msg);
        $t->assert_true($test_name, $chg_lst->has_name(user_db::FLD_STATUS));
        $adm_msg->reset();

        // a new user e.g. of an import without type and status gets the defaults
        $test_name = 'a new user without type gets the default type';
        $new_usr = new user();
        $new_usr->set_new_user_defaults();
        $t->assert($test_name, $new_usr->type_id, $guest_id);
        $test_name = '... and the default status';
        $t->assert($test_name, $new_usr->status_id, $active_id);
        // negative: a given status is kept
        $test_name = 'a new user with a status keeps the status';
        $new_usr = new user();
        $new_usr->status_id = user_statuum::READ_ONLY_ID;
        $new_usr->set_new_user_defaults();
        $t->assert($test_name, $new_usr->status_id, user_statuum::READ_ONLY_ID);

        // the direct import without the api (import_obj, user_list::save) checks the same right as the api
        $test_name = 'an admin may import a user';
        $imp_usr = $t_usr->user_sys_admin();
        $t->assert_true($test_name, $imp_usr->import_permitted($t->usr_admin, $adm_msg));
        $test_name = '... and the test user that imports the test data';
        $t->assert_true($test_name, $imp_usr->import_permitted($t_usr->user_sys_test(), $adm_msg));
        // negative: a normal user may not import another user
        $test_name = 'a normal user may not import a user';
        $nrm_msg = new user_message($t->usr_normal);
        $t->assert_false($test_name, $imp_usr->import_permitted($t->usr_normal, $nrm_msg));
        $test_name = '... and is told';
        $t->assert_text_contains($test_name, $nrm_msg->text(), users::SYSTEM_ADMIN_NAME);
        $test_name = 'an import without requesting user is refused';
        $t->assert_false($test_name, $imp_usr->import_permitted(null, $nrm_msg));
        $nrm_msg->reset();
    }

    /**
     * the rights of a user, which derive from the profile only (see docs/llm/coding.md "Users & code ids")
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function right_tests(test_cleanup $t): void
    {
        $t_usr = new test_users($t);

        // an admin imports e.g. the base data of a pod
        $test_name = 'an admin may import data';
        $result = $t->usr_admin->can_import();
        $t->assert_true($test_name, $result);

        // negative: a confirmed email gives no admin rights
        $test_name = 'a user with a confirmed email may not import data';
        $result = $t->usr_normal->can_import();
        $t->assert_false($test_name, $result);

        // a replaced code id can disconnect the program code from its database row, so only the system and test profile may
        $test_name = 'a system test user may overwrite a code id';
        $usr_tst = $t_usr->user_sys_test();
        $result = $usr_tst->can_overwrite_code_id();
        $t->assert_true($test_name, $result);

        // negative: a developer may set a missing code id but not replace an existing one
        $test_name = 'a developer may not overwrite a code id';
        $result = $t->usr_dev->can_overwrite_code_id();
        $t->assert_false($test_name, $result);

        // the message id is used for online corrections that are not critical, so also an admin may set it
        $test_name = 'an admin may set the message id of an object';
        $result = $t->usr_admin->can_set_ui_msg_id();
        $t->assert_true($test_name, $result);

        // negative: a user without admin, developer or system profile
        $test_name = 'a user with a confirmed email may not set the message id';
        $result = $t->usr_normal->can_set_ui_msg_id();
        $t->assert_false($test_name, $result);

        // an admin may add any user
        $test_name = 'an admin may add a user';
        $usr_new = $t_usr->user_add();
        $result = $usr_new->can_add($t->usr_admin);
        $t->assert_true($test_name, $result);

        // negative: a user without admin profile cannot add an admin
        $test_name = 'a user with a confirmed email cannot add an admin';
        $usr_adm = $t_usr->user_sys_admin();
        $result = $usr_adm->can_add($t->usr_normal);
        $t->assert_false($test_name, $result);

        // e.g. the admin of a development pod may delete a type without code id
        $test_name = 'an admin from the local host is a local admin';
        $usr_loc = $t_usr->user_sys_admin();
        $usr_loc->ip_addr = SYSTEM_ADMIN_IP_FALLBACK;
        $result = $usr_loc->is_admin_local();
        $t->assert_true($test_name, $result);

        // negative: the local host gives no admin rights, which once ended in a type error
        $test_name = 'a user without admin profile from the local host is no local admin';
        $usr_loc = $t_usr->user_sys_normal();
        $usr_loc->ip_addr = SYSTEM_ADMIN_IP_FALLBACK;
        $result = $usr_loc->is_admin_local();
        $t->assert_false($test_name, $result);
    }

    /**
     * the profile of a user, which a json without the profile leaves not specified (see critical_field_tests)
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function profile_tests(test_cleanup $t): void
    {
        global $sys;

        $t_usr = new test_users($t);
        $msg = new user_message($t->usr_admin);
        $nrm_msg = new user_message($t->usr_normal);
        // e.g. the json of the user edit page without the profile
        $usr_no_pro = $t_usr->without_profile();

        // the normal profile is the ip only profile of a user without login
        $test_name = 'a user without login has the normal profile';
        $usr_ip = $t_usr->user_ip_loaded();
        $result = $usr_ip->is_normal();
        $t->assert_true($test_name, $result);

        // negative: e.g. an admin has a login
        $test_name = 'an admin has not the normal profile';
        $result = $t->usr_admin->is_normal();
        $t->assert_false($test_name, $result);

        // the profile id selects the rights of the user
        $test_name = 'the profile id of an admin';
        $result = $t->usr_admin->profile_id();
        $t->assert_same($test_name, $result, user_profiles::ADMIN_ID);

        // negative: not specified, so that a save keeps the stored profile
        $test_name = 'no profile id of a user from a json without profile';
        $result = $usr_no_pro->profile_id();
        $t->assert_null($test_name, $result);

        // the code id of the profile e.g. to name the profile in a message
        $test_name = 'the profile code id of an admin';
        $result = $t->usr_admin->profile_code_id();
        $t->assert($test_name, $result, user_profiles::ADMIN);

        // negative: without profile id no profile is guessed
        $test_name = 'no profile code id of a user without profile';
        $result = $usr_no_pro->profile_code_id();
        $t->assert_same($test_name, $result, '');

        // the name with the profile e.g. to explain a missing privilege
        $test_name = 'name and profile of an admin';
        $expected = users::SYSTEM_ADMIN_NAME . ' ' . user_profiles::ADMIN;
        $result = $t->usr_admin->name_and_profile();
        $t->assert($test_name, $result, $expected);

        // negative: a user without profile is named without a profile
        $test_name = 'name without profile';
        $expected = users::TEST_USER_NAME . ' ';
        $result = $usr_no_pro->name_and_profile();
        $t->assert_same($test_name, $result, $expected);

        // an admin sets e.g. the confirmed email profile of an imported user
        $test_name = 'an admin sets the profile of a user';
        $pro_id = $sys->typ_lst->usr_pro->id(user_profiles::EMAIL);
        $usr_pro = $t_usr->user_add();
        $usr_pro->set_profile(user_profiles::EMAIL, $msg);
        $t->assert_same($test_name, $usr_pro->profile_id, $pro_id);
        $msg->reset();

        // negative: a user without admin profile cannot raise a user to admin
        $test_name = 'a user with a confirmed email cannot set the admin profile';
        $usr_pro = $t_usr->user_add();
        $usr_pro->set_profile(user_profiles::ADMIN, $nrm_msg);
        $t->assert_msg_false($test_name, $nrm_msg, users::TEST_USER_NAME);
        $test_name = '... and keeps the default profile';
        $t->assert_same($test_name, $usr_pro->profile_id, user_profiles::NORMAL_ID);

        // e.g. the virtual system user gets the system profile before the profiles are loaded
        $test_name = 'the system profile is set directly';
        $usr_pro = $t_usr->user_add();
        $usr_pro->set_profile_id(user_profiles::SYSTEM_ID);
        $result = $usr_pro->is_system();
        $t->assert_true($test_name, $result);

        // negative: the direct set replaces the system profile
        $test_name = 'the default profile set directly removes the system rights';
        $usr_pro = $t_usr->system_user();
        $usr_pro->set_profile_id(user_profiles::NORMAL_ID);
        $result = $usr_pro->is_system();
        $t->assert_false($test_name, $result);
    }

    /**
     * the single fields of a user that need no database
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function field_tests(test_cleanup $t): void
    {
        $t_usr = new test_users($t);
        $msg = new user_message($t->usr_admin);

        // a user loaded from the database has an id
        $test_name = 'a user with a database id is set';
        $usr_set = $t_usr->user_sys_test();
        $result = $usr_set->is_set();
        $t->assert_true($test_name, $result);

        // negative: e.g. a user known only by the ip of the request is not yet saved
        $test_name = 'a user without database id is not set';
        $usr_set = $t_usr->user_ip();
        $result = $usr_set->is_set();
        $t->assert_false($test_name, $result);

        // the public core fields of a user e.g. for the user page title
        $test_name = 'the core api array contains the name';
        $usr_core = $t_usr->user_filled($t);
        $vars = $usr_core->api_json_array_core([], $msg);
        $name = $vars[json_fields::NAME];
        $t->assert($test_name, $name, users::TEST_USER_NAME);
        $msg->reset();

        // negative: an ip user has no name, which is sent as an empty name
        $test_name = 'the core api array of an ip user has an empty name';
        $usr_core = $t_usr->user_ip();
        $vars = $usr_core->api_json_array_core([], $msg);
        $name = $vars[json_fields::NAME];
        $t->assert_same($test_name, $name, '');
        $msg->reset();

        // the last used term e.g. to preselect the term of the next page
        $test_name = 'the name of the last used term';
        $usr_trm = $t_usr->user_filled($t);
        $result = $usr_trm->term_name();
        $t->assert($test_name, $result, word_names::MATH);

        // negative: a user that has not used any term yet
        $test_name = 'no name of a last used term';
        $usr_trm = $t_usr->user_ip();
        $result = $usr_trm->term_name();
        $t->assert_null($test_name, $result);

        // the virtual user that stands for the standard of all users e.g. in the list of the active users
        $test_name = 'the virtual user for all users';
        $usr_all = $t_usr->user_sys_test();
        $usr_all->dummy_all();
        $result = $usr_all->name();
        $t->assert($test_name, $result, users::TEST_NAME);

        // negative: the virtual user has no database row
        $test_name = 'the virtual user for all users has no database id';
        $usr_all = $t_usr->user_sys_test();
        $usr_all->dummy_all();
        $result = $usr_all->id();
        $t->assert_same($test_name, $result, 0);

        // only the hash of the password is stored, which the login compares with the typed password
        $test_name = 'the hash of a set password matches the password';
        $usr_pw = $t_usr->user_add();
        $usr_pw->set_password(test_users::run_password(), $msg);
        $pw_ok = password_verify(test_users::run_password(), $usr_pw->get_password());
        $t->assert_true($test_name, $pw_ok);
        $msg->reset();

        // negative: a too short password is refused with the minimal length
        $test_name = 'a too short password is refused';
        $usr_pw = $t_usr->user_add();
        $usr_pw->set_password(self::PW_TOO_SHORT, $msg);
        $t->assert_msg_false($test_name, $msg, (string)user::PW_MIN_LEN);
        $test_name = '... and no hash is set';
        $pw_hash = $usr_pw->get_password();
        $t->assert_null($test_name, $pw_hash);
    }

    /*
     * assert testing function only used for the user object
     */

    /**
     * similar to assert_load_sql of the testing class but select one user based on the email
     * check the object load by name SQL statements for all allowed SQL database dialects
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_db $db_con does not need to be connected to a real database
     * @param object $usr_obj the user sandbox object e.g. a verb
     */
    /**
     * the api entry scripts switch to the requested data user only for a call of the own frontend with the pod secret,
     * because a loopback call without the secret may come e.g. from a proxy on the same host
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function data_user_flag_tests(test_cleanup $t): void
    {
        $loopback = 'server_guard::from_own_pod()';
        $frontend = 'server_guard::from_own_frontend()';
        $no_secret = [];
        $with_secret = [];
        foreach (glob(paths::API . '*' . DIRECTORY_SEPARATOR . 'index.php') as $file) {
            $code = file_get_contents($file);
            if (str_contains($code, $loopback)) {
                $no_secret[] = basename(dirname($file));
            }
            if (str_contains($code, $frontend)) {
                $with_secret[] = basename(dirname($file));
            }
        }
        $test_name = 'the api of e.g. the words switches the data user only for the own frontend';
        $t->assert_contains($test_name, $with_secret, ['word', 'json', 'user']);
        // negative: no api trusts a loopback call without the pod secret
        $test_name = '... and no api for a loopback call without the pod secret';
        $t->assert($test_name, $no_secret, []);
    }

    private function assert_sql_by_email(test_cleanup $t, sql_db $db_con, object $usr_obj): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $usr_obj->load_sql_by_email($db_con->sql_creator(), 'System test', $usr_obj::class);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $usr_obj->load_sql_by_email($db_con->sql_creator(), 'System test', $usr_obj::class);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * similar to assert_load_sql of the testing class but select one user based on the name or email
     * check the object load by name SQL statements for all allowed SQL database dialects
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_db $db_con does not need to be connected to a real database
     * @param object $usr_obj the user sandbox object e.g. a verb
     */
    private function assert_sql_by_name_or_email(test_cleanup $t, sql_db $db_con, object $usr_obj): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $usr_obj->load_sql_by_name_or_email($db_con->sql_creator(), 'System test name', 'System test email', $usr_obj::class);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $usr_obj->load_sql_by_name_or_email($db_con->sql_creator(), 'System test name', 'System test email', $usr_obj::class);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * similar to assert_load_sql of the testing class but select first user with the given ip address
     * check the object load by name SQL statements for all allowed SQL database dialects
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_db $db_con does not need to be connected to a real database
     * @param object $usr_obj the user sandbox object e.g. a verb
     */
    private function assert_sql_by_ip(test_cleanup $t, sql_db $db_con, object $usr_obj): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $usr_obj->load_sql_by_ip($db_con->sql_creator(), 'System test', $usr_obj::class);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $usr_obj->load_sql_by_ip($db_con->sql_creator(), 'System test', $usr_obj::class);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * similar to assert_load_sql of the testing class but select the first user with the given profile
     * check the object load by name SQL statements for all allowed SQL database dialects
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_db $db_con does not need to be connected to a real database
     * @param object $usr_obj the user sandbox object e.g. a verb
     */
    private function assert_sql_by_profile(test_cleanup $t, sql_db $db_con, object $usr_obj): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $usr_obj->load_sql_by_profile($db_con->sql_creator(), 1, $usr_obj::class);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $usr_obj->load_sql_by_profile($db_con->sql_creator(), 1, $usr_obj::class);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * check the SQL statements to count the changes by a user
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_db $db_con does not need to be connected to a real database
     * @param object $usr_obj the user sandbox object e.g. a verb
     */
    private function assert_sql_count_changes(test_cleanup $t, sql_db $db_con, object $usr_obj): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $usr_obj->load_sql_count_changes($db_con->sql_creator());
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $usr_obj->load_sql_count_changes($db_con->sql_creator());
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * check the SQL statements to count all sandbox rows one user has
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_db $db_con does not need to be connected to a real database
     * @param user_list $usr_lst the user list object that creates the query
     */
    private function assert_sql_count_user_rows(test_cleanup $t, sql_db $db_con, user_list $usr_lst): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $usr_lst->load_sql_count_user_rows($db_con->sql_creator(), users::SYSTEM_TEST_ID);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $usr_lst->load_sql_count_user_rows($db_con->sql_creator(), users::SYSTEM_TEST_ID);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

}