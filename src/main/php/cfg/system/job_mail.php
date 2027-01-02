<?php

/*

    model/system/job_mail.php - the parent of the backend jobs that send the numbers of the pod to the admin
    -------------------------

    $job_mail is the suggested var name

    the mail contains only numbers and the link to the admin dashboard, but no user name, email or ip address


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

include_once paths::MODEL_SYSTEM . 'job_exe.php';
include_once paths::MODEL_SYSTEM . 'pod_numbers.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'mail_sender.php';

use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\mail_sender;
use Zukunft\ZukunftCom\main\php\shared\library;

abstract class job_mail implements job_exe
{

    /*
     * const
     */

    // the seconds until a mail that could not be sent is tried again
    const int RETRY_SEC = 3600;


    /*
     * construct
     */

    /**
     * @param mail_sender $mail to send the mail, given so that no test sends a mail
     * @param string $to the email address of the admin, empty if the pod should not send any status mail
     */
    function __construct(
        private readonly mail_sender $mail = new mail_sender(),
        private readonly string      $to = ADMIN_MAIL
    )
    {
    }


    /*
     * info
     */

    /**
     * @return bool true if the admin of the pod has an email address and the pod has a mail server
     */
    protected function can_send(): bool
    {
        return ($this->to != '' and $this->mail->has_server());
    }

    /**
     * @return bool true if the admin should get the mails, but the pod has no mail server
     */
    function is_server_missing(): bool
    {
        return ($this->to != '' and !$this->mail->has_server());
    }


    /*
     * send
     */

    /**
     * send the numbers of the pod to the admin
     *
     * @param msg_id $subject_id the kind of the mail e.g. msg_id::STATUS_REPORT_SUBJECT
     * @param pod_numbers $pod_num the numbers of the pod
     * @param user_message $msg to report a mail that could not be sent with its text, so that e.g. the number of the
     *                          repaired rows is not lost
     * @param string $version_txt the program and the database version or empty if they are not part of the mail
     * @return bool true if the mail server has accepted the mail
     */
    protected function send(
        msg_id       $subject_id,
        pod_numbers  $pod_num,
        user_message $msg,
        string       $version_txt = ''
    ): bool
    {
        $body = $this->body($pod_num, $version_txt);
        $result = $this->mail->send($this->to, $this->subject($subject_id, $pod_num), $body, $msg);
        if (!$result) {
            $msg->add(msg_id::STATUS_MAIL_NOT_SENT, [msg_id::VAR_SUMMARY => $body]);
        }
        return $result;
    }

    /**
     * public, because it is unit tested
     * @param msg_id $subject_id the kind of the mail
     * @param pod_numbers $pod_num the numbers of the pod
     * @return string the pod, the kind of the mail and what needs to be checked
     */
    function subject(msg_id $subject_id, pod_numbers $pod_num): string
    {
        global $mtr;
        $parts = [POD_NAME, $mtr->txt($subject_id), $pod_num->summary()];
        return implode(def_shared::FALLBACK_TITLE_SEPARATOR, $parts);
    }

    /**
     * public, because it is unit tested
     * @param pod_numbers $pod_num the numbers of the pod
     * @param string $version_txt the program and the database version or empty if they are not part of the mail
     * @return string the text of the mail with the findings before the other numbers
     */
    function body(pod_numbers $pod_num, string $version_txt = ''): string
    {
        global $mtr;
        $vars = [
            msg_id::VAR_POD_NAME => POD_NAME,
            msg_id::VAR_TYPE => (string)getenv(ENVIRONMENT),
            msg_id::VAR_TIME => date(DATE_ATOM, $pod_num->since)
        ];
        $result = new library()->msg_var_text([[msg_id::STATUS_MAIL_TITLE, $vars]], $mtr) . PHP_EOL;
        if ($version_txt != '') {
            $result .= $version_txt . PHP_EOL;
        }
        $findings = $pod_num->text(true);
        if ($findings != '') {
            $result .= PHP_EOL . $mtr->txt(msg_id::STATUS_MAIL_CHECK) . PHP_EOL . $findings;
        }
        $others = $pod_num->text(false);
        if ($others != '') {
            $result .= PHP_EOL . $others;
        }
        // by the code id, which is the same on every pod and known without the database
        $result .= PHP_EOL . api::URL_DEV . views::ADMIN_MAIN . PHP_EOL;
        return $result;
    }

}
