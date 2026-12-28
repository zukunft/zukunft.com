<?php

/*

    web/html/rest_call.php - functions used by the frontend to call the backend api of zukunft.com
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

    Copyright (c) 1995-2022 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\web\html;

use CurlHandle;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\main\php\api\controller;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_data;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\result\result_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\view\view;

//include_once html_paths::API_OBJECT . 'controller.php';
include_once html_paths::SHARED_CONST . 'rest_ctrl.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_HELPER . 'Translator.php';
include_once html_paths::SHARED . 'group_id_url.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED . 'library.php';
include_once html_paths::SHARED_TYPES . 'system_time_type.php';
include_once html_paths::USER . 'user_message.php';
// only the class names of the api routes are used (LOADING_STEPS), so these lists are not included, because
// they include rest_call themselves and config, which extends value_list, would be loaded before value_list
//include_once html_paths::FORMULA . 'formula_list.php';
//include_once html_paths::HELPER . 'config.php';
//include_once html_paths::HELPER . 'data_object.php';
//include_once html_paths::PHRASE . 'phrase_data.php';
//include_once html_paths::PHRASE . 'phrase_list.php';
//include_once html_paths::RESULT . 'result_list.php';
//include_once html_paths::TYPES . 'type_lists.php';
//include_once html_paths::VALUE . 'value_list.php';
//include_once html_paths::VIEW . 'view.php';

class rest_call
{

    // the start of a slow answer that names the seconds of its backend steps (see controller::json_with_time)
    const string TIME_START = '{"' . json_fields::API_TIME . '":{';
    // the start of an answer that names the internal errors of its creation (see controller::json_with_internal_errors)
    const string INTERNAL_ERRORS_START = '{"' . json_fields::INTERNAL_ERRORS . '":[';
    // the start of a status line of a slow call before its answer (see api_status)
    const string STATUS_START = '{"' . json_fields::API_STATUS . '":';
    // between the step of the frontend and the step that a status line of the backend names
    const string API_STEP_SEP = ': ';
    // the parts of a url that name its server, so that the pod secret is sent only to the server of this pod
    const array URL_SERVER_PARTS = [PHP_URL_SCHEME, PHP_URL_HOST, PHP_URL_PORT];

    // the step shown below the loading text of a slow page per frontend class of the api call;
    // only the class name is used to get its api route, so the classes are not included here
    // any other api call shows msg_id::PAGE_LOADING_STEP_DATA
    const array LOADING_STEPS = [
        value_list::class => msg_id::PAGE_LOADING_STEP_VALUES,
        result_list::class => msg_id::PAGE_LOADING_STEP_RESULTS,
        phrase_list::class => msg_id::PAGE_LOADING_STEP_PHRASES,
        phrase_data::class => msg_id::PAGE_LOADING_STEP_PHRASE_DATA,
        view::class => msg_id::PAGE_LOADING_STEP_VIEW,
        formula_list::class => msg_id::PAGE_LOADING_STEP_FORMULAS,
        type_lists::class => msg_id::PAGE_LOADING_STEP_TYPES,
        config::class => msg_id::PAGE_LOADING_STEP_CONFIG,
    ];

    // per step of the api the step that names the loaded object, e.g. "Loading the values of initial effort";
    // any other step with a name shows msg_id::PAGE_LOADING_STEP_DATA_OF
    const array LOADING_STEPS_OF = [
        msg_id::PAGE_LOADING_STEP_VALUES->value => msg_id::PAGE_LOADING_STEP_VALUES_OF,
        msg_id::PAGE_LOADING_STEP_RESULTS->value => msg_id::PAGE_LOADING_STEP_RESULTS_OF,
        msg_id::PAGE_LOADING_STEP_FORMULAS->value => msg_id::PAGE_LOADING_STEP_FORMULAS_OF,
        msg_id::PAGE_LOADING_STEP_PHRASES->value => msg_id::PAGE_LOADING_STEP_PHRASES_OF,
    ];

    // the session cookie file used for all api calls of this process:
    // set by the test bootstrap after the admin login (test_base::api_login) so that the
    // api calls of a test run are permitted like the calls of a logged in user,
    // because a pod can block the changes of a user without login;
    // empty if the api calls are done without a session e.g. by the productive frontend
    private static string $session_cookie_file = '';

    // the anti csrf token of the session of the cookie file above, sent as a http header
    // with every api call so that the api write calls pass the csrf check of the backend
    // (see server_guard::csrf_token_valid); empty if no session is used
    private static string $session_token = '';

    /**
     * use the session of the given cookie file for all following api calls of this process
     * @param string $file the path of the session cookie file of a logged in user
     * @return void
     */
    static function set_session_cookie_file(string $file): void
    {
        self::$session_cookie_file = $file;
    }

    /**
     * send the given anti csrf token with all following api calls of this process
     * @param string $token the anti csrf token of the session of the logged in user
     * @return void
     */
    static function set_session_token(string $token): void
    {
        self::$session_token = $token;
    }

    /**
     * create the class name as used for the api
     * @param string $class the class name that should be used
     * @return string the api url
     */
    function class_to_api_name(string $class): string
    {
        $lib = new library();
        return $lib->class_to_api_route($class);
    }

    /**
     * create and execute an api call for a database object
     * by id
     * @param string $class the frontend class name that should be loaded
     * @param int|string $id|string the id of the database object that should be loaded
     * @param user_message $msg with the requesting user whose id is added to the url if logged in
     * @param array $data additional data that should be included in the get request
     * @return array with the body json message from the backend
     */
    function api_call_id(string $class, int|string $id, user_message $msg, array $data = []): array
    {
        return $this->api_get($class, $this->id_data($id, $data), $msg);
    }

    /**
     * add the id to the api call parameters; a group id is named in its short form like in a page
     * url (see shared/group_id_url.php), which the api of value, result and group converts back
     *
     * @param int|string $id the database id of the object to load
     * @param array $data the other parameters of the api call
     * @return array the parameters with the id
     */
    function id_data(int|string $id, array $data = []): array
    {
        $data[url_var::ID] = group_id_url::to_url($id);
        return $data;
    }

    /**
     * create and execute an api call for a database object
     * by id
     * @param string $class the frontend class name that should be loaded
     * @param string $name the name of the database object that should be loaded
     * @param user_message $msg with the requesting user whose id is added to the url if logged in
     * @param array $data additional data of the get request e.g. the request for the suggestions of a new word
     * @return array with the body json message from the backend
     */
    function api_call_name(string $class, string $name, user_message $msg, array $data = []): array
    {
        $data[url_var::NAME] = $name;
        return $this->api_get($class, $data, $msg);
    }

    /**
     * create and execute an api get call to get a json message of a database object
     * by id
     * @param string $class the frontend class name that should be loaded
     * @param array $data with the parameter for the get call
     * @param user_message $msg with the requesting user whose id is added to the url if logged in
     * @param string $step_name the name of the loaded object shown below the loading text of a slow page; empty for the step of the api
     * @return array with the body json message from the backend
     */
    function api_get(string $class, array $data, user_message $msg, string $step_name = ''): array
    {
        return $this->api_curl_call($class, $this->data_with_user($data, $msg), rest_ctrl::GET, $msg, $step_name);
    }

    /**
     * add the id of the requesting user to the url vars of an api get call, so that the backend
     * returns the sandbox of this user (see user::data_user); unlike the page url (id_for_url) also a
     * user of the standard data is named, because the backend sees the call of the own pod without
     * the session and would otherwise answer for the ip user of the pod
     * @param array $data the url vars of the api get call
     * @param user_message $msg with the requesting user
     * @return array the url vars with the user id; unchanged if the requesting user has no id
     *               or if the caller has already named a data user e.g. an admin viewing another user
     */
    function data_with_user(array $data, user_message $msg): array
    {
        $usr_id = $msg->usr?->id() ?? 0;
        if ($usr_id > 0) {
            $data[url_var::USER] ??= $usr_id;
        }
        return $data;
    }

    /**
     * add the language of the page url to the url of an api call of any method, so that the backend answers in
     * this language (see user_message::set_language_by_code_id); in the url, because a put sends its data as json body
     * a regional variant e.g. Swiss German asks for the texts of its base language, which the api mapper writes as
     * the variant (Translator::variant_text), because the database has no texts of the variant yet
     * @param string $url the url of the api call with the url vars of a get or delete call
     * @param user_message $msg with the language of the page url
     * @return string the url with the language; unchanged if the page url names no language
     */
    function url_with_language(string $url, user_message $msg): string
    {
        $result = $url;
        if ($msg->lan != null) {
            $sep = url_var::PAR;
            if (str_contains($url, url_var::PAR)) {
                $sep = url_var::ADD;
            }
            $api_lan = Translator::base_language($msg->lan);
            $result .= $sep . http_build_query([rest_ctrl::LANGUAGE => $api_lan]);
        }
        return $result;
    }

    /**
     * create and execute an api post call add an object to the database based on the given json
     *
     * @param string $class the frontend class name that should be loaded
     * @param array $data with the parameter for the post call e.g. the json array for a new word
     * @param user_message $msg to show the user the internal errors of the backend
     * @return array with the body json message from the backend
     */
    function api_post(string $class, array $data, user_message $msg): array
    {
        return $this->api_curl_call($class, $data, rest_ctrl::POST, $msg);
    }

    /**
     * create and execute an api put call update an object to the database based on the given json
     *
     * @param string $class the frontend class name that should be loaded
     * @param array $data with the parameter for the post call e.g. the json array for a new word
     * @param user_message $msg to show the user the internal errors of the backend
     * @return array with the body json message from the backend
     */
    function api_put(string $class, array $data, user_message $msg): array
    {
        return $this->api_curl_call($class, $data, rest_ctrl::PUT, $msg);
    }

    /**
     * create and execute an api delete call to exclude an object from the database selected by the given json with the id
     *
     * @param string $class the frontend class name that should be loaded
     * @param array $data with the parameter for the post call e.g. the json array for a new word
     * @param user_message $msg to show the user the internal errors of the backend
     * @return array with the body json message from the backend
     */
    function api_del(string $class, array $data, user_message $msg): array
    {
        return $this->api_curl_call($class, $data, rest_ctrl::DELETE, $msg);
    }

    /**
     * create and execute an api get, post, put or delete call for a database object
     *
     * @param string $class the frontend class name that should be loaded
     * @param array $data with the parameter for the post call e.g. the json array for a new word
     * @param user_message $msg to show the user the internal errors of the backend
     * @param string $step_name the name of the loaded object shown below the loading text of a slow page; empty for the step of the api
     * @return array with the body json message from the backend
     */
    function api_curl_call(string $class, array $data, string $method, user_message $msg, string $step_name = ''): array
    {
        $html = new html_base();
        $ctrl = new controller();
        $api_name = $this->class_to_api_name($class);
        $url = $html->url_api($api_name, []);
        $json_str = $this->api_call($method, $url, $data, $msg, [], $step_name);
        $json_msg = self::json_of_answer($json_str, $api_name, $msg);
        return $ctrl->check_api_msg($json_msg);
    }

    /**
     * @param string $answer the answer of the backend without its status lines and its time
     * @param string $api_name the name of the api e.g. valueList, which the message to the user names
     * @param user_message $msg to which a warning is added if an answer that is not empty is no json object or list
     * @return array|null the answer as an array or null if it is empty or cannot be read
     */
    static function json_of_answer(string $answer, string $api_name, user_message $msg): ?array
    {
        $result = json_decode($answer, true);
        if (!is_array($result)) {
            $result = null;
            // e.g. a status line behind the answer, which would else drop the data of the page silently;
            // a warning, because the data missing on the page must not stop e.g. the save of the same request
            if ($answer != '') {
                $msg->add_with_severity(msg_id::API_ANSWER_UNREADABLE, [
                    msg_id::VAR_REQUEST => $api_name,
                    msg_id::VAR_ERROR_TEXT => json_last_error_msg()
                ], msg_id::WARNING);
            }
        }
        return $result;
    }

    /**
     * the api message that fills a frontend object, so that a message that cannot be read is reported instead of
     * ending in a php fatal of the mapper; unlike the answer of a call the message of an object is never empty
     *
     * @param string $api_json the api json message as a string
     * @param string $class the frontend class that the message should fill, which the message to the user names
     * @param user_message $msg to report an empty message or a message that is no json object or list
     * @return array|null the message as an array or null if it is empty or cannot be read, so nothing can be mapped
     */
    static function json_of_message(string $api_json, string $class, user_message $msg): ?array
    {
        $api_name = new library()->class_to_api_route($class);
        if ($api_json == '') {
            $msg->add(msg_id::API_MESSAGE_EMPTY, [msg_id::VAR_REQUEST => $api_name]);
        }
        return self::json_of_answer($api_json, $api_name, $msg);
    }

    /**
     * show the step of the api call below the loading text of a slow page with the seconds since
     * the request start, so that the user sees what the page is waiting for; a step that is the same
     * as the step before is not sent again, because only the last step is shown anyway
     *
     * @param string $url the url of the api call e.g. ".../api/valueList/"
     * @param string $step_name the name of the object that the call loads e.g. the phrase of a calculator page; empty for the step of the api
     * @return void
     */
    private static function send_loading_step(string $url, string $step_name, string $api_step = ''): void
    {
        global $mtr;
        $text = self::loading_step_text($url, $step_name, $mtr);
        // a status line of the backend is shown also if its step is the same, because its seconds have changed
        if ($api_step == '') {
            self::send_loading_text($text);
        } else {
            self::send_loading_text($text . self::API_STEP_SEP . $api_step, true);
        }
    }

    /**
     * @param string $body the answer received so far, which starts with the status lines of a slow call if the
     *                     call has asked for them (see api_status)
     * @return array the steps of the complete status lines at the start, e.g. ["db_read"], and the rest of the
     *               answer, which is the answer itself once it is complete
     */
    static function status_split(string $body): array
    {
        $steps = [];
        while (str_starts_with($body, self::STATUS_START) and str_contains($body, "\n")) {
            [$line, $body] = explode("\n", $body, 2);
            $status = json_decode($line, true)[json_fields::API_STATUS] ?? [];
            $steps[] = (string)($status[json_fields::API_STATUS_STEP] ?? '');
        }
        return [$steps, $body];
    }

    /**
     * show the given step below the loading text of a slow page with the seconds since the request start,
     * e.g. each step of the suggestions for a new word (see web/word/word::suggestion_url); nothing is sent
     * before the start of the page (see frontend::send_loading_start) e.g. in a test run
     *
     * @param string $step the translated step e.g. "get data from wikipedia 'https://en.wikipedia.org/wiki/Hamburg'"
     * @param bool $repeat true to show the step also if it is the same as before e.g. for each status line of a
     *                     slow api call, so that the seconds show that the call is still running
     * @return void
     */
    static function send_loading_text(string $step, bool $repeat = false): void
    {
        global $ui_sys;
        global $mtr;
        if ($ui_sys == null or $ui_sys->loading_since <= 0) {
            return;
        }
        if ($repeat or $step != $ui_sys->loading_step) {
            $ui_sys->loading_step = $step;
            $ui_sys->loading_last = microtime(true);
            $sec = (int)round(microtime(true) - $ui_sys->loading_since);
            echo new html_base()->loading_step($step . ' (' . $sec . ' ' . $mtr->txt(msg_id::PAGE_LOADING_SECONDS) . ')');
            flush();
        }
    }

    /**
     * show the step of the html creation after the api calls below the loading text e.g. the numbers of a
     * calculator, at most once per response time target (data_object::build_step_due), so that a page whose
     * creation takes long does not show the last api step until it is complete
     *
     * @param string $step the translated step (ui_list::step_text) or the component type for an admin; empty for none
     * @return void
     */
    static function send_build_step(string $step): void
    {
        global $ui_sys;
        global $mtr;
        if ($ui_sys != null and $ui_sys->build_step_due(microtime(true))) {
            // repeated, because the same step e.g. of the next text component has other seconds
            self::send_loading_text(self::build_step_text($step, $mtr), true);
        }
    }

    /**
     * @param string $step the translated step (ui_list::step_text) or the component type for an admin; empty for none
     * @param object $mtr the translator of the frontend
     * @return string the step shown below the loading text e.g. "Building the page: numbers of the calculator"
     */
    static function build_step_text(string $step, object $mtr): string
    {
        $result = $mtr->txt(msg_id::PAGE_LOADING_STEP_BUILD);
        if ($step != '') {
            $result .= self::API_STEP_SEP . $step;
        }
        return $result;
    }

    /**
     * @param string $url the url of the api call e.g. ".../api/phraseData/"
     * @param string $step_name the name of the object that the call loads e.g. "Portfolio Split Calculator"; empty for the step of the api
     * @param object $mtr the translator of the frontend
     * @return string the step shown below the loading text e.g. "Loading the data of Portfolio Split Calculator"
     */
    static function loading_step_text(string $url, string $step_name, object $mtr): string
    {
        $step_id = self::loading_step_of($url);
        $result = $mtr->txt($step_id);
        if ($step_name != '') {
            $named_id = self::LOADING_STEPS_OF[$step_id->value] ?? msg_id::PAGE_LOADING_STEP_DATA_OF;
            $step_var = [$named_id, [msg_id::VAR_NAME => $step_name]];
            $result = new library()->msg_var_text([$step_var], $mtr);
        }
        return $result;
    }

    /**
     * @param string $url the url of the api call e.g. ".../api/valueList/"
     * @return msg_id the step that the api call does for the loading text
     */
    static function loading_step_of(string $url): msg_id
    {
        $lib = new library();
        // the route ends with the slash of the api folder or with the url vars of a get call
        $route = preg_split('/[\/?]/', library::str_right_of_or_all($url, rest_ctrl::PATH), 2)[0];
        foreach (self::LOADING_STEPS as $class => $step) {
            if ($lib->class_to_api_route($class) == $route) {
                return $step;
            }
        }
        return msg_id::PAGE_LOADING_STEP_DATA;
    }

    /**
     * @param string $line one http header line of an api answer e.g. "X-Zukunft-Cache: hit"
     * @return string api::CACHE_HIT or api::CACHE_MISS if the line is the cache header, else an empty string
     */
    static function cache_state_of(string $line): string
    {
        $result = '';
        $parts = explode(':', $line, 2);
        // a header name is case-insensitive, e.g. http/2 sends it in lower case
        if (count($parts) == 2 and strcasecmp(trim($parts[0]), api::CACHE_HEADER) == 0) {
            $result = trim($parts[1]);
        }
        return $result;
    }

    /**
     * @param string $json the json answer of the backend
     * @return array the seconds per backend step that a slow answer names (see controller::json_with_time), else an empty array
     */
    static function time_steps_of(string $json): array
    {
        $result = [];
        $end = self::time_end($json);
        if ($end > 0) {
            $start = strlen(self::TIME_START) - 1;
            $result = json_decode(substr($json, $start, $end - $start + 1), true) ?? [];
        }
        return $result;
    }

    /**
     * the parts of the wait for an api answer that the frontend measures itself, so that the
     * rest of the wait is only the backend work that no answer has named
     *
     * @param float $connect the seconds until the connection to the backend has been open
     * @param float $first_byte the seconds until the first byte of the answer has been received
     * @param float $total the seconds until the whole answer has been received
     * @return array the seconds of the connect and of the transfer after the first byte, without a part that has taken no time
     */
    static function transfer_steps(float $connect, float $first_byte, float $total): array
    {
        $steps = [
            system_time_type::API_CONNECT => $connect,
            system_time_type::API_TRANSFER => $total - $first_byte,
        ];
        return array_filter($steps, fn($seconds) => $seconds > 0);
    }

    /**
     * @param float $wait the seconds that the frontend has waited for the api call
     * @param float $total the seconds of the call that curl has counted
     * @return array the seconds of the wait that curl has not counted e.g. the session cookie file, empty if none
     */
    static function curl_step(float $wait, float $total): array
    {
        $steps = [system_time_type::API_CURL => $wait - $total];
        return array_filter($steps, fn($seconds) => $seconds > 0);
    }

    /**
     * the server time of an answer split into the backend steps that a slow answer names and the
     * part that they do not cover, or named by the kind of answer if it names no steps
     *
     * @param string $json the json answer of the backend, empty if the call has failed
     * @param float $server the seconds from the open connection until the first byte of the answer
     * @return array the seconds per step of the server time
     */
    static function server_steps(string $json, float $server): array
    {
        $result = self::time_steps_of($json);
        if ($result == []) {
            $result = [self::answer_kind($json) => $server];
        } else {
            $not_measured = $server - array_sum($result);
            if ($not_measured > 0) {
                $result[system_time_type::API_NOT_MEASURED] = $not_measured;
            }
        }
        return $result;
    }

    /**
     * @param string $json a json answer of the backend that names no steps
     * @return string the step name of the kind of answer: an object names its steps if it has been slow
     *                (see controller::json_with_time), so without them it has been fast; a json list has no
     *                field for the steps, so it can have been fast or slow
     */
    private static function answer_kind(string $json): string
    {
        $result = system_time_type::API_NO_JSON;
        if (str_starts_with($json, '{')) {
            $result = system_time_type::API_FAST;
        } elseif (str_starts_with($json, '[')) {
            $result = system_time_type::API_LIST;
        }
        return $result;
    }

    /**
     * show the user the internal errors that the backend has logged while it has created the answer
     *
     * @param string $json the answer of the backend
     * @param user_message $msg to which a notice with the log link is added per internal error
     * @return string the answer as the backend has created it; unchanged if it names no internal error
     */
    static function without_internal_errors(string $json, user_message $msg): string
    {
        $result = $json;
        if (str_starts_with($json, self::INTERNAL_ERRORS_START)) {
            $wrap = json_decode($json, true);
            // a wrap that cannot be read is passed on, so that the caller reports the answer it cannot read
            if (self::is_internal_errors_wrap($wrap)) {
                foreach ($wrap[json_fields::INTERNAL_ERRORS] as $log_lnk) {
                    $msg->add(msg_id::INTERNAL, [msg_id::VAR_LOG_LINK => (string)$log_lnk]);
                }
                $result = $wrap[json_fields::API_ANSWER];
            }
        }
        return $result;
    }

    /**
     * @param mixed $wrap the decoded answer that starts with the internal errors
     * @return bool true if it has the list of the log links and the answer as a string (controller::json_with_internal_errors)
     */
    private static function is_internal_errors_wrap(mixed $wrap): bool
    {
        $result = false;
        if (is_array($wrap) and array_key_exists(json_fields::API_ANSWER, $wrap)) {
            $result = (is_array($wrap[json_fields::INTERNAL_ERRORS]) and is_string($wrap[json_fields::API_ANSWER]));
        }
        return $result;
    }

    /**
     * @param string $json the json answer of the backend
     * @return string the json without the seconds of the backend steps, so that a slow answer is the same as a fast one
     */
    static function without_time(string $json): string
    {
        $result = $json;
        $end = self::time_end($json);
        if ($end > 0) {
            // the comma behind the steps is dropped with them
            $result = '{' . substr($json, $end + 2);
        }
        return $result;
    }

    /**
     * @param string $json the json answer of the backend
     * @return int the position of the brace that closes the backend steps, 0 if the answer names none;
     *             the steps are one flat object, so the first closing brace of the answer ends them
     */
    private static function time_end(string $json): int
    {
        $result = 0;
        if (str_starts_with($json, self::TIME_START)) {
            $result = (int)strpos($json, '}');
        }
        return $result;
    }

    /**
     * the headers with which the own html frontend names the visitor of an api call, because the call comes from the
     * ip of this pod without the session of the visitor (see server_guard::from_own_frontend)
     * @param string $url the url of the api call; only a url of the server of this pod gets the headers, so that the
     *                    secret never reaches another server
     * @param string $pod_secret the pod secret of the .env; empty for a pod without secret, which sends no header
     * @param int $usr_id the id of the visitor of the page, 0 for none, which the api ignores
     * @return array the http header lines
     */
    static function frontend_headers(string $url, string $pod_secret, int $usr_id): array
    {
        $result = [];
        if ($pod_secret != '' and self::is_own_pod_url($url)) {
            $result[] = api::POD_SECRET_HEADER . ': ' . $pod_secret;
            $result[] = api::POD_USER_HEADER . ': ' . $usr_id;
        }
        return $result;
    }

    /**
     * @param string $url the url of an api call
     * @return bool true if the url has the scheme, the host and the port of THIS_URL; the complete server is compared
     *              and not the start of the url, because e.g. http://localhost would also start http://localhost.example.com
     */
    private static function is_own_pod_url(string $url): bool
    {
        $result = false;
        // a url without a host e.g. a relative or a malformed one is never a url of this pod
        if (parse_url($url, PHP_URL_HOST) != '') {
            $result = self::url_server($url) === self::url_server(THIS_URL);
        }
        return $result;
    }

    /**
     * @param string $url e.g. "http://localhost/api/word/"
     * @return array the scheme, the host and the port of the url, which name its server e.g. ["http", "localhost", null]
     */
    private static function url_server(string $url): array
    {
        $result = [];
        foreach (self::URL_SERVER_PARTS as $part) {
            $result[] = parse_url($url, $part);
        }
        return $result;
    }

    /**
     * execute an api call
     *
     * @param string $method the REST method (GET, POST, PUT or DELETE)
     * @param string $url the url that should be called
     * @param array $data the data as a json array that should be included in the call
     * @param user_message $msg to show the user the internal errors of the backend (see without_internal_errors)
     * @param array $extra_headers additional http headers e.g. a forward header so that
     *                             a test can simulate an external caller (see server_guard::from_own_pod)
     * @param string $step_name the name of the object that the call loads, shown below the loading text of a slow page;
     *                          empty to show the step of the api e.g. "Loading the values"
     * @return string the result from the backend
     */
    function api_call(
        string       $method,
        string       $url,
        array        $data,
        user_message $msg,
        array        $extra_headers = [],
        string       $step_name = ''
    ): string
    {
        global $ui_sys;

        $curl = curl_init();
        $data_json = json_encode($data);

        // collect the http headers of the request so that e.g. the put content type
        // and the anti csrf token can be combined
        $headers = $extra_headers;

        switch ($method) {
            case rest_ctrl::POST:
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, rest_ctrl::POST);
                break;
            case rest_ctrl::PUT:
                $headers[] = 'Content-Type: application/json';
                $headers[] = 'Content-Length: ' . strlen($data_json);
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, rest_ctrl::PUT);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data_json);
                break;
            case rest_ctrl::DELETE:
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, rest_ctrl::DELETE);
                $url = sprintf("%s?%s", $url, http_build_query($data));
                break;
            default:
                $url = sprintf("%s?%s", $url, http_build_query($data));

        }
        $url = $this->url_with_language($url, $msg);

        // send the anti csrf token of the session only to this pod so that the api write calls pass
        // the csrf check of the backend (see server_guard::csrf_token_valid) without leaking it externally
        $own_pod = self::is_own_pod($url);
        if (self::$session_token != '' and $own_pod) {
            $headers[] = api::CSRF_TOKEN_HEADER . ': ' . self::$session_token;
        }
        // the api acts for the visitor of the page and not for the ip of this pod (see server_guard::from_own_frontend)
        $usr_id = $msg->usr?->id() ?? 0;
        $headers = array_merge($headers, self::frontend_headers($url, POD_SECRET, $usr_id));
        // only a page that shows its loading text and a test that writes the progress of a slow call ask for the
        // status lines of a slow call, so every other call gets the answer alone
        $with_status = (($ui_sys?->loading_since ?? 0) > 0
            or ($ui_sys instanceof data_object and $ui_sys->on_step !== null));
        if ($with_status) {
            $headers[] = api::STATUS_HEADER . ': ' . api::STATUS_REQUESTED;
        }
        if ($headers != []) {
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        }

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($curl, CURLOPT_MAXREDIRS, 3);
        curl_setopt($curl, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
        curl_setopt($curl, CURLOPT_REDIR_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 15);

        // use the session of a logged in user only for calls to this pod
        // e.g. so that the api calls of a test run are permitted like a logged in user
        if (self::$session_cookie_file != '' and $own_pod) {
            curl_setopt($curl, CURLOPT_COOKIEFILE, self::$session_cookie_file);
            curl_setopt($curl, CURLOPT_COOKIEJAR, self::$session_cookie_file);
        }

        // show every api call from '&debug=5' upward (url_var::DEBUG_LEVEL_API_CALL) to trace which
        // backend calls a rendering triggers, because an api call is neither a db read nor a db write
        log_debug($method . ' ' . $url, url_var::DEBUG_LEVEL_API_CALL);

        // the backend names in a header if the answer comes from the cache (see def::DEBUG_API_CACHE)
        $cache_state = '';
        curl_setopt($curl, CURLOPT_HEADERFUNCTION, function ($curl, string $line) use (&$cache_state): int {
            $cache_state = self::cache_state_of($line) ?: $cache_state;
            return strlen($line);
        });

        self::send_loading_step($url, $step_name);

        // each status line of a slow call is shown when it arrives, and the answer is the part after them
        $body = '';
        // the step of the last status line e.g. the sql that the backend reads, which the progress of a test names
        $last_api_step = '';
        if ($with_status) {
            curl_setopt($curl, CURLOPT_WRITEFUNCTION,
                function ($curl, string $chunk) use (&$body, &$last_api_step, $url, $step_name): int {
                    [$api_steps, $body] = self::status_split($body . $chunk);
                    foreach ($api_steps as $api_step) {
                        $last_api_step = $api_step;
                        self::send_loading_step($url, $step_name, $api_step);
                    }
                    return strlen($chunk);
                });
        }

        // a test writes a progress line while a slow call waits; a normal page request has no listener for it
        self::attach_wait_progress($curl, $ui_sys instanceof data_object ? $ui_sys : null, $url,
            $step_name, $last_api_step);

        // the wait is counted on the frontend cache, because web/ must not use the backend $sys
        $wait_start = microtime(true);
        $result = curl_exec($curl);
        if ($with_status and $result === true) {
            $result = $body;
        }
        $wait = microtime(true) - $wait_start;
        if ($ui_sys != null) {
            $ui_sys->api_wait += $wait;
        }
        // the whole wait is split: the curl time around the call, the connect, the server time and
        // the transfer; a slow answer names the steps of its server time and is then passed on like
        // a fast answer (see controller::json_with_time)
        $connect = curl_getinfo($curl, CURLINFO_CONNECT_TIME);
        $first_byte = curl_getinfo($curl, CURLINFO_STARTTRANSFER_TIME);
        $total = curl_getinfo($curl, CURLINFO_TOTAL_TIME);
        $answer = '';
        if (is_string($result)) {
            $result = self::without_internal_errors($result, $msg);
            $answer = $result;
            $result = self::without_time($result);
        }
        $ui_sys?->add_api_steps(self::curl_step($wait, $total));
        $ui_sys?->add_api_steps(self::transfer_steps($connect, $first_byte, $total));
        $ui_sys?->add_api_steps(self::server_steps($answer, $first_byte - $connect));

        // the time shown with this message is the wait for the backend, so that the time of the next
        // message is the work of the frontend after the answer and not the api call
        log_debug('answer of ' . $method . ' ' . $url, url_var::DEBUG_LEVEL_API_CALL);

        // the header is only sent if the debug switch of the backend is on, and the line is only shown if
        // the url asks for any debug output, e.g. &debug=1 or the time report of &debug=-1, so that a
        // normal page stays without it; the lowest level, so that every debug value except 0 shows it
        // the frontend reads the debug level of the url from its request cache (data_object::debug)
        $ui_debug = $ui_sys?->debug ?? 0;
        if ($cache_state != '' and $ui_debug != 0) {
            log_debug('api cache ' . $cache_state . ' for ' . $url, url_var::DEBUG_EXE_TIME_REPORT);
        }

        if ($result === false) {
            $error = curl_error($curl);
        } else {
            $error = '';
        }

        curl_close($curl);

        if ($error != '') {
            return $error;
        } else {
            return $result;
        }
    }

    /**
     * let a test write a progress line while an api call waits (data_object::progress), so that the test log shows a
     * slow api call; a normal page request has no listener of the test log and so gets no progress callback
     *
     * @param CurlHandle $curl the curl handle of the api call before its execution
     * @param data_object|null $ui_sys the frontend cache of the request with the listener of the test log
     * @param string $url the url of the api call e.g. ".../api/valueList/"
     * @param string $step_name the name of the data that the call loads e.g. the phrase of a calculator page; empty for none
     * @param string $api_step the step of the last status line of the backend, which the call updates while it waits
     * @return bool true if the call writes its progress while it waits
     */
    static function attach_wait_progress(
        CurlHandle   $curl,
        ?data_object $ui_sys,
        string       $url,
        string       $step_name = '',
        string       &$api_step = ''
    ): bool
    {
        $result = ($ui_sys?->on_step !== null);
        if ($result) {
            $start = microtime(true);
            curl_setopt($curl, CURLOPT_NOPROGRESS, false);
            // called by curl about once per second while it waits, the test log decides if a line is due;
            // by reference, so that the line names the status line that has arrived last
            curl_setopt($curl, CURLOPT_XFERINFOFUNCTION,
                function () use ($ui_sys, $url, $step_name, $start, &$api_step): int {
                    return self::wait_progress($ui_sys, $url, microtime(true) - $start, $step_name, $api_step);
                });
        }
        return $result;
    }

    /**
     * @param data_object $ui_sys the frontend cache of the request with the listener of the test log
     * @param string $url the url of the api call e.g. ".../api/valueList/"
     * @param float $sec the seconds since the start of the api call
     * @param string $step_name the name of the data that the call loads e.g. the phrase of a calculator page; empty for none
     * @param string $api_step the step of the last status line of the backend; empty before the first
     * @return int always 0, so that curl continues the call
     */
    static function wait_progress(
        data_object $ui_sys,
        string      $url,
        float       $sec,
        string      $step_name = '',
        string      $api_step = ''
    ): int
    {
        $ui_sys->progress(self::wait_step_text($url, $sec, $step_name, $api_step));
        return 0;
    }

    /**
     * @param string $url the url of the api call e.g. ".../api/valueList/?words=1"
     * @param float $sec the seconds since the start of the api call
     * @param string $step_name the name of the data that the call loads e.g. the phrase of a calculator page; empty for none
     * @param string $api_step the step of the last status line of the backend e.g. the sql that it reads; empty for none
     * @return string the step of the test log e.g. 'api phraseData of "example portfolio split" waiting 12.3 sec,
     *                backend db_read of sql phrase_list_by_ids_fast with 3'
     */
    static function wait_step_text(string $url, float $sec, string $step_name = '', string $api_step = ''): string
    {
        $route = basename((string)parse_url($url, PHP_URL_PATH));
        $data = ($step_name != '') ? 'of "' . $step_name . '"' : '';
        $parts = ['api', $route, $data, 'waiting', round($sec, 1), 'sec'];
        $result = implode(' ', array_filter($parts, fn($part) => $part !== ''));
        if ($api_step != '') {
            $result .= ', backend ' . $api_step;
        }
        return $result;
    }


}
