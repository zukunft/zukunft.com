<?php

/*

    test/php/utils/convert_v002_sample.php - select the public users of the 0.0.2 database for the import sample
    --------------------------------------

    $smp is the suggested var name

    the filter of bin/convert_v0.0.2.php --sample on the users: only the objects of the selected public users and what
    their objects need are written to test_paths::IMPORT_V002, with the name and the zukunft.com email of each user;
    the objects of each user are in a data json of its own (import_v002_files), because the import saves all objects of
    a file as the user who imports it, so each user imports its file to own what it has created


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
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::SHARED . 'json_fields.php';
include_once test_paths::CONST . 'files.php';

use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\files as test_files;

class convert_v002_sample
{

    // the users of the sample if no user id is given, because their name and email are public
    const array PUBLIC_EMAILS = [
        'timon@zukunft.com', 'heang@zukunft.com', 'linus@zukunft.com', 'julian@zukunft.com'
    ];
    // the end of an email that may be written to the sample, which is committed with the code
    const string PUBLIC_DOMAIN = '@zukunft.com';
    // the fields of a user in the sample users json, so without the first and last name and the created time
    const array USER_FIELDS = [json_fields::NAME, json_fields::EMAIL, json_fields::PROFILE];

    /**
     * @return array the json entry of each user of the sample users json or an empty list if it does not exist yet
     */
    function sample_users(): array
    {
        $result = [];
        if (file_exists(test_files::IMPORT_V002_SAMPLE_USERS)) {
            $usr_json = json_decode(file_get_contents(test_files::IMPORT_V002_SAMPLE_USERS), true);
            $result = $usr_json[json_fields::USERS] ?? [];
        }
        return $result;
    }

    /**
     * @param array $usr_rows the old user rows by user id
     * @param array $ids the user ids of --sample or an empty list for the users of the public emails
     * @return array the old user rows of the sample by user id
     */
    function users(array $usr_rows, array $ids): array
    {
        $result = [];
        foreach ($usr_rows as $usr_id => $row) {
            if ($this->is_sample_user($usr_id, $row, $ids)) {
                $result[$usr_id] = $row;
            }
        }
        return $result;
    }

    /**
     * @param array $smp_rows the old user rows of the sample by user id
     * @param array $ids the user ids of --sample or an empty list for the users of the public emails
     * @return array the given user ids or else the public emails that no user of the sample has
     */
    function missing(array $smp_rows, array $ids): array
    {
        $result = array_diff($ids, array_keys($smp_rows));
        if ($ids == []) {
            $emails = array_map($this->email(...), $smp_rows);
            $result = array_diff(self::PUBLIC_EMAILS, $emails);
        }
        return array_values($result);
    }

    /**
     * @param array $row the old user row
     * @return bool true if the email of the user may be written to the sample, because it is a zukunft.com email
     */
    function has_public_email(array $row): bool
    {
        return str_ends_with($this->email($row), self::PUBLIC_DOMAIN);
    }

    /**
     * @param int $usr_id the id of the old user
     * @param array $row the old user row
     * @param array $ids the user ids of --sample or an empty list for the users of the public emails
     * @return bool true if the user is part of the sample
     */
    private function is_sample_user(int $usr_id, array $row, array $ids): bool
    {
        $result = in_array($usr_id, $ids);
        if ($ids == []) {
            $result = in_array($this->email($row), self::PUBLIC_EMAILS);
        }
        return $result;
    }

    /**
     * @param array $row the old user row
     * @return string the email in lower case without spaces, because the old emails are not cleaned
     */
    private function email(array $row): string
    {
        return strtolower(trim((string)($row['email'] ?? '')));
    }

}
