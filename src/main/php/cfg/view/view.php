<?php

/*

    model/view/view.php - the main display object
    -------------------

    $msk is the suggested var name

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this word object
    - construct and map: including the mapping of the db row to this word object
    - api:               create an api array for the frontend and set the vars based on a frontend api message
    - im- and export:    create an export object and set the vars from an import object
    - set and get:       to capsule the vars from unexpected changes
    - preloaded:         select e.g. types from cache
    - cast:              create an api object and set the vars from an api json
    - load:              database access object (DAO) functions
    - load related:      load e.g. the related components from the database
    - load helper:       the field names of this object as overwrite functions
    - components:        modify interface functions
    - assign:            interface functions to assign the view to word, triples, verbs or formulas
    - info:              functions to make code easier to read
    - save:              manage to update the database
    - save helper:       helpers for updating the database
    - sql write fields:  field list for writing to the database
    - display:           to be moved to the frontend object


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

namespace Zukunft\ZukunftCom\main\php\cfg\view;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_typed.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_COMPONENT . 'component.php';
include_once paths::MODEL_COMPONENT . 'component_link.php';
include_once paths::MODEL_COMPONENT . 'component_link_list.php';
include_once paths::MODEL_COMPONENT . 'component_list.php';
include_once paths::MODEL_COMPONENT . 'position_type.php';
include_once paths::MODEL_COMPONENT . 'view_style.php';
include_once paths::EXPORT . 'export_type.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_PHRASE . 'term_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox_code_id.php';
include_once paths::MODEL_SANDBOX . 'sandbox_typed.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VIEW . 'term_view.php';
include_once paths::MODEL_VIEW . 'term_view_list.php';
include_once paths::MODEL_VIEW . 'view_type.php';
include_once paths::MODEL_VIEW . 'view_relation_list.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_HELPER . 'IdObject.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'component_types.php';
include_once paths::SHARED_TYPES . 'position_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link_list;
use Zukunft\ZukunftCom\main\php\cfg\component\component_list;
use Zukunft\ZukunftCom\main\php\cfg\component\view_style;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_code_id;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_typed;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;

class view extends sandbox_code_id
{

    /*
     * db const
     */

    // comments used for the database creation
    const string TBL_COMMENT = 'to store all user interfaces entry points';

    // forward the const to enable usage of $this::CONST_NAME
    const string FLD_ID = view_fields::FLD_ID;
    const array FLD_LST_MUST_BE_IN_STD = view_db::FLD_LST_MUST_BE_IN_STD;
    const array FLD_LST_MUST_BUT_USER_CAN_CHANGE = view_db::FLD_LST_MUST_BUT_USER_CAN_CHANGE;
    const array FLD_LST_USER_CAN_CHANGE = view_db::FLD_LST_USER_CAN_CHANGE;
    const array FLD_LST_NON_CHANGEABLE = view_db::FLD_LST_NON_CHANGEABLE;
    const array FLD_NAMES = view_db::FLD_NAMES;
    const array FLD_NAMES_USR = view_db::FLD_NAMES_USR;
    const array FLD_NAMES_NUM_USR = view_db::FLD_NAMES_NUM_USR;


    /*
     * object vars
     */

    // database fields additional to the user sandbox fields for the view component
    // the parent code_id var is used to select internal predefined views

    // in memory only fields
    // all links to the component objects in correct order
    public ?component_link_list $cmp_lnk_lst;
    // list of terms that use this view / mask; collected while importing and loaded lazily by
    // load_terms_related() for a page request, so that the used by column of the view pages
    // can list the terms (emitted by api_json_array like the components)
    public ?term_view_list $trm_msk_lst;
    // the view id of the editor of this view as defined by a view relation of the editor type,
    // set for the system views (view_sys_list), so that the navbar can offer the editor
    public ?int $editor_id = null;

    // the default display style for this component which can be overwritten by the link
    // TODO Prio 1 change to style_id because the style objects are part of the $sys object
    private ?type_object $style = null;

    // the parent view so that this view is either overwrites some component of the parent view
    // or is used to group some components and use the group for several view
    // which type is use is defined by the view type


    /*
     * construct and map
     */

    /**
     * define the settings for this view object
     * @param user $usr the user who requested to see this view
     */
    function __construct(user $usr)
    {
        $this->reset();
        parent::__construct($usr);

        $this->rename_can_switch = def::UI_CAN_CHANGE_VIEW_NAME;
    }

    function reset(bool $keep_user = false): void
    {
        parent::reset($keep_user);

        $this->type_id = null;
        $this->style = null;

        $this->cmp_lnk_lst = null;
        $this->trm_msk_lst = null;
        $this->editor_id = null;
    }

    // TODO Prio 2 check if there is any case where the user fields should not be set

    /**
     * map the database fields to the object fields
     *
     * @param array|null $db_row with the data directly from the database
     * @param bool $load_std true if only the standard user sandbox object is loaded
     * @param bool $allow_usr_protect false for using the standard protection settings for the default object used for all users
     * @param string $id_fld the name of the id field as defined in this child and given to the parent
     * @param string $name_fld the name of the name field as defined in this child class
     * @param string $type_fld the name of the type field as defined in this child class
     * @return bool true if the view is loaded and valid
     */
    function row_mapper_sandbox(
        ?array       $db_row,
        user_message $msg,
        bool         $load_std = false,
        bool         $allow_usr_protect = true,
        string       $id_fld = view_fields::FLD_ID,
        string       $name_fld = view_fields::FLD_NAME,
        string       $type_fld = view_fields::FLD_TYPE
    ): bool
    {
        $result = parent::row_mapper_sandbox($db_row, $msg, $load_std, $allow_usr_protect, $id_fld, $name_fld, $type_fld);
        if ($result) {
            if (array_key_exists(fields::FLD_STYLE, $db_row)) {
                $this->set_style_by_id($db_row[fields::FLD_STYLE]);
            }
        }
        return $msg->is_ok();
    }

    /**
     * map a view api json to this model view object
     * similar to the import_obj function but using the database id instead of names as the unique key
     * @param array $api_json the api array with the word values that should be mapped
     * @param user_message $msg the message for the user why the action has failed and a suggested solution
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        parent::api_mapper($api_json, $msg);

        // it is expected that the code id is set via import by an admin not via api

        if (array_key_exists(json_fields::STYLE, $api_json)) {
            $this->set_style_by_id($api_json[json_fields::STYLE]);
        }

        return $msg->is_ok();
    }

    /**
     * set the vars of this view object based on the given json without writing to the database
     * the code_id is not expected to be included in the im- and export because the internal views are not expected to be included in the ex- and import
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions including the user how has initiated the import mainly used to prevent any user to gain additional rights
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_mapper(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        // TODO Prio 1 use a requesting user because the object user might differ from the user who is requesting the import
        // TODO Prio 1 all objects wit a code id must have a requesting user

        log_debug();

        // reset the all parameters for the view object but keep the user
        $this->reset(true);
        parent::import_mapper($in_ex_json, $msg, $dto);

        // first save the parameters of the view itself
        // TODO Prio 2 aline all type_list mappings with this set_style call
        if (key_exists(json_fields::STYLE, $in_ex_json)) {
            $this->set_style($in_ex_json[json_fields::STYLE], $msg);
        }
        if (key_exists(json_fields::TYPE_NAME, $in_ex_json)) {
            $this->set_type($in_ex_json[json_fields::TYPE_NAME], $msg);
        }

        // TODO Prio 2 get component from the dto object
        // TODO Prio 2 check if it is working that after saving (or remembering) add the view components
        if (key_exists(json_fields::COMPONENTS, $in_ex_json)) {
            $json_lst = $in_ex_json[json_fields::COMPONENTS];
            $cmp_pos = 1;
            foreach ($json_lst as $json_cmp) {
                $lnk = new component_link($msg->usr);
                if ($lnk->import_mapper($json_cmp, $msg, $dto)) {
                    $this->add_component($lnk, $cmp_pos);
                    $this->check_component_position($json_cmp, $cmp_pos, $msg);
                    $cmp_pos++;
                }
            }
            $this->check_rows_closed($msg);
            $this->check_component_positions_complete($json_lst, $msg);
        }

        // after the view has it's components assign the view to the terms, which view_list::save
        // writes after the views (see view::save_term_links); the mapper takes the term only from the
        // import, because e.g. a term of another file gets its database id in set_term_links_by_db_name
        if (key_exists(json_fields::ASSIGNED, $in_ex_json)) {
            $value = $in_ex_json[json_fields::ASSIGNED];
            foreach ($value as $trm_name) {
                $trm = $dto?->get_term_by_name($trm_name, $msg);
                if ($trm == null) {
                    // keep the name, because it identifies the link until the ids are known
                    // (docs/llm/architecture.md); without it every term that a view assigns
                    // before it exists would look like the same term assigned twice
                    $trm = new term($this->get_user());
                    $trm->set_name($trm_name);
                }
                $this->add_term($trm, $msg, json_encode($in_ex_json));
            }
        }

        if (!$msg->is_ok()) {
            $lib = new library();
            $msg->add(msg_id::VIEW_IMPORT_ERROR, [msg_id::VAR_JSON_TEXT => $lib->dsp_array($in_ex_json)]);
        }

        return $msg->is_ok();
    }

    /**
     * check if the position declared in the json matches the order of the components in the json
     * json has by definition no order, so a mismatch is only a warning that does not block the import
     * but it is reported because it could confuse the user (e.g. when the file is edited by hand)
     *
     * @param array $cmp_lnk_json the part of the json array which contains one component link
     * @param int $pos the expected position derived from the order in the json
     * @param user_message $msg the user message object where the potential warning should be added
     * @return void just enriches the given user message object with the warning message
     */
    private function check_component_position(
        array        $cmp_lnk_json,
        int          $pos,
        user_message $msg
    ): void
    {
        if (array_key_exists(json_fields::POSITION, $cmp_lnk_json)) {
            $json_pos = (int)$cmp_lnk_json[json_fields::POSITION];
            if ($pos !== $json_pos) {
                $cmp_name = 'component name missing';
                if (array_key_exists(json_fields::NAME, $cmp_lnk_json)) {
                    $cmp_name = $cmp_lnk_json[json_fields::NAME];
                }
                $msg->add_finding_with_vars(msg_id::JSON_ORDER_POS_COMPONENT, [
                    msg_id::VAR_VALUE => $json_pos,
                    msg_id::VAR_VALUE_CHK => $pos,
                    msg_id::VAR_COMPONENT_NAME => $cmp_name,
                    msg_id::VAR_VIEW_NAME => $this->name()
                ]);
            }
        }

    }

    /**
     * check that the component positions declared in the json form a complete sequence
     * from 1 to the number of components without a position used twice or a position missing
     * because a double or missing position number leads to an unexpected component order
     *
     * @param array $json_lst the components part of the view import json
     * @param user_message $msg the user message object where a potential error should be added
     * @return void just enriches the given user message object with the error messages
     */
    private function check_component_positions_complete(
        array        $json_lst,
        user_message $msg
    ): void
    {
        $positions = [];
        foreach ($json_lst as $json_cmp) {
            if (array_key_exists(json_fields::POSITION, $json_cmp)) {
                $positions[] = (int)$json_cmp[json_fields::POSITION];
            }
        }
        $count = count($json_lst);
        for ($pos = 1; $pos <= $count; $pos++) {
            $found = count(array_keys($positions, $pos));
            if ($found > 1) {
                $msg->add(msg_id::VIEW_COMPONENT_POS_DOUBLE, [
                    msg_id::VAR_VALUE => $pos,
                    msg_id::VAR_VIEW_NAME => $this->name()
                ]);
            } elseif ($found == 0) {
                $msg->add(msg_id::VIEW_COMPONENT_POS_MISSING, [
                    msg_id::VAR_VALUE => $pos,
                    msg_id::VAR_VIEW_NAME => $this->name()
                ]);
            }
        }
    }

    /**
     * check that every row opened with a row_start or row_right component
     * is closed again with a matching row_end component within the same view
     * because an unclosed row leaves an open html div that breaks the page layout
     *
     * @param user_message $msg the user message object where a potential warning should be added
     * @return void just enriches the given user message object with the warning message
     */
    private function check_rows_closed(user_message $msg): void
    {
        if ($this->cmp_lnk_lst != null) {
            $open = 0;
            foreach ($this->cmp_lnk_lst->lst() as $lnk) {
                $type_code_id = $lnk->get_component()->type_code_id();
                if ($type_code_id == component_types::ROW_START
                    or $type_code_id == component_types::ROW_RIGHT
                    or $type_code_id == component_types::ROW_CENTER) {
                    $open++;
                } elseif ($type_code_id == component_types::ROW_END) {
                    $open--;
                }
            }
            if ($open != 0) {
                $msg->add(msg_id::VIEW_ROWS_NOT_CLOSED, [msg_id::VAR_VIEW_NAME => $this->name()]);
            }
        }
    }


    /*
     * api
     */

    /**
     * create an array for the api json creation
     * differs from the export array by using the internal id instead of the names
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @return array the filled array used to create the api json message to the frontend
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        $vars = [];

        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }

        if (!$this->is_excluded() or $typ_lst->test_mode() or $typ_lst->with_excluded()) {
            $vars = parent::api_json_array($typ_lst, $msg, $usr);
            if ($this->get_style_id() != null) {
                $vars[json_fields::STYLE] = $this->get_style_id();
            }
            if ($this->editor_id != null) {
                $vars[json_fields::EDITOR_ID] = $this->editor_id;
            }
            if ($this->cmp_lnk_lst != null) {
                // the component links of a view are not the requested main object, so the page
                // request flag is removed for them: without it a component link emits only its
                // own fields and not additionally the two linked objects that only the component
                // link default page needs (see sandbox_link::api_json_array_linked)
                $cmp_typ_lst = clone $typ_lst;
                $cmp_typ_lst->remove(api_types::INCL_RELATED);
                $vars[json_fields::COMPONENTS] = $this->cmp_lnk_lst->api_json_array($cmp_typ_lst, $msg);
            }
            // a page request carries the owner, the changes and the overwrites, so that the
            // view default page can show them (see base_views.json)
            if ($typ_lst->incl_related()) {
                // the owner load is skipped in the test mode
                if (!$typ_lst->test_mode()) {
                    $owner_name = $this->owner_api_name($msg);
                    if ($owner_name != null) {
                        $vars[json_fields::OWNER] = $owner_name;
                    }
                }
                // the terms that use this view for the used by column of the view pages; a view
                // that is not yet written cannot be used by a term, so nothing is loaded for it
                if ($this->trm_msk_lst == null and !$typ_lst->test_mode() and $this->id() != 0) {
                    $this->load_terms_related($msg);
                }
                // drop the terms the requester may not read (idor) before the empty check, else a
                // list of only unreadable terms is emitted as an empty json list
                $trm_lst = $this->trm_msk_lst?->term_list();
                $trm_lst?->filter_readable_by($usr);
                if ($trm_lst != null and !$trm_lst->is_empty()) {
                    $vars[json_fields::TERMS] = $trm_lst->api_json_array(new api_type_list(), $msg, $usr);
                }
                $vars = array_merge($vars, $this->api_changes_array($typ_lst, $msg, $usr));
                $vars = array_merge($vars, $this->api_overwrites_array($typ_lst, $msg, $usr));
            }
        } elseif ($this->is_excluded() and $typ_lst->with_excluded_id()) {
            $vars[json_fields::ID] = $this->id();
            $vars[json_fields::EXCLUDED] = true;
        }

        return $vars;
    }


    /*
     * im- and export
     */

    /**
     * import a view from a JSON object
     * the code_id is not expected to be included in the im- and export because the internal views are not expected to be included in the ex- and import
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_obj(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        global $db_con;
        $this->import_mapper($in_ex_json, $msg, $dto);

        if ($db_con->is_open()) {
            if ($this->name == '') {
                $msg->add_id(msg_id::VIEW_NAME_MISSING);
            } else {
                $this->save($msg);

                if ($msg->is_ok()) {
                    // TODO Prio 2 save also the components
                    //$cmp_lnk_ui = new component_link();
                    // TODO Prio 2 save also the links
                    //$cmp_lnk_ui = new component_link();
                    log_debug($this->dsp_id());
                }
            }
        }

        // TODO Prio 2 add the assigned terms
        // after the view has it's components assign the view to the terms
        // the links to the terms are written here, because the mapper only keeps them in memory for view_list::save
        if (array_key_exists(json_fields::ASSIGNED, $in_ex_json)) {
            foreach ($in_ex_json[json_fields::ASSIGNED] as $trm_name) {
                $trm = new term($this->get_user());
                $trm->load_by_name($trm_name, $msg);
                if ($trm->id() == 0) {
                    log_warning('word "' . $trm_name .
                        '" created to link it to view "' . $this->name() .
                        '" as requested by the import of ');
                }
                if ($trm->id() != 0) {
                    $this->add_term_db($trm, $msg);
                }
            }
        }

        if (!$msg->is_ok()) {
            $lib = new library();
            $msg->add(msg_id::VIEW_IMPORT_ERROR, [
                msg_id::VAR_JSON_TEXT => $lib->dsp_array($in_ex_json)
            ]);
        }

        return $msg->is_ok();
    }

    /**
     * create an array with the export json fields
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load true if any missing data should be loaded while creating the array
     * @return array with the json fields
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $vars = parent::export_json($msg, $exp_typ, $do_load);

        global $sys;

        // TODO Prio 2 avoid the var overwrite be overwriting the type_name() function
        if (isset($this->type_id)) {
            if ($this->type_id <> $sys->typ_lst->msk_typ->default_id()) {
                $vars[json_fields::TYPE_NAME] = $sys->typ_lst->msk_typ->code_id($this->type_id);
            } else {
                // unset the type that might be set by the parent object
                unset($vars[json_fields::TYPE_NAME]);
            }
        }

        if ($this->get_style_id() != null) {
            if ($this->get_style_id() <> $sys->typ_lst->msk_sty->default_id()) {
                $vars[json_fields::STYLE] = $sys->typ_lst->msk_sty->code_id($this->get_style_id());
            }
        }

        // add the view components used
        if ($do_load) {
            $this->load_components($msg);
        }
        if ($this->cmp_lnk_lst != null) {
            if (is_array($exp_typ)) {
                $exp_typ = new export_type_list($exp_typ);
            }
            $exp_typ->add(export_type::IGNORE_FROM);
            $vars[json_fields::COMPONENTS] = $this->cmp_lnk_lst->export_json($msg, $exp_typ, $do_load);
        }
        return $vars;
    }


    /*
     * set and get
     */

    /**
     * set the view type by the given code id or name
     *
     * @param string|null $code_id_or_name the code id or name that should be added to this view
     * @param user_message $msg with the requesting user; enriched with a missing-type or permission warning
     * @return bool true if the view type has been set, false if unknown or not permitted
     */
    function set_type(?string $code_id_or_name, user_message $msg): bool
    {
        global $sys;
        if ($sys->typ_lst->msk_typ->has_code_id($code_id_or_name)) {
            return parent::set_type_by_code_id(
                $code_id_or_name, $sys->typ_lst->msk_typ, msg_id::VIEW_TYPE_NOT_FOUND, $msg);
        } else {
            return parent::set_type_by_name(
                $code_id_or_name, $sys->typ_lst->msk_typ, msg_id::VIEW_TYPE_NOT_FOUND, $msg);
        }
    }

    /**
     * set the default style for this view by the code id
     *
     * @param string|null $code_id the code id of the display style use for im and export
     * @param user_message $msg to report a style code id that is not found
     * @return void
     */
    function set_style(?string $code_id, user_message $msg): void
    {
        global $sys;
        if ($code_id == null) {
            $this->style = null;
        } else {
            if ($sys->typ_lst->msk_sty->has_code_id($code_id)) {
                $this->style = $sys->typ_lst->msk_sty->get_by_code_id($code_id);
            } else {
                $msg->add(msg_id::VIEW_STYLE_NOT_FOUND, [
                    msg_id::VAR_NAME => $code_id
                ]);
                $this->style = null;
            }
        }
    }

    /**
     * set the default style for this view by the database id
     *
     * @param int|null $style_id the database id of the display style
     * @return void
     */
    function set_style_by_id(?int $style_id): void
    {
        global $sys;
        if ($style_id == null) {
            $this->style = null;
        } else {
            $this->style = $sys->typ_lst->msk_sty->get($style_id);
        }
    }

    /**
     * @return view_style|type_object|null the view style for this component or null if the parent style should be used
     */
    function get_style(): view_style|type_object|null
    {
        return $this->style;
    }

    /**
     * @return int|null the database id of the view style or null
     */
    function get_style_id(): ?int
    {
        return $this->style?->id();
    }

    /**
     * @return component_list the list of the linked components of this view
     */
    function components(user_message $msg): component_list
    {
        $cmp_lst = new component_list($this->get_user());
        if ($this->cmp_lnk_lst != null) {
            $ids = $this->cmp_lnk_lst->cmp_ids();
            $cmp_lst->load_by_ids($ids, $msg);
        }
        return $cmp_lst;
    }

    /**
     * @return int the number of linked components of this view
     */
    function component_links(): int
    {
        $lst = $this->cmp_lnk_lst;
        if ($lst == null) {
            return 0;
        } else {
            return $lst->count();
        }
    }


    /*
     * preloaded
     */

    /**
     * get the view type code id based on the database id set in this object
     * @return string|null the code_id of the view type
     */
    function type_code_id(): string|null
    {
        global $sys;
        return $sys->typ_lst->msk_typ->code_id($this->type_id);
    }

    /**
     * @return string the name of the view type
     */
    function type_name(): string
    {
        global $sys;
        return $sys->typ_lst->msk_typ->name($this->type_id);
    }

    /**
     * get the view type database id based on the code id
     * @param string $code_id
     * @return int
     */
    private function type_id_by_code_id(string $code_id): int
    {
        global $sys;
        return $sys->typ_lst->msk_typ->id($code_id);
    }


    /*
     * load
     */

    /**
     * load the suggested view for a phrase
     * @param phrase $phr the phrase for which the most often used view should be loaded
     * @return bool true if at least one view is found
     */
    function load_by_phrase(phrase $phr, user_message $msg): bool
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_by_term($sc, $phr->term());
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            return $this->row_mapper_sandbox($db_row, $msg);
        } else {
            return false;
        }
    }

    /**
     * load the suggested view for a term
     * @param term $trm the word, triple, verb or formula for which the most often used view should be loaded
     * @return bool true if at least one view is found
     */
    function load_by_term(term $trm, user_message $msg): bool
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_by_term($sc, $trm);
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            return $this->row_mapper_sandbox($db_row, $msg);
        } else {
            return false;
        }
    }


    /*
     * load sql
     */

    /**
     * create an SQL statement to retrieve a view by the phrase from the database
     * TODO Prio 2 include user_term_views into the selection
     * TODO Prio 2 take the usage into account for the selection of the view
     *
     * @param sql_creator $sc with the target db_type set
     * @param term $trm the code id of the view
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_term(sql_creator $sc, term $trm): sql_par
    {
        $qp = $this->load_sql($sc, 'term');
        $sc->set_join_fields(
            term_view::FLD_NAMES,
            term_view::class,
            view_fields::FLD_ID,
            view_fields::FLD_ID);
        $sc->add_where(term::FLD_ID, $trm->id(), null, sql_db::LNK_TBL);
        // TODO Prio 2 activate
        //$sc->set_order(component_link::FLD_ORDER_NBR, '', sql_db::LNK_TBL);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create the common part of an SQL statement to retrieve the parameters of a view from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name extension to make the query name unique
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name): sql_par
    {
        $sc->set_class($this::class);
        // the texts of a view in the language of the request (docs/llm/dev-log/2026-12-08_language_L3b.md)
        return parent::load_sql_fields(
            $sc, $query_name,
            view_db::FLD_NAMES,
            view_db::FLD_NAMES_USR,
            view_db::FLD_NAMES_NUM_USR,
            true
        );
    }


    /*
     * load related
     */

    /**
     * load all parts of this view for this user
     * @param sql_db|null $db_con_given the database connection as a parameter for the initial load of the system views
     * @return bool false if a technical error on loading has occurred; an empty list if fine and returns true
     */
    function load_components(user_message $msg, ?sql_db $db_con_given = null): bool
    {
        global $db_con;

        log_debug();
        $db_con_used = $db_con_given;
        if ($db_con_used == null) {
            $db_con_used = $db_con;
        }

        $this->cmp_lnk_lst = new component_link_list($this->get_user());
        $result = $this->cmp_lnk_lst->load_by_view_with_components($this, $msg, $db_con_used);
        log_debug($this->cmp_lnk_lst->count() . ' loaded for ' . $this->dsp_id());

        return $result;
    }

    /**
     * load the terms that use this view into the in-memory trm_msk_lst so that api_json_array()
     * can emit them under the INCL_RELATED flag, which the 'view terms' component of the view
     * add and edit pages shows as the used by column
     *
     * @param user_message $msg to collect any problem while loading the term views
     * @return void
     */
    function load_terms_related(user_message $msg): void
    {
        $lst = new term_view_list($this->get_user());
        $lst->load_by_view($this, $msg);
        $this->trm_msk_lst = $lst;
    }

    /**
     * create an SQL statement to retrieve all view components of a view
     * TODO Prio 2 check if it can be combined with load_sql from component_link_list
     * TODO Prio 2 make the order user-specific
     *
     * with the sql creator of the given connection, because the user table of the components has one row per
     * language since L3c and the creator joins only the row of the default language (add_join_language)
     * TODO Prio 2 remove if not needed, because view::load_components reads with component_link_list
     *
     * @param sql_db $db_con as a function parameter for unit testing
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_components_sql(sql_db $db_con): sql_par
    {
        $qp = new sql_par(component::class);
        if ($this->id() != 0) {
            $qp->name .= 'view_id';
        } elseif ($this->name != '') {
            $qp->name .= sql_db::FLD_NAME;
        } else {
            log_err("Either the database ID (" . $this->id() . "), the view name (" . $this->name . ") or the code_id (" . $this->get_code_id() . ")  must be set to load the components of a view.", "view->load_components_sql");
        }

        $sc = $db_con->sql_creator();
        $sc->set_class(component_link::class);
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(component_link::FLD_NAMES);
        $sc->set_usr_num_fields(component_link::FLD_NAMES_NUM_USR);
        $sc->set_join_usr_fields(
            array_merge(component::FLD_NAMES_USR, array(component::FLD_NAME)),
            component::class);
        $sc->set_join_usr_num_fields(
            component::FLD_NAMES_NUM_USR,
            component::class);
        $sc->add_where(view_fields::FLD_ID, $this->id());
        $sc->set_order(component_link::FLD_ORDER_NBR);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }


    /*
     * load helper
     */

    /**
     * @return string the field name of the name db field as a function for complex overwrites
     */
    function name_field(): string
    {
        return view_fields::FLD_NAME;
    }

    /**
     * @return array with all db field names as a function for complex overwrites
     */
    function all_sandbox_fields(): array
    {
        return view_fields::ALL_NAMES;
    }

    /**
     * @param sql_creator $sc the sql creator without view joins
     * @return sql_creator the sql creator with the view join set
     */
    function set_join(sql_creator $sc): sql_creator
    {
        $sc->set_join_fields(view_db::FLD_NAMES, view::class);
        $sc->set_join_usr_fields(view_db::FLD_NAMES_USR, view::class);
        $sc->set_join_usr_num_fields(view_db::FLD_NAMES_NUM_USR, view::class);
        return $sc;
    }


    /*
     * components
     */

    /**
     * add a new component to this view
     * @param component_link $lnk the component link with the component object
     * @return user_message an empty string if the new component link has been saved to the database
     *                      or the message that should be shown to the user
     */
    function add_component(component_link $lnk, ?int $pos = null): user_message
    {
        $result = new user_message(); // the message IS the return value, so the caller merges it

        // if no position is requested add the component at the end
        if ($lnk->get_pos() == null) {
            if ($pos != null) {
                $lnk->set_pos($pos);
            } else {
                $lnk->set_pos($this->component_links() + 1);
            }
        }
        if ($lnk->get_pos_type() == null) {
            $lnk->set_pos_type(position_types::BELOW);
        }
        if ($this->cmp_lnk_lst == null) {
            $this->cmp_lnk_lst = new component_link_list($this->get_user());
        }
        $lnk->set_view($this);
        $this->cmp_lnk_lst->add_link_by_key($lnk, $result);

        return $result;
    }

    /**
     * move one view component one place up
     * in case of an error the error message is returned
     * if everything is fine an empty string is returned
     */
    function entry_up(int $component_id, user_message $msg): string
    {
        $result = '';
        // check the all minimal input parameters
        if ($component_id <= 0) {
            log_err("The view component id must be given to move it.", "view->entry_up");
        } else {
            $cmp = new component($this->get_user());
            $cmp->load_by_id($component_id, $msg);
            $cmp_lnk = new component_link($this->get_user());
            $cmp_lnk->load_by_link($this, $cmp, $msg);
            $result .= $cmp_lnk->move_up($msg);
        }
        return $result;
    }

    /**
     * move one view component one place down
     */
    function entry_down(int $component_id, user_message $msg): string
    {
        $result = '';
        // check the all minimal input parameters
        if ($component_id <= 0) {
            log_err("The view component id must be given to move it.", "view->entry_down");
        } else {
            $cmp = new component($this->get_user());
            $cmp->load_by_id($component_id, $msg);
            $cmp_lnk = new component_link($this->get_user());
            $cmp_lnk->load_by_link($this, $cmp, $msg);
            $result .= $cmp_lnk->move_down($msg);
        }
        return $result;
    }


    /*
     * assign
     */

    /**
     * link this view to the given term and save to the database
     * @param term $trm the term that should be linked
     * @param user_message $msg with the message to the user if something has gone wrong and the suggested solutions
     * @return bool true if the term has been added
     */
    function add_term_db(term $trm, user_message $msg): bool
    {
        $lnk = new term_view($this->get_user());
        $lnk->set_view($this);
        $lnk->set_term($trm);
        return $lnk->save($msg);
    }

    /**
     * add the term link to this view object
     * @param term $trm the term that should be linked
     * @param user_message $msg to report a term that is assigned more than once to this view
     * @param string $json_part the part of a json message which has cause the adding
     * @return bool true if the term has been added to the assigned terms of this view
     */
    function add_term(term $trm, user_message $msg, string $json_part = ''): bool
    {
        if ($this->trm_msk_lst == null) {
            $this->trm_msk_lst = new term_view_list($this->get_user());
        }
        // the list rejects a term that is already assigned by the name of the linked objects,
        // so the rejection is also a real double while the ids are still missing (an import)
        $added = $this->trm_msk_lst->add(0, $this, $trm);
        if (!$added) {
            $msg->add(msg_id::IMPORT_TERM_VIEW_DOUBLE, [
                msg_id::VAR_TERM_NAME => $trm->name(),
                msg_id::VAR_VIEW_NAME => $this->name(),
                msg_id::VAR_JSON_PART => $json_part,
            ]);
        }
        return $added;
    }

    /**
     * unlink this view from the given term
     * @param term $trm the term that should be removed from the list of assigned terms
     * @return user_message with the message to the user if something has gone wrong and the suggested solutions
     */
    function del_term(term $trm): user_message
    {
        $msg = new user_message(); // the not yet implemented message IS the return value of this stub
        // TODO Prio 2 implement
        $msg->add_id(msg_id::NOT_YET_IMPLEMENTED);
        return $msg;
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param view|CombineObject|db_object_seq_id $std_obj the norm object as saved in the database
     * @param view|CombineObject|db_object_seq_id $result empty clone of the target user object
     * @return view|CombineObject|db_object_seq_id the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        view|CombineObject|db_object_seq_id $std_obj,
        view|CombineObject|db_object_seq_id $result
    ): view|CombineObject|db_object_seq_id
    {
        parent::delta($std_obj, $result);
        if ($std_obj->get_style_id() !== $this->get_style_id()) {
            $result->set_style_by_id($this->get_style_id());
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this sandbox object based on the given object
     * if the given type is not set (null) the type is not removed
     * if the given type is zero (not null) the type is removed
     *
     * @param view|sandbox_typed|CombineObject|db_object_seq_id $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(view|sandbox_typed|CombineObject|db_object_seq_id $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->get_style_id() === null and $obj->get_style_id() != null) {
            $this->set_style_by_id($obj->get_style_id());
        }
        return $msg;
    }


    /*
     * info
     */

    /**
     * true if the view is part of the given view list
     */
    function is_in_list($msk_lst): bool
    {
        $result = false;

        foreach ($msk_lst as $msk_id) {
            log_debug($msk_id . ' = ' . $this->id() . '?');
            if ($msk_id == $this->id()) {
                $result = true;
            }
        }

        return $result;
    }

    /**
     * @return bool true if the view has at least one component
     */
    function has_components(): bool
    {
        if ($this->component_links() > 0) {
            return true;
        } else {
            return false;
        }

    }

    /**
     * create human-readable messages of the differences between the view objects
     * is expected to be similar to the needs_db_update function
     *
     * @param view|CombineObject|db_object_seq_id $obj which might be different to this view
     * @param bool $ex_def if true excluding differences in fields with a default value like the type
     * @return user_message the human-readable messages of the differences between the view objects
     */
    function diff_msg(view|CombineObject|db_object_seq_id $obj, bool $ex_def = false): user_message
    {
        $msg = parent::diff_msg($obj, $ex_def);
        $this->diff_field_msg($msg, fields::FLD_STYLE, $this->get_style_id(), $obj->get_style_id());
        return $msg;
    }

    /**
     * check if the view in the database needs to be updated
     * e.g. for import if this view has only the name set, the protection should not be updated in the database
     *
     * @param view|CombineObject|IdObject $db_obj the word as saved in the database
     * @param user_message $msg to collect the messages
     * @return bool true if this word has infos that should be saved in the database
     */
    function needs_db_update(view|CombineObject|IdObject $db_obj, user_message $msg): bool
    {
        $result = parent::needs_db_update($db_obj, $msg);
        if ($this->get_style() != null) {
            if ($this->get_style_id() != $db_obj->get_style_id()) {
                $result = true;
            }
        }
        return $result;
    }


    /*
     * save
     */

    /**
     * add or update a view in the database or create a user view
     * overwrite the _sandbox function to save also the related component links
     *
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @param sql_type_list|array $sc_par_lst the parameters for the sql statement creation
     * @return bool true if everything has been fine
     */
    function save(
        user_message        $msg,
        sql_type_list|array $sc_par_lst = []
    ): bool
    {
        if (parent::save($msg, $sc_par_lst)) {
            if ($this->has_components()) {
                $this->save_component_links($msg);
            }
        }
        return $msg->is_ok();
    }

    /**
     * add or update the component links of this view in the database or create a user view
     * @param user_message $msg the message shown to the user why the action has failed or an empty string if everything is fine
     * @return bool true if everything has been fine
     */
    function save_component_links(user_message $msg): bool
    {
        return $this->cmp_lnk_lst->save($msg);
    }

    /**
     * take the database term of each term that this view is assigned to only by its name e.g. a term of another
     * import file, which the import mapper cannot know, because it maps from the import only
     * @param user_message $msg with the requesting user to report a load problem
     * @return void
     */
    function set_term_links_by_db_name(user_message $msg): void
    {
        foreach ($this->trm_msk_lst?->lst() ?? [] as $lnk) {
            $trm = $lnk->term();
            if ($trm != null and $trm->id() == 0) {
                $db_trm = new term($this->get_user());
                $db_trm->load_by_name($trm->name(), $msg);
                if ($db_trm->id() == 0) {
                    // a finding, because the user is told by save_term_links (IMPORT_TERM_NOT_FOUND)
                    log_finding('term "' . $trm->name() . '" assigned to view "' . $this->name()
                        . '" is not in the database');
                } else {
                    $lnk->set_term($db_trm);
                }
            }
        }
    }

    /**
     * save the terms that the import assigns to this view e.g. "Pi" to "Mathematical constant",
     * after the view save, because the link is saved with the view id; the save of a link that
     * is already in the database changes nothing (get_similar)
     *
     * @param user_message $msg ok or the warning of an assigned term that is not in the database
     * @return bool true if all assigned terms with a database id have been saved
     */
    function save_term_links(user_message $msg): bool
    {
        foreach ($this->trm_msk_lst?->lst() ?? [] as $lnk) {
            $trm = $lnk->term();
            if ($trm == null or $trm->id() == 0) {
                // e.g. a term of a later import file, so the assignment is no error of this view and
                // only informs; the import mapping has already logged the missing term
                $msg->add(msg_id::IMPORT_TERM_NOT_FOUND, [
                    msg_id::VAR_NAME => $trm?->name() ?? '',
                    msg_id::VAR_ID => $this->dsp_id()
                ], ok: true);
            } else {
                $lnk->set_view($this);
                $lnk->save($msg);
            }
        }
        return $msg->is_ok();
    }

    /**
     * create an SQL statement to retrieve the user changes of the current view
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation e.g. standard for values and results
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_user_changes(
        sql_creator   $sc,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]));
        $sc->set_fields(array_merge(
            view_db::FLD_NAMES_USR,
            view_db::FLD_NAMES_NUM_USR
        ));
        return parent::load_sql_user_changes($sc, $sc_par_lst);
    }


    /*
     * save helper
     */

    /**
     * @return array with the reserved view names
     */
    protected function reserved_names(): array
    {
        return views::RESERVED_NAMES;
    }

    /**
     * @return array with the fixed view names for db read testing
     */
    protected function fixed_names(): array
    {
        return views::FIXED_NAMES;
    }

    /**
     * delete the view component links of linked to this view
     *
     * @param user_message $msg the message for the user why deleting the view links has failed and a suggested solution
     * @return bool true if the view links has been deleted
     */
    function del_links(user_message $msg): bool
    {
        // collect all component links where this view is used
        $lnk_lst = new component_link_list($this->get_user());
        $lnk_lst->load_by_view($this, $msg);

        // if there are links, delete if not used by anybody else than the user who has requested the deletion
        // or exclude the links for the user if the link is used by someone else
        if (!$lnk_lst->is_empty()) {
            $lnk_lst->del($msg);
        }

        // collect all view relations where this view is used
        $mrl_lst = new view_relation_list($this->get_user());
        $mrl_lst->load_by_view($this, $msg);

        // if there are links, delete if not used by anybody else than the user who has requested the deletion
        // or exclude the links for the user if the link is used by someone else
        if (!$mrl_lst->is_empty()) {
            $mrl_lst->del($msg);
        }
        return $msg->is_ok();
    }


    /*
     * sql write fields
     */

    /**
     * get a list of all database fields that might be changed
     * excluding the internal fields e.g. the database id
     * field list must be corresponding to the db_fields_changed fields
     *
     * @param sql_type_list $sc_par_lst only used for link objects
     * @return array list of all database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        return array_merge(
            parent::db_fields_all(),
            [
                view_fields::FLD_TYPE,
                fields::FLD_STYLE,
            ],
            parent::db_fields_all_sandbox()
        );
    }

    /**
     * get a list of database field names, values and types that have been updated
     *
     * @param view|db_object_seq_id $obj the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list 3 entry arrays with the database field name, the value and the sql type that have been updated
     */
    function db_fields_changed(
        view|db_object_seq_id $obj,
        user_message          $msg,
        sql_type_list         $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $sc = new sql_creator();
        $do_log = $sc_par_lst->incl_log();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        $lst = parent::db_fields_changed($obj, $msg, $sc_par_lst);
        if ($obj->type_id($msg) !== $this->type_id($msg)) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . view_fields::FLD_TYPE,
                    $sys->typ_lst->cng_fld->id($table_id . view_fields::FLD_TYPE),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            global $sys;
            if ($this->type_id($msg) < 0) {
                $msg->add(msg_id::VIEW_TYPE_MISSING, [
                    msg_id::VAR_TYPE => $this->type_id($msg),
                    msg_id::VAR_NAME => $this->dsp_id()
                ]);
            }
            $lst->add_type_field(
                view_fields::FLD_TYPE,
                type_object::FLD_NAME,
                $this->type_id($msg),
                $obj->type_id($msg),
                $sys->typ_lst->msk_typ
            );
        }
        if ($obj->get_style_id() !== $this->get_style_id()) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_STYLE,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_STYLE),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            global $sys;
            // TODO Prio 2 move to id function of type list
            if ($this->get_style_id() < 0) {
                $msg->add(msg_id::VIEW_STYLE_MISSING, [
                    msg_id::VAR_TYPE => $this->get_style_id(),
                    msg_id::VAR_NAME => $this->dsp_id()
                ]);
            }
            $lst->add_type_field(
                fields::FLD_STYLE,
                view_style::FLD_NAME,
                $this->get_style_id(),
                $obj->get_style_id(),
                $sys->typ_lst->msk_sty
            );
        }
        return $lst->merge($this->db_changed_sandbox_list($obj, $sc_par_lst));
    }


    /*
     * sql fields
     */

    /**
     * @return array with all fields names of this view object
     */
    protected function all_fields(): array
    {
        return array_merge(
            view_db::FLD_NAMES,
            view_db::FLD_NAMES_USR,
            view_db::FLD_NAMES_NUM_USR,
            array(user_db::FLD_ID));
    }

}
