<?php

/*

    model/sandbox/sandbox.php - the superclass for handling user-specific objects including the database saving
    -----------------------

    TODO Prio 2 check if all function overwrite are really needed

    This superclass should be used by the classes words, formula, ... to enable user-specific values and links
    similar to sandbox.php but for database objects that have an auto sequence prime id
    For value objects the sandbox_multi object is used as a base because values are based on more than one db table

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this sandbox object
    - construct and map: including the mapping of the db row to this sandbox object
    - api:               create an api array for the frontend and set the vars based on a frontend api message
    - set and get:       to capsule the vars from unexpected changes
    - modify:            change potentially all variables of this sandbox object
    - preloaded:         select e.g. types from cache
    - placeholder:       function that are overwritten by the child objects (some load related)
    - cast:              create an api object and set the vars from an api json
    - load:              database access object (DAO) functions
    - im- and export:    create an export object and set the vars from an import object
    - info:              functions to make code easier to read
    - modify:            change potentially all variables of this seq id object with one function
    - owner and access:  functions to make code easier to read
    - sandbox:           manage the user sandbox
    - log:               write the changes to the log
    - save fields:       write single fields to the database
    - save id:           update the id in the database and create user messages
    - similar:           check for similar objects before writing to the database
    - add:               create and execute the db insert statements
    - save:              manage to update the database
    - delete:            manage to remove from the database
    - type field:        write the type field to the database (to review)
    - sql write:         sql statement creation to write to the database
    - sql write fields:  field list for writing to the database
    - sql create:        to create the database table, index and foreign keys
    - sql write switch:  select the best db write method
    - sql helper:        support function for the sql creation
    - internal check:    for testing during development
    - settings:          internal information about this or the child objects e.g. is_named_obj()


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

include_once paths::MODEL_HELPER . 'db_object_seq_id_user.php';
//include_once paths::MODEL_COMPONENT . 'component.php';
//include_once paths::MODEL_COMPONENT . 'component_link.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_message.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_HELPER . 'combine_named.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id_user.php';
include_once paths::MODEL_HELPER . 'type_object.php';
//include_once paths::MODEL_FORMULA . 'formula.php';
//include_once paths::MODEL_FORMULA . 'formula_db.php';
//include_once paths::MODEL_FORMULA . 'formula_link.php';
//include_once paths::MODEL_FORMULA . 'formula_link_type.php';
// loaded via word_db.php; language.php extends type_object, which may still be in the include chain here
//include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_action.php';
//include_once paths::MODEL_LOG . 'change_link.php';
include_once paths::MODEL_LOG . 'change_log.php';
include_once paths::MODEL_LOG . 'change_log_list.php';
include_once paths::MODEL_LOG . 'change_table.php';
include_once paths::MODEL_SANDBOX . 'sandbox_related.php';
//include_once paths::MODEL_REF . 'ref.php';
//include_once paths::MODEL_REF . 'source.php';
//include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_list.php';
include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::MODEL_VERB . 'verb.php';
//include_once paths::MODEL_VERB . 'verb_db.php';
//include_once paths::MODEL_VIEW . 'view.php';
//include_once paths::MODEL_VIEW . 'term_view.php';
//include_once paths::MODEL_WORD . 'word.php';
//include_once paths::MODEL_WORD . 'triple.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_HELPER . 'IdObject.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
//include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED_TYPES . 'protection_types.php';
include_once paths::SHARED_TYPES . 'share_types.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id_user;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types as protect_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\share_types as share_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Exception;

class sandbox extends db_object_seq_id_user
{

    /*
     * db const
     */

    // database and JSON object field names used in many user sandbox objects
    // the id field is not included here because it is used for the database relations and should be object specific
    // e.g. always "word_id" instead of simply "id
    // *_COM: the description of the field
    // *_SQL_TYP is the sql data type used for the field
    const string FLD_ID_COM = 'the owner / creator of the -=class=-';
    const string FLD_ID_COM_CHANGER = 'the changer of the -=class=-';
    const string FLD_ID = ''; // is always overwritten by the child class just added here to prevent polymorph warning
    const string FLD_CHANGE_USER = 'change_user_id'; // id of the user who wants something the object to be different from most other users
    const string FLD_USER_NAME = 'user_name';
    const sql_field_type FLD_SHARE_SQL_TYP = sql_field_type::INT_SMALL;
    const sql_field_type FLD_PROTECT_SQL_TYP = sql_field_type::INT_SMALL;
    // the name extension of the statement that loads the translations of all users e.g. word_by_translations
    const string QUERY_TRANSLATIONS = 'translations';

    // field lists for the table creation
    const array FLD_ALL_OWNER = array(
        [user_db::FLD_ID, sql_field_type::INT, sql_field_default::NULL, sql::INDEX, user::class, self::FLD_ID_COM],
    );
    const array FLD_ALL_CHANGER = array(
        [user_db::FLD_ID, sql_field_type::KEY_PART_INT, sql_field_default::NOT_NULL, sql::INDEX, user::class, self::FLD_ID_COM_CHANGER],
    );
    const array FLD_LST_ALL = array(
        [fields::FLD_EXCLUDED, sql_db::FLD_EXCLUDED_SQL_TYP, sql_field_default::NULL, '', '', fields::FLD_EXCLUDED_COM],
        [fields::FLD_SHARE, self::FLD_SHARE_SQL_TYP, sql_field_default::NULL, '', '', fields::FLD_SHARE_COM],
        [fields::FLD_PROTECT, self::FLD_PROTECT_SQL_TYP, sql_field_default::NULL, '', '', fields::FLD_PROTECT_COM],
    );

    // all database field names excluding the id used to identify if there are some user-specific changes
    // dummy arrays that should be overwritten by the child object
    const array FLD_NAMES = array();
    // list of the user-specific database field names
    const array FLD_NAMES_USR = array();
    // database fields that should only be taken from the user sandbox table
    const array FLD_NAMES_USR_ONLY = array();
    // list of the user-specific numeric database field names
    const array FLD_NAMES_NUM_USR = array(
        fields::FLD_EXCLUDED,
        fields::FLD_SHARE,
        fields::FLD_PROTECT
    );

    // list of all user sandbox database types with a sequence ID
    // so exclude values and result TODO Prio 2 check missing owner for values and results
    const array DB_TYPES = array(
        word::class,
        triple::class,
        source::class,
        ref::class,
        formula::class,
        formula_link::class,
        view::class,
        term_view::class,
        component::class,
        component_link::class
    );


    /*
     * object vars
     */

    // fields to define the object; should be set in the constructor of the child object
    public bool $rename_can_switch = True; // true if renaming an object can switch to another object with the new name

    // database fields that are used in all objects and that have a specific behavior
    public ?int $usr_cfg_id = null;    // the database id if there is already some user-specific configuration for this object
    public ?int $owner_id = null;      // the user id of the person who created the object, which is the default object
    public ?int $share_id = null;      // id for public, personal, group or private
    public ?int $protection_id = null; // id for no, user, admin or full protection
    public ?bool $excluded = null;     // the user sandbox for object is implemented, but can be switched off for the complete instance
    // but for calculation, use and display an excluded should not be used
    // when loading the word and saving the excluded field is handled as a normal user sandbox field,
    // but for calculation, use and display an excluded should not be used
    // the language of the texts; another than the default makes this object the translation written to the user row
    // of the language (docs/llm/json_structure.md "Translations")
    public int $lan_id = languages::DEFAULT_ID;
    // the texts in other languages e.g. from the import; null if not given, so that the save keeps the translations
    // only used by an object with texts to translate (see translation_fields)
    public ?translation_list $trl_lst = null;

    /*
     * dummy var because many child objects use a type_id and to enable to add the common code here
     *
     * could and should be moved to a user_sandbox_type_extension object
     * as soon as php allows something like 'extends _sandbox_named and user_sandbox_type_extension'
     *
     * database id of the type used for named user sandbox objects with predefined functionality
     * such as words, formulas, values, terms and view component links
     * because all types are preloaded with the database id the name and code id can fast be received
     * the id of the source type, view type, view component type or word type
     * e.g. to classify measure words
     * the id of the source type, view type, view component type or word type e.g. to classify measure words
     * or the formula type to link special behavior to special formulas like "this" or "next"
     */
    public ?int $type_id = null;

    // the recent changes for the changes tab, filled by load_changes_related()
    public ?change_log_list $changes_related = null;


    /*
     * construct and map
     */

    /**
     * all user sandbox object are user-specific, that's why the user is always set
     * and most user sandbox objects are named object
     * but this is in many cases be overwritten by the child object
     * @param user $usr the user how has requested to see his view on the object
     */
    function __construct(user $usr)
    {
        parent::__construct($usr);
    }

    /**
     * reset all object vars of this object to the null or default value
     * used e.g. the clean up the object before the import mapping
     * @param bool $keep_user set to true to keep the original user
     */
    function reset(bool $keep_user = false): void
    {
        if ($keep_user) {
            $usr = $this->get_user();
        }
        parent::reset();
        $this->usr_cfg_id = null;
        $this->set_owner_id(null);
        $this->set_share_id(null);
        $this->set_protection_id(null);
        $this->excluded = null;
        $this->lan_id = languages::DEFAULT_ID;
        $this->trl_lst = null;
        // TODO Prio 2 move to the objects that actually use the type
        $this->type_id = null;
        if ($keep_user) {
            $this->set_user($usr);
        }
    }

    /**
     * @return bool true if this object holds the texts of another language than the default, so it is a translation
     */
    function is_translation(): bool
    {
        return $this->lan_id != languages::DEFAULT_ID;
    }

    /**
     * map the database fields to the object fields
     * to be extended by the child object
     * the parent row_mapper function should be used for all db_objects
     * this row_mapper_sandbox function should be used for all user sandbox objects
     *
     * @param array|null $db_row with the data directly from the database
     * @param user_message $msg an earlier error stops the mapping before the id is set (docs/llm/dependent-errors.md)
     * @param bool $load_std true if only the standard user sandbox object is loaded
     * @param bool $allow_usr_protect false for using the standard protection settings for the default object used for all users
     * @param string $id_fld the name of the id field as set in the child class
     * @return bool $msg->is_ok(), so that a child mapper continues with if ($result); a missing row or a row without id is reported
     */
    function row_mapper_sandbox(
        ?array       $db_row,
        user_message $msg,
        bool         $load_std = false,
        bool         $allow_usr_protect = true,
        string       $id_fld = ''
    ): bool
    {
        if ($id_fld == '') {
            $id_fld = $this->id_field();
        }
        $result = parent::row_mapper($db_row, $msg, $id_fld);
        if ($result) {
            // e.g. a row without user sandbox join does not include the user id field
            $usr_id_fld = sql_db::TBL_USER_PREFIX . $id_fld;
            if (!$load_std and array_key_exists($usr_id_fld, $db_row)) {
                $this->usr_cfg_id = $db_row[$usr_id_fld];
            }
            if (array_key_exists(user_db::FLD_ID, $db_row)) {
                $this->set_owner_id($db_row[user_db::FLD_ID]);
            }
            if ($allow_usr_protect) {
                $this->row_mapper_usr($db_row, $msg);
            } else {
                $this->row_mapper_std($msg);
            }
            // e.g. the list of names does not include the field excluded
            // TODO Prio 2 instead the excluded rows are filtered out on SQL level
            if (array_key_exists(fields::FLD_EXCLUDED, $db_row)) {
                $this->excluded = $db_row[fields::FLD_EXCLUDED];
            }
        }
        return $msg->is_ok();
    }

    /**
     * map the standard user sandbox database fields to this user-specific object
     *
     * @param array $db_row with the data loaded from the database
     * @return void
     */
    function row_mapper_usr(array $db_row, user_message $msg): void
    {
        if (array_key_exists(fields::FLD_SHARE, $db_row)) {
            $this->share_id = $db_row[fields::FLD_SHARE];
        }
        if (array_key_exists(fields::FLD_PROTECT, $db_row)) {
            $this->protection_id = $db_row[fields::FLD_PROTECT];
        }
    }

    /**
     * map the standard user sandbox database fields to this default object for all users
     *
     * @return void
     */
    function row_mapper_std(user_message $msg): void
    {
        global $sys;
        $this->share_id = $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC);
        $this->protection_id = $sys->typ_lst->ptc_typ->id(protect_type_shared::NO_PROTECT);
    }

    /**
     * fill the vars with this sandbox object based on the given api json array
     * @param array $api_json the api array with the word values that should be mapped
     * @param user_message $msg if the mapping is incomplete the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        // make sure that there are no unexpected leftovers
        $this->reset(true);

        parent::api_mapper($api_json, $msg);

        if (array_key_exists(json_fields::SHARE, $api_json)) {
            $this->share_id = $api_json[json_fields::SHARE];
        }
        if (array_key_exists(json_fields::PROTECTION, $api_json)) {
            $this->protection_id = $api_json[json_fields::PROTECTION];
        }
        if (array_key_exists(json_fields::EXCLUDED, $api_json)) {
            $this->excluded = $api_json[json_fields::EXCLUDED];
        }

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
        global $sys;

        parent::import_mapper($in_ex_json, $msg, $dto);

        if (key_exists(json_fields::SHARE, $in_ex_json)) {
            $this->share_id = $sys->typ_lst->shr_typ->id($in_ex_json[json_fields::SHARE]);
            if ($this->share_id < 0) {
                $lib = new library();
                $msg->add(msg_id::SHARE_TYPE_NOT_EXPECTED, [
                    msg_id::VAR_NAME => $in_ex_json[json_fields::SHARE],
                    msg_id::VAR_JSON_TEXT => $lib->dsp_array($in_ex_json)
                ]);
            }
        }
        if (key_exists(json_fields::PROTECTION, $in_ex_json)) {
            $this->protection_id = $sys->typ_lst->ptc_typ->id($in_ex_json[json_fields::PROTECTION]);
            if ($this->protection_id < 0) {
                $lib = new library();
                $msg->add(msg_id::PROTECTION_TYPE_NOT_EXPECTED, [
                    msg_id::VAR_NAME => $in_ex_json[json_fields::PROTECTION],
                    msg_id::VAR_JSON_TEXT => $lib->dsp_array($in_ex_json)
                ]);
            }
        }
        if (key_exists(json_fields::EXCLUDED, $in_ex_json)) {
            $this->excluded = $in_ex_json[json_fields::EXCLUDED];
        }

        return $msg->is_ok();
    }

    /**
     * set the translations of this object from the json of an import
     * called by the import mapper of an object with texts to translate after its name is set,
     * because the messages name the object; the mapper itself names the json field,
     * so that the import check of the json fields finds it (json_validation::mapper_fields)
     *
     * @param mixed $trl_json the json of json_fields::TRANSLATIONS with the texts by the language code
     * @param user_message $msg to report an unknown language or a translation to the default language
     */
    protected function import_translations(mixed $trl_json, user_message $msg): void
    {
        $this->trl_lst = new translation_list();
        $obj_name = $this->name() ?? '';
        $this->trl_lst->import_mapper($trl_json, $this->translation_fields(), $obj_name, $msg);
    }

    /**
     * @return array the json fields of the texts that can be translated; empty for an object without texts
     *               e.g. a link, so the code of the translations does nothing for it
     *               overwritten by an object with texts e.g. sandbox_named
     */
    function translation_fields(): array
    {
        return [];
    }

    /**
     * @return bool true if this object has texts to translate and its user table has a row per language
     *              e.g. false for a component link, whose user table has no language in its key
     *              (docs/llm/log/2026-12-09_language_L4a.md)
     */
    function is_translatable(): bool
    {
        $sc = new sql_creator();
        return ($this->translation_fields() != [] and $sc->has_language_key($this::class));
    }

    /**
     * write a name of a statement in a language that has been shown in the default language to the system log
     * only if the request itself is in another language, because an internal load in a language, e.g. the check
     * that a translated name is free during an import, shows nothing to the user and must not fill the log
     * @param array $db_row the row of a statement in a language with the "translated" field of the name
     * @param string $name_fld the name of the name field e.g. word_name
     * @param user_message $msg with the language of the request
     */
    protected function log_missing_translation(array $db_row, string $name_fld, user_message $msg): void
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
        $vars = [];

        $vars[json_fields::ID] = $this->id();
        if ($this->share_id != null) {
            $vars[json_fields::SHARE] = $this->share_id;
        }
        if ($this->protection_id != null) {
            $vars[json_fields::PROTECTION] = $this->protection_id;
        }
        if ($this->is_excluded()) {
            $vars[json_fields::EXCLUDED] = true;
        }

        return $vars;
    }

    /**
     * the changes of this object for the changes tab of the object page
     * @param api_type_list $typ_lst the test mode keeps the list set by the caller instead of loading
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created
     * @return array the change entries of the api json array
     */
    protected function api_changes_array(api_type_list $typ_lst, user_message $msg, ?user $usr): array
    {
        return new sandbox_related()->changes_array($this, $typ_lst, $msg, $usr);
    }

    /**
     * fill changes_related for api_changes_array()
     * @param user_message $msg to collect any problem while loading the changes
     * @return void
     */
    function load_changes_related(user_message $msg): void
    {
        new sandbox_related()->load_changes($this, $msg);
    }

    /**
     * the user sandbox overwrites of this object for the 'my' and 'others' tab
     * @param api_type_list $typ_lst the test mode reads no overlay rows
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created
     * @return array the overwrite entries of the api json array
     */
    protected function api_overwrites_array(api_type_list $typ_lst, user_message $msg, ?user $usr): array
    {
        return new sandbox_related()->overwrites_array($this, $typ_lst, $msg, $usr);
    }

    /**
     * the fields that the user of this object has overwritten in the user sandbox (overlay)
     * table e.g. user_words, each with the user value and the value of the standard object;
     * used by the 'my' tab of the object page (see the web ui_preview::user_overwrites_table)
     *
     * @param user_message $msg to collect the error messages for the calling user
     * @return array one entry per overwritten field with the db field name, the user value
     *               and the standard value
     */
    function user_overwrites_api_array(user_message $msg): array
    {
        return new sandbox_related()->user_overwrites($this, $msg);
    }

    /**
     * the fields that users other than the user of this object have overwritten in the user
     * sandbox (overlay) table e.g. user_words, each with the name of the overwriting user, the
     * user value and the value of the standard object; overwrites that the other user does not
     * share (the personal and private share types) are never included; used by the 'others'
     * tab of the object page (see the web ui_preview::other_overwrites_table)
     *
     * @param user_message $msg to collect the error messages for the calling user
     * @return array one entry per overwritten field and user, sorted by user name and field
     */
    function other_overwrites_api_array(user_message $msg): array
    {
        return new sandbox_related()->other_overwrites($this, $msg);
    }


    /*
     * im- and export
     */

    /**
     * create an array with the export json fields
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        global $sys;

        $vars = [];

        // add the share type
        if ($this->share_id > 0 and $this->share_id <> $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC)) {
            $vars[json_fields::SHARE] = $this->share_type_code_id();
        }

        // add the protection type
        if ($this->protection_id > 0 and $this->protection_id <> $sys->typ_lst->ptc_typ->id(protect_type_shared::NO_PROTECT)) {
            $vars[json_fields::PROTECTION] = $this->protection_type_code_id();
        }

        // add the exclusions
        if ($this->is_exclusion_set()) {
            $vars[json_fields::EXCLUDED] = $this->is_excluded();
        }

        return $vars;
    }

    /**
     * the translations of the export: from the database per language the row that the user sees, because the
     * database has every language, while the list in memory e.g. of an import has only the languages of the file
     * here, so that a named object, a triple and a link export them with the same code
     *
     * @param user_message $msg to report a failed read
     * @param export_type_list|array $exp_typ with export_type::EXCL_TRANSLATIONS for an export without translations
     * @param bool $do_load false to export the translations in memory e.g. in a unit test without database
     * @return translation_list the translations to export, empty if the object has none
     */
    protected function export_translation_list(
        user_message           $msg,
        export_type_list|array $exp_typ,
        bool                   $do_load
    ): translation_list
    {
        if (is_array($exp_typ)) {
            $exp_typ = new export_type_list($exp_typ);
        }
        $trl_lst = new translation_list();
        // excluded translations are also not loaded, which spares e.g. the phrase data of a page one query per object
        if (!$exp_typ->excl_translations()) {
            // an object without id has no row yet, and an object without texts to translate has no translation
            if ($do_load and $this->id() != 0 and $this->is_translatable()) {
                $db_trl_lst = $this->load_translation_rows($msg);
                if ($db_trl_lst != []) {
                    $trl_lst->add_seen_by_user($db_trl_lst, $this->get_user()->id, $this->owner_id_loaded($msg));
                }
            } elseif ($this->trl_lst != null) {
                $trl_lst = $this->trl_lst;
            }
        }
        return $trl_lst;
    }


    /*
     * set and get
     */

    /**
     * set the vars of this object based on json string from the frontend object
     * @param string $api_json
     * @param user_message $msg OK or a warning e.g. if the server version does not match
     * @return bool true if the mapping has been completed successfully
     */
    function set_from_api(string $api_json, user_message $msg): bool
    {
        return $this->api_mapper(json_decode($api_json, true), $msg);
    }

    /**
     * set the share type id based on the code id
     * null is used to inherit the parent share type
     * if all parent share types are null, the default is used
     * TODO Prio 2 add unit test
     *
     * @param string|null $code_id of the share type that should be used
     * @return void
     */
    function set_share(?string $code_id): void
    {
        if ($code_id == null) {
            $this->share_id = null;
        } else {
            global $sys;
            $this->share_id = $sys->typ_lst->shr_typ->id($code_id);
        }
    }

    function set_protection(?string $code_id): void
    {
        if ($code_id == null) {
            $this->protection_id = null;
        } else {
            global $sys;
            $this->protection_id = $sys->typ_lst->ptc_typ->id($code_id);
        }
    }

    function set_protection_by_code_id(?string $code_id): void
    {
        global $sys;
        $this->set_protection_id($sys->typ_lst->ptc_typ->id($code_id));
    }

    /**
     * set excluded to 'true' to switch off the usage of this user sandbox object
     * @return void
     */
    function exclude(): void
    {
        $this->excluded = true;
    }

    /**
     * set excluded to 'false' to switch on the usage of this user sandbox object
     * @return void
     */
    function include(): void
    {
        $this->excluded = false;
    }

    /**
     * @return bool true if the user does not want to use this object at all
     */
    function is_excluded(): bool
    {
        if ($this->excluded == null) {
            // by default an object is not excluded
            return false;
        } else {
            return $this->excluded;
        }
    }

    /**
     * @return bool true if the excluded field is set
     */
    function is_exclusion_set(): bool
    {
        if ($this->excluded == null) {
            return false;
        } else {
            return true;
        }
    }

    function set_owner_id(?int $id): void
    {
        $this->owner_id = $id;
    }

    /**
     * TODO Prio 2 use a user list cache
     * @return user|null the person who has the permission to change the standard object
     */
    function owner(user_message $msg): ?user
    {
        $owner = null;
        if ($this->owner_id != null) {
            $owner = new user();
            $owner->load_by_id($this->owner_id, $msg);
        }
        return $owner;
    }

    function owner_id(): ?int
    {
        return $this->owner_id;
    }

    /**
     * the name of the user who owns this object (created it and defines the standard values),
     * loaded by the owner id; used by the api message of a default page request (incl_related),
     * so the page can show the owner without an own user api request
     * @param user_message $msg to collect a problem while loading the owner
     * @return string|null the owner user name or null if no owner is set or the load failed
     */
    function owner_api_name(user_message $msg): ?string
    {
        $result = null;
        if ($this->owner_id != null) {
            $usr = new user();
            $usr->load_by_id($this->owner_id, $msg);
            if ($usr->id() > 0) {
                $result = $usr->name();
            }
        }
        return $result;
    }

    function set_share_id(?int $id): void
    {
        $this->share_id = $id;
    }

    function share_id(): ?int
    {
        return $this->share_id;
    }

    function set_protection_id(?int $id): void
    {
        $this->protection_id = $id;
    }

    function protection_id(): ?int
    {
        return $this->protection_id;
    }


    /*
     * info
     */

    /**
     * create human-readable messages of the differences between the sandbox objects
     * is expected to be similar to the needs_db_update function
     *
     * @param CombineObject|sandbox|db_object_seq_id_user|db_object_seq_id $obj which might be different to this sandbox object
     * @param bool $ex_def if true exluding differences in fields with a defualt value like the type
     * @return user_message the human-readable messages of the differences between the sandbox objects
     */
    function diff_msg(CombineObject|sandbox|db_object_seq_id_user|db_object_seq_id $obj, bool $ex_def = false): user_message
    {
        $msg = parent::diff_msg($obj, $ex_def);
        $lib = new library();
        if ($this->owner_id() != $obj->owner_id() and $obj->owner_id() != null) {
            $msg->add(msg_id::DIFF_OWNER, [
                msg_id::VAR_USER => $obj->owner_id(),
                msg_id::VAR_USER_CHK => $this->owner_id(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->name(),
            ]);
        }
        if ($this->share_id() != $obj->share_id()) {
            $msg->add(msg_id::DIFF_SHARE, [
                msg_id::VAR_SHARE => $obj->share_type_name(),
                msg_id::VAR_SHARE_CHK => $this->share_type_name(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->name(),
            ]);
        }
        if ($this->protection_id() != $obj->protection_id()) {
            $msg->add(msg_id::DIFF_PROTECTION, [
                msg_id::VAR_PROTECT => $obj->protection_type_name(),
                msg_id::VAR_PROTECT_CHK => $this->protection_type_name(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->name(),
            ]);
        }
        if ($this->is_excluded() != $obj->is_excluded()) {
            $msg->add(msg_id::DIFF_EXCLUSION, [
                msg_id::VAR_EXCLUDE => $obj->is_excluded(),
                msg_id::VAR_EXCLUDE_CHK => $this->is_excluded(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->name(),
            ]);
        }
        return $msg;
    }

    /**
     * check if a database relevant var of the object differs from the given reference sandbox object
     * is expected to be similar to the diff_msg function
     *
     * @param CombineObject|sandbox|IdObject $db_obj which might be different to this sandbox object
     * @param user_message $msg to collect the messages
     * @return bool true if there is a difference
     */
    function needs_db_update(CombineObject|sandbox|IdObject $db_obj, user_message $msg): bool
    {
        //$result = parent::needs_db_update($db_obj);
        $result = false;
        if ($this->owner_id() != null and $this->owner_id() != $db_obj->owner_id()) {
            $result = true;
        } elseif ($this->share_id() != null and $this->share_id() != $db_obj->share_id()) {
            $result = true;
        } elseif ($this->protection_id() != null and $this->protection_id() != $db_obj->protection_id()) {
            $result = true;
        } elseif ($this->is_excluded() != null and $this->is_excluded() != $db_obj->is_excluded()) {
            $result = true;
        }
        return $result;
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param sandbox|CombineObject|db_object_seq_id $std_obj the norm object as saved in the database
     * @param sandbox|CombineObject|db_object_seq_id $result empty clone of the target user object
     * @return sandbox|CombineObject|db_object_seq_id the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        sandbox|CombineObject|db_object_seq_id $std_obj,
        sandbox|CombineObject|db_object_seq_id $result
    ): sandbox|CombineObject|db_object_seq_id
    {
        parent::delta($std_obj, $result);
        if ($std_obj->owner_id() !== $this->owner_id()) {
            $result->set_owner_id($this->owner_id());
        }
        if ($std_obj->share_id !== $this->share_id) {
            $result->share_id = $this->share_id;
        }
        if ($std_obj->protection_id !== $this->protection_id) {
            $result->protection_id = $this->protection_id;
        }
        if ($std_obj->excluded !== $this->excluded) {
            $result->excluded = $this->excluded;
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
     * @param sandbox|CombineObject|db_object_seq_id $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(sandbox|CombineObject|db_object_seq_id $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        // e.g. if the import contains the information that this object is excluded for one user this excluded setting should also be imported
        if ($this->owner_id() === null and $obj->owner_id() != null) {
            $this->set_owner_id($obj->owner_id());
        }
        if ($this->share_id() === null and $obj->share_id() != null) {
            $this->set_share_id($obj->share_id());
        }
        if ($this->protection_id() === null and $obj->protection_id() != null) {
            $this->set_protection_id($obj->protection_id());
        }
        if ($this->excluded === null and $obj->is_exclusion_set()) {
            $this->excluded = $obj->excluded;
        }
        return $msg;
    }


    /*
     * preloaded
     */

    /**
     * @returns string the share type code id based on the database share type id
     */
    function share_type_code_id(): string
    {
        global $sys;
        return $sys->typ_lst->shr_typ->code_id($this->share_id);
    }

    /**
     * @returns string the share type name based on the database share type id
     */
    function share_type_name(): string
    {
        global $sys;

        // use the default share type if not set
        if ($this->share_id <= 0) {
            $this->share_id = $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC);
        }

        global $sys;
        return $sys->typ_lst->shr_typ->name($this->share_id);
    }

    /**
     * check if the requesting user may read this named sandbox object (word, triple, formula, source,
     * ref, view, component, ...); the seq-id twin of sandbox_multi::is_readable_by - the two class
     * branches share no parent, so the read scope is duplicated like share_type_name/can_change are.
     * a named object is confidential only if it is not shared publicly: a public object (the default)
     * is readable by everyone, otherwise only the owner, an admin or a system user may read it; a
     * group-shared object is conservatively treated like personal (owner only) until a user-group
     * membership model exists. used at the api read boundary to close the idor read of another user's
     * non-public object by iterating the id; internal flows (save, calculation) are not gated by this.
     *
     * @param user|null $usr the user who has requested to read this object
     * @return bool true if the object may be disclosed to the given user
     */
    function is_readable_by(?user $usr): bool
    {
        global $sys;

        $result = false;
        // an admin or system user may read every object e.g. for the admin data views
        if ($usr != null and ($usr->is_admin() or $usr->is_system())) {
            $result = true;
        } else {
            // a public object (the default) is readable by everyone
            $public_id = $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC);
            if ($this->share_id == null or $this->share_id == $public_id) {
                $result = true;
            } elseif ($usr != null and $this->owner_id != null and $this->owner_id == $usr->id) {
                // only the owner may read their own non-public object
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @return string the protection type code id based on the database id or an empty string if no protection is set
     */
    function protection_type_code_id(): string
    {
        global $sys;
        $result = '';
        if ($this->protection_id != null) {
            $result = $sys->typ_lst->ptc_typ->code_id($this->protection_id) ?? '';
        }
        return $result;
    }

    /**
     * @return string the protection type name based on the database id
     */
    function protection_type_name(): string
    {
        global $sys;

        // use the default share type if not set
        if ($this->protection_id <= 0) {
            $this->protection_id = $sys->typ_lst->ptc_typ->id(protect_type_shared::NO_PROTECT);
        }

        return $sys->typ_lst->ptc_typ->name($this->protection_id);
    }

    /**
     * dummy function for the link objects
     * that should always be overwritten by the child object
     * @return string e.g. verb_name for triples
     */
    function type_name_field(): string
    {
        log_err('type_name_field is not overwritten for the ' . $this::class . ' object');
        return verb_db::FLD_NAME;
    }


    /*
     * placeholder
     */

    /**
     * dummy function that should always be overwritten by the child object
     * @return string
     */
    function name_field(): string
    {
        $msg = 'ERROR: name_field not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    /**
     * dummy function for load_by_name_in_language that is overwritten by each object with a name
     * @param sql_creator $sc with the target db_type set
     * @param string $name the name of the object
     * @return sql_par without sql, because an object without a name cannot be selected by a name
     */
    function load_sql_by_name(sql_creator $sc, string $name): sql_par
    {
        log_err('load_sql_by_name not overwritten by ' . $this::class);
        return new sql_par($this::class);
    }

    /**
     * dummy function for the predicate object that should always be overwritten by the child object
     * @return string
     */
    function type_field(): string
    {
        $msg = 'ERROR: type_field not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    /**
     * dummy function for the subject object that should always be overwritten by the child object
     * TODO Prio 2 check that all child objects does overwrite this
     * @return string
     */
    function from_field(): string
    {
        $msg = 'ERROR: from_field not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    /**
     * only for link objects
     * the name of the "from" object
     * to be overwritten by the child object
     * @return string|null
     */
    function from_name(): ?string
    {
        $msg = 'ERROR: from_name not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    /**
     * dummy function for the object (grammar) object (computer science)
     * that should always be overwritten by the child object
     * @return string
     */
    function to_field(): string
    {
        $msg = 'ERROR: to_field not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    /**
     * only for link objects
     * @return array the fields that define what the link connects, which a user overlay row never has,
     *               because a user who changes them means another link e.g. the from, verb and to of a triple
     */
    function link_key_fields(): array
    {
        return [$this->from_field(), verb_db::FLD_ID, $this->to_field()];
    }

    /**
     * only for link objects
     * the name of the destination object
     * to be overwritten by the child object
     * @return string|null
     */
    function to_name(): ?string
    {
        $msg = 'ERROR: to_name not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    /**
     * placeholder function for the link target value
     * that should always be overwritten by the child object
     * @return string|null
     */
    function to_value(): string|null
    {
        $msg = 'ERROR: to_value not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    /**
     * only for link objects
     * the "from" object
     * to be overwritten by the child object
     * @return sandbox_named|combine_named|null
     */
    function fob(): sandbox_named|combine_named|null
    {
        return null;
    }

    /**
     * only for link objects
     * the destination object
     * to be overwritten by the child object
     * @return sandbox_named|combine_named|string|null
     */
    function tob(): sandbox_named|combine_named|string|null
    {
        return null;
    }


    /*
     * cast
     */

    /**
     * @param object $api_obj frontend API object filled with the database id
     */
    function fill_api_obj(object $api_obj, user_message $msg): void
    {
        $api_obj->set_id($this->id());
        $api_obj->share = $this->share_id;
        $api_obj->protection = $this->protection_id;
    }


    /*
     * load
     */

    /*
     * load functions differ for each object, so they are mostly in the child class and not this in the superclass
    */

    /**
     * TODO Prio 1 add the $msg parameter to be able to report errors to the user
     * load one database row e.g. word, triple, formula, view or component from the database.
     * for values and result the db key might be an 512-bit id or even a string
     * so for values and results the load_non_int_db_key function is used instead of this load function
     *
     * @param sql_par $qp the query parameters created by the calling function
     * @return int the id of the object found and zero if nothing is found
     */
    protected function load(sql_par $qp, user_message $msg): int
    {
        global $db_con;
        global $sys;

        // reset the id first, so that a missing database row is reported with id 0 as documented
        // and never with the stale id of e.g. a row that another user has deleted in the meantime,
        // because e.g. del() decides between delete and user exclude based on the reloaded id
        // (a found row sets the id again in the row_mapper, but only if the message carries no earlier error)
        $this->id = 0;
        $db_row = $db_con->get1($qp, $msg);
        // a false db row means that the query itself failed
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $sys->times->switch(system_time_type::DB_MAP);
            $this->row_mapper_sandbox($db_row, $msg);
            $sys->times->switch();
        }
        return $this->id();
    }

    /**
     * load a user sandbox object by id with its texts in the language of the request
     * the language only for an object with texts to translate, so that e.g. a reference loads as before
     * @param int $id the database id of the object
     * @param user_message $msg with the language of the request and to collect the load problems
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_id(int $id, user_message $msg): int
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        if ($this->is_translatable()) {
            $sc->set_language($msg->lan_id);
        }
        $qp = $this->load_sql_by_id($sc, $id);
        return $this->load($qp, $msg);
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
        return $this->load($qp, $msg);
    }

    /**
     * @param user_message|Message $msg the message of the request or a message without a request
     * @return int the database id of the language of the request or the default language
     */
    protected function request_language(user_message|Message $msg): int
    {
        $lan_id = languages::DEFAULT_ID;
        if ($msg instanceof user_message) {
            $lan_id = $msg->lan_id;
        }
        return $lan_id;
    }

    /**
     * load the object parameters for all users
     * the owner is not loaded here, because load_owner calls get_standard and so this function again,
     * so a caller that needs the owner uses owner() or load_owner() after this load
     * TODO Prio 2 for component also load the second column phrase, which the row mapper sets only by its id,
     *      e.g. by a component::load_standard that calls reload_wrd_col2 after this load
     * TODO Prio 1 create load_standard_by_name function if needed
     * @param int $id the database row id to select the standard row
     * @param user_message $msg to collect the error messages and suggested solutions for the calling user
     * @return bool true if the standard object has been loaded
     */
    function load_standard(int $id, user_message $msg): bool
    {
        global $db_con;

        if ($id == 0) {
            $lib = new library();
            $msg->add(msg_id::LOAD_STANDARD_ID_MISSING, [
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->dsp_id(),
            ]);
        } else {
            $sc = $db_con->sql_creator();
            $qp = $this->load_sql_standard($id, $sc);

            $db_row = $db_con->get1($qp, $msg);
            // TODO Prio 2 call the row mapper only if $msg
            if ($db_row !== false and $db_row !== null and $db_row !== []) {
                if (!$this->row_mapper_sandbox(
                    $db_row, $msg, true, false)) {
                    $lib = new library();
                    $msg->add(msg_id::LOAD_STANDARD_MAPPING_FAILED, [
                        msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                        msg_id::VAR_NAME => $this->dsp_id(),
                    ]);
                }
            }
        }
        return $msg->is_ok();
    }

    /**
     * load the object parameters that this user has overwritten until now
     *
     * @param int $id the database row id to select the standard row
     * @param user_message $msg to collect the error messages and suggested solutions for the calling user
     * @return bool true if the standard object has been loaded
     */
    function load_user_changes(int $id, user_message $msg): bool
    {
        global $db_con;

        if ($id == 0) {
            $lib = new library();
            $msg->add(msg_id::LOAD_USER_CHANGES_ID_MISSING, [
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $this->dsp_id(),
            ]);
        } else {
            $sc = $db_con->sql_creator();
            $this->id = $id;
            $qp = $this->load_sql_user_changes($sc);

            $db_row = $db_con->get1($qp, $msg);
            // a failed query is reported via $msg by the db layer and mapped like "no row found",
            // because a fatal crash of the row mapper would hide the fail message
            // TODO Prio 1 check why the row_mapper is called if $db_row is false
            if ($db_row !== false and $db_row !== null and $db_row !== []) {
                if (!$this->row_mapper_sandbox(
                    $db_row, $msg, true, false)) {
                    $lib = new library();
                    $msg->add(msg_id::LOAD_USER_CHANGES_MAPPING_FAILED, [
                        msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                        msg_id::VAR_NAME => $this->dsp_id(),
                    ]);
                }
            }
        }
        return $msg->is_ok();
    }

    /**
     * create the SQL to load the single default value always by the id
     * @param int $id the database row id to select the standard row
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_standard(int $id, sql_creator $sc): sql_par
    {
        $qp = new sql_par($this::class, new sql_type_list([sql_type::NORM]));
        $qp->name .= sql_db::FLD_ID;

        $sc->set_class($this::class);
        $sc->set_name($qp->name);
        $sc->set_fields($this->all_fields());
        $sc->add_where($this->id_field(), $id);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create the SQL to load the default values of many rows at once; the same query as
     * load_sql_standard but with an id list, so that a page that shows the changes of many objects
     * needs one query per object type instead of one per object
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $ids the database row ids to select the standard rows
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_standard_by_ids(sql_creator $sc, array $ids): sql_par
    {
        $qp = new sql_par($this::class, new sql_type_list([sql_type::NORM]));
        $qp->name .= 'ids';

        $sc->set_class($this::class);
        $sc->set_name($qp->name);
        $sc->set_fields($this->all_fields());
        $sc->add_where($this->id_field(), $ids);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * the database rows with the standard values of the given ids, by object id
     *
     * the rows and not the objects are returned, because the caller has the objects as the user
     * sees them and must map the standard row into a clone of them: a link object needs the linked
     * objects of the loaded object to map its row (like load_standard, which maps into $this)
     *
     * @param array $ids the database row ids of the objects of this class
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return array the database row with the standard values by the object id
     */
    function load_standard_rows_by_ids(array $ids, user_message $msg): array
    {
        global $db_con;

        $result = [];
        if ($ids == []) {
            return $result;
        }
        $qp = $this->load_sql_standard_by_ids($db_con->sql_creator(), $ids);
        $db_rows = $db_con->get($qp, $msg, 'standard by ids');
        foreach ($db_rows as $db_row) {
            $id = $db_row[$this->id_field()] ?? 0;
            if ($id != 0) {
                $result[$id] = $db_row;
            }
        }
        return $result;
    }

    /**
     * create an SQL statement to retrieve the user changes of the current object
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
        $qp = new sql_par($this::class);
        $qp->name .= sql::NAME_EXT_USER_CONFIG;
        $sc_par_lst->add(sql_type::USER);
        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields($this->all_sandbox_fields());
        $sc->add_where($this->id_field(), $this->id());
        $sc->add_where(user_db::FLD_ID, $this->get_user()->id);
        // the user row of a user is the row of the default language, the other rows hold its translations
        $sc->add_where_default_language();
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * create the SQL to load a sandbox object with numeric user-specific fields
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox $sbx the name of the child class from where the call has been triggered
     * @param string $query_name the name extension to make the query name unique
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_usr_num(sql_creator $sc, sandbox $sbx, string $query_name): sql_par
    {
        $qp = new sql_par($sbx::class);
        $qp->name .= $query_name;

        $sc->set_class($sbx::class);
        $sc->set_name($qp->name);
        $qp->name .= $sc->add_language();
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields($sbx::FLD_NAMES);
        $sc->set_usr_fields($sbx::FLD_NAMES_USR);
        $sc->set_usr_num_fields($sbx::FLD_NAMES_NUM_USR);
        $sc->set_usr_only_fields($sbx::FLD_NAMES_USR_ONLY);

        return $qp;
    }

    /**
     * prepare the SQL parameter to load a single user-specific value
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name of the selection fields to make the query name unique
     * @param array $fields list of the fields from the child object
     * @param array $usr_fields list of the user specified fields from the child object
     * @param array $usr_num_fields list of the fields from the child object
     * @param bool $in_language true for an object whose texts are read in the language of the request (set_language)
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_fields(
        sql_creator $sc,
        string      $query_name,
        array       $fields,
        array       $usr_fields,
        array       $usr_num_fields,
        bool        $in_language = false
    ): sql_par
    {
        $qp = parent::load_sql($sc, $query_name);
        // before the user fields, because the joins of the language are created with them
        if ($in_language) {
            $qp->name .= $sc->add_language();
        }
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields($fields);
        $sc->set_usr_fields($usr_fields);
        $sc->set_usr_num_fields($usr_num_fields);

        return $qp;
    }

    /**
     * function that can be overwritten or extended by the child object
     * @return array with all field names of the user sandbox object excluding the prime id field
     */
    protected function all_sandbox_fields(): array
    {
        return array();
    }

    /**
     * set the owner of the standard row as the user of this object
     * or take the ownership for the user of this object if the standard row has no owner,
     * which is probably due to an error in an older program version
     * not called by load_standard, because get_standard calls load_standard, so the load would recurse
     * @param user_message $msg to collect the problems of loading or changing the owner
     * @return bool true if the owner has been loaded or the ownership has been taken
     */
    function load_owner(user_message $msg): bool
    {
        $result = false;

        if ($this->id() > 0) {

            // TODO Prio 2 try to avoid using load_test_user
            if ($this->owner_id() > 0) {
                $usr = new user;
                if ($usr->load_by_id($this->owner_id(), $msg)) {
                    $this->set_user($usr);
                    $result = true;
                }
            } else {
                // set_owner writes the owner to the standard row and sets it for this object only if the write has worked
                $result = $this->set_owner($this->get_user()->id, $msg);
            }
        }
        return $result;
    }

    /**
     * check if the objects have been loaded
     * @param user_message $msg to collect the message due to missing links
     * @returns bool  false if the loading has failed
     */
    function reload_objects(user_message $msg): bool
    {
        if ($this->is_link_obj()) {
            // check if the required parameters are set
            if ($this::class != ref::class) {
                if (($this->fob()->id() == 0 or $this->tob()->id() == 0) and $this->id() == 0) {
                    $msg->add(msg_id::MANDATORY_LINK_ID_MISSING, [
                        msg_id::VAR_NAME => $this->dsp_id()
                    ]);
                }
            }
        }
        return $msg->is_ok();
    }


    /*
     * info
     */

    /**
     * get the user who uses the value that most other users use to reduce the number of user overwrites
     * with the sql creator like load_sql_of_users_that_changed, because the user table of an object with texts
     * has one row per language since wave 1 and a translation alone does not use the object,
     * so the next owner is chosen by the rows of the default language (docs/llm/log/2026-12-08_language_L3b.md)
     * TODO Prio 2 exclude the owner as the name says, which the former sql_db statement did not do either
     *
     * @param sql_creator $sc with the target db_type set
     * @return sql_par sql parameter to get the user id of the most often used link (position) beside the standard (position)
     */
    function load_sql_median_user(sql_creator $sc): sql_par
    {
        $qp = new sql_par($this::class);
        $qp->name .= sql::NAME_EXT_MEDIAN_USER;
        if ($this->owner_id() > 0) {
            $qp->name .= sql::NAME_SEP . sql::NAME_EXT_EX_OWNER;
        }
        // the class name and not the short table name, so that a link table gets no name field
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]));
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields([user_db::FLD_ID]);
        $sc->add_where($this->id_field(), $this->id());
        $sc->add_where(fields::FLD_EXCLUDED, 1, sql_par_type::INT_NOT_OR_NULL);
        $sc->add_where_default_language();
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * @param user_message $msg to enrich with problems and suggested solutions
     * @returns int the user id of the most often used link (position) beside the standard (position)
     * TODO Prio 1 review, because the median is not taking into account the number of standard used values
     */
    function median_user(user_message $msg): int
    {
        log_debug($this->dsp_id() . ' beside the owner (' . $this->owner_id() . ')');

        global $db_con;
        $result = 0;

        $qp = $this->load_sql_median_user($db_con->sql_creator());
        $db_row = $db_con->get1($qp, $msg);
        // an object without any user sandbox row returns no median user row at all,
        // so fall back to the owner (or the requesting user) like for a zero user id
        if (($db_row[user_db::FLD_ID] ?? 0) > 0) {
            $result = $db_row[user_db::FLD_ID];
        } else {
            if ($this->owner_id() > 0) {
                $result = $this->owner_id();
            } else {
                if ($this->get_user()->id > 0) {
                    $result = $this->get_user()->id;
                }
            }
        }
        log_debug('for ' . $this->dsp_id() . ': ' . $result);
        return $result;
    }


    /*
     * owner and access
     */

    /**
     * make sure that only an admin or system user changes the protection level beyond the user level:
     * a protection reduction is denied for a normal user and the database protection level is kept;
     * setting the admin protection (or higher) is also denied for a normal user - for a change
     * and for a new object - because otherwise a user could self-lock an object
     * so that only an admin can change it; in both cases the protection is limited
     * and a warning is added to the given message
     * the protection ids are expected to be in rising order e.g. 1 no protection to 4 no change
     *
     * @param sandbox|CombineObject|IdObject|null $db_obj the object as it is saved in the database or null for a new object
     * @param user_message $msg with the user who has requested the change and to report a denied protection change
     * @return void because the adjusted protection of this object and the message are the result
     */
    function check_protection_change(
        CombineObject|sandbox|IdObject|null $db_obj,
        user_message                        $msg
    ): void
    {
        global $sys;

        // the admin permission is based on the requesting user of the message and never on the
        // object user, because e.g. an admin owned word must not allow a normal user to change
        // the protection
        $usr_req = $msg->usr;

        if ($this->protection_id != null) {
            if ($usr_req == null) {
                // a missing requesting user is an internal inconsistency (already reported by
                // set_requesting_user of save), so fail closed and deny the protection change
                // like for a normal user instead of applying it unchecked
                $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
            }
            if ($usr_req == null or (!$usr_req->is_admin() and !$usr_req->is_system())) {
                $db_protect_id = $db_obj?->protection_id();

                // only an admin or system user may set the admin protection or higher
                $admin_protect_id = $sys->typ_lst->ptc_typ->id(protect_type_shared::ADMIN);
                $is_raise = ($db_protect_id == null or $this->protection_id > $db_protect_id);
                if ($this->protection_id >= $admin_protect_id and $is_raise) {
                    $requested_name = $this->protection_type_name();
                    if ($db_protect_id != null) {
                        $this->set_protection_id($db_protect_id);
                    } else {
                        // for a new object fall back to the highest level a normal user may set
                        $this->set_protection_id($sys->typ_lst->ptc_typ->id(protect_type_shared::USER));
                    }
                    $msg->add_warning_with_vars(msg_id::PROTECTION_RAISE_DENIED, [
                        msg_id::VAR_NAME => $this->name(),
                        msg_id::VAR_PROTECT => $this->protection_type_name(),
                        msg_id::VAR_PROTECT_CHK => $requested_name
                    ]);
                }

                // only an admin or system user may reduce the protection level
                if ($db_protect_id != null and $this->protection_id < $db_protect_id) {
                    $msg->add_warning_with_vars(msg_id::PROTECTION_REDUCE_DENIED, [
                        msg_id::VAR_NAME => $this->name(),
                        msg_id::VAR_PROTECT => $db_obj->protection_type_name(),
                        msg_id::VAR_PROTECT_CHK => $this->protection_type_name()
                    ]);
                    $this->set_protection_id($db_protect_id);
                }
            }
        }
    }

    /**
     * if the user is an admin the user can force to be the owner of this object
     * TODO Prio 2 review
     *
     * @param user $usr the user who shall become the new owner of this object (the subject of the change, not the requesting user)
     * @param user_message $msg with the requesting user and to report a denied ownership change
     * @return bool true if the ownership has been taken
     */
    function take_ownership(user $usr, user_message $msg): bool
    {
        $result = false;
        log_debug($this->dsp_id());

        if ($this->get_user()->is_admin()) {
            // the standard translations are the rows of the owner, so the old owner is read before the change
            $old_owner_id = 0;
            if ($this->is_translatable()) {
                $old_owner_id = $this->owner_id_loaded($msg);
            }
            // create a user db row for the current owner
            // TODO Prio 3 activate $result .= $this->usr_cfg_create_all();
            // take over the ownership by an admin
            $result = $this->set_owner($usr->id, $msg); // TODO Prio 2 remove double getting of the user object
            if ($result and $old_owner_id != 0 and $old_owner_id != $usr->id) {
                $result = $this->move_translations($old_owner_id, $usr, $msg);
            }
            // set the protection to avoid that the admin is losing the ownership
            // TODO Prio 3 activate $result .= $this->usr_cfg_cleanup();
        }

        log_debug($this->dsp_id() . ' done');
        return $result;
    }

    /**
     * change the owner of the object
     * any calling function should make sure that taking setting the owner is allowed
     * and that all user values
     * TODO Prio 2 review sql and object field compare of user and standard
     */
    function set_owner(
        int          $new_owner_id,
        user_message $msg
    ): bool
    {
        log_debug($this->dsp_id() . ' to ' . $new_owner_id);

        global $db_con;
        $result = true;

        if ($this->id() > 0 and $new_owner_id > 0) {
            // to recreate the calling object
            $std = $this->clone_reset(true);
            // without the standard row the owner cannot be changed, and the message of the load says why
            $result = $std->load_standard($this->id(), $msg);
            // the standard load sets only the ids of the linked objects, but the update checks that they are valid
            if ($result and $std->is_link_obj()) {
                $result = $std->reload_objects($msg);
            }
            $new_owner = new user;
            if ($result and $new_owner->load_by_id($new_owner_id, $msg)) {
                // the owner is the user of the standard row, so the update compares the new with the old owner
                $old_owner = new user;
                $old_owner->id = (int)$std->owner_id();
                $std->set_user($old_owner);
                $std_owned = clone $std;
                $std_owned->set_user($new_owner);
                // the verdict of the update only, like sandbox_multi::set_owner, because a message that the
                // caller has collected before must not turn a written owner change into a failure
                $upd_msg = new user_message($msg->usr);
                $result = $std_owned->update_standard_fields($db_con, $std, $upd_msg);
                $msg->merge($upd_msg);
                // the object continues as the new owner only if the standard row has it, so that e.g. del
                // never removes the user row of a user who is no owner
                if ($result) {
                    $this->set_owner_id($new_owner_id);
                    $this->set_user($new_owner);
                }
            } else {
                $result = false;
            }

            log_debug('for ' . $this->dsp_id() . ' to ' . $new_owner_id . ': number of db updates: ' . $result);
        }
        return $result;
    }

    /**
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return bool true if no other user has modified the object
     * assuming that in this case no confirmation from the other users for an object change is needed
     */
    function not_changed(user_message $msg): bool
    {
        $result = true;
        $lib = new library();
        log_debug($this->id() . ' by someone else than the owner ' . $this->owner_id());

        $other_usr_id = $this->changer($msg);
        if ($other_usr_id > 0) {
            $result = false;
        }

        log_debug($this->id() . ' is ' . $lib->dsp_bool($result));
        return $result;
    }

    /**
     * true if no one has used the object
     * TODO Prio 1 if this has been used for calculation, this is also used
     * @param user_message $msg to enrich with problems and suggested solutions
     */
    function not_used(user_message $msg): bool
    {
        $result = true;
        log_debug($this->id());

        $lib = new library();
        $using_usr_id = $this->median_user($msg);
        if ($using_usr_id > 0) {
            $result = false;
        }

        log_debug($lib->dsp_bool($result));
        return $result;
    }

    /**
     * if the object has been changed by someone else than the owner the user id is returned
     * but only return the user id if the user has not also excluded it
     * @param user_message $msg to enrich with problems and suggested solutions
     * @returns int the user id of someone who has changed the object, but is not owner
     */
    function changer(user_message $msg): int
    {
        log_debug($this->dsp_id());

        global $db_con;

        $user_id = 0;
        $db_con->set_class($this::class);
        $db_con->set_usr($this->get_user()->id);
        $qp = $this->load_sql_changer($db_con->sql_creator());
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row) {
            $user_id = $db_row[user_db::FLD_ID];
        }

        log_debug('is ' . $user_id);
        return $user_id;
    }

    /**
     * create an SQL statement to get all the users that have changed this value
     *
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_changer(sql_creator $sc): sql_par
    {
        $qp = new sql_par($this::class);
        $qp->name .= 'changer';
        if ($this->owner_id() > 0) {
            $qp->name .= sql::NAME_SEP . sql::NAME_EXT_EX_OWNER;
        }
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]));
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(array(user_db::FLD_ID));
        $sc->add_where($this->id_field(), $this->id());
        if ($this->owner_id() > 0) {
            $sc->add_where(user_db::FLD_ID, $this->owner_id(), sql_par_type::INT_NOT);
        }
        $sc->add_where(fields::FLD_EXCLUDED, 1, sql_par_type::CONST_OR_NULL);
        // a translation does not change the object, so it never keeps the owner from changing the standard
        $sc->add_where_default_language();
        $qp->sql = $sc->sql();

        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * @return user_list a list of all user that have ever changed the object (beside the owner)
     */
    function changed_by(user_message $msg): user_list
    {
        log_debug($this->dsp_id());

        global $db_con;

        $usr_id_lst = array();
        $result = new user_list($this->get_user());

        // add object owner
        //$usr_id_lst[] = $this->owner_id();
        $qp = $this->load_sql_of_users_that_changed($db_con->sql_creator());
        $db_usr_lst = $db_con->get($qp, $msg, 'sandbox user list');
        foreach ($db_usr_lst as $db_usr) {
            if ($db_usr[user_db::FLD_ID] > 0) {
                $usr_id_lst[] = $db_usr[user_db::FLD_ID];
            }
        }
        $result->load_by_ids($db_con, $usr_id_lst, $msg);

        return $result;
    }

    /**
     * create an SQL statement to get a list of all user that have ever changed the object
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_of_users_that_changed(sql_creator $sc): sql_par
    {
        $qp = new sql_par($this::class);
        $qp->name .= 'user_list';

        // the class name and not the short table name, so that sql_creator::DB_TYPES_NOT_NAMED
        // matches: a link table like user_component_links has no name field, and with the short
        // name the query selected s.component_link_name and the database rejected it
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]));
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_join_fields(
            array_merge(array(user_db::FLD_ID, user_db::FLD_NAME), user_db::FLD_NAMES_LIST),
            user::class,
            user_db::FLD_ID,
            user_db::FLD_ID);
        $sc->add_where($this->id_field(), $this->id());
        $sc->add_where(fields::FLD_EXCLUDED, 1, sql_par_type::INT_NOT_OR_NULL);
        // a translation does not change the object and would list the user once more
        $sc->add_where_default_language();

        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to get the users that have ever changed one of the given objects;
     * the same query as load_sql_of_users_that_changed but for many objects at once, so that a page
     * that shows the changes of many objects needs one query per object type instead of one per
     * object (see change_log_list::load_changed_objects)
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $ids the database ids of the objects of this class
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_of_users_that_changed_by_ids(sql_creator $sc, array $ids): sql_par
    {
        $qp = new sql_par($this::class);
        $qp->name .= 'user_list_by_ids';

        // the class name and not the short table name, so that sql_creator::DB_TYPES_NOT_NAMED
        // matches and a link table like user_component_links does not get a name field
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]));
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        // only the id and the name of the user are joined and not user_db::FLD_NAMES_LIST like in
        // load_sql_of_users_that_changed, because the user has a view_id and a source_id of its own
        // and a joined field of the same name would overwrite the id of the changed object
        $sc->set_join_fields(
            array(user_db::FLD_ID, user_db::FLD_NAME),
            user::class,
            user_db::FLD_ID,
            user_db::FLD_ID);
        $sc->add_where($this->id_field(), $ids);
        $sc->add_where(fields::FLD_EXCLUDED, 1, sql_par_type::INT_NOT_OR_NULL);
        // like load_sql_of_users_that_changed a translation does not count as a change
        $sc->add_where_default_language();

        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * the users that have changed one of the given objects of this class, by object id
     *
     * the users themselves are loaded once for all objects, so that this needs two queries for any
     * number of objects, whereas changed_by needs two queries per object
     *
     * @param array $ids the database ids of the objects of this class
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return array the user_list of the users that have changed the object, by object id
     */
    function changed_by_ids(array $ids, user_message $msg): array
    {
        global $db_con;

        $result = [];
        if ($ids == []) {
            return $result;
        }
        $qp = $this->load_sql_of_users_that_changed_by_ids($db_con->sql_creator(), $ids);
        $db_rows = $db_con->get($qp, $msg, 'sandbox user list by ids');
        $usr_ids = [];
        $usr_ids_by_row = [];
        foreach ($db_rows as $db_row) {
            $usr_id = $db_row[user_db::FLD_ID] ?? 0;
            $row_id = $db_row[$this->id_field()] ?? 0;
            if ($usr_id > 0 and $row_id != 0) {
                $usr_ids[] = $usr_id;
                $usr_ids_by_row[$row_id][] = $usr_id;
            }
        }
        // load the users of all objects with one query instead of one query per object
        $usr_lst = new user_list($this->get_user());
        $usr_lst->load_by_ids($db_con, array_unique($usr_ids), $msg);
        foreach ($usr_ids_by_row as $row_id => $row_usr_ids) {
            $row_lst = new user_list($this->get_user());
            foreach ($usr_lst->lst() as $usr) {
                if (in_array($usr->id(), $row_usr_ids)) {
                    $row_lst->add($usr);
                }
            }
            $result[$row_id] = $row_lst;
        }
        return $result;
    }

    /**
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return true if no one else one has used the object
     * TODO Prio 2 rename to used_by_no_one_else: if this should be true if no one else has been used this object e.g. for calculation
     */
    function used_by_someone_else(user_message $msg): bool
    {
        $result = true;
        log_debug($this->id());

        $lib = new library();
        $owner_id = $this->owner_id();
        $this_user_id = $this->get_user()->id;
        log_debug('owner is '
            . $owner_id . ' and the change is requested by '
            . $this_user_id);

        if ($owner_id == $this_user_id or $owner_id <= 0) {
            $changer_id = $this->changer($msg);
            // removed "OR $changer_id <= 0" because if no one has changed the object jet does not mean that it can be changed
            log_debug('changer is '
                . $changer_id . ' and the change is requested by '
                . $this_user_id);
            if ($changer_id == $this_user_id or $changer_id <= 0) {
                $result = false;
            }
        }

        log_debug(': ' . $lib->dsp_bool($result));
        return $result;
    }

    /**
     * true if the normal (not user table) db row can be changed
     *
     * @param user_message $msg a message for the user what should be changed if something failed
     * @return bool true if the user is the owner and no one else has changed the object
     *              because if another user has changed the object and the original value is changed,
     *              maybe the user object also needs to be updated
     */
    function can_change(user_message $msg): bool
    {
        $can_change = false;

        $lib = new library();
        // if the user who wants to change it, is the owner, he can do it
        // or if the owner is not set, he can do it (and the owner should be set, because every object should have an owner)
        log_debug('owner is ' . $this->owner_id() . ' and the change is requested by ' . $this->get_user()->id);
        if ($this->owner_id() == $this->get_user()->id
            or $this->owner_id() <= 0) {
            $can_change = true;
            if ($this::class == formula::class) {
                if (!def::UI_CAN_CHANGE_FORMULA_NAME) {
                    $can_change = false;
                    $msg->add(msg_id::FORMULA_RENAME_NOT_ALLOWED, [
                        msg_id::VAR_NAME => $this->name()
                    ]);
                }
            }
            if ($this->owner_id() <= 0) {
                // an ownerless object (shared or seed data) is the standard row seen by all users,
                // so only a logged-in user may take it over; an anonymous ip user must not change
                // the shared row (idor) - its change is routed to a user specific overlay instead
                if ($this->get_user()->is_ip_user()) {
                    $can_change = false;
                } else {
                    log_warning('owner for ' . $this::class . ' ' . $this->dsp_id() . ' has not been set');
                    // TODO Prio 3 get best owner and set it
                }
            }
        }

        log_debug($this::class . $lib->dsp_bool($can_change));
        return $can_change;
    }


    /*
     * sandbox
     */

    /**
     * @return bool true if a record for a user-specific configuration already exists in the database
     */
    function has_usr_cfg(): bool
    {
        $result = false;
        if ($this->usr_cfg_id > 0) {
            $result = true;
        }
        return $result;
    }

    /**
     * @return bool true if a record is the standard for users that have not changed this object
     */
    function is_default(): bool
    {
        $result = false;
        if ($this->usr_cfg_id === null) {
            $result = true;
        }
        return $result;
    }

    /**
     * remove a user adjustment without check, but with the change log entry (e.g. word_delete_log_user)
     * log a system error if a technical error has occurred
     *
     * @return bool true if the user sandbox row has successfully been deleted
     */
    function del_usr_cfg_exe(sql_db $db_con, user_message $msg): bool
    {
        log_debug($this->dsp_id() . ' und user ' . $this->get_user()->name);
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);

        $result = false;
        $action = 'Deletion of user ' . $class_name . ' ';
        $msg_failed = $this->id() . ' failed for ' . $this->get_user()->name;

        $db_con->set_class($this::class, true);
        $qp = $this->sql_delete($db_con->sql_creator(), $msg, new sql_type_list([sql_type::LOG, sql_type::USER]));
        $db_con->delete($qp, $this::class . ' user exclusions', $msg);
        $msg_txt = $msg->get_message();
        if ($msg_txt == '') {
            $this->usr_cfg_id = null;
            $result = true;
            // after removing the user sandbox row switch off the sandbox usage
            // of the user if no user sandbox row is left
            $this->get_user()->check_sandbox_usage($db_con, $msg);
        } else {
            log_err($action . $msg_failed . ' because ' . $msg_txt);
        }
        return $result;
    }

    /**
     * remove user adjustment and log it (used by user.php to undo the user changes)
     * the log entry and the delete are one sql function of del_usr_cfg_exe (e.g. word_delete_log_user)
     * @return bool true if no error has occurred
     */
    function del_usr_cfg(user_message $msg): bool
    {
        log_debug($this->dsp_id());
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);

        global $db_con;
        $result = true;

        if ($this->id() > 0 and $this->get_user()->id() > 0) {
            $db_con->usr_id = $this->get_user()->id;
            $result = $this->del_usr_cfg_exe($db_con, $msg);
        } else {
            log_err('The database ID and the user must be set to remove a user-specific modification of ' . $class_name . '.', $this::class . '->del_usr_cfg');
        }

        return $result;
    }

    /**
     * create a database record to save user-specific settings for a user sandbox object
     * TODO Prio 2 combine the reread and the adding in a commit transaction; same for all db change transactions
     * TODO Prio 2 create an overwrite for the link log message to be able to remove the placeholder functions fob and tob
     * @param user_message $msg to report to the requesting user why the overlay row was not created
     * @return bool false if the creation has failed and true if it was successful or not needed
     */
    protected function add_usr_cfg(user_message $msg): bool
    {
        global $db_con;
        // a local buffer, because the is_ok() checks below must judge only this insert and not an
        // error the caller has collected before; the reasons are merged into the request message
        $usr_msg = new user_message($msg->usr);

        $result = true;

        if (!$this->has_usr_cfg()) {
            if ($this->is_named_obj()) {
                log_debug('for "' . $this->dsp_id() . ' und user ' . $this->get_user()->name);
            } elseif ($this->is_link_obj()) {
                if ($this->fob() != null and $this->tob() != null) {
                    log_debug('for "' . $this->from_name() . '"/"' . $this->to_name()
                        . '" by user "' . $this->get_user()->name . '"');
                } else {
                    log_debug('for "' . $this->id() . '" and user "' . $this->get_user()->name . '"');
                }
            } else {
                log_err('Unknown user sandbox ' . $this::class, $this::class . '->log_add');
            }

            if ($this->still_has_no_usr_cfg($usr_msg)) {
                $log_id = 0;
                $sc = $db_con->sql_creator();
                $qp = $this->sql_insert($sc, $usr_msg, new sql_type_list([sql_type::USER]));
                if ($usr_msg->is_ok()) {
                    $msg = 'add ' . $this->dsp_id() . ' for user ' . $this->get_user()->dsp_id();
                    if ($db_con->insert($qp, $msg, $usr_msg)) {
                        $log_id = $usr_msg->get_row_id();
                    }
                }
                if ($log_id <= 0) {
                    log_err('Insert of ' . sql_db::USER_PREFIX . $this::class . ' failed.');
                    $result = false;
                } else {
                    $this->usr_cfg_id = $log_id;
                    // remember that the user now has sandbox rows, so the pages for this user
                    // must be created from the user sandbox and not from the standard page cache
                    $this->get_user()->set_uses_sandbox($usr_msg);
                    if (!$usr_msg->is_ok()) {
                        log_err('setting the sandbox usage of ' . $this->get_user()->dsp_id()
                            . ' failed due to ' . $usr_msg->all_message_text());
                    }
                }
            }
        }
        $msg->merge($usr_msg);
        return $result;
    }

    /**
     * check again if there ist not yet a record
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return bool true if the user has done some personal changes on this object
     */
    protected function still_has_no_usr_cfg(user_message $msg): bool
    {
        global $db_con;
        $result = true;

        // check again if there ist not yet a record
        $qp = $this->load_sql_user_changes($db_con->sql_creator());
        $db_con->usr_id = $this->get_user()->id;
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->usr_cfg_id = $db_row[$this->id_field()];
            if ($this->has_usr_cfg()) {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * check if the database record for the user-specific settings can be removed
     * TODO Prio 2 separate the query parameter creation and add a unit test
     * @return bool false if the deletion has failed and true if it was successful or not needed
     */
    protected function del_usr_cfg_if_not_needed(user_message|Message $msg): bool
    {

        global $db_con;
        $result = true;

        // TODO Prio 2 check if next line is working
        //if ($this->has_usr_cfg) {

        // check again if there ist not yet a record
        $qp = $this->load_sql_user_changes($db_con->sql_creator());
        $db_con->usr_id = $this->get_user()->id;
        $usr_cfg_row = $db_con->get1($qp, $msg);
        if ($usr_cfg_row) {
            log_debug('check for "' . $this->dsp_id() . ' und user ' . $this->get_user()->name . ' with (' . $qp->sql . ')');
            if ($usr_cfg_row[$this->id_field()] > 0) {
                if ($this->no_usr_fld_used($this->all_sandbox_fields(), $usr_cfg_row)) {
                    $result = $this->del_usr_cfg_exe($db_con, $msg);
                }
            }
        }
        //}

        // don't throw an error message if another account has removed the user sandbox row in the meantime
        if (!$this->has_usr_cfg()) {
            $result = true;
        }

        return $result;
    }

    /**
     * check if the database row with the user-specific data is still needed
     *
     * @param array $fld_lst all potential user-specific fields of the object
     * @param array $db_row the database record of the user table
     * @return bool true if no field contains any user overwrites
     */
    protected function no_usr_fld_used(array $fld_lst, array $db_row): bool
    {
        $result = true;
        // the last update is an internal field like in is_empty_except_internal_fields, so it
        // never keeps a user row e.g. after the undo of a formula expression change
        foreach (array_diff($fld_lst, [fields::FLD_LAST_UPDATE]) as $field_name) {
            $val = $db_row[$field_name] ?? '';
            // an empty or zero value is never a user overwrite: the merged load falls back to
            // the standard value for null and '', a type id is never zero and a zero of a system
            // calculated field (e.g. the impact) is just the technical default of the row insert;
            // except an empty description, which clears the standard description for this user
            // (see sql_creator::sql_usr_field)
            $cleared = ($field_name == fields::FLD_DESCRIPTION and ($db_row[$field_name] ?? null) === '');
            if (($val != '' and $val != 0) or $cleared) {
                // name the blocking field, so an unexpectedly kept user row can be explained
                log_debug('user overwrite ' . $field_name . '=' . $val
                    . ' keeps the user row of ' . $this->dsp_id());
                $result = false;
            }
        }
        return $result;
    }

    /**
     * check if the sandbox can be added to the database
     *
     * @param user_message|Message $msg including suggested solutions if something is missing e.g. the user
     * @return bool false if something is missing
     */
    function db_ready(user_message|Message $msg): bool
    {
        if ($this->get_user() == null) {
            $this->set_user($this->get_user());
            $msg->add(msg_id::USER_MISSING,
                [msg_id::VAR_NAME => $this->dsp_id()]);
        }
        return $msg->is_ok();
    }


    /*
     * log
     */

    /**
     * set the log entry parameter for a new-named object
     * for all not named objects like links, this function is overwritten
     * e.g. that the user can see "added formula 'scale millions' to the word 'mio'"
     * @param user_message $msg to report a failed change log write to the requesting user
     */
    function log_add(user_message $msg): change
    {
        log_debug($this->dsp_id());
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);

        $log = new change($this->get_user());

        $log->set_action(change_actions::ADD, $msg);
        // TODO Prio 2 add the table exceptions from sql_db
        $log->set_table($class_name . sql_db::TABLE_EXTENSION, $msg);
        $log->row_id = 0;
        $log->add($msg);

        return $log;
    }

    /**
     * set the log entry parameter for a new link object
     * @param user_message $msg to report a failed change log write to the requesting user
     */
    function log_link_add(user_message $msg): change_link
    {
        log_err_msg('The dummy parent method log_link_add has been called for '
            . $this::class . ', which should never happen', $msg);
        return new change_link($this->get_user());
    }

    /**
     * set the main log entry parameters for updating one field
     * @param user_message $msg to report why the change is logged to the user overlay table
     */
    private function log_upd_common($log, user_message $msg)
    {
        log_debug($this->dsp_id());
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);
        $log->set_user($this->get_user());
        $log->set_action(change_actions::UPDATE, $msg);
        if ($this->can_change($msg)) {
            // TODO Prio 2 add the table exceptions from sql_db
            $log->set_table($class_name . sql_db::TABLE_EXTENSION, $msg);
        } else {
            $log->set_table(sql_db::TBL_USER_PREFIX . $class_name . sql_db::TABLE_EXTENSION, $msg);
        }

        return $log;
    }

    /**
     * create a log object for an update of an object field
     */
    function log_upd_field(user_message $msg): change
    {
        log_debug($this->dsp_id());
        $log = new change($this->get_user());
        return $this->log_upd_common($log, $msg);
    }

    /**
     * create a log object for an update of link
     * @param user_message $msg to report a failed change log write to the requesting user
     */
    function log_upd_link(user_message $msg): change_link
    {
        log_debug($this->dsp_id());
        $log = new change_link($this->get_user());
        return $this->log_upd_common($log, $msg);
    }

    /**
     * create a log object for an update of an object field or a link
     * e.g. that the user can see "moved formula list to position 3 in phrase view"
     */
    function log_upd(user_message $msg)
    {
        log_debug($this->dsp_id());
        if ($this->is_named_obj()) {
            $log = $this->log_upd_field($msg);
        } else {
            $log = $this->log_upd_link($msg);
        }
        return $this->log_upd_common($log, $msg);
    }

    /**
     * dummy function definition that will be overwritten by the child object
     * @param user_message $msg to report a failed change log write to the requesting user
     * @return change_link
     */
    function log_del_link(user_message $msg): change_link
    {
        log_err_msg('The dummy parent method log_del_link has been called for '
            . $this::class . ', which should never happen', $msg);
        return new change_link($this->get_user());
    }

    /**
     * preform the pre save checks e.g.
     * check if the user has requested to use a preserved name for the sandbox object and if return a message to the user
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @return bool true if everything has been fine
     */
    protected function check_save(user_message $msg): bool
    {
        $msg_txt = 'The dummy parent method reserved_names has been called for ' . $this::class . ', which should never happen';
        $msg->add_message_text($msg_txt);
        log_err($msg_txt);
        return $msg->is_ok();
    }

    /**
     * @param user_message $msg to report a change log entry that cannot be written
     * @return change_log the object that is used to log the user changes
     */
    function log_object(user_message $msg): change_log
    {
        return new change($this->get_user());
    }


    /*
     * save fields
     */

    /**
     * write the changes to the standard row, which the user may change e.g. because no other user has used it,
     * and remove the user row that is not needed any more
     *
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @param sandbox $db_rec the database row before saving the changes whereas $this is the row with the changes
     * @param sandbox $std_rec the database row defined as standard because it is used by most users
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation e.g. with log
     */
    private function save_standard_row(
        sql_db        $db_con,
        sandbox       $db_rec,
        sandbox       $std_rec,
        user_message  $msg,
        sql_type_list $sc_par_lst
    ): void
    {
        $sc = $db_con->sql_creator();
        $usr_par_lst = clone $sc_par_lst;
        $usr_par_lst->add(sql_type::USER);
        $no_diff = $this->no_diff($std_rec, $msg, $sc_par_lst);
        $qp = null;
        if (!$no_diff) {
            // TODO Prio 3 maybe check of other user have used the object and if yes keep or inform
            // null if no field has changed or e.g. if the do not update a link guard has refused the update
            $qp = $this->sql_update($sc, $db_rec, $msg, $sc_par_lst);
            if ($qp != null) {
                $obj_name = new library()->class_to_name($this::class);
                $db_con->update($qp, 'update ' . $obj_name . $this->dsp_id(), $msg);
            }
        }
        // the user row is kept if the update of the standard row has not been written
        if ($this->has_usr_cfg() and ($no_diff or $qp != null)) {
            $qp = $this->sql_delete($sc, $msg, $usr_par_lst);
            $db_con->delete($qp, 'remove user overwrites of ' . $this->dsp_id(), $msg);
        }
        if ($msg->is_ok()) {
            // check if some user overwrites can be removed
            $this->del_usr_cfg_if_not_needed($msg); // don't care what the result is, because in most cases it is fine to keep the user sandbox row
        }
        /*
        // check if renaming this object breaks any user's sandbox
        if ($usr_msg->is_ok() and $this->is_key_updated($db_rec)) {
            $this->fix_user_overwrites_after_rename($db_rec, $usr_msg);
        }
        */
    }

    /**
     * write the changes of a user, who may not change the standard row, to the user row
     *
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @param sandbox $db_rec the database row as the user sees it before saving the changes
     * @param sandbox $std_rec the database row defined as standard because it is used by most users
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation e.g. with log
     */
    private function save_user_row(
        sql_db        $db_con,
        sandbox       $db_rec,
        sandbox       $std_rec,
        user_message  $msg,
        sql_type_list $sc_par_lst
    ): void
    {
        $sc = $db_con->sql_creator();
        $obj_name = new library()->class_to_name($this::class);
        $usr_par_lst = clone $sc_par_lst;
        $usr_par_lst->add(sql_type::USER);
        $this->sync_code_ids($std_rec);
        // TODO Prio 2 check why $this seems to be here updated but not in the sandbox multi object
        if ($this->has_usr_cfg()) {
            if ($this->no_diff($std_rec, $msg, $usr_par_lst)) {
                $qp = $this->sql_delete($sc, $msg, $usr_par_lst);
                $db_con->delete($qp, 'remove user overwrites of ' . $this->dsp_id(), $msg);
            } else {
                if ($this->is_excluded()) {
                    // compared with the row of the user, so that only the changed fields are written
                    $qp = $this->sql_exclude($sc, $db_rec, $msg);
                } else {
                    // the overwrites of the user compared with the user row as it is in the database
                    $usr_chg = $this->delta($std_rec, $this->clone_reset(true));
                    $usr_db = $this->clone_reset(true);
                    $usr_db->load_user_changes($this->id(), $msg);
                    $qp = $usr_chg->sql_update_user($sc, $usr_db, $msg, $sc_par_lst);
                }
                if ($qp != null) {
                    $db_con->update($qp, 'update user ' . $obj_name, $msg);
                }
                // remove the user overlay row if the update has cleared the last user
                // overwrite, e.g. after a rename back to the standard name; the same
                // janitor call as in the norm branch, and it keeps the row if any real
                // overwrite (e.g. an exclusion) is left
                if ($msg->is_ok()) {
                    $this->del_usr_cfg_if_not_needed($msg);
                }
            }
        } elseif (!$this->no_diff($std_rec, $msg, $usr_par_lst)) {
            $qp = $this->sql_insert_user($sc, $std_rec, $msg, $sc_par_lst);
            if ($db_con->insert($qp, 'add user ' . $obj_name, $msg, new sql_message(), true)) {
                // remember that the user now has sandbox rows, so the pages for this user
                // must be created from the user sandbox and not from the standard page cache
                $this->get_user()->set_uses_sandbox($msg);
            }
        }
    }

    /**
     * make sure that the code ids never differ between the standard row and the user row
     *
     * @param sandbox $std_rec the database row defined as standard because it is used by most users
     */
    private function sync_code_ids(sandbox $std_rec): void
    {
        if (in_array($this::class, def::CODE_ID_CLASSES)) {
            if ($this->get_code_id() != $std_rec->get_code_id()) {
                // a local buffer for the permission check; this only syncs the two rows internally
                $this->set_code_id($std_rec->get_code_id(), new user_message($this->get_user())); // not reported, see above
                log_warning('code id has been changed in ' . $this->dsp_id() . ' with is not expected');
            }
        }
        // make sure that the ui msg code id never differs between the standard row and the user row
        if (in_array($this::class, def::UI_MSG_CODE_ID_CLASSES)) {
            // a local buffer for the permission checks; this only syncs the two rows internally
            $ui_msg = new user_message($this->get_user()); // not reported, see above
            if ($this->get_ui_msg_code_id() != $std_rec->get_ui_msg_code_id()) {
                $this->set_ui_msg_code_id($std_rec->get_ui_msg_code_id(), $ui_msg);
                log_warning('ui message code id has been changed in ' . $this->dsp_id() . ' with is not expected');
            }
            if ($this->get_ui_msg_code_id_vars() != $std_rec->get_ui_msg_code_id_vars()) {
                $this->set_ui_msg_code_id_vars($std_rec->get_ui_msg_code_id_vars(), $ui_msg);
                log_warning('ui variable message code id has been changed in ' . $this->dsp_id() . ' with is not expected');
            }
            if ($this->get_ui_msg_code_id_exception() != $std_rec->get_ui_msg_code_id_exception()) {
                $this->set_ui_msg_code_id_exception($std_rec->get_ui_msg_code_id_exception(), $ui_msg);
                log_warning('ui exception message code id has been changed in ' . $this->dsp_id() . ' with is not expected');
            }
            if ($this->get_ui_msg_value_exception() !== $std_rec->get_ui_msg_value_exception()) {
                $this->set_ui_msg_value_exception($std_rec->get_ui_msg_value_exception(), $ui_msg);
                log_warning('ui exception value has been changed in ' . $this->dsp_id() . ' with is not expected');
            }
        }
    }

    /*
    function fix_user_overwrites_after_rename(
        sandbox $old_rec, user_message $msg
    ): void {
        // find all user overwrites where the user-specific name
        // now collides with the new standard name of this object
        $conflicts = $this->load_usr_cfg_by_name($this->name(), $msg);
        foreach ($conflicts as $usr_cfg) {
            // if the user had renamed something else to what
            // this object is now called, their overwrite is
            // redundant or conflicting — remove it
            if ($usr_cfg->id() !== $this->id()) {
                $usr_cfg->del_usr_cfg_exe($db_con);
                // optionally notify the affected user
            }
        }
    }
    */

    /**
     * save all updated fields on the standard db row with one sql function
     *
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @param sandbox $norm_obj the database record defined as standard because it is used by most users
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @return bool true if everything has been fine
     */
    function update_standard_fields(
        sql_db       $db_con,
        sandbox      $norm_obj,
        user_message $msg
    ): bool
    {
        // get the object name for the log messages
        $lib = new library();
        $obj_name = $lib->class_to_name($this::class);

        // apply the changes directly to the norm db record
        // TODO Prio 3 maybe check of other user have used the object and if yes keep or inform
        $qp = $this->sql_update_standard($db_con->sql_creator(), $norm_obj, $msg);
        // null if no field has changed or e.g. if the do not update a link guard has refused the update
        if ($qp != null) {
            $db_con->update($qp, 'update ' . $obj_name . $this->dsp_id(), $msg);
        }

        return $msg->is_ok();
    }

    /**
     * create the sql function that writes the changed fields of this object to the standard db row including the log
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox $norm_obj the standard db row before the change, whose user is the owner
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @return sql_par|null the sql function and its call or null if no field has changed
     */
    function sql_update_standard(sql_creator $sc, sandbox $norm_obj, user_message $msg): ?sql_par
    {
        $sc_par_lst = new sql_type_list([sql_type::LOG]);
        $fvt_lst = $this->db_fields_changed($norm_obj, $msg, $sc_par_lst);
        $sc_par_lst->add(sql_type::UPDATE);
        $qp = $this->sql_update_switch($sc, $fvt_lst, $this->db_fields_all(), $msg, $sc_par_lst, true);
        return $qp;
    }

    /**
     * the rule for saving a code id of any object: an object without a code id keeps the code id of
     * the database, e.g. a triple of an import file that repeats the triple of its home file, and
     * an existing code id is only replaced by a user that can_overwrite_code_id; that a user may
     * set a code id at all is checked by set_code_id
     *
     * @param string|null $db_code_id the code id in the database
     * @param string|null $code_id the code id of this object
     * @param user_message $msg with the requesting user to report a refused overwrite
     * @return bool true if the code id of this object should be saved
     */
    protected function save_code_id(?string $db_code_id, ?string $code_id, user_message $msg): bool
    {
        $result = false;
        if ($code_id != '' and $code_id !== $db_code_id) {
            if ($db_code_id == '' or $msg->usr?->can_overwrite_code_id()) {
                $result = true;
            } else {
                $msg->add(msg_id::NOT_ALLOWED_TO, [
                    msg_id::VAR_USER_NAME => $msg->usr?->name() ?? '',
                    msg_id::VAR_USER_PROFILE => $msg->usr?->profile_code_id() ?? '',
                    msg_id::VAR_NAME => fields::FLD_CODE_ID,
                    msg_id::VAR_CLASS_NAME => new library()->class_to_name($this::class)
                ]);
            }
        }
        return $result;
    }

    /**
     * dummy function to save all updated word fields, which is always overwritten by the child class
     * @param sql_type_list $sc_par_lst only used for link objects
     * @return array list of all database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        log_err('function db_fields_all missing for class ' . $this::class);
        return [];
    }

    /**
     * detects if this object has been changed compared to the given object,
     * excluding changes on internal fields like last_update
     *
     * @param sandbox|sandbox_named|sandbox_link $db_obj the user database or standard record for compare
     * @return bool true if any of the fields does not match
     */
    function no_diff(
        sandbox|sandbox_named|sandbox_link $db_obj,
        user_message                       $msg,
        sql_type_list                      $sc_par_lst = new sql_type_list()
    ): bool
    {
        // for the check it is not relevant if only the user differs
        $chk_obj = clone $this;
        $chk_obj->set_user($db_obj->get_user());
        // if this object does not yet have a db key ignore this
        if ($chk_obj->id() == 0) {
            $chk_obj->id = $db_obj->id();
        }
        $fvt_lst = $chk_obj->db_fields_changed($db_obj, $msg, $sc_par_lst);
        return $fvt_lst->is_empty_except_internal_fields();
    }

    /**
     * detects if this object has been changed compared to the given object,
     * excluding changes on internal fields like last_update
     *
     * @param sandbox|sandbox_named|sandbox_link $db_obj the user database or standard record for compare
     * @return bool true if any of the fields does not match
     */
    function no_non_id_diff(
        sandbox|sandbox_named|sandbox_link $db_obj,
        user_message                       $msg,
        sql_type_list                      $sc_par_lst = new sql_type_list()
    ): bool
    {
        $fvt_lst = $this->db_fields_changed($db_obj, $msg, $sc_par_lst);
        return $fvt_lst->is_empty_except_id_and_internal_fields();
    }


    /*
     * save id
     */

    /**
     * check if target key value already exists
     * overwritten in the word class for formula link words
     * TODO Prio 2 load the user value not the standard value but also check the standard value
     *
     * @return sandbox object with id zero if no object with the same id is found
     */
    function get_obj_with_same_id_fields(user_message $msg): sandbox
    {
        log_debug('check if target already exists ' . $this->dsp_id());
        $db_chk = $this->clone_reset();
        $db_chk->load_standard($this->id(), $msg); // TODO Prio 2 should not ADDITIONAL the user-specific load be called
        return $db_chk;
    }

    /**
     * @return string text that requests the user to use another name
     * overwritten in the word class for formula link words
     */
    function msg_id_already_used(): string
    {
        $msg = 'ERROR: msg_id_already_used not overwritten by ' . $this::class;
        log_err($msg);
        return $msg;
    }

    /**
     * Check if the id parameters are supposed to be changed
     * and change the id (which can start a longer lasting confirmation process)
     *
     * The possible cases are
     * 1. The new name is not used by the user and not used for the standard -> rename it
     * 2. The new name is not used by the user but     used for the standard -> join with the standard word
     * 3. The new name is     used by the user but not used for the standard -> send a warning to the user and offer to join
     * 4. The new name is     used by the user and     used for the standard -> send a warning to the user and offer to join
     *
     * @param sandbox $db_rec the database record before the saving
     * @param user_message $msg a message for the user what should be changed if something failed
     * @return bool true if everything has been fine
     */
    function delete_old_key_row(
        sandbox      $db_rec,
        user_message $msg
    ): bool
    {
        log_debug($this->dsp_id());
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);


        // check the preserved names
        if ($this->check_save($msg)) {
            $db_chk = $this->get_obj_with_same_id_fields($msg);
            if ($db_chk->id() == 0
                or ($this::class == triple::class and $this->name() != $db_rec->name())) {
                log_debug('target does not yet exist or name should be updated');
                if (!$this->can_change($msg)) {
                    $to_del = clone $db_rec;
                    if ($this->not_used($msg)) {
                        // nobody else uses the old row, so it can be removed completely
                        if (!$to_del->del($msg)) {
                            $msg->add(msg_id::FAILED_TO_DELETE_UNUSED, [
                                msg_id::VAR_CLASS_NAME => $this::class
                            ]);
                        }
                    } else {
                        // the old row is used by other users, so it is kept for them with its
                        // related values and links and only excluded for the requesting user
                        $to_del->exclude();
                        if (!$to_del->save($msg)) {
                            $msg->add(msg_id::FAILED_TO_EXCLUDE_USED, [
                                msg_id::VAR_CLASS_NAME => $this::class
                            ]);
                        }
                    }
                    // ... and in both cases create the row with the changed key for the requesting
                    // user, so the change never loses the object for the user who has requested it
                    if ($msg->is_ok()) {
                        $this->id = 0;
                        $this->set_owner_id($this->get_user()->id);
                        $this->add($msg);
                    }
                }
            } else {
                log_debug('target already exists');
                if ($this->rename_can_switch) {
                    // ... if yes request to delete or exclude the record with the id parameters before the change
                    $to_del = clone $db_rec;
                    if (!$to_del->del($msg)) {
                        $msg->add(msg_id::FAILED_TO_DELETE_UNUSED, [
                            msg_id::VAR_CLASS_NAME => $class_name
                        ]);
                    }
                    if ($msg->is_ok()) {
                        // .. and use it for the update
                        // TODO Prio 2 review the logging: from the user view this is a change not a delete and update
                        $this->id = $db_chk->id();
                        $this->set_owner_id($db_chk->owner_id());
                        // TODO Prio 2 check which links needs to be updated, because this is a kind of combine objects
                        // force the include again
                        $this->include();
                        $db_rec->exclude();
                    }
                } else {
                    $msg->add_message_text($this->msg_id_already_used());
                }
            }
        }

        return $msg->is_ok();
    }

    /**
     * dummy function that is supposed to be overwritten by the child classes for e.g. named or link objects
     *
     * updated the object id fields (e.g. for a word or formula the name, and for a link the linked ids)
     * should only be called if the user is the owner and nobody has used the display component link
     * @param sql_db $db_con the active database connection
     * @param sandbox $db_rec the database record before the saving
     * @param sandbox $std_rec the database record defined as standard because it is used by most users
     * @param user_message $msg the message that should be shown to the user in case something went wrong
     * @return bool true if the id fields have been saved
     */
    function save_id_fields(sql_db $db_con, sandbox $db_rec, sandbox $std_rec, user_message $msg): bool
    {
        $msg->add_warning_with_vars(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'save_id_fields',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return $msg->is_ok();
    }

    /**
     * dummy function that is supposed to be overwritten by the child classes for e.g. named or link objects
     *
     * updated the link object id fields (e.g. for a triple the two phrases and the verb)
     * @param sql_db $db_con the active database connection
     * @param sandbox $db_rec the database record before the saving
     * @param sandbox $std_rec the database record defined as standard because it is used by most users
     * @returns string either the id of the updated or created source or a message to the user with the reason, why it has failed
     */
    function save_id_fields_link(sql_db $db_con, sandbox $db_rec, sandbox $std_rec, user_message $msg): string
    {
        $msg->add_warning_with_vars(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'save_id_fields_link',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return $msg->get_last_message();
    }


    /*
     * similar
     */

    /**
     * dummy function that is supposed to be overwritten by the child classes for e.g. named or link objects
     *
     * check if the unique key (not the db id) of two user sandbox object is the same if the object type is the same, so the simple case
     * @param object $obj_to_check the object used for the comparison
     * @return bool true if the objects represent the same
     */
    function is_same_std(object $obj_to_check): bool
    {
        return parent::is_same_std($obj_to_check);
    }

    /**
     * check if any unique key (not the db id) of two user sandbox object is the same if the object type is the same, so the simple case
     * @param object $obj_to_check the object used for the comparison
     * @return bool true if the objects have the same unique name
     */
    function is_similar_std(object $obj_to_check): bool
    {
        return false;
    }

    /**
     * check that the given object is by the unique keys the same as the actual object
     * handles the special case that for each formula a corresponding word is created (which needs to be checked if this is really needed)
     * so if a formula word "millions" is different from the standard word "millions" because the formula word "millions" is representing a formula which should not be combined
     * in short: if two objects are the same by this definition, they are supposed to be merged
     * @param word|type_object|sandbox $obj_to_check
     * @param user_message $msg to collect the messages for the user
     * @return bool true if the given object is exactly the same as this object
     */
    function is_formula_word(word|type_object|sandbox $obj_to_check, user_message $msg): bool
    {
        global $sys;

        $result = false;

        /*
        if ($this::class == word::class and $obj_to_check::class == formula::class) {
            // special case if word should be created representing the formula it is a kind of same at least the creation of the word should be allowed
            if ($this->name == $obj_to_check->name) {
                $result = true;
            }
        } elseif ($this::class == word::class and $obj_to_check::class == word::class) {

        */
        if ($this::class == word::class) {
            // special case a word should not be combined with a word that is representing a formulas
            if ($this->name() == $obj_to_check->name()) {
                if ($obj_to_check::class == formula::class
                    and $this->type_id == $sys->typ_lst->phr_typ->id(phrase_type_shared::FORMULA_LINK)) {
                    // if one is a formula and the other is a formula link word, the two objects are representing the same formula object (but the calling function should use the formula to update)
                    $result = true;
                } elseif ($obj_to_check::class == word::class
                    and $this->type_id == $sys->typ_lst->phr_typ->id(phrase_type_shared::FORMULA_LINK)
                    and $obj_to_check->type_id == $sys->typ_lst->phr_typ->id(phrase_type_shared::FORMULA_LINK)) {
                    // if two words are a formula link something has gone wrong
                    $lib = new library();
                    $class = $lib->class_to_name($this::class);
                    $msg->add(msg_id::NAME_ALREADY_EXISTS, [
                        msg_id::VAR_CLASS_NAME => $class,
                        msg_id::VAR_NAME => $this->name(),
                        msg_id::VAR_VALUE => $lib->class_to_name($obj_to_check::class)
                    ]);
                }
            }
        }

        return $result;
    }

    /**
     * avoid duplicates
     * if any of the unit keys of the object matches true is returned
     * so if the formulas "millions" is compared with the word "millions" this function returns true
     * just to double-check if the get similar function is working correctly,
     * in short: if two objects are similar by this definition, they should not be both in the database
     * @param combine_named|type_object|sandbox|null $obj_to_check the object used for the comparison
     * @return bool true if the objects should not be in the database at the same time
     */
    function is_similar(combine_named|type_object|sandbox|null $obj_to_check): bool
    {
        $result = false;
        if ($obj_to_check != null) {
            //
            if ($this::class == $obj_to_check::class) {
                $result = $this->is_similar_std($obj_to_check);
            } else {
                // create a synthetic unique index over words, phrase, verbs and formulas
                if (in_array($this::class, def::TERM_CLASSES)
                    and in_array($obj_to_check::class, def::TERM_CLASSES)) {
                    if ($this->name() == $obj_to_check->name()) {
                        $result = true;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * can merge if all unique keys match
     * check that the given object is by all unique keys the same as the actual object
     * @param combine_named|type_object|sandbox $obj_to_check the filled object that might be the same as this object
     * @return bool true if the given object is exactly the same as this object and the two objects can be merged
     */
    function is_same(combine_named|type_object|sandbox $obj_to_check): bool
    {
        global $sys;
        $result = false;
        if ($this::class == $obj_to_check::class) {
            $result = $this->is_same_std($obj_to_check);
        } elseif ($this::class == word::class and $obj_to_check::class == formula::class and $this->type_id == $sys->typ_lst->phr_typ->id(phrase_type_shared::FORMULA_LINK)) {
            $result = $this->is_same_std($obj_to_check);
        } elseif ($this::class == formula::class and $obj_to_check::class == word::class and $obj_to_check->type_id == $sys->typ_lst->phr_typ->id(phrase_type_shared::FORMULA_LINK)) {
            $result = $this->is_same_std($obj_to_check);
        }

        return $result;
    }

    /**
     * dummy function that is supposed to be overwritten by the child classes for e.g. named or link objects
     *
     * check if an object with the unique key already exists
     * returns null if no similar object is found
     * or returns the object with the same unique key that is not the actual object;
     * any warning or error message needs to be created in the calling function
     * e.g. if the user tries to create a formula named "millions"
     *      but a word with the same name already exists, a term with the word "millions" is returned
     *      in this case the calling function should suggest the user to name the formula "scale millions"
     *      to prevent confusion when writing a formula where all words, phrases, verbs and formulas should be unique
     * @returns sandbox|type_object|db_object|null a filled object that has the same name or links the same objects
     *                  or null if nothing similar has been found
     */
    function get_similar(user_message $msg): sandbox|type_object|db_object|null
    {
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'get_similar',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return null;
    }

    private function get_standard(user_message $msg): sandbox|db_object|null
    {
        $std_rec = $this->clone_reset(true);
        $std_rec->set_user($this->get_user()); // must also be set to allow to take the ownership
        if ($msg->is_ok()) {
            if (!$std_rec->load_standard($this->id(), $msg)) {
                $lib = new library();
                $class_name = $lib->class_to_name($this::class);
                $msg->add(msg_id::FAILED_RELOAD_DEFAULT_VALUES, [
                    msg_id::VAR_CLASS_NAME => $class_name
                ]);
            }
        }
        // for a correct user setting detection (function can_change) set the owner even if the object has not been loaded before the save
        if ($msg->is_ok()) {
            log_debug('standard loaded');

            if ($this->owner_id() <= 0) {
                $this->set_owner_id($std_rec->owner_id());
            }
        }

        return $std_rec;
    }


    /*
     * add
     */

    /**
     * TODO Prio 1 rename to db_insert and only call from save to make it protected
     * dummy function that is supposed to be overwritten by the child classes for e.g. named or link objects
     * @param user_message $msg with status OK
     *                              or if something went wrong
     *                              the message that should be shown to the user
     *                              including suggested solutions
     * @return bool true if everything has been fine
     */
    function add(user_message $msg): bool
    {
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'add',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return $msg->is_ok();
    }

    /*
     * save
     *
     * a word rename creates a new word and a word deletion request
     * a word is deleted after all users have confirmed
     * words with an active deletion request are listed at the end
     * a word can have a formula linked
     * values and formulas can be linked to a word, a triple or a word group
     * verbs needs a confirmation for creation (but the name can be reserved)
     * all other parameters beside the word/verb name can be user-specific
     *
     * time words are separated from the word groups to reduce the number of word groups
     * for daily data or shorter a normal date or time field is used
     * a time word can also describe a period
     *
     *
        assume I have five database tables with these fields

        table user with user_id and name
        table word with fields word_id, owner_id, name and type; word_id is the prime index
        table formula with fields formula_id, owner_id, name and type; formula_id is the prime index
        table user_word with fields word_id, user_id, name and type; word_id and user_id are together the prime index
        table user_formula with fields formula_id, user_id, name and type; formula_id and user_id are together the prime index
        the owner_id references to the user_id

        Beside the prime index the restrictions are:
        1. a word cannot have the same name as a formula
        1b. but a word can have the type "formula_link" which means that the word is representing a formula in this exception case the word must have the same name as the linked formula
        2. a user can change the name of a word or formula, which leads to an overwrite record in user_word or user_formula with the user_id of the user and the word_id or formula_id of the object that is overwritten
        3. within the "user sandbox" based on the standard names and the user overwrites from user_word and user_formula the names must be unique
        3b. the only exception within the "user sandbox" is that a user_word with the type "formula_link" must have the same name as the corresponding formula or user_formula

        There should be a function save that decides:

        if the word (or formula) should be added
        if the word (or formula) is updated
        if the user should get a message to select another name
        if a new user overwrite in user_word should be created
        if a user overwrite in user_word should be updated
        if an existing user_overwrite should be "moved" to the user overwrite of the renamed word
        if an existing user_overwrite should be removed

        What could be the code of the save function, if these subfunctions are used:

        has_id - true if this row has been added to the database earlier
        get_standard - get the db row from word or formula even if the user is not the owner
        get_similar - get a db row with teh same name
        is_same - true if the given object is by the unique keys the same as the actual object, so if it can be merged
        is_similar - if the formulas "millions" is compared with the word "millions" this function returns true
        is_formula_word - ture if the given object is the formula link word for this formula or the other way round
        is_key_updated - true if the id parameters are supposed to be changed
        delete_old_key_row - true if the id parameters are supposed to be changed
        add - insert to word or formula
        add_user - insert to user_word or user_formula
        update - update user_word or user_formula
        update_user - update user_word or user_formula

     */

    /**
     * add or update a user sandbox object (word, triple, formula or ...) in the database
     * similar to value_base->save but
     * returns either the id of the updated or created object or a message with the reason why it has failed that can be shown to the user
     *
     * the save used cases are
     *
     * 1. a source is supposed to be saved without id and         a name  and no source                with the same name already exists -> add the source
     * 2. a source is supposed to be saved without id and         a name, but  a source                with the same name already exists -> ask the user to confirm the changes or use another name (at the moment simply update)
     * 3. a word   is supposed to be saved without id and         a name  and no word, verb or formula with the same name already exists -> add the word
     * 4. a word   is supposed to be saved without id and         a name, but  a word                  with the same name already exists -> ask the user to confirm the changes or use another name (at the moment simply update)
     * 5. a word   is supposed to be saved without id and         a name, but  a verb or formula       with the same name already exists -> ask the user to use another name (or rename the formula)
     * 6. a source is supposed to be saved with    id and a changed name -> the source is supposed to be renamed -> check if the new name is already used -> (6a.) if yes,            ask to merge, change the name or cancel the update -> (6b.) if the new name does not exist, ask the user to confirm the changes
     * 7. a word   is supposed to be saved with    id and a changed name -> the word   is supposed to be renamed -> check if the new name is already used -> (7a.) if yes for a word, ask to merge, change the name or cancel the update -> (7b.) if the new name does not exist, ask the user to confirm the changes
     *                                                                                                                                                         -> (7c.) if yes for a verb, ask to        change the name or cancel the update
     * TODO Prio 2 add wizards to handle the update chains
     * TODO Prio 1 check also that a word does not match any generated triple name
     * TODO Prio 1 check also that a word does not match any user name (or find a solution for each user namespace)
     * TODO Prio 2 return a user_message with a suggested solution instead of a string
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
        // saving to database is always time-consuming so a log entry might help to detect duplicate save calls
        log_debug($this->dsp_id());

        global $db_con;

        // save is the single entry point for all user data changes (frontend, api and import)
        // so the permissions of the requesting user are checked here for all write paths
        $this->set_requesting_user($msg);
        if ($this->has_id()) {
            $permitted = $this->can_be_changed_by($msg);
        } else {
            $permitted = $this->can_be_added_by($msg);
        }
        if (!$permitted) {
            return false;
        }

        // by default all changes are logged
        if (is_array($sc_par_lst)) {
            if ($sc_par_lst == []) {
                $sc_par_lst = new sql_type_list([sql_type::LOG]);
            } else {
                $sc_par_lst = new sql_type_list($sc_par_lst);
            }
        }

        // check e.g. if a preserved name is used and if yes add a message and solution to $msg;
        // the refresh of the derived fields depends on this check only, because an unrelated
        // earlier problem of the request says nothing about the fields of this object
        $chk_msg = new user_message($msg->usr); // the verdict of the save checks, merged into $msg right away
        $this->check_save($chk_msg);
        $msg->merge($chk_msg);
        if ($chk_msg->is_ok()) {
            $this->reload_objects($msg);
        }

        // read the database row
        $db_rec = $this->clone_reset(true);
        if ($msg->is_ok()) {
            if ($this->has_id()) {
                $db_rec = $this->load_db($msg);
                // a request object e.g. built from the api json cannot know if the user already
                // has an overlay row, so take over the overlay state from the loaded database row,
                // because the user field save must update or remove the existing overlay row
                // (e.g. on a rename back to the standard name) and never add a second one
                if (!$this->has_usr_cfg() and $db_rec->has_usr_cfg()) {
                    $this->usr_cfg_id = $db_rec->usr_cfg_id;
                }
                $this->refuse_link_change($db_rec, $msg);
            }
        }

        // check possible duplicates
        $sim = null;
        // a local buffer, because the duplicate messages of get_similar are only used to decide
        // how to continue here; the specific duplicate message for the user is added further down
        $sim_msg = new user_message($msg->usr);
        if ($msg->is_ok()) {
            if (!$this->has_id() or $this->is_key_updated($db_rec)) {
                // get similar database row
                // but ignore the duplicate messages for the moment
                // use the specific duplicate message later for the user
                $sim = $this->get_similar($sim_msg);
            }
        }

        if ($msg->is_ok()) {

            $is_formula_link = false;
            if ($sim !== null) {
                if ($this->is_formula_word($sim, $msg)) {
                    $is_formula_link = true;
                }
            }

            // make sure that only an admin user sets the admin protection also on a new object
            if (!$this->has_id()) {
                $this->check_protection_change(null, $msg);
            }

            // create a new object if nothing similar has been found
            if (!$this->has_id() and $sim == null) {
                log_debug('add ' . $this->dsp_id());
                $this->add($msg);

            } elseif (!$this->has_id() and $is_formula_link) {
                // rule 1b: formula_link word is allowed — add it
                log_debug('add formula_link ' . $this->dsp_id());
                $this->add($msg);

            } else {
                // if the similar object is not the same as $this object, suggest renaming $this object
                if ($sim != null) {
                    if ($this->is_formula_word($sim, $msg)) {
                        // add first the detail information how the $sim object matches
                        $msg->merge($sim_msg);
                        // if a word with the same name of a formula already exists suggest a new formula name
                        // never merge a formula word with a formula
                        $msg->merge($sim->id_used_msg($this));
                    } else {
                        log_debug('got similar and suggest renaming or merge');
                        // e.g. if a source already exists update the source
                        if ($this->is_same($sim)) {
                            // reload the similar database row to update it
                            if ($sim->has_id()) {
                                if (!$this->has_id()) {
                                    // if the id is not set not database field should be removed
                                    $this->id = $sim->id();
                                    $this->fill($sim, $msg->usr);
                                }
                                $db_rec = $this->load_db($msg);
                                // TODO Prio 1 activate
                                //$this->merged_info_message($this, $msg);
                            }
                        } elseif ($this->has_id() and $db_rec->has_id() and $sim->has_id()
                            and $this->id() == $db_rec->id() and $this->id() == $sim->id()
                            and $this->name() !== $db_rec->name()) {
                            // name updated
                            if ($this::class == triple::class) {
                                $sim_name = null;
                                // a local buffer like $sim_msg above: the name lookup messages
                                // only steer the branch below and are not shown to the user
                                $sim_name_msg = new user_message($msg->usr);
                                $trm = $this->get_term_by_name($this->name(), $msg);
                                if ($trm != null) {
                                    $sim_name = $trm->obj();
                                    if (!$this->is_similar_named($sim)) {
                                        log_err_msg($this->dsp_id() . ' is supposed to be similar to ' . $sim->dsp_id() . ', but it seems not', $msg);
                                    }
                                } else {
                                    $trp = new triple($this->get_user());
                                    $trp->load_by_name_generated($this->name(), $msg);
                                    if ($trp->id() > 0) {
                                        $trp->reload_objects($msg);
                                        log_debug($this->dsp_id() . ' has the same name is the standard name of the triple "' . $trp->dsp_id() . '"');
                                        $sim_name = $trp;
                                    }
                                }
                                if ($sim_name != null) {
                                    // add first the detail information how the $sim object matches
                                    $msg->merge($sim_name_msg);
                                    // suggest to use a different name if not yet done
                                    if ($msg->is_ok()) {
                                        $msg->merge($sim->id_used_msg($this));
                                    }
                                }
                            } else {
                                log_debug('name updated of ' . $db_rec->name() . ' to ' . $this->name());
                            }
                        } else {
                            // add first the detail information how the $sim object matches
                            $msg->merge($sim_msg);
                            // suggest to use a different name if not yet done
                            if ($msg->is_ok()) {
                                $msg->merge($sim->id_used_msg($this));
                            }
                        }
                    }
                }

                // update the existing object
                if ($msg->is_ok()) {
                    log_debug('update ' . $this->dsp_id());

                    // load the common object
                    $std_rec = $this->get_standard($msg);

                    // also if the database row has been found by the name e.g. of an import
                    $this->refuse_link_change($db_rec, $msg);

                    // check if the id parameters are supposed to be changed
                    if ($msg->is_ok()) {
                        if ($this->is_key_updated($db_rec)) {
                            // a rename request carries only the changed fields (see the '8'-prefixed
                            // edit baseline in docs/llm/state-and-messages.md), so the values that the
                            // request has not specified (e.g. the description) are taken over from the
                            // database row - otherwise a rename that creates a new database row would
                            // lose them (fill never overwrites a value the request has specified);
                            // only a user exclusion is never taken over, because the rename works on
                            // the active object, so a leftover exclusion overlay row must not turn
                            // the requested rename into a silent re-exclusion
                            $excluded_requested = $this->excluded;
                            $msg->merge($this->fill($db_rec, $this->get_user()));
                            $this->excluded = $excluded_requested;
                            // the name of a named object and of a named link object (e.g. a triple)
                            // is a normal sandbox field: a user that cannot change the standard row
                            // renames only for himself via the name in the user overlay row written
                            // by save_user_row below, so the database id and with it the related
                            // values, formulas and links stay; the delete and recreate of the row
                            // (delete_old_key_row) is only needed if the changed fields identify the
                            // database row (see is_id_key_updated), e.g. the from, verb and to of a
                            // triple (a duplicate name is already rejected by the get_similar check above)
                            if ($this->is_id_key_updated($db_rec) or $this->can_change($msg)) {
                                $this->delete_old_key_row($db_rec, $msg);
                            }
                        }
                    }

                    // if a problem has appeared up to here, don't try to save the values
                    // the problem is shown to the user by the calling interactive script
                    if ($msg->is_ok()) {
                        // make sure that only an admin user reduces the protection level
                        $this->check_protection_change($db_rec, $msg);
                        // e.g. rename the formula word together with the formula
                        if ($this->save_related($msg, $db_rec)) {
                            // if the user may change the standard row e.g. because no other user has used it
                            if ($this->can_change($msg)) {
                                $this->save_standard_row($db_con, $db_rec, $std_rec, $msg, $sc_par_lst);
                            } else {
                                $this->save_user_row($db_con, $db_rec, $std_rec, $msg, $sc_par_lst);
                            }
                        }
                    }
                }
            }
            if (!$msg->is_ok()) {
                log_warning($msg->get_last_message(), 'save');
            }
        }

        // the texts in other languages after the object itself, because a new object needs its id first
        if ($msg->is_ok()) {
            $this->save_translations($msg);
        }

        return $msg->is_ok();
    }


    /*
     * translation
     */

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

    /**
     * save the translations of this object e.g. of the import: the owner writes the standard translation,
     * another user an own row only if it differs from the standard, and an empty translation removes the
     * row of the user; a language that the list does not name is kept
     * nothing for an object without texts to translate or without translations in the list
     * and an object without id has not been saved, which its save has already reported
     *
     * @param user_message $msg to report a failed write or a translated name that is already used
     * @return bool true if all translations have been saved
     */
    function save_translations(user_message $msg): bool
    {
        $has_trl = ($this->trl_lst != null and !$this->trl_lst->is_empty());
        if ($has_trl and $this->id() != 0 and $this->is_translatable()) {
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
     * a translated name is unique within its language like the name in the default language:
     * a word, triple or formula within the terms of the language, which are also the verbs of the translation file,
     * any other object within the objects of its class
     * the default name of another object counts too, because a load by name in a language finds it as the fallback,
     * so a German page never shows two objects with the same name (decided 2026-12-09, docs/llm/pending.md wave 4)
     *
     * @param translation $trl the texts in the language
     * @param user_message $msg to report that the name is already used by another object
     * @return bool true if no other object has this name in the language
     */
    private function translated_name_is_free(translation $trl, user_message $msg): bool
    {
        $result = true;
        if (($trl->name ?? '') != '') {
            foreach ($this->translated_name_check_objects() as $chk) {
                // the first object that has the name is reported
                if ($result) {
                    $chk->load_by_name_in_language($trl->name, $trl->lan_id, $msg);
                    if ($this->is_other_object_with_name($chk)) {
                        $this->add_translated_name_used($trl, $chk->dsp_id(), $msg);
                        $result = false;
                    }
                }
            }
            // a verb has no user rows, so its name in a language is the one of the translation file
            if ($result and in_array($this::class, def::TERM_CLASSES)) {
                $vrb = $this->verb_of_translated_name($trl);
                if ($vrb != null) {
                    $this->add_translated_name_used($trl, $vrb->dsp_id(), $msg);
                    $result = false;
                }
            }
        }
        return $result;
    }

    /**
     * public only so that a unit test can check it without database
     * @param sandbox $chk the object that has been loaded by the translated name, without id if none has it
     * @return bool true if the loaded object is another object, so the translated name is already used
     */
    function is_other_object_with_name(sandbox $chk): bool
    {
        $is_this = ($chk::class == $this::class and $chk->id() == $this->id());
        // the word of a formula is the formula itself and any other formula with the name is found as a formula
        $is_frm_wrd = ($chk instanceof word and $chk->is_type(phrase_type_shared::FORMULA_LINK));
        return ($chk->id() != 0 and !$is_this and !$is_frm_wrd);
    }

    /**
     * public only so that a unit test can check the classes without database
     * @return array the empty objects whose class is checked for a translated name: this class and,
     *               for a term, the other classes of the terms with user rows e.g. a formula for a word
     */
    function translated_name_check_objects(): array
    {
        $chk_lst = [$this->clone_reset(true)];
        if (in_array($this::class, def::TERM_CLASSES)) {
            foreach (def::TERM_CLASSES as $class) {
                // the verb names are checked in the translation file by verb_of_translated_name
                if ($class != $this::class and $class != verb::class) {
                    $chk_lst[] = new $class($this->get_user());
                }
            }
        }
        return $chk_lst;
    }

    /**
     * public only so that a unit test can check it with the translation file and without database
     * @param translation $trl the texts in the language
     * @return verb|null the verb whose name in the translation file of the language is the translated name,
     *                   null if no verb has it; a verb without own text in the language is not checked,
     *                   because its English fallback name is not part of the check
     */
    function verb_of_translated_name(translation $trl): ?verb
    {
        global $sys;
        $result = null;
        $vrb_lst = $sys->typ_lst->vrb;
        $mtr_lan = $vrb_lst->translator($trl->lan_id);
        foreach ($vrb_lst->lst() as $vrb) {
            if ($result == null and $vrb->name_translated($mtr_lan) === $trl->name) {
                $result = $vrb;
            }
        }
        return $result;
    }

    /**
     * @param translation $trl the texts in the language
     * @param string $chk_name the object that has the name already e.g. as of dsp_id
     * @param user_message $msg to report that the name is already used
     */
    private function add_translated_name_used(translation $trl, string $chk_name, user_message $msg): void
    {
        global $sys;
        $msg->add(msg_id::TRANSLATION_NAME_USED, [
            msg_id::VAR_NAME => $trl->name,
            msg_id::VAR_LANGUAGE => $sys->typ_lst->lan->code_id($trl->lan_id),
            msg_id::VAR_NAME_CHK => $chk_name
        ]);
    }

    /**
     * move the standard translations to the new owner: a language of the old owner that the new owner has not
     * translated becomes a row of the new owner; if the new owner has an own row of the language, that row is
     * the standard from now on and the row of the old owner stays as a normal user row
     *
     * @param int $old_owner_id the user id of the old owner
     * @param user $new_owner the new owner
     * @param user_message $msg to report a failed write
     * @return bool true if the translations have been moved
     */
    private function move_translations(int $old_owner_id, user $new_owner, user_message $msg): bool
    {
        $db_trl_lst = $this->load_translation_rows($msg);
        foreach ($db_trl_lst[$old_owner_id] ?? [] as $lan_id => $trl) {
            if (!array_key_exists($lan_id, $db_trl_lst[$new_owner->id] ?? [])) {
                $this->move_translation($trl, $old_owner_id, $new_owner, $msg);
            }
        }
        return $msg->is_ok();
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
     * @return sandbox a copy of this object with only the id, the user, the language and the texts set,
     *                 which writes the user row of the language (sandbox::is_translation)
     */
    function translation_object(translation $trl): sandbox
    {
        $obj = $this->clone_reset(true);
        $obj->id = $this->id();
        $obj->lan_id = $trl->lan_id;
        $obj->set_translation($trl);
        return $obj;
    }

    /**
     * set the texts of this object from a translation
     * overwritten by an object with texts e.g. sandbox_named; nothing for an object without texts
     * @param translation $trl the texts of one language
     */
    function set_translation(translation $trl): void
    {
    }

    /**
     * @param array $db_row a row of load_sql_translations
     * @return translation the texts of the row; only the language for an object without texts
     */
    function translation_from_row(array $db_row): translation
    {
        return new translation($db_row[language::FLD_ID]);
    }

    /**
     * @return array the database fields of the texts that can be translated, which a child object sets
     */
    function translation_db_fields(): array
    {
        return [];
    }

    /**
     * @return string the field whose change log entry names a removed translation e.g. the name of a word,
     *                but the description of a translation without name e.g. of a triple with a generated name;
     *                overwritten by a link without name, which logs always its description
     */
    function translation_log_field(): string
    {
        $fld = $this->name_field();
        if ($this->is_translation() and ($this->name() ?? '') == '' and ($this->description ?? '') != '') {
            $fld = fields::FLD_DESCRIPTION;
        }
        return $fld;
    }

    /**
     * @return string|null the text that the change log entry of a removed translation shows
     */
    function translation_log_text(): ?string
    {
        $txt = $this->name();
        if ($this->translation_log_field() == fields::FLD_DESCRIPTION) {
            $txt = $this->description;
        }
        return $txt;
    }

    /**
     * the translations of all users of this object as they are in the database
     * protected, because the export reads them as well
     * @param user_message $msg to report a failed read
     * @return array the translations by the user id and the language id
     */
    protected function load_translation_rows(user_message $msg): array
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
     * protected, because the export of sandbox_named reads the owner as well
     * @param user_message $msg to report a failed read of the standard row
     * @return int the user id of the owner, read from the standard row if this object does not have it yet
     */
    protected function owner_id_loaded(user_message $msg): int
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

    /**
     * the translation of the user of this loaded object in a language as the user sees it: the own row of the user,
     * else the standard row of the owner, else no text; the start of a change of the texts in a language e.g. by the
     * calculator editor on a page in German (update_put::texts_in_language)
     * @param int $lan_id the database id of the language e.g. languages::TRANSLATE_ID
     * @param user_message $msg to report a failed read
     * @return translation a new translation, so that a change by the caller changes no loaded translation
     */
    function seen_translation(int $lan_id, user_message $msg): translation
    {
        $seen_lst = new translation_list();
        $seen_lst->add_seen_by_user($this->load_translation_rows($msg), $this->get_user()->id, $this->owner_id_loaded($msg));
        $seen = $seen_lst->get($lan_id);
        $result = new translation($lan_id);
        if ($seen != null) {
            $result->name = $seen->name;
            $result->plural = $seen->plural;
            $result->description = $seen->description;
        }
        return $result;
    }

    /**
     * store the related objects to the database
     * or fill missing data based on the database entry
     * e.g. for triples that have only the to and from name get the db id
     * a single import calls it via save, and the list import has its own e.g. triple_list::fill_by_name
     * and formula_list::save_formulas_words
     * TODO Prio 2 if a list import needs the related saves of each changed object,
     *      call save_related from sandbox_list_named::update and also after the add of a new object
     *
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param sandbox|null $db_rec the object as it is in the database before the change e.g. to see the old name
     * @return bool true if everything has been successful
     */
    function save_related(user_message $msg, ?sandbox $db_rec = null): bool
    {
        return true;
    }


    /*
     * save parts
     */

    /**
     * the do not update a link guard of the save: refuse another from, predicate or to for an existing link,
     * because the link is what the object is (docs/llm/architecture.md), so the client removes the old link
     * and adds the one with the other link instead
     *
     * @param sandbox $db_rec the database row of the link as the requesting user sees it
     * @param user_message $msg to tell the user why nothing is saved and what to do instead
     * @return void
     */
    private function refuse_link_change(sandbox $db_rec, user_message $msg): void
    {
        if ($this->is_link_obj() and $db_rec->has_id() and $this->is_link_changed($db_rec)) {
            $this->add_link_change_refused($msg);
        }
    }

    /**
     * read the database values to be able to check if something has been changed;
     * done first, because it needs to be done for user and general object values
     * @param user_message $msg
     * @return sandbox
     */
    protected function load_db(user_message $msg): sandbox
    {
        // prepare
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);

        // read the database values to be able to check if something has been changed;
        // done first, because it needs to be done for user and general object values
        $db_rec = clone $this;
        $db_rec->reset();
        $db_rec->set_user($this->get_user());
        if ($db_rec->load_by_id($this->id(), $msg) != $this->id()) {
            $msg->add(msg_id::FAILED_RELOAD_CLASS, [
                msg_id::VAR_CLASS_NAME => $class_name
            ]);
        } else {
            log_debug('reloaded from db');
            if ($this->is_link_obj()) {
                if (!$db_rec->reload_objects($msg)) {
                    $msg->add(msg_id::FAILED_RELOAD_CLASS, [
                        msg_id::VAR_CLASS_NAME => $class_name
                    ]);
                }
            }
            // relevant is if there is a user config in the database
            // so use this information to prevent
            // the need to forward the db_rec to all functions
            if ($db_rec->has_usr_cfg() and !$this->has_usr_cfg()) {
                $this->usr_cfg_id = $db_rec->usr_cfg_id;
            }
        }
        return $db_rec;
    }

    /*
     * delete
     */

    /**
     *
     * delete the complete object (the calling function del must have checked that no one uses this object)
     * @returns string the message that should be shown to the user if something went wrong or an empty string if everything is fine
     */
    private function del_exe(user_message $msg): bool
    {
        log_debug($this->dsp_id());

        global $db_con;

        // if this object has related objects delete the related object before deleting this;
        // an unrelated earlier problem of the request says nothing about the links of this object
        $lnk_msg = new user_message($msg->usr); // the verdict of the link deletes, merged into $msg right away
        $this->del_links($lnk_msg);
        $msg->merge($lnk_msg);

        // a value or a triple that is left names this object in its key, so deleting the object
        // anyway would leave a row pointing to an object that does not exist any more
        if ($lnk_msg->is_ok()) {
            // actually delete to object
            $sc = $db_con->sql_creator();
            // TODO Prio 2 include deleting of user excludes in the sql function
            $qp = $this->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG]));
            $db_con->delete($qp, 'del and log ' . $this->dsp_id(), $msg);
        } else {
            $msg->add(msg_id::FAILED_TO_DELETE_UNUSED, [
                msg_id::VAR_CLASS_NAME => $this::class
            ]);
        }

        return $msg->is_ok();
    }

    /**
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return bool true if the user row of this object itself already excludes the object, so the
     *              object is already deleted for the user and an exclude has nothing to write; read from
     *              the user row, because the excluded of a loaded object falls back to the standard row
     */
    private function usr_row_excluded(user_message $msg): bool
    {
        global $db_con;
        $db_con->usr_id = $this->get_user()->id;
        $usr_row = $db_con->get1($this->load_sql_user_changes($db_con->sql_creator()), $msg);
        return ($usr_row[fields::FLD_EXCLUDED] ?? null) == 1;
    }

    /**
     * exclude the object only for the user, so that the standard row and the other users keep it
     *
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return bool true if the exclusion has been written including its change log entry
     */
    private function exclude_exe(user_message $msg): bool
    {
        global $db_con;

        // reloaded, because an owner change before may have removed the user row
        $db_rec = $this->clone_reset(true);
        $db_rec->load_by_id($this->id(), $msg);
        // already excluded as the user sees it, so there is no change to write
        if ($db_rec->is_excluded() or ($db_rec->has_usr_cfg() and $this->usr_row_excluded($msg))) {
            return $msg->is_ok();
        }
        $this->exclude();
        $qp = $this->sql_exclude($db_con->sql_creator(), $db_rec, $msg);
        if ($qp == null) {
            log_err_msg('the exclude of ' . $this->dsp_id() . ' could not be created', $msg);
        } elseif ($db_rec->has_usr_cfg()) {
            $db_con->update($qp, 'exclude ' . $this->dsp_id(), $msg);
        } elseif ($db_con->insert($qp, 'exclude ' . $this->dsp_id(), $msg, new sql_message(), true)) {
            // the pages for this user must be created from the user sandbox and not from the standard page cache
            $this->get_user()->set_uses_sandbox($msg);
        }
        return $msg->is_ok();
    }

    /**
     * exclude or delete an object
     * TODO Prio 2 if the owner deletes it, change the owner to the new median user
     * TODO Prio 2 check if all have deleted the object
     *      does not remove the user excluding if no one else is using it
     *
     * @param user_message $msg with status OK
     *                              or if something went wrong
     *                              the message that should be shown to the user
     *                              including suggested solutions
     * @return bool true if everything has been fine
     *
     */
    function del(user_message $msg): bool
    {
        log_debug($this->dsp_id());
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);

        global $db_con;
        $msg_txt = '';

        // del is the single entry point for all user data deletions (frontend, api and import)
        // so the permissions of the requesting user are checked here for all delete paths
        $this->set_requesting_user($msg);
        if (!$this->can_be_deleted_by($msg)) {
            return false;
        }

        // refresh the object with the database to include all updates utils now (TODO Prio 2 start of lock for commit here)
        // TODO Prio 1 it seems that the owner is not updated
        $reloaded = false;
        $reloaded_id = $this->load_by_id($this->id(), $msg);
        if ($reloaded_id != 0) {
            $reloaded = true;
        }

        if (!$reloaded) {
            log_warning('Reload of for deletion has lead to unexpected', $class_name . '->del', 'Reload of ' . $class_name . ' ' . $this->dsp_id() . ' for deletion or exclude has unexpectedly lead to ' . $msg_txt . '.', (new Exception)->getTraceAsString(), $this->get_user());
        } else {
            log_debug('reloaded ' . $this->dsp_id());
            // check if the object is still valid
            if ($this->id <= 0) {
                log_warning('Delete failed', $class_name . '->del', 'Delete failed, because it seems that the ' . $class_name . ' ' . $this->dsp_id() . ' has been deleted in the meantime.', (new Exception)->getTraceAsString(), $this->get_user());
            } else {
                // reload the objects if needed
                if ($this->is_link_obj()) {
                    if (!$this->reload_objects($msg)) {
                        $msg_txt .= 'Reloading of linked objects ' . $class_name . ' ' . $this->dsp_id() . ' failed.';
                    }
                }
                // check if the object simply can be deleted because it has never been used
                if (!$this->used_by_someone_else($msg)) {
                    $this->del_exe($msg);
                } else {
                    // if the owner deletes the object, find a new owner or delete the object completely
                    if ($this->owner_id() == $this->get_user()->id) {
                        log_debug('owner has requested the deletion');
                        // get median user
                        $new_owner_id = $this->median_user($msg);
                        if ($new_owner_id == 0) {
                            log_err('Delete failed', $class_name . '->del', 'Delete failed, because no median user found for ' . $class_name . ' ' . $this->dsp_id() . ' but change is nevertheless not allowed.', (new Exception)->getTraceAsString(), $this->get_user());
                        } else {
                            log_debug('set owner for ' . $this->dsp_id() . ' to user id "' . $new_owner_id . '"');

                            // TODO Prio 2 change the original object, so that it uses the configuration of the new owner

                            // set owner
                            if (!$this->set_owner($new_owner_id, $msg)) {
                                $msg_txt .= 'Setting of owner while deleting ' . $class_name . ' failed';
                                // reported with $msg_txt at the end of del
                                log_err_reported($msg_txt, $class_name . '->del');

                            }

                            // delete all user records of the new owner
                            // with the change log entry of the removed user row (del_usr_cfg_exe)
                            if ($msg_txt == '') {
                                if (!$this->del_usr_cfg_exe($db_con, $msg)) {
                                    $msg_txt .= 'Deleting of ' . $class_name . ' failed';
                                }
                            }

                        }
                    }
                    // check again after the owner change if the object simply can be deleted, because it has never been used
                    // TODO Prio 2 check if "if ($this->can_change() AND $this->not_used()) {" would be correct
                    if (!$this->used_by_someone_else($msg)) {
                        log_debug('can delete ' . $this->dsp_id() . ' after owner change');
                        $this->del_exe($msg);
                    } else {
                        log_debug('exclude ' . $this->dsp_id());
                        $name = $this->name();
                        if ($this->exclude_exe($msg)) {
                            // ok = true, because the exclusion is the normal answer to the delete of a used object
                            $msg->add(msg_id::DELETE_EXCLUDED_IN_USE, [
                                msg_id::VAR_CLASS_NAME => library::class_to_name_translated($this::class),
                                msg_id::VAR_NAME => $name
                            ], true);
                        }
                    }
                }
            }
            // TODO Prio 2 end of db commit and unlock the records
            log_debug('done');
        }

        $msg->add_message_text($msg_txt);
        return $msg->is_ok();
    }

    /**
     * add a message for the user that the new object has been merged with a standard object with the same name or unique key
     *
     * @param sandbox $obj_to_add the object that the user wants to add to the database
     * @param user_message $msg to collect the messages and suggested solutions for the user
     * @return bool true if the merge is fine
     */
    function merged_info_message(sandbox $obj_to_add, user_message $msg): bool
    {
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'merged_info_message',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return false;
    }

    /**
     * create the user message that a similar object already exists
     * and suggest a potential solution to the user.
     * is expected to be overwritten for name and link objects for more specific messages
     * @param sandbox $obj_to_add the obejct that the user wants to add to the database
     * @return user_message e.g. with the suggestion to use another name
     */
    function id_used_msg(sandbox $obj_to_add): user_message
    {
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);
        $obj_to_add_name = $lib->class_to_name($obj_to_add::class);
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        $msg->add(msg_id::NAME_ALREADY_EXISTS, [
            msg_id::VAR_CLASS_NAME => $class_name,
            msg_id::VAR_NAME => $obj_to_add->name(),
            msg_id::VAR_VALUE => $obj_to_add_name
        ]);
        return $msg;
    }

    /**
     * needs to be overwritten by the child class if needed
     *
     * @param user_message $msg the message for the user why deleting the object links has failed and a suggested solution
     * @return bool true if the object links have been deleted
     */
    function del_links(user_message $msg): bool
    {
        // use the $usr_msg var instead of the log_err function directly to interrupt subsequently workflow
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'del_links',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return false;
    }


    /*
     * type field
     *
     * functions that are not used in this object, but in many child objects
     * and that is predefined in the main parent object to avoid code redundancy
     *
     * could and should be moved to a user_sandbox_type_extension object
     * as soon as php allows something like 'extends _sandbox_named and user_sandbox_type_extension'
     */

    /**
     * dummy function that should be overwritten by the child object
     * @return string the name of the object type
     */
    function type_name(): string
    {
        return log_missing_overwrite_warning('type_name', $this::class);
    }


    /*
     * sql write
     */

    /**
     * update the sandbox object in the database
     *
     * @param string $msg the message shown to the user in case of a problem to identify the update
     * @param user_message $usr_msg the message and potential solution shown to the user in case of a problem
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return bool true if the database has been updated
     */
    function insert(
        string        $msg,
        user_message  $usr_msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): bool
    {
        global $db_con;

        // set the actual class before accessing the database to ...
        log_debug($msg);
        $db_con->set_class($this::class, $sc_par_lst->is_usr_tbl());
        $sc = $db_con->sql_creator();
        $qp = $this->sql_insert($sc, $usr_msg, $sc_par_lst);
        $db_con->insert($qp, $msg, $usr_msg);
        return $usr_msg->is_ok();
    }

    /**
     * update the sandbox object in the database
     *
     * @param string $msg_txt the message shown to the user in case of a problem to identify the update
     * @param user_message $msg the message and potential solution shown to the user in case of a problem
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return bool true if the database has been updated
     */
    function update(
        string        $msg_txt,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): bool
    {
        global $db_con;

        // set the actual class before accessing the database to ...
        log_debug($msg_txt);
        $sc = $db_con->sql_creator();
        $db_con->set_class($this::class, $sc_par_lst->is_usr_tbl());
        // TODO Prio 2 check if needed
        $db_con->usr_id = $this->get_user_id();
        // reload the database row to prevent failures due to caching
        $db_row = clone $this;
        $db_row->load_by_id($this->id(), $msg);
        $qp = $this->sql_update($sc, $db_row, $msg, $sc_par_lst);
        if ($qp != null) {
            $db_con->update($qp, $msg_txt, $msg);
        }
        return $msg->is_ok();
    }

    /**
     * the common part of a write statement and its language: a translation has an own statement name
     * and writes only the user row of its language (sql_creator::and_language) with the language in the change log
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param string $ext the name extension e.g. of the changed fields
     * @return sql_par with the name of the statement set
     */
    protected function sql_common(
        sql_creator   $sc,
        sql_type_list $sc_par_lst = new sql_type_list(),
        string        $ext = ''): sql_par
    {
        if ($this->is_translation()) {
            $ext .= sql_creator::SEP . sql_creator::LAN;
        }
        $qp = parent::sql_common($sc, $sc_par_lst, $ext);
        $sc->set_language($this->lan_id);
        return $qp;
    }

    /**
     * create the sql statement to insert a sandbox object in the database
     * always all fields are included in the query to be able to remove overwrites with a null value
     * overwritten by link objects
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // clone the sql parameter list to avoid changing the given list
        $sc_par_lst_used = clone $sc_par_lst;
        // set the sql query type
        $sc_par_lst_used->add(sql_type::INSERT);
        // fields and values that the word has additional to the standard named user sandbox object
        $sbx_empty = $this->clone_reset();
        // for a new sandbox object the owner should be set, so remove the user id to force writing the user
        $sbx_empty->set_user($this->get_user()->clone_reset());
        // get the list of the changed fields
        $fvt_lst = $this->db_fields_changed($sbx_empty, $msg, $sc_par_lst_used);
        // get the list of all fields that can be changed by the user
        $all_fields = $this->db_fields_all();
        // create either the prepared sql query or a SQL function that includes the logging of the changes
        return $this::sql_insert_switch($sc, $fvt_lst, $all_fields, $msg, $sc_par_lst_used);
    }

    /**
     * create the sql statement to update a sandbox object in the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox|db_object_seq_id $db_row the sandbox object with the database values before the update
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par|null the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_update(
        sql_creator              $sc,
        sandbox|db_object_seq_id $db_row,
        user_message             $msg,
        sql_type_list            $sc_par_lst = new sql_type_list()
    ): sql_par|null
    {
        if ($this->can_update($msg)) {
            // clone the parameter list to avoid changing the given list
            $sc_par_lst_used = clone $sc_par_lst;
            // set the sql query type
            $sc_par_lst_used->add(sql_type::UPDATE);
            // get the field names, values and parameter types that have been changed
            // and that needs to be updated in the database
            // the db_* child function call the corresponding parent function
            // including the sql parameters for logging
            $fld_lst = $this->db_fields_changed($db_row, $msg, $sc_par_lst_used);
            // get the list of all fields that can be changed by the user
            $all_fields = $this->db_fields_all();
            // create either the prepared sql query or a sql function that includes the logging of the changes
            // unlike the db_* function the sql_update_* parent function is called directly
            return $this::sql_update_switch($sc, $fld_lst, $all_fields, $msg, $sc_par_lst_used);
        } else {
            return null;
        }
    }

    /**
     * create the sql statement to delete or exclude a named sandbox object e.g. word to the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL update statement, the name of the SQL statement, and the parameter list
     */
    function sql_delete(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // clone the sql parameter list to avoid changing the given list
        $sc_par_lst_used = clone $sc_par_lst;
        // the standard row of an object with translations is deleted only with log, because only the logged delete
        // removes the translation rows of every user, each with its change log entry, which the foreign key
        // to the standard row requires (docs/llm/log/2026-12-09_language_L4a.md)
        if (!$sc_par_lst_used->is_usr_tbl() and !$sc_par_lst_used->exclude_sql() and $this->is_translatable()) {
            $sc_par_lst_used->add(sql_type::LOG);
        }
        // set the sql query type
        $sc_par_lst_used->add(sql_type::DELETE);
        // set the query name
        $qp = $this->sql_common($sc, $sc_par_lst_used);
        // the removal of a translation without name is logged with the description, which is another function
        if ($sc_par_lst_used->incl_log() and $this->is_named_obj()
            and $this->translation_log_field() != $this->name_field()) {
            $qp->name .= sql::NAME_SEP . $this->translation_log_field();
        }
        $sc->set_name($qp->name);
        $fvt_lst = $this->db_fields_removed($msg, $sc_par_lst_used);
        // delete the user overwrite,
        // but if the excluded user overwrites should be deleted, the overwrites for all users should be deleted
        if ($sc_par_lst_used->incl_log()) {
            // log functions must always use named parameters
            $sc_par_lst_used->add(sql_type::NAMED_PAR);
            $qp = $this->sql_delete_and_log($sc, $qp, $fvt_lst, $msg, $sc_par_lst_used);
        } else {
            $par_lst = [$this->id()];
            if ($sc_par_lst_used->is_usr_tbl() and !$sc_par_lst_used->exclude_sql()) {
                $qp->sql = $sc->create_sql_delete(
                    [$this->id_field(), user_db::FLD_ID], [$this->id(), $this->get_user_id()], $sc_par_lst_used);
                $par_lst[] = $this->get_user_id();
                // the language of a translation is the last parameter (sql_creator::and_language)
                if ($this->is_translation()) {
                    $par_lst[] = $this->lan_id;
                }
            } else {
                $qp->sql = $sc->create_sql_delete($this->id_field(), $this->id(), $sc_par_lst_used);
            }
            $qp->par = $par_lst;
        }

        return $qp;
    }

    /**
     * the fields of this object as removed, so with the values of this object as the old values,
     * e.g. for the change log entry of a delete or of an exclusion of a link
     *
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation including the delete type
     * @return sql_par_field_list the fields of this object with the values as old values
     */
    private function db_fields_removed(user_message $msg, sql_type_list $sc_par_lst): sql_par_field_list
    {
        // fields and values that the word has additional to the standard named user sandbox object
        $sbx_empty = $this->clone_reset();
        // for a new sandbox object the owner should be set, so remove the user id to force writing the user
        $sbx_empty->set_user($this->get_user()->clone_reset());
        // to get the list of the changed fields,
        // the list of all fields is not needed because only the id fields are written to the log in case of a delete
        $fvt_lst = $sbx_empty->db_fields_changed($this, $msg, $sc_par_lst);
        return $fvt_lst;
    }

    /**
     * create the sql function that excludes this object only for the user and logs the change,
     * as an update of the user row if the user has one and else as an insert of the user row
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox $db_rec the object as the user sees it in the database before the exclusion
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @return sql_par|null the SQL function and its call, or null if the update has been refused
     */
    function sql_exclude(sql_creator $sc, sandbox $db_rec, user_message $msg): sql_par|null
    {
        $sc_par_lst = new sql_type_list([sql_type::LOG, sql_type::USER]);
        if ($db_rec->has_usr_cfg()) {
            $sc_par_lst->add(sql_type::UPDATE);
            $sc_par_lst->add(sql_type::EXCLUDE);
        } else {
            $sc_par_lst->add(sql_type::INSERT);
            $sc_par_lst->add(sql_type::NO_ID_RETURN);
            // the new user row has no old excluded value, also if the standard row has e.g. excluded 0,
            // so the function has the same parameters as the prepared one of the same name
            $db_rec = clone $db_rec;
            $db_rec->excluded = null;
        }
        // compared with the row of the user, so that only the excluded field is written
        $fvt_lst = $this->db_fields_changed($db_rec, $msg, $sc_par_lst);
        $all_fields = $this->db_fields_all();
        if ($db_rec->has_usr_cfg()) {
            $qp = $this->sql_update_switch($sc, $fvt_lst, $all_fields, $msg, $sc_par_lst);
        } else {
            $qp = $this->sql_insert_switch($sc, $fvt_lst, $all_fields, $msg, $sc_par_lst);
        }
        return $qp;
    }

    /**
     * create the sql statement to update the user row with the delta of this user overwrites to the user row
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox $usr_db the user row as it is in the database
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation e.g. with log
     * @return sql_par|null the sql statement or null if no field of the user row has changed
     */
    function sql_update_user(
        sql_creator   $sc,
        sandbox       $usr_db,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list([sql_type::LOG])
    ): sql_par|null
    {
        $par_lst = clone $sc_par_lst;
        $par_lst->add(sql_type::USER);
        $par_lst->add(sql_type::UPDATE);
        $fvt_lst = $this->db_fields_changed($usr_db, $msg, $par_lst);
        return $usr_db->sql_update_switch($sc, $fvt_lst, $this->db_fields_all(), $msg, $par_lst);
    }

    /**
     * create the sql statement to insert the user row with the fields that differ from the standard row
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox $norm the standard row
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation e.g. with log
     * @return sql_par the sql statement to insert the user row
     */
    function sql_insert_user(
        sql_creator   $sc,
        sandbox       $norm,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list([sql_type::LOG])
    ): sql_par
    {
        $par_lst = clone $sc_par_lst;
        $par_lst->add(sql_type::USER);
        $par_lst->add(sql_type::INSERT);
        $par_lst->add(sql_type::NO_ID_RETURN);
        $fvt_lst = $this->db_fields_changed($norm, $msg, $par_lst);
        return $this->sql_insert_switch($sc, $fvt_lst, $this->db_fields_all(), $msg, $par_lst);
    }

    /**
     * @param sql_creator $sc the sql creator object with the db type set
     * @param sql_par $qp the query parameter with the name already set
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types for the log entry what has been deleted
     * @param sql_type_list $sc_par_lst
     * @param user_message $msg to report a change log entry that cannot be written
     * @return sql_par
     */
    private function sql_delete_and_log(
        sql_creator        $sc,
        sql_par            $qp,
        sql_par_field_list $fvt_lst,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        global $sys;
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        // set some var names to shorten the code lines
        $ext = sql::NAME_SEP . sql_creator::FILE_DELETE;
        $id_fld = $sc->id_field_name();
        $id_val = '_' . $id_fld;
        // the removal of a translation is the removal of its text in the language, also for a link, whose link
        // stays, so it is logged like the name of a named object, for a link without name with its description
        $txt_log = ($this->is_named_obj() or $this->is_translation());
        $name_fld = $this->translation_log_field();

        // list of parameters actually used in order of the function usage
        $fvt_lst_out = new sql_par_field_list();

        // init the function body
        $sql = $sc->sql_func_start('', $sc_par_lst);

        // don't use the log parameter for the sub queries
        $sc_par_lst_sub = clone $sc_par_lst;
        $sc_par_lst_sub->add(sql_type::LIST);
        $sc_par_lst_sub->add(sql_type::NAMED_PAR);
        $sc_par_lst_sub->add(sql_type::DELETE_PART);
        $sc_par_lst_log = $sc_par_lst_sub->remove(sql_type::LOG);
        $sc_par_lst_log->add(sql_type::SELECT_FOR_INSERT);

        // create the queries for the log entries
        $func_body_change = '';

        // add the user_id if needed
        $fvt_lst_out->add_field(
            user_db::FLD_ID,
            $this->get_user_id(),
            sql_par_type::INT);

        // add the change_action_id if needed
        $fvt_lst_out->add_field(
            change_action::FLD_ID,
            $sys->typ_lst->cng_act->id(change_actions::DELETE),
            sql_par_type::INT_SMALL);

        if ($txt_log) {
            // add the field_id of the field actually changed if needed
            $fvt_lst_out->add_field(
                sql::FLD_LOG_FIELD_PREFIX . $name_fld,
                $sys->typ_lst->cng_fld->id($table_id . $name_fld),
                sql_par_type::INT_SMALL);

            // add the db field value of the field actually changed if needed
            $fvt_lst_out->add_field(
                $name_fld,
                $this->translation_log_text(),
                sql_par_type::TEXT);
        } elseif ($this->is_link_obj()) {
            // add the table_id of the deleted link
            $fvt_lst_out->add_field(
                change_table::FLD_ID,
                $table_id,
                sql_par_type::INT_SMALL);
        }

        // the language of a translation selects the user row to delete and is part of the change log entry
        if ($this->is_translation()) {
            $fvt_lst_out->add_field(language::FLD_ID, $this->lan_id, sql_par_type::INT_SMALL);
        }

        // create the insert log statement
        $sc_log = clone $sc;
        if ($txt_log) {
            $log = new change($this->get_user());
            $log->language_id = $sc->log_language();
            $log->set_class($this::class, $msg);
            $log->set_field($name_fld, $msg);
            $log->old_value = $this->translation_log_text();
            $log->new_value = null;
            $qp_log = $log->sql_insert_log(
                $sc_log, $msg, $sc_par_lst_log, $ext . '_' . $name_fld, '', $name_fld, $id_val);
        } elseif ($this->is_link_obj()) {
            $qp_log = $sc->sql_func_log_link($this, $this, $this->get_user(), $fvt_lst_out, $sc_par_lst_log, $msg);
            $fvt_lst_out->add_list($qp_log->par_fld_lst);
            // TODO Prio 2 use these functions more often
            $fvt_lst_out->add_list($this->sql_key_fields_text_old($fvt_lst));
            $fvt_lst_out->add_list($this->sql_key_fields_id_old($fvt_lst));
        } else {
            $qp_log = new sql_par($this::class, $sc_par_lst);
            log_err('Only named and link objects are supported in sandbox::sql_delete_and_log');
        }

        // TODO Prio 2 get the fields used in the change log sql from the sql
        $func_body_change .= ' ' . $qp_log->sql . ';';

        // add the row id of the standard table for user overwrites
        $fvt_lst_out->add_field(
            $this->id_field(),
            $this->id(),
            sql_par_type::INT);

        $sql .= ' ' . $func_body_change;

        // delete the excluded user settings if the standard is deleted
        if (!$sc_par_lst->is_usr_tbl()) {
            $sc_user = clone $sc;
            $sc_par_lst_usr = clone $sc_par_lst;
            $sc_par_lst_usr->add(sql_type::DELETE);
            $sc_par_lst_usr->add(sql_type::USER_TBL);
            $sc_par_lst_usr->add(sql_type::EXCLUDE);
            $sc_par_lst_usr->add(sql_type::NAMED_PAR);
            $qp_del_usr = $this->sql_common($sc_user, $sc_par_lst_usr);
            $qp_del_usr->sql = $sc_user->create_sql_delete(
                $id_fld, $id_val, $sc_par_lst_usr);
            // add the deleting of the user overwrites to the function body
            $sql .= ' ' . $qp_del_usr->sql . ' ';
            // the translations of every user keep the foreign key to the standard row, so they go with it, each logged
            // with the name or for a link without name with the description (docs/llm/log/2026-12-08_language_L3b.md);
            // only for an object with texts to translate, because e.g. a component link has no language in its key
            if ($this->is_translatable()) {
                $fld_id_fld = sql::FLD_LOG_FIELD_PREFIX . $name_fld . sql::NAME_EXT_USER;
                $usr_table_id = $sc->table_id($this::class, new sql_type_list([sql_type::USER]));
                $fvt_lst_out->add_field(
                    $fld_id_fld,
                    $sys->typ_lst->cng_fld->id($usr_table_id . $name_fld),
                    sql_par_type::INT_SMALL);
                $sql .= ' ' . $sc_user->sql_delete_translations($name_fld, $fld_id_fld) . ' ';
            }
        }

        // create the actual delete or exclude statement
        $sc_delete = clone $sc;
        $sc_par_lst_del = clone $sc_par_lst;
        $sc_par_lst_del->add(sql_type::DELETE);
        $sc_par_lst_del->add(sql_type::NAMED_PAR);
        $qp_delete = $this->sql_common($sc_delete, $sc_par_lst_log);
        $qp_delete->sql = $sc_delete->create_sql_delete(
            $id_fld, $id_val, $sc_par_lst_sub);
        // add the delete statement to the function body
        $sql .= ' ' . $qp_delete->sql . ' ';

        $sql .= $sc->sql_func_end();

        // create the query parameters for the call
        $sc_par_lst_func = clone $sc_par_lst;
        $sc_par_lst_func->add(sql_type::FUNCTION);
        $sc_par_lst_func->add(sql_type::DELETE);
        $sc_par_lst_func->add(sql_type::NO_ID_RETURN);
        if ($sc_par_lst->exclude_sql()) {
            $sc_par_lst_func->add(sql_type::EXCLUDE);
        }
        $qp_func = $this->sql_common($sc_delete, $sc_par_lst_func);
        $qp_func->sql = $sc->create_sql_delete(
            $id_fld, $id_val, $sc_par_lst_func, $fvt_lst_out);
        $qp_func->par = $fvt_lst_out->values();

        // merge all together and create the function
        $qp->sql = $qp_func->sql . ' ' . $sql . ';';
        $qp->par = $fvt_lst_out->values();

        // create the function call with the name of the function, which can have the field of the log as suffix
        // e.g. for the removal of a translation without name (sql_delete)
        $qp->call_sql = ' ' . sql::SELECT . ' ' . $qp->name . ' (';

        $call_val_str = $fvt_lst_out->par_sql($sc);

        $qp->call_sql .= $call_val_str . ');';

        return $qp;
    }

    /**
     * @return bool true if for this database and class a prepared script for db write should be used
     */
    function sql_write_prepared(): bool
    {
        return in_array($this::class, sql_db::DB_WRITE_PREPARED);
    }


    /*
     * sql write fields
     */

    /**
     * repeat the all_db_fields function in the parent object to prevent polymorph warning
     * @return array list of all database field names that have been updated
     */
    function db_fields_all_sandbox(): array
    {
        return [
            fields::FLD_EXCLUDED,
            fields::FLD_SHARE,
            fields::FLD_PROTECT
        ];
    }

    /**
     * get a list of database field names, values and types that have been changed compared to a given object
     * to add to the list with the list of the child object e.g. word
     * the last_update field is excluded here because this is an internal only field
     *
     * @param sandbox $sbx the same sandbox as this to compare which fields have been changed
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list with the field names of the object and any child object
     */
    function db_changed_sandbox_list(sandbox $sbx, sql_type_list $sc_par_lst): sql_par_field_list
    {
        global $sys;

        $lst = new sql_par_field_list();
        $sc = new sql_creator();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        if ($sbx->excluded <> $this->excluded) {
            if ($sc_par_lst->incl_log()) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_EXCLUDED,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_EXCLUDED),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_EXCLUDED,
                $this->excluded,
                sql_db::FLD_EXCLUDED_SQL_TYP,
                $sbx->excluded
            );
        }
        // an unset share or protection of e.g. an import does not remove the database setting
        // to remove a share or protection setting the type e.g. no_protection must be given
        if ($this->share_id != null and $sbx->share_id <> $this->share_id) {
            if ($sc_par_lst->incl_log()) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_SHARE,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_SHARE),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_SHARE,
                $this->share_id,
                self::FLD_SHARE_SQL_TYP,
                $sbx->share_id
            );
        }
        if ($this->protection_id != null and $sbx->protection_id <> $this->protection_id) {
            if ($sc_par_lst->incl_log()) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_PROTECT,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_PROTECT),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_PROTECT,
                $this->protection_id,
                self::FLD_PROTECT_SQL_TYP,
                $sbx->protection_id
            );
        }
        return $lst;
    }


    /*
     * sql create
     */

    /**
     * the sql statement to create the tables of a sandbox object
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the table
     */
    function sql_table(sql_creator $sc): string
    {
        $sql = $sc->sql_separator();
        $sql .= $this->sql_table_create($sc, new sql_type_list([sql_type::SANDBOX]));
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]));
        $sql .= $this->sql_table_create($sc, new sql_type_list([sql_type::SANDBOX, sql_type::USER]));
        return $sql;
    }

    /**
     * the sql statement to create the database indices of a sandbox object
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the indices
     */
    function sql_index(sql_creator $sc): string
    {
        $sql = $sc->sql_separator();
        $sql .= $this->sql_index_create($sc, new sql_type_list([sql_type::SANDBOX]));
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]));
        $sql .= $this->sql_index_create($sc, new sql_type_list([sql_type::SANDBOX, sql_type::USER]));
        return $sql;
    }

    /**
     * the sql statement to create the foreign keys of a sandbox object
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the foreign keys
     */
    function sql_foreign_key(sql_creator $sc): string
    {
        $sql = $sc->sql_separator();
        $sql .= $this->sql_foreign_key_create($sc, new sql_type_list([sql_type::SANDBOX]));
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]));
        $sql .= $this->sql_foreign_key_create($sc, new sql_type_list([sql_type::SANDBOX, sql_type::USER]));
        return $sql;
    }


    /*
     * sql write
     */

    /**
     * create the sql statement to add a new sandbox object e.g. word, triple or value to the database
     * "_switch" because either including the logging or without
     * TODO Prio 2 add qp merge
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

        // TODO Prio 2 check if query has already been build and if yes, skip sql creation
        if ($sc_par_lst->incl_log()) {
            // log functions must always use named parameters
            $sc_par_lst->add(sql_type::NAMED_PAR);
            $qp = $this->sql_insert_with_log($sc, $qp, $fvt_lst, $fld_lst_all, $msg, $sc_par_lst);
        } else {
            // TODO Prio 2 remove this exception e.g. by adding the $sc_par_lst to the call
            if ($this->is_link_obj()) {
                if ($sc_par_lst->is_usr_tbl()) {
                    foreach ($this->link_key_fields() as $fld) {
                        $fvt_lst->del($fld);
                    }
                }
            }
            // add the child object specific fields and values
            $qp->sql = $sc->create_sql_insert($fvt_lst);
            $qp->par = $fvt_lst->db_values();
        }

        return $qp;
    }

    /**
     * create the sql statement to add a new named sandbox object e.g. add a word to the database
     * TODO Prio 2 add qp merge
     *
     * @param sql_creator $sc sql creator with the target db_type already set
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id fields
     * @param array $fld_lst_all list of all potential field names of the given object that can be changed by the user
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert_with_log(
        sql_creator        $sc,
        sql_par            $qp,
        sql_par_field_list $fvt_lst,
        array              $fld_lst_all,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        global $sys;

        // list of parameters actually used in order of the function usage
        $par_lst_out = new sql_par_field_list();

        // set some var names to shorten the code lines
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        $id_field = $sc->id_field_name();
        $var_name_row_id = $sc->var_name_row_id($sc_par_lst);

        // add the change action field to the field list for the log entries
        $fvt_lst->add_field(
            change_action::FLD_ID,
            $sys->typ_lst->cng_act->id(change_actions::ADD),
            type_object::FLD_ID_SQL_TYP
        );
        // the language of a translation is a key field of its user row and part of every change log entry
        if ($this->is_translation()) {
            $fvt_lst->add_field(language::FLD_ID, $this->lan_id, sql_par_type::INT_SMALL);
        }
        if ($this->is_link_obj()) {
            // TODO Prio 2 add the linked objects with names to the log entry
            $lib = new library();
            $fvt_lst->add_field(
                change_table::FLD_ID,
                $sys->typ_lst->cng_tbl->id($lib->class_to_table($this::class)),
                type_object::FLD_ID_SQL_TYP
            );
        }

        // init the function body
        $id_fld_new = $sc->var_name_new_id($sc_par_lst);
        $sql = $sc->sql_func_start($id_fld_new, $sc_par_lst);

        // don't use the log parameter for the sub queries
        $sc_par_lst_sub = $sc_par_lst->remove(sql_type::LOG);
        $sc_par_lst_sub->add(sql_type::LIST);
        $sc_par_lst_log = clone $sc_par_lst_sub;
        $sc_par_lst_log->add(sql_type::INSERT_PART);

        // create sql to set the prime key upfront to get the sequence id
        $qp_id = clone $qp;
        if (!$usr_tbl) {
            $qp_id = $this->sql_insert_key_field($sc, $qp_id, $fvt_lst, $id_fld_new, $msg, $sc_par_lst_sub);
            if ($msg->is_ok()) {
                if ($this->is_link_obj()) {
                    $par_lst_out->add_list($qp_id->par_fld_lst);
                } elseif ($this->is_named_obj()) {
                    $par_lst_out->add($qp_id->par_fld);
                }
                $sql .= $qp_id->sql;
            }
        }

        // get the data fields and move the unique db key field to the first entry
        if ($msg->is_ok()) {
            $fld_lst_ex_log = array_intersect($fvt_lst->names(), $fld_lst_all);
            if ($usr_tbl) {
                $key_fld_pos = array_search($this->id_field(), $fld_lst_ex_log);
                unset($fld_lst_ex_log[$key_fld_pos]);
                $key_fld_pos = array_search(user_db::FLD_ID, $fld_lst_ex_log);
                unset($fld_lst_ex_log[$key_fld_pos]);
                $fld_lst_ex_log_and_key = $fld_lst_ex_log;
            } else {
                if ($this->is_named_obj()) {
                    $key_fld_pos = array_search($this->name_field(), $fld_lst_ex_log);
                    unset($fld_lst_ex_log[$key_fld_pos]);
                    $fld_lst_ex_log_and_key = array_merge([$qp_id->par_fld->name], $fld_lst_ex_log);
                } else {
                    $fld_lst_ex_log_and_key = $fld_lst_ex_log;
                }
            }
        }

        // create the log entry for the link
        if ($msg->is_ok()) {
            if ($this->is_link_obj() and (!$usr_tbl or $fvt_lst->has_name(fields::FLD_EXCLUDED))) {
                if ($usr_tbl) {
                    $qp_log_lnk = $sc->sql_func_log_user_link($this, $this->get_user(), $fvt_lst, $sc_par_lst_log, $msg);
                } else {
                    $qp_log_lnk = $sc->sql_func_log_link($this, $this, $this->get_user(), $fvt_lst, $sc_par_lst_log, $msg);
                }
                $sql .= ' ' . $qp_log_lnk->sql . ';';
                $par_lst_out->add_list($qp_log_lnk->par_fld_lst);

                if ($usr_tbl) {
                    $par_lst_out->add_list($this->sql_key_fields_text_old($fvt_lst));
                }
                $par_lst_out->add_list($this->sql_key_fields_text($fvt_lst));
                if ($usr_tbl) {
                    $par_lst_out->add_list($this->sql_key_fields_id_old($fvt_lst));
                    $par_lst_out->add_list($this->sql_key_fields_id($fvt_lst));
                    $fld_lst_ex_log = array_diff($fld_lst_ex_log, [$this->type_field()]);
                    $fld_lst_ex_log_and_key = array_diff($fld_lst_ex_log_and_key, [$this->type_field()]);
                    // TODO Prio 2 remove this exception e.g. by adding the $sc_par_lst to the call
                    if ($this::class == triple::class) {
                        $fld_lst_ex_log_and_key = array_diff($fld_lst_ex_log_and_key, [$this->from_field(), verb_db::FLD_ID, $this->to_field()]);
                    } elseif ($this->is_link_obj()) {
                        $fld_lst_ex_log_and_key = array_diff($fld_lst_ex_log_and_key, [$this->from_field(), $this->to_field()]);
                    }
                } else {
                    // remove the link fields from the field list for the log entries, because the log is done with the log_link already
                    $fld_lst_ex_log_and_key = array_diff($fld_lst_ex_log_and_key, $qp_id->par_fld_lst->names());
                }
            }
        }

        // remove the internal last update field from the list of field that should be logged
        if ($msg->is_ok()) {
            $fld_lst_log = array_diff($fld_lst_ex_log_and_key, [
                fields::FLD_LAST_UPDATE
            ]);
        }

        // create the query parameters for the log entries for the single fields
        if ($msg->is_ok()) {
            $qp_log = $sc->sql_func_log($this::class, $this->get_user(), $fld_lst_log, $fvt_lst, $msg, $sc_par_lst_log);
            $sql .= ' ' . $qp_log->sql;
            $par_lst_out->add_list($qp_log->par_fld_lst);
            if ($this->is_translation()) {
                $par_lst_out->add($fvt_lst->get(language::FLD_ID, $msg));
            }
        }

        if ($msg->is_ok()) {
            if (!$sc_par_lst->is_call_only()) {
                if ($usr_tbl) {
                    // insert a new row in the user table, for a translation with its language
                    $key_fld_lst = [$this->id_field(), user_db::FLD_ID];
                    if ($this->is_translation()) {
                        $key_fld_lst[] = language::FLD_ID;
                    }
                    $fld_lst_ex_log_and_key = array_merge($key_fld_lst, $fld_lst_ex_log);
                    // without the fields that define the link, but e.g. with the external key of a reference
                    if ($this->is_link_obj()) {
                        $fld_lst_ex_log_and_key = array_diff($fld_lst_ex_log_and_key, $this->link_key_fields());
                        // the to of a link has an own parameter only if it is logged as an own field, e.g. the
                        // changed external key of a reference, but not as the text of the link log of an exclusion
                        if (!in_array($this->to_field(), $fld_lst_log)) {
                            $fld_lst_ex_log_and_key = array_diff($fld_lst_ex_log_and_key, [$this->to_field()]);
                        }
                    }
                    $fvt_lst_ex_log_and_key = $fvt_lst->get_intersect($fld_lst_ex_log_and_key);
                    $sc_insert = clone $sc;
                    $qp_insert = $this->sql_common($sc_insert, $sc_par_lst_sub);
                    $sc_par_lst_sub->add(sql_type::NO_ID_RETURN);
                    $qp_insert->sql = $sc_insert->create_sql_insert($fvt_lst_ex_log_and_key, $sc_par_lst_sub);
                    // add the insert row to the function body and close the with statement with an ";"
                    $sql .= ' ' . $qp_insert->sql . ';';
                } else {
                    // update the fields excluding the unique id
                    $update_fvt_lst = new sql_par_field_list();
                    foreach ($fld_lst_ex_log as $fld) {
                        $update_fvt_lst->add($fvt_lst->get($fld, $msg));
                    }
                    if ($this->is_link_obj()) {
                        $update_fvt_lst->del($this->from_field());
                        $update_fvt_lst->del($this->type_field());
                        $update_fvt_lst->del($this->to_field());
                        if ($this->is_named_obj()) {
                            $update_fvt_lst->add($fvt_lst->get($this->name_field(), $msg));
                        }
                    }
                    // the insert already sets the key field, so an object with only the key (e.g. a
                    // word added with just its name) has no field left to update; skip the update
                    // instead of building an invalid "UPDATE ... WHERE" without a set clause
                    if (!$update_fvt_lst->is_empty()) {
                        $sc_update = clone $sc;
                        $sc_par_lst_upd = $sc_par_lst;
                        $sc_par_lst_upd->add(sql_type::UPDATE);
                        $sc_par_lst_upd_ex_log = $sc_par_lst_upd->remove(sql_type::LOG);
                        $sc_par_lst_upd_ex_log->add(sql_type::SUB);
                        $qp_update = $this->sql_common($sc_update, $sc_par_lst_upd_ex_log);
                        $qp_update->sql = $sc_update->create_sql_update(
                            $id_field, $var_name_row_id, $update_fvt_lst, [], $sc_par_lst_upd_ex_log);
                        // add the insert row to the function body
                        $sql .= ' ' . $qp_update->sql . ' ';
                    }
                }
            }

            if ($sc->db_type == sql_db::POSTGRES) {
                if ($id_fld_new != '' and !$usr_tbl) {
                    $sql .= sql::RETURN . ' ' . $id_fld_new . '; ';
                }
            }
        }

        // create the query parameters for the actual change
        $qp_chg = clone $qp;

        if ($msg->is_ok()) {
            if (!$sc_par_lst->is_call_only()) {
                $sql .= $sc->sql_func_end();

                $qp_chg->sql = $sc->create_sql_insert($par_lst_out, $sc_par_lst);

                // merge all together and create the function
                $qp->sql = $qp_chg->sql . $sql . ';';
            }
            $qp->par = $par_lst_out->values();
        }

        // create the call sql statement
        return $sc->sql_call($qp, $qp_chg->name, $par_lst_out);
    }

    /**
     * create the sql statement to add a new named sandbox object e.g. word to the database
     * dummy function overwritten by the child objects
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
        $msg->add_warning_with_vars(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'sql_insert_key_field',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return $qp;
    }

    /**
     * create the sql statement to change or exclude a sandbox object e.g. word to the database
     * either via a prepared SQL statement or via a function that includes the logging
     * similar to sandbox_multi->sql_write but for objects that are stored in one tables like words
     *                                     and only to update whereas sql_write is for insert and update switch
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id and name fields
     * @param array $fld_lst_all list of field names of the given object
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param bool $owner_change true if the user id is the owner of the standard row, so that a new owner alone is a change
     * @return sql_par|null the SQL update statement, the name of the SQL statement, and the parameter list
     *                      or null if no field has changed and no database update is needed
     */
    function sql_update_switch(
        sql_creator        $sc,
        sql_par_field_list $fvt_lst,
        array              $fld_lst_all,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list(),
        bool               $owner_change = false
    ): sql_par|null
    {
        // the do not update a link guard of the sql layer, so that no path writes another link into an existing row;
        // checked first, because the empty check below takes the verb of a triple as an internal field
        if ($this->is_link_obj() and $this->is_link_field_changed($fvt_lst)) {
            $this->add_link_change_refused($msg);
            return null;
        }

        // if no field has changed, no database update is needed
        // and an update statement without any fields to set would be invalid;
        // the user id counts as internal, except if it is the new owner of the standard row
        $is_new_owner = ($owner_change and $fvt_lst->has_name(user_db::FLD_ID));
        if ($fvt_lst->is_empty_except_internal_fields() and !$is_new_owner) {
            return null;
        }

        // make the query name unique based on the changed fields
        $lib = new library();
        $ext = sql::NAME_SEP . $lib->sql_field_ext($fvt_lst, $fld_lst_all, $msg);

        // create the main query parameter object and set the query name
        $qp = $this->sql_common($sc, $sc_par_lst, $ext);

        // actually create the sql statement
        if ($sc_par_lst->incl_log()) {
            // log functions must always use named parameters
            $sc_par_lst->add(sql_type::NAMED_PAR);
            $sc_par_lst->add(sql_type::NO_ID_RETURN);
            $qp = $this->sql_update_named_and_log($sc, $qp, $fvt_lst, $fld_lst_all, $msg, $sc_par_lst);
        } else {
            if ($sc_par_lst->is_usr_tbl()) {
                $qp->sql = $sc->create_sql_update(
                    [$this->id_field(), user_db::FLD_ID], [$this->id(), $this->get_user_id()], $fvt_lst);
            } else {
                $qp->sql = $sc->create_sql_update(
                    $this->id_field(), $this->id(), $fvt_lst);
            }
            $qp->par = $sc->par_values();
        }

        return $qp;
    }

    /**
     * create the sql statement to update a named sandbox object like a word or formula in the database
     * similar to sandbox_multi->sql_update_switch but for objects that are stored in one tables like words
     *
     * @param sql_creator $sc the sql creator object with the db type set
     * @param sql_par $qp the query parameter with the name already set
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id and name fields
     * @param array $fld_lst_all
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst
     * @return sql_par
     */
    private function sql_update_named_and_log(
        sql_creator        $sc,
        sql_par            $qp,
        sql_par_field_list $fvt_lst,
        array              $fld_lst_all,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {

        // set some var names to shorten the code lines
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        $ext = sql::NAME_SEP . sql_creator::FILE_INSERT;
        $id_fld = $sc->id_field_name();
        $id_val = '_' . $id_fld;

        // add the change action field to the list for the log entries
        global $sys;
        $fvt_lst->add_field(
            change_action::FLD_ID,
            $sys->typ_lst->cng_act->id(change_actions::UPDATE),
            type_object::FLD_ID_SQL_TYP
        );

        // list of parameters actually used in order of the function usage
        $par_lst_out = new sql_par_field_list();

        // init the function body
        $sql = $sc->sql_func_start('', $sc_par_lst);

        // don't use the log parameter for the sub queries
        $sc_par_lst_sub = $sc_par_lst->remove(sql_type::LOG);
        $sc_par_lst_sub->add(sql_type::LIST);
        $sc_par_lst_log = clone $sc_par_lst_sub;
        $sc_par_lst_log->add(sql_type::INSERT_PART);
        if ($this->is_excluded()) {
            $sc_par_lst_log->add(sql_type::EXCLUDE);
        }

        // get the fields actually changed
        $fld_lst = $fvt_lst->names();
        $fld_lst_chg = array_intersect($fld_lst, $fld_lst_all);

        // for the user sandbox table remove the primary key fields from the list
        if ($usr_tbl) {
            $key_fld_pos = array_search($id_fld, $fld_lst_chg);
            unset($fld_lst_chg[$key_fld_pos]);
            $key_fld_pos = array_search(user_db::FLD_ID, $fld_lst_chg);
            unset($fld_lst_chg[$key_fld_pos]);
        }

        // remove the internal last update field from the list of field that should be logged
        $fld_lst_log = array_diff($fld_lst_chg, [
            fields::FLD_LAST_UPDATE
        ]);

        // add the row id
        $fvt_lst->add_field(
            $sc->id_field_name(),
            $this->id(),
            db_object_seq_id::FLD_ID_SQL_TYP);

        // create the query parameters for the log entries for the single fields
        $qp_log = $sc->sql_func_log_update($this::class, $this->get_user(), $fld_lst_log, $fvt_lst, $sc_par_lst_log, $this->id(), $msg);
        $sql .= ' ' . $qp_log->sql;
        $par_lst_out->add_list($qp_log->par_fld_lst);
        // the language of a translation selects the user row to update and is part of every change log entry
        if ($this->is_translation()) {
            $par_lst_out->add_field(language::FLD_ID, $this->lan_id, sql_par_type::INT_SMALL);
        }

        // the removal is logged only by the update that excludes the row, not e.g. by the reorder of an excluded link
        $is_excluded_now = ($this->is_excluded() and $fvt_lst->has_name(fields::FLD_EXCLUDED));

        // add the name field if it is missing and the object should be excluded
        if ($is_excluded_now and $sc_par_lst->is_update()) {
            if ($this->is_named_obj()) {
                if (!$par_lst_out->has_name($this->name_field())) {
                    $table_id = $sc->table_id($this::class, $sc_par_lst);
                    $par_lst_out->add_field(
                        sql::FLD_LOG_FIELD_PREFIX . $this->name_field(),
                        $sys->typ_lst->cng_fld->id($table_id . $this->name_field()),
                        change::FLD_FIELD_ID_SQL_TYP
                    );
                    $par_lst_out->add_field(
                        $this->name_field() . change::FLD_OLD_EXT,
                        $this->name(),
                        sandbox_named::FLD_NAME_SQL_TYP
                    );
                }
            }
        }

        // add additional log entry if the row has been excluded
        if ($is_excluded_now) {
            // TODO Prio 2 use a common function for this part with in sql_delete_and_log
            $sc_par_lst_log = clone $sc_par_lst_sub;
            $sc_par_lst_log->add(sql_type::EXCL_NAME_ONLY);
            $sc_par_lst_log->add(sql_type::SELECT_FOR_INSERT);
            $sc_par_lst_log->add(sql_type::UPDATE_PART);
            $sc_log = clone $sc;
            if ($this->is_named_obj()) {
                $log = new change($this->get_user());
                $log->set_class($this::class, $msg);
                $log->set_field($this->name_field(), $msg);
                $log->old_value = $this->name();
                $log->new_value = null;
                $qp_log = $log->sql_insert_log(
                    $sc_log, $msg, $sc_par_lst_log, $ext . '_' . $this->name_field(), '', $this->name_field(), $id_val);
                $sql .= ' ' . $qp_log->sql . ';';
            } elseif ($this->is_link_obj()) {
                // logged like the delete of the link, so only with the old link fields
                $sc_par_lst_del = $sc_par_lst_sub->remove(sql_type::UPDATE);
                $sc_par_lst_del->add(sql_type::DELETE);
                $sc_par_lst_del->add(sql_type::DELETE_PART);
                $sc_par_lst_del->add(sql_type::SELECT_FOR_INSERT);
                $par_lst_out->add_field(
                    change_table::FLD_ID,
                    $sc->table_id($this::class, $sc_par_lst),
                    sql_par_type::INT_SMALL);
                $qp_log = $sc->sql_func_log_link($this, $this, $this->get_user(), $par_lst_out, $sc_par_lst_del, $msg);
                $sc_par_lst_rmv = $sc_par_lst->remove(sql_type::UPDATE);
                $sc_par_lst_rmv->add(sql_type::DELETE);
                $fvt_lst_del = $this->db_fields_removed($msg, $sc_par_lst_rmv);
                $par_lst_out->add_list($this->sql_key_fields_text_old($fvt_lst_del));
                $par_lst_out->add_list($this->sql_key_fields_id_old($fvt_lst_del));
                $sql .= ' ' . $qp_log->sql . ';';
            } else {
                log_err_msg('Only named and link objects are supported in sandbox::sql_delete_and_log', $msg);
            }
        }

        // update the fields excluding the unique id
        $update_fvt_lst = new sql_par_field_list();
        foreach ($fld_lst_chg as $fld) {
            $update_fvt_lst->add($fvt_lst->get($fld, $msg));
        }
        $sc_update = clone $sc;
        $sc_par_lst_upd = new sql_type_list([sql_type::NAMED_PAR, sql_type::UPDATE, sql_type::UPDATE_PART]);
        $sc_par_lst_upd_ex_log = $sc_par_lst_upd->remove(sql_type::LOG);
        if ($usr_tbl) {
            $sc_par_lst_upd_ex_log->add(sql_type::USER);
        }
        $qp_update = $this->sql_common($sc_update, $sc_par_lst_upd_ex_log);
        if ($usr_tbl) {
            $sc_par_lst_upd->add(sql_type::USER);
        }
        $qp_update->sql = $sc_update->create_sql_update(
            $id_fld, $id_val, $update_fvt_lst, [], $sc_par_lst_upd, true, '', $id_fld);
        // add the insert row to the function body
        $sql .= ' ' . $qp_update->sql . ' ';

        $sql .= $sc->sql_func_end();

        // create the query parameters for the actual change
        $qp_chg = clone $qp;
        $qp_chg->sql = $sc->create_sql_update(
            $id_fld, $id_val, $par_lst_out, [], $sc_par_lst);
        $qp_chg->par = $fvt_lst->values();

        // merge all together and create the function
        $qp->sql = $qp_chg->sql . $sql . ';';
        $qp->par = $par_lst_out->values();

        // create the call sql statement
        return $sc->sql_call($qp, $qp_chg->name, $par_lst_out);
    }

    /**
     * dummy function which is overwritten by the sandbox link class
     * @return sql_par_field_list with the text values of the linked items for the log
     */
    function sql_key_fields_text(sql_par_field_list $fvt_lst): sql_par_field_list
    {
        log_missing_overwrite_warning('sql_key_fields_text', $this::class);
        return new sql_par_field_list();
    }

    function sql_key_fields_text_old(sql_par_field_list $fvt_lst): sql_par_field_list
    {
        log_missing_overwrite_warning('sql_key_fields_text_old', $this::class);
        return new sql_par_field_list();
    }

    /**
     * dummy function which is overwritten by the sandbox link class
     * @return sql_par_field_list with the text values of the linked items for the log
     */
    function sql_key_fields_id(sql_par_field_list $fvt_lst): sql_par_field_list
    {
        log_missing_overwrite_warning('sql_key_fields_id', $this::class);
        return new sql_par_field_list();
    }

    function sql_key_fields_id_old(sql_par_field_list $fvt_lst): sql_par_field_list
    {
        log_missing_overwrite_warning('sql_key_fields_id_old', $this::class);
        return new sql_par_field_list();
    }

    /**
     * get a list of database field names, values and types that have been updated
     * dummy function overwritten by the child object
     *
     * @param sandbox|db_object_seq_id $obj the same named sandbox as this to compare which fields have been changed
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list with the field names of the object and any child object
     */
    function db_fields_changed(
        sandbox|db_object_seq_id $obj,
        user_message             $msg,
        sql_type_list            $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'db_fields_changed',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return new sql_par_field_list();
    }


    /*
     * sql fields
     */

    /**
     * @return array with all fields names of this object
     */
    protected function all_fields(): array
    {
        return $this::FLD_NAMES;
    }


    /*
     * sql helper
     */

    /**
     * @return string the extension for the sql table name
     */
    function sql_extension(): string
    {
        return '';
    }


    /*
     * internal check
     */

    /**
     * TODO Prio 2 deprecate because using the object const is actually faster in execution
     * return the expected database id field name of the object
     * should actually be static, but seems to be not yet possible
     * TODO Prio 2 check if it can be combined with id_field()
     */
    function fld_id(string $class = self::class): string
    {
        $lib = new library();
        return $lib->class_to_name($class) . sql_db::FLD_EXT_ID;
    }

    function fld_name(string $class = self::class): string
    {
        $lib = new library();
        return $lib->class_to_name($class) . sql_db::FLD_EXT_NAME;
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

    /**
     * @return bool true if this sandbox object links two objects
     * final function overwritten by the child object
     */
    function is_link_obj(): bool
    {
        return false;
    }

    /**
     * @return bool true if this sandbox object links two objects using a link type
     * final function overwritten by the child object
     */
    function is_link_type_obj(): bool
    {
        return false;
    }

    /**
     * @return bool true if this sandbox object is a value or result
     * final function overwritten by the child object
     */
    function is_value_obj(): bool
    {
        return false;
    }


    /*
     * overwrite
     */

    function set_code_id(?string $code_id, user_message $msg): bool
    {
        $txt = 'code id change has been requested to be set but ' . $this->dsp_id() . ' is not expected to have a code id';
        log_err_reported($txt);
        $msg->add_warning_text($txt);
        return false;
    }

    function get_code_id(): ?string
    {
        log_err('code id has been requested but ' . $this->dsp_id() . ' is not expected to have a code id');
        return '';
    }

    function set_ui_msg_code_id(?msg_id $ui_msg_id, user_message $msg): bool
    {
        $txt = 'frontend message code id has been requested to be set but ' . $this->dsp_id() . ' is not expected to have a code id';
        log_err_reported($txt);
        $msg->add_warning_text($txt);
        return false;
    }

    function get_ui_msg_code_id(): ?msg_id
    {
        log_err('a frontend message code id change has been requested but ' . $this->dsp_id() . ' is not expected to have a code id');
        return null;
    }

    function set_ui_msg_code_id_vars(?msg_id $ui_msg_id, user_message $msg): bool
    {
        $txt = 'frontend after message code id has been requested to be set but ' . $this->dsp_id() . ' is not expected to have a code id';
        log_err_reported($txt);
        $msg->add_warning_text($txt);
        return false;
    }

    function get_ui_msg_code_id_vars(): ?msg_id
    {
        log_err('a frontend after message code id change has been requested but ' . $this->dsp_id() . ' is not expected to have a code id');
        return null;
    }

    function set_ui_msg_code_id_exception(?msg_id $ui_msg_id, user_message $msg): bool
    {
        $txt = 'frontend exception message code id has been requested to be set but ' . $this->dsp_id() . ' is not expected to have a code id';
        log_err_reported($txt);
        $msg->add_warning_text($txt);
        return false;
    }

    function get_ui_msg_code_id_exception(): ?msg_id
    {
        log_err('a frontend exception message code id change has been requested but ' . $this->dsp_id() . ' is not expected to have a code id');
        return null;
    }

    function set_ui_msg_value_exception(?float $ui_msg_value_exception, user_message $msg): bool
    {
        $txt = 'frontend exception message value has been requested to be set but ' . $this->dsp_id() . ' is not expected to have a code id';
        log_err_reported($txt);
        $msg->add_warning_text($txt);
        return false;
    }

    function get_ui_msg_value_exception(): ?float
    {
        log_err('a frontend exception message value change has been requested but ' . $this->dsp_id() . ' is not expected to have a code id');
        return null;
    }


    /*
     *  check functions
     */

    /*
    // check if the owner is set for all records of a user sandbox object
    // e.g. if the owner of a new triple is set correctly at creation
    //      if not changes of another can overwrite the standard and by that influence the setup of the creator
    function chk_owner ($type, $correct) {
      zu_debug($class_name.'->chk_owner for '.$type);

      global $db_con;
      $msg = '';

      // just to allow the call with one line
      if ($type <> '') {
        $class_name = $type;
      }

      //$db_con = New mysql;
      $db_con->set_type($class_name);
      $db_con->set_usr($this->get_user()->id());

      if ($correct === True) {
        // set the default owner for all records with a missing owner
        $change_txt = $db_con->set_default_owner();
        if ($change_txt <> '') {
          $msg = 'Owner set for '.$change_txt.' '.$type.'s.';
        }
      } else {
        // get the list of records with a missing owner
        $id_lst = $db_con->missing_owner();
        $id_txt = implode(",",$id_lst);
        if ($id_txt <> '') {
          $msg = 'Owner not set for '.$type.' ID '.$id_txt.'.';
        }
      }

      return $id_lst;
    }
    */

}


