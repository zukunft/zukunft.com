<?php

/*

    test/unit/install_steps_tests.php - unit testing of the steps of the install of a pod
    ---------------------------------

    script/install.sh installs a pod on the server itself and the ansible role of deploy/ansible from another computer,
    so both run the same scripts of the program in the same order e.g. the update of the pinned pages as the last step
    that changes the pod and the check of the installed pod (test/test_installation.php) and of its pages
    (bin/pod_check.php) as the last steps; the check names each row with a code id that differs from the list.csv of
    its class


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
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_COMPONENT . 'component_type.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST_FIELDS . 'component_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';
include_once paths::SHARED_TYPES . 'component_types.php';
include_once paths::SHARED . 'library.php';
include_once test_paths::CREATE . 'test_pinned_ids.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component_type;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\create\test_pinned_ids;
use Zukunft\ZukunftCom\test\php\utils\test_base;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class install_steps_tests
{
    // the keys of an ansible task that runs a command or that imports the tasks of another file of the role
    const string ANSIBLE_COMMAND = 'ansible.builtin.command';
    const string ANSIBLE_IMPORT = 'ansible.builtin.import_tasks';
    // the key of the tasks of a block e.g. the one whose rescue names the task that has stopped the install
    const string ANSIBLE_BLOCK = 'block';
    // the key of the command of a task with arguments e.g. the composer install with its folder
    const string ANSIBLE_CMD = 'cmd';
    // the key of the condition of a task and the conditions of an initial install with and without the tests
    const string ANSIBLE_WHEN = 'when';
    const string WHEN_INITIAL = 'zukunft_initial_install';
    const string WHEN_INITIAL_TESTS = self::WHEN_INITIAL . ' and zukunft_run_tests';
    // a script of the program in a command of the role e.g. "php {{ zukunft_www_root }}/test/test.php" with its
    // sub-command e.g. "update-pinned-pages" of server_admin.sh
    const string ROLE_SCRIPT_PATTERN = '/\{\{ zukunft_www_root \}\}\/(\S+)( [a-z-]+)?/';
    // a call of a script of the program at the start of a line of install.sh e.g. php "$WWW_ROOT/test/test.php",
    // the same call whose errors are counted (runAndCountErrors) or "$WWW_ROOT/script/server_admin.sh"
    // update-pinned-pages, so that a comment or the path of the sudoers entry is no step
    const string INSTALL_SCRIPT_PATTERN = '/^\s*(?:runAndCountErrors )?(?:php )?"\$WWW_ROOT\/([^"]+)"( [a-z-]+)?/m';
    // the line of the summary of a php script that names its errors e.g. "3 test errors", as the role counts it,
    // because the php scripts end with the exit code 0 also after an error
    const string ROLE_ERRORS_PATTERN = '^([0-9]+) (?:test|internal) errors$';
    // the same line as install.sh counts it with awk, which has no group without capture
    const string INSTALL_ERRORS_PATTERN = '^[0-9]+ (test|internal) errors';
    // the errors of the summary of a php script for the test of the count
    const int SAMPLE_TEST_ERRORS = 3;
    const int SAMPLE_INTERNAL_ERRORS = 2;
    // a line of the output that names a number of errors within the text of an error, so no line of the summary
    const string SAMPLE_ERROR_TEXT = 'ERROR internal the import has stopped after 3 test errors';
    // the last step of an install that changes the pod, because the reset, the tests and the full load may change the
    // ids of the views
    const string PINNED_PAGES_STEP = 'script/server_admin.sh update-pinned-pages';
    // the check of the installed pod without a change of its database and the check of its pages by http
    const string INSTALLATION_CHECK_STEP = 'test/test_installation.php';
    const string POD_CHECK_STEP = 'bin/pod_check.php';
    // the last steps of an install, because they check the pod as the install has left it: first its database, then
    // its pages, whose call may write e.g. a session or the page cache
    const array CHECK_STEPS = [self::INSTALLATION_CHECK_STEP, self::POD_CHECK_STEP];
    const string TEST_STEP = 'test/test.php';
    const string FULL_LOAD_STEP = 'test/test_full_load.php';
    // a call in install.sh that is switched off
    const string INSTALL_CALL_COMMENTED = '# php "$WWW_ROOT/test/test.php"';
    // a function of install.sh e.g. "testZukunft() {" with its lines up to the "}" at the start of a line
    const string INSTALL_FUNCTION_PATTERN = '/^(\w+)\(\) \{\n(.*?)^\}/ms';
    // a line that only calls a function e.g. "    testZukunft", so neither a comment nor a command with arguments
    const string INSTALL_CALL_PATTERN = '/^\s*(\w+)\s*$/m';
    // the function of install.sh that calls the steps of the install
    const string INSTALL_MAIN = 'main';
    // a function of install.sh that runs a script of the program, whose call in main is switched off by a comment
    const string INSTALL_FUNCTION_UNCALLED = 'testInstallation';
    const string INSTALL_FUNCTION_COMMENTED = "main() {\n    #" . self::INSTALL_FUNCTION_UNCALLED . "\n}\n\n"
        . self::INSTALL_FUNCTION_UNCALLED . "() {\n"
        . '    runAndCountErrors php "$WWW_ROOT/' . self::INSTALLATION_CHECK_STEP . '"' . "\n}\n";
    // a command of the role that runs no script of the program
    const string ROLE_COMMAND_COMPOSER = 'composer install --no-dev --no-interaction';
    // the line of the sudoers entry of the web user with its commands and the path of the script in each command, which
    // is "$ADMIN_SCRIPT" in install.sh and "{{ zukunft_www_root }}/script/server_admin.sh" in the role
    const string SUDO_ENTRY_PATTERN = '/^.* ALL=\(root\) NOPASSWD: (.*)$/m';
    const string SUDO_SCRIPT_PATTERN = '/(\$ADMIN_SCRIPT|\{\{ zukunft_www_root \}\}\/script\/server_admin\.sh) /';
    // the only sub-commands of server_admin.sh that the web user may run as root
    const array SUDO_COMMANDS = ['update-program', 'upgrade-database', 'update-pinned-pages'];
    const string SUDO_WILDCARD = 'update-program *';
    const string SAMPLE_SUDO_WILDCARD = '$WEB_USER ALL=(root) NOPASSWD: $ADMIN_SCRIPT ' . self::SUDO_WILDCARD;
    // the question of install.sh for the database user and its creation, because a second install keeps the user,
    // so creating it again fails and counts as an error, while the role ensures the user (postgresql_user)
    const string INSTALL_USER_CHECK = 'SELECT 1 FROM pg_roles WHERE rolname';
    const string INSTALL_USER_CREATE = 'CREATE USER';
    // the password of the .env for a user of an earlier install, so that the pod can log in after a change
    const string INSTALL_USER_PASSWORD = 'ALTER USER';
    // a creation of the database user without the question whether it exists
    const string SAMPLE_USER_CREATE = 'sudo -u postgres psql -c "CREATE USER zukunft_user;"';
    // a second creation of the user that the first question does not cover
    const string SAMPLE_USER_CREATE_TWICE = self::INSTALL_USER_CHECK . "\n" . self::SAMPLE_USER_CREATE . "\n"
        . self::SAMPLE_USER_CREATE;
    // the fields of a view that the check of the rows with a code id reads, as a list.csv names them, and the same
    // fields in another order, because the check finds the name and the code id by the header
    const array SAMPLE_VIEW_HEADER = [view_fields::FLD_ID, view_fields::FLD_NAME, fields::FLD_CODE_ID];
    const array SAMPLE_VIEW_HEADER_SWAPPED = [view_fields::FLD_ID, fields::FLD_CODE_ID, view_fields::FLD_NAME];
    // the calculator view of the seed, the same view with the id of the word view as on zukunft.com, renamed, in the
    // order of the swapped header and without its code id
    const array SAMPLE_VIEW_ROW = [views::CALCULATOR_ID, views::CALCULATOR_NAME, views::CALCULATOR];
    const array SAMPLE_VIEW_ROW_MOVED = [views::WORD_ID, views::CALCULATOR_NAME, views::CALCULATOR];
    const array SAMPLE_VIEW_ROW_RENAMED = [views::CALCULATOR_ID, views::CALCULATOR_EDITOR_NAME, views::CALCULATOR];
    const array SAMPLE_VIEW_ROW_SWAPPED = [views::CALCULATOR_ID, views::CALCULATOR, views::CALCULATOR_NAME];
    const array SAMPLE_VIEW_ROW_NO_CODE = [views::CALCULATOR_ID, views::CALCULATOR_NAME, ''];
    // the fields of a type, whose name is the type name, and the system title type with the name of another type
    const array SAMPLE_TYPE_HEADER = [component_fields::FLD_TYPE, fields::FLD_TYPE_NAME, fields::FLD_CODE_ID];
    const array SAMPLE_TYPE_ROW = [
        component_types::SYSTEM_TITLE_ID, component_types::SYSTEM_TITLE, component_types::SYSTEM_TITLE];
    const array SAMPLE_TYPE_ROW_RENAMED = [
        component_types::SYSTEM_TITLE_ID, component_types::SYSTEM_TITLE_OBJECT_NAMED, component_types::SYSTEM_TITLE];
    // what the check of the rows with a code id names for each difference of the samples
    const string CODE_ID_MOVED = views::CALCULATOR . ' is ' . views::WORD_ID . ' ' . views::CALCULATOR_NAME
        . ' not ' . views::CALCULATOR_ID . ' ' . views::CALCULATOR_NAME . '; ';
    const string CODE_ID_RENAMED = views::CALCULATOR . ' is ' . views::CALCULATOR_ID . ' '
        . views::CALCULATOR_EDITOR_NAME . ' not ' . views::CALCULATOR_ID . ' ' . views::CALCULATOR_NAME . '; ';
    const string CODE_ID_MISSING = views::CALCULATOR . ' is missing, expected ' . views::CALCULATOR_ID . ' '
        . views::CALCULATOR_NAME . '; ';
    const string CODE_ID_UNEXPECTED = views::CALCULATOR . ' is ' . views::CALCULATOR_ID . ' '
        . views::CALCULATOR_NAME . ', but not expected; ';
    const string CODE_ID_TYPE_RENAMED = component_types::SYSTEM_TITLE . ' is ' . component_types::SYSTEM_TITLE_ID
        . ' ' . component_types::SYSTEM_TITLE_OBJECT_NAMED . ' not ' . component_types::SYSTEM_TITLE_ID . ' '
        . component_types::SYSTEM_TITLE . '; ';
    // the two rows of a code id, which the database allows, because it has no unique index on the code id of a view
    const string CODE_ID_REPEATED_ROWS = views::WORD_ID . ' ' . views::CALCULATOR_NAME . test_pinned_ids::ROWS_AND
        . views::CALCULATOR_ID . ' ' . views::CALCULATOR_NAME;
    const string CODE_ID_REPEATED = views::CALCULATOR . ' is ' . self::CODE_ID_REPEATED_ROWS . ' not '
        . views::CALCULATOR_ID . ' ' . views::CALCULATOR_NAME . '; ';
    const string CODE_ID_REPEATED_BOTH = views::CALCULATOR . ' is ' . self::CODE_ID_REPEATED_ROWS
        . test_pinned_ids::CODE_ID_ONE_ROW . '; ';

    function run(test_cleanup $t): void
    {
        // start the test section (ts)
        $ts = 'unit install steps ';
        $t->header($ts);

        $t->subheader($ts . 'ansible role and install.sh');
        // e.g. the full load added only to the role would else be missing on a pod installed by install.sh
        $test_name = 'the ansible role and install.sh run the same scripts of the program in the same order';
        $role_steps = $this->role_steps(test_files::ANSIBLE_MAIN_TASKS);
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $install_steps = $this->install_steps($install_text);
        $t->assert($test_name, $install_steps, $role_steps);
        $test_name = '... with the full load after the tests';
        $test_pos = array_search(self::TEST_STEP, $role_steps, true);
        $load_pos = array_search(self::FULL_LOAD_STEP, $role_steps, true);
        $t->assert_true($test_name, $test_pos !== false and $load_pos > $test_pos);
        $test_name = '... and the update of the pinned pages as the last step that changes the pod';
        $steps_before_check = array_slice($role_steps, 0, -count(self::CHECK_STEPS));
        $last_change = (string)end($steps_before_check);
        $t->assert($test_name, $last_change, self::PINNED_PAGES_STEP);
        // like install.sh, because prod runs no tests, but its ids also differ from those of the repository
        $test_name = '... in every initial install, also on prod';
        $condition = $this->step_condition(test_files::ANSIBLE_MAIN_TASKS, self::PINNED_PAGES_STEP);
        $t->assert($test_name, $condition, self::WHEN_INITIAL);
        // negative: the full load needs the tests, so it never runs on prod
        $test_name = '... but the full load only with the tests';
        $condition = $this->step_condition(test_files::ANSIBLE_MAIN_TASKS, self::FULL_LOAD_STEP);
        $t->assert($test_name, $condition, self::WHEN_INITIAL_TESTS);
        // e.g. the ids of the views and the pages that the update of the pinned pages has written are checked after it
        $test_name = '... followed by the check of the installed pod and of its pages as the last steps';
        $check_steps = array_slice($role_steps, -count(self::CHECK_STEPS));
        $t->assert($test_name, $check_steps, self::CHECK_STEPS);
        // e.g. the check of the installed pod, whose call was switched off, still counted as a step of install.sh
        $test_name = 'main of install.sh calls each function that runs a script of the program';
        $uncalled = $this->uncalled_step_functions($install_text);
        $t->assert($test_name, $uncalled, []);
        // negative: e.g. a test run that is switched off is not run on a new pod
        $test_name = '... but a function whose call in main is switched off by a comment is found';
        $uncalled = $this->uncalled_step_functions(self::INSTALL_FUNCTION_COMMENTED);
        $t->assert($test_name, $uncalled, [self::INSTALL_FUNCTION_UNCALLED]);
        $test_name = '... and a commented call in install.sh is no step';
        $commented_steps = $this->install_steps(self::INSTALL_CALL_COMMENTED);
        $t->assert($test_name, $commented_steps, []);
        $test_name = '... and a command of the role without a script of the program e.g. the composer install';
        $composer_steps = $this->role_command_steps(self::ROLE_COMMAND_COMPOSER);
        $t->assert($test_name, $composer_steps, []);

        $t->subheader($ts . 'commands of the web user as root');
        // any other command or a parameter that the web user can choose would widen the rights of the web user
        $test_name = 'install.sh allows the web user exactly the three pinned commands of server_admin.sh as root';
        $t->assert($test_name, $this->sudo_commands($install_text), self::SUDO_COMMANDS);
        $test_name = '... and the ansible role the same';
        $role_text = (string)file_get_contents(test_files::ANSIBLE_PROGRAM_TASKS);
        $t->assert($test_name, $this->sudo_commands($role_text), self::SUDO_COMMANDS);
        // negative: a command with a wildcard, which allows any parameter, is found
        $test_name = '... but an entry with a wildcard differs';
        $t->assert($test_name, $this->sudo_commands(self::SAMPLE_SUDO_WILDCARD), [self::SUDO_WILDCARD]);

        $t->subheader($ts . 'second install');
        // e.g. a second install would else end with "finished with 1 error(s)" by the existing database user
        $test_name = 'install.sh asks for the database user before it creates it, like the role ensures the user';
        $t->assert($test_name, $this->creates_user_unchecked($install_text), false);
        // negative: a creation without the question is found
        $test_name = '... but a script that creates the user without asking is found';
        $t->assert($test_name, $this->creates_user_unchecked(self::SAMPLE_USER_CREATE), true);
        $test_name = '... also a second creation that the question of the first does not cover';
        $t->assert($test_name, $this->creates_user_unchecked(self::SAMPLE_USER_CREATE_TWICE), true);
        // e.g. a pod of an earlier install would else not log in with the password of a new .env
        $test_name = 'install.sh sets the password of the .env for the user of an earlier install';
        $t->assert($test_name, $this->updates_user_password($install_text), true);
        // negative: a script that only creates the user keeps the old password
        $test_name = '... but a script that only creates the user does not';
        $t->assert($test_name, $this->updates_user_password(self::SAMPLE_USER_CREATE), false);

        $t->subheader($ts . 'result of the install');
        // e.g. a renamed summary line of the test run would else let every install end with "finished successfully"
        $test_name = 'the install counts the test and the internal errors of the summary of a php script';
        $summary = $this->summary_sample();
        $expected = self::SAMPLE_TEST_ERRORS + self::SAMPLE_INTERNAL_ERRORS;
        $t->assert($test_name, $this->reported_errors($summary), $expected);
        $test_name = '... with the pattern of the ansible role';
        $role_text = (string)file_get_contents(test_files::ANSIBLE_MAIN_TASKS);
        $t->assert_text_contains($test_name, $role_text, self::ROLE_ERRORS_PATTERN);
        $test_name = '... and of install.sh';
        $t->assert_text_contains($test_name, $install_text, self::INSTALL_ERRORS_PATTERN);
        // negative: only a line of the summary is counted, not a number of errors that the text of an error names
        $test_name = '... but not the errors named within the text of an error';
        $t->assert($test_name, $this->reported_errors(self::SAMPLE_ERROR_TEXT), 0);

        $t->subheader($ts . 'check of an installed pod');
        $t_pin = new test_pinned_ids();
        $seed = $this->csv_sample(self::SAMPLE_VIEW_HEADER, [self::SAMPLE_VIEW_ROW]);
        // e.g. on zukunft.com the calculator has the id of the word view, so each link with the pinned id fails
        $test_name = 'a row with a code id and another id than in the list.csv is named';
        $moved = $this->csv_sample(self::SAMPLE_VIEW_HEADER, [self::SAMPLE_VIEW_ROW_MOVED]);
        $diff = $t_pin->code_id_diff($seed, $moved, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_MOVED);
        $test_name = '... also with another name';
        $renamed = $this->csv_sample(self::SAMPLE_VIEW_HEADER, [self::SAMPLE_VIEW_ROW_RENAMED]);
        $diff = $t_pin->code_id_diff($seed, $renamed, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_RENAMED);
        $test_name = '... and a missing row';
        $empty = $this->csv_sample(self::SAMPLE_VIEW_HEADER, []);
        $diff = $t_pin->code_id_diff($seed, $empty, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_MISSING);
        $test_name = '... and a row that the list.csv does not have';
        $diff = $t_pin->code_id_diff($empty, $seed, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_UNEXPECTED);
        $test_name = '... and a type with another name';
        $type_seed = $this->csv_sample(self::SAMPLE_TYPE_HEADER, [self::SAMPLE_TYPE_ROW]);
        $type_renamed = $this->csv_sample(self::SAMPLE_TYPE_HEADER, [self::SAMPLE_TYPE_ROW_RENAMED]);
        $diff = $t_pin->code_id_diff($type_seed, $type_renamed, component_type::class);
        $t->assert($test_name, $diff, self::CODE_ID_TYPE_RENAMED);
        // e.g. a second calculator view, of which the code selects one by chance
        $test_name = '... and a second row of a code id';
        $repeated = $this->csv_sample(self::SAMPLE_VIEW_HEADER, [self::SAMPLE_VIEW_ROW_MOVED, self::SAMPLE_VIEW_ROW]);
        $diff = $t_pin->code_id_diff($seed, $repeated, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_REPEATED);
        $test_name = '... also if the list.csv has the second row too';
        $diff = $t_pin->code_id_diff($repeated, $repeated, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_REPEATED_BOTH);
        // negative: the same rows are no difference, also with the fields in another order
        $test_name = 'the same rows with a code id are no difference';
        $diff = $t_pin->code_id_diff($seed, $seed, view::class);
        $t->assert($test_name, $diff, '');
        $test_name = '... also with the fields in another order';
        $swapped = $this->csv_sample(self::SAMPLE_VIEW_HEADER_SWAPPED, [self::SAMPLE_VIEW_ROW_SWAPPED]);
        $diff = $t_pin->code_id_diff($seed, $swapped, view::class);
        $t->assert($test_name, $diff, '');
        $test_name = '... and a row without code id is not compared, because the code selects no such row';
        $no_code = $this->csv_sample(self::SAMPLE_VIEW_HEADER, [self::SAMPLE_VIEW_ROW_NO_CODE]);
        $diff = $t_pin->code_id_diff($no_code, $empty, view::class);
        $t->assert($test_name, $diff, '');
        $test_name = '... and two rows without code id are no second row of a code id';
        $no_code_rows = [self::SAMPLE_VIEW_ROW_NO_CODE, self::SAMPLE_VIEW_ROW_NO_CODE];
        $no_code_twice = $this->csv_sample(self::SAMPLE_VIEW_HEADER, $no_code_rows);
        $diff = $t_pin->code_id_diff($no_code_twice, $no_code_twice, view::class);
        $t->assert($test_name, $diff, '');
    }

    /**
     * @param array $header the field names of the rows e.g. the id, the name and the code id of a view
     * @param array $rows the fields of each row in the order of the header
     * @return array the csv lines starting with the header line, as a list.csv or the read of the database gives them
     */
    private function csv_sample(array $header, array $rows): array
    {
        $lib = new library();
        $result = [$lib->csv_line($header) . "\n"];
        foreach ($rows as $row) {
            $result[] = $lib->csv_line($row) . "\n";
        }
        return $result;
    }

    /**
     * @param string $script the text of an install script e.g. of install.sh
     * @return bool true if the script creates the database user once without asking first whether it exists, which
     *              fails on a second install
     */
    private function creates_user_unchecked(string $script): bool
    {
        $result = false;
        $parts = explode(self::INSTALL_USER_CREATE, $script);
        // each creation asks on its own: the text back to the creation before it has the question
        $before_lst = array_slice($parts, 0, -1);
        foreach ($before_lst as $before) {
            if (!str_contains($before, self::INSTALL_USER_CHECK)) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @param string $script the text of an install script e.g. of install.sh
     * @return bool true if the script sets the password of the database user after asking whether it exists, so that
     *              a user of an earlier install gets the password of the .env
     */
    private function updates_user_password(string $script): bool
    {
        $check_pos = strpos($script, self::INSTALL_USER_CHECK);
        // the last, because any of them after the question sets the password
        $password_pos = strrpos($script, self::INSTALL_USER_PASSWORD);
        $result = ($check_pos !== false and $password_pos > $check_pos);
        return $result;
    }

    /**
     * @return string the end of the summary of a php script of the install e.g. of test.php with its two error lines
     */
    private function summary_sample(): string
    {
        $lines = [
            self::SAMPLE_TEST_ERRORS . test_base::SUMMARY_TEST_ERRORS,
            self::SAMPLE_INTERNAL_ERRORS . test_base::SUMMARY_INTERNAL_ERRORS,
        ];
        $result = implode("\n", $lines) . "\n";
        return $result;
    }

    /**
     * @param string $output the output of a php script of the install e.g. of test.php
     * @return int the errors that the summary in the output names, counted like the ansible role counts them
     */
    private function reported_errors(string $output): int
    {
        preg_match_all('/' . self::ROLE_ERRORS_PATTERN . '/m', $output, $matches);
        $result = array_sum(array_map('intval', $matches[1]));
        return $result;
    }

    /**
     * @param string $task_file the path of a task file of the role e.g. test_files::ANSIBLE_MAIN_TASKS
     * @return array the scripts of the program that the tasks of the file and of the task files that it imports run,
     *               in the order of the tasks e.g. ["test/reset_db.php", "test/test.php"]
     */
    private function role_steps(string $task_file): array
    {
        $tasks = yaml_parse_file($task_file);
        $result = $this->tasks_steps(is_array($tasks) ? $tasks : [], dirname($task_file));
        return $result;
    }

    /**
     * @param array $tasks the tasks of a task file of the role or of a block
     * @param string $task_dir the folder of the task file, which has the files that the tasks import
     * @return array the scripts of the program that the tasks run, in the order of the tasks
     */
    private function tasks_steps(array $tasks, string $task_dir): array
    {
        $result = [];
        foreach ($tasks as $task) {
            $import = (string)($task[self::ANSIBLE_IMPORT] ?? '');
            $block = $task[self::ANSIBLE_BLOCK] ?? [];
            if ($import != '') {
                $import_file = $task_dir . DIRECTORY_SEPARATOR . $import;
                $result = array_merge($result, $this->role_steps($import_file));
            } elseif ($block != []) {
                // only the tasks of the block, because its rescue only names the task that has stopped the install
                $result = array_merge($result, $this->tasks_steps($block, $task_dir));
            } else {
                $command = $this->task_command($task);
                $result = array_merge($result, $this->role_command_steps($command));
            }
        }
        return $result;
    }

    /**
     * @param string $task_file the path of the task file of the role with the block of the install
     * @param string $step a script of the program that a task of the block runs e.g. self::PINNED_PAGES_STEP
     * @return string the condition of the task, '' if the task has none or if no task runs the script
     */
    private function step_condition(string $task_file, string $step): string
    {
        $tasks = yaml_parse_file($task_file);
        $result = '';
        foreach ($tasks[0][self::ANSIBLE_BLOCK] ?? [] as $task) {
            $steps = $this->role_command_steps($this->task_command($task));
            if (in_array($step, $steps)) {
                $result = (string)($task[self::ANSIBLE_WHEN] ?? '');
            }
        }
        return $result;
    }

    /**
     * @param array $task a task of the role
     * @return string the command that the task runs, '' if it runs none
     */
    private function task_command(array $task): string
    {
        $command = $task[self::ANSIBLE_COMMAND] ?? '';
        // e.g. the composer install, whose command has its folder as an argument
        if (is_array($command)) {
            $command = $command[self::ANSIBLE_CMD] ?? '';
        }
        return (string)$command;
    }

    /**
     * @param string $command a command of the role e.g. "php {{ zukunft_www_root }}/test/test.php"
     * @return array the scripts of the program that the command runs, each with its sub-command e.g. ["test/test.php"]
     */
    private function role_command_steps(string $command): array
    {
        preg_match_all(self::ROLE_SCRIPT_PATTERN, $command, $matches, PREG_SET_ORDER);
        return array_map(fn(array $match) => $match[1] . ($match[2] ?? ''), $matches);
    }

    /**
     * @param string $script the text of install.sh
     * @return array the scripts of the program that install.sh runs, each with its sub-command, in the order of the
     *               lines e.g. ["test/reset_db.php", "test/test.php"]
     */
    private function install_steps(string $script): array
    {
        preg_match_all(self::INSTALL_SCRIPT_PATTERN, $script, $matches, PREG_SET_ORDER);
        $steps = array_map(fn(array $match) => $match[1] . ($match[2] ?? ''), $matches);
        // install.sh runs the tests twice until the errors of the first run are fixed (testZukunft), which is one step
        return array_values(array_unique($steps));
    }

    /**
     * @param string $script the text of install.sh or of the tasks of the role
     * @return array the commands that the sudoers entries allow the web user, each without the path of server_admin.sh,
     *               so that a command of another script keeps its path
     */
    private function sudo_commands(string $script): array
    {
        preg_match_all(self::SUDO_ENTRY_PATTERN, $script, $matches);
        $commands = explode(', ', implode(', ', $matches[1]));
        return preg_replace(self::SUDO_SCRIPT_PATTERN, '', $commands);
    }

    /**
     * @param string $script the text of install.sh
     * @return array the names of the functions of install.sh that run a script of the program, but that main does not
     *               call e.g. because the call is switched off by a comment
     */
    private function uncalled_step_functions(string $script): array
    {
        preg_match_all(self::INSTALL_FUNCTION_PATTERN, $script, $matches, PREG_SET_ORDER);
        // the lines of each function by its name
        $bodies = array_column($matches, 2, 1);
        $main = '';
        if (array_key_exists(self::INSTALL_MAIN, $bodies)) {
            $main = $bodies[self::INSTALL_MAIN];
        }
        preg_match_all(self::INSTALL_CALL_PATTERN, $main, $calls);
        $result = [];
        foreach ($bodies as $name => $body) {
            if ($this->install_steps($body) != [] and !in_array($name, $calls[1])) {
                $result[] = $name;
            }
        }
        return $result;
    }

}
