<?php

/*

    test/create/test_users.php - create the users for creating the test object and for the user management
    --------------------------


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

namespace Zukunft\ZukunftCom\test\php\create;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once html_paths::USER . 'user.php';
include_once html_paths::USER . 'user_log_sum.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_log.php';
include_once paths::MODEL_USER . 'user_log_sum.php';
include_once paths::MODEL_USER . 'user_log_sum_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::SHARED_CONST . 'sources.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_ENUM . 'user_profiles.php';
include_once paths::SHARED_ENUM . 'user_types.php';
include_once paths::SHARED_ENUM . 'user_statuum.php';
include_once paths::SHARED_HELPER . 'Config.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'url_var.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log_sum;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log_sum_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\enum\user_types;
use Zukunft\ZukunftCom\main\php\shared\enum\user_statuum;
use Zukunft\ZukunftCom\main\php\shared\helper\Config as shared_config;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_log_sum as user_log_sum_ui;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use DateMalformedStringException;
use DateTime;

class test_users
{

    const int TV_USER_LOG_ID = 1; // the id of the user log session for unit tests
    const string TV_USER_LOG_START = '2023-01-03T20:59:59+0100'; // the start of the first request of the session
    const float TV_USER_LOG_SEC = 0.25; // the seconds of one request of the session
    const int TV_USER_LOG_MS = 250; // the same request time in milliseconds as written to the user log
    const int TV_USER_LOG_TOLERANCE_SEC = 60; // the max seconds between two times taken in the same test
    const string TV_USER_LOG_OLD_START = '2000-01-01T00:00:00+0100'; // a session older than any real session
    const string TV_USER_LOG_ARCHIVE_BEFORE = '2000-01-02T00:00:00+0100'; // to archive only the old test session
    const int TV_USER_LOG_REQUESTS = 1; // the number of requests of the test session, which has no data change

    /*
     * cleanup
     */

    /**
     * delete any remaining test words for a clean test start
     * @param string $ts the name of the test section e.g. word db read tests
     * @param test_cleanup $t the test object with some base test functions
     */
    function cleanup(string $ts, test_cleanup $t): void
    {
        $t->subheader($ts . 'cleanup');
        foreach (users::TEST_USERS as $usr_name) {
            $t->write_named_cleanup_user($usr_name, $t->usr_system);
        }
    }


    /*
     * unit
     */

    /**
     * @return user a user that has changed data, so the pages must be created from the user sandbox
     */
    function sandbox_user(): user
    {
        $usr = $this->user_ip_loaded();
        $usr->uses_sandbox = true;
        return $usr;
    }

    /**
     * @return user a user without any data changes, so the cached standard pages can be served
     */
    function non_sandbox_user(): user
    {
        $usr = $this->user_ip_loaded();
        $usr->uses_sandbox = false;
        return $usr;
    }

    /**
     * convert a user object to a database row array as the sql load functions return it
     * with only the fields that user->row_mapper always expects
     * used to test the mapping of single fields e.g. the sandbox usage flag
     *
     * @param user $usr the user object that should be converted
     * @return array the user database row e.g. for the row_mapper unit tests
     */
    function to_db_row(user $usr): array
    {
        return [
            user_db::FLD_ID => $usr->id(),
            user_db::FLD_NAME => $usr->name,
            user_db::FLD_IP_ADDR => $usr->ip_addr,
            user_db::FLD_EMAIL => $usr->email,
            user_db::FLD_USES_SANDBOX => (int)$usr->uses_sandbox
        ];
    }

    /**
     * @return user a user used for unit testing with has only the ip set
     */
    function user_ip(): user
    {
        $usr = new user();
        $usr->ip_addr = users::TEST_USER_IP;
        $usr->created = new DateTime(users::TEST_USER_LOGIN_TIME);
        return $usr;
    }

    /**
     * TODO Prio 1 fill up all used vars
     * a backend user object with all fields set
     * @param test_cleanup $t the test object with some base test functions
     * @return user used for unit testing with all vars set
     */
    function user_filled(test_cleanup $t): user
    {
        global $sys;

        $t_trm = new test_terms($t);
        $t_msk = new test_views($t);
        $t_src = new test_sources($t);

        $usr = new user();
        $usr->name = users::TEST_USER_NAME;
        $usr->ip_addr = users::TEST_USER_IP;
        $usr->email = users::TEST_USER_MAIL;

        $usr->set_password_hash(users::TEST_USER_PASSWORD_FIX_HASH);
        $usr->activation_key = users::TEST_USER_ACTIVATION_KEY;
        $timeout = new DateTime(users::TEST_USER_LOGIN_TIME);
        try {
            // TODO Prio 1 get timeout duration from the system config
            $timeout->modify('+1 day');
        } catch (DateMalformedStringException $e) {
            log_err('timeout setting failed due to ' . $e->getMessage());
        }
        $usr->activation_timeout = $timeout;
        $usr->db_now = new DateTime(users::TEST_USER_LOGIN_TIME);
        $usr->last_login = new DateTime(users::TEST_USER_LOGIN_TIME);
        $usr->last_logoff = new DateTime(users::TEST_USER_LOGOFF_TIME);

        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::NORMAL);
        $usr->code_id = users::TEST_USER_ACTIVATION_KEY;
        $usr->type_id = $sys->typ_lst->usr_typ->id(user_types::GUEST);
        $usr->right_level = user_profiles::NORMAL_LEVEL;
        $usr->status_id = $sys->typ_lst->usr_sta->id(user_statuum::ACTIVE);
        $usr->excluded = true;
        $usr->uses_sandbox = true;

        $usr->created = new DateTime(users::TEST_USER_LOGIN_TIME);
        $usr->description = users::TEST_USER_COM;
        $usr->first_name = users::TEST_USER_NAME;
        $usr->last_name = users::TEST_USER_LAST_NAME;

        $usr->trm = $t_trm->term();
        $usr->msk = $t_msk->view();
        $usr->src = $t_src->source_reserved();

        return $usr;
    }

    /**
     * the same user as user_filled but as it is loaded from the database, so with the id set
     * unlike user_filled the id is set, because a page that shows a user is requested by id
     * and an object without an id cannot show its name (see docs/llm/testing.md)
     *
     * @param test_cleanup $t the test object with some base test functions
     * @return user with all vars set including the database id
     */
    function user_filled_loaded(test_cleanup $t): user
    {
        $usr = $this->user_filled($t);
        $usr->id = users::TEST_USER_ID;
        return $usr;
    }

    /**
     * a user without login as it is loaded from the database, so with the id set
     * unlike user_ip the id is set, because the permission checks (e.g. sandbox->save)
     * use the requesting user of the message only if the user has an id
     *
     * @return user a user without login used e.g. to test the database change permissions
     */
    function user_ip_loaded(): user
    {
        global $sys;

        $usr = new user();
        $usr->id = users::TEST_USER_ID;
        $usr->name = users::TEST_USER_NAME;
        $usr->ip_addr = users::TEST_USER_IP;
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::IP_ONLY);
        // a user row loaded from the database always has the created time
        // and without it every db_fields_changed compare would report a created diff
        $usr->created = new DateTime(users::TEST_USER_LOGIN_TIME);
        return $usr;
    }

    /**
     * @return user the row of the anonymous user of an ip, which carries the ip as its name (see user::get)
     */
    function user_anonymous(): user
    {
        $usr = $this->user_ip_loaded();
        $usr->name = users::TEST_USER_IP;
        return $usr;
    }

    /**
     * @return user a user from e.g. the json of the user edit page without the profile (see user::api_mapper),
     *              whose profile is not specified, so that a save keeps the stored profile
     */
    function without_profile(): user
    {
        $usr = new user();
        $usr->name = users::TEST_USER_NAME;
        $usr->profile_id = null;
        return $usr;
    }

    /**
     * @return user a user that can be used for database write testing and that will be removed after testing
     */
    function user_add(): user
    {
        $usr = new user();
        $usr->ip_addr = users::TEST_USER_IP;
        $usr->name = users::TEST_USER_NAME;
        $usr->created = new DateTime(users::TEST_USER_LOGIN_TIME);
        return $usr;
    }

    /**
     * @return user a normal user used for unit testing with the test profile that e.g. allowes to set the code id
     */
    static function user_sys_test(): user
    {
        global $sys;

        $usr = new user();
        $usr->set(users::SYSTEM_TEST_ID, users::SYSTEM_TEST_NAME, users::SYSTEM_TEST_EMAIL);
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::TEST);
        // the code id like the seeded database row, because the frontend detects by the code id
        // that this user is a test user that should see the pages like a normal user
        // (see the user::is_system of the frontend)
        $usr->code_id = users::SYSTEM_TEST_CODE_ID;
        $usr->description = users::SYSTEM_TEST_COM;
        $usr->created = new DateTime(users::TEST_USER_LOGIN_TIME);
        return $usr;
    }

    /**
     * the frontend test user after a confirmed write with a source and a triple with a verb, so the
     * add forms preselect the source and the verb (see user::save_last_used)
     *
     * @return user_ui the frontend test user with the reserved source and the verb "is" as the last used ones
     */
    function user_last_used_ui(): user_ui
    {
        $usr = $this->user_sys_test();
        $usr->src = new source($usr);
        $usr->src->id = sources::SIB_ID;
        $usr->vrb = new verb(verbs::IS_ID);
        return new user_ui($usr->api_json());
    }

    /**
     * a logged-in user without admin rights as it is loaded from the database, so with the id set
     * unlike user_filled the id is set, because the frontend shows the user-specific parts of a page
     * (e.g. the 'my' tab of a word) only if the session user has an id
     *
     * @return user a normal user used for unit testing the pages of a logged-in user
     */
    function user_sys_normal(): user
    {
        global $sys;

        $usr = new user();
        $usr->set(users::SYSTEM_TEST_NORMAL_ID, users::SYSTEM_TEST_NORMAL_NAME, users::SYSTEM_TEST_NORMAL_EMAIL);
        // the email profile of the user in users.json, because user_profiles::NORMAL is the ip only profile of a
        // user without login, whose changes a pod may block (user::is_blocked)
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::EMAIL);
        return $usr;
    }

    /**
     * @return user a user used for unit testing with the admin profile
     */
    function user_sys_admin(): user
    {
        global $sys;

        $usr = new user();
        $usr->set(users::SYSTEM_ADMIN_ID, users::SYSTEM_ADMIN_NAME, users::SYSTEM_ADMIN_EMAIL);
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::ADMIN);
        return $usr;
    }

    /**
     * the id is not pinned, because the profile alone decides what the signup user may do
     * @return user the system user that creates new accounts and confirms their email
     */
    function user_signup(): user
    {
        global $sys;

        $usr = new user();
        $usr->set(0, users::SYSTEM_SIGNUP_NAME, users::SYSTEM_SIGNUP_EMAIL);
        $usr->code_id = users::SYSTEM_SIGNUP_CODE_ID;
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::SIGNUP);
        return $usr;
    }

    /**
     * random, so that nobody can log in as a test user that a stopped run has left on a prod pod
     * @return string the password of the test users, which is the same within one run
     */
    static function run_password(): string
    {
        static $pw = bin2hex(random_bytes(16));
        return $pw;
    }

    /**
     * @return array the fields that the signup form posts for the test user of the signup_confirm workflow
     */
    static function signup_url_array(): array
    {
        return [
            url_var::USERNAME => users::TEST_SIGNUP_NAME,
            url_var::EMAIL => users::TEST_SIGNUP_EMAIL,
            url_var::USER_PASSWORD => self::run_password(),
            url_var::USER_PASSWORD_RETYPE => self::run_password(),
        ];
    }

    /**
     * @return array the fields that the login form posts for the test user of the login_start_page workflow, which is no
     *               system user, because these never log in (see user::can_login)
     */
    static function login_url_array(): array
    {
        return [
            url_var::USERNAME_HUMAN => users::TEST_SIGNUP_NAME,
            url_var::USER_PASSWORD_HUMAN => self::run_password(),
        ];
    }

    /**
     * the fields of the activation link of the signup mail (see frontend::activation_url)
     * @param int $usr_id the id of the signed up user
     * @return array the url fields with the known test key, which the test sets instead of the mailed key
     */
    static function activation_url_array(int $usr_id): array
    {
        return [
            url_var::USER_TO_EDIT => $usr_id,
            url_var::POST_KEY => users::TEST_USER_ACTIVATION_KEY,
        ];
    }

    /**
     * @param string $code_id the profile of the account e.g. user_profiles::NAME_ONLY after the signup
     * @return user a new account that has not yet confirmed its email
     */
    function user_signed_up(string $code_id): user
    {
        global $sys;

        $usr = $this->user_add();
        $usr->profile_id = $sys->typ_lst->usr_pro->id($code_id);
        return $usr;
    }

    function user_dev(user_message $msg): user
    {
        $usr = new user();
        $usr->set(users::DEV_ID, users::DEV_NAME, users::DEV_EMAIL);
        $usr->set_profile(user_profiles::DEV, $msg);
        return $usr;
    }

    /**
     * @return user the system user for the database updates
     */
    function system_user(): user
    {
        $sys_usr = new user;
        $sys_usr->id = users::SYSTEM_ID;
        $sys_usr->name = users::SYSTEM_NAME;
        $sys_usr->code_id = users::SYSTEM_CODE_ID;
        $sys_usr->dec_point = shared_config::DEFAULT_DEC_POINT;
        $sys_usr->thousand_sep = shared_config::DEFAULT_THOUSAND_SEP;
        $sys_usr->percent_decimals = shared_config::DEFAULT_PERCENT_DECIMALS;
        $sys_usr->profile_id = user_profiles::SYSTEM_ID;
        return $sys_usr;
    }


    /*
     * user log
     */

    /**
     * @return user_log the session of the test user after its first request, as the insert writes it
     */
    function user_log(): user_log
    {
        $usr_log = new user_log();
        $start = (float)strtotime(self::TV_USER_LOG_START);
        $end = $start + self::TV_USER_LOG_SEC;
        $usr_log->count_request(users::SYSTEM_TEST_ID, $start, $end, false);
        return $usr_log;
    }

    /**
     * @return user_log the session of the test user after its first request, as loaded from the database
     */
    function user_log_open(): user_log
    {
        $usr_log = $this->user_log();
        $usr_log->id = self::TV_USER_LOG_ID;
        return $usr_log;
    }

    /**
     * @return user_log_sum the summed sessions of the test user as the dashboard query returns them
     */
    function log_sum(): user_log_sum
    {
        $sum = new user_log_sum();
        $sum->row_mapper([
            user_db::FLD_ID => users::SYSTEM_TEST_ID,
            user_db::FLD_NAME => users::SYSTEM_TEST_NAME,
            user_log::FLD_REQUESTS => self::TV_USER_LOG_REQUESTS,
            user_log::FLD_REQUEST_TIME => self::TV_USER_LOG_MS,
        ]);
        return $sum;
    }

    /**
     * @return user_log_sum_ui the summed sessions of the test user as the frontend receives them
     */
    function log_sum_ui(): user_log_sum_ui
    {
        $sum_ui = new user_log_sum_ui();
        $sum_ui->api_mapper($this->log_sum()->api_json_array());
        return $sum_ui;
    }

    /**
     * @return user_log_sum_list the summed sessions of only the test user
     */
    function log_sum_list(): user_log_sum_list
    {
        $lst = $this->log_sum_list_empty();
        $lst->add($this->log_sum());
        return $lst;
    }

    /**
     * @return user_log_sum_list without any summed sessions as the dashboard query returns it for an idle pod
     */
    function log_sum_list_empty(): user_log_sum_list
    {
        return new user_log_sum_list();
    }

}