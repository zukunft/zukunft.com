<?php

/*

    model/export/phrase_data.php - all data of one phrase in the import format with the database ids
    ----------------------------

    $phd is the suggested var name

    the answer of api/phraseData; every object carries its database id, because the answer is for
    a client of this pod e.g. the calculator editor and not for another pod; a result carries its
    group id like in the result api, so that a client finds the same result by the same id
    (src/test/resources/api/phrase_data/phrase_data_pv_install.json is a sample)

    the walk (phrase_data_walks) decides where the data starts
    - VALUE (the default): the phrase alone, so the data are the values that have the phrase
    - FROM: the walked phrases, e.g. the whole calculator tree of a calculator page

    the data of a phrase are
    - for the from walk the walked phrases: the phrase, the triples it is built from (the chain ends before a word
      e.g. sector of sector of revenue, because every page shares a word) and every triple whose from
      side is a walked phrase; the to side of a triple is walked too if it is an item ("has a")
      e.g. "PV capacity" of "PV installation input PV capacity", because the to side of another
      triple is a category e.g. "climate solution", which links to the data of other phrases
    - the keywords of the calculator and of the input fields (triples::CALCULATOR_KEYWORDS) are
      never walked, because every page phrase links to them; a phrase selector field follows its
      calculator rule instead and adds its options, the phrases that "is a" the field phrase,
      and a repeated input adds its instances, the phrases that "is a" the item phrase
    - the table keywords (triples::TABLE_KEYWORDS) are never walked either and the choice of a table
      parameter is a leaf e.g. normal of "sector of revenue density"; a phrase with own columns adds
      the rows of its table, the phrases that "is a" or "is part of" it with their values and results
      e.g. "ABB Electrification" for "sector of revenue"
    - the values of the phrase resp. of the walked triples with all their phrases, the formulas of these phrases
      (not of the sides that only name a triple e.g. export of export (system)) with the phrases they use, the labels, hints and flags (triples::CALCULATOR_PROPERTIES) and the
      symbols, acronyms and aliases (verbs::NAME_VERBS) of the phrases, the phrases that every
      triple is built from, the sources of the values and the sources that a description names
      by a placeholder e.g. {source:name}, also without a value of the source
    - on request the results of the phrase with their context, the phrases that select the
      values used for the calculation, and the phrases of both

    the data is in the language of the request: the walk and the export run in the default language,
    then the names and the descriptions of the words, triples, formulas and sources are set in the
    language at every place that names them, but a name that the scripts of the page find by their
    name e.g. a keyword stays in the default language (docs/json_structure.md "Language")

    The main sections of this object are
    - export:            the json array of the phrase data
    - walk:              the phrases that are followed and the keywords that are not
    - add:               the phrases that the walked phrases need
    - internal:          the header and the objects with their id
    - language:          the names and texts of the data in the language of the request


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

namespace Zukunft\ZukunftCom\main\php\cfg\export;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::API_OBJECT . 'api_message.php';
include_once paths::EXPORT . 'export_type.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_FORMULA . 'expression.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_HELPER . 'combine_named.php';
include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
include_once paths::MODEL_SANDBOX . 'sandbox_value.php';
include_once paths::MODEL_PHRASE . 'phr_ids.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_REF . 'source_list.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::SHARED_CONST . 'chars.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'foaf_direction.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'phrase_data_walks.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\api\api_message;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\formula\expression;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\def as shared_def;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\phrase_data_walks;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use DateTime;

class phrase_data
{

    // the seconds of php time for the export of one phrase: a calculator with many phrases maps thousands of rows,
    // which can take more than the 30 seconds of max_execution_time, e.g. while other pages are created at the same
    // time; as long as a report (calculator_report::MAX_TIME_SEC), which reads its page data from this export, so
    // that the export never ends a report that is still within its own time
    const int MAX_TIME_SEC = 600;
    // the time format of the header e.g. 2026-10-16 01:40:00
    const string TIME_FORMAT = 'Y-m-d H:i:s';
    // a source that a text names by its placeholder e.g. {source:ABB Ltd, ...} (web calculator::text_sources)
    const string SOURCE_PLACEHOLDER_PATTERN = '/\{source:([^{}]+)\}/';
    // the separator of the from, verb and to of a triple without name in the data, which the names in a language find
    const string LINK_KEY_SEP = '|';
    // the json fields of the parts of the data whose objects have a name and texts in a language, in the order in
    // which a name in the language is taken, so that a word keeps its name if a formula has the same one
    const array LANGUAGE_PARTS = [
        json_fields::WORDS,
        json_fields::TRIPLES,
        json_fields::FORMULAS,
        json_fields::SOURCES
    ];
    // the json fields of the parts of the data that only name the objects of the data
    const array REFERENCE_PARTS = [
        json_fields::VALUES,
        json_fields::RESULTS
    ];
    // the json fields that name one object of the data e.g. the from of a triple or the source of a value
    const array NAME_FIELDS = [
        json_fields::EX_FROM,
        json_fields::EX_TO,
        json_fields::SOURCE_NAME,
        json_fields::FORMULA_NAME
    ];
    // the json fields that name a list of objects of the data e.g. the words of a value or the context of a result
    const array NAME_LIST_FIELDS = [
        json_fields::WORDS,
        json_fields::CONTEXT,
        json_fields::ASSIGNED
    ];
    // the names that the scripts of the calculator page find by their name, which therefore stay in the default
    // language in the data of every language, like the keywords (system_page::CALC_PAGE_KEYWORD_NAMES and
    // calculator_json.js PRIOR_NAME and EXPECTED_WORD)
    const array FIXED_NAMES = [
        triples::SYSTEM_CALCULATOR,
        triples::CSV_CONTEXT,
        words::CONFIDENCE,
        words::CONVERTED,
        words::EXPECTED,
        phrase_types::PRIOR_NAME
    ];


    /*
     * export
     */

    /**
     * the phrase that a request selects by the id or, without an id, by the name in the language of the request,
     * because the page shows the names in this language
     *
     * @param array $url_arr the url vars of the request
     * @param user_message $msg with the requesting user and the language, to report a name that no phrase has
     * @return int|null the phrase id, zero if the request names no phrase and null if the named phrase is not found
     */
    function requested_id(array $url_arr, user_message $msg): ?int
    {
        $id = $url_arr[url_var::ID] ?? '';
        $name = $url_arr[url_var::NAME] ?? '';
        $result = is_string($id) ? (int)$id : 0;
        // a list in the url is no name
        if ($id === '' and is_string($name) and $name != '') {
            $phr = new phrase($msg->usr);
            $phr->load_by_name_in_language($name, $msg);
            if ($phr->id() != 0 and $phr->is_readable_by($msg->usr)) {
                $result = $phr->id();
            } else {
                // the same message for a private phrase, so that the user does not learn that it exists
                $msg->add(msg_id::PHRASE_NAME_NOT_FOUND, [msg_id::VAR_NAME => $name]);
                $result = null;
            }
        }
        return $result;
    }

    /**
     * all data of one phrase in the import format with the database id of each object
     * and with the names and texts in the language of the request (in_language)
     *
     * @param int $phr_id the id of the requested phrase e.g. -2757 for the triple example PV installation
     * @param phrase_data_walks $walk VALUE for the values of the phrase, FROM for the triples on its from side
     * @param bool $incl_res true to add the results of the phrase
     * @param user_message $msg with the requesting user and the language of the request, to report e.g. a phrase that does not exist
     * @return array the json array of the phrase data or an empty array if the phrase does not exist
     */
    function export_json(int $phr_id, phrase_data_walks $walk, bool $incl_res, user_message $msg): array
    {
        $result = [];
        $phr = new phrase($msg->usr);
        if ($phr->load_by_id($phr_id, $msg) == 0 or !$phr->is_readable_by($msg->usr)) {
            $lib = new library();
            $msg->add(msg_id::OBJECT_NOT_FOUND, [
                msg_id::VAR_CLASS_NAME => $lib->class_to_name(phrase::class),
                msg_id::VAR_ID => (string)$phr_id
            ]);
        } else {
            // the walk and the export in the default language, so that each name of the data is the name that the
            // data refers to, because the loads of the walk read the names in different languages
            $def_msg = $msg->clone_reset(); // the problems of the walk, merged into $msg below
            $def_msg->lan_id = languages::DEFAULT_ID;
            $result = $this->phrase_vars($phr, $walk, $incl_res, $def_msg, $msg->lan_id);
            $msg->merge($def_msg);
        }
        return $result;
    }

    /**
     * @param phrase $phr the loaded requested phrase
     * @param phrase_data_walks $walk VALUE for the values of the phrase, FROM for the triples on its from side
     * @param bool $incl_res true to add the results of the phrase
     * @param user_message $msg with the requesting user in the default language
     * @param int $lan_id the language of the request, in which the names and texts of the data are given at the end
     * @return array the header and the objects of the phrase data in the order of an import file
     */
    private function phrase_vars(
        phrase            $phr,
        phrase_data_walks $walk,
        bool              $incl_res,
        user_message      $msg,
        int               $lan_id
    ): array
    {
        global $sys;
        $usr = $msg->usr;
        // each part is counted under its own time type, so that a slow page names the part that takes the time
        $sys->times->switch(system_time_type::PHRASE_DATA_WALK);
        // the name and not the id, because the step is shown to the user
        $this->debug_step('start ' . $walk->name . ' walk of ' . $phr->name(), 1);
        $kwd_ids = $this->keyword_ids($msg);
        $this->debug_step('keywords loaded', count($kwd_ids));
        $row_lst = new phrase_list($usr);
        $phr_lst = $this->start_phrases($phr, $walk, $kwd_ids, $row_lst, $msg);
        $this->debug_step('start phrases', $phr_lst->count());
        $val_phr_lst = $this->value_phrases($phr, $phr_lst, $walk, $msg);
        // a row is often a word with values of plain words only e.g. LISP, shares and original
        $val_phr_lst->merge($row_lst);
        $this->next_time_step(system_time_type::PHRASE_DATA_VALUES);
        $val_lst = new value_list($usr);
        $val_lst->load_by_phr_lst($val_phr_lst, $msg, true);
        $val_lst->filter_readable_by($usr, $msg);
        // the value walk has only the values that name the phrase, so no field value of another phrase of these values
        $val_ids = $walk == phrase_data_walks::FROM ? $this->value_phrase_ids($val_lst) : [];
        $this->add_field_values($val_lst, $phr_lst, $val_ids, $kwd_ids, $msg);
        $this->add_quotation_units($val_lst, $msg);
        $this->debug_step('values loaded for ' . $val_phr_lst->count() . ' phrases', $val_lst->count());
        // the results before the phrases are completed, because the data must also name the
        // phrases of a result and of its context; only the results of the requested phrase,
        // because e.g. a walked unit or a use case value with a stored result of the same phrases
        // would add the results of other pages
        $this->next_time_step(system_time_type::PHRASE_DATA_RESULTS);
        $res_lst = new result_list($usr);
        if ($incl_res) {
            $res_phr_lst = new phrase_list($usr);
            $res_phr_lst->add($phr, false, $msg);
            $res_lst->load_by_phrase_list($res_phr_lst, $msg);
            // and the results of the rows of a page independent table, which name no page
            if (!$row_lst->is_empty()) {
                $row_res_lst = new result_list($usr);
                $row_res_lst->load_by_phrase_list($row_lst, $msg, true);
                $res_lst->merge($row_res_lst);
            }
            $res_lst->filter_readable_by($usr, $msg);
            $this->debug_step('results loaded', $res_lst->count());
        }
        // the data is collected by the phrase ids and loaded once per step
        $this->next_time_step(system_time_type::PHRASE_DATA_PHRASES);
        $ids = array_merge(
            $phr_lst->id_lst(),
            $this->value_phrase_ids($val_lst),
            $this->result_phrase_ids($res_lst));
        $all_lst = new phrase_list($usr);
        $phr_lst = $this->complete_phrases($ids, $all_lst, $msg);
        // the "is a" links between two phrases of the data e.g. stock is a holding, because no value names such a link
        $lnk_ids = $this->parent_triple_ids($phr_lst, $msg);
        if ($lnk_ids != []) {
            // not added to the ids of the formulas below, because no value of the data names the link
            $phr_lst = $this->complete_phrases($lnk_ids, $all_lst, $msg);
        }
        // the formulas of the phrases of the data, but not of the sides that only name a triple, because a
        // formula that a page assigns to a shared word e.g. export would be added to every page that names it
        $data_phr_lst = $all_lst->filter_by_ids(new phr_ids(array_unique($ids)));
        $frm_lst = $data_phr_lst->frm_lst($msg);
        $frm_lst->filter_readable_by($usr);
        $this->debug_step('formulas loaded', $frm_lst->count());
        $phr_lst = $this->complete_phrases($this->formula_phrase_ids($frm_lst), $all_lst, $msg);
        // the naming triples after the sides, because a side e.g. PV has its own label and acronym
        $this->complete_phrases($this->naming_triple_ids($phr_lst, $kwd_ids, $msg), $all_lst, $msg);
        // one load of all phrases, because only the database knows the order of the answer (by usage and its name order)
        $phr_lst = $this->phrases_by_ids($all_lst->id_lst(), $msg);
        $phr_lst->filter_readable_by($usr);
        $this->load_value_groups($val_lst, $msg);
        $this->report_missing_value_phrases($val_lst, $phr_lst, $msg);
        $trp_lst = $this->full_triples($phr_lst, $msg);
        $trp_lst->filter_readable_by($usr);
        $this->debug_step('phrases completed, full triples', $trp_lst->count());

        $this->next_time_step(system_time_type::PHRASE_DATA_EXPORT);
        $vars = $this->header($phr, $msg);
        $vars[json_fields::WORDS] = $this->with_ids($phr_lst->words()->lst(), $msg);
        $this->debug_step('words exported', count($vars[json_fields::WORDS]));
        $vars[json_fields::TRIPLES] = $this->with_ids($trp_lst->lst(), $msg);
        $this->debug_step('triples exported', count($vars[json_fields::TRIPLES]));
        $vars[json_fields::FORMULAS] = $this->with_ids($frm_lst->lst(), $msg);
        $this->debug_step('formulas exported', count($vars[json_fields::FORMULAS]));
        $src_lst = $this->sources($val_lst, $phr_lst, $trp_lst, $msg);
        $vars[json_fields::SOURCES] = $this->with_ids($src_lst, $msg);
        $this->debug_step('sources exported', count($vars[json_fields::SOURCES]));
        // the values and results without a reload of each one, which takes longer than the time limit of the api
        // for a page with many numbers; load_value_groups has loaded the group of each value with its name, description
        // and phrases, the result list load the phrases of the results, so only the sources and formulas are set
        $this->set_sources($val_lst, $src_lst, $msg);
        $vars[json_fields::VALUES] = $this->with_ids($val_lst->lst(), $msg, $phr_lst, false);
        $this->debug_step('values exported', count($vars[json_fields::VALUES]));
        if ($incl_res) {
            $this->set_formulas($res_lst, $frm_lst, $msg);
            $vars[json_fields::RESULTS] = $this->with_ids($res_lst->lst(), $msg, $phr_lst, false);
            $this->debug_step('results exported', count($vars[json_fields::RESULTS]));
        }
        if ($lan_id != languages::DEFAULT_ID) {
            $lan_msg = $msg->clone_reset(); // the reads in the language of the request, merged into $msg below
            $lan_msg->lan_id = $lan_id;
            $vars = $this->in_language($vars, $phr_lst->words(), $trp_lst, $frm_lst, $src_lst, $lan_msg);
            $msg->merge($lan_msg);
            $this->debug_step('names and texts in the language', $lan_id);
        }
        $sys->times->switch();
        return $vars;
    }

    /**
     * count the time of the next part of the phrase data under its own time type instead of the part before;
     * the database steps within a part are counted for themselves
     *
     * @param string $typ the time type of the next part e.g. system_time_type::PHRASE_DATA_VALUES
     * @return void
     */
    private function next_time_step(string $typ): void
    {
        global $sys;
        $sys->times->switch();
        $sys->times->switch($typ);
    }


    /*
     * walk
     */

    /**
     * @param phrase $phr the requested phrase
     * @param phrase_data_walks $walk VALUE for the values of the phrase, FROM for the triples on its from side
     * @param array $kwd_ids the phrase ids of the keywords by their code id
     * @param user_message $msg with the requesting user
     * @return phrase_list the phrase alone for the value walk or the walked phrases for the from walk
     */
    private function start_phrases(phrase $phr, phrase_data_walks $walk, array $kwd_ids, phrase_list $row_lst, user_message $msg): phrase_list
    {
        $result = new phrase_list($msg->usr);
        if ($walk == phrase_data_walks::FROM) {
            $result = $this->walked_phrases($phr, $kwd_ids, $row_lst, $msg);
        } else {
            $result->add($phr, false, $msg);
        }
        return $result;
    }

    /**
     * @param phrase $phr the requested phrase
     * @param phrase_list $phr_lst the start phrases of the walk
     * @param phrase_data_walks $walk VALUE for the values of the phrase, FROM for the triples on its from side
     * @param user_message $msg with the requesting user
     * @return phrase_list the phrases whose values are part of the data: the phrase for the
     *                     value walk, the walked triples and the phrase for the from walk, because a walked
     *                     word e.g. kWh has the values of every use case
     */
    private function value_phrases(phrase $phr, phrase_list $phr_lst, phrase_data_walks $walk, user_message $msg): phrase_list
    {
        $result = new phrase_list($msg->usr);
        if ($walk == phrase_data_walks::FROM) {
            $result = $this->triple_phrases($phr_lst);
        }
        // a word as the requested phrase has its own values too
        if (!in_array($phr->id(), $result->id_lst())) {
            $result->add($phr, false, $msg);
        }
        return $result;
    }

    /**
     * the keywords are loaded once, because a triple of a list load names its sides by id and name
     * only, so the rules compare the phrase ids; they are selected by their name like the frontend
     * calculator does, because the save of a triple does not yet write its code id
     * (docs/llm/pending_prio_2.md "code id of a triple"), and mapped to their code id
     *
     * @param user_message $msg with the requesting user
     * @return array the phrase ids of the calculator, the field and the table keywords and of csv context by their
     *               code id e.g. system_calculator_label => -2727; these phrases are never walked
     */
    private function keyword_ids(user_message $msg): array
    {
        // with csv context, whose link is part of a csv format (is_context_link)
        $keywords = array_merge(triples::CALCULATOR_KEYWORDS, triples::TABLE_KEYWORDS,
            [triples::CSV_CONTEXT => triples::CSV_CONTEXT_CODE_ID]);
        $trp_lst = new triple_list($msg->usr);
        $trp_lst->load_by_names(array_keys($keywords), $msg);
        $result = [];
        foreach ($trp_lst->lst() as $kwd) {
            $code_id = $keywords[$kwd->name()] ?? '';
            if ($code_id != '') {
                $result[$code_id] = $kwd->phrase()->id();
            }
        }
        return $result;
    }

    /**
     * walk from the phrase and the phrases it is built from over the calculator triples on the
     * from side, one database read per step, until no new phrase is found; the phrase of a list
     * item is walked for its general triples (rule 6), but what it has a e.g. the option east of
     * yield factor is a leaf that is added without its triples, so the walk stays within the
     * calculator and never reaches e.g. coal electricity from electricity
     *
     * @param phrase $phr the requested phrase
     * @param array $kwd_ids the phrase ids of the keywords that are never walked
     * @param phrase_list $row_lst the rows of the page independent detail tables, extended by the walk
     * @param user_message $msg with the requesting user
     * @return phrase_list the walked phrases and the leaves
     */
    private function walked_phrases(phrase $phr, array $kwd_ids, phrase_list $row_lst, user_message $msg): phrase_list
    {
        global $sys;
        $found_lst = new phrase_list($msg->usr);
        $itm_lst = new phrase_list($msg->usr);
        $leaf_lst = new phrase_list($msg->usr);
        $tbl_lst = new phrase_list($msg->usr);
        $next = $this->built_from($phr, $msg);
        $loops = 0;
        while (!$next->is_empty() and $loops < def::MAX_LOOP) {
            $found_lst->merge($next);
            // the phrases whose triples the step reads, named in the status line of a slow call
            $sys->times->phrase_name = $next->name();
            $next = $this->next_phrases($next, $found_lst, $itm_lst, $leaf_lst, $tbl_lst, $kwd_ids, $row_lst, $msg);
            $loops++;
            $this->debug_step('walk step ' . $loops . ' of ' . $found_lst->count() . ' walked, next', $next->count());
        }
        $this->report_loop_limit(!$next->is_empty(), 'walk', $msg);
        $found_lst->merge($leaf_lst);
        return $found_lst;
    }

    /**
     * @param phrase $phr the requested phrase e.g. example PV installation
     * @param user_message $msg with the requesting user
     * @return phrase_list the phrase and the triples it is built from e.g. PV installation, but not the word installation
     */
    private function built_from(phrase $phr, user_message $msg): phrase_list
    {
        $result = new phrase_list($msg->usr);
        $result->add($phr, false, $msg);
        $from_id = $this->from_id($phr, $msg);
        $loops = 0;
        while ($this->is_new_from($from_id, $result) and $loops < def::MAX_LOOP) {
            $from = new phrase($msg->usr);
            $from->load_by_id($from_id, $msg);
            $result->add($from, false, $msg);
            $from_id = $this->from_id($from, $msg);
            $loops++;
        }
        $this->report_loop_limit($this->is_new_from($from_id, $result), 'built from chain', $msg);
        return $result;
    }

    /**
     * a word ends the chain, because the triples of a shared word e.g. public sector of sector
     * would add the values, formulas and sources of every page that uses the word
     *
     * @param int $from_id the phrase id of the from side of the last phrase of the chain or zero for a word
     * @param phrase_list $chain the phrases of the chain so far
     * @return bool true if the from side is a triple that the chain does not yet contain
     */
    private function is_new_from(int $from_id, phrase_list $chain): bool
    {
        $is_triple = $from_id < 0;
        return ($is_triple and !$chain->has_id($from_id));
    }

    /**
     * the triple is read again, because a phrase load maps a triple without its from and to
     * (see phrase::row_mapper_sandbox)
     *
     * @param phrase $phr a word or a triple
     * @param user_message $msg with the requesting user
     * @return int the phrase id of the from side of a triple or zero for a word
     */
    private function from_id(phrase $phr, user_message $msg): int
    {
        $result = 0;
        if ($phr->is_triple()) {
            $trp = new triple($msg->usr);
            $trp->load_by_id($phr->obj_id(), $msg);
            $result = $trp->from_id();
        }
        return $result;
    }

    /**
     * @param phrase_list $step the phrases walked in the last step
     * @param phrase_list $walked all phrases walked so far
     * @param phrase_list $itm_lst the phrases of the list items so far, extended by this step
     * @param phrase_list $leaf_lst the leaves so far, extended by this step
     * @param phrase_list $tbl_lst the detail table groups so far e.g. PV installation detail tables, extended by this step
     * @param array $kwd_ids the phrase ids of the keywords that are never walked
     * @param phrase_list $row_lst the rows of the page independent detail tables, extended by this step
     * @param user_message $msg with the requesting user
     * @return phrase_list the phrases to walk in the next step
     */
    private function next_phrases(
        phrase_list  $step,
        phrase_list  $walked,
        phrase_list  $itm_lst,
        phrase_list  $leaf_lst,
        phrase_list  $tbl_lst,
        array        $kwd_ids,
        phrase_list  $row_lst,
        user_message $msg
    ): phrase_list
    {
        global $sys;
        $next = new phrase_list($msg->usr);
        // the field phrases of the phrase selectors, the phrases of the repeated inputs and of the detail tables, whose kinds are added
        $src_phr_lst = new phrase_list($msg->usr);
        $lvl_lst = new phrase_list($msg->usr);
        $ind_lst = new phrase_list($msg->usr);
        $own_tbl_lst = new phrase_list($msg->usr);
        $tbl_kwd_ids = array_intersect_key($kwd_ids, array_flip(triples::TABLE_KEYWORDS));
        $col_kwd_ids = array_intersect_key($kwd_ids, [triples::TABLE_COLUMN_CODE_ID => 0]);
        $trp_lst = new triple_list($msg->usr);
        $trp_lst->load_by_phr_lst($step, $msg, null, foaf_direction::UP);
        $total = $trp_lst->count();
        $done = 0;
        foreach ($trp_lst->lst() as $trp) {
            // named in the status line of a slow call, because some triples load their item phrase
            $sys->times->phrase_name = $trp->name();
            $sys->times->progress_rows($done, $total);
            $done++;
            // a parameter of a table definition e.g. sector of revenue density is a list, so that
            // its choice e.g. normal is a leaf and the walk does not follow a shared option word
            if (in_array($trp->to_id(), $tbl_kwd_ids)) {
                $this->add_new($itm_lst, $walked, $kwd_ids, $trp->phrase(), $msg);
            }
            // a phrase with own columns e.g. sector of revenue has the rows of its table below it
            if (in_array($trp->to_id(), $col_kwd_ids)) {
                $own_tbl_lst->add($trp->get_from(), false, $msg);
            }
            if ($this->is_calculator_link($trp) or $this->is_context_link($trp, $kwd_ids)) {
                $this->add_new($next, $walked, $kwd_ids, $trp->phrase(), $msg);
            }
            if ($this->is_item_link($trp, $kwd_ids)) {
                $this->add_item($next, $walked, $itm_lst, $leaf_lst, $kwd_ids, $trp, $msg);
            }
            if ($this->is_selector_field($trp, $kwd_ids)) {
                $this->add_new($src_phr_lst, new phrase_list($msg->usr), [], $trp->get_from(), $msg);
            }
            if ($this->is_repeat_item($trp, $kwd_ids)) {
                $this->add_new($src_phr_lst, new phrase_list($msg->usr), [], $this->item_phrase($trp->get_from(), $msg), $msg);
            }
            if ($this->is_detail_table_group($trp, $kwd_ids)) {
                $this->add_new($tbl_lst, new phrase_list($msg->usr), [], $trp->phrase(), $msg);
            }
            if ($this->is_page_independent_table($trp, $tbl_lst, $kwd_ids)) {
                $this->add_new($ind_lst, new phrase_list($msg->usr), [], $this->item_phrase($trp->get_from(), $msg), $msg);
            }
            // the tables of the group and the columns of a table: a table has its rows and a column its kinds below it
            if ($this->is_item_link($trp, $kwd_ids) and $tbl_lst->has_id($trp->from_id())) {
                $this->add_new($lvl_lst, new phrase_list($msg->usr), [], $trp->get_to(), $msg);
                $this->add_new($tbl_lst, new phrase_list($msg->usr), [], $trp->phrase(), $msg);
            }
        }
        // the kinds and levels are loaded for a list and not for the last triple
        $sys->times->phrase_name = '';
        $sys->times->end_rows();
        $this->add_kinds($next, $walked, $kwd_ids, $src_phr_lst, $msg);
        $this->add_levels($next, $walked, $kwd_ids, $lvl_lst, $msg);
        $row_lst->merge($this->add_levels($next, $walked, $kwd_ids, $ind_lst, $msg));
        // with the parent rows, because a parent row of an own table e.g. ABB Electrification has its own values and results
        $row_lst->merge($this->add_levels($next, $walked, $kwd_ids, $own_tbl_lst, $msg, true));
        return $next;
    }

    /**
     * @param triple $trp a triple whose from side has been walked
     * @param phrase_list $tbl_lst the detail table groups and the tables so far
     * @param array $kwd_ids the phrase ids of the keywords by their code id
     * @return bool true if a detail table selects its numbers without the page phrase
     */
    private function is_page_independent_table(triple $trp, phrase_list $tbl_lst, array $kwd_ids): bool
    {
        $flag_id = $kwd_ids[triples::CALCULATOR_PAGE_INDEPENDENT_CODE_ID] ?? 0;
        return ($flag_id != 0 and $trp->to_id() == $flag_id and $tbl_lst->has_id($trp->from_id()));
    }

    /**
     * add the phrases of all is a and is part of levels below the phrases of a detail table
     * e.g. LISP is a stock is a holding is part of split walk
     *
     * @param phrase_list $next the phrases to walk in the next step
     * @param phrase_list $walked all phrases walked so far
     * @param array $kwd_ids the phrase ids of the keywords that are never walked
     * @param phrase_list $lvl_lst the tables and the columns of the detail tables or the phrases with own columns
     * @param user_message $msg with the requesting user
     * @param bool $with_kinds true to include the phrases with phrases below them e.g. the parent rows of an own table
     * @return phrase_list the phrases at the end of the levels, which are the rows e.g. LISP, but not stock,
     *                     because a kind like stock has the values and results of every use case
     */
    private function add_levels(
        phrase_list  $next,
        phrase_list  $walked,
        array        $kwd_ids,
        phrase_list  $lvl_lst,
        user_message $msg,
        bool         $with_kinds = false
    ): phrase_list
    {
        global $sys;
        $level = $lvl_lst;
        $seen = new phrase_list($msg->usr);
        $kind_ids = [];
        while (!$level->is_empty()) {
            $below = new phrase_list($msg->usr);
            foreach ([verbs::IS, verbs::PART] as $vrb_code_id) {
                $rel_trp_lst = new triple_list($msg->usr);
                $rel_trp_lst->load_by_phr_lst($level, $msg, $sys->verb($vrb_code_id), foaf_direction::DOWN);
                foreach ($rel_trp_lst->lst() as $rel) {
                    $this->add_new($next, $walked, $kwd_ids, $rel->phrase(), $msg);
                    $this->add_new($next, $walked, $kwd_ids, $rel->get_from(), $msg);
                    $kind_ids[] = $rel->to_id();
                    // only a phrase that has not been seen, so that a loop in the data ends
                    $this->add_new($below, $seen, [], $rel->get_from(), $msg);
                    $this->add_new($seen, new phrase_list($msg->usr), [], $rel->get_from(), $msg);
                }
            }
            $level = $below;
        }
        $result = new phrase_list($msg->usr);
        foreach ($seen->lst() as $phr) {
            if ($with_kinds or !in_array($phr->id(), $kind_ids)) {
                $result->add($phr, false, $msg);
            }
        }
        return $result;
    }

    /**
     * @param triple $trp a triple whose from side has been walked
     * @return bool true if the triple is part of a calculator e.g. a list item, its order or its field type,
     *              false for a general triple e.g. coal electricity = electricity of coal
     */
    private function is_calculator_link(triple $trp): bool
    {
        return in_array($trp->get_verb_code_id(), verbs::CALCULATOR_VERBS);
    }

    /**
     * @param triple $trp a triple whose from side has been walked
     * @param array $kwd_ids the phrase ids of the keywords by their code id
     * @return bool true if the triple links a column of a csv format to its context e.g. bank position csv instrument
     *              is part of csv context, which is no calculator verb but a triple template of the format
     */
    private function is_context_link(triple $trp, array $kwd_ids): bool
    {
        $ctx_id = $kwd_ids[triples::CSV_CONTEXT_CODE_ID] ?? 0;
        return ($ctx_id != 0 and $trp->to_id() == $ctx_id);
    }

    /**
     * add the to side of a list item triple: to the next step and the item phrases if the triple is
     * an item of the calculator e.g. PV capacity of the inputs list, as a leaf if it is what the
     * phrase of an item has a e.g. the option east of yield factor or the input year 2018
     *
     * @param phrase_list $next the phrases to walk in the next step
     * @param phrase_list $walked all phrases walked so far
     * @param phrase_list $itm_lst the phrases of the list items, whose to sides are leaves
     * @param phrase_list $leaf_lst the phrases that are part of the data but not walked
     * @param array $kwd_ids the phrase ids of the keywords that are never walked
     * @param triple $trp the list item triple e.g. yield factor option east
     * @param user_message $msg with the requesting user
     * @return void
     */
    private function add_item(
        phrase_list  $next,
        phrase_list  $walked,
        phrase_list  $itm_lst,
        phrase_list  $leaf_lst,
        array        $kwd_ids,
        triple       $trp,
        user_message $msg
    ): void
    {
        if ($itm_lst->has_id($trp->from_id())) {
            $this->add_new($leaf_lst, $walked, $kwd_ids, $trp->get_to(), $msg);
        } else {
            $this->add_new($next, $walked, $kwd_ids, $trp->get_to(), $msg);
            $this->add_new($itm_lst, $walked, $kwd_ids, $trp->get_to(), $msg);
        }
    }

    /**
     * @param triple $trp a triple whose from side has been walked
     * @param array $kwd_ids the phrase ids of the keywords that are never walked
     * @return bool true if the to side is an item of a list e.g. PV capacity of the inputs list
     */
    private function is_item_link(triple $trp, array $kwd_ids): bool
    {
        return ($trp->get_verb_code_id() == verbs::HAS and !in_array($trp->to_id(), $kwd_ids));
    }

    /**
     * @param triple $trp a triple whose from side has been walked
     * @param array $kwd_ids the phrase ids of the keywords by their code id
     * @return bool true if the from side is a phrase selector field e.g. replacement mix can be phrase selector
     */
    private function is_selector_field(triple $trp, array $kwd_ids): bool
    {
        $selector_id = $kwd_ids[triples::FIELD_PHRASE_SELECTOR_TYPE_CODE_ID] ?? 0;
        return ($selector_id != 0 and $trp->to_id() == $selector_id);
    }

    /**
     * @param triple $trp a triple whose from side has been walked
     * @param array $kwd_ids the phrase ids of the keywords by their code id
     * @return bool true if the from side is a repeated input item e.g. portfolio split input child portfolio has a calculator repeat
     */
    private function is_repeat_item(triple $trp, array $kwd_ids): bool
    {
        $repeat_id = $kwd_ids[triples::CALCULATOR_REPEAT_CODE_ID] ?? 0;
        return ($repeat_id != 0 and $trp->to_id() == $repeat_id);
    }

    /**
     * the triple is read again, because a phrase load maps a triple without its from and to
     * (see phrase::row_mapper_sandbox)
     *
     * @param phrase $itm the phrase of a list item e.g. portfolio split input child portfolio
     * @param user_message $msg with the requesting user
     * @return phrase|sandbox_named|combine_named|null the phrase of the item e.g. child portfolio or null for a word
     */
    private function item_phrase(phrase $itm, user_message $msg): phrase|sandbox_named|combine_named|null
    {
        $result = null;
        if ($itm->is_triple()) {
            $trp = new triple($msg->usr);
            $trp->load_by_id($itm->obj_id(), $msg);
            $result = $trp->get_to();
        }
        return $result;
    }

    /**
     * @param triple $trp a triple whose from side has been walked
     * @param array $kwd_ids the phrase ids of the keywords by their code id
     * @return bool true if the triple is the group of the detail tables e.g. PV installation has a calculator detail table
     */
    private function is_detail_table_group(triple $trp, array $kwd_ids): bool
    {
        $detail_id = $kwd_ids[triples::CALCULATOR_DETAIL_TABLE_CODE_ID] ?? 0;
        return ($detail_id != 0 and $trp->to_id() == $detail_id);
    }

    /**
     * add the phrases that "is a" phrase of the list: the options of a phrase selector field e.g.
     * residual mix and production mix for the replacement mix, the instances of a repeated input e.g.
     * first child portfolio for the child portfolio and the rows of a detail table e.g. January to
     * December for the month
     *
     * @param phrase_list $next the phrases to walk in the next step
     * @param phrase_list $walked all phrases walked so far
     * @param array $kwd_ids the phrase ids of the keywords that are never walked
     * @param phrase_list $selector_lst the field phrases of the phrase selectors, the phrases of the repeated inputs and of the detail tables
     * @param user_message $msg with the requesting user
     * @return void
     */
    private function add_kinds(
        phrase_list  $next,
        phrase_list  $walked,
        array        $kwd_ids,
        phrase_list  $selector_lst,
        user_message $msg
    ): void
    {
        global $sys;
        if (!$selector_lst->is_empty()) {
            $rel_trp_lst = new triple_list($msg->usr);
            $rel_trp_lst->load_by_phr_lst($selector_lst, $msg, $sys->verb(verbs::IS), foaf_direction::DOWN);
            foreach ($rel_trp_lst->lst() as $opt) {
                $this->add_new($next, $walked, $kwd_ids, $opt->phrase(), $msg);
                $this->add_new($next, $walked, $kwd_ids, $opt->get_from(), $msg);
            }
        }
    }

    /**
     * @param phrase_list $next the phrases to walk in the next step
     * @param phrase_list $walked all phrases walked so far
     * @param array $kwd_ids the phrase ids of the keywords that are never walked
     * @param phrase|sandbox_named|combine_named|null $phr the phrase that has been found e.g. the to side of a triple
     * @param user_message $msg to report a problem of the list
     * @return void
     */
    private function add_new(
        phrase_list                             $next,
        phrase_list                             $walked,
        array                                   $kwd_ids,
        phrase|sandbox_named|combine_named|null $phr,
        user_message                            $msg
    ): void
    {
        if ($phr instanceof phrase) {
            if ($this->is_new($phr, $kwd_ids, $walked) and !$next->has_id($phr->id())) {
                $next->add($phr, false, $msg);
            }
        } elseif ($phr != null) {
            // a side of a loaded triple is a phrase, because only a phrase has the signed phrase id
            log_err_msg('the side ' . $phr->dsp_id() . ' of a triple is not a phrase', $msg);
        }
    }

    /**
     * @param phrase $phr the phrase that has been found e.g. the to side of a triple
     * @param array $kwd_ids the phrase ids of the keywords that are never walked
     * @param phrase_list $walked all phrases walked so far
     * @return bool true if the phrase has an id, is no keyword and has not been walked yet
     */
    private function is_new(phrase $phr, array $kwd_ids, phrase_list $walked): bool
    {
        $id = $phr->id();
        return ($id != 0 and !in_array($id, $kwd_ids) and !$walked->has_id($id));
    }


    /*
     * add
     */

    /**
     * @param phrase_list $phr_lst the walked phrases
     * @return phrase_list the walked triples, whose values are part of the data
     */
    private function triple_phrases(phrase_list $phr_lst): phrase_list
    {
        $result = new phrase_list($phr_lst->get_user());
        foreach ($phr_lst->lst() as $phr) {
            if ($phr->is_triple()) {
                $result->add($phr);
            }
        }
        return $result;
    }

    /**
     * add the limits and steps of the fields of the phrases e.g. (lifetime, field step) = 1, because the
     * values are loaded only for the walked triples, and a walked word like lifetime has the values of
     * every use case; a field value is added only if all its phrases are part of the data
     *
     * @param value_list $val_lst the values of the data, extended by the field values
     * @param phrase_list $phr_lst the start phrases of the walk e.g. with the input and assumption phrases
     * @param array $val_ids the phrase ids of the values that also count as part of the data e.g. the filter split count of a column, which is not walked
     * @param array $kwd_ids the phrase ids of the keywords by their code id
     * @param user_message $msg with the requesting user
     * @return void
     */
    private function add_field_values(value_list $val_lst, phrase_list $phr_lst, array $val_ids, array $kwd_ids, user_message $msg): void
    {
        $fld_ids = array_values(array_intersect_key($kwd_ids, array_flip(triples::FIELD_VALUE_PROPERTIES)));
        $fld_val_lst = new value_list($msg->usr);
        // without the field keywords e.g. in an empty database there is no field value
        if ($fld_ids != []) {
            $fld_val_lst->load_by_phr_lst($this->phrases_by_ids($fld_ids, $msg), $msg, true);
        }
        $fld_val_lst->filter_readable_by($msg->usr, $msg);
        $ids = array_merge($phr_lst->id_lst(), $fld_ids, $val_ids);
        foreach ($fld_val_lst->lst() as $val) {
            if ($this->is_within($val->grp()->id_lst(), $ids)) {
                $val_lst->add($val);
            }
        }
        $this->debug_step('field values checked', $fld_val_lst->count());
    }

    /**
     * add the quotation units of the currencies of the exchange rates e.g. (quotation unit, SNB, DKK) = 100 for the
     * rate in CHF per DKK, because a csv of the rates states a rate per 1 or 100 units of the foreign currency
     * (fx_rate_convention.json); the currency of a rate is the to side of its "per" unit
     *
     * @param value_list $val_lst the values of the data, extended by the quotation units
     * @param user_message $msg with the requesting user
     * @return void
     */
    private function add_quotation_units(value_list $val_lst, user_message $msg): void
    {
        $ccy_ids = $this->per_unit_currency_ids($val_lst, $msg);
        $qu_phr = new phrase($msg->usr);
        // without a rate or without the convention in the database there is no quotation unit
        if ($ccy_ids != [] and $qu_phr->load_by_name(triples::QUOTATION_UNIT, $msg) != 0) {
            $qu_phr_lst = new phrase_list($msg->usr);
            $qu_phr_lst->add($qu_phr, false, $msg);
            $qu_val_lst = new value_list($msg->usr);
            $qu_val_lst->load_by_phr_lst($qu_phr_lst, $msg);
            $qu_val_lst->filter_readable_by($msg->usr, $msg);
            foreach ($qu_val_lst->lst() as $val) {
                if (array_intersect($val->grp()->id_lst(), $ccy_ids) != []) {
                    $val_lst->add($val);
                }
            }
            $this->debug_step('quotation units checked', $qu_val_lst->count());
        }
    }

    /**
     * @param value_list $val_lst the values of the data
     * @param user_message $msg with the requesting user
     * @return array the phrase ids of the to side of the "per" units of the values e.g. DKK of CHF per DKK
     */
    private function per_unit_currency_ids(value_list $val_lst, user_message $msg): array
    {
        global $sys;
        $result = [];
        $per_id = $sys->verb(verbs::PER)?->id();
        $unit_lst = $this->phrases_by_ids(array_values(array_unique($this->value_phrase_ids($val_lst))), $msg);
        foreach ($this->full_triples($unit_lst, $msg)->lst() as $trp) {
            if ($per_id != null and $trp->get_verb_id() == $per_id and $trp->to_id() != 0) {
                $result[] = $trp->to_id();
            }
        }
        return array_values(array_unique($result));
    }

    /**
     * @param array $val_ids the phrase ids of a value
     * @param array $ids the phrase ids of the data
     * @return bool true if every phrase of the value is part of the data
     */
    private function is_within(array $val_ids, array $ids): bool
    {
        return array_diff($val_ids, $ids) == [];
    }

    /**
     * @param value_list $val_lst the values of the data
     * @return array the phrase ids of all values e.g. the months of the monthly values
     */
    private function value_phrase_ids(value_list $val_lst): array
    {
        $chunks = [];
        foreach ($val_lst->lst() as $val) {
            // decode the phrase ids directly from the group key without loading each group from the database
            $chunks[] = $val->grp()->id_lst();
        }
        return array_merge([], ...$chunks);
    }

    /**
     * load the group and phrases once per final kept value before missing-phrase checks and export
     *
     * @param value_list $val_lst the final values of the data
     * @param user_message $msg with the requesting user
     * @return void
     */
    private function load_value_groups(value_list $val_lst, user_message $msg): void
    {
        foreach ($val_lst->lst() as $val) {
            $val->load_phrases($msg);
        }
    }

    /**
     * @param result_list $res_lst the results of the data
     * @return array the phrase ids of all results and of their context e.g. year (duration unit)
     *               of the values that the lifetime PV production is calculated from
     */
    private function result_phrase_ids(result_list $res_lst): array
    {
        $chunks = [];
        foreach ($res_lst->lst() as $res) {
            // the group keys contain the phrase ids, so the phrases are loaded once with all others
            $chunks[] = $res->grp()->id_lst();
            if ($res->source_group()->is_id_set()) {
                $chunks[] = $res->source_group()->id_lst();
            }
        }
        return array_merge([], ...$chunks);
    }

    /**
     * @param formula_list $frm_lst the formulas of the data
     * @return array the phrase ids that the formulas use e.g. of PV capacity and PV yield
     */
    private function formula_phrase_ids(formula_list $frm_lst): array
    {
        $result = [];
        foreach ($frm_lst->lst() as $frm) {
            // the ids are read from the reference text e.g. {w12}={t5}*{w13} without a database read
            $exp = new expression($frm);
            $result = array_merge($result, $exp->phr_id_lst($frm->ref_text ?? '')->lst);
        }
        return $result;
    }

    /**
     * the "is a" triples between two phrases of the data, because no value names such a link, also not a named one,
     * e.g. stock is a holding or alternative investment is a stock, which the kinds of the templates of a csv
     * format need; only links between two phrases of the data, so that a page does not get new phrases by them
     *
     * @param phrase_list $phr_lst the completed phrases of the data
     * @param user_message $msg with the requesting user
     * @return array the phrase ids of the "is a" triples from a phrase of the data to a phrase of the data
     */
    private function parent_triple_ids(phrase_list $phr_lst, user_message $msg): array
    {
        global $sys;
        $result = [];
        // by the id as key, so that each check of a link is one lookup
        $data_ids = array_flip($phr_lst->id_lst());
        if (!$phr_lst->is_empty()) {
            $lnk_lst = new triple_list($msg->usr);
            $lnk_lst->load_by_phr_lst($phr_lst, $msg, $sys->verb(verbs::IS), foaf_direction::UP);
            foreach ($lnk_lst->lst() as $trp) {
                if (isset($data_ids[$trp->to_id()]) and !isset($data_ids[$trp->phrase()->id()])) {
                    $result[] = $trp->phrase()->id();
                }
            }
        }
        $this->debug_step('is a links between phrases of the data', count($result));
        return $result;
    }

    /**
     * @param phrase_list $phr_lst the phrases of the data
     * @param array $kwd_ids the phrase ids of the keywords by their code id
     * @param user_message $msg with the requesting user
     * @return array the phrase ids of the label, hint and flag triples of the phrases e.g. PV label and
     *               of their symbols, acronyms and aliases e.g. kWh/a is symbol for kilowatthours per year
     */
    private function naming_triple_ids(phrase_list $phr_lst, array $kwd_ids, user_message $msg): array
    {
        global $sys;
        $result = [];
        $prop_ids = array_values(array_intersect_key($kwd_ids, array_flip(triples::CALCULATOR_PROPERTIES)));
        $trp_lst = new triple_list($msg->usr);
        $trp_lst->load_by_phr_lst($phr_lst, $msg, null, foaf_direction::UP);
        $this->debug_step('from side triples checked for labels', $trp_lst->count());
        foreach ($trp_lst->lst() as $trp) {
            if (in_array($trp->to_id(), $prop_ids)) {
                $result[] = $trp->phrase()->id();
            }
        }
        foreach (verbs::NAME_VERBS as $vrb_code_id) {
            $lnk_lst = new triple_list($msg->usr);
            $lnk_lst->load_by_phr_lst($phr_lst, $msg, $sys->verb($vrb_code_id), foaf_direction::BOTH);
            foreach ($lnk_lst->lst() as $trp) {
                $result[] = $trp->phrase()->id();
            }
        }
        return $result;
    }

    /**
     * add the missing phrases fully loaded and the phrases that a triple is built from, until a step adds
     * no phrase, so that every triple of the data names only phrases that are part of the data;
     * each step checks only the triples of the phrases added by the step before, so a phrase that
     * cannot be loaded e.g. because it is excluded is asked for once and reported
     *
     * @param array $ids the phrase ids to add to the data, which may contain an id more than once
     * @param phrase_list $all_lst all phrases loaded by the calls before, also the not readable, which is filled up here
     * @param user_message $msg with the requesting user
     * @return phrase_list all readable phrases of the data with the sides of their triples, in no defined order
     */
    private function complete_phrases(array $ids, phrase_list $all_lst, user_message $msg): phrase_list
    {
        $new_ids = array_values(array_diff(array_unique($ids), $all_lst->id_lst()));
        $all_ids = array_merge($all_lst->id_lst(), $new_ids);
        $load_lst = $this->phrases_by_ids($new_ids, $msg);
        $this->add_loaded($all_lst, $load_lst);
        $not_loaded = array_diff($new_ids, $load_lst->id_lst());
        $this->debug_step('missing phrases loaded', $load_lst->count());
        $loops = 0;
        while (!$load_lst->is_empty() and $loops < def::MAX_LOOP) {
            $missing = $this->missing_sides($load_lst, $all_ids, $msg);
            $load_lst = $this->phrases_by_ids($missing, $msg);
            $this->add_loaded($all_lst, $load_lst);
            $not_loaded = array_merge($not_loaded, array_diff($missing, $load_lst->id_lst()));
            $all_ids = array_merge($all_ids, $load_lst->id_lst());
            $loops++;
            $this->debug_step('side step ' . $loops . ' of ' . count($all_ids) . ' phrases, added', $load_lst->count());
        }
        $this->report_loop_limit(!$load_lst->is_empty(), 'side completion', $msg);
        $this->report_not_loaded($not_loaded, $msg);
        // a copy, because the filter would remove the not readable phrases also from the loaded phrases
        $result = clone $all_lst;
        $result->filter_readable_by($msg->usr);
        return $result;
    }

    /**
     * add the phrases of a load of missing ids without a check for doubles, because no id is loaded twice
     *
     * @param phrase_list $all_lst the phrases loaded until now, which is filled up here
     * @param phrase_list $load_lst the phrases just loaded
     * @return void
     */
    private function add_loaded(phrase_list $all_lst, phrase_list $load_lst): void
    {
        $all_lst->set_lst(array_merge($all_lst->lst(), $load_lst->lst()));
    }

    /**
     * @param array $ids the phrase ids that should be loaded
     * @param user_message $msg with the requesting user
     * @return phrase_list the phrases of the ids that can be loaded, an empty list for no id
     */
    private function phrases_by_ids(array $ids, user_message $msg): phrase_list
    {
        $result = new phrase_list($msg->usr);
        if (count($ids) > 0) {
            $result->load_by_ids(new phr_ids(array_values($ids)), $msg);
        }
        return $result;
    }

    /**
     * @param value_list $val_lst the values of the data
     * @param phrase_list $phr_lst the phrases of the data
     * @return array the names of the value phrases that are not part of the data by their phrase id
     */
    private function missing_value_phrases(value_list $val_lst, phrase_list $phr_lst): array
    {
        $ids = $phr_lst->id_lst();
        $result = [];
        foreach ($val_lst->lst() as $val) {
            foreach ($val->phrase_list()->lst() as $phr) {
                if (!in_array($phr->id(), $ids)) {
                    $result[$phr->id()] = $phr->name();
                }
            }
        }
        return $result;
    }

    /**
     * every phrase of a value of the data is part of the data, so that a client can show the value;
     * a missing phrase is an internal inconsistency, which is reported to the admin
     *
     * @param value_list $val_lst the values of the data
     * @param phrase_list $phr_lst the completed phrases of the data
     * @param user_message $msg to add the internal warning with the link to the log entry
     * @return void
     */
    private function report_missing_value_phrases(value_list $val_lst, phrase_list $phr_lst, user_message $msg): void
    {
        $missing = $this->missing_value_phrases($val_lst, $phr_lst);
        $this->debug_step('value phrases not in the data ' . implode(',', array_keys($missing))
            . ' (' . implode(',', $missing) . ')', count($missing));
        if (count($missing) > 0) {
            log_warning_msg('the phrase data misses the value phrases ' . implode(',', array_keys($missing))
                . ' (' . implode(',', $missing) . ')', $msg);
        }
    }

    /**
     * the data names a phrase that the phrase view does not return e.g. an excluded word that a
     * triple of the data is still built from; the answer is complete without it, so it is only
     * reported to the admin with the ids, which the user cannot fix
     *
     * @param array $ids the phrase ids that have been requested but not loaded
     * @param user_message $msg to add the internal warning with the link to the log entry
     * @return void
     */
    private function report_not_loaded(array $ids, user_message $msg): void
    {
        $this->debug_step('phrases not loaded ' . implode(',', $ids), count($ids));
        if (count($ids) > 0) {
            log_warning_msg('the phrase data names the phrases ' . implode(',', $ids)
                . ', which cannot be loaded e.g. because they are excluded', $msg);
        }
    }

    /**
     * a loop that still finds phrases after def::MAX_LOOP steps is stopped, so the data is
     * incomplete; the user cannot fix a phrase tree that deep, so it is reported to the admin
     *
     * @param bool $incomplete true if the loop has been stopped by the limit and not by its end
     * @param string $loop the name of the loop for the admin e.g. walk
     * @param user_message $msg to add the internal warning with the link to the log entry
     * @return void
     */
    private function report_loop_limit(bool $incomplete, string $loop, user_message $msg): void
    {
        if ($incomplete) {
            log_warning_msg('the phrase data ' . $loop . ' has been stopped after '
                . def::MAX_LOOP . ' steps, so the data is incomplete', $msg);
        }
    }

    /**
     * the triples are read by the triple list, because a phrase load maps a triple without its
     * from and to (see phrase::row_mapper_sandbox)
     *
     * @param phrase_list $phr_lst the phrases of the data
     * @param user_message $msg with the requesting user
     * @return triple_list the triples of the phrases with their from, verb and to
     */
    private function full_triples(phrase_list $phr_lst, user_message $msg): triple_list
    {
        $result = new triple_list($msg->usr);
        $trp_ids = $phr_lst->trp_ids();
        if (count($trp_ids) > 0) {
            $result->load_by_ids(array_values($trp_ids), $msg);
        }
        return $result;
    }

    /**
     * @param phrase_list $check_lst the phrases whose triples are checked e.g. the phrases added by the last step
     * @param array $ids the phrase ids of all phrases of the data
     * @param user_message $msg with the requesting user
     * @return array the ids of the phrases that a triple of the check list is built from but that are not in the data
     */
    private function missing_sides(phrase_list $check_lst, array $ids, user_message $msg): array
    {
        $result = [];
        foreach ($this->full_triples($check_lst, $msg)->lst() as $trp) {
            foreach ([$trp->from_id(), $trp->to_id()] as $side_id) {
                if ($this->is_missing_side($side_id, $ids, $result)) {
                    $result[] = $side_id;
                }
            }
        }
        return $result;
    }

    /**
     * @param int $side_id the phrase id of the from or to side of a triple or zero if the side is not set
     * @param array $ids the phrase ids of all phrases of the data
     * @param array $found the missing side ids found so far
     * @return bool true if the side is a phrase that is neither in the data nor found yet
     */
    private function is_missing_side(int $side_id, array $ids, array $found): bool
    {
        return ($side_id != 0 and !in_array($side_id, $ids) and !in_array($side_id, $found));
    }

    /**
     * the sources of the values and the sources that a text of the data names by its placeholder,
     * because a text e.g. an argument of a calculator page also cites a source of which the page has
     * no value, and a client numbers only the sources of its data (web ui_list::calculator_source_ids)
     *
     * @param value_list $val_lst the values of the data
     * @param phrase_list $phr_lst the completed phrases of the data with the words and their description
     * @param triple_list $trp_lst the triples of the data with their description
     * @param user_message $msg to report a problem of the load
     * @return array the sources of the values and then the sources named only by a text
     */
    private function sources(value_list $val_lst, phrase_list $phr_lst, triple_list $trp_lst, user_message $msg): array
    {
        $result = $val_lst->source_lst($msg);
        $names = array_map(fn(source $src) => $src->name(), $result);
        foreach ($this->text_source_names([...$phr_lst->words()->lst(), ...$trp_lst->lst()]) as $name) {
            if (!in_array($name, $names)) {
                $src = new source($msg->usr);
                // a placeholder of a source that does not exist is shown without a number by the client
                if ($src->load_by_name($name, $msg) != 0 and $src->is_readable_by($msg->usr)) {
                    $result[] = $src;
                    $names[] = $name;
                }
            }
        }
        return $result;
    }

    /**
     * @param array $lst the words and triples of the data
     * @return array the names of the sources that their descriptions name by a placeholder, each once
     */
    private function text_source_names(array $lst): array
    {
        $texts = array_map(fn(sandbox_named|triple $obj) => $obj->get_description() ?? '', $lst);
        preg_match_all(self::SOURCE_PLACEHOLDER_PATTERN, implode(' ', $texts), $found);
        return array_values(array_unique($found[1]));
    }


    /*
     * internal
     */

    /**
     * @param phrase $phr the requested phrase
     * @param user_message $msg with the requesting user
     * @return array the header of the phrase data with the requested phrase as the selection
     */
    private function header(phrase $phr, user_message $msg): array
    {
        global $db_con;
        $lib = new library();
        $api_msg = new api_message();
        $time = new DateTime();
        return [
            json_fields::POD => $api_msg->api_site_name($db_con),
            json_fields::TYPE_NAME => $lib->class_to_api_route(self::class),
            json_fields::USER_ID => $msg->usr->id(),
            json_fields::USER => $msg->usr->name(),
            json_fields::VERSION => def::PRG_VERSION,
            json_fields::TIME => $time->format(self::TIME_FORMAT),
            json_fields::SELECTION => $this->with_ids([$phr->obj()], $msg),
        ];
    }

    /**
     * name a step of the phrase data in the status line of a slow call (system_time_list::status_step) and show it
     * if shared_def::DEBUG_PHRASE_DATA is switched on; log_debug adds the seconds since the last message, so the slow
     * step is the line with the most seconds
     *
     * @param string $step what has been done e.g. "values loaded"
     * @param int $count the number of objects of the step
     * @return void
     */
    private function debug_step(string $step, int $count): void
    {
        global $sys;
        $sys->times->data_step = $step . ': ' . $count;
        $sys->times->phrase_name = '';
        if (shared_def::DEBUG_PHRASE_DATA) {
            log_debug('phrase data ' . $step . ': ' . $count, url_var::DEBUG_LEVEL_SWITCHED);
        }
    }

    /**
     * sorted by the id, because the database returns the rows in no fixed order, so that the same
     * data gives the same answer e.g. the same numbering of the sources in the calculator editor
     *
     * without the translations, because the phrase data has one name per object, the name in the language
     * of the request that the page shows (in_language), and the translations of all languages would make the
     * answer larger and need a query per object (docs/llm/dev-log/2026-12-09_language_L4b.md)
     *
     * @param array $lst the words, triples, formulas, sources, values or results of the data
     * @param user_message $msg to collect the export problems
     * @param phrase_list|null $phr_lst all phrases of the data, so that the status line names the phrases of a value
     *                                  or a result while it is exported (status_names)
     * @param bool $do_load false for the values and results, whose walk has loaded what their export needs
     * @return array the export json of each object with its database id as the first field
     */
    private function with_ids(array $lst, user_message $msg, ?phrase_list $phr_lst = null, bool $do_load = true): array
    {
        global $sys;
        usort($lst, fn($a, $b) => $this->compare_ids($this->client_id($a), $this->client_id($b)));
        $exp_typ = [export_type::EXCL_TRANSLATIONS];
        $result = [];
        foreach ($lst as $obj) {
            // e.g. the export of a word reads its refs, so a slow export names the object or the phrases of a value
            $sys->times->start_read($this->status_names($obj, $phr_lst));
            $result[] = [json_fields::ID => $this->client_id($obj)] + $obj->export_json($msg, $exp_typ, $do_load);
        }
        $sys->times->end_read();
        return $result;
    }

    /**
     * set the loaded source on each value like the reload of value_base::load_source, because the values are
     * exported without their reload and the source list has loaded each source only for its first value
     *
     * @param value_list $val_lst the values of the data
     * @param array $src_lst the sources of the data with their names (sources)
     * @param user_message $msg to report a source that cannot be loaded
     * @return void
     */
    private function set_sources(value_list $val_lst, array $src_lst, user_message $msg): void
    {
        $src_by_id = [];
        foreach ($src_lst as $src) {
            $src_by_id[$src->id()] = $src;
        }
        foreach ($val_lst->lst() as $val) {
            $src_id = $val->get_source_id();
            if ($src_id <= 0) {
                // so that the export names no empty source
                $val->set_source(null);
            } elseif (array_key_exists($src_id, $src_by_id)) {
                $val->set_source($src_by_id[$src_id]);
            } else {
                $val->load_source($msg);
            }
        }
    }

    /**
     * set the formula with its name on each result like the reload of result::export_json, because the results
     * are exported without their reload and their list load maps only the formula id
     *
     * @param result_list $res_lst the results of the data
     * @param formula_list $frm_lst the formulas of the data with their names, which most results use
     * @param user_message $msg to report a formula that cannot be loaded
     * @return void
     */
    private function set_formulas(result_list $res_lst, formula_list $frm_lst, user_message $msg): void
    {
        $frm_by_id = [];
        foreach ($frm_lst->lst() as $frm) {
            $frm_by_id[$frm->id()] = $frm;
        }
        foreach ($res_lst->lst() as $res) {
            $frm_id = $res->formula_id();
            if ($frm_id != 0) {
                if (!array_key_exists($frm_id, $frm_by_id)) {
                    // e.g. a formula that the data does not list, loaded once for all its results
                    $frm = new formula($res->get_user());
                    if ($frm->load_by_id($frm_id, $msg) != 0) {
                        $frm_by_id[$frm_id] = $frm;
                    } else {
                        $frm_by_id[$frm_id] = null;
                    }
                }
                // a formula that cannot be loaded leaves the id and an empty name like the reload
                if ($frm_by_id[$frm_id] != null) {
                    $res->set_formula($frm_by_id[$frm_id]);
                }
            }
        }
    }

    /**
     * @param object $obj a word, triple, formula, source, value or result of the data
     * @return int|string the id that the api sends for the object, which is the group id for a
     *                    result like in the result api (result::api_json_array) and not the text
     *                    key of a result that its source group has moved to a bigger table
     */
    private function client_id(object $obj): int|string
    {
        return $obj instanceof result ? $obj->grp()->id() : $obj->id();
    }

    /**
     * @param object $obj a word, triple, formula, source, value or result of the data
     * @param phrase_list|null $phr_lst all phrases of the data to name the phrases of a value or a result without a read
     * @return array the names that the status line shows while the object is exported e.g. the phrases of the group
     *               of a value; empty if unknown
     */
    private function status_names(object $obj, ?phrase_list $phr_lst): array
    {
        $result = [];
        if ($obj instanceof sandbox_value) {
            if ($phr_lst != null) {
                // the group id holds the phrase ids, so the names are found in the phrases of the data
                $ids = new phr_ids($obj->grp()->id_lst());
                $result = $phr_lst->get_by_ids($ids)->names();
            }
        } else {
            $result = [$obj->name()];
        }
        return $result;
    }

    /**
     * a total order of the ids: the integer ids first by their number, then the text keys of the
     * values and results e.g. "fQ-ex-/u+2V+" by their text, because a mixed comparison of a number
     * and a text is not transitive
     *
     * @param int|string $id_a the id of the first object
     * @param int|string $id_b the id of the second object
     * @return int below zero if the first id comes first, zero if both are the same, else above zero
     */
    private function compare_ids(int|string $id_a, int|string $id_b): int
    {
        $result = is_string($id_a) <=> is_string($id_b);
        if ($result == 0 and is_string($id_a)) {
            $result = strcmp($id_a, $id_b);
        } elseif ($result == 0) {
            $result = $id_a <=> $id_b;
        }
        return $result;
    }


    /*
     * language
     */

    /**
     * the phrase data in the language of the request: the names and descriptions of the words, triples, formulas
     * and sources in the language, and also each name that refers to one of them e.g. the words of a value, the
     * from and to of a triple or a name in the expression of a formula, so that the data refers only to its own
     * names; the words, the triples, the formulas and the sources are read by one statement each
     *
     * @param array $vars the phrase data in the default language
     * @param word_list $wrd_lst the words of the data in the default language
     * @param triple_list $trp_lst the triples of the data in the default language
     * @param formula_list $frm_lst the formulas of the data in the default language
     * @param array $src_lst the sources of the data in the default language
     * @param user_message $msg with the user and the language of the request
     * @return array the phrase data in the language of the request
     */
    private function in_language(
        array        $vars,
        word_list    $wrd_lst,
        triple_list  $trp_lst,
        formula_list $frm_lst,
        array        $src_lst,
        user_message $msg
    ): array
    {
        $lan_wrd_lst = new word_list($msg->usr);
        if ($wrd_lst->ids() != []) {
            $lan_wrd_lst->load_by_ids($wrd_lst->ids(), $msg);
        }
        $lan_trp_lst = new triple_list($msg->usr);
        if ($trp_lst->ids() != []) {
            $lan_trp_lst->load_by_ids($trp_lst->ids(), $msg);
        }
        // each object of the data with the same object in the language, by the part of the data
        $pairs = [];
        foreach ($wrd_lst->lst() as $wrd) {
            $pairs[] = [json_fields::WORDS, $wrd, $lan_wrd_lst->get($wrd->id())];
        }
        foreach ($trp_lst->lst() as $trp) {
            $pairs[] = [json_fields::TRIPLES, $trp, $lan_trp_lst->get($trp->id())];
        }
        $lan_frm_lst = new formula_list($msg->usr);
        if ($frm_lst->ids() != []) {
            $lan_frm_lst->load_by_ids($frm_lst->ids(), $msg);
        }
        foreach ($frm_lst->lst() as $frm) {
            $pairs[] = [json_fields::FORMULAS, $frm, $lan_frm_lst->get($frm->id())];
        }
        $src_ids = $this->source_ids($src_lst);
        $lan_src_lst = new source_list($msg->usr);
        if ($src_ids != []) {
            $lan_src_lst->load_by_ids($src_ids, $msg);
        }
        foreach ($src_lst as $src) {
            $pairs[] = [json_fields::SOURCES, $src, $lan_src_lst->get($src->id())];
        }
        $fixed = $this->fixed_names($trp_lst, $msg);
        $names = $this->derived_names($this->names_in_language($pairs, $fixed), $trp_lst, $fixed);
        $names = $this->unique_names($names, $this->default_names($pairs), $msg);
        return $this->renamed($vars, $names, $this->texts_in_language($pairs), $this->link_names($trp_lst));
    }

    /**
     * @param array $src_lst the sources of the data in the default language
     * @return array the ids of the sources that are in the database, without a source of a text that is not in the
     *               database, which has no texts in a language
     */
    private function source_ids(array $src_lst): array
    {
        $result = [];
        foreach ($src_lst as $src) {
            if ($src->id() != 0) {
                $result[] = $src->id();
            }
        }
        return $result;
    }

    /**
     * the names that the scripts of the page or the import find by their name, which stay in the default language:
     * the calculator and table keywords and the phrases that they are built from e.g. column of calculator result
     * column, because the import compares a keyword with calculator_keywords.json, and the FIXED_NAMES
     *
     * @param triple_list $trp_lst the triples of the data in the default language
     * @param user_message $msg to report a loop that has been stopped by its limit
     * @return array the names of the data that stay in the default language
     */
    private function fixed_names(triple_list $trp_lst, user_message $msg): array
    {
        $result = array_merge(
            array_keys(triples::CALCULATOR_KEYWORDS),
            array_keys(triples::TABLE_KEYWORDS),
            self::FIXED_NAMES);
        $added = true;
        $loops = 0;
        while ($added and $loops < def::MAX_LOOP) {
            $added = false;
            foreach ($trp_lst->lst() as $trp) {
                if (in_array($trp->name(), $result)) {
                    foreach ([$trp->get_from()?->name() ?? '', $trp->get_to()?->name() ?? ''] as $side) {
                        if ($side != '' and !in_array($side, $result)) {
                            $result[] = $side;
                            $added = true;
                        }
                    }
                }
            }
            $loops++;
        }
        $this->report_loop_limit($added, 'fixed names', $msg);
        return $result;
    }

    /**
     * @param array $pairs the part, the object in the default language and the same object in the language or null
     * @param array $fixed the names that stay in the default language
     * @return array the name in the language by the name in the default language of each object whose name differs
     */
    private function names_in_language(array $pairs, array $fixed): array
    {
        $result = [];
        foreach ($pairs as [, $obj, $lan_obj]) {
            $name = $obj->name() ?? '';
            $lan_name = $this->loaded_name($lan_obj);
            // the first object of a name decides e.g. the word of a formula before the formula
            $is_new = ($lan_name != '' and $lan_name != $name and !array_key_exists($name, $result));
            if ($name != '' and $is_new and !in_array($name, $fixed)) {
                $result[$name] = $lan_name;
            }
        }
        return $result;
    }

    /**
     * @param object|null $lan_obj the object read in the language or null if the read has not found it
     * @return string the name of the object in the language or an empty string if the object has not been read
     */
    private function loaded_name(?object $lan_obj): string
    {
        $result = '';
        if ($lan_obj !== null and $lan_obj->id() != 0) {
            $result = $lan_obj->name() ?? '';
        }
        return $result;
    }

    /**
     * a triple without own name in the language whose name starts with the name of its from phrase e.g.
     * "PV option east" of "PV" starts with the name of the from in the language, because the calculator editor
     * finds e.g. the options of a selector by the name of the from (calculator_editor.js "option" and "side result")
     *
     * @param array $names the name in the language by the name in the default language
     * @param triple_list $trp_lst the triples of the data in the default language
     * @param array $fixed the names that stay in the default language
     * @return array the names in the language with the names of these triples
     */
    private function derived_names(array $names, triple_list $trp_lst, array $fixed): array
    {
        $result = $names;
        foreach ($trp_lst->lst() as $trp) {
            $name = $trp->name() ?? '';
            $from = $trp->get_from()?->name() ?? '';
            $from_lan = $result[$from] ?? '';
            $is_derived = ($from_lan != '' and str_starts_with($name, $from . ' '));
            if ($is_derived and !array_key_exists($name, $result) and !in_array($name, $fixed)) {
                $result[$name] = $from_lan . substr($name, strlen($from));
            }
        }
        return $result;
    }

    /**
     * @param array $pairs the part, the object in the default language and the same object in the language or null
     * @return array the names of all objects of the data in the default language, each once
     */
    private function default_names(array $pairs): array
    {
        $result = [];
        foreach ($pairs as [, $obj]) {
            $name = $obj->name() ?? '';
            if ($name != '' and !in_array($name, $result)) {
                $result[] = $name;
            }
        }
        return $result;
    }

    /**
     * drop a name in the language that would be the name of two objects of the data e.g. if the German name of a
     * word is the English name of another word of the data that has no German name; both objects keep their name
     * in the default language, so that each name of the data still names one object
     *
     * @param array $names the name in the language by the name in the default language
     * @param array $def_names all names of the data in the default language
     * @param user_message $msg to report a loop that has been stopped by its limit
     * @return array the names in the language that are unique within the data
     */
    private function unique_names(array $names, array $def_names, user_message $msg): array
    {
        $result = $names;
        $dropped = true;
        $loops = 0;
        while ($dropped and $loops < def::MAX_LOOP) {
            $dropped = false;
            $by_name = [];
            foreach ($def_names as $name) {
                $by_name[$result[$name] ?? $name][] = $name;
            }
            foreach ($by_name as $same_names) {
                if (count($same_names) > 1) {
                    foreach ($same_names as $name) {
                        if (array_key_exists($name, $result)) {
                            unset($result[$name]);
                            $dropped = true;
                        }
                    }
                }
            }
            $loops++;
        }
        $this->report_loop_limit($dropped, 'unique names', $msg);
        return $result;
    }

    /**
     * @param array $pairs the part, the object in the default language and the same object in the language or null
     * @return array the description and the plural in the language by the part and the name in the default language
     */
    private function texts_in_language(array $pairs): array
    {
        $result = [];
        foreach ($pairs as [$part, $obj, $lan_obj]) {
            if ($lan_obj?->id() != 0) {
                $texts = [];
                if (($lan_obj->description ?? '') != '') {
                    $texts[json_fields::DESCRIPTION] = $lan_obj->description;
                }
                if (($lan_obj instanceof word or $lan_obj instanceof triple) and ($lan_obj->plural ?? '') != '') {
                    $texts[json_fields::PLURAL] = $lan_obj->plural;
                }
                $result[$part][$obj->name() ?? ''] = $texts;
            }
        }
        return $result;
    }

    /**
     * @param triple_list $trp_lst the triples of the data in the default language
     * @return array the name of each triple by its from, verb and to, which also names a triple without name in the data
     */
    private function link_names(triple_list $trp_lst): array
    {
        $result = [];
        foreach ($trp_lst->lst() as $trp) {
            $key = $this->link_key($trp->get_from()?->name() ?? '', $trp->get_verb_name(), $trp->get_to()?->name() ?? '');
            $result[$key] = $trp->name() ?? '';
        }
        return $result;
    }

    /**
     * @param string $from the name of the from phrase
     * @param string $verb the name of the verb
     * @param string $to the name of the to phrase
     * @return string the key of a triple by its from, verb and to
     */
    private function link_key(string $from, string $verb, string $to): string
    {
        return $from . self::LINK_KEY_SEP . $verb . self::LINK_KEY_SEP . $to;
    }

    /**
     * @param array $vars the phrase data in the default language
     * @param array $names the name in the language by the name in the default language
     * @param array $texts the description and the plural in the language by the part and the name in the default language
     * @param array $link_names the name of each triple by its from, verb and to in the default language
     * @return array the phrase data with the names and texts in the language
     */
    private function renamed(array $vars, array $names, array $texts, array $link_names): array
    {
        $result = $vars;
        foreach ($result[json_fields::SELECTION] ?? [] as $pos => $entry) {
            $part = array_key_exists(json_fields::EX_FROM, $entry) ? json_fields::TRIPLES : json_fields::WORDS;
            $result[json_fields::SELECTION][$pos] = $this->entry_renamed($entry, $part, $names, $texts, $link_names);
        }
        foreach (self::LANGUAGE_PARTS as $part) {
            foreach ($result[$part] ?? [] as $pos => $entry) {
                $result[$part][$pos] = $this->entry_renamed($entry, $part, $names, $texts, $link_names);
            }
        }
        foreach (self::REFERENCE_PARTS as $part) {
            foreach ($result[$part] ?? [] as $pos => $entry) {
                $result[$part][$pos] = $this->references_renamed($entry, $names);
            }
        }
        return $result;
    }

    /**
     * a word, triple, formula or source of the data with its name and texts in the language; a triple without name
     * whose name in the language differs gets it as its name, because a client builds the name of a triple without
     * name from the from, the verb and the to, but the verb stays in the default language
     *
     * @param array $entry the json of the object in the default language
     * @param string $part the part of the data e.g. json_fields::WORDS
     * @param array $names the name in the language by the name in the default language
     * @param array $texts the description and the plural in the language by the part and the name in the default language
     * @param array $link_names the name of each triple by its from, verb and to in the default language
     * @return array the json of the object in the language
     */
    private function entry_renamed(array $entry, string $part, array $names, array $texts, array $link_names): array
    {
        $key = $this->link_key($entry[json_fields::EX_FROM] ?? '', $entry[json_fields::EX_VERB] ?? '', $entry[json_fields::EX_TO] ?? '');
        $name = $entry[json_fields::NAME] ?? $link_names[$key] ?? '';
        $result = $this->references_renamed($entry, $names);
        if (array_key_exists($name, $names)) {
            $result[json_fields::NAME] = $names[$name];
        }
        foreach ($texts[$part][$name] ?? [] as $fld => $txt) {
            $result[$fld] = $txt;
        }
        if (array_key_exists(json_fields::DESCRIPTION, $result)) {
            $result[json_fields::DESCRIPTION] = $this->placeholders_renamed($result[json_fields::DESCRIPTION], $names);
        }
        return $result;
    }

    /**
     * @param array $entry the json of an object of the data
     * @param array $names the name in the language by the name in the default language
     * @return array the json of the object that names the other objects of the data by their name in the language
     */
    private function references_renamed(array $entry, array $names): array
    {
        $result = $entry;
        foreach (self::NAME_FIELDS as $fld) {
            if (is_string($result[$fld] ?? null)) {
                $result[$fld] = $names[$result[$fld]] ?? $result[$fld];
            }
        }
        foreach (self::NAME_LIST_FIELDS as $fld) {
            if (is_array($result[$fld] ?? null)) {
                $result[$fld] = array_map(fn($name) => is_string($name) ? $names[$name] ?? $name : $name, $result[$fld]);
            }
        }
        if (is_string($result[json_fields::EXPRESSION] ?? null)) {
            $result[json_fields::EXPRESSION] = $this->expression_renamed($result[json_fields::EXPRESSION], $names);
        }
        return $result;
    }

    /**
     * @param string $expression the expression of a formula in the user format e.g. "a" = "b" * "c"
     * @param array $names the name in the language by the name in the default language
     * @return string the expression with each name of a phrase or formula in the language
     */
    private function expression_renamed(string $expression, array $names): string
    {
        $dlm = preg_quote(chars::TERM_DELIMITER, '/');
        $pattern = '/' . $dlm . '([^' . $dlm . ']+)' . $dlm . '/';
        return preg_replace_callback($pattern,
            fn(array $found) => chars::TERM_DELIMITER . ($names[$found[1]] ?? $found[1]) . chars::TERM_DELIMITER,
            $expression);
    }

    /**
     * @param string $text a description that names a source by a placeholder e.g. {source:ABB Ltd, ...}
     * @param array $names the name in the language by the name in the default language
     * @return string the description with the name of each source in the language
     */
    private function placeholders_renamed(string $text, array $names): string
    {
        return preg_replace_callback(self::SOURCE_PLACEHOLDER_PATTERN,
            fn(array $found) => array_key_exists($found[1], $names)
                ? str_replace($found[1], $names[$found[1]], $found[0])
                : $found[0],
            $text);
    }

}
