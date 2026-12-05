<?php

/*

    test/php/utils/recalc_times.php - the time until a page shows its results again after a changed field
    -------------------------------

    the script recalc_times.js measures a hand made sample and the page that the pod renders for it in a
    headless browser with a precise timer, and this class writes both as a markdown report with the time of
    a page load, the time of an edit per field and the most time consuming parts of an edit of the slowest
    field of each page, so that the report shows which page and which part of it makes the tests and the
    pages slow

    $rct is the suggested var name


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

use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\test\php\const\files as test_files;

class recalc_times
{

    // the element of recalc_times.js with the result as json and the keys of the result
    const string RESULT_ID = 'recalcTimes';
    const string LOADED = 'loaded';
    const string SIZE = 'size';
    const string LOAD_STEPS = 'load_steps';
    const string RESOLUTION = 'resolution';
    const string FIELDS = 'fields';
    const string NOT_MEASURED = 'not_measured';
    const string FIELD = 'field';
    const string PARTS = 'parts';
    const string EDITS = 'edits';
    const string LABEL = 'label';
    const string NAME = 'name';
    const string KIND = 'kind';
    const string CALLS = 'calls';
    const string MS = 'ms';
    // the milliseconds of a call of the test, which include the browser and which the page cannot measure
    const string CALL_MS = 'call_ms';
    // the url hashes of recalc_times.js: only the load of the page, the time of an edit of the first fields and the
    // parts of the edits of one field, and what each one measures in the report
    const string CASE_LOAD = 'load';
    const string CASE_TIMES = 'times';
    const string CASE_PROFILE = 'profile';
    const array CASE_NAMES = [
        self::CASE_LOAD => 'the page load',
        self::CASE_TIMES => 'the edits',
        self::CASE_PROFILE => 'the parts of an edit',
    ];
    // the number of the most time consuming functions and html of a page in the report
    const int TOP_PARTS = 10;
    // the kind of a part that the page measures itself and that includes the parts that it calls (recalc_times.js)
    const string KIND_STEP = 'step';
    // the start of a script, before which the script of the measurement is added, and its end, which a script that is
    // copied into the page must not have, as a text, because it would end the script in the page
    const string SCRIPT_START = '<script';
    const string SCRIPT_END = '</script';
    const string SCRIPT_END_ESCAPED = '<\/script';
    // the start of a function with its indent, the declaration of a function with its indent and name, the indent of
    // the inner functions and the start of the strict mode, which stays the first statement of a function
    const string FUNCTION_START = '/^( *)\(?(?:async )?function\b[^{;]*\{\s*$/';
    const string FUNCTION_DECLARATION = '/^( *)(?:async )?function\*? *([A-Za-z_$][A-Za-z0-9_$]*) *\(/';
    const string INDENT = '    ';
    const array USE_STRICT = ["'use strict';", '"use strict";'];
    // the text of a measurement that has not ended, e.g. because a script of the page has failed
    const string NOT_ENDED = 'has not ended in the headless browser';
    // the start of a line of a field that only the sample or only the generated page has
    const string ONLY_SAMPLE = 'sample: ';
    const string ONLY_PAGE = 'generated page: ';
    const string INTRO = 'How long a page takes until it shows its results again after a changed field, measured in a '
        . 'headless browser with a precise timer (utils/recalc_times.php and recalc_times.js): each of the first '
        . 'number fields and selections of a page gets the next step or option and then its number again, each with '
        . 'an input and a change event like a user who types and leaves the field, and the time of a field is the mean '
        . 'of its edits until the browser has laid out the page with the new results. The parts are measured in a page '
        . 'load of their own with the edits of the slowest field: the steps that the page measures itself, which '
        . 'include the parts that they call, and by their own time the functions of the page scripts, also the inner '
        . 'ones, and the html that the page sets, whose time is the time that the browser needs to build the elements; '
        . 'the profiler makes each call of a function slower, so a function with many short calls looks slower than it '
        . 'is. The times change from run to run, so the test writes the report again by each run and never compares it.';

    /**
     * a copy of the page with the script that measures it before the first script of the page, so that the script of
     * a profile can wrap the inner functions of the page scripts already when they start
     *
     * @param headless_browser $brw the started headless browser
     * @param string $html the html code of the page e.g. of portfolio_split_calculator_sample.html
     * @param bool $profiled true for the copy of profile(), which has the scripts of the page in the page, each with
     *                       its inner functions wrapped by the profiler
     * @return string the path of the copy of the page, which the caller removes
     */
    function page_copy(headless_browser $brw, string $html, bool $profiled = false): string
    {
        $tag = '<script src="file://' . test_files::RECALC_TIMES . '"></script>';
        $pos = strpos($html, self::SCRIPT_START);
        $timed = $pos === false ? $html : substr_replace($html, $tag, $pos, 0);
        $result = $brw->page_copy($timed, ...($pos === false ? [test_files::RECALC_TIMES] : []));
        if ($profiled) {
            $local = preg_quote(files::RESOURCE_PATH . 'script' . DIRECTORY_SEPARATOR, '#');
            // the end of a script is often in a line of its own
            $page = preg_replace_callback('#<script src="file://(' . $local . '[^"]+\.js)">\s*</script>#',
                fn(array $match) => self::SCRIPT_START . '>'
                    . str_replace(self::SCRIPT_END, self::SCRIPT_END_ESCAPED, $this->profiled_script(file_get_contents($match[1])))
                    . self::SCRIPT_END . '>', file_get_contents($result));
            file_put_contents($result, $page);
        }
        return $result;
    }

    /**
     * the script with each inner function wrapped by the profiler of recalc_times.js, so that the profile shows the
     * own time of the inner functions e.g. of calculator_json.js, which the page cannot reach by a name; the inner
     * functions of a function are the function declarations one indent deeper, which are wrapped by the first
     * statement of the function, because the declarations are hoisted
     *
     * @param string $code the code of the script, with an indent of four spaces
     * @return string the code with a line after the start of each function that has inner functions
     */
    function profiled_script(string $code): string
    {
        $lines = explode("\n", $code);
        $result = [];
        $wraps = [];
        foreach ($lines as $i => $line) {
            // after a "use strict" of the function, which must stay its first statement
            $strict = in_array(trim($line), self::USE_STRICT);
            if (!$strict) {
                array_push($result, ...$wraps);
                $wraps = [];
            }
            $result[] = $line;
            if ($strict) {
                array_push($result, ...$wraps);
                $wraps = [];
            }
            if (preg_match(self::FUNCTION_START, $line, $match)) {
                $wraps = array_map(fn(string $name) => $match[1] . self::INDENT . $name . ' = recalcTimed("' . $name
                    . '", ' . $name . ');', $this->inner_functions($lines, $i, $match[1]));
            }
        }
        return implode("\n", $result);
    }

    /**
     * @param array $lines the lines of the script
     * @param int $start the line of the start of the function
     * @param string $indent the indent of the start of the function
     * @return array the names of the function declarations one indent deeper up to the end of the function
     */
    private function inner_functions(array $lines, int $start, string $indent): array
    {
        $result = [];
        $i = $start + 1;
        while ($i < count($lines) and !str_starts_with($lines[$i], $indent . '}')) {
            if (preg_match(self::FUNCTION_DECLARATION, $lines[$i], $match) and $match[1] == $indent . self::INDENT) {
                $result[] = $match[2];
            }
            $i++;
        }
        return $result;
    }

    /**
     * @param headless_browser $brw the started headless browser with a precise timer
     * @param string $copy the path of the copy of the page with the script
     * @return array|null the size and the load of the page or null if the measurement has not ended
     */
    function load(headless_browser $brw, string $copy): ?array
    {
        return $this->call($brw, $copy, self::CASE_LOAD);
    }

    /**
     * @param headless_browser $brw the started headless browser with a precise timer
     * @param string $copy the path of the copy of the page with the script
     * @return array|null the time of an edit of the first fields of the page or null if the measurement has not ended
     */
    function times(headless_browser $brw, string $copy): ?array
    {
        return $this->call($brw, $copy, self::CASE_TIMES);
    }

    /**
     * @param headless_browser $brw the started headless browser with a precise timer
     * @param string $copy the path of the profiled copy of the page (page_copy with profiled)
     * @param array|null $times the result of times() of the page
     * @return array|null the parts of the edits of the slowest field, without a part if no field has been measured,
     *                    or null if the measurement has not ended
     */
    function profile(headless_browser $brw, string $copy, ?array $times): ?array
    {
        $field = $this->slowest_field($times ?? []);
        $result = [self::FIELD => '', self::EDITS => 0, self::PARTS => []];
        if ($field != '') {
            $result = $this->profile_field($brw, $copy, $field);
        }
        return $result;
    }

    /**
     * @param headless_browser $brw the started headless browser
     * @param string $copy the path of the profiled copy of the page (page_copy with profiled)
     * @param string $label the label of the field e.g. Target weight first child or the text of a button e.g. Add child
     * @return array|null the parts of the edits of the field or of the press of the button or null if the
     *                    measurement has not ended
     */
    function profile_field(headless_browser $brw, string $copy, string $label): ?array
    {
        return $this->call($brw, $copy, self::CASE_PROFILE . '=' . rawurlencode($label));
    }

    /**
     * @param array|null $profile the result of profile() or profile_field()
     * @param string $name the name of a part e.g. the inner function operandEntry of calculator_json.js
     * @return int the calls of the part by all edits of the profile, zero if the edits have not called it
     */
    function part_calls(?array $profile, string $name): int
    {
        $result = 0;
        foreach ($profile[self::PARTS] ?? [] as $part) {
            if ($part[self::NAME] == $name) {
                $result += $part[self::CALLS];
            }
        }
        return $result;
    }

    /**
     * @param array $times the result of times() of a page
     * @return string the label of the field whose edit takes the most time or an empty string if no field is measured
     */
    function slowest_field(array $times): string
    {
        $ms = $this->ms_by_label($times[self::FIELDS] ?? []);
        arsort($ms);
        return array_key_first($ms) ?? '';
    }

    /**
     * @param string $sample_file the file name of the hand made sample e.g. portfolio_split_calculator_sample.html
     * @param string $page_file the file name of the generated page e.g. portfolio_split_calculator_js.html
     * @param array $sample the results of the sample by the case e.g. CASE_TIMES, null for a measurement not ended
     * @param array $page the results of the generated page by the case
     * @param string $browser the name of the browser e.g. librewolf
     * @return string the report as markdown
     */
    function report(string $sample_file, string $page_file, array $sample, array $page, string $browser): string
    {
        $sample_times = $sample[self::CASE_TIMES] ?? [];
        $page_times = $page[self::CASE_TIMES] ?? [];
        $result = '# Recalc times of ' . $page_file . ' and ' . $sample_file . "\n\n" . self::INTRO . "\n\n";
        $result .= 'browser: ' . $browser . ', timer resolution: '
            . $this->ms(max($sample_times[self::RESOLUTION] ?? 0, $page_times[self::RESOLUTION] ?? 0)) . ' ms' . "\n";
        $not_ended = '';
        foreach ([$sample_file => $sample, $page_file => $page] as $file => $res) {
            foreach (self::CASE_NAMES as $case => $case_name) {
                if (($res[$case] ?? null) === null) {
                    $not_ended .= '- The measurement of ' . $case_name . ' of ' . $file . ' ' . self::NOT_ENDED . '.' . "\n";
                }
            }
        }
        if ($not_ended != '') {
            $result .= "\n" . $not_ended;
        }
        $result .= $this->load_section($sample, $page);
        $result .= $this->field_section($sample_times, $page_times);
        $result .= $this->part_section('the generated page', $page[self::CASE_PROFILE] ?? []);
        $result .= $this->part_section('the sample', $sample[self::CASE_PROFILE] ?? []);
        $result .= $this->only_section($sample_times, $page_times);
        return $result;
    }

    /**
     * @param array $sample the results of the sample by the case
     * @param array $page the results of the generated page by the case
     * @return string the table of the size, the load and the fields of both pages, and of the steps that a page
     *                measures at its load
     */
    private function load_section(array $sample, array $page): string
    {
        $sample_load = $sample[self::CASE_LOAD] ?? [];
        $page_load = $page[self::CASE_LOAD] ?? [];
        $rows = [
            'html size (kB)' => [$this->kb($sample_load[self::SIZE] ?? null), $this->kb($page_load[self::SIZE] ?? null)],
            'load until the test script (ms)' => [$this->ms($sample_load[self::LOADED] ?? null), $this->ms($page_load[self::LOADED] ?? null)],
        ];
        $sample_steps = $this->ms_by_name($sample_load[self::LOAD_STEPS] ?? []);
        $page_steps = $this->ms_by_name($page_load[self::LOAD_STEPS] ?? []);
        foreach (array_keys(array_merge($sample_steps, $page_steps)) as $name) {
            $rows['- ' . $name . ' (ms)'] = [$this->ms($sample_steps[$name] ?? null), $this->ms($page_steps[$name] ?? null)];
        }
        foreach (self::CASE_NAMES as $case => $case_name) {
            $rows['test call of ' . $case_name . ' (ms)'] = [
                $this->ms($sample[$case][self::CALL_MS] ?? null), $this->ms($page[$case][self::CALL_MS] ?? null)];
        }
        $rows['fields measured'] = [
            $this->count($sample[self::CASE_TIMES][self::FIELDS] ?? null), $this->count($page[self::CASE_TIMES][self::FIELDS] ?? null)];
        $rows['fields not measured'] = [
            $sample[self::CASE_TIMES][self::NOT_MEASURED] ?? '', $page[self::CASE_TIMES][self::NOT_MEASURED] ?? ''];
        $result = "\n" . '## Page load' . "\n\n" . '| | sample | generated page |' . "\n" . '|---|---:|---:|' . "\n";
        foreach ($rows as $name => $cells) {
            $result .= '| ' . $name . ' | ' . $cells[0] . ' | ' . $cells[1] . ' |' . "\n";
        }
        return $result;
    }

    /**
     * @param array $sample the result of times() of the sample
     * @param array $page the result of times() of the generated page
     * @return string the table of the time of an edit of each field that both pages have, the slowest of the
     *                generated page first, so that the field that makes the page slow is on top
     */
    private function field_section(array $sample, array $page): string
    {
        $sample_ms = $this->ms_by_label($sample[self::FIELDS] ?? []);
        $page_ms = $this->ms_by_label($page[self::FIELDS] ?? []);
        $both = array_intersect_key($page_ms, $sample_ms);
        arsort($both);
        $result = "\n" . '## Time of an edit (' . count($both) . ' fields of both pages)' . "\n";
        if ($both != []) {
            $result .= "\n" . '| field | sample (ms) | generated page (ms) | generated / sample |' . "\n"
                . '|---|---:|---:|---:|' . "\n";
            foreach ($both as $label => $ms) {
                $result .= '| ' . $label . ' | ' . $this->ms($sample_ms[$label]) . ' | ' . $this->ms($ms) . ' | '
                    . $this->ratio($ms, $sample_ms[$label]) . ' |' . "\n";
            }
            $sample_mean = array_sum(array_intersect_key($sample_ms, $both)) / count($both);
            $page_mean = array_sum($both) / count($both);
            $result .= '| mean | ' . $this->ms($sample_mean) . ' | ' . $this->ms($page_mean) . ' | '
                . $this->ratio($page_mean, $sample_mean) . ' |' . "\n";
        }
        return $result;
    }

    /**
     * @param string $name the name of the page in the title e.g. the generated page
     * @param array $profile the result of profile() of the page
     * @return string the table of the parts of the page that take the most time per edit of its slowest field
     */
    private function part_section(string $name, array $profile): string
    {
        $edits = $profile[self::EDITS] ?? 0;
        $parts = $profile[self::PARTS] ?? [];
        usort($parts, fn(array $a, array $b) => $b[self::MS] <=> $a[self::MS]);
        $steps = array_values(array_filter($parts, fn(array $part) => $part[self::KIND] == self::KIND_STEP));
        $own = array_values(array_filter($parts, fn(array $part) => $part[self::KIND] != self::KIND_STEP));
        $top = array_slice($own, 0, self::TOP_PARTS);
        $field = $profile[self::FIELD] ?? '';
        $result = "\n" . '## Most time consuming parts of ' . $name . ($field == '' ? '' : ' by an edit of ' . $field) . "\n";
        if ($edits > 0) {
            if ($steps != []) {
                $result .= "\n" . 'The steps that the page measures, each with the parts that it calls (' . count($steps) . '):' . "\n"
                    . $this->part_table($steps, $edits);
            }
            $result .= "\n" . 'The functions and the html by their own time without the functions that they call ('
                . count($top) . ' of ' . count($own) . '):' . "\n" . $this->part_table($top, $edits);
        }
        return $result;
    }

    /**
     * @param array $parts the parts of a page, each with its name, kind, calls and milliseconds of all edits
     * @param int $edits the number of the edits
     * @return string the table of the parts with the calls and the milliseconds per edit
     */
    private function part_table(array $parts, int $edits): string
    {
        $result = "\n" . '| part | kind | calls per edit | ms per edit |' . "\n" . '|---|---|---:|---:|' . "\n";
        foreach ($parts as $part) {
            $result .= '| ' . $part[self::NAME] . ' | ' . $part[self::KIND] . ' | '
                . $this->ms($part[self::CALLS] / $edits) . ' | ' . $this->ms($part[self::MS] / $edits) . ' |' . "\n";
        }
        return $result;
    }

    /**
     * @param array $sample the result of times() of the sample
     * @param array $page the result of times() of the generated page
     * @return string the list of the measured fields that only one page has, which have no time to compare
     */
    private function only_section(array $sample, array $page): string
    {
        $sample_ms = $this->ms_by_label($sample[self::FIELDS] ?? []);
        $page_ms = $this->ms_by_label($page[self::FIELDS] ?? []);
        $lines = array_merge(
            array_map(fn(string $label) => self::ONLY_SAMPLE . $label, array_keys(array_diff_key($sample_ms, $page_ms))),
            array_map(fn(string $label) => self::ONLY_PAGE . $label, array_keys(array_diff_key($page_ms, $sample_ms))));
        // like html_page_diff::report_section with the number of lines in the title
        $result = "\n" . '## Measured fields of only one page (' . count($lines) . ')' . "\n";
        if ($lines != []) {
            $result .= "\n";
            foreach ($lines as $line) {
                $result .= '- ' . $line . "\n";
            }
        }
        return $result;
    }

    /**
     * open the copy of the page with the hash and return the result of its script
     *
     * @param headless_browser $brw the started headless browser with a precise timer
     * @param string $copy the path of the copy of the page with the script
     * @param string $hash the hash of the url without the # e.g. times
     * @return array|null the result with the milliseconds of the call or null if the measurement has not ended
     */
    private function call(headless_browser $brw, string $copy, string $hash): ?array
    {
        $start = microtime(true);
        $json = $brw->text('file://' . $copy . '#' . $hash, self::RESULT_ID);
        $result = $json === null ? null : json_decode($json, true);
        if (is_array($result)) {
            $result[self::CALL_MS] = (microtime(true) - $start) * 1000;
        } else {
            $result = null;
        }
        return $result;
    }

    /**
     * @param array $fields the fields of a result, each with its label and the milliseconds of an edit
     * @return array the milliseconds of an edit by the label of the field
     */
    private function ms_by_label(array $fields): array
    {
        $result = [];
        foreach ($fields as $field) {
            $result[$field[self::LABEL]] = $field[self::MS];
        }
        return $result;
    }

    /**
     * @param array $steps the steps that a page has measured, each with its name and milliseconds
     * @return array the milliseconds by the name of the step
     */
    private function ms_by_name(array $steps): array
    {
        $result = [];
        foreach ($steps as $step) {
            $result[$step[self::NAME]] = $step[self::MS];
        }
        return $result;
    }

    private function ms(float|int|null $ms): string
    {
        return $ms === null ? '' : number_format($ms, 2, '.', '');
    }

    private function kb(?int $size): string
    {
        return $size === null ? '' : number_format($size / 1000, 0, '.', '');
    }

    private function count(?array $list): string
    {
        return $list === null ? '' : (string)count($list);
    }

    private function ratio(float $ms, float $base): string
    {
        return $base > 0 ? number_format($ms / $base, 1, '.', '') : '';
    }

}
