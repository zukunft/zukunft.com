<?php

/*

    test/unit/system.php - unit testing of the system functions
    -------------------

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

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::API_OBJECT . 'controller.php';
include_once paths::SERVICE . 'config.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_field_list.php';
include_once paths::MODEL_LOG . 'change_log.php';
include_once paths::MODEL_LOG . 'change_value.php';
include_once paths::MODEL_LOG . 'change_values_prime.php';
include_once paths::MODEL_SYSTEM . 'session.php';
include_once paths::MODEL_SYSTEM . 'sys_log_list.php';
include_once paths::MODEL_SYSTEM . 'system_time_type_list.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'change_fields.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'sys_log_statuum.php';
include_once paths::SHARED_CONST . 'refs.php';
include_once paths::SHARED_CONST . 'words.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CREATE . 'test_components.php';
include_once test_paths::CREATE . 'test_figures.php';
include_once test_paths::CREATE . 'test_formulas.php';
include_once test_paths::CREATE . 'test_groups.php';
include_once test_paths::CREATE . 'test_jobs.php';
include_once test_paths::CREATE . 'test_languages.php';
include_once test_paths::CREATE . 'test_log.php';
include_once test_paths::CREATE . 'test_db_caches.php';
include_once test_paths::CREATE . 'test_phrases.php';
include_once test_paths::CREATE . 'test_refs.php';
include_once test_paths::CREATE . 'test_results.php';
include_once test_paths::CREATE . 'test_sources.php';
include_once test_paths::CREATE . 'test_sys_log.php';
include_once test_paths::CREATE . 'test_terms.php';
include_once test_paths::CREATE . 'test_triples.php';
include_once test_paths::CREATE . 'test_values.php';
include_once test_paths::CREATE . 'test_verbs.php';
include_once test_paths::CREATE . 'test_views.php';
include_once test_paths::CREATE . 'test_words.php';
include_once test_paths::UTILS . 'test_cleanup.php';
include_once test_paths::CONST . 'files.php';

use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\api\controller;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\change_value;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_prime;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\system\session;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status_list;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_type_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\web\system\sys_log as sys_log_ui;
use Zukunft\ZukunftCom\main\php\web\system\sys_log_list as sys_log_list_ui;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\language_codes;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_components;
use Zukunft\ZukunftCom\test\php\create\test_figures;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_groups;
use Zukunft\ZukunftCom\test\php\create\test_jobs;
use Zukunft\ZukunftCom\test\php\create\test_languages;
use Zukunft\ZukunftCom\test\php\create\test_log;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_refs;
use Zukunft\ZukunftCom\test\php\create\test_results;
use Zukunft\ZukunftCom\test\php\create\test_sources;
use Zukunft\ZukunftCom\test\php\create\test_sys_log;
use Zukunft\ZukunftCom\test\php\create\test_terms;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_verbs;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use DateTime;
use DateTimeInterface;

class system_tests
{

    // use path that does not need to be included
    // the text of an error answer of an api for the user e.g. of api/config
    const string TV_API_ERROR = 'System Test config not loaded';
    // the id in the answer of a saved change e.g. of a view
    const int TV_API_ID = 47;

    const array PATH_NO_INCLUDE = [
        'PgSql\Connection',
        'Zukunft\ZukunftCom\main\php\cfg\const\paths',
        'Zukunft\ZukunftCom\main\php\web\const\paths',
        'Zukunft\ZukunftCom\test\php\const\paths'
    ];

    function run(test_cleanup $t): void
    {

        // TODO Prio 2 move system user to a test object vars
        global $sys;
        global $mtr;
        global $cfg;

        // init
        $lib = new library();
        $db_con = new sql_db();
        $sc = new sql_creator();
        $msg = new user_message();
        $t->name = 'system->';
        $t->resource_path = 'db/system/';
        $t->usr_system = $t->user_system();

        // start the test section (ts)
        $ts = 'unit objects ';
        $t->header($ts);

        $t->subheader($ts . 'config SQL setup');
        $sys_cfg = new config();
        $t->assert_sql_table_create($sys_cfg);
        $t->assert_sql_index_create($sys_cfg);

        $t->subheader($ts . 'session SQL setup');
        $ses = new session();
        $t->assert_sql_table_create($ses);
        $t->assert_sql_index_create($ses);


        $t->subheader($ts . 'debug functions');

        // create a dummy object of each object and test that the dsp_id debug function does not cause an infinite loop
        // TODO Prio 2 check that all objects are included in this list
        $t_wrd = new test_words($t);
        $t_vrb = new test_verbs($t);
        $t_trp = new test_triples($t);
        $t_phr = new test_phrases($t);
        $t_grp = new test_groups($t);
        $t_trm = new test_terms($t);
        $t_val = new test_values($t);
        $t_src = new test_sources($t);
        $t_ref = new test_refs($t);
        $t_frm = new test_formulas($t);
        $t_res = new test_results($t);
        $t_fig = new test_figures($t);
        $t_msk = new test_views($t);
        $t_cmp = new test_components($t);
        $t_lan = new test_languages();
        $t_log = new test_log($t);
        $t_sys = new test_sys_log($t);
        $t_job = new test_jobs($t);
        $t->assert_dsp_id($t_wrd->word(), '"mathematics" (word_id 1) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_wrd->word_list(), '"mathematics","constant","π","𝑒" (word_id 1,2,5,6) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_vrb->verb(), 'not set/not_set (verb_id 1) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_trp->triple(), '"constant" "is part of" "mathematics" (2,3,1 -> triple_id 1) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_trp->triple_list_short(), '"π (unit symbol)","global warming potential" (triple_id '
            . triple_names::MATH_CONST_ID . ',' . triple_names::PI_SYMBOL_ID . ',' . triple_names::GWP_ID
            . ') for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_trp->triple()->phrase(), '"constant" "is part of" "mathematics" (2,3,1 -> triple_id 1) for user 3 (zukunft.com system test) as phrase');
        $t->assert_dsp_id($t_phr->phrase_list_prime(), '"mathematics","constant","mathematical constant","π (unit symbol)" (phrase_id 1,2,-1,-5) for user 3 (zukunft.com system test)');
        // a triple phrase is the negative triple id, so the phrase ids of the list mix both id
        // sequences and every one of them is pinned (see docs/llm/testing.md)
        $t->assert_dsp_id($t_phr->phrase_list_long(), '"mathematics","constant","π" ... total 13 (phrase_id '
            . word_names::MATH_ID . ',' . word_names::CONST_ID . ',' . word_names::PI_SYMBOL_ID
            . ',-' . triple_names::EULER_NUMBER_ID
            . ',' . word_names::YEAR_2019_ID . ',' . word_names::ONE_ID . ',' . word_names::MIO_ID
            . ',' . words::PCT_ID
            . ',-' . triple_names::MATH_CONST_ID . ',-' . triple_names::PI_SYMBOL_ID
            . ',-' . triple_names::CANTON_ZURICH_ID . ',-' . triple_names::CITY_BE_ID
            . ',-' . triple_names::CITY_GE_ID
            . ') for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_grp->group(), '"π (unit symbol)" (group_id 5) as "π (unit symbol)" for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_grp->group_list(), 'π (unit symbol)');
        $t->assert_dsp_id($t_grp->group_list_long(), 'π (unit symbol) / Zurich city inhabitants (2019) / Zurich city inhabitants (2019) in million / System Test Word Increase in Switzerland\'s inhabitants from 2019 to 2020 in percent ... total 6');
        $t->assert_dsp_id($t_trm->term(), '"mathematics" (word_id 1) for user 3 (zukunft.com system test) as term');
        $t->assert_dsp_id($t_trm->term_list_short(), '"mathematical constant","mathematics","not set","scale minute to sec" (-2,-1,1,2)');
        $t->assert_dsp_id($t_val->value($msg), 'π (unit symbol): 3.1415926535898 (phrase_id_1, phrase_id_2, phrase_id_3, phrase_id_4 = 5,,,) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_val->value_list_short($msg), 'π (unit symbol): 3.1415926535898 / Zurich city inhabitants (2019): 415367 (phrase_id_1, phrase_id_2, phrase_id_3, phrase_id_4 = 5,,, / '
            . word_names::ZH_ID . ',' . word_names::INHABITANT_ID . ',' . word_names::YEAR_2019_ID . ',) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_src->source_reserved(), '"The International System of Units" (source_id 1) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_ref->reference(), 'ref of "Pi" to "wikidata" (' . refs::PI_ID . ')');
        $t->assert_dsp_id($t_frm->formula(), '"scale minute to sec" (formula_id 1) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_frm->formula_list_short(), 'scale minute to sec (formula_id 1) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_frm->formula_link(), 'from "scale minute to sec" (formula_id 1) to "minute" (word_id ' . word_names::MINUTE_ID . ') as phrase as (formula_link_id 1)');
        $t->assert_dsp_id($t_frm->element(), 'word "minute" (' . word_names::MINUTE_ID . ') for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_frm->element_list(), '"minute" (element_id 1/' . word_names::MINUTE_ID . ') for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_frm->expression(), '""second (time)" = "minute" * 60" ({t' . triple_names::SECOND_ID . '}={w' . word_names::MINUTE_ID . '}*60)');
        $t->assert_dsp_id($t_res->result_simple_1(), 'mathematics: 123456 (formula_id, phrase_id_1, phrase_id_2, phrase_id_3, phrase_id_4 = 1,,,) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_res->result_list(), 'mathematics: 123456 / ' . words::PERCENT . ': 0.01234 (formula_id, phrase_id_1, phrase_id_2, phrase_id_3, phrase_id_4 = 1,,, / ' . words::PCT_ID . ',,,) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_fig->figure_value($msg), 'value figure π (unit symbol): 3.1415926535898 (phrase_id_1, phrase_id_2, phrase_id_3, phrase_id_4 = 5,,,) for user 3 (zukunft.com system test) 2022-12-26 18:23:45');
        $t->assert_dsp_id($t_fig->figure_list($msg), ' 3.1415926535898 π (unit symbol)  123456 "mathematics"  (5,-1)');
        $t->assert_dsp_id($t_msk->view(), '"Start view" (view_id 1) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_msk->view_list(), '"Start view","Add word" (view_id 1,' . views::TEST_FORM_ID . ') for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_cmp->component(), '"Word" (component_id 1) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_cmp->component_list(), '"Word","form field share type" (component_id 1,7) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_cmp->component_link(), 'from "Start view" (view_id 1) to "Word" (component_id 1) as (component_link_id 1) at pos 1');
        $t->assert_dsp_id($t_cmp->component_link_list(), '"Word","spreadsheet" (component_link_id 1,2) for user 3 (zukunft.com system test)');
        $t->assert_dsp_id($t_lan->language(), 'English/en (language_id 1)');
        $t->assert_dsp_id($t_log->log_word_add(), 'log add words,word_name mathematics (id ) in row 1 at 2022-12-26T18:23:45+01:00');
        $t->assert_dsp_id($t_log->log_norm(), 'log add words,word_name mathematics (id ) in row 1 at 2022-12-26T18:23:45+01:00');
        $t->assert_dsp_id($t_log->log_big(), 'log add words,word_name mathematics (id ) in row 1 at 2022-12-26T18:23:45+01:00');
        $t->assert_dsp_id($t_log->log_list_short(), 'log add words,word_name mathematics (id ) in row 1 at 2022-12-26T18:23:45+01:00 / log add verbs,verb_name is (id ) in row 2 at 2022-12-26T18:23:45+01:00 / log add triples,triple_name mathematical constant (id ) in row 1 at 2022-12-26T18:23:45+01:00');
        $t->assert_dsp_id($t_log->log_link(), 'user_log_link for user zukunft.com system test (3) action add (1) table ' . change_tables::TRIPLE . ' (' . change_tables::TRIPLE_ID . ')');
        $t->assert_dsp_id($t_log->log_value(), 'log add values,numeric_value (5,,,) 3.1415927');
        $t->assert_dsp_id($t_log->log_value_prime(), 'log add values,numeric_value ('
            . word_names::ZH_ID . ',' . word_names::INHABITANT_ID . ',' . word_names::YEAR_2019_ID . ',) 3.1415927');
        // the id of a big group packs the phrase ids into a text, so the group of the log entry
        // is compared with the same group loaded by id, which is what change_value::name() does
        $grp_big = new group($t->usr1, $t_grp->group_17_plus()->id());
        // TODO Prio 3 use the id const instead of the function for the compare
        $t->assert_dsp_id($t_log->log_value_big(),
            'log add values,numeric_value ' . $grp_big->dsp_id_medium() . ' 3.1415927');
        $t->assert_dsp_id($t_sys->sys_log(), 'system log id 1 at 2023-01-03T20:59:59+01:00 row the log text that describes the problem for the user or system admin');
        $t->assert_dsp_id($t_job->job(), 'base_import (1) for user 1 (zukunft.com system)');


        $ts = 'unit translation ';
        $t->header($ts);

        $test_name = 'show a message in the system language';
        $t->assert($test_name, $mtr->txt(msg_id::DONE), msg_id::DONE->value);
        $test_name = 'translate a message in the system language';
        $t->assert($test_name, $mtr->txt(msg_id::IS_RESERVED), msg_id::IS_RESERVED_TXT->value);
        $test_name = 'translate a message';
        $t->assert($test_name, $mtr->txt(msg_id::DONE, language_codes::DE), "erledigt");

        $test_name = 'json field without a rename maps to the same db field code id';
        $t->assert($test_name, json_fields::json_field_to_db_field(json_fields::DESCRIPTION), json_fields::DESCRIPTION);
        $test_name = 'a renamed json field maps to its db field code id';
        $t->assert($test_name, json_fields::json_field_to_db_field(json_fields::EX_VERB), json_fields::VERB);
        $test_name = 'translate a db field name';
        $t->assert($test_name, $mtr->text_db_field(json_fields::DESCRIPTION, language_codes::EN), 'Description');
        $test_name = 'translate a db field name into German';
        $t->assert($test_name, $mtr->text_db_field(json_fields::DESCRIPTION, language_codes::DE), 'Beschreibung');
        $test_name = 'translate a json field that shares the db field code id';
        $t->assert($test_name, $mtr->text_json_field(json_fields::DESCRIPTION, language_codes::EN), 'Description');
        $test_name = 'translate a renamed json field via the db field translation';
        $t->assert($test_name, $mtr->text_json_field(json_fields::EX_VERB, language_codes::EN), 'Verb id');

        $t->subheader($ts . 'system function');
        $t->assert('default log message', log_debug(), 'Zukunft\ZukunftCom\test\php\unit\system_tests->run');


        $ts = 'unit system ';
        $t->header($ts);

        $t->subheader($ts . 'log');
        $t->assert('default log message', log_debug(), 'Zukunft\ZukunftCom\test\php\unit\system_tests->run');
        $t->assert('debug log message', log_debug('additional info'), 'additional info');

        $t->subheader($ts . 'def');
        $t->assert_true('word is a sandbox class', $lib->class_is_sandbox(word::class));
        $t->assert_true('a link with a user overlay table is a sandbox class', $lib->class_is_sandbox(component_link::class));
        $t->assert_false('user is not a sandbox class', $lib->class_is_sandbox(user::class));
        $t->assert('a class maps to its db table const', def::class_to_table(word::class), change_tables::WORD);
        $t->assert('a result class maps to its db table const', def::class_to_table(result::class), change_tables::RESULT);
        $t->assert('a view relation class maps to its db table const', def::class_to_table(view_relation::class), change_tables::VIEW_RELATION);
        $t->assert('a value sub-table class maps to its db table const', def::class_to_table(value_geo::class), change_tables::VALUE_GEO);
        $t->assert('a system table class maps to its db table const', def::class_to_table(sys_log::class), change_tables::SYS_LOG);
        $t->assert('a status table class maps to its db table const', def::class_to_table(user_status::class), change_tables::USER_STATUS);
        $t->assert('an unmapped class returns an empty db table', def::class_to_table(language_codes::class), '');
        $t->assert('a class name is translated via its db table', library::class_to_name_translated(word::class, language_codes::EN), 'Words');
        $t->assert('a class name is translated into German via its db table', library::class_to_name_translated(word::class, language_codes::DE), 'Wörter');
        $t->assert('an unmapped class falls back to the plain class name', library::class_to_name_translated(language_codes::class), 'language_codes');


        $t->subheader($ts . 'IP filter');

        /*
         * config
         */

        $t->subheader($ts . 'config');

        $test_name = 'get a system configuration value';
        $pod_url = $cfg->get_by([words::POD, words::URL]);
        $t->assert($test_name, $pod_url, POD_NAME);
        $test_name = 'use fallback value if configuration value is missing';
        $pod_url = $cfg->get_by([words::POD, word_names::TEST_ADD], POD_NAME);
        $t->assert($test_name, $pod_url, POD_NAME);



        /*
         * SQL creation tests (mainly to use the IDE check for the generated SQL statements)
         */


        $t->subheader($ts . 'user list loading sql');

        // check if the sql to load the complete list of all ... types is created as expected
        $sys_log_status = new sys_log_status_list();
        $t->assert_sql_all($sc, $sys_log_status);
        // the areas of the system times are loaded only to write a slow request
        $sys_tim_typ_lst = new system_time_type_list();
        $t->assert_sql_all($sc, $sys_tim_typ_lst);
        // the change fields are read from the table change_fields with the table of each field
        $cng_fld_lst = new change_field_list();
        $t->assert_sql_all($sc, $cng_fld_lst);

        // the table of a change log row is taken from the preloaded change field (docs/llm/architecture.md)
        $t->subheader($ts . 'change field table');
        $cng_fld_lst->load_dummy();
        $val_tbl_id = $sys->typ_lst->cng_tbl->id(change_tables::VALUE);
        $usr_val_tbl_id = $sys->typ_lst->cng_tbl->id(change_tables::VALUE_USR);
        $val_fld_id = $cng_fld_lst->id($val_tbl_id . change_fields::FLD_NUMERIC_VALUE);
        $usr_val_fld_id = $cng_fld_lst->id($usr_val_tbl_id . change_fields::FLD_NUMERIC_VALUE);
        $test_name = 'the change field of the number of a value names the table values';
        $t->assert($test_name, $cng_fld_lst->get($val_fld_id)?->tbl_id, $val_tbl_id);
        $test_name = '... and the change field of the number of a user value the table user_values';
        $t->assert($test_name, $cng_fld_lst->get($usr_val_fld_id)?->tbl_id, $usr_val_tbl_id);
        // the types cache json keeps the table of each change field
        $cac_fld_lst = new change_field_list();
        $cac_fld_lst->fill_from_api_rows($cng_fld_lst->api_json_array([], $msg), $msg);
        $test_name = 'the types cache json keeps the table of a change field';
        $t->assert($test_name, $cac_fld_lst->get($val_fld_id)?->tbl_id, $val_tbl_id);
        $test_name = '... also of a user table';
        $t->assert($test_name, $cac_fld_lst->get($usr_val_fld_id)?->tbl_id, $usr_val_tbl_id);
        // a change log row takes the table of its change field, also if the object has set the other table before,
        // e.g. change_log::load_by_field_row queries the user table last
        $chg_row = [
            change_log::FLD_ID => $t_log->chg_log_seq(),
            change_log::FLD_ACTION => $sys->typ_lst->cng_act->id(change_actions::UPDATE),
            change_value::FLD_FIELD_ID => $val_fld_id,
            change_log::FLD_TIME => new DateTime()->format(DateTimeInterface::ATOM),
            change::FLD_OLD_VALUE => null,
            change::FLD_NEW_VALUE => null,
            user_db::FLD_ID => $t->usr1->id(),
            user_db::FLD_NAME => $t->usr1->name()
        ];
        $chg_val = new change_values_prime($t->usr1);
        $chg_val->set_class(value::class, $msg, true);
        $chg_val->row_mapper($chg_row, $msg);
        $test_name = 'the change of the number of a standard value names the table values after a user table query';
        $t->assert($test_name, $chg_val->table_id, $val_tbl_id);
        $chg_row[change_value::FLD_FIELD_ID] = $usr_val_fld_id;
        $chg_usr_val = new change_values_prime($t->usr1);
        $chg_usr_val->set_class(value::class, $msg);
        $chg_usr_val->row_mapper($chg_row, $msg);
        $test_name = '... and the change of a user value the table user_values after a standard table query';
        $t->assert($test_name, $chg_usr_val->table_id, $usr_val_tbl_id);

        $t->subheader($ts . 'user message');

        $msg = new user_message($t->usr1);
        $test_name = 'message is translated';
        $msg->add_id(msg_id::CHECK);
        $t->assert($test_name, $msg->all_message_text(), msg_id::CHECK->value);

        // text() is the preferred reader (docs/llm/testing.md), so it must also show a message
        // that has been added without vars
        $test_name = 'a message added by its id only is shown by text';
        $t->assert($test_name, $msg->text(), msg_id::CHECK->value);

        // a message with vars is the more specific one, so it stays the main message
        $test_name = 'a message with vars is the main message';
        $msg->add(msg_id::ID_AND_NAME_MISSING, []);
        $t->assert($test_name, $msg->text(), msg_id::ID_AND_NAME_MISSING->value);

        // an empty message says nothing instead of an internal position text
        $test_name = 'an empty message has no text';
        $empty_msg = new user_message($t->usr1); // a message that has nothing to say
        $t->assert($test_name, $empty_msg->text(), '');

        // a report of several message parts joins them with a separator and never repeats a
        // part (a doubled part like 'donedone' has hidden the reset db fail message)
        $two_msg = new user_message($t->usr1); // a message of this positive report test block
        $two_msg->add_info_id(msg_id::DONE);
        $two_msg->add_info_with_vars(msg_id::IMPORT_DONE, [msg_id::VAR_SUMMARY => '2 words']);
        $all_text = $two_msg->all_message_text();
        $test_name = 'a report with an id and a var message shows the id part once';
        $t->assert($test_name, substr_count($all_text, msg_id::DONE->value), 1);
        $test_name = '... and also the var message';
        $t->assert_text_contains($test_name, $all_text, '2 words imported');
        // an info message must never set the message to not ok
        $test_name = 'info messages keep the message ok';
        $t->assert_true($test_name, $two_msg->is_ok());

        $test_name = 'an info without id adds no text';
        $no_id_msg = new user_message($t->usr1);
        $no_id_msg->add_info_id(null);
        $t->assert($test_name, $no_id_msg->all_message_text(), '');


        $t->subheader($ts . 'system config sql');

        $db_con->db_type = sql_db::POSTGRES;
        $sys_cfg = new config();
        $created_sql = $sys_cfg->get_sql($db_con, config::VERSION_DB)->sql;
        $expected_sql = $t->file('db/system/cfg_get.sql');
        $t->assert('config->get_sql', $lib->trim($created_sql), $lib->trim($expected_sql));

        $db_con->db_type = sql_db::MYSQL;
        $created_sql = $sys_cfg->get_sql($db_con, config::VERSION_DB)->sql;
        $expected_sql = $t->file('db/system/cfg_get_mysql.sql');
        $t->assert('config->get_sql for MySQL', $lib->trim($created_sql), $lib->trim($expected_sql));

        $test_name = 'sql type unit tests';
        $val_typ = sql_type::INSERT;
        $t->assert_false($test_name, $val_typ->is_val_type());
        $t->assert_true($test_name, $val_typ->is_sql_change());
        $val_typ = sql_type::NUMERIC;
        $t->assert_true($test_name, $val_typ->is_val_type());
        $t->assert_false($test_name, $val_typ->is_sql_change());
        $val_typ = sql_type::LOG;
        $t->assert_false($test_name, $val_typ->is_val_type());
        $t->assert_false($test_name, $val_typ->is_sql_change());

        /*
         * these tests are probably not needed because not problem is expected
         * activate if nevertheless an issue occurs
        $system_users = new user_list();
        $t->assert_sql_all($db_con, $system_users);
        $sys->typ_lst->usr_pro = new user_profile_list();
        $t->assert_sql_all($db_con, $sys->typ_lst->usr_pro);
        $sys->typ_lst->phr_typ = new phrase_types(true);
        $t->assert_sql_all($db_con, $sys->typ_lst->phr_typ);
        $sys->typ_lst->frm_typ = new formula_type_list();
        $t->assert_sql_all($db_con, $sys->typ_lst->frm_typ);
        $sys->typ_lst->frm_lnk_typ = new formula_link_type_list();
        $t->assert_sql_all($db_con, $sys->typ_lst->frm_lnk_typ);
        $sys->typ_lst->elm_typ = new element_type_list();
        $t->assert_sql_all($db_con, $sys->typ_lst->elm_typ);
        $sys->typ_lst->msk_typ = new view_type_list();
        $t->assert_sql_all($db_con, $sys->typ_lst->msk_typ);
        $sys->typ_lst->cmp_typ = new component_type_list();
        $t->assert_sql_all($db_con, $sys->typ_lst->cmp_typ);
        $sys->typ_lst->ref_typ = new ref_type_list();
        $t->assert_sql_all($db_con, $sys->typ_lst->ref_typ);
        $sys->typ_lst->shr_typ = new share_type_list();
        $t->assert_sql_all($db_con, $sys->typ_lst->shr_typ);
        $sys->typ_lst->ptc_typ = new protection_type_list();
        $t->assert_sql_all($db_con, $sys->typ_lst->ptc_typ);
        $job_typ_cac = new job_type_list();
        $t->assert_sql_all($db_con, $job_typ_cac);
        $cng_tbl_cac = new change_table_list();
        $t->assert_sql_all($db_con, $cng_tbl_cac);
        $cng_fld_cac = new change_field_list();
        $t->assert_sql_all($db_con, $cng_fld_cac);
         */


        /*
         * system consistency SQL creation tests
         */

        $t->subheader($ts . 'system consistency');


        // sql to check the system consistency
        $db_con->set_class(formula::class);
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $db_con->missing_owner_sql();
        $expected_sql = $t->file('db/system/missing_owner_by_formula.sql');
        $t->assert('system_consistency->missing_owner_sql by formula', $lib->trim($qp->sql), $lib->trim($expected_sql));

        // ... and check if the prepared sql name is unique
        $result = false;
        $sql_name = 'missing_owner_by_formula.sql';
        if (!in_array($qp->name, $t->unique_sql_names)) {
            $result = true;
            $t->unique_sql_names[] = $sql_name;
        }
        $t->assert_true('system_consistency->missing_owner_sql by formula', $result);

        // ... and the same for MySQL by replication the SQL builder statements
        $db_con->db_type = sql_db::MYSQL;
        $qp = $db_con->missing_owner_sql();
        $expected_sql = $t->file('db/system/missing_owner_by_formula_mysql.sql');
        $t->assert('sys_log->load_sql by id for MySQL', $lib->trim($qp->sql), $lib->trim($expected_sql));

        /*
         * database upgrade SQL creation tests
         */

        $t->subheader($ts . 'database upgrade');

        // sql to load by id
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $db_con->remove_prefix_sql($lib->class_to_name(verb::class), 'code_id');
        $expected_sql = $t->file('db/system/remove_prefix_by_verb_code_id.sql');
        $t->assert('database_upgrade->remove_prefix of verb code_id', $lib->trim($qp->sql), $lib->trim($expected_sql));

        // ... and check if the prepared sql name is unique
        if (!in_array($qp->name, $t->unique_sql_names)) {
            $result = true;
            $t->unique_sql_names[] = $sql_name;
        }
        $t->assert_true('database_upgrade->remove_prefix of verb code_id name', $result);

        // ... and the same for MySQL by replication the SQL builder statements
        $db_con->db_type = sql_db::MYSQL;
        $qp = $db_con->remove_prefix_sql($lib->class_to_name(verb::class), 'code_id');
        $expected_sql = $t->file('db/system/remove_prefix_by_verb_code_id_mysql.sql');
        $t->assert('database_upgrade->remove_prefix of verb code_id for MySQL', $lib->trim($qp->sql), $lib->trim($expected_sql));


        /*
         * list
         */

        $t->subheader($ts . 'list db read');

        $test_name = 'list db read';

        $t->subheader($ts . 'list db write');

        $msg->reset();
        $msg_ui = new user_message_ui();
        $test_name = 'database delete calls based on element list';
        $sc = $db_con->sql_creator();
        $elm_lst = $t_frm->element_list();
        $del_calls = $elm_lst->sql_delete_call_with_par($sc, $msg);
        $target = 'element_delete_log: "DELETE FROM elements  WHERE element_id = ?;" with the parameters (1)';
        $t->assert($test_name, $del_calls->dsp_id(), $target);


        /*
         * system log SQL creation tests
         */

        $t->subheader($ts . 'system log list');

        $log_lst = new sys_log_list();
        $log_lst->set_user($t->usr1);

        // sql to load all
        $db_con->db_type = sql_db::POSTGRES;
        $log_lst->dsp_type = sys_log_list::DSP_ALL;
        $created_sql = $log_lst->load_sql($db_con)->sql;
        $expected_sql = $t->file('db/sys_log/sys_log_list.sql');
        $t->assert('sys_log_list->load_sql by id', $lib->trim($created_sql), $lib->trim($expected_sql));

        // ... and check if the prepared sql name is unique
        $result = false;
        $sql_name = $log_lst->load_sql($db_con)->name;
        if (!in_array($sql_name, $t->unique_sql_names)) {
            $result = true;
            $t->unique_sql_names[] = $sql_name;
        }
        $t->assert_true('sys_log_list->load_sql all', $result);

        // ... and the same for MySQL by replication the SQL builder statements
        $db_con->db_type = sql_db::MYSQL;
        $created_sql = $log_lst->load_sql($db_con)->sql;
        $expected_sql = $t->file('db/sys_log/sys_log_list_mysql.sql');
        $t->assert('sys_log_list->load_sql by id for MySQL', $lib->trim($created_sql), $lib->trim($expected_sql));

        $t->subheader($ts . 'api message check');

        // the error answer of controller::get_response has no header, but its text for the user e.g. for config::load
        $test_name = 'the error answer of an api without header gives its text to the caller';
        $ctrl = new controller();
        $err_body = $ctrl->check_api_msg([json_fields::MSG => self::TV_API_ERROR]);
        $err_txt = $err_body[json_fields::MSG] ?? '';
        $t->assert($test_name, $err_txt, self::TV_API_ERROR);
        // negative: the body of an answer with header is the part of the body key, not the complete answer
        $test_name = '... but of an answer with header only its body';
        $ok_body = $ctrl->check_api_msg([json_fields::BODY => [json_fields::MSG => self::TV_API_ERROR]], json_fields::BODY);
        $ok_txt = $ok_body[json_fields::MSG] ?? '';
        $t->assert($test_name, $ok_txt, self::TV_API_ERROR);
        // the answer of a saved change has only the id and no header (controller::curl_response)
        $test_name = 'the id answer of a saved change has no header by design';
        $id_ans = [json_fields::API_TIME => [], url_var::ID => self::TV_API_ID];
        $t->assert($test_name, $ctrl->is_answer_without_header($id_ans), true);
        $test_name = '... and gives the id to the caller';
        $id_body = $ctrl->check_api_msg($id_ans);
        $t->assert($test_name, $id_body[url_var::ID] ?? 0, self::TV_API_ID);
        $test_name = '... like the error answer';
        $t->assert($test_name, $ctrl->is_answer_without_header([json_fields::MSG => self::TV_API_ERROR]), true);
        // the answer of an object api e.g. the triple of an id is the object without header
        $test_name = 'the object of an object api has no header by design';
        $obj_ans = [url_var::ID => self::TV_API_ID, json_fields::NAME => self::TV_API_ERROR];
        $t->assert($test_name, $ctrl->is_answer_without_header($obj_ans), true);
        // the answer of a value list with each phrase once e.g. a paged list with next_page
        $test_name = '... and the value list with each phrase once';
        $phr_ans = [json_fields::PHRASES => [], json_fields::NEXT_PAGE => true];
        $t->assert($test_name, $ctrl->is_answer_without_header($phr_ans), true);
        // negative: an answer without id, list, message or phrases needs a header, so its missing header is still reported
        $test_name = '... but not an answer without an id';
        $name_ans = [json_fields::NAME => self::TV_API_ERROR];
        $t->assert($test_name, $ctrl->is_answer_without_header($name_ans), false);
        // a list api e.g. wordList answers with a json list of the objects without header
        $test_name = 'the json list of a list api has no header by design';
        $lst_ans = [[url_var::ID => self::TV_API_ID, json_fields::NAME => self::TV_API_ERROR]];
        $t->assert($test_name, $ctrl->is_answer_without_header($lst_ans), true);
        $test_name = '... and gives the list to the caller';
        $t->assert($test_name, $ctrl->check_api_msg($lst_ans), $lst_ans);
        $test_name = '... also if the list is empty';
        $t->assert($test_name, $ctrl->is_answer_without_header([]), true);
        // negative: the fields of an object without header are named in the warning, so the api can be found
        $test_name = 'the warning about a missing header names the fields of the answer';
        $t->assert_text_contains($test_name, $ctrl->header_missing_text($name_ans), json_fields::NAME);

        /*
         * system log frontend API tests
         */

        $t->subheader($ts . 'system log frontend API');

        $t_sys = new test_sys_log($t);
        $log = $t_sys->sys_log();
        $api_msg = $log->api_json();
        $msg = new user_message_ui();
        $log_ui = new sys_log_ui($api_msg);
        $created = $log_ui->api_json($msg_ui);
        $expected = file_get_contents(test_files::SYS_LOG);
        $t->assert('sys_log_dsp->get_json (file ' . test_files::SYS_LOG . ')', $lib->trim_json($created), $lib->trim_json($expected));

        // html code for the system log entry for normal users
        $created = $log_ui->display();
        $expected = file_get_contents(test_files::SYS_LOG_HTML);
        $t->assert('sys_log_dsp->get_json (file ' . test_files::SYS_LOG_HTML . ')', $lib->trim_html($created), $lib->trim_html($expected));

        // ... and the same for admin users
        $usr_sys_ui = new user($t->usr_system->api_json());
        $created = $log_ui->display_admin($usr_sys_ui);
        $expected = file_get_contents(test_files::SYS_LOG_ADMIN);
        $t->assert('sys_log_dsp->get_json (file ' . test_files::SYS_LOG_ADMIN . ')', $lib->trim_html($created), $lib->trim_html($expected));

        // create a second system log entry to create a list
        $log2 = $t_sys->sys_log_filled();

        $log_lst = new sys_log_list();
        $log_lst->add($log);
        $log_lst->add($log2);

        $msg_ui = new user_message_ui();
        $log_lst_ui = new sys_log_list_ui();
        $log_lst_ui->set_from_json($log_lst->api_json(), $msg_ui);
        $usr1_ui = new user($t->usr1->api_json());
        $created = $log_lst_ui->api_json([api_types::HEADER], $msg_ui, $usr1_ui);
        $expected = file_get_contents(test_files::SYS_LOG_LIST_TEST);
        $created = json_encode($t->json_remove_volatile(json_decode($created, true)));
        $t->assert('sys_log_list_dsp->get_json (file ' . test_files::SYS_LOG_LIST_TEST . ')', $lib->trim_json($created), $lib->trim_json($expected));

        $created = $log_lst_ui->get_html($msg, $usr1_ui);
        $test_name = 'sys_log_list_dsp->display (file ' . test_files::SYS_LOG_LIST_HTML . ')';
        $result = $t->assert_file($test_name, $created, test_files::SYS_LOG_LIST_HTML, test_files::HTML);

        $created = $log_lst_ui->get_html_page($msg, $usr1_ui);
        $test_name = 'sys_log_list_dsp->display (file ' . test_files::SYS_LOG_LIST_PAGE . ')';
        $result = $t->assert_file($test_name, $created, test_files::SYS_LOG_LIST_PAGE, test_files::HTML);

    }

}