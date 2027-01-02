<?php

/*

    test/php/unit_write/all_write_tests.php - add all db write tests to the test class
    ---------------------------------------
    
    the zukunft.com database write tests should test all class methods, that have not been tested by the unit and db read tests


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

use Zukunft\ZukunftCom\main\php\cfg\application;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\db\db_check;
use Zukunft\ZukunftCom\main\php\cfg\import\import_file;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_functions;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\test_app;
use Zukunft\ZukunftCom\test\php\unit\lib_tests;
use Zukunft\ZukunftCom\test\php\unit_read\all_unit_read_tests;
use Zukunft\ZukunftCom\test\php\utils\all_tests;
use const Zukunft\ZukunftCom\test\php\utils\ERROR_LIMIT;
use const Zukunft\ZukunftCom\test\php\utils\INTEGRATION_TEST;

include_once paths::DB . 'db_check.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_IMPORT . 'import_file.php';
include_once paths::MODEL_SYSTEM . 'ip_range.php';
include_once paths::MODEL_SYSTEM . 'job.php';
include_once paths::MODEL_SYSTEM . 'job_type_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_ENUM . 'user_profiles.php';
include_once paths::SHARED . 'library.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::CREATE . 'test_db_load.php';
include_once TEST_PHP_PATH . 'test_app.php';
//include_once test_paths::UTILS . 'all_tests.php';
include_once test_paths::UNIT . 'lib_tests.php';
include_once test_paths::UNIT_READ . 'all_unit_read_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'word_url_tests.php';
include_once test_paths::UNIT_WRITE . 'horizontal_write_tests.php';
include_once test_paths::UNIT_WRITE . 'language_write_tests.php';

class all_unit_write_tests extends all_unit_read_tests
{

    function run_db_write_tests(all_tests $t): void
    {
        global $db_con;
        global $sys;

        // init
        $t_db = new test_db_load($this);
        $msg = new user_message();

        // start the test section (ts)
        $ts = 'db write start ';
        $this->header($ts);

        // switch to the test user
        // create the system user before the local user and admin to get the desired database id
        $usr = new user();
        $usr->load_by_profile_code(user_profiles::TEST, $msg);
        if ($usr->id <= 0) {

            // the first load intentionally fails on a fresh database
            // (the test user does not exist yet), so reset the message before the retry
            $msg->reset();

            // but only from localhost
            $ip_addr = '';
            if (array_key_exists(rest_ctrl::REMOTE_ADDR, $_SERVER)) {
                $ip_addr = $_SERVER[rest_ctrl::REMOTE_ADDR];
            }
            if ($ip_addr == users::SYSTEM_ADMIN_IP) {
                $db_con->import_system_users($msg);
            }

            $usr->load_by_profile_code(user_profiles::TEST, $msg);
        }

        if ($usr->id > 0) {

            // --------------------------------------
            // start testing the system functionality
            // --------------------------------------

            if ($sys->errors <= ERROR_LIMIT) {
                run_system_test($t);
                run_user_test($t);
            }

            // test the api write functionality
            // TODO Prio 2 activate
            //$this->test_api_write_no_rest_all();
            //$this->test_api_write_all();

            if ($sys->errors <= ERROR_LIMIT) {
                run_db_link_test($t);
                run_sandbox_test($t);
            }

            if ($sys->errors <= ERROR_LIMIT) {
                new lib_tests()->run($t); // test functions not yet split into single unit tests

                // create the test dataset to check the basic write functions
                $t->set_users();
                // creating the complete test dataset is a known one-time heavy operation, so reset the
                // section timer to avoid charging its duration to the first write test as a false timeout
                $t->reset_section_timer();

                // run the general db write tests
                new user_write_tests()->run($t);
                new user_log_write_tests()->run($t);
                new sys_log_write_tests()->run($t);
                new db_cache_page_write_tests()->run($t);
                new horizontal_write_tests()->run($t);

                // run object specific db write tests
                $t_db->create_test_db_entries($t);
                new word_write_tests()->run($t);
                new word_list_write_tests()->run($t);
                new verb_write_tests()->run($t);
                new triple_write_tests()->run($t);
                new phrase_write_tests()->run($t);
                new phrase_list_write_tests()->run($t);
                new group_write_tests()->run($t);
                new group_list_write_tests()->run($t);
                new graph_tests()->run($t);
                new term_write_tests()->run($t);
                //new term_list_tests()->run($t);
                new source_write_tests()->run($t);
                new ref_write_tests()->run($t);
                new value_write_tests()->run($t);
                //new value_list_write_tests()->run($t);
                new expression_write_tests()->run($t);
                new element_write_tests()->run($t);
                new element_write_tests()->run_list($t);
                new element_group_write_tests()->run($t);
                new formula_write_tests()->run($t);
                new formula_write_tests()->run_list($t);
                new formula_link_write_tests()->run($t);
                new formula_link_write_tests()->run_list($t);
                new formula_trigger_tests()->run($t);
                new result_write_tests()->run($t);
                // TODO Prio 1 activate
                //new result_write_tests()->run_list($t);
                new job_write_tests()->run($t);
                new job_write_tests()->run_list($t);
                new job_write_tests()->run_value_chain($t);
                new job_write_tests()->run_status_report($t);
                new view_write_tests()->run($t);
                new view_relation_write_tests()->run($this);
                new view_link_write_tests()->run($this);
                new component_write_tests()->run($t);
                new component_link_write_tests()->run($t);

                new api_write_tests()->run($t);
                new import_write_tests()->run($t);
                new xbrl_write_tests()->run($t);
                new import_upload_write_tests()->run($t);
                // the translations that are not part of the write test of one object
                new language_write_tests()->run($t);
                new export_write_tests()->run($t);
                // reads the live wikidata and refreshes the captured json of the wikidata cache folder
                if (INTEGRATION_TEST) {
                    new wikidata_write_tests()->run($t);
                }
                new update_put_write_tests()->run($t);

                // TODO Prio 2 activate
                // run_export_test($t);
                // run_permission_test ($t);

                // TODO Prio 2 add a test the checks if import returns the expected error messages e.g. if a triple has the name of a word

                run_legacy_test($t);
                run_math_test($t);
                //run_value_ui_test($t);
                //run_formula_ui_test($t);

                // TODO Prio 2 activate
                //$this->run_api_test();
                //run_word_ui_test($t);
                // TODO Prio 2 add a test to merge a separate opened phrase canton Zürich with Zurich (canton)
                run_word_display_test($t);

                // import_test_data() and import_base_data($usr) is intentionally not called here to keep test.php fast
                // run test_full_load.php to load all test data into the database
            }

            // testing cleanup to remove any remaining test records
            $msg->usr = $usr;
            $t->cleanup($msg);
            // final check that no test row is left in any table incl. the change log
            $t->check_cleanup($msg, library::class_to_name(sandbox::class));

            // start the integration tests by loading the base and sample data
            // TODO Prio 1 activate
            //run_import_test(unserialize(TEST_IMPORT_FILE_LIST), $t);

        }
    }

    /**
     * recreate the database to test the database setup script or end the script if the database may not be reset
     *
     * @param user_message $msg to collect the messages that should be shown to the user immediately
     * @return void
     */
    function run_db_recreate(user_message $msg): void
    {
        global $db_con;

        if (new db_check()->check_reset($db_con, $msg)) {
            $this->db_recreate($msg);
        } else {
            test_app::stop_refused_reset($msg);
        }
    }

    /**
     * recreate the database without a check, so called only by run_db_recreate
     *
     * @param user_message $msg to collect the messages that should be shown to the user immediately
     * @return void
     */
    private function db_recreate(user_message $msg): void
    {
        global $db_con;
        global $sys;

        // start the test section (ts)
        $ts = 'db write database recreation ';
        $this->header($ts);

        // create the testing users (needed for the reset db only run)
        $this->set_users();

        // drop all old database tables (the least dependent tables first), also of the sys_log, whose entries go to
        // the text error log until setup_db has filled it again
        $sys->sys_log_ready = false;
        $db_con->drop_table_list(def::DB_TABLE_LIST, $msg);
        // recreate the database as the virtual system user,
        // because this is a system call
        $setup_msg = new user_message(user::system());
        $db_con->setup_db($setup_msg);

        // the converted XBRL fileset of ABB 2013 is imported by setup_db itself as its last import
        // (import_file::import_xbrl_data), so a pod and every development reset have the same data
        // and the workflow tests do not depend on whether reset_db.php or test.php has run before

        // the 0.0.2 sample is part of every reset, so that the tests before and after the reset of the next run
        // e.g. the pages with all phrases of the unit tests read the same data
        new import_write_tests()->run_v002_sample($this);

        // the complete database recreation above is a known one-time heavy operation, so reset the
        // section timer to avoid charging its duration to the next test section as a false timeout
        $this->reset_section_timer();

    }

    /**
     * TODO Prio 1 add $msg parameter and fill the user_message with the warning and error messages and return true if successful
     * import all zukunft.com data via json files for the unit and db read testing
     * @param user $usr the user who should be owner of the data
     * @return string any error or warning message during import
     */
    function import_base_data(user $usr): string
    {
        $result = '';
        log_info('test import',
            sys_log_functions::IMPORT_TEST_CONFIG_NAME,
            'import of the some test json files',
            'import_test_files',
            $usr, true
        );

        $imf = new import_file();

        // import initial data used for the main demo pages e.g. the start page
        // the bare file names need the message path prepended (as in import_system_data)
        foreach (files::BASE_DATA_FILES as $filename) {
            $imp_msg = new user_message($usr); // a buffer per file, because only its last message is returned
            $imf->json_file(files::MESSAGE_PATH . $filename, $usr, $imp_msg, false);
            $this->count_import_warning($filename, $imp_msg);
            // TODO Prio 1 merge to the $msg parameter
            $result .= $imp_msg->get_last_message();
        }

        // import initial data used for the main demo pages e.g. the start page
        foreach (files::BASE_DATA_PATH_FILES as $filename) {
            $imp_msg = new user_message($usr); // a buffer per file, because only its last message is returned
            $imf->json_file($filename, $usr, $imp_msg, false);
            $this->count_import_warning($filename, $imp_msg);
            // TODO Prio 1 merge to the $msg parameter
            $result .= $imp_msg->get_last_message();
        }

        log_debug('import test data ... done');

        return $result;
    }

    /**
     * import all zukunft.com initial setup data vie json files
     * should not include data used for system testing to prevent volatile test data
     * @param user $usr the user who should be owner of the data
     * @param user_message $msg to collect the warning and error messages of all files
     * @return bool true if all files have been imported without error
     */
    function import_test_data(user $usr, user_message $msg): bool
    {
        log_info('test import',
            sys_log_functions::IMPORT_TEST_CONFIG_NAME,
            'import of the some test json files',
            'import_test_files',
            $usr, true
        );

        $imf = new import_file();

        // import json files to test the import and fill the database with initial data
        foreach (test_files::TEST_DATA_FILES as $filename) {
            $imp_msg = $msg->clone_reset(); // a buffer per file, because an error of one file must not stop the next
            $imf->json_file($filename, $usr, $imp_msg, false);
            $this->count_import_warning($filename, $imp_msg);
            $msg->merge($imp_msg);
        }

        // TODO Prio 3 test the import and if fine move these file to TEST_IMPORT_FILES
        // import JSON files that are not jet reviewed
        foreach (test_files::TEST_DATA_FILES_NOT_REVIEWED as $filename) {
            $imp_msg = $msg->clone_reset(); // a buffer per file, because an error of one file must not stop the next
            $imf->json_file($filename, $usr, $imp_msg, false);
            $this->count_import_warning($filename, $imp_msg);
            $msg->merge($imp_msg);
        }


        log_debug('import test ... done');

        return $msg->is_ok();
    }

    /**
     * count a file that is imported with a warning like a failed file, so that script/install.sh reports it
     *
     * @param string $filename the path of the imported file
     * @param user_message $imp_msg the messages of only this file
     */
    private function count_import_warning(string $filename, user_message $imp_msg): void
    {
        $txt = $this->import_warning_text($filename, $imp_msg);
        if ($txt != '') {
            log_err($txt);
        }
    }

    /**
     * display a message immediately to the user
     * @param string $txt the text that should be should to the user
     */
    function echo(string $txt): void
    {
        echo $txt;
        echo "\n";
    }

}