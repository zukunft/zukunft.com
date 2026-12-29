<?php

/*

    model/helper/type_list.php - the superclass for word, formula and view type lists
    --------------------------

    TODO Prio 2 base this list on ListOfIdObjects to avoid repeating e.g. of the is_empty function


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

namespace Zukunft\ZukunftCom\main\php\cfg\helper;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::API_OBJECT . 'api_message.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_COMPONENT . 'component_link_type.php';
//include_once paths::MODEL_COMPONENT . 'component_link_type_list.php';
include_once paths::MODEL_COMPONENT . 'component_type.php';
//include_once paths::MODEL_COMPONENT . 'component_type_list.php';
include_once paths::MODEL_COMPONENT . 'position_type.php';
//include_once paths::MODEL_COMPONENT . 'position_type_list.php';
include_once paths::MODEL_COMPONENT . 'view_style.php';
//include_once paths::MODEL_COMPONENT . 'view_style_list.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_par.php';
include_once paths::MODEL_ELEMENT . 'element_type.php';
//include_once paths::MODEL_ELEMENT . 'element_type_list.php';
include_once paths::MODEL_FORMULA . 'formula_link_type.php';
//include_once paths::MODEL_FORMULA . 'formula_link_type_list.php';
include_once paths::MODEL_FORMULA . 'formula_type.php';
//include_once paths::MODEL_FORMULA . 'formula_type_list.php';
include_once paths::MODEL_HELPER . 'db_cache_status.php';
//include_once paths::MODEL_HELPER . 'db_cache_status_list.php';
include_once paths::MODEL_HELPER . 'db_cache_type.php';
//include_once paths::MODEL_HELPER . 'db_cache_type_list.php';
include_once paths::MODEL_REF . 'ref_type.php';
//include_once paths::MODEL_REF . 'ref_type_list.php';
include_once paths::MODEL_REF . 'source_type.php';
//include_once paths::MODEL_REF . 'source_type_list.php';
include_once paths::MODEL_SYSTEM . 'job_status.php';
//include_once paths::MODEL_SYSTEM . 'job_status_list.php';
include_once paths::MODEL_SYSTEM . 'job_type.php';
//include_once paths::MODEL_SYSTEM . 'job_type_list.php';
include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LANGUAGE . 'language_form.php';
//include_once paths::MODEL_LANGUAGE . 'language_form_list.php';
//include_once paths::MODEL_LANGUAGE . 'language_list.php';
include_once paths::MODEL_LOG . 'change_action.php';
//include_once paths::MODEL_LOG . 'change_action_list.php';
include_once paths::MODEL_LOG . 'change_field.php';
//include_once paths::MODEL_LOG . 'change_field_list.php';
include_once paths::MODEL_LOG . 'change_table.php';
//include_once paths::MODEL_LOG . 'change_table_field.php';
//include_once paths::MODEL_LOG . 'change_table_list.php';
include_once paths::MODEL_PHRASE . 'phrase_type.php';
//include_once paths::MODEL_PHRASE . 'phrase_types.php';
//include_once paths::MODEL_REF . 'ref.php';
//include_once paths::MODEL_SANDBOX . 'protection_type.php';
//include_once paths::MODEL_SANDBOX . 'protection_type_list.php';
//include_once paths::MODEL_SANDBOX . 'share_type.php';
//include_once paths::MODEL_SANDBOX . 'share_type_list.php';
include_once paths::MODEL_SYSTEM . 'sys_log_function.php';
//include_once paths::MODEL_SYSTEM . 'sys_log_function_list.php';
include_once paths::MODEL_SYSTEM . 'sys_log_level.php';
//include_once paths::MODEL_SYSTEM . 'sys_log_level_list.php';
include_once paths::MODEL_SYSTEM . 'sys_log_status.php';
//include_once paths::MODEL_SYSTEM . 'sys_log_status_list.php';
//include_once paths::MODEL_SYSTEM . 'system_time_type_list.php';
include_once paths::MODEL_USER . 'user_profile.php';
//include_once paths::MODEL_USER . 'user_profile_list.php';
//include_once paths::MODEL_USER . 'user_type.php';
//include_once paths::MODEL_USER . 'user_type_list.php';
//include_once paths::MODEL_USER . 'user_status.php';
//include_once paths::MODEL_USER . 'user_status_list.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_VERB . 'verb_db.php';
//include_once paths::MODEL_VERB . 'verb_list.php';
//include_once paths::MODEL_VIEW . 'view.php';
include_once paths::MODEL_VIEW . 'view_link_type.php';
//include_once paths::MODEL_VIEW . 'view_link_type_list.php';
include_once paths::MODEL_VIEW . 'view_type.php';
//include_once paths::MODEL_VIEW . 'view_type_list.php';
include_once paths::MODEL_VIEW . 'view_relation_type.php';
//include_once paths::MODEL_VIEW . 'view_relation_type_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_USER . 'user_official_type.php';
include_once paths::MODEL_USER . 'user_type.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'sys_log_statuum.php';
include_once paths::SHARED_ENUM . 'user_statuum.php';
include_once paths::SHARED_HELPER . 'ListOfIdNamedCodeObjects.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
//include_once paths::SHARED_TYPES . 'protection_types.php';
//include_once paths::SHARED_TYPES . 'share_types.php';
//include_once paths::SHARED_TYPES . 'system_time_type.php';
//include_once paths::SHARED_TYPES . 'view_relation_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component_link_type;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link_type_list;
use Zukunft\ZukunftCom\main\php\cfg\component\component_type;
use Zukunft\ZukunftCom\main\php\cfg\component\component_type_list;
use Zukunft\ZukunftCom\main\php\cfg\component\position_type;
use Zukunft\ZukunftCom\main\php\cfg\component\position_type_list;
use Zukunft\ZukunftCom\main\php\cfg\component\view_style;
use Zukunft\ZukunftCom\main\php\cfg\component\view_style_list;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\element\element_type;
use Zukunft\ZukunftCom\main\php\cfg\element\element_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_status;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_status_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_type_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_type;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_type_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_type;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_type_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\protection_type;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\share_type;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status_list;
use Zukunft\ZukunftCom\main\php\cfg\system\job_type;
use Zukunft\ZukunftCom\main\php\cfg\system\job_type_list;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\language_form;
use Zukunft\ZukunftCom\main\php\cfg\language\language_form_list;
use Zukunft\ZukunftCom\main\php\cfg\language\language_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table_field;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_type;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_types;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\protection_type_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\share_type_list;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function_list;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_level;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_level_list;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status_list;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_type_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user_official_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user_type_list;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_link_type;
use Zukunft\ZukunftCom\main\php\cfg\view\view_link_type_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_type;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_type_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_type;
use Zukunft\ZukunftCom\main\php\cfg\view\view_type_list;
use Zukunft\ZukunftCom\main\php\api\api_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\enum\user_statuum;
use Zukunft\ZukunftCom\main\php\shared\helper\ListOfIdNamedCodeObjects;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;

class type_list extends ListOfIdNamedCodeObjects
{

    /*
     * database link
     */

    // database and export JSON object field names
    const string FLD_NAME = 'sys_log_function_name';
    const sql_field_type FLD_NAME_SQL_TYP = sql_field_type::NAME;

    // error return codes
    const int CODE_ID_NOT_FOUND = -1;

    // persevered type name and code id for unit and integration tests
    const string TEST_NAME = 'System Test Type Name';
    const string TEST_TYPE = 'System Test Type Code ID';


    /*
     * object vars
     */

    private bool $usr_can_add = false; // true if the user can add new types that does not yet have a code id


    /*
     * construct and map
     */

    /**
     * @param bool $usr_can_add true if some types might not yet have a code id
     * @param array $lst with the initial objects of this list
     */
    function __construct(bool $usr_can_add = false, array $lst = [])
    {
        parent::__construct($lst);
        $this->usr_can_add = $usr_can_add;
    }


    /*
     * set and get
     */

    /**
     * create a clone object of these list items with only the name set
     * @param string $name the name of the new type
     * @param Message $msg to collect the error e.g. if no matching object can be created due to an inconsistency in the code
     * @return type_object a new object of the type of this list with only the name set
     */
    private function get_new(string $name, Message $msg): type_object
    {
        if (!$this->is_empty()) {
            $typ = clone $this->lst()[0];
            $typ->reset();
            $typ->name = $name;
        } else {
            if ($this::class == change_action_list::class) {
                $typ = new change_action(null, $name);
            } elseif ($this::class == change_field_list::class) {
                $typ = new change_field(null, $name);
            } elseif ($this::class == sys_log_function_list::class) {
                $typ = new sys_log_function(null, $name);
            } else {
                $msg->add(msg_id::CLASS_LIST_UNEXPECTED, [
                    msg_id::VAR_CLASS_NAME => $this::class
                ]);
                $typ = new type_object(null, $name);
            }
        }
        return $typ;
    }


    /*
     * interface set and get
     */

    /**
     * get the type object with this name from the list
     * or a new type object with this name, which is not yet saved (see the TODO below)
     *
     * @param string $name the name of the type e.g. of an import
     * @param Message $msg to report a list class without a type object for a new type
     * @return type_object
     */
    function get_or_insert(string $name, Message $msg): type_object
    {
        $typ = $this->get_by_name($name);
        if ($typ == null) {
            $typ = $this->get_new($name, $msg);
            // TODO Prio 2 save the new type with its logged insert and update the types cache,
            //      once a caller needs it, because get_or_insert has no caller yet
        }
        return $typ;
    }

    function add(type_object|ref|view $item, bool $log = true): void
    {
        if ($item->id() <= 0) {
            if ($this::class == sys_log_level_list::class) {
                log_debug('Type id ' . $item->name . ' (' . $item::class . ' ' . $item->id() . ') is allowed only for ' . sys_log_level_list::class);
            } else {
                log_err('Type id ' . $item->name . ' (' . $item::class . ' ' . $item->id() . ') not expected');
            }
        } elseif ($item->get_code_id() == '' and !$this->usr_can_add) {
            if ($log) {
                log_err('Type code id for ' . $item->name . ' (' . $item::class . ' ' . $item->id() . ') cannot be empty');
            }
        } else {
            parent::add_obj($item);
        }
    }


    /*
     * load
     */

    /**
     * TODO Prio 1 check if the overwrites can be removed
     * adding the view component position types used for unit tests to the dummy list
     */
    function load_from_csv_resource(): void
    {
        $this->reset();
        // read the corresponding names and description from the internal config csv files
        $this->read_from_config_csv($this);
    }


    /*
     * database (dao) functions
     */

    /**
     * set the common part of the sql parameters to load all rows of one 'type of database type'
     *
     * a type is the link between one object and some predefined behaviour
     * a.g. a word like 'meter' has the type 'measure unit' which implies that
     * the result of meter divided by meter is a relative value which is e.g. in per cent
     *
     * a 'database type' is a group of types used for the same objects
     * e.g. a db_type is phrase_type or view type
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $class the class of the related object e.g. phrase_type or formula_type
     * @param string $query_name the name extension to make the query name unique
     * @param string $order_field set if the type list should e.g. be sorted by the name instead of the id
     * @return sql_par the sql statement with the parameters and the name
     */
    function load_sql(
        sql_creator $sc,
        string      $class,
        string      $query_name = sql::NAME_ALL,
        string      $order_field = ''
    ): sql_par
    {
        $lib = new library();
        if ($class == '') {
            $class= $this::class;
        }
        $db_type = $lib->class_to_name($class);
        $sc->set_class($class);
        $qp = new sql_par($db_type);
        $qp->name = $db_type . sql::NAME_SEP . $query_name;
        $sc->set_name($qp->name);
        // TODO Prio 1 use the object load_sql function overwrites
        if ($class == verb::class) {
            $sc->set_fields(verb_db::FLD_NAMES);
        } elseif ($class == ref_type::class) {
            $sc->set_fields(array(fields::FLD_DESCRIPTION, fields::FLD_CODE_ID, ref_type_list::FLD_URL));
        } elseif ($class == language::class) {
            $sc->set_fields(array(fields::FLD_DESCRIPTION, fields::FLD_CODE_ID, language::FLD_WIKI_CODE, language::FLD_LOCAL_NAME, fields::FLD_USAGE));
        } elseif ($class == change_field::class) {
            $sc->set_fields(array(fields::FLD_DESCRIPTION, fields::FLD_CODE_ID, change_field::FLD_TABLE));
        } else {
            $sc->set_fields(array(fields::FLD_DESCRIPTION, fields::FLD_CODE_ID));
        }
        if ($order_field == '') {
            $order_field = $sc->get_id_field_name($class);
        }
        $sc->set_order($order_field);

        return $qp;
    }

    /**
     * the sql parameters to load all rows of one 'type of database type'
     *
     * a type is the link between one object and some predefined behavior
     * a.g. a word like 'meter' has the type 'measure unit' which implies that
     * the result of meter divided by meter is a relative value which is e.g. in percent
     *
     * a 'database type' is a group of type used for the same objects
     * e.g. a db_type is phrase_type or view type
     *
     * TODO Prio 2 create a warning if number of rows is above the sql_db::ROW_MAX limit
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $class the class of the related object e.g. phrase_type or formula_type
     * @return sql_par the sql statement with the parameters and the name
     */
    function load_sql_all(sql_creator $sc, string $class = ''): sql_par
    {
        if ($class == '') {
            $class = $this::class;
            // replace the type list class with the type class because the load is done from the list object instead of the type object
            $class = $this->list_class_to_type($class);
        }
        $qp = $this->load_sql($sc, $class);
        // TODO Prio 2 add a warning if the list gets (too) long
        $sc->set_page(sql_db::ROW_MAX, 0);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * get the type object for a given type class
     *
     * @param string $class a type class name
     * @return type_object the corresponding type class object
     */
    function class_to_type_object(string $class): type_object
    {
        return match ($class) {
            sys_log_function::class => new sys_log_function(),
            sys_log_level::class => new sys_log_level(),
            sys_log_status::class, sys_log_statuum::class => new sys_log_status(),
            system_time_type::class => new system_time_type(),
            db_cache_status::class => new db_cache_status(),
            db_cache_type::class => new db_cache_type(),
            user_profile::class => new user_profile(),
            user_type::class => new user_type(),
            user_official_type::class => new user_official_type(),
            user_status::class, user_statuum::class => new user_status(),
            change_action::class => new change_action(),
            change_table::class => new change_table(),
            change_field::class => new change_field(),
            share_types::class => new share_type(),
            protection_types::class => new protection_type(),
            job_status::class => new job_status(),
            job_type::class => new job_type(),
            language_form::class => new language_form(),
            language::class => new language(),
            verb::class => new verb(),
            ref_type::class => new ref_type(),
            source_type::class => new source_type(),
            formula_type::class => new formula_type(),
            formula_link_type::class => new formula_link_type(),
            element_type::class => new element_type(),
            phrase_type::class, phrase_types::class => new phrase_type(''),
            view_type::class => new view_type(),
            view_style::class => new view_style(),
            view_link_type::class => new view_link_type(),
            view_relation_type::class, view_relation_types::class => new view_relation_type(),
            component_type::class => new component_type(),
            component_link_type::class => new component_link_type(),
            position_type::class => new position_type(),
            default => new type_object(),
        };
    }

    /**
     * get the type class for a given type list class
     *
     * @param string $class a list class name
     * @return string the corresponding type class name
     */
    private function list_class_to_type(string $class): string
    {
        return match ($class) {
            sys_log_function_list::class => sys_log_function::class,
            sys_log_level_list::class => sys_log_level::class,
            sys_log_status_list::class => sys_log_status::class,
            system_time_type_list::class => system_time_type::class,
            db_cache_status_list::class => db_cache_status::class,
            db_cache_type_list::class => db_cache_type::class,
            user_profile_list::class => user_profile::class,
            user_type_list::class => user_type::class,
            user_status_list::class => user_status::class,
            change_action_list::class => change_action::class,
            change_table_list::class => change_table::class,
            // read from the table and not from the view change_table_fields, because the view has no table id
            change_field_list::class => change_field::class,
            share_type_list::class => share_types::class,
            protection_type_list::class => protection_types::class,
            job_status_list::class => job_status::class,
            job_type_list::class => job_type::class,
            language_form_list::class => language_form::class,
            language_list::class => language::class,
            verb_list::class => verb::class,
            ref_type_list::class => ref_type::class,
            source_type_list::class => source_type::class,
            formula_type_list::class => formula_type::class,
            formula_link_type_list::class => formula_link_type::class,
            element_type_list::class => element_type::class,
            phrase_types::class => phrase_type::class,
            view_type_list::class => view_type::class,
            view_style_list::class => view_style::class,
            view_link_type_list::class => view_link_type::class,
            view_relation_type_list::class => view_relation_type::class,
            component_type_list::class => component_type::class,
            component_link_type_list::class => component_link_type::class,
            position_type_list::class => position_type::class,
            default => $class,
        };
    }

    /**
     * force to reload the type names and translations from the database
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @param user_message $msg to collect the load warnings for the user
     * @param string $class the database name is e.g. the table name without s
     * @return array the list of types
     */
    protected function load_list(sql_db $db_con, user_message $msg, string $class): array
    {
        $this->set_lst([]);
        $qp = $this->load_sql_all($db_con->sql_creator(), $class);
        $db_lst = $db_con->get($qp, $msg, library::class_to_name($class) . ' type list');
        if ($db_lst != null) {
            foreach ($db_lst as $db_row) {
                $type_id = $db_row[$db_con->get_id_field_name($class)];
                $type_code_id = strval($db_row[fields::FLD_CODE_ID]);
                // database field name exceptions
                if ($class == change_action::class) {
                    $type_name = strval($db_row[type_object::FLD_ACTION]);
                } elseif ($class == change_table::class) {
                    $type_name = strval($db_row[type_object::FLD_TABLE]);
                } elseif ($class == change_field::class) {
                    // the name and the code id as the view change_table_fields creates them, because the field id is
                    // looked up by the table id and the field name (e.g. change_log::set_field)
                    $type_name = $db_row[change_field::FLD_TABLE] . $db_row[change_field::FLD_NAME];
                    if ($type_code_id == '') {
                        $type_code_id = $type_name;
                    }
                } elseif ($class == sys_log_function::class) {
                    $type_name = strval($db_row[sys_log_function::FLD_NAME]);
                } elseif ($class == sys_log_level::class) {
                    $type_name = strval($db_row[sys_log_level::FLD_NAME]);
                } elseif ($class == sys_log_status::class) {
                    $type_name = strval($db_row[sys_log_status::FLD_NAME]);
                } elseif ($class == user_profile::class) {
                    $type_name = strval($db_row[user_profile::FLD_NAME]);
                } elseif ($class == user_status::class) {
                    $type_name = strval($db_row[user_status::FLD_NAME]);
                } elseif ($class == language_form::class) {
                    $type_name = strval($db_row[language_form::FLD_NAME]);
                } elseif ($class == language::class) {
                    $type_name = strval($db_row[language::FLD_NAME]);
                } elseif ($class == view_style::class) {
                    $type_name = strval($db_row[$db_con->get_name_field($class)]);
                } elseif ($class == job_status::class) {
                    $type_name = strval($db_row[job_status::FLD_NAME]);
                } elseif ($class == db_cache_status::class) {
                    $type_name = strval($db_row[db_cache_status::FLD_NAME]);
                } else {
                    // TODO Prio 2 use a unique type name for each type
                    if (array_key_exists(fields::FLD_TYPE_NAME, $db_row)) {
                        $type_name = strval($db_row[fields::FLD_TYPE_NAME]);
                    } else {
                        $type_name = '';
                        log_err(fields::FLD_TYPE_NAME . ' missing for class ' . $class);
                    }
                }
                $type_comment = strval($db_row[fields::FLD_DESCRIPTION]);
                $type_obj = $this->class_to_type_object($class);
                $type_obj->id = $type_id;
                $type_obj->set_name($type_name);
                $type_obj->set_code_id_db($type_code_id);
                $type_obj->set_description($type_comment);

                // TODO Prio 1 add other missing type fields
                // TODO Prio 2 remove exceptions and use object mapper instead
                if ($type_obj::class == language::class) {
                    if (array_key_exists(language::FLD_WIKI_CODE, $db_row)) {
                        $type_obj->wiki_code = strval($db_row[language::FLD_WIKI_CODE]);
                    }
                    if (array_key_exists(language::FLD_LOCAL_NAME, $db_row)) {
                        $type_obj->local_name = strval($db_row[language::FLD_LOCAL_NAME]);
                    }
                    if (array_key_exists(fields::FLD_USAGE, $db_row)) {
                        $type_obj->usage = strval($db_row[fields::FLD_USAGE]);
                    }
                } elseif ($type_obj::class == change_field::class) {
                    // the table of a change log row is taken from here (docs/llm/architecture.md)
                    $type_obj->tbl_id = (int)$db_row[change_field::FLD_TABLE];
                }

                $this->add($type_obj);
            }
        }
        return $this->lst();
    }

    /**
     * fill this list from the api json rows of the cached types message
     * the created objects mirror the classes that load_list creates from the database rows,
     * so a list filled from the cache behaves exactly like a list loaded from the database
     * the rows are from the own database, so the api_mapper is called as trusted
     * e.g. to also restore the code ids that an api message of a frontend must never change
     *
     * @param array $api_rows the api json rows of this list e.g. from the db cached types message
     * @param user_message $msg to report the problems of the api mapping
     * @return bool true if at least one type has been added
     */
    function fill_from_api_rows(array $api_rows, user_message $msg): bool
    {
        $class = $this->list_class_to_type($this::class);
        $this->set_lst([]);
        foreach ($api_rows as $api_row) {
            $typ_obj = $this->class_to_type_object($class);
            $typ_obj->api_mapper($api_row, $msg, true);
            $this->add($typ_obj);
        }
        return !$this->is_empty();
    }

    /**
     * reload a type list from the database e.g. because a translation has changed and fill the hash table
     * @param string $class the child object class for the database table type name to select either word, formula, view, ...
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @return bool true if a load was successful
     */
    function load(sql_db $db_con, user_message $msg, string $class = ''): bool
    {
        if ($class == '') {
            $class = $this::class;
            // replace the type list class with the type class because the load is done from the list object instead of the type object
            $class = $this->list_class_to_type($class);
        }
        $this->load_list($db_con, $msg, $class);
        if ($this->is_empty()) {
            return false;
        } else {
            return true;
        }
    }


    /*
     * api
     */

    /**
     * create the api json message string for this list
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @returns string the api json message for the object as a string
     */
    function api_json(api_type_list|array $typ_lst = [], user_message $msg = new user_message(), user|null $usr = null): string
    {
        global $db_con;
        $api_msg = new api_message();
        $pod_name = $api_msg->api_site_name($db_con);
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $vars = $this->api_json_array($typ_lst, $msg, $usr);
        return $api_msg->api_json($pod_name, $this::class, $vars, $typ_lst, $usr);
    }

    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $vars = [];
        foreach ($this->lst() as $typ) {
            $typ_vars = [];
            // TODO Prio 3 avoid this exceptions
            if ($typ::class == ref_type::class
                or $typ::class == verb::class
                or $typ::class == view::class
                or $typ::class == language::class) {
                $typ_vars = $typ->api_json_array($typ_lst, $msg);
            } else {
                $typ_vars[json_fields::NAME] = $typ->name();
                $typ_vars[json_fields::CODE_ID] = $typ->get_code_id();
                $typ_vars[json_fields::DESCRIPTION] = $typ->description;
                $typ_vars[json_fields::ID] = $typ->id();
                // the types cache json keeps the table of each change field (docs/llm/architecture.md)
                if ($typ::class == change_field::class) {
                    $typ_vars[json_fields::TABLE_ID] = $typ->tbl_id;
                }
            }
            $vars[] = $typ_vars;
        }
        return $vars;
    }


    /*
     * im- and export
     */

    /**
     * fill the list base on the csv resource file
     *
     * @param type_list $list the type list that should be filled
     * @return type_list the filled type list
     */
    public function read_from_config_csv(type_list $list): type_list
    {
        $lib = new library();

        // load the csv
        $csv_path = $this->config_csv_get_file($list);
        if ($csv_path != '') {
            $row = 1;
            $code_id_col = 0;
            $id_col = 0;
            $name_col = 0;
            $desc_col = 0;
            $wiki_code_col = 0;
            $local_name_col = 0;
            $usage_col = 0;
            $url_col = 0;
            $action_col = 0;
            // change log field specific
            $table_col = 0;
            if (($handle = fopen($csv_path, "r")) !== FALSE) {
                while (($line = fgets($handle)) !== FALSE) {
                    // a line without any char does not contain a type
                    if (trim($line) == '') {
                        continue;
                    }
                    $data = $lib->csv_line_to_array($line);
                    if ($row == 1) {
                        $col_names = $lib->array_trim($data);
                        // TODO Prio 2 try to avoid these exception and use e.g. name_field() function
                        if (in_array(json_fields::ID, $col_names)) {
                            $id_col = array_search(json_fields::ID, $col_names);
                        } elseif (in_array(change_table::FLD_ID, $col_names)) {
                            $id_col = array_search(change_table::FLD_ID, $col_names);
                        } elseif (in_array(change_field::FLD_ID, $col_names)) {
                            $id_col = array_search(change_field::FLD_ID, $col_names);
                        }
                        if (in_array(json_fields::CODE_ID, $col_names)) {
                            $code_id_col = array_search(json_fields::CODE_ID, $col_names);
                        }
                        // the name column of the type class e.g. status_name for a job status or level_name for a log level
                        $name_fld = $this->class_to_type_object($this->list_class_to_type($list::class))->name_field();
                        if (in_array($name_fld, $col_names)) {
                            $name_col = array_search($name_fld, $col_names);
                        } else {
                            log_err('the name column ' . $name_fld . ' is missing in ' . $csv_path);
                        }

                        if (in_array(language::FLD_WIKI_CODE, $col_names)) {
                            $wiki_code_col = array_search(language::FLD_WIKI_CODE, $col_names);
                        }
                        if (in_array(language::FLD_LOCAL_NAME, $col_names)) {
                            $local_name_col = array_search(language::FLD_LOCAL_NAME, $col_names);
                        }
                        if (in_array(fields::FLD_USAGE, $col_names)) {
                            $usage_col = array_search(fields::FLD_USAGE, $col_names);
                        }
                        if (in_array(change_field::FLD_TABLE, $col_names)) {
                            $table_col = array_search(change_field::FLD_TABLE, $col_names);
                        }
                        if (in_array(sys_log_status::FLD_ACTION, $col_names)) {
                            $action_col = array_search(sys_log_status::FLD_ACTION, $col_names);
                        }
                        if (in_array(ref_type::FLD_URL, $col_names)) {
                            $url_col = array_search(ref_type::FLD_URL, $col_names);
                        }
                        if (in_array(json_fields::DESCRIPTION, $col_names)) {
                            $desc_col = array_search(json_fields::DESCRIPTION, $col_names);
                        }
                    } else {
                        $typ_obj = $this->class_to_type_object($this->list_class_to_type($list::class));
                        if ($typ_obj::class == language::class) {
                            $typ_obj->wiki_code = $data[$wiki_code_col];
                            $typ_obj->local_name = $data[$local_name_col];
                            $typ_obj->usage = $data[$usage_col];
                        } elseif ($typ_obj::class == sys_log_status::class) {
                            if ($action_col > 0) {
                                $typ_obj->action = $data[$action_col];
                            }
                        } elseif ($typ_obj::class == ref_type::class) {
                            if ($url_col > 0) {
                                $typ_obj->url = $data[$url_col];
                            }
                        }
                        // without a code id column the name (with the table prefix) is the code id
                        if ($table_col > 0) {
                            $typ_obj->set_code_id_db($data[$table_col] . $data[$name_col]);
                            // the table of a change log row is taken from here (docs/llm/architecture.md)
                            if ($typ_obj::class == change_field::class) {
                                $typ_obj->tbl_id = (int)$data[$table_col];
                            }
                        } else {
                            $typ_obj->set_code_id_db($data[$name_col]);
                        }
                        $typ_obj->id = $data[$id_col];
                        $typ_obj->set_name($data[$name_col]);
                        if ($code_id_col > 0) {
                            $typ_obj->set_code_id_db($data[$code_id_col]);
                        }
                        // e.g. change_actions.csv has no description column
                        if ($desc_col > 0) {
                            if (array_key_exists($desc_col, $data)) {
                                $typ_obj->set_description($data[$desc_col]);
                            } else {
                                log_err($desc_col . ' is missing in ' . $lib->dsp_array($data));
                            }
                        }
                        $list->add($typ_obj);
                    }
                    $row++;
                }
                fclose($handle);
            }
        }
        return $list;
    }

    private function config_csv_get_file(type_list $list): string
    {
        $csv_path = '';
        $lib = new library();
        $type = $lib->class_to_name($list::class);
        foreach (def::BASE_CODE_LINK_FILES as $csv_class) {
            $csv_file_name = $lib->class_to_name($csv_class);
            // statuum is the latin plural of status, so the enum class name and the csv file name
            // are already the plural and the matching list class is named by the singular
            if (str_ends_with($csv_file_name, 'statuum')) {
                $csv_singular = str_replace('statuum', 'status', $csv_file_name);
            } elseif (str_ends_with($csv_file_name, 'status')) {
                // a type class named by the singular e.g. job_status has the csv file job_statuum
                $csv_singular = $csv_file_name;
                $csv_file_name = str_replace('status', 'statuum', $csv_file_name);
            } else {
                $csv_singular = $csv_file_name;
                $csv_file_name .= sql_db::TABLE_EXTENSION;
            }
            if (str_ends_with($type, '_list')) {
                $csv_list_type = $csv_singular . '_list';
            } else {
                $csv_list_type = $csv_singular;
            }
            if ($csv_list_type == $type) {
                $csv_path = files::CODE_LINK_PATH . $csv_file_name . files::CODE_LINK_TYPE;
            }
        }
        return $csv_path;
    }

    /**
     * return the database row id based on the code_id,
     * and if code id is not found, use the name
     *
     * @param string $code_id or the name
     * @param bool $log_err can be set to false if it is not an issue the id is missing
     * @return int the database id for the given code_id
     */
    function id(string $code_id, bool $log_err = true): int
    {
        $lib = new library();
        $result = 0;
        if ($code_id != '' and $code_id != null) {
            if ($this->has_code_id($code_id)) {
                $result = $this->id_by_code_id($code_id);
            } else {
                if ($this->usr_can_add) {
                    if ($this->has_name($code_id)) {
                        $result = $this->id_by_name($code_id);
                    } else {
                        $result = self::CODE_ID_NOT_FOUND;
                        if ($log_err) {
                            log_err('Type id not found for name "' . $code_id . '" in ' . implode(',', $this->names()));
                        }
                    }
                } else {
                    $result = self::CODE_ID_NOT_FOUND;
                    if ($log_err) {
                        log_warning('Type id not found for "' . $code_id . '" in ' . implode(',', $this->code_ids()));
                    }
                }
            }
        } else {
            log_debug('Type code id not not set');
        }

        return $result;
    }

    /**
     * return the database row id based on the name
     *
     * @param string $name of the type
     * @param bool $log_err can be set to false if it is not an issue the id is missing
     * @return int the database id for the given code_id
     */
    function id_by_name(string $name, bool $log_err = true): int
    {
        $result = 0;
        if ($name != '' and $name != null) {
            if ($this->has_name($name)) {
                $result = parent::id_by_name($name);
            } else {
                $result = self::CODE_ID_NOT_FOUND;
                if ($log_err) {
                    log_warning('Type id not found for name "' . $name . '" in ' . implode(',', $this->names()));
                }
            }
        } else {
            log_debug('Type code id not not set');
        }

        return $result;
    }

    /**
     * return a user-specific type name based on the database row id
     *
     * @param int|null $id
     * @return string
     */
    function name(?int $id): string
    {
        $result = '';
        if ($id != null) {
            $type = $this->get($id);
            if ($type != null) {
                $result = $type->name;
            } else {
                log_debug('Type id ' . $id . ' not found');
            }
        }
        return $result;
    }

    /**
     * return a user-specific type name based on the database row id
     *
     * @param int|null $id
     * @return string|null
     */
    function name_or_null(?int $id): ?string
    {
        if ($id == null) {
            return null;
        } else {
            return $this->name($id);
        }
    }

    function code_id(?int $id): ?string
    {
        $result = null;
        if ($id != null) {
            $type = $this->get($id);
            if ($type != null) {
                $result = $type->code_id;
            } else {
                log_err('Type code id not found for ' . $id . ' in ' . $this->dsp_id());
            }
        }
        return $result;
    }


    /*
     * info
     */

    function has(?int $id): bool
    {
        if ($this->get($id) == null) {
            return false;
        } else {
            return true;
        }
    }


    /*
     * modify
     */

    function merge(type_list $lst): void
    {
        foreach ($lst->lst() as $typ) {
            $this->add($typ);
        }
    }


    /*
     * unit test support functions
     */

    /**
     * create a dummy type list for the unit tests without database connection
     */
    function load_dummy(): void
    {
        $this->set_lst([]);
        /*
        $type = new type_object(type_list::TEST_TYPE, type_list::TEST_NAME, '', 1);
        $this->add($type);
        */
    }

    /**
     * @param array $code_id_list with the code ids that should be converted
     * @return array with the component ids
     */
    function view_id_list(array $code_id_list): array
    {
        global $sys;

        $result = [];
        foreach ($code_id_list as $code_id) {
            $result[] = $sys->typ_lst->msk_typ->id($code_id);
        }
        return $result;
    }

    /**
     * @param array $code_id_list with the code ids that should be converted
     * @return array with the component ids
     */
    function component_id_list(array $code_id_list): array
    {
        global $sys;

        $result = [];
        foreach ($code_id_list as $code_id) {
            $result[] = $sys->typ_lst->cmp_typ->id($code_id);
        }
        return $result;
    }


    /*
     * debug
     */

    /**
     * @return string the verb list with the internal database ids for debugging
     */
    function dsp_id(): string
    {
        $names = '';
        $ids = '';
        if (!$this->is_empty()) {
            foreach ($this->lst() as $key => $type) {
                if ($names != '') {
                    $names .= ', ';
                }
                $names .= '"' . $type->name() . '"';

                if ($ids != '') {
                    $ids .= ', ';
                }
                $ids .= $key;
            }
        }
        return $names . ' (' . $ids . ')';
    }

}