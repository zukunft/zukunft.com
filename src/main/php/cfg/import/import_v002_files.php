<?php

/*

    model/import/import_v002_files.php - the names of the json files of the one-time import of zukunft.com 0.0.2
    ----------------------------------

    $ivf is the suggested var name

    the one name rule of bin/convert_v0.0.2.php, which writes the files, and of bin/import_v0.0.2.php, which imports
    them: a users json and next to it a data json of each user who has created an object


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

namespace Zukunft\ZukunftCom\main\php\cfg\import;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

class import_v002_files
{

    // the end of the name of the users json and the part that replaces it in the name of the data json of a user
    // e.g. zukunft_v0.0.2_users.json and zukunft_v0.0.2_data_timon.json
    const string USERS_END = '_users.json';
    const string DATA_PART = '_data_';
    // the header of the csv with the new password hashes e.g. zukunft_v0.0.2_user_hash.csv
    const array HASH_HEADER = ['user_name', 'password_hash'];

    // cache of user names per import folder so repeated CSV rows do not re-read every *_users.json
    private array $user_names_cache = [];

    /**
     * the name is url encoded, so that two users never share a file e.g. "Jörg" and "Jürg"; only the case is ignored,
     * because the converter refuses two names that differ only in the case
     * @param string $usr_name the name of a user e.g. timon
     * @param string $usr_file the users json next to the data json
     * @return string the data json with the objects of the user e.g. .../zukunft_v0.0.2_data_timon.json
     */
    function data_file(string $usr_name, string $usr_file): string
    {
        $start = substr($usr_file, 0, -strlen(self::USERS_END));
        $nam = rawurlencode(mb_strtolower($usr_name));
        return $start . self::DATA_PART . $nam . files::JSON;
    }

    /**
     * @param string $imp_dir the folder of the import with a separator at the end e.g. paths::UPGRADE_IMPORT_V002
     * @return array the users json files of the folder, which the system user imports before the data json files
     */
    function users_files(string $imp_dir): array
    {
        return glob($imp_dir . '*' . self::USERS_END) ?: [];
    }

    /**
     * @param string $imp_dir the folder of the import with a separator at the end
     * @return array the name of the user who imports the data json by its path, in the order of the users json files
     */
    function data_files(string $imp_dir): array
    {
        $result = [];
        foreach ($this->users_files($imp_dir) as $usr_file) {
            foreach ($this->user_names($usr_file) as $usr_name) {
                $file = $this->data_file($usr_name, $usr_file);
                // a user who has created no object has no data json
                if (file_exists($file)) {
                    $result[$file] = $usr_name;
                }
            }
        }
        return $result;
    }

    /**
     * @param string $imp_dir the folder of the import with a separator at the end
     * @return array the files of the folder that are no users json and no data json of their users e.g. of another user
     */
    function files_not_imported(string $imp_dir): array
    {
        $imported = array_merge($this->users_files($imp_dir), array_keys($this->data_files($imp_dir)));
        $all = glob($imp_dir . '*') ?: [];
        return array_values(array_diff($all, $imported));
    }

    /**
     * @param string $csv the text of the csv with the new password hashes, '' if the admin has given none
     * @return array the name of the user and the password hash of each row, also of a row that cannot be used
     */
    function user_hashes(string $csv): array
    {
        $result = [];
        foreach (preg_split('/\R/', $csv, -1, PREG_SPLIT_NO_EMPTY) as $line) {
            $cells = array_map(fn(?string $cell): string => trim((string)$cell), str_getcsv($line, ',', '"', '\\'));
            if ($cells !== self::HASH_HEADER) {
                $result[] = [$cells[0], $cells[1] ?? ''];
            }
        }
        return $result;
    }

    /**
     * @param string $usr_name the name of a row of the csv
     * @param string $pw_hash the password hash of the row
     * @param string $imp_dir the folder of the import with a separator at the end
     * @return string why the hash is not used, '' if it can be saved
     */
    function user_hash_problem(string $usr_name, string $pw_hash, string $imp_dir): string
    {
        if (!array_key_exists($imp_dir, $this->user_names_cache)) {
            $this->user_names_cache[$imp_dir] = array_merge([], ...array_map($this->user_names(...), $this->users_files($imp_dir)));
        }
        $usr_names = $this->user_names_cache[$imp_dir];
        $result = '';
        if (!in_array($usr_name, $usr_names, true)) {
            // e.g. the system user never gets a password
            $result = 'the user is not in a users json of 0.0.2';
        } elseif (password_get_info($pw_hash)['algo'] !== PASSWORD_BCRYPT) {
            // e.g. the sha256 hash of 0.0.2, which the login cannot check
            $result = 'the hash is not a bcrypt hash of the php function password_hash';
        }
        return $result;
    }

    /**
     * set the new password of one row of the csv
     *
     * @param string $usr_name the name of a row of the csv
     * @param string $pw_hash the password hash of the row
     * @param string $imp_dir the folder of the import with a separator at the end
     * @param user_message $msg with the system user as the requesting user to collect the problems of the save
     * @return string why the password has not been set, '' if it has been saved
     */
    function save_user_hash(string $usr_name, string $pw_hash, string $imp_dir, user_message $msg): string
    {
        $result = $this->user_hash_problem($usr_name, $pw_hash, $imp_dir);
        if ($result == '') {
            $usr = new user();
            $pw_msg = new user_message($msg->usr); // only the problems of this user, merged below
            $usr->load_by_name($usr_name, $pw_msg);
            if ($usr->id() > 0) {
                $usr->set_password_hash($pw_hash);
                if (!$usr->save($pw_msg)) {
                    $result = 'the user cannot be saved';
                }
            } else {
                $result = 'the user is not in the database';
            }
            $msg->merge($pw_msg);
        }
        return $result;
    }

    /**
     * @param string $usr_file a users json
     * @return array the names of its users
     */
    private function user_names(string $usr_file): array
    {
        $result = [];
        $raw = file_get_contents($usr_file);
        $usr_json = $raw !== false ? json_decode($raw, true) : null;
        if (is_array($usr_json)) {
            $result = array_column($usr_json[json_fields::USERS] ?? [], json_fields::NAME);
        } else {
            log_err('Cannot read or decode v0.0.2 users file: ' . $usr_file);
        }
        return $result;
    }

}
