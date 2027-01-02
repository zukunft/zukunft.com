<?php

/*

    shared/api.php - constants used for the backend to frontend api of zukunft.com
    --------------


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

    Copyright (c) 1995-2025 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\shared;

use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\views;

class api
{

    /*
     * URL
     */

    const string HOST_SAME = '/';
    // the static start page index.html in the docroot
    const string START_PAGE = self::HOST_SAME;

    // to select the configuration part that should be updated in the frontend e.g. all, frontend or user
    const string CONFIG_ALL = 'all';
    const string CONFIG_FRONTEND = 'frontend';
    const string CONFIG_USER = 'user';
    // the read only tree of config.yaml with its key order and tooltips (see cfg/helper/config_tree),
    // because the value list of all has neither the yaml order nor the nesting
    const string CONFIG_TREE = 'tree';

    // the url name of the main script that is used in combination with the host url
    const string SCRIPT_PATH_NAME = 'http' . DIRECTORY_SEPARATOR;
    const string SCRIPT_PATH = DIRECTORY_SEPARATOR . self::SCRIPT_PATH_NAME;
    const string SETTINGS_REL = DIRECTORY_SEPARATOR . 'settings';
    const string MAIN_SCRIPT_EXT = self::SCRIPT_PATH_NAME . 'view.php';
    const string MAIN_SCRIPT = self::SCRIPT_PATH . 'view.php';
    const string ABOUT_SCRIPT = self::SCRIPT_PATH . 'about.php';
    // shows a markdown document of /docs/ as html (see http/docs.php)
    const string DOCS_SCRIPT = self::SCRIPT_PATH . 'docs.php';
    // the server admin page has its own authentication (see http/server_admin.php)
    const string SERVER_ADMIN_SCRIPT = self::SCRIPT_PATH . 'server_admin.php';
    // creates the pdf of the posted data of the calculator editor (see http/calculator_pdf.php)
    const string CALCULATOR_PDF_SCRIPT = self::SCRIPT_PATH . 'calculator_pdf.php';
    // with the code id of the view, so that the url is the same on every pod; a page with the view cache writes the
    // id of its pod (see html_base::view_url)
    const string FIND_SCRIPT = self::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . views::WORD_FIND;
    const string LOGIN_SCRIPT = self::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . views::LOGIN;
    const string SIGNUP_SCRIPT = self::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . views::SIGNUP;
    const string LOGIN_ACTIVATE_SCRIPT = self::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . views::LOGIN_ACTIVATE;
    const string LOGOUT_SCRIPT = self::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . views::LOGOUT;
    const string RESET_SCRIPT = self::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . views::LOGIN_RESET;

    // the http header name of the per session anti csrf token that must be sent with every
    // api write call of a session (see server_guard::csrf_token_valid)
    const string CSRF_TOKEN_HEADER = 'X-CSRF-Token';
    // the key of the anti csrf header in the server vars of php, which is the header name in upper case with HTTP_
    const string CSRF_TOKEN_SERVER_KEY = 'HTTP_X_CSRF_TOKEN';
    // the http headers with which the own html frontend sends the pod secret of the .env and the id of the visitor
    // with each api call (see server_guard::from_own_frontend and rest_call::frontend_headers)
    const string POD_SECRET_HEADER = 'X-Zukunft-Pod-Secret';
    const string POD_SECRET_SERVER_KEY = 'HTTP_X_ZUKUNFT_POD_SECRET';
    const string POD_USER_HEADER = 'X-Zukunft-Pod-User';
    const string POD_USER_SERVER_KEY = 'HTTP_X_ZUKUNFT_POD_USER';
    // the http header with which a client asks for a status line of a slow api call before the answer
    // (see api_status), so that a client that does not read them gets the answer as before
    const string STATUS_HEADER = 'X-Zukunft-Status';
    const string STATUS_SERVER_KEY = 'HTTP_X_ZUKUNFT_STATUS';
    const string STATUS_REQUESTED = '1';
    // the http header that asks a proxy to pass each part of an answer at once e.g. the start of a slow page
    const string HEADER_NO_BUFFERING = 'X-Accel-Buffering: no';
    // the http headers of every api answer, sent with its first part, which is the first status line of a slow call
    const array ANSWER_HEADERS = [
        'Access-Control-Allow-Origin: *',
        'Content-Type: application/json; charset=' . def::ENCODING,
        'Access-Control-Allow-Methods: GET,POST,PUT,DELETE'
    ];
    // the http header that names if an api answer comes from the cache, sent only if def::DEBUG_API_CACHE is true
    const string CACHE_HEADER = 'X-Zukunft-Cache';
    const string CACHE_HIT = 'hit';
    const string CACHE_MISS = 'miss';

    // human-readable root-level forward scripts (nicer than /http/view.php?m=... for emails and sharing)
    const string LOGIN_FORWARD = DIRECTORY_SEPARATOR . 'login';
    const string SIGNUP_FORWARD = DIRECTORY_SEPARATOR . 'signup';
    const string LOGIN_ACTIVATE_FORWARD = DIRECTORY_SEPARATOR . 'login_activate';
    const string RESET_FORWARD = DIRECTORY_SEPARATOR . 'reset';
    const string LOGOUT_FORWARD = DIRECTORY_SEPARATOR . 'logout';
    const string FIND_FORWARD = DIRECTORY_SEPARATOR . 'find';
    // the code id of the view that each static forward page in the docroot opens, which is the same on every pod;
    // the test run writes the pages (see html_base::forward_page and base_ui_tests)
    const array FORWARD_VIEWS = [
        self::LOGIN_FORWARD => views::LOGIN,
        self::SIGNUP_FORWARD => views::SIGNUP,
        self::LOGIN_ACTIVATE_FORWARD => views::LOGIN_ACTIVATE,
        self::LOGOUT_FORWARD => views::LOGOUT,
        self::FIND_FORWARD => views::WORD_FIND,
        self::SETTINGS_REL => views::SYSTEM_CONFIG,
    ];
    const string URL_DEV = THIS_URL . api::MAIN_SCRIPT_EXT . url_var::PAR . url_var::MASK . url_var::EQ;

    // flag added at the end of a cached html page to tell the frontend
    // that a user specific refresh of the page is prepared in the background
    // and the frontend should poll for the updated page
    const string PAGE_REFRESH_FLAG = '<!-- page refresh coming -->';

    // invisible placeholder before the footer of every html page, so that a text replace
    // can add a user message to a html page loaded from the page cache;
    // the raw comment cannot be forged by user content, because all content is html escaped
    const string USER_MSG_PLACEHOLDER = '<!--usr_msg-->';

    // the css class that marks the user message notification of a page, so that the message
    // can be removed from the page before writing it to the html page cache
    // (see db_cache_page::strip_user_msg and html_base::CLASS_NOTIFICATION)
    const string USER_MSG_CLASS = 'notification-bar';


    /*
     * JSON
     */

    // json field names of the api json messages
    const string JSON_BODY = 'body';
    const string JSON_BODY_SYS_LOG = 'sys_log';

    // to include the objects that should be displayed in one api message
    const string JSON_WORD = 'word';
    const string JSON_TRIPLE = 'triple';

    //
    const string JSON_TYPE_API_CONFIG = 'api_config';
    const string JSON_TYPE_LISTS = 'type_lists';
    const string JSON_LIST_USER_PROFILES = 'user_profiles';
    const string JSON_LIST_PHRASE_TYPES = 'phrase_types';
    const string JSON_LIST_FORMULA_TYPES = 'formula_types';
    const string JSON_LIST_FORMULA_LINK_TYPES = 'formula_link_types';
    const string JSON_LIST_ELEMENT_TYPES = 'element_types';
    const string JSON_LIST_VIEW_TYPES = 'view_types';
    const string JSON_LIST_VIEW_STYLES = 'view_styles';
    const string JSON_LIST_VIEW_LINK_TYPES = 'view_link_types';
    const string JSON_LIST_VIEW_RELATION_TYPES = 'view_relation_types';
    const string JSON_LIST_COMPONENT_TYPES = 'component_types';

    const string JSON_LIST_COMPONENT_LINK_TYPES = 'component_link_types';
    const string JSON_LIST_COMPONENT_POSITION_TYPES = 'position_types';
    const string JSON_LIST_REF_TYPES = 'ref_types';
    const string JSON_LIST_SOURCE_TYPES = 'source_types';
    const string JSON_LIST_SHARE_TYPES = 'share_types';
    const string JSON_LIST_PROTECTION_TYPES = 'protection_types';
    const string JSON_LIST_LANGUAGES = 'languages';
    const string JSON_LIST_LANGUAGE_FORMS = 'language_forms';
    const string JSON_LIST_SYS_LOG_LEVELS = 'sys_log_levels';
    const string JSON_LIST_SYS_LOG_STATUUS = 'sys_log_statuum';
    const string JSON_LIST_JOB_TYPES = 'job_types';
    const string JSON_LIST_JOB_STATUUS = 'job_statuum';
    const string JSON_LIST_CHANGE_LOG_ACTIONS = 'change_action_list';
    const string JSON_LIST_CHANGE_LOG_TABLES = 'change_table_list';
    const string JSON_LIST_CHANGE_LOG_FIELDS = 'change_field_list';
    const string JSON_LIST_VERBS = 'verbs';
    const string JSON_LIST_SYSTEM_VIEWS = 'system_views';
    const string JSON_LIST_SYSTEM_PHRASES = 'system_phrases';
    const string JSON_LIST_SYSTEM_FORMULAS = 'system_formulas';
    const string JSON_LIST_PHRASE_IDS = 'phrase_ids';
    // the phrases that a result of the phrase_ids may have at most, e.g. the context of the results of a table
    const string JSON_LIST_CONTEXT_IDS = 'context_ids';
    // the page of a value or result list answer, starting with 0, which the answer fills up to the row limit of the backend
    const string JSON_LIST_PAGE = 'page';


    /*
     * fields
     */

    // TODO Prio 2 review
    // to include the objects that should be displayed in one api message
    const string API_WORD = 'word';
    const string API_TRIPLE = 'triple';

    const string DSP_COMPONENT_ADD = "component_add";
    const string DSP_COMPONENT_EDIT = "component_edit";
    const string DSP_COMPONENT_DEL = "component_del";
    const string DSP_COMPONENT_LINK = "component_link";
    const string DSP_COMPONENT_UNLINK = "component_unlink";

    /**
     * check if an api message is fine
     * @param array $api_msg the complete api message including the header and in some cases several body parts
     * @param string $body_key to select a body part of the api message
     * @return array the message body if everything has been fine or an empty array
     */
    function check_api_msg(array $api_msg, string $body_key = api::JSON_BODY): array
    {
        $msg_ok = true;
        $body = array();
        // TODO Prio 2 check transfer time
        // TODO Prio 1 check if version matches
        if ($msg_ok) {
            if (array_key_exists($body_key, $api_msg)) {
                $body = $api_msg[$body_key];
            } elseif (array_is_list($api_msg)) {
                // a list api e.g. wordList sends the json list of the objects without header
                $body = $api_msg;
            } elseif (array_key_exists(json_fields::MSG, $api_msg)) {
                // the error answer of controller::get_response has no header, and the caller shows its text
                $body = $api_msg;
            } elseif (array_key_exists(url_var::ID, $api_msg)
                and array_diff(array_keys($api_msg), [url_var::ID, json_fields::API_TIME]) == []) {
                // the answer of a saved change has only the id and no header (controller::curl_response)
                $body = $api_msg;
            } else {
                // TODO Prio 3 activate next line and avoid these cases
                // $msg_ok = false;
                $body = $api_msg;
                log_warning('message header missing in api message');
            }
        }
        if ($msg_ok) {
            return $body;
        } else {
            return array();
        }
    }

    /**
     * create the base url
     *
     * @param string $class the name of the class that should be requested from the backend
     * @return string the base url for the backend request
     */
    function class_to_url(string $class): string
    {
        $lib = new library();
        $class = $lib->class_to_name($class);
        return THIS_URL . url_var::API_PATH . $lib->camelize_ex_1($class);
    }

}
