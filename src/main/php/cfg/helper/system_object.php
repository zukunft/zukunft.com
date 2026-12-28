<?php

/*

    model/helper/system_object.php - a header object for the system data cache and execution time tracking
    ------------------------------

    $sys is the suggested var name

    the suggested var name in the backend is global $sys
    this object contains objects and vars from the database that are often used
    and thet are user independent
    the user-specific cache is in the data_object which has the var name global $cac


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

namespace Zukunft\ZukunftCom\main\php\cfg\helper;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

// more specific includes are switched off to avoid circular includes
include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_LOG_TEXT . 'text_log.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_HELPER . 'type_lists.php';
include_once paths::MODEL_SYSTEM . 'system_time_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_VIEW . 'view_relation_type_list.php';
include_once paths::MODEL_VIEW . 'view_sys_list.php';
include_once paths::SHARED_CONST . 'sources.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_ENUM . 'user_profiles.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\log_text\text_log;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_type_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_sys_list;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;

class system_object
{

    /*
     *  object vars
     */

    // execution times and system control

    // the name of the pod / site uri for fast access because it may be used in every api message
    public string $pod_name;
    // name php script that has been called by the webserver
    public string $script;
    // names of the php functions
    public string $trace;
    // the initial time the user done the request to measure the execution time
    public float $start_time;
    // time after that a log entry should be created to detect too long execution times and to be able to improve the code
    public float $time_limit;
    public system_time_list $times;
    // to avoid repeating the same message
    public array $log_msg_lst;
    // true while a log entry is written to the database, so that an error inside the log writer
    // itself (e.g. a failed sys_log insert or a permission check of the log function name) does
    // not call the log writer again, which would never end (see log_msg)
    public bool $log_writing = false;
    // the number of log entries dropped because they have been caused by the log writer itself;
    // these errors are still counted in errors below (log_keep_error counts also a dropped entry), so a log
    // loop is never hidden, and this counter tells how many of the errors the log writer caused
    public int $log_dropped = 0;
    // false from the start of the database setup until the sys_log has its levels, functions and system users, so
    // that log_msg keeps an entry in the text error log instead of an insert that would fail (sql_db::setup_db)
    public bool $sys_log_ready = true;
    // the log object for standard io logging
    public text_log $log_txt;

    // all preloaded types
    public type_lists $typ_lst;

    // the system users as a private var to restrict the access
    // TODO Prio 2 check where this is used and make sure it is only used for system testing
    public user_list $sys_usr_lst;

    // the preloaded system views (mask cache) used to link code to the views by code id
    public ?view_sys_list $msk_cac = null;

    // the number of internal errors logged during the request (read e.g. by the test runner)
    public int $errors = 0;
    // the function and the text of each counted internal error, so that the test runner can name them,
    // because the system log rows of a test run are removed by the database recreation of the run
    public array $error_texts = [];
    // true if log_err writes each internal error at the moment it happens, which init.php and init_ui.php set
    // except for prod once the environment is loaded (echo_errors_default); never into an api answer
    public bool $echo_errors = false;
    // the log link of each internal error that no message has reported, which the api answer sends to the frontend
    public array $error_links = [];
    // true in an api request: an internal error is sent with the answer (controller::with_internal_errors)
    // and not echoed, because the echo would stand in front of the json
    public bool $api_answer = false;

    // the id of the source "my estimates" of a value without external source, read once by its code id
    private ?int $no_src_id = null;


    /*
     * construct and map
     */

    /**
     * always set the user because someone must always have requested to create the list
     * e.g. an admin can have requested to import words for another user
     */
    function __construct(string $script_name)
    {
        $this->pod_name = '';
        $this->script = $script_name;
        $this->trace = "";
        $this->start_time = microtime(true);
        $this->time_limit = microtime(true) + 2;
        $this->times = new system_time_list();
        $this->log_msg_lst = array();
        $this->log_writing = false;
        $this->log_dropped = 0;
        $this->typ_lst = new type_lists();
        $this->log_txt = new text_log();
        $this->sys_usr_lst = new user_list();
    }

    /**
     * @param string $env the deployment level from the environment file (ENV_PROD, ENV_UA or ENV_DEV)
     * @return bool false for prod, where an internal error goes only to the system log, true for every other environment
     */
    static function echo_errors_default(string $env): bool
    {
        return $env != ENV_PROD;
    }


    /*
     * load
     */

    /**
     * load the base data (types, system views) from the database
     * @param sql_db $db_con the database connection as a parameter to be able to force reloading from a not standard db
     * @param user_message $msg to collect and report problems during load
     * @return bool
     */
    function load_type_lists(sql_db $db_con, user_message $msg): bool
    {
        return $this->typ_lst->load($db_con, $msg);
    }

    /**
     * load the type lists from the cached types json with one database read
     * or with one select per type list if the cache is missing or outdated
     * @param sql_db $db_con the database connection as a parameter to be able to force reloading from a not standard db
     * @param user_message $msg to collect and report problems during load
     * @return bool true if the loading is complete
     */
    function load_type_lists_cached(sql_db $db_con, user_message $msg): bool
    {
        return $this->typ_lst->load_cached($db_con, $msg);
    }

    /**
     * load the cache types and statuum upfront from the database
     * @param sql_db $db_con the database connection as a parameter to be able to force reloading from a not standard db
     * @param user_message $msg to collect and report problems during load
     * @return bool
     */
    function load_cache_type(sql_db $db_con, user_message $msg): bool
    {
        return $this->typ_lst->load_cache($db_con, $msg);
    }

    /**
     * load all system users that have a code id
     * @param sql_db $db_con the database connection as a parameter to be able to force reloading from a not standard db
     * @param user_message $msg to collect and report problems during load
     * @return bool
     */
    function load_system_users(sql_db $db_con, user_message $msg): bool
    {
        $this->sys_usr_lst->load_by_profile_and_higher($db_con, users::RIGHT_LEVEL_SYSTEM_TEST, $msg);
        return true;
    }


    /*
     * user
     */

    function user_log(user_message $msg): user
    {
        $usr = $this->sys_usr_lst->get_by_code_id(users::SYSTEM_LOG_CODE_ID, false);
        if ($usr == null) {
            $usr = new user();
            $usr->load_by_code_id(users::SYSTEM_LOG_CODE_ID, $msg);
            if ($usr->has_db_id()) {
                $this->sys_usr_lst->add($usr);
            } else {
                // fallback to a virtual log user e.g. if the user load has failed on an outdated database,
                // because a fatal crash while creating the log user would hide the reason for the log entry
                $usr->name = users::SYSTEM_LOG_NAME;
                $usr->code_id = users::SYSTEM_LOG_CODE_ID;
                $usr->profile_id = $this->typ_lst->usr_pro->id(user_profiles::LOG, false);
            }
        }
        return $usr;
    }


    /*
     * interface
     */

    function view_relation_types(): view_relation_type_list
    {
        return $this->typ_lst->mrl_typ;
    }

    function view_relation_name(?int $id): string
    {
        return $this->typ_lst->mrl_typ->name($id);
    }

    function view_relation_code_id(?int $id): ?string
    {
        return $this->typ_lst->mrl_typ->code_id($id);
    }

    function system_users(): user_list
    {
        return $this->sys_usr_lst;
    }

    // often used shortcut functions

    /**
     * get a verb
     * @param string $code_id to select the verb
     * @param bool $log_err false if the caller reports a missing verb itself
     * @return verb object or an empty verb if the pod does not have it
     */
    function verb(string $code_id, bool $log_err = true): verb
    {
        $result = $this->typ_lst->vrb->get_verb($code_id, $log_err);
        if ($result === null) {
            $result = new verb();
        }
        return $result;
    }

    /**
     * get a preloaded verb by its database id e.g. the verb that an api request names by id
     * @param int $id the database id of the verb
     * @return verb|null the verb or null if no verb has this id
     */
    function verb_by_id(int $id): ?verb
    {
        return $this->typ_lst->vrb->get_verb_by_id($id);
    }

    /**
     * TODO Prio 1 use the user of $msg if it is set and make sure that it is set by the calling funktion if possible
     * the id of the source "my estimates" of a value without external source, which a user value row
     * without own source is stored with, because the source is part of the key of the user row;
     * read once per request by its code id, because the id differs per pod
     *
     * @param user_message $msg to report a missing source
     * @return int the id of the source "my estimates" or 0 if the pod does not have it
     */
    function no_source_id(user_message $msg = new user_message()): int
    {
        if ($this->no_src_id === null) {
            // the virtual system user, because it needs no database read (log 2026-12-12_log_function_user.md)
            $src = new source(user::system());
            $this->no_src_id = $src->load_by_code_id(sources::TRUST_ME_BRO_CODE, $msg);
            if ($this->no_src_id <= 0) {
                log_err('the source "' . sources::TRUST_ME_BRO_CODE . '" of a value without external source is missing');
            }
        }
        return $this->no_src_id;
    }

    /**
     * set the id of the source "my estimates" e.g. for a unit test without database
     * @param int $id the id of the source "my estimates"
     */
    function set_no_source_id(int $id): void
    {
        $this->no_src_id = $id;
    }

    /**
     * get a preloaded system user
     * TODO Prio 1 check that it is never be called by a user action and log all access as double check
     *
     * @return user|null null if no user with the code id is found
     */
    function system_user(): user|null
    {
        return $this->get_system_user(users::SYSTEM_CODE_ID);
    }

    /**
     * get a preloaded admin user
     * TODO Prio 1 check that it is never be called by a user action and log all access as double check
     *
     * @return user|null null if no user with the code id is found
     */
    function admin_user(): user|null
    {
        return $this->get_system_user(users::SYSTEM_ADMIN_CODE_ID);
    }

    /**
     * get a preloaded admin user
     * TODO Prio 1 check that it is never be called by a user action and log all access as double check
     *
     * @param string $code_id to select the system user
     * @return user|null null if no user with the code id is found
     */
    private function get_system_user(string $code_id): user|null
    {
        $usr = $this->system_users()->get($code_id, false);
        if ($usr === null) {
            $this->set_fallback_users();
            $usr = $this->system_users()->get($code_id);
        }
        return $usr;
    }

    /**
     * create a fallback user only in development to allow testing without a fully seeded DB
     * @return void
     */
    private function set_fallback_users(): void
    {
        if (getenv(ENVIRONMENT) == ENV_DEV) {
            $this->system_users()->load_fallback();
        } else {
            log_fatal('fallback system users can be called in development for recovery', 'set_fallback_users');
        }
    }


    /*
     * modify
     */

    function add_verb(verb $vrb): void
    {
        $this->typ_lst->vrb->add($vrb);
    }

}
