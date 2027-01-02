<?php

/*

    test/unit/phpunit_tests.php - run the db-free PHPUnit tests of src/test/php/PHPUnit within test.php
    ---------------------------

    each test case of the PHPUnit suite is one test line, so that a PHPUnit test may count in the
    coverage report docs/code_test_coverage.md (see docs/llm/testing.md)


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

include_once test_paths::UTILS . 'phpunit_suite.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\test\php\utils\phpunit_suite;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class phpunit_tests
{
    // a junit log of PHPUnit with a passed and a failed test case
    const string CASE_PASSED = 'ExampleTest::test_passed';
    const string CASE_FAILED = 'ExampleTest::test_failed';
    const string FAILURE = 'Failed asserting that false is true.';
    const string JUNIT = '<?xml version="1.0" encoding="UTF-8"?><testsuites><testsuite name="standalone">'
        . '<testcase name="test_passed" class="Zukunft\ZukunftCom\test\php\PHPUnit\ExampleTest"/>'
        . '<testcase name="test_failed" class="Zukunft\ZukunftCom\test\php\PHPUnit\ExampleTest">'
        . '<failure type="PHPUnit\Framework\ExpectationFailedException">' . self::FAILURE . '</failure>'
        . '</testcase></testsuite></testsuites>';
    // the result of a test case that the junit log does not have
    const string NOT_IN_LOG = 'not in the junit log';
    // a PHPUnit script that never exists
    const string MISSING_SCRIPT = ROOT_PATH . 'vendor' . DIRECTORY_SEPARATOR . 'no_phpunit';

    function run(test_cleanup $t): void
    {
        // start the test section (ts)
        $ts = 'unit phpunit ';
        $t->header($ts);
        $phu = new phpunit_suite();

        $t->subheader($ts . 'junit log');
        $test_name = 'a passed test case has no failure';
        $case_lst = $phu->case_failures(self::JUNIT);
        $failure = $case_lst[self::CASE_PASSED] ?? self::NOT_IN_LOG;
        $t->assert($test_name, $failure, '');
        $test_name = 'a failed test case shows its failure';
        $case_lst = $phu->case_failures(self::JUNIT);
        $failure = $case_lst[self::CASE_FAILED] ?? self::NOT_IN_LOG;
        $t->assert($test_name, $failure, self::FAILURE);

        $t->subheader($ts . 'installed');
        // php always exists here, a PHPUnit script with this name never
        $test_name = 'an existing script is installed';
        $installed = $phu->is_installed(PHP_BINARY);
        $t->assert_true($test_name, $installed);
        $test_name = '... but not a missing one';
        $installed = $phu->is_installed(self::MISSING_SCRIPT);
        $t->assert_false($test_name, $installed);

        // the suite of phpunit.xml.dist, so each PHPUnit test runs within test.php
        $t->subheader($ts . 'suite');
        if ($phu->is_installed()) {
            foreach ($phu->run() as $case => $failure) {
                $test_name = $case;
                $t->assert($test_name, $failure, '');
            }
        } else {
            $t->dsp_warning('PHPUnit is not installed, so the PHPUnit tests are not run');
        }
    }

}
