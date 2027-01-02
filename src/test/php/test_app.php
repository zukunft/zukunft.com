<?php

/*

    model/application.php - the main application object to start and stop the $app
    ---------------------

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

    Copyright (c) 1995-2018 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'db_check.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_LOG . 'change_log.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::SERVICE . 'config.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_HELPER . 'Translator.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\db\db_check;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\language_codes;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\test\php\create\test_const;

class test_app
{

    // the start names of the only scripts that run on a live test or prod pod, because they write no test row: the
    // setup of an empty database, the check of the installed pod and the unit tests
    const string DB_RESET = 'db reset';
    const string INSTALLATION_TESTS = 'installation tests';
    const string UNIT_TESTS = 'unit tests';
    const array LIVE_SCRIPTS = [self::DB_RESET, self::INSTALLATION_TESTS, self::UNIT_TESTS];
    // the start names of the scripts that the initial install runs once: test.php with its groups and the full load,
    // which is not for prod, because its sample data stays in the database
    const string ALL_TESTS = 'unit and integration testing';
    const string FULL_LOAD = 'unit and integration testing with full data load';
    const array INITIAL_SCRIPTS = [
        ENV_UA => [self::ALL_TESTS, self::FULL_LOAD],
        ENV_PROD => [self::ALL_TESTS]
    ];
    // the id of the install, which script/install.sh and the ansible role set only for their own processes
    const string INSTALL_ID_ENV = 'INITIAL_TESTS_ID';
    // the exit code of a script that has been refused, so that the caller e.g. the install counts an error
    const int EXIT_REFUSED = 1;

    /**
     * public, because it decides if test rows are written to a live pod, so it is unit tested
     * @param string $code_name the start name of the test script e.g. self::DB_RESET
     * @param string $env the environment of the .env or of the database e.g. ENV_PROD
     * @param string $install_id the id of the running install or empty if the script is started by hand
     * @return bool false if the script might write test rows to the user data of a test or prod pod
     */
    static function is_allowed(string $code_name, string $env, string $install_id = ''): bool
    {
        $is_initial = in_array($code_name, self::INITIAL_SCRIPTS[$env] ?? [], true);
        return ($env == ENV_DEV
            or in_array($code_name, self::LIVE_SCRIPTS, true)
            or ($is_initial and $install_id != ''));
    }

    /**
     * allow the tests that write test rows only for the first install that asks for it: its id is saved in the database
     * before the first test, so that also a stopped run is never repeated on a pod that may have user data;
     * public, because it protects the user data, so it is tested
     *
     * @param string $install_id the id of the running install
     * @param sql_db $db_con the open connection to the database of the pod
     * @param user_message $msg with the system user, to report why the id cannot be read or saved
     * @return bool true if the initial tests of the pod belong to this install
     */
    static function claim_initial_tests(string $install_id, sql_db $db_con, user_message $msg): bool
    {
        $cfg = new config();
        $db_id = (string)$cfg->get_db(config::INITIAL_TESTS, $db_con, $msg);
        if ($db_id == '' and $install_id != '' and $msg->is_ok()) {
            $cfg->set(config::INITIAL_TESTS, $install_id, $db_con, $msg);
            // read again, because no test may start without the saved id
            $db_id = (string)$cfg->get_db(config::INITIAL_TESTS, $db_con, $msg);
        }
        return ($install_id != '' and $db_id == $install_id and $msg->is_ok());
    }

    /**
     * end the script before its first write if it must not run in the environment
     * @param string $code_name the start name of the test script
     * @param string $env the environment of the .env or of the database
     * @param string $install_id the id of the running install or empty if the script is started by hand
     * @return void
     */
    private function stop_if_refused(string $code_name, string $env, string $install_id): void
    {
        if (!self::is_allowed($code_name, $env, $install_id)) {
            // without the name the admin would not see that the setting is missing
            $pod = $env == '' ? 'pod without ' . ENVIRONMENT . ' setting' : 'live ' . $env . ' pod';
            echo 'The script "' . $code_name . '" writes test data, so it never runs on a ' . $pod . ', but only'
                . ' on a dev pod or, if it is part of the initial install, once by script/install.sh.' . "\n";
            exit(self::EXIT_REFUSED);
        }
    }

    /**
     * end the script after a refused reset, so that no test runs on the old database and the install counts an error
     * @param user_message $msg with the reason from db_check::check_reset
     * @return never
     */
    static function stop_refused_reset(user_message $msg): never
    {
        echo 'ERROR ' . $msg->all_message_text() . "\n";
        exit(self::EXIT_REFUSED);
    }

    /**
     * start a test run, but on a live test or prod pod only the scripts that write no test row
     * return null if the db connection fails or the db is not compatible
     * TODO Prio 2 create a separate class for starting the backend and frontend
     *
     * @param string $code_name the place that is displayed to the user e.g. add a word
     * @param user_message $msg to collect the messages of the start
     * @param bool $echo_env if true, log the environment
     * @return sql_db the open database connection
     */
    function start(
        string $code_name,
        user_message $msg,
        bool   $echo_env = false
    ): sql_db
    {
        global $sys;

        $install_id = (string)getenv(self::INSTALL_ID_ENV);
        $this->stop_if_refused($code_name, (string)getenv(ENVIRONMENT), $install_id);

        $sys->script = $code_name;
        $sys->times->switch(system_time_type::INIT);

        // TODO Prio 2 check if cookies are actually needed
        // resume session (based on cookies)
        session_start();
        // use a fixed token so the anti-csrf hidden field that every crud form now emits stays
        // deterministic across runs and the html snapshots remain stable
        if (empty($_SESSION[url_var::SESSION_TOKEN])) {
            $_SESSION[url_var::SESSION_TOKEN] = test_const::DUMMY_SESSION_TOKEN;
        }

        /*
        require __DIR__ . '/vendor/autoload.php';
        // Looking for .env at the root directory
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();
        */

        // check if environment is loaded
        $env = getenv(ENVIRONMENT);
        if (!$env) {
            log_warning('no environment found using fallback values');
        } else {
            log_info('environment ' . getenv(ENVIRONMENT));
        }

        $sys->pod_name = $code_name;

        $sys->errors = 0;
        $sys->error_texts = [];
        // a test run writes each internal error where it happens also on a prod pod
        $sys->echo_errors = true;

        log_debug($code_name . ': session_start');

        // log environment
        if ($echo_env) {
            $lib = new library();
            echo $lib->env_to_log() . "\n";
            phpinfo(INFO_GENERAL);
        }

        $result = $this->open_db($code_name, $msg);
        // also if the .env names another environment than the setup of the database e.g. a wrong ENV of a prod pod
        if ($result->is_open() and !in_array($code_name, self::LIVE_SCRIPTS, true)) {
            $sys_msg = new user_message(user::system()); // merged below: the system user adds a missing config row
            $db_env = (string)new config()->get_db(config::ENVIRONMENT, $result, $sys_msg, 'get database environment');
            $this->stop_if_refused($code_name, $db_env, $install_id);
            // after a failed read the environment of the database is only assumed
            $is_dev = ($env == ENV_DEV and $db_env == ENV_DEV and $sys_msg->is_ok());
            if (!$is_dev and !self::claim_initial_tests($install_id, $result, $sys_msg)) {
                echo 'ERROR The script "' . $code_name . '" writes test data and the initial tests of this pod belong to'
                    . ' another install, so it is not started again. ' . $sys_msg->all_message_text() . "\n";
                exit(self::EXIT_REFUSED);
            }
            $msg->merge($sys_msg);
        }
        return $result;
    }

    /**
     * TODO Prio 1 add the $msg parameter to return messages to the user
     * open the database connection and load the base cache
     * @param string $code_name the place that is displayed to the user e.g. add a word
     * @return sql_db the open database connection
     */
    function open_db(string $code_name, user_message $msg): sql_db
    {

        global $sys;       // the system time control including the preloaded types and system configuration that change rarely and is not user-specific and for easy check how many times the code writes
        global $db_con;    // the database connection
        global $cac;       // the backend cache of user-specific data_object
        global $cfg;       // the user configuration values
        global $mtr;       // the translation object

        // link to database
        $sys->times->switch(system_time_type::DB_OPEN);
        $db_con = new sql_db;
        $db_con->db_type = SQL_DB_TYPE;
        $sc = new sql_creator();
        $sc->set_db_type($db_con->db_type);
        $db_con->open();
        if (!$db_con->is_open()) {
            log_debug($code_name . ': start db setup');
            if ($db_con->setup()) {
                $db_con->open();
                if (!$db_con->is_open()) {
                    log_fatal('Cannot connect to database', 'prg_restart');
                }
            }
        } else {
            log_debug($code_name . ': db open');

            // check the system setup with the virtual system user
            $sys->times->switch(system_time_type::DB_CHECK);
            $db_chk = new db_check();
            $sys_msg = new user_message(user::system());
            $db_ok = $db_chk->db_check($db_con, $sys_msg);
            if (!$db_ok) {
                echo "\n";
                echo $sys_msg->all_message_text();
                // close the connection but keep the sql_db object, so that the callers can
                // detect the failed check via is_open() instead of crashing on a null return
                $db_con->close();
            }

            // skip the start-up loading if the database check has failed and the connection has been closed,
            // because continuing without a database would end in a fatal crash that hides the fail message
            if ($db_ok) {

                // create a virtual one-time system user to load the system users
                $usr_sys = new user();
                $usr_sys->id = users::SYSTEM_ID;
                $usr_sys->name = users::SYSTEM_NAME;

                // load system configuration
                $sys->times->switch(system_time_type::LOAD_SYS_CONFIG);
                $sys->load_cache_type($db_con, $msg);
                // TODO Prio 2 cache the system config json and detect
                $cfg = new config_numbers($usr_sys);
                $cfg->load_cfg($msg, null, $usr_sys);
                $mtr = new Translator($cfg->language());

                // preload all types from the database
                $sys->times->switch(system_time_type::LOAD_TYPES);
                // the types are general so the system user can be used to load the types
                $cac = new data_object($usr_sys);
                // TODO Prio 1 review error and message handling
                /*
                if (!$sys->load_type_lists($db_con)) {
                    log_err('Type loading incomplete due to ');
                }
                */
                $sys->load_type_lists($db_con, $msg);

                $log = new change_log($usr_sys);
                $db_changed = $log->create_log_references($db_con, $msg);

                // reload the type list if needed and trigger an update in the frontend
                // even tough the update of the preloaded list should already be done by the single adds
                if ($db_changed) {
                    $sys->load_type_lists($db_con, $msg);
                }
            }

        }
        $sys->times->switch(system_time_type::DEFAULT);
        return $db_con;
    }

    function end($db_con, $echo_header = true): void
    {

        if ($echo_header) {
            $html = new html_base();
            echo $html->footer();
        }

        $this->write_time($db_con);

        // Free result test
        //mysqli_free_result($result);

        // Closing connection
        $db_con->close();

        log_debug(' ... database link closed');
    }

    /**
     * write the execution time to the database if it is long
     */
    private function write_time($db_con): void
    {
        global $sys;
        $msg = new user_message();

        $sys_time_end = microtime(true);
        if ($sys_time_end > $sys->time_limit) {
            $sys_script_id = $sys->typ_lst->sys_log_fnc->id_by_name($sys->script, false);
            if ($sys_script_id <= 0) {
                $sys_script = new system_time_type();
                $sys_script->name = $sys->script;
                $sys_script->code_id = $sys->script;
                $sys_usr = new user();
                $sys_usr->load_by_id(users::SYSTEM_ID, $msg);
                $msg = new user_message($sys_usr);
                $sys_script->save($msg);
                if ($msg->is_ok()) {
                    $sys_script_id = $sys_script->id();
                    $sys->typ_lst->sys_log_fnc->add($sys_script);
                }
            }
            $start_time_sql = date("Y-m-d H:i:s", $sys->start_time);
            $end_time_sql = date("Y-m-d H:i:s", $sys_time_end);
            $interval = $sys_time_end - $sys->start_time;
            $milliseconds = $interval;

            //$db_con->insert();
            if (in_array(rest_ctrl::REQUEST_URI, $_SERVER)) {
                $calling_uri = $_SERVER[rest_ctrl::REQUEST_URI];
            } else {
                $calling_uri = 'localhost';
            }
            // TODO Prio 1 add time report to database and calling uri
            $time_report = $sys->times->report();
            $sql = "INSERT INTO system_times (start_time, system_time_type_id, end_time, milliseconds) "
                . "VALUES ('" . $start_time_sql . "'," . $sys_script_id . ",'" . $end_time_sql . "', " . $milliseconds . ");";
            $db_con->exe($sql);
        }

        // free the global vars
        unset($sys);
    }

}
