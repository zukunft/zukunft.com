<?php

/*

    web/sandbox/db_object.php - the superclass for the html frontend of database objects
    -------------------------

    This superclass should be used by the classes word_ui, formula_ui, ... to enable user-specific values and links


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

namespace Zukunft\ZukunftCom\main\php\web\sandbox;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::API_OBJECT . 'api_message.php';
// the backend value of add_via_api, whose phrases are checked before its save
include_once html_paths::MODEL_VALUE . 'value_base.php';
// included by MapObject.php
//include_once html_paths::COMPONENT . 'component_list.php';
//include_once html_paths::FORMULA . 'formula_list.php';
//include_once html_paths::TYPES . 'type_lists.php';
//include_once html_paths::REF . 'source_list.php';
//include_once html_paths::REF . 'ref_list.php';
//include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::CONST . 'icons.php';
include_once html_paths::TYPES . 'type_list.php';
include_once html_paths::HTML . 'button.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'rest_call.php';
include_once html_paths::HTML . 'styles.php';
//include_once html_paths::PHRASE . 'phrase.php';
//include_once html_paths::PHRASE . 'phrase_list.php';
//include_once html_paths::PHRASE . 'term.php';
//include_once html_paths::USER . 'user.php';
include_once html_paths::USER . 'user_message.php';
//include_once html_paths::RESULT . 'result_list.php';
//include_once html_paths::VALUE . 'value_list.php';
//include_once html_paths::VIEW . 'view_list.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_HELPER . 'TextIdObject.php';
include_once html_paths::SHARED_HELPER . 'MapObject.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED_ENUM . 'languages.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'library.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\api\api_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\component\component_list;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\button;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase as phrase_ui;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\phrase\term as term_ui;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\result\result_list;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\MapObject;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use DateTime;

class db_object extends TextIdObject
{

    /*
     * const
     */

    // the code ids of the fallback crud views that are expected to be overwritten by the child objects;
    // html_base::view_for_url turns them in a url into the view id of this pod
    const string VIEW_ADD = views::WORD_ADD_DETAIL;
    const string VIEW_EDIT = views::WORD_EDIT;
    const string VIEW_DEL = views::WORD_DEL;

    // the fallback crud message id that are expected to be overwritten by the child objects
    const msg_id MSG_ADD = msg_id::WORD_ADD;
    const msg_id MSG_EDIT = msg_id::WORD_EDIT;
    const msg_id MSG_DEL = msg_id::WORD_DEL;


    /*
     * object vars
     */

    // fields for the backend link
    public int|string $id = 0; // the database id of the object, which is the same as the related database object in the backend

    // the '8'-prefixed opening db values from the url keyed by the unprefixed url var, captured on
    // url_mapper so that a re-render of the edit view (e.g. after a save error) keeps the original db
    // snapshot for the change compare instead of regenerating it from the just changed value
    public array $pre_values = [];

    // the unprefixed url vars of the fields that the form has opened with a value and sends empty,
    // because an empty object var can also be a field that the url does not carry (see url_mapper)
    private array $cleared_vars = [];


    /*
     * construct and map
     */

    /**
     * TODO Prio 1 remove $api_json because the user_message parameter cannot be returned
     * the html display object are always filled base on the api message
     * @param string|null $api_json the api message to set all object vars
     */
    function __construct(?string $api_json = null)
    {
        $msg = new user_message(); // not reported: a buffer of this constructor, see the TODO above to take the caller's
        parent::__construct();
        if ($api_json != null) {
            $this->set_from_json($api_json, $msg);
        }
    }

    /**
     * TODO Prio 2 rename to api mapper (but only for the frontend)
     * set the vars of this object bases on the url array
     * public because it is reused e.g. by the phrase group display object
     * @param array $url_array an array based on $_GET from a form submit
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto the cache as a parameter to be able to simulate test conditions
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function url_mapper(array $url_array, user_message $msg, data_object|null $dto = null): user_message
    {
        // keep the '8'-prefixed opening db values so the edit view, when re-rendered after a save
        // error, re-emits the original db snapshot instead of the just changed value (see url_var::PRE)
        foreach ($url_array as $key => $val) {
            if (str_starts_with($key, url_var::PRE)) {
                $url_key = substr($key, strlen(url_var::PRE));
                $this->pre_values[$url_key] = $val;
                if ($val != '' and ($url_array[$url_key] ?? null) === '') {
                    $this->cleared_vars[] = $url_key;
                }
            }
        }
        if (!$this->url_is_add_action($url_array)) {
            // if the request is to add an object ignore the id
            if (array_key_exists(url_var::ID, $url_array)) {
                $this->set_id($url_array[url_var::ID]);
            } else {
                $this->set_id(0);
                // a delete by name gets its id from the name (see frontend::action_crud)
                $is_del_by_name = (($url_array[url_var::ACTION] ?? '') == url_var::CRUD_DELETE
                    and ($url_array[url_var::NAME] ?? '') != '');
                if (!$is_del_by_name and $this->url_is_change_action($url_array)) {
                    $url_txt = json_encode(url_var::without_secrets($url_array));
                    $msg->add_error_text('Mandatory field id missing in form url array ' . $url_txt);
                }
            }
        }
        return $msg;
    }

    /**
     * check a field before it is mapped to a number and report a value that is not a number
     * @param array $fields the url or api json array
     * @param string|int $key the key of the field to check e.g. url_var::PHRASE
     * @param user_message $msg to report a rejected value; a missing or empty value is not reported
     * @return bool true if the field can be mapped to a number
     */
    protected function has_number(array $fields, string|int $key, user_message $msg): bool
    {
        $val = $fields[$key] ?? null;
        $result = is_numeric($val);
        if (!$result) {
            $this->report_rejected(msg_id::URL_VALUE_NOT_NUMERIC, $key, $val, $msg);
        }
        return $result;
    }

    /**
     * check a field before it is mapped to a text and report a value that is not a text e.g. a list
     * @param array $fields the url or api json array
     * @param string|int $key the key of the field to check e.g. url_var::DESCRIPTION
     * @param user_message $msg to report a rejected value; a missing or empty value is not reported
     * @return bool true if the field can be mapped to a text
     */
    protected function has_text(array $fields, string|int $key, user_message $msg): bool
    {
        $val = $fields[$key] ?? null;
        $result = is_scalar($val);
        if (!$result) {
            $this->report_rejected(msg_id::URL_VALUE_FORMAT_UNEXPECTED, $key, $val, $msg);
        }
        return $result;
    }

    /**
     * check a field before it is mapped to an object and report a value that is not an array
     * @param array $fields the url or api json array
     * @param string|int $key the key of the field to check e.g. json_fields::PHRASE
     * @param user_message $msg to report a rejected value; a missing or empty value is not reported
     * @return bool true if the field can be mapped to an object or a list
     */
    protected function has_array(array $fields, string|int $key, user_message $msg): bool
    {
        $val = $fields[$key] ?? null;
        $result = is_array($val);
        if (!$result) {
            $this->report_rejected(msg_id::URL_VALUE_FORMAT_UNEXPECTED, $key, $val, $msg);
        }
        return $result;
    }

    /**
     * @param msg_id $msg_id the reason of the rejection
     * @param string|int $key the key of the rejected field
     * @param mixed $val the rejected value
     * @param user_message $msg to add the reason, but only if the value is not empty
     * @return void
     */
    private function report_rejected(msg_id $msg_id, string|int $key, mixed $val, user_message $msg): void
    {
        if ($val != null) {
            $val_txt = is_array($val) ? json_encode($val) : (string)$val;
            $msg->add($msg_id, [msg_id::VAR_VALUE => $val_txt, msg_id::VAR_FIELD_NAME => $key]);
        }
    }

    /**
     * the '8'-prefixed opening db value of a field captured from the url on url_mapper, used by the
     * selectors to re-emit the original db snapshot when the edit view is re-rendered after a save error
     *
     * @param string $url_key the unprefixed url var of the field e.g. url_var::PHRASE_TYPE
     * @return string|null the opening db value or null if the url carried no '8'-prefixed value for it
     */
    function pre_value(string $url_key): ?string
    {
        return $this->pre_values[$url_key] ?? null;
    }

    /**
     * @param string $url_key the unprefixed url var of the field e.g. url_var::NAME
     * @return bool true if the user has emptied the field in the form
     */
    function is_cleared(string $url_key): bool
    {
        return in_array($url_key, $this->cleared_vars, true);
    }

    /**
     * check the entered data of a pending change before the confirm view is shown so the user
     * gets an orange warning on the edit view (e.g. for an empty name) instead of confirming an
     * invalid change; the base object has no required input, so it reports the input as valid
     *
     * @param user_message $msg to enrich with a warning per invalid field
     * @param string $action the crud action of the change (e.g. url_var::CRUD_DELETE) used to
     *                       skip checks that do not apply, e.g. an empty name when deleting
     * @param array $url_array the pending change url (new values and their '8'-prefixed old values)
     *                         so a check can tell whether a permission-gated field actually changed
     * @return bool true if the entered data can be confirmed
     */
    function input_valid(user_message $msg, string $action = '', array $url_array = []): bool
    {
        return true;
    }

    /**
     * @param array $url_array the url of the request
     * @return bool true if the url creates a new object, which therefore has no id yet: the create action
     *              or an add view e.g. the add value view that the add icon of a page opens without the action
     */
    function url_is_add_action(array $url_array): bool
    {
        // an explicit crud action overrules the mask, because e.g. the delete of a just added object
        // is posted with the add mask of the object (see frontend::action_crud); a user reaction
        // like save names no operation, so there the add mask decides
        $action = $url_array[url_var::ACTION] ?? '';
        if (in_array($action, url_var::CRUD_ACTIONS)) {
            $is_add = ($action == url_var::CRUD_CREATE);
        } else {
            $msk_code_id = url_var::view_code_id($url_array[url_var::MASK] ?? 0);
            $is_add = in_array($msk_code_id, views::ADD_MASKS_CODE_IDS, true);
        }
        return $is_add;
    }

    /**
     * an existing object is named by its id, so only its change or delete needs the id, whereas e.g. the
     * signup or the page of a just entered object shows an object without id
     *
     * @param array $url_array the parsed url with the crud action or the mask of the view
     * @return bool true if the url changes or deletes an object of the database
     */
    function url_is_change_action(array $url_array): bool
    {
        // like for the add an explicit crud action overrules the mask
        $action = $url_array[url_var::ACTION] ?? '';
        if (in_array($action, url_var::CRUD_ACTIONS)) {
            $is_chg = ($action == url_var::CRUD_UPDATE or $action == url_var::CRUD_DELETE);
        } else {
            $msk_code_id = url_var::view_code_id($url_array[url_var::MASK] ?? 0);
            $is_chg = in_array($msk_code_id, views::EDIT_DEL_MASKS_CODE_IDS, true);
        }
        return $is_chg;
    }

    /**
     * the inverse of url_mapper: the url parameters that represent this object's database values,
     * e.g. to build the url array of an edit form submission in a test without hard-coding the keys;
     * each child extends the array with its own fields via parent::to_url_array($msg)
     *
     * @return array the url var keyed array of this object's values
     */
    function to_url_array(user_message $msg): array
    {
        return [url_var::ID => $this->id()];
    }

    /**
     * the ordered database field names of this object, e.g. word_fields::ALL_NAMES
     * used to show the pending field changes in the confirm preview in the database order
     * expected to be overwritten by each sandbox child that has its own field order
     *
     * an object that names its editable fields but no order uses them in the order of that map,
     * so that the confirm preview shows the editable fields of e.g. a formula link instead of
     * every url key, which would include the ids of the linked objects (see ui_preview::change_rows)
     *
     * @return array the ordered db field names, or an empty array if the object has no field order
     */
    function sandbox_fld_order(): array
    {
        return array_keys($this->db_fld_to_url());
    }

    /**
     * map each user-editable database field name to the url var short key that carries it in the edit url
     * expected to be overwritten by each sandbox child that has user-editable fields
     *
     * @return array db field name => url var key, or an empty array if the object has no editable url fields
     */
    function db_fld_to_url(): array
    {
        return [];
    }

    /**
     * the url of the confirm page of the edit view of this object that changes one field: the field
     * is set to the given new value and the given old value is the '8'-prefixed opening value, so
     * that the confirm page shows exactly this one pending change; the other entries of the given
     * url are kept, so the confirm submit never resets another field
     *
     * shared by the undo and apply icons of the 'my' and 'others' tabs (ui_preview) and the undo
     * icon of the all user overwrites column of the user page (change_log_named)
     *
     * the confirm page is in the language of the values and not of the page, because update() saves a
     * text as the translation of the language of the confirm page
     *
     * @param string $fld the db field name of the field to change
     * @param string $new_val the value that confirming the change saves for the session user
     * @param string $old_val the '8'-prefixed opening value shown as the current value
     * @param array $url_array the parsed url of the current page that is carried into the link
     * @param string $lan the code id of the language of the values e.g. "de"
     * @return string the url of the confirm page or an empty string if this object has no edit view
     *                or no url var for the given field
     */
    function field_change_confirm_url(
        string $fld,
        string $new_val,
        string $old_val,
        array  $url_array = [],
        string $lan = languages::DEFAULT
    ): string
    {
        $result = '';
        $fld_var = $this->db_fld_to_url()[$fld] ?? '';
        // not every class has an edit view, so guard the const to avoid a fatal
        if ($fld_var != '' and $this->has_db_id() and defined($this::class . '::VIEW_EDIT')) {
            // keep all entries of the current url except the entry (and the '8'-prefixed opening
            // value) of the field to change, which is replaced by the given values below
            $url_pars = $url_array;
            unset($url_pars[$fld_var]);
            unset($url_pars[url_var::PRE . $fld_var]);
            // array_merge would renumber the keys with only digits e.g. the old value of excluded
            $url_pars = array_replace($url_pars, [
                url_var::MASK => html_base::view_for_url($this::VIEW_EDIT),
                url_var::ID => $this->id(),
                $fld_var => $new_val,
                url_var::PRE . $fld_var => $old_val,
                url_var::STEP => url_var::STEP_CONFIRM,
            ]);
            // the link of a page in the same language gets it from html_base::ref
            if (html_base::page_language() != $lan) {
                $url_pars[url_var::LANGUAGE] = $lan;
            }
            $result = api::MAIN_SCRIPT . '?' . http_build_query($url_pars);
        }
        return $result;
    }

    /**
     * the url of the default page of this object e.g. to link the name of the changed object in
     * the all user overwrites column of the user page to the object itself
     *
     * the default view is derived from the edit view, because a frontend class names its crud
     * views but not its default view (see views::change_to_show)
     *
     * @return string the url of the default page or an empty string if this object has no own view
     */
    function default_page_url(): string
    {
        $result = '';
        // not every class has an edit view, so guard the const to avoid a fatal
        if ($this->has_db_id() and defined($this::class . '::VIEW_EDIT')) {
            $msk_code_id = new views()->change_to_show($this::VIEW_EDIT);
            // a class without an own default view would send the user to the start page
            if ($msk_code_id != views::START_CODE) {
                $result = api::MAIN_SCRIPT . '?' . http_build_query([
                        url_var::MASK => html_base::view_for_url($msk_code_id),
                        url_var::ID => $this->id(),
                    ]);
            }
        }
        return $result;
    }

    /**
     * true if this object has a database id; the id of a value is its group id, which is a text for
     * a group of more than four phrases, so a text id is checked for an empty text and never
     * compared with a number
     *
     * private, because value::is_id_set answers another question (whether the phrase group of the
     * value has an id) and the two must never be mixed up
     *
     * @return bool true if the database id of this object is set
     */
    private function has_db_id(): bool
    {
        $id = $this->id();
        if (is_string($id)) {
            return $id != '';
        } else {
            return $id > 0;
        }
    }


    /*
     * set and get
     */

    /**
     * set the vars of this frontend object bases on the api message
     * @param string $json_api_msg an api json message as a string
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function set_from_json(string $json_api_msg, user_message $msg): bool
    {
        $result = false;
        $json_array = rest_call::json_of_message($json_api_msg, $this::class, $msg);
        if ($json_array !== null) {
            $result = $this->api_mapper($json_array, $msg);
        }
        return $result;
    }

    /**
     * set the vars of this object bases on the api json array
     * this function is expected to be extended by each child object that has additional object vars
     *
     * @param array $json_array an api json message
     * @param user_message $msg ok or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $json_array, user_message $msg): bool
    {
        // get body from message
        $api_msg = new api_message();
        $json_array = $api_msg->validate($json_array);

        if (array_key_exists(json_fields::ID, $json_array)) {
            $this->set_id($json_array[json_fields::ID]);
        } else {
            $this->set_id(0);
            $msg->add_error_text('Mandatory field id missing in API JSON ' . json_encode($json_array));
        }

        // remember to send the updates to the backend
        $this->set_modified();

        return $msg->is_ok();
    }

    function set_id(int|string $id): void
    {
        $this->id = $id;
    }

    function id(): int|string
    {
        return $this->id;
    }


    /*
     * load
     */

    /**
     * load the user sandbox object e.g. word by id via api
     * TODO Prio 1 add user_message as parameter
     * @param int|string $id the database id of the object that should be loaded
     * @param user_message $msg to collect the load warnings for the user
     * @param array $data additional data that should be included in the get request
     * @param int $usr_id the id of the session user to load the object for, 0 for the default
     * @return bool
     */
    function load_by_id(int|string $id, user_message $msg, array $data = [], int $usr_id = 0): bool
    {
        $result = false;

        $api = new rest_call();
        $json_array = $api->api_call_id($this->api_class(), $id, $msg, $data);
        if ($json_array) {
            $api_msg = new api_message();
            $body = $api_msg->validate($json_array);
            // a backend error json (e.g. the idor-neutral not-found message) or an empty object
            // means the id does not or no longer points to a database row (e.g. a stale link to a
            // deleted object), so tell the user instead of mapping the error json, which would
            // leak the internal mandatory-field messages to the page
            if (array_key_exists(json_fields::MSG, $body)
                or ($body[json_fields::ID] ?? 0) == 0) {
                if (array_key_exists(url_var::REFRESH, $data)) {
                    // the backend has been asked to read the values that the user has entered but
                    // not yet saved (the validate button of the formula form), so its answer is
                    // about the entry and the user needs the reason to correct it
                    $msg->add_finding_with_vars(msg_id::INPUT_VALIDATION_FAILED, [
                        msg_id::VAR_JSON_TEXT => $body[json_fields::MSG] ?? '',
                    ]);
                } else {
                    $msg->add_finding_with_vars(msg_id::OBJECT_NOT_FOUND, [
                        msg_id::VAR_CLASS_NAME => library::class_to_name_translated($this::class),
                        msg_id::VAR_ID => $id,
                    ]);
                }
            } else {
                $excluded = false;
                if (array_key_exists(json_fields::EXCLUDED, $body)) {
                    $excluded = $body[json_fields::EXCLUDED];
                }
                if (!$excluded) {
                    $this->api_mapper($json_array, $msg);
                    if ($this->name() != '') {
                        $result = true;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * load the object by id AND ask the backend to include the related-objects view-model
     * that the page-title renderer expects (see backend cfg/word/word::phrases_related and
     * the title_of_named_with_edit_link symbol/category subtitle layouts).
     *
     * The base implementation is a no-op beyond load_by_id, so any frontend dbo type that
     * does NOT publish a related-objects view-model (verb_ui, source_ui, …) behaves exactly
     * like a plain load_by_id and the caller (frontend::url_to_html) can use this method
     * polymorphically without a class check. Concrete classes that DO publish such a
     * view-model (currently web/word/word.php) override this to attach the ?incl_related=1
     * URL flag so the api handler builds an api_type_list with api_types::INCL_RELATED set
     *
     * @param int|string $id the database id of the object to load
     * @param int $usr_id the id of the session user to load the object for, 0 for the default
     * @return bool true on a successful load (mirrors load_by_id)
     */
    function load_by_id_with_related(int|string $id, user_message $msg, int $usr_id = 0): bool
    {
        return $this->load_by_id($id, $msg, [], $usr_id);
    }

    /**
     * the additional api parameters that the backend needs to answer this page request, e.g. the
     * not yet saved form values that the formula form asks the backend to recalculate
     *
     * the base object needs none, so a page request is answered by the plain load by id and every
     * frontend dbo type can be used polymorphically by frontend::url_to_html
     *
     * @param array $url_array the url parameters of the page request
     * @return array the api parameters to add to the load call
     */
    function api_par_from_url(array $url_array): array
    {
        return [];
    }

    /**
     * the class the api and the user texts know this object by: a renderer subclass (e.g. the
     * component_exe that the frontend builds for the component pages) calls the api of its base
     * class and is named like it, so it overrides this with the base class
     *
     * @return string the class name used for the api route and the translated object name
     */
    function api_class(): string
    {
        return $this::class;
    }


    /*
     * interface
     */

    /**
     * @return array the json message array to send the updated data to the backend
     * an array is used (instead of a string) to enable combinations of api_array($msg) calls
     */
    function api_array(api_type_list|array $typ_lst, user_message $msg): array
    {
        $vars = array();
        $vars[json_fields::ID] = $this->id();
        return $vars;
    }

    /**
     * @return string the json message to the backend as a string
     */
    function api_json(user_message $msg): string
    {
        return json_encode($this->api_array([], $msg));
    }


    /*
     * debug
     */

    /**
     * usually overwritten by the child object
     * @return string the id of the object used mainly for debugging
     */
    function dsp_id(): string
    {
        return $this->id();
    }


    /*
     * buttons
     */

    /**
     * the html code to create a sandbox object e.g. a new word, value or formula
     * @param array $url_arr the previous url with the back part
     * @param string $base_url to set an absolut html path for urls
     * @return string the html code for a bottom
     */
    function btn_add(array $url_arr = [], string $base_url = ''): string
    {
        return $this->btn_add_sbx(
            $this::VIEW_ADD,
            $this::MSG_ADD,
            $url_arr, '', $base_url);
    }

    /**
     * a small inline edit icon that links to the edit view of this object, e.g. behind the page
     * title or behind a reference name; the page-identifying url params of the calling page are
     * added with the url_var::BACK ('9') prefix so the edit mask can return to the calling page
     * e.g. on cancel or if the pod blocks the change of an ip user (see /http/view.php).
     * not named edit_link, because formula::edit_link returns the linked name and view::edit_link
     * has no back params, so a same-named parent function would change or break the children
     *
     * @param array $url_array the url params of the calling page used to create the back params
     * @return string the html code of the edit icon with the link to the edit view
     */
    function edit_icon_link(array $url_array = []): string
    {
        global $mtr;

        $html = new html_base();
        $url = $html->url_with_back(
            $html->url_back($this::VIEW_EDIT, $this->id()),
            $url_array
        );
        return $html->change_icon($url, icons::EDIT, $mtr->txt($this::MSG_EDIT));
    }

    /**
     * the html code to change a sandbox object e.g. the word name or the type
     * @param array $url_arr the previous url with the back part
     * @param string $base_url to set an absolut html path for urls
     * @return string the html code for a bottom
     */
    function btn_edit(array $url_arr = [], string $base_url = ''): string
    {
        return $this->btn_edit_sbx(
            $this::VIEW_EDIT,
            $this::MSG_EDIT,
            $url_arr, '', $base_url);
    }

    /**
     * the html code to exclude the sandbox object e.g. word for the current user
     * or if no one uses the sandbox object delete the complete sandbox object e.g. word
     * @param array $url_arr the previous url with the back part
     * @param string $base_url to set an absolut html path for urls
     * @return string the html code for a bottom
     */
    function btn_del(array $url_arr = [], string $base_url = ''): string
    {
        return $this->btn_del_sbx(
            $this::VIEW_DEL,
            $this::MSG_DEL,
            $url_arr, '', $base_url);
    }

    /**
     * create the html code to add a sandbox object for the current user
     *
     * @param int|string $msk_id the code id or database id of the view used to add the object
     * @param msg_id $msg_code_id the code id of the message that should be shown to the user as a tooltip for the button
     * @param array $url_arr the backtrace for the return page after adding the object and for undo actions
     * @param string $explain additional text created by the calling child to understand the action better e.g. the phrases used for a new value
     * @return string the html code for a bottom
     */
    function btn_add_sbx(
        int|string $msk_id,
        msg_id     $msg_code_id,
        array      $url_arr = [],
        string     $explain = '',
        string     $base_url = ''
    ): string
    {
        $btn = $this->btn_sbx($msk_id, $url_arr, $base_url);
        return $btn->add($msg_code_id, $explain);
    }

    /**
     * html code to change a sandbox object e.g. the name or the type
     *
     * @param int|string $msk_id the code id or database id of the view used to add the object
     * @param msg_id $msg_code_id the code id of the message that should be shown to the user as a tooltip for the button
     * @param array $url_arr the backtrace for the return page after adding the object and for undo actions
     * @param string $explain additional text created by the calling child to understand the action better e.g. the phrases used for a new value
     * @param string $base_url to set an absolut html path for urls
     * @return string the html code for a bottom
     */
    function btn_edit_sbx(
        int|string $msk_id,
        msg_id     $msg_code_id,
        array      $url_arr = [],
        string     $explain = '',
        string     $base_url = ''
    ): string
    {
        $btn = $this->btn_sbx($msk_id, $url_arr, $base_url);
        return $btn->edit($msg_code_id, $explain);
    }

    /**
     * html code to exclude the sandbox object for the current user
     * or if no one uses the word delete the complete word
     *
     * @param int|string $msk_id the code id or database id of the view used to add the object
     * @param msg_id $msg_code_id the code id of the message that should be shown to the user as a tooltip for the button
     * @param array $url_arr the backtrace for the return page after adding the object and for undo actions
     * @param string $explain additional text created by the calling child to understand the action better e.g. the phrases used for a new value
     * @return string the html code for a bottom
     */
    function btn_del_sbx(
        int|string $msk_id,
        msg_id     $msg_code_id,
        array      $url_arr = [],
        string     $explain = '',
        string     $base_url = ''
    ): string
    {
        $btn = $this->btn_sbx($msk_id, $url_arr, $base_url);
        return $btn->del($msg_code_id, $explain);
    }

    /**
     * create the html code for a button
     *
     * @param int|string $msk_id the code id or database id of the view used to add the object
     * @param array $url_arr the backtrace for the return page after adding the object and for undo actions
     * @param string $base_url to set an absolut html path for urls
     * @return button the filled bottom object
     */
    private function btn_sbx(int|string $msk_id, array $url_arr = [], string $base_url = ''): button
    {
        $html = new html_base();
        $url = $html->url($msk_id, $this->id(), $url_arr, '', $base_url);
        return new button($url, $url_arr);
    }


    /*
     * display
     */

    /**
     * create the html url to create, change or delete this database object
     * @param int|string $view the database id or the code id of the view that should be shown
     * @param array $url_arr the url parameters of the calling page, which become the back part of the url
     * @returns string the html code
     */
    function obj_url(int|string $view, array $url_arr = []): string
    {
        return new html_base()->url_back($view, $this->id(), $url_arr);
    }

    /**
     * add the opening db value of a form field to a rendered selector as the '8'-prefixed hidden field,
     * so that the confirm view can show the value before the change and the save writes only the fields
     * that the user has really changed (see url_var::PRE); on a re-render after a save error the opening
     * value of the url is kept, so that the baseline stays the db snapshot of the form start
     *
     * @param string $selector the html code of the rendered selector
     * @param string $url_key the url var of the selected field e.g. url_var::SOURCE
     * @param string $used_value the value preselected by the selector, used if the url has no pre value
     * @return string the selector followed by the hidden field with the opening value
     */
    public function add_pre_value(string $selector, string $url_key, string $used_value): string
    {
        $html = new html_base();
        $pre_value = $this->pre_value($url_key) ?? $used_value;
        return $selector . $html->form_hidden(url_var::PRE . $url_key, $pre_value);
    }

    /**
     * the complete form field of a type: the selector of the given type list with the opening db
     * value as the '8'-prefixed hidden field; the url var of both comes from the type list, so the
     * field name and the name of its pre value can never disagree (see type_list::NAME)
     *
     * @param type_list $typ_lst the types to select from e.g. the share types
     * @param string $form the name of the html form
     * @param int|null $used_id the type of this object or null to preselect the default of the list
     * @return string the type selector with the hidden field of the value before the change
     */
    public function type_selector_with_pre(type_list $typ_lst, string $form, ?int $used_id): string
    {
        $sel_id = $used_id ?? $typ_lst->default_id();
        $sel_html = $typ_lst->selector($form, $sel_id);
        return $this->add_pre_value($sel_html, $typ_lst::NAME, (string)$sel_id);
    }


    /*
     * dummy functions to prevent polymorph warning
     * overwritten by the child classes
     */

    function name(): string|null
    {
        $result = '';
        // a page without an object e.g. the about page uses this base object as placeholder, which has no name,
        // so only a child class that misses its own name is an error
        if ($this::class != self::class) {
            $msg = 'ERROR:  name not overwritten by ' . $this::class;
            log_err($msg);
            $result = $this->id;
        }
        return $result;
    }

    function get_description(): string
    {
        $msg = 'ERROR: description not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    function get_plural(): ?string
    {
        $msg = 'ERROR: plural not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    /**
     * the name in the plural form
     *
     * the plural of a name is user data, so it is used whenever the user has set one; only if
     * the user has set none the plural is guessed, and only for a language that builds the
     * plural by adding an "s", because in any other language the guess would be wrong more
     * often than right
     * TODO Prio 2 use a language specific function that can include the exceptions of the language
     *
     * @param string $lan the code of the user interface language e.g. "en"
     * @return string the plural given by the user, the guessed plural or the name
     */
    function plural_name(string $lan = languages::DEFAULT): string
    {
        $result = $this->get_plural();
        if ($result == null or $result == '') {
            if ($lan == languages::DEFAULT) {
                $result = $this->name() . languages::DEFAULT_PLURAL_SUFFIX;
            } else {
                $result = $this->name();
            }
        }
        return $result;
    }

    function reverse(): ?string
    {
        $msg = 'ERROR: reverse not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    function plural_reverse(): ?string
    {
        $msg = 'ERROR: plural reverse not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    function formula_name(): ?string
    {
        $msg = 'ERROR: formula_name not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    function phrase_name(): ?string
    {
        $msg = 'ERROR: phrase_name not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    function value(user_message $msg): float|string|DateTime|null
    {
        $msg = 'ERROR: value not overwritten by ' . $this::class;
        log_err($msg);
        return 0;
    }

    /**
     * @return int|null how many times the object has been referenced or used
     */
    function get_usage(): int|null
    {
        $msg = 'ERROR: usage not overwritten by ' . $this::class;
        log_err($msg);
        return 0;
    }

    function phrase(): phrase_ui
    {
        return new phrase_ui();
    }

    /**
     * @returns term_ui the word object cast into a term object
     */
    function term(): term_ui
    {
        return new term_ui();
    }

    /**
     * @returns string the formula expression in the user-readable format and including user formatting
     */
    function user_expression(): string
    {
        return 'Missing user expression';
    }

    /**
     * @returns bool true e.g. if all term of the formula expression needs to be set for calculation the result
     */
    function need_all(): bool
    {
        return false;
    }


    /*
     * load
     */

    function view_list(user_message $msg, ?string $pattern = null): view_list
    {
        $msk_lst = new view_list();
        // without an explicit pattern use the load_by_pattern default ('%'), the sql like wildcard the
        // backend expects; a literal '*' matches nothing and would return an empty view list
        if ($pattern == null) {
            $msk_lst->load_by_pattern($msg);
        } else {
            $msk_lst->load_by_pattern($msg, $pattern);
        }
        return $msk_lst;
    }


    /*
     * crud
     */

    /**
     * save the frontend object in the database and remember its source or verb as the default of the
     * requesting user (see user::save_last_used)
     * TODO Prio 2 should be done via api
     *
     * @param user_message $msg the frontend message object with the requesting user that collects the message to the user
     * @return user_message the frontend message object filled up with the backend message for the user
     */
    function add_via_api(user_message $msg): user_message
    {
        // a database change without a requesting user on the message is never written
        // (docs/llm/state-and-messages.md)
        if ($msg->usr == null) {
            $result = new user_message(); // the guard reports the missing user as its own return value
            $result->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
            return $result;
        }
        $map = new MapObject();
        // the backend message carries the backend twin of the requesting user,
        // so the backend object created below is owned by the user of this message
        $usr_msg_db = $map->convertMsgToDb($msg);
        $db_obj = $map->convertToDb($this, $usr_msg_db, $usr_msg_db);
        // the group of a new value is built from the phrase ids of the url, which the database cannot check
        // by a foreign key, so they are checked before the save, which itself never loads (see coding.md)
        if ($db_obj instanceof value_base and !$db_obj->phrases_in_db($usr_msg_db)) {
            return $map->convertMsgToUi($usr_msg_db);
        }
        $add_result = $db_obj->save($usr_msg_db);
        // take over the id assigned by the backend save, so the caller can show the added
        // object by its id (see frontend::action_crud)
        if ($usr_msg_db->is_ok()) {
            $this->id = $db_obj->id();
            $usr_msg_db->usr->save_last_used($db_obj, $usr_msg_db);
        }
        /*
         * TODO Prio 2 activate api call
        $rest = new rest_call();
        $result = $rest->api_post($this::class, $this->api_array($typ_lst, $msg));
        foreach ($result as $msg) {
            $usr_msg->add_message_text($msg);
        }
        */
        return $map->convertMsgToUi($usr_msg_db);
    }

    /**
     * update the frontend object via api in the database and remember its source or verb as the
     * default of the requesting user (see user::save_last_used)
     *
     * @param user_message $msg the frontend message object with the requesting user that collects the message to the user
     * @return user_message the frontend message object filled up with the backend message for the user
     */
    function update(user_message $msg): user_message
    {
        // a database change without a requesting user on the message is never written
        // (docs/llm/state-and-messages.md)
        if ($msg->usr == null) {
            $result = new user_message(); // the guard reports the missing user as its own return value
            $result->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
            return $result;
        }
        $map = new MapObject();
        // the backend message carries the backend twin of the requesting user,
        // so the backend object changed below is changed by the user of this message
        $usr_msg_db = $map->convertMsgToDb($msg);
        $usr_msg_db->set_language_by_code_id($msg->lan);
        if ($usr_msg_db->lan_id == languages::DEFAULT_ID) {
            $db_obj = $map->convertToDb($this, $usr_msg_db, $usr_msg_db);
        } else {
            // the texts of a page in another language are the translation of the user, so the standard row
            // is saved in the default language (see update_put::texts_in_language)
            $lan_msg = $usr_msg_db;
            $usr_msg_db = $map->msgInDefaultLanguage($lan_msg); // the message of the save with the problems until now
            $db_obj = $map->convertToDb($this, $usr_msg_db, $lan_msg);
            $usr_msg_db->merge($lan_msg);
        }
        $upd_result = $db_obj->save($usr_msg_db);
        // take over the id of the saved object, because it can differ from the requested id:
        // e.g. a rename by a user that cannot change the standard row creates a new database
        // row, so the following render must show the object by the new id (see frontend::action_crud)
        if ($usr_msg_db->is_ok()) {
            $this->id = $db_obj->id();
            $usr_msg_db->usr->save_last_used($db_obj, $usr_msg_db);
        }
        /*
         * TODO Prio 2 activate api call
        $rest = new rest_call();
        $result = $rest->api_put($this::class, $this->api_array($typ_lst, $msg));
        foreach ($result as $msg) {
            $usr_msg->add_message_text($msg);
        }
        */
        return $map->convertMsgToUi($usr_msg_db);
    }

    /**
     * exclude this frontend object via api from the database
     *
     * @param user_message $msg the frontend message object with the requesting user that collects the message to the user
     * @return user_message the frontend message object filled up with the backend message for the user
     */
    function del(user_message $msg): user_message
    {
        // a database change without a requesting user on the message is never written
        // (docs/llm/state-and-messages.md)
        if ($msg->usr == null) {
            $result = new user_message(); // the guard reports the missing user as its own return value
            $result->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
            return $result;
        }
        $map = new MapObject();
        // the backend message carries the backend twin of the requesting user,
        // so the backend object excluded below is excluded for the user of this message
        $usr_msg_db = $map->convertMsgToDb($msg);
        $db_obj = $map->convertToDb($this, $usr_msg_db, $usr_msg_db);
        $del_result = $db_obj->del($usr_msg_db);
        /*
         * TODO Prio 2 activate api call
        $rest = new rest_call();
        $result = $rest->api_del($this::class, $this->api_array($typ_lst, $msg));
        foreach ($result as $msg) {
            $usr_msg->add_message_text($msg);
        }
        */
        return $map->convertMsgToUi($usr_msg_db);
    }


    /*
     * dummy function to be overwritten by the child objects
     */

    /**
     * @return string|null the url field of some child object e.g. the source
     */
    function url(): ?string
    {
        return log_missing_overwrite('url', $this::class);
    }

    /**
     * @return string|null the doi field of some child object e.g. the source
     */
    function doi(): ?string
    {
        return log_missing_overwrite('doi', $this::class);
    }

    /**
     * create the user message that a selector function has been called
     * that is not defined for this class and log a warning
     * e.g. if a view component requests a selector that the shown object does not offer
     *
     * @param string $function_name the name of the selector function that is not defined for this class
     * @return string the translated message to show to the user instead of the selector
     */
    private function selector_not_defined(string $function_name): string
    {
        return log_missing_overwrite_warning($function_name, $this::class);
    }

    /**
     * create the html code to select the phrase type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the phrase type
     */
    public function phrase_type_selector(string $form, user_message $msg, ?type_lists $typ_lst): string
    {
        return $this->selector_not_defined('phrase_type_selector');
    }

    /**
     * create the html code to select the source type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the source type
     */
    public function source_type_selector(string $form, ?type_lists $typ_lst, user_message $msg): string
    {
        return $this->selector_not_defined('source_type_selector');
    }

    /**
     * create the html code to select the reference type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the reference type
     */
    public function ref_type_selector(string $form, ?type_lists $typ_lst): string
    {
        $msg = 'reference type selector not defined for ' . $this::class . '.';
        // TODO Prio 1 active
        //log_warning($msg);
        log_warning($msg);
        return $msg;
    }

    /**
     * create the html code to select the value type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the value type
     */
    public function value_type_selector(string $form, ?type_lists $typ_lst): string
    {
        return $this->selector_not_defined('value_type_selector');
    }

    /**
     * create the html code to select the formula type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the formula type
     */
    public function formula_type_selector(string $form, user_message $msg, ?type_lists $typ_lst): string
    {
        return $this->selector_not_defined('formula_type_selector');
    }

    /**
     * create the html code to select the view type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view type
     */
    public function view_type_selector(string $form, ?type_lists $typ_lst, user_message $msg): string
    {
        $msg = 'view type selector not defined for ' . $this::class . '.';
        // TODO Prio 1 active
        //log_warning($msg);
        log_warning($msg);
        return $msg;
    }

    /**
     * create the html code to select the view style
     * used by the view and the component
     *
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view type
     */
    public function style_selector(string $form, ?type_lists $typ_lst, user_message $msg): string
    {
        return $this->selector_not_defined('style_selector');
    }

    /**
     * create the html code to select the component type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the component type
     */
    public function component_type_selector(string $form, ?type_lists $typ_lst, user_message $msg): string
    {
        return $this->selector_not_defined('component_type_selector');
    }

    /**
     * create the html code to select the component style
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the component type
     */
    public function component_style_selector(string $form, ?type_lists $typ_lst, user_message $msg): string
    {
        return $this->selector_not_defined('component_style_selector');
    }

    /**
     * create the html code to select the view relation type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view relation type
     */
    public function view_relation_type_selector(string $form, ?type_lists $typ_lst): string
    {
        return $this->selector_not_defined('view_relation_type_selector');
    }

    /**
     * create the html code to select the formula link type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the formula type
     */
    public function formula_link_type_selector(string $form, ?type_lists $typ_lst): string
    {
        return $this->selector_not_defined('formula_link_type_selector');
    }

    /**
     * create the html code to select the view link type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the view type
     */
    public function view_link_type_selector(string $form, ?type_lists $typ_lst): string
    {
        return $this->selector_not_defined('view_link_type_selector');
    }

    /**
     * create the html code to select the component link type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the component type
     */
    public function component_link_type_selector(string $form, ?type_lists $typ_lst): string
    {
        return $this->selector_not_defined('component_link_type_selector');
    }

    /**
     * create the html code to select the position type of a component link
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the position type
     */
    public function component_pos_type_selector(string $form, ?type_lists $typ_lst): string
    {
        return $this->selector_not_defined('component_pos_type_selector');
    }

    /**
     * the html code to select a share type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the share type
     */
    public function share_type_selector(string $form, ?type_lists $typ_lst): string
    {
        return $this->selector_not_defined('share_type_selector');
    }

    /**
     * the html code to select a protection type
     * @param string $form the name of the html form
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @return string the html code to select the protection type
     */
    public function protection_type_selector(string $form, ?type_lists $typ_lst): string
    {
        return $this->selector_not_defined('protection_type_selector');
    }

    /**
     * html code for a form field to select a word or triple
     *
     * @param phrase_list $phr_lst a preloaded phrase list for the selection
     * @param string $name the unique html field name that matches the resulting url field name
     * @param string $form the name of the html form
     * @param int|null $selected the row id of the suggested phrase or the already selected phrase
     * @param string $pattern the pattern to filter the phrases
     * @param msg_id $label_id the translation id for the text show to the user
     * @param string $style the style code e.g. to define the target width
     * @return string the html code to select the phrase
     */
    function phrase_selector(
        phrase_list $phr_lst,
        string      $name,
        string      $form,
        ?int        $selected = null,
        string      $pattern = '',
        msg_id      $label_id = msg_id::FORM_SELECT_PHRASE,
        string      $style = view_styles::COL_SM_4
    ): string
    {
        return $this->selector_not_defined('phrase_selector');
    }

    /**
     * create the HTML code for a field to select a value by the group or phrase list
     * @param string $form the name of the html form
     * @param string $name the unique html field name for the selection of the view
     * @return string the html code to select a view
     */
    public function value_selector(
        string     $form,
        value_list $val_lst,
        string     $name = url_var::VALUE
    ): string
    {
        return $this->selector_not_defined('value_selector');
    }

    /**
     * create the HTML code to select a formula
     * @param string $form the name of the html form
     * @param formula_list $frm_lst with the suggested views
     * @param string $name the unique html field name for the selection of the view
     * @return string the html code to select a view
     */
    public function formula_selector(
        string       $form,
        formula_list $frm_lst,
        string       $name = url_var::FORMULA
    ): string
    {
        return $this->selector_not_defined('formula_selector');
    }

    /**
     * create the HTML code for a field to select a result by the group or phrase list
     * @param string $form the name of the html form
     * @param result_list|null $res_lst with the suggested results
     * @param string $name the unique html field name for the selection of the result
     * @return string the html code to select a result
     */
    public function result_selector(
        string           $form,
        result_list|null $res_lst = null,
        string           $name = url_var::RESULT
    ): string
    {
        return $this->selector_not_defined('result_selector');
    }

    /**
     * create the HTML code to select a view
     * @param string $form the name of the html form
     * @param view_list $msk_lst with the suggested views
     * @param string $name the unique html field name for the selection of the view
     * @return string the html code to select a view
     */
    public function view_selector(
        string       $form,
        view_list    $msk_lst,
        user_message $msg,
        string       $name = url_var::VIEW,
        msg_id       $msg_id = msg_id::FORM_SELECT_VIEW
    ): string
    {
        return $this->selector_not_defined('view_selector');
    }

    /**
     * create the HTML code to select a file for im- or export
     * @param string $form the name of the html form
     * @param string|null $name the suggested name of the file
     * @param array $lst with the suggested file names
     * @return string the html code to select a view
     */
    public function file_selector(
        string      $form,
        string|null $name = '',
        array       $lst = [],
        msg_id      $msg_id = msg_id::FORM_SELECT_FILE
    ): string
    {
        global $mtr;
        $html = new html_base();
        $action = api::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . $form;
        $frm_str = $html->form_field(url_var::IMPORT_FILE, $msg_id, $name, html_base::INPUT_FILE);
        $frm_str .= $html->form_submit($mtr->txt(msg_id::SYSTEM_BUTTON_IMPORT));
        $result = '<' . html_base::FORM
            . ' ' . html_base::ACTION . '="' . $action . '"'
            . ' ' . html_base::METHOD . '="' . html_base::METHOD_POST . '"'
            . ' ' . html_base::ENCTYPE . '="multipart/form-data">'
            . $html->form_session_token()
            . $html->form_user()
            . $frm_str
            . '</' . html_base::FORM . '>';
        return $result;
    }

    /**
     * create the HTML code to select a component
     * @param string $form the name of the html form
     * @param user_message $msg with the requesting user for whom the components are selected
     * @param string $pattern the pattern used to filter the components by the name
     * @param int $id the id of the component selected until now
     * @param component_list $cmp_lst with the suggested components
     * @return string the html code to select a component
     */
    public function component_selector(
        string         $form,
        user_message   $msg,
        string         $pattern,
        int            $id,
        component_list $cmp_lst
    ): string
    {
        return $this->selector_not_defined('component_selector');
    }

    /**
     * create the html code to select a verb
     * @param string $form the name of the html form
     * @param user_message $msg with the requesting user whose last used verb a new object preselects
     * @param type_lists|null $typ_lst the frontend cache with the configuration, the preloaded types and the cached objects
     * @param string $style the formatting code e.g. to fix the width of the selector
     * @return string the html code to select a verb
     */
    public function verb_selector(string $form, user_message $msg, ?type_lists $typ_lst, string $style = view_styles::COL_SM_3): string
    {
        return $this->selector_not_defined('verb_selector');
    }

    /**
     * create the html code to select a source
     * @param string $form the name of the html form
     * @param user_message $msg with the requesting user for whom the sources are selected
     * @param string $pattern
     * @param source_list|null $src_lst the frontend cache with the configuration, the preloaded source and the cached objects
     * @param bool $test_mode true to offer only the cached sources, because a snapshot is created without a backend call
     * @return string the html code to select a source
     */
    public function source_selector(string $form, user_message $msg, string $pattern, ?source_list $src_lst, bool $test_mode = false): string
    {
        return $this->selector_not_defined('source_selector');
    }

    /**
     * create the html code to select a reference
     * @param string $form the name of the html form
     * @param user_message $msg with the requesting user for whom the references are selected
     * @param string $pattern
     * @param ref_list|null $ref_lst the references of the frontend cache to select from
     * @return string the html code to select a reference
     */
    public function ref_selector(string $form, user_message $msg, string $pattern, ?ref_list $ref_lst): string
    {
        return $this->selector_not_defined('ref_selector');
    }

}


