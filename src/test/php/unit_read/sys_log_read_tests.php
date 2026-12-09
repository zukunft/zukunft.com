<?php

/*

    test/php/unit_read/sys_log.php - database unit testing of the error log functions
    ------------------------------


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
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_SYSTEM . 'sys_log_function_list.php';
include_once paths::MODEL_SYSTEM . 'sys_log_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function_list;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class sys_log_read_tests
{

    // the number of log entries loaded for the api check: the entries of the db setup steps
    // (import_file) are the oldest rows and the list is loaded newest first, so the page
    // must hold them together with every error that the api tests before this test may log
    // (e.g. the end_api errors of the formula list and triple api); a page of 20 fitted
    // exactly and lost the oldest setup entry when the use case setup step was added
    const int LOG_PAGE_SIZE = 100;

    function run(test_cleanup $t): void
    {

        global $db_con;
        $msg = new user_message();

        // init
        $t->name = 'error log read db->';

        // start the test section (ts)
        $ts = 'db read error log ';
        $t->header($ts);

        $t->subheader($ts . 'load');

        // use the system test user for the database updates
        $sys_usr = new user;
        $sys_usr->load_by_name(users::SYSTEM_TEST_NAME, $msg);

        // check if loading the system errors technically works
        $err_lst = new sys_log_list();
        $err_lst->set_user($sys_usr);
        $err_lst->dsp_type = sys_log_list::DSP_ALL;
        $err_lst->page = 0;
        $err_lst->size = self::LOG_PAGE_SIZE;
        $result = $err_lst->load_all($msg);
        $t->assert('system errors', $result, true);
        // the entries of the db setup are the oldest, so they are on the page only if the page is not full
        $test_name = 'the open entries of the system log fit on one page with the entries of the db setup';
        $page_full = $err_lst->count() >= self::LOG_PAGE_SIZE;
        $t->assert_below($test_name, self::LOG_PAGE_SIZE, $err_lst->count(), $t::TIMEOUT_LIMIT_DB,
            $this->log_functions($err_lst, $page_full, $msg));

        $t->subheader($ts . 'api');
        $t->assert_api($err_lst, 'sys_log_list_setup', [api_types::HEADER], true);

    }

    /**
     * name the functions that have written the open entries of a full page of the system log,
     * so that a failed check shows which test leaves its entries open
     *
     * @param sys_log_list $err_lst the newest open entries of the system log
     * @param bool $page_full true if the page has no room for the oldest entries
     * @param user_message $msg for the load of the names of the functions
     * @return string e.g. "the open entries are from translation->log_missing: 87, ..." or an empty string
     */
    private function log_functions(sys_log_list $err_lst, bool $page_full, user_message $msg): string
    {
        global $db_con;
        $result = '';
        if ($page_full) {
            // reloaded, because a function is added to the database by its first entry and not by the setup
            $log_fnc_lst = new sys_log_function_list();
            $log_fnc_lst->load($db_con, $msg);
            $cnt_by_fnc = [];
            foreach ($err_lst->lst() as $log) {
                $fnc_name = $log_fnc_lst->name($log->function_id);
                $cnt_by_fnc[$fnc_name] = ($cnt_by_fnc[$fnc_name] ?? 0) + 1;
            }
            arsort($cnt_by_fnc);
            $fnc_txt_lst = [];
            foreach ($cnt_by_fnc as $fnc_name => $cnt) {
                $fnc_txt_lst[] = $fnc_name . ': ' . $cnt;
            }
            $result = 'the open entries are from ' . implode(', ', $fnc_txt_lst);
        }
        return $result;
    }

}

