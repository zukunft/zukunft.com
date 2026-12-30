<?php

/*

    test/php/utils/phpunit_suite.php - run the PHPUnit tests in a process of their own
    --------------------------------

    $phu is the suggested var name

    so that test.php also runs the db-free tests of src/test/php/PHPUnit and the coverage report
    docs/code_test_coverage.md may count them (see docs/llm/testing.md);
    a process of its own, because the bootstrap of phpunit.xml.dist and the setUp and tearDown of a test
    should work as in the CI, and the result of each test case is read from the junit log of PHPUnit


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

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::SHARED . 'library.php';

use DOMDocument;
use Zukunft\ZukunftCom\main\php\shared\library;

class phpunit_suite
{

    // the PHPUnit of the dev dependencies of composer.json, which e.g. a pod without them does not have
    const string SCRIPT = ROOT_PATH . 'vendor' . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'phpunit';
    // the configuration whose bootstrap defines ROOT_PATH and whose suite is the folder src/test/php/PHPUnit
    const string CONFIG = ROOT_PATH . 'phpunit.xml.dist';
    // the start of the name of the temp file of the junit log
    const string FILE_PREFIX = 'zukunft_phpunit_';
    // the key of the result that is not a test case but the output of PHPUnit if it has not ended without error
    const string SUITE = 'the PHPUnit suite';
    // the elements of a test case in the junit log that mark it as not passed
    const array FAIL_TAGS = ['failure', 'error'];
    // the exit code of PHPUnit if each test has passed and the one used if PHPUnit could not be started
    const int EXIT_OK = 0;
    const int EXIT_NOT_STARTED = -1;
    const string NOT_STARTED = 'PHPUnit could not be started';

    /**
     * @param string $script the PHPUnit script, which only a test changes
     * @return bool false e.g. on a pod without the dev dependencies, which cannot run the PHPUnit tests
     */
    function is_installed(string $script = self::SCRIPT): bool
    {
        return is_file($script);
    }

    /**
     * run the PHPUnit suite of phpunit.xml.dist in a process of its own and wait until it has ended
     *
     * @return array map of the test case e.g. 'SharedEnumsTest::test_table_forms_by_url' to its failure text,
     *               which is empty for a passed test case, and of SUITE to the output of PHPUnit if PHPUnit has
     *               not ended without error e.g. because of a warning or a test without a junit entry
     */
    function run(): array
    {
        $log_file = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        $cmd = [PHP_BINARY, self::SCRIPT, '--configuration', self::CONFIG, '--log-junit', $log_file, '--no-progress'];
        $output = self::NOT_STARTED;
        $exit_code = self::EXIT_NOT_STARTED;
        $process = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['redirect', 1]], $pipes, ROOT_PATH);
        if (is_resource($process)) {
            $output = stream_get_contents($pipes[1]);
            fclose($pipes[1]);
            $exit_code = proc_close($process);
        }
        $result = $this->case_failures((string)file_get_contents($log_file));
        unlink($log_file);
        $result[self::SUITE] = '';
        if ($exit_code != self::EXIT_OK) {
            $result[self::SUITE] = trim($output);
        }
        return $result;
    }

    /**
     * the failure text of each test case of a junit log of PHPUnit
     *
     * @param string $xml the junit log as PHPUnit writes it with --log-junit
     * @return array map of the test case e.g. 'SharedEnumsTest::test_table_forms_by_url' to the text of its
     *               failures and errors, which is empty for a passed test case
     */
    function case_failures(string $xml): array
    {
        $lib = new library();
        $result = [];
        if ($xml != '') {
            $doc = new DOMDocument();
            $doc->loadXML($xml);
            foreach ($doc->getElementsByTagName('testcase') as $case) {
                $name = $lib->class_to_name_pur($case->getAttribute('class')) . '::' . $case->getAttribute('name');
                $failure = '';
                foreach (self::FAIL_TAGS as $tag) {
                    foreach ($case->getElementsByTagName($tag) as $fail) {
                        $failure .= trim($fail->textContent);
                    }
                }
                $result[$name] = $failure;
            }
        }
        return $result;
    }

}
