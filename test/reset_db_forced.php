<?php

/*

    reset_db_forced.php - drop the config table, then run the full database reset.
    -------------------

    Use this instead of reset_db.php when the config table schema has changed in a
    way that makes the normal reset_db.php startup fail while it loads the system
    configuration (open_db -> config_numbers->load_cfg). Dropping the config table
    first lets reset_db.php start with the built-in config defaults and recreate the
    config table from scratch together with all other tables.

    Only for a development pod, also for an admin (db_check::check_reset). If the config table is already missing,
    reset_db.php is enough.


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

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script may only be run from the command line.');
}

// bootstrap the const, paths and the global $sys (incl. $sys->times and $sys->log_txt used by drop_table)
include_once 'test_const.php';

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'db_check.php';
include_once TEST_PHP_PATH . 'test_app.php';

use Zukunft\ZukunftCom\main\php\cfg\db\db_check;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\test_app;

// open a minimal database connection without loading the (possibly incompatible) config
$db_con = new sql_db();
$db_con->db_type = SQL_DB_TYPE;
$db_con->open();
if ($db_con->is_open()) {

    // load the session user parameters
    $start_usr = new user;
    $msg = new user_message();
    $result = $start_usr->get($msg);

    // check if the user is permitted (e.g. to exclude crawlers from doing stupid stuff)
    if ($start_usr->id() > 0) {
        // only in dev, because the drop of the config table is the start of a reset
        if (new db_check()->check_reset($db_con, $msg)) {
            echo 'forced reset: dropping the ' . words::CONFIG . ' table before the database reset' . "\n";
            // without its own log line, because the line above names the drop already
            $db_con->drop_table(words::CONFIG, $msg, false);
            $db_con->close();

            // delegate to reset_db.php so that the forced reset loads exactly the same
            // data as the normal reset; with the config table dropped above reset_db.php
            // starts with the built-in config defaults and recreates the config table
            // from scratch together with all other tables and the unit test base data
            include __DIR__ . DIRECTORY_SEPARATOR . 'reset_db.php';
        } else {
            test_app::stop_refused_reset($msg);
        }
    }
} else {
    echo 'forced reset: cannot connect to the database to drop the ' . words::CONFIG . ' table' . "\n";
}
