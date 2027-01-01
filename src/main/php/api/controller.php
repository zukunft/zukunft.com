<?php

/*

    controller.php - the base class for API controller
    --------------

    includes all const for the API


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

namespace Zukunft\ZukunftCom\main\php\api;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_HELPER . 'server_guard.php';
include_once paths::MODEL_IMPORT . 'update_put.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SYSTEM . 'system_time_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\server_guard;
use Zukunft\ZukunftCom\main\php\cfg\import\update_put;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class controller
{

    // the warning of an api answer that is neither a message with header nor a known answer without header
    const string HEADER_MISSING = 'message header missing in api message';
    // the biggest json body of a write request
    const int MAX_REQUEST_MB = 10;
    const int MAX_REQUEST_BYTES = self::MAX_REQUEST_MB * 1024 * 1024;

    /*
     * interface functions used by api
     */

    /**
     * read the body of the current write request as it has been sent e.g. a json file to import
     *
     * @param int|null $max_bytes the most bytes to read e.g. one more than the import limit, null for the whole body
     * @return string the body or an empty string if the request has none
     */
    function request_text(?int $max_bytes = null): string
    {
        $result = file_get_contents(rest_ctrl::REQUEST_BODY_FILENAME, false, null, 0, $max_bytes);
        return $result === false ? '' : $result;
    }

    /**
     * read the json body of the current write request (post/put/delete)
     *
     * @param user_message $msg to report a body that is too big
     * @return array the decoded json body or an empty array for a missing, malformed or too big body
     */
    function request_json(user_message $msg): array
    {
        // one byte more than the limit is enough to refuse a body, so a huge body is never read completely
        return $this->body_to_json($this->request_text(self::MAX_REQUEST_BYTES + 1), $msg);
    }

    /**
     * public, because it decides if the changes of a request are used, so it is unit tested
     * @param string $json_str the request body, read up to one byte more than the limit
     * @param user_message $msg to report a body that is too big, because a part of it would be dropped as malformed
     * @return array the decoded json body or an empty array for a missing, malformed or too big body
     */
    function body_to_json(string $json_str, user_message $msg): array
    {
        $result = null;
        if (strlen($json_str) > self::MAX_REQUEST_BYTES) {
            $msg->add(msg_id::REQUEST_BODY_TOO_BIG, [msg_id::VAR_VALUE_CHK => self::MAX_REQUEST_MB]);
        } else {
            $result = json_decode($json_str, true);
        }
        // an empty or malformed body decodes to null; return an empty array so the : array return
        // type never fatals and the caller (a write with no/invalid body) maps nothing
        return is_array($result) ? $result : [];
    }

    /**
     * return a json that has been requested by a GET request to the
     * REST controller
     *
     * @param string $api_json the api json message that should be returned
     * @param user_message $msg the message of this request with the requesting user
     * @return void
     */
    function get_json(string $api_json, user_message $msg): void
    {
        // return the api json or the error message
        if ($msg->is_ok()) {
            $this->get_response($api_json, '');
        } else {
            // tell the user e.g. that no products found
            $this->get_response('', $msg->all_message_text());
        }
    }

    /**
     * execute an api post message to add a new object to the database
     * and return the id of the object just added to the
     * REST controller
     *
     * @param array $api_json the api json message
     * @param db_object_seq_id $dbo the database object that should be used to add the database row
     * @param user_message $msg the message of this request with the requesting user
     * @return void
     */
    function post_json(
        array            $api_json,
        db_object_seq_id $dbo,
        user_message     $msg
    ): void
    {
        if (!$this->change_permitted($msg)) {
            return;
        }

        $result = ''; // reset the json message string
        $dbo->api_mapper($api_json, $msg);

        // add the db object e.g. word
        $dbo->save($msg);

        // if update was fine ...
        if ($msg->is_ok()) {
            $id = $msg->get_row_id();
            if ($id == 0) {
                $id = $dbo->id();
            }
            // TODO Prio 1 return only the id of the added word?
            $result = $dbo->api_json([api_types::HEADER], $msg);
        }
        // return either the api json with the id of the created db object e.g. word
        // or the message why the adding has failed
        $ctrl = new controller();
        $ctrl->curl_response($result, $msg->all_message_text(), rest_ctrl::POST, 0, $dbo);
    }

    /**
     * execute an api put message to update an object in the database
     * and return the json of the updated database object to the
     * REST controller
     * e.g. if it is requested to update the description but the type is set already by someone else
     * the returned json contains the updated description and the updated type
     *
     * @param int $id the unique id of the db row that should be updated; 0 is refused
     * @param array $api_json the api json message
     * @param db_object_seq_id $dbo the database object that should be used to update the database row
     * @param user_message $msg the message of this request with the requesting user
     * @return void
     */
    function put_json(
        int              $id,
        array            $api_json,
        db_object_seq_id $dbo,
        user_message     $msg
    ): void
    {
        if (!$this->change_permitted($msg)) {
            return;
        }

        $result = ''; // reset the json message string
        $lib = new library();
        // without an id the save would add a new object instead of updating one
        $readable = ($id > 0);
        if (!$readable) {
            $msg->add_message_text($lib->class_to_name($dbo::class) . ' id is missing');
        } elseif ($dbo instanceof sandbox) {
            $class = $dbo::class;
            $db_obj = new $class($msg->usr);
            $readable = ($db_obj->load_by_id($id, $msg) != 0 and $db_obj->is_readable_by($msg->usr));
            if (!$readable and $msg->is_ok()) {
                $msg->add(msg_id::OBJECT_NOT_FOUND, [
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($class),
                    msg_id::VAR_ID => (string)$id
                ]);
            }
        }
        if ($readable and $msg->is_ok()) {
            // the texts of a page in another language than the default are the translation of the user, and the
            // standard row is saved in the default language (docs/llm/dev-log/2026-12-09_language_L4b.md)
            $upd = new update_put();
            $trl_lst = new translation_list();
            $api_json = $upd->texts_in_language($dbo, $id, $api_json, $trl_lst, $msg);
            $sav_msg = $upd->in_default_language($msg); // the problems of the save, merged into $msg below
            $dbo->api_mapper($api_json, $sav_msg);
            $upd->expression_in_language($dbo, $msg);
            $dbo->id = $id;
            // set after the mapper, which starts from an object without translation
            if ($dbo instanceof sandbox and !$trl_lst->is_empty()) {
                $dbo->trl_lst = $trl_lst;
            }

            // update the db object e.g. word
            $dbo->save($sav_msg);
            $msg->merge($sav_msg);

            // if update was fine ...
            if ($msg->is_ok()) {
                // the answer with the texts in the language of the request, which the save has written as the translation
                if (!$trl_lst->is_empty()) {
                    $dbo->load_by_id($dbo->id(), $msg);
                }
                // TODO Prio 1 return only the id of the added word?
                $result = $dbo->api_json([api_types::HEADER], $msg);
            }
        }
        // return either the api json with the id of the created word
        // or the message why the adding of the word has failed
        $ctrl = new controller();
        $ctrl->curl_response($result, $msg->all_message_text(), rest_ctrl::PUT, $id, $dbo);
    }

    /**
     * execute an api delete message to delete or exclude an object
     * and return the json of the excluded database object
     * or an empty json if the object has completely been deleted to the
     * REST controller
     *
     * @param int $id the unique id of the db row that should be deleted of excluded
     * @param db_object_seq_id $dbo the database object that should be used to add the database row
     * @param user_message $msg the message of this request with the requesting user
     * @return void
     */
    function delete(
        int              $id,
        db_object_seq_id $dbo,
        user_message     $msg
    ): void
    {
        if (!$this->change_permitted($msg)) {
            return;
        }

        $result = ''; // reset the json message string
        $lib = new library();
        if ($id > 0) {
            $dbo->load_by_id($id, $msg);
            $readable = ($dbo->id() > 0 and (!($dbo instanceof sandbox) or $dbo->is_readable_by($msg->usr)));
            if ($readable) {
                // delete or exclude the word
                $dbo->del($msg);

                if ($msg->is_ok()) {
                    $result = $dbo->api_json([api_types::HEADER], $msg);
                }
            } elseif ($msg->is_ok()) {
                $msg->add_message_text($lib->class_to_name($dbo::class) . ' id is missing');
            }
        } else {
            $msg->add_message_text($lib->class_to_name($dbo::class) . ' id is missing');
        }

        // add, update or delete the word
        $ctrl = new controller();
        $ctrl->curl_response($result, $msg->all_message_text(), rest_ctrl::DELETE, $id, $dbo);
    }

    /**
     * @param user_message $msg the message of this request with the reason why the request is refused
     * @return void
     */
    function not_permitted(user_message $msg): void
    {
        // a refusal without a reason is still named, because an empty answer would be read as a success
        if ($msg->all_message_text() == '') {
            $msg->add(msg_id::REQUEST_NOT_PERMITTED, []);
        }
        $this->get_response('', $msg->all_message_text(), 401);
    }

    /**
     * true if the current write request (post / put / delete) may proceed, guarding both against a
     * cross-site request (csrf) and against a user who is not permitted to change data in this pod:
     * the origin check fails closed for a forged cross-origin browser request; the is_blocked check
     * is the same as in the model (sandbox->save and sandbox->del) but done before the api json is
     * mapped, so a user without login gets a clear rejection instead of a change that fails later
     *
     * public so that an endpoint with its own write action, e.g. the job priority change, uses the same guard
     *
     * @param user_message $msg the message of this request with the requesting user
     * @return bool false if the write is a suspected csrf or the user may not change data in this pod
     */
    function change_permitted(user_message $msg): bool
    {
        $permitted = true;

        // reject a cross-site write before touching the database: a browser sends an Origin (or a
        // Referer) whose host must match this pod's host, so a forged request from another site is
        // stopped; a same-origin call or a non-browser server-to-server call (no such header) passes
        if (!server_guard::same_origin()) {
            $permitted = false;
            $msg->add(msg_id::CHANGE_BLOCKED_CROSS_ORIGIN, []);
            $this->not_permitted($msg);
        } elseif (!server_guard::csrf_token_valid() and !server_guard::from_own_frontend()) {
            // require the per-session csrf token in the X-CSRF-Token header (synchronizer token,
            // closes the same_origin both-headers-absent fail-open); a forged cross-site write
            // cannot supply it. see server_guard::csrf_token_valid
            // the own frontend calls without the session, but has checked the token of the form of the visitor
            $permitted = false;
            $msg->add(msg_id::CHANGE_BLOCKED_SESSION_TOKEN, []);
            $this->not_permitted($msg);
        } elseif ($msg->usr == null or $msg->usr->is_blocked()) {
            $permitted = false;
            // tell the user why the change has been rejected and how to solve it;
            // an unknown requesting user (null) may never change data
            $msg->add(msg_id::CHANGE_BLOCKED_FOR_IP_USER, []);
            $this->not_permitted($msg);
        }

        return $permitted;
    }


    /*
     * internal functions
     */

    /**
     * name in a header if the answer comes from the cache, so that e.g. the test run shows it
     * (see rest_call::api_call); only if def::DEBUG_API_CACHE is switched on
     *
     * @param bool $is_cached true if the answer has been read from the cache, false if it has been created
     * @param string $not_saved why a created answer has not been cached (db_cache_page::not_saved); empty if it has been
     * @return void
     */
    function cache_header(bool $is_cached, string $not_saved = ''): void
    {
        if (def::DEBUG_API_CACHE and !headers_sent()) {
            $state = $is_cached ? api::CACHE_HIT : api::CACHE_MISS;
            if ($not_saved != '') {
                $state .= ', ' . $not_saved;
            }
            // a line break in a message text would end the header
            header(api::CACHE_HEADER . ': ' . str_replace(["\r", "\n"], ' ', $state));
        }
    }

    /**
     * add the seconds of each step as the first field of the json object of an answer that has
     * taken longer than the configured limit, so that the frontend can split its wait for the
     * answer or ignore the field (see rest_call::time_steps_of and system_time_list::answer_limit);
     * added after the cache, so that a cached answer never carries the time of its creation;
     * a json list has no field, so it is sent without the time
     *
     * @param string $api_json the json answer as created or read from the cache
     * @return string the json answer with the seconds of its steps if it has been slow
     */
    private function with_time(string $api_json): string
    {
        global $sys;
        $steps = [];
        if ($sys != null) {
            $steps = $sys->times->answer_steps($sys->start_time, microtime(true), system_time_list::answer_limit());
        }
        return self::json_with_time($api_json, $steps);
    }

    /**
     * @param string $api_json the json answer
     * @param array $steps the seconds per backend step, empty for a fast answer
     * @return string the json with the steps as the first field of its object, unchanged without steps or for a json list
     */
    static function json_with_time(string $api_json, array $steps): string
    {
        $result = $api_json;
        $json = ltrim($api_json);
        $fields = ltrim(substr($json, 1));
        $is_filled_object = (str_starts_with($json, '{') and !str_starts_with($fields, '}'));
        if ($steps != [] and $is_filled_object) {
            $result = '{"' . json_fields::API_TIME . '":' . json_encode($steps) . ',' . $fields;
        }
        return $result;
    }

    /**
     * send the internal errors of this api request that no message has reported together with the answer,
     * so that the frontend shows them to the user (see rest_call::without_internal_errors); added after the
     * cache like the time, so that a cached answer never carries the errors of its creation
     *
     * @param string $api_json the answer as it has been created
     * @return string the answer with the log links of the internal errors, unchanged without such an error
     */
    private function with_internal_errors(string $api_json): string
    {
        global $sys;
        $links = [];
        if (log_in_api_answer()) {
            $links = $sys->error_links;
        }
        return self::json_with_internal_errors($api_json, $links);
    }

    /**
     * @param string $api_json the answer as it has been created, which can also be a list, an error message or empty
     * @param array $links the log link of each internal error, empty if no error has been logged
     * @return string the answer as a json string next to the links, so that the frontend gets it back exactly; unchanged without links
     */
    static function json_with_internal_errors(string $api_json, array $links): string
    {
        $result = $api_json;
        if ($links != []) {
            $wrap = [json_fields::INTERNAL_ERRORS => $links, json_fields::API_ANSWER => $api_json];
            $result = json_encode($wrap, JSON_INVALID_UTF8_SUBSTITUTE);
        }
        return $result;
    }

    /**
     * set the http response code only if the response headers have not been sent yet
     * during the test run the log writer may already have emitted output (e.g. a test header),
     * which sends the headers, so setting the response code afterwards would raise a php warning
     * (Cannot set response code - headers already sent); this guard matches the header() calls
     * that are already protected the same way
     * @param int $code the http response code e.g. 200 or 400
     * @return void
     */
    private function set_response_code(int $code): void
    {
        if (!headers_sent()) {
            http_response_code($code);
        }
    }

    /**
     * the required headers of the answer, which a status line of a slow call has already sent (see api_status)
     *
     * @return void
     */
    private function answer_headers(): void
    {
        if (!headers_sent()) {
            foreach (api::ANSWER_HEADERS as $header) {
                header($header);
            }
        }
    }

    /**
     * response to a get request
     *
     * @param string $api_obj the object as a json string that should be returned
     * @param string $msg the message as a json string that should be returned
     * @param int $err_code the http status of an answer with a message e.g. 401 for a refused request
     * @return void
     */
    private function get_response(string $api_obj, string $msg, int $err_code = 400): void
    {
        $this->answer_headers();

        // the answer is collected, so that the time of a slow answer can be added (see with_time)
        ob_start();

        // return the api json or the error message
        if ($msg == '') {

            // set response code - 200 OK
            $this->set_response_code(200);

            // return e.g. the word object
            echo $api_obj;

        } else {

            // set response code e.g. 400 Bad Request
            $this->set_response_code($err_code);

            // tell the user no products found
            echo json_encode(
                array(json_fields::MSG => $msg)
            );
        }
        $this->send_answer($this->with_internal_errors($this->with_time(ob_get_clean())));
    }

    /**
     * send the answer after the end of the status lines of a slow call (see api_status), because a status line
     * behind the answer, e.g. of the database writes of application::end_api, makes the answer unreadable
     *
     * @param string $answer the complete answer of the api call e.g. the json message or an exported csv file
     * @return void
     */
    function send_answer(string $answer): void
    {
        global $sys;
        if ($sys != null) {
            $sys->times->on_switch = null;
        }
        echo $answer;
    }

    /**
     * response to post, get, put and delete requests
     *
     * @param string $api_obj the object as a json string that should be returned
     * @param string $msg the message as a json string that should be returned
     * @param string $method the curl method from the controller
     * @param int $id the id of object that should be deleted
     * @param db_object_seq_id|null $obj
     * @return void
     */
    private function curl_response(
        string                $api_obj,
        string                $msg,
        string                $method,
        int                   $id = 0,
        db_object_seq_id|null $obj = null
    ): void
    {
        $this->answer_headers();

        // method switch. put_json / delete have already run change_permitted and saved / deleted the
        // object before calling this, so here only format the response - never map+save or delete
        // again (the previous re-execution here was a double write / double delete)
        log_debug($method);
        // the answer is collected, so that the time of a slow answer can be added (see with_time)
        ob_start();
        switch ($method) {
            case rest_ctrl::PUT:
                if ($msg == '') {
                    if (!headers_sent()) {
                        $this->set_response_code(200);
                    }
                    echo json_encode(
                        array(url_var::ID => $obj?->id() ?? $id)
                    );
                } else {
                    if (!headers_sent()) {
                        $this->set_response_code(400);
                    }
                    echo json_encode(
                        array(json_fields::MSG => $msg)
                    );
                }
                break;
            case rest_ctrl::GET:
                // return the api json or the error message
                if ($msg == '') {

                    // set response code - 200 OK
                    if (!headers_sent()) {
                        $this->set_response_code(200);
                    }

                    // return e.g. the word object
                    echo $api_obj;

                } else {

                    // set response code - 400 Bad Request
                    if (!headers_sent()) {
                        $this->set_response_code(400);
                    }

                    // tell the user no object found
                    echo json_encode(
                        array(json_fields::MSG => $msg)
                    );
                }
                break;
            case rest_ctrl::POST:
                // post_json has already saved the new object; return its id or the error message
                if ($msg == '') {
                    if (!headers_sent()) {
                        $this->set_response_code(200);
                    }
                    echo json_encode(
                        array(url_var::ID => $obj?->id() ?? $id)
                    );
                } else {
                    if (!headers_sent()) {
                        $this->set_response_code(400);
                    }
                    echo json_encode(
                        array(json_fields::MSG => $msg)
                    );
                }
                break;
            case rest_ctrl::DELETE:
                if ($msg == '') {
                    if (!headers_sent()) {
                        $this->set_response_code(200);
                    }
                    echo json_encode(
                        array(url_var::ID => $id)
                    );
                } elseif ($id > 0) {
                    // delete() ran with an id but del() failed, e.g. the object is still in use -
                    // a conflict (409), not a bad request; the object was not re-deleted here
                    if (!headers_sent()) {
                        $this->set_response_code(409);
                    }
                    echo json_encode(
                        array(json_fields::MSG => $msg)
                    );
                } else {
                    // no id was given (400 bad request)
                    if (!headers_sent()) {
                        $this->set_response_code(400);
                    }
                    echo json_encode(
                        array(json_fields::MSG => $msg)
                    );
                }
                break;
            default:
                // set response code - 400 Bad Request
                if (!headers_sent()) {
                    $this->set_response_code(400);
                }
                break;
        }
        $this->send_answer($this->with_internal_errors($this->with_time(ob_get_clean())));
    }

    /**
     * true if the api sends the answer without header by design: the error answer of get_response and
     * curl_response, whose text the caller shows e.g. config::load, and the answer of a saved change,
     * which has the id and maybe the time of a slow answer (with_time), the object of an object api e.g. a triple
     * and the json list of a list api e.g. wordList, which send the objects without header (api_json without
     * api_types::HEADER), and the value list with each phrase once (sandbox_value_list::with_phrases_once)
     *
     * @param array $api_msg the complete api answer without the body key
     * @return bool true if the missing header is expected
     */
    function is_answer_without_header(array $api_msg): bool
    {
        return array_is_list($api_msg)
            or array_key_exists(json_fields::MSG, $api_msg)
            or array_key_exists(url_var::ID, $api_msg)
            or array_key_exists(json_fields::PHRASES, $api_msg);
    }

    /**
     * @param array $api_msg the api answer without header and not expected without header
     * @return string the warning text with the fields of the answer, so that the api that has sent it can be found
     */
    function header_missing_text(array $api_msg): string
    {
        return self::HEADER_MISSING . ' with the fields ' . implode(', ', array_keys($api_msg));
    }

    /**
     * check if an api message is fine
     * @param array|null $api_msg the complete api message including the header and in some cases several body parts
     * @param string $body_key to select a body part of the api message
     * @return array the message body if everything has been fine or an empty array
     */
    function check_api_msg(?array $api_msg, string $body_key = api::JSON_BODY): array
    {
        $msg_ok = true;
        $body = array();
        if ($api_msg !== null) {
            // TODO Prio 2 check transfer time
            // TODO Prio 1 check if version matches
            if ($msg_ok) {
                if (array_key_exists($body_key, $api_msg)) {
                    $body = $api_msg[$body_key];
                } elseif ($this->is_answer_without_header($api_msg)) {
                    $body = $api_msg;
                } else {
                    // TODO Prio 3 activate next line and avoid these cases
                    // $msg_ok = false;
                    $body = $api_msg;
                    log_warning($this->header_missing_text($api_msg));
                }
            }
            if ($msg_ok) {
                return $body;
            } else {
                return array();
            }
        } else {
            return array();
        }
    }


}
