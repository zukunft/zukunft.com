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

include_once paths::MODEL_SYSTEM . 'sys_log.php';
include_once paths::MODEL_SYSTEM . 'sys_log_function_list.php';
include_once paths::MODEL_SYSTEM . 'sys_log_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_ENUM . 'sys_log_functions.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function_list;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_functions;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class sys_log_read_tests
{

    // the number of the newest open log entries loaded; the entries of this run are the newest, so an entry left
    // open by a test of this run is always on the page, and a full page only cuts the counts of the report
    const int LOG_PAGE_SIZE = 100;
    // the functions of the entries of the db setup steps of import_file, newest first like the fixture
    // sys_log_list_setup
    const array SETUP_FUNCTION_IDS = [
        sys_log_functions::IMPORT_USE_CASE_DATA_ID,
        sys_log_functions::IMPORT_POD_CONFIG_ID,
        sys_log_functions::IMPORT_SAMPLE_VIEW_DATA_ID,
        sys_log_functions::IMPORT_BASE_CONFIG_ID
    ];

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
        // only the entries since the start of this run, because e.g. a page opened in German on the local pod
        // between two runs writes a warning for each name without translation, which is no leftover of a test
        $test_name = 'the tests of this run have left no open entry in the system log';
        $log_id_start = $t->log_id_start ?? 0;
        $fnc_txt = $this->log_functions($err_lst, $log_id_start, $msg);
        $t->assert($test_name, $fnc_txt, '', $t::TIMEOUT_LIMIT_DB);

        $t->subheader($ts . 'api');
        // by their function and without their id, because the open entries from before this run can push them off the
        // first page and their id depends on what the process has logged before the db setup (log_msg logs a text once)
        $setup_lst = $this->setup_entries($sys_usr, $log_id_start, $msg);
        $t->assert_api($setup_lst, 'sys_log_list_setup', [api_types::HEADER], true, true);

    }

    /**
     * name the functions that have written the open entries of this run with the text of the newest entry,
     * so that a failed check shows which test leaves its entries open and which problem they report
     *
     * @param sys_log_list $err_lst the newest open entries of the system log
     * @param int $log_id_start the newest open entry before this run (test_cleanup::set_log_start); 0 counts every entry
     * @param user_message $msg for the load of the names of the functions
     * @return string e.g. 'user_login_failed: 1 e.g. "login failed", ...' or empty if this run has left no open entry
     */
    private function log_functions(sys_log_list $err_lst, int $log_id_start, user_message $msg): string
    {
        global $db_con;
        // reloaded, because a function is added to the database by its first entry and not by the setup
        $log_fnc_lst = new sys_log_function_list();
        $log_fnc_lst->load($db_con, $msg);
        $cnt_by_fnc = [];
        $txt_by_fnc = [];
        foreach ($err_lst->lst() as $log) {
            if ($log->id() > $log_id_start) {
                $fnc_name = $log_fnc_lst->name($log->function_id);
                $cnt_by_fnc[$fnc_name] = ($cnt_by_fnc[$fnc_name] ?? 0) + 1;
                // the list is newest first, so the first text of a function is its newest
                $txt_by_fnc[$fnc_name] ??= $log->log_text;
            }
        }
        arsort($cnt_by_fnc);
        $fnc_txt_lst = [];
        foreach ($cnt_by_fnc as $fnc_name => $cnt) {
            $fnc_txt_lst[] = $fnc_name . ': ' . $cnt . ' e.g. "' . $txt_by_fnc[$fnc_name] . '"';
        }
        return implode(', ', $fnc_txt_lst);
    }

    /**
     * the first entry of each step of the db setup, searched one by one from the oldest entry on, so that the api
     * check depends neither on the number of newer open entries nor on the entries logged before the setup
     *
     * @param user $usr the user who wants to see the system log
     * @param int $log_id_last the newest open entry before this run, which is newer than the entries of the db setup
     * @param user_message $msg to collect the problems of the loads
     * @return sys_log_list the entries of the db setup newest first like a page of the system log
     */
    private function setup_entries(user $usr, int $log_id_last, user_message $msg): sys_log_list
    {
        $by_fnc = [];
        $log_id = 1;
        while (count($by_fnc) < count(self::SETUP_FUNCTION_IDS) and $log_id <= $log_id_last) {
            $slg = new sys_log();
            $slg->load_by_id($log_id, $msg);
            if ($this->is_first_setup_entry($slg, $by_fnc)) {
                $by_fnc[$slg->function_id] = $slg;
            }
            $log_id++;
        }
        $result = new sys_log_list();
        $result->set_user($usr);
        foreach (self::SETUP_FUNCTION_IDS as $fnc_id) {
            if (array_key_exists($fnc_id, $by_fnc)) {
                $result->add($by_fnc[$fnc_id]);
            }
        }
        return $result;
    }

    /**
     * @param sys_log $slg an entry of the system log without id and function if its row has been deleted
     * @param array $by_fnc the entries of the db setup found so far by their function id
     * @return bool true if the entry is the first one of a step of the db setup
     */
    private function is_first_setup_entry(sys_log $slg, array $by_fnc): bool
    {
        $fnc_id = (int)$slg->function_id;
        return (in_array($fnc_id, self::SETUP_FUNCTION_IDS) and !array_key_exists($fnc_id, $by_fnc));
    }

}

