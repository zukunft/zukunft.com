<?php

/*

    web/phrase/phrase.php - to create the html code to display a word or triple
    ---------------------

    $phr is the suggested var name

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

    Copyright (c) 1995-2023 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\web\phrase;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::SANDBOX . 'combine_named.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::HTML . 'button.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::SHARED_CONST . 'rest_ctrl.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::USER . 'user_message.php';
//include_once html_paths::VERB . 'verb.php';
include_once html_paths::VERB . 'verb_list.php';
//include_once html_paths::WORD . 'word.php';
//include_once html_paths::WORD . 'word_list.php';
include_once html_paths::WORD . 'triple.php';
// after the triple, which loads the reference classes in the order they need
include_once html_paths::REF . 'ref.php';
include_once html_paths::SHARED_CONST . 'chars.php';
include_once html_paths::SHARED_CONST . 'def.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_ENUM . 'foaf_direction.php';
include_once html_paths::SHARED_ENUM . 'languages.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED_TYPES . 'ref_types.php';
include_once html_paths::SHARED_TYPES . 'verbs.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\sandbox\combine_named;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\verb\verb_list;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\web\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class phrase extends combine_named
{

    // the qualifier in brackets at the end of a name that tells two meanings apart e.g. " (Skalierung)"
    const string QUALIFIER_PATTERN = '/\s+\([^()]*\)$/u';
    // between the full name and the description in the tooltip of a name without its qualifier
    const string TIP_SEP = ': ';

    /*
     * construct and map
     */

    /**
     * set the vars of this phrase frontend object based on the url array
     * dispatches to word::url_mapper or triple::url_mapper depending on the
     * PHRASE_CLASS url field; falls back to a currently set obj if no class is provided
     * @param array $url_array an array based on $_GET from a form submit
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto the cache as a parameter to be able to simulate test conditions
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function url_mapper(array $url_array, user_message $msg, data_object|null $dto = null): user_message
    {
        // PHRASE_CLASS encodes word vs triple; mirrors the OBJECT_CLASS dispatch in api_mapper
        $class = $url_array[url_var::PHRASE_CLASS] ?? null;
        if ($class === json_fields::CLASS_WORD) {
            $this->set_obj(new word());
        } elseif ($class === json_fields::CLASS_TRIPLE) {
            $this->set_obj(new triple());
        }
        $obj = $this->obj();
        if ($obj instanceof triple) {
            $obj->url_mapper($url_array, $msg, $dto);
            $this->set_id($obj->id());
        } elseif ($obj instanceof word) {
            $obj->url_mapper($url_array, $msg, $dto);
        } else {
            $msg->add_error_text('Phrase class missing in url ' . json_encode(url_var::without_secrets($url_array)));
        }
        return $msg;
    }

    /**
     * set the vars of this phrase frontend object bases on the api json array
     * @param array $json_array an api json message
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        if (array_key_exists(json_fields::OBJECT_CLASS, $json_array)) {
            if ($json_array[json_fields::OBJECT_CLASS] == json_fields::CLASS_WORD) {
                $wrd_ui = new word();
                $wrd_ui->api_mapper($json_array, $msg);
                $this->set_obj($wrd_ui);
            } elseif ($json_array[json_fields::OBJECT_CLASS] == json_fields::CLASS_TRIPLE) {
                $trp_ui = new triple();
                $trp_ui->api_mapper($json_array, $msg);
                $this->set_obj($trp_ui);
                // switch the phrase id to the object id
                $this->set_id($trp_ui->id());
            } else {
                $msg->add_error_text('Json class ' . $json_array[json_fields::OBJECT_CLASS] . ' not expected for a phrase');
            }
        } else {
            $msg->add_error_text('Json class missing, but expected for a phrase');
        }
        return $msg->is_ok();
    }


    /*
     * api
     */

    /**
     * @return array the json message array to send the updated data to the backend
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = array();
        if ($this->is_word()) {
            $vars[json_fields::OBJECT_CLASS] = json_fields::CLASS_WORD;
        } else {
            $trp = $this->obj();
            if ($trp != null) {
                $vars[json_fields::OBJECT_CLASS] = json_fields::CLASS_TRIPLE;
                // a triple known only by its id, e.g. a phrase of a value group named in the url,
                // has no from, verb and to, which is normal and therefore sent without them
                $vars[json_fields::FROM] = $trp->get_from()?->id();
                $vars[json_fields::VERB] = $trp->verb?->id();
                $vars[json_fields::TO] = $trp->get_to()?->id();
            }
        }
        $vars[json_fields::ID] = $this->obj_id();
        $vars[json_fields::NAME] = $this->name();
        $vars[json_fields::DESCRIPTION] = $this->get_description();
        $vars[json_fields::TYPE] = $this->type_id($msg);
        $vars[json_fields::PLURAL] = $this->get_plural();
        // TODO Prio 2 add exclude field and move to a parent object?
        if ($this->obj()?->share_id() != null) {
            $vars[json_fields::SHARE] = $this->obj()?->share_id();
        }
        if ($this->obj()?->protection_id() != null) {
            $vars[json_fields::PROTECTION] = $this->obj()?->protection_id();
        }
        return array_filter($vars, fn($value) => !is_null($value) && $value !== '');
    }


    /*
     * set and get
     */

    /**
     * set the object id based on the given phrase id
     * must have the same logic as the database view and the api
     * @param int $id the phrase id that is converted to the object id
     * @return void
     */
    function set_id(int $id): void
    {
        // a negative phrase id is always a triple, so a phrase that holds a word so far, e.g. a
        // fresh phrase, becomes a triple, else the sign is lost and the id names a word
        if ($id < 0 and !($this->obj() instanceof triple)) {
            $this->set_obj(new triple());
        }
        $this->set_obj_id(abs($id));
    }

    /**
     * @return int the id of the phrase generated from the object id
     * e.g 1 for a word with id 1, -1 for a triple with id 1
     */
    function id(): int
    {
        // the object is read once, because the id of a phrase is used for each cell of a table
        $obj = $this->obj();
        if ($obj === null) {
            return 0;
        } elseif ($obj::class == word::class) {
            return $obj->id();
        } else {
            return $obj->id() * -1;
        }
    }

    /**
     * @return int|string|null the id of the word or triple
     * e.g 1 for a word with id 1, 1 for a triple with id 1
     */
    function obj_id(): int|string|null
    {
        return $this->obj()?->id();
    }

    function get_verb(): ?verb
    {
        if ($this->is_triple()) {
            // null safe, because a phrase without an object counts as a triple and the unit symbol asks every phrase
            return $this->obj()?->get_verb();
        } else {
            return null;
        }
    }

    /**
     * @return int|null the id of the connecting verb when this phrase wraps a triple, else null
     */
    function get_verb_id(): ?int
    {
        if ($this->is_triple()) {
            return $this->get_verb()?->id();
        } else {
            return null;
        }
    }

    function get_from(): ?phrase
    {
        if ($this->is_triple()) {
            return $this->obj()?->get_from();
        } else {
            return null;
        }
    }

    function get_to(): ?phrase
    {
        if ($this->is_triple()) {
            return $this->obj()?->get_to();
        } else {
            return null;
        }
    }


    /*
     * classifications
     */

    /**
     * @return bool true if this phrase is a word or supposed to be a word
     */
    function is_word(): bool
    {
        if ($this->obj() != null) {
            if ($this->obj()::class == word::class) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    function is_triple(): bool
    {
        return !$this->is_word();
    }


    /*
     * info
     */

    function is_same(phrase $phr): bool
    {
        $result = false;
        $this_id = $this->id();
        $phr_id = $phr->id();
        if ($this_id != 0 and $phr_id != 0) {
            if ($this_id == $phr_id) {
                $result = true;
            }
        } else {
            $this_name = $this->name();
            $phr_name = $phr->name();
            if ($this_name == $phr_name) {
                $result = true;
            }
        }
        return $result;
    }

    function is_type_phrase(phrase $phr, user_message $msg): bool
    {
        global $ui_sys;

        $result = false;
        $typ_id = $this->type_id($msg);
        if ($typ_id != null) {
            $typ = $ui_sys?->typ_lst_cache?->phr_typ?->get($this->type_id($msg));
            if ($typ != null) {
                $typ_phr_lst = $typ->type_phrases($msg);
                foreach ($typ_phr_lst->lst() as $typ_phr) {
                    if ($phr->is_same($typ_phr)) {
                        $result = true;
                    }
                }
            } else {
                log_err('type for ' . $this->dsp_id() . ' not found');
            }
        }
        return $result;
    }

    /**
     * @return bool true if this phrase is of type percent
     */
    function is_percent(user_message $msg): bool
    {
        return $this->obj()->is_percent($msg);
    }

    /**
     * @return bool true if this phrase is of type factor, so that a number with this phrase is
     *              shown as a multiplier e.g. "13.2 x" (see number_symbol)
     */
    function is_factor(user_message $msg): bool
    {
        return $this->obj()->is_factor($msg);
    }

    /**
     * @return bool true if this phrase names what is measured e.g. "GDP", which describes the
     *              number like a unit (see value_list::is_unit) but is not the unit it is stated in
     */
    function is_measure_non_unit(user_message $msg): bool
    {
        return $this->obj()->is_measure_non_unit($msg);
    }

    /**
     * @param user_message $msg to report a missing phrase type list
     * @return bool true if this phrase says how a number has been found e.g. "assumed", which is
     *              shown as a mark behind the number instead of being named before it
     *              (see sandbox_value::quality_mark)
     */
    function is_value_quality(user_message $msg): bool
    {
        return $this->obj()->is_value_quality($msg);
    }

    /**
     * the symbol that is shown behind a number instead of naming this phrase with the other
     * phrases of the number, e.g. the "x" of a factor, the "mio" of million or the "€" of the
     * unit EUR, as a link to the phrase with its description as the tooltip, so that the reader
     * can look up what the symbol means
     *
     * the symbol is not coded but given by a triple e.g. "x is symbol for factor", so it is shown
     * only if the request cache knows that triple; without it the phrase is named like any other
     * phrase of the number, so that nothing is lost (see phrase_list::symbol_of)
     *
     * @return string the html code of the symbol link, empty if this phrase has no symbol
     */
    function number_symbol(user_message $msg): string
    {
        $result = '';
        if ($this->is_factor($msg) or $this->is_scaling($msg) or $this->is_measure($msg)) {
            // the link and the tooltip are those of the phrase the symbol stands for e.g. "Euro"
            $main_phr = $this->symbol_owner();
            $symbol = $main_phr->symbol_name($msg);
            if ($symbol != '') {
                $html = new html_base();
                $url = $html->url_back($main_phr->view_id(), $main_phr->id());
                $result = $html->ref($url, $symbol, $main_phr->tooltip($msg));
            }
        }
        return $result;
    }

    /**
     * a unit can be a symbol itself e.g. "EUR" for "Euro", so its symbol is the one of the phrase
     * it stands for e.g. "€"
     *
     * @return phrase the phrase whose symbol is shown for this phrase: "Euro" for "EUR", else this phrase
     */
    function symbol_owner(): phrase
    {
        return $this->stands_for() ?? $this;
    }

    /**
     * a ratio unit is a percent typed triple e.g. "share (ratio)": stored like a percent, but its
     * symbol e.g. "share" names the ratio 0..1 and not the number times 100 like the "%" of the
     * percent word, which is a word; the triple is the qualifier that makes the difference,
     * because the percent word has no code id to compare with
     *
     * @return bool true if the number with this phrase is a ratio whose symbol is shown as the unit
     */
    function is_ratio_unit(user_message $msg): bool
    {
        return $this->is_percent($msg) and $this->is_triple();
    }

    /**
     * the unit of a number in a field or a table cell, shortened by its symbol; unlike number_symbol a unit that is a
     * symbol itself e.g. "USD" is shown as it is and not by the symbol of its owner "$", like the calculator page of
     * the browser (calculator_json.js unitOf), whose seed has no symbols of the owner
     *
     * @return string the symbol of this unit e.g. "kWh/a" or "x" of factor, else the name of this phrase e.g. "USD"
     */
    function unit_text(user_message $msg): string
    {
        $result = $this->symbol_name($msg);
        if ($result == '') {
            $result = $this->name();
        }
        return $result;
    }

    /**
     * the name of the symbol that stands for this phrase, e.g. "%" for percent or "x" for the
     * factor, taken from the request cache, which knows the symbol only if the page has loaded
     * the triple that defines it (see phrase_list::symbol_of); a quotient or a product without
     * an own symbol shows the symbols of its parts e.g. "kWh/kWp·a" for {{kWh per kWp} per year}
     *
     * the symbol is nowhere coded, so an empty result is a normal state and never an error: the
     * caller then shows the number without the symbol and names the phrase like any other
     *
     * @param user_message $msg to report a problem of the symbol lookup
     * @return string the symbol name, empty if the cache knows no symbol of this phrase and it is no quotient or product
     */
    function symbol_name(user_message $msg): string
    {
        $result = $this->own_symbol_name($msg);
        if ($result == '') {
            $result = $this->derived_symbol_name($msg);
        }
        return $result;
    }

    /**
     * @param user_message $msg to report a problem of the symbol lookup
     * @return string the symbol of this phrase that the request cache knows e.g. "kWh", empty if it knows none
     */
    private function own_symbol_name(user_message $msg): string
    {
        global $ui_sys;

        $symbol = null;
        // the page cache decides which meaning an ambiguous symbol has on this page
        $page_lst = $ui_sys?->phr_lst;
        foreach ($this->caches() as $cache) {
            if ($symbol == null) {
                $symbol = $cache->symbol_of($this, $msg, $page_lst);
            }
        }
        return $symbol?->name() ?? '';
    }

    /**
     * a unit like kWh/kWp·a is no word but built from the symbols of the parts of its triple, each falling back to
     * its name, so that nothing is lost; a quotient whose from is a quotient joins the second divisor with "·",
     * because a unit symbol has one slash only, and every other derived part is set in brackets
     *
     * @param user_message $msg to report a problem of the symbol lookup
     * @return string the symbols of the parts joined by "/" or "⋅", empty if this phrase is no quotient or product
     */
    private function derived_symbol_name(user_message $msg): string
    {
        $result = '';
        $op = $this->unit_operator();
        $from = $this->get_from();
        $to = $this->get_to();
        if ($op == chars::DIV and $from->derived_operator($msg) == chars::DIV) {
            $result = $from->unit_text($msg) . chars::UNIT_DIVISOR_JOIN . $to->unit_part_text($msg);
        } elseif ($op != '') {
            $result = $from->unit_part_text($msg) . $op . $to->unit_part_text($msg);
        }
        return $result;
    }

    /**
     * @return string the operator of a unit symbol by the verb of this triple: "/" for per, "⋅" for times, empty for
     *                another verb, a word or a triple without both parts
     */
    private function unit_operator(): string
    {
        $result = '';
        if ($this->get_from() != null and $this->get_to() != null) {
            $result = match ($this->get_verb()?->get_code_id()) {
                verbs::PER => chars::DIV,
                verbs::TIMES => chars::UNIT_TIMES,
                default => '',
            };
        }
        return $result;
    }

    /**
     * @param user_message $msg to report a problem of the symbol lookup
     * @return string the operator of the symbol that is derived for this phrase, empty if it has an own symbol
     */
    private function derived_operator(user_message $msg): string
    {
        $result = '';
        if ($this->own_symbol_name($msg) == '') {
            $result = $this->unit_operator();
        }
        return $result;
    }

    /**
     * @param user_message $msg to report a problem of the symbol lookup
     * @return string the unit text of this phrase as a part of a quotient or a product, in brackets if it is derived
     *                itself e.g. "CHF/(kW⋅h)", so that the symbol reads as the triple means it
     */
    private function unit_part_text(user_message $msg): string
    {
        $result = $this->unit_text($msg);
        if ($this->derived_operator($msg) != '') {
            $result = chars::BRACKET_OPEN . $result . chars::BRACKET_CLOSE;
        }
        return $result;
    }

    /**
     * @return phrase|null the phrase this phrase is a symbol for e.g. "Euro" for "EUR", null if
     *                     the request cache knows no such triple (see phrase_list::stands_for)
     */
    function stands_for(): ?phrase
    {
        $result = null;
        foreach ($this->caches() as $cache) {
            if ($result == null) {
                $result = $cache->stands_for($this);
            }
        }
        return $result;
    }

    /**
     * @return string the tooltip of this phrase as the request cache knows it (see
     *                phrase_list::tooltip), or the own description if the cache has none
     */
    function tooltip(user_message $msg): string
    {
        $result = '';
        foreach ($this->caches() as $cache) {
            if ($result == '') {
                $result = $cache->tooltip($this, $msg);
            }
        }
        if ($result == '') {
            $result = $this->get_description() ?? '';
        }
        return $result;
    }

    /**
     * the symbol triples are part of the initial cache load, so they are known on every page;
     * the phrases of the page are asked as well, because a page can carry a symbol triple that
     * the preload does not have e.g. a triple of a verb that is not preloaded
     *
     * @return array the request caches that can know the symbol and the description of a phrase
     */
    private function caches(): array
    {
        global $ui_sys;

        $result = [];
        foreach ([$ui_sys?->typ_lst_cache?->phr_sys, $ui_sys?->phr_lst] as $cache) {
            if ($cache != null) {
                $result[] = $cache;
            }
        }
        return $result;
    }

    function is_measure(user_message $msg): bool
    {
        return $this->obj()->is_measure($msg);
    }

    /**
     * @return bool true if the wrapped word or triple is a scaling phrase e.g. "billion"
     */
    function is_scaling(user_message $msg): bool
    {
        return $this->obj()->is_scaling($msg);
    }

    /**
     * @param user_message $msg to report a missing phrase type list
     * @return bool true if a number is shown with this phrase as its unit e.g. "kWh", "percent" or "million",
     *              but not with the hidden scaling word "one", which is needed only for the calculation
     */
    function is_shown_unit(user_message $msg): bool
    {
        $is_unit = ($this->is_measure($msg) or $this->is_percent($msg));
        $is_shown_scaling = ($this->is_scaling($msg) and !$this->obj()->is_hidden($msg));
        $result = ($is_unit or $is_shown_scaling);
        return $result;
    }

    /**
     * @return bool true if the wrapped word or triple has the type "time" e.g. "2022 (year)"
     */
    function is_time(user_message $msg): bool
    {
        return $this->obj()->is_time($msg);
    }

    /**
     * @return bool true if the phrase says how a number has been found e.g. "assumed" or "modelled"
     */
    function is_quality(user_message $msg): bool
    {
        return $this->obj()->is_quality($msg);
    }

    function is_info(user_message $msg): bool
    {
        return $this->obj()->is_info($msg);
    }

    /**
     * @return float the system calculated impact of the wrapped word or triple;
     *               used to sort a phrase list so that the most relevant phrase is shown first
     */
    function impact(): float
    {
        return $this->obj()->impact();
    }


    /*
     * related
     */

    /**
     * get the parent phrases of the given phrase (foaf_direction::UP)
     * if a phrase list is given get only the parent phrases within the list (no api call)
     * if no phrase list is given get the phrases from the api
     * e.g. for Zurich the list is city and canton based on a phrase list with city, canton and country
     * but  for Zurich the list is city, canton and company based on a phrase list with company, city, canton and country
     * @param phrase_list|null $phr_lst optional pre-loaded list to filter against, avoiding an api call
     * @param int $levels the number of parent levels
     * @return phrase_list capped by the user-specific frontend config limit
     */
    function parents(user_message $msg, ?phrase_list $phr_lst = null, int $levels = 1): phrase_list
    {
        return $this->related($msg, $phr_lst, foaf_direction::UP);
    }

    /**
     * get all child phrases related to the given phrase (foaf_direction::DOWN)
     * behaves like parents() but in the opposite direction
     * e.g. for city at least Zurich, Bern and Geneva are returned
     *
     * @param phrase_list|null $phr_lst optional pre-loaded list to filter against, avoiding an api call
     * @param int $levels the number of child levels
     * @return phrase_list capped by the user-specific frontend config limit
     */
    function children(user_message $msg, ?phrase_list $phr_lst = null, int $levels = 1): phrase_list
    {
        return $this->related($msg, $phr_lst, foaf_direction::DOWN);
    }

    /**
     * get the similar objects of this phrase i.e. the other phrases that share a parent with this word
     * via the 'is a' verb e.g. for 'Swiss franc' (which is a 'currency') the similar phrases are the
     * other children of 'currency' such as 'Euro' and 'US Dollar' (this phrase itself is excluded)
     *
     * @param phrase_list|null $phr_lst optional pre-loaded list to filter against, avoiding an api call
     * @return phrase_list the sibling phrases without this phrase, capped by the user-specific frontend config limit
     */
    function similar(user_message $msg, ?phrase_list $phr_lst = null): phrase_list
    {
        if ($phr_lst === null) {
            $phr_lst = new phrase_list();
            $phr_lst->load_related($this, foaf_direction::UP, $msg);
        }
        $result = new phrase_list();
        // for each "this is a <parent>" relation collect the other phrases that are also "a <parent>"
        // e.g. for "Swiss franc is a currency" collect all currencies: Swiss franc, Euro and US Dollar
        foreach ($phr_lst->children($this, $msg)->lst() as $is_a_trp) {
            $vrb = $is_a_trp->get_verb();
            if ($vrb?->get_code_id() == verbs::IS and $is_a_trp->get_to() != null) {
                foreach ($phr_lst->parents($is_a_trp->get_to(), $msg, $vrb)->lst() as $sibling) {
                    $result->add_phrase($sibling);
                }
            }
        }
        // remove this phrase itself so that only the similar phrases remain
        $self = new phrase_list();
        $self->add_phrase($this);
        return $result->remove($self);
    }

    /**
     * get the related phrases of a phrase in the given direction (parents for UP, children for DOWN)
     * if a phrase list is given filter the related phrases within it (no api call)
     * otherwise load them from the api, and cap the result by the user-specific frontend config limit
     *
     * @param phrase_list|null $phr_lst optional pre-loaded list to filter against, avoiding an api call
     * @param foaf_direction $direction foaf_direction::UP for parents, foaf_direction::DOWN for children
     * @return phrase_list capped by the user-specific frontend config limit
     */
    private function related(user_message $msg, ?phrase_list $phr_lst, foaf_direction $direction): phrase_list
    {
        if ($phr_lst !== null) {
            if ($direction == foaf_direction::UP) {
                $lst = $phr_lst->parents($this, $msg);
            } else {
                $lst = $phr_lst->children($this, $msg);
            }
        } else {
            $lst = new phrase_list();
            $lst->load_related($this, $direction, $msg);
        }
        // limit the number of related phrases shown to keep the page-title category subtitle readable
        global $ui_sys;
        if ($ui_sys?->cfg !== null) {
            $limit = $ui_sys->cfg->get_by(
                [words::RELATED, words::LIMIT, words::LISTS, words::FRONTEND, words::USER],
                $msg, def::FALLBACK_PHRASES_RELATED
            );
        } else {
            $limit = def::FALLBACK_PHRASES_RELATED;
        }
        if ($lst->count() > $limit) {
            $lst->set_lst(array_slice($lst->lst(), 0, $limit));
        }
        return $lst;
    }


    /*
     * base
     */

    /**
     * @returns string the html code to display with mouse over that shows the description
     */
    function name_tip(): string
    {
        return $this->obj()->name_tip();
    }

    /**
     * @returns string the html code to display the phrase with reference links
     */
    function name_link(): string
    {
        if ($this->own_view_id() > 0) {
            $html = new html_base();
            return $this->name_link_to($html->url_back($this->own_view_id(), $this->id()));
        } else {
            return $this->obj()->name_link();
        }
    }

    /**
     * the name of the phrase as a link to a page that the caller has selected, e.g. the calculator
     * of a table row or the list behind the "..." of a table cell
     *
     * @param string $url the url of the page that the name should open
     * @returns string the html code of the phrase name with its description as the tooltip
     */
    function name_link_to(string $url): string
    {
        $html = new html_base();
        return $html->ref($url, $this->name(), $this->get_description());
    }

    /**
     * the name without its qualifier in brackets as the link body, e.g. "Billion" for the scaling
     * "Billion (Skalierung)" in a column header, where the number already says which meaning is used;
     * the tooltip names the full name, so the qualifier can still be read
     *
     * @returns string the html code of the name without the qualifier, the one of name_link for a name without one
     */
    function name_link_short(): string
    {
        $result = $this->name_link();
        $short = $this->name_without_qualifier();
        if ($short != $this->name()) {
            $html = new html_base();
            $url = $html->url_back($this->view_id(), $this->id());
            $tip = $this->name();
            if (($this->get_description() ?? '') != '') {
                $tip .= self::TIP_SEP . $this->get_description();
            }
            $result = $html->ref($url, $short, $tip);
        }
        return $result;
    }

    /**
     * @return string the name without the qualifier in brackets at its end e.g. "Billion" for "Billion (Skalierung)"
     */
    function name_without_qualifier(): string
    {
        return preg_replace(self::QUALIFIER_PATTERN, '', $this->name());
    }

    /**
     * @param string $lan the code of the user interface language e.g. "en"
     * @returns string the html code to display the plural of the phrase with reference links
     */
    function name_link_plural(string $lan = languages::DEFAULT): string
    {
        return $this->obj()->name_link_plural($lan);
    }

    /**
     * like name_link, but with the tooltip given by the caller, e.g. taken from the frontend
     * cache, so that a symbol like "mio" can show the description of "million"
     *
     * @param string $tip the tooltip text; if empty the description of the phrase is used
     * @returns string the html code of the phrase link with the given tooltip
     */
    function name_link_with_tip(string $tip): string
    {
        $result = $this->name_link();
        if ($tip != '' and ($this->get_description() ?? '') == '') {
            $html = new html_base();
            $url = $html->url_back($this->view_id(), $this->id());
            $result = $html->ref($url, $this->name(), $tip);
        }
        return $result;
    }

    /**
     * @param array $url_arr the url parameters of the calling page for the back link
     * @return string the url of the page of this phrase, the page that name_link links to
     */
    function phrase_page_url(array $url_arr = []): string
    {
        $html = new html_base();
        // the page of a word or a triple is called with the id of the word or the triple
        return $html->url_back($this->view_id(), $this->obj_id(), $url_arr);
    }

    /**
     * the default view of the phrase e.g. the calculator of example PV installation, which a link
     * calls with the phrase id, negative for a triple (see frontend::dbo_for_url); only a phrase
     * view takes a phrase id, so any other default view is not used; instead of the simple calculator
     * the full page is used if the config of the user asks for it (config::links_simple_calculator)
     *
     * @return int the database id of the default phrase view of the phrase or 0 if it has none
     */
    function own_view_id(): int
    {
        global $ui_sys;
        $msk_id = $this->obj()?->view_id() ?? 0;
        $code_id = url_var::view_code_id($msk_id);
        if ($code_id === views::SIMPLE_CALCULATOR and $ui_sys?->cfg?->links_simple_calculator() === false) {
            $msk_id = url_var::view_id(views::CALCULATOR);
        }
        return in_array($code_id, views::PHRASE_MASKS_CODE_IDS, true) ? $msk_id : 0;
    }

    /**
     * @return bool true if this phrase is a triple by which a phrase with a calculator view refines
     *              another phrase, e.g. "global climate change cost 2026" refines "potential loss",
     *              so that the calculator explains the numbers of that phrase (phrase_list::calculator_url)
     */
    function is_calculator_refinement(): bool
    {
        $refines = ($this->get_verb()?->get_code_id() == verbs::REFINES);
        $refines_phrase = ($refines and $this->get_to() != null);
        $from_view_id = $refines_phrase ? ($this->get_from()?->own_view_id() ?? 0) : 0;
        return in_array(url_var::view_code_id($from_view_id), views::CALCULATOR_VIEWS, true);
    }

    /**
     * @return int|string the view that name_link uses for this phrase class as html_base::view_for_url names it, also the
     *                    back target of a page that the phrase opens
     */
    function view_id(): int|string
    {
        return html_base::view_for_url($this->is_triple() ? views::TRIPLE : views::WORD);
    }

    /**
     * @return int|string the edit view of the word or the triple as html_base::view_for_url names it e.g. to change the description
     */
    function edit_view_id(): int|string
    {
        return html_base::view_for_url($this->is_triple() ? views::TRIPLE_EDIT : views::WORD_EDIT);
    }

    /**
     * simply to display a single word in a table cell
     */
    function dsp_tbl_cell(int $intent): string
    {
        $result = '';
        if ($this->is_word()) {
            $wrd = $this->obj();
            // the cell is rendered without a calling page, so its link carries no back part
            $result .= $wrd->td([], '', $intent);
        }
        return $result;
    }


    /*
     * select
     */

    /**
     * get the phrases that are related to this phrase be the verbs "is" of "can be"
     * if a phrase list id given only this cache is used for the selection
     * @param phrase_list|null $phr_lst_cac
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return phrase_list
     */
    function is_or_can_be(user_message $msg, ?phrase_list $phr_lst_cac = null, ?type_lists $typ_lst = null): phrase_list
    {
        global $ui_sys;
        // fall back to the frontend request cache if the caller has no type list
        if ($typ_lst == null) {
            log_err('type list cache missing, falling back to the request cache');
            $typ_lst = $ui_sys->typ_lst_cache;
        }
        $result = new phrase_list();
        if ($phr_lst_cac != null) {
            $result->merge($phr_lst_cac->parents($this, $msg, $typ_lst->vrb->get_by_code_id(verbs::IS)), $msg);
            $result->merge($phr_lst_cac->parents($this, $msg, $typ_lst->vrb->get_by_code_id(verbs::CAN_BE)), $msg);
        }
        return $result;
    }


    /*
     * to review
     */

    function dsp_graph(foaf_direction $direction, user_message $msg, ?verb_list $link_types = null, array $url_arr = []): string
    {
        $phr_lst = new phrase_list();
        if ($phr_lst->load_related($this, $direction, $msg, $link_types)) {
            return $phr_lst->dsp_graph($this, $msg, $url_arr);
        } else {
            return '';
        }
    }

    /**
     * @return word the most relevant
     */
    function main_word(user_message $msg): word
    {
        if ($this->is_word()) {
            return $this->obj()->word();
        } else {
            return $this->obj()->main_word($msg);
        }
    }

    /**
     * similar to dsp_link
     *
     * @param $style
     * @return string
     */
    function dsp_link_style($style): string
    {
        $html = new html_base();
        return $html->ref(api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::PHRASE . '&'
            . url_var::ID . '=' . $this->id(), $this->name(), $this->get_description() ?? '', $style);
    }

    /**
     * return the html code to display a word
     */
    function display(): string
    {
        return (new html_base())->ref_view(views::PHRASE, $this->id(), $this->name());
    }

    /**
     * simply to display a single word or triple link
     */
    function display_linked(): string
    {
        $html = new html_base();
        return $html->ref(api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::PHRASE . '&'
            . url_var::ID . '=' . $this->id(), $this->name(), $this->get_description() ?? '');
    }

    function name_linked(): string
    {
        $html = new html_base();
        return $html->ref(api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::PHRASE . '&'
            . url_var::ID . '=' . $this->id(), $this->name(), $this->get_description() ?? '');
    }

    /**
     * html code for a button to add a new phrase similar to this phrase
     **/
    function btn_add(user_message $msg, array $url_arr = [], string $base_url = ''): string
    {
        $wrd = $this->main_word($msg);
        return $wrd->btn_add($url_arr, $base_url);
    }

    /**
     * add or select a word of triple and create an "is a" triple linked to this phrase
     * html code for a button to add a new phrase similar to this phrase
     * @return string the html to add the word or triple
     **/
    function button_add_triple(array $url_arr = [], string $base_url = ''): string
    {
        $wrd = new word();
        return $wrd->btn_add($url_arr, $base_url);
    }

    /**
     * to enable the recursive function in work_link
     * TODO Prio 2 add a list of triple already split to detect endless loops
     */
    function wrd_lst(user_message $msg): word_list
    {
        $wrd_lst = new word_list();
        if (!$this->is_word()) {
            $trp = $this->obj();
            $sub_wrd_lst = $trp->wrd_lst($msg);
            foreach ($sub_wrd_lst->lst() as $wrd) {
                $wrd_lst->add($wrd, $msg);
            }
        } else {
            $wrd = $this->obj();
            $wrd_lst->add($wrd, $msg);
        }
        return $wrd_lst;
    }

    function dsp_tbl(int $intent = 0): string
    {
        $result = '';
        if ($this != null) {
            if ($this->obj != null) {
                // the cell is rendered without a calling page, so its link carries no back part
                $dsp_obj = $this->obj();
                if ($this->is_word()) {
                    $result = $dsp_obj->td([], '', $intent);
                } else {
                    // a triple is shown as a complete table row, which uses no intent
                    $result = $dsp_obj->tr();
                }
            }
        }
        log_debug('for ' . $this->dsp_id());
        return $result;
    }


    /*
     * wikipedia
     */

    /**
     * the page that offers the description or the wikidata id that the backend takes from the
     * wikipedia page of this phrase, so that the user confirms them like an own change
     *
     * @param array $url_array the url of the refresh icon with the edit view and the id of this phrase
     * @param user_message $msg with the requesting user and to tell why nothing can be taken from wikipedia
     * @return array the url of the reference add page or of the confirm page, or of the edit view if wikipedia cannot be read
     */
    function wikipedia_confirm_url(array $url_array, user_message $msg): array
    {
        $id = $this->obj_id();
        $usr_id = $msg->usr?->id() ?? 0;
        $old = $this->new_obj();
        $new = $this->new_obj();
        $refresh = [url_var::REFRESH => url_var::REFRESH_WIKIPEDIA, url_var::INCL_RELATED => url_var::TRUE];
        $edit_url = $url_array;
        unset($edit_url[url_var::REFRESH]);
        // if wikipedia cannot be read, the user stays on the page of the phrase with the message why
        $result = $this->url_of_page($edit_url);
        // the phrase as stored is the from side of the confirm page and the wikipedia answer the to side
        if ($old->load_by_id_with_related($id, $msg, $usr_id)
            and $new->load_by_id($id, $msg, $refresh, $usr_id)) {
            $result = $this->confirm_url_of_refresh($edit_url, $old, $new, $msg);
        }
        return $result;
    }

    /**
     * @param array $url_array the url of the refresh e.g. with the edit view of this phrase
     * @return array the url of the default page of this phrase, where the refresh icon has been pressed
     */
    private function url_of_page(array $url_array): array
    {
        $result = $url_array;
        $result[url_var::MASK] = $this->view_id();
        $result[url_var::ID] = $this->obj_id();
        return $result;
    }

    // the row of the wikidata reference on the confirm page of a wikipedia refresh (see url_var::REF_ROW)
    const int REFRESH_WIKIDATA_ROW = 1;

    /**
     * one confirm page for all that the wikipedia refresh takes over: the description and, as a
     * reference row, the add of the missing or the change of the different wikidata reference;
     * if neither wikipedia nor the phrase names a wikidata item, the user stays on the page of the
     * phrase and is told that no wikidata link has been found, and if the description and the
     * wikidata id are already those of wikipedia, the user stays there and is told so
     *
     * @param array $url_array the url of the edit view of this phrase without the refresh
     * @param word|triple $old the phrase as stored
     * @param word|triple $new the phrase with the description and the references taken from wikipedia
     * @param user_message $msg to report a problem of the url mapping, that wikipedia names no wikidata item or that nothing is to update
     * @return array the url of the confirm page with the description and the reference rows, or of the page of the phrase
     */
    function confirm_url_of_refresh(array $url_array, word|triple $old, word|triple $new, user_message $msg): array
    {
        $new_key = $this->wikidata_id($new);
        if ($new_key == '') {
            $msg->add_finding_with_vars(msg_id::WIKIPEDIA_NO_WIKIDATA, [msg_id::VAR_NAME => $old->name()]);
            $result = $this->url_of_page($url_array);
        } elseif ($this->is_in_line_with_wikipedia($old, $new)) {
            $this->add_in_line_message($old, $new, $msg);
            $result = $this->url_of_page($url_array);
        } else {
            $result = $this->description_url_of_refresh($url_array, $old, $new, $msg);
            $wd_ref = $old->ref_lst?->get_by_type_code_id(ref_types::WIKIDATA);
            $old_key = $wd_ref?->external_key() ?? '';
            // the wikidata item of the phrase needs no reference change
            if ($new_key != $old_key) {
                $row_url = $this->wikidata_row_url($wd_ref, $new_key);
                $result = array_replace($result, $row_url);
            }
        }
        return $result;
    }

    /**
     * @param word|triple $old the phrase as stored
     * @param word|triple $new the phrase with the description and the references taken from wikipedia
     * @return bool true if the stored description and wikidata id are those of wikipedia, so that nothing is to confirm
     */
    private function is_in_line_with_wikipedia(word|triple $old, word|triple $new): bool
    {
        // === because == would compare two numeric texts as numbers
        $same_description = ($old->get_description() === $new->get_description());
        $same_wikidata_id = ($this->wikidata_id($old) === $this->wikidata_id($new));
        return ($same_description and $same_wikidata_id);
    }

    /**
     * @param word|triple $old the phrase as stored to name it in the message
     * @param word|triple $new the phrase as the backend answers the refresh with the time of the wikipedia page
     * @param user_message $msg to tell the user that nothing is to update, which is an info and no warning
     * @return void
     */
    private function add_in_line_message(word|triple $old, word|triple $new, user_message $msg): void
    {
        $wiki_ref = $new->ref_lst?->get_by_type_code_id(ref_types::WIKIPEDIA);
        $time = $wiki_ref?->page_time_text($msg) ?? '';
        if ($time == '') {
            $msg->add(msg_id::WIKIPEDIA_IN_LINE_NO_TIME, [msg_id::VAR_NAME => $old->name()], true);
        } else {
            $vars = [msg_id::VAR_NAME => $old->name(), msg_id::VAR_TIME => $time];
            $msg->add(msg_id::WIKIPEDIA_IN_LINE, $vars, true);
        }
    }

    /**
     * @param ref|null $wd_ref the stored wikidata reference of this phrase, null if it has none
     * @param string $new_key the wikidata id of the wikipedia page e.g. "Q71"
     * @return array the url vars of the reference row that adds or changes the wikidata reference
     */
    private function wikidata_row_url(?ref $wd_ref, string $new_key): array
    {
        $fields = [
            url_var::ACTION => url_var::CRUD_CREATE,
            url_var::REF_TYPE => $this->wikidata_type_id(),
            url_var::EXTERNAL_KEY => $new_key,
        ];
        $pre_fields = [];
        if ($wd_ref != null) {
            $fields[url_var::ACTION] = url_var::CRUD_UPDATE;
            $fields[url_var::REF] = $wd_ref->id();
            $pre_fields = [
                url_var::REF_TYPE => $wd_ref->predicate_id(),
                url_var::EXTERNAL_KEY => $wd_ref->external_key(),
            ];
        }
        $row = self::REFRESH_WIKIDATA_ROW;
        return url_var::ref_row_url_array([$row => $fields], [$row => $pre_fields]);
    }

    /**
     * @param array $url_array the url of the edit view of this phrase without the refresh
     * @param word|triple $old the phrase as stored
     * @param word|triple $new the phrase with the description taken from wikipedia
     * @param user_message $msg to report a problem of the url mapping of the stored phrase
     * @return array the url of the confirm page with the changed description
     */
    private function description_url_of_refresh(array $url_array, word|triple $old, word|triple $new, user_message $msg): array
    {
        // the confirm writes the complete phrase like an edit form, e.g. a triple with its from,
        // verb and to, and the '8' values of the stored phrase limit the write to the description;
        // the stored name is carried unchanged, because without it the update would remove the given
        // name of a triple (see docs/llm/pending_prio_2.md "wikipedia refresh leftovers")
        $old_url = $old->to_url_array($msg);
        $back_url = $this->url_back_to_phrase($url_array);
        // array_merge would renumber the keys with only digits e.g. the old value of excluded
        $result = array_replace($back_url, $old_url, html_base::pre_url_array($old_url));
        // like the confirm view of a form submit (see frontend::url_to_action)
        $result[url_var::ORIGIN_MASK] = $url_array[url_var::MASK] ?? $this->edit_view_id();
        $result[url_var::MASK] = html_base::view_for_url(views::CONFIRM_EDIT);
        $result[url_var::STEP] = url_var::STEP_CONFIRMED;
        $result[url_var::DESCRIPTION] = $new->get_description();
        return $result;
    }

    /**
     * @param array $url_array the url of the edit view of this phrase
     * @return array the url with the page of this phrase as back target, so that cancel and the write return to it
     */
    private function url_back_to_phrase(array $url_array): array
    {
        $result = $url_array;
        if (!array_key_exists(url_var::BACK . url_var::MASK, $result)) {
            $result[url_var::BACK . url_var::MASK] = $this->view_id();
            $result[url_var::BACK . url_var::ID] = $this->obj_id();
        }
        return $result;
    }

    /**
     * write the reference rows that the user has confirmed together with the change of this phrase
     * (see url_var::REF_ROW): add, change or delete each reference in the row order
     *
     * @param array $url_array the confirmed url with the '6'-prefixed reference rows
     * @param user_message $msg with the requesting user to report the result of each reference write
     * @return array the url with only the rows that could not be written, so that the confirm page can show them again
     */
    function save_ref_rows(array $url_array, user_message $msg): array
    {
        $result = $url_array;
        foreach (url_var::ref_rows($url_array) as $row => $fields) {
            $row_msg = $msg->clone_reset(); // the result of this row only, merged into $msg right away
            $this->save_ref_row($fields, $row_msg);
            $msg->merge($row_msg);
            if ($row_msg->is_ok()) {
                $result = url_var::without_ref_row($result, $row);
            }
        }
        return $result;
    }

    /**
     * add the triples that the user has confirmed together with this new word (see url_var::TRIPLE_ROW)
     * e.g. "Hamburg" "is a" "city"; a to phrase that the pod does not have yet is added as a new word
     *
     * @param array $url_array the confirmed url with the '5'-prefixed triple rows
     * @param user_message $msg with the requesting user to report the result of each triple add
     * @return array the url with only the rows that could not be written, so that the confirm page can show them again
     */
    function save_triple_rows(array $url_array, user_message $msg): array
    {
        $result = $url_array;
        foreach (url_var::triple_rows($url_array) as $row => $fields) {
            $row_msg = $msg->clone_reset(); // the result of this row only, merged into $msg right away
            $this->add_triple_of_row($fields, $row_msg);
            $msg->merge($row_msg);
            if ($row_msg->is_ok()) {
                $result = url_var::without_ref_row($result, $row, url_var::TRIPLE_ROW);
            }
        }
        return $result;
    }

    /**
     * @param array $fields the url vars of a triple row e.g. ['a' => 'a', 'b' => 2, 'pt' => 'city']
     * @param user_message $msg with the requesting user to report the result of the add
     * @return void
     */
    private function add_triple_of_row(array $fields, user_message $msg): void
    {
        $to = $this->phrase_of_row((string)($fields[url_var::PHRASE_TO] ?? ''), $msg);
        if ($to != null) {
            $trp = new triple();
            $trp->set_from($this);
            $trp->set_verb_by_id((int)($fields[url_var::VERB] ?? 0));
            $trp->set_to($to);
            $msg->merge($trp->add_via_api($msg));
        }
    }

    /**
     * @param string $name the name of the to phrase of a triple row e.g. "city"
     * @param user_message $msg with the requesting user to report a failed add of the new word
     * @return phrase|null the phrase with this name, added as a new word if the pod has none, null if the add failed
     */
    private function phrase_of_row(string $name, user_message $msg): ?phrase
    {
        $result = new phrase();
        $find_msg = $msg->clone_reset(); // an unknown name is no error here, because the word is added then
        if (!$result->load_by_name($name, $find_msg)) {
            $wrd = new word();
            $wrd->set_name($name);
            $add_msg = $wrd->add_via_api($msg);
            $msg->merge($add_msg);
            $result = null;
            if ($add_msg->is_ok()) {
                $result = $wrd->phrase();
            }
        }
        return $result;
    }

    /**
     * @param array $fields the url vars of one reference row e.g. ['a' => 'u', 'l' => 279, 'ek' => 'Q71']
     * @param user_message $msg with the requesting user to report the result of the write
     * @return void
     */
    private function save_ref_row(array $fields, user_message $msg): void
    {
        $action = $fields[url_var::ACTION] ?? '';
        if ($action == url_var::CRUD_CREATE) {
            $this->add_ref_of_row($fields, $msg);
        } else {
            $ref = $this->stored_ref_of_row($fields, $msg);
            if ($ref != null and $action == url_var::CRUD_UPDATE) {
                // the stored reference keeps all fields that the row does not change
                $ref_url = array_merge($ref->to_url_array($msg), $this->ref_url_of_row($fields));
                $ref->url_mapper($ref_url, $msg);
                $msg->merge($ref->update($msg));
            } elseif ($ref != null and $action == url_var::CRUD_DELETE) {
                $msg->merge($ref->del($msg));
            }
        }
    }

    /**
     * add the reference of a create row, but never a second reference of the same type to this phrase,
     * because the backend would then change the stored reference of that type instead of adding one
     * (see the backend ref::get_similar), which the confirm page has not shown to the user
     *
     * @param array $fields the url vars of a create row e.g. ['a' => 'a', 'lt' => 2, 'ek' => 'Q71']
     * @param user_message $msg with the requesting user to report the result of the add
     * @return void
     */
    private function add_ref_of_row(array $fields, user_message $msg): void
    {
        global $ui_sys;
        $type_id = (int)($fields[url_var::REF_TYPE] ?? 0);
        // loaded for each create row, so that an earlier row of the same confirm is included
        $cur = $this->new_obj();
        $cur->load_by_id_with_related($this->obj_id(), $msg, $msg->usr?->id() ?? 0);
        if ($cur->ref_lst?->get_by_type_id($type_id) != null) {
            $msg->add(msg_id::REF_ROW_TYPE_USED, [
                msg_id::VAR_NAME => $this->name(),
                msg_id::VAR_TYPE => $ui_sys->typ_lst_cache->ref_typ->name($type_id),
            ]);
        } else {
            $ref = new ref();
            $ref->url_mapper($this->ref_url_of_row($fields), $msg);
            $msg->merge($ref->add_via_api($msg));
        }
    }

    /**
     * @param array $fields the url vars of one reference row
     * @return array the url vars of the reference of the row for its url_mapper, always of this phrase
     */
    private function ref_url_of_row(array $fields): array
    {
        $result = $fields;
        unset($result[url_var::REF]);
        $result[url_var::PHRASE] = $this->id();
        if (array_key_exists(url_var::REF, $fields)) {
            $result[url_var::ID] = $fields[url_var::REF];
        }
        return $result;
    }

    /**
     * @param array $fields the url vars of a row that changes or deletes a reference
     * @param user_message $msg to tell the user that the reference does not belong to this phrase
     * @return ref|null the stored reference of the row, null if it is not a reference of this phrase
     */
    private function stored_ref_of_row(array $fields, user_message $msg): ?ref
    {
        $id = (int)($fields[url_var::REF] ?? 0);
        $ref = new ref();
        $loaded = ($id > 0 and $ref->load_by_id($id, $msg, [], $msg->usr?->id() ?? 0));
        $result = null;
        // a typed url must never change the reference of another phrase
        if ($loaded and $ref->phrase()->id() == $this->id()) {
            $result = $ref;
        } else {
            $msg->add(msg_id::REF_ROW_OF_OTHER_PHRASE, [
                msg_id::VAR_ID => $id,
                msg_id::VAR_NAME => $this->name(),
            ]);
        }
        return $result;
    }

    /**
     * @return word|triple an empty object of the class of this phrase e.g. to load it again
     */
    private function new_obj(): word|triple
    {
        $result = new word();
        if ($this->is_triple()) {
            $result = new triple();
        }
        return $result;
    }

    /**
     * @param word|triple $phr_obj a loaded phrase with its references
     * @return string the external key of the wikidata reference e.g. "Q72", empty if the phrase has none
     */
    private function wikidata_id(word|triple $phr_obj): string
    {
        $wd_ref = $phr_obj->ref_lst?->get_by_type_code_id(ref_types::WIKIDATA);
        return $wd_ref?->external_key() ?? '';
    }

    /**
     * @return int the database id of the wikidata reference type
     */
    private function wikidata_type_id(): int
    {
        global $ui_sys;
        return $ui_sys->typ_lst_cache->ref_typ->id(ref_types::WIKIDATA);
    }
}
