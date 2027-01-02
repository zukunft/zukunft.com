<?php

/*

    web/user/user_message.php - messages created by the frontend for the user
    -------------------------

    $msg is the suggested var name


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

namespace Zukunft\ZukunftCom\main\php\web\user;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_HELPER . 'Message.php';
include_once html_paths::SHARED_HELPER . 'Translator.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

class user_message extends Message
{

    // array of the messages that should be shown to the user to explain the result of a process
    private array $txt;
    // array of informational messages shown even when is_ok() is true
    private array $info;
    // array of informational messages as safe html e.g. the missing suggestions of the add word view
    private array $info_html;
    // array of the confirmations of the writes that have succeeded as safe html e.g. with a link to the saved value,
    // which are shown also below an issue of the same request, because the writes are done
    private array $done_html;
    // the prime database row that has caused the user message
    private int|string $db_row_id;

    public ?user $usr;
    // the code id of the language of the page url (url_var::LANGUAGE) for the api calls; null if the url names none
    public ?string $lan = null;

    // a list of solutions suggested by the program
    //private user_actions $actions;

    /**
     * assumes that normally everything is fine
     * @param string $txt an initial message text
     *                         if this text is not empty it is assumed that something went wrong
     */
    function __construct(?user $usr = null, string $txt = '')
    {
        parent::__construct();
        $this->txt = [];
        $this->info = [];
        $this->info_html = [];
        $this->done_html = [];
        if ($txt !== '') {
            $this->txt[] = $txt;
            $this->set_not_ok();
        }
        $this->db_row_id = 0;
        $this->usr = $usr;
    }

    /**
     * clear the collected messages and the status, but keep the user, like the backend message
     *
     * only a test may call this on the message it owns (testing.md "created once and reset after
     * each checked test"); a function that has received a message never resets it
     *
     * @return void
     */
    function reset(): void
    {
        parent::reset();
        $this->txt = [];
        $this->info = [];
        $this->info_html = [];
        $this->done_html = [];
        $this->db_row_id = 0;
    }

    /**
     * an empty message of the same request e.g. for a buffer that is merged back, like the backend clone_reset
     * @return user_message without messages, but with the same user and the same language of the page,
     *                      so that an api call with the buffer is in the language of the page
     */
    function clone_reset(): user_message
    {
        $msg = new user_message($this->usr);
        $msg->lan = $this->lan;
        return $msg;
    }

    /**
     * so that a page offers no link to an admin mask that the requesting user cannot open (see frontend::admin_mask_denied)
     * @param string $msk_code_id the code id of the view that a link opens
     * @return bool true if the view is no admin mask or the requesting user may open the admin masks
     */
    function can_open_mask(string $msk_code_id): bool
    {
        $can_open = true;
        if (in_array($msk_code_id, views::ADMIN_MASK_CODE_IDS, true)) {
            $can_open = ($this->usr !== null and $this->usr->can_use_admin_masks());
        }
        return $can_open;
    }


    /*
     * api
     */

    /**
     * create a json array to send the messages to the frontend
     * TODO Prio 1 move the text messages to id message and include it in the json
     * TODO Prio 2 add the solution with the prepared job id
     * @return array with the messages
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = array();
        $msg_lst = [];
        foreach ($this->msg_id_lst as $id_msg) {
            $msg_lst[] = $id_msg;
        }
        $vars[json_fields::USER_MESSAGES] = $msg_lst;
        $var_lst = [];
        foreach ($this->msg_var_lst as $var_msg) {
            $var_lst[] = $var_msg;
        }
        $vars[json_fields::USER_MESSAGES_WITH_VARS] = $var_lst;
        $vars[json_fields::USER_MESSAGES_STATUS] = $this->msg_status;
        if ($this->usr != null) {
            $vars[json_fields::USER] = $this->usr->api_array($typ_lst, $msg);
        }
        return $vars;
    }

    /**
     * @return string the json message to the backend as a string
     */
    function api_json(): string
    {
        return json_encode($this->api_array([], $this));
    }

    /**
     * fill the vars with this database message object based on the given api json array
     * @param array $api_json the api array with the frontend message
     */
    function api_mapper(array $api_json, user_message $msg): void
    {
        if (array_key_exists(json_fields::USER_MESSAGES, $api_json)) {
            $msg_lst = $api_json[json_fields::USER_MESSAGES];
            foreach ($msg_lst as $id_msg) {
                $this->msg_id_lst[] = $id_msg;
            }
        }
        if (array_key_exists(json_fields::USER_MESSAGES_WITH_VARS, $api_json)) {
            $var_lst = $api_json[json_fields::USER_MESSAGES_WITH_VARS];
            foreach ($var_lst as $var_msg) {
                $this->msg_var_lst[] = $var_msg;
            }
        }
        if (array_key_exists(json_fields::USER_MESSAGES_STATUS, $api_json)) {
            $this->msg_status = $api_json[json_fields::USER_MESSAGES_STATUS];
        }
        if (array_key_exists(json_fields::USER, $api_json)) {
            $usr = new user();
            $usr->api_mapper($api_json[json_fields::USER], $msg);
            if ($msg->is_ok()) {
                $this->usr = $usr;
            }
        }
    }


    /*
     * add
     */

    /**
     * add a message id
     * to offer the user to see more details without a retry
     * more than one message id can be added to a user message result.
     * the message id is translated to the user interface language at the latest possible moment
     *
     * @param msg_id|null $msg_id the message text to add
     * @return void is never expected to fail
     */
    function add_id(?msg_id $msg_id): void
    {
        if ($msg_id != null) {
            // do not repeat the same text more than once
            if (!in_array($msg_id, $this->msg_id_lst)) {
                $this->msg_id_lst[] = $msg_id;
            }
            // if a message text is added it is expected that the result was not ok, but other statuum are not changed
            if ($this->is_ok()) {
                $this->set_not_ok();
            }
        }
    }

    /**
     * add a error message with variables
     * and add the translated message to the log so that the admin can also see it
     * TODO Prio 3 check if the causing user is added to the log
     *
     * @param msg_id|null $msg_id the message text to add
     * @return void is never expected to fail
     */
    function add_err_with_vars(?msg_id $msg_id, array $var_lst): void
    {
        $this->add_with_severity($msg_id, $var_lst, msg_id::ERROR);
        $msg_txt = $this->get_last_message_translated();
        // on the message, so that a test that expects the error keeps it instead of counting it (test_base::assert_log_err)
        log_err_on_msg($msg_txt, $this);
    }

    /**
     * add a warning message with variables
     * and add the translated message to the log so that the admin can also see it
     * a finding in the data or the refusal of a change of the user, which the admin cannot act on, uses add_finding_with_vars
     *
     * @param msg_id|null $msg_id the message text to add
     * @param array $var_lst the vars that should be added to the message text
     * @return void is never expected to fail
     */
    function add_warning_with_vars(?msg_id $msg_id, array $var_lst): void
    {
        $this->add_with_severity($msg_id, $var_lst, msg_id::WARNING);
        $msg = $this->get_last_message_translated();
        log_warning_on_msg($msg, $this);
    }

    /**
     * add a message classified as an error
     * @param string $txt the explanation that should be shown to the user
     * @return void
     */
    function add_error_text(string $txt): void
    {
        if ($txt != '') {
            $this->add_message_text($txt);
            $this->set_error();
        }
    }

    /**
     * add a message classified as a warning
     * @param string $txt the explanation that should be shown to the user
     * @return void
     */
    function add_warning(string $txt): void
    {
        if ($txt != '') {
            $this->add_message_text($txt);
            $this->set_warning();
        }
    }

    /**
     * to offer the user to see more details without a retry,
     * more than one message text can be added to a user message result
     *
     * @param string $txt the message text to add
     * @return void is never expected to fail
     */
    function add_message(string $txt): void
    {
        if ($txt != '') {
            $this->add_message_text($txt);
            // if a message text is added it is expected that the result was not ok, but other statuum are not changed
            if ($this->is_ok()) {
                $this->set_not_ok();
            }
        }
    }

    public function add_message_text(string $txt): void
    {
        // do not repeat the same text more than once
        if (!in_array($txt, $this->txt)) {
            $this->txt[] = $txt;
        }
    }

    function add_info(string $txt): void
    {
        if ($txt !== '' && !in_array($txt, $this->info)) {
            $this->info[] = $txt;
        }
    }

    /**
     * @return string the translated messages with vars in the language of the page, if it has a translation file,
     *                else in the language of the translator
     */
    function var_message_text(): string
    {
        global $mtr;
        $lan = $this->lan ?? '';
        if ($lan != '' and !Translator::has_language_file($lan)) {
            $lan = '';
        }
        return new library()->msg_var_text($this->get_all_var_messages(), $mtr, $lan);
    }

    function get_last_info(): string
    {
        return !empty($this->info) ? end($this->info) : '';
    }

    /**
     * an info with a link e.g. to the saved value, which is shown as it is
     *
     * @param string $html the info as html that the caller guarantees to be safe: every text in it escaped
     * @return void
     */
    function add_info_html(string $html): void
    {
        if ($html !== '' and !in_array($html, $this->info_html)) {
            $this->info_html[] = $html;
        }
    }

    function get_last_info_html(): string
    {
        return !empty($this->info_html) ? end($this->info_html) : '';
    }

    /**
     * the confirmation of the writes that have succeeded e.g. the saved numbers of a calculator save, which is shown
     * also below an issue of the same request, e.g. the error of another write; so only a caller that has written adds it
     *
     * @param string $html the confirmation as html that the caller guarantees to be safe: every text in it escaped
     * @return void
     */
    function add_done_html(string $html): void
    {
        if ($html !== '' and !in_array($html, $this->done_html)) {
            $this->done_html[] = $html;
        }
    }

    function get_last_done_html(): string
    {
        return !empty($this->done_html) ? end($this->done_html) : '';
    }

    /**
     * @param msg_id $search the message id to look for
     * @return bool true if the given message id is recorded in msg_var_lst or msg_id_lst
     */
    function has_msg_id(msg_id $search): bool
    {
        foreach ($this->msg_var_lst as $msg_var) {
            if ($msg_var[0] === $search) {
                return true;
            }
        }
        foreach ($this->msg_id_lst as $msg_id_entry) {
            if ($msg_id_entry === $search) {
                return true;
            }
        }
        return false;
    }

    /**
     * @return bool true if there is any message worth showing to the user:
     *              an error or warning (!is_ok()), a translatable message with variables
     *              (msg_var_lst entry added with $ok = true), or a plain or html info text
     */
    function has_info(): bool
    {
        $has_error = !$this->is_ok();
        $has_var_msg = !empty($this->msg_var_lst);
        $has_info_txt = (!empty($this->info) or !empty($this->info_html) or !empty($this->done_html));
        return $has_error || $has_var_msg || $has_info_txt;
    }

    /**
     * combine the given message with this message
     *
     * @param user_message|Message $msg_to_add a message of which all parameters should be added to this message
     * @return void is never expected to fail
     */
    function merge(user_message|Message $msg_to_add): void
    {
        foreach ($msg_to_add->get_all_messages() as $msg_text) {
            $this->add_message_text($msg_text);
        }
        foreach ($msg_to_add->get_all_var_messages() as $msg_var) {
            $this->add_with_severity($msg_var[0], $msg_var[1], $this->severity($msg_var));
        }
        // e.g. the refused save of a setting of the pod, which the backend reports without vars;
        // only appended, because combine_status below keeps the status and an info id is no error
        foreach ($msg_to_add->get_all_id_messages() as $msg_id) {
            $this->add_info_id($msg_id);
        }
        if ($msg_to_add instanceof self) {
            foreach ($msg_to_add->info as $info_text) {
                $this->add_info($info_text);
            }
            foreach ($msg_to_add->info_html as $info_html) {
                $this->add_info_html($info_html);
            }
            foreach ($msg_to_add->done_html as $done_html) {
                $this->add_done_html($done_html);
            }
        }
        $this->combine_status($msg_to_add);
    }


    /*
     * get
     */

    /**
     * simple return the message text
     * @param int $pos used to get another message than the main message
     * @return string simple the message text
     */
    function get_message(int $pos = 1): string
    {
        // the first message should have the position 1 not 0 like in php array
        $pos = $pos - 1;
        if (count($this->txt) > $pos and $pos >= 0) {
            return $this->txt[$pos];
        } else {
            return '';
        }
    }

    /**
     * @return string with the latest added message
     */
    function get_last_message(): string
    {
        return $this->get_message(count($this->txt));
    }

    /**
     * @return int|string the main database row to which this user message is related
     */
    function get_row_id(): int|string
    {
        return $this->db_row_id;
    }


    /*
     * internal
     */

    /**
     * TODO Prio 2 make it protected
     * @return array with all the text messages
     */
    function get_all_messages(): array
    {
        return $this->txt;
    }

    /**
     * TODO Prio 2 make it protected
     * @return array with all the translatable messages with vars
     */
    function get_all_var_messages(): array
    {
        return $this->msg_var_lst;
    }

}