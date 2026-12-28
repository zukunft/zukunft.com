<?php

/*

    test/unit/test_processes_tests.php - unit testing of the test groups that run in a process of their own
    ----------------------------------

    without the start of a process, because a group reads the database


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

use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once test_paths::UTILS . 'test_base.php';
include_once test_paths::UTILS . 'test_cleanup.php';
include_once test_paths::UTILS . 'test_processes.php';

use Zukunft\ZukunftCom\test\php\utils\test_base;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\utils\test_processes;

class test_processes_tests
{
    // the results of two groups: the number of tests, timeouts, errors and internal errors
    const array RESULT_VIEWS = [
        test_base::RESULT_TESTS => 5, test_base::RESULT_TIMEOUTS => 2, test_base::RESULT_ERRORS => 1,
        test_base::RESULT_INTERNAL => 1, test_base::RESULT_TEXTS => [self::ERROR_TEXT], test_base::RESULT_FILES => ['a.html']];
    const array RESULT_NPP = [
        test_base::RESULT_TESTS => 7, test_base::RESULT_TIMEOUTS => 0, test_base::RESULT_ERRORS => 0,
        test_base::RESULT_INTERNAL => 0, test_base::RESULT_TEXTS => [], test_base::RESULT_FILES => ['b.html']];
    const string ERROR_TEXT = 'system test error of a test group';
    // the output of a group, whose seconds of a test are no time of a line, and the same started at OUTPUT_START
    const string OUTPUT = "000.5000 db read\n012.3456 timeout: took 3.1 sec\n";
    const string OUTPUT_SHIFTED = "100.7500 db read\n112.5956 timeout: took 3.1 sec\n";
    const float OUTPUT_START = 100.25;
    // a progress line of the test log while a page of a group is created
    const string PROGRESS_SECTION = 'db read system views ';
    const string PROGRESS_TEST = 'the start view is shown';
    const string PROGRESS_STEP = 'db_read of sql word_by_id with 12';
    const string PROGRESS_LINE = 'db read system views after "the start view is shown", 2.1 sec, running db_read of sql word_by_id with 12';
    const string PROGRESS_LINE_FIRST = 'db read system views, 2.1 sec, running db_read of sql word_by_id with 12';
    // a frontend step with the data that it works on, which the closure of the step returns
    const string PROGRESS_FRONTEND_STEP = 'calculator copies';
    const string PROGRESS_DETAIL = 'round 2: "split count" (14 open)';
    const string PROGRESS_STEP_DETAIL = 'calculator copies round 2: "split count" (14 open)';
    // the time limit of a test alone and with three groups that run at the same time
    const float LIMIT_ALONE = 0.5;
    const int GROUPS = 3;
    const float LIMIT_GROUPS = 1.5;
    // the functions of system_views_read_tests that call the tests of one group and not one test
    const string GROUP_PATTERN = '/^run_(\w+_group|group|alone)$/';

    function run(test_cleanup $t): void
    {
        global $sys;

        // start the test section (ts)
        $ts = 'unit test processes ';
        $t->header($ts);

        $t->subheader($ts . 'result of a group');
        // the internal errors are counted for all test objects, so they are set back after the test
        $errors = $sys->errors;
        $error_texts = $sys->error_texts;
        $sys->errors = 0;
        $sys->error_texts = [];
        $t_sum = new test_cleanup();
        $prc = new test_processes();
        $ok_views = $prc->add_result($t_sum, json_encode(self::RESULT_VIEWS));
        $ok_npp = $prc->add_result($t_sum, json_encode(self::RESULT_NPP));
        $sum = $t_sum->results();
        $complete = $prc->is_complete();
        // negative: a group that has only logged in, one that has not started and one that has ended while writing
        $ok_broken = [];
        foreach ([test_processes::STARTED, '', '{"tests": 3'] as $broken) {
            $prc = new test_processes();
            $ok_broken[] = ($prc->add_result($t_sum, $broken) or $prc->is_complete());
        }
        $sum_broken = $t_sum->results();
        $sys->errors = $errors;
        $sys->error_texts = $error_texts;

        $test_name = 'the results of two groups are accepted';
        $t->assert_true($test_name, ($ok_views and $ok_npp and $complete));
        $test_name = '... and their numbers, error texts and snapshots are added to the main run';
        $t->assert($test_name, $sum, [
            test_base::RESULT_TESTS => 12, test_base::RESULT_TIMEOUTS => 2, test_base::RESULT_ERRORS => 1,
            test_base::RESULT_INTERNAL => 1, test_base::RESULT_TEXTS => [self::ERROR_TEXT],
            test_base::RESULT_FILES => ['a.html', 'b.html']]);
        $test_name = '... but a group without a complete result is refused, so that no snapshot is removed as unused';
        $t->assert($test_name, $ok_broken, [false, false, false]);
        $test_name = '... and adds no number';
        $t->assert($test_name, $sum_broken, $sum);

        $t->subheader($ts . 'output of a group');
        $test_name = 'the lines of a group get the time of the main log';
        $t->assert($test_name, $prc->shift_time(self::OUTPUT, self::OUTPUT_START), self::OUTPUT_SHIFTED);

        $t->subheader($ts . 'progress line');
        // the line names the test step first and the sql that runs only as its last part
        $test_name = 'the progress line names the test step and then the sql';
        $line = test_base::progress_text(self::PROGRESS_SECTION, self::PROGRESS_TEST, 2.14, self::PROGRESS_STEP);
        $t->assert($test_name, $line, self::PROGRESS_LINE);
        // negative: before the first test of a group the line has no empty test name
        $test_name = '... but no empty test name before the first test';
        $line = test_base::progress_text(self::PROGRESS_SECTION, '', 2.14, self::PROGRESS_STEP);
        $t->assert($test_name, $line, self::PROGRESS_LINE_FIRST);
        // a long frontend step names the data that it works on e.g. the result that is calculated
        $test_name = 'a frontend step names the data that it works on';
        $step = test_base::step_with_detail(self::PROGRESS_FRONTEND_STEP, fn() => self::PROGRESS_DETAIL);
        $t->assert($test_name, $step, self::PROGRESS_STEP_DETAIL);
        // negative: a step without detail is the step alone
        $test_name = '... but a step without detail only its name';
        $t->assert($test_name, test_base::step_with_detail(self::PROGRESS_FRONTEND_STEP, null), self::PROGRESS_FRONTEND_STEP);
        // negative: the detail is costly e.g. a result name, so it is not built if no line is written
        $test_name = '... and the detail is not built if no line is written e.g. within a collected output';
        $built = false;
        ob_start();
        $t->progress(function () use (&$built): string {
            $built = true;
            return self::PROGRESS_DETAIL;
        });
        ob_end_clean();
        $t->assert_false($test_name, $built);

        $t->subheader($ts . 'time limit of the parallel groups');
        // the groups share the cpu and the database, so a test may take its limit times the groups that run
        $groups = test_processes::groups_at_once(test_processes::NPP);
        $test_name = 'a parallel group runs with the other groups and the main run';
        $t->assert($test_name, $groups, count(test_processes::PARALLEL) + 1);
        $test_name = '... but the system group runs alone';
        $t->assert($test_name, test_processes::groups_at_once(test_processes::SYSTEM), 1);
        // a test that is slower than its limit only because of the parallel groups writes no timeout line
        $test_name = 'a test within its limit times the parallel groups is no timeout';
        $t->assert_false($test_name, test_base::exceeds_limit(test_base::TIMEOUT_LIMIT * 2, test_base::TIMEOUT_LIMIT, $groups));
        // negative: a test slower than the multiplied limit is still a timeout
        $test_name = '... but a test above the limit times the groups is';
        $t->assert_true($test_name, test_base::exceeds_limit(test_base::TIMEOUT_LIMIT * ($groups + 1), test_base::TIMEOUT_LIMIT, $groups));
        $test_name = '... and a test alone keeps its limit';
        $t->assert_true($test_name, test_base::exceeds_limit(test_base::TIMEOUT_LIMIT * 2, test_base::TIMEOUT_LIMIT, 1));
        $test_name = 'the timeout line names the limit times the groups';
        $t->assert($test_name, test_base::timeout_limit(self::LIMIT_ALONE, self::GROUPS), self::LIMIT_GROUPS);

        $t->subheader($ts . 'view tests of the groups');
        $code = file_get_contents(test_paths::UNIT_READ . 'system_views_read_tests.php');
        preg_match_all('/function (run_\w+)\(/', $code, $functions);
        preg_match_all('/\$this->(run_\w+)\(/', $code, $calls);
        $call_nbr = array_count_values($calls[1]);
        $tests = [];
        $groups = [];
        foreach ($functions[1] as $function) {
            if (preg_match(self::GROUP_PATTERN, $function) === 1) {
                $groups[$function] = $call_nbr[$function] ?? 0;
            } else {
                $tests[$function] = $call_nbr[$function] ?? 0;
            }
        }
        $test_name = 'the view tests are found';
        $t->assert_greater_zero($test_name, count($tests));
        // a new view test that no group calls would never run
        $test_name = 'each view test is called by exactly one group';
        $t->assert($test_name, array_filter($tests, fn(int $nbr) => $nbr != 1), []);
        // once by the run in one process and once by the group in its own process; run_group is called from outside
        $test_name = 'each group is part of the run in one process and of the run in several processes';
        unset($groups['run_group']);
        $t->assert($test_name, array_filter($groups, fn(int $nbr) => $nbr != 2), []);
        $test_name = '... and is started as a process';
        foreach (array_keys($groups) as $function) {
            $group = str_replace(['run_', '_group'], '', $function);
            if ($group != 'alone') {
                $t->assert_true($test_name . ' ' . $group, in_array($group, test_processes::PARALLEL));
            }
        }
    }

}
