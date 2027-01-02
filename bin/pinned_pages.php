#!/usr/bin/env php
<?php

/*

    bin/pinned_pages.php - write the static pages of the pinned views of the pod configuration into the docroot
    --------------------

    the start page of each major language with a translation file e.g. index.html and index_de.html and the short url
    page of each pinned view e.g. /pv; started as the web user by script/server_admin.sh update-pinned-pages, also from
    the button of the server admin page, and at the end of its program update and database upgrade, because the url of
    a pinned view needs the ids of the database of this pod; with a stage folder as parameter the pages are written
    there, because the docroot belongs to root, who copies them

    this entry point only bootstraps the backend, reads the languages and the configuration of the start page from the
    database (startup_config) and hands over to the pinned_pages class of the frontend, which the test run uses to
    compare the pages with the repository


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
use Zukunft\ZukunftCom\main\php\cfg\helper\startup_config;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\main\php\web\html\pinned_pages;
use Zukunft\ZukunftCom\main\php\web\log_text\text_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message as backend_message;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

// refuse to run via a web request, because the pages are written with the rights of the caller
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('pinned_pages.php can only be started from the command line' . PHP_EOL);
}

// the exit codes for script/server_admin.sh
const PINNED_PAGES_EXIT_OK = 0;
const PINNED_PAGES_EXIT_ERROR = 1;

// the folder of the web user for the pages e.g. "/tmp/tmp.x1/", '' to write them into the docroot
$stage = $argv[1] ?? '';

// no interactive debugging on the command line
global $debug;
$debug = 0;

// set the path const for the backend and the frontend bootstrap (mirrors test/test_const.php)
const ROOT_PATH = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR;
const PHP_PATH = ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'main' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR;
// the frontend path const class reads the global WEB
const WEB = PHP_PATH . 'web' . DIRECTORY_SEPARATOR;
const WEB_CONST = WEB . 'const' . DIRECTORY_SEPARATOR;
include_once PHP_PATH . 'init.php';
include_once WEB_CONST . 'paths.php';

include_once paths::MODEL . 'application.php';
include_once paths::MODEL_HELPER . 'startup_config.php';
include_once html_paths::LOG_TEXT . 'text_log.php';
include_once html_paths::HTML . 'pinned_pages.php';
include_once html_paths::USER . 'user_message.php';

// the frontend log object that the frontend classes expect
global $log_txt;
$log_txt = new text_log();

// the backend for the local names of the languages, the configuration of the start page and the translator
global $sys;
$app = new application();
$is_updated = false;
$error_text = '';
try {
    $db_con = $app->start('pinned_pages', false, true);

    // the views and the phrases that a visitor cannot see are reported by the load, because the pages are for visitors
    $cfg_msg = new backend_message(user::system());
    $startup = new startup_config()->load($cfg_msg);
    $is_updated = $cfg_msg->is_ok();
    $error_text = $cfg_msg->text();
    if ($is_updated) {
        $msg = new user_message();
        $lan_lst = $sys->typ_lst->lan->major_languages();
        new pinned_pages($startup)->update(ROOT_PATH, $lan_lst, $msg, $stage);
        $is_updated = $msg->is_ok();
        $error_text = $msg->text();
    }
} catch (\Throwable $e) {
    $is_updated = false;
    $error_text = $e->getMessage();
}

if ($is_updated) {
    echo 'the static pages of the pinned views are updated' . PHP_EOL;
    $exit_code = PINNED_PAGES_EXIT_OK;
} else {
    fwrite(STDERR, 'the static pages of the pinned views are not updated: ' . $error_text . PHP_EOL);
    $exit_code = PINNED_PAGES_EXIT_ERROR;
}

// the connection is closed with an own message object, so that the problem of the pages is not reported twice
$app->end($db_con, new backend_message());
exit($exit_code);
