<?php

/*

    test/unit/sys_log_tests.php - unit testing of the user log functions
    ---------------------------
  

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

    Copyright (c) 1995-2022 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once html_paths::SYSTEM . 'system_time_list.php';
include_once paths::SHARED_TYPES . 'component_types.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_HELPER . 'system_object.php';
include_once paths::MODEL_LOG_TEXT . 'text_log.php';
include_once paths::MODEL_SYSTEM . 'system_time.php';
include_once paths::MODEL_SYSTEM . 'system_time_list.php';
include_once paths::MODEL_SYSTEM . 'system_time_slow_list.php';
include_once paths::MODEL_SYSTEM . 'sys_log_function.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'files.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'sys_log_levels.php';
include_once test_paths::CREATE . 'test_users.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\const\files as files_shared;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\web\system\system_time_list as system_time_list_ui;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_functions;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\log_text\text_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_list;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_slow_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\test\php\create\test_sys_log;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\utils\test_base;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use DateTime;
use DateTimeInterface;

class sys_log_tests
{

    // const used for system testing
    CONST string TV_TIME = '2023-01-03T20:59:59+0100'; // time for unit tests
    CONST string TV_TIME_TWO = '2023-01-03T21:58:58+0100'; // a second time for unit tests
    CONST string TV_TIME_ASSIGNED = '2023-01-04T09:12:34+0100'; // a third time for unit tests
    CONST string TV_TIME_CLOSED = '2023-01-05T10:23:45+0100'; // a fourth time for unit tests
    CONST string TV_LOG_TEXT = 'the log text that describes the problem for the user or system admin';
    CONST string TV_LOG_TRACE = 'the technical trace back description for debugging';
    CONST string TV_FUNC_NAME = 'name of the function that has caused the exception';
    CONST string TV_SOLVE_ID = 'code id of the suggested solver of the problem';
    CONST string TV_DESCRIPTION = 'the error has been replicated and the fix will be deployed';
    CONST string T2_TIME = '2023-01-03T21:45:01+0100'; // time for unit tests
    CONST string T2_LOG_TEXT = 'the log 2 text that describes the problem for the user or system admin';
    CONST string T2_LOG_TRACE = 'the technical trace 2 back description for debugging';
    CONST string T2_FUNC_NAME = 'name 2 of the function that has caused the exception';
    CONST string THROTTLE_FILE_PREFIX = 'zukunft_test_sys_log_throttle_';
    CONST string THROTTLE_LINK_SUFFIX = '_link';
    // the repeats of the log text for a same start of two texts that is longer than a text cut for a display
    CONST int LONG_TEXT_REPEAT = 4;
    CONST string T2_SOLVE_ID = 'code id 2 of the suggested solver of the problem';
    // a pause much longer than two following statements, so the step time test never depends on the machine speed
    // in micro seconds, because usleep() takes them
    CONST int STEP_PAUSE_USEC = 100000;
    CONST int USEC_PER_SEC = 1000000;
    // derived, so the compared pause never differs from the slept one
    CONST float STEP_PAUSE_SEC = self::STEP_PAUSE_USEC / self::USEC_PER_SEC;
    // a request url and request times below, between and above the fallback log and detail limits
    CONST string TV_URL = '/api/sysLogList/index.php';
    CONST float TV_FAST_SEC = 1.0;
    CONST int TV_SLOW_MS = 1600;
    CONST float TV_SLOW_SEC = self::TV_SLOW_MS / system_time_list::MILLISECONDS_PER_SECOND;
    CONST float TV_VERY_SLOW_SEC = 2.5;
    // the measured steps of the very slow request
    CONST int TV_STEP_DB_READ_MS = 1500;
    CONST float TV_STEP_DB_READ_SEC = self::TV_STEP_DB_READ_MS / system_time_list::MILLISECONDS_PER_SECOND;
    CONST float TV_STEP_LOAD_TYPES_SEC = 0.4;
    CONST string TV_STEP_UNKNOWN = 'step without system time type';
    // the last data step, its phrase and sql of a slow api call, which its status line names
    CONST string TV_DATA_STEP = 'walk step 2 of 40 walked, next: 12';
    CONST string TV_PHRASE_NAME = 'PV capacity';
    CONST string TV_SQL_NAME = 'triple_list_by_phr_lst_up';
    // the data of a slow read of the values of a phrase list, of which the status line names the first phrases
    CONST array TV_READ_NAMES = ['PV capacity', 'Switzerland', 'nuclear power plant', 'construction cost', 'year'];
    CONST string TV_READ_TEXT = '"PV capacity", "Switzerland", "nuclear power plant" ... and 2 more';
    // the position of a long loop e.g. of the mapping of the rows of the read above
    CONST int TV_ROW_POS = 1200;
    CONST int TV_ROW_TOTAL = 5000;
    CONST string TV_ROW_TEXT = '1200 of 5000';
    // the write of a warning that a slow api call does while it reads e.g. the triples of a phrase list
    CONST string TV_SQL_WRITE = 'sys_log_insert_01151501005';
    // the parameters of a read, of which the progress line of the test log names the first, and a hash that it hides
    CONST array TV_SQL_PAR = [12, 'Pi', 3, 'not shown'];
    CONST string TV_SQL_PAR_TEXT = ' with 12, Pi, 3';
    CONST string TV_SQL_PAR_HASH = '$2y$10$abcdefghijklmnopqrstuvwxyz0123456789ABCDEFGHIJKLMNOPQ';
    // the start time of a slow request as read from the database
    CONST string TV_TIME_DB = '2023-01-03 20:59:59';
    // the trace of a warning of log_warning_msg, whose first two frames are the calls within the log functions
    CONST string TV_TRACE_LOG_FILE = '/var/www/html/src/main/php/cfg/log_text/text_log_functions.php';
    CONST string TV_TRACE_CALLER = '#2 /var/www/html/src/main/php/cfg/word/word.php(55): log_warning_msg()' . "\n" . '#3 {main}';
    CONST string TV_TRACE = '#0 ' . self::TV_TRACE_LOG_FILE . '(270): log_msg()' . "\n"
        . '#1 ' . self::TV_TRACE_LOG_FILE . '(480): log_warning()' . "\n" . self::TV_TRACE_CALLER;
    // a script file with the exception handler of the test scripts, that throws if it is called with a parameter;
    // a file, because php ends the code of "php -r" with another exit code
    CONST string TV_SCRIPT_PREFIX = 'zukunft_test_exit_code_';
    CONST string TV_SCRIPT = <<<'PHP'
        <?php
        include_once 'test_const.php';
        set_exception_handler('log_php_exception_timestamped');
        if (isset($argv[1])) {
            throw new Exception($argv[1]);
        }
        PHP;

    function run(test_cleanup $t): void
    {

        global $sys;

        // init
        $sc = new sql_creator();
        $t_sys = new test_sys_log($t);
        $msg = new user_message($t->usr1);
        $t->name = 'sys_log->';
        $t->resource_path = 'db/sys_log/';

        // start the test section (ts)
        $ts = 'unit log ';
        $t->header($ts);

        $t->subheader($ts . 'critical error output escaping');

        // a critical error echoes the (possibly request-derived) message to the user, so it must be
        // html-escaped or a crafted value (e.g. a url mask reaching log_err) could inject script into
        // the error response (reflected xss); see text_log_functions.php::critical_error_html
        $xss_payload = '<script>alert(1)</script>';
        $err_html = \critical_error_html($xss_payload);
        $test_name = 'the critical error html escapes an injected script tag';
        $t->assert_text_contains($test_name, $err_html, htmlspecialchars($xss_payload, ENT_QUOTES));
        $test_name = 'the critical error html does not echo the raw script tag';
        $t->assert_text_not_contains($test_name, $err_html, $xss_payload);
        // the internal function / file name is not disclosed to the user (information disclosure);
        // it stays in the sys_log for the admin, so the user-facing html has no 'by <function>' part
        $test_name = 'the critical error html does not disclose an internal function or file name';
        $t->assert_text_not_contains($test_name, $err_html, ' by ');
        // outside prod each internal error is also written where it happens, in a web page escaped like above
        $test_name = 'the line of an internal error has the keyword of the test errors';
        $t->assert_text_contains($test_name, \internal_error_line('fnc', $xss_payload, false), 'ERROR internal fnc: ');
        $test_name = '... and in a web page it does not echo the raw script tag';
        $t->assert_text_not_contains($test_name, \internal_error_line('fnc', $xss_payload, true), $xss_payload);
        $test_name = 'the internal errors are not written where they happen in prod';
        $t->assert_false($test_name, system_object::echo_errors_default(ENV_PROD));
        $test_name = '... but in the test environment';
        $t->assert_true($test_name, system_object::echo_errors_default(ENV_UA));
        $test_name = '... in dev';
        $t->assert_true($test_name, system_object::echo_errors_default(ENV_DEV));
        $test_name = '... and if no environment is set';
        $t->assert_true($test_name, system_object::echo_errors_default(''));

        $t->subheader($ts . 'exit code of a test script');

        // install.sh counts a crashed test script by its exit code
        $script_file = tempnam(sys_get_temp_dir(), self::TV_SCRIPT_PREFIX);
        file_put_contents($script_file, self::TV_SCRIPT);
        [$crash_code, $crash_text] = $this->run_script($script_file, self::TV_LOG_TEXT);
        [$fine_code] = $this->run_script($script_file);
        unlink($script_file);
        $test_name = 'a script with an uncaught exception ends with an error';
        $t->assert($test_name, $crash_code, text_log::EXIT_UNCAUGHT);
        $test_name = '... after it has written the message';
        $t->assert_text_contains($test_name, $crash_text, self::TV_LOG_TEXT);
        $test_name = '... but a script without exception ends without an error';
        $t->assert($test_name, $fine_code, 0);

        $t->subheader($ts . 'debug step time');

        // a debug line shows the duration of its step, because its timestamp shows the runtime already
        $log_txt = new text_log();
        usleep(self::STEP_PAUSE_USEC);
        $test_name = 'the step time includes the pause since the last line';
        $t->assert_true($test_name, (float)$log_txt->since_last() >= self::STEP_PAUSE_SEC);
        $log_txt->time_stamp_lines(self::TV_LOG_TEXT);
        // negative: after a new line the step time starts again and is not the runtime
        $test_name = '... and starts again with the next line';
        $t->assert_true($test_name, (float)$log_txt->since_last() < self::STEP_PAUSE_SEC);
        // negative: an empty text gets no time stamped line
        $test_name = 'an empty text has no time stamp line';
        $stamped_empty = $log_txt->time_stamp_lines('');
        $t->assert($test_name, $stamped_empty, '');
        // the test log shows what a long step does, if it has had no line for the response time target
        $test_name = 'a progress line is written after the given seconds without a line';
        usleep(self::STEP_PAUSE_USEC);
        ob_start();
        $written = $log_txt->progress(self::TV_LOG_TEXT, self::STEP_PAUSE_SEC);
        $progress_out = ob_get_clean();
        $t->assert_true($test_name, $written);
        $test_name = '... with its text';
        $t->assert_text_contains($test_name, $progress_out, self::TV_LOG_TEXT);
        // negative: right after a line no progress line is written, so that the log is not filled with them
        $test_name = '... but not right after a line';
        ob_start();
        $written = $log_txt->progress(self::TV_LOG_TEXT, self::STEP_PAUSE_SEC);
        $t->assert($test_name, ob_get_clean(), '');
        $test_name = '... which is reported as not written';
        $t->assert_false($test_name, $written);
        // negative: without seconds the progress is switched off
        $test_name = '... and never without seconds';
        usleep(self::STEP_PAUSE_USEC);
        ob_start();
        $log_txt->progress(self::TV_LOG_TEXT, 0);
        $t->assert($test_name, ob_get_clean(), '');
        // the own progress lines of an import are written by the system log, which the progress line waits for
        $sys_log = new text_log();
        usleep(self::STEP_PAUSE_USEC);
        $sys_log->time_stamp();
        $test_name = 'no progress line right after a line of the other log e.g. of an import';
        ob_start();
        $written = $log_txt->progress(self::TV_LOG_TEXT, self::STEP_PAUSE_SEC, $sys_log);
        $t->assert($test_name, ob_get_clean(), '');
        $test_name = '... which is reported as not written';
        $t->assert_false($test_name, $written);
        // positive: if both logs have had no line for the seconds, the progress line is written
        $test_name = '... but after the seconds without a line in both logs';
        usleep(self::STEP_PAUSE_USEC);
        ob_start();
        $written = $log_txt->progress(self::TV_LOG_TEXT, self::STEP_PAUSE_SEC, $sys_log);
        ob_get_clean();
        $t->assert_true($test_name, $written);
        $test_name = 'the test log waits twice the response time target for a progress line';
        $t->assert($test_name, test_base::PROGRESS_FACTOR, 2);
        // the reset writes the tables dropped within one response time target in one line
        $test_name = 'the dropped tables are named in one line';
        $dropped = array_slice(def::DB_TABLE_LIST, 0, 2);
        $t->assert($test_name, sql_db::drop_line($dropped), 'DROP TABLE config, sys_log_functions');
        // negative: without a dropped table no line is written
        $test_name = '... but no line without a dropped table';
        $t->assert($test_name, sql_db::drop_line([]), '');

        $t->subheader($ts . 'level written to the sys_log');

        $test_name = 'an error is written to the system log';
        $t->assert_true($test_name, \sys_log_level_written(sys_log_levels::ERROR_ID));
        // the user of a warning is told that the admin has been informed
        $test_name = '... and a warning';
        $t->assert_true($test_name, \sys_log_level_written(sys_log_levels::WARNING_ID));
        // negative: an info would fill the system log with the normal steps of each request
        $test_name = 'an info is not written to the system log';
        $t->assert_false($test_name, \sys_log_level_written(sys_log_levels::INFO_ID));
        $test_name = '... unless it is forced';
        $t->assert_true($test_name, \sys_log_level_written(sys_log_levels::INFO_ID, true));
        // negative: a finding e.g. a slow page or a refused change is told to the user, but the admin cannot act on it
        $test_name = 'a finding is not written to the system log';
        $t->assert_false($test_name, \sys_log_level_written(sys_log_levels::FINDING_ID));

        $t->subheader($ts . 'expected warning of a test');

        // a negative test that provokes a warning on purpose leaves no open entry in the system log
        $test_name = 'the expected warning of a test is kept on its message';
        $msg->log_test_only = true;
        $log_lnk = \log_warning_on_msg(self::TV_LOG_TEXT, $msg);
        $msg->log_test_only = false;
        $t->assert($test_name, $msg->log_test_txt, self::TV_LOG_TEXT);
        // negative: a warning kept on the message has no entry in the system log to link to
        $test_name = '... without a link to the system log';
        $t->assert($test_name, $log_lnk, '');
        $msg->reset();

        $t->subheader($ts . 'data finding');

        // a finding in the data e.g. the row limit of a list is shown to the user, who can fix it
        $test_name = 'a data finding is shown to the user';
        $fnd_vars = [msg_id::VAR_CLASS_NAME => self::TV_LOG_TEXT, msg_id::VAR_COUNTER => 1];
        $msg->log_test_only = true;
        $msg->log_test_txt = '';
        $msg->add_finding_with_vars(msg_id::LIST_ROW_LIMIT_REACHED, $fnd_vars);
        $msg->log_test_only = false;
        $t->assert_text_contains($test_name, $msg->all_message_text(), self::TV_LOG_TEXT);
        // negative: the admin cannot act on the data of a user, so the finding is not written to the system log
        $test_name = '... but not written to the system log';
        $t->assert($test_name, $msg->log_test_txt, '');
        // the refusal of a user change e.g. a denied protection change is told to the user like a data finding
        $test_name = '... nor is the refusal of a user change';
        $msg->reset();
        $msg->log_test_only = true;
        $msg->add_finding_with_vars(msg_id::PROTECTION_RAISE_DENIED, [msg_id::VAR_NAME => self::TV_LOG_TEXT]);
        $msg->log_test_only = false;
        $t->assert($test_name, $msg->log_test_txt, '');
        $test_name = '... unlike a warning for the admin';
        $msg->reset();
        $msg->log_test_only = true;
        $msg->add_warning_with_vars(msg_id::LIST_ROW_LIMIT_REACHED, $fnd_vars);
        $msg->log_test_only = false;
        $t->assert_text_contains($test_name, $msg->log_test_txt, self::TV_LOG_TEXT);
        $msg->log_test_txt = '';
        $msg->reset();

        $t->subheader($ts . 'repeated message');

        // log_msg tries to write a message of a user once per request, which it checks before the database and the trace
        $lst_before = $sys->log_msg_lst;
        $test_name = 'a new message is not repeated';
        $t->assert_false($test_name, \log_msg_repeated(self::TV_LOG_TEXT, $t->usr1->id()));
        $test_name = '... but the same message of the same user is';
        $t->assert_true($test_name, \log_msg_repeated(self::TV_LOG_TEXT, $t->usr1->id()));
        // negative: the same text of another user is written also for this user
        $test_name = '... but not the same text of another user';
        $t->assert_false($test_name, \log_msg_repeated(self::TV_LOG_TEXT, $t->usr2->id()));
        // the complete text is compared, because two texts with a long same start can name two problems
        $test_name = '... and not a text that differs only at its end';
        $long_start = str_repeat(self::TV_LOG_TEXT, self::LONG_TEXT_REPEAT);
        \log_msg_repeated($long_start . self::TV_LOG_TEXT, $t->usr1->id());
        $repeated = \log_msg_repeated($long_start . self::T2_LOG_TEXT, $t->usr1->id());
        $sys->log_msg_lst = $lst_before;
        $t->assert_false($test_name, $repeated);

        $t->subheader($ts . 'caller of the log functions');

        // a warning without function name is named after the first frame of its trace, which must be its caller
        $test_name = 'the calls within the log functions are removed from the trace';
        $t->assert($test_name, \log_caller_trace(self::TV_TRACE, self::TV_TRACE_LOG_FILE), self::TV_TRACE_CALLER);
        // negative: a trace of the caller only stays complete
        $test_name = '... but a trace without them stays complete';
        $t->assert($test_name, \log_caller_trace(self::TV_TRACE_CALLER, self::TV_TRACE_LOG_FILE), self::TV_TRACE_CALLER);

        $t->subheader($ts . 'sys_log insert throttle');

        // the cross-request throttle caps the sys_log inserts per time window so that a flood of
        // requests each logging a distinct error cannot grow the sys_log table unbounded (dos);
        // see text_log_functions.php::sys_log_insert_allowed
        $state_file = tempnam(sys_get_temp_dir(), self::THROTTLE_FILE_PREFIX);
        $note_file = tempnam(sys_get_temp_dir(), self::THROTTLE_FILE_PREFIX);
        $now = strtotime(self::TV_TIME);
        $allowed = true;
        for ($i = 0; $i < text_log::INSERT_LIMIT; $i++) {
            $allowed = $allowed && \sys_log_insert_allowed($now, $state_file, $note_file);
        }
        $test_name = 'all inserts up to the limit are allowed';
        $t->assert_true($test_name, $allowed);
        $test_name = 'the insert above the limit is rejected';
        $t->assert_false($test_name, \sys_log_insert_allowed($now, $state_file, $note_file));
        $test_name = 'the start of the suppression is noted in the text error log';
        $t->assert_text_contains($test_name, file_get_contents($note_file), 'suppressed');
        $test_name = 'a new time window allows inserts again';
        $t->assert_true($test_name,
            \sys_log_insert_allowed($now + text_log::INSERT_WINDOW_SEC, $state_file, $note_file));
        $test_name = 'a broken state file allows the insert to not lose a log entry';
        file_put_contents($state_file, 'not a json');
        $t->assert_true($test_name, \sys_log_insert_allowed($now, $state_file, $note_file));
        // the db setup resets the throttle, because the new sys_log table holds no entry
        $test_name = 'without a reset the insert above the limit stays rejected';
        for ($i = 0; $i < text_log::INSERT_LIMIT; $i++) {
            \sys_log_insert_allowed($now, $state_file, $note_file);
        }
        $t->assert_false($test_name, \sys_log_insert_allowed($now, $state_file, $note_file));
        $test_name = 'the reset of the throttle starts a new time window';
        $t->assert_true($test_name, \sys_log_throttle_reset($state_file));
        $test_name = '... but keeps the file, so that it stays writable for the web user after a reset by root';
        $t->assert_file_exists($test_name, $state_file);
        $test_name = '... so the insert above the limit is allowed again';
        $t->assert_true($test_name, \sys_log_insert_allowed($now, $state_file, $note_file));
        // a path below a file can never be written, also not by root, because the file is no directory
        $blocked_file = $note_file . DIRECTORY_SEPARATOR . self::THROTTLE_FILE_PREFIX;
        // the php warnings of the failed writes are expected, so only the notes of the program are shown
        $level = error_reporting(E_ALL & ~E_WARNING);
        $test_name = 'a state file that cannot be written allows the insert to not lose a log entry';
        $allowed = \sys_log_insert_allowed($now, $blocked_file, $note_file);
        $t->assert_true($test_name, $allowed);
        $test_name = '... and is noted in the text error log, because the throttle cannot count';
        $t->assert_text_contains($test_name, file_get_contents($note_file), $blocked_file);
        // else each sys_log insert adds the note again and the text error log grows without limit
        $test_name = '... but only once within the time window';
        \sys_log_insert_allowed($now, $blocked_file, $note_file);
        $notes = substr_count(file_get_contents($note_file), $blocked_file);
        $t->assert($test_name, $notes, 1);
        $test_name = '... and again in the next time window';
        \sys_log_insert_allowed($now + text_log::INSERT_WINDOW_SEC, $blocked_file, $note_file);
        $notes = substr_count(file_get_contents($note_file), $blocked_file);
        $t->assert($test_name, $notes, 2);
        $test_name = '... and again after another line in the text error log';
        \log_text_note(self::TV_LOG_TEXT, $now, $note_file);
        \sys_log_insert_allowed($now + text_log::INSERT_WINDOW_SEC, $blocked_file, $note_file);
        $notes = substr_count(file_get_contents($note_file), $blocked_file);
        $t->assert($test_name, $notes, 3);
        // root runs e.g. the php scripts of the install, so a link of the web user in the cache must not lead root to
        // write another file e.g. of /etc
        $link_target = tempnam(sys_get_temp_dir(), self::THROTTLE_FILE_PREFIX);
        $link_file = $link_target . self::THROTTLE_LINK_SUFFIX;
        symlink($link_target, $link_file);
        $test_name = 'a regular state file is safe to write';
        $t->assert_true($test_name, \is_safe_cache_file($state_file));
        $test_name = '... but a link is not';
        $t->assert_false($test_name, \is_safe_cache_file($link_file));
        $test_name = 'a state file that is a link allows the insert to not lose a log entry';
        $t->assert_true($test_name, \sys_log_insert_allowed($now, $link_file, $note_file));
        $test_name = '... but leaves the file of the link unchanged';
        $t->assert($test_name, file_get_contents($link_target), '');
        $test_name = '... and is noted in the text error log';
        $t->assert_text_contains($test_name, file_get_contents($note_file), $link_file . ' is no regular file');
        $test_name = 'the reset of the throttle refuses a link';
        $t->assert_false($test_name, \sys_log_throttle_reset($link_file));
        unlink($link_file);
        unlink($link_target);

        $t->subheader($ts . 'note in the text error log');

        // for a problem that cannot go to the sys_log e.g. of its throttle
        $test_name = 'a note for the admin is added to the text error log';
        $t->assert_true($test_name, \log_text_note(self::TV_LOG_TEXT, $now, $note_file));
        $test_name = '... with its text';
        $t->assert_text_contains($test_name, file_get_contents($note_file), self::TV_LOG_TEXT);
        // during the database setup the sys_log has e.g. no levels yet, so log_msg keeps the entries there
        $test_name = 'a log entry of the database setup is added to the text error log';
        $is_noted = \log_setup_note(self::T2_LOG_TEXT, self::T2_FUNC_NAME, sys_log_levels::WARNING_ID, $now, $note_file);
        $t->assert_true($test_name, $is_noted);
        $test_name = '... with the function that has written it';
        $t->assert_text_contains($test_name, file_get_contents($note_file), self::T2_FUNC_NAME);
        // negative: outside of the database setup the entries go to the sys_log
        $test_name = 'a log entry outside of the database setup is written to the sys_log';
        $t->assert_true($test_name, $sys->sys_log_ready);
        // negative: a text error log that cannot be written gets no note, which the caller is told
        $php_log = tempnam(sys_get_temp_dir(), self::THROTTLE_FILE_PREFIX);
        $php_log_before = ini_set('error_log', $php_log);
        $test_name = 'a note to a text error log that cannot be written is reported as not written';
        $t->assert_false($test_name, \log_text_note(self::TV_LOG_TEXT, $now, $blocked_file));
        $test_name = '... but goes to the log of php instead, so that the admin still gets it';
        $t->assert_text_contains($test_name, file_get_contents($php_log), self::TV_LOG_TEXT);
        ini_set('error_log', $php_log_before);
        error_reporting($level);
        unlink($php_log);
        unlink($state_file);
        unlink($note_file);

        $t->subheader($ts . 'system sql setup');
        $log = new sys_log();
        $t->assert_sql_table_create($log);
        $t->assert_sql_index_create($log);
        $t->assert_sql_foreign_key_create($log);

        // sql to load one error by id
        $err = new sys_log();
        $t->assert_sql_by_id($sc, $err);

        // sql to find a function that another request has added
        $t->assert_sql_by_name($sc, new sys_log_function());

        $t->subheader($ts . 'system log SQL write');
        $log = $t_sys->sys_log();
        $t->assert_sql_insert($sc, $log);
        $log_db = $t_sys->sys_log_two();
        $log = $t_sys->sys_log_filled();
        $t->assert_sql_update($sc, $log, $log_db, [sql_type::LOG]);
        $log_db = $t_sys->sys_log_filled();
        $log = $t_sys->sys_log_closed();
        $t->assert_sql_update($sc, $log, $log_db, [sql_type::LOG]);

        // the test cleanup removes the failed logins of a test user by the typed name (see test_base::cleanup_login_fail_log)
        $sc->reset(sql_db::POSTGRES);
        $qp = $t->login_fail_log_del_qp($sc, users::SYSTEM_TEST_NAME);
        $test_name = 'delete the failed logins of a typed name (postgres)';
        $t->assert_sql($test_name, $qp->sql,
            'PREPARE sys_log_del_login_fails (text, text) AS DELETE FROM sys_log WHERE sys_log_text = $1 AND sys_log_description = $2;');
        $test_name = '... only of the failed logins and only of the typed name';
        $t->assert($test_name, implode(',', $qp->par), sys_log_functions::LOGIN_FAILED_TEXT . ',' . users::SYSTEM_TEST_NAME);
        $sc->reset(sql_db::MYSQL);
        $qp = $t->login_fail_log_del_qp($sc, users::SYSTEM_TEST_NAME);
        $test_name = 'delete the failed logins of a typed name (mysql)';
        $t->assert_sql($test_name, $qp->sql,
            "PREPARE sys_log_del_login_fails FROM 'DELETE FROM sys_log WHERE sys_log_text = ? AND sys_log_description = ?';");

        // e.g. zukunft.com, which has no loaded system users, lost an error instead of logging it
        $t->subheader($ts . 'the function of a log entry');
        $t_usr = new test_users($t);
        $fnc_new = new sys_log_function(sys_log_functions::TEST_NAME, sys_log_functions::TEST_NAME);
        $test_name = 'a new log function can be added by the virtual system user, which needs no loaded system users';
        $t->assert_true($test_name, $fnc_new->can_be_added_by(new user_message(user::system())));
        // negative: e.g. a user without login, whom the pod does not permit a change
        $test_name = '... but not by an ip user';
        $t->assert_false($test_name, $fnc_new->can_be_added_by(new user_message($t_usr->user_ip_loaded())));
        // by its code id, so that a failure lists the preloaded functions instead of only the id -1 of a missing one
        $test_name = 'a log entry whose function cannot be added gets the fallback function, which is preloaded';
        $fnc_by_code_id = array_flip($sys->typ_lst->sys_log_fnc->code_ids());
        $t->assert_key_exists($test_name, sys_log_function::UNDEFINED, $fnc_by_code_id);
        // negative: e.g. the function of the import of the system configuration
        $test_name = '... but a log entry of a preloaded function keeps it';
        $slg = new sys_log();
        $is_fnc_ok = $slg->set_function_by_name(sys_log_functions::IMPORT_BASE_CONFIG_NAME, $msg);
        $fnc_id = $sys->typ_lst->sys_log_fnc->id(sys_log_functions::IMPORT_BASE_CONFIG);
        $t->assert($test_name, $slg->function_id, $fnc_id);
        // negative: only the failed save of a new function is reported, which needs a database (pending_prio_2.md)
        $test_name = '... and reports no problem';
        $t->assert_true($test_name, $is_fnc_ok);


        $t->subheader($ts . 'api');

        $t_sys = new test_sys_log($t);
        $log_lst = $t_sys->sys_log_list();
        $t->assert_api($log_lst, '', [api_types::HEADER, api_types::INCL_COMPONENTS]);

        $t->subheader($ts . 'api json array');

        // the description of a log entry is sent if it is set
        $test_name = 'description of a filled entry';
        $log = $t_sys->sys_log_filled();
        $vars = $log->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::DESCRIPTION] ?? '', self::TV_DESCRIPTION);
        $msg->reset();

        // negative: an empty description is filtered out
        $test_name = 'no description of an open entry';
        $log = $t_sys->sys_log();
        $vars = $log->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::DESCRIPTION, $vars);
        $msg->reset();

        // the solver of an assigned log entry
        $test_name = 'solver of an assigned entry';
        $log = $t_sys->sys_log_two();
        $vars = $log->api_json_array([], $msg);
        $solver_id = $t->usr_admin->id();
        $t->assert($test_name, $vars[json_fields::SOLVER], $solver_id);
        $msg->reset();

        // negative: an open log entry without solver sends no solver
        $test_name = 'no solver of an open entry';
        $log = $t_sys->sys_log();
        $vars = $log->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::SOLVER, $vars);
        $msg->reset();


        $t->subheader($ts . 'list add');

        // a log entry is added to the list
        $test_name = 'add a log entry';
        $log_lst = new sys_log_list();
        $log_lst->add($t_sys->sys_log());
        $cnt = $log_lst->count();
        $t->assert($test_name, $cnt, 1);

        // negative: the same log entry again is not added a second time
        $test_name = 'add a log entry twice';
        $log_lst = new sys_log_list();
        $log_lst->add($t_sys->sys_log());
        $log_lst->add($t_sys->sys_log());
        $cnt = $log_lst->count();
        $t->assert($test_name, $cnt, 1);


        $t->subheader($ts . 'system time add');

        // a new step is added with its time
        $test_name = 'add a step';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add(self::TV_STEP_DB_READ_SEC, system_time_type::DB_READ);
        $report = $sys_tim_lst->report();
        $t->assert_text_contains($test_name, $report,
            system_time_type::DB_READ . ': ' . round(self::TV_STEP_DB_READ_SEC, 4) . ' sec');

        // negative: a step that is already in the list is not added again, but its time is summed
        $test_name = 'add a known step';
        $sys_tim_lst = $t_sys->system_time_steps();
        $sys_tim_lst->add(self::TV_STEP_DB_READ_SEC, system_time_type::DB_READ);
        $report = $sys_tim_lst->report();
        $t->assert_text_contains($test_name, $report,
            system_time_type::DB_READ . ': ' . round(2 * self::TV_STEP_DB_READ_SEC, 4) . ' sec');


        $t->subheader($ts . 'slowest sql');
        $test_name = 'the statement with the longest sum is named first';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add_sql('word_by_id', 1.0);
        $sys_tim_lst->add_sql('result_by_grp', 0.7);
        $sys_tim_lst->add_sql('result_by_grp', 0.8);
        $t->assert($test_name, $sys_tim_lst->sql_report(),
            'sql 2.5 sec in 3 calls, slowest: result_by_grp 1.5 sec in 2 calls, word_by_id 1 sec in 1 calls');
        // negative: the statements before the job are not counted
        $test_name = '... but no statement after a reset';
        $sys_tim_lst->reset_sql();
        $t->assert($test_name, $sys_tim_lst->sql_report(), 'sql 0 sec in 0 calls');


        $t->subheader($ts . 'system time type sql setup');
        $sys_exe_typ = new system_time_type('');
        $t->assert_sql_table_create($sys_exe_typ);
        $t->assert_sql_index_create($sys_exe_typ);

        $t->subheader($ts . 'system time sql setup');
        $sys_exe = new system_time();
        $t->assert_sql_table_create($sys_exe);
        $t->assert_sql_index_create($sys_exe);
        $t->assert_sql_foreign_key_create($sys_exe);

        $t->subheader($ts . 'system time sections');
        // a section within a section within a section e.g. a db read of a related load of the api json
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->switch(system_time_type::MAP_JSON);
        $sys_tim_lst->switch(system_time_type::LOAD_RELATED);
        $sys_tim_lst->switch(system_time_type::DB_READ);
        $test_name = 'the innermost section is counted';
        $t->assert($test_name, $sys_tim_lst->current(), system_time_type::DB_READ);
        $sys_tim_lst->switch();
        $test_name = '... and the end of it returns to the section around it';
        $t->assert($test_name, $sys_tim_lst->current(), system_time_type::LOAD_RELATED);
        $sys_tim_lst->switch();
        $test_name = '... and the end of that to the outermost section';
        $t->assert($test_name, $sys_tim_lst->current(), system_time_type::MAP_JSON);
        // a section that starts the section that is already counted e.g. a db read within a db read
        $sys_tim_lst->switch(system_time_type::MAP_JSON);
        $sys_tim_lst->switch();
        $test_name = 'the end of a repeated section returns to the same section';
        $t->assert($test_name, $sys_tim_lst->current(), system_time_type::MAP_JSON);
        $sys_tim_lst->switch();
        $test_name = '... and the end of the outermost section stops the counting';
        $t->assert($test_name, $sys_tim_lst->current(), '');

        // each test header checks that the tests before have ended their sections, because a
        // section left open counts the time of all following tests e.g. as map_json
        $t->subheader($ts . 'open time section');
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->switch(system_time_type::DEFAULT);
        $test_name = 'the base section of the test run is no problem';
        $t->assert($test_name, test_base::time_section_problem($sys_tim_lst), '');
        $sys_tim_lst->switch(system_time_type::MAP_JSON);
        $test_name = 'a section left open is reported with its name';
        $t->assert_text_contains($test_name, test_base::time_section_problem($sys_tim_lst), system_time_type::MAP_JSON);
        $sys_tim_lst->switch();
        $sys_tim_lst->switch();
        $test_name = '... and also a section ended once too often';
        $t->assert_true($test_name, test_base::time_section_problem($sys_tim_lst) != '');
        // the api wait that the frontend has measured is moved out of the url to html time
        $sys_tim_lst = $t_sys->system_time_steps();
        $sys_tim_lst->move(self::TV_STEP_LOAD_TYPES_SEC, system_time_type::DB_READ, system_time_type::API_WAIT);
        $test_name = 'a moved time is shown in the new category';
        $t->assert_text_contains($test_name, $sys_tim_lst->report(),
            system_time_type::API_WAIT . ': ' . round(self::TV_STEP_LOAD_TYPES_SEC, 4) . ' sec');
        $test_name = '... and no longer in the category that has counted it';
        $t->assert_text_contains($test_name, $sys_tim_lst->report(),
            system_time_type::DB_READ . ': ' . round(self::TV_STEP_DB_READ_SEC - self::TV_STEP_LOAD_TYPES_SEC, 4) . ' sec');
        // negative: a time of zero is not moved, so the new category is not created
        $test_name = 'a time of zero is not moved';
        $sys_tim_lst = $t_sys->system_time_steps();
        $sys_tim_lst->move(0.0, system_time_type::DB_READ, system_time_type::API_WAIT);
        $t->assert_text_not_contains($test_name, $sys_tim_lst->report(), system_time_type::API_WAIT . ': ');
        // the steps that the backend has named in the json of its answer split the api wait
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add(self::TV_SLOW_SEC, system_time_type::API_WAIT);
        $sys_tim_lst->split(system_time_type::API_WAIT, [system_time_type::DB_READ => self::TV_STEP_DB_READ_SEC]);
        $test_name = 'the api wait of the report keeps the time of its backend steps';
        $t->assert_text_contains($test_name, $sys_tim_lst->report(),
            system_time_type::API_WAIT . ': ' . round(self::TV_SLOW_SEC, 4) . ' sec' . system_time_list::REPORT_LINE);
        $test_name = '... and shows the backend steps indented below it with the longest first';
        $t->assert_text_contains($test_name, $sys_tim_lst->report(),
            system_time_type::API_WAIT . ': ' . round(self::TV_SLOW_SEC, 4) . ' sec'
            . system_time_list::REPORT_LINE . system_time_list::REPORT_INDENT
            . system_time_type::DB_READ . ': ' . round(self::TV_STEP_DB_READ_SEC, 4) . ' sec');
        // the rest of 0.1 sec is below the limit, so it is only part of the sum of the small steps
        $test_name = '... and the steps below the limit summed in one line';
        $t->assert_text_contains($test_name, $sys_tim_lst->report(),
            system_time_list::REPORT_INDENT . system_time_list::small_steps_name() . ': '
            . round(self::TV_SLOW_SEC - self::TV_STEP_DB_READ_SEC, 4) . ' sec');
        // negative: a step below the limit is not shown on its own
        $test_name = '... but not on their own';
        $t->assert_text_not_contains($test_name, $sys_tim_lst->report(),
            system_time_list::REPORT_INDENT . system_time_list::GROUP_REST . ': ');
        $test_name = '... but in the report of the section, which shows every step with the longest first';
        $t->assert_text_contains($test_name, $sys_tim_lst->section_report(),
            system_time_type::API_WAIT . ': ' . round(self::TV_SLOW_SEC, 4) . ' sec ['
            . system_time_type::DB_READ . ': ' . round(self::TV_STEP_DB_READ_SEC, 4) . ' sec, '
            . system_time_list::GROUP_REST . ': ' . round(self::TV_SLOW_SEC - self::TV_STEP_DB_READ_SEC, 4) . ' sec]');
        // a timeout line starts with the part that has taken the most time, also if it has been booked last
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add(self::TV_STEP_LOAD_TYPES_SEC, system_time_type::URL_TO_HTML);
        $sys_tim_lst->add(self::TV_SLOW_SEC, system_time_type::API_WAIT);
        $test_name = 'the report of the section starts with the longest category';
        $t->assert_text_contains($test_name, $sys_tim_lst->section_report(),
            'section ' . system_time_type::API_WAIT . ': ');
        // negative: a shorter category follows the longest one
        $test_name = '... and not with a shorter one';
        $t->assert_text_not_contains($test_name, $sys_tim_lst->section_report(),
            'section ' . system_time_type::URL_TO_HTML . ': ');
        // negative: an answer without backend steps leaves the api wait as it is
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add(self::TV_SLOW_SEC, system_time_type::API_WAIT);
        $sys_tim_lst->split(system_time_type::API_WAIT, []);
        $test_name = 'without backend steps the api wait is not split';
        $t->assert_text_not_contains($test_name, $sys_tim_lst->report(), system_time_list::GROUP_REST);
        $test_name = '... also not in the report of the section';
        $t->assert_text_not_contains($test_name, $sys_tim_lst->section_report(), system_time_list::GROUP_REST);
        $test_name = '... and has no line of small steps';
        $small_name = system_time_list::small_steps_name();
        $t->assert_text_not_contains($test_name, $sys_tim_lst->report(), $small_name);
        // the render time of each component type splits the url to html time in the same way
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add(self::TV_SLOW_SEC, system_time_type::URL_TO_HTML);
        $sys_tim_lst->split(system_time_type::URL_TO_HTML, [component_types::TEXT => self::TV_STEP_DB_READ_SEC]);
        $test_name = 'the url to html time of the report shows the components behind it';
        $t->assert_text_contains($test_name, $sys_tim_lst->report(),
            system_time_type::URL_TO_HTML . ': ' . round(self::TV_SLOW_SEC, 4) . ' sec'
            . system_time_list::REPORT_LINE . system_time_list::REPORT_INDENT
            . component_types::TEXT . ': ' . round(self::TV_STEP_DB_READ_SEC, 4) . ' sec');
        // negative: a page without timed components leaves the url to html time as it is
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add(self::TV_SLOW_SEC, system_time_type::URL_TO_HTML);
        $sys_tim_lst->split(system_time_type::URL_TO_HTML, []);
        $test_name = 'without timed components the url to html time is not split';
        $t->assert_text_not_contains($test_name, $sys_tim_lst->report(), system_time_list::GROUP_REST);
        // the times of the frontend are booked out of the category counted when they have been measured
        // e.g. a test that renders without url to html
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->switch(system_time_type::DEFAULT);
        // the test takes longer than its api wait and html creation together, so that a rest remains
        $sys_tim_lst->add(self::TV_VERY_SLOW_SEC, system_time_type::DEFAULT);
        $sys_tim_lst->book_frontend(self::TV_STEP_DB_READ_SEC, [system_time_type::DB_READ => self::TV_STEP_LOAD_TYPES_SEC],
            [component_types::TEXT => self::TV_STEP_LOAD_TYPES_SEC]);
        $test_name = 'the frontend wait is booked as api wait with its backend steps';
        $t->assert_text_contains($test_name, $sys_tim_lst->section_report(),
            system_time_type::API_WAIT . ': ' . round(self::TV_STEP_DB_READ_SEC, 4) . ' sec ['
            . system_time_list::GROUP_REST . ': ' . round(self::TV_STEP_DB_READ_SEC - self::TV_STEP_LOAD_TYPES_SEC, 4) . ' sec, '
            . system_time_type::DB_READ . ': ' . round(self::TV_STEP_LOAD_TYPES_SEC, 4) . ' sec]');
        $test_name = '... and the html creation as a step of the category of the test';
        $t->assert_text_contains($test_name, $sys_tim_lst->section_report(),
            system_time_type::DEFAULT . ': ' . round(self::TV_VERY_SLOW_SEC - self::TV_STEP_DB_READ_SEC, 4) . ' sec ['
            . system_time_list::GROUP_REST . ': '
            . round(self::TV_VERY_SLOW_SEC - self::TV_STEP_DB_READ_SEC - self::TV_STEP_LOAD_TYPES_SEC, 4) . ' sec, '
            . component_types::TEXT . ': ' . round(self::TV_STEP_LOAD_TYPES_SEC, 4) . ' sec]');
        // negative: without a counted category the times have not been counted, so nothing is booked
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->book_frontend(self::TV_STEP_DB_READ_SEC, [], []);
        $test_name = 'without a counted category no frontend time is booked';
        $t->assert_text_not_contains($test_name, $sys_tim_lst->report(), system_time_type::API_WAIT);
        // the test log shows the category that a long test counts at the moment
        $sys_tim_lst = new system_time_list();
        $switched = [];
        $sys_tim_lst->on_switch = function (string $cat) use (&$switched): void {
            $switched[] = $cat;
        };
        $sys_tim_lst->switch(system_time_type::DB_READ);
        $sys_tim_lst->switch();
        $test_name = 'each switch names the category counted then to the listener of the test log';
        $t->assert($test_name, $switched, [system_time_type::DB_READ, '']);
        // negative: a time list without a listener e.g. of an api request counts as before
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->switch(system_time_type::DB_READ);
        $test_name = '... but without a listener it only counts';
        $t->assert($test_name, $sys_tim_lst->current(), system_time_type::DB_READ);
        $test_name = 'a sql creation names no step, but the read after it';
        $sys_tim_lst = new system_time_list();
        $switched = [];
        $sys_tim_lst->on_switch = function (string $cat) use (&$switched): void {
            $switched[] = $cat;
        };
        $sys_tim_lst->switch(system_time_type::SQL_CREATE);
        $sys_tim_lst->switch();
        $sys_tim_lst->switch(system_time_type::DB_READ);
        $t->assert($test_name, $switched, [system_time_type::DB_READ]);
        // a read of seconds has no switch, so the wait for its rows names the step again (sql_db::pg_wait_with_status)
        $test_name = 'a step that runs names itself again to the listener without a switch';
        $sys_tim_lst = new system_time_list();
        $switched = [];
        $sys_tim_lst->on_switch = function (string $cat) use (&$switched): void {
            $switched[] = $cat;
        };
        $sys_tim_lst->switch(system_time_type::DB_READ);
        $sys_tim_lst->progress();
        $t->assert($test_name, $switched, [system_time_type::DB_READ, system_time_type::DB_READ]);
        $test_name = '... which the read asks for only if a listener is set';
        $t->assert_true($test_name, $sys_tim_lst->has_listener());
        // negative: a read of a call without status lines e.g. of a test waits blocking as before
        $test_name = '... but not without a listener';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->switch(system_time_type::DB_READ);
        $sys_tim_lst->progress();
        $t->assert_false($test_name, $sys_tim_lst->has_listener());
        $test_name = 'the status line names the phrase and the last data step and in brackets the step with the sql';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->data_step = self::TV_DATA_STEP;
        $sys_tim_lst->phrase_name = self::TV_PHRASE_NAME;
        $sys_tim_lst->sql_name = self::TV_SQL_NAME;
        $status = $sys_tim_lst->status_step(system_time_type::DB_READ);
        $expected = self::TV_PHRASE_NAME . ', ' . self::TV_DATA_STEP
            . ' (' . system_time_type::DB_READ . ' of sql ' . self::TV_SQL_NAME . ')';
        $t->assert($test_name, $status, $expected);
        // negative: without a data step, phrase and sql the status line names only the step
        $test_name = '... but without them only the step';
        $sys_tim_lst = new system_time_list();
        $status = $sys_tim_lst->status_step(system_time_type::DB_READ);
        $t->assert($test_name, $status, system_time_type::DB_READ);
        // the user sees which data a slow read loads e.g. the values of the phrases of a page
        $test_name = 'the status line of a read names the first names of its data instead of the data step';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->data_step = self::TV_DATA_STEP;
        $sys_tim_lst->sql_name = self::TV_SQL_NAME;
        $sys_tim_lst->start_read(self::TV_READ_NAMES);
        $status = $sys_tim_lst->status_step(system_time_type::DB_READ);
        $expected = self::TV_READ_TEXT . ' (' . system_time_type::DB_READ . ' of sql ' . self::TV_SQL_NAME . ')';
        $t->assert($test_name, $status, $expected);
        $test_name = '... and of a short list all names';
        $sys_tim_lst->start_read([self::TV_PHRASE_NAME]);
        $status = $sys_tim_lst->status_step(system_time_type::DB_READ);
        $expected = '"' . self::TV_PHRASE_NAME . '" (' . system_time_type::DB_READ . ' of sql ' . self::TV_SQL_NAME . ')';
        $t->assert($test_name, $status, $expected);
        // negative: the data of a read that has ended is not named by the next step, which names the data step again
        $test_name = '... but not after the read';
        $sys_tim_lst->end_read();
        $status = $sys_tim_lst->status_step(system_time_type::DB_MAP);
        $expected = self::TV_DATA_STEP . ' (' . system_time_type::DB_MAP . ' of sql ' . self::TV_SQL_NAME . ')';
        $t->assert($test_name, $status, $expected);
        // negative: e.g. the export of a value whose phrases are not in the phrase data names no empty quotes
        $test_name = '... and a read without names names no data';
        $sys_tim_lst->start_read([]);
        $status = $sys_tim_lst->status_step(system_time_type::DB_MAP);
        $t->assert($test_name, $status, $expected);
        // a long php loop has no switch, so it names its position and the step again (e.g. sandbox_list::rows_mapper_obj)
        $test_name = 'a long loop names its position after the data of the read';
        $sys_tim_lst = new system_time_list();
        $switched = [];
        $sys_tim_lst->on_switch = function (string $cat) use (&$switched): void {
            $switched[] = $cat;
        };
        $sys_tim_lst->sql_name = self::TV_SQL_NAME;
        $sys_tim_lst->switch(system_time_type::DB_MAP);
        $sys_tim_lst->start_read(self::TV_READ_NAMES);
        $sys_tim_lst->progress_rows(self::TV_ROW_POS, self::TV_ROW_TOTAL);
        $status = $sys_tim_lst->status_step(system_time_type::DB_MAP);
        $expected = self::TV_READ_TEXT . ', ' . self::TV_ROW_TEXT . ' (' . system_time_type::DB_MAP . ' of sql ' . self::TV_SQL_NAME . ')';
        $t->assert($test_name, $status, $expected);
        $test_name = '... and names its step again to the listener';
        $t->assert($test_name, $switched, [system_time_type::DB_MAP, system_time_type::DB_MAP]);
        // negative: the step after the loop is not at the last position of the loop
        $test_name = '... but not after the loop';
        $sys_tim_lst->end_rows();
        $status = $sys_tim_lst->status_step(system_time_type::DB_MAP);
        $expected = self::TV_READ_TEXT . ' (' . system_time_type::DB_MAP . ' of sql ' . self::TV_SQL_NAME . ')';
        $t->assert($test_name, $status, $expected);
        // negative: e.g. a triple of the walk of the phrase data loads its item phrase, whose rows are not the triples
        $test_name = '... and not for a read within the loop';
        $sys_tim_lst->progress_rows(self::TV_ROW_POS, self::TV_ROW_TOTAL);
        $sys_tim_lst->start_read(self::TV_READ_NAMES);
        $status = $sys_tim_lst->status_step(system_time_type::DB_MAP);
        $t->assert($test_name, $status, $expected);
        // only the creation of a select names its sql (sql_creator::sql), so a write names its own
        $test_name = 'the status line of a write names the sql of the write and not of the last select';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->sql_name = self::TV_SQL_NAME;
        $sys_tim_lst->switch_write(self::TV_SQL_WRITE);
        $status = $sys_tim_lst->status_step($sys_tim_lst->current());
        $t->assert($test_name, $status, system_time_type::DB_WRITE . ' of sql ' . self::TV_SQL_WRITE);
        $test_name = '... and what the write adds e.g. the warning of a log entry';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->switch_write(self::TV_SQL_WRITE, self::TV_LOG_TEXT);
        $status = $sys_tim_lst->status_step($sys_tim_lst->current());
        $t->assert($test_name, $status, system_time_type::DB_WRITE . ' of sql ' . self::TV_SQL_WRITE . ': ' . self::TV_LOG_TEXT);
        // a visitor of a slow page sees what its log entry adds: the text of a warning, which names a gap in the data
        $test_name = 'the status of a warning that is written names its text';
        $log = $t_sys->sys_log();
        $log->level_id = $sys->typ_lst->sys_log_lvl->id(sys_log_levels::WARNING);
        $t->assert($test_name, $log->status_text(), sys_log_levels::WARNING_NAME . ' "' . self::TV_LOG_TEXT . '"');
        // negative: the text of an error can contain its sql
        $test_name = '... but of an error only the level and the function';
        $log = $t_sys->sys_log_two();
        $fnc_name = $sys->typ_lst->sys_log_fnc->name($log->function_id);
        $t->assert($test_name, $log->status_text(), sys_log_levels::ERROR_NAME . ' of ' . $fnc_name);
        $test_name = '... and of an entry without level no text';
        $log = $t_sys->sys_log();
        $log->level_id = null;
        $t->assert_text_not_contains($test_name, $log->status_text(), self::TV_LOG_TEXT);
        // negative: a write without a name does not take the name of the last select
        $test_name = '... and of a write without a name no sql';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->sql_name = self::TV_SQL_NAME;
        $sys_tim_lst->switch_write('');
        $status = $sys_tim_lst->status_step($sys_tim_lst->current());
        $t->assert($test_name, $status, system_time_type::DB_WRITE);
        // the progress line of the test log names the sql that runs and its first parameters for the developer
        $test_name = 'the progress line of a read names its sql and its first parameters';
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->set_sql(self::TV_SQL_NAME, self::TV_SQL_PAR);
        $expected = system_time_type::DB_READ . system_time_list::STATUS_SQL . self::TV_SQL_NAME . self::TV_SQL_PAR_TEXT;
        $t->assert($test_name, $sys_tim_lst->sql_step(system_time_type::DB_READ), $expected);
        $test_name = '... but not the status line, which a visitor of the page sees';
        $t->assert_text_not_contains($test_name, $sys_tim_lst->status_step(system_time_type::DB_READ), self::TV_SQL_PAR_TEXT);
        // negative: a long parameter e.g. a hash is only named by its length, because the test log is pasted into files
        $test_name = '... and of a long parameter only its length';
        $sys_tim_lst->set_sql(self::TV_SQL_NAME, [self::TV_SQL_PAR_HASH]);
        $t->assert_text_not_contains($test_name, $sys_tim_lst->sql_step(system_time_type::DB_READ), self::TV_SQL_PAR_HASH);
        // negative: the sql that is created after the read has not the parameters of the read
        $test_name = '... and a created sql without the parameters of the read before';
        $sys_tim_lst->set_sql(self::TV_SQL_NAME, self::TV_SQL_PAR);
        $sys_tim_lst->set_sql(self::TV_SQL_WRITE);
        $expected = system_time_type::DB_READ . system_time_list::STATUS_SQL . self::TV_SQL_WRITE;
        $t->assert($test_name, $sys_tim_lst->sql_step(system_time_type::DB_READ), $expected);
        // the includes of an api script are done before the timing starts, so they are added afterwards
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add_script_loading(self::TV_FAST_SEC, self::TV_SLOW_SEC);
        $test_name = 'the time from the request until the start of the timing is the script loading';
        $t->assert_text_contains($test_name, $sys_tim_lst->report(),
            system_time_type::SCRIPT_LOADING . ': ' . round(self::TV_SLOW_SEC - self::TV_FAST_SEC, 4) . ' sec');
        // negative: without the request time e.g. in a script started from the command line nothing is added
        $sys_tim_lst = new system_time_list();
        $sys_tim_lst->add_script_loading(0, self::TV_SLOW_SEC);
        $test_name = '... but not without the time of the request';
        $t->assert_text_not_contains($test_name, $sys_tim_lst->report(), system_time_type::SCRIPT_LOADING);

        $t->subheader($ts . 'system time of a slow request');
        $sys_tim_typ_lst = $t_sys->system_time_types();
        $start = (float)strtotime(self::TV_TIME);
        $log_limit = def_shared::FALLBACK_RESPONSE_TIME_LOG;
        $detail_limit = def_shared::FALLBACK_RESPONSE_TIME_DETAIL;

        $test_name = 'a request faster than the log limit writes no system time';
        $end = $start + self::TV_FAST_SEC;
        $sys_tim_lst = $t_sys->system_time_steps();
        $rows = $sys_tim_lst->slow_request_rows($start, $end, self::TV_URL, $log_limit, $detail_limit, $sys_tim_typ_lst);
        $t->assert($test_name, count($rows), 0);

        $test_name = 'a slow request writes one row with the total time';
        $end = $start + self::TV_SLOW_SEC;
        $sys_tim_lst = $t_sys->system_time_steps();
        $rows = $sys_tim_lst->slow_request_rows($start, $end, self::TV_URL, $log_limit, $detail_limit, $sys_tim_typ_lst);
        $t->assert($test_name, count($rows), 1);
        $test_name = '... as api request';
        $t->assert($test_name, $rows[0]->type_id, $sys_tim_typ_lst->id(system_time_type::API_REQUEST));
        $test_name = '... with the url';
        $t->assert($test_name, $rows[0]->url, self::TV_URL);
        $test_name = '... and the milliseconds of the request';
        $t->assert($test_name, $rows[0]->milliseconds, self::TV_SLOW_MS);

        $test_name = 'a request slower than the detail limit writes also each step';
        $end = $start + self::TV_VERY_SLOW_SEC;
        $sys_tim_lst = $t_sys->system_time_steps();
        $rows = $sys_tim_lst->slow_request_rows($start, $end, self::TV_URL, $log_limit, $detail_limit, $sys_tim_typ_lst);
        $t->assert($test_name, count($rows), 3);
        $test_name = '... with the longest step first';
        $t->assert($test_name, $rows[1]->type_id, $sys_tim_typ_lst->id(system_time_type::DB_READ));
        $test_name = '... and the milliseconds of the step';
        $t->assert($test_name, $rows[1]->milliseconds, self::TV_STEP_DB_READ_MS);

        $test_name = 'a step without system time type is written as not specified';
        $end = $start + self::TV_VERY_SLOW_SEC;
        $sys_tim_lst = $t_sys->system_time_steps_unknown();
        $rows = $sys_tim_lst->slow_request_rows($start, $end, self::TV_URL, $log_limit, $detail_limit, $sys_tim_typ_lst);
        $t->assert($test_name, $rows[1]->type_id, $sys_tim_typ_lst->default_id());

        $t->subheader($ts . 'time of a slow answer');
        $answer_limit = def::FALLBACK_RESPONSE_TIME_API;
        $steps = [system_time_type::DB_READ => self::TV_STEP_DB_READ_SEC, system_time_type::LOAD_TYPES => self::TV_STEP_LOAD_TYPES_SEC];

        $test_name = 'a slow answer names the seconds of each step with the longest first';
        $end = $start + self::TV_SLOW_SEC;
        $sys_tim_lst = $t_sys->system_time_steps();
        $t->assert($test_name, $sys_tim_lst->answer_steps($start, $end, $answer_limit), $steps);
        // negative: a fast answer has nothing to split
        $test_name = '... but a fast answer names no step';
        $end = $start + $answer_limit / 2;
        $sys_tim_lst = $t_sys->system_time_steps();
        $t->assert($test_name, $sys_tim_lst->answer_steps($start, $end, $answer_limit), []);

        $t->subheader($ts . 'system time SQL write');
        $sys_tim = $t_sys->system_time();
        $t->assert_sql_insert($sc, $sys_tim);

        $t->subheader($ts . 'slow requests SQL read');
        // only the total time of a request of the last days that is still slower than the log limit
        $slw_lst = new system_time_slow_list();
        $type_id = $t_sys->system_time_types()->id(system_time_type::API_REQUEST);
        $since = new DateTime(self::TV_TIME);
        $sc->reset(sql_db::POSTGRES);
        $qp = $slw_lst->load_sql($sc, $type_id, $since, self::TV_SLOW_MS);
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $slw_lst->load_sql($sc, $type_id, $since, self::TV_SLOW_MS);
        $t->assert_qp($qp, $sc->db_type);

        $t->subheader($ts . 'slow requests period');
        // the config.yaml period is the same as the fallback
        $test_name = 'the period starts the configured days before now';
        $now = strtotime(self::TV_TIME);
        $since = system_time_slow_list::since($now);
        $days_sec = def::FALLBACK_SLOW_REQUEST_DAYS * system_time_slow_list::SECONDS_PER_DAY;
        $t->assert($test_name, $since->getTimestamp(), $now - $days_sec);
        // a path that is not in config.yaml would always use the fallback
        $test_name = 'the path of the period is in config.yaml';
        $period = $this->config_yaml_node(system_time_slow_list::PERIOD_PATH);
        $t->assert($test_name, $period[words::DAYS] ?? null, def::FALLBACK_SLOW_REQUEST_DAYS);
        $test_name = '... and the path of the milliseconds of a critical request';
        $warning = $this->config_yaml_node(system_time_list_ui::WARNING_PATH);
        $t->assert($test_name, $warning, def_shared::FALLBACK_RESPONSE_TIME_WARNING);
        $test_name = '... but not a path with a wrong parent';
        $wrong = $this->config_yaml_node([words::USAGE, words::LIMITS, words::POD]);
        $t->assert_null($test_name, $wrong);

        $t->subheader($ts . 'slow request api');
        $test_name = 'a slow request is sent with its milliseconds';
        $sys_tim = new system_time();
        $sys_tim->row_mapper($t_sys->system_time_row(), $msg);
        $json = $sys_tim->api_json_array([], $msg);
        $t->assert($test_name, $json[json_fields::MILLISECONDS], self::TV_SLOW_MS);
        $test_name = '... its url';
        $t->assert($test_name, $json[json_fields::URL], self::TV_URL);
        $test_name = '... and its start time';
        $start = new DateTime(self::TV_TIME_DB)->format(DateTimeInterface::ATOM);
        $t->assert($test_name, $json[json_fields::TIME_START], $start);
        $test_name = 'a request without end time has no end time instead of now';
        $t->assert_null($test_name, $sys_tim->end_time);
        $test_name = 'a missing row maps no url';
        $sys_tim = new system_time();
        $sys_tim->row_mapper(null, $msg);
        $t->assert_null($test_name, $sys_tim->url);
        // the caller maps only a found row, so a missing row is a problem of the program
        $test_name = '... and is reported';
        $t->assert_false($test_name, $msg->is_ok());
        $msg->reset();

        // negative: a system time that has not been started sends no start time
        $test_name = 'no start time if not started';
        $sys_tim = new system_time();
        $vars = $sys_tim->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::TIME_START]);
        $msg->reset();


        $t->subheader($ts . 'debug id');

        // the debug id of an updated log entry shows the update time
        $test_name = 'updated log with update time';
        $slg = $t_sys->sys_log_filled();
        $dsp = $slg->dsp_id();
        $upd = new DateTime(self::TV_TIME_ASSIGNED)->format(DateTimeInterface::ATOM);
        $t->assert_text_contains($test_name, $dsp, $upd);

        // negative: a log entry that has never been updated shows no update time
        $test_name = 'new log without update time';
        $slg = $t_sys->sys_log();
        $dsp = $slg->dsp_id();
        $upd = new DateTime(self::TV_TIME_ASSIGNED)->format(DateTimeInterface::ATOM);
        $t->assert_text_not_contains($test_name, $dsp, $upd);

    }

    /**
     * @param string $file the path of a php script e.g. with the code TV_SCRIPT
     * @param string ...$parameters the parameters of the script
     * @return array the exit code of the script and its output
     */
    private function run_script(string $file, string ...$parameters): array
    {
        $spec = [1 => ['pipe', 'w'], 2 => ['redirect', 1]];
        $process = proc_open([PHP_BINARY, $file, ...$parameters], $spec, $pipes, test_paths::SCRIPTS);
        $output = (string)stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        return [proc_close($process), $output];
    }

    /**
     * @param array $path the keys of a system setting of config.yaml with the deepest key first
     * @return mixed the value or the sub settings of the path or null if config.yaml does not have the path
     */
    private function config_yaml_node(array $path): mixed
    {
        $yaml = yaml_parse_file(files_shared::CONFIG_YAML);
        $node = $yaml[words::THIS_SYSTEM][triples::SYSTEM_CONFIG][words::SYSTEM];
        foreach (array_reverse($path) as $key) {
            $node = $node[$key] ?? null;
        }
        return $node;
    }

}
