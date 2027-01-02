<?php

/*

    model/helper/db_cache_page.php - the cached html pages of view-only requests keyed by the url
    ------------------------------

    also the json messages of api get requests e.g. of the resultList api are cached here (see api_key)

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this cached page object
    - construct and map: set the vars of this object to the initial value or based on a db row
    - info:              e.g. if the cached content is too old to be used
    - load:              database access object (DAO) functions
    - save:              add or replace a cached html page
    - api:               create an api array for the frontend
    - sql write fields:  field list for writing to the database
    - sql fields:        helper for the sql field names
    - db helper:         checks before writing to the database
    - debug:             internal support functions for debugging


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

namespace Zukunft\ZukunftCom\main\php\cfg\helper;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::EXPORT . 'phrase_data.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'url_var.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
//include_once html_paths::USER . 'user.php';
//include_once html_paths::USER . 'user_message.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use DateTime;
use DateTimeInterface;
use Zukunft\ZukunftCom\main\php\cfg\export\phrase_data;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;

class db_cache_page extends db_object_seq_id
{

    // the apis whose cached answers show the saved objects e.g. the phrase data of a calculator page
    const array CACHED_APIS = [
        phrase_data::class,
        phrase_list::class,
        value_list::class,
        result_list::class,
    ];

    // why save_json has not cached an answer, sent with the cache header if def::DEBUG_API_CACHE is on
    const string NOT_SAVED_MSG = 'not saved because the message of the request is not ok: ';
    const string NOT_SAVED_SWITCHED_OFF = 'not saved because the pod does not allow the page cache';
    const string NOT_SAVED_WRITE = 'not saved because the cache write failed: ';

    // the reason why the last save_json has not cached the answer; empty if it has been cached
    public string $not_saved = '';

    /*
     * db const
     */

    // database object field names and comments
    const string TBL_COMMENT = 'cached html pages of view-only requests keyed by the url for faster response times';
    const string FLD_ID = 'db_cache_page_id';
    const string FLD_URL_COM = 'the request url that the cached html page belongs to';
    const string FLD_URL = 'url';
    const string FLD_HTML_PAGE_COM = 'the pre-rendered html page returned for the url';
    const string FLD_HTML_PAGE = 'html_page';
    const string FLD_USER_COM = 'the user of a personal page, zero for a page without login and empty if not known';
    const string FLD_LAST_UPDATE_COM = 'timestamp of the last rendering of the cached html page';

    // all database field names excluding the id
    const array FLD_NAMES = array(
        self::FLD_URL,
        self::FLD_HTML_PAGE,
        user_db::FLD_ID,
        fields::FLD_LAST_UPDATE
    );

    // field lists for the table creation
    const array FLD_LST_ALL = array(
        [self::FLD_URL, sql_field_type::TEXT, sql_field_default::NOT_NULL, sql::INDEX, '', self::FLD_URL_COM],
        [self::FLD_HTML_PAGE, sql_field_type::TEXT, sql_field_default::NULL, '', '', self::FLD_HTML_PAGE_COM],
        [user_db::FLD_ID, sql_field_type::INT, sql_field_default::NULL, '', '', self::FLD_USER_COM],
        [fields::FLD_LAST_UPDATE, sql_field_type::TIME, sql_field_default::TIME_NOT_NULL, sql::INDEX, '', self::FLD_LAST_UPDATE_COM],
    );

    // the user id of a page without login, used by the database view db_cache_pages_public (db_grants_cache.sql)
    const int NO_LOGIN = 0;
    // the end of the name of this view, which is the only list of pages that the cache user of the database can read
    const string EXT_PUBLIC = '_public';

    // marker stored in place of the per-session anti-csrf token in a cached page so the page can be
    // shared across sessions; swapped for the reading user's token on read (see restore_session_token)
    const string SESSION_TOKEN_PLACEHOLDER = '{{session_token}}';


    /*
     * object vars
     */

    // database fields
    public ?string $url = null;            // the request url that the cached html page belongs to
    public ?string $html_page = null;      // the pre-rendered html page returned for the url
    public ?int $usr_id = null;            // the user of a personal page, NO_LOGIN or null if not known
    public ?DateTime $last_update = null;  // time when the cached html page has last been rendered


    /*
     * construct and map
     */

    /**
     * clear all cache page object values e.g. to detect the changed fields
     * @param bool $keep_user set to true to keep the original user
     * @return void
     */
    function reset(bool $keep_user = false): void
    {
        parent::reset($keep_user);
        $this->url = null;
        $this->html_page = null;
        $this->usr_id = null;
        $this->last_update = new DateTime();
    }

    /**
     * map the database fields to this cached html page object
     *
     * @param array|null $db_row with the data directly from the database
     * @param string $id_fld the name of the id field as set in the child class
     * @return bool true if a cached html page is found
     */
    function row_mapper(?array $db_row, user_message $msg, string $id_fld = ''): bool
    {
        $lib = new library();
        $result = parent::row_mapper($db_row, $msg, self::FLD_ID);
        if ($result) {
            if (array_key_exists(self::FLD_URL, $db_row)) {
                $this->url = $db_row[self::FLD_URL];
            }
            if (array_key_exists(self::FLD_HTML_PAGE, $db_row)) {
                $this->html_page = $db_row[self::FLD_HTML_PAGE];
            }
            // an empty field is an unknown user and never a page without login
            $this->usr_id = null;
            if (isset($db_row[user_db::FLD_ID])) {
                $this->usr_id = (int)$db_row[user_db::FLD_ID];
            }
            if (array_key_exists(fields::FLD_LAST_UPDATE, $db_row)) {
                $this->last_update = $lib->get_datetime($db_row[fields::FLD_LAST_UPDATE], $this->dsp_id());
            }
        }
        return $msg->is_ok();
    }


    /*
     * info
     */

    /**
     * @return bool true if this row has no content or is older than the max cache age and therefore needs to be refilled
     */
    function is_outdated(): bool
    {
        $result = true;
        if ($this->html_page !== null and $this->last_update !== null) {
            $lib = new library();
            $result = $lib->is_older_than_cache_max_age($this->last_update);
        }
        return $result;
    }


    /*
     * load
     */

    /**
     * load a cached html page from the database selected by url
     * @param string $url the request url of the cached html page
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_url(string $url, user_message $msg): int
    {
        global $db_con;

        $this->reset();
        $ext = '';
        if ($db_con->is_cache_user()) {
            $ext = self::EXT_PUBLIC;
        }
        $qp = $this->load_sql_by_url($db_con->sql_creator(), $url, $ext);
        return $this->load($qp, $msg);
    }

    /**
     * get the cached html page for the given url
     *
     * @param string $url the request url of the cached html page
     * @return string|null the cached html page or null if the url is not (yet) cached
     */
    function html_by_url(string $url, user_message $msg): ?string
    {
        // show the cache read from '&debug=7' upward (url_var::DEBUG_LEVEL_DB_READ) to trace what a request reads
        log_debug('read page from cache', url_var::DEBUG_LEVEL_DB_READ);
        $result = null;
        // TODO Prio 1 report a failed cache read to the user once the frontend calls the api
        $id = $this->load_by_url($url, $msg);
        if ($id > 0) {
            $result = $this->html_page;
            // TODO Prio 1 add message to page
        }
        return $result;
    }

    /**
     * get the cached json of an api get request, but only within the max cache age, because e.g. a
     * recalculated result does not drop the cache (see save_json)
     *
     * @param string $key the cache key of the request created by api_key
     * @param user_message $msg to report a failed cache read to the requesting user
     * @return string|null the cached api json message or null if it is not cached, outdated or the cache is switched off
     */
    function json_by_key(string $key, user_message $msg): ?string
    {
        $result = null;
        if ($this->api_cache_allowed()) {
            $this->load_by_url($key, $msg);
            if (!$this->is_outdated()) {
                $result = $this->html_page;
            }
        }
        return $result;
    }

    /**
     * the cache key of an api get request e.g. 'resultList?phrase_ids=-134%2C-186&u=3'
     * the values are url encoded, so that a value cannot end the key with another user
     * and an empty value is left out, because the api treats it like a missing parameter
     *
     * @param string $class the class of the api e.g. result_list::class for the resultList api
     * @param array $par every request parameter that changes the json message, as url var => value
     * @param int $usr_id the requesting user, because the json differs by the user sandbox and permissions
     * @param int $lan_id the language of the request, because the json names the objects in it e.g.
     *                    'resultList?phrase_ids=-134%2C-186&language=de&u=3'; the default language adds nothing,
     *                    so that its key stays the key of a request without language
     * @return string the key that ends with the user like a personal page, so that del_by_user drops it
     */
    static function api_key(string $class, array $par, int $usr_id, int $lan_id): string
    {
        global $sys;

        $lib = new library();
        $api_name = $lib->class_to_api_route($class);
        // a zero is a used parameter, so only the empty string is filtered
        $used_par = array_filter($par, fn($val) => $val !== '');
        // before the user, which ends the key
        if ($lan_id != languages::DEFAULT_ID) {
            $used_par[rest_ctrl::LANGUAGE] = $sys->typ_lst->lan->code_id($lan_id) ?? (string)$lan_id;
        }
        return $api_name . url_var::PAR . http_build_query($used_par) . self::user_key($usr_id);
    }


    /*
     * session token
     */

    /**
     * replace the given session token in a rendered page with a placeholder before it is cached, so
     * a page shared across sessions does not carry the rendering session's anti-csrf token (in the
     * logout link href and the crud form hidden field) to another session; the plain str_replace
     * covers every occurrence, unlike a tag-specific rewrite. restored per request via restore_session_token
     *
     * @param string $html the rendered html page that should be cached
     * @param string $token the session token of the user who rendered the page
     * @return string the html with the session token replaced by the placeholder
     */
    static function strip_session_token(string $html, string $token): string
    {
        $result = $html;
        if ($token != '') {
            $result = str_replace($token, self::SESSION_TOKEN_PLACEHOLDER, $html);
        }
        return $result;
    }

    /**
     * replace the placeholder in a cached page with the current session token, so the served page
     * carries the reading user's own anti-csrf token and a logout or crud submit is not rejected as
     * a cross-session request (see frontend::request_token_valid); the inverse of strip_session_token
     *
     * @param string $html the cached html page read from the database
     * @param string $token the session token of the user the page is served to
     * @return string the html with the current session token filled in
     */
    static function restore_session_token(string $html, string $token): string
    {
        return str_replace(self::SESSION_TOKEN_PLACEHOLDER, $token, $html);
    }

    /**
     * remove the user message from a rendered page before writing the page to the cache,
     * because a message belongs to one request and must never be repeated to another user;
     * only the notification directly before the user message placeholder is removed,
     * so an alert that is part of the page content is never touched;
     * the reverse of add_user_msg
     *
     * @param string $html the rendered html page that should be cached
     * @return string the html without the user message of the rendering request
     */
    static function strip_user_msg(string $html): string
    {
        // the notification never contains a div, so the match cannot start at an alert of the page
        // content and run over the content up to the message before the placeholder
        $pattern = '#<div class="[^"]*' . api::USER_MSG_CLASS . '[^"]*">(?:(?!<div).)*?</div>\s*'
            . '(?=' . preg_quote(api::USER_MSG_PLACEHOLDER, '#') . ')#s';
        return (preg_replace($pattern, '', $html) ?? $html);
    }

    /**
     * add a user message of the current request to a page loaded from the cache
     * by replacing the invisible placeholder before the footer;
     * the placeholder is kept, so that a message can be added to the same page again
     *
     * @param string $html the cached html page read from the database
     * @param string $msg_html the rendered notification of the current request or an empty string
     * @return string the html with the user message of the current request
     */
    static function add_user_msg(string $html, string $msg_html): string
    {
        $result = $html;
        if ($msg_html != '') {
            $result = str_replace(
                api::USER_MSG_PLACEHOLDER,
                $msg_html . api::USER_MSG_PLACEHOLDER,
                $html);
        }
        return $result;
    }


    /*
     * save
     */

    /**
     * add or replace the cached html page for the given url
     * and remember the rendering time in the last update timestamp
     *
     * @param string $url the request url that the cached html page belongs to
     * @param string $html the rendered html page that should be cached
     * @param user_message $msg to collect the problem messages for the requesting user
     * @param DateTime $snap_time when the data of the page has started to be read, by default the time of the write
     * @param int|null $usr_id the user of the page, NO_LOGIN for a page without login or null if not known
     * @return bool true if the cached html page has been saved
     */
    function save_html(
        string       $url,
        string       $html,
        user_message $msg,
        DateTime     $snap_time = new DateTime(),
        ?int         $usr_id = null
    ): bool
    {
        global $cfg;

        $this->load_by_url($url, $msg);
        $this->url = $url;
        $this->html_page = $html;
        // before the config is loaded a visitor may have own changes
        $this->usr_id = $this->page_user($usr_id, $cfg?->ip_user_can_change() ?? true);
        $this->last_update = $snap_time;
        $this->save($msg);
        return $msg->is_ok();
    }

    /**
     * a page without login is public only if no visitor can have own changes, because the cache user of the database
     * does not know the visitor; public, because it decides about the rights, so it is unit tested
     * @param int|null $usr_id the user of the page, NO_LOGIN for a page without login or null if not known
     * @param bool $own_changes true if a visitor without login can change data
     * @return int|null the user to save with the page, null if the page must not be public
     */
    function page_user(?int $usr_id, bool $own_changes): ?int
    {
        $result = $usr_id;
        if ($usr_id === self::NO_LOGIN and $own_changes) {
            $result = null;
        }
        return $result;
    }

    /**
     * remember the json of an api get request for the next request with the same key
     * in the html page field, because the url keyed cache is the same for a page and an api message;
     * a failed cache write is only logged, because the requesting user already has the json
     *
     * @param string $key the cache key of the request created by api_key
     * @param string $json the api json message created for the request
     * @param DateTime $snap_time when the data of the json has started to be read, which is the age of the entry
     * @param user_message $msg of the request, only read to never cache the json of a failed request
     * @return void
     */
    function save_json(string $key, string $json, DateTime $snap_time, user_message $msg): void
    {
        $this->not_saved = '';
        if (!$msg->is_ok()) {
            $this->not_saved = self::NOT_SAVED_MSG . $msg->all_message_text();
        } elseif (!$this->api_cache_allowed()) {
            $this->not_saved = self::NOT_SAVED_SWITCHED_OFF;
        } else {
            // filling the cache is a system action that must also work for a user who cannot change data
            $cac_msg = new user_message(user::system()); // not reported, a failed cache write is only logged
            if (!$this->save_html($key, $json, $cac_msg, $snap_time)) {
                $this->not_saved = self::NOT_SAVED_WRITE . $cac_msg->all_message_text();
                log_warning('caching the api message ' . $key . ' failed because ' . $cac_msg->all_message_text());
            }
        }
    }

    /**
     * remove the cached html pages of one user, so that the next request renders them again
     * instead of showing the data as it has been before the change of that user
     *
     * the key of a personal page ends with the id of the user (see frontend::url_cache_key), so
     * the pages of a user are selected by the end of the key and the page of a user whose id
     * merely starts with the same digits is kept
     *
     * @param int $usr_id the id of the user whose cached pages are outdated
     * @param user_message $msg to report a problem of the delete
     * @return bool true if the cached pages of the user have been removed
     */
    function del_by_user(int $usr_id, user_message $msg): bool
    {
        global $db_con;

        $qp = $db_con->sql_creator()->del_sql_list_by_text(
            self::class, self::FLD_URL, self::user_key($usr_id), sql_par_type::LIKE_L);
        return $db_con->delete($qp, 'cached pages of user ' . $usr_id, $msg);
    }

    /**
     * remove every cached html page, so that the next request of any page renders it again;
     * used when the standard data has changed, which every page of every user can show
     *
     * @param user_message $msg to report a problem of the delete
     * @return bool true if the cached pages have been removed
     */
    function del_all(user_message $msg): bool
    {
        global $db_con;

        $qp = $db_con->sql_creator()->del_sql_all(self::class);
        return $db_con->delete($qp, 'all cached pages', $msg);
    }

    /**
     * remove the cached html pages of all users or of one user, but not the cached api answers,
     * which a write outdates only if they can show the changed object (see del_api)
     *
     * @param user_message $msg to report a problem of the delete
     * @param int $usr_id the user whose pages are removed or zero for the pages of all users
     * @return bool true if the cached pages have been removed
     */
    function del_html(user_message $msg, int $usr_id = 0): bool
    {
        global $db_con;

        $qp = $db_con->sql_creator()->del_sql_list_by_text(
            self::class, self::FLD_URL, self::html_key_pattern($usr_id), sql_par_type::LIKE_R);
        return $db_con->delete($qp, 'cached html pages', $msg);
    }

    /**
     * remove the cached answers of one api e.g. of the result list, of all users or of one user
     *
     * @param string $class the list class of the api e.g. result_list
     * @param user_message $msg to report a problem of the delete
     * @param int $usr_id the user whose answers are removed or zero for the answers of all users
     * @return bool true if the cached api answers have been removed
     */
    function del_api(string $class, user_message $msg, int $usr_id = 0): bool
    {
        global $db_con;

        $qp = $db_con->sql_creator()->del_sql_list_by_text(
            self::class, self::FLD_URL, self::api_key_pattern($class, $usr_id), sql_par_type::LIKE_R);
        return $db_con->delete($qp, 'cached api answers', $msg);
    }

    /**
     * remove the cached html pages and the cached answers of the data apis of all users,
     * because e.g. an import or an update put changes the standard data that every user sees,
     * or of one user, because e.g. the value update job of a user value changes only the results of this user;
     * the other cached answers are kept
     *
     * @param user_message $msg to report a problem of the delete
     * @param int $usr_id the user whose pages and answers are removed or zero for those of all users
     * @return void
     */
    function del_data_answers(user_message $msg, int $usr_id = 0): void
    {
        $this->del_html($msg, $usr_id);
        foreach (self::CACHED_APIS as $class) {
            $this->del_api($class, $msg, $usr_id);
        }
    }

    /**
     * the start of the key of the cached html pages (see frontend::url_cache_key), with the
     * user in the middle for the pages of one user; the delete adds the wildcard at the end, so
     * e.g. the pages of user 3 also match the pages of user 31, which only drops a page too many
     *
     * @param int $usr_id the user of the pages or zero for the pages of all users
     * @return string the key pattern for a delete with sql_par_type::LIKE_R
     */
    static function html_key_pattern(int $usr_id = 0): string
    {
        $result = url_var::MASK . url_var::EQ;
        if ($usr_id > 0) {
            $result .= sql::WILDCARD . self::user_key($usr_id);
        }
        return $result;
    }

    /**
     * the start of the key of the cached answers of one api (see api_key), with the user in the
     * middle for the answers of one user
     *
     * @param string $class the list class of the api e.g. result_list
     * @param int $usr_id the user of the answers or zero for the answers of all users
     * @return string the key pattern for a delete with sql_par_type::LIKE_R
     */
    static function api_key_pattern(string $class, int $usr_id = 0): string
    {
        $lib = new library();
        $result = $lib->class_to_api_route($class) . url_var::PAR;
        if ($usr_id > 0) {
            $result .= sql::WILDCARD . self::user_key($usr_id);
        }
        return $result;
    }


    /*
     * load sql
     */

    /**
     * create the common part of an SQL statement to retrieve a cached html page from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name of the selection fields to make the query name unique
     * @param string $class the name of the child class from where the call has been triggered
     * @param string $ext EXT_PUBLIC to read only the pages without login from the database view
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name, string $class = self::class, string $ext = ''): sql_par
    {
        $qp = parent::load_sql($sc, $query_name . $ext, $class);
        $sc->set_class($class, ext: $ext);

        $sc->set_name($qp->name);
        $sc->set_fields(self::FLD_NAMES);

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a cached html page by url from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $url the request url of the cached html page
     * @param string $ext EXT_PUBLIC to read only the pages without login from the database view
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_url(sql_creator $sc, string $url, string $ext = ''): sql_par
    {
        $qp = $this->load_sql($sc, self::FLD_URL, ext: $ext);
        $sc->add_where(self::FLD_URL, $url);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }


    /*
     * api
     */

    /**
     * create an array for the api json creation
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @return array the filled array used to create the api json message to the frontend
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }

        $vars = [];

        $vars[json_fields::ID] = $this->id();
        $vars[json_fields::URL] = $this->url;
        $vars[json_fields::HTML_PAGE] = $this->html_page;
        $vars[json_fields::LAST_UPDATE] = $this->last_update?->format(DateTimeInterface::ATOM);

        return $vars;
    }


    /*
     * sql write fields
     */

    /**
     * get a list of all database fields that might be changed
     * excluding the internal fields e.g. the database id
     * field list must be corresponding to the db_fields_changed fields
     *
     * @param sql_type_list $sc_par_lst only used for link objects
     * @return array list of all database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        return array_merge(
            parent::db_fields_all(),
            [
                self::FLD_URL,
                self::FLD_HTML_PAGE,
                user_db::FLD_ID,
                fields::FLD_LAST_UPDATE,
            ]
        );
    }

    /**
     * get a list of database field names, values and types that have been updated
     *
     * @param db_cache_page|db_object_seq_id $obj the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list 3 entry arrays with the database field name, the value and the sql type that have been updated
     */
    function db_fields_changed(
        db_cache_page|db_object_seq_id $obj,
        user_message                   $msg,
        sql_type_list                  $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        $lst = parent::db_fields_changed($obj, $msg, $sc_par_lst);
        if ($obj->url !== $this->url) {
            $lst->add_field(
                self::FLD_URL,
                $this->url,
                sql_field_type::TEXT,
                $obj->url
            );
        }
        if ($obj->html_page !== $this->html_page) {
            $lst->add_field(
                self::FLD_HTML_PAGE,
                $this->html_page,
                sql_field_type::TEXT,
                $obj->html_page
            );
        }
        if ($obj->usr_id !== $this->usr_id) {
            $lst->add_field(
                user_db::FLD_ID,
                $this->usr_id,
                sql_field_type::INT,
                $obj->usr_id
            );
        }
        if ($obj->last_update != $this->last_update) {
            $lst->add_field(
                fields::FLD_LAST_UPDATE,
                $this->last_update?->format(sql_db::DATE_FORMAT),
                sql_field_type::TIME,
                $obj->last_update?->format(sql_db::DATE_FORMAT)
            );
        }
        return $lst;
    }


    /*
     * sql fields
     */

    function name_field(): string
    {
        return self::FLD_URL;
    }


    /*
     * db helper
     */

    /**
     * check if the cached html page can be added to the database
     * e.g. reject if the url that is used as the unique key is missing
     *
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @return bool true if everything has been fine
     */
    protected function check(user_message $msg): bool
    {
        if ($this->url == '') {
            $msg->add_err(msg_id::URL_KEY_MISSING, [
                msg_id::VAR_URL_KEY => $this->dsp_id()
            ]);
        }
        return $msg->is_ok();
    }

    /**
     * the pod setting of the url keyed cache, which switches the html pages and the api messages together
     * @return bool false if nothing should be read from or written to the cache, true also before the config is loaded
     */
    private function api_cache_allowed(): bool
    {
        global $cfg;
        return $cfg?->page_cache_allowed() ?? true;
    }

    /**
     * @param int $usr_id the id of the user of a personal page or api message
     * @return string the end of the cache key that names the user e.g. '&u=3'
     */
    private static function user_key(int $usr_id): string
    {
        return url_var::ADD . url_var::USER . url_var::EQ . $usr_id;
    }


    /*
     * debug
     */

    function dsp_id(): string
    {
        $lib = new library();
        $class = $lib->class_to_name($this::class);
        $result = $class;
        if ($this->url != null) {
            $result .= ' ' . $this->url;
        }
        return $result . ' (' . $this->id_field() . ' ' . $this->id() . ')';
    }

    function name(): string|null
    {
        return $this->url;
    }

}
