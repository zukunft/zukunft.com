<?php

/*

    /http/view.php - create the HTML code to show a zukunft.com view to the user
    --------------

    - the view contains the overall formatting like page size
    - the view component links to words, values or formulas
    - a view component can be linked to a view or a view component define by the view_link_type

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

$start_time = microtime(true);

include_once 'const.php';

// load the main frontend class
include_once WEB . 'frontend.php';

use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator_report;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\pdf_writer;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;

// reset the html code var
$web_txt = '';
$report_pdf = '';
$report_name = '';
// a file that the request downloads instead of the page e.g. the csv of the value tables or an export
$download = '';
$download_name = '';
$download_format = '';

// init global objects for the database connection until the api is completed
global $debug;
global $sys;

// init global frontend objects
global $ui_sys; // the frontend cache of this request incl. the preloaded types and the user configuration
global $mtr;
$mtr = new Translator();
$msg_ui = new user_message_ui();  // frontend entry point

// prepare for static pages
// merge POST into GET so form submissions (e.g. login) reach url_to_action
// TODO Prio 3 llm: add other actions or maybe use $_REQUEST ?
// TODO Prio 2 llm: norm the url_array based on static function and const e.g. convert mask_id=login to m=61 but do not convert mask_id that does not have a const
$url_array = empty($_POST) ? $_GET : array_merge($_GET, $_POST);
if (array_key_exists(url_var::SESSION_TOKEN, $url_array) and !is_string($url_array[url_var::SESSION_TOKEN])) {
    $url_array[url_var::SESSION_TOKEN] = '';
}
// the json file of the import view, read only here, because a method never reads a superglobal
$upload = $_FILES[url_var::IMPORT_FILE] ?? [];
$tmp_name = $upload[rest_ctrl::UPLOAD_TMP_NAME] ?? '';
$is_uploaded = (is_string($tmp_name) and is_uploaded_file($tmp_name));
if (!empty($_POST)) {
    // redact the unhashed password before logging so a login post never leaks it into the log
    log_debug('view $_POST array: ' . library::dsp_array(url_var::without_secrets($_POST), true));
}

// TODO Prio 3 remove overwrite suggestion for online debugging
//$url_array = [url_var::MASK => views::ERROR_UPDATE, url_var::ID => 1];
if ($debug > 10) {
    log_debug('url array: ' . library::dsp_array(url_var::without_secrets($url_array), true));
}

// TODO Prio 2 llm: if the request is a static page (views::STATIC_VIEWS), just show it e.g. from the html file stored in the root folder /login or /start and skip the database opening and closing
// TODO Prio 2 llm: create a process to refresh the static pages for via /http/update_static.php script that cal also be called by an admin user or a scheduled batch job (make sure that no other files are overwritten and that this cannot be user for code injections)


$app = new frontend();

// a visitor without login gets an already cached page without a database user that can read more than these pages
$public_page = $app->public_page_or_null($url_array, $_SERVER[rest_ctrl::REMOTE_ADDR] ?? '');
if ($public_page !== null) {
    exit($public_page);
}

// open database
$db_con = $app->start("view", $msg_ui, $url_array);

// the message of the action that has redirected to this page, shown once (see frontend::redirect_url)
$redirect_msg = $_SESSION[url_var::SESSION_REDIRECT_MSG] ?? null;
unset($_SESSION[url_var::SESSION_REDIRECT_MSG]);
$redirect_url = '';


if ($db_con->is_open()) {

    // load the session user parameters
    // TODO Prio 2 create a session object and include the user in the prg_start return object
    $usr = new user;
    $msg = new user_message();
    $web_txt .= $usr->get($msg);
    // TODO Prio 1 make this the only place where the requesting user is stored (the user is set on the
    //   message once the frontend user is loaded below)


    // check if the user is permitted (e.g. to exclude crawlers from doing stupid stuff)
    // at minimum the IP address is used as the user id, so id() > 0 is always true for real requests
    if ($usr->id() > 0) {

        // store the requesting user on the message before anything is decided or rendered:
        // this http entry point is the only place where the requesting user of a request is
        // set, so every function below takes $msg as a parameter and reads the requesting
        // user from $msg->usr instead of receiving it separately or reading a global
        // (see docs/llm/state-and-messages.md); set here and not further down, so that the
        // blocked-request branch and the cached page also know who is asking
        $usr_ui = new user_ui();
        $usr_ui->set_from_json($usr->api_json([], $msg), $msg_ui);
        $msg_ui->usr = $usr_ui;
        // a url of another user gets the notice once and is not repeated by the links of the page
        $url_array = frontend::url_without_foreign_user($url_array, $msg_ui);
        // an unknown language has got its notice in frontend::start and is not repeated by the cache key or a link
        $url_array = frontend::url_without_unknown_language($url_array, $msg_ui);

        $ui = new frontend('view');

        // if the session token is not valid any more (e.g. the session has expired) recover
        // gracefully instead of running the action: a non-ip user that has been logged in is sent to
        // the login page with the requested page as the back target, so after re-login the user
        // returns to where they were; an anonymous / ip user just gets the requested page again (a new
        // token was created at session start) - the action is never executed for an invalid token
        // (see the request_triggers_action gate below), so a csrf attempt still changes nothing
        if (!$app->session_token_valid) {
            $is_logged_in = !empty($_SESSION[url_var::SESSION_LOGGED]);
            $login_url = frontend::session_recovery_url(false, $is_logged_in, $url_array);
            if ($login_url !== null) {
                $url_array = $login_url;
            }
        }

        // block a data changing request of a user without login before any change is done
        // if this pod does not permit the changes of an ip user
        // (config.yaml: system configuration > pod > permissions > database change > ip user > allowed)
        // beside add, edit and del this covers e.g. the import, paste, undo and job views;
        // the blocked request is answered with the calling page taken from the '9'-prefixed
        // back params of the blocked url, so the user stays on the page where the change
        // link has been clicked and only the message is added; the back mask is user input,
        // so it is only used if it is not itself a blocked mask; a request without a back
        // e.g. a typed url falls back to the default view of the target object (word edit
        // mask -> word default view) and masks without an object view fall back to the
        // start page; checked before the page cache probe, so that the blocked request is
        // answered with the cached page and the message is added to it (see cached_page_or_null);
        // like the refusal of a user change it is only told to the user and not written to the
        // system log, because the admin cannot act on it
        $mask = url_var::view_of_url($url_array);
        if (frontend::view_blocked_for_ip($mask) and $usr->is_blocked()) {
            $msg_ui->add(msg_id::CHANGE_BLOCKED_FOR_IP_USER, []);
            $back_url = html_base::url_par_from_back_part($url_array);
            // the back view by its code id or by its id, which is a number above zero
            $back_msk = url_var::view_of_url($back_url);
            $has_back = (is_numeric($back_msk) ? (int)$back_msk > 0 : $back_msk != '');
            if ($has_back and !frontend::view_blocked_for_ip($back_msk)) {
                $url_array = $back_url;
            } else {
                $show_code_id = new views()->change_to_show(url_var::view_code_id($mask));
                $show_url = [url_var::MASK => html_base::view_for_url($show_code_id)];
                // e.g. the admin user edit names its user by url_var::USER_TO_EDIT or by the id of an old link
                $obj_id = url_var::object_id($url_array);
                if ($obj_id != 0) {
                    $show_url[url_var::ID] = $obj_id;
                }
                $url_array = $show_url;
            }
        }

        // fast path: serve an already cached view-only page before the heavy frontend setup
        // so that a user without own data changes gets the page with a few database reads only
        // (the cached types json, the system config, the user incl. the uses_sandbox flag
        // and this cached page); the message of this request is added to the cached page
        // the page after an action shows the changed data, so it is never taken from the cache
        $cached_page = null;
        // a pdf report is never a cached page
        $is_report = ($url_array[url_var::REPORT] ?? '') == url_var::TRUE;
        $is_report_file = ($url_array[url_var::REPORT_FILE] ?? '') == url_var::TRUE;
        // a report that was never fetched does not stay in the session, which each request reads
        if (!$is_report_file) {
            unset($_SESSION[url_var::SESSION_REPORT_PDF], $_SESSION[url_var::SESSION_REPORT_NAME]);
        }
        if ($redirect_msg === null and !$is_report and !$is_report_file) {
            $cached_page = $ui->cached_page_or_null($url_array, $msg_ui);
        }
        if ($is_report_file) {
            // the report that the request before has created, sent once
            $report_pdf = $_SESSION[url_var::SESSION_REPORT_PDF] ?? '';
            $report_name = $_SESSION[url_var::SESSION_REPORT_NAME] ?? '';
            unset($_SESSION[url_var::SESSION_REPORT_PDF], $_SESSION[url_var::SESSION_REPORT_NAME]);
            $web_txt .= $mtr->txt(msg_id::CALCULATOR_REPORT_NONE);
        } elseif ($cached_page !== null) {
            $web_txt .= $cached_page;
        } else {

            // a plain view is started before the setup, so that the user sees at once each step of the setup;
            // an action needs its redirect and a download or a report its own start as the first output
            $is_post_action = isset($url_array[url_var::POST_SUBMIT]);
            $is_get_action = frontend::is_get_action($url_array);
            $is_csv = url_var::is_csv_export($url_array);
            $is_export = url_var::is_file_export($url_array);
            // the loading end closes the html elements of the loading start, so it is added only after it
            $loading_sent = !($is_report or $is_csv or $is_export or $is_post_action or $is_get_action);
            if ($loading_sent) {
                $ui_sys = $ui->start_cache($msg_ui);
                $ui->send_loading_start($msg_ui, $start_time, msg_id::PAGE_LOADING_STEP_USER_DATA);
            }

            // TODO Prio o move loading of user data to frontend e.g. to skip it for the login page
            $usr->load_usr_data($msg);

            $ui->load_cache($msg_ui);

            // publish the loaded ui cache to the allowed global so renderers
            // (e.g. phrase_list::category_subtitle) can read the verb type cache
            $ui_sys = $ui->dto;
            // the frontend reads the debug level of the url only from its cache, because web/ uses no other global
            $ui_sys->debug = (int)$debug;
            // the links get no message, so they read the language of the page from the cache, also
            // the links of the message of an action, which is created before the page (see frontend::render_url)
            $ui_sys->lan = $msg_ui->lan;

            // load the user-specific frontend configuration onto the ui cache
            // TODO Prio 1 load the config from cache if nothing has been changed
            $ui_sys->cfg = new config();
            $ui_sys->cfg->load($sys, $msg_ui);
            if ($loading_sent) {
                $ui->send_loading_theme($msg_ui);
            }

            // execute the user request and POST-Redirect-GET to prevent re-submission on reload
            // the same predicate gates the anti-csrf token check in frontend::request_token_valid, so an
            // action is never dispatched here without a token having been required at session start
            $sys->times->switch(system_time_type::URL_TO_ACTION);
            // never run the action of a request whose session token is not valid any more (fail closed
            // against csrf); the user still gets the page or the login form (see session_recovery_url)
            $is_action = ($is_post_action or $is_get_action) && $app->session_token_valid;
            if ($is_action) {
                if (frontend::request_triggers_action($url_array)) {
                    $url_array = $ui->url_to_action($url_array, $msg_ui, $ui->dto, true, $upload, $is_uploaded);
                    // a page text collected so far or an already sent header would be lost by a redirect
                    if ($web_txt == '' and !headers_sent()) {
                        $redirect_url = frontend::redirect_url($url_array, $msg_ui);
                    }
                }
            }

            if ($redirect_url != '') {
                // a logout has destroyed the session, so a new one keeps the message for the next page
                if (session_status() != PHP_SESSION_ACTIVE) {
                    session_start();
                }
                $_SESSION[url_var::SESSION_REDIRECT_MSG] = $ui->user_msg_html($msg_ui);
            } else {
                // show the result to the user
                // and use the cached html pages for view-only requests to reduce the response time
                $sys->times->switch(system_time_type::URL_TO_HTML);
                if ($is_report) {
                    $ui->report_watch();
                    // the other pages of the user do not wait for the session while the report is created
                    $ui->report_release_session();
                    $ui->send_report_start($msg_ui);
                    $ui->url_to_html($url_array, $msg_ui, $ui->dto);
                    if ($ui->report_pdf != '') {
                        if (session_start()) {
                            $_SESSION[url_var::SESSION_REPORT_PDF] = $ui->report_pdf;
                            $_SESSION[url_var::SESSION_REPORT_NAME] = $ui->report_name;
                            // the request of the file waits for the session, which else ends with this script
                            session_write_close();
                        } else {
                            $ui->report_pdf = '';
                            log_err_msg_ui('the session for the pdf report of ' . $ui->report_name . ' cannot be opened again', $msg_ui);
                        }
                    }
                    $page_html = $ui->report_end_html($url_array, $msg_ui);
                } else {
                    // the page of a big calculator takes longer than the php limit of a request, like the report
                    set_time_limit(frontend::MAX_PAGE_TIME_SEC);
                    // a download sends no page, so the header of the file must be the first output
                    if (!$loading_sent and !$is_csv and !$is_export) {
                        $ui->send_loading_start($msg_ui, $start_time);
                        $loading_sent = true;
                    }
                    // before the page, so that the page shows the message if nothing can be exported
                    if ($is_export and $ui->export_file($url_array, $msg_ui, $ui->dto)) {
                        $download = $ui->dto->download;
                        $download_name = $ui->dto->download_name;
                        $download_format = $ui->dto->download_format;
                    }
                    $is_live = ($is_action or $redirect_msg !== null);
                    $page_html = $ui->url_to_html_cached($url_array, $msg_ui, $is_live, $ui->dto);
                    if ($is_csv) {
                        $download = $ui->dto?->table_csv ?? '';
                        $download_name = $ui->dto?->table_csv_name ?? '';
                        $download_format = url_var::EXPORT_FORMAT_CSV;
                        if ($download == '') {
                            $redirect_msg = ($redirect_msg ?? '') . $mtr->txt(msg_id::TABLE_CSV_EMPTY);
                        }
                    }
                }
                $web_txt .= $loading_sent ? new html_base()->loading_end() : '';
                $web_txt .= db_cache_page::add_user_msg($page_html, $redirect_msg ?? '');
            }
            $sys->times->switch(system_time_type::CLOSE);
        }
    }

    // close the database and measure the script loading time before the frontend has been created
    $app->end($db_con, $start_time);
} else {
    $web_txt .= 'database connection lost';
}

if ($debug == url_var::DEBUG_EXE_TIME_REPORT) {
    // TODO Prio 2 remove temp overwrite for debug
    $end_time = microtime(true);
    $duration = $end_time - $start_time;
    $web_txt .= '<br>Execution times for debugging: ' . $sys->times->report($duration);
}

// show the page, or after an action send the browser to the next page, or send the pdf report
if ($redirect_url != '') {
    header('Location: ' . $redirect_url, true, 303);
} elseif ($report_pdf != '') {
    header('Content-Type: ' . pdf_writer::MIME_TYPE);
    header(calculator_report::attachment_header($report_name));
    echo $report_pdf;
} elseif ($download != '') {
    header('Content-Type: ' . rest_ctrl::EXPORT_MIME_TYPES[$download_format]);
    header(calculator_report::attachment_header($download_name, rest_ctrl::EXPORT_FILE_EXTENSIONS[$download_format]));
    echo $download;
} else {
    echo $web_txt;
}

