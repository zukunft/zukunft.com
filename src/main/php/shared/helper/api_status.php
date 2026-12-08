<?php

/*

    shared/helper/api_status.php - the status lines of a slow api call or pdf before its answer
    ----------------------------

    $sts is the suggested var name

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

    Copyright (c) 1995-2024 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\shared\helper;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

/**
 * an api call that has no answer after the response time target of config.yaml sends a status line with the
 * step that runs and the seconds so far, and again after each further target period until the answer, so that
 * the client can show the user what the call does; a status line is one json object in one line without data,
 * and only a client that asks for them by the header api::STATUS_HEADER gets them, so that every other client
 * gets the same answer as before; a fast call sends none; the status lines end with the answer (controller::send_answer),
 * because a status line behind the answer makes it unreadable; shared, because the backend sends them for an api call
 * and the html frontend for the pdf of the calculator editor
 */
class api_status
{

    /*
     * object vars
     */

    // the start of the request, from which the seconds of a status line count
    private float $start;
    // the seconds without a status line after which the next is sent; 0 or less for no status line
    private float $after_sec;
    // the time of the last status line or the start, so that a status line is sent only once per period
    private float $last;
    // the output buffers of the request itself e.g. of the php config, so that a collected answer gets no status line
    private int $ob_level;
    // the http headers of the answer, which are sent with the first status line
    private array $headers;


    /*
     * construct and map
     */

    /**
     * @param float $start the start of the request e.g. $sys->start_time
     * @param float $after_sec the response time target of config.yaml e.g. 1 for a status line after each second
     * @param array $headers the http headers of the answer e.g. the pdf type and its file name for the pdf
     */
    function __construct(float $start, float $after_sec, array $headers = api::ANSWER_HEADERS)
    {
        $this->start = $start;
        $this->after_sec = $after_sec;
        $this->last = $start;
        $this->ob_level = ob_get_level();
        $this->headers = $headers;
    }


    /*
     * info
     */

    /**
     * @param array $server the server vars of the request e.g. $_SERVER, read once by the api bootstrap
     * @return bool true if the client has asked for the status lines of a slow call
     */
    static function requested(array $server): bool
    {
        return ($server[api::STATUS_SERVER_KEY] ?? '') === api::STATUS_REQUESTED;
    }


    /*
     * send
     */

    /**
     * @param string $step the step that runs e.g. the system time type db_read
     * @param float $now the microtime now
     * @return string the status line if the last line or the start is at least one period ago, else an empty string
     */
    function line(string $step, float $now): string
    {
        $result = '';
        if ($this->after_sec > 0 and $now - $this->last >= $this->after_sec) {
            $this->last = $now;
            $status = [
                json_fields::API_STATUS_STEP => $step,
                json_fields::API_STATUS_SEC => (int)round($now - $this->start)
            ];
            $result = json_encode([json_fields::API_STATUS => $status]) . "\n";
        }
        return $result;
    }

    /**
     * send the status line of the step at once if it is due, but never within a collected answer, which it
     * would change
     *
     * @param string $step the step that runs e.g. the system time type db_read
     * @return void
     */
    function send(string $step): void
    {
        if (ob_get_level() <= $this->ob_level) {
            $line = $this->line($step, microtime(true));
            if ($line != '') {
                // the headers of the answer must be sent with the first status line
                if (!headers_sent()) {
                    foreach ([...$this->headers, api::HEADER_NO_BUFFERING] as $header) {
                        header($header);
                    }
                }
                while (ob_get_level() > 0) {
                    ob_end_flush();
                }
                $this->ob_level = 0;
                echo $line;
                flush();
            }
        }
    }

}
