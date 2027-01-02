<?php

/*

    model/formula/expression.php - a text that implies a data selection and can calculate a number
    ----------------------------

    The main sections of this object are
    - object vars:       the variables of this expression object
    - construct and map: set the vars of this expression object to the initial value
    - id lists:          database id list of the terms used in the expression
    - extract:           get the object from the expression without database access
    - retrieve:          get the objects from the expression and load missing objects from the database
    - extract helper:    internal function to support the extract functions
    - review:            function that might be deprecated

    the formula expression with
    the right part of the equation sign which for calculation the result
    and the left part which contains phrases to be added to the result
    usually in the database reference format

    sample
    formula with name "increase"
    and expression "percent" = ("this" - "prior") / "prior
"
    original request: formula: increase, words: "Nestlé", "turnover"
    formula "increase": (next[] - last[]) / last[]
    formula "next": needs time jump value[is time jump for
    so                       -> next["time jump"->,         "follower of"->"Now"]
    1. find_missing_phrase_types: next["time jump"->"company","follower of"->"Now"]
    2. calc word:               next["YoY",                 "follower of"->"Now"]
    3. calc word:               next["YoY",                 "follower of"->"This year"]
    4. calc word:               next["YoY",                 "follower of"->"2013"]
    5. calc word:               next["YoY",                 "2014"]


    parse

    1. get inner part
    2. do fixed functions
    3. add word
    4. get values

    rules:
    a verb cannot have the same name as a word
    a formula cannot have the same name as a word
    if needed just add "(formula)"



    next needs time jump -> value[is time jump for->:time_word]
    this year:
    2013 is predecessor of 2014
    time jump for company is "YoY" -> word link table
    next

    formula types: calc:

    syntax: function_name["link_type->phrase_type:word_name"]
    or: word_from>triple:word_to e.g. “>is a:company” lists all companies
    or: word[condition_formula] e.g. “GAAP[>is:US]” use GAAP only for US based companies
    or: word1 || word2 e.g. “GAAP[>is:US]” use word1 or word2 (maybe replace “||” with “or” for users)
    or: -word e.g. “-word” remove the word from the context

    samples: next["->time_jump"] means next needs a time jump word
    db format: {f2}[->{}]

    Four steps to get the result
    1. replace functions
    2. complete words
    3. get values
    4. send calc to octave


    zu_calc("increase("Nestlé", "turnover")")
      -> find_missing_phrase_types("Nestlé", "turnover") with formula "increase" (zu_word_find_missing_types ($word_array, $formula_id))
        -> increase needs time_jump phrase_type
      -> assume_missing words("Nestlé", "turnover") with phrase_type "time_jump"
          -> get time_jump for "Nestlé", "turnover"
            -> add_word "YoY" linked to "company" linked to "Nestlé"
            -> result increase("Nestlé", "turnover", "YoY")
    -> zu_calc("next(Nestlé, turnover, YoY)")
       -> increase formula: (next() - last()) / last()
       -> add_word("Next year")
          -> zu_calc("get_value(Nestlé, turnover, YoY, Next year)")

    Sample 2
    zu_calc("country_weight("Nestlé")")
    -> formula = '="country" "differentiator"/"differentiator total"' // convert predefined formula "differentiator total"
    -> "differentiator total" = '=sum("differentiator")' // convert predefined formula "differentiator total"
    -> call 'get words("Nestlé" "country" "differentiator")', which returns a list of words ergo the result will be a list
    -> call 'get values("Nestlé" "country" "differentiator")', which returns a list of values
    -> call function sum to get the sum of the differentiators
    -> calc the percent result for each value



    Parser

    The parsing is done in two steps:

    1. add default words and replace the words with value
    2. calc the result

    Do automatic caching of the results if needed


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

namespace Zukunft\ZukunftCom\main\php\cfg\formula;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::SHARED_CALC . 'expression.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_ELEMENT . 'element.php';
include_once paths::MODEL_ELEMENT . 'element_group.php';
include_once paths::MODEL_ELEMENT . 'element_group_list.php';
include_once paths::MODEL_ELEMENT . 'element_list.php';
include_once paths::MODEL_PHRASE . 'phr_ids.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_PHRASE . 'term_list.php';
include_once paths::MODEL_PHRASE . 'trm_ids.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'chars.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_group;
use Zukunft\ZukunftCom\main\php\cfg\element\element_group_list;
use Zukunft\ZukunftCom\main\php\cfg\element\element_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\trm_ids;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\calc\expression as shared_expression;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Exception;

class expression extends shared_expression
{

    /*
     * code links
     */

    // predefined type selectors potentially used also in other classes
    const string SELECT_ALL = "all";              // to get all formula elements
    const string SELECT_PHRASE = "phrases";       // to filter only the words from the expression element list
    const string SELECT_VERB = "verbs";           // to filter only the verbs from the expression element list
    const string SELECT_FORMULA = "formulas";     // to filter only the formulas from the expression element list
    const string SELECT_VERB_WORD = "verb_words"; // to filter the words and the words implied by the verbs from the expression element list


    /*
     * object vars
     */

    public ?formula $frm = null; // the repeated formula object for database saving of the elements
    public user $usr; // to get the user settings for the conversion
    // the language of the term names of the user text e.g. German for a formula typed in German
    private int $lan_id = languages::DEFAULT_ID;


    /*
     * construct and map
     */

    function __construct(formula|formula_map|null $frm)
    {
        $this->reset();
        $this->frm = $frm;
        $this->usr = $frm->get_user();
        // empty for a formula given only by its id e.g. by an update put message, whose name the fill adds later
        $this->frm_name = $frm->name() ?? '';
    }

    /**
     * the local message of a conversion in the language of the conversion,
     * so that a term that the conversion reads by its name or id is read in this language
     * @return user_message an empty message to collect the problems of one conversion
     */
    protected function conversion_msg(): user_message
    {
        $conv_msg = new user_message(); // a buffer of one conversion, merged by ref_text and user_text of the parent
        $conv_msg->lan_id = $this->lan_id;
        return $conv_msg;
    }


    /*
     * set and get
     */

    /**
     * set the language of the term names of the user text before the conversion
     * e.g. German for a formula that a user has typed in German or that is shown in German;
     * the reference text is the same in all languages, because it uses the term ids
     * @param int $lan_id the database id of the language e.g. $msg->lan_id
     */
    function set_language(int $lan_id): void
    {
        $this->lan_id = $lan_id;
    }


    /*
     * id lists
     */

    /**
     * get a term list with all term ids used in the formula expression
     *
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @return term_list with all term ids used in the formula expression
     */
    function term_id_list(user_message $msg): term_list
    {
        $trm_lst = new term_list($this->usr);
        $exp_part = $this->r_part($msg);
        $sym_lst = $this->symbol_list($msg, $exp_part);
        foreach ($sym_lst as $sym) {
            $trm = $this->term_from_symbol($sym, $msg);
            if ($trm != null) {
                $trm_lst->add($trm);
            }
        }

        return $trm_lst;
    }

    /**
     * get a phrase list with all phrase ids used for the formula result
     *
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @return phrase_list with all phrase ids used for the formula result
     */
    function phrase_id_list(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list($this->usr);
        $exp_part = $this->res_part($msg);
        $sym_lst = $this->symbol_list($msg, $exp_part, true);
        foreach ($sym_lst as $sym) {
            $phr = $this->phrase_from_symbol($sym, $msg);
            if ($phr != null) {
                $phr_lst->add($phr);
            }
        }

        return $phr_lst;
    }

    /**
     * get a term list with all term ids used in the formula expression including the result phrases
     *
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @return term_list with all term ids used in the formula expression
     */
    function term_id_list_all(user_message $msg): term_list
    {
        $trm_lst = $this->term_id_list($msg);
        $trm_lst->merge($this->phrase_id_list($msg)->term_list());
        return $trm_lst;
    }


    /*
     * objects
     */

    /**
     * get a list with all formula elements used for the calculation of the expression result
     * and report any missing terms
     * the list does not include the result phrases.
     * don't use it for number retrieval, use element_grp_lst instead,
     * to separate expression processing from data retrieval
     *
     * @param user_message $msg to collect the error messages e.g. missing terms
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return element_list a list of all formula elements
     */
    function element_list(user_message $msg, ?term_list $trm_lst = null): element_list
    {
        return $this->element_part_list($this->r_part($msg), $msg, $trm_lst);
    }

    /**
     * get an element list with all formula elements
     * plus the phrases that should be added to the result as elements
     *
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @param term_list|null $trm_lst cache of the terns to avoid multiple db loading
     * @return element_list all formula elements including the result phrases
     */
    function elements_incl_result_phrases(
        user_message $msg,
        ?term_list   $trm_lst = null
    ): element_list
    {

        $lst = $this->element_list($msg, $trm_lst);
        $lst->merge($this->result_phrases($msg, $trm_lst));
        return $lst;
    }

    /**
     * get a list of the phrases that should be added to the result
     * and report any missing phrases
     *
     * @param user_message $msg to collect the error messages e.g. missing terms
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return element_list a list of all formula elements
     */
    function result_phrases(user_message $msg, ?term_list $trm_lst = null): element_list
    {
        return $this->element_part_list($this->res_part($msg), $msg, $trm_lst, true, true);
    }

    /**
     * get a term list with all term ids used in the formula expression
     * including the result phrases
     *
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @param term_list|null $trm_lst cache of the terns to avoid multiple db loading
     * @return term_list with all terms used in this expression
     */
    function terms(user_message $msg, ?term_list $trm_lst = null): term_list
    {
        $lst = $this->element_list($msg, $trm_lst)->term_list();
        $lst->merge($this->result_phrases($msg, $trm_lst)->term_list());
        return $lst;
    }


    /*
     * filter
     */

    /**
     * get the phrases that are user to calculate the expression result
     * used to detect if the phrases should trigger predefined function e.g. to scale the values
     *
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @returns phrase_list with the phrases from a given formula text and load the phrases
     */
    function phrases(user_message $msg, ?term_list $trm_lst = null): phrase_list
    {
        $elm_lst = $this->element_list($msg, $trm_lst)->term_list();
        return $elm_lst->phrase_list();
    }


    /*
     * info
     */

    /**
     * @return bool true if the formula expression is valid
     */
    function is_valid(user_message $msg): bool
    {
        $is_valid = true;
        if (($this->ref_text_ui($msg) == null or $this->ref_text_ui($msg) == '' or trim($this->ref_text_ui($msg)) == '=')
            and ($this->user_text_ui() == null or $this->user_text_ui() == '')) {
            $is_valid = false;
        }
        return $is_valid;
    }

    /**
     * @returns bool true if the formula contains a word, verb or formula link
     */
    function has_ref(user_message $msg): bool
    {
        if (count($this->symbols($msg)) > 0) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * array with all term symbols use in the formula
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @return array with all element / term symbols of the formula expression and of the result phrases
     */
    function symbols(user_message $msg): array
    {
        return array_merge(
            $this->symbol_list($msg, $this->r_part($msg)),
            $this->symbol_list($msg, $this->res_part($msg), true));
    }

    /**
     * get a term id of terms that are not part of the given term list
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @param term_list|null $trm_lst_in list of terms already loaded
     * @return trm_ids
     */
    function terms_missing(user_message $msg, term_list|null $trm_lst_in = null): trm_ids
    {
        $trm_lst = $this->term_id_list($msg);
        $id_lst = $trm_lst->ids();
        if ($trm_lst_in != null) {
            if (!$trm_lst_in->is_empty()) {
                $ids_loaded = $trm_lst_in->ids();
                $id_lst = array_diff($id_lst, $ids_loaded);
            }
        }
        return new trm_ids($id_lst);
    }

    /**
     * list of elements (in this case only formulas) that are of the predefined type "following"
     * e.g. "this", "next" and "prior"
     * @param term_list|null $trm_lst_in a list of preloaded terms that should be preferred used for the conversion
     * @return term_list a list of all formulas words that are using hardcoded functions
     */
    function terms_following(user_message $msg, ?term_list $trm_lst_in = null): term_list
    {
        $elm_lst = $this->element_list($msg, $trm_lst_in);
        return $elm_lst->predefined_following()->term_list();
    }


    /*
     * internal
     */

    /**
     * get an array with all element / term symbols used in the formula expression
     *
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @param string $exp_part the part of the formula expression e.g. w2 for word with id 2
     * @param bool $can_be_empty if true, no error is reported if the formula part $exp_part is empty
     * @return array with all element / term symbols from the formula expression
     */
    private function symbol_list(
        user_message $msg,
        string       $exp_part,
        bool         $can_be_empty = false
    ): array
    {
        $lib = new library();
        $lst = [];
        if ($exp_part != '') {
            $obj_sym = $lib->str_between($exp_part, chars::TERM_START, chars::TERM_END);
            while ($obj_sym != '') {
                $lst[] = $obj_sym;
                $exp_part = $lib->str_right_of($exp_part, chars::TERM_END);
                $obj_sym = $lib->str_between($exp_part, chars::TERM_START, chars::TERM_END);
            }
        } else {
            if (!$can_be_empty) {
                $msg->add(msg_id::EXPRESSION_EMPTY, [
                    msg_id::VAR_FORMULA_NAME => $this->frm_name
                ]);
            }
        }

        return $lst;
    }

    /**
     * get a term object with only the term id set e.g. w2 for word with id 2
     *
     * @param string $obj_sym the formula element symbol e.g. t2 for triple with id 2
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @return term|null the term with the id set of null of the expression is not valid
     */
    private function term_from_symbol(
        string       $obj_sym,
        user_message $msg
    ): term|null
    {
        // set vars to fallback values
        $trm = null;
        // get symbol id
        $id = $this->symbol_id($obj_sym, $msg);
        // create term object with id
        if ($msg->is_ok()) {
            $trm_chr = $obj_sym[0];
            if ($trm_chr == chars::WORD_SYMBOL) {
                $wrd = new word($this->usr);
                $wrd->id = $id;
                $trm = $wrd->term();
            } elseif ($trm_chr == chars::TRIPLE_SYMBOL) {
                $trp = new triple($this->usr);
                $trp->id = $id;
                $trm = $trp->term();
            } elseif ($trm_chr == chars::FORMULA_SYMBOL) {
                $frm = new formula($this->usr);
                $frm->id = $id;
                $trm = $frm->term();
            } elseif ($trm_chr == chars::VERB_SYMBOL) {
                $vrb = new verb();
                $vrb->id = $id;
                $trm = $vrb->term();
            } else {
                $msg->add(msg_id::EXPRESSION_SYMBOL_NOT_VALID, [
                    msg_id::VAR_NAME => $trm_chr
                ]);
            }
        }

        return $trm;
    }

    /**
     * get a phrase object with only the phrase id set e.g. w2 for word with id 2
     *
     * @param string $obj_sym the formula result symbol e.g. t2 for triple with id 2
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @return term|null the phrase with the id set of null of the symbol is not valid
     */
    private function phrase_from_symbol(
        string       $obj_sym,
        user_message $msg
    ): phrase|null
    {
        // set vars to fallback values
        $phr = null;
        // get symbol id
        $id = $this->symbol_id($obj_sym, $msg);
        // get term object
        if ($msg->is_ok()) {
            $phr_chr = $obj_sym[0];
            if ($phr_chr == chars::WORD_SYMBOL) {
                $wrd = new word($this->usr);
                $wrd->id = $id;
                $phr = $wrd->phrase();
            } elseif ($phr_chr == chars::TRIPLE_SYMBOL) {
                $trp = new triple($this->usr);
                $trp->id = $id;
                $phr = $trp->phrase();
            } else {
                $msg->add(msg_id::EXPRESSION_SYMBOL_NOT_VALID, [
                    msg_id::VAR_NAME => $phr_chr
                ]);
            }
        }

        return $phr;
    }

    /**
     * return a list of formula elements from the given part of the formula expression
     * @param string $exp_part the part of the formula expression e.g. w2 for word with id 2
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @param bool $res_phr if true the elements are used to add phrases to the result
     * @param bool $can_be_empty if true, no error is reported if the formula part $exp_part is empty
     * @return element_list the filled list of formula elements
     */
    private function element_part_list(
        string       $exp_part,
        user_message $msg,
        ?term_list   $trm_lst = null,
        bool         $res_phr = false,
        bool         $can_be_empty = false
    ): element_list
    {
        $elm_lst = new element_list($this->usr);
        $sym_lst = $this->symbol_list($msg, $exp_part, $can_be_empty);
        foreach ($sym_lst as $sym) {
            $elm = $this->element_from_symbol($sym, $msg, $trm_lst, $res_phr);
            if ($elm != null) {
                $elm_lst->add($elm);
            } else {
                $msg->add(msg_id::EXPRESSION_TERM_MISSING, [
                    msg_id::VAR_TERM => $sym,
                    msg_id::VAR_FORMULA => $this->frm->dsp_id()
                ]);
            }
        }
        return $elm_lst;
    }

    /**
     * create a formula element based on the id symbol e.g. w2 for word with id 2
     * and get the word, triple, formula or verb either from the given preloaded term list
     * or load the object from the database
     *
     * @param string $obj_sym the formula element symbol e.g. t2 for triple with id 2
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @param term_list|null $trm_lst a list of preloaded terms
     * @return element|null the filled formula element
     */
    private function element_from_symbol(
        string       $obj_sym,
        user_message $msg,
        ?term_list   $trm_lst = null,
        bool         $res_phr = false
    ): element|null
    {
        // set vars to fallback values
        $elm = null;
        // get symbol id
        $id = $this->symbol_id($obj_sym, $msg);
        // get element object
        if ($msg->is_ok()) {
            $trm_chr = $obj_sym[0];
            $class = match ($trm_chr) {
                chars::WORD_SYMBOL => word::class,
                chars::TRIPLE_SYMBOL => triple::class,
                chars::FORMULA_SYMBOL => formula::class,
                chars::VERB_SYMBOL => verb::class,
                default => ''
            };
            if ($class == '') {
                $msg->add(msg_id::EXPRESSION_SYMBOL_NOT_VALID, [
                    msg_id::VAR_NAME => $trm_chr
                ]);
            }
            if ($msg->is_ok()) {
                $trm = $trm_lst?->term_by_obj_id($id, $class);
                if ($trm == null) {
                    // if the term is not in the preloaded list load it from the database
                    // TODO Prio 1 move this to a preprocessing function
                    global $db_con;
                    if ($db_con->is_open()) {
                        $trm = new term($this->usr);
                        if ($trm->load_by_obj_id($id, $class, $msg) == 0) {
                            $trm = null;
                        }
                    }
                }
                if ($trm == null) {
                    $msg->add(msg_id::EXPRESSION_TERM_MISSING, [
                        msg_id::VAR_TERM => $obj_sym,
                        msg_id::VAR_FORMULA => $this->frm->dsp_id()
                    ]);
                } else {
                    if ($trm->id() == 0) {
                        $msg->add(msg_id::EXPRESSION_TERM_MISSING, [
                            msg_id::VAR_TERM => $trm->dsp_id(),
                            msg_id::VAR_FORMULA => $this->frm->dsp_id()
                        ]);
                    } else {
                        $elm = new element($this->usr);
                        $elm->obj = $trm->obj();
                        $elm->frm = $this->frm;
                        $elm->set_type($res_phr);
                        $elm->symbol = $this->get_db_sym($trm);
                    }
                }
            }
        }

        return $elm;
    }

    /**
     * get the id from the formula element symbol e.g. t2 for triple with id 2
     * and report an error if the symbol is not valid
     *
     * @param string $obj_sym the formula element symbol e.g. t2 for triple with id 2
     * @param user_message $msg to collect the error messages e.g. syntax errors
     * @return int|null the id of the formula element or null if the symbol is not valid
     */
    private function symbol_id(
        string       $obj_sym,
        user_message $msg
    ): int|null
    {
        // check min length
        if (strlen($obj_sym) < 2) {
            $msg->add(msg_id::EXPRESSION_SYMBOL_TOO_SHORT, [
                msg_id::VAR_NAME => chars::TERM_START . $obj_sym . chars::TERM_END
            ]);
            $id = null;
        } else {
            // check if the id is valid
            $id = substr($obj_sym, 1);
            if (!is_numeric($id)) {
                $msg->add(msg_id::EXPRESSION_ID_NOT_A_NUMBER, [
                    msg_id::VAR_NAME => $obj_sym
                ]);
                $id = null;
            } else {
                // an id that is no int (e.g. above PHP_INT_MAX) or above the max would overflow the term id to
                // a float, so it is no valid object id; filter_var compares exactly, a float cast would round
                $int_id = filter_var($id, FILTER_VALIDATE_INT);
                if ($int_id === false or $int_id == 0 or abs($int_id) > term::OBJ_ID_MAX) {
                    $msg->add(msg_id::EXPRESSION_ID_NOT_VALID, [
                        msg_id::VAR_NAME => $obj_sym
                    ]);
                    $id = null;
                } else {
                    $id = $int_id;
                }
            }
        }
        return $id;
    }


    /*
     * to deprecate
     */

    /**
     * get the phrases that should be added to the result of a formula
     *
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @returns phrase_list with the phrases that should be added to the result of a formula
     * e.g. for >"per cent" = ("this" - "prior") / "prior"< a list with the phrase "per cent" will be returned
     */
    function load_result_phrases(user_message $msg, ?term_list $trm_lst = null): phrase_list
    {
        $phr_lst = new phrase_list($this->usr);
        $phr_ids = $this->phr_id_lst($this->res_part($msg));
        if ($trm_lst == null) {
            $phr_lst->load_names_by_ids($phr_ids, $msg);
        } else {
            // takes the phrases of the cache and loads only the others
            $phr_lst->load_by_ids($phr_ids, $msg, $trm_lst->phrase_list());
        }

        return $phr_lst;
    }


    /*
     * filter elements
     * TODO Prio 2 to move to element list
     */

    /**
     * similar to element_special_following, but returns the formula and not the word
     *
     * @param user_message $msg to collect the error messages e.g. missing terms
     * @param term_list|null $trm_lst a list of preloaded terms that should be preferred used for the conversion
     * @return formula_list a list of all formulas that are using hardcoded functions
     */
    function element_special_following_frm(
        user_message $msg,
        ?term_list   $trm_lst = null
    ): formula_list
    {
        $lib = new library();

        $frm_lst = new formula_list($this->usr);
        $elm_lst = $this->element_list($msg, $trm_lst);
        if (!$elm_lst->is_empty()) {
            foreach ($elm_lst->lst() as $elm) {
                if ($elm->type() == formula::class) {
                    if ($elm->obj != null) {
                        if ($elm->obj->type_code_id() == formula_type::THIS
                            or $elm->obj->type_code_id() == formula_type::NEXT
                            or $elm->obj->type_code_id() == formula_type::PREV) {
                            $frm_lst->add($elm->obj);
                        }
                    }
                }
            }
        }

        log_debug($lib->dsp_count($frm_lst->lst()));
        return $frm_lst;
    }



    /*
     * internal
     * functions public just for testing
     */

    /**
     * @returns phr_ids with the word and triple ids from a given formula text
     * and without loading the objects from the database
     */
    function phr_id_lst(string $ref_text): phr_ids
    {
        $id_lst = [];

        $lib = new library();

        if ($ref_text <> "") {
            // add word ids to selection
            // the words are scanned on a copy, so that the triples left of a word are still found
            $wrd_txt = $ref_text;
            $new_wrd_id = $this->get_word_id($wrd_txt);
            while ($new_wrd_id != 0) {
                if (!in_array($new_wrd_id, $id_lst)) {
                    $id_lst[] = $new_wrd_id;
                }
                $wrd_txt = $lib->str_right_of($wrd_txt, chars::WORD_START . $new_wrd_id . chars::WORD_END);
                $new_wrd_id = $this->get_word_id($wrd_txt);
            }
            // add triple ids to selection
            $new_trp_id = $this->get_triple_id($ref_text);
            while ($new_trp_id != 0) {
                // the phrase id of a triple is negative, so the negative id is checked like a word id
                $trp_phr_id = $new_trp_id * -1;
                if (!in_array($trp_phr_id, $id_lst)) {
                    $id_lst[] = $trp_phr_id;
                }
                $ref_text = $lib->str_right_of($ref_text, chars::TRIPLE_START . $new_trp_id . chars::TRIPLE_END);
                $new_trp_id = $this->get_triple_id($ref_text);
            }
        }

        return new phr_ids($id_lst);
    }

    /**
     * @returns phrase_list with the word and triple ids from a given formula text
     * and without loading the objects from the database
     */
    function phr_id_lst_as_phr_lst(string $ref_text): phrase_list
    {
        $phr_lst = new phrase_list($this->usr);
        $id_lst = $this->phr_id_lst($ref_text)->lst;
        foreach ($id_lst as $id) {
            $phr_lst->add_id($id);
        }
        return $phr_lst;
    }

    /**
     * @return array of the term names used in the expression based on the user text
     * e.g. converts "'sales' 'differentiator' / 'Total sales'" to "sales, differentiator, Total sales"
     */
    function get_usr_names(): array
    {
        $result = [];
        $remaining = $this->user_text_ui();

        if ($remaining != '') {
            // find the first word
            $start = 0;
            $pos = strpos($remaining, chars::TERM_DELIMITER, $start);
            $end = ($pos !== false) ? strpos($remaining, chars::TERM_DELIMITER, $pos + 1) : false;
            while ($end !== False) {
                // for 12'45'78: pos = 2, end = 5, name = 45, left = 12. right = 78
                $name = substr($remaining, $pos + 1, $end - $pos - 1);
                if (!in_array($name, $result)) {
                    $result[] = $name;
                }
                $remaining = substr($remaining, $end + 1);

                // find the next word
                $end = false;
                if ($start < strlen($remaining)) {
                    $pos = strpos($remaining, chars::TERM_DELIMITER, $start);
                    if ($pos !== false) {
                        $end = strpos($remaining, chars::TERM_DELIMITER, $pos + 1);
                    }
                }
            }
        }
        return $result;
    }


    /*
     * internal functions
     */

    /**
     * returns the next word id if the formula string in the database format contains a word link
     * @param string $ref_text with the formula reference text e.g. ={w203}
     * @return int the word id found in the reference text or zero if no word id is found
     */
    private function get_word_id(string $ref_text): int
    {
        return $this->get_ref_id($ref_text, chars::WORD_START, chars::WORD_END);
    }

    /**
     * returns the next triple id if the formula string in the database format contains a triple link
     * @param string $ref_text with the formula reference text e.g. ={t42}
     * @return int the word id found in the reference text or zero if no triple id is found
     */
    private function get_triple_id(string $ref_text): int
    {
        return $this->get_ref_id($ref_text, chars::TRIPLE_START, chars::TRIPLE_END);
    }

    /**
     * returns the next formula id if the formula string in the database format contains a formula link
     * @param string $ref_text with the formula reference text e.g. ={f42}
     * @return int the word id found in the reference text or zero if no formula id is found
     */
    private function get_formula_id(string $ref_text): int
    {
        return $this->get_ref_id($ref_text, chars::FORMULA_START, chars::FORMULA_END);
    }

    /**
     * returns the next verb id if the formula string in the database format contains a verb link
     * @param string $ref_text with the formula reference text e.g. ={v42}
     * @return int the word id found in the reference text or zero if no verb id is found
     */
    private function get_verb_id(string $ref_text): int
    {
        return $this->get_ref_id($ref_text, chars::VERB_START, chars::VERB_END);
    }

    /**
     * returns the next positive reference (word, verb or formula) id
     * if the formula string in the database format contains a database reference link.
     * uses the $ref_text as a parameter because to ref_text is in many cases only a part of the complete reference text
     *
     * @param string $ref_text with the formula reference text e.g. ={f203}
     * @param string $start_maker the definition of the start of the reference
     * @param string $end_maker the definition of the end of the reference
     * @return int the id found in the reference text or zero if no id is found
     */
    private
    function get_ref_id(string $ref_text, string $start_maker, string $end_maker): int
    {
        $result = 0;

        $lib = new library();

        $pos_start = strpos($ref_text, $start_maker);
        if ($pos_start !== false) {
            $r_part = $lib->str_right_of($ref_text, $start_maker);
            $l_part = $lib->str_left_of($r_part, $end_maker);
            if (is_numeric($l_part)) {
                $result = $l_part;
            }
        }

        return $result;
    }

    /**
     * Create a list of all formula elements
     * with the $type parameter; the result list can be filtered.
     * The filter is done within this function. E.g. a verb can increase the number of words to return
     * if group it is true, element groups instead of single elements are returned
     * the order of the formula elements is relevant because the elements can influence each other
     */
    private function element_lst_all(
        user_message $msg,
        string       $type = self::SELECT_ALL,
        bool         $group_it = false,
        ?term_list   $trm_lst = null
    ): element_list|element_group_list
    {
        log_debug('get ' . $type . ' out of "' . $this->ref_text_ui($msg) . '" for user ' . $this->usr->name);

        $lib = new library();

        // init result and work vars
        $lst = array();
        if ($group_it) {
            $result = new element_group_list($this->usr);
            $elm_grp = new element_group;
            $elm_grp->usr = $this->usr;
        } else {
            $result = new element_list($this->usr);
        }
        $result->set_user($this->usr);
        $work = $this->r_part($msg);
        if (is_null($type) or $type == "") {
            $type = self::SELECT_ALL;
        }

        if ($work == '') {
            // zu_warning ???
            log_warning('work is empty', '', ' work is empty', (new Exception)->getTraceAsString(), $this->usr);
        } else {
            // loop over the formula text and replace ref by ref from left to right
            $found = true;
            $nbr = 0;
            while ($found and $nbr < def::MAX_LOOP) {
                log_debug('in "' . $work . '"');
                $found = false;

                // $pos is the position von the next element
                // to list the elements from left to right, set it to the right most position at the beginning of each replacement
                $obj_sym = $lib->str_between($work, chars::TERM_START, chars::TERM_END);
                if ($obj_sym != '') {
                    $elm = $this->element_from_symbol($obj_sym, $msg, $trm_lst);

                    // filter the elements if requested
                    if ($type == self::SELECT_PHRASE) {
                        if ($elm->type() != word::class and $elm->type() != triple::class) {
                            $elm->obj = null;
                        }
                    }
                    if ($type == self::SELECT_FORMULA) {
                        if ($elm->type() != formula::class) {
                            $elm->obj = null;
                        }
                    }
                    if ($type == self::SELECT_VERB) {
                        if ($elm->type() != verb::class) {
                            $elm->obj = null;
                        }
                    }
                    if ($type == self::SELECT_VERB_WORD) {
                        if ($elm->type() != word::class and $elm->type() != verb::class) {
                            $elm->obj = null;
                        }
                    }

                    // update work text
                    $work = $lib->str_right_of($work, chars::TERM_END);
                    // a filtered element is skipped, but the loop continues with the next symbol
                    $found = true;

                    // add reference to result
                    if ($elm?->obj != null) {

                        // group the references if needed
                        if ($group_it) {
                            $elm_grp->add_obj($elm, true, $msg);
                            log_debug('new group element "' . $elm->name() . '"');

                            // find the next term reference
                            $txt_between_elm = $lib->str_left_of($work, chars::TERM_START);

                            // the references without a math symbol in between are used to retrieve one value
                            // e.g. "cumulative deviation","prior", so the group keeps the text for its symbol
                            if ($this->joins_operand($txt_between_elm)) {
                                $elm_grp->set_join($txt_between_elm);
                            } else {
                                $lst[] = $elm_grp;
                                log_debug('group finished with ' . $elm->name());
                                $elm_grp = new element_group;
                                $elm_grp->usr = $this->usr;
                            }
                        } else {
                            $lst[] = $elm;
                        }
                        $nbr++;
                    }
                }
            }

            // add last element group
            if ($group_it) {
                if (!$elm_grp->is_empty()) {
                    $lst[] = $elm_grp;
                }
            }
        }
        $result->set_lst($lst);

        log_debug($lib->dsp_count($result->lst()) . ' elements');
        return $result;
    }

    /**
     * @param string $txt_between the text between two symbols of the expression e.g. "," of "{t1},{f45}"
     * @return bool true if the two symbols select one value together,
     *              because nothing or only the separator of an operand is between them
     */
    private function joins_operand(string $txt_between): bool
    {
        $txt = trim($txt_between);
        return ($txt == '' or $txt == chars::SEPARATOR);
    }


    /*
     * to review
     */

    /**
     * similar to phr_lst, but
     * e.g. for "sales" "differentiator" "country" all "country" words should be included
     * TODO Prio 2 should also include the words implied by the verbs
     */
    function phr_verb_lst(user_message $msg): phrase_list
    {
        $lib = new library();

        log_debug();
        $elm_lst = $this->element_lst_all($msg, expression::SELECT_PHRASE);
        log_debug('got ' . $lib->dsp_count($elm_lst->lst()) . ' formula elements');
        $phr_lst = new phrase_list($this->usr);
        foreach ($elm_lst->lst() as $elm) {
            log_debug('check elements ' . $elm->name());
            if ($elm->type() == formula::class) {
                if (isset($elm->wrd_obj)) {
                    $phr = $elm->wrd_obj->phrase();
                    $phr_lst->add($phr);
                } else {
                    log_err('Word missing for formula element ' . $elm->dsp_id() . '.', 'expression->phr_verb_lst');
                }
            } elseif ($elm->type() == word::class) {
                if (isset($elm->obj)) {
                    $phr = $elm->obj->phrase();
                    $phr_lst->add($phr);
                } else {
                    log_err('Word missing for formula element ' . $elm->dsp_id() . '.', 'expression->phr_verb_lst');
                }
            } elseif ($elm->type() == verb::class) {
                log_warning('Use Formula element ' . $elm->dsp_id() . ' has an unexpected type.', 'expression->phr_verb_lst');
            } else {
                log_err('Formula element ' . $elm->dsp_id() . ' has an unexpected type.', 'expression->phr_verb_lst');
            }
        }
        // TODO Prio 2 check if the phrases are already loaded
        //$phr_lst->load();
        log_debug($lib->dsp_count($phr_lst->lst()));
        return $phr_lst;
    }


    /*
     * debug
     */

    /**
     * @return string with the expression name to use it for debugging
     */
    function dsp_id(): string
    {
        // $result = '"' . $this->usr_text . '" (' . $this->ref_text . ')';
        // the user is no most cases no extra info
        // $result .= ' for user '.$this->usr->name.'';
        $msg = new user_message();
        return '"' . $this->user_text_ui() . '" (' . $this->ref_text_ui($msg) . ')';
    }

    function name(): string
    {
        return $this->user_text_ui();
    }


    /*
     * overwrite
     */

    protected function get_formula_symbol(string $name, Message $msg): string
    {
        $frm = new formula($this->usr);
        $frm->load_by_name($name, $msg);
        if ($frm->id > 0) {
            $db_sym = chars::FORMULA_START . $frm->id . chars::FORMULA_END;
            log_debug('found formula "' . $db_sym . '" for "' . $name . '"');
        } else {
            $db_sym = '';
        }
        return $db_sym;
    }

    protected function get_word_symbol(string $name, Message $msg): string
    {
        $wrd = new word($this->usr);
        $wrd->load_by_name($name, $msg);
        if ($wrd->id > 0) {
            $db_sym = chars::WORD_START . $wrd->id . chars::WORD_END;
            log_debug('found word "' . $db_sym . '" for "' . $name . '"');
        } else {
            $db_sym = '';
        }
        return $db_sym;
    }

    protected
    function get_triple_symbol(string $name, user_message|Message $msg): string
    {
        $trp = new triple($this->usr);
        $trp->load_by_name($name, $msg);
        if ($trp->id > 0) {
            $db_sym = chars::TRIPLE_START . $trp->id . chars::TRIPLE_END;
            log_debug('found triple "' . $db_sym . '" for "' . $name . '"');
        } else {
            $db_sym = '';
        }
        return $db_sym;
    }

    protected function get_verb_symbol(string $name, user_message|Message $msg): string
    {
        if ($this->message_language($msg) != languages::DEFAULT_ID) {
            $vrb_id = $this->verb_id_by_name($name, $msg);
        } else {
            $vrb = new verb;
            $vrb->set_user($this->usr);
            $vrb->load_by_name($name, $msg);
            $vrb_id = $vrb->id;
        }
        if ($vrb_id > 0) {
            $db_sym = chars::VERB_START . $vrb_id . chars::VERB_END;
            log_debug('found verb "' . $db_sym . '" for "' . $name . '"');
        } else {
            $db_sym = '';
        }
        return $db_sym;
    }

    /**
     * the verb with the given name in the language of the message, because a verb has no user rows, so its name
     * in a language is the text of the translation file; like the load of a word by name in a language the names
     * in the language are matched first and only then the default names, so "von" and "of" both find the verb "of"
     * in German and a name in the language wins over the same default name of another verb
     * (docs/llm/dev-log/2026-12-09_language_L4e.md, follow-up)
     * public just for testing
     *
     * @param string $name the name of the verb in the language or in the default language e.g. "von" or "of"
     * @param user_message|Message $msg with the language of the conversion
     * @return int the id of the verb or zero if no verb has the name in the language or in the default language
     */
    function verb_id_by_name(string $name, user_message|Message $msg): int
    {
        global $sys;

        $result = 0;
        if ($this->has_verb_list()) {
            foreach ([$this->message_language($msg), languages::DEFAULT_ID] as $lan_id) {
                if ($result == 0) {
                    $vrb_id = array_search($name, $sys->typ_lst->vrb->names_in_language($lan_id), true);
                    if ($vrb_id !== false) {
                        $result = $vrb_id;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * @param user_message|Message $msg the message of the conversion or a message without language
     * @return int the database id of the language of the message or the default language
     */
    private function message_language(user_message|Message $msg): int
    {
        $lan_id = languages::DEFAULT_ID;
        if ($msg instanceof user_message) {
            $lan_id = $msg->lan_id;
        }
        return $lan_id;
    }

    /**
     * @return bool true if the verbs of the pod with their translation files are loaded, which the names of the
     *              verbs in a language need
     */
    private function has_verb_list(): bool
    {
        global $sys;
        return $sys?->typ_lst?->vrb != null;
    }

    protected function load_word(int $id, user_message|Message $msg): ?word
    {
        $wrd = new word($this->usr);
        $wrd->load_by_id($id, $msg);
        if ($wrd->id == 0) {
            $wrd = null;
        }
        return $wrd;
    }

    protected function load_triple(int $id, user_message|Message $msg): ?triple
    {
        $trp = new triple($this->usr);
        $trp->load_by_id($id, $msg);
        if ($trp->id == 0) {
            $trp = null;
        }
        return $trp;
    }

    protected function load_formula(int $id, user_message|Message $msg): ?formula
    {
        $frm = new formula($this->usr);
        $frm->load_by_id($id, $msg);
        if ($frm->id == 0) {
            $frm = null;
        }
        return $frm;
    }

    protected
    function load_verb(int $id, user_message|Message $msg): ?verb
    {
        global $sys;

        $vrb = new verb();
        $vrb->set_user($this->usr);
        $vrb->load_by_id($id, $msg);
        if ($vrb->id == 0) {
            $vrb = null;
        } elseif ($this->message_language($msg) != languages::DEFAULT_ID and $this->has_verb_list()) {
            // a verb has no user rows, so its name in the language is the text of the translation file
            $name_lan = $sys->typ_lst->vrb->name_in_language($id, $msg->lan_id, $msg);
            if ($name_lan != '') {
                $vrb->set_name($name_lan);
            }
        }
        return $vrb;
    }


    /*
     * review
     */

    /**
     * a formula element group is a group of words, verbs, phrases or formula
     * that retrieve a value or a list of values
     * e.g. with "sector" "differentiator" all
     *
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return element_list|element_group_list with the formula element groups used in the expression
     */
    function element_grp_lst(user_message $msg, ?term_list $trm_lst = null): element_list|element_group_list
    {
        return $this->element_lst_all($msg, expression::SELECT_ALL, TRUE, $trm_lst);
    }

}
