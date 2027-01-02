<?php

/*

    web/frontend.php - the main html frontend application
    ----------------

    $ui is the suggested var name

    The main sections of this object are
    - api const:         const for the backend api link
    - vars:              the variables of this frontend object
    - construct and map: set the vars of this frontend object to the initial value
    - set and get:       to capsule the vars from unexpected changes
    - session:           start and end a frontend session e.g. incl. the user login
    - user:              get the user of this frontend session
    - execute:           forward a user action to the backend and create the url of the next page
    - view:              create the html code for a view
    - cached page:       serve view-only pages from the cached html pages to reduce the response time
    - log:               forward the log messages to the backend
    - api:               get json messages from the backend
    - internal:          helper functions e.g. to map a view id to the main frontend object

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

namespace Zukunft\ZukunftCom\main\php\web;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

// get library that is shared between the backend and the html frontend
include_once html_paths::SHARED . 'library.php';

// get the api const that are shared between the backend and the html frontend
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'group_id_url.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'url_var.php';

// get the pure html frontend objects
include_once html_paths::USER . 'user.php';
include_once html_paths::EXECUTE . 'calculator_report.php';

include_once html_paths::GROUP . 'group.php';
include_once html_paths::HELPER . 'config.php';
include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HELPER . 'url_mapper.php';
include_once html_paths::HELPER . 'user_request.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'rest_call.php';
include_once html_paths::HTML . 'view_menu.php';
include_once html_paths::COMPONENT . 'component_exe.php';
include_once html_paths::COMPONENT . 'component_link.php';
include_once html_paths::FORMULA . 'formula.php';
include_once html_paths::FORMULA . 'formula_link.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::RESULT . 'result.php';
include_once html_paths::RESULT . 'result_list.php';
include_once html_paths::REF . 'ref.php';
include_once html_paths::REF . 'source.php';
include_once html_paths::SANDBOX . 'combine_named.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::SANDBOX . 'sandbox.php';
include_once html_paths::SANDBOX . 'sandbox_list.php';
include_once html_paths::SANDBOX . 'sandbox_named.php';
include_once html_paths::SANDBOX . 'sandbox_value.php';
include_once html_paths::TYPES . 'type_object.php';
include_once html_paths::TYPES . 'type_list.php';
include_once html_paths::TYPES . 'change_action_list.php';
include_once html_paths::TYPES . 'change_table_list.php';
include_once html_paths::TYPES . 'change_field_list.php';
include_once html_paths::TYPES . 'sys_log_status_list.php';
include_once html_paths::TYPES . 'job_type_list.php';
include_once html_paths::TYPES . 'language_list.php';
include_once html_paths::TYPES . 'language_form_list.php';
include_once html_paths::TYPES . 'share.php';
include_once html_paths::TYPES . 'protection.php';
include_once html_paths::TYPES . 'verbs.php';
include_once html_paths::TYPES . 'phrase_type_list.php';
include_once html_paths::TYPES . 'formula_type_list.php';
include_once html_paths::TYPES . 'formula_link_type_list.php';
include_once html_paths::TYPES . 'source_type_list.php';
include_once html_paths::TYPES . 'ref_type_list.php';
include_once html_paths::TYPES . 'view_type_list.php';
include_once html_paths::TYPES . 'view_link_type_list.php';
include_once html_paths::TYPES . 'component_type_list.php';
include_once html_paths::TYPES . 'component_link_type_list.php';
include_once html_paths::TYPES . 'position_type_list.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VALUE . 'value.php';
include_once html_paths::VALUE . 'value_list.php';
include_once html_paths::VERB . 'verb.php';
include_once html_paths::VIEW . 'view.php';
include_once html_paths::VIEW . 'view_list.php';
include_once html_paths::SYSTEM . 'job.php';
include_once html_paths::SYSTEM . 'language.php';
include_once html_paths::SYSTEM . 'sys_log.php';
include_once html_paths::SYSTEM . 'wikidata_import.php';
include_once html_paths::VIEW . 'view_relation.php';
include_once html_paths::VIEW . 'term_view.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::SHARED_CONST . 'def.php';
include_once html_paths::SHARED_CONST . 'files.php';
include_once html_paths::SHARED_CONST . 'rest_ctrl.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_CONST . 'users.php';
include_once html_paths::SHARED_CONST . 'triples.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_ENUM . 'languages.php';
include_once html_paths::SHARED_ENUM . 'language_codes.php';
include_once html_paths::SHARED_ENUM . 'sys_log_levels.php';
include_once html_paths::SHARED_ENUM . 'table_orders.php';
include_once html_paths::SHARED_ENUM . 'user_profiles.php';
include_once html_paths::SHARED_HELPER . 'mail_sender.php';
include_once html_paths::SHARED_HELPER . 'MapObject.php';
include_once html_paths::SHARED_HELPER . 'Message.php';
include_once html_paths::SHARED_HELPER . 'Translator.php';
include_once html_paths::SHARED_TYPES . 'system_time_type.php';

// TODO Prio 1 deprecate
include_once html_paths::DB . 'db_check.php';
include_once html_paths::DB . 'sql_creator.php';
include_once html_paths::DB . 'sql_db.php';
include_once html_paths::MODEL_HELPER . 'config_numbers.php';
include_once html_paths::MODEL_HELPER . 'data_object.php';
// server admin whitelist, tls and session hardening (file based IP / user whitelist)
include_once html_paths::MODEL_HELPER . 'server_guard.php';
include_once html_paths::MODEL_HELPER . 'db_cache.php';
include_once html_paths::MODEL_HELPER . 'db_cache_page.php';
include_once html_paths::SHARED_TYPES . 'db_cache_types.php';
include_once html_paths::MODEL_IMPORT . 'import.php';
include_once html_paths::MODEL_LANGUAGE . 'language_list.php';
include_once html_paths::MODEL_LOG . 'change_log.php';
include_once html_paths::MODEL_SYSTEM . 'job.php';
include_once html_paths::MODEL_SYSTEM . 'sys_log.php';
include_once html_paths::MODEL_USER . 'user.php';
include_once html_paths::MODEL_USER . 'user_message.php';
include_once html_paths::SHARED_TYPES . 'job_types.php';
include_once html_paths::SHARED_TYPES . 'verbs.php';
include_once html_paths::SHARED_TYPES . 'view_types.php';

// cfg group (alphabetic by FQN)
use Zukunft\ZukunftCom\main\php\cfg\db\db_check;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object as data_object_backend;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_types;
use Zukunft\ZukunftCom\main\php\cfg\helper\server_guard;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\language\language_list as language_list_backend;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\system\job as job_backend;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log as sys_log_backend;
use Zukunft\ZukunftCom\main\php\cfg\user\user as user_backend;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message as backend_user_message;

// web group (alphabetic by FQN)
use Zukunft\ZukunftCom\main\php\web\component\component_exe as component_ui;
use Zukunft\ZukunftCom\main\php\web\component\component_link as component_link_ui;
use Zukunft\ZukunftCom\main\php\web\formula\formula as formula_ui;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link as formula_link_ui;
use Zukunft\ZukunftCom\main\php\web\group\group as group_ui;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\helper\url_mapper;
use Zukunft\ZukunftCom\main\php\web\helper\user_request;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\html\view_menu;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase as phrase_ui;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\ref\ref as ref_ui;
use Zukunft\ZukunftCom\main\php\web\ref\source as source_ui;
use Zukunft\ZukunftCom\main\php\web\result\result as result_ui;
use Zukunft\ZukunftCom\main\php\web\result\result_list as result_list_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\combine_named as combine_named_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object as db_object_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox as sandbox_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_list as sandbox_list_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_named as sandbox_named_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_value as sandbox_value_ui;
use Zukunft\ZukunftCom\main\php\web\system\job as job_ui;
use Zukunft\ZukunftCom\main\php\web\system\language as language_ui;
use Zukunft\ZukunftCom\main\php\web\system\sys_log as sys_log_ui;
use Zukunft\ZukunftCom\main\php\web\system\wikidata_import;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\value\value as value_ui;
use Zukunft\ZukunftCom\main\php\web\value\value_list as value_list_ui;
use Zukunft\ZukunftCom\main\php\web\verb\verb as verb_ui;
use Zukunft\ZukunftCom\main\php\web\view\term_view as term_view_ui;
use Zukunft\ZukunftCom\main\php\web\view\view as view_ui;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\view\view_relation as view_relation_ui;
use Zukunft\ZukunftCom\main\php\web\word\triple as triple_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator_report;

// shared group (alphabetic by FQN)
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\language_codes;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\helper\mail_sender;
use Zukunft\ZukunftCom\main\php\shared\helper\MapObject;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;

use DateTime;
use Exception;
use Random\RandomException;

class frontend
{

    /*
     * api const
     */

    const string PAR_VIEW_ID = 'view'; // if the user has selected a special view, use it
    // the php errors that end a request e.g. the time or the memory limit
    const array FATAL_ERRORS = [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE];
    // the seconds of php time for a page (http/view.php): the server page of a big calculator calculates the page
    // again for each cell of its sensitivity table like its pdf report, which can take more than the 30 seconds of
    // max_execution_time; set only by the entry script, because a limit would also end a long test run
    const int MAX_PAGE_TIME_SEC = calculator_report::MAX_TIME_SEC;

    // the lists whose api answers are cached (see db_cache_page::api_key)
    const array API_CACHED_LISTS = [phrase_list_ui::class, value_list_ui::class, result_list_ui::class];
    // the cached api answers that a write of an object outdates, by the class of the changed object:
    // every list names the phrases, so a changed word, triple or verb (part of the triple name) or
    // the word of a formula outdates all of them, whereas e.g. a changed source only the value lists
    const array API_LISTS_OUTDATED_BY = [
        word_ui::class => self::API_CACHED_LISTS,
        triple_ui::class => self::API_CACHED_LISTS,
        verb_ui::class => self::API_CACHED_LISTS,
        phrase_ui::class => self::API_CACHED_LISTS,
        formula_ui::class => self::API_CACHED_LISTS,
        formula_link_ui::class => [result_list_ui::class],
        group_ui::class => [value_list_ui::class, result_list_ui::class],
        value_ui::class => [value_list_ui::class, result_list_ui::class],
        result_ui::class => [result_list_ui::class],
        source_ui::class => [value_list_ui::class],
        ref_ui::class => [phrase_list_ui::class],
        term_view_ui::class => [phrase_list_ui::class],
    ];
    // the objects that no cached api answer shows, so their write keeps all of them
    const array API_LISTS_KEPT_BY = [
        view_ui::class,
        view_relation_ui::class,
        component_ui::class,
        component_link_ui::class,
        user_ui::class,
        language_ui::class,
    ];
    // the objects that are not part of the cached config values and their phrase names, so their write keeps the cached config
    const array CONFIG_KEPT_BY = [
        formula_ui::class,
        formula_link_ui::class,
        source_ui::class,
        ref_ui::class,
        result_ui::class,
        term_view_ui::class,
        view_ui::class,
        view_relation_ui::class,
        component_ui::class,
        component_link_ui::class,
    ];
    // with one of these url or session vars a request is no plain view of a visitor (see can_be_public_page), because
    // e.g. the user of a shared link gets a notice and the message of an action is shown once and then dropped
    const array URL_VARS_NOT_PUBLIC = [
        url_var::USER,
        url_var::SESSION_TOKEN,
        url_var::POST_SUBMIT,
        url_var::DEBUG,
    ];
    const array SESSION_VARS_NOT_PUBLIC = [
        url_var::SESSION_LOGGED,
        url_var::SESSION_REDIRECT_MSG,
        url_var::SESSION_REPORT_PDF,
    ];


    /*
     * vars
     */

    private float $start_time; // the start time to detect long runners
    private string $code_name; // the name of the call script to locate issues
    private string $msg; // messages that should be shown to the user asap

    // false if the request's anti-csrf session token did not match the session token any more
    // (e.g. the session has expired); set by start() and read by http/view.php to recover the
    // session gracefully instead of running the action (see session_recovery_url)
    public bool $session_token_valid = true;

    // false in a workflow test: the signup and the activation still write to the database, but neither
    // switch the php session of the streamed test run (its headers are already sent) nor send a mail
    public bool $live_request = true;

    // the main data cache of the frontend
    public ?data_object $dto = null;
    // the pdf that a request with url_var::REPORT has created and the name of its page, which the entry point keeps for the request of the file
    public string $report_pdf = '';
    public string $report_name = '';
    // the step of the pdf report that a request with url_var::REPORT is doing, to name it if the report fails
    private ?msg_id $report_step_id = null;
    // the colours and the font that the start of the page has been sent with, so that the colours of the user follow only if they differ
    private string $loading_theme = '';


    /*
     * construct and map
     */

    /**
     * define the settings for this word object
     */
    function __construct(string $code_name = '')
    {
        $this->set_start_time();
        $this->set_code_name($code_name);
        $this->dto = new data_object();
    }


    /*
     * set and get
     */

    private function set_start_time(): void
    {
        $this->start_time = microtime(true);
    }

    private function set_code_name(string $code_name): void
    {
        $this->code_name = $code_name;
    }


    /*
     * session
     */

    /**
     * TODO Prio 3 to be deprecated and replaced with ?
     * start a frontend session with direct db access
     *
     * @param string $code_name the unique identifier for the initial called code part
     * @param Message $msg to collect any messages and suggested solutions for the user
     * @param array $url_arr the parameters given with the url for the request
     * @return sql_db
     */
    function start(string $code_name, Message $msg, array $url_arr = []): sql_db
    {
        global $sys;
        $sys->script = $code_name;
        // show the main processing steps from '&debug=9' upward (url_var::DEBUG_LEVEL_MAIN_STEP)
        // to see the request lifecycle without the message flood of the levels above
        log_debug('start script ' . $code_name, url_var::DEBUG_LEVEL_MAIN_STEP);
        $sys->times->switch(system_time_type::INIT);

        // TODO Prio 2 check if cookies are actually needed
        // resume session (based on cookies)
        $this->start_session();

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

        $sys->pod_name = POD_NAME;

        log_debug($code_name . ': session_start');

        // log environment
        /*
        if ($echo_env) {
            $lib = new library();
            echo $lib->env_to_log() . "\n";
            phpinfo(INFO_GENERAL);
        }
        */

        // the language of the page url for the ui texts
        $url_lan = self::url_language($url_arr);

        // an invalid session token no longer blocks the db open: the page is still shown (the action
        // is skipped in http/view.php), so the user gets a helpful page instead of a hard failure
        $db_con = $this->open_db($code_name, $url_lan);

        // a data change (a submit of an add, edit or delete mask) must carry the session token that
        // every crud form emits as a hidden field; when it is missing or wrong the action is never
        // run (fail closed against csrf), so an attacker cannot csrf a victim into a change; the
        // recovery (show the login page for a logged in user, else the page again) is done in
        // http/view.php based on this flag (see session_recovery_url); checked after the db open,
        // because only the loaded types tell which view of this pod is e.g. the logout; a refused change is a finding
        // and not written to the system log
        $this->session_token_valid = self::request_token_valid($url_arr, $_SESSION[url_var::SESSION_TOKEN] ?? '');
        if (!$this->session_token_valid) {
            log_finding('request for mask ' . ($url_arr[url_var::MASK] ?? 0) . ' with a missing or invalid session token');
        }

        // the language of the page for the api calls (rest_call::url_with_language) and the links,
        // which is known only after the db open has loaded the languages; only a frontend message
        // carries it, because http/setup.php starts with a backend message
        if ($msg instanceof user_message_ui and $db_con->is_open()) {
            $msg->lan = self::known_language($url_lan, $sys->typ_lst->lan, $msg);
        }
        return $db_con;
    }

    /**
     * start the session once per request, because the cached page of a visitor needs it before the start (see
     * public_page_or_null), and check in any case if the request is allowed
     * @return void only if no active whitelist rejects the request
     */
    private function start_session(): void
    {
        // in prod/test upgrade a plain-http request to https first, then harden the session cookie
        // (httponly/secure/samesite, use_strict_mode and hsts on tls) before the session starts
        server_guard::enforce_tls();
        if (session_status() != PHP_SESSION_ACTIVE) {
            server_guard::harden_session();
            session_start();
        }
        if (empty($_SESSION[url_var::SESSION_TOKEN])) {
            // no (or an expired) session: create a new token so the page can be shown again
            try {
                $_SESSION[url_var::SESSION_TOKEN] = bin2hex(random_bytes(32));
            } catch (RandomException $e) {
                log_err('RandomException ' . $e->getMessage());
            }
        }

        // enforce the file based IP / user whitelist activated on the server admin page;
        // done before opening the database so an IP reject also works while the db is offline
        server_guard::enforce();
    }

    /**
     * @param array $url_arr the parameters given with the url for the request in any url format
     * @return string|null the code id of the language that the url names e.g. "de" for "q=de" or for the
     *                     human url "language=de" (see url_mapper::language_of_url); null if none
     */
    static function url_language(array $url_arr): ?string
    {
        return new url_mapper()->language_of_url($url_arr);
    }

    /**
     * the language of the page if the url names a known language
     * an unknown code is reported as a notice and not used, so the page is in the default language
     * and no api call and no link repeats the unknown code
     *
     * @param string|null $url_lan the code id of the language that the url names; null if none
     * @param language_list_backend $lan_lst the languages of the pod
     * @param user_message_ui $msg to tell the user that the language is not known
     * @return string|null the code id of the language of the page e.g. "de"; null for the default language
     */
    static function known_language(?string $url_lan, language_list_backend $lan_lst, user_message_ui $msg): ?string
    {
        $result = $url_lan;
        if ($url_lan !== null and !$lan_lst->has_code_id($url_lan)) {
            // only a notice, so that no step of this request is skipped
            $msg->add(msg_id::LANGUAGE_UNKNOWN, [
                msg_id::VAR_LANGUAGE => $url_lan,
                msg_id::VAR_NAME_LIST => implode(', ', $lan_lst->code_ids())
            ], true);
            $result = null;
        }
        return $result;
    }

    /**
     * the url of the request without the language if it is not known, after the notice of
     * known_language, so that the page is cached once for all unknown codes and no link repeats it
     *
     * @param array $url_array the url of the request e.g. [url_var::LANGUAGE => 'xx']
     * @param user_message_ui $msg_ui with the known language of the page or null
     * @return array the url without url_var::LANGUAGE if the page has no known language, else unchanged
     */
    static function url_without_unknown_language(array $url_array, user_message_ui $msg_ui): array
    {
        if ($msg_ui->lan === null) {
            unset($url_array[url_var::LANGUAGE]);
        }
        return $url_array;
    }

    /**
     * the url of the page with the language that it is shown in, which frontend::start takes from the url of the
     * request, so that e.g. the back page of a blocked change, whose url names no language (see http/view.php), is
     * cached in that language and not as the page in the default language
     *
     * @param array $url_array the url of the page e.g. [url_var::MASK => views::LANGUAGE_SELECT]
     * @param user_message_ui $msg_ui with the known language of the page or null for a page without language
     * @return array the url with url_var::LANGUAGE set to the language of the page or without it if the page has none
     */
    static function url_with_page_language(array $url_array, user_message_ui $msg_ui): array
    {
        unset($url_array[url_var::LANGUAGE]);
        if ($msg_ui->lan !== null) {
            $url_array[url_var::LANGUAGE] = $msg_ui->lan;
        }
        return $url_array;
    }

    /**
     * the language of the ui texts ($mtr) of the page (see docs/llm/state-and-messages.md)
     *
     * @param string|null $url_lan the code id of the language of the page url; null if the url names none
     * @param string $cfg_lan the code id of the configured ui language
     * @return string the language of the url if it is a language of the start pages with a translation file e.g. "zh"
     *                or a regional variant of such a language e.g. "de_ch", else the configured one; only a language
     *                of the list, because the url is never part of a file path
     */
    static function ui_language(?string $url_lan, string $cfg_lan): string
    {
        $result = $cfg_lan;
        $page_lan_lst = [languages::DEFAULT, ...languages::DATA_LANGUAGES, ...array_keys(languages::VARIANT_BASE)];
        $is_page_lan = in_array($url_lan, $page_lan_lst, true);
        if ($is_page_lan and Translator::has_texts($url_lan)) {
            $result = $url_lan;
        }
        return $result;
    }

    /**
     * true if the request will trigger a state change through url_to_action, i.e. it is either a
     * form submit (the post submit marker, e.g. a crud change, login, signup, import or paste) or a
     * get action mask (see is_get_action).
     * this is the single decision shared by the dispatch in view.php and the anti-csrf token gate
     * below, so the two can never drift apart and leave an action reachable without a token
     *
     * @param array $url_arr the parameters given with the url for the request
     * @return bool true if the request triggers an action (and therefore must carry the session token)
     */
    static function request_triggers_action(array $url_arr): bool
    {
        $is_post_action = isset($url_arr[url_var::POST_SUBMIT]);
        $result = ($is_post_action or self::is_get_action($url_arr));
        return $result;
    }

    /**
     * @param array $url_arr the parameters given with the url for the request
     * @return bool true if the mask acts on a plain get (views::GET_ACTION_CODE_IDS: logout and error_update)
     */
    static function is_get_action(array $url_arr): bool
    {
        $msk_code_id = url_var::view_code_id($url_arr[url_var::MASK] ?? 0);
        return in_array($msk_code_id, views::GET_ACTION_CODE_IDS, true);
    }

    /**
     * @param mixed $msk the id or the code id of the requested view
     * @return bool true if an ip user may not open the view on a pod that does not permit its changes; also for an id
     *              whose view is not known, so that the block is never weaker if the views cannot be read
     */
    static function view_blocked_for_ip(mixed $msk): bool
    {
        return url_var::is_view_unknown($msk)
            or in_array(url_var::view_code_id($msk), views::IP_BLOCKED_MASKS_CODE_IDS, true);
    }

    /**
     * tell the user if the url names another user (url_var::USER) e.g. in a link shared by another
     * user, because the page is always created for the user of the session, never for the url user
     *
     * @param array $url_array the url of the request
     * @param user_message_ui $msg_ui with the requesting user, which gets the notice
     * @return bool true if the url names no user or the requesting user
     */
    static function url_user_matches(array $url_array, user_message_ui $msg_ui): bool
    {
        $result = true;
        if (array_key_exists(url_var::USER, $url_array)) {
            $url_usr_id = (int)$url_array[url_var::USER];
            if ($url_usr_id != ($msg_ui->usr?->id() ?? 0)) {
                // only a notice, so that no step of this request is skipped
                $msg_ui->add(msg_id::URL_USER_NOT_SESSION_USER, [msg_id::VAR_ID => $url_usr_id], true);
                $result = false;
            }
        }
        return $result;
    }

    /**
     * the url of the request without the user of the url if it is not the requesting user, after the
     * notice of url_user_matches, so that no link of the page repeats the url user and the notice is
     * shown only once e.g. after an expired session (see docs/llm/state-and-messages.md)
     *
     * @param array $url_array the url of the request e.g. [url_var::USER => 11]
     * @param user_message_ui $msg_ui with the requesting user, which gets the notice
     * @return array the url without url_var::USER if it names another user, else unchanged
     */
    static function url_without_foreign_user(array $url_array, user_message_ui $msg_ui): array
    {
        if (!self::url_user_matches($url_array, $msg_ui)) {
            unset($url_array[url_var::USER]);
        }
        return $url_array;
    }

    /**
     * the url of the page after an action as a plain get (POST-Redirect-GET), so the address bar
     * shows the next page and a reload does not repeat the action; the submit marker, the session
     * token and a typed password are left out, because a url is visible and stored in the history
     *
     * @param array $url_array the url of the next page as returned by url_to_action
     * @param user_message_ui $msg_ui with the user after the action, whose id the next url carries if logged in,
     *                                and the language of the page, which the next url carries if it is not the default
     *                                and which selects the static start page e.g. index_de.html
     * @return string the url to redirect to, or empty if the next page is itself an action (e.g. logout)
     */
    static function redirect_url(array $url_array, user_message_ui $msg_ui): string
    {
        $drop = array_merge([url_var::POST_SUBMIT, url_var::USER], url_var::SECRET_VARS);
        $next_url = array_diff_key($url_array, array_flip($drop));
        // the user of the next page, which differs from the posted one after a login or logout
        $usr_id = $msg_ui->usr?->id_for_url() ?? 0;
        if ($usr_id > 0) {
            $next_url[url_var::USER] = $usr_id;
        }
        // the language of the page, because e.g. the back target of a save names none
        $lan = $msg_ui->lan ?? languages::DEFAULT;
        if ($lan != languages::DEFAULT) {
            $next_url[url_var::LANGUAGE] = $lan;
        }
        $result = '';
        if (array_key_exists(url_var::START_PAGE, $next_url)) {
            // e.g. the login from the static start page returns to it in its language, which is the same for every user
            $result = html_base::start_page_url($lan);
        } elseif (!self::request_triggers_action($next_url)) {
            $next_page = api::MAIN_SCRIPT . url_var::PAR . http_build_query($next_url);
            $result = new html_base()->url_with_id_var($next_page);
        }
        return $result;
    }

    /**
     * decide whether a request may proceed with respect to the anti-csrf session token
     * every request that triggers an action (see request_triggers_action) - a crud change, a login,
     * signup, import or paste submit, but also a get action mask like logout or error_update - must
     * carry the session token that the form emits as a hidden field or the action link appends as a
     * url param; without it an attacker could csrf a victim into an action, so a missing or wrong
     * token is rejected (fail closed). samesite=lax still sends the cookie on a top-level cross-site
     * get, so the get actions need the token too. a plain get navigation triggers no action and needs
     * no token; a non-action request that still sends a token is rejected only when it does not match
     *
     * @param array $url_arr the parameters given with the url for the request
     * @param string $session_token the anti-csrf token stored in the current session
     * @return bool true if the request may proceed
     */
    static function request_token_valid(array $url_arr, string $session_token): bool
    {
        $sent_token = $url_arr[url_var::SESSION_TOKEN] ?? '';
        // an id whose view is not known can be a get action
        $token_required = (self::request_triggers_action($url_arr)
            or url_var::is_view_unknown($url_arr[url_var::MASK] ?? 0));
        $result = true;
        if ($token_required or $sent_token != '') {
            $result = $session_token != '' && hash_equals($session_token, $sent_token);
        }
        return $result;
    }

    /**
     * decide how to recover a request whose session token is not valid any more (see start()):
     * - a non-ip user that has been logged in is sent to the login page with the requested page as
     *   the '9'-prefixed back target, so after re-login the user returns to where they were
     * - for any other request (no login hint or an ip user) null is returned: the caller just shows
     *   the requested page again (a new token was created at session start) and skips the action
     *
     * @param bool $token_valid whether the session token of the request is still valid
     * @param bool $is_logged_in true if the session indicates a logged-in (non-ip) user
     * @param array $url_array the parameters of the requested page, used as the back target
     * @return array|null the login page url with the back params, or null to show the page as usual
     */
    static function session_recovery_url(bool $token_valid, bool $is_logged_in, array $url_array): ?array
    {
        $result = null;
        if (!$token_valid and $is_logged_in) {
            $back_arr = html_base::back_url_array($url_array);
            $result = array_merge([url_var::MASK => html_base::view_for_url(views::LOGIN)], $back_arr);
        }
        return $result;
    }

    /**
     * central authorization for the admin only masks (views::ADMIN_MASK_CODE_IDS, e.g. the admin main and
     * the complete system view): only an admin (or the higher system user, or the reserved system
     * test user that keeps the system privileges but displays like a normal user) may render or act
     * on them, so the dispatch refuses the request once here instead of relying on scattered per
     * renderer is_admin checks that each admin mask would otherwise have to repeat (see url_to_html / url_to_action)
     *
     * @param int|string $view_id the resolved view id (or code id) of the request
     * @param user_message_ui $msg_ui carries the requesting user (null for an anonymous request) and tells the user why the admin mask is not shown
     * @return bool true if the request is for an admin mask that the user may not access
     */
    private function admin_mask_denied(int|string $view_id, user_message_ui $msg_ui): bool
    {
        $usr = $msg_ui->usr;
        $denied = false;
        // an id whose view is not known can be an admin view
        if (url_var::is_view_unknown($view_id)
            or in_array(url_var::view_code_id($view_id), views::ADMIN_MASK_CODE_IDS, true)) {
            if ($usr == null or !$usr->can_use_admin_masks()) {
                $msg_ui->add(msg_id::ADMIN_MASK_DENIED, []);
                $denied = true;
            }
        }
        return $denied;
    }

    /**
     * the admin mask check of every mask that can decide the object of a request; public, because it decides who may
     * act on an admin mask, so it is unit tested
     *
     * @param int|string $view the id or the code id of the requested view
     * @param array $url_array the url of the request with the origin and the '9'-prefixed back mask as id or code id
     * @param user_message_ui $msg_ui with the requesting user and to tell why the admin mask is not shown
     * @return bool true if the requested view, the origin mask or for a confirm view the back mask is an admin mask that the user may not access
     */
    function admin_url_denied(int|string $view, array $url_array, user_message_ui $msg_ui): bool
    {
        $origin_view = $url_array[url_var::ORIGIN_MASK] ?? 0;
        $back_view = $url_array[url_var::BACK . url_var::MASK] ?? 0;
        // a confirm view takes its object from the origin or the back mask (see dbo_for_url); the back mask of
        // another view is only the target after e.g. a login, where the user is not known yet
        $is_confirm = in_array(url_var::view_code_id($view), views::CONFIRM_MASKS_CODE_IDS, true);
        return ($this->admin_mask_denied($view, $msg_ui)
            or $this->admin_mask_denied($origin_view, $msg_ui)
            or ($is_confirm and $this->admin_mask_denied($back_view, $msg_ui)));
    }

    /**
     * TODO Prio 1 to be deprecated and use the api only for the frontend
     * open the database connection and load the base cache
     * @param string $code_name the place that is displayed to the user e.g. add word
     * @param string|null $url_lan the code id of the language of the page url for the ui texts; null to use the configured language
     * @return sql_db the open database connection
     */
    private function open_db(string $code_name, ?string $url_lan): sql_db
    {

        global $db_con;    // the database connection
        global $sys;       // the system time control including the preloaded types and system configuration that change rarely and is not user-specific and for easy check how many times the code writes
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
            // a web request never creates the database, because its open may fail only for a moment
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
            $sys_msg = new backend_user_message(user_backend::system());
            if (!$db_chk->db_check($db_con, $sys_msg)) {
                echo "\n";
                echo $sys_msg->all_message_text();
                $db_con->close();
                $db_con = null;
            }

            // skip the start-up loading if the database check has failed and the connection has been closed,
            // because continuing without a database would end in a fatal crash that hides the fail message
            if ($db_con != null) {

                // create a virtual one-time system user to load the system users
                $usr_sys = new user_backend();
                $usr_sys->id = users::SYSTEM_ID;
                $usr_sys->name = users::SYSTEM_NAME;

                // preload all types, with one database read from the cached types json when available
                // or with one select per type list if the cache is missing or outdated
                $sys->times->switch(system_time_type::LOAD_TYPES);
                $sys->load_type_lists_cached($db_con, $sys_msg);

                // load system configuration
                $sys->times->switch(system_time_type::LOAD_SYS_CONFIG);
                // TODO Prio 2 cache the system config json and detect
                $cfg = new config_numbers($usr_sys);
                $cfg->load_cfg($sys_msg, null, $usr_sys);
                $mtr = new Translator(self::ui_language($url_lan, $cfg->language()));

                // honor the pod switch for the types cache, which is only known once the config is loaded
                $sys->typ_lst->reload_if_cache_denied($db_con, $sys_msg, $cfg->cache_allowed(db_cache_types::TYPES));

                $cac = new data_object_backend($usr_sys);
                if (!$sys->typ_lst->from_cache()) {
                    // check the change log references only after a fresh type load, because
                    // they can only be incomplete if the types have changed in the database
                    $log = new change_log($usr_sys);
                    $db_changed = $log->create_log_references($db_con, $sys_msg);

                    // reload the type list if needed and trigger an update in the frontend
                    // even tough the update of the preloaded list should already be done by the single adds
                    if ($db_changed) {
                        $sys->load_type_lists($db_con, $sys_msg);
                    }
                }
                // the ip block and the token check compare code ids before the view cache of the frontend is loaded
                $sys->typ_lst->load_view_code_ids($db_con, $sys_msg);
            }

        }
        $sys->times->switch(system_time_type::DEFAULT);
        return $db_con;
    }

    /**
     * start a frontend session via api
     *
     * @param string $title the name of the called frontend view for logging
     * @return string the page header
     */
    function start_ui(string $title, user_message_ui $msg_ui): string
    {
        global $mtr;
        $result = '';

        // resume session (based on cookies)
        // TODO Prio 2 review session start and end calls
        // enforce tls (prod/test) then harden the session cookie before the session starts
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

        // enforce the file based IP / user whitelist activated on the server admin page
        server_guard::enforce();

        // just for cache loading
        // TODO Prio 2 switch to user setting later
        $mtr = new Translator(language_codes::SYS);
        $usr = $this->get_user();

        $this->load_cache($msg_ui);

        // html header
        $html = new html_base();
        echo $html->header($title, $msg_ui, '', language_codes::SYS, THIS_URL);

        if (SYS_LOG_URL != '') {
            $result .= $this->log_info('start ' . $this->code_name);
        }
        return $result;
    }

    /**
     * write the execution time if it took too long
     * and because the frontend is using direct database access
     * close the database connection
     * @param sql_db $db_con the database connection open on start
     * @param float $start_time the start time of the calling script
     * @return string any error messages if the closing fails or if the execution time should be shown
     */
    function end(sql_db $db_con, float $start_time = 0): string
    {
        global $sys;
        if ($start_time != 0) {
            // the time from the first line of the calling script until this frontend object has been
            // created, i.e. the includes and the const setup that no other section measures
            $sys->times->add($this->start_time - $start_time, system_time_type::SCRIPT_LOADING);
            $duration = microtime(true) - $start_time;
        } else {
            $duration = microtime(true) - $this->start_time;
        }
        // a slow page is a finding, which the developer sees in the system times, so that the really time critical
        // parts can be improved; it is not written to the system log, because the admin cannot act on a single page
        $msg_ui = new user_message_ui(); // not reported: the page has been sent already, so a config problem only means that the fallback limits are used
        $log_level = $this->slow_request_log_level($duration, $msg_ui);
        $slow_txt = 'script ' . $sys->script . ' took ' . round($duration, 3) . ' seconds';
        if ($log_level == sys_log_levels::FINDING_ID) {
            log_finding($slow_txt, 'frontend->end');
        } elseif ($log_level == sys_log_levels::DEBUG_ID) {
            log_debug($slow_txt);
        }

        // Free result test
        //mysqli_free_result($result);

        // Closing connection (which reports itself at url_var::DEBUG_LEVEL_MAIN_STEP)
        $db_con->close();

        log_debug('end script ' . $sys->script, url_var::DEBUG_LEVEL_MAIN_STEP);

        if (SYS_LOG_URL != '') {
            return $this->log_info('end ' . $this->code_name);
        } else {
            return '';
        }
    }

    /**
     * the log level of a page of the given duration, based on the response time limits of the frontend behaviour
     * (config.yaml user > default > frontend > behaviour > response time > log resp. detail)
     *
     * @param float $duration the seconds that the page has taken
     * @param user_message_ui $msg_ui to report a problem of reading the config
     * @return int|null the finding id above the detail limit, the debug id above the log limit or null if fast enough
     */
    function slow_request_log_level(float $duration, user_message_ui $msg_ui): ?int
    {
        global $ui_sys;
        $log_names = [triples::RESPONSE_TIME, words::LOG, words::FRONTEND, words::BEHAVIOUR];
        $detail_names = [triples::RESPONSE_TIME, words::DETAIL, words::FRONTEND, words::BEHAVIOUR];
        $log_limit = (float)($ui_sys?->cfg?->get_by($log_names, $msg_ui, def::FALLBACK_RESPONSE_TIME_LOG) ?? def::FALLBACK_RESPONSE_TIME_LOG);
        $detail_limit = (float)($ui_sys?->cfg?->get_by($detail_names, $msg_ui, def::FALLBACK_RESPONSE_TIME_DETAIL) ?? def::FALLBACK_RESPONSE_TIME_DETAIL);
        $result = null;
        if ($duration > $detail_limit) {
            $result = sys_log_levels::FINDING_ID;
        } elseif ($duration > $log_limit) {
            $result = sys_log_levels::DEBUG_ID;
        }
        return $result;
    }

    /**
     * load the frontend cache once upfront via api
     * @param user_message_ui $msg_ui to collect the load errory
     * @return bool true if all is loaded without problems
     */
    function load_cache(user_message_ui $msg_ui): bool
    {
        global $sys;
        $sys->times->switch(system_time_type::LOAD_FRONTEND);
        if ($this->dto?->typ_lst_cache == null) {
            $api_msg = $this->api_get(type_lists::class, $msg_ui);
            if ($api_msg == '' or $api_msg == null) {
                $msg_ui->add(msg_id::API_MESSAGE_EMPTY, [
                    msg_id::VAR_REQUEST => 'load cache'
                ]);
            } else {
                $this->set_type_cache($api_msg, $msg_ui);
                // the time of this message is the mapping of the types api message to the frontend objects
                log_debug('type cache set from the api message', url_var::DEBUG_LEVEL_MAIN_STEP);
            }
        }
        // continue with the section of the caller e.g. url to html
        $sys->times->switch();
        return $msg_ui->is_ok();
    }

    function set_cache(data_object $dto): void
    {
        $this->dto = $dto;
    }

    /**
     * load the frontend cache from a dummy api message instead of an api call
     * TODO Prio 2 move to test to avoid usage of backend in frontend
     *
     * @param user_message_ui $msg_ui the backend user used for the import e.g. of the system views
     * @param string $api_msg the cache api message that the caller reads from the test resource,
     *                        because the path of a test file is never known by the frontend;
     *                        without a default, so that a caller cannot silently get an empty cache
     * @return void
     */
    function load_dummy_cache_from_test_resources(user_message_ui $msg_ui, string $api_msg): void
    {
        if ($this->dto?->typ_lst_cache == null) {
            $this->set_type_cache($api_msg, $msg_ui);
        }
        // load the system view from resource json if not already included in the cache
        if ($this->dto->msk_lst == null) {
            $imp = new import();
            $imp->usr = $msg_ui->usr;
            $msg = new backend_user_message();
            $json_str = file_get_contents(files::SYSTEM_VIEWS);
            $size = strlen($json_str);
            $json_array = json_decode($json_str, true);
            $dto = $imp->get_data_object($json_array, $msg, $size);
            $api_msg = $dto->view_list()->api_json([], $msg);
            $this->set_view_cache($api_msg);
            $msg_ui->merge($msg);
        }
    }

    /**
     * set the frontend cache once upfront base on the api message
     * used for the unit test without api calls
     *
     * @param string|null $api_msg with the api message as a string
     * @param user_message_ui $msg_ui to collect the mapping errors
     * @return void
     */
    function set_type_cache(?string $api_msg = null, user_message_ui $msg_ui = new user_message_ui()): void
    {
        if ($this->dto?->typ_lst_cache == null) {
            if ($this->dto == null) {
                $this->dto = new data_object();
            }
            $this->dto->typ_lst_cache = new type_lists();
            if ($api_msg != null) {
                $this->dto->typ_lst_cache->set_from_json($api_msg, $msg_ui);
            }
        }
    }

    /**
     * set the frontend view cache once upfront base on the api message
     * used for the unit test without api calls
     *
     * @param string|null $api_msg with the api message as a string
     * @return void
     */
    function set_view_cache(?string $api_msg = null): void
    {
        if ($this->dto?->msk_lst == null) {
            if ($this->dto == null) {
                $this->dto = new data_object();
            }
            $this->dto->msk_lst = new view_list($api_msg);
        }
    }


    /*
     * user
     */

    function get_user(): user_ui
    {
        $usr = new user_ui();
        return $usr;
    }


    /*
     * execute
     */

    /**
     * execute the user request e.g. a database update and create the url for the next page
     * the execution should be done via api
     *
     * @param array $url_array the parsed url as an array
     * @param user_message_ui $msg_ui to enrich with potential errors; carries the requesting user, which is replaced on successful login
     * @param data_object $dto the frontend cache used to reduce the backend loading for the html code creation
     * @param bool $do_it can be set to false for unit testing without executing the exaction
     * @param array $upload the entry of the file uploaded on the import view as php gives it in $_FILES; empty for no upload
     * @param bool $is_uploaded true if php has received the file of $upload with this request (is_uploaded_file)
     * @return array the url array to display the result and the next step
     */
    function url_to_action(
        array           $url_array,
        user_message_ui $msg_ui,
        data_object     $dto = new data_object(),
        bool            $do_it = true,
        array           $upload = [],
        bool            $is_uploaded = false
    ): array
    {
        // the requesting user of this request (docs/llm/state-and-messages.md); a request without
        // a known user (e.g. before the first login) acts as an anonymous ip-only user, and the
        // login actions below replace the local var by reference, so the switched user is written
        // back to the message after the dispatch
        $usr_ui = $msg_ui->usr ?? new user_ui();

        // init the url to show the result to the user and for the next step
        $url = $url_array;

        // detect the url format and map it to standard keys
        $url_map = new url_mapper();
        $url_array = $url_map->url_to_standard($url_array, $msg_ui);

        // get vars for the main entries just to make code more readable
        $view = $url_array[url_var::MASK];
        $step = $url_array[url_var::STEP];
        $action = $url_array[url_var::ACTION] ?? null;
        $id = $url_array[url_var::ID] ?? 0; // the database id of the prime object to display
        $lan = $url_array[url_var::LANGUAGE] ?? languages::DEFAULT;

        // a request can name the button the user has pressed instead of the process step
        // (e.g. 'a=save' instead of 'z=1'), so the step is derived from the user reaction
        // (url_var::action_step): save and fill lead to the confirm view, confirm writes the
        // change and cancel stops the process. a request that names the step keeps it, and a
        // crud action (e.g. 'a' to add an object) triggers no process step and stays at the base
        if ($action != null and $step == url_var::STEP_BASE) {
            $step = url_var::action_step($action);
            $url_array[url_var::STEP] = $step;
        }

        // central admin mask authorization: refuse to act on an admin only view for a non-admin user
        // and send them to the start view, so an admin action cannot be triggered without the rights
        if ($this->admin_url_denied($view, $url_array, $msg_ui)) {
            return self::start_view_url();
        }

        // an unconfirmed change to a sandbox object is first shown in the confirm change view
        // so the user can check the impact before it is written to the database; the change
        // fields stay in the url so the confirm view can show the pending change
        $msk_code_id = url_var::view_code_id($view);
        $confirm_view = $this->confirm_view_id($view, $step);
        if ($confirm_view != 0) {
            // before showing the confirm view validate the entered data so the user gets an orange
            // warning on the edit view (e.g. for an empty name) instead of confirming an invalid change;
            // the crud action is passed so checks that do not apply are skipped, e.g. an empty name
            // when the object is being deleted
            // TODO Prio 1 add an error message e.g. if the $dbo is null
            $dbo = $this->dbo_for_url($view, $url_array);
            if ($dbo instanceof db_object_ui) {
                $crud = match (true) {
                    in_array($msk_code_id, views::DEL_MASKS_CODE_IDS, true) => url_var::CRUD_DELETE,
                    in_array($msk_code_id, views::ADD_MASKS_CODE_IDS, true) => url_var::CRUD_CREATE,
                    default => url_var::CRUD_UPDATE,
                };
                $dbo->url_mapper($url_array, $msg_ui, $dto);
                if (!$dbo->input_valid($msg_ui, $crud, $url_array)) {
                    return $url;
                }
            }
            $url[url_var::MASK] = $confirm_view;
            // the confirm mask does not encode the object type, so the mask of the change travels as
            // origin mask; cancel and the post-write redirect return via the '9'-prefixed back target
            // to the page that has opened the change, or without one to the object's own view + id;
            // the start page shows no object, so a change opened there also returns to the object
            $url[url_var::ORIGIN_MASK] = $view;
            $back_view = $url_array[url_var::BACK . url_var::MASK] ?? views::START_CODE;
            if (url_var::view_code_id($back_view) === views::START_CODE) {
                $url[url_var::BACK . url_var::MASK] = $this->base_view($view);
                if ($id != 0) {
                    $url[url_var::BACK . url_var::ID] = $id;
                }
            }
            $url[url_var::STEP] = url_var::STEP_CONFIRMED;
            return $url;
        }

        match (true) {
            $msk_code_id === views::LOGIN => $url = $this->action_login($url_array, $msg_ui, $usr_ui, $do_it),
            $msk_code_id === views::SIGNUP => $url = $this->action_signup($url_array, $msg_ui, $usr_ui, $do_it),
            $msk_code_id === views::LOGIN_ACTIVATE => $url = $this->action_login_activate($url_array, $msg_ui, $usr_ui, $do_it),
            $msk_code_id === views::LOGOUT => $url = $this->action_logout($usr_ui, $msg_ui, $do_it, $url_array),
            $msk_code_id === views::LOGIN_RESET => $url = $this->action_login_reset($url_array, $msg_ui, $do_it),
            $msk_code_id === views::ERROR_UPDATE => $url = $this->action_error_update($url_array, $msg_ui, $do_it),
            // a button of the job lists changes the priority of a job or cancels it without a confirm view
            in_array($action, url_var::JOB_ACTIONS) and $step == url_var::STEP_CONFIRMED => $url = $this->action_job(
                $url_array, $msg_ui, $do_it),
            // the button of an admin on the settings page removes all cached data without a confirm view
            $action == url_var::ACTION_CLEAR_CACHE and $step == url_var::STEP_CONFIRMED => $url = $this->action_clear_cache(
                $msg_ui, $do_it),
            // the confirm of an import preview writes the import that the user has seen on the preview
            $action == url_var::ACTION_IMPORT and $step == url_var::STEP_CONFIRMED => $url = $this->action_import(
                $url_array, $msg_ui, $do_it),
            // a confirmed delete request: triggered by a del mask or by an explicit delete action; the
            // explicit action overrules the crud action derived from the mask, because e.g. the delete
            // of a just added object is posted with the add mask of the object
            $action == url_var::CRUD_DELETE and $step == url_var::STEP_CONFIRMED,
                in_array($msk_code_id, views::DEL_MASKS_CODE_IDS, true) and $step == url_var::STEP_CONFIRMED => $url = $this->action_crud(
                $url_array, $view, $msg_ui, $dto, url_var::CRUD_DELETE, $do_it),
            // a confirmed create request: triggered by an add mask or by an explicit create action
            $action == url_var::CRUD_CREATE and $step == url_var::STEP_CONFIRMED,
                in_array($msk_code_id, views::ADD_MASKS_CODE_IDS, true) and $step == url_var::STEP_CONFIRMED => $url = $this->action_crud(
                $url_array, $view, $msg_ui, $dto, url_var::CRUD_CREATE, $do_it),
            in_array($msk_code_id, views::EDIT_MASKS_CODE_IDS, true) and $step == url_var::STEP_CONFIRMED => $url = $this->action_crud(
                $url_array, $view, $msg_ui, $dto, url_var::CRUD_UPDATE, $do_it),
            // the save of a calculator page writes the changed numbers without a confirm view
            $msk_code_id === views::CALCULATOR and $action == url_var::ACTION_SAVE => $url = $this->action_calculator_save(
                $url_array, $msg_ui, $do_it),
            // the submit of the import view imports the uploaded json file without a confirm view
            $msk_code_id === views::IMPORT => $url = $this->action_import_upload($upload, $is_uploaded, $msg_ui, $do_it),
            default =>$this->log_ignored_write_step($view, $step, $msg_ui)
        };

        // a login, signup, activation or logout has replaced the local user var by reference, so
        // store the (possibly switched) requesting user back on the message: from here on every
        // function of this request sees the new user via $usr_msg->usr (the user switch on login
        // is the one sanctioned change of the requesting user after the entry point assignment)
        $msg_ui->usr = $usr_ui;

        return $url;
    }


    /*
     * view
     */

    /**
     * the effective view id for a request, defaulting to the start view when neither a view nor an
     * object is given; used by url_to_html for the rendering and by url_cache_key for the cache key
     * so both resolve the default landing page the same way
     *
     * @param int|string|null $view the requested view id or code id, or an empty value if none is given
     * @param int|string $id the requested object id, or 0 if none is given
     * @return int|string|null the requested view if set, otherwise the start view id
     */
    private static function default_view_id(int|string|null $view, int|string $id = 0): int|string|null
    {
        $result = $view;
        if (($view == 0 or $view == '' or $view == null or $view == 'null') and $id == 0) {
            $result = html_base::view_for_url(views::START_CODE);
        }
        return $result;
    }

    /**
     * @return array the url of the start view, the next page of an action without a back target
     */
    private static function start_view_url(): array
    {
        return [url_var::MASK => html_base::view_for_url(views::START_CODE)];
    }

    /**
     * @param mixed $view the id or the code id of an add, edit or del mask e.g. the origin mask of the url
     * @return int|string the default view of the object that the mask changes, 0 if the mask has no such view
     */
    private function base_view(mixed $view): int|string
    {
        $base_code_id = new views()->system_to_base(url_var::view_code_id($view));
        return $base_code_id == '' ? 0 : html_base::view_for_url($base_code_id);
    }

    /**
     * create the HTML code based on the given url
     * TODO Prio 2 for the confirm action highlight the changes
     * TODO Prio 2 add the db update via api
     *
     * @param array $url_array the parsed url as an array
     * @param user_message_ui $msg_ui to enrich with potential errors; carries the requesting user (null for an anonymous request)
     * @param data_object $dto the frontend cache used to reduce the backend loading for the html code creation
     * @param bool $test_mode true to render a reproducible page without backend calls e.g. for a snapshot test
     * @return string the html code to show the page to the user
     */
    function url_to_html(
        array           $url_array,
        user_message_ui $msg_ui,
        data_object     $dto = new data_object(),
        bool            $test_mode = false
    ): string
    {
        global $sys;

        // every caller gets the render time as url to html, the load of the page data as load
        // page and the wait for the backend as api wait, and the section of the caller continues
        // after the page is created
        self::book_times();
        $sys->times->switch(system_time_type::URL_TO_HTML);
        $result = $this->render_url($url_array, $msg_ui, $dto, $test_mode);
        self::book_times();
        $sys->times->switch();
        return $result;
    }

    /**
     * book the times that the frontend has measured since the last booking out of the category
     * that has counted them, which is the one counted now: the wait for the backend as api wait
     * and the html creation per component type (see system_time_list::book_frontend); called
     * before every switch of the category, so that each time is booked out of the right one
     *
     * @return void
     */
    static function book_times(): void
    {
        global $sys;
        global $ui_sys;
        if ($sys != null and $ui_sys != null) {
            $sys->times->book_frontend($ui_sys->take_api_wait(), $ui_sys->take_api_steps(), $ui_sys->take_html_steps());
        }
    }

    /**
     * start a load step of the page data (see render_url)
     *
     * @return void
     */
    private function load_page_start(): void
    {
        global $sys;
        self::book_times();
        $sys->times->switch(system_time_type::LOAD_PAGE);
    }

    /**
     * end a load step of the page data and count its wait for the backend as api wait
     *
     * @return void
     */
    private function load_page_end(): void
    {
        global $sys;
        self::book_times();
        $sys->times->switch();
    }

    /**
     * the html code of the given url without the time measurement (see url_to_html)
     *
     * @param array $url_array the parsed url as an array
     * @param user_message_ui $msg_ui to enrich with potential errors; carries the requesting user
     * @param data_object $dto the frontend cache used to reduce the backend loading, with the types (typ_lst_cache)
     *                         that the components read, else the page is only an error
     * @param bool $test_mode true to render a reproducible page without backend calls
     * @return string the html code to show the page to the user
     */
    private function render_url(
        array           $url_array,
        user_message_ui $msg_ui,
        data_object     $dto,
        bool            $test_mode
    ): string
    {
        // the requesting user of this request; null renders the page for an anonymous user
        // (docs/llm/state-and-messages.md)
        $usr = $msg_ui->usr;

        // publish the requesting user as the session user of the request cache ($ui_sys->usr),
        // because the renderers that cannot take the message read the session user from there,
        // e.g. the 'my' tab of the view tab box (ui_preview::user_overwrites_table) and the
        // admin-only field filter (change_log_list::filter_admin_fields); without this the
        // cache keeps its empty constructor user and every page renders as not logged in
        if ($usr != null) {
            $dto->usr = $usr;
        }
        // the language of the page for the links (html_base::url_with_language), which get no message;
        // set for every render, so that a page in the default language never keeps the language of another page
        $dto->lan = $msg_ui->lan;

        $lib = new library();

        // init the view
        $result = ''; // reset the html code var

        // checked before the mapping, because the mapping sets the start view as the default view
        // (a human or pod url is detected by its own view key)
        $no_view = !array_key_exists(url_var::MASK_HUMAN, $url_array)
            && !array_key_exists(url_var::MASK_POD, $url_array)
            && in_array($url_array[url_var::MASK] ?? null, [null, '', 0, 'null']);

        // detect the url format and map it to standard keys
        $url_map = new url_mapper();
        $url_array = $url_map->url_to_standard($url_array, $msg_ui);
        // the refresh icon of a wikipedia reference leads to the confirm page or the reference add page
        $url_array = $this->url_with_wikipedia_refresh($url_array, $msg_ui, $test_mode);
        // the refresh icon of a wikidata reference leads to the preview of the values that wikidata would add
        $url_array = $this->url_with_wikidata_refresh($url_array, $msg_ui, $test_mode);
        // the add word button of a search leads to the add view filled with the suggestions
        $url_array = $this->url_with_word_suggestions($url_array, $msg_ui, $test_mode);

        // get vars for the main entries just to make code more readable
        $view = $url_array[url_var::MASK];
        $step = $url_array[url_var::STEP];
        $action = $url_array[url_var::ACTION] ?? null;
        $id = $url_array[url_var::ID] ?? 0; // the database id of the prime object to display
        // the known language of the page and not the url, which can name an unknown code
        $lan = $msg_ui->lan ?? languages::DEFAULT;

        $new_view_id = $url_array[rest_ctrl::PAR_VIEW_NEW_ID] ?? '';
        $view_words = $url_array[url_var::WORDS] ?? '';

        // TODO Prio 1 move to the frontend __construct
        // get the fixed frontend config
        //$api_msg = $this->api_get(type_lists::class);
        //$frontend_cache = new type_lists($api_msg);

        // a phrase url without a view shows the phrase with its default view e.g. the calculator
        if ($no_view and is_numeric($id) and $id != 0) {
            $view = $this->phrase_view_id((int)$id, $msg_ui, $test_mode);
            // the links of the page e.g. the back links name the view that shows the phrase
            // first, as in a url that names the view
            $url_array = [url_var::MASK => $view] + $url_array;
        }
        // use the default start view if neither a view nor an object is set
        $view = self::default_view_id($view, $id);

        // the view cache must be loaded (via load_cache or load_dummy_cache_from_test_resources) before rendering,
        // because the view is selected by it, and the request cache of the page must have the types, because the
        // components read them from it, e.g. $ui->dto like http/view.php; the page is then only the error text, so the
        // message is not ok and url_to_html_cached does not cache it
        if ($this->dto?->typ_lst_cache == null) {
            $msg_ui->set_not_ok();
            return log_err('frontend view cache not loaded before url_to_html for view "' . $view . '"',
                'frontend->url_to_html');
        } elseif ($dto->typ_lst_cache == null) {
            $msg_ui->set_not_ok();
            return log_err('request cache without types given to url_to_html for view "' . $view . '"',
                'frontend->url_to_html');
        }

        [$view_id, $view_code_id] = $this->permitted_view($view, $url_array, $msg_ui);

        $url_array = $this->url_with_selected_phrase($url_array, $view_code_id, $dto, $msg_ui);
        $id = $url_array[url_var::ID] ?? 0;

        // a view of a phrase without a phrase has nothing to show, and e.g. the table would stop after the loading
        // start, so the user selects the phrase with the search first; an id that is not found is reported by the load
        if ($this->is_phrase_missing($view_id, $id)) {
            $msg_ui->add_with_severity(msg_id::SEARCH_PHRASE_FIRST, [], msg_id::INFO);
            $view_code_id = views::WORD_FIND;
            $view_id = url_var::view_id($view_code_id);
        }

        // select the main object to display (object-type-aware also for a confirm view, see dbo_for_url)
        $dbo = $this->dbo_for_url($view_id, $url_array);
        // TODO Prio 2 check and review: maybe not needed any more
        // a phrase view is called with the phrase id, negative for a triple, but the triple is loaded
        // and url mapped by its own id, else it names another phrase (see phrase_id_to_dbo_ui);
        // the url keeps the phrase id for the back links
        $obj_url_array = $url_array;
        if ($dbo instanceof triple_ui and $id < 0) {
            $id = $dbo->id();
            $obj_url_array[url_var::ID] = $id;
        }

        // an unconfirmed create, update or delete request that the user has submitted (marked by the
        // named submit button, see url_var::POST_SUBMIT) is first shown in the matching confirm view,
        // so the user can check the change before it is written to the database; without the submit
        // marker the url just renders the requested form, e.g. the add view with the given values
        if ($action != null and $step <= 0 and array_key_exists(url_var::POST_SUBMIT, $url_array)) {
            // the id on this pod, which is 0 if the view cache does not know the confirm view
            $confirm_code_id = url_var::view_code_id($this->confirm_view_id($view_id, url_var::STEP_CONFIRM));
            $confirm_view_id = url_var::view_id($confirm_code_id);
            if ($confirm_view_id != 0) {
                $view_id = $confirm_view_id;
            }
        }

        // get the main object to display
        $this->load_page_start();
        // true if the object has got the values of the url, which gives e.g. the phrases of a value only by their id
        $url_mapped = false;
        if ($id != 0) {
            // load the object from the database unless the url carries object field values (e.g. a
            // form submit, a confirm view url or a prefilled edit link), because a control var like
            // the debug flag must not switch the render from the loaded object to the incomplete url
            // values; only a single db object can be loaded by the id, a list (e.g. of phrases)
            // always takes the values from the url
            if (!$this->url_has_object_values($url_array) and $dbo instanceof db_object_ui
                and !$test_mode) {
                // pass the session user id so the backend loads the user-related object (the user's
                // sandbox overlay), not the default derived from the api caller
                $usr_id = $usr?->id() ?? 0;
                if (in_array($view_code_id, views::VIEWS_WITHOUT_RELATED, true)) {
                    $dbo->load_by_id($id, $msg_ui, [], $usr_id);
                } elseif (in_array($view_code_id, views::VIEWS_WITH_USED, true)) {
                    $dbo->load_by_id($id, $msg_ui, self::page_api_par($view_code_id), $usr_id);
                } else {
                    $dbo->load_by_id_with_related($id, $msg_ui, $usr_id);
                }
            } else {
                // a url with object values can be partial (e.g. the my tab undo link carries only
                // the changed field), so load the object by id first and overlay the url values,
                // otherwise e.g. the confirm page could not show the object name; in test mode the
                // page must render without a backend call, so the render uses the url values only
                // in test mode the object is filled from the url values only, because a test render
                // must be reproducible without backend calls; a backend call for a dummy test id
                // (e.g. word 999 of the workflow tests) would return an empty api json and add a
                // mandatory-field-missing message to the rendered test page
                if (!$test_mode and $dbo instanceof db_object_ui) {
                    $usr_id = $usr?->id() ?? 0;
                    // the url may ask the backend for more than the stored object, e.g. the formula
                    // form asks to recalculate the latex based on the entered expression
                    $api_par = $dbo->api_par_from_url($url_array);
                    // like the plain page load, so that e.g. the from, verb and to of a triple come
                    // with their names and a link to them is never shown without a text
                    $api_par = self::page_api_par($view_code_id, $api_par);
                    $dbo->load_by_id($id, $msg_ui, $api_par, $usr_id);
                }
                $dbo->url_mapper($obj_url_array, $msg_ui, $dto);
                $url_mapped = true;
            }
        } else {
            // an object without an id is not yet in the database (e.g. the page shown after the
            // confirmed add of a run that does not write), so it can only be filled from the url;
            // without this the page of the just entered object would render empty
            if ($this->url_has_object_values($url_array) and $dbo instanceof db_object_ui) {
                $dbo->url_mapper($url_array, $msg_ui, $dto);
                $url_mapped = true;
            }
            // get last term used by the user or a default value
            if ($usr != null) {
                $wrd = $usr->last_term();
            }
        }
        // e.g. the preset phrase of the add value view, whose name the url does not carry
        if ($url_mapped and !$test_mode and $dbo instanceof sandbox_value_ui) {
            $dbo->load_missing_phrase_names($msg_ui);
        }
        $this->load_page_end();

        // an admin protected object can still be changed by a normal user (the change creates the
        // user's own sandbox overlay), so the edit view opens without any protection message; only
        // the ownership takeover and the change of the protection level itself are admin only and
        // are enforced in the backend save path (see sandbox::check_protection and take_ownership
        // and "Admin protection does not block user changes" in docs/llm/architecture.md)

        // select the view
        // an edit or del mask is the view that the user has requested, so it is never overwritten here
        // and only a view that the user has selected for the object needs to be saved
        if (in_array(url_var::view_code_id($view_id), views::EDIT_DEL_MASKS_CODE_IDS, true)) {
            // TODO Prio 2 move as much a possible to backend functions
            if ($dbo->id() === 0 or $dbo->id() === '' or $dbo->id() === null) {
                $result .= log_err("id of " . library::class_to_name($dbo::class) . " is empty", "view.php", '',
                    (new Exception)->getTraceAsString());
            } elseif ($new_view_id != '' and $new_view_id != 0) {
                $dbo->save_view($new_view_id);
                $view_id = $new_view_id;
            }
        }

        // create a display object, select and load the view and display the word according to the view
        if ($view_id != 0) {
            // TODO Prio 2 first create the frontend object and call from the frontend object the api
            // TODO Prio 2 for system views avoid the backend call by using the cache from the frontend
            // TODO Prio 2 get the system view from the preloaded cache
            // TODO Prio 2 use the frontend not the backend cache
            $msk_ui = $this->dto->typ_lst_cache->get_view_by_id($view_id);
            if ($msk_ui == null) {
                $result .= log_err('No view for "' . $view_id . '" found.',
                    "view.php", '', (new Exception)->getTraceAsString());
            } else {
                // the title of a calculator reads the calculator triples of the request cache and
                // the components read their data from it, so it is filled before the html is created
                $is_report = ($url_array[url_var::REPORT] ?? '') == url_var::TRUE;
                if ($is_report) {
                    $this->report_step(msg_id::CALCULATOR_REPORT_STEP_LOAD);
                }
                $this->load_page_start();
                // a page without a phrase in the url, e.g. the table editor, gets an empty word, because the
                // components stop on an untyped phrase, so that the page would never follow the loading start;
                // the menu offers no other views for it
                $menu_dbo = $dbo;
                if ($dbo instanceof phrase_ui) {
                    $dbo = new word_ui();
                }
                $msk_ui->add_page_cache($dbo, $msg_ui, $dto);
                $this->load_page_end();
                $this->report_pdf = $this->report_of_url($is_report, $dbo, $msg_ui, $dto);
                // the report is shown in a frame of the page, which ends with report_end_html
                $title = $is_report ? '' : $msk_ui->title($dbo, $msg_ui, $dto);
                $dsp_text = $is_report ? '' : $msk_ui->show($dbo, $msg_ui, $dto, '', $test_mode, $url_array);

                // use a fallback if the view is empty
                if (!$is_report and ($dsp_text == '' or $msk_ui->name() == '')) {
                    $dsp_text = $msk_ui->name_tip();
                }
                if ($dsp_text == '' and !$is_report) {
                    $result .= 'Please add a component to the view by clicking on Edit on the top right.';
                } elseif (!$is_report) {
                    $html = new html_base();
                    $result .= $html->header($title, $msg_ui, '', $lan);
                    if (!in_array(url_var::view_code_id($view_id), views::NO_NAVBAR_CODE_IDS, true)) {
                        $logged_in = $usr !== null && !$usr->is_ip_only();
                        $result .= $html->navbar($view_id, $url_array,
                            $logged_in ? $usr->name() : null,
                            $logged_in ? $usr->navbar_role() : null,
                            ($logged_in and $usr->is_admin()),
                            $this->edit_menu($menu_dbo, $msk_ui, $url_array, $dto, $msg_ui));
                    }
                    $result .= $html->main($dsp_text);
                    $result .= $this->user_msg_html($msg_ui);
                    $result .= $html->footer();
                }
            }
        } else {
            $result .= log_err('No view for "' . $dbo->name() . '" found.',
                "view.php", '', (new Exception)->getTraceAsString());
        }

        return $result;
    }

    /**
     * @param int|string $view the id or the code id of the requested view
     * @param array $url_array the url of the request with the origin and the back mask that a confirm view shows
     * @param user_message_ui $msg_ui with the requesting user and to tell why an admin view is not shown
     * @return array the id and the code id of the view to show, which is the start view if the view is not known or if
     *               the user may not see it
     */
    private function permitted_view(int|string $view, array $url_array, user_message_ui $msg_ui): array
    {
        if (is_numeric($view)) {
            $view_id = $view;
            $msk = $this->dto->typ_lst_cache->get_view_by_id($view_id);
            // a view id that the cache does not know is reported and answered with the start view
            // like the code id below, because rendering without a view would fatal
            if ($msk == null) {
                log_err('view with id ' . $view_id . ' not found');
                $view_id = url_var::view_id(views::START_CODE);
                $view_code_id = views::START_CODE;
            } else {
                $view_code_id = $msk->code_id;
            }
        } else {
            $msk = $this->dto->typ_lst_cache->get_view($view);
            if ($msk == null) {
                log_err('view ' . $view . ' not found');
                $view_id = url_var::view_id(views::START_CODE);
                $view_code_id = views::START_CODE;
            } else {
                $view_id = $msk->id();
                $view_code_id = $view;
            }
        }

        // central admin mask authorization: an admin only view is shown to no one but an admin (or
        // system) user, so a non-admin request is sent to the start view with a message instead of
        // rendering the admin page (which would otherwise leak the admin content to anyone)
        if ($this->admin_url_denied($view_id, $url_array, $msg_ui)) {
            $view_id = url_var::view_id(views::START_CODE);
            $view_code_id = views::START_CODE;
        }
        return [$view_id, $view_code_id];
    }

    /**
     * @param bool $is_report true if the url asks for the report
     * @param mixed $dbo the object of the page
     * @param user_message_ui $msg_ui to report a problem of the load
     * @param data_object $dto the request cache filled with the data of the page
     * @return string the pdf report if the url asks for it and the page is a calculator, else an empty string, so that the page is shown
     */
    private function report_of_url(bool $is_report, mixed $dbo, user_message_ui $msg_ui, data_object $dto): string
    {
        $result = '';
        if ($is_report and ($dbo instanceof word_ui or $dbo instanceof triple_ui)) {
            $this->report_name = $dbo->name();
            $result = new calculator_report()->pdf($dbo, $msg_ui, $dto, new DateTime(), $this->report_step(...));
        }
        return $result;
    }

    /**
     * send the start of the page at once, because the creation of the page can take longer than
     * the expected response time (config.yaml user > default > frontend > behaviour > response time
     * > target); it shows the loading text only if the page is not complete by then
     *
     * @param user_message_ui $msg_ui the message of this request that names the requesting user
     * @param float $start_time the start of the request, from which the loading text counts the seconds
     * @param msg_id|null $step the first step that is no api call e.g. the user data of the setup
     * @return void
     */
    function send_loading_start(user_message_ui $msg_ui, float $start_time, ?msg_id $step = null): void
    {
        global $mtr;
        $this->loading_theme = new html_base()->theme_style(new user_message_ui()); // not reported: the loading start reports the messages
        $this->send_at_once($this->loading_start($msg_ui, $start_time));
        // from now on each api call shows its step below the loading text (see rest_call::send_loading_step)
        if ($this->dto != null) {
            $this->dto->loading_since = $start_time;
            // and the creation of the html after the api calls shows its step once per period (rest_call::send_build_step)
            $this->dto->loading_last = $start_time;
            $this->dto->loading_period = $this->response_target($msg_ui);
        }
        if ($step != null) {
            rest_call::send_loading_text($mtr->txt($step));
        }
    }

    /**
     * create the cache of this request before the setup, so that a plain page can be started before the setup
     * (with the language of the page for its links) and the api calls of the setup show their step
     *
     * @param user_message_ui $msg_ui with the language of the page
     * @return data_object the cache, which the caller publishes as $ui_sys
     */
    function start_cache(user_message_ui $msg_ui): data_object
    {
        if ($this->dto == null) {
            $this->dto = new data_object();
        }
        $this->dto->lan = $msg_ui->lan;
        return $this->dto;
    }

    /**
     * load the session user and the types e.g. the languages for the navbar of a page that is no view e.g. http/docs.php
     *
     * @param sql_db $db_con the connection of the start, because without a database the user is not known
     * @param user_message_ui $msg_ui to set the user and to collect the load problems
     * @param int $debug the debug level of the url, which the frontend reads only from its cache
     * @return array the name and the role of the logged-in user, both null without a login, and true for an admin
     */
    function page_user(sql_db $db_con, user_message_ui $msg_ui, int $debug): array
    {
        $result = [null, null, false];
        if ($db_con->is_open()) {
            $usr = new user_backend();
            $msg = new backend_user_message(); // the user of the message is not yet known
            $usr->get($msg);
            if ($usr->id() > 0) {
                $usr_ui = new user_ui();
                $usr_ui->set_from_json($usr->api_json([], $msg), $msg_ui);
                $msg_ui->usr = $usr_ui;
                $this->load_cache($msg_ui);
                $this->start_cache($msg_ui)->debug = $debug;
                if (!$usr_ui->is_ip_only()) {
                    $result = [$usr_ui->name(), $usr_ui->navbar_role(), $usr_ui->is_admin()];
                }
            }
            // e.g. a failed load of the session user is shown to the user like the other load problems
            $msg_ui->merge($msg);
        }
        return $result;
    }

    /**
     * send the colours and the font of the user, if the page has been started with others before the config was loaded
     *
     * @param user_message_ui $msg_ui to report a colour of the config that css could misread
     * @return void
     */
    function send_loading_theme(user_message_ui $msg_ui): void
    {
        $theme = $this->theme_update($this->loading_theme, $msg_ui);
        if ($theme != '') {
            // like the loading end a style in the body, because the head has been sent
            echo $theme;
            flush();
        }
    }

    /**
     * @param string $sent the style with the colours and the font that the start of the page has been sent with
     * @param user_message_ui $msg_ui to report a colour of the config that css could misread
     * @return string the style with the colours and the font of the user or an empty string if they are the sent ones
     */
    function theme_update(string $sent, user_message_ui $msg_ui): string
    {
        $theme = new html_base()->theme_style($msg_ui);
        if ($theme == $sent) {
            $theme = '';
        }
        return $theme;
    }

    /**
     * send the start of the frame in which the steps of the report are shown
     *
     * @param user_message_ui $msg_ui to report a problem of reading the config
     * @return void
     */
    function send_report_start(user_message_ui $msg_ui): void
    {
        $this->send_at_once(new html_base()->frame_start($msg_ui));
    }

    /**
     * @param string $html the html code that the browser should get now and not with the end of the page
     * @return void
     */
    private function send_at_once(string $html): void
    {
        // e.g. nginx would otherwise hold back the start until the page is complete
        header(api::HEADER_NO_BUFFERING);
        while (ob_get_level() > 0) {
            ob_end_flush();
        }
        echo $html;
        flush();
    }

    /**
     * the end of the report frame: the request of the created file, whose download keeps the page, or the failure
     *
     * @param array $url_array the parsed url of the report request
     * @param user_message_ui $msg_ui with the messages of the creation
     * @return string the html code that ends the frame
     */
    function report_end_html(array $url_array, user_message_ui $msg_ui): string
    {
        global $mtr;
        $html = new html_base();
        if ($this->report_pdf == '') {
            $result = $html->frame_step($mtr->txt(msg_id::CALCULATOR_REPORT_NONE));
        } else {
            $url = $url_array;
            unset($url[url_var::REPORT]);
            $url[url_var::REPORT_FILE] = url_var::TRUE;
            // before the last step, because the steps show only the last element of the frame
            $result = $html->refresh($html->url_with_user($html->page_url($url)));
            $result .= $html->frame_step($mtr->txt(msg_id::CALCULATOR_REPORT_READY));
        }
        return $result . $this->user_msg_html($msg_ui);
    }

    /**
     * give the report more time than a page and tell the user if it fails anyway, because a fatal
     * error e.g. of the time or memory limit cannot be caught and would leave the count running
     *
     * @return void
     */
    function report_watch(): void
    {
        set_time_limit(calculator_report::MAX_TIME_SEC);
        register_shutdown_function(fn() => $this->report_failed(error_get_last()));
    }

    /**
     * end the lock of the session, which keeps its values readable; the settings allow to open it
     * again for the created report, because a session cannot send a header after the first output
     *
     * @return void
     */
    function report_release_session(): void
    {
        session_write_close();
        ini_set('session.use_cookies', '0');
        session_cache_limiter('');
    }

    /**
     * get the export of the phrase entered on an export view from the backend (api/json) and keep it in the
     * request cache, so that the entry point sends it as a download; without a known format e.g. on the ods view,
     * or if the backend refuses the export, the user gets the message with the view again
     *
     * @param array $url_array the submit of the export view with the phrase name, the selection name and the format
     * @param user_message_ui $msg_ui with the requesting user, for whom the backend exports, and to report why nothing is exported
     * @param data_object $dto the request cache that gets the download
     * @return bool true if the download is in the request cache
     */
    function export_file(array $url_array, user_message_ui $msg_ui, data_object $dto): bool
    {
        $format = $url_array[url_var::EXPORT_FORMAT] ?? '';
        $phr_name = trim($url_array[url_var::PHRASE] ?? '');
        $result = false;
        if (!array_key_exists($format, rest_ctrl::EXPORT_MIME_TYPES)) {
            $msg_ui->add(msg_id::EXPORT_FORMAT_UNKNOWN, [msg_id::VAR_VALUE => $format]);
        } else {
            $answer = $this->export_answer($phr_name, $format, $msg_ui);
            if ($answer != '') {
                // the file is named by the selection name of the view or else by the phrase
                $file_name = trim($url_array[url_var::NAME] ?? '');
                if ($file_name == '') {
                    $file_name = $phr_name;
                }
                $dto->download = $answer;
                $dto->download_name = $file_name;
                $dto->download_format = $format;
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @param string $phr_name the name of the phrase to export, for the csv the name of the formula
     * @param string $format one of the url_var::EXPORT_FORMAT_* values
     * @param user_message_ui $msg_ui with the requesting user and to report the message of the backend
     * @return string the export as the backend has created it; empty if the backend has refused it, which $msg_ui explains
     */
    private function export_answer(string $phr_name, string $format, user_message_ui $msg_ui): string
    {
        $lib = new library();
        $rest = new rest_call();
        $url = new html_base()->url_api(rest_ctrl::JSON);
        $data = [url_var::WORDS => $lib->csv_line([$phr_name]), url_var::EXPORT_FORMAT => $format];
        $result = $rest->api_call(rest_ctrl::GET, $url, $rest->data_with_user($data, $msg_ui), $msg_ui);
        $json = json_decode($result, true);
        if (is_array($json) and array_key_exists(json_fields::MSG, $json)) {
            $msg_ui->add(msg_id::API_MESSAGE, [msg_id::VAR_JSON_TEXT => $json[json_fields::MSG]]);
            $result = '';
        } elseif ($result == '') {
            log_err_msg_ui('the export api has answered nothing for "' . $phr_name . '" in the format ' . $format, $msg_ui);
        }
        return $result;
    }

    /**
     * @param array|null $err the last error of the request
     * @return void
     */
    private function report_failed(?array $err): void
    {
        global $mtr;
        if (in_array($err['type'] ?? 0, self::FATAL_ERRORS)) {
            $step = ' ' . $mtr->txt($this->report_step_id ?? msg_id::CALCULATOR_REPORT_STEP_LOAD);
            echo new html_base()->frame_step($mtr->txt(msg_id::CALCULATOR_REPORT_FAILED) . $step);
            flush();
            log_err('pdf report failed at' . $step . ': ' . $err['message']);
        }
    }

    /**
     * show the step that the report is doing now with the seconds since the start of the request
     *
     * @param msg_id $id the step
     * @return void
     */
    private function report_step(msg_id $id): void
    {
        global $mtr;
        $this->report_step_id = $id;
        $sec = (int)round(microtime(true) - $this->start_time);
        echo new html_base()->frame_step($mtr->txt($id) . ' (' . $sec . ' ' . $mtr->txt(msg_id::PAGE_LOADING_SECONDS) . ')');
        flush();
    }

    /**
     * the html start of the page with the logo, the loading text and the footer
     * @param user_message_ui $msg_ui to report a problem of reading the config
     * @param float $start_time the start of the request, so that the count includes the setup before this start
     * @return string the html start of the page that is shown after the expected response time
     */
    function loading_start(user_message_ui $msg_ui, float $start_time): string
    {
        $delay = $this->response_target($msg_ui);
        $since = (int)round(microtime(true) - $start_time + $delay);
        return new html_base()->loading_start($delay, $since, $msg_ui);
    }

    /**
     * @param user_message_ui $msg_ui to report a problem of reading the config
     * @return float the seconds of the response time target of the frontend e.g. after which the loading text is shown
     */
    private function response_target(user_message_ui $msg_ui): float
    {
        global $ui_sys;
        $names = [triples::RESPONSE_TIME, words::TARGET, words::FRONTEND, words::BEHAVIOUR];
        // a plain page is started before the config of the user is loaded (see start_cache)
        $delay = $ui_sys?->cfg?->get_by($names, $msg_ui, def::FALLBACK_RESPONSE_TIME_TARGET);
        return (float)($delay ?? def::FALLBACK_RESPONSE_TIME_TARGET);
    }


    /*
     * cached page
     */

    /**
     * the cached page of a visitor without login, read with the database user that can only read these pages, so that
     * such a request has no connection that can read e.g. the data of a user
     *
     * @param array $url_array the parsed url as an array
     * @param string $ip_addr the ip address of the request, which can be blocked
     * @return string|null the html page or null if the request needs the normal way (see start), which tells the reason
     */
    function public_page_or_null(array $url_array, string $ip_addr): ?string
    {
        global $db_con;
        global $sys;

        $result = null;
        $this->start_session();
        $db_con = new sql_db();
        $db_con->db_type = SQL_DB_TYPE;
        if (self::can_be_public_page($url_array, $_SESSION) and $db_con->open_as_cache_user()) {
            $msg = new backend_user_message(user_backend::system()); // not reported: a problem leads to the normal way
            $msg_ui = new user_message_ui(); // not reported: a problem leads to the normal way
            // an unknown language has no cached page
            $msg_ui->lan = self::url_language($url_array);
            $sys->typ_lst->load_view_code_ids($db_con, $msg);
            new user_backend()->ip_check($ip_addr, $msg);
            if ($msg->is_ok()) {
                $result = $this->cached_page_or_null($url_array, $msg_ui);
            }
            $db_con->close();
        }
        return $result;
    }

    /**
     * public, because it decides about the rights, so it is unit tested
     * @param array $url_array the parsed url as an array
     * @param array $session the vars of the php session
     * @return bool true if the request can be answered with the cached page that all visitors without login get
     */
    static function can_be_public_page(array $url_array, array $session): bool
    {
        $url_vars = array_intersect(array_keys($url_array), self::URL_VARS_NOT_PUBLIC);
        $session_vars = array_intersect(array_keys($session), self::SESSION_VARS_NOT_PUBLIC);
        return ($url_vars == [] and $session_vars == []);
    }

    /**
     * the fast path of the request routing that serves an already cached html page
     * before the heavy frontend setup (loading the user views, the type cache and the
     * frontend config) so that a user without own data changes gets a view-only page
     * with only the system config, the user and this cached page read from the database
     *
     * returns null if the page is not (yet) cached or must not be served from the cache,
     * so the caller does the full setup and renders the page live
     *
     * @param array $url_array the parsed url as an array
     * @param user_message_ui $msg_ui with the messages of this request that are added to the cached page and the requesting user with the uses_sandbox flag loaded
     * @return string|null the cached html page or null if the page cannot be served from the cache
     */
    function cached_page_or_null(array $url_array, user_message_ui $msg_ui): ?string
    {
        $result = null;
        // the page of a logged in user is cached under the id of that user (see url_cache_key),
        // so the own data changes are part of the own page; only a user whose key names no user
        // shares the standard page, so there the own data changes must still be rendered live;
        // an unknown user (null) has no own data changes, so the shared page is the correct answer
        $usr_id = self::session_user_id();
        $uses_sandbox = (($msg_ui->usr?->uses_sandbox ?? false) and $usr_id == 0);
        if (!$uses_sandbox) {
            // the key names the language that the page is shown in, also if http/view.php has replaced the url
            $key_url = self::url_with_page_language($url_array, $msg_ui);
            $url_key = $this->url_cache_key($key_url, $usr_id);
            if ($url_key != '') {
                $cac_page = new db_cache_page();
                // TODO Prio 1 avoid the backend bridge
                $msg = new backend_user_message();
                $cached_html = $cac_page->html_by_url($url_key, $msg);
                $msg_ui->merge($msg);
                if ($cached_html !== null) {
                    // fill in the reading user's own anti-csrf token so the shared page does not
                    // carry the token of whoever first rendered and cached it (see request_token_valid)
                    $result = db_cache_page::restore_session_token($cached_html, self::session_token());
                    // a cached page never contains a message (see save_html_page), so add the
                    // message of this request e.g. that a change without login is not allowed
                    $result = db_cache_page::add_user_msg($result, $this->user_msg_html($msg_ui));
                }
            }
        }
        return $result;
    }

    /**
     * the anti-csrf token of the current session, read from the session here (the request/session
     * boundary, like html_base::form_session_token) so a cached html page can be personalised with
     * the reading user's token instead of the token of whoever first rendered and cached the page
     * @return string the current session token or '' if none is set yet
     */
    private static function session_token(): string
    {
        return $_SESSION[url_var::SESSION_TOKEN] ?? '';
    }

    /**
     * the id of the logged-in user of this request, read from the session here (the request/session
     * boundary, like session_token) because the session and never the url decides who the user is;
     * the id is the last part of the page cache key, so a personal page is cached per user
     *
     * @return int the id of the logged-in user or 0 for a request without login
     */
    private static function session_user_id(): int
    {
        $result = 0;
        if (!empty($_SESSION[url_var::SESSION_LOGGED])) {
            $result = (int)($_SESSION[url_var::SESSION_USER_ID] ?? 0);
        }
        return $result;
    }

    /**
     * true if the page of this request shows the user, e.g. the user name in the navbar, the dark
     * blue person icon, the logout link, the black add and edit icons and the my tab
     *
     * the requesting user decides, like for the navbar itself (see url_to_html); such a page is
     * cached under the id of the logged in user (see url_cache_key), so this is only asked where
     * the key names no user, which is a render without a php session - a workflow test or a page
     * refresh job - that would else store the page of one user as the page of everybody else
     *
     * @param user_message_ui $msg_ui with the requesting user of this request
     * @return bool true if the rendered page shows the user
     */
    static function shows_personal_page(user_message_ui $msg_ui): bool
    {
        $usr = $msg_ui->usr;
        return ($usr != null and !$usr->is_ip_only());
    }

    /**
     * create the html code for the given url and use the cached html pages
     * of the view-only requests to reduce the response time
     *
     * - a request that changes data is always rendered live
     * - for a user without own data changes (uses_sandbox is false)
     *   the cached html page is served if available and created if it is missing
     *   and its rendering has reported no problem
     * - for a user with own data changes (uses_sandbox is true)
     *   the cached html page is served immediately with a refresh flag
     *   and the rendering of the user specific page is requested as a backend job
     *
     * @param array $url_array the parsed url as an array
     * @param user_message_ui $msg_ui to enrich with potential errors; carries the requesting user with the uses_sandbox
     *                                flag loaded
     * @param bool $is_action true if the request has changed data so the result must be rendered live
     * @param data_object $dto the frontend cache used to reduce the backend loading for the html code creation
     * @return string the html code to show the page to the user
     */
    function url_to_html_cached(
        array           $url_array,
        user_message_ui $msg_ui,
        bool            $is_action = false,
        data_object     $dto = new data_object()
    ): string
    {
        // the page of a logged in user is cached under the id of that user, so the own data
        // changes are part of the own page and only a shared key must avoid them (like in
        // cached_page_or_null, so both cache gates always decide the same way)
        $usr_id = self::session_user_id();
        $uses_sandbox = (($msg_ui->usr?->uses_sandbox ?? false) and $usr_id == 0);
        $result = '';
        // an action request is always rendered live because the data has just been changed
        $url_key = '';
        if (!$is_action) {
            // the key names the language that the page is shown in, also if http/view.php has replaced the url
            $key_url = self::url_with_page_language($url_array, $msg_ui);
            $url_key = $this->url_cache_key($key_url, $usr_id);
        }
        // a page that shows a user but is keyed without one - e.g. a render without a php session
        // like a workflow test or a page refresh job - would become the standard page of everybody
        // else, so it is rendered live instead (see shows_personal_page)
        if ($usr_id == 0 and self::shows_personal_page($msg_ui)) {
            $url_key = '';
        }
        // a cached page is keyed without the back part (see url_cache_key), so it is also rendered
        // without it, because the same html is served to every page that links to it; the back
        // part only changes the return target of the login link, which then returns to this page
        if ($url_key != '') {
            $url_array = url_var::without_back($url_array);
        }
        // get the last cached html page for the url and fill in the reading user's own anti-csrf
        // token so the shared page does not carry the token of whoever cached it (see request_token_valid)
        $cac_page = new db_cache_page();
        $cached_html = null;
        if ($url_key != '') {
            $msg = new backend_user_message();
            $cached_html = $cac_page->html_by_url($url_key, $msg);
            $msg_ui->merge($msg);
            if ($cached_html !== null) {
                $cached_html = db_cache_page::restore_session_token($cached_html, self::session_token());
            }
        }
        // route the request based on the user sandbox usage and the cache state
        if ($url_key == '') {
            $result = $this->url_to_html($url_array, $msg_ui, $dto);
        } elseif (!$uses_sandbox) {
            if ($cached_html !== null) {
                // a cached page never contains a message (see save_html_page),
                // so add the message of this request if there is one
                $result = db_cache_page::add_user_msg($cached_html, $this->user_msg_html($msg_ui));
            } else {
                // remember the rendered page for the next request with the same key: the own page
                // of the logged in user or the standard page of the users without own data
                $result = $this->url_to_html($url_array, $msg_ui, $dto);
                // the time of this message is the rendering, so that the next one is only the cache write
                log_debug('page rendered for ' . $url_key, url_var::DEBUG_LEVEL_MAIN_STEP);
                // a page with a problem e.g. a data api answer that ran out of time lacks its data, so it is shown
                // with its message, but not cached, because the cache would show it without the message to every
                // later request (like the api answer of a failed request, see db_cache_page)
                if ($msg_ui->is_ok()) {
                    $this->save_html_page($cac_page, $url_key, $result, $usr_id);
                } else {
                    log_debug('page not cached for ' . $url_key . ' because of its message',
                        url_var::DEBUG_LEVEL_MAIN_STEP);
                }
            }
        } else {
            if ($cached_html !== null) {
                // serve the standard page immediately and request the user specific rendering
                $result = db_cache_page::add_user_msg($cached_html, $this->user_msg_html($msg_ui))
                    . api::PAGE_REFRESH_FLAG;
                // the refresh job is a backend write for the requesting user, so it needs the
                // backend user object (with the profile for the job type permission), which the
                // frontend message does not carry; until the job is requested via the api the
                // backend requesting user is taken from the db connection of this request
                // TODO Prio 1 request the job via the api instead of the direct backend call
                global $db_con;
                if ($db_con->usr_req != null) {
                    $this->request_page_refresh($cac_page, $db_con->usr_req);
                } else {
                    log_err('page refresh for ' . $url_key . ' skipped,'
                        . ' because the backend requesting user is missing');
                }
            } else {
                // no cached page yet, so render the user specific page live
                $result = $this->url_to_html($url_array, $msg_ui, $dto);
            }
        }
        return $result;
    }

    /**
     * the api parameters of a page request by its view: the related objects for every view that
     * shows a main object, and the slow used lists only for the result views that show them
     *
     * @param string $view_code_id the code id of the view of the page
     * @param array $api_par the api parameters that the url has already asked for
     * @return array the api parameters with the flags of the view added
     */
    static function page_api_par(string $view_code_id, array $api_par = []): array
    {
        if (!in_array($view_code_id, views::VIEWS_WITHOUT_RELATED, true)) {
            $api_par[url_var::INCL_RELATED] = url_var::TRUE;
        }
        if (in_array($view_code_id, views::VIEWS_WITH_USED, true)) {
            $api_par[url_var::INCL_USED] = url_var::TRUE;
        }
        return $api_par;
    }

    /**
     * the canonical cache key of a view-only page request
     * e.g. 'm=1&id=2' for the word view of the word zurich
     *
     * the page of a logged in user is personal (the user name, the black add and edit icons, the
     * user values and the my tab), but it is cached like every other page: the key names the user,
     * just like every link of that page does (see html_base::url_with_user), so the personal page
     * is reused for this user only and is never handed to somebody else
     *
     * the back part of the url is no part of the key, so a page is cached once for every page
     * that links to it (see url_to_html_cached, which renders such a page without the back part)
     *
     * @param array $url_array the parsed url as an array
     * @param int $usr_id the id of the logged-in user of this request, 0 for a request without login
     * @return string the cache key or an empty string if the request must not be cached
     */
    function url_cache_key(array $url_array, int $usr_id = 0): string
    {
        global $cfg;

        // the login and signup form carry the back part as hidden fields, so that the submit returns
        // to the calling page (see system_page::login_body), which a page cached without it would lose
        $back_par = url_var::back_par($url_array);
        $url_array = url_var::without_back($url_array);

        $result = '';
        $mask_id = $url_array[url_var::MASK] ?? 0;
        // a view named by its code id e.g. by the short url /settings shares the cached page of its id
        if (is_string($mask_id)) {
            $mask_id = html_base::view_for_url($mask_id);
        }
        // e.g. the user page names its user by url_var::USER_TO_EDIT or by the id of an old link;
        // a group id is keyed as the database uses it, so its short and its long url form share
        // one cached page
        $obj_id = url_var::object_id($url_array);
        if (in_array(url_var::view_code_id($mask_id), views::GROUP_ID_MASKS_CODE_IDS, true)) {
            $obj_id = group_id_url::from_url($obj_id);
        }
        $lan = $url_array[url_var::LANGUAGE] ?? '';
        // the list size and the list page are view-only states of the same page (the more and
        // the all version of a list, see docs/llm/frontend.md), so each version is cached on its own
        $list_size = $url_array[url_var::DISPLAY_LIST_SIZE] ?? '';
        $list_page = $url_array[url_var::DISPLAY_LIST_PAGE] ?? '';
        $list_cols = $url_array[url_var::DISPLAY_LIST_COLUMNS] ?? '';
        $list_variance = $url_array[url_var::DISPLAY_LIST_VARIANCE] ?? '';
        $list_as = $url_array[url_var::DISPLAY_LIST_AS] ?? '';
        $list_unmatched = $url_array[url_var::DISPLAY_LIST_UNMATCHED] ?? '';
        $list_design = $url_array[url_var::DISPLAY_LIST_DESIGN] ?? '';
        // a request without a view and without an object shows the default start view, so cache it
        // under the start view key so the bare landing page (view.php with no mask) and an explicit
        // start request (view.php?m=1) share the same cached start page
        $mask_id = self::default_view_id($mask_id, $obj_id);
        // a request with more than the view, object, language and list state is not cached; the
        // anti-csrf token is per session, the debug level only controls out-of-band debug output
        // (log_debug echoes, never part of the rendered html), and a process step of 0 (no action
        // started) does not change a view-only page, so all three are allowed without preventing
        // the cache and are not part of the cache key - so e.g. ?m=2&debug=6 takes the same cached
        // path as ?m=2; the same applies to the cache switch itself, which is checked below instead,
        // and to the user of a shared link, because the page is created for the session user only
        $is_view_only = true;
        foreach ($url_array as $url_key => $url_val) {
            $is_key_param = in_array($url_key, [url_var::MASK, url_var::ID, url_var::USER_TO_EDIT, url_var::LANGUAGE,
                url_var::DISPLAY_LIST_SIZE, url_var::DISPLAY_LIST_PAGE,
                url_var::DISPLAY_LIST_COLUMNS, url_var::DISPLAY_LIST_VARIANCE, url_var::DISPLAY_LIST_AS,
                url_var::DISPLAY_LIST_UNMATCHED, url_var::DISPLAY_LIST_DESIGN,
                ...table_orders::URL_VARS,
                url_var::SESSION_TOKEN, url_var::DEBUG, url_var::NO_CACHE, url_var::USER]);
            $is_show_step = ($url_key == url_var::STEP and $url_val == url_var::STEP_BASE);
            // an array e.g. from dld[]=plain cannot be part of the key
            if ((!$is_key_param and !$is_show_step) or !is_scalar($url_val)) {
                $is_view_only = false;
            }
        }
        if (!$this->is_view_cacheable($mask_id, $obj_id, $back_par)) {
            $is_view_only = false;
        }
        // 'nc=1' (or 'nocache=1' in the human-readable url) switches the cache off for this request:
        // an empty cache key makes the caller render the page live and skip the cache write, so an
        // admin can compare the live page with the cached one without emptying the cache table
        if (($url_array[url_var::NO_CACHE] ?? '') == url_var::NO_CACHE_ON) {
            $is_view_only = false;
        }
        // the pod setting from config.yaml switches the html page cache off for all requests;
        // an empty key covers read and write, because a page is only cached with a non-empty key
        if (!($cfg?->page_cache_allowed() ?? true)) {
            $is_view_only = false;
        }
        if ($is_view_only) {
            $result = url_var::MASK . url_var::EQ . $mask_id . url_var::ADD_ID . $obj_id;
            if ($lan != '') {
                $result .= url_var::ADD . url_var::LANGUAGE . url_var::EQ . $lan;
            }
            if ($list_size != '') {
                $result .= url_var::ADD . url_var::DISPLAY_LIST_SIZE . url_var::EQ . $list_size;
            }
            if ($list_page != '') {
                $result .= url_var::ADD . url_var::DISPLAY_LIST_PAGE . url_var::EQ . $list_page;
            }
            if ($list_cols != '') {
                $result .= url_var::ADD . url_var::DISPLAY_LIST_COLUMNS . url_var::EQ . $list_cols;
            }
            if ($list_variance != '') {
                $result .= url_var::ADD . url_var::DISPLAY_LIST_VARIANCE . url_var::EQ . $list_variance;
            }
            if ($list_as != '') {
                $result .= url_var::ADD . url_var::DISPLAY_LIST_AS . url_var::EQ . $list_as;
            }
            if ($list_unmatched != '') {
                $result .= url_var::ADD . url_var::DISPLAY_LIST_UNMATCHED . url_var::EQ . $list_unmatched;
            }
            if ($list_design != '') {
                $result .= url_var::ADD . url_var::DISPLAY_LIST_DESIGN . url_var::EQ . rawurlencode((string)$list_design);
            }
            // the order of the rows is a view-only state of the same page like the list size
            foreach (table_orders::URL_VARS as $order_var) {
                if (($url_array[$order_var] ?? '') != '') {
                    $result .= url_var::ADD . $order_var . url_var::EQ . $url_array[$order_var];
                }
            }
            // the logged-in user is the last part of the key, so that the personal page of a user
            // and the standard page of a request without login are two cached pages of the same url
            if ($usr_id > 0) {
                $result .= url_var::ADD . url_var::USER . url_var::EQ . $usr_id;
            }
        }
        return $result;
    }

    /**
     * @param int|string $mask_id the id of the requested view or a code id that this pod does not know
     * @param int|string $obj_id the id of the requested object, 0 if the url names none
     * @param array $back_par the back part of the url
     * @return bool false if the page of the view must always be created again
     */
    private function is_view_cacheable(int|string $mask_id, int|string $obj_id, array $back_par): bool
    {
        $msk_code_id = url_var::view_code_id($mask_id);
        $result = true;
        // a code id that this pod does not know is rendered live to report it, and the checks below would
        // not exclude e.g. a change view if the views of this pod are not loaded
        if (!is_numeric($mask_id) or url_var::is_view_unknown($mask_id)) {
            $result = false;
        }
        // a request that shows a change or process step view is not cached
        if (in_array($msk_code_id, views::CHANGE_MASKS_CODE_IDS, true)) {
            $result = false;
        }
        // a process step view is not cached, unless it is a login or signup form: the plain form has
        // no started process step, its per-session token is stripped and restored by db_cache_page and
        // the submit is a POST action that is never cached (see views::PAGE_CACHE_ALLOWED_MASKS_CODE_IDS)
        $is_cache_allowed = in_array($msk_code_id, views::PAGE_CACHE_ALLOWED_MASKS_CODE_IDS, true);
        if (in_array($msk_code_id, views::PROCESS_STEP_MASKS_CODE_IDS, true) and !$is_cache_allowed) {
            $result = false;
        }
        // a login or signup form with a back part is rendered live to keep the return to the calling page
        if ($is_cache_allowed and $back_par != []) {
            $result = false;
        }
        if (in_array($msk_code_id, views::GET_ACTION_CODE_IDS, true)) {
            $result = false;
        }
        // a view of the live state of the pod e.g. the admin dashboard is always created again
        if (in_array($msk_code_id, views::LIVE_MASKS_CODE_IDS, true)) {
            $result = false;
        }
        // the search shown instead has a hint, which a cached page would lose; never saved, so the check
        // of the cache before the view types are loaded (see cached_page_or_null) finds no page
        if ($this->is_phrase_missing((int)$mask_id, $obj_id)) {
            $result = false;
        }
        return $result;
    }

    /**
     * create the html notification for the user messages of the current request
     * used to render the message into a live page, to add it to a page loaded from the cache
     * and to keep it for the page after the redirect of an action (see http/view.php)
     *
     * @param user_message_ui $msg_ui with the messages collected during the request
     * @return string the html code of the notification or an empty string if there is no message
     */
    function user_msg_html(user_message_ui $msg_ui): string
    {
        global $mtr;

        $result = '';
        $html = new html_base();
        if ($msg_ui->has_info()) {
            $msg_txt = $msg_ui->get_last_message_translated();
            if ($msg_txt === '') {
                $msg_txt = $msg_ui->get_last_message();
            }
            // an info of a request without an issue confirms a done action e.g. a saved setting, and a hint is green too
            $is_success = ($msg_ui->is_ok() and $msg_ui->is_hint());
            $info_html = '';
            if ($msg_txt === '') {
                $info_html = $msg_ui->get_last_info_html();
                $msg_txt = $msg_ui->get_last_info();
                $is_success = $msg_ui->is_ok();
            }
            if ($info_html !== '') {
                $result = $html->dsp_notification_html($info_html, $is_success);
            } elseif ($msg_txt !== '') {
                if ($msg_ui->has_msg_id(msg_id::PASSWORD_WRONG)) {
                    $reset_link = $html->ref(
                        $html->view_url(views::LOGIN_RESET),
                        $mtr->txt(msg_id::PASSWORD_WRONG),
                        $mtr->txt(msg_id::PASSWORD_WRONG_TITLE)
                    );
                    $notification_html = htmlspecialchars($mtr->txt(msg_id::LOGIN_FAILED) . '. ') . $reset_link
                        . htmlspecialchars(' ' . $mtr->txt(msg_id::LOGIN_FAILED_UPGRADE_HINT));
                    $result = $html->dsp_notification_html($notification_html);
                } else {
                    $result = $html->dsp_notification($msg_txt, $is_success);
                }
            }
            // the confirmation of the writes that have succeeded is shown also below the message of an issue, e.g. of
            // another write of a calculator save, so that the user sees what has been saved; an html info is not
            $done_html = $msg_ui->get_last_done_html();
            if ($done_html !== '') {
                $result .= $html->dsp_notification_html($done_html, true);
            }
        }
        return $result;
    }

    /**
     * @param array $url_array the url of the save with the new number or text, the shown one and the yaml keys of the setting
     * @return string the translated confirmation e.g. "the setting for select initial entries has been updated to 4 (from 5)",
     *                '' if the number or the text is missing or unchanged, because then nothing has been updated
     */
    function setting_saved_text(array $url_array): string
    {
        global $mtr;
        $lib = new library();
        $is_text = array_key_exists(url_var::VALUE_TEXT, $url_array);
        $val_var = $is_text ? url_var::VALUE_TEXT : url_var::NUMERIC_VALUE;
        $new_val = (string)($url_array[$val_var] ?? '');
        $old_val = (string)($url_array[url_var::PRE . $val_var] ?? '');
        $is_default = (($url_array[url_var::SET_DEFAULT] ?? '') == url_var::TRUE);
        $msg_id = $is_default ? msg_id::CONFIG_TREE_DEFAULT_SAVED : msg_id::CONFIG_TREE_VALUE_SAVED;
        // the name is the only free text and therefore filled in last, so it never fills a placeholder itself
        $vars = [
            msg_id::VAR_VALUE => $new_val,
            msg_id::VAR_VALUE_CHK => $old_val,
            msg_id::VAR_NAME => (string)($url_array[url_var::CONFIG_KEY] ?? ''),
        ];
        $result = '';
        // the shown value of an admin can be the own overwrite, so the same value can still be a new default
        if ($this->is_setting_saved($is_text, $new_val, $old_val) and ($new_val != $old_val or $is_default)) {
            $result = $lib->msg_var_text([[$msg_id, $vars]], $mtr);
        }
        return $result;
    }

    /**
     * @param bool $is_text true if the setting is a text and not a number
     * @param string $new_val the value of the setting that the user has entered
     * @param string $old_val the value of the setting that the page has shown
     * @return bool true if the backend has saved the value: a text that is not empty (see value_base::save)
     *              or a number, because a text is not saved as a number (see sandbox_value::url_mapper)
     */
    private function is_setting_saved(bool $is_text, string $new_val, string $old_val): bool
    {
        if ($is_text) {
            $result = ($new_val !== '');
        } else {
            $result = (is_numeric($new_val) and is_numeric($old_val));
        }
        return $result;
    }

    /**
     * remember the rendered html page for the next request of the same url
     * the cache row is written as the system user because filling the cache is
     * a system action that must also work for an ip user who cannot change data
     * (public so that the db write test can check exactly this permission case)
     * a failure is only logged because the user already has the rendered page
     *
     * @param db_cache_page $cac_page the cache page object used to check the cache
     * @param string $url_key the canonical cache key of the request
     * @param string $html the rendered html page that should be cached
     * @param int $usr_id the id of the logged-in user of this request, 0 for a request without login
     * @return void
     */
    function save_html_page(
        db_cache_page $cac_page,
        string        $url_key,
        string        $html,
        int           $usr_id
    ): void
    {
        // store the page with the session token replaced by a placeholder so the shared cache does
        // not carry this session's anti-csrf token to another session (see restore_session_token)
        $html = db_cache_page::strip_session_token($html, self::session_token());
        // store the page without the user message, because a message belongs to one request
        // and must never be repeated to another user (see add_user_msg)
        $html = db_cache_page::strip_user_msg($html);
        $save_msg = new backend_user_message(user_backend::system());
        $cac_page->save_html($url_key, $html, $save_msg, usr_id: $usr_id);
        if (!$save_msg->is_ok()) {
            log_warning('caching the html page for ' . $url_key
                . ' failed because ' . $save_msg->get_message());
        }
    }

    /**
     * remove the cached html pages that a write has just made outdated, so that the next request
     * shows the change instead of the page as it has been rendered before (see db_cache_page)
     *
     * a user that sees the user sandbox changes only the own data, so only the own pages and the own
     * cached config values are outdated; a user that sees the standard data (an ip user or a system user, see
     * user::uses_standard_data) or an admin that sets a default changes the data that every page of
     * every user can show, so then the pages of all users are dropped. the html pages are not
     * selected by the changed object, because a change can be shown by any page, e.g. a renamed
     * word in a value list of another page; the cached api answers are selected by the type of the
     * changed object, because e.g. a changed view or source is not part of the cached phrase list
     * (see api_lists_outdated_by)
     *
     * like filling the cache this is a system action, so it is done as the system user and a
     * failure is only logged: the user has the change in the database, and a page that is cleared
     * too late is a stale page, not a lost change
     *
     * @param user_message_ui $msg_ui with the user that has done the change
     * @param bool $is_default true if an admin has changed the default of all users e.g. of a setting
     * @param string $class the class of the changed object e.g. word
     * @param bool $cfg_outdated true if the change can be part of the cached config values (see config_outdated_by)
     * @return void
     */
    private function drop_cached_pages(user_message_ui $msg_ui, bool $is_default, string $class, bool $cfg_outdated): void
    {
        $cac_page = new db_cache_page();
        // the cached config values include the overwrites of the user e.g. of the settings page
        $cac_cfg = new db_cache(user_backend::system());
        $del_msg = new backend_user_message(user_backend::system()); // not reported, see above
        $usr = $msg_ui->usr;
        $usr_id = self::session_user_id();
        $own_only = ($usr_id > 0 and $usr != null and !$usr->uses_standard_data() and !$is_default);
        // zero selects the pages and answers of all users
        $del_usr_id = $own_only ? $usr_id : 0;
        $cac_page->del_html($del_msg, $del_usr_id);
        foreach (self::api_lists_outdated_by($class) as $lst_class) {
            $cac_page->del_api($lst_class, $del_msg, $del_usr_id);
        }
        if ($cfg_outdated and $own_only) {
            $cac_cfg->del_by_user($usr_id, $del_msg);
        } elseif ($cfg_outdated) {
            $cac_cfg->del_by_types(config_numbers::CACHE_TYPES, $del_msg);
        }
        // the answer of the config api is built from the cached config values (api/config)
        if ($cfg_outdated) {
            $cac_page->del_api(config_numbers::class, $del_msg, $del_usr_id);
            // the files have no user selection, so the config of every user is read again
            config_numbers::del_file_cache($del_msg);
        }
        if (!$del_msg->is_ok()) {
            log_warning('removing the cached pages after a change of user ' . $usr_id
                . ' failed because ' . $del_msg->get_message());
        }
    }

    /**
     * the cached config holds the values that name the system configuration with their phrase
     * names, so a value without this phrase and e.g. a formula keep it; if the phrases of a value
     * are not known or the object type is not listed the cache is dropped, so that a config
     * change never stays hidden behind an outdated cache
     *
     * @param object $changed the changed object e.g. a value
     * @return bool true if the write can change the cached config
     */
    static function config_outdated_by(object $changed): bool
    {
        $result = true;
        foreach (self::CONFIG_KEPT_BY as $kept_class) {
            if ($changed instanceof $kept_class) {
                $result = false;
            }
        }
        if ($changed instanceof value_ui) {
            $names = $changed->phr_lst()->names();
            $all_named = ($names != [] and !in_array('', $names));
            $result = (!$all_named or in_array(triples::SYSTEM_CONFIG, $names));
        }
        return $result;
    }

    /**
     * the lists whose cached api answers a write of an object of the given class outdates;
     * all of them for an object that is not known to be shown or not shown by any list,
     * so that a new object type never leaves an outdated api answer in the cache
     *
     * @param string $class the class of the changed object e.g. word or a child class of it
     * @return array the list classes of the outdated api answers e.g. value_list
     */
    static function api_lists_outdated_by(string $class): array
    {
        $result = self::API_CACHED_LISTS;
        foreach (self::API_LISTS_KEPT_BY as $kept_class) {
            if (is_a($class, $kept_class, true)) {
                $result = [];
            }
        }
        foreach (self::API_LISTS_OUTDATED_BY as $changed_class => $lst_classes) {
            if (is_a($class, $changed_class, true)) {
                $result = $lst_classes;
            }
        }
        return $result;
    }

    /**
     * request the background rendering of the user specific html page
     * a failure is only logged because the user already has the standard page
     *
     * @param db_cache_page $cac_page the cached page that should be rendered again
     * @param user_backend $usr the session user for whom the page should be rendered
     * @return void
     */
    private function request_page_refresh(
        db_cache_page $cac_page,
        user_backend  $usr
    ): void
    {
        $job = new job_backend($usr);
        $job->set_type(job_types::PAGE_REFRESH, $usr);
        $job->row_id = $cac_page->id();
        $job_msg = new backend_user_message($usr);
        $job->save($job_msg);
        if (!$job_msg->is_ok()) {
            log_warning('page refresh job for ' . $cac_page->dsp_id()
                . ' failed because ' . $job_msg->get_message());
        }
    }

    /**
     * react to a user action such as pressing the save button on an edit form:
     * the action const sets the user process step, then the request is run through
     * url_to_action (which for a still unconfirmed change returns the confirm change view url)
     * and the resulting url is rendered via url_to_html.
     * This is the two step dispatch of http/view.php wrapped in one call for the workflow tests.
     *
     * @param array $url_arr the parsed url of the user action e.g. the submitted edit form
     * @param user_request $req the bundled request context (message with the requesting user, cache and the do_it flag)
     * @return string the html code of the next page shown to the user
     */
    function execute_and_next(
        array        $url_arr,
        user_request $req
    ): string
    {
        global $sys;

        // measure the action and the rendering separately, so a slow request shows which of the two
        // is slow; an interleaved db read or write still counts as db_read / db_write because its
        // own switch() restores this section
        $sys->times->switch(system_time_type::URL_TO_ACTION);
        $next_url = $this->url_to_action($url_arr, $req->msg, $req->dto, $req->do_it);
        $sys->times->switch();
        // url_to_html counts the rendering and the api wait itself
        return $this->url_to_html($next_url, $req->msg, $req->dto, $req->test_mode);
    }


    /*
     * execute
     */

    /**
     * validate credentials, start the session, and return the URL to redirect to after login
     * TODO Prio 2 review and try to avoid the backend frontend mix for user returns
     *
     * @param array $url_array the normalised URL params including username and password
     * @param user_message_ui $msg_ui collects errors if login fails
     * @param user_ui $usr_ui updated in-place from the backend user's api_json on success
     * @param bool $do_it false for unit tests that should not touch the session
     * @return array URL array pointing to the back page (or the start view if no back target) on success, or the original login URL (minus credentials) on failure
     */
    private function action_login(
        array           $url_array,
        user_message_ui $msg_ui,
        user_ui         &$usr_ui,
        bool            $do_it
    ): array
    {
        // no 'htmlspecialchars()' to avoid converting usernames like O'Brien or a&b before writing to the database
        // SQL injection protection is done be using only prepared queries
        $usr_name = $url_array[url_var::USERNAME] ?? $url_array[url_var::USERNAME_HUMAN] ?? '';
        $pw = $url_array[url_var::USER_PASSWORD] ?? $url_array[url_var::USER_PASSWORD_HUMAN] ?? '';
        $logged_in = false;

        if ($do_it) {
            $db_usr = new user_backend();
            $login_msg = new backend_user_message();
            $logged_in = $db_usr->login($usr_name, $pw, $login_msg);
            if ($logged_in) {
                // reject before starting the session if a user whitelist is active and this user is not on it
                server_guard::enforce_user((string)$db_usr->id(), $db_usr->name());
                $this->start_user_session($db_usr->id(), $db_usr->name());
                $usr_ui->set_from_json($db_usr->api_json([], $login_msg), $msg_ui);
            } else {
                $msg_login_ui = new user_message_ui();
                $msg_login_ui->api_mapper($login_msg->api_array($login_msg), $msg_ui);
                $msg_ui->merge($msg_login_ui);
            }
        }

        if ($logged_in) {
            // without a back target show the start view after the login, not the login view again
            $back_array = html_base::url_par_from_back_part($url_array);
            $next_url = empty($back_array) ? self::start_view_url() : $back_array;
        } else {
            // strip credentials so they don't leak into the rendered page; preserve the mask and 9-prefixed back params
            $next_url = $url_array;
            unset($next_url[url_var::USERNAME], $next_url[url_var::USERNAME_HUMAN]);
            unset($next_url[url_var::USER_PASSWORD], $next_url[url_var::USER_PASSWORD_HUMAN]);
            unset($next_url[url_var::SESSION_TOKEN], $next_url[url_var::POST_SUBMIT]);
        }
        return $next_url;
    }

    /**
     * validate the signup form, create the user account, auto-login, and return the next URL
     *
     * @param array $url_array the normalised URL params including username, email, and passwords
     * @param user_message_ui $msg_ui collects validation errors or save failures
     * @param user_ui $usr_ui updated in-place from the new user's api_json on success
     * @param bool $do_it false for unit tests that should not touch the database or session
     * @return array URL array pointing to the back page on success, or the signup page (minus passwords) on failure
     */
    private function action_signup(
        array           $url_array,
        user_message_ui $msg_ui,
        user_ui         &$usr_ui,
        bool            $do_it
    ): array
    {
        // no htmlspecialchars() — SQL injection is handled by prepared queries; output escaping happens in form_input()
        $usr_name = $url_array[url_var::USERNAME] ?? $url_array[url_var::USERNAME_HUMAN] ?? '';
        $email = $url_array[url_var::EMAIL] ?? $url_array[url_var::EMAIL_HUMAN] ?? '';
        $pw = $url_array[url_var::USER_PASSWORD] ?? $url_array[url_var::USER_PASSWORD_HUMAN] ?? '';
        $pw_re = $url_array[url_var::USER_PASSWORD_RETYPE] ?? $url_array[url_var::USER_PASSWORD_RETYPE_HUMAN] ?? '';
        $signed_up = false;

        if ($do_it) {
            // only a problem of this form may stop the signup, so the checks below report into an own
            // buffer and an unrelated earlier problem of the request never blocks a valid signup
            $form_msg = new user_message_ui(); // the problems of the form check, merged into $msg_ui right away
            // reject a user name with a path or control character so it can never be used to build
            // a file path (e.g. the config file cache keys by user id now, but a raw name must also
            // never travel into a path) or break out of an output context; the check stays a lenient
            // deny-list so the reserved names (which contain spaces and dots) remain valid
            if (str_contains($usr_name, '/')
                or str_contains($usr_name, '\\')
                or preg_match('/[\x00-\x1f]/', $usr_name) === 1) {
                $form_msg->add(msg_id::SIGNUP_ERR_NAME_INVALID, []);
            }
            // block signup up front if a user whitelist is active and this name is not on it;
            // no account is created and the user is told how to get access (see is_ok() gate below)
            if (server_guard::user_rejected('', $usr_name)) {
                $form_msg->add(msg_id::SIGNUP_ERR_WHITELIST, []);
            }
            $existing = new user_backend();
            // the signup system user adds the new account, so it is also the author of its change log
            $sgn_load_msg = new backend_user_message(); // a buffer for the load of the signup user, merged below
            $signup_msg = new backend_user_message($this->signup_user($sgn_load_msg)); // a backend buffer, merged into $msg_ui below
            $signup_msg->merge($sgn_load_msg);
            $existing->load_by_name($usr_name, $signup_msg);
            // the name of a system user is never free, because the signup logs in the new user (see user::can_login)
            if ($existing->has_db_id() or users::is_system_name($usr_name)) {
                // the distinct message reveals that the name is taken (user enumeration), unlike
                // the neutral reset flow (see action_login_reset); a conscious trade-off because
                // without it the user cannot pick a free name, so signup would be impossible;
                // the message points a returning user to the password reset instead, and the
                // planned per-ip request rate limit will bound the probing speed (see pending.md)
                $form_msg->add(msg_id::SIGNUP_ERR_NAME_EXISTS, []);
            }
            if (empty($email)) {
                $form_msg->add(msg_id::SIGNUP_ERR_EMAIL_EMPTY, []);
            }
            if (empty($pw)) {
                $form_msg->add(msg_id::SIGNUP_ERR_PW_EMPTY, []);
            }
            if (empty($pw_re)) {
                $form_msg->add(msg_id::SIGNUP_ERR_PW_RETYPE_EMPTY, []);
            }
            if (!empty($pw) && !empty($pw_re) && $pw !== $pw_re) {
                $form_msg->add(msg_id::SIGNUP_ERR_PW_MISMATCH, []);
            }
            $msg_ui->merge($form_msg);

            if ($form_msg->is_ok()) {
                $new_usr = new user_backend();
                $new_usr->name = $usr_name;
                $new_usr->email = $email;
                $new_usr->set_password($pw, $signup_msg);
                $key = $this->signup_confirm_key($new_usr, $signup_msg);
                if ($signup_msg->is_ok()) {
                    $new_usr->save($signup_msg);
                    $usr_by_name = new user_backend();
                    $usr_by_name->load_by_name($usr_name, new backend_user_message());
                    $usr_id = $usr_by_name->id();
                    if ($usr_id > 0) {
                        $this->start_user_session($usr_id, $usr_name);
                        $usr_ui->set_from_json($usr_by_name->api_json([], $signup_msg), $msg_ui);
                        $signed_up = true;
                        $this->send_signup_mail($usr_by_name, $key, $msg_ui);
                    } else {
                        log_err_reported('Cannot find id for ' . $usr_name . ' after signup.', 'action_signup');
                        $signup_msg->add(msg_id::SIGNUP_ERR_FAILED, []);
                    }
                }
                $msg_signup_ui = new user_message_ui();
                $msg_signup_ui->api_mapper($signup_msg->api_array($signup_msg), $msg_ui);
                $msg_ui->merge($msg_signup_ui);
            }
        }

        if ($signed_up) {
            $back_array = html_base::url_par_from_back_part($url_array);
            $next_url = empty($back_array) ? self::start_view_url() : $back_array;
        } else {
            // strip passwords so they don't leak into the rendered page; preserve mask and 9-prefixed back params
            $next_url = $url_array;
            unset($next_url[url_var::USER_PASSWORD], $next_url[url_var::USER_PASSWORD_HUMAN]);
            unset($next_url[url_var::USER_PASSWORD_RETYPE], $next_url[url_var::USER_PASSWORD_RETYPE_HUMAN]);
            unset($next_url[url_var::SESSION_TOKEN], $next_url[url_var::POST_SUBMIT]);
        }
        return $next_url;
    }

    /**
     * log the user in for the next requests of the browser after the login, the signup or the activation;
     * skipped if this is not a live request (see live_request)
     * @param int $usr_id the id of the user that is logged in
     * @param string $usr_name the name of the user shown in the navbar
     */
    private function start_user_session(int $usr_id, string $usr_name): void
    {
        if ($this->live_request) {
            // a session can only be started before any output has been sent, and restarting the
            // session that frontend::start has already started would only raise a php notice;
            // in the http streamed test runs the output is already flowing, so there only the
            // session vars are set without a php session
            if (session_status() === PHP_SESSION_NONE and !headers_sent()) {
                session_start();
            }
            // regenerate the session id on this authentication transition so a planted session id
            // cannot become authenticated (session fixation); the new session cookie can also only
            // be sent before any output, so the regeneration is skipped when it could not work anyway
            if (session_status() === PHP_SESSION_ACTIVE and !headers_sent()) {
                session_regenerate_id(true);
            }
            // always rotate the CSRF token on login/signup/activation so a pre-auth token cannot persist
            try {
                $_SESSION[url_var::SESSION_TOKEN] = bin2hex(random_bytes(32));
            } catch (RandomException $e) {
                log_err('RandomException ' . $e->getMessage());
            }
            $_SESSION[url_var::SESSION_USER_ID] = $usr_id;
            $_SESSION[url_var::USERNAME_HUMAN] = $usr_name;
            $_SESSION[url_var::SESSION_LOGGED] = true;
        }
    }

    /**
     * reserve the name of a new account and set the key of the mail that confirms its email
     * @param user_backend $new_usr the account that is not yet saved
     * @param backend_user_message $msg with the signup system user as requester and to report e.g. that it may not set the profile
     * @return string the cleartext key for the mail or an empty string if no key could be created
     */
    private function signup_confirm_key(user_backend $new_usr, backend_user_message $msg): string
    {
        $new_usr->raise_signup_profile(user_profiles::NAME_ONLY, $msg->usr, $msg);
        $key = $this->new_activation_key();
        if ($key != '') {
            $new_usr->set_activation_key($key, user_backend::SIGNUP_KEY_VALIDITY);
        }
        return $key;
    }

    /**
     * send the mail with the link that confirms the email of a new account and tell the user
     * @param user_backend $new_usr the saved account with its id and email
     * @param string $key the cleartext key of signup_confirm_key, empty if none could be created
     * @param user_message_ui $msg_ui to tell the user that the mail has been sent
     */
    private function send_signup_mail(user_backend $new_usr, string $key, user_message_ui $msg_ui): void
    {
        if ($key == '') {
            // the account works anyway and the email can still be confirmed with a password reset
            $msg_ui->add(msg_id::RESET_ERR_KEY_GEN, [], true);
        } elseif ($this->send_activation_mail($new_usr, $key,
            msg_id::SIGNUP_MAIL_SUBJECT, msg_id::SIGNUP_MAIL_KEY_INTRO, msg_id::SIGNUP_MAIL_IGNORE, $msg_ui)) {
            $msg_ui->add(msg_id::SIGNUP_MAIL_SENT, [], true);
        } else {
            // the account works anyway, the reason is in the system log for the admin
            $msg_ui->add(msg_id::SIGNUP_MAIL_FAILED, [], true);
        }
    }

    /**
     * the system user that creates the new accounts and confirms their email (see user::can_set_profile)
     * @param backend_user_message $msg to report a problem of the database read
     * @return user_backend the signup system user
     */
    private function signup_user(backend_user_message $msg): user_backend
    {
        $sgn_usr = new user_backend();
        $sgn_usr->load_by_code_id(users::SYSTEM_SIGNUP_CODE_ID, $msg);
        return $sgn_usr;
    }

    /**
     * validate the activation key, confirm the email, set the new password if given and auto-login the user
     * @param array $url_array the normalised URL params; expects id, key and optionally the two password fields
     * @param user_message_ui $msg_ui collects validation and save errors shown to the user
     * @param user_ui $usr_ui updated in-place from the activated user's api_json on success
     * @param bool $do_it false for unit tests that should not touch the database or session
     * @return array URL array pointing to the back page on success, or the activate page (minus passwords) on failure
     */
    private function action_login_activate(
        array           $url_array,
        user_message_ui $msg_ui,
        user_ui         &$usr_ui,
        bool            $do_it
    ): array
    {
        global $mtr;

        $usr_id = (int)($url_array[url_var::ID] ?? 0);
        $post_key = $url_array[url_var::POST_KEY] ?? '';
        $pw = $url_array[url_var::USER_PASSWORD] ?? $url_array[url_var::USER_PASSWORD_HUMAN] ?? '';
        $pw_re = $url_array[url_var::USER_PASSWORD_RETYPE] ?? $url_array[url_var::USER_PASSWORD_RETYPE_HUMAN] ?? '';
        $activated = false;

        if ($do_it) {
            if ($usr_id <= 0) {
                $msg_ui->add_message($mtr->txt(msg_id::ACTIVATE_ERR_MISSING_ID));
            } else {
                $usr = new user_backend();
                $load_msg = new backend_user_message(); // a buffer for the load of the account, merged below
                $usr->load_by_id($usr_id, $load_msg);
                // the user changes its own account, which is only saved below after the key is valid
                $activate_msg = new backend_user_message($usr); // a backend buffer, merged into $msg_ui below
                $activate_msg->merge($load_msg);

                // compare the stored key hash with the hash of the posted key in constant time
                if ($usr->activation_key_valid($post_key)) {
                    // without a password the link only confirms the email e.g. of a new account
                    $pw_given = (!empty($pw) or !empty($pw_re));
                    // only a problem of the two password fields may stop the activation, so the
                    // checks report into an own buffer (see the gate below)
                    $form_msg = new user_message_ui(); // the problems of the form check, merged into $msg_ui right away
                    if ($pw_given and empty($pw)) {
                        $form_msg->add(msg_id::SIGNUP_ERR_PW_EMPTY, []);
                    }
                    if ($pw_given and empty($pw_re)) {
                        $form_msg->add(msg_id::SIGNUP_ERR_PW_RETYPE_EMPTY, []);
                    }
                    if (!empty($pw) && !empty($pw_re) && $pw !== $pw_re) {
                        $form_msg->add(msg_id::SIGNUP_ERR_PW_MISMATCH, []);
                    }
                    $msg_ui->merge($form_msg);

                    if ($form_msg->is_ok()) {
                        if ($pw_given) {
                            $usr->set_password($pw, $activate_msg);
                        }
                        // the key has been sent to the email of the account, so a valid key confirms the email
                        $usr->raise_signup_profile(user_profiles::EMAIL, $this->signup_user($activate_msg), $activate_msg);
                        if ($activate_msg->is_ok()) {
                            $usr->activation_key = '';
                            $usr->activation_timeout = new DateTime();
                            $usr->save($activate_msg);
                            $usr_by_id = new user_backend();
                            $usr_by_id->load_by_id($usr_id, new backend_user_message());
                            if ($usr_by_id->has_db_id()) {
                                // reject before starting the session if a user whitelist is active and this user is not on it
                                server_guard::enforce_user((string)$usr_id, $usr_by_id->name());
                                $this->start_user_session($usr_id, $usr_by_id->name());
                                $usr_ui->set_from_json($usr_by_id->api_json([], $activate_msg), $msg_ui);
                                $activated = true;
                            } else {
                                log_err_reported('Cannot find id ' . $usr_id . ' after password change.', 'action_login_activate');
                                $activate_msg->add_message_text($mtr->txt(msg_id::ACTIVATE_ERR_FAILED));
                            }
                        }
                        $msg_activate_ui = new user_message_ui();
                        $msg_activate_ui->api_mapper($activate_msg->api_array($activate_msg), $msg_ui);
                        $msg_ui->merge($msg_activate_ui);
                    }
                } else {
                    // a still valid key that did not match is a wrong key; otherwise it is absent
                    // or timed out, so the user is asked to request a new reset link
                    if ($usr->has_active_activation_key()) {
                        $msg_ui->add_message($mtr->txt(msg_id::ACTIVATE_ERR_KEY_MISMATCH));
                    } else {
                        $msg_ui->add_message($mtr->txt(msg_id::ACTIVATE_ERR_KEY_EXPIRED));
                    }
                }
            }
        }

        if ($activated) {
            $back_array = html_base::url_par_from_back_part($url_array);
            $next_url = empty($back_array) ? self::start_view_url() : $back_array;
        } else {
            $next_url = $url_array;
            unset($next_url[url_var::USER_PASSWORD], $next_url[url_var::USER_PASSWORD_HUMAN]);
            unset($next_url[url_var::USER_PASSWORD_RETYPE], $next_url[url_var::USER_PASSWORD_RETYPE_HUMAN]);
            unset($next_url[url_var::SESSION_TOKEN], $next_url[url_var::POST_SUBMIT]);
        }
        return $next_url;
    }

    /**
     * record the logoff time, clear the session and reset the requesting user to the anonymous IP-only state
     * mirrors the login process: on login the user is set to the DB user; on logout it is reset to empty
     * @param user_ui $usr_ui the requesting user whose account gets the last_logoff; reset to an empty (IP-only) object after logout
     * @param user_message_ui $msg_ui collects errors from saving the logoff time
     * @param bool $do_it false for unit tests that should not touch the database or session
     * @return array URL array pointing to the logout confirmation view
     */
    private function action_logout(
        user_ui         &$usr_ui,
        user_message_ui $msg_ui,
        bool            $do_it,
        array           $url_array = []
    ): array
    {
        if ($do_it) {
            $this->save_logoff($usr_ui, $msg_ui);
            if (isset($_SESSION)) {
                $_SESSION = [];
                session_destroy();
            }
        }
        $usr_ui = new user_ui();
        // keep the '9'-prefixed back target of the logout request in the logout page url, so the
        // logout page (and a login from there) can send the user back to the original page
        $url = [url_var::MASK => html_base::view_for_url(views::LOGOUT)];
        foreach ($url_array as $key => $val) {
            if (str_starts_with($key, url_var::BACK)) {
                $url[$key] = $val;
            }
        }
        return $url;
    }

    /**
     * write the logoff time of the requesting user to the account; separated from action_logout, which also
     * destroys the session, so that a test can check the write
     *
     * @param user_ui $usr_ui the requesting user whose account gets the last_logoff
     * @param user_message_ui $msg_ui collects the errors of saving the logoff time
     * @return bool true if the logoff time has been written, false e.g. for an anonymous user, who has no account
     */
    function save_logoff(user_ui $usr_ui, user_message_ui $msg_ui): bool
    {
        $result = false;
        // an anonymous user has no account, so the logout of a visitor starts no query
        if ($usr_ui->id() > 0) {
            // the account is loaded by the id of the requesting user like in action_login_activate
            $usr = new user_backend();
            $logoff_msg = new backend_user_message($usr); // the user saves its own logoff time, merged into $msg_ui below
            $usr->load_by_id($usr_ui->id(), $logoff_msg);
            if ($usr->has_db_id()) {
                $usr->last_logoff = new DateTime();
                $result = $usr->save($logoff_msg);
            }
            $msg_logoff_ui = new user_message_ui();
            $msg_logoff_ui->api_mapper($logoff_msg->api_array($logoff_msg), $msg_ui);
            $msg_ui->merge($msg_logoff_ui);
        }
        return $result;
    }

    /**
     * translate a message for use in outgoing emails: returns the user-language text, or
     * "user-language / English" when the user language differs from English
     * @param msg_id $id the message constant to translate
     * @return string the bilingual text suitable for an email body or subject line
     */
    private function mail_txt(msg_id $id): string
    {
        global $mtr;
        $user_txt = $mtr->txt($id);
        $en_txt = $mtr->txt($id, language_codes::EN);
        if ($user_txt === $en_txt) {
            return $user_txt;
        }
        return $user_txt . ' / ' . $en_txt;
    }

    /**
     * @return string a new random key for the activation link, or an empty string if no random bytes are available
     */
    private function new_activation_key(): string
    {
        $key = '';
        try {
            $key = bin2hex(random_bytes(10));
        } catch (RandomException $e) {
            log_err('RandomException in new_activation_key: ' . $e->getMessage());
        }
        return $key;
    }

    /**
     * the link of the signup and the reset mail that opens the activation page of the user
     * @param int $usr_id the id of the user that confirms the email or sets a new password
     * @param string $key the cleartext activation key, of which only the hash is stored
     * @return string e.g. 'zukunft.com/login_activate?ue=5&key=1a2b'
     */
    static function activation_url(int $usr_id, string $key): string
    {
        return POD_NAME . api::LOGIN_ACTIVATE_FORWARD
            . url_var::PAR . url_var::USER_TO_EDIT . url_var::EQ . $usr_id
            . url_var::ADD . url_var::POST_KEY . url_var::EQ . $key;
    }

    /**
     * send the mail with the activation key and link e.g. to confirm the email of a new account;
     * a test run (live_request false) builds the mail but never sends it
     * @param user_backend $db_usr the user with the email address to which the mail is sent
     * @param string $key the cleartext activation key
     * @param msg_id $subject the subject e.g. msg_id::SIGNUP_MAIL_SUBJECT
     * @param msg_id $key_intro the text in front of the key e.g. msg_id::SIGNUP_MAIL_KEY_INTRO
     * @param msg_id $ignore the last line for a user who has not asked for the mail e.g. msg_id::SIGNUP_MAIL_IGNORE
     * @param user_message_ui $msg_ui to report why the mail could not be sent, which the user cannot fix
     * @return bool true if the mail server has accepted the mail or if this is a test run
     */
    private function send_activation_mail(
        user_backend    $db_usr,
        string          $key,
        msg_id          $subject,
        msg_id          $key_intro,
        msg_id          $ignore,
        user_message_ui $msg_ui
    ): bool
    {
        $mail_subject = POD_NAME . ' - ' . $this->mail_txt($subject);
        $mail_body = $this->mail_txt(msg_id::RESET_MAIL_HELLO) . "\n\n"
            . $this->mail_txt($key_intro) . ' ' . $key . "\n\n"
            . $this->mail_txt(msg_id::RESET_MAIL_LINK_INTRO) . "\n" . self::activation_url($db_usr->id(), $key) . "\n\n"
            . $this->mail_txt($ignore);
        $result = true;
        if ($this->live_request) {
            $result = new mail_sender()->send($db_usr->email, $mail_subject, $mail_body, $msg_ui);
        }
        return $result;
    }

    /**
     * send a password-reset email and redirect to the activation page
     * @param array $url_array the normalised URL params (expects USERNAME_HUMAN and/or EMAIL_HUMAN)
     * @param user_message_ui $msg_ui collects errors shown to the user
     * @param bool $do_it false for unit tests that should not touch the database or send email
     * @return array URL array for the next page
     */
    private function action_login_reset(
        array           $url_array,
        user_message_ui $msg_ui,
        bool            $do_it
    ): array
    {
        global $mtr;

        $usr_name = $url_array[url_var::USERNAME_HUMAN] ?? '';
        $usr_mail = $url_array[url_var::EMAIL_HUMAN] ?? '';
        $db_usr = new user_backend();

        if ($do_it) {
            // only a matching account gets a reset mail, but the user is told the same either way
            // (see the neutral message below), so the reset never reveals whether the account exists
            if ($db_usr->load_by_name_or_email($usr_name, $usr_mail, new backend_user_message())
                and $db_usr->can_login()) {
                $key = $this->new_activation_key();
                if ($key != '') {
                    // store only the sha256 hash of the key with a short validity; the cleartext
                    // $key is never persisted and is sent to the user by email below
                    $db_usr->set_activation_key($key);
                    // the key is written on behalf of the user of the account, which only gets it by its email
                    $reset_msg = new backend_user_message($db_usr); // not reported, see the neutral response below
                    $db_usr->save($reset_msg);
                    // a save failure is logged, not shown, so the response stays identical for an
                    // existing and a non-existing account (do not merge it into the user message)
                    if ($reset_msg->is_ok()) {
                        // a mail problem is only logged, because a notice would happen only for an
                        // existing account and would therefore tell the sender that it exists
                        $mail_msg = new user_message_ui(); // not reported, see the neutral response below
                        $this->send_activation_mail($db_usr, $key,
                            msg_id::RESET_MAIL_SUBJECT, msg_id::RESET_MAIL_KEY_INTRO, msg_id::RESET_MAIL_IGNORE,
                            $mail_msg);
                    } else {
                        log_err('password reset save failed: ' . $reset_msg->all_message_text());
                    }
                }
            }
            // the same neutral confirmation for a found and a not-found account (user enumeration)
            $reset_txt = $mtr->txt(msg_id::RESET_MAIL_SENT);
            // only a user of 0.0.2 who knows the name and the email of the account is told why the reset is needed
            if ($db_usr->is_password_not_moved($usr_name, $usr_mail)) {
                $reset_txt .= ' ' . $mtr->txt(msg_id::RESET_PASSWORD_NOT_MOVED);
            }
            $msg_ui->add_message($reset_txt);
        }

        // the same next page in both cases; a real account received the reset link (with its id and
        // key) by email, so the redirect carries no user id, which would leak that the account exists
        return [url_var::MASK => html_base::view_for_url(views::LOGIN)];
    }

    /**
     * apply a sys_log status update on behalf of an admin: when an admin clicks "close" on a
     * sys_log row the id + status arrive as URL parameters and the matching entry is saved with the new
     * status; non-admins and incomplete parameters are ignored — the page is just re-rendered
     *
     * @param array $url_array the normalised URL params; expects ID (log id) and
     *                         rest_ctrl::PAR_LOG_STATUS (new status id)
     * @param user_message_ui $msg_ui collects backend errors so they surface in the notification bar; carries the requesting user and only admins may perform this action
     * @param bool $do_it set to false in unit tests so the DB is not touched
     * @return array the URL array for the next page — stays on the error_update view with the
     *               action parameters stripped so a page reload does not re-submit the change
     */
    private function action_error_update(
        array           $url_array,
        user_message_ui $msg_ui,
        bool            $do_it
    ): array
    {
        $usr = $msg_ui->usr;
        if ($do_it and $usr != null and $usr->is_admin()) {
            $log_id = (int)($url_array[url_var::ID] ?? 0);
            $status_id = (int)($url_array[rest_ctrl::PAR_LOG_STATUS] ?? 0);
            if ($log_id > 0 and $status_id > 0) {
                // the admin who closes the entry is the user of its change log entry
                $load_msg = new backend_user_message(); // a buffer of the admin load, merged into the close message
                $adm = new user_backend();
                $adm->load_by_id($usr->id(), $load_msg);
                $save_msg = new backend_user_message($adm); // the problems of the close, shown by the frontend message below
                $save_msg->merge($load_msg);
                // loaded first, because the save writes every field that differs from the database row
                $err_entry = new sys_log_backend();
                $err_entry->load_by_id($log_id, $save_msg);
                $err_entry->status_id = $status_id;
                $err_entry->save($save_msg);
                $msg_ui->api_mapper($save_msg->api_array($save_msg), $msg_ui);
            }
        }
        $next_url = $url_array;
        unset($next_url[url_var::ID]);
        unset($next_url[rest_ctrl::PAR_LOG_STATUS]);
        unset($next_url[url_var::POST_SUBMIT]);
        $next_url[url_var::MASK] = html_base::view_for_url(views::ERROR_UPDATE);
        return $next_url;
    }

    /**
     * execute a create, update, or delete action on a sandbox object and return the next URL
     * @param array $url_array the normalised URL params
     * @param int $view the view ID that determines the object type
     * @param user_message_ui $usr_msg collects errors and carries the requesting user executing the action
     * @param data_object $dto the frontend cache
     * @param string $crud one of url_var::CRUD_CREATE / CRUD_UPDATE / CRUD_DELETE
     * @param bool $do_it false for unit tests that should not touch the database
     * @return array URL array for the next page
     */
    /**
     * the confirm view that matches a crud mask for a change that still needs user confirmation
     *
     * @param int|string $view the requested edit / add / delete mask
     * @param string $step the user process step; only STEP_CONFIRM needs a confirm view
     * @return int|string the confirm view as html_base::view_for_url names it or 0 if the change does not need a confirm step
     */
    private function confirm_view_id(int|string $view, string $step): int|string
    {
        $confirm_view = 0;
        $msk_code_id = url_var::view_code_id($view);
        if ($step == url_var::STEP_CONFIRM) {
            if (in_array($msk_code_id, views::ADD_MASKS_CODE_IDS, true)) {
                $confirm_view = html_base::view_for_url(views::CONFIRM_ADD);
            } elseif (in_array($msk_code_id, views::EDIT_MASKS_CODE_IDS, true)) {
                $confirm_view = html_base::view_for_url(views::CONFIRM_EDIT);
            } elseif (in_array($msk_code_id, views::DEL_MASKS_CODE_IDS, true)) {
                $confirm_view = html_base::view_for_url(views::CONFIRM_DEL);
            }
        }
        return $confirm_view;
    }

    /**
     * true if the url carries object field values (e.g. of a form submit, a confirm view url or a
     * prefilled edit link) and not only the control vars that select the view, the object and the
     * render mode; the '9'-prefixed back vars are navigation targets and no object values either
     *
     * @param array $url_array the parsed url
     * @return bool true if at least one url key is an object field value
     */
    private function url_has_object_values(array $url_array): bool
    {
        return $this->url_object_values($url_array) != [];
    }

    /**
     * the object field values of a url without the control vars that select the view, the object and
     * the render mode and without the '9'-prefixed back navigation targets, the '7'-prefixed link
     * vars and the '6'-prefixed reference rows, e.g. to carry the posted values of a simulated write
     * to the following page (see action_crud)
     *
     * @param array $url_array the parsed url
     * @return array the url keys and values that are object field values
     */
    private function url_object_values(array $url_array): array
    {
        $result = [];
        foreach ($url_array as $key => $val) {
            if (!in_array($key, url_var::CONTROL_VARS)
                and $key != rest_ctrl::PAR_VIEW_NEW_ID
                and !str_starts_with($key, url_var::BACK)
                and !str_starts_with($key, url_var::LINK)
                and !str_starts_with($key, url_var::REF_ROW)
                and !str_starts_with($key, url_var::TRIPLE_ROW)) {
                $result[$key] = $val;
            }
        }
        return $result;
    }

    /**
     * log a confirm or confirmed step that no action handles, because these steps are a write request
     * and ignoring one silently would hide the missing database change from the user: the returned url
     * just re-renders the requested view, which looks exactly like the redirect after a successful
     * write (see docs/llm/structure.md); the plain navigation steps (show, edit, back, cancel) are
     * expected to fall through without an action, so they are not logged
     *
     * @param int|string $view the requested view that no action arm has matched
     * @param string $step the user process step of the request
     * @param user_message_ui $msg to inform the user that the request has been ignored
     */
    private function log_ignored_write_step(int|string $view, string $step, user_message_ui $msg): void
    {
        if ($step == url_var::STEP_CONFIRM or $step == url_var::STEP_CONFIRMED) {
            log_err_msg_ui('the ' . $step . ' step for view ' . $view . ' has been ignored,'
                . ' because the view is not an add, edit or del mask, so nothing has been saved',
                $msg);
        }
    }

    private function action_crud(
        array           $url_array,
        int             $view,
        user_message_ui $msg_ui,
        data_object     $dto,
        string          $crud,
        bool            $do_it
    ): array
    {
        // a confirmed create/update/delete writes the object, so the back mask that carries its type is
        // required here (unlike a standalone confirm view render)
        $dbo = $this->dbo_for_url($view, $url_array, true);
        $dbo->url_mapper($url_array, $msg_ui, $dto);

        // a delete request by name (e.g. right after the confirmed add of the object, when the url
        // does not yet carry the assigned id) resolves the database id first
        if ($crud == url_var::CRUD_DELETE and $dbo instanceof sandbox_named_ui
            and $dbo->id() == 0 and $dbo->name() != '') {
            $dbo->load_by_name($dbo->name(), $msg_ui);
        }

        if ($do_it) {
            $result_msg = match ($crud) {
                url_var::CRUD_CREATE => $dbo->add_via_api($msg_ui),
                url_var::CRUD_UPDATE => $dbo->update($msg_ui),
                url_var::CRUD_DELETE => $dbo->del($msg_ui),
                default => new user_message_ui()
            };
            if (!$result_msg->is_ok()) {
                $msg_ui->merge($result_msg);
                // the settings page changes a value in place, so it is the current view with the error
                if ($this->is_setting_save($url_array, $crud)) {
                    return $this->url_to_back_url($url_array);
                }
                // stay on the current view so the user can fix errors
                return $url_array;
            }
            // the link that the confirm page has shown with a new object needs the id of the object
            if ($crud == url_var::CRUD_CREATE) {
                $this->add_link_of_new($dbo, $url_array, $msg_ui, $dto);
            }
            // the references that the confirm page has shown with the phrase change (see url_var::REF_ROW),
            // and for a new word also the suggested references and 'is a' triples (see url_var::TRIPLE_ROW),
            // which are written after the word, because they need its id; a retry of the open rows of a
            // new word is an update (see below)
            $open_url = $url_array;
            $is_phrase = ($dbo instanceof word_ui or $dbo instanceof triple_ui);
            if ($is_phrase and in_array($crud, [url_var::CRUD_CREATE, url_var::CRUD_UPDATE])) {
                $open_url = $dbo->phrase()->save_ref_rows($url_array, $msg_ui);
                if ($dbo instanceof word_ui) {
                    $open_url = $dbo->phrase()->save_triple_rows($open_url, $msg_ui);
                }
            }
            // every page that shows the written data is now outdated, so the cached pages are
            // removed and rendered again on the next request
            $is_default = ($dbo instanceof value_ui and $dbo->set_default);
            $cfg_outdated = ($this->is_setting_save($url_array, $crud) or self::config_outdated_by($dbo));
            $this->drop_cached_pages($msg_ui, $is_default, $dbo::class, $cfg_outdated);
            // the settings page shows many numbers, so it confirms which one has changed and how
            if ($this->is_setting_save($url_array, $crud)) {
                $msg_ui->add_info($this->setting_saved_text($url_array));
            }
            // the api calls of the rows have no common transaction, so the confirm page shows the
            // reference and triple rows again that could not be written, together with the message why
            if (url_var::ref_rows($open_url) != [] or url_var::triple_rows($open_url) != []) {
                // the new phrase exists now, so the retry of its open rows changes it instead of adding it again
                if ($is_phrase and $crud == url_var::CRUD_CREATE) {
                    $open_url[url_var::MASK] = html_base::view_for_url($dbo::VIEW_EDIT);
                    $open_url[url_var::ID] = $dbo->id();
                }
                return $open_url;
            }
        }

        // on success go back to the calling page: the confirm view set the object's own default view +
        // id as the '9'-prefixed back target, so the user returns to the changed object; the id of
        // the just saved object is preferred over the back id, because the id can change with the
        // write, e.g. a rename by a user that cannot change the standard row creates a new database
        // row and the old id of the back target would show an empty view.
        // an add has no back id at all, because the object did not exist when the confirm view was
        // built, so the id assigned by the write (see db_object::add_via_api) is added here; without
        // it the user would land on the object's own default view with id 0, i.e. an empty page.
        // the start view shows no object, so it never gets an id
        // a calling page that shows another object keeps its own id (see back_shows_object)
        $back_url = $this->url_to_back_url($url_array);
        // the add form that has opened this add (e.g. by the more details link) is done with the write
        if ($crud == url_var::CRUD_CREATE and $this->back_is_add_of_same_object($url_array, $view, $back_url)) {
            $back_url = [url_var::MASK => $this->own_view($url_array, $view)];
        }
        if ($crud != url_var::CRUD_DELETE
            and $dbo instanceof db_object_ui
            and $dbo->id() != 0
            and $this->back_shows_object($url_array, $back_url)) {
            $back_url[url_var::ID] = $dbo->id();
        }
        if (!$do_it and $crud != url_var::CRUD_DELETE) {
            // a simulated write ($do_it false, e.g. a workflow snapshot test) has created or changed
            // no database row, so the following page cannot show the object by its id (an add has
            // none and a test render never loads by id); the posted field values are kept in the
            // url instead, so that the page shows the object as it would have been written rather
            // than an empty object; array_merge would renumber the keys with only digits e.g. the exclusion
            $back_url = array_replace($this->url_object_values($url_array), $back_url);
        }
        return $back_url;
    }

    /**
     * save the numbers that the user has changed on a calculator page and show the page again with
     * the saved numbers; if a save fails, e.g. for a user without login, the page shows the entered
     * numbers again together with the message, so that the input is not lost
     *
     * @param array $url_array the submitted calculator form with the number, group id and shown number of each field
     * @param user_message_ui $msg_ui with the requesting user to collect the result of the save
     * @param bool $do_it false to simulate the save e.g. in a unit test
     * @return array the url of the calculator page
     */
    private function action_calculator_save(array $url_array, user_message_ui $msg_ui, bool $do_it): array
    {
        global $mtr;
        $links = $this->calculator_new_links($url_array, $msg_ui);
        $new_values = $this->calculator_new_values($url_array, $msg_ui);
        $changes = $this->calculator_changes($url_array, $msg_ui);
        $removed = $this->calculator_excluded_values($url_array, $msg_ui);
        $saved = [];
        if ($do_it) {
            // the is a triples first, because they make the phrases of the new values instances of the page, so the
            // number of an instance whose triple has failed is not added, which the message of the triple explains
            $link_ok = [];
            foreach ($links as $field => $trp) {
                $link_msg = $trp->add_via_api($msg_ui);
                $msg_ui->merge($link_msg);
                $link_ok[$field] = $link_msg->is_ok();
            }
            $saved_new = [];
            foreach ($new_values as $field => $val) {
                if ($link_ok[$field] ?? true) {
                    $result_msg = $val->add_via_api($msg_ui);
                    if ($result_msg->is_ok()) {
                        $saved[] = $this->calculator_saved_new_text($url_array, (string)$field, $val);
                        $saved_new[] = (string)$field;
                    } else {
                        $msg_ui->merge($result_msg);
                    }
                }
            }
            // an added instance without a saved number would be saved silently, so its triple is confirmed
            foreach ($link_ok as $field => $is_ok) {
                if ($is_ok and !in_array((string)$field, $saved_new, true)) {
                    $saved[] = $this->calculator_added_text($url_array, (string)$field);
                }
            }
            foreach ($changes as $field => $val) {
                $result_msg = $val->update($msg_ui);
                if ($result_msg->is_ok()) {
                    $saved[] = $this->calculator_saved_text($url_array, (string)$field);
                } else {
                    $msg_ui->merge($result_msg);
                }
            }
            // a removed instance is no instance of the page any more without its numbers of the page, so they are
            // excluded with the logged delete; its is a triple stays for the other pages e.g. the other cases
            foreach ($removed as $field => $val_lst) {
                $del_ok = true;
                foreach ($val_lst as $val) {
                    $result_msg = $val->del($msg_ui);
                    if (!$result_msg->is_ok()) {
                        $msg_ui->merge($result_msg);
                        $del_ok = false;
                    }
                }
                if ($del_ok) {
                    $saved[] = $this->calculator_removed_text($url_array, (string)$field);
                }
            }
            // the pages that show the saved numbers and instances are outdated
            if ($saved != [] or $links != []) {
                $cfg_outdated = array_any([...$new_values, ...$changes], fn(value_ui $val) => self::config_outdated_by($val));
                $this->drop_cached_pages($msg_ui, false, value_ui::class, $cfg_outdated);
            }
        }
        $url = [url_var::MASK => $url_array[url_var::MASK], url_var::ID => $url_array[url_var::ID] ?? 0];
        $has_writes = ($links != [] or $new_values != [] or $changes != [] or $removed != []);
        if (!$msg_ui->is_ok()) {
            $url = array_merge($this->calculator_numbers($url_array), $url);
        } elseif (!$has_writes) {
            $msg_ui->add_info($mtr->txt(msg_id::CALCULATOR_NOTHING_CHANGED));
        }
        // also below the error of a failed write, so that the user sees which writes have succeeded
        if ($saved != []) {
            $lib = new library();
            // the texts are translated and escaped already
            $msg_ui->add_done_html($lib->msg_var_text($saved));
        }
        return $url;
    }

    /**
     * the confirmation of one saved number as html, because the new number links to the default view of the value
     *
     * @param array $url_array the submitted calculator form with the label, the unit, the group id and the numbers of each field
     * @param string $field the url key of the saved field behind the number var e.g. "-2748" for "n-2748"
     * @return array the escaped translated message and its html vars that name the saved number e.g. for
     *               "System size changed to <a href="...">9 kWp</a> (from 10 kWp)"
     */
    function calculator_saved_text(array $url_array, string $field): array
    {
        global $mtr;
        $html = new html_base();
        $unit = $this->calculator_unit_text($url_array, $field);
        $val_url = $html->url_back_as_named(views::VALUE, (string)$url_array[url_var::GROUP . $field], $url_array);
        // both numbers in the same format, because the entered one can be e.g. "1e1" or "9.50"
        $new_num = $html->number_value((float)$url_array[url_var::NUMERIC_VALUE . $field]);
        $old_num = $html->number_value((float)$url_array[url_var::PRE . url_var::NUMERIC_VALUE . $field]);
        // the label is the only free text and therefore filled in last, so it never fills a placeholder itself
        $vars = [
            msg_id::VAR_VALUE => $html->ref($val_url, $new_num . $unit),
            msg_id::VAR_VALUE_CHK => $html->esc($old_num . $unit),
            msg_id::VAR_NAME => $html->esc((string)($url_array[url_var::NAME . $field] ?? '')),
        ];
        return [$html->esc($mtr->txt(msg_id::CALCULATOR_SAVED)), $vars];
    }

    /**
     * the values of a calculator save whose number the user has changed: each number field sends its
     * number, the group id of its value and the number that it has shown (see ui_list::calculator_save_vars),
     * so a field without them e.g. a selector is never saved
     *
     * @param array $url_array the submitted calculator form
     * @param user_message_ui $msg_ui to report an entered text that is not a number
     * @return value_ui[] the values with the changed number
     */
    function calculator_changes(array $url_array, user_message_ui $msg_ui): array
    {
        $shown_key = url_var::PRE . url_var::NUMERIC_VALUE;
        $result = [];
        foreach ($url_array as $key => $shown) {
            if (str_starts_with((string)$key, $shown_key)) {
                $field = substr((string)$key, strlen($shown_key));
                $number = $url_array[url_var::NUMERIC_VALUE . $field] ?? null;
                $grp_id = $url_array[url_var::GROUP . $field] ?? null;
                if ($number === null or $grp_id === null) {
                    log_warning('the calculator field ' . $field . ' has been sent without its number or group id');
                } elseif (!is_numeric($number)) {
                    $msg_ui->add(msg_id::URL_VALUE_NOT_NUMERIC, [msg_id::VAR_VALUE => $number]);
                } elseif ((float)$number != (float)$shown) {
                    $val = new value_ui();
                    $val->set_id(is_numeric($grp_id) ? (int)$grp_id : $grp_id);
                    $val->number = $this->calculator_stored_number($url_array, $field, (float)$number);
                    $result[$field] = $val;
                }
            }
        }
        return $result;
    }

    /**
     * the new values of a calculator save: a number without a database row, e.g. of an instance that the add button
     * has added, sends the phrase ids of its value instead of a group id and a shown number (see calculator_json.js
     * newSaveVars)
     *
     * @param array $url_array the submitted calculator form
     * @param user_message_ui $msg_ui to report a phrase id or an entered text that is not a number
     * @return value_ui[] per field key the value to add, without a field that the user has emptied
     */
    function calculator_new_values(array $url_array, user_message_ui $msg_ui): array
    {
        $result = [];
        foreach ($this->calculator_field_vars($url_array, url_var::PHRASE_LIST) as $field => $id_txt) {
            $ids = explode(',', (string)$id_txt);
            $number = $url_array[url_var::NUMERIC_VALUE . $field] ?? null;
            $ids_ok = array_all($ids, fn(string $id) => filter_var($id, FILTER_VALIDATE_INT) !== false);
            if (!$ids_ok) {
                $msg_ui->add(msg_id::URL_VALUE_NOT_NUMERIC, [msg_id::VAR_VALUE => $id_txt]);
            } elseif ($number === null) {
                log_err_msg_ui('the new calculator field ' . $field . ' has been sent without its number', $msg_ui);
            } elseif ($number !== '' and !is_numeric($number)) {
                $msg_ui->add(msg_id::URL_VALUE_NOT_NUMERIC, [msg_id::VAR_VALUE => $number]);
            } elseif ($number !== '') {
                $val = new value_ui();
                $val->set_phrases_by_is_list($ids, $msg_ui);
                $val->number = $this->calculator_stored_number($url_array, (string)$field, (float)$number);
                $result[$field] = $val;
            }
        }
        return $result;
    }

    /**
     * the is a triples of the instances that the add button of a repeated input has added: each added instance sends
     * the phrase id of the repeated phrase behind the phrase id of the instance (see calculator_json.js numberField)
     *
     * @param array $url_array the submitted calculator form
     * @param user_message_ui $msg_ui to report a phrase id that is not a number or a verb missing in the cache
     * @return triple_ui[] per field key, which is the phrase id of the instance, the triple "instance is a repeated phrase"
     */
    function calculator_new_links(array $url_array, user_message_ui $msg_ui): array
    {
        global $ui_sys;
        $result = [];
        $is_id = $ui_sys?->typ_lst_cache?->vrb?->id(verbs::IS) ?? 0;
        foreach ($this->calculator_field_vars($url_array, url_var::PHRASE_TO) as $field => $to_id) {
            if (filter_var($to_id, FILTER_VALIDATE_INT) === false) {
                $msg_ui->add(msg_id::URL_VALUE_NOT_NUMERIC, [msg_id::VAR_VALUE => $to_id]);
            } elseif ($is_id <= 0) {
                log_err_msg_ui('the verb ' . verbs::IS . ' is missing in the cache, so the instance ' . $field
                    . ' is not linked to its repeated phrase', $msg_ui);
            } else {
                $trp = new triple_ui();
                $trp->set_from_by_id((int)$field, $msg_ui);
                $trp->set_verb_by_id($is_id);
                $trp->set_to_by_id((int)$to_id, $msg_ui);
                $result[$field] = $trp;
            }
        }
        return $result;
    }

    /**
     * @param array $url_array the submitted calculator form
     * @param string $prefix the url var in front of the field key e.g. url_var::PHRASE_LIST
     * @return array per field key, which is a phrase id e.g. "-4812" of "pl-4812", the value of the var
     */
    private function calculator_field_vars(array $url_array, string $prefix): array
    {
        $result = [];
        $pattern = '/^' . preg_quote($prefix, '/') . '(-?\d+)$/';
        foreach ($url_array as $key => $val) {
            if (preg_match($pattern, (string)$key, $match)) {
                $result[$match[1]] = $val;
            }
        }
        return $result;
    }

    /**
     * @param array $url_array the submitted calculator form with the unit of each field
     * @param string $field the field key behind the number var
     * @param float $number the entered number
     * @return float the number to store: a share is entered in percent and stored as the ratio
     */
    private function calculator_stored_number(array $url_array, string $field, float $number): float
    {
        $is_percent = ($url_array[url_var::PHRASE . $field] ?? '') == sandbox_value_ui::UNIT_PERCENT;
        return $is_percent ? $number / 100 : $number;
    }

    /**
     * @param array $url_array the submitted calculator form with the unit of each field
     * @param string $field the field key behind the number var
     * @return string the unit of the field with its separator behind a number, '' for a field without unit
     */
    private function calculator_unit_text(array $url_array, string $field): string
    {
        $unit = (string)($url_array[url_var::PHRASE . $field] ?? '');
        return $unit == '' ? '' : sandbox_value_ui::UNIT_SEPARATOR . $unit;
    }

    /**
     * the confirmation of one added number as html, because the number links to the default view of the new value
     *
     * @param array $url_array the submitted calculator form with the label, the unit and the number of each field
     * @param string $field the field key behind the number var
     * @param value_ui $val the added value with the id that the save has given it
     * @return array the escaped translated message and its html vars e.g. for "Target weight third child saved as 30 %"
     */
    function calculator_saved_new_text(array $url_array, string $field, value_ui $val): array
    {
        global $mtr;
        $html = new html_base();
        $val_url = $html->url_back_as_named(views::VALUE, (string)$val->id(), $url_array);
        $new_num = $html->number_value((float)$url_array[url_var::NUMERIC_VALUE . $field]);
        // the label is the only free text and therefore filled in last, so it never fills a placeholder itself
        $vars = [
            msg_id::VAR_VALUE => $html->ref($val_url, $new_num . $this->calculator_unit_text($url_array, $field)),
            msg_id::VAR_NAME => $html->esc((string)($url_array[url_var::NAME . $field] ?? '')),
        ];
        return [$html->esc($mtr->txt(msg_id::CALCULATOR_SAVED_NEW)), $vars];
    }

    /**
     * the confirmation of an instance that the add button has added and whose number the save has not added, e.g.
     * because the user has emptied it, so that the save of its is a triple is not silent
     *
     * @param array $url_array the submitted calculator form with the label of each added instance
     * @param string $field the phrase id of the added instance
     * @return array the escaped translated message and its html vars e.g. for "Target weight third child added without
     *               a number"
     */
    function calculator_added_text(array $url_array, string $field): array
    {
        global $mtr;
        $html = new html_base();
        $vars = [msg_id::VAR_NAME => $html->esc((string)($url_array[url_var::NAME . $field] ?? ''))];
        return [$html->esc($mtr->txt(msg_id::CALCULATOR_ADDED_SAVED)), $vars];
    }

    /**
     * the confirmation of an instance of the database whose numbers of the page the save has excluded
     *
     * @param array $url_array the submitted calculator form with the label of each removed instance
     * @param string $field the phrase id of the removed instance
     * @return array the escaped translated message and its html vars e.g. for "second child removed"
     */
    function calculator_removed_text(array $url_array, string $field): array
    {
        global $mtr;
        $html = new html_base();
        $vars = [msg_id::VAR_NAME => $html->esc((string)($url_array[url_var::NAME . $field] ?? ''))];
        return [$html->esc($mtr->txt(msg_id::CALCULATOR_REMOVED_SAVED)), $vars];
    }

    /**
     * the numbers of the page of the instances of the database that the remove button has taken from the page, which
     * the save excludes, so that they are no instances of the page any more: each sends the group ids of its numbers
     * as a comma list behind the phrase id of the instance (see calculator_json.js removedHint)
     *
     * @param array $url_array the submitted calculator form
     * @param user_message_ui $msg_ui to report an instance that has been sent without a group id
     * @return array per field key, which is the phrase id of the instance, the values to exclude with only their group id
     */
    function calculator_excluded_values(array $url_array, user_message_ui $msg_ui): array
    {
        $result = [];
        foreach ($this->calculator_field_vars($url_array, url_var::GROUP_EXCLUDE) as $field => $id_txt) {
            $grp_ids = array_map('trim', explode(',', (string)$id_txt));
            if (in_array('', $grp_ids, true)) {
                log_err_msg_ui('the removed calculator instance ' . $field . ' has been sent without the group id of a number', $msg_ui);
            } else {
                foreach ($grp_ids as $grp_id) {
                    $val = new value_ui();
                    $val->set_id(is_numeric($grp_id) ? (int)$grp_id : $grp_id);
                    $result[$field][] = $val;
                }
            }
        }
        return $result;
    }

    /**
     * @param array $url_array the submitted calculator form
     * @return array the entered numbers of the number fields, so that the page shows them again
     */
    private function calculator_numbers(array $url_array): array
    {
        $shown_key = url_var::PRE . url_var::NUMERIC_VALUE;
        $result = [];
        foreach (array_keys($url_array) as $key) {
            $num_key = url_var::NUMERIC_VALUE . substr((string)$key, strlen($shown_key));
            if (str_starts_with((string)$key, $shown_key) and array_key_exists($num_key, $url_array)) {
                $result[$num_key] = $url_array[$num_key];
            }
        }
        return $result;
    }

    /**
     * @param array $url_array the url of the write
     * @param string $crud the write e.g. url_var::CRUD_UPDATE
     * @return bool true if a setting of the settings page is saved, which is changed in place on that page,
     *              or added if it is a text without a database value
     */
    private function is_setting_save(array $url_array, string $crud): bool
    {
        $back_code_id = url_var::view_code_id($url_array[url_var::BACK . url_var::MASK] ?? 0);
        $is_write = in_array($crud, [url_var::CRUD_UPDATE, url_var::CRUD_CREATE]);
        return ($is_write and $back_code_id === views::SYSTEM_CONFIG);
    }

    /**
     * change the priority of a batch job or cancel it and show the job list again;
     * the backend checks that the requesting user may do the change
     *
     * @param array $url_array the url of the job button with the job id and the job action
     * @param user_message_ui $msg_ui with the requesting user to collect the result of the change
     * @param bool $do_it false to simulate the change e.g. in a workflow snapshot test
     * @return array the url of the job list that has shown the button
     */
    private function action_job(array $url_array, user_message_ui $msg_ui, bool $do_it): array
    {
        $job = new job_ui();
        $job->set_id((int)($url_array[url_var::JOB] ?? 0));
        if ($do_it) {
            $job->change($url_array[url_var::ACTION], $msg_ui);
        }
        return [url_var::MASK => $url_array[url_var::MASK]];
    }

    /**
     * remove all cached data, i.e. the cached pages and api answers and the cached types and
     * configurations of all users, which the next requests create again; only for an admin, because
     * it slows down the next requests of every user, and then show the settings page again
     *
     * @param user_message_ui $msg_ui with the requesting user to get the result of the clear
     * @param bool $do_it false to simulate the clear e.g. in a unit test
     * @return array the url of the settings page
     */
    private function action_clear_cache(user_message_ui $msg_ui, bool $do_it): array
    {
        global $mtr;
        $usr = $msg_ui->usr;
        if ($usr == null or !$usr->is_admin()) {
            $msg_ui->add_id(msg_id::CONFIG_CACHE_CLEAR_ADMIN_ONLY);
        } elseif ($do_it) {
            // cached data is no user data, so the cache rows are removed as the system user
            $del_msg = new backend_user_message(user_backend::system());
            new db_cache_page()->del_all($del_msg);
            new db_cache(user_backend::system())->del_all($del_msg);
            config_numbers::del_file_cache($del_msg);
            if ($del_msg->is_ok()) {
                $msg_ui->add_info($mtr->txt(msg_id::CONFIG_CACHE_CLEARED));
            } else {
                $msg_ui->add_message_text($del_msg->get_message());
            }
        }
        return [url_var::MASK => html_base::view_for_url(views::SYSTEM_CONFIG)];
    }

    /**
     * write the import of the preview that the user has confirmed e.g. the values of wikidata for a phrase, and then
     * show the page of the phrase; if nothing is written, e.g. because wikidata has changed since the preview, the
     * user sees the preview again with the message why
     *
     * @param array $url_array the confirm url with the phrase or the wikidata id, the checksum and the back target
     * @param user_message_ui $msg_ui with the requesting user, who writes the import, and to tell the result
     * @param bool $do_it false to simulate the import e.g. in a unit test
     * @return array the url of the page of the phrase, of the admin import view or of the preview again
     */
    private function action_import(array $url_array, user_message_ui $msg_ui, bool $do_it): array
    {
        $done = true;
        if ($do_it) {
            $done = $this->import_confirmed($url_array, $msg_ui);
        }
        $back_mask = $url_array[url_var::BACK . url_var::MASK] ?? html_base::view_for_url(views::IMPORT_WIKIDATA);
        if ($done) {
            $result = [url_var::MASK => $back_mask];
            if (array_key_exists(url_var::BACK . url_var::ID, $url_array)) {
                $result[url_var::ID] = $url_array[url_var::BACK . url_var::ID];
            }
        } else {
            $result = $url_array;
            $result[url_var::MASK] = html_base::view_for_url(views::IMPORT_PREVIEW);
            unset($result[url_var::ACTION], $result[url_var::STEP], $result[url_var::IMPORT_CHECKSUM]);
            unset($result[url_var::POST_SUBMIT]);
        }
        return $result;
    }

    /**
     * write the import of a confirmed preview as the browsing user in this process, like db_object::update writes a
     * confirmed change, because the api write guard refuses a call of the frontend without the token of the session
     *
     * @param array $url_array the confirm url with the phrase or the wikidata id and the checksum
     * @param user_message_ui $msg_ui with the requesting user, who writes the import, and to tell the result
     * @return bool true if the import has been written
     */
    private function import_confirmed(array $url_array, user_message_ui $msg_ui): bool
    {
        $result = false;
        $json = new wikidata_import()->confirmed_import($url_array, $msg_ui);
        if ($json != []) {
            $map = new MapObject();
            $usr_db = $map->convertMsgToDb($msg_ui)->usr;
            $msg_db = new backend_user_message($usr_db); // a buffer of the backend import that is merged back into the message of the page
            $imp = new import();
            $imp->usr = $usr_db;
            if ($imp->put_permitted($msg_db)) {
                // the import writes its progress for the console, which is no part of the page
                ob_start();
                $imp->put_json(json_encode($json), $msg_db);
                ob_end_clean();
            } else {
                // without a message the refused import would be shown as done
                $msg_db->add(msg_id::REQUEST_NOT_PERMITTED, []);
            }
            $msg_ui->merge($map->convertMsgToUi($msg_db));
            if ($msg_db->is_ok()) {
                $msg_ui->add(msg_id::WIKIDATA_IMPORTED, [], true);
                $result = true;
            }
        }
        return $result;
    }

    /**
     * import the json file that the user has uploaded on the import view as the browsing user in this process, like
     * import_confirmed, and show the import result view with the number of imported objects per type; a refused
     * file shows the import view again with the message why
     *
     * @param array $upload the entry of the uploaded file as php gives it in $_FILES
     * @param bool $is_uploaded true if php has received the file with this request
     * @param user_message_ui $msg_ui with the requesting user, who imports, and to tell the result
     * @param bool $do_it false to simulate the import e.g. in a unit test
     * @return array the url of the import result view or of the import view after a refusal
     */
    private function action_import_upload(array $upload, bool $is_uploaded, user_message_ui $msg_ui, bool $do_it): array
    {
        $result = [url_var::MASK => html_base::view_for_url(views::IMPORT)];
        if ($do_it) {
            $map = new MapObject();
            $usr_db = $map->convertMsgToDb($msg_ui)->usr;
            $msg_db = new backend_user_message($usr_db); // a buffer of the backend import that is merged back into the message of the page
            $imp = new import();
            $imp->usr = $usr_db;
            $done = $imp->put_upload($upload, $is_uploaded, $msg_db);
            $msg_ui->merge($map->convertMsgToUi($msg_db));
            if ($done) {
                $msg_ui->add(msg_id::IMPORT_UPLOAD_DONE, [
                    msg_id::VAR_FILE_NAME => $imp->file_name,
                    msg_id::VAR_SUMMARY => $this->import_summary($imp->counts)
                ], true);
                $result = [url_var::MASK => html_base::view_for_url(views::IMPORT_RESULT)];
            }
        }
        return $result;
    }

    /**
     * @param array $counts the number of imported objects by the change table of their type e.g. [words => 2]
     * @return string the numbers with the name of each type in the user language e.g. "Words: 2, Triples: 1"
     */
    private function import_summary(array $counts): string
    {
        global $mtr;
        $parts = [];
        foreach ($counts as $table => $count) {
            $parts[] = $mtr->text_db_table($table) . ': ' . $count;
        }
        return implode(', ', $parts);
    }

    /**
     * true if the back target of a confirmed change is the page of the changed object itself, i.e. its
     * own view with its id before the write (none for an add), so the id of the write may replace it
     *
     * @param array $url_array the confirmed change url with the origin mask and the object id
     * @param array $back_url the back target of the url without the '9' prefix
     * @return bool true if the back target should show the written object
     */
    private function back_shows_object(array $url_array, array $back_url): bool
    {
        $back_view = $back_url[url_var::MASK] ?? views::START_CODE;
        $is_start = (url_var::view_code_id($back_view) === views::START_CODE);
        // a url without origin mask (e.g. of a workflow test) names the own view as back mask
        $own_view = $back_view;
        if (array_key_exists(url_var::ORIGIN_MASK, $url_array)) {
            $own_view = $this->base_view($url_array[url_var::ORIGIN_MASK]);
        }
        $back_id = (string)($back_url[url_var::ID] ?? 0);
        $url_id = (string)($url_array[url_var::ID] ?? 0);
        return (!$is_start and $back_view == $own_view and $back_id == $url_id);
    }

    /**
     * true if the back target of a confirmed add is another add form of the same object, e.g. the pure
     * value add view that has opened the detailed value add view with the more details link; returning
     * there would offer to add the just written object again, whereas the add form of another object
     * (e.g. a view add form that has opened a component add) still waits for its own add
     *
     * @param array $url_array the confirmed add url with the origin mask
     * @param int $view the mask of the request, which is the add mask if the url has no origin mask
     * @param array $back_url the back target of the url without the '9' prefix
     * @return bool true if the own view of the written object should be shown instead of the back target
     */
    private function back_is_add_of_same_object(array $url_array, int $view, array $back_url): bool
    {
        $back_view = $back_url[url_var::MASK] ?? 0;
        $is_add = in_array(url_var::view_code_id($back_view), views::ADD_MASKS_CODE_IDS, true);
        $add_view = $url_array[url_var::ORIGIN_MASK] ?? $view;
        $result = false;
        // the object of a view is only asked for an add mask, because the back target can be any user view
        if ($is_add and $this->own_view($url_array, $view) != 0) {
            $back_class = $this->view_id_to_dbo_ui($back_view)::class;
            $result = ($back_class == $this->view_id_to_dbo_ui($add_view)::class);
        }
        return $result;
    }

    /**
     * @param array $url_array the confirmed change url with the origin mask
     * @param int $view the mask of the request, which is the mask of the change if the url has no origin mask
     * @return int|string the view that shows the changed object (see base_view) or 0 if the mask has no such view
     */
    private function own_view(array $url_array, int $view): int|string
    {
        return $this->base_view($url_array[url_var::ORIGIN_MASK] ?? $view);
    }

    /**
     * write the link that the confirm page of a new object has shown with it, e.g. the formula link to
     * the word page that has opened the formula add view (see url_var::LINK); called after the object
     * write, because the link needs the id of the new object
     *
     * @param sandbox_ui|sandbox_named_ui|db_object_ui|combine_named_ui|type_object|sandbox_list_ui $dbo the just added object
     * @param array $url_array the confirmed url with the '7'-prefixed link vars
     * @param user_message_ui $msg_ui to report the result of the link write
     * @param data_object $dto the request cache with the names of the linked objects
     * @return void
     */
    private function add_link_of_new(
        sandbox_ui|sandbox_named_ui|db_object_ui|combine_named_ui|type_object|sandbox_list_ui $dbo,
        array                                                                                 $url_array,
        user_message_ui                                                                       $msg_ui,
        data_object                                                                           $dto
    ): void
    {
        if ($dbo instanceof formula_ui) {
            $lnk = $dbo->link_of_new($url_array, $msg_ui, $dto);
            // the formula is written already, so a failed link is reported and the page still moves on
            if ($lnk != null) {
                $msg_ui->merge($lnk->add_via_api($msg_ui));
            }
        }
    }

    /**
     * the previous page of a url built from its '9'-prefixed back targets, ready to be used directly as
     * the next page (e.g. the object's own view after a confirmed change); falls back to the start view
     * if the url carries no back target
     *
     * @param array $url_array the url with the '9'-prefixed back targets (e.g. 9m for the view, 9id for the id)
     * @return array the previous page as a standard url array e.g. [m => 90, id => 159]
     */
    function url_to_back_url(array $url_array): array
    {
        $back_url = html_base::url_par_from_back_part($url_array);
        if (empty($back_url)) {
            $back_url = self::start_view_url();
        }
        return $back_url;
    }

    /**
     * the url with the phrase id of the word or triple that the user has selected by its name in the
     * phrase selector of an editor, so that the editor shows that phrase next
     *
     * @param array $url_array the parsed url with the selected phrase name as url_var::PHRASE
     * @param string $view_code_id the requested view; only the views::PHRASE_SELECT_VIEWS switch the phrase
     * @param data_object $dto the request cache that is asked before the backend
     * @param user_message_ui $msg_ui to tell the user that no phrase has the selected name
     * @return array the url with the id of the selected phrase or the unchanged url
     */
    function url_with_selected_phrase(
        array           $url_array,
        string          $view_code_id,
        data_object     $dto,
        user_message_ui $msg_ui
    ): array
    {
        $phr_name = (string)($url_array[url_var::PHRASE] ?? '');
        if ($phr_name != '' and in_array($view_code_id, views::PHRASE_SELECT_VIEWS, true)) {
            $phr = $dto->phr_lst->load_or_get_by_name($phr_name, $msg_ui);
            // an unknown name keeps the phrase of the page, so the user sees the message and can correct it
            if ($phr != null) {
                $url_array[url_var::ID] = $phr->id();
                unset($url_array[url_var::PHRASE]);
            }
        }
        return $url_array;
    }

    /**
     * the confirm page of the description and the wikidata id that the backend takes from the
     * wikipedia page of a phrase, because the refresh icon of a wikipedia reference changes nothing
     * before the user has confirmed it (see phrase::wikipedia_confirm_url)
     *
     * @param array $url_array the parsed url in the standard format
     * @param user_message_ui $msg_ui with the requesting user and to tell why nothing is taken from wikipedia
     * @param bool $test_mode true to render without a backend call, so without reading wikipedia
     * @return array the url of the confirm page or of the edit view, unchanged if no wikipedia refresh is requested
     */
    function url_with_wikipedia_refresh(array $url_array, user_message_ui $msg_ui, bool $test_mode): array
    {
        $result = $url_array;
        if (($url_array[url_var::REFRESH] ?? '') == url_var::REFRESH_WIKIPEDIA and !$test_mode) {
            unset($result[url_var::REFRESH]);
            $view = $url_array[url_var::MASK] ?? 0;
            $dbo = $this->dbo_for_url($view, $url_array);
            if (html_base::change_blocked()) {
                $msg_ui->add_id(msg_id::CHANGE_LOGIN_REQUIRED);
            } elseif ($dbo instanceof word_ui or $dbo instanceof triple_ui) {
                $result = $dbo->phrase()->wikipedia_confirm_url($url_array, $msg_ui);
            } else {
                log_err_msg_ui('the wikipedia refresh of view ' . $view . ' that shows no phrase is ignored', $msg_ui);
            }
        }
        return $result;
    }

    /**
     * the add view of a new word filled with the description, the references and the 'is a' triples that
     * wikipedia and conceptnet suggest, because the add word button of a search writes nothing before the
     * user has adjusted and confirmed them (see word::suggestion_url)
     *
     * @param array $url_array the parsed url in the standard format
     * @param user_message_ui $msg_ui with the requesting user and to tell which suggestion is missing
     * @param bool $test_mode true to render without a backend call, so the add view gets only the name
     * @return array the url of the filled add view, unchanged if no suggestions are requested
     */
    function url_with_word_suggestions(array $url_array, user_message_ui $msg_ui, bool $test_mode): array
    {
        $result = $url_array;
        if (($url_array[url_var::REFRESH] ?? '') == url_var::REFRESH_SUGGEST) {
            unset($result[url_var::REFRESH]);
            if (html_base::change_blocked()) {
                $msg_ui->add_id(msg_id::CHANGE_LOGIN_REQUIRED);
            } elseif (!$test_mode) {
                $result = new word_ui()->suggestion_url($result, $msg_ui);
            }
        }
        return $result;
    }

    /**
     * the import preview of the values that wikidata would add to a phrase, because the refresh icon of a wikidata
     * reference writes nothing before the user has confirmed it (see system_page::import_preview)
     *
     * @param array $url_array the parsed url in the standard format
     * @param user_message_ui $msg_ui with the requesting user and to tell why nothing is imported from wikidata
     * @param bool $test_mode true to render without a backend call, so without reading wikidata
     * @return array the url of the import preview with the phrase, unchanged if no wikidata refresh is requested
     */
    function url_with_wikidata_refresh(array $url_array, user_message_ui $msg_ui, bool $test_mode): array
    {
        $result = $url_array;
        if (($url_array[url_var::REFRESH] ?? '') == url_var::REFRESH_WIKIDATA and !$test_mode) {
            unset($result[url_var::REFRESH]);
            $view = $url_array[url_var::MASK] ?? 0;
            $dbo = $this->dbo_for_url($view, $url_array);
            if (html_base::change_blocked()) {
                $msg_ui->add_id(msg_id::CHANGE_LOGIN_REQUIRED);
            } elseif ($dbo instanceof word_ui or $dbo instanceof triple_ui) {
                $phr = $dbo->phrase();
                // the preview shows no object of its own, so the phrase is named by its own url var and
                // the back mask and id lead to the page of the phrase after the confirm or the cancel
                unset($result[url_var::ID]);
                $result[url_var::MASK] = html_base::view_for_url(views::IMPORT_PREVIEW);
                $result[url_var::PHRASE] = $phr->id();
                $result[url_var::BACK . url_var::MASK] = $phr->view_id();
                $result[url_var::BACK . url_var::ID] = $phr->obj_id();
            } else {
                log_err_msg_ui('the wikidata refresh of view ' . $view . ' that shows no phrase is ignored', $msg_ui);
            }
        }
        return $result;
    }

    /**
     * // TODO Prio 1 review
     * the main frontend object to display or change for a view: normally the object of the requested
     * view, but for a confirm view (whose mask does not encode the object type) the object of the
     * '9'-prefixed back target view (the object's own default view), so the confirm view and its write
     * are object-type-aware (a word change writes a word, a triple change a triple)
     *
     * @param int|string $view_id the id or the code id of the requested view
     * @param array $url_array the url that may carry the '9'-prefixed back target
     * @param bool $for_action true if the confirm view triggers a write, which needs the mask of the change
     * @return sandbox_ui|sandbox_named_ui|db_object_ui|combine_named_ui|type_object|sandbox_list_ui the matching frontend object
     */
    private function dbo_for_url(int|string $view_id, array $url_array, bool $for_action = false): sandbox_ui|sandbox_named_ui|db_object_ui|combine_named_ui|type_object|sandbox_list_ui
    {
        $dbo = $this->view_id_to_dbo_ui($view_id);
        // a confirm view does not encode its own object type, so it takes the type from the origin mask
        // (the add, edit or del mask of the change) or, for a url without one, from the '9'-prefixed
        // back mask. without both view_id_to_dbo_ui has fallen back to a
        // word, which would let a confirmed change or delete target the wrong object, so log the
        // inconsistency instead of defaulting silently (see docs/llm/structure.md). only a confirm view
        // that triggers a write ($for_action) needs the mask; rendering one standalone (e.g. the
        // view catalog test) legitimately has none, so it is not logged
        $msk_code_id = url_var::view_code_id($view_id);
        if (in_array($msk_code_id, views::CONFIRM_MASKS_CODE_IDS, true)) {
            if (array_key_exists(url_var::ORIGIN_MASK, $url_array)) {
                $dbo = $this->view_id_to_dbo_ui($url_array[url_var::ORIGIN_MASK]);
            } elseif (array_key_exists(url_var::BACK . url_var::MASK, $url_array)) {
                $dbo = $this->view_id_to_dbo_ui($url_array[url_var::BACK . url_var::MASK]);
            } elseif ($for_action) {
                log_err('confirm view ' . $view_id . ' reached without a back mask, '
                    . 'so its object type is unknown and defaults to a word');
            }
        }
        // TODO Prio 2 review
        // stamp the prime object id from the url onto the dbo so it already knows which row it
        // represents (lists and type objects have no single id, so only db objects get it; the
        // value is left uncast so a string group key survives).
        // an add view creates a new object, so it must keep id 0: stamping the url id there would
        // make every sub-object selector (phrase, ref, from/to, ...) read the object id as a
        // pre-selected entry and drop the "please select ..." default option
        if ($dbo instanceof db_object_ui
            and array_key_exists(url_var::ID, $url_array)
            and !in_array($msk_code_id, views::ADD_MASKS_CODE_IDS, true)) {
            $dbo->set_id($url_array[url_var::ID]);
        }
        // a phrase view (e.g. the calculator) shows a word or a triple, and the frontend objects
        // of a view are typed (see system_form::title_phrase), so the phrase id of the url decides
        // the object: a negative phrase id is a triple, a positive one a word; a triple view
        // called with the phrase id e.g. by phrase::name_link gets the triple of the phrase id,
        // and a word view called with a negative phrase id e.g. the calculator editor of a triple
        // gets the triple too, because a word never has a negative id
        $url_id = $url_array[url_var::ID] ?? null;
        $is_triple_id = ($url_id !== null and (int)$url_id < 0);
        $is_phrase_dbo = ($dbo instanceof triple_ui or $dbo instanceof word_ui);
        if ($url_id !== null
            and ($dbo instanceof phrase_ui or ($is_phrase_dbo and $is_triple_id))) {
            $dbo = $this->phrase_id_to_dbo_ui((int)$url_id);
        }
        return $dbo;
    }

    /**
     * the typed page object of a phrase id: the triple of a negative phrase id or else the word
     *
     * @param int $phr_id the phrase id of the url, negative for a triple
     * @return word_ui|triple_ui the object with the id of the word or triple
     */
    private function phrase_id_to_dbo_ui(int $phr_id): word_ui|triple_ui
    {
        if ($phr_id < 0) {
            $dbo = new triple_ui();
        } else {
            $dbo = new word_ui();
        }
        $dbo->set_id(abs($phr_id));
        return $dbo;
    }

    /**
     * the view of a url with a phrase id and without a view: the default view of the phrase e.g.
     * the calculator of example PV installation, else the word or the triple view; a test render
     * makes no backend call, so it always shows the word or the triple view
     *
     * @param int $phr_id the phrase id of the url, negative for a triple
     * @param user_message_ui $msg to report a problem of the load and with the requesting user
     * @param bool $test_mode true to render without backend calls
     * @return int the database id of the view that shows the phrase
     */
    private function phrase_view_id(int $phr_id, user_message_ui $msg, bool $test_mode): int
    {
        $dbo = $this->phrase_id_to_dbo_ui($phr_id);
        if (!$test_mode) {
            $dbo->load_by_id(abs($phr_id), $msg, [], $msg->usr?->id() ?? 0);
        }
        $msk_id = $dbo->phrase()->own_view_id();
        if ($msk_id <= 0) {
            $msk_id = url_var::view_id($phr_id < 0 ? views::TRIPLE : views::WORD);
        }
        return $msk_id;
    }

    private function exe_process_step(
        sandbox_ui|sandbox_named_ui|db_object_ui $sbx,
        array                                    $url_array,
        user_message_ui                          $msg
    ): bool
    {

        return $msg->is_ok();
    }

    /*
     * log
     */

    /**
     * send a log message to the system log server
     *
     * @param string $msg the message that should be sent
     * @return string if something is strange the message that should be shown to the user
     */
    private
    function log_info(string $msg): string
    {
        // TODO Prio 2 actually sent the message to the server
        return 'Info message to backend: ' . $msg;
    }


    /*
     * api
     */

    /**
     * get an api json as a string from the backend
     *
     * @param string $class the name of the class
     * @param user_message_ui $msg_ui with the requesting user whose id is added to the url if logged in
     * @param array|string $ids
     * @param string $id_fld
     * @return string
     */
    function api_get(
        string          $class,
        user_message_ui $msg_ui,
        array|string    $ids = [],
        string          $id_fld = 'ids'
    ): string
    {
        $lib = new library();
        $class = $lib->class_to_name_pur($class);
        $url = new html_base()->url_api($lib->camelize_ex_1($class));
        if (is_array($ids)) {
            $data = array($id_fld => implode(",", $ids));
        } else {
            $data = array($id_fld => $ids);
        }
        $ctrl = new rest_call();
        return $ctrl->api_call(rest_ctrl::GET, $url, $ctrl->data_with_user($data, $msg_ui), $msg_ui);
    }

    /*
     * internal
     */

    /**
     * create the frontend object that is the base for the given view id
     * @param int|string $view_id the id or the code id of the predefined view
     * @return sandbox_ui|sandbox_named_ui|db_object_ui|combine_named_ui|type_object|sandbox_list_ui the matching main frontend object
     */
    private function view_id_to_dbo_ui(int|string $view_id): sandbox_ui|sandbox_named_ui|db_object_ui|combine_named_ui|type_object|sandbox_list_ui
    {
        // a view of a user has no code id, so it matches none of the lists and its type decides
        $msk_code_id = url_var::view_code_id($view_id);
        // select the main object to display
        if ($msk_code_id === views::START_CODE) {
            $dbo_ui = new word_ui();
        } elseif (in_array($msk_code_id, views::WORD_MASKS_CODE_IDS, true)) {
            $dbo_ui = new word_ui();
        } elseif (in_array($msk_code_id, views::VERB_MASKS_CODE_IDS, true)) {
            $dbo_ui = new verb_ui();
        } elseif (in_array($msk_code_id, views::TRIPLE_MASKS_CODE_IDS, true)) {
            $dbo_ui = new triple_ui();
        } elseif (in_array($msk_code_id, views::SOURCE_MASKS_CODE_IDS, true)) {
            $dbo_ui = new source_ui();
        } elseif (in_array($msk_code_id, views::REF_MASKS_CODE_IDS, true)) {
            $dbo_ui = new ref_ui();
        } elseif (in_array($msk_code_id, views::VALUE_MASKS_CODE_IDS, true)) {
            $dbo_ui = new value_ui();
        } elseif (in_array($msk_code_id, views::GROUP_MASKS_CODE_IDS, true)) {
            $dbo_ui = new group_ui();
        } elseif (in_array($msk_code_id, views::FORMULA_MASKS_CODE_IDS, true)) {
            $dbo_ui = new formula_ui();
        } elseif (in_array($msk_code_id, views::RESULT_MASKS_CODE_IDS, true)) {
            $dbo_ui = new result_ui();
        } elseif (in_array($msk_code_id, views::VIEW_MASKS_CODE_IDS, true)) {
            $dbo_ui = new view_ui();
        } elseif (in_array($msk_code_id, views::COMPONENT_MASKS_CODE_IDS, true)) {
            $dbo_ui = new component_ui();
        } elseif (in_array($msk_code_id, views::VIEW_RELATION_MASKS_CODE_IDS, true)) {
            $dbo_ui = new view_relation_ui();
        } elseif (in_array($msk_code_id, views::VIEW_LINK_MASKS_CODE_IDS, true)) {
            $dbo_ui = new term_view_ui();
        } elseif (in_array($msk_code_id, views::COMPONENT_LINK_MASKS_CODE_IDS, true)) {
            $dbo_ui = new component_link_ui();
        } elseif (in_array($msk_code_id, views::FORMULA_LINK_MASKS_CODE_IDS, true)) {
            $dbo_ui = new formula_link_ui();
        } elseif (in_array($msk_code_id, views::USER_MASKS_CODE_IDS, true)) {
            $dbo_ui = new user_ui();
        } elseif (in_array($msk_code_id, views::CHANGE_LOG_VIEW_CODE_IDS, true)) {
            $dbo_ui = new user_ui();
        } elseif (in_array($msk_code_id, views::LANGUAGE_MASKS_CODE_IDS, true)) {
            $dbo_ui = new language_ui(0, null);
        } elseif (in_array($msk_code_id, views::CONFIRM_MASKS_CODE_IDS, true)) {
            $dbo_ui = new word_ui();
        } elseif (in_array($msk_code_id, views::PHRASE_MASKS_CODE_IDS, true)) {
            $dbo_ui = new phrase_ui();
        } elseif (in_array($msk_code_id, views::CHANGEABLE_PHRASE_VIEW_CODE_IDS, true)) {
            $dbo_ui = new phrase_ui();
        } elseif (in_array($msk_code_id, views::CONTEXT_VIEW_CODE_IDS, true)) {
            $dbo_ui = new phrase_list_ui();
        } elseif (in_array($msk_code_id, views::JOB_MASKS_CODE_IDS, true)) {
            $dbo_ui = new job_ui();
        } elseif (in_array($msk_code_id, views::SYSTEM_LOG_VIEW_CODE_IDS, true)) {
            $dbo_ui = new sys_log_ui();
        } elseif ($msk_code_id === views::ABOUT
            or $msk_code_id === views::SETUP) {
            $dbo_ui = new db_object_ui();
        } elseif (in_array($msk_code_id, views::USER_LOGIN_MASK_CODE_IDS, true)) {
            $dbo_ui = new user_ui();
        } elseif (in_array($msk_code_id, views::ADMIN_MASK_CODE_IDS, true)) {
            $dbo_ui = new user_ui();
        } elseif ($msk_code_id === views::ERROR_LOG
            or $msk_code_id === views::ERROR_UPDATE) {
            $dbo_ui = new db_object_ui();
        } elseif ($msk_code_id === views::WORD_FIND
            or $msk_code_id === views::SEARCH_FULL) {
            $dbo_ui = new word_ui();
        } elseif ($msk_code_id === views::SANDBOX
            or $msk_code_id === views::UNDO) {
            $dbo_ui = new db_object_ui();
        } else {
            $dbo_ui = $this->dbo_ui_by_view_type($view_id);
        }
        return $dbo_ui;
    }

    /**
     * what the page knows for the edit menu of the navbar: the columns and the form of its value
     * tables, the editor of the view and the views suggested for the shown object e.g. its own and
     * assigned views and the default views of its type; the start page e.g. shows no such object
     *
     * @param object|null $dbo the object shown on the page e.g. the word Pi
     * @param view_ui $msk_ui the view of the page e.g. the start page with its value table
     * @param array $url_array the url parameters of the page, which the column and form entries keep
     * @param data_object $dto the data of the page, which collects the column names of its value tables
     * @param user_message_ui $msg_ui to report a view or a component type that cannot be found
     * @return view_menu the parts of the edit menu, empty if the type cache is not loaded
     */
    private function edit_menu(
        ?object         $dbo,
        view_ui         $msk_ui,
        array           $url_array,
        data_object     $dto,
        user_message_ui $msg_ui
    ): view_menu
    {
        $mnu = new view_menu();
        // the type cache is kept by the frontend and not by the data of the page
        $typ_lst = $this->dto?->typ_lst_cache;
        if ($typ_lst != null) {
            if ($msk_ui->shows_value_table($typ_lst, $msg_ui)) {
                $val_lst_ui = new value_list_ui();
                $mnu->page_items = $val_lst_ui->columns_menu_items($url_array, $dto->tier_names, $dto->table_own_columns);
                $mnu->export_items = $val_lst_ui->export_menu_items($url_array);
            }
            // the editor of the view as defined by a view relation e.g. the table editor
            if ($msk_ui->editor_id != null) {
                $msk_edt = $typ_lst->get_view_by_id($msk_ui->editor_id);
                $mnu->edt_id = $msk_edt?->id() ?? 0;
                $mnu->edt_name = $msk_edt?->name() ?? '';
            }
            if ($dbo instanceof sandbox_ui) {
                $menu_lst = $dbo->menu_views_ui($typ_lst, $msg_ui);
                $can_edit = $msg_ui->can_open_mask($dbo::VIEW_EDIT);
                $mnu->view_items = $dbo->menu_view_items_ui($menu_lst, $msk_ui->id(), $can_edit);
                $mnu->more_names = $dbo->menu_more_names_ui($typ_lst, $menu_lst);
                // e.g. a new word has no name yet
                $mnu->obj_name = $dbo->name() ?? '';
            }
        }
        return $mnu;
    }

    /**
     * @param int $view_id the id of the requested view
     * @param int|string|null $id the id of the url, which names a phrase if the view shows a phrase
     * @return bool true if the view shows a phrase, e.g. the table or the calculator, but the url names none;
     *              false also for an id that is not in the database, because the load of the phrase reports it
     */
    private function is_phrase_missing(int $view_id, int|string|null $id): bool
    {
        $lst = $this->dto?->typ_lst_cache;
        $typ_id = $lst?->get_view_by_id($view_id)?->type_id(new user_message_ui()); // not reported: only reads the type
        return ($typ_id != null
            and $typ_id == $lst->msk_typ?->id(view_types::PHRASE)
            and in_array($id, [null, '', 0, '0'], true));
    }

    /**
     * the page object of a view that no system view id list names, e.g. a view defined by a
     * data file such as the use case view of "PV in Switzerland": the type of the view says
     * which object the page shows, so a view typed "triple" gets a triple, a view typed
     * "word" a word and a view typed "phrase" the word or triple of the url; any other type
     * falls back to a word and is reported, because the page would show the wrong object
     *
     * @param int $view_id the id of the view to show
     * @return word_ui|triple_ui|phrase_ui the object the view shows
     */
    private function dbo_ui_by_view_type(int $view_id): word_ui|triple_ui|phrase_ui
    {
        $msk = $this->dto?->typ_lst_cache?->get_view_by_id($view_id);
        $typ_id = $msk?->type_id(new user_message_ui());
        if ($typ_id == $this->dto?->typ_lst_cache?->msk_typ?->id(view_types::PHRASE)) {
            $dbo_ui = new phrase_ui();
        } elseif ($typ_id == $this->dto?->typ_lst_cache?->msk_typ?->id(view_types::TRIPLE)) {
            $dbo_ui = new triple_ui();
        } elseif ($typ_id == $this->dto?->typ_lst_cache?->msk_typ?->id(view_types::WORD)) {
            $dbo_ui = new word_ui();
        } else {
            log_err('ui object missing for view id ' . $view_id);
            $dbo_ui = new word_ui();
        }
        return $dbo_ui;
    }

}
