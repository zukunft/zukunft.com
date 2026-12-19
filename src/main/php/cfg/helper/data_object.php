<?php

/*

    model/helper/data_object.php - a header object for all data objects e.g. phrase_list, values, formulas
    --------------------------

    the views are only added here for selection boxes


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

namespace Zukunft\ZukunftCom\main\php\cfg\helper;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

// more specific includes are switched off to avoid circular includes
//include_once paths::MODEL_COMPONENT . 'component.php';
//include_once paths::MODEL_COMPONENT . 'component_list.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::SHARED_CALC . 'arithmetic.php';
include_once paths::SHARED_CALC . 'phrase_kinds.php';
include_once paths::SHARED_CALC . 'prior_operand.php';
//include_once paths::DB . 'sql_db.php';
//include_once paths::MODEL_FORMULA . 'formula.php';
//include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_FORMULA . 'formula_link_list.php';
//include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_GROUP . 'group_list.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_RESULT . 'result_list.php';
//include_once paths::MODEL_USER . 'user.php';
//include_once paths::MODEL_USER . 'user_message.php';
// loaded via user.php like the user, because it loads sql_db
//include_once paths::MODEL_HELPER . 'db_cache.php';
//include_once paths::MODEL_REF . 'ref.php';
//include_once paths::MODEL_REF . 'ref_list.php';
//include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_REF . 'source_list.php';
//include_once paths::MODEL_PHRASE . 'phrase.php';
//include_once paths::MODEL_PHRASE . 'phrase_list.php';
//include_once paths::MODEL_PHRASE . 'term.php';
//include_once paths::MODEL_PHRASE . 'term_list.php';
//include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
//include_once paths::MODEL_SANDBOX . 'sandbox_list_named.php';
//include_once paths::MODEL_SANDBOX . 'sandbox_value.php';
//include_once paths::MODEL_SYSTEM . 'ip_range.php';
//include_once paths::MODEL_SYSTEM . 'ip_range_list.php';
//include_once paths::MODEL_USER . 'user_list.php';
//include_once paths::MODEL_VALUE . 'value.php';
//include_once paths::MODEL_VALUE . 'value_base.php';
//include_once paths::MODEL_VALUE . 'value_list.php';
//include_once paths::MODEL_VIEW . 'view_list.php';
//include_once paths::MODEL_VERB . 'verb.php';
//include_once paths::MODEL_VERB . 'verb_list.php';
include_once paths::MODEL_VIEW . 'term_view_list.php';
include_once paths::MODEL_VIEW . 'view_relation_list.php';
//include_once paths::MODEL_VIEW . 'term_view.php';
//include_once paths::MODEL_VIEW . 'view.php';
//include_once paths::MODEL_VIEW . 'view_list.php';
//include_once paths::MODEL_VIEW . 'view_relation.php';
//include_once paths::MODEL_VIEW . 'view_relation_type_list.php';
//include_once paths::MODEL_VIEW . 'view_sys_list.php';
//include_once paths::MODEL_WORD . 'word.php';
//include_once paths::MODEL_WORD . 'word_list.php';
//include_once paths::MODEL_WORD . 'triple.php';
//include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::API_OBJECT . 'api_message.php';
include_once paths::SERVICE_MATH . 'calc_internal.php';
include_once paths::SHARED_CONST . 'chars.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'IdObject.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_list;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_list;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_list_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_list;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_type_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_sys_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\api\api_message;
use Zukunft\ZukunftCom\main\php\service\math\calc_internal;
use Zukunft\ZukunftCom\main\php\shared\calc\arithmetic;
use Zukunft\ZukunftCom\main\php\shared\calc\phrase_kinds;
use Zukunft\ZukunftCom\main\php\shared\calc\prior_operand;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;

class data_object
{

    /*
     *  const
     */

    // decimal places a calc-validation result is rounded to before comparing,
    // so floating-point roundoff between the import number and the recalculation does not fail the check
    const int CALC_VALIDATION_DECIMALS = 2;


    /*
     *  object vars
     */

    // the person for whom the list has been created
    private user $usr;

    // sandbox data cache lists
    private word_list $wrd_lst;
    private verb_list $vrb_lst;
    private triple_list $trp_lst;
    private phrase_list $phr_lst;
    private bool $phr_lst_dirty;
    private source_list $src_lst;
    private group_list $grp_lst;
    private ref_list $ref_lst;
    private value_list $val_lst;
    private formula_list $frm_lst;
    private formula_link_list $frm_lnk_lst;
    private result_list $res_lst;
    private result_list $res_chk_lst;
    private term_list $trm_lst;
    private bool $trm_lst_dirty;
    private view_list $msk_lst;
    private component_list $cmp_lst;
    private term_view_list $trm_msk_lst;
    private view_relation_list $mrl_lst;

    // for system configuration exchange
    private user_list $usr_lst;
    private ip_range_list $ip_lst;

    // for warning and errors while filling the data_object
    private user_message $msg;

    // all preloaded types
    public type_lists $typ_lst;

    // all preloaded views which can be user-specific
    public view_sys_list $sys_msk;

    // all preloaded phrases that the frontend needs on every page (see load_system_phrases)
    public phrase_list $sys_phr;

    // the formulas linked to the measure units of the system phrases (see load_system_formulas)
    public formula_list $sys_frm;


    /*
     * construct and map
     */

    /**
     * always set the user because always someone must have requested to create the list
     * e.g. an admin can have requested to import words for another user
     *
     * @param user $usr the user who requested the action
     */
    function __construct(user $usr)
    {
        $this->set_user($usr);
        $this->wrd_lst = new word_list($usr);
        $this->vrb_lst = new verb_list($usr);
        $this->trp_lst = new triple_list($usr);
        $this->phr_lst = new phrase_list($usr);
        $this->phr_lst_dirty = false;
        $this->grp_lst = new group_list($usr);
        $this->src_lst = new source_list($usr);
        $this->ref_lst = new ref_list($usr);
        $this->val_lst = new value_list($usr);
        $this->frm_lst = new formula_list($usr);
        $this->frm_lnk_lst = new formula_link_list($usr);
        $this->res_lst = new result_list($usr);
        $this->res_chk_lst = new result_list($usr);
        $this->trm_lst = new term_list($usr);
        $this->trm_lst_dirty = false;
        $this->msk_lst = new view_list($usr);
        $this->cmp_lst = new component_list($usr);
        $this->trm_msk_lst = new term_view_list($usr);
        $this->mrl_lst = new view_relation_list($usr);
        $this->usr_lst = new user_list($usr);
        $this->ip_lst = new ip_range_list();
        $this->msg = new user_message(); // an object field of this cache, not the message of a request
        $this->typ_lst = new type_lists();
        $this->sys_msk = new view_sys_list($usr);
        $this->sys_phr = new phrase_list($usr);
        $this->sys_frm = new formula_list($usr);
    }


    /*
     * api
     */

    /**
     * create the api json message string of this data object that can be sent to the frontend
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @return string with the api json string that should be sent to the backend
     */
    function api_json(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): string
    {
        global $db_con;
        $api_msg = new api_message();
        $pod_name = $api_msg->api_site_name($db_con);
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $vars = $this->api_array($typ_lst, $msg);
        return $api_msg->api_json($pod_name, $this::class, $vars, $typ_lst, $usr);
    }

    /**
     * create an api json array for the backend based on this frontend object
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @return array the json message array to send the updated data to the backend
     * an array is used (instead of a string) to enable combinations of api_array($msg) calls
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = [];
        $vars[json_fields::WORDS] = $this->wrd_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::VERBS] = $this->vrb_lst->api_json_array([], $msg);
        $vars[json_fields::TRIPLES] = $this->trp_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::GROUPS] = $this->grp_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::SOURCES] = $this->src_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::REFERENCES] = $this->ref_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::VALUES] = $this->val_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::FORMULAS] = $this->frm_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::FORMULA_LINKS] = $this->frm_lnk_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::VIEWS] = $this->msk_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::COMPONENTS] = $this->cmp_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::USERS] = $this->usr_lst->api_json_array($typ_lst, $msg);
        $vars[json_fields::IP_BLACKLIST] = $this->ip_lst->api_json_array($typ_lst, $msg);
        return array_filter($vars, fn($value) => !is_null($value) && $value !== '');
    }


    /*
     * set and get
     */

    /**
     * set the user of the phrase list
     *
     * @param user $usr the person who wants to access the phrases
     * @return void
     */
    function set_user(user $usr): void
    {
        $this->usr = $usr;
    }

    /**
     * @return user the person who wants to see the phrases
     */
    function get_user(): user
    {
        return $this->usr;
    }

    /**
     * @return word_list with the words of this data object
     */
    function word_list(): word_list
    {
        return $this->wrd_lst;
    }

    /**
     * @return word|null with the first word of the cache
     */
    function get_first_word(): ?word
    {
        return $this->wrd_lst->get_first_object();
    }

    /**
     * @return word|null with the second word of the cache
     */
    function get_second_word(): ?word
    {
        return $this->wrd_lst->get_second_object();
    }


    /**
     * @return verb_list with the verbs of this data object
     */
    function verb_list(): verb_list
    {
        return $this->vrb_lst;
    }

    /**
     * @return verb|null with the first verb of the cache
     */
    function get_first_verb(): ?verb
    {
        return $this->vrb_lst->get_first_object();
    }

    /**
     * @return triple_list with the triples of this data object
     */
    function triple_list(): triple_list
    {
        return $this->trp_lst;
    }

    /**
     * the phrase list merged by the name, not the database id
     * @return phrase_list with the words and triples of this data object
     */
    function phrase_list(): phrase_list
    {
        if ($this->phr_lst_dirty) {
            // a buffer read below, because this cache refresh has no caller message
            $cache_msg = new user_message();
            $phr_lst = $this->word_list()->phrase_lst_of_names();
            $phr_lst->merge_by_name($this->triple_list()->phrase_lst_of_names($cache_msg));
            if (!$cache_msg->is_ok()) {
                log_warning('phrase cache refresh: ' . $cache_msg->text());
            }
            $this->phr_lst = $phr_lst;
            $this->phr_lst_dirty = false;
        }
        return $this->phr_lst;
    }

    /**
     * the term list merged by the name, not the database id
     * @return term_list with the words, triples, verbs and formulas of this data object
     */
    function term_list(): term_list
    {
        if ($this->trm_lst_dirty) {
            $trm_lst = $this->phrase_list()->term_list();
            $trm_lst->merge_by_name($this->verb_list()->term_lst_of_names($this->get_user()));
            $trm_lst->merge_by_name($this->formula_list()->term_lst_of_names());
            $this->trm_lst = $trm_lst;
            $this->trm_lst_dirty = false;
        }
        return $this->trm_lst;
    }

    /**
     * set the term list of this data object e.g. with the terms preloaded for a formula calculation
     * @param term_list $trm_lst the terms that should be cached in this data object
     */
    function set_term_list(term_list $trm_lst): void
    {
        $this->trm_lst = $trm_lst;
        $this->trm_lst_dirty = false;
    }

    /**
     * @return group_list with the groups of this data object
     */
    function group_list(): group_list
    {
        return $this->grp_lst;
    }

    /**
     * @return source_list with the sources of this data object
     */
    function source_list(): source_list
    {
        return $this->src_lst;
    }

    /**
     * @return ref_list with the references of this data object
     */
    function reference_list(): ref_list
    {
        return $this->ref_lst;
    }

    /**
     * set the value list of this data object e.g. with the values preloaded for a formula calculation
     * @param value_list $val_lst the values that should be cached in this data object
     */
    function set_value_list(value_list $val_lst): void
    {
        $this->val_lst = $val_lst;
    }

    /**
     * @return value_list with the values of this data object
     */
    function value_list(): value_list
    {
        return $this->val_lst;
    }

    /**
     * @return formula_list with the formulas of this data object
     */
    function formula_list(): formula_list
    {
        return $this->frm_lst;
    }

    /**
     * @return formula_link_list with the formula links of this data object
     */
    function formula_link_list(): formula_link_list
    {
        return $this->frm_lnk_lst;
    }

    /**
     * @return result_list with the pre-calculated results of this data object
     */
    function result_list(): result_list
    {
        return $this->res_lst;
    }

    /**
     * @return result_list with the pre-calculated results of this data object used for the consistency cjhecks
     */
    function result_check_list(): result_list
    {
        return $this->res_chk_lst;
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
     * @return view_list with the views of this data object
     */
    function view_list(): view_list
    {
        return $this->msk_lst;
    }

    /**
     * @return component_list with the components of this data object
     */
    function component_list(): component_list
    {
        return $this->cmp_lst;
    }

    /**
     * @return term_view_list with the list how the words, triples, verbs or formulas should be shown
     */
    function term_view_list(): term_view_list
    {
        return $this->trm_msk_lst;
    }

    /**
     * @return view_relation_list with the relations between the views e.g. the editor of a view
     */
    function view_relation_list(): view_relation_list
    {
        return $this->mrl_lst;
    }

    /**
     * @return user_list with the user of this data object
     */
    function user_list(): user_list
    {
        return $this->usr_lst;
    }

    /**
     * @return ip_range_list with the ip ranges of this data object
     */
    function ip_range_list(): ip_range_list
    {
        return $this->ip_lst;
    }

    function view_relation_types(): view_relation_type_list
    {
        return $this->typ_lst->mrl_typ;
    }


    /*
     * get
     */

    function get_object_by_name(IdObject|phrase $named_obj, user_message $msg): IdObject|phrase|null
    {
        $sbx = null;
        if ($named_obj::class == word::class) {
            $sbx = $this->get_word_by_name($named_obj->name(), $msg);
        } elseif ($named_obj::class == triple::class) {
            $sbx = $this->get_triple_by_name($named_obj->name(), $msg);
        } elseif ($named_obj::class == phrase::class) {
            $sbx = $this->get_phrase_by_name($named_obj->name(), $msg);
        } elseif ($named_obj::class == source::class) {
            $sbx = $this->get_source_by_name($named_obj->name(), $msg);
        } elseif ($named_obj::class == formula::class) {
            $sbx = $this->get_formula_by_name($named_obj->name(), $msg);
        } elseif ($named_obj::class == view::class) {
            $sbx = $this->get_view_by_name($named_obj->name(), $msg);
        } elseif ($named_obj::class == component::class) {
            $sbx = $this->get_component_by_name($named_obj->name(), $msg);
        } else {
            log_err('get_object_by_name not yet defined for ' . $named_obj::class);
        }
        return $sbx;
    }

    /**
     * get a word by the name from this cache object
     * @param string $name the name of the word or triple
     * @param user_message $msg
     * @return word|null
     */
    function get_word_by_name(string $name, user_message $msg): ?word
    {
        return $this->word_list()->get_by_name($name, $msg);
    }

    /**
     * get a triple by the name from this cache object, so that an import can fill a triple that
     * is named by an import json like a word (see sandbox_link_named::import_mapper)
     *
     * @param string $name the name of the triple
     * @param user_message $msg to report a problem while matching the name
     * @return triple|null the triple of this cache or null if the cache does not have it
     */
    function get_triple_by_name(string $name, user_message $msg): ?triple
    {
        return $this->triple_list()->get_by_name($name, $msg);
    }

    /**
     * get a phrase by the id from this cache object
     * @param int $id the name of the phrase
     * @param phrase $phr the phrase object with the user as fallback if the phrase is not yet in the cache
     * @return phrase if found the phrase from cache with all parameters otherwise with just the id set
     */
    function get_phrase_by_id(int $id, phrase $phr): phrase
    {
        $phr_cac = $this->phrase_list()->get($id);
        if ($phr_cac == null) {
            $phr->set_id($id);
        } else {
            $phr = $phr_cac;
        }
        return $phr;
    }

    /**
     * get a word or triple by the name from this cache object
     * @param string $name the name of the word or triple
     * @return phrase|null
     */
    function get_phrase_by_name(string $name, user_message $msg): ?phrase
    {
        if ($this->phr_lst_dirty) {
            $wrd = $this->word_list()->get_by_name($name, $msg);
            $phr = $wrd?->phrase();
            if ($phr == null) {
                $trp = $this->triple_list()->get_by_name($name, $msg);
                $phr = $trp?->phrase();
            }
            return $phr;
        } else {
            return $this->phrase_list()->get_by_name($name, $msg);
        }
    }

    /**
     * get a source by the name from this cache object
     * @param string $name the name of the source
     * @return source|IdObject|null
     */
    function get_source_by_name(string $name, user_message $msg): source|IdObject|null
    {
        return $this->source_list()->get_by_name($name, $msg);
    }

    /**
     * get a formula by the id from this cache object
     * @param int $id the name of the formula
     * @param formula $frm the formula object with the user as fallback if the formula is not yet in the cache
     * @return formula if found the formula from cache with all parameters otherwise with just the id set
     */
    function get_formula_by_id(int $id, formula $frm): formula
    {
        $frm_cac = $this->formula_list()->get($id);
        if ($frm_cac == null) {
            $frm->id = $id;
        } else {
            $frm = $frm_cac;
        }
        return $frm;
    }

    /**
     * get a formula by the name from this cache object
     * @param string $name the name of the formula
     * @return formula|IdObject|null
     */
    function get_formula_by_name(string $name, user_message $msg): formula|IdObject|null
    {
        return $this->formula_list()->get_by_name($name, $msg);
    }

    /**
     * get a word, verb, triple or formula by the name from this cache object
     * @param string $name the name of the word, verb, triple or formula
     * @return term|null the term from cache or null if not found in cache
     */
    function get_term_by_name(string $name, user_message $msg): ?term
    {
        if ($this->trm_lst_dirty) {
            $wrd = $this->word_list()->get_by_name($name, $msg);
            $trm = $wrd?->term();
            if ($trm == null) {
                $vrb = $this->verb_list()->get_by_name($name);
                $trm = $vrb?->term();
            }
            if ($trm == null) {
                $trp = $this->triple_list()->get_by_name($name, $msg);
                $trm = $trp?->term();
            }
            if ($trm == null) {
                $frm = $this->formula_list()->get_by_name($name, $msg);
                $trm = $frm?->term();
            }
            return $trm;
        } else {
            return $this->term_list()->get_by_name($name, $msg);
        }
    }

    /**
     * get a source by the name from this cache object
     * @param string $name the name of the source
     * @return view|IdObject|null
     */
    function get_view_by_name(string $name, user_message $msg): view|IdObject|null
    {
        return $this->view_list()->get_by_name($name, $msg);
    }


    /*
     * load
     */

    /**
     * load the objects from the database and fill in missing db id
     * e.g. to validate the import
     *
     * every step reports into an own message, so that the caller can tell whether THIS load failed
     * and not whether the request message already carried an error; before only the phrase id fill
     * decided the result, which let a failed load_by_names pass as a successful load
     *
     * TODO Prio 2 add the missing lists and vars
     */
    function load(sql_db $db_con, user_message $msg): bool
    {
        $usr_msg = new user_message($msg->usr); // judges only this load, see above; merged into $msg below
        $this->load_system_views($db_con, $usr_msg);
        $wrd_lst = $this->word_list();
        $wrd_lst->load_by_names($wrd_lst->names(), $usr_msg);
        $trp_lst = $this->triple_list();
        $trp_lst->load_by_names($trp_lst->names(), $usr_msg);
        $this->value_list()->fill_phrase_ids_by_names($this->phrase_list(), $usr_msg);
        //$this->value_list()->load_by_ids();
        $msg->merge($usr_msg);
        return $usr_msg->is_ok();
    }

    /**
     * load the base data (types, system views) from the database
     * @param sql_db $db_con the database connection as a parameter to be able to force reloading from a not standard db
     * @return bool
     */
    function load_system_views(sql_db $db_con, user_message $msg): bool
    {
        $sys_msg = $this->system_load_message($msg);
        $result = $this->sys_msk->load($db_con, $sys_msg);
        $msg->merge($sys_msg);
        return $result;
    }

    /**
     * the message for the load of the system objects (views, phrases and formulas): they are
     * cached in the one types row of the db cache (api/ui_config::get), which is keyed by the
     * type only and read by the requests of every language, and the frontend finds some of them
     * by their name in the default language, so they are always loaded in the default language
     * and a request in another language never writes its names into the cache of all requests
     *
     * @param user_message $msg the message of the request, which keeps its language
     * @return user_message a buffer of the request message in the default language, merged back by the caller
     */
    function system_load_message(user_message $msg): user_message
    {
        $result = $msg->clone_reset();
        $result->lan_id = languages::DEFAULT_ID;
        return $result;
    }

    /**
     * load the phrases that the frontend needs on every page: the triples of the verbs of
     * verbs::PRELOAD_VERBS and the phrases they link, e.g. the triple "% is symbol for percent"
     * with the words "%" and "percent", so that a page can show the symbol behind a number
     * without knowing the triple that defines it (see web\phrase::symbol_name), and the words
     * of phrase_types::PRELOAD_TYPES, so that every unit and scaling word is known e.g. "kWh"
     *
     * @param user_message $msg to report a verb that the pod does not have
     * @return bool true if at least one phrase has been preloaded
     */
    function load_system_phrases(user_message $msg): bool
    {
        global $sys;

        $sys_msg = $this->system_load_message($msg);
        $this->sys_phr = new phrase_list($this->get_user());
        foreach (verbs::PRELOAD_VERBS as $code_id) {
            // without the log of the lookup, because the missing verb is reported below
            $vrb = $sys->verb($code_id, false);
            if ($vrb->id() == 0) {
                log_err_msg('the verb ' . $code_id . ' is missing, so the phrases of this verb '
                    . 'cannot be preloaded and a symbol of a number is not shown', $msg);
            } else {
                // read page by page, because a symbol that the row limit of a single read cuts off
                // would silently take the symbol away from every number that uses it
                $page = 0;
                do {
                    $trp_lst = new triple_list($this->get_user());
                    $trp_lst->load_by_verb($vrb, $sys_msg, false, sql_db::ROW_LIMIT, $page);
                    $this->sys_phr->merge($trp_lst->phrase_list());
                    $this->sys_phr->merge($trp_lst->phrase_parts());
                    $page++;
                } while ($trp_lst->count() >= sql_db::ROW_LIMIT);
            }
        }
        // the words of the unit and scaling types, because a unit without a symbol triple e.g. "kWh"
        // would be missing; the load by type has no row limit, so no unit is cut off
        foreach (phrase_types::PRELOAD_TYPES as $code_id) {
            // without the log of id(), because the message below names the consequence
            $typ_id = $sys->typ_lst->phr_typ->id($code_id, false);
            if ($typ_id <= 0) {
                log_err_msg('the phrase type ' . $code_id . ' is missing, so its words cannot be '
                    . 'preloaded and a number with such a word is shown without it', $msg);
            } else {
                // TODO Prio 1 better use a phrase list
                $wrd_lst = new word_list($this->get_user());
                $wrd_lst->load_by_type($typ_id, $sys_msg);
                $this->sys_phr->merge($wrd_lst->phrase_list());
            }
        }
        $msg->merge($sys_msg);
        return !$this->sys_phr->is_empty();
    }

    /**
     * load the formulas linked to the measure units and the scaling words of the system phrases
     * e.g. "scale tonne to kg", so that the frontend can show 123'456 kg as 123.5 t (see web\helper\number_format);
     * called after load_system_phrases, because the units are taken from the system phrases
     *
     * @param user_message $msg to report a problem of the load
     * @return bool true if at least one formula has been preloaded
     */
    function load_system_formulas(user_message $msg): bool
    {
        $this->sys_frm = new formula_list($this->get_user());
        // only the own type of a phrase is used, because the from and to of a symbol triple can be an
        // id-only triple, which measure_lst would try to reload without a verb, one db read each
        $unit_lst = $this->sys_phr->get_by_type(phrase_types::MEASURE);
        // the scaling words too, so that the scaling formulas e.g. "scale million to one" are preloaded
        foreach (phrase_types::SCALING_TYPES as $code_id) {
            $unit_lst->merge($this->sys_phr->get_by_type($code_id));
        }
        $result = false;
        if (!$unit_lst->is_empty()) {
            $sys_msg = $this->system_load_message($msg);
            $result = $this->sys_frm->load_by_phr_lst($unit_lst, $sys_msg);
            $msg->merge($sys_msg);
        }
        return $result;
    }


    /*
     * info
     */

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


    /*
     * modify
     */

    /**
     * add a named word without db id to the list
     * @param word $wrd with the name set
     * @param user_message $msg to report a word that is already in the cache
     * @return void
     */
    function add_word(word $wrd, user_message $msg): void
    {
        $this->phr_lst_dirty = true;
        $this->trm_lst_dirty = true;
        $this->wrd_lst->add_by_key($wrd, false, $msg);

        // add word references
        foreach ($wrd->ref_lst as $ref) {
            $this->add_reference($ref, $msg);
        }
    }

    /**
     * add a named verb without db id to the list
     * @param verb $vrb with the name set
     * @param user_message $msg to report a verb that is already in the cache
     * @return void
     */
    function add_verb(verb $vrb, user_message $msg): void
    {
        $this->trm_lst_dirty = true;
        $this->vrb_lst->add_by_name($vrb, $msg);
    }

    /**
     * add a triple with the names of the linked phrase names but without db id to the list
     * @param triple $trp with the name and word names set
     * @param user_message $msg to report a triple that is already in the cache
     * @return void
     */
    function add_triple(triple $trp, user_message $msg): void
    {
        $this->phr_lst_dirty = true;
        $this->trm_lst_dirty = true;
        $this->trp_lst->add_by_key($trp, false, $msg);
    }

    /**
     * add a triple by the triple name without checking the links
     * e.g. to update or delete a triple without repeating the from and to phrases
     * @param triple $trp with the name and word names set
     * @param user_message $msg to report a triple that is already in the cache
     * @return void
     */
    function add_triple_without_ready_check(triple $trp, user_message $msg): void
    {
        $this->phr_lst_dirty = true;
        $this->trm_lst_dirty = true;
        $this->trp_lst->add_by_name_direct($trp, $msg);
    }

    /**
     * add a name phrase without db id to the list
     * @param phrase $phr with the name set
     * @param user_message $msg to report a phrase that is already in the cache
     * @return void
     */
    function add_phrase(phrase $phr, user_message $msg): void
    {
        if ($phr->is_word()) {
            $this->add_word($phr->word(), $msg);
        } else {
            $this->add_triple($phr->triple(), $msg);
        }
    }

    /**
     * add a group with the names but without db id to the list
     * @param group $grp with the name of the phrase list to set
     * @param user_message $msg to report a group that is already in the cache
     * @return void
     */
    function add_group(group $grp, user_message $msg): void
    {
        $this->grp_lst->add_by_key($grp, false, $msg);
    }

    /**
     * add a source with the names but without db id to the list
     * @param source $src with the name and word names set
     * @param user_message $msg to report a source that is already in the cache
     * @return void
     */
    function add_source(source $src, user_message $msg): void
    {
        $this->src_lst->add_by_key($src, false, $msg);
    }

    /**
     * add a reference with the names but without db id to the list
     * @param ref $ref with the phrase (or later term) name, reference type and the external key set
     * @param user_message $msg to report a reference that is already in the cache
     * @return void
     */
    function add_reference(ref $ref, user_message $msg): void
    {
        $this->ref_lst->add_by_name_type_and_key($ref, $msg);
    }

    /**
     * add a formula with word and triple names but without db id to the list
     * @param formula $frm with the name and word names set
     * @param user_message $msg to report a formula that is already in the cache
     * @return void
     */
    function add_formula(formula $frm, user_message $msg): void
    {
        $this->trm_lst_dirty = true;
        $this->frm_lst->add_by_key($frm, false, $msg);
    }

    /**
     * add a formula by the formula name without checking the links
     * * e.g. to update or delete a formula without repeating the from and to phrases
     * @param formula $frm with the name and word names set
     * @param user_message $msg to report a formula that is already in the cache
     * @return void
     */
    function add_formula_without_ready_check(formula $frm, user_message $msg): void
    {
        $this->trm_lst_dirty = true;
        $this->frm_lst->add_by_name_direct($frm, $msg);
    }

    /**
     * add a name term without db id to the list
     * @param term $trm with the name set
     * @param user_message $msg to report a term that is already in the cache
     * @return void
     */
    function add_term(term $trm, user_message $msg): void
    {
        if ($trm->is_word()) {
            $this->add_word($trm->get_word(), $msg);
        } elseif ($trm->is_verb()) {
            $this->add_verb($trm->get_verb(), $msg);
        } elseif ($trm->is_triple()) {
            $this->add_triple($trm->get_triple(), $msg);
        } elseif ($trm->is_formula()) {
            $this->add_formula($trm->get_formula(), $msg);
        } else {
            log_err_msg('term ' . $trm->dsp_id() . ' has no word, verb, triple or formula, '
                . 'so it is added to the import cache as a word', $msg);
            $this->add_word($trm->get_word(), $msg);
        }
    }

    /**
     * add a view with name but without db id to the list
     * @param view|sandbox_named $frm with the name and parameters set
     * @param user_message $msg to report a view that is already in the cache
     * @return void
     */
    function add_view(view|sandbox_named $frm, user_message $msg): void
    {
        $this->msk_lst->add_by_key($frm, false, $msg);
    }

    /**
     * add a component with name but without db id to the list
     * @param component $cmp with the name and parameters set
     * @param user_message $msg to report a component that is already in the cache
     * @return void
     */
    function add_component(component $cmp, user_message $msg): void
    {
        $this->cmp_lst->add_by_key($cmp, false, $msg);
    }

    /**
     * add a term view with term and the view but without db id to the list
     * @param term_view $trm_msk with the term and the view set
     * @return void
     */
    function add_term_view(term_view $trm_msk): void
    {
        $this->trm_msk_lst->add_link($trm_msk);
    }

    /**
     * add a view relation with the parent and child view of the import to the list
     * @param view_relation $mrl the relation with the views of this data object
     * @param user_message $msg to report a relation that is in the import twice
     */
    function add_view_relation(view_relation $mrl, user_message $msg): void
    {
        $this->mrl_lst->add_by_key($mrl, false, $msg);
    }

    /**
     * add a user without db id to the list
     * @param user $usr with the range set
     * @return void
     */
    function add_user(user $usr): void
    {
        $this->usr_lst->add($usr);
    }

    /**
     * add an ip range without db id to the list
     * @param ip_range $ip with the range set
     * @return void
     */
    function add_ip_range(ip_range $ip, user_message $msg): void
    {
        $this->ip_lst->add($ip, $msg);
    }

    /**
     * add a value to the list
     * @param value_base $val a value that might not yet have a group id
     * @return void
     */
    function add_value(value_base $val): void
    {
        $this->val_lst->add_value_direct($val);
    }

    /**
     * add a pre-calculated result to the list
     * @param result $res a result that has been mapped from the import json
     * @return void
     */
    function add_result(result $res): void
    {
        $this->res_lst->add_result_direct($res);
    }

    /**
     * add a pre-calculated result to the list that should also be used for the import consistency check
     * @param result $res a result that has been mapped from the import json
     * @return void
     */
    function add_calc_validation(result $res): void
    {
        $this->res_chk_lst->add_result_direct($res);
    }


    /*
     * fill
     */

    /**
     * merge the objects of the given data object into this data object without losing data:
     * an object that this data object does not yet have is added, and a matching object
     * (same word / triple / source / formula / view / component name, same reference key,
     * same value phrase group) fills only the vars that are still unset here, so on a
     * conflict this data object wins - like the first import file of a phrase stays the
     * owner of the description (see the import order rule in docs/llm/json_structure.md)
     *
     * @param data_object $dto the data object with the objects that should be added
     * @param user $usr_req the user who has requested the merge
     * @return user_message all problems found while merging
     */
    function fill(data_object $dto, user $usr_req): user_message
    {
        $msg = new user_message();

        // the named objects are matched by their unique name
        foreach ($dto->word_list()->lst() as $wrd) {
            $existing = $this->word_list()->get_by_name($wrd->name(), $msg);
            if ($existing != null) {
                $msg->merge($existing->fill($wrd, $usr_req));
            } else {
                $this->add_word($wrd, $msg);
            }
        }
        foreach ($dto->verb_list()->lst() as $vrb) {
            $existing = null;
            foreach ($this->verb_list()->lst() as $vrb_of_this) {
                if ($vrb_of_this->name() == $vrb->name()) {
                    $existing = $vrb_of_this;
                }
            }
            if ($existing != null) {
                $msg->merge($existing->fill($vrb, $usr_req));
            } else {
                $this->add_verb($vrb, $msg);
            }
        }
        foreach ($dto->triple_list()->lst() as $trp) {
            $existing = $this->triple_list()->get_by_name($trp->name(), $msg);
            if ($existing != null) {
                $msg->merge($existing->fill($trp, $usr_req));
            } else {
                $this->add_triple($trp, $msg);
            }
        }
        foreach ($dto->source_list()->lst() as $src) {
            $existing = $this->source_list()->get_by_name($src->name(), $msg);
            if ($existing != null) {
                $msg->merge($existing->fill($src, $usr_req));
            } else {
                $this->add_source($src, $msg);
            }
        }
        foreach ($dto->formula_list()->lst() as $frm) {
            $existing = $this->formula_list()->get_by_name($frm->name(), $msg);
            if ($existing != null) {
                $msg->merge($existing->fill($frm, $usr_req));
            } else {
                $this->add_formula($frm, $msg);
            }
        }
        foreach ($dto->view_list()->lst() as $msk) {
            $existing = $this->view_list()->get_by_name($msk->name(), $msg);
            if ($existing != null) {
                $msg->merge($existing->fill($msk, $usr_req));
            } else {
                $this->add_view($msk, $msg);
            }
        }
        foreach ($dto->component_list()->lst() as $cmp) {
            $existing = $this->component_list()->get_by_name($cmp->name(), $msg);
            if ($existing != null) {
                $msg->merge($existing->fill($cmp, $usr_req));
            } else {
                $this->add_component($cmp, $msg);
            }
        }

        // a reference is matched by the external key, type and phrase
        foreach ($dto->reference_list()->lst() as $ref) {
            $existing = null;
            foreach ($this->reference_list()->lst() as $ref_of_this) {
                if ($ref_of_this->get_key() == $ref->get_key()) {
                    $existing = $ref_of_this;
                }
            }
            if ($existing != null) {
                $msg->merge($existing->fill($ref, $usr_req));
            } else {
                $this->add_reference($ref, $msg);
            }
        }

        // a value is matched by the phrases of its group
        foreach ($dto->value_list()->lst() as $val) {
            $existing = $this->value_list()->get_by_names($val->phr_names());
            if ($existing != null) {
                $msg->merge($existing->fill($val, $usr_req));
            } else {
                $this->add_value($val);
            }
        }

        // the remaining lists are simply added, because the list itself avoids duplicates
        // (e.g. the calc validation results are just recalculated once more after a merge)
        foreach ($dto->result_list()->lst() as $res) {
            $this->add_result($res);
        }
        foreach ($dto->result_check_list()->lst() as $res_chk) {
            $this->add_calc_validation($res_chk);
        }
        foreach ($dto->term_view_list()->lst() as $trm_msk) {
            $this->add_term_view($trm_msk);
        }
        foreach ($dto->user_list()->lst() ?? [] as $usr) {
            $this->add_user($usr);
        }
        foreach ($dto->ip_range_list()->lst() as $ip) {
            $this->add_ip_range($ip, $msg);
        }

        return $msg;
    }


    /*
     * export
     */

    /**
     * create a zukunft.com import json array based on the objects of this data object
     * e.g. to write a merged data object back to an import file
     * the sections are in the order in which get_data_object reads an import file
     *
     * @param user_message $msg to collect the problems while creating the export json
     * @return array the json array in the zukunft.com import format
     */
    function export_json(user_message $msg): array
    {
        $vars = [];
        $vars[json_fields::VERSION] = def::PRG_VERSION;

        // a word with only a name goes into the compact word-list to keep the json short;
        // a word with refs needs a full entry, because has_cfg does not cover the refs
        // and a name-only entry would lose them; a word with translations needs it too,
        // which has_cfg covers, because this export without load has only the translations in memory
        $wrd_vars = [];
        $wrd_names = [];
        $wrd_ref_keys = [];
        foreach ($this->word_list()->lst() as $wrd) {
            if ($wrd->has_cfg() or count($wrd->ref_lst) > 0) {
                $wrd_vars[] = $wrd->export_json($msg, [], false);
                foreach ($wrd->ref_lst as $ref) {
                    $wrd_ref_keys[] = $ref->get_key();
                }
            } else {
                $wrd_names[] = $wrd->name();
            }
        }
        if (count($wrd_vars) > 0) {
            $vars[json_fields::WORDS] = $wrd_vars;
        }
        if (count($wrd_names) > 0) {
            $vars[json_fields::WORD_LIST] = $wrd_names;
        }

        $vrb_vars = [];
        foreach ($this->verb_list()->lst() as $vrb) {
            $vrb_vars[] = $vrb->export_json($msg, [], false);
        }
        if (count($vrb_vars) > 0) {
            $vars[json_fields::LIST_VERBS] = $vrb_vars;
        }

        $trp_vars = [];
        foreach ($this->triple_list()->lst() as $trp) {
            $trp_vars[] = $trp->export_json($msg, [], false);
        }
        if (count($trp_vars) > 0) {
            $vars[json_fields::TRIPLES] = $trp_vars;
        }

        $src_vars = [];
        foreach ($this->source_list()->lst() as $src) {
            $src_vars[] = $src->export_json($msg, [], false);
        }
        if (count($src_vars) > 0) {
            $vars[json_fields::SOURCES] = $src_vars;
        }

        // a ref of a word is already part of the word entry above (add_word registers the word
        // refs in the reference list too), so repeat only the refs that no word entry covers
        $ref_vars = [];
        foreach ($this->reference_list()->lst() as $ref) {
            if (!in_array($ref->get_key(), $wrd_ref_keys)) {
                $ref_vars[] = $ref->export_json($msg, [], false);
            }
        }
        if (count($ref_vars) > 0) {
            $vars[json_fields::REFERENCES] = $ref_vars;
        }

        $val_vars = [];
        foreach ($this->value_list()->lst() as $val) {
            $val_vars[] = $val->export_json($msg, [], false);
        }
        if (count($val_vars) > 0) {
            $vars[json_fields::VALUES] = $val_vars;
        }

        $frm_vars = [];
        foreach ($this->formula_list()->lst() as $frm) {
            $frm_vars[] = $frm->export_json($msg, [], false);
        }
        if (count($frm_vars) > 0) {
            $vars[json_fields::FORMULAS] = $frm_vars;
        }

        $cmp_vars = [];
        foreach ($this->component_list()->lst() as $cmp) {
            $cmp_vars[] = $cmp->export_json($msg, [], false);
        }
        if (count($cmp_vars) > 0) {
            $vars[json_fields::COMPONENTS] = $cmp_vars;
        }

        $msk_vars = [];
        foreach ($this->view_list()->lst() as $msk) {
            $msk_vars[] = $msk->export_json($msg, [], false);
        }
        if (count($msk_vars) > 0) {
            $vars[json_fields::VIEWS] = $msk_vars;
        }

        $res_chk_vars = [];
        foreach ($this->result_check_list()->lst() as $res_chk) {
            $res_chk_vars[] = $res_chk->export_json($msg, [], false);
        }
        if (count($res_chk_vars) > 0) {
            $vars[json_fields::CALC_VALIDATION] = $res_chk_vars;
        }

        // never lose data silently: report the object types that this export does not cover
        if (!$this->user_list()->is_empty()) {
            $msg->add_warning_text('the users are not part of the export json');
        }
        if (!$this->ip_range_list()->is_empty()) {
            $msg->add_warning_text('the ip ranges are not part of the export json');
        }

        return $vars;
    }

    /**
     * check if the pre-calculated results of an import can be reproduced
     * based on the values and formulas of this data object
     * e.g. to check the consistency of an import file without using the database
     *
     * @param user_message $msg to collect the problems that the user should fix in the import file
     * @return int the number of pre-calculated results that could not be reproduced
     */
    function validate_results(user_message $msg): int
    {
        $failures = 0;
        // the phrase names of each number are created once, because each operand of each result
        // is searched in all numbers of the file
        $val_names = $this->numbers_with_name_sets($this->value_list()->lst());
        // a result that has been reproduced can be the operand of a later result, so that a
        // chain like "target value, then its probability range" is checked step by step; only a
        // reproduced result is an operand, else a wrong number would confirm the next one
        $checked = [];
        // the previous rows are created once for the same reason
        $pri = new prior_operand($this->prior_names());
        foreach ($this->res_chk_lst->lst() as $res_chk) {
            $usr_msg = new user_message(); // a per item buffer to count the failures, merged below
            $this->validate_result($res_chk, $val_names, $checked, $pri, $usr_msg);
            if (!$usr_msg->is_ok()) {
                $failures++;
            } else {
                $checked = array_merge($checked, $this->numbers_with_name_sets([$res_chk]));
            }
            $msg->merge($usr_msg);
        }
        return $failures;
    }

    /**
     * check if one pre-calculated result can be reproduced
     * based on the values and formulas of this data object
     *
     * @param result $res_chk the imported result with the expected number
     * @param array $val_names the values of this file with their phrase names (see numbers_with_name_sets)
     * @param array $checked the results of this file that have already been reproduced with their phrase names
     * @param prior_operand $pri the previous rows of the follower chains of this file
     * @param user_message $msg to collect the problems that the user should fix in the import file
     * @return void
     */
    private function validate_result(result $res_chk, array $val_names, array $checked, prior_operand $pri, user_message $msg): void
    {
        // use the formula of this data object because the result may only know the formula name
        $frm = null;
        if (isset($res_chk->frm)) {
            $frm = $this->formula_list()->get_by_name($res_chk->frm->name(), $msg);
        }
        $res_name = $res_chk->grp()->phrase_list()->dsp_name();
        if ($frm == null or $frm->usr_text == null or $frm->usr_text == '') {
            $msg->add(msg_id::CALC_VALIDATION_FORMULA_MISSING, [
                msg_id::VAR_FORMULA_NAME => isset($res_chk->frm) ? $res_chk->frm->name() : '',
                msg_id::VAR_NAME => $res_name
            ]);
        } else {
            // select the values by the context phrases e.g. "apple", "price", "quantity" and "CHF"
            $ctx_names = $res_chk->src_grp?->phrase_list()->names() ?? $res_chk->grp()->phrase_list()->names();
            // replace the phrase names in the source part of the expression with the imported values
            $r_part = $this->expression_with_values($frm, $val_names, $checked, $ctx_names, $res_chk, $pri, $msg);
            // calculate and compare the result if all values have been found
            if ($msg->is_ok()) {
                $calc = new calc_internal();
                $num_chk = $calc->parse($r_part, $msg);
                // compared by the difference, because rounding each number would report e.g. 0.004999 and 0.005001
                $max_diff = pow(10, -self::CALC_VALIDATION_DECIMALS);
                // an expression without a number is already reported, so a difference would only be its consequence
                if ($msg->is_ok() and abs((float)$num_chk - (float)$res_chk->number()) >= $max_diff) {
                    $msg->add(msg_id::CALC_VALIDATION_FAILED, [
                        msg_id::VAR_VALUE => $res_chk->number(),
                        msg_id::VAR_NAME => $res_name,
                        msg_id::VAR_VALUE_CHK => $num_chk
                    ]);
                }
            }
        }
    }

    /**
     * the source part of the given formula with the imported number of each operand
     *
     * an operand can be a group of phrases joined by a separator, e.g. "potential","loss",
     * "trillion","EUR", and the group names one value, so the complete group is replaced by one
     * number; replacing each phrase on its own would leave the separators in the expression and
     * the calculation would fail with e.g. "cannot parse 2.2,2.2,2.2,2.2 to number"
     *
     * an operand can also be a result that this file calculates, e.g. the target value whose
     * probability range is the next result, so a result that has already been reproduced is
     * used if the file states no value for the operand or the result has fewer phrases than the
     * value that neither the operand nor the checked result names (see number_by_names)
     *
     * @param formula $frm the formula whose expression should be filled with the numbers
     * @param array $val_names the values of this file with their phrase names (see numbers_with_name_sets)
     * @param array $checked the results of this file that have already been reproduced with their phrase names
     * @param array $ctx_names the phrase names that limit the value selection
     * @param result $res_chk the checked result, whose phrases select the operand and whose name reports a missing value
     * @param prior_operand $pri the previous rows of the follower chains of this file
     * @param user_message $msg to collect the values that the import file does not contain
     * @return string the source part of the expression with a number instead of each operand
     */
    private function expression_with_values(
        formula       $frm,
        array         $val_names,
        array         $checked,
        array         $ctx_names,
        result        $res_chk,
        prior_operand $pri,
        user_message  $msg
    ): string
    {
        $lib = new library();
        $res_name = $res_chk->grp()->phrase_list()->dsp_name();
        $res_set = array_flip($res_chk->grp()->phrase_list()->names());
        // the values of the file first, so that a value wins over a checked result with as few foreign phrases
        $numbers = array_merge($val_names, $checked);
        $result = $lib->str_right_of($frm->usr_text, chars::CHAR_CALC);
        [$groups, $plain_txt] = $this->operand_groups(explode(chars::TERM_DELIMITER, $result));
        // the operands in and outside a list, because the numbers of a list replace every use of its operand
        $list_keys = [];
        $one_keys = [];
        foreach ($groups as [$phr_names, $grp_parts, $before]) {
            $is_list = arithmetic::is_list_argument($before);
            if ($is_list) {
                $list_keys[] = implode(chars::SEPARATOR, $phr_names);
            } else {
                $one_keys[] = implode(chars::SEPARATOR, $phr_names);
            }
            $num = $this->operand_text($phr_names, $is_list, $numbers, $ctx_names, $res_set, $frm, $pri);
            if ($num === null) {
                $msg->add(msg_id::CALC_VALIDATION_VALUE_MISSING, [
                    msg_id::VAR_WORD_NAME => implode(chars::SEPARATOR, $phr_names),
                    msg_id::VAR_NAME => $res_name
                ]);
            } else {
                // the group is replaced as it is written, so that a separator with a blank
                // or a name with a separator inside the quotes is replaced as well
                $result = str_replace(
                    chars::TERM_DELIMITER . implode(chars::TERM_DELIMITER, $grp_parts) . chars::TERM_DELIMITER,
                    $num, $result);
            }
        }
        // never a wrong number: a list that cannot take all numbers of its operand is refused like by the backend (formula::to_num_new)
        $is_used_outside = array_intersect($list_keys, $one_keys) != [];
        if (!arithmetic::list_args_are_plain($plain_txt) or $is_used_outside) {
            $msg->add(msg_id::FORMULA_LIST_ARGUMENT, [msg_id::VAR_EXPRESSION => $frm->usr_text]);
        }
        return $result;
    }

    /**
     * @param array $exp_part_lst the expression split by the term delimiter, so the phrase names are the odd entries
     * @return array the operands, each with its phrase names, its parts as written and the expression before it with x
     *               for each operand, and the whole expression with x for each operand (arithmetic::list_args_are_plain)
     */
    private function operand_groups(array $exp_part_lst): array
    {
        $groups = [];
        $plain_txt = '';
        $i = 1;
        while ($i < count($exp_part_lst)) {
            $first = $i;
            $phr_names = [$exp_part_lst[$i]];
            // a separator between two phrase names joins them to the group that names one value
            while (trim($exp_part_lst[$i + 1] ?? '') == chars::SEPARATOR) {
                $i = $i + 2;
                $phr_names[] = $exp_part_lst[$i];
            }
            $plain_txt .= $exp_part_lst[$first - 1];
            $groups[] = [$phr_names, array_slice($exp_part_lst, $first, $i - $first + 1), $plain_txt];
            $plain_txt .= 'x';
            $i = $i + 2;
        }
        $plain_txt .= $exp_part_lst[count($exp_part_lst) - 1];
        return [$groups, $plain_txt];
    }

    /**
     * @param array $phr_names the phrase names of one operand e.g. "weight"
     * @param bool $is_list true for an argument of a list function, which stands for all numbers of the operand
     * @param array $numbers the values and then the checked results of this file with their phrase names
     * @param array $ctx_names the phrase names that limit the selection
     * @param array $res_set the phrase names of the checked result as the keys of a set
     * @param formula $frm the formula that is checked, whose results are never a number of its own list
     * @param prior_operand $pri the previous rows of the follower chains of this file
     * @return string|null the number of the operand or the numbers of a list, null if the file has none
     */
    private function operand_text(
        array         $phr_names,
        bool          $is_list,
        array         $numbers,
        array         $ctx_names,
        array         $res_set,
        formula       $frm,
        prior_operand $pri
    ): ?string
    {
        [$sel_names, $sel_ctx] = $pri->select($phr_names, $ctx_names);
        if ($is_list) {
            $nums = $this->list_numbers($numbers, [...$sel_names, ...$sel_ctx], $frm);
            $result = $nums == [] ? null : implode(chars::FUNC_ARG_SEPARATOR, $nums);
        } elseif ($pri->is_first($phr_names, $ctx_names)) {
            // the first row has no previous row and the number 0
            $result = '0';
        } else {
            $val = $this->number_by_names($numbers, $sel_names, array_flip($sel_ctx), $res_set);
            $result = $val === null ? null : (string)$val->number();
        }
        return $result;
    }

    /**
     * the numbers of an operand of a list function e.g. sum( "weight" ): the values and the checked results with all
     * phrases of the operand and the context or a kind of them, the same rule as the backend (formula::list_numbers)
     *
     * @param array $numbers the values and then the checked results of this file with their phrase names
     * @param array $wanted the phrase names that each number of the list has or a kind of it: the operand and the context
     * @param formula $frm the formula that is checked, whose results are never a number of its own list
     * @return array the numbers of the list, a checked result of the phrases of a value only once by the value
     */
    private function list_numbers(array $numbers, array $wanted, formula $frm): array
    {
        $nums = [];
        $keys = [];
        $phrase_sets = [];
        // e.g. the walk rows of LISP for the stocks, because LISP is a stock
        $knd = new phrase_kinds($this->kind_names());
        foreach ($numbers as [$num, $names]) {
            $key = $this->name_set_key($names);
            if ($this->is_list_number($num, $names, $wanted, $knd, $frm) and !in_array($key, $keys)) {
                $nums[] = $num->number();
                $keys[] = $key;
                $phrase_sets[] = array_map('strval', array_keys($names));
            }
        }
        // e.g. without the expected count of the split agreement next to the count of the walk
        return phrase_kinds::with_fewest_phrases($nums, $phrase_sets);
    }

    /**
     * @param value|result $num a value or a checked result of this file
     * @param array $names the phrase names of the number as the keys of a set
     * @param array $wanted the phrase names of the operand and the context, of which the number has each or a kind of it
     * @param phrase_kinds $knd the is a links of this file
     * @param formula $frm the formula that is checked
     * @return bool true if the list function takes the number (see list_numbers)
     */
    private function is_list_number(value|result $num, array $names, array $wanted, phrase_kinds $knd, formula $frm): bool
    {
        $has_all = $knd->has_all(array_map('strval', array_keys($names)), $wanted);
        $is_excluded = array_intersect_key($names, array_flip(words::LIST_FUNCTION_EXCLUDED)) != [];
        $is_own = ($num instanceof result and isset($num->frm) and $num->frm->name() == $frm->name());
        return ($has_all and !$is_excluded and !$is_own);
    }

    /**
     * @param array $names the phrase names of a number as the keys of a set
     * @return string the names in alphabetic order, the same for two numbers of the same phrases
     */
    private function name_set_key(array $names): string
    {
        $sorted = array_map('strval', array_keys($names));
        sort($sorted, SORT_STRING);
        return implode(chars::SEPARATOR, $sorted);
    }

    /**
     * @return array per phrase name the name of the phrase before it in its "is follower of" chain of this import (shared\calc\prior_operand)
     */
    private function prior_names(): array
    {
        $result = [];
        foreach ($this->triple_list()->lst() as $trp) {
            $from = $trp->get_from()?->name();
            $to = $trp->get_to()?->name();
            if ($trp->get_verb_code_id() == verbs::FOLLOW and $from != null and $to != null) {
                $result = prior_operand::with_link($result, $from, $to);
            }
        }
        return $result;
    }

    /**
     * @return array per phrase name the names of the phrases that it is a kind of by an "is a" triple of this import (shared\calc\phrase_kinds)
     */
    private function kind_names(): array
    {
        $result = [];
        foreach ($this->triple_list()->lst() as $trp) {
            $from = $trp->get_from()?->name();
            $to = $trp->get_to()?->name();
            if ($trp->get_verb_code_id() == verbs::IS and $from != null and $to != null) {
                $result = phrase_kinds::with_link($result, $from, $to);
            }
        }
        return $result;
    }

    /**
     * @param array $numbers the values or results e.g. of an import file
     * @return array per number the number and its phrase names as the keys of a set
     */
    private function numbers_with_name_sets(array $numbers): array
    {
        $result = [];
        foreach ($numbers as $num) {
            $result[] = [$num, array_flip($num->grp()->phrase_list()->names())];
        }
        return $result;
    }

    /**
     * the number that is related to all given phrase names, whose phrases are all within the
     * context and that has the fewest phrases that are neither in the operand nor in the result
     * e.g. the number that a formula uses to calculate a result; the fewest foreign phrases,
     * because the context can hold the phrases of several numbers e.g. the target share of the
     * parent and the one of the whole portfolio, and a number that also names the operand but is
     * about something else e.g. the gross avoided emission over the lifetime has phrases that the
     * result has not; on a tie the first, the same rule as the page (formula_calc::value_of)
     *
     * several names select one number, because an operand of a formula can be a group of
     * phrases e.g. "potential","loss","trillion","EUR" names the potential loss in trillion EUR
     *
     * @param array $numbers the numbers with their phrase names (see numbers_with_name_sets)
     * @param array $phr_names the names of the phrases that select the number e.g. "price"
     * @param array $ctx_set the phrase names that limit the selection as the keys of a set e.g. "apple" and "CHF"
     * @param array $res_set the phrase names of the checked result as the keys of a set
     * @return sandbox_value|null the matching number with the fewest foreign phrases or null if none matches
     */
    private function number_by_names(array $numbers, array $phr_names, array $ctx_set, array $res_set): ?sandbox_value
    {
        $result = null;
        $fewest_foreign = PHP_INT_MAX;
        $phr_set = array_flip($phr_names);
        foreach ($numbers as [$num, $names]) {
            $matches = (array_diff_key($phr_set, $names) == [] and array_diff_key($names, $ctx_set) == []);
            $foreign = count(array_diff_key($names, $phr_set, $res_set));
            if ($matches and $foreign < $fewest_foreign) {
                $result = $num;
                $fewest_foreign = $foreign;
            }
        }
        return $result;
    }

    function add_message(msg_id $msg): void
    {
        $this->msg->add_id($msg);
    }

    function get_component_by_name(string $name, user_message $msg): component|IdObject|null
    {
        return $this->component_list()->get_by_name($name, $msg);
    }

    function get_value_by_names(array $names): ?value_base
    {
        return $this->value_list()->get_by_names($names);
    }

    function expected_word_import_time(): int
    {
        return $this->word_list()->count() * 10;
    }

    function expected_triple_import_time(): int
    {
        return $this->triple_list()->count() * 15;
    }

    function expected_value_import_time(): int
    {
        return $this->value_list()->count() * 10;
    }

    function expected_total_import_time(): int
    {
        return $this->expected_word_import_time()
            + $this->expected_triple_import_time()
            + $this->expected_value_import_time();
    }

    function count(): int
    {
        return $this->word_list()->count()
            + $this->triple_list()->count()
            + $this->value_list()->count();
    }

    /**
     * the number of objects per type e.g. to tell the user what an upload has imported
     * @return array the number of objects by the change table of their type e.g. [words => 2]; only the types with objects
     */
    function counts_by_table(): array
    {
        $counts = [
            change_tables::WORD => $this->word_list()->count(),
            change_tables::VERB => $this->verb_list()->count(),
            change_tables::TRIPLE => $this->triple_list()->count(),
            change_tables::SOURCE => $this->source_list()->count(),
            change_tables::REF => $this->reference_list()->count(),
            change_tables::VALUE => $this->value_list()->count(),
            change_tables::FORMULA => $this->formula_list()->count(),
            change_tables::RESULT => $this->result_list()->count(),
            change_tables::VIEW => $this->view_list()->count(),
            change_tables::VIEW_COMPONENT => $this->component_list()->count(),
            change_tables::USER => $this->user_list()->count(),
        ];
        return array_filter($counts);
    }

    /**
     * add all words, triples and values to the database
     * or update the database
     * @param user_message $msg ok or the error message for the user with the suggested solution
     * @param import $imp the import object that includes the start time of the import
     * @return bool true if everything has been fine
     */
    function save(user_message $msg, import $imp): bool
    {
        global $cfg;
        global $sys;

        // reject the import upfront if a formula shares its name with another term (word, verb or
        // triple), because the shared name leads to an ambiguous id assignment (the formula could
        // inherit the other term's id and the later element insert would violate elements_formula_fk)
        $imp->step_note('check the names of', formula::class, $this->formula_list()->count());
        if (!$this->check_formula_name_collision($msg)) {
            return false;
        }

        // get the relevant config values
        $ref_per_sec = $cfg->get_by([words::REFERENCES, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $val_per_sec = $cfg->get_by([words::VALUES, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);


        // save the data lists in order of the dependencies

        // start with the system configuration
        $this->save_users($msg, $imp);
        $this->save_ip_ranges($msg, $imp);

        // import first the words
        if ($msg->is_ok()) {
            $this->save_words($msg, $imp);
        }

        // clone the list as cache to filter the phrases already fine
        // without removing the fine words or triples from the original lists
        $phr_lst = clone $this->word_list()->phrase_list();

        // filter the phrases already fine without removing the fine triples from the original list
        $phr_lst->filter_valid();

        // import the verbs before the triples
        if ($msg->is_ok()) {
            $this->save_verbs($msg, $imp);
        }

        // import the triples
        // add the id of the triples just added to the values
        if ($msg->is_ok()) {
            if ($this->save_triples($msg, $imp, $phr_lst)) {
                $imp->step_note('resolve the phrase ids of', value::class, $this->value_list()->count());
                $phr_lst = $this->phrase_list();
                foreach ($this->value_list()->lst() as $val) {
                    $this->resolve_phrase_list_ids($val->phrase_list(), $phr_lst, $msg);
                }
            }
        }

        // import the sources
        if ($msg->is_ok()) {
            $this->save_sources($msg, $imp);
        }

        // add the id of the sources just added to the values so that the value source is
        // persisted; without this the value still points to the source object with id 0
        if ($msg->is_ok()) {
            $imp->step_note('resolve the source ids of', value::class, $this->value_list()->count());
            foreach ($this->value_list()->lst() as $val) {
                $src = $val->get_source();
                if ($src != null) {
                    if ($src->id() == 0 and $src->name() != '') {
                        $src_saved = $this->source_list()->get_by_name($src->name(), $msg);
                        if ($src_saved != null) {
                            $val->set_source($src_saved);
                        }
                    }
                }
            }
        }

        // add the id of the phrases just added to the references
        if ($msg->is_ok()) {
            $phr_lst = $this->phrase_list();
            foreach ($this->reference_list()->lst() as $ref) {
                $phr = $ref->phrase();
                if ($phr->id() == 0) {
                    if ($phr->name() == '') {
                        $msg->add(msg_id::PHRASE_ID_AND_NAME_MISSING_IN, [
                            msg_id::VAR_NAME => $phr->dsp_id()
                        ]);
                    } else {
                        $phr_reloaded = $phr_lst->get_by_name($phr->name(), $msg);
                        $this->set_phrase_id($phr, $phr_reloaded, $msg);
                    }
                }
            }
        }

        // import the references
        if ($msg->is_ok()) {
            $ref_lst = $this->reference_list();
            $ref_est = $ref_lst->count() / $ref_per_sec;
            $imp->step_start(msg_id::SAVE, ref::class, $ref_lst->count(), $ref_est);
            $ref_lst->save($msg, $imp, $ref_per_sec);
            $imp->step_end($ref_lst->count(), $ref_per_sec);
        } else {
            log_debug('references not imported because ' . $msg->all_message_text());
        }

        // import the values
        // TODO Prio 1 review and use predefined functions
        if ($msg->is_ok()) {
            $val_lst = $this->value_list();
            $val_est = $val_lst->count() / $val_per_sec;
            $imp->step_start(msg_id::SAVE, value::class, $val_lst->count(), $val_est);
            $val_lst->save($msg, $imp, $val_per_sec);
            $imp->step_end($val_lst->count(), $val_per_sec);
            $imp->values_done = $val_lst->count();
        } else {
            log_debug('values not imported because ' . $msg->all_message_text());
        }

        // temp solution to get a valid user
        // TODO Prio 2 deprecate
        $vrb_usr = $msg->usr;
        if ($vrb_usr == null) {
            $vrb_usr = $this->get_user();
        }

        // clone the term list as cache to filter the terms already fine
        // without removing the fine words, triples, verbs and formulas from the original lists
        $trm_lst = clone $phr_lst->term_list();
        $trm_lst->merge($this->vrb_lst->term_list($vrb_usr));

        // always add the preloaded verbs to the term list
        $trm_lst->merge($sys->typ_lst->vrb->term_list($vrb_usr));

        // import the formulas
        if ($msg->is_ok()) {
            $this->save_formulas($msg, $imp, $trm_lst);
        } else {
            log_debug('formulas not imported because ' . $msg->all_message_text());
        }

        // import the pre-calculated results after the formulas so the formula ids are set
        if ($msg->is_ok()) {
            $this->save_results($msg, $imp);
        } else {
            log_debug('results not imported because ' . $msg->all_message_text());
        }

        // import the components before the view because the views use the components
        if ($msg->is_ok()) {
            $this->save_components($msg, $imp);
        } else {
            log_debug('components not imported because ' . $msg->all_message_text());
        }

        // import the views
        // TODO Prio 1 review and use predefined functions for save view list
        if ($msg->is_ok()) {
            $this->save_views($msg, $imp);
        } else {
            log_debug('views not imported because ' . $msg->all_message_text());
        }

        // import the view relations after the views, because the relation is saved with the view ids
        if ($msg->is_ok()) {
            $this->mrl_lst->save($msg);
        } else {
            log_debug('view relations not imported because ' . $msg->all_message_text());
        }

        return $msg->is_ok();
    }

    /**
     * check that no formula in the import shares its name with another term (a word, verb or
     * triple), because a shared name causes an ambiguous id assignment during the import (the
     * formula could inherit the other term's id, which then violates the elements_formula_fk
     * on the element insert)
     *
     * @param user_message $msg the shared import message; one error is added per colliding name
     * @return bool true if there is no formula/term name collision
     */
    private function check_formula_name_collision(user_message $msg): bool
    {
        $result = $this->check_formula_names_against($this->word_list()->names(), word::class, $msg);
        if (!$this->check_formula_names_against($this->verb_list()->names(), verb::class, $msg)) {
            $result = false;
        }
        if (!$this->check_formula_names_against($this->triple_list()->names(), triple::class, $msg)) {
            $result = false;
        }
        return $result;
    }

    /**
     * report each formula whose name also appears in the given list of other-term names
     *
     * @param array $other_names the names of the words, verbs or triples to check against
     * @param string $class the class of the other term, used to name the colliding type in the message
     * @param user_message $msg the shared import message; one error is added per colliding name
     * @return bool true if no formula name collides with a name in $other_names
     */
    private function check_formula_names_against(array $other_names, string $class, user_message $msg): bool
    {
        $lib = new library();
        $result = true;
        foreach ($this->formula_list()->lst() as $frm) {
            if (in_array($frm->name(), $other_names)) {
                $msg->add(msg_id::FORMULA_NAME_EQUALS_TERM, [
                    msg_id::VAR_FORMULA_NAME => $frm->name(),
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($class)
                ]);
                $result = false;
            }
        }
        return $result;
    }

    /**
     * add or update all users to the database
     * TODO Prio 1 add the requesting user to prevent access right gains
     * @param import $imp the import object that includes the start time of the import
     * @param user_message $msg ok or the error message for the user with the suggested solution
     */
    private function save_users(user_message $msg, import $imp): void
    {
        global $cfg;

        $usr_per_sec = $cfg->get_by([words::USERS, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);

        $usr_lst = $this->user_list();
        if (!$usr_lst->is_empty()) {
            $usr_est = $usr_lst->count() / $usr_per_sec;
            $imp->step_start(msg_id::SAVE, user::class, $usr_lst->count(), $usr_est);
            $usr_lst->save($msg, $imp->usr);
            $imp->step_end($usr_lst->count(), $usr_per_sec);
        }
    }

    /**
     * add or update all ip ranges to the database
     * @param import $imp the import object that includes the start time of the import
     * @param user_message $msg ok or the error message for the user with the suggested solution
     */
    private function save_ip_ranges(user_message $msg, import $imp): void
    {
        $this->save_sandbox_list($imp, words::IP_RANGES, $this->ip_range_list(), ip_range::class, $msg);
    }

    /**
     * add or update all words to the database
     * @param import $imp the import object that includes the start time of the import
     * @param user_message $msg ok or the error message for the user with the suggested solution
     */
    private function save_words(user_message $msg, import $imp): void
    {
        $this->save_sandbox_list($imp, words::WORDS, $this->word_list(), word::class, $msg);
        // a unit or scaling word is part of the system phrases of the cached types api message
        if ($this->word_list()->has_preload_type()) {
            new db_cache(user::system())->del_types($msg);
        }
    }

    /**
     * add or update all verbs to the database
     * @param import $imp the import object that includes the start time of the import
     * @param user_message $msg ok or the error message for the user with the suggested solution
     */
    private function save_verbs(user_message $msg, import $imp): void
    {
        global $cfg;

        $vrb_per_sec = $cfg->get_by([words::VERBS, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC, $msg);

        $vrb_lst = $this->verb_list();
        if (!$vrb_lst->is_empty()) {
            $vrb_est = $vrb_lst->count() / $vrb_per_sec;
            $imp->step_start(msg_id::SAVE, verb::class, $vrb_lst->count(), $vrb_est);
            $vrb_lst->save($msg);
            $imp->step_end($vrb_lst->count(), $vrb_per_sec);
        }
    }

    /**
     * add or update all triples to the database
     * @param user_message $msg ok or the error message for the user with the suggested solution
     * @param import $imp the import object that includes the start time of the import
     * @param phrase_list $cache with the db words saved until now and filled up with the triples saved
     * @return bool true if everything has been fine
     */
    private function save_triples(user_message $msg, import $imp, phrase_list $cache): bool
    {
        global $cfg;

        $trp_per_sec = $cfg->get_by([words::TRIPLES, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);

        $trp_lst = $this->triple_list();
        if (!$trp_lst->is_empty()) {
            $trp_est = $trp_lst->count() / $trp_per_sec;
            $imp->step_start(msg_id::SAVE, triple::class, $trp_lst->count(), $trp_est);
            $trp_lst->save_with_cache($msg, $imp, $cache);
            $imp->step_end($trp_lst->count(), $trp_per_sec);

            // a symbol triple is part of the system phrases of the cached types api message
            if ($trp_lst->has_preload_verb()) {
                new db_cache(user::system())->del_types($msg);
            }

            // fill up the data_object list to prevent reloading the same triples again
            $this->triple_list()->fill_by_name($trp_lst, $msg, false, false);
        }
        return $msg->is_ok();
    }

    /**
     * add or update all sources to the database
     * @param import $imp the import object that includes the start time of the import
     * @param user_message $msg ok or the error message for the user with the suggested solution
     */
    private function save_sources(user_message $msg, import $imp): void
    {
        $this->save_sandbox_list($imp, words::SOURCES, $this->source_list(), source::class, $msg);
    }

    /**
     * add or update all formulas to the database
     * @param user_message $msg ok or the error message for the user with the suggested solution
     * @param import $imp the import object that includes the start time of the import
     * @param term_list $cache with the db words saved until now and filled up with the formulas saved
     */
    private function save_formulas(user_message $msg, import $imp, term_list $cache): void
    {
        global $cfg;

        $frm_per_sec = $cfg->get_by([words::FORMULAS, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);

        $frm_lst = $this->formula_list();
        if (!$frm_lst->is_empty()) {
            // to prevent that errors in some formulas lead to missing links in formulas that are fine
            // but to allow that nevertheless links can be saved with blocks of db insert statements
            $usr_msg_lnk = clone $msg;

            $frm_est = $frm_lst->count() / $frm_per_sec;
            $imp->step_start(msg_id::SAVE, formula::class, $frm_lst->count(), $frm_est);
            $msg->merge($frm_lst->save_with_cache($imp, $cache, $msg));
            $imp->step_end($frm_lst->count(), $frm_per_sec);
            // a formula can use another formula e.g. "increase" uses "this" and "prior" for the element refresh below
            $cache->merge_by_name($frm_lst->term_list());

            // update the reference table for fast calculation
            // TODO Prio 2 use fast element_list block save process
            foreach ($frm_lst->lst() as $frm) {
                if ($msg->is_ok() and !$frm->is_excluded()) {
                    $frm->generate_ref_text($cache, $msg);
                    if ($frm->id() <= 0) {
                        log_err('formula ' . $frm->dsp_id() . ' not saved because ' . $msg->all_message_text());
                    }
                    if ($frm->ref_text != null) {
                        $msg_elm = $msg->clone_reset();
                        if (!$frm->element_refresh($msg_elm, $cache)) {
                            // TODO Prio 3 the import intentionally tolerates first-try element refresh
                            //   failures, so $msg_elm is dropped instead of merged into $msg;
                            //   log the dropped messages as a warning so they are not lost for review
                            // TODO Prio 1 fix the stored reference text of e.g. formula "increase", which does not
                            //   match its expression ("{w227}=({f43}-{f45})/{f45}" with the missing terms f43, f45
                            //   and w227), so that the element refresh no longer fails and the formula is saved again
                            log_warning('formula element refresh failed for ' . $frm->dsp_id()
                                . ' and the messages are dropped because ' . $msg_elm->all_message_text());
                        }
                    }
                }
            }

            // assign the formula to the words and triple
            // TODO Prio 2 use fast formulas_link_list block save process
            foreach ($frm_lst->lst() as $frm) {
                if (!$frm->is_excluded()) {
                    $frm->save_links($usr_msg_lnk);
                }
            }

            $msg->merge($usr_msg_lnk);

            // fill up the data_object list to prevent reloading the same triples again
            $this->formula_list()->fill_by_name($frm_lst, $msg, false, false);
        }
    }

    /**
     * add or update all views to the database
     * @param user_message $msg ok or the error message for the user with the suggested solution
     * @param import $imp the import object that includes the start time of the import
     */
    private function save_views(user_message $msg, import $imp): void
    {
        // after the words and triples have been saved, because a view may be assigned to a term of another file
        $this->view_list()->set_term_links_by_db_name($msg);
        $this->save_sandbox_list($imp, words::VIEWS, $this->view_list(), view::class, $msg);
    }

    /**
     * add or update all pre-calculated results to the database
     * called after save_formulas so each result's formula reference already has its db id
     * @param user_message $msg ok or the error message for the user with the suggested solution
     * @param import $imp the import object that includes the start time of the import
     */
    private function save_results(user_message $msg, import $imp): void
    {
        global $cfg;

        $res_per_sec = $cfg->get_by([words::RESULTS, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);

        $res_lst = $this->result_list();
        if (!$res_lst->is_empty()) {
            $this->set_result_phrase_ids($msg);
            $res_est = $res_lst->count() / $res_per_sec;
            $imp->step_start(msg_id::SAVE, result::class, $res_lst->count(), $res_est);
            $res_lst->save($msg, $imp, $res_per_sec);
            $imp->step_end($res_lst->count(), $res_per_sec);
        }
    }

    /**
     * resolve the db phrase ids on each result's grp and src_grp phrase list and rebuild
     * the composite group ids — needed so result::save picks the right prime/main table
     * variant and the prepared statement name carries the correct "_pN" phrase-count suffix
     * (without this, a 4-phrase and a 1-phrase result would collide under the same name)
     *
     * @param user_message $msg warnings are added if a phrase name is missing from the dto
     */
    private function set_result_phrase_ids(user_message $msg): void
    {
        $phr_lst = $this->phrase_list();
        foreach ($this->result_list()->lst() as $res) {
            $this->resolve_phrase_list_ids($res->grp()->phrase_list(), $phr_lst, $msg);
            $res->set_grp($res->grp()->phrase_list()->get_grp_id($msg, false));
            if ($res->src_grp !== null) {
                $this->resolve_phrase_list_ids($res->src_grp->phrase_list(), $phr_lst, $msg);
                // an unresolved source phrase list yields no group; skip it with a
                // warning instead of passing null to the non-nullable set_src_grp
                $src_grp = $res->src_grp->phrase_list()->get_grp_id($msg, false);
                if ($src_grp !== null) {
                    $res->set_src_grp($src_grp);
                } else {
                    $msg->add_finding_with_vars(msg_id::IMPORT_RESULT_SOURCE_GROUP_MISSING, [
                        msg_id::VAR_GROUP => $res->grp()->dsp_id()
                    ]);
                }
            }
        }
    }

    /**
     * fill in any missing phrase id in $target by looking up its name in $resolved
     *
     * @param phrase_list $target the phrase list whose entries may still have id 0
     * @param phrase_list $resolved the dto's merged phrase list (words + triples already saved)
     * @param user_message $msg warning sink for the unresolvable case
     */
    private function resolve_phrase_list_ids(
        phrase_list  $target,
        phrase_list  $resolved,
        user_message $msg
    ): void
    {
        foreach ($target->lst() as $phr) {
            if ($phr->id() == 0) {
                if ($phr->name() == '') {
                    $msg->add(msg_id::PHRASE_ID_AND_NAME_MISSING_IN, [
                        msg_id::VAR_NAME => $phr->dsp_id()
                    ]);
                } else {
                    $phr_reloaded = $resolved->get_by_name($phr->name(), $msg);
                    $this->set_phrase_id($phr, $phr_reloaded, $msg);
                }
            }
        }
    }

    /**
     * add or update all components to the database
     * @param user_message $msg to collect the error message
     * @param import $imp the import object that includes the start time of the import
     * @return void ok or the error message for the user with the suggested solution
     */
    private function save_components(user_message $msg, import $imp): void
    {
        $this->save_sandbox_list($imp, words::COMPONENTS, $this->component_list(), component::class, $msg);

        // add the id of the components just added to the views
        if ($msg->is_ok()) {
            $cmp_lst = $this->component_list();
            foreach ($this->view_list()->lst() as $msk) {
                if ($msk->has_components()) {
                    foreach ($msk->cmp_lnk_lst->lst() as $lnk) {
                        $cmp = $lnk->get_component();
                        if ($cmp->id() == 0) {
                            if ($cmp->name() == '') {
                                $msg->add_warning_text('component id and name missing in ' . $cmp->dsp_id());
                            } else {
                                $cmp_reloaded = $cmp_lst->get_by_name($cmp->name(), $msg);
                                if ($cmp_reloaded == null) {
                                    $msg->add_warning_text('component id and name missing in ' . $cmp->dsp_id());
                                } else {
                                    $cmp->id = $cmp_reloaded->id();
                                    $lnk->set_component($cmp_reloaded);
                                }
                            }
                        }
                    }
                }
            }
        }

    }

    /**
     * add or update all objects from the list e.g. words or views to the database
     * @param import $imp the import object that includes the start time of the import
     * @param string $cfg_wrd the word name used to select the configuration values
     * @param sandbox_list_named|ip_range_list $sbx_lst the list of named sandbox objects that should be saved to the database
     * @param string $class the class name of the list objects e.g. words::SOURCES
     * @param user_message $msg ok or the error message for the user with the suggested solution
     */
    private function save_sandbox_list(
        import                           $imp,
        string                           $cfg_wrd,
        sandbox_list_named|ip_range_list $sbx_lst,
        string                           $class,
        user_message                     $msg
    ): void
    {
        global $cfg;

        $per_sec = $cfg->get_by([$cfg_wrd, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);

        if (!$sbx_lst->is_empty()) {
            $est = $sbx_lst->count() / $per_sec;
            $imp->step_start(msg_id::SAVE, $class, $sbx_lst->count(), $est);
            $sbx_lst->save($msg, $imp);
            if (!$msg->is_ok()) {
                $lib = new library();
                log_debug($lib->class_to_name($class) . 's not imported because ' . $msg->all_message_text());
            }
            $imp->step_end($sbx_lst->count(), $per_sec);
        }
    }

    /**
     * TODO Prio 2 add the missing lists and vars of the dto object
     * reports the difference to the given data object as human-readable messages
     * @param data_object $dto which might have some differences
     * @return user_message all differences as a human-readable text
     */
    function diff_msg(data_object $dto): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        $msg->merge($this->word_list()->diff_msg($dto->word_list()));
        $msg->merge($this->triple_list()->diff_msg($dto->triple_list()));
        $msg->merge($this->value_list()->diff_msg($dto->value_list()));
        return $msg;
    }

    /**
     * check if the term related to a formula is fine
     * and if not indicate a self reference by returning true
     *
     * @param formula $frm the formula that should be checked
     * @param term $trm either the from or to phrase of the triple
     * @param term_list $trm_lst the cache of all terms that are fine until now
     * @param user_message $msg all user messages of the import up to this check
     * @param bool $trp_self_ref the status to the self reference before this check
     * @return bool
     */
    private function check_formula_term(
        formula      $frm,
        term         $trm,
        term_list    $trm_lst,
        user_message $usr_msg,
        bool         $trp_self_ref
    ): bool
    {
        if ($trm->id() == 0) {
            if ($trm->name() == '') {
                $usr_msg->add_type_message($frm->dsp_id(), msg_id::PHRASE_MISSING_FROM->value);
            } else {
                $trm_reloaded = $trm_lst->get_by_name($trm->name(), $usr_msg);
                if ($trm_reloaded == null) {
                    $trp_self_ref = true;
                } else {
                    $this->set_term_id($trm, $trm_reloaded, $usr_msg);
                }
            }
        }
        return $trp_self_ref;
    }

    /**
     * set the missing id in the phrase based on the given database phrase
     * @param phrase $phr which might have a missing id
     * @param phrase|null $db_phr which might have the missing id
     * @param user_message $msg warning if something has been missing
     */
    private function set_phrase_id(phrase $phr, phrase|null $db_phr, user_message $msg): void
    {
        if ($phr->id() == 0) {
            if ($db_phr != null) {
                $phr->set_id($db_phr->id());
            } else {
                $msg->add(msg_id::DB_PHRASE_MISSING, [
                    msg_id::VAR_NAME => $phr->dsp_id()
                ]);
            }
        }
    }

    /**
     * set the missing id in the term based on the given database term
     * @param term $trm which might have a missing id
     * @param term|null $db_trm which might have the missing id
     * @param user_message $msg warning if something has been missing
     */
    private function set_term_id(term $trm, term|null $db_trm, user_message $msg): void
    {
        if ($trm->id() == 0) {
            if ($db_trm != null) {
                $trm->set_id($db_trm->id());
            } else {
                $msg->add(msg_id::DB_TERM_MISSING, [
                    msg_id::VAR_NAME => $trm->dsp_id()
                ]);
            }
        }
    }

}
