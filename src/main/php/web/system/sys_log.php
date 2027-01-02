<?php

/*

    web/system/sys_log.php - create the html code to display on system log entry
    ----------------------

    This file is part of the frontend of zukunft.com - calc with words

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

namespace Zukunft\ZukunftCom\main\php\web\system;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::LOG . 'log.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::USER . 'user.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::SHARED_CONST . 'rest_ctrl.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_ENUM . 'sys_log_statuum.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'library.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\log\log;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use DateTimeInterface;
use DateTime;

class sys_log extends log
{

    /*
     * object vars
     */

    public ?DateTime $log_time = null;
    public int $user_id = 0;
    public ?int $function_id = null;
    private ?string $trace = null;
    public ?int $level_id = null;
    public ?DateTime $update_time = null;
    public ?string $description = null;
    // TODO Prio 2 use a simple user object instead of the id
    // the user or user group who is supposed to fix the issue
    public ?int $solver_id = null;
    // the solver name transported in the api message so the frontend needs no db lookup to show it
    public ?string $solver_name = null;
    public ?int $status_id = null;


    /*
     * set and get
     */

    /**
     * set the vars of this system log html object base on the api json array
     * @param array $json_array an api json message including the api message header
     * @param user_message $msg OK or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        $lib = new library();
        parent::api_mapper($json_array, $msg);
        if (array_key_exists(json_fields::TIME, $json_array)) {
            $this->log_time = $lib->get_datetime($json_array[json_fields::TIME]);
        }
        if (array_key_exists(json_fields::USER_ID, $json_array)) {
            if (is_numeric($json_array[json_fields::USER_ID])) {
                $this->user_id = $json_array[json_fields::USER_ID];
            } else {
                // TODO Prio 1 create the user object based of the json message
                $this->user_id = 0;
            }
        } else {
            $this->user_id = 0;
        }
        if (array_key_exists(json_fields::FUNCTION_ID, $json_array)) {
            $this->set_function_id($json_array[json_fields::FUNCTION_ID]);
        }
        if (array_key_exists(json_fields::TRACE, $json_array)) {
            $this->set_trace($json_array[json_fields::TRACE]);
        }
        if (array_key_exists(json_fields::TYPE, $json_array)) {
            $this->level_id = $json_array[json_fields::TYPE];
        }
        if (array_key_exists(json_fields::TIME_UPDATE, $json_array)) {
            $this->update_time = $lib->get_datetime($json_array[json_fields::TIME_UPDATE]);
        }
        if (array_key_exists(json_fields::TEXT, $json_array)) {
            $this->text = $json_array[json_fields::TEXT];
        }
        if (array_key_exists(json_fields::DESCRIPTION, $json_array)) {
            $this->description = $json_array[json_fields::DESCRIPTION];
        }
        if (array_key_exists(json_fields::SOLVER, $json_array)) {
            if (is_numeric($json_array[json_fields::SOLVER])) {
                $this->set_solver_id($json_array[json_fields::SOLVER]);
            } else {
                $this->set_solver_id(0);
            }
        } else {
            $this->set_solver_id(0);
        }
        if (array_key_exists(json_fields::SOLVER_NAME, $json_array)) {
            $this->solver_name = $json_array[json_fields::SOLVER_NAME];
        }
        if (array_key_exists(json_fields::STATUS, $json_array)) {
            $this->status_id = $json_array[json_fields::STATUS];
        }

        return $msg->is_ok();
    }

    function set_trace(string $trace): void
    {
        $this->trace = $trace;
    }

    function trace(): string
    {
        return $this->trace;
    }

    function set_function_id(string $function_id): void
    {
        $this->function_id = $function_id;
    }

    function prg_part(): string
    {
        return $this->function_id;
    }

    function set_solver_id(int|null $solver_id): void
    {
        $this->solver_id = $solver_id;
    }

    function owner_id(): int|null
    {
        return $this->solver_id;
    }


    /*
     * interface
     */

    /**
     * @return array the json message array to send the updated data to the backend
     * an array is used (instead of a string) to enable combinations of api_array($msg) calls
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = parent::api_array($typ_lst, $msg);
        $vars[json_fields::TIME] = $this->time?->format(DateTimeInterface::ATOM);
        if ($this->user_id() > 0) {
            $vars[json_fields::USER_ID] = $this->user_id();
        }
        if ($this->function_id != null) {
            $vars[json_fields::FUNCTION_ID] = $this->function_id;
        }
        if ($this->trace != null) {
            $vars[json_fields::TRACE] = $this->trace;
        }
        if ($this->level_id != null) {
            $vars[json_fields::TYPE] = $this->level_id;
        }

        if ($this->update_time != null) {
            $vars[json_fields::TIME_UPDATE] = $this->update_time?->format(DateTimeInterface::ATOM);
        }
        if ($this->text != null) {
            $vars[json_fields::TEXT] = $this->text();
        }
        if ($this->description != null) {
            $vars[json_fields::DESCRIPTION] = $this->description;
        }
        if ($this->solver_id > 0) {
            $vars[json_fields::SOLVER] = $this->solver_id;
        }
        if ($this->solver_name != null && $this->solver_name != '') {
            $vars[json_fields::SOLVER_NAME] = $this->solver_name;
        }
        $vars[json_fields::STATUS] = $this->status();
        return $vars;
    }


    /*
     * display
     */

    /**
     * one user table entry
     * @returns string the html code to show one system log entry for non admin users
     */
    function display(): string
    {
        $html = new html_base();
        $row = '';
        // TODO Prio 2 replace with the user date format setting,
        //      which can also be the local system setting
        //      or the pod setting
        $row .= $html->td($this->time()->format('Y-m-d H:i:s'));
        // the user name is user-controlled, so it is escaped like the log text (stored xss)
        $row .= $html->td($html->esc($this->user_text()));
        // the log text can embed request-derived strings (e.g. a blocked url), so escape it before
        // it is rendered into the admin error-log page (stored xss otherwise, see html_base::td)
        $row .= $html->td($html->esc($this->text()));
        $row .= $html->td($html->esc($this->owner_text()));
        $row .= $html->td($html->esc($this->status_text()));
        return $html->tr($row);
    }

    /**
     * one system log error as an overview page
     * @return string
     */
    function page_view(): string
    {
        $result = "";
        $html = new html_base();

        $result .= $html->dsp_text_h2("Status of error #"
            . $this->id() . ': ' . $this->status_text());
        // escape the request-derived log fields before they reach the html body (stored xss)
        $result .= '"' . $html->esc($this->text()) . '" <br>';
        if ($this->description <> 'NULL') {
            $result .= '"' . $html->esc($this->description) . '" <br>';
        }
        $result .= '<br>';
        $result .= 'Program trace:<br>';
        $result .= $html->esc($this->trace()) . ' ';
        //echo "<style color=green>OK</style>" .$test_text;
        //echo "<style color=red>Error</style>".$test_text;

        return $result;
    }

    /**
     * display a sys_log with a link to the main page for the sys_log
     * @param array $url_arr the url vars of the calling page for the back link of the close link
     * @param string $style the CSS style that should be used
     * @returns string the html code to show one system log entry for admin users
     */
    function display_admin(user $usr, array $url_arr = [], string $style = ''): string
    {
        global $mtr, $ui_sys;

        $html = new html_base();
        $row = '';
        // TODO Prio 2 replace with the user date format setting,
        //      which can also be the local system setting
        //      or the pod setting
        $row .= $html->td($this->time()->format(DateTimeInterface::ATOM));
        // escape the user-controlled name and the request-derived log fields (stored xss)
        // TODO Prio 2 show the user name instead of the id
        $row .= $html->td($html->esc($this->user_name()));
        $row .= $html->td($html->esc($this->text()));
        $row .= $html->td($html->esc($this->trace()));
        $row .= $html->td($html->esc($this->prg_part()));
        $row .= $html->td($html->esc($this->owner_text()));
        $row .= $html->td($html->esc($this->status_text()));
        if ($usr->is_admin() or $usr->is_system()) {
            $par_status = rest_ctrl::PAR_LOG_STATUS . '=' . $ui_sys->typ_lst_cache->sys_log_sta->id(sys_log_statuum::CLOSED);
            // error_update acts on a plain get, so the link carries the anti-csrf token (see request_token_valid)
            $url = $html->url_with_token($html->url_back(views::ERROR_UPDATE, $this->id, $url_arr, $par_status));
            $row .= $html->td($html->ref($url, $mtr->txt(msg_id::CLOSE)));
        }
        return $html->tr($row);
    }

    /**
     * @returns string the html code to show the table header for system log entries and non admin users
     */
    function header(): string
    {
        $html = new html_base();
        // TODO Prio 2 replace with language specific headers
        $result = $html->th('creation time');
        $result .= $html->th('user');
        $result .= $html->th('issue description');
        $result .= $html->th('owner');
        $result .= $html->th('status');
        return $html->tr($result);
    }

    /**
     * @returns string the html code to show the table header for system log entries and admin users
     */
    function header_admin(): string
    {
        $html = new html_base();
        // TODO Prio 2 replace with language specific headers
        $result = $html->th('creation time');
        $result .= $html->th('user');
        $result .= $html->th('issue description');
        $result .= $html->th('trace');
        $result .= $html->th('program part');
        $result .= $html->th('owner');
        $result .= $html->th('status');
        return $html->tr($result);
    }

    /**
     * @param user|null $usr e.g. an admin user to allow closing the system log entry
     * @param array $url_arr the url vars of the calling page for the back link of the close link
     */
    function get_html(user_message $msg, ?user $usr = null, array $url_arr = []): string
    {
        global $mtr, $ui_sys;

        $html = new html_base();
        $row_text = $html->td($this->time->format(DateTimeInterface::ATOM));
        // escape the user-controlled names and the request-derived log fields (stored xss); the
        // sys_log text/description/trace embed strings from log_err/log_warning (e.g. a blocked url)
        if ($this->user_id() > 0) {
            $row_text .= $html->td($html->esc($this->user_name() ?? $this->user($msg)->name()));
        } else {
            $row_text .= $html->td();
        }
        $row_text .= $html->td($html->esc($this->text));
        $row_text .= $html->td($html->esc($this->description));
        $row_text .= $html->td($html->esc($this->trace));
        $row_text .= $html->td($html->esc($this->function_id));
        if ($this->owner_id() > 0) {
            $row_text .= $html->td($html->esc($this->owner_name($msg)));
        } else {
            $row_text .= $html->td();
        }
        $row_text .= $html->td($html->esc($this->status_name()));
        if ($usr != null) {
            if ($usr->is_admin() or $usr->is_system()) {
                $par_status = rest_ctrl::PAR_LOG_STATUS . '=' . $ui_sys->typ_lst_cache->sys_log_sta->id(sys_log_statuum::CLOSED);
                // error_update acts on a plain get, so the link carries the anti-csrf token (see request_token_valid)
                $url = $html->url_with_token($html->url_back(views::ERROR_UPDATE, $this->id, $url_arr, $par_status));
                $row_text .= $html->td($html->ref($url, $mtr->txt(msg_id::CLOSE)));
            }
        }

        return $html->tr($row_text);
    }

    function user(user_message $msg): user
    {
        $usr = new user();
        $usr->load_by_id($this->user_id, $msg);
        return $usr;
    }

    function owner(user_message $msg): user
    {
        $usr = new user();
        $usr->load_by_id($this->owner_id(), $msg);
        return $usr;
    }

    /** the owner (solver) name to show; the name from the api message, else a db lookup by id */
    function owner_name(user_message $msg): string
    {
        if ($this->solver_name !== null && $this->solver_name !== '') {
            return $this->solver_name;
        }
        return $this->owner($msg)->name();
    }

    // TODO Prio 2 review
    function status_name(): string
    {
        return '"' . $this->status . '"';
    }

    /**
     * @return string empty, because a log entry has no name, so e.g. the page title shows only the view name
     */
    function name(): string
    {
        return '';
    }


    /*
     * internal helper
     */

    /**
     * @return string the name of the user who has caused the entry as sent by the api or the id if the name is missing
     */
    private function user_text(): string
    {
        $result = $this->user_name() ?? '';
        if ($result == '') {
            $result = (string)$this->user_id();
        }
        return $result;
    }

    /**
     * the owner (solver) for a table cell without a database lookup, unlike owner_name
     * @return string the name of the owner as sent by the api, the id if the name is missing or empty without an owner
     */
    private function owner_text(): string
    {
        $result = $this->solver_name ?? '';
        if ($result == '' and ($this->owner_id() ?? 0) > 0) {
            $result = (string)$this->owner_id();
        }
        return $result;
    }

    /**
     * @return string the name of the status e.g. "new" or the id if the status is not in the type cache
     */
    private function status_text(): string
    {
        global $ui_sys;
        $result = $ui_sys?->typ_lst_cache?->sys_log_sta?->name($this->status()) ?? '';
        if ($result == '') {
            $result = (string)$this->status();
        }
        return $result;
    }

}
