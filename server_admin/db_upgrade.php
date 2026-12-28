<?php

/*

    server_admin/db_upgrade.php - CLI database upgrade for the server admin page
    ---------------------------

    The only script that upgrades the database. It runs from the
    command line: shell access to this web-denied folder is the authorization,
    so there is no interactive admin-session check here.

    It is invoked by `script/server_admin.sh upgrade-database`, which puts the
    optional/database_upgrade.html maintenance page live while this runs.

    This file is part of zukunft.com - calc with words, GNU AGPL v3, see
    <http://www.gnu.org/licenses/agpl.html>. Timon Zielonka <timon@zukunft.com>

*/

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

// standard start for all php code of the command line (mirrors bin/job_runner.php)
global $debug;
$debug = 0;
const ROOT_PATH = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR;
const PHP_PATH = ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'main' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR;
include_once PHP_PATH . 'init.php';

use Zukunft\ZukunftCom\main\php\cfg\application;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\db\db_check;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;

include_once paths::MODEL . 'application.php';
include_once paths::DB . 'db_check.php';
include_once paths::MODEL_USER . 'user.php';

// the upgrade is a task of the system user
$msg = new user_message(user::system());

// only this process may change the tables, so that no page request upgrades the database (db_check::upgrade_allowed)
putenv(ENV_DB_UPGRADE . '=' . ENV_DB_UPGRADE_ON);

// open the database without a web session, which already runs the pending upgrades
$app = new application();
$db_con = $app->start('db_upgrade', false, true);

// check the result, because the start does not return its messages
$exit_code = 0;
if (new db_check()->db_check($db_con, $msg)) {
    echo "database upgrade ok\n";
} else {
    fwrite(STDERR, $msg->text() . "\n");
    $exit_code = 1;
}
$app->end($db_con, $msg);
exit($exit_code);