<?php

/*

    test/php/utils/test_processes.php - run groups of db read tests beside the unit tests
    ---------------------------------

    $prc is the suggested var name

    each group runs in a php process of its own (test/test_group.php), because the unit tests replace the global
    database connection and types by dummies and a forked process would share the database connection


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

namespace Zukunft\ZukunftCom\test\php\utils;

use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

class test_processes
{

    // the group that writes the test rows and the types row of db_cache that all pages read, so it runs alone
    // before the others; not in the main process, because it fills the global cache with the data of the database
    const string SYSTEM = 'system';
    // the groups of system_views_read_tests and the phrase data tests, which only read
    const string VIEWS = 'views';
    const string PORTFOLIO = 'portfolio';
    const string NPP = 'npp';
    const string TABLES = 'tables';
    const string PHRASE_DATA = 'phrase_data';
    const array PARALLEL = [self::VIEWS, self::PORTFOLIO, self::NPP, self::TABLES, self::PHRASE_DATA];
    const array ALL = [self::SYSTEM, ...self::PARALLEL];

    const string SCRIPT = test_paths::SCRIPTS . 'test_group.php';
    // the prefix of the temp files with the output and the result of a group
    const string FILE_PREFIX = 'zukunft_test_group_';
    // the result file of a group that has logged in, but not yet ended
    const string STARTED = '{}';
    // the time in front of each line of the output (text_log::time_stamp)
    const string TIME_PATTERN = '/^\d{3,}\.\d{4}(?= )/m';
    const string TIME_FORMAT = '%08.4f';
    // the microseconds between two checks if a group has logged in or ended
    const int POLL = 100000;

    // the process, the output file, the result file and the start time of each group that has not been reported
    private array $started = [];
    private bool $complete = true;

    /**
     * run the system group and start the parallel groups
     *
     * @param test_base $t the main test run that reports the results of the system group
     * @return void
     */
    function start(test_base $t): void
    {
        $this->start_group($t, self::SYSTEM);
        $this->finish($t);
        foreach (self::PARALLEL as $group) {
            $this->start_group($t, $group);
        }
        // the main run with the unit tests is one of the groups that run at the same time
        $t->set_parallel_groups(self::groups_at_once(self::PARALLEL[0]));
    }

    /**
     * @param string $group the name of a group e.g. npp
     * @return int the test groups that run at the same time as the given one incl. the main run, 1 for the system
     *             group, which runs alone, so that a test gets the time limit of all groups (test_base::timeout_limit)
     */
    static function groups_at_once(string $group): int
    {
        $result = 1;
        if (in_array($group, self::PARALLEL)) {
            $result = count(self::PARALLEL) + 1;
        }
        return $result;
    }

    /**
     * wait for all started groups, write their outputs one after the other to the log and add their results
     *
     * @param test_base $t the main test run that reports the results
     * @return void
     */
    function finish(test_base $t): void
    {
        global $log_txt;

        // the group that has ended first is written first, so that the times of the log are as ordered as possible
        $ended = [];
        $running = array_keys($this->started);
        while ($running != []) {
            $ended = [...$ended, ...array_filter($running, fn(string $group) => !$this->is_running($group))];
            $running = array_diff($running, $ended);
            if ($running != []) {
                $t->progress('waiting for the test groups ' . implode(', ', $running));
                usleep(self::POLL);
            }
        }
        foreach ($ended as $group) {
            [$process, $output_file, $result_file, $start_time] = $this->started[$group];
            if (is_resource($process)) {
                proc_close($process);
            }
            echo $this->shift_time(file_get_contents($output_file), $start_time - $log_txt->start_time());
            // the wait for the group is no time of this test
            $t->reset_section_timer();
            $test_name = 'the test group ' . $group . ' has ended with a result';
            $t->assert_true($test_name, $this->add_result($t, file_get_contents($result_file)));
            unlink($output_file);
            unlink($result_file);
        }
        $this->started = [];
        // the tests after the groups run alone
        $t->set_parallel_groups(1);
    }

    /**
     * @return bool true if all groups have sent their result, so that a snapshot no group has written is unused
     */
    function is_complete(): bool
    {
        return $this->complete;
    }

    /**
     * add the result of one group to the main run
     *
     * @param test_base $t the main test run
     * @param string $json the result file of the group as written by test/test_group.php
     * @return bool false if the group has ended without a complete result e.g. by a fatal error
     */
    function add_result(test_base $t, string $json): bool
    {
        $results = json_decode($json, true);
        $result = (is_array($results) and $t->add_results($results));
        $this->complete = ($this->complete and $result);
        return $result;
    }

    /**
     * @param string $output the output of a group, whose times start with zero
     * @param float $seconds the start of the group in seconds since the start of the main log
     * @return string the output with the times of the main log
     */
    function shift_time(string $output, float $seconds): string
    {
        return preg_replace_callback(self::TIME_PATTERN,
            fn(array $match) => sprintf(self::TIME_FORMAT, (float)$match[0] + $seconds), $output);
    }

    /**
     * start the process of a group and wait for its login, because a login of several groups at the same time
     * may take longer than test_base::TIMEOUT_LIMIT_LOGIN
     *
     * @param test_base $t the main test run for the progress line
     * @param string $group the name of the group e.g. npp
     * @return void
     */
    private function start_group(test_base $t, string $group): void
    {
        $output_file = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        $result_file = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        // files and no pipes, because a full pipe would stop the group until the unit tests have ended
        $spec = [['file', '/dev/null', 'r'], ['file', $output_file, 'a'], ['file', $output_file, 'a']];
        $process = proc_open([PHP_BINARY, self::SCRIPT, $group, $result_file], $spec, $pipes);
        $this->started[$group] = [$process, $output_file, $result_file, microtime(true)];
        while ($this->is_running($group) and file_get_contents($result_file) == '') {
            $t->progress('waiting for the start of the test group ' . $group);
            usleep(self::POLL);
        }
    }

    /**
     * @param string $group the name of a started group
     * @return bool true if the process of the group has not yet ended
     */
    private function is_running(string $group): bool
    {
        $process = $this->started[$group][0];
        return (is_resource($process) and proc_get_status($process)['running']);
    }

}
