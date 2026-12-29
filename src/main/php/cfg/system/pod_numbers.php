<?php

/*

    model/system/pod_numbers.php - the numbers of the pod that the admin should know
    ----------------------------

    $pod_num is the suggested var name

    used for the daily status report and the mail at critical events;
    the limits are the ones of the admin dashboard, and a number that has reached its limit is a finding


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

namespace Zukunft\ZukunftCom\main\php\cfg\system;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_SYSTEM . 'job.php';
include_once paths::MODEL_SYSTEM . 'job_db.php';
include_once paths::MODEL_SYSTEM . 'sys_log.php';
include_once paths::MODEL_SYSTEM . 'sys_log_db.php';
include_once paths::MODEL_SYSTEM . 'sys_log_function.php';
include_once paths::MODEL_SYSTEM . 'sys_log_level.php';
include_once paths::MODEL_SYSTEM . 'sys_log_status.php';
include_once paths::MODEL_SYSTEM . 'system_time.php';
include_once paths::MODEL_SYSTEM . 'system_time_slow_list.php';
include_once paths::MODEL_SYSTEM . 'system_time_type_list.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_log.php';
include_once paths::MODEL_USER . 'user_log_sum_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'sys_log_functions.php';
include_once paths::SHARED_ENUM . 'sys_log_levels.php';
include_once paths::SHARED_ENUM . 'sys_log_statuum.php';
include_once paths::SHARED_TYPES . 'job_statuum.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log_sum_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_functions;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;

class pod_numbers
{

    /*
     * const
     */

    // the selections of the numbers of the database, which also name the prepared statements
    const string REPORT = 'report';
    const string CRITICAL = 'critical';
    const array DB_NUMBERS = [
        self::REPORT => [
            msg_id::STATUS_NEW_ERRORS,
            msg_id::STATUS_OPEN_ERRORS,
            msg_id::STATUS_FAILED_JOBS,
            msg_id::STATUS_DELAYED_JOBS,
            msg_id::STATUS_WAITING_JOBS,
            msg_id::STATUS_CRITICAL_USERS,
            msg_id::STATUS_SLOW_REQUESTS,
            msg_id::ADMIN_TITLE_LOGIN_FAILS,
            msg_id::ADMIN_HEAD_REQUESTS,
            msg_id::ADMIN_HEAD_UPDATES,
            msg_id::STATUS_DATABASE_SIZE,
        ],
        self::CRITICAL => [
            msg_id::STATUS_FATAL_ERRORS,
            msg_id::STATUS_CRITICAL_USERS,
            msg_id::ADMIN_TITLE_LOGIN_FAILS,
        ],
    ];

    // the config.yaml names of the limits
    const array LOGIN_NAMES = [words::MAX, words::LOGIN, words::WARNING, words::EMAIL, words::POD];
    const array STORAGE_NAMES = [words::WARNING, words::STORAGE, words::USAGE, words::HARDWARE, words::POD];
    const array MEMORY_NAMES = [words::WARNING, words::MEMORY, words::USAGE, words::HARDWARE, words::POD];
    const array JOB_DELAY_NAMES = [triples::MAX_DELAY, words::JOB];
    // the config.yaml names and the fallback of the dashboard thresholds by the field of the user log
    const array USER_THRESHOLDS = [
        user_log::FLD_REQUESTS => [
            [words::REQUESTS, ...user_log_sum_list::THRESHOLD_NAMES],
            def_shared::FALLBACK_USER_LOG_MAX_REQUESTS
        ],
        user_log::FLD_UPDATED => [
            [words::UPDATES, ...user_log_sum_list::THRESHOLD_NAMES],
            def_shared::FALLBACK_USER_LOG_MAX_UPDATES
        ],
        user_log::FLD_REQUEST_TIME => [
            [words::MILLISECOND, words::REQUEST, ...user_log_sum_list::THRESHOLD_NAMES],
            def_shared::FALLBACK_USER_LOG_MAX_REQUEST_MS
        ],
        user_log::FLD_UPDATE_TIME => [
            [words::MILLISECOND, words::UPDATE, ...user_log_sum_list::THRESHOLD_NAMES],
            def_shared::FALLBACK_USER_LOG_MAX_UPDATE_MS
        ],
    ];

    const int BYTES_PER_MB = 1048576;
    // the file of linux with one "name:   number kB" per line and the names of the used lines
    const string MEMORY_FILE = '/proc/meminfo';
    const string MEMORY_TOTAL = 'MemTotal';
    const string MEMORY_FREE = 'MemAvailable';


    /*
     * object vars
     */

    // the text id, the number and the limit of each number by the text id
    private array $lst = [];


    /*
     * construct
     */

    /**
     * @param int $since the unix time of the start of the period of e.g. the new errors
     * @param int $now the unix time of the end of the period
     */
    function __construct(
        public readonly int  $since,
        private readonly int $now
    )
    {
    }


    /*
     * set and get
     */

    /**
     * add a number with its limit of the config
     * @param msg_id $id the text of the number e.g. msg_id::STATUS_NEW_ERRORS
     * @param float $number the exact number, which is rounded only for the text
     */
    function add(msg_id $id, float $number): void
    {
        $this->add_with_limit($id, $number, self::limit($id));
    }

    /**
     * @param msg_id $id the text of the number
     * @param float $number the exact number, which is rounded only for the text
     * @param float $limit the number is a finding from this value on, zero if the number is only shown
     */
    function add_with_limit(msg_id $id, float $number, float $limit): void
    {
        $this->lst[$id->value] = [$id, $number, $limit];
    }

    /**
     * @return array the text ids of the numbers that have reached their limit
     */
    function findings(): array
    {
        return $this->ids(true);
    }

    /**
     * @param bool $findings true for the numbers that have reached their limit, false for the others
     * @return array the text ids of the numbers in the order in which they have been added
     */
    private function ids(bool $findings): array
    {
        $result = [];
        foreach ($this->lst as [$id, $number, $limit]) {
            $is_finding = ($limit > 0 and $number >= $limit);
            if ($is_finding === $findings) {
                $result[] = $id;
            }
        }
        return $result;
    }

    /**
     * @param msg_id $id the text of the number
     * @return float the number is a finding from this value on, zero if the number is only shown
     */
    static function limit(msg_id $id): float
    {
        return match ($id) {
            msg_id::ADMIN_TITLE_LOGIN_FAILS => self::setting(self::LOGIN_NAMES, def::FALLBACK_WARNING_LOGINS),
            msg_id::STATUS_DISK_USED => self::setting(self::STORAGE_NAMES, def::FALLBACK_USAGE_WARNING),
            msg_id::STATUS_MEMORY_USED => self::setting(self::MEMORY_NAMES, def::FALLBACK_USAGE_WARNING),
            msg_id::STATUS_WAITING_JOBS,
            msg_id::ADMIN_HEAD_REQUESTS,
            msg_id::ADMIN_HEAD_UPDATES,
            msg_id::STATUS_DATABASE_SIZE => 0,
            default => 1
        };
    }

    /**
     * the fallback is not given to the config, which would log a warning per missing setting and minute on a pod
     * with a database that has been created before the setting
     * @param array $names the names of a setting of config.yaml
     * @param int $fallback the value if the setting is missing or zero
     * @return float the value of the setting e.g. 80 for the text "80%"
     */
    static function setting(array $names, int $fallback): float
    {
        global $cfg;
        $val = (float)($cfg?->get_by($names) ?? 0);
        return ($val > 0) ? $val : (float)$fallback;
    }


    /*
     * load
     */

    /**
     * add the numbers of the database
     * @param string $selection the numbers to read e.g. self::REPORT
     * @param user_message $msg to report a failed database read
     * @return bool true if the numbers have been read
     */
    function load(string $selection, user_message $msg): bool
    {
        global $db_con;
        $api_type_id = 0;
        if (in_array(msg_id::STATUS_SLOW_REQUESTS, self::DB_NUMBERS[$selection], true)) {
            $typ_lst = new system_time_type_list();
            $typ_lst->load($db_con, $msg);
            $api_type_id = $typ_lst->id(system_time_type::API_REQUEST);
        }
        $qp = $this->load_sql($db_con->sql_creator(), $selection, $api_type_id);
        $db_row = $db_con->get1($qp, $msg, 'numbers of the pod');
        // false means that the query itself has failed, which the db layer has already reported
        $result = is_array($db_row);
        if ($result) {
            foreach (self::DB_NUMBERS[$selection] as $id) {
                $number = (float)$db_row[$id->value];
                if ($id === msg_id::STATUS_DATABASE_SIZE) {
                    $number = $number / self::BYTES_PER_MB;
                }
                $this->add($id, $number);
            }
        }
        return $result;
    }

    /**
     * create the sql statement to read all numbers of a selection at once
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $selection the numbers to read e.g. self::REPORT
     * @param int $api_type_id the id of the api request area, because the steps of a request are not counted
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $selection, int $api_type_id): sql_par
    {
        $qp = new sql_par(self::class);
        $qp->name .= $selection;
        $sc->set_name($qp->name);
        $sql_lst = [];
        foreach (self::DB_NUMBERS[$selection] as $id) {
            $sql_lst[] = '(' . $this->sql_number($sc, $id, $api_type_id) . ') ' . sql::AS . ' ' . $id->value;
        }
        $sql = sql::SELECT . ' ' . implode(', ', $sql_lst);
        $qp->sql = $sc->prepare_sql($sql, $qp->name, $sc->get_par_types());
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * @param sql_creator $sc with the target db_type set, which collects the parameters in the order of the sql text
     * @param msg_id $id the text of the number
     * @param int $api_type_id the id of the api request area
     * @return string the sql to read one number
     */
    private function sql_number(sql_creator $sc, msg_id $id, int $api_type_id): string
    {
        global $sys;
        $result = match ($id) {
            msg_id::STATUS_NEW_ERRORS => $this->sql_count(sys_log::class, [
                $this->sql_since($sc, sys_log_db::FLD_TIME),
                $this->sql_compare($sc, sys_log_level::FLD_ID, sys_log_levels::ERROR_ID, sql_par_type::INT_HIGHER)
            ]),
            msg_id::STATUS_FATAL_ERRORS => $this->sql_count(sys_log::class, [
                $this->sql_since($sc, sys_log_db::FLD_TIME),
                $this->sql_compare($sc, sys_log_level::FLD_ID, sys_log_levels::FATAL_ID, sql_par_type::INT_HIGHER)
            ]),
            msg_id::STATUS_OPEN_ERRORS => $this->sql_count(sys_log::class, [
                $this->sql_compare($sc, sys_log_level::FLD_ID, sys_log_levels::ERROR_ID, sql_par_type::INT_HIGHER),
                $this->sql_compare($sc, sys_log_status::FLD_ID, sys_log_statuum::CLOSED_ID, sql_par_type::INT_NOT)
            ]),
            msg_id::ADMIN_TITLE_LOGIN_FAILS => $this->sql_count(sys_log::class, [
                $this->sql_since($sc, sys_log_db::FLD_TIME),
                $this->sql_compare($sc, sys_log_function::FLD_ID,
                    $sys->typ_lst->sys_log_fnc->id(sys_log_functions::USER_LOGIN_FAILED), sql_par_type::INT)
            ]),
            msg_id::STATUS_FAILED_JOBS => $this->sql_count(job::class, [
                $this->sql_since($sc, job_db::FLD_TIME_END),
                $this->sql_compare($sc, job_db::FLD_STATUS,
                    $sys->typ_lst->job_sta->id(job_statuum::STATUS_FAILED), sql_par_type::INT)
            ]),
            msg_id::STATUS_DELAYED_JOBS => $this->sql_count(job::class, [
                job_db::FLD_TIME_END . ' ' . sql::IS_NULL,
                $this->sql_compare($sc, job_db::FLD_TIME_REQUEST, self::db_time($this->now
                    - (int)self::setting(self::JOB_DELAY_NAMES, def_shared::FALLBACK_JOB_MAX_DELAY)),
                    sql_par_type::TIME_LOWER)
            ]),
            msg_id::STATUS_WAITING_JOBS => $this->sql_count(job::class, [
                job_db::FLD_TIME_END . ' ' . sql::IS_NULL
            ]),
            msg_id::STATUS_SLOW_REQUESTS => $this->sql_count(system_time::class, [
                $this->sql_compare($sc, system_time::FLD_GROUP, $api_type_id, sql_par_type::INT),
                $this->sql_since($sc, system_time::FLD_TIME_START),
                $this->sql_compare($sc, system_time::FLD_MILLISECONDS, (int)self::setting(
                    system_time_slow_list::WARNING_PATH, def_shared::FALLBACK_RESPONSE_TIME_WARNING),
                    sql_par_type::INT_HIGHER)
            ]),
            msg_id::ADMIN_HEAD_REQUESTS => $this->sql_user_log_sum($sc, user_log::FLD_REQUESTS),
            msg_id::ADMIN_HEAD_UPDATES => $this->sql_user_log_sum($sc, user_log::FLD_UPDATED),
            msg_id::STATUS_CRITICAL_USERS => $this->sql_critical_users($sc),
            msg_id::STATUS_DATABASE_SIZE => $this->sql_database_size($sc),
            default => 'NULL',
        };
        if ($result == 'NULL') {
            log_err('Unsupported pod number id ' . $id->name);
        }
        return $result;
    }

    /**
     * @param string $class the class of the table e.g. sys_log::class
     * @param array $conditions the sql of the conditions that a row must match
     * @return string the sql to count the rows
     */
    private function sql_count(string $class, array $conditions): string
    {
        return sql::SELECT . ' ' . sql::FUNCTION_COUNT . '(*) ' . sql::FROM . ' '
            . new library()->class_to_table($class)
            . ' ' . sql::WHERE . ' ' . implode(' ' . sql::AND . ' ', $conditions);
    }

    /**
     * @param sql_creator $sc with the target db_type set
     * @param string $fld the field of the user log to sum e.g. user_log::FLD_REQUESTS
     * @return string the sql to sum the field of the sessions that have ended within the period
     */
    private function sql_user_log_sum(sql_creator $sc, string $fld): string
    {
        return sql::SELECT . ' ' . sql::FUNCTION_SUM . '(' . $fld . ') ' . sql::FROM . ' '
            . new library()->class_to_table(user_log::class)
            . ' ' . sql::WHERE . ' ' . $this->sql_since($sc, user_log::FLD_SESSION_END);
    }

    /**
     * @param sql_creator $sc with the target db_type set
     * @return string the sql to count the users that have reached a threshold in the period of the dashboard
     */
    private function sql_critical_users(sql_creator $sc): string
    {
        $days = (int)self::setting(user_log_sum_list::DAYS_NAMES, def::FALLBACK_USER_LOG_DASHBOARD_DAYS);
        $since = user_log_sum_list::since($this->now, $days)->format(sql_db::DATE_FORMAT);
        $sql = sql::SELECT . ' ' . sql::FUNCTION_COUNT . '(*) ' . sql::FROM . ' (';
        $sql .= sql::SELECT . ' ' . user_db::FLD_ID . ' ' . sql::FROM . ' ';
        $sql .= new library()->class_to_table(user_log::class) . ' ' . sql::WHERE . ' ';
        $sql .= $this->sql_compare($sc, user_log::FLD_SESSION_END, $since, sql_par_type::TIME_HIGHER);
        $thresholds = [];
        foreach (self::USER_THRESHOLDS as $fld => [$names, $fallback]) {
            $sum = sql::FUNCTION_SUM . '(' . $fld . ')';
            $limit = (int)self::setting($names, $fallback);
            $thresholds[] = $this->sql_compare($sc, $sum, $limit, sql_par_type::INT_HIGHER);
        }
        $sql .= ' ' . sql::GROUP_BY . ' ' . user_db::FLD_ID;
        $sql .= ' ' . sql::HAVING . ' ' . implode(' ' . sql::OR . ' ', $thresholds);
        return $sql . ') ' . sql::AS . ' ' . sql_db::LNK_TBL;
    }

    /**
     * @param sql_creator $sc with the target db_type set
     * @return string the sql to get the size of the database in bytes
     */
    private function sql_database_size(sql_creator $sc): string
    {
        return match ($sc->db_type()) {
            sql_db::MYSQL => sql::DATABASE_SIZE_MYSQL,
            default => sql::DATABASE_SIZE
        };
    }

    /**
     * @param sql_creator $sc with the target db_type set
     * @param string $fld the name of a time field
     * @return string the sql condition that the time is within the period
     */
    private function sql_since(sql_creator $sc, string $fld): string
    {
        return $this->sql_compare($sc, $fld, self::db_time($this->since), sql_par_type::TIME_HIGHER);
    }

    /**
     * @param sql_creator $sc with the target db_type set, to which the value is added as a parameter
     * @param string $fld the name or the sum of a field
     * @param int|string $value the value that the field is compared with
     * @param sql_par_type $spt the type of the compare e.g. sql_par_type::INT_HIGHER for the value or more
     * @return string the sql condition e.g. "milliseconds >= $3"
     */
    private function sql_compare(sql_creator $sc, string $fld, int|string $value, sql_par_type $spt): string
    {
        $operator = match ($spt) {
            sql_par_type::INT => '=',
            sql_par_type::INT_NOT => '<>',
            sql_par_type::TIME_LOWER => '<',
            default => '>='
        };
        $result = $fld . ' ' . $operator . ' ' . $sc->par_name();
        $sc->add_where_par($fld, $value, $spt);
        return $result;
    }

    /**
     * @param int $time a unix time
     * @return string the time as it is written by the program to the database
     */
    private static function db_time(int $time): string
    {
        return date(sql_db::DATE_FORMAT, $time);
    }

    /**
     * add the used disk space and the used memory of the server in percent
     */
    function load_server(): void
    {
        $this->add_used(msg_id::STATUS_DISK_USED,
            (float)disk_total_space(ROOT_PATH),
            (float)disk_free_space(ROOT_PATH));
        if (is_readable(self::MEMORY_FILE)) {
            $txt = (string)file_get_contents(self::MEMORY_FILE);
            $this->add_used(msg_id::STATUS_MEMORY_USED,
                self::memory($txt, self::MEMORY_TOTAL),
                self::memory($txt, self::MEMORY_FREE));
        }
    }

    /**
     * @param msg_id $id the text of the number
     * @param float $total the complete size, zero if it is not known, so that nothing is added
     * @param float $free the part of the size that is not used
     */
    function add_used(msg_id $id, float $total, float $free): void
    {
        if ($total > 0) {
            $this->add($id, ($total - $free) * 100 / $total);
        }
    }

    /**
     * public, because it reads a text of the system, so it is unit tested
     * @param string $txt the content of the MEMORY_FILE
     * @param string $name the name of the line e.g. self::MEMORY_TOTAL
     * @return float the number of the line or zero if the line is missing
     */
    static function memory(string $txt, string $name): float
    {
        $result = 0;
        if (preg_match('/^' . $name . ':\s+(\d+)/m', $txt, $parts) === 1) {
            $result = (float)$parts[1];
        }
        return $result;
    }


    /*
     * display
     */

    /**
     * @param bool $findings true for the numbers that have reached their limit, false for the others
     * @return string one line per number with the limit if it is more than one
     */
    function text(bool $findings): string
    {
        global $mtr;
        $lib = new library();
        $result = '';
        foreach ($this->ids($findings) as $id) {
            [, $number, $limit] = $this->lst[$id->value];
            $txt_id = msg_id::STATUS_MAIL_NUMBER;
            if ($limit > 1) {
                $txt_id = msg_id::STATUS_MAIL_LIMIT;
            }
            $vars = [
                msg_id::VAR_NAME => $mtr->txt($id),
                msg_id::VAR_VALUE => round($number, 1),
                msg_id::VAR_VALUE_CHK => round($limit, 1)
            ];
            $result .= $lib->msg_var_text([[$txt_id, $vars]], $mtr) . PHP_EOL;
        }
        return $result;
    }

    /**
     * @return string the names of the findings or the text that nothing is critical
     */
    function summary(): string
    {
        global $mtr;
        $names = array_map(fn(msg_id $id) => $mtr->txt($id), $this->findings());
        if ($names == []) {
            $names = [$mtr->txt(msg_id::ADMIN_NO_CRITICAL)];
        }
        return implode(def_shared::FALLBACK_ENTRY_SEPARATOR, $names);
    }

}
