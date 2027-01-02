<?php

/*

    model/db/sql_creator.php - create sql statements for different database dialects
    ------------------------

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

    Copyright (c) 1995-2018 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\cfg\db;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

//include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_SYSTEM . 'log.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_where_type.php';
include_once paths::DB . 'sql_where.php';
include_once paths::DB . 'sql_where_list.php';
include_once paths::DB . 'sql_pg.php';
include_once paths::DB . 'sql.php';
include_once paths::MODEL_CONST . 'def.php';
//include_once paths::MODEL_COMPONENT . 'component_link.php';
//include_once paths::MODEL_GROUP . 'group_db.php';
//include_once paths::MODEL_ELEMENT . 'element.php';
//include_once paths::MODEL_HELPER . 'db_cache.php';
//include_once paths::MODEL_HELPER . 'db_cache_page.php';
//include_once paths::MODEL_HELPER . 'db_cache_status.php';
//include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
//include_once paths::MODEL_LANGUAGE . 'language.php'; // language.php includes this file
//include_once paths::MODEL_LOG . 'change_value.php';
//include_once paths::MODEL_FORMULA . 'formula_link.php';
//include_once paths::MODEL_GROUP . 'group.php';
//include_once paths::MODEL_GROUP . 'group_id.php';
//include_once paths::MODEL_LOG . 'change.php';
//include_once paths::MODEL_LOG . 'change_action.php';
//include_once paths::MODEL_LOG . 'change_link.php';
//include_once paths::MODEL_LOG . 'change_log.php';
//include_once paths::MODEL_LOG . 'change_values_big.php';
//include_once paths::MODEL_LOG . 'change_values_norm.php';
//include_once paths::MODEL_LOG . 'change_values_prime.php';
//include_once paths::MODEL_LOG . 'change_values_time_prime.php';
//include_once paths::MODEL_LOG . 'change_values_time_big.php';
//include_once paths::MODEL_LOG . 'change_values_time_norm.php';
//include_once paths::MODEL_LOG . 'change_values_time_prime.php';
//include_once paths::MODEL_LOG . 'change_values_text_big.php';
//include_once paths::MODEL_LOG . 'change_values_text_norm.php';
//include_once paths::MODEL_LOG . 'change_values_text_prime.php';
//include_once paths::MODEL_LOG . 'change_values_geo_big.php';
//include_once paths::MODEL_LOG . 'change_values_geo_norm.php';
//include_once paths::MODEL_LOG . 'change_values_geo_prime.php';
//include_once paths::MODEL_LOG . 'change_table.php';
//include_once paths::MODEL_LOG . 'changes_big.php';
//include_once paths::MODEL_LOG . 'changes_norm.php';
//include_once paths::MODEL_REF . 'ref.php';
//include_once paths::MODEL_RESULT . 'result.php';
//include_once paths::MODEL_SANDBOX . 'sandbox.php';
//include_once paths::MODEL_SANDBOX . 'sandbox_link.php';
//include_once paths::MODEL_SANDBOX . 'sandbox_link_named.php';
//include_once paths::MODEL_SANDBOX . 'sandbox_multi.php';
//include_once paths::MODEL_SANDBOX . 'sandbox_value.php';
//include_once paths::MODEL_SYSTEM . 'ip_range.php';
//include_once paths::MODEL_SYSTEM . 'ip_range_list.php';
//include_once paths::MODEL_SYSTEM . 'job.php';
//include_once paths::MODEL_SYSTEM . 'job_status.php';
//include_once paths::MODEL_SYSTEM . 'sys_log.php';
//include_once paths::MODEL_SYSTEM . 'sys_log_level.php';
//include_once paths::MODEL_SYSTEM . 'sys_log_status.php';
//include_once paths::MODEL_SYSTEM . 'system_time.php';
//include_once paths::MODEL_WORD . 'triple.php';
//include_once paths::MODEL_USER . 'user.php';
//include_once paths::MODEL_USER . 'user_db.php';
//include_once paths::MODEL_USER . 'user_log.php';
//include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::MODEL_USER . 'user_profile.php';
//include_once paths::MODEL_USER . 'user_status.php';
//include_once paths::MODEL_USER . 'user_type.php';
//include_once paths::MODEL_USER . 'user_official_type.php';
//include_once paths::MODEL_VALUE . 'value_base.php';
//include_once paths::MODEL_VALUE . 'value.php';
//include_once paths::MODEL_VALUE . 'value_time.php';
//include_once paths::MODEL_VALUE . 'value_text.php';
//include_once paths::MODEL_VALUE . 'value_geo.php';
//include_once paths::MODEL_VALUE . 'value_time_series.php';
//include_once paths::MODEL_VIEW . 'term_view.php';
//include_once paths::MODEL_VIEW . 'view_relation.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'group_id_url.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';
include_once paths::SHARED_ENUM . 'languages.php';
// loaded by sql_db.php, because system_time_type extends type_object, which is still being included here
//include_once paths::SHARED_TYPES . 'system_time_type.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_status;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\change_value;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_prime;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_big;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_norm;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link_named;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range_list;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_level;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile;
use Zukunft\ZukunftCom\main\php\cfg\user\user_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user_official_type;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time_series;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use DateTime;

class sql_creator
{

    // internal const for unit testing
    const string FILE_INSERT = 'insert'; // for insert (or create in crud notation) unit test files
    const string FILE_UPDATE = 'update'; // for update unit test files
    const string FILE_DELETE = 'delete'; // for delete (or remove in curl notation) unit test files
    const string FILE_LOAD = 'load'; // for load unit test files

    // name const used for the query name
    // the separator between the query name parts
    const string SEP = '_';
    const string LOG = 'log';
    const string ADD = 'add';
    const string UPDATE = 'update';
    const string DELETE = 'delete';
    const string ID = 'id';
    // the statement that reads the texts in a language e.g. word_by_id_lan (docs/llm/dev-log/2026-12-07_language_L2a.md)
    const string LAN = 'lan';
    // the write of a translation that is logged with the user who has requested it and not with the user of the row
    const string LAN_REQ = 'lan_req';

    // the aliases of the rows of a language: of the requesting user and of the owner, which is the standard
    // translation; not "ul", because that is the user row of a linked table (sql_db::ULK_TBL)
    const string LAN_USR_TBL = 'lu';
    const string LAN_OWN_TBL = 'lo';
    // the aliases of the sub-select of a name in a language that checks if any object has a translation with the name
    // of the row in the default language: the standard row, the row of the user in the default language and the rows
    // in the language of the user and of the owner (where_no_translation_of_default_name)
    const string LAN_CHK_STD_TBL = 'ns';
    const string LAN_CHK_DEF_TBL = 'nu';
    const string LAN_CHK_USR_TBL = 'nlu';
    const string LAN_CHK_OWN_TBL = 'nlo';
    // the extension of the result field that is 1 if a row of the language exists for the user or the owner;
    // an unset text of that row is the same as in the default language
    const string FLD_EXT_TRANSLATED = '_translated';

    // classes where the table that do not have a name
    // e.g. sql_db::TBL_TRIPLE is a link which hase a name, but the generated name can be overwritten, so the standard field naming is not used
    const array DB_TYPES_NOT_NAMED = [
        triple::class,
        value::class,
        value_time::class,
        value_text::class,
        value_geo::class,
        value_time_series::class,
        formula_link::class,
        result::class,
        element::class,
        component_link::class,
        term_view::class,
        view_relation::class,
        ref::class,
        ip_range::class,
        ip_range_list::class,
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
        change_link::class,
        sys_log::class,
        system_time::class,
        user_log::class,
        job::class,
        db_cache::class,
        db_cache_page::class,
        sql_db::VT_PHRASE_GROUP_LINK
    ];

    // name the positions in the field definition array
    private const int FLD_POS_NAME = 0;
    private const int FLD_POS_TYPE = 1;
    private const int FLD_POS_DEFAULT_VALUE = 2;
    private const int FLD_POS_INDEX = 3;
    private const int FLD_POS_FOREIGN_LINK = 4;
    private const int FLD_POS_COMMENT = 5;
    private const int FLD_POS_NAME_LINK = 6;

    // positions in the field, value and type array
    private const int FVT_FLD = 0;
    private const int FVT_VAL = 1;
    private const int FVT_TYP = 2;

    // parameters for the sql creation that might be used for the next query creation
    private ?string $page;     // the LIMIT and OFFSET      SQL statement that is used for the next select query


    // parameters for the sql creation that are set step by step with the functions of the sql creator
    private ?int $usr_id;           // the user id of the person who request the database changes
    private ?int $usr_view_id;      // the user id of the person which values should be returned e.g. an admin might want to check the data of a user
    public ?string $db_type;       // the database type which should be used for this connection e.g. Postgres or MYSQL
    // the language of the request, kept by reset() like the database type (see set_language)
    private int $lan_id = languages::DEFAULT_ID;
    private bool $lan_query;        // true, if the next query reads the texts in the language (see add_language)
    private string $lan_par_name = '';  // the placeholder of the language of the joins of a language (language_joins)
    private ?string $class;         // the object class name used for the table name and the standard fields are defined e.g. for type "cfg\word" the table "words" and the field "word_name" is used
    private ?string $table;         // name of the table that is used for the next query including the extension if one class lead to many tables e.g. values_prime
    private ?string $query_name;    // unique name of the query to precompile and use the query
    private bool $usr_query;        // true, if the query is expected to retrieve user-specific data
    private bool $grp_query;        // true, if the query should calculate the value for a group of database rows; cannot be combined with other query types
    // TODO Prio 2 replace by a sc_par_lst
    private bool $sub_query;        // true, if the query is a sub query for another query
    private bool $list_query;       // true, if the query is part of a list of queries used for a with statement
    private bool $all_query;        // true, if the query is expected to retrieve the standard and the user-specific data
    private string|array|null $id_field;  // primary key field or field list of the table used
    private string|array|null $id_field_dummy;  // an empty primary key field for a union query
    private string|array|null $id_field_num_dummy;  // an empty numeric primary key field for a union query
    private string|array|null $id_field_usr_dummy;  // an empty user primary key field for a union query
    private ?string $id_from_field; // only for link objects the id field of the source object
    private ?string $id_to_field;   // only for link objects the id field of the destination object
    private ?string $id_link_field; // only for link objects the id field of the link type object
    private ?sql_field_list $par_lst; // the list of parameter fields with values and types for the call of the complete sql statement
    private ?sql_where_list $par_where; // list of where parameters for one sql statement part

    // internal parameters that depend on more than one function
    private ?string $join;     // the JOIN                  SQL statement that is used for the next select query
    private ?string $where;    // the WHERE condition as an SQL statement that is used for the next select query
    private ?string $order;    // the ORDER                 SQL statement that is used for the next select query
    private ?string $end;      // the closing               SQL statement that is used for the next select query
    //private ?string $sub_sql;  // a complex sql statement used for the next select query
    private bool $use_page;    // true if the limit and offset statement should be added at the end

    // temp for handling the user fields
    private ?array $field_lst;                 // list of fields that should be returned to the next select query
    private ?array $field_lst_dummy;           // list of fields filled with dummy values for a union query
    private ?array $field_lst_num_dummy;       // list of numeric fields filled with dummy values for a union query
    private ?array $field_lst_date_dummy;      // list of datetime fields filled with dummy values for a union query
    private ?array $usr_field_lst;             // list of user-specific fields that should be returned to the next select query
    private ?array $usr_num_field_lst;         // list of user-specific numeric fields that should be returned to the next select query
    private ?array $usr_geo_field_lst;         // list of user-specific geo point fields that should be returned to the next select query
    private ?array $usr_bool_field_lst;        // list of user-specific boolean / tinyint fields that should be returned to the next select query
    private ?array $usr_only_field_lst;        // list of fields that are only in the user sandbox
    private ?array $grp_field_lst;             // list of fields where e.g. the min or max of a group should be calculated

    // temp for handling the table joins
    private ?array $join_field_lst;            // list of fields that should be returned to the next select query that are taken from a joined table
    private ?array $join2_field_lst;           // same as $join_field_lst but for the second join
    private ?array $join3_field_lst;           // same as $join_field_lst but for the third join
    private ?array $join4_field_lst;           // same as $join_field_lst but for the fourth join
    private string $join_field;                // if set the field name in the main table that should be used for the join; only needed, if the field name differs from the first target field
    private string $join2_field;               // same as $join_field but for the second join
    private string $join3_field;               // same as $join_field but for the third join
    private string $join4_field;               // same as $join_field but for the fourth join
    private string $join_to_field;             // if set the field name in the joined table that should be used for the join; only needed, if the joined field name differ from the type id field
    private string $join2_to_field;            // same as $join_field but for the second join
    private string $join3_to_field;            // same as $join_field but for the third join
    private string $join4_to_field;            // same as $join_field but for the fourth join
    private bool $join_force_rename;           // if true force the fields to be renamed to create unique fields e.g. if a similar object is linked
    private bool $join2_force_rename;          // same as $join_force_rename but for the second join
    private bool $join3_force_rename;          // same as $join_force_rename but for the third join
    private bool $join4_force_rename;          // same as $join_force_rename but for the fourth join
    private string $join_select_field;         // if set the field name in the joined table that should be used for a where selection
    private string $join2_select_field;        // same as $join_select_field but for the second join
    private string $join3_select_field;        // same as $join_select_field but for the third join
    private string $join4_select_field;        // same as $join_select_field but for the fourth join
    private int $join_select_id = 0;           // if $join_select_field is set the id (int) used for the selection
    private int $join2_select_id = 0;          // same as $join_select_id but for the second join
    private int $join3_select_id = 0;          // same as $join_select_id but for the third join
    private int $join4_select_id = 0;          // same as $join_select_id but for the fourth join
    private string $join_usr_par_name;         // the parameter name for the user id
    private int $join_usr_par_pos;             // the position in the parameter list behind the parameters of the user joins (add_join_usr_par)
    private ?array $join_usr_field_lst;        // list of fields that should be returned to the next select query that are taken from a joined table
    private ?array $join2_usr_field_lst;       // same as $join_usr_field_lst but for the second join
    private ?array $join3_usr_field_lst;       // same as $join_usr_field_lst but for the third join
    private ?array $join4_usr_field_lst;       // same as $join_usr_field_lst but for the fourth join
    private ?array $join_usr_num_field_lst;    // list of fields that should be returned to the next select query that are taken from a joined table
    private ?array $join2_usr_num_field_lst;   // same as $join_usr_num_field_lst but for the second join
    private ?array $join3_usr_num_field_lst;   // same as $join_usr_num_field_lst but for the third join
    private ?array $join4_usr_num_field_lst;   // same as $join_usr_num_field_lst but for the fourth join
    private ?array $join_usr_count_field_lst;  // list of fields that should be returned to the next select query where the count are taken from a joined table
    //private ?array $join2_usr_count_field_lst; // same as $join_usr_count_field_lst but for the second join
    //private ?array $join3_usr_count_field_lst; // same as $join_usr_count_field_lst but for the third join
    //private ?array $join4_usr_count_field_lst; // same as $join_usr_count_field_lst but for the fourth join
    private ?array $join_usr_geo_field_lst;    // list of fields that should be returned to the next select query that are taken from a joined table
    // TODO Prio 2 activate or review
    //private ?array $join2_usr_geo_field_lst;   // same as $join_usr_num_field_lst but for the second join
    //private ?array $join3_usr_geo_field_lst;   // same as $join_usr_num_field_lst but for the third join
    //private ?array $join4_usr_geo_field_lst;   // same as $join_usr_num_field_lst but for the fourth join
    private bool $join_usr_fields;             // true, if the joined query is also expected to retrieve user-specific data
    private bool $join2_usr_fields;            // same as $join_usr_fields but for the second join
    private bool $join3_usr_fields;            // same as $join_usr_fields but for the third join
    private bool $join4_usr_fields;            // same as $join_usr_fields but for the fourth join
    private bool $join_usr_query;              // true, if the joined query is also based on a user-specific data link
    private bool $join2_usr_query;             // same as $usr_join_query but for the second join
    private bool $join3_usr_query;             // same as $usr_join_query but for the third join
    private bool $join4_usr_query;             // same as $usr_join_query but for the fourth join
    private bool $join_sub_query;              // true, if the joined type contains is a sql query statement
    private bool $join2_sub_query;             // same as $usr_join_query but for the second join
    private bool $join3_sub_query;             // same as $usr_join_query but for the third join
    private bool $join4_sub_query;             // same as $usr_join_query but for the fourth join
    private bool $join_usr_added;              // true, if the user join statement has been created
    private array $join_lan_types;             // the joined types whose user table has the language in its key
    private ?string $join_type;                // the type name of the table to join
    private ?string $join2_type;               // the type name of the second table to join (maybe later switch to join n tables)
    private ?string $join3_type;               // the type name of the third table to join (maybe later switch to join n tables)
    private ?string $join4_type;               // the type name of the fourth table to join (maybe later switch to join n tables)


    /*
     * construct and map
     */

    /**
     * set the default sql_creator configuration
     */
    function __construct(string $db_type = '')
    {
        if ($db_type != '') {
            $this->db_type = $db_type;
        } else {
            $this->db_type = sql_db::POSTGRES;
        }
        $this->reset();
    }


    /**
     * reset the previous settings
     */
    public function reset(string $db_type = ''): void
    {
        if ($db_type != '') {
            $this->db_type = $db_type;
        }
        $this->usr_id = null;
        $this->usr_view_id = null;
        $this->lan_query = false;
        $this->lan_par_name = '';
        $this->class = '';
        $this->table = '';
        $this->query_name = '';
        $this->usr_query = false;
        $this->grp_query = false;
        $this->sub_query = false;
        $this->list_query = false;
        $this->all_query = false;
        $this->id_field = '';
        $this->id_field_dummy = '';
        $this->id_field_num_dummy = '';
        $this->id_field_usr_dummy = '';
        $this->id_from_field = '';
        $this->id_to_field = '';
        $this->id_link_field = '';
        $this->par_lst = new sql_field_list();
        $this->par_where = new sql_where_list();

        $this->join = '';
        $this->where = '';
        $this->order = '';
        $this->page = '';
        $this->end = '';
        //$this->sub_sql = '';
        $this->use_page = false;

        $this->field_lst = [];
        $this->field_lst_dummy = [];
        $this->field_lst_num_dummy = [];
        $this->field_lst_date_dummy = [];
        $this->usr_field_lst = [];
        $this->usr_num_field_lst = [];
        $this->usr_geo_field_lst = [];
        $this->usr_bool_field_lst = [];
        $this->usr_only_field_lst = [];
        $this->grp_field_lst = [];

        $this->join_field = '';
        $this->join2_field = '';
        $this->join3_field = '';
        $this->join4_field = '';
        $this->join_to_field = '';
        $this->join2_to_field = '';
        $this->join3_to_field = '';
        $this->join4_to_field = '';
        $this->join_force_rename = false;
        $this->join2_force_rename = false;
        $this->join3_force_rename = false;
        $this->join4_force_rename = false;
        $this->join_select_field = '';
        $this->join2_select_field = '';
        $this->join3_select_field = '';
        $this->join4_select_field = '';
        $this->join_select_id = 0;
        $this->join2_select_id = 0;
        $this->join3_select_id = 0;
        $this->join4_select_id = 0;
        $this->join_field_lst = [];
        $this->join2_field_lst = [];
        $this->join3_field_lst = [];
        $this->join4_field_lst = [];
        $this->join_usr_par_name = '';
        $this->join_usr_par_pos = 0;
        $this->join_usr_field_lst = [];
        $this->join2_usr_field_lst = [];
        $this->join3_usr_field_lst = [];
        $this->join4_usr_field_lst = [];
        $this->join_usr_num_field_lst = [];
        $this->join2_usr_num_field_lst = [];
        $this->join3_usr_num_field_lst = [];
        $this->join4_usr_num_field_lst = [];
        $this->join_usr_count_field_lst = [];
        $this->join_usr_geo_field_lst = [];
        $this->join_usr_fields = false;
        $this->join2_usr_fields = false;
        $this->join3_usr_fields = false;
        $this->join4_usr_fields = false;
        $this->join_usr_query = false;
        $this->join2_usr_query = false;
        $this->join3_usr_query = false;
        $this->join4_usr_query = false;
        $this->join_sub_query = false;
        $this->join2_sub_query = false;
        $this->join3_sub_query = false;
        $this->join4_sub_query = false;
        $this->join_usr_added = false;
        $this->join_lan_types = [];
        $this->join_type = '';
        $this->join2_type = '';
        $this->join3_type = '';
        $this->join4_type = '';
    }


    /*
     * set and get
     */

    /**
     * set the database type and reset the object
     *
     * @param string $db_type the database type as string
     * @return void
     */
    function set_db_type(string $db_type): void
    {
        $this->db_type = $db_type;
        $this->reset();
    }

    /**
     * @return string $db_type the database type as string
     */
    function db_type(): string
    {
        return $this->db_type;
    }

    /**
     * set the id field based on the table name of not overwritten
     * @param string|array $given_name to overwrite the id field name
     * @return void
     */
    function set_id_field(string|array $given_name = ''): void
    {
        if ($given_name != '') {
            $this->id_field = $given_name;
        } else {
            $this->id_field = $this->get_id_field_name($this->class);
        }
    }

    /**
     * set a dummy id field for a union query
     * @param string|array $given_name with the field name or list of field names
     * @return void
     */
    function set_id_field_dummy(string|array $given_name = ''): void
    {
        if ($given_name != '') {
            $this->id_field_dummy = $given_name;
        }
    }

    /**
     * set a dummy id field for a union query
     * @param string|array $given_name with the field name or list of field names
     * @return void
     */
    function set_id_field_num_dummy(string|array $given_name = ''): void
    {
        if ($given_name != '') {
            $this->id_field_num_dummy = $given_name;
        }
    }

    /**
     * set a dummy id field for a union query
     * @param string|array $given_name with the field name or list of field names
     * @return void
     */
    function set_id_field_usr_dummy(string|array $given_name = ''): void
    {
        if ($given_name != '') {
            $this->id_field_usr_dummy = $given_name;
        }
    }

    /**
     * set the complete par list e.g. for union queries to get the parameters from the previous union part
     * @param sql_field_list $fvt_lst list of parameters already set
     * @return void
     */
    function set_par_list(sql_field_list $fvt_lst): void
    {
        $this->par_lst = $fvt_lst;
    }

    function par_list(): sql_field_list
    {
        return $this->par_lst;
    }

    function par_values(): array
    {
        return $this->par_lst->values();
    }

    /**
     * get the preloaded table id for change log entries
     *
     * @param string $class the class name including the namespace
     * @param sql_type_list $sc_par_lst the parameters of the sql statement creation; a write to
     *                      the user sandbox (overlay) table is logged to the user table
     *                      e.g. user_words instead of words
     * @return int the database id of the table selected by the given class
     */
    function table_id(string $class, sql_type_list $sc_par_lst = new sql_type_list()): int
    {
        global $sys;
        $tbl_name = $this->get_table_name($class);
        if ($sc_par_lst->is_usr_tbl()) {
            $tbl_name = sql_db::TBL_USER_PREFIX . $tbl_name;
        }
        return $sys->typ_lst->cng_tbl->id($tbl_name);
    }


    /*
     * basic interface function for the private class parameter
     */

    /**
     * create a sql parameter object with presets based on the class and a sql type list
     *
     * @param string $class the class name to which the sql statements should be created
     * @param sql_type_list $sc_par_lst list of sql types to specify which kind of sql statement should be created
     * @return sql_par set of sql parameters with some presets
     */
    function sql_par(string $class, sql_type_list $sc_par_lst): sql_par
    {
        $this->set_class($class, new sql_type_list());
        return new sql_par($class, $sc_par_lst);
    }

    /**
     * define the table that should be used for the next select, insert, update or delete statement
     * resets all previous db query settings such as fields, user_fields, so this should be the first statement when defining a database query
     * TODO Prio 2 check that this is always called directly before the query is created, so that no old parameters are used
     * TODO Prio 2 check if this is called with the class name and if there are exceptions
     *
     * @param string $class is a string that is used to select the table name, the id field and the name field
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param string $ext the table name extension that is not implied in the $sc_par_lst e.g. to switch between standard and prime values
     * @return bool true if setting the type was successful
     */
    function set_class(string $class, sql_type_list $sc_par_lst = new sql_type_list(), string $ext = ''): bool
    {
        // the requesting user comes from the connection (sql_db), which the entry point sets;
        // read here so both factory-built and directly-built sql_creators use the same default user
        global $db_con;
        $usr = $db_con?->usr_req;

        $this->reset();
        $this->class = $class;
        if ($usr == null) {
            $this->set_usr(users::SYSTEM_ID); // if the session user is not yet set, use the system user id to test the database compatibility
        } else {
            if ($usr->id == null) {
                $this->set_usr(0); // fallback for special cases
            } else {
                $this->set_usr($usr->id); // by default use the session user id
            }
        }
        $this->set_table($sc_par_lst, $ext);
        $this->set_id_field();
        return true;
    }

    /**
     * set the query name for the prepared query
     * @param string $query_name the suggested query name
     * @return void
     */
    function set_name(string $query_name): void
    {
        if (strlen($query_name) > sql_db::SQL_QUERY_NAME_MAX_LEN) {
            log_warning('SQL query name ' . $query_name . ' is longer than '
                . sql_db::SQL_QUERY_NAME_MAX_LEN . ' char, which is not supported');
        }
        // the query name cannot be longer than 62 chars
        $this->query_name = substr($query_name, 0, sql_db::SQL_QUERY_NAME_MAX_LEN);
    }

    function name(): string
    {
        return $this->query_name;
    }

    /**
     * set the user id of the user who has requested the database access
     * by default the user also should see his/her/its data
     * @param int $usr_id the id of the user who ants to see the data
     */
    function set_usr(int $usr_id): void
    {
        $this->usr_id = $usr_id;
        $this->usr_view_id = $usr_id;
    }

    /**
     * set the language of the request for the next statements of this creator;
     * kept by reset() like the database type, because the load function that knows the language
     * sets it before the load_sql function, which starts with set_class
     *
     * @param int $lan_id the database id of the language e.g. $msg->lan_id; the default language reads as today
     */
    function set_language(int $lan_id): void
    {
        $this->lan_id = $lan_id;
    }

    /**
     * @return int|null the language of the change log of a translation or null for the default language
     */
    function log_language(): ?int
    {
        $result = null;
        if ($this->lan_id != languages::DEFAULT_ID) {
            $result = $this->lan_id;
        }
        return $result;
    }

    /**
     * read the texts of the next statement in the language set by set_language,
     * if the language is not the default and the user table of the class has a row per language;
     * called by a load_sql function right after set_name and before the user fields are set,
     * so that a statement that has not been prepared for a language never reads one
     *
     * @return string the extension of the statement name e.g. "_lan" or empty for the default language
     */
    function add_language(): string
    {
        $ext = '';
        if ($this->lan_id != languages::DEFAULT_ID and $this->has_language_key($this->class)) {
            $this->lan_query = true;
            $ext = self::SEP . self::LAN;
            $this->query_name .= $ext;
        }
        return $ext;
    }

    /**
     * @return bool true if the next statement reads the texts in the language of the request (add_language),
     *              e.g. so that a list selects the names in the language and not only the standard names
     */
    function reads_language(): bool
    {
        return $this->lan_query;
    }

    /**
     * define the fields that should be returned in a select query
     * @param array $field_lst list of the non-user-specific fields that should be loaded from the database
     */
    function set_fields(array $field_lst): void
    {
        $this->field_lst = $field_lst;
    }

    /**
     * define the fields that should be returned in a select query with dummy values for a union query
     * @param array $field_lst list of the non-user-specific fields that should be loaded from the database
     */
    function set_fields_dummy(array $field_lst): void
    {
        $this->field_lst_dummy = $field_lst;
    }

    /**
     * define the fields that should be returned in a select query with dummy values for a union query
     * @param array $field_lst list of the non-user-specific fields that should be loaded from the database
     */
    function set_fields_num_dummy(array $field_lst): void
    {
        $this->field_lst_num_dummy = $field_lst;
    }

    /**
     * the placeholder of a field that a table of a union query does not have
     *
     * an id field that can be either int or text (e.g. the source_group_id, see
     * def::MIXED_ID_FIELDS) is a text column in the tables that do have it, so its placeholder
     * must be a text too - a numeric zero would make postgres refuse the union with
     * "UNION types integer and character do not match"
     *
     * @param string $field the database field name that is missing in this table of the union
     * @return string the sql placeholder value including the surrounding blanks
     */
    private function dummy_value(string $field): string
    {
        if (in_array($field, def::MIXED_ID_FIELDS)) {
            $result = " '' ";
        } else {
            $result = " 0 ";
        }
        return $result;
    }

    /**
     * define the fields that should be returned in a select query with dummy values for a union query
     * @param array $field_lst list of the non-user-specific fields that should be loaded from the database
     */
    function set_fields_date_dummy(array $field_lst): void
    {
        $this->field_lst_date_dummy = $field_lst;
    }

    /**
     * activate that in the SQL statement the user sandbox name field should be included
     * @param bool $std_fld true if the standard field e.g. the user id should not be added again
     * @param string $usr_par the name of the user id parameter e.g. $1 for some postgres queries for correct merge in union queries
     */
    function set_usr_query(bool $std_fld = true, string $usr_par = ''): void
    {
        if ($this->grp_query) {
            log_err('Group calculation cannot be combined with a user query');
        }
        $this->usr_query = true;
        $this->join_usr_query = true;
        $this->set_user_join($std_fld, $usr_par);
    }

    /**
     * define a field that is taken from a complex sub query that is not yet created
     * @param string $sql the sql of the sub query
     * @param array $join_field_lst the field names from the sub query that should be included in the main query
     * @param string $join_field the field that should be used to link the queries
     * @return void
     */
    function set_join_sql(string $sql, array $join_field_lst, string $join_field): void
    {
        //$this->sub_sql = $sql;
        if ($this->join_type == '' and !$this->join_force_rename
            or ($this->join_field == $join_field and $join_field != '')) {
            $this->join_type = $sql;
            $this->join_field_lst = $join_field_lst;
            $this->join_field = $join_field;
            $this->join_sub_query = true;
        } elseif ($this->join2_type == '' and !$this->join2_force_rename
            or ($this->join2_field == $join_field and $join_field != '')) {
            $this->join2_type = $sql;
            $this->join2_field_lst = $join_field_lst;
            $this->join2_field = $join_field;
            $this->join2_sub_query = true;
        } elseif ($this->join3_type == '' and !$this->join3_force_rename
            or ($this->join3_field == $join_field and $join_field != '')) {
            $this->join3_type = $sql;
            $this->join3_field_lst = $join_field_lst;
            $this->join3_field = $join_field;
            $this->join3_sub_query = true;
        } elseif ($this->join4_type == '' and !$this->join4_force_rename
            or ($this->join4_field == $join_field and $join_field != '')) {
            $this->join4_type = $sql;
            $this->join4_field_lst = $join_field_lst;
            $this->join4_field = $join_field;
            $this->join4_sub_query = true;
        } else {
            log_err('Max four table joins expected on version ' . def::PRG_VERSION);
        }


    }

    /**
     * activate that in the SQL statement the user sandbox name field should be included
     */
    function set_grp_query(): void
    {
        if ($this->usr_query) {
            log_err('Group calculation cannot be combined with other query types');
        }
        $this->grp_query = true;
    }

    /**
     * set the SQL statement for the user sandbox fields that should be returned in a select query
     * which can be user-specific
     *
     * @param array $usr_field_lst list of the user-specific fields that should be loaded from the database
     * @param bool $std_fld false if the standard fields e.g. the user id should not be added again
     * @param string $usr_par the name of the user id parameter e.g. $1 for some postgres queries for correct merge in union queries
     */
    function set_usr_fields(
        array  $usr_field_lst,
        bool   $std_fld = true,
        string $usr_par = ''
    ): void
    {
        $this->usr_field_lst = $usr_field_lst;
        $this->set_usr_query($std_fld, $usr_par);
    }

    /**
     * set the SQL statement for the numeric user sandbox fields that should be returned in a select query
     * which can be user-specific
     *
     * @param array $usr_field_lst list of the numeric user-specific fields that should be loaded from the database
     * @param bool $std_fld false if the standard fields e.g. the user id should not be added again
     * @param string $usr_par the name of the user id parameter e.g. $1 for some postgres queries for correct merge in union queries
     */
    function set_usr_num_fields(
        array  $usr_field_lst,
        bool   $std_fld = true,
        string $usr_par = ''): void
    {
        $this->usr_num_field_lst = $usr_field_lst;
        $this->set_usr_query($std_fld, $usr_par);
    }

    /**
     * set the SQL statement for the geo point user sandbox fields that should be returned in a select query
     * which can be user-specific
     *
     * @param array $usr_field_lst list of the geo point user-specific fields that should be loaded from the database
     * @param bool $std_fld false if the standard fields e.g. the user id should not be added again
     * @param string $usr_par the name of the user id parameter e.g. $1 for some postgres queries for correct merge in union queries
     */
    function set_usr_geo_fields(
        array  $usr_field_lst,
        bool   $std_fld = true,
        string $usr_par = ''): void
    {
        $this->usr_geo_field_lst = $usr_field_lst;
        $this->set_usr_query($std_fld, $usr_par);
    }

    function set_usr_only_fields($field_lst): void
    {
        $this->usr_only_field_lst = $field_lst;
        $this->set_usr_query();
    }

    /**
     * set the order SQL statement
     * @param string $order_text the sql order statement
     */
    function set_order_text(string $order_text): void
    {
        $this->order = ' ORDER BY ' . $order_text;
    }

    /**
     * add a list of fields to the result that are taken from another table
     * must be set AFTER the set_usr_fields, set_usr_num_fields, set_usr_bool_fields, set_usr_bool_fields or set_usr_only_fields for correct handling of $this->usr_join_query
     * @param array $join_field_lst are the field names that should be included in the result
     * @param string $join_type is the table from where the fields should be taken; use the type name, not the table name
     * @param string $join_field is the index field that should be used for the join that must exist in both tables, default is the id of the joined table
     *                           if empty the field will be guessed
     * @param string $join_to_field if set the field name in the joined table that should be used for the join; only needed, if the joined field name differ from the type id field
     * @param string $join_select_field if set the field name in the joined table that should be used for a where selection
     * @param int $join_select_id if $join_select_field is set, the id (int) used for the selection
     */
    function set_join_fields(array  $join_field_lst,
                             string $join_type,
                             string $join_field = '',
                             string $join_to_field = '',
                             string $join_select_field = '',
                             int    $join_select_id = 0): void
    {
        $join_type = $this->class_to_name($join_type);
        // fill up the join field places or add settings to a matching join link
        if ($this->join_type == '' and !$this->join_force_rename
            or (($this->join_field == $join_field and $join_field != '')
                and ($this->join_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join_type = $join_type;
            $this->join_field_lst = $join_field_lst;
            $this->join_field = $join_field;
            $this->join_to_field = $join_to_field;
            $this->join_select_field = $join_select_field;
            $this->join_select_id = $join_select_id;
            $this->join_usr_query = false;
            $this->join_sub_query = false;
        } elseif ($this->join2_type == '' and !$this->join2_force_rename
            or (($this->join2_field == $join_field and $join_field != '')
                and ($this->join2_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join2_type = $join_type;
            $this->join2_field_lst = $join_field_lst;
            $this->join2_field = $join_field;
            $this->join2_to_field = $join_to_field;
            $this->join2_select_field = $join_select_field;
            $this->join2_select_id = $join_select_id;
            $this->join2_usr_query = false;
            $this->join2_sub_query = false;
        } elseif ($this->join3_type == '' and !$this->join3_force_rename
            or (($this->join3_field == $join_field and $join_field != '')
                and ($this->join3_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join3_type = $join_type;
            $this->join3_field_lst = $join_field_lst;
            $this->join3_field = $join_field;
            $this->join3_to_field = $join_to_field;
            $this->join3_select_field = $join_select_field;
            $this->join3_select_id = $join_select_id;
            $this->join3_usr_query = false;
            $this->join3_sub_query = false;
        } elseif ($this->join4_type == '' and !$this->join4_force_rename
            or (($this->join4_field == $join_field and $join_field != '')
                and ($this->join4_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join4_type = $join_type;
            $this->join4_field_lst = $join_field_lst;
            $this->join4_field = $join_field;
            $this->join4_to_field = $join_to_field;
            $this->join4_select_field = $join_select_field;
            $this->join4_select_id = $join_select_id;
            $this->join4_usr_query = false;
            $this->join4_sub_query = false;
        } else {
            log_err('Max four table joins expected on version ' . def::PRG_VERSION);
        }
    }

    /**
     * similar to set_join_fields but for usr specific fields
     */
    function set_join_usr_fields(array  $join_field_lst,
                                 string $join_type,
                                 string $join_field = '',
                                 string $join_to_field = '',
                                 bool   $force_rename = false): void
    {
        $this->add_join_language($join_type);
        $join_type = $this->class_to_name($join_type);
        // fill up the join field places or add settings to a matching join link
        // e.g. add the user fields to an existing not user-specific join
        if ($this->join_type == ''
            or (($this->join_field == $join_field or $join_field == '')
                and ($this->join_to_field == $join_to_field or $join_to_field == ''))) {
            $this->join_type = $join_type;
            $this->join_usr_field_lst = $join_field_lst;
            $this->join_field = $join_field;
            $this->join_to_field = $join_to_field;
            $this->join_force_rename = $force_rename;
            $this->join_usr_fields = true;
        } elseif ($this->join2_type == ''
            or (($this->join2_field == $join_field or $join_field == '')
                and ($this->join2_to_field == $join_to_field or $join_to_field == ''))) {
            $this->join2_type = $join_type;
            $this->join2_usr_field_lst = $join_field_lst;
            $this->join2_field = $join_field;
            $this->join2_to_field = $join_to_field;
            $this->join2_force_rename = $force_rename;
            $this->join2_usr_fields = true;
        } elseif ($this->join3_type == ''
            or (($this->join3_field == $join_field or $join_field == '')
                and ($this->join3_to_field == $join_to_field or $join_to_field == ''))) {
            $this->join3_type = $join_type;
            $this->join3_usr_field_lst = $join_field_lst;
            $this->join3_field = $join_field;
            $this->join3_to_field = $join_to_field;
            $this->join3_force_rename = $force_rename;
            $this->join3_usr_fields = true;
        } elseif ($this->join4_type == ''
            or (($this->join4_field == $join_field or $join_field == '')
                and ($this->join4_to_field == $join_to_field or $join_to_field == ''))) {
            $this->join4_type = $join_type;
            $this->join4_usr_field_lst = $join_field_lst;
            $this->join4_field = $join_field;
            $this->join4_to_field = $join_to_field;
            $this->join4_force_rename = $force_rename;
            $this->join4_usr_fields = true;
        } else {
            log_err('Max four table joins expected in version ' . def::PRG_VERSION);
        }
    }

    function set_join_usr_num_fields(array  $join_field_lst,
                                     string $join_type,
                                     string $join_field = '',
                                     string $join_to_field = '',
                                     bool   $force_rename = false): void
    {
        $this->add_join_language($join_type);
        $join_type = $this->class_to_name($join_type);
        // fill up the join field places or add settings to a matching join link
        // e.g. add the user fields to an existing not user-specific join
        if ($this->join_type == ''
            or (($this->join_field == $join_field and $join_field != '')
                and ($this->join_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join_type = $join_type;
            $this->join_usr_num_field_lst = $join_field_lst;
            $this->join_field = $join_field;
            $this->join_to_field = $join_to_field;
            $this->join_force_rename = $force_rename;
            $this->join_usr_fields = true;
        } elseif ($this->join2_type == ''
            or (($this->join2_field == $join_field and $join_field != '')
                and ($this->join2_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join2_type = $join_type;
            $this->join2_usr_num_field_lst = $join_field_lst;
            $this->join2_field = $join_field;
            $this->join2_to_field = $join_to_field;
            $this->join2_force_rename = $force_rename;
            $this->join2_usr_fields = true;
        } elseif ($this->join3_type == ''
            or (($this->join3_field == $join_field and $join_field != '')
                and ($this->join3_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join3_type = $join_type;
            $this->join3_usr_num_field_lst = $join_field_lst;
            $this->join3_field = $join_field;
            $this->join3_to_field = $join_to_field;
            $this->join3_force_rename = $force_rename;
            $this->join3_usr_fields = true;
        } elseif ($this->join4_type == ''
            or (($this->join4_field == $join_field and $join_field != '')
                and ($this->join4_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join4_type = $join_type;
            $this->join4_usr_num_field_lst = $join_field_lst;
            $this->join4_field = $join_field;
            $this->join4_to_field = $join_to_field;
            $this->join4_force_rename = $force_rename;
            $this->join4_usr_fields = true;
        } else {
            log_err('Max four table joins expected in version ' . def::PRG_VERSION);
        }
    }

    function set_join_usr_geo_fields(array  $join_field_lst,
                                     string $join_type,
                                     string $join_field = '',
                                     string $join_to_field = '',
                                     bool   $force_rename = false): void
    {
        $this->add_join_language($join_type);
        $join_type = $this->class_to_name($join_type);
        // fill up the join field places or add settings to a matching join link
        // e.g. add the user fields to an existing not user-specific join
        if ($this->join_type == ''
            or (($this->join_field == $join_field and $join_field != '')
                and ($this->join_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join_type = $join_type;
            $this->join_usr_geo_field_lst = $join_field_lst;
            $this->join_field = $join_field;
            $this->join_to_field = $join_to_field;
            $this->join_force_rename = $force_rename;
            $this->join_usr_fields = true;
        } else {
            log_err('Max one geo table joins expected in version ' . def::PRG_VERSION);
        }
    }


    /*
     * where
     */

    /**
     * set the where condition based on a field. value and type list
     *
     * @param sql_par_field_list $fvt_lst list with the ids for the where condition
     * @return void
     */
    function add_where_fvt(sql_par_field_list $fvt_lst): void
    {
        foreach ($fvt_lst->lst as $fvt) {
            $this->add_where($fvt->name, $fvt->value, $fvt->type, '', $fvt->par_name);
        }
    }

    /**
     * add a where condition a list of id are one field or another
     * e.g. used to select both sides of a phrase tree
     * TODO Prio 2 move the table prefix to a separate parameter
     *
     * @param string $fld the field name used in the sql where statement
     * @param int|string|array|null $fld_val with the database id that should be selected
     * @param sql_par_type|null $spt to force using a non-standard parameter type e.g. OR instead of AND
     * @param string|null $tbl the table name or letter if not the standard table
     * @param string $name the unique name of the parameter to force to use the same parameter more than once
     * @return void
     */
    function add_where(
        string                $fld,
        int|string|array|null $fld_val,
        sql_par_type|null     $spt = null,
        string|null           $tbl = null,
        string                $name = '',
        int                   $offset = 0
    ): void
    {
        // set the default parameter type for the sql parameter type (spt)
        if ($spt == null) {
            $spt = $this->get_sql_par_type($fld_val);
        }

        // add the parameter for the where selection list
        $this->add_where_par($fld, $fld_val, $spt, $tbl, $name, $offset);
        // add the added parameter to the where list
        $this->add_where_no_par($tbl, $fld, $spt, $this->get_par_pos());
        $this->add_where_par_mysql_repeat($spt);
    }

    /**
     * mysql has one parameter value per placeholder "?" in the order of the sql text, so the user text of a where,
     * which is compared with the user and the standard row (where_expression) and in a language first with the row
     * of the user and of the owner in the language (where_language), is given once per compare
     * and in a language the user and the language of the check that no object has a translation with the text of
     * the default language (where_no_translation_of_default_name)
     * not for INT_USR, because the value list unions read the parameters by their position
     *
     * @param sql_par_type $spt the parameter type of the last added where condition
     */
    private function add_where_par_mysql_repeat(sql_par_type $spt): void
    {
        if ($this->db_type == sql_db::MYSQL
            and ($spt == sql_par_type::TEXT_USR or $spt == sql_par_type::TEXT_USR_LIST)) {
            $par = $this->par_lst->get($this->get_par_pos());
            $repeat = 1;
            if ($this->lan_query) {
                $repeat = 3;
            }
            for ($i = 0; $i < $repeat; $i++) {
                $this->add_par($par->type, $par->value);
            }
            if ($this->lan_query) {
                // the user of the excluded flag and of the row in the language
                $this->add_par(sql_par_type::INT, $this->usr_id);
                $this->add_par(sql_par_type::INT, $this->usr_id);
                $this->add_par(sql_par_type::INT, $this->lan_id);
                $this->add_par(sql_par_type::INT, $this->lan_id);
            }
        }
    }

    /**
     * select only the row of the default language if the user table of the class can hold one row per language
     * as a fixed value and not a parameter, so that the parameters of the statement stay the same
     */
    function add_where_default_language(): void
    {
        if ($this->has_language_key($this->class)) {
            $this->add_where(language::FLD_ID, languages::DEFAULT_ID, sql_par_type::CONST);
        }
    }

    /**
     * add the parameter for a where condition a list of id are one field or another
     * e.g. used to select both sides of a phrase tree
     * TODO Prio 2 move the table prefix to a separate parameter
     *
     * @param string $fld the field name used in the sql where statement
     * @param int|string|array|null $fld_val with the database id that should be selected
     * @param sql_par_type|null $spt to force using a non-standard parameter type e.g. OR instead of AND
     * @param string|null $tbl the table name or letter if not the standard table
     * @param string $name the unique name of the parameter to force to use the same parameter more than once
     * @return void
     */
    function add_where_par(
        string                $fld,
        int|string|array|null $fld_val,
        sql_par_type|null     $spt = null,
        string|null           $tbl = null,
        string                $name = '',
        int                   $offset = 0
    ): void
    {

        // if the parameter has already been used
        if ($name == '') {
            if ($this->par_lst->has($fld)) {
                $name = $this->par_name($this->par_lst->pos($fld));
            } else {
                $pos = $this->par_lst->count() + 1 + $offset;
                $name = $this->par_name($pos);
            }
        }
        // add a null parameter e.g. for the value or result group id
        if ($fld_val === null) {
            if ($spt === null) {
                log_err('value and type missing in add_where');
            } elseif ($spt == sql_par_type::INT_NULL_SAFE) {
                // the null itself is compared, so it must not become 0
                $this->add_par($spt, null, $name);
            } else {
                $this->add_par($spt, 0, $name);
            }
        } else {

            // format the values if needed
            if ($spt == sql_par_type::INT_LIST
                or $spt == sql_par_type::INT_LIST_OR) {
                $this->add_par($spt, $this->int_array_to_sql_string($fld_val), $name);
            } elseif ($spt == sql_par_type::TEXT_LIST
                or $spt == sql_par_type::TEXT_USR_LIST) {
                $this->add_par($spt, $this->str_array_to_sql_string($fld_val), $name);
            } elseif ($spt == sql_par_type::INT
                or $spt == sql_par_type::INT_SMALL
                or $spt == sql_par_type::INT_HIGHER
                or $spt == sql_par_type::TIME_HIGHER
                or $spt == sql_par_type::TIME_LOWER
                or $spt == sql_par_type::INT_LOWER
                or $spt == sql_par_type::INT_OR
                or $spt == sql_par_type::INT_NOT
                or $spt == sql_par_type::INT_NOT_OR_NULL
                or $spt == sql_par_type::INT_NULL_SAFE
                or $spt == sql_par_type::INT_USR
                or $spt == sql_par_type::LIMIT
                or $spt == sql_par_type::OFFSET) {
                $this->add_par($spt, $fld_val, $name);
            } elseif ($spt == sql_par_type::INT_SAME
                or $spt == sql_par_type::INT_SAME_OR) {
                $this->add_par($spt, $fld_val, $name);
            } elseif ($spt->is_text()) {
                $this->add_par($spt, $fld_val, $name);
            } elseif ($spt == sql_par_type::CONST
                or $spt == sql_par_type::CONST_OR_NULL
                or $spt == sql_par_type::CONST_NOT
                or $spt == sql_par_type::CONST_NOT_IN) {
                $this->add_par($spt, $fld_val, $name);
                log_debug('For SQL parameter type const no parameter is needed');
            } elseif ($spt == sql_par_type::MIN
                or $spt == sql_par_type::MAX
                or $spt == sql_par_type::COUNT) {
                $this->add_par($spt, '', $name);
                log_debug('For group SQL parameter type and no parameter and value is needed');
            } elseif ($spt == sql_par_type::IS_NULL) {
                $this->add_par($spt, '', $name);
            } elseif ($spt == sql_par_type::NOT_NULL) {
                $this->add_par($spt, '', $name);
            } elseif ($spt == sql_par_type::LIKE_R
                or $spt == sql_par_type::LIKE_L
                or $spt == sql_par_type::LIKE
                or $spt == sql_par_type::LIKE_OR) {
                // the user text is matched as it is, so e.g. "a_b" does not find "axb"
                $this->add_par($spt, $this->like_pattern($spt, $this->like_esc($fld_val)), $name);
            } elseif ($spt == sql_par_type::LIKE_KEY
                or $spt == sql_par_type::LIKE_KEY_OR) {
                $this->add_par($spt, group_id_url::phrase_pattern($fld_val), $name);
            } else {
                log_err('SQL parameter type ' . $spt->value . ' not expected');
            }
        }
    }

    function add_where_no_par(?string $tbl, string $fld, sql_par_type $spt, int $pos): sql_where
    {
        // add the parameter to the where list
        $pwh = new sql_where();
        $pwh->tbl = $tbl;
        $pwh->fld = $fld;
        $pwh->typ = $spt;
        $pwh->pos = $pos;
        $this->par_where->add($pwh);
        return $pwh;
    }

    /**
     * add a where condition that selects the rows whose field value is used in a field of the not
     * excluded rows of another table, e.g. the phrases used as the to side of the triples of one verb:
     * phrase_id IN (SELECT to_phrase_id FROM triples WHERE verb_id = $1 AND ...);
     * a sub-select and not a join, because a join would repeat the row for every matching row
     *
     * @param string $fld the field of this table that must be in the sub-select e.g. phrase_id
     * @param string $sub_class the class of the table of the sub-select e.g. triple::class
     * @param string $sub_fld the field that the sub-select returns e.g. to_phrase_id
     * @param string $sub_where_fld the field that filters the sub-select e.g. verb_id
     * @param int $sub_id the value of the filter field e.g. the id of the verb "is a"
     * @return void
     */
    function add_where_in_sub(
        string $fld,
        string $sub_class,
        string $sub_fld,
        string $sub_where_fld,
        int    $sub_id
    ): void
    {
        $this->add_par(sql_par_type::INT_SUB_IN, $sub_id, $this->par_name());
        $pwh = $this->add_where_no_par(null, $fld, sql_par_type::INT_SUB_IN, $this->get_par_pos());
        $pwh->sub_tbl = $this->get_table_name($sub_class);
        $pwh->sub_fld = $sub_fld;
        $pwh->sub_where_fld = $sub_where_fld;
    }


    /*
     * statement
     */

    /**
     * create a SQL select statement for the select database
     * base on the previous set parameters
     *
     * @param int $par_offset in case of a sub query the number of parameter set until here of the main query
     * @param bool $has_id to be able to create also SQL statements for tables that does not have a single unique key
     * @param bool $prepare can be set to false the created sql parts of a union query
     * @param bool $union true if this select is one part of a union, so the fields of the other tables get a placeholder
     * @param bool $num_id true if this union part reads a table with a numeric id, so a mixed id field is cast to text (see def::MIXED_ID_FIELDS)
     * @return string the created SQL statement in the previous set dialect
     */
    function sql(
        int $par_offset = 0,
        bool $has_id = true,
        bool $prepare = true,
        bool $union = false,
        bool $num_id = false
    ): string
    {
        global $sys;

        // a sub query has no name of its own
        if ($this->query_name != '') {
            $sys->times->set_sql($this->query_name);
        }
        $sys->times->switch(system_time_type::SQL_CREATE);
        // check if the minimum parameters are set
        if ($this->query_name == '') {
            if ($par_offset > 0 or $this->sub_query) {
                log_info('SQL statement is not yet named, which is not required for a sub query');
            } else {
                log_err('SQL statement is not yet named');
            }
        }
        // prepare the SQL statement parts that have dependencies to each other
        $fields = $this->fields($has_id, $union, $num_id);
        $from = $this->from($fields, $par_offset);
        $where = $this->where();

        // create a prepare SQL statement if possible
        if ($prepare) {
            $sql = $this->prepare_this_sql();
        } else {
            $sql = sql::SELECT;
        }

        $sql .= $fields . $from . $this->join . $where . $this->order . $this->get_page();

        if ($prepare) {
            $sql = $this->end_sql($sql);
        }
        $sys->times->switch();
        return $sql;
    }

    /**
     * create the sql statement to add a row to the database
     * TODO Prio 2 add fields types for inserting prime values to change the id to smallint
     * TODO Prio 2 check if log_err is always set correctly
     *
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types to add
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param bool $log_err false if called from a log function to prevent loops
     * @param string $val_tbl name of the table to select the values to insert
     * @param string $chg_add_fld the field name of the field that should be added (only used for change log)
     * @param string $chg_row_fld the row name of the field that should be added (only used for change log)
     * @return string the prepared sql insert statement
     */
    function create_sql_insert(
        sql_par_field_list $fvt_lst,
        sql_type_list      $sc_par_lst = new sql_type_list(),
        bool               $log_err = true,
        string             $val_tbl = '',
        string             $chg_add_fld = '',
        string             $chg_row_fld = '',
        string             $new_id_fld = '',
        string             $par_name_in = ''
    ): string
    {
        $lib = new library();

        // check if the minimum parameters are set
        if ($this->query_name == '') {
            log_err('SQL statement is not yet named');
        }

        // set the missing parameter from the list
        if ($sc_par_lst->is_sub_tbl() or $sc_par_lst->is_list_tbl()) {
            $this->sub_query = true;
        }
        if ($sc_par_lst->is_list_tbl()) {
            $this->list_query = true;
        }

        $usr_tbl = $sc_par_lst->is_usr_tbl();
        $insert_part = $sc_par_lst->is_insert_part();
        $update_part = $sc_par_lst->is_update_part();
        $delete_part = $sc_par_lst->is_delete_part();

        $fld_names = $fvt_lst->names();
        $fld_names_esc = [];
        foreach ($fld_names as $fld_name) {
            $fld_names_esc[] = $this->name_sql_esc($fld_name);
        }
        $sql_fld = $lib->sql_array($fld_names_esc, ' (', ') ');

        // get the value parameter types
        $par_pos = 1;
        $use_named_par = $sc_par_lst->use_named_par();
        foreach ($fvt_lst->lst as $fvt) {
            $par_name = $fvt->name;
            $par_val = $fvt->value;
            $par_typ = $fvt->type;
            // for field not yet split use the id by default
            $use_id = false;
            if ($fvt->id != null and $fvt->type_id != null) {
                $par_val = $fvt->id;
                $par_typ = $fvt->type_id;
                $use_id = true;
            }
            $par = $fvt->par_name;
            if ($fvt->value != sql::NOW) {
                if ($par_typ == '') {
                    $par_typ = $this->get_sql_par_type($par_val);
                }
                if ($use_named_par) {
                    // TODO Prio 2 remove these exceptions
                    if ($par_name == change::FLD_FIELD_ID) {
                        $par_name = sql::FLD_LOG_FIELD_PREFIX . $chg_add_fld;
                    }
                    if ($par_name == change::FLD_OLD_VALUE) {
                        if ($par_name_in != '') {
                            $par_name = $par_name_in;
                        } else {
                            $par_name = $chg_add_fld;
                        }
                        if (!$delete_part) {
                            $par_name = $par_name . change::FLD_OLD_EXT;
                        }
                    }
                    if ($par_name == change::FLD_NEW_VALUE) {
                        if ($par_name_in != '') {
                            $par_name = $par_name_in;
                        } else {
                            $par_name = $chg_add_fld;
                        }
                    }
                    if ($par_name == change::FLD_OLD_ID) {
                        $par_name = $chg_add_fld . change::FLD_OLD_EXT;
                    }
                    if ($par_name == change_log::FLD_ROW_ID
                        and $val_tbl != ''
                        and !$sc_par_lst->use_select_for_insert()) {
                        $par_name = $val_tbl . '.' . $chg_row_fld;
                    } else {
                        if ($par_name == change_log::FLD_ROW_ID
                            and ($usr_tbl or $insert_part or $update_part or $delete_part)) {
                            if ($this->db_type == sql_db::MYSQL
                                and !$usr_tbl
                                and $insert_part) {
                                if ($par != '') {
                                    $par_name = sql::PAR_PREFIX_MYSQL . $par;
                                } else {
                                    if ($chg_row_fld == sql::NAME_SEP . group_fields::FLD_ID) {
                                        $par_name = $chg_row_fld;
                                    } else {
                                        $par_name = sql::PAR_PREFIX_MYSQL . $chg_row_fld;
                                    }
                                }
                            } else {
                                if ($par != '') {
                                    $par_name = $par;
                                } else {
                                    $par_name = $chg_row_fld;
                                }
                            }
                        } else {
                            // a field emitted by its id (a link field like the value source) must
                            // bind the id parameter (_source_id), not its par_name (source_name) which
                            // only names the value in the change log;
                            // the requesting user of the log is never the user of the row, also for a user table
                            $is_req_usr = ($par == sql::PAR_PREFIX . sql::FLD_LOG_REQ_USER);
                            if ($is_req_usr or ($par != '' and !$usr_tbl and !$use_id)) {
                                $par_name = $par;
                            } else {
                                if (($par_name == change::FLD_OLD_ID or $par_name == change::FLD_NEW_ID) and $par_name != '') {
                                    $par_name = sql::PAR_PREFIX . $chg_add_fld;
                                } else {
                                    if ($par_name == change_log::FLD_ROW_ID and $sc_par_lst->is_update_part()) {
                                        $par_name = sql::PAR_PREFIX . $chg_row_fld;
                                    } else {
                                        $par_name = sql::PAR_PREFIX . $par_name;
                                    }
                                }
                            }
                        }
                    }
                } else {
                    $par_name = $this->par_name($par_pos);
                }
                $this->par_lst->add_field($par_name, $par_val, $par_typ);
                $par_pos++;
            } else {
                $this->par_lst->add_value($par_val);
            }
        }
        $sql_val = $this->par_lst->sql_names();

        // create a prepare SQL statement if possible
        $sql_type = sql::INSERT;
        $sc_par_lst_end = [];
        if ($sc_par_lst->incl_log()) {
            $sql_type = sql::FUNCTION;
        }
        if ($sc_par_lst->incl_log()) {
            $sql = $this->prepare_this_sql(sql::FUNCTION, $sc_par_lst);
            return $this->end_sql($sql, $sql_type);
        } else {
            $sql = $this->prepare_this_sql(sql::INSERT);
            $sql .= ' INTO ' . $this->name_sql_esc($this->table);
            $sql .= $sql_fld;
            if ($sc_par_lst->use_select_for_insert() or $val_tbl != '' or $usr_tbl) {
                $sql .= ' ' . sql::SELECT . ' ';
                $sql .= $sql_val;
            } else {
                $sql .= ' VALUES ';
                $sql .= '(' . $sql_val . ')';
            }
            if ($val_tbl != '') {
                $sql .= ' ' . sql::FROM . ' ' . $val_tbl;
                $sql_type = sql::FUNCTION;
            } else {
                // for log entries and user changes the change id does not need to be returned
                // to indicate this tell the sql end function that this is a log table
                if (($this->class == change::class or $this->class == change_link::class)
                    and $sc_par_lst->use_named_par()) {
                    $sc_par_lst->add(sql_type::NO_ID_RETURN);
                }
            }
            $sc_par_lst_end = $sc_par_lst;
        }

        return $this->end_sql($sql, $sql_type, $sc_par_lst_end, $new_id_fld);
    }

    /**
     * create the sql statement to update a row to the database
     * TODO Prio 2 use a sql_par_field for the id_field
     *
     * @param string|array $id_field name of the id field (or list of field names)
     * @param int|string|array $id the unique id of the row that should be updated
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id and name fields
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param bool $log_err false if
     * @param string $val_tbl name of the table to select the values to insert
     * @param string $chg_row_fld the row name of the field that should be added (only used for change log)
     * @return string the prepared sql insert statement
     */
    function create_sql_update(
        string|array       $id_field,
        string|array|int   $id,
        sql_par_field_list $fvt_lst,
        array              $types = [],
        sql_type_list      $sc_par_lst = new sql_type_list(),
        bool               $log_err = true,
        string             $val_tbl = '',
        string             $chg_row_fld = ''): string
    {

        $id_field_par = '';
        $use_named_par = $sc_par_lst->use_named_par();
        $usr_tbl = $sc_par_lst->is_usr_tbl();

        // check if the minimum parameters are set
        if ($this->query_name == '') {
            log_err('SQL statement is not yet named');
        }

        // gat the value parameter types
        $par_pos = 1;
        foreach ($fvt_lst->lst as $fvt) {
            $fld = $fvt->name;
            $val = $fvt->value;
            if ($fvt->type_id != null) {
                $typ = $fvt->type_id;
            } else {
                $typ = $fvt->type;
            }
            if ($val != sql::NOW) {
                if ($typ != '') {
                    $par_type = $typ;
                } else {
                    $par_type = $this->get_sql_par_type($val);
                }
                if ($use_named_par) {
                    $fld_name = $fld;
                    $fld_name = '_' . $fld_name;
                    $par_name = $fld_name;
                } else {
                    $par_name = $this->par_name($par_pos);
                }
                $this->par_lst->add_field($par_name, $val, $par_type);
                $par_pos++;
            }
        }
        $offset = $par_pos - 1;

        // prepare the where class
        // TODO Prio 3 maybe can be removed because done already in the calling function
        if (is_array($id_field)) {
            if (!is_array($id)) {
                $grp_id = new group_id();
                $id_lst = $grp_id->get_array($id, true);
                foreach ($id_lst as $key => $value) {
                    if ($value == null) {
                        $id_lst[$key] = 0;
                    }
                }
            } else {
                $id_lst = $id;
            }
            $sql_where = $this->sql_where($id_field, $id_lst, $offset, $id_field_par);
        } else {
            if ($use_named_par) {
                if ($sc_par_lst->is_insert()) {
                    $id_field_used = $this->table . '.' . $id_field;
                    $sql_where = $this->sql_where($id_field_used, $id, $offset, $id);
                } else {
                    if ($usr_tbl) {
                        $sql_where = $this->sql_where_no_par(
                            [$id_field, user_db::FLD_ID],
                            [$id, '_' . user_db::FLD_ID], $offset, $id, true);

                    } else {
                        $sql_where = $this->sql_where($id_field, $id, $offset, $id);
                    }
                }
            } else {
                $sql_where = $this->sql_where($id_field, $id, $offset, $id_field_par);
            }
        }
        // the update of a user row changes only the row of its language, the other rows are its translations
        // not for the call of a log function, whose parameters are named and set by the caller
        if ($this->is_usr_table_with_language() and !$sc_par_lst->incl_log()) {
            $sql_where .= $this->and_language($use_named_par);
        }

        // create a prepare SQL statement if possible
        $sql_type = sql::UPDATE;
        if ($sc_par_lst->incl_log()) {
            $sql_type = sql::FUNCTION;
        }
        if ($sc_par_lst->is_sub_tbl()) {
            $this->sub_query = true;
        }
        if ($sc_par_lst->incl_log()) {
            $sql = $this->prepare_this_sql(sql::FUNCTION, $sc_par_lst);
        } else {
            if ($sc_par_lst->is_update_part()) {
                $sql = sql::UPDATE;
            } else {
                $sql = $this->prepare_this_sql($sql_type);
            }
            $sql .= ' ' . $this->name_sql_esc($this->table);
            $sql_set = '';
            $i = 0;
            foreach ($fvt_lst->lst as $fvt) {
                $fld = $fvt->name;
                $val = $fvt->value;
                if ($sql_set == '') {
                    $sql_set .= ' SET ';
                } else {
                    $sql_set .= ', ';
                }
                if ($val != sql::NOW) {
                    $sql_set .= $this->sql_set_field($fvt, $this->name_sql_esc($this->par_lst->name($i)));
                } else {
                    $sql_set .= $this->name_sql_esc($fld) . ' = ' . $val;
                    $i--;
                }
                $i++;
            }
            $sql .= $sql_set;

            if ($val_tbl != '') {
                $sql .= ' ' . sql::FROM . ' ' . $this->name_sql_esc($val_tbl);
            }

            $sql .= $sql_where;

        }
        return $this->end_sql($sql, $sql_type);
    }

    /**
     * create the sql statement to update a row to the database
     * using sql_par_field for the id_field
     *
     * @param sql_par_field_list $fvt_lst_id name, value and type of the id field (or list of field names)
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id and name fields
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param string $val_tbl name of the table to select the values to insert
     * @return string the prepared sql insert statement
     */
    function create_sql_update_fvt(
        sql_par_field_list $fvt_lst_id,
        sql_par_field_list $fvt_lst,
        sql_type_list      $sc_par_lst = new sql_type_list(),
        string             $val_tbl = ''): string
    {

        $id_field = $fvt_lst_id->names();
        $id = $fvt_lst_id->values();

        $id_field_par = '';
        $use_named_par = $sc_par_lst->use_named_par();
        $usr_tbl = $sc_par_lst->is_usr_tbl();

        // check if the minimum parameters are set
        if ($this->query_name == '') {
            log_err('SQL statement is not yet named');
        }

        // exclude the id fields from the list of changed fields
        $fvt_lst_chg = clone $fvt_lst;
        $fvt_lst_chg = $fvt_lst_chg->get_diff($fvt_lst_id->names());

        // get the value parameter types
        $par_pos = 1;
        foreach ($fvt_lst_chg->lst as $fvt) {
            $fld = $fvt->name;
            $val = $fvt->value;
            if ($fvt->type_id != null) {
                $typ = $fvt->type_id;
            } else {
                $typ = $fvt->type;
            }
            if ($val != sql::NOW) {
                if ($typ != '') {
                    $par_type = $typ;
                } else {
                    $par_type = $this->get_sql_par_type($val);
                }
                if ($use_named_par) {
                    $fld_name = $fld;
                    $fld_name = sql::PAR_PREFIX . $fld_name;
                    $par_name = $fld_name;
                } else {
                    $par_name = $this->par_name($par_pos);
                }
                $this->par_lst->add_field($par_name, $val, $par_type);
                $par_pos++;
            }
        }
        $offset = $par_pos - 1;

        // prepare the where class
        // TODO Prio 3 maybe can be removed because done already in the calling function
        if (is_array($id_field)) {
            if (!is_array($id)) {
                $grp_id = new group_id();
                $id_lst = $grp_id->get_array($id, true);
                foreach ($id_lst as $key => $value) {
                    if ($value == null) {
                        $id_lst[$key] = 0;
                    }
                }
            } else {
                $id_lst = $id;
            }

            // set missing par names
            if ($use_named_par) {
                foreach ($fvt_lst_id->lst as $fvt) {
                    if ($fvt->par_name == '') {
                        $fvt->par_name = '_' . $fvt->name;
                    }
                }
            }

            $sql_where = $this->sql_where_fvt($fvt_lst_id, $offset, $id_field_par);
        } else {
            $id = $id[0];
            if ($use_named_par) {
                if ($sc_par_lst->is_insert()) {
                    $id_field_used = $this->table . '.' . $id_field;
                    $sql_where = $this->sql_where($id_field_used, $id, $offset, $id);
                } else {
                    if ($usr_tbl) {
                        $sql_where = $this->sql_where_no_par(
                            [$id_field, user_db::FLD_ID],
                            [$id, '_' . user_db::FLD_ID], $offset, $id, true);

                    } else {
                        $sql_where = $this->sql_where($id_field, $id, $offset, $id);
                    }
                }
            } else {
                $sql_where = $this->sql_where($id_field, $id, $offset, $id_field_par);
            }
        }
        // like create_sql_update: the update of a user row e.g. of a group changes only the row of its language,
        // the other rows are its translations (docs/llm/dev-log/2026-12-08_language_L3b.md);
        // the user id is one of the id fields given by the caller e.g. value::id_fvt_lst
        if ($this->is_usr_table_with_language() and !$sc_par_lst->incl_log()) {
            $sql_where .= $this->and_language($use_named_par);
        }

        // create a prepare SQL statement if possible
        $sql_type = sql::UPDATE;
        if ($sc_par_lst->incl_log()) {
            $sql_type = sql::FUNCTION;
        }
        if ($sc_par_lst->is_sub_tbl()) {
            $this->sub_query = true;
        }
        if ($sc_par_lst->incl_log()) {
            $sql = $this->prepare_this_sql(sql::FUNCTION, $sc_par_lst);
        } else {
            if ($sc_par_lst->is_update_part()) {
                $sql = sql::UPDATE;
            } else {
                $sql = $this->prepare_this_sql($sql_type);
            }
            $sql .= ' ' . $this->name_sql_esc($this->table);
            $sql_set = '';
            $i = 0;
            foreach ($fvt_lst_chg->lst as $fvt) {
                $fld = $fvt->name;
                $val = $fvt->value;
                if ($sql_set == '') {
                    $sql_set .= ' SET ';
                } else {
                    $sql_set .= ', ';
                }
                if ($val != sql::NOW) {
                    $sql_set .= $this->sql_set_field($fvt, $this->name_sql_esc($this->par_lst->name($i)));
                    $i++;
                } else {
                    $sql_set .= $this->name_sql_esc($fld) . ' = ' . $val;
                }
            }
            $sql .= $sql_set;

            if ($val_tbl != '') {
                $sql .= ' ' . sql::FROM . ' ' . $this->name_sql_esc($val_tbl);
            }

            $sql .= $sql_where;

        }
        return $this->end_sql($sql, $sql_type);
    }

    /**
     * the set part of one field of an update e.g. "requests = requests + $3" for an increment field
     *
     * @param sql_par_field $fvt the field with the name and the increment flag
     * @param string $par the escaped parameter name of the value e.g. $3
     * @return string the assignment of the field for the set part of the update
     */
    private function sql_set_field(sql_par_field $fvt, string $par): string
    {
        $fld = $this->name_sql_esc($fvt->name);
        $result = $fld . ' = ' . $par;
        if ($fvt->increment) {
            $result = $fld . ' = ' . $fld . ' ' . sql::PLUS . ' ' . $par;
        }
        return $result;
    }

    /**
     * @return string that starts a sql function
     */
    function sql_func_start(string $fld_new_id, sql_type_list $sc_par_lst): string
    {
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        if ($this->db_type == sql_db::POSTGRES) {
            $sql = sql::FUNCTION_NAME . ' ';
            if ($fld_new_id != '' and !$usr_tbl) {
                $sql .= sql::FUNCTION_DECLARE . ' ' . $fld_new_id . ' ' . sql_field_type::INT->value . '; ';
            }
            $sql .= sql::FUNCTION_BEGIN;
        } else {
            $sql = sql::FUNCTION_BEGIN_MYSQL;
        }
        return $sql;
    }

    /**
     * @return string that starts a sql function
     */
    function sql_func_end(): string
    {
        if ($this->db_type == sql_db::POSTGRES) {
            $sql = ' ' . sql::FUNCTION_END;
        } else {
            $sql = ' ' . sql::FUNCTION_END_MYSQL;
        }
        return $sql;
    }

    /**
     * create the sql function part to log the insert changes
     * TODO Prio 2 combine with sql_func_log_update function or move common parts to private functions
     *
     * @param string $class the class name of the calling object
     * @param user $usr the user who has requested the change
     * @param array $fld_lst list of field names that should be logged (excluding internal field like last_update)
     * @param sql_par_field_list $fvt_lst fields (with value and type) used for the change (including internal fields)
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst of parameters for the sql creation
     * @param value_base|null $val the value object e.g. the select the correct log table
     * @return sql_par with the sql and the list of parameters actually used
     */
    function sql_func_log(
        string             $class,
        user               $usr,
        array              $fld_lst,
        sql_par_field_list $fvt_lst,
        user_message       $msg,
        sql_type_list      $sc_par_lst,
        sandbox_multi|null $val = null
    ): sql_par
    {
        // set some var names to shorten the code lines
        $id_fld = $this->id_field_name();
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        $ext = sql::NAME_SEP . self::FILE_INSERT;
        if ($this->is_value_class($class)) {
            // to log changes of values or results always the group id is used instead e.g. the four id phrase fields
            $id_fld = group_fields::FLD_ID;
            $id_fld_new = sql::NAME_SEP . $id_fld;
        } else {
            $id_fld_new = $this->var_name_new_id($sc_par_lst);
        }

        // init the result
        $qp = new sql_par($this::class);
        $par_lst_out = new sql_par_field_list();
        $qp->sql = ' ';

        // set the parameters for the log sql statement creation
        $sc_log = clone $this;
        $sc_par_lst->add(sql_type::VALUE_SELECT);
        $sc_par_lst->add(sql_type::SELECT_FOR_INSERT);
        $sc_par_lst->add(sql_type::INSERT_PART);

        // create the log sql statements for each field
        foreach ($fld_lst as $fld) {
            // init the log object
            if ($this->is_value_class($class)) {
                if (in_array($fld, def::NAMED_ID_FIELDS)) {
                    $log = $val->log_named_id_object();
                } elseif ($class == group::class) {
                    $log = $val->log_object($msg);
                    // e.g. the German name of a group, also in changes_norm and changes_big
                    $log->language_id = $this->log_language();
                } else {
                    // select the log table with the same parameters as the data table (see
                    // sql_func_log_value), because the change log class of a value already
                    // contains the table type and set_table adds the type of the parameter
                    // list to a class that does not match, e.g. change_values_norm_prime
                    $log = $this->log_value_object($val, $usr, $sc_par_lst);
                }
            } else {
                $log = new change($usr);
                $log->language_id = $this->log_language();
            }
            $log->set_class($class, $msg);
            $log->set_field($fld, $msg);
            $log->new_value = $fvt_lst->get_value($fld);
            if ($fvt_lst->get_id($fld) != null) {
                $log->new_id = $fvt_lst->get_id($fld);
            }
            $log->old_value = $fvt_lst->get_old($fld);
            if ($fvt_lst->get_old_id($fld) != null) {
                $log->old_id = $fvt_lst->get_old_id($fld);
            }

            // create the sql for the log entry
            $qp_log = $log->sql_insert_log(
                $sc_log, $msg, $sc_par_lst, $ext . '_' . $fld, '', $fld, $id_fld_new, $fvt_lst->get_par_name($fld));

            // add the fields used to the list
            // maybe later get the fields used in the change log sql from the sql
            $qp->sql .= ' ' . $qp_log->sql;
            if (!str_ends_with($qp->sql, ';')) {
                $qp->sql .= '; ';
            }
            // if the user is changed the the user name is included in the field list
            $usr_id = $fvt_lst->get_value(user_db::FLD_ID);
            // ... and the user id is in the id var
            if (is_string($usr_id)) {
                $usr_id = $fvt_lst->get_id(user_db::FLD_ID);
            }
            // add the user id to the field list
            if ($sc_par_lst->has_requesting_user()) {
                // the user id is the new owner, so the user who has requested the change is an own parameter
                $par_lst_out->add_field(
                    sql::FLD_LOG_REQ_USER,
                    $usr->id,
                    sql_par_type::INT);
            } else {
                $par_lst_out->add_field(
                    user_db::FLD_ID,
                    $usr_id,
                    sql_par_type::INT);
            }
            // add the action id to the field list
            $par_lst_out->add_field(
                change_action::FLD_ID,
                $fvt_lst->get_value(change_action::FLD_ID),
                sql_par_type::INT_SMALL);
            $par_lst_out->add_field(
                sql::FLD_LOG_FIELD_PREFIX . $fld,
                $fvt_lst->get_value(sql::FLD_LOG_FIELD_PREFIX . $fld),
                sql_par_type::INT_SMALL);
            // use a strict null check so a falsy old value (a boolean false or a 0) still declares
            // the _old parameter that the change log body references (change::sql_insert_log emits
            // the old_value column for any old_value !== null); a loose check would drop the
            // parameter for e.g. all_values_needed and leave the log insert referencing an undeclared _old
            if ($fvt_lst->get_old($fld) !== null or $fvt_lst->get_old_id($fld) !== null) {
                if ($fvt_lst->get_old_id($fld) != null) {
                    $par_lst_out->add_field(
                        $fvt_lst->get_par_name($fld) . change::FLD_OLD_EXT,
                        $fvt_lst->get_old($fld),
                        $fvt_lst->get_type($fld));
                    $par_lst_out->add_field(
                        $fld . change::FLD_OLD_EXT,
                        $fvt_lst->get_old_id($fld),
                        $fvt_lst->get_type_id($fld));
                } else {
                    $par_lst_out->add_field(
                        $fld . change::FLD_OLD_EXT,
                        $fvt_lst->get_old($fld),
                        $fvt_lst->get_type($fld));
                }
            }
            if ($fvt_lst->get_id($fld) != null or $fvt_lst->get_old_id($fld) != null) {
                // a null text value does not need to be included in the parameter list because null is anyway the default value for the log
                //if ($fvt_lst->get_value($fld) != null) {
                $par_lst_out->add_field(
                    $fvt_lst->get_par_name($fld),
                    $fvt_lst->get_value($fld),
                    $fvt_lst->get_type($fld));
                //}
                $par_lst_out->add_field(
                    $fld,
                    $fvt_lst->get_id($fld),
                    $fvt_lst->get_type_id($fld));
            } else {
                $par_lst_out->add($fvt_lst->get($fld, $msg));
            }
            if ($usr_tbl) {
                if (is_array($id_fld)) {
                    foreach ($id_fld as $is_fld_part) {
                        $par_lst_out->add($fvt_lst->get($is_fld_part, $msg));
                    }
                } else {
                    $par_lst_out->add($fvt_lst->get($id_fld, $msg));
                }
            }
        }

        // transfer the fields used to the calling function
        $qp->par_fld_lst = $par_lst_out;

        return $qp;
    }

    /**
     * TODO Prio 2 combine with sandbox_value function
     * @return bool true if the change log names the row by the group id: the value classes and the result class,
     *              of which only the owner change is logged, because the calculation cannot reproduce it
     */
    private function is_value_class(string $class): bool
    {
        if ($class == value::class
            or $class == result::class
            or $class == value_time::class
            or $class == value_text::class
            or $class == value_geo::class
            or $class == value_time_series::class
            or $class == group::class) {
            return true;
        } else {
            return false;
        }

    }

    /**
     * create the sql function part to log the update changes
     * TODO Prio 2 combine with sql_func_log function or move common parts to private functions
     *
     * @param string $class the class name of the calling object
     * @param user $usr the user who has requested the change
     * @param array $fld_lst list of field names that should be logged (excluding internal field like last_update)
     * @param sql_par_field_list $fvt_lst fields (with value and type) used for the change (including internal fields)
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param int|string $id the id of the db row that should be updated
     * @param sandbox_multi|null $val the value object e.g. the select the correct log table
     * @param user_message $msg to report a change log entry that cannot be written
     * @return sql_par with the sql and the list of parameters actually used
     */
    function sql_func_log_update(
        string             $class,
        user               $usr,
        array              $fld_lst,
        sql_par_field_list $fvt_lst,
        sql_type_list      $sc_par_lst,
        int|string         $id,
        user_message       $msg,
        sandbox_multi|null $val = null
    ): sql_par
    {
        // set some var names to shorten the code lines
        $id_fld = $this->id_field_name();
        $id_val = '_' . $id_fld;
        $ext = sql::NAME_SEP . self::FILE_INSERT;

        // init the result
        $qp = new sql_par($class, $sc_par_lst);
        $par_lst_out = new sql_par_field_list();
        $qp->sql = ' ';

        // set the parameters for the log sql statement creation
        // TODO Prio 2 ??? get the id of the new entry and use it in the log
        $sc_log = clone $this;
        $sc_par_lst->add(sql_type::VALUE_SELECT);
        $sc_par_lst->add(sql_type::SELECT_FOR_INSERT);
        $sc_par_lst->add(sql_type::UPDATE_PART);
        $sc_par_lst = $sc_par_lst->remove(sql_type::INSERT_PART);

        // create the log sql statements for each field
        foreach ($fld_lst as $fld) {

            // create the insert log statement for the field of the loop
            if ($val != null) {
                $log = $this->log_value_object($val, $usr, $sc_par_lst);
            } else {
                $log = new change($usr);
                $log->language_id = $this->log_language();
            }
            $log->set_class($class, $msg);
            $log->set_field($fld, $msg);
            $log->old_value = $fvt_lst->get_old($fld);
            if ($fvt_lst->get_old_id($fld) != null or $fvt_lst->get_id($fld) != null) {
                $log->old_id = $fvt_lst->get_old_id($fld);
            }
            $log->new_value = $fvt_lst->get_value($fld);
            if ($fvt_lst->get_old_id($fld) != null or $fvt_lst->get_id($fld) != null) {
                $log->new_id = $fvt_lst->get_id($fld);
            }
            // make sure that also overwrites are added to the log
            if ($log->old_value != null or $log->new_value != null) {
                if ($log->old_value == null) {
                    $log->old_value = '';
                }
                if ($log->new_value == null) {
                    $log->new_value = '';
                }
            }

            // TODO Prio 2 replace dummy value table with an enum value
            $qp_log = $log->sql_insert_log(
                $sc_log, $msg, $sc_par_lst, $ext . '_' . $fld, '', $fld, $id_val, $fvt_lst->get_par_name($fld));

            // TODO Prio 2 get the fields used in the change log sql from the sql
            $qp->sql .= ' ' . $qp_log->sql . ';';

            // add the user_id if needed
            $log_usr_id = $usr->id;
            if ($log_usr_id == null) {
                $log_usr_id = $fvt_lst->get_value(user_db::FLD_ID);
            }
            // the user id can be the new owner, so then the user who has requested the change is an own parameter
            $log_usr_fld = $sc_par_lst->has_requesting_user() ? sql::FLD_LOG_REQ_USER : user_db::FLD_ID;
            $par_lst_out->add_field(
                $log_usr_fld,
                $log_usr_id,
                db_object_seq_id::FLD_ID_SQL_TYP);

            // add the change_action_id if needed
            $par_lst_out->add_field(
                change_action::FLD_ID,
                $fvt_lst->get_value(change_action::FLD_ID),
                sql_par_type::INT_SMALL);

            // add the field_id of the field actually changed if needed
            $par_lst_out->add_field(
                sql::FLD_LOG_FIELD_PREFIX . $fld,
                $fvt_lst->get_value(sql::FLD_LOG_FIELD_PREFIX . $fld),
                sql_par_type::INT_SMALL);

            // add the db field value of the field actually changed if needed
            if ($fvt_lst->get_old_id($fld) != null or $fvt_lst->get_id($fld) != null) {
                $par_lst_out->add_field(
                    $fvt_lst->get_par_name($fld) . change::FLD_OLD_EXT,
                    $fvt_lst->get_old($fld),
                    $fvt_lst->get_type($fld));
                $par_lst_out->add_field(
                    $fld . change::FLD_OLD_EXT,
                    $fvt_lst->get_old_id($fld),
                    $fvt_lst->get_type_id($fld));
            } else {
                $par_lst_out->add_field(
                    $fld . change::FLD_OLD_EXT,
                    $fvt_lst->get_old($fld),
                    $fvt_lst->get_type($fld));
            }

            // add the field value of the field actually changed if needed
            if ($fvt_lst->get_old_id($fld) != null or $fvt_lst->get_id($fld) != null) {
                $par_lst_out->add_field(
                    $fvt_lst->get_par_name($fld),
                    $fvt_lst->get_value($fld),
                    $fvt_lst->get_type($fld));
                $par_lst_out->add_field(
                    $fld,
                    $fvt_lst->get_id($fld),
                    $fvt_lst->get_type_id($fld));
            } else {
                $par_lst_out->add_field(
                    $fld,
                    $fvt_lst->get_value($fld),
                    $fvt_lst->get_type($fld));
            }

            // add the row id of the standard table for user overwrites
            $log_id = $fvt_lst->get_value($id_fld);
            if ($log_id == null) {
                $log_id = $id;
            }

            $id_type = $fvt_lst->get_type($id_fld);
            $par_lst_out->add_field(
                $id_fld,
                $log_id,
                $id_type);

        }

        // transfer the fields used to the calling function
        $qp->par_fld_lst = $par_lst_out;

        return $qp;
    }

    /**
     * create the sql function part to log adding a link
     * @param sandbox|sandbox_link|sandbox_link_named $sbx the sandbox object that has been updated by the user
     * @param sandbox|sandbox_link|sandbox_link_named $dbo the sandbox object as in db without user updates
     * @param user $usr
     * @param sql_par_field_list $fvt_lst
     * @param sql_type_list $sc_par_lst of parameters for the sql creation
     * @param user_message $msg to report a change log entry that cannot be written
     * @return sql_par
     */
    function sql_func_log_link(
        sandbox|sandbox_link|sandbox_link_named $sbx,
        sandbox|sandbox_link|sandbox_link_named $dbo,
        user                                    $usr,
        sql_par_field_list                      $fvt_lst,
        sql_type_list                           $sc_par_lst,
        user_message                            $msg
    ): sql_par
    {
        // create the parameter fields for the log entry
        // TODO Prio 2 remove the double creation of this list in the calling functions
        $par_lst_out = new sql_par_field_list();
        $par_lst_out->add_field(
            user_db::FLD_ID,
            $fvt_lst->get_value(user_db::FLD_ID),
            sql_par_type::INT);
        $par_lst_out->add_field(
            change_action::FLD_ID,
            $fvt_lst->get_value(change_action::FLD_ID),
            sql_par_type::INT_SMALL);
        $par_lst_out->add_field(
            change_table::FLD_ID,
            $fvt_lst->get_value(change_table::FLD_ID),
            sql_par_type::INT_SMALL);

        $log = new change_link($usr);
        $log->set_class($sbx::class, $msg);
        if ($sc_par_lst->is_update_part() or $sc_par_lst->is_delete_part()) {
            $log->old_from_id = $dbo->from_id();
            $log->old_text_from = $dbo->from_name();
            if ($dbo->is_link_type_obj()) {
                $log->old_link_id = $dbo->predicate_id();
                $log->old_text_link = $dbo->predicate_name() ?? '';
            }
            if (is_int($dbo->to_id())) {
                $log->old_to_id = $dbo->to_id();
                $log->old_text_to = $dbo->to_name();
            } else {
                // for external links the id is a string
                $log->old_text_to = $dbo->to_id();
            }
            // the log function always has the text parameters and is created once per name,
            // so a missing name e.g. of a phrase deleted before the link is passed as an empty text
            $log->old_text_from ??= '';
            $log->old_text_to ??= '';
        }
        if ($sc_par_lst->is_insert_part() or $sc_par_lst->is_update_part()) {
            $log->new_from_id = $sbx->from_id();
            $log->new_text_from = $sbx->from_name();
            if ($sbx->is_link_type_obj()) {
                $log->new_link_id = $sbx->predicate_id();
                $log->new_text_link = $sbx->predicate_name() ?? '';
            }
            if (is_int($sbx->to_id())) {
                $log->new_to_id = $sbx->to_id();
                $log->new_text_to = $sbx->to_name();
            } else {
                // for external links the id is a string
                $log->new_text_to = $sbx->to_id();
            }
            $log->new_text_from ??= '';
            $log->new_text_to ??= '';
        }

        // set the parameters for the log sql statement creation
        $sc_log = clone $this;
        $sc_par_lst->add(sql_type::VALUE_SELECT);
        $sc_par_lst->add(sql_type::SELECT_FOR_INSERT);
        if ($sc_par_lst->is_insert()) {
            $sc_par_lst->add(sql_type::INSERT_PART);
        }
        if ($sc_par_lst->is_delete()) {
            $sc_par_lst->add(sql_type::DELETE_PART);
        }

        // create the sql for the log entry
        $qp = $log->sql_insert_link(
            $sc_log, $sc_par_lst, $msg, $sbx);
        $qp->par_fld_lst = $par_lst_out;

        return $qp;
    }

    /**
     * create the sql function part to log adding a link
     * @param sandbox|sandbox_link|sandbox_link_named $sbx the name of the calling class use for the query names
     * @param user $usr
     * @param sql_par_field_list $fvt_lst
     * @param sql_type_list $sc_par_lst of parameters for the sql creation
     * @param user_message $msg to report a change log entry that cannot be written
     * @return sql_par
     */
    function sql_func_log_user_link(
        sandbox|sandbox_link|sandbox_link_named $sbx,
        user                                    $usr,
        sql_par_field_list                      $fvt_lst,
        sql_type_list                           $sc_par_lst,
        user_message                            $msg
    ): sql_par
    {
        // set the vars of the log link object
        $log = new change_link($usr);
        $log->set_class($sbx::class, $msg);
        // like in sql_func_log_link a missing name is passed as an empty text,
        // because the log function always has the text parameters and is created once per name
        $log->old_from_id = $sbx->from_id();
        $log->new_from_id = 0;
        $log->old_text_from = $sbx->from_name() ?? '';
        $log->new_text_from = '';
        if ($sbx::class == triple::class) {
            // triples have a verb as type
            $log->old_link_id = $sbx->get_verb_id();
            $log->new_link_id = 0;
            $log->old_text_link = $sbx->get_verb_name() ?? '';
            $log->new_text_link = '';
        } elseif ($sbx->is_link_type_obj()) {
            // other links can have a type
            $log->old_link_id = $sbx->predicate_id();
            $log->new_link_id = 0;
            $log->old_text_link = $sbx->predicate_name() ?? '';
            $log->new_text_link = '';
        }
        if (is_int($sbx->to_id())) {
            $log->old_to_id = $sbx->to_id();
            $log->old_text_to = $sbx->to_name() ?? '';
        } else {
            // for external links the "to_id" is a string
            $log->old_text_to = $sbx->to_id() ?? '';
        }
        $log->new_to_id = 0;
        $log->new_text_to = '';

        // set the parameters for the log sql statement creation
        $sc_log = clone $this;
        $sc_par_lst->add(sql_type::VALUE_SELECT);
        $sc_par_lst->add(sql_type::SELECT_FOR_INSERT);
        $sc_par_lst->add(sql_type::INSERT_PART);

        // create the sql for the log entry
        $qp = $log->sql_insert_link(
            $sc_log, $sc_par_lst, $msg, $sbx);

        $par_lst_out = new sql_par_field_list();
        $par_lst_out->add_field(
            user_db::FLD_ID,
            $fvt_lst->get_value(user_db::FLD_ID),
            sql_par_type::INT);
        $par_lst_out->add_field(
            change_action::FLD_ID,
            $fvt_lst->get_value(change_action::FLD_ID),
            sql_par_type::INT_SMALL);
        $par_lst_out->add_field(
            change_table::FLD_ID,
            $fvt_lst->get_value(change_table::FLD_ID),
            sql_par_type::INT_SMALL);
        $qp->par_fld_lst = $par_lst_out;

        return $qp;
    }

    /**
     * create the sql function part to log adding or updating only a value in the database
     * the value parameters are logged with the sql_func_log and sql_func_log_update function
     *
     * @param sandbox_multi $sbx the name of the calling class use for the query names
     * @param user $usr the user who has requested the change
     * @param sql_par_field_list $fvt_lst list of fields, values and types to fill the log entry
     * @param sql_type_list $sc_par_lst sql parameters e.g. if the prime table should be used
     * @param user_message $msg to report a change log entry that cannot be written
     * @return sql_par the sql statement with the parameter to add the log entry
     */
    function sql_func_log_value(
        sandbox_multi      $sbx,
        user               $usr,
        sql_par_field_list $fvt_lst,
        sql_type_list      $sc_par_lst,
        user_message       $msg
    ): sql_par
    {
        global $sys;

        // get the change table id; a write to the user sandbox (overlay) table is logged
        // to the user table e.g. user_values instead of values
        $lib = new library();
        $table_name = $lib->class_to_table($sbx::class);
        if ($sc_par_lst->is_usr_tbl()) {
            $table_name = sql_db::TBL_USER_PREFIX . $table_name;
        }
        $table_id = $sys->typ_lst->cng_tbl->id($table_name);

        // select which log to use and set the parameters
        $num_fld = $sbx::FLD_VALUE;
        $num_fld_typ = $sbx->sql_field_type();
        $log = $this->log_value_object($sbx, $usr, $sc_par_lst);
        $log->set_class($sbx::class, $msg);
        $log->set_field($num_fld, $msg);

        $log->group_id = $fvt_lst->get_value(group_fields::FLD_ID);
        $val_old = null;
        $val_new = null;
        // the value parameter of the function: the new value or for a delete the removed value
        $val_par = $fvt_lst->get_value($num_fld);
        if ($sc_par_lst->is_delete()) {
            $val_old = $val_par;
        } else {
            $val_new = $val_par;
            if ($sc_par_lst->is_update()) {
                $val_old = $fvt_lst->get_old($num_fld);
            }
        }
        $log->old_value = $val_old;
        $log->new_value = $val_new;

        // set the parameters for the log sql statement creation
        $sc_log = clone $this;
        $sc_par_lst->add(sql_type::VALUE_SELECT);
        $sc_par_lst->add(sql_type::SELECT_FOR_INSERT);
        $sc_par_lst->add(sql_type::INSERT_PART);

        // create the sql for the log entry
        $qp = $log->sql_insert_log($sc_log, $msg, $sc_par_lst, '', '', $num_fld);

        // fill the parameter list in order of usage in the sql
        $par_lst_out = new sql_par_field_list();
        $usr_id = $fvt_lst->get_value(user_db::FLD_ID);
        if ($usr_id == null) {
            $usr_id = $usr->id;
        }
        $usr_fld = user_db::FLD_ID;
        if ($sc_par_lst->has_requesting_user()) {
            // like in sql_func_log the user id is the new owner, so the requesting user is an own parameter
            $usr_fld = sql::FLD_LOG_REQ_USER;
            $usr_id = $usr->id;
        }
        $par_lst_out->add_field(
            $usr_fld,
            $usr_id,
            sql_par_type::INT);
        $par_lst_out->add_field(
            change_action::FLD_ID,
            $fvt_lst->get_value(change_action::FLD_ID),
            sql_par_type::INT_SMALL);
        $par_lst_out->add_field(
            sql::FLD_LOG_FIELD_PREFIX . $num_fld,
            $sys->typ_lst->cng_fld->id($table_id . $num_fld),
            change::FLD_FIELD_ID_SQL_TYP
        );
        if ($sc_par_lst->is_update()) {
            $par_lst_out->add_field(
                $num_fld . change::FLD_OLD_EXT,
                $val_old,
                $num_fld_typ
            );
        }
        // a delete part names the old value without the old extension (see create_sql_insert),
        // so the value parameter is shared; a delete of a null value has no old value to log
        if ($val_par !== null or !$sc_par_lst->is_delete()) {
            $par_lst_out->add_field(
                $num_fld,
                $val_par,
                $num_fld_typ
            );
        }
        if (is_numeric($log->group_id)) {
            $par_lst_out->add_field(
                group_fields::FLD_ID,
                intval($log->group_id),
                sql_par_type::INT);
        } else {
            $par_lst_out->add_field(
                group_fields::FLD_ID,
                $log->group_id,
                sql_par_type::TEXT);
        }
        $qp->par_fld_lst = $par_lst_out;

        return $qp;
    }

    /**
     * gat the log object for a value because e.g. the group_id db key field type differs
     * for changing parameters of a prime value the log table with the bigint group_id can be used
     * but for changing parameters of a value with a 512-bit key the log table with the 512-bit key group_id must be used
     *
     * @param sandbox_multi $sbx
     * @param user $usr
     * @param sql_type_list $sc_par_lst
     * @return change_value
     */
    private function log_value_object(
        sandbox_multi $sbx,
        user          $usr,
        sql_type_list $sc_par_lst
    ): change_value
    {
        if ($sc_par_lst->is_prime()) {
            if ($sbx->is_numeric()) {
                $log = new change_values_prime($usr);
            } elseif ($sbx->is_time_value()) {
                $log = new change_values_time_prime($usr);
            } elseif ($sbx->is_text_value()) {
                $log = new change_values_text_prime($usr);
            } elseif ($sbx->is_geo_value()) {
                $log = new change_values_geo_prime($usr);
            } else {
                $log = new change_values_prime($usr);
            }
        } elseif ($sc_par_lst->is_big()) {
            if ($sbx->is_numeric()) {
                $log = new change_values_big($usr);
            } elseif ($sbx->is_time_value()) {
                $log = new change_values_time_big($usr);
            } elseif ($sbx->is_text_value()) {
                $log = new change_values_text_big($usr);
            } elseif ($sbx->is_geo_value()) {
                $log = new change_values_geo_big($usr);
            } else {
                $log = new change_values_big($usr);
            }
        } else {
            if ($sbx->is_numeric()) {
                $log = new change_values_norm($usr);
            } elseif ($sbx->is_time_value()) {
                $log = new change_values_time_norm($usr);
            } elseif ($sbx->is_text_value()) {
                $log = new change_values_text_norm($usr);
            } elseif ($sbx->is_geo_value()) {
                $log = new change_values_geo_norm($usr);
            } else {
                $log = new change_values_norm($usr);
            }
        }

        return $log;
    }

    /**
     * create the call statement for insert and update sql functions
     *
     * @param sql_par $qp the query parameter with the name already set
     * @param string $name the name of the function
     * @param sql_par_field_list $par_lst_out the list of parameter used for the call
     * @return sql_par with the call statement set
     */
    function sql_call(sql_par $qp, string $name, sql_par_field_list $par_lst_out): sql_par
    {
        $call_cmd = ($this->db_type == sql_db::POSTGRES) ? sql::SELECT : sql::CALL;

        // create the prepared call sql statement
        $qp->call_name = $name . '_call';
        $qp->call_sql = ' ' . sql::PREPARE . ' ' . $qp->call_name;
        if ($this->db_type == sql_db::POSTGRES) {
            $qp->call_sql .= ' (' . $par_lst_out->par_types($this) . ') ' . sql::AS . ' ';
        } else {
            $qp->call_sql .= ' ' . sql::FROM . " '";
        }
        $qp->call_sql .= $call_cmd . ' ' . $name;
        $qp->call_sql .= ' (' . $par_lst_out->par_vars($this) . ')';
        if ($this->db_type == sql_db::POSTGRES) {
            $qp->call_sql .= ';';
        } else {
            $qp->call_sql .= "';";
        }

        // create a sample call for testing
        $qp->call = ' ' . $call_cmd . ' ' . $name . ' (';
        $call_val_str = $par_lst_out->par_sql($this);
        $qp->call .= $call_val_str . ');';

        return $qp;
    }

    /**
     * create the sql function variable name for the db row id e.g. _word_id
     *
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return string the sql function var name for the row id e.g. _word_id
     */
    function var_name_row_id(sql_type_list $sc_par_lst): string
    {
        $result = $this->id_field_name();
        $new_id_fld = $this->var_name_new_id($sc_par_lst);
        if ($this->db_type == sql_db::POSTGRES) {
            $result = $new_id_fld;
        } elseif ($this->db_type == sql_db::MYSQL) {
            if ($sc_par_lst->is_usr_tbl()) {
                $result = sql::PAR_PREFIX . $this->id_field_name();
            } else {
                $result = sql::PAR_PREFIX_MYSQL . $new_id_fld;
            }
        }
        return $result;
    }

    /**
     * create the sql function variable name for the new sequence db row id e.g. new_word_id
     *
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return string the sql function var name for the new sequence db row id e.g. new_word_id
     */
    function var_name_new_id(sql_type_list $sc_par_lst): string
    {
        $id_field = $this->id_field_name();
        $result = sql::PAR_NEW_ID_PREFIX . $id_field;
        if ($sc_par_lst->is_usr_tbl()) {
            $result = sql::PAR_PREFIX . $id_field;
        }
        return $result;
    }

    /**
     * create a sql statement to delete or exclude a database row
     * @param sql_par_field_list $fvt_lst_id name, value and type of the id field (or list of field names)
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return string
     */
    function create_sql_delete_fvt(
        sql_par_field_list $fvt_lst_id,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): string
    {

        $id_fields = $fvt_lst_id->names();
        $id_field = $id_fields[0];

        // check if the minimum parameters are set
        if ($this->query_name == '') {
            log_err('SQL statement is not yet named');
        }

        if ($sc_par_lst->use_named_par()) {
            if ($sc_par_lst->is_usr_tbl()) {

                $sql_where = $this->sql_where_no_par(
                    [$id_field, user_db::FLD_ID],
                    ['_' . $id_field, '_' . user_db::FLD_ID], 0, '_' . $id_field, true);
            } else {
                $sql_where = $this->sql_where_fvt($fvt_lst_id);
            }
        } else {
            $sql_where = $this->sql_where_fvt($fvt_lst_id);
        }

        if ($sc_par_lst->incl_log()) {
            if ($sc_par_lst->create_function()) {
                $sql = $this->prepare_this_sql(sql::FUNCTION, $sc_par_lst);
            } else {
                $sql = sql::DELETE . ' ' . $this->table . ' ';
                $sql .= $sql_where;
                if ($sc_par_lst->exclude_sql()) {
                    $sql .= ' ' . sql::AND . ' ' . fields::FLD_EXCLUDED . ' = ' . sql::TRUE;
                }
            }
        } else {
            $sql = $this->prepare_this_sql(sql::DELETE);
            $sql .= ' ' . $this->name_sql_esc($this->table);
            $sql .= $sql_where;

            if ($sc_par_lst->exclude_sql()) {
                $sql .= ' ' . sql::AND . ' ' . fields::FLD_EXCLUDED . ' = ' . sql::TRUE;
            }
        }

        if ($sc_par_lst->create_function()) {
            return $sql;
        } else {
            return $this->end_sql($sql, sql::DELETE);
        }
    }

    /**
     * create a sql statement to delete or exclude a database row
     * @param sql_par_field_list $fvt_lst_id name, value and type of the id field (or list of field names)
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param sql_par_field_list $fvt_lst list of all parameters used for the function with name, value and type
     * @return string
     */
    function create_sql_delete_fvt_new(
        sql_par_field_list $fvt_lst_id,
        sql_type_list      $sc_par_lst = new sql_type_list(),
        sql_par_field_list $fvt_lst = new sql_par_field_list()
    ): string
    {
        if ($sc_par_lst->create_function()) {
            $sql = $this->prepare_this_sql(sql::FUNCTION, $sc_par_lst, $fvt_lst);
        } else {
            $sql = $this->prepare_this_sql(sql::DELETE, $sc_par_lst);
            $sql .= ' ' . $this->name_sql_esc($this->table) . ' ';
            $sql .= $this->sql_where_fvt($fvt_lst_id);
            if ($sc_par_lst->exclude_sql()) {
                $sql .= ' ' . sql::AND . ' ' . fields::FLD_EXCLUDED . ' = ' . sql::TRUE;
            }
            $sql .= sql::SEP;
        }

        return $sql;
    }

    /**
     * create a sql statement to delete or exclude a database row
     * TODO Prio 2 deprecate and replace by create_sql_delete_fvt
     *
     * @param int|string|array $id_field the id field or id fields of the table from where the row should be deleted
     * @param int|string|array $id
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param sql_par_field_list $fvt_lst
     * @return string
     */
    function create_sql_delete(
        int|string|array   $id_field,
        int|string|array   $id,
        sql_type_list      $sc_par_lst = new sql_type_list(),
        sql_par_field_list $fvt_lst = new sql_par_field_list(),
    ): string
    {
        $excluded = $sc_par_lst->exclude_sql();

        // check if the minimum parameters are set
        if (!$sc_par_lst->is_sub_tbl()) {
            if ($this->query_name == '') {
                log_err('SQL statement is not yet named');
            }
        }

        if ($sc_par_lst->use_named_par()) {
            if ($sc_par_lst->is_usr_tbl_and_select()) {
                $sql_where = $this->sql_where_no_par(
                    [$id_field, user_db::FLD_ID],
                    ['_' . $id_field, '_' . user_db::FLD_ID], 0, '_' . $id_field, true);
            } else {
                if (is_array($id_field)) {
                    $sql_where = $this->sql_where_no_par($id_field, $id);
                } else {
                    $sql_where = $this->sql_where_no_par($id_field, '_' . $id_field, 0, '_' . $id_field);
                }
            }
        } else {
            $sql_where = $this->sql_where($id_field, $id);
        }
        // the user row of a user is the row of the default language, the other rows hold its translations
        if ($sc_par_lst->is_usr_tbl_and_select() and $this->has_language_key($this->class)) {
            $sql_where .= $this->and_language($sc_par_lst->use_named_par());
        }

        if ($sc_par_lst->incl_log()) {
            if ($sc_par_lst->create_function()) {
                $sql = $this->prepare_this_sql(sql::FUNCTION, $sc_par_lst, $fvt_lst);
            } else {
                $sql = sql::DELETE . ' ' . $this->table . ' ';
                $sql .= $sql_where;
                if ($excluded) {
                    $sql .= ' ' . sql::AND . ' ' . fields::FLD_EXCLUDED . ' = ' . sql::TRUE;
                }
            }
        } else {
            $sql = $this->prepare_this_sql(sql::DELETE, $sc_par_lst);
            $sql .= ' ' . $this->name_sql_esc($this->table);
            $sql .= $sql_where;

            if ($excluded) {
                $sql .= ' ' . sql::AND . ' ' . fields::FLD_EXCLUDED . ' = ' . sql::TRUE;
            }
        }

        if ($sc_par_lst->create_function()) {
            return $sql;
        } else {
            return $this->end_sql($sql, sql::DELETE);
        }
    }

    /**
     * @param string|array $id_field the id field or id fields of the table from where the row should be deleted
     * @param int|string|array $id
     * @param int $offset
     * @param string $id_field_par
     * @param bool $is_named = false true if named parameters are used
     * @return string with the where statement
     */
    private function sql_where(
        string|array     $id_field,
        int|string|array $id,
        int              $offset = 0,
        string           $id_field_par = '',
        bool             $is_named = false
    ): string
    {
        // gat the value parameter types
        if (is_array($id_field)) {
            foreach ($id as $id_item) {
                $pos = $this->par_lst->count() + 1;
                $this->par_lst->add_field($this->par_name($pos), $id_item, $this->get_sql_par_type($id_item));
            }
        } else {
            if (!in_array($id_field_par, $this->par_lst->names())) {
                $pos = $this->par_lst->count() + 1;
                if ($id_field_par == '') {
                    $id_field_par = $this->par_name($pos);
                }
                $this->par_lst->add_field($id_field_par, $id, $this->get_sql_par_type($id));
            }
        }

        // create a prepare SQL statement if possible
        return $this->sql_where_no_par($id_field, $id, $offset, $id_field_par, $is_named);
    }

    /**
     * @param sql_par_field_list $fvt_lst the id field or id fields of the table from where the row should be deleted
     * @param int $offset
     * @param string $id_field_par
     * @param bool $is_named = false true if named parameters are used
     * @return string with the where statement
     */
    private function sql_where_fvt(
        sql_par_field_list $fvt_lst,
        int                $offset = 0,
        string             $id_field_par = '',
        bool               $is_named = false
    ): string
    {
        // gat the value parameter types
        foreach ($fvt_lst->names() as $fld) {
            $pos = $this->par_lst->count() + 1;
            if ($fvt_lst->get_par_name($fld) == '') {
                $par_name = $this->par_name($pos);
            } else {
                $par_name = $fvt_lst->get_par_name($fld);
            }
            $this->par_lst->add_field($par_name, $fvt_lst->get_value($fld), $fvt_lst->get_type($fld));
        }

        // create a prepare SQL statement if possible
        return $this->sql_where_no_par($fvt_lst->names(), $fvt_lst->values(), $offset, $id_field_par, $is_named);
    }

    /**
     * create the where part of a sql statement
     *
     * @param string|array $id_field the id field or id fields of the table from where the row should be deleted
     * @param int|string|array $id the id or list of ids to select the row
     * @param int $offset for the par number e.g. 4 for $4
     * @param string $id_field_par with the parameter name for a single field e.g. "$4" or "new_word_id"
     * @param bool $is_named true if named parameters like "_word_name" should be used
     * @return string with the where statement
     */
    private function sql_where_no_par(
        string|array     $id_field,
        int|string|array $id,
        int              $offset = 0,
        string           $id_field_par = '',
        bool             $is_named = false
    ): string
    {
        $sql_where = '';
        if (is_array($id_field)) {
            $pos = $offset;
            foreach ($id_field as $key => $id_fld) {
                if ($sql_where != '') {
                    $sql_where .= ' ' . sql::AND . ' ';
                } else {
                    $sql_where .= ' ' . sql::WHERE . ' ';
                }
                $equal = $this->equal_operator(($this->par_lst->lst[$pos] ?? null)?->type);
                if ($is_named) {
                    $sql_where .= $id_fld . $equal . $id[$key];
                } else {
                    $sql_where .= $id_fld . $equal . $this->par_lst->name($pos);
                }
                $pos++;
            }
        } else {
            $sql_where = ' ' . sql::WHERE . ' ' . $id_field . ' = ' . $id_field_par;
        }
        return $sql_where;
    }

    /**
     * create the where part of a sql statement
     *
     * @param sql_par_field_list $fvt_lst_id list of id fields with the value and type
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param int $offset for the par number e.g. 4 for $4
     * @return string with the where statement
     */
    private function sql_where_fvt_new(
        sql_par_field_list $fvt_lst_id,
        sql_type_list      $sc_par_lst = new sql_type_list(),
        int                $offset = 0
    ): string
    {
        $sql_where = '';
        $pos = $offset + 1;
        foreach ($fvt_lst_id as $fvt) {
            if ($sql_where != '') {
                $sql_where .= ' ' . sql::AND . ' ';
            } else {
                $sql_where .= ' ' . sql::WHERE . ' ';
            }
            $equal = $this->equal_operator($fvt->type);
            if ($sc_par_lst->use_named_par()) {
                $sql_where .= $fvt->name . $equal . $fvt->par_name;
            } else {
                $sql_where .= $fvt->name . $equal . $this->par_name($pos);
            }
            $pos++;
        }
        return $sql_where;
    }

    /**
     * define the fields that should be returned in a select query
     * @param string $fld_name list of the non-user-specific fields that should be loaded from the database
     * @param sql_par_type $spt the aggregation type for the field
     */
    function add_usr_grp_field(string $fld_name, sql_par_type $spt): void
    {
        // assuming that the user-specific part is selected in the sub query
        $this->add_par(sql_par_type::INT_SUB, $this->usr_id, sql_db::USR_TBL . '.' . user_db::FLD_ID);

        $this->grp_field_lst[] = $fld_name;
        //$this->add_par($spt, '', $fld_name);
        $this->set_grp_query();
    }


    /*
     * internal where
     */

    private function has_field(string $fld): bool
    {
        if (in_array($fld, $this->par_lst->names())) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * create the "JOIN" SQL statement based on the joined user fields
     * @param bool $std_fld false if the standard fields e.g. the user id should not be added again
     * @param string $usr_par the name of the user id parameter e.g. $1 for some postgres queries for correct merge in union queries
     */
    private function set_user_join(bool $std_fld, string $usr_par = ''): void
    {
        if ($this->usr_query) {
            if (!$this->join_usr_added) {
                $usr_table_name = $this->name_sql_esc(sql_db::USER_PREFIX . $this->table);
                $this->join .= ' LEFT JOIN ' . $usr_table_name . ' ' . sql_db::USR_TBL;
                if (is_array($this->id_field)) {
                    $join_link = '';
                    foreach ($this->id_field as $id_fld) {
                        if ($join_link == '') {
                            $join_link .= ' ON ';
                        } else {
                            $join_link .= ' ' . sql::AND . ' ';
                        }
                        $join_link .= sql_db::STD_TBL . '.' . $id_fld . ' = ' . sql_db::USR_TBL . '.' . $id_fld;
                    }
                    $this->join .= $join_link;
                } else {
                    $this->join .= ' ON ' . sql_db::STD_TBL . '.' . $this->id_field . ' = ' . sql_db::USR_TBL . '.' . $this->id_field;
                }
                if (!$this->all_query) {
                    $this->join .= ' ' . sql::AND . ' ' . sql_db::USR_TBL . '.' . user_db::FLD_ID . ' = ';
                    if ($this->query_name == '' and !$this->sub_query) {
                        $this->join .= $this->usr_view_id;
                    } else {
                        if ($std_fld) {
                            $usr_fld = '';
                            if ($usr_par == '') {
                                $usr_par = $this->par_name();
                                $usr_fld = sql_db::USR_TBL . '.' . user_db::FLD_ID;
                            }
                            $this->join_usr_par_name = $usr_par;
                            if ($usr_par == '' or !$this->has_field($usr_par)) {
                                $this->add_par(sql_par_type::INT, $this->usr_id, $usr_fld);
                            }
                        } else {
                            // TODO Prio 2 make the field pos of the user field more dynamic to cover more cases
                            $this->join_usr_par_name = $this->par_name(1, false);
                        }
                        $this->join .= $this->join_usr_par_name;
                    }
                }
                if ($this->has_language_key($this->class)) {
                    $this->join .= $this->and_default_language(sql_db::USR_TBL);
                }
                if ($this->lan_query and !$this->all_query) {
                    $this->join .= $this->language_joins();
                }
                $this->join_usr_par_pos = $this->par_lst->count();
                $this->join_usr_added = true;
            }
        }
    }

    /**
     * repeat the user for the join of the user table of a linked object, because mysql has one parameter value per
     * placeholder in the order of the sql text: the joins are written after the where parameters have been added,
     * so the user is inserted behind the parameters of the user joins and the where parameters move up by one
     */
    private function add_join_usr_par(): void
    {
        if ($this->db_type == sql_db::MYSQL) {
            $pos = $this->join_usr_par_pos;
            $this->par_lst->insert_field($pos, '', $this->usr_id, sql_par_type::INT);
            foreach ($this->par_where->lst as $whr) {
                if ($whr->pos >= $pos) {
                    $whr->pos++;
                }
            }
            $this->join_usr_par_pos++;
        }
    }

    /**
     * the joins of the rows of the language of the requesting user and of the owner, which is the standard
     * translation, with the language as one parameter, so that one statement serves every language
     * @return string e.g. " LEFT JOIN user_words lu ON s.word_id = lu.word_id AND lu.user_id = $1 AND lu.language_id = $2 ..."
     */
    private function language_joins(): string
    {
        // mysql has one parameter value per placeholder in the order of the sql text, so the user of the row of the
        // user in the language is given again before the language and the language again for the row of the owner
        $is_mysql = ($this->db_type == sql_db::MYSQL);
        if ($is_mysql) {
            $this->add_par(sql_par_type::INT, $this->usr_id);
        }
        $this->add_par(sql_par_type::INT, $this->lan_id, self::LAN_USR_TBL . '.' . language::FLD_ID);
        $this->lan_par_name = $this->par_name($this->par_lst->count());
        if ($is_mysql) {
            $this->add_par(sql_par_type::INT, $this->lan_id);
        }
        return $this->language_join_sql(sql_db::STD_TBL, self::LAN_USR_TBL, self::LAN_OWN_TBL);
    }

    /**
     * the joins of the rows of a language to the standard row of the same table
     * @param string $std_tbl the alias of the standard row e.g. "s"
     * @param string $usr_tbl the alias of the row of the user in the language e.g. "lu"
     * @param string $own_tbl the alias of the row of the owner in the language e.g. "lo"
     * @return string e.g. " LEFT JOIN user_words lu ON s.word_id = lu.word_id AND lu.user_id = $1 AND lu.language_id = $2 ..."
     */
    private function language_join_sql(string $std_tbl, string $usr_tbl, string $own_tbl): string
    {
        $usr_tbl_name = $this->name_sql_esc(sql_db::USER_PREFIX . $this->table);
        $owner = $std_tbl . '.' . user_db::FLD_ID;
        $result = '';
        foreach ([$usr_tbl => $this->join_usr_par_name, $own_tbl => $owner] as $tbl => $usr) {
            $result .= ' ' . sql::LEFT_JOIN . ' ' . $usr_tbl_name . ' ' . $tbl
                . ' ' . sql::ON . ' ' . $std_tbl . '.' . $this->id_field . ' = ' . $tbl . '.' . $this->id_field
                . ' ' . sql::AND . ' ' . $tbl . '.' . user_db::FLD_ID . ' = ' . $usr
                . ' ' . sql::AND . ' ' . $tbl . '.' . language::FLD_ID . ' = ' . $this->lan_par_name;
        }
        return $result;
    }

    /**
     * @param string $class the class of a sandbox object e.g. word::class
     * @return bool true if the user table of the class has the language in its key, so it can hold one row per language
     */
    function has_language_key(string $class): bool
    {
        $result = false;
        $fld_lst_const = $class . '::FLD_LST_MUST_BUT_USER_CAN_CHANGE';
        if (defined($fld_lst_const)) {
            $fld_names = array_column(constant($fld_lst_const), self::FLD_POS_NAME);
            $result = in_array(language::FLD_ID, $fld_names);
        }
        return $result;
    }

    /**
     * remember a joined type whose user table has the language in its key
     * because the join is created later with the type name, which does no longer name the class
     * @param string $join_class the class of the joined user table e.g. view::class
     */
    private function add_join_language(string $join_class): void
    {
        if ($this->has_language_key($join_class)) {
            $this->join_lan_types[] = $this->class_to_name($join_class);
        }
    }

    /**
     * the condition that only the row of the default language of a user table is used
     * as a fixed value and not a parameter, so that the parameters of the statement stay the same
     * @param string $tbl_chr the alias of the user table e.g. "u" or empty if the statement has only the user table
     * @return string the sql condition e.g. " AND u.language_id = 1"
     */
    private function and_default_language(string $tbl_chr = ''): string
    {
        $fld = language::FLD_ID;
        if ($tbl_chr != '') {
            $fld = $tbl_chr . '.' . $fld;
        }
        return ' ' . sql::AND . ' ' . $fld . ' = ' . languages::DEFAULT_ID;
    }

    /**
     * the condition that a write of a user row changes only the row of its language (set_language):
     * the default language as a fixed value like the reads, the language of a translation as a parameter
     * @param bool $use_named_par true for the parameter name of a sql function e.g. _language_id
     * @return string e.g. " AND language_id = 1" or " AND language_id = _language_id"
     */
    private function and_language(bool $use_named_par): string
    {
        if ($this->lan_id == languages::DEFAULT_ID) {
            $result = $this->and_default_language();
        } else {
            $par_name = sql::PAR_PREFIX . language::FLD_ID;
            if (!$use_named_par) {
                $this->add_par(sql_par_type::INT, $this->lan_id, language::FLD_ID);
                $par_name = $this->par_name($this->par_lst->count());
            }
            $result = ' ' . sql::AND . ' ' . language::FLD_ID . ' = ' . $par_name;
        }
        return $result;
    }

    /**
     * the part of the delete function of an object that deletes its translations of every user and language,
     * because a user row of another language keeps the foreign key to the deleted standard row (rule 4: each
     * row gets a change log entry with the language and the old name); called with the user table set
     *
     * @param string $name_fld the name field of the object e.g. word_name
     * @param string $fld_id_fld the field of the function parameter with the change field id of the name in the user table
     * @return string e.g. "INSERT INTO changes (...) SELECT _user_id, ..., language_id FROM user_words WHERE word_id = _word_id AND language_id <> 1; DELETE FROM user_words WHERE ..."
     */
    function sql_delete_translations(string $name_fld, string $fld_id_fld): string
    {
        $id_fld = $this->id_field_name();
        $where = ' ' . sql::WHERE . ' ' . $id_fld . ' = ' . sql::PAR_PREFIX . $id_fld
            . ' ' . sql::AND . ' ' . language::FLD_ID . ' <> ' . languages::DEFAULT_ID;
        $log_fld_lst = [
            user_db::FLD_ID,
            change_action::FLD_ID,
            change::FLD_FIELD_ID,
            change::FLD_OLD_VALUE,
            change_log::FLD_ROW_ID,
            language::FLD_ID
        ];
        $log_val_lst = [
            sql::PAR_PREFIX . user_db::FLD_ID,
            sql::PAR_PREFIX . change_action::FLD_ID,
            sql::PAR_PREFIX . $fld_id_fld,
            $name_fld,
            $id_fld,
            language::FLD_ID
        ];
        $log_tbl = $this->get_table_name(change::class);
        $sql = sql::INSERT . ' ' . sql::INTO . ' ' . $log_tbl . ' (' . implode(', ', $log_fld_lst) . ') '
            . sql::SELECT . ' ' . implode(', ', $log_val_lst) . ' ' . sql::FROM . ' ' . $this->table . $where . ';';
        $sql .= ' ' . sql::DELETE . ' ' . $this->table . $where . ';';
        return $sql;
    }

    /**
     * @return bool true if the next statement writes to the user table of a class that has one row per language
     */
    private function is_usr_table_with_language(): bool
    {
        $is_usr_tbl = str_starts_with($this->table, sql_db::USER_PREFIX);
        return ($is_usr_tbl and $this->has_language_key($this->class));
    }

    /**
     * @param string|array|float|int|DateTime|null $fld_val the field value to detect the sql parameter type that should be used
     * @return sql_par_type the prime sql parameter type
     */
    public function get_sql_par_type(string|array|float|int|DateTime|null $fld_val): sql_par_type
    {
        $text_type = sql_par_type::TEXT;
        if ($fld_val == sql::NOW) {
            $text_type = sql_par_type::TIME;
        }
        return match (gettype($fld_val)) {
            "NULL", 'string' => $text_type,
            'double' => sql_par_type::FLOAT,
            'array' => sql_par_type::INT_LIST,
            default => sql_par_type::INT,
        };
    }

    /**
     * add a parameter for a prepared query
     * @param sql_par_type $par_type the SQL parameter type used e.g. for Postgres as int or text
     * @param string|null $value the int, float value or text value that is used for the concrete execution of the query or null for a null-safe compare
     * @param string $name the field name as used for the where condition including the table name if needed
     */
    private function add_par(
        sql_par_type $par_type,
        ?string      $value,
        string       $name = ''
    ): void
    {
        $this->par_lst->add_field($name, $value, $par_type);
    }

    /**
     * @return int with the last add parameter position (count minus 1 because the array starts with zero)
     */
    private function get_par_pos(): int
    {
        return $this->par_lst->count() - 1;
    }

    /**
     * convert an array of int values to a sql string that can be used for an IN condition
     * @param array $int_array
     * @return string
     */
    private function int_array_to_sql_string(array $int_array): string
    {
        return "{" . implode(",", $int_array) . "}";
    }

    /**
     * convert an array of int values to a sql string that can be used for an IN condition
     * @param array $str_array
     * @return string
     */
    private function str_array_to_sql_string(array $str_array): string
    {
        $str_array = $this->str_array_quote($str_array);
        return "{" . implode(",", $str_array) . "}";
    }

    /**
     * quote each text as an element of a postgres array literal, because a name may contain
     * a comma, a quote, a backslash, a brace or be the word NULL (see sql_db::mysql_list_entries)
     * @param array $str_array the texts of the list e.g. the names
     * @return array the texts in double quotes with the backslash and the double quote escaped
     */
    private function str_array_quote(array $str_array): array
    {
        $result = [];
        foreach ($str_array as $key => $txt) {
            $result[$key] = '"' . addcslashes((string)$txt, '"\\') . '"';
        }
        return $result;
    }

    /**
     * escape the like wildcards of a user text, so that the text is matched as it is;
     * the backslash is the default escape character of the like of postgres and mysql
     * only the single wildcard is kept, which the frontend sends to select all (ListBase::PATTERN_ALL)
     * @param string $txt the user text e.g. a search pattern
     * @return string the text with the backslash, the percent sign and the underscore escaped
     */
    function like_esc(string $txt): string
    {
        $result = $txt;
        if ($txt != sql::WILDCARD) {
            $result = addcslashes($txt, '\\%_');
        }
        return $result;
    }

    /**
     * add the wildcards to an already escaped text for the like match of the parameter type
     * @param sql_par_type $spt LIKE_R for "starts with", LIKE_L for "ends with" or LIKE and LIKE_OR for "contains"
     * @param string $txt the escaped text or an internal pattern
     * @return string the pattern for the like match
     */
    private function like_pattern(sql_par_type $spt, string $txt): string
    {
        $result = sql::WILDCARD . $txt . sql::WILDCARD;
        if ($spt == sql_par_type::LIKE_R) {
            $result = $txt . sql::WILDCARD;
        } elseif ($spt == sql_par_type::LIKE_L) {
            $result = sql::WILDCARD . $txt;
        }
        return $result;
    }

    // TODO Prio 3 test where this is needed
    private function str_array_esc_high_quote(array $str_array): array
    {
        $result = [];
        foreach ($str_array as $key => $txt) {
            if (str_contains($txt, "'")) {
                $txt = str_replace("'", "''", $txt);
            }
            $result[$key] = $txt;
        }
        return $result;
    }

    /*
    // TODO Prio 3 test where this is needed
    private function str_array_esc_dollar(array $str_array): array
    {
        $result = [];
        foreach ($str_array as $key => $txt) {
            if (str_contains($txt, "$")) {
                $txt = str_replace("'", "''", $txt);
            }
            $result[$key] = $txt;
        }
        return $result;
    }
    */

    /**
     * create the field statement based on the fields
     * @param bool $has_id
     * @param bool $union true if e.g. int fields should be converted to a text field to be able to union mixed fields
     * @param bool $num_id true if the id is numeric of a field where the id might be a text e.g. the group_id
     * @return string the sql field statement
     */
    private function fields(
        bool $has_id,
        bool $union,
        bool $num_id
    ): string
    {
        // init
        $result = '';
        $field_lst = [];
        $usr_field_lst = [];

        if ($has_id) {
            // start with the dummy id field
            if ($this->id_field_dummy != '') {
                if (is_array($this->id_field)) {
                    foreach ($this->id_field_dummy as $id_fld) {
                        $field_lst[] = $id_fld;
                    }
                } else {
                    $field_lst[] = $this->id_field_dummy;
                }
            }

            // add the fields that part of all standard tables so id and name on top of the field list
            if (is_array($this->id_field)) {
                foreach ($this->id_field as $id_fld) {
                    $field_lst[] = $id_fld;
                }
            } else {
                $field_lst[] = $this->id_field;
            }

            // add the dummy usr id fields
            if ($this->id_field_usr_dummy != '') {
                if (is_array($this->id_field_usr_dummy)) {
                    foreach ($this->id_field_usr_dummy as $id_fld) {
                        $field_lst[] = $id_fld;
                    }
                } else {
                    $field_lst[] = $this->id_field_usr_dummy;
                }
            }

            // add the dummy num id fields
            if (is_array($this->id_field_num_dummy)) {
                foreach ($this->id_field_num_dummy as $id_fld) {
                    $field_lst[] = $id_fld;
                }
            }

            if ($this->usr_query) {
                // user can change the name of an object, that's why the target field list is either $usr_field_lst or $field_lst
                if (!in_array($this->class, self::DB_TYPES_NOT_NAMED)) {
                    $usr_field_lst[] = $this->name_field();
                }
                if (!$this->all_query) {
                    $field_lst[] = user_db::FLD_ID;
                }
            } else {
                if (!in_array($this->class, self::DB_TYPES_NOT_NAMED)) {
                    $field_lst[] = $this->name_field();
                }
            }
            // user cannot change the links like they can change the name, instead a link is removed and another link is created
            if (in_array($this->class, sql_db::DB_TYPES_LINK)) {
                // allow also using the set_fields method for link fields e.g. for more complex where cases
                if ($this->id_from_field <> '') {
                    $field_lst[] = $this->id_from_field;
                }
                if ($this->id_to_field <> '') {
                    $field_lst[] = $this->id_to_field;
                }
                if ($this->id_link_field <> '') {
                    $field_lst[] = $this->id_link_field;
                }
            }

            // add the given fields at the end
            foreach ($this->field_lst_num_dummy as $field) {
                if (!in_array($field, $field_lst)) {
                    $field_lst[] = $field;
                }
            }
            // add the given fields at the end
            foreach ($this->field_lst as $field) {
                if (!in_array($field, $field_lst)) {
                    $field_lst[] = $field;
                }
            }

            $this->field_lst = $field_lst;

            // add the given user fields at the end
            foreach ($this->usr_field_lst as $field) {
                $usr_field_lst[] = $field;
            }
            $this->usr_field_lst = $usr_field_lst;
        }

        // add normal fields
        foreach ($this->field_lst as $field) {
            // escape the field name
            if (is_array($field)) {
                $fld_lst = array();
                foreach ($field as $fld) {
                    $fld_lst[] = $this->name_sql_esc($fld);
                }
                $field = $fld_lst;
            } else {
                $field = $this->name_sql_esc($field);
            }
            $result = $this->sep($result);

            // dummy id fields
            $fld_used = false;
            if ($this->id_field_dummy != '') {
                if (is_array($this->id_field_dummy)) {
                    if (in_array($field, $this->id_field_dummy)) {
                        if ($this->db_type() == sql_db::POSTGRES) {
                            $result .= " '' " . sql::AS . " " . $field;
                        } else {
                            $result .= " NULL " . sql::AS . " " . $field;
                        }
                        $fld_used = true;
                    }
                } else {
                    if ($field == $this->id_field_dummy) {
                        if ($this->db_type() == sql_db::POSTGRES) {
                            $result .= " '' " . sql::AS . " " . $field;
                        } else {
                            $result .= " NULL " . sql::AS . " " . $field;
                        }
                        $fld_used = true;
                    }
                }
            }

            if (!$fld_used) {
                if ($this->id_field_num_dummy != '') {
                    if (is_array($this->id_field_num_dummy)) {
                        if (in_array($field, $this->id_field_num_dummy)) {
                            $result .= ' 0 ' . sql::AS . ' ' . $field;
                            $fld_used = true;
                        }
                    } else {
                        if ($field == $this->id_field_num_dummy) {
                            $result .= ' 0 ' . sql::AS . ' ' . $field;
                            $fld_used = true;
                        }
                    }
                }
            }

            if (!$fld_used) {
                if ($this->id_field_usr_dummy != '') {
                    if (is_array($this->id_field_usr_dummy)) {
                        if (in_array($field, $this->id_field_usr_dummy)) {
                            if ($this->db_type() == sql_db::POSTGRES) {
                                $result .= " '' " . sql::AS . " " . $field;
                            } else {
                                $result .= " NULL " . sql::AS . " " . $field;
                            }
                            $fld_used = true;
                        }
                    } else {
                        if ($field == $this->id_field_usr_dummy) {
                            if ($this->db_type() == sql_db::POSTGRES) {
                                $result .= " '' " . sql::AS . " " . $field;
                            } else {
                                $result .= " NULL " . sql::AS . " " . $field;
                            }
                            $fld_used = true;
                        }
                    }
                }
            }

            // add datetime num fields
            if (!$fld_used) {
                if ($this->field_lst_num_dummy != '') {
                    if (is_array($this->field_lst_num_dummy)) {
                        if (in_array($field, $this->field_lst_num_dummy)) {
                            $result .= $this->dummy_value($field) . sql::AS . " " . $field;
                            $fld_used = true;
                        }
                    } else {
                        if ($field == $this->field_lst_num_dummy) {
                            $result .= $this->dummy_value($field) . sql::AS . " " . $field;
                            $fld_used = true;
                        }
                    }
                }
            }

            if (!$fld_used) {
                if ($this->usr_query or $this->join_type != '') {
                    if ($union) {
                        if (in_array($field, def::MIXED_ID_FIELDS) and $num_id) {
                            if ($this->db_type() == sql_db::POSTGRES) {
                                $result .= ' ' . sql_db::STD_TBL . '.' . $field . sql::CAST_TEXT_PG;
                            } else {
                                $result .= ' ' . sql::CAST_TEXT_START . sql_db::STD_TBL . '.' . $field . sql::CAST_TEXT_END;
                            }
                        } else {
                            $result .= ' ' . sql_db::STD_TBL . '.' . $field;
                        }
                    } else {
                        $result .= ' ' . sql_db::STD_TBL . '.' . $field;
                    }
                    if ($field == $this->id_field) {
                        // add the user sandbox id for user sandbox queries to find out if the user sandbox has already been created
                        if ($this->all_query) {
                            $result = $this->sep($result);
                            $result .= ' ' . sql_db::USR_TBL . '.' . user_db::FLD_ID;
                        } else {
                            if ($this->usr_query) {
                                $result = $this->sep($result);
                                $result .= ' ' . sql_db::USR_TBL . '.' . $field . ' '
                                    . sql::AS . ' ' . sql_db::USER_PREFIX . $this->id_field;
                            }
                        }
                    }
                } else {
                    $result .= ' ' . $field;
                }
            }

        }

        // select the owner of the standard values in case of an overview query
        if ($this->all_query) {
            $result = $this->sep($result);
            $result .= ' ' . sql_db::STD_TBL . '.' . user_db::FLD_ID . ' '
                . sql::AS . ' owner_id';
        }

        // add group fields
        foreach ($this->grp_field_lst as $field) {
            $field = $this->name_sql_esc($field);
            $result = $this->sep($result);
            // TODO Prio 2 add min
            $result .= ' max(' . sql_db::GRP_TBL . '.' . $field . ') ' . sql::AS . ' ' . sql::MAX_PREFIX . $field;
        }

        // add join fields
        foreach ($this->join_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= ' ' . sql_db::LNK_TBL . '.' . $field_esc;
            if ($this->join_force_rename) {
                $result .= ' ' . sql::AS . ' ' . $this->name_sql_esc($field . '1');
            } elseif ($this->usr_query and $this->join_usr_query) {
                $result = $this->sep($result);
                $result .= ' ' . sql_db::ULK_TBL . '.' . $field_esc;
                // switched off because at the moment only the change sum should be calculated
                //} elseif ($this->join_sub_query) {
                //$result = $this->sep($result);
                //$result .= ' ' . sql_db::GRP_TBL . '.' . $field_esc;
            }
        }

        // add second join fields
        foreach ($this->join2_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= ' ' . sql_db::LNK2_TBL . '.' . $field_esc;
            if ($this->join2_force_rename) {
                $result .= ' ' . sql::AS . ' ' . $this->name_sql_esc($field . '2');
            } elseif ($this->usr_query and $this->join2_usr_query) {
                $result = $this->sep($result);
                $result .= ' ' . sql_db::ULK2_TBL . '.' . $field_esc;
            } elseif ($this->join2_sub_query) {
                $result = $this->sep($result);
                $result .= ' ' . sql_db::GRP_TBL . '.' . $field_esc;
            }
        }

        // add third join fields
        foreach ($this->join3_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= ' ' . sql_db::LNK3_TBL . '.' . $field_esc;
            if ($this->join3_force_rename) {
                $result .= ' ' . sql::AS . ' ' . $this->name_sql_esc($field . '3');
            } elseif ($this->usr_query and $this->join3_usr_query) {
                $result = $this->sep($result);
                $result .= ' ' . sql_db::ULK3_TBL . '.' . $field_esc;
            } elseif ($this->join3_sub_query) {
                $result = $this->sep($result);
                $result .= ' ' . sql_db::GRP_TBL . '.' . $field_esc;
            }
        }

        // add fourth join fields
        foreach ($this->join4_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= ' ' . sql_db::LNK4_TBL . '.' . $field_esc;
            if ($this->join4_force_rename) {
                $result .= ' ' . sql::AS . ' ' . $this->name_sql_esc($field . '4');
            } elseif ($this->usr_query and $this->join4_usr_query) {
                if ($result != '') {
                    $result .= ', ';
                }
                $result .= ' ' . sql_db::ULK4_TBL . '.' . $field_esc;
            } elseif ($this->join4_sub_query) {
                $result = $this->sep($result);
                $result .= ' ' . sql_db::GRP_TBL . '.' . $field_esc;
            }
        }

        // add user-specific fields
        foreach ($this->usr_field_lst as $field) {
            $result = $this->sep($result);
            if ($this->lan_query) {
                $result .= $this->set_field_usr_text_lan($field);
            } else {
                $field = $this->name_sql_esc($field);
                $result .= $this->set_field_usr_text($field);
            }
        }

        // add user-specific numeric fields
        foreach ($this->usr_num_field_lst as $field) {
            $field = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= $this->set_field_usr_num($field);
        }

        // add user-specific geo point fields
        foreach ($this->usr_geo_field_lst as $field) {
            $field = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= $this->set_field_usr_geo($field);
        }

        // add user-specific boolean fields
        foreach ($this->usr_bool_field_lst as $field) {
            $field = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= $this->set_field_usr_bool($field);
        }

        // add user-specific join fields
        foreach ($this->join_usr_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            if ($this->join_force_rename) {
                $result .= $this->set_field_usr_text($field_esc, sql_db::LNK_TBL, sql_db::ULK_TBL, $this->name_sql_esc($field . '1'));
            } else {
                $result .= $this->set_field_usr_text($field_esc, sql_db::LNK_TBL, sql_db::ULK_TBL);
            }
        }

        // add user-specific geo point join fields
        foreach ($this->join_usr_geo_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            if ($this->join_force_rename) {
                $result .= $this->set_field_usr_geo($field_esc, sql_db::LNK_TBL, sql_db::ULK_TBL, $this->name_sql_esc($field . '1'));
            } else {
                $result .= $this->set_field_usr_geo($field_esc, sql_db::LNK_TBL, sql_db::ULK_TBL);
            }
        }

        // add user-specific numeric join fields
        foreach ($this->join_usr_num_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            if ($this->join_force_rename) {
                $result .= $this->set_field_usr_num($field_esc, sql_db::LNK_TBL, sql_db::ULK_TBL, $this->name_sql_esc($field . '1'));
            } else {
                $result .= $this->set_field_usr_num($field_esc, sql_db::LNK_TBL, sql_db::ULK_TBL);
            }
        }

        // add user-specific second join fields
        foreach ($this->join2_usr_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= $this->set_field_usr_text($field_esc, sql_db::LNK2_TBL, sql_db::ULK2_TBL, $this->name_sql_esc($field . '2'));
        }

        // add user-specific numeric second join fields
        foreach ($this->join2_usr_num_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= $this->set_field_usr_num($field_esc, sql_db::LNK2_TBL, sql_db::ULK2_TBL, $this->name_sql_esc($field . '2'));
        }

        // add user-specific third join fields
        foreach ($this->join3_usr_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= $this->set_field_usr_text($field_esc, sql_db::LNK3_TBL, sql_db::ULK3_TBL, $this->name_sql_esc($field . '3'));
        }

        // add user-specific numeric third join fields
        foreach ($this->join3_usr_num_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= $this->set_field_usr_num($field_esc, sql_db::LNK3_TBL, sql_db::ULK3_TBL, $this->name_sql_esc($field . '3'));
        }

        // add user-specific fourth join fields
        foreach ($this->join4_usr_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= $this->set_field_usr_text($field_esc, sql_db::LNK4_TBL, sql_db::ULK4_TBL, $this->name_sql_esc($field . '4'));
        }

        // add user-specific numeric fourth join fields
        foreach ($this->join4_usr_num_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= $this->set_field_usr_num($field_esc, sql_db::LNK4_TBL, sql_db::ULK4_TBL, $this->name_sql_esc($field . '4'));
        }

        // add user-specific count join fields
        foreach ($this->join_usr_count_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result .= $this->set_field_usr_count($result, $field_esc, sql_db::LNK_TBL, $this->name_sql_esc($field . '_count'));
        }

        foreach ($this->usr_only_field_lst as $field) {
            $field = $this->name_sql_esc($field);
            $result = $this->sep($result);
            if ($field == sandbox::FLD_CHANGE_USER) {
                $result .= ' ' . sql_db::USR_TBL . '.' . user_db::FLD_ID . ' ' . sql::AS . ' ' . $field;
            } else {
                $result .= ' ' . sql_db::USR_TBL . '.' . $field;
            }
        }

        // add datetime dummy fields
        foreach ($this->field_lst_date_dummy as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= $this->set_field_date_dummy($field_esc);
        }

        // add numeric dummy fields
        foreach ($this->field_lst_dummy as $field) {
            $field_esc = $this->name_sql_esc($field);
            $result = $this->sep($result);
            $result .= $this->set_field_num_dummy($field_esc);
        }

        return $result;
    }

    /**
     * create the "FROM" SQL statement based on the type
     * @param string $fields with a list of the query result field names for the group statement
     * @param int $par_offset in case of a sub query the number of parameter set until here of the main query
     * @return string the sql statement
     */
    private function from(string $fields, int $par_offset = 0): string
    {
        $result = '';
        $join_id_field = '';
        if ($this->grp_query) {
            $sc_sub = clone $this;
            $sc_sub->set_class($this->class);
            $sc_sub->sub_query = true;
            $sc_sub->set_usr($this->usr_id);
            $sc_sub->set_usr_num_fields($this->grp_field_lst);
            // move parameter to the sub query if possible
            $sc_sub->par_lst = $this->par_lst;
            $sc_sub->par_where = $this->par_where;

            $result = ' ' . sql::FROM . ' ( ' . $sc_sub->sql(0, false) . ' ) ' . sql::AS . ' ' . sql_db::GRP_TBL;
        }
        if ($this->join_type <> '') {
            if ($this->join_sub_query) {
                $join_table_name = $this->join_type;
                $join_from_id_field = $this->join_field;
                $join_id_field = $this->join_field;
            } else {
                $join_table_name = $this->name_sql_esc($this->get_table_name($this->join_type));
                $join_id_field = $this->name_sql_esc($this->get_id_field_name($this->join_type));
                if ($this->join_field == '') {
                    $join_from_id_field = $join_id_field;
                } else {
                    $join_from_id_field = $this->join_field;
                }
            }
            if ($this->join_to_field != '') {
                $join_id_field = $this->join_to_field;
            }
            if (count($this->join_usr_count_field_lst) > 0) {
                $field_sql = '';
                foreach ($this->field_lst as $field_name) {
                    if ($field_sql != '') {
                        $field_sql .= ', ';
                    }
                    $field_sql .= sql_db::LNK_TBL . '.' . $field_name;
                }
                $field_count_sql = '';
                $field_order_sql = '';
                foreach ($this->join_usr_count_field_lst as $field_name) {
                    if ($field_count_sql != '') {
                        $field_count_sql .= ', ';
                    }
                    if ($field_order_sql != '') {
                        $field_order_sql .= ', ';
                    }
                    $field_name_as = $field_name . '_count';
                    $field_count_sql .= 'count(' . sql_db::LNK_TBL . '.' . $field_name . ') ' . sql::AS . ' ' . $field_name_as;
                    $field_order_sql .= $field_name_as;
                }
                if (count($this->join_usr_count_field_lst) > 0) {
                    $result .= ' ' . sql::FROM . ' ' . $this->name_sql_esc($this->table) . ' ' . sql_db::STD_TBL;
                    $result .= ' LEFT JOIN ' . sql_db::TBL_USER_PREFIX . $join_table_name . ' ' . sql_db::LNK_TBL;
                    $result .= ' ON ' . sql_db::LNK_TBL . '.' . $join_from_id_field . ' = ' . sql_db::STD_TBL . '.' . $join_id_field;
                    $this->add_par(sql_par_type::INT, $this->usr_id);
                    $result .= ' WHERE ' . sql_db::STD_TBL . '.' . $join_from_id_field . ' = ' . $this->par_name() . ' ';
                    $result .= ' GROUP BY ' . $fields . ' ';
                    $result .= ' ) ' . sql::AS . ' ' . sql_db::STD_TBL;
                    $this->order = ' ORDER BY ' . $field_order_sql . ' DESC';
                } else {
                    $result = ' ' . sql::FROM . ' ( ' . sql::SELECT . ' ' . $this->name_sql_esc($this->table);
                    $result .= ' LEFT JOIN ' . $join_table_name . ' ' . sql_db::LNK_TBL;
                    $result .= ' ON ' . sql_db::STD_TBL . '.' . $join_from_id_field . ' = ' . sql_db::LNK_TBL . '.' . $join_id_field;
                    $this->add_par(sql_par_type::INT, $this->usr_id);
                    $result .= ' WHERE ' . sql_db::STD_TBL . '.' . $join_from_id_field . ' = ' . $this->par_name() . ' ';
                    $result .= ' GROUP BY ' . $field_sql . ' ';
                    $result .= ' ) ' . sql::AS . ' c1';
                    $this->order = $field_order_sql . ' DESC';
                }
            } else {
                $this->join .= ' LEFT JOIN ' . $join_table_name . ' ' . sql_db::LNK_TBL;
                $this->join .= ' ON ' . sql_db::STD_TBL . '.' . $join_from_id_field . ' = ' . sql_db::LNK_TBL . '.' . $join_id_field;
                if ($this->usr_query and $this->join_usr_fields) {
                    $this->join .= ' LEFT JOIN ' . sql_db::TBL_USER_PREFIX . $join_table_name . ' ' . sql_db::ULK_TBL;
                    $this->join .= ' ON ' . sql_db::LNK_TBL . '.' . $join_id_field . ' = ' . sql_db::ULK_TBL . '.' . $join_id_field;
                    if (!$this->all_query) {
                        $this->join .= ' ' . sql::AND . ' ' . sql_db::ULK_TBL . '.' . user_db::FLD_ID . ' = ';
                        if ($this->query_name == '') {
                            $this->join .= $this->usr_view_id;
                        } else {
                            $this->add_join_usr_par();
                            $this->join .= $this->join_usr_par_name;
                        }
                    }
                    if (in_array($this->join_type, $this->join_lan_types)) {
                        $this->join .= $this->and_default_language(sql_db::ULK_TBL);
                    }
                }
                if ($this->join_select_field != '') {
                    if ($this->where == '') {
                        $this->where = ' WHERE ';
                    } else {
                        $this->where .= ' ' . sql::AND . ' ';
                    }
                    $this->add_par(sql_par_type::INT, $this->join_select_id);
                    $this->where .= sql_db::LNK_TBL . '.' . $this->join_select_field . ' = ' . $this->par_name();
                }
            }
        }
        if ($this->join2_type <> '') {
            $join2_table_name = $this->name_sql_esc($this->get_table_name($this->join2_type));
            $join2_id_field = $this->name_sql_esc($this->get_id_field_name($this->join2_type));
            if ($this->join2_field == '') {
                $join2_from_id_field = $join2_id_field;
            } else {
                $join2_from_id_field = $this->join2_field;
            }
            if ($this->join2_to_field != '') {
                $join2_id_field = $this->join2_to_field;
            }
            $this->join .= ' LEFT JOIN ' . $join2_table_name . ' ' . sql_db::LNK2_TBL;
            $this->join .= ' ON ' . sql_db::STD_TBL . '.' . $join2_from_id_field . ' = ' . sql_db::LNK2_TBL . '.' . $join2_id_field;
            if ($this->usr_query and $this->join2_usr_fields) {
                $this->join .= ' LEFT JOIN ' . sql_db::TBL_USER_PREFIX . $join2_table_name . ' ' . sql_db::ULK2_TBL;
                $this->join .= ' ON ' . sql_db::LNK2_TBL . '.' . $join2_id_field . ' = ' . sql_db::ULK2_TBL . '.' . $join2_id_field;
                if (!$this->all_query) {
                    $this->join .= ' ' . sql::AND . ' ' . sql_db::ULK2_TBL . '.' . user_db::FLD_ID . ' = ';
                    if ($this->query_name == '') {
                        $this->join .= $this->usr_view_id;
                    } else {
                        $this->add_join_usr_par();
                        $this->join .= $this->join_usr_par_name;
                    }
                }
                if (in_array($this->join2_type, $this->join_lan_types)) {
                    $this->join .= $this->and_default_language(sql_db::ULK2_TBL);
                }
            }
            if ($this->join2_select_field != '') {
                if ($this->where == '') {
                    $this->where = ' WHERE ';
                } else {
                    $this->where .= ' ' . sql::AND . ' ';
                }
                $this->add_par(sql_par_type::INT, $this->join2_select_id);
                $this->where .= sql_db::LNK2_TBL . '.' . $this->join2_select_field . ' = ' . $this->par_name();
            }
        }
        if ($this->join3_type <> '') {
            $join3_table_name = $this->name_sql_esc($this->get_table_name($this->join3_type));
            $join3_id_field = $this->name_sql_esc($this->get_id_field_name($this->join3_type));
            if ($this->join3_field == '') {
                $join3_from_id_field = $join3_id_field;
            } else {
                $join3_from_id_field = $this->join3_field;
            }
            if ($this->join3_to_field != '') {
                $join3_id_field = $this->join3_to_field;
            }
            $this->join .= ' LEFT JOIN ' . $join3_table_name . ' ' . sql_db::LNK3_TBL;
            $this->join .= ' ON ' . sql_db::STD_TBL . '.' . $join3_from_id_field . ' = ' . sql_db::LNK3_TBL . '.' . $join3_id_field;
            if ($this->usr_query and $this->join3_usr_fields) {
                $this->join .= ' LEFT JOIN ' . sql_db::TBL_USER_PREFIX . $join3_table_name . ' ' . sql_db::ULK3_TBL;
                $this->join .= ' ON ' . sql_db::LNK3_TBL . '.' . $join3_id_field . ' = ' . sql_db::ULK3_TBL . '.' . $join3_id_field;
                if (!$this->all_query) {
                    $this->join .= ' ' . sql::AND . ' ' . sql_db::ULK3_TBL . '.' . user_db::FLD_ID . ' = ';
                    if ($this->query_name == '') {
                        $this->join .= $this->usr_view_id;
                    } else {
                        $this->add_join_usr_par();
                        $this->join .= $this->join_usr_par_name;
                    }
                }
                if (in_array($this->join3_type, $this->join_lan_types)) {
                    $this->join .= $this->and_default_language(sql_db::ULK3_TBL);
                }
            }
            if ($this->join3_select_field != '') {
                if ($this->where == '') {
                    $this->where = ' WHERE ';
                } else {
                    $this->where .= ' ' . sql::AND . ' ';
                }
                $this->add_par(sql_par_type::INT, $this->join3_select_id);
                $this->where .= sql_db::LNK3_TBL . '.' . $this->join3_select_field . ' = ' . $this->par_name();
            }
        }
        if ($this->join4_type <> '') {
            $join4_table_name = $this->name_sql_esc($this->get_table_name($this->join4_type));
            $join4_id_field = $this->name_sql_esc($this->get_id_field_name($this->join4_type));
            if ($this->join4_field == '') {
                $join4_from_id_field = $join4_id_field;
            } else {
                $join4_from_id_field = $this->join4_field;
            }
            if ($this->join4_to_field != '') {
                $join4_id_field = $this->join4_to_field;
            }
            $this->join .= ' LEFT JOIN ' . $join4_table_name . ' ' . sql_db::LNK4_TBL;
            $this->join .= ' ON ' . sql_db::STD_TBL . '.' . $join4_from_id_field . ' = ' . sql_db::LNK4_TBL . '.' . $join4_id_field;
            if ($this->usr_query and $this->join4_usr_fields) {
                $this->join .= ' LEFT JOIN ' . sql_db::TBL_USER_PREFIX . $join4_table_name . ' ' . sql_db::ULK4_TBL;
                $this->join .= ' ON ' . sql_db::LNK4_TBL . '.' . $join4_id_field . ' = ' . sql_db::ULK4_TBL . '.' . $join4_id_field;
                if (!$this->all_query) {
                    $this->join .= ' ' . sql::AND . ' ' . sql_db::ULK4_TBL . '.' . user_db::FLD_ID . ' = ';
                    if ($this->query_name == '') {
                        $this->join .= $this->usr_view_id;
                    } else {
                        $this->add_join_usr_par();
                        $this->join .= $this->join_usr_par_name;
                    }
                }
                if (in_array($this->join4_type, $this->join_lan_types)) {
                    $this->join .= $this->and_default_language(sql_db::ULK4_TBL);
                }
            }
            if ($this->join4_select_field != '') {
                if ($this->where == '') {
                    $this->where = ' WHERE ';
                } else {
                    $this->where .= ' ' . sql::AND . ' ';
                }
                $this->add_par(sql_par_type::INT, $this->join4_select_id);
                $this->where .= sql_db::LNK4_TBL . '.' . $this->join4_select_field . ' = ' . $this->par_name();
            }
        }
        if ($result == '') {
            $result = ' ' . sql::FROM . ' ' . $this->name_sql_esc($this->table);
            if ($this->join <> '') {
                $result .= ' ' . sql_db::STD_TBL;
            }
        }
        return $result;
    }

    /**
     * set the where statement based on the where list set until now
     * in case of a sub query the where condition list is resetted, but the parameter list is continued
     *
     * @return string the sql where statement or an empty string if no where condition has been added
     */
    private function where(): string
    {
        $sql_where = '';

        // reset the number of open brackets
        $open_or_flf_lst = false;

        // loop over the where fields
        $pos = 0;
        foreach ($this->par_where->lst as $key => $where_fld) {
            $par = $this->par_lst->get($where_fld->pos);
            $typ = $where_fld->typ;

            // set the closing bracket around a or field list if needed
            if ($open_or_flf_lst) {
                if (!$typ->is_or()) {
                    $sql_where .= ' ) ';
                    $open_or_flf_lst = false;
                }
            }

            // start with the where statement
            $sql_where = $this->where_start($sql_where, $typ);

            // set the opening bracket around a or field list if needed
            $is_or = $typ->is_or();

            // check if the next is an or and if yes open the bracket now
            if (!$typ->is_or()) {
                if (isset($this->par_where->lst[$key + 1])) {
                    $next_where_fld = $this->par_where->lst[$key + 1];
                    $is_or = $next_where_fld->typ->is_or();
                }
            }

            if ($is_or) {
                if (!$open_or_flf_lst) {
                    $sql_where .= ' ( ';
                    $open_or_flf_lst = true;
                }
            }

            // start with the where statement
            $sql_where .= $this->where_expression($where_fld, $par);

        }

        // close any open brackets
        if ($open_or_flf_lst) {
            $sql_where .= ' ) ';
        }

        return $sql_where;
    }

    /**
     * add WHERE to the sql statement (or OR or AND)
     * @param string $sql_where the sql where statement until now
     * @param sql_par_type $typ the parameter type
     * @return string the sql where statement with WHERE
     */
    private function where_start(string $sql_where, sql_par_type $typ): string
    {
        if (!$typ->is_function() and ($typ != sql_par_type::INT_SUB or $this->sub_query)) {
            if ($sql_where == '') {
                $sql_where = ' ' . sql::WHERE . ' ';
            } else {
                if ($typ->is_or()) {
                    $sql_where .= ' ' . sql::OR . ' ';
                } else {
                    $sql_where .= ' ' . sql::AND . ' ';
                }
            }
        }
        return $sql_where;
    }

    /**
     * @param sql_where $whp
     * @param sql_field $par
     * @return string
     */
    private function where_expression(sql_where $whp, sql_field $par): string
    {
        $sql_where = '';

        // shorten the var names
        $tbl = $whp->tbl;
        $fld = $whp->fld;
        $typ = $par->type;

        // add the standard table
        if ($tbl == null) {
            $tbl = '';
        }
        if ($tbl == '' and $this->is_multi_table()) {
            $tbl = sql_db::STD_TBL . sql::TBL_SEP;
        } else {
            // add the sql-table-field-separator to the table name
            if ($tbl != '' and !str_ends_with($tbl, sql::TBL_SEP)) {
                $tbl = $tbl . sql::TBL_SEP;
            }
        }

        // select by the user-specific name or id, which is the where of the CASE that the field
        // list uses: the user value if the user has one, else the value of the standard row
        if ($typ == sql_par_type::TEXT_USR or $typ == sql_par_type::INT_USR) {
            $sql_where .= '(' . sql_db::USR_TBL . '.';
            $sql_where .= $fld . " = " . $par->name;
            $sql_where .= ' ' . sql::OR . ' (' . sql_db::STD_TBL . '.';
            /*
            if (SQL_DB_TYPE != sql_db::POSTGRES) {
                $this->add_par(sql_par_type::TEXT, $name);
            }
            */
            $sql_where .= $fld . " = " . $par->name;
            $sql_where .= ' ' . sql::AND . ' ' . sql_db::USR_TBL . '.';
            $sql_where .= $fld . " IS NULL))";
        } elseif ($typ == sql_par_type::TEXT_USR_LIST) {
            // the same as for one user-specific text, but with one of the texts of the list
            $sql_where .= '(' . $this->list_match(sql_db::USR_TBL . '.' . $fld, $par->name);
            $sql_where .= ' ' . sql::OR . ' (' . $this->list_match(sql_db::STD_TBL . '.' . $fld, $par->name);
            $sql_where .= ' ' . sql::AND . ' ' . sql_db::USR_TBL . '.';
            $sql_where .= $fld . " IS NULL))";
        } else {
            // add the other fields
            if ($typ->is_list()) {
                $sql_where .= $this->list_match($tbl . $fld, $par->name);
            } elseif ($typ == sql_par_type::INT_SUB and $this->sub_query) {
                $sql_where .= $tbl . $fld
                    . ' = ' . $par->name;
            } elseif ($typ == sql_par_type::INT_SUB and !$this->sub_query) {
                //$par_offset--;
                $sql_where .= ''; // because added with the page statement
            } elseif ($typ == sql_par_type::INT_SUB_IN) {
                $sql_where .= $tbl . $fld . ' ' . sql::IN . ' (' . $this->sub_select($whp, $par) . ')';
            } elseif ($typ == sql_par_type::MIN
                or $typ == sql_par_type::MAX
                or $typ == sql_par_type::COUNT
                or $typ == sql_par_type::LIMIT
                or $typ == sql_par_type::OFFSET) {
                // $par_offset--;
                $sql_where .= ''; // because added with the page statement
            } elseif ($typ == sql_par_type::LIKE_R
                or $typ == sql_par_type::LIKE_L
                or $typ == sql_par_type::LIKE
                or $typ == sql_par_type::LIKE_OR) {
                $sql_where .= $tbl . $fld . ' ' . $this->like_keyword() . ' ' . $par->name;
            } elseif ($typ == sql_par_type::LIKE_KEY
                or $typ == sql_par_type::LIKE_KEY_OR) {
                $sql_where .= $this->key_match($tbl . $fld, $par->name);
            } elseif ($typ == sql_par_type::CONST) {
                // $par_offset--;
                $sql_where .= $tbl . $fld . ' = ' . $par->value;
            } elseif ($typ == sql_par_type::CONST_OR_NULL) {
                $sql_where .= ' ( ' . $tbl . $fld . ' <> ' . $par->value
                    . ' OR ' . $tbl . $fld . ' is NULL )';
            } elseif ($typ == sql_par_type::CONST_NOT) {
                //$par_offset--;
                $sql_where .= $tbl . $fld . ' <> ' . $par->value;
            } elseif ($typ == sql_par_type::CONST_NOT_IN) {
                //$par_offset--;
                $sql_where .= ' ( ' . $tbl . $fld
                    . ' NOT IN (' . $par->value . ')'
                    . ' OR ' . $tbl . $fld . ' IS NULL )';
            } elseif ($typ == sql_par_type::IS_NULL) {
                //$par_offset--;
                $sql_where .= $tbl . $fld . ' IS NULL ';
            } elseif ($typ == sql_par_type::NOT_NULL) {
                //$par_offset--;
                $sql_where .= $tbl . $fld . ' IS NOT NULL ';
            } elseif ($typ == sql_par_type::INT_NOT) {
                $sql_where .= $tbl . $fld . ' <> ' . $par->name;
            } elseif ($typ == sql_par_type::INT_NOT_OR_NULL) {
                $sql_where .= '( ' . $tbl . $fld . ' <> ' . $par->name
                    . ' OR ' . $tbl . $fld . ' IS NULL )';
            } elseif ($typ == sql_par_type::INT_NULL_SAFE) {
                $sql_where .= $tbl . $fld . $this->equal_operator($typ) . $par->name;
            } elseif ($typ == sql_par_type::INT_HIGHER or $typ == sql_par_type::TIME_HIGHER) {
                $sql_where .= $tbl . $fld . ' >= ' . $par->name;
            } elseif ($typ == sql_par_type::TIME_LOWER) {
                $sql_where .= $tbl . $fld . ' < ' . $par->name;
            } elseif ($typ == sql_par_type::INT_LOWER) {
                $sql_where .= $tbl . $fld . ' <= ' . $par->name;
            } elseif ($typ == sql_par_type::INT_SAME
                or $typ == sql_par_type::INT_SAME_OR) {
                $sql_where .= $tbl . $fld . ' = ' . $par->name;
                //$par_offset--;
            } else {
                $sql_where .= $tbl . $fld . ' = ' . $par->name;
            }

            // include rows where code_id is null
            if ($typ == sql_par_type::TEXT or $typ == sql_par_type::KEY_512) {
                if ($fld == fields::FLD_CODE_ID) {
                    if ($this->db_type == sql_db::POSTGRES) {
                        $sql_where .= ' ' . sql::AND . ' ';
                        if ($this->usr_query or $this->join <> '') {
                            $sql_where .= sql_db::STD_TBL . '.';
                        }
                        $sql_where .= fields::FLD_CODE_ID . ' IS NOT NULL';
                    }
                }
            }
        }

        // the text in a language is selected like the field: first the rows of the language, then the default
        if ($this->lan_query and ($typ == sql_par_type::TEXT_USR or $typ == sql_par_type::TEXT_USR_LIST)) {
            $sql_where = $this->where_language($sql_where, $fld, $par->name, $typ);
        }

        return $sql_where;
    }

    /**
     * the selection by a user text in a language: the text of the translation of the user, if the user has none
     * the standard translation, and the text of the default language of the user or of the standard row only if no
     * object has a translation with that text, so that the translation wins deterministically and each text of a list
     * selects either the objects with a translation of it or the object with it in the default language
     * e.g. a German user who types an English name (docs/llm/dev-log/2026-12-09_language_L4d.md, follow-up)
     *
     * @param string $sql_where the selection by the user text of the default language in brackets e.g. "(u.word_name = $3 OR ...)"
     * @param string $fld the name of the text field e.g. word_name
     * @param string $par_name the placeholder of the text or text list e.g. $3
     * @param sql_par_type $typ TEXT_USR for one text or TEXT_USR_LIST for a list of texts
     * @return string e.g. "((lu.word_name = $3 OR (lu.word_name IS NULL AND lo.word_name = $3)) OR ((u.word_name = $3 OR ...) IS TRUE AND NOT EXISTS (...)))"
     */
    private function where_language(string $sql_where, string $fld, string $par_name, sql_par_type $typ): string
    {
        $is_list = ($typ == sql_par_type::TEXT_USR_LIST);
        $translated = $this->where_translation($fld, $par_name, $is_list, self::LAN_USR_TBL, self::LAN_OWN_TBL);
        // the default name is NULL for a row without user row, which would else run the sub-select for every row
        $default_name = $sql_where . ' ' . sql::IS_TRUE;
        $default_only = $default_name . ' ' . sql::AND . ' ' . $this->where_no_translation_of_default_name($fld);
        return '(' . $translated . ' ' . sql::OR . ' (' . $default_only . '))';
    }

    /**
     * the match of a text with the translation of the user or, if the user has none, with the standard translation
     *
     * @param string $fld the name of the text field e.g. word_name
     * @param string $value the placeholder of the text or text list e.g. $3 or a field of the main query
     * @param bool $is_list true if the value is a list of texts
     * @param string $usr_tbl the alias of the row of the user in the language e.g. "lu"
     * @param string $own_tbl the alias of the row of the owner in the language e.g. "lo"
     * @return string e.g. "(lu.word_name = $3 OR (lu.word_name IS NULL AND lo.word_name = $3))"
     */
    private function where_translation(
        string $fld,
        string $value,
        bool   $is_list,
        string $usr_tbl,
        string $own_tbl
    ): string
    {
        $usr_fld = $usr_tbl . '.' . $fld;
        $own_fld = $own_tbl . '.' . $fld;
        $usr_match = $usr_fld . ' = ' . $value;
        $own_match = $own_fld . ' = ' . $value;
        if ($is_list) {
            $usr_match = $this->list_match($usr_fld, $value);
            $own_match = $this->list_match($own_fld, $value);
        }
        $usr_unset = $usr_fld . ' ' . sql::IS_NULL;
        return '(' . $usr_match . ' ' . sql::OR . ' (' . $usr_unset . ' ' . sql::AND . ' ' . $own_match . '))';
    }

    /**
     * the condition that no object of the class has a translation with the text of the row in the default language,
     * read by a sub-select with the same user and language as the joins of the language of the main query
     * an object that is excluded for the user is never shown, so its translation does not hide another object
     * the placeholders of the user and the language are given again in mysql (add_where_par_mysql_repeat)
     *
     * @param string $fld the name of the text field e.g. word_name
     * @return string e.g. "NOT EXISTS (SELECT ns.word_id FROM words ns LEFT JOIN user_words nu ... WHERE (nlu.word_name = COALESCE(u.word_name, s.word_name) OR ...) AND COALESCE(nu.excluded, ns.excluded, 0) = 0)"
     */
    private function where_no_translation_of_default_name(string $fld): string
    {
        $default_name = sql::COALESCE . '('
            . sql_db::USR_TBL . '.' . $fld . ', ' . sql_db::STD_TBL . '.' . $fld . ')';
        $chk_std = self::LAN_CHK_STD_TBL;
        $chk_where = $this->where_translation(
            $fld, $default_name, false, self::LAN_CHK_USR_TBL, self::LAN_CHK_OWN_TBL);
        // the exclusion of the user is in the user row of the default language
        $chk_usr = self::LAN_CHK_DEF_TBL;
        $usr_join = ' ' . sql::LEFT_JOIN . ' ' . $this->name_sql_esc(sql_db::USER_PREFIX . $this->table) . ' ' . $chk_usr
            . ' ' . sql::ON . ' ' . $chk_std . '.' . $this->id_field . ' = ' . $chk_usr . '.' . $this->id_field
            . ' ' . sql::AND . ' ' . $chk_usr . '.' . user_db::FLD_ID . ' = ' . $this->join_usr_par_name
            . $this->and_default_language($chk_usr);
        $not_excluded = sql::COALESCE . '(' . $chk_usr . '.' . fields::FLD_EXCLUDED
            . ', ' . $chk_std . '.' . fields::FLD_EXCLUDED . ', ' . sql::FALSE . ') = ' . sql::FALSE;
        return sql::NOT_EXISTS . ' (' . sql::SELECT . ' ' . $chk_std . '.' . $this->id_field
            . ' ' . sql::FROM . ' ' . $this->name_sql_esc($this->table) . ' ' . $chk_std
            . $usr_join . $this->language_join_sql($chk_std, self::LAN_CHK_USR_TBL, self::LAN_CHK_OWN_TBL)
            . ' ' . sql::WHERE . ' ' . $chk_where . ' ' . sql::AND . ' ' . $not_excluded . ')';
    }

    /**
     * the sub-select of an INT_SUB_IN where condition (see add_where_in_sub), which leaves out the
     * excluded rows, because an excluded row e.g. a deleted triple must not select anything
     *
     * @param sql_where $whp the where condition with the table and the fields of the sub-select
     * @param sql_field $par the parameter with the value of the filter field
     * @return string the sub-select e.g. SELECT to_phrase_id FROM triples WHERE verb_id = $1 AND ...
     */
    private function sub_select(sql_where $whp, sql_field $par): string
    {
        $from = sql::SELECT . ' ' . $whp->sub_fld . ' ' . sql::FROM . ' ' . $whp->sub_tbl;
        $filter = $whp->sub_where_fld . ' = ' . $par->name;
        $not_excluded = sql::COALESCE . '(' . fields::FLD_EXCLUDED . ', ' . sql::FALSE . ') = ' . sql::FALSE;
        return $from . ' ' . sql::WHERE . ' ' . $filter . ' ' . sql::AND . ' ' . $not_excluded;
    }

    /**
     * @param sql_par_type|string|null $typ the parameter type of the compared field
     * @return string the compare operator with spaces: null-safe for a key part that may be null
     *                e.g. the source of a user value, because "= NULL" never matches
     */
    private function equal_operator(sql_par_type|string|null $typ): string
    {
        $result = '=';
        if ($typ == sql_par_type::INT_NULL_SAFE) {
            $result = sql::NULL_SAFE_EQUAL;
            if ($this->db_type == sql_db::MYSQL) {
                $result = sql::NULL_SAFE_EQUAL_MYSQL;
            }
        }
        return ' ' . $result . ' ';
    }

    /**
     * @return string the pattern match that ignores the upper and lower case: postgres needs ILIKE, while the
     *                mysql LIKE of the default utf8 collation already ignores the case
     */
    private function like_keyword(): string
    {
        $result = sql::LIKE_LOWER_CASE;
        if ($this->db_type == sql_db::POSTGRES) {
            $result = sql::LIKE_NO_UP_CASE;
        }
        return $result;
    }

    /**
     * the case-sensitive match of the key of a phrase within a group id (see sql_par_type::LIKE_KEY):
     * a regular expression (see group_id_url::phrase_pattern), because e.g. "0U+" must not match the
     * end of "10U+"; mysql needs the match type "c", because the default collation ignores the case
     *
     * @param string $fld the group id field incl. the table alias
     * @param string $par the placeholder of the pattern
     * @return string the sql condition
     */
    function key_match(string $fld, string $par): string
    {
        $result = sql::REGEXP_LIKE . '(' . $fld . ', ' . $par . ", 'c')";
        if ($this->db_type == sql_db::POSTGRES) {
            $result = $fld . ' ' . sql::REGEXP_PG . ' ' . $par;
        }
        return $result;
    }

    /**
     * get the order SQL statement
     */
    function get_order(): string
    {
        return $this->order;
    }

    /**
     * @return bool true if the query is based on more than one table
     */
    private function is_multi_table(): bool
    {
        if ($this->usr_query
            or $this->join <> ''
            or $this->join_type <> ''
            or $this->join2_type <> '') {
            return true;
        } else {
            return false;
        }
    }

    /**
     * set the order SQL statement based on the given field name
     * @param string $order_field the name of the order field
     * @param string $direction the SQL direction name (ASC or DESC)
     * @param string $table_prefix
     * @param string $tie_field a second order field with the same direction that decides the order
     *                          of the rows with the same value in the order field, so that a query
     *                          with a row limit always returns the same rows (e.g. the change id of
     *                          the changes written in one transaction, which share the change time)
     */
    function set_order(
        string $order_field,
        string $direction = '',
        string $table_prefix = '',
        string $tie_field = ''
    ): void
    {
        if ($direction <> sql::ORDER_DESC) {
            $direction = '';
        }
        if ($table_prefix == '') {
            if ($this->usr_query
                or $this->join <> ''
                or $this->join_type <> ''
                or $this->join2_type <> '') {
                $table_prefix .= sql_db::STD_TBL . '.';
            }
        } else {
            $table_prefix .= '.';
        }

        $order_txt = trim($table_prefix . $order_field . ' ' . $direction);
        if ($tie_field != '') {
            $order_txt .= ', ' . trim($table_prefix . $tie_field . ' ' . $direction);
        }
        $this->set_order_text($order_txt);
        if ($this->all_query) {
            $this->order .= ', ' . $table_prefix . user_db::FLD_ID;
        }
    }

    /**
     * set the limit and offset SQL statement for pagination
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     */
    function set_page(int $limit = 0, int $offset = 0): void
    {
        // set default values
        if ($offset <= 0) {
            $offset = 0;
        }
        if ($limit == 0) {
            $limit = sql_db::ROW_LIMIT;
        } else {
            if ($limit <= 0) {
                $limit = sql_db::ROW_LIMIT;
            }
        }
        $this->use_page = true;
        $this->add_par(sql_par_type::LIMIT, $limit, sql_par_type::LIMIT->value);
        $this->add_par(sql_par_type::OFFSET, $offset * $limit, sql_par_type::OFFSET->value);
    }

    /**
     * @return string the page statement that needs to be created after all other parameter have been requested
     */
    function get_page(): string
    {
        $result = '';
        if ($this->use_page) {
            // assuming that limit and offset are always the last two parameters
            $result .= ' LIMIT ' . $this->par_name($this->par_count() - 1);
            $result .= ' OFFSET ' . $this->par_name($this->par_count());
        }
        return $result;
    }

    /**
     * @return int the number of parameters used excluding constants
     */
    function par_count(): int
    {
        $result = 0;
        foreach ($this->par_lst->types() as $par_type) {
            if ($par_type != sql_par_type::CONST
                and $par_type != sql_par_type::CONST_OR_NULL
                and $par_type != sql_par_type::CONST_NOT
                and $par_type != sql_par_type::CONST_NOT_IN
                and $par_type != sql_par_type::IS_NULL
                and $par_type != sql_par_type::NOT_NULL
                and $par_type != sql_par_type::MIN
                and $par_type != sql_par_type::MAX
                and $par_type != sql_par_type::COUNT) {
                $result++;
            }
        }
        return $result;
    }

    /**
     * warp the prepare clause around a given sql statement
     * @param string $sql the sql statement that should be prepared
     * @return string the prepare sql statement
     */
    function prepare_sql(string $sql, string $query_name, array $par_types): string
    {
        if ($this->db_type == sql_db::POSTGRES) {
            $par_types = $this->par_types_to_postgres($par_types);
            if ($this->used_par_types() > 0) {
                $sql = sql::PREPARE . ' ' . $query_name . ' (' . implode(', ', $par_types) . ') ' . sql::AS . ' ' . $sql;
            } else {
                $sql = sql::PREPARE . ' ' . $query_name . ' ' . sql::AS . ' ' . $sql;
            }
            $sql .= ";";
        } elseif ($this->db_type == sql_db::MYSQL) {
            $sql = sql::PREPARE . " " . $query_name . " " . sql::FROM . " '" . $sql;
            $sql .= "';";
        } else {
            log_err(sql::PREPARE . ' SQL not yet defined for SQL dialect ' . $this->db_type);
        }
        return $sql;
    }

    /**
     * create a prepared sql statement based to the already given sql creator parameters
     * @param string $sql_statement_type either SELECT, INSERT, UPDATE or DELETE
     * @return string with the SQL prepare statement for the current query
     */
    private function prepare_this_sql(
        string             $sql_statement_type = sql::SELECT,
        sql_type_list      $sc_par_lst = new sql_type_list(),
        sql_par_field_list $fvt_lst = new sql_par_field_list()
    ): string
    {
        $sql = '';
        if (!$fvt_lst->is_empty()) {
            if ($sc_par_lst->create_function()) {
                $par_string = '(' . $fvt_lst->sql_par_names($this) . ')';
                if ($this->db_type == sql_db::POSTGRES) {
                    $sql = sql::CREATE . ' ' . sql::FUNCTION . ' ' . $this->query_name . ' '
                        . $par_string . ' ';
                    if ($sc_par_lst->no_id_return()) {
                        $sql .= sql::FUNCTION_NO_RETURN;
                    } else {
                        $sql .= sql::FUNCTION_RETURN_INT . ' ';
                    }
                } else {
                    $sql = sql::DROP_MYSQL . ' ' . $this->query_name . '; ';
                    $sql .= sql::FUNCTION_MYSQL . ' ' . $this->query_name . ' '
                        . $par_string;
                    if ($sc_par_lst->no_id_return()) {
                        $sql .= sql::FUNCTION_NO_RETURN_MYSQL;
                    } else {
                        $sql .= sql::FUNCTION_RETURN_INT_MYSQL . ' ';
                    }
                }
            } else {
                log_err('SQL statement creation not yet defined for SQL ' . $sc_par_lst->dsp_id());
            }

        } else {

            // TODO Prio 2 move this to fvt_lst based

            if ($this->sub_query or $sc_par_lst->is_sub_tbl()) {
                $sql = $sql_statement_type;
            } elseif ($this->par_lst->count() > 0
                or $this->join_sub_query
                or $this->join2_sub_query
                or $this->join3_sub_query
                or $this->join4_sub_query) {
                // used for sub queries
                if ($this->query_name == '') {
                    $sql = $sql_statement_type;
                } else {
                    if ($this->db_type == sql_db::POSTGRES) {
                        if ($this->used_par_types() > 0) {
                            $par_types = $this->par_types_to_postgres();
                            if ($sql_statement_type == sql::FUNCTION) {
                                $par_string = '(' . $this->par_named_types($par_types) . ')';
                                $sql = sql::CREATE . ' ' . sql::FUNCTION . ' ' . $this->query_name . ' '
                                    . $par_string . ' ';
                                if ($sc_par_lst->no_id_return()) {
                                    $sql .= sql::FUNCTION_NO_RETURN;
                                } else {
                                    $sql .= sql::FUNCTION_RETURN_INT;
                                }
                            } else {
                                $par_string = '(' . implode(', ', $par_types) . ')';
                                $sql = sql::PREPARE . ' ' . $this->query_name . ' '
                                    . $par_string . ' ' . sql::AS . ' ' . $sql_statement_type;
                            }
                        } else {
                            $sql = sql::PREPARE . ' ' . $this->query_name . ' '
                                . sql::AS . ' ' . $sql_statement_type;
                        }
                    } elseif ($this->db_type == sql_db::MYSQL) {
                        if ($this->used_par_types() > 0) {
                            $par_types = $this->par_types_to_postgres();
                            if ($sql_statement_type == sql::FUNCTION) {
                                $par_string = '(' . $this->par_named_types($par_types) . ')';
                                $sql = sql::DROP_MYSQL . ' ' . $this->query_name . '; ';
                                $sql .= sql::FUNCTION_MYSQL . ' ' . $this->query_name . ' '
                                    . $par_string . ' ';
                                if ($sc_par_lst->no_id_return()) {
                                    $sql .= sql::FUNCTION_NO_RETURN_MYSQL;
                                } else {
                                    $sql .= sql::FUNCTION_RETURN_INT_MYSQL;
                                }
                                $this->end = ' ';
                            } else {
                                $sql = sql::PREPARE . ' ' . $this->query_name . " " . sql::FROM . " '" . $sql_statement_type;
                                $this->end = "';";
                            }
                        } else {
                            $sql = sql::PREPARE . ' ' . $this->query_name . " " . sql::FROM . " '" . $sql_statement_type;
                            $this->end = "';";
                        }
                    } else {
                        log_err('Prepare SQL not yet defined for SQL dialect ' . $this->db_type);
                    }
                }
            } else {
                if ($sc_par_lst->is_delete()) {
                    log_info('No parameters types for ' . $this->query_name);
                } else {
                    log_err('Query is not a sub query, but parameters types are missing for ' . $this->query_name);
                }
            }
        }

        return $sql;
    }

    /**
     * @return string with the named parameter types for a function, statement or query
     */
    private function par_named_types(array $par_types): string
    {
        $result = '';
        if (count($par_types) > $this->par_lst->count()) {
            $lib = new library();
            log_err('the number of parameter names ' . $lib->dsp_array($par_types)
                . ' does not match with the number of parameter types for ' . $this->query_name);
        } else {
            foreach ($par_types as $i => $par_type) {
                if ($result != '') {
                    $result .= ', ';
                }
                $result .= $this->par_lst->name($i);
                $result .= ' ' . $par_type;
            }
        }
        return $result;
    }

    /**
     * generate a sql statement to create one database table
     *
     * @param array $fields with the field names, types and default value
     * @param string $type_name the name of the value type
     * @param string $tbl_comment describe the purpose of the table for the developer only
     * @param string $class the class name including the namespace
     * @param bool $usr_tbl true if the sql for the user overwrite table should be returned
     * @return string the sql statement to create a table
     */
    function table_create(
        array  $fields,
        string $type_name = '',
        string $tbl_comment = '',
        string $class = '',
        bool   $usr_tbl = false
    ): string
    {
        $sql = '';

        // escape the names depending on the db dialect
        $table_used = $this->name_sql_esc($this->table);

        // set the header comments
        $sql .= '-- ';
        $sql .= '-- table structure ';
        if ($tbl_comment != '') {
            if ($usr_tbl) {
                $sql .= 'to save user-specific changes ' . $tbl_comment;
            } else {
                $sql .= $tbl_comment;
            }
        } else {
            if ($usr_tbl) {
                $sql .= 'for user-specific changes of ' . $table_used;
            } else {
                $sql .= 'for ' . $table_used;
            }
        }
        $sql .= ' ';
        $sql .= '-- ';
        $sql .= ' ';

        // create the main sql
        $sql .= 'CREATE TABLE IF NOT EXISTS ' . $table_used . ' ';
        $sql .= '';

        // loop over the fields
        $sql .= '(';
        $sql_fields = '';
        $key_field = '';
        $key_field_unique = true;
        $prime_keys = [];
        foreach ($fields as $field) {
            if ($sql_fields != '') {
                $sql_fields .= ', ';
            }
            $name = $this->name_sql_esc($field[self::FLD_POS_NAME]);
            $type = $field[self::FLD_POS_TYPE];
            if ($type->is_key() or $type->is_key_part()) {
                $prime_keys[] = $name;
            }
            if ($this->db_type() == sql_db::POSTGRES) {
                $type_used = $type->pg_type();
            } elseif ($this->db_type() == sql_db::MYSQL) {
                $type_used = $type->mysql_type();
            } else {
                $type_used = 'field type for ' . $this->db_type() . ' missing';
            }
            $default = $field[self::FLD_POS_DEFAULT_VALUE];
            $default_used = $default->pg_type();
            $comment = $field[self::FLD_POS_COMMENT];
            if (($type->is_key() or $type->is_key_part()) and $type_name != '') {
                $comment = $this->comment_set_class($comment, '');
            } else {
                $comment = $this->comment_set_class($comment, $class);
            }
            if ($this->db_type() == sql_db::POSTGRES) {
                if ($type->is_key()) {
                    $default_used = sql_pg::FLD_KEY;
                }
            }
            $comment_used = '';
            if ($this->db_type() == sql_db::MYSQL) {
                if ($comment != '') {
                    $comment_used = " COMMENT '" . $comment;
                    if (($type->is_key() or $type->is_key_part()) and $type_name != '') {
                        $comment_used .= ' ' . $type_name;
                    }
                    $comment_used .= "'";
                }
                if ($type->is_key()) {
                    if ($key_field_unique) {
                        $key_field = $name;
                        $key_field_unique = false;
                    } else {
                        $key_field = '';
                    }
                }
            }
            $sql_fields .= '    ' . $name . ' ' . $type_used . ' ' . $default_used . $comment_used;
        }
        $sql .= $sql_fields;
        if ($this->db_type() == sql_db::MYSQL) {
            if (count($prime_keys) > 0) {
                $sql .= ', ' . sql::PRIMARY_KEY . ' (' . implode(', ', $prime_keys) . ')';
            } else {
                if ($key_field != '') {
                    $sql .= ', ' . sql::PRIMARY_KEY . ' (' . $key_field . ')';
                }
            }
        }
        $sql .= ')';
        if ($this->db_type() == sql_db::MYSQL) {
            $sql .= ' ENGINE = InnoDB DEFAULT CHARSET = utf8 ';
            $sql .= "COMMENT '" . $tbl_comment . "'";
        }
        $sql .= '; ';

        // add the table comment
        if ($this->db_type() == sql_db::POSTGRES) {
            $sql .= "COMMENT ON TABLE " . $table_used . " IS '" . $tbl_comment . "'; ";

            // loop over the comments
            foreach ($fields as $field) {
                $name = $field[self::FLD_POS_NAME];
                $type = $field[self::FLD_POS_TYPE];
                $comment = $field[self::FLD_POS_COMMENT];
                if ($comment != '') {
                    if (($type->is_key() or $type->is_key_part()) and $type_name != '') {
                        $comment = $this->comment_set_class($comment, '');
                    } else {
                        $comment = $this->comment_set_class($comment, $class);
                    }
                    $sql .= "COMMENT ON COLUMN " . $table_used . "." . $name . " IS '" . $comment;
                    if (($type->is_key() or $type->is_key_part()) and $type_name != '') {
                        $sql .= ' ' . $type_name;
                    }
                    $sql .= "'; ";
                }
            }
        }

        // add auto increment if needed
        if ($this->db_type() == sql_db::MYSQL) {
            $sql .= $this->auto_increment($class, $fields);;
        }

        return $sql;
    }


    /**
     * replace the class placeholder in table of field comments with the class name
     *
     * @param string $comment_text the table of field comment
     * @param string $class the class including the namespace
     * @return string the comment string with the class name
     */
    private function comment_set_class(string $comment_text, string $class): string
    {
        $lib = new library();
        $name = $lib->class_to_name($class);
        return str_replace(sql::COMMENT_CLASS_NAME, $name, $comment_text);
    }

    /**
     * generate a sql statement to create the indices for one database table
     *
     * @param array $fields with the field names, types and default value
     * @param bool $null_in_key true if the primary key of the table with more than one field can have null fields
     * @return string the sql statement to create the indices for a table
     */
    function index_create(array $fields, bool $null_in_key = false): string
    {
        $sql = '';

        // set the header comments
        $sql .= '-- ';
        $sql .= '-- indexes for table ' . $this->table;
        $sql .= ' ';
        $sql .= '-- ';
        $sql .= ' ';

        // create the primary key sql
        $sql_table = '';
        $prime_keys = [];
        $index_fields = [];
        foreach ($fields as $field) {
            $type = $field[self::FLD_POS_TYPE];
            $index = $field[self::FLD_POS_INDEX];
            if ($type->is_key() or $type->is_key_part()) {
                $prime_keys[] = $field[self::FLD_POS_NAME];
            }
            if ($index != '') {
                $index_fields[] = $field[self::FLD_POS_NAME];
            }
        }
        if (count($prime_keys) > 0) {
            if ($this->db_type() == sql_db::POSTGRES) {
                if (count($prime_keys) > 1) {
                    if ($null_in_key) {
                        $sql .= 'CREATE UNIQUE INDEX ' . $this->table . '_pkey ON ';
                        $sql .= ' ' . $this->name_sql_esc($this->table) . ' (';
                    } else {
                        $sql .= 'ALTER TABLE ' . $this->name_sql_esc($this->table);
                        $sql .= ' ADD CONSTRAINT ' . $this->table . '_pkey PRIMARY KEY (';
                    }
                    $sql .= implode(', ', $prime_keys);
                    $sql .= '); ';
                }
            } elseif ($this->db_type() == sql_db::MYSQL) {
                if (count($index_fields) > 0) {
                    $sql .= 'ALTER TABLE ' . $this->name_sql_esc($this->table) . ' ';
                }
                /* moved to table creation by using MariaDB 15.1
                $sql .= ' ADD PRIMARY KEY (';
                $sql .= implode(', ', $prime_keys);
                if (count($index_fields) > 0) {
                    $sql .= '), ';
                } else {
                    $sql .= '); ';
                }
                */
            }
        } else {
            if ($this->db_type() == sql_db::MYSQL) {
                $sql_table .= 'ALTER TABLE ' . $this->name_sql_esc($this->table);
            }
        }

        // create the unique index sql of combined fields
        $unique_fields = [];
        foreach ($fields as $field) {
            $type = $field[self::FLD_POS_TYPE];
            if ($type->is_unique_part()) {
                $unique_fields[] = $field[self::FLD_POS_NAME];
            }
        }
        if (count($unique_fields) > 0) {
            if ($this->db_type() == sql_db::POSTGRES) {
                $sql .= 'CREATE UNIQUE INDEX ' . $this->table . '_unique_idx ON ';
                $sql .= ' ' . $this->name_sql_esc($this->table) . ' (';
                $sql .= implode(', ', $unique_fields);
                $sql .= '); ';
            } elseif ($this->db_type() == sql_db::MYSQL) {
                $sql .= 'ADD UNIQUE KEY ' . $this->table . '_unique_idx (';
                $sql .= implode(', ', $unique_fields);
                if (count($index_fields) > 0) {
                    $sql .= '), ';
                } else {
                    $sql .= '); ';
                }
            }
        }

        // create the index create sql
        $sql_field = '';
        $field_lst = [];
        foreach ($fields as $field) {
            $name = $field[self::FLD_POS_NAME];
            $index = $field[self::FLD_POS_INDEX];
            if ($index != '') {
                if ($this->db_type() == sql_db::POSTGRES) {
                    $sql_field .= 'CREATE ' . $index . ' ' . $this->table . '_';
                    if (str_ends_with($name, '_id')) {
                        $sql_field .= $name . 'x';
                    } else {
                        $sql_field .= $name . '_idx';
                    }
                    $sql_field .= ' ON ' . $this->name_sql_esc($this->table) . ' (' . $name . '); ';
                } elseif ($this->db_type() == sql_db::MYSQL) {
                    $mysql_field = ' ADD KEY ' . $this->table . '_';
                    if (str_ends_with($name, '_id')) {
                        $mysql_field .= $name . 'x';
                    } else {
                        $mysql_field .= $name . '_idx';
                    }
                    $mysql_field .= ' (' . $this->mysql_index_field($name, $field[self::FLD_POS_TYPE]) . ')';
                    $field_lst[] = $mysql_field;
                }
            }
        }
        if (count($field_lst) > 0) {
            $sql_field .= $sql_table . implode(', ', $field_lst) . '; ';
        }
        $sql .= $sql_field;
        return $sql;
    }

    /**
     * a non-unique index of the first chars still selects by the complete value, because mysql compares the rows found
     *
     * @param string $name the name of the indexed field
     * @param sql_field_type $type the type of the field, which decides if mysql needs a length e.g. for a text
     * @return string the field of a mysql index e.g. row_id(255) for a text
     */
    private function mysql_index_field(string $name, sql_field_type $type): string
    {
        $result = $name;
        if ($type->is_mysql_index_by_prefix()) {
            $result .= '(' . sql_field_type::MYSQL_TEXT_INDEX_LEN . ')';
        }
        return $result;
    }

    private function auto_increment(string $class, array $fields): string
    {
        $sql = '';
        $id_fld = '';
        $type_used = '';
        foreach ($fields as $field) {
            $type = $field[self::FLD_POS_TYPE];
            if ($type->is_auto_increment()) {
                $id_fld = $field[self::FLD_POS_NAME];
                if ($this->db_type() == sql_db::POSTGRES) {
                    $type_used = $type->pg_type();
                } elseif ($this->db_type() == sql_db::MYSQL) {
                    $type_used = $type->mysql_type();
                } else {
                    $type_used = 'field type for ' . $this->db_type() . ' missing';
                }
            }
        }
        if ($id_fld != '') {
            $sql .= '-- ' . "\n";
            $sql .= '-- AUTO_INCREMENT for table ' . $this->table . ' ' . "\n";
            $sql .= '-- ' . "\n";
            $sql .= 'ALTER ' . 'TABLE ' . $this->name_sql_esc($this->table) . ' ' . "\n";
            $sql .= '    MODIFY ' . $this->name_sql_esc($id_fld) . ' ' . $type_used . ' NOT NULL AUTO_INCREMENT; ' . "\n";
            $sql .= ' ' . "\n";
        }
        return $sql;

    }

    /**
     * generate a sql statement to create the foreign keys for one database table
     *
     * @param array $fields with the field names, types and default value
     * @return string the sql statement to create the indices for a table
     */
    function foreign_key_create(array $fields): string
    {
        $sql = '';
        $lib = new library();

        $sql_table = '';
        $sql_fields = '';
        $field_lst = [];
        $key_lst = [];

        // create the unique constraints
        foreach ($fields as $field) {
            $name = $field[self::FLD_POS_NAME];
            $type = $field[self::FLD_POS_TYPE];
            if ($type->is_unique()) {
                // set the header comments
                if ($sql == '') {
                    $sql .= '-- ';
                    $sql .= '-- constraints for table ' . $this->table . ' ';
                    $sql .= '-- ';
                    $sql_table .= 'ALTER TABLE ' . $this->name_sql_esc($this->table);
                }
                $sql_field = ' ADD CONSTRAINT ' . $this->table . '_' . $name . '_uk';
                $sql_field .= ' UNIQUE (' . $name . ')';
                $field_lst[] = $sql_field;
            }
        }

        // create the foreign key sql statements
        foreach ($fields as $field) {
            $name = $field[self::FLD_POS_NAME];
            $name_foreign = $name;
            if (count($field) > self::FLD_POS_NAME_LINK) {
                $name_link = $field[self::FLD_POS_NAME_LINK];
                if ($name_link != '') {
                    $name_foreign = $name_link;
                }
            }
            $link = $field[self::FLD_POS_FOREIGN_LINK];
            $link_used = $lib->class_to_name($link);
            if ($link_used != '') {
                // set the header comments
                if ($sql == '') {
                    $sql .= '-- ';
                    $sql .= '-- constraints for table ' . $this->table . ' ';
                    $sql .= '-- ';
                    $sql_table .= 'ALTER TABLE ' . $this->name_sql_esc($this->table);
                }
                $key = $this->table . '_' . $link_used . '_fk';
                $key_pos = 1;
                if (in_array($key, $key_lst)) {
                    $key_pos++;
                    $key = $this->table . '_' . $link_used . $key_pos . '_fk';
                    while (in_array($key, $key_lst)) {
                        $key_pos++;
                        $key = $this->table . '_' . $link_used . $key_pos . '_fk';
                    }
                }
                $key_lst[] = $key;
                $link_used = $this->get_table_name($link_used);
                if ($this->db_type() == sql_db::POSTGRES) {
                    $sql_field = ' ADD CONSTRAINT ' . $key;
                    $sql_field .= ' FOREIGN KEY (' . $name . ') REFERENCES ' . $link_used . ' (' . $name_foreign . ')';
                    $field_lst[] = $sql_field;
                } elseif ($this->db_type() == sql_db::MYSQL) {
                    $sql_field = ' ADD CONSTRAINT ' . $key;
                    $sql_field .= ' FOREIGN KEY (' . $name . ') REFERENCES ' . $link_used . ' (' . $name_foreign . ')';
                    $field_lst[] = $sql_field;
                }
            }
        }
        if (count($field_lst) > 0) {
            $sql_fields = $sql_table . implode(', ', $field_lst) . '; ';
        }
        $sql .= $sql_fields;
        return $sql;
    }

    /**
     * @return string a sql separator just to improve formatting
     */
    function sql_separator(): string
    {
        $sql = ' ';
        $sql .= '-- -------------------------------------------------------- ';
        $sql .= ' ';
        return $sql;
    }

    /**
     * @return string a sql separator just to improve formatting
     */
    function sql_view_header(string $view_name, string $view_comment = ''): string
    {
        $sql = '-- ';
        $sql .= '-- structure for view ' . $view_name . ' ';
        if ($view_comment != '') {
            $sql .= '(' . $view_comment . ') ';
        }
        $sql .= '-- ';
        return $sql;
    }

    /**
     * @return int the number of parameter types actually used e.g. excluding "is null"
     */
    private function used_par_types(): int
    {
        $result = 0;
        foreach ($this->par_types_to_postgres() as $par_type) {
            if ($par_type != '') {
                $result++;
            }
        }
        return $result;
    }

    /**
     * finish a sql statement
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return string with the SQL closing statement for the current query
     */
    private function end_sql(
        string        $sql,
        string        $sql_statement_type = sql::SELECT,
        sql_type_list $sc_par_lst = new sql_type_list(),
        string        $new_id_fld = ''
    ): string
    {
        $lib = new library();
        $no_id_return = $sc_par_lst->no_id_return();
        if ($sql_statement_type == sql::INSERT) {
            if ($this->db_type == sql_db::POSTGRES) {
                // return the database row id if the table uses auto id series
                if (!in_array($this::class, sql_db::DB_TABLE_WITHOUT_AUTO_ID)) {
                    // for the change log and user-specific changes the id of the new change log entry is not needed
                    // because the id is combination of user_id amd the row_id and both are know already
                    if (!$no_id_return) {
                        $sql .= ' ' . sql::RETURNING . ' ';
                        if (is_array($this->id_field)) {
                            $sql .= implode(',', $this->id_field);
                        } else {
                            $sql .= $this->id_field;
                        }
                        if ($new_id_fld != '') {
                            $sql .= ' ' . sql::INTO . ' ' . $new_id_fld;
                        }
                        // TODO Prio 3 check if not the next line needs to be used
                        // $sql = $sql . " SELECT currval('" . $this->id_field . "_seq'); ";
                    }
                }
            } else {
                if ($sc_par_lst->use_named_par()) {
                    if (!$no_id_return) {
                        $sql .= ' ' . sql::RETURNING . ' ';
                        $sql .= $this->id_field;
                    }
                }
            }
        }
        if ($this->end == '' and !$this->list_query) {
            if ($sql_statement_type == sql::FUNCTION) {
                $this->end = ' ';
            } else {
                $this->end = ';';
            }
        }
        if (!str_ends_with($sql, ";") and $this->query_name != '') {
            $sql .= $this->end;
        }
        return $sql;
    }

    /**
     * @return array with the parameter values in the same order as the given SQL parameter placeholders
     */
    function get_par(): array
    {
        $used_par_values = [];
        foreach ($this->par_lst->lst as $par_fld) {
            if ($par_fld->type != sql_par_type::CONST
                and $par_fld->type != sql_par_type::CONST_OR_NULL
                and $par_fld->type != sql_par_type::CONST_NOT
                and $par_fld->type != sql_par_type::CONST_NOT_IN
                and $par_fld->type != sql_par_type::IS_NULL
                and $par_fld->type != sql_par_type::NOT_NULL
                and $par_fld->type != sql_par_type::MIN
                and $par_fld->type != sql_par_type::MAX
                and $par_fld->type != sql_par_type::COUNT) {
                if ($par_fld->name != '' and $this->db_type() != sql_db::MYSQL) {
                    $used_par_values[$par_fld->name] = $par_fld->value;
                } else {
                    $used_par_values[] = $par_fld->value;
                }
            }
        }
        return $used_par_values;
    }

    function get_par_types(): array
    {
        return $this->par_lst->types();
    }

    /**
     * create the SQL parameters to count the number of rows related to a database table type
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function count_qp(string $class_name = '', string $id_fld = ''): sql_par
    {
        $lib = new library();
        if ($class_name == '') {
            $class_name = $lib->class_to_name($this->class);
        }
        $qp = new sql_par($class_name);
        $qp->name = $class_name . sql::NAME_EXT_COUNT;
        $qp->sql = $this->count_sql($qp->name, $id_fld);
        return $qp;
    }

    /**
     * create a SQL select statement to count the number of rows related to a database table type
     * the table type includes the table for the standard parameters and the user sandbox exceptions
     * @return string the created SQL statement in the previous set dialect
     */
    function count_sql(string $sql_name = '', string $id_fld = ''): string
    {
        $lib = new library();
        $class = $lib->class_to_name($this->class);
        if ($id_fld == '') {
            $id_fld = $lib->class_to_id_field($this->class);
        }
        if ($sql_name == '') {
            $sql_name = $class . sql::NAME_EXT_COUNT;
        }
        // a translation is no additional user row of the object, so only the user rows of the default language count
        $usr_lan = '';
        if ($this->has_language_key($this->class)) {
            $usr_lan = $this->and_default_language(sql_db::USR_TBL);
        }
        if ($lib->class_is_sandbox($this->class)) {
            return sql::PREPARE . ' ' . $sql_name . ' ' . sql::AS . '
                ' . sql::SELECT . ' ' . sql::FUNCTION_COUNT . '(' . sql_db::STD_TBL . '.' . $id_fld . ') 
                                  + ' . sql::FUNCTION_COUNT . '(' . sql_db::USR_TBL . '.' . $id_fld . ') ' . sql::AS . ' count
                  ' . sql::FROM . ' ' . $this->table . ' ' . sql_db::STD_TBL . '
             ' . sql::LEFT_JOIN . ' ' . sql_db::USER_PREFIX . $this->table . '  ' . sql_db::USR_TBL . ' 
                    ' . sql::ON . ' ' . sql_db::STD_TBL . '.' . $id_fld . ' = ' . sql_db::USR_TBL . '.' . $id_fld . $usr_lan . ';';
        } else {
            return sql::PREPARE . ' ' . $sql_name . ' ' . sql::AS . '
                ' . sql::SELECT . ' ' . sql::FUNCTION_COUNT . '(' . $id_fld . ') ' . sql::AS . ' count
                  ' . sql::FROM . ' ' . $this->table . ';';
        }
    }

    /**
     * remove the where condition at the given position $pos
     * used to move where parameters to a sub query
     * @param int $pos the array position which parameter should be removed
     * @return void
     */
    function move_where_to_sub(int $pos): void
    {
        /*
        unset($this->par_lst->name($pos));
        unset($this->par_lst->value($pos));
        unset($this->par_lst->type($pos));
        */
    }

    /*
      technical function to finally update data in the MySQL database
    */

    /**
     * @return string the SQL statement to for the user-specific data
     */
    function select_by_id_not_owner(int $id, ?int $owner_id = 0): string
    {
        $this->add_par(sql_par_type::INT, $id);
        if ($owner_id > 0) {
            $this->add_par(sql_par_type::INT_NOT, $owner_id);
        }
        $this->add_par(sql_par_type::CONST, '(excluded <> 1 OR excluded is NULL)');

        $fields = $this->fields(true, false, false);
        $from = $this->from($fields);
        $id_fld = $this->id_field;
        if ($owner_id > 0) {
            $where = $this->where();
        } else {
            $where = $this->where();
        }

        // create a prepare SQL statement if possible
        $sql = $this->sql();

        $sql .= $fields . $from . $where . $this->order . $this->page;

        return $this->end_sql($sql);
    }


    /*
     * public sql helpers
     */

    /**
     * escape or reformat the reserved SQL names
     * @param string $fld the name of the field that should be escaped
     * @return string the valid field name to the given sql dialect
     */
    function name_sql_esc(string $fld): string
    {
        switch ($this->db_type) {
            case sql_db::POSTGRES:
                if (in_array(strtoupper($fld), sql_db::POSTGRES_RESERVED_NAMES)
                    or in_array(strtoupper($fld), sql_db::POSTGRES_RESERVED_NAMES_EXTRA)) {
                    $fld = '"' . $fld . '"';
                }
                break;
            case sql_db::MYSQL:
                if (in_array(strtoupper($fld), sql_db::MYSQL_RESERVED_NAMES)
                    or in_array(strtoupper($fld), sql_db::MYSQL_RESERVED_NAMES_EXTRA)) {
                    $fld = '`' . $fld . '`';
                }
                break;
            default:
                log_err('Unexpected database type named "' . $this->db_type . '"');
                break;
        }
        return $fld;
    }

    /**
     * get the database field name of the primary index of a database table
     * @param string $class the sandbox object class name
     * @return string the database primary index field name base of the object name set before
     */
    function get_id_field_name(string $class): string
    {
        $lib = new library();
        $type = $lib->class_to_name($class);

        // exceptions for user overwrite tables
        // but not for the user type table, because this is not part of the sandbox tables
        if (str_starts_with($type, sql_db::TBL_USER_PREFIX)
            and $class != user_profile::class
            and $class != user_type::class
            and $class != user_official_type::class
            and $class != user_status::class
            and $class != user_log::class) {
            $type = $lib->str_right_of($type, sql_db::TBL_USER_PREFIX);
        }
        $result = $type . sql_db::FLD_EXT_ID;
        // standard exceptions for nice english
        if ($result == 'blocked_ip_id') {
            $result = 'ip_range_id';
        }
        if ($result == 'changes_norm_id') {
            $result = 'change_id';
        }
        if ($result == 'changes_big_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_prime_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_time_prime_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_text_prime_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_geo_prime_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_norm_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_time_norm_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_text_norm_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_geo_norm_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_big_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_time_big_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_text_big_id') {
            $result = 'change_id';
        }
        if ($result == 'change_values_geo_big_id') {
            $result = 'change_id';
        }
        if ($result == 'db_cache_status_id') {
            $result = 'status_id';
        }
        if ($result == 'db_cache_type_id') {
            $result = 'type_id';
        }
        return $result;
    }


    /*
     * private sql helpers
     */

    /**
     * set the table name and init some related parameters
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param string $ext the table name extension e.g. to switch between standard and prime values
     * @return void
     */
    private function set_table(sql_type_list $sc_par_lst, string $ext = ''): void
    {
        global $debug;
        $this->table = '';

        $usr_tbl = $sc_par_lst->is_usr_tbl();
        if ($ext == '') {
            $ext = $sc_par_lst->ext_select();
        }
        if ($usr_tbl) {
            $this->table = sql_db::USER_PREFIX;
        }
        $this->table .= $this->get_table_name($this->class);
        if (!str_ends_with($this->table, $ext)) {
            $this->table .= $ext;
        }
        $this->table = $this->fix_table_name($this->table);
    }

    /**
     * @return string the name of the table as defined by set_table, so including the prefix and extension
     */
    function get_table(): string
    {
        return $this->table;
    }


    /*
     * for all tables some standard fields such as "word_name" are used
     * the function below set the standard fields based on the "table/type"
    */

    /**
     * functions for the standard naming of tables
     *
     * @param string $class the database object name
     * @return string the database table name
     */
    function get_table_name(string $class): string
    {
        $lib = new library();
        $tbl_name = $lib->class_to_name($class);

        // set the standard table name based on the type
        $result = $tbl_name . "s";
        // exceptions from the standard table for 'nicer' names
        if ($result == 'configs') {
            $result = 'config';
        }
        if ($result == 'changes_norms') {
            $result = 'changes_norm';
        }
        if ($result == 'changes_bigs') {
            $result = 'changes_big';
        }
        if ($result == 'change_values_norms') {
            $result = 'change_values_norm';
        }
        if ($result == 'change_values_time_norms') {
            $result = 'change_values_time_norm';
        }
        if ($result == 'change_values_text_norms') {
            $result = 'change_values_text_norm';
        }
        if ($result == 'change_values_geo_norms') {
            $result = 'change_values_geo_norm';
        }
        if ($result == 'change_values_primes') {
            $result = 'change_values_prime';
        }
        if ($result == 'change_values_time_primes') {
            $result = 'change_values_time_prime';
        }
        if ($result == 'change_values_text_primes') {
            $result = 'change_values_text_prime';
        }
        if ($result == 'change_values_geo_primes') {
            $result = 'change_values_geo_prime';
        }
        if ($result == 'change_values_bigs') {
            $result = 'change_values_big';
        }
        if ($result == 'change_values_time_bigs') {
            $result = 'change_values_time_big';
        }
        if ($result == 'change_values_text_bigs') {
            $result = 'change_values_text_big';
        }
        if ($result == 'change_values_geo_bigs') {
            $result = 'change_values_geo_big';
        }
        if ($result == 'sys_log_statuums') {
            $result = 'sys_log_statuum';
        }
        if ($result == 'sys_log_statuss') {
            $result = 'sys_log_statuum';
        }
        if ($result == 'sys_logs') {
            $result = 'sys_log';
        }
        if ($result == 'sys_logs') {
            $result = 'sys_log';
        }
        $result = $lib->singular_table($result);
        if ($result == 'pod_statuss') {
            $result = 'pod_status';
        }
        if ($result == 'api_typess') {
            $result = 'api_types';
        }
        if ($result == 'phrase_table_statuss') {
            $result = 'phrase_table_status';
        }
        if ($result == 'userss') {
            $result = 'users';
        }
        if ($result == 'user_statuss') {
            $result = 'user_statuum';
        }
        if ($result == 'value_times') {
            $result = 'values_time';
        }
        if ($result == 'value_texts') {
            $result = 'values_text';
        }
        if ($result == 'value_geos') {
            $result = 'values_geo';
        }
        if ($result == 'value_time_seriess') {
            $result = 'values_time_series';
        }
        if ($result == 'user_value_time_seriess') {
            $result = 'user_values_time_series';
        }
        if ($result == 'value_ts_datas') {
            $result = 'value_ts_data';
        }
        if ($result == 'user_valuess') {
            $result = 'user_values';
        }
        if ($result == 'user_statuss') {
            $result = 'user_statuum';
        }
        // for the database upgrade process only
        if ($result == 'job_statuss') {
            $result = 'job_statuum';
        }
        if ($result == 'job_typess') {
            $result = 'job_types';
        }
        if ($result == 'share_typess') {
            $result = 'share_types';
        }
        if ($result == 'protection_typess') {
            $result = 'protection_types';
        }
        if ($result == 'component_typess') {
            $result = 'component_types';
        }
        if ($result == 'user_profiless') {
            $result = 'user_profiles';
        }
        if ($result == 'verbss') {
            $result = 'verbs';
        }
        if ($result == 'phrase_typess') {
            $result = 'phrase_types';
        }
        if ($result == 'viewss') {
            $result = 'views';
        }
        if ($result == 'views_typess') {
            $result = 'views_types';
        }
        // for the database upgrade process only
        if ($result == 'db_cache_statuss') {
            $result = 'db_cache_statuum';
        }
        if ($result == 'db_cache_typess') {
            $result = 'db_cache_types';
        }
        /*
        if ($this->db_type == self::MYSQL) {
            if ($result == 'values') {
                $result = '`values`';
            }
        }*/
        return $result;
    }

    /**
     * final exception correction of the table name
     * TODO Prio 3 deprecate because this should not be needed
     *
     * @param string $name the generated table name
     * @return string the corrected table name
     */
    function fix_table_name(string $name): string
    {
        if ($name == 'change_values_time_prime_time_prime') {
            $name = 'change_values_time_prime';
        }
        if ($name == 'change_values_text_prime_text_prime') {
            $name = 'change_values_text_prime';
        }
        if ($name == 'change_values_geo_prime_geo_prime') {
            $name = 'change_values_geo_prime';
        }
        if ($name == 'change_values_time_norm_time_norm') {
            $name = 'change_values_time_norm';
        }
        if ($name == 'change_values_text_norm_text_norm') {
            $name = 'change_values_text_norm';
        }
        if ($name == 'change_values_geo_norm_geo_norm') {
            $name = 'change_values_geo_norm';
        }
        if ($name == 'change_values_time_big_time_big') {
            $name = 'change_values_time_big';
        }
        if ($name == 'change_values_text_big_text_big') {
            $name = 'change_values_text_big';
        }
        if ($name == 'change_values_geo_big_geo_big') {
            $name = 'change_values_geo_big';
        }
        // no extra table for prime value changes is used at the moment
        if ($name == 'changes_prime') {
            $name = 'changes';
        }
        return $name;
    }


    /**
     * the expect name field based on the given database object name
     * @return string the field name of the unique database name used as an index
     */
    private function name_field(): string
    {
        global $debug;

        $lib = new library();
        $type = $lib->class_to_name($this->class);

        // exceptions for user overwrite tables
        if (str_starts_with($type, sql_db::TBL_USER_PREFIX)) {
            $type = $lib->str_right_of($type, sql_db::TBL_USER_PREFIX);
        }
        $result = $type . '_name';
        // TODO Prio 2 remove these exceptions for a unique name in the "with_log" undate queries
        if ($result == 'link_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'phrase_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'view_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'view_link_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'view_relation_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'component_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'component_link_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'position_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'element_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'formula_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'formula_link_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'ref_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'source_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'share_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'protection_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'profile_name') {
            $result = user_profile::FLD_NAME;
        }
        if ($result == 'status_name') {
            $result = user_status::FLD_NAME;
        }
        if ($result == 'sys_log_level_name') {
            $result = sys_log_level::FLD_NAME;
        }
        if ($result == 'sys_log_status_name') {
            $result = sys_log_status::FLD_NAME;
        }
        if ($result == 'job_status_name') {
            $result = job_status::FLD_NAME;
        }
        if ($result == 'job_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'db_cache_status_name') {
            $result = db_cache_status::FLD_NAME;
        }
        if ($result == 'db_cache_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'system_time_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        return $result;
    }

    /**
     * get the SQL parameter placeholder in the used SQL dialect
     *
     * @param int $pos to get the placeholder of another position than the last
     * @return string the SQL var name for the latest added query parameter
     */
    function par_name(int $pos = 0): string
    {
        // if the position is not given use the last parameter added
        if ($pos == 0) {
            $pos = $this->par_lst->count() + 1;
        }

        // create the parameter placeholder for the SQL dialect
        if ($this->db_type == sql_db::MYSQL) {
            return '?';
        } elseif ($this->db_type == sql_db::POSTGRES) {
            return '$' . $pos;
        } else {
            return '?';
        }
    }

    /**
     * @param string $tbl_fld the field with its table prefix e.g. "s.ref_id"
     * @param string $par_name the placeholder of the list parameter e.g. "$2"
     * @return string the condition that the field is one of the list in the SQL dialect e.g. "s.ref_id = ANY ($2)"
     */
    private function list_match(string $tbl_fld, string $par_name): string
    {
        $result = $tbl_fld . ' ' . sql::IN . ' (' . $par_name . ')';
        if ($this->db_type == sql_db::POSTGRES) {
            $result = $tbl_fld . ' ' . sql::ANY . ' (' . $par_name . ')';
        }
        return $result;
    }

    /**
     * convert the parameter type list to make valid for postgres
     * TODO Prio 2 move postgres const to a separate class sql_pg
     * @return array with the postgres parameter types
     */
    public function par_types_to_postgres(array $in_types = []): array
    {
        if ($in_types == []) {
            $in_types = $this->par_lst->types();
        }
        $result = array();
        foreach ($in_types as $type) {
            $pg_type = $this->par_type_to_postgres($type);
            // TODO Prio 2 review const exclusion
            if ($pg_type != '') {
                $result[] = $this->par_type_to_postgres($type);
            }
        }
        return $result;
    }

    /**
     * convert one internal sql parameter type to a postgres db parameter type
     * @param sql_par_type|sql_field_type $type the internal type
     * @return string with the postgres parameter type
     */
    function par_type_to_postgres(sql_par_type|sql_field_type $type): string
    {
        $result = '';
        switch ($type) {
            case sql_par_type::INT_LIST:
            case sql_par_type::INT_LIST_OR:
                $result = sql::PG_PAR_INT . sql::PG_PAR_LIST;
                break;
            case sql_par_type::INT:
            case sql_par_type::INT_OR:
            case sql_par_type::INT_HIGHER:
            case sql_par_type::INT_LOWER:
            case sql_par_type::INT_NOT:
            case sql_par_type::INT_NOT_OR_NULL:
            case sql_par_type::INT_NULL_SAFE:
            case sql_par_type::INT_SUB:
            case sql_par_type::INT_SUB_IN:
            case sql_par_type::LIMIT:
            case sql_par_type::OFFSET:
                $result = sql::PG_PAR_INT;
                break;
            case sql_par_type::INT_SMALL:
                $result = sql::PG_PAR_INT_SMALL;
                break;
            case sql_par_type::TIME_HIGHER:
            case sql_par_type::TIME_LOWER:
                $result = sql_par_type::TIME->value;
                break;
            case sql_par_type::TEXT_LIST:
            case sql_par_type::TEXT_USR_LIST:
                $result = sql::PG_PAR_TEXT . sql::PG_PAR_LIST;
                break;
            case sql_field_type::NAME:
            case sql_par_type::LIKE_R:
            case sql_par_type::LIKE_L:
            case sql_par_type::LIKE:
            case sql_par_type::LIKE_OR:
            case sql_par_type::LIKE_KEY:
            case sql_par_type::LIKE_KEY_OR:
            case sql_par_type::TEXT_OR:
            case sql_par_type::TEXT_USR:
            case sql_par_type::KEY_512:
                $result = sql::PG_PAR_TEXT;
                break;
            case sql_par_type::CONST:
            case sql_par_type::CONST_OR_NULL:
            case sql_par_type::CONST_NOT:
            case sql_par_type::CONST_NOT_IN:
            case sql_par_type::IS_NULL:
            case sql_par_type::NOT_NULL:
            case sql_par_type::MIN:
            case sql_par_type::MAX:
            case sql_par_type::COUNT:
                break;
            case sql_field_type::NUMERIC_FLOAT:
                $result = sql::PG_PAR_FLOAT;
                break;
            default:
                $result = $type->value;
        }
        return $result;
    }

    /**
     * create a SQL select statement for the connected database
     * to detect if someone else has used the object
     * if the value can be stored in different tables
     *
     * @param int|string $id the unique database id if the object to check
     * @param int|null $owner_id the user id of the owner of the object
     * @param string|array $id_field the field name or field list of the prime database key if not standard
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     *                 in the previous set dialect
     */
    function load_sql_not_changed_multi(
        int|string    $id,
        ?int          $owner_id = 0,
        string|array  $id_field = '',
        string        $ext = '',
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        $qp = new sql_par($this->class, $sc_par_lst);
        $qp->name .= 'not_changed';
        if ($owner_id > 0) {
            $qp->name .= '_not_owned';
        }
        $this->set_name($qp->name);
        $this->set_table($sc_par_lst);
        $this->set_id_field($id_field);
        $this->set_fields(array(user_db::FLD_ID));
        $pos = $this->par_count();
        if ($id == 0) {
            log_err('The id must be set to detect if the link has been changed');
        } else {
            // TODO Prio 2 review
            $sql_mid_where = '';
            if ($sc_par_lst->is_prime()) {
                $grp_id = new group_id();
                $id_lst = $grp_id->get_array($id, true);
                if (is_array($this->id_field)) {
                    if (count($id_lst) != count($this->id_field)) {
                        log_err('the number of id and fields differ');
                    } else {
                        $pos = 0;
                        foreach ($id_lst as $id_item) {
                            if ($id_item == null) {
                                // TODO Prio 2 move null to const
                                $this->add_par(sql_par_type::INT_SMALL, '0');
                            } else {
                                $this->add_par(sql_par_type::INT_SMALL, $id_item);
                            }
                            if ($sql_mid_where == '') {
                                $sql_mid_where .= ' ' . sql::WHERE . ' ';
                            } else {
                                $sql_mid_where .= ' ' . sql::AND . ' ';
                            }
                            $sql_mid_where .= $this->id_field[$pos] . " = " . $this->par_name($pos + 1);
                            $pos++;
                        }
                    }
                } else {
                    log_err('the id fields are expected to be an array');
                }
            } elseif ($sc_par_lst->is_big()) {
                $sql_mid_where .= ' ' . sql::WHERE . ' ';
                $this->add_par(sql_par_type::TEXT, $id);
            } else {
                $sql_mid_where .= ' ' . sql::WHERE . ' ';
                $this->add_par(sql_par_type::INT, $id);
            }
            $sql_mid = " " . user_db::FLD_ID;
            $sql_mid .= " " . sql::FROM . " " . $this->name_sql_esc(sql_db::TBL_USER_PREFIX . $this->table);
            if (!is_array($this->id_field)) {
                $pos++;
                $sql_mid_where .= $this->id_field . " = " . $this->par_name($pos);
            }
            $sql_mid .= $sql_mid_where . " " . sql::AND . " (excluded <> 1 OR excluded is NULL)";
            if ($owner_id > 0) {
                $pos++;
                $this->add_par(sql_par_type::INT, $owner_id);
                $sql_mid .= " " . sql::AND . " " . user_db::FLD_ID . " <> " . $this->par_name($pos);
            }
            $sql_mid = sql::SELECT . ' ' . $sql_mid;
            $qp->sql = $this->prepare_sql($sql_mid, $qp->name, $this->get_par_types());
        }
        $qp->par = $this->get_par();

        return $qp;
    }

    /**
     * create a SQL select statement for the connected database
     * to detect if someone else has used the object
     * @param int $id the unique database id if the object to check
     * @param int|null $owner_id the user id of the owner of the object
     * @param string $id_field the field name of the prime database key if not standard
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     *                 in the previous set dialect
     */
    function load_sql_not_changed(int $id, ?int $owner_id = 0, string $id_field = ''): sql_par
    {
        $qp = new sql_par($this->class);
        $qp->name .= 'not_changed';
        if ($owner_id > 0) {
            $qp->name .= '_not_owned';
        }
        $this->set_name($qp->name);
        $this->set_usr($this->usr_id);
        $this->set_id_field($id_field);
        $this->set_fields(array(user_db::FLD_ID));
        if ($id == 0) {
            log_err('The id must be set to detect if the link has been changed');
        } else {
            // TODO Prio 2 use where function
            $pos = 1;
            $this->add_par(sql_par_type::INT, $id);
            $sql_mid = " " . user_db::FLD_ID .
                " " . sql::FROM . " " . $this->name_sql_esc(sql_db::TBL_USER_PREFIX . $this->table) .
                " WHERE " . $this->id_field . " = " . $this->par_name($pos) . "
                 " . sql::AND . " (excluded <> 1 OR excluded is NULL)";
            // a translation does not change the object, so it never keeps the owner from changing the standard
            if ($this->has_language_key($this->class)) {
                $sql_mid .= $this->and_default_language();
            }
            $pos++;
            if ($owner_id > 0) {
                $this->add_par(sql_par_type::INT, $owner_id);
                $sql_mid .= " " . sql::AND . " " . user_db::FLD_ID . " <> " . $this->par_name($pos);
                $pos++;
            }
            $sql_mid = sql::SELECT . ' ' . $sql_mid;
            $qp->sql = $this->prepare_sql($sql_mid, $qp->name, $this->get_par_types());
            $qp->sql = $this->end_sql($qp->sql);
        }
        $qp->par = $this->get_par();

        return $qp;
    }


    /**
     * create a sql statement to delete all rows of one user without change log,
     * e.g. the cache entries or the user log sessions before the user is deleted
     *
     * @param string $class the class name of a table in def::CLASSES_NO_CHANGE_LOG with a user_id field
     * @param int $usr_id the id of the user whose rows are removed
     * @return sql_par the sql statement to delete the rows of the user
     */
    function del_sql_by_user_without_log(string $class, int $usr_id): sql_par
    {
        $qp = new sql_par($class, new sql_type_list([sql_type::DELETE]));
        $this->set_class($class);
        $this->add_where(user_db::FLD_ID, $usr_id);
        $sql = sql::DELETE . ' ' . $this->name_sql_esc($this->get_table()) . ' ';
        $sql .= sql::WHERE . ' ' . user_db::FLD_ID . ' = ' . $this->par_name(1);
        $qp->name .= '_by_user';
        $qp->sql = $this->prepare_sql($sql, $qp->name, [sql_par_type::INT]);
        $qp->par = $this->get_par();
        return $qp;
    }

    /**
     * create a sql statement to delete all rows that have one of the given ids
     *
     * @param string $class the class name e.g. element not element_list
     * @param string $id_field the name of the id fields of the class
     * @param array $id_lst the list of id that should be deleted
     * @return sql_par the sql statement to delete the row selected by the id list
     */
    function del_sql_list_without_log(string $class, string $id_field, array $id_lst): sql_par
    {
        $qp = new sql_par($class, new sql_type_list([sql_type::DELETE]));
        $this->set_class($class, new sql_type_list());
        $this->add_where($id_field, $id_lst, sql_par_type::INT_LIST);
        $sql = sql::DELETE . ' ' . $this->name_sql_esc($this->table) . ' ';
        $sql .= sql::WHERE . ' ' . $id_field . ' ';
        if ($this->db_type == sql_db::POSTGRES) {
            $sql .= sql::ANY . ' (' . $this->par_name(1) . ')';
        } else {
            $sql .= sql::IN . ' (' . $this->par_name(1) . ')';
        }
        $qp->name .= '_by_ids';
        $qp->sql = $this->prepare_sql($sql, $qp->name, [sql_par_type::INT_LIST]);
        $qp->par = ['{' . implode(',', $id_lst) . '}'];
        return $qp;
    }

    /**
     * create a sql statement to delete all rows where a text field matches the given text,
     * e.g. to remove the cached html pages of one user (see db_cache_page::del_by_user)
     *
     * @param string $class the class name e.g. db_cache_page not db_cache_page_list
     * @param string $fld the name of the text field that is checked
     * @param string $txt the internal pattern that the field of the rows to delete matches, not escaped,
     *                    because it may contain the wildcard (see db_cache_page::html_key_pattern)
     * @param sql_par_type $spt how the text is matched: the field ends with the text
     *                          (sql_par_type::LIKE_L), starts with it (LIKE_R) or contains it (LIKE)
     * @return sql_par the sql statement to delete the rows selected by the text
     */
    function del_sql_list_by_text(
        string       $class,
        string       $fld,
        string       $txt,
        sql_par_type $spt = sql_par_type::LIKE
    ): sql_par
    {
        $qp = new sql_par($class, new sql_type_list([sql_type::DELETE]));
        $this->set_class($class, new sql_type_list());
        $this->add_par($spt, $this->like_pattern($spt, $txt), $this->par_name(1));
        $sql = sql::DELETE . ' ' . $this->name_sql_esc($this->table) . ' ';
        $sql .= sql::WHERE . ' ' . $fld . ' ' . $this->like_keyword() . ' ' . $this->par_name(1);
        $qp->name .= '_by_text';
        $qp->sql = $this->prepare_sql($sql, $qp->name, [$spt]);
        $qp->par = $this->get_par();
        return $qp;
    }

    /**
     * create a sql statement to delete every row of a table, used for a table that only caches
     * data which can be created again e.g. the cached html pages (see db_cache_page::del_all)
     *
     * @param string $class the class name of the table to empty e.g. db_cache_page
     * @return sql_par the sql statement to delete all rows of the table
     */
    function del_sql_all(string $class): sql_par
    {
        $qp = new sql_par($class, new sql_type_list([sql_type::DELETE]));
        $this->set_class($class, new sql_type_list());
        $sql = sql::DELETE . ' ' . $this->name_sql_esc($this->table);
        $qp->name .= '_all';
        $qp->sql = $this->prepare_sql($sql, $qp->name, []);
        $qp->par = [];
        return $qp;
    }

    /**
     * return a sql statement to get all rows and all fields of the given class
     * should not be used for big tables because it might take long
     *
     * @param string $class
     * @return sql_par
     */
    function sql_all(string $class): sql_par
    {
        $lib = new library();
        $qp = new sql_par($class);
        $this->set_class($class);
        $sql = sql::SELECT . ' * ' . sql::FROM . ' ' . $this->name_sql_esc($this->table) . ' '
            . sql::ORDER_BY . ' ' . $lib->class_to_id_field($class);
        $qp->name .= 'all';
        $qp->sql = $this->prepare_sql($sql, $qp->name, []);
        return $qp;
    }


    /*
     * user sandbox fields
     */

    /**
     * interface function for sql_usr_field
     * @param string $field the field name of the user-specific field
     * @param string $field_format the enum of the sql field type e.g. INT
     * @param string $stb_tbl the table prefix for the table with the default values for all users
     * @param string $usr_tbl the table prefix for the table with the user-specific values
     * @param string $as to overwrite the field name than contains the user-specific value or the default value
     */
    function get_usr_field(
        string $field, string $stb_tbl = sql_db::STD_TBL, string $usr_tbl = sql_db::USR_TBL,
        string $field_format = sql_db::FLD_FORMAT_TEXT, string $as = ''): string
    {
        return $this->sql_usr_field($field, $field_format, $stb_tbl, $usr_tbl, $as);
    }

    /**
     * internal interface function for sql_usr_field using the class db type settings and text fields
     * @param string $field the field name of the user-specific field
     * @param string $stb_tbl the table prefix for the table with the default values for all users
     * @param string $usr_tbl the table prefix for the table with the user-specific values
     * @param string $as to overwrite the field name than contains the user-specific value or the default value
     * @return string the SQL statement for a field taken from the user sandbox table or from the table with the common values
     */
    private function set_field_usr_text(
        string $field, string $stb_tbl = sql_db::STD_TBL, string $usr_tbl = sql_db::USR_TBL, string $as = ''): string
    {
        return $this->sql_usr_field($field, sql_db::FLD_FORMAT_TEXT, $stb_tbl, $usr_tbl, $as);
    }

    /**
     * a text field of a statement in a language: the first set text of the row of the user in the language,
     * of the standard translation of the owner, of the user row and of the standard row;
     * and for the name field the field that says whether the name has been found in the language, which is the
     * only one, because it is the same for all texts of the row and only the name is read
     * (sandbox::log_missing_translation)
     * @param string $field the name of the text field e.g. word_name
     * @return string e.g. " CASE WHEN (lu.word_name <> '' IS NOT TRUE) THEN CASE ... END AS word_name, CASE ... END AS word_name_translated"
     */
    private function set_field_usr_text_lan(string $field): string
    {
        $fld = $this->name_sql_esc($field);
        $fmt = $this->usr_field_format($fld, sql_db::FLD_FORMAT_TEXT);
        $lan_usr = self::LAN_USR_TBL . '.' . $fld;
        $lan_own = self::LAN_OWN_TBL . '.' . $fld;
        $usr = sql_db::USR_TBL . '.' . $fld;
        $txt = $this->sql_if_unset($usr, $fmt, sql_db::STD_TBL . '.' . $fld, $usr);
        $txt = $this->sql_if_unset($lan_own, $fmt, $txt, $lan_own);
        $txt = $this->sql_if_unset($lan_usr, $fmt, $txt, $lan_usr);
        $result = ' ' . $txt . ' ' . sql::AS . ' ' . $fld;
        if ($field == $this->name_field()) {
            // translated if a row of the language exists, because a text of that row is only set if it differs from
            // the default language, e.g. the German name "EUR" is stored as null in the German row of the word EUR
            $lan_key = $this->name_sql_esc(language::FLD_ID);
            $found = $this->sql_if_unset(self::LAN_OWN_TBL . '.' . $lan_key, sql_db::FLD_FORMAT_VAL, '0', '1');
            $found = $this->sql_if_unset(self::LAN_USR_TBL . '.' . $lan_key, sql_db::FLD_FORMAT_VAL, $found, '1');
            $fld_found = $this->name_sql_esc($field . self::FLD_EXT_TRANSLATED);
            $result .= ', ' . $found . ' ' . sql::AS . ' ' . $fld_found;
        }
        return $result;
    }

    /**
     * the condition of a user field with the same check whether the field is set as sql_usr_field
     * @param string $fld_ref the field with its table alias e.g. "u.word_name"
     * @param string $field_format sql_db::FLD_FORMAT_TEXT if an empty text is not set, sql_db::FLD_FORMAT_VAL if only null
     * @param string $then the expression if the field is not set e.g. "s.word_name"
     * @param string $else the expression if the field is set e.g. "u.word_name"
     * @return string e.g. "CASE WHEN (u.word_name <> '' IS NOT TRUE) THEN s.word_name ELSE u.word_name END"
     */
    private function sql_if_unset(string $fld_ref, string $field_format, string $then, string $else): string
    {
        if ($this->db_type == sql_db::MYSQL) {
            $result = sql::CASE_MYSQL . $fld_ref . ' ' . sql::IS_NULL
                . sql::THEN_MYSQL . ' ' . $then . sql::ELSE_MYSQL . ' ' . $else . ')';
        } elseif ($field_format == sql_db::FLD_FORMAT_TEXT) {
            $result = sql::CASE . ' (' . $fld_ref . " <> '' " . sql::NOT_TRUE . ') '
                . sql::THEN . ' ' . $then . ' ' . sql::ELSE . ' ' . $else . ' ' . sql::END;
        } else {
            $result = sql::CASE . ' (' . $fld_ref . ' ' . sql::IS_NULL . ') '
                . sql::THEN . ' ' . $then . ' ' . sql::ELSE . ' ' . $else . ' ' . sql::END;
        }
        return $result;
    }

    /**
     * @param string $field the field name of the user-specific field
     * @param string $field_format the given format e.g. sql_db::FLD_FORMAT_TEXT
     * @return string the format that decides when the user field is set
     */
    private function usr_field_format(string $field, string $field_format): string
    {
        // an empty description of a user row is the overwrite that clears the standard description,
        // so only null shows the standard text, like for every text field in mysql
        if ($this->db_type == sql_db::POSTGRES
            and $field_format == sql_db::FLD_FORMAT_TEXT and $field == fields::FLD_DESCRIPTION) {
            $field_format = sql_db::FLD_FORMAT_VAL;
        }
        return $field_format;
    }

    /**
     * internal interface function for sql_usr_field using the class db type settings and number fields
     * @param string $field the field name of the user-specific field
     * @param string $stb_tbl the table prefix for the table with the default values for all users
     * @param string $usr_tbl the table prefix for the table with the user-specific values
     * @param string $as to overwrite the field name than contains the user-specific value or the default value
     * @return string the SQL statement for a field taken from the user sandbox table or from the table with the common values
     */
    private function set_field_usr_num(
        string $field, string $stb_tbl = sql_db::STD_TBL, string $usr_tbl = sql_db::USR_TBL, string $as = ''): string
    {
        return $this->sql_usr_field($field, sql_db::FLD_FORMAT_VAL, $stb_tbl, $usr_tbl, $as);
    }

    /**
     * internal interface function for sql_usr_field using the class db type settings and geo point fields
     * @param string $field the field name of the user-specific field
     * @param string $stb_tbl the table prefix for the table with the default values for all users
     * @param string $usr_tbl the table prefix for the table with the user-specific values
     * @param string $as to overwrite the field name than contains the user-specific value or the default value
     * @return string the SQL statement for a field taken from the user sandbox table or from the table with the common values
     */
    private function set_field_usr_geo(
        string $field, string $stb_tbl = sql_db::STD_TBL, string $usr_tbl = sql_db::USR_TBL, string $as = ''): string
    {
        return $this->sql_usr_field($field, sql_db::FLD_FORMAT_GEO, $stb_tbl, $usr_tbl, $as);
    }

    /**
     * internal interface function for sql_usr_field using the class db type settings and number fields
     * @param string $field the field name of the user-specific field
     * @return string the SQL statement for a field taken from the user sandbox table or from the table with the common values
     */
    private function set_field_num_dummy(string $field): string
    {
        return " 0 " . sql::AS . " " . $field;
    }

    /**
     * internal interface function for sql_usr_field using the class db type settings and datetime fields
     * @param string $field the field name of the user-specific field
     * @return string the SQL statement for a field taken from the user sandbox table or from the table with the common values
     */
    private function set_field_date_dummy(string $field): string
    {
        return " now() " . sql::AS . " " . $field;
    }

    /**
     * internal interface function for sql_usr_field using the class db type settings and number fields
     * @param string $fields with a list of the query result field names for the group statement
     * @param string $field the field name of the user-specific field
     * @param string $stb_tbl the table prefix for the table with the default values for all users
     * @param string $as to overwrite the field name than contains the user-specific value or the default value
     * @return string the SQL statement for a field taken from the user sandbox table or from the table with the common values
     */
    private function set_field_usr_count(
        string $fields, string $field, string $stb_tbl = sql_db::LNK_TBL, string $as = ''): string
    {
        return ' '
            . sql::FROM
            . ' ( ' . sql::SELECT . ' ' . $fields
            . ', count(' . $stb_tbl . '.' . $field . ') '
            . sql::AS . ' ' . $as;
    }

    /**
     * internal interface function for sql_usr_field using the class db type settings and boolean / tinyint fields
     * @param string $field the field name of the user-specific field
     * @param string $as to overwrite the field name than contains the user-specific value or the default value
     * @return string the SQL statement for a field taken from the user sandbox table or from the table with the common values
     */
    private function set_field_usr_bool(
        string $field, string $as = ''): string
    {
        return $this->sql_usr_field(
            $field, sql_db::FLD_FORMAT_BOOL, sql_db::STD_TBL, sql_db::USR_TBL, $as);
    }

    /**
     * create the sql statement to get the user-specific value if it is set or the value for all users
     * uses $db_type is the SQL database type which is in this case independent of the class setting to be able to use it anywhere
     * @param string $field the field name of the user-specific field
     * @param string $field_format the enum of the sql field type e.g. INT
     * @param string $stb_tbl the table prefix for the table with the default values for all users
     * @param string $usr_tbl the table prefix for the table with the user-specific values
     * @param string $as to overwrite the field name than contains the user-specific value or the default value
     * @return string the SQL statement for a field taken from the user sandbox table or from the table with the common values
     */
    private function sql_usr_field(
        string $field, string $field_format, string $stb_tbl, string $usr_tbl, string $as = ''): string
    {
        $result = '';
        if ($as == '') {
            $as = $field;
        }
        $field_format = $this->usr_field_format($field, $field_format);
        if ($this->db_type == sql_db::POSTGRES) {
            if ($field_format == sql_db::FLD_FORMAT_TEXT) {
                $result = " "
                    . sql::CASE . " (" . $usr_tbl . "." . $field . " <> '' " . sql::NOT_TRUE . ") "
                    . sql::THEN . " " . $stb_tbl . "." . $field . " "
                    . sql::ELSE . " " . $usr_tbl . "." . $field . " " . sql::END . " "
                    . sql::AS . " " . $as;
            } elseif ($field_format == sql_db::FLD_FORMAT_VAL) {
                $result = " "
                    . sql::CASE . " (" . $usr_tbl . "." . $field . " " . sql::IS_NULL . ") "
                    . sql::THEN . " " . $stb_tbl . "." . $field . " "
                    . sql::ELSE . " " . $usr_tbl . "." . $field . " " . sql::END . " "
                    . sql::AS . " " . $as;
            } elseif ($field_format == sql_db::FLD_FORMAT_GEO) {
                $result = " "
                    . sql::CASE . " (point_eq(" . $usr_tbl . "." . $field . ", " . sql::NULL . ")) "
                    . sql::THEN . " " . $stb_tbl . "." . $field . " "
                    . sql::ELSE . " " . $usr_tbl . "." . $field . " " . sql::END . " "
                    . sql::AS . " " . $as;
            } elseif ($field_format == sql_db::FLD_FORMAT_BOOL) {
                $result = " "
                    . sql::CASE . " (" . $usr_tbl . "." . $field . " " . sql::IS_NULL . ") "
                    . sql::THEN . " " . sql::COALESCE . "(" . $stb_tbl . "." . $field . ",0) "
                    . sql::ELSE . " " . sql::COALESCE . "(" . $usr_tbl . "." . $field . ",0) " . sql::END . " "
                    . sql::AS . " " . $as;
            } else {
                log_err('Unexpected field format ' . $field_format);
            }
        } elseif ($this->db_type == sql_db::MYSQL) {
            if ($field_format == sql_db::FLD_FORMAT_TEXT
                or $field_format == sql_db::FLD_FORMAT_VAL
                or $field_format == sql_db::FLD_FORMAT_GEO) {
                $result = ' '
                    . sql::CASE_MYSQL . $usr_tbl . '.' . $field . ' ' . sql::IS_NULL
                    . sql::THEN_MYSQL . ' ' . $stb_tbl . '.' . $field
                    . sql::ELSE_MYSQL . ' ' . $usr_tbl . '.' . $field . ') '
                    . sql::AS . ' ' . $as;
            } elseif ($field_format == sql_db::FLD_FORMAT_BOOL) {
                $result = ' '
                    . sql::CASE_MYSQL . $usr_tbl . '.' . $field . ' ' . sql::IS_NULL
                    . sql::THEN_MYSQL . ' ' . sql::COALESCE . '(' . $stb_tbl . '.' . $field . ',0)'
                    . sql::ELSE_MYSQL . ' ' . sql::COALESCE . '(' . $usr_tbl . '.' . $field . ',0)) '
                    . sql::AS . ' ' . $as;
            } else {
                log_err('Unexpected field format ' . $field_format);
            }
        } else {
            log_err('Unexpected database type ' . $this->db_type);
        }
        return $result;
    }


    /*
     * db roles
     */

    /**
     * create the SQL statement to add a role to the database
     * TODO Prio 2 review and test the MySQL role
     * @param string $name
     * @param string $pw
     * @return string the sql statement to create a role
     */
    function create_db_role(string $name, string $pw): string
    {
        $sql = sql::ROLE_CREATE . ' ' . $name . ' ';
        if ($this->db_type == sql_db::POSTGRES) {
            $sql .= sql::ROLE_WITH . ' ' . sql::PASSWORD . $pw . sql::PASSWORD_END;
        } elseif ($this->db_type == sql_db::MYSQL) {
            $sql .= sql::ROLE_WITH_MYSQL . ' ' . sql::PASSWORD . $pw . sql::PASSWORD_END;
        } else {
            log_err('Unexpected database type ' . $this->db_type);
        }
        $sql .= sql::SEP;
        return $sql;
    }


    /*
     * internal helper
     */

    /**
     * @param string $txt sql fields that should be separated with a comma
     * @return string the original text with the sql separator if the text is not empty
     */
    private function sep(string $txt): string
    {
        if ($txt != '') {
            return $txt . ', ';
        } else {
            return '';
        }
    }

    /**
     * @param string $class where the namespace should be removed to get the db type name
     * @return string the db type name without the class namespace
     */
    function class_to_name(string $class): string
    {
        $lib = new library();
        return $lib->class_to_name($class);
    }

    /**
     * @param array $tbl_types list of sql table types that specifies the current case
     * @return bool true if the list of types specifies that the value has no user overwrites
     */
    function is_user(array $tbl_types): bool
    {
        if (in_array(sql_type::USER, $tbl_types)) {
            return true;
        } else {
            return false;
        }
    }

    function is_MySQL(): bool
    {
        if ($this->db_type == sql_db::MYSQL) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * function that can be overwritten by the child object
     * e.g. if the object name does not match the generated id field name
     * e.g. to group_id for values and results
     * @return string|array the field name(s) of the prime database index of the object
     */
    function id_field(): string|array
    {
        $lib = new library();
        return $lib->class_to_name($this::class) . sql_db::FLD_EXT_ID;
    }

    /**
     * @return string|array with the name of the id field
     */
    function id_field_name(): string|array
    {
        return $this->id_field;
    }


    /*
     * field, value and sql field type list
     */

    /**
     * @param array $fld_val_typ_lst an array with an array of the field name, value and the sql field type
     * @return array with the sql field names of the given list
     */
    function get_fields(array $fld_val_typ_lst): array
    {
        $fields = [];
        foreach ($fld_val_typ_lst as $fld_val) {
            $fields[] = $fld_val[0];
        }
        return $fields;
    }

    /**
     * @param array $fld_val_typ_lst an array with an array of the field name, value and the sql field type
     * @return array with the sql field values of the given list
     */
    function get_values(array $fld_val_typ_lst): array
    {
        $values = [];
        foreach ($fld_val_typ_lst as $fld_val) {
            $values[] = $fld_val[1];
        }
        return $values;
    }

    /**
     * @param array $fld_val_typ_lst an array with an array of the field name, value and the sql field type
     * @return array with the sql field types of the given list
     */
    function get_types(array $fld_val_typ_lst): array
    {
        $types = [];
        foreach ($fld_val_typ_lst as $fld_val) {
            $types[] = $fld_val[2];
        }
        return $types;
    }

}
