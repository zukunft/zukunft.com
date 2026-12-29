<?php

/*

    model/system/system_time_list.php - a list of system error objects
    ---------------------------------

    $sys_tim_lst is the suggested var name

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

    Copyright (c) 1995-2025 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com
  
*/

namespace Zukunft\ZukunftCom\main\php\cfg\system;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_SYSTEM . 'system_time.php';
include_once paths::MODEL_SYSTEM . 'system_time_type_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Closure;
use DateTime;

class system_time_list
{

    // the microtime is in seconds and the system_times table in milliseconds
    const int MILLISECONDS_PER_SECOND = 1000;
    // the sections that are remembered to return to; a section that is switched to and never
    // ended e.g. the explicit sections of a test does not let the stack grow without limit
    const int MAX_SECTION_DEPTH = 64;
    // between a category and one of its steps e.g. "api_wait > db_map", so that the report shows the step within the category
    const string STEP_SEP = ' > ';
    // the part of a split category in the report that no step names e.g. the page frame of the url to html time
    const string GROUP_REST = 'rest';
    // the report of the whole run shows one category per line and the steps of a category indented below it
    const string REPORT_LINE = "\n";
    const string REPORT_INDENT = '    ';
    // a step of the report of the whole run below these seconds is only part of the sum of the small steps
    const float REPORT_MIN_STEP_SEC = 0.5;
    const string SMALL_STEPS = 'others below';
    // the status line of a read names the first names of its data and the number of the others
    // e.g. '"PV capacity", "Switzerland", "nuclear power plant" ... and 306 more'
    const int READ_NAMES = 3;
    const string READ_NAME_START = '"';
    const string READ_NAME_SEP = '", "';
    const string READ_NAME_END = '"';
    const string READ_MORE_BEFORE = ' ... and ';
    const string READ_MORE = ' more';
    // the status line names the data for the user and in brackets the step with the sql for the developer
    // e.g. '"PV capacity" ... and 306 more (db_read of sql value_list_by_phr_lst)'
    const string STATUS_SEP = ', ';
    const string STATUS_SQL = ' of sql ';
    const string STATUS_STEP_START = ' (';
    const string STATUS_STEP_END = ')';
    const string STATUS_ROWS_OF = ' of ';
    // the progress line of the test log names the first parameters of the sql e.g. 'db_read of sql word_by_id with 12'
    // and of a longer parameter e.g. a hash only its length, because the test log is pasted into committed files
    const string SQL_PAR_START = ' with ';
    const int SQL_PAR_MAX_LEN = 30;
    const string SQL_PAR_CHARS = ' chars';
    // the number of the slowest sql statements that sql_report names
    const int SLOW_SQL = 5;

    /*
     * object vars
     */

    // the protected main var
    // list of the total execution times
    private array $lst = [];
    // list of the execution times of the last section
    private array $section_lst = [];
    private float $start_time = 0;

    private string $cur_cat = '';
    // the sections around the current section with the outermost first
    private array $pre_cats = [];
    // called with the category of each switch but of a sql creation and again while a step runs (progress), so that
    // the test log can show what a long test does; null outside the tests
    public ?Closure $on_switch = null;
    // the last data step e.g. of the phrase data, the phrase it works on and the name of the last created sql, which a status line names
    public string $data_step = '';
    public string $phrase_name = '';
    public string $sql_name = '';
    // the parameters of the sql that runs, which only the progress line of the test log names (sql_step)
    private array $sql_par = [];
    // per sql name the seconds and the number of the calls since reset_sql (sql_report)
    private array $sql_lst = [];
    // the data of the read that runs e.g. '"PV capacity" ... and 306 more' (start_read)
    private string $read_of = '';
    // the position of a long loop e.g. 1200 of 5000 rows (progress_rows); a total of 0 for no loop
    private int $row_pos = 0;
    private int $row_total = 0;


    /*
     * interface
     */

    /**
     * @param string $step the category counted now e.g. "db_read"
     * @return string the step of a status line with the data of the read or else the phrase and the last data step
     *                and in brackets the step with the sql e.g. ""PV capacity" ... and 306 more (db_read of sql value_list_by_phr_lst)"
     */
    function status_step(string $step): string
    {
        // the data of the read names what is loaded now better than the data step before it; the phrase first,
        // because it changes more often than the data step and the user knows it
        $data = $this->read_of;
        if ($data == '') {
            $data = implode(self::STATUS_SEP, array_filter([$this->phrase_name, $this->data_step]));
        }
        // the position of a long loop, so that the user sees how far it is
        if ($this->row_total > 0) {
            $rows = $this->row_pos . self::STATUS_ROWS_OF . $this->row_total;
            $data = implode(self::STATUS_SEP, array_filter([$data, $rows]));
        }
        // the step and the sql in brackets, because they are the technical names for the developer
        $technical = $step;
        if ($this->sql_name != '') {
            $technical .= self::STATUS_SQL . $this->sql_name;
        }
        $result = $technical;
        if ($data != '') {
            $result = $data . self::STATUS_STEP_START . $technical . self::STATUS_STEP_END;
        }
        return $result;
    }

    /**
     * @param string $name the name of the sql that is created or runs e.g. word_by_id
     * @param array $par the parameters of the sql that runs, empty for a created sql, so that it has not those of the read before
     * @return void
     */
    function set_sql(string $name, array $par = []): void
    {
        $this->sql_name = $name;
        $this->sql_par = $par;
    }

    /**
     * @param string $step the category counted now e.g. "db_read"
     * @return string the step with the sql and its first parameters for the progress line of the test log
     *                e.g. "db_read of sql word_by_id with 12", which is not shown to a visitor of the page
     */
    function sql_step(string $step): string
    {
        $result = $step;
        if ($this->sql_name != '') {
            $result .= self::STATUS_SQL . $this->sql_name;
            $short = fn($par) => strlen((string)$par) > self::SQL_PAR_MAX_LEN
                ? strlen((string)$par) . self::SQL_PAR_CHARS : (string)$par;
            $pars = array_map($short, array_slice($this->sql_par, 0, self::READ_NAMES));
            if ($pars != []) {
                $result .= self::SQL_PAR_START . implode(self::STATUS_SEP, $pars);
            }
        }
        return $result;
    }

    /**
     * count the time of one sql call
     *
     * @param string $name the name of the sql statement e.g. word_by_id
     * @param float $sec the seconds that the database has needed
     * @return void
     */
    function add_sql(string $name, float $sec): void
    {
        [$sum, $calls] = $this->sql_lst[$name] ?? [0.0, 0];
        $this->sql_lst[$name] = [$sum + $sec, $calls + 1];
    }

    /**
     * forget the sql calls until now e.g. at the start of a job
     * @return void
     */
    function reset_sql(): void
    {
        $this->sql_lst = [];
    }

    /**
     * @return string the time of all sql calls since reset_sql and the slowest statements by their sum
     *                e.g. "sql 41.2 sec in 520 calls, slowest: result_by_grp 30.5 sec in 400 calls"
     */
    function sql_report(): string
    {
        $lst = $this->sql_lst;
        uasort($lst, fn(array $a, array $b) => $b[0] <=> $a[0]);
        $slow = [];
        foreach (array_slice($lst, 0, self::SLOW_SQL, true) as $name => [$sec, $calls]) {
            $slow[] = $this->sql_text((string)$name, $sec, $calls);
        }
        $result = $this->sql_text('sql', array_sum(array_column($lst, 0)), array_sum(array_column($lst, 1)));
        if ($slow != []) {
            $result .= ', slowest: ' . implode(', ', $slow);
        }
        return $result;
    }

    /**
     * @param string $name the name of the sql statement
     * @param float $sec the seconds of all calls
     * @param int $calls the number of the calls
     * @return string the time of a statement e.g. "word_by_id 1.2 sec in 40 calls"
     */
    private function sql_text(string $name, float $sec, int $calls): string
    {
        return $name . ' ' . round($sec, 1) . ' sec in ' . $calls . ' calls';
    }

    /**
     * name the data of a read in the status line until end_read, so that the user sees which data a slow read loads,
     * without the position of a loop around it, whose rows are not the rows of the read
     *
     * @param array $names the names of the selection e.g. of the phrases of the values; empty to name no data
     * @return void
     */
    function start_read(array $names): void
    {
        $this->end_rows();
        $this->read_of = '';
        if ($names != []) {
            $shown = array_slice($names, 0, self::READ_NAMES);
            $more = count($names) - count($shown);
            $this->read_of = self::READ_NAME_START . implode(self::READ_NAME_SEP, $shown) . self::READ_NAME_END;
            if ($more > 0) {
                $this->read_of .= self::READ_MORE_BEFORE . $more . self::READ_MORE;
            }
        }
    }

    /**
     * the data of the read is not named by the steps after it
     * @return void
     */
    function end_read(): void
    {
        $this->read_of = '';
    }

    /**
     * name the step that runs again without a switch, so that the listener can send its due status line also while
     * one step runs for seconds e.g. a database read (sql_db::pg_wait_with_status)
     *
     * @return void
     */
    function progress(): void
    {
        if ($this->on_switch !== null) {
            ($this->on_switch)($this->cur_cat);
        }
    }

    /**
     * name the position of a long php loop in the status line until end_rows and name the step again, so that the
     * listener sends its due line also while the loop runs; called per row, because the listener sends at most once
     * per period
     *
     * @param int $pos the number of the rows done e.g. 1200 of the rows of a read that are mapped
     * @param int $total the number of all rows of the loop e.g. 5000
     * @return void
     */
    function progress_rows(int $pos, int $total): void
    {
        $this->row_pos = $pos;
        $this->row_total = $total;
        $this->progress();
    }

    /**
     * the position of the loop is not named by the steps after it
     * @return void
     */
    function end_rows(): void
    {
        $this->row_total = 0;
    }

    /**
     * @return bool true if a listener waits for the steps e.g. for the status lines of a slow api call
     */
    function has_listener(): bool
    {
        $result = ($this->on_switch !== null);
        return $result;
    }

    /**
     * start the timing of a section within the current section or, without a type, end the
     * current section and continue with the section around it; also a section of the same type
     * is remembered, so that each end returns to the section that has been counted before its start
     *
     * @param string $typ the category of the following
     * @param bool $do_snap
     * @return void
     */
    function switch(string $typ = '', bool $do_snap = false): void
    {
        $ended = $this->cur_cat;
        // stop current time measurement
        $this->stop();
        if ($typ == '') {
            // continue with previous time measurement
            $this->continue();
        } else {
            // remember current in stack
            $this->pre_cats[] = $this->cur_cat;
            if (count($this->pre_cats) > self::MAX_SECTION_DEPTH) {
                array_shift($this->pre_cats);
            }
            $this->cur_cat = $typ;
            // start time counting
            $this->start($typ);
        }
        if ($this->on_switch !== null and !$this->is_sql_create_switch($ended)) {
            ($this->on_switch)($this->cur_cat);
        }
    }

    /**
     * start counting a database write with its own sql name, because only the creation of a select names its sql
     * (see sql_creator::sql), so that e.g. the insert of a warning is not shown as the select that has been run before
     *
     * @param string $sql_name the name of the prepared write e.g. sys_log_insert_01151501005
     * @param string $status what the write adds that a visitor of the page may see e.g. the text of a warning (sql_par::status)
     * @return void
     */
    function switch_write(string $sql_name, string $status = ''): void
    {
        $this->set_sql($sql_name);
        if ($status != '') {
            $this->sql_name .= ': ' . $status;
        }
        $this->switch(system_time_type::DB_WRITE);
    }

    /**
     * @return string the category that is counted now or an empty string if none is counted
     */
    function current(): string
    {
        return $this->cur_cat;
    }

    /**
     * @return string description of the execution times by category
     */
    function report(float $expected = 0): string
    {
        $total = 0.0;
        $time_report = '';
        $times = $this->times_with_steps_in_group($this->lst);
        arsort($times);
        foreach ($times as $cat => $time) {
            $time_report .= $this->time_text($cat, $time) . self::REPORT_LINE;
            $time_report .= $this->steps_lines($cat, $this->lst);
            $total = $total + $time;
        }
        $time_report .= 'measured ' . round($total, 4) .
            ' / unmeasured ' . round($expected - $total, 4);
        return $time_report;
    }

    /**
     * @param array $times the seconds per category of the whole run or of the last section
     * @return array the seconds per category in the same order, the steps counted in the category they
     *               split (see split), so that it stays comparable with a run without split
     */
    private function times_with_steps_in_group(array $times): array
    {
        $result = [];
        foreach ($times as $cat => $time) {
            $key = explode(self::STEP_SEP, $cat, 2)[0];
            $result[$key] = ($result[$key] ?? 0) + $time;
        }
        return $result;
    }

    /**
     * @param string $cat a category of the report
     * @param array $times the seconds per category of the whole run or of the last section
     * @return array the seconds per step of the category incl. the rest that no step names, the longest
     *               first, empty for a category without steps
     */
    private function steps_of(string $cat, array $times): array
    {
        $prefix = $cat . self::STEP_SEP;
        $result = [];
        foreach ($times as $step => $time) {
            if (str_starts_with($step, $prefix)) {
                $result[substr($step, strlen($prefix))] = $time;
            }
        }
        if ($result != []) {
            $result[self::GROUP_REST] = $times[$cat] ?? 0;
        }
        arsort($result);
        return $result;
    }

    /**
     * the steps of a category for the report of the whole run, one per line and indented, followed
     * by an empty line; the steps below the limit are summed in one line, so that the lines still
     * add up to the time of the category
     *
     * @param string $cat a category of the report
     * @param array $times the seconds per category of the whole run
     * @return string the lines of the steps or an empty string for a category without steps
     */
    private function steps_lines(string $cat, array $times): string
    {
        $steps = $this->steps_of($cat, $times);
        $result = '';
        $small = 0.0;
        foreach ($steps as $step => $time) {
            if ($time >= self::REPORT_MIN_STEP_SEC) {
                $result .= self::REPORT_INDENT . $this->time_text($step, $time) . self::REPORT_LINE;
            } else {
                $small += $time;
            }
        }
        if ($small != 0) {
            $result .= self::REPORT_INDENT . $this->time_text(self::small_steps_name(), $small) . self::REPORT_LINE;
        }
        if ($steps != []) {
            $result .= self::REPORT_LINE;
        }
        return $result;
    }

    /**
     * @param string $cat a category of the section report
     * @param array $times the seconds per category of the last section
     * @return string the steps of the category in one line e.g. " [db_map: 19.3 sec, rest: 5.5 sec]", empty without steps
     */
    private function steps_inline(string $cat, array $times): string
    {
        $texts = [];
        foreach ($this->steps_of($cat, $times) as $step => $time) {
            $texts[] = $this->time_text($step, $time);
        }
        $result = '';
        if ($texts != []) {
            // square brackets, because the section report is shown within round brackets
            $result = ' [' . implode(', ', $texts) . ']';
        }
        return $result;
    }

    /**
     * @return string the name of the line that sums the steps below the limit e.g. "others below 0.5 sec"
     */
    static function small_steps_name(): string
    {
        return self::SMALL_STEPS . ' ' . self::REPORT_MIN_STEP_SEC . ' sec';
    }

    /**
     * @param string $name the category or step
     * @param float $time the seconds of the category or step
     * @return string the line of the report e.g. "db_map: 19.3 sec"
     */
    private function time_text(string $name, float $time): string
    {
        return $name . ': ' . round($time, 4) . ' sec';
    }

    /**
     * @return string description of the execution times by category of the last section, the longest first, so
     *                that e.g. a timeout line starts with the part that has taken the time
     */
    function section_report(float $expected = 0): string
    {
        $total = 0.0;
        $time_report = '';
        $times = $this->times_with_steps_in_group($this->section_lst);
        arsort($times);
        foreach ($times as $cat => $time) {
            if ($time_report != '') {
                $time_report .= ', ';
            } else {
                $time_report .= 'section ';
            }
            $time_report .= $cat . ': ' . round($time, 4) . ' sec' . $this->steps_inline($cat, $this->section_lst);
            $total = $total + $time;
        }
        $unmeasured = $expected - $total;
        // show only how much has been measured if this is relevant
        $measured_relevant = false;
        if (abs($total) > 0.1 and abs($unmeasured) > 0.01) {
            $measured_relevant = true;
        }
        // if a relevant amount of time has not been measured, report it
        $unmeasured_relevant = false;
        if ($measured_relevant and abs($unmeasured) > 0.1) {
            $unmeasured_relevant = true;
        }
        if ($measured_relevant) {
            $time_report .= ' -> measured ' . round($total, 4);
        }
        if ($measured_relevant and $unmeasured_relevant) {
            $time_report .= ' / ';
        }
        if ($unmeasured_relevant) {
            $time_report .= 'unmeasured ' . round($expected - $total, 4);
        }
        return $time_report;
    }

    /**
     * start a new measurement section, so that the section report shows only the times of the
     * next section; called whenever the caller restarts its section timer, because a report that
     * still contains the times of the previous sections would show more time than the section took
     *
     * @return void
     */
    function reset_section(): void
    {
        $this->section_lst = [];
    }

    /**
     * the system time rows of one request: a row with the total time if the request has been slow
     * and a row per measured step if it has been very slow, so that the admin sees which step to optimize
     *
     * @param float $start the microtime when the request has been received
     * @param float $end the microtime when the answer has been created
     * @param string $url the request url as received to find the slow call
     * @param float $log_limit seconds above which the total time of the request is written
     * @param float $detail_limit seconds above which also the time of each step is written
     * @param system_time_type_list $sys_tim_typ_lst to get the database id of the request and step areas
     * @return system_time[] the rows to write, empty if the request has not been slower than the log limit
     */
    function slow_request_rows(
        float                 $start,
        float                 $end,
        string                $url,
        float                 $log_limit,
        float                 $detail_limit,
        system_time_type_list $sys_tim_typ_lst
    ): array
    {
        $rows = [];
        $duration = $end - $start;
        if ($duration > $log_limit) {
            $rows[] = $this->time_row(system_time_type::API_REQUEST, $duration, $start, $end, $url, $sys_tim_typ_lst);
        }
        if ($duration > $log_limit and $duration > $detail_limit) {
            foreach ($this->steps($end) as $cat => $step_duration) {
                $rows[] = $this->time_row($cat, $step_duration, $start, $end, $url, $sys_tim_typ_lst);
            }
        }
        return $rows;
    }

    /**
     * @return float seconds above which a request is written to the system times
     *               (config.yaml user > default > frontend > behaviour > response time > log)
     */
    static function log_limit(): float
    {
        global $cfg;
        $names = [triples::RESPONSE_TIME, words::LOG, words::FRONTEND, words::BEHAVIOUR];
        return $cfg?->get_by($names, def_shared::FALLBACK_RESPONSE_TIME_LOG) ?? def_shared::FALLBACK_RESPONSE_TIME_LOG;
    }

    /**
     * the seconds of each step of a slow api request for the json of the answer
     * (see controller::with_time), so that the caller can split its wait for the answer
     *
     * @param float $start the microtime when the request has been received
     * @param float $end the microtime when the answer is sent
     * @param float $limit seconds above which the steps are named
     * @return array the seconds per step with the longest first, empty if the request has not been slower than the limit
     */
    function answer_steps(float $start, float $end, float $limit): array
    {
        $result = [];
        if ($end - $start > $limit) {
            foreach ($this->steps($end) as $cat => $seconds) {
                $result[$cat] = round($seconds, 4);
            }
        }
        return $result;
    }

    /**
     * @return float seconds above which an api answer names the time of each step in its json
     *               (config.yaml user > default > frontend > behaviour > response time > api)
     */
    static function answer_limit(): float
    {
        global $cfg;
        $names = [triples::RESPONSE_TIME, words::API, words::FRONTEND, words::BEHAVIOUR];
        return $cfg?->get_by($names, def::FALLBACK_RESPONSE_TIME_API) ?? def::FALLBACK_RESPONSE_TIME_API;
    }


    /*
     * timing
     */

    private function start(string $typ = ''): void
    {
        $this->start_time = microtime(true);
    }

    private function stop(): void
    {
        if ($this->cur_cat != '') {
            // add time to list
            $key = $this->cur_cat;
            $end_time = microtime(true);
            $duration = $end_time - $this->start_time;
            $this->add($duration, $key);
        }
    }

    private function continue(): void
    {
        // switch to previous category and continue with time counting
        $this->cur_cat = array_pop($this->pre_cats) ?? '';
        $this->start($this->cur_cat);
    }

    /**
     * the creation of a sql takes microseconds, so its start and its end name no step, which a status line
     * would else show for as long as the read after it runs (docs/llm/dev-log/2026-12-18_npp_page_loading.md)
     *
     * @param string $ended the category that the switch has ended e.g. sql_create at the end of sql_creator::sql
     * @return bool true if the switch starts or ends the creation of a sql
     */
    private function is_sql_create_switch(string $ended): bool
    {
        $result = ($ended == system_time_type::SQL_CREATE or $this->cur_cat == system_time_type::SQL_CREATE);
        return $result;
    }

    /**
     * @param float $end the microtime of the end of the request
     * @return array the seconds per step with the longest first, including the step that is still running
     */
    private function steps(float $end): array
    {
        $steps = $this->lst;
        // the running step is not yet stopped, so its time up to the end is added without stopping it
        if ($this->cur_cat != '') {
            $steps[$this->cur_cat] = ($steps[$this->cur_cat] ?? 0) + $end - $this->start_time;
        }
        arsort($steps);
        return $steps;
    }

    /**
     * @param string $code_id the area of the time e.g. the whole api request or one step
     * @param float $seconds the time used by the area
     * @param float $start the microtime when the request has been received
     * @param float $end the microtime when the answer has been created
     * @param string $url the request url as received
     * @param system_time_type_list $sys_tim_typ_lst to get the database id of the area
     * @return system_time the row to write
     */
    private function time_row(
        string                $code_id,
        float                 $seconds,
        float                 $start,
        float                 $end,
        string                $url,
        system_time_type_list $sys_tim_typ_lst
    ): system_time
    {
        $sys_tim = new system_time();
        $sys_tim->start_time = new DateTime()->setTimestamp((int)$start);
        $sys_tim->end_time = new DateTime()->setTimestamp((int)$end);
        // a step without own area is still written, as not specified; id() has logged the missing area
        $sys_tim->type_id = $sys_tim_typ_lst->id($code_id);
        if ($sys_tim->type_id <= 0) {
            $sys_tim->type_id = $sys_tim_typ_lst->default_id();
        }
        $sys_tim->url = $url;
        $sys_tim->milliseconds = (int)round($seconds * self::MILLISECONDS_PER_SECOND);
        return $sys_tim;
    }


    /*
     * modify
     */

    function add(float $duration, string $key): void
    {
        if (array_key_exists($key, $this->lst)) {
            $this->lst[$key] = $this->lst[$key] + $duration;
        } else {
            $this->lst[$key] = $duration;
        }
        if (array_key_exists($key, $this->section_lst)) {
            $this->section_lst[$key] = $this->section_lst[$key] + $duration;
        } else {
            $this->section_lst[$key] = $duration;
        }
    }

    /**
     * book a part of the time of one category to another category e.g. the api wait that the
     * frontend has measured within the url to html time
     *
     * @param float $duration the seconds to move
     * @param string $from the category that has counted the time
     * @param string $to the category that the time belongs to
     * @return void
     */
    function move(float $duration, string $from, string $to): void
    {
        if ($duration > 0) {
            $this->add(-$duration, $from);
            $this->add($duration, $to);
        }
    }

    /**
     * book the time of steps out of the category that has counted it, so that the report shows the
     * steps within the category e.g. the backend steps within the api wait
     *
     * @param string $cat the category that has counted the time of the steps
     * @param array $steps the seconds per step
     * @return void
     */
    function split(string $cat, array $steps): void
    {
        foreach ($steps as $step => $seconds) {
            $this->move($seconds, $cat, $cat . self::STEP_SEP . $step);
        }
    }

    /**
     * book the times that the html frontend has measured out of the category that is counted now,
     * because it has counted them: the wait for the backend as api wait split into the backend
     * steps and the html creation per component type within the category
     *
     * @param float $api_wait the seconds that the frontend has waited for the backend since the last booking
     * @param array $api_steps the seconds per backend step of this wait
     * @param array $html_steps the seconds per component type of the html creation since the last booking
     * @return void
     */
    function book_frontend(float $api_wait, array $api_steps, array $html_steps): void
    {
        $cat = $this->current();
        if ($cat != '') {
            $this->move($api_wait, $cat, system_time_type::API_WAIT);
            $this->split(system_time_type::API_WAIT, $api_steps);
            $this->split($cat, $html_steps);
        }
    }

    /**
     * add the time from the request until the timing has started, which the includes of the script take
     *
     * @param float $request_start the microtime of the request e.g. from server_guard::request_start_time, 0 if unknown
     * @param float $start the microtime when the timing has started
     * @return void
     */
    function add_script_loading(float $request_start, float $start): void
    {
        if ($request_start > 0) {
            $this->add($start - $request_start, system_time_type::SCRIPT_LOADING);
        }
    }


    /*
     * save
     */

    private function save(): user_message
    {
        return new user_message(); // the ok message IS the return value of this not yet implemented save
    }
}