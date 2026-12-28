<?php

/*

    test/php/unit_read/user.php - database unit testing of the user profile handling
    ---------------------------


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

namespace Zukunft\ZukunftCom\test\php\unit_read;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::SHARED_ENUM . 'user_profiles.php';

use Zukunft\ZukunftCom\main\php\cfg\user\user_profile_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_type_list;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class user_read_tests
{

    // a name that no user has, typed for a login that must fail
    const string UNKNOWN_USER_NAME = 'no such user 8f3a2b';

    function run(test_cleanup $t): void
    {

        global $db_con;
        $msg = new user_message();

        // init
        $t->name = 'unit read db->';

        // start the test section (ts)
        $ts = 'db read user ';
        $t->header($ts);

        $t->subheader($ts . 'load');

        $test_name = 'load user ' . users::SYSTEM_TEST_NAME . ' by name and id';
        $usr = new user();
        $usr->load_by_name(users::SYSTEM_TEST_NAME, $msg);
        $usr_by_id = new user();
        $usr_by_id->load_by_id($usr->id, $msg);
        $t->assert($test_name, $usr_by_id->name, users::SYSTEM_TEST_NAME);
        //$t->assert($test_name, $usr_by_id->email, users::SYSTEM_TEST_EMAIL);

        $test_name = 'load user ' . users::SYSTEM_TEST_NAME . ' by email';
        $usr = new user();
        $usr->load_by_email(users::SYSTEM_TEST_EMAIL, $msg);
        $usr_by_id = new user();
        $usr_by_id->load_by_id($usr->id, $msg);
        $t->assert($test_name, $usr_by_id->name, users::SYSTEM_TEST_NAME);

        // data_user returns the requested data user when an api caller (e.g. an admin) asks to
        // see another user's data via url_var::USER, and the session user when no id is requested
        $session = new user();
        $session->load_by_name(users::SYSTEM_TEST_NAME, $msg);
        $test_name = 'data_user loads the requested data user';
        $t->assert($test_name, $session->data_user(users::SYSTEM_ID, $msg)->id(), users::SYSTEM_ID);
        // negative: without a requested id the session user itself is used
        $test_name = 'data_user falls back to the session user';
        $t->assert($test_name, $session->data_user(0, $msg)->id(), $session->id());
        // negative: requesting the session user's own id keeps the fully loaded session user (no reload)
        $test_name = 'data_user keeps the session user when its own id is requested';
        $t->assert_true($test_name, $session->data_user($session->id(), $msg) === $session);

        // an api call of the own html frontend (server-to-server, session validated by the frontend)
        // is trusted to load the browsing user, so e.g. a description changed by the browsing user
        // is shown in the word and edit views; without the own pod flag the request stays blocked
        $unprivileged = new user();
        $unprivileged->load_by_name(users::SYSTEM_TEST_NORMAL_NAME, $msg);
        $test_name = 'a pod internal call loads the browsing user via the data user parameter';
        $t->assert($test_name, $unprivileged->data_user($session->id(), $msg, true)->id(), $session->id());
        $test_name = 'without the own pod flag an unprivileged session keeps its own user';
        $t->assert($test_name, $unprivileged->data_user($session->id(), $msg)->id(), $unprivileged->id());

        // TODO Prio 2 test type and view


        $t->subheader($ts . 'login does not leak which users exist');

        // an unknown-user login must fail with the same generic message as a wrong password (not a
        // "user not found"), so the login does not confirm which usernames or emails are registered
        $login_msg = new user_message();
        $unknown = new user();
        $test_name = 'login of an unknown user fails';
        $t->assert_false($test_name, $unknown->login(self::UNKNOWN_USER_NAME, 'irrelevant-pw', $login_msg));
        // the preceding login verifies the password hash, which is intentionally slow, so a semi page timeout is used
        $test_name = 'login of an unknown user does not reveal that the user is unknown';
        $t->assert_text_not_contains($test_name, $login_msg->all_message_text(), 'no user with the username', $t::TIMEOUT_LIMIT_PAGE_SEMI);
        $test_name = 'login of an unknown user returns the generic wrong-credentials message';
        $t->assert_text_contains($test_name, $login_msg->all_message_text(), msg_id::PASSWORD_WRONG->value);
        // the refused login has written a failed login to the system log, which sys_log_read_tests would report
        $t->cleanup_login_fail_log(self::UNKNOWN_USER_NAME);


        $t->subheader($ts . 'profile');

        $test_name = 'load the user_profiles';
        $lst = new user_profile_list();
        $result = $lst->load($db_con, $msg);
        $t->assert($test_name, $result, true);
        $test_name = 'load the user_types';
        $lst = new user_type_list();
        $result = $lst->load($db_con, $msg);
        $t->assert($test_name, $result, true);
        $test_name = 'load the user_statuum';
        $lst = new user_status_list();
        $result = $lst->load($db_con, $msg);
        $t->assert($test_name, $result, true);

        // ... and check if at least the most critical is loaded
        global $sys;
        $result = $sys->typ_lst->usr_pro->id(user_profiles::NORMAL);
        $t->assert('user profile check ' . user_profiles::NORMAL, $result, user_profiles::NORMAL_ID);
    }

}

