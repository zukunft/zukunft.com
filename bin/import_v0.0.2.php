#!/usr/bin/env php
<?php

/*

    bin/import_v0.0.2.php - import the real users and their data of the 0.0.2 database once at the end of the upgrade
    ---------------------

    the import of the files of bin/convert_v0.0.2.php --out with the names of 0.0.3 (import_v002_file):
    the system user imports the users json and then each user its data json next to it, so each new object is owned
    by the user who has created it in 0.0.2; test.php does the same with the sample (run_v002_sample)

    started once by install.sh and by the ansible role for the release 0.0.3 with a copy of the files of the folder
    zukunft_0_0_2_data, else with the files in paths::UPGRADE_IMPORT_V002, both outside the docroot, because the users
    json holds personal data (docs/install.md), or by hand with another folder e.g.
    runuser -u www-data -- php bin/import_v0.0.2.php /path/

    the last step sets the new password hashes of the csv --user-hash=, which install.sh sends by php://stdin, because
    the web user cannot read the folder of the admin; a user without a hash sets a new password by the password reset;
    the option is before the folder e.g.
    runuser -u www-data -- php bin/import_v0.0.2.php --user-hash=php://stdin /path/ < zukunft_v0.0.2_user_hash.csv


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

use Zukunft\ZukunftCom\main\php\cfg\application;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\import\import_file;
use Zukunft\ZukunftCom\main\php\cfg\import\import_v002_file;
use Zukunft\ZukunftCom\main\php\cfg\import\import_v002_files;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;

// refuse to run via a web request, because the import creates users and their data
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('import_v0.0.2.php can only be started from the command line' . PHP_EOL);
}

// no interactive debugging on the command line
global $debug;
$debug = 0;

// set the path const for the backend (mirrors bin/convert_v0.0.2.php)
const ROOT_PATH = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR;
const PHP_PATH = ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'main' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR;
include_once PHP_PATH . 'init.php';
include_once paths::MODEL . 'application.php';
include_once paths::MODEL_IMPORT . 'import_v002_file.php';
include_once paths::MODEL_IMPORT . 'import_v002_files.php';

const OPT_USER_HASH = 'user-hash';
$opt = getopt('', [OPT_USER_HASH . ':'], $dir_pos);
// the folder of the files of bin/convert_v0.0.2.php --out
$imp_dir = rtrim($argv[$dir_pos] ?? paths::UPGRADE_IMPORT_V002, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
$hash_csv = '';
if (array_key_exists(OPT_USER_HASH, $opt)) {
    $hash_csv = file_get_contents($opt[OPT_USER_HASH]);
    if ($hash_csv === false) {
        echo 'the password hashes cannot be read from ' . $opt[OPT_USER_HASH] . PHP_EOL;
        exit(1);
    }
}
$ivf = new import_v002_files();
$usr_files = $ivf->users_files($imp_dir);
$usr_hashes = $ivf->user_hashes($hash_csv);
// e.g. every pod but the one of zukunft.com, which has no 0.0.2 data
if ($usr_files == [] and $ivf->files_not_imported($imp_dir) == [] and $usr_hashes == []) {
    echo 'no files of 0.0.2 to import in ' . $imp_dir . PHP_EOL;
    exit(0);
}

$app = new application();
$db_con = $app->start('import_v0.0.2', false, true);

// the users first, because each data json is imported as its user in the order of the users json
$sys_usr = user::system();
$msg = new user_message($sys_usr);
$is_ok = true;
foreach ($usr_files as $usr_file) {
    if ($is_ok) {
        $is_ok = new import_file()->json_file($usr_file, $sys_usr, $msg, false);
        echo $usr_file . ($is_ok ? ' imported' : ' failed') . PHP_EOL;
    } else {
        echo $usr_file . ' skipped, because of the problem before' . PHP_EOL;
    }
}
foreach ($ivf->data_files($imp_dir) as $file => $usr_name) {
    if ($is_ok) {
        $usr = new user();
        $usr->load_by_name($usr_name, $msg);
        if ($usr->id() > 0) {
            $imp_msg = new user_message($usr);
            // with the names in small letters and the existing triples
            $is_ok = new import_v002_file()->json_file($file, $usr, $imp_msg, false);
            $msg->merge($imp_msg);
            echo $file . ($is_ok ? ' imported' : ' failed') . PHP_EOL;
        } else {
            $is_ok = false;
            echo $file . ' failed, because the user "' . $usr_name . '" is not in the database' . PHP_EOL;
        }
    } else {
        echo $file . ' skipped, because of the problem before' . PHP_EOL;
    }
}
// e.g. the data json of a user that the users json does not have, which no user can import
foreach ($ivf->files_not_imported($imp_dir) as $file) {
    echo $file . ' not imported, because it is no users json and no data json of its users' . PHP_EOL;
    $is_ok = false;
}
// also after a problem of the data, because the login needs only the user
if ($usr_hashes == []) {
    echo 'no new password hashes, so each user of 0.0.2 sets a new password by the password reset' . PHP_EOL;
}
foreach ($usr_hashes as $pos => [$usr_name, $pw_hash]) {
    $problem = $ivf->save_user_hash($usr_name, $pw_hash, $imp_dir, $msg);
    if ($problem == '') {
        echo 'new password of ' . $usr_name . ' set' . PHP_EOL;
    } else {
        // by the position, because the name of a wrong row may be the hash e.g. if the columns are swapped
        echo 'new password of user ' . ($pos + 1) . ' of the csv not set, because ' . $problem . PHP_EOL;
        $is_ok = false;
    }
}
echo $msg->all_message_text() . PHP_EOL;

$app->end($db_con, new user_message());
exit($is_ok ? 0 : 1);
