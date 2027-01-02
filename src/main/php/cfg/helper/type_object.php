<?php

/*

    model/helper/type_object.php - the superclass for word, formula and view types
    ----------------------------

    a base type object that can be used to link program code to single objects
    e.g. if a value is classified by a phrase of type percent the value by default is formatted in percent

    types are used to assign coded functionality to a word, formula or view
    a user can create a new type to group words, formulas or views and request new functionality for the group
    types can be renamed by a user and the user change the comment
    it should be possible to translate types on the fly
    on each program start the types are loaded once into an array, because they are not supposed to change during execution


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

include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
// TODO Prio 2 avoid include loops
//include_once paths::EXPORT . 'export_type_list.php';
//include_once paths::MODEL_LANGUAGE . 'language.php';
//include_once paths::MODEL_LOG . 'change.php';
//include_once paths::MODEL_LOG . 'change_action.php';
//include_once paths::MODEL_LOG . 'change_table.php';
//include_once paths::MODEL_LOG . 'change_table_field.php';
//include_once paths::MODEL_LOG . 'change_field.php';
//include_once paths::MODEL_SANDBOX . 'sandbox.php';
//include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
//include_once paths::MODEL_SYSTEM . 'pod.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\system\pod;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;

class type_object extends db_object_seq_id
{

    /*
     * database link
     */

    // comments used for the database creation
    // *_SQL_TYP is the sql data type used for the field
    const string TBL_COMMENT = 'for a type to set the predefined behaviour of an object';

    // database and JSON object field names
    const string FLD_ID_COM = 'the database id is also used as the array pointer';
    const sql_field_type FLD_ID_SQL_TYP = sql_field_type::INT_SMALL;
    const string FLD_NAME_COM = 'the unique type name as shown to the user and used for the selection';
    const string FLD_NAME = 'type_name';
    const string FLD_CODE_ID_COM = 'this id text is unique for all code links, is used for system im- and export and is used to link coded functionality to a specific word e.g. to get the values of the system configuration';
    const string FLD_DESCRIPTION_COM = 'text to explain the type to the user as a tooltip; to be replaced by a language form entry';

    // type name exceptions
    const string FLD_ACTION = 'change_action_name';
    const string FLD_TABLE = 'change_table_name';
    const string FLD_FIELD = 'change_table_field_name';

    // all database field names excluding the id used to identify if there are some user-specific changes
    const array FLD_NAMES = array(
        fields::FLD_CODE_ID,
        fields::FLD_DESCRIPTION
    );

    // field lists for the table creation
    const array FLD_LST_NAME = array(
        [self::FLD_NAME, sql_field_type::NAME_UNIQUE, sql_field_default::NOT_NULL, sql::INDEX, '', self::FLD_NAME_COM],
    );
    const array FLD_LST_ALL = array(
        [fields::FLD_CODE_ID, sql_field_type::NAME_UNIQUE, sql_field_default::NULL, '', '', self::FLD_CODE_ID_COM],
        [fields::FLD_DESCRIPTION, sql_db::FLD_DESCRIPTION_SQL_TYP, sql_field_default::NULL, '', '', self::FLD_DESCRIPTION_COM],
    );


    /*
     * object vars
     */

    // the standard fields of a type

    // the unique type name as shown to the user
    public ?string $name;
    // this id text is unique for all code links and is used for system im- and export
    public ?string $code_id;
    // to explain the type to the user as a tooltip
    public ?string $description = null;


    /*
     * construct and map
     */

    function __construct(?string $code_id = '', string $name = '', ?string $description = null, int $id = 0)
    {
        parent::__construct();
        $this->id = $id;
        $this->set_name($name);
        $this->set_code_id_db($code_id);
        $this->set_description($description);
    }

    function reset(bool $keep_user = false): void
    {
        $this->id = 0;
        $this->code_id = null;
        $this->name = '';
        $this->description = null;
    }

    /**
     * fill the type object vars based on an array of fields from the database
     * @param array $db_row with the data from the database
     * @param user_message $msg an earlier error stops the mapping before any field is set (docs/llm/dependent-errors.md)
     * @param string $class the type class name that should be filled
     * @return bool true if all expected object vars have been set
     */
    function row_mapper_typ_obj(array $db_row, user_message $msg, string $class): bool
    {
        if ($msg->is_ok()) {
            // the fields below are mapped without the parent result, because a language row has another id field
            $id_fld = $this->id_field_typ($class);
            if (array_key_exists($id_fld, $db_row)) {
                parent::row_mapper($db_row, $msg, $id_fld);
            } else {
                // e.g. the update row of a code link csv has no id field, which the parent would report as an error
                log_err_msg('id field is missing for ' . $class, $msg);
                $this->unset_modified();
                $this->id = 0;
            }
            // set the id upfront to allow row mapping
            if ($class == language::class and array_key_exists(language::FLD_ID, $db_row)) {
                $this->id = ($db_row[language::FLD_ID]);
            }
            if (array_key_exists(fields::FLD_CODE_ID, $db_row)) {
                $this->code_id = strval($db_row[fields::FLD_CODE_ID]);
            }
            if (array_key_exists($this->name_field(), $db_row)) {
                $this->name = strval($db_row[$this->name_field()]);
            }
            if (array_key_exists(fields::FLD_DESCRIPTION, $db_row)) {
                $this->description = strval($db_row[fields::FLD_DESCRIPTION]);
            }
            if (($this->code_id == null or $this->code_id == '')
                and ($this->name == null or $this->name == '')) {
                log_err_msg('either the name or code_id must be set', $msg);
            }
        }
        return $msg->is_ok();
    }

    /**
     * fill the vars with this sandbox object based on the given api json array
     * @param array $api_json the api array with the word values that should be mapped
     * @param user_message $msg if the mapping is incomplete, the human-readable message what happened and how to solve it
     * @param bool $trusted true if the api_json is from the cache
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg, bool $trusted = false): bool
    {
        if (array_key_exists(json_fields::ID, $api_json)) {
            $this->id = $api_json[json_fields::ID];
        }
        if (array_key_exists(json_fields::NAME, $api_json)) {
            $this->set_name($api_json[json_fields::NAME]);
        }
        if (array_key_exists(json_fields::DESCRIPTION, $api_json)) {
            // a trusted source e.g. the db cached types json restores also an empty description
            // so that a cache fill matches a database load exactly
            if ($trusted or $api_json[json_fields::DESCRIPTION] <> '') {
                $this->description = $api_json[json_fields::DESCRIPTION];
            }
        }
        // the code id links program code to the type, so it is only accepted from a trusted source
        // e.g. the db cached types json and never from an api message of a frontend
        if ($trusted) {
            if (array_key_exists(json_fields::CODE_ID, $api_json)) {
                if ($api_json[json_fields::CODE_ID] <> '') {
                    $this->code_id = $api_json[json_fields::CODE_ID];
                }
            }
        }
        return $msg->is_ok();
    }

    /**
     * general part to import a database object from a JSON array object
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

        if (key_exists(json_fields::NAME, $in_ex_json)) {
            $this->set_name($in_ex_json[json_fields::NAME]);
        }
        if (key_exists(json_fields::DESCRIPTION, $in_ex_json)) {
            if ($in_ex_json[json_fields::DESCRIPTION] <> '') {
                $this->description = $in_ex_json[json_fields::DESCRIPTION];
            }
        }

        return $msg->is_ok();
    }


    /*
     * set and get
     */

    /**
     * set the vars of this type object based on json string from the frontend object
     * @param string $api_json with the api message created by the frontend
     * @param user_message $msg with problems and suggested solutions for the user
     * @return bool true if the mapping has been completed successfully
     */
    function set_from_api(string $api_json, user_message $msg): bool
    {
        $decoded = json_decode($api_json, true);
        $result = false;
        if (is_array($decoded)) {
            $result = $this->api_mapper($decoded, $msg);
        } else {
            log_err_msg('Invalid API JSON passed to ' . static::class . '->set_from_api', $msg);
        }
        return $result;
    }

    function set_name(string $name): void
    {
        $this->name = $name;
    }

    /**
     * set the unique id to select a single verb by the program
     *r
     * @param string|null $code_id the unique key to select a word used by the system e.g. for the system or configuration
     * @param user $usr the user who has requested the change
     * @param string|null $code_id the unique key to select the type used by the system
     * @param user_message $msg with the requesting user; enriched with a warning if the permission is missing
     * @return bool true if the code id has been set, false if the requesting user is not permitted
     */
    function set_code_id(?string $code_id, user_message $msg): bool
    {
        $result = false;
        if ($msg->usr->can_set_code_id() or $this->code_id == null) {
            $this->code_id = $code_id;
            $result = true;
        } else {
            $lib = new library();
            $msg->add(msg_id::NOT_ALLOWED_TO, [
                msg_id::VAR_USER_NAME => $msg->usr->name(),
                msg_id::VAR_USER_PROFILE => $msg->usr->profile_code_id(),
                msg_id::VAR_NAME => fields::FLD_CODE_ID,
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class)
            ]);
        }
        return $result;
    }

    /**
     * set the code id without check
     * should only be called by the database mapper function
     */
    function set_code_id_db(?string $code_id): void
    {
        $this->code_id = $code_id;
    }

    function set_description(?string $description): void
    {
        $this->description = $description;
    }

    function name(): string|null
    {
        return $this->name;
    }

    function get_code_id(): string
    {
        if ($this->code_id == null) {
            return '';
        } else {
            return $this->code_id;
        }
    }

    function get_description(): ?string
    {
        return $this->description;
    }


    /*
     * load (used if the user can request a new type via the GUI)
     */

    /**
     * load a type from the database selected by the name
     * @param string $name e.g. of the phrase type
     * @return int the id of the type object found and zero if nothing is found
     */
    function load_by_name(string $name, user_message $msg): int
    {
        global $db_con;

        log_debug($name);
        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_by_name($sc, $name);
        return $this->load($qp, $msg);
    }

    /**
     * load a type from the database selected by the name
     * @param string $code_id e.g. of the phrase type
     * @return int the id of the type object found and zero if nothing is found
     */
    function load_by_code_id(string $code_id, user_message $msg): int
    {
        global $db_con;

        log_debug($code_id);
        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_by_code_id($sc, $code_id);
        return $this->load($qp, $msg);
    }

    /**
     * create an SQL statement to retrieve a type object by id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param int $id the id of the type object
     * @param string $class the name of the child class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_id(sql_creator $sc, int $id, string $class = ''): sql_par
    {
        if ($class == '') {
            $class = $this::class;
        }
        $typ_lst = new type_list();
        $qp = $typ_lst->load_sql($sc, $class, sql_db::FLD_ID);
        $sc->add_where($this->id_field_typ($class), $id);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * synthetic creation of grandparent:: for verb
     * @param sql_creator $sc with the target db_type set
     * @param int $id the id of the type object
     * @param string $class the name of the child class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_id_fwd(sql_creator $sc, int $id, string $class = ''): sql_par
    {
        return parent::load_sql_by_id($sc, $id);
    }

    /**
     * create an SQL statement to retrieve a type object by name from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $name the name of the source
     * @param string $class the name of the child class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_name(sql_creator $sc, string $name, string $class = ''): sql_par
    {
        if ($class == '') {
            $class = $this::class;
        }
        $typ_lst = new type_list();
        $qp = $typ_lst->load_sql($sc, $class, 'by_' . sql_db::FLD_NAME);
        $sc->add_where($this->name_field_typ($class), $name);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a type object by code id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $code_id the code id of the source
     * @param string $class the name of the child class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_code_id(sql_creator $sc, string $code_id, string $class = ''): sql_par
    {
        if ($class == '') {
            $class = $this::class;
        }
        $typ_lst = new type_list();
        $qp = $typ_lst->load_sql($sc, $class, 'by_' . fields::FLD_CODE_ID);
        $sc->add_where(fields::FLD_CODE_ID, $code_id);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * load a type object from the database using the type table of this class
     * @param sql_par $qp the query parameters created by the calling function
     * @return int the id of the type object found and zero if nothing is found
     */
    protected function load(sql_par $qp, user_message $msg): int
    {
        return $this->load_typ_obj($qp, $msg, $this::class);
    }

    /**
     * load a type object e.g. phrase type, language or language form from the database
     * @param sql_par $qp the query parameters created by the calling function
     * @param string $class the type class name that should be filled
     * @return int the id of the object found and zero if nothing is found
     */
    protected function load_typ_obj(sql_par $qp, user_message $msg, string $class): int
    {
        global $db_con;

        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->row_mapper_typ_obj($db_row, $msg, $class);
        } else {
            $this->id = 0;
        }
        return $this->id();
    }

    private function id_field_typ(string $class): string
    {
        global $db_con;
        return $db_con->get_id_field_name($class);
    }

    private function name_field_typ(string $db_type): string
    {
        global $db_con;
        return $db_con->get_name_field($db_type);
    }


    /*
     * im- and export
     */

    /**
     * create an array with the export json fields
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the user export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $vars = [];

        if ($this->name() <> '') {
            $vars[json_fields::NAME] = $this->name();
        }
        if ($this->code_id <> '') {
            $vars[json_fields::CODE_ID] = $this->code_id;
        }
        if ($this->description <> '') {
            $vars[json_fields::DESCRIPTION] = $this->description;
        }

        return $vars;
    }


    /*
     * similar
     */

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
     * @return type_object|null a filled object that has the same name
     *                      or null if nothing similar has been found
     */
    function get_similar(user_message $msg): ?type_object
    {
        log_debug('check possible duplicates before adding ' . $this->dsp_id());
        $sim = null;

        // check potential duplicate by name
        $db_chk = $this->clone_reset(true);
        if ($this->name() != '') {
            if ($db_chk->load_by_name($this->name(), $msg)) {
                if ($db_chk->id() > 0) {
                    log_debug($this->dsp_id() . ' has the same name is the already existing "' . $db_chk->dsp_id() . '" of the user namespace');
                    $sim = $db_chk;
                }
            }
        } else {
            log_err_msg('The name must be set to check if a similar object exists', $msg);
        }

        // check potential duplicate by code id
        if ($sim == null) {
            if ($this->code_id != '') {
                if ($db_chk->load_by_code_id($this->code_id, $msg)) {
                    if ($db_chk->id() > 0) {
                        log_debug($this->dsp_id() . ' has the same code id is the already existing "' . $db_chk->dsp_id() . '" of the user namespace');
                        $sim = $db_chk;
                    }
                }
            } elseif ($this->name() == '') {
                // a type object added by a user e.g. a verb has no code id, so then only its name is checked above
                log_warning('The code id must be set to check if a similar object exists');
            }
        }

        return $sim;
    }

    /**
     * create a message for the user to use another name oder code id
     * @param type_object|null $sim the object with a least one matching key
     * @param user_message $msg to collect the messages and suggested solutions for the user
     * @return bool true if no critical error occured
     */
    function similar_message(?type_object $sim, user_message $msg): bool
    {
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
                        // if similar is found set the id to trigger the updating instead of adding
                        $sim->load_by_id($sim->id(), $msg); // e.g. to get the type_id
                        // prevent that the id of a formula is used for the word with the type formula link
                        if (get_class($this) != get_class($sim)) {
                            $msg->merge($sim->id_used_msg($this));
                        }
                    }
                }
            }
        }
        return $msg->is_ok();
    }

    /**
     * returns true if any of the unique keys matches
     * if two types are similar by this definition, they should not be both in the database
     *
     * @param null|type_object $obj_to_check the object used for the comparison
     * @return bool true if the objects should not be in the database at the same time
     */
    function is_similar(?type_object $obj_to_check): bool
    {
        $result = false;
        if ($obj_to_check != null) {
            if ($this->name() == $obj_to_check->name()) {
                $result = true;
            }
            if ($this->code_id != '') {
                if ($this->code_id == $obj_to_check->code_id) {
                    $result = true;
                }
            }
        }
        return $result;
    }

    /**
     * suggest to the user to use a different name
     * @param type_object|sandbox $obj_to_add the type object that the user wanted to add
     * @return user_message a message to use a different name
     */
    function id_used_msg(type_object|sandbox $obj_to_add): user_message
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
     * can merge
     * returns true if all the unique keys match
     * if two objects are the same by this definition, they are supposed to be merged
     *
     * @return bool true if the given object is exactly the same as this object and the two objects can be merged
     */
    function is_same(type_object $obj_to_check): bool
    {
        $result = true;
        if ($this->name() !== $obj_to_check->name()) {
            $result = false;
        }
        if ($this->code_id !== $obj_to_check->code_id) {
            $result = false;
        }
        return $result;
    }


    /*
     * info
     */

    function is_type(string $type_to_check): bool
    {
        if ($this->code_id == $type_to_check) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * TODO Prio 2 fill
     */
    function is_used(): bool
    {
        return true;
    }

    /**
     * check if any unique key beside the database id has been changed
     * for type objects the unique keys are the name and the code id
     *
     * @param type_object|db_object_seq_id $db_rec the object data as it is now in the database
     * @return bool true if one of the object id fields has been changed
     */
    function is_key_updated(type_object|db_object_seq_id $db_rec): bool
    {
        $result = False;

        if ($db_rec->name() <> $this->name()) {
            $result = True;
        }
        if ($db_rec->code_id <> $this->code_id) {
            $result = True;
        }

        return $result;
    }


    /*
     * compare
     */

    /**
     * detects if this object has been changed compared to the given object,
     * excluding changes on internal fields like last_update
     *
     * @param type_object $db_typ the user database or standard record for compare
     * @return bool true if any of the fields does not match
     */
    function no_diff(
        type_object   $db_typ,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): bool
    {
        // for the check it is not relevant if only the user differs
        $chk_obj = clone $this;
        $fvt_lst = $chk_obj->db_fields_changed($db_typ, $msg, $sc_par_lst);
        return $fvt_lst->is_empty_except_internal_fields();
    }

    /**
     * detects if this object has been changed compared to the given object,
     * excluding changes on internal fields like last_update
     *
     * @param type_object $db_typ the user database or standard record for compare
     * @return bool true if any of the fields does not match
     */
    function no_non_id_diff(
        type_object   $db_typ,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): bool
    {
        $fvt_lst = $this->db_fields_changed($db_typ, $msg, $sc_par_lst);
        return $fvt_lst->is_empty_except_id_and_internal_fields();
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param type_object|CombineObject|db_object_seq_id $std_obj the norm object as saved in the database
     * @param type_object|CombineObject|db_object_seq_id $result empty clone of the target user object
     * @return type_object|CombineObject|db_object_seq_id the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        type_object|CombineObject|db_object_seq_id $std_obj,
        type_object|CombineObject|db_object_seq_id $result
    ): type_object|CombineObject|db_object_seq_id
    {
        parent::delta($std_obj, $result);
        if ($std_obj->code_id !== $this->code_id) {
            $result->code_id = $this->code_id;
        }
        if ($std_obj->name !== $this->name) {
            $result->name = $this->name;
        }
        if ($std_obj->description !== $this->description) {
            $result->description = $this->description;
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this type object based on the given type object
     * if the id is set in the given type object loaded from the database, but this import type object does not yet have the db id, set the id.
     * if the given description is not set (null), the description is not removed.
     * if the given description is an empty string, the description is removed.
     *
     * @param type_object|CombineObject|db_object_seq_id $obj type object with the values that should have been updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(type_object|CombineObject|db_object_seq_id $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->get_code_id() == null and $obj->get_code_id() != null) {
            // a local buffer for the permission check; the fill copies a code id already stored
            $this->set_code_id($obj->get_code_id(), new user_message($usr_req)); // not reported, see above
        }
        if ($this->name == null and $obj->name != null) {
            $this->name = $obj->name;
        }
        if ($this->description == null and $obj->description != null) {
            $this->description = $obj->description;
        }
        return $msg;
    }


    /*
     * sql create
     */

    /**
     * the sql statement to create the tables of a type object
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the table
     */
    function sql_table(sql_creator $sc): string
    {
        $sql = $sc->sql_separator();
        // the pod is a type object but the number of pods might be significant higher than the number of types
        if ($this::class == pod::class) {
            $sql .= $this->sql_table_create($sc);
        } else {
            $sql .= $this->sql_table_create($sc, new sql_type_list([sql_type::KEY_SMALL_INT]));
        }
        return $sql;
    }

    /**
     * the sql statement to create the database indices of a type object
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the indices
     */
    function sql_index(sql_creator $sc): string
    {
        $sql = $sc->sql_separator();
        $sql .= $this->sql_index_create($sc);
        return $sql;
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
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $vars = parent::api_json_array($typ_lst, $msg, $usr);
        return array_merge($vars, get_object_vars($this));
    }


    /*
     * sql write
     */

    /**
     * create the sql statement to add or update an object in the database
     * all fields are always included in the query to be able to remove overwriting with a null value
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_write(
        sql_creator      $sc,
        db_object_seq_id $db_row,
        user_message     $msg,
        sql_type_list    $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        global $sys;

        // get a list of all fields that could potentially be updated
        $fld_lst_all = $this->db_fields_all();

        // get the list of all fields that can be changed by the user
        $fvt_lst = $this->db_fields_changed($db_row, $msg, $sc_par_lst);

        // TODO Prio 1 move the line from here to the end to a sql_write function and move it to the parent object
        // make the query name unique based on the changed fields
        $lib = new library();
        $ext = sql::NAME_SEP . $lib->sql_field_ext($fvt_lst, $fld_lst_all, $msg);

        // create the main query parameter object and set the query name
        $qp = $this->sql_common($sc, $sc_par_lst, $ext);

        // log functions must always use named parameters
        $sc_par_lst->add(sql_type::NAMED_PAR);

        // set some var names to shorten the code lines
        $id_fld = $sc->id_field_name();
        if ($sc_par_lst->is_insert()) {
            $var_name_row_id = $sc->var_name_row_id($sc_par_lst);
        } else {
            $var_name_row_id = '_' . $id_fld;
        }

        // add the change action field to the field list for the log entries
        $fvt_lst->add_field(
            change_action::FLD_ID,
            $sys->typ_lst->cng_act->id(change_actions::ADD),
            type_object::FLD_ID_SQL_TYP
        );

        // list of parameters actually used in order of the function usage
        $par_lst_out = new sql_par_field_list();

        // init the function body
        if ($sc_par_lst->is_insert()) {
            $id_fld_new = $sc->var_name_new_id($sc_par_lst);
        } else {
            $id_fld_new = '';
        }
        $sql = $sc->sql_func_start($id_fld_new, $sc_par_lst);

        // don't use the log parameter for the sub queries
        $sc_par_lst_sub = $sc_par_lst->remove(sql_type::LOG);
        $sc_par_lst_sub->add(sql_type::LIST);

        if ($sc_par_lst->is_insert()) {
            // create sql to set the prime key upfront to get the sequence id
            $qp_id = clone $qp;
            $qp_id = $this->sql_insert_key_field($sc, $qp_id, $fvt_lst, $id_fld_new, $msg, $sc_par_lst_sub);
            $par_lst_out->add($qp_id->par_fld);
            $sql .= $qp_id->sql;
        }

        // get the data fields and move the unique db key field to the first entry
        $fld_lst_log = array_intersect($fvt_lst->names(), $fld_lst_all);
        $key_fld_pos = array_search($this->id_field(), $fld_lst_log);
        unset($fld_lst_log[$key_fld_pos]);

        // add the user to the field list so that the id can be used for the log
        $fvt_lst->add_field(
            user_db::FLD_ID,
            $msg->usr->id(),
            db_object_seq_id::FLD_ID_SQL_TYP
        );

        // create the query parameters for the log entries for the single fields
        $qp_log = $this->sql_write_log($sc, $msg, $fvt_lst, $fld_lst_log, $sc_par_lst_sub);
        $sql .= ' ' . $qp_log->sql;
        $par_lst_out->add_list($qp_log->par_fld_lst);

        // add the name field if it is missing and the object should be excluded
        if (!$par_lst_out->has_name($this->name_field())) {
            $table_id = $sc->table_id($this::class);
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

        // add the update row SQL to the function body
        $sql_upd = $this->sql_write_update(
            $sc, $msg, $id_fld, $var_name_row_id, $fvt_lst, $fld_lst_log, $sc_par_lst);
        if ($sql_upd != '') {
            $sql .= ' ' . $sql_upd . ' ';
        }

        // create the call sql statement
        return $this->sql_write_call($sc, $qp, $sql, $id_fld_new, $par_lst_out, $sc_par_lst);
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
        if ($fvt_insert == null) {
            log_err_msg('name field is missing for ' . $this->dsp_id(), $msg);
        }

        // create the sql to insert the row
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

        return $qp;
    }


    protected function can_delete(user_message $msg): bool
    {
        $can_del = false;

        if ($msg->usr === null) {
            log_err_reported('user not set in user_message', 'can_delete');
            $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
        } elseif (!$this->is_used()) {
            if ($this->code_id != null or $this->code_id != '') {
                if ($msg->usr->is_admin() or $msg->usr->is_system()) {
                    $can_del = true;
                } else {
                    $msg->add(msg_id::CANNOT_DELETE_TYPE_WITH_CODE_IS, [
                        msg_id::VAR_NAME => $this->name(),
                    ]);
                }
            } else {
                // the parent, because e.g. a language can only be deleted by an admin
                $can_del = parent::can_delete($msg);
            }
        } else {
            // for the system user it should be possible to delete a type
            if ($msg->usr->is_system() or $msg->usr->is_admin_local()) {
                $can_del = true;
            }
        }

        return $can_del;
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
                $this->name_field(),
                fields::FLD_CODE_ID,
                fields::FLD_DESCRIPTION
            ]
        );
    }

    /**
     * get a list of database field names, values and types that have been updated
     *
     * @param type_object|db_object_seq_id $obj the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list 3 entry arrays with the database field name, the value and the sql type that have been updated
     */
    function db_fields_changed(
        type_object|db_object_seq_id $obj,
        user_message                 $msg,
        sql_type_list                $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $sc = new sql_creator();
        $do_log = $sc_par_lst->incl_log();
        $table_id = $sc->table_id($this::class);

        $lst = parent::db_fields_changed($obj, $msg, $sc_par_lst);
        if ($obj->name <> $this->name) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . $this->name_field(),
                    $sys->typ_lst->cng_fld->id($table_id . $this->name_field()),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $used_old_name = $obj->name;
            if ($used_old_name == '') {
                $used_old_name = null;
            }
            $lst->add_field(
                $this->name_field(),
                $this->name,
                sandbox_named::FLD_NAME_SQL_TYP,
                $used_old_name
            );
        }
        if ($obj->code_id !== $this->code_id) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_CODE_ID,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_CODE_ID),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_CODE_ID,
                $this->code_id,
                sql_field_type::CODE_ID,
                $obj->code_id
            );
        }
        if ($obj->description <> $this->description) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_DESCRIPTION,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_DESCRIPTION),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_DESCRIPTION,
                $this->description,
                sql_db::FLD_DESCRIPTION_SQL_TYP,
                $obj->description
            );
        }
        return $lst;
    }


    /*
     * sql fields
     */

    function name_field(): string
    {
        return type_object::FLD_NAME;
    }

    function all_fields(): array
    {
        return type_object::FLD_NAMES;
    }


    /*
     * db helper
     */

    /**
     * check if the type exists and is valid or if the user can add this object to the database
     * e.g. reject if a reserved name is used and the user is not a system test user or an admin user
     * to be overwritten by the child objects
     *
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @param string $con description of the context already translated
     * @return bool true if everything has been fine
     */
    function check(user_message $msg, string $con = ''): bool
    {
        // all types must have a code_id or a name
        // TODO Prio 3 review
        /*
        if ($this->code_id != '') {
            if ($this->name != '') {
                $msg->add_err(msg_id::TYPE_CODE_ID_MISSING, [
                    msg_id::VAR_NAME => $this->dsp_id(),
                    msg_id::VAR_CLASS_NAME => $this::class
                ]);
            }
        }
        */
        return $msg->is_ok();
    }


    /*
     * debug
     */

    /**
     * @return string with the unique database id mainly for child dsp_id() functions
     */
    function dsp_id(): string
    {

        return $this->name . '/' . $this->get_code_id() . parent::dsp_id();
    }

}
