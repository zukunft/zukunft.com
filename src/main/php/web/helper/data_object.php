<?php

/*

    web/helper/data_object.php - frontend cache object
    --------------------------

    header object for all frontend data objects e.g. phrase_list, values, formulas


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

namespace Zukunft\ZukunftCom\main\php\web\helper;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

// including off child objects deactivated to avoid loops in including
//include_once html_paths::COMPONENT . 'component.php';
//include_once html_paths::COMPONENT . 'component_list.php';
//include_once html_paths::FORMULA . 'formula.php';
//include_once html_paths::FORMULA . 'formula_list.php';
//include_once html_paths::FORMULA . 'formula_link_list.php';
include_once html_paths::HTML . 'rest_call.php';
//include_once html_paths::LOG . 'change_log_list.php';
//include_once html_paths::PHRASE . 'phrase_list.php';
//include_once html_paths::REF . 'ref.php';
//include_once html_paths::REF . 'source.php';
//include_once html_paths::REF . 'source_list.php';
//include_once html_paths::REF . 'ref_list.php';
//include_once html_paths::RESULT . 'result_list.php';
//include_once html_paths::SANDBOX . 'db_object.php';
//include_once html_paths::SYSTEM . 'job_list.php';
//include_once html_paths::SYSTEM . 'sys_log_list.php';
//include_once html_paths::SYSTEM . 'system_time_list.php';
//include_once html_paths::TYPES . 'type_lists.php';
//include_once html_paths::USER . 'user_message.php';
//include_once html_paths::USER . 'user_log_sum_list.php';
//include_once html_paths::VALUE . 'value_list.php';
//include_once html_paths::VIEW . 'view.php';
//include_once html_paths::VIEW . 'view_list.php';
//include_once html_paths::USER . 'user.php';
//include_once html_paths::WORD . 'triple.php';
//include_once html_paths::WORD . 'word.php';
//include_once html_paths::WORD . 'word_list.php';
//include_once html_paths::WORD . 'triple_list.php';
include_once html_paths::SHARED_CONST . 'chars.php';
include_once html_paths::SHARED_CONST . 'def.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\component\component_list;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link_list;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;
use Zukunft\ZukunftCom\main\php\web\result\result_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\system\job_list;
use Zukunft\ZukunftCom\main\php\web\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\web\system\system_time_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_log_sum_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\triple_list;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\web\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Closure;
use DateTime;

class data_object
{

    /*
     *  object vars
     */

    // TODO Prio 3 measure and optimize memory versus speed
    //      by keeping either separate lists
    //      or generate always the word or triple list from the phrase list
    //      or generate always the phrase list from the word or triple list

    // the list of cached words
    // using more memory instead of recreating the list every time
    private bool $wrd_lst_dirty = false;

    // TODO Prio 1 review the user_message as parameter
    public word_list $wrd_lst {
        get {
            if ($this->wrd_lst_dirty) {
                if (!$this->phr_lst_dirty) {
                    $cache_msg = new user_message(); // not reported: a property hook takes no caller message
                    $this->wrd_lst->merge($this->phr_lst->word_list($cache_msg), $cache_msg);
                }
                $this->wrd_lst_dirty = false;
            }
            return $this->wrd_lst;
        }
        set(word_list $value) {
            $this->wrd_lst = $value;
            $this->wrd_lst_dirty = false;
            $this->phr_lst_dirty = true;
        }
    }

    // the list of cached triples
    // using more memory instead of recreating the list every time
    private bool $trp_lst_dirty = false;
    public triple_list $trp_lst {
        get {
            if ($this->trp_lst_dirty) {
                if (!$this->phr_lst_dirty) {
                    $cache_msg = new user_message(); // not reported: a property hook takes no caller message
                    $this->trp_lst->merge($this->phr_lst->triple_list($cache_msg), $cache_msg);
                }
                $this->trp_lst_dirty = false;
            }
            return $this->trp_lst;
        }
        set(triple_list $value) {
            $this->trp_lst = $value;
            $this->trp_lst_dirty = false;
            $this->phr_lst_dirty = true;
        }
    }

    // the list of cached phrases
    // using more memory instead of recreating the list every time
    // true if the phrase list is not inline with the word and triple list
    private bool $phr_lst_dirty = false;
    public phrase_list $phr_lst {
        get {
            if ($this->phr_lst_dirty) {
                $cache_msg = new user_message(); // not reported: a property hook takes no caller message
                if (!$this->wrd_lst_dirty) {
                    $this->phr_lst->merge($this->wrd_lst->phrase_list($cache_msg), $cache_msg);
                }
                if (!$this->trp_lst_dirty) {
                    $this->phr_lst->merge($this->trp_lst->phrase_list($cache_msg), $cache_msg);
                }
                $this->phr_lst_dirty = false;
            }
            return $this->phr_lst;
        }
        set(phrase_list $value) {
            $this->phr_lst = $value;
            $this->wrd_lst_dirty = true;
            $this->trp_lst_dirty = true;
            $this->phr_lst_dirty = false;
        }
    }

    public source_list $src_lst {
        set(source_list $value) {
            $this->src_lst = $value;
        }
    }
    public ref_list $ref_lst {
        set(ref_list $value) {
            $this->ref_lst = $value;
        }
    }
    public value_list $val_lst {
        set(value_list $value) {
            $this->val_lst = $value;
            // a new list holds none of the loaded values of a phrase list
            $this->val_phr_keys = [];
        }
    }
    // the sorted phrase ids of each phrase list whose values are in the value list (see add_values_of)
    private array $val_phr_keys = [];
    public formula_list $frm_lst;
    // the phrases used as the to side of the "is a" triples, i.e. the categories a word can be defined as
    public phrase_list $ctg_lst;
    public formula_link_list $frm_lnk_lst;
    public result_list $res_lst {
        set(result_list $value) {
            $this->res_lst = $value;
            // a new list holds none of the loaded results of a phrase
            $this->res_phr_ids = [];
            $this->res_ctx_by_phr = [];
        }
    }
    public view_list $msk_lst;
    // the ids of the phrases whose results are in the result list (see add_results_of)
    private array $res_phr_ids = [];
    // per phrase id the contexts within which its results are in the result list (see add_results_within)
    private array $res_ctx_by_phr = [];
    // the children of the list triples of the start page table e.g. every reason that "populism
    // reason" links, and the links to its problems e.g. the calculator that refines global
    // warming with the links of these calculators e.g. that it also refines potential loss,
    // kept out of the phrase list, because it also fills e.g. the phrase selectors
    // of later pages; null if not yet loaded (see ui_list::add_start_page_data)
    public ?phrase_list $start_lst_children = null;
    // the view of the page, set by view_exe::show, so that a component can show its name
    // (system_page::view_title); kept out of the view list, which a filled list makes the
    // view selectors take as the complete list of views (ui_select::view_list_for)
    public ?view $msk = null;
    private component_list $cmp_lst;
    // TODO Prio 2 rename to $typ_lst together with its about 265 uses in src/main and src/test in an own change
    public ?type_lists $typ_lst_cache = null;

    // the user-specific frontend configuration (loaded once at request start)
    public ?config $cfg = null;

    // the interactive debug level (0 = off) set once at request start from the url
    public int $debug = 0;

    // the session user
    public user $usr;
    // the code id of the known language of the page for the links e.g. "de"; null for a url without a known language
    public ?string $lan = null;

    public change_log_list $chg_log;

    // the open system errors related to the session user
    public sys_log_list $sys_log;

    // the given data of the admin dashboard, so that a test shows fixed entries without a backend call
    public sys_log_list $adm_sys_log;
    public job_list $adm_job_lst;
    public system_time_list $adm_sys_tim_lst;
    public user_log_sum_list $adm_usr_log_sum_lst;
    // the time of the data snap that decides e.g. if a job is delayed; null for the time of the request
    public ?DateTime $snap_time = null;

    // for warning and errors while filling the data_object
    private user_message $msg;
    // set to false if the api should not be used to reload missing data e.g. for unit tests
    public bool $online;
    // true if one phraseData answer has filled the phrases, values and results of the page
    // (view_exe::add_calculator_data), so that no part of them is loaded again
    public bool $page_data_complete = false;
    // the phraseData answer of the page, which the calculator page embeds as the seed of its script
    public array $page_data = [];
    // the column names per column tier selection of the value tables of the page
    // (value_list::tier_names), which the tooltips of the column menu of the navbar name
    public array $tier_names = [];
    // true if a value table of the page has own columns, so that the column menu of the navbar offers the values that fit none of them
    public bool $table_own_columns = false;
    // the csv of the value tables of the page, which the entry point sends as a download, and the name of the first table for the file name
    public string $table_csv = '';
    public string $table_csv_name = '';
    // the export of the selected phrases that the entry point sends as a download (see frontend::export_file),
    // its file name without the extension and its format, one of the url_var::EXPORT_FORMAT_* values
    public string $download = '';
    public string $download_name = '';
    public string $download_format = '';
    // the seconds the frontend has waited for the backend (rest_call::api_call), so that the
    // time of creating a page can be split into the frontend work and the api wait
    public float $api_wait = 0;
    // the part of the api wait that has been booked to the time report already (see take_api_wait)
    private float $api_wait_booked = 0;
    // of the wait not yet booked the seconds per backend step e.g. that the json of a slow answer
    // has named (see rest_call::time_steps_of)
    public array $api_steps = [];
    // the seconds per component type that the html creation has taken without the api wait and
    // that are not yet booked to the time report (see start_html_step)
    public array $html_steps = [];
    // the start of the request if the loading text has been sent (see frontend::send_loading_start),
    // so that each api call shows its step below it; 0 if no loading text has been sent
    public float $loading_since = 0;
    // the step that has been sent last, so that the same step of the next api call is not sent again
    public string $loading_step = '';
    // the seconds between two steps of the page creation below the loading text, which is the response time target
    // like for the status lines of the api (see build_step_due)
    public float $loading_period = def::FALLBACK_RESPONSE_TIME_TARGET;
    // the time of the last line below the loading text, so that a step of the page creation is sent only once per period
    public float $loading_last = 0;
    // per component that is being rendered its start, the api wait at the start and the time of
    // the components within it, the outermost first
    private array $html_step_starts = [];
    // called with the name of each step at its end, so that the test log can show what a long page creation does,
    // and with a closure for the detail of a long step; null outside the tests
    public ?Closure $on_step = null;


    /*
     * construct and map
     */

    /**
     * init the data object vars and set the lists based on the given api json
     * @param string|null $api_json string with the api json message to fill the list
     */
    function __construct(?string $api_json = null)
    {
        $this->msg = new user_message(); // an object field of this cache, not the message of a request
        if ($api_json != null) {
            $this->val_lst = new value_list();
            $this->res_lst = new result_list();
            $this->src_lst = new source_list();
            $this->ref_lst = new ref_list();
            $this->adm_sys_log = new sys_log_list();
            $this->adm_job_lst = new job_list();
            $this->adm_sys_tim_lst = new system_time_list();
            $this->adm_usr_log_sum_lst = new user_log_sum_list();
            $this->set_from_json($api_json, $this->msg);
            $this->usr = new user();
        } else {
            $this->reset();
        }
    }

    // TODO Prio 2 add the view link lists to the cache when a page shows them
    //      (docs/llm/pending_prio_2.md "### view add, view select and view edit")
    function reset(): void
    {
        $this->usr = new user();
        $this->wrd_lst_dirty = true;
        $this->wrd_lst = new word_list();
        $this->trp_lst_dirty = true;
        $this->trp_lst = new triple_list();
        $this->phr_lst_dirty = true;
        $this->phr_lst = new phrase_list();
        $this->src_lst = new source_list();
        $this->ref_lst = new ref_list();
        $this->val_lst = new value_list();
        $this->frm_lst = new formula_list();
        $this->ctg_lst = new phrase_list();
        $this->frm_lnk_lst = new formula_link_list();
        $this->res_lst = new result_list();
        $this->msk_lst = new view_list();
        $this->msk = null;
        $this->cmp_lst = new component_list();
        $this->chg_log = new change_log_list();
        $this->sys_log = new sys_log_list();
        $this->adm_sys_log = new sys_log_list();
        $this->adm_job_lst = new job_list();
        $this->adm_sys_tim_lst = new system_time_list();
        $this->adm_usr_log_sum_lst = new user_log_sum_list();
        $this->snap_time = null;
        $this->online = true;
        $this->page_data_complete = false;
        $this->page_data = [];
    }


    /*
     * set and get
     */

    /**
     * set the vars of these list display objects bases on the api message
     * @param string $json_api_msg an api json message as a string
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the object is filled
     */
    function set_from_json(string $json_api_msg, user_message $usr_msg): bool
    {
        $this->reset();
        $json_array = rest_call::json_of_message($json_api_msg, $this::class, $usr_msg) ?? [];
        if (array_key_exists(json_fields::WORDS, $json_array)) {
            $msg = $this->wrd_lst->api_mapper($json_array[json_fields::WORDS]);
            $usr_msg->merge($msg);
        }
        return $usr_msg->is_ok();
    }

    function refresh_words_via_api(user_message $msg): bool
    {
        if ($this->online) {
            $this->wrd_lst->reload($msg);
        }
        return $msg->is_ok();
    }


    /**
     * @return word_list with the words of this data object
     */
    function word_list(): word_list
    {
        return $this->wrd_lst;
    }

    /**
     * @return triple_list with the triples of this data object
     */
    function triple_list(): triple_list
    {
        return $this->trp_lst;
    }

    /**
     * @return phrase_list with the phrases of this data object
     */
    function phrase_list(): phrase_list
    {
        return $this->phr_lst;
    }

    /**
     * set the source_list of this data object
     * @param source_list $src_lst
     */
    function set_source_list(source_list $src_lst): void
    {
        $this->src_lst = $src_lst;
    }

    /**
     * @return source_list with the sources of this data object
     */
    function source_list(): source_list
    {
        return $this->src_lst;
    }

    /**
     * set the ref_list of this data object
     * @param ref_list $ref_lst
     */
    function set_ref_list(ref_list $ref_lst): void
    {
        $this->ref_lst = $ref_lst;
    }

    /**
     * @return ref_list with the refs of this data object
     */
    function ref_list(): ref_list
    {
        return $this->ref_lst;
    }

    /**
     * set the value_list of this data object
     * @param value_list $val_lst
     */
    function set_value_list(value_list $val_lst): void
    {
        $this->val_lst = $val_lst;
    }

    /**
     * @return value_list with the value of this data object
     */
    function value_list(): value_list
    {
        return $this->val_lst;
    }

    /**
     * add the values of any of the given phrases to the value list, loaded once per request,
     * because many cells and results of a calculator page ask the values of the same phrases
     *
     * @param phrase_list $phr_lst the phrases whose values should be loaded
     * @param user_message $msg to report a problem of the api message to the user
     * @return void
     */
    function load_values_of(phrase_list $phr_lst, user_message $msg): void
    {
        if ($this->online and !$this->page_data_complete and !$this->has_values_of($phr_lst)) {
            $val_lst = new value_list();
            $val_lst->load_by_phr_lst($phr_lst, $msg);
            // also an empty answer is kept, so that phrases without values are not asked again
            $this->add_values_of($phr_lst, $val_lst, $msg);
        }
    }

    /**
     * @param phrase_list $phr_lst the phrases of a value load
     * @return bool true if the values of exactly these phrases, in any order, are in the value list
     */
    function has_values_of(phrase_list $phr_lst): bool
    {
        return array_key_exists($this->values_key($phr_lst), $this->val_phr_keys);
    }

    /**
     * add the loaded values of a phrase list to the value list, which can hold other values already
     *
     * @param phrase_list $phr_lst the phrases whose values have been loaded
     * @param value_list $val_lst the loaded values, also if empty
     * @param user_message $msg to report a problem of the merge
     * @return void
     */
    function add_values_of(phrase_list $phr_lst, value_list $val_lst, user_message $msg): void
    {
        $this->val_phr_keys[$this->values_key($phr_lst)] = true;
        // add skips a value that the list has already
        $this->val_lst->merge($val_lst, $msg);
    }

    /**
     * @param phrase_list $phr_lst the phrases of a value load
     * @return string all phrase ids sorted, so that the same phrases in another order give the same key
     */
    private function values_key(phrase_list $phr_lst): string
    {
        $ids = $phr_lst->ids();
        sort($ids);
        return implode(chars::SEPARATOR, $ids);
    }

    /**
     * set the formula_link_list of this data object
     * @param formula_link_list $frm_lnk_lst
     */
    function set_formula_link_list(formula_link_list $frm_lnk_lst): void
    {
        $this->frm_lnk_lst = $frm_lnk_lst;
    }

    /**
     * @return formula_link_list with the formula links of this data object
     */
    function formula_link_list(): formula_link_list
    {
        return $this->frm_lnk_lst;
    }

    /**
     * set the result_list of this data object
     * @param result_list $res_lst
     */
    function set_result_list(result_list $res_lst): void
    {
        $this->res_lst = $res_lst;
    }

    /**
     * @param int $phr_id the id of the phrase of a page
     * @return bool true if the results of the phrase have been loaded into the result list
     *              (see add_results_of), which can hold the results of other phrases too
     */
    function has_results_of(int $phr_id): bool
    {
        return in_array($phr_id, $this->res_phr_ids);
    }

    /**
     * add the loaded results of a phrase to the result list, which can hold the results of
     * other phrases already, e.g. of a table on the same page
     *
     * @param int $phr_id the id of the phrase whose results have been loaded
     * @param result_list $res_lst the loaded results of the phrase
     * @return void
     */
    function add_results_of(int $phr_id, result_list $res_lst): void
    {
        $this->res_phr_ids[] = $phr_id;
        $this->add_results($res_lst);
    }

    /**
     * @param int $phr_id the id of the phrase of a missing operand
     * @param array $ctx_ids the phrase ids that the needed results may have at most; empty for any context
     * @return bool true if all results of the phrase or its results within a context that includes the given one are loaded
     */
    function has_results_within(int $phr_id, array $ctx_ids): bool
    {
        $result = $this->has_results_of($phr_id);
        foreach ($this->res_ctx_by_phr[$phr_id] ?? [] as $loaded_ids) {
            if (array_diff($ctx_ids, $loaded_ids) == []) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * add the loaded results of phrases within a context, e.g. of the missing operands of a table
     *
     * @param array $phr_ids the ids of the phrases whose results within the context have been loaded completely
     * @param array $ctx_ids the phrase ids that the loaded results have at most
     * @param result_list $res_lst the loaded results
     * @return void
     */
    function add_results_within(array $phr_ids, array $ctx_ids, result_list $res_lst): void
    {
        foreach ($phr_ids as $phr_id) {
            $this->res_ctx_by_phr[$phr_id][] = $ctx_ids;
        }
        $this->add_results($res_lst);
    }

    /**
     * @param result_list $res_lst the loaded results that are added to the result list of the page
     * @return void
     */
    private function add_results(result_list $res_lst): void
    {
        foreach ($res_lst->lst() as $res) {
            // add_result skips a result that the list has already
            $this->res_lst->add_result($res);
        }
    }

    /**
     * @return result_list with the results of this data object
     */
    function result_list(): result_list
    {
        return $this->res_lst;
    }

    /**
     * set the formula_list of this data object
     * @param formula_list $frm_lst
     */
    function set_formula_list(formula_list $frm_lst): void
    {
        $this->frm_lst = $frm_lst;
    }

    /**
     * @return formula_list with the formulas of this data object
     */
    function formula_list(): formula_list
    {
        return $this->frm_lst;
    }

    /**
     * set the view_list of this data object
     * @param view_list $msk_lst
     */
    function set_view_list(view_list $msk_lst): void
    {
        $this->msk_lst = $msk_lst;
    }

    /**
     * set the view_list of this data object
     * @param view_list $msk_lst
     */
    function merge_view_list(view_list $msk_lst, user_message $msg): void
    {
        $this->msk_lst->merge($msk_lst, $msg);
    }

    /**
     * @return view_list with the views of this data object
     */
    function view_list(): view_list
    {
        return $this->msk_lst;
    }

    /**
     * the view with its name from the request cache, asked in both view caches, because the
     * system views are in the type list cache that is filled for every page rendering and the
     * user views are in the view list of this request cache
     *
     * @param int|null $id the database id of the wanted view or null if the field is not set
     * @return view|null the cached view with its name or null if it is not cached
     */
    function get_view_by_id(?int $id): ?view
    {
        $result = null;
        if ($id != null and $id != 0) {
            $result = $this->typ_lst_cache?->get_view_by_id($id);
            // asked with has_id, because a get of a missing id writes a log entry
            if ($result == null and $this->msk_lst->has_id($id)) {
                $result = $this->msk_lst->get($id);
            }
        }
        return $result;
    }

    /**
     * @param int $id the database id of the view e.g. of the page that shows a component
     * @return string the code id of the cached view e.g. views::PROCESS_CATCH_MAIN or an empty string for a user view or a view not cached
     */
    function view_code_id(int $id): string
    {
        $result = '';
        $msk = $this->get_view_by_id($id);
        if ($msk != null) {
            $result = $msk->code_id ?? '';
        }
        return $result;
    }

    /**
     * the api json of an object completed by the fields of the cached object with the same class and id,
     * so that e.g. an api message with only the id of a word is mapped with the name of the cached word;
     * the json is completed before the mapping, because each api_mapper resets the fields that its json lacks
     *
     * @param db_object $dbo the frontend object that the json is mapped to e.g. an empty word
     * @param array $json the api json of the object e.g. with only the id
     * @param user_message $msg to collect the problems of the api json of the cached object
     * @return array the api json with the fields of the cached object that the given json lacks
     */
    function api_json_with_cache(db_object $dbo, array $json, user_message $msg): array
    {
        $result = $json;
        $cached = $this->cached_by_id($dbo::class, $json[json_fields::ID] ?? 0);
        if ($cached != null) {
            // the given fields win, because they are newer than the cache
            $result = array_merge($cached->api_array([], $msg), $json);
        }
        return $result;
    }

    /**
     * @param string $class the frontend class of the object e.g. word::class
     * @param int|string $id the database id of the object
     * @return db_object|null the cached object or null if this cache has none of this class and id
     */
    private function cached_by_id(string $class, int|string $id): ?db_object
    {
        $lst = match ($class) {
            word::class => $this->wrd_lst,
            triple::class => $this->trp_lst,
            source::class => $this->src_lst,
            ref::class => $this->ref_lst,
            formula::class => $this->frm_lst,
            component::class => $this->cmp_lst,
            default => null,
        };
        $result = null;
        // a view is cached in the type list or the view list (see get_view_by_id)
        if ($class == view::class) {
            $result = $this->get_view_by_id((int)$id);
        } elseif ($lst != null and $id != 0 and $lst->has_id($id)) {
            // asked with has_id, because a get of a missing id writes a log entry
            $result = $lst->get($id);
        }
        return $result;
    }

    /**
     * @return bool true if this context object contains a view list
     */
    function has_view_list(): bool
    {
        if ($this->msk_lst->count() > 0) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @return array with a list of suggested im- and export file names
     */
    function file_list(): array
    {
        // TODO Prio 3 create this function
        return [];
    }

    /**
     * @return bool true if this context object contains a list of suggested im- and export file names
     */
    function has_file_list(): bool
    {
        // TODO Prio 3 create this function
        return false;
    }

    /**
     * set the component_list of this data object
     * @param component_list $cmp_lst
     */
    function set_component_list(component_list $cmp_lst): void
    {
        $this->cmp_lst = $cmp_lst;
    }

    /**
     * @return component_list with the components of this data object
     */
    function component_list(): component_list
    {
        return $this->cmp_lst;
    }

    /**
     * @return bool true if this context object contains at least some phrases
     */
    function has_phrases(): bool
    {
        if ($this->phr_lst->count() > 0) {
            return true;
        } else {
            return false;
        }
    }

    function add_phrases(phrase_list $phr_lst, user_message $msg): void
    {
        foreach ($phr_lst->lst() as $phr) {
            $this->phr_lst->add($phr, $msg);
        }
        $this->wrd_lst_dirty = true;
        $this->trp_lst_dirty = true;
    }

    function ref_list_cloned(): ref_list
    {
        return clone $this->ref_lst;
    }

    function value_list_cloned(): value_list
    {
        return clone $this->val_lst;
    }

    /**
     * @return bool true if this context object contains at least some phrases
     */
    function has_changes(): bool
    {
        return !$this->chg_log->is_empty();
    }

    function add_changes(change_log_list $chg_log, user_message $msg): void
    {
        foreach ($chg_log->lst() as $log) {
            $this->chg_log->add($log, $msg);
        }
    }

    /**
     * add the csv of a value table of the page; several tables are separated by an empty line
     *
     * @param string $csv the csv of the table, empty if the url does not ask for the export
     * @param string $name the name of the phrase of the table, of which the first names the file
     */
    function add_table_csv(string $csv, string $name): void
    {
        if ($csv != '') {
            $this->table_csv .= ($this->table_csv == '' ? '' : "\n") . $csv;
            $this->table_csv_name = $this->table_csv_name == '' ? $name : $this->table_csv_name;
        }
    }

    /**
     * add the column names of a value table of the page, so that the column menu of the navbar
     * names the columns of every table of the page, each name once per column tier selection
     *
     * @param array $tier_names per column tier selection the column names of one table
     */
    function add_tier_names(array $tier_names): void
    {
        foreach ($tier_names as $tiers => $names) {
            $known = $this->tier_names[$tiers] ?? [];
            $merged = array_merge($known, $names);
            $this->tier_names[$tiers] = array_values(array_unique($merged));
        }
    }

    /**
     * @return change_log_list the cache of the relevant change log entries
     */
    function change_log(): change_log_list
    {
        return $this->chg_log;
    }

    /**
     * @return bool true if this context object contains at least one system log entry
     */
    function has_sys_log(): bool
    {
        return !$this->sys_log->is_empty();
    }

    /**
     * @return sys_log_list the cache of the open system errors related to the session user
     */
    function sys_log_list(): sys_log_list
    {
        return $this->sys_log;
    }

    /**
     * @param array $steps the seconds per backend step of one api answer (see rest_call::time_steps_of)
     * @return void
     */
    function add_api_steps(array $steps): void
    {
        foreach ($steps as $cat => $seconds) {
            $this->api_steps[$cat] = ($this->api_steps[$cat] ?? 0) + $seconds;
        }
    }

    /**
     * @return float the seconds that the frontend has waited for the backend since the last call,
     *               which are booked to the time report by the caller (see frontend::book_times)
     */
    function take_api_wait(): float
    {
        $result = $this->api_wait - $this->api_wait_booked;
        $this->api_wait_booked = $this->api_wait;
        return $result;
    }

    /**
     * @return array the seconds per backend step of the api wait since the last call
     */
    function take_api_steps(): array
    {
        $result = $this->api_steps;
        $this->api_steps = [];
        return $result;
    }

    /**
     * @return array the seconds per component type of the html creation since the last call
     */
    function take_html_steps(): array
    {
        $result = $this->html_steps;
        $this->html_steps = [];
        return $result;
    }

    /**
     * start the timing of the html creation of a component (see end_html_step)
     *
     * @param float $now the microtime of the start
     * @return void
     */
    function start_html_step(float $now): void
    {
        $this->html_step_starts[] = [$now, $this->api_wait, 0.0];
    }

    /**
     * add the html creation time of a component to its component type, without the api wait and
     * without the components within it, which are counted for their own type
     *
     * @param string $cmp_typ the code id of the type of the component e.g. "text"
     * @param float $now the microtime of the end
     * @return void
     */
    function end_html_step(string $cmp_typ, float $now): void
    {
        $step_start = array_pop($this->html_step_starts);
        if ($step_start != null) {
            [$start, $wait_start, $within] = $step_start;
            $total = $now - $start - ($this->api_wait - $wait_start);
            $this->html_steps[$cmp_typ] = ($this->html_steps[$cmp_typ] ?? 0) + $total - $within;
            // the component around this one leaves the time of this one to this component type
            $outer = array_key_last($this->html_step_starts);
            if ($outer !== null) {
                $this->html_step_starts[$outer][2] += $total;
            }
        }
        if ($this->on_step !== null) {
            ($this->on_step)($cmp_typ);
        }
    }

    /**
     * name the step that runs again while it runs, so that the test log shows a long php loop within one step e.g.
     * the calculation of the calculator copies, which reads no sql and ends no step for many seconds
     *
     * @param string $step the name of the step that runs e.g. ui_list::STEP_CALC_COPIES
     * @param Closure|null $detail returns the data that the step works on e.g. the result that is calculated;
     *                             called only if the test log writes a line, because e.g. a result name is costly
     * @return void
     */
    function progress(string $step, ?Closure $detail = null): void
    {
        if ($this->on_step !== null) {
            ($this->on_step)($step, $detail);
        }
    }

    /**
     * time one step of the html creation of a component e.g. the check of the results of a table, which is
     * then booked under its own name and not under the component type around it (see end_html_step)
     *
     * @param string $name the name of the step in the time report e.g. "table result check"
     * @param callable $step the function of the step
     * @return mixed the result of the step
     */
    function html_step(string $name, callable $step): mixed
    {
        $this->start_html_step(microtime(true));
        $result = $step();
        $this->end_html_step($name, microtime(true));
        return $result;
    }

    /**
     * @param float $now the microtime now
     * @return bool true if the loading text is shown and its last line is at least one period ago, so that a step
     *              of the page creation is shown (see rest_call::send_build_step); a page has many components and
     *              each line is part of the page, so not every component is named
     */
    function build_step_due(float $now): bool
    {
        $result = ($this->loading_since > 0 and $now - $this->loading_last >= $this->loading_period);
        return $result;
    }



    /*
     * fill
     */

    /**
     * add the database id of the known test views to view list
     * @return void
     */
    function add_id_to_views(): void
    {
        $views = new views();
        $msk_lst = $this->msk_lst;
        foreach ($msk_lst->lst() as $msk) {
            if ($msk->id == 0) {
                $code_id = $msk->code_id;
                if ($code_id != null) {
                    $msk->id = $views->code_id_to_id($code_id);
                }
            }
        }
    }

    /**
     * add the database id to the components that the views of this cache know only by name,
     * like add_id_to_views does it for the views themselves
     *
     * @param user_message $msg to report a problem of the cache read; a component that the cache
     *                          does not know keeps its empty id, like a view of add_id_to_views
     * @return void
     */
    function add_components_to_views(user_message $msg): void
    {
        $msk_lst = $this->msk_lst;
        foreach ($msk_lst->lst() as $msk) {
            if ($msk->id > 0) {
                foreach ($msk->get_component_list()->lst() as $cmp) {
                    // the name is the only key of a component that is not yet in the database,
                    // so the id of the cached component with the same name is the missing one
                    if ($cmp->id == 0) {
                        $filled = $this->component_list()->get_by_name($cmp->name(), $msg);
                        if ($filled != null) {
                            $cmp->id = $filled->id();
                        }
                    }
                }
            }
        }
    }
}
