<?php

/*

    model/system/access_log.php - count the requests per hour in the access log of the web server
    ---------------------------

    $acc_log is the suggested var name

    the access log has all requests, also the pages of the cache and the requests refused by the web server,
    whereas the user log has only the api requests and sums them per session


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
include_once paths::MODEL_SYSTEM . 'pod_numbers.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'words.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use DateTime;

class access_log
{

    /*
     * const
     */

    // the config.yaml names of the path of the log and of the limits
    const array REQUEST_NAMES = [words::REQUESTS, words::WARNING, words::EMAIL, words::POD];
    const array PATH_NAMES = [words::PATH, ...self::REQUEST_NAMES];
    const array MAX_NAMES = [words::MAX, ...self::REQUEST_NAMES];
    const array FACTOR_NAMES = [words::FACTOR, ...self::REQUEST_NAMES];
    const array MIN_NAMES = [words::MIN, ...self::REQUEST_NAMES];
    // without "days", because the import saves this name as the word "day" with the plural "days"
    const array DAYS_NAMES = [words::PERIOD, ...self::REQUEST_NAMES];

    // the names of the state: the file and the position up to which the lines are counted,
    // the time of the first run and the requests per hour by the unix time of the start of the hour
    const string STATE_FILE_ID = 'inode';
    const string STATE_POSITION = 'position';
    const string STATE_START = 'start';
    const string STATE_HOURS = 'hours';

    // the name extension of the log before the last rotation
    const string ROTATED_EXT = '.1';
    // the hour and the time zone of a line e.g. of '1.2.3.4 - - [25/Dec/2026:10:26:01 +0100] "GET / HTTP/1.1" 200'
    const string TIME_PATTERN = '/\[(\d{2}\/\w{3}\/\d{4}:\d{2}):\d{2}:\d{2} ([+-]\d{4})]/';
    const string TIME_FORMAT = '!d/M/Y:H O';
    const int SECONDS_PER_HOUR = 3600;
    const int SECONDS_PER_DAY = 86400;


    /*
     * object vars
     */

    // the requests per hour of the last days and the time from which they are counted
    private array $hours = [];
    private int $start = 0;


    /*
     * construct
     */

    /**
     * @param string $path the access log of the web server
     * @param string $state_file the json file with the counted requests, given for the unit test
     */
    function __construct(
        private readonly string $path,
        private readonly string $state_file = files::ACCESS_LOG_COUNTS
    )
    {
    }

    /**
     * @return access_log the log of the config, because each web server has its own path
     */
    static function of_config(): access_log
    {
        global $cfg;
        $path = $cfg?->get_by_names(self::PATH_NAMES)?->get_value();
        if (!is_string($path) or $path == '') {
            $path = def::FALLBACK_ACCESS_LOG;
        }
        return new access_log($path);
    }


    /*
     * info
     */

    /**
     * @return bool true if the user of this process has the right to read the log
     */
    function is_readable(): bool
    {
        return is_readable($this->path);
    }

    /**
     * the limit for high traffic or the lower limit for unusual traffic
     * @param int $hour the unix time of the start of the hour
     * @return float the traffic of the hour should be checked from this number of requests on
     */
    function limit(int $hour): float
    {
        $result = pod_numbers::setting(self::MAX_NAMES, def::FALLBACK_WARNING_REQUESTS);
        $average = $this->average($hour);
        // without requests in the last days e.g. of a new pod nothing is unusual
        if ($average > 0) {
            $factor = pod_numbers::setting(self::FACTOR_NAMES, def::FALLBACK_WARNING_REQUESTS_FACTOR);
            $min = pod_numbers::setting(self::MIN_NAMES, def::FALLBACK_WARNING_REQUESTS_MIN);
            $result = min($result, max($min, $average * $factor));
        }
        return $result;
    }

    /**
     * @param int $hour the unix time of the start of the hour
     * @return float the average number of requests of the same hour of the last days that have been counted
     */
    private function average(int $hour): float
    {
        $sum = 0;
        $count = 0;
        $days = self::days();
        for ($day = 1; $day <= $days; $day++) {
            $same_hour = $hour - $day * self::SECONDS_PER_DAY;
            if ($same_hour >= $this->start) {
                $sum += $this->hours[$same_hour] ?? 0;
                $count++;
            }
        }
        return $sum / max($count, 1);
    }

    /**
     * @return int the number of last days that are used for the average
     */
    private static function days(): int
    {
        return (int)pod_numbers::setting(self::DAYS_NAMES, def::FALLBACK_WARNING_REQUESTS_DAYS);
    }


    /*
     * count
     */

    /**
     * count the requests that have been written to the log since the last call;
     * the first call only remembers the end of the log, because a complete log may be too long for one run
     *
     * @param int $now the unix time of this run
     * @param user_message $msg to report a state that cannot be saved
     * @return array the requests of each hour with a new line by the unix time of the start of the hour
     */
    function count_new(int $now, user_message $msg): array
    {
        clearstatcache();
        $file_id = fileinode($this->path);
        $state = cache_state($this->state_file);
        $new_hours = [];
        $has_valid_state = (
            array_key_exists(self::STATE_FILE_ID, $state)
            and array_key_exists(self::STATE_POSITION, $state) and is_int($state[self::STATE_POSITION])
            and array_key_exists(self::STATE_START, $state) and is_int($state[self::STATE_START])
            and array_key_exists(self::STATE_HOURS, $state) and is_array($state[self::STATE_HOURS])
        );
        if (!$has_valid_state) {
            $this->start = $now;
            $size = filesize($this->path);
            $position = ($size !== false) ? $size : 0;
        } else {
            $this->start = $state[self::STATE_START];
            $this->hours = $state[self::STATE_HOURS];
            $position = $state[self::STATE_POSITION];
            $size = filesize($this->path);
            if ($file_id !== false and $state[self::STATE_FILE_ID] != $file_id) {
                // the rest of the log before the rotation
                $rotated = $this->path . self::ROTATED_EXT;
                if (is_readable($rotated) and fileinode($rotated) == $state[self::STATE_FILE_ID]) {
                    $this->count_file($rotated, $position, $now, $new_hours);
                }
                $position = 0;
            } elseif ($size !== false and $size < $position) {
                // the log has been emptied
                $position = 0;
            }
            $position = $this->count_file($this->path, $position, $now, $new_hours);
        }
        $oldest = $now - (self::days() + 1) * self::SECONDS_PER_DAY;
        $state = [
            self::STATE_FILE_ID => ($file_id !== false) ? $file_id : ($state[self::STATE_FILE_ID] ?? 0),
            self::STATE_POSITION => $position,
            self::STATE_START => $this->start,
            self::STATE_HOURS => array_filter($this->hours, fn(int $hour) => $hour >= $oldest, ARRAY_FILTER_USE_KEY)
        ];
        save_cache_state($this->state_file, $state, $msg);
        return array_intersect_key($this->hours, $new_hours);
    }

    /**
     * @param string $path the log to read
     * @param int $position the number of bytes that have already been counted
     * @param int $now the unix time of this run
     * @param array $new_hours to which the hours with a new line are added
     * @return int the position after the last complete line
     */
    private function count_file(string $path, int $position, int $now, array &$new_hours): int
    {
        $result = $position;
        $file = fopen($path, 'r');
        if ($file !== false) {
            fseek($file, $position);
            $line = fgets($file);
            // a line without an end is still being written, so it is counted by the next run
            while ($line !== false and str_ends_with($line, "\n")) {
                $hour = self::hour_of($line, $now);
                $this->hours[$hour] = ($this->hours[$hour] ?? 0) + 1;
                $new_hours[$hour] = true;
                $result += strlen($line);
                $line = fgets($file);
            }
            fclose($file);
        }
        return $result;
    }

    /**
     * public, because it reads a text of another program, so it is unit tested
     * @param string $line a line of the access log
     * @param int $now the unix time of this run, which is used for a line without a time
     * @return int the unix time of the start of the hour of the request
     */
    static function hour_of(string $line, int $now): int
    {
        $result = $now - $now % self::SECONDS_PER_HOUR;
        if (preg_match(self::TIME_PATTERN, $line, $parts) === 1) {
            $time = DateTime::createFromFormat(self::TIME_FORMAT, $parts[1] . ' ' . $parts[2]);
            if ($time !== false) {
                $result = $time->getTimestamp();
            }
        }
        return $result;
    }

}
