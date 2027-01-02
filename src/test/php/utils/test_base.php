<?php

/*

    test_base.php - for internal code consistency TESTing the BASE functions and definitions
    -------------

    used functions
    ----

    test_exe_time    - show the execution time for the last test and create a warning if it took too long
    test_ui - simply to display the function test result
    test_show_db_id  - to get a database id because this may differ from instance to instance

    the extension of the test classes

    test_base    - the basic test elements that are used everywhere
    test_new_obj - to create the objects used for testing
    test_api     - the test function for the api
    testing      - adding the cleanup function to have a useful and complete test set

    do sudo apt-get install php-curl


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

// TODO Prio 2 add checks that all id (name or link) changing return the correct error message if the new id already exists
// TODO Prio 2 build a cascading test classes and split the classes to sections less than 1000 lines of code

namespace Zukunft\ZukunftCom\test\php\utils;

use DateTime;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages;
use Zukunft\ZukunftCom\main\php\shared\helper\MapObject;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\main\php\web\log\change_log_named;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\component\component_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\element\element_list;
use Zukunft\ZukunftCom\main\php\cfg\export\phrase_data;
use Zukunft\ZukunftCom\main\php\cfg\formula\fig_ids;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_id_object_non_sandbox;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_link_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_value;
use Zukunft\ZukunftCom\main\php\cfg\log_text\text_log_format;
use Zukunft\ZukunftCom\main\php\cfg\log_text\text_log_level;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\phrase\trm_ids;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_list_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_translation;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_db;
use Zukunft\ZukunftCom\main\php\cfg\system\job_list;
use Zukunft\ZukunftCom\main\php\cfg\system\pod;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_db;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_list;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_functions;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time_series;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_page;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\helper\data_object as data_object_ui;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\pinned_pages;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\log\change_log_named as change_log_ui;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\types\type_lists as type_lists_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\view\view as view_ui;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\const\files as files_shared;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\enum\value_types;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Closure;
use DOMDocument;
use DOMElement;
use Exception;
use Zukunft\ZukunftCom\test\php\unit\component_link_list_tests;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;

include_once paths::SERVICE . 'config.php';
include_once paths::DB . 'sql_type.php';
include_once paths::MODEL_COMPONENT . 'component_type.php';
include_once paths::MODEL_COMPONENT . 'component_link_type.php';
include_once paths::MODEL_COMPONENT . 'position_type.php';
include_once paths::MODEL_COMPONENT . 'view_style.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_ELEMENT . 'element_type.php';
include_once paths::MODEL_FORMULA . 'formula_type.php';
include_once paths::MODEL_FORMULA . 'formula_link_type.php';
include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LANGUAGE . 'language_form.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_SANDBOX . 'sandbox_translation.php';
include_once paths::MODEL_LOG . 'change_action.php';
include_once paths::MODEL_LOG . 'change_table.php';
include_once paths::MODEL_LOG . 'change_field.php';
include_once paths::MODEL_LOG . 'change_log.php';
include_once paths::MODEL_LOG . 'change_log_list.php';
include_once paths::MODEL_LOG . 'change_log_link_list.php';
include_once paths::MODEL_PHRASE . 'phrase_types.php';
include_once paths::MODEL_SYSTEM . 'job_type.php';
include_once paths::MODEL_SYSTEM . 'job_db.php';
include_once paths::MODEL_SYSTEM . 'job_list.php';
include_once paths::MODEL_SYSTEM . 'sys_log.php';
include_once paths::MODEL_SYSTEM . 'sys_log_db.php';
include_once paths::MODEL_SYSTEM . 'sys_log_status.php';
include_once paths::MODEL_SYSTEM . 'sys_log_level.php';
include_once paths::SHARED_ENUM . 'sys_log_functions.php';
include_once paths::MODEL_SYSTEM . 'system_time_list.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::MODEL_REF . 'ref_list.php';
include_once paths::MODEL_REF . 'ref_type.php';
include_once paths::MODEL_REF . 'source_type.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_log_sum_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_USER . 'user_official_type.php';
include_once paths::MODEL_VIEW . 'view_type.php';
include_once paths::MODEL_VIEW . 'view_link_type.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::HTML . 'pinned_pages.php';
include_once html_paths::REF . 'ref.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::EXECUTE . 'system_form.php';
include_once html_paths::EXECUTE . 'system_page.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once paths::EXPORT . 'phrase_data.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'user_profiles.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'Translator.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'protection_types.php';
include_once paths::SHARED_TYPES . 'share_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once test_paths::CONST . 'paths.php';
include_once test_paths::CONST . 'files.php';

// TODO Prio 2 activate
//use html\group\group as group_ui;


// load the system config for testing
include_once paths::SERVICE . 'config.php';

// load the other test utility modules (beside this base configuration module)
include_once test_paths::UTILS . 'test_system.php';
include_once test_paths::UTILS . 'test_db_link.php';
include_once test_paths::UTILS . 'test_user.php';
include_once test_paths::UTILS . 'test_user_sandbox.php';
include_once test_paths::UTILS . 'test_api.php';
include_once test_paths::UTILS . 'test_cleanup.php';

// load the unit testing modules
//include_once test_paths::UNIT . 'all_unit_tests.php';
include_once test_paths::UNIT . 'lib_tests.php';
include_once test_paths::UNIT . 'math_tests.php';
include_once test_paths::UNIT . 'system_tests.php';
include_once test_paths::UNIT . 'config_tests.php';
include_once test_paths::UNIT . 'ip_range_tests.php';
include_once test_paths::UNIT . 'sql_tests.php';
include_once test_paths::UNIT . 'pod_tests.php';
include_once test_paths::UNIT . 'user_tests.php';
include_once test_paths::UNIT . 'user_list_tests.php';
include_once test_paths::UNIT . 'sandbox_tests.php';
include_once test_paths::UNIT . 'type_tests.php';
include_once test_paths::UNIT . 'db_cache_tests.php';
include_once test_paths::UNIT . 'horizontal_tests.php';
include_once test_paths::UNIT . 'word_tests.php';
include_once test_paths::UNIT . 'word_list_tests.php';
include_once test_paths::UNIT . 'triple_tests.php';
include_once test_paths::UNIT . 'triple_list_tests.php';
include_once test_paths::UNIT . 'phrase_tests.php';
include_once test_paths::UNIT . 'phrase_list_tests.php';
include_once test_paths::UNIT . 'group_tests.php';
include_once test_paths::UNIT . 'group_list_tests.php';
include_once test_paths::UNIT . 'term_tests.php';
include_once test_paths::UNIT . 'term_list_tests.php';
include_once test_paths::UNIT . 'value_tests.php';
include_once test_paths::UNIT . 'value_list_tests.php';
include_once test_paths::UNIT . 'formula_tests.php';
include_once test_paths::UNIT . 'formula_calc_tests.php';
include_once test_paths::UNIT . 'formula_list_tests.php';
include_once test_paths::UNIT . 'formula_link_tests.php';
include_once test_paths::UNIT . 'result_tests.php';
include_once test_paths::UNIT . 'result_list_tests.php';
include_once test_paths::UNIT . 'element_tests.php';
include_once test_paths::UNIT . 'element_list_tests.php';
include_once test_paths::UNIT . 'figure_tests.php';
include_once test_paths::UNIT . 'figure_list_tests.php';
include_once test_paths::UNIT . 'expression_tests.php';
include_once test_paths::UNIT . 'view_tests.php';
include_once test_paths::UNIT . 'term_view_tests.php';
include_once test_paths::UNIT . 'view_list_tests.php';
include_once test_paths::UNIT . 'component_tests.php';
include_once test_paths::UNIT . 'component_link_tests.php';
include_once test_paths::UNIT . 'component_list_tests.php';
include_once test_paths::UNIT . 'component_link_list_tests.php';
include_once test_paths::UNIT . 'verb_tests.php';
include_once test_paths::UNIT . 'source_tests.php';
include_once test_paths::UNIT . 'source_list_tests.php';
include_once test_paths::UNIT . 'ref_tests.php';
include_once test_paths::UNIT . 'language_tests.php';
include_once test_paths::UNIT . 'job_tests.php';
include_once test_paths::UNIT . 'change_log_tests.php';
include_once test_paths::UNIT . 'sys_log_tests.php';
include_once test_paths::UNIT . 'pinned_pages_tests.php';
include_once test_paths::UNIT . 'install_steps_tests.php';
include_once test_paths::UNIT . 'server_admin_tests.php';
include_once test_paths::UNIT . 'import_tests.php';
include_once test_paths::UNIT . 'json_key_scan_tests.php';
include_once test_paths::UNIT . 'wikidata_tests.php';
include_once test_paths::UNIT . 'wikipedia_tests.php';
include_once test_paths::UNIT . 'db_setup_tests.php';

// load the testing functions for creating HTML code
//include_once test_paths::UNIT_UI . 'all_ui_tests.php';
include_once test_paths::UNIT_UI . 'horizontal_ui_tests.php';
include_once test_paths::UNIT_UI . 'system_view_ui_tests.php';
include_once test_paths::UNIT_UI . 'start_ui_read_tests.php';

// load the unit testing modules for the api
include_once test_paths::UNIT_API . 'api_tests.php';

// load the unit testing modules with database read only
//include_once test_paths::UNIT_READ . 'all_unit_read_tests.php';
include_once test_paths::UNIT_READ . 'system_read_tests.php';
include_once test_paths::UNIT_READ . 'system_views_read_tests.php';
include_once test_paths::UNIT_READ . 'sql_db_read_tests.php';
include_once test_paths::UNIT_READ . 'user_read_tests.php';
include_once test_paths::UNIT_READ . 'job_read_tests.php';
include_once test_paths::UNIT_READ . 'change_log_read_tests.php';
include_once test_paths::UNIT_READ . 'sys_log_read_tests.php';
include_once test_paths::UNIT_READ . 'horizontal_read_tests.php';
include_once test_paths::UNIT_READ . 'word_read_tests.php';
include_once test_paths::UNIT_READ . 'word_ui_read_tests.php';
include_once test_paths::UNIT_READ . 'word_list_read_tests.php';
include_once test_paths::UNIT_READ . 'triple_read_tests.php';
include_once test_paths::UNIT_READ . 'triple_list_read_tests.php';
include_once test_paths::UNIT_READ . 'verb_read_tests.php';
include_once test_paths::UNIT_READ . 'phrase_read_tests.php';
include_once test_paths::UNIT_READ . 'phrase_list_read_tests.php';
include_once test_paths::UNIT_READ . 'group_read_tests.php';
include_once test_paths::UNIT_READ . 'term_read_tests.php';
include_once test_paths::UNIT_READ . 'term_list_read_tests.php';
include_once test_paths::UNIT_READ . 'value_read_tests.php';
include_once test_paths::UNIT_READ . 'value_list_read_tests.php';
include_once test_paths::UNIT_READ . 'formula_read_tests.php';
include_once test_paths::UNIT_READ . 'formula_list_read_tests.php';
include_once test_paths::UNIT_READ . 'expression_read_tests.php';
include_once test_paths::UNIT_READ . 'element_list_read_tests.php';
include_once test_paths::UNIT_READ . 'element_group_read_tests.php';
include_once test_paths::UNIT_READ . 'result_list_read_tests.php';
include_once test_paths::UNIT_READ . 'view_read_tests.php';
include_once test_paths::UNIT_READ . 'view_list_read_tests.php';
include_once test_paths::UNIT_READ . 'component_read_tests.php';
include_once test_paths::UNIT_READ . 'component_list_read_tests.php';
include_once test_paths::UNIT_READ . 'source_read_tests.php';
include_once test_paths::UNIT_READ . 'ref_read_tests.php';
include_once test_paths::UNIT_READ . 'wikidata_read_tests.php';
include_once test_paths::UNIT_READ . 'share_read_tests.php';
include_once test_paths::UNIT_READ . 'protection_read_tests.php';
include_once test_paths::UNIT_READ . 'language_read_tests.php';
include_once test_paths::UNIT_READ . 'export_read_tests.php';
include_once test_paths::UNIT_READ . 'phrase_data_read_tests.php';
include_once test_paths::UNIT_READ . 'type_lists_ui_tests.php';

// load the testing functions that save data to the database
//include_once test_paths::UNIT_WRITE . 'all_unit_write_tests.php';
include_once test_paths::UNIT_WRITE . 'api_write_tests.php';
include_once test_paths::UNIT_WRITE . 'user_write_tests.php';
include_once test_paths::UNIT_WRITE . 'user_log_write_tests.php';
include_once test_paths::UNIT_WRITE . 'word_write_tests.php';
include_once test_paths::UNIT_WRITE . 'word_list_write_tests.php';
include_once test_paths::UNIT_WRITE . 'verb_write_tests.php';
include_once test_paths::UNIT_WRITE . 'triple_write_tests.php';
include_once test_paths::UNIT_WRITE . 'phrase_write_tests.php';
include_once test_paths::UNIT_WRITE . 'phrase_list_write_tests.php';
include_once test_paths::UNIT_WRITE . 'group_write_tests.php';
include_once test_paths::UNIT_WRITE . 'group_list_write_tests.php';
include_once test_paths::UNIT_WRITE . 'graph_tests.php';
include_once test_paths::UNIT_WRITE . 'term_write_tests.php';
include_once test_paths::UNIT_WRITE . 'value_write_tests.php';
include_once test_paths::UNIT_WRITE . 'source_write_tests.php';
include_once test_paths::UNIT_WRITE . 'ref_write_tests.php';
include_once test_paths::UNIT_WRITE . 'expression_write_tests.php';
include_once test_paths::UNIT_WRITE . 'formula_write_tests.php';
include_once test_paths::UNIT_WRITE . 'formula_link_write_tests.php';
include_once test_paths::UNIT_WRITE . 'formula_trigger_tests.php';
include_once test_paths::UNIT_WRITE . 'result_write_tests.php';
include_once test_paths::UNIT_WRITE . 'element_write_tests.php';
include_once test_paths::UNIT_WRITE . 'element_group_write_tests.php';
include_once test_paths::UNIT_WRITE . 'sys_log_write_tests.php';
include_once test_paths::UNIT_WRITE . 'db_cache_page_write_tests.php';
include_once test_paths::UNIT_WRITE . 'job_write_tests.php';
include_once test_paths::UNIT_WRITE . 'view_write_tests.php';
include_once test_paths::UNIT_WRITE . 'view_link_write_tests.php';
include_once test_paths::UNIT_WRITE . 'component_write_tests.php';
include_once test_paths::UNIT_WRITE . 'component_link_write_tests.php';
include_once test_paths::UNIT_WRITE . 'import_write_tests.php';
include_once test_paths::UNIT_WRITE . 'import_upload_write_tests.php';
include_once test_paths::UNIT_WRITE . 'export_write_tests.php';
include_once test_paths::UNIT_WRITE . 'update_put_write_tests.php';
include_once test_paths::UNIT_WRITE . 'xbrl_write_tests.php';
include_once test_paths::UNIT_WRITE . 'wikidata_write_tests.php';

include_once test_paths::UNIT_WRITE . 'test_word_display.php';
include_once test_paths::UNIT_WRITE . 'test_math.php';

//
//include_once test_paths::UTILS . 'all_tests.php';
include_once paths::MODEL_LOG_TEXT . 'text_log_format.php';
include_once paths::MODEL_LOG_TEXT . 'text_log_level.php';

// load the integration test functions
include_once test_paths::UNIT_INT . 'test_import.php';
include_once test_paths::UNIT_INT . 'test_export.php';

// load the test functions still in development
include_once test_paths::DEV . 'test_legacy.php';

include_once paths::SHARED_CONST_FIELDS . 'fields.php';


/*
 *   testing class - to check the words, values and formulas that should always be in the system
 *   -------------
*/

class test_base
{

    const string TEST_TYPE_CONTAINS = 'contains';
    const string TEST_TYPE_NOT = 'not';
    const string TEST_TYPE_CSV = 'csv';
    // the chars shown before and after an unexpected hit of assert_text_not_contains
    const int NOT_CONTAINS_CONTEXT = 100;
    // the test log shows a progress line after twice the response time target of config.yaml without a line,
    // so that a step that logs its own progress after each target period e.g. an import is not interrupted
    const int PROGRESS_FACTOR = 2;
    // the chars shown of the diff, the actual and the expected part of a failed test, so that a long json does not
    // flood the console; only the display is cut, the test always compares the complete result
    const int ERROR_PART_MAX_CHARS = 2000;
    // the result of the compare of a binary file e.g. a pdf if all bytes are the same, and the chars shown of both
    // files from the first differing byte, because a char diff of a large binary file can take hours
    const string BINARY_SAME = 'the same bytes';
    const int BINARY_DIFF_CONTEXT = 60;
    // the command that shows a file as git has committed it: the folder of the file, from which git finds the
    // repository, and the commit before the path of the file relative to that folder
    const string GIT = 'git';
    const string GIT_FOLDER = '-C';
    const string GIT_SHOW = 'show';
    const string GIT_COMMITTED = 'HEAD:./';
    // the id of a user that no database has, to test a refused owner change
    const int UNKNOWN_USER_ID = 2147483647;
    // the result of assert_page_complete for a complete page and the start of the result for a page that the pod has cut
    const string PAGE_COMPLETE = 'the page ends with its closing html tag';
    const string PAGE_CUT_AFTER = 'the page ends after the loading step ';
    const string FILE_EXT = '.sql';
    const string FILE_MYSQL = '_mysql';
    // the separator of the keys of the path to an id of a hand made sample e.g. "words/3/id"
    const string ID_PATH_SEP = '/';
    // the value of an "id" key of a json text; the quote before the key must not be escaped, so that a description
    // that names an "id" is not taken, and the value is a text in quotes or a number
    const string JSON_ID_PATTERN = '/(?<!\\\\)"id"\s*:\s*("(?:[^"\\\\]|\\\\.)*"|[^,\s}\]]+)/';


    /*
     * test const
     */

    // add this to the object name to test if it can be renamed
    const string EXT_RENAME = ' renamed';

    // the text part that every reserved test object name contains (e.g. 'System Test Word'); used to
    // detect the change log entry of an already deleted test row, whose related row can no longer be
    // loaded to check via the const arrays that it was a test row (see cleanup_change_log_deleted)
    const string TEST_ROW_NAME_PART = 'System Test ';


    /*
     * Setting that should be moved to the system config table
     */

    // switch for the email testing
    const bool TEST_EMAIL = FALSE; // if set to true an email will be sent in case of errors and once a day an "everything fine" email is send

    // the time of the test run end shown behind the number of test cases, so that the result
    // of a run can be told from an earlier run e.g. '6656 test cases at 12:13:14 2026-08-27'
    const string RESULT_TIME_FORMAT = 'H:i:s Y-m-d';
    const string RESULT_TIME_SEP = ' at ';
    // behind the number of errors in the summary of a run, which the install counts (script/install.sh and the
    // ansible role), because the test scripts end with the exit code 0 also after an error
    const string SUMMARY_TEST_ERRORS = ' test errors';
    const string SUMMARY_INTERNAL_ERRORS = ' internal errors';
    // the json fields of the result that a test group sends to the main run (test_processes)
    const string RESULT_TESTS = 'tests';
    const string RESULT_TIMEOUTS = 'timeouts';
    const string RESULT_ERRORS = 'errors';
    const string RESULT_INTERNAL = 'internal_errors';
    const string RESULT_TEXTS = 'error_texts';
    const string RESULT_FILES = 'updated_files';

    // max time expected for each function execution
    const float TIMEOUT_LIMIT = 0.03; // time limit for normal functions
    const float TIMEOUT_LIMIT_PAGE = 0.1;  // time limit for complete webpage
    const float TIMEOUT_LIMIT_FILE = 0.3;  // time limit for file reading function
    const float TIMEOUT_LIMIT_CALC = 0.5;  // time limit for calculations
    const float TIMEOUT_LIMIT_PAGE_SEMI = 0.6;  // time limit for complete webpage
    const float TIMEOUT_LIMIT_PAGE_LONG = 1.2;  // time limit for complete webpage
    const float TIMEOUT_LIMIT_DB = 0.2;  // time limit for database modification functions
    const float TIMEOUT_LIMIT_DB_MULTI = 0.9;  // time limit for many database modifications
    const int TIMEOUT_LIMIT_LONG = 3;    // time limit for complex functions
    const int TIMEOUT_LIMIT_LOGIN = 30;    // time limit for the admin login curl; the first page of a new pod takes up to 18 seconds and a login that the pod does not accept is answered without waiting for the limit
    const int TIMEOUT_LIMIT_IMPORT = 12;    // time limit for complex import tests in seconds
    const float TIMEOUT_TEST_INIT = 0.7;  // time limit to switch to a new test (maily to reset the timer)
    // the test name of the timeout of a section switch, which test_timing::timeouts reads back
    const string SWITCH_NAME = 'in switch from previous test';
    // TODO Prio 1 reduce!
    const float TIMEOUT_LOCALHOST = 1;  // max seconds that it should take to generate a view on localhost
    const int TIMEOUT_LIMIT_REST = 5;  // max seconds for a REST api call over http including the connection warmup of the first call and the config loading
    // the memory_limit of the php.ini of the served pod, above which a page ends without a message
    // because the pod does not display errors; the test run itself has no memory limit
    const int POD_MEMORY_LIMIT = 128 * 1024 * 1024;

    const string TEST_TIMESTAMP = '2024-04-05T08:35:30+00:00'; // fixed timestamp used for testing
    const int TEST_LOADING_SECONDS = 3; // fixed seconds since the request start of a loading page snapshot

    // prefix of the temp file that keeps the session cookie of a web test with a login
    const string COOKIE_FILE_PREFIX = 'zukunft_test_session_';


    public user $usr1; // the main user for testing
    public user $usr2; // a second testing user e.g. to test the user sandbox
    public user $usr_normal; // a user with the standard profile to test deny of admin functionality
    public user $usr_signup; // the system user to add new users to the database
    public user $usr_admin; // a user with the admin profile to test allow of admin functionality
    public user $usr_test_admin; // a second testing user e.g. to test the user sandbox
    public user $usr_system; // a user with the system profile to test allow of system functionality
    public user $usr_dev; // a virtual development user that is allowed to set the code id

    private float $exe_start_time; // time when the test run has started (end the end time of all tests)
    private float $section_start_time; // time when the test section has been started
    // the seconds without a test log line after which the log shows what runs: the response time target of config.yaml
    // times PROGRESS_FACTOR, so that the own progress lines of a step e.g. of an import are not interrupted
    private float $progress_sec = 0;
    private int $progress_ob_level = 0; // the output buffers of the test run itself, so that a progress line is never collected
    private string $last_test_name = ''; // so that a progress line names where the test run is
    private string $section_name = ''; // the last header or subheader, so that a progress line names the test step
    // the test groups that run at the same time incl. this one, because they share the cpu and the database
    private int $parallel_groups = 1;

    // the counter of the error for the summery
    private int $error_counter;
    private int $timeout_counter;
    private int $total_tests;

    public string $name;
    public string $resource_path;

    // the snapshot files written by assert_view, so that delete_unused_files can remove the
    // files of an object id that is not tested any more e.g. after a phrase id re-baseline
    public array $updated_files = [];

    // list with all prepared sql queries to check if the name is unique
    public array $unique_sql_names;

    public int $seq_nbr;

    // the type lists of the frontend for a view test without a given context, loaded once per
    // test run from the api, because the types do not change during a test run
    private ?type_lists_ui $typ_lst_cache_ui = null;

    public text_log_format $format = text_log_format::TEXT;
    public text_log_level $level = text_log_level::TIMEOUT;


    function __construct()
    {
        global $cfg;

        // init the times to be able to detect potential timeouts
        $this->exe_start_time = microtime(true);
        $this->section_start_time = microtime(true);

        // reset the error counters
        $this->error_counter = 0;
        $this->timeout_counter = 0;
        $this->total_tests = 0;

        $this->unique_sql_names = [];

        $this->seq_nbr = 0;

        $this->name = '';
        $this->resource_path = '';

        // load the test config
        //$this->format = text_log_format::from($cfg->get_by([words::TEST, triples::OUTPUT_FORMAT]));
        //$this->level = level::from($cfg->get_by([words::TEST, words::LEVEL]));
        $target_names = [triples::RESPONSE_TIME, words::TARGET, words::FRONTEND, words::BEHAVIOUR];
        $this->progress_sec = self::PROGRESS_FACTOR * (float)($cfg?->get_by($target_names,
                def_shared::FALLBACK_RESPONSE_TIME_TARGET) ?? def_shared::FALLBACK_RESPONSE_TIME_TARGET);
        $this->progress_ob_level = ob_get_level();
        $this->attach_progress();
    }

    /**
     * let the backend timing and the frontend steps write a progress line to the test log, so that the log shows
     * what a long test does; called again by each assert and after a new frontend cache (test_lib::ui_test_cache),
     * because a test may replace the frontend cache and the line names the test object that runs
     *
     * @return void
     */
    function attach_progress(): void
    {
        global $sys;
        global $ui_sys;
        // the line as a closure, so that the detail of a frontend step e.g. the result that is calculated is
        // only built if a line is due
        $running = fn(string $step, ?Closure $detail = null) => $this->progress(fn() => self::progress_text(
            $this->section_name, $this->last_test_name, microtime(true) - $this->section_start_time,
            self::step_with_detail($step, $detail)));
        if ($sys?->times != null) {
            // the backend step with the sql that runs and its first parameters e.g. "db_read of sql word_by_id with 12"
            $times = $sys->times;
            $sys->times->on_switch = fn(string $step) => $running($times->sql_step($step));
        }
        if ($ui_sys != null) {
            $ui_sys->on_step = $running;
        }
    }

    /**
     * @param string $section the header or subheader of the test step that runs e.g. "unit ui system views"
     * @param string $last_test the name of the last test, empty before the first test
     * @param float $sec the seconds since the last test
     * @param string $step the backend or frontend step that runs, with the sql as its last part
     * @return string the progress line that names the test step first and the sql last
     *                e.g. 'db read phrase data after "a word is loaded", 2.1 sec, running db_read of sql word_by_id'
     */
    static function progress_text(string $section, string $last_test, float $sec, string $step): string
    {
        $where = trim($section);
        if ($last_test != '') {
            $where = trim($where . ' after "' . $last_test . '"');
        }
        return implode(', ', array_filter([$where, round($sec, 1) . ' sec', 'running ' . $step]));
    }

    /**
     * @param string $step the name of the step that runs e.g. "calculator copies"
     * @param Closure|null $detail returns the data that the step works on e.g. 'round 2: "x" (14 open)'; null for none
     * @return string the step with its detail e.g. 'calculator copies round 2: "x" (14 open)'
     */
    static function step_with_detail(string $step, ?Closure $detail): string
    {
        return trim($step . ' ' . ($detail === null ? '' : $detail()));
    }

    /**
     * write a progress line if the test log has had no line for twice the response time target of config.yaml
     *
     * @param string|Closure $text what runs at the moment, or a closure that returns it and is called only if a
     *                             line is due, because the text can be costly e.g. the name of a result
     * @return bool true if the progress line has been written
     */
    function progress(string|Closure $text): bool
    {
        global $log_txt;
        global $sys;
        // and not shortly after a line of the system log e.g. the own progress of an import
        $sys_log = isset($sys->log_txt) ? $sys->log_txt : null;
        // never within a collected output e.g. the echoed answer of an api call, which the line would change
        $due = (ob_get_level() <= $this->progress_ob_level
            and ($log_txt?->progress_due($this->progress_sec, $sys_log) ?? false));
        if ($due) {
            $line = $text instanceof Closure ? $text() : $text;
            $due = $log_txt->progress('progress ' . $line, $this->progress_sec, $sys_log);
        }
        return $due;
    }

    function set_users(): void
    {
        $msg = new user_message();

        // create the system test user to simulate the user sandbox
        // e.g. a value owned by the first user cannot be adjusted by the second user instead a user-specific value is created
        // instead a user-specific value is created
        // for testing $usr is the user who has started the test ans $usr1 and $usr2 are the users used for simulation
        $this->usr1 = new user();
        $this->usr1->load_by_name(users::SYSTEM_TEST_NAME, $msg);

        $this->usr2 = new user();
        $this->usr2->load_by_name(users::SYSTEM_TEST_PARTNER_NAME, $msg);

        // TODO Prio 2 use SYSTEM_TEST_ADMIN_NAME
        $this->usr_admin = new user();
        $this->usr_admin->load_by_name(users::SYSTEM_ADMIN_NAME, $msg);

        $this->usr_system = new user();
        $this->usr_system->load_by_name(users::SYSTEM_NAME, $msg);

        $this->usr_normal = new user();
        $this->usr_normal->load_by_name(users::SYSTEM_TEST_NORMAL_NAME, $msg);

        $this->usr_signup = new user();
        $this->usr_signup->load_by_code_id(users::SYSTEM_SIGNUP_CODE_ID, $msg);

        // fail fast if an essential test user is missing (id 0): otherwise a write test creates data
        // owned by a non-existent user and only fails ~200 seconds later deep in create_test_words with
        // a changes.user_id foreign key error (see docs/llm/coding.md, never fail silently). the usual
        // cause is a database not set up from an empty users table, so the system user (id 1) was never
        // created, because user::create_system_user only runs while the users table is still empty
        $essential_users = [
            users::SYSTEM_TEST_NAME => $this->usr1,
            users::SYSTEM_TEST_PARTNER_NAME => $this->usr2,
            users::SYSTEM_ADMIN_NAME => $this->usr_admin,
            users::SYSTEM_NAME => $this->usr_system,
            users::SYSTEM_TEST_NORMAL_NAME => $this->usr_normal,
        ];
        foreach ($essential_users as $usr_name => $usr) {
            if ($usr->id <= 0) {
                log_err('essential test user "' . $usr_name . '" not found in the database; '
                    . 'recreate the test database from an empty users table so the system users get their fixed ids');
            }
        }

        $msg = new user_message();
        $msg->usr = $this->usr_admin;

        $t_usr = new test_users();
        $this->usr_dev = $t_usr->user_dev($msg);

    }


    /*
     * set and get
     */

    function start_time(): float
    {
        return $this->exe_start_time;
    }


    /*
     * Display functions
     */

    /**
     * the HTML code to display the header text
     */
    function header(string $header_text, string $base_url = ''): void
    {
        global $log_txt;
        // the frontend times of the previous section are booked before its times are reset
        frontend::book_times();
        $this->check_time_section($header_text);
        $log_txt->header($header_text, $base_url);
        $this->section_name = $header_text;

        // reset the test timer to avoid timeouts due to a delay in previous tests
        $new_start_time = microtime(true);
        $since_start = $new_start_time - $this->section_start_time;
        // a section switch warms up the db and cache and may follow a slow localhost view render,
        // so a long timeout is used to avoid a false timeout
        $exe_max_time = test_base::TIMEOUT_LIMIT_LONG;
        if ($this->is_timeout($since_start, $exe_max_time)) {
            $log_txt->echo_log($this->time_msg(self::SWITCH_NAME, $since_start, $exe_max_time));
        }
        $this->section_start($new_start_time);
    }

    /**
     * start a new measurement section: the section timer and the measured times per category are
     * restarted together, so that a timeout report shows only the times of the reported section
     *
     * @param float $start_time the start time of the new section
     * @return void
     */
    private function section_start(float $start_time): void
    {
        global $sys;
        $this->section_start_time = $start_time;
        $sys->times->reset_section();
    }

    /**
     * reset the section timer after a known one-time heavy operation (e.g. the complete database
     * recreation) so that its duration is not charged to the next test section as a false timeout
     *
     * @return void
     */
    function reset_section_timer(): void
    {
        $this->section_start(microtime(true));
    }

    private function time_msg(
        string $test_name,
        float  $duration,
        float  $exe_max_time
    ): string
    {
        $msg = '';
        if ($this->is_timeout($duration, $exe_max_time)) {
            // the seconds and the limit end the test name, so that test_timing::timeouts can read the name back
            $msg .= $this->timeout_msg() . $test_name . $this->limit_text($duration, $exe_max_time);
            $msg .= $this->timeout_explain($duration);
            $this->timeout_counter++;
        } else {
            $msg .= $this->ok_msg($test_name);
        }
        return $msg;
    }

    private function timeout_msg(): string
    {
        $msg = '';
        if ($this->format == text_log_format::TEXT) {
            $msg .= 'timeout: ';
        } else {
            $msg .= '<p style="color:orange">timeout</p><p>';
        }
        return $msg;
    }

    /**
     * @param float $expected the seconds of the test
     * @return string the time categories of the test e.g. ", section db_read: 3.1 sec", empty if none is measured
     */
    private function timeout_explain(float $expected): string
    {
        global $sys;
        $result = '';
        // a test without the system timer e.g. of a command line report has no time categories
        if ($sys?->times != null) {
            $report = $sys->times->section_report($expected);
            if ($report != '') {
                $result = ', ' . $report;
            }
        }
        return $result;
    }

    /**
     * @param float $duration the seconds of the test
     * @param float $exe_max_time the seconds that the test may take
     * @return string the seconds and the limit of a timeout e.g. ", took 4.5 of max 2 sec"
     */
    private function limit_text(float $duration, float $exe_max_time): string
    {
        $limit = self::timeout_limit($exe_max_time, $this->parallel_groups);
        return ', took ' . round($duration, 4) . ' of max ' . round($limit, 4) . ' sec';
    }

    private function ok_msg(string $test_name): string
    {
        $msg = '';
        if ($this->level == text_log_level::ALL) {
            if ($this->format == text_log_format::TEXT) {
                $msg .= 'ok ' . $test_name;
            } else {
                $msg .= '<p style="color:green">ok</p><p>' . $test_name;
            }
        }
        return $msg;
    }

    private
    function is_timeout(float $duration, float $exe_max_time): bool
    {
        return self::exceeds_limit($duration, $exe_max_time, $this->parallel_groups);
    }

    /**
     * @param float $duration the seconds of the test
     * @param float $exe_max_time the seconds that the test may take if it runs alone
     * @param int $groups the test groups that run at the same time incl. the one of the test
     * @return bool true if the test has taken longer than its limit times the groups, so that a timeout line is due
     */
    static function exceeds_limit(float $duration, float $exe_max_time, int $groups): bool
    {
        return $duration > self::timeout_limit($exe_max_time, $groups);
    }

    /**
     * @param float $exe_max_time the seconds that the test may take if it runs alone
     * @param int $groups the test groups that run at the same time incl. the one of the test
     * @return float the seconds that the test may take, because the groups share the cpu and the database
     */
    static function timeout_limit(float $exe_max_time, int $groups): float
    {
        return $exe_max_time * max(1, $groups);
    }

    /**
     * @param int $groups the test groups that run at the same time incl. this one e.g. 1 after the parallel groups
     * @return void
     */
    function set_parallel_groups(int $groups): void
    {
        $this->parallel_groups = $groups;
    }

    private
    function duration_text(float $duration): string
    {
        return ', took ' . round($duration, 4) . ' seconds';
    }

    /**
     * the HTML code to display the subheader text
     */
    function subheader(string $header_text): void
    {
        global $log_txt;
        $this->check_time_section($header_text);
        $log_txt->header($header_text);
        $this->section_name = $header_text;
    }

    /**
     * switch the debug level e.g. on for one slow test step, so that the steps of the frontend and
     * each api call are logged with their seconds, and back to the level before after the step
     *
     * @param int $level the new debug level e.g. url_var::DEBUG_LEVEL_COMPLEX_FUNCTION
     * @return int the debug level before, to switch back to it
     */
    function set_debug(int $level): int
    {
        global $debug;
        global $ui_sys;
        $before = (int)$debug;
        $debug = $level;
        // the frontend reads the level from its request cache, like http/view.php sets it
        if ($ui_sys != null) {
            $ui_sys->debug = $level;
        }
        return $before;
    }

    /**
     * write a progress line of a long test step to the test log
     * with the seconds since the previous log line, so that a slow step is visible
     *
     * @param string $step_text the description of the step that has just been done
     * @return void
     */
    function step(string $step_text): void
    {
        global $log_txt;
        $log_txt->echo_text_log($step_text . ' (' . $log_txt->since_last() . ')');
    }

    /**
     * report a time section that the tests before the given header have left open, because
     * it would count the time of all following tests e.g. a switch(X) without its switch()
     *
     * @param string $header_text the header of the following tests to name where it has been found
     * @return void
     */
    private function check_time_section(string $header_text): void
    {
        global $sys;
        $problem = self::time_section_problem($sys->times);
        if ($problem != '') {
            $this->assert('the time sections are ended before ' . $header_text, $problem, '');
            // continue with the base section, so that only the tests that left it open are reported
            $sys->times->switch(system_time_type::DEFAULT);
        }
    }

    /**
     * @param system_time_list $times the time sections of the test run
     * @return string the problem if not the base section of the test run is counted, otherwise
     *                an empty string
     */
    static function time_section_problem(system_time_list $times): string
    {
        $result = '';
        $cur = $times->current();
        if ($cur == '') {
            $result = 'no time section is counted, because a section has been ended once too often';
        } elseif ($cur != system_time_type::DEFAULT) {
            $result = 'the time section ' . $cur . ' has not been ended';
        }
        return $result;
    }


    /**
     * check if the test result is as expected and display the test result to an admin user
     * TODO Prio 2 replace all dsp calls with this but the
     * TODO Prio 2 the first parameter should almost always be $ts . $test_name
     *
     * @param string $test_name (unique) description of the test
     * @param string|bool|array|null $result the actual result
     * @param string|bool|array|null $target the expected result
     * @param float $exe_max_time the expected max time to create the result
     * @param string $comment
     * @param string $test_type
     * @return bool true is the result is fine
     */
    function assert(
        string                 $test_name,
        string|bool|array|null $result,
        string|bool|array|null $target = '',
        float                  $exe_max_time = self::TIMEOUT_LIMIT,
        string                 $comment = '',
        string                 $test_type = ''
    ): bool
    {
        // init the test result vars
        $lib = new library();

        // the result should never be null, but if, check it here not on each test
        if ($result === null) {
            $result = '';
            $comment .= 'result of test ' . $test_name . ' has been null';
        }
        $result = $this->pod_neutral($result);
        $target = $this->pod_neutral($target);

        // do the compare depending on the type; a mismatch of a large html snapshot
        // triggers an expensive diff, so book the compare time to its own section
        // instead of inflating not_specified in the time report
        global $sys;
        $sys->times->switch(system_time_type::TEST_DIFF);
        if ($test_type == self::TEST_TYPE_CONTAINS) {
            $msg = $lib->explain_missing($result, $target);
        } elseif ($test_type == self::TEST_TYPE_NOT) {
            $msg = $lib->not_msg($result, $target);
        } elseif ($test_type == self::TEST_TYPE_CSV) {
            $msg = $lib->csv_diff_msg($result, $target);
        } else {
            $msg = $lib->diff_msg($result, $target);
        }
        $sys->times->switch();

        // remove html colors to avoid misleading check display colors
        $msg = $this->test_remove_color($msg);

        // check if the test has been fine
        if ($msg == '') {
            $test_result = true;
        } else {
            $test_result = false;
        }

        // add info level comments to the result after the
        if ($comment <> '') {
            $test_name .= ' (' . $comment . ')';
        }

        return $this->assert_dsp($test_name, $test_result, $target, $result, $msg, $exe_max_time);
    }

    /**
     * replace the name of this pod by the default name, which the expected files have, so that the tests can run on a
     * pod with any name and never write the name of this pod to an expected file
     *
     * @param string|bool|array|null $value a test result e.g. the html code of a page or an api message
     * @param string $pod_name the name of the pod that has created the result
     * @return string|bool|array|null the result as a pod with the default name creates it
     */
    function pod_neutral(string|bool|array|null $value, string $pod_name = POD_NAME): string|bool|array|null
    {
        if ($pod_name != POD_NAME_FALLBACK) {
            if (is_string($value)) {
                $value = str_replace($pod_name, POD_NAME_FALLBACK, $value);
            } elseif (is_array($value)) {
                array_walk_recursive($value, function (mixed &$item) use ($pod_name): void {
                    if (is_string($item)) {
                        $item = str_replace($pod_name, POD_NAME_FALLBACK, $item);
                    }
                });
            }
        }
        return $value;
    }

    /**
     * check the object nor the id and nor the name is used
     *
     * @param string $test_name (unique) description of the test
     * @param string|array|null $result the actual result
     * @param string|array|null $target the expected result
     * @return bool the load object to use it for more tests
     */
    function assert_not(
        string            $test_name,
        string|array|null $result,
        string|array|null $target = '',
        float             $exe_max_time = self::TIMEOUT_LIMIT
    ): bool
    {
        return $this->assert($test_name, $result, $target
            , $exe_max_time, '', self::TEST_TYPE_NOT);
    }

    /**
     * check if the result is true and format the result as a string
     *
     * @param string $msg (unique) description of the test
     * @param bool $result the result of the previously called test
     * @return bool true is the result is fine
     */
    function assert_true(
        string $msg,
        bool   $result,
        float  $exe_max_time = self::TIMEOUT_LIMIT
    ): bool
    {
        if ($result === true) {
            return true;
        } else {
            return $this->assert_dsp($msg, false, 'true', 'false', '', $exe_max_time);
        }
    }

    /**
     * check if the result is identical to the target including its type e.g. that a numeric text id
     * has become a number; both are shown with their type, because the text "1" and the number 1 look the same,
     * also a text that can be empty e.g. the description of a ref, which assert does not accept as expected null
     *
     * @param string $msg (unique) description of the test
     * @param int|string|null $result the result of the previously called test
     * @param int|string|null $target the expected result
     * @return bool true is the result is fine
     */
    function assert_same(
        string          $msg,
        int|string|null $result,
        int|string|null $target
    ): bool
    {
        $ok = true;
        if ($result !== $target) {
            $ok = $this->assert_dsp($msg, false, var_export($target, true), var_export($result, true), '');
        }
        return $ok;
    }

    /**
     * check if the result is null
     *
     * @param string $msg (unique) description of the test
     * @param string|int|object|null $result the result of the previously called test e.g. the translations of an object
     * @return bool true is the result is fine
     */
    function assert_null(
        string                 $msg,
        string|int|object|null $result,
        float                  $exe_max_time = self::TIMEOUT_LIMIT
    ): bool
    {
        if ($result === null) {
            return true;
        } else {
            // an object is shown by its class, because the result display shows a text
            if (is_object($result)) {
                $result = $result::class;
            }
            return $this->assert_dsp($msg, false, 'null', $result, '', $exe_max_time);
        }
    }

    /**
     * check that the result is not null e.g. that a search has found an object
     *
     * @param string $msg (unique) description of the test
     * @param mixed $result the result of the previously called test
     * @param string $searched what the test has searched e.g. the name of the object, shown if the result is null
     * @return bool true is the result is fine
     */
    function assert_not_null(
        string $msg,
        mixed  $result,
        string $searched,
        float  $exe_max_time = self::TIMEOUT_LIMIT
    ): bool
    {
        $ok = true;
        if ($result === null) {
            $ok = $this->assert_dsp($msg, false, $searched, 'null', '', $exe_max_time);
        }
        return $ok;
    }

    /**
     * check if the user message does not contain any error messages
     *
     * @param string $msg (unique) description of the test
     * @param user_message|user_message_ui $usr_msg the backend or frontend message collected during the test
     * @return bool true is the result is fine
     */
    function assert_msg(
        string                       $msg,
        user_message|user_message_ui $usr_msg,
        float                        $exe_max_time = self::TIMEOUT_LIMIT
    ): bool
    {
        if ($usr_msg->is_ok()) {
            return true;
        } else {
            // the backend message offers the full text, the frontend message the shared text()
            // TODO Prio 1 switch to ->text() for both
            $msg_txt = $usr_msg instanceof user_message
                ? $usr_msg->all_message_text()
                : $usr_msg->text();
            // e.g. a plain text of the backend, which the shared text() does not include yet
            if ($msg_txt == '' and $usr_msg instanceof user_message_ui) {
                $msg_txt = $usr_msg->get_last_message();
            }
            return $this->assert_dsp($msg, false, true, $msg_txt, '', $exe_max_time);
        }
    }

    /**
     * check that the user message reports the expected error and clear it for the next test
     *
     * the counterpart of assert_msg for a test that is meant to fail: it checks that the
     * message is not ok and that it names the expected problem, so a test cannot pass on the
     * wrong error. the message is reset in every case - also if the error is missing or is
     * another one - because the next test has to start from a clean message
     * (testing.md "created once and reset after each checked test")
     *
     * @param string $msg (unique) description of the test
     * @param user_message|user_message_ui $usr_msg the backend or frontend message collected during the test
     * @param string $expected the text that the reported message is expected to contain
     * @param float $exe_max_time the expected max time to create the result
     * @return bool true if the expected error has been reported
     */
    function assert_msg_false(
        string                       $msg,
        user_message|user_message_ui $usr_msg,
        string                       $expected,
        float                        $exe_max_time = self::TIMEOUT_LIMIT
    ): bool
    {
        $msg_txt = $usr_msg->text();
        $usr_msg->reset();
        return $this->assert_text_contains($msg, $msg_txt, $expected, $exe_max_time);
    }

    /**
     * check that the frontend message does not report the given message id, e.g. no missing chart column
     *
     * unlike assert_false the failure shows the text of the message, so that the reported problem can be seen
     *
     * @param string $msg (unique) description of the test
     * @param user_message_ui $usr_msg the frontend message collected during the test
     * @param msg_id $id the id of the message that must not be reported
     * @return bool true if the message id has not been reported
     */
    function assert_msg_id_not(string $msg, user_message_ui $usr_msg, msg_id $id): bool
    {
        $result = true;
        if ($usr_msg->has_msg_id($id)) {
            $result = $this->assert_dsp($msg, false, $id->value . ' not reported', $usr_msg->text(), '');
        }
        return $result;
    }

    /**
     * check that a call reports the expected internal error on its message, which is then neither written to the
     * system log nor counted as an internal error of the test run (see Message::log_test_only)
     *
     * @param string $test_name (unique) description of the test
     * @param callable $call the call that is expected to report the internal error on the given message
     * @param string $expected the text that the reported error is expected to contain
     * @param user_message|user_message_ui $msg the message that the call reports to, which carries the test-only flag
     * @return bool true if the expected error has been reported
     */
    function assert_log_err(string $test_name, callable $call, string $expected, user_message|user_message_ui $msg): bool
    {
        $msg->log_test_only = true;
        $msg->log_test_txt = '';
        $call();
        $msg->log_test_only = false;
        return $this->assert_text_contains($test_name, $msg->log_test_txt, $expected);
    }

    /**
     * check if the result is false and format the result as a string
     *
     * @param string $msg (unique) description of the test
     * @param bool $result the result of the previously called test
     * @return bool true is the result is fine
     */
    function assert_false(
        string $msg,
        bool   $result
    ): bool
    {
        if ($result === false) {
            return true;
        } else {
            return $this->assert_dsp($msg, false, 'false', 'true', '');
        }
    }

    /**
     * check if the result text is empty
     * e.g. because the result string is a different message
     *
     * @param string $msg (unique) description of the test
     * @param string $err_message the error message which is expected to be an empty string
     * @return bool true is the result is fine
     */
    function assert_empty(
        string $msg,
        string $err_message,
        string $result_str = '',
        string $target_str = ''
    ): bool
    {
        if ($err_message == '') {
            return true;
        } else {
            return $this->assert_dsp($msg . ' ' . $err_message, false, $target_str, $result_str, $err_message);
        }
    }

    /**
     * the url vars that a browser posts for the given form fields: an input with its value, a checkbox only
     * if it is checked and a selector with its selected entry, but no disabled field and no field of a disabled
     * fieldset; a later field with the same name wins
     * e.g. to check the reference and triple rows of an edit or add form (see reference_ui_tests and word_ui_tests)
     *
     * @param string $html the html code of the form fields
     * @return array the posted url vars e.g. ['6a1' => 'u', '6ek1' => 'Q395']
     */
    function posted_vars(string $html): array
    {
        $dom = new DOMDocument();
        // the html5 tags are unknown to libxml, which reports them but reads the fields anyway
        $use_errors = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $html);
        libxml_clear_errors();
        libxml_use_internal_errors($use_errors);
        $result = [];
        foreach ($dom->getElementsByTagName('input') as $input) {
            $is_box = $input->getAttribute('type') == html_base::INPUT_CHECKBOX;
            if ($input->getAttribute('name') != '' and (!$is_box or $input->hasAttribute('checked'))
                and !$this->is_disabled_field($input)) {
                $result[$input->getAttribute('name')] = $input->getAttribute('value');
            }
        }
        foreach ($dom->getElementsByTagName('select') as $select) {
            foreach ($select->getElementsByTagName('option') as $option) {
                if ($option->hasAttribute('selected') and !$this->is_disabled_field($select)) {
                    $result[$select->getAttribute('name')] = $option->getAttribute('value');
                }
            }
        }
        return $result;
    }

    /**
     * @param DOMElement $field an input or select of the form
     * @return bool true if the browser does not post the field, because it or a fieldset around it is disabled
     */
    private function is_disabled_field(DOMElement $field): bool
    {
        $result = $field->hasAttribute(html_base::DISABLED);
        $parent = $field->parentNode;
        while (!$result and $parent instanceof DOMElement) {
            $result = ($parent->tagName == html_base::FIELDSET and $parent->hasAttribute(html_base::DISABLED));
            $parent = $parent->parentNode;
        }
        return $result;
    }

    /**
     * check if the result text contains at least the target text
     *
     * @param string $msg (unique) description of the test
     * @param string $haystack the expected result
     * @param string $needle the actual result
     * @param float $exe_max_time the expected max time to create the result
     * @param string $comment
     * @param string $test_type
     * @return bool true is the result is fine
     */
    function assert_text_contains(
        string $msg,
        string $haystack,
        string $needle,
        float  $exe_max_time = self::TIMEOUT_LIMIT,
        string $comment = '',
        string $test_type = ''): bool
    {
        $haystack = $this->pod_neutral($haystack);
        $needle = $this->pod_neutral($needle);
        $pos = strpos($haystack, $needle);
        if ($pos !== false) {
            $needle = $haystack;
        }
        return $this->assert($msg, $haystack, $needle, $exe_max_time, $comment, $test_type);
    }

    /**
     * check that the result text ends with the target text
     * e.g. that a shortened list ends with the "... and n more" tail
     *
     * @param string $msg (unique) description of the test
     * @param string $haystack the actual result
     * @param string $needle the text that is expected at the end of the haystack
     * @param float $exe_max_time the expected max time to create the result
     * @param string $comment
     * @return bool true if the haystack ends with the needle
     */
    function assert_text_ends(
        string $msg,
        string $haystack,
        string $needle,
        float  $exe_max_time = self::TIMEOUT_LIMIT,
        string $comment = ''): bool
    {
        if (str_ends_with(trim($haystack), $needle)) {
            $result = $needle;
        } else {
            $result = $haystack;
        }
        return $this->assert($msg, $result, $needle, $exe_max_time, $comment);
    }

    /**
     * check that the result text starts with the target text
     * e.g. that an answer is a pdf file and not an error page
     *
     * @param string $msg (unique) description of the test
     * @param string $haystack the actual result
     * @param string $needle the text that is expected at the start of the haystack
     * @param float $exe_max_time the expected max time to create the result
     * @return bool true if the haystack starts with the needle
     */
    function assert_text_starts(
        string $msg,
        string $haystack,
        string $needle,
        float  $exe_max_time = self::TIMEOUT_LIMIT): bool
    {
        $result = $haystack;
        if (str_starts_with($haystack, $needle)) {
            $result = $needle;
        }
        return $this->assert($msg, $result, $needle, $exe_max_time);
    }

    /**
     * a read only field value as system_form::show_field_labeled creates it e.g. 'Plural: are',
     * so that the expected text of a test does not repeat the label text and stays independent
     * of the translation
     *
     * @param msg_id $ui_msg_code_id the message id of the field label
     * @param string $value the expected field value behind the label
     * @return string the expected text of the read only field
     */
    function labeled(msg_id $ui_msg_code_id, string $value): string
    {
        global $mtr;
        return $mtr->txt($ui_msg_code_id) . def_shared::FALLBACK_LABEL_SEPARATOR . $value;
    }

    /**
     * check that the first text appears before the second text in the result
     *
     * @param string $msg (unique) description of the test
     * @param string $haystack the actual result that should contain both texts
     * @param string $first the text expected to appear first
     * @param string $second the text expected to appear after the first text
     * @return bool true if both texts are found in the expected order
     */
    function assert_text_order(
        string $msg,
        string $haystack,
        string $first,
        string $second): bool
    {
        $target = $first . ' before ' . $second;
        $pos_first = strpos($haystack, $first);
        $pos_second = strpos($haystack, $second);
        if ($pos_first !== false and $pos_second !== false and $pos_first < $pos_second) {
            $result = $target;
        } else {
            $result = $haystack;
        }
        return $this->assert($msg, $result, $target);
    }

    /**
     * check that the result text does NOT contain the given needle
     *
     * @param string $msg (unique) description of the test
     * @param string $haystack the actual result
     * @param string $needle the text that is expected to be absent from the haystack
     * @param float $exe_max_time the expected max time to create the result
     * @param string $comment
     * @return bool true if the needle is absent from the haystack
     */
    function assert_text_not_contains(
        string $msg,
        string $haystack,
        string $needle,
        float  $exe_max_time = self::TIMEOUT_LIMIT,
        string $comment = ''): bool
    {
        $pos = strpos($haystack, $needle);
        $result = '';
        $diff = '';
        if ($pos !== false) {
            // only the text around the first hit, because the haystack is often a whole html page
            $start = max(0, $pos - self::NOT_CONTAINS_CONTEXT);
            $result = substr($haystack, $start, $pos - $start + strlen($needle) + self::NOT_CONTAINS_CONTEXT);
            $diff = '"' . $needle . '" found at position ' . $pos;
        }
        if ($comment != '') {
            $msg .= ' (' . $comment . ')';
        }
        return $this->assert_dsp($msg, $pos === false, 'a text without ' . $needle, $result, $diff, $exe_max_time);
    }

    /**
     * check that the array has the given key e.g. that the api json contains a field
     * the keys of the array are reported, so that a failure shows which key is missing on which array
     *
     * @param string $msg (unique) description of the test
     * @param string|int $key the key that is expected in the array
     * @param array $vars the actual array e.g. the result of api_json_array
     * @param float $exe_max_time the expected max time to create the result
     * @return bool true if the array has the key
     */
    function assert_key_exists(
        string     $msg,
        string|int $key,
        array      $vars,
        float      $exe_max_time = self::TIMEOUT_LIMIT): bool
    {
        $found = array_key_exists($key, $vars);
        $diff = '';
        if (!$found) {
            $diff = 'key "' . $key . '" missing';
        }
        $target = 'an array with the key ' . $key;
        return $this->assert_dsp($msg, $found, $target, $this->key_list_text($vars), $diff, $exe_max_time);
    }

    /**
     * check that the array does NOT have the given key e.g. that an empty field is not sent
     * the keys of the array are reported, so that a failure shows which key is unexpected on which array
     *
     * @param string $msg (unique) description of the test
     * @param string|int $key the key that is expected to be absent from the array
     * @param array $vars the actual array e.g. the result of api_json_array
     * @param float $exe_max_time the expected max time to create the result
     * @return bool true if the array does not have the key
     */
    function assert_key_not_exists(
        string     $msg,
        string|int $key,
        array      $vars,
        float      $exe_max_time = self::TIMEOUT_LIMIT): bool
    {
        $found = array_key_exists($key, $vars);
        $diff = '';
        if ($found) {
            $diff = 'key "' . $key . '" found';
        }
        $target = 'an array without the key ' . $key;
        return $this->assert_dsp($msg, !$found, $target, $this->key_list_text($vars), $diff, $exe_max_time);
    }

    /**
     * the keys of an array as one text, so that a failed key assert shows on which array the key is missing or found
     *
     * @param array $vars the actual array e.g. the result of api_json_array
     * @return string the keys of the array separated by a comma e.g. "id, name"
     */
    private function key_list_text(array $vars): string
    {
        return implode(', ', array_keys($vars));
    }

    /**
     * check that the actual number is not bigger than the given max e.g. the size of an api answer
     *
     * @param string $msg (unique) description of the test
     * @param int $max the biggest accepted number
     * @param int $actual the actual number
     * @param float $exe_max_time the expected max time to create the result
     * @return bool true if the actual number is not bigger than the max
     */
    function assert_max(string $msg, int $max, int $actual, float $exe_max_time = self::TIMEOUT_LIMIT): bool
    {
        // a number within the limit is compared with itself, a bigger one with the limit, so that
        // a failure shows the actual number next to the max
        $target = $actual;
        if ($actual > $max) {
            $target = $max;
        }
        return $this->assert($msg, (string)$actual, (string)$target, $exe_max_time);
    }

    /**
     * check if the actual number is bigger than the given min
     *
     * @param string $msg (unique) description of the test
     * @param int $min the minimal expected number
     * @param int $actual the actual number
     * @param float $exe_max_time the expected max time to create the result
     * @param string $comment
     * @param string $test_type
     * @return bool true is the result is fine
     */
    function assert_greater(
        string $msg,
        int    $min,
        int    $actual,
        float  $exe_max_time = self::TIMEOUT_LIMIT,
        string $comment = '',
        string $test_type = ''): bool
    {
        if ($actual > $min) {
            $actual = $min;
        } else {
            $actual = $min - 1;
        }
        // the array keys are not relevant if only a few elements should be checked
        return $this->assert($msg, $actual, $min, $exe_max_time, $comment, $test_type);
    }

    /**
     * check if the actual number is smaller than the given max and show both numbers if not
     *
     * @param string $msg (unique) description of the test
     * @param int $max the number that the actual number must stay below
     * @param int $actual the actual number e.g. the bytes that a step has used
     * @param float $exe_max_time the expected max time to create the result
     * @param string $comment to explain a failed check e.g. what the counted items are
     * @return bool true is the result is fine
     */
    function assert_below(
        string $msg,
        int    $max,
        int    $actual,
        float  $exe_max_time = self::TIMEOUT_LIMIT,
        string $comment = ''): bool
    {
        $target = '< ' . $max;
        $received = (string)$actual;
        if ($actual < $max) {
            $received = $target;
        }
        return $this->assert($msg, $received, $target, $exe_max_time, $comment);
    }

    /**
     * check if the test results contains at least all expected results
     * or in other words if all needles can be found in the haystack
     *
     * @param string $msg (unique) description of the test
     * @param array $haystack the actual result
     * @param array|string $needle the expected minimal result
     * @param float $exe_max_time the expected max time to create the result
     * @param string $comment
     * @param string $test_type
     * @return bool true is the result is fine
     */
    function assert_contains(
        string       $msg,
        array        $haystack,
        array|string $needle,
        float        $exe_max_time = self::TIMEOUT_LIMIT,
        string       $comment = '',
        string       $test_type = ''): bool
    {
        if (is_string($needle)) {
            $needles = array($needle);
        } else {
            $needles = $needle;
        }
        // the needles that the haystack holds, with the key of the needle, so that the diff names
        // the needles that are missing and not the last positions of the needle list
        $found = array_intersect($needles, $haystack);
        return $this->assert($msg, $found, $needles, $exe_max_time, $comment, $test_type);
    }

    /**
     * check if the test for results contains at least all expected results
     *
     * @param string $msg (unique) description of the test
     * @param array $haystack the actual result
     * @param array|string $needle the expected result
     * @param float $exe_max_time the expected max time to create the result
     * @param string $comment
     * @param string $test_type
     * @return bool true is the result is fine
     */
    function assert_contains_not(
        string       $msg,
        array        $haystack,
        array|string $needle,
        float        $exe_max_time = self::TIMEOUT_LIMIT,
        string       $comment = '',
        string       $test_type = ''): bool
    {
        if (is_string($needle)) {
            $needles = array($needle);
        } else {
            $needles = $needle;
        }
        $haystack = array_diff($needles, $haystack);
        return $this->assert($msg, $haystack, $needles, $exe_max_time, $comment, $test_type);
    }


    /*
     * debug
     */

    /**
     * check if the debug function dsp_id() returns an usefully text
     * without calling other functions that might cause a loop (at least not db function)
     *
     * @param object $usr_obj any object with some sample vars set
     * @param string $msg the expected text for a unique identification
     * @return bool true if the created text matches the expected text without causing a loop
     */
    function assert_dsp_id(object $usr_obj, string $msg): bool
    {
        $lib = new library();
        $test_name = 'debug id for ' . $lib->class_to_name($usr_obj::class);
        return $this->assert($test_name, $usr_obj->dsp_id(), $msg);
    }


    /*
     * api
     */

    /**
     * check if the frontend API object can be created
     * and if the export based recreation of the backend object result to the similar object
     *
     * @param object $usr_obj the object which frontend API functions should be tested
     * @return bool true if the reloaded backend object has no relevant differences
     */
    function assert_export_reload(string $test_name, object $usr_obj): bool
    {
        $msg = new user_message();
        $lib = new library();
        $original_json = $usr_obj->export_json($msg, []);
        $db_obj = $usr_obj->clone_all();
        $db_obj->reset(true);
        $db_obj->load_by_id($usr_obj->id(), $msg);
        $recreated_json = $db_obj->export_json($msg, []);
        $result = $lib->json_is_similar($original_json, $recreated_json);
        // TODO Prio 2 remove, for faster debugging only
        $json_in_txt = json_encode($original_json);
        $json_ex_txt = json_encode($recreated_json);
        return $this->assert_json($test_name . ' reloaded export json of ' . $usr_obj::class, $recreated_json, $original_json);
    }

    /**
     * check if the REST GET call returns the expected export JSON message
     *
     * @param string $test_name the name of the object to test
     * @param string $fld the field name to select the export
     * @param int $id the database id of the db row that should be used for testing
     * @return bool true if the json has no relevant differences
     */
    function assert_api_get_json(string $test_name, string $fld = '', int $id = 1): bool
    {
        $lib = new library();
        $test_name = $lib->class_to_name($test_name);
        $url = THIS_URL . url_var::API_PATH . 'json';
        $data = array($fld => $id);
        $actual = json_decode($this->api_call_timed(rest_ctrl::GET, $url, $data), true);
        // TODO Prio 2 remove next line (added for faster debugging only)
        $json_actual = json_encode($actual);
        $expected_text = $this->file('api/json/' . $test_name . '.json');
        $expected = json_decode($expected_text, true);
        // the actual json comes from a real http REST call, so a REST timeout is used to avoid a false timeout
        return $this->assert($test_name . ' API GET', $lib->json_is_similar($actual, $expected), true, self::TIMEOUT_LIMIT_REST);
    }


    /**
     * an empty request cache with the frontend types to render a view (see assert_view), e.g. to
     * render several variants of one view with one cache, so that only the first loads the data
     *
     * @param user_message_ui $msg_ui to report a problem of loading the frontend types
     * @return data_object_ui the request cache with the frontend types and no data
     */
    function view_context(user_message_ui $msg_ui = new user_message_ui()): data_object_ui
    {
        global $sys;

        $sys->times->switch(system_time_type::LOAD_FRONTEND);
        if ($this->typ_lst_cache_ui == null) {
            $ui = new frontend('');
            $ui->load_cache($msg_ui);
            $this->typ_lst_cache_ui = $ui->dto->typ_lst_cache;
        }
        $cfg = new data_object_ui();
        $cfg->typ_lst_cache = $this->typ_lst_cache_ui;
        $sys->times->switch();
        return $cfg;
    }

    /**
     * test a system view with a sample user object
     *
     * @param string $dsp_code_id the code id of the view that should be tested
     * @param user $usr to define for which user the view should be created
     * @param db_object_seq_id $dbo the database object that should be shown
     * @param int $id the id of the database object that should be loaded and send to the frontend
     * @param data_object_ui|null $cfg the context that should be used to create the view
     *                              which can be fixed test data for stable test results
     * @param array $url_array the url parameters of a page state e.g. the list size after a "... more"
     *                         click; each one is added to the snapshot name as key and value
     * @return bool true if the generated view matches the expected
     */
    function assert_view(
        string                         $dsp_code_id,
        user                           $usr,
        db_object_seq_id|sandbox_multi $dbo,
        int                            $id = 0,
        ?data_object_ui                $cfg = null,
        array                          $url_array = []
    ): bool
    {
        global $sys;
        $msg = new user_message();
        $msg_ui = new user_message_ui();
        $lib = new library();
        $tl = new test_lib();

        // create the filename of the expected result
        $folder = '';
        $dbo_name = '';
        $class = '';
        if ($dbo != null) {
            $class = $lib->class_to_name($dbo::class);
            $folder = $class . DIRECTORY_SEPARATOR;
            if ($id > 0) {
                $dbo_name = '_' . $class;
                $dbo_name .= '_' . $id;
            }
        }
        // a page state is part of the snapshot name, so the same view has one snapshot per state
        foreach ($url_array as $key => $value) {
            $dbo_name .= '_' . $key . '_' . $value;
        }
        $file_path = test_paths::HTML . test_paths::VIEWS . $folder . $dsp_code_id . $dbo_name;

        // load the view from the database (the db layer measures its own read time)
        $msk = $this->load_view_by_code_id($dsp_code_id, $usr, $msg);
        if ($id != 0) {
            // add the related database objects
            $dbo->load_by_id_with_related($id, $msg);
        }
        return $this->assert_view_html($msk, $usr, $dbo, $id != 0, $cfg, $file_path, $dsp_code_id, $url_array);
    }

    /**
     * test a view with a sample user object where both are selected by their name, never by the
     * database id or the code id: a use case (files::USE_CASE_FILES) is user data, which has no
     * code id and whose ids follow the import, so its view and its objects are named like a user
     * names them e.g. the "Comparison table" view with the triple "PV in Switzerland"
     * (docs/llm/json_structure.md "Use case files")
     *
     * @param string $view_name the name of the view that should be tested e.g. views::COMPARISON_TABLE_NAME
     * @param user $usr to define for which user the view should be created
     * @param db_object_seq_id $dbo the empty database object of the class that should be shown
     * @param string $obj_name the name of the database object that should be loaded and shown
     * @param data_object_ui|null $cfg the context that should be used to create the view
     *                              which can be fixed test data for stable test results
     * @param string $file_path the snapshot path relative to the test resource path without the
     *                          extension, if the snapshot is not named by the class and the names,
     *                          e.g. the page of a use case next to its hand made sample page
     *                          (test_paths::USE_CASES); '' for the default name
     * @param array $url_array the url parameters of the page e.g. url_var::JAVASCRIPT for the page that the browser builds
     * @return bool true if the generated view matches the expected
     */
    function assert_view_by_name(
        string           $view_name,
        user             $usr,
        db_object_seq_id $dbo,
        string           $obj_name,
        ?data_object_ui  $cfg = null,
        string           $file_path = '',
        array            $url_array = []
    ): bool
    {
        $msg = new user_message();
        $lib = new library();

        // the snapshot is named by the names too, so a re-baseline of the ids never renames it
        $class = $lib->class_to_name($dbo::class);
        if ($file_path == '') {
            $file_path = test_paths::HTML . test_paths::VIEWS . $class . DIRECTORY_SEPARATOR
                . $this->name_to_file($view_name) . '_' . $class . '_' . $this->name_to_file($obj_name);
        }

        // load the view and the object by their names; the related objects are loaded by the id
        // that the name has resolved, which is the only place the id is used
        $msk = new view($usr);
        $msk->load_by_name($view_name, $msg);
        if ($msk->id() == 0) {
            log_err('view "' . $view_name . '" not found');
        }
        $dbo->load_by_name($obj_name, $msg);
        if ($dbo->id() == 0) {
            log_err($class . ' "' . $obj_name . '" not found');
        } else {
            $dbo->load_by_id_with_related($dbo->id(), $msg);
        }
        return $this->assert_view_html($msk, $usr, $dbo, $dbo->id() != 0, $cfg, $file_path, $view_name, $url_array);
    }

    /**
     * test a view with a filled object of a test factory that the seeded database does not have, e.g. a
     * value with more than 16 phrases or a text value; the snapshot is named by the test case, because
     * the object has no database row whose id could name it
     *
     * @param string $dsp_code_id the code id of the view that should be tested e.g. views::VALUE
     * @param user $usr to define for which user the view should be created
     * @param db_object_seq_id|sandbox_multi $dbo the filled object of a test factory
     * @param string $case_name the name of the test case for the snapshot file e.g. "big"
     * @param data_object_ui|null $cfg the context that should be used to create the view
     * @param string $class_for_file the class that names the snapshot folder, if not the class of the object
     *                               e.g. value::class for a text value that is shown on the value page
     * @return bool true if the generated view matches the expected
     */
    function assert_view_by_factory(
        string                         $dsp_code_id,
        user                           $usr,
        db_object_seq_id|sandbox_multi $dbo,
        string                         $case_name,
        ?data_object_ui                $cfg = null,
        string                         $class_for_file = ''
    ): bool
    {
        $msg = new user_message();
        $lib = new library();

        if ($class_for_file == '') {
            $class_for_file = $dbo::class;
        }
        $class = $lib->class_to_name($class_for_file);
        $file_path = test_paths::HTML . test_paths::VIEWS . $class . DIRECTORY_SEPARATOR
            . $dsp_code_id . '_' . $class . '_' . $this->name_to_file($case_name);

        $msk = $this->load_view_by_code_id($dsp_code_id, $usr, $msg);
        return $this->assert_view_html($msk, $usr, $dbo, true, $cfg, $file_path, $dsp_code_id);
    }

    /**
     * load the view that a view test renders, e.g. the value default view
     *
     * @param string $dsp_code_id the code id of the view e.g. views::VALUE
     * @param user $usr the user for whom the view is loaded
     * @param user_message $msg to collect the problems of the load
     * @return view the loaded view, which has no id if the code id is not found
     */
    private function load_view_by_code_id(string $dsp_code_id, user $usr, user_message $msg): view
    {
        $msk = new view($usr);
        $msk->load_by_code_id($dsp_code_id, $msg);
        if ($msk->id() == 0) {
            log_err('view with code id ' . $dsp_code_id . ' not found');
        }
        return $msk;
    }

    /**
     * @param string $name a view or object name e.g. "PV in Switzerland"
     * @return string the name as the part of a snapshot file name e.g. "pv_in_switzerland"
     */
    private function name_to_file(string $name): string
    {
        $lib = new library();
        return $lib->str_to_file(strtolower(str_replace(' ', '_', $name)));
    }

    /**
     * render a loaded view with a loaded object the way the frontend would and compare the html
     * with the snapshot; shared by the view asserts that differ only in how the view and the
     * object have been selected
     *
     * @param view $msk the view loaded from the database
     * @param user $usr to define for which user the view should be created
     * @param db_object_seq_id|sandbox_multi $dbo the database object that should be shown
     * @param bool $with_obj true if the object has been loaded, false for an empty add form object
     * @param data_object_ui|null $cfg the context that should be used to create the view
     * @param string $file_path the snapshot file without the extension
     * @param string $view_key the code id or the name of the view for the test name
     * @param array $url_array the url parameters of a page state e.g. the list size after a "... more" click
     * @return bool true if the generated view matches the expected
     */
    private function assert_view_html(
        view                           $msk,
        user                           $usr,
        db_object_seq_id|sandbox_multi $dbo,
        bool                           $with_obj,
        ?data_object_ui                $cfg,
        string                         $file_path,
        string                         $view_key,
        array                          $url_array = []
    ): bool
    {
        global $sys;
        $msg = new user_message();
        $msg_ui = new user_message_ui();
        $lib = new library();
        $tl = new test_lib();

        // remember the snapshot of this object, so that delete_unused_files can remove the
        // snapshot of an object that is no longer tested e.g. after a phrase id re-baseline
        $this->updated_files[] = test_paths::RESOURCE . $file_path . test_files::HTML;
        $class = $lib->class_to_name($dbo::class);

        if ($msk->id() > 0) {
            $sys->times->switch(system_time_type::LOAD_VIEW);
            $msk->load_components($msg);
            $sys->times->switch();
            log_debug('components of the view ' . $view_key . ' loaded', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
        }

        // build the api message and the ui objects the frontend would receive;
        // an interleaved db read or related load counts in its own section, whose end
        // returns to this section, so only the mapping time is measured here
        $sys->times->switch(system_time_type::MAP_JSON);
        $api_msg = $msk->api_json([api_types::INCL_COMPONENTS]);
        // INCL_RELATED and INCL_PHRASES preserves any phrases_related populated above;
        // the user is given like the api endpoints do (see api/verb/index.php), because a related
        // list is loaded and filtered for a user and a verb carries none of its own
        $this->fix_volatile_last_update($dbo);
        $dbo_api_msg = $dbo->api_json(
            [api_types::INCL_RELATED, api_types::INCL_PHRASES], $msg, $usr);
        $api_msg = $lib->json_merge_str($api_msg, $dbo_api_msg, $class);
        $sys->times->switch();
        $sys->times->switch(system_time_type::UI_MAP);
        $dbo_dsp = $tl->obj_to_ui_obj($dbo);
        if ($with_obj) {
            $dbo_dsp->set_from_json($dbo_api_msg, $msg_ui);
        }
        $dsp_html = new view_ui;
        $dsp_html->set_from_json($api_msg, $msg_ui);
        $sys->times->switch();
        log_debug('api message of the view ' . $view_key . ' mapped', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);

        // a new context for each view, because the rendering fills e.g. the phrases of the page into it
        if ($cfg == null) {
            $cfg = $this->view_context($msg_ui);
        }
        // the live page context always has the type cache, so a context of a test without one gets the fixed one
        if ($cfg->typ_lst_cache == null) {
            $cfg->typ_lst_cache = $this->view_context($msg_ui)->typ_lst_cache;
        }
        if ($cfg->usr->id() == 0) {
            $map_ui = new MapObject();
            $cfg->usr = $map_ui->convertToUi($usr, $msg_ui);
        }
        // the requesting user like http/view.php sets it, so that an api call of the page e.g. the
        // phrase data of the calculator editor loads the data of the fixed test user and not of
        // the ip user that the backend creates for a call without a user
        $msg_ui->usr = $cfg->usr;
        // render in test mode so that the result is reproducible without backend calls
        // the wait for the backend is part of the rendering, but not frontend work
        // the phrases and the type cache of the page are those of this context, because http/view.php renders with
        // $ui_sys as the page context; else e.g. the meaning of an ambiguous symbol depends on the tests before
        global $ui_sys;
        $phr_lst_keep = $ui_sys->phr_lst;
        $typ_lst_keep = $ui_sys->typ_lst_cache;
        $ui_sys->phr_lst = $cfg->phr_lst;
        $ui_sys->typ_lst_cache = $cfg->typ_lst_cache;
        frontend::book_times();
        $sys->times->switch(system_time_type::URL_TO_HTML);
        $actual = $dsp_html->show($dbo_dsp, $msg_ui, $cfg, '', true, $url_array);
        // the page title is the one the live page shows (see frontend::url_to_html), the object name and the view name
        $title = $dsp_html->title($dbo_dsp, $msg_ui);
        frontend::book_times();
        $ui_sys->phr_lst = $phr_lst_keep;
        $ui_sys->typ_lst_cache = $typ_lst_keep;
        log_debug('html of the view ' . $view_key . ' created', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
        // continue with the section of the caller for the following tests
        $sys->times->switch();

        // check if the created view matches the expected view
        $usr_ids = new test_db_load($this)->csv_user_col(
            file($lib->class_csv_file_path(user::class)), user_db::FLD_NAME, user_db::FLD_ID);
        $actual = $this->user_id_neutral($actual, $usr_ids);
        return $this->assert_html_body(
            $this->name . ' view ' . $view_key, $actual, $file_path, self::TIMEOUT_LIMIT_PAGE_LONG, $title);
    }

    /**
     * replace the user id in the link to the user of a change by the id that the expected pages have, because the id on
     * a pod depends on the number of users of its .env
     *
     * @param string $html the html code of a page
     * @param array $usr_ids the expected id by the user name
     * @return string the html code with the expected id of each known user
     */
    function user_id_neutral(string $html, array $usr_ids): string
    {
        return preg_replace_callback(
            '/([?;&]' . url_var::USER_TO_EDIT . '=)(\d+)("[^>]*>\s*)([^<]+)/',
            fn(array $prt) => $prt[1] . ($usr_ids[trim($prt[4])] ?? $prt[2]) . $prt[3] . $prt[4],
            $html);
    }

    /**
     * a page snapshot must be reproducible, but the time of the last update is stamped with the
     * database time on every write (see sql::NOW in formula::db_fields_changed), so a page that
     * shows it would differ after every database reset; the volatile time is therefore replaced
     * by the fixed test time before the api message is created, the same way the volatile session
     * token is replaced by test_const::DUMMY_SESSION_TOKEN
     *
     * the time is only replaced if the object has one, so that a page of an object without a
     * last update does not suddenly show one
     *
     * @param db_object_seq_id|sandbox_multi $dbo the database object that the page shows
     * @return void
     */
    private function fix_volatile_last_update(db_object_seq_id|sandbox_multi $dbo): void
    {
        $fixed = new DateTime(test_const::DUMMY_DATETIME);
        if ($dbo instanceof formula) {
            if ($dbo->last_update != null) {
                $dbo->last_update = $fixed;
            }
        } elseif ($dbo instanceof sandbox_value or $dbo instanceof ref) {
            if ($dbo->last_update() != null) {
                $dbo->set_last_update($fixed);
            }
        }
    }

    /**
     * check if an object json sample export file can be recreated by
     * importing the object and recreating the json with the export function
     * TODO Prio 1 add user_message parameter
     *
     * @param object $usr_obj the object which json im- and export functions should be tested
     * @param string $json_file_name the resource path name to the json sample file
     * @param user|null $usr with the user who have requested the test
     * @return bool true if the json has no relevant differences
     */
    function assert_json_file(
        object $usr_obj,
        string $json_file_name,
        ?user  $usr = null
    ): bool
    {
        if ($usr == null) {
            $usr = $usr_obj->get_user();
        }
        $msg = new user_message($usr);
        $file_text = $this->file($json_file_name);
        $json_in = json_decode($file_text, true);
        // TODO Prio 2 move to a lib function that fills an usr_msg object
        if ($json_in !== null) {
            $dto = new data_object($msg->usr);
            $usr_obj->import_obj($json_in, $msg, $dto);
            //$this->set_id_for_unit_tests($usr_obj);
            $json_ex = $usr_obj->export_json($msg, [], false);
            // TODO Prio 2 remove exception
            if ($usr_obj::class == user::class) {
                $json_ex = $this->json_remove_volatile($json_ex);
            }
            // TODO Prio 2 remove, for faster debugging only
            $json_in_txt = json_encode($json_in);
            $json_ex_txt = json_encode($json_ex);
            return $this->assert_json($this->name . 'import check name', $json_ex, $json_in);
        } else {
            log_err('json decode of file ' . $json_file_name . ' failed');
            return false;
        }
    }

    /**
     * check if an object can be recreated by exporting the object and
     * recreating the object based on the export json
     *
     * @param object $obj the object which json im- and export functions should be tested
     * @param user $usr_req the user how has initiated the import mainly used to prevent any user to gain additional rights
     * @return bool true if the object has no relevant differences
     */
    function assert_ex_and_import(object $obj, user $usr_req): bool
    {
        $msg = new user_message($usr_req);
        $json_before = $obj->api_json([api_types::TEST_MODE]);
        $json_ex = $obj->export_json($msg, [], false);
        $new_obj = $obj->clone_all();
        $new_obj->reset(true);
        $dto = new data_object($usr_req);
        $new_obj->import_obj($json_ex, $msg, $dto);
        $json_after = $obj->api_json([api_types::TEST_MODE]);
        return $this->assert_json_string(
            'ex- and import test for ' . $obj::class, $json_after, $json_before);
    }

    /**
     * check if an object json file can be recreated by importing the object and recreating the json with the export function
     *
     * @param string $test_name (unique) description of the test
     * @param array|null $result the actual json as array
     * @param array $target the expected json as array
     * @return bool true if the json has no relevant differences
     */
    function assert_json(string $test_name, array|null $result, array $target): bool
    {
        $lib = new library();
        $result = $this->pod_neutral($result);
        $target = $this->pod_neutral($target);
        $diff = '';
        if ($result == null) {
            $diff = 'json is empty';
        } else {
            if (!$lib->json_is_similar($result, $target)) {
                $diff = $lib->diff_msg($result, $target);
            }
        }
        $result_str = json_encode($result);
        $target_str = json_encode($target);
        if ($result_str == $target_str) {
            return true;
        } else {
            return $this->assert_empty($test_name, $diff, $result_str, $target_str);
        }
    }

    /**
     * check if an object json file can be recreated by importing the object and recreating the json with the export function
     *
     * @param string $test_name (unique) description of the test
     * @param string $result the actual json as string
     * @param string $target the expected json as string
     * @return bool true if the json has no relevant differences
     */
    function assert_json_string(string $test_name, string $result, string $target): bool
    {
        return $this->assert_json($test_name, json_decode($result, true), json_decode($target, true));
    }

    /**
     * remove the fields from a json array that are send to the frontend
     * but are not send back to the backend
     * because they should not be updated via api
     * e.g. the usage which is calculated by a backend job
     * @param array $json_to_ui the array with the unidirectional fields
     * @return array the array without the unidirectional fields
     */
    function json_remove_fields_only_to_ui(array $json_to_ui): array
    {
        $json_to_db = $json_to_ui;
        foreach ($json_to_db as $key => $value) {
            if (is_array($value)) {
                $json_to_db[$key] = $this->json_remove_fields_only_to_ui($value);
            } else {
                foreach (json_fields::UNIDIRECTIONAL as $uni_fld) {
                    if (array_key_exists($uni_fld, $json_to_db)) {
                        unset($json_to_db[$uni_fld]);
                    }
                }
            }
        }

        return $json_to_db;
    }

    /**
     * remove the fields from a json array that are send to the frontend
     * but are not send back to the backend
     * because they should not be updated via api
     * e.g. the usage which is calculated by a backend job
     * @param array $json_to_ui the array with the unidirectional fields
     * @return array the array without the unidirectional fields
     */
    function json_remove_component_fields(array $json_to_ui): array
    {
        $json_to_db = $json_to_ui;
        if (array_key_exists(json_fields::LINK_ID, $json_to_db)) {
            if (array_key_exists(json_fields::ID, $json_to_db)) {
                $json_to_db[json_fields::COMPONENT_ID] = $json_to_db[json_fields::ID];
                $json_to_db[json_fields::ID] = $json_to_db[json_fields::LINK_ID];
            }
            unset($json_to_db[json_fields::LINK_ID]);
        }
        if (array_key_exists(json_fields::NAME, $json_to_db)) {
            unset($json_to_db[json_fields::NAME]);
        }
        if (array_key_exists(json_fields::DESCRIPTION, $json_to_db)) {
            unset($json_to_db[json_fields::DESCRIPTION]);
        }
        if (array_key_exists(json_fields::TYPE, $json_to_db)) {
            unset($json_to_db[json_fields::TYPE]);
        }

        return $json_to_db;
    }

    /**
     * like asser but using the html filter
     *
     * @param string $test_name the description of the test
     * @param string $result
     * @param string $target
     * @return bool true if the html has no relevant differences
     */
    function assert_html(string $test_name, string $result, string $target, float $exe_max_time = self::TIMEOUT_LIMIT_PAGE_LONG): bool
    {
        $lib = new library();
        return $this->assert($test_name, $lib->trim_html($result), $lib->trim_html($target), $exe_max_time);
    }

    /**
     * check if the created html matches a defined html file
     *
     * @param string $test_name the description of the test
     * @param string $body the body of a html page
     * @param string $file_path the filename of the expected html page
     * @param float $exe_max_time the seconds the check may take before a timeout is reported
     * @param string $title the page title e.g. the object and view name of a view page; 'test' for a fragment page
     * @return bool true if the html has no relevant differences
     */
    function assert_html_body(
        string $test_name,
        string $body,
        string $file_path,
        float  $exe_max_time = self::TIMEOUT_LIMIT_PAGE_LONG,
        string $title = 'test'
    ): bool
    {
        $msg_ui = new user_message_ui();
        $actual = $this->link_to_pod($this->html_page($body, $msg_ui, THIS_URL, languages::DEFAULT, $title), THIS_URL);
        $actual = $this->fix_volatile_phrase_data_time($actual);
        return $this->assert_html_page($test_name, $actual, $file_path, $exe_max_time);
    }

    /**
     * the phrase data that a calculator or table editor page embeds as its seed carries the time
     * of its creation, so the time is replaced by the fixed test time before the page is compared;
     * only for the snapshot, the real page keeps the time of the phrase data
     *
     * @param string $html the rendered html page
     * @return string the html page with the fixed test time in the phrase data seed
     */
    function fix_volatile_phrase_data_time(string $html): string
    {
        // the table editor embeds its seed with the id of the calculator editor seed
        $pattern = '/(id="' . system_page::CALC_EDITOR_SEED_ID . '">\{[^<]*?"' . json_fields::TIME . '":")[^"]*(")/';
        return preg_replace($pattern, '${1}' . $this->phrase_data_test_time() . '${2}', $html, 1);
    }

    /**
     * the phrase data seed of a pod page carries the id and the name of the requesting guest, which the test cleanup
     * removes, so that each run creates the guest with a new id and names it by the ip of the request
     * (users::TEST_GUEST_NAMES); so both are removed before the page is compared; only for the snapshot, the real
     * page keeps the user of the phrase data
     *
     * @param string $html the rendered html page
     * @return string the html page with the phrase data seed without the user id and the user name
     */
    function fix_volatile_phrase_data_user(string $html): string
    {
        $seed_start = '/(id="' . system_page::CALC_EDITOR_SEED_ID . '">\{[^<]*?)"';
        // the header names the user before the version and the selection, so each field is followed by a comma
        $id_pattern = $seed_start . json_fields::USER_ID . '":\d+,/';
        $name_pattern = $seed_start . json_fields::USER . '":"(?:[^"\\\\]|\\\\.)*",/';
        $html = preg_replace($id_pattern, '${1}', $html, 1);
        $result = preg_replace($name_pattern, '${1}', $html, 1);
        return $result;
    }

    /**
     * a page that takes longer than the expected response time starts with the loading text
     * (html_base::loading_start), whose count starts at the seconds since the request start,
     * so the count is replaced by the fixed test seconds for both the actual page and the snapshot
     * before an html page is compared and when a snapshot is written (see assert_typed and
     * file_content); only for the test compare, the real page keeps the seconds of the request
     * the steps below the loading text (html_base::loading_step) depend on the speed of the api
     * calls and name their seconds, so they are removed
     *
     * @param string $html the html page as received from the pod
     * @return string the html page with the loading count of self::TEST_LOADING_SECONDS and without loading steps
     */
    function fix_volatile_loading_seconds(string $html): string
    {
        $step_pattern = '/<' . html_base::P . ' ' . html_base::CLASS_HTML . '="' . html_base::CLASS_LOADING_STEP . '">[^<]*<\/' . html_base::P . '>/';
        $html = preg_replace($step_pattern, '', $html);
        $steps = html_base::LOADING_COUNT_LIMIT - self::TEST_LOADING_SECONDS;
        $start_pattern = '/(' . preg_quote('@property --' . html_base::LOADING_COUNTER, '/') . ' \{[^}]*initial-value: )\d+/';
        $html = preg_replace($start_pattern, '${1}' . self::TEST_LOADING_SECONDS, $html, 1);
        $steps_pattern = '/(' . preg_quote(html_base::LOADING_COUNT_ANIMATION, '/') . ' )\d+s steps\(\d+\)/';
        return preg_replace($steps_pattern, '${1}' . $steps . 's steps(' . $steps . ')', $html, 1);
    }

    /**
     * @return string the fixed test time in the format of the phrase data header
     */
    private function phrase_data_test_time(): string
    {
        $fixed = new DateTime(test_const::DUMMY_DATETIME);
        return $fixed->format(phrase_data::TIME_FORMAT);
    }

    // the html attributes of a snapshot page that carry a root relative url to the pod
    const array POD_URL_ATTRIBUTES = [html_base::HREF, html_base::SRC, html_base::ACTION];

    /**
     * point every root relative url of a snapshot page to the pod, so that the saved page opened
     * from the file system or from an ide preview server links to the pod and not to the file path
     * resp. to the preview port (e.g. localhost:63343); beside the links this also covers the
     * images, the stylesheets, the form actions and the page links in the json settings of a script
     *
     * a fragment link (e.g. the '#changes' of the css tab box) and an already absolute link stay
     * as they are, so the tabs of the saved page still work - which a html base tag would break,
     * because it resolves a fragment link against the base url too
     *
     * public, because every snapshot tree applies it on its own: views_by_object via
     * assert_html_body, views_by_id via system_view_ui_tests::assert_views_by_id
     *
     * @param string $html the rendered html page
     * @param string $base_url the pod url e.g. THIS_URL
     * @return string the html page with the pod url in front of every root relative url
     */
    function link_to_pod(string $html, string $base_url): string
    {
        $url = rtrim($base_url, '/');
        // a page link in the json settings e.g. the "... more" of the simple calculator (html_base::script_data)
        $relative = ['":"' . api::SCRIPT_PATH];
        $absolute = ['":"' . $url . api::SCRIPT_PATH];
        foreach (self::POD_URL_ATTRIBUTES as $attribute) {
            $relative[] = $attribute . '="/';
            $absolute[] = $attribute . '="' . $url . '/';
        }
        return str_replace($relative, $absolute, $html);
    }

    /**
     * the check of the languages of the pinned views of config.yaml; the pinned views themselves are read by
     * pinned_pages, which bin/pinned_pages.php uses to write the static pages of a pod
     *
     * @param array $pin_lst the pinned views by url name e.g. of pinned_pages::pinned_views_all()
     * @return array a line per pinned view without a language, per listed language without its name or without the
     *               tooltip or the description that another listed language has, and per block of texts of a language
     *               that it does not list
     */
    function pinned_view_language_diff(array $pin_lst): array
    {
        $pin_pag = new pinned_pages();
        $result = [];
        foreach ($pin_lst as $url_name => $pin) {
            $lan_lst = $pin_pag->pin_languages($pin);
            if ($lan_lst == []) {
                $result[] = $url_name . ' lists no language in ' . words::LANGUAGES;
            }
            foreach ($this->pin_missing_texts($pin, $lan_lst) as $missing) {
                $result[] = $url_name . ' has no ' . $missing;
            }
            foreach ($this->pin_unlisted_languages($pin, $lan_lst) as $lan) {
                $result[] = $url_name . ' has texts below ' . $lan . ', which is no language of its ' . words::LANGUAGES
                    . ' other than ' . languages::DEFAULT . ', whose texts are those of the pinned view itself';
            }
        }
        return $result;
    }

    /**
     * @param array $pin_lst the pinned views of one start page by url name, each with its url e.g. of run_start_pages
     * @return array a line per url that more than one pinned view links e.g. "nnp and akw link /http/view.php?m=…"
     */
    function pinned_view_doubles(array $pin_lst): array
    {
        $by_url = [];
        foreach ($pin_lst as $url_name => $pin) {
            $by_url[(string)($pin[words::URL] ?? '')][] = $url_name;
        }
        $result = [];
        foreach ($by_url as $url => $url_names) {
            if (count($url_names) > 1) {
                $result[] = implode(' and ', $url_names) . ' link ' . $url;
            }
        }
        return $result;
    }

    /**
     * @param array $pin a pinned view of config.yaml
     * @param array $lan_lst the code ids of its languages e.g. of pinned_pages::pin_languages()
     * @return array per listed language without the name, or without the tooltip or the description that another listed
     *               language has, the field and the language e.g. "name in de"
     */
    private function pin_missing_texts(array $pin, array $lan_lst): array
    {
        $pin_pag = new pinned_pages();
        $result = [];
        foreach (pinned_pages::PINNED_VIEW_TEXTS as $field) {
            $texts = [];
            foreach ($lan_lst as $lan) {
                $texts[$lan] = $pin_pag->pin_text($pin, $field, $lan);
            }
            $missing = array_keys($texts, '', true);
            // a link needs its name, but a pinned view may have no tooltip and no description in any language
            if ($field == words::NAME or count($missing) < count($texts)) {
                foreach ($missing as $lan) {
                    $result[] = $field . ' in ' . $lan;
                }
            }
        }
        return $result;
    }

    /**
     * @param array $pin a pinned view of config.yaml
     * @param array $lan_lst the code ids of its languages e.g. of pinned_pages::pin_languages()
     * @return array the keys of the blocks of texts that are no listed language other than the default e.g. a typo "dee"
     */
    private function pin_unlisted_languages(array $pin, array $lan_lst): array
    {
        $blocks = array_keys(array_filter($pin, 'is_array'));
        $other_lans = array_diff($lan_lst, [languages::DEFAULT]);
        return array_values(array_diff($blocks, $other_lans));
    }

    /**
     * @return array the English texts of the start page of config.yaml by their message id, which en.yaml repeats and
     *               every other translation file translates; without an empty text, because it is not shown; the texts
     *               of the pinned views are in config.yaml in each of their languages (see pinned_pages::pinned_views)
     */
    function startup_texts_by_msg_id(): array
    {
        $pin_pag = new pinned_pages();
        $result = [];
        foreach ($pin_pag->start_texts() as $key => $text) {
            $result[$pin_pag->startup_msg_id([$key])] = $text;
        }
        return array_filter($result, fn(string $text) => $text != '');
    }

    /**
     * the check that a translation file has the texts of the start page of config.yaml
     *
     * @param array $texts the English texts of config.yaml by their message id e.g. of startup_texts_by_msg_id()
     * @param string $lan the code id of the language of the translation file e.g. "de"
     * @return array per text without a message id or without a text in the translation file, and in the default
     *               language per text that differs from config.yaml, a line that names the message id and the files
     */
    function startup_translation_diff(array $texts, string $lan): array
    {
        $mtr = new Translator($lan);
        $file_name = $lan . test_files::YAML;
        $config_name = basename(files_shared::CONFIG_YAML);
        $result = [];
        foreach ($texts as $id_txt => $text) {
            $translation = $this->startup_translation($mtr, $id_txt);
            if ($translation == '') {
                $result[] = $id_txt . ' of ' . $config_name . ' has no message id or no text in ' . $file_name;
            } elseif ($lan == languages::DEFAULT and $translation != $text) {
                $result[] = $id_txt . ' is "' . $translation . '" in ' . $file_name
                    . ' but "' . $text . '" in ' . $config_name;
            }
        }
        return $result;
    }

    /**
     * @param Translator $mtr the translator of the language of a translation file
     * @param string $id_txt the message id of a text of the start page e.g. "startup_welcome_text"
     * @return string the text of the message id in the translation file, '' if the message id or its text is missing
     */
    private function startup_translation(Translator $mtr, string $id_txt): string
    {
        $msg_id = msg_id::tryFrom($id_txt);
        $result = '';
        if ($msg_id != null and $mtr->has($msg_id)) {
            $result = $mtr->txt($msg_id);
        }
        return $result;
    }

    /**
     * check that a generated file that is no longer used does not exist
     * and remove it if test_files::AUTO_UPDATE_TEST_FILES is true
     *
     * @param string $test_name the description of the test
     * @param string $file_path the full path of the file that should not exist
     * @return bool true if the file does not exist
     */
    function assert_no_file(string $test_name, string $file_path): bool
    {
        $result = $this->assert($test_name, file_exists($file_path), false);
        if (!$result and test_files::AUTO_UPDATE_TEST_FILES) {
            unlink($file_path);
        }
        return $result;
    }

    /**
     * check that a file exists e.g. a file that a reset must keep
     *
     * @param string $test_name the description of the test
     * @param string $file_path the full path of the file that should exist
     * @return bool true if the file exists
     */
    function assert_file_exists(string $test_name, string $file_path): bool
    {
        // the found path is compared, so that a failure names the missing file
        $found = '';
        if (file_exists($file_path)) {
            $found = $file_path;
        }
        $result = $this->assert($test_name, $found, $file_path);
        return $result;
    }

    /**
     * check if the created html matches a defined html file
     *
     * @param string $test_name the description of the test
     * @param string $html the html code of a html page
     * @param string $file_path the filename of the expected html page
     * @return bool true if the html has no relevant differences
     */
    function assert_html_page(string $test_name, string $html, string $file_path, float $exe_max_time = self::TIMEOUT_LIMIT_PAGE_LONG): bool
    {
        return $this->assert_file(
            $test_name, $html, test_paths::RESOURCE . $file_path . test_files::HTML, test_files::HTML, '', $exe_max_time);
    }

    /**
     * check if a string matches the string saved in the given test resource file
     * this is the single place that compares a text with a file and that may
     * overwrite the expected file if test_files::AUTO_UPDATE_TEST_FILES is true
     *
     * @param string $test_name the description of the test
     * @param string $actual the actual string that should match the file content
     * @param string $file_path the full path of the expected file including the test resource path
     * @param string $file_type the file extension const (e.g. test_files::HTML) that selects the compare normalization; '' for an exact match
     * @param string $session_token if set, replace the volatile session token on both sides with this fixed value before comparing (HTML snapshots); '' to compare unchanged
     * @return bool true if the string matches the file content
     */
    function assert_file(
        string $test_name,
        string $actual,
        string $file_path,
        string $file_type = '',
        string $session_token = '',
        float  $exe_max_time = self::TIMEOUT_LIMIT
    ): bool
    {
        $expected = $this->path_file($file_path);
        // the bytes of a pdf are kept, because the positions within the file would no longer fit
        if ($file_type != test_files::PDF) {
            $actual = $this->pod_neutral($actual);
        }
        if ($session_token != '') {
            $lib = new library();
            $actual = $lib->fix_volatile_in_html($actual, $session_token);
            $expected = $lib->fix_volatile_in_html($expected, $session_token);
        }
        $result = $this->assert_typed($test_name, $actual, $expected, $file_type, $exe_max_time);
        if (!$result and test_files::AUTO_UPDATE_TEST_FILES) {
            if ($file_type == test_files::HTML and $this->html_is_cut($actual, $expected)) {
                $this->step('not updated ' . $file_path . ', because the page ends before its closing html tag');
            } else {
                $this->update_path_file($file_path, $this->file_content($actual, $file_type));
                $this->step('updated ' . $file_path);
            }
        }
        return $result;
    }

    /**
     * true if the snapshot is a complete page and the actual page ends before its closing html tag, e.g. the loading
     * frame that the pod sends if it stops at the php time limit (see docs/llm/pending.md finding 6), so that the
     * snapshot is not replaced by it; a new snapshot, whose file is still empty, is written from any page
     *
     * @param string $actual the html of the page created by the test
     * @param string $expected the html of the snapshot or an empty string if the file does not yet exist
     * @return bool true if the actual page is a cut copy of a complete page
     */
    function html_is_cut(string $actual, string $expected): bool
    {
        $is_cut = ($this->html_is_complete($expected) and !$this->html_is_complete($actual));
        return $is_cut;
    }

    /**
     * @param string $html the html of a page
     * @return bool true if the page ends with its closing html tag
     */
    function html_is_complete(string $html): bool
    {
        $end = '</' . html_base::HTML . '>';
        $is_complete = str_ends_with(trim($html), $end);
        return $is_complete;
    }

    /**
     * check that a page of the pod is complete, because the pod sends only its loading frame if it stops at the php
     * time limit (docs/llm/pending.md task 6); the error names the last loading step with its seconds instead of a
     * diff of the whole page, so that the caller can skip the checks that need the complete page
     *
     * @param string $test_name the description of the test
     * @param string $html the html page of the pod
     * @param float $exe_max_time the expected max time to get the page
     * @return bool true if the page ends with its closing html tag
     */
    function assert_page_complete(string $test_name, string $html, float $exe_max_time = self::TIMEOUT_LIMIT): bool
    {
        $actual = self::PAGE_COMPLETE;
        if (!$this->html_is_complete($html)) {
            $actual = self::PAGE_CUT_AFTER . '"' . $this->pod_step_text($this->last_loading_step($html)) . '"';
        }
        return $this->assert($test_name, $actual, self::PAGE_COMPLETE, $exe_max_time);
    }

    /**
     * compare the actual text with the expected text using the normalization that fits the file type
     *
     * @param string $test_name the description of the test
     * @param string $actual the actual string that should match the expected text
     * @param string $expected the expected text read from the test resource file
     * @param string $file_type the file extension const (e.g. test_files::HTML) that selects the normalization; '' for an exact match
     * @return bool true if the texts match once normalized
     */
    private function assert_typed(
        string $test_name,
        string $actual,
        string $expected,
        string $file_type,
        float  $exe_max_time = self::TIMEOUT_LIMIT
    ): bool
    {
        $lib = new library();
        $test_type = '';
        if ($file_type == test_files::HTML) {
            $actual = $lib->trim_html($this->fix_volatile_loading_seconds($actual));
            $expected = $lib->trim_html($this->fix_volatile_loading_seconds($expected));
        } elseif ($file_type == test_files::SQL) {
            $actual = $lib->trim_sql($actual);
            $expected = $lib->trim_sql($expected);
        } elseif ($file_type == test_files::JSON) {
            $actual = $lib->trim_json($actual);
            $expected = $lib->trim_json($expected);
        } elseif ($file_type == test_files::PDF) {
            $actual = $this->binary_compare_text($actual, $expected);
            $expected = self::BINARY_SAME;
        } elseif ($file_type == test_files::CSV) {
            $test_type = self::TEST_TYPE_CSV;
        }
        return $this->assert($test_name, $actual, $expected, $exe_max_time, '', $test_type);
    }

    /**
     * compare a binary file e.g. a pdf as a whole, because the char diff of the assert searches the rest of the actual
     * file for each char that only the expected file has, which takes hours for a large change of a large file;
     * the details of a changed pdf are shown by git diff, which shows a pdf as text
     *
     * @param string $actual the actual bytes e.g. the created pdf
     * @param string $expected the expected bytes read from the test resource file
     * @return string BINARY_SAME if all bytes are the same, otherwise the sizes and both parts from the first differing byte
     */
    private function binary_compare_text(string $actual, string $expected): string
    {
        if ($actual === $expected) {
            return self::BINARY_SAME;
        }
        // the xor of the shorter length is zero up to the first differing byte
        $pos = strspn($actual ^ $expected, "\0");
        $actual_part = $this->binary_printable(substr($actual, $pos, self::BINARY_DIFF_CONTEXT));
        $expected_part = $this->binary_printable(substr($expected, $pos, self::BINARY_DIFF_CONTEXT));
        return strlen($actual) . ' bytes instead of ' . strlen($expected)
            . ', first difference at byte ' . $pos
            . ': "' . $actual_part . '" instead of "' . $expected_part . '"';
    }

    /**
     * @param string $bytes a part of a binary file
     * @return string the part with each char that is not printable ascii shown as a question mark
     */
    private function binary_printable(string $bytes): string
    {
        return preg_replace('/[^\x20-\x7E]/', '?', $bytes);
    }

    /**
     * the text to write to the expected file when the actual result is accepted as the new target
     *
     * @param string $actual the actual result that should become the new expected target
     * @param string $file_type the file extension const (e.g. test_files::HTML) that selects the formatting; '' to write the actual text unchanged
     * @return string the text to store in the test resource file
     */
    private function file_content(string $actual, string $file_type): string
    {
        $content = $actual;
        if ($file_type == test_files::HTML) {
            $lib = new library();
            // with the fixed loading seconds, so that a new run does not change the snapshot
            $content = $lib->format_html($this->fix_volatile_loading_seconds($actual));
        }
        return $content;
    }


    /*
     * SQL for db_object
     */

    /**
     * check if the object can return the sql table names
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_truncate(sql_creator $sc, object $usr_obj): bool
    {
        $lib = new library();
        $class = $lib->class_to_name($usr_obj::class);
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $name = $class . '_truncate';
        $expected_sql = $this->assert_sql_expected($name, $sc->db_type);
        $actual_sql = $usr_obj->sql_truncate($sc, $class);
        $result = $this->assert_sql($name, $actual_sql, $expected_sql);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $expected_sql = $this->assert_sql_expected($name, $sc->db_type);
            $actual_sql = $usr_obj->sql_truncate($sc, $class);
            $result = $this->assert_sql($name, $actual_sql, $expected_sql);
        }
        return $result;
    }

    /**
     * check the SQL statement to create the sql table
     * for all allowed SQL database dialects
     *
     * @param object $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_table_create(object $usr_obj): bool
    {
        $lib = new library();
        $class = $lib->class_to_name($usr_obj::class);
        // check the Postgres query syntax
        // and create or update the expected sql file if the check fails and auto update is switched on
        $sc = new sql_creator(sql_db::POSTGRES);
        $name = $class . '_create';
        $result = $this->assert_sql_and_update($name, $sc->db_type, $usr_obj->sql_table($sc, $class));

        // ... and check the MySQL query syntax
        // (also when the Postgres check failed but auto update is on, so that a missing
        //  MySQL file is created even if the Postgres file is missing as well)
        if ($result or test_files::AUTO_UPDATE_TEST_FILES) {
            $sc->reset(sql_db::MYSQL);
            $result = $this->assert_sql_and_update($name, $sc->db_type, $usr_obj->sql_table($sc, $class)) && $result;
        }
        return $result;
    }

    /**
     * check the SQL statement to create the indices related to a table
     * for all allowed SQL database dialects
     *
     * @param object $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_index_create(object $usr_obj): bool
    {
        $lib = new library();
        $class = $lib->class_to_name($usr_obj::class);
        // check the Postgres query syntax
        // and create or update the expected sql file if the check fails and auto update is switched on
        $sc = new sql_creator(sql_db::POSTGRES);
        $name = $class . '_index';
        $result = $this->assert_sql_and_update($name, $sc->db_type, $usr_obj->sql_index($sc, $class));

        // ... and check the MySQL query syntax
        // (also when the Postgres check failed but auto update is on, so that a missing
        //  MySQL file is created even if the Postgres file is missing as well)
        if ($result or test_files::AUTO_UPDATE_TEST_FILES) {
            $sc->reset(sql_db::MYSQL);
            $result = $this->assert_sql_and_update($name, $sc->db_type, $usr_obj->sql_index($sc, $class)) && $result;
        }
        return $result;
    }

    /**
     * check the SQL statement to create the foreign keys related to a table
     * for all allowed SQL database dialects
     *
     * @param object $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_foreign_key_create(object $usr_obj): bool
    {
        $lib = new library();
        $class = $lib->class_to_name($usr_obj::class);
        // check the Postgres query syntax
        // and create or update the expected sql file if the check fails and auto update is switched on
        $sc = new sql_creator(sql_db::POSTGRES);
        $name = $class . '_foreign_key';
        $result = $this->assert_sql_and_update($name, $sc->db_type, $usr_obj->sql_foreign_key($sc, $class));

        // ... and check the MySQL query syntax
        // (also when the Postgres check failed but auto update is on, so that a missing
        //  MySQL file is created even if the Postgres file is missing as well)
        if ($result or test_files::AUTO_UPDATE_TEST_FILES) {
            $sc->reset(sql_db::MYSQL);
            $result = $this->assert_sql_and_update($name, $sc->db_type, $usr_obj->sql_foreign_key($sc, $class)) && $result;
        }
        return $result;
    }

    /**
     * check the SQL statement to create the sql view
     * for all allowed SQL database dialects
     *
     * @param object $usr_obj the user sandbox object e.g. a phrase
     * @return bool true if all tests are fine
     */
    function assert_sql_view_create(object $usr_obj): bool
    {
        $lib = new library();
        $class = $lib->class_to_name($usr_obj::class);
        // check the Postgres query syntax
        $sc = new sql_creator(sql_db::POSTGRES);
        $name = $class . '_view';
        $actual_sql = $usr_obj->sql_view($sc, $class);
        $result = $this->assert_sql_and_update($name, $sc->db_type, $actual_sql);

        // ... and check the MySQL query syntax
        if ($result or test_files::AUTO_UPDATE_TEST_FILES) {
            $sc->reset(sql_db::MYSQL);
            $actual_sql = $usr_obj->sql_view($sc, $class);
            $result = $this->assert_sql_and_update($name, $sc->db_type, $actual_sql);
        }
        return $result;
    }

    /**
     * check the SQL statement to create the sql view that links tables
     * for all allowed SQL database dialects
     *
     * @param object $usr_obj the user sandbox object e.g. a phrase
     * @return bool true if all tests are fine
     */
    function assert_sql_view_link_create(object $usr_obj): bool
    {
        $lib = new library();
        $class = $lib->class_to_name($usr_obj::class);
        // check the Postgres query syntax
        $sc = new sql_creator(sql_db::POSTGRES);
        $name = $class . '_view';
        $actual_sql = $usr_obj->sql_view_link($sc, $usr_obj::FLD_LST_VIEW);
        $result = $this->assert_sql_and_update($name, $sc->db_type, $actual_sql);

        // ... and check the MySQL query syntax
        if ($result or test_files::AUTO_UPDATE_TEST_FILES) {
            $sc->reset(sql_db::MYSQL);
            $actual_sql = $usr_obj->sql_view_link($sc, $usr_obj::FLD_LST_VIEW);
            $result = $this->assert_sql_and_update($name, $sc->db_type, $actual_sql);
        }
        return $result;
    }

    /**
     * check the SQL statement creation to save fields
     * via function in the database
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param object $norm_obj the normal sandbox object for all new users
     * @param array $sc_par_lst_in the parameters for the sql statement creation
     * @return bool true if all tests are fine
     */
    function assert_sql_save_fields(
        sql_creator $sc,
        object      $usr_obj,
        object      $norm_obj,
        array       $sc_par_lst_in = []
    ): bool
    {
        $msg = new user_message();
        $sc_par_lst = new sql_type_list($sc_par_lst_in);

        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->sql_insert_user($sc, $norm_obj, $msg, $sc_par_lst);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->sql_insert_user($sc, $norm_obj, $msg, $sc_par_lst);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the sql statement creation to update the user row with the delta to the user row in the database
     * for all allowed sql database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox|sandbox_multi $usr_chg the user overwrites as they should be after the change
     * @param sandbox|sandbox_multi $usr_db the user row as it is in the database before the change
     * @param array $sc_par_lst_in the parameters for the sql statement creation
     * @return bool true if all tests are fine
     */
    function assert_sql_update_user(
        sql_creator           $sc,
        sandbox|sandbox_multi $usr_chg,
        sandbox|sandbox_multi $usr_db,
        array                 $sc_par_lst_in = [sql_type::LOG]
    ): bool
    {
        $msg = new user_message($this->usr1);
        $sc_par_lst = new sql_type_list($sc_par_lst_in);

        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_chg->sql_update_user($sc, $usr_db, $msg, $sc_par_lst);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_chg->sql_update_user($sc, $usr_db, $msg, $sc_par_lst);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statement creation to add a database row
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param array $sc_par_lst_in the parameters for the sql statement creation
     * @return bool true if all tests are fine
     */
    function assert_sql_insert(sql_creator $sc, object $usr_obj, array $sc_par_lst_in = []): bool
    {
        $msg = new user_message();
        if ($usr_obj::class == user::class) {
            $msg->usr = $this->usr_admin;
        } else {
            $msg->usr = $this->usr1;
        }
        $sc_par_lst = new sql_type_list($sc_par_lst_in);
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        if (in_array($usr_obj::class, def::CLASSES_CHANGE_LOG)) {
            $qp = $usr_obj->sql_insert_log($sc, $msg, $sc_par_lst);
        } else {
            $qp = $usr_obj->sql_insert($sc, $msg, $sc_par_lst);
        }
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            if (in_array($usr_obj::class, def::CLASSES_CHANGE_LOG)) {
                $qp = $usr_obj->sql_insert_log($sc, $msg, $sc_par_lst);
            } else {
                $qp = $usr_obj->sql_insert($sc, $msg, $sc_par_lst);
            }
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statement creation to add a database row
     * returns the expected error message
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param array $sc_par_lst_in the parameters for the sql statement creation
     * @return bool true if all tests are fine
     */
    function assert_sql_insert_fail(
        sql_creator $sc,
        object      $usr_obj,
        array       $sc_par_lst_in = []
    ): bool
    {
        $lib = new library();
        $class = $lib->class_to_name($usr_obj::class);
        $test_name = 'if a mandatory parameter in a ' . $class . ' object is not set an error message should be returned';
        $msg = new user_message();
        $sc_par_lst = new sql_type_list($sc_par_lst_in);
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->sql_insert($sc, $msg, $sc_par_lst);
        return $this->assert_false($test_name, $msg->is_ok());
    }

    /**
     * check the SQL statement creation to update a database row
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox_named|sandbox_multi|CombineObject|db_object_seq_id $usr_obj the user sandbox object e.g. a word
     * @param sandbox_named|sandbox_multi|CombineObject|db_object_seq_id|user $db_obj must be the same object as the $usr_obj but with the values from the database before the update
     * @param array $sql_type_array the parameters for the sql statement creation
     * @return bool true if all tests are fine
     */
    function assert_sql_update(
        sql_creator                                                     $sc,
        sandbox_named|sandbox_multi|CombineObject|db_object_seq_id      $usr_obj,
        sandbox_named|sandbox_multi|CombineObject|db_object_seq_id|user $db_obj,
        array                                                           $sql_type_array = []
    ): bool
    {
        $msg = new user_message();
        if ($usr_obj::class == user::class) {
            $msg->usr = $this->usr_admin;
        } else {
            $msg->usr = $this->usr1;
        }
        $sc_par_lst = new sql_type_list($sql_type_array);
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->sql_update($sc, $db_obj, $msg, $sc_par_lst);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->sql_update($sc, $db_obj, $msg, $sc_par_lst);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the sql function that excludes an object for the user,
     * once as the insert of a new user row and once as the update of an existing user row,
     * and that a user row which already excludes the object leads to no sql
     *
     * @param sql_creator $sc the test database connection
     * @param sandbox $usr_obj the object that should be excluded for the user
     * @return bool true if all sql statements match the expected fixtures
     */
    function assert_sql_exclude(sql_creator $sc, sandbox $usr_obj): bool
    {
        $msg = new user_message($this->usr1);
        $obj_excl = clone $usr_obj;
        $obj_excl->exclude();
        $db_rec_usr = clone $usr_obj;
        $db_rec_usr->usr_cfg_id = $usr_obj->id();
        $result = true;
        foreach ([$usr_obj, $db_rec_usr] as $db_rec) {
            foreach ([sql_db::POSTGRES, sql_db::MYSQL] as $db_type) {
                $sc->reset($db_type);
                $qp = $obj_excl->sql_exclude($sc, $db_rec, $msg);
                $result = ($result and $qp != null and $this->assert_qp($qp, $sc->db_type));
            }
        }
        $lib = new library();
        $class = $lib->class_to_name($usr_obj::class);
        // a standard row loaded from the database with excluded 0 must give the same insert function,
        // because both are prepared with the same name
        $db_rec_std = clone $usr_obj;
        $db_rec_std->include();
        $sc->reset(sql_db::POSTGRES);
        $qp_fixture = $obj_excl->sql_exclude($sc, $usr_obj, $msg);
        $sc->reset(sql_db::POSTGRES);
        $qp_loaded = $obj_excl->sql_exclude($sc, $db_rec_std, $msg);
        $this->assert('the ' . $class . ' exclude insert with excluded 0 of the standard row', $qp_loaded->sql, $qp_fixture->sql);
        $this->assert('... and its parameters', $qp_loaded->par, $qp_fixture->par);
        // the user row already excludes the object, so the exclude of a repeated delete has nothing to write
        $db_rec_excl = clone $db_rec_usr;
        $db_rec_excl->exclude();
        $sc->reset(sql_db::POSTGRES);
        $qp = $obj_excl->sql_exclude($sc, $db_rec_excl, $msg);
        $this->assert_true('the ' . $class . ' exclude of a user row that already excludes it has no sql', $qp == null);
        return $result;
    }

    /**
     * check the do not update a link guard of one link class: a link with a database id never gets another
     * from, predicate or to, neither by the save (is_link_changed) nor by the sql update creation
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox_link $lnk a link with a database id as it is in the database
     * @param array $changed_lst the copies of the link with another part, e.g. 'from' => the link with another from
     * @return void
     */
    function assert_link_guard(sql_creator $sc, sandbox_link $lnk, array $changed_lst): void
    {
        $lib = new library();
        $class = $lib->class_to_name($lnk::class);
        $same = clone $lnk;
        $this->assert_false('the ' . $class . ' guard accepts the same link', $same->is_link_changed($lnk));
        foreach ($changed_lst as $part => $changed) {
            $this->assert_true('the ' . $class . ' guard refuses another ' . $part, $changed->is_link_changed($lnk));
            $msg = new user_message($this->usr1);
            $sc->reset(sql_db::POSTGRES);
            $qp = $changed->sql_update($sc, $lnk, $msg);
            $refused = ($qp === null and !$msg->is_ok());
            $this->assert_true('... also in the sql update of another ' . $part, $refused);
        }
    }

    /**
     * check the SQL statement creation to change the owner of a value or result, which an admin has requested
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param user $usr the target owner
     * @param sandbox_multi $db_obj the object with the values and the owner from the database before the update
     * @param float|DateTime|null $val the value of the target owner if it becomes the standard too
     * @return bool true if all tests are fine
     */
    function assert_sql_update_owner(
        sql_creator         $sc,
        user                $usr,
        sandbox_multi       $db_obj,
        float|DateTime|null $val = null
    ): bool
    {
        $msg = new user_message($this->usr_admin);

        $usr_obj = $db_obj->clone_all();
        $usr_obj->set_user($usr);
        if ($val !== null) {
            $usr_obj->set_value($val);
        }

        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->sql_update_owner($sc, $db_obj, $msg);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->sql_update_owner($sc, $db_obj, $msg);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statement to delete a database row
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param array $sc_par_lst_in the parameters for the sql statement creation
     * @return bool true if all tests are fine
     */
    function assert_sql_delete(sql_creator $sc, object $usr_obj, array $sc_par_lst_in = []): bool
    {
        $msg = new user_message();
        // use the system user for the sql creation test because otherwise no statement would be created e.g. to delete a verb
        $msg->usr = $this->usr_system;
        $sc_par_lst = new sql_type_list($sc_par_lst_in);
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->sql_delete($sc, $msg, $sc_par_lst);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->sql_delete($sc, $msg, $sc_par_lst);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statement to load a db object by id
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param array $sc_par_lst_in the parameters for the sql statement creation
     * @return bool true if all tests are fine
     */
    function assert_sql_by_id(sql_creator $sc, object $usr_obj, array $sc_par_lst_in = []): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_id($sc, $usr_obj->id());
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_id($sc, $usr_obj->id());
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * similar to assert_sql_by_id, but for the parent/formula id type
     *
     * @param sql_creator $sc the test database connection
     * @param element_list $lst the empty word list object
     * @param int $frm_id the formula id that should be used for selecting the elements
     * @param string $test_name the test name only for the test log
     * @return void
     */
    function assert_sql_by_frm_id(sql_creator $sc, element_list $lst, int $frm_id, string $test_name = ''): void
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $lst->load_sql_by_frm_id($sc, $frm_id);
        $result = $this->assert_qp($qp, $sc->db_type, $test_name);

        // check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $lst->load_sql_by_frm_id($sc, $frm_id, $test_name);
            $this->assert_qp($qp, $sc->db_type);
        }
    }

    /**
     * check the SQL statement to load the default object by id
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox|sandbox_multi $usr_obj the user sandbox object is e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_standard(sql_creator $sc, sandbox|sandbox_multi $usr_obj): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_standard($usr_obj->id(), $sc);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_standard($usr_obj->id(), $sc);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statement to load the default objects of many ids with one query
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox|sandbox_multi $usr_obj the user sandbox object is e.g. a word or a value
     * @param array $ids the database ids of the objects that should be loaded
     * @return bool true if all tests are fine
     */
    function assert_sql_standard_by_ids(
        sql_creator           $sc,
        sandbox|sandbox_multi $usr_obj,
        array                 $ids = array(1, 2)
    ): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_standard_by_ids($sc, $ids);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_standard_by_ids($sc, $ids);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statement to load the default object by the name
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox_named|sandbox_link_named|group $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_standard_by_name(sql_creator $sc, sandbox_named|sandbox_link_named|group $usr_obj): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_standard_by_name($usr_obj->name(), $sc);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_standard_by_name($usr_obj->name(), $sc);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statement to load the default object by the link ids
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox_named|sandbox_link_named $usr_obj the user sandbox object is e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_standard_by_link(sql_creator $sc, sandbox_link|sandbox_link_named $usr_obj): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_standard_by_link(
            $usr_obj->from_field(), $usr_obj->from_id(),
            $usr_obj->to_field(), $usr_obj->to_id(), $sc);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_standard_by_link(
                $usr_obj->from_field(), $usr_obj->from_id(),
                $usr_obj->to_field(), $usr_obj->to_id(), $sc);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statement to load the default object by the link ids
     * for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox_named|sandbox_link_named $usr_obj the user sandbox object is e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_standard_by_type_link(sql_creator $sc, sandbox_link|sandbox_link_named $usr_obj): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_standard_by_type_link(
            $usr_obj->from_field(), $usr_obj->from_id(),
            $usr_obj->type_field(), $usr_obj->predicate_id,
            $usr_obj->to_field(), $usr_obj->to_id(), $sc);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_standard_by_type_link(
                $usr_obj->from_field(), $usr_obj->from_id(),
                $usr_obj->type_field(), $usr_obj->predicate_id,
                $usr_obj->to_field(), $usr_obj->to_id(), $sc);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statements to get the user sandbox changes
     * e.g. the value a user has changed of word, triple, value or formulas
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox|sandbox_multi $usr_obj the user sandbox object e.g. a word or group
     * @param array $sc_par_lst_in the parameters for the sql statement creation
     * @return bool true if all tests are fine
     */
    function assert_sql_user_changes(sql_creator $sc, sandbox|sandbox_multi $usr_obj, array $sc_par_lst_in = []): bool
    {
        $sc_par_lst = new sql_type_list($sc_par_lst_in);
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_user_changes($sc, $sc_par_lst);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_user_changes($sc, $sc_par_lst);
            $result = $this->assert_qp($qp, $sc->db_type);
        }

        return $result;
    }

    /**
     * check the SQL statements to get all users that have changed the object
     * TODO Prio 2 add this test once to each user object type
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox|sandbox_value $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_changer(sql_creator $sc, sandbox|sandbox_value $usr_obj): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_changer($sc);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_changer($sc);
            $result = $this->assert_qp($qp, $sc->db_type);
        }

        return $result;
    }

    /**
     * check the SQL statements to get the users that has created the most often used db row
     * TODO Prio 2 add this test once to each relevant object type (at least once for named sandbox, link and value)
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox|sandbox_value $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_median_user(sql_creator $sc, sandbox|sandbox_value $usr_obj): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_median_user($sc);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_median_user($sc);
            $result = $this->assert_qp($qp, $sc->db_type);
        }

        return $result;
    }

    /**
     * check the SQL statements to get the users that have ever done a change
     * e.g. to clean up changes not needed any more
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox|sandbox_multi $usr_obj the user sandbox object e.g. a word or a value
     * @return bool true if all tests are fine
     */
    function assert_sql_changing_users(sql_creator $sc, sandbox|sandbox_multi $usr_obj): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_of_users_that_changed($sc);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_of_users_that_changed($sc);
            $result = $this->assert_qp($qp, $sc->db_type);
        }

        return $result;
    }

    /**
     * check the SQL statements to get the users that have ever changed one of many objects
     * e.g. to show the changes of the other users on the user page
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox|sandbox_multi $usr_obj the user sandbox object e.g. a word or a value
     * @param array $ids the database ids of the objects that should be checked
     * @return bool true if all tests are fine
     */
    function assert_sql_changing_users_by_ids(
        sql_creator           $sc,
        sandbox|sandbox_multi $usr_obj,
        array                 $ids = array(1, 2)
    ): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_of_users_that_changed_by_ids($sc, $ids);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_of_users_that_changed_by_ids($sc, $ids);
            $result = $this->assert_qp($qp, $sc->db_type);
        }

        return $result;
    }


    /*
     * SQL for named
     */

    /**
     * check the SQL statement to load a db object by name for all allowed SQL database dialects
     * similar to assert_sql_by_id but select one row based on the name
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_by_name(sql_creator $sc, object $usr_obj): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_name($sc, 'System test', $usr_obj::class);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_name($sc, 'System test', $usr_obj::class);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statements to load named sandbox objects by a pattern for the name
     * for all allowed SQL database dialects
     * TODO Prio 2 add unit and load test for triple, verb, view and component list
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param string $pattern the pattern for the name used for testing
     * @return bool true if all tests are fine
     */
    function assert_sql_like(sql_creator $sc, object $usr_obj, string $pattern = ''): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_like($sc, $pattern);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_like($sc, $pattern);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statements to load a sandbox object by term
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox $usr_obj the user sandbox object e.g. a view
     * @param term $trm the term used for the sql statement creation
     * @return bool true if all tests are fine
     */
    function assert_sql_by_term(sql_creator $sc, sandbox $usr_obj, term $trm): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_term($sc, $trm);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_term($sc, $trm);
            $result = $this->assert_qp($qp, $sc->db_type);
        }

        return $result;
    }


    /*
     * SQL for code id
     */

    /**
     * check the object load by name SQL statements for all allowed SQL database dialects
     * similar to assert_load_sql but select one row based on the code id
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a verb
     * @return bool true if all tests are fine
     */
    function assert_sql_by_code_id(sql_creator $sc, object $usr_obj): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_code_id($sc, 'System test', $usr_obj::class);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_code_id($sc, 'System test', $usr_obj::class);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }


    /*
     * SQL for link
     */

    /**
     * check the SQL statements for user object load by linked objects for all allowed SQL database dialects
     * similar to assert_sql_by_id but select one row based on the linked components
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox_link $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_by_link(sql_creator $sc, sandbox_link $usr_obj): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        if ($usr_obj::class == ref::class) {
            $target_id = 'external key';
        } else {
            $target_id = 3;
        }
        $qp = $usr_obj->load_sql_by_link($sc, 1, 1, $target_id, $usr_obj::class);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_link($sc, 1, 1, $target_id, $usr_obj::class);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the object load SQL statements for all allowed SQL database dialects
     *
     * @param sql_db $db_con does not need to be connected to a real database
     * @param object $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_all_paged(sql_db $db_con, object $usr_obj): bool
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $usr_obj->load_sql_all($db_con, 10, 2);
        $result = $this->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $usr_obj->load_sql_all($db_con, 10, 2);
            $result = $this->assert_qp($qp, $db_con->db_type);
        }
        return $result;
    }


    /*
     * SQL for preloaded types
     */

    /**
     * check the object load SQL statements for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param string $class to define the database type if it does not match the class
     * @return bool true if all tests are fine
     */
    function assert_sql_all(sql_creator $sc, object $usr_obj, string $class = ''): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_all($sc, $class);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_all($sc, $class);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }


    /*
     * SQL for log
     */

    /**
     * check the object load by id list SQL statements for all allowed SQL database dialects
     * similar to assert_load_sql but for a user
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_by_user(sql_creator $sc, object $usr_obj): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_user($sc, $this->usr1);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_user($sc, $this->usr1);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /*
     * SQL for id list
     */

    /**
     * check the object load by id list SQL statements for all allowed SQL database dialects
     * similar to assert_sql_by_id but for an id list
     *
     * @param string $test_name the description of the test
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param array|phr_ids|trm_ids|fig_ids|null $ids the ids that should be loaded
     * @param value_types|null $val_types if not null load only the types of this list
     * @return bool true if all tests are fine
     */
    function assert_sql_by_ids(
        string                             $test_name,
        sql_creator                        $sc,
        object                             $usr_obj,
        array|phr_ids|trm_ids|fig_ids|null $ids = array(1, 2),
        value_types|null                   $val_types = null
    ): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_ids($sc, $ids, 0, 0, false, $val_types);
        $result = $this->assert_qp($qp, $sc->db_type, $test_name);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_ids($sc, $ids, 0, 0, false, $val_types);
            $result = $this->assert_qp($qp, $sc->db_type, $test_name);
        }
        return $result;
    }

    /**
     * check the object load by id list SQL statements for all allowed SQL database dialects
     * similar to assert_sql_by_id but for an id list
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_names_by_ids(sql_creator $sc, object $usr_obj, ?array $ids = array(1, 2)): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_names_sql_by_ids($sc, $ids);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_names_sql_by_ids($sc, $ids);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the object load by id list SQL statements for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $lst_obj the user sandbox object e.g. a word
     * @param sandbox_named|sandbox_link_named|combine_named $sbx the user sandbox object e.g. a word
     * @param string $pattern the pattern to filter
     * @return bool true if all tests are fine
     */
    function assert_sql_names(
        sql_creator                                    $sc,
        object                                         $lst_obj,
        sandbox_named|sandbox_link_named|combine_named $sbx,
        string                                         $pattern = ''
    ): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $lst_obj->load_sql_names($sc, $sbx, $pattern);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $lst_obj->load_sql_names($sc, $sbx, $pattern);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statements to load a list by name for all allowed SQL database dialects
     * similar to assert_sql_by_ids but for a name list
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param array $names with the names of the objects that should be loaded
     * @return bool true if all tests are fine
     */
    function assert_sql_by_names(sql_creator $sc, object $usr_obj, array $names): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_names($sc, $names);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_names($sc, $names);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statements to load a group by phrase list for all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param phrase $phr with the names of the objects that should be loaded
     * @return bool true if all tests are fine
     */
    function assert_sql_by_phrase(sql_creator $sc, object $usr_obj, phrase $phr): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_phr($sc, $phr);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_phr($sc, $phr);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * test the SQL statement creation for a value or result list
     * similar to assert_load_sql but for a phrase list
     *
     * @param string $test_name does not need to be connected to a real database
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param phrase_list $phr_lst the phrase list that should be used for the sql creation
     * @param bool $or if true all values are returned that are linked to any phrase of the list
     */
    function assert_sql_by_phr_lst(
        string      $test_name,
        object      $usr_obj,
        phrase_list $phr_lst,
        bool        $or = false
    ): void
    {
        // check the Postgres query syntax
        $sc = new sql_creator();
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_phr_lst($sc, $phr_lst, false, $or);
        $result = $this->assert_qp($qp, $sc->db_type, $test_name);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_phr_lst($sc, $phr_lst, false, $or);
            $this->assert_qp($qp, $sc->db_type, $test_name);
        }
    }

    /**
     * check the SQL statements to load a list of result by group
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param group $grp with the phrase to select the results
     * @param bool $by_source set to true to force the selection e.g. by source phrase group id
     * @return bool true if all tests are fine
     */
    function assert_sql_by_group(sql_creator $sc, object $usr_obj, group $grp, bool $by_source = false): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        if ($by_source) {
            $qp = $usr_obj->load_sql_by_src_grp($sc, $grp);
        } else {
            $qp = $usr_obj->load_sql_by_grp($sc, $grp);
        }
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            if ($by_source) {
                $qp = $usr_obj->load_sql_by_src_grp($sc, $grp);
            } else {
                $qp = $usr_obj->load_sql_by_grp($sc, $grp);
            }
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }


    /*
     * SQL for list by ...
     */

    /**
     * check the SQL statements for loading a list of objects in all allowed SQL database dialects
     *
     * @param sql_db $db_con does not need to be connected to a real database
     * @param object $lst_obj the list object e.g. a result list
     * @param object $select_obj the named user sandbox or phrase group object used for the selection e.g. a formula
     * @param bool $by_source set to true to force the selection e.g. by source phrase group id
     * @return bool true if all tests are fine
     */
    function assert_sql_list_by_ref(sql_db $db_con, object $lst_obj, object $select_obj, bool $by_source = false): bool
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $lst_obj->load_sql_by_obj($db_con, $select_obj, $by_source);
        $result = $this->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $lst_obj->load_sql_by_obj($db_con, $select_obj, $by_source);
            $result = $this->assert_qp($qp, $db_con->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statements for loading a list of objects selected by the type in all allowed SQL database dialects
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param object $lst_obj the list object e.g. batch job list
     * @param string $type_code_id the type code id that should be used for the selection
     * @return bool true if all tests are fine
     */
    function assert_sql_list_by_type(sql_creator $sc, object $lst_obj, string $type_code_id): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $lst_obj->load_sql_by_type($sc, $type_code_id, $lst_obj::class);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $lst_obj->load_sql_by_type($sc, $type_code_id, $lst_obj::class);
            $result = $this->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }


    /*
     * SQL check util
     */

    /**
     * test the SQL statement creation for a value
     *
     * @param sql_par $qp the query parameters that should be tested
     * @param string $dialect if not Postgres the name of the SQL dialect
     * @param string $test_name description of the test without the sql name
     * @return bool true if the test is fine
     */
    function assert_qp(
        sql_par $qp,
        string  $dialect = '',
        string  $test_name = '',
        string  $file_name_ext = ''
    ): bool
    {
        $lib = new library();
        $created_sql = $lib->sql_format($qp->sql . $qp->call_sql . ' ' . $qp->call);
        $file_path = test_paths::RESOURCE . $this->assert_sql_file_path($qp->name . $file_name_ext, $dialect);
        $sql_test_name = $this->name . 'sql creation of ' . $qp->name . ' (' . $dialect . ') to ' . $test_name;
        // the sql creation compares against a resource file, so a file timeout is used to avoid a false timeout
        $result = $this->assert_file($sql_test_name, $created_sql, $file_path, test_files::SQL, '', self::TIMEOUT_LIMIT_FILE);

        // check if the prepared sql name is unique always based on the  Postgres query parameter creation
        if ($dialect == sql_db::POSTGRES) {
            $result = $this->assert_sql_name_unique($qp->name . $file_name_ext);
        }

        return $result;
    }

    /**
     * build the filename where the expected sql statement is saved
     *
     * @param string $name the unique name of the query
     * @param string $dialect the db dialect
     * @return string the filename including the resource path
     */
    private function assert_sql_file_path(string $name, string $dialect = ''): string
    {
        if ($dialect == sql_db::POSTGRES) {
            $file_name_ext = '';
        } elseif ($dialect == sql_db::MYSQL) {
            $file_name_ext = self::FILE_MYSQL;
        } else {
            $file_name_ext = $dialect;
        }
        return $this->resource_path . $name . $file_name_ext . self::FILE_EXT;
    }

    /**
     * get the expected sql statement from the test resource file
     *
     * @param string $name the unique name of the query
     * @param string $dialect the db dialect
     * @return string the expected sql statement or the missing file message
     */
    function assert_sql_expected(string $name, string $dialect = ''): string
    {
        $file_name = $this->assert_sql_file_path($name, $dialect);
        $expected_sql = $this->file($file_name);
        if ($expected_sql == '') {
            $msg = 'File ' . $file_name . ' with the expected SQL statement is missing.';
            log_err($msg);
            $expected_sql = $msg;
        }
        return $expected_sql;
    }

    /**
     * test a SQL statement
     *
     * @param string $created the created SQL statement that should be checked
     * @param string $expected the fixed SQL statement that is supposed to be correct
     * @return bool true if the created SQL statement matches the expected SQL statement if the formatting is removed
     */
    function assert_sql(string $name, string $created, string $expected): bool
    {
        $lib = new library();
        return $this->assert($name, $lib->trim_sql($created), $lib->trim_sql($expected));
    }

    /**
     * compare the created SQL statement with the expected statement from the test resource file
     * and create or update the expected file with the created statement
     * if the comparison fails and test_files::AUTO_UPDATE_TEST_FILES is set
     * (single place that may overwrite an expected SQL file, similar to assert_file for html)
     *
     * @param string $name the unique name of the query
     * @param string $dialect the db dialect that selects the expected file
     * @param string $created the created SQL statement that should be checked
     * @param string $test_name the description of the test if it should differ from the query name
     * @return bool true if the created SQL statement matches the expected statement
     */
    function assert_sql_and_update(string $name, string $dialect, string $created, string $test_name = ''): bool
    {
        $expected_sql = $this->assert_sql_expected($name, $dialect);
        if ($test_name == '') {
            $test_name = $name;
        }
        $result = $this->assert_sql($test_name, $created, $expected_sql);
        if (!$result and test_files::AUTO_UPDATE_TEST_FILES) {
            // format the created sql the same way as the existing test resource files
            // and write it to the resource path (assert_sql_file_path is relative to it)
            $lib = new library();
            $created = $this->pod_neutral($created);
            $this->update_file($this->assert_sql_file_path($name, $dialect), $lib->sql_format($created));
        }
        return $result;
    }

    /**
     * test a SQL statement
     *
     * @param string $haystack the fixed SQL statement that is edit by hand
     * @param string $needle the created SQL statement that should be part of the hand combined sql setup script
     * @return bool true if the created SQL statement matches the expected SQL statement if the formatting is removed
     */
    function assert_sql_contains(string $name, string $haystack, string $needle): bool
    {
        $lib = new library();
        return $this->assert_text_contains($name, $lib->trim_sql($haystack), $lib->trim_sql($needle));
    }

    /**
     * check if the SQL query name is unique
     * should be called once per query, but not for each SQL dialect
     *
     * @param string $sql_name the SQL query name that is supposed to be unique
     * @return bool true if the name has not been tested before and is therefore expected to be unique
     */
    function assert_sql_name_unique(string $sql_name): bool
    {
        $result = false;
        if (!in_array($sql_name, $this->unique_sql_names)) {
            $result = true;
            $this->unique_sql_names[] = $sql_name;
        }
        return $this->assert('is SQL name ' . $sql_name . ' unique', $result, true);
    }


    /*
     * SQL checks to review
     */

    /**
     * similar to assert_load_sql but for the load_sql_obj_vars that
     * TODO Prio 2 should be replaced by assert_load_sql_id, assert_load_sql_name, assert_load_sql_all, ...
     * TODO Prio 2 check that all assert_load_sql_ use by more that one test are here
     * TODO Prio 2 in the assert_load_sql_ functions used for one test object only use the forwarded $t and $db_con vars
     *
     * check the object load SQL statements for all allowed SQL database dialects
     *
     * @param sql_db $db_con does not need to be connected to a real database
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param string $class to define the database type if it does not match the class
     * @return bool true if all tests are fine
     */
    function assert_sql_by_obj_vars(sql_db $db_con, object $usr_obj, string $class = ''): bool
    {
        if ($class == '') {
            $class = get_class($usr_obj);
        }

        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $usr_obj->load_sql_obj_vars($db_con, $class);
        $result = $this->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $usr_obj->load_sql_obj_vars($db_con, $class);
            $result = $this->assert_qp($qp, $db_con->db_type);
        }
        return $result;
    }


    /*
     * db load
     */

    /**
     * check the object loading by id
     *
     * @param sandbox_named|sandbox_link|sandbox_multi|type_object|db_id_object_non_sandbox $usr_obj the user sandbox object e.g. a word
     * @param int|string $id the id of the object if not 1
     * @return bool the load object to use it for more tests
     */
    function assert_load_by_id(sandbox_named|sandbox_link|sandbox_multi|type_object|db_id_object_non_sandbox $usr_obj, int|string $id = 1): bool
    {
        $msg = new user_message();
        // check the loading via id and check if the id has been mapped
        $test_name = 'load ' . $usr_obj::class . ' by id ' . $id;
        $usr_obj->reset(true);
        $usr_obj->id = 0;
        $usr_obj->load_by_id($id, $msg);
        return $this->assert($test_name, $usr_obj->id(), $id);
    }

    /**
     * check the object loading by  name
     *
     * @param sandbox_named|sandbox_link|type_object|db_id_object_non_sandbox $usr_obj the user sandbox object e.g. a word
     * @param string $name the name of the object
     * @return bool the load object to use it for more tests
     */
    function assert_load_by_name(sandbox_named|sandbox_link|type_object|db_id_object_non_sandbox $usr_obj, string $name = ''): bool
    {
        $msg = new user_message();
        $lib = new library();
        // check the loading via name
        $test_name = 'check the loading of a ' . $lib->class_to_name($usr_obj::class) . ' by name ' . $name
            . ' and check if the name has been mapped';
        $usr_obj->reset(true);
        $usr_obj->id = 0;
        $usr_obj->set_name('');
        $usr_obj->load_by_name($name, $msg);
        return $this->assert($test_name, $usr_obj->name(), $name);
    }

    /**
     * check the object loading by id and name
     *
     * @param sandbox_named|sandbox_link_named $usr_obj the user sandbox object e.g. a word
     * @param string $name the name of the object
     * @param int $id the id of the object if not 1
     * @return bool the load object to use it for more tests
     */
    function assert_load(sandbox_named|sandbox_link_named $usr_obj, string $name = '', int $id = 1): bool
    {
        $msg = new user_message();
        // check the loading via name and check the id
        $test_name = 'load ' . $usr_obj::class . ' by name ' . $name;
        $usr_obj->reset(true);
        $usr_obj->load_by_name($name, $msg);
        $result = $this->assert($test_name, $usr_obj->id(), $id);

        // ... and check the loading via id and check the name
        if ($result) {
            $test_name = 'load ' . $usr_obj::class . ' by id ' . $id;
            $usr_obj->reset(true);
            $usr_obj->load_by_id($id, $msg);
            $result = $this->assert($test_name, $usr_obj->name(), $name);
        }
        return $result;
    }

    function assert_load_by_code_id(sandbox_named $usr_obj, string $code_id = '', int $id = 1): bool
    {
        $msg = new user_message();
        $test_name = 'load ' . $usr_obj::class . ' by code_id ' . $code_id;
        $usr_obj->reset(true);
        $usr_obj->load_by_code_id($code_id, $msg);
        return $this->assert($test_name, $usr_obj->id(), $id);
    }

    /**
     * check the object loading by id and name
     *
     * @param sandbox_link $usr_obj the user sandbox object e.g. a word
     * @param int $fid the id of the from object
     * @param int $typ the id of the link type
     * @param int|string $tid the id of the to object or the unique external key
     * @return bool the load object to use it for more tests
     */
    function assert_load_by_link(sandbox_link $usr_obj, int $fid = 0, int $typ = 1, int|string $tid = 0, int $id = 0): bool
    {
        $msg = new user_message();
        // check the loading via name and check the id
        $lnk_id = $fid . '/' . $typ . '/' . $tid;
        $test_name = 'load ' . $usr_obj::class . ' by ' . $lnk_id;
        $usr_obj->reset(true);
        $usr_obj->load_by_link_id($fid, $msg, $typ, $tid);
        $result = $this->assert($test_name, $usr_obj->id(), $id);

        // ... and check the loading via id and check the name
        if ($result) {
            $test_name = 'load ' . $usr_obj::class . ' by id ' . $id;
            $usr_obj->reset(true);
            $usr_obj->load_by_id($id, $msg);
            $result = $this->assert($test_name, $usr_obj->link_id(), $lnk_id);
        }
        return $result;
    }

    /**
     * check the loading by id and name of a combine object
     *
     * @param combine_object $usr_obj the combine object e.g. a phrase, term or figure
     * @param string $name the name
     * @return bool true if all tests are fine
     */
    function assert_load_combine(combine_object $usr_obj, string $name): bool
    {
        $msg = new user_message();
        // check the loading via id and check the name
        $usr_obj->load_by_id(1, $msg, $usr_obj::class);
        $result = $this->assert($usr_obj::class . '->load', $usr_obj->name(), $name);

        // ... and check the loading via name and check the id
        if ($result) {
            $usr_obj->reset(true);
            $usr_obj->load_by_name($name, $msg);
            $result = $this->assert($usr_obj::class . '->load', $usr_obj->id(), 1);
        }
        return $result;
    }

    /**
     * check the object nor the id and nor the name is used
     *
     * @param sandbox_named $usr_obj the user sandbox object e.g. a word
     * @param string $name the name of the object
     * @param int $id the id of the object if not 1
     * @return bool the load object to use it for more tests
     */
    function assert_not_exist(sandbox_named $usr_obj, string $name = '', int $id = 1): bool
    {
        $msg = new user_message();
        // check the loading via name and check the id
        $test_name = 'load ' . $usr_obj::class . ' by name ' . $name . ' returns zero';
        $usr_obj->reset(true);
        $usr_obj->load_by_name($name, $msg);
        $result = $this->assert($test_name, $usr_obj->id(), 0);

        // ... and check the loading via id and check the name
        if ($result) {
            $test_name = 'load ' . $usr_obj::class . ' by id ' . $id . ' returns an empty string';
            $usr_obj->reset(true);
            $usr_obj->load_by_id($id, $msg);
            $result = $this->assert($test_name, $usr_obj->name(), '');
        }
        return $result;
    }

    /**
     * create a sql statement to check if any user has uses another than the default value
     * e.g. word, triple, value or formulas has been renamed
     *
     * @param sql_creator $sc a sql creator object that can be empty
     * @param sandbox|sandbox_value $usr_obj the user sandbox object e.g. a word
     * @return bool true if all tests are fine
     */
    function assert_sql_not_changed(sql_creator $sc, sandbox|sandbox_value $usr_obj): bool
    {
        // check the Postgres query syntax
        $usr_obj->set_owner_id(0);
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->not_changed_sql($sc);
        $result = $this->assert_qp($qp, $sc->db_type);

        // ... and check with owner
        if ($result) {
            $usr_obj->set_owner_id(1);
            $qp = $usr_obj->not_changed_sql($sc);
            $result = $this->assert_qp($qp, $sc->db_type);
        }

        // ... and check the MySQL query syntax
        if ($result) {
            $usr_obj->set_owner_id(0);
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->not_changed_sql($sc);
            $result = $this->assert_qp($qp, $sc->db_type);
        }

        // ... and check with owner
        if ($result) {
            $usr_obj->set_owner_id(1);
            $qp = $usr_obj->not_changed_sql($sc);
            $result = $this->assert_qp($qp, $sc->db_type);
        }

        return $result;
    }

    /*
     * assert db write
     */

    /**
     * test if a database save correctly saves to object for the requesting user
     *
     * @param string $test_name the description of the test for the log
     * @param sandbox_multi|db_object_seq_id $dbo the database object
     * @param user_message $msg
     * @return bool true if the test was fine
     */
    function assert_save(
        string                         $test_name,
        sandbox_multi|db_object_seq_id $dbo,
        user_message                   $msg,
        sql_type_list|array            $sc_par_lst = []
    ): bool
    {
        if ($dbo->save($msg, $sc_par_lst)) {
            // reloaded for the requesting user, because the owner of the row is never the user of the loaded object
            $db_obj = $dbo->clone_reset(true);
            $db_obj->load_by_id($dbo->id(), $msg);
            $diff = $db_obj->diff_msg($dbo);
            $this->assert_msg($test_name, $diff);
        }
        return $msg->is_ok();
    }

    /**
     * test if a database delete correctly removes to object for the requesting user
     *
     * @param string $test_name the description of the test for the log
     * @param sandbox_multi|db_object_seq_id $dbo the database object
     * @param user_message $msg
     * @return bool true if the test was fine
     */
    function assert_del(
        string                         $test_name,
        sandbox_multi|db_object_seq_id $dbo,
        user_message                   $msg
    ): int
    {
        if ($dbo->del($msg)) {
            // reloaded for the requesting user, for whom the object should be deleted
            $db_obj = $dbo->clone_reset(true);
            $db_obj->load_by_id($dbo->id(), $msg);
            $this->assert_false($test_name, $db_obj->load_by_id($dbo->id(), $msg));
        }
        return $msg->is_ok();
    }

    /**
     * test if a database insert statement could be created for the given object,
     * and if based on this statement, a database id is returned
     *
     * @param string $test_name the description of the test for the log
     * @param sandbox_multi|db_object_seq_id $dbo the database object
     * @param array $sc_par_lst list of parameters for the SQL creation
     * @return int the database id of the row just created
     */
    function assert_insert(
        string                         $test_name,
        sandbox_multi|db_object_seq_id $dbo,
        user_message                   $msg,
        array                          $sc_par_lst = []
    ): int
    {
        global $db_con;

        $is_val = false;
        if (in_array($dbo::class, def::DB_TYPES_NO_SEQ)) {
            $is_val = true;
        }
        $db_id = 0;
        $sc = $db_con->sql_creator();
        $qp = $dbo->sql_insert($sc, $msg, new sql_type_list($sc_par_lst));
        if ($msg->is_ok()) {
            $msg_txt = 'add ' . $dbo->dsp_id() . ' for system testing';
            if ($db_con->insert($qp, $msg_txt, $msg, new sql_message(), false, $is_val)) {
                $db_id = $msg->get_row_id();
                if ($db_id <= 0) {
                    $msg->add(msg_id::DB_INSERT_ID_MISSING, [
                        msg_id::VAR_NAME => $dbo->dsp_id()
                    ]);
                } else {
                    $dbo->id = $db_id;
                }
            }
        }
        if (!$this->assert_msg($test_name, $msg)) {
            $db_id = 0;
        }
        return $db_id;
    }

    /**
     * test if a database update statement could be created for the given object,
     * and if based on this statement, a database row updated
     * TODO Prio 2 make it private to force to use the save function whereever possible
     *
     * @param string $test_name the description of the test for the log
     * @param db_object_seq_id $dbo the database object
     * @param array $sc_par_lst list of parameters for the SQL creation
     * @return bool true if everything is fine
     */
    function assert_update(
        string           $test_name,
        db_object_seq_id $dbo,
        user_message     $msg,
        array            $sc_par_lst = []
    ): bool
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        // loaded for the requesting user, so that the update compares only the changed fields and not the user
        $db_row = $dbo->clone_reset(true);
        $db_row->load_by_id($dbo->id(), $msg);
        $qp = $dbo->sql_update($sc, $db_row, $msg, new sql_type_list($sc_par_lst));
        if ($msg->is_ok()) {
            $msg_txt = 'update ' . $dbo->dsp_id() . ' for system testing';
            $db_con->update($qp, $msg_txt, $msg);
        }
        return $this->assert_true($test_name, $msg->is_ok());
    }

    /**
     * test if a database delete statement could be created for the given object,
     * and if based on this statement, the database row is removed
     *
     * @param string $test_name the description of the test for the log
     * @param db_object_seq_id $dbo the database object
     * @param array $sc_par_lst list of parameters for the SQL creation
     * @return bool true if everything is fine
     */
    function assert_delete(
        string           $test_name,
        db_object_seq_id $dbo,
        user_message     $msg,
        array            $sc_par_lst = []
    ): bool
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        if ($dbo::class == formula::class) {
            $dbo->delete_elements($msg);
            // the word of the formula name, which formula::del_links removes, and the change log of the word
            $frm_wrd = new word($dbo->get_user());
            $frm_wrd->load_by_name($dbo->name(), $msg);
            if ($frm_wrd->is_loaded()) {
                $dbo->wrd_del($msg);
                $this->cleanup_change_log_of_deleted([$frm_wrd]);
            }
        }
        $qp = $dbo->sql_delete($sc, $msg, new sql_type_list($sc_par_lst));
        if ($msg->is_ok()) {
            $msg_txt = 'delete ' . $dbo->dsp_id() . ' of system testing';
            $db_con->delete($qp, $msg_txt, $msg);
        }
        return $this->assert_true($test_name, $msg->is_ok());
    }

    /**
     * test adding a named sandbox object e.g. a word to the database
     * either via sql function with logging
     * or via prepared sql statement
     *
     * @param string $test_name the description of the test
     * @param sandbox_named|sandbox_link_named $sbx the sandbox object with the vars set for the test
     * @return bool true if the test has been successful
     */
    function assert_write_via_func_or_sql(string $test_name, sandbox_named|sandbox_link_named $sbx): bool
    {
        $msg = new user_message($this->usr1);
        // add the named object and remember the name
        $name = $sbx->name();
        $sbx->save($msg);
        // reset the user_message because we don't care if the object already existed before saving it,
        $msg = new user_message($this->usr1);
        $sbx->reset(true);
        $sbx->load_by_name($name, $msg);
        $result = $this->assert_true($test_name, $sbx->is_loaded());

        // check the log
        if ($result) {
            $id = $sbx->id();
            $log_msg = $sbx->log_last_field_msg($this->usr1, $msg, $sbx->name_field());
            // the save and reload above write to the database, so a db timeout is used to avoid a false timeout
            $result = $this->assert_text_contains($test_name . ' log add', $log_msg, $name, self::TIMEOUT_LIMIT_DB);
            if ($result) {
                $result = $this->assert_text_contains($test_name . ' log add', $log_msg, msg_id::LOG_ADD->value);
            }
        }

        // update the name
        if ($result) {
            $sbx->set_name($name . self::EXT_RENAME);
            $sbx->save($msg);
            $sbx->reset(true);
            $sbx->load_by_id($id, $msg);
            $result = $this->assert_true($test_name, $sbx->is_loaded());

        }

        // check the log
        if ($result) {
            $log_msg = $sbx->log_last_msg($this->usr1, $msg);
            // the update save and reload above write to the database, so a db timeout is used to avoid a false timeout
            $result = $this->assert_text_contains($test_name . ' log update', $log_msg, $name, self::TIMEOUT_LIMIT_DB);
            if ($result) {
                $result = $this->assert_text_contains($test_name . ' log update', $log_msg, msg_id::LOG_UPDATE->value);
            }
        }

        if ($result) {
            // delete the name
            $sbx->del($msg);
        }

        // check the log
        if ($result) {
            $log_msg = $sbx->log_last_msg($this->usr1, $msg);
            // the delete above writes to the database, so a db timeout is used to avoid a false timeout
            $result = $this->assert_text_contains($test_name . ' log delete', $log_msg, $name, self::TIMEOUT_LIMIT_DB);
            if ($result) {
                $result = $this->assert_text_contains($test_name . ' log delete', $log_msg, msg_id::LOG_DEL->value);
            }
        }

        return $result;
    }

    /**
     * test the named user sandbox object by adding it
     * and simulate if different users change it
     *
     * @param sandbox_named|sandbox_link_named $sbx
     * @param string $name target name of the object
     * @param user_message $msg to collect the mapping errors
     * @return bool
     */
    function assert_write_named(
        sandbox_named|sandbox_link_named $sbx,
        string                           $name,
        user_message                     $msg
    ): bool
    {

        // check for leftovers but protect the object to add by using a clone
        $del_sbx = clone $sbx;
        $this->write_named_cleanup($del_sbx, $name, true);

        // remember mandatory fields
        if ($sbx::class == formula::class) {
            $usr_text = $sbx->usr_text;
            $ref_text = $sbx->ref_text;
        }

        /*
         * are all fields saved?
         */

        // add the named object for the test user 1
        $id = $this->write_named_add($sbx, $name, $this->usr1);

        // remember the api json for later compare
        $api_json = $sbx->api_json();

        // check the log
        if ($id != 0) {
            $result = $this->write_named_log($sbx, $sbx->name_field(), $name, msg_id::LOG_ADD->value, $msg);
        } else {
            $result = false;
        }

        // check reset
        if ($result) {
            $result = $this->assert_reset($sbx);
        }

        // check if user 1 can load the added object
        if ($result) {
            $result = $this->assert_load($sbx, $name, $id);
        }

        // check if no relevant fields a lost during save and reload
        if ($result) {
            // remove the fields from the api json towards the frontend that are not expected to be send back to the backend
            $api_json_ex = json_encode($this->json_remove_fields_only_to_ui(json_decode($api_json, true)));
            $sbx_json_ex = json_encode($this->json_remove_fields_only_to_ui(json_decode($sbx->api_json(), true)));
            $result = $this->assert('API json based compare', $sbx_json_ex, $api_json_ex);
        }

        // check if the system reports correctly, that no one has changed the named object
        if ($result) {
            $result = $this->write_named_changed_by_noone($sbx);
        }


        /*
         * rename?
         */

        // check renaming the added object
        $new_name = '';
        if ($result) {
            $new_name = $this->write_named_rename($sbx, $id, $this->usr1);
        }

        // check the log (only if the rename has been done, because the rename log of a skipped rename cannot exist)
        if ($result) {
            $result = $this->write_named_log($sbx, $sbx->name_field(), $new_name, msg_id::LOG_UPDATE->value, $msg, $name);
        }


        /*
         * rename by someone else?
         */

        // check user sandbox based on description
        $old_description = $sbx->description;
        $new_description = $old_description . self::EXT_RENAME;
        if ($result) {
            // if user 2 changes the description
            $result = $this->write_named_update_description($sbx, $this->usr2, $new_description);
        }
        if ($result) {
            // ... user 1 still see the old, because he has been owner of the standard
            $result = $this->write_named_check_description($sbx, $this->usr1, $old_description);
        }
        if ($result) {
            // ... but user 2 still see the new
            $result = $this->write_named_check_description($sbx, $this->usr2, $new_description);
        }
        if ($result) {
            // ... and the user 2 is reported as a changer
            $result = $this->write_named_check_changed_by($sbx, $this->usr2);
        }

        if ($result) {
            // if user 1 also changes the description
            $result = $this->write_named_update_description($sbx, $this->usr1, $new_description);
        }
        if ($result) {
            // ... user 1 see the new
            $result = $this->write_named_check_description($sbx, $this->usr1, $new_description);
        }
        if ($result) {
            // ... and user 2 also see the new
            $result = $this->write_named_check_description($sbx, $this->usr2, $new_description);
        }
        if ($result) {
            // if the owner changes the description and all have the same
            $result = $this->write_named_update_description($sbx, $this->usr1, $old_description);
        }
        if ($result) {
            // ... user 1 see the changed
            $result = $this->write_named_check_description($sbx, $this->usr1, $old_description);
        }
        if ($result) {
            // ... and user 2 also see the changed (TODO Prio 2 or not?)
            $result = $this->write_named_check_description($sbx, $this->usr2, $new_description);
        }


        /*
         * undo rename?
         */

        if ($result) {
            // if user 2 delete it
            $result = $this->write_named_del($sbx, $this->usr2);
        }
        if ($result) {
            // ... for user 2 the object is excluded
            $result = $this->write_named_check_excluded($sbx, $this->usr2);
        }
        if ($result) {
            // ... but still exist for user 1
            $result = $this->write_named_check_description($sbx, $this->usr1, $old_description);
        }


        /*
         * ownership
         */

        if ($result) {
            // check if an admin can force to take over ownership
            $msg = new user_message($this->usr1);
            $result = $this->write_named_ownership($sbx, $this->usr_admin, $this->usr1, $msg);
        }


        /*
         * all delete
         */

        if ($result) {
            // if the owner also deletes it
            $result = $this->write_named_del($sbx, $this->usr1);
        }
        if ($result) {
            // the name is empty and id is not used
            $result = $this->assert_not_exist($sbx, $name, $id);
        }
        if ($result) {
            // ... and the description for user 1 will also be empty
            $result = $this->write_named_check_description($sbx, $this->usr1, '');
        }


        /*
         * owner change
         */

        // restore mandatory fields
        if ($sbx::class == formula::class) {
            $sbx->usr_text = $usr_text;
            $sbx->ref_text = $ref_text;
        }

        if ($result) {
            // add the named object again for test user 1 for owner change test
            $id = $this->write_named_add($sbx, $name, $this->usr1);
        }
        // check the log
        if ($result) {
            if ($id != 0) {
                // user 2 changes the description again to be the fallback user
                $result = $this->write_named_add_description($sbx, $this->usr2, $new_description);
            } else {
                $result = false;
            }
        }

        if ($result) {
            // if the owner deletes it, it is excluded only for the owner ...
            $sbx->set_user($this->usr1);
            $result = $sbx->del(new user_message($this->usr1));
        }
        if ($result) {
            $result = $this->write_named_check_excluded($sbx, $this->usr1);
        }
        if ($result) {
            // ... and user 2 still sees the own description, which is the standard now
            $result = $this->write_named_check_description($sbx, $this->usr2, $new_description);
        }
        if ($result) {
            // if the new owner deletes it too, no user uses it any more
            $result = $this->write_named_del($sbx, $this->usr2);
        }
        if ($result) {
            // the name is empty and id is not used
            $result = $this->assert_not_exist($sbx, $name, $id);
        }
        if ($result) {
            // ... and the description for user 1 will also be empty
            $result = $this->write_named_check_description($sbx, $this->usr1, '');
        }

        // fallback delete
        $this->write_named_cleanup($sbx, $name);

        return $result;
    }

    /**
     * test save to db of non sandbox objects
     *
     * @param user|ip_range|pod|job $obj a non sandbox object that has prepared write functions like the user
     * @param string $key target name of the object
     * @return bool
     */
    function assert_write(
        user|ip_range|pod|job $obj,
        string                $key,
        string                $key_name
    ): bool
    {
        $msg = new user_message($this->usr1);

        // check for leftovers
        $del_obj = clone $obj;
        $this->write_cleanup($del_obj, $key, $key_name);

        /*
         * are all fields saved?
         */

        // add the named object by the test user
        //$id = $this->write_add($obj, $this->usr1);
        $id = 0;

        // remember the api json for later compare
        $api_json = $obj->api_json();

        // check the log
        if ($id != 0) {
            $result = $this->write_log($obj, $this->usr1, $obj->key_field(), $key, msg_id::LOG_ADD->value, $msg);
        } else {
            $result = false;
        }

        /*
        // check reset
        if ($result) {
            $result = $this->assert_reset($obj);
        }

        // check if user 1 can load the added object
        if ($result) {
            $result = $this->assert_load($obj, $name, $id);
        }

        // check if no relevant fields a lost during save and reload
        if ($result) {
            $result = $this->assert('API json based compare', $obj->api_json(), $api_json);
        }

        // check if the system reports correctly, that no one has changed the named object
        if ($result) {
            $result = $this->write_named_changed_by_noone($obj);
        }
        */


        /*
         * rename?
         */

        /*
        // check renaming the added object
        $new_name = '';
        if ($result) {
            $new_name = $this->write_rename($obj, $id, $this->usr1);
        }

        // check the log
        if ($id != 0) {
            $result = $this->write_log($obj, $obj->key_field(), $new_name, msg_id::LOG_UPDATE->value, $name);
        } else {
            $result = false;
        }
        */


        /*
         * all delete
         */

        /*
        if ($result) {
            // if the owner also deletes it
            $result = $this->write_del($obj, $this->usr1);
        }
         */


        // fallback delete
        $this->write_cleanup($obj, $obj->unique_value(), $obj->key_field());

        return $result;
    }


    /**
     * test the link user sandbox object by adding it
     * and simulate if different users change it
     *
     * @param sandbox_link|triple $lnk
     * @param string $name target name of the object
     * @return bool
     */
    function assert_write_link(sandbox_link|triple $lnk, string $name = ''): bool
    {

        /*
         * prepare
         */

        $msg = new user_message();

        // keep the original objects as given
        $ori = clone $lnk;

        // detect the related objects
        $fob = clone $ori->fob();
        if ($fob::class == phrase::class or $fob::class == term::class) {
            $add_from = new word($fob->get_user());
            $add_from->set_name($fob->name());
        } else {
            $add_from = $fob;
        }
        if ($lnk::class == ref::class) {
            $tob = $lnk->to_id();
            $add_to = $lnk->to_id();
        } else {
            $tob = clone $ori->tob();
            if ($tob::class == phrase::class or $tob::class == term::class) {
                $add_to = new word($tob->get_user());
                $add_to->set_name($tob->name());
            } else {
                $add_to = $tob;
            }
        }
        // check for leftovers
        $this->write_named_cleanup($add_from, $ori->from_name(), true);
        if ($lnk::class != ref::class) {
            $this->write_named_cleanup($add_to, $ori->to_name(), true);
        }
        // create the related objects
        $fid = $this->write_named_add($add_from, $fob->name(), $this->usr1);
        if ($lnk::class == ref::class) {
            $tid = $lnk->to_id();
        } else {
            $tid = $this->write_named_add($add_to, $tob->name(), $this->usr1);
        }


        /*
         * are all fields saved?
         */

        // add the named object for the test user 1
        if ($lnk::class == triple::class) {
            $id = $this->write_named_link_add($lnk, $ori, $name, $this->usr1);
        } else {
            $id = $this->write_link_add($lnk, $ori, $this->usr1);
        }

        // remember the api json for later compare
        $api_json = $lnk->api_json();

        // check the log
        if ($id != 0) {
            if ($lnk::class == triple::class) {
                $result = $this->write_named_link_log($lnk, msg_id::LOG_LINK->value, $msg);
            } else {
                $result = $this->write_link_log($lnk, msg_id::LOG_LINK->value, $msg);
            }
        } else {
            $result = false;
        }

        // check reset
        if ($result) {
            $result = $this->assert_reset($lnk);
        }

        // check if user 1 can load the added object
        if ($result) {
            $result = $this->assert_load_by_link($lnk, $fid, $ori->predicate_id(), $tid, $id);
        }

        // check if no relevant fields a lost during save and reload
        if ($result) {
            $result = $this->assert('API json based compare', $lnk->api_json(), $api_json);
        }

        /*
         * sandbox
         */

        if ($lnk::class == formula_link::class or $lnk::class == component_link::class) {
            $old_order_nbr = $lnk->order_nbr;
            $new_order_nbr = $old_order_nbr + 1;
            if ($result) {
                // if user 2 changes the order number
                $result = $this->write_link_update_order_nbr($lnk, $this->usr2, $new_order_nbr);
            }
            if ($result) {
                // ... user 1 still see the old, because he has been owner of the standard
                $result = $this->write_link_check_order_nbr($lnk, $this->usr1, $old_order_nbr);
            }
            if ($result) {
                // ... but user 2 still see the new
                $result = $this->write_link_check_order_nbr($lnk, $this->usr2, $new_order_nbr);
            }
            if ($result) {
                // if user 1 also changes the order number
                $result = $this->write_link_update_order_nbr($lnk, $this->usr1, $new_order_nbr);
            }
            if ($result) {
                // ... user 1 see the new
                $result = $this->write_link_check_order_nbr($lnk, $this->usr1, $new_order_nbr);
            }
            if ($result) {
                // ... and user 2 also see the new
                $result = $this->write_link_check_order_nbr($lnk, $this->usr2, $new_order_nbr);
            }
            if ($result) {
                // if the owner changes the order number and all have the same
                $result = $this->write_link_update_order_nbr($lnk, $this->usr1, $old_order_nbr);
            }
            if ($result) {
                // ... user 1 see the changed
                $result = $this->write_link_check_order_nbr($lnk, $this->usr1, $old_order_nbr);
            }
            if ($result) {
                // ... and user 2 also see the changed (TODO Prio 2 or not?)
                $result = $this->write_link_check_order_nbr($lnk, $this->usr2, $new_order_nbr);
            }
        } elseif ($lnk::class == term_view::class
            or $lnk::class == view_relation::class
            or $lnk::class == ref::class
            or $lnk::class == triple::class) {
            $old_description = $lnk->description;
            $new_description = $old_description . self::EXT_RENAME;
            if ($result) {
                // if user 2 changes the description
                $result = $this->write_link_update_description($lnk, $this->usr2, $new_description);
            }
            if ($result) {
                // ... user 1 still see the old, because he has been owner of the standard
                $result = $this->write_link_check_description($lnk, $this->usr1, $old_description);
            }
            if ($result) {
                // ... but user 2 see the new description
                $result = $this->write_link_check_description($lnk, $this->usr2, $new_description);
            }
            if ($result) {
                // if user 1 also changes the description
                $result = $this->write_link_update_description($lnk, $this->usr1, $new_description);
            }
            if ($result) {
                // ... user 1 see the new
                $result = $this->write_link_check_description($lnk, $this->usr1, $new_description);
            }
            if ($result) {
                // ... and user 2 also see the new
                $result = $this->write_link_check_description($lnk, $this->usr2, $new_description);
            }
            if ($result) {
                // if the owner changes the description and all have the same
                $result = $this->write_link_update_description($lnk, $this->usr1, $old_description);
            }
            if ($result) {
                // ... user 1 see the changed
                $result = $this->write_link_check_description($lnk, $this->usr1, $old_description);
            }
            if ($result) {
                // ... and user 2 also see the changed (TODO Prio 2 or not?)
                $result = $this->write_link_check_description($lnk, $this->usr2, $new_description);
            }
        } else {
            log_err('update test field for ' . $lnk::class . ' not yet defined');
        }


        // cleanup
        $this->write_link_cleanup($lnk, $id);
        $this->write_named_cleanup($ori->fob(), $ori->from_name());
        if ($lnk::class != ref::class) {
            $this->write_named_cleanup($add_to, $ori->to_name());
        }


        return $result;
    }


    /*
     * write test cleanup
     */

    /**
     * remove all remaining test rows of a normal (not user sandbox) object
     *
     * @param user|db_id_object_non_sandbox $obj the named user sandbox object e.g. a user
     * @param string $key the unique key of the object that should be removed
     * @param string $key_name the name unique key of the object that should be removed
     * @param bool $check if true an error message is created if the object needs to be removed
     *                    e.g. to detect incomplete cleanup of previous tests
     * @return void
     */
    function write_cleanup(user|db_id_object_non_sandbox $obj, string $key, string $key_name, bool $check = false): void
    {
        // the admin as the requesting user, because the permission check of del() reads it from the message
        $msg = new user_message($this->usr_admin);
        $obj->load_by_key($key, $key_name, $msg);
        if ($check) {
            if ($obj->id() != 0) {
                log_warning('Unexpected cleanup of ' . $obj->dsp_id());
            }
        }
        $obj->del($msg, $this->usr_admin);
    }

    /**
     * remove the change log entries of the named test objects before the test rows are deleted, so
     * that no change log entry keeps pointing to a deleted test row (which would grow the log forever)
     *
     * the still existing related row of a test object is loaded by its reserved test name (passed as a
     * const array by cleanup_objects) to confirm it is a test row before its change log is removed;
     * an already deleted test row can no longer be loaded, so its change log entries are detected by
     * the reserved test name part they contain (see cleanup_change_log_deleted)
     *
     * @param sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx the named test object e.g. a word
     * @param array $names the reserved test names to clean up (a const array e.g. word_names::TEST_WORDS)
     * @return void
     */
    function cleanup_change_log(
        sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx,
        array                                                              $names
    ): void
    {
        foreach ($names as $name) {
            $this->cleanup_change_log_of_row($sbx, $name);
        }
        $this->cleanup_change_log_deleted();
    }

    /**
     * remove the change log entries of one still existing named test row
     * the row is loaded by the system user so that a user overlay exclusion does not hide it
     *
     * @param sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx the named test object e.g. a word
     * @param string $name the reserved test name of the row whose change log should be removed
     * @return void
     */
    private function cleanup_change_log_of_row(
        sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx,
        string                                                             $name
    ): void
    {
        $msg = new user_message();
        // a type row has no user overlay, so only a sandbox row is loaded as the system user
        if (!$sbx instanceof type_object) {
            $sbx->set_user($this->usr_system);
        }
        $sbx->load_by_name($name, $msg);
        if ($sbx->id() != 0) {
            $this->delete_change_log_of_obj($sbx::class, $sbx->id());
        }
    }

    /**
     * remove the change log entries that a test user has written on a row of the base data, after the cleanup has
     * removed the user overlay of this user, so that the change log of the row shows no earlier test run
     *
     * @param string $class the class of the row of the base data e.g. triple::class
     * @param int|string $id the database id of the row of the base data e.g. of the triple Geneva (city), or the group id of a value
     * @param user $usr the test user whose overlay has been removed e.g. $this->usr1
     * @return void
     */
    function cleanup_change_log_of_user(string $class, int|string $id, user $usr): void
    {
        if ($usr->id() == $this->usr_system->id()) {
            log_err('the change log of the system user on ' . $class . ' ' . $id
                . ' is the history of the base data, so a test cleanup never removes it');
        } else {
            $this->delete_change_log_of_obj($class, $id, $usr);
        }
    }

    /**
     * delete the change log entries of one test object using the change log entry ids
     * the entries are loaded via the model so they are correctly filtered by the object's table and row
     *
     * @param string $class the class of the test object e.g. word::class, ref::class or group::class
     * @param int|string $id the database (or group) id of the test object whose change log to remove
     * @param user|null $chg_usr null to remove the entries of every user, or only those of this test user
     * @param string $fld the field whose entries are removed, or empty for the entries of every field
     * @return void
     */
    private function delete_change_log_of_obj(string $class, int|string $id, ?user $chg_usr = null, string $fld = ''): void
    {
        global $db_con;
        $msg = new user_message();
        $log_lst = new change_log_list();
        // raise the default page limit so all change log entries of the test row are removed at once
        $log_lst->limit = sql_db::ROW_MAX;
        $log_lst->load_by_obj_fld($class, $msg, $id, $this->usr_system, $fld);
        // the entries are deleted from the table that they are loaded from e.g. a change_values_* table for a
        // value, because the list loads every entry as a change and a change id is unique only within its table,
        // so a delete by the class of the loaded entry removes the changes of other objects with the same ids
        $chg_class = $log_lst->change_class($class, $id, $fld);
        $ids = [];
        foreach ($log_lst->lst() as $chg) {
            if ($chg->id() != 0 and $this->is_change_of($chg, $chg_usr)) {
                $ids[] = $chg->id();
            }
        }
        if ($ids != []) {
            $msg = new user_message($this->usr_system);
            $qp = $db_con->sql_creator()->del_sql_list_without_log($chg_class, change_log::FLD_ID, $ids);
            $db_con->delete($qp, 'cleanup change log of ' . $chg_class, $msg);
        }
    }

    /**
     * @param change_log $chg a change log entry of the row that the cleanup removes
     * @param user|null $chg_usr null for the entries of every user, or the test user whose entries are removed
     * @return bool true if the entry has been written by the given user or no user is given
     */
    private function is_change_of(change_log $chg, ?user $chg_usr): bool
    {
        $result = true;
        if ($chg_usr != null) {
            $result = ($chg->get_user_id() == $chg_usr->id());
        }
        return $result;
    }

    /**
     * remove the change log entries of already deleted test rows
     * such a row can no longer be loaded to confirm via the const arrays that it was a test row, so
     * the entries are detected by the reserved test name part that the logged value must contain
     * protected because test_cleanup uses it to purge the delete entries before the overall check
     *
     * @return void
     */
    protected function cleanup_change_log_deleted(): void
    {
        global $db_con;
        $msg = new user_message($this->usr_system);
        $qp = $this->change_log_deleted_qp($db_con->sql_creator());
        $db_con->delete($qp, 'cleanup change log of deleted test rows', $msg);
    }

    /**
     * build the sql statement to delete the change log entries of already deleted test rows, i.e.
     * the entries whose old or new value starts with the reserved test name part e.g. 'System Test '
     * public only so that the sql creation can be checked by a unit test (see change_log_tests)
     *
     * @param sql_creator $sc the sql creator with the target db type set
     * @return sql_par the delete statement, its name and the parameter list
     */
    function change_log_deleted_qp(sql_creator $sc): sql_par
    {
        $lib = new library();
        $sc->set_class(change::class);
        $tbl = $sc->name_sql_esc($lib->class_to_table(change::class));
        $like = self::TEST_ROW_NAME_PART . '%';
        $qp = new sql_par(change::class, new sql_type_list([sql_type::DELETE]));
        $qp->name = $lib->class_to_name(change::class) . '_del_by_test_name';
        // register both like parameters via add_where so the prepared statement declares their types
        $sc->add_where(change::FLD_OLD_VALUE, $like, sql_par_type::TEXT);
        $sc->add_where(change::FLD_NEW_VALUE, $like, sql_par_type::TEXT);
        $sql = sql::DELETE . ' ' . $tbl
            . ' ' . sql::WHERE . ' ' . change::FLD_OLD_VALUE . ' ' . sql::LIKE . ' ' . $sc->par_name(1)
            . ' ' . sql::OR . ' ' . change::FLD_NEW_VALUE . ' ' . sql::LIKE . ' ' . $sc->par_name(2);
        $qp->sql = $sc->prepare_sql($sql, $qp->name, [sql_par_type::TEXT, sql_par_type::TEXT]);
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * remove the failed login entries of the system log that a login test with a wrong password has written for
     * the typed name (see user::login), so that the admin dashboard never lists a test user as the target of a
     * brute force attack, because the failed logins of a name sum up over all test runs
     *
     * @param string $usr_name the name that the test has typed e.g. users::SYSTEM_TEST_NAME
     * @return void
     */
    function cleanup_login_fail_log(string $usr_name): void
    {
        global $db_con;
        $msg = new user_message($this->usr_system); // not reported: a cleanup of the test, like cleanup_change_log_deleted
        $qp = $this->login_fail_log_del_qp($db_con->sql_creator(), $usr_name);
        $db_con->delete($qp, 'cleanup failed login log of ' . $usr_name, $msg);
    }

    /**
     * build the sql statement to delete the failed login entries of the system log for a typed name
     * public only so that the sql creation can be checked by a unit test (see sys_log_tests)
     *
     * @param sql_creator $sc the sql creator with the target db type set
     * @param string $usr_name the name that the failed login has typed, which the entry has as its description
     * @return sql_par the delete statement, its name and the parameter list
     */
    function login_fail_log_del_qp(sql_creator $sc, string $usr_name): sql_par
    {
        $lib = new library();
        $sc->set_class(sys_log::class);
        $tbl = $sc->name_sql_esc($sc->get_table());
        $qp = new sql_par(sys_log::class, new sql_type_list([sql_type::DELETE]));
        $qp->name = $lib->class_to_name(sys_log::class) . '_del_login_fails';
        // register both parameters via add_where so the prepared statement declares their types
        $sc->add_where(sys_log_db::FLD_TEXT, sys_log_functions::LOGIN_FAILED_TEXT, sql_par_type::TEXT);
        $sc->add_where(sys_log_db::FLD_DESCRIPTION, $usr_name, sql_par_type::TEXT);
        $sql = sql::DELETE . ' ' . $tbl
            . ' ' . sql::WHERE . ' ' . sys_log_db::FLD_TEXT . ' = ' . $sc->par_name(1)
            . ' ' . sql::AND . ' ' . sys_log_db::FLD_DESCRIPTION . ' = ' . $sc->par_name(2);
        $qp->sql = $sc->prepare_sql($sql, $qp->name, [sql_par_type::TEXT, sql_par_type::TEXT]);
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * remove the change log entries of rows that a test has added and deleted again, identified by their
     * database id, because e.g. an added order triple or a value of seed phrases has no reserved test name;
     * a row that can still be loaded keeps its change log, so that the log of a live row is never removed
     *
     * @param array $dbo_lst the deleted words, triples or values as loaded before their delete
     * @return void
     */
    function cleanup_change_log_of_deleted(array $dbo_lst): void
    {
        foreach ($dbo_lst as $dbo) {
            $class = $dbo::class;
            // a verb is a type object without user, so its constructor takes the id and not the user
            if ($dbo instanceof verb) {
                $chk = new verb();
            } else {
                $chk = new $class($this->usr_system);
            }
            $msg = new user_message($this->usr_system);
            $deleted = $chk->load_by_id($dbo->id(), $msg) == 0;
            // also a text value, whose change log is in the value change tables of its type
            if ($deleted and $dbo instanceof value_base) {
                $this->delete_value_change_log($dbo->id());
                $this->delete_value_link_change_log($dbo->id());
                $this->delete_value_time_series_change_log($dbo->grp());
            } elseif ($deleted) {
                $this->delete_change_log_of_obj($class, $dbo->id());
            }
        }
    }

    /**
     * remove the change log entries of a test value before the value is deleted, but only if at least
     * one phrase of the value is a test row (so a value on real phrases is never touched)
     *
     * @param group $grp the phrase group that identifies the value whose change log should be removed
     * @param phrase_list $phr_lst the phrases of the value, checked to contain at least one test row
     * @param array $names the phrase names of the value as the test names it, checked like the phrases
     * @return void
     */
    function cleanup_change_log_value(group $grp, phrase_list $phr_lst, array $names = []): void
    {
        // the names of the test value as the test names it, because a phrase of a list loaded by the names may not
        // carry its name, and then the history of the value would stay for the next run with the same group id
        $has_test_name = array_filter($names, fn(string $name) => $this->is_test_phrase_name($name)) != [];
        if ($has_test_name or $this->phrase_list_has_test_row($phr_lst)) {
            if ($grp->id() != 0 and $grp->id() != '') {
                $this->delete_value_change_log($grp->id());
                $this->delete_value_link_change_log($grp->id());
                $this->delete_value_time_series_change_log($grp);
            } else {
                // e.g. a group whose id a value cleanup has reset, so the history would stay for the next run
                log_err('the change log of the test value of ' . implode(', ', $phr_lst->names())
                    . ' is not removed, because its group has no id');
            }
        }
    }

    /**
     * remove the value link change log entries of a value from the change_links table
     * the link change loader filters on the numeric from_id, so it can only match a prime value's
     * integer group id; a norm / big value has no integer id that a value link could reference
     *
     * @param int|string $grp_id the group id of the value whose value link change log to remove
     * @return void
     */
    private function delete_value_link_change_log(int|string $grp_id): void
    {
        global $db_con;
        $msg = new user_message();
        if (is_int($grp_id)) {
            $link_lst = new change_log_link_list();
            $link_lst->load_by_obj(value::class, $grp_id, $this->usr_system, $msg, sql_db::ROW_MAX);
            $ids = $link_lst->ids();
            if (count($ids) > 0) {
                $msg = new user_message($this->usr_system);
                $qp = $db_con->sql_creator()->del_sql_list_without_log(change_link::class, change_link::FLD_ID, $ids);
                $db_con->delete($qp, 'cleanup value link change log', $msg);
            }
        }
    }

    /**
     * remove the change log entries of a value time series and of its time series data points
     * unlike a numeric value a time series extends sandbox_value and logs to the changes table keyed
     * by its own value_time_series_id (not the group id), which is also the row id of the value_ts_data
     * changes, so both are removed via that id (loaded from the group)
     *
     * @param group $grp the phrase group of the value whose time series change log to remove
     * @return void
     */
    private function delete_value_time_series_change_log(group $grp): void
    {
        global $db_con, $sys;
        $msg = new user_message();
        $vts = new value_time_series($this->usr_system);
        $vts->load_by_grp($grp, $msg);
        $vts_id = $vts->id();
        if (is_int($vts_id) and $vts_id != 0) {
            $cng_tbl = $sys->typ_lst->cng_tbl;
            $tbl_ids = [
                $cng_tbl->id(change_tables::VALUE_TIME_SERIES),
                $cng_tbl->id(change_tables::VALUE_TS_DATA)
            ];
            $msg = new user_message($this->usr_system);
            $qp = $this->value_time_series_change_log_del_qp($db_con->sql_creator(), $vts_id, $tbl_ids);
            $db_con->delete($qp, 'cleanup value time series change log', $msg);
        }
    }

    /**
     * build the sql statement to delete the change log entries of a time series, i.e. the changes of
     * the time series row (row_id = value_time_series_id) whose field belongs to the values_time_series
     * or value_ts_data table
     * public only so that the sql creation can be checked by a unit test (see change_log_tests)
     *
     * @param sql_creator $sc the sql creator with the target db type set
     * @param int $vts_id the value_time_series_id of the time series value
     * @param array $tbl_ids the change table ids of the time series tables
     * @return sql_par the delete statement, its name and the parameter list
     */
    function value_time_series_change_log_del_qp(sql_creator $sc, int $vts_id, array $tbl_ids): sql_par
    {
        $lib = new library();
        $sc->set_class(change::class);
        $changes_tbl = $sc->name_sql_esc($lib->class_to_table(change::class));
        $fields_tbl = $sc->name_sql_esc($lib->class_to_table(change_field::class));
        $qp = new sql_par(change::class, new sql_type_list([sql_type::DELETE]));
        $qp->name = 'changes_del_by_ts_id';
        // register the row id parameter via add_where so the prepared statement declares its type; the
        // field of a time series change belongs to one of the time series tables, so keep only the
        // changes of this row whose field is in that table set (the table ids are internal, not input)
        $sc->add_where(change_log::FLD_ROW_ID, $vts_id, sql_par_type::INT);
        $sql = sql::DELETE . ' ' . $changes_tbl
            . ' ' . sql::WHERE . ' ' . change_log::FLD_ROW_ID . ' = ' . $sc->par_name(1)
            . ' ' . sql::AND . ' ' . change::FLD_FIELD_ID . ' ' . sql::IN . ' ('
            . sql::SELECT . ' ' . change_field::FLD_ID . ' ' . sql::FROM . ' ' . $fields_tbl
            . ' ' . sql::WHERE . ' ' . change_field::FLD_TABLE . ' ' . sql::IN . ' (' . implode(',', $tbl_ids) . '))';
        $qp->sql = $sc->prepare_sql($sql, $qp->name, [sql_par_type::INT]);
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * remove the change log entries of a value from all value change tables of the group's size
     * a value logs its change to the numeric change_values_* table and, for a typed value, to the
     * matching time / text / geo sub-table, all keyed by the group id (see change_log::LOG_CLASSES)
     *
     * @param int|string $grp_id the group id of the value whose change log should be removed
     * @return void
     */
    private function delete_value_change_log(int|string $grp_id): void
    {
        global $db_con;
        // before the delete entry goes, because the runner reports a job of a value without it (job::value_removed)
        $this->delete_value_jobs($grp_id);
        // the entries that the history of the value shows, removed by their ids like the log of a named object,
        // because the delete by the group id below has left them (value_write_url_tests::assert_no_value_history)
        $this->delete_change_log_of_obj(value::class, $grp_id);
        // the owner changes are in the change tables of the groups (see change_log_list::change_class)
        $this->delete_change_log_of_obj(value::class, $grp_id, null, user_db::FLD_ID);
        $this->delete_change_log_of_obj(result::class, $grp_id, null, user_db::FLD_ID);
        $size = $this->value_change_log_size($grp_id);
        foreach (change_log::LOG_CLASSES as $chg_class) {
            if (is_subclass_of($chg_class, change_value::class)) {
                // resolve the table via the sql creator, which knows the typed sub-table names that
                // library::class_to_table does not, and keep only the tables of the group's size
                $sc = $db_con->sql_creator();
                $sc->set_class($chg_class);
                $tbl = $sc->get_table();
                if (str_ends_with($tbl, $size)) {
                    $msg = new user_message($this->usr_system);
                    $qp = $this->value_change_log_del_qp($sc, $chg_class, $tbl, $grp_id);
                    $db_con->delete($qp, 'cleanup value change log of ' . $chg_class, $msg);
                    // a failed delete leaves the history of a test value for the next run, so it fails the test
                    $this->assert_msg('the change log of the test value ' . $grp_id . ' in ' . $tbl
                        . ' is removed', $msg);
                }
            }
        }
    }

    /**
     * remove the recalc jobs of a test value, so that no open job of a cleaned up test value is left for the runner;
     * by the row id only, because the import of a test user requests no job with row ids
     * (value_list::is_import_recalc_needed)
     *
     * @param int|string $grp_id the group id of the test value whose jobs should be removed
     * @return void
     */
    private function delete_value_jobs(int|string $grp_id): void
    {
        global $db_con;
        $msg = new user_message($this->usr_system);
        $sc = $db_con->sql_creator();
        $qp = new job($this->usr_system)->load_sql($sc, 'row', job_list::class);
        // the row id is a text field, also for a prime group id
        $sc->add_where(job_db::FLD_ROW, (string)$grp_id, sql_par_type::TEXT);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        $db_rows = $db_con->get($qp, $msg, 'jobs of the test value ' . $grp_id) ?? [];
        foreach ($db_rows as $db_row) {
            $job = new job($this->usr_system);
            $job->row_mapper($db_row, $msg);
            // without the change log, because a job is a derived row
            $job->del($msg);
        }
        // a job left over would be reported by the next job runner, so it fails the test
        $this->assert_msg('the jobs of the test value ' . $grp_id . ' are removed', $msg);
    }

    /**
     * @param int|string $grp_id the group id of a test value
     * @param user_message $msg to collect a failed read, which the caller asserts, because a failed read counts 0
     * @return int the number of change log entries of the value e.g. to check that a cleanup has removed them all
     */
    function value_change_log_count(int|string $grp_id, user_message $msg): int
    {
        $log_lst = new change_log_list();
        // raise the default page limit so that every entry of the value is counted
        $log_lst->limit = sql_db::ROW_MAX;
        $log_lst->load_by_obj_fld(value::class, $msg, $grp_id, $this->usr_system);
        return count($log_lst->lst());
    }

    /**
     * the size suffix of the value change tables for a group id, i.e. the tail of the table name
     * @param int|string $grp_id the group id of the value
     * @return string the size suffix 'prime', 'norm' or 'big' (table_type returns MOST for 'norm')
     */
    private function value_change_log_size(int|string $grp_id): string
    {
        $typ = new group_id()->table_type($grp_id);
        if ($typ == sql_type::PRIME) {
            $result = sql_type::PRIME->value;
        } elseif ($typ == sql_type::BIG) {
            $result = sql_type::BIG->value;
        } else {
            $result = sql_type::NORM->value;
        }
        return $result;
    }

    /**
     * build the sql statement to delete the change log entries of one value change table for one group
     * public only so that the sql creation can be checked by a unit test (see change_log_tests)
     *
     * @param sql_creator $sc the sql creator with the class already set
     * @param string $chg_class the value change class e.g. change_values_time_norm::class
     * @param string $tbl the resolved change table name e.g. 'change_values_time_norm'
     * @param int|string $grp_id the group id (int for a prime group, else a string) to remove
     * @return sql_par the delete statement, its name and the parameter list
     */
    function value_change_log_del_qp(sql_creator $sc, string $chg_class, string $tbl, int|string $grp_id): sql_par
    {
        $lib = new library();
        $qp = new sql_par($chg_class, new sql_type_list([sql_type::DELETE]));
        $qp->name = $lib->class_to_name($chg_class) . '_del_by_grp';
        $par_type = is_int($grp_id) ? sql_par_type::INT : sql_par_type::TEXT;
        // register the parameter via add_where so the prepared statement declares its type (bigint for
        // a prime group id, text otherwise), like the rest of the sql creation in the code base
        $sc->add_where(change_value::FLD_GROUP_ID, $grp_id, $par_type);
        $sql = sql::DELETE . ' ' . $sc->name_sql_esc($tbl)
            . ' ' . sql::WHERE . ' ' . change_value::FLD_GROUP_ID . ' = ' . $sc->par_name(1);
        $qp->sql = $sc->prepare_sql($sql, $qp->name, [$par_type]);
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * remove the change log entries of a test ref before the ref is deleted, but only if the ref's
     * phrase is a test row (so a ref of a real phrase is never touched)
     *
     * @param ref $ref the ref object used to load the test ref by its external key
     * @param string $name the external key of the test ref whose change log should be removed
     * @return void
     */
    function cleanup_change_log_ref(ref $ref, string $name): void
    {
        $msg = new user_message();
        $ref->set_user($this->usr_system);
        $ref->load_by_name($name, $msg);
        if ($ref->id() != 0) {
            // a loaded ref only carries the phrase id, so load the phrase to get its name to check
            $msg = new user_message($this->usr_system);
            $ref->reload_objects($msg);
            if ($this->is_test_phrase_name($ref->phrase_name())) {
                $this->delete_change_log_of_obj(ref::class, $ref->id());
            }
        }
    }

    /**
     * remove the references that a test run has left on a phrase without references in the base
     * data, e.g. on Bern (city), whose wikipedia refresh must tell that it has no wikipedia reference;
     * the overlay rows of the test users are removed first, because only the owner deletes the row
     * itself (see sandbox::used_by_someone_else), and the change log of the removed test row last
     *
     * @param phrase $phr the phrase that has no references in the base data
     * @param user_message $msg to report a reference that cannot be removed
     * @return void
     */
    function cleanup_leftover_refs(phrase $phr, user_message $msg): void
    {
        $ref_lst = new ref_list($this->usr_system);
        $ref_lst->load_by_phr_id($phr->id(), $msg);
        foreach ($ref_lst->lst() as $ref) {
            $this->cleanup_test_ref($ref, $msg);
        }
    }

    /**
     * undo the reference rows that a test has confirmed on a phrase of the base data: the overlay
     * rows of the test users on its references are removed, e.g. a changed external key or the
     * exclusion of a deleted reference, and the reference that the test has added is deleted
     *
     * @param phrase $phr the phrase of the base data whose references the test has changed
     * @param string $added_key the external key of the reference that the test has added
     * @param user_message $msg to report a reference or an overlay row that cannot be removed
     * @return void
     */
    function cleanup_ref_rows_of(phrase $phr, string $added_key, user_message $msg): void
    {
        // loaded by the system user, so that a reference excluded by a test user is found too
        $ref_lst = new ref_list($this->usr_system);
        $ref_lst->load_by_phr_id($phr->id(), $msg);
        foreach ($ref_lst->lst() as $ref) {
            // a reference of the system user is base data, also if it has the key that the test adds
            $is_added = ($ref->get_external_key() == $added_key and $ref->owner_id() != $this->usr_system->id());
            if ($is_added) {
                $this->cleanup_test_ref($ref, $msg);
            } else {
                $this->cleanup_ref_overlays($ref->id(), $msg);
            }
        }
    }

    /**
     * delete a reference that a test has written by the logged delete of its owner and remove its
     * change log, after the overlay rows of the test users, because only the owner deletes the row
     * itself (see sandbox::used_by_someone_else)
     *
     * @param ref $ref the test reference that should be removed
     * @param user_message $msg to report a reference that cannot be removed
     * @return void
     */
    private function cleanup_test_ref(ref $ref, user_message $msg): void
    {
        $this->cleanup_ref_overlays($ref->id(), $msg);
        $owner = $this->ref_owner($ref);
        // the message names the requesting user, whose permission the delete checks
        $del_msg = new user_message($owner);
        $ref->set_user($owner);
        $ref->del($del_msg);
        $msg->merge($del_msg);
        // a delete by a user that does not own the reference only writes an exclusion, and the
        // change log may only be removed for a deleted test row
        if ($this->ref_is_removed($ref->id(), $msg)) {
            $this->delete_change_log_of_obj(ref::class, $ref->id());
        } else {
            $msg->add(msg_id::FAILED_TO_DELETE_UNUSED, [msg_id::VAR_CLASS_NAME => ref::class]);
        }
    }

    /**
     * @param int $id the database id of the reference that should have been deleted
     * @param user_message $msg to report a failed read, which never counts as removed
     * @return bool true if the standard row of the reference is no longer in the database
     */
    private function ref_is_removed(int $id, user_message $msg): bool
    {
        // load_standard is also ok without a row, so only the loaded id tells if the row is still there
        $std_msg = new user_message($this->usr_system);
        $ref = new ref($this->usr_system);
        $ref->load_standard($id, $std_msg);
        $msg->merge($std_msg);
        return ($std_msg->is_ok() and $ref->id() == 0);
    }

    /**
     * @param int $id the database id of the reference whose user overlay rows are removed
     * @param user_message $msg to report an overlay row that cannot be removed
     * @return void
     */
    private function cleanup_ref_overlays(int $id, user_message $msg): void
    {
        foreach ($this->ref_test_users() as $usr) {
            $usr_msg = new user_message($usr);
            $usr_ref = new ref($usr);
            $usr_ref->load_by_id($id, $usr_msg);
            if ($usr_ref->has_usr_cfg()) {
                $usr_ref->del_usr_cfg($usr_msg);
                // the overlay and its removal must not stay in the change log of the reference of the base data
                $this->cleanup_change_log_of_user(ref::class, $id, $usr);
            }
            $msg->merge($usr_msg);
        }
    }

    /**
     * @param ref $ref the reference whose owner deletes it
     * @return user the test user that owns the reference, the system user if no test user owns it
     */
    private function ref_owner(ref $ref): user
    {
        $result = $this->usr_system;
        foreach ($this->ref_test_users() as $usr) {
            if ($usr->id() == $ref->owner_id()) {
                $result = $usr;
            }
        }
        return $result;
    }

    /**
     * @return array the users of the test run that can own or overwrite a test reference
     */
    private function ref_test_users(): array
    {
        $result = [
            $this->usr1,
            $this->usr2,
            $this->usr_normal,
            $this->usr_admin,
            $this->usr_system,
        ];
        // only the unit test setup creates the test admin, e.g. not test/test_full_load.php
        if (isset($this->usr_test_admin)) {
            $result[] = $this->usr_test_admin;
        }
        return $result;
    }

    /**
     * remove the change log entries of a test group before the group is deleted, but only if at least
     * one phrase of the group is a test row (so a group of real phrases is never touched)
     *
     * @param group $grp the group object used to derive the group id from its phrases
     * @param array $group_spec the group test spec [group name, [phrase names]] (e.g. groups::TEST_GROUPS_CREATE)
     * @return void
     */
    function cleanup_change_log_group(group $grp, array $group_spec): void
    {
        $msg = new user_message();
        $phr_names = $group_spec[1] ?? [];
        $phr_lst = new phrase_list($this->usr_system);
        $phr_lst->load_by_names($phr_names, $msg);
        if ($this->phrase_list_has_test_row($phr_lst)) {
            $grp->set_user($this->usr_system);
            $grp->set_phrase_list($phr_lst);
            if ($grp->id() != 0 and $grp->id() != '') {
                $this->delete_change_log_of_obj(group::class, $grp->id());
            }
        }
    }

    /**
     * @param phrase_list $phr_lst the phrases loaded from the database
     * @return array the names of the phrases without the rows created by a write test e.g. a leftover of a stopped run,
     *               so that a read test compares only the seed data; the reserved names e.g. "mathematics" are seed words
     *               and stay in the list
     */
    function phrase_names_without_test_rows(phrase_list $phr_lst): array
    {
        $result = [];
        foreach ($phr_lst->names() as $name) {
            if (!str_contains($name, self::TEST_ROW_NAME_PART)) {
                $result[] = $name;
            }
        }
        return $result;
    }

    /**
     * @param phrase_list $phr_lst the phrases to check
     * @return bool true if at least one phrase of the list is a reserved test row
     */
    private function phrase_list_has_test_row(phrase_list $phr_lst): bool
    {
        $result = false;
        foreach ($phr_lst->lst() as $phr) {
            if ($this->is_test_phrase_name($phr->name())) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @param string|null $name the phrase name to check against the reserved test names
     * @return bool true if the name is a reserved test word or triple, or contains the test name part
     */
    private function is_test_phrase_name(?string $name): bool
    {
        $result = false;
        if ($name != null) {
            if (in_array($name, words::RESERVED_NAMES)
                or in_array($name, triples::RESERVED_NAMES)
                or str_contains($name, self::TEST_ROW_NAME_PART)) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * remove the row of a test group by its reserved name with the logged delete like any other
     * test row (docs/llm/testing.md), e.g. a fixed group of groups::TEST_GROUPS_CREATE that
     * create_test_groups adds again for the next read or write tests; the name load covers the
     * prime, main and big group tables and only finds a row named by a user, so a group that
     * exists only by its phrases is never touched
     *
     * @param group $grp the group object used for the load and the delete
     * @param string $name the reserved test name of the group row that should be removed
     * @return void
     */
    function write_group_cleanup(group $grp, string $name): void
    {
        $msg = new user_message($this->usr1);
        $grp->set_user($this->usr1);
        $grp->load_by_name($name, $msg);
        if ($grp->is_saved()) {
            $grp->del($msg);
            // the reload reports if the logged delete of the group has not removed the row
            $grp->reset();
            $grp->load_by_name($name, $msg);
            $this->assert_false('the test group "' . $name . '" is removed', $grp->is_saved());
        }
    }

    /**
     * remove all remaining test rows of a named user sandbox object
     *
     * @param sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx the named user sandbox object e.g. a word
     * @param string $name the name of the user sandbox object that should be removed
     * @param bool $check if true an error message is created if the object needs to be removed
     *                    e.g. to detect incomplete clean-up of previous tests
     * @return void
     */
    function write_named_cleanup(sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx, string $name, bool $check = false): void
    {
        if ($sbx instanceof type_object and !$sbx instanceof verb) {
            // type rows are not user specific, so one cleanup per name is enough
            $this->write_type_cleanup_one($sbx, $name, $check);
            $this->write_type_cleanup_one($sbx, $name . self::EXT_RENAME, $check);
        } else {
            // the test rows before the deletes below, whose change log is removed once they are deleted
            $removed = $this->named_test_rows($sbx, [$name, $name . self::EXT_RENAME]);
            $this->write_named_cleanup_one($sbx, $this->usr1, $name, $check);
            $this->write_named_cleanup_one($sbx, $this->usr2, $name, $check);
            // the protection tests write with the normal user, so rows owned by the normal user
            // (e.g. after an ownership transfer of a partly failed previous cleanup) can only be
            // removed by the normal user, because for all other users del() writes an exclusion
            // overlay instead of removing the database row
            $this->write_named_cleanup_one($sbx, $this->usr_normal, $name, $check);
            $this->write_named_cleanup_one($sbx, $this->usr1, $name . self::EXT_RENAME, $check);
            $this->write_named_cleanup_one($sbx, $this->usr2, $name . self::EXT_RENAME, $check);
            $this->write_named_cleanup_one($sbx, $this->usr_normal, $name . self::EXT_RENAME, $check);
            // remove rows that resist the single user cleanups above
            $this->write_named_cleanup_force($sbx, $name);
            $this->write_named_cleanup_force($sbx, $name . self::EXT_RENAME);
            // the deletes above write change log entries themselves e.g. "set owner to ..." of the hand over to
            // another user, which have no test name in their value (see cleanup_change_log_deleted), and the
            // cleanup resets the sequence, so the next run adds the row with the same id and shows them
            $this->cleanup_change_log_of_deleted($removed);
        }
    }

    /**
     * @param sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx the named test object e.g. a word
     * @param array $names the reserved test names of the rows
     * @return array the test rows with these names as the system user loads them, which only a sandbox object has
     */
    private function named_test_rows(
        sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx,
        array                                                              $names
    ): array
    {
        $result = [];
        if ($sbx instanceof sandbox) {
            foreach ($names as $name) {
                $row = clone $sbx;
                $row->reset();
                $row->set_user($this->usr_system);
                if ($row->load_by_name($name, new user_message($this->usr_system)) != 0) {
                    $result[] = $row;
                }
            }
        }
        return $result;
    }

    /**
     * remove a test row that resists the single user cleanup, e.g. an object owned by one test
     * user with exclusion overlay rows of two other test users: del() of a single user removes
     * at most the overlay of one other user (the new owner after the ownership transfer) and
     * otherwise just writes another exclusion overlay, so such a row would survive every
     * single user cleanup and block the test rerun with a duplicate name
     *
     * @param sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx the named user sandbox object e.g. a word
     * @param string $name the name of the user sandbox object that should be removed
     * @return void
     */
    private function write_named_cleanup_force(
        sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx,
        string                                                             $name
    ): void
    {
        // only sandbox objects have user overlay rows that can block the delete
        if ($sbx instanceof sandbox) {
            $msg = new user_message($this->usr_system);
            $sbx_sys = clone $sbx;
            $sbx_sys->reset();
            $sbx_sys->set_user($this->usr_system);
            $sbx_sys->load_by_name($name, $msg);
            if ($sbx_sys->id() != 0) {
                $this->del_by_owner($sbx_sys, $msg);
            }
        }
    }

    /**
     * delete a loaded test row of a user sandbox object independent of the user who owns it, e.g. a
     * triple that a workflow has written for another test user than the user of the cleanup
     *
     * @param sandbox $sbx the loaded user sandbox object e.g. a triple
     * @param user_message $msg to report an overlay row that cannot be removed
     * @return void
     */
    function del_by_owner(sandbox $sbx, user_message $msg): void
    {
        // remove the overlay rows of all test users and of the system user, so that the delete below is not
        // diverted to yet another exclusion overlay by the used by someone else check
        $owner = $sbx->owner($msg);
        if ($owner == null) {
            $owner = $this->usr_system;
        }
        foreach ([$this->usr1, $this->usr2, $this->usr_normal, $this->usr_system] as $usr) {
            $sbx->set_user($usr);
            $sbx->del_usr_cfg($msg);
        }
        // deleted by the owner, because the delete of any other user is only an exclusion for this user
        $sbx->set_user($owner);
        $sbx->del(new user_message($owner));
    }

    /**
     * remove all remaining test rows of a named user sandbox object
     *
     * @param value_base|sandbox_multi $sbx the value or phrase group object
     * @param group $grp the phrase group that specifies the value
     * @param bool $check if true an error message is created if the object needs to be removed
     *                    e.g. to detect incomplete clean-up of previous tests
     * @return void
     */
    function write_value_cleanup(value_base|sandbox_multi $sbx, group $grp, bool $check = false): void
    {
        // each step gets its own copy of the group, because the loaded value takes the group (load_by_grp) and its
        // reset and its delete set the group id with the value id to 0 (sandbox_multi::$id), which would make the
        // next step and the cleanup of the change log of the value miss it
        $this->write_value_cleanup_one($sbx, $this->usr1, clone $grp, $check);
        $this->write_value_cleanup_one($sbx, $this->usr2, clone $grp, $check);
        // remove a value that resists the single user cleanups above
        $this->write_value_cleanup_force($sbx, clone $grp);
    }

    /**
     * remove a test value that resists the single user cleanup, e.g. a value owned by one test
     * user and changed by another: del() of the owner then only hands the value over or writes an
     * exclusion overlay, so the value would survive and the later cleanup of its test word is
     * refused, because a value of a deleted word can never be excluded for one user
     * (see word::del_links)
     *
     * @param value_base|sandbox_multi $sbx the value object
     * @param group $grp the phrase group that specifies the value
     * @return void
     */
    private function write_value_cleanup_force(value_base|sandbox_multi $sbx, group $grp): void
    {
        $msg = new user_message($this->usr_system);
        $sbx_sys = clone $sbx;
        $sbx_sys->reset();
        $sbx_sys->set_user($this->usr_system);
        $sbx_sys->load_by_grp($grp, $msg);
        if ($sbx_sys->id() != 0) {
            // remove the overlay rows of all test users, so that no other user uses the value
            $test_users = [$this->usr1, $this->usr2, $this->usr_normal];
            foreach ($test_users as $usr) {
                $sbx_sys->set_user($usr);
                $sbx_sys->del_usr_cfg($msg);
            }
            // only the owner can delete an unused value completely (see used_by_someone_else)
            $owner = $this->usr_system;
            foreach ($test_users as $usr) {
                if ($usr->id() == $sbx_sys->owner_id()) {
                    $owner = $usr;
                }
            }
            $sbx_sys->set_user($owner);
            $sbx_sys->del($msg);
            // report a value that survives the forced cleanup with the state that has blocked the
            // delete, because the later cleanup of its test word would otherwise only report the
            // refused delete of the value without the reason (see word::del_links)
            $chk = clone $sbx;
            $chk->reset();
            $chk->set_user($this->usr_system);
            $chk_msg = new user_message($this->usr_system);
            $chk->load_by_grp($grp, $chk_msg);
            if ($chk->id() != 0) {
                log_warning('forced cleanup of test value ' . $chk->dsp_id()
                    . ' failed: owner id ' . $chk->owner_id()
                    . ', changed by user id ' . $chk->changer($chk_msg)
                    . ', deleted as user id ' . $owner->id()
                    . ', messages: ' . $msg->all_message_text() . $chk_msg->all_message_text());
            }
        }
    }

    /**
     * remove remaining test rows for one name and one user
     *
     * @param sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx the named user sandbox object e.g. a word
     * @param user $usr the user configuration of this user should be removed
     * @param string $name the name of the user sandbox object that should be removed
     * @param bool $check if true an error message is created if the object needs to be removed
     *                    e.g. to detect incomplete clean-up of previous tests
     * @return void
     */
    function write_named_cleanup_one(
        sandbox_named|sandbox_link_named|verb|phrase|ref|group|type_object $sbx,
        user                                                               $usr,
        string                                                             $name,
        bool                                                               $check = false
    ): void
    {
        $msg = new user_message($usr);
        $sbx->set_user($usr);
        $sbx->load_by_name($name, $msg);
        if ($sbx->id() != 0) {
            if ($check) {
                log_warning('Unexpected cleanup of ' . $sbx->dsp_id());
            }
            // a delete by a user that cannot change the standard row only writes an exclusion
            // to the overlay row, so remove the overlay row too for a complete cleanup
            // (only sandbox objects have user overlay rows, e.g. a verb has none)
            if ($sbx instanceof sandbox and $sbx->has_usr_cfg()) {
                $sbx->del_usr_cfg($msg);
            }
            $sbx->del($msg);
        } else {
            // an excluded overlay row of a previous run hides the object from the load above,
            // so it would survive every cleanup: find the object via the system user view
            // and remove the leftover overlay row of the given user directly
            $sbx_std = clone $sbx;
            if ($sbx_std instanceof sandbox) {
                $sbx_std->reset();
                $sbx_std->set_user($this->usr_system);
                $sbx_std->load_by_name($name, $msg);
                if ($sbx_std->id() != 0) {
                    $sbx_std->set_user($usr);
                    $sbx_std->del_usr_cfg($msg);
                }
            }
        }
    }

    /**
     * remove a remaining test row of a type object e.g. a sys log function
     * because type rows are not user specific no user is set
     *
     * @param type_object $typ the type object e.g. a sys_log_function
     * @param string $name the name of the type row that should be removed
     * @param bool $check if true an error message is created if the object needs to be removed
     *                    e.g. to detect incomplete clean-up of previous tests
     * @return void
     */
    private
    function write_type_cleanup_one(
        type_object $typ,
        string      $name,
        bool        $check = false
    ): void
    {
        global $db_con;

        $msg = new user_message($this->usr_admin);
        $typ->load_by_name($name, $msg);
        if ($typ->id() != 0) {
            if ($check) {
                log_warning('Unexpected cleanup of ' . $typ->dsp_id());
            }
            $sc = $db_con->sql_creator();
            $qp = $typ->sql_delete($sc, $msg, new sql_type_list());
            if ($qp == null) {
                log_warning('cleanup of type row ' . $typ->dsp_id() . ' is not allowed');
            } elseif ($msg->is_ok()) {
                $db_con->delete($qp, 'cleanup ' . $typ->dsp_id(), $msg);
                // like verb::del, so that a later test does not find the removed test verb in the
                // verb cache of the test run and links a triple to an id that no longer exists
                if ($msg->is_ok() and $typ instanceof verb) {
                    global $sys;
                    $sys->typ_lst->vrb->unset_by_id($typ->id());
                }
            }
        }
    }

    /**
     * remove remaining test rows for one name and one user
     *
     * @param value_base|sandbox_multi $sbx the value or phrase group object
     * @param user $usr the phrase group that specifies the value
     * @param group $grp the name of the user sandbox object that should be removed
     * @param bool $check if true an error message is created if the object needs to be removed
     *                    e.g. to detect incomplete clean-up of previous tests
     * @return void
     */
    private
    function write_value_cleanup_one(
        value_base|sandbox_multi $sbx,
        user                     $usr,
        group                    $grp,
        bool                     $check = false
    ): void
    {
        $msg = new user_message($usr);
        $sbx->set_user($usr);
        $sbx->load_by_grp($grp, $msg);
        if ($sbx->id() != 0) {
            if ($check) {
                log_warning('Unexpected cleanup of ' . $sbx->dsp_id());
            }
            $sbx->del($msg);
        }
    }

    /**
     * remove remaining test users
     * by the way: the llm did not find the previous bug in the function
     *
     * @param string $name the name of the test user that should be removed
     * @param user $usr_sys the system user used to remove the users
     * @param bool $check if true, an error message is created if the object needs to be removed
     *                    e.g. to detect incomplete clean-up of previous tests
     * @return void
     */
    public
    function write_named_cleanup_user(
        string $name,
        user   $usr_sys,
        bool   $check = false
    ): void
    {
        $msg = new user_message($usr_sys);
        $usr = new user();
        $usr->load_by_name($name, $msg);
        if ($check) {
            if ($usr->id() != 0) {
                log_warning('Unexpected cleanup of ' . $usr->dsp_id());
            }
        }
        // a user with a code id is a fixed row of the setup e.g. localhost, which has the name of an ip
        if (($usr->get_code_id() ?? '') == '') {
            $usr->del($msg);
        }
    }

    /**
     * delete a test user and its change log entries, so that no change log entry points to the deleted
     * user; the delete itself is logged with the user name, so the name must start with TEST_ROW_NAME_PART
     *
     * @param string $name the reserved test name of the user e.g. users::TEST_SIGNUP_NAME
     * @return void
     */
    function cleanup_test_user(string $name): void
    {
        $usr = new user();
        $usr->load_by_name($name, new user_message($this->usr_system));
        if ($usr->id() != 0) {
            $this->delete_change_log_of_obj(user::class, $usr->id());
        }
        $this->write_named_cleanup_user($name, $this->usr_system);
        $this->cleanup_change_log_deleted();
    }

    /**
     * remove all remaining link test rows without test
     *
     * @param sandbox_link $lnk the link object that should be deleted
     * @param int $id the id of the link object
     * @param bool $check if true an error message is created if the object needs to be removed
     * *                    e.g. to detect incomplete cleanup of previous tests
     * @return void
     */
    function write_link_cleanup(sandbox_link $lnk, int $id, bool $check = false): void
    {
        $msg = new user_message($this->usr1);
        $lnk->set_user($this->usr1);
        $lnk->load_by_id($id, $msg);
        if ($check) {
            if ($lnk->id() != 0) {
                log_err('Unexpected cleanup of ' . $lnk->dsp_id());
            }
        }
        $lnk->del($msg);
        $lnk->set_user($this->usr2);
        $lnk->load_by_id($id, $msg);
        if ($check) {
            if ($lnk->id() != 0) {
                log_err('Unexpected cleanup of ' . $lnk->dsp_id());
            }
        }
        $lnk->del($msg);
        if (!$msg->is_ok()) {
            log_warning('link cleanup failed due to ' . $msg->all_message_text());
        }
    }


    /*
     * write test internal support
     */

    /**
     * add a non sandbox object to the database by the given user
     *
     * @param user|ip_range $obj the object were the write db action should be tested
     * @param user $usr the user who has requested the change
     * @return int the id of the added object
     */
    private
    function write_add(user|ip_range $obj, user $usr): int
    {
        $lib = new library();
        $msg = new user_message($usr);
        $class = $lib->class_to_name($obj::class);
        $name = $obj->unique_value();
        $test_name = 'add ' . $class . ' ' . $name . ' by user ' . $usr->dsp_id();
        // TODO Prio 3 maybe add if ($obj::class = user::class) {
        if ($this->assert_true($test_name, $obj->save($msg), $this::TIMEOUT_LIMIT_DB)) {
            return $obj->id();
        } else {
            return 0;
        }
    }

    /**
     * add a named object to the database for the given user
     *
     * @param sandbox_named|sandbox_link_named $sbx
     * @param string $name
     * @param user $usr
     * @return int the id of the added object
     */
    private
    function write_named_add(sandbox_named|sandbox_link_named $sbx, string $name, user $usr): int
    {
        $lib = new library();
        $msg = new user_message($this->usr1);
        $class = $lib->class_to_name($sbx::class);
        $test_name = 'add ' . $class . ' ' . $name . ' for user ' . $usr->dsp_id();
        $sbx->set_user($usr);
        $sbx->set_name($name);
        if ($this->assert_true($test_name, $sbx->save($msg), $this::TIMEOUT_LIMIT_DB)) {
            return $sbx->id();
        } else {
            return 0;
        }
    }

    private
    function write_named_link_add(triple $sbx, triple $ori, string $name, user $usr): int
    {
        $lib = new library();
        $msg = new user_message($usr);
        $class = $lib->class_to_name($sbx::class);
        $test_name = 'add ' . $class . ' ' . $ori->dsp_id() . ' for user ' . $usr->dsp_id();

        $fob = clone $ori->fob();
        $fob->load_by_name($fob->name(), $msg);
        $tob = clone $ori->tob();
        $tob->load_by_name($tob->name(), $msg);
        $sbx->set_user($usr);
        $sbx->set_fob($fob);
        $sbx->set_tob($tob);
        $sbx->set_name($name);
        $sbx->set_predicate_id($ori->predicate_id());
        if ($this->assert_true($test_name, $sbx->save($msg), $this::TIMEOUT_LIMIT_DB)) {
            return $sbx->id();
        } else {
            return 0;
        }
    }

    private
    function write_link_add(sandbox_link|ref $sbx, sandbox_link|ref $ori, user $usr): int
    {
        $lib = new library();
        $msg = new user_message($usr);
        $class = $lib->class_to_name($sbx::class);
        $test_name = 'add ' . $class . ' ' . $ori->dsp_id() . ' for user ' . $usr->dsp_id();

        $sbx->set_user($usr);
        $fob = clone $ori->fob();
        $fob->load_by_name($fob->name(), $msg);
        $sbx->set_fob($fob);
        if ($ori::class == ref::class) {
            $sbx->set_to_id($ori->to_id());
        } else {
            $tob = clone $ori->tob();
            $tob->load_by_name($tob->name(), $msg);
            $sbx->set_tob($tob);
        }
        $sbx->set_predicate_id($ori->predicate_id());
        if ($this->assert_true($test_name, $sbx->save($msg), $this::TIMEOUT_LIMIT_DB)) {
            return $sbx->id();
        } else {
            return 0;
        }
    }

    /**
     * check if changing a normal object has been logged correctly
     *
     * @param user|db_id_object_non_sandbox $sbx
     * @param string $fld
     * @param string $name
     * @param string $action
     * @param string|null $old_name
     * @return bool
     */
    private
    function write_log(
        user|db_id_object_non_sandbox $sbx,
        user                          $usr_req,
        string                        $fld,
        string                        $name,
        string                        $action,
        user_message                  $msg,
        ?string                       $old_name = ''
    ): bool
    {
        $lib = new library();
        $result = $this->log_last_by_field($sbx, $msg, $fld, $sbx->id(), true);
        $target = $usr_req->name() . ' ' . $action . ' ';
        if ($action == msg_id::LOG_UPDATE->value) {
            $target .= 'to "' . $name . '" from "' . $old_name . '"';
        } else {
            $target .= '"' . $name . '"';
        }
        $class = $lib->class_to_name($sbx::class);
        $test_name = 'check ' . $class . ' log of ' . $action . ' ' . $name;
        // the object write and its change log read above hit the database, so a db timeout is used
        return $this->assert($test_name, $result, $target, self::TIMEOUT_LIMIT_DB);
    }

    /**
     * check if changing a named user sandbox object has been logged correctly
     *
     * @param sandbox_named|sandbox_link_named $sbx
     * @param string $fld
     * @param string $name
     * @param string $action
     * @param user_message $msg to collect the mapping errors
     * @param string|null $old_name
     * @return bool
     */
    private
    function write_named_log(
        sandbox_named|sandbox_link_named $sbx,
        string                           $fld,
        string                           $name,
        string                           $action,
        user_message                     $msg,
        ?string                          $old_name = ''
    ): bool
    {
        $lib = new library();
        $log_ui = $this->log_last_ui_by_field($sbx, $fld, $sbx->id(), $msg);
        $result = $log_ui->dsp(true);
        $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . $sbx->get_user()->name() . ' ';
        // a change written to the user sandbox row is logged to the user overlay table and shown
        // with a translatable 'user' after the action (see change_log_named::action_txt);
        // e.g. an add of a filled object also creates the user row with the user-only fields
        $target .= $action . ' ';
        if ($log_ui->is_user_sandbox_change()) {
            $target .= msg_id::LOG_USER->value . ' ';
        }
        if ($action == msg_id::LOG_UPDATE->value) {
            $target .= 'to "' . $name . '" from "' . $old_name . '"';
        } else {
            $target .= '"' . $name . '"';
        }
        $class = $lib->class_to_name($sbx::class);
        $test_name = 'check ' . $class . ' log of ' . $action . ' ' . $name;
        // the object write and its change log read above hit the database, so a db timeout is used
        return $this->assert($test_name, $result, $target, self::TIMEOUT_LIMIT_DB);
    }

    private
    function write_named_link_log(
        triple       $lnk,
        string       $action,
        user_message $msg
    ): bool
    {
        $log = new change_link($lnk->get_user());
        $lib = new library();
        $tbl_name = $lib->class_to_table($lnk::class);
        $log->set_table($tbl_name, $msg);
        $log->row_id = $lnk->id();
        $result = $log->dsp_last($msg, true);
        $target = $lnk->get_user()->name() . ' ' . $action . ' ';
        $target .= $lnk->from_name() . ' to ';
        $target .= $lnk->to_name();
        $class = $lib->class_to_name($lnk::class);
        $test_name = 'check ' . $class . ' log of ' . $action . ' ' . $lnk->dsp_id();
        // the link write and its change log read above hit the database, so a db timeout is used
        return $this->assert($test_name, $result, $target, self::TIMEOUT_LIMIT_DB);
    }

    private
    function write_link_log(
        sandbox_link $lnk,
        string       $action,
        user_message $msg
    ): bool
    {
        $log = new change_link($lnk->get_user());
        $lib = new library();
        $tbl_name = $lib->class_to_table($lnk::class);
        $log->set_table($tbl_name, $msg);
        $log->row_id = $lnk->id();
        $result = $log->dsp_last($msg, true);
        $target = $lnk->get_user()->name() . ' ' . $action . ' ';
        $target .= $lnk->from_name() . ' to ';
        $target .= $lnk->to_name();
        $class = $lib->class_to_name($lnk::class);
        $test_name = 'check ' . $class . ' log of ' . $action . ' ' . $lnk->dsp_id();
        // the link write and its change log read above hit the database, so a db timeout is used
        return $this->assert($test_name, $result, $target, self::TIMEOUT_LIMIT_DB);
    }

    /**
     * rename a named user sandbox object and check if the name has really been changed
     *
     * @param sandbox_named|sandbox_link_named $sbx
     * @param int $id
     * @param user $usr
     * @return string
     */
    private
    function write_named_rename(sandbox_named|sandbox_link_named $sbx, int $id, user $usr): string
    {
        $msg = new user_message($usr);
        $sbx->set_user($usr);
        $sbx->load_by_id($id, $msg);
        $name = $sbx->name();
        $new_name = $name . self::EXT_RENAME;
        $lib = new library();
        $class = $lib->class_to_name($sbx::class);
        $test_name = 'rename ' . $class . ' ' . $name . ' to ' . $new_name . ' for user ' . $usr->dsp_id();
        $sbx->set_name($new_name);
        if ($this->assert_true($test_name, $sbx->save($msg), $this::TIMEOUT_LIMIT_DB)) {
            $sbx->reset(true);
            $sbx->load_by_name($new_name, $msg);
            if ($sbx->id() == $id) {
                if ($this->assert_load($sbx, $new_name, $id)) {
                    return $sbx->name();
                } else {
                    return '';
                }
            } else {
                return '';
            }
        } else {
            return '';
        }
    }

    private function write_named_add_description(sandbox_named|sandbox_link_named $sbx, user $usr, string $description): bool
    {
        $msg = new user_message($usr);
        $id = $sbx->id();
        $sbx->set_user($usr);
        $sbx->load_by_id($id, $msg);
        $lib = new library();
        $class = $lib->class_to_name($sbx::class);
        $test_name = 'add ' . $class . ' description ' . $description;
        $sbx->description = $description;
        if ($this->assert_true($test_name, $sbx->save($msg), $this::TIMEOUT_LIMIT_DB)) {
            return $this->write_named_log($sbx, fields::FLD_DESCRIPTION, $description, msg_id::LOG_ADD->text(), $msg);
        } else {
            return false;
        }
    }

    private function write_named_update_description(sandbox_named|sandbox_link_named $sbx, user $usr, string $new_description): bool
    {
        $msg = new user_message($usr);
        $id = $sbx->id();
        $sbx->set_user($usr);
        $sbx->load_by_id($id, $msg);
        $old_description = $sbx->description;
        $lib = new library();
        $class = $lib->class_to_name($sbx::class);
        $test_name = 'update ' . $class . ' description to ' . $new_description;
        $sbx->description = $new_description;
        if ($this->assert_true($test_name, $sbx->save($msg), $this::TIMEOUT_LIMIT_DB)) {
            return $this->write_named_log($sbx,
                fields::FLD_DESCRIPTION, $new_description, msg_id::LOG_UPDATE->value, $msg, $old_description);
        } else {
            return false;
        }
    }

    private function write_named_check_description(sandbox_named|sandbox_link_named $sbx, user $usr, ?string $description): bool
    {
        $msg = new user_message();
        $id = $sbx->id();
        $sbx->set_user($usr);
        $sbx->load_by_id($id, $msg);
        $lib = new library();
        $class = $lib->class_to_name($sbx::class);
        $test_name = $class . ' description for user ' . $usr->dsp_id() . ' is ' . $description;
        if ($this->assert($test_name, $sbx->get_description(), $description, $this::TIMEOUT_LIMIT_DB)) {
            return true;
        } else {
            return false;
        }
    }

    private
    function write_named_check_excluded(sandbox_named|sandbox_link_named $sbx, user $usr): bool
    {
        $msg = new user_message();
        $id = $sbx->id();
        $sbx->set_user($usr);
        $sbx->load_by_id($id, $msg);
        $lib = new library();
        $class = $lib->class_to_name($sbx::class);
        $test_name = $class . ' is excluded for user ' . $usr->dsp_id();
        if ($this->assert_true($test_name, $sbx->is_excluded(), $this::TIMEOUT_LIMIT_DB)) {
            return true;
        } else {
            return false;
        }
    }

    private
    function write_link_update_order_nbr(formula_link|component_link $lnk, user $usr, int $new_order_nbr): bool
    {
        $msg = new user_message($usr);
        $id = $lnk->id();
        $lnk->set_user($usr);
        $lnk->load_by_id($id, $msg);
        $old_order_nbr = $lnk->order_nbr;
        $lib = new library();
        $class = $lib->class_to_name($lnk::class);
        $test_name = 'update ' . $class . ' order number to ' . $new_order_nbr;
        $lnk->order_nbr = $new_order_nbr;
        if ($this->assert_true($test_name, $lnk->save($msg), $this::TIMEOUT_LIMIT_DB)) {
            return $this->write_link_log_field($lnk,
                formula_link::FLD_ORDER, $new_order_nbr, msg_id::LOG_UPDATE->value, $msg, $old_order_nbr);
        } else {
            return false;
        }
    }

    private
    function write_link_check_order_nbr(formula_link|component_link $lnk, user $usr, ?string $order_nbr): bool
    {
        $msg = new user_message();
        $id = $lnk->id();
        $lnk->set_user($usr);
        $lnk->load_by_id($id, $msg);
        $lib = new library();
        $class = $lib->class_to_name($lnk::class);
        $test_name = $class . ' order number for user ' . $usr->dsp_id() . ' is ' . $order_nbr;
        if ($this->assert($test_name, $lnk->order_nbr, $order_nbr, $this::TIMEOUT_LIMIT_DB)) {
            return true;
        } else {
            return false;
        }
    }

    private
    function write_link_update_description(term_view|view_relation|ref|triple $lnk, user $usr, string $new_description): bool
    {
        $msg = new user_message($usr);
        $id = $lnk->id();
        $lnk->set_user($usr);
        $lnk->load_by_id($id, $msg);
        $old_description = $lnk->description;
        $lib = new library();
        $class = $lib->class_to_name($lnk::class);
        $test_name = 'update ' . $class . ' description to ' . $new_description;
        $lnk->description = $new_description;
        if ($this->assert_true($test_name, $lnk->save($msg), $this::TIMEOUT_LIMIT_DB)) {
            return $this->write_link_log_field($lnk,
                fields::FLD_DESCRIPTION, $new_description, msg_id::LOG_UPDATE->value, $msg, $old_description);
        } else {
            return false;
        }
    }

    private
    function write_link_check_description(term_view|view_relation|ref|triple $lnk, user $usr, ?string $description): bool
    {
        $msg = new user_message();
        $id = $lnk->id();
        $lnk->set_user($usr);
        $lnk->load_by_id($id, $msg);
        $lib = new library();
        $class = $lib->class_to_name($lnk::class);
        $test_name = $class . ' description for user ' . $usr->dsp_id() . ' is ' . $description;
        if ($this->assert($test_name, $lnk->description, $description, $this::TIMEOUT_LIMIT_DB)) {
            return true;
        } else {
            return false;
        }
    }

    private
    function write_link_log_field(
        sandbox_link $sbx,
        string       $fld,
        string       $name,
        string       $action,
        user_message $msg,
        ?string      $old_name = ''
    ): bool
    {
        $lib = new library();
        $log_ui = $this->log_last_ui_by_field($sbx, $fld, $sbx->id(), $msg);
        $result = $log_ui->dsp(true);
        $target = new DateTime(change_log_named::TEST_TIME)->format('d-m-Y H:i') . ' ' . $sbx->get_user()->name() . ' ';
        // a change written to the user sandbox row is logged to the user overlay table and shown
        // with a translatable 'user' after the action (see change_log_named::action_txt)
        $target .= $action . ' ';
        if ($log_ui->is_user_sandbox_change()) {
            $target .= msg_id::LOG_USER->value . ' ';
        }
        if ($action == msg_id::LOG_UPDATE->value) {
            $target .= 'to "' . $name . '" from "' . $old_name . '"';
        } else {
            $target .= '"' . $name . '"';
        }
        $class = $lib->class_to_name($sbx::class);
        $test_name = 'check ' . $class . ' log of ' . $action . ' ' . $name;
        // the object write and its change log read above hit the database, so a db timeout is used
        return $this->assert($test_name, $result, $target, self::TIMEOUT_LIMIT_DB);
    }

    private
    function write_named_del(sandbox_named|sandbox_link_named $sbx, user $usr): bool
    {
        $msg = new user_message($usr);
        $id = $sbx->id();
        $name = $sbx->name();
        $sbx->set_user($usr);
        $sbx->load_by_id($id, $msg);
        $lib = new library();
        $class = $lib->class_to_name($sbx::class);
        $test_name = 'del ' . $class . ' ' . $name . ' for user ' . $usr->dsp_id();
        if ($this->assert_true($test_name, $sbx->del($msg), $this::TIMEOUT_LIMIT_DB)) {
            return $this->write_named_log($sbx, $sbx->name_field(), $name, msg_id::LOG_DEL->value, $msg);
        } else {
            return false;
        }
    }

    private
    function write_named_changed_by_noone(
        sandbox_named|sandbox_link_named $sbx
    ): bool
    {
        // check if noone has changed it
        $msg = new user_message();
        $usr_lst = $sbx->changed_by($msg);

        if ($usr_lst->is_empty()) {
            return true;
        } else {
            return false;
        }
    }

    private
    function write_named_check_changed_by(
        sandbox_named|sandbox_link_named $sbx,
        user                             $usr
    ): bool
    {
        $test_name = 'user ' . $usr->dsp_id() . ' as reported as changer';
        $msg = new user_message();
        $usr_lst = $sbx->changed_by($msg);
        return $this->assert_contains($test_name, $usr_lst->names(), $usr->name());
    }

    private
    function write_named_ownership(
        sandbox_named|sandbox_link_named $sbx,
        user                             $admin,
        user                             $usr,
        user_message                     $msg
    ): bool
    {
        // check if an admin can force to take over ownership
        $result = $sbx->take_ownership($admin, $msg);

        // check if taking ownership is rejected for normal user
        if ($result) {
            $result = !$sbx->take_ownership($usr, $msg);
        }

        return $result;
    }

    /**
     * check that the owner change of a value, a result or a group is written and logged and that a refused one is not;
     * the owner at the end is the owner before the test
     *
     * @param sandbox_multi $sbx an object of the first test user as loaded from the database
     * @param string $name the name of the object for the test name
     * @return void
     */
    function write_multi_owner(sandbox_multi $sbx, string $name): void
    {
        // the admin requests the change, so the log must name the admin and neither the old nor the new owner
        $msg = new user_message($this->usr_admin);
        $owned = clone $sbx;

        $test_name = 'the owner of ' . $name . ' is changed';
        $t_ok = $owned->set_owner($this->usr2->id(), $msg);
        $this->assert_true($test_name, $t_ok);
        $this->assert_multi_owner($sbx, $this->usr2, 'the new owner of ' . $name . ' is in the database');
        $test_name = '... and the log names the user who has requested the change';
        $log_lst = new change_log_list();
        $log_lst->load_by_obj_fld($sbx::class, $msg, $sbx->id(), $this->usr_admin, user_db::FLD_ID);
        $log_usr = ($log_lst->lst()[0] ?? null)?->get_user()->id();
        $this->assert($test_name, $log_usr, $this->usr_admin->id());
        // each owner change gets its own message, so that a message of the last change does not decide the next
        $test_name = '... and the first owner of ' . $name . ' again';
        $msg->reset();
        $back_ok = $owned->set_owner($this->usr1->id(), $msg);
        $this->assert_true($test_name, $back_ok);
        $this->assert_multi_owner($sbx, $this->usr1, 'the first owner of ' . $name . ' is in the database');
        $test_name = 'nothing is to change for the same owner of ' . $name;
        $msg->reset();
        $same_ok = $owned->set_owner($this->usr1->id(), $msg);
        $this->assert_true($test_name, $same_ok);
        $this->assert_msg($test_name, $msg);

        // negative: a refused owner change leaves the owner of the standard row and of the object unchanged
        $test_name = 'the owner change of ' . $name . ' to a user who does not exist is refused';
        $msg->reset();
        $unknown_ok = $owned->set_owner(self::UNKNOWN_USER_ID, $msg);
        $this->assert_false($test_name, $unknown_ok);
        $this->assert_multi_owner($sbx, $this->usr1, '... and the standard row of ' . $name . ' keeps its owner');
        $test_name = '... and the object ' . $name . ' continues as its owner';
        $owner_id = $owned->owner_id();
        $this->assert($test_name, $owner_id, $this->usr1->id());
        $test_name = 'a user who is no admin cannot take over the ownership of ' . $name;
        $owned->set_user($this->usr2);
        $take_ok = $owned->take_ownership(new user_message($this->usr2));
        $this->assert_false($test_name, $take_ok);
        $this->assert_multi_owner($sbx, $this->usr1, '... and ' . $name . ' keeps its owner');
    }

    /**
     * @param sandbox_multi $sbx the value, result or group to check
     * @param user $owner the expected owner of the standard row in the database
     * @param string $test_name the unique description of the test
     * @return void
     */
    function assert_multi_owner(sandbox_multi $sbx, user $owner, string $test_name): void
    {
        $msg = new user_message($this->usr1);
        $chk = $sbx->clone_reset();
        $chk->set_user($this->usr1);
        // a result is selected by its group, because the standard load does not know the table of a prime result
        if ($sbx instanceof result) {
            $chk->load_by_id($sbx->id(), $msg);
        } else {
            $chk->load_standard($sbx->id(), $msg);
        }
        $this->assert($test_name, $chk->owner_id(), $owner->id(), self::TIMEOUT_LIMIT_DB, $msg->text());
    }

    /**
     * check if all test objects that are using a fixed db id for testing are at the expected row in the database
     * @param string $test_name the name of the test
     * @param array $id_lst a two-dimensional array with the id and the name of the objects
     * @param sandbox_named|sandbox_link_named $sbx the named object for compare
     * @param sandbox_list_named $lst the named list object for db read
     * @return bool
     */
    function assert_db_test_id_list(
        string                           $test_name,
        array                            $id_lst,
        sandbox_named|sandbox_link_named $sbx,
        sandbox_list_named               $lst,
        float                            $exe_max_time = self::TIMEOUT_LIMIT_DB
    ): bool
    {
        $msg = new user_message();
        natcasesort($id_lst);
        $names = array_values($id_lst);

        // load list by the names to get the ids
        if ($sbx::class == view::class) {
            $lst->load_by_code_ids($names, $msg);
        } else {
            $lst->load_by_names($names, $msg);
        }

        // check
        if ($sbx::class == view::class) {
            $db_lst = $lst->code_id_list();
        } else {
            $db_lst = $lst->name_id_list();
        }
        natcasesort($db_lst);

        $result = '';
        if ($db_lst != $id_lst) {
            $lib = new library();
            $result = $lib->diff_msg($id_lst, $db_lst);
            if ($result != '') {
                log_err($test_name . 'diff is:' . $result);
            }
        }

        // the list is loaded from the database, so a db timeout is used to avoid a false timeout
        return $this->assert($test_name, $result, '', $exe_max_time);
    }

    /**
     * check if calling the reset function clear all relevant vars of the object
     * @param sandbox_named|sandbox_link|sandbox_value $sbx the object filled with all vars
     * @return bool true if the reset object creates an empty api message
     */
    function assert_reset(sandbox_named|sandbox_link|sandbox_value $sbx): bool
    {
        $lib = new library();
        $class = $lib->class_to_name($sbx::class);
        $test_name = $class . ' reset creates empty api json';
        $sbx->reset(true);
        $api_json = $sbx->api_json([api_types::TEST_MODE]);
        return $this->assert($test_name, $api_json, '{"id":0}');
    }

    /**
     * check that the row mapper does not start if the message already carries an error, so that not even
     * the id is set, and that it maps the same row with a clean message (docs/llm/dependent-errors.md)
     *
     * @param sandbox $sbx an object of the class whose row mapper is tested
     * @param array $db_row a database row of the object as the load returns it
     * @return bool true if the row is mapped only with the clean message
     */
    function assert_row_mapper_guard(sandbox $sbx, array $db_row): bool
    {
        $lib = new library();
        $class = $lib->class_to_name($sbx::class);
        $msg_err = new user_message($this->usr1); // carries the earlier error that stops the mapping
        $msg_err->add(msg_id::FAILED, []);
        $sbx_err = $sbx->clone_reset(true);
        $test_name = 'the ' . $class . ' row mapper does not start after an earlier error';
        $mapped = $sbx_err->row_mapper_sandbox($db_row, $msg_err);
        $result = $this->assert_false($test_name, $mapped);
        $test_name = '... so not even the id of the ' . $class . ' is set';
        $id_err = $sbx_err->id();
        $result = ($this->assert($test_name, $id_err, 0) and $result);
        $msg = new user_message($this->usr1); // the clean message of the negative test
        $sbx_ok = $sbx->clone_reset(true);
        $test_name = 'the ' . $class . ' row mapper maps the row with a clean message';
        $mapped = $sbx_ok->row_mapper_sandbox($db_row, $msg);
        $result = ($this->assert_true($test_name, $mapped) and $result);
        $test_name = '... including the id of the ' . $class;
        $id_ok = $sbx_ok->id();
        return ($this->assert($test_name, $id_ok, $sbx->id()) and $result);
    }

    /**
     * map database rows into a list like its load does, which only the protected rows mapper of the list can do
     *
     * @param sandbox_list $lst the list that is filled
     * @param array $db_rows the database rows e.g. with a row that cannot be mapped
     * @param user_message $msg collects the problems of all rows
     * @return bool true if at least one object has been added
     */
    function map_list_rows(sandbox_list $lst, array $db_rows, user_message $msg): bool
    {
        $rows_mapper = function (array $rows, user_message $row_msg): bool {
            return $this->rows_mapper($rows, $row_msg);
        };
        return $rows_mapper->call($lst, $db_rows, $msg);
    }

    /**
     * check if all mandatory vars of the given object are set so that it can be saved in the database
     * @param sandbox_named|sandbox_link|sandbox_multi|verb|user $sbx the object filled with all vars
     * @return bool true if the test was successful
     */
    function assert_db_ready(sandbox_named|sandbox_link|sandbox_multi|verb|user $sbx): bool
    {
        $msg = new user_message();
        $lib = new library();
        $class = $lib->class_to_name($sbx::class);
        $test_name = $class . ' is db_ready';
        return $this->assert_true($test_name, $sbx->db_ready($msg));
    }

    /**
     * check if an error message is added to the user_message if a mandatory vars of the given object is missing
     * @param sandbox_named|sandbox_link|sandbox_multi|verb|user $sbx the object filled with some vars
     * @return bool true if the test was successful
     */
    function assert_not_db_ready(sandbox_named|sandbox_link|sandbox_multi|verb|user $sbx): bool
    {
        $msg = new user_message();
        $lib = new library();
        $class = $lib->class_to_name($sbx::class);
        $test_name = $class . ' is not db_ready';
        $this->assert_false($test_name, $sbx->db_ready($msg));
        $test_name = $class . ' message is is not db_ready';
        return $this->assert_not($test_name, $msg->all_message_text(), '');
    }

    /**
     * check if the filling up an almost empty object matches the filled object
     * using the api json and the no_diff function
     * @param sandbox_named|sandbox_link|sandbox_multi|type_object|db_id_object_non_sandbox $base the object with almost all vars null
     * @param sandbox_named|sandbox_link|sandbox_multi|type_object|db_id_object_non_sandbox $filled the object filled with all vars
     * @return bool true if the api message matches
     */
    function assert_fill(
        sandbox_named|sandbox_link|sandbox_multi|type_object|db_id_object_non_sandbox $base,
        sandbox_named|sandbox_link|sandbox_multi|type_object|db_id_object_non_sandbox $filled
    ): bool
    {

        // create a virtual one-time system user e.g. to set the code id
        $usr_sys = $this->user_system();

        $lib = new library();
        $msg = new user_message();
        $class = $lib->class_to_name($base::class);
        $test_name = 'empty ' . $class . ' differs from filled object and the no_diff function works';
        $this->assert_false($test_name, $base->no_diff($filled, $msg));
        $original_json = $filled->api_json([api_types::TEST_MODE], $msg, $usr_sys);
        $empty = $base->clone_reset();
        $empty->fill($filled, $usr_sys);
        $test_name = 'no_diff finds no difference in the filled ' . $class . ' compared to the original';
        if (!$empty->no_diff($filled, $msg)) {
            $fvt_lst = $empty->db_fields_changed($filled, $msg);
            //$fvt_lst = $fvt_lst->is_empty_except_internal_fields();
            $diff_msg = implode(",", $fvt_lst->names());
            $this->assert($test_name, $diff_msg, '');
        }
        if ($msg->is_ok()) {
            $test_name = $class . ' fill empty object and test via api json';
            $filled_json = $empty->api_json([api_types::TEST_MODE], $msg, $usr_sys);
            return $this->assert_json_string($test_name, $filled_json, $original_json);
        } else {
            return false;
        }
    }

    /**
     * check if the filled object can get empty using the delta function
     * @param sandbox_named|sandbox_link|sandbox_multi|type_object|db_id_object_non_sandbox $filled the object filled with all vars
     * @return bool true if the api message matches
     */
    function assert_delta(
        sandbox_named|sandbox_link|sandbox_multi|type_object|db_id_object_non_sandbox $base,
        sandbox_named|sandbox_link|sandbox_multi|type_object|db_id_object_non_sandbox $filled
    ): bool
    {
        $lib = new library();
        $msg = new user_message();
        $class = $lib->class_to_name($filled::class);
        $msg_txt = '';

        $test_name = 'empty delta ' . $class . ' does not differ from empty';
        $empty = $filled->clone_reset();
        $delta = $filled->clone_all();
        $delta = $empty->delta($filled, $delta);
        if (!$empty->no_non_id_diff($delta, $msg)) {
            $diff_msg = $empty->diff_msg($delta);
            $msg_txt = 'diff: ' . $diff_msg->text();
        }
        // the delta calculation above takes longer than a normal unit function, so a page timeout is used
        $this->assert($test_name, $msg_txt, '', self::TIMEOUT_LIMIT_PAGE);

        $test_name = 'base delta ' . $class . ' does not differ from base object';
        $empty = $filled->clone_reset();
        $delta = $filled->clone_all();
        $delta = $base->delta($filled, $delta);
        if (!$base->no_non_id_diff($delta, $msg)) {
            $diff_msg = $empty->diff_msg($delta);
            $msg_txt = 'diff: ' . $diff_msg->text();
        }
        // the delta calculation above takes longer than a normal unit function, so a page timeout is used
        return $this->assert($test_name, $msg_txt, '', self::TIMEOUT_LIMIT_PAGE);
    }


    /*
     * type id
     */

    function assert_verb_id(string $code_id, int $id, string $test_name, float $exe_max_time = self::TIMEOUT_LIMIT_DB): int
    {
        global $sys;
        // reading the verb may trigger a type list load from the database, so a db timeout is used
        $vrb_is_id = $sys->typ_lst->vrb->id($code_id);
        if ($this->assert($test_name, $vrb_is_id, $id, $exe_max_time)) {
            return $vrb_is_id;
        } else {
            return 0;
        }
    }


    /*
     * compare
     */

    /**
     * test if an integer is greater zero e.g. a valid database id
     *
     * @param string $name (unique) description of the test
     * @param int $received an integer value that is expected to be greater zero
     * @param float $exe_max_time the expected max time to create the result
     * @return bool true if the value is actually greater zero
     */
    function assert_greater_zero(
        string $name,
        int    $received,
        float  $exe_max_time = self::TIMEOUT_LIMIT
    ): bool
    {
        if ($received > 0) {
            $expected = $received;
        } else {
            $expected = 1;
        }
        return $this->assert($name, $received, $expected, $exe_max_time);
    }

    /**
     * just report an assert error without additional check
     * @param string $msg
     * @return void
     */
    function assert_fail(string $msg): void
    {
        log_err('ERROR: ' . $msg);
        $this->error_counter++;
        $this->assert_dsp($msg, false);
    }

    /**
     * create the html code to show a unit test result to the user or developer
     *
     * @param string $test_name the message that describes the test for the developer
     * @param bool $test_result true if the test is fine
     * @param string|array|null $target the expected result (added here just for fast debugging)
     * @param string|array|null $result the actual result (added here just for fast debugging)
     * @param float $exe_max_time the expected time to create the result to identify unexpected slow functions
     * @return bool true if the test result is fine
     */
    private function assert_dsp(
        string            $test_name,
        bool              $test_result,
        string|array|null $target = '',
        string|array|null $result = '',
        string            $diff_msg = '',
        float             $exe_max_time = self::TIMEOUT_LIMIT): bool
    {
        global $log_txt;

        // a test that renders without url_to_html leaves its api wait and html creation to the category of the test
        frontend::book_times();

        // calculate the execution time
        $new_start_time = microtime(true);
        $since_start = $new_start_time - $this->section_start_time;

        // display the result
        $final_msg = '';
        if ($test_result) {
            // check if executed in a reasonable time and if the result is fine
            $final_msg .= $this->time_msg($test_name, $since_start, $exe_max_time);
            if (!$this->is_timeout($since_start, $exe_max_time)) {
                $test_result = true;
            }
        } else {
            if (is_array($result)) {
                $lib = new library();
                $result = $lib->dsp_array($result);
            }
            if (is_array($target)) {
                $lib = new library();
                $target = $lib->dsp_array($target);
            }
            if ($this->format == text_log_format::TEXT) {
                $final_msg .= 'ERROR ' . $test_name . ': ' . "\n";
            } else {
                $final_msg .= '<p style="color:red">ERROR</p>' . "\n";
                $final_msg .= '<p>' . $test_name . ': ' . "\n";
            }
            if ($diff_msg != '') {
                $final_msg .= 'diff: ' . $this->error_part($diff_msg) . ', ' . "\n";
            }
            $final_msg .= 'actual: ' . $this->error_part((string)$result) . ', ' . "\n";
            $final_msg .= 'expected: ' . $this->error_part((string)$target) . "\n";
            $this->error_counter++;
            // TODO Prio 3 create a ticket after version 0.1 where hopefully more than one developer is working on the project
        }

        // show the execution time, which a timeout line names already after the test name
        $is_timeout_line = ($test_result and $this->is_timeout($since_start, $exe_max_time));
        if ($final_msg != '' and !$is_timeout_line) {
            $final_msg .= $this->duration_text($since_start);
        }
        if ($final_msg != '') {
            $log_txt->echo_log($final_msg);
        }
        $this->total_tests++;
        $this->last_test_name = $test_name;
        // many fast tests that write no line are shown as one progress line per response time target
        $this->progress($this->total_tests . ' tests, the last "' . $test_name . '"');
        $this->attach_progress();
        flush();
        $this->section_start($new_start_time);

        return $test_result;
    }

    /**
     * @param string $txt the diff, the actual or the expected part of a failed test
     * @return string the part cut after ERROR_PART_MAX_CHARS with the number of the chars not shown
     */
    private function error_part(string $txt): string
    {
        $result = $txt;
        $len = mb_strlen($txt);
        if ($len > self::ERROR_PART_MAX_CHARS) {
            $result = mb_substr($txt, 0, self::ERROR_PART_MAX_CHARS)
                . ' ... (' . ($len - self::ERROR_PART_MAX_CHARS) . ' more chars)';
        }
        return $result;
    }

    /**
     * similar to test_show_result, but the target only needs to be part of the result
     * e.g. "Zurich" is part of the canton word list
     */
    function dsp_contains(
        string $test_text,
        string $target,
        string $result,
        float  $exe_max_time = self::TIMEOUT_LIMIT,
        string $comment = ''): bool
    {
        if (!str_contains($result, $target) and $result != '' and $target != '') {
            $result = $target . ' not found in ' . $result;
        } else {
            $result = $target;
        }
        return $this->assert($test_text, $result, $target, $exe_max_time, $comment, 'contains');
    }


    function dsp_web_test(string $url_path, string $must_contain, string $msg, bool $is_connected = true, float $exe_max_time = self::TIMEOUT_LIMIT_PAGE_SEMI): bool
    {
        global $sys;

        $msg_net_off = 'Cannot gat the policy, probably not connected to the internet';
        if ($is_connected) {
            // the wait for the page of the local pod
            $sys->times->switch(system_time_type::LOCALHOST_VIEWS);
            try {
                $result = file_get_contents(THIS_URL . $url_path);
            } catch (Exception $e) {
                $result = false;
                $msg_net_off .= ': ' . $e->getMessage();
            }
            $sys->times->switch();
            if ($result === false) {
                $this->dsp_warning($msg_net_off);
                $is_connected = false;
            } else {
                $this->dsp_contains($msg, $must_contain, $result, $exe_max_time);
            }
        }
        return $is_connected;
    }

    /**
     * request a page of this pod with a login
     * needed to test the add, edit and del views, because these views change data
     * and a user without login is blocked if the pod does not permit the changes of an ip user
     * (config.yaml: system configuration > system > pod > permissions > database change > ip user > allowed)
     *
     * the admin user of the env file is used, because on a fresh setup
     * this is the only user with a password (see sql_db->add_admin_users_from_env)
     *
     * @param string $url_path the url path of the requested page e.g. 'http/view.php?m=3&id=1'
     * @return string the html page of a user with a login or an empty string if the login has not been possible
     */
    function web_page_with_login(string $url_path): string
    {
        $result = '';
        $cookie_file = $this->login_admin_cookie();
        if ($cookie_file != '') {
            $result = $this->web_page_curl(THIS_URL . $url_path, $cookie_file, [], self::TIMEOUT_LIMIT_LOGIN);
            unlink($cookie_file);
        }
        return $result;
    }

    /**
     * request the api json of a url with an admin login
     * needed to test the read of access restricted api objects (e.g. a user),
     * because the endpoint only returns the json to an admin or the user himself
     *
     * @param string $api_url the complete api url including the query parameters
     * @return string the api json of the admin user or an empty string if the login has not been possible
     */
    function api_json_with_login(string $api_url): string
    {
        $result = '';
        $cookie_file = $this->login_admin_cookie();
        if ($cookie_file != '') {
            $result = $this->web_page_curl($api_url, $cookie_file);
            unlink($cookie_file);
        }
        return $result;
    }

    // the session cookie file and the anti csrf token of the admin login used for the api
    // calls of this test process (see api_login) and released again by api_logout
    private string $api_login_cookie_file = '';
    private string $api_login_token = '';

    /**
     * login as the admin user and use the session for all following api calls
     * of this test process, because a pod that does not allow the changes of a user
     * without login would otherwise refuse the api requests of the test scripts
     * e.g. the type list api call writes the type cache which is blocked for an ip user
     * the anti csrf token of the session is sent with every api call so that also
     * the api write calls pass the csrf check of the backend
     *
     * @return bool true if the login has been possible and the session is set
     */
    function api_login(): bool
    {
        $result = false;
        $token = '';
        $cookie_file = $this->login_admin_cookie($token);
        if ($cookie_file != '') {
            // the cookie file is kept for the whole test run so that every
            // api call of this process is done with the admin session
            $this->api_login_cookie_file = $cookie_file;
            // only here, because each other login of a test has a session and a token of its own
            $this->api_login_token = $token;
            rest_call::set_session_cookie_file($cookie_file);
            rest_call::set_session_token($this->api_login_token);
            $result = true;
        }
        return $result;
    }

    /**
     * replace the admin session of api_login by a new one, because the pod removes a session that has had no request
     * for the session lifetime of php (session.gc_maxlifetime, 1440 s on Debian), e.g. during a test of a full run that
     * takes longer, and then answers a change of the old session as one of a user without login
     *
     * @return bool true if the new login has been possible and the session is set
     */
    function api_login_renew(): bool
    {
        $this->api_logout();
        return $this->api_login();
    }

    /**
     * end the admin session of api_login: log out on the pod, stop using the session
     * for the api calls and remove the session cookie file
     *
     * @return void
     */
    function api_logout(): void
    {
        if ($this->api_login_cookie_file != '') {
            // invalidate the session on the pod like a user clicking logout
            $logout_url = rtrim(THIS_URL, '/') . api::LOGOUT_SCRIPT;
            $this->web_page_curl($logout_url, $this->api_login_cookie_file, [], self::TIMEOUT_LIMIT_LOGIN);
            // stop using the session for the api calls of this process
            rest_call::set_session_cookie_file('');
            rest_call::set_session_token('');
            unlink($this->api_login_cookie_file);
            $this->api_login_cookie_file = '';
            $this->api_login_token = '';
        }
    }

    /**
     * log in as the admin user of the env file and keep the session cookie
     * the admin user is used, because on a fresh setup this is the only user
     * with a password (see sql_db->add_admin_users_from_env)
     *
     * @param string $token set to the anti csrf token of the session, which the api write calls of this session send
     * @return string the path of the session cookie file, or '' if the login is
     *                not possible (missing curl or admin credentials); the caller
     *                must unlink the returned file after use
     */
    private function login_admin_cookie(string &$token = ''): string
    {
        $cookie_file = '';
        if (!function_exists('curl_init')) {
            $this->dsp_warning('the php curl module is missing, so the login tests are skipped');
        } elseif (ADMIN_USER == '' or ADMIN_PW == '') {
            $this->dsp_warning('the admin user is missing in the env file, so the login tests are skipped');
        } else {
            // the session cookie of the login is needed for the request of the page
            $cookie_file = tempnam(sys_get_temp_dir(), self::COOKIE_FILE_PREFIX);

            // like a real browser first load the login form, which starts the session and creates
            // the anti-csrf token that must be sent back with the login post,
            // because a login post without the token is rejected (see frontend::request_token_valid)
            $form_url = rtrim(THIS_URL, '/') . api::LOGIN_SCRIPT;
            $form_page = $this->web_page_curl($form_url, $cookie_file, [], self::TIMEOUT_LIMIT_LOGIN);
            $token = '';
            if (preg_match('/name="' . url_var::SESSION_TOKEN . '" value="([0-9a-f]+)"/', $form_page, $matches)) {
                $token = $matches[1];
            }
            if ($token == '') {
                $this->dsp_warning('the login form for the web tests has no session token');
                unlink($cookie_file);
                $cookie_file = '';
            } else {

                // after the login the start view is requested, because showing the login view again
                // would reset the logged flag of the session
                $login_url = $form_url
                    . url_var::ADD . url_var::BACK . url_var::MASK . url_var::EQ . views::START_ID;
                $login_form = [
                    url_var::USERNAME => ADMIN_USER,
                    url_var::USER_PASSWORD => ADMIN_PW,
                    url_var::SESSION_TOKEN => $token,
                    url_var::POST_SUBMIT => 1
                ];
                $next_url = '';
                $this->web_page_curl($login_url, $cookie_file, $login_form, self::TIMEOUT_LIMIT_LOGIN, $next_url);

                // a login is answered with a redirect without a page (POST-Redirect-GET),
                // whose url names the user only if the login has been accepted (see frontend::redirect_url)
                parse_str((string)parse_url($next_url, PHP_URL_QUERY), $next_par);
                if (!array_key_exists(url_var::USER, $next_par)) {
                    $this->dsp_warning('the login of the admin user for the web tests has failed');
                    unlink($cookie_file);
                    $cookie_file = '';
                }
            }
        }
        return $cookie_file;
    }

    /**
     * call the api of the local pod with the wait for the answer counted as api wait
     *
     * @param string $method the http method e.g. rest_ctrl::GET
     * @param string $url the url of the api
     * @param array $data the parameters of the call
     * @param array $extra_headers e.g. a forwarded header
     * @return string the answer of the api
     */
    function api_call_timed(string $method, string $url, array $data, array $extra_headers = []): string
    {
        global $sys;

        $sys->times->switch(system_time_type::API_WAIT);
        $ctrl = new rest_call();
        $msg_api = new user_message_ui(); // the internal errors of the answer, reported below as an error of the run
        $result = $ctrl->api_call($method, $url, $data, $msg_api, $extra_headers);
        $sys->times->switch();
        // the api has its own process, so its internal errors reach the run only with the answer
        if (!$msg_api->is_ok()) {
            log_err('the api ' . $url . ' has answered with: ' . $msg_api->var_message_text());
        }
        return $result;
    }

    /**
     * @return string the anti csrf token of the admin session of api_login, empty if the login has not been possible
     */
    function api_session_token(): string
    {
        return $this->api_login_token;
    }

    /**
     * post a body to an entry point of this pod with the session cookie of api_login,
     * like the script of a page that posts e.g. the json of the calculator editor for its pdf
     *
     * @param string $url the complete url of the entry point
     * @param string $body the posted body
     * @param string $token the anti csrf token sent in its header, empty to send none
     * @param int $timeout the seconds to wait for the answer, at least the time limit of the assert, because a request
     *                     that curl ends has no status and holds the session until the pod has answered it
     * @return array the http status code as text e.g. "403", which an assert compares, and the answer
     */
    function post_with_session(string $url, string $body, string $token, int $timeout = self::TIMEOUT_LIMIT_LONG): array
    {
        global $sys;

        $sys->times->switch(system_time_type::LOCALHOST_VIEWS);
        $headers = ['Content-Type: application/json'];
        if ($token != '') {
            $headers[] = api::CSRF_TOKEN_HEADER . ': ' . $token;
        }
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_COOKIEFILE, $this->api_login_cookie_file);
        curl_setopt($curl, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        $answer = curl_exec($curl);
        if ($answer === false) {
            $this->dsp_warning('posting to ' . $url . ' failed due to ' . curl_error($curl));
            $answer = '';
        }
        $status = (string)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        curl_close($curl);
        $sys->times->switch();
        return [$status, $answer];
    }

    /**
     * request one page of this pod and keep the session cookie for the next request
     *
     * @param string $url the complete url of the requested page
     * @param string $cookie_file the file to read and write the session cookie
     * @param array $post_form the form fields to post or an empty array for a simple get request
     * @param int $timeout the max seconds to wait for the response before giving up
     * @param string $next_url set to the url of the next page if the answer is a redirect, else to an empty string
     * @return string the html page or an empty string if the page cannot be requested
     */
    private function web_page_curl(
        string $url,
        string $cookie_file,
        array  $post_form = [],
        int    $timeout = self::TIMEOUT_LIMIT_LONG,
        string &$next_url = ''
    ): string
    {
        global $sys;

        // the wait for the page of the local pod
        $sys->times->switch(system_time_type::LOCALHOST_VIEWS);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_COOKIEJAR, $cookie_file);
        curl_setopt($curl, CURLOPT_COOKIEFILE, $cookie_file);
        curl_setopt($curl, CURLOPT_TIMEOUT, $timeout);
        if ($post_form != []) {
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post_form));
        }
        $page = curl_exec($curl);
        $next_url = (string)curl_getinfo($curl, CURLINFO_REDIRECT_URL);
        if ($page === false) {
            $this->dsp_warning('requesting ' . $url . ' failed due to ' . curl_error($curl));
            $page = '';
        }
        curl_close($curl);
        $sys->times->switch();
        return $page;
    }

    /**
     * request a slow page of this pod and write a progress line with the last loading step of the pod
     * (html_base::loading_step) while the log has no line, so that the log shows what the pod does
     *
     * @param string $url the complete url of the requested page
     * @return string the html page or an empty string if the page cannot be requested
     */
    function pod_page(string $url): string
    {
        global $sys;

        $sys->times->switch(system_time_type::LOCALHOST_VIEWS);
        $step = '';
        $start = microtime(true);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        // stops like file_get_contents if the pod sends nothing for the socket timeout
        curl_setopt($curl, CURLOPT_LOW_SPEED_LIMIT, 1);
        curl_setopt($curl, CURLOPT_LOW_SPEED_TIME, (int)ini_get('default_socket_timeout'));
        curl_setopt($curl, CURLOPT_NOPROGRESS, false);
        curl_setopt($curl, CURLOPT_XFERINFOFUNCTION, function ($curl, $total, $received) use (&$step, $start): int {
            $this->progress(round(microtime(true) - $start, 1) . ' sec: ' . $this->pod_step_text($step));
            return 0;
        });
        $page = '';
        curl_setopt($curl, CURLOPT_WRITEFUNCTION, function ($curl, string $chunk) use (&$page, &$step): int {
            $page .= $chunk;
            $chunk_step = $this->last_loading_step($chunk);
            if ($chunk_step != '') {
                $step = $chunk_step;
            }
            return strlen($chunk);
        });
        if (curl_exec($curl) === false) {
            $this->dsp_warning('requesting ' . $url . ' failed due to ' . curl_error($curl));
            $page = '';
        }
        curl_close($curl);
        $sys->times->switch();
        return $page;
    }

    /**
     * @param string $html a page or a part of it e.g. a chunk of the answer of the pod
     * @return string the text of the last loading step (html_base::loading_step) or an empty string if it has none
     */
    function last_loading_step(string $html): string
    {
        $result = '';
        $step_start = '<' . html_base::P . ' ' . html_base::CLASS_HTML . '="' . html_base::CLASS_LOADING_STEP . '">';
        $pos = strrpos($html, $step_start);
        if ($pos !== false) {
            $text = substr($html, $pos + strlen($step_start));
            $result = html_entity_decode(strstr($text, '<', true) ?: $text);
        }
        return $result;
    }

    /**
     * @param string $step the loading step of the pod e.g. "Loading X: phrase_data_walk, sql y (19 seconds)"
     * @return string the step with its seconds before the api step e.g. "Loading X (19 seconds): phrase_data_walk, sql y"
     */
    private function pod_step_text(string $step): string
    {
        $result = $step;
        $sep_pos = strpos($step, rest_call::API_STEP_SEP);
        $sec_pos = strrpos($step, ' (');
        if ($sep_pos !== false and $sec_pos !== false and $sec_pos > $sep_pos) {
            $result = substr($step, 0, $sep_pos) . substr($step, $sec_pos) . substr($step, $sep_pos, $sec_pos - $sep_pos);
        }
        return $result;
    }

    /**
     * get from an api entry point of this pod without the session cookie of api_login, like the own frontend calls
     * the api for a visitor, to test the answer of a call that has no session
     *
     * @param string $url the complete url of the entry point with its url vars
     * @param array $extra_headers e.g. the headers of the own frontend (rest_call::frontend_headers)
     * @return array the http status code as text e.g. "200", which an assert compares, and the answer
     */
    function get_without_session(string $url, array $extra_headers = []): array
    {
        global $sys;

        $sys->times->switch(system_time_type::LOCALHOST_VIEWS);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        // as long as the assert of an api call waits, so that e.g. the first call with its config loading is measured
        curl_setopt($curl, CURLOPT_TIMEOUT, self::TIMEOUT_LIMIT_REST);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $extra_headers);
        $answer = curl_exec($curl);
        if ($answer === false) {
            $this->dsp_warning('requesting ' . $url . ' failed due to ' . curl_error($curl));
            $answer = '';
        }
        $status = (string)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        curl_close($curl);
        $sys->times->switch();
        return [$status, $answer];
    }

    /**
     * create a page part without the admin session of api_login, because the api answers a call with a session for the
     * user of the session and not for the visitor whom the frontend names (user::get)
     *
     * @param callable $create the function that creates the html code with api calls of the frontend
     * @return string the html code as the visitor sees it
     */
    function html_without_session(callable $create): string
    {
        rest_call::set_session_cookie_file('');
        rest_call::set_session_token('');
        try {
            $result = $create();
        } finally {
            // also after an exception, because the next tests need the session
            rest_call::set_session_cookie_file($this->api_login_cookie_file);
            rest_call::set_session_token($this->api_login_token);
        }
        return $result;
    }

    /**
     * delete by an api entry point of this pod with or without the session cookie of api_login, like a request of
     * another page or program that has no session of this pod, to test the session check of a change
     *
     * @param string $url the complete url of the entry point with the id e.g. api/word/?id=0
     * @param string $token the anti csrf token sent in its header, empty to send none
     * @param bool $with_session false to send the request without the session cookie
     * @param array $extra_headers e.g. the headers of the own frontend (rest_call::frontend_headers)
     * @return array the http status code as text e.g. "401", which an assert compares, and the answer
     */
    function delete_with_session(string $url, string $token, bool $with_session = true, array $extra_headers = []): array
    {
        global $sys;

        $sys->times->switch(system_time_type::LOCALHOST_VIEWS);
        $headers = $extra_headers;
        if ($token != '') {
            $headers[] = api::CSRF_TOKEN_HEADER . ': ' . $token;
        }
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        if ($with_session) {
            curl_setopt($curl, CURLOPT_COOKIEFILE, $this->api_login_cookie_file);
        }
        // as long as the assert of an api call waits (see get_without_session)
        curl_setopt($curl, CURLOPT_TIMEOUT, self::TIMEOUT_LIMIT_REST);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, rest_ctrl::DELETE);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        $answer = curl_exec($curl);
        if ($answer === false) {
            $this->dsp_warning('deleting by ' . $url . ' failed due to ' . curl_error($curl));
            $answer = '';
        }
        $status = (string)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        curl_close($curl);
        $sys->times->switch();
        return [$status, $answer];
    }

    /**
     * @param string $msg the message to display to the person who executes the system
     */
    function dsp_warning(string $msg): void
    {
        // route through the timestamped writer so the warning starts with a timestamp
        // and ends on its own physical line instead of being glued to the next test line
        echo_timestamped($msg);
    }

    /**
     * remove color setting from the result to reduce confusion by misleading colors
     */
    function test_remove_color(string $result): string
    {
        $result = str_replace('<p style="color:red">', '', $result);
        $result = str_replace('<p class="' . styles::STYLE_USER . '">', '', $result);
        return str_replace('</p>', '', $result);
    }

    /**
     * @return array the numbers, the internal error texts and the snapshots of this run by the RESULT_ fields
     */
    function results(): array
    {
        global $sys;
        return [
            self::RESULT_TESTS => $this->total_tests,
            self::RESULT_TIMEOUTS => $this->timeout_counter,
            self::RESULT_ERRORS => $this->error_counter,
            self::RESULT_INTERNAL => $sys->errors,
            self::RESULT_TEXTS => $sys->error_texts,
            self::RESULT_FILES => $this->updated_files
        ];
    }

    /**
     * add the results of a test group that has run in its own process to this run
     *
     * @param array $results the results of the group as created by results()
     * @return bool false if a field is missing, in which case nothing is added
     */
    function add_results(array $results): bool
    {
        global $sys;
        $result = (array_diff_key($this->results(), $results) == []);
        if ($result) {
            $this->total_tests += $results[self::RESULT_TESTS];
            $this->timeout_counter += $results[self::RESULT_TIMEOUTS];
            $this->error_counter += $results[self::RESULT_ERRORS];
            $sys->errors += $results[self::RESULT_INTERNAL];
            $sys->error_texts = [...$sys->error_texts, ...$results[self::RESULT_TEXTS]];
            $this->updated_files = [...$this->updated_files, ...$results[self::RESULT_FILES]];
        }
        return $result;
    }

    /**
     * display the test results in HTML format
     */
    function dsp_result_html(): void
    {
        $html = new html_base();
        if ($this->error_counter == 1) {
            $errors = $this->error_counter . ' error<br>';
        } else {
            $errors = $this->error_counter . ' errors<br>';
        }
        $since_start = microtime(true) - $this->start_time();
        $txt = $this->test_cases_line() . '<br>';
        $txt .= $this->timeout_counter . ' timeouts<br>';
        $txt .= $errors;
        $txt .= '<br>';
        $txt .= round($since_start, 4) . ' seconds for testing zukunft.com';
        echo '<br>' . $html->h2($txt) . '<br><br>';
    }

    /**
     * display the test results in pure test format
     */
    function dsp_result(): void
    {
        global $sys;

        echo "\n";
        frontend::book_times();
        $since_start = microtime(true) - $this->start_time();
        echo round($since_start, 4) . ' seconds for testing zukunft.com';
        echo "\n" . $sys->times->report($since_start);
        echo "\n";
        echo $this->test_cases_line();
        echo "\n";
        echo $this->timeout_counter . ' timeouts';
        echo "\n";
        echo $this->error_counter . self::SUMMARY_TEST_ERRORS;
        echo "\n";
        $this->dsp_internal_errors();
    }

    /**
     * display the number and the texts of the internal errors, also of a script that runs no test e.g. the setup of a
     * prod pod by reset_db.php, whose errors the install counts by this line
     * @return void
     */
    function dsp_internal_errors(): void
    {
        global $sys;

        echo $sys->errors . self::SUMMARY_INTERNAL_ERRORS;
        echo "\n";
        // the system log rows are removed by the database recreation of the run, so the texts are listed here,
        // each with the keyword of the test errors, so that a search of the run output for ERROR finds them all
        foreach ($sys->error_texts as $error_text) {
            echo 'ERROR internal ' . $error_text . "\n";
        }
    }

    /**
     * @return string the number of test cases with the time of the run end
     *                e.g. '6656 test cases at 12:13:14 2026-08-27'
     */
    private function test_cases_line(): string
    {
        return $this->total_tests . ' test cases'
            . self::RESULT_TIME_SEP . new DateTime()->format(self::RESULT_TIME_FORMAT);
    }

    /**
     * @return int the next sequence number to simulate database auto increase for unit testing
     */
    public
    function next_seq_nbr(): int
    {
        $this->seq_nbr++;
        return $this->seq_nbr;
    }

    /**
     * fill the object with dummy ids to enable correct and fast unit tests without db connect
     * @param object $usr_obj
     * @return void
     */
    private
    function set_id_for_unit_tests(object $usr_obj): void
    {
        // set the id for simple db objects without related objects
        if ($usr_obj::class == user::class) {
            if ($usr_obj->id() == 0) {
                $usr_obj->id = $this->next_seq_nbr();
            }
        } elseif ($usr_obj::class == word::class
            or $usr_obj::class == triple::class
            or $usr_obj::class == verb::class
            or $usr_obj::class == view::class
            or $usr_obj::class == component::class
            or $usr_obj::class == source::class
            or $usr_obj::class == ref::class) {
            if ($usr_obj->id() == 0) {
                $usr_obj->id = $this->next_seq_nbr();
            }
        } elseif ($usr_obj::class == value::class
            or $usr_obj::class == result::class) {
            $this->set_val_id_for_unit_tests($usr_obj);
        } elseif ($usr_obj::class == formula::class) {
            $this->set_frm_id_for_unit_tests($usr_obj);
        } elseif ($usr_obj::class == word_list::class
            or $usr_obj::class == triple_list::class
            or $usr_obj::class == phrase_list::class
            or $usr_obj::class == view_list::class
            or $usr_obj::class == component_list::class
            or $usr_obj::class == formula_list::class) {
            foreach ($usr_obj->lst() as $wrd) {
                if ($wrd->id() == 0) {
                    $wrd->set_id($this->next_seq_nbr());
                }
            }
        } elseif ($usr_obj::class == value_list::class
            or $usr_obj::class == result_list::class) {
            foreach ($usr_obj->lst() as $val) {
                $this->set_val_id_for_unit_tests($val);
            }
        } else {
            log_fatal('set id for unit tests not yet coded for ' . $usr_obj::class . ' object', 'set_id_for_unit_tests');
        }
    }

    /**
     * only for unit testing: set the id of a value model object
     * @param value_base|result $val the value or result object that
     * @return void nothing because the value object a modified
     */
    private
    function set_val_id_for_unit_tests(value_base|result $val): void
    {
        if (!$val->is_id_set()) {
            $val->set_id($this->next_seq_nbr());
        }
        if (!$val->grp()->is_id_set()) {
            $val->grp()->set_id($this->next_seq_nbr());
        }
        foreach ($val->phr_lst()->lst() as $phr) {
            if ($phr->id() == 0) {
                $phr->obj()->set_id($this->next_seq_nbr());
                if ($phr->obj()::class == word::class) {
                    $phr->set_id($phr->obj()->id());
                } else {
                    $phr->set_id($phr->obj()->id() * -1);
                }
            }
        }
    }

    /**
     * only for unit testing: set the id of a formula model object
     * @param formula $frm the formula object that
     * @return void nothing because the formula object a modified
     */
    private
    function set_frm_id_for_unit_tests(formula $frm): void
    {
        if ($frm->id() == 0) {
            $frm->id = $this->next_seq_nbr();
        }
    }

    private
    function html_page(
        string          $body,
        user_message_ui $msg_ui,
        string          $base_url = '',
        string          $lan = languages::DEFAULT,
        string          $title = 'test'
    ): string
    {
        $html = new html_base();
        // a caller can set the pod url as the base url, so that its snapshot opened from the
        // file system or an ide preview server still finds the styles and the icon font;
        // the language is set once by the caller and only passed through, never overwritten
        return $html->header($title, $msg_ui, '', $lan, $base_url)
            . $html->navbar(views::START_ID)
            . $html->main($body)
            . $html->footer();
    }

    /**
     * build the html section that exercises the TITLE_NAMED_EDIT component renderer
     * (system_form::title_of_named_with_edit_link) for the given object, so every
     * object_pages snapshot covers the page-title-with-edit-link component type;
     * each object UI test is expected to append this to its $test_page before the
     * html_page_test() call
     *
     * @param db_object $dbo the named object whose page is being snapshotted; must
     *                       define VIEW_EDIT and MSG_EDIT (word, triple, formula,
     *                       verb, view, component, source, ref, value, result, ...)
     * @return string a h2 heading plus the rendered TITLE_NAMED_EDIT html
     */
    function dsp_title_named_edit(db_object $dbo, user_message_ui $msg): string
    {
        $html = new html_base();
        $sfm = new system_form();
        return $html->text_h2('title named with edit link')
            . $sfm->title_named($dbo, $msg);
    }

    /**
     * build the html section that exercises the formula page-title renderer
     * (system_form::title_formula): the formula name as the title with the
     * assigned phrases shown as the subtitle, so the object_pages snapshot
     * covers the formula title component type
     *
     * @param db_object $dbo the formula whose name is the title and whose
     *                       assigned phrases (phr_lst) are the subtitle
     * @return string a h2 heading plus the rendered formula title html
     */
    function dsp_title_formula(db_object $dbo, user_message_ui $msg): string
    {
        $html = new html_base();
        $sfm = new system_form();
        return $html->text_h2('formula title with subtitle')
            . $sfm->title_formula($dbo, $msg);
    }

    /**
     * build the html section that exercises the value page-title renderer
     * (system_form::title_value): the related phrases shown as links with tooltip and
     * the value itself as the title, with the edit link and the type, share and
     * protection subtitle, so the object_pages snapshot covers the value title
     *
     * @param db_object $dbo the value whose related phrases and number are the title
     * @return string a h2 heading plus the rendered value title html
     */
    function dsp_title_value(db_object $dbo, user_message_ui $msg): string
    {
        $html = new html_base();
        $sfm = new system_form();
        return $html->text_h2('title named with edit link')
            . $sfm->title_value($dbo, $msg);
    }

    function class_without_namespace(string $class_name_with_namespace): string
    {
        $lib = new library();
        return $lib->str_right_of_or_all($class_name_with_namespace, "\\");
    }

    /**
     * short text description of the last change of the given user with the fixed time of the test mode
     * @param user|null $usr the user for whom the log entries should be selected, by default the first test user
     * @return string the last log entry that the given user has done on a named object
     */
    function log_last_by_user(?user $usr = null): string
    {
        if ($usr == null) {
            $usr = $this->usr1;
        }
        $msg = new user_message($usr);
        $log = new change($usr);
        $log->load_by_user($usr, $msg);
        $log_ui = new change_log_ui($log->api_json());
        return $log_ui->dsp(true);
    }

    /**
     * short text description of the
     * last change of the given named sandbox object and further
     * selected by the field and value if given
     * @param sandbox|sandbox_multi|db_id_object_non_sandbox $sbx the sandbox object that should be used to filter the changes
     * @param string $fld the name if the field that should be used to filter the changes
     * @param int|string|null $id the field value if the given field name
     * @param bool $ex_time true if the change time should not be included in the text
     * @param bool $usr_only true if only user-specific changes should be shown
     * @return string the last log entry that the given user has done on a named object
     */
    function log_last_by_field(
        sandbox|sandbox_multi|db_id_object_non_sandbox $sbx,
        user_message                                   $msg,
        string                                         $fld = '',
        int|string|null                                $id = null,
        bool                                           $ex_time = false,
        bool                                           $usr_only = false
    ): string
    {
        $log_ui = $this->log_last_ui_by_field($sbx, $fld, $id, $msg, $usr_only);
        return $log_ui->dsp($ex_time);
    }

    /**
     * the last change of the given field as the frontend log object, so a test can also check
     * e.g. if the change has been written to the user sandbox (overlay) table
     *
     * @param sandbox|sandbox_multi|db_id_object_non_sandbox $sbx the sandbox object that should be used to filter the changes
     * @param string $fld the name if the field that should be used to filter the changes
     * @param int|string|null $id the field value if the given field name
     * @param bool $usr_only true if only user-specific changes should be shown
     * @return change_log_ui the last log entry that the given user has done on a named object
     */
    function log_last_ui_by_field(
        sandbox|sandbox_multi|db_id_object_non_sandbox $sbx,
        string                                         $fld,
        int|string|null                                $id,
        user_message                                   $msg,
        bool                                           $usr_only = false
    ): change_log_ui
    {
        $msg = new user_message();
        // TODO Prio 3 maybe use log_object?
        if ($sbx->is_value_obj()) {
            $log = $sbx->log_value_object();
        } else {
            $log = $sbx->log_object($msg);
        }
        $log->load_by_field_row($sbx::class, $msg, $fld, $id, $usr_only);
        return new change_log_ui($log->api_json());
    }


    /*
     * resources
     */

    /**
     * TODO Prio 1 make sure that all paths used here are a const from one of the three paths.php
     * @param string $test_resource_path the path of the file staring from the test resource path
     * @return string the content of the test resource file
     */
    function file(string $test_resource_path): string
    {
        return $this->path_file(test_paths::RESOURCE . $test_resource_path);
    }

    /**
     * the full path counterpart of file() for resources outside the test resource path (e.g. docs)
     * @param string $file_path the full path of the file including the test resource path
     * @return string the content of the file or '' if it does not exist
     */
    function path_file(string $file_path): string
    {
        $result = '';
        if (file_exists($file_path)) {
            $result = file_get_contents($file_path);
            if ($result === false) {
                log_err('Cannot get file from ' . $file_path);
            }
        } else {
            log_err('file ' . $file_path . ' does not exist');
        }
        return $result;
    }

    /**
     * @param string $html a snapshot of a calculator page, whose script gets the data of the page as its seed
     * @return array the seed as the decoded phrase data, a long id as a text like the page script reads it,
     *               empty if the page has no seed
     */
    function page_seed(string $html): array
    {
        [$start, $end] = $this->page_seed_range($html);
        $tag = 'id="' . system_page::CALC_EDITOR_SEED_ID . '">';
        $json = $start == $end ? '' : substr($html, $start, $end - $start);
        $json = substr($json, (int)strpos($json, $tag) + strlen($tag), -strlen('</script>'));
        return json_decode($json, true, 512, JSON_BIGINT_AS_STRING) ?? [];
    }

    /**
     * @param string $html a snapshot of a calculator page with its seed
     * @param array $seed the data of the page e.g. without the results of an instance
     * @return string the page with the given seed, written like the page writes it (html_base::script_data)
     */
    function with_page_seed(string $html, array $seed): string
    {
        [$start, $end] = $this->page_seed_range($html);
        $script = new html_base()->script_data(system_page::CALC_EDITOR_SEED_ID, $seed);
        return $start == $end ? $html : substr($html, 0, $start) . $script . substr($html, $end);
    }

    /**
     * @param string $html a snapshot of a calculator page
     * @return array the start and the end of the script element of the seed, both 0 if the page has none
     */
    private function page_seed_range(string $html): array
    {
        $tag = 'id="' . system_page::CALC_EDITOR_SEED_ID . '">';
        $tag_pos = strpos($html, $tag);
        $start = $tag_pos === false ? false : strrpos(substr($html, 0, $tag_pos), '<script');
        $end = $start === false ? false : strpos($html, '</script>', $tag_pos);
        $result = [0, 0];
        if ($start !== false and $end !== false) {
            $result = [$start, $end + strlen('</script>')];
        }
        return $result;
    }

    /**
     * @param string $test_resource_path the path of the file staring from the test resource path
     * @return bool true if the test resource file exists
     */
    function has_file(string $test_resource_path): bool
    {
        return file_exists(test_paths::RESOURCE . $test_resource_path);
    }

    /**
     * overwrite the test resource file with the actual result to accept it as the new target
     * @param string $test_resource_path the path of the file starting from the test resource path
     * @param string $result the actual result that should become the new expected target
     */
    function update_file(string $test_resource_path, string $result): void
    {
        $this->update_path_file(test_paths::RESOURCE . $test_resource_path, $result);
    }

    /**
     * overwrite the test file with the actual result to accept it as the new target
     * @param string $filepath the path of the file including the path
     * @param string $result the actual result that should become the new expected target
     */
    function update_path_file(string $filepath, string $result): void
    {
        // TODO Prio 3 always set a breakpoint here
        // the first snapshot of a new object type is written to a folder that does not exist yet
        $dir = dirname($filepath);
        if (!test_files::AUTO_UPDATE_TEST_FILES and !$this->can_write($filepath)) {
            // e.g. an installed pod, whose program belongs to root, so that the web user cannot change it
            $this->step('not written ' . $filepath . ', because this user may not change it');
        } elseif (!is_dir($dir) and !mkdir($dir, 0775, true) and !is_dir($dir)) {
            log_err('Cannot create the target folder ' . $dir);
        } elseif (file_put_contents($filepath, $result) === false) {
            log_err('Cannot write target file ' . $filepath);
        }
    }

    /**
     * @param string $filepath the path of a file that may not exist yet, also not its folder
     * @return bool true if the user of this process can change or create the file
     */
    function can_write(string $filepath): bool
    {
        $target = $filepath;
        while (!file_exists($target)) {
            $target = dirname($target);
        }
        return (is_writable($target) and ($target == $filepath or is_dir($target)));
    }

    /**
     * write the text that git has committed back to a file that a test writes, e.g. a recalc times report of an
     * earlier run, so that the test compares its result with the committed one; written by update_path_file, so that
     * git never changes the working tree, and a file that git does not know or a folder without git stays as it is
     *
     * @param string $filepath the full path of the file, which may have been deleted
     * @return void
     */
    function rollback_path_file(string $filepath): void
    {
        $committed = $this->committed_file($filepath);
        if ($committed !== null and (!is_file($filepath) or $this->path_file($filepath) != $committed)) {
            $this->update_path_file($filepath, $committed);
        }
    }

    /**
     * @param string $filepath the full path of the file
     * @return string|null the text of the file as git has committed it or null if git does not know the file, e.g. a
     *                     new file, or cannot read it, e.g. on a pod without git or whose git refuses the user
     */
    private function committed_file(string $filepath): ?string
    {
        $result = null;
        $command = [self::GIT, self::GIT_FOLDER, dirname($filepath), self::GIT_SHOW,
            self::GIT_COMMITTED . basename($filepath)];
        // the error of git e.g. for a new file is no error of the test
        $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        if ($process !== false) {
            $text = (string)stream_get_contents($pipes[1]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            if (proc_close($process) == 0) {
                $result = $text;
            }
        }
        return $result;
    }

    /**
     * write the json that an api test has received next to its expected file, if the expected
     * file is listed in test_files::WRITE_API_ACTUAL_FILES, to compare the two e.g. with a diff tool;
     * an unchanged actual file is not written again, so that its timestamp shows the last change,
     * and the creation time of the answer is the fixed test time, because it differs by run
     *
     * @param string $expected_path the path of the expected json file e.g. ../phrase_data_pv_install.json
     * @param array|null $actual the json that the api test has received; null writes nothing
     * @return void
     */
    function write_api_actual_file(string $expected_path, ?array $actual): void
    {
        if (in_array($expected_path, test_files::WRITE_API_ACTUAL_FILES) and $actual !== null) {
            $actual_path = $this->api_actual_path($expected_path);
            // in the format of the phrase data, which is the only answer of WRITE_API_ACTUAL_FILES
            if (array_key_exists(json_fields::TIME, $actual)) {
                $actual[json_fields::TIME] = $this->phrase_data_test_time();
            }
            $result = library::json_for_humans($actual) . "\n";
            if (!is_file($actual_path) or file_get_contents($actual_path) !== $result) {
                $this->update_path_file($actual_path, $result);
            }
        }
    }

    /**
     * check that a hand made sample has the ids of the database and, if AUTO_UPDATE_TEST_FILES is true, write the
     * ids of the database into the sample and keep everything else of the sample as it is, so that an id shift
     * does not make the sample name another system phrase e.g. kWh with the id of l
     *
     * @param string $test_name the description of the test
     * @param string $file_path the path of the sample e.g. test_files::PHRASE_DATA_PV_INSTALL
     * @param array $ids the id of the database by the path of each id of the sample that differs
     *                   e.g. ["words/3/id" => 134] (see sample_id_path)
     * @return bool true if the sample has the ids of the database
     */
    function assert_sample_ids(string $test_name, string $file_path, array $ids): bool
    {
        $result = $this->assert($test_name, $ids, []);
        if (!$result and test_files::AUTO_UPDATE_TEST_FILES) {
            $updated = $this->sample_with_ids(file_get_contents($file_path), $ids);
            // never write a sample whose ids cannot be found in its text
            $is_found = ($updated != '');
            $this->assert_true($test_name . ': each id is found in the text of ' . $file_path, $is_found);
            if ($is_found) {
                $this->update_path_file($file_path, $updated);
                $this->step('updated ' . $file_path);
            }
        }
        return $result;
    }

    /**
     * @param string $fld the json field of the list e.g. json_fields::WORDS
     * @param int $pos the position of the object in the list
     * @return string the path of the id of the object e.g. "words/3/id"
     */
    function sample_id_path(string $fld, int $pos): string
    {
        return implode(self::ID_PATH_SEP, [$fld, $pos, json_fields::ID]);
    }

    /**
     * replace only the given ids in the text of a json, so that the format, the order and every number of the
     * json stays as it is e.g. 6e-05, which a json_encode would write as 6.0e-5
     *
     * @param string $text the json text of a hand made sample
     * @param array $ids the new id by the path of the id e.g. ["words/3/id" => 134]
     * @return string the json text with the new ids or an empty text if the ids of the text and of its json differ
     */
    function sample_with_ids(string $text, array $ids): string
    {
        $data = json_decode($text, true);
        preg_match_all(self::JSON_ID_PATTERN, $text, $matches, PREG_OFFSET_CAPTURE);
        $tokens = $matches[1];
        $paths = [];
        if (is_array($data)) {
            $paths = $this->id_paths($data);
        }
        $result = '';
        // the ids of the text are in the order of the json, so the position of an id gives its path
        if ($paths != [] and count($paths) == count($tokens)) {
            $result = $text;
            // from the end, so that a replaced id does not move the position of the ids before it
            for ($pos = count($tokens) - 1; $pos >= 0; $pos--) {
                if (array_key_exists($paths[$pos], $ids)) {
                    [$token, $offset] = $tokens[$pos];
                    $result = substr_replace($result, json_encode($ids[$paths[$pos]]), $offset, strlen($token));
                }
            }
        }
        return $result;
    }

    /**
     * @param array $data a json array
     * @param string $path the path of the json array e.g. "words/3", empty for the whole json
     * @return array the path of each "id" key in the order of the json text e.g. ["selection/0/id", "words/0/id"]
     */
    private function id_paths(array $data, string $path = ''): array
    {
        $result = [];
        foreach ($data as $key => $val) {
            $key_path = (string)$key;
            if ($path != '') {
                $key_path = $path . self::ID_PATH_SEP . $key;
            }
            if ($key === json_fields::ID) {
                $result[] = $key_path;
            }
            if (is_array($val)) {
                $result = array_merge($result, $this->id_paths($val, $key_path));
            }
        }
        return $result;
    }

    /**
     * @param string $expected_path the path of the expected file e.g. ../phrase_data_pv_install.json
     * @return string the path of the actual file with the same extension e.g. ../phrase_data_pv_install_actual.json
     */
    function api_actual_path(string $expected_path): string
    {
        $dir = pathinfo($expected_path, PATHINFO_DIRNAME);
        $result = $dir . DIRECTORY_SEPARATOR . pathinfo($expected_path, PATHINFO_FILENAME) . test_files::API_ACTUAL_SUFFIX;
        $ext = pathinfo($expected_path, PATHINFO_EXTENSION);
        if ($ext != '') {
            $result .= '.' . $ext;
        }
        return $result;
    }

    /**
     * suggest deletion of an orphaned snapshot file; deletes immediately when AUTO_UPDATE_FILES is true
     * @param string $file_path absolute path to the html snapshot file
     */
    function delete_path_file(string $file_path): void
    {
        if (!$this->is_kept_snapshot($file_path)) {
            if (test_files::AUTO_UPDATE_TEST_FILES) {
                log_warning('orphaned test snapshot – consider deleting: ' . $file_path);
                if (test_files::AUTO_UPDATE_TEST_FILES) {
                    unlink($file_path);
                }
            }
        }
    }

    /**
     * @param string $file_path absolute path to the html snapshot file
     * @return bool true if no test writes the file, but it is still needed: an expected result e.g. the initial test
     *              page or a hand made target page
     */
    function is_kept_snapshot(string $file_path): bool
    {
        $is_sample = str_ends_with($file_path, test_files::SAMPLE_SUFFIX . test_files::HTML);
        $is_kept = ($is_sample or in_array(basename($file_path), test_files::SNAPSHOT_KEEP));
        return $is_kept;
    }

    /**
     * remove the html snapshots of the given folder that no assert_view has written in this run
     *
     * a snapshot is named by the database id of the shown object, so re-baselining a phrase id
     * leaves the snapshot of the old id behind, where it is never checked again; the same
     * cleanup as for the views_by_id folder, but based on the files that assert_view has
     * collected in updated_files; only the subfolders that assert_view has written in this run are cleaned,
     * so that a snapshot of another test e.g. the admin page of system_view_ui_tests is never removed,
     * also if that test is not part of the run
     *
     * @param string $path the resource folder to clean e.g. test_paths::VIEWS
     * @return void
     */
    function delete_unused_files(string $path): void
    {
        $this->delete_unused_files_in(test_paths::RESOURCE . test_paths::HTML . $path, $this->updated_files);
    }

    /**
     * remove the html snapshots below the folder that the test has not written in this run, but only in the
     * subfolders that it has written, so that a snapshot of another test is never removed
     *
     * @param string $dir the complete path of the folder to clean e.g. of views_by_id
     * @param array $updated_files the complete paths of the snapshots that the test has written in this run
     * @return void
     */
    function delete_unused_files_in(string $dir, array $updated_files): void
    {
        $lib = new library();
        $own_dirs = array_unique(array_map('dirname', $updated_files));
        foreach ($lib->dir_files($dir) as $file_path) {
            $unused = (str_ends_with($file_path, test_files::HTML) and !in_array($file_path, $updated_files));
            if ($unused and in_array(dirname($file_path), $own_dirs)) {
                $this->delete_path_file($file_path);
            }
        }
    }


    /*
     * overwrites
     */

    /**
     * @return user a user used for unit testing with the system profile
     */
    function user_system(): user
    {
        $usr = new user();
        $usr->set(users::SYSTEM_ID, users::SYSTEM_NAME, users::SYSTEM_EMAIL);
        $usr->profile_id = user_profiles::SYSTEM_ID;
        return $usr;
    }

    /**
     * check the sql of a translation, which is the user row of its language with the language in the change log:
     * the insert, the update and the delete of the row and the load of the translations of all users
     * with an own sql creator, because a write sets the language of the creator to the one of the object
     *
     * @param sandbox $sbx_trl the object with the texts of the new translation e.g. of sandbox::translation_object
     * @param sandbox $sbx_chg the same object with changed texts in the same language
     * @return bool true if all statements are the same as in the fixtures
     */
    function assert_sql_translation(sandbox $sbx_trl, sandbox $sbx_chg): bool
    {
        $sc = new sql_creator();
        $par_lst = [sql_type::LOG, sql_type::USER];
        $result = $this->assert_sql_insert($sc, $sbx_trl, $par_lst);
        if ($result) {
            $result = $this->assert_sql_update($sc, $sbx_chg, $sbx_trl, $par_lst);
        }
        if ($result) {
            $result = $this->assert_sql_delete($sc, $sbx_trl, $par_lst);
        }
        $test_name = 'the translations of all users of a ' . library::class_to_name($sbx_trl::class) . ' are loaded together';
        foreach ([sql_db::POSTGRES, sql_db::MYSQL] as $db_type) {
            if ($result) {
                $sc->reset($db_type);
                $result = $this->assert_qp($sbx_trl->load_sql_translations($sc), $db_type, $test_name);
            }
        }
        return $result;
    }

    /**
     * check the sql that moves a translation from the first to the second test user on the request of the admin:
     * the rows are the ones of the owners, but the change log names the admin
     *
     * @param sandbox|sandbox_multi $sbx the object whose owner has changed
     * @param translation $trl the standard translation of one language
     */
    function assert_sql_translation_moved(sandbox|sandbox_multi $sbx, translation $trl): void
    {
        $sbx_trl = new sandbox_translation();
        $name = library::class_to_name($sbx::class);
        $log_usr = ' ' . sql::SELECT . '  ' . sql::PAR_PREFIX . sql::FLD_LOG_REQ_USER . ',';
        foreach ([sql_db::POSTGRES, sql_db::MYSQL] as $db_type) {
            $sc = new sql_creator($db_type);
            $msg = new user_message($this->usr_admin);
            $qp_add = $sbx_trl->sql_move_add($sbx, $trl, $this->usr2, $sc, $msg);
            $qp_del = $sbx_trl->sql_move_del($sbx, $trl, $this->usr1, $sc, $msg);
            foreach (['added' => $qp_add, 'removed' => $qp_del] as $action => $qp) {
                $test_name = 'the translation of a ' . $name . ' moved to a new owner is ' . $action;
                $this->assert_qp($qp, $db_type, $test_name);
                $test_name = '... which the change log names as requested';
                $this->assert_text_contains($test_name, $qp->sql, $log_usr);
                $test_name = '... by the admin, who is the first parameter of the call';
                $call = $qp->call_sql . $qp->call;
                $this->assert_text_contains($test_name, $call, $qp->name . ' (' . $this->usr_admin->id());
            }
        }
        // negative: without a requesting user nothing is moved, so this needs no database
        $test_name = 'the translations of a ' . $name . ' are not moved without a requesting user';
        $msg_no_usr = new user_message(); // without user to check the refusal
        $is_moved = $sbx_trl->move($sbx, $this->usr1->id(), $this->usr2, $msg_no_usr);
        $this->assert_false($test_name, $is_moved);
    }

}
