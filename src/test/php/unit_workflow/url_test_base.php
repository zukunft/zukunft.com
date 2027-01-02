<?php

/*

    test/php/unit_workflow/url_test_base.php - shared base for the url based user workflow tests
    ----------------------------------------

    word_url_tests, triple_url_tests, value_url_tests, ... extend this class so the shared run
    state, the frontend setup and the snapshot helpers exist only once (see docs/llm/testing.md)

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

namespace Zukunft\ZukunftCom\test\php\unit_workflow;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once test_paths::CONST . 'workflows.php';
include_once test_paths::CREATE . 'test_users.php';
include_once test_paths::CREATE . 'test_words.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'users.php';

use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message as backend_user_message;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_words;

use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\helper\url_mapper;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\helper\config as config_ui;
use Zukunft\ZukunftCom\main\php\web\helper\user_request;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\workflows;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use DateTime;

class url_test_base
{

    // the role that is always shown in the navbar user menu of a snapshot (see normalize_navbar_role)
    const string WF_FIXED_ROLE = 'system test';
    // the display names of the elevated profiles that user::navbar_role can render (user_profiles.csv),
    // longest first so that collapsing 'system test' never leaves a partial 'system' prefix behind
    const array NAVBAR_ROLE_NAMES = [
        'system test',
        'system link',
        'system log',
        'developer',
        'system',
        'admin',
    ];

    // the url vars that name a database row, so that a fixed test id in them is replaced by the
    // real id of this run before the request leaves the test (see url_with_real_ids)
    const array ID_VARS = [
        url_var::ID,
        url_var::PHRASE,
        url_var::PHRASE_FROM,
        url_var::PHRASE_TO,
        url_var::FORMULA,
        url_var::SOURCE,
        url_var::VIEW,
        url_var::USER_TO_EDIT,
    ];

    // a list of at least two ids as an url value or a json text e.g. 'pl=999%2C2935', 'pl=999,3272&amp;'
    // or '"phrase_ids": "2934,2935"', whose ids after the first are not behind a '=' (see normalize_ids)
    const string ID_LIST_PATTERN = '/(?<=[="])-?\d+(?:(?:,|%2C)-?\d+)+(?=[&"\s]|$)/';
    // the separator of the ids in such a list, kept by the split, so that the list keeps its form
    const string ID_LIST_SEPARATOR = '/(,|%2C)/';
    // a view field e.g. 'm=71', '9m=71' or 'dm=71' names a view and never the workflow object (see normalize_url_id)
    const string NO_VIEW_FIELD_BEFORE = '(?<![^a-z]' . url_var::MASK . '|^' . url_var::MASK . '|' . url_var::VIEW_CHILD . ')';

    // the run state shared by all workflow steps so the step calls stay short (see docs/llm/testing.md)
    protected test_cleanup $t;         // the test environment
    protected string $ts;              // the test section prefix used in the headers
    protected frontend $ui;            // the frontend used to render the html
    protected user_ui $usr;            // the rendering (frontend) user
    protected user_message $msg;       // the message buffer carried through the steps
    protected user_request $req;       // the bundled request context for the workflow steps
    protected int $wf_id = 0;          // the dynamic db id of the object the workflow runs on (0 for an add workflow that has no object yet)
    protected int $wf_fixed_id = 0;    // the fixed snapshot id that replaces the dynamic id
    protected array $wf_norm_ids = []; // more volatile db ids replaced in the snapshots by their fixed test id (real id => fixed id) e.g. the from and to words of the test triple
    protected string $step_path;       // the snapshot file path grown by the cumulative spine steps
    protected string $http_method;     // the form method of the most recently rendered page, used as the method of the next save / confirm form submit
    protected string $url;             // the last call url of the workflow
    protected array $next_url = [];    // the url that the action of the last step returns, from which http/view.php builds the redirect


    /**
     * load the frontend and the test users into the shared run state and print the section header
     *
     * @param test_cleanup $t the test environment
     * @param string $name the test name prefix e.g. 'word url->'
     * @param string $ts the test section prefix e.g. 'url word '
     */
    protected function init(test_cleanup $t, string $name, string $ts): void
    {
        $this->t = $t;
        $this->ts = $ts;
        $this->msg = new user_message();
        $this->ui = new frontend('view');
        // the workflow steps read the type lists from the frontend cache, so a cache that the api
        // could not deliver is reported here with the api problem instead of failing later with
        // a null type list inside a workflow step
        if (!$this->ui->load_cache($this->msg)) {
            log_err('the frontend cache for the workflow tests could not be loaded via the api: '
                . $this->msg->get_last_message());
        }
        // the html renderers read the type cache from the global $ui_sys; point it at the just loaded
        // frontend cache so the render does not depend on a stale cache left by another test
        global $ui_sys;
        $ui_sys = $this->ui->dto;
        // the change log renderer reads the date format from $ui_sys->cfg; an empty config_ui returns
        // the shared default format so an object with history renders
        $ui_sys->cfg = new config_ui();
        $this->usr = new user_ui();
        $this->usr->set_from_json($t->usr1->api_json(), $this->msg);
        // the backend attributes an insert (the new row user and the change log author) to the
        // message user (see db_object_seq_id insert log), so use usr1 - the preferred test user -
        // to record all workflow changes for usr1; the test profile of usr1 is system privileged
        // (user::is_system), so adding the reserved test names is still allowed (check_preserved)
        $this->msg->usr = $this->usr;
        $t->name = $name;
        $t->header($ts);
    }

    /**
     * start a workflow snapshot run: print the subheader, build the request context and the snapshot
     * path; the child sets $this->wf_id and $this->wf_fixed_id before calling this (docs/llm/testing.md)
     *
     * @param int $wf_nbr the workflow id selecting the snapshot folder and file prefix e.g. 2 for wf2
     * @param string $name the workflow name used for the snapshot folder and the subheader e.g. 'change_word'
     * @param user $usr the requesting user that is performing the workflow actions
     * @param int $fix_id if the workflow adds an object the database id of the object may change. For the test files the id is fixed so that the test files are not volatile any more
     * @param bool $do_it false to only render the steps (snapshot unit test), true to also write the
     *                     confirmed change to the database (workflow write test)
     */
    protected function wf_start(
        int $wf_nbr,
        string $name,
        user $usr,
        int $fix_id = 0,
        bool $do_it = false
    ): void
    {
        // the snapshot file name prefix of this workflow e.g. 'wf2'
        $wf = workflows::WF_PREFIX . $wf_nbr;
        $this->t->subheader($this->ts . $name . ' workflow ' . $wf);
        $this->wf_fixed_id = $fix_id;
        // each workflow sets its own additional ids to normalize (e.g. the triple from/to words)
        $this->wf_norm_ids = [];
        // fix the user
        $usr_ui = new user_ui($usr->api_json());
        $this->usr = $usr_ui;
        // start each workflow with a fresh message buffer so a warning from a previous workflow
        // (e.g. the empty-name warning of a *_fail workflow) does not leak into this workflow's first snapshot;
        // the message user is usr1 so the workflow writes are recorded for the preferred test user (see init)
        $this->msg = new user_message();
        $this->msg->usr = $this->usr;
        // a read run renders in test mode so the snapshot is reproducible without backend calls;
        // a write run ($do_it) is a real deployment with a real object row, so it renders the real
        // pages including the backend filled views, my and others tabs, and the snapshot
        // reproducibility comes from the normalizers (normalize_ids, normalize_change_log_time, ...)
        $this->req = new user_request($this->msg, $this->ui->dto, $do_it, !$do_it);
        // no page has been rendered yet; default the form method to get until the first render updates it
        $this->http_method = rest_ctrl::GET;
        // a write run (do_it true) persists the change and snapshots into the parallel workflow_write
        // folder so the read-only and write snapshots of the same workflow stay separate
        $base_path = $do_it ? test_paths::WORKFLOW_WRITE : test_paths::WORKFLOW;
        $this->step_path = $base_path
            . $name . workflows::NAME_SEP . $wf . DIRECTORY_SEPARATOR . $wf;
    }

    /**
     * the reserved test words of the workflow objects in the request cache, because a read run
     * renders without backend calls, so a page would else link these words without a name
     *
     * the url of a step names a word by its database id if the word exists (see
     * test_words::word_id_or_fixed), so the cached word gets that id from the norm ids of the
     * workflow, which map the database id to the fixed id of the snapshot
     */
    protected function add_test_words_to_cache(): void
    {
        $lst = new phrase_list($this->t->usr1);
        foreach ([test_words::word_add(), test_words::word_add_to()] as $wrd) {
            $db_id = array_search($wrd->id(), $this->wf_norm_ids);
            if ($db_id !== false) {
                $wrd->id = $db_id;
            }
            if ($this->req->dto->phr_lst->get($wrd->id()) == null) {
                $lst->add($wrd->phrase());
            }
        }
        $this->add_phrases_to_cache($lst);
    }

    /**
     * add phrases to the request cache, because a read run renders without backend calls, so a page
     * would else link e.g. the from and the to phrase of a triple without a name
     *
     * @param phrase_list $lst the phrases that the pages of the workflow show by their name
     */
    protected function add_phrases_to_cache(phrase_list $lst): void
    {
        if (!$lst->is_empty()) {
            $cac_msg = new user_message(); // a test setup without a user action, so nothing to report
            $this->req->dto->add_phrases(new phrase_list_ui($lst->api_json()), $cac_msg);
        }
    }

    /**
     * run one workflow step and snapshot the resulting html:
     * build the step url from the step view, the object id and any extra url parameters (the pending
     * change for save and confirm), render the user reaction and compare the html against the
     * cumulative snapshot file (docs/llm/testing.md). the file name is the cumulative step path plus
     * this step, e.g. wf2_show_edit_save_confirm; the caller grows $this->step_path for the spine
     * steps (show, edit, save) and leaves it for the excursions (back, confirm, cancel)
     *
     * @param string $step the user reaction action const e.g. url_var::ACTION_SHOW
     * @param array $url_arr the extra url parameters of this step e.g. the fields of a pending change
     * @param int $msk_id the view shown by this step e.g. views::WORD_EDIT_ID
     * @param bool $submit_acts true to run the action of the view only for a form submit like http/view.php,
     *                          e.g. because opening the activation link must not confirm the email yet
     * @return string the rendered html so the caller can check the button urls against the next step
     */
    protected function assert_step(string $step, array $url_arr, int $msk_id = 0, bool $submit_acts = false): string
    {
        // remember the step for the next steps
        $this->step_path .= workflows::NAME_SEP . $step;
        // add the view to the url
        if ($step == workflows::BACK) {
            $url_arr = html_base::url_par_from_back_part($url_arr);
        } else {
            $url_arr[url_var::MASK] = $msk_id;
        }
        // add the step to the url
        $url_arr[url_var::STEP] = workflows::url_step($step);
        // compare the url with the fixed url test files
        $this->assert_url($this->step_path, $step, $url_arr, rest_ctrl::GET);
        // the snapshot above keeps the fixed test ids, but the frontend and the backend get the
        // real ids of this run, because a test id names another row in the database
        $url_arr = $this->url_with_real_ids($url_arr);
        // measure the action and the rendering separately, so a slow step shows which of the two
        // is slow; an interleaved db read or write still counts as db_read / db_write because its
        // own switch() restores this section
        global $sys;
        $sys->times->switch(system_time_type::URL_TO_ACTION);
        $next_url = $url_arr;
        if (!$submit_acts or workflows::is_form_submit($step)) {
            $next_url = $this->ui->url_to_action($url_arr, $this->req->msg,
                $this->req->dto, $this->req->do_it);
        }
        $this->next_url = $next_url;
        $this->after_action($step);
        $sys->times->switch();
        // render in test mode so that the snapshot is reproducible without backend calls;
        // the start view, which every back step reaches, is the exception: it shows the global
        // problems as a table that the frontend fills from the api, so that the snapshot shows
        // the same table as the live start page, including the values and the tooltips;
        // url_to_html counts the rendering and the api wait itself
        $result = $this->ui->url_to_html($next_url, $this->req->msg,
            $this->req->dto, $this->req->test_mode);
        $this->assert_html($this->step_path, $result, $next_url);
        return $result;
    }

    /**
     * called after the action of a step and before its html is rendered and snapshot, so that a
     * workflow can learn the id of an object that the action has just added (e.g. the user of a
     * signup) and normalize it already in the snapshot of this step
     *
     * @param string $step the user reaction action const of the step e.g. workflows::FILL
     */
    protected function after_action(string $step): void
    {
    }

    /**
     * run one workflow step and snapshot the resulting html:
     * build the step url from the step view, the object id and any extra url parameters (the pending
     * change for save and confirm), render the user reaction and compare the html against the
     * cumulative snapshot file (docs/llm/testing.md). the file name is the cumulative step path plus
     * this step, e.g. wf2_show_edit_save_confirm; the caller grows $this->step_path for the spine
     * steps (show, edit, save) and leaves it for the excursions (back, confirm, cancel)
     *
     * @param string $step the user reaction action const e.g. url_var::ACTION_SHOW
     * @param int $msk_id the view shown by this step e.g. views::WORD_EDIT_ID
     * @param array $url_par the extra url parameters of this step e.g. the fields of a pending change
     * @return string the rendered html so the caller can check the button urls against the next step
     */
    protected function assert_workflow_step(string $step, int $msk_id, array $url_par = []): string
    {
        // an add workflow has no object id yet (wf_id 0), so the id is only added for existing objects
        $url_arr = [url_var::MASK => $msk_id];
        if ($this->wf_id > 0) {
            $url_arr[url_var::ID] = $this->wf_id;
        }
        $url_arr = $url_arr + $url_par;
        $test_name = $this->step_path . workflows::NAME_SEP . $step;
        // a form submit (save / *_confirmed) uses the method of the form of the previous page; show,
        // edit, back and cancel are plain get navigation links
        $method = workflows::is_form_submit($step) ? $this->http_method : rest_ctrl::GET;
        // snapshot the url that this step's button press calls together with that http method
        $this->assert_wf_url($test_name, $step, $url_arr, $method);
        // the snapshot above keeps the fixed test ids, but the frontend and the backend get the
        // real ids of this run, because a test id names another row in the database
        $url_arr = $this->url_with_real_ids($url_arr);
        $result = $this->ui->execute_and_next($url_arr, $this->req);
        // remember the method of the form on the rendered page so the next save / confirm uses it
        $this->http_method = $this->form_method($result);
        $this->assert_wf_html($test_name, $result, $url_arr);
        return $result;
    }

    /**
     * // TODO Prio 2 review
     * the http method the form of a rendered page uses: post if the page contains a post form (the
     * edit / confirm form once form_start posts), otherwise get (a get form or a plain navigation link)
     *
     * @param string $html the rendered html of a workflow step
     * @return string the http method const e.g. rest_ctrl::GET
     */
    protected function form_method(string $html): string
    {
        $result = rest_ctrl::GET;
        if (str_contains($html, html_base::METHOD . '="' . html_base::METHOD_POST . '"')) {
            $result = rest_ctrl::POST;
        }
        return $result;
    }

    /**
     * // TODO Prio 2 review
     * snapshot the url that the button of a workflow step calls into a parallel '<step>_url.txt' file
     * next to the html snapshot, so a reviewer sees the request the step sends. the file lines are:
     * the http method, the directly callable url (with the pod host), the standard url (numeric view id
     * and url var keys), the same url in the human readable format (code id and long url var keys) and
     * the human url as json. the volatile object id is normalized to the fixed id (docs/llm/testing.md)
     *
     * @param string $test_name the description and snapshot file path of the step
     * @param string $step the user reaction action const e.g. url_var::ACTION_SAVE
     * @param array $url_arr the url parameters of the step before the process step is added
     * @param string $method the http method the request is sent with (from the previous page's form)
     */
    protected function assert_url(string $test_name, string $step, array $url_arr, string $method): void
    {
        // a typed password (e.g. of the signup form) never goes into a committed snapshot file
        $url_arr = url_var::without_secrets($url_arr);
        // the user reaction adds the process step (e.g. save -> to confirm) to the request url
        $script = api::HOST_SAME . api::MAIN_SCRIPT_EXT . url_var::PAR;
        $url_map = new url_mapper();
        // a form submit (save / *_confirmed) carries the named submit button marker so that view.php
        // routes the directly called url through url_to_action (which writes); without it the url just
        // re-renders the form. the marker is a control key, so it is only in the callable / standard url
        $request_arr = $url_arr;
        if (workflows::is_form_submit($step)) {
            $request_arr[url_var::POST_SUBMIT] = '';
        }
        $query = http_build_query($request_arr);
        // the call url has the full pod host so a developer can paste it into a browser and call it
        // directly; the standard url is the relative request the form sends
        $call_url = THIS_URL . api::MAIN_SCRIPT_EXT . url_var::PAR . $query;
        $std_url = $script . $query;
        $human_url = $script . $url_map->standard_url_to_human($url_arr, $this->msg);
        // the human url as a json object with the 8- / 9-prefixed vars grouped into subarrays
        $human_json = $url_map->human_url_to_json($url_arr, $this->msg);
        $content = $method . "\n" . $call_url . "\n" . $std_url . "\n" . $human_url . "\n" . $human_json;
        $content = $this->normalize_ids($content, $url_arr[url_var::ID] ?? 0);
        // building the human url and json mapping reads from the database and compares against a file,
        // so a file timeout is used to avoid a false timeout
        $this->t->assert_file($test_name . '_url', $content,
            test_paths::RESOURCE . $test_name . '_url' . test_files::TXT, test_files::TXT, '', $this->t::TIMEOUT_LIMIT_FILE);
    }

    /**
     * the way back of normalize_ids: replace the fixed test ids of a step url by the real database
     * ids of this run, so that no test id leaves the test section
     *
     * a fixed test id keeps the snapshot files stable, but it names a completely different row in
     * the database - the test triple id 998 for example is the seeded triple 'sigma of x' - so a
     * request with it would show or, in a write run, even change the wrong object
     *
     * @param array $url_arr the url of the step as the test has built it
     * @return array the same url with the real database id in every url var that names a row
     */
    private function url_with_real_ids(array $url_arr): array
    {
        // the fixed id of the prime object and of the related objects, each mapped to the real id
        $real_ids = [];
        $fixed_to_real = [$this->wf_fixed_id => $this->wf_id] + array_flip($this->wf_norm_ids);
        foreach ($fixed_to_real as $fixed_id => $real_id) {
            // without a real id there is nothing to replace and a replacement by zero would
            // remove the object from the url, so both ids must be known
            if ($fixed_id > 0 and $real_id > 0 and $fixed_id != $real_id) {
                $real_ids[$fixed_id] = $real_id;
            }
        }
        foreach ($url_arr as $key => $val) {
            // a '8'-prefixed opening value and a '9'-prefixed back target name the same rows
            [, $base_key] = url_var::split_prefix((string)$key);
            if (in_array($base_key, self::ID_VARS)
                and array_key_exists((int)$val, $real_ids)) {
                $url_arr[$key] = $real_ids[(int)$val];
            }
        }
        return $url_arr;
    }

    /**
     * the db ids that normalize_ids replaces, each with its fixed test id: beside the id of the step url
     * also the workflow object id itself, because e.g. the back step after a delete has no id in the
     * url anymore, but the page can still name the removed object by its volatile id (e.g. 'the triple
     * with id 809 cannot be found'); both only with a fixed id, because the first key wins, so e.g. the
     * shown new value of an add value workflow, which has no fixed id, would else hide the fixed group
     * id of value_url_tests::set_value_norm_id
     * public only so that the unit tests can check it (see coding_rule_tests)
     *
     * @param int $id the current db id of the prime object of the workflow (0 if not known)
     * @param int $wf_id the db id of the workflow object (0 for an add workflow)
     * @param int $fixed_id the fixed test id of the workflow object (0 if the workflow has none)
     * @param array $more_ids the other db ids => their fixed test ids e.g. of the test words
     * @return array the db id => the fixed test id
     */
    function norm_id_map(int $id, int $wf_id, int $fixed_id, array $more_ids): array
    {
        $prime_ids = $fixed_id != 0 ? [$id => $fixed_id, $wf_id => $fixed_id] : [];
        return $prime_ids + $more_ids;
    }

    /**
     * replace the volatile db ids with the fixed test ids so the snapshot file is stable: the prime
     * object id of the workflow and the additional ids of the related objects (e.g. the from and to
     * words of the test triple), each both in the url form ('=999') and in the json form ('"999"')
     *
     * @param string $content the url lines or the html of a workflow step
     * @param int $id the current db id of the prime object of the workflow (0 if not known)
     * @return string the content with the volatile ids replaced by the fixed test ids
     */
    private function normalize_ids(string $content, int $id): string
    {
        $norm_ids = $this->norm_id_map($id, $this->wf_id, $this->wf_fixed_id,
            $this->wf_norm_ids + $this->phrase_norm_ids($id));
        // first the ids within a list, because below only the first id of a list follows the '='
        $content = $this->normalize_id_lists($content, $norm_ids);
        foreach ($norm_ids as $db_id => $fixed_id) {
            // both ids must be known: without a db id there is nothing to replace and without
            // a fixed id a replacement would erase a real id with a zero; a negative id is the
            // phrase id of a triple (see phrase_norm_ids)
            if ($db_id != 0 and $fixed_id != 0 and $db_id != $fixed_id) {
                $content = $this->normalize_id($content, $db_id, $fixed_id);
            }
        }
        return $content;
    }

    /**
     * replace one db id by its fixed test id in the url, the json and the message form
     * public only so that the unit tests can check it (see coding_rule_tests)
     *
     * @param string $content the url lines or the html of a workflow step
     * @param int $db_id the volatile db id that is replaced
     * @param int $fixed_id the fixed test id that the snapshot shows instead
     * @return string the content with the fixed test id
     */
    function normalize_id(string $content, int $db_id, int $fixed_id): string
    {
        $content = $this->normalize_url_id($content, $db_id, $fixed_id);
        $content = str_replace('"' . $db_id . '"', '"' . $fixed_id . '"', $content);
        // ... and the id in the plain text of a user message e.g. 'the triple with id 809
        // cannot be found' (msg_id::OBJECT_NOT_FOUND); the word boundary prevents that
        // e.g. the id 809 corrupts an unrelated 8091 on the page
        return preg_replace(
            '/\bid ' . $db_id . '\b/',
            'id ' . $fixed_id,
            $content);
    }

    /**
     * replace a db id in the url form e.g. 'id=809' by its fixed test id, but not the number of a view field
     * e.g. 'm=71', because the db id of the workflow object can be the same number as the id of a view
     * public only so that the unit tests can check it (see coding_rule_tests)
     *
     * @param string $content the url lines or the html of a workflow step
     * @param int $db_id the volatile db id that is replaced
     * @param int $fixed_id the fixed test id that the snapshot shows instead
     * @return string the content with the db id of each object field replaced by the fixed test id
     */
    function normalize_url_id(string $content, int $db_id, int $fixed_id): string
    {
        // only up to a word boundary, so that e.g. the id 15 does not corrupt the unrelated id=159 of another link
        $pattern = '/' . self::NO_VIEW_FIELD_BEFORE . url_var::EQ . $db_id . '\b/';
        return preg_replace($pattern, url_var::EQ . $fixed_id, $content);
    }

    /**
     * replace the db ids within each list of ids of the content, e.g. the phrase ids of a value in
     * 'pl=999%2C2935' or '"phrase_ids": "2934,2935"', whose ids after the first are not behind a '='
     * public only so that the unit tests can check it (see coding_rule_tests)
     *
     * @param string $content the url lines or the html of a workflow step
     * @param array $norm_ids the db id => the fixed test id, like in normalize_ids
     * @return string the content with the db ids of each list replaced by the fixed test ids
     */
    function normalize_id_lists(string $content, array $norm_ids): string
    {
        return preg_replace_callback(self::ID_LIST_PATTERN,
            fn(array $match) => $this->normalize_list_ids($match[0], $norm_ids), $content);
    }

    /**
     * public only so that the unit tests can check it (see coding_rule_tests)
     *
     * @param string $list a list of ids e.g. "2934,2935" of the phrase ids of a value
     * @param array $norm_ids the db id => the fixed test id, like in normalize_ids
     * @return string the list with each known db id replaced by its fixed test id e.g. "999,997"
     */
    function normalize_list_ids(string $list, array $norm_ids): string
    {
        $parts = preg_split(self::ID_LIST_SEPARATOR, $list, -1, PREG_SPLIT_DELIM_CAPTURE);
        foreach ($parts as $pos => $part) {
            $db_id = (int)$part;
            // only an id is replaced and never a separator, with the same checks as normalize_ids
            if ((string)$db_id === $part and $db_id != 0
                and array_key_exists($db_id, $norm_ids) and $norm_ids[$db_id] != 0) {
                $parts[$pos] = (string)$norm_ids[$db_id];
            }
        }
        return implode('', $parts);
    }

    /**
     * the phrase ids of the workflow object that are normalized beside its own id; empty here,
     * because the phrase id of a word is the word id itself, which is already normalized
     *
     * @param int $id the current db id of the prime object of the workflow (0 if not known)
     * @return array the real phrase id => the fixed phrase id
     */
    protected function phrase_norm_ids(int $id): array
    {
        return [];
    }

    /**
     * remove the change log of the workflow object after the confirmed delete of a write run,
     * because the cleanup resets e.g. the word and source sequence (test_cleanup::cleanup), so the
     * next run adds the test object again with the same id and its history would show e.g. the
     * changes of this run; the entries without the test name e.g. a changed url are not removed by
     * the cleanup (cleanup_change_log_deleted), so they are removed by the id of the deleted object
     * an object that still exists keeps its log (see test_base::cleanup_change_log_of_deleted)
     *
     * @param object $dbo the workflow object as loaded before its delete
     * @return void
     */
    protected function cleanup_change_log_of_removed(object $dbo): void
    {
        // without a db id the object has never been written, so there is no log to remove and a
        // delete by the id 0 must never be sent
        if ($dbo->id() > 0) {
            $this->t->cleanup_change_log_of_deleted([$dbo]);
        }
    }

    /**
     * // TODO Prio 2 review
     * snapshot the url that the button of a workflow step calls into a parallel '<step>_url.txt' file
     * next to the html snapshot, so a reviewer sees the request the step sends. the file lines are:
     * the http method, the directly callable url (with the pod host), the standard url (numeric view id
     * and url var keys), the same url in the human readable format (code id and long url var keys) and
     * the human url as json. the volatile object id is normalized to the fixed id (docs/llm/testing.md)
     *
     * @param string $test_name the description and snapshot file path of the step
     * @param string $step the user reaction action const e.g. url_var::ACTION_SAVE
     * @param array $url_arr the url parameters of the step before the process step is added
     * @param string $method the http method the request is sent with (from the previous page's form)
     */
    protected function assert_wf_url(string $test_name, string $step, array $url_arr, string $method): void
    {
        // the user reaction adds the process step (e.g. save -> to confirm) to the request url
        $url_arr[url_var::STEP] = url_var::action_step($step);
        $script = api::HOST_SAME . api::MAIN_SCRIPT_EXT . url_var::PAR;
        $url_map = new url_mapper();
        // a form submit (save / *_confirmed) carries the named submit button marker so that view.php
        // routes the directly called url through url_to_action (which writes); without it the url just
        // re-renders the form. the marker is a control key, so it is only in the callable / standard url
        $request_arr = $url_arr;
        if (workflows::is_form_submit($step)) {
            $request_arr[url_var::POST_SUBMIT] = '';
        }
        $query = http_build_query($request_arr);
        // the call url has the full pod host so a developer can paste it into a browser and call it
        // directly; the standard url is the relative request the form sends
        $call_url = THIS_URL . api::MAIN_SCRIPT_EXT . url_var::PAR . $query;
        $std_url = $script . $query;
        $human_url = $script . $url_map->standard_url_to_human($url_arr, $this->msg);
        // the human url as a json object with the 8- / 9-prefixed vars grouped into subarrays
        $human_json = $url_map->human_url_to_json($url_arr, $this->msg);
        $content = $method . "\n" . $call_url . "\n" . $std_url . "\n" . $human_url . "\n" . $human_json;
        $content = $this->normalize_ids($content, $this->wf_id);
        // building the human url and json mapping reads from the database and compares against a file,
        // so a file timeout is used to avoid a false timeout
        $this->t->assert_file($test_name . '_url', $content,
            test_paths::RESOURCE . $test_name . '_url' . test_files::TXT, test_files::TXT, '', $this->t::TIMEOUT_LIMIT_FILE);
    }

    /**
     * check that the cancel button shown in the rendered html points to the view and object id that
     * the workflow navigates to next, so the simulated back/cancel step really follows the url that
     * the rendered button would call instead of a hand-built url that may drift from it
     *
     * @param string $html the rendered html that shows the cancel button
     * @param int $msk_id the view the cancel button is expected to return to e.g. views::WORD_ID
     * @param string $test_name the description of the step
     */
    protected function assert_button_url(string $html, int $msk_id, string $test_name): void
    {
        $hit = [];
        $mask_esc = preg_quote(url_var::MASK, '/');
        $id_esc = preg_quote(url_var::ID, '/');
        $btn_esc = preg_quote(html_base::BS_BTN_CANCEL, '/');
        $pattern = '/href="[^"]*[?&]' . $mask_esc . '=(\d+)&amp;' . $id_esc . '=(\d+)"[^>]*' . $btn_esc . '/';
        preg_match($pattern, $html, $hit);
        $btn_target = ($hit[1] ?? '') . workflows::NAME_SEP . ($hit[2] ?? '');
        $exp_target = $msk_id . workflows::NAME_SEP . $this->wf_id;
        $this->t->assert($test_name, $btn_target, $exp_target);
    }

    /**
     * snapshot a workflow step after replacing the values that are volatile between test runs
     * (the dynamically assigned object id, the change log add time / add user and the navbar user
     * role) with fixed text, so the result does not change every run
     *
     * @param string $test_name the description and snapshot file path of the step
     * @param string $html the rendered html of the step
     */
    protected function assert_wf_html(string $test_name, string $html): void
    {
        // replace the volatile object / back id (assigned dynamically on insert) with a fixed test id;
        // an add workflow has no id yet (wf_id 0), so there is nothing to normalize
        $html = $this->normalize_ids($html, $this->wf_id);
        // the change history of the test object shows the real change time and change user, both of
        // which vary per run; replace each change log time with a dummy time sequence (see below)
        $html = $this->normalize_change_log_time($html);
        $html = $this->normalize_navbar_role($html);
        // link to the pod like the views_by_id and views_by_object snapshots, so that a step opened
        // in the ide does not link to the ide preview server port (see test_base::link_to_pod)
        $html = $this->t->link_to_pod($html, THIS_URL);
        $this->t->assert_html_page($test_name, $html, $test_name);
    }

    /**
     * snapshot a workflow step after replacing the values that are volatile between test runs
     * (the dynamically assigned object id, the change log add time / add user and the navbar user
     * role) with fixed text, so the result does not change every run
     *
     * @param string $test_name the description and snapshot file path of the step
     * @param string $html the rendered html of the step
     * @param array $url_arr array of the url parameter
     */
    protected function assert_html(string $test_name, string $html, array $url_arr): void
    {
        // replace the volatile object / back id (assigned dynamically on insert) with a fixed test id;
        // an add workflow has no id yet (wf_id 0), so there is nothing to normalize
        $html = $this->normalize_ids($html, $url_arr[url_var::ID] ?? 0);
        // the change history of the test object shows the real change time and change user, both of
        // which vary per run; replace each change log time with a dummy time sequence (see below)
        $html = $this->normalize_change_log_time($html);
        $html = $this->normalize_navbar_role($html);
        // link to the pod like the views_by_id and views_by_object snapshots, so that a step opened
        // in the ide does not link to the ide preview server port (see test_base::link_to_pod)
        $html = $this->t->link_to_pod($html, THIS_URL);
        $this->t->assert_html_page($test_name, $html, $test_name);
    }

    /**
     * replace every change log time in the rendered html with the same dummy time
     * (workflows::WF_CHANGE_LOG_START), so that the snapshot does not vary with the real change time
     *
     * the times used to form a second by second sequence counted from the oldest entry, which reads
     * nicely but is derived from the number of entries: one change log row more or less - e.g.
     * because the object of the workflow was created by another test before - then moved every other
     * time and turned a one row difference into a diff of the whole page; the row order already shows
     * the sequence, so one repeated placeholder keeps the snapshot stable and says the same
     *
     * the whole time expression (the date time plus any trailing text up to the next tag) is replaced,
     * which covers both the change log table (a 'when' cell) and the edit view (a bare change line)
     *
     * @param string $html the rendered html of the workflow step
     * @return string the html with the change log times replaced by the dummy time
     */
    private function normalize_change_log_time(string $html): string
    {
        $pattern = '#\d{2}-\d{2}-\d{4} \d{2}:\d{2}[^<\n]*#';
        $time = new DateTime(workflows::WF_CHANGE_LOG_START);
        return preg_replace($pattern, $time->format('d-m-Y H:i:s'), $html);
    }

    /**
     * user::navbar_role() resolves the elevated role label only when the user profile cache is
     * loaded; that is not guaranteed across test runners (a missing profile gives an empty role
     * and a differing cache another role name), so any rendered role prefix is collapsed first and
     * the system test role is always shown in the navbar user menu to keep the snapshot deterministic
     *
     * @param string $html the rendered html of the step
     * @return string the html with the fixed navbar user role
     */
    private function normalize_navbar_role(string $html): string
    {
        $result = $html;
        $name = $this->req->msg->usr?->name();
        if ($name != null and $name != '') {
            // scope the role prefix to the navbar user menu (the <details class="user-menu"> block)
            // only, so it is never added to other occurrences of the user name on the page e.g. in
            // the change log 'who' column (the navbar_role label is a navbar-only display of the
            // requesting user, see user::navbar_role)
            $open = '<' . html_base::DETAILS . ' ' . html_base::CLASS_HTML . '="user-menu">';
            $close = '</' . html_base::DETAILS . '>';
            $start = strpos($html, $open);
            if ($start !== false) {
                $end = strpos($html, $close, $start);
                if ($end !== false) {
                    $end += strlen($close);
                    $navbar = substr($html, $start, $end - $start);
                    // collapse any elevated role prefix (see user::navbar_role) that the live render
                    // has added, so re-adding the fixed role below never stacks e.g. to 'system
                    // system test'; the display names of the elevated profiles have no const (csv)
                    foreach (self::NAVBAR_ROLE_NAMES as $role) {
                        $navbar = str_replace($role . ' ' . $name, $name, $navbar);
                    }
                    // then always show the fixed system test role in the navbar user menu
                    $navbar = str_replace($name, self::WF_FIXED_ROLE . ' ' . $name, $navbar);
                    $result = substr($html, 0, $start) . $navbar . substr($html, $end);
                }
            }
        }
        return $result;
    }

    /**
     * make sure the user with the given name has the password of this test run
     * (test_users::run_password) without rewriting an already matching hash;
     * the user is loaded fresh by name - the same key user::login uses - so the check and the
     * login always read the same database row, independent of the shared test user objects
     *
     * @param test_cleanup $t the test environment
     * @param string $usr_name the name of the test user that needs the test password
     * @return void
     */
    protected function ensure_test_password(test_cleanup $t, string $usr_name): void
    {
        $msg = new backend_user_message();
        $db_usr = new user();
        $db_usr->load_by_name($usr_name, $msg);
        $pw_hash = $db_usr->get_password();
        if ($pw_hash == null or !password_verify(test_users::run_password(), $pw_hash)) {
            $pw_msg = new backend_user_message($db_usr);
            $db_usr->set_password(test_users::run_password(), $pw_msg);
            $db_usr->save($pw_msg);
            $test_name = 'the test password is set for ' . $usr_name;
            $t->assert_msg($test_name, $pw_msg);
        }
        // check the written state the way the login will read it, so a later login failure
        // can be separated into a setup problem (this fails too) or a change in between
        $chk_usr = new user();
        $chk_usr->load_by_name($usr_name, $msg);
        $pw_ok = password_verify(test_users::run_password(), $chk_usr->get_password() ?? '');
        // the bcrypt hash checks and creation are intentionally slow,
        // so they are not charged to the assert timing
        $t->reset_section_timer();
        $test_name = 'the test password verifies for ' . $usr_name;
        $t->assert_true($test_name, $pw_ok);
    }

}