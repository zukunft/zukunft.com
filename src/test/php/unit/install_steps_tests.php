<?php

/*

    test/unit/install_steps_tests.php - unit testing of the steps of the install of a pod
    ---------------------------------

    script/install.sh installs a pod on the server itself and the ansible role of deploy/ansible from another computer,
    so both run the same scripts of the program in the same order e.g. the update of the pinned pages as the last step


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

use Zukunft\ZukunftCom\test\php\const\files as test_files;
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
    // the last step of an install, because the reset, the tests and the full load may change the ids of the views
    const string PINNED_PAGES_STEP = 'script/server_admin.sh update-pinned-pages';
    const string TEST_STEP = 'test/test.php';
    const string FULL_LOAD_STEP = 'test/test_full_load.php';
    // a call in install.sh that is switched off
    const string INSTALL_CALL_COMMENTED = '# php "$WWW_ROOT/test/test.php"';
    // a command of the role that runs no script of the program
    const string ROLE_COMMAND_COMPOSER = 'composer install --no-dev --no-interaction';
    // the question of install.sh for the database user and its creation, because a second install keeps the user,
    // so creating it again fails and counts as an error, while the role ensures the user (postgresql_user)
    const string INSTALL_USER_CHECK = 'SELECT 1 FROM pg_roles WHERE rolname';
    const string INSTALL_USER_CREATE = 'CREATE USER';
    // a creation of the database user without the question whether it exists
    const string SAMPLE_USER_CREATE = 'sudo -u postgres psql -c "CREATE USER zukunft_user;"';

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
        $test_name = '... and the update of the pinned pages as the last step';
        $last_step = (string)end($role_steps);
        $t->assert($test_name, $last_step, self::PINNED_PAGES_STEP);
        // negative: e.g. a test run that is switched off is not run on a new pod
        $test_name = '... but a commented call in install.sh is no step';
        $commented_steps = $this->install_steps(self::INSTALL_CALL_COMMENTED);
        $t->assert($test_name, $commented_steps, []);
        $test_name = '... and a command of the role without a script of the program e.g. the composer install';
        $composer_steps = $this->role_command_steps(self::ROLE_COMMAND_COMPOSER);
        $t->assert($test_name, $composer_steps, []);

        $t->subheader($ts . 'second install');
        // e.g. a second install would else end with "finished with 1 error(s)" by the existing database user
        $test_name = 'install.sh asks for the database user before it creates it, like the role ensures the user';
        $t->assert($test_name, $this->creates_user_unchecked($install_text), false);
        // negative: a creation without the question is found
        $test_name = '... but a script that creates the user without asking is found';
        $t->assert($test_name, $this->creates_user_unchecked(self::SAMPLE_USER_CREATE), true);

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
    }

    /**
     * @param string $script the text of an install script e.g. of install.sh
     * @return bool true if the script creates the database user without asking first whether it exists, which fails
     *              on a second install
     */
    private function creates_user_unchecked(string $script): bool
    {
        $check_pos = strpos($script, self::INSTALL_USER_CHECK);
        $create_pos = strpos($script, self::INSTALL_USER_CREATE);
        $checked = ($check_pos !== false and $check_pos < $create_pos);
        $result = ($create_pos !== false and !$checked);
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

}
