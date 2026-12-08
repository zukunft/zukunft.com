<?php

/*

    model/sandbox/sandbox_named.php - the superclass for handling user-specific named objects including the database saving
    -------------------------------

    This superclass should be used by the classes words, formula, ... to enable user-specific values and links

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this word object
    - construct and map: including the mapping of the db row to this word object
    - api:               create an api array for the frontend and set the vars based on a frontend api message
    - set and get:       to capsule the vars from unexpected changes
    - modify:            change potentially all variables of this sandbox object
    - cast:              create an api object and set the vars from an api json
    - load:              database access object (DAO) functions
    - load sql:          create the sql statements for loading from the db
    - im- and export:    create an export object and set the vars from an import object
    - info:              functions to make code easier to read
    - log read:          read related log messages
    - log write:         write changes to the log table
    - add:               insert a new row the database
    - save helper:       to support updating the database
    - sql write:         sql statement creation to write to the database
    - sql write fields:  field list for writing to the database
    - internal:          e.g. to generate the name based on the link
    - debug:             internal support functions for debugging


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

    Copyright (c) 1995-2024 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\cfg\sandbox;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

//include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_message.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_HELPER . 'combine_named.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'type_object.php';
// loaded via word_db.php; language.php extends type_object, which may still be in the include chain here
//include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
//include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_action.php';
//include_once paths::MODEL_LOG . 'change_link.php';
//include_once paths::MODEL_LOG . 'change_log_list.php';
//include_once paths::MODEL_PHRASE . 'term.php';
//include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::MODEL_WORD . 'word.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_HELPER . 'IdObject.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;

class sandbox_named extends sandbox
{

    /*
     * db const
     */

    // object specific database and JSON object field names
    // *_SQL_TYP is the sql data type used for the field
    const string FLD_NAME = 'name';
    const sql_field_type FLD_NAME_SQL_TYP = sql_field_type::NAME; // in many cases overwritten by NAME_UNIQUE
    // the name extension of the statement that loads the translations of all users e.g. word_by_translations
    const string QUERY_TRANSLATIONS = 'translations';


    /*
     * object vars
     */

    // database fields only used for objects that have a name
    // simply the object name, which is only null if the object has not yet been written to the database
    public ?string $name = null;
    // the object description that is shown as a mouseover explain to the user
    // if description is NULL the database value should not be updated
    public ?string $description = null;
    // cache value of the number of objects that use this object
    // also used as a fallback value for sorting if the impact is missing or incomplete
    public ?int $usage = null {
        /**
         * @return int|null a higher number indicates a higher usage
         */
        get {
            // TODO Prio 2 calculate usage from criteria if useful or requested
            return $this->usage;
        }
        /**
         * set the value to rank the named sandbox object by usage
         * @param int|null $usage the new value for the usage
         */
        set(int|null $usage) {
            // TODO Prio 2 remember refresh timestamp to avoid too many updates
            $this->usage = $usage;
        }
    }
    // the texts in other languages e.g. from the import; null if not given, so that the save keeps the translations
    public ?translation_list $trl_lst = null;


    /*
     * construct and map
     */

    /**
     * reset all object vars of this object to the null or default value
     * used e.g. the cleanup the object before the import mapping
     * @param bool $keep_user set to true to keep the original user
     */
    function reset(bool $keep_user = false): void
    {
        parent::reset($keep_user);

        $this->set_name(null);
        $this->description = null;
        $this->usage = null;
        $this->trl_lst = null;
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
     * @return bool true if the word is loaded and valid
     */
    function row_mapper_sandbox(
        ?array       $db_row,
        user_message $msg,
        bool         $load_std = false,
        bool         $allow_usr_protect = true,
        string       $id_fld = '',
        string       $name_fld = ''
    ): bool
    {
        $result = parent::row_mapper_sandbox($db_row, $msg, $load_std, $allow_usr_protect, $id_fld);
        if ($result) {
            if (array_key_exists($name_fld, $db_row)) {
                $this->set_name($db_row[$name_fld]);
                $this->log_missing_translation($db_row, $name_fld, $msg);
            }
            if (array_key_exists(fields::FLD_DESCRIPTION, $db_row)) {
                $this->description = $db_row[fields::FLD_DESCRIPTION];
            }
            if (array_key_exists(fields::FLD_USAGE, $db_row)) {
                $this->set_usage($db_row[fields::FLD_USAGE]);
            }
        }
        // TODO Prio 1 use $msg->is_ok() as prefered return var!
        // false if something on the mapping has failed even if the row has been loaded to avoid that a a half loaded row is used as a correct loaded row
        return ($result and $msg->is_ok());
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
        // also an empty description, which a user sends to clear the description; a missing key or null means
        // "not changed" (see sandbox_named::delta for when '' counts as a change)
        if (array_key_exists(json_fields::DESCRIPTION, $api_json)) {
            if ($api_json[json_fields::DESCRIPTION] !== null) {
                $this->description = $api_json[json_fields::DESCRIPTION];
            }
        }
        // the usage is set by an internal batch and cannot be set by the api

        return $msg->is_ok();
    }

    /**
     * function to import the core user sandbox object values from a json string
     * e.g. the share and protection settings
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
        parent::import_mapper($in_ex_json, $msg, $dto);

        // the usage is set by an internal batch and cannot be set via import
        if (key_exists(json_fields::NAME, $in_ex_json)) {
            $this->set_name($in_ex_json[json_fields::NAME]);
        }

        // fill up the object if it has only the id of the name
        if ($this->no_id_but_name()) {
            if ($dto != null) {
                $cac_obj = $dto->get_object_by_name($this, $msg);
                if ($cac_obj != null) {
                    $this->fill($cac_obj, $this->get_user());
                }
            }
        }

        if (key_exists(json_fields::DESCRIPTION, $in_ex_json)) {
            if ($in_ex_json[json_fields::DESCRIPTION] <> '') {
                $this->description = $in_ex_json[json_fields::DESCRIPTION];
            }
        }

        if (key_exists(json_fields::TRANSLATIONS, $in_ex_json)) {
            $this->trl_lst = new translation_list();
            $obj_name = $this->name() ?? '';
            $this->trl_lst->import_mapper(
                $in_ex_json[json_fields::TRANSLATIONS], $this->translation_fields(), $obj_name, $msg);
        }

        return $msg->is_ok();
    }

    /**
     * @return array the json fields of the texts that can be translated, which a child object may extend
     */
    function translation_fields(): array
    {
        return translation::JSON_FIELDS;
    }

    /**
     * write a name of a statement in a language that has been shown in the default language to the system log
     * only if the request itself is in another language, because an internal load in a language, e.g. the check
     * that a translated name is free during an import, shows nothing to the user and must not fill the log
     * @param array $db_row the row of a statement in a language with the "translated" field of the name
     * @param string $name_fld the name of the name field e.g. word_name
     * @param user_message $msg with the language of the request
     */
    private function log_missing_translation(array $db_row, string $name_fld, user_message $msg): void
    {
        $found_fld = $name_fld . sql_creator::FLD_EXT_TRANSLATED;
        if ($msg->lan_id != languages::DEFAULT_ID
            and array_key_exists($found_fld, $db_row) and $db_row[$found_fld] == 0) {
            $trl = new translation($msg->lan_id);
            $trl->log_missing($this::class, $this->name() ?? '', $msg);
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
        $vars = parent::api_json_array($typ_lst, $msg, $usr);

        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }

        $vars[json_fields::NAME] = $this->name();
        if ($typ_lst->test_mode()) {
            $vars[json_fields::DESCRIPTION] = $this->description;
        } else {
            $vars[json_fields::DESCRIPTION] = $this->get_description();
        }
        if ($this->usage != null) {
            $vars[json_fields::USAGE] = $this->usage;
        }

        return $vars;
    }


    /*
     * im- and export
     */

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
        $vars[json_fields::NAME] = $this->name();
        if ($this->description <> '') {
            $vars[json_fields::DESCRIPTION] = $this->description;
        }
        // the usage is only included in the export as an indication to validate the consistency
        if ($this->usage != null) {
            $vars[json_fields::USAGE] = $this->usage;
        }
        return $vars;
    }


    /*
     * set and get
     */

    /**
     * set the most used object vars with one set statement
     * @param int $id mainly for test creation the database id of the named user sandbox object
     * @param string $name mainly for test creation the name of the named user sandbox object
     */
    function set(int $id = 0, string $name = ''): void
    {
        $this->id = $id;

        if ($name != '') {
            $this->set_name($name);
        }
    }

    /**
     * set the name of this named user sandbox object
     * set and get of the name is needed to use the same function for phrase or term
     * the name can be set to null e.g. for the compare object
     *
     * @param string|null $name the name of this named user sandbox object e.g. word set in the related object
     * @return user_message
     */
    function set_name(?string $name): user_message
    {
        // TODO Prio 2 use user_message from calling function
        $msg = new user_message();

        if ($name != null) {
            $used_name = trim($name);
        } else {
            $used_name = $name;
        }

        if ($used_name <> $name) {
            $msg->add(msg_id::TRIM_NAME,
                [msg_id::VAR_NAME => $name]);
            $name = $used_name;
        }
        $this->name = $name;
        return $msg;
    }

    /**
     * get the name of the word object
     * TODO Prio 2 can it be merged with name_or_null() ?
     *
     * @return string|null the name from the object e.g. word using the same function as the phrase and term
     */
    function name(): string|null
    {
        return $this->name;
    }

    /**
     * get the name of the word object or null
     *
     * @return string|null the name from the object e.g. word using the same function as the phrase and term
     */
    function name_or_null(): ?string
    {
        return $this->name;
    }

    /**
     * set the description of this named user sandbox object which explains the object for the user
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
     * get the description of the sandbox object
     * if the object is excluded null is returned
     * to check the value before the exclusion access the var direct via $this->description
     *
     * @return string|null the description from the object e.g. word using the same function as the phrase and term
     */
    function get_description(): ?string
    {
        return $this->description;
    }

    /**
     * set the value to rank the sandbox object by usage and indicate to the user the impact of an exclusion
     *
     * @param int|null $usage a higher value moves the sandbox object to the top of the selection list
     * @return void
     */
    function set_usage(?int $usage): void
    {
        $this->usage = $usage;
    }

    /**
     * @return int|null a higher number indicates a higher usage
     */
    function get_usage(): ?int
    {
        return $this->usage;
    }

    /**
     * create a clone and update the name (mainly used for unit testing)
     * but keep the id a unique db id
     *
     * @param string $name the target name
     * @return $this a clone with the name changed
     */
    function cloned(string $name): sandbox_named
    {
        $obj_cpy = $this->clone_reset(true);
        $obj_cpy->id = $this->id();
        $obj_cpy->set_name($name);
        return $obj_cpy;
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param sandbox_named|CombineObject|db_object_seq_id $std_obj the norm object as saved in the database
     * @param sandbox_named|CombineObject|db_object_seq_id $result empty clone of the target user object
     * @return sandbox_named|CombineObject|db_object_seq_id the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        sandbox_named|CombineObject|db_object_seq_id $std_obj,
        sandbox_named|CombineObject|db_object_seq_id $result
    ): sandbox_named|CombineObject|db_object_seq_id
    {
        parent::delta($std_obj, $result);
        if ($std_obj->name() !== $this->name()) {
            $result->set_name($this->name());
        }
        // null and '' both mean no description, so an empty field never differs from a standard without
        // description, but an empty description differs from a standard description and clears it for the user
        if (($std_obj->get_description() ?? '') !== ($this->get_description() ?? '')) {
            $result->set_description($this->get_description());
        }
        if ($std_obj->get_usage() != $this->get_usage()) {
            $result->set_usage($this->get_usage());
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this sandbox object based on the given object
     * if the given description is not set (null) the description is not removed
     * if the given description is an empty string (not null), the description is removed
     *
     * @param sandbox_named|CombineObject|db_object_seq_id $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(sandbox_named|CombineObject|db_object_seq_id $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->name_or_null() === null and $obj->name_or_null() != null) {
            $this->set_name($obj->name());
        }
        // also an empty description, because it can be the overwrite of a user that clears the standard description
        if ($this->get_description() === null and $obj->get_description() !== null) {
            $this->set_description($obj->get_description());
        }
        if ($this->get_usage() === null and $obj->get_usage() != null) {
            $this->set_usage($obj->get_usage());
        }
        return $msg;
    }


    /*
     * cast
     */

    /**
     * get the term corresponding to this word or formula name
     * so in this case, if a formula or verb with the same name already exists, get it
     * @return term
     */
    function term(): term
    {
        $trm = new term($this->get_user());
        $trm->set_id($this->id());
        $trm->set_obj($this);
        return $trm;
    }

    /**
     * get the term corresponding to this word or formula name
     * so in this case, if a formula or verb with the same name already exists, get it
     * @param user_message $msg to collect any term retriving issues for the user
     * @return term
     */
    function get_term(user_message $msg): term
    {
        $trm = new term($this->get_user());
        $name = $this->name();
        // a term is found by its name only, so an object without name is reported instead of a fatal
        if ($name === null or $name === '') {
            $msg->add(msg_id::NAME_EMPTY, [
                msg_id::VAR_CLASS_NAME => library::class_to_name_translated($this::class)
            ]);
        } else {
            $trm->load_by_name($name, $msg);
        }
        return $trm;
    }

    /**
     * @param object $api_obj frontend API objects that should be filled with unique object name
     */
    function fill_api_obj(object $api_obj, user_message $msg): void
    {
        parent::fill_api_obj($api_obj, $msg);

        $api_obj->set_name($this->name());
        $api_obj->description = $this->description;
    }


    /*
     * load
     */

    /**
     * load a named user sandbox object by name
     * @param string $name the name of the word, triple, formula, verb, view or view component
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_name(string $name, user_message|Message $msg): int
    {
        return $this->load_by_name_in_language($name, $this->request_language($msg), $msg);
    }

    /**
     * load a named user sandbox object by its name in the given language
     * e.g. to check that a translated name is unique within its language
     * @param string $name the name in the language e.g. "Problem"
     * @param int $lan_id the database id of the language; the default language selects as load_by_name always did
     * @param user_message|Message $msg to collect the load problems
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_name_in_language(string $name, int $lan_id, user_message|Message $msg): int
    {
        global $db_con;

        log_debug($name);
        $sc = $db_con->sql_creator();
        $sc->set_language($lan_id);
        $qp = $this->load_sql_by_name($sc, $name);
        return parent::load($qp, $msg);
    }

    /**
     * load a named user sandbox object by id with its texts in the language of the request
     * @param int $id the database id of the object
     * @param user_message $msg with the language of the request and to collect the load problems
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_id(int $id, user_message $msg): int
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $sc->set_language($msg->lan_id);
        $qp = $this->load_sql_by_id($sc, $id);
        return $this->load($qp, $msg);
    }

    /**
     * @param user_message|Message $msg the message of the request or a message without a request
     * @return int the database id of the language of the request or the default language
     */
    private function request_language(user_message|Message $msg): int
    {
        $lan_id = languages::DEFAULT_ID;
        if ($msg instanceof user_message) {
            $lan_id = $msg->lan_id;
        }
        return $lan_id;
    }

    /**
     * only to suppress the polymorphic warning and to be overwritten by the child objects
     * @param string $code_id
     * @param user_message|Message $msg
     * @return int zero if not overwritten by the child object to indicate the internal error
     */
    function load_by_code_id(string $code_id, user_message|Message $msg): int
    {
        log_err_msg($this::class . ' does not have a load_by_code_id function', $msg);
        return 0;
    }


    /*
     * load sql
     */

    /**
     * create an SQL statement to retrieve a term by name from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $name the name of the term and the related word, triple, formula or verb
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_name(sql_creator $sc, string $name): sql_par
    {
        $qp = $this->load_sql($sc, sql_db::FLD_NAME);
        $sc->add_where($this->name_field(), $name, sql_par_type::TEXT_USR);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * load the object parameters for all users by the name
     *
     * @param string $name the unique database name to select the standard row
     * @param user_message $msg to collect the error messages and suggested solutions for the calling user
     * @return bool true if the standard object has been loaded
     */
    function load_standard_by_name(string $name, user_message $msg): bool
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_standard_by_name($name, $sc);

        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->row_mapper_sandbox($db_row, $msg, true, false);
            // no id after the mapping means that the expected standard row is missing
            if ($this->id() == 0) {
                $msg->add(msg_id::LOAD_STANDARD_MAPPING_FAILED, [
                    msg_id::VAR_NAME => $this->dsp_id(),
                ]);
            }
        }
        return $msg->is_ok();
    }

    /**
     * create the SQL to load the single default value always by the id or name
     * @param string $name the database row id to select the standard row
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_standard_by_name(string $name, sql_creator $sc): sql_par
    {
        $qp = new sql_par($this::class, new sql_type_list([sql_type::NORM]));
        $qp->name .= sql_db::FLD_NAME;

        $sc->set_class($this::class);
        $sc->set_name($qp->name);
        $sc->set_fields($this->all_fields());
        $sc->add_where($this->name_field(), $name);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create the sql statement to load the translations of this object of all users,
     * which are the rows of the user table in another language than the default
     *
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_translations(sql_creator $sc): sql_par
    {
        $qp = new sql_par($this::class);
        $qp->name .= self::QUERY_TRANSLATIONS;
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]));
        $sc->set_name($qp->name);
        $sc->set_fields(array_merge([user_db::FLD_ID, language::FLD_ID], $this->translation_db_fields()));
        $sc->add_where($this->id_field(), $this->id());
        $sc->add_where(language::FLD_ID, languages::DEFAULT_ID, sql_par_type::CONST_NOT);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }


    /*
     * translation
     */

    /**
     * save the object and then its translations
     * @param user_message $msg to report a failed write or a translated name that is already used
     * @param sql_type_list|array $sc_par_lst the parameters for the sql statement creation
     * @return bool true if the object and its translations have been saved
     */
    function save(user_message $msg, sql_type_list|array $sc_par_lst = []): bool
    {
        $result = parent::save($msg, $sc_par_lst);
        if ($result) {
            $result = $this->save_translations($msg);
        }
        return $result;
    }

    /**
     * save the translations of this object e.g. of the import: the owner writes the standard translation,
     * another user an own row only if it differs from the standard, and an empty translation removes the
     * row of the user; a language that the list does not name is kept
     *
     * @param user_message $msg to report a failed write or a translated name that is already used
     * @return bool true if all translations have been saved
     */
    function save_translations(user_message $msg): bool
    {
        // an object without id has not been saved, which its save has already reported
        if ($this->trl_lst == null or $this->trl_lst->is_empty() or $this->id() == 0) {
            return $msg->is_ok();
        }
        $db_trl_lst = $this->load_translation_rows($msg);
        $owner_id = $this->owner_id_loaded($msg);
        $usr_id = $this->get_user()->id;
        foreach ($this->trl_lst->lst() as $trl) {
            // the languages of one object are independent of each other
            $trl_msg = $msg->clone_reset(); // merged below
            $db_trl = $db_trl_lst[$usr_id][$trl->lan_id] ?? null;
            $std_trl = $db_trl_lst[$owner_id][$trl->lan_id] ?? null;
            $this->save_translation($trl, $db_trl, $std_trl, $usr_id == $owner_id, $trl_msg);
            $msg->merge($trl_msg);
        }
        return $msg->is_ok();
    }

    /**
     * write the translation of one language of the user of this object
     *
     * @param translation $trl the texts that the user wants
     * @param translation|null $db_trl the row of the user in the language as it is in the database
     * @param translation|null $std_trl the standard translation, which is the row of the owner in the language
     * @param bool $is_owner true if the user is the owner, whose row is the standard and never removed as unneeded
     * @param user_message $msg to report a failed write or a translated name that is already used
     */
    private function save_translation(
        translation  $trl,
        ?translation $db_trl,
        ?translation $std_trl,
        bool         $is_owner,
        user_message $msg
    ): void
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $obj = $this->translation_object($trl);
        // the row of another user that is the same as the standard is not needed, but the standard itself always is
        $not_needed = ($trl->is_empty() or (!$is_owner and $trl->is_same($std_trl)));
        if ($not_needed) {
            if ($db_trl != null) {
                $db_obj = $this->translation_object($db_trl);
                $qp = $db_obj->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG, sql_type::USER]));
                $db_con->delete($qp, 'remove translation of ' . $this->dsp_id(), $msg);
            }
        } elseif ($this->translated_name_is_free($trl, $msg)) {
            if ($db_trl == null) {
                $empty = $this->translation_object(new translation($trl->lan_id));
                $qp = $obj->sql_insert_user($sc, $empty, $msg);
                if ($db_con->insert($qp, 'add translation of ' . $this->dsp_id(), $msg, new sql_message(), true)) {
                    // the pages of the user are created from the sandbox, because the user has a row of own texts
                    $this->get_user()->set_uses_sandbox($msg);
                }
            } elseif (!$trl->is_same($db_trl)) {
                $db_obj = $this->translation_object($db_trl);
                $qp = $obj->sql_update_user($sc, $db_obj, $msg);
                if ($qp != null) {
                    $db_con->update($qp, 'update translation of ' . $this->dsp_id(), $msg);
                }
            }
        }
    }

    /**
     * a translated name is unique within its language like the name in the default language
     * TODO Prio 2 check all terms of the language once triples, formulas and verbs can be translated (language 6)
     *
     * @param translation $trl the texts in the language
     * @param user_message $msg to report that the name is already used by another object
     * @return bool true if no other object has this name in the language
     */
    private function translated_name_is_free(translation $trl, user_message $msg): bool
    {
        $result = true;
        if (($trl->name ?? '') != '') {
            $chk = $this->clone_reset(true);
            $chk_id = $chk->load_by_name_in_language($trl->name, $trl->lan_id, $msg);
            if ($chk_id != 0 and $chk_id != $this->id()) {
                global $sys;
                $msg->add(msg_id::TRANSLATION_NAME_USED, [
                    msg_id::VAR_NAME => $trl->name,
                    msg_id::VAR_LANGUAGE => $sys->typ_lst->lan->code_id($trl->lan_id),
                    msg_id::VAR_NAME_CHK => $chk->dsp_id()
                ]);
                $result = false;
            }
        }
        return $result;
    }

    /**
     * move the standard translations to the new owner: a language of the old owner that the new owner has not
     * translated becomes a row of the new owner; if the new owner has an own row of the language, that row is
     * the standard from now on and the row of the old owner stays as a normal user row
     *
     * @param user $usr the new owner
     * @param user_message $msg with the requesting user and to report a denied ownership change
     * @return bool true if the ownership has been taken
     */
    function take_ownership(user $usr, user_message $msg): bool
    {
        $old_owner_id = $this->owner_id_loaded($msg);
        $result = parent::take_ownership($usr, $msg);
        if ($result and $old_owner_id != $usr->id) {
            $db_trl_lst = $this->load_translation_rows($msg);
            foreach ($db_trl_lst[$old_owner_id] ?? [] as $lan_id => $trl) {
                if (!array_key_exists($lan_id, $db_trl_lst[$usr->id] ?? [])) {
                    $this->move_translation($trl, $old_owner_id, $usr, $msg);
                }
            }
            $result = $msg->is_ok();
        }
        return $result;
    }

    /**
     * write the standard translation of the old owner as the row of the new owner and remove the old one,
     * each with its change log entry
     * @param translation $trl the standard translation of one language
     * @param int $old_owner_id the user id of the old owner
     * @param user $new_owner the new owner
     * @param user_message $msg to report a failed write
     */
    private function move_translation(translation $trl, int $old_owner_id, user $new_owner, user_message $msg): void
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $old_usr = new user();
        $old_usr->id = $old_owner_id;
        $old_obj = $this->translation_object($trl);
        $old_obj->set_user($old_usr);
        $new_obj = $this->translation_object($trl);
        $new_obj->set_user($new_owner);
        $empty = $new_obj->translation_object(new translation($trl->lan_id));
        $qp = $new_obj->sql_insert_user($sc, $empty, $msg);
        if ($db_con->insert($qp, 'move translation to the owner of ' . $this->dsp_id(), $msg, new sql_message(), true)) {
            $qp = $old_obj->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG, sql_type::USER]));
            $db_con->delete($qp, 'move translation from the old owner of ' . $this->dsp_id(), $msg);
        }
    }

    /**
     * @param translation $trl the texts of one language
     * @return sandbox_named a copy of this object with only the id, the user, the language and the texts set,
     *                       which writes the user row of the language (sandbox::is_translation)
     */
    function translation_object(translation $trl): sandbox_named
    {
        $obj = $this->clone_reset(true);
        $obj->id = $this->id();
        $obj->lan_id = $trl->lan_id;
        $obj->set_translation($trl);
        return $obj;
    }

    /**
     * set the texts of this object from a translation; overwritten by an object with more texts e.g. the plural
     * @param translation $trl the texts of one language
     */
    function set_translation(translation $trl): void
    {
        $this->set_name($trl->name);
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
     * @return array the database fields of the texts that can be translated, which a child object may extend
     */
    function translation_db_fields(): array
    {
        return [$this->name_field(), fields::FLD_DESCRIPTION];
    }

    /**
     * the translations of all users of this object as they are in the database
     * @param user_message $msg to report a failed read
     * @return array the translations by the user id and the language id
     */
    private function load_translation_rows(user_message $msg): array
    {
        global $db_con;

        $result = [];
        $qp = $this->load_sql_translations($db_con->sql_creator());
        $db_rows = $db_con->get($qp, $msg, 'translations of ' . $this->dsp_id());
        // a failed read is reported on $msg by the db layer
        if (is_array($db_rows)) {
            foreach ($db_rows as $db_row) {
                $result[$db_row[user_db::FLD_ID]][$db_row[language::FLD_ID]] = $this->translation_from_row($db_row);
            }
        }
        return $result;
    }

    /**
     * @param user_message $msg to report a failed read of the standard row
     * @return int the user id of the owner, read from the standard row if this object does not have it yet
     */
    private function owner_id_loaded(user_message $msg): int
    {
        $owner_id = $this->owner_id() ?? 0;
        if ($owner_id == 0) {
            $std = $this->clone_reset(true);
            if ($std->load_standard($this->id(), $msg)) {
                $owner_id = $std->owner_id() ?? 0;
            }
        }
        return $owner_id;
    }


    /*
     * info
     */

    /**
     * create human-readable messages of the differences between the named sandbox objects
     * @param sandbox_named|CombineObject|db_object_seq_id $obj which might be different to this named sandbox
     * @param bool $ex_def if true exluding differences in fields with a defualt value like the type
     * @return user_message the human-readable messages of the differences between the named sandbox objects
     */
    function diff_msg(sandbox_named|CombineObject|db_object_seq_id $obj, bool $ex_def = false): user_message
    {
        $msg = parent::diff_msg($obj, $ex_def);
        if ($this->name() != $obj->name()) {
            $lib = new library();
            $msg->add(msg_id::DIFF_NAME, [
                msg_id::VAR_NAME => $obj->name(),
                msg_id::VAR_NAME_CHK => $this->name(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_SANDBOX_NAME => $this->dsp_id(),
            ]);
        }
        if ($this->get_description() != $obj->get_description()) {
            $lib = new library();
            $msg->add(msg_id::DIFF_DESCRIPTION, [
                msg_id::VAR_NAME => $obj->get_description(),
                msg_id::VAR_NAME_CHK => $this->get_description(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_SANDBOX_NAME => $this->dsp_id(),
            ]);
        }
        $this->diff_field_msg($msg, fields::FLD_USAGE, $this->get_usage(), $obj->get_usage());
        return $msg;
    }

    /**
     * check if the named object in the database needs to be updated
     *
     * @param sandbox_named|CombineObject|IdObject $db_obj the word as saved in the database
     * @param user_message $msg to collect the messages
     * @return bool true if this word has infos that should be saved in the database
     */
    function needs_db_update(sandbox_named|CombineObject|IdObject $db_obj, user_message $msg): bool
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
        if ($this->usage != null) {
            if ($this->usage != $db_obj->usage) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * check if this might be added to the database
     * which is for named objects without dependencies the same as db_ready
     * @param user_message|Message $msg including suggested solutions if something is missing e.g. a linked object
     * @return bool true if the named object can be added to the database
     */
    function can_be_ready(user_message|Message $msg): bool
    {
        return $this->db_ready($msg);
    }

    /**
     * check if the named sandbox object can be added to the database
     * @param user_message|Message $msg including suggested solutions e.g. if the id and the name are something
     * @return bool true if the named object can be added to the database
     */
    function db_ready(user_message|Message $msg): bool
    {
        parent::db_ready($msg);
        if ($this->id() == 0) {
            if ($this->name() == '') {
                $msg->add_id(msg_id::ID_AND_NAME_MISSING);
            }
        }
        return $msg->is_ok();
    }

    /**
     * @return bool true if the triple object probably has been added to the database
     *              false e.g. if some parameters ar missing
     */
    function is_valid(): bool
    {
        if ($this->id != 0 and $this->name() != '') {
            return true;
        } else {
            return false;
        }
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
     * log write
     */

    /**
     * set the log entry parameter for a new named object
     * for all not named objects like links, this function is overwritten
     * e.g. that the user can see "added formula 'scale millions' to word 'mio'"
     * @param user_message $msg to report a failed change log write to the requesting user
     */
    function log_add(user_message $msg): change
    {
        log_debug($this->dsp_id());
        $lib = new library();
        $tbl_name = $lib->class_to_name($this::class);

        $log = new change($this->get_user());
        // TODO Prio 2 add the table exceptions from sql_db
        $log->set_action(change_actions::ADD, $msg);
        $log->set_table($tbl_name . sql_db::TABLE_EXTENSION, $msg);
        $log->set_field($tbl_name . '_name', $msg);
        $log->set_user($this->get_user());
        $log->old_value = null;
        $log->new_value = $this->name();
        $log->row_id = 0;
        $log->add($msg);

        return $log;
    }


    /*
     * add
     */

    /**
     * create a new named object
     * TODO Prio 1 do a rollback in case of an
     * TODO Prio 2 used prepared sql_insert for all fields
     * TODO Prio 2 use optional sql insert with log
     * TODO Prio 2 use prepared sql insert
     *
     * @param user_message $msg with status OK
     *                              or if something went wrong
     *                              the message that should be shown to the user
     *                              including suggested solutions
     * @return bool true if everything has been fine
     */
    function add(user_message $msg): bool
    {
        log_debug($this->dsp_id());

        global $db_con;

        // the change log records who created the object, and changes.user_id is not null and
        // references users, so an insert by an unloaded user (id 0) can never be logged; report
        // the missing user instead of letting the db raise a raw foreign key error
        if ($this->get_user_id() <= 0) {
            $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
            return false;
        }

        $sc = $db_con->sql_creator();
        $qp = $this->sql_insert($sc, $msg, new sql_type_list([sql_type::LOG]));
        if ($msg->is_ok()) {
            $msg_txt = 'add and log ' . $this->dsp_id();
            if ($db_con->insert($qp, $msg_txt, $msg)) {
                $this->id = $msg->get_row_id();
            }
        }

        return $msg->is_ok();
    }


    /*
     * save helper
     */

    /**
     * preform the pre save checks which mean
     * for these named objects check if the user has requested to use a preserved name
     * and if yes return a message and a suggested solution to the user
     *
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @return bool true if everything has been fine
     */
    protected function check_save(user_message $msg): bool
    {
        // a named object is found and shown by its name, so it is never saved without one
        $name = $this->name();
        if ($name === null or $name === '') {
            $msg->add(msg_id::NAME_EMPTY, [
                msg_id::VAR_CLASS_NAME => library::class_to_name_translated($this::class)
            ]);
        }
        return ($this->check_preserved($msg) and $msg->is_ok());
    }

    /**
     * check if the user has requested to use a preserved name for the sandbox object
     * and if yes return a message to the user
     * if the user is a system user or an admin user true is returned
     * so that admin user can change reserved objects
     *
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @return bool true if the named sandbox object is not using a reserved name
     *              or also true if the user is allowed to add and change reserved named
     */
    protected function check_preserved(user_message $msg): bool
    {
        if ($msg->usr === null) {
            log_err_reported('user not set in user_message', 'check_preserved');
            $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
        } else {
            global $mtr;

            // init
            $msg_res = $mtr->txt(msg_id::IS_RESERVED);
            $msg_for = $mtr->txt(msg_id::RESERVED_NAME);
            $lib = new library();
            $class_name = $lib->class_to_name($this::class);

            // system users are always allowed to add objects e.g. for the system views
            if (!$msg->usr->is_system()) {
                if (in_array($this->name(), $this->reserved_names())) {
                    // if the name is a reserved name
                    // to add the read test objects during initial load
                    if (in_array($this->name(), $this->fixed_names())) {
                        // an admin user is needed
                        // so if the user is not an admin add a message
                        // which will return false
                        if (!$msg->usr->is_admin()) {
                            $msg->add(msg_id::GROUP_IS_RESERVED, [
                                msg_id::VAR_NAME => $this->name(),
                                msg_id::VAR_JSON_TEXT => $msg_res . ' ' . $class_name . ' ' . $msg_for
                            ]);
                        }
                    }
                }
            }
        }

        return $msg->is_ok();
    }

    /**
     * @return array with the reserved names of the child object
     */
    protected function reserved_names(): array
    {
        log_err('The dummy parent method reserved_names has been called for ' . $this::class . ', which should never happen');
        return [];
    }

    /**
     * @return array with the fixed names of the child object for db read testing
     */
    protected function fixed_names(): array
    {
        log_err('The dummy parent method fixed_names has been called for ' . $this::class . ', which should never happen');
        return [];
    }

    /**
     * check if the id parameters are supposed to be changed
     * TODO Prio 2 add the link type for word links
     * @param sandbox_named|db_object_seq_id $db_rec the object data as it is now in the database
     * @return bool true if one of the object id fields has been changed
     */
    function is_key_updated(sandbox_named|db_object_seq_id $db_rec): bool
    {
        $result = False;
        log_debug($this->dsp_id());

        $lib = new library();
        log_debug('compare name ' . $db_rec->name() . ' with ' . $this->name());
        if ($db_rec->name() <> $this->name()) {
            $result = True;
        }

        log_debug($lib->dsp_bool($result));
        return $result;
    }

    /**
     * the name identifies a named object for the user, but never the database row: a rename is
     * a normal field update of the standard row or of the name in the user overlay row, so the
     * database id and with it the related values, formulas and links always stay (see sandbox::save)
     *
     * @param sandbox_named|db_object_seq_id $db_rec the database record before the saving
     * @return bool false because a name change never identifies the database row
     */
    function is_id_key_updated(sandbox_named|db_object_seq_id $db_rec): bool
    {
        return false;
    }

    /**
     * @return string text that request the user to use another name
     */
    function msg_id_already_used(): string
    {
        $lib = new library();
        return 'A ' . $lib->class_to_name($this::class) . ' with the name "' . $this->name() . '" already exists. Please use another name.';
    }

    /**
     * can merge if all unique keys match
     * check that the given object is by all unique keys the same as the actual object
     * if the database id is set, it must also match,
     * but if the database id is missing the objects can be merged if all other unique keys match
     * @param sandbox_named|combine_named|type_object|sandbox $obj_to_check the filled object that might be the same as this object
     * @return bool true if the given object is exactly the same as this object and the two objects can be merged
     */
    function is_same(sandbox_named|combine_named|type_object|sandbox $obj_to_check): bool
    {
        $result = parent::is_same($obj_to_check);
        if ($this::class == $obj_to_check::class) {
            if (in_array($this::class, def::NAME_CLASSES)) {
                if ($this->name() != $obj_to_check->name()) {
                    $result = false;
                }
            }
        }

        return $result;
    }

    /**
     * check if the unique key and the db id of two user sandbox object is the same if the object type is the same, so the simple case
     * @param object $obj_to_check the object used for the comparison
     * @return bool true if the objects have the same unique name
     */
    function is_same_std(object $obj_to_check): bool
    {
        $result = false;
        if (parent::is_same_std($obj_to_check)) {
            if ($this->name == $obj_to_check->name) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * check if the unique key (not the db id) of two user sandbox object is the same if the object type is the same, so the simple case
     * @param object $obj_to_check the object used for the comparison
     * @return bool true if the objects have the same unique name
     */
    function is_similar_std(object $obj_to_check): bool
    {
        $result = false;
        if ($this->name == $obj_to_check->name) {
            $result = true;
        }
        return $result;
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
                // create a synthetic unique index over words, phrase, verbs and formulas
                if (in_array($this::class, def::TERM_CLASSES)) {
                    if ($this->name == $obj_to_check->name()) {
                        $result = true;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * TODO Prio 1 call this check also if a named sandbox object is renamed
     * check if an object with the unique key already exists
     * returns null if no similar object is found
     * or returns the object with the same unique key that is not the actual object
     * any warning or error message needs to be created in the calling function
     * e.g. if the user tries to create a formula named "millions"
     *      but a word with the same name already exists, a term with the word "millions" is returned
     *      in this case the calling function should suggest the user to name the formula "scale millions"
     *      to prevent confusion when writing a formula where all words, phrases, verbs and formulas should be unique
     * @param user_message $msg the user who has requested the update and the object to collect the potential reject messages
     * @return type_object|sandbox|null a filled object that has the same name
     *                      or null if nothing similar has been found
     */
    function get_similar(user_message $msg): type_object|sandbox|null
    {
        log_debug('check possible duplicates before adding ' . $this->dsp_id());
        $sim = null;

        // check potential duplicate by name
        // for words and formulas it needs to be checked if a term (word, verb or formula) with the same name already exist
        // for verbs the check is inside the verbs class because verbs are not part of the user sandbox
        if (in_array($this::class, def::TERM_CLASSES)) {
            $similar_trm = $this->get_term($msg);
            if ($similar_trm->id_obj() > 0) {
                $sim = $similar_trm->obj();
                if (!$this->is_similar_named($sim)) {
                    $msg->merge($sim->id_used_msg($this));
                }
            } else {
                $similar_trp = new triple($this->get_user());
                $similar_trp->load_by_name_generated($this->name(), $msg);
                if ($similar_trp->id() > 0) {
                    $similar_trp->reload_objects($msg);
                    log_debug($this->dsp_id() . ' has the same name is the standard name of the triple "' . $similar_trp->dsp_id() . '"');
                    $sim = $similar_trp;
                }
            }
        } else {
            // used for view, component, source, ...
            $db_chk = $this->clone_reset(true);
            $chk_msg = $msg->clone_reset();
            // check with the standard namespace
            if ($db_chk->load_standard_by_name($this->name(), $chk_msg)) {
                if ($db_chk->id() > 0) {
                    log_debug($this->dsp_id() . ' has the same name is the already existing "' . $db_chk->dsp_id() . '" of the standard namespace');
                    $sim = $db_chk;
                }
            }
            // check with the user namespace in an own object, because a load without result resets the id,
            // which would turn the row found in the standard namespace into a similar object without id,
            // e.g. if the user renames a source back to its standard name
            $usr_chk = $this->clone_reset(true);
            $usr_chk->set_user($this->get_user());
            if ($this::class == change::class) {
                // TODO Prio 2 check if it is working with build in tests
                if ($usr_chk->load_by_id($this->id(), $msg)) {
                    if ($usr_chk->id() > 0) {
                        log_debug($this->dsp_id() . ' has the same name is the already existing "' . $usr_chk->dsp_id() . '" of the user namespace');
                        $sim = $usr_chk;
                    }
                }
            } else {
                if ($this->name() != '') {
                    if ($usr_chk->load_by_name($this->name(), $msg)) {
                        if ($usr_chk->id() > 0) {
                            log_debug($this->dsp_id() . ' has the same name is the already existing "' . $usr_chk->dsp_id() . '" of the user namespace');
                            $sim = $usr_chk;
                        }
                    }
                } else {
                    log_err_msg('The name must be set to check if a similar object exists', $msg);
                }
            }
        }

        // if a new object is supposed to be added check upfront for a similar object to prevent adding duplicates
        if ($sim != null) {
            if ($sim->id() <> 0) {
                // check that the get_similar function has really found a similar object and report potential program errors
                if (!$this->is_similar($sim)) {
                    $msg->add(msg_id::NOT_SIMILAR_OBJECTS, [
                        msg_id::VAR_NAME => $this->dsp_id(),
                        msg_id::VAR_NAME_CHK => $sim->dsp_id()
                    ]);
                } else {
                    if (!$this->is_same($sim)) {
                        $lib = new library();
                        $msg->add(msg_id::NAME_ALREADY_EXISTS, [
                            msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                            msg_id::VAR_NAME => $this->name(),
                            msg_id::VAR_VALUE => msg_id::KEY_TYPE_NAME->value
                        ]);
                    } else {
                        // if similar is found reload to have the full data
                        $sim->load_by_id($sim->id(), $msg); // e.g. to get the type_id
                        // prevent that the id of a formula is used for the word with the type formula link
                        if (get_class($this) != get_class($sim)) {
                            if (!((get_class($this) == word::class and get_class($sim) == formula::class)
                                or (get_class($this) == triple::class and get_class($sim) == formula::class))) {
                                $msg->merge($sim->id_used_msg($this));
                            }
                        }
                    }
                }
            }
        }

        return $sim;
    }

    /**
     * create the user message that a similar object with the same name already exists
     * and suggest a potential solution to the user.
     * @param sandbox $obj_to_add the obejct that the user wants to add to the database
     * @return user_message e.g. with the suggestion to use another name
     */
    function id_used_msg(sandbox $obj_to_add): user_message
    {
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        $msg->add(msg_id::NAME_ALREADY_EXISTS, [
            msg_id::VAR_CLASS_NAME => $class_name,
            msg_id::VAR_NAME => $obj_to_add->name(),
            msg_id::VAR_VALUE => msg_id::KEY_TYPE_NAME->value
        ]);
        return $msg;
    }

    /**
     * check if target key value already exists
     * overwritten in the word class for formula link words
     * TODO Prio 2 load the user value not the standard value but also check the standard value
     * TODO Prio 2 should not ADDITIONAL the user-specific load be called
     *
     * @return sandbox object with id zero if no object with the same id is found
     */
    function get_obj_with_same_id_fields(user_message $msg): sandbox
    {
        log_debug('check if target with the name already exists ' . $this->dsp_id());
        $db_chk = $this->clone_reset();
        $chk_msg = $msg->clone_reset(); // it is in this case ok if no db row a found so an error should not influence the later process steps
        $db_chk->load_standard_by_name($this->name(), $chk_msg);
        return $db_chk;
    }

    /**
     * add a message for the user that the new object has been merged with a standard object with the same name or unique key
     *
     * @param sandbox_named|sandbox $obj_to_add the object that the user wants to add to the database
     * @param user_message $msg to collect the messages and suggested solutions for the user
     * @return bool true if the merge is fine
     */
    function merged_info_message(sandbox_named|sandbox $obj_to_add, user_message $msg): bool
    {
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);
        $obj_to_add_name = $lib->class_to_name($obj_to_add::class);
        $msg->add_info_with_vars(msg_id::MERGED_BY_NAME_WITH_STANDARD_OBJECT, [
            msg_id::VAR_CLASS_NAME => $class_name,
            msg_id::VAR_NAME => $this->name(),
            msg_id::VAR_VALUE => $obj_to_add_name,
            msg_id::VAR_NAME_CHK => $obj_to_add->name()
        ]);
        return $msg->is_ok();
    }


    /*
     * sql write
     */

    /**
     * create the sql statement to add a new named sandbox object e.g. word to the database
     * TODO Prio 2 add qp merge
     * TODO Prio 2 check if it can be merged with the sandbox function
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id and name fields
     * @param array $fld_lst_all list of field names of the given object
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert_switch(
        sql_creator        $sc,
        sql_par_field_list $fvt_lst,
        array              $fld_lst_all,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // make the query name unique based on the changed fields
        $lib = new library();
        $ext = sql::NAME_SEP . $lib->sql_field_ext($fvt_lst, $fld_lst_all, $msg);

        // create the main query parameter object and set the query name
        $qp = $this->sql_common($sc, $sc_par_lst, $ext);

        if ($sc_par_lst->incl_log()) {
            // log functions must always use named parameters
            $sc_par_lst->add(sql_type::NAMED_PAR);
            $qp = $this->sql_insert_with_log($sc, $qp, $fvt_lst, $fld_lst_all, $msg, $sc_par_lst);
        } else {
            // add the child object specific fields and values
            $qp->sql = $sc->create_sql_insert($fvt_lst);
            $qp->par = $fvt_lst->db_values();
        }

        return $qp;
    }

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
        $fvt_insert = $fvt_lst->get($this->name_field(), $msg);

        // create the sql to insert the row
        if ($msg->is_ok()) {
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
            $sql .= ' ' . $qp_insert->sql . '; ';

            // get the new row id for MySQL db
            if ($sc->db_type == sql_db::MYSQL and !$usr_tbl) {
                $sql .= ' ' . sql::LAST_ID_MYSQL . $sc->var_name_row_id($sc_par_lst_sub) . '; ';
            }

            $qp->sql = $sql;
            $qp->par_fld = $fvt_insert;
        }

        return $qp;
    }


    /*
     * sql write fields
     */

    /**
     * get a list of all database fields that might be changed by the user
     * excluding the internal fields e.g. the database id
     * field list must be corresponding to the db_fields_changed fields
     *
     * @param sql_type_list $sc_par_lst only used for link objects
     * @return array list of all database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        return [
            $this::FLD_ID,
            user_db::FLD_ID,
            $this->name_field(),
            fields::FLD_DESCRIPTION,
            fields::FLD_USAGE
        ];
    }

    /**
     * get a list of database field names, values and types that have been updated
     * of the object to combine the list with the list of the child object e.g. word
     *
     * @param sandbox|db_object_seq_id $obj the same named sandbox as this to compare which fields have been changed
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list with the field names of the object and any child object
     */
    function db_fields_changed(
        sandbox|sandbox_named|db_object_seq_id $obj,
        user_message                           $msg,
        sql_type_list                          $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $lst = new sql_par_field_list();
        $sc = new sql_creator();
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        $is_insert = $sc_par_lst->is_insert();
        $do_log = $sc_par_lst->incl_log();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        // for insert statements of user sandbox rows user id fields always needs to be included
        if ($is_insert and $usr_tbl) {
            $lst->add_id_and_user($this);
        } else {
            $lst->add_user($this, $obj, $do_log, $table_id);
        }
        $lst->add_name_and_description($this, $obj, $do_log, $table_id, $usr_tbl and $sc_par_lst->is_update());
        if ($obj->usage !== $this->usage) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_USAGE,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_USAGE),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_USAGE,
                $this->usage,
                sql_db::FLD_USAGE_SQL_TYP,
                $obj->usage
            );
        }
        return $lst;
    }


    /*
     * internal
     */

    /**
     * @return bool true if this sandbox object has a name as unique key (final function)
     */
    function is_named_obj(): bool
    {
        return true;
    }


    /*
     * debug
     */

    /**
     * @param bool $full false if a short version e.g. for lists should be returned
     * @return string the best possible identification for this object mainly used for debugging
     */
    function dsp_id(bool $full = true): string
    {
        $result = '';
        if ($this->name() <> '') {
            $result .= '"' . $this->name() . '"';
        }
        $result .= parent::dsp_id();
        if ($full) {
            $result .= $this->dsp_id_user();
        }
        return $result;
    }

}


