<?php

/*

    model/system/text_log_functions.php - general functions for standard io logging
    -----------------------------------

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

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\const\files;

//include_once paths::DB . 'sql_db.php';
//include_once paths::MODEL_LOG_TEXT . 'text_log.php';
//include_once paths::MODEL_SYSTEM . 'sys_log.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_SYSTEM . 'sys_log_level.php';
include_once paths::MODEL_SYSTEM . 'sys_log_function.php';
//include_once paths::MODEL_USER . 'user.php';
//include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_VIEW . 'view.php';
//include_once html_paths::HTML . 'html_base.php';
//include_once html_paths::USER . 'user_message.php';
//include_once html_paths::VIEW . 'view.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'sys_log_levels.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\log_text\text_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\view\view as view_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\library;

/**
 * write the given text to the standard io with the runtime timestamp in front of every physical line
 * the single entry point used by the log functions and the test utilities so that every emitted line
 * starts with a timestamp and no message is glued in front of the next log line;
 * if the log writer is not yet available (e.g. very early in the bootstrap) the text is echoed as is
 * @param string $text the message that may contain several physical lines
 * @return void
 */
function echo_timestamped(string $text): void
{
    global $sys;
    // $sys->log_txt is the system log writer that owns the runtime start time and the per line
    // timestamp; $sys is one of the globals that the cfg layer is allowed to use (unlike $log_txt)
    if (isset($sys->log_txt)) {
        $sys->log_txt->echo_lines($text);
    } else {
        // fallback if the log writer is not yet available very early in the bootstrap
        echo $text;
    }
}

/**
 * map a php error level to the label that php uses in its default error output
 * @param int $errno the php error level e.g. E_WARNING
 * @return string the human-readable label e.g. 'Warning'
 */
function php_error_label(int $errno): string
{
    $result = match ($errno) {
        E_WARNING, E_USER_WARNING => 'Warning',
        E_NOTICE, E_USER_NOTICE => 'Notice',
        E_DEPRECATED, E_USER_DEPRECATED => 'Deprecated',
        E_USER_ERROR => 'Error',
        default => 'Error',
    };
    return $result;
}

/**
 * error handler installed during the test run so that php notices, warnings and their stack traces
 * are written through the timestamped log writer instead of being printed untimestamped by php;
 * the @ suppression operator and the configured error_reporting level are respected
 * @param int $errno the php error level
 * @param string $errstr the php error message
 * @param string $errfile the file where the error was raised
 * @param int $errline the line where the error was raised
 * @return bool true so php does not additionally print the untimestamped version
 */
function log_php_error_timestamped(int $errno, string $errstr, string $errfile = '', int $errline = 0): bool
{
    $result = false;
    // respect the @ operator and the error_reporting level; false lets php handle a suppressed error
    if ((error_reporting() & $errno) != 0) {
        $text = 'PHP ' . php_error_label($errno) . ': ' . $errstr
            . ' in ' . $errfile . ' on line ' . $errline . "\n";
        $text .= 'PHP Stack trace:' . "\n";
        $text .= new Exception()->getTraceAsString();
        echo_timestamped($text);
        $result = true;
    }
    return $result;
}

/**
 * exception handler installed during the test run so that an uncaught exception and its stack trace
 * are written through the timestamped log writer with a timestamp on every line;
 * ends the script with an exit code, because php ends a script with an exception handler as if it were fine
 * @param Throwable $e the uncaught exception or error
 * @return void
 */
function log_php_exception_timestamped(Throwable $e): void
{
    $text = 'PHP Fatal error: Uncaught ' . $e::class . ': '
        . $e->getMessage()
        . ' in ' . $e->getFile()
        . ' on line ' . $e->getLine() . "\n"
        . 'PHP Stack trace:' . "\n"
        . $e->getTraceAsString();
    echo_timestamped($text);
    //log_fatal_db($text);
    exit(text_log::EXIT_UNCAUGHT);
}

/**
 * exception handler installed by the api entry point as the last safety net: a Throwable that
 * reaches here has travelled instead of being caught at the statement that raised it, which is a
 * defect of that layer (see docs/llm/structure.md), so it is written to the error log of the admin
 * like a database error; without it the response of the request just ends and the reason is only
 * in the web server log, which the admin of the pod cannot read
 *
 * @param Throwable $e the uncaught exception or error
 * @return void
 */
function log_php_exception_to_error_log(Throwable $e): void
{
    log_fatal(
        'Uncaught ' . $e::class . ': ' . $e->getMessage(),
        'php',
        'in ' . $e->getFile() . ' on line ' . $e->getLine(),
        $e->getTraceAsString());
}

/**
 * for internal functions debugging
 * a message is shown once the url &debug=N level reaches the given minimum level; pass one of the
 * named url_var::DEBUG_LEVEL_* constants (e.g. DEBUG_LEVEL_DB_WRITE for &debug=6) or, for the deeper
 * call-graph tracing, the depth level a caller wants to become visible at
 * TODO Prio 2 focus debug on time consuming function calls e.g. all database accesses
 *
 * @param string $msg_text debug information additional to the class and function
 * @param int|null $debug_overwrite the minimum debug level at which the message is shown; null (the default) treats it as a deep call-graph trace shown only above the last named level (from &debug=11, DEBUG_LEVEL_MAX_FIXED + 1), while e.g. DEBUG_LEVEL_DB_WRITE shows it already from &debug=6 upward
 * @return string the final output text
 */
function log_debug(string $msg_text = '', ?int $debug_overwrite = null): string
{
    global $debug;
    global $sys;

    // the second parameter is the minimum debug level at which the message is shown; without it the
    // message is a deep call-graph trace shown only above the last named level (so from
    // &debug=11 upward, DEBUG_LEVEL_MAX_FIXED + 1), while a named level like DEBUG_LEVEL_DB_WRITE
    // shows the message already from &debug=6 upward (the named levels are in url_var)
    $min_level = $debug_overwrite ?? (url_var::DEBUG_LEVEL_MAX_FIXED + 1);

    // extract the relevant part from backtrace
    if ($msg_text == '') {

        // get the last script before this script
        $backtrace = debug_backtrace();
        if (array_key_exists(1, $backtrace)) {
            $last = $backtrace[1];
        } else {
            $last = $backtrace[0];
        }

        if ($last != null) {
            if (array_key_exists('class', $last)) {
                $msg_text = $last['class'] . '->' . $last['function'] . $msg_text;
            } else {
                $msg_text = $last['function'] . $msg_text;
            }
        } else {
            $msg_text = $last['function'] . $msg_text;
        }
    }

    if ($debug >= $min_level) {
        // escape the (possibly request-derived) message before echoing it into the html response (xss)
        $out_text = htmlspecialchars($msg_text, ENT_QUOTES);
        // the same guard as echo_timestamped, because the log writer is not yet available very early in the bootstrap
        if (isset($sys->log_txt)) {
            $out_text .= ' ' . $sys->log_txt->since_last();
        }
        $out_text .= '<br>';
        // route the debug output through the timestamped log writer so every line starts with a timestamp
        echo_timestamped($out_text);
        //ob_flush();
        //flush();
    }

    return $msg_text;
}


/**
 * log an info message to the text log and the log table depending on the log settings
 * @param string $msg_text
 * @param string $function_name
 * @param string $msg_description
 * @param string $trace
 * @param user|null $calling_usr
 * @param bool $force_log
 * @return string
 */
function log_info(string $msg_text,
                  string $function_name = '',
                  string $msg_description = '',
                  string $trace = '',
                  ?user  $calling_usr = null,
                  bool   $force_log = false): string
{
    return log_msg($msg_text,
        $msg_description,
        sys_log_levels::INFO_ID,
        $function_name, $trace,
        $calling_usr,
        $force_log);
}

/**
 * a finding that only the user can act on e.g. a slow page, which is below the log level and so not written
 * to the system log unless forced
 *
 * @param string $msg_text the text of the finding
 * @param string $function_name the function that has made the finding
 * @return string the link to the system log entry, empty if it has not been written
 */
function log_finding(string $msg_text, string $function_name = ''): string
{
    return log_msg($msg_text, '', sys_log_levels::FINDING_ID, $function_name, '');
}

function log_warning(string  $msg_text,
                     string  $function_name = '',
                     string  $msg_description = '',
                     string  $trace = '',
                     ?user   $calling_usr = null,
                     ?sql_db $given_db_con = null): string
{
    return log_msg($msg_text,
        $msg_description,
        sys_log_levels::WARNING_ID,
        $function_name,
        $trace,
        $calling_usr,
        false,
        $given_db_con
    );
}

// TODO Prio 1 rename to log_err_without_msg because this should be the exception
// TODO Prio 2 add function description
function log_err(string $msg_text,
                 string $function_name = '',
                 string $msg_description = '',
                 string $trace = '',
                 ?user  $calling_usr = null): string
{
    // TODO Prio 2 move the next lines to a class and a private function "get_function_name"
    $lib = new library();
    if ($trace == '') {
        $trace = (new Exception)->getTraceAsString();
    }
    if ($function_name == '' or $function_name == null) {
        $function_name = library::php_function_from_exception(log_caller_trace($trace));
    }
    // with the keyword of the test errors, also if log_msg writes nothing e.g. for a repeated text
    if (log_echo_errors()) {
        echo_timestamped(internal_error_line($function_name, $msg_text, PHP_SAPI != 'cli'));
    }
    $result = log_msg($msg_text,
        $msg_description,
        sys_log_levels::ERROR_ID,
        $function_name,
        $trace,
        $calling_usr);
    log_keep_error($function_name, $msg_text, $result);
    return $result;
}

/**
 * log an internal error that the caller reports on its message, or keep it in the message if a test expects it
 *
 * @param string $msg_txt the error message text
 * @param Message $msg the message of the caller, which carries the test-only flag (see test_base::assert_log_err)
 * @return string the log link of the error, empty for the expected error of a test
 */
function log_err_on_msg(string $msg_txt, Message $msg): string
{
    $result = '';
    if ($msg->log_test_only) {
        // the expected result of a test is neither written to the system log nor counted as an error of the run
        $msg->log_test_txt = $msg_txt;
    } else {
        $result = log_err_reported($msg_txt);
    }
    return $result;
}

/**
 * log a warning that the caller reports on its message, or keep it in the message if a test expects it
 *
 * @param string $msg_txt the warning text
 * @param Message $msg the message of the caller, which carries the test-only flag (see Message::log_test_only)
 * @return string the log link of the warning, empty for the expected warning of a test
 */
function log_warning_on_msg(string $msg_txt, Message $msg): string
{
    $result = '';
    if ($msg->log_test_only) {
        // the expected result of a test is not written to the system log, so it is no open entry of the run
        $msg->log_test_txt = $msg_txt;
    } else {
        $result = log_warning($msg_txt);
    }
    return $result;
}

/**
 * count an internal or fatal error and keep it for the summary of a test run and for the api answer, because the
 * system log rows of a test run are removed by its database recreation and the api runs in its own process
 *
 * @param string $function_name the function that has most likely caused the error
 * @param string $msg_text the text of the error
 * @param string $log_lnk the link to the system log entry of the error, empty if no entry has been written
 * @return void
 */
function log_keep_error(string $function_name, string $msg_text, string $log_lnk): void
{
    global $sys;
    if ($sys !== null) {
        $sys->errors++;
        $sys->error_texts[] = $function_name . ': ' . $msg_text;
        // kept until a message reports it (log_take_reported), else the api answer sends it to the frontend
        $sys->error_links[] = $log_lnk;
    }
}

/**
 * @return bool true if an internal error is written at the moment it happens: not in prod (system_object::echo_errors_default)
 *              and not in an api request, which sends the error with the answer
 */
function log_echo_errors(): bool
{
    global $sys;
    return ($sys !== null and $sys->echo_errors and !log_in_api_answer());
}

/**
 * @param string $function_name the function that has most likely caused the error
 * @param string $msg_text the text of the error
 * @param bool $is_web true for a web page, where a request derived text could inject script (xss), so the line is escaped
 * @return string the line of an internal error with the keyword of the test errors
 */
function internal_error_line(string $function_name, string $msg_text, bool $is_web): string
{
    $result = 'ERROR internal ' . $function_name . ': ' . $msg_text . "\n";
    if ($is_web) {
        $result = htmlspecialchars($result, ENT_QUOTES) . '<br>';
    }
    return $result;
}

/**
 * @return bool true in an api request, where an echo of an error would stand in front of the json of the answer,
 *              so the error is sent with the answer instead (controller::with_internal_errors)
 */
function log_in_api_answer(): bool
{
    global $sys;
    return ($sys !== null and $sys->api_answer);
}

/**
 * log an internal error that the caller reports on its message itself, so that the api answer does not send it again
 * @param string $msg_txt the error message text
 * @param string $function_name the function that has most likely caused the error, empty to take it from the trace
 * @return string the log link of the error
 */
function log_err_reported(string $msg_txt, string $function_name = ''): string
{
    $link_count = log_link_count();
    $result = log_err($msg_txt, $function_name);
    log_take_reported($link_count);
    return $result;
}

/**
 * log a fatal error that the caller reports on its message itself, so that the api answer does not send it again
 * @param string $msg_txt the error message text
 * @param string $function_name the function that has most likely caused the error
 * @return string the text of the error
 */
function log_fatal_reported(string $msg_txt, string $function_name): string
{
    $link_count = log_link_count();
    $result = log_fatal($msg_txt, $function_name);
    log_take_reported($link_count);
    return $result;
}

/**
 * @return int the number of the kept log links, to find the link that the next log call adds
 */
function log_link_count(): int
{
    global $sys;
    $result = 0;
    if ($sys !== null) {
        $result = count($sys->error_links);
    }
    return $result;
}

/**
 * TODO Prio 1 review / rename and add samples
 * take out the link that a log call has added after the given count, because the caller reports the error itself
 * @param int $link_count the number of the kept log links before the log call
 * @return void
 */
function log_take_reported(int $link_count): void
{
    global $sys;
    // only a link that the log call has just added is taken out
    if ($sys !== null and count($sys->error_links) > $link_count) {
        array_pop($sys->error_links);
    }
}

/**
 * log an error message and inform the user about the error
 * TODO Prio 1 rename this to log_err because this should be the default log_err function and not log_err_without_msg
 * TODO Prio 1 use this if even possible
 * TODO Prio 1 limit the number of error message
 * @param string $msg_txt the error message text
 * @param Message $msg the message object that collect the messages for the user e.g. of the backend
 * @return void
 */
function log_err_msg(string $msg_txt, Message $msg): void
{
    $log_lnk = log_err_on_msg($msg_txt, $msg);
    $msg->add(msg_id::INTERNAL, [msg_id::VAR_LOG_LINK => $log_lnk]);
}

/**
 * log an error message via api and inform the user about the error
 * TODO Prio 1 use this if even possible
 * TODO Prio 1 limit the number of error message
 * @param string $msg_txt the error message text
 * @param user_message_ui $msg the frontend user message object that collect the messages for the user
 * @return void
 */
function log_err_msg_ui(string $msg_txt, user_message_ui $msg): void
{
    $log_lnk = log_err_on_msg($msg_txt, $msg);
    $msg->add(msg_id::INTERNAL, [msg_id::VAR_LOG_LINK => $log_lnk]);
}

/**
 * log a warning message and inform the user about it in one call (the warning parallel of log_err_msg)
 * the user notice is added with ok=true, so it does not fail the operation - use it for a problem the
 * user should see but that does not abort the request; for a specific user-facing warning prefer
 * $msg->add_warning_with_vars(msg_id::X, ...) which also logs
 * @param string $msg_txt the warning message text for the system log (admin)
 * @param user_message $msg the user message object that collects the messages for the user
 * @return void
 */
function log_warning_msg(string $msg_txt, user_message $msg): void
{
    $log_lnk = log_warning($msg_txt);
    $msg->add(msg_id::INTERNAL_WARNING, [msg_id::VAR_LOG_LINK => $log_lnk], true);
}

/**
 * report that a child class has not overwritten a function that its parent expects it to overwrite
 *
 * a missing overwrite is an internal inconsistency that the user cannot fix, so it goes to the
 * admin log only (docs/llm/coding.md) - the returned text is the diagnostic that the dummy parent
 * functions returning a string hand back to their caller
 *
 * the text is built without a user_message, because a request creates its message only at the
 * entry point (docs/llm/state-and-messages.md) and a throwaway one here would be the same
 * exception repeated in every dummy parent function; log_missing_overwrite_warning is the
 * variant for a parent function whose missing overwrite must not count as an error
 *
 * @param string $fnc_name the name of the function that the child class should overwrite
 * @param string $class the class that has been asked to do something it cannot do e.g. $this::class
 * @return string the translated diagnostic text
 */
function log_missing_overwrite(string $fnc_name, string $class): string
{
    $msg_txt = missing_overwrite_text($fnc_name, $class);
    log_err($msg_txt);
    return $msg_txt;
}

/**
 * the warning level twin of log_missing_overwrite for the dummy parent functions whose missing
 * overwrite is expected often enough that it must not stop a test run (see ERROR_LIMIT)
 *
 * @param string $fnc_name the name of the function that the child class should overwrite
 * @param string $class the class that has been asked to do something it cannot do e.g. $this::class
 * @return string the translated diagnostic text
 */
function log_missing_overwrite_warning(string $fnc_name, string $class): string
{
    $msg_txt = missing_overwrite_text($fnc_name, $class);
    log_warning($msg_txt);
    return $msg_txt;
}

/**
 * the shared text of the two log_missing_overwrite functions
 *
 * @param string $fnc_name the name of the function that the child class should overwrite
 * @param string $class the class that has been asked to do something it cannot do e.g. $this::class
 * @return string the translated diagnostic text
 */
function missing_overwrite_text(string $fnc_name, string $class): string
{
    global $mtr;
    $lib = new library();
    return $lib->msg_var_text([[msg_id::MISSING_FUNCTION_OVERWRITE, [
        msg_id::VAR_FUNCTION_NAME => $fnc_name,
        msg_id::VAR_CLASS_NAME => $class
    ]]], $mtr);
}

/**
 * log a warning message via api and inform the user about it in one call (the warning parallel of
 * log_err_msg_ui); the user notice is added with ok=true, so it does not fail the request
 * @param string $msg_txt the warning message text for the system log (admin)
 * @param user_message_ui $msg the frontend user message object that collects the messages for the user
 * @return void
 */
function log_warning_msg_ui(string $msg_txt, user_message_ui $msg): void
{
    $log_lnk = log_warning($msg_txt);
    $msg->add(msg_id::INTERNAL_WARNING, [msg_id::VAR_LOG_LINK => $log_lnk], true);
}

/**
 * if still possible, write the fatal error message to the database and stop the execution
 * @param string $msg_text is a short description used to group and limit the number of error messages
 * @param string $msg_description is the description or the problem with all details if two errors have the same $msg_text only one is used
 * @param string $function_name is the function name which has most likely caused the error
 * @param string $trace is the complete system trace to get more details
 * @param user|null $calling_usr the user who has trigger the error
 * @return string
 */
function log_fatal_db(
    string $msg_text,
    string $function_name = '',
    string $msg_description = '',
    string $trace = '',
    ?user  $calling_usr = null): string
{
    // escape the (possibly request-derived) message before echoing it into the html response (xss)
    if (!log_in_api_answer()) {
        echo 'FATAL ERROR! ' . htmlspecialchars($msg_text, ENT_QUOTES);
    }
    if ($trace == '') {
        $trace = (new Exception)->getTraceAsString();
    }
    if ($function_name == '' or $function_name == null) {
        $function_name = library::php_function_from_exception(log_caller_trace($trace));
    }
    $result = log_msg(
        'FATAL ERROR! ' . $msg_text,
        $msg_description,
        sys_log_levels::FATAL_ID,
        $function_name,
        $trace,
        $calling_usr);
    log_keep_error($function_name, 'FATAL ERROR! ' . $msg_text, $result);
    return $result;
}

/**
 * try to write the error message to any possible out device if database connection is lost
 * TODO Prio 2 move to a log class and expose only the interface function
 * @param string $msg_text is a short description that is used to group and limit the number of error messages
 * @param string $msg_description is the description or the problem with all details if two errors have the same $msg_text only one is used
 * @param string $function_name is the function name which has most likely caused the error
 * @param string $trace is the complete system trace to get more details
 * @param user|null $calling_usr the user who has trigger the error
 * @return string the message that should be shown to the user if possible
 */
function log_fatal(string $msg_text,
                   string $function_name,
                   string $msg_description = '',
                   string $trace = '',
                   ?user  $calling_usr = null): string
{
    $time = new DateTime()->format('c');
    // escape the browser echo (xss); the file log below keeps the raw text for the admin
    // route through the timestamped writer so the fatal line also starts with the runtime timestamp
    if (!log_in_api_answer()) {
        echo_timestamped('FATAL ERROR! ' . htmlspecialchars($msg_text, ENT_QUOTES));
    }
    // the file log must work even if the database is broken, but must never kill the response
    // itself: the fixed root path keeps the log out of the web request working directory and
    // if the web server user cannot write the file the entry goes to the server log instead
    $log_file = fopen(files::ERROR_LOG, 'a');
    if ($log_file === false) {
        error_log($time . ': FATAL ERROR! ' . $msg_text
            . ' (and ' . files::ERROR_LOG . ' is not writable)');
    } else {
        fwrite($log_file, $time . ': FATAL ERROR! ' . $msg_text . "\n");
    }
    $write_with_more_info = false;
    $usr_txt = '';
    if ($calling_usr != null) {
        $usr_txt = $calling_usr->dsp_id();
        $write_with_more_info = true;
    }
    if ($write_with_more_info and $log_file !== false) {
        fwrite($log_file, $time . ': FATAL ERROR! ' . $msg_text
            . '", by user "' . $usr_txt . "\n");
    }
    if ($trace == '') {
        $trace = (new Exception)->getTraceAsString();
        $write_with_more_info = true;
    }
    if ($function_name == '' or $function_name == null) {
        $function_name = library::php_function_from_exception(log_caller_trace($trace));
        $write_with_more_info = true;
    }
    if ($write_with_more_info and $log_file !== false) {
        fwrite($log_file, $time . ': FATAL ERROR! ' . $msg_text . "\n"
            . $msg_description . "\n"
            . 'function ' . $function_name . "\n"
            . 'trace ' . "\n" . $trace . "\n"
            . 'by user ' . $usr_txt . "\n");
    }
    if ($log_file !== false) {
        fclose($log_file);
    }
    // a fatal error has no system log entry, because the database may be the cause, so it is sent without link
    log_keep_error($function_name, 'FATAL ERROR! ' . $msg_text, '');
    return $msg_text;
}

/**
 * build the html shown to the user for a critical internal error with the (possibly request
 * derived) message html-escaped, so a crafted value - e.g. a url mask that reaches
 * log_err('view ' . $view . ' not found') - cannot inject script into the error response
 * (reflected xss); the escaping lives here at the output sink so every caller is covered. the
 * internal function / file name is not shown to the user, it is only recorded in the sys_log
 *
 * @param string $msg_text the short error message that may contain request input
 * @return string the escaped html line for the error response
 */
function critical_error_html(string $msg_text): string
{
    // the internal function and file name are deliberately not shown to the user (information
    // disclosure); they are still recorded in the sys_log for the admin. the message text is
    // html-escaped so a request-derived value cannot inject script into the response (reflected xss)
    return "Zukunft.com has detected a critical internal error: <br><br>"
        . htmlspecialchars($msg_text, ENT_QUOTES) . ".<br><br>";
}

/**
 * @return string the line below a critical error that tells the user that the admin is informed,
 *                empty if the translator is not yet created e.g. at the bootstrap
 */
function admin_informed_text(): string
{
    global $mtr;
    $result = '';
    // the log writer must never end in a fatal, so without the translator the line is skipped
    if ($mtr != null) {
        $result = $mtr->txt(msg_id::INTERNAL_ADMIN_INFORMED);
    }
    return $result;
}

/**
 * true if a message of the given level is written to the system log, which is from a warning on (text_log::LOG_LEVEL),
 * because the user of a warning is told that the admin has been informed
 *
 * @param int $msg_log_level the criticality of the message e.g. sys_log_levels::WARNING_ID
 * @param bool $force_log true to write also a message below the log level
 * @return bool true if the message is written to the system log as long as the throttle allows it
 */
function sys_log_level_written(int $msg_log_level, bool $force_log = false): bool
{
    $result = ($msg_log_level >= text_log::LOG_LEVEL or $force_log);
    return $result;
}

/**
 * cross-request throttle for the sys_log inserts: allow at most text_log::INSERT_LIMIT inserts
 * per text_log::INSERT_WINDOW_SEC counted over all requests in a small json state file, so a
 * flood of requests each logging a distinct error cannot grow the sys_log table unbounded and
 * turn every request into database writes (dos); part of the planned rate limiter
 * a missing or broken state file allows the insert (fail open) because a lost sys_log entry
 * would hide an error from the admin; a state file that cannot be written too, which is noted for the admin
 *
 * @param int $now the current unix time; a parameter to keep the function unit testable
 * @param string $state_file the json file with the window start time and the insert count
 * @param string $note_file the text log where the start of a suppression or a failed count is noted for the admin
 * @return bool true if one more sys_log insert is allowed within the current time window
 */
function sys_log_insert_allowed(
    int    $now,
    string $state_file = files::SYS_LOG_THROTTLE,
    string $note_file = files::ERROR_LOG): bool
{
    // read the state of the current time window and fail open on a missing or broken file
    $start = $now;
    $count = 0;
    $is_safe = is_safe_cache_file($state_file);
    if ($is_safe and is_file($state_file)) {
        $json = file_get_contents($state_file);
        $state = json_decode($json === false ? '' : $json, true);
        if (is_int($state[text_log::THROTTLE_START] ?? null)
            and is_int($state[text_log::THROTTLE_COUNT] ?? null)) {
            $start = $state[text_log::THROTTLE_START];
            $count = $state[text_log::THROTTLE_COUNT];
        }
    }

    // start a new time window if the previous one has ended
    if ($now - $start >= text_log::INSERT_WINDOW_SEC) {
        $start = $now;
        $count = 0;
    }

    // count this insert and remember the state for the next request; a concurrent
    // request may lose one count, which is acceptable for a throttle
    $count++;
    $state_json = json_encode([text_log::THROTTLE_START => $start, text_log::THROTTLE_COUNT => $count]);
    // without the right to write the file the throttle counts nothing, so the admin is told which file to hand over
    if (!$is_safe) {
        log_text_note_per_window('the sys_log throttle does not count the inserts, because ' . $state_file
            . ' is no regular file e.g. a link; replace it by a file of the web user', $now, $note_file);
    } elseif (file_put_contents($state_file, $state_json, LOCK_EX) === false) {
        log_text_note_per_window('the sys_log throttle cannot count the inserts, because ' . $state_file
            . ' cannot be written; give the file to the web user', $now, $note_file);
    }

    // note the start of the suppression once per window in the text error log
    // so the admin can see that sys_log entries are missing
    if ($count == text_log::INSERT_LIMIT + 1) {
        log_text_note('sys_log insert limit of ' . text_log::INSERT_LIMIT
            . ' per ' . text_log::INSERT_WINDOW_SEC
            . ' seconds reached; further log entries are suppressed until the window ends', $now, $note_file);
    }

    $allowed = $count <= text_log::INSERT_LIMIT;
    return $allowed;
}

/**
 * start a new time window of the sys_log throttle, because a new sys_log table holds no entry, so the inserts counted
 * for the dropped table must not suppress e.g. the entries of the steps of the db setup
 * the file is emptied and not removed, so that it keeps the web user as owner also after a reset by root
 *
 * @param string $state_file the json file with the window start time and the insert count
 * @return bool true if the state file has been emptied or has not existed, false e.g. for a link
 */
function sys_log_throttle_reset(string $state_file = files::SYS_LOG_THROTTLE): bool
{
    $result = is_safe_cache_file($state_file);
    if ($result and is_file($state_file)) {
        $result = (file_put_contents($state_file, '', LOCK_EX) !== false);
    }
    return $result;
}

/**
 * @param int $since the unix time from which a time window is relevant
 * @param string $state_file the json file with the window start time and the insert count
 * @return int the number of entries of the last time window that have not been written due to the insert limit
 */
function sys_log_suppressed(int $since, string $state_file = files::SYS_LOG_THROTTLE): int
{
    $result = 0;
    $state = cache_state($state_file);
    if (($state[text_log::THROTTLE_START] ?? 0) >= $since) {
        $result = max(0, ($state[text_log::THROTTLE_COUNT] ?? 0) - text_log::INSERT_LIMIT);
    }
    return $result;
}

/**
 * the cache belongs to the web user, but a php script of the install may write it as root, who would follow a link
 * of the web user e.g. to /etc/sudoers.d
 *
 * @param string $path the path of a cache file e.g. files::SYS_LOG_THROTTLE
 * @return bool true if the file is missing or a regular file, false e.g. for a link or a folder
 */
function is_safe_cache_file(string $path): bool
{
    $result = !is_link($path);
    if ($result and file_exists($path)) {
        $result = is_file($path);
    }
    return $result;
}

/**
 * @param string $path the path of a json state file in the cache folder e.g. files::CRITICAL_MAILS
 * @return array the saved state or an empty array if the file is missing or broken
 */
function cache_state(string $path): array
{
    $result = [];
    if (is_safe_cache_file($path) and is_file($path)) {
        $state = json_decode((string)file_get_contents($path), true);
        if (is_array($state)) {
            $result = $state;
        }
    }
    return $result;
}

/**
 * @param string $path the path of a json state file in the cache folder e.g. files::CRITICAL_MAILS
 * @param array $state the state that the next run needs
 * @param Message $msg to report a file that cannot be written
 * @return bool true if the state has been saved
 */
function save_cache_state(string $path, array $state, Message $msg): bool
{
    $result = is_safe_cache_file($path);
    if ($result) {
        $result = (file_put_contents($path, json_encode($state), LOCK_EX) !== false);
    }
    if (!$result) {
        log_err_msg($path . ' cannot be written; give the file to the web user', $msg);
    }
    return $result;
}

/**
 * add a line for the admin to the text error log, for a problem that cannot go to the sys_log e.g. of its throttle;
 * if the text error log cannot be written, the line goes to the log of php instead like in log_fatal
 *
 * @param string $text the problem and what the admin can do about it
 * @param int $now the current unix time; a parameter to keep the function unit testable
 * @param string $note_file the text error log of the program
 * @return bool true if the line has been added to the text error log
 */
function log_text_note(string $text, int $now, string $note_file = files::ERROR_LOG): bool
{
    $line = date('c', $now) . ': ' . $text;
    $written = (file_put_contents($note_file, $line . "\n", FILE_APPEND) !== false);
    if (!$written) {
        error_log($line . ' (and ' . $note_file . ' is not writable)');
    }
    return $written;
}

/**
 * add a note to the text error log once per time window of the sys_log throttle, for a problem that has no state of
 * its own to remember the note e.g. a throttle state file that cannot be written, so that the log does not grow
 * with each sys_log insert; the note is repeated, if another line has been added since
 *
 * @param string $text the problem and what the admin can do about it
 * @param int $now the current unix time; a parameter to keep the function unit testable
 * @param string $note_file the text error log of the program
 * @return bool true if the note has been added and false if it is the last line of the current window
 */
function log_text_note_per_window(string $text, int $now, string $note_file = files::ERROR_LOG): bool
{
    $noted = false;
    $since = log_text_last_note_time($text, $note_file);
    if ($since === null or $now - $since >= text_log::INSERT_WINDOW_SEC) {
        $noted = log_text_note($text, $now, $note_file);
    }
    return $noted;
}

/**
 * the time of the last line of the text error log if it is the given note, read from the end of the file only,
 * because the length of a line of log_text_note is known and the text error log can be large
 *
 * @param string $text the note without its time
 * @param string $note_file the text error log of the program
 * @return int|null the unix time of the note or null if the last line is another one
 */
function log_text_last_note_time(string $text, string $note_file): ?int
{
    $time = null;
    $line_end = ': ' . $text . "\n";
    // the time of date('c') has always the same length
    $time_len = strlen(date('c', 0));
    $line_len = $time_len + strlen($line_end);
    $start = -1;
    // else php may return the size before a line that this request has added
    clearstatcache(true, $note_file);
    if (is_file($note_file)) {
        $start = filesize($note_file) - $line_len;
    }
    if ($start >= 0) {
        $line = file_get_contents($note_file, false, null, $start);
        $note_time = strtotime(substr($line, 0, $time_len));
        if (str_ends_with($line, $line_end) and $note_time !== false) {
            $time = $note_time;
        }
    }
    return $time;
}

/**
 * keep a log entry of the database setup in the text error log, because the sys_log can take it only after the
 * setup has added the levels, the functions and the system users (system_object::sys_log_ready)
 *
 * @param string $msg_text the text of the log entry
 * @param string $function_name the code that has written the entry
 * @param int $msg_log_level the criticality of the entry e.g. sys_log_levels::WARNING_ID
 * @param int $now the current unix time; a parameter to keep the function unit testable
 * @param string $note_file the text error log of the program
 * @return bool true if the entry has been added to the text error log
 */
function log_setup_note(
    string $msg_text,
    string $function_name,
    int    $msg_log_level,
    int    $now,
    string $note_file = files::ERROR_LOG
): bool
{
    $text = 'sys_log entry of level ' . $msg_log_level . ' during the database setup by ' . $function_name
        . ': ' . $msg_text;
    $result = log_text_note($text, $now, $note_file);
    return $result;
}

/**
 * write a log message to the database and return the message that should be shown to the user,
 * which tells what went wrong without the sys_log id (pending_prio_2.md "## the sys_log id shown to the user")
 * used also for system messages so no debug calls from here to avoid loops
 *
 * @param string $msg_text is a short description used to group and limit the number of error messages
 * @param string $msg_description is the description or the problem with all details if two errors have the same $msg_text only one is used
 * @param int $msg_log_level is the criticality level e.g. debug, info, warning, error or fatal error
 * @param string $function_name is the function name which has most likely caused the error
 * @param string $trace is the complete system trace to get more details
 * @param user|null $usr is the user who has probably seen the error message
 * @return string the text that can be shown to the user in the navigation bar
 * TODO Prio 2 check that log_msg is never called from any function used here
 */
function log_msg(string  $msg_text,
                 string  $msg_description,
                 int     $msg_log_level,
                 string  $function_name,
                 string  $trace,
                 ?user   $usr = null,
                 bool    $force_log = false,
                 ?sql_db $given_db_con = null): string
{

    global $sys;
    global $db_con;

    $result = '';

    // an error inside the log writer itself would call the log writer again: writing a sys_log row
    // needs the log function name (which may be saved and permission checked) and a database insert,
    // and each of these can fail with an own error text, which passes the message dedup below and
    // starts the next round; so while a log entry is written, any further message is only counted
    // and the loop stops after the first round (see system_object::log_writing)
    if ($sys?->log_writing) {
        $sys->log_dropped++;
        return $result;
    }

    $user_id = 0;
    if ($usr != null) {
        $user_id = $usr->id;
    }
    if ($user_id <= 0) {
        $user_id = $_SESSION[url_var::SESSION_USER_ID] ?? users::SYSTEM_ID;
    }
    // first, because a message that has been written in this request needs neither the database nor the trace
    if (log_msg_repeated($msg_text, $user_id)) {
        return $result;
    }

    // use an alternative database connection if requested
    $used_db_con = $db_con;
    if ($given_db_con != null) {
        $used_db_con = $given_db_con;
    }

    // create a database object if needed
    if ($used_db_con == null) {
        $used_db_con = new sql_db();
    }
    // try to reconnect to the database
    // TODO Prio 3 activate
    /*
    if (!$used_db_con->connected()) {
        if (!$used_db_con->open_with_retry($msg_text, $msg_description, $function_name, $trace, $usr)) {
            log_fatal('Stopped database connection retry', 'log_msg');
        }
    }
    */

    if ($used_db_con->connected()) {

        $lib = new library();

        // fill up fields with default values
        if ($msg_description == '') {
            $msg_description = $msg_text;
        }
        if ($trace == '') {
            $trace = (new Exception)->getTraceAsString();
        }
        if ($function_name == '' or $function_name == null) {
            $function_name = library::php_function_from_exception(log_caller_trace($trace));
        }

        $msg = new user_message(); // not reported: the log writer itself, so it cannot report to a request message
        $sys_log = new sys_log();

        $is_written = sys_log_level_written($msg_log_level, $force_log);
        // the throttle caps the sys_log inserts over all requests, because the in-memory
        // dedup above is per request only and a flood of requests each logging a distinct
        // error would grow the sys_log table unbounded (dos)
        if ($is_written and !$sys->sys_log_ready) {
            // the insert would fail e.g. on the missing level, and its function would take a row of the code links
            log_setup_note($msg_text, $function_name, $msg_log_level, time());
        } elseif ($is_written and sys_log_insert_allowed(time())) {

            // from here on the log writer uses the database and the permission check, which
            // can fail and log themselves, so the guard at the top of this function drops
            // these nested messages; the flag is reset in every case, because a log writer
            // that stays switched off would hide all following errors of this request
            $sys->log_writing = true;
            try {
                // a new function name is added by set with the virtual system user or replaced by the fallback
                // function, so that the entry is never lost (log 2026-12-12_log_function_user.md)
                $sys_log->set($user_id, $function_name, $trace, $msg_log_level, $msg_text, $msg_description, $msg);
                $sys_log->insert($msg);
            } finally {
                $sys->log_writing = false;
            }

        }
        if ($msg_log_level >= text_log::MSG_LEVEL) {
            // the user is told what went wrong, also with the sql and the error (docs/llm/structure.md), and
            // that the admin is informed, but never the sys_log id (docs/llm/pending_prio_2.md "## the sys_log
            // id shown to the user"); escaped once where it is shown, because the text can contain request
            // derived values (xss)
            if (log_in_api_answer()) {
                // the echo would stand in front of the json, so the api answer sends the text (controller::with_internal_errors);
                // unescaped, because json is no html and the frontend escapes it when it shows it (html_base::dsp_notification),
                // so that e.g. a quoted name is shown with quotes and not with &quot;
                $result = $msg_text;
            } else {
                echo_timestamped(critical_error_html($msg_text));
                if ($sys_log->id > 0) {
                    echo_timestamped(admin_informed_text() . '<br>');
                }
            }
        } else {
            if ($msg_log_level >= text_log::DSP_LEVEL) {
                $usr = new user();
                $usr->load_by_id($user_id, $msg);
                $msk = new view($usr);
                $msk_ui = new view_ui($msk->api_json([], $msg));
                $result .= $msk_ui->dsp_navbar_simple();
                // like the critical path: escape the message and do not disclose the function name
                $result .= htmlspecialchars($msg_text, ENT_QUOTES) . ".<br><br>";
            }
        }
    }
    return $result;
}

/**
 * remember the message of a user, so that log_msg tries to write it only once per request
 *
 * @param string $msg_text the short text of the message
 * @param int $user_id the user who has probably seen the message
 * @return bool true if the message has been written already in this request
 */
function log_msg_repeated(string $msg_text, int $user_id): bool
{
    global $sys;
    $key = log_msg_key($msg_text, $user_id);
    $result = in_array($key, $sys?->log_msg_lst ?? []);
    if (!$result and $sys != null) {
        $sys->log_msg_lst[] = $key;
    }
    return $result;
}

/**
 * the key of a message of a user in the list of the messages written in this request
 * (used also by language_write_tests::forget_logged)
 *
 * @param string $msg_text the complete text of the message, because two texts can differ only at their end
 * @param int $user_id the user who has probably seen the message
 * @return string the user id and the text, separated so that e.g. user 1 with "2x" differs from user 12 with "x"
 */
function log_msg_key(string $msg_text, int $user_id): string
{
    $key = $user_id . ':' . $msg_text;
    return $key;
}

/**
 * the trace without the calls within the log functions, so that its first frame is the code that has written
 * the log entry and not e.g. the call of log_warning by log_warning_msg
 *
 * @param string $trace the trace of php as getTraceAsString() gives it, one frame per line
 * @param string $log_file the file of the log functions; a parameter to keep the function unit testable
 * @return string the trace without the frames that have been called from the log file
 */
function log_caller_trace(string $trace, string $log_file = __FILE__): string
{
    // a frame starts with its number and the file from which the function has been called
    $log_frame = '/^#\d+ ' . preg_quote($log_file, '/') . '\(/';
    $frames = explode("\n", $trace);
    $caller_frames = preg_grep($log_frame, $frames, PREG_GREP_INVERT);
    $result = implode("\n", $caller_frames);
    return $result;
}
