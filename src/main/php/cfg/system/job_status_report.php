<?php

/*

    model/system/job_status_report.php - the daily status report to the admin
    ----------------------------------

    $job_rep is the suggested var name

    once per day the job checks the consistency of the database and sends the result together with
    the numbers of the errors, jobs, requests and the used space to the ADMIN_MAIL of the .env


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

namespace Zukunft\ZukunftCom\main\php\cfg\system;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'db_check.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_SYSTEM . 'access_log.php';
include_once paths::MODEL_SYSTEM . 'job_mail.php';
include_once paths::MODEL_SYSTEM . 'pod_numbers.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SERVICE . 'config.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'job_types.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\db_check;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use DateTime;

class job_status_report extends job_mail
{

    /*
     * const
     */

    // the period in seconds of the first report of a pod
    const int FIRST_PERIOD_SEC = 86400;


    /*
     * interface
     */

    /**
     * @return string the code id of the job type this handler executes
     */
    function type_code_id(): string
    {
        return job_types::STATUS_REPORT;
    }

    /**
     * send the status report if it is due
     * @param user_message $msg to report a failed check and a report that could not be sent
     * @return int the number of reports that have been sent
     */
    function execute(user_message $msg): int
    {
        global $cfg;
        global $db_con;
        $result = 0;
        $now = time();
        $conf = new config();
        $last_report = 0;
        $is_due = false;
        if ($this->can_send()) {
            $last_report = self::config_time(config::LAST_STATUS_REPORT, $msg);
            $last_try = self::config_time(config::LAST_REPORT_TRY, $msg);
            $is_due = self::is_due($last_report, $last_try, $cfg->report_hour(), $now);
        }
        // the try is saved before the work, so that also a report that breaks is not tried again with every run
        if ($is_due and $conf->set(config::LAST_REPORT_TRY, gmdate(DATE_ATOM, $now), $db_con, $msg)) {
            $pod_num = new pod_numbers(self::since($last_report, $now), $now);
            $db_version = (string)$conf->get_db(config::VERSION_DB, $db_con, $msg);
            $this->add_checks($pod_num, $db_version, $msg);
            $pod_num->load_server();
            if ($this->send(msg_id::STATUS_REPORT_SUBJECT, $pod_num, $msg, self::version_text($db_version))) {
                $conf->set(config::LAST_STATUS_REPORT, gmdate(DATE_ATOM, $now), $db_con, $msg);
                $result = 1;
            }
        }
        return $result;
    }


    /*
     * time
     */

    /**
     * public, because it is unit tested
     * @param int $last_report the unix time of the last report that has been sent, zero if there is none
     * @param int $last_try the unix time of the last try to send a report, zero if there is none
     * @param int $hour the hour of the day from which the report is sent
     * @param int $now the unix time of the check
     * @return bool true if no report has been sent since the last time planned and the last try is an hour ago
     */
    static function is_due(int $last_report, int $last_try, int $hour, int $now): bool
    {
        $planned = new DateTime()->setTimestamp($now)->setTime($hour, 0);
        if ($planned->getTimestamp() > $now) {
            $planned->modify('-1 day');
        }
        return ($last_report < $planned->getTimestamp() and $now - $last_try >= self::RETRY_SEC);
    }

    /**
     * @param string $code_id the config row with a time e.g. config::LAST_STATUS_REPORT
     * @param user_message $msg to report a failed read
     * @return int the unix time or zero if the time has never been set
     */
    private static function config_time(string $code_id, user_message $msg): int
    {
        global $db_con;
        return (int)strtotime((string)new config()->get_db($code_id, $db_con, $msg));
    }

    /**
     * @param int $last_report the unix time of the last report that has been sent, zero if there is none
     * @param int $now the unix time of the report
     * @return int the unix time from which the events are part of the report
     */
    private static function since(int $last_report, int $now): int
    {
        $result = $last_report;
        if ($result == 0) {
            $result = $now - self::FIRST_PERIOD_SEC;
        }
        return $result;
    }


    /*
     * internal
     */

    /**
     * add the numbers of the database and the result of the consistency check
     * a failed check is a number of the report, because it may be the reason of the other numbers
     *
     * @param pod_numbers $pod_num to which the numbers are added
     * @param string $db_version the version of the database
     * @param user_message $msg to report the reason of a failed check
     */
    private function add_checks(pod_numbers $pod_num, string $db_version, user_message $msg): void
    {
        global $db_con;
        $failed = 0;
        $repaired = 0;
        $chk_msg = new user_message($msg->usr); // a buffer for the result of the check only, merged below
        // the check writes the code links of the program, so only to a database of the same version
        if ($db_version == def::PRG_VERSION) {
            $repaired = new db_check()->consistency_check($db_con, $chk_msg);
        }
        if ($db_version != def::PRG_VERSION or !$chk_msg->is_ok()) {
            $failed++;
        }
        $msg->merge($chk_msg);
        if (!$pod_num->load(pod_numbers::REPORT, $msg)) {
            $failed++;
        }
        $pod_num->add(msg_id::STATUS_CHECKS_FAILED, $failed);
        $pod_num->add(msg_id::STATUS_REPAIRED_ROWS, $repaired);
        // without this right the check for critical events sees no unusual traffic
        $pod_num->add(msg_id::STATUS_ACCESS_LOG_CLOSED, (int)!access_log::of_config()->is_readable());
    }

    /**
     * @param string $db_version the version of the database
     * @return string the line of the report with the versions
     */
    private static function version_text(string $db_version): string
    {
        global $mtr;
        $vars = [msg_id::VAR_VALUE => SYSTEM_CODE_VERSION, msg_id::VAR_VALUE_CHK => $db_version];
        return new library()->msg_var_text([[msg_id::STATUS_MAIL_VERSION, $vars]], $mtr);
    }

}
