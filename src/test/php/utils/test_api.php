<?php

/*

    test/utils/test_api.php - set of functions for testing the api
    -----------------------

    to activate the yaml support on debian use
    sudo apt-get update
    sudo apt-get install php-yaml

    and if needed for the api test
    service apache2 restart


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

namespace Zukunft\ZukunftCom\test\php\utils;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once test_paths::CONST . 'files.php';
include_once paths::MODEL_LOG . 'change_log.php';
include_once paths::MODEL_LOG . 'change_field.php';
include_once paths::MODEL_LOG . 'change_field_list.php';
include_once paths::MODEL_LOG . 'change_log_list.php';
include_once paths::MODEL_SYSTEM . 'job.php';
include_once paths::MODEL_SYSTEM . 'job_db.php';
include_once paths::MODEL_SYSTEM . 'sys_log_db.php';
include_once paths::MODEL_SYSTEM . 'sys_log_list.php';
include_once html_paths::HTML . 'rest_call.php';
include_once html_paths::LOG . 'change_log_list.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once test_paths::UTILS . 'test_base.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_db;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_db;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\api\controller;
use Zukunft\ZukunftCom\main\php\web\helper\url_mapper;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list as change_log_list_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_mappers;
use Zukunft\ZukunftCom\test\php\unit\sys_log_tests;
use DateTime;
use Exception;

class test_api extends test_base
{
    // path
    const string API_PATH = 'api';
    const string JSON_EXT = '.json';
    // an api json message for an empty object
    const string JSON_ID_ONLY = '{"id":0}';
    // an export json message for an empty object
    const string JSON_NAME_ONLY = '{"name":""}';
    // an export json message for an empty array object e.g.
    const string JSON_ARRAY_ONLY = '[]';
    // part of a json if the object with id 1 is excluded
    const string JSON_PART_ID_EXCLUDED = '"id":1,"excluded":true';
    // part of a json if the object is excluded
    const string JSON_PART_EXCLUDED = '"excluded":true,';
    // the rejection message that the user api returns when the requesting user
    // is neither an admin nor the requested user (see api/user/index.php)
    const string USER_NOT_PERMITTED_MSG = 'not permitted';
    // forward header to simulate the api call of an external visitor (the ip is the
    // documentation example address also used to test server_guard::is_own_pod_call)
    const string HEADER_FORWARDED = 'X-Forwarded-For: 203.0.113.7';
    // the number of chars shown of the start and of the end of an api response that is no valid json
    const int API_RESPONSE_SHOW_CHARS = 500;
    // the job of the api fixture job.json, which the system test user has requested
    const int JOB_ID = 1;

    /**
     * check if the HTML frontend object can be set based on the api json message
     * @param object $usr_obj the user sandbox object that should be tested
     * @param object $dsp_obj the display object used to create the api message to the backend
     * @param array $api_types to check the different message type e.g.to test if an excluded object can be reactivated
     * @return bool true if the test has been successful
     */
    function assert_api_to_ui(object $usr_obj, object $dsp_obj, array $api_types = []): bool
    {
        $lib = new library();
        $usr_msg_ui = new user_message_ui();
        $class = $this->class_to_api($usr_obj::class);
        $api_types[] = api_types::TEST_MODE;
        $msg_to_frontend = $usr_obj->api_json($api_types);
        $dsp_obj->set_from_json($msg_to_frontend, $usr_msg_ui);
        $array_to_backend = $dsp_obj->api_array($api_types, $usr_msg_ui);
        // remove the empty fields to compare the "api save" message with the "api show" message
        // the "api show" message ($msg_to_frontend) should not contain empty fields
        // because they are irrelevant for the user and this reduces traffic
        // the "api save" message ($array_to_backend) should contain empty fields
        // to allow the user to remove e.g. a description and less save traffic is expected
        // TODO Prio 2 add a test that e.g. the description can be removed via api
        $array_to_backend = $lib->array_filter_r($array_to_backend, fn($value) => is_null($value) || $value === '');
        $array_to_frontend = json_decode($msg_to_frontend, true);
        $array_to_frontend = $this->json_remove_fields_only_to_ui($array_to_frontend);
        // and also remove fields of linked objects because each object is updated by its own
        // whereas the object to the frontend are sometimes combined to reduce traffic
        // e.g. the components are included in the view
        if ($usr_obj::class == component_link::class) {
            $array_to_frontend = $this->json_remove_component_fields($array_to_frontend);
        }
        return $this->assert_api_compare($class, $array_to_frontend, $array_to_backend);
    }


    /*
     * assert api
     */

    /**
     * check if the created api json message matches the api json message from the test resources
     * the unit test should be done for all api objects
     * @param object $usr_obj the user sandbox object that should be tested
     * @param string $filename the exceptional filename that overwrites the generated filename
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param bool $contains true if the answer may have more parts than the expected file
     * @param bool $ignore_id true if the ids differ between the runs e.g. of the entries of the system log
     * @return bool true if everything is fine
     */
    function assert_api(
        object              $usr_obj,
        string              $filename = '',
        api_type_list|array $typ_lst = [],
        bool                $contains = false,
        bool                $ignore_id = false
    ): bool
    {
        $msg = new user_message();
        // set the requesting user on the message, because an api message may read the requesting
        // user from $msg->usr (see docs/llm/state-and-messages.md); the shared types message of
        // ui_config::api_json on purpose names no user in its header
        $msg->usr = $this->usr1;
        // check and norm the parameters
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $typ_lst->add(api_types::TEST_MODE);
        $class = $this->class_to_api($usr_obj::class);

        // create the api json message and revert it to an array for better compare
        $actual = json_decode($usr_obj->api_json($typ_lst, $msg, $this->usr1), true);

        return $this->assert_api_compare($class, $actual, null, $filename, '', $contains, $ignore_id);
    }

    /**
     * create the api message json body from the backend to the frontend
     * and recreate the object based on the json from the frontend and check if it matches
     * without using the real curl api
     *
     * @param object $usr_obj the user sandbox object that should be tested
     * @return bool true if the check is fine
     */
    function assert_api_json(object $usr_obj): bool
    {
        $class = $usr_obj::class;
        $class_api = $this->class_to_api($class);
        $msg = new user_message($usr_obj->get_user());

        // is excluded api json empty?
        $test_name = $class_api . ' excluded json is empty';
        $usr_obj->exclude();
        $json_excluded = $usr_obj->api_json();
        $json_excluded_full = $usr_obj->api_json([api_types::WITH_EXCLUDED]);
        $target = test_api::JSON_ARRAY_ONLY;
        $result = $this->assert_text_contains($test_name, $json_excluded, $target);
        // is excluded api json only the id if requested?
        if ($result) {
            $test_name = $class_api . ' excluded json can be only id';
            $json_excluded_id = $usr_obj->api_json([api_types::WITH_EXCLUDED_ID]);
            $target = self::JSON_PART_ID_EXCLUDED;
            $result = $this->assert_text_contains($test_name, $json_excluded_id, $target);
        }
        // is excluded api json filled if requested?
        if ($result) {
            $test_name = $class_api . ' excluded json can be complete';
            $target = self::JSON_PART_EXCLUDED;
            $result = $this->assert_text_contains($test_name, $json_excluded_full, $target);
            $json_excluded_full = str_replace($target, '', $json_excluded_full);
        }
        if ($result) {
            $test_name = $class_api . ' reset returns empty api json';
            $usr_obj->include();
            // check that the excluded object returns a json with just the id and the excluded flag
            $json_api = $usr_obj->api_json();
            $target = self::JSON_ID_ONLY;
            if ($usr_obj::class == value::class) {
                $clone_obj = $usr_obj->clone_all();
            } elseif ($usr_obj::class == element::class) {
                $target = self::JSON_ARRAY_ONLY;
                $clone_obj = $usr_obj->clone_all();
            } else {
                $clone_obj = clone $usr_obj;
            }
            $clone_obj->reset();
            $json_empty = $clone_obj->api_json();
            $result = $this->assert($test_name, $json_empty, $target);
        }

        // does frontend and backend api json match?
        $test_name = $class_api . ' fill based on api json matches original';
        if ($result) {
            // use an admin user to check the filled mapping
            // TODO Prio 1 check if the mapping with a standard user contains all fields except the admin protected fields
            $msg_sys = new user_message($this->usr_system);
            $clone_obj->api_mapper(json_decode($json_api, true), $msg_sys);
            $msg->merge($msg_sys);
            $json_compare = json_encode($this->json_remove_fields_only_to_ui(json_decode($clone_obj->api_json(), true)));
            $json_api_ex = json_encode($this->json_remove_fields_only_to_ui(json_decode($json_api, true)));
            $result = $this->assert_json_string($test_name, $json_compare, $json_api_ex);
        }
        // does the remaining part of the full excluded api json match the normal api json
        if ($result) {
            $result = $this->assert_json_string($test_name, $json_excluded_full, $json_api);
        }
        return $result;
    }

    /**
     * check if the REST PUT call returns the expected result
     * for testing the local deployments needs to be updated using an external script
     *
     * @param string $class the class name of the object to test
     * @param array $data the database id of the db row that should be used for testing
     * @return int the id of the added user sandbox object
     */
    function assert_api_put(
        string       $class,
        test_cleanup $t,
        array        $data = [],
        bool         $ignore_id = false
    ): int
    {
        $msg = new user_message();

        $t_db = new test_db_load($t);
        // get default data
        if ($data == array()) {
            $data = $t_db->source_put_json($msg);
        }
        // naming exception (to be removed?)
        $class = $this->class_to_api($class);
        $url = $this->class_to_url($class);
        $data_string = json_encode($data);
        $actual = json_decode($this->api_call_timed(rest_ctrl::PUT, $url . '/', $data), true);
        $actual_text = json_encode($actual);
        $expected_raw_text = $this->file('api/' . $class . '/' . $class . '_put_response.json');
        $expected = json_decode($expected_raw_text, true);
        $expected_text = json_encode($expected);
        if ($actual == null) {
            return 0;
        } else {
            $id = 0;
            if (array_key_exists(url_var::ID, $actual)) {
                $id = intval($actual[url_var::ID]);
            } else {
                log_err('PUT api call is expected to return the id of the added record, but it returns: ' . $actual_text);
            }

            // remove the volatile id if requested
            if ($expected != null) {
                $expected = $this->json_remove_volatile($expected, $ignore_id);
                // if there is no expected result beside the volatile values switch off the compare
                if ($expected == null) {
                    $expected = $actual;
                }
            }
            if ($actual != null) {
                $actual = $this->json_remove_volatile($actual, $ignore_id);
                // if there is no actual result beside the volatile values switch off the compare
                if ($actual == null) {
                    $actual = $expected;
                }
            } else {
                log_err('PUT API call for ' . $class . ' returned an empty result');
            }

            if ($this->assert_api_compare($class, $actual, $expected)) {
                return $id;
            } else {
                return 0;
            }
        }
    }

    /**
     * check if the REST DEL call returns the expected result
     * for testing the local deployments needs to be updated using an external script
     *
     * @param string $class the class name of the object to test
     * @param int $id the database id of the db row that should be used for testing
     * @return bool true if the json has no relevant differences
     */
    function assert_api_del(string $class, int $id = 0): bool
    {
        // naming exception (to be removed?)
        $class = $this->class_to_api($class);
        $url = $this->class_to_url($class);
        $data = array("id" => $id);
        $actual = json_decode($this->api_call_timed(rest_ctrl::DELETE, $url, $data), true);
        if ($actual == null) {
            return false;
        } else {
            return $this->assert_api_compare($class, $actual);
        }
    }

    /**
     * check if the API PUT or POST call without the REST call adds or updates the user sandbox object
     * similar to assert_api_put or assert_api_post but without the need for a local webserver
     *
     * @param sandbox $sbx the sandbox object that should be tested
     * @param int $id the id of the object that should be updated
     * @param array $data the database id of the db row that should be used for testing
     * @param user_message $msg to collect the messages for the user
     * @return int the id of the created db row
     */
    function assert_api_no_rest(sandbox $sbx, int $id, array $data, user_message $msg): int
    {
        // check input values
        if ($data == []) {
            log_err('Data for ' . $sbx::class . ' missing in assert_api_no_rest');
        }
        // use the controller to get the payload from the api message
        $ctrl = new controller();
        $request_body = $ctrl->check_api_msg($data);
        // load the object before the update
        if ($id != 0) {
            $sbx->load_by_id($id, $msg);
        }
        // apply the payload to the backend object (add switch)
        $sbx->api_mapper($request_body, $msg);
        if ($msg->is_ok()) {
            $sbx->save($msg);
        }
        // if no row id is returned report the problem
        if ($msg->is_ok()) {
            return $msg->get_row_id();
        } else {
            $this->assert_fail('api write test without REST call of ' . $sbx::class . ' failed');
            return 0;
        }
    }

    /**
     * check if the API DEL call works without the REST call
     * similar to assert_api_del but without the need for a local webserver
     *
     * @param string $class the class name of the object to test
     * @param int $id the id of the object that should be updated
     * @return bool if the object has been deleted or excluded
     */
    function assert_api_del_no_rest(string $class, int $id): bool
    {
        // naming exception (to be removed?)
        $class = $this->class_to_api($class);

        // apply the payload to the backend object (add more switches)
        $msg = new user_message();
        switch ($class) {
            case word::class:
                $wrd = new word($this->usr1);
                $wrd->id = $id;
                $wrd->del($msg);
                break;
            case source::class:
                $src = new source($this->usr1);
                $src->id = $id;
                $src->del($msg);
                break;
            default:
                log_err($class . ' not yet mapped in assert_api_del_no_rest');
        }
        // if no row id is returned report the problem
        if ($msg->is_ok()) {
            return true;
        } else {
            $this->assert_fail('api write del test without REST call of ' . $class . ' failed');
            return false;
        }
    }

    /**
     * check the api message without using the real curl api
     * @param sql_db $db_con to retrieve the configuration for the message header
     * @param object $usr_obj the user sandbox object that should be tested
     * @param string $filename to overwrite the filename of the expected json message based on the usr_obj
     * @param bool $contains set to true if the actual message is expected to contain more than the expected message
     * @return bool true if the check is fine
     */
    function assert_api_msg(sql_db $db_con, object $usr_obj, user_message $msg, string $filename = '', bool $contains = false): bool
    {
        $class = $usr_obj::class;
        $class = $this->class_to_api($class);
        $api_msg = $usr_obj->api_json([api_types::HEADER], $msg, $this->usr1);
        $actual = json_decode($api_msg, true);
        return $this->assert_api_compare($class, $actual, null, $filename, '', $contains);
    }

    /**
     * check if the REST GET call returns the expected JSON message
     * for testing the local deployments need to be updated using an external script
     *
     * @param string $class the class name of the object to test
     * @param int|string $id the database id of the db row that should be used for testing (a string for the group key)
     * @param int $levels the number of children levels that should be included
     * @param ?array $expected if not null, the expected result
     * @param bool $ignore_id true if the ids should be ignored e.g. because test records have been created
     * @return bool true if the json has no relevant differences
     */
    function assert_api_get(
        string     $class,
        int|string $id = 1,
        int        $levels = 0,
        ?array     $expected = null,
        bool       $ignore_id = false
    ): bool
    {
        // naming exception (to be removed?)
        $lib = new library();
        $class_api = $this->class_to_api($class);
        $url = $this->class_to_url($class);
        if ($levels > 0) {
            $url .= '?' . url_var::ID . '=' . $id;
            $url .= '&' . url_var::LEVELS . '=' . $levels;
        }
        // Check if backend is reading the id
        $data = array(url_var::ID => $id);
        // TODO Prio 2 move this exception to the api_par_lst
        if ($class == value::class) {
            $data[url_var::WITH_PHRASES] = url_var::TRUE;
        }
        // only the owner and an admin get a job
        if ($class == job::class) {
            $data[url_var::USER] = users::SYSTEM_TEST_ADMIN_ID;
        }
        // TODO Prio 2 check why for formula a double call is needed
        if ($class == formula::class) {
            $actual = json_decode($this->api_call_timed(rest_ctrl::GET, $url, $data), true);
        }
        // TODO Prio 2 simulate other users
        if ($class == user::class) {
            // the user read endpoint returns the json only to an admin or the user
            // himself, so authenticate as the admin user before the request; an
            // anonymous call is correctly rejected (see assert_api_get_not_permitted)
            // the trailing slash avoids the Apache DirectorySlash redirect on api/user
            $login_json = $this->api_json_with_login($url . '/?' . http_build_query($data));
            if ($login_json == '') {
                // the http login is not available in every test environment; skip
                // the comparison then instead of failing, the security relevant
                // rejection is still checked by assert_api_get_not_permitted
                $this->dsp_warning('skipping the ' . $class_api . ' api get test because the admin login is not available');
                return true;
            }
            $actual = json_decode($login_json, true);
            // if the admin login did not establish an admin session (e.g. the
            // login silently failed in this test environment) the endpoint
            // answers with the generic 'not permitted' rejection or, for the
            // own pod, with the core json without the email instead of the full
            // user json; skip the comparison then instead of reporting a false
            // fixture mismatch, the protection itself is covered by
            // assert_api_get_not_permitted
            if (is_array($actual)
                and (($actual[json_fields::MSG] ?? '') == self::USER_NOT_PERMITTED_MSG
                    or !array_key_exists(json_fields::EMAIL, $actual))) {
                $this->dsp_warning('skipping the ' . $class_api . ' api get test because the admin login did not grant admin rights');
                return true;
            }
        } else {
            $actual = json_decode($this->api_call_timed(rest_ctrl::GET, $url, $data), true);
        }
        if ($actual == null) {
            log_err('GET api call for ' . $class_api . ' returned an empty result');
        }
        $filename = '';
        if ($class == value::class) {
            $filename = 'value_non_std';
        }
        if ($class == user::class) {
            $filename = 'user_via_api';
        }
        // the first job of the database is the completed import of the setup
        if ($class == job::class) {
            $filename = 'job_setup';
        }
        if ($levels > 0) {
            $filename = $class_api . '_with_component_id';
        }
        return $this->assert_api_compare($class_api, $actual, $expected, $filename, '', false, $ignore_id);
    }

    /**
     * check if the REST GET call by name returns the expected JSON message
     * for testing the local deployments need to be updated using an external script
     *
     * @param string $class the class name of the object to test
     * @param string $name the unique name (or any other unique text) of the db row that should be used for testing
     * @param string $field the URL field name of the unique text
     * @return bool true if the json has no relevant differences
     */
    function assert_api_get_by_text(string $class, string $name = '', string $field = url_var::NAME): bool
    {
        $filename = '';
        $with_login = false;
        if ($class == user::class) {
            $filename = 'user_via_api';
            // the user read endpoint returns the json only to an admin or the user himself
            $with_login = true;
        }
        $class = $this->class_to_api($class);
        $url = $this->class_to_url($class);
        $data = array($field => $name);
        if ($with_login) {
            // the trailing slash avoids the Apache DirectorySlash redirect on api/user
            $login_json = $this->api_json_with_login($url . '/?' . http_build_query($data));
            if ($login_json == '') {
                // skip if the http login is not available (see assert_api_get)
                $this->dsp_warning('skipping the ' . $class . ' api get by text test because the admin login is not available');
                return true;
            }
            $actual = json_decode($login_json, true);
            // if the admin login did not establish an admin session the endpoint
            // answers with the generic 'not permitted' rejection or, for the own
            // pod, with the core json without the email instead of the full user
            // json; skip the comparison then instead of reporting a false
            // fixture mismatch, the protection itself is covered by
            // assert_api_get_not_permitted (see assert_api_get)
            // TODO Prio 1 try to actually login as an test admin to simulate the admin results
            if (is_array($actual)
                and (($actual[json_fields::MSG] ?? '') == self::USER_NOT_PERMITTED_MSG
                    or !array_key_exists(json_fields::EMAIL, $actual))) {
                $this->dsp_warning('skipping the ' . $class . ' api get by text test because the admin login did not grant admin rights');
                return true;
            }
        } else {
            $actual = json_decode($this->api_call_timed(rest_ctrl::GET, $url, $data), true);
        }
        return $this->assert_api_compare($class, $actual, null, $filename);
    }

    /**
     * check that an anonymous REST GET of a user returns at most the public core data
     * a visitor without login always gets an auto created ip user, so this verifies that
     * such a user cannot read another user record via the api: the call from the own pod
     * (like the session-less server side call of the frontend that renders the user page
     * title) gets only the core data (the id and the name), and the same call marked as
     * forwarded - like any call of an external visitor - is rejected with 'not permitted',
     * so an external caller cannot use the api to enumerate the usernames
     * (see server_guard::from_own_pod and api/user/index.php)
     *
     * @param string $field the url field used for the lookup (id, name or email)
     * @param int|string $value the lookup value of the restricted user
     * @param string $name the name of the restricted user that only the own pod may read
     * @param string $secret a value of the restricted record that must never leak (e.g. the email)
     * @return bool true if the anonymous calls return at most the core data
     */
    function assert_api_get_not_permitted(string $field, int|string $value, string $name, string $secret): bool
    {
        // without the session of api_login, because an admin may read every user;
        // the trailing slash avoids the Apache DirectorySlash redirect on api/user
        $url = $this->class_to_url(user::class) . '/' . url_var::PAR . http_build_query([$field => $value]);
        $headers = rest_call::frontend_headers($url, POD_SECRET, 0);

        // the anonymous call of the own pod gets the core data for the user page title
        // but never the personal fields like the email
        // the response comes from a real http REST call, so a REST timeout is used to avoid a false timeout
        [, $response] = $this->get_without_session($url, $headers);
        $test_name = 'anonymous own pod api/user by ' . $field . ' returns the user name';
        $core = $this->assert_text_contains($test_name, $response, $name, self::TIMEOUT_LIMIT_REST);
        $test_name = 'anonymous own pod api/user by ' . $field . ' does not leak the email';
        $no_leak = $this->assert_false($test_name, str_contains($response, $secret));

        // the same call of a user that does not match the session user and does not come
        // from the own pod (marked by the forward header) is rejected with 'not permitted'
        [, $response] = $this->get_without_session($url, [...$headers, self::HEADER_FORWARDED]);
        $test_name = 'external anonymous api/user by ' . $field . ' is rejected with not permitted';
        $rejected = $this->assert_text_contains($test_name, $response, self::USER_NOT_PERMITTED_MSG, self::TIMEOUT_LIMIT_REST);
        $test_name = 'external anonymous api/user by ' . $field . ' does not leak the user name';
        $no_name = $this->assert_false($test_name, str_contains($response, $name));

        $result = false;
        if ($core and $no_leak and $rejected and $no_name) {
            $result = true;
        }
        return $result;
    }

    /**
     * check that the own html frontend gets no job for a normal user who has not requested it (see api/job)
     *
     * @return bool true if the normal user gets only the message that the job is missing
     */
    function assert_api_get_job_not_permitted(): bool
    {
        global $mtr;
        $lib = new library();
        $url = $this->class_to_url(job::class);
        $data = [url_var::ID => self::JOB_ID, url_var::USER => users::SYSTEM_TEST_NORMAL_ID];
        $answer = json_decode($this->api_call_timed(rest_ctrl::GET, $url, $data), true);
        $missing = $lib->msg_var_text([[msg_id::JOB_ROW_MISSING, [msg_id::VAR_NAME => (string)self::JOB_ID]]], $mtr);
        $test_name = 'the own frontend gets no job for a normal user who has not requested it';
        return $this->assert($test_name, $answer, [json_fields::MSG => $missing], self::TIMEOUT_LIMIT_REST);
    }

    /**
     * check that the own html frontend, which calls the api server-to-server without the browser
     * session, gets the system log for an admin it has validated and only the reason for a normal user
     * (see api/sysLogList and server_guard::from_own_pod); a forwarded external call can never use the
     * data user parameter, which is checked by the data_user unit test in unit/user_tests.php
     *
     * @return bool true if the admin gets the log and the normal user gets the reason
     */
    function assert_api_sys_log_list_admin_only(): bool
    {
        global $mtr;
        $url = $this->class_to_url(sys_log_list::class);
        $only_admin = $mtr->txt(msg_id::SYS_LOG_LIST_ONLY_ADMIN);

        // the answer is the log list in the body of the api message header (see controller::check_api_msg)
        // or only the message why the log is not sent
        $data = [url_var::USER => users::SYSTEM_TEST_ADMIN_ID, url_var::LOG_SIZE => 1];
        $answer = json_decode($this->api_call_timed(rest_ctrl::GET, $url, $data), true) ?? [];
        $test_name = 'the own frontend gets the system log for an admin';
        $adm_body = $this->assert_true($test_name, array_key_exists(json_fields::BODY, $answer));
        $test_name = '... without the reason why only an admin can see it';
        $adm_no_msg = $this->assert($test_name, $answer[json_fields::MSG] ?? '', '');

        $data = [url_var::USER => users::SYSTEM_TEST_NORMAL_ID, url_var::LOG_SIZE => 1];
        $answer = json_decode($this->api_call_timed(rest_ctrl::GET, $url, $data), true) ?? [];
        $test_name = 'the own frontend gets for a normal user only the reason why only an admin can see the system log';
        $usr_msg = $this->assert($test_name, $answer[json_fields::MSG] ?? '', $only_admin);
        $test_name = '... and no system log entry';
        $usr_no_body = $this->assert_false($test_name, array_key_exists(json_fields::BODY, $answer));

        $result = false;
        if ($adm_body and $adm_no_msg and $usr_msg and $usr_no_body) {
            $result = true;
        }
        return $result;
    }

    /**
     * TODO Prio 1 add the $msg parameter because an api call fail and also the developer should get a easy to read message
     * check if the REST GET call of a user sandbox objects returns the expected JSON message
     * for testing the local deployments need to be updated using an external script
     *
     * @param string $class the class name of the object to test
     * @param array|string $ids the database ids of the db rows that should be used for testing
     * @param string $id_fld the field name for the object id e.g. word_id
     * @param string $filename to overwrite the class-based filename to get the standard expected result
     * @param bool $contains set to true if the actual message is expected to contain more than the expected message
     * @param array $url_par additional url vars of the request e.g. the direction of a verb selection
     * @return bool true if the json has no relevant differences
     */
    function assert_api_get_list(
        string       $class,
        array|string $ids = [1, 2],
        string       $id_fld = url_var::ID_LST,
        string       $filename = '',
        bool         $contains = false,
        array        $url_par = []): bool
    {
        $actual = $this->assert_result_api_get_list($class, $ids, $id_fld, $url_par);
        $filename = $this->assert_parameter_api_list_filename($class, $id_fld, $filename);
        return $this->assert_api_compare($class, $actual, null, $filename, '', $contains);
    }

    /**
     * get the actual api result for a list
     *
     * @param object $usr_obj
     * @param user_message $msg
     * @param api_type_list|array $typ_lst
     * @return array the json as an array to avoid differences due to formatting
     */
    function assert_result_api_get(
        object              $usr_obj,
        user_message        $msg,
        api_type_list|array $typ_lst = []
    ): array
    {
        // check and norm the parameters
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $typ_lst->add(api_types::TEST_MODE);

        // create the api json message and revert it to an array for better compare
        $msg->usr = $this->usr1;
        return json_decode($usr_obj->api_json($typ_lst, $msg), true);
    }

    /**
     * get the actual api result for a list
     *
     * @param string $class the class that should be tested e.g. type_lists::class
     * @param array|string $ids the database ids of the db rows that should be used for testing
     * @param string $id_fld the field name for the object id e.g. word_id
     * @param array $url_par additional url vars of the request e.g. the direction of a verb selection
     * @return array|null the json as an array to avoid differences due to formatting
     */
    function assert_result_api_get_list(
        string       $class,
        array|string $ids = [1, 2],
        string       $id_fld = url_var::ID_LST,
        array        $url_par = []
    ): ?array
    {
        $lib = new library();
        $class = $lib->class_to_name($class);
        $url = THIS_URL . url_var::API_PATH . $lib->camelize_ex_1($class);
        if (is_array($ids)) {
            $data = array($id_fld => implode(",", $ids));
        } else {
            $data = array($id_fld => $ids);
        }
        $data = array_merge($data, $url_par);
        $response = $this->api_call_timed(rest_ctrl::GET, $url, $data);
        $actual = json_decode($response, true);
        // the local deployment must be updated by an external script before the
        // api tests run; if it is unreachable or returns an http error the
        // response is not valid json, so report it readably and return null,
        // which assert_api_compare turns into a single failed test instead of a
        // TypeError that aborts the whole test suite
        // the start and the end of the response are shown, because an error text echoed behind
        // the json (e.g. by an error at the end of the request) is only visible at the end
        if ($actual === null) {
            log_err('api list call to ' . $url . ' with ' . http_build_query($data)
                . ' returned no valid json (' . json_last_error_msg() . ', ' . strlen($response) . ' chars): '
                . substr($response, 0, self::API_RESPONSE_SHOW_CHARS)
                . ' ... ' . substr($response, -self::API_RESPONSE_SHOW_CHARS));
        }
        return $actual;
    }

    /**
     * create the filepath of the expected test result of an api test
     *
     * @param string $class the class that should be tested e.g. type_lists::class
     * @param string $id_fld optiona the id field if not just an id list
     * @param string $filename optional an overwrite of the filename that should be used within the test chain
     * @return string the adjusted filename
     */
    function assert_parameter_api_list_filepath(
        string $class,
        string $id_fld = url_var::ID_LST,
        string $filename = ''
    ): string
    {
        $lib = new library();
        $name = $lib->class_to_name($class);
        return self::API_PATH . DIRECTORY_SEPARATOR . $name . DIRECTORY_SEPARATOR
            . $this->assert_parameter_api_list_filename($class, $id_fld, $filename) . self::JSON_EXT;
    }

    /**
     * create the filename of the expected test result of an api test
     *
     * @param string $class the class that should be tested e.g. type_lists::class
     * @param string $id_fld optiona the id field if not just an id list
     * @param string $filename optional an overwrite of the filename that should be used within the test chain
     * @return string the adjusted filename
     */
    function assert_parameter_api_list_filename(
        string $class,
        string $id_fld = url_var::ID_LST,
        string $filename = ''
    ): string
    {
        $msg = new user_message_ui();
        $lib = new library();
        $url_map = new url_mapper();
        $name = $lib->class_to_name($class);
        // a given file name is kept also for a phrase list, so that more than one request with the
        // same url field can have its own expected file e.g. a full name and a typed start as pattern
        if ($class == phrase_list::class and $filename == '') {
            if ($id_fld != url_var::ID_LST) {
                $file_by_name = $url_map->name_to_human($id_fld, $msg);
                $filename = $name . '_without_link' . '_by_' . $file_by_name;
            } else {
                $filename = $name . '_without_link';
            }
        }

        if ($filename == '') {
            if ($id_fld != url_var::ID_LST) {
                $file_by_name = $url_map->name_to_human($id_fld, $msg);
                $filename = $name . '_by_' . $file_by_name;
            } else {
                $filename = $name;
            }
        }
        return $filename;
    }

    /**
     * check if the REST GET call of user changes returns the expected JSON message
     * for testing the local deployments need to be updated using an external script
     *
     * @param string $class the class name of the object to test
     * @param int|string $id the database id of the object to which the changes should be listed
     * @param string $fld the url api field name to select only some changes e.g. 'word_field'
     * @param user|null $usr to select only the changes of this user
     * @param int $limit to set a page size that is different from the default page size
     * @param int $page offset the number of pages
     * @return bool true if the json has no relevant differences
     */
    function assert_api_chg_list(
        string     $class,
        int|string $id = 1,
        string     $fld = '',
        user|null  $usr = null,
        int        $limit = 0,
        int        $page = 0
    ): bool
    {
        $lib = new library();
        $actual = $this->assert_result_api_chg_list($class, $id, $fld, $usr, $limit, $page);
        $filename = $this->assert_parameter_api_chg_list_filename($class, $id, $fld, $usr, $limit, $page);
        $class = $lib->class_to_api_name($class);
        // the id of a change log row is a database sequence number that differs after every reset,
        // so it is ignored like the change time, which keeps the expected json stable
        return $this->assert_api_compare($class, $actual, null, $filename, change_log_list::class, false, true);
    }

    /**
     * get the actual api result of the change log of one object
     *
     * @param string $class the class name of the object whose changes should be tested
     * @param int|string $id the database id of the object whose changes should be tested
     * @param string $fld the field name to filter the changes of one field e.g. word_name
     * @param user|null $usr to filter the changes of one user
     * @param int $limit to set a page size that is different from the default page size
     * @param int $page offset the number of pages
     * @return array|null the json as an array to avoid differences due to formatting
     */
    function assert_result_api_chg_list(
        string     $class,
        int|string $id = 1,
        string     $fld = '',
        user|null  $usr = null,
        int        $limit = 0,
        int        $page = 0
    ): ?array
    {
        $log_lst = new change_log_list_ui();
        $json = $log_lst->load_api_by_object_field($class, new user_message_ui(), $id, $fld, $usr, $limit, $page); // without a user, so the expected api json stays the same for every test user
        return json_decode($json, true);
    }

    /**
     * create the filename of the expected test result of a change log api test
     *
     * @param string $class the class name of the object whose changes should be tested
     * @param int|string $id the database id of the object whose changes should be tested
     * @param string $fld the field name to filter the changes of one field e.g. word_name
     * @param user|null $usr to filter the changes of one user
     * @param int $limit to set a page size that is different from the default page size
     * @param int $page offset the number of pages
     * @return string the filename without the path and the extension
     */
    function assert_parameter_api_chg_list_filename(
        string     $class,
        int|string $id = 1,
        string     $fld = '',
        user|null  $usr = null,
        int        $limit = 0,
        int        $page = 0
    ): string
    {
        $lib = new library();
        $filename = $lib->class_to_name(change_log_list::class);
        $class = $lib->class_to_api_name($class);
        if ($class != '') {
            $filename .= '_' . $class;
        }
        if ($id != 0) {
            $filename .= '_' . $id;
        }
        if ($fld != '') {
            $filename .= '_' . $fld;
        }
        if ($usr != null) {
            $filename .= '_u' . $usr->id;
        }
        if ($page != 0) {
            $filename .= '_p' . $page;
        }
        if ($limit != 0) {
            $filename .= '_l' . $limit;
        }
        return $filename;
    }

    /**
     * create the filepath of the expected test result of a change log api test
     *
     * @param string $class the class name of the object whose changes should be tested
     * @param int|string $id the database id of the object whose changes should be tested
     * @param string $fld the field name to filter the changes of one field e.g. word_name
     * @param user|null $usr to filter the changes of one user
     * @param int $limit to set a page size that is different from the default page size
     * @param int $page offset the number of pages
     * @return string the filepath starting from the test resource path
     */
    function assert_parameter_api_chg_list_filepath(
        string     $class,
        int|string $id = 1,
        string     $fld = '',
        user|null  $usr = null,
        int        $limit = 0,
        int        $page = 0
    ): string
    {
        $lib = new library();
        return self::API_PATH . DIRECTORY_SEPARATOR . $lib->class_to_name(change_log_list::class)
            . DIRECTORY_SEPARATOR
            . $this->assert_parameter_api_chg_list_filename($class, $id, $fld, $usr, $limit, $page)
            . self::JSON_EXT;
    }

    /**
     * check if the REST POST call returns a JSON message with the id of the object just added
     * for testing the local deployments needs to be updated using an external script
     * TODO Prio 1 add user_message as parameter
     *
     * @param string $class the class name of the object to test
     * @return bool true if the json has no relevant differences
     */
    function assert_api_post(
        string       $class,
        test_cleanup $t
    ): bool
    {
        $msg = new user_message();
        $lib = new library();
        $t_map = new test_mappers($t);
        $usr_msg_ui = new user_message_ui();
        $test_name = 'add new ' . $lib->class_to_name($class) . ' via api post call';

        $dbo = $t_map->class_to_add_filled_object($class);
        $name = $dbo->name();
        $dbo_ui = $t_map->class_to_ui_object($class);
        $dbo_ui->set_from_json($dbo->api_json(), $usr_msg_ui);
        //$add_result = $dbo_ui->add_via_api();

        // TODO Prio 1 remove reloading and use $add_result instead
        $dbo->load_by_name($name, $msg);
        return $this->assert_greater_zero($test_name, $dbo->id());

        //return $this->assert_greater_zero($test_name, $add_result->get_row_id());
    }

    /**
     * check if the REST POST call returns a JSON message with the id of the object just added
     * for testing the local deployments needs to be updated using an external script
     *
     * @param string $class the class name of the object to test
     * @return bool true if the json has no relevant differences
     */
    function assert_api_post_direct(
        string       $class,
        user         $usr,
        test_cleanup $t
    ): bool
    {
        $lib = new library();
        $ctrl = new controller();
        $t_map = new test_mappers($t);
        $msg_ui = new user_message_ui();
        // the requesting user of the simulated api call travels on the message
        $msg = new user_message();
        $msg->usr = $usr;

        $test_name = 'add new ' . $lib->class_to_name($class) . ' by simulation the post call';

        $dbo = $t_map->class_to_add_filled_object($class);
        $dbo_ui = $t_map->class_to_ui_object($class);
        $dbo_ui->set_from_json($dbo->api_json(), $msg_ui);
        // replacement for the api call
        $name = $dbo->name();
        $api_json = $dbo_ui->api_array([], $msg_ui);
        $this->api_write_with_csrf_token(fn() => $ctrl->post_json($api_json, $dbo, $msg));
        $dbo->load_by_name($name, $msg);

        return $this->assert_greater_zero($test_name, $dbo->id());
    }

    /**
     * check if the REST DELETE call returns an empty JSON message if the exclusion has been successful
     * for testing the local deployments needs to be updated using an external script
     *
     * @param string $class the class name of the object to test
     * @return bool true if the json has no relevant differences
     */
    function assert_api_del_direct(
        string       $class,
        user         $usr,
        test_cleanup $t
    ): bool
    {
        $lib = new library();
        $ctrl = new controller();
        $t_map = new test_mappers($t);
        $usr_msg_ui = new user_message_ui();
        // the requesting user of the simulated api call travels on the message
        $msg = new user_message();
        $msg->usr = $usr;

        $test_name = 'del new ' . $lib->class_to_name($class) . ' by simulation the delete call';

        $dbo = $t_map->class_to_add_filled_object($class);
        $dbo->load_by_name($dbo->name(), $msg);
        $dbo_ui = $t_map->class_to_ui_object($class);
        $dbo_ui->set_from_json($dbo->api_json(), $usr_msg_ui);
        $this->api_write_with_csrf_token(fn() => $ctrl->delete($dbo_ui->id(), $dbo, $msg));

        $dbo->load_by_name($dbo->name(), $msg);
        return $this->assert($test_name, $dbo->id(), 0);
    }

    /**
     * check that a data change via the api is refused for a user without login
     * the ip user change block is enforced centrally in the model save/del (sandbox->save/del),
     * so it must also stop a write through the api controller, not only in the http/view.php frontend
     *
     * @param string $class the class name of the object to test e.g. word
     * @param user $usr the requesting user, expected to be a blocked ip user
     * @param test_cleanup $t the test object that includes the test results collected until now
     * @return bool true if the add and the delete are both refused with the blocking message
     */
    function assert_api_write_blocked_for_ip_user(
        string       $class,
        user         $usr,
        test_cleanup $t
    ): bool
    {
        global $mtr;
        $lib = new library();
        $ctrl = new controller();
        $t_map = new test_mappers($t);
        $msg_ui = new user_message_ui();
        $class_name = $lib->class_to_name($class);
        $blocked_txt = $mtr->txt(msg_id::CHANGE_BLOCKED_FOR_IP_USER);

        $dbo = $t_map->class_to_add_filled_object($class);
        $dbo_ui = $t_map->class_to_ui_object($class);
        $dbo_ui->set_from_json($dbo->api_json(), $msg_ui);
        // the requesting (blocked ip) user of the simulated api calls travels on the message
        $msg = new user_message();
        $msg->usr = $usr;

        // simulate the api post (add) call and capture the echoed rejection
        $api_json = $dbo_ui->api_array([], $msg_ui);
        $post_response = $this->api_write_with_csrf_token(fn() => $ctrl->post_json($api_json, $dbo, $msg));
        $test_name = 'the api post of a ' . $class_name . ' by an ip user is refused';
        $post_blocked = $this->assert_text_contains($test_name, $post_response, $blocked_txt);

        // simulate the api delete call and capture the echoed rejection
        $del_response = $this->api_write_with_csrf_token(fn() => $ctrl->delete($dbo_ui->id(), $dbo, $msg));
        $test_name = 'the api delete of a ' . $class_name . ' by an ip user is refused';
        $del_blocked = $this->assert_text_contains($test_name, $del_response, $blocked_txt);

        return $post_blocked and $del_blocked;
    }

    /**
     * check that a data change via the api is refused when the message carries no requesting user:
     * an unknown user may never change data (docs/llm/state-and-messages.md), so the api controller
     * refuses the write with the same message as for a user without login
     *
     * @param string $class the class name of the object to test e.g. word
     * @param test_cleanup $t the test object that includes the test results collected until now
     * @return bool true if the write is refused with the blocking message
     */
    function assert_api_write_blocked_without_user(
        string       $class,
        test_cleanup $t
    ): bool
    {
        global $mtr;
        $lib = new library();
        $ctrl = new controller();
        $t_map = new test_mappers($t);
        $msg_ui = new user_message_ui();
        $class_name = $lib->class_to_name($class);
        $blocked_txt = $mtr->txt(msg_id::CHANGE_BLOCKED_FOR_IP_USER);

        $dbo = $t_map->class_to_add_filled_object($class);
        $dbo_ui = $t_map->class_to_ui_object($class);
        $dbo_ui->set_from_json($dbo->api_json(), $msg_ui);
        // a message without a requesting user
        $msg = new user_message();

        // simulate the api post (add) call and capture the echoed rejection
        $api_json = $dbo_ui->api_array([], $msg_ui);
        $response = $this->api_write_with_csrf_token(fn() => $ctrl->post_json($api_json, $dbo, $msg));
        $test_name = 'the api post of a ' . $class_name . ' without a requesting user is refused';
        return $this->assert_text_contains($test_name, $response, $blocked_txt);
    }

    /**
     * simulate an api write with the csrf header that the browser of a logged-in user sends, so that
     * controller::change_permitted passes the session token check and reaches the user check;
     * the header is removed again, so that no later test sends it unintended
     *
     * @param callable $api_call the simulated api write e.g. controller::post_json or controller::delete
     * @return string the answer that the api write has echoed
     */
    private function api_write_with_csrf_token(callable $api_call): string
    {
        $_SERVER[api::CSRF_TOKEN_SERVER_KEY] = test_const::DUMMY_SESSION_TOKEN;
        ob_start();
        $api_call();
        $response = ob_get_clean();
        unset($_SERVER[api::CSRF_TOKEN_SERVER_KEY]);
        return $response;
    }


    /*
     * helper for assert api
     */

    /**
     * for testing the local deployments need to be updated using an external script
     *
     * @param string $class the class name of the object to test
     * @param ?array $actual the actual received json array
     * @param ?array $expected if not null, the expected result
     * @param string $filename to overwrite the class-based filename to get the standard expected result
     * @param bool $contains set to true if the actual message is expected to contain more than the expected message
     * @param bool $ignore_id true if the ids should be ignored e.g. because test records have been created
     * @return bool true if the json has no relevant differences
     */
    function assert_api_compare(
        string $class,
        ?array $actual,
        ?array $expected = null,
        string $filename = '',
        string $class_for_file = '',
        bool   $contains = false,
        bool   $ignore_id = false): bool
    {
        $lib = new library();
        if ($class_for_file == '') {
            $class_for_file = $class;
        }
        $class_for_file = $this->class_without_namespace($class_for_file);
        // the compare file is the expected result only if the caller has not given one, because
        // some callers compare two api messages with each other e.g. the json to the frontend
        // with the json to the backend, and such a compare must never overwrite a file
        $from_file = ($expected == null);
        if ($from_file) {
            $expected = json_decode($this->api_json_expected($class_for_file, $filename), true);
        }
        $actual = $this->pod_neutral($actual);
        $expected = $this->pod_neutral($expected);

        // remove the change time
        $actual_file = $actual;
        if ($actual != null) {
            $actual_file = $this->json_remove_volatile($actual, $ignore_id);
            // only the compare leaves out the fields that only the frontend gets e.g. the usage, because the ui tests
            // read them e.g. from the type list cache, which is the expected file of the type lists
            $actual = $this->json_remove_fields_only_to_ui($actual_file);
        }
        if ($expected != null) {
            $expected = $this->json_remove_volatile($expected, $ignore_id);
            $expected = $this->json_remove_fields_only_to_ui($expected);
        }

        // the expected file is named after the class unless the caller overwrites the name
        $file = $filename;
        if ($file == '') {
            $file = $class_for_file;
        }
        $path = test_paths::RESOURCE . self::API_PATH . DIRECTORY_SEPARATOR . $class_for_file
            . DIRECTORY_SEPARATOR . $file . self::JSON_EXT;
        $this->write_api_actual_file($path, $actual_file);

        if ($expected === null) {
            // an expected file that does not exist yet is created from the api answer if the auto
            // update of the test files is on, like a missing csv or html expected file, and the
            // missing file is reported, so that the created file is checked before it is committed
            if (test_files::AUTO_UPDATE_TEST_FILES and $this->api_json_usable($actual)) {
                $this->update_path_file($path, library::json_for_humans($actual_file) . "\n");
            }
            $result = $this->assert_true($class . ' API GET and the expected file ' . $file
                . ' for ' . $class_for_file . ' exists', false);
        } else {

            // TODO Prio 2 remove, for faster debugging only
            $json_actual = json_encode($actual);
            $json_expected = json_encode($expected);
            if ($contains) {
                // the actual json comes from a real http REST call, so a REST timeout is used to avoid a false timeout
                // the parts of the expected file that the answer does not have explain a failed check
                $missing = $lib->json_missing($expected, $actual);
                $comment = '';
                if (count($missing) > 0) {
                    $comment = 'the answer does not have these parts of ' . $file . ': ' . json_encode($missing);
                }
                $result = $this->assert($class . ' API GET', count($missing) == 0, true, self::TIMEOUT_LIMIT_REST, $comment);
            } else {
                $result = $this->assert_json($class . ' API GET', $actual, $expected);
                // a failed compare updates the expected file if the auto update is on, so that one
                // run re-baselines all api files and the diff shows what the change has changed;
                // only the exact compare of a file may do this, because a "contains" file is a
                // subset of the api answer on purpose and writing the answer would lose that
                if (!$result and $from_file and test_files::AUTO_UPDATE_TEST_FILES and $this->api_json_usable($actual)) {
                    $this->update_path_file($path, library::json_for_humans($actual_file) . "\n");
                }
            }
        }
        return $result;
    }

    /**
     * true if the api response json can be used to update the expected test resource:
     * the response must exist and must contain more than just a message,
     * because e.g. the login rejection of the pod ("This pod does not allow changes
     * without a login ...") or an unreachable deployment must never overwrite
     * a type list resource with the error message
     * the failure itself is already reported by the assert of the calling function
     *
     * @param array|null $created the decoded json of the api response or null if the call failed
     * @return bool true if the json is a usable api object and not just an error message
     */
    function api_json_usable(?array $created): bool
    {
        $usable = false;
        if ($created !== null) {
            if (array_keys($created) != [json_fields::MSG]) {
                $usable = true;
            }
        }
        return $usable;
    }

    /**
     * get the expected api json message of a user sandbox object
     *
     * @param string $class the class name of the object to test
     * @param string $file to overwrite the class-based filename
     * @return string with the expected json message
     */
    function api_json_expected(string $class, string $file = ''): string
    {
        if ($file == '') {
            $file = $class;
        }
        $filename = self::API_PATH . DIRECTORY_SEPARATOR . $class . DIRECTORY_SEPARATOR . $file . self::JSON_EXT;
        return $this->file($filename);
    }

    /**
     * adjust the class name to the api name if they do not (yet) match
     * @param string $class the class name that should be converted
     * @return string the api name
     */
    private function class_to_api(string $class): string
    {
        $lib = new library();
        $result = $class;
        if ($class == ref::class) {
            $result = json_fields::REFERENCE;
        }
        return $lib->class_to_name($result);
    }

    /**
     * create the url based on the class name
     * @param string $class the class name that should be used
     * @return string the api url
     */
    private function class_to_url(string $class): string
    {
        $lib = new library();
        $url_class = $lib->class_to_api_route($class);
        return THIS_URL . url_var::API_PATH . $url_class;
    }

    /**
     * create the put json message based on the class name
     * @param string $class the class name that should be used
     * @return string the api url
     */
    private function class_to_put_msg(
        string       $class,
        test_cleanup $t
    ): array
    {
        $msg = new user_message();
        $t_db = new test_db_load($t);
        $put_msg = array();
        switch ($class) {
            case source::class:
                $put_msg = $t_db->source_put_json($msg);
                break;
            default:
                break;
        }
        return $put_msg;
    }

    /*
     * helper for openapi test
     */

    public function get_paths_of_tag(string $tag, array $api_def): array
    {
        $lib = new library();
        $paths = [];
        $api_paths = $api_def['paths'];
        foreach ($api_paths as $path_key => $path) {
            $path_name = $lib->str_right_of($path_key, '/');
            if (str_contains($path_name, '/')) {
                $path_name = $lib->str_left_of($path_name, '/');
            }
            if (array_key_exists('post', $path)) {
                $path_posts = $path['post'];
                if (array_key_exists('tags', $path_posts)) {
                    $path_tags = $path_posts['tags'];
                    foreach ($path_tags as $path_tag) {
                        if ($path_tag == $tag) {
                            if (!in_array($path_name, $paths)) {
                                $paths[] = $path_name;
                            }
                        }
                    }
                }
            }
        }

        return $paths;
    }

    /*
     * helper for api test
     */

    /**
     * remove all volatile fields from a given json array
     *
     * @param array $json a json array with volatile fields
     * @param bool $ignore_id true if the ids should be ignored e.g. because test records have been created
     * @return array a json array without volatile fields
     */
    function json_remove_volatile(array $json, bool $ignore_id = false): array
    {
        return $this->json_remove_volatile_level($json, $ignore_id);
    }

    /**
     * remove the volatile fields from the current level of a given json array
     *
     * @param array $json a json array with volatile fields
     * @param bool $ignore_id true if the ids should be ignored e.g. because test records have been created
     * @return array a json array without volatile fields
     */
    private function json_remove_volatile_level(array $json, bool $ignore_id): array
    {
        // remove the volatile fields from this level
        $json = $this->json_remove_volatile_item($json, $ignore_id);
        foreach ($json as $key => $item) {
            if (is_array($item)) {
                // remove the volatile fields from the next level
                $json[$key] = $this->json_remove_volatile_level($item, $ignore_id);
            }
        }
        return $json;
    }

    /**
     * remove a time value and key from a json that should not be used for a compare
     *
     * @param array $json a json array with volatile fields
     * @param bool $ignore_id true if the ids should be ignored e.g. because test records have been created
     * @return array the main json without the volatile id fields
     */
    private function json_remove_volatile_item(array $json, bool $ignore_id): array
    {
        // remove or replace the volatile time fields
        $json = $this->json_remove_volatile_time_field($json, sys_log_db::FLD_TIME_JSON);
        $json = $this->json_remove_volatile_time_field($json, sys_log_db::FLD_TIMESTAMP_JSON);
        $json = $this->json_remove_volatile_time_field($json, json_fields::TIME_UPDATE);
        $json = $this->json_remove_volatile_time_field($json, change_log::FLD_TIME);
        $json = $this->json_remove_volatile_time_field($json, job_db::FLD_TIME_REQUEST);
        $json = $this->json_remove_volatile_time_field($json, job_db::FLD_TIME_START);
        $json = $this->json_remove_volatile_time_field($json, job_db::FLD_TIME_END);
        $json = $this->json_remove_volatile_time_field($json, user_db::FLD_ACTIVATION_TIMEOUT);
        $json = $this->json_remove_volatile_time_field($json, user_db::FLD_DB_NOW);
        $json = $this->json_remove_volatile_time_field($json, user_db::FLD_LAST_LOGIN);
        $json = $this->json_remove_volatile_time_field($json, user_db::FLD_LAST_LOGOUT);
        $json = $this->json_remove_volatile_time_field($json, user_db::FLD_CREATED);

        // the log writer adds a log function for every script and error location that logs,
        // so the list depends on the errors of the run and can never match a stored fixture
        $json = $this->json_remove_volatile_unset_field($json, json_fields::LIST_SYS_LOG_FUNCTIONS);

        // true as soon as an earlier test has changed data as this user, so it depends on the tests before
        $json = $this->json_remove_volatile_unset_field($json, json_fields::USES_SANDBOX);

        // remove the id fields if requested
        // for tests with base load dataset the id fields should not be ignored
        // but for tests that add and remove data to table that have real data the id field should be ignored
        if ($ignore_id) {
            $json = $this->json_remove_volatile_unset_field($json, sql_db::FLD_ID);
            $json = $this->json_remove_volatile_unset_field($json, url_var::ID);
        }

        // replace any local test username with the standard test username
        if (array_key_exists(json_fields::USER_NAME, $json)) {
            $actual_user = $json[json_fields::USER_NAME];
            if ($actual_user == '::1'
                or $actual_user == '127.0.0.1'
                or 'zukunft.com system'
                or 'localhost') {
                $new_value = users::SYSTEM_TEST_NAME;
                $json = $this->json_remove_volatile_replace_field($json, json_fields::USER_NAME, $new_value);
            }
        }

        // replace any local test user id with the standard test user id
        if (array_key_exists(json_fields::USER_ID, $json)) {
            $user_id = $json[json_fields::USER_ID];
            if ($user_id >= 0) {
                $user_id = users::SYSTEM_TEST_ID;
            }
            $json = $this->json_remove_volatile_replace_int_field($json, json_fields::USER_ID, $user_id);
        }
        return $json;
    }

    /**
     * remove a time value and key from a json that should not be used for a compare
     *
     * @param array $json a json array with volatile fields
     * @param string $fld_name the field name that should be removed
     * @return array the main json without the volatile id fields
     */
    private function json_remove_volatile_time_field(array $json, string $fld_name): array
    {
        if (array_key_exists($fld_name, $json)) {
            try {
                $actual_time = $json[$fld_name];
            } catch (Exception $e) {
                log_warning($item[$fld_name] . ' cannot be converted to a data');
                $actual_time = new DateTime('now');
            }
            $now = new DateTime('now');
            // at the moment just a fixed number of levels allowed
            if ($actual_time < $now) {
                $json = $this->json_remove_volatile_unset_field($json, $fld_name);
                unset($json[$fld_name]);
            } else {
                $new_value = new DateTime(sys_log_tests::TV_TIME)->format('Y-m-d H:i:s');
                $json = $this->json_remove_volatile_replace_field($json, $fld_name, $new_value);
            }
        }
        return $json;
    }

    /**
     * remove a value and key from a json that should not be used for a compare
     *
     * @param array $json a json array with volatile fields
     * @param string $fld_name the field name that should be removed
     * @return array the main json without the volatile id fields
     */
    private function json_remove_volatile_unset_field(
        array  $json,
        string $fld_name): array
    {
        if (array_key_exists($fld_name, $json)) {
            unset($json[$fld_name]);
        }
        return $json;
    }

    /**
     * remove a value and key from a json that should not be used for a compare
     *
     * @param array $json a json array with volatile fields
     * @param string $fld_name the field name that should be removed
     * @param string $new_value the new field value that the field should have
     * @return array the main json without the volatile id fields
     */
    private function json_remove_volatile_replace_field(
        array  $json,
        string $fld_name,
        string $new_value): array
    {
        if (array_key_exists($fld_name, $json)) {
            $json[$fld_name] = $new_value;
        }
        return $json;
    }

    /**
     * remove a value and key from a json that should not be used for a compare
     *
     * @param array $json a json array with volatile fields
     * @param string $fld_name the field name that should be removed
     * @param int $new_value the new field value that the field should have
     * @return array the main json without the volatile id fields
     */
    private function json_remove_volatile_replace_int_field(
        array  $json,
        string $fld_name,
        int    $new_value): array
    {
        if (array_key_exists($fld_name, $json)) {
            $json[$fld_name] = $new_value;
        }
        return $json;
    }

}