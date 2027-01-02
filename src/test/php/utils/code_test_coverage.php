<?php

/*

    test/php/utils/code_test_coverage.php - list the functions with less than two unit test calls
    -------------------------------------

    creates the markdown report docs/code_test_coverage.md with all public source functions
    that are called less than twice in the unit tests of the src/test/php/unit* and PHPUnit folders

    a function call counts as a unit test when it is between a '$test_name = ...' line
    and the last '$t->assert...' or '$this->assert...' line of the same code block,
    where a block ends at the next empty line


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
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\shared\library;

class code_test_coverage
{

    // the number of unit test calls every function should at least have (positive and negative test)
    const int MIN_TESTS = 2;

    // the unit test folders that are scanned for test calls: every tier counts, because a database
    // read or a page render test covers a function as well as a pure unit test (see the tiers in
    // docs/llm/testing.md); listed explicitly, because scandir fatals on a folder that does not exist;
    // the PHPUnit tests count too, because test.php runs them (phpunit_tests), also on a pc without
    // PHPUnit, so that the report is the same on each pc
    const array TEST_TIERS = [
        test_paths::UNIT,
        test_paths::UNIT_READ,
        test_paths::UNIT_API,
        test_paths::UNIT_UI,
        test_paths::UNIT_WRITE,
        test_paths::UNIT_WORKFLOW,
        test_paths::UNIT_WRITE_WORKFLOW,
        test_paths::PHPUNIT,
    ];
    // the code that can call a source function: the main code, the api and http entry scripts and the tests
    const array CALLER_PATHS = [paths::PHP_LIB, paths::API, html_paths::HTTP, TEST_PHP_PATH];

    // a line that starts a unit test block
    private const string TEST_NAME_PATTERN = '/\$test_name\s*=/';
    // an assert call of the test harness that ends the counted part of a test block
    private const string ASSERT_PATTERN = '/\$(t|this)\s*->\s*assert\w*\s*\(/';
    // an object function call e.g. '$wrd->save(' incl. chained calls e.g. '$sys->typ_lst->id('
    private const string CALL_PATTERN = '/(\$\w+|\w+|\))\s*->\s*(\w+)\s*\(/';
    // a static function call e.g. 'user::system('
    private const string STATIC_CALL_PATTERN = '/(\w+)::(\w+)\s*\(/';
    // a quoted name e.g. 'save', which can be a function called by name e.g. as a callable or a property hook
    private const string NAME_PATTERN = '/[\'"](\w+)[\'"]/';
    // a function declaration with the optional modifiers
    private const string FUNCTION_PATTERN
        = '/^\s*((?:(?:public|private|protected|static|abstract|final)\s+)*)function\s+(\w+)\s*\(/';
    // a line with only the modifiers of the function declared on the next line
    private const string MODIFIER_LINE_PATTERN
        = '/^\s*(?:(?:public|private|protected|static|abstract|final)\s*)+$/';
    // the callers of the test harness that are not source function calls
    private const array HARNESS_VARS = ['$t', '$this'];
    // the static callers that are not a class name
    private const array NO_CLASS_CALLERS = ['self', 'static', 'parent'];

    /**
     * build the markdown report of the public source functions
     * that have less than MIN_TESTS unit test calls
     *
     * @return string the markdown content for docs/code_test_coverage.md
     */
    function md(): string
    {
        $cnt_lst = [];
        foreach (self::TEST_TIERS as $path) {
            $this->test_call_counts($path, $cnt_lst);
        }
        $sec_lst = [
            'main backend' => paths::MODEL,
            'shared' => paths::SHARED,
            'frontend' => paths::WEB
        ];
        // the functions of every section are scanned once, because the number of classes that
        // declare a function name is needed across the sections before a section is reported
        $src_lst = [];
        foreach ($sec_lst as $sec => $path) {
            $src_lst[$sec] = $this->source_functions($path);
        }
        $share_lst = $this->name_share_counts($src_lst);
        $call_lst = [];
        $name_lst = [];
        foreach (self::CALLER_PATHS as $path) {
            $this->code_call_counts($path, $call_lst, $name_lst);
        }
        // the functions that no code calls are listed in the last section only, so that the
        // sections of the untested functions show the tests that are worth adding
        $uncalled_lst = $this->uncalled_names($src_lst, $share_lst, $call_lst);
        $fnc_cnt = 0;
        foreach ($src_lst as $cls_lst) {
            foreach ($cls_lst as $fnc_lst) {
                $fnc_cnt += count($fnc_lst);
            }
        }
        // first the functions without any test of all sections, then the ones with too few tests
        $low_cnt = 0;
        $body_txt = '';
        foreach ([true, false] as $no_test) {
            foreach ($src_lst as $sec => $cls_lst) {
                $body_txt .= $this->section_md($sec, $cls_lst, $cnt_lst, $share_lst, $uncalled_lst, $no_test, $low_cnt);
            }
        }
        $uncalled_cnt = 0;
        $uncalled_txt = $this->uncalled_md($src_lst, $uncalled_lst, $name_lst, $uncalled_cnt);
        $md_txt = '# Unit test coverage' . "\n";
        $md_txt .= "\n";
        $md_txt .= 'generated by bin/code_test_coverage.php - do not edit manually' . "\n";
        $md_txt .= "\n";
        $md_txt .= 'a function call counts as a unit test when it is between a $test_name assignment' . "\n";
        $md_txt .= 'and the last assert of the same block (a block ends at the next empty line)' . "\n";
        $md_txt .= 'in a test file of the src/test/php/unit* or PHPUnit folders; the count is by function name' . "\n";
        $md_txt .= 'and cannot tell the classes apart, so a name that several classes declare needs' . "\n";
        $md_txt .= self::MIN_TESTS . ' calls per class and is listed as shared otherwise' . "\n";
        $md_txt .= "\n";
        $md_txt .= 'the last section lists the functions with a name of their own that no code of' . "\n";
        $md_txt .= 'src/main/php, api, http or src/test/php calls, for the developer to decide per' . "\n";
        $md_txt .= 'function whether it is removed or kept; a function whose name appears as a quoted' . "\n";
        $md_txt .= 'text may be called by name e.g. as a callable or a property hook and is marked' . "\n";
        $md_txt .= "\n";
        $md_txt .= ($fnc_cnt - $low_cnt - $uncalled_cnt) . ' of ' . $fnc_cnt . ' public functions have at least '
            . self::MIN_TESTS . ' unit test calls; the ' . $low_cnt . ' functions below do not; the '
            . $uncalled_cnt . ' functions of the last section are called nowhere' . "\n";
        $md_txt .= $body_txt;
        $md_txt .= $uncalled_txt;
        return $md_txt;
    }

    /**
     * the public functions with a name of their own (declared by one class only, so that a call
     * is certainly a call of this function) that no code calls
     *
     * @param array $src_lst map of section name to its map of class name to function names
     * @param array $share_lst map of function name to the number of classes that declare it
     * @param array $call_lst map of function name to the number of calls in the code
     * @return array map of function name to true for the functions that no code calls
     */
    private function uncalled_names(array $src_lst, array $share_lst, array $call_lst): array
    {
        $result = [];
        foreach ($src_lst as $cls_lst) {
            foreach ($cls_lst as $fnc_lst) {
                foreach ($fnc_lst as $fnc) {
                    $own_name = (($share_lst[$fnc] ?? 1) == 1);
                    if ($own_name and ($call_lst[$fnc] ?? 0) == 0) {
                        $result[$fnc] = true;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * build the markdown section of the public functions that no code calls
     *
     * @param array $src_lst map of section name to its map of class name to function names
     * @param array $uncalled_lst map of function name to true for the functions that no code calls
     * @param array $name_lst map of function name to the number of quoted texts of the name in the code
     * @param int $uncalled_cnt (in/out) number of functions that no code calls
     * @return string the markdown section with the class tree of the never called functions
     */
    private function uncalled_md(array $src_lst, array $uncalled_lst, array $name_lst, int &$uncalled_cnt): string
    {
        $md_txt = '';
        foreach ($src_lst as $cls_lst) {
            foreach ($cls_lst as $class => $fnc_lst) {
                $row_txt = '';
                foreach ($fnc_lst as $fnc) {
                    if (array_key_exists($fnc, $uncalled_lst)) {
                        $uncalled_cnt++;
                        $row_txt .= '    \-- ' . $fnc;
                        if (($name_lst[$fnc] ?? 0) > 0) {
                            $row_txt .= ' - maybe called by name';
                        }
                        $row_txt .= "\n";
                    }
                }
                if ($row_txt != '') {
                    $md_txt .= '\-- ' . $class . "\n" . $row_txt;
                }
            }
        }
        $sec_txt = '';
        if ($md_txt != '') {
            $sec_txt = "\n" . '## never called' . "\n" . "\n"
                . '```' . "\n" . $md_txt . '```' . "\n";
        }
        return $sec_txt;
    }

    /**
     * count per function name how often the code below the given folder calls it or names it
     * (see code_calls) and add the counts to the given maps
     *
     * @param string $path the code folder to scan recursively e.g. paths::PHP_LIB
     * @param array $call_lst (in/out) map of function name to the number of calls
     * @param array $name_lst (in/out) map of function name to the number of quoted texts of the name
     * @return void
     */
    private function code_call_counts(string $path, array &$call_lst, array &$name_lst): void
    {
        $lib = new library();
        foreach ($lib->array_to_path($lib->dir_to_array($path)) as $code_file) {
            if (str_ends_with($code_file, '.php')) {
                $this->code_calls(file($path . $code_file), $call_lst, $name_lst);
            }
        }
    }

    /**
     * count per function name how often the code lines call it with '->name(' or '::name('
     * and how often they name it as a quoted text 'name', which can be a call by name
     *
     * @param array $lines the code lines of a php file
     * @param array $call_lst (in/out) map of function name to the number of calls
     * @param array $name_lst (in/out) map of function name to the number of quoted texts of the name
     * @return void
     */
    function code_calls(array $lines, array &$call_lst, array &$name_lst): void
    {
        foreach ($lines as $line) {
            $hits = [];
            preg_match_all(self::CALL_PATTERN, $line, $hits, PREG_SET_ORDER);
            foreach ($hits as $hit) {
                $call_lst[$hit[2]] = ($call_lst[$hit[2]] ?? 0) + 1;
            }
            preg_match_all(self::STATIC_CALL_PATTERN, $line, $hits, PREG_SET_ORDER);
            foreach ($hits as $hit) {
                $call_lst[$hit[2]] = ($call_lst[$hit[2]] ?? 0) + 1;
            }
            preg_match_all(self::NAME_PATTERN, $line, $hits, PREG_SET_ORDER);
            foreach ($hits as $hit) {
                $name_lst[$hit[1]] = ($name_lst[$hit[1]] ?? 0) + 1;
            }
        }
    }

    /**
     * build the markdown section of one source folder with one row per class function that
     * has no unit test call at all or, for the incomplete section, at least one but less than
     * MIN_TESTS unit test calls
     *
     * a function name that several classes declare gets the same count for each of them, because
     * a test call does not tell which class it hits; so such a name needs MIN_TESTS calls per
     * declaring class and is listed with the number of sharing classes otherwise, else the calls
     * of one class would hide the missing tests of the others
     *
     * @param string $sec the section name e.g. 'main backend'
     * @param array $cls_lst map of class name to its public function names (see source_functions)
     * @param array $cnt_lst map of function name to the number of unit test calls
     * @param array $share_lst map of function name to the number of classes that declare it
     * @param array $uncalled_lst map of function name to true for the functions that no code calls, which are listed in the last section only
     * @param bool $no_test true for the section of the functions without any test, false for the incomplete ones
     * @param int $low_cnt (in/out) number of functions with less than MIN_TESTS calls
     * @return string the markdown section with the class tree of the undertested functions
     */
    function section_md(
        string $sec,
        array  $cls_lst,
        array  $cnt_lst,
        array  $share_lst,
        array  $uncalled_lst,
        bool   $no_test,
        int    &$low_cnt
    ): string
    {
        $md_txt = '';
        $sec_cnt = 0;
        foreach ($cls_lst as $class => $fnc_lst) {
            $row_txt = '';
            foreach ($fnc_lst as $fnc) {
                $cnt = $cnt_lst[$fnc] ?? 0;
                $share = $share_lst[$fnc] ?? 1;
                $uncalled = array_key_exists($fnc, $uncalled_lst);
                $in_section = (($cnt == 0) == $no_test);
                if (!$uncalled and $in_section and $cnt < self::MIN_TESTS * $share) {
                    $sec_cnt++;
                    $row_txt .= '    \-- ' . $fnc . ' - ' . $cnt . ' unit test calls';
                    if ($share > 1) {
                        $row_txt .= ' shared by ' . $share . ' classes';
                    }
                    $row_txt .= "\n";
                }
            }
            if ($row_txt != '') {
                $md_txt .= '\-- ' . $class . "\n" . $row_txt;
            }
        }
        $low_cnt += $sec_cnt;
        $title = $sec_cnt . ' functions of ' . $sec . ' have incomplete tests';
        if ($no_test) {
            $title = $sec_cnt . ' functions of ' . $sec . ' have no test at all';
        }
        $sec_txt = '';
        if ($md_txt != '') {
            $sec_txt = "\n" . '## ' . $title . "\n" . "\n"
                . '```' . "\n" . $md_txt . '```' . "\n";
        }
        return $sec_txt;
    }

    /**
     * collect the public functions of every php class file below the given folder
     *
     * @param string $path the source folder to scan recursively e.g. paths::MODEL
     * @return array map of class name to its sorted list of public function names
     */
    private function source_functions(string $path): array
    {
        $lib = new library();
        $result = [];
        foreach ($lib->array_to_path($lib->dir_to_array($path)) as $code_file) {
            if (str_ends_with($code_file, '.php')) {
                $lines = file($path . $code_file);
                $class = $lib->php_class_from_code($lines);
                if ($class == '') {
                    // a file without a class e.g. text_log_functions.php is grouped by its file name
                    $class = basename($code_file, '.php');
                }
                $fnc_lst = array_merge($result[$class] ?? [], $this->public_functions($lines));
                if ($fnc_lst != []) {
                    $result[$class] = $fnc_lst;
                }
            }
        }
        foreach ($result as $class => $fnc_lst) {
            $fnc_lst = array_unique($fnc_lst);
            sort($fnc_lst, SORT_STRING);
            $result[$class] = $fnc_lst;
        }
        ksort($result, SORT_STRING);
        return $result;
    }

    /**
     * collect the public function names declared in one php file;
     * private and protected functions are skipped because a unit test cannot call them
     * and the magic functions e.g. __construct because they are never called with '->name('
     * public, because the modifier on the line before the function is easily missed, so it is unit tested
     *
     * @param array $lines the code lines of the php file
     * @return array list of the public function names
     */
    function public_functions(array $lines): array
    {
        $result = [];
        // the modifiers of a function can be on the line before e.g. "private" and then "function db_insert("
        $mod_before = '';
        foreach ($lines as $line) {
            $hit = [];
            if (preg_match(self::FUNCTION_PATTERN, $line, $hit)) {
                $mod = $mod_before . ' ' . $hit[1];
                $hidden = (str_contains($mod, 'private') or str_contains($mod, 'protected'));
                if (!$hidden and !str_starts_with($hit[2], '__')) {
                    $result[] = $hit[2];
                }
            }
            $mod_before = preg_match(self::MODIFIER_LINE_PATTERN, $line) ? $line : '';
        }
        return $result;
    }

    /**
     * the number of classes that declare each function name across all sections, which is
     * the number of classes that a test call of that name may belong to (see section_md)
     *
     * @param array $src_lst map of section name to its map of class name to function names
     * @return array map of function name to the number of declaring classes
     */
    private function name_share_counts(array $src_lst): array
    {
        $result = [];
        foreach ($src_lst as $cls_lst) {
            foreach ($cls_lst as $fnc_lst) {
                foreach ($fnc_lst as $fnc) {
                    $result[$fnc] = ($result[$fnc] ?? 0) + 1;
                }
            }
        }
        return $result;
    }

    /**
     * count per function name how often it is called in the unit test blocks
     * of all test files below the given folder and add the counts to the given map,
     * so that the tiers of TEST_TIERS accumulate into one map
     *
     * @param string $path the unit test folder to scan e.g. test_paths::UNIT
     * @param array $cnt_lst (in/out) map of function name to the number of unit test calls
     * @return void
     */
    private function test_call_counts(string $path, array &$cnt_lst): void
    {
        $lib = new library();
        foreach ($lib->array_to_path($lib->dir_to_array($path)) as $code_file) {
            if (str_ends_with($code_file, '.php')) {
                $lines = file($path . $code_file);
                // empty sentinel line to close a block at the file end
                $lines[] = '';
                $block = [];
                foreach ($lines as $line) {
                    if (trim($line) == '') {
                        $this->count_block_calls($block, $cnt_lst);
                        $block = [];
                    } elseif ($block != [] or preg_match(self::TEST_NAME_PATTERN, $line)) {
                        $block[] = $line;
                    }
                }
            }
        }
    }

    /**
     * count the function calls of one unit test block: all object and static calls
     * from the '$test_name = ...' start line up to the last assert line are counted;
     * a block without an assert counts nothing
     *
     * @param array $block the code lines from the '$test_name = ...' line to the empty line
     * @param array $cnt_lst (in/out) map of function name to the number of unit test calls
     * @return void
     */
    private function count_block_calls(array $block, array &$cnt_lst): void
    {
        $end = -1;
        foreach ($block as $i => $line) {
            if (preg_match(self::ASSERT_PATTERN, $line)) {
                $end = $i;
            }
        }
        for ($i = 0; $i <= $end; $i++) {
            $hits = [];
            preg_match_all(self::CALL_PATTERN, $block[$i], $hits, PREG_SET_ORDER);
            foreach ($hits as $hit) {
                if (!in_array($hit[1], self::HARNESS_VARS)) {
                    $cnt_lst[$hit[2]] = ($cnt_lst[$hit[2]] ?? 0) + 1;
                }
            }
            preg_match_all(self::STATIC_CALL_PATTERN, $block[$i], $hits, PREG_SET_ORDER);
            foreach ($hits as $hit) {
                if (!in_array($hit[1], self::NO_CLASS_CALLERS)) {
                    $cnt_lst[$hit[2]] = ($cnt_lst[$hit[2]] ?? 0) + 1;
                }
            }
        }
    }

}