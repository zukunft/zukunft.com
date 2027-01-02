<?php

/*

    model/const/paths.php - set the path const for the test php scripts
    ---------------------

    the paths for the test resources are in test/php/const/files.php
    the paths for the backend php scripts are in main/php/cfg/const/paths.php
    the paths for the frontend php scripts are in main/php/web/const/paths.php
    the paths for the resources are in main/php/cfg/const/files.php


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

namespace Zukunft\ZukunftCom\test\php\const;

class paths
{

    // repeat the path just for consistency
    const string CONST = TEST_PHP_PATH . 'const' . DIRECTORY_SEPARATOR;

    const string CREATE = TEST_PHP_PATH . 'create' . DIRECTORY_SEPARATOR;
    const string UTILS = TEST_PHP_PATH . 'utils' . DIRECTORY_SEPARATOR;

    // path for unit tests
    const string UNIT = TEST_PHP_PATH . 'unit' . DIRECTORY_SEPARATOR;              // for unit tests
    const string UNIT_READ = TEST_PHP_PATH . 'unit_read' . DIRECTORY_SEPARATOR;    // for the unit tests with database read only
    const string UNIT_API = TEST_PHP_PATH . 'unit_api' . DIRECTORY_SEPARATOR;      // for the unit tests of the api
    const string UNIT_DSP = self::UNIT . 'html' . DIRECTORY_SEPARATOR;             // for the unit tests that create HTML code
    const string UNIT_HTML = TEST_PHP_PATH . 'unit_display' . DIRECTORY_SEPARATOR; // for the unit tests that create HTML code
    const string UNIT_UI = TEST_PHP_PATH . 'unit_ui' . DIRECTORY_SEPARATOR;        // for the unit tests that create JSON messages for the frontend
    const string UNIT_WRITE = TEST_PHP_PATH . 'unit_write' . DIRECTORY_SEPARATOR;  // for the unit tests that save to database (and cleanup the test data after completion)
    const string UNIT_WORKFLOW = TEST_PHP_PATH . 'unit_workflow' . DIRECTORY_SEPARATOR;  // to check the url based user workflow
    const string UNIT_WRITE_WORKFLOW = TEST_PHP_PATH . 'unit_write_workflow' . DIRECTORY_SEPARATOR;  // to check the url based user workflow incl. db write
    const string UNIT_INT = TEST_PHP_PATH . 'integration' . DIRECTORY_SEPARATOR;   // for integration tests
    const string PHPUNIT = TEST_PHP_PATH . 'PHPUnit' . DIRECTORY_SEPARATOR;        // the db-free PHPUnit tests
    const string DEV = TEST_PHP_PATH . 'dev' . DIRECTORY_SEPARATOR;                // for test still in development
    const string DOCS = ROOT_PATH . 'docs' . DIRECTORY_SEPARATOR;                  // to check the doc consistency
    const string SCRIPTS = ROOT_PATH . 'test' . DIRECTORY_SEPARATOR;               // the test runner scripts e.g. test.php
    const string SHELL_SCRIPTS = ROOT_PATH . 'script' . DIRECTORY_SEPARATOR;       // the install and admin scripts e.g. install.sh
    // the tasks of the ansible role, which installs a pod like install.sh from another computer
    const string ANSIBLE_TASKS = ROOT_PATH . 'deploy' . DIRECTORY_SEPARATOR . 'ansible' . DIRECTORY_SEPARATOR
        . 'roles' . DIRECTORY_SEPARATOR . 'zukunft' . DIRECTORY_SEPARATOR . 'tasks' . DIRECTORY_SEPARATOR;
    // the docroot as the current folder of the root path, so the url path of a forward page
    // e.g. api::SETTINGS_REL, which starts with a separator, can be added to name its file
    const string DOCROOT = ROOT_PATH . '.';
    // the user log archive of the write test, which the test removes again
    const string USER_LOG_ARCHIVE = ROOT_PATH . 'cache' . DIRECTORY_SEPARATOR . 'test_user_log' . DIRECTORY_SEPARATOR;


    // the scripts that a headless browser runs in a page snapshot to act like a user
    const string JS = TEST_PATH . 'js' . DIRECTORY_SEPARATOR;

    // main path for the test resources
    const string RESOURCE = TEST_PATH . 'resources' . DIRECTORY_SEPARATOR;

    // path for db tests
    const string SUB_DB = 'db' . DIRECTORY_SEPARATOR;
    const string DB_CLEANUP = self::SUB_DB . 'cleanup' . DIRECTORY_SEPARATOR;

    // path for resources to test the api
    const string API_RES = self::RESOURCE . 'api' . DIRECTORY_SEPARATOR;
    const string API_SYSTEM_RES = self::API_RES . 'system' . DIRECTORY_SEPARATOR;
    const string API_TYPE_LIST_RES = self::API_RES . 'type_lists' . DIRECTORY_SEPARATOR;
    const string API_SYS_LOG_RES = self::API_RES . 'sys_log_list' . DIRECTORY_SEPARATOR;
    const string API_PHRASE_DATA_RES = self::API_RES . 'phrase_data' . DIRECTORY_SEPARATOR;
    const string API_CALCULATOR_EDITOR_RES = self::API_RES . 'calculator_editor' . DIRECTORY_SEPARATOR;
    const string API_JSON_RES = self::API_RES . 'json' . DIRECTORY_SEPARATOR;
    const string DB_FORMULA = self::DB . self::FORMULA;
    const string DB_RES = self::RESOURCE . self::DB;
    const string DB_RES_FORMULA = self::DB_RES . self::FORMULA;
    const string DB_USER = self::DB_RES . 'user' . DIRECTORY_SEPARATOR;
    const string EXPORT = self::RESOURCE . 'export' . DIRECTORY_SEPARATOR;
    const string EXPORT_WORD = self::EXPORT . 'word' . DIRECTORY_SEPARATOR;
    const string EXPORT_START_PAGE = self::EXPORT . 'start_page' . DIRECTORY_SEPARATOR;
    const string IMPORT = self::RESOURCE . 'import' . DIRECTORY_SEPARATOR;
    const string IMPORT_UNIT = self::IMPORT . 'unit_tests' . DIRECTORY_SEPARATOR;
    const string IMPORT_INCONSISTENCY = self::IMPORT . 'inconsistency_tests' . DIRECTORY_SEPARATOR;
    const string IMPORT_EDGE_CASES = self::IMPORT . 'import_test_edge_cases' . DIRECTORY_SEPARATOR;
    const string IMPORT_PROTECTED_TOLERANCE = self::IMPORT . 'protected_tolerance' . DIRECTORY_SEPARATOR;
    const string IMPORT_V_DEM = self::IMPORT . 'v_dem' . DIRECTORY_SEPARATOR;
    // the public users of the 0.0.2 database and their data, written by bin/convert_v0.0.2.php --sample
    const string IMPORT_V002 = self::IMPORT . 'v002' . DIRECTORY_SEPARATOR;
    const string IMPORT_WIKIPEDIA = self::IMPORT . 'wikipedia' . DIRECTORY_SEPARATOR;
    // hand made json as received from the summary api of wikipedia, so no import json
    const string IMPORT_WIKIPEDIA_CACHE = self::IMPORT_WIKIPEDIA . 'cache' . DIRECTORY_SEPARATOR;
    const string IMPORT_WIKIDATA = self::IMPORT . 'wikidata' . DIRECTORY_SEPARATOR;
    // the json as received from wikidata
    const string IMPORT_WIKIDATA_CACHE = self::IMPORT_WIKIDATA . 'cache' . DIRECTORY_SEPARATOR;
    // hand made wikidata json for the offline converter unit tests, which no live capture overwrites
    const string IMPORT_WIKIDATA_UNIT = self::IMPORT_WIKIDATA_CACHE . 'unit' . DIRECTORY_SEPARATOR;
    // the json converted from the wikidata cache that can be imported into the database
    const string IMPORT_WIKIDATA_TO_IMPORT = self::IMPORT_WIKIDATA . 'to_import' . DIRECTORY_SEPARATOR;
    const string IMPORT_XBRL = self::IMPORT . 'xbrl' . DIRECTORY_SEPARATOR;
    const string IMPORT_XBRL_ZIP = self::IMPORT_XBRL . 'zip' . DIRECTORY_SEPARATOR;
    const string UNIT_RES = self::RESOURCE . 'unit' . DIRECTORY_SEPARATOR;
    const string UNIT_JSON = self::UNIT_RES . 'json' . DIRECTORY_SEPARATOR;
    const string SYSTEM = self::UNIT_RES . 'system' . DIRECTORY_SEPARATOR;
    const string SANDBOX = self::UNIT_RES . 'sandbox' . DIRECTORY_SEPARATOR;

    // path for resources to test the frontend
    const string WEB_RES = self::RESOURCE . 'web' . DIRECTORY_SEPARATOR;
    const string WEB_SYSTEM_RES = self::WEB_RES . 'system' . DIRECTORY_SEPARATOR;
    // the messages that the calculator editor sends after the user actions of a scenario
    const string WEB_CALCULATOR_EDITOR_RES = self::WEB_RES . 'calculator_editor' . DIRECTORY_SEPARATOR;

    // path for resources to test the user interface
    const string UI_RES = self::WEB_RES . 'ui' . DIRECTORY_SEPARATOR;

    // resource paths
    const string HTML = self::WEB . 'html' . DIRECTORY_SEPARATOR;
    // the pdf reports as the developer has checked them e.g. of the portfolio split with three children
    const string PDF = self::WEB . 'pdf' . DIRECTORY_SEPARATOR;
    // for the snapshots of the url based user workflow tests
    const string WORKFLOW = self::HTML . 'workflow' . DIRECTORY_SEPARATOR;
    // for the snapshots of the url based user workflow write tests (do_it true, change persisted)
    const string WORKFLOW_WRITE = self::HTML . 'workflow_write' . DIRECTORY_SEPARATOR;

    // path parts
    const string DB = 'db' . DIRECTORY_SEPARATOR;
    const string DB_FORMAT_TEST = self::DB . 'format_test' . DIRECTORY_SEPARATOR;
    // the json formatter resource dir relative to RESOURCE
    const string IMPORT_FORMAT_TEST = 'import' . DIRECTORY_SEPARATOR . 'format_test' . DIRECTORY_SEPARATOR;
    // the user db resource dir relative to RESOURCE (for the format test that reuses the count query fixtures)
    const string DB_USER_FORMAT = self::DB . 'user' . DIRECTORY_SEPARATOR;
    // the db cache resource dir relative to RESOURCE (for the format test that reuses the create table fixtures)
    const string DB_CACHE = self::DB . 'db_cache' . DIRECTORY_SEPARATOR;
    const string FORMULA = 'formula' . DIRECTORY_SEPARATOR;
    // to test if all interface function of each web object word fine
    const string VIEW_FUNCTIONS = 'object_pages' . DIRECTORY_SEPARATOR;
    // to test if each object has all curl views including one or many read only view
    const string VIEWS = 'views_by_object' . DIRECTORY_SEPARATOR;
    // the admin dashboard with given data sets e.g. with and without critical entries
    const string VIEWS_ADMIN = self::VIEWS . 'admin' . DIRECTORY_SEPARATOR;
    // to test every selection of the start page sub menus: the rows, the columns and the form of the ranking
    const string START_PAGE = 'start_page' . DIRECTORY_SEPARATOR;
    // to test the read only settings page with the tree of the system configuration; not below
    // views_by_id, because the system view test removes every snapshot there that it has not written
    const string CONFIG_PAGE = 'config_page' . DIRECTORY_SEPARATOR;
    // the page of a use case as generated from its json next to the hand made sample page
    // (<name>_sample.html) that shows the target layout, so that the developer can compare the
    // two; not below views_by_object, because the view test removes every snapshot there that it
    // has not written, which would delete the sample
    const string USE_CASES = 'use_cases' . DIRECTORY_SEPARATOR;
    // to test if all system view based on the id are fine including more static views like the about page
    const string VIEWS_BY_ID = self::HTML . 'views_by_id' . DIRECTORY_SEPARATOR;
    const string WEB = 'web' . DIRECTORY_SEPARATOR;

}
