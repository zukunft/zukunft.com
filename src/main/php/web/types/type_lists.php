<?php

/*

    web/types/type_list.php - parent object for all preloaded types used in the html frontend
    -----------------------

    TODO Prio 2 move the global vars to vars within the cache
    TODO Prio 2 add a garbage collection
    TODO Prio 2 add a momory usage check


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

namespace Zukunft\ZukunftCom\main\php\web\types;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

// including of the child objects is deactivated to avoid loops in including and to keep this file,
// which the frontend init loads, free of the value and view chain (see web\helper\data_object)
//include_once html_paths::COMPONENT . 'component.php';
//include_once html_paths::FORMULA . 'formula.php';
//include_once html_paths::FORMULA . 'formula_list.php';
include_once html_paths::HTML . 'rest_call.php';
//include_once html_paths::PHRASE . 'phrase_list.php';
//include_once html_paths::REF . 'ref.php';
//include_once html_paths::REF . 'source.php';
include_once html_paths::SYSTEM . 'language.php';
include_once html_paths::TYPES . 'type_object.php';
include_once html_paths::TYPES . 'type_list.php';
include_once html_paths::TYPES . 'change_action_list.php';
include_once html_paths::TYPES . 'change_table_list.php';
include_once html_paths::TYPES . 'change_field_list.php';
include_once html_paths::TYPES . 'sys_log_level_list.php';
include_once html_paths::TYPES . 'sys_log_status_list.php';
include_once html_paths::TYPES . 'user_profile.php';
include_once html_paths::TYPES . 'job_type_list.php';
include_once html_paths::TYPES . 'job_status_list.php';
include_once html_paths::TYPES . 'language_list.php';
include_once html_paths::TYPES . 'language_form_list.php';
include_once html_paths::TYPES . 'share.php';
include_once html_paths::TYPES . 'protection.php';
include_once html_paths::TYPES . 'verbs.php';
include_once html_paths::TYPES . 'phrase_type_list.php';
include_once html_paths::TYPES . 'formula_type_list.php';
include_once html_paths::TYPES . 'formula_link_type_list.php';
include_once html_paths::TYPES . 'source_type_list.php';
include_once html_paths::TYPES . 'ref_type_list.php';
include_once html_paths::TYPES . 'view_type_list.php';
include_once html_paths::TYPES . 'view_style_list.php';
include_once html_paths::TYPES . 'view_link_type_list.php';
include_once html_paths::TYPES . 'view_relation_type_list.php';
include_once html_paths::TYPES . 'component_type_list.php';
include_once html_paths::TYPES . 'component_link_type_list.php';
include_once html_paths::TYPES . 'position_type_list.php';
//include_once html_paths::VERB . 'verb.php';
//include_once html_paths::VIEW . 'view.php';
//include_once html_paths::VIEW . 'view_list.php';
//include_once html_paths::WORD . 'triple.php';
//include_once html_paths::WORD . 'word.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'phrase_fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'source_fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'ref_fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'formula_fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'view_fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'component_fields.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\system\language;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list as formula_list_ui;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\view\view_list as view_list_ui;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\phrase_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class type_lists
{

    /*
     * object vars
     */

    public ?user_profile $usr_pro = null;
    public ?phrase_type_list $phr_typ = null;
    public ?formula_type_list $frm_typ = null;
    public ?formula_link_type_list $frm_lnk_typ = null;
    public ?view_type_list $msk_typ = null;
    public ?view_style_list $msk_sty = null;
    public ?view_link_type_list $msk_lnk_typ = null;
    public ?view_relation_type_list $mrl_typ = null;
    public ?component_type_list $cmp_typ = null;
    public ?component_link_type_list $cmp_lnk_typ = null;
    public ?position_type_list $pos_typ = null;
    public ?source_type_list $src_typ = null;
    public ?ref_type_list $ref_typ = null;
    public ?share $shr_typ = null;
    public ?protection $ptc_typ = null;
    public ?language_list $lan = null;
    public ?language_form_list $lan_for = null;
    public ?verbs $vrb = null;
    public ?sys_log_level_list $sys_log_lvl = null;
    public ?sys_log_status_list $sys_log_sta = null;
    public ?job_type_list $job_typ = null;
    public ?job_status_list $job_sta = null;
    public ?change_action_list $cng_act = null;
    public ?change_table_list $cng_tbl = null;
    public ?change_field_list $cng_fld = null;
    public ?view_list_ui $msk_sys = null;
    // the code id of each system view by its database id, because every link of a page reads one (url_var::view_code_id)
    private array $msk_code_ids = [];
    // the phrases of the initial cache load e.g. the symbol triples (see verbs::PRELOAD_VERBS)
    public ?phrase_list_ui $phr_sys = null;
    // the formulas that convert the measure units of the system phrases e.g. "kg" = "tonne" * 1000
    public ?formula_list_ui $frm_sys = null;


    /*
     * construct and map
     */

    // empty type lists need no message, so this class has no constructor;
    // a caller with an api json message fills the global html frontend type vars with
    // set_from_json($api_json, $msg), which reports the mapping problems


    /*
     * type list by class
     */

    /**
     * @return bool false if the backend has sent no phrase types e.g. to select the type of a word
     */
    function has_phrase_types(): bool
    {
        return $this->phr_typ !== null;
    }

    /**
     * get the type list related to a given object class
     * similar to cfg type_list::class_to_type_object but returning the cached frontend type list
     * e.g. the phrase type list for a word or triple
     *
     * @param string $class the class name of the object whose type list is requested e.g. word::class
     * @return type_list|null the matching type list or null if the object has no type list
     */
    function class_to_type_list(string $class): ?type_list
    {
        // matched with is_a, because the class of the page that shows an object may extend the
        // object class (e.g. component_exe extends component) and then names the same type list;
        // '::class' is a compile time string, so this needs none of the object classes to be
        // loaded, which the include list above cannot do without a circular include
        return match (true) {
            is_a($class, word_ui::class, true), is_a($class, triple::class, true) => $this->phr_typ,
            is_a($class, source::class, true) => $this->src_typ,
            is_a($class, ref::class, true) => $this->ref_typ,
            is_a($class, formula::class, true) => $this->frm_typ,
            is_a($class, view::class, true) => $this->msk_typ,
            is_a($class, component::class, true) => $this->cmp_typ,
            default => null,
        };
    }

    /**
     * map a type-id db field name to its preloaded type list so a caller can show the type name instead of the id
     * e.g. the share field to the share type list for the confirm-change preview
     *
     * @param string $db_fld the database field name e.g. fields::FLD_SHARE
     * @return type_list|null the matching type list or null if the field does not carry a type id
     */
    function field_to_type_list(string $db_fld): ?type_list
    {
        $result = match ($db_fld) {
            fields::FLD_SHARE => $this->shr_typ,
            fields::FLD_PROTECT => $this->ptc_typ,
            fields::FLD_STYLE => $this->msk_sty,
            phrase_fields::FLD_TYPE => $this->phr_typ,
            source_fields::FLD_TYPE => $this->src_typ,
            ref_fields::FLD_TYPE => $this->ref_typ,
            formula_fields::FLD_TYPE => $this->frm_typ,
            view_fields::FLD_TYPE => $this->msk_typ,
            component_fields::FLD_TYPE => $this->cmp_typ,
            default => null,
        };
        return $result;
    }

    /**
     * map a type-id url var key to its preloaded type list, used by the change preview of an object
     * that has no db field order yet (see ui_preview::change_rows), so that a confirm view shows the
     * type name instead of the raw id for every object; the generic url_var::TYPE is not listed,
     * because the same key carries the phrase, source, ref, formula, view and component type and
     * without the object the type list cannot be told apart
     *
     * @param string $url_key the url var short key e.g. url_var::SHARE
     * @return type_list|null the matching type list or null if the key does not carry a type id
     */
    function url_key_to_type_list(string $url_key): ?type_list
    {
        $result = match ($url_key) {
            url_var::SHARE => $this->shr_typ,
            url_var::PROTECTION => $this->ptc_typ,
            url_var::STYLE => $this->msk_sty,
            url_var::PHRASE_TYPE => $this->phr_typ,
            url_var::SOURCE_TYPE => $this->src_typ,
            url_var::REF_TYPE => $this->ref_typ,
            url_var::FORMULA_TYPE => $this->frm_typ,
            url_var::VIEW_TYPE => $this->msk_typ,
            url_var::COMPONENT_TYPE => $this->cmp_typ,
            url_var::POSITION_TYPE => $this->pos_typ,
            url_var::LINK_TYPE => $this->cmp_lnk_typ,
            default => null,
        };
        return $result;
    }

    /**
     * the preloaded phrase types of the request cache
     *
     * guarded and static, because a render before the type cache has been loaded would otherwise
     * end in an uncaught fatal on $ui_sys->typ_lst_cache->phr_typ, and a fatal prevents the three
     * duties of error handling: the sys_log entry, the admin info and the user message
     *
     * @param user_message $msg to report the missing cache
     * @return phrase_type_list|null the cached phrase types or null if the cache is not loaded
     */
    static function phrase_types(user_message $msg): ?phrase_type_list
    {
        global $ui_sys;

        $result = $ui_sys?->typ_lst_cache?->phr_typ;
        if ($result == null) {
            log_err_msg_ui('the type cache is missing to read a phrase type', $msg);
        }
        return $result;
    }


    /*
     * set and get
     */

    /**
     * set the vars of this frontend object bases on the api message
     * @param string $json_api_msg an api json message as a string
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if everything is set
     */
    function set_from_json(string $json_api_msg, user_message $msg): bool
    {
        $ctrl = new api();
        $result = false;
        $json_array = rest_call::json_of_message($json_api_msg, self::class, $msg);
        if ($json_array === []) {
            $msg->add(msg_id::API_MESSAGE_EMPTY, [
                msg_id::VAR_REQUEST => 'type_lists'
            ]);
        } elseif ($json_array !== null) {
            $type_lists_json = $ctrl->check_api_msg($json_array, json_fields::BODY);
            $result = $this->set_from_json_array($type_lists_json, $msg);
        }
        return $result;
    }

    /**
     * set the vars of this log html object bases on the api json array
     * @param array $json_array an api json message
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true is all is set without isse
     */
    function set_from_json_array(array $json_array, user_message $msg): bool
    {
        if (array_key_exists(api::JSON_LIST_USER_PROFILES, $json_array)) {
            $this->set_user_profiles($json_array[api::JSON_LIST_USER_PROFILES], $msg);
        } else {
            $msg->add_error_text('Mandatory user profiles missing in API JSON ' . json_encode($json_array));
            $this->set_user_profiles([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_PHRASE_TYPES, $json_array)) {
            $this->set_phrase_types($json_array[api::JSON_LIST_PHRASE_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory phrase_types missing in API JSON ' . json_encode($json_array));
            $this->set_phrase_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_FORMULA_TYPES, $json_array)) {
            $this->set_formula_types($json_array[api::JSON_LIST_FORMULA_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory formula_types missing in API JSON ' . json_encode($json_array));
            $this->set_formula_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_FORMULA_LINK_TYPES, $json_array)) {
            $this->set_formula_link_types($json_array[api::JSON_LIST_FORMULA_LINK_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory formula_link_types missing in API JSON ' . json_encode($json_array));
            $this->set_formula_link_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_VIEW_TYPES, $json_array)) {
            $this->set_view_types($json_array[api::JSON_LIST_VIEW_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory view_types missing in API JSON ' . json_encode($json_array));
            $this->set_view_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_VIEW_STYLES, $json_array)) {
            $this->set_view_styles($json_array[api::JSON_LIST_VIEW_STYLES], $msg);
        } else {
            $msg->add_error_text('Mandatory view_styles missing in API JSON ' . json_encode($json_array));
            $this->set_view_styles([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_VIEW_LINK_TYPES, $json_array)) {
            $this->set_view_link_types($json_array[api::JSON_LIST_VIEW_LINK_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory view_link_types missing in API JSON ' . json_encode($json_array));
            $this->set_view_link_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_VIEW_RELATION_TYPES, $json_array)) {
            $this->set_view_relation_types($json_array[api::JSON_LIST_VIEW_RELATION_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory view_relation_types missing in API JSON ' . json_encode($json_array));
            $this->set_view_relation_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_COMPONENT_TYPES, $json_array)) {
            $this->set_component_types($json_array[api::JSON_LIST_COMPONENT_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory component_types missing in API JSON ' . json_encode($json_array));
            $this->set_component_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_COMPONENT_LINK_TYPES, $json_array)) {
            $this->set_component_link_types($json_array[api::JSON_LIST_COMPONENT_LINK_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory component_link_types missing in API JSON ' . json_encode($json_array));
            $this->set_component_link_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_COMPONENT_POSITION_TYPES, $json_array)) {
            $this->set_position_types($json_array[api::JSON_LIST_COMPONENT_POSITION_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory position_types missing in API JSON ' . json_encode($json_array));
            $this->set_position_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_SOURCE_TYPES, $json_array)) {
            $this->set_source_types($json_array[api::JSON_LIST_SOURCE_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory source_types missing in API JSON ' . json_encode($json_array));
            $this->set_source_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_REF_TYPES, $json_array)) {
            $this->set_ref_types($json_array[api::JSON_LIST_REF_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory ref_types missing in API JSON ' . json_encode($json_array));
            $this->set_ref_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_SHARE_TYPES, $json_array)) {
            $this->set_share_types($json_array[api::JSON_LIST_SHARE_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory share_types missing in API JSON ' . json_encode($json_array));
            $this->set_share_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_PROTECTION_TYPES, $json_array)) {
            $this->set_protection_types($json_array[api::JSON_LIST_PROTECTION_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory protection_types missing in API JSON ' . json_encode($json_array));
            $this->set_protection_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_LANGUAGES, $json_array)) {
            $this->set_languages($json_array[api::JSON_LIST_LANGUAGES], $msg);
        } else {
            $msg->add_error_text('Mandatory languages missing in API JSON ' . json_encode($json_array));
            $this->set_languages([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_LANGUAGE_FORMS, $json_array)) {
            $this->set_language_forms($json_array[api::JSON_LIST_LANGUAGE_FORMS], $msg);
        } else {
            $msg->add_error_text('Mandatory language_forms missing in API JSON ' . json_encode($json_array));
            $this->set_language_forms([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_VERBS, $json_array)) {
            $this->set_verbs($json_array[api::JSON_LIST_VERBS], $msg);
        } else {
            $msg->add_error_text('Mandatory verbs missing in API JSON ' . json_encode($json_array));
            $this->set_verbs([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_SYSTEM_VIEWS, $json_array)) {
            $this->set_system_views($json_array[api::JSON_LIST_SYSTEM_VIEWS], $msg);
        } else {
            //$usr_msg->add_error_text('Mandatory system_views missing in API JSON ' . json_encode($json_array));
            $this->set_system_views([], $msg);
        }
        // a pod without any symbol or alias triple sends no phrases, so an empty list is normal
        // and only means that no number shows a symbol (see web\phrase::symbol_name)
        if (array_key_exists(api::JSON_LIST_SYSTEM_PHRASES, $json_array)) {
            $this->set_system_phrases($json_array[api::JSON_LIST_SYSTEM_PHRASES]);
        } else {
            $this->set_system_phrases([]);
        }
        // a pod without unit conversions sends no formulas, so every number keeps its unit
        if (array_key_exists(api::JSON_LIST_SYSTEM_FORMULAS, $json_array)) {
            $this->set_system_formulas($json_array[api::JSON_LIST_SYSTEM_FORMULAS]);
        } else {
            $this->set_system_formulas([]);
        }
        if (array_key_exists(api::JSON_LIST_SYS_LOG_LEVELS, $json_array)) {
            $this->set_sys_log_levels($json_array[api::JSON_LIST_SYS_LOG_LEVELS], $msg);
        } else {
            $msg->add_error_text('Mandatory sys_log_levels missing in API JSON ' . json_encode($json_array));
            $this->set_sys_log_levels([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_SYS_LOG_STATUUS, $json_array)) {
            $this->set_sys_log_statuum($json_array[api::JSON_LIST_SYS_LOG_STATUUS], $msg);
        } else {
            $msg->add_error_text('Mandatory sys_log_statuum missing in API JSON ' . json_encode($json_array));
            $this->set_sys_log_statuum([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_JOB_TYPES, $json_array)) {
            $this->set_job_types($json_array[api::JSON_LIST_JOB_TYPES], $msg);
        } else {
            $msg->add_error_text('Mandatory job_types missing in API JSON ' . json_encode($json_array));
            $this->set_job_types([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_JOB_STATUUS, $json_array)) {
            $this->set_job_statuum($json_array[api::JSON_LIST_JOB_STATUUS], $msg);
        } else {
            $msg->add_error_text('Mandatory job_statuum missing in API JSON ' . json_encode($json_array));
            $this->set_job_statuum([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_CHANGE_LOG_ACTIONS, $json_array)) {
            $this->set_change_action_list($json_array[api::JSON_LIST_CHANGE_LOG_ACTIONS], $msg);
        } else {
            $msg->add_error_text('Mandatory change_action_list missing in API JSON ' . json_encode($json_array));
            $this->set_change_action_list([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_CHANGE_LOG_TABLES, $json_array)) {
            $this->set_change_table_list($json_array[api::JSON_LIST_CHANGE_LOG_TABLES], $msg);
        } else {
            $msg->add_error_text('Mandatory change_table_list missing in API JSON ' . json_encode($json_array));
            $this->set_change_table_list([], $msg);
        }
        if (array_key_exists(api::JSON_LIST_CHANGE_LOG_FIELDS, $json_array)) {
            $this->set_change_field_list($json_array[api::JSON_LIST_CHANGE_LOG_FIELDS], $msg);
        } else {
            $msg->add_error_text('Mandatory change_field_list missing in API JSON ' . json_encode($json_array));
            $this->set_change_field_list([], $msg);
        }
        return $msg->is_ok();
    }

    function set_user_profiles(?array $json_array, user_message $msg): void
    {
        $this->usr_pro = new user_profile();
        $this->usr_pro->set_from_json_array($json_array, $msg);
    }

    function set_phrase_types(?array $json_array, user_message $msg): void
    {
        $this->phr_typ = new phrase_type_list();
        $this->phr_typ->set_from_json_array($json_array, $msg);
    }

    function set_formula_types(?array $json_array, user_message $msg): void
    {
        $this->frm_typ = new formula_type_list();
        $this->frm_typ->set_from_json_array($json_array, $msg);
    }

    function set_formula_link_types(?array $json_array, user_message $msg): void
    {
        $this->frm_lnk_typ = new formula_link_type_list();
        $this->frm_lnk_typ->set_from_json_array($json_array, $msg);
    }

    function set_view_types(?array $json_array, user_message $msg): void
    {
        $this->msk_typ = new view_type_list();
        $this->msk_typ->set_from_json_array($json_array, $msg);
    }

    function set_view_styles(?array $json_array, user_message $msg): void
    {
        $this->msk_sty = new view_style_list();
        $this->msk_sty->set_from_json_array($json_array, $msg);
    }

    function set_view_link_types(?array $json_array, user_message $msg): void
    {
        $this->msk_lnk_typ = new view_link_type_list();
        $this->msk_lnk_typ->set_from_json_array($json_array, $msg);
    }

    function set_view_relation_types(?array $json_array, user_message $msg): void
    {
        $this->mrl_typ = new view_relation_type_list();
        $this->mrl_typ->set_from_json_array($json_array, $msg);
    }

    function set_component_types(?array $json_array, user_message $msg): void
    {
        $this->cmp_typ = new component_type_list();
        $this->cmp_typ->set_from_json_array($json_array, $msg);
    }

    function set_component_link_types(?array $json_array, user_message $msg): void
    {
        $this->cmp_lnk_typ = new component_link_type_list();
        $this->cmp_lnk_typ->set_from_json_array($json_array, $msg);
    }

    function set_position_types(?array $json_array, user_message $msg): void
    {
        $this->pos_typ = new position_type_list();
        $this->pos_typ->set_from_json_array($json_array, $msg);
    }

    function set_source_types(?array $json_array, user_message $msg): void
    {
        $this->src_typ = new source_type_list();
        $this->src_typ->set_from_json_array($json_array, $msg);
    }

    function set_ref_types(?array $json_array, user_message $msg): void
    {
        $this->ref_typ = new ref_type_list();
        $this->ref_typ->set_from_json_array($json_array, $msg, ref_type::class);
    }

    function set_share_types(?array $json_array, user_message $msg): void
    {
        $this->shr_typ = new share();
        $this->shr_typ->set_from_json_array($json_array, $msg);
    }

    function set_protection_types(?array $json_array, user_message $msg): void
    {
        $this->ptc_typ = new protection();
        $this->ptc_typ->set_from_json_array($json_array, $msg);
    }

    function set_languages(?array $json_array, user_message $msg): void
    {
        $this->lan = new language_list();
        $this->lan->set_from_json_array($json_array, $msg, language::class);
    }

    function set_language_forms(?array $json_array, user_message $msg): void
    {
        $this->lan_for = new language_form_list();
        $this->lan_for->set_from_json_array($json_array, $msg);
    }

    function set_verbs(?array $json_array, user_message $msg): void
    {
        $this->vrb = new verbs();
        $this->vrb->set_from_json_array($json_array, $msg, verb::class);
    }

    function set_sys_log_levels(?array $json_array, user_message $msg): void
    {
        $this->sys_log_lvl = new sys_log_level_list();
        $this->sys_log_lvl->set_from_json_array($json_array, $msg);
    }

    function set_sys_log_statuum(?array $json_array, user_message $msg): void
    {
        $this->sys_log_sta = new sys_log_status_list();
        $this->sys_log_sta->set_from_json_array($json_array, $msg);
    }

    function set_job_types(?array $json_array, user_message $msg): void
    {
        $this->job_typ = new job_type_list();
        $this->job_typ->set_from_json_array($json_array, $msg);
    }

    function set_job_statuum(?array $json_array, user_message $msg): void
    {
        $this->job_sta = new job_status_list();
        $this->job_sta->set_from_json_array($json_array, $msg);
    }

    function set_change_action_list(?array $json_array, user_message $msg): void
    {
        $this->cng_act = new change_action_list();
        $this->cng_act->set_from_json_array($json_array, $msg);
    }

    function set_change_table_list(?array $json_array, user_message $msg): void
    {
        $this->cng_tbl = new change_table_list();
        $this->cng_tbl->set_from_json_array($json_array, $msg);
    }

    function set_change_field_list(?array $json_array, user_message $msg): void
    {
        $this->cng_fld = new change_field_list();
        $this->cng_fld->set_from_json_array($json_array, $msg);
    }

    function set_system_views(?array $json_array = null): void
    {
        $this->msk_sys = new view_list_ui();
        $this->msk_sys->api_mapper($json_array);
        $this->msk_code_ids = array_column($json_array ?? [], json_fields::CODE_ID, json_fields::ID);
    }

    /**
     * @return array the code id of each system view by its database id on this pod, empty if the views are not loaded
     */
    function view_code_ids(): array
    {
        return $this->msk_code_ids;
    }

    /**
     * set the phrases that the frontend needs on every page e.g. the triple "% is symbol for
     * percent", which tells the value display what to show behind the number
     *
     * @param array|null $json_array the phrase part of the initial cache api message
     */
    function set_system_phrases(?array $json_array = null): void
    {
        $this->phr_sys = new phrase_list_ui();
        if ($json_array != null) {
            $this->phr_sys->api_mapper($json_array);
        }
    }

    /**
     * set the formulas that convert the measure units of the system phrases e.g. "scale tonne to kg"
     *
     * @param array $json_array the formula part of the initial cache api message
     */
    function set_system_formulas(array $json_array): void
    {
        $this->frm_sys = new formula_list_ui();
        if ($json_array != []) {
            $this->frm_sys->api_mapper($json_array);
        }
    }

    /**
     * the system views are filled once per request by set_system_views, but a request that could
     * not read them (e.g. an api call that failed) must report the missing cache instead of a
     * fatal, so the cache is asked null safe and the caller decides what to do without the view
     */
    function get_view_by_id(int $id): ?view
    {
        return $this->msk_sys?->get($id);
    }

    function get_view(string $code_id): ?view
    {
        return $this->msk_sys?->get_by_code_id($code_id);
    }

    /**
     * the components are cached as part of the system views, so a component is found by the
     * view that uses it; a component that no view uses is not in the cache and returns null
     *
     * @param int|null $id the database id of the wanted component or null if the field is not set
     * @return component|null the component of the request cache or null if it is not cached
     */
    function get_component_by_id(?int $id): ?component
    {
        $result = null;
        if ($id != null and $this->msk_sys != null) {
            foreach ($this->msk_sys->lst() as $msk) {
                foreach ($msk->get_component_list()->lst() as $cmp) {
                    if ($cmp->id() == $id) {
                        $result = $cmp;
                    }
                }
            }
        }
        return $result;
    }

    function get_html(string $code_id, user_message $msg): string
    {
        $result = '';
        $msk = $this->get_view($code_id);
        if ($msk == null) {
            log_err_msg_ui('the system view "' . $code_id . '" is missing in the frontend cache', $msg);
        } else {
            $result = $msk->show(new word_ui(), $msg);
        }
        return $result;
    }

    function log_err(string $msg): void
    {
        echo $msg;
    }


}