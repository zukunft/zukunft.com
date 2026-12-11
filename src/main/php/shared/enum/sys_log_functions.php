<?php

/*

    shared/enum/sys_log_functions.php - enum of system log functions used for unit testing
    -----------------------------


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

namespace Zukunft\ZukunftCom\main\php\shared\enum;

enum sys_log_functions: string
{

    // list of system log functions used for unit testing
    const string IMPORT_BASE_CONFIG = "import_base_config";
    const int IMPORT_BASE_CONFIG_ID = 3; // the row id of db_code_links/sys_log_functions.csv
    const string IMPORT_BASE_CONFIG_NAME = "Import system configuration";
    const string IMPORT_BASE_CONFIG_COM = "Import the default system and user configuration";
    const string IMPORT_POD_CONFIG = "import_pod_config";
    const int IMPORT_POD_CONFIG_ID = 4; // the row id of db_code_links/sys_log_functions.csv
    const string IMPORT_POD_CONFIG_NAME = "Import pod configuration";
    const string IMPORT_TEST_CONFIG = "import_test_config";
    const string IMPORT_TEST_CONFIG_NAME = "Import test configuration";
    const string IMPORT_SAMPLE_VIEW_DATA = "import_sample_view_data";
    const int IMPORT_SAMPLE_VIEW_DATA_ID = 9; // the row id of db_code_links/sys_log_functions.csv
    const string IMPORT_SAMPLE_VIEW_DATA_NAME = "Import sample view data";
    const string IMPORT_USE_CASE_DATA = "import_use_case_data";
    const int IMPORT_USE_CASE_DATA_ID = 10; // the row id of db_code_links/sys_log_functions.csv
    const string IMPORT_USE_CASE_DATA_NAME = "Import use case data";
    // a login with a wrong password or an unknown user, which the admin dashboard lists as failed logins;
    // the log writer selects the function by its name, so the name is the code id like 'cfg/application'
    const string USER_LOGIN_FAILED = "user_login_failed";
    // the log text of a failed login, whose description is the typed name; the frontend selects the failed logins
    // by this text, because its type cache has no function list (admin only, so not translated)
    const string LOGIN_FAILED_TEXT = "failed login";

    // only to test the write functions
    const string TEST_NAME = "System test function name";
    const string TEST_COM = "only to test the write functions";

}