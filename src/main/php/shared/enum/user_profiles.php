<?php

/*

    shared/enum/user_profiles.php - a shared database based enum for the user profiles
    -----------------------------

    the user profile is used to define the coded functionality of a user similar to https://en.wikipedia.org/wiki/Wikipedia:User_groups#Table

    the user type is the basic thrust level of a user similar to https://en.wikipedia.org/wiki/Wikipedia:User_groups#Registered_user_accounts
    the official type is used for the external thrust level of a user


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

namespace Zukunft\ZukunftCom\main\php\shared\enum;

enum user_profiles: string
{

    // list of the user profiles that have a coded functionality
    // TODO Prio 2 add for all user profiles at least one unit test
    // TODO Prio 2 add the usefully cases from https://en.wikipedia.org/wiki/Wikipedia:User_groups#Table
    const string IP_ONLY = "ip";         // if only the ip of the request is known
    const string NORMAL = self::IP_ONLY; // the default profile for new users
    const int NORMAL_ID = 1;             // fixed id used as default for new users
    const int NORMAL_LEVEL = 1;          // fixed id used as default for new users
    const string NORMAL_NAME = 'ip only';
    const string NORMAL_COM = 'if only the ip of the request is known';
    const string NAME_ONLY = "name";     // the user has selected and reserved a unique username
    const string EMAIL = "email";        // the email of the account has been confirmed
    const string SIGNUP = "signup";      // for the system user that creates new users and confirms their email
    const string HUMAN = "human";        // it is confirmed that this user is a human
    const string SYS_LINK = "link";      // for technical accounts for external but trustworthy systems
    const string ADMIN = "admin";        // administrator that can add and change verbs and sees the code_id
    const string DEV = "dev";            // reserved for developers which are supposed to code the verb functionality
    const string TEST = "test";          // reserved for the system test user e.g. for internal unit and integration tests
    const string LOG = "log";            // reserved for the system log user
    const string SYSTEM = "system";      // reserved for the system user which is executing cleanup tasks
    const int SYSTEM_ID = 19;            // only used for the initial setup
    const int ADMIN_ID = 12;             // to select the database user before the types are loaded

    // the profiles whose pages show the standard data without user overwrites, so their urls carry no
    // user id (see web user::id_for_url): an ip user is not unique, so it must not use the user sandbox,
    // and the system users (incl. the system test and log user) see the standard data by default
    const array STANDARD_DATA = [
        self::IP_ONLY,
        self::SYSTEM,
        self::TEST,
        self::LOG,
    ];

    // the profiles that the signup system user may set: the reserved username at signup and the
    // confirmed email with the activation link (see user::can_set_profile)
    const array SIGNUP_CAN_SET = [
        self::NAME_ONLY,
        self::EMAIL,
    ];

    // the profiles of a new account in ascending order, because name and email have the same right
    // level; a user is only raised along these steps and never lowered (see user::raise_signup_profile)
    const array SIGNUP_STEPS = [
        self::IP_ONLY,
        self::NAME_ONLY,
        self::EMAIL,
    ];

    // the user profiles that are uniquely identified (beyond an ip or a chosen name)
    // and so are allowed to change e.g. the type of an object (see user::is_unique / can_set_type_id)
    const array CAN_CHANGE = [
        self::EMAIL,
        self::HUMAN,
        self::SYS_LINK,
        self::ADMIN,
        self::DEV,
        self::TEST,
        self::SYSTEM,
    ];

}