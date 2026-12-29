<?php

/*

    model/system/job_critical_check.php - send a mail to the admin at critical events
    -----------------------------------

    $job_crt is the suggested var name

    the job runs with every start of the job runner, so about once per minute, and sends one mail per event
    and period to the ADMIN_MAIL of the .env; the time of the last mail per event is kept in a file,
    so that the check also works without the database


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

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_HELPER . 'server_guard.php';
include_once paths::MODEL_SYSTEM . 'access_log.php';
include_once paths::MODEL_SYSTEM . 'job_mail.php';
include_once paths::MODEL_SYSTEM . 'pod_numbers.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'mail_sender.php';
include_once paths::SHARED_TYPES . 'job_types.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\helper\server_guard;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\mail_sender;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;

class job_critical_check extends job_mail
{

    /*
     * const
     */

    // the config.yaml names of the hours that are checked and until the same event is sent again
    const array PERIOD_NAMES = [words::HOUR, words::PERIOD, words::WARNING, words::EMAIL, words::POD];

    // the name of the time of the last mail that could not be sent in the state file;
    // the other names of the state are the text ids of the events with the time of their last mail
    const string STATE_FAILED = 'failed';


    /*
     * construct
     */

    /**
     * @param mail_sender $mail to send the mail, given so that no test sends a mail
     * @param string $to the email address of the admin, empty if the pod should not send any status mail
     * @param string $state_file the json file with the time of the last mail per event, given for the unit test
     */
    function __construct(
        mail_sender             $mail = new mail_sender(),
        string                  $to = ADMIN_MAIL,
        private readonly string $state_file = files::CRITICAL_MAILS
    )
    {
        parent::__construct($mail, $to);
    }


    /*
     * interface
     */

    /**
     * @return string the code id of the job type this handler executes
     */
    function type_code_id(): string
    {
        return job_types::CRITICAL_CHECK;
    }

    /**
     * check the pod and send a mail if there is an event without a mail in this period
     * @param user_message $msg to report a failed check and a mail that could not be sent
     * @return int the number of mails that have been sent
     */
    function execute(user_message $msg): int
    {
        $result = 0;
        if ($this->can_send()) {
            $now = time();
            $pod_num = new pod_numbers($now - self::period(), $now);
            $pod_num->load(pod_numbers::CRITICAL, $msg);
            $pod_num->load_server();
            $this->add_switches($pod_num);
            $this->add_requests($pod_num, access_log::of_config(), $now, $msg);
            $result = $this->inform($pod_num, $now, $msg);
        }
        return $result;
    }

    /**
     * send the mail that the program cannot use the database, so without the numbers of the database
     * @param msg_id $reason the event e.g. msg_id::STATUS_DB_CLOSED
     * @param user_message $msg to report a mail that could not be sent
     * @return int the number of mails that have been sent
     */
    function execute_without_db(msg_id $reason, user_message $msg): int
    {
        $result = 0;
        if ($this->can_send()) {
            $now = time();
            $pod_num = new pod_numbers($now - self::period(), $now);
            $pod_num->add($reason, 1);
            $pod_num->load_server();
            $result = $this->inform($pod_num, $now, $msg);
        }
        return $result;
    }


    /*
     * check
     */

    /**
     * @return int the seconds that are checked and until the same event is sent again
     */
    private static function period(): int
    {
        $hours = pod_numbers::setting(self::PERIOD_NAMES, def::FALLBACK_WARNING_HOURS);
        return (int)($hours * access_log::SECONDS_PER_HOUR);
    }

    /**
     * add the whitelists and the setup if switched on within the period and the errors that are not in the log
     * @param pod_numbers $pod_num to which the numbers are added
     */
    private function add_switches(pod_numbers $pod_num): void
    {
        $pod_num->add(msg_id::STATUS_WHITELISTS_ON, server_guard::whitelists_switched_on($pod_num->since));
        $setup_on = (getenv(ENV_DB_SETUP) == ENV_DB_SETUP_ON and is_file(ENV_FILE_PATH) and filemtime(ENV_FILE_PATH) >= $pod_num->since);
        $pod_num->add(msg_id::STATUS_DB_SETUP_ON, (int)$setup_on);
        $pod_num->add(msg_id::STATUS_LOG_SUPPRESSED, sys_log_suppressed($pod_num->since));
    }

    /**
     * add the requests of the hour with the highest traffic compared to its limit
     * without the right to read the log nothing is added, which is part of the status report
     *
     * public, because it is unit tested
     * @param pod_numbers $pod_num to which the number is added
     * @param access_log $acc_log the log of the web server
     * @param int $now the unix time of the check
     * @param user_message $msg to report that the position in the log cannot be saved
     */
    function add_requests(pod_numbers $pod_num, access_log $acc_log, int $now, user_message $msg): void
    {
        if ($acc_log->is_readable()) {
            $use = 0;
            // more than one hour e.g. in the first minute of an hour
            foreach ($acc_log->count_new($now, $msg) as $hour => $requests) {
                $limit = $acc_log->limit($hour);
                if ($limit > 0 and $requests / $limit > $use) {
                    $use = $requests / $limit;
                    $pod_num->add_with_limit(msg_id::STATUS_HOUR_REQUESTS, $requests, $limit);
                }
            }
        }
    }


    /*
     * send
     */

    /**
     * send all findings, if at least one of them has not been sent within the period
     *
     * public, because it is unit tested
     * @param pod_numbers $pod_num the numbers of the pod
     * @param int $now the unix time of the check
     * @param user_message $msg to report a mail that could not be sent
     * @return int the number of mails that have been sent
     */
    function inform(pod_numbers $pod_num, int $now, user_message $msg): int
    {
        $result = 0;
        $old = cache_state($this->state_file);
        if ($this->is_due($pod_num, $old, $now)) {
            $new = $old;
            foreach ($pod_num->findings() as $id) {
                $new[$id->value] = $now;
            }
            // saved before the mail, because without the time of the last mail each run would send a mail
            if (save_cache_state($this->state_file, $new, $msg)) {
                if ($this->send(msg_id::STATUS_CRITICAL_SUBJECT, $pod_num, $msg)) {
                    $result = 1;
                } else {
                    $old[self::STATE_FAILED] = $now;
                    save_cache_state($this->state_file, $old, $msg);
                }
            }
        }
        return $result;
    }

    /**
     * @param pod_numbers $pod_num the numbers of the pod
     * @param array $state the time of the last mail per event
     * @param int $now the unix time of the check
     * @return bool true if a finding has not been sent within the period and the last failed mail is an hour ago
     */
    private function is_due(pod_numbers $pod_num, array $state, int $now): bool
    {
        $result = false;
        $period = self::period();
        foreach ($pod_num->findings() as $id) {
            if ($now - ($state[$id->value] ?? 0) >= $period) {
                $result = true;
            }
        }
        return ($result and $now - ($state[self::STATE_FAILED] ?? 0) >= self::RETRY_SEC);
    }

}
