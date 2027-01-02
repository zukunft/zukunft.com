<?php

/*

    test/php/unit_write/sys_log_write_tests.php - write test for system log entries
    -------------------------------------------

    just the special test cases not covered by the horizontal write tests
  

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

namespace Zukunft\ZukunftCom\test\php\unit_write;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_SYSTEM . 'sys_log.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_ENUM . 'change_fields.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_functions;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\create\test_sys_log;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class sys_log_write_tests
{

    function run(test_cleanup $t): void
    {
        global $db_con;
        global $sys;

        // init
        $t_sys = new test_sys_log($t);
        $msg = new user_message($t->usr1);
        $t->name = 'system log db write->';

        // start the test section (ts)
        $ts = 'db write system log ';
        $t->header($ts);
        $t_sys->cleanup($ts);

        $t->subheader($ts . 'functions / program parts');
        $test_name = 'add function ' . sys_log_functions::TEST_NAME . ' via sql function';
        $sys_log = new sys_log_function('sys_log_write_tests', sys_log_functions::TEST_NAME);
        $t->assert_insert($test_name, $sys_log, $msg);
        $test_name = 'update description of function ' . sys_log_functions::TEST_NAME;
        $sys_log->description = sys_log_functions::TEST_COM;
        $t->assert_update($test_name, $sys_log, $msg, [sql_type::LOG]);

        // e.g. a pod whose cached types are older than the function
        $test_name = 'a function that is missing in the cached types is taken from the database and not added again';
        $slg = new sys_log();
        $slg->set_function_by_name(sys_log_functions::TEST_NAME, $msg);
        $t->assert($test_name, $slg->function_id, $sys_log->id(), $t::TIMEOUT_LIMIT_DB);


        // cleanup - fallback delete
        $t_sys->cleanup($ts);
        // the check above has added the removed function to the types
        $sys->typ_lst->sys_log_fnc->load($db_con, $msg);

        // test if there are any test leftovers in the database and report which
        $t->check_cleanup($msg, library::class_to_name(sandbox::class));

    }


}
