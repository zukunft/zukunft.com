<?php

/*

    /test/php/unit_write/a_selected_test.php - temp test code to run a selection of tests
    ----------------------------------------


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

namespace Zukunft\ZukunftCom\test\php\unit_write;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

// the frontend first, because it loads the web classes in an order that defines a parent class
// before its child; entered later e.g. via test_db_load -> test_api -> change_log_list, the web
// sandbox_list_named is still being included when component_list extends it (fatal)
include_once paths::WEB . 'frontend.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL . 'application.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_HELPER . 'db_cache.php';
include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::MODEL_IMPORT . 'import_file.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SERVICE . 'export' . DIRECTORY_SEPARATOR . 'json_io.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED . 'library.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::CREATE . 'test_db_load.php';
include_once test_paths::CREATE . 'unit_env.php';
include_once test_paths::UNIT . 'coding_rule_tests.php';
include_once test_paths::UNIT . 'formula_tests.php';
include_once test_paths::UNIT . 'formula_list_tests.php';
include_once test_paths::UNIT . 'pod_check_tests.php';
include_once test_paths::UNIT . 'status_mail_tests.php';
include_once test_paths::UNIT . 'test_processes_tests.php';
include_once test_paths::UNIT . 'phpunit_tests.php';
include_once test_paths::UNIT . 'result_list_tests.php';
include_once test_paths::UNIT . 'triple_tests.php';
include_once test_paths::UNIT . 'user_tests.php';
include_once test_paths::UNIT . 'word_tests.php';
include_once test_paths::UNIT . 'wikipedia_tests.php';
include_once test_paths::UNIT_READ . 'phrase_data_read_tests.php';
include_once test_paths::UNIT_READ . 'result_list_read_tests.php';
include_once test_paths::UNIT_READ . 'sql_db_read_tests.php';
include_once test_paths::UNIT_READ . 'triple_list_read_tests.php';
include_once test_paths::UNIT_READ . 'value_read_tests.php';
include_once test_paths::UNIT_READ . 'word_list_read_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'word_url_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'ref_url_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'login_url_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'verb_url_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'formula_url_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'triple_url_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'source_url_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'view_url_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'component_url_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'value_url_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'signup_url_tests.php';
include_once test_paths::UNIT_WRITE . 'horizontal_write_tests.php';
include_once test_paths::UNIT_WRITE . 'all_unit_write_tests.php';
include_once test_paths::UNIT_WRITE . 'value_by_id_write_tests.php';
include_once test_paths::UNIT_WRITE . 'update_put_write_tests.php';
include_once test_paths::UNIT_WRITE_WORKFLOW . 'word_write_url_tests.php';
include_once test_paths::UNIT_WRITE_WORKFLOW . 'triple_write_url_tests.php';
include_once test_paths::UNIT_WRITE_WORKFLOW . 'formula_write_url_tests.php';
include_once test_paths::UNIT_WRITE_WORKFLOW . 'source_write_url_tests.php';
include_once test_paths::UNIT_WRITE_WORKFLOW . 'value_write_url_tests.php';
include_once test_paths::UNIT_WRITE_WORKFLOW . 'ref_write_url_tests.php';
include_once test_paths::UNIT_WRITE_WORKFLOW . 'verb_write_url_tests.php';
include_once test_paths::UNIT_WRITE_WORKFLOW . 'signup_write_url_tests.php';
include_once test_paths::UNIT_UI . 'base_ui_tests.php';
include_once test_paths::UNIT_UI . 'change_log_ui_tests.php';
include_once test_paths::UNIT_UI . 'horizontal_ui_tests.php';
include_once test_paths::UNIT_UI . 'job_ui_tests.php';
include_once test_paths::UNIT_UI . 'reference_ui_tests.php';
include_once test_paths::UNIT_UI . 'component_ui_tests.php';
include_once test_paths::UNIT_UI . 'config_tree_ui_tests.php';
include_once test_paths::UNIT_UI . 'wikidata_import_ui_tests.php';
include_once test_paths::UNIT_UI . 'language_ui_tests.php';
include_once test_paths::UNIT_UI . 'localhost_ui_tests.php';
include_once test_paths::UNIT_UI . 'number_format_ui_tests.php';
include_once test_paths::UNIT_UI . 'phrase_data_ui_tests.php';
include_once test_paths::UNIT_UI . 'phrase_ui_tests.php';
include_once test_paths::UNIT_UI . 'phrase_list_ui_tests.php';
include_once test_paths::UNIT_UI . 'result_ui_tests.php';
include_once test_paths::UNIT_UI . 'source_ui_tests.php';
include_once test_paths::UNIT_UI . 'start_page_ui_tests.php';
include_once test_paths::UNIT_UI . 'start_ui_tests.php';
include_once test_paths::UNIT_UI . 'system_view_ui_tests.php';
include_once test_paths::UNIT_UI . 'triple_ui_tests.php';
include_once test_paths::UNIT_UI . 'triple_list_ui_tests.php';
include_once test_paths::UNIT_UI . 'use_case_ui_tests.php';
include_once test_paths::UNIT_UI . 'user_ui_tests.php';
include_once test_paths::UNIT_UI . 'value_list_ui_tests.php';
include_once test_paths::UNIT_UI . 'value_ui_tests.php';
include_once test_paths::UNIT_UI . 'verb_ui_tests.php';
include_once test_paths::UNIT_UI . 'view_ui_tests.php';
include_once test_paths::UNIT_UI . 'word_ui_tests.php';
include_once test_paths::UTILS . 'test_cleanup.php';
include_once test_paths::UTILS . 'test_lib.php';

use Zukunft\ZukunftCom\main\php\cfg\application;
use Zukunft\ZukunftCom\main\php\cfg\const\files as cfg_files;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\import\import_file;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message as user_message_cfg;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\web\helper\config as config_ui;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\unit_env;
use Zukunft\ZukunftCom\test\php\unit\all_unit_tests;
use Zukunft\ZukunftCom\test\php\unit\base_object_tests;
use Zukunft\ZukunftCom\test\php\unit\change_log_tests;
use Zukunft\ZukunftCom\test\php\unit\coding_rule_tests;
use Zukunft\ZukunftCom\test\php\unit\config_tests;
use Zukunft\ZukunftCom\test\php\unit\component_link_list_tests;
use Zukunft\ZukunftCom\test\php\unit\component_link_tests;
use Zukunft\ZukunftCom\test\php\unit\component_list_tests;
use Zukunft\ZukunftCom\test\php\unit\component_tests;
use Zukunft\ZukunftCom\test\php\unit\db_cache_tests;
use Zukunft\ZukunftCom\test\php\unit\element_list_tests;
use Zukunft\ZukunftCom\test\php\unit\element_tests;
use Zukunft\ZukunftCom\test\php\unit\expression_tests;
use Zukunft\ZukunftCom\test\php\unit\figure_list_tests;
use Zukunft\ZukunftCom\test\php\unit\figure_tests;
use Zukunft\ZukunftCom\test\php\unit\formula_calc_tests;
use Zukunft\ZukunftCom\test\php\unit\formula_link_tests;
use Zukunft\ZukunftCom\test\php\unit\formula_tests;
use Zukunft\ZukunftCom\test\php\unit\formula_list_tests;
use Zukunft\ZukunftCom\test\php\unit\group_list_tests;
use Zukunft\ZukunftCom\test\php\unit\group_tests;
use Zukunft\ZukunftCom\test\php\unit\horizontal_tests;
use Zukunft\ZukunftCom\test\php\unit\import_tests;
use Zukunft\ZukunftCom\test\php\unit\ip_range_tests;
use Zukunft\ZukunftCom\test\php\unit\job_tests;
use Zukunft\ZukunftCom\test\php\unit\lib_tests;
use Zukunft\ZukunftCom\test\php\unit\math_tests;
use Zukunft\ZukunftCom\test\php\unit\phrase_list_tests;
use Zukunft\ZukunftCom\test\php\unit\phrase_tests;
use Zukunft\ZukunftCom\test\php\unit\ref_tests;
use Zukunft\ZukunftCom\test\php\unit\result_list_tests;
use Zukunft\ZukunftCom\test\php\unit\result_tests;
use Zukunft\ZukunftCom\test\php\unit\source_list_tests;
use Zukunft\ZukunftCom\test\php\unit\source_tests;
use Zukunft\ZukunftCom\test\php\unit\sql_tests;
use Zukunft\ZukunftCom\test\php\unit\status_mail_tests;
use Zukunft\ZukunftCom\test\php\unit\sys_log_tests;
use Zukunft\ZukunftCom\test\php\unit\system_tests;
use Zukunft\ZukunftCom\test\php\unit\pinned_pages_tests;
use Zukunft\ZukunftCom\test\php\unit\install_steps_tests;
use Zukunft\ZukunftCom\test\php\unit\server_admin_tests;
use Zukunft\ZukunftCom\test\php\unit\pod_check_tests;
use Zukunft\ZukunftCom\test\php\unit\test_processes_tests;
use Zukunft\ZukunftCom\test\php\unit\phpunit_tests;
use Zukunft\ZukunftCom\test\php\unit\term_list_tests;
use Zukunft\ZukunftCom\test\php\unit\term_tests;
use Zukunft\ZukunftCom\test\php\unit\term_view_tests;
use Zukunft\ZukunftCom\test\php\unit\triple_list_tests;
use Zukunft\ZukunftCom\test\php\unit\triple_tests;
use Zukunft\ZukunftCom\test\php\unit\type_tests;
use Zukunft\ZukunftCom\test\php\unit\user_list_tests;
use Zukunft\ZukunftCom\test\php\unit\sandbox_tests;
use Zukunft\ZukunftCom\test\php\unit\language_tests;
use Zukunft\ZukunftCom\test\php\unit\db_setup_tests;
use Zukunft\ZukunftCom\test\php\unit\user_tests;
use Zukunft\ZukunftCom\test\php\unit\wikidata_tests;
use Zukunft\ZukunftCom\test\php\unit\wikipedia_tests;
use Zukunft\ZukunftCom\test\php\unit\value_list_tests;
use Zukunft\ZukunftCom\test\php\unit\value_tests;
use Zukunft\ZukunftCom\test\php\unit\verb_tests;
use Zukunft\ZukunftCom\test\php\unit\view_list_tests;
use Zukunft\ZukunftCom\test\php\unit\view_tests;
use Zukunft\ZukunftCom\test\php\unit\word_list_tests;
use Zukunft\ZukunftCom\test\php\unit\word_tests;
use Zukunft\ZukunftCom\test\php\unit_api\api_tests;
use Zukunft\ZukunftCom\test\php\unit_read\change_log_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\component_list_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\component_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\element_group_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\element_list_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\formula_list_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\formula_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\group_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\job_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\sql_db_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\language_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\phrase_data_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\phrase_list_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\phrase_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\ref_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\result_list_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\source_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\sys_log_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\system_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\system_views_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\term_list_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\term_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\triple_list_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\triple_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\wikidata_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\user_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\value_list_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\value_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\verb_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\view_list_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\view_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\word_list_read_tests;
use Zukunft\ZukunftCom\test\php\unit_read\word_read_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\base_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\change_log_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\horizontal_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\job_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\reference_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\component_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\config_tree_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\wikidata_import_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\language_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\localhost_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\number_format_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\phrase_data_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\phrase_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\phrase_list_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\result_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\source_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\start_page_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\start_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\system_view_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\triple_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\triple_list_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\use_case_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\user_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\value_list_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\value_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\verb_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\view_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_ui\word_ui_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\component_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\formula_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\login_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\ref_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\signup_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\source_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\triple_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\value_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\verb_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\view_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\word_url_tests;
use Zukunft\ZukunftCom\test\php\unit_write_workflow\ref_write_url_tests;
use Zukunft\ZukunftCom\test\php\unit_write_workflow\signup_write_url_tests;
use Zukunft\ZukunftCom\test\php\unit_write_workflow\source_write_url_tests;
use Zukunft\ZukunftCom\test\php\unit_write_workflow\triple_write_url_tests;
use Zukunft\ZukunftCom\test\php\unit_write_workflow\value_write_url_tests;
use Zukunft\ZukunftCom\test\php\unit_write_workflow\verb_write_url_tests;
use Zukunft\ZukunftCom\test\php\unit_write_workflow\word_write_url_tests;
use Zukunft\ZukunftCom\test\php\utils\test_lib;

class a_selected_test extends all_unit_tests
{

    // the system data files with code ids to load again before SELECTED_IMPORT_FILES, imported
    // as the system user like the db setup does, e.g. the calculator keywords of a use case page
    const array SELECTED_SYSTEM_IMPORT_FILES = [
        //cfg_files::CALCULATOR_KEYWORDS_FILE,
    ];

    // the files of cfg_files::SYSTEM_DATA_FILES to load again exactly like the db setup does (import_file::import_system_data):
    // as the system user and filling only empty fields, because a later file of the list repeats a word of an earlier one
    // with another description e.g. "default" of base_phrases.json in solution_prio.json, which must not overwrite it
    const array SELECTED_SYSTEM_DATA_FILES = [
        // the home files of population and price, which have the wikidata properties P1082 and P2284 as references
        // since step 3 of the wikidata import, so that ref_read_tests finds them without a new db setup
        //cfg_files::START_PAGE_DATA_FILE,
        //cfg_files::CURRENCY,
        // the currency pairs of step 4 of the wikidata import e.g. "EUR per USD", so that triple_read_tests finds them
        //cfg_files::CURRENCIES,
    ];

    // the import json files to load for a fast single-file debugging cycle
    // comment out the entries that are not needed to import just one file at a time
    const array SELECTED_IMPORT_FILES = [
        // the use case is user data, so it is imported as the normal test user usr1 like the db setup does
        //cfg_files::PV_LIFETIME_BALANCE_FILE,
        // the security value 40 and 0.3 threshold of the NPP vote and the security value of its presets
        //cfg_files::NPP_CH_VOTE_FILE,
        //cfg_files::PORTFOLIO_SPLIT_CALCULATOR_FILE,
        //test_files::IMPORT_PRO_CONTRA_NPP_CH,
        //test_files::IMPORT_PRO_CONTRA_NPP_CH_REPUBLIC,
        //test_files::IMPORT_COSTS_ELECTRICITY_WIKI_EN,
        //test_files::IMPORT_COSTS_ELECTRICITY_WIKI_DE,
        //files::EDUCATION_FILE,
        //files::POVERTY_FILE,
        //files::HEALTH_FILE,
        //files::POPULATION_FILE,
        //files::POPULISM_FILE,
        //files::GLOBAL_WARMING_FILE,
        //files::GDP_FILE,
        //files::ZURICH_FILE,
        //files::MESSAGE_PATH . files::TIME_FILE,
        //files::MESSAGE_PATH . files::BASE_VIEWS_FILE,
        //files::MESSAGE_PATH . files::START_PAGE_DATA_FILE,
        //files::MESSAGE_PATH . files::COMPANY_FILE,
        //files::MESSAGE_PATH . files::COUNTRY_FILE,
        //files::IMPORT_COUNTRY_ISO,
        //files::IMPORT_WIND_INVESTMENT,
    ];

    // true to import the data of the start page again before its snapshot is checked
    const bool SELECTED_START_PAGE_IMPORT = false;

    // true to check and rebuild the start page snapshot
    // views_by_id/start_page/1_start_page_details.html, which localhost_ui_tests fetches from the pod
    const bool SELECTED_START_PAGE = false;

    /**
     * the data files of the start page in the import order of the db setup (sql_db):
     * the problem and solution keywords, the problem files of the ranking rows with their reasons and
     * solutions, the main reasons and the charts; all imported as the system user like the db setup does
     * @return array the json file names with the full path
     */
    private function start_page_import_files(): array
    {
        $result = [cfg_files::MESSAGE_PATH . cfg_files::START_PAGE_DATA_FILE];
        foreach (cfg_files::SAMPLE_VIEW_DATA_FILES as $filename) {
            if (str_starts_with($filename, cfg_files::DATA_START_PAGE_PATH)) {
                $result[] = $filename;
            }
        }
        $result[] = cfg_files::PROBLEM_MAIN_REASONS_FILE;
        $result[] = cfg_files::START_PAGE_CHARTS_FILE;
        return $result;
    }

    /**
     * run some manual selected tests for faster debugging
     */
    function run(): void
    {

        global $db_con;

        // init
        $tl = new test_lib();
        $t_db = new test_db_load($this);
        $u_env = new unit_env();
        $msg_ui = new user_message();

        // start the test section (ts)
        $ts = 'db write job ';
        $this->header($ts);

        /*
         * unit testing - prepare
         */

        // remember the global var for restore after the unit tests
        $global_db_con = $db_con;

        // prepare for unit testing
        $db_con = $tl->unit_test_db_con();
        $this->users_for_unit_tests();
        // set the system user like all_unit_tests->set_users does for the full test suite,
        // because e.g. the delete sql creation tests are done with the system user
        $this->usr_system = $this->user_system();
        $tl->ui_test_cache($this->usr_dev, $this, $msg_ui);
        $u_env->init_unit_tests($this->usr1);
        $this->step('unit test env prepared');

        /*
         * unit testing - without users
         */

        // run the selected unit tests in the order of all_unit_tests::run_unit
        // the frontend with the dummy type cache that all_tests::run_all_tests hands over e.g. to word_tests
        $ui_unit = new frontend('unit tests');
        $ui_unit->load_dummy_cache_from_test_resources($msg_ui, file_get_contents(test_files::TYPE_LISTS_CACHE));
        // the sql formatter keeps the statement after two table headers out of the comment (result_index_mysql.sql)
        // and the markdown of a page keeps the space between two links e.g. of the unit CO2-eq kg
        // and the type list cache of the ui tests keeps the usage and the ref text, which the compare leaves out
        //new lib_tests()->run($this);
        // the calculator keeps 15 digits of a number e.g. the excess wealth of the wealth cap calculator
        //new math_tests()->run($this);
        // the error answer of an api without header is its body for the caller (task 9)
        new system_tests()->run($this);
        // the delete, user, verb and element speeds and the max levels of config.yaml (task 9)
        //new config_tests()->run($this);
        // only an admin or the system saves an ip range, also by the import (security finding 3)
        //new ip_range_tests()->run($this);
        // every translation file has a text for every message e.g. the refused database reset
        // and the coverage report with the PHPUnit tests
        new coding_rule_tests()->run($this);
        // a page cut by the time limit of the pod does not replace the snapshot of the complete page
        // and the last loading step of a cut page names where the pod has stopped (log 2026-12-18_npp_page_loading.md)
        //new coding_rule_tests()->html_cut_page_tests($this);
        //new change_link_validation_tests()->run($this);
        // a database reset only in dev and no setup outside dev of a database that has tables
        // and the tests that write test rows only once on a test or prod pod
        //new sql_tests()->run($this);
        // a warning is written to the sys_log, the reset of the sys_log throttle keeps its file, a throttle file
        // that cannot be written is noted once per time window in the text error log and a text error log that cannot
        // be written in the log of php; the status line of a slow api call names the last data step and sql;
        // a message that differs only at its end is not repeated;
        // the progress line of the test log names the sql that runs and its first parameters
        // and a cache file that is a link is not written (security finding 8)
        //new sys_log_tests()->run($this);
        // the write of the static pages of the pinned views and the removal of the outdated ones
        //new pinned_pages_tests()->run($this);
        // the ansible role and install.sh run the same scripts, ending with the check of the installed pod and its pages
        // and the role writes the pages of the pinned views in every initial install
        // and the copy of the prod database to test and the rules of the web application firewall
        // and only the process of the tests gets the password of the admin for the login of the web tests
        // and the role and install.sh keep the pod awake while a test script runs (install of 2027-01-02)
        new install_steps_tests()->run($this);
        // the server admin page and its script, which refuses the write of the pinned pages during a maintenance
        //new server_admin_tests()->run($this);
        // the check of one answer of a page and the pages that bin/pod_check.php calls, the admin views with the
        // title of the start view, and the request that the web application firewall must refuse
        //new pod_check_tests()->run($this);
        // the results of the test groups that run beside the unit tests and the view tests of each group
        // and the timeout limit times the parallel groups
        // and the detail of a calculator step in the progress line, built only if the line is written
        //new test_processes_tests()->run($this);
        // the PHPUnit tests within test.php, so that they count in docs/code_test_coverage.md
        // and the exchange rates, the images and the invalid texts of a pdf report
        new phpunit_tests()->run($this);
        // the language in changes_norm and changes_big (group translation wave 1)
        // and a change of another author without a warning that the user ids do not match
        // and the delete of a link with another statement name than the add
        //new change_log_tests()->run($this);
        // the row_id of a job as text
        // and the normal test user with the email profile of users.json (log 2026-12-22_import_menu.md)
        //new job_tests()->run($this);
        // the daily status report and the mail at critical events without sending a mail
        //new status_mail_tests()->run($this);
        //new pod_tests()->run($this);
        // the delete of a user by can_change, the activation key of an import and the critical fields of an edit
        // and the data user of the api only by the pod secret (security findings 3, 7, 12 and 15)
        // and the normal test user with the email profile of users.json (log 2026-12-22_import_menu.md)
        //new user_tests()->run($this);
        //new user_list_tests()->run($this);
        // the backend update of a text id object
        //new base_object_tests()->run($this);
        // the translation code of sandbox moved to sandbox_translation (group translation wave 1)
        // and a sandbox row of another owner without a warning that the user ids do not match
        //new sandbox_tests()->run($this);
        // the word of a formula is no other object with the translated name of the formula (T2 follow-up)
        //new language_tests()->run($this);
        // the delete sql as a prepared call of this and the next activated unit tests (security finding 2)
        //new type_tests()->run($this);
        //new db_cache_tests()->run($this);
        //new horizontal_tests()->run($this);
        //new permission_tests()->run($this);
        // the explanation of the start view by the description of its pinned view; the closed warning of a blocked link (task 9)
        // and the view of a url by its code id for the block of an ip user
        // and the button of the signup, activation and password reset
        //new system_view_ui_tests()->run($this);
        // the sql of a name in a language with IS TRUE before the sub-select of the translations (L4d follow-up 3)
        //new word_tests()->run($this, $ui_unit->dto->typ_lst_cache);
        // each word of an update written once, also without any sql function in the database;
        // the same user as another object is the user of the list (log 2026-12-18_npp_page_loading.md)
        //new word_list_tests()->run($this);
        // the normal test user with the email profile of users.json (log 2026-12-22_import_menu.md)
        //new verb_tests()->run($this);
        // a unit triple without from phrase is loaded with its to phrase
        // and the add form without a from phrase writes no warning
        // and the normal test user with the email profile of users.json (log 2026-12-22_import_menu.md)
        // and a list in the url is no from phrase, no to phrase and no plural
        //new triple_tests()->run($this);
        // a triple with the link of another triple and another name, also if the other triple is added after the first check
        // and the usage check of a delete counts also the triples that the user has excluded (security finding 16)
        //new triple_list_tests()->run($this);
        //new phrase_tests()->run($this);
        // the selection by type of a triple that is known by its id, name and type only
        // and the phrases that the add view asks for or offers for a new global problem
        // and the phrases of a list selected by their ids
        //new phrase_list_tests()->run($this);
        // the name and the description of a group in every language (group translation wave 1)
        // and the standard row of a group with its description;
        // one pattern of several phrases finds a group id with any of them
        //new group_tests()->run($this);
        //new group_list_tests()->run($this);
        //new term_tests()->run($this);
        // the terms of a list selected by their ids
        // and the normal test user with the email profile of users.json (log 2026-12-22_import_menu.md)
        //new term_list_tests()->run($this);
        //new source_tests()->run($this);
        //new source_list_tests()->run($this);
        // the translations of a reference via sandbox_translation (group translation wave 1)
        // and the user row of a reference without the type, the phrase and the source
        //new ref_tests()->run($this);
        new wikipedia_tests()->run($this);
        // the logged writes of sandbox_multi with the language of a translation (group translation wave 1)
        // and the source in the changed fields of a value compared with the standard row
        // and the pod settings without a database read
        new value_tests()->run($this);
        // the select of one table of the union of a value list by phrases names its table once e.g. value_list_big_by_phr
        new value_list_tests()->run($this);
        // a result of several figures is one of the user only for a figure of the user
        //new formula_tests()->run($this);
        // the city population formula with sum( instead of the html entity of country.json
        //new formula_calc_tests()->run($this);
        // the formulas of a phrase and of a phrase list ordered by their id
        //new formula_list_tests()->run($this);
        // a formula link type with a phrase type is saved by the setup before the phrase types are loaded
        //new formula_link_tests()->run($this);
        //new element_tests()->run($this);
        //new element_list_tests()->run($this);
        //new expression_tests()->run($this);
        // the row of a user result with its number
        //new result_tests()->run($this);
        // the order of the chain of a value update job, also with a variance bound that seems to use itself
        // and with an annual number that is no operand of a formula of the months
        //new result_list_tests()->run($this);
        // a figure of a user value is not standard
        //new figure_tests()->run($this);
        //new figure_list_tests()->run($this);
        // the file of the import in the warning of a term assigned to a view that is not in the database (task 9)
        //new view_tests()->run($this);
        // the views inserted in the order of system_views.json also without any sql function in the database
        //new view_list_tests()->run($this);
        //new term_view_tests()->run($this);
        // the normal test user with the email profile of users.json (log 2026-12-22_import_menu.md)
        //new component_tests()->run($this);
        //new component_list_tests()->run($this);
        //new component_link_tests()->run($this);
        //new component_link_list_tests()->run($this);
        // the calc validation of the NPP vote json reproduces every result of its chains
        // and the import files with the translations of wave T2
        // and two triples of one file with the same link but different names
        // and the response time of the progress messages read once per import
        // and a normal user may import a json by the api (log 2026-12-22_import_menu.md)
        //new import_tests()->run($this);
        // every converted wikidata value names the source wikidata
        // and an answer that cannot be saved is reported without a php warning
        //new wikidata_tests()->run($this);
        // the language in changes_norm and changes_big of both zukunft_structure.sql (group translation wave 1)
        //new db_setup_tests()->run($this);
        //new api_tests()->run_openapi_test($this);
        // the static start page in the language of the page and its links e.g. "Deutsch" to index_de.html
        // and the import section of the edit menu (log 2026-12-22_import_menu.md)
        //new base_ui_tests()->run($this);

        // restore the global vars that may be overwritten if additional tests are activated
        $db_con = $global_db_con;

        /*
         * db testing - prepare
         */

        // reload the setting lists after using dummy list for the unit tests
        $db_con->close();
        $app = new application();
        $db_con = $app->start("reload cache after unit testing", false, true);
        $this->step('db reopened and cache reloaded');

        // create the testing users
        $this->set_users();
        $usr = $this->usr1;
        $this->step('test users set');
        // so that the cleanup closes the warnings of names without translation that the loads in German write
        $this->set_log_start();

        if ($usr->id > 0) {

            // a code link csv row added since the last database setup (e.g. a new component type
            // or view style) reaches the database only by the daily consistency check, so write
            // the csv rows now as the system user and reload the types that the import resolves
            global $sys;
            $sys_msg = new user_message_cfg(user::system());
            $msg = new user_message_cfg($usr);
            $db_con->db_fill_code_links($sys_msg);
            $this->step('code links filled');
            $sys->load_type_lists($db_con, $sys_msg);
            $this->step('type lists loaded');

            /*
             * db read
             */

            // preferred tests to check upfront the words::*_ID and triples::*_ID
            //new word_list_read_tests()->run($this);
            //new triple_list_read_tests()->run($this);

            /*
             * part of system setup testing
             */

            //$sys_usr = new user;
            //$sys_usr->load_by_id(users::SYSTEM_ID);
            //$import = new import_file();
            //$import->import_config_yaml($sys_usr);


            /*
             * unit testing - with system users
             */
            $t_db = new test_db_load($this);


            $ui = new frontend('api based ui tests');
            $ui->load_cache($msg_ui);
            $this->step('frontend cache loaded');
            // the html renderers read the type cache from the global $ui_sys; point it at the just
            // loaded frontend cache so the render does not depend on a stale cache of the unit tests
            // (same pattern as url_test_base and /http/view.php)
            global $ui_sys;
            $ui_sys = $ui->dto;
            // an empty frontend config returns the shared defaults e.g. for the date format
            $ui_sys->cfg = new config_ui();

            /*
             * prepare db testing
             */

            //$t_db->type_list_recreate($this, $usr);


            /*
             * import
             */

            // run the selected db import tests
            /*
            $test_name = 'validate config import';
            $imf = new import_file();
            $import_result = $imf->import_config_yaml($sys_usr, true);
            $t->assert($test_name, $import_result->is_ok(), true, $t::TIMEOUT_LIMIT_IMPORT);
            */
            //new import_write_tests()->run($t);
            // import config.yaml and the files selected in SELECTED_IMPORT_FILES again, so that a
            // changed config value e.g. the test tolerance and the changed import e.g. of the value
            // descriptions reach the database without a new setup; the global config is reloaded,
            // because the tests read it e.g. phrase_data_read_tests
            $imf = new import_file();
            // e.g. the description of the pinned view "problems", which the start view shows below its title
            $test_name = 'the config.yaml is imported again';
            //$imf->import_config_yaml(user::system(), $sys_msg);
            //$this->assert_msg($test_name, $sys_msg, $this::TIMEOUT_LIMIT_IMPORT);
            $sys_msg->reset();
            global $cfg;
            $cfg = new config_numbers($usr);
            $cfg->load_cfg($sys_msg, null, $usr);
            foreach (self::SELECTED_SYSTEM_IMPORT_FILES as $import_file) {
                $test_name = 'the selected system file ' . basename($import_file) . ' is imported again';
                $imp_msg = new user_message_cfg(user::system());
                $imf->json_file($import_file, user::system(), $imp_msg, false);
                $this->assert_msg($test_name, $imp_msg, $this::TIMEOUT_LIMIT_IMPORT);
            }
            foreach (self::SELECTED_SYSTEM_DATA_FILES as $import_file) {
                $test_name = 'the selected system data file ' . basename($import_file) . ' is imported again';
                $imp_msg = new user_message_cfg(user::system());
                $imf->json_file(cfg_files::MESSAGE_PATH . $import_file, user::system(), $imp_msg, false, false, true);
                $this->assert_msg($test_name, $imp_msg, $this::TIMEOUT_LIMIT_IMPORT);
            }
            foreach (self::SELECTED_IMPORT_FILES as $import_file) {
                $test_name = 'the selected file ' . basename($import_file) . ' is imported again';
                $imp_msg = new user_message_cfg($usr);
                $imf->json_file($import_file, $usr, $imp_msg, false);
                $this->assert_msg($test_name, $imp_msg, $this::TIMEOUT_LIMIT_IMPORT);
            }
            if (self::SELECTED_START_PAGE_IMPORT) {
                foreach ($this->start_page_import_files() as $import_file) {
                    $test_name = 'the start page file ' . basename($import_file) . ' is imported again';
                    $imp_msg = new user_message_cfg(user::system());
                    $imf->json_file($import_file, user::system(), $imp_msg, false);
                    $this->assert_msg($test_name, $imp_msg, $this::TIMEOUT_LIMIT_IMPORT);
                }
            }
            // a types api call during the imports may have cached the system phrases without the
            // phrases imported after it, so the pod reads the types again like after the db setup
            new db_cache(user::system())->del_types($sys_msg);
            $this->step('pod type cache cleared');
            // the pod renders every page again e.g. the start view with the explanation of the imported config
            new db_cache_page()->del_all($sys_msg);
            $this->step('pod page cache cleared');


            /*
             * export
             */

            // export the data related to "nuclear" and "power" (e.g. the triple "nuclear power"
            // and its values) to a pretty json file named after the phrases, e.g. nuclear_power.json
            //new json_io()->export_to_file($usr, ['nuclear', 'power'], test_paths::EXPORT);


            /*
             * ui via api
             */

            //$api_test = new api_tests();
            //$api_test->run($this);

            // the start page with its main columns and variance fetched from the pod
            if (self::SELECTED_START_PAGE) {
                new localhost_ui_tests()->run_start_page($this);
            }


            /*
             * db read
             */

            // preferred tests to check upfront the words::*_ID and triples::*_ID
            //new word_list_read_tests()->run($this);
            //new triple_list_read_tests()->run($this);
            // run the selected db read tests
            // the system view pages by section; only the view of the use case imported above is
            // rendered into resources/web/html/use_cases/pv_lifetime_balance_no_js.html next to the
            // hand made sample, the other sections are listed to be switched on when needed
            // with the preload of the unit megawatt hour and its formula, which the kWh to MWh conversion of the PV balance needs
            //new system_read_tests()->run($this);
            // the object for the single sections below, if the whole run is switched off
            $msk_tests = new system_views_read_tests();
            //$msk_tests->run($this);
            // the start page steps up to the results of the initial effort, after which the page stops; the table
            // is created with the debug level of the steps, so the log shows the seconds of each step and api call
            //$msk_tests->run_start_page_steps($this);
            // the static start page with the welcome text of config.yaml and its German twin index_de.html
            //$msk_tests->run_pinned_views($this);
            // the start view e.g. /http/view.php?m=1&dla=table_chart with the explanation of the global problems from
            // the config of the database below its title
            //$msk_tests->run_start($this);
            // the gain per effort of the climate solutions with the ECB 2023 exchange rate 1.0813
            //$msk_tests->run_global_warming_solutions_csv($this);
            // the initial effort in million person year shown in the person year column of the populism solutions
            //$msk_tests->run_populism_solutions_table($this);
            // the view of the triple 15-year, which was a word before the split of the joined words
            // not named $cfg, because the global backend config $cfg is declared in this function above
            // the verb views are admin masks and an admin view needs an admin also by its origin (security findings 6, 7)
            $msk_ctx = $msk_tests->context($this);
            //$msk_tests->run_start($this);
            //$msk_tests->run_words($this, $msk_ctx);
            //$msk_tests->run_verbs($this, $msk_ctx);
            //$msk_tests->run_triples($this, $msk_ctx);
            //$msk_tests->run_sources($this, $msk_ctx);
            //$msk_tests->run_refs($this, $msk_ctx);
            //$msk_tests->run_values($this, $msk_ctx);
            //$msk_tests->run_formulas($this, $msk_ctx);
            //$msk_tests->run_results($this, $msk_ctx);
            //$msk_tests->run_views($this, $msk_ctx);
            //$msk_tests->run_components($this, $msk_ctx);
            //$msk_tests->run_users($this, $msk_ctx);
            //$msk_tests->run_system_pages($this);
            //$msk_tests->run_use_cases($this, $msk_ctx);
            // the PV page without javascript and its differences to the hand made sample as a prompt for an llm
            //$msk_tests->run_pv_lifetime_balance($this);
            // with the reference mix labels of CO2-eq as subscript, the symbol "a" of year and the kWh to MWh conversion
            //$msk_tests->run_pv_lifetime_balance_diff($this);
            // the sample and the page built by javascript with the standard, high and low input numbers, with the unit of
            // a row whose hint names the unit only behind a number or within a placeholder
            //$msk_tests->run_pv_lifetime_balance_cases($this);
            // the portfolio split pages without and with javascript next to the hand made
            // portfolio_split_calculator_sample.html, their differences and the input cases standard, high and low
            //$msk_tests->run_portfolio_split_calculator($this);
            //$msk_tests->run_portfolio_split_calculator_diff($this);
            // the weights of the children after "Add child" (number format > high round)
            //$msk_tests->run_portfolio_split_calculator_cases($this);
            // an edit of a number calculates and shows without a new search of an operand or a cell, an edit of the walk
            // order searches the operands and an added child the cells again
            //$msk_tests->run_calculator_operand_cache($this);
            // the ABB share decision pages without and with javascript next to the hand made
            // share_buy_sell_abb_sample.html, their differences and the input cases standard, high and low
            //$msk_tests->run_share_buy_sell_abb($this);
            //$msk_tests->run_share_buy_sell_abb_diff($this);
            //$msk_tests->run_share_buy_sell_abb_cases($this);
            // the Swiss NPP vote pages, their differences to the sample, the editor preview compared with the page
            // and the sensitivity table of the pdf; the calculator editor of the PV lifetime balance as its regression
            //$msk_tests->run_npp_ch_vote($this);
            // the four presets of the NPP vote pressed on the sample and on the page of the browser
            //$msk_tests->run_npp_ch_vote_cases($this);
            //$msk_tests->run_npp_ch_vote_editor($this);
            //$msk_tests->run_npp_ch_vote_simple_editor($this);
            // the sensitivity table filled by the server with one calculation for all cells and the time of its steps
            //$msk_tests->run_npp_sensitivity($this);
            // the system cost of the renewable alternative as the read only sum of its four parts
            //$msk_tests->run_npp_system_cost($this);
            // the editor pdf of the NPP vote with a page per preset as a test resource
            //$msk_tests->run_npp_ch_vote_pdf($this);
            // the time of an edit of each sample and its generated page with the most time consuming parts, written to
            // the *_recalc_times.md next to the sample
            //$msk_tests->run_recalc_times($this);
            // the editor preview builds the page by calculator_json.js too
            //$msk_tests->run_calculator_editor($this);
            // the table editor page that the scenarios of use_case_ui_tests below change
            //$msk_tests->run_table_editor($this);

            // the view snapshots above show only the seed data, so the test entries are created after them
            // like in test.php (all_unit_read_tests) for the read tests below
            //$t_db->create_test_db_entries($this);
            //$t_db->create_unit_test_db_entries($this);
            // the db read tests in the order of all_unit_read_tests::run_unit_db_tests
            // a query of a call with status lines has the same result as a blocking query (log 2026-12-18_npp_page_loading.md)
            // and its status line names the union that runs (pending.md, the slow read of the values of the NPP page)
            // and the writes of a list run in one transaction per block (sql_db::exe_block)
            //new sql_db_read_tests()->run($this);
            // the failed login of an unknown user is removed from the system log
            //new user_read_tests()->run($this);
            //new protection_read_tests()->run($this);
            //new share_read_tests()->run($this);
            //new horizontal_read_tests()->run($this);
            // the word CO2 is typed chemical formula
            //new word_read_tests()->run($this);
            //new word_list_read_tests()->run($this);
            //new verb_read_tests()->run($this);
            // the seed word company only loaded, so that the test never writes (test_installation.php)
            //new triple_read_tests()->run($this);
            //new triple_list_read_tests()->run($this);
            // the metre is a SI base unit and a base unit, no physical constant
            //new phrase_read_tests()->run($this);
            // the phrases starting with "mathemat" without a leftover test triple
            // and the load by phrase without a warning about an empty word list
            //new phrase_list_read_tests()->run($this);
            // a group read by the phrases of its words and the phrase links of a group
            //new group_read_tests()->run($this);
            //new term_read_tests()->run($this);
            //new term_list_read_tests()->run($this);
            // the seed value of Switzerland only loaded, so that the test never writes (test_installation.php)
            // and the pod settings decided by the phrases of the database
            //new value_read_tests()->run($this);
            // the inhabitants of all years, which needs the seed values without an exclusion of the test user
            // and the next page of a paged load decided by the rows read from the database
            //new value_list_read_tests()->run($this);
            //new formula_read_tests()->run($this);
            //new formula_list_read_tests()->run($this);
            //new expression_read_tests()->run($this);
            //new element_list_read_tests()->run($this);
            // the previous row and the operands of the split walk read from the stored rows and the results that a
            // value update job calculates again
            //new element_group_read_tests()->run($this);
            //new result_list_read_tests()->run($this);
            //new view_read_tests()->run($this);
            //new view_list_read_tests()->run($this);
            //new component_read_tests()->run($this);
            //new component_list_read_tests()->run($this);
            //new source_read_tests()->run($this);
            //new ref_read_tests()->run($this);
            // the unit targets of the wikidata import with the source wikidata
            //new wikidata_read_tests()->run($this);
            // the languages and the language forms read from the database
            //new language_read_tests()->run($this);
            //new change_log_read_tests()->run($this);
            // only the open entries of this run count, each named after the code that has written it and no longer
            // after the log functions
            //new sys_log_read_tests()->run($this);
            // the import job of the setup is done
            //new job_read_tests()->run($this);
            //new type_lists_ui_tests()->run($this, $ui);
            //new word_ui_read_tests()->run($this, $ui);
            //new start_ui_read_tests()->run($this, $ui);
            //new export_read_tests()->run($this);
            // the data of a phrase for api/phraseData, checked against the hand made sample, with the joined words as
            // triples e.g. CO2-eq and the unit symbols built from their parts
            // the bank csv converted with the context "parent portfolio", a triple of the main data
            // and the phrase names of a value in the status line of its export;
            // the progress line of its slow read names the sql and its first parameters
            //new phrase_data_read_tests()->run($this);
            //$msk_tests->run_web_frontend($this);
            // the new api formulaLinkList with its fixture formula_link_list_by_formula
            // and the system formulas of api/typeLists ordered by their id
            // and the session renewed before the calculator pdf and the session check (install of 2027-01-02)
            new api_tests()->run($this);
            //new graph_tests()->run($this);
            $this->cleanup($msg);


            /*
             * user interface
             */

            // the html ui tests in the order of all_ui_tests::run and with its request cache of the unit tests,
            // because the cache that the api loaded above has the names of the database e.g. of the formulas
            $tl->ui_test_cache($this->usr_dev, $this, $msg_ui);
            $u_env->init_unit_tests($this->usr1);
            // the digits of a chemical formula as subscript and the end of the status lines with the api answer
            // and the start of a plain page before the setup with the steps of the setup
            // and the escaped name of an object
            // and the color mode of the page head and the user menu
            // and the back target of the login and signup form (#593)
            new base_ui_tests()->run($this);
            // the error of a user form without id names no typed password and no session token
            // the url var of the user to edit, whose view id has moved to url_var::view_id
            //new user_ui_tests()->run($this);
            // the snapshot of every component type, whose list of all languages is in up to three columns now
            //new horizontal_ui_tests()->run($this, $ui);
            // only the change or the delete of a word needs its id (url_is_change_action)
            // the verb edit icon only for an admin (security finding 6)
            // a list in the url is no name, no description and no plural
            // the back target, the link vars and the exclusion in the hidden fields of the confirm form (#593)
            new word_ui_tests()->run($this, $ui->dto->typ_lst_cache);
            //new word_list_ui_tests()->run($this);
            //new verb_ui_tests()->run($this);
            //new verb_list_ui_tests()->run($this);
            //new triple_ui_tests()->run($this, $ui);
            // the loops of the triples of a verb name their progress
            //new triple_list_ui_tests()->run($this);
            // the csv of a table column with numbers of two scalings
            //new phrase_ui_tests()->run($this);
            //new phrase_list_ui_tests()->run($this);
            // a page url without id reports no missing id, only a change of a source without id does
            //new source_ui_tests()->run($this);
            new reference_ui_tests()->run($this);
            //new wikidata_import_ui_tests()->run($this);
            //new reference_list_ui_tests()->run($this);
            //new group_ui_tests()->run($this);
            // a value with the source "my estimates" is assumed and lists no source
            // and the name of a source that is not public is not sent to another user
            //new value_ui_tests()->run($this);
            // the bars behind the numbers of a value table in the color mode
            //new value_list_ui_tests()->run($this);
            // the start page in the color mode and the hand made samples that the cleanup keeps
            new start_page_ui_tests()->run($this);
            //new formula_ui_tests()->run($this);
            //new formula_list_ui_tests()->run($this);
            // the conversion of a unit for the script with the id of the other unit, which a converted unit links to
            //new number_format_ui_tests()->run($this);
            // the number of a result is not mapped if the id of its change is missing
            // and an outdated result shows its mark (recalc)
            // and the normal test user with the email profile of users.json (log 2026-12-22_import_menu.md)
            //new result_ui_tests()->run($this);
            //new result_list_ui_tests()->run($this);
            //new figure_ui_tests()->run($this);
            //new figure_list_ui_tests()->run($this);
            //new term_ui_tests()->run($this);
            //new term_list_ui_tests()->run($this);
            //new view_ui_tests()->run($this, $ui);
            //new view_list_ui_tests()->run($this);
            // the title of a component page, the name of an object and the cancel button of a confirm page write no warning
            // and the normal test user with the email profile of users.json (log 2026-12-22_import_menu.md)
            // and an empty view or component of the url of a component link is not set
            //new component_ui_tests()->run($this);
            //new component_list_ui_tests()->run($this);
            //new process_catch_ui_tests()->run($this);
            // the operands of the frontend calculation found by the index of formula_calc
            // the verdict undecided that the editor preview of the NPP vote shows by default
            // and the phrase data seed of a guest compared without its user id and name
            // and the escaped label of the value input fields
            new use_case_ui_tests()->run($this);
            // the box with an input per unit e.g. per exchange rate of the portfolio split page, with the unit symbol of the
            // parts of a quotient e.g. CHF/SEK, also in the definition pdf
            // the pdf report of three children is unchanged by its new progress steps
            new phrase_data_ui_tests()->run($this);
            // the login from the German start page returns to index_de.html
            // and the confirm url of an undo
            new language_ui_tests()->run($this);
            // task 6: the NPP page in German from the pod within the 30 s of php,
            // whose status line names the union of the values that runs e.g. value_list_by_phr_lst_all_p538
            //new language_ui_tests()->run_npp_ch_vote_pod($this);
            // the changes of the component of a component page
            //new change_log_ui_tests()->run($this);
            //new sys_log_ui_tests()->run($this);
            // the job row shows a tag of the user name as text (security finding 4)
            //new job_ui_tests()->run($this);
            // the color mode in the selection of the settings page
            //new config_tree_ui_tests()->run($this);
            //new localhost_ui_tests()->run($this);
            //new start_ui_tests()->run($this);
            //new spacial_cases_ui_tests()->run($this, $ui);

            // check and update the fixed csv files
            // e.g. to have an indication which words might be missing due to the code changes
            //$t_db->csv_recreate($sys_msg);

            /*
             * url
             */

            // the url snapshot tests and the same workflows as db write tests in the order of all_workflow_tests::run
            // the page after a confirmed add that the test does not write shows no missing id e.g. wf1, wf4 and wf22
            //new word_url_tests()->run($this);
            //new triple_url_tests()->run($this);
            // the formula workflows wf15, wf16 and wf37 to wf40, whose save the missing api formulaLinkList has stopped
            //new formula_url_tests()->run($this);
            //new source_url_tests()->run($this);
            //new view_url_tests()->run($this);
            //new component_url_tests()->run($this);
            //new ref_url_tests()->run($this);
            // the add value workflows of the read run, which get the preset city only from the request cache
            //new value_url_tests()->run($this);
            // the user add gives guest and active (security 15)
            //new signup_url_tests()->run($this);
            //new login_url_tests()->run($this);
            //new verb_url_tests()->run($this);
            // the failed login of user 2 is removed from the system log
            //new word_write_url_tests()->run($this);
            // the workflow add_triple_wf4 returns to the start page, whose timeout line shows the result check
            //new triple_write_url_tests()->run($this);
            //new formula_write_url_tests()->run($this);
            //new source_write_url_tests()->run($this);
            //new view_write_url_tests()->run($this);
            //new component_write_url_tests()->run($this);
            //new ref_write_url_tests()->run($this);
            // the add value pages of a write run without the base words in the request cache, like on a pod
            // and the calculator change of an input of the poverty loss resorts the start page only for usr1 (recalc)
            //new value_write_url_tests()->run($this);
            // the user add gives guest and active (security 15)
            //new signup_write_url_tests()->run($this);
            //new login_write_url_tests()->run($this);
            //new verb_write_url_tests()->run($this);

            /*
             * db write
             */

            // cleanup - fallback delete
            //$this->cleanup_objects_ex_user();

            // run the selected db write tests
            //new value_by_id_write_tests()->run($this);
            // the private word of another user can neither be linked nor read by an update put message
            new update_put_write_tests()->run_private($this);
            // the private value of the owner is hidden from another user and never handed over
            // after the value that the first user has removed, because its exclusion must not hide the value that is added again
            new value_write_tests()->run_del_owner_change($this);
            new value_write_tests()->run_private($this);
            //new update_put_write_tests()->run_use_case($this);
            //new update_put_write_tests()->run_npp_vote($this);
            //new update_put_write_tests()->run_notes_and_sources($this);
            new update_put_write_tests()->run_scenarios($this);
            //new update_put_write_tests()->run_npp_links($this);
            // the test entries for the write tests like in test.php (all_unit_write_tests)
            //$t_db->create_test_db_entries($this);
            //new word_write_tests()->run($this);
            //new triple_write_tests()->run($this);
            //new value_write_tests()->run($this);
            //new formula_write_tests()->run($this);
            //new job_write_tests()->run($this);
            //new job_write_tests()->run_list($this);
            //new view_write_tests()->run($this);
            // reads the seed values of 2019 and 2020 without changing them
            //new formula_trigger_tests()->run($this);
            // the db write tests in the order of all_unit_write_tests::run_db_write_tests
            //run_system_test($this);
            // the global tests need an all_tests object with the test users; lib_tests runs with any test_cleanup
            //$all = new all_tests();
            //$all->set_users();
            //run_user_test($all);
            //run_db_link_test($all);
            //run_sandbox_test($all);
            //new lib_tests()->run($all);
            // the delete of a user only by can_change (security finding 7)
            //new user_write_tests()->run($this);
            //new user_log_write_tests()->run($this);
            //new sys_log_write_tests()->run($this);
            //new db_cache_page_write_tests()->run($this);
            // the refused rename of a verb by the test user after the changed verb save
            //new horizontal_write_tests()->run($this);
            // like test.php, so that the cleanup check of a write test skips the test rows that it shares e.g. the
            // test words of the formula write test; the cleanup at the end removes them
            //$t_db->create_test_db_entries($this);

            //new word_write_tests()->run($this);
            // an empty word list has no parents without a warning (task 9)
            //new word_list_write_tests()->run($this);
            // the reload before an update keeps the user (db_object_seq_id::load_db)
            // and a verb that exists already unchanged is taken without a change of the database
            //new verb_write_tests()->run($this);
            //new triple_write_tests()->run($this);
            //new triple_write_tests()->run_del_owner_change($this);
            //new phrase_write_tests()->run($t);
            //new phrase_list_write_tests()->run($t);
            // with the translations of a group saved, taken over and removed (group translation wave 1)
            //new group_write_tests()->run($this);
            //new group_list_write_tests()->run($t);
            //new graph_tests()->run($t);
            //new term_write_tests()->run($t);
            //new term_list_tests()->run($t);
            // the delete by the prepared call of this and the next activated write tests (security finding 2)
            //new source_write_tests()->run($this);
            //new export_write_tests()->run($this);
            // a user without login may not upload a json, a normal user may (log 2026-12-22_import_menu.md)
            //new import_upload_write_tests()->run($this);
            // the references of an import are added only once (#574)
            new ref_write_tests()->run($this);
            //new value_write_tests()->run($this);
            //new value_list_write_tests()->run($t);
            //new expression_write_tests()->run($this);
            //new element_write_tests()->run($this);
            //new element_write_tests()->run_list($this);
            //new element_group_write_tests()->run($this);
            // the time of a name that is no term in German nor in English (L4d follow-up 3)
            //new formula_write_tests()->run($this);
            //new formula_write_tests()->run_list($this);
            //new formula_link_write_tests()->run($this);
            //new formula_link_write_tests()->run_list($this);
            //new formula_trigger_tests()->run($this);
            //new result_write_tests()->run($this);
            //new result_write_tests()->run_list($this);
            // a value save now requests a recalc job of the user
            //new job_write_tests()->run($this);
            //new job_write_tests()->run_list($this);
            // the value update job of a user value as the job runner executes it, with the user results
            // and a job of two values that needs a second run or whose first value is missing
            //new job_write_tests()->run_value_chain($this);
            // the daily status report with the consistency check, but without sending a mail
            // and no report without a mail server
            //new job_write_tests()->run_status_report($this);
            //new view_write_tests()->run($this);
            //new view_relation_write_tests()->run($this);
            //new view_link_write_tests()->run($this);
            //new component_write_tests()->run($this);
            //new component_link_write_tests()->run($this);
            // the missing translation is written again, because it is removed from the messages of the request by its key
            //new language_write_tests()->run($this);

            // the only active main test: read each main object type via a REST api get call
            //new api_write_tests()->run($this);
            // the config import drops the cached answer of the config api and a config load from the cache has its age;
            // a repeated import keeps a triple and an import with the same link and another name renames it
            // and an update of the cached config writes no warning that the user ids do not match
            // and the import of a verb list with an existing verb
            // and the save refuses the ip range and the users of a normal user (log 2026-12-22_import_menu.md)
            new import_write_tests()->run($this);
            // the calculator file sent again through the json api like the import button of the calculator editor,
            // which needs the import right and a body within the import limit (security findings 3 and 17)
            //new import_write_tests()->run_api_json($this);
            // the XBRL unit of a quotient as a triple e.g. USD per share, and the plain unit Shares as the word share,
            // which also renews the XBRL json of the db setup
            // the XBRL unit Tonne as the word tonne of units.json, so the json of the db setup equals the converted fileset
            //new xbrl_write_tests()->run($this);
            // regenerates refresh_Q72.json, refresh_Q4917.json and import_Q4917.json with the source wikidata
            //new wikidata_write_tests()->run($this);
            //new update_put_write_tests()->run($this);
            //run_export_test($this);
            //run_permission_test($this);
            //run_legacy_test($all);
            //run_math_test($all);
            //run_value_ui_test($this);
            //run_formula_ui_test($this);
            //run_word_ui_test($this);
            //run_word_display_test($all);
            //run_import_test(unserialize(TEST_IMPORT_FILE_LIST), $this);

            //$import = new import_file();
            //$import->import_test_files($usr);

            $this->cleanup($msg);
            $this->check_cleanup($msg, library::class_to_name(sandbox::class));

            /*
             * final checks
             */

            // no test row is left after the write tests, the files with not yet fixed ids and the
            // type list api message are refreshed and the html snapshots are checked like in test.php
            //$t_db->csv_leftover_check($sys_msg);
            // the type list is read from the database without the types cache that the write tests have filled
            //$t_db->update_files_with_not_yet_fixed_db_id($this, $sys_msg);
            //$t_db->type_list_check($this, $sys_msg);
            //new coding_rule_tests()->run_html_snapshots($this);

            // cleanup - fallback delete
            //$this->cleanup_objects();

        }

        /*
        global $db_con;

        // to test the database upgrade
        $db_chk = new db_check();
        $db_chk->db_upgrade_0_0_3($db_con);
        */
    }

}