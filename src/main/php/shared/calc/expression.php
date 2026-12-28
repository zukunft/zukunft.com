<?php

/*

    shared/calc/expression.php - common parts of the formula expressing handling used in front- and backend
    --------------------------

    repeating some backend functions in the frontend, but based on the frontend cache and frontend object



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

namespace Zukunft\ZukunftCom\main\php\shared\calc;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\shared\enum\messages;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_PHRASE . 'term_list.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_WORD . 'word.php';
//include_once html_paths::FORMULA . 'formula.php';
//include_once html_paths::PHRASE . 'term.php';
//include_once html_paths::PHRASE . 'term_list.php';
//include_once html_paths::WORD . 'triple.php';
//include_once html_paths::VERB . 'verb.php';
//include_once html_paths::WORD . 'word.php';
include_once paths::SHARED_CONST . 'chars.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\web\formula\formula as formula_ui;
use Zukunft\ZukunftCom\main\php\web\phrase\term as term_ui;
use Zukunft\ZukunftCom\main\php\web\phrase\term_list as term_list_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\verb\verb as verb_ui;
use Zukunft\ZukunftCom\main\php\web\word\triple as triple_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\library;

class expression
{

    /*
     * constants
     */

    // the minimum length of a formula expression in the database reference format
    const int MIN_REF_LENGTH = 3;
    // the minimum length of a formula expression in the human-readable format
    const int MIN_LENGTH = 4;

    /*
     * object vars
     */

    // the formula expression in the human-readable format
    private ?string $usr_text = null;
    // true if the reference text has been updated and not yet converted
    private bool $usr_text_dirty = false;
    // the formula expression with the database references
    private ?string $ref_text = null;
    // true if the human-readable text has been updated and not yet converted
    private bool $ref_text_dirty = false;
    // the formula name only for better user messages
    public string $frm_name = '';


    /*
     * construct and map
     */

    function reset(): void
    {
        $this->usr_text = null;
        $this->usr_text_dirty = false;
        $this->ref_text = null;
        $this->ref_text_dirty = false;
        $this->frm_name = '';
    }

    /**
     * the local message of a conversion, of the class that the term loads of this side expect,
     * because a frontend load e.g. web word::load_by_id accepts only the frontend user_message
     * @return user_message|user_message_ui an empty message to collect the problems of one conversion
     */
    protected function conversion_msg(): user_message|user_message_ui
    {
        return new user_message();
    }


    /*
     * set and get
     */

    /**
     * update the database reference expression and the human-readable format
     * @param string|null $ref_txt the formula expression in the database reference format
     * @param string|null $usr_txt the formula expression in the human-readable format
     * @return void
     */
    function set_ref_and_user_text(?string $ref_txt, ?string $usr_txt): void
    {
        if ($ref_txt != null) {
            $this->ref_text = $ref_txt;
            $this->ref_text_dirty = false;
        }
        if ($usr_txt != null) {
            $this->usr_text = $usr_txt;
            $this->usr_text_dirty = false;
        }
    }

    /**
     * update the expression by setting the human-readable format and try to update the database reference format
     * @param string|null $usr_txt the formula expression in the human-readable format
     * @param term_list|term_list_ui|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return void
     */
    function set_user_text(
        ?string                     $usr_txt,
        user_message|Message        $msg,
        term_list|term_list_ui|null $trm_lst = null
    ): void
    {
        if ($usr_txt != null) {
            $this->usr_text = $usr_txt;
            $this->usr_text_dirty = false;
            $this->ref_text_dirty = true;
            $this->ref_text($msg, $trm_lst);
        }
    }

    /**
     * update the expression by setting the database reference format and try to update the human-readable format
     * @param string|null $ref_txt the formula expression in the database reference format
     * @param term_list|term_list_ui|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return void
     */
    function set_ref_text(
        ?string                     $ref_txt,
        user_message|Message        $msg,
        term_list|term_list_ui|null $trm_lst = null
    ): void
    {
        if ($ref_txt != null) {
            $this->ref_text = $ref_txt;
            $this->ref_text_dirty = false;
            $this->usr_text_dirty = true;
            $this->user_text($msg, $trm_lst);
        }
    }

    /**
     * @param user_message $msg to enrich with problems and suggested solution
     * @param term_list|term_list_ui|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return string|null the recreated expression in the human-readable format or null if an error has occurred
     */
    function user_text(user_message|Message $msg, term_list|term_list_ui|null $trm_lst = null): ?string
    {
        if ($this->usr_text_dirty) {
            // a local message like in ref_text, so that the conversion judges only itself
            $conv_msg = $this->conversion_msg();
            $this->usr_text = $this->get_usr_text($trm_lst, $conv_msg);
            $msg->merge($conv_msg);
        }
        if (!$this->usr_text_dirty) {
            return $this->usr_text;
        } else {
            return '';
        }
    }

    /**
     * get and set the reference text based on the user formula expression
     * TODO Prio 2 do not call it from the frontend
     * @param user_message|Message $msg to enrich with problems and suggested solution
     * @param term_list|term_list_ui|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return string|null the recreated expression in the database reference format or null if an error has occurred
     */
    function ref_text(
        user_message|Message        $msg,
        term_list|term_list_ui|null $trm_lst = null
    ): ?string
    {
        // the conversion reports its problems on $msg; formula_map::expression checks a stored pair of both texts
        if ($this->ref_text_dirty or $this->ref_text == null or $this->ref_text == '') {
            // a local message, because the is_ok() gate must judge only this conversion: with a
            // shared message an error that the caller collected earlier would keep the converted
            // text from being stored; most callers use this as a getter and pass no message
            $conv_msg = $this->conversion_msg();
            $new_ref_txt = $this->get_ref_text($trm_lst, $conv_msg);
            if ($conv_msg->is_ok()) {
                $this->ref_text = $new_ref_txt;
                $this->ref_text_dirty = false;
            }
            $msg->merge($conv_msg);
        }
        if (!$this->ref_text_dirty) {
            return $this->ref_text;
        } else {
            return '';
        }
    }

    /**
     * the reference text for the display, debug and string split helpers
     * only dsp_id(), log_debug and the string split helpers use this variant, because their
     * output is display-only; every path that can report to the user calls ref_text($msg)
     * @param term_list|term_list_ui|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return string|null the recreated expression in the database reference format
     */
    function ref_text_ui(user_message_ui|Message $msg, term_list|term_list_ui|null $trm_lst = null): ?string
    {
        return $this->ref_text($msg, $trm_lst);
    }

    /**
     * the human-readable text for the display, debug and string split helpers, see ref_text_ui()
     * @param term_list|term_list_ui|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return string|null the recreated expression in the human-readable format
     */
    function user_text_ui(term_list|term_list_ui|null $trm_lst = null): ?string
    {
        $dsp_msg = $this->conversion_msg(); // not reported: a display-only read, see ref_text_ui
        return $this->user_text($dsp_msg, $trm_lst);
    }


    /*
     * convert
     * internal function to convert from reference text to user text and back
     */

    /**
     * convert the user text to the database reference format
     * @param term_list|term_list_ui|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @param user_message $msg to enrich with problems and suggested solution
     * @return string the expression in the formula reference format
     */
    protected function get_ref_text(
        term_list|term_list_ui|null  $trm_lst,
        user_message|user_message_ui $msg
    ): string
    {
        // an expression without user text has nothing to convert, which e.g. the empty check of symbol_list reports
        if ($this->usr_text == null or $this->usr_text == '') {
            return '';
        }

        $result = '';

        // check the formula indicator "=" and convert the left and right part separately
        // TODO Prio 1 check that a false return of strpos is always handled
        $pos = strpos($this->usr_text, chars::CHAR_CALC);
        if ($pos === false) {
            $msg->add(msg_id::EXPRESSION_EQUAL_SIGN_MISSING, [
                msg_id::VAR_FORMULA => $this->usr_text
            ]);
        } else {
            if ($pos >= 0) {
                $left_part = $this->res_part_usr();
                $right_part = $this->r_part_usr();
                $left_part = $this->get_ref_part($left_part, $trm_lst, $msg);
                // continue with the right part of the expression only if the left part has been fine
                if (!$this->ref_text_dirty) {
                    $right_part = $this->get_ref_part($right_part, $trm_lst, $msg);
                }
                $result = $left_part . chars::CHAR_CALC . $right_part;
            }
        }

        // remove all spaces because they are not relevant for calculation and to avoid too much recalculation
        return str_replace(" ", "", $result);
    }

    /**
     * @param term_list|term_list_ui|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return string the formula expression converted to the user text from the database reference format
     * e.g. converts "{w5}={w6}{l12}/{f19}" to "'percent' = 'sales' 'differentiator'/'Total sales'"
     */
    protected function get_usr_text(
        term_list|term_list_ui|null  $trm_lst,
        user_message|user_message_ui $msg
    ): string
    {
        log_debug($this->ref_text_ui($msg));
        $result = '';

        // check the formula indicator "=" and convert the left and right part separately
        // an expression without result part starts with the "=", so the "=" is converted at any position
        $ref_txt = $this->ref_text($msg, $trm_lst);
        if (str_contains($ref_txt, chars::CHAR_CALC)) {
            $left_part = $this->res_part($msg);
            $right_part = $this->r_part($msg);
            $left_part = $this->get_usr_part($left_part, $trm_lst, $msg);
            // continue with the right part of the expression only if the left part has been fine
            if (!$this->usr_text_dirty) {
                $right_part = $this->get_usr_part($right_part, $trm_lst, $msg);
            }
            $result = $left_part . chars::CHAR_CALC . $right_part;
        }

        log_debug('done "' . $result . '"');
        return $result;
    }

    /*
     * internal
     * functions public just for testing
     */

    /**
     * find the position of the formula indicator "="
     * use the part left of it to add the words to the result
     */
    function res_part(user_message|user_message_ui $msg): string
    {
        $lib = new library();
        $result = $lib->str_left_of($this->ref_text_ui($msg), chars::CHAR_CALC);
        return trim($result);
    }

    function res_part_usr(): string
    {
        $lib = new library();
        $result = $lib->str_left_of($this->user_text_ui(), chars::CHAR_CALC);
        return trim($result);
    }

    function r_part(user_message|Message $msg): string
    {
        $lib = new library();
        $result = $lib->str_right_of($this->ref_text_ui($msg), chars::CHAR_CALC);
        return trim($result);
    }

    function r_part_usr(): string
    {
        $lib = new library();
        $result = $lib->str_right_of($this->user_text_ui(), chars::CHAR_CALC);
        return trim($result);
    }

    /*
     * part loading
     */

    /**
     * converts a formula from the user text format to the database reference format
     * e.g. converts "='sales' 'differentiator'/'Total sales'" to "={w6}{l12}/{f19}"
     *
     * @param string $frm_part_text the expression text in user format that should be converted
     * @param term_list|term_list_ui|null $trm_lst a list of preloaded terms that should be preferred used for the conversion
     * @param user_message $msg to enrich with problems and suggested solution
     * @return string the expression text in the database ref format
     */
    private function get_ref_part(
        string                      $frm_part_text,
        term_list|term_list_ui|null $trm_lst,
        user_message|Message        $msg
    ): string
    {
        $result = $frm_part_text;

        // if everything works fine the user text is not dirty anymore
        $this->ref_text_dirty = false;

        if ($frm_part_text != '') {
            // find the first word
            $start = 0;
            $pos = strpos($result, chars::TERM_DELIMITER, $start);
            $end = ($pos !== false) ? strpos($result, chars::TERM_DELIMITER, $pos + 1) : false;
            while ($end !== False) {
                // for 12'45'78: pos = 2, end = 5, name = 45, left = 12. right = 78
                $name = substr($result, $pos + 1, $end - $pos - 1);
                $left = substr($result, 0, $pos);
                $right = substr($result, $end + 1);
                log_debug('name "' . $name . '" (' . $end . ') left "' . $left . '" (' . $pos . ') right "' . $right . '"');

                $db_sym = '';
                $missing_in_lst = false;

                // check if the preloaded terms can be used for the conversion
                if ($trm_lst != null) {
                    $trm = $trm_lst->get_by_name($name, $msg);
                    // TODO Prio 1 avoid loading the corresponding formula
                    if ($trm != null) {
                        if ($trm->obj()::class == word::class) {
                            if ($trm->obj()->type_id == phrase_types::FORMULA_LINK_ID) {
                                $frm_trm = new formula($this->usr);
                                $frm_trm->load_by_name($name, $msg);
                                $trm = $frm_trm->term();
                            }
                        }
                        if ($trm->obj_id() > 0) {
                            $db_sym = $this->get_db_sym($trm);
                        }
                    } else {
                        $msg->add(msg_id::FORMULA_TERM_MISSING, [
                            msg_id::VAR_NAME => $name,
                            msg_id::VAR_FORMULA => $this->frm_name,
                            msg_id::VAR_EXPRESSION => $frm_part_text
                        ]);
                        $this->ref_text_dirty = true;
                        $missing_in_lst = true;
                    }

                }

                // a term that the preloaded terms do not know is reported above, which fails the conversion,
                // so a database read could not change the result and would e.g. read in a unit test without database;
                // a known term without id yet e.g. of an import is still read, because the database may know it
                if ($db_sym == '' and !$missing_in_lst) {
                    $db_sym = $this->get_term_symbol($name, $msg);
                }

                $result = $left . $db_sym . $right;
                log_debug('exchanged to "' . $result . '"');

                // find the next word
                $start = strlen($left) + strlen($db_sym);
                $end = false;
                if ($start < strlen($result)) {
                    $pos = strpos($result, chars::TERM_DELIMITER, $start);
                    if ($pos !== false) {
                        $end = strpos($result, chars::TERM_DELIMITER, $pos + 1);
                    }
                }
            }

            log_debug('done "' . $result . '"');
        }
        return $result;
    }


    /*
     * internal functions
     */

    /**
     * converts a formula from the database reference format to the human-readable format
     * e.g. converts "{w6}{l12}/{f19}" to "'sales' 'differentiator'/'Total sales'"
     * @param string $frm_part_text the expression text in user format that should be converted
     * @param term_list|term_list_ui|null $trm_lst a list of preloaded terms that should be preferred used for the conversion
     * @return string the expression text in the database ref format
     */
    private function get_usr_part(string $frm_part_text, term_list|term_list_ui|null $trm_lst, user_message|user_message_ui $msg): string
    {
        $result = $frm_part_text;

        // if everything works fine the user text is not dirty anymore
        $this->usr_text_dirty = false;

        // replace the database references with the names
        $trm = $this->get_next_term_from_ref($result, $trm_lst, $msg);
        while ($trm != null) {
            $db_sym = $this->get_db_sym($trm);
            $result = str_replace($db_sym, chars::TERM_DELIMITER . $trm->name() . chars::TERM_DELIMITER, $result);
            $trm = $this->get_next_term_from_ref($result, $trm_lst, $msg);
        }

        log_debug($result);
        return $result;
    }

    /**
     * get the next term from the expression part in the database reference format
     *
     * @param string $frm_part_ref_text
     * @param term_list|term_list_ui|null $trm_lst
     * @param user_message $msg
     * @return term|term_ui|null
     */
    private function get_next_term_from_ref(
        string                       $frm_part_ref_text,
        term_list|term_list_ui|null  $trm_lst,
        user_message|user_message_ui $msg
    ): term|term_ui|null
    {
        $trm = null;

        $lib = new library();

        /*
        if ($trm_lst == null) {
            $trm_lst = new term_list_ui();
        }
        */

        // get a word
        $id = $lib->str_between($frm_part_ref_text, chars::WORD_START, chars::WORD_END);
        if ($id > 0) {
            $wrd = $trm_lst?->word_by_id($id);
            if ($wrd == null) {
                $wrd = $this->load_word($id, $msg);
            }
            if ($wrd == null) {
                $this->usr_text_dirty = true;
                log_warning('Word with id ' . $id . ' not found');
            } else {
                $trm = $wrd->term();
                // TODO Prio 2 remember the word to avoid double load
                //$trm_lst->add($trm);
            }
        }

        // get a triple
        if ($id == "") {
            $id = $lib->str_between($frm_part_ref_text, chars::TRIPLE_START, chars::TRIPLE_END);
            if ($id > 0) {
                $trp = $trm_lst?->triple_by_id($id);
                if ($trp == null) {
                    $trp = $this->load_triple($id, $msg);
                }
                if ($trp == null) {
                    $this->usr_text_dirty = true;
                    log_warning('Triple with id ' . $id . ' not found');
                } else {
                    $trm = $trp->term();
                    //$trm_lst->add($trm);
                }
            }
        }

        // get a formulas
        if ($id == "") {
            $id = $lib->str_between($frm_part_ref_text, chars::FORMULA_START, chars::FORMULA_END);
            if ($id > 0) {
                $frm = $trm_lst?->formula_by_id($id);
                if ($frm == null) {
                    $frm = $this->load_formula($id, $msg);
                }
                if ($frm == null) {
                    $this->usr_text_dirty = true;
                    log_warning('Formula with id ' . $id . ' not found');
                } else {
                    $trm = $frm->term();
                    //$trm_lst->add($trm);
                }
            }
        }

        // get a verbs
        if ($id == "") {
            $id = $lib->str_between($frm_part_ref_text, chars::VERB_START, chars::VERB_END);
            if ($id > 0) {
                // like the other terms, a verb of the preloaded list is used and only a missing verb is read
                $vrb = $trm_lst?->verb_by_id($id);
                if ($vrb == null) {
                    $vrb = $this->load_verb($id, $msg);
                }
                if ($vrb == null) {
                    $this->usr_text_dirty = true;
                    log_warning('Verb with id ' . $id . ' not found');
                } else {
                    $trm = $vrb->term();
                    //$trm_lst->add($trm);
                }
            }
        }

        return $trm;
    }

    /**
     * create the symbol for a term e.g. {w1} for the word with id 1
     * @param term|term_ui $trm the term that should be used to create the database reference symbol
     * @return string the database reference symbol e.g. {w1} for word with the id 1
     */
    protected function get_db_sym(term|term_ui $trm): string
    {
        $db_sym = '';
        if ($trm->is_word()) {
            $db_sym = chars::WORD_START . $trm->obj_id() . chars::WORD_END;
        } elseif ($trm->is_triple()) {
            $db_sym = chars::TRIPLE_START . $trm->obj_id() . chars::TRIPLE_END;
        } elseif ($trm->is_formula()) {
            $db_sym = chars::FORMULA_START . $trm->obj_id() . chars::FORMULA_END;
        } elseif ($trm->is_verb()) {
            $db_sym = chars::VERB_START . $trm->obj_id() . chars::VERB_END;
        }
        return $db_sym;
    }

    protected function get_term_symbol(string $name, Message $msg): string
    {
        // check for formulas first, because for every formula a word is also existing
        // similar to a part in get_usr_part, maybe combine
        $db_sym = $this->get_formula_symbol($name, $msg);

        // check for words
        if ($db_sym == '') {
            $db_sym = $this->get_word_symbol($name, $msg);
        }

        // check for triple
        if ($db_sym == '') {
            $db_sym = $this->get_triple_symbol($name, $msg);
        }

        // check for verbs
        if ($db_sym == '') {
            $db_sym = $this->get_verb_symbol($name, $msg);
        }

        // if still not found report the missing link
        if ($db_sym == '' and $name <> '') {
            $this->ref_text_dirty = true;
            $msg->add(msg_id::FORMULA_TERM_NAME_MISSING, [
                msg_id::VAR_NAME => $name
            ]);
        }

        return $db_sym;

    }

    /*
     * overwrite
     */

    protected function get_formula_symbol(string $name, Message $msg): string
    {
        return 'Error: function get_formula_symbol() is expected to be overwritten by a frontend or backend class function';
    }

    protected function get_word_symbol(string $name, Message $msg): string
    {
        return 'Error: function get_word_symbol() is expected to be overwritten by a frontend or backend class function';
    }

    protected function get_triple_symbol(string $name, Message $msg): string
    {
        return 'Error: function get_triple_symbol() is expected to be overwritten by a frontend or backend class function';
    }

    protected function get_verb_symbol(string $name, Message $msg): string
    {
        return 'Error: function get_verb_symbol() is expected to be overwritten by a frontend or backend class function';
    }

    protected function load_word(int $id, Message $msg): word|word_ui|null
    {
        log_err('Error: function load_word() is expected to be overwritten');
        return new word_ui();
    }

    protected function load_triple(int $id, Message $msg): triple|triple_ui|null
    {
        log_err('Error: function load_triple() is expected to be overwritten');
        return new triple_ui();
    }

    protected function load_formula(int $id, Message $msg): formula|formula_ui|null
    {
        log_err('Error: function load_formula() is expected to be overwritten');
        return new formula_ui();
    }

    protected function load_verb(int $id, Message $msg): verb|verb_ui|null
    {
        log_err('Error: function load_verb() is expected to be overwritten');
        return new verb_ui();
    }

}
