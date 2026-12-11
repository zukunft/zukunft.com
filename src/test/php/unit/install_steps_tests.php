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
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class install_steps_tests
{
    // the keys of an ansible task that runs a command or that imports the tasks of another file of the role
    const string ANSIBLE_COMMAND = 'ansible.builtin.command';
    const string ANSIBLE_IMPORT = 'ansible.builtin.import_tasks';
    // the key of the command of a task with arguments e.g. the composer install with its folder
    const string ANSIBLE_CMD = 'cmd';
    // a script of the program in a command of the role e.g. "php {{ zukunft_www_root }}/test/test.php" with its
    // sub-command e.g. "update-pinned-pages" of server_admin.sh
    const string ROLE_SCRIPT_PATTERN = '/\{\{ zukunft_www_root \}\}\/(\S+)( [a-z-]+)?/';
    // a call of a script of the program at the start of a line of install.sh e.g. php "$WWW_ROOT/test/test.php" or
    // "$WWW_ROOT/script/server_admin.sh" update-pinned-pages, so that a comment or the path of the sudoers entry is no step
    const string INSTALL_SCRIPT_PATTERN = '/^\s*(?:php )?"\$WWW_ROOT\/([^"]+)"( [a-z-]+)?/m';
    // the last step of an install, because the reset, the tests and the full load may change the ids of the views
    const string PINNED_PAGES_STEP = 'script/server_admin.sh update-pinned-pages';
    const string TEST_STEP = 'test/test.php';
    const string FULL_LOAD_STEP = 'test/test_full_load.php';
    // a call in install.sh that is switched off
    const string INSTALL_CALL_COMMENTED = '# php "$WWW_ROOT/test/test.php"';
    // a command of the role that runs no script of the program
    const string ROLE_COMMAND_COMPOSER = 'composer install --no-dev --no-interaction';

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
    }

    /**
     * @param string $task_file the path of a task file of the role e.g. test_files::ANSIBLE_MAIN_TASKS
     * @return array the scripts of the program that the tasks of the file and of the task files that it imports run,
     *               in the order of the tasks e.g. ["test/reset_db.php", "test/test.php"]
     */
    private function role_steps(string $task_file): array
    {
        $tasks = yaml_parse_file($task_file);
        $result = [];
        foreach (is_array($tasks) ? $tasks : [] as $task) {
            $import = (string)($task[self::ANSIBLE_IMPORT] ?? '');
            if ($import != '') {
                $import_file = dirname($task_file) . DIRECTORY_SEPARATOR . $import;
                $result = array_merge($result, $this->role_steps($import_file));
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
