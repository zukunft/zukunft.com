<?php

/*

    test/unit/status_mail_tests.php - unit testing of the daily status report and the mail at critical events
    -------------------------------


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

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_HELPER . 'server_guard.php';
include_once paths::MODEL_LOG_TEXT . 'text_log.php';
include_once paths::MODEL_SYSTEM . 'access_log.php';
include_once paths::MODEL_SYSTEM . 'job_critical_check.php';
include_once paths::MODEL_SYSTEM . 'job_mail.php';
include_once paths::MODEL_SYSTEM . 'job_status_report.php';
include_once paths::MODEL_SYSTEM . 'pod_numbers.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'mail_sender.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::CREATE . 'test_sys_log.php';
include_once test_paths::CREATE . 'test_values.php';
include_once test_paths::UTILS . 'test_cleanup.php';
include_once test_paths::UTILS . 'test_mail_sender.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\server_guard;
use Zukunft\ZukunftCom\main\php\cfg\log_text\text_log;
use Zukunft\ZukunftCom\main\php\cfg\system\access_log;
use Zukunft\ZukunftCom\main\php\cfg\system\job_critical_check;
use Zukunft\ZukunftCom\main\php\cfg\system\job_mail;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status_report;
use Zukunft\ZukunftCom\main\php\cfg\system\pod_numbers;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\mail_sender;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\create\test_sys_log;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\utils\test_mail_sender;

class status_mail_tests
{
    // the names and the values of the settings of config.yaml, used also to check the import to the database
    const array SETTINGS = [
        [job_critical_check::PERIOD_NAMES, def::FALLBACK_WARNING_HOURS],
        [pod_numbers::LOGIN_NAMES, def::FALLBACK_WARNING_LOGINS],
        [pod_numbers::STORAGE_NAMES, def::FALLBACK_USAGE_WARNING],
        [pod_numbers::MEMORY_NAMES, def::FALLBACK_USAGE_WARNING],
        [access_log::MAX_NAMES, def::FALLBACK_WARNING_REQUESTS],
        [access_log::FACTOR_NAMES, def::FALLBACK_WARNING_REQUESTS_FACTOR],
        [access_log::DAYS_NAMES, def::FALLBACK_WARNING_REQUESTS_DAYS],
        [access_log::MIN_NAMES, def::FALLBACK_WARNING_REQUESTS_MIN],
    ];
    // the receiver of the tests, to whom no mail is sent (see test_mail_sender)
    const string MAIL_TO = 'admin@example.org';
    // the day of the tests at midnight and at the hour of the daily report of config.yaml
    const string TIME_MIDNIGHT = '2026-12-25 00:00:00';
    const string TIME_REPORT = '2026-12-25 06:00:00';
    // the seconds that are checked for critical events
    const int PERIOD_SEC = def::FALLBACK_WARNING_HOURS * access_log::SECONDS_PER_HOUR;
    // the lines of the MEMORY_FILE with 25 percent of free memory
    const string MEMORY_TEXT = "MemTotal:       16000 kB\nMemFree:         1000 kB\nMemAvailable:    4000 kB\n";
    const string FILE_PREFIX = 'zukunft_test_status_mail_';
    // the lines of the access log of the web server with the hour of the requests in UTC and in the time zone of apache
    const string LOG_LINE = '192.0.2.1 - - [%s] "GET /http/view.php HTTP/1.1" 200 512' . "\n";
    const string LOG_HOUR = '25/Dec/2026:10:26:01 +0000';
    const string LOG_HOUR_ZONE = '25/Dec/2026:11:59:59 +0100';
    const string LOG_HOUR_HALF_ZONE = '25/Dec/2026:16:06:01 +0530';
    const string LOG_HOUR_NEXT = '25/Dec/2026:11:00:00 +0000';
    const string LOG_HOUR_START = '2026-12-25T10:00:00+00:00';

    function run(test_cleanup $t): void
    {
        global $cfg;

        // init
        $msg = new user_message($t->usr1);
        $t->name = 'status mail->';
        $t->resource_path = 'db/system/';

        // start the test section (ts)
        $ts = 'unit status mail ';
        $t->header($ts);

        // the settings of config.yaml, because the database may have the settings of another version
        $cfg_pod = $cfg;
        $cfg = new test_values($t)->config_empty();
        $test_name = 'config.yaml is loaded';
        $t->assert_true($test_name, $cfg->load_yaml($msg), $t::TIMEOUT_LIMIT_FILE);

        $this->run_config($t, $ts);
        $this->run_numbers($t, $ts);
        $this->run_used_space($t, $ts);
        $this->run_report($t, $ts);
        $this->run_report_due($t, $ts);
        $this->run_events($t, $ts);
        $this->run_failed_mail($t, $ts);
        $this->run_switches($t, $ts);
        $this->run_access_log($t, $ts);
        $this->run_traffic($t, $ts);

        $cfg = $cfg_pod;
    }

    /**
     * a setting that is not in config.yaml would always use its fallback
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function run_config(test_cleanup $t, string $ts): void
    {
        global $cfg;

        $t->subheader($ts . 'config');
        foreach (self::SETTINGS as [$names, $fallback]) {
            $test_name = 'the setting ' . implode(' ', $names) . ' is in config.yaml';
            $t->assert($test_name, pod_numbers::setting($names, 0), $fallback);
        }
        // e.g. of a database that has been created before the setting
        $test_name = 'a setting that is missing uses the fallback';
        $t->assert($test_name, pod_numbers::setting([words::SYS_CONF_VALUE], 7), 7);
        $test_name = 'the path of the access log is in config.yaml';
        $t->assert($test_name, $cfg->get_by_names(access_log::PATH_NAMES)?->get_value(), def::FALLBACK_ACCESS_LOG);
        $test_name = 'the hour of the report is in config.yaml';
        $t->assert($test_name, $cfg->report_hour(), def::FALLBACK_REPORT_HOUR);
        $test_name = '... and zero is midnight and not a missing setting';
        $t->assert($test_name, $this->config_hour($t, 0)->report_hour(), 0);
        $test_name = '... but a config without the hour uses the fallback';
        $t->assert($test_name, new test_values($t)->config_empty()->report_hour(), def::FALLBACK_REPORT_HOUR);
    }

    /**
     * the numbers of the database and the server and their limits
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function run_numbers(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'numbers of the database');
        $pod_num = $this->numbers(strtotime(self::TIME_REPORT));
        $api_type_id = new test_sys_log($t)->system_time_types()->id(system_time_type::API_REQUEST);
        foreach ([pod_numbers::REPORT, pod_numbers::CRITICAL] as $selection) {
            $sc = new sql_creator();
            $sc->reset(sql_db::POSTGRES);
            $t->assert_qp($pod_num->load_sql($sc, $selection, $api_type_id), $sc->db_type);
            $sc->reset(sql_db::MYSQL);
            $qp = $pod_num->load_sql($sc, $selection, $api_type_id);
            $t->assert_qp($qp, $sc->db_type);
            // the parameters of mysql have no number, so a missing parameter would move all following ones
            $test_name = 'each ? of ' . $qp->name . ' has its parameter';
            $t->assert($test_name, substr_count($qp->sql, '?'), count($qp->par));
        }

        $t->subheader($ts . 'limits');
        $pod_num = $this->numbers(strtotime(self::TIME_REPORT));
        $test_name = 'a number below its limit is no finding';
        $pod_num->add(msg_id::ADMIN_TITLE_LOGIN_FAILS, def::FALLBACK_WARNING_LOGINS - 1);
        $t->assert($test_name, $this->finding_ids($pod_num), []);
        $test_name = '... but a number at the limit';
        $pod_num->add(msg_id::ADMIN_TITLE_LOGIN_FAILS, def::FALLBACK_WARNING_LOGINS);
        $t->assert($test_name, $this->finding_ids($pod_num), [msg_id::ADMIN_TITLE_LOGIN_FAILS->value]);
        $test_name = 'no error is no finding';
        $pod_num = $this->numbers(strtotime(self::TIME_REPORT));
        $pod_num->add(msg_id::STATUS_NEW_ERRORS, 0);
        $t->assert($test_name, $this->finding_ids($pod_num), []);
        $test_name = '... but one error';
        $pod_num->add(msg_id::STATUS_NEW_ERRORS, 1);
        $t->assert($test_name, $this->finding_ids($pod_num), [msg_id::STATUS_NEW_ERRORS->value]);
        $test_name = 'a number without limit is never a finding';
        $pod_num = $this->numbers(strtotime(self::TIME_REPORT));
        $pod_num->add(msg_id::STATUS_WAITING_JOBS, def::FALLBACK_WARNING_REQUESTS);
        $t->assert($test_name, $this->finding_ids($pod_num), []);
    }

    /**
     * the used disk space and memory of the server in percent
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function run_used_space(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'used space');
        $pod_num = $this->numbers(strtotime(self::TIME_REPORT));
        // 79.96 percent are shown as 80, but have not reached the limit
        $test_name = 'the exact number is compared with the limit';
        $pod_num->add_used(msg_id::STATUS_DISK_USED, 10000, 2004);
        $t->assert($test_name, $this->finding_ids($pod_num), []);
        $test_name = '... and rounded only for the text';
        $t->assert_text_contains($test_name, $pod_num->text(false), 'used disk space in percent: 80 (limit 80)');
        $test_name = 'the used space at the limit is a finding';
        $pod_num->add_used(msg_id::STATUS_DISK_USED, 10000, 2000);
        $t->assert($test_name, $this->finding_ids($pod_num), [msg_id::STATUS_DISK_USED->value]);
        $test_name = 'an unknown size adds no number';
        $pod_num = $this->numbers(strtotime(self::TIME_REPORT));
        $pod_num->add_used(msg_id::STATUS_DISK_USED, 0, 0);
        $t->assert($test_name, $pod_num->text(false), '');
        $test_name = 'the total memory is read from the text of linux';
        $t->assert($test_name, pod_numbers::memory(self::MEMORY_TEXT, pod_numbers::MEMORY_TOTAL), 16000);
        $test_name = '... and the memory that can be used without swapping';
        $t->assert($test_name, pod_numbers::memory(self::MEMORY_TEXT, pod_numbers::MEMORY_FREE), 4000);
        $test_name = '... but zero for a missing line';
        $t->assert($test_name, pod_numbers::memory('', pod_numbers::MEMORY_TOTAL), 0);
        $test_name = 'the used disk space of this server is added';
        $pod_num->load_server();
        $all_numbers = $pod_num->text(true) . $pod_num->text(false);
        $t->assert_text_contains($test_name, $all_numbers, 'used disk space in percent');
    }

    /**
     * the subject and the text of the daily status report
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function run_report(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'text of the report');
        $job = new job_status_report(new test_mail_sender(), self::MAIL_TO);
        $pod_num = $this->numbers(strtotime(self::TIME_REPORT));
        $pod_num->add(msg_id::STATUS_WAITING_JOBS, 3);
        $pod_num->add(msg_id::STATUS_OPEN_ERRORS, 0);
        $test_name = 'the subject of a report without a finding';
        $subject = $job->subject(msg_id::STATUS_REPORT_SUBJECT, $pod_num);
        $t->assert($test_name, $subject, POD_NAME . ' - daily status report - nothing critical');
        $test_name = '... and its text asks for no check';
        $t->assert_text_not_contains($test_name, $job->body($pod_num), 'Please check:');
        $test_name = '... but has the numbers';
        $t->assert_text_contains($test_name, $job->body($pod_num), "waiting jobs: 3\nopen errors: 0\n");
        $test_name = '... since the start of the period';
        $t->assert_text_contains($test_name, $job->body($pod_num), 'since ' . date(DATE_ATOM, $pod_num->since));
        $test_name = '... and the link to the dashboard';
        $t->assert_text_contains($test_name, $job->body($pod_num), api::URL_DEV . views::ADMIN_MAIN);
        $test_name = 'the subject of a report with findings names them';
        $pod_num->add(msg_id::STATUS_OPEN_ERRORS, 2);
        $pod_num->add(msg_id::ADMIN_TITLE_LOGIN_FAILS, 150);
        $subject = $job->subject(msg_id::STATUS_REPORT_SUBJECT, $pod_num);
        $t->assert($test_name, $subject, POD_NAME . ' - daily status report - open errors, Failed logins');
        $test_name = '... and its text shows them first with a limit of more than one';
        $findings = "Please check:\nopen errors: 2\nFailed logins: 150 (limit 100)\n\nwaiting jobs: 3\n";
        $t->assert_text_contains($test_name, $job->body($pod_num), $findings);
        $test_name = 'the version is part of the text if given';
        $t->assert_text_contains($test_name, $job->body($pod_num, def::PRG_VERSION), "\n" . def::PRG_VERSION . "\n");
    }

    /**
     * the time of the daily status report
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function run_report_due(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'time of the report');
        $hour = def::FALLBACK_REPORT_HOUR;
        $now = strtotime(self::TIME_REPORT);
        $last_day = $now - access_log::SECONDS_PER_DAY;
        $test_name = 'the first report of a pod is due at once';
        $t->assert_true($test_name, job_status_report::is_due(0, 0, $hour, strtotime(self::TIME_MIDNIGHT)));
        $test_name = 'the next report is not due before the hour';
        $t->assert_false($test_name, job_status_report::is_due($last_day, $last_day, $hour, $now - 1));
        $test_name = '... but at the hour';
        $t->assert_true($test_name, job_status_report::is_due($last_day, $last_day, $hour, $now));
        $test_name = '... and not a second time at the same day';
        $end = $now + access_log::SECONDS_PER_DAY - 1;
        $t->assert_false($test_name, job_status_report::is_due($now, $now, $hour, $end));
        $test_name = '... but at the next day';
        $t->assert_true($test_name, job_status_report::is_due($now, $now, $hour, $end + 1));
        $test_name = 'a report that could not be sent is not tried again within an hour';
        $retry = $now + job_mail::RETRY_SEC;
        $t->assert_false($test_name, job_status_report::is_due($last_day, $now, $hour, $retry - 1));
        $test_name = '... but after an hour';
        $t->assert_true($test_name, job_status_report::is_due($last_day, $now, $hour, $retry));
        $test_name = 'a report at midnight is due at the start of the day';
        $midnight = strtotime(self::TIME_MIDNIGHT);
        $t->assert_true($test_name, job_status_report::is_due($last_day, $last_day, 0, $midnight));
        $test_name = '... but not a second before';
        $last_midnight = $midnight - access_log::SECONDS_PER_DAY;
        $t->assert_false($test_name, job_status_report::is_due($last_midnight, $last_midnight, 0, $midnight - 1));
    }

    /**
     * one mail per critical event and period
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function run_events(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'critical events');
        $msg = new user_message($t->usr1);
        $state_file = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        $snd = new test_mail_sender();
        $job = new job_critical_check($snd, self::MAIL_TO, $state_file);
        $now = strtotime(self::TIME_REPORT);
        $logins = msg_id::ADMIN_TITLE_LOGIN_FAILS;
        $limit = def::FALLBACK_WARNING_LOGINS;
        $test_name = 'no mail is sent below the limit';
        $t->assert($test_name, $job->inform($this->numbers($now, $logins, $limit - 1), $now, $msg), 0);
        $test_name = '... but at the limit';
        $t->assert($test_name, $job->inform($this->numbers($now, $logins, $limit), $now, $msg), 1);
        $test_name = '... with the event in the subject';
        $t->assert($test_name, $snd->subjects, [POD_NAME . ' - critical events - Failed logins']);
        $test_name = 'the same event is not sent again within the period';
        $end = $now + self::PERIOD_SEC - 1;
        $t->assert($test_name, $job->inform($this->numbers($end, $logins, $limit), $end, $msg), 0);
        $test_name = '... but after the period';
        $next = $end + 1;
        $t->assert($test_name, $job->inform($this->numbers($next, $logins, $limit), $next, $msg), 1);
        $test_name = '... and another event at once';
        $t->assert($test_name, $job->inform($this->numbers($next, msg_id::STATUS_FATAL_ERRORS, 1), $next, $msg), 1);
        $test_name = 'without a problem';
        $t->assert_msg($test_name, $msg);

        $t->subheader($ts . 'closed database');
        $test_name = 'a database that cannot be opened is sent without a query';
        $t->assert($test_name, $job->execute_without_db(msg_id::STATUS_DB_CLOSED, $msg), 1);
        $test_name = '... and named in the subject';
        $t->assert_text_contains($test_name, end($snd->subjects), 'databases that cannot be opened');
        $test_name = '... but not again with the next run';
        $t->assert($test_name, $job->execute_without_db(msg_id::STATUS_DB_CLOSED, $msg), 0);
        // negative: e.g. a dev pod without the address of an admin
        $test_name = 'without a receiver neither a check nor a mail';
        $job_off = new job_critical_check($snd, '', $state_file);
        $t->assert($test_name, $job_off->execute($msg), 0);
        $t->assert($test_name, $job_off->execute_without_db(msg_id::STATUS_CHECKS_FAILED, $msg), 0);
        $t->assert($test_name, count($snd->subjects), 4);

        $t->subheader($ts . 'mail server');
        // negative: e.g. a dev pod whose .env has still the smtp host of .env.example
        $test_name = 'without a mail server neither a check nor a mail';
        $snd->server = false;
        $t->assert($test_name, $job->execute($msg), 0);
        $t->assert($test_name, $job->execute_without_db(msg_id::STATUS_CHECKS_FAILED, $msg), 0);
        $t->assert($test_name, count($snd->subjects), 4);
        $test_name = '... and no error';
        $t->assert_msg($test_name, $msg);
        $test_name = '... which the job runner names';
        $t->assert_true($test_name, $job->is_server_missing());
        $test_name = '... but not if the admin wants no mail';
        $t->assert_false($test_name, $job_off->is_server_missing());
        $test_name = '... and not with a mail server';
        $snd->server = true;
        $t->assert_false($test_name, $job->is_server_missing());
        $test_name = '... with which the same event is sent';
        $t->assert($test_name, $job->execute_without_db(msg_id::STATUS_CHECKS_FAILED, $msg), 1);
        $env_line = ENV_SIGNUP_MAIL_HOST . '=smtp.' . mail_sender::HOST_PLACEHOLDER;
        $test_name = 'the smtp host of .env.example is a placeholder';
        $t->assert_text_contains($test_name, (string)file_get_contents(test_files::ENV_EXAMPLE), $env_line);
        $t->assert_true($test_name, mail_sender::is_placeholder('smtp.' . mail_sender::HOST_PLACEHOLDER . '.tld'));
        $test_name = '... but not a real host';
        $t->assert_false($test_name, mail_sender::is_placeholder('smtp.example.com'));
        $test_name = '... and not the local sendmail';
        $t->assert_false($test_name, mail_sender::is_placeholder(''));
        unlink($state_file);
    }

    /**
     * a mail at critical events that cannot be sent and a state that cannot be saved
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function run_failed_mail(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'failed mail');
        $msg = new user_message($t->usr1);
        $state_file = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        $snd = new test_mail_sender();
        $snd->accepted = false;
        $job = new job_critical_check($snd, self::MAIL_TO, $state_file);
        $now = strtotime(self::TIME_REPORT);
        $fatal = msg_id::STATUS_FATAL_ERRORS;
        $test_name = 'a mail that the mail server refuses is not counted';
        $t->assert($test_name, $job->inform($this->numbers($now, $fatal, 1), $now, $msg), 0);
        $test_name = '... but reported with its text, so that no finding is lost';
        $t->assert_text_contains($test_name, $msg->all_message_text(), 'fatal errors: 1');
        $msg->reset();
        $snd->accepted = true;
        $test_name = '... and not tried again within an hour';
        $retry = $now + job_mail::RETRY_SEC;
        $t->assert($test_name, $job->inform($this->numbers($retry - 1, $fatal, 1), $retry - 1, $msg), 0);
        $test_name = '... but after an hour';
        $t->assert($test_name, $job->inform($this->numbers($retry, $fatal, 1), $retry, $msg), 1);

        // a path below a file can never be written, also not by root, because the file is no directory
        $blocked_file = $state_file . DIRECTORY_SEPARATOR . self::FILE_PREFIX;
        $job = new job_critical_check($snd, self::MAIL_TO, $blocked_file);
        $pod_num = $this->numbers($now, $fatal, 1);
        // the php warning of the failed write is expected
        $level = error_reporting(E_ALL & ~E_WARNING);
        $test_name = 'a state file that cannot be written is reported';
        $t->assert_log_err($test_name, fn() => $job->inform($pod_num, $now, $msg), $blocked_file, $msg);
        error_reporting($level);
        $msg->reset();
        $test_name = '... and sends no mail, because each run would send it again';
        $t->assert($test_name, count($snd->subjects), 2);
        unlink($state_file);
    }

    /**
     * the whitelists that have been switched on and the log entries that have not been written
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function run_switches(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'whitelist');
        $now = time();
        $file = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        file_put_contents($file, '{"user_whitelist_active":false,"ip_whitelist_active":false}');
        $test_name = 'no whitelist is switched on';
        $t->assert($test_name, server_guard::whitelists_switched_on($now - self::PERIOD_SEC, $file), 0);
        file_put_contents($file, '{"user_whitelist_active":false,"ip_whitelist_active":true}');
        $test_name = 'one whitelist is switched on';
        $t->assert($test_name, server_guard::whitelists_switched_on($now - self::PERIOD_SEC, $file), 1);
        // negative: the admin has been informed, when it has been switched on
        $test_name = '... but not within the period';
        $t->assert($test_name, server_guard::whitelists_switched_on($now + self::PERIOD_SEC, $file), 0);
        unlink($file);
        $test_name = 'a pod without the file has no whitelist';
        $t->assert($test_name, server_guard::whitelists_switched_on($now - self::PERIOD_SEC, $file), 0);

        $t->subheader($ts . 'log entries not written');
        $state = [text_log::THROTTLE_START => $now, text_log::THROTTLE_COUNT => text_log::INSERT_LIMIT];
        file_put_contents($file, json_encode($state));
        $test_name = 'all entries up to the insert limit are written';
        $t->assert($test_name, \sys_log_suppressed($now, $file), 0);
        $state[text_log::THROTTLE_COUNT] = text_log::INSERT_LIMIT + 7;
        file_put_contents($file, json_encode($state));
        $test_name = '... but not the entries above the limit';
        $t->assert($test_name, \sys_log_suppressed($now, $file), 7);
        $test_name = '... which are not counted for a later period';
        $t->assert($test_name, \sys_log_suppressed($now + 1, $file), 0);
        file_put_contents($file, 'not a json');
        $test_name = 'a broken state file counts nothing';
        $t->assert($test_name, \sys_log_suppressed(0, $file), 0);
        unlink($file);
    }

    /**
     * count the requests of the access log of the web server
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function run_access_log(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'hour of a request');
        $hour = strtotime(self::LOG_HOUR_START);
        $test_name = 'the hour of a request in UTC';
        $t->assert($test_name, access_log::hour_of($this->line(self::LOG_HOUR), 0), $hour);
        $test_name = '... and in the time zone of the web server';
        $t->assert($test_name, access_log::hour_of($this->line(self::LOG_HOUR_ZONE), 0), $hour);
        $test_name = '... also if the zone differs by half an hour';
        $half = $hour + access_log::SECONDS_PER_HOUR / 2;
        $t->assert($test_name, access_log::hour_of($this->line(self::LOG_HOUR_HALF_ZONE), 0), $half);
        $test_name = 'a line without time is counted in the hour of the run';
        $t->assert($test_name, access_log::hour_of(self::MEMORY_TEXT, $hour + 1), $hour);

        $t->subheader($ts . 'requests per hour');
        $msg = new user_message($t->usr1);
        $log = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        $state = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        file_put_contents($log, $this->line(self::LOG_HOUR));
        $test_name = 'the first run only remembers the end of the log';
        $t->assert($test_name, new access_log($log, $state)->count_new($hour, $msg), []);
        $test_name = 'the next run counts the new lines';
        file_put_contents($log, $this->line(self::LOG_HOUR) . $this->line(self::LOG_HOUR_ZONE), FILE_APPEND);
        $t->assert($test_name, new access_log($log, $state)->count_new($hour, $msg), [$hour => 2]);
        $test_name = '... but not a line that is still being written';
        $line = $this->line(self::LOG_HOUR);
        file_put_contents($log, substr($line, 0, 10), FILE_APPEND);
        $t->assert($test_name, new access_log($log, $state)->count_new($hour, $msg), []);
        $test_name = '... which is counted as soon as it is complete, together with the next hour';
        $next = $hour + access_log::SECONDS_PER_HOUR;
        file_put_contents($log, substr($line, 10) . $this->line(self::LOG_HOUR_NEXT), FILE_APPEND);
        $t->assert($test_name, new access_log($log, $state)->count_new($next, $msg), [$hour => 3, $next => 1]);
        // logrotate renames the log, so the last lines are in the renamed file
        $test_name = 'the lines before and after a rotation are counted';
        file_put_contents($log, $this->line(self::LOG_HOUR_NEXT), FILE_APPEND);
        rename($log, $log . access_log::ROTATED_EXT);
        file_put_contents($log, $this->line(self::LOG_HOUR_NEXT));
        $t->assert($test_name, new access_log($log, $state)->count_new($next, $msg), [$next => 3]);
        $test_name = 'a log that has been emptied is read from the start';
        file_put_contents($log, "\n");
        $t->assert($test_name, new access_log($log, $state)->count_new($next, $msg), [$next => 4]);
        $test_name = 'without a problem';
        $t->assert_msg($test_name, $msg);
        unlink($log);
        unlink($log . access_log::ROTATED_EXT);
        unlink($state);
    }

    /**
     * high and unusual traffic
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function run_traffic(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'limit of the requests per hour');
        $day = access_log::SECONDS_PER_DAY;
        $hour = strtotime(self::LOG_HOUR_START);
        $max = def::FALLBACK_WARNING_REQUESTS;
        $min = def::FALLBACK_WARNING_REQUESTS_MIN;
        $factor = def::FALLBACK_WARNING_REQUESTS_FACTOR;
        $test_name = 'a new pod without an average has only the limit for high traffic';
        $t->assert($test_name, $this->traffic_log($t, [], $hour)->limit($hour), $max);
        $test_name = '... also after days without any request';
        $t->assert($test_name, $this->traffic_log($t, [], $hour - 3 * $day)->limit($hour), $max);
        $test_name = 'the traffic is unusual above a multiple of the average of the same hour';
        $hours = [$hour - $day => $min, $hour - 2 * $day => 3 * $min];
        $t->assert($test_name, $this->traffic_log($t, $hours, $hour - 2 * $day)->limit($hour), 2 * $min * $factor);
        $test_name = '... including the days without a request';
        $t->assert($test_name, $this->traffic_log($t, $hours, $hour - 4 * $day)->limit($hour), $min * $factor);
        $test_name = '... but not of another hour';
        $other = $hour - access_log::SECONDS_PER_HOUR;
        $t->assert($test_name, $this->traffic_log($t, $hours, $hour - 2 * $day)->limit($other), $max);
        $test_name = 'few requests are never unusual';
        $t->assert($test_name, $this->traffic_log($t, [$hour - $day => 1], $hour - $day)->limit($hour), $min);
        $test_name = 'the limit for high traffic is never exceeded';
        $t->assert($test_name, $this->traffic_log($t, [$hour - $day => $max], $hour - $day)->limit($hour), $max);
        $test_name = 'only the last days of the config are used';
        $old = $hour - (def::FALLBACK_WARNING_REQUESTS_DAYS + 1) * $day;
        $t->assert($test_name, $this->traffic_log($t, [$old => $min], $old)->limit($hour), $max);

        $t->subheader($ts . 'requests of the check');
        $msg = new user_message($t->usr1);
        $job = new job_critical_check(new test_mail_sender(), self::MAIL_TO);
        $log = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        $state = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        new access_log($log, $state)->count_new($hour, $msg);
        file_put_contents($log, $this->line(self::LOG_HOUR));
        $test_name = 'the requests of the hour are compared with the limit';
        $pod_num = $this->numbers($hour);
        $job->add_requests($pod_num, new access_log($log, $state), $hour, $msg);
        $t->assert($test_name, $pod_num->text(false), "web server requests in this hour: 1 (limit $max)\n");
        unlink($log);
        unlink($state);
        // negative: without the right to read the log, which the daily report shows
        $test_name = 'a log that cannot be read adds no number';
        $pod_num = $this->numbers($hour);
        $job->add_requests($pod_num, new access_log($log, $state), $hour, $msg);
        $t->assert($test_name, $pod_num->text(false), '');
        $test_name = '... and is reported by the daily report';
        $t->assert_false($test_name, new access_log($log, $state)->is_readable());
    }

    /**
     * @param int $now the unix time of the check
     * @param msg_id|null $id the text of a number to add
     * @param int $number the number to add
     * @return pod_numbers the numbers of the last hours that are checked for critical events
     */
    private function numbers(int $now, ?msg_id $id = null, int $number = 0): pod_numbers
    {
        $pod_num = new pod_numbers($now - self::PERIOD_SEC, $now);
        if ($id !== null) {
            $pod_num->add($id, $number);
        }
        return $pod_num;
    }

    /**
     * @param pod_numbers $pod_num the numbers of the pod
     * @return array the text ids of the findings as text, because assert compares no enums
     */
    private function finding_ids(pod_numbers $pod_num): array
    {
        return array_map(fn(msg_id $id) => $id->value, $pod_num->findings());
    }

    /**
     * @param test_cleanup $t the test environment
     * @param int $hour the hour of the day for the daily status report
     * @return config_numbers a config with only this setting
     */
    private function config_hour(test_cleanup $t, int $hour): config_numbers
    {
        $yml_arr = [words::SYS_CONF_VALUE => $hour];
        foreach (array_reverse(config_numbers::REPORT_HOUR_NAMES) as $name) {
            $yml_arr = [$name => $yml_arr];
        }
        $cfg_hour = new test_values($t)->config_empty();
        $cfg_hour->set_yaml($yml_arr);
        return $cfg_hour;
    }

    /**
     * @param string $time the time of the request as written by apache
     * @return string a line of the access log
     */
    private function line(string $time): string
    {
        return sprintf(self::LOG_LINE, $time);
    }

    /**
     * @param test_cleanup $t the test environment
     * @param array $hours the requests per hour of the last days by the unix time of the start of the hour
     * @param int $start the unix time from which the requests have been counted
     * @return access_log a log without a new line, but with the given requests of the last days
     */
    private function traffic_log(test_cleanup $t, array $hours, int $start): access_log
    {
        $log = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        $state_file = tempnam(sys_get_temp_dir(), self::FILE_PREFIX);
        $state = [
            access_log::STATE_FILE_ID => fileinode($log),
            access_log::STATE_POSITION => 0,
            access_log::STATE_START => $start,
            access_log::STATE_HOURS => $hours
        ];
        file_put_contents($state_file, json_encode($state));
        $acc_log = new access_log($log, $state_file);
        $acc_log->count_new(strtotime(self::LOG_HOUR_START), new user_message($t->usr1)); // no line, so no problem
        unlink($log);
        unlink($state_file);
        return $acc_log;
    }

}
