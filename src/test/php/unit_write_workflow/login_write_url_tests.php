<?php

/*

    test/php/unit_write_workflow/login_write_url_tests.php - check the real login from the static start page
    ------------------------------------------------------

    runs the login_start_page workflow of login_url_tests with do_it true, so the system test user
    really logs in and the redirect to the static start page is checked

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
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_ENUM . 'user_profiles.php';
include_once paths::SHARED . 'url_var.php';
include_once test_paths::CONST . 'workflows.php';
include_once test_paths::CREATE . 'test_users.php';
include_once test_paths::UNIT_WORKFLOW . 'login_url_tests.php';

use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\workflows;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\unit_workflow\login_url_tests;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class login_write_url_tests extends login_url_tests
{

    // the database id of the user who logs in
    private int $login_id = 0;

    function run(test_cleanup $t): void
    {

        // load the shared frontend run state and print the section header
        $this->init($t, 'login url write->', 'url write login ');

        // a user with the profile after a confirmed signup, because the page shows a user with the default ip only profile
        // as not logged in; removed first, because a previous run may have left it over
        $t->cleanup_test_user(users::TEST_SIGNUP_NAME);
        $usr = new user(users::TEST_SIGNUP_NAME, users::TEST_SIGNUP_EMAIL);
        $add_msg = new user_message($t->usr_system);
        $usr->raise_signup_profile(user_profiles::EMAIL, $t->usr_system, $add_msg);
        $usr->set_password(test_users::run_password(), $add_msg);
        $usr->save($add_msg);
        $this->login_id = $usr->id();
        $test_name = 'the user for the login is added';
        $t->assert_msg($test_name, $add_msg);
        $this->ensure_test_password($t, users::TEST_SIGNUP_NAME);

        // run the same workflow as login_url_tests but with do_it true
        // so the user really logs in and returns to the static start page
        $this->login_start_page_workflow(workflows::WF_LOGIN_START_PAGE_NBR, true);

        // without the page, because the workflow above checks the login view
        $test_name = 'the user can log in with the password';
        $t->assert_true($test_name, $this->can_log_in(users::TEST_SIGNUP_NAME, test_users::run_password()));
        $test_name = '... but not with a wrong password';
        $t->assert_false($test_name, $this->can_log_in(users::TEST_SIGNUP_NAME, strrev(test_users::run_password())));
        $test_name = '... and a system user not even with the right password';
        $this->ensure_test_password($t, users::SYSTEM_TEST_NAME);
        $t->assert_false($test_name, $this->can_log_in(users::SYSTEM_TEST_NAME, test_users::run_password()));

        $t->subheader($this->ts . 'cleanup');
        // each refused login has written a failed login to the system log, which would sum up over the test runs
        $t->cleanup_login_fail_log(users::TEST_SIGNUP_NAME);
        $t->cleanup_login_fail_log(users::SYSTEM_TEST_NAME);
        $t->cleanup_test_user(users::TEST_SIGNUP_NAME);

    }

    /**
     * show the fixed test id of the user, because the user gets another id in each run; only in the user field of the
     * links and the forms, because other fields of the page can have the same number e.g. the 20 rows of "dls=20"
     *
     * @param string $test_name the description and snapshot file path of the step
     * @param string $html the rendered html of the step
     * @param array $url_arr array of the url parameter
     */
    protected function assert_html(string $test_name, string $html, array $url_arr): void
    {
        $pattern = '/([?&;]' . url_var::USER . '=|name="' . url_var::USER . '" value=")' . $this->login_id . '\b/';
        $html = preg_replace($pattern, '${1}' . users::TEST_SIGNUP_ID, $html);
        parent::assert_html($test_name, $html, $url_arr);
    }

    /**
     * @param string $usr_name the name of the user as typed in the login view
     * @param string $pw the password as typed in the login view
     * @return bool true if the login accepts the user
     */
    private function can_log_in(string $usr_name, string $pw): bool
    {
        $result = new user()->login($usr_name, $pw, new user_message());
        // the bcrypt password check is intentionally slow, so it is not charged to the assert timing
        $this->t->reset_section_timer();
        return $result;
    }

}
