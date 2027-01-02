<?php

/*

    test/utils/test_mail_sender.php - keep the mails of a test instead of sending them
    -------------------------------

    $snd is the suggested var name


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

include_once paths::SHARED_HELPER . 'mail_sender.php';
include_once paths::SHARED_HELPER . 'Message.php';

use Zukunft\ZukunftCom\main\php\shared\helper\mail_sender;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;

class test_mail_sender extends mail_sender
{

    // the subject of each mail that a job has tried to send
    public array $subjects = [];
    // false to test what a job does if the mail server refuses the mail
    public bool $accepted = true;
    // false to test a pod whose smtp host is a placeholder; not read from the .env, which differs between the pods
    public bool $server = true;

    /**
     * @return bool true if the job should see a mail server
     */
    function has_server(): bool
    {
        return $this->server;
    }

    /**
     * @param string $to the email address of the receiver
     * @param string $subject the subject to keep
     * @param string $body the text of the mail
     * @param Message $msg not used, because the job reports a refused mail
     * @return bool true if the mail should be seen as accepted by the mail server
     */
    function send(string $to, string $subject, string $body, Message $msg): bool
    {
        $this->subjects[] = $subject;
        return $this->accepted;
    }

}
