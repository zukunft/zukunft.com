<?php

/*

    test/php/unit_read/sql_db.php - unit testing of the SQL abstraction layer functions with the current database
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

    Copyright (c) 1995-2022 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\unit_read;

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class sql_db_read_tests
{

    function run(test_cleanup $t): void
    {

        global $db_con;
        global $sys;

        // init
        $msg = new user_message();
        $t->name = 'sql read db->';

        // start the test section (ts)
        $ts = 'db read SQL abstraction layer ';
        $t->header($ts);

        $t->subheader($ts . 'upgrade');

        $result = $db_con->has_column('user_values', 'user_value', $msg);
        $t->assert('change_column_name', $result, false);

        $result = $db_con->has_column('user_values', 'numeric_value', $msg);
        $t->assert('change_column_name', $result, true);

        $result = $db_con->change_column_name(
            'user_values', 'user_value', 'numeric_value', $msg
        );
        $t->assert('change_column_name', $result, '');

        $test_name = 'csv check for the change log ';
        $this->assert_table_field_preload($test_name, $t, $db_con, $msg);

        // the positive case of the unit test "read without connection": with a connection the count is read
        $t->subheader($ts . 'read');
        $test_name = 'a count with database connection has a number';
        // a failed count is null, so it shows as 0 in the failed test instead of a type error
        $cnt = $db_con->count(formula::class, $msg) ?? 0;
        $t->assert_greater($test_name, 0, $cnt);
        // a query of a call with status lines waits for its rows without blocking and names its step to the listener
        // (sql_db::pg_execute_with_status), so that a slow read sends its status line; the listener of the test log
        // is set again after the reads
        $test_name = 'a count of a call with status lines has the same number as a blocking count';
        $listener = $sys->times->on_switch;
        $sys->times->on_switch = null;
        $cnt_blocking = $db_con->count(formula::class, $msg) ?? 0;
        $named = [];
        $sys->times->on_switch = function (string $step) use (&$named): void {
            $named[] = $step;
        };
        $cnt_status = $db_con->count(formula::class, $msg) ?? 0;
        $sys->times->on_switch = $listener;
        $t->assert($test_name, $cnt_status, $cnt_blocking);
        $test_name = '... and names the read to the listener';
        $t->assert_contains($test_name, $named, system_time_type::DB_READ);
        // negative: the creation of the sql takes microseconds and names no step
        $test_name = '... but not the creation of its sql';
        $t->assert_contains_not($test_name, $named, system_time_type::SQL_CREATE);
        // e.g. the values of a phrase list are read by one union, whose parts are created after its name
        $test_name = 'the status line of a read names the sql that runs';
        $t_phr = new test_phrases($t);
        $qp = new value_list($t->usr1)->load_sql_by_phr_lst($db_con->sql_creator(), $t_phr->phrase_list_math_const_db());
        $created = $sys->times->sql_name;
        $db_con->get($qp, $msg);
        $t->assert($test_name, $sys->times->sql_name, $qp->name);
        // negative: the last created select is only a part of the union
        $test_name = '... and not the last select that has been created';
        $t->assert_not($test_name, $created, $qp->name);

    }

    private function assert_table_field_preload(
        string       $test_name,
        test_cleanup $t,
        sql_db       $db_con,
        user_message $msg
    ): void
    {
        global $sys;

        $tbl_msg = new user_message();
        $fld_msg = new user_message();
        $next_tbl_id = $sys->typ_lst->cng_tbl->count() + 1;
        $next_fld_id = $sys->typ_lst->cng_fld->count() + 1;
        // a helper field of the workflow is never logged, so it has no change field (see user_db::FLD_NAMES_HELPER)
        $usr_tbl = new library()->class_to_table(user::class);

        // a missing table or field is reported by the asserts below and not written to the system log
        $tbl_lst = $db_con->get_tables($msg);
        foreach ($tbl_lst as $tbl) {
            if (!$this->table_no_change_log($tbl)) {
                $tbl_id = $sys->typ_lst->cng_tbl->id($tbl, false);
                if ($tbl_id == -1) {
                    $tbl_msg->add_message_text($next_tbl_id . ",'" . $tbl . "',,'" . $tbl . "'");
                    $next_tbl_id++;
                } else {
                    $fld_lst = $db_con->get_fields($tbl, $msg);
                    foreach ($fld_lst as $fld) {
                        $fld_id = $sys->typ_lst->cng_fld->id($tbl_id . $fld, false);
                        $is_helper = ($tbl == $usr_tbl and in_array($fld, user_db::FLD_NAMES_HELPER));
                        if ($fld_id == -1 and !$is_helper) {
                            $fld_msg->add_message_text($next_fld_id . "," . $fld . "," . $tbl_id . ",,");
                            $next_fld_id++;
                        } else {
                            log_debug('found field ' . $tbl_id . $tbl);
                        }
                    }
                }
            }
        }
        // the change log preload reads the csv definitions, so a file timeout is used to avoid a false timeout
        $t->assert($test_name . 'tables', $tbl_msg->all_message_text(), '', $t::TIMEOUT_LIMIT_FILE);
        $t->assert($test_name . 'fields', $fld_msg->all_message_text(), '', $t::TIMEOUT_LIMIT_FILE);
    }

    private function table_no_change_log(string $tbl_name): bool
    {
        $result = false;
        $lib = new library();
        foreach (def::CLASSES_NO_CHANGE_LOG as $class) {
            if ($tbl_name == $class) {
                $result = true;
            } else {
                $no_log_name = $lib->class_to_table($class);
                if ($tbl_name == $no_log_name) {
                    $result = true;
                } else {
                    if (str_ends_with($class, '*')) {
                        if (str_starts_with($tbl_name, rtrim($class, "*"))) {
                            $result = true;
                        }
                    }
                }
            }

        }
        return $result;
    }
}

