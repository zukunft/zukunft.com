<?php

/*

    web/log/change_log_list.php - a list function to create the HTML code to display a list of user changes
    ---------------------------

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

namespace Zukunft\ZukunftCom\main\php\web\log;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::HTML . 'html_base.php';
include_once html_paths::CONST . 'icons.php';
include_once html_paths::HTML . 'rest_call.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::SANDBOX . 'ListBase.php';
include_once html_paths::USER . 'user.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::SHARED_CONST . 'rest_ctrl.php';
include_once html_paths::SHARED_CONST . 'triples.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_CONST_FIELDS . 'fields.php';
include_once html_paths::SHARED_ENUM . 'change_log_actions.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_HELPER . 'Config.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\sandbox\ListBase;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_log_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Config;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class change_log_list extends ListBase
{

    /*
     * set and get
     */

    /**
     * set the vars of a word object based on the given json
     * @param array $json_array an api single object json message
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function api_mapper(array $json_array): user_message
    {
        return parent::api_mapper_list($json_array, new change_log_named());
    }


    /*
     * load
     */

    /**
     * load a list of changes from the api
     *
     * @param string $class the class name of the object to test
     * @param int|string $id the database id of the object to which the changes should be listed
     * @param string $fld the url api field name to select only some changes e.g. 'word_field'
     * @param user|null $usr to select only the changes of this user
     * @param int $size to set a page size that is different from the default page size
     * @param int $page offset the number of pages
     * @return user_message to report any problems to the user
     */
    function load_by_object_field(
        string       $class,
        user_message $msg,
        int|string   $id = 1,
        string       $fld = '',
        user|null    $usr = null,
        int          $size = 0,
        int          $page = 0
    ): user_message
    {
        $json = $this->load_api_by_object_field($class, $msg, $id, $fld, $usr, $size, $page);
        $actual = json_decode($json, true);

        $this->set_from_json($actual);

        return $msg;
    }

    /**
     * load the overwrites done by the given user via the api
     * e.g. for the all user overwrites column of the user page
     *
     * only the number of rows that the page can show is requested (plus one to detect that more
     * rows exist), because a user can have more changes than a page should ever read: the system
     * user has over 15'000, and reading them all just to show a few is a waste of database time,
     * api transfer and frontend filtering
     *
     * @param int $usr_id the database id of the user whose changes should be loaded
     * @param user_message $msg to report any api problems to the user
     * @return user_message ok or the problems of the api call and the mapping
     */
    function load_by_user(int $usr_id, user_message $msg): user_message
    {
        $lib = new library();
        $log_class = $lib->class_to_name(change_log_list::class);
        $url = new html_base()->url_api($lib->camelize_ex_1($log_class));
        $data = [url_var::USER => $usr_id];
        // one row more than shown, so that the paging footer of the table can tell the user
        // that more changes exist (see tbl_when_who_what)
        $data[url_var::LOG_SIZE] = $this->configured_row_limit($msg) + 1;
        $ctrl = new rest_call();
        $json = $ctrl->api_call(rest_ctrl::GET, $url, $data, $msg);
        $msg->merge($this->set_from_json($json));

        return $msg;
    }

    /**
     * the configured maximum number of change rows shown in a change log table
     * (config.yaml "user > frontend > change log > row limit", falling back to
     * config::ROW_LIMIT if the config is not loaded); the same limit that
     * ui_log::table_pure uses to render, so that not more rows are loaded than shown
     *
     * @param user_message $msg to report a problem of reading the config
     * @return int the maximum number of change rows to show
     */
    private function configured_row_limit(user_message $msg): int
    {
        global $ui_sys;
        $result = config::ROW_LIMIT;
        if ($ui_sys?->cfg !== null) {
            $result = (int)$ui_sys->cfg->get_by(
                [triples::ROW_LIMIT, triples::CHANGE_LOG, words::FRONTEND, words::USER],
                $msg, config::ROW_LIMIT);
        }
        return $result;
    }

    /**
     * get the json of a list of changes from the api
     *
     * @param string $class the class name of the object to test
     * @param user_message $msg with the requesting user whose id is added to the url if logged in
     * @param int|string $id the database id of the object to which the changes should be listed
     * @param string $fld the url api field name to select only some changes e.g. 'word_field'
     * @param user|null $usr to select only the changes of this user
     * @param int $limit to set a page size that is different from the default page size
     * @param int $page offset the number of pages
     * @return string the api json as a string
     */
    function load_api_by_object_field(
        string       $class,
        user_message $msg,
        int|string   $id = 1,
        string       $fld = '',
        user|null    $usr = null,
        int          $limit = 0,
        int          $page = 0
    ): string
    {
        $lib = new library();
        $log_class = $lib->class_to_name(change_log_list::class);
        $url = new html_base()->url_api($lib->camelize_ex_1($log_class));
        $class = $lib->class_to_api_name($class);
        $data = [];
        $data[url_var::LOG_CLASS] = $class;
        $data[url_var::LOG_FIELD] = $fld;
        $ctrl = new rest_call();
        $data = $ctrl->id_data($id, $data);
        return $ctrl->api_call(rest_ctrl::GET, $url, $ctrl->data_with_user($data, $msg), $msg);
    }

    /**
     * if the change log list is empty fill it with the last changes
     * to reduce the number of backend calls during user input
     * @return bool
     */
    function load_fallback(): bool
    {
        $result = false;
        if ($this->is_empty()) {
            // TODO Prio 3 replace with an frequently generated preloaded list
            $this->set_lst($this->last_changes()->lst());
            $result = true;
        }
        return $result;
    }

    /**
     * @return change_log_list with the most often used phrases as a frontend fallback list
     */
    private function last_changes(): change_log_list
    {
        // TODO Prio 1 review
        return new change_log_list();
    }


    /*
     * filter
     */

    function filter(db_object $dbo): change_log_list
    {
        $lib = new library();
        $result = new change_log_list();
        // the api class, because the component page shows a component_exe, which has no change table of its own
        $tbl_id_lst = $lib->ui_class_to_table_id_list($dbo->api_class());
        foreach ($this->lst() as $chg) {
            if (in_array($chg->table_id, $tbl_id_lst)) {
                if ($chg->row_id == $dbo->id()) {
                    // allow duplicates: the api change entries carry no own id (all id 0), so the
                    // default id-dedup of add() would collapse every change into a single row
                    $result->add_obj($chg, true);
                }
            }
        }
        return $result;
    }

    /**
     * exclude the changes of the admin-only fields (the cached impact and usage numbers,
     * see fields::LOG_ADMIN_ONLY) unless the viewing user has admin, developer or system rights,
     * because the cached numbers are system internals that would only confuse a normal user
     *
     * the filter uses the database field name and not the translated field name, because
     * fields::LOG_ADMIN_ONLY lists the database fields: with the translated name the admin fields
     * would be shown to a normal user as soon as the translation differs from the database name
     * (which it does in every language except english) and every row of the list would need a
     * translation, which writes a log entry for each field that has no translation yet
     *
     * @param user|null $usr the user viewing the change log or null e.g. if not logged in
     * @return change_log_list the change log without the admin-only rows for a normal user
     */
    function filter_admin_fields(?user $usr): change_log_list
    {
        $result = $this;
        if ($usr == null or !$usr->sees_admin_fields()) {
            $result = new change_log_list();
            foreach ($this->lst() as $chg) {
                if (!in_array($chg->field(), fields::LOG_ADMIN_ONLY, true)) {
                    // allow duplicates like filter() because the api change entries carry no own id
                    $result->add_obj($chg, true);
                }
            }
        }
        return $result;
    }

    /**
     * keep only the changes that the given user has written to a user sandbox (overlay) table,
     * e.g. the user_words rows of a word, so the 'my' tab can list the user's own overwrites
     * of the shown object (see ui_list::view_tab_box)
     *
     * @param user|null $usr the session user or null if not logged in
     * @return change_log_list only the user sandbox changes of the given user, empty if not logged in
     */
    function filter_user_overwrites(?user $usr): change_log_list
    {
        $result = new change_log_list();
        if ($usr != null) {
            foreach ($this->lst() as $chg) {
                if ($chg->is_user_sandbox_change() and $chg->usr?->id() == $usr->id()) {
                    // allow duplicates like filter() because the api change entries carry no own id
                    $result->add_obj($chg, true);
                }
            }
        }
        return $result;
    }

    /*
     * list
     */

    /**
     * sort this change list in place so that the newest change is first; changes with the same
     * time follow the change id descending, so same-second changes keep the order they have been
     * written to the log (the api time has whole-second resolution, so same-second ties are
     * common); the what text (the change description shown in the what column, without the user)
     * is the last resort for entries of cached api messages from before the change id was sent
     * (all id 0), so the display order is always deterministic and independent of the db/api
     * row order
     *
     * in test mode the change time is bucketed to the whole second so the sub-second write jitter
     * of a full test run cannot reorder changes that happen within the same second; the change id
     * gives the write order inside the bucket, which keeps the workflow change log snapshots
     * deterministic (the displayed times are relabeled per row position, see
     * url_test_base::normalize_change_log_time)
     *
     * @param bool $test_mode true to compare the change time at whole-second resolution
     * @return void
     */
    function sort_by_time_and_what(bool $test_mode = false): void
    {
        $lst = $this->lst();
        usort($lst, function (change_log_named $a, change_log_named $b) use ($test_mode) {
            if ($test_mode) {
                $cmp = $b->change_time->getTimestamp() <=> $a->change_time->getTimestamp();
            } else {
                $cmp = $b->change_time <=> $a->change_time;
            }
            $cmp = $cmp ?: $b->id() <=> $a->id();
            return $cmp ?: strcmp($a->what_text(), $b->what_text());
        });
        $this->set_lst($lst);
    }

    /**
     * split this change log into one list per type of the changed object, e.g. all word changes in
     * one list and all source changes in another
     *
     * the types keep the order in which they first appear, so a list that is sorted newest first
     * gives the type of the newest change first (see ui_log::tables_by_type)
     *
     * @return array one change log list per translated object type, by the type name
     */
    function split_by_object_type(): array
    {
        $result = [];
        foreach ($this->lst() as $chg) {
            $type_name = $chg->object_type();
            if (!array_key_exists($type_name, $result)) {
                $result[$type_name] = new change_log_list();
            }
            // allow duplicates like head(), because the api change entries carry no own id
            $result[$type_name]->add_obj($chg, true);
        }
        return $result;
    }

    /**
     * the first $limit changes of this list, used to show only the configured number of change rows
     * (like sys_log_list::head limits the user error list)
     *
     * @param int $limit the maximal number of change entries to keep
     * @return change_log_list a new list with at most the first $limit changes
     */
    function head(int $limit): change_log_list
    {
        $result = new change_log_list();
        $i = 0;
        foreach ($this->lst() as $chg) {
            if ($i < $limit) {
                // allow duplicates: the api change entries carry no own id (all id 0), so the
                // default id-dedup of add() would collapse every change into a single row
                $result->add_obj($chg, true);
            }
            $i++;
        }
        return $result;
    }

    /**
     * show all changes of a named user sandbox object e.g. a word as table
     * @param array $url_arr the url vars of the calling page for the back link of the undo buttons
     * @return string the html code with all words of the list
     */
    function dsp(array $url_arr = [], bool $condensed = false, bool $with_users = false, bool $test_mode = false): string
    {
        $html_text = '';
        foreach ($this->lst() as $chg) {
            $html_text .= $chg->dsp($test_mode);
        }
        return $html_text;
    }


    /*
     * table
     */

    /**
     * show all changes of a named user sandbox object e.g. a word as table
     * @param array $url_arr the url vars of the calling page for the back link of the undo buttons
     * @return string the html code with all words of the list
     */
    function tbl(array $url_arr = [], bool $condensed = false, bool $with_users = false): string
    {
        $html = new html_base();
        $html_text = $this->th($condensed, $with_users);
        foreach ($this->lst() as $chg) {
            $html_text .= $chg->tr($url_arr, $condensed, $with_users);
        }
        return $html->tbl($html_text, styles::STYLE_BORDERLESS);
    }

    /**
     * the borderless change log table with the three columns when, who and what;
     * the what column is limited to the given number of chars and the table to the given number of
     * rows (both from config.yaml, read by ui_log::change_log_table_pure), so a long change stays on
     * one line and only the most recent changes are shown
     *
     * @param int $what_max_chars the max number of chars per what entry, 0 for no limit
     * @param int $max_rows the max number of change rows shown, 0 for no limit
     * @param bool $test_mode true to keep the change time deterministic in the snapshots
     * @param bool $with_object true to name the changed object in the what column, which is needed
     *                          if the table lists the changes of more than one object e.g. the all
     *                          user overwrites column of the user page
     * @param array $types_and_actions the change_log_actions that the table adds beside when, who
     *                                 and what: the object type and the action icons; an empty list
     *                                 adds nothing, which is what the change log of one object
     *                                 shows, because there the tabs of the same page offer the
     *                                 actions
     * @param array $url_array the parsed url of the current page, carried into the undo links
     * @return string the html code of the borderless when / who / what table
     */
    function tbl_when_who_what(
        int   $what_max_chars,
        int   $max_rows = 0,
        bool  $test_mode = false,
        bool  $with_object = false,
        array $types_and_actions = [],
        array $url_array = []
    ): string
    {
        global $mtr;
        $html = new html_base();
        $head = $html->th($mtr->txt(msg_id::CHANGE_LOG_TBL_WHEN))
            . $html->th($mtr->txt(msg_id::CHANGE_LOG_TBL_WHO));
        // a table that lists the changes of more than one object type names the type of each object
        if (in_array(change_log_actions::OBJECT_TYPE, $types_and_actions, true)) {
            $head .= $html->th($mtr->txt(msg_id::CHANGE_LOG_TBL_TYPE));
        }
        $head .= $html->th($mtr->txt(msg_id::CHANGE_LOG_TBL_WHAT));
        // an icon column shows only the icons, so like the 'my' tab it has no header text, whereas
        // the inline values of the other users are a normal column with the 'user' header
        foreach ($types_and_actions as $action) {
            if ($action->is_action_column()) {
                if ($action == change_log_actions::OTHERS_INLINE) {
                    $head .= $html->th($mtr->txt(msg_id::OTHERS_TBL_USER));
                } else {
                    $head .= $html->th('');
                }
            }
        }
        $rows = $html->tr($head);
        // show only the most recent changes up to the configured row limit (the list is already
        // sorted newest first by ui_log::prepared_change_log resp. the test)
        $lst = $max_rows > 0 ? $this->head($max_rows) : $this;
        foreach ($lst->lst() as $chg) {
            $rows .= $chg->tr_when_who_what(
                $what_max_chars, $test_mode, $with_object, $types_and_actions, $url_array);
        }
        // the forward button appears when more changes exist than the row limit shows; the back
        // button is prepared for the paging implementation (see docs/llm/pending.md) but stays hidden
        // until the page offset is passed in, because the table currently always starts at the newest
        // change, so the first page is always shown
        $more_rows = ($max_rows > 0 and $this->count() > $max_rows);
        $first_page = true;
        $rows .= $this->tr_page_nav($more_rows, $first_page, $types_and_actions);
        // borderless table with the standard zukunft.com grey text
        return $html->tbl($rows, styles::STYLE_BORDERLESS_GREY);
    }

    /**
     * the paging footer row of the change log table pure: a forward button when more changes exist
     * than shown (the row limit is reached) and a back button when not the first (newest) page is
     * shown; the buttons are only the icons for now and do not yet navigate (see docs/llm/pending.md)
     *
     * @param bool $more_rows true if the list has more changes than the shown row limit
     * @param bool $first_page true if the first (newest) page is shown, so no back button is needed
     * @param array $types_and_actions the change_log_actions of the table, which each add an own
     *                                 column except the grouping
     * @return string the html of the footer row, or '' if neither button is needed
     */
    private function tr_page_nav(
        bool  $more_rows,
        bool  $first_page,
        array $types_and_actions = []
    ): string
    {
        $html = new html_base();
        $result = '';
        if ($more_rows or !$first_page) {
            $back_icon = !$first_page ? $html->icon(icons::PAGE_BACK) : '';
            $forward = $more_rows ? $html->icon(icons::PAGE_FORWARD) : '';
            // back button on the left, forward button right-aligned at the end of the table
            $cells = $html->td($back_icon) . $html->td('');
            foreach ($types_and_actions as $action) {
                // the grouping is the only entry that adds no column
                if ($action != change_log_actions::GROUP_BY_TYPE) {
                    $cells .= $html->td('');
                }
            }
            $result = $html->tr($cells . $html->td($forward, styles::TEXT_RIGHT));
        }
        return $result;
    }

    /**
     * @return string with the html table header to show the changes of sandbox objects e.g. a words
     */
    private function th(bool $condensed = false, bool $with_users = false): string
    {
        $html = new html_base();
        $head_text = $html->th('time');
        if ($condensed) {
            $head_text .= $html->th('changed to');
        } else {
            if ($with_users) {
                $head_text .= $html->th('user');
            }
            $head_text .= $html->th_row(array('field', 'from', 'to'));
        }
        $head_text .= $html->th('');  // extra column for the undo icon
        return $html->tr($head_text);
    }

}
