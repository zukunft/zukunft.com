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
include_once paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

class import_v002_files
{

    // the end of the name of the users json and the part that replaces it in the name of the data json of a user
    // e.g. zukunft_v0.0.2_users.json and zukunft_v0.0.2_data_timon.json
    const string USERS_END = '_users.json';
    const string DATA_PART = '_data_';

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
            $raw = file_get_contents($usr_file);
            $usr_json = $raw !== false ? json_decode($raw, true) : null;
            if (is_array($usr_json)) {
                foreach (array_column($usr_json[json_fields::USERS] ?? [], json_fields::NAME) as $usr_name) {
                    $file = $this->data_file($usr_name, $usr_file);
                    // a user who has created no object has no data json
                    if (file_exists($file)) {
                        $result[$file] = $usr_name;
                    }
                }
            } else {
                log_err('Cannot read or decode v0.0.2 users file: ' . $usr_file);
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

}
