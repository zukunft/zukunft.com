<?php

/*

    shared/const/users.php - users used by the system
    ----------------------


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

    Copyright (c) 1995-2025 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\shared\const;

class users
{

    // users used by the system
    // *_NAME the fixed name of system users
    // *_COM is the tooltip/description of the link to the external reference
    // *_IP the internet protocol address of one user for system testing
    // *_TYPE is the code_id of the user group
    // *_ID the fixed database due to the initial setup

    // system users

    // the fixed system user
    // the system user that should only be used for internal processes and to log system tasks
    const int SYSTEM_ID = 1;
    const string SYSTEM_NAME = 'zukunft.com system';
    const string SYSTEM_COM = 'the internal zukunft.com system user that should never log in and is mainly used for the initial setup';
    const string SYSTEM_CODE_ID = 'system'; // unique id to select the user
    const string SYSTEM_EMAIL = 'system@zukunft.com';

    // the visitor without login for the requests of the pod itself (see user::get), which no other user can use as a name
    const string LOCALHOST_NAME = 'localhost';
    const string LOCALHOST_CODE_ID = 'localhost'; // unique id to select the user

    // the system admin user that should only be used in a break-glass event to recover other admin users
    const int SYSTEM_ADMIN_ID = 2;
    const string SYSTEM_ADMIN_NAME = 'zukunft.com local admin';
    const string SYSTEM_ADMIN_COM = 'the fallback zukunft.com admin user that should only be used in a break-glass event to recover other admin users';
    const string SYSTEM_ADMIN_CODE_ID = 'admin';
    const string SYSTEM_ADMIN_EMAIL = 'admin@zukunft.com';
    const string SYSTEM_ADMIN_IP = SYSTEM_ADMIN_IP;

    // the user that performs the system tests
    const int SYSTEM_TEST_ID = 3;
    const string SYSTEM_TEST_NAME = 'zukunft.com system test';
    const string SYSTEM_TEST_EMAIL = 'test@zukunft.com';
    const string SYSTEM_TEST_CODE_ID = 'test';
    const string SYSTEM_TEST_COM = 'the internal zukunft.com user used for integration tests that should never be shown to the user but is used to check if integration test data is completely removed after the tests';

    // the user that acts as a partner for the system tests
    // so that multi-user behaviour can be tested
    const int SYSTEM_TEST_PARTNER_ID = 4;
    const string SYSTEM_TEST_PARTNER_NAME = 'zukunft.com system test partner'; // to test that the user sandbox is working e.g. that changes of the main test user has no impact of another user simulated by this test user
    const string SYSTEM_TEST_PARTNER_CODE_ID = 'test_partner';
    const string SYSTEM_TEST_PARTNER_EMAIL = 'test.partner@zukunft.com';

    // an admin user to test the allow of functions only allowed for administrators
    const int SYSTEM_TEST_ADMIN_ID = 5;
    const string SYSTEM_TEST_ADMIN_NAME = 'zukunft.com system test admin';
    const string SYSTEM_TEST_ADMIN_CODE_ID = 'admin';
    const string SYSTEM_TEST_ADMIN_EMAIL = 'test.admin@zukunft.com';

    // a normal user to test the deny of functions only allowed for administrators
    // and as a fallback owner
    const int SYSTEM_TEST_NORMAL_ID = 6;
    const string SYSTEM_TEST_NORMAL_NAME = 'zukunft.com system test no admin';
    const string SYSTEM_TEST_NORMAL_CODE_ID = 'test_normal';
    const string SYSTEM_TEST_NORMAL_EMAIL = 'support.normal@zukunft.com';

    // an internal zukunft.com user to automatically create normal users
    const string SYSTEM_SIGNUP_CODE_ID = 'signup';
    const string SYSTEM_SIGNUP_NAME = 'zukunft.com system user creator';
    const string SYSTEM_SIGNUP_EMAIL = 'signup@zukunft.com';

    // an internal zukunft.com user to automatically create normal users
    const int DEV_ID = 7;
    const string DEV_NAME = 'zukunft.com developer';
    const string DEV_COM = 'a virtual internal zukunft.com system user for unit testing that is allowed to set the code id on import';
    const string DEV_CODE_ID = 'developer'; // unique id to select the user
    const string DEV_EMAIL = 'developer@zukunft.com';

    // to get the internal user used for logging
    const int SYSTEM_LOG_ID = 8;
    const string SYSTEM_LOG_NAME = 'zukunft.com system log';
    const string SYSTEM_LOG_CODE_ID = 'log';

    // system testing
    const string TEST_NAME = 'standard user view for all users';
    const string TEST_IP = '66.249.64.95'; // used to check the blocking of an IP address

    // a test user for db write tests
    // the id of a user without login is created by the pod on the first request,
    // so this id is only used for the in memory unit tests e.g. of the change permissions
    const int TEST_USER_ID = 9;
    const string TEST_USER_NAME = 'zukunft.com system write test user';
    const string TEST_USER_NAME_UPDATED = 'zukunft.com system write test user changed';
    const string TEST_USER_LAST_NAME = 'zukunft.com system write test user last name';
    const string TEST_USER_COM = 'test description if it can be added to the user via import';
    const string TEST_USER_MAIL = 'test@zukunft.com';
    const string TEST_USER_MAIL_UPDATED = 'test.updated@zukunft.com';
    // invalid address used to test creating a new user
    const string TEST_USER_IP = '258.257.256.255';
    const string TEST_USER_PASSWORD = 'password123';
    const string TEST_USER_PASSWORD_FIX_HASH = '$2y$12$ptUFPCd9OihCWBlz4.3daOcLAVDFp8tnbRHVJg42915QeTHnAZiQy'; // a fixed sample password hash just for testing
    const string TEST_USER_ACTIVATION_KEY = '376913';
    CONST string TEST_USER_LOGIN_TIME = '2026-02-2T17:59:59+0100'; // fixed test login time
    CONST string TEST_USER_LOGOFF_TIME = '2026-02-2T18:59:59+0100'; // fixed test logoff time

    // the user that the signup_confirm workflow test signs up; the name starts with the test row name
    // part, so the change log of the deleted test user is removed by the test cleanup too
    const string TEST_SIGNUP_NAME = 'System Test Signup User';
    const string TEST_SIGNUP_EMAIL = 'system.test.signup@zukunft.com';
    // the fixed id that replaces the volatile database id of the signed up user in the snapshots
    const int TEST_SIGNUP_ID = 99;
    // the user of the import permission test (security finding 3); the name starts with the test row name part
    const string TEST_IMPORT_NAME = 'System Test Import User';

    // list of predefined usernames used for the system and for testing that are expected to be never used or changed
    const array RESERVED_NAMES = array(
        self::SYSTEM_NAME,
        self::SYSTEM_ADMIN_NAME,
        self::LOCALHOST_NAME,
        self::TEST_NAME,
        self::TEST_USER_NAME,
        self::TEST_USER_NAME_UPDATED,
        self::TEST_SIGNUP_NAME,
    );

    // array of usernames that used for db read testing and that should not be renamed
    const array FIXED_NAMES = array(
        self::SYSTEM_NAME
    );

    // list of user that is used for system testing that should be removed are the system test has been completed
    // and where no real user is allowed to use the username
    const array TEST_USERS = array(
        self::TEST_USER_NAME,
        self::TEST_USER_NAME_UPDATED,
        self::TEST_SIGNUP_NAME,
        self::TEST_IMPORT_NAME,
    );

    // the names of the anonymous users that the test calls to localhost create on a pod without the user localhost,
    // because an anonymous user carries the request ip as its name (see user::get), so the cleanup removes them
    const array TEST_GUEST_NAMES = ['::1', '127.0.0.1'];

    // list of usernames that are only used for system testing and that does not create log entries
    const array TEST_NO_LOG = [
        self::TEST_USER_NAME,
        self::TEST_USER_NAME_UPDATED,
    ];


    // the start of the names of the system users, which never log in by the login view (see user::can_login)
    const string SYSTEM_NAME_PREFIX = 'zukunft.com';

    /**
     * @param string $name the username as typed by a visitor or as saved in the database
     * @return bool true if the name is reserved for a system user, also in another case e.g. "Zukunft.com system"
     */
    static function is_system_name(string $name): bool
    {
        $name = strtolower(trim($name));
        return (str_starts_with($name, self::SYSTEM_NAME_PREFIX) or $name === self::LOCALHOST_NAME);
    }

    // standard email header for system-generated mails sent from the admin address
    static function mail_header(): string
    {
        return 'From: ' . self::SYSTEM_ADMIN_EMAIL . "\r\n"
            . 'Reply-To: ' . self::SYSTEM_ADMIN_EMAIL . "\r\n"
            . 'X-Mailer: PHP/' . phpversion();
    }


    // change right levels to prevent access level gaining
    const int RIGHT_LEVEL_USER = 10;
    const int RIGHT_LEVEL_ADMIN = 60;
    const int RIGHT_LEVEL_DEVELOPER = 80;
    const int RIGHT_LEVEL_SYSTEM_TEST = 90;
    const int RIGHT_LEVEL_SYSTEM = 99;

}
