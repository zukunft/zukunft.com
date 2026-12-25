<?php

/*

    model/application.php - the main backend application object to start and stop the $app
    ---------------------

    $app is the suggested var name

    reads the backend environment vars,
    opens and closes the database connection
    and reads the system configuration from the database
    e.g. to answer api requests and store data in  the database

    for the page based html frontend the similar /web/frontend.php is used
    for unit testing the similar /test/test_app.php is used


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

namespace Zukunft\ZukunftCom\main\php\cfg;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::DB . 'db_check.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'server_guard.php';
include_once paths::MODEL_HELPER . 'system_object.php';
include_once paths::MODEL_LOG . 'change_log.php';
include_once paths::MODEL_SYSTEM . 'system_time_list.php';
include_once paths::MODEL_SYSTEM . 'system_time_type_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_log.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'language_codes.php';
include_once paths::SHARED_ENUM . 'user_profiles.php';
include_once paths::SHARED_HELPER . 'api_status.php';
include_once paths::SHARED_HELPER . 'Translator.php';
include_once paths::SHARED_TYPES . 'db_cache_types.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\cfg\db\db_check;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\server_guard;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_list;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_type_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\language_codes;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\helper\api_status;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Random\RandomException;

class application
{

    /**
     * open the database connection to answer an api request
     *
     * @param string $code_name the name of the api request
     * @param user_message $msg to collect and report also messages during api init
     * @return sql_db
     */
    function start_api_core(string $code_name, user_message $msg): sql_db
    {
        global $sys;
        global $mtr;
        // the config and db_cache loaded below read the db connection from the
        // global $db_con (e.g. db_cache::load_by_type_id), so the connection
        // opened here must populate that global and not just a local variable,
        // otherwise every api request fails with 'sql_creator() on null'
        global $db_con;

        // init system
        $code_name = 'api/' . $code_name;
        $sys = new system_object($code_name);
        $sys->api_answer = true;
        // show the main processing steps from '&debug=9' upward (url_var::DEBUG_LEVEL_MAIN_STEP)
        // to see the request lifecycle without the message flood of the levels above
        log_debug('start script ' . $code_name, url_var::DEBUG_LEVEL_MAIN_STEP);
        $sys->times->switch(system_time_type::INIT);

        // resume session (based on cookies); harden the api entry like the html frontend bootstrap:
        // upgrade a plain-http request to https (prod/test), harden the session cookie before it is
        // issued, then enforce the file based IP / user whitelist (the only dos protection)
        server_guard::enforce_tls();
        server_guard::harden_session();
        session_start();
        if (empty($_SESSION[url_var::SESSION_TOKEN])) {
            try {
                $_SESSION[url_var::SESSION_TOKEN] = bin2hex(random_bytes(32));
            } catch (RandomException $e) {
                log_err('RandomException ' . $e->getMessage());
            }
        }
        // done before opening the database so an IP reject also works while the db is offline
        server_guard::enforce();

        // link to database
        $sys->times->switch(system_time_type::DB_OPEN);
        $db_con = new sql_db;
        $db_con->db_type = SQL_DB_TYPE;
        $db_con->open();

        // for the api only English is used
        $mtr = new Translator(language_codes::SYS);

        // preload all types, with one database read from the cached types json when available
        // or with one select per type list if the cache is missing or outdated
        $sys->times->switch(system_time_type::LOAD_TYPES);
        $sys->typ_lst->load_cached($db_con, $msg);
        // the language of the request for every api script, resolved with the type cache loaded just before
        $msg->set_language_by_code_id($_GET[rest_ctrl::LANGUAGE] ?? null);

        $this->load_system_config($msg);

        // honor the pod switch for the types cache, which is only known once the config is loaded
        global $cfg;
        $sys->typ_lst->reload_if_cache_denied($db_con, $msg, $cfg->cache_allowed(db_cache_types::TYPES));
        $this->start_status($_SERVER);

        // the rest of the request is the work of the api controller
        $sys->times->switch(system_time_type::API_CTRL);
        return $db_con;
    }

    /**
     * open the database connection to answer an api request
     *
     * @param string $code_name the name of the api request
     * @param user_message $msg to collect the problem during start
     * @return sql_db
     */
    function start_api(string $code_name, user_message $msg): sql_db
    {
        global $sys;
        // the config and db_cache loaded below read the db connection from the
        // global $db_con (e.g. db_cache::load_by_type_id), so the connection
        // opened here must populate that global and not just a local variable,
        // otherwise every api request fails with 'sql_creator() on null'
        // TODO Prio 2 split from the backend
        global $db_con;

        $code_name = 'api/' . $code_name;
        $sys = new system_object($code_name);
        $sys->api_answer = true;
        // the includes of the api script are done before the timing starts
        $sys->times->add_script_loading(server_guard::request_start_time(), $sys->start_time);
        // show the main processing steps from '&debug=9' upward (url_var::DEBUG_LEVEL_MAIN_STEP)
        // to see the request lifecycle without the message flood of the levels above
        log_debug('start script ' . $code_name, url_var::DEBUG_LEVEL_MAIN_STEP);
        // without a section the time of a step is not counted, so a slow request would not show it
        $sys->times->switch(system_time_type::INIT);

        // resume session (based on cookies); harden the api entry like the html frontend bootstrap:
        // upgrade a plain-http request to https (prod/test), harden the session cookie before it is
        // issued, then enforce the file based IP / user whitelist (the only dos protection)
        server_guard::enforce_tls();
        server_guard::harden_session();
        session_start();
        if (empty($_SESSION[url_var::SESSION_TOKEN])) {
            try {
                $_SESSION[url_var::SESSION_TOKEN] = bin2hex(random_bytes(32));
            } catch (RandomException $e) {
                log_err('RandomException ' . $e->getMessage());
            }
        }
        // done before opening the database so an IP reject also works while the db is offline
        server_guard::enforce();

        // link to database
        $sys->times->switch(system_time_type::DB_OPEN);
        $db_con = new sql_db;
        $db_con->db_type = SQL_DB_TYPE;
        $db_con->open();
        log_debug($code_name . ' ... database link open');

        // for the api only English is used
        global $mtr;
        $mtr = new Translator(language_codes::SYS);

        // preload all types, with one database read from the cached types json when available
        // or with one select per type list if the cache is missing or outdated
        $sys->times->switch(system_time_type::LOAD_TYPES);
        $sys->load_type_lists_cached($db_con, $msg);
        // the language of the request for every api script, resolved with the type cache loaded just before
        $msg->set_language_by_code_id($_GET[rest_ctrl::LANGUAGE] ?? null);

        $this->load_system_config($msg);

        // honor the pod switch for the types cache, which is only known once the config is loaded
        global $cfg;
        $sys->typ_lst->reload_if_cache_denied($db_con, $msg, $cfg->cache_allowed(db_cache_types::TYPES));
        $this->start_status($_SERVER);

        // the rest of the request is the work of the api controller
        $sys->times->switch(system_time_type::API_CTRL);
        return $db_con;
    }

    /**
     * let a slow api call send a status line with the step that runs after each response time target of
     * config.yaml, if the client has asked for it (see api_status); each switch of the time category is a step
     *
     * @param array $server the server vars of the request, read once by the api bootstrap
     * @return void
     */
    private function start_status(array $server): void
    {
        global $sys;
        global $cfg;
        if (api_status::requested($server)) {
            $names = [triples::RESPONSE_TIME, words::TARGET, words::FRONTEND, words::BEHAVIOUR];
            $sts = new api_status($sys->start_time, (float)$cfg->get_by($names, def::FALLBACK_RESPONSE_TIME_TARGET));
            $sys->times->on_switch = fn(string $step) => $sts->send($sys->times->status_step($step));
        }
    }

    /**
     * load the system configuration to the global config numbers
     * every api request needs the system configuration, because without it
     * e.g. the permission check of a user without login (user->is_blocked) cannot be done
     * and would allow the database changes that this pod does not permit
     *
     * @param user_message $msg to report why the system configuration could not be loaded
     * @return void
     */
    private function load_system_config(user_message $msg): void
    {
        global $cfg;

        // the system profile must be set explicit, because the default profile of a new user
        // is the profile of a user without login, which is not permitted to load the configuration
        $usr_sys = new user();
        $usr_sys->id = users::SYSTEM_ID;
        $usr_sys->name = users::SYSTEM_NAME;
        $usr_sys->set_profile_id(user_profiles::SYSTEM_ID);

        $cfg = new config_numbers($usr_sys);
        $cfg->load_cfg($msg, null, $usr_sys);
    }

    function end_api(sql_db $db_con, user_message $msg): void
    {
        global $sys;

        // writing the end time is always done by a system user
        $this->write_time($db_con, $msg);
        $this->write_user_log($db_con, $msg);

        // report even closing error to be on the save side, but only an internal error: a problem
        // of the request data (e.g. a formula expression that names no term) is answered to the
        // caller by the api message itself, and logging it here would add a wrong error to the
        // system log and, worse, write the error page behind the json of the response
        if ($msg->is_error()) {
            log_err_msg('end_api error', $msg);
        }

        // Closing connection (which reports itself at url_var::DEBUG_LEVEL_MAIN_STEP)
        $db_con->close();

        log_debug('end script ' . $sys->script, url_var::DEBUG_LEVEL_MAIN_STEP);
    }

    /**
     * should be called from all code that can be accessed by an url
     * return null if the db connection fails or the db is not compatible
     * TODO Prio 2 create a separate class for starting the backend and frontend
     *
     * @param string $code_name the place that is displayed to the user e.g. add word
     * @param bool $echo_env if true log the environment
     * @param bool $restart if true to start the php session again
     * @return sql_db the open database connection
     */
    function start(
        string $code_name,
        bool   $echo_env = false,
        bool   $restart = false
    ): sql_db
    {
        global $sys;

        $sys->script = $code_name;
        // show the main processing steps from '&debug=9' upward (url_var::DEBUG_LEVEL_MAIN_STEP)
        // to see the request lifecycle without the message flood of the levels above
        log_debug('start script ' . $code_name, url_var::DEBUG_LEVEL_MAIN_STEP);
        $sys->times->switch(system_time_type::INIT);

        // TODO Prio 2 check if cookies are actually needed
        // resume session (based on cookies)
        if (!$restart) {
            session_start();
            if (empty($_SESSION[url_var::SESSION_TOKEN])) {
                try {
                    $_SESSION[url_var::SESSION_TOKEN] = bin2hex(random_bytes(32));
                } catch (RandomException $e) {
                    log_err('RandomException ' . $e->getMessage());
                }
            }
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

        // TODO Prio 2 combine with frontend.php once the frontend and the backend are split into two apps,
        //      because until then docs/llm/coding.md keeps their start() apart and changes both
        $sys->pod_name = POD_NAME;

        $sys->errors = 0;
        $sys->error_texts = [];

        log_debug($code_name . ': session_start');

        // log environment
        if ($echo_env) {
            $lib = new library();
            echo $lib->env_to_log() . "\n";
            phpinfo(INFO_GENERAL);
        }

        return $this->open_db($code_name);
    }

    /**
     * open the database connection and load the base cache
     * @param string $code_name the place that is displayed to the user e.g. add word
     * @return sql_db the open database connection
     */
    function open_db(string $code_name): sql_db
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
            // an api request never creates the database, because its open may fail only for a moment
            if ($db_con->setup_on_failed_open(PHP_SAPI) and $db_con->setup()) {
                $db_con->open();
                if (!$db_con->is_open()) {
                    log_fatal('Cannot connect to database', 'prg_restart');
                }
            }
        } else {
            log_debug($code_name . ': db open');

            // check the system setup as the virtual system user, because this is a system call
            $sys->times->switch(system_time_type::DB_CHECK);
            $db_chk = new db_check();
            $msg = new user_message(user::system()); // the db check is a system call, see above
            if (!$db_chk->db_check($db_con, $msg)) {
                echo "\n";
                echo $msg->all_message_text();
                $db_con->close();
                $db_con = null;
            }

            // skip the start-up loading if the database check has failed and the connection has been closed,
            // because continuing without a database would end in a fatal crash that hides the fail message
            if ($db_con != null) {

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

    function end(sql_db $db_con, user_message $msg, $echo_header = true): void
    {
        global $sys;

        $this->write_time($db_con, $msg);

        // Free result test
        //mysqli_free_result($result);

        // Closing connection (which reports itself at url_var::DEBUG_LEVEL_MAIN_STEP)
        $db_con->close();

        log_debug('end script ' . $sys->script, url_var::DEBUG_LEVEL_MAIN_STEP);
    }

    /**
     * write the time of the api request to the system times if it has been slower than the configured log limit
     * and the time of each step if it has been slower than the detail limit (config.yaml: user > default >
     * frontend > behaviour > response time > log / detail), so that the admin can find and optimize slow calls
     *
     * @param sql_db $db_con the open database connection to write the times
     * @param user_message $msg to report why the times could not be written
     */
    private function write_time(sql_db $db_con, user_message $msg): void
    {
        global $sys;
        global $cfg;

        $end = microtime(true);
        $detail_names = [triples::RESPONSE_TIME, words::DETAIL, words::FRONTEND, words::BEHAVIOUR];
        // without a loaded config e.g. if the config load has failed the fallback limits are used
        $log_limit = system_time_list::log_limit();
        $detail_limit = $cfg?->get_by($detail_names, def::FALLBACK_RESPONSE_TIME_DETAIL) ?? def::FALLBACK_RESPONSE_TIME_DETAIL;
        if ($db_con->is_open() and $end - $sys->start_time > $log_limit) {
            // loaded only for a slow request, because it is not part of the cached type lists
            $sys_tim_typ_lst = new system_time_type_list();
            $sys_tim_typ_lst->load($db_con, $msg);
            $url = server_guard::request_url();
            $rows = $sys->times->slow_request_rows($sys->start_time, $end, $url, $log_limit, $detail_limit, $sys_tim_typ_lst);
            foreach ($rows as $sys_tim) {
                $sys_tim->insert($msg);
            }
        }
    }

    /**
     * count the api request in the session of the user it has been made for, which is the browsing
     * user of an own pod call (see user::data_user_id), so that the admin can see how the pod is used;
     * unless the pod has switched off the user log for all users or for the users without login
     *
     * @param sql_db $db_con the open database connection to write the session
     * @param user_message $msg with the session user of the request and to report why the request could not be counted
     */
    private function write_user_log(sql_db $db_con, user_message $msg): void
    {
        global $sys;
        global $cfg;

        $usr_id = $msg->usr?->data_user_id(server_guard::requested_user_id(), server_guard::from_own_frontend()) ?? 0;
        if ($db_con->is_open() and $usr_id > 0 and user_log::allowed($msg, $usr_id, $cfg)) {
            $is_update = server_guard::request_method() != rest_ctrl::GET;
            $usr_log = new user_log();
            $usr_log->log_request($usr_id, $sys->start_time, microtime(true), $is_update, $msg);
        }
    }

}
