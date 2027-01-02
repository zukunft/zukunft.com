<?php

/*

    model/log/change_log.php - object to save the user changes in the database in a format, so that it can fast be displayed to the user
    ------------------------

    $cng is the suggested var name

    for reading the user changes from the database and forwarding them to
    the API and frontend model/log/changeLog* should be used

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this word object
    - construct and map: including the mapping of the db row to this word object
    - cast:              create an api object and set the vars from an api json
    - load:              database access object (DAO) functions
    - save:              manage to update the database
    - sql write:         sql statement creation to write to the database
    - sql write fields:  field list for writing to the database
    - display:           internal support functions for debugging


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

    Copyright (c) 1995-2025 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

/*

Rules:
Never change a ID
never delete a word

Every user has its sandbox, means a list of all his changes


The normal word table contain the value, word, formula, verb or links that is used by most users
for each normal table there is an overwrite table with the user changes/overwrites
maybe for each huge table is also a log table with the hist of the user changes

TODO Prio 2
        cache table, field and action id to speed up, because this will never change
        auto archive the log if the number of changes gets too big
        only log the changes of this pod and used the pod distribution table to get changes from other pods

TODO Prio 3    if change table gets too big, rename the table to "_up_to_YYYY_MM_DD_HH:MM:SS.000"
        after that create a new table and start numbering from zero

TODO Prio 2    rename to change_base

*/

namespace Zukunft\ZukunftCom\main\php\cfg\log;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_HELPER . 'db_object_seq_id_user.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'type_object.php';
//include_once paths::MODEL_COMPONENT . 'component.php';
//include_once paths::MODEL_COMPONENT . 'component_link.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
//include_once paths::MODEL_FORMULA . 'formula.php';
//include_once paths::MODEL_FORMULA . 'formula_db.php';
//include_once paths::MODEL_FORMULA . 'formula_link.php';
//include_once paths::MODEL_SANDBOX . 'sandbox_link.php';
//include_once paths::MODEL_REF . 'ref.php';
include_once paths::MODEL_REF . 'ref_db.php';
//include_once paths::MODEL_REF . 'source.php';
//include_once paths::MODEL_REF . 'source_db.php';
//include_once paths::MODEL_VERB . 'verb.php';
//include_once paths::MODEL_USER . 'user.php';
//include_once paths::MODEL_USER . 'user_db.php';
//include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::MODEL_VALUE . 'value.php';
//include_once paths::MODEL_VALUE . 'value_db.php';
//include_once paths::MODEL_VALUE . 'value_base.php';
//include_once paths::MODEL_VERB . 'verb_db.php';
//include_once paths::MODEL_VIEW . 'view.php';
//include_once paths::MODEL_VIEW . 'term_view.php';
//include_once paths::MODEL_WORD . 'word.php';
//include_once paths::MODEL_WORD . 'word_db.php';
//include_once paths::MODEL_WORD . 'triple.php';
//include_once paths::MODEL_WORD . 'triple_db.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_CONST_FIELDS . 'word_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'triple_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'source_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'ref_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'component_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'formula_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'value_fields.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id_user;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_db;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_db;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_db;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_db;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_db;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use DateTime;
use DateTimeInterface;
use Exception;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;

class change_log extends db_object_seq_id_user
{

    /*
     * database link
     */

    // change log database and JSON object field names
    const string FLD_ID_COM = 'the prime key to identify the change';
    const string FLD_ID = 'change_id';
    const string FLD_TIME_COM = 'time when the user has confirmed the change';
    const string FLD_TIME = 'change_time';
    const string FLD_USER_COM = 'reference to the user who has done the change';
    const string FLD_ACTION_COM = 'the crud action';
    const string FLD_ACTION = 'change_action_id';
    const string FLD_ROW_ID_COM = 'the prime id in the table with the change';
    const string FLD_ROW_ID = 'row_id';

    // sql table comments
    const string TBL_COMMENT = 'to log all changes done by any user on all tables except value and link changes';

    // field lists for the sql table creation that are used for all change logs (incl. value and link changes)
    const array FLD_LST_KEY = array(
        [self::FLD_ID, sql_field_type::KEY_INT, sql_field_default::NOT_NULL, sql::INDEX, '', self::FLD_ID_COM],
        [self::FLD_TIME, sql_field_type::TIME, sql_field_default::TIME_NOT_NULL, sql::INDEX, '', self::FLD_TIME_COM],
        [user_db::FLD_ID, sql_field_type::INT, sql_field_default::NOT_NULL, sql::INDEX, user::class, self::FLD_USER_COM],
        [self::FLD_ACTION, sql_field_type::INT_SMALL, sql_field_default::NOT_NULL, '', change_action::class, self::FLD_ACTION_COM],
    );
    // field list to log the actual change that is overwritten by the child object e.g. for named, value and link tables
    const array FLD_LST_CHANGE = array();
    // field list to identify the database row in the table that has been changed
    const array FLD_LST_ROW_ID = array(
        [self::FLD_ROW_ID, sql_field_type::INT, sql_field_default::NULL, '', '', self::FLD_ROW_ID_COM],
    );

    // list of classes that store change log entries except log link because logging a link is too different
    const array LOG_CLASSES = [
        change::class,
        changes_norm::class,
        changes_big::class,
        change_values_prime::class,
        change_values_norm::class,
        change_values_big::class,
        change_values_time_prime::class,
        change_values_time_norm::class,
        change_values_time_big::class,
        change_values_text_prime::class,
        change_values_text_norm::class,
        change_values_text_big::class,
        change_values_geo_prime::class,
        change_values_geo_norm::class,
        change_values_geo_big::class,
    ];


    /*
     * object vars
     */

    protected ?int $action_id = null;      // database id for the action text
    public ?int $table_id = null;          // database id for the table text
    protected ?int $field_id = null;       // database id for the field text
    public int|string|null $row_id = null; // the reference id of the row in the database table
    // the name of the changed object (the row id resolved e.g. to the word name), not read from the
    // change log itself but set by change_log_list::load_changed_objects for a change log that spans
    // objects, so that the frontend can name the changed object; null if not (yet) resolved
    public ?string $row_name = null;
    // the value that each other user has set for the changed field, keyed by the user name, set by
    // the same function and empty if no other user has an own value for the field
    public array $other_values = [];

    protected DateTime $change_time;       // the date and time of the change


    /*
     * construct and map
     */

    /**
     * always set the user because a change log list is always user-specific
     * @param user|null $usr the user who requested to see the log entries
     */
    function __construct(?user $usr)
    {
        parent::__construct($usr);
        $this->change_time = new DateTime();
    }

    /**
     * the user of a change row is its author, which the child mapper sets, never the viewer that the parent checks
     *
     * @param array|null $db_row with the data directly from the database
     * @param user_message $msg an earlier error stops the mapping before the id is set
     * @param string $id_fld the name of the id field as set in the child class
     * @return bool $msg->is_ok(), so that a child mapper continues with if ($result)
     */
    function row_mapper(?array $db_row, user_message $msg, string $id_fld = ''): bool
    {
        $row_ex_author = $db_row;
        if ($db_row != null) {
            unset($row_ex_author[user_db::FLD_ID]);
        }
        $result = parent::row_mapper($row_ex_author, $msg, $id_fld);
        return $result;
    }


    /*
     * set and get
     */

    /**
     * set the action of this change log object and to add a new action to the database if needed
     * @param string $action_name the name of the new action
     * @param user_message $msg to report a change log action that cannot be added
     * @return bool true if a new action has been added to the database
     */
    function set_action(string $action_name, user_message $msg): bool
    {
        global $sys;

        $db_changed = false;
        $this->action_id = $sys->typ_lst->cng_act->id($action_name);
        if ($this->action_id <= 0) {
            $this->add_action($action_name, $msg);
            if ($this->action_id <= 0) {
                log_err("Cannot add action name " . $action_name);
            } else {
                $act = new type_object($action_name, $action_name, '', $this->action_id);
                $sys->typ_lst->cng_act->add($act);
                $db_changed = true;
            }
        }
        return $db_changed;
    }

    /**
     * get the action name base on the action_id
     * @return string
     */
    function action(): string
    {
        global $sys;
        return $sys->typ_lst->cng_act->name($this->action_id);
    }

    /**
     * set the table of this change log object by the class name
     * @param string $class the class name
     * @param user_message $msg to report a change log table that cannot be added
     * @param bool $usr_only true to use the user table prefix
     * @return bool true if the table/class is part of the log table
     */
    function set_class(string $class, user_message $msg, bool $usr_only = false): bool
    {
        $lib = new library();
        $name = $lib->class_to_table($class);
        if ($usr_only) {
            $db_changed = $this->set_table(sql_db::TBL_USER_PREFIX . $name, $msg);
        } else {
            $db_changed = $this->set_table($name, $msg);
        }
        return $db_changed;
    }

    /**
     * set the table of this change log object and to add a new table to the database if needed
     * @param string $table_name the name of the new table
     * @param user_message $msg to report a change log table that cannot be added
     * @return bool true if a new table has been added to the database
     */
    function set_table(string $table_name, user_message $msg): bool
    {
        global $sys;

        $db_changed = false;
        $this->table_id = $sys->typ_lst->cng_tbl->id($table_name);
        if ($this->table_id <= 0) {
            if ($this->add_table($msg, $table_name)) {
                $tbl = new type_object($table_name, $table_name, '', $this->table_id);
                $sys->typ_lst->cng_tbl->add($tbl);
                $db_changed = true;
            } else {
                log_err("Cannot add table name " . $table_name);
            }
        }
        return $db_changed;
    }

    /**
     * get the table name base on the table_id
     * @return string
     */
    function table(): string
    {
        global $sys;
        return $sys->typ_lst->cng_tbl->name($this->table_id);
    }

    /**
     * set the field of this change log object and to add a new field to the database if needed
     * @param string $field_name the name of the new field
     * @param user_message $msg to report a change log field that cannot be added
     * @param sql_db|null $given_db_con the name of the new field
     * @return bool true if a new table has been added to the database
     */
    function set_field(string $field_name, user_message $msg, ?sql_db $given_db_con = null): bool
    {
        global $sys;
        global $db_con;

        $used_db_con = $db_con;
        if ($given_db_con != null) {
            $used_db_con = $given_db_con;
        }

        $db_changed = false;
        if ($this->table_id > 0) {
            $this->field_id = $sys->typ_lst->cng_fld->id($this->table_id . $field_name);
            if ($this->field_id <= 0) {
                if ($used_db_con->connected()) {
                    $this->add_field($msg, $field_name, $this->table_id);
                    if ($this->field_id <= 0) {
                        log_err("Cannot add field name " . $field_name);
                    } else {
                        $tbl = new change_field(
                            $this->table_id . $field_name,
                            $this->table_id . $field_name,
                            $field_name,
                            $this->field_id);
                        // the table of a change log row is taken from here (docs/llm/architecture.md)
                        $tbl->tbl_id = $this->table_id;
                        $sys->typ_lst->cng_fld->add($tbl);
                        $db_changed = true;
                    }
                } else {
                    log_err('Cannot add field name "' . $field_name . '" for table id ' . $this->table_id . '. Probably field needs to be added to the src/main/resources/db_code_links/change_fields.csv');
                }
            }
        } else {
            log_err('Table not yet set when trying to set the field ' . $field_name);
        }
        return $db_changed;
    }

    /**
     * set the table of this change log row to the table of its preloaded change field, because the change field id
     * is unique including the table (docs/llm/architecture.md); called by the row mappers after the field id is set
     *
     * @param user_message $msg to report a change field that is not preloaded with its table
     * @return void
     */
    protected function set_table_by_field(user_message $msg): void
    {
        global $sys;
        $fld = $sys->typ_lst->cng_fld->get($this->field_id);
        if ($fld instanceof change_field and $fld->tbl_id > 0) {
            $this->table_id = $fld->tbl_id;
        } else {
            // never the table that the loading object has set before; the preload is complete, so this is a program error
            $this->table_id = null;
            log_err_msg('the change field ' . $this->field_id . ' of a change log row is not preloaded with its table', $msg);
        }
    }

    /**
     * get the field name base on the field_id
     * @return string
     */
    function field(): string
    {
        global $sys;

        $lib = new library();

        $field_key = $sys->typ_lst->cng_fld->name($this->field_id);
        return $lib->str_right_of_or_all($field_key, $this->table_id);
    }

    function set_time(DateTime $time): void
    {
        $this->change_time = $time;
    }

    function set_time_str(string $time_str): void
    {
        global $debug;
        try {
            log_debug('Convert ' . $time_str . ' to time');
            $this->set_time((new DateTime($time_str)));
            log_debug('Converted ' . $time_str . ' to time');
        } catch (Exception $e) {
            log_err('Cannot convert ' . $time_str . ' to time');
        }
    }

    function time(): DateTime
    {
        return $this->change_time;
    }


    /*
     * sql create
     */

    /**
     * the sql statements to create a change log table
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the table
     */
    function sql_table(sql_creator $sc): string
    {
        return $this->sql_creator($sc, 0);
    }


    /**
     * the sql statements to create all indices for a change log table
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the indices of the change log tables
     */
    function sql_index(sql_creator $sc): string
    {
        return $this->sql_creator($sc, 1);
    }

    /**
     * the sql statements to create all foreign keys for a change log table
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the foreign keys of a change log table
     */
    function sql_foreign_key(sql_creator $sc): string
    {
        return $this->sql_creator($sc, 2);
    }

    /**
     * the sql statements to create either
     * all tables ($pos = 0),
     * the indices ($pos = 1)
     * or the foreign keys ($pos = 2)
     * used to store values in the database
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the table
     */
    protected function sql_creator(sql_creator $sc, int $pos): string
    {

        $sql_array = $this->sql_one_type(
            $sc,
            $this::FLD_LST_ROW_ID,
            '', ''
        );
        return $sql_array[$pos];
    }

    /**
     * create the sql statements for one or a set of change tables
     * e.g. for bigint or text row id
     *
     * @param sql_creator $sc
     * @param array $fld_row_id the parameters for the value field e.g. for a numeric field, text, time or geo
     * @param string $ext_type the additional table extension for the field type
     * @param string $type_name the name of the value type
     * @return array the sql statements to create the tables, indices and foreign keys
     */
    protected function sql_one_type(
        sql_creator $sc,
        array       $fld_row_id,
        string      $ext_type = '',
        string      $type_name = ''): array
    {
        $lib = new library();
        $type_name .= ' ' . $lib->class_to_name($this::class);

        $sql = $sc->sql_separator();
        $sql_index = $sc->sql_separator();
        $sql_foreign = $sc->sql_separator();

        $sc->set_class($this::class, new sql_type_list(), $ext_type);
        $fields = array_merge($this::FLD_LST_KEY, $fld_row_id, $this::FLD_LST_CHANGE);
        $sql .= $sc->table_create($fields, $type_name, $this::TBL_COMMENT, $this::class);
        $sql_index .= $sc->index_create($fields);
        $sql_foreign .= $sc->foreign_key_create($fields);

        return [$sql, $sql_index, $sql_foreign];
    }


    /*
     * init
     */

    /**
     * create the change log references (tables, fields and actions)
     * needed for this program version
     * @return bool true if a new database entry has been added
     */
    function create_log_references(sql_db $db_con, user_message $msg): bool
    {
        $db_changed = false;
        foreach (change_action::ACTION_LIST as $action_name) {
            if ($this->set_action($action_name, $msg)) {
                $db_changed = true;
            }
        }
        foreach (change_table_list::TABLE_LIST as $table_name) {
            if ($this->set_table($table_name, $msg)) {
                $db_changed = true;
            }
            if ($table_name == change_tables::USER) {
                $db_con->set_class(user::class);
                $usr_fld_lst = array_diff(user_db::FLD_NAMES, user_db::FLD_NAMES_HELPER);
                foreach ($usr_fld_lst as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::WORD) {
                $db_con->set_class(word::class);
                foreach (word_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::WORD_USR) {
                $db_con->set_class(word::class, true);
                foreach (word_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::VERB) {
                $db_con->set_class(verb::class);
                foreach (verb_db::FLD_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::TRIPLE) {
                $db_con->set_class(triple::class);
                foreach (triple_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::TRIPLE_USR) {
                $db_con->set_class(triple::class, true);
                foreach (triple_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::VALUE) {
                $db_con->set_class(value::class);
                foreach (value_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::VALUE_USR) {
                $db_con->set_class(value::class, true);
                foreach (value_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::FORMULA) {
                $db_con->set_class(formula::class);
                foreach (formula_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::FORMULA_USR) {
                $db_con->set_class(formula::class, true);
                foreach (formula_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::FORMULA_LINK) {
                $db_con->set_class(formula_link::class);
                foreach (formula_link::ALL_SANDBOX_FLD_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::FORMULA_LINK_USR) {
                $db_con->set_class(formula_link::class, true);
                foreach (formula_link::ALL_SANDBOX_FLD_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::VIEW) {
                $db_con->set_class(view::class);
                foreach (view_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::VIEW_USR) {
                $db_con->set_class(view::class, true);
                foreach (view_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::VIEW_TERM_LINK) {
                $db_con->set_class(term_view::class);
                foreach (term_view::FLD_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::VIEW_COMPONENT) {
                $db_con->set_class(component::class);
                foreach (component_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::VIEW_COMPONENT_USR) {
                $db_con->set_class(component::class, true);
                foreach (component_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::VIEW_LINK) {
                $db_con->set_class(component_link::class);
                foreach (component_link::ALL_SANDBOX_FLD_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::VIEW_LINK_USR) {
                $db_con->set_class(component_link::class, true);
                foreach (component_link::ALL_SANDBOX_FLD_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::REF) {
                $db_con->set_class(ref::class);
                foreach (ref_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::REF_USR) {
                $db_con->set_class(ref::class, true);
                foreach (ref_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::SOURCE) {
                $db_con->set_class(source::class);
                foreach (source_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::SOURCE_USR) {
                $db_con->set_class(source::class, true);
                foreach (source_fields::ALL_NAMES as $field_name) {
                    if ($this->set_field($field_name, $msg, $db_con)) {
                        $db_changed = true;
                    }
                }
            } elseif ($table_name == change_tables::VALUE_LINK) {
                // the value links have no class any more, so their fields come only from change_fields.csv,
                // which is kept to show the old change log entries (change_log_link_list)
                log_debug('no log fields of the class for the table ' . $table_name);
            } else {
                $sys_usr = new user();
                $sys_usr->id = users::SYSTEM_ID;
                $sys_usr->name = users::SYSTEM_NAME;
                log_warning('Log field settings for table ' . $table_name . ' are missing',
                    '', '', '', $sys_usr, $db_con);
            }
        }
        return $db_changed;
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
        $vars = [];
        // the change id keeps the write order in the frontend display when several
        // changes share the same second (see change_log_list::sort_by_time_and_what)
        $vars[json_fields::ID] = $this->id();
        if ($this->get_user() != null) {
            $vars[json_fields::USR] = $this->get_user()->api_json_array_core($typ_lst, $msg, $usr);
        }
        $vars[json_fields::ACTION_ID] = $this->action_id;
        $vars[json_fields::TABLE_ID] = $this->table_id;
        $vars[json_fields::FIELD_ID] = $this->field_id;
        $vars[json_fields::ROW_ID] = $this->row_id;
        // only sent if the changed object has been named (see change_log_list::load_changed_objects), so
        // that a change log of one object does not repeat the object name in every entry
        if ($this->row_name != null) {
            $vars[json_fields::ROW_NAME] = $this->row_name;
        }
        // only sent if another user has an own value for the changed field, so that a change log
        // without any other user does not send an empty entry per change
        if ($this->other_values != []) {
            $vars[json_fields::OTHER_VALUES] = $this->other_values;
        }
        $vars[json_fields::CHANGE_TIME] = $this->time()->format(DateTimeInterface::ATOM);

        return $vars;
    }


    /*
     * load
     */

    /**
     * load the last change of given user
     * @return bool true is a change is found
     */
    function load_by_field_row(
        string          $class,
        user_message    $msg,
        string          $fld = '',
        int|string|null $id = null,
        bool            $usr_only = false
    ): bool
    {
        global $db_con;

        $result = false;

        $db_con->set_class($class, $usr_only);
        // TODO Prio 1 review: maybe the table for the log should never be the user table because from the user point of view the change is always done on the original table
        $this->set_class($class, $msg, $usr_only);
        $this->set_field($fld, $msg);
        $qp = $this->load_sql_by_field_row($db_con->sql_creator(), $this->field_id, $id);
        $db_row = $db_con->get1($qp, $msg);

        // a change of a user sandbox row is logged to the user overlay table (e.g. user_words),
        // so unless the user table is requested anyway also check the user table and use the
        // newer of the two changes, because the last change of the field can be in either table
        if (!$usr_only and $this->has_user_table($class)) {
            $this->set_class($class, $msg, true);
            $this->set_field($fld, $msg);
            $qp_usr = $this->load_sql_by_field_row($db_con->sql_creator(), $this->field_id, $id);
            $db_row = $this->newer_row($db_row, $db_con->get1($qp_usr, $msg));
        }

        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->row_mapper($db_row, $msg);
            $result = true;
        }

        return $result;
    }

    /**
     * @param string $class the class name including the namespace
     * @return bool true if the class has a user sandbox (overlay) table registered in the change
     *              table list, e.g. user_words for a word; checked without auto-adding the table
     */
    private function has_user_table(string $class): bool
    {
        global $sys;
        $lib = new library();
        $usr_tbl = sql_db::TBL_USER_PREFIX . $lib->class_to_table($class);
        return $sys->typ_lst->cng_tbl->id($usr_tbl, false) > 0;
    }

    /**
     * @param array|null $std_row the last matching change of the standard table or null
     * @param array|null $usr_row the last matching change of the user overlay table or null
     * @return array|null the newer of the two change rows (by the sequential change id) or null
     */
    private function newer_row(?array $std_row, ?array $usr_row): ?array
    {
        $result = $std_row;
        if ($usr_row != null) {
            if ($std_row == null) {
                $result = $usr_row;
            } elseif (($usr_row[self::FLD_ID] ?? 0) > ($std_row[self::FLD_ID] ?? 0)) {
                $result = $usr_row;
            }
        }
        return $result;
    }

    /**
     * create the SQL statement to retrieve the parameters of the change log by field and row id
     *
     * @param sql_creator $sc with the target db_type set
     * @param int|null $field_id the database id of the database field (and table) of the changes that the user wants to see
     * @param int|string|null $row_id the database id of the row of the changes, for a value the group id which is a string for a norm or big group
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_field_row(sql_creator $sc, ?int $field_id = null, int|string|null $row_id = null): sql_par
    {
        $lib = new library();
        $qp = $this->load_sql($sc, 'field_row');
        // e.g. the prime, norm and big value change classes share the query base name but not the table,
        // so the name is set from the class to keep one prepared statement name per table
        $qp->name = $lib->class_to_name($this::class) . sql::NAME_SEP . sql::NAME_BY . sql::NAME_SEP . 'field_row';
        $sc->set_name($qp->name);
        if ($field_id != null) {
            $sc->add_where(change::FLD_FIELD_ID, $field_id);
        }
        if ($row_id != null) {
            $sc->add_where($this::FLD_ROW_ID, $row_id);
        }
        // TODO Prio 2 check!
        //$fields[] = user_db::FLD_ID;
        $sc->set_page();
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }


    /*
     * modify
     */

    /**
     * to save database space, the table name is saved as a reference id in the log table
     * @param user_message $msg to report a reference row that cannot be added
     * @param string $table_name the name of the table to add
     * @return bool true if the reference row has been written
     */
    protected function add_table(
        user_message $msg,
        string       $table_name = ''
    ): bool
    {
        // a local message, because the is_ok() verdict below must judge only this insert: with a
        // shared message an error that the caller collected earlier would make the setter log
        // "Cannot add ..." for a reference row that was written fine; a real failure is merged;
        // with the user of the caller, because the save of the reference row checks the right of the user
        $add_msg = new user_message($msg->usr);
        // check parameter
        if ($table_name == "") {
            log_err("missing table name", "user_log->set_table");
        }

        $tbl = new change_table();
        $tbl->load_by_code_id($table_name, $add_msg);
        if (!$tbl->has_db_id()) {
            $tbl->load_by_name($table_name, $add_msg);
            if (!$tbl->has_db_id()) {
                $tbl->name = $table_name;
                $tbl->code_id = $table_name;
                // do not try to log the adding of a table because the can lead to an endless loop
                $tbl->save($add_msg, [sql_type::NO_LOG]);
            }
        }
        if ($tbl->id > 0) {
            $this->table_id = $tbl->id;
        } else {
            log_fatal_db(
                "Insert to change log failed due to table id failure.",
                "user_log->add");
        }

        $msg->merge($add_msg);
        return $add_msg->is_ok();
    }

    /**
     * save the field name as a reference id in the log table
     * @param user_message $msg to report a reference row that cannot be added
     * @param string $field_name the name of the field to add
     * @param int $tbl_id the id of the table the field belongs to
     * @return bool true if the reference row has been written
     */
    protected function add_field(
        user_message $msg,
        string       $field_name = '',
        int          $tbl_id = 0
    ): bool
    {
        // a local message, because the is_ok() verdict below must judge only this insert: with a
        // shared message an error that the caller collected earlier would make the setter log
        // "Cannot add ..." for a reference row that was written fine; a real failure is merged;
        // with the user of the caller, because the save of the reference row checks the right of the user
        $add_msg = new user_message($msg->usr);
        // check parameter
        if ($tbl_id <= 0) {
            log_err("missing table_id", "user_log->set_field");
        }
        if ($field_name == "") {
            log_err("missing field name", "user_log->set_field");
        }

        $fld = new change_field();
        $fld->load_by_name_and_table_id($field_name, $tbl_id, $add_msg);
        if (!$fld->has_db_id()) {
            $fld->tbl_id = $tbl_id;
            $fld->name = $field_name;
            $fld->code_id = $tbl_id . $field_name;
            // do not try to log the adding of a field because the can lead to an endless loop
            $fld->save($add_msg, [sql_type::NO_LOG]);
        }
        if ($fld->id > 0) {
            $this->field_id = $fld->id;
        } else {
            log_fatal("Insert to change log failed due to field id failure.", "user_log->add");
        }

        $msg->merge($add_msg);
        return $add_msg->is_ok();
    }

    /**
     * save the action name as a reference id in the log table
     * @param string $action_name the name of the action to add
     * @param user_message $msg to report a reference row that cannot be added
     * @return void
     */
    protected function add_action(
        string       $action_name,
        user_message $msg
    ): void
    {
        global $sys;

        // a local message, because the is_ok() verdict below must judge only this insert: with a
        // shared message an error that the caller collected earlier would make the setter log
        // "Cannot add ..." for a reference row that was written fine; a real failure is merged;
        // with the user of the caller, because the save of the reference row checks the right of the user
        $add_msg = new user_message($msg->usr);

        // if e.g. the action is "add" the reference 1 is saved in the log table to save space
        $act = new change_action();
        $act->load_by_name($action_name, $add_msg);
        $action_id = $act->id();

        // add new action name if needed
        if ($action_id <= 0) {
            $act = new change_action();
            $act->name = $action_name;
            $act->code_id = $action_name;
            // do not try to log the adding of a change action because the can lead to an endless loop
            $act->save($add_msg, [sql_type::NO_LOG]);
            $action_id = $act->id;
        }
        if ($action_id > 0) {
            $this->action_id = $action_id;
        } else {
            log_fatal("Insert to change log failed due to action id failure.", "user_log->set_action");
        }

        $msg->merge($add_msg);
    }


    /**
     * display the last change related to one object (word, formula, value, verb, ...)
     * mainly used for testing
     * must be overwritten by the named or link user log child class
     * TODO Prio 2 if changes on table values are requested include also the table "user_values"
     * @param user_message $msg to collect any problem while loading and mapping the last change
     * @param bool $ex_time true to exclude the change time from the returned text
     * @return string the human-readable text of the last change
     */
    function dsp_last(user_message $msg, bool $ex_time = false): string
    {
        $err_txt = 'Error: either the named or link user log function should be used';
        log_err_msg($err_txt, $msg);
        return $err_txt;
    }

    // add the row id to an existing log entry
    // e.g. because the row id is known after the adding of the real record,
    // but the log entry has been created upfront to make sure that logging is complete
    function add_ref($row_id): bool
    {
        return true;
    }

    function use_type_id(): bool
    {
        log_err('use_type_id not overwritten by ' . $this::class);
        return false;
    }


    /*
     * sql write
     */

    /**
     * create the sql statement to add a log entry to the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param string $ext the name extension that should be used
     * @param string $val_tbl name of the table to select the values to insert
     * @param string $add_fld name of the database key field e.g. type_id
     * @param string $row_fld name of the database id field e.g. _group_id
     * @param string $par_name name of the database name parameter field e.g. type_name
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert_log(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list(),
        string        $ext = '',
        string        $val_tbl = '',
        string        $add_fld = '',
        string        $row_fld = '',
        string        $par_name = ''
    ): sql_par
    {
        if ($this::class == change_link::class) {
            return $this->sql_insert_link($sc, $sc_par_lst, $msg);
        } else {
            // clone the sql parameter list to avoid changing the given list
            $sc_par_lst_used = clone $sc_par_lst;
            // set the sql query type
            $sc_par_lst_used->add($this->sql_type());
            $sc_par_lst_used->add($this->sql_sub_type());
            // do not use the user extension for the change table name
            $sc_par_lst_chg = $sc_par_lst_used->remove(sql_type::USER);
            $qp = $sc->sql_par($this::class, $sc_par_lst_chg);
            $sc->set_class($this::class, $sc_par_lst_chg);
            // TODO Prio 2 review temp solution to make query name unique
            if ($sc_par_lst_used->is_list_tbl()) {
                $lib = new library();
                $qp->name = $lib->class_to_name($this::class) . $ext;
            }

            // TODO Prio 3 activate if needed
            /*
            $name_ext = '';
            if ($this->action() == change_actions::ADD) {
                $name_ext .= $sc::SEP . $sc::LOG . $sc::SEP . $sc::ADD;
            } elseif ($this->action() == change_actions::UPDATE) {
                $name_ext .= $sc::SEP . $sc::LOG . $sc::SEP . $sc::UPDATE;
            } elseif ($this->action() == change_actions::DELETE) {
                $name_ext .= $sc::SEP . $sc::LOG . $sc::SEP . $sc::DELETE;
            }
            if ($this->use_type_id()) {
                $name_ext .= $sc::SEP . $sc::ID;
            }
            if ($name_ext != '') {
                $qp->name .= $name_ext;
            }
            */

            $sc->set_name($qp->name);
            $qp->sql = $sc->create_sql_insert(
                $this->db_field_values_types(
                    $sc, $sc_par_lst_used), $sc_par_lst_used, true, $val_tbl, $add_fld, $row_fld, '', $par_name);
            $qp->par = $this->db_values();

            return $qp;
        }
    }

    /**
     * @return sql_type the sql type of the change e.g. if a value is changes it returns sql_type::UPDATE
     *                  is in most cases overwritten by the child object
     */
    function sql_type(): sql_type
    {
        return sql_type::INSERT;
    }

    /**
     * @return sql_type an addition sql type for the change e.g. if the phrase type is changed REF is added
     *                  is in most cases overwritten by the child object
     */
    function sql_sub_type(): sql_type
    {
        return sql_type::NULL;
    }

    /**
     * dummy function overwritten by the child object
     * @param sql_creator $sc
     * @param sql_type_list $sc_par_lst of parameters for the sql creation
     * @param user_message $msg to collect the messages
     * @param sandbox_link|null $sbx
     * @return sql_par
     */
    function sql_insert_link(
        sql_creator   $sc,
        sql_type_list $sc_par_lst,
        user_message  $msg,
        ?sandbox_link $sbx = null
    ): sql_par
    {
        log_missing_overwrite_warning('sql_insert_link', $this::class);
        return new sql_par($this::class);
    }


    /*
     * sql write fields
     */

    /**
     * get a list of all database fields
     * this is just the db fields that are always used e.g. to log the changes
     * list must be corresponding to the db_values fields
     *
     * @param sql_creator $sc the sql creation script with preset parameters
     * @param sql_type_list $sc_par_lst the internal parameters to create the sql
     * @param sql_par_type $val_typ the type of the value field
     * @return sql_par_field_list list of the database field names
     */
    function db_field_values_types(
        sql_creator   $sc,
        sql_type_list $sc_par_lst,
        sql_par_type  $val_typ = sql_par_type::FLOAT
    ): sql_par_field_list
    {
        $fvt_lst = new sql_par_field_list();
        if ($sc_par_lst->has_requesting_user()) {
            $fvt_lst->add_field(user_db::FLD_ID, $this->get_user()->id, db_object_seq_id::FLD_ID_SQL_TYP,
                null, sql::PAR_PREFIX . sql::FLD_LOG_REQ_USER);
        } else {
            $fvt_lst->add_field(user_db::FLD_ID, $this->get_user()->id, db_object_seq_id::FLD_ID_SQL_TYP);
        }
        $fvt_lst->add_field(change_action::FLD_ID, $this->action_id, type_object::FLD_ID_SQL_TYP);
        if ($this->field_id != null) {
            $fvt_lst->add_field(change_field::FLD_ID, $this->field_id, type_object::FLD_ID_SQL_TYP);
        }

        return $fvt_lst;
    }

    /*
     * save
     */

    /**
     * log a user change of a word, value or formula
     * @param user_message $msg ok or the error message for the user with the suggested solution
     * @return true if the change has been logged successfully
     */
    function add(user_message $msg): bool
    {
        log_debug($this->dsp_id());

        global $db_con;

        $db_type = $db_con->get_class();
        $sc = $db_con->sql_creator();
        $qp = $this->sql_insert_log($sc, $msg);
        if ($qp->name == 'change_values_prime_insert') {
            if (count($qp->par) > 5) {
                log_debug('');
                $qp = $this->sql_insert_log($sc, $msg);
            }
        }
        $log_id = 0;
        if ($db_con->insert($qp, 'log change', $msg)) {
            $log_id = $msg->get_row_id();
        }

        if ($log_id <= 0) {
            // write the error message in steps to get at least some message if the parameters has caused the error
            if ($this->get_user() == null) {
                log_fatal("Insert to change log failed.", "user_log->add", 'Insert to change log failed', (new Exception)->getTraceAsString());
            } else {
                log_fatal("Insert to change log failed with (" . $this->get_user()->dsp_id() . "," . $this->action() . "," . $this->table() . "," . $this->field() . ")", "user_log->add");
                log_fatal("Insert to change log failed with (" . $this->get_user()->dsp_id() . "," . $this->action() . "," . $this->table() . "," . $this->field() . "," . $this->old_value . "," . $this->new_value . "," . $this->row_id . ")", "user_log->add");
            }
            $result = False;
        } else {
            $this->id = $log_id;
            // restore the type before saving the log
            $db_con->set_class($db_type);
            $result = True;
        }

        return $result;
    }


    /*
     * sql write fields
     */

    /**
     * get a list of all database fields
     * list must be corresponding to the db_values fields
     * TODO Prio 2 deprecate
     *
     * @return array list of the database field names
     */
    function db_fields(): array
    {
        $sql_fields = array();
        $sql_fields[] = user_db::FLD_ID;
        $sql_fields[] = change_action::FLD_ID;
        $sql_fields[] = change_field::FLD_ID;

        return $sql_fields;
    }

    /**
     * get a list of database field values that have been updated
     *
     * @return array list of the database field values
     */
    function db_values(): array
    {
        $sql_values = array();
        $sql_values[] = $this->get_user()->id;
        $sql_values[] = $this->action_id;
        $sql_values[] = $this->field_id;

        return $sql_values;
    }


    /*
     * debug
     */

    /**
     * @return string with the unique database id mainly for child dsp_id() functions
     */
    function dsp_id(): string
    {

        $result = 'log ' . $this->action() . ' ';
        $result .= $this->table() . ',' . $this->field();
        $result .= ' db row ' . $this->row_id;
        $result .= ' at ' . $this->change_time->format(DateTimeInterface::ATOM);
        return $result;
    }

}