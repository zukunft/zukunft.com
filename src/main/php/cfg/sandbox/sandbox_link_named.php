<?php

/*

    model/sandbox/sandbox_link_named.php - adding the description and type field to the _sandbox superclass
    ------------------------------------

    The main sections of this object are
    - object vars:       the variables of this sandbox object
    - construct and map: including the mapping of the db row to this sandbox object
    - api:               create an api array for the frontend and set the vars based on a frontend api message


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

namespace Zukunft\ZukunftCom\main\php\cfg\sandbox;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_link.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
//include_once paths::MODEL_LOG . 'change_log_list.php';
include_once paths::MODEL_HELPER . 'combine_named.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'type_list.php';
include_once paths::MODEL_HELPER . 'type_object.php';
// loaded via word_db.php; language.php extends type_object, which may still be in the include chain here
//include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_HELPER . 'IdObject.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;

class sandbox_link_named extends sandbox_link
{

    /*
     * object vars
     */

    // the word, triple, verb oder formula description that is shown as a mouseover explain to the user
    // if description is NULL the database value should not be updated
    // or for triples the description that may differ from the generic created text
    // e.g. Zurich AG instead of Zurich (company)
    // if the description is empty the generic created name is used
    protected ?string $name = '';   // simply the object name, which cannot be empty if it is a named object
    public ?string $description = null;

    // database id of the type used for named link user sandbox objects with predefined functionality
    // which is actually only triple at the moment
    // repeating _sandbox_typed, because php 8.1 does not yet allow multi extends
    public ?int $type_id = null;


    /*
     * construct and map
     */

    function reset(bool $keep_user = false): void
    {
        parent::reset($keep_user);
        $this->description = null;
        $this->type_id = null;
    }

    /**
     * map the database fields to the object fields
     * to be extended by the child object
     *
     * @param array|null $db_row with the data directly from the database
     * @param bool $load_std true if only the standard user sandbox object is loaded
     * @param bool $allow_usr_protect false for using the standard protection settings for the default object used for all users
     * @param string $id_fld the name of the id field as set in the child class
     * @param string $name_fld the name of the name field as set in the child class
     * @param string $type_fld the name of the type field as defined in this child class
     * @return bool true if the word is loaded and valid
     */
    function row_mapper_sandbox(
        ?array       $db_row,
        user_message $msg,
        bool         $load_std = false,
        bool         $allow_usr_protect = true,
        string       $id_fld = '',
        string       $name_fld = '',
        string       $type_fld = ''
    ): bool
    {
        $result = parent::row_mapper_sandbox($db_row, $msg, $load_std, $allow_usr_protect, $id_fld);
        if ($result) {
            if (array_key_exists($name_fld, $db_row)) {
                if ($db_row[$name_fld] != null) {
                    $this->set_name($db_row[$name_fld]);
                }
            }
            if (array_key_exists(fields::FLD_DESCRIPTION, $db_row)) {
                $this->description = $db_row[fields::FLD_DESCRIPTION];
            }
            if (array_key_exists($type_fld, $db_row)) {
                $this->type_id = $db_row[$type_fld];
            }
        }
        return $msg->is_ok();
    }

    /**
     * set the type based on the api json
     * @param array $api_json the api json array with the values that should be mapped
     * @param user_message $msg if the mapping is incomplete the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        parent::api_mapper($api_json, $msg);

        if (array_key_exists(json_fields::NAME, $api_json)) {
            $this->set_name($api_json[json_fields::NAME]);
        }
        // also an empty description, which a user sends to clear the description, like sandbox_named::api_mapper
        if (array_key_exists(json_fields::DESCRIPTION, $api_json)) {
            if ($api_json[json_fields::DESCRIPTION] !== null) {
                $this->description = $api_json[json_fields::DESCRIPTION];
            }
        }
        if (array_key_exists(json_fields::TYPE, $api_json)) {
            // the requesting user normally comes from the message, but the frontend write bridge
            // (MapObject::convertToDb) maps with a message that has no user set, so fall back to
            // the object's own user (the requesting user the object was created with); set_type_id
            // needs a non-null user for the permission check
            $this->set_type_id($api_json[json_fields::TYPE], $msg);
        }
        return $msg->is_ok();
    }

    /**
     * set the vars of this named link object based on the given json without writing to the database
     * import the name and description of a sandbox link object
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_mapper(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        parent::import_mapper($in_ex_json, $msg, $dto);;

        // reset of object not needed, because the calling function has just created the object
        // name is not mandatory because might be generated based on the link
        if (key_exists(json_fields::NAME, $in_ex_json)) {
            $this->set_name($in_ex_json[json_fields::NAME]);
        }

        // fill up the object if it has only the name, so that the id is not lost on import
        if ($this->no_id_but_name()) {
            if ($dto != null) {
                $cac_obj = $dto->get_object_by_name($this, $msg);
                if ($cac_obj != null) {
                    $this->fill($cac_obj, $this->get_user());
                }
            }
        }

        if (key_exists(json_fields::DESCRIPTION, $in_ex_json)) {
            $this->description = $in_ex_json[json_fields::DESCRIPTION];
        }

        return $msg->is_ok();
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
        $vars = parent::api_json_array($typ_lst, $msg, $usr);

        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        if ($typ_lst->with_excluded()) {
            $vars[json_fields::NAME] = $this->name(true);
        } else {
            $vars[json_fields::NAME] = $this->name();
        }
        $vars[json_fields::DESCRIPTION] = $this->get_description();
        $vars[json_fields::TYPE] = $this->type_id($msg);

        return $vars;
    }


    /*
     * translation
     */

    // the load, save, ownership change and delete of the translations are in sandbox like for a named object,
    // which uses the texts of a named link given here (docs/llm/log/2026-12-08_language_L3b.md)

    /**
     * @return array the json fields of the texts that can be translated, the same as of a named object
     */
    function translation_fields(): array
    {
        return translation::JSON_FIELDS;
    }

    /**
     * set the texts of this named link from a translation
     * a translation without name keeps the name e.g. the generated name of a triple
     * @param translation $trl the texts of one language
     */
    function set_translation(translation $trl): void
    {
        if ($trl->name !== null) {
            $this->set_name($trl->name);
        }
        $this->set_description($trl->description);
    }

    /**
     * @param array $db_row a row of load_sql_translations
     * @return translation the texts of the row
     */
    function translation_from_row(array $db_row): translation
    {
        $trl = new translation($db_row[language::FLD_ID]);
        $trl->name = $db_row[$this->name_field()];
        $trl->description = $db_row[fields::FLD_DESCRIPTION];
        return $trl;
    }

    /**
     * @return array the database fields of the texts that can be translated
     */
    function translation_db_fields(): array
    {
        return [$this->name_field(), fields::FLD_DESCRIPTION];
    }

    /**
     * the copy of a translation keeps the linked objects, because the change log of a link names them
     * @param translation $trl the texts of one language
     * @return sandbox_link_named a copy of this link with the id, the user, the links, the language and the texts
     */
    function translation_object(translation $trl): sandbox_link_named
    {
        $obj = parent::translation_object($trl);
        $this->set_link_objects($obj);
        return $obj;
    }


    /*
     * set and get
     */

    /**
     * set the name of this named user sandbox link object
     * set and get of the name is needed to use the same function for phrase or term
     *
     * @param string $name the name of this named user sandbox object e.g. word set in the related object
     * @return void
     */
    function set_name(string $name): void
    {
        $this->name = $name;
    }

    /**
     * get the name of the word object
     *
     * @return string the name from the object e.g. word using the same function as the phrase and term
     */
    function name(bool $ignore_excluded = false): string|null
    {
        if (!$this->is_excluded() or $ignore_excluded) {
            return $this->name;
        } else {
            return null;
        }
    }

    /**
     * get the name of the word object or null
     *
     * @return string|null the name from the object e.g. word using the same function as the phrase and term
     */
    function name_or_null(): ?string
    {
        if ($this->name == null) {
            return null;
        } else {
            // TODO Prio 1 check where excluded names must be null instead of an empty string
            if (!$this->is_excluded()) {
                return $this->name;
            } else {
                return null;
            }
        }
    }

    /**
     * dummy function that should always be overwritten by the child object
     * @return string
     */
    function name_field(): string
    {
        return log_missing_overwrite_warning('name_field', $this::class);
    }

    /**
     * create a clone and update the name (mainly used for unit testing)
     * but keep the unique db id
     *
     * @param string $name the target name
     * @return $this a clone with the name changed
     */
    function cloned_named(string $name): sandbox_link_named
    {
        $obj_cpy = parent::clone_reset(true);
        $obj_cpy->id = $this->id;
        $obj_cpy->set_fob($this->fob());
        $obj_cpy->set_tob($this->tob());
        $obj_cpy->set_name($name);
        return $obj_cpy;
    }

    /**
     * set the description of this named user sandbox link object which explains the object for the user
     * set and get of the description is needed to use the same function for phrase or term
     *
     * @param string|null $description the name of this named user sandbox object e.g. word set in the related object
     * @return void
     */
    function set_description(?string $description): void
    {
        $this->description = $description;
    }

    /**
     * get the description of the sandbox link object
     * if the object is excluded null is returned
     * to check the value before the exclusion access the var direct via $this->description
     *
     * @return string|null the description from the object e.g. word using the same function as the phrase and term
     */
    function get_description(): ?string
    {
        if ($this->is_excluded()) {
            return null;
        } else {
            return $this->description;
        }
    }

    /**
     * set the database id of the type
     *
     * @param int|null $type_id the database id of the type
     * @param user_message $msg with the requesting user; enriched with a warning if the permission is missing
     * @return bool true if the type has been set, false if the requesting user is not permitted
     */
    function set_type_id(?int $type_id, user_message $msg): bool
    {
        $result = false;
        // fall back to the object user if the message carries no requesting user (e.g. an internal call)
        $usr_req = $msg->usr ?? $this->get_user();
        if ($usr_req->can_set_type_id()) {
            $this->type_id = $type_id;
            $result = true;
        } else {
            $lib = new library();
            $msg->add(msg_id::NOT_ALLOWED_TO, [
                msg_id::VAR_USER_NAME => $usr_req->name(),
                msg_id::VAR_USER_PROFILE => $usr_req->profile_code_id(),
                msg_id::VAR_NAME => fields::FLD_TYPE_NAME,
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class)
            ]);
        }
        return $result;
    }

    /**
     * @return int|null the database id of the type
     */
    function type_id(user_message $msg): ?int
    {
        return $this->type_id;
    }

    /**
     * set the type based on the given code id and type list
     *
     * @param string|null $code_id the code id that should be added to this view
     * @param type_list $typ_lst the parent object specific preloaded list of types
     * @param msg_id $msg_id the id of the message used to report a missing type
     * @param user_message $msg with the requesting user; enriched with a missing-type or permission warning
     * @return bool true if the type has been set, false if the code id is unknown or not permitted
     */
    function set_type_by_code_id(
        ?string      $code_id,
        type_list    $typ_lst,
        msg_id       $msg_id,
        user_message $msg
    ): bool
    {
        $result = true;
        if ($code_id == null) {
            $this->type_id = null;
        } else {
            if ($typ_lst->has_code_id($code_id)) {
                $result = $this->set_type_id($typ_lst->id($code_id), $msg);
            } else {
                $msg->add_warning_with_vars($msg_id, [
                    msg_id::VAR_NAME => $code_id
                ]);
                $this->type_id = null;
                $result = false;
            }
        }
        return $result;
    }

    /**
     * set the type based on the given name and type list
     * should only be used if the code id is missing
     * TODO Prio 2 if the code id is given and the type name differs rename the type for the user
     *
     * @param string|null $name the code id that should be added to this view
     * @param type_list $typ_lst the parent object specific preloaded list of types
     * @param msg_id $msg_id the id of the message used to report a missing type
     * @param user_message $msg with the requesting user; enriched with a missing-type or permission warning
     * @return bool true if the type has been set, false if the name is unknown or not permitted
     */
    function set_type_by_name(
        ?string      $name,
        type_list    $typ_lst,
        msg_id       $msg_id,
        user_message $msg
    ): bool
    {
        $result = true;
        if ($name == null) {
            $this->type_id = null;
        } else {
            if ($typ_lst->has_name($name)) {
                $result = $this->set_type_id($typ_lst->id_by_name($name), $msg);
            } else {
                $msg->add_warning_with_vars($msg_id, [
                    msg_id::VAR_NAME => $name
                ]);
                $this->type_id = null;
                $result = false;
            }
        }
        return $result;
    }

    /**
     * get the term corresponding to the given name
     * in this case, if a formula or verb with the same name already exists, get it
     * @param string|null $name the name of the term to search for
     * @param user_message $msg to collect the error messages and suggested solutions for the calling user
     * @return term|null a term with the given name or null if no term is found
     */
    function get_term_by_name(string|null $name, user_message $msg): term|null
    {
        $result = null;
        if ($name !== null) {
            $trm = new term($this->get_user());
            if ($trm->load_standard_by_name($name, $msg)) {
                $result = $trm;
            } else {
                if ($trm->load_by_name($name, $msg)) {
                    $result = $trm;
                }
            }
            $trm->load_by_name($name, $msg);
        }
        return $result;
    }


    /*
     * cast
     */

    /**
     * same as in cfg/sandbox/sandbox_named, but php does not yet allow multi extends
     * @param object $api_obj frontend API objects that should be filled with unique object name
     */
    function fill_api_obj(object $api_obj, user_message $msg): void
    {
        parent::fill_api_obj($api_obj, $msg);

        $api_obj->set_name($this->name());
        $api_obj->description = $this->description;
        $api_obj->set_type_id($this->type_id($msg));
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param sandbox_link_named|CombineObject|db_object_seq_id $std_obj the norm object as saved in the database
     * @param sandbox_link_named|CombineObject|db_object_seq_id $result empty clone of the target user object
     * @return sandbox_link_named|CombineObject|db_object_seq_id the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        sandbox_link_named|CombineObject|db_object_seq_id $std_obj,
        sandbox_link_named|CombineObject|db_object_seq_id $result
    ): sandbox_link_named|CombineObject|db_object_seq_id
    {
        parent::delta($std_obj, $result);
        if ($std_obj->name !== $this->name) {
            $result->name = $this->name;
        }
        // null and '' both mean no description, like sandbox_named::delta, so an empty description clears
        // only a standard description for the user
        if (($std_obj->description ?? '') !== ($this->description ?? '')) {
            $result->description = $this->description;
        }
        if ($std_obj->type_id !== $this->type_id) {
            $result->type_id = $this->type_id;
        }
        return $result;
    }

    /**
     * create human-readable messages of the differences between the linked named objects
     * the type is added by the child object (e.g. triple) that knows the type name
     * @param sandbox_link_named|CombineObject|db_object_seq_id $obj which might be different to this object
     * @param bool $ex_def if true excluding differences in fields with a default value like the type
     * @return user_message the human-readable messages of the differences
     */
    function diff_msg(sandbox_link_named|CombineObject|db_object_seq_id $obj, bool $ex_def = false): user_message
    {
        $msg = parent::diff_msg($obj, $ex_def);
        $lib = new library();
        if ($this->name() != $obj->name()) {
            $msg->add(msg_id::DIFF_NAME, [
                msg_id::VAR_NAME => $obj->name(),
                msg_id::VAR_NAME_CHK => $this->name(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_SANDBOX_NAME => $this->dsp_id(),
            ]);
        }
        if ($this->get_description() != $obj->get_description()) {
            $msg->add(msg_id::DIFF_DESCRIPTION, [
                msg_id::VAR_NAME => $obj->get_description(),
                msg_id::VAR_NAME_CHK => $this->get_description(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_SANDBOX_NAME => $this->dsp_id(),
            ]);
        }
        return $msg;
    }

    /**
     * check if the named object in the database needs to be updated
     *
     * @param sandbox_link_named|sandbox_link|CombineObject|IdObject $db_obj the word as saved in the database
     * @param user_message $msg to collect the messages
     * @return bool true if this word has infos that should be saved in the database
     */
    function needs_db_update(sandbox_link_named|sandbox_link|CombineObject|IdObject $db_obj, user_message $msg): bool
    {
        $result = parent::needs_db_update($db_obj, $msg);
        if ($this->name != null) {
            if ($this->name != $db_obj->name) {
                $result = true;
            }
        }
        if ($this->description != null) {
            if ($this->description != $db_obj->description) {
                $result = true;
            }
        }
        if ($this->type_id != null) {
            if ($this->type_id != $db_obj->type_id) {
                $result = true;
            }
        }
        return $result;
    }

    function no_id_but_name(): bool
    {
        $result = false;
        if ($this->id() == 0 or $this->id() == null) {
            if ($this->name(true) != '' and $this->name(true) != null) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * avoid duplicates
     * if any of the unit keys of the object matches true is returned
     * @param sandbox_link_named|combine_named|type_object|sandbox|null $obj_to_check the object used for the comparison
     * @return bool true if the objects should not be in the database at the same time
     */
    function is_similar(sandbox_link_named|combine_named|type_object|sandbox|null $obj_to_check): bool
    {
        $result = parent::is_similar($obj_to_check);

        if ($this::class == $obj_to_check::class) {
            if ($this->name() == $obj_to_check->name()) {
                $result = true;
            }
        }

        return $result;
    }

    /**
     * can merge if all unique keys match
     * check that the given object is by all unique keys the same as the actual object
     * @param sandbox_link_named|sandbox_link|combine_named|type_object|sandbox|null $obj_to_check the object used for the comparison
     * @return bool true if the objects should not be in the database at the same time
     */
    function is_same(sandbox_link_named|sandbox_link|combine_named|type_object|sandbox|null $obj_to_check): bool
    {
        $result = parent::is_same($obj_to_check);

        if ($this::class == $obj_to_check::class) {
            if ($this->name() != $obj_to_check->name()) {
                $result = false;
            }
        } else {
            $result = false;
        }

        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this named link object based on the given object
     * if the id is set in the given word loaded from the database, but this import word does not yet have the db id, set the id.
     * if the given name is not set (null) the given name is not remove.
     * if the given name is an empty string the given name is removed.
     *
     * @param sandbox_link_named|CombineObject|db_object_seq_id $obj word with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(sandbox_link_named|CombineObject|db_object_seq_id $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);

        if ($obj::class == phrase::class or $obj::class == term::class) {
            $obj = $obj->obj();
        }
        // a given type is the change e.g. of the update put, so it is kept like the given name
        if ($this->type_id === null and $obj->type_id != null) {
            $this->type_id = $obj->type_id;
        }
        if ($this->name === null and $obj->name != null) {
            $this->name = $obj->name;
        }
        // also an empty description, because it can be the overwrite of a user that clears the standard description
        if ($this->description === null and $obj->description !== null) {
            $this->description = $obj->description;
        }

        return $msg;
    }

    /**
     * check if the id parameters are supposed to be changed
     * @param sandbox_named|db_object_seq_id $db_rec the object data as it is now in the database
     * @return bool true if one of the object id fields has been changed
     */
    function is_key_updated(sandbox_named|db_object_seq_id $db_rec): bool
    {
        $result = parent::is_key_updated($db_rec);

        if ($db_rec->name <> $this->name) {
            $result = True;
        }

        return $result;
    }

    /**
     * only the link fields (e.g. from, verb and to of a triple) identify the database row of a
     * named link object: a change of the name alone is a normal field update or a name in the
     * user overlay row (e.g. user_triples has its own name columns), so the database id and the
     * related values stay; the name still counts as a key update (see is_key_updated above) so
     * that the duplicate name check of sandbox::save keeps running on a rename
     *
     * @param sandbox_named|db_object_seq_id $db_rec the database record before the saving
     * @return bool true only if the changed link fields identify the database row
     */
    function is_id_key_updated(sandbox_named|db_object_seq_id $db_rec): bool
    {
        return parent::is_key_updated($db_rec);
    }

    /**
     * just to double-check if the get similar function is working correctly
     * so if the formulas "millions" is compared with the word "millions" this function returns true
     * in short: if two objects are similar by this definition, they should not be both in the database
     * @param null|object $obj_to_check the object used for the comparison
     * @return bool true if the objects represent the same
     */
    function is_similar_named(?object $obj_to_check): bool
    {
        $result = false;
        if ($obj_to_check != null) {
            if ($this::class == $obj_to_check::class) {
                $result = $this->is_same_std($obj_to_check);
            } else {
                if ($this->name() == $obj_to_check->name()) {
                    $result = true;
                }
            }
        }
        return $result;
    }

    /**
     * check if an object with the unique key already exists
     * returns null if no similar object is found
     * or returns the object with the same unique key that is not the actual object;
     * any warning or error message needs to be created in the calling function
     * e.g. if the user tries to create a formula named "millions"
     *      but a word with the same name already exists, a term with the word "millions" is returned
     *      in this case the calling function should suggest the user to name the formula "scale millions"
     *      to prevent confusion when writing a formula where all words, phrases, verbs and formulas should be unique
     * @param user_message $msg the user who has requested the update and the object to collect the potential reject messages
     * @return type_object|sandbox|null a filled object that links the same objects
     *                      or null if nothing similar has been found
     */
    function get_similar(user_message $msg): type_object|sandbox|null
    {
        $sim = parent::get_similar($msg);

        if ($sim == null) {
            // check potential duplicate by name
            // for triples it needs to be checked if a term (word, verb or formula) with the same name already exist
            if ($this::class == triple::class) {
                $trm = $this->get_term_by_name($this->name(), $msg);
                if ($trm != null) {
                    $sim = $trm->obj();
                    if (!$this->is_similar_named($sim)) {
                        log_err_msg($this->dsp_id() . ' is supposed to be similar to ' . $sim->dsp_id() . ', but it seems not', $msg);
                    }
                } else {
                    $trp = new triple($this->get_user());
                    $trp->load_by_name_generated($this->name(), $msg);
                    if ($trp->id() > 0) {
                        $trp->reload_objects($msg);
                        log_debug($this->dsp_id() . ' has the same name is the standard name of the triple "' . $trp->dsp_id() . '"');
                        $sim = $trp;
                    }
                }
            } else {
                log_err_msg($this->dsp_id() . ' is not expected to be a named sandbox link object', $msg);
            }
        }

        return $sim;
    }


    /*
     * log read
     */

    /**
     * get the description of the latest change related to this object
     * @param user $usr who has requested to see the change
     * @param user_message $msg to collect any problem while loading the change
     * @return string the description of the latest change
     */
    function log_last_msg(user $usr, user_message $msg): string
    {
        $log = new change_log_list();
        $log->load_obj_last($this, $usr, $msg);
        return $log->first_msg();
    }

    /**
     * get the description of the latest change related to this object and the given field
     * @param user $usr who has requested to see the change
     * @param user_message $msg to collect any problem while loading the change
     * @param string $fld the field name to filter the changes
     * @return string the description of the latest change
     */
    function log_last_field_msg(user $usr, user_message $msg, string $fld): string
    {
        $log = new change_log_list();
        $log->load_obj_field_last($this, $usr, $msg, $fld);
        return $log->first_msg();
    }


    /*
     * sql write
     */

    /**
     * create the sql statement to add a new named sandbox object e.g. word to the database
     * TODO Prio 2 add qp merge
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_par $qp
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id and name fields
     * @param string $id_fld_new
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst_sub the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert_key_field(
        sql_creator        $sc,
        sql_par            $qp,
        sql_par_field_list $fvt_lst,
        string             $id_fld_new,
        user_message       $msg,
        sql_type_list      $sc_par_lst_sub = new sql_type_list()
    ): sql_par
    {
        // set some var names to shorten the code lines
        $usr_tbl = $sc_par_lst_sub->is_usr_tbl();
        $ext = sql::NAME_SEP . sql_creator::FILE_INSERT;

        // list of parameters actually used in order of the function usage
        $sql = '';

        $qp_lnk = parent::sql_insert_key_field($sc, $qp, $fvt_lst, $id_fld_new, $msg, $sc_par_lst_sub);

        // create the sql to insert the row
        $fvt_insert = $fvt_lst->get($this->name_field(), $msg);
        if ($fvt_insert !== null) {
            $fvt_insert_list = new sql_par_field_list();
            $fvt_insert_list->add($fvt_insert);
            $sc_insert = clone $sc;
            $qp_insert = $this->sql_common($sc_insert, $sc_par_lst_sub, $ext);
            $sc_par_lst_sub->add(sql_type::SELECT_FOR_INSERT);
            if ($sc->db_type == sql_db::MYSQL) {
                $sc_par_lst_sub->add(sql_type::NO_ID_RETURN);
            }
            $qp_insert->sql = $sc_insert->create_sql_insert(
                $fvt_insert_list, $sc_par_lst_sub, true, '', '', '', $id_fld_new);
            $qp_insert->par = [$fvt_insert->value];

            // add the insert row to the function body
            //$sql .= ' ' . $qp_insert->sql . '; ';

            // get the new row id for MySQL db
            if ($sc->db_type == sql_db::MYSQL and !$usr_tbl) {
                $sql .= ' ' . sql::LAST_ID_MYSQL . $sc->var_name_row_id($sc_par_lst_sub) . '; ';
            }

            $qp->sql = $qp_lnk->sql . ' ' . $sql;
            $qp->par_fld_lst = $qp_lnk->par_fld_lst;
            $qp->par_fld = $fvt_insert;
        }

        return $qp;
    }


    /*
     * sql write fields
     */

    /**
     * get a list of all database fields that might be changed of the named link object
     * excluding the internal fields e.g. the database id
     * field list must be corresponding to the db_fields_changed fields
     *
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return array list of all database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        return array_merge(
            parent::db_all_fields_link($sc_par_lst),
            [
                $this->name_field(),
                fields::FLD_DESCRIPTION
            ]);
    }

    /**
     * get a list of database field names, values and types that have been updated
     * of the object to combine the list with the list of the child object e.g. word
     *
     * @param sandbox_link_named|db_object_seq_id $obj the same named sandbox as this to compare which fields have been changed
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list with the field names of the object and any child object
     */
    function db_fields_changed(
        sandbox_link_named|db_object_seq_id $obj,
        user_message                        $msg,
        sql_type_list                       $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        $sc = new sql_creator();
        $do_log = $sc_par_lst->incl_log();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        $lst = parent::db_fields_changed($obj, $msg, $sc_par_lst);
        // for insert statements of user sandbox rows user id fields always needs to be included
        $lst->add_name_and_description($this, $obj, $do_log, $table_id,
            $sc_par_lst->is_usr_tbl() and $sc_par_lst->is_update());
        return $lst;
    }


    /*
     * settings
     */

    /**
     * @return bool true if this sandbox object has a name as unique key
     * final function overwritten by the child object
     */
    function is_named_obj(): bool
    {
        return true;
    }

}