<?php

/*

    model/db/sql_db.php - the SQL database link and abstraction layer
    -------------------

    the database link is reduced to a very few basic functions that exists on all databases
    this way an apache droid or hadoop adapter should also be possible
    at the moment adapter to MySQL and Postgres are working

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

namespace Zukunft\ZukunftCom\main\php\cfg\db;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_sync_sequences.php';
//include_once paths::DB . 'db_check.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_COMPONENT . 'component.php';
include_once paths::MODEL_COMPONENT . 'component_link.php';
include_once paths::MODEL_COMPONENT . 'component_link_type.php';
include_once paths::MODEL_COMPONENT . 'component_type.php';
include_once paths::MODEL_COMPONENT . 'position_type.php';
include_once paths::MODEL_COMPONENT . 'view_style.php';
include_once paths::MODEL_ELEMENT . 'element.php';
include_once paths::MODEL_ELEMENT . 'element_type.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_link.php';
include_once paths::MODEL_FORMULA . 'formula_link_type.php';
include_once paths::MODEL_FORMULA . 'formula_type.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_cache.php';
include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::MODEL_HELPER . 'db_cache_status.php';
include_once paths::MODEL_HELPER . 'db_cache_type.php';
include_once paths::MODEL_HELPER . 'type_list.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_IMPORT . 'import_file.php';
include_once paths::MODEL_SANDBOX . 'protection_type.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'share_type.php';
include_once paths::MODEL_SYSTEM . 'ip_range.php';
include_once paths::MODEL_SYSTEM . 'ip_range_list.php';
include_once paths::MODEL_SYSTEM . 'job.php';
include_once paths::MODEL_SYSTEM . 'job_time.php';
include_once paths::MODEL_SYSTEM . 'job_status.php';
include_once paths::MODEL_SYSTEM . 'job_type.php';
include_once paths::MODEL_SYSTEM . 'log.php';
include_once paths::MODEL_SYSTEM . 'sys_log_status.php';
include_once paths::MODEL_SYSTEM . 'sys_log_status_list.php';
include_once paths::MODEL_SYSTEM . 'sys_log_level_list.php';
include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LANGUAGE . 'language_form.php';
include_once paths::MODEL_SYSTEM . 'log.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_action.php';
include_once paths::MODEL_LOG . 'change_field.php';
include_once paths::MODEL_LOG . 'change_link.php';
include_once paths::MODEL_LOG . 'change_values_big.php';
include_once paths::MODEL_LOG . 'change_values_norm.php';
include_once paths::MODEL_LOG . 'change_values_prime.php';
include_once paths::MODEL_LOG . 'change_values_time_big.php';
include_once paths::MODEL_LOG . 'change_values_time_norm.php';
include_once paths::MODEL_LOG . 'change_values_text_norm.php';
include_once paths::MODEL_LOG . 'change_values_time_prime.php';
include_once paths::MODEL_LOG . 'change_values_text_big.php';
include_once paths::MODEL_LOG . 'change_values_text_prime.php';
include_once paths::MODEL_LOG . 'change_values_geo_big.php';
include_once paths::MODEL_LOG . 'change_values_geo_norm.php';
include_once paths::MODEL_LOG . 'change_values_geo_prime.php';
include_once paths::MODEL_LOG . 'change_table.php';
include_once paths::MODEL_LOG . 'change_table_field.php';
include_once paths::MODEL_LOG . 'changes_big.php';
include_once paths::MODEL_LOG . 'changes_norm.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_table.php';
include_once paths::MODEL_PHRASE . 'phrase_table_status.php';
include_once paths::MODEL_PHRASE . 'phrase_type.php';
include_once paths::MODEL_SYSTEM . 'pod.php';
include_once paths::MODEL_SYSTEM . 'pod_status.php';
include_once paths::MODEL_SYSTEM . 'pod_type.php';
include_once paths::MODEL_REF . 'ref.php';
include_once paths::MODEL_REF . 'ref_type.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_SYSTEM . 'session.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_REF . 'source_type.php';
include_once paths::MODEL_SYSTEM . 'sys_log.php';
include_once paths::MODEL_SYSTEM . 'sys_log_function.php';
include_once paths::MODEL_SYSTEM . 'sys_log_level.php';
include_once paths::MODEL_SYSTEM . 'sys_log_status.php';
include_once paths::MODEL_SYSTEM . 'sys_log_level.php';
include_once paths::MODEL_SYSTEM . 'system_time.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_HELPER . 'type_lists.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_log.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_USER . 'user_profile.php';
include_once paths::MODEL_USER . 'user_profile_list.php';
include_once paths::MODEL_USER . 'user_type.php';
include_once paths::MODEL_USER . 'user_type_list.php';
include_once paths::MODEL_USER . 'user_status.php';
include_once paths::MODEL_USER . 'user_status_list.php';
include_once paths::MODEL_USER . 'user_official_type.php';
include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_time.php';
include_once paths::MODEL_VALUE . 'value_text.php';
include_once paths::MODEL_VALUE . 'value_geo.php';
include_once paths::MODEL_VALUE . 'value_time_series.php';
include_once paths::MODEL_VALUE . 'value_ts_data.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_VERB . 'verb_list.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::MODEL_VIEW . 'view_link_type.php';
include_once paths::MODEL_VIEW . 'view_sys_list.php';
include_once paths::MODEL_VIEW . 'term_view.php';
include_once paths::MODEL_VIEW . 'view_type.php';
include_once paths::MODEL_VIEW . 'view_relation.php';
include_once paths::MODEL_VIEW . 'view_relation_type.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::SERVICE . 'config.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'files.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'language_codes.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'sys_log_levels.php';
include_once paths::SHARED_ENUM . 'user_profiles.php';
include_once paths::SHARED_ENUM . 'user_statuum.php';
include_once paths::SHARED_HELPER . 'Translator.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_TYPES . 'db_cache_statuum.php';
include_once paths::SHARED_TYPES . 'job_types.php';
include_once paths::SHARED_TYPES . 'job_statuum.php';
include_once paths::SHARED_TYPES . 'protection_types.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED_TYPES . 'view_link_types.php';
include_once paths::SHARED_TYPES . 'view_relation_types.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'url_var.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

include_once paths::TEST_CONST . 'word_names.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link_type;
use Zukunft\ZukunftCom\main\php\cfg\component\component_type;
use Zukunft\ZukunftCom\main\php\cfg\component\position_type;
use Zukunft\ZukunftCom\main\php\cfg\component\view_style;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_level;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_type_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_type;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_status;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_type;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\import\import_file;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_prime;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\protection_type;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\share_type;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range_list;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_time;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status;
use Zukunft\ZukunftCom\main\php\cfg\system\job_type;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\language_form;
use Zukunft\ZukunftCom\main\php\cfg\system\log;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table_field;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_big;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_norm;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_table;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_table_status;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_type;
use Zukunft\ZukunftCom\main\php\cfg\system\pod;
use Zukunft\ZukunftCom\main\php\cfg\system\pod_status;
use Zukunft\ZukunftCom\main\php\cfg\system\pod_type;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_type;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\system\session;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_type;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_lists;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile;
use Zukunft\ZukunftCom\main\php\cfg\user\user_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user_official_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile_list;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time_series;
use Zukunft\ZukunftCom\main\php\cfg\value\value_ts_data;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_link_type;
use Zukunft\ZukunftCom\main\php\cfg\view\view_sys_list;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_type;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\files as files_shared;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\language_codes;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\enum\user_statuum;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types as protect_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_link_types;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Exception;
use mysqli;
use mysqli_result;
use mysqli_stmt;
use PDOException;
use PgSql\Connection;

class sql_db
{

    // these databases can be used at the moment (must be the same as in zu_lib)
    const string POSTGRES = "postgres";
    const string MYSQL = "MySQL";
    // the server api of php for a script e.g. an install or a test (PHP_SAPI), the only one that may set up the database
    const string SAPI_CLI = "cli";
    // the names in db_grants.sql that are replaced by those of the pod
    const string GRANTS_APP_USER = '{app_user}';
    const string GRANTS_DB_NAME = '{db_name}';
    const string GRANTS_CACHE_USER = '{cache_user}';
    const string GRANTS_READ_USER = '{read_user}';
    const string GRANTS_ADMIN_USER = '{admin_user}';
    const string GRANTS_ADMIN_NAME = '{admin_name}';
    // the rights that a connection needs, ordered from the fewest to the most (see use_role)
    const string ROLE_CACHE = 'cache';
    const string ROLE_READ = 'read';
    const string ROLE_WRITE = 'write';
    const string ROLE_ADMIN = 'admin';
    const array ROLE_ORDER = [self::ROLE_CACHE, self::ROLE_READ, self::ROLE_WRITE, self::ROLE_ADMIN];
    // a statement that only reads; any other, also an unknown one, is executed by the write user
    const string READ_PATTERN = '/^\s*(PREPARE\s+\S+\s*(\([^)]*\)\s*)?AS\s+)?SELECT\b/i';
    // the text that the user sees if the database cannot be connected, without the connection details
    const string MSG_NO_CONNECTION = "Cannot connect to the database";
    // the lock of the database that allows only one setup at a time: the id for postgres, the name for mysql and the
    // name of the result field (see setup_lock)
    const int SETUP_LOCK_ID = 26121201;
    const string SETUP_LOCK_NAME = "zukunft_setup";
    const string SETUP_LOCK_FLD = "setup_locked";
    const array DB_LIST = [POSTGRES, MYSQL];

    const string POSTGRES_PATH = "postgres";
    const string MYSQL_PATH = "mysql";

    const string POSTGRES_EXT = "";
    const string MYSQL_EXT = "_mysql";

    // data retrieval settings
    const int SQL_QUERY_NAME_MAX_LEN = 62; // the query name cannot be longer than 62 chars at least for some databases

    // default settings for sql
    const int ROW_LIMIT = 20; // default number of rows per page/query if the user has not defined another limit
    const int ROW_MAX = 2000; // the max number of rows per query to avoid long response times
    // the longest wait for the rows of a query of an api call with status lines before the due status line is sent
    // (pg_wait_with_status); the wait ends at once when the database answers, so that a fast query is not slower
    const int STATUS_WAIT_MICROSEC = 100000;
    // the start of the internal error text if a read has no database connection, followed by the name of the query
    const string MSG_CONNECTION_LOST = 'Database connection lost when reading ';
    // the text before the functions that have called a read without connection e.g. a unit test step that reads
    const string MSG_CALLED_BY = ' called by ';

    const string TBL_USER_PREFIX = 'user_';

    // the synthetic view tables (VT) for union query creation
    const string VT_PHRASE_GROUP_LINK = 'group_link'; // TODO Prio 2 deprecate

    // difference between the object name and the table name
    const string TABLE_EXTENSION = 's';

    // reserved words that are automatically escaped

    // based on https://www.Postgres.org/docs/current/sql-keywords-appendix.html from 2021-06-13
    const array POSTGRES_RESERVED_NAMES = ['AND ', 'ANY ', 'ARRAY ', 'AS ', 'ASC ', 'ASYMMETRIC ', 'BOTH ', 'CASE ', 'CAST ', 'CHECK ', 'COLLATE ', 'COLUMN ', 'CONSTRAINT ', 'CREATE ', 'CURRENT_CATALOG ', 'CURRENT_DATE ', 'CURRENT_ROLE ', 'CURRENT_TIME ', 'CURRENT_TIMESTAMP ', 'CURRENT_USER ', 'DEFAULT ', 'DEFERRABLE ', 'DESC ', 'DISTINCT ', 'DO ', 'ELSE ', 'END ', 'EXCEPT ', 'FALSE ', 'FETCH ', 'FOR ', 'FOREIGN ', 'FROM ', 'GRANT ', 'GROUP ', 'HAVING ', 'IN ', 'INITIALLY ', 'INTERSECT ', 'INTO ', 'LATERAL ', 'LEADING ', 'LIMIT ', 'LOCALTIME ', 'LOCALTIMESTAMP ', 'NOT ', 'NULL ', 'OFFSET ', 'ON ', 'ONLY ', 'OR ', 'ORDER ', 'PLACING ', 'PRIMARY ', 'REFERENCES ', 'RETURNING ', 'SELECT ', 'SESSION_USER ', 'SOME ', 'SYMMETRIC ', 'TABLE ', 'THEN ', 'TO ', 'TRAILING ', 'TRUE ', 'UNION ', 'UNIQUE ', 'USER ', 'USING ', 'VARIADIC ', 'WHEN ', 'WHERE ', 'WINDOW ', 'WITH ',];
    // extra names for backward compatibility
    const array POSTGRES_RESERVED_NAMES_EXTRA = ['USER'];

    // Based on MySQL version 8
    const array MYSQL_RESERVED_NAMES = ['ACCESSIBLE', 'ADD', 'ALL', 'ALTER', 'ANALYZE', 'AND', 'AS', 'ASC', 'ASENSITIVE', 'BEFORE', 'BETWEEN', 'BIGINT', 'BINARY', 'BLOB', 'BOTH', 'BY', 'CALL', 'CASCADE', 'CASE', 'CHANGE', 'CHAR', 'CHARACTER', 'CHECK', 'COLLATE', 'COLUMN', 'CONDITION', 'CONSTRAINT', 'CONTINUE', 'CONVERT', 'CREATE', 'CROSS', 'CUME_DIST', 'CURRENT_DATE', 'CURRENT_TIME', 'CURRENT_TIMESTAMP', 'CURRENT_USER', 'CURSOR', 'DATABASE', 'DATABASES', 'DAY_HOUR', 'DAY_MICROSECOND', 'DAY_MINUTE', 'DAY_SECOND', 'DEC', 'DECIMAL', 'DECLARE', 'DEFAULT', 'DELAYED', 'DELETE', 'DENSE_RANK', 'DESC', 'DESCRIBE', 'DETERMINISTIC', 'DISTINCT', 'DISTINCTROW', 'DIV', 'DOUBLE', 'DROP', 'DUAL', 'EACH', 'ELSE', 'ELSEIF', 'EMPTY', 'ENCLOSED', 'ESCAPED', 'EXCEPT', 'EXCEPT', 'EXISTS', 'EXIT', 'EXPLAIN', 'FALSE', 'FETCH', 'FIRST_VALUE', 'FLOAT', 'FLOAT4', 'FLOAT8', 'FOR', 'FORCE', 'FOREIGN', 'FROM', 'FULLTEXT', 'GENERATED', 'GET', 'GRANT', 'GROUP', 'GROUPING', 'GROUPS', 'HAVING', 'HIGH_PRIORITY', 'HOUR_MICROSECOND', 'HOUR_MINUTE', 'HOUR_SECOND', 'IF', 'IGNORE', 'IN', 'INDEX', 'INFILE', 'INNER', 'INOUT', 'INSENSITIVE', 'INSERT', 'INT', 'INT1', 'INT2', 'INT3', 'INT4', 'INT8', 'INTEGER', 'INTERVAL', 'INTO', 'IO_AFTER_GTIDS', 'IO_BEFORE_GTIDS', 'IS', 'ITERATE', 'JOIN', 'JSON_TABLE', 'KEY', 'KEYS', 'KILL', 'LAG', 'LAST_VALUE', 'LATERAL', 'LEAD', 'LEADING', 'LEAVE', 'LEFT', 'LIKE', 'LIMIT', 'LINEAR', 'LINES', 'LOAD', 'LOCALTIME', 'LOCALTIMESTAMP', 'LOCK', 'LONG', 'LONGBLOB', 'LONGTEXT', 'LOOP', 'LOW_PRIORITY', 'MASTER_BIND', 'MASTER_SSL_VERIFY_SERVER_CERT', 'MATCH', 'MAXVALUE', 'MEDIUMBLOB', 'MEDIUMINT', 'MEDIUMTEXT', 'MIDDLEINT', 'MINUTE_MICROSECOND', 'MINUTE_SECOND', 'MOD', 'MODIFIES', 'NATURAL', 'NO_WRITE_TO_BINLOG', 'NOT', 'NTH_VALUE', 'NTILE', 'NULL', 'NUMERIC', 'OF', 'ON', 'OPTIMIZE', 'OPTIMIZER_COSTS', 'OPTION', 'OPTIONALLY', 'OR', 'ORDER', 'OUT', 'OUTER', 'OUTFILE', 'OVER', 'PARTITION', 'PERCENT_RANK', 'PRECISION', 'PRIMARY', 'PROCEDURE', 'PURGE', 'RANGE', 'RANK', 'READ', 'READ_WRITE', 'READS', 'REAL', 'RECURSIVE', 'REFERENCES', 'REGEXP', 'RELEASE', 'RENAME', 'REPEAT', 'REPLACE', 'REQUIRE', 'RESIGNAL', 'RESTRICT', 'RETURN', 'REVOKE', 'RIGHT', 'RLIKE', 'ROW_NUMBER', 'SCHEMA', 'SCHEMAS', 'SECOND_MICROSECOND', 'SELECT', 'SENSITIVE', 'SEPARATOR', 'SET', 'SHOW', 'SIGNAL', 'SMALLINT', 'SPATIAL', 'SPECIFIC', 'SQL', 'SQL_BIG_RESULT', 'SQL_CALC_FOUND_ROWS', 'SQL_SMALL_RESULT', 'SQLEXCEPTION', 'SQLSTATE', 'SQLWARNING', 'SSL', 'STARTING', 'STORED', 'STRAIGHT_JOIN', 'SYSTEM', 'TABLE', 'TERMINATED', 'THEN', 'TINYBLOB', 'TINYINT', 'TINYTEXT', 'TO', 'TRAILING', 'TRIGGER', 'TRUE', 'UNDO', 'UNION', 'UNIQUE', 'UNLOCK', 'UNSIGNED', 'UPDATE', 'USAGE', 'USE', 'USING', 'UTC_DATE', 'UTC_TIME', 'UTC_TIMESTAMP', 'VALUES', 'VARBINARY', 'VARCHAR', 'VARCHARACTER', 'VARYING', 'VIRTUAL', 'WHEN', 'WHERE', 'WHILE', 'WINDOW', 'WITH', 'WRITE', 'XOR', 'YEAR_MONTH', 'ZEROFILL'];
    // extra names for backward compatibility
    const array MYSQL_RESERVED_NAMES_EXTRA = ['VALUE', 'VALUES', 'URL'];

    // setup header and footer
    const string SETUP_HEADER = 'ALTER DATABASE zukunft SET search_path TO public;';
    const string SETUP_HEADER_MYSQL = 'SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO"; SET time_zone = "+00:00"; /*!40101 SET @OLD_CHARACTER_SET_CLIENT = @@CHARACTER_SET_CLIENT */; /*!40101 SET @OLD_CHARACTER_SET_RESULTS = @@CHARACTER_SET_RESULTS */; /*!40101 SET @OLD_COLLATION_CONNECTION = @@COLLATION_CONNECTION */; /*!40101 SET NAMES utf8 */; -- Database:`zukunft` ';

    const string SETUP_FOOTER = '';
    const string SETUP_FOOTER_MYSQL = '/*!40101 SET CHARACTER_SET_CLIENT = @OLD_CHARACTER_SET_CLIENT */; /*!40101 SET CHARACTER_SET_RESULTS = @OLD_CHARACTER_SET_RESULTS */; /*!40101 SET COLLATION_CONNECTION = @OLD_COLLATION_CONNECTION */;';
    const string SETUP_COMMENT = '--';
    const string SETUP_INDEX = 'indexes for tables';
    const string SETUP_INDEX_COM = 'remark: no index needed for preloaded tables such as phrase types';
    const string SETUP_FOREIGN_KEY = 'foreign key constraints and auto_increment for tables';

    // db field names that are used in many classes
    const sql_field_type FLD_EXCLUDED_SQL_TYP = sql_field_type::BOOL;
    const sql_field_type FLD_DESCRIPTION_SQL_TYP = sql_field_type::TEXT;
    const sql_field_type FLD_CODE_ID_SQL_TYP = sql_field_type::CODE_ID;
    const string FLD_CONST = 'const'; // for the view creation to indicate that the field name as a const

    const sql_field_type FLD_USAGE_SQL_TYP = sql_field_type::INT;
    const sql_field_type FLD_IMPACT_SQL_TYP = sql_field_type::NUMERIC_FLOAT;
    // TODO Prio 3 MAYBE convert the impact to a percent value of relative importance e.g. is 100% if all values, results, triples, formulas and views use this word; should be possible to adjust the weight of e.g. values and views with the user-specific system settings

    // the formatting used to convert a php DateTime var to a SQL string (maybe add "c" for time zone)
    const string DATE_FORMAT = 'Y-m-d H:i:s';
    const string DATE_FORMAT_MYSQL = 'Y-m-d H:i:s';

    // classes that have a database table in order of suggested table creation so that depending on tables are created later
    const array DB_TABLE_CLASSES = [
        config::class,
        sys_log_level::class,
        sys_log_status::class,
        sys_log_function::class,
        sys_log::class,
        system_time_type::class,
        system_time::class,
        db_cache_status::class,
        db_cache_type::class,
        db_cache::class,
        db_cache_page::class,
        job_status::class,
        job_type::class,
        job_time::class,
        job::class,
        user_profile::class,
        user_type::class,
        user_status::class,
        user_official_type::class,
        user::class,
        ip_range::class,
        session::class,
        user_log::class,
        change_action::class,
        change_table::class,
        change_field::class,
        change::class,
        changes_norm::class,
        changes_big::class,
        change_values_prime::class,
        change_values_norm::class,
        change_values_big::class,
        change_values_time_prime::class,
        change_values_time_norm::class,
        change_values_time_big::class,
        change_values_text_norm::class,
        change_values_text_prime::class,
        change_values_text_big::class,
        change_values_geo_prime::class,
        change_values_geo_norm::class,
        change_values_geo_big::class,
        change_link::class,
        pod_type::class,
        pod_status::class,
        pod::class,
        protection_type::class,
        share_type::class,
        language::class,
        language_form::class,
        word::class,
        verb::class,
        triple::class,
        phrase_table_status::class,
        phrase_table::class,
        phrase_type::class,
        group::class,
        source_type::class,
        source::class,
        ref_type::class,
        ref::class,
        value::class,
        value_ts_data::class,
        element_type::class,
        element::class,
        formula_type::class,
        formula::class,
        formula_link_type::class,
        formula_link::class,
        result::class,
        view_type::class,
        view_style::class,
        view::class,
        view_link_type::class,
        term_view::class,
        view_relation_type::class,
        view_relation::class,
        component_link_type::class,
        position_type::class,
        component_type::class,
        component::class,
        component_link::class
    ];

    // classes that have a database table in order of least depending first to avoid the usage of CASCADE on truncate
    // array with true for the table with user overwrites
    const array DB_TABLE_CLASSES_DESC_DEPENDING = [
        [value::class, true],
        value::class,
        result::class,
        element::class,
        element_type::class,
        [formula_link::class, true],
        formula_link::class,
        [formula::class, true],
        formula::class,
        formula_type::class,
        [component_link::class, true],
        component_link::class,
        component_link_type::class,
        [component::class, true],
        component::class,
        component_type::class,
        [view::class, true],
        view::class,
        view_type::class,
        view_style::class,
        [group::class, true],
        group::class,
        verb::class,
        [triple::class, true],
        triple::class,
        [word::class, true],
        word::class,
        phrase_type::class,
        [source::class, true],
        source::class,
        source_type::class,
        ref::class,
        ref_type::class,
        change_link::class,
        change::class,
        changes_norm::class,
        changes_big::class,
        change_action::class,
        change_field::class,
        change_table::class,
        config::class,
        job::class,
        job_status::class,
        job_type::class,
        //sql_db::TBL_SYS_SCRIPT,
        sys_log::class,
        sys_log_status::class,
        sys_log_function::class,
        db_cache::class,
        db_cache_page::class,
        db_cache_status::class,
        db_cache_type::class,
        share_type::class,
        protection_type::class,
        user_log::class,
        user::class,
        user_status::class,
        user_type::class,
        user_profile::class
    ];

    // classes that use a database view
    const array DB_VIEW_CLASSES = [
        phrase::class,
        term::class,
        change_table_field::class
    ];
    // classes that does not have a series id
    const array DB_TABLE_WITHOUT_AUTO_ID = [
        value_ts_data::class,
        value::class,
        result::class,
        language_form::class,
        user_profile_list::class,
        user_profile::class,
        user_type_list::class,
        user_type::class,
        user_status_list::class,
        user_status::class,
        user_official_type::class,
    ];

    // classes that use the prepared sql write statement
    const array DB_WRITE_PREPARED = [
        word::class,
        triple::class,
        source::class,
        ref::class,
        group::class,
        formula::class,
        formula_link::class,
        view::class,
        term_view::class,
        component::class,
        component_link::class
    ];

    // tables that do not have a name
    // e.g. sql_db::TBL_TRIPLE is a link which hase a name, but the generated name can be overwritten, so the standard field naming is not used
    // TODO Prio 2 use class
    // TODO Prio 2 switch the the sql const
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
        change_link::class,
        sys_log::class,
        user_log::class,
        job::class,
        db_cache::class,
        db_cache_page::class,
        sql_db::VT_PHRASE_GROUP_LINK
    ];

    // tables that link two named tables
    // TODO Prio 3 set automatically by set_link_fields???
    const array DB_TYPES_LINK = [
        triple::class,
        formula_link::class,
        component_link::class,
        ref::class
    ];


    // open used name extension for the prepared sql statements
    const string FLD_ID = 'id';                          // used also to name the sql statements
    const string FLD_NAME = 'name';                      // used      to name the sql statements
    const string FLD_SEP = '_';                          // the separator for the SQL field name parts
    const string FLD_EXT_ID = '_id';
    const string FLD_EXT_NAME = '_name';
    const string FLD_EXT_TYPE_ID = '_type_id';

    const string USER_PREFIX = 'user_';                  // prefix used for tables where the user sandbox values are stored

    const string STD_TBL = 's';                          // prefix used for the standard table where data for all users are stored
    const string USR_TBL = 'u';                          // prefix used for the standard table where the user sandbox data is stored
    const string LNK_TBL = 'l';                          // prefix used for the table which should be joined in the result
    const string LNK2_TBL = 'l2';                        // prefix used for the second table which should be joined in the result
    const string LNK3_TBL = 'l3';                        // prefix used for the third table which should be joined in the result
    const string LNK4_TBL = 'l4';                        // prefix used for the fourth table which should be joined in the result
    const string ULK_TBL = 'ul';                         // prefix used for the table which should be joined in the result of the user sandbox data
    const string ULK2_TBL = 'ul2';                       // prefix used for the second user table which should be joined in the result
    const string ULK3_TBL = 'ul3';                       // prefix used for the third user table which should be joined in the result
    const string ULK4_TBL = 'ul4';                       // prefix used for the fourth user table which should be joined in the result
    const string GRP_TBL = 'g';                          // prefix used for the standard table where data for all users are stored

    // formats to force the formatting of a value for an SQL statement e.g. convert true to 1 when using tinyint to save boolean values
    const string FLD_FORMAT_TEXT = 'text';               // to force the text formatting of a value for the SQL statement formatting
    const string FLD_FORMAT_VAL = 'number';              // to force the numeric formatting of a value for the SQL statement formatting
    const string FLD_FORMAT_GEO = 'geo';                 // to force the geo point formatting of a value for the SQL statement formatting
    const string FLD_FORMAT_BOOL = 'boolean';            // to force the boolean formatting of a value for the SQL statement formatting

    const string VAL_BOOL_TRUE = '1';

    // the statements of a write block (exe_block): one transaction per block and in postgres one savepoint per statement
    const string BLOCK_BEGIN = 'BEGIN';
    const string BLOCK_COMMIT = 'COMMIT';
    const string BLOCK_SAVEPOINT = 'SAVEPOINT zu_block_row';
    const string BLOCK_ROLLBACK_ROW = 'ROLLBACK TO SAVEPOINT zu_block_row';
    const string BLOCK_RELEASE_ROW = 'RELEASE SAVEPOINT zu_block_row';

    /*
     * object variables
     */

    public ?string $db_type = null;                 // the database type which should be used for this connection e.g. Postgres or MYSQL
    public connection|bool $postgres_link;          // the link object to the database
    public mysqli|bool $mysql;                      // the MySQL object to the database

    private string $role = self::ROLE_WRITE;        // the rights of the open connection
    private bool $role_failed = false;              // true after a failed change of the role, so that it is reported only once
    private int $reconnect_delay = 0;               // number of seconds of the last reconnect retry delay
    private int $block_depth = 0;                   // the number of open write blocks, so that an inner block uses the transaction of the outer one
    private bool $in_block = false;                 // true while the transaction of a write block is open (exe_block)
    private array $block_created = [];              // the prepared names whose function the running statement of a write block has created, which a rollback of the statement removes again
    public int $repaired_rows = 0;                  // the number of rows that the consistency checks of this connection have added or corrected (see db_check::consistency_check)

    public ?int $usr_id = null;                     // the user id of the person who request the database changes
    public ?user $usr_req = null;                   // the user requesting the current changes on this connection, set once by the entry point; read by set_class as the default query user (moved off the retired $sys->usr_req)
    private ?int $usr_view_id = null;               // the user id of the person which values should be returned e.g. an admin might want to check the data of a user

    private ?string $class = '';                    // based of this database object type the table name and the standard fields are defined e.g. for type "word" the field "word_name" is used
    private ?string $table = '';                    // name of the table that is used for the next query
    private string|array|null $id_field = '';                 // primary key field of the table used
    private ?string $id_from_field = '';            // only for link objects the id field of the source object
    private ?string $id_to_field = '';              // only for link objects the id field of the destination object
    private ?string $id_link_field = '';            // only for link objects the id field of the link type object
    private ?string $name_field = '';               // unique text key field of the table used
    private ?string $query_name = '';               // unique name of the query to precompile and use the query
    private ?array $par_values = [];                // list of the parameter value to make sure they are in the same order as the parameter
    private ?array $par_types = [];                 // list of the parameter types, which also defines a precompiled query
    private ?array $par_use_link = [];              // array of bool, true if the parameter should be used on the linked table
    private array $par_named = [];                  // array of bool, true if the parameter placeholder is already used in the SQL statement
    private ?array $field_lst = [];                 // list of fields that should be returned to the next select query
    private ?array $usr_field_lst = [];             // list of user-specific fields that should be returned to the next select query
    private ?array $usr_num_field_lst = [];         // list of user-specific numeric fields that should be returned to the next select query
    private ?array $usr_bool_field_lst = [];        // list of user-specific boolean / tinyint fields that should be returned to the next select query
    private ?array $usr_only_field_lst = [];        // list of fields that are only in the user sandbox
    private ?array $join_field_lst = [];            // list of fields that should be returned to the next select query that are taken from a joined table
    private ?array $join2_field_lst = [];           // same as $join_field_lst but for the second join
    private ?array $join3_field_lst = [];           // same as $join_field_lst but for the third join
    private ?array $join4_field_lst = [];           // same as $join_field_lst but for the fourth join
    private string $join_field = '';                // if set the field name in the main table that should be used for the join; only needed, if the field name differs from the first target field
    private string $join2_field = '';               // same as $join_field but for the second join
    private string $join3_field = '';               // same as $join_field but for the third join
    private string $join4_field = '';               // same as $join_field but for the fourth join
    private string $join_to_field = '';             // if set the field name in the joined table that should be used for the join; only needed, if the joined field name differ from the type id field
    private string $join2_to_field = '';            // same as $join_field but for the second join
    private string $join3_to_field = '';            // same as $join_field but for the third join
    private string $join4_to_field = '';            // same as $join_field but for the fourth join
    private bool $join_force_rename = false;        // if true force the fields to be renamed to create unique fields e.g. if a similar object is linked
    private bool $join2_force_rename = false;       // same as $join_force_rename but for the second join
    private bool $join3_force_rename = false;       // same as $join_force_rename but for the third join
    private bool $join4_force_rename = false;       // same as $join_force_rename but for the fourth join
    private string $join_select_field = '';         // if set the field name in the joined table that should be used for a where selection
    private string $join2_select_field = '';        // same as $join_select_field but for the second join
    private string $join3_select_field = '';        // same as $join_select_field but for the third join
    private string $join4_select_field = '';        // same as $join_select_field but for the fourth join
    private int $join_select_id = 0;                // if $join_select_field is set the id (int) used for the selection
    private int $join2_select_id = 0;               // same as $join_select_id but for the second join
    private int $join3_select_id = 0;               // same as $join_select_id but for the third join
    private int $join4_select_id = 0;               // same as $join_select_id but for the fourth join
    private string $join_usr_par_name = '';         // the parameter name for the user id
    private ?array $join_usr_field_lst = [];        // list of fields that should be returned to the next select query that are taken from a joined table
    private ?array $join2_usr_field_lst = [];       // same as $join_usr_field_lst but for the second join
    private ?array $join3_usr_field_lst = [];       // same as $join_usr_field_lst but for the third join
    private ?array $join4_usr_field_lst = [];       // same as $join_usr_field_lst but for the fourth join
    private ?array $join_usr_num_field_lst = [];    // list of fields that should be returned to the next select query that are taken from a joined table
    private ?array $join2_usr_num_field_lst = [];   // same as $join_usr_num_field_lst but for the second join
    private ?array $join3_usr_num_field_lst = [];   // same as $join_usr_num_field_lst but for the third join
    private ?array $join4_usr_num_field_lst = [];   // same as $join_usr_num_field_lst but for the fourth join
    private ?array $join_usr_count_field_lst = [];  // list of fields that should be returned to the next select query where the count are taken from a joined table
    private bool $join_usr_count_lan = false;       // true if the user table of the count join has one row per language, so only the default language is counted
    private int $join_usr_count_id = 0;             // the id of the object whose user rows are counted
    private ?string $join_type = '';                // the type name of the table to join
    private ?string $join2_type = '';               // the type name of the second table to join (maybe later switch to join n tables)
    private ?string $join3_type = '';               // the type name of the third table to join (maybe later switch to join n tables)
    private ?string $join4_type = '';               // the type name of the fourth table to join (maybe later switch to join n tables)
    private bool $all_query = false;                // true, if the query is expected to retrieve the standard and the user-specific data
    private bool $usr_query = false;                // true, if the query is expected to retrieve user-specific data
    private bool $join_usr_query = false;           // true, if the joined query is also expected to retrieve user-specific data
    private bool $join2_usr_query = false;          // same as $usr_join_query but for the second join
    private bool $join3_usr_query = false;          // same as $usr_join_query but for the third join
    private bool $join4_usr_query = false;          // same as $usr_join_query but for the fourth join
    private bool $join_usr_added = false;           // true, if the user join statement has been created
    private bool $usr_only_query = false;           // true, if the query is expected to retrieve ONLY the user-specific data without the standard values

    private ?string $fields = '';                   // the fields                SQL statement that is used for the next select query
    private ?string $from = '';                     // the FROM                  SQL statement that is used for the next select query
    private ?string $join = '';                     // the JOIN                  SQL statement that is used for the next select query
    private ?string $where = '';                    // the WHERE condition as an SQL statement that is used for the next select query
    private ?string $order = '';                    // the ORDER                 SQL statement that is used for the next select query
    private ?string $page = '';                     // the LIMIT and OFFSET      SQL statement that is used for the next select query
    private ?string $end = '';                      // the closing               SQL statement that is used for the next select query

    private ?array $prepared_sql_names = [];        // list of all SQL queries that have already been prepared during the open connection
    private ?array $prepared_stmt = [];             // list of the MySQL stmt


    /*
     * construct
     */

    /**
     * set the default db
     */
    function __construct()
    {
        $this->db_type = sql_db::POSTGRES;
        $this->postgres_link = false;
        $this->mysql = false;
    }

    /*
     * set up the environment
     */

    /**
     * reset the previous settings
     */
    private function reset(): void
    {
        $this->reconnect_delay = 0;
        $this->usr_view_id = null;
        $this->table = '';
        $this->id_field = '';
        $this->id_from_field = '';
        $this->id_to_field = '';
        $this->id_link_field = '';
        $this->name_field = '';
        $this->query_name = '';
        $this->par_values = [];
        $this->par_types = [];
        $this->par_use_link = [];
        $this->par_named = [];
        $this->field_lst = [];
        $this->usr_field_lst = [];
        $this->usr_num_field_lst = [];
        $this->usr_bool_field_lst = [];
        $this->usr_only_field_lst = [];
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
        $this->join_usr_field_lst = [];
        $this->join2_usr_field_lst = [];
        $this->join3_usr_field_lst = [];
        $this->join4_usr_field_lst = [];
        $this->join_usr_num_field_lst = [];
        $this->join2_usr_num_field_lst = [];
        $this->join3_usr_num_field_lst = [];
        $this->join4_usr_num_field_lst = [];
        $this->join_usr_count_field_lst = [];
        $this->join_usr_count_lan = false;
        $this->join_usr_count_id = 0;
        $this->join_type = '';
        $this->join2_type = '';
        $this->join3_type = '';
        $this->join4_type = '';
        $this->join_usr_query = false;
        $this->join2_usr_query = false;
        $this->join3_usr_query = false;
        $this->join4_usr_query = false;
        $this->join_usr_added = false;
        $this->all_query = false;
        $this->usr_query = false;
        $this->usr_only_query = false;
        $this->fields = '';
        $this->from = '';
        $this->join = '';
        $this->where = '';
        $this->order = '';
        $this->page = '';
        $this->end = '';
    }

    /*
     * set and get
     */


    function retry_delay(): int
    {
        global $cfg;
        if ($this->reconnect_delay == 0) {
            $this->reconnect_delay = $cfg->get_by([words::DATABASE, words::RETRY, triples::START_DELAY], def::FALLBACK_RETRY);
        } else {
            $max_delay = $cfg->get_by([words::DATABASE, words::RETRY, triples::MAX_DELAY], def::FALLBACK_RETRY);
            if ($this->reconnect_delay * 2 < $max_delay) {
                $this->reconnect_delay = $this->reconnect_delay * 2;
            }
        }
        return $this->reconnect_delay;
    }


    /*
     * open/close the connection to MySQL
     */

    /**
     * open the database link
     * @param string $db_name the name of the database
     * @param string $role the rights that the connection needs, empty for the rights at the start of this process
     * @return bool true if the database has successfully been connected
     */
    function open(string $db_name = SQL_DB_NAME, string $role = ''): bool
    {
        if ($role == '') {
            $role = $this->role_at_start(PHP_SAPI);
        }
        // show the main processing steps from '&debug=9' upward (url_var::DEBUG_LEVEL_MAIN_STEP)
        // to see the request lifecycle without the message flood of the levels above
        log_debug('open database ' . $db_name, url_var::DEBUG_LEVEL_MAIN_STEP);

        $result = false;
        if ($this->db_type == sql_db::POSTGRES) {
            try {
                $conn_str = $this->pg_conn_str($db_name, $this->role_user($role));
                $this->postgres_link = pg_connect($conn_str);
                if ($this->postgres_link !== false) {
                    $this->role = $role;
                    $result = true;
                } else {
                    $this->log_no_connection($db_name, $role);
                }
            } catch (Exception $e) {
                $this->log_no_connection($db_name, $role, ' due to ' . $e->getMessage());
            }
        } elseif ($this->db_type == sql_db::MYSQL) {
            // since php 8.1 a failed connect throws a mysqli_sql_exception instead of returning false
            try {
                $this->mysql = mysqli_connect(SQL_DB_HOST_MYSQL,
                    SQL_DB_USER_MYSQL, SQL_DB_PASSWD_MYSQL, SQL_DB_NAME_MYSQL, SQL_DB_PORT_MYSQL);
                if ($this->mysql !== false) {
                    $result = true;
                } else {
                    log_fatal(self::MSG_NO_CONNECTION, 'sql_db->open',
                        $this->mysql_conn_desc() . ' ' . mysqli_connect_error());
                }
            } catch (Exception $e) {
                log_fatal(self::MSG_NO_CONNECTION, 'sql_db->open',
                    $this->mysql_conn_desc() . ' due to ' . $e->getMessage());
            }
        } else {
            log_fatal('Database type ' . $this->db_type . ' not yet implemented', 'sql_db open');
        }

        return $result;
    }

    /**
     * connect as the user that can only read the cached pages without login
     * @return bool true if connected, false if the pod has no such user or it cannot connect
     */
    function open_as_cache_user(): bool
    {
        $result = false;
        if ($this->db_type == sql_db::POSTGRES and $this->role_user(self::ROLE_CACHE) == SQL_DB_CACHE_USER) {
            $result = $this->open(SQL_DB_NAME, self::ROLE_CACHE);
        }
        return $result;
    }

    /**
     * report a failed connection; the connection details e.g. the db user go only to the file log, never to the visitor
     * @param string $db_name the name of the database
     * @param string $role the rights that the connection needs
     * @param string $reason the text of the exception
     * @return void without a message for the visitor if the cache user fails, because the request uses the next user
     */
    private function log_no_connection(string $db_name, string $role, string $reason = ''): void
    {
        $desc = $this->pg_conn_desc($db_name, $this->role_user($role)) . $reason;
        if ($role == self::ROLE_CACHE) {
            log_text_note_per_window(self::MSG_NO_CONNECTION . ' as ' . $desc, time());
        } else {
            log_fatal(self::MSG_NO_CONNECTION, 'sql_db->open', $desc);
        }
    }

    /**
     * open the database link using general database admin user
     * @return bool true if the database has successfully been connected
     */
    function open_via_db_admin(): bool
    {
        log_debug();

        $result = false;
        if ($this->db_type == sql_db::POSTGRES) {
            try {
                $this->postgres_link = pg_connect($this->pg_conn_str_admin());
                if ($this->postgres_link !== false) {
                    $result = true;
                } else {
                    log_fatal(self::MSG_NO_CONNECTION, 'sql_db->open', $this->pg_conn_desc_admin());
                }
            } catch (Exception $e) {
                log_fatal(self::MSG_NO_CONNECTION, 'sql_db open',
                    $this->pg_conn_desc_admin() . ' due to ' . $e->getMessage());
            }
        } elseif ($this->db_type == sql_db::MYSQL) {
            // since php 8.1 a failed connect throws a mysqli_sql_exception instead of returning false
            try {
                $this->mysql = mysqli_connect(SQL_DB_HOST_MYSQL,
                    SQL_DB_ADMIN_USER_MYSQL, SQL_DB_ADMIN_PASSWD_MYSQL, SQL_DB_ADMIN_DB_MYSQL, SQL_DB_PORT_MYSQL);
                if ($this->mysql !== false) {
                    $result = true;
                } else {
                    log_fatal(self::MSG_NO_CONNECTION, 'sql_db->open',
                        $this->mysql_conn_desc_admin() . ' ' . mysqli_connect_error());
                }
            } catch (Exception $e) {
                log_fatal(self::MSG_NO_CONNECTION, 'sql_db->open',
                    $this->mysql_conn_desc_admin() . ' due to ' . $e->getMessage());
            }
        } else {
            log_fatal('Database type ' . $this->db_type . ' not yet implemented', 'sql_db open');
        }

        return $result;
    }

    /**
     * @return bool true if the database connection is open
     */
    function is_open(): bool
    {
        $result = false;
        if ($this->db_type == sql_db::POSTGRES) {
            if ($this->postgres_link !== false) {
                $result = true;
            }
        } elseif ($this->db_type == sql_db::MYSQL) {
            if ($this->mysql !== false) {
                $result = true;
            }
        } else {
            log_fatal('Database type ' . $this->db_type . ' not yet implemented', 'sql_db open');
        }
        return $result;
    }

    /**
     * public, because it decides about the rights, so it is unit tested
     * @param string $sapi the server api of php e.g. PHP_SAPI, which is "cli" for a script or the job runner
     * @return string the rights at the start: a request only reads until its first write
     */
    function role_at_start(string $sapi): string
    {
        return ($sapi == self::SAPI_CLI) ? self::ROLE_ADMIN : self::ROLE_READ;
    }

    /**
     * the database user of a role; public, because it decides about the rights, so it is unit tested
     * @param string $role the rights that the connection needs e.g. ROLE_READ
     * @param string $user the user of this process, which is the setup user during a setup or an upgrade
     * @param string $read_pw the password of the read user
     * @param string $admin_pw the password of the admin user
     * @param string $cache_pw the password of the cache user
     * @return string the user of the role or the user of this process if the role has no password
     */
    function role_user(
        string $role,
        string $user = SQL_DB_USER,
        string $read_pw = SQL_DB_READ_PASSWD,
        string $admin_pw = SQL_DB_POD_ADMIN_PASSWD,
        string $cache_pw = SQL_DB_CACHE_PASSWD
    ): string
    {
        $result = $user;
        // the setup user owns the tables, so its process never uses another user
        if ($user == SQL_DB_APP_USER) {
            if ($role == self::ROLE_CACHE and $cache_pw != '') {
                $result = SQL_DB_CACHE_USER;
            } elseif ($role == self::ROLE_READ and $read_pw != '') {
                $result = SQL_DB_READ_USER;
            } elseif ($role == self::ROLE_ADMIN and $admin_pw != '') {
                $result = SQL_DB_POD_ADMIN_USER;
            }
        }
        return $result;
    }

    /**
     * @param string $user the name of the database user
     * @return string the password of the user
     */
    private function user_passwd(string $user): string
    {
        return match ($user) {
            SQL_DB_CACHE_USER => SQL_DB_CACHE_PASSWD,
            SQL_DB_READ_USER => SQL_DB_READ_PASSWD,
            SQL_DB_POD_ADMIN_USER => SQL_DB_POD_ADMIN_PASSWD,
            default => SQL_DB_PASSWD
        };
    }

    /**
     * @return bool true if the connection can only read the cached pages without login
     */
    function is_cache_user(): bool
    {
        return ($this->db_type == sql_db::POSTGRES and $this->role_user($this->role) == SQL_DB_CACHE_USER);
    }

    /**
     * @return bool true if the connection may not read the critical fields of a user
     */
    function is_read_user(): bool
    {
        return ($this->db_type == sql_db::POSTGRES and $this->role_user($this->role) == SQL_DB_READ_USER);
    }

    /**
     * connect again if the open connection has not the needed rights; the rights are never reduced and "SET ROLE" is
     * not used, because injected sql could switch back; without an own user for the role nothing is changed
     * @param string $role the rights that the next statement needs e.g. ROLE_WRITE
     * @return void after a failed change the statement is refused by the database
     */
    function use_role(string $role): void
    {
        $has_less = (array_search($this->role, self::ROLE_ORDER) < array_search($role, self::ROLE_ORDER));
        $is_other_user = ($this->role_user($role) != $this->role_user($this->role));
        $is_possible = ($this->db_type == sql_db::POSTGRES and $this->postgres_link and !$this->in_block);
        if ($has_less and $is_other_user and $is_possible and !$this->role_failed) {
            $old_link = $this->postgres_link;
            if ($this->open(SQL_DB_NAME, $role)) {
                pg_close($old_link);
                // the statements are prepared per connection
                $this->prepared_sql_names = [];
            } else {
                $this->postgres_link = $old_link;
                $this->role_failed = true;
            }
        }
    }

    /**
     * public, because it decides about the rights, so it is unit tested
     * @param string $sql the statement to be executed
     * @return bool true if the read user can execute the statement
     */
    function is_read_sql(string $sql): bool
    {
        return preg_match(self::READ_PATTERN, $sql) === 1;
    }

    /**
     * use the write user for a statement that is not only reading
     * @param string $sql the statement to be executed
     * @return void
     */
    private function use_role_for(string $sql): void
    {
        if (!$this->is_read_sql($sql)) {
            $this->use_role(self::ROLE_WRITE);
        }
    }

    /**
     * @param string $db_name the name of the database
     * @param string $user the name of the database user
     * @return string the postgres connection string for a technical user of the pod
     */
    private function pg_conn_str(string $db_name, string $user): string
    {
        return
            'host=' . SQL_DB_HOST .
            ' port=' . SQL_DB_PORT .
            ' dbname=' . $db_name .
            ' user=' . $user .
            ' password=' . $this->user_passwd($user) .
            ' sslmode=' . SQL_DB_SSLMODE;
    }

    /**
     * @param string $db_name the name of the database
     * @param string $user the name of the database user
     * @return string the postgres connection description for a technical user of the pod
     *                without the full password for logging
     */
    private function pg_conn_desc(string $db_name, string $user): string
    {
        return
            'user ' . $user .
            ' (' . substr($this->user_passwd($user), 0, 1) . '...)' .
            ' to database ' . $db_name .
            '@' . SQL_DB_HOST . ':' . SQL_DB_PORT;
    }

    /**
     * @return string the postgres admin connection description for the technical zukunft user
     *                without the full password for logging
     */
    private function pg_conn_desc_admin(): string
    {
        return
            'user ' . SQL_DB_ADMIN_USER .
            ' (' . substr(SQL_DB_ADMIN_PASSWD, 0, 1) . '...) ' .
            ' to database ' . SQL_DB_ADMIN_DB .
            '@' . SQL_DB_HOST . ':' . SQL_DB_PORT;
    }

    /**
     * @return string the MySQL connection description for the technical zukunft user
     *                without the full password for logging
     */
    private function mysql_conn_desc(): string
    {
        return
            'user ' . SQL_DB_USER_MYSQL .
            ' (' . substr(SQL_DB_PASSWD_MYSQL, 0, 1) . '...) ' .
            ' to database ' . SQL_DB_NAME_MYSQL .
            '@' . SQL_DB_HOST_MYSQL . ':' . SQL_DB_PORT_MYSQL;
    }

    /**
     * @return string the MySQL connection description for the technical zukunft user
     *                without the full password for logging
     */
    private function mysql_conn_desc_admin(): string
    {
        return
            'user ' . SQL_DB_ADMIN_USER_MYSQL .
            ' (' . substr(SQL_DB_ADMIN_PASSWD_MYSQL, 0, 1) . '...) ' .
            ' to database ' . SQL_DB_ADMIN_DB_MYSQL .
            '@' . SQL_DB_HOST_MYSQL . ':' . SQL_DB_PORT_MYSQL;
    }

    /**
     * @return string the postgres connection string for the postgres admin user
     */
    private function pg_conn_str_admin(): string
    {
        return
            'host=' . SQL_DB_HOST .
            ' port=' . SQL_DB_PORT .
            ' dbname=' . SQL_DB_ADMIN_DB .
            ' user=' . SQL_DB_ADMIN_USER .
            ' password=' . SQL_DB_ADMIN_PASSWD .
            ' sslmode=' . SQL_DB_SSLMODE;
    }

    /**
     * retry to open the database many times to write a log message
     * @param string $msg_text
     * @param string $msg_description
     * @param string $function_name
     * @param string $function_trace
     * @param user|null $usr
     * @return bool
     */
    function open_with_retry(
        string $msg_text,
        string $msg_description = '',
        string $function_name = '',
        string $function_trace = '',
        ?user  $usr = null): bool
    {
        $result = $this->open();
        while (!$result) {
            log_fatal('No database connection to write' . $msg_text,
                $function_name,
                $msg_description,
                $function_trace,
                $usr);
            sleep($this->retry_delay());
            $result = $this->open();
        }
        return $result;
    }

    /**
     * just to have all sql in one library
     */
    function close(): void
    {
        if ($this->db_type == sql_db::POSTGRES) {
            // TODO Prio 2 null check can be removed once the type declaration is set to PgSql\Connection using php 8.1
            if ($this->postgres_link !== false) {
                pg_close($this->postgres_link);
                $this->postgres_link = false;
            }
        } elseif ($this->db_type == sql_db::MYSQL) {
            mysqli_close($this->mysql);
        } else {
            log_err('Database type ' . $this->db_type . ' not yet implemented');
        }

        // the counterpart of the open message at url_var::DEBUG_LEVEL_MAIN_STEP
        log_debug('database closed', url_var::DEBUG_LEVEL_MAIN_STEP);
    }

    /**
     * public, because it decides if a failed open may create the database, so it is unit tested
     * @param string $sapi the server api of php e.g. PHP_SAPI, which is "cli" for an install or a test script
     * @return bool true if the database user and the database may be created after a failed open: only by a script,
     *              never by a web request, because the open of a web request may fail only for a moment
     */
    function setup_on_failed_open(string $sapi): bool
    {
        return $sapi == self::SAPI_CLI;
    }

    /**
     * create the technical database user
     * and the database structure for the zukunft.com pod
     *
     * @return bool true if the pod setup has been successful
     */
    function setup(): bool
    {
        global $sys;

        $result = false;
        $sys->times->switch(system_time_type::DB_WRITE);
        // the database of the db admin has no sys_log
        $sys->sys_log_ready = false;

        // try to connect with the db admin user to recreate the zukunft user
        // that should have been created by the installation script
        if ($this->setup_db_zukunft_user_via_db_admin()) {
            // connect again with the db admin user, because the zukunft user may not create a database
            if ($this->open_via_db_admin()) {
                log_warning('database user has unexpected been recreated');
            } else {
                log_fatal('database user created, but the db admin user cannot connect again', 'sql_db->setup');
            }
        }

        // try to create the database
        // that should have been created by the installation script
        if (!$this->is_open()) {
            log_fatal('cannot create database because the db admin user is not connected', 'sql_db->setup');
        } else {
            $sql = $this->sql_to_create_database();
            try {
                $sql_result = $this->exe($sql);
                if (!$sql_result) {
                    // show the error message direct to the setup user because database does not yet exist
                    log_fatal('creation of the database failed due to ' . pg_last_error(),
                        'sql_db->setup');
                }
            } catch (Exception $e) {
                // show the error message direct to the setup user because database does not yet exist
                log_fatal('creation of the database failed due to ' . $e->getMessage(),
                    'sql_db->setup');
            }
            $this->close();
        }
        $sys->sys_log_ready = true;

        // reopen the database connection with the zukunft user and the zukunft database
        // and try to create the database structure as the virtual system user, because this is a system call
        if (!$this->open()) {
            log_fatal('reopening of the database connection with the zukunft user failed', 'sql_db->setup');
        } else {
            $sys_msg = new user_message(user::system()); // the setup runs as the system user, before any request
            $result = $this->setup_db($sys_msg);
            if (!$sys_msg->is_ok()) {
                log_err('db setup: ' . $sys_msg->text());
            }
        }
        $sys->times->switch();

        return $result;
    }

    function setup_db_zukunft_user_via_db_admin(): bool
    {
        // ask the user for the database server admin user and pw as a fallback
        $result = false;
        // connect with general db admin user
        if ($this->open_via_db_admin()) {

            // create zukunft user
            $sql = $this->sql_to_create_database_role();
            try {
                $sql_result = $this->exe($sql);
                if (!$sql_result) {
                    // show the error message direct to the setup user because database does not yet exist
                    echo 'ERROR: creation of the technical pod user failed ';
                    echo 'due to ' . pg_last_error();
                } else {
                    $result = true;
                }
            } catch (Exception $e) {
                // show the error message direct to the setup user because database does not yet exist
                echo 'FATAL ERROR: creation of the technical pod user failed ';
                echo 'due to ' . $e->getMessage();
            }
            $this->close();
        }
        return $result;
    }

    /**
     * create the database tables and fill it with the essential data, but only in a database without config table
     *
     * @param user_message $msg to collect the messages that should be shown to the user
     *                          with the user who has requested the setup,
     *                          which is the virtual system user (user::system) for a system call
     * @return bool true if the database tables have been created successfully
     */
    function setup_db(user_message $msg): bool
    {
        // the setup starts with a reset that drops all tables, so a database with a config table, which may hold user
        // data, is never set up again e.g. after a connection that has failed only for a moment;
        // outside dev any table is enough, so that the admin has to remove the tables of a broken setup by hand
        $result = false;
        $lib = new library();
        // first the lock, because e.g. a page call or the job timer during an install also finds the empty database and
        // its setup would drop the tables that the install has just created
        if (!$this->setup_lock($msg)) {
            $msg->add(msg_id::DB_SETUP_RUNNING, []);
        } else {
            if ($this->has_table($lib->class_to_name(config::class), $msg, 'check the config table before the setup')
                or (getenv(ENVIRONMENT) != ENV_DEV and $this->has_any_table($msg))) {
                // the caller logs the message e.g. setup() with log_err
                $msg->add(msg_id::DB_SETUP_REFUSED, []);
            } else {
                $result = $this->setup_db_empty($msg);
                $this->grant_app_user($msg);
            }
            $this->setup_unlock($msg);
        }
        return $result;
    }

    /**
     * reserve the setup of the database for this connection without waiting; the database removes the lock also
     * if the connection ends e.g. by a fatal error during the setup
     *
     * @param user_message $msg to report a failed read
     * @return bool true if this connection may set up the database, false e.g. if another process sets it up
     */
    function setup_lock(user_message $msg): bool
    {
        if ($this->db_type == sql_db::MYSQL) {
            $fnc = "GET_LOCK('" . self::SETUP_LOCK_NAME . "', 0)";
        } else {
            $fnc = 'pg_try_advisory_lock(' . self::SETUP_LOCK_ID . ')';
        }
        $row = $this->get1_internal(
            sql::SELECT . ' ' . $fnc . ' ' . sql::AS . ' ' . self::SETUP_LOCK_FLD . ';', $msg, 'lock the database setup');
        // postgres returns "t" and mysql 1
        return in_array((string)($row[self::SETUP_LOCK_FLD] ?? ''), ['t', '1'], true);
    }

    /**
     * allow another connection to set up the database, which then finds the config table and refuses the setup
     *
     * @param user_message $msg to report a failed read
     * @return void
     */
    function setup_unlock(user_message $msg): void
    {
        if ($this->db_type == sql_db::MYSQL) {
            $fnc = "RELEASE_LOCK('" . self::SETUP_LOCK_NAME . "')";
        } else {
            $fnc = 'pg_advisory_unlock(' . self::SETUP_LOCK_ID . ')';
        }
        $this->get1_internal(
            sql::SELECT . ' ' . $fnc . ' ' . sql::AS . ' ' . self::SETUP_LOCK_FLD . ';', $msg, 'unlock the database setup');
    }

    /**
     * create the database tables of a database without config table and fill it with the essential data
     *
     * @param user_message $msg to collect the messages that should be shown to the user
     * @return bool true if the database tables have been created successfully
     */
    private function setup_db_empty(user_message $msg): bool
    {
        global $sys;
        global $db_con;
        global $cac;
        $log_txt = $sys->log_txt;
        // the log entries of the setup go to the text error log until the sys_log has its code links and users
        $sys->sys_log_ready = false;
        // the new database has no log entry yet, so each text is written again (see log_msg_repeated)
        $sys->log_msg_lst = [];

        // remove all tables, views and sql functions remaining from an outdated or incomplete setup
        // to avoid conflicts with the index and constraint creation of the setup script
        // dropping the remaining tables never causes a loss of user data
        // because outside dev this function is only called if the database has no table (see setup_db)
        // and in dev only if the config table is missing, without which the database is unusable anyway
        $dropped_objects = $this->reset_db_core($msg);
        if ($dropped_objects > 0) {
            $log_txt->echo_text_log('Removed ' . $dropped_objects
                . ' tables, views and functions of an outdated or incomplete database setup');
        }

        // create the tables, db indexes and foreign keys
        $sql = $this->sql_to_create_database_structure();
        try {
            // because no log yet exists here echo instead of log_echo() is used
            $log_txt->echo_text_log('Run db setup sql script');
            $sys->times->switch(system_time_type::DB_SETUP);
            $sql_msg = $this->exe_script($sql, $msg);
            $sys->times->switch();
            if (!$sql_msg->is_ok()) {
                // retry once but try to delete upfront all remaining tables and objects
                $log_txt->echo_text_log('Run db setup sql script failed due to ' . $sql_msg->all_message_text());
                $log_txt->echo_text_log('Retry ...');
                $this->reset_db_core($msg);
                $sys->times->switch(system_time_type::DB_SETUP);
                $sql_msg = $this->exe_script($sql, $msg);
                $sys->times->switch();
            }
            if (!$sql_msg->is_ok()) {
                $msg->merge($sql_msg);
            }
        } catch (Exception $e) {
            $msg_txt = ' creation of the database failed due to ' . $e->getMessage();
            log_fatal($msg_txt, 'setup_db');
            $msg->add_message_text($msg_txt);
        }

        // fill the tables with the essential data
        if ($msg->is_ok()) {
            // the new sys_log table holds no entry, so the inserts counted for the dropped one must not suppress the
            // entries of the setup steps e.g. "system data setup"
            if (!sys_log_throttle_reset()) {
                $log_txt->echo_text_log('The sys_log throttle state ' . files::SYS_LOG_THROTTLE
                    . ' cannot be emptied, so the entries of the db setup steps may be suppressed');
            }
            // if tbe database needs to be created it is a system task independent of the calling user
            $sys_msg = new user_message(user::system());

            // because no user yet exists here echo instead of log_echo() is used
            $log_txt->echo_text_log('Create system users');
            $this->reset_config();
            $this->use_yaml_config($sys_msg);
            $this->import_system_users($sys_msg);

            // use the requesting user of the message for the database updates: the entry point
            // resp. the calling system function has set it (the virtual system user for a system
            // call, see the function docblock), so a missing user here is an internal
            // inconsistency and never overwritten mid-request (docs/llm/state-and-messages.md)
            $usr = $sys_msg->usr;
            if ($usr == null) {
                log_err('requesting user missing on the message for the database setup',
                    'sql_db->setup_db');
                $usr = user::system();
            }
            $this->usr_req = $usr;

            // recreate the code link database rows
            $log_txt->echo_text_log('Create the code links');
            $this->db_fill_code_links($sys_msg);
            $cac = new data_object($usr);
            // the types with their own message, because a type row is mapped only with an ok message, so an error of
            // a code link row above would leave every type list empty (see docs/llm/dependent-errors.md)
            $typ_msg = new user_message($usr);
            $typ_ok = $sys->load_type_lists($db_con, $typ_msg);
            if (!$typ_ok) {
                log_err_msg('the type lists ' . implode(', ', $sys->typ_lst->empty_lists())
                    . ' are empty after the code links of the database setup', $typ_msg);
            }
            $sys_msg->merge($typ_msg);

            // update the sql sequences
            $this->check_sequences();
            // after the reload of the functions, whose id an entry takes, and the sequence of a new function
            $sys->sys_log_ready = true;

            // with incomplete type lists each import would repeat the error above for every row e.g. of a phrase type
            if ($typ_ok) {
                $this->setup_db_data($usr, $sys_msg, $msg);
            } else {
                $sys_msg->add(msg_id::IMPORT_STEP_SKIPPED, [msg_id::VAR_NAME => job_types::BASE_IMPORT], true);
                $msg->merge($sys_msg);
            }

            // remove the test dataset for a clean database
            // TODO Prio 2 use the user message object instead of a string
            /*
            $cleanup_result = $t->cleanup();
            if (!$cleanup_result) {
                log_err('Cleanup not successful, because ...');
            } else {
                if (!$t->cleanup_check()) {
                    log_err('Cleanup check not successful.');
                }
            }
            */

            // reload the session user parameters
            $usr = new user;
            $usr->get($msg);

            // the consistency check timestamp is always set by the system user
            $cfg = new config();
            $sys_msg = new user_message(user::system()); // the system user sets the timestamp, merged below
            $cfg->set(config::LAST_CONSISTENCY_CHECK, gmdate(DATE_ATOM), $this, $sys_msg);
            $msg->merge($sys_msg);
        }
        return $msg->is_ok();
    }

    /**
     * import the data of a new database within the base import job: the system data, the config, the use cases,
     * the XBRL fileset, the admin users of the env file and the math start view; each step names its types
     * e.g. the phrase type of a word, so it is called only with complete type lists (see setup_db_empty)
     *
     * @param user $usr the system user who owns the imported data
     * @param user_message $sys_msg the setup message with the system user to collect the problems of all steps
     * @param user_message $msg the message of the caller, which gets the setup message and saves the math start view
     * @return void
     */
    private function setup_db_data(user $usr, user_message $sys_msg, user_message $msg): void
    {
        // reload the base configuration
        // TODO Prio 3 review
        $job = new job($usr);
        $job->set_type(job_types::BASE_IMPORT, $usr);
        $job->priority = job_statuum::PRIO_HIGHEST;
        $job->set_working($usr);
        $job->save($sys_msg);

        $import = new import_file();
        $this->import_verbs($usr, $sys_msg);
        $import->import_system_data($usr, $sys_msg);
        $this->create_internal_words($usr, $sys_msg);
        $import->import_config_yaml($usr, $sys_msg);
        // load the view unit-test sample data once the system config it references is in place
        $import->import_sample_view_data($usr, $sys_msg);
        $import->import_pod_config($usr, $sys_msg);
        // the use cases come last, because they build on the phrases of the start page
        $import->import_use_case_data($usr, $sys_msg);
        // followed only by the system data added after the test ids have been pinned
        $import->import_system_data_appended($usr, $sys_msg);
        // and the use cases that build on the appended system data e.g. the calculator keywords
        $import->import_use_case_data($usr, $sys_msg, false, files::USE_CASE_FILES_APPENDED);
        // the XBRL fileset of a company as the last big import, because it adds about 700 words and
        // 2900 triples, which would shift every later id
        $import->import_xbrl_data($usr, $sys_msg);
        // followed only by the use cases added after it, whose phrases get the next free ids, so that no id of
        // the XBRL fileset moves e.g. the format of the bank csv
        $import->import_use_case_data($usr, $sys_msg, false, files::USE_CASE_FILES_AFTER_XBRL);
        // with its own message, because after a message of an import the job would not be saved
        $job_msg = new user_message($usr);
        $job->set_done($usr);
        $job->save($job_msg);
        $sys_msg->merge($job_msg);
        // a types api call during the imports may have cached the system phrases without the
        // symbol triples imported after it e.g. "g/kWh is symbol for gram per kWh"
        new db_cache(user::system())->del_types($sys_msg);

        // add the admin users if defined in the env file
        $this->add_admin_users_from_env($sys_msg, $usr);

        $this->db_check_missing_owner($sys_msg);

        $msg->merge($sys_msg);

        $msk_lnk = new term_view($usr);
        $msk_lnk->set_math_start();
        $msk_lnk->save($msg);
    }

    /**
     * replace the config of a dropped database by the settings of config.yaml, because the system data is
     * imported before the config, so a new key of config.yaml would be missing
     *
     * @param user_message $msg with the system user and to report that config.yaml cannot be read
     * @return void
     */
    private function use_yaml_config(user_message $msg): void
    {
        global $cfg;
        $cfg = new config_numbers($msg->usr);
        $cfg->load_yaml($msg);
    }

    /**
     * check and fix the sql sequences
     * @return user_message
     */
    public function check_sequences(): user_message
    {
        $sql_seq = new sql_sync_sequences();
        return $sql_seq->sync($this);
    }

    /**
     * force to drop any remaining tables of the database
     * used to clean up before a setup and for testing to reset the db after a broken db update script
     * without a check of its own, because the setup also calls it to retry; so it is called only by setup_db_empty
     *
     * @param user_message $msg to collect the messages that should be shown to the user immediately
     * @return int the number of dropped views, tables and sql functions
     */
    function reset_db_core(user_message $msg): int
    {
        $dropped_objects = 0;

        // drop the views first because they can only be dropped with a drop view statement
        $sql = sql::SELECT
            . " table_name FROM information_schema.views WHERE table_schema = 'public';";
        $view_lst = $this->fetch_all($sql, $msg);
        if ($view_lst !== false) {
            foreach ($view_lst as $view) {
                $view_name = $view[0];
                $this->drop_view($view_name);
                $dropped_objects++;
            }
        }

        // run reset the main database tables
        $sql = sql::SELECT
            . " table_name FROM information_schema.tables"
            . " WHERE table_schema = 'public' AND table_type = 'BASE TABLE';";
        $tbl_lst = $this->fetch_all($sql, $msg);
        if ($tbl_lst !== false) {
            $tbl_names = array_map(fn(array $tbl) => $tbl[0], $tbl_lst);
            $this->drop_table_list($tbl_names, $msg);
            $dropped_objects += count($tbl_names);
        }

        // the functions last, after the tables that might use them, so that the setup creates them again like
        // on a new pod and the ids follow the order of the import files (docs/llm/dev-log/2026-12-12_insert_order.md)
        $dropped_objects += $this->drop_functions($msg);

        // load the core db rows to have at least the profile id of the system user
        // TODO Prio 2 check if this is called at the correct step
        //$this->db_fill_code_links();
        //$this->db_check_missing_owner();

        return $dropped_objects;
    }

    /**
     * truncate all tables (use only for system testing), but only if the database may be reset
     * @param user $sys_usr the system user for whom the truncate sql of the groups is created
     * @param user_message $msg to tell the user why the truncate has been refused
     */
    function run_db_truncate(user $sys_usr, user_message $msg): void
    {
        if (new db_check()->check_reset($this, $msg)) {
            $this->truncate_all($sys_usr);
        }
    }

    /**
     * truncate all tables without a check, so called only by run_db_truncate
     * @param user $sys_usr the system user for whom the truncate sql of the groups is created
     */
    private function truncate_all(user $sys_usr): void
    {
        global $sys;

        $lib = new library();
        $sys->times->switch(system_time_type::DB_WRITE);

        // the tables in order to avoid the usage of CASCADE
        $table_names = sql_db::DB_TABLE_CLASSES_DESC_DEPENDING;

        $sys->log_txt->echo_log('truncate ');

        // truncate tables that have already a build in truncate statement creation
        $sql = '';
        $sc = new sql_creator();
        $grp = new group($sys_usr);
        $sql .= $grp->sql_truncate($sc);

        global $db_con;

        try {
            $db_con->exe($sql);
        } catch (Exception $e) {
            log_err('Cannot truncate based on sql ' . $sql . '" because: ' . $e->getMessage());
        }

        // truncate the other tables
        foreach ($table_names as $entry) {
            $usr_tbl = false;
            if (is_array($entry)) {
                $class = $entry[0];
                $usr_tbl = $entry[1];
            } else {
                $class = $entry;
            }
            if ($usr_tbl) {
                $table_name = sql_db::TBL_USER_PREFIX . $lib->class_to_name($class);
            } else {
                $table_name = $lib->class_to_name($class);
            }
            $db_con->truncate_table($table_name);
        }

        // reset the preloaded data
        $this->truncate_cache();
        $sys->times->switch();
    }

    function truncate_cache(): void
    {

        // log cache
        global $sys;
        $sys->typ_lst = new type_lists();

        // TODO Prio 2 use user profile cache
        global $sys;
        global $sys;

        // TODO Prio 2 activate or remove
        //$system_users =[];
        //$sys->typ_lst->usr_pro =[];
    }

    /**
     * @return bool true if the database connection is open
     */
    function connected(): bool
    {
        $result = false;
        if ($this->db_type == sql_db::POSTGRES) {
            if ($this->postgres_link != null) {
                $result = true;
            }
        } elseif ($this->db_type == sql_db::MYSQL) {
            if (isset($this->mysql)) {
                $result = true;
            }
        } else {
            log_fatal('Database type ' . $this->db_type . ' not yet implemented', 'sql_db->connected');
        }
        return $result;
    }

    /**
     * @return bool true if all user sandbox objects have an owner
     */
    function db_check_missing_owner(user_message $msg): bool
    {
        $result = true;

        foreach (sandbox::DB_TYPES as $class) {
            $this->set_class($class);
            $db_lst = $this->missing_owner($msg);
            if ($db_lst != null) {
                $result = $this->set_default_owner($msg);
                if ($result) {
                    $this->repaired_rows += count($db_lst);
                }
            }
        }

        return $result;
    }


    /**
     * fill the database with all rows that have a code id and code linked
     */
    function db_fill_code_links(user_message $msg): void
    {
        global $sys;

        // first of all set the database version if not yet done
        // the code links and the database version are always changed by the system user
        $cfg = new config();
        $cfg->check_cfg(config::VERSION_DB, def::PRG_VERSION, $this, $msg);

        // make sure the change action, table and field types are loaded, because this
        // consistency check can run before the type cache preload (see test_app::open_db)
        // and the logged csv updates below need the change action id for the change log
        // (an id lookup on an empty list returns -1 which the database rejects)
        $sys->typ_lst->load_log_if_empty($this, $msg);

        // the change log code links first and without log like in db_log_code_links,
        // because e.g. a new change field would need a change table of the change fields for its own log
        foreach (def::LOG_CODE_LINK_FILES as $csv_file_name) {
            $this->load_db_code_link_file($csv_file_name, $msg);
        }
        // reloaded, because the logged code links below need e.g. the id of a change field that has just been added
        $sys->typ_lst->load_log($this, $msg);

        // get the list of CSV and loop
        foreach (def::BASE_CODE_LINK_FILES as $csv_file_name) {
            if (!in_array($csv_file_name, def::LOG_CODE_LINK_FILES)) {
                $this->load_db_code_link_file($csv_file_name, $msg, [sql_type::LOG]);
            }
        }

        // the cached types api message is the state before the csv load
        new db_cache(user::system())->del_types($msg);

        // set the seq number if needed
        // TODO Prio 2 check why this is needed and combine with the other sequence reset
        $this->seq_reset(change_table::class, $msg);
        $this->seq_reset(change_field::class, $msg);
        $this->seq_reset(change_action::class, $msg);
    }

    /**
     * fill the database with the rows needed for change logging
     */
    function db_log_code_links(user_message $msg): void
    {
        // first of all set the database version if not yet done
        // the code links and the database version are always changed by the system user
        $cfg = new config();
        $cfg->check_cfg(config::VERSION_DB, def::PRG_VERSION, $this, $msg);

        // load the CSV resource files with the code links
        foreach (def::LOG_CODE_LINK_FILES as $csv_file_name) {
            $this->load_db_code_link_file($csv_file_name, $msg);
        }

        // set the seq number if needed
        // TODO Prio 2 check why this is needed and combine with the other sequence reset
        $this->seq_reset(change_table::class, $msg);
        $this->seq_reset(change_field::class, $msg);
        $this->seq_reset(change_action::class, $msg);
    }

    function load_db_code_link_file(
        string       $class,
        user_message $msg,
        array        $sc_par_lst_in = []
    ): bool
    {
        $result = false;
        $lib = new library();
        $typ_lst = new type_list();
        $table_name = $lib->class_to_table($class);
        $typ_obj = $typ_lst->class_to_type_object($class);
        if ($typ_obj::class == type_object::class) {
            log_err('probably mapping for ' . $class . ' is missing in function class_to_type_object');
        }
        $sc_par_lst = new sql_type_list($sc_par_lst_in);

        // load the csv
        $csv_path = files::CODE_LINK_PATH . $table_name . files::CODE_LINK_TYPE;

        $row = 1;
        log_debug('load "' . $table_name . '"');
        if (($handle = fopen($csv_path, "r")) !== FALSE) {
            $continue = true;
            $id_col_name = '';
            $col_names = array();
            while (($line = fgets($handle)) !== FALSE) {
                // a line without any char does not contain a row
                if (trim($line) == '') {
                    continue;
                }
                $data = $lib->csv_line_to_array($line);
                if ($continue) {
                    if ($row == 1) {
                        // check if the csv column names match the table names
                        if (!$this->check_column_names(
                            $table_name, $lib->array_trim($data), $msg)) {
                            $continue = false;
                            log_err('csv code link column names are not correct for ' . $table_name);
                        } else {
                            $col_names = $lib->array_trim($data);
                        }
                        // check if the first column name is the id col
                        $id_col_name = $data[0];
                        if (!str_ends_with($id_col_name, sql_db::FLD_ID)) {
                            $continue = false;
                        }
                    } else {
                        // init row update
                        $update_col_names = array();
                        $update_col_values = array();
                        // get the row id which is expected to be always in the first column
                        $id = $data[0];
                        // check if the row id exists
                        $qp = $this->db_fill_code_link_sql($table_name, $id_col_name, $id);
                        $db_row = $this->get1($qp, $msg);
                        // check if the db row needs to be added
                        if ($db_row == null) {
                            // add the row
                            $add_row = [];
                            for ($i = 0; $i < count($data); $i++) {
                                $update_col_names[] = $col_names[$i];
                                $update_col_values[] = trim($data[$i]);
                                $add_row[$col_names[$i]] = trim($data[$i]);
                            }
                            if ($typ_obj->row_mapper_typ_obj($add_row, $msg, $class)) {
                                if ($typ_obj->db_add($msg, $this, $sc_par_lst)) {
                                    $this->repaired_rows++;
                                }
                            } else {
                                log_err('csv code link row ' . $row . ' of ' . $table_name
                                    . ' does not match the id field of ' . $class);
                            }
                        } else {
                            // build a db_row array from the csv line to use the row_mapper, with the id like every db row
                            $upd_row = [$col_names[0] => $id];
                            for ($i = 1; $i < count($data); $i++) {
                                $upd_row[$col_names[$i]] = trim($data[$i]);
                                // check, which values need to be updates
                                $col_name = $col_names[$i];
                                if (array_key_exists($col_name, $db_row)) {
                                    $db_value = $db_row[$col_name];
                                    if ($db_value != trim($data[$i]) and trim($data[$i]) != 'NULL') {
                                        $update_col_names[] = $col_name;
                                        $update_col_values[] = trim($data[$i]);
                                    }
                                } else {
                                    log_err('Column check did not work for ' . $col_name);
                                }
                            }
                            // update the values is needed
                            if (count($update_col_names) > 0) {
                                $upd_mapped = $typ_obj->row_mapper_typ_obj($upd_row, $msg, $class);
                                $db_obj = $typ_obj->clone_reset();
                                $db_mapped = $db_obj->row_mapper_typ_obj($db_row, $msg, $class);
                                if (!$upd_mapped) {
                                    log_err('csv code link row ' . $row . ' of ' . $table_name
                                        . ' cannot be mapped to update ' . $class);
                                } elseif (!$db_mapped) {
                                    log_err('the database row of csv code link row ' . $row . ' of ' . $table_name
                                        . ' cannot be mapped to ' . $class);
                                } elseif ($typ_obj->db_update_row($db_obj, $msg, $this, $sc_par_lst)) {
                                    $this->repaired_rows++;
                                }
                            }
                        }
                    }
                }
                $row++;
            }
            if ($continue) {
                $result = true;
            }
            fclose($handle);
        }
        return $result;
    }

    function db_fill_code_link_sql(string $table_name, string $id_col_name, int $id): sql_par
    {
        $qp = new sql_par($this::class);
        $qp->name .= 'fill_' . $id_col_name;
        $qp->sql = sql::PREPARE . ' ' . $qp->name . " (int) AS select * from " . $table_name . " where " . $id_col_name . " = $1;";
        $qp->par = array($id);
        return $qp;
    }

    /*
     * sql creator functions
     */

    /*
     * basic interface function for the private class parameter
     */

    /**
     * define the table that should be used for the next select, insert, update or delete statement
     * resets all previous db query settings such as fields, user_fields, so this should be the first statement when defining a database query
     * TODO Prio 2 check that this is always called directly before the query is created, so that
     * TODO Prio 2 should be deprecated and the sql creator should be used instead
     *
     * @param string $class is a string that is used to select the table name, the id field and the name field
     * @param bool $usr_table if it is true the user table instead of the standard table is used
     * @return bool true if setting the type was successful
     */
    function set_class(string $class, bool $usr_table = false, string $ext = ''): bool
    {
        // the requesting user is a connection-level fact set once by the entry point
        $usr = $this->usr_req;

        $lib = new library();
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
        $this->set_table($usr_table, $ext);
        $this->set_id_field();
        $this->set_name_field();
        return true;
    }

    function get_class(): string
    {
        return $this->class;
    }

    /**
     * set the user id of the user who has requested the database access
     * by default the user also should see his/her/its data
     */
    function set_usr(int $usr_id): void
    {
        $this->usr_id = $usr_id;
        $this->usr_view_id = $usr_id;
    }

    /**
     * add a parameter for a prepared query
     * @param sql_par_type $par_type the SQL parameter type used e.g. for Postgres as int or text
     * @param string $value the int, float value or text value that is used for the concrete execution of the query
     * @param bool $named true if the parameter name is already used
     * @param bool $use_link true if the parameter should be applied on the linked table
     */
    function add_par(
        sql_par_type $par_type,
        string       $value,
        bool         $named = false,
        bool         $use_link = false): void
    {
        $this->par_types[] = $par_type;
        $this->par_values[] = $value;
        $this->par_named[] = $named;
        $this->par_use_link[] = $use_link;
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
            $pos = count($this->par_types);
        }

        // remember that the parameter name has already been used
        $this->par_named[$pos - 1] = true;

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
     * get the SQL parameter value of a parameter position
     *
     * @param int $pos to get the placeholder of another position than the last
     * @return string the SQL var const
     */
    function par_value(int $pos = 0): string
    {
        // if the position is not given use the last parameter added
        if ($pos == 0) {
            $pos = count($this->par_types);
        }

        return $this->par_values[$pos - 1];
    }

    function set_name(string $query_name): void
    {
        // the query name cannot be longer than 62 chars
        $this->query_name = substr($query_name, 0, 62);
    }

    /**
     * define the fields that should be returned in a select query
     */
    function set_fields($field_lst): void
    {
        $this->field_lst = $field_lst;
    }

    /**
     * define the fields that are used to link two objects
     * the id_link_field is the type e.g. the verb for a word link
     */
    function set_link_fields($id_from_field, $id_to_field, $id_link_field = ''): void
    {
        $this->id_from_field = $id_from_field;
        $this->id_to_field = $id_to_field;
        $this->id_link_field = $id_link_field;
    }

    /**
     * add a list of fields to the result that are taken from another table
     * must be set AFTER the set_usr_fields, set_usr_num_fields, set_usr_bool_fields, set_usr_bool_fields or set_usr_only_fields for correct handling of $this->usr_join_query
     * @param array $join_field_lst are the field names that should be included in the result
     * @param string $join_type is the table from where the fields should be taken; use the type name, not the table name
     * @param string $join_field is the index field that should be used for the join that must exist in both tables, default is the id of the joined table
     *                           if empty the field will be guessed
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
            $this->join_usr_query = true;
        } elseif ($this->join2_type == ''
            or (($this->join2_field == $join_field or $join_field == '')
                and ($this->join2_to_field == $join_to_field or $join_to_field == ''))) {
            $this->join2_type = $join_type;
            $this->join2_usr_field_lst = $join_field_lst;
            $this->join2_field = $join_field;
            $this->join2_to_field = $join_to_field;
            $this->join2_force_rename = $force_rename;
            $this->join2_usr_query = true;
        } elseif ($this->join3_type == ''
            or (($this->join3_field == $join_field or $join_field == '')
                and ($this->join3_to_field == $join_to_field or $join_to_field == ''))) {
            $this->join3_type = $join_type;
            $this->join3_usr_field_lst = $join_field_lst;
            $this->join3_field = $join_field;
            $this->join3_to_field = $join_to_field;
            $this->join3_force_rename = $force_rename;
            $this->join3_usr_query = true;
        } elseif ($this->join4_type == ''
            or (($this->join4_field == $join_field or $join_field == '')
                and ($this->join4_to_field == $join_to_field or $join_to_field == ''))) {
            $this->join4_type = $join_type;
            $this->join4_usr_field_lst = $join_field_lst;
            $this->join4_field = $join_field;
            $this->join4_to_field = $join_to_field;
            $this->join4_force_rename = $force_rename;
            $this->join4_usr_query = true;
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
            $this->join_usr_query = true;
        } elseif ($this->join2_type == ''
            or (($this->join2_field == $join_field and $join_field != '')
                and ($this->join2_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join2_type = $join_type;
            $this->join2_usr_num_field_lst = $join_field_lst;
            $this->join2_field = $join_field;
            $this->join2_to_field = $join_to_field;
            $this->join2_force_rename = $force_rename;
            $this->join2_usr_query = true;
        } elseif ($this->join3_type == ''
            or (($this->join3_field == $join_field and $join_field != '')
                and ($this->join3_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join3_type = $join_type;
            $this->join3_usr_num_field_lst = $join_field_lst;
            $this->join3_field = $join_field;
            $this->join3_to_field = $join_to_field;
            $this->join3_force_rename = $force_rename;
            $this->join3_usr_query = true;
        } elseif ($this->join4_type == ''
            or (($this->join4_field == $join_field and $join_field != '')
                and ($this->join4_to_field == $join_to_field and $join_to_field != ''))) {
            $this->join4_type = $join_type;
            $this->join4_usr_num_field_lst = $join_field_lst;
            $this->join4_field = $join_field;
            $this->join4_to_field = $join_to_field;
            $this->join4_force_rename = $force_rename;
            $this->join4_usr_query = true;
        } else {
            log_err('Max four table joins expected in version ' . def::PRG_VERSION);
        }
    }

    /**
     * count the user rows of one object e.g. to get the most used view of a word
     * @param array $join_field_lst the fields of the user table that should be counted
     * @param string $join_type the class of the user table
     * @param int $id the id of the object whose user rows are counted
     */
    function set_join_usr_count_fields(array  $join_field_lst,
                                       string $join_type,
                                       int    $id): void
    {
        // the class before it is converted to the type name, which does no longer name the class
        $has_lan = $this->sql_creator()->has_language_key($join_type);
        $join_type = $this->class_to_name($join_type);
        if ($this->join_type == '') {
            $this->join_type = $join_type;
            $this->join_usr_count_field_lst = $join_field_lst;
            $this->join_usr_count_lan = $has_lan;
            $this->join_usr_count_id = $id;
            $this->join_usr_query = true;
        } else {
            log_err('Max one table count joins expected in version ' . def::PRG_VERSION);
        }
    }

    function class_to_name(string $class): string
    {
        $lib = new library();
        return $lib->class_to_name($class);
    }

    /**
     * define that the SQL statement should return the standard value and the user-specific changes of all users
     */
    function set_all(): void
    {
        $this->all_query = true;
    }

    /**
     * set the SQL statement for the user sandbox fields that should be returned in a select query which can be user-specific
     */
    function set_usr_fields($usr_field_lst): void
    {
        $this->usr_query = true;
        $this->join_usr_query = true;
        $this->usr_field_lst = $usr_field_lst;
        $this->set_user_join();
    }

    function set_usr_num_fields($usr_field_lst): void
    {
        $this->usr_query = true;
        $this->join_usr_query = true;
        $this->usr_num_field_lst = $usr_field_lst;
        $this->set_user_join();
    }

    function set_usr_count_fields($usr_field_lst): void
    {
        $this->usr_query = true;
        $this->join_usr_query = true;
        $this->usr_num_field_lst = $usr_field_lst;
        $this->set_user_join();
    }

    function set_usr_bool_fields($usr_field_lst): void
    {
        $this->usr_query = true;
        $this->join_usr_query = true;
        $this->usr_bool_field_lst = $usr_field_lst;
        $this->set_user_join();
    }

    function set_usr_only_fields($field_lst): void
    {
        $this->usr_query = true;
        $this->join_usr_query = true;
        $this->usr_only_field_lst = $field_lst;
        $this->set_user_join();
    }

    private function set_field_sep(): void
    {
        if ($this->fields != '') {
            $this->fields .= ', ';
        }
    }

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
     */
    private function set_field_usr_text(
        string $field, string $stb_tbl = sql_db::STD_TBL, string $usr_tbl = sql_db::USR_TBL, string $as = ''): void
    {
        $this->fields .= $this->sql_usr_field($field, sql_db::FLD_FORMAT_TEXT, $stb_tbl, $usr_tbl, $as);
    }

    /**
     * internal interface function for sql_usr_field using the class db type settings and number fields
     * @param string $field the field name of the user-specific field
     * @param string $stb_tbl the table prefix for the table with the default values for all users
     * @param string $usr_tbl the table prefix for the table with the user-specific values
     * @param string $as to overwrite the field name than contains the user-specific value or the default value
     */
    private function set_field_usr_num(
        string $field, string $stb_tbl = sql_db::STD_TBL, string $usr_tbl = sql_db::USR_TBL, string $as = ''): void
    {
        $this->fields .= $this->sql_usr_field($field, sql_db::FLD_FORMAT_VAL, $stb_tbl, $usr_tbl, $as);
    }

    /**
     * internal interface function for sql_usr_field using the class db type settings and number fields
     * @param string $field the field name of the user-specific field
     * @param string $stb_tbl the table prefix for the table with the default values for all users
     * @param string $as to overwrite the field name than contains the user-specific value or the default value
     */
    private function set_field_usr_count(
        string $field, string $stb_tbl = sql_db::LNK_TBL, string $as = ''): void
    {
        $this->from = ' FROM ( SELECT ' . $this->fields . ', count(' . $stb_tbl . '.' . $field . ') AS ' . $as;
    }

    /**
     * internal interface function for sql_usr_field using the class db type settings and boolean / tinyint fields
     * @param string $field the field name of the user-specific field
     * @param string $as to overwrite the field name than contains the user-specific value or the default value
     */
    private function set_field_usr_bool(
        string $field, string $as = ''): void
    {
        $this->fields .= $this->sql_usr_field(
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
        if ($this->db_type == sql_db::POSTGRES) {
            if ($field_format == sql_db::FLD_FORMAT_TEXT) {
                $result = " CASE WHEN (" . $usr_tbl . "." . $field . " <> '' IS NOT TRUE) THEN "
                    . $stb_tbl . "." . $field . " ELSE " . $usr_tbl . "." . $field . " END AS " . $as;
            } elseif ($field_format == sql_db::FLD_FORMAT_VAL) {
                $result = " CASE WHEN (" . $usr_tbl . "." . $field . " IS NULL) THEN "
                    . $stb_tbl . "." . $field . " ELSE " . $usr_tbl . "." . $field . " END AS " . $as;
            } elseif ($field_format == sql_db::FLD_FORMAT_BOOL) {
                $result = " CASE WHEN (" . $usr_tbl . "." . $field . " IS NULL) THEN COALESCE("
                    . $stb_tbl . "." . $field . ",0) ELSE COALESCE(" . $usr_tbl . "." . $field . ",0) END AS " . $as;
            } else {
                log_err('Unexpected field format ' . $field_format);
            }
        } elseif ($this->db_type == sql_db::MYSQL) {
            if ($field_format == sql_db::FLD_FORMAT_TEXT or $field_format == sql_db::FLD_FORMAT_VAL) {
                $result = '         IF(' . $usr_tbl . '.' . $field . ' IS NULL, '
                    . $stb_tbl . '.' . $field . ', ' . $usr_tbl . '.' . $field . ')    AS ' . $as;
            } elseif ($field_format == sql_db::FLD_FORMAT_BOOL) {
                $result = '         IF(' . $usr_tbl . '.' . $field . ' IS NULL, COALESCE('
                    . $stb_tbl . '.' . $field . ',0), COALESCE(' . $usr_tbl . '.' . $field . ',0))    AS ' . $as;
            } else {
                log_err('Unexpected field format ' . $field_format);
            }
        } else {
            log_err('Unexpected database type ' . $this->db_type);
        }
        return $result;
    }

    private function set_field_statement($has_id): void
    {
        $lib = new library();
        if ($has_id) {
            // add the fields that part of all standard tables so id and name on top of the field list
            $field_lst = [];
            $usr_field_lst = [];
            $field_lst[] = $this->id_field;
            if ($this->usr_query) {
                // user can change the name of an object, that's why the target field list is either $usr_field_lst or $field_lst
                if (!in_array($this->class, sql_db::DB_TYPES_NOT_NAMED)) {
                    $usr_field_lst[] = $this->name_field;
                }
                if (!$this->all_query) {
                    $field_lst[] = user_db::FLD_ID;
                }
            } else {
                if (!in_array($this->class, sql_db::DB_TYPES_NOT_NAMED)) {
                    $field_lst[] = $this->name_field;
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
            if (is_array($field)) {
                $fld_lst = array();
                foreach ($field as $fld) {
                    $fld_lst[] = $this->name_sql_esc($fld);
                }
                $field = $fld_lst;
            } else {
                $field = $this->name_sql_esc($field);
            }
            $this->set_field_sep();
            if ($this->usr_query or $this->join_type != '') {
                // TODO Prio 2 extract the common part
                if (is_array($field)) {
                    if (!is_array($this->id_field)) {
                        log_warning('The id field ' . $this->id_field . ' is expected to be an array');

                    } else {
                        if (count($field) != count($this->id_field)) {
                            log_warning('The number of id fields ' . $this->id_field . ' does not match the number of ids');
                        } else {
                            $pos = 0;
                            foreach ($field as $fld) {
                                $this->fields .= ' ' . sql_db::STD_TBL . '.' . $fld;
                                if ($field == $this->id_field) {
                                    // add the user sandbox id for user sandbox queries to find out if the user sandbox has already been created
                                    if ($this->all_query) {
                                        if ($this->fields != '') {
                                            $this->fields .= ', ';
                                        }
                                        $this->fields .= ' ' . sql_db::USR_TBL . '.' . user_db::FLD_ID;
                                    } else {
                                        if ($this->usr_query) {
                                            if ($this->fields != '') {
                                                $this->fields .= ', ';
                                            }
                                            $this->fields .= ' ' . sql_db::USR_TBL . '.' . $fld . ' AS ' . sql_db::USER_PREFIX . $this->id_field[$pos];
                                        }
                                    }
                                }
                                $pos++;
                            }
                        }
                    }
                } else {
                    $this->fields .= ' ' . sql_db::STD_TBL . '.' . $field;
                    if ($field == $this->id_field) {
                        // add the user sandbox id for user sandbox queries to find out if the user sandbox has already been created
                        if ($this->all_query) {
                            if ($this->fields != '') {
                                $this->fields .= ', ';
                            }
                            $this->fields .= ' ' . sql_db::USR_TBL . '.' . user_db::FLD_ID;
                        } else {
                            if ($this->usr_query) {
                                if ($this->fields != '') {
                                    $this->fields .= ', ';
                                }
                                $this->fields .= ' ' . sql_db::USR_TBL . '.' . $field . ' AS ' . sql_db::USER_PREFIX . $this->id_field;
                            }
                        }
                    }
                }
            } else {
                $this->fields .= ' ' . $field;
            }
        }

        // select the owner of the standard values in case of an overview query
        if ($this->all_query) {
            if ($this->fields != '') {
                $this->fields .= ', ';
            }
            $this->fields .= ' ' . sql_db::STD_TBL . '.' . user_db::FLD_ID . ' AS owner_id';
        }

        // add join fields
        foreach ($this->join_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->fields .= ' ' . sql_db::LNK_TBL . '.' . $field_esc;
            if ($this->join_force_rename) {
                $this->fields .= ' AS ' . $this->name_sql_esc($field . '1');
            } elseif ($this->usr_query and $this->join_usr_query) {
                if ($this->fields != '') {
                    $this->fields .= ', ';
                }
                $this->fields .= ' ' . sql_db::ULK_TBL . '.' . $field_esc;
            }
        }

        // add second join fields
        foreach ($this->join2_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->fields .= ' ' . sql_db::LNK2_TBL . '.' . $field_esc;
            if ($this->join2_force_rename) {
                $this->fields .= ' AS ' . $this->name_sql_esc($field . '2');
            } elseif ($this->usr_query and $this->join2_usr_query) {
                if ($this->fields != '') {
                    $this->fields .= ', ';
                }
                $this->fields .= ' ' . sql_db::ULK2_TBL . '.' . $field_esc;
            }
        }

        // add third join fields
        foreach ($this->join3_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->fields .= ' ' . sql_db::LNK3_TBL . '.' . $field_esc;
            if ($this->join3_force_rename) {
                $this->fields .= ' AS ' . $this->name_sql_esc($field . '3');
            } elseif ($this->usr_query and $this->join3_usr_query) {
                if ($this->fields != '') {
                    $this->fields .= ', ';
                }
                $this->fields .= ' ' . sql_db::ULK3_TBL . '.' . $field_esc;
            }
        }

        // add fourth join fields
        foreach ($this->join4_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->fields .= ' ' . sql_db::LNK4_TBL . '.' . $field_esc;
            if ($this->join4_force_rename) {
                $this->fields .= ' AS ' . $this->name_sql_esc($field . '4');
            } elseif ($this->usr_query and $this->join4_usr_query) {
                if ($this->fields != '') {
                    $this->fields .= ', ';
                }
                $this->fields .= ' ' . sql_db::ULK4_TBL . '.' . $field_esc;
            }
        }

        // add user-specific fields
        foreach ($this->usr_field_lst as $field) {
            $field = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->set_field_usr_text($field);
        }

        // add user-specific numeric fields
        foreach ($this->usr_num_field_lst as $field) {
            $field = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->set_field_usr_num($field);
        }

        // add user-specific boolean fields
        foreach ($this->usr_bool_field_lst as $field) {
            $field = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->set_field_usr_bool($field);
        }

        // add user-specific join fields
        foreach ($this->join_usr_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            if ($this->join_force_rename) {
                $this->set_field_usr_text($field_esc, sql_db::LNK_TBL, sql_db::ULK_TBL, $this->name_sql_esc($field . '1'));
            } else {
                $this->set_field_usr_text($field_esc, sql_db::LNK_TBL, sql_db::ULK_TBL);
            }
        }

        // add user-specific numeric join fields
        foreach ($this->join_usr_num_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            if ($this->join_force_rename) {
                $this->set_field_usr_num($field_esc, sql_db::LNK_TBL, sql_db::ULK_TBL, $this->name_sql_esc($field . '1'));
            } else {
                $this->set_field_usr_num($field_esc, sql_db::LNK_TBL, sql_db::ULK_TBL);
            }
        }

        // add user-specific second join fields
        foreach ($this->join2_usr_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->set_field_usr_text($field_esc, sql_db::LNK2_TBL, sql_db::ULK2_TBL, $this->name_sql_esc($field . '2'));
        }

        // add user-specific numeric second join fields
        foreach ($this->join2_usr_num_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->set_field_usr_num($field_esc, sql_db::LNK2_TBL, sql_db::ULK2_TBL, $this->name_sql_esc($field . '2'));
        }

        // add user-specific third join fields
        foreach ($this->join3_usr_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->set_field_usr_text($field_esc, sql_db::LNK3_TBL, sql_db::ULK3_TBL, $this->name_sql_esc($field . '3'));
        }

        // add user-specific numeric third join fields
        foreach ($this->join3_usr_num_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->set_field_usr_num($field_esc, sql_db::LNK3_TBL, sql_db::ULK3_TBL, $this->name_sql_esc($field . '3'));
        }

        // add user-specific fourth join fields
        foreach ($this->join4_usr_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->set_field_usr_text($field_esc, sql_db::LNK4_TBL, sql_db::ULK4_TBL, $this->name_sql_esc($field . '4'));
        }

        // add user-specific numeric fourth join fields
        foreach ($this->join4_usr_num_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_sep();
            $this->set_field_usr_num($field_esc, sql_db::LNK4_TBL, sql_db::ULK4_TBL, $this->name_sql_esc($field . '4'));
        }

        // add user-specific count join fields
        foreach ($this->join_usr_count_field_lst as $field) {
            $field_esc = $this->name_sql_esc($field);
            $this->set_field_usr_count($field_esc, sql_db::LNK_TBL, $this->name_sql_esc($field . '_count'));
        }

        foreach ($this->usr_only_field_lst as $field) {
            $field = $this->name_sql_esc($field);
            if ($this->fields != '') {
                $this->fields .= ', ';
            }
            $this->fields .= ' ' . sql_db::USR_TBL . '.' . $field;
        }

    }

    /*
      for all tables some standard fields such as "word_name" are used
      the function below set the standard fields based on the "table/type"
    */

    /**
     * functions for the standard naming of tables
     */
    function get_table_name(string $class): string
    {
        $lib = new library();
        $type = $lib->class_to_name($class);

        // set the standard table name based on the type
        $result = $type . "s";
        // exceptions from the standard table for 'nicer' names
        if ($result == 'phrase_typess') {
            $result = 'phrase_types';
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
        if ($result == 'sys_logs') {
            $result = 'sys_log';
        }
        $result = $lib->singular_table($result);
        if ($result == 'sys_log_statuss') {
            $result = 'sys_log_status';
        }
        if ($result == 'changes_norms') {
            $result = 'changes_norm';
        }
        if ($result == 'changes_bigs') {
            $result = 'changes_big';
        }
        if ($result == 'configs') {
            $result = 'config';
        }
        if ($result == 'user_statuss') {
            $result = 'user_statuum';
        }
        if ($result == 'user_valuess') {
            $result = 'user_values';
        }
        if ($result == 'sys_log_statuums') {
            $result = 'sys_log_statuum';
        }
        // for the database upgrade process only
        if ($result == 'job_statuss') {
            $result = 'job_statuum';
        }
        if ($result == 'job_typess') {
            $result = 'job_types';
        }
        // for the database upgrade process only
        if ($result == 'db_cache_statuss') {
            $result = 'db_cache_statuum';
        }
        if ($result == 'db_cache_typess') {
            $result = 'db_cache_types';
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
        if ($result == 'viewss') {
            $result = 'views';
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
     * similar to get_table_name, but for direct use in sql statements
     */
    function get_table_name_esc(string $class): string
    {
        return $this->name_sql_esc($this->get_table_name($class));
    }

    /**
     * set the table name based on the already set type / class
     * TODO Prio 2 use always the user table flag
     * @param bool $usr_table
     * @param string $ext the table name extension e.g. to switch between standard and prime values
     * @return void
     */
    private function set_table(bool $usr_table = false, string $ext = ''): void
    {
        global $debug;

        $lib = new library();
        $type = $lib->class_to_name($this->class);

        if ($usr_table) {
            $this->table = sql_db::USER_PREFIX . $this->get_table_name($type);
            $this->usr_only_query = true;
        } else {
            $this->table = $this->get_table_name($type);
            $this->table .= $ext;
        }
    }

    function get_id_field_name(string $class): string
    {
        $lib = new library();
        $type = $lib->class_to_name($class);

        // exceptions for user overwrite tables
        // but not for the user type table, because this is not part of the sandbox tables
        if (str_starts_with($type, sql_db::TBL_USER_PREFIX)
            and $class != user_profile::class
            and $class != user_status::class
            and $class != user_statuum::class
            and $class != user_type::class
            and $class != user_official_type::class
            and $class != user_log::class) {
            $type = $lib->str_right_of($type, sql_db::TBL_USER_PREFIX);
        }
        $result = $type . sql_db::FLD_EXT_ID;
        // exceptions for nice english
        if ($result == 'sys_log_statuss_id') {
            $result = 'sys_log_status_id';
        }
        if ($result == 'sys_log_statuum_id') {
            $result = 'sys_log_status_id';
        }
        if ($result == 'user_statuum_id') {
            $result = 'user_status_id';
        }
        if ($result == 'blocked_ip_id') {
            $result = 'ip_range_id';
        }
        if ($result == 'db_cache_status_id') {
            $result = 'status_id';
        }
        if ($result == 'db_cache_type_id') {
            $result = 'type_id';
        }
        return $result;
    }

    function set_id_field(string|array $given_name = ''): void
    {
        if ($given_name != '') {
            $this->id_field = $given_name;
        } else {
            $this->id_field = $this->get_id_field_name($this->class);
        }
        // exceptions to be adjusted
        if ($this->id_field == 'sys_log_statuum_id') {
            $this->id_field = 'sys_log_status_id';
        }
        if ($this->id_field == 'blocked_ips_id') {
            $this->id_field = 'ip_range_id';
        }
        if ($this->id_field == 'phrase_types_id') {
            $this->id_field = 'phrase_type_id';
        }
        if ($this->id_field == 'changes_norm_id') {
            $this->id_field = 'change_id';
        }
        if ($this->id_field == 'changes_big_id') {
            $this->id_field = 'change_id';
        }
    }

    function get_name_field(string $class): string
    {
        global $debug;

        $lib = new library();
        $type = $lib->class_to_name($class);

        // exceptions for user overwrite tables
        if (str_starts_with($type, sql_db::TBL_USER_PREFIX)) {
            $type = $lib->str_right_of($type, sql_db::TBL_USER_PREFIX);
        }
        $result = $type . '_name';
        // exceptions to be adjusted
        if ($result == 'link_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'system_time_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'phrase_types_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'phrase_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'view_type_name') {
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'view_type_name') {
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
        if ($result == 'sys_log_level_name') {
            $result = sys_log_level::FLD_NAME;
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
            $result = fields::FLD_TYPE_NAME;
        }
        if ($result == 'sys_log_status_name') {
            $result = sys_log_status::FLD_NAME;
        }
        if ($result == 'job_status_name') {
            $result = fields::FLD_TYPE_NAME;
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
        // temp solution until the standard field name for the name field is actually "name" (or something else not object specific)
        if ($result == 'triple_name') {
            $result = 'name';
        }
        return $result;
    }

    private function set_name_field(): void
    {
        global $debug;

        $lib = new library();
        $type = $lib->class_to_name($this->class);

        $result = $this->get_name_field($type);
        $this->name_field = $result;
    }

    /*
     * the main database call function including an automatic error tracking
     * this function should probably be private and not be called from another class
     * instead the function get, insert and update function below should be called
     */

    /**
     * execute an SQL statement on the active database (either Postgres or MySQL)
     *
     * @param string $msg the description of the task that is executed
     * @param string $sql the sql statement that should be executed
     * @param string $sql_name the unique name of the sql statement
     * @param array $sql_array the values that should be used for executing the precompiled SQL statement
     * @param int $log_level the log level is given by the calling function because after some errors the program may nevertheless continue
     * @return string the message that should be shown to the user if something went wrong or an empty string
     */
    function exe_try(
        string $msg,
        string $sql,
        string $sql_name = '',
        array  $sql_array = array(),
        int    $log_level = sys_log_levels::ERROR_ID
    ): string
    {
        $result = '';
        try {
            // pass $msg so exe traces the statement at its named db level using this description
            $sql_result = $this->exe($sql, $sql_name, $sql_array, '', '', $log_level, $msg);
            if (!$sql_result) {
                $result .= $msg . log::MSG_ERR;
            }
        } catch (Exception $e) {
            if ($log_level == sys_log_levels::FATAL) {
                log_fatal($msg . log::MSG_ERR_USING . $sql . log::MSG_ERR_BECAUSE . $e->getMessage(), 'exe_try');
            } else {
                $trace_link = log_err($msg . log::MSG_ERR_USING . $sql . log::MSG_ERR_BECAUSE . $e->getMessage());
                $result = $msg . log::MSG_ERR_INTERNAL . $trace_link;
            }
        }
        return $result;
    }

    /**
     * @throws Exception the message that should be shown to the system admin for debugging
     */
    function exe_par(sql_par $qp): string
    {
        return $this->exe_try('', $qp->sql, $qp->name, $qp->par);
    }

    /**
     * execute the given sql with the parameters and report any problems in the user message
     *
     * @param sql_par $qp the sql statement and the parameters that should be executed
     * @param user_message $msg to collect the user messages
     * @return bool true if the sql statement was executed successfully, otherwise false
     */
    function exe_par_msg(sql_par $qp, user_message $msg, string $msg_txt = ''): bool
    {
        if ($msg->is_ok()) {
            if (!$this->exe_try($msg_txt, $qp->sql, $qp->name, $qp->par)) {
                $msg->add_warning_text($msg_txt . ' failed');
            }
        }
        return $msg->is_ok();
    }

    /**
     * add a prepared SQL function to the database
     *
     * @param sql_par $qp the sql statement with the name of the prepare query and parameter for this execution
     * @param Message $msg to collect the error messages for the user and the suggested solutions
     * @return bool true if the statement has been added to the database
     */
    function exe_prepare(
        sql_par $qp,
        Message $msg,
        int     $log_level = sys_log_levels::WARNING_ID
    ): bool
    {
        if ($this->db_type == sql_db::POSTGRES) {
            // Postgres part
            return $this->exe_prepare_pg($qp, $msg, $log_level);
        } elseif ($this->db_type == sql_db::MYSQL) {
            // MySQL part
            return $this->exe_prepare_mysql($qp, $msg, $log_level);
        } else {
            $msg->add(msg_id::DB_SQL_TYPE_UNKNOWN, [
                msg_id::VAR_NAME => $this->db_type
            ]);
            return $msg->is_ok();
        }
    }

    private function exe_prepare_pg(
        sql_par $qp,
        Message $msg,
        int     $log_level = sys_log_levels::ERROR_ID
    ): bool
    {
        /*
         * TODO Prio 2 active if requested or needed
        try {
            pg_query($this->postgres_link, "DEALLOCATE " . $qp->name);
        } catch (Exception $e) {
            $trace_link = $this->log_db_exception('prepare postgres query', $e, $qp->sql, $log_level);
            $msg->add(msg_id::DB_SQL_EXE_PREPARE_ERROR, [
                msg_id::VAR_SQL => $qp->sql,
                msg_id::VAR_SQL_REASON => $e->getMessage(),
                msg_id::VAR_TRACE_LINK => $trace_link,
            ]);
        }
        */


        $this->use_role_for($qp->sql);
        try {
            // TODO Prio 2 check if this check is also needed for MySQL
            if (str_starts_with($qp->sql, sql::PREPARE)) {
                $result = pg_query($this->postgres_link, $qp->sql);
            } else {
                $result = pg_prepare($this->postgres_link, $qp->name, $qp->sql);
                log_warning('SQL ' . $qp->sql . ' is expected to start with ' . sql::PREPARE);
            }

            // it seems to be possible that result is not false, but there is nevertheless an error
            $err_txt = pg_last_error($this->postgres_link);

            if ($result === false || !empty($err_txt)) {
                if (empty($err_txt)) {
                    $err_txt = 'Unknown error during prepare';
                }

                $trace_link = $this->log_db_error_message('prepare postgres query', $err_txt, $qp->sql, $log_level);
                $msg->add(msg_id::DB_SQL_EXE_PREPARE_ERROR, [
                    msg_id::VAR_SQL => $qp->sql,
                    msg_id::VAR_SQL_REASON => $err_txt,
                    msg_id::VAR_TRACE_LINK => $trace_link,
                ]);
                $result = false;
            }
        } catch (Exception $e) {
            $trace_link = $this->log_db_exception('prepare postgres query', $e, $qp->sql, $log_level);
            $msg->add(msg_id::DB_SQL_EXE_PREPARE_ERROR, [
                msg_id::VAR_SQL => $qp->sql,
                msg_id::VAR_SQL_REASON => $e->getMessage(),
                msg_id::VAR_TRACE_LINK => $trace_link,
            ]);
        }

        return $msg->is_ok();
    }

    private function exe_prepare_mysql(
        sql_par $qp,
        Message $msg,
        int     $log_level = sys_log_levels::ERROR_ID
    ): bool
    {
        $sql_name = $qp->name;
        $sql = $qp->sql;
        $sql_array = $qp->par;
        if ($this->has_query($sql_name)) {
            $stmt = $this->prepared_stmt[$sql_name];
        } else {
            $stmt = mysqli_prepare($this->mysql, $sql);
            $this->prepared_sql_names[] = $sql_name;
            $this->prepared_stmt[$sql_name] = $stmt;
        }
        if ($stmt == null) {
            $err_txt = mysqli_error($this->mysql);
            $trace_link = $this->log_db_error_message('prepare mysql query', $err_txt, $sql, $log_level);
            $msg->add(msg_id::DB_SQL_EXE_PREPARE_ERROR, [
                msg_id::VAR_SQL => $sql,
                msg_id::VAR_SQL_REASON => $err_txt,
                msg_id::VAR_TRACE_LINK => $trace_link,
            ]);
        } else {
            if ($this->mysql_bind_values($stmt, $sql_array)) {
                $stmt->execute();
                $result = $stmt->get_result();
            } else {
                $err_txt = 'Unexpected number of parameters (' . implode(',', $sql_array) . ')';
                $trace_link = $this->log_db_error_message('Unexpected number of parameters', $err_txt, $sql, $log_level);
                $msg->add(msg_id::DB_SQL_EXE_PREPARE_ERROR, [
                    msg_id::VAR_SQL => $sql,
                    msg_id::VAR_SQL_REASON => $err_txt,
                    msg_id::VAR_TRACE_LINK => $trace_link,
                ]);
            }
        }
        return $msg->is_ok();
    }

    /**
     * execute a prepared SQL statement
     *
     * @param sql_par $qp the sql statement with the name of the query and parameter for this execution
     * @param Message $msg to collect the error messages for the user and the suggested solutions
     * @return bool true if the statement has been added to the database
     */
    function exe_direct(
        sql_par $qp,
        Message $msg,
        int     $log_level = sys_log_levels::WARNING_ID
    ): bool
    {
        if ($this->db_type == sql_db::POSTGRES) {
            // Postgres part
            return $this->exe_direct_pg($qp, $msg, $log_level);
        } elseif ($this->db_type == sql_db::MYSQL) {
            // MySQL part
            return $this->exe_direct_mysql($qp, $msg, $log_level);
        } else {
            $msg->add(msg_id::DB_SQL_TYPE_UNKNOWN, [
                msg_id::VAR_NAME => $this->db_type
            ]);
            return $msg->is_ok();
        }
    }

    private function exe_direct_pg(
        sql_par $qp,
        Message $msg,
        int     $log_level = sys_log_levels::ERROR_ID
    ): bool
    {
        try {
            $result = pg_execute($this->postgres_link, $qp->name, $qp->par);

            // it seems to be possible that result is not false, but there is nevertheless an error
            $err_txt = pg_last_error($this->postgres_link);

            if ($result === false || !empty($err_txt)) {
                if (empty($err_txt)) {
                    $err_txt = 'Unknown error during execute';
                }

                $trace_link = $this->log_db_error_message('execute postgres query', $err_txt, $qp->sql, $log_level);
                $msg->add(msg_id::DB_SQL_EXE_PREPARE_ERROR, [
                    msg_id::VAR_SQL => $qp->sql,
                    msg_id::VAR_SQL_REASON => $err_txt,
                    msg_id::VAR_TRACE_LINK => $trace_link,
                ]);
                $result = false;
            }
        } catch (Exception $e) {
            $trace_link = $this->log_db_exception('prepare postgres query', $e, $qp->name, $log_level);
            $msg->add(msg_id::DB_SQL_EXE_PREPARE_ERROR, [
                msg_id::VAR_SQL => $qp->sql,
                msg_id::VAR_SQL_REASON => $e->getMessage(),
                msg_id::VAR_TRACE_LINK => $trace_link,
            ]);
        }
        return $msg->is_ok();
    }

    private function exe_direct_mysql(
        sql_par $qp,
        Message $msg,
        int     $log_level = sys_log_levels::ERROR_ID
    ): bool
    {
        $sql_name = $qp->name;
        $sql = $qp->sql;
        $sql_array = $qp->par;

        $stmt = $this->prepared_stmt[$sql_name];

        if ($this->mysql_bind_values($stmt, $sql_array)) {
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $msg_txt = 'Unexpected number of parameters in ' . $sql;
            $trace_link = $this->log_db_error_message('execute MySQL direct', $msg_txt, $qp->name, $log_level);
            $msg->add(msg_id::DB_SQL_EXE_PREPARE_ERROR, [
                msg_id::VAR_SQL => $qp->sql,
                msg_id::VAR_SQL_REASON => $msg_txt,
                msg_id::VAR_TRACE_LINK => $trace_link,
            ]);
        }
        return $msg->is_ok();
    }

    /**
     * execute an prepared SQL statement on the active database (either Postgres or MySQL)
     * similar to exe_try, but without exception handling
     *
     * @param string $sql the sql statement that should be executed
     * @param string $sql_name the unique name of the sql statement
     * @param array $sql_array the values that should be used for executing the precompiled SQL statement
     * @param string $sql_call the query with the fields set e.g. to execute a function
     * @param string $sql_call_name
     * @param int $log_level the log level is given by the calling function because after some errors the program may nevertheless continue
     * @param string $debug_txt a short description of this statement shown at its named db level (&debug=6 for writes, &debug=7 for reads); empty means the statement is not traced
     * @return \PgSql\Result|mysqli_result|null the result of the sql statement
     * @throws Exception the message that should be shown to the system admin for debugging
     *
     * TODO Prio 2 add the writing of potential sql errors to the sys log table to the sql execution
     * TODO Prio 2 includes the user to be able to ask the user for details how the error has been created
     * TODO Prio 3 with php 8 switch to the union return type resource|false
     */
    function exe(
        string $sql,
        string $sql_name = '',
        array  $sql_array = array(),
        string $sql_call = '',
        string $sql_call_name = '',
        int    $log_level = sys_log_levels::ERROR_ID,
        string $debug_txt = ''
    ): \PgSql\Result|mysqli_result|bool|null
    {
        global $debug;
        global $sys;

        // trace the caller description at its named db level, so '&debug=6' shows all writes and
        // '&debug=7' all reads; the raw sql itself is only shown in the depth range from '&debug=11'
        // upward (above the last named level), so the named levels stay readable
        // TODO Prio 2 create a library function named sql_is_select() with unit tests and use it here
        if ($debug_txt != '') {
            $is_read = str_starts_with(strtoupper(ltrim($sql)), sql::SELECT);
            $db_level = $is_read ? url_var::DEBUG_LEVEL_DB_READ : url_var::DEBUG_LEVEL_DB_WRITE;
            log_debug($debug_txt, $db_level);
        }
        // build the raw sql text only if it is actually shown, because this is done for every statement
        if ($debug > url_var::DEBUG_LEVEL_MAX_FIXED) {
            $lib = new library();
            $sql_txt = '"' . $sql . '" with "' . $lib->dsp_array($sql_array) . '" named "' . $sql_name
                . '" for user ' . $this->usr_id;
            log_debug($sql_txt);
        }

        // sql db selector
        $start = microtime(true);
        if ($this->db_type == sql_db::POSTGRES) {
            // Postgres part
            $this->use_role_for($sql);
            $this->block_savepoint();
            try {
                $result = $this->exe_postgres($sql, $sql_name, $sql_array, $sql_call, $sql_call_name, $log_level);
                $this->block_end_row();
            } catch (Exception $e) {
                // before the caller logs the error, because postgres takes no statement in a failed transaction
                $this->block_rollback_row();
                throw $e;
            }
        } elseif ($this->db_type == sql_db::MYSQL) {
            // MySQL part
            $result = $this->exe_mysql($sql, $sql_name, $sql_array, $sql_call, $sql_call_name, $log_level);            // check database connection
        } else {
            throw new Exception('Unknown database type "' . $this->db_type . '"');
        }
        // for the slowest statements of a job (job_runner); not yet set e.g. at the start of the program
        $sys?->times->add_sql($sql_name, microtime(true) - $start);

        return $result;
    }

    /**
     * run the writes of a block e.g. the inserts of 200 words in one transaction, so that the database commits once
     * per block instead of once per row; in postgres each statement gets a savepoint, so that a failed statement
     * removes only its own changes and the next statements of the block are still written
     * the block is committed also after an exception, so that the rows written until then are kept as without block,
     * and a block inside a block is written in the transaction of the outer block
     *
     * @param callable $writes the function that writes the rows of the block e.g. with insert()
     * @param user_message $msg to report a transaction that could not be started or committed
     */
    function exe_block(callable $writes, user_message $msg): void
    {
        $is_outer = ($this->block_depth == 0);
        if ($is_outer) {
            $this->block_start();
        }
        $this->block_depth++;
        try {
            $writes();
        } finally {
            $this->block_depth--;
            if ($is_outer) {
                $this->block_commit($msg);
            }
        }
    }

    /**
     * start the transaction of a write block; after a failed start each row is written in its own transaction as
     * without block, so the block has no savepoints and the start is only a warning
     */
    private function block_start(): void
    {
        $this->use_role(self::ROLE_WRITE);
        if ($this->db_type == sql_db::POSTGRES and $this->postgres_link) {
            $this->in_block = (pg_query($this->postgres_link, self::BLOCK_BEGIN) !== false);
        } elseif ($this->db_type == sql_db::MYSQL and $this->mysql) {
            $this->in_block = mysqli_begin_transaction($this->mysql);
        }
        if (!$this->in_block) {
            log_warning('the transaction of a write block could not be started, so each row is committed on its own');
        }
    }

    /**
     * commit the transaction of a write block
     * @param user_message $msg to report a commit that has failed, which postgres answers with a rollback
     */
    private function block_commit(user_message $msg): void
    {
        $committed = true;
        if ($this->in_block and $this->db_type == sql_db::POSTGRES) {
            // the commit of a failed transaction e.g. after a raw pg_query is a rollback without returning false
            $failed = (pg_transaction_status($this->postgres_link) == PGSQL_TRANSACTION_INERROR);
            $committed = (pg_query($this->postgres_link, self::BLOCK_COMMIT) !== false and !$failed);
        } elseif ($this->in_block and $this->db_type == sql_db::MYSQL) {
            $committed = mysqli_commit($this->mysql);
        }
        $this->in_block = false;
        if (!$committed) {
            log_err_msg('the transaction of a write block could not be committed', $msg);
        }
    }

    /**
     * mark the state before the next statement of a postgres write block (block_rollback_row)
     * nothing without write block or in mysql, where a failed statement does not stop the transaction
     */
    private function block_savepoint(): void
    {
        if ($this->in_block and $this->db_type == sql_db::POSTGRES) {
            $this->block_created = [];
            pg_query($this->postgres_link, self::BLOCK_SAVEPOINT);
        }
    }

    /**
     * close the savepoint of a statement of a postgres write block, because each open savepoint is a subtransaction
     * until the commit and hundreds of them slow down postgres; a failed statement that has not thrown an exception
     * has stopped the transaction, so its changes are removed instead
     */
    private function block_end_row(): void
    {
        if ($this->in_block and $this->db_type == sql_db::POSTGRES) {
            if (pg_transaction_status($this->postgres_link) == PGSQL_TRANSACTION_INERROR) {
                $this->block_rollback_row();
            } else {
                pg_query($this->postgres_link, self::BLOCK_RELEASE_ROW);
            }
        }
    }

    /**
     * remove the changes of the failed statement of a postgres write block, so that the transaction takes the next
     * statement e.g. the log entry of the error and the next row of the block; the rollback removes also a function
     * that the statement has created, so its name is removed from the prepared names, which creates it again for the
     * next row; the prepared statements are kept by postgres and therefore also in the list
     */
    private function block_rollback_row(): void
    {
        if ($this->in_block and $this->db_type == sql_db::POSTGRES) {
            pg_query($this->postgres_link, self::BLOCK_ROLLBACK_ROW);
            pg_query($this->postgres_link, self::BLOCK_RELEASE_ROW);
            $this->prepared_sql_names = array_values(array_diff($this->prepared_sql_names, $this->block_created));
            $this->block_created = [];
        }
    }

    /**
     * execute directly an SQL script without further prepare
     * @param string $sql the sql script that should be executed
     * @param user_message $msg
     * @return \PgSql\Result|mysqli_result|user_message either the result of the sql script or false if something failed
     */
    function exe_script(string $sql, user_message $msg): \PgSql\Result|mysqli_result|user_message
    {
        $result = true;
        // execute on the connected database
        if ($this->db_type == sql_db::POSTGRES) {
            try {
                $result = pg_query($this->postgres_link, $sql);
            } catch (Exception $e) {
                $trace_link = $this->log_db_exception('execute script', $e, $sql);
                $msg->set_url($trace_link);
            }
        } elseif ($this->db_type == sql_db::MYSQL) {
            try {
                $result = mysqli_query($this->mysql, $sql);
            } catch (Exception $e) {
                $trace_link = $this->log_db_exception('execute script', $e, $sql);
                $msg->set_url($trace_link);
            }
        } else {
            log_fatal('Unknown database type "' . $this->db_type . '"', 'exe_script');
        }
        if ($result === false) {
            if ($this->db_type == sql_db::MYSQL) {
                $err_txt = mysqli_error($this->mysql);
            } else {
                $err_txt = pg_last_error($this->postgres_link);
            }
            $msg->add_message_text($err_txt);
        }
        return $msg;
    }

    /**
     * execute an change SQL statement on a Postgres database
     * similar to exe, but database specific because the return object differs depending on the database
     *
     * @param string $sql the sql statement that should be executed
     * @param string $sql_name the unique name of the sql statement
     * @param array $sql_array the values that should be used for executing the precompiled SQL statement
     * @param string $sql_call the query with the fields set e.g. to execute a function
     * @param int $log_level the log level is given by the calling function because after some errors the program may nevertheless continue
     * @return \PgSql\Result|null the message that should be shown to the user if something went wrong or an empty string
     * @throws Exception the message that should be shown to the system admin for debugging
     *
     * TODO Prio 3 switch return type to bool|resource with PHP 8.0
     * TODO Prio 2 add the writing of potential sql errors to the sys log table to the sql execution
     * TODO Prio 2 includes the user to be able to ask the user for details how the error has been created
     * TODO Prio 3 with php 8 switch to the union return type resource|false
     */
    private function exe_postgres(
        string $sql,
        string $sql_name = '',
        array  $sql_array = array(),
        string $sql_call = '',
        string $sql_call_name = '',
        int    $log_level = sys_log_levels::ERROR_ID
    ): \PgSql\Result|null
    {
        global $debug;

        $result = null;
        $trace_link = '';

        // check database connection
        if ($this->postgres_link == null) {
            $msg = 'database connection lost';
            log_fatal_db($msg, 'sql_db->exe: ' . $sql_name);
            // TODO Prio 2 try auto reconnect in 1, 2 4, 8, 16 ... and max 3600 sec
            throw new Exception($msg);
        } else {
            // validate the parameters
            if ($sql_name == '') {
                // TODO Prio 2 switch to error when all SQL statements are named
                //log_warning('Name for SQL statement ' . $sql . ' is missing');
                log_debug('Name for SQL statement ' . $sql . ' is missing');
            }

            // remove query formatting
            $sql = str_replace("\n", " ", $sql);
            if ($sql_name == '') {
                // simply execute old queries
                // TODO Prio 2 to be deprecated
                try {
                    $result = pg_query($this->postgres_link, $sql);
                } catch (Exception $e) {
                    $trace_link = $this->log_db_exception('execute query', $e, $sql, $log_level);
                }
            } else {
                // prepare the query if needed
                if (!$this->has_query($sql_name)) {
                    if (str_starts_with($sql, sql::PREPARE)
                        or str_starts_with($sql, sql::CREATE)) {
                        try {
                            $result = pg_query($this->postgres_link, $sql);
                        } catch (Exception $e) {
                            $trace_link = $this->log_db_exception('create prepared query', $e, $sql, $log_level);
                        }
                    } else {
                        try {
                            $result = pg_prepare($this->postgres_link, $sql_name, $sql);
                        } catch (Exception $e) {
                            $trace_link = $this->log_db_exception('prepare query', $e, $sql, $log_level);
                        }
                    }
                    if ($result === false) {
                        throw new Exception('Database error ' . pg_last_error($this->postgres_link) . ' when preparing ' . $sql);
                    } else {
                        $this->prepared_sql_names[] = $sql_name;
                        // a created function is part of the transaction, unlike a prepared statement (block_rollback_row)
                        if ($this->in_block and str_starts_with($sql, sql::CREATE)) {
                            $this->block_created[] = $sql_name;
                        }
                    }
                }
                // prepare the call query if needed
                if ($sql_call_name != '') {
                    if (!$this->has_query($sql_call_name)) {
                        try {
                            $result = pg_query($this->postgres_link, $sql_call);
                        } catch (Exception $e) {
                            $trace_link = $this->log_db_exception('create prepared call query', $e, $sql_call, $log_level);
                        }
                        if ($result === false) {
                            throw new Exception('Database error ' . pg_last_error($this->postgres_link) . ' when preparing ' . $sql_call);
                        } else {
                            $this->prepared_sql_names[] = $sql_call_name;
                        }
                    }
                    // execute the query
                    try {
                        $result = pg_execute($this->postgres_link, $sql_call_name, $sql_array);
                    } catch (Exception $e) {
                        $trace_link = $this->log_db_exception('execute call name', $e, $sql_call_name, $log_level);
                    }
                } else {
                    if ($sql_call != '') {
                        // execute a query with the given parameter
                        // TODO Prio 2 to be deprecated by
                        try {
                            $result = pg_query($this->postgres_link, $sql_call);
                        } catch (Exception $e) {
                            $trace_link = $this->log_db_exception('execute query', $e, $sql_call, $log_level);
                        }

                    } else {
                        try {
                            $result = $this->pg_execute_with_status($sql_name, $sql_array);
                        } catch (Exception $e) {
                            $trace_link = $this->log_db_exception('execute call', $e, $sql_name, $log_level);
                        }
                    }
                }
            }
            if ($result === false) {
                throw new Exception('Database error ' . pg_last_error($this->postgres_link) . ' when querying ' . $sql);
            }
        }

        return $result;
    }

    /**
     * write a database exception to the log table if still possible
     *
     * @param string $msg a text from the calling function that adds an indication what might have caused the issue
     * @param Exception $e the exception created by the db call
     * @param string $sql the sql statement that have caused the issue from this code point of view
     * @param int $log_level to prevent further messages in case of fatal errors
     * @return string the message that should be shown to the user
     */
    public function log_db_exception(
        string    $msg,
        Exception $e,
        string    $sql = '',
        int       $log_level = sys_log_levels::ERROR_ID
    ): string
    {
        return $this->log_db_error_message($msg, $e->getMessage(), $sql, $log_level);
    }

    /**
     * write a database exception to the log table if possible
     * otherwise write an error log file
     *
     * @param string $msg a text from the calling function that adds an indication what might have caused the issue
     * @param string $err the text of the error message
     * @param string $sql the sql statement that have caused the issue from this code point of view
     * @param int $log_level to prevent further messages in case of fatal errors
     * @return string the message that should be shown to the user
     */
    private function log_db_error_message(
        string $msg,
        string $err,
        string $sql = '',
        int    $log_level = sys_log_levels::ERROR_ID
    ): string
    {
        // e.g. a missing right is fixed in the grants of this user
        $db_user = $this->role_user($this->role);
        if ($this->db_type == sql_db::POSTGRES and $db_user != SQL_DB_USER) {
            $msg .= ' as ' . $db_user;
        }
        $msg .= ' ' . log::MSG_ERR_USING . $sql . log::MSG_ERR_BECAUSE . $err;
        if ($log_level == sys_log_levels::FATAL) {
            log_fatal($msg, 'exe_postgres');
            return $msg . log::MSG_ERR_INTERNAL;
        } else {
            $trace_link = log_err($msg);
            return $msg . log::MSG_ERR_INTERNAL . $trace_link;
        }

    }

    /**
     * execute an change SQL statement on a MySQL database
     * similar to exe, but database specific because the return object differs depending on the database
     *
     * @param string $sql the sql statement that should be executed
     * @param string $sql_name the unique name of the sql statement
     * @param array $sql_array the values that should be used for executing the precompiled SQL statement
     * @param string $sql_call the query with the fields set e.g. to execute a function
     * @param int $log_level the log level is given by the calling function because after some errors the program may nevertheless continue
     * @return mysqli_result the message that should be shown to the system admin for debugging
     * @throws Exception
     *
     * TODO Prio 3 switch return type to bool|resource with PHP 8.0
     * TODO Prio 2 add the writing of potential sql errors to the sys log table to the sql execution
     * TODO Prio 2 includes the user to be able to ask the user for details how the error has been created
     * TODO Prio 3 with php 8 switch to the union return type resource|false
     */
    private
    function exe_mysql(
        string $sql,
        string $sql_name = '',
        array  $sql_array = array(),
        string $sql_call = '',
        string $sql_call_name = '',
        int    $log_level = sys_log_levels::ERROR_ID): mysqli_result|bool
    {
        $result = null;

        // check database connection
        if ($this->mysql == null) {
            $msg = 'database connection lost';
            $this->open_with_retry($msg);
            log_fatal($msg, 'sql_db->exe->' . $sql_name);
            // TODO Prio 2 try auto reconnect in 1, 2 4, 8, 16 ... and max 3600 sec
            throw new Exception($msg);
        } else {
            // validate the parameters
            if ($sql_name == '') {
                // TODO Prio 2 switch to error when all SQL statements are named
                //log_warning('Name for SQL statement ' . $sql . ' is missing');
                log_debug('Name for SQL statement ' . $sql . ' is missing');
            }

            if ($sql_name == '') {
                $result = mysqli_query($this->mysql, $sql);
            } else {
                $exec_sql = $sql;
                $exec_name = $sql_name;
                if ($sql_call != '') {
                    // create the stored procedure first (DROP PROCEDURE ...; CREATE PROCEDURE ...;), then call it
                    if (!$this->has_query($sql_name)) {
                        $created = mysqli_multi_query($this->mysql, $sql);
                        if ($created) {
                            $create_ok = true;
                            do {
                                $res = mysqli_store_result($this->mysql);
                                if ($res instanceof mysqli_result) {
                                    mysqli_free_result($res);
                                }
                                if ($this->mysql->errno != 0) {
                                    $create_ok = false;
                                }
                            } while ($this->mysql->more_results() and $this->mysql->next_result());
                            if ($this->mysql->errno != 0) {
                                $create_ok = false;
                            }
                            if (!$create_ok) {
                                throw new Exception('Database error ' . mysqli_error($this->mysql) . ' when preparing ' . $sql);
                            }
                            $this->prepared_sql_names[] = $sql_name;
                        } else {
                            throw new Exception('Database error ' . mysqli_error($this->mysql) . ' when preparing ' . $sql);
                        }
                    }
                    $exec_sql = $sql_call;
                    $exec_name = ($sql_call_name != '') ? $sql_call_name : ($sql_name . '_call');
                }
                $qp = $this->mysql_prepared_par($exec_sql, $exec_name, $sql_array);
                $sql = $qp->sql;
                $sql_name = $qp->name;
                $sql_array = $qp->par;
                // TODO Prio 1 use function exe_prepare_mysql
                if ($this->has_query($sql_name)) {
                    $stmt = $this->prepared_stmt[$sql_name];
                } else {
                    $stmt = mysqli_prepare($this->mysql, $sql);
                    if ($stmt !== false and $stmt !== null) {
                        $this->prepared_sql_names[] = $sql_name;
                        $this->prepared_stmt[$sql_name] = $stmt;
                    }
                }
                if ($stmt == null or $stmt === false) {
                    throw new Exception('Database error ' . mysqli_error($this->mysql) . ' when executing ' . $sql);
                } else {
                    if (!$this->mysql_bind_values($stmt, $sql_array)) {
                        throw new Exception('Unexpected number of parameters in ' . $sql);
                    }
                    $done = $stmt->execute();
                    $result = $stmt->get_result();
                    // drain trailing result sets from CALL so subsequent statements do not hit "Commands out of sync"
                    while ($stmt->more_results()) {
                        $stmt->next_result();
                        $extra = $stmt->get_result();
                        if ($extra instanceof mysqli_result) {
                            $extra->free();
                        }
                    }
                    // a successful write has no result set, so get_result is false without an error
                    if ($result === false and $done and $stmt->errno == 0) {
                        $result = true;
                    }
                }
            }
            if ($result === false) {
                $msg_text = mysqli_error($this->mysql);
                $sql = str_replace("'", "", $sql);
                $sql = str_replace("\"", "", $sql);
                $msg_text .= " (" . $sql . ")";
                // check and improve the given parameters
                $function_trace = (new Exception)->getTraceAsString();
                // set the global db connection to be able to report error also on db restart
                $usr = new user();
                $usr->id = $this->usr_id;
                $msg = log_msg($msg_text, $msg_text . ' from ' . $sql_name, $log_level, $sql_name, $function_trace, $usr);
                throw new Exception("sql_db->exe -> error (" . $msg . ")");
            }
        }

        return $result;
    }

    /**
     * check if a query is already prepared
     *
     * @param string $sql_name the unique name of the query
     * @return bool true if the query is prepared
     */
    function has_query(string $sql_name): bool
    {
        if (in_array($sql_name, $this->prepared_sql_names)) {
            return true;
        } else {
            // TODO Prio 3 check if actually exists
            return false;
        }
    }

    /**
     * execute a prepared query on postgres like pg_execute, but if a listener waits for the steps e.g. for the status
     * lines of a slow api call, send the query without waiting and wait for its result with the due status line after
     * each period, because a blocking pg_execute sends no status line while one query runs for seconds
     *
     * @param string $sql_name the name of the prepared query e.g. value_list_by_phr_lst
     * @param array $sql_array the parameters of the prepared query
     * @return \PgSql\Result|false the result of the query or false if it has failed, as with pg_execute
     */
    private function pg_execute_with_status(string $sql_name, array $sql_array): \PgSql\Result|false
    {
        global $sys;

        $result = false;
        $with_status = ($sys?->times?->has_listener() ?? false);
        if (!$with_status) {
            $result = pg_execute($this->postgres_link, $sql_name, $sql_array);
        } elseif (pg_send_execute($this->postgres_link, $sql_name, $sql_array)) {
            $this->pg_wait_with_status();
            $pg_result = pg_get_result($this->postgres_link);
            $this->pg_clear_results();
            if ($pg_result !== false and !$this->pg_has_failed($pg_result)) {
                $result = $pg_result;
            }
        }
        return $result;
    }

    /**
     * wait until postgres has sent the whole result of the query and let the listener send its due status line
     * at least after each STATUS_WAIT_MICROSEC (system_time_list::progress)
     *
     * @return void
     */
    private function pg_wait_with_status(): void
    {
        global $sys;

        $socket = pg_socket($this->postgres_link);
        while (pg_connection_busy($this->postgres_link)) {
            if ($socket === false) {
                usleep(self::STATUS_WAIT_MICROSEC);
            } else {
                // ends at once when the next part of the result arrives; the alarm of the note timer of an import
                // is held back during the wait, because it would end the select with the warning "Interrupted
                // system call", and shows its note right after the wait
                $read = [$socket];
                $write = null;
                $except = null;
                import::without_note_timer(fn() => stream_select($read, $write, $except, 0, self::STATUS_WAIT_MICROSEC));
            }
            $sys->times->progress();
        }
    }

    /**
     * read the results that are left of the query sent, because postgres takes the next query only after them
     *
     * @return void
     */
    private function pg_clear_results(): void
    {
        $left = pg_get_result($this->postgres_link);
        while ($left !== false) {
            $left = pg_get_result($this->postgres_link);
        }
    }

    /**
     * @param \PgSql\Result $pg_result the result of a query sent with pg_send_execute
     * @return bool true if the query has failed, with the result states that pg_execute reports as failed;
     *              the error text is then given by pg_last_error as with pg_execute
     */
    private function pg_has_failed(\PgSql\Result $pg_result): bool
    {
        $failed = [PGSQL_EMPTY_QUERY, PGSQL_BAD_RESPONSE, PGSQL_NONFATAL_ERROR, PGSQL_FATAL_ERROR];
        $result = in_array(pg_result_status($pg_result), $failed);
        return $result;
    }

    /*
      technical function to finally get data from the MySQL database
    */

    /**
     * the statement and the parameters as mysqli takes them, because
     * - mysqli prepares the statement itself, so it does not accept the text PREPARE ... FROM '...'
     * - mysql has no list parameter, so each list gets one placeholder per entry e.g. IN (?,?) for {1,2}
     * a statement with another number of entries is another prepared statement, so it has an own name
     *
     * @param string $sql the statement of the sql creator with one placeholder per parameter
     * @param string $sql_name the unique name of the statement
     * @param array $sql_array the parameters in the order of the placeholders
     * @return sql_par with only the statement, its name and the parameters set
     */
    function mysql_prepared_par(string $sql, string $sql_name, array $sql_array): sql_par
    {
        $result = new sql_par('');
        $result->name = $sql_name;
        $sql = ltrim($sql);
        if (str_starts_with($sql, sql::PREPARE . ' ')) {
            $start = strpos($sql, "'") + 1;
            $sql = substr($sql, $start, strrpos($sql, "'") - $start);
        }
        $values = array_values($sql_array);
        // the text in front of each placeholder and at the end the text behind the last one
        $parts = explode('?', $sql);
        $last = array_pop($parts);
        foreach ($parts as $pos => $part) {
            $result->sql .= $part;
            if (str_ends_with($part, sql::IN . ' (') and array_key_exists($pos, $values)) {
                $entries = $this->mysql_list_entries($values[$pos]);
                $result->sql .= implode(',', array_fill(0, count($entries), '?'));
                $result->name .= sql::NAME_SEP . count($entries);
            } else {
                $entries = array_slice($values, $pos, 1);
                $result->sql .= '?';
            }
            $result->par = array_merge($result->par, $entries);
        }
        $result->sql .= $last;
        // more values than placeholders are kept, so that the execution reports them
        $result->par = array_merge($result->par, array_slice($values, count($parts)));
        return $result;
    }

    /**
     * @param string|int $list a list parameter of the sql creator e.g. {1,2} or {"a","b, c","d\"e"}, or a single value
     * @return array the entries as text, or only null for an empty list, because IN (null) selects nothing
     */
    private function mysql_list_entries(string|int $list): array
    {
        $result = [$list];
        if (str_starts_with($list, '{') and str_ends_with($list, '}')) {
            $result = [null];
            // a quoted entry like the postgres array literal of sql_creator::str_array_quote or a number
            $found = preg_match_all('/"((?:[^"\\\\]|\\\\.)*)"|([^,]+)/s', substr($list, 1, -1),
                $matches, PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL);
            if ($found > 0) {
                $result = [];
                foreach ($matches as $match) {
                    $result[] = $match[1] === null ? $match[2] : preg_replace('/\\\\(.)/s', '$1', $match[1]);
                }
            }
        }
        return $result;
    }

    /**
     * bind the values to the placeholders of a prepared mysql statement
     *
     * @param mysqli_stmt $stmt the prepared statement
     * @param array $sql_array the values in the order of the placeholders, with any keys
     * @return bool false if the statement does not have exactly one placeholder per value
     */
    private function mysql_bind_values(mysqli_stmt $stmt, array $sql_array): bool
    {
        $values = array_values($sql_array);
        $result = ($stmt->param_count == count($values));
        if ($result and count($values) > 0) {
            $result = $stmt->bind_param($this->mysql_array_to_types($values), ...$values);
        }
        return $result;
    }

    /**
     * @param array $sql_array the values of a prepared mysql statement
     * @return string one type letter per value e.g. "is" for an integer and a text
     */
    function mysql_array_to_types(array $sql_array): string
    {
        $result = '';
        foreach ($sql_array as $value) {
            if (gettype($value) == 'integer') {
                $result .= 'i';
            } elseif (gettype($value) == 'double') {
                $result .= 'd';
            } else {
                $result .= 's';
            }
        }
        return $result;
    }

    /**
     * postgres returns a char(112) group id padded with spaces, but the compact group id has no
     * fixed length (see docs/llm/group_id.md), so the padding is removed; a key never contains a
     * space and mysql already removes the trailing spaces of a char field
     *
     * @param \PgSql\Result $exe_result the result of the query to get the field types
     * @param array|false $sql_row one row of the result with the numeric and the named keys
     * @return array|false the row without the padding of the char fields
     */
    private function pg_unpadded(\PgSql\Result $exe_result, array|false $sql_row): array|false
    {
        if ($sql_row !== false) {
            for ($i = 0; $i < pg_num_fields($exe_result); $i++) {
                if (pg_field_type($exe_result, $i) == sql::PG_TYPE_CHAR and $sql_row[$i] !== null) {
                    $sql_row[$i] = rtrim($sql_row[$i]);
                    $sql_row[pg_field_name($exe_result, $i)] = $sql_row[$i];
                }
            }
        }
        return $sql_row;
    }

    /**
     * fetch the first value from an SQL database (either Postgres or MySQL at the moment)
     *
     * @param string $sql the sql statement that should be executed
     * @param user_message $usr_msg to enrich with the messages that should be shown to the user
     * @param string $sql_name the unique name of the sql statement
     * @param array $sql_array the values that should be used for executing the precompiled SQL statement
     * @param bool $fetch_all if true, all database rows are returned at once
     * @param string $debug_txt a short description of this read shown at &debug=7 (DEBUG_LEVEL_DB_READ); empty means the read is not traced
     * @return array|false with one or all database records or false if the read has failed e.g. because the connection is lost
     */
    private function fetch(
        string       $sql,
        user_message $usr_msg,
        string       $sql_name = '',
        array        $sql_array = array(),
        bool         $fetch_all = false,
        string       $debug_txt = ''
    ): array|false
    {
        global $sys;

        $result = array();
        // the status line names the sql that runs e.g. a union, and not the last select that sql_creator has created
        if ($sql_name != '') {
            $sys->times->set_sql($sql_name, $sql_array);
        }
        $sys->times->switch(system_time_type::DB_READ);

        if ($sql <> "") {
            // the read is traced by exe at url_var::DEBUG_LEVEL_DB_READ (from '&debug=7' upward)
            if ($this->db_type == sql_db::POSTGRES) {
                if ($this->postgres_link == null) {
                    // false and not an empty array, because no row would look like a read without a result
                    log_err_msg($this->connection_lost_text($sql_name), $usr_msg);
                    $result = false;
                    // TODO Prio 2 try auto reconnect in 1, 2 4, 8, 16 ... and max 3600 sec
                } else {
                    try {
                        $exe_result = $this->exe($sql, $sql_name, $sql_array,
                            '', '', sys_log_levels::ERROR_ID, $debug_txt);
                        if ($fetch_all) {
                            if ($exe_result) {
                                while ($sql_row = pg_fetch_array($exe_result)) {
                                    $result[] = $this->pg_unpadded($exe_result, $sql_row);
                                }
                            }
                        } else {
                            $sql_row = pg_fetch_array($exe_result);
                            if ($sql_row !== false) {
                                $result = $this->pg_unpadded($exe_result, $sql_row);
                            }
                        }
                    } catch (Exception $e) {
                        $msg = 'Select';
                        $trace_link = log_fatal_reported($msg . log::MSG_ERR_USING . $sql . log::MSG_ERR_BECAUSE . $e->getMessage(), 'fetch');
                        $usr_msg->add_message_text($msg . log::MSG_ERR_INTERNAL . $trace_link);
                        $result = false;
                    }
                }
            } elseif ($this->db_type == sql_db::MYSQL) {
                if ($this->mysql == null) {
                    log_err_msg($this->connection_lost_text($sql_name), $usr_msg);
                    $result = false;
                    // TODO Prio 2 try auto reconnect in 1, 2 4, 8, 16 ... and max 3600 sec
                } else {
                    try {
                        $exe_result = $this->exe($sql, $sql_name, $sql_array, '', '', sys_log_levels::ERROR_ID, $debug_txt);
                        if ($exe_result instanceof mysqli_result) {
                            if ($fetch_all) {
                                while ($sql_row = mysqli_fetch_array($exe_result, MYSQLI_BOTH)) {
                                    $result[] = $sql_row;
                                }
                            } else {
                                // null if no row is found, which is an empty array like with postgres
                                $result = $exe_result->fetch_array(MYSQLI_BOTH) ?? [];
                            }
                        }
                    } catch (Exception $e) {
                        $msg = 'Select';
                        $trace_link = log_err_reported($msg . log::MSG_ERR_USING . $sql . log::MSG_ERR_BECAUSE . $e->getMessage());
                        $usr_msg->add_message_text($msg . log::MSG_ERR_INTERNAL . $trace_link);
                        $result = false;
                    }
                }
            } else {
                log_err_msg('Unknown database type "' . $this->db_type . '" when reading ' . $sql_name, $usr_msg);
                $result = false;
            }
        }
        $sys->times->switch();

        return $result;
    }

    /**
     * the error text of a read without connection with the functions that have called the read, because without a
     * connection the read is mostly a code path that should not read e.g. a mapper in a unit test on the dummy connection
     * @param string $sql_name the unique name of the sql statement e.g. word_by_name
     * @return string e.g. "... word_by_name called by word->load_by_name@expression.php:1155 < ..." with the file and
     *                line from which each function has been called, so that the reader is found without a debugger
     */
    private function connection_lost_text(string $sql_name): string
    {
        return self::MSG_CONNECTION_LOST . $sql_name . self::MSG_CALLED_BY . library::caller_chain(self::class);
    }

    /**
     * fetch the first row from an SQL database (either Postgres or MySQL at the moment)
     *
     * @param string $sql the sql statement to get the db row
     * @param user_message $msg to enrich with the messages that should be shown to the user
     * @param string $sql_name the unique name of the sql statement
     * @param array $sql_array the values used for the precompiled SQL statement
     * @param string $debug_txt a short description of this read shown at &debug=7 (DEBUG_LEVEL_DB_READ); empty means the read is not traced
     */
    private function fetch_first(
        string       $sql,
        user_message $msg,
        string       $sql_name = '',
        array        $sql_array = array(),
        string       $debug_txt = ''
    ): array|false|null
    {
        return $this->fetch($sql, $msg, $sql_name, $sql_array, false, $debug_txt);
    }

    /**
     * fetch the all value from an SQL database (either Postgres or MySQL at the moment)
     */
    private function fetch_all(
        string       $sql,
        user_message $msg,
        string       $sql_name = '',
        array        $sql_array = array(),
        string       $debug_txt = ''
    ): array|false
    {
        return $this->fetch($sql, $msg, $sql_name, $sql_array, true, $debug_txt);
    }

    private
    function debug_msg($sql, $type): void
    {
        global $debug;
        if ($debug > 20) {
            log_debug("sql_db->" . $type . " (" . $sql . ")");
        } elseif ($debug > 10) {
            log_debug("sql_db->" . $type . " (" . substr($sql, 0, 100) . " ... )");
        }
    }

    /**
     * returns all values of an SQL query in an array
     *
     * @param sql_par $qp the sql statement to get the db rows
     * @param string $debug_txt a short description of this read shown at &debug=7 (DEBUG_LEVEL_DB_READ); empty means the read is not traced
     * @return array|false the database rows or an empty array
     */
    function get(sql_par $qp, user_message $msg, string $debug_txt = ''): array|false
    {
        $this->debug_msg($qp->sql, 'get');
        return $this->fetch_all($qp->sql, $msg, $qp->name, $qp->par, $debug_txt);
    }

    /**
     * returns all values of an SQL query in an array
     * without using prepared for internal use only
     *
     * @param string $sql the sql statement to get the db rows
     * @param user_message $msg gets the error if the read fails e.g. because the connection is broken
     * @return array the database rows or an empty array if the read has failed
     */
    function get_internal(string $sql, user_message $msg): array
    {
        return $this->fetch_all($sql, $msg) ?: [];
    }

    /**
     * get only the first record from the database
     * based on a not prepared sql query
     * only for internal use where no parameter can be influenced by a user
     *
     * @param string $sql the sql statement to get the db row
     * @param user_message $msg to enrich the message object with the messages that should be shown to the user
     * @param string $debug_txt the text that should be shown in the debug message
     * @return array|false|null the database row, false if the read has failed or an empty array if no row is found
     */
    function get1_internal(
        string       $sql,
        user_message $msg,
        string       $debug_txt = ''
    ): array|false|null
    {
        $this->debug_msg($sql, 'get1');

        // optimise the sql statement
        $sql = trim($sql);
        if (!str_contains($sql, "LIMIT")) {
            if (str_ends_with($sql, ";")) {
                $sql = substr($sql, 0, -1) . " LIMIT 1;";
            } else {
                $sql = $sql . " LIMIT 1;";
            }
        }

        return $this->fetch_first($sql, $msg, '', array(), $debug_txt);
    }

    /**
     * get only the first record from the database
     *
     * @param sql_par $qp the sql query with the parameters for the call
     * @param user_message $msg with the user who has requested the value, because a missing entry is created with the default value
     * @param string $debug_txt the text that should be shown in the debug message
     * @return array|false|null the data array from the database or false the the access has failed or null if the result is empty
     */
    function get1(
        sql_par      $qp,
        user_message $msg,
        string       $debug_txt = ''
    ): array|false|null
    {
        $this->debug_msg($qp->sql, 'get1');

        // optimise the sql statement
        $sql = trim($qp->sql);
        if (!str_contains($sql, "LIMIT")) {
            if (str_ends_with($sql, ";")) {
                $sql = substr($sql, 0, -1) . " LIMIT 1;";
            } else {
                $sql = $sql . " LIMIT 1;";
            }
        }

        return $this->fetch_first($sql, $msg, $qp->name, $qp->par, $debug_txt);
    }

    /**
     * get only the first numeric value from the database
     * @param sql_par $qp the query parameters (sql statement, query name and parameters) that is expected to return just one number
     * @return int|null the integer number received from the database
     */
    function get1_int(sql_par $qp, user_message $msg): ?int
    {
        $result = null;
        $db_array = $this->get1($qp, $msg);
        // a failed read (false) is already reported on $msg and no row (null) has no number
        if (is_array($db_array) and count($db_array) > 0) {
            $result = $db_array[0];
        }
        return $result;
    }

    /**
     * TODO Prio 1 deprecate
     * similar to sql_db->get_value, but for two key fields
     */
    function get_value_2key($field_name, $id1_name, $id1, $id2_name, $id2)
    {
        $result = '';
        $msg = new user_message(); // not reported: a deprecated read, see the TODO above; a failure only goes to the log
        log_debug($field_name . ' from ' . $this->class . ' where ' . $id1_name . ' = ' . $id1 . ' and ' . $id2_name . ' = ' . $id2);

        $sql = "SELECT " . $this->name_sql_esc($field_name) .
            "     FROM " . $this->name_sql_esc($this->table);
        if ($this->db_type == self::POSTGRES) {
            $sql .= " WHERE " . $this->name_sql_esc($id1_name) . " = $1 " .
                "       AND " . $this->name_sql_esc($id2_name) . " = $2 LIMIT 1;";
        } elseif ($this->db_type == self::MYSQL) {
            $sql .= " WHERE " . $this->name_sql_esc($id1_name) . " = ? " .
                "       AND " . $this->name_sql_esc($id2_name) . " = ? LIMIT 1;";
        }
        $sql_name = 'get_' . $field_name . '_from_' . $this->table . '_where_' . $id1_name . '_and_' . $id2_name;
        $sql_array = array($id1, $id2);

        $sql_row = $this->fetch_first($sql, $msg, $sql_name, $sql_array);

        if ($sql_row != false) {
            if (count($sql_row) > 0) {
                $result = $sql_row[0];
            }
        }

        return $result;
    }

    /**
     * create the SQL where statement for a list of parameter for a prepared query
     *
     * @param array $fields of the field names as string
     * @param array $values of the values just to detect the type
     * @param bool $is_join_query to force using the table name prefix
     * @param bool $is_join_field to force using the link table prefix for the field name
     * @return string the SQL WHERE statement
     */
    function where_par(
        array $fields,
        array $values,
        bool  $is_join_query = false,
        bool  $is_join_field = false
    ): string
    {
        $result = '';
        if ($this->usr_query
            or $this->join <> ''
            or $this->join_type <> ''
            or $this->join2_type <> ''
            or $is_join_query) {
            if ($is_join_field) {
                $result .= sql_db::LNK_TBL . '.';
            } else {
                $result .= sql_db::STD_TBL . '.';
            }
        }
        if ($fields == null) {
            log_err('At least one field must be set to create an SQL WHERE statement');
        } else {
            $pos = 0;
            foreach ($fields as $field) {
                // assume an int value as parameter if not stated
                if (count($values) < $pos + 1) {
                    $this->add_par(sql_par_type::INT, $values[$pos]);
                } else {
                    if (gettype($values[$pos]) == 'integer') {
                        $this->add_par(sql_par_type::INT, $values[$pos]);
                    } elseif (gettype($values[$pos]) == 'string') {
                        $this->add_par(sql_par_type::TEXT, $values[$pos]);
                    } else {
                        log_err('Unknown value type of ' . $values[$pos] . ' when creating SQL WHERE statement');
                    }
                }
                if ($pos > 0) {
                    $result .= " AND ";
                }
                $result .= $field . " = " . $this->par_name();
                $pos++;
            }
        }
        return $result;
    }

    /**
     * set the where statement to select based on a none standard id field
     *
     * @param string $id_field_name name of the id field which is usually self::FLD_ID
     * @param int $id the unique object id
     * @param bool $is_join_query to force using the table name prefix
     * @return string the SQL WHERE statement
     */
    function set_where_id(string $id_field_name, int $id, bool $is_join_query = false): string
    {
        $this->where = ' WHERE ' . $this->where_par(array($id_field_name), array($id), $is_join_query);
        return $this->where;
    }

    /**
     * set the user sandbox name where statement
     * the type must have been already set e.g. to 'source'
     */
    function set_where_name(string $name = '', string $name_field = ''): string
    {
        $result = '';

        if ($name <> '' and !is_null($this->usr_id)) {
            /*
             * because the object name can be user-specific,
             * don't use the standard name for the selection e.g. s.view_name
             * use instead the user-specific name e.g. view_name
             */
            $this->add_par(sql_par_type::TEXT, $name);
            if ($this->usr_query or $this->join <> '') {
                $result .= '(' . sql_db::USR_TBL . '.';
                $result .= $name_field . " = " . $this->par_name();
                $result .= ' OR (' . sql_db::STD_TBL . '.';
                if (SQL_DB_TYPE != sql_db::POSTGRES) {
                    $this->add_par(sql_par_type::TEXT, $name);
                }
                $result .= $name_field . " = " . $this->par_name();
                $result .= ' AND ' . sql_db::USR_TBL . '.';
                $result .= $name_field . " IS NULL))";
            } else {
                $result .= $name_field . " = " . $this->par_name();
            }
        }
        if ($this->usr_only_query) {
            if (!$this->all_query) {
                $this->add_par(sql_par_type::INT, $this->usr_view_id);
                $result .= ' AND ' . user_db::FLD_ID . ' = ' . $this->par_name();
            }
        }

        if ($result == '') {
            log_err('Internal error: to find a ' . $this->class . ' either the id, name or code_id must be set', 'sql->set_where');
        } else {
            $this->where = ' WHERE ' . $result;
        }

        return $result;
    }

    /**
     * set the SQL WHERE statement for link tables
     * if $id_from or $id_to is null all links to the other side are selected
     *    e.g. if for formula_links just the phrase id is set, all formulas linked to the given phrase are returned
     * TODO Prio 2 allow also to retrieve a list of linked objects
     * TODO Prio 2 get the user-specific list of linked objects
     * TODO Prio 1 use always parameterized values
     */
    function set_where_link_no_fld(int $id = 0, int $id_from = 0, int $id_to = 0, int $id_type = 0): string
    {
        $result = '';

        // select one link by the prime id
        if ($id <> 0) {
            if ($this->usr_query or $this->join <> '') {
                $result .= sql_db::STD_TBL . '.';
            }
            $this->add_par(sql_par_type::INT, $id);
            $result .= $this->id_field . " = " . $this->par_name();
            // select one link by the from and to id
        } elseif ($id_from <> 0 and $id_to <> 0) {
            if ($this->id_from_field == '' or $this->id_to_field == '') {
                log_err('Internal error: to find a ' . $this->class . ' the link fields must be defined', 'sql->set_where_link_no_fld');
            } else {
                if ($this->usr_query or $this->join <> '') {
                    $result .= sql_db::STD_TBL . '.';
                }
                $this->add_par(sql_par_type::INT, $id_from);
                $result .= $this->id_from_field . " = " . $this->par_name() . " AND ";
                if ($this->usr_query or $this->join <> '') {
                    $result .= sql_db::STD_TBL . '.';
                }
                $this->add_par(sql_par_type::INT, $id_to);
                $result .= $this->id_to_field . " = " . $this->par_name();
                if ($id_type <> 0) {
                    if ($this->id_link_field == '') {
                        log_err('Internal error: to find a ' . $this->class . ' the link type field must be defined', 'sql->set_where_link_no_fld');
                    } else {
                        $result .= ' AND ';
                        if ($this->usr_query or $this->join <> '') {
                            $result .= sql_db::STD_TBL . '.';
                        }
                        $this->add_par(sql_par_type::INT, $id_type);
                        $result .= $this->id_link_field . " = " . $this->par_name();
                    }

                }
            }
        } elseif ($id_from <> 0) {
            if ($this->id_from_field == '') {
                log_err('Internal error: to find a ' . $this->class . ' the from field must be defined', 'sql->set_where_link_no_fld');
            } else {
                if ($this->usr_query or $this->join <> '') {
                    $result .= sql_db::STD_TBL . '.';
                }
                $this->add_par(sql_par_type::INT, $id_from);
                $result .= $this->id_from_field . ' = ' . $this->par_name();
            }
        } elseif ($id_to <> 0) {
            if ($this->id_to_field == '') {
                log_err('Internal error: to find a ' . $this->class . ' the to field must be defined', 'sql->set_where_link_no_fld');
            } else {
                if ($this->usr_query or $this->join <> '') {
                    $result .= sql_db::STD_TBL . '.';
                }
                $this->add_par(sql_par_type::INT, $id_to);
                $result .= $this->id_to_field . ' = ' . $this->par_name();
            }
        } else {
            log_err('Internal error: to find a ' . $this->class . ' the a field must be defined', 'sql->set_where_link_no_fld');
        }

        if ($result == '') {
            log_err('Internal error: to find a ' . $this->class . ' either the id or the from and to id must be set', 'sql->set_where_link_no_fld');
        } else {
            $this->where = ' WHERE ' . $result;
        }

        return $result;
    }

    /**
     * set the standard where statement to select either by id or name or code_id
     * the type must have been already set e.g. to 'source'
     * TODO Prio 2 check why the request user must be set to search by code_id ?
     * TODO Prio 2 check if test for positive and negative id values is needed; because phrases can have a negative id ?
     */
    function set_where_std($id, $name = '', $code_id = ''): string
    {
        $result = '';

        if ($id <> 0) {
            if ($this->usr_query
                or $this->join <> ''
                or $this->join_type <> ''
                or $this->join2_type <> '') {
                $result .= sql_db::STD_TBL . '.';
            }
            $this->add_par(sql_par_type::INT, $id);
            $result .= $this->id_field . " = " . $this->par_name();
        } elseif ($code_id <> '' and !is_null($this->usr_id)) {
            if ($this->usr_query or $this->join <> '') {
                $result .= sql_db::STD_TBL . '.';
            }
            $this->add_par(sql_par_type::TEXT, $code_id);
            $result .= fields::FLD_CODE_ID . " = " . $this->par_name();
            if ($this->db_type == sql_db::POSTGRES) {
                $result .= ' AND ';
                if ($this->usr_query or $this->join <> '') {
                    $result .= sql_db::STD_TBL . '.';
                }
                $result .= fields::FLD_CODE_ID . ' IS NOT NULL';
            }
        } elseif ($name <> '' and !is_null($this->usr_id)) {
            $result .= $this->set_where_name($name, $this->name_field);
        }
        if ($this->usr_only_query) {
            if (!$this->all_query) {
                $this->add_par(sql_par_type::INT, $this->usr_view_id);
                $result .= ' AND ' . user_db::FLD_ID . ' = ' . $this->par_name();
            }
        }

        if ($result == '') {
            log_err('Internal error: to find a ' . $this->class . ' either the id, name or code_id must be set', 'sql->set_where');
        } else {
            $this->where = ' WHERE ' . $result;
        }

        return $result;
    }

    /**
     * set the where statement based on the parameter set until now
     * @param array $id_fields the name of the primary id field that should be used or the list of link fields
     * @return void
     */
    private
    function set_where(array $id_fields): void
    {
        $open_or_flf_lst = false;
        // if nothing is defined assume to load the row by the main if
        if ($this->where == '') {
            if (count($this->par_types) > 0) {
                if (count($this->par_types) <> count($this->par_named)) {
                    log_err('Number of parameter types does not match the number of name parameter indicators');
                }
                if (count($this->par_types) <> count($this->par_use_link)) {
                    log_err('Number of parameter types does not match the number of link usage indicators');
                }
                $i = 0; // the position in the SQL parameter array
                $used_fields = 0; // the position of the fields used in the where statement
                foreach ($this->par_types as $par_type) {
                    // set the closing bracket around a or field list if needed
                    if ($open_or_flf_lst) {
                        if (!($par_type == sql_par_type::TEXT_OR
                            or $par_type == sql_par_type::INT_LIST_OR)) {
                            $this->where .= ' ) ';
                            $open_or_flf_lst = false;
                        }
                    }
                    if ($this->par_named[$i] == false) {
                        // start with the where statement
                        if ($this->where == '') {
                            $this->where = ' WHERE ';
                        } else {
                            if ($par_type == sql_par_type::TEXT_OR
                                or $par_type == sql_par_type::INT_LIST_OR) {
                                $this->where .= ' OR ';
                            } else {
                                $this->where .= ' AND ';
                            }
                        }
                        // set the opening bracket around a or field list if needed
                        if ($par_type == sql_par_type::TEXT_OR
                            or $par_type == sql_par_type::INT_LIST_OR) {
                            if (!$open_or_flf_lst) {
                                $this->where .= ' ( ';
                                $open_or_flf_lst = true;
                            }
                        }
                        // add the table
                        if ($this->usr_query
                            or $this->join <> ''
                            or $this->join_type <> ''
                            or $this->join2_type <> '') {
                            if ($this->par_use_link[$i]) {
                                $this->where .= sql_db::LNK_TBL . '.';
                            } else {
                                $this->where .= sql_db::STD_TBL . '.';
                            }
                        }
                        // add the field name
                        if ($par_type == sql_par_type::INT_LIST
                            or $par_type == sql_par_type::INT_LIST_OR
                            or $par_type == sql_par_type::TEXT_LIST) {
                            if ($this->db_type == sql_db::POSTGRES) {
                                $this->where .= $id_fields[$used_fields] . ' = ANY (' . $this->par_name($i + 1) . ')';
                            } else {
                                $this->where .= $id_fields[$used_fields] . ' IN (' . $this->par_name($i + 1) . ')';
                            }
                        } else {
                            if ($par_type == sql_par_type::LIKE_R
                                or $par_type == sql_par_type::LIKE_L
                                or $par_type == sql_par_type::LIKE
                                or $par_type == sql_par_type::LIKE_OR) {
                                $this->where .= $id_fields[$used_fields] . ' like ' . $this->par_name($i + 1);
                            } elseif ($par_type == sql_par_type::LIKE_KEY
                                or $par_type == sql_par_type::LIKE_KEY_OR) {
                                // the alpha_num key of a phrase must match the case (see sql_par_type::LIKE_KEY)
                                $this->where .= $this->sql_creator()->key_match($id_fields[$used_fields], $this->par_name($i + 1));
                            } else {
                                if ($par_type == sql_par_type::CONST) {
                                    $this->where .= $this->par_value($i + 1);
                                } else {
                                    if ($par_type == sql_par_type::INT_NOT) {
                                        $this->where .= $id_fields[$used_fields] . ' <> ' . $this->par_name($i + 1);
                                    } else {
                                        $this->where .= $id_fields[$used_fields] . ' = ' . $this->par_name($i + 1);
                                    }
                                }
                            }
                        }

                        if ($par_type == sql_par_type::TEXT or $par_type == sql_par_type::KEY_512) {
                            if ($id_fields[$used_fields] == fields::FLD_CODE_ID) {
                                if ($this->db_type == sql_db::POSTGRES) {
                                    $this->where .= ' AND ';
                                    if ($this->usr_query or $this->join <> '') {
                                        $this->where .= sql_db::STD_TBL . '.';
                                    }
                                    $this->where .= fields::FLD_CODE_ID . ' IS NOT NULL';
                                }
                            }
                        }

                        $used_fields++;
                    }
                    $i++;
                }
                // close any open brackets
                if ($open_or_flf_lst) {
                    $this->where .= ' ) ';
                }

            }
        }
    }

    /**
     * get the where statement supposed to be used for the next query creation
     * mainly used to test if the search has valid parameters
     */
    function get_where(): string
    {
        return $this->where;
    }

    /**
     * set the where statement for a later call of the select function
     * mainly used to overwrite the for special cases, where the set_where function cannot be used
     * TODO Prio 1 prevent code injections e.g. by using only predefined queries
     */
    function set_where_text($where_text): void
    {
        if ($where_text != '') {
            $this->where = ' WHERE ' . $where_text;
        }
    }

    /**
     * set the order SQL statement based on the given field name
     * @param string $order_field the name of the order field
     * @param string $direction the SQL direction name (ASC or DESC)
     * @param string $table_prefix
     */
    function set_order(string $order_field, string $direction = '', string $table_prefix = ''): void
    {
        if ($direction <> sql::ORDER_DESC) {
            $direction = '';
        }
        if ($table_prefix == '') {
            if ($this->usr_query
                or $this->join <> ''
                or $this->join_type <> ''
                or $this->join2_type <> '') {
                $table_prefix .= self::STD_TBL . '.';
            }
        } else {
            $table_prefix .= '.';
        }

        $this->set_order_text(trim($table_prefix . $order_field . ' ' . $direction));
        if ($this->all_query) {
            $this->order .= ', ' . $table_prefix . user_db::FLD_ID;
        }
    }

    /**
     * set the order SQL statement
     */
    function set_order_text(string $order_text): void
    {
        $this->order = ' ORDER BY ' . $order_text;
    }

    /**
     * set the parameter for paged results
     * @param int $limit
     * @param int $page
     * @return void
     */
    function set_page_par(int $limit = 0, int $page = 0): void
    {
        // set default values
        if ($page < 0) {
            $page = 0;
        }
        if ($limit == 0) {
            $limit = sql_db::ROW_LIMIT;
        } else {
            if ($limit <= 0) {
                $limit = sql_db::ROW_LIMIT;
            }
        }

        $this->add_par(sql_par_type::INT, $limit);
        $this->page = ' LIMIT ' . $this->par_name();
        if ($page > 0) {
            $this->add_par(sql_par_type::INT, $page * $limit);
            $this->page .= ' OFFSET ' . $this->par_name();
        }
    }

    /**
     * create the "JOIN" SQL statement based on the joined user fields
     */
    private
    function set_user_join(): void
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
                            $join_link .= ' AND ';
                        }
                        $join_link .= sql_db::STD_TBL . '.' . $id_fld . ' = ' . sql_db::USR_TBL . '.' . $id_fld;
                    }
                    $this->join .= $join_link;
                } else {
                    $this->join .= ' ON ' . sql_db::STD_TBL . '.' . $this->id_field . ' = ' . sql_db::USR_TBL . '.' . $this->id_field;
                }
                if (!$this->all_query) {
                    $this->join .= ' AND ' . sql_db::USR_TBL . '.' . user_db::FLD_ID . ' = ';
                    if ($this->query_name == '') {
                        $this->join .= $this->usr_view_id;
                    } else {
                        $this->add_par(sql_par_type::INT, $this->usr_id);
                        $this->join_usr_par_name = $this->par_name();
                        $this->join .= $this->join_usr_par_name;
                    }
                }
                // the other rows of a user are the translations of the texts (see sql_creator::set_user_join)
                if ($this->sql_creator()->has_language_key($this->class)) {
                    $this->join .= ' AND ' . sql_db::USR_TBL . '.' . language::FLD_ID . ' = ' . languages::DEFAULT_ID;
                }
                $this->join_usr_added = true;
            }
        }
    }

    /**
     * create the "FROM" SQL statement based on the type
     */
    private
    function set_from(): void
    {
        if ($this->join_type <> '') {
            $join_table_name = $this->name_sql_esc($this->get_table_name($this->join_type));
            $join_id_field = $this->name_sql_esc($this->get_id_field_name($this->join_type));
            if ($this->join_field == '') {
                $join_from_id_field = $join_id_field;
            } else {
                $join_from_id_field = $this->join_field;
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
                    $field_count_sql .= 'count(' . sql_db::LNK_TBL . '.' . $field_name . ') AS ' . $field_name_as;
                    $field_order_sql .= $field_name_as;
                }
                if (count($this->join_usr_count_field_lst) > 0) {
                    $this->from .= ' FROM ' . $this->name_sql_esc($this->table) . ' ' . sql_db::STD_TBL;
                    $this->from .= ' LEFT JOIN ' . sql_db::TBL_USER_PREFIX . $join_table_name . ' ' . sql_db::LNK_TBL;
                    $this->from .= ' ON ' . sql_db::LNK_TBL . '.' . $join_from_id_field . ' = ' . sql_db::STD_TBL . '.' . $join_id_field;
                    // a user has one row per language, so only the rows of the default language are counted
                    // (see set_user_join)
                    if ($this->join_usr_count_lan) {
                        $this->from .= ' ' . sql::AND . ' ' . sql_db::LNK_TBL . '.' . language::FLD_ID . ' = ' . languages::DEFAULT_ID;
                    }
                    $this->add_par(sql_par_type::INT, $this->join_usr_count_id);
                    $this->from .= ' WHERE ' . sql_db::STD_TBL . '.' . $join_from_id_field . ' = ' . $this->par_name() . ' ';
                    $this->from .= ' GROUP BY ' . $this->fields . ' ';
                    $this->from .= ' ) AS ' . sql_db::STD_TBL;
                    $this->order = ' ORDER BY ' . $field_order_sql . ' DESC';
                } else {
                    $this->from = ' FROM ( SELECT ' . $this->name_sql_esc($this->table);
                    $this->from .= ' LEFT JOIN ' . $join_table_name . ' ' . sql_db::LNK_TBL;
                    $this->from .= ' ON ' . sql_db::STD_TBL . '.' . $join_from_id_field . ' = ' . sql_db::LNK_TBL . '.' . $join_id_field;
                    $this->add_par(sql_par_type::INT, $this->join_usr_count_id);
                    $this->from .= ' WHERE ' . sql_db::STD_TBL . '.' . $join_from_id_field . ' = ' . $this->par_name() . ' ';
                    $this->from .= ' GROUP BY ' . $field_sql . ' ';
                    $this->from .= ' ) AS c1';
                    $this->order = $field_order_sql . ' DESC';
                }
            } else {
                $this->join .= ' LEFT JOIN ' . $join_table_name . ' ' . sql_db::LNK_TBL;
                $this->join .= ' ON ' . sql_db::STD_TBL . '.' . $join_from_id_field . ' = ' . sql_db::LNK_TBL . '.' . $join_id_field;
                if ($this->usr_query and $this->join_usr_query) {
                    $this->join .= ' LEFT JOIN ' . sql_db::TBL_USER_PREFIX . $join_table_name . ' ' . sql_db::ULK_TBL;
                    $this->join .= ' ON ' . sql_db::LNK_TBL . '.' . $join_id_field . ' = ' . sql_db::ULK_TBL . '.' . $join_id_field;
                    if (!$this->all_query) {
                        $this->join .= ' AND ' . sql_db::ULK_TBL . '.' . user_db::FLD_ID . ' = ';
                        if ($this->query_name == '') {
                            $this->join .= $this->usr_view_id;
                        } else {
                            // for MySQL the parameter needs to be repeated
                            if ($this->db_type == self::MYSQL) {
                                $this->add_par(sql_par_type::INT, $this->usr_id, true);
                            }
                            $this->join .= $this->join_usr_par_name;
                        }
                    }
                }
                if ($this->join_select_field != '') {
                    if ($this->where == '') {
                        $this->where = ' WHERE ';
                    } else {
                        $this->where .= ' AND ';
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
            if ($this->usr_query and $this->join2_usr_query) {
                $this->join .= ' LEFT JOIN ' . sql_db::TBL_USER_PREFIX . $join2_table_name . ' ' . sql_db::ULK2_TBL;
                $this->join .= ' ON ' . sql_db::LNK2_TBL . '.' . $join2_id_field . ' = ' . sql_db::ULK2_TBL . '.' . $join2_id_field;
                if (!$this->all_query) {
                    $this->join .= ' AND ' . sql_db::ULK2_TBL . '.' . user_db::FLD_ID . ' = ';
                    if ($this->query_name == '') {
                        $this->join .= $this->usr_view_id;
                    } else {
                        // for MySQL the parameter needs to be repeated
                        if ($this->db_type == self::MYSQL) {
                            $this->add_par(sql_par_type::INT, $this->usr_id, true);
                        }
                        $this->join .= $this->join_usr_par_name;
                    }
                }
            }
            if ($this->join2_select_field != '') {
                if ($this->where == '') {
                    $this->where = ' WHERE ';
                } else {
                    $this->where .= ' AND ';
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
            if ($this->usr_query and $this->join3_usr_query) {
                $this->join .= ' LEFT JOIN ' . sql_db::TBL_USER_PREFIX . $join3_table_name . ' ' . sql_db::ULK3_TBL;
                $this->join .= ' ON ' . sql_db::LNK3_TBL . '.' . $join3_id_field . ' = ' . sql_db::ULK3_TBL . '.' . $join3_id_field;
                if (!$this->all_query) {
                    $this->join .= ' AND ' . sql_db::ULK3_TBL . '.' . user_db::FLD_ID . ' = ';
                    if ($this->query_name == '') {
                        $this->join .= $this->usr_view_id;
                    } else {
                        // for MySQL the parameter needs to be repeated
                        if ($this->db_type == self::MYSQL) {
                            $this->add_par(sql_par_type::INT, $this->usr_id, true);
                        }
                        $this->join .= $this->join_usr_par_name;
                    }
                }
            }
            if ($this->join3_select_field != '') {
                if ($this->where == '') {
                    $this->where = ' WHERE ';
                } else {
                    $this->where .= ' AND ';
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
            if ($this->usr_query and $this->join4_usr_query) {
                $this->join .= ' LEFT JOIN ' . sql_db::TBL_USER_PREFIX . $join4_table_name . ' ' . sql_db::ULK4_TBL;
                $this->join .= ' ON ' . sql_db::LNK4_TBL . '.' . $join4_id_field . ' = ' . sql_db::ULK4_TBL . '.' . $join4_id_field;
                if (!$this->all_query) {
                    $this->join .= ' AND ' . sql_db::ULK4_TBL . '.' . user_db::FLD_ID . ' = ';
                    if ($this->query_name == '') {
                        $this->join .= $this->usr_view_id;
                    } else {
                        // for MySQL the parameter needs to be repeated
                        if ($this->db_type == self::MYSQL) {
                            $this->add_par(sql_par_type::INT, $this->usr_id, true);
                        }
                        $this->join .= $this->join_usr_par_name;
                    }
                }
            }
            if ($this->join4_select_field != '') {
                if ($this->where == '') {
                    $this->where = ' WHERE ';
                } else {
                    $this->where .= ' AND ';
                }
                $this->add_par(sql_par_type::INT, $this->join4_select_id);
                $this->where .= sql_db::LNK4_TBL . '.' . $this->join4_select_field . ' = ' . $this->par_name();
            }
        }
        if ($this->from == '') {
            $this->from = ' FROM ' . $this->name_sql_esc($this->table);
            if ($this->join <> '') {
                $this->from .= ' ' . sql_db::STD_TBL;
            }
        }
    }

    /**
     * @return array with the parameter values in the same order as the given SQL parameter placeholders
     */
    function get_par(): array
    {
        $used_par_values = [];
        $i = 0; // the position in the SQL parameter array
        foreach ($this->par_types as $par_type) {
            if ($par_type != sql_par_type::CONST) {
                $used_par_values[] = $this->par_value($i + 1);;
            }
            $i++;
        }
        return $used_par_values;
    }

    /**
     * create a SQL select statement for the connected database
     * and select the standard and the user sandbox rows
     * @return string the created SQL statement in the previous set dialect
     */
    function select_all(): string
    {
        return $this->select_by(array($this->id_field));
    }

    /**
     * create a SQL select statement for the connected database
     * and select by the default id field
     * @param bool $has_id to be able to create also SQL statements for tables that does not have a single unique key
     * @return string the created SQL statement in the previous set dialect
     */
    function select_by_set_id(bool $has_id = true): string
    {
        return $this->select_by(array($this->id_field), $has_id);
    }

    /**
     * create a SQL select statement for the connected database
     * and force to use the code id instead of the id
     * @param bool $has_id to be able to create also SQL statements for tables that does not have a single unique key
     * @return string the created SQL statement in the previous set dialect
     */
    function select_by_code_id(bool $has_id = true): string
    {
        return $this->select_by(array(fields::FLD_CODE_ID), $has_id);
    }

    /**
     * create a SQL select statement for the connected database and force to use the ids of the linked objects instead of the id
     * and select by a given field
     * @param bool $has_id to be able to create also SQL statements for tables that does not have a single unique key
     * @return string the created SQL statement in the previous set dialect
     */
    function select_by_field(string $id_field, bool $has_id = true): string
    {
        return $this->select_by(array($id_field), $has_id);
    }

    /**
     * create a SQL select statement for the connected database and force to use the ids of the linked objects instead of the id
     * and select by a list of given fields
     * @param bool $has_id to be able to create also SQL statements for tables that does not have a single unique key
     * @return string the created SQL statement in the previous set dialect
     */
    function select_by_field_list(array $id_fields, bool $has_id = true): string
    {
        return $this->select_by($id_fields, $has_id);
    }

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

        $this->set_field_statement(true);
        $this->set_from();
        $id_fld = $this->id_field;
        if ($owner_id > 0) {
            $this->set_where(array($this->id_field, user_db::FLD_ID));
        } else {
            $this->set_where(array($this->id_field));
        }

        // create a prepare SQL statement if possible
        $sql = $this->prepare_sql();

        $sql .= $this->fields . $this->from . $this->where . $this->order . $this->page;

        return $this->end_sql($sql);
    }

    /**
     * init the sql statement to get the users that has changed to value or result object
     * replaces the standard sql db function
     *
     * @return string the SQL statement to for the user-specific data
     */
    function select_value_by_id_not_owner(int $id, ?int $owner_id = 0): string
    {
        $this->add_par(sql_par_type::INT, $id);
        if ($owner_id > 0) {
            $this->add_par(sql_par_type::INT_NOT, $owner_id);
        }
        $this->add_par(sql_par_type::CONST, '(excluded <> 1 OR excluded is NULL)');

        $this->set_field_statement(true);
        $this->set_from();
        if ($owner_id > 0) {
            $this->set_where(array($this->id_field, user_db::FLD_ID));
        } else {
            $this->set_where(array($this->id_field));
        }

        // create a prepare SQL statement if possible
        $sql = $this->prepare_sql();

        $sql .= $this->fields . $this->from . $this->where . $this->order . $this->page;

        return $this->end_sql($sql);
    }

    /*
    function select_union(array $db_cons): string
    {
        // create a prepare SQL statement if possible
        $sql = '';

        $fields_common = [];
        foreach ($db_cons as $db_con) {
            if ($sql != '') {
                $sql .= ' UNION ( ';
            }
            $sql .= $db_con->prepare_sql();
            $sql .= ' ) ';
        }

        return $this->end_sql($sql);
    }
    */

    /**
     * create the SQL parameters to count the number of rows related to a database table type
     * @return ?int the number of rows or null if something went wrong
     */
    function count(string $class, user_message $msg, string $id_fld = ''): ?int
    {
        $sc = $this->sql_creator();
        if ($class != '') {
            $sc->set_class($class);
        }
        return $this->get1_int($sc->count_qp('', $id_fld), $msg);
    }

    /**
     * convert the parameter type list to make valid for postgres
     * TODO Prio 2 deprecate and use a function of the sql object instead
     *
     * @return array with the postgres parameter types
     */
    private
    function par_types_to_postgres(): array
    {
        $in_types = $this->par_types;
        $result = array();
        foreach ($in_types as $type) {
            switch ($type) {
                case sql_par_type::INT_LIST:
                case sql_par_type::INT_LIST_OR:
                    $result[] = 'bigint[]';
                    break;
                case sql_par_type::INT:
                case sql_par_type::INT_OR:
                case sql_par_type::INT_NOT:
                    $result[] = 'bigint';
                    break;
                case sql_par_type::INT_SMALL:
                    $result[] = 'smallint';
                    break;
                case sql_par_type::TEXT_LIST:
                    $result[] = 'text[]';
                    break;
                case sql_par_type::LIKE_R:
                case sql_par_type::LIKE_L:
                case sql_par_type::LIKE:
                case sql_par_type::LIKE_OR:
                case sql_par_type::TEXT_OR:
                    $result[] = 'text';
                    break;
                case sql_par_type::CONST:
                    break;
                default:
                    $result[] = $type->value;
            }
        }
        return $result;
    }

    /**
     * TODO Prio 2 deprecate and replace by sql creator function
     * @return string with the SQL prepare statement for the current query
     */
    private
    function prepare_sql(): string
    {
        $sql = '';
        if (count($this->par_types) > 0) {
            if ($this->db_type == sql_db::POSTGRES) {
                $par_types = $this->par_types_to_postgres();
                $sql = sql::PREPARE . ' ' . $this->query_name . ' (' . implode(', ', $par_types) . ') AS SELECT';
            } elseif ($this->db_type == sql_db::MYSQL) {
                $sql = sql::PREPARE . ' ' . $this->query_name . " FROM '" . sql::SELECT;
                $this->end = "';";
            } else {
                log_err('Prepare SQL not yet defined for SQL dialect ' . $this->db_type);
            }
        } else {
            log_err('Query name is given, but parameters types are missing for ' . $this->query_name);
        }
        return $sql;
    }

    /**
     * @return string with the SQL closing statement for the current query
     */
    private
    function end_sql(string $sql): string
    {
        if ($this->end == '') {
            $this->end = ';';
        }
        if (substr($sql, -1) != ";") {
            $sql .= $this->end;
        }
        return $sql;
    }

    /**
     * create a SQL select statement for the connected database
     * @param array $id_fields the name of the primary id field that should be used or the list of link fields
     * @param bool $has_id to be able to create also SQL statements for tables that does not have a single unique key
     * @return string the created SQL statement in the previous set dialect
     */
    private
    function select_by(array $id_fields = [], bool $has_id = true): string
    {
        $sql = '';
        $sql_end = ';';

        $this->set_field_statement($has_id);
        $this->set_from();
        $this->set_where($id_fields);

        // create a prepare SQL statement if possible
        if ($this->query_name != '') {
            $sql = $this->prepare_sql();
        } else {
            $sql = sql::SELECT;
            //log_info('SQL statement ' . $sql . $this->fields . $this->from . $this->join . $this->where . ' is not yet named, please consider using a prepared SQL statement');
        }

        $sql .= $this->fields . $this->from . $this->join . $this->where . $this->order . $this->page;

        return $this->end_sql($sql);
    }

    /**
     * @return sql_par the SQL statement to find user sandbox objects where the owner is not set
     */
    function missing_owner_sql(): sql_par
    {
        $qp = new sql_par('missing_owner');
        $qp->name .= $this->table;
        $this->set_name($qp->name);
        $this->set_usr($this->usr_id);
        $this->set_id_field();
        $qp->sql = "SELECT " . $this->id_field . " AS id
                      FROM " . $this->name_sql_esc($this->table) . "
                     WHERE user_id IS NULL;";

        return $qp;
    }

    /**
     * @return array all database ids, where the owner is not yet set
     */
    function missing_owner(user_message $msg): array
    {
        global $debug;
        log_debug("sql_db->missing_owner (" . $this->class . ")");
        $qp = $this->missing_owner_sql();
        return $this->get($qp, $msg);
    }

    /**
     * return all database ids, where the owner is not yet set
     */
    function set_default_owner(user_message $msg): bool
    {
        global $sys;

        log_debug("sql_db->set_default_owner (" . $this->class . ")");
        $result = true;

        // get the system user id
        $sys_usr = new user();
        $sys_usr->load_by_name(users::SYSTEM_NAME, $msg);

        if ($sys_usr->id <= 0) {
            log_err('Cannot load system used in set_default_owner');
            $result = false;
        } else {
            $sql = "UPDATE " . $this->name_sql_esc($this->table) . "
               SET user_id = " . $sys_usr->id . "
             WHERE user_id IS NULL;";

            //return $this->exe($sql, 'user_default', array());
            $sys->times->switch(system_time_type::DB_WRITE);
            try {
                $sql_result = $this->exe($sql, '', array());
                if (!$sql_result) {
                    $result = false;
                } else {
                    $result = true;
                }
            } catch (Exception $e) {
                $msg = 'Select';
                log_err($msg . log::MSG_ERR_USING . $sql . log::MSG_ERR_BECAUSE . $e->getMessage());
                $result = false;
            }
            $sys->times->switch();
        }

        return $result;
    }

    /*
      technical function to finally update data in the MySQL database
    */

    /**
     * execute an insert sql statement
     * and return a message to the user if something has gone wrong
     * and a suggested solution to fix the issue
     * and alternative solution if possible
     * or the id of the created database row if successful
     *
     * @param sql_par $qp the sql statement with the name of the prepare query and parameter for this execution
     * @param string $description for the user to identify the statement
     * @param sql_message $sql_msg to collect the sql results e.g. the database ids
     * @param user_message $msg to collect the error messages for the user and the suggested solutions
     * @param bool $usr_tbl true if a row in the user table is added which implies that no new id is returned
     * @param bool $is_val if true, the row to be added to the database is a value, result or group and is using the group id, so no database id needs to be returned
     * @return true if the database has been updated
     */
    function insert(
        sql_par      $qp,
        string       $description,
        user_message $msg,
        sql_message  $sql_msg = new sql_message(),
        bool         $usr_tbl = false,
        bool         $is_val = false
    ): bool
    {
        global $sys;

        $sys->times->switch_write($qp->name, $qp->status);
        // exe traces the write at url_var::DEBUG_LEVEL_DB_WRITE (from '&debug=6' upward) using this description
        $err_msg = 'Insert of ' . $description . ' failed.';
        try {
            $sql_result = $this->exe($qp->sql, $qp->name, $qp->par, $qp->call_sql, $qp->call_name,
                sys_log_levels::ERROR_ID, $description);
            $db_id = 0;
            if ($this->db_type == sql_db::POSTGRES) {
                $sql_error = pg_result_error($sql_result);
                if ($sql_error != '') {
                    log_err_reported($sql_error . ' while executing ' . $qp->sql);
                    $msg->add_message_text($err_msg);
                } else {
                    if (!$usr_tbl) {
                        $db_id = $this->pg_unpadded($sql_result, pg_fetch_array($sql_result))[0];
                    }
                }
            } else {
                if (!$usr_tbl) {
                    if ($sql_result instanceof mysqli_result) {
                        $row = mysqli_fetch_array($sql_result, MYSQLI_BOTH);
                        $db_id = is_array($row) ? ($row[0] ?? 0) : 0;
                    } elseif ($sql_result === true) {
                        $db_id = mysqli_insert_id($this->mysql);
                    }
                }
            }
            if (!$usr_tbl) {

                if ($db_id == 0 or $db_id == '') {
                    if (!$is_val) {
                        log_err_reported($err_msg);
                        $msg->add_message_text($err_msg);
                    }
                } else {
                    // TODO Prio 1 deprecate
                    $msg->set_db_row_id($db_id);
                    $sql_msg->set_db_row_id($db_id);
                }
            }
        } catch (Exception $e) {
            $trace_link = log_err_reported($err_msg . log::MSG_ERR_USING . $qp->sql . log::MSG_ERR_BECAUSE . $e->getMessage());
            $msg->add_message_text($trace_link);
        }
        $sys->times->switch();

        return $msg->is_ok();
    }

    /**
     * execute an update sql statement
     * and return a message to the user if something has gone wrong
     * and a suggested solution to fix the issue
     * and alternative solution if possible
     * or true if successful
     *
     * @param sql_par $qp the sql statement with the name of the prepare query and parameter for this execution
     * @param string $description for the user to identify the statement
     * @param user_message $msg to collect the error messages for the user and the suggested solutions
     * @return bool true if the database has been updated
     */
    function update(sql_par $qp, string $description, user_message $msg): bool
    {
        global $sys;

        $sys->times->switch_write($qp->name);
        // exe traces the write at url_var::DEBUG_LEVEL_DB_WRITE (from '&debug=6' upward) using this description
        $err_msg = 'Update of ' . $description . ' failed';
        try {
            $sql_result = $this->exe($qp->sql, $qp->name, $qp->par, $qp->call_sql, $qp->call_name,
                sys_log_levels::ERROR_ID, $description);
            if ($this->db_type == sql_db::POSTGRES) {
                $sql_error = pg_result_error($sql_result);
                if ($sql_error != '') {
                    $err_msg .= ' due to ' . $sql_error;
                    log_err_reported($err_msg);
                    $msg->add_message_text($err_msg);
                }
            }
        } catch (Exception $e) {
            $trace_link = log_err_reported($err_msg . log::MSG_ERR_USING . $qp->sql . log::MSG_ERR_BECAUSE . $e->getMessage());
            $msg->add_message_text($trace_link);
        }
        $sys->times->switch();

        return $msg->is_ok();
    }

    /**
     * execute a delete sql statement
     * and return a message to the user if something has gone wrong
     * and a suggested solution to fix the issue
     * and alternative solution if possible
     * or the true if successful
     *
     * @param sql_par $qp the sql statement with the name of the prepare query and parameter for this execution
     * @param string $description for the user to identify the statement
     * @param user_message $msg to collect the error messages for the user and the suggested solutions
     * @return bool
     */
    function delete(
        sql_par $qp,
        string $description,
        user_message $msg
    ): bool
    {
        global $sys;

        $sys->times->switch_write($qp->name);
        // exe traces the write at url_var::DEBUG_LEVEL_DB_WRITE (from '&debug=6' upward) using this description
        $err_msg = 'Delete of ' . $description . ' failed';
        try {
            // with the call name the values are given by pg_execute and never become part of the sql
            $sql_result = $this->exe($qp->sql, $qp->name, $qp->par, $qp->call_sql, $qp->call_name,
                sys_log_levels::ERROR_ID, $description);
            if ($this->db_type == sql_db::POSTGRES) {
                $sql_error = pg_result_error($sql_result);
                if ($sql_error != '') {
                    $err_msg .= ' due to ' . $sql_error;
                    log_err_reported($err_msg);
                    $msg->add_message_text($err_msg);
                }
            }
        } catch (Exception $e) {
            $trace_link = log_err_reported($err_msg . log::MSG_ERR_USING . $qp->sql . log::MSG_ERR_BECAUSE . $e->getMessage());
            $msg->add_message_text($trace_link);
        }
        $sys->times->switch();

        return $msg->is_ok();
    }


    /*
      list functions to finally get data from the MySQL database
    */

    /*
     * private supporting functions
     */

    /**
     * escape or reformat the reserved SQL names
     */
    function name_sql_esc($field)
    {
        switch ($this->db_type) {
            case sql_db::POSTGRES:
                if (in_array(strtoupper($field), sql_db::POSTGRES_RESERVED_NAMES)
                    or in_array(strtoupper($field), sql_db::POSTGRES_RESERVED_NAMES_EXTRA)) {
                    $field = '"' . $field . '"';
                }
                break;
            case sql_db::MYSQL:
                if (in_array(strtoupper($field), sql_db::MYSQL_RESERVED_NAMES)
                    or in_array(strtoupper($field), sql_db::MYSQL_RESERVED_NAMES_EXTRA)) {
                    $field = '`' . $field . '`';
                }
                break;
            default:
                log_err('Unexpected database type named "' . $this->db_type . '"', 'sql_db::name_sql_esc');
                break;
        }
        return $field;
    }

    /**
     * Sql Format: format a value for a SQL statement
     * TODO Prio 1 deprecate to prevent sql code injections
     *
     * $field_value is the value that should be formatted
     * $force_type can be set to force the formatting e.g. for the time word 2021 to use '2021'
     * outside this module it should only be used to format queries that are not yet using the abstract form for all databases (MySQL, MariaSQL, Casandra, Droid)
     */
    function sf($field_value, $forced_format = '')
    {
        $result = $field_value;
        if ($this->db_type == sql_db::POSTGRES) {
            $result = $this->postgres_format($result, $forced_format);
        } elseif ($this->db_type == sql_db::MYSQL) {
            $result = $this->mysqli_format($result, $forced_format);
        } else {
            log_err('Unknown database type ' . $this->db_type);
        }
        return $result;
    }

    /**
     * formats one value for the Postgres statement
     */
    function postgres_format($field_value, $forced_format)
    {
        global $debug;
        global $db_con;

        $result = $field_value;

        // add the formatting for the sql statement
        if (is_null($result)) {
            $result = sql::NULL_VALUE;
        } elseif (trim($result) == "" || trim($result) == sql::NULL_VALUE) {
            $result = sql::NULL_VALUE;
        } else {
            if ($forced_format == sql_db::FLD_FORMAT_VAL) {
                if (str_starts_with($result, "'") and str_ends_with($result, "'")) {
                    $result = substr($result, 1, -1);
                }
            } elseif ($forced_format == sql_db::FLD_FORMAT_TEXT or !is_numeric($result)) {

                // escape the text value for Postgres
                if ($db_con->postgres_link == null) {
                    // TODO Prio 2 review
                    log_warning('deprecated call of the pg_escape_string function');
                    $result = pg_escape_string($result);
                } else {
                    $result = pg_escape_string($db_con->postgres_link, $result);
                }
                //$result = pg_real_escape_string($result);

                // undo the double high quote escape char, because this is not needed if the string is capsuled by single high quote
                $result = str_replace('\"', '"', $result);
                $result = "'" . $result . "'";
            } else {
                $result = strval($result);
            }
        }
        log_debug("done (" . $result . ")");

        return $result;
    }

    /**
     * formats one value for the MySQL statement
     */
    function mysqli_format($field_value, $forced_format): string
    {
        $result = $field_value;

        // add the formatting for the sql statement
        if (trim($result) == "" or trim($result) == sql::NULL_VALUE) {
            $result = sql::NULL_VALUE;
        } else {
            if ($forced_format == sql_db::FLD_FORMAT_VAL) {
                if (str_starts_with($result, "'") and str_ends_with($result, "'")) {
                    $result = substr($result, 1, -1);
                }
            } elseif ($forced_format == sql_db::FLD_FORMAT_TEXT or !is_numeric($result)) {

                // escape the text value for MySQL
                if (!($this->mysql instanceof mysqli)) {
                    $result = $this->sql_escape($result);
                } else {
                    $result = mysqli_real_escape_string($this->mysql, (string)$result);
                }

                // undo the double high quote escape char, because this is not needed if the string is capsuled by single high quote
                $result = str_replace('\"', '"', $result);
                $result = "'" . $result . "'";
            } else {
                $result = strval($result);
            }
        }

        // exceptions
        if ($result == "'Now()'") {
            $result = "Now()";
        }

        log_debug("done (" . $result . ")");

        return $result;
    }

    /**
     * fallback SQL string escape function if there is no database connection
     */
    private
    function sql_escape($param)
    {
        if (is_array($param))
            return array_map(__METHOD__, $param);

        if (!empty($param) && is_string($param)) {
            return str_replace(array('\\', "\0", "\n", "\r", "'", '"', "\x1a"), array('\\\\', '\\0', '\\n', '\\r', "\\'", '\\"', '\\Z'), $param);
        }

        return $param;
    }

    /**
     * reset the seq number
     * @param string $class the class name to which the related table should be reset
     * @return string any warning message to be shown to the admin user
     */
    function seq_reset(string $class, user_message $msg): string
    {
        $msg_txt = '';
        $this->set_class($class);
        $sql_max = 'SELECT MAX(' . $this->name_sql_esc($this->id_field) . ') AS max_id FROM ' . $this->name_sql_esc($this->table) . ';';
        // $db_con->set_fields(array('MAX(group_id) AS max_id'));
        // $sql_max = $db_con->select();
        $max_row = $this->get1_internal($sql_max, $msg);
        if ($max_row == null) {
            log_warning('Cannot get the max of values', 'sql_db->seq_reset');
        } else {
            if ($max_row['max_id'] > 0) {
                $next_id = $max_row['max_id'] + 1;
                $sql = '';
                if ($this->db_type == sql_db::POSTGRES) {
                    $seq_name = $this->table . '_' . $this->id_field . '_seq';
                    // not by ALTER SEQUENCE, which only the owner may do and not the user of the pod (db_grants.sql)
                    $sql = sql::SELECT . " setval('" . $seq_name . "', " . $next_id . ', false);';
                } elseif ($this->db_type == sql_db::MYSQL) {
                    $sql = 'ALTER TABLE ' . $this->name_sql_esc($this->table) . ' auto_increment = ' . $next_id . ';';
                } else {
                    log_err('Unexpected SQL type ' . $class);
                }
                $this->exe_try('Resetting sequence for ' . $class, $sql);
                $msg_txt = 'Next database id for ' . $this->table . ': ' . $next_id;

            }
        }
        return $msg_txt;
    }

    /**
     * check if a table name exists
     * @param string $table_name the name if the table that should be checked
     * @param user_message $msg to collect the messages that should be shown to the user immediately
     * @param string $debug_txt text to show in the debug message that descriobe the reason why has_table has been called
     * @return bool true if the table name exists
     */
    function has_table(string $table_name, user_message $msg, string $debug_txt = ''): bool
    {
        $result = false;
        $sql_check = '';
        if ($this->db_type == sql_db::POSTGRES) {
            // not the information_schema, which hides a table without rights, so that it looks like a missing one
            $sql_check = 'SELECT' . " TRUE FROM pg_tables WHERE schemaname = 'public' AND tablename = '"
                . $table_name . "';";
        } elseif ($this->db_type == sql_db::MYSQL) {
            $sql_check = 'SELECT' . " TRUE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = '"
                . SQL_DB_NAME_MYSQL . "' AND TABLE_NAME = '" . $table_name . "';";
        } else {
            $err_msg = 'Unknown database type "' . $this->db_type . '"';
            log_err($err_msg, 'sql_db->has_column');
        }
        if ($sql_check != '') {
            $sql_result = $this->get1_internal($sql_check, $msg, $debug_txt);
            if ($sql_result) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * check if the database has any table, with postgres also one that the db user may not read;
     * mariadb hides the tables without any right of the db user, so there they are not found
     * @param user_message $msg to report a failed read
     * @return bool false only if no table is found, so true also if the read has failed
     */
    function has_any_table(user_message $msg): bool
    {
        if ($this->db_type == sql_db::MYSQL) {
            $sql = 'SELECT' . " TRUE FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = '" . SQL_DB_NAME_MYSQL . "';";
        } else {
            $sql = 'SELECT' . " TRUE FROM pg_tables WHERE schemaname = 'public';";
        }
        $row = $this->get1_internal($sql, $msg, 'check if the database has any table');
        // an empty array if no row is found, but false if the read has failed
        return ($row !== []);
    }

    /**
     * check if a column name exists
     * @param string $table_name
     * @param string $column_name
     * @return bool true if the column name exists in the given table
     */
    function has_column(string $table_name, string $column_name, user_message $msg): bool
    {
        $result = false;
        $sql_check = '';
        if ($this->db_type == sql_db::POSTGRES) {
            $sql_check = "SELECT TRUE FROM pg_attribute WHERE attrelid = '" . $table_name . "'::regclass AND  attname = '" . $column_name . "' AND NOT attisdropped ";
        } elseif ($this->db_type == sql_db::MYSQL) {
            $sql_check = "SELECT TRUE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = '" . SQL_DB_NAME_MYSQL . "' AND TABLE_NAME = '" . $table_name . "' AND COLUMN_NAME = '" . $column_name . "';";
        } else {
            $err_msg = 'Unknown database type "' . $this->db_type . '"';
            log_err($err_msg, 'sql_db->has_column');
        }
        if ($sql_check != '') {
            $sql_result = $this->get1_internal($sql_check, $msg);
            if ($sql_result) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * for testing only
     * @return array with the table names actually created in the database
     */
    function get_tables(user_message $msg): array
    {
        $result = [];
        if ($this->db_type == sql_db::POSTGRES) {
            $sql = "select table_name from information_schema.tables where table_schema not in ('pg_catalog', 'information_schema') and table_schema not like 'pg_toast%'";
        } else {
            $sql = "SELECT DISTINCT TABLE_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = '" . SQL_DB_NAME_MYSQL . "';";
        }
        $sql_result = $this->get_internal($sql, $msg);
        foreach ($sql_result as $row) {
            $result[] = $row[0];
        }
        return $result;
    }

    /**
     * for testing only
     * @return array with the field names of one table actually used in the database
     */
    function get_fields(string $tbl_name, user_message $msg): array
    {
        $result = [];
        if ($this->db_type == sql_db::POSTGRES) {
            $sql = "SELECT column_name FROM information_schema.columns WHERE table_name   = '" . $tbl_name . "';";
        } elseif ($this->db_type == sql_db::MYSQL) {
            $sql = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = '" . SQL_DB_NAME_MYSQL . "' AND TABLE_NAME = '" . $tbl_name . "';";
        } else {
            $sql = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = '" . SQL_DB_NAME_MYSQL . "' AND TABLE_NAME = '" . $tbl_name . "';";
        }
        $sql_result = $this->get_internal($sql, $msg);
        foreach ($sql_result as $row) {
            $result[] = $row[0];
        }
        return $result;
    }

    /**
     * add the missing prepared SQL statements to the database
     *
     * @param sql_par_list $lst with the SQL statements and parameters that should be in the database
     * @return bool true if all SQL statements have been prepared
     */
    function add_missing_prepared(sql_par_list $lst, Message $msg): bool
    {
        // get the SQL statements that are already prepared
        $db_msg = new user_message(); // scoped, so that only a failed read skips the prepare; merged below
        $db_lst = $this->get_prepared($db_msg);
        $msg->merge($db_msg);

        // without the list each prepare would fail as a follow-up error
        if ($db_msg->is_ok()) {
            // get the SQL statements that have not yet been prepared
            $lst_to_prepare = $lst->sql_functions_missing($db_lst);
            foreach ($lst_to_prepare->lst as $qp) {
                $this->exe_prepare($qp, $msg);
            }
        } else {
            $msg->add(msg_id::IMPORT_STEP_SKIPPED, [
                msg_id::VAR_NAME => msg_id::PREPARE->value
            ], true); // ok = true: inform, but do not suppress the steps after this one
        }
        return $msg->is_ok();
    }

    /**
     * @return array with the prepared SQL statements that are actually in the database
     */
    function get_prepared(user_message $msg): array
    {
        $names = [];
        if ($this->db_type == sql_db::POSTGRES) {
            $sql = $this->resource_file('db/select/postgres/prepared.sql');
        } else {
            $sql = $this->resource_file('db/select/mysql/prepared.sql');
        }
        $db_lst = $this->get_internal($sql, $msg);
        foreach ($db_lst as $row) {
            $names[] = $row[0];
        }

        return $names;
    }

    /**
     * @return array with the functions that are actually in the database
     */
    function get_functions(user_message $msg): array
    {
        $names = [];
        // TODO move db selection to the top e.g. db/postgres/setup instead of db/setup/postgres this way the number of if can be reduced
        if ($this->db_type == sql_db::POSTGRES) {
            $sql = $this->resource_file('db/select/postgres/routines.sql');
        } else {
            $sql = $this->resource_file('db/select/mysql/routines.sql');
        }
        $db_lst = $this->get_internal($sql, $msg);
        foreach ($db_lst as $row) {
            $names[] = $row[0];
        }

        return $names;
    }

    /**
     * @return string the content of a resource file
     */
    function resource_file(string $resource_path): string
    {
        $result = file_get_contents(paths::RES . $resource_path);
        if ($result === false) {
            $result = 'Cannot get file from ' . paths::RES . $resource_path;
        }
        return $result;
    }

    /**
     * check if a foreign key exists
     * @param string $table_name
     * @param string $key_name
     * @return bool true if the key name exists in the given table
     */
    function has_key(string $table_name, string $key_name, user_message $msg): bool
    {
        $result = false;
        $sql_check = '';
        if ($this->db_type == sql_db::POSTGRES) {
            $sql_check = "SELECT" . " TRUE 
                            FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS 
                           WHERE CONSTRAINT_CATALOG = '" . SQL_DB_NAME . "' 
                             AND CONSTRAINT_NAME = '" . $key_name . "';";
        } elseif ($this->db_type == sql_db::MYSQL) {
            $sql_check = "SELECT" . " TRUE 
                            FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS 
                           WHERE CONSTRAINT_SCHEMA = '" . SQL_DB_NAME_MYSQL . "' 
                             AND TABLE_NAME = '" . $table_name . "' 
                             AND CONSTRAINT_NAME = '" . $key_name . "';";
        } else {
            $msg_txt = 'Unknown database type "' . $this->db_type . '"';
            log_err($msg_txt, 'sql_db->has_column');
            $result .= $msg_txt;
        }
        if ($sql_check != '') {
            $sql_result = $this->get1_internal($sql_check, $msg);
            if ($sql_result) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * add a foreign key to the database
     * @param string $key_name
     * @param string $from_table
     * @param string $from_column
     * @param string $to_table
     * @param string $to_column
     * @return string an empty string if the adding has been successful or is not added and an error message if the adding has failed
     */
    function add_foreign_key(
        string       $key_name,
        string       $from_table,
        string       $from_column,
        string       $to_table,
        string       $to_column,
        user_message $msg
    ): string
    {
        $result = '';

        // adjust the parameters to the used database used
        $from_table = $this->get_table_name_esc($from_table);
        $to_table = $this->get_table_name_esc($to_table);

        // check if the old column name is still valid
        if (!$this->has_key($from_table, $key_name, $msg)) {

            // actually add the column
            $sql = '';
            if ($this->db_type == sql_db::POSTGRES) {
                $sql = 'ALTER TABLE ' . $from_table . ' ADD CONSTRAINT ' . $key_name . ' FOREIGN KEY (' . $from_column . ') REFERENCES ' . $to_table . ' (' . $to_column . ');';
            } elseif ($this->db_type == sql_db::MYSQL) {
                $sql = 'ALTER TABLE `' . $from_table . '` ADD CONSTRAINT `' . $key_name . '` FOREIGN KEY (`' . $from_column . '`) REFERENCES `' . $to_table . '`(`' . $to_column . '`) ON DELETE RESTRICT ON UPDATE RESTRICT; ';
            } else {
                $msg = 'Unknown database type "' . $this->db_type . '"';
                log_err($msg, 'sql_db->has_column');
                $result .= $msg;
            }
            $result .= $this->exe_try('Adding foreign key to ' . $from_table, $sql);
        }

        return $result;
    }

    /**
     * add a database column but only if needed
     * @param string $table_name
     * @param string $column_name
     * @param string $type_name
     * @return string an empty string if the adding has been successful or is not added and an error message if the adding has failed
     */
    function add_column(string $table_name, string $column_name, string $type_name, user_message $msg): string
    {
        $result = '';

        // adjust the parameters to the used database used
        $table_name = $this->get_table_name($table_name);

        // check if the old column name is still valid
        if (!$this->has_column($table_name, $column_name, $msg)) {

            // adjust the type name for the use database
            if ($this->db_type == sql_db::MYSQL) {
                if ($type_name == 'bigint') {
                    $type_name = 'int(11)';
                }
            }

            // actually add the column
            $sql = 'ALTER TABLE ' . $this->name_sql_esc($table_name) . ' ADD COLUMN ' . $this->name_sql_esc($column_name) . ' ' . $type_name . ';';
            $result .= $this->exe_try('Adding column ' . $column_name . ' to ' . $table_name, $sql);
        }

        return $result;
    }

    /**
     * remove a database column but only if needed
     * @param string $table_name
     * @param string $field_name
     * @param user_message $msg to collect the messages that should be shown to the user
     * @return bool ok if fine
     */
    function del_field(string $table_name, string $field_name, user_message $msg): bool
    {
        // adjust the parameters to the used database used
        $table_name = $this->get_table_name($table_name);

        // check if the old column name is still valid
        if ($this->has_column($table_name, $field_name, $msg)) {

            // actually add the column
            $sql = 'ALTER TABLE IF EXISTS ' . $this->name_sql_esc($table_name) .
                ' DROP COLUMN IF EXISTS ' . $this->name_sql_esc($field_name) . ';';
            $msg->add_message_text($this->exe_try('Deleting column ' . $field_name . ' of ' . $table_name, $sql));
        }

        return $msg->is_ok();
    }

    /**
     * create an SQL statement to change the name of a column
     *
     * @param string $table_name
     * @param string $from_column_name
     * @param string $to_column_name
     * @return string an empty string if the renaming has been successful or is not needed
     */
    function change_column_name(string $table_name, string $from_column_name, string $to_column_name, user_message $msg): string
    {
        $result = '';

        // adjust the parameters to the used database used
        $table_name = $this->get_table_name($table_name);

        // check if the old column name is still valid
        if ($this->has_column($table_name, $from_column_name, $msg)) {
            $sql = '';
            if ($this->db_type == sql_db::POSTGRES) {
                $sql = 'ALTER TABLE ' . $this->name_sql_esc($table_name) . ' RENAME ' . $this->name_sql_esc($from_column_name) . ' TO ' . $this->name_sql_esc($to_column_name) . ';';
            } elseif ($this->db_type == sql_db::MYSQL) {
                $pre_sql = "SELECT " . "CONCAT(COLUMN_TYPE,
                                    if(IS_NULLABLE='NO',' not null',''),
                                    if(COLUMN_DEFAULT is not null,concat(' default ',if(DATA_TYPE!='int','\'',''),COLUMN_DEFAULT,if(DATA_TYPE!='int','\'','')),'')) AS COL_TYPE 
                               FROM INFORMATION_SCHEMA.COLUMNS 
                              WHERE table_name = '" . $table_name . "' 
                                AND COLUMN_NAME = '" . $from_column_name . "';";
                $db_row = $this->get1_internal($pre_sql, $msg);
                $db_format = $db_row['COL_TYPE'];
                $sql = "ALTER TABLE `" . $table_name . "` CHANGE `" . $from_column_name . "` `" . $to_column_name . "` " . $db_format . ";";
            } else {
                $msg = 'Unknown database type "' . $this->db_type . '"';
                log_err($msg, 'sql_db->change_column_name');
                $result .= $msg;
            }
            if ($sql != '') {
                $result .= $this->exe_try('Changing column name from ' . $from_column_name . ' to ' . $to_column_name . ' in ' . $table_name, $sql);
            }
        }

        return $result;
    }

    /**
     * create an SQL statement to change the name of a table and execute it
     *
     * @param string $table_name
     * @param string $to_table_name
     * @param user_message $msg to collect the messages that should be shown to the user immediately
     * @return string an empty string if the renaming has been successful or is not needed
     */
    function change_table_name(string $table_name, string $to_table_name, user_message $msg): string
    {
        $result = '';

        // adjust the parameters to the used database name
        $to_table_name = $this->get_table_name($to_table_name);

        // check if the old table name is still valid
        if ($this->has_table($table_name, $msg)) {
            $sql = '';
            if ($this->db_type == sql_db::POSTGRES) {
                $sql = 'ALTER TABLE ' . $this->name_sql_esc($table_name) . ' RENAME TO ' . $this->name_sql_esc($to_table_name) . ';';
            } elseif ($this->db_type == sql_db::MYSQL) {
                $sql = 'RENAME TABLE ' . $this->name_sql_esc($table_name) . ' TO ' . $this->name_sql_esc($to_table_name) . ';';
            } else {
                $msg = 'Unknown database type "' . $this->db_type . '"';
                log_err($msg, 'sql_db->change_column_name');
                $result .= $msg;
            }
            if ($sql != '') {
                $result .= $this->exe_try('Changing table name from ' . $table_name . ' to ' . $to_table_name, $sql);
            }
        }

        return $result;
    }

    function column_allow_null(string $table_name, string $column_name, user_message $msg): string
    {
        $result = '';

        // adjust the parameters to the used database name
        $table_name = $this->get_table_name($table_name);

        // check if the column name is still valid
        if ($this->has_column($table_name, $column_name, $msg)) {
            $sql = '';
            if ($this->db_type == sql_db::POSTGRES) {
                $sql = 'ALTER TABLE ' . $this->name_sql_esc($table_name) . ' ALTER COLUMN ' . $this->name_sql_esc($column_name) . ' DROP NOT NULL;';
            } elseif ($this->db_type == sql_db::MYSQL) {
                $pre_sql = "SELECT " . "CONCAT(COLUMN_TYPE,
                                    if(COLUMN_DEFAULT is not null,concat(' default ',if(DATA_TYPE!='int','\'',''),COLUMN_DEFAULT,if(DATA_TYPE!='int','\'','')),''),
                                    ' NULL ') AS COL_TYPE 
                               FROM INFORMATION_SCHEMA.COLUMNS 
                              WHERE table_name = '" . $table_name . "' 
                                AND COLUMN_NAME = '" . $column_name . "';";
                $db_row = $this->get1_internal($pre_sql, $msg);
                $db_format = $db_row['COL_TYPE'];
                $sql = "ALTER TABLE `" . $table_name . "` CHANGE `" . $column_name . "` `" . $column_name . "` " . $db_format . ";";
                //$sql_a = 'ALTER TABLE `phrase_types` CHANGE `word_symbol` `word_symbol` VARCHAR(5) CHARACTER SET utf8 COLLATE utf8_general_ci NULL COMMENT 'e.g. for percent the symbol is %'; '
            } else {
                $msg = 'Unknown database type "' . $this->db_type . '"';
                log_err($msg, 'sql_db->change_column_name');
                $result .= $msg;
            }
            if ($sql != '') {
                $result .= $this->exe_try('Allowing NULL value for ' . $column_name . ' in ' . $table_name, $sql);
            }
        } else {
            log_warning('Cannot allow null in ' . $table_name . ' because ' . $column_name . ' is missing');
        }

        return $result;
    }

    function column_force_not_null(string $table_name, string $column_name, user_message $msg): string
    {
        $result = '';

        // adjust the parameters to the used database name
        $table_name = $this->get_table_name($table_name);

        // check if the column name is still valid
        if ($this->has_column($table_name, $column_name, $msg)) {
            $sql = '';
            if ($this->db_type == sql_db::POSTGRES) {
                $sql = 'ALTER TABLE ' . $this->name_sql_esc($table_name) . ' ALTER COLUMN ' . $this->name_sql_esc($column_name) . ' SET NOT NULL;';
            } elseif ($this->db_type == sql_db::MYSQL) {
                $pre_sql = "SELECT " . "CONCAT(COLUMN_TYPE,
                                    ' not null',
                                    if(COLUMN_DEFAULT is not null,concat(' default ',if(DATA_TYPE!='int','\'',''),COLUMN_DEFAULT,if(DATA_TYPE!='int','\'','')),'')) AS COL_TYPE 
                               FROM INFORMATION_SCHEMA.COLUMNS 
                              WHERE table_name = '" . $table_name . "' 
                                AND COLUMN_NAME = '" . $column_name . "';";
                $db_row = $this->get1_internal($pre_sql, $msg);
                $db_format = $db_row['COL_TYPE'];
                $sql = "ALTER TABLE `" . $table_name . "` CHANGE `" . $column_name . "` `" . $column_name . "` " . $db_format . ";";
            } else {
                $msg = 'Unknown database type "' . $this->db_type . '"';
                log_err($msg, 'sql_db->change_column_name');
                $result .= $msg;
            }
            if ($sql != '') {
                $result .= $this->exe_try('Remove allowing NULL value from ' . $column_name . ' in ' . $table_name, $sql);
            }
        } else {
            log_warning('Cannot force not null in ' . $table_name . ' because ' . $column_name . ' is missing');
        }

        return $result;
    }

    /**
     * SQL statement to remove a fixed first part of a table column
     *
     * @param string $type_name
     * @param string $column_name the name of the column where the prefix should be removed
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function remove_prefix_sql(string $type_name, string $column_name): sql_par
    {
        // adjust the parameters to the used database name
        $table_name = $this->get_table_name($type_name);

        $qp = new sql_par('remove_prefix');
        $qp->name .= $table_name . '_' . $column_name;
        $this->set_name($qp->name);
        $qp->sql = "SELECT " . $this->name_sql_esc($column_name) .
            " FROM " . $this->name_sql_esc($table_name) . ";";
        return $qp;
    }

    /**
     * remove a fixed first part of a table column
     *
     * @param string $type_name
     * @param string $column_name the name of the column where the prefix should be removed
     * @param string $prefix_name the prefix that should be removed
     * @return bool true if removing of the prefix has been successful
     */
    function remove_prefix(
        string $type_name,
        string $column_name,
        string $prefix_name
    ): bool
    {
        $result = false;

        $lib = new library();
        $msg = new user_message(); // not reported: a db upgrade step run by db_check, so a failure only goes to the log

        // adjust the parameters to the used database name
        $table_name = $this->get_table_name($type_name);

        $qp = $this->remove_prefix_sql($type_name, $column_name);
        $db_row_lst = $this->get($qp, $msg);
        foreach ($db_row_lst as $db_row) {
            $db_row_name = $db_row[$column_name];
            $new_name = $lib->str_right_of($db_row_name, $prefix_name);
            if ($new_name != '' and $new_name != $db_row_name) {
                $result = $this->change_code_id($table_name, $db_row_name, $new_name);
            }
        }

        return $result;
    }

    function change_code_id(string $table_name, string $old_code_id, string $new_code_id): string
    {
        global $sys;

        $result = '';

        // adjust the parameters to the used database name
        $table_name = $this->get_table_name_esc($table_name);

        if ($new_code_id != '' and $old_code_id != '' and $old_code_id != $new_code_id) {
            $sql = "UPDATE " . $table_name . " SET code_id = '" . $new_code_id . "' WHERE code_id = '" . $old_code_id . "';";
            $sys->times->switch(system_time_type::DB_WRITE);
            $result = $this->exe_try('Changing code id from ' . $old_code_id . ' to ' . $new_code_id, $sql);
            $sys->times->switch();
        }

        return $result;
    }

    function get_column_names(string $table_name, user_message $msg): array
    {
        $result = array();
        $qp = new sql_par('get_column_names');
        $qp->sql = 'SELECT' . ' column_name FROM INFORMATION_SCHEMA.COLUMNS WHERE ';
        if ($this->db_type == sql_db::POSTGRES) {
            $qp->sql .= " table_name = '" . $table_name . "';";
            $qp->name .= $table_name;
        } elseif ($this->db_type == sql_db::MYSQL) {
            $qp->sql .= " TABLE_SCHEMA = '" . SQL_DB_NAME_MYSQL . "' AND TABLE_NAME = '" . $table_name . "';";
            $qp->name .= $table_name;
        } else {
            $qp->sql = '';
            $msg_txt = 'Unknown database type "' . $this->db_type . '"';
            log_err($msg_txt, 'sql_db->has_column');
        }
        $this->set_name($qp->name);
        if ($qp->sql != '') {
            $col_rows = $this->get($qp, $msg);
            if ($col_rows != null) {
                foreach ($col_rows as $col_row) {
                    if ($this->db_type == sql_db::POSTGRES) {
                        $result[] = $col_row['column_name'];
                    } else {
                        $result[] = $col_row['COLUMN_NAME'];
                    }
                }
            }
        }
        return $result;
    }

    /**
     * check if at least all given column names are in the table
     * @param string $table_name the name of the table which is expected to have the give column names
     * @param array $expected_columns of the column names that are expected to exist in the given table
     * @param user_message $msg to report column errors to the calling user
     * @return bool true if everything is fine
     */
    function check_column_names(
        string       $table_name,
        array        $expected_columns,
        user_message $msg
    ): bool
    {
        $result = true;
        $real_columns = $this->get_column_names($table_name, $msg);
        $missing_columns = array_diff($expected_columns, $real_columns);
        if (count($missing_columns) > 0) {
            // TODO Prio 3 add $this
            $lib = new library();
            log_fatal('Database column ' . $lib->dsp_array($missing_columns)
                . ' missing in ' . $table_name, 'sql_db/check_column_names');
            $result = false;
        }
        return $result;
    }

    function sql_setup_header(): string
    {
        $sc = new sql_creator();
        $sql = $sc->sql_separator();
        if ($this->db_type == sql_db::MYSQL) {
            $sql .= self::SETUP_HEADER_MYSQL;
        } else {
            $sql .= self::SETUP_HEADER;
        }
        return $sql;
    }

    function sql_setup_footer(): string
    {
        $sc = new sql_creator();
        $sql = '';
        if ($this->db_type == sql_db::MYSQL) {
            $sql .= self::SETUP_FOOTER_MYSQL;
        } else {
            $sql .= self::SETUP_FOOTER;
        }
        return $sql;
    }

    function sql_separator_index(): string
    {
        $sc = new sql_creator();
        $sql = $sc->sql_separator();
        $sql .= self::SETUP_COMMENT . ' ';
        $sql .= self::SETUP_COMMENT . ' ' . self::SETUP_INDEX . ' ';
        $sql .= self::SETUP_COMMENT . ' ' . self::SETUP_INDEX_COM . ' ';
        $sql .= self::SETUP_COMMENT . ' ';
        return $sql;
    }

    function sql_separator_foreign_key(): string
    {
        $sc = new sql_creator();
        $sql = $sc->sql_separator();
        $sql .= self::SETUP_COMMENT . ' ';
        $sql .= self::SETUP_COMMENT . ' ' . self::SETUP_FOREIGN_KEY . ' ';
        $sql .= self::SETUP_COMMENT . ' ';
        $sql .= $sc->sql_separator();
        return $sql;
    }

    /**
     * @return sql_creator with the same db_type
     */
    function sql_creator(): sql_creator
    {
        $sc = new sql_creator();
        if ($this->db_type == null) {
            $sc->set_db_type(sql_db::POSTGRES);
        } else {
            $sc->set_db_type($this->db_type);
        }
        return $sc;
    }

    /**
     * get the folder for db type specific files
     * @param string $db_type the sql db type name
     * @return string the folder name including the separator
     */
    function path(string $db_type): string
    {
        $path = self::POSTGRES_PATH . DIRECTORY_SEPARATOR;
        if ($db_type == self::MYSQL) {
            $path = self::MYSQL_PATH . DIRECTORY_SEPARATOR;
        }
        return $path;
    }

    /**
     * get the file extension
     * @param string $db_type the sql db type name
     * @return string the folder name including the separator
     */
    function ext(string $db_type): string
    {
        $path = self::POSTGRES_EXT;
        if ($db_type == self::MYSQL) {
            $path = self::MYSQL_EXT;
        }
        return $path;
    }

    function truncate_table_all(): void
    {
        global $sys;

        // the sequence names of the tables to reset
        $sys->log_txt->echo_log('truncate all tables ');
        foreach (def::DB_SEQ_LIST as $seq_name) {
            $this->reset_seq($seq_name);
        }
    }

    function truncate_table(string $table_name): void
    {
        global $sys;

        $sys->log_txt->echo_log('truncate table ' . $table_name);
        $sql = sql::TRUNCATE . ' ' . $this->get_table_name_esc($table_name) . ' ' . sql::CASCADE . '; ';
        try {
            $this->exe($sql);
        } catch (Exception $e) {
            log_err('Cannot truncate table ' . $table_name . ' with "' . $sql . '" because: ' . $e->getMessage());
        }
    }

    /**
     * drop the given tables and write them in one line per response time target of config.yaml, so that the log of a
     * reset has no line per table
     *
     * @param array $table_names the names of the tables to drop, the least dependent first
     * @param user_message $msg to collect the messages that should be shown to the user immediately
     * @return void
     */
    function drop_table_list(array $table_names, user_message $msg): void
    {
        global $sys;
        global $cfg;

        $after_sec = (float)($cfg?->get_by([triples::RESPONSE_TIME, words::TARGET, words::FRONTEND, words::BEHAVIOUR],
            def_shared::FALLBACK_RESPONSE_TIME_TARGET) ?? def_shared::FALLBACK_RESPONSE_TIME_TARGET);
        $not_logged = [];
        foreach ($table_names as $table_name) {
            $this->drop_table($table_name, $msg, false);
            $not_logged[] = $table_name;
            if ($sys->log_txt->progress(self::drop_line($not_logged), $after_sec)) {
                $not_logged = [];
            }
        }
        if ($not_logged != []) {
            $sys->log_txt->echo_log(self::drop_line($not_logged));
        }
    }

    /**
     * @param array $table_names the dropped tables that the log does not name yet
     * @return string the log line of the dropped tables e.g. "DROP TABLE config, sys_log", empty without a table
     */
    static function drop_line(array $table_names): string
    {
        $result = '';
        if ($table_names != []) {
            $result = 'DROP TABLE ' . implode(', ', $table_names);
        }
        return $result;
    }

    /**
     * @param string $table_name the name of the table to drop
     * @param user_message $msg to collect the messages that should be shown to the user immediately
     * @param bool $log false if the caller writes the dropped tables in one line (drop_table_list)
     * @return void
     */
    function drop_table(string $table_name, user_message $msg, bool $log = true): void
    {
        global $sys;

        $sys->times->switch(system_time_type::DB_WRITE);

        if ($log) {
            $sys->log_txt->echo_log(self::drop_line([$table_name]));
        }
        if ($this->has_table($table_name, $msg)) {
            $sql = 'drop table ' . $table_name . ' cascade;';
            try {
                $this->exe($sql);
            } catch (Exception $e) {
                log_err_msg('Cannot drop table ' . $table_name . ' with "' . $sql . '" because: ' . $e->getMessage(), $msg);
            }
        }
        $sys->times->switch();
    }

    function drop_view(string $view_name): void
    {
        global $sys;

        $sys->times->switch(system_time_type::DB_WRITE);

        $sys->log_txt->echo_log('DROP VIEW ' . $view_name);
        // "if exists" because the view may have been removed already by the cascade of a previous drop
        $sql = 'drop view if exists ' . $view_name . ' cascade;';
        try {
            $this->exe($sql);
        } catch (Exception $e) {
            //log_info('Cannot drop view ' . $view_name . ' with "' . $sql . '" because: ' . $e->getMessage());
        }
        $sys->times->switch();
    }

    /**
     * drop the sql functions of the program, but not those of an extension, and forget their names,
     * so that this connection creates them again with the first insert or update that needs them
     *
     * @param user_message $msg to collect the messages that should be shown to the user immediately
     * @return int the number of dropped sql functions
     */
    function drop_functions(user_message $msg): int
    {
        global $sys;

        $sys->times->switch(system_time_type::DB_WRITE);

        $dropped = 0;
        if ($this->db_type == sql_db::MYSQL) {
            $sql_file = files::DB_SELECT_MYSQL_PATH . files::DB_FUNCTIONS_TO_DROP;
            $sql_drop = sql::DROP_MYSQL;
        } else {
            $sql_file = files::DB_SELECT_PG_PATH . files::DB_FUNCTIONS_TO_DROP;
            $sql_drop = sql::DROP_FUNCTION;
        }
        $sql_select = file_get_contents($sql_file);
        if ($sql_select === false) {
            log_err_msg('Cannot drop the sql functions, because ' . $sql_file . ' is missing', $msg);
        } else {
            // the name and the target of the drop, which in postgres is the signature
            $func_lst = $this->get_internal($sql_select, $msg);
            foreach ($func_lst as $func) {
                $sql = $sql_drop . ' ' . $func[1] . ';';
                $sys->log_txt->echo_log($sql);
                try {
                    $this->exe($sql);
                    $dropped++;
                } catch (Exception $e) {
                    log_err_msg('Cannot drop the sql function with "' . $sql . '" because: ' . $e->getMessage(), $msg);
                }
            }
            // the prepared calls stay, because the database prepares them again for the new function
            $func_names = array_column($func_lst, 0);
            $sql_names = array_diff($this->prepared_sql_names, $func_names);
            $this->prepared_sql_names = array_values($sql_names);
        }
        $sys->times->switch();
        return $dropped;
    }

    function reset_seq_all(): void
    {
        // the sequence names of the tables to reset
        foreach (def::DB_SEQ_LIST as $seq_name) {
            $this->reset_seq($seq_name);
        }
    }

    function reset_seq(string $seq_name, int $start_id = 1): void
    {
        global $sys;

        $sys->times->switch(system_time_type::DB_WRITE);

        $sys->log_txt->echo_log('RESET SEQUENCE ' . $seq_name);
        $sql = 'ALTER SEQUENCE ' . $seq_name . ' RESTART ' . $start_id . ';';
        try {
            $this->exe($sql);
        } catch (Exception $e) {
            log_err('Cannot do sequence reset with "' . $sql . '" because: ' . $e->getMessage());
        }
        $sys->times->switch();
    }

    /**
     * fixed code to load into the database the user profiled with the default values for this program version
     * but only if the user profile or type table is empty
     * @return bool true if the profiles have been created
     */
    function load_user_profiles(user_message $msg): bool
    {
        global $sys;
        $result = true;
        foreach (def::CLASS_WITH_USER_CODE_LINK_CSV as $class_for_csv) {
            if ($this->count($class_for_csv, $msg) <= 0 and $result) {
                $save_result = $this->load_db_code_link_file($class_for_csv, $msg);
                if (!$save_result) {
                    log_fatal($class_for_csv . ' code link csv file cannot be loaded into the database',
                        'sql_db->load_user_profiles');
                    $result = false;
                }
            }
        }
        $sys->typ_lst->usr_pro = new user_profile_list();
        $sys->typ_lst->usr_pro->load($this, $msg);
        $sys->typ_lst->usr_typ = new user_type_list();
        $sys->typ_lst->usr_typ->load($this, $msg);
        $sys->typ_lst->usr_sta = new user_status_list();
        $sys->typ_lst->usr_sta->load($this, $msg);
        return $result;
    }

    /**
     * fill the config with the default value for this program version
     * @return void
     */
    function reset_config(): void
    {
        // the database version is always set by the system user
        $cfg = new config();
        $sys_msg = new user_message(user::system()); // not reported: the system user sets the db version at install time
        // do not log db version setting because the db might not be ready to log changes
        $cfg->set(config::VERSION_DB, def::PRG_VERSION, $this, $sys_msg, '', [sql_type::NO_LOG]);
        // so that a wrong .env never allows to reset the database of a prod pod (db_check::reset_allowed)
        $cfg->set(config::ENVIRONMENT, (string)getenv(ENVIRONMENT), $this, $sys_msg, '', [sql_type::NO_LOG]);
    }

    /**
     * import the system users
     * @param user_message $msg with a virual the system user
     * @return bool true if the system users have actually been imported
     */
    function import_system_users(user_message $msg): bool
    {
        $result = false;

        // allow adding only if there is not yet any system user in the database
        $usr = new user;
        $usr->load_by_id(users::SYSTEM_ID, $msg);

        if ($usr->id <= 0) {

            // check if there is really no user in the database with a system profile
            $check_usr = new user();
            if (!$check_usr->has_any_user_this_profile(user_profiles::SYSTEM, $msg)) {
                // if the system users are missing always reset all users as a double line of defence to prevent system
                // create the main system user profiles
                // but only if needed and allowed which is only the case directly after the database structure creation
                $this->load_user_profiles($msg);

                // create the main system user upfront direct from the code
                // but only if needed and allowed which is only the case directly after the database structure creation
                $init_usr = new user();
                if ($init_usr->create_system_user($msg)) {
                    // reload the system user if adding has been successful
                    $usr->load_by_id(users::SYSTEM_ID, $msg);
                }

                // translate the system setup messages only to the system base language which is english
                global $mtr;
                $mtr = new Translator(language_codes::SYS);

                // prepare logging of the import
                // TODO Prio 1 use sql_insert without log
                $this->db_log_code_links($msg);

                // load the types needed for logging into the system environment $sys
                global $sys;
                $sys_typ_lst = new type_lists();
                $sys_typ_lst->load_log($this, $msg);
                $sys->typ_lst = $sys_typ_lst;

                // create the other system users from the json and add e.g. the description fields
                $imf = new import_file();
                // a buffer, so that only this import decides the result, and its problems reach the user
                $imp_msg = $msg->clone_reset();
                $result = $imf->json_file(files::SYSTEM_USERS, $usr, $imp_msg);
                if (!$result) {
                    $msg->merge($imp_msg);
                }
            }
        }

        return $result;
    }

    /**
     * add the admin user based on the env files
     * make sure that this onl is called on initial setup
     *
     * @param user_message $msg to collect the user messages
     * @param user $usr the user who is requesting the adding of the admin users
     * @return bool true if the setup has been fine
     */
    function add_admin_users_from_env(user_message $msg, user $usr): bool
    {
        $this->add_user_from_env(ADMIN_USER, ADMIN_MAIL, ADMIN_PW, user_profiles::ADMIN, $msg, $usr);
        $this->add_user_from_env(CO_ADMIN_USER, CO_ADMIN_MAIL, CO_ADMIN_PW, user_profiles::ADMIN, $msg, $usr);
        $this->add_user_from_env(USER_NAME, USER_MAIL, USER_PW, user_profiles::EMAIL, $msg, $usr);
        $this->add_user_from_env(CO_USER_NAME, CO_USER_MAIL, CO_USER_PW, user_profiles::EMAIL, $msg, $usr);

        return $msg->is_ok();
    }

    /**
     * add one user from the env file settings if the settings are complete
     * a failure is logged, because a missing env user is detected late otherwise
     * e.g. by a failing admin login of the automatic tests
     *
     * @param string $name the username from the env file
     * @param string $mail the email from the env file
     * @param string $pw the password from the env file
     * @param string $profile the code id of the user profile e.g. admin
     * @param user_message $msg to report a rejected password to the setup admin
     * @param user $req_usr the user who is requesting the adding of the env users
     * @return void
     */
    private function add_user_from_env(
        string       $name,
        string       $mail,
        string       $pw,
        string       $profile,
        user_message $msg,
        user         $req_usr
    ): void
    {
        if ($name != '' and $pw != '' and $mail != '') {
            // a local buffer for this single user add, so the warning below reports
            // only the messages of this save and the requesting user stays on the buffer
            $sys_msg = new user_message($req_usr);
            $usr = new user($name, $mail);
            $usr->set_profile($profile, $sys_msg);
            $usr->set_password($pw, $msg);
            if ($msg->is_ok()) {
                if (!$usr->save($sys_msg)) {
                    log_warning('adding the user ' . $name . ' from the env file failed because '
                        . $sys_msg->all_message_text());
                }
            }
        }
    }

    function import_verbs(user $usr, user_message $msg): bool
    {
        global $db_con;
        global $sys;

        $result = false;

        if ($usr->is_admin() or $usr->is_system()) {
            $imf = new import_file();
            // a buffer, so that only this import decides the result, and its problems reach the user
            $imp_msg = $msg->clone_reset();
            $result = $imf->json_file(files::VERBS, $usr, $imp_msg);
            if (!$result) {
                $msg->merge($imp_msg);
            }
        }

        $sys->typ_lst->vrb = new verb_list($usr);
        $sys->typ_lst->vrb->load($db_con, $msg);

        return $result;
    }

    /**
     * create the words used for the system configuration
     * @param user $usr the user how has called this function which mus be and admin of the system itself
     * @return user_message OK if the words have been created successfully of an error message
     */
    function create_internal_words(user $usr, user_message $msg): user_message
    {
        global $sys;

        if ($usr->is_admin() or $usr->is_system()) {
            foreach (config_numbers::ADMIN_KEYWORDS as $name) {
                $wrd = new word($usr);
                $wrd->set_name($name);
                $wrd->set_code_id($name, $msg);
                $wrd->set_protection_id($sys->typ_lst->ptc_typ->id(protect_type_shared::ADMIN));
                $wrd->save($msg);
            }
            foreach (config_numbers::HIDDEN_KEYWORDS as $name) {
                $wrd = new word($usr);
                $wrd->set_name($name);
                $wrd->set_code_id($name, $msg);
                $wrd->set_protection_id($sys->typ_lst->ptc_typ->id(protect_type_shared::ADMIN));
                $wrd->set_type(phrase_type_shared::SYSTEM_HIDDEN, $msg);
                $wrd->save($msg);
            }
            foreach (config_numbers::INTERNAL_COMMENTS as $com_wrd_lst) {
                $wrd = new word($usr);
                $com = $com_wrd_lst[0];
                $name = $com_wrd_lst[1];
                if (!$wrd->load_by_name($name, $msg)) {
                    $wrd->set_name($name);
                }
                $wrd->set_protection_id($sys->typ_lst->ptc_typ->id(protect_type_shared::ADMIN));
                $wrd->description = $com;
                $wrd->set_code_id($name, $msg);
                $wrd->save($msg);
            }
            foreach (config_numbers::HIDDEN_KEY_TRIPLES as $trp_lst) {
                $from_name = $trp_lst[0];
                $to_name = $trp_lst[1];
                $vrb = $sys->verb(verbs::AND);
                $trp = new triple($usr);
                $from = new phrase($usr);
                $from->load_by_name($from_name, $msg);
                $to = new phrase($usr);
                $to->load_by_name($to_name, $msg);
                $trp->set_from($from);
                $trp->set_verb($vrb);
                $trp->set_to($to);
                $trp->set_name($from_name . ' ' . $to_name);
                $trp->set_protection_id($sys->typ_lst->ptc_typ->id(protect_type_shared::ADMIN));
                $trp->set_type(phrase_type_shared::SYSTEM_HIDDEN, $msg);
                //$trp->set_code_id($from_name . ' ' . $to_name);
                $trp->save($msg);
            }
            foreach (config_numbers::ADMIN_KEY_TRIPLES as $trp_lst) {
                $from_name = $trp_lst[0];
                $to_name = $trp_lst[1];
                $vrb = $sys->verb(verbs::CAN_USE);
                $trp = new triple($usr);
                $from = new phrase($usr);
                $from->load_by_name($from_name, $msg);
                $to = new phrase($usr);
                $to->load_by_name($to_name, $msg);
                $trp->set_from($from);
                $trp->set_verb($vrb);
                $trp->set_to($to);
                $trp->set_name($from_name . ' ' . $to_name);
                $trp->set_protection_id($sys->typ_lst->ptc_typ->id(protect_type_shared::ADMIN));
                //$trp->set_code_id($from_name . ' ' . $to_name);
                $trp->save($msg);
            }
        }

        return $msg;
    }

    function import_system_views(user $usr, user_message $msg): bool
    {
        global $db_con;
        global $sys;

        $result = false;

        if ($usr->is_admin() or $usr->is_system()) {
            $imf = new import_file();
            // a buffer, so that only this import decides the result, and its problems reach the user
            $imp_msg = $msg->clone_reset();
            $result = $imf->json_file(files_shared::SYSTEM_VIEWS, $usr, $imp_msg);
            if (!$result) {
                $msg->merge($imp_msg);
            }
        }

        $sys->msk_cac = new view_sys_list($usr);
        $sys->msk_cac->load($db_con, $msg);

        return $result;
    }

    function csv_from_class(string $class, user_message $msg): array
    {
        $lib = new library();
        $sc = new sql_creator();
        $qp = $sc->sql_all($class);
        $db_lst = $this->get($qp, $msg);
        return $lib->csv_form_db_lst($db_lst, $class);
    }


    /*
     * db type const
     */

    /**
     * depending on the used database type
     * the sql statement to create a database role
     * @return string with the sql e.g. CREATE ROLE zukunft
     */
    private function sql_to_create_database_role(): string
    {
        return $this->sql_setup_file(files::DB_ROLE_FILE);
    }

    /**
     * depending on the used database type
     * the sql statement to create a database itself
     * @return string with the sql e.g. CREATE ROLE zukunft
     */
    private function sql_to_create_database(): string
    {
        return $this->sql_setup_file(files::DB_CREATE_FILE);
    }

    /**
     * depending on the used database type
     * the sql statement to create a database structure
     * @return string with the sql e.g. CREATE ROLE zukunft
     */
    public function sql_to_create_database_structure(): string
    {
        return $this->sql_setup_file(files::DB_STRUCTURE_FILE);
    }

    /**
     * the sql with the rights of the user of the pod; public, because it decides about the rights, so it is unit tested
     * @param string $app_user the name of the user of the pod
     * @param string $db_name the name of the database
     * @param string $file_name the file with the rights of the user of the pod, the cache, the read or the admin user
     * @return string the sql statements to be executed by the setup user
     */
    function sql_grants(string $app_user, string $db_name, string $file_name = files::DB_GRANTS_FILE): string
    {
        $admin_user = $app_user . SQL_DB_POD_ADMIN_EXT;
        $names = [
            self::GRANTS_APP_USER => $app_user,
            self::GRANTS_CACHE_USER => $app_user . SQL_DB_CACHE_EXT,
            self::GRANTS_READ_USER => $app_user . SQL_DB_READ_EXT,
            self::GRANTS_ADMIN_USER => $admin_user,
            self::GRANTS_DB_NAME => $db_name
        ];
        $names = array_map(fn(string $name) => '"' . str_replace('"', '""', $name) . '"', $names);
        // the trigger compares the name as a text
        $names[self::GRANTS_ADMIN_NAME] = "'" . str_replace("'", "''", $admin_user) . "'";
        return strtr($this->sql_setup_file($file_name), $names);
    }

    /**
     * the files with the rights to set; public, because it decides about the rights, so it is unit tested
     * @param string $read_pw the password of the read user, empty if the pod has none
     * @param string $admin_pw the password of the admin user, empty if the pod has none
     * @param string $cache_pw the password of the cache user, empty if the pod has none
     * @return array the file names in the order of the execution
     */
    function grant_files(string $read_pw, string $admin_pw, string $cache_pw): array
    {
        $result = [files::DB_GRANTS_FILE];
        if ($cache_pw != '') {
            $result[] = files::DB_GRANTS_CACHE_FILE;
        }
        if ($read_pw != '') {
            $result[] = files::DB_GRANTS_READ_FILE;
        }
        if ($admin_pw != '') {
            $result[] = files::DB_GRANTS_ADMIN_FILE;
        }
        return $result;
    }

    /**
     * give the users of the pod their rights on the tables, if the tables belong to an own setup user
     * @param user_message $msg to report that the rights cannot be set
     * @return void
     */
    function grant_app_user(user_message $msg): void
    {
        if ($this->db_type == sql_db::POSTGRES and SQL_DB_USER != SQL_DB_APP_USER) {
            try {
                $files = $this->grant_files(SQL_DB_READ_PASSWD, SQL_DB_POD_ADMIN_PASSWD, SQL_DB_CACHE_PASSWD);
                foreach ($files as $file_name) {
                    $this->exe($this->sql_grants(SQL_DB_APP_USER, SQL_DB_NAME, $file_name));
                }
            } catch (Exception $e) {
                log_err_msg('Cannot set the rights of the database user ' . SQL_DB_APP_USER
                    . ' because: ' . $e->getMessage(), $msg);
            }
        }
    }

    /**
     * depending on the used database type
     * a sql setup statement
     * @return string with the sql e.g. CREATE ROLE zukunft
     */
    private function sql_setup_file(string $file_name): string
    {
        if ($this->db_type == sql_db::POSTGRES) {
            $sql = file_get_contents(files::DB_SETUP_PG_PATH . $file_name);
        } elseif ($this->db_type == sql_db::MYSQL) {
            $sql = file_get_contents(files::DB_SETUP_MYSQL_PATH . $file_name);
        } else {
            $sql = file_get_contents(files::DB_SETUP_PG_PATH . $file_name);
            log_fatal('Database type ' . $this->db_type . ' not yet implemented', 'sql_db open');
        }
        return $sql;
    }

}
