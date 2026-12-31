<?php

/*

    about.php - display the legal information
    ---------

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

$start_time = microtime(true);

include_once 'const.php';

include_once WEB . 'frontend.php';

use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;

// open database
$app = new frontend();
$msg_ui = new user_message_ui(); // frontend entry point
global $mtr;
$mtr = new Translator();
global $sys;
global $ui_sys;
global $debug;
$db_con = $app->start("about", $msg_ui, $_GET);
// the links read the known language of the url from the cache
$ui_sys = $app->start_cache($msg_ui);
// the session user for the user menu of the navbar
[$usr_name, $usr_role, $is_admin] = $app->page_user($db_con, $msg_ui, (int)$debug);

// display the view
$html = new html_base();
$page = $html->about_page($msg_ui, $usr_name, $usr_role, $is_admin);
// with the message e.g. that the language of the url is not known
echo db_cache_page::add_user_msg($page, $app->user_msg_html($msg_ui));

// close the database and measure the script loading time before the frontend has been created
$app->end($db_con, $start_time);
