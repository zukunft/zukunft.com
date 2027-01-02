<?php

/*

    test/unit/pod_check_tests.php - unit testing of the check of a pod by its pages
    -----------------------------

    the check of one answer of a page and the list of the pages that bin/pod_check.php calls, without a pod: the sample
    pages are written by the functions of the frontend that write the pages of the pod, so that a changed page fails
    here and not only on the next pod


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

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'url_var.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::USER . 'user_message.php';
include_once test_paths::CONST . 'triple_names.php';
include_once test_paths::CREATE . 'test_config_trees.php';
include_once test_paths::UTILS . 'pod_check.php';

use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\create\test_config_trees;
use Zukunft\ZukunftCom\test\php\utils\pod_check;
use Zukunft\ZukunftCom\test\php\utils\test_base;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class pod_check_tests
{
    // the status of a page that the pod could not create
    const int HTTP_ERROR = 500;
    // the answer headers of a page that is redirected e.g. from http to https before it answers
    const array HEADERS_REDIRECT = [
        'HTTP/1.1 301 Moved Permanently', 'Location: https://localhost/', 'HTTP/1.1 200 OK'];
    // the answer headers of a short url that is redirected to https, with the type of each answer, and the same without
    // the type of the page, as apache sends a file without extension, and the type of an html page and of a text
    const array HEADERS_TYPED = ['HTTP/1.1 301 Moved Permanently', 'Content-Type: text/html; charset=iso-8859-1',
        'Location: https://localhost/settings', 'HTTP/1.1 200 OK', 'Content-Type: text/html; charset=UTF-8'];
    const array HEADERS_UNTYPED = ['HTTP/1.1 301 Moved Permanently', 'Content-Type: text/html; charset=iso-8859-1',
        'Location: https://localhost/settings', 'HTTP/1.1 200 OK', 'X-Content-Type-Options: nosniff'];
    const string TYPE_HTML = 'text/html; charset=UTF-8';
    const string TYPE_TEXT = 'text/plain';
    // the delay of the loading text and the seconds since the request start of the part of a slow page that is sent
    // before the page
    const float LOADING_DELAY = 1.5;
    const int LOADING_SINCE = 2;
    // the function and the text of an internal error that a page shows outside ENV=prod
    const string ERROR_FUNCTION = 'pod_check_tests';
    const string ERROR_TEXT = 'system test error of the pod check';
    // the url of a pod without and with the separator at the end, a page of it and a page of another server
    const string POD_URL_NO_SEP = 'http://localhost';
    const string POD_URL = self::POD_URL_NO_SEP . pod_check::URL_SEP;
    const string POD_PAGE = self::POD_URL_NO_SEP . api::MAIN_SCRIPT;
    const string URL_ELSEWHERE = 'https://www.zukunft.com' . api::MAIN_SCRIPT;
    // a list.csv of the views without the code id, so that it names no view
    const array SAMPLE_HEADER_NO_CODE = [view_fields::FLD_ID, view_fields::FLD_NAME];
    const array SAMPLE_ROW_NO_CODE = [views::START_ID, views::START_NAME];
    // the name of the login view that the short url /login expects, given to the check instead of the list.csv
    const string LOGIN_NAME = 'Login';

    function run(test_cleanup $t): void
    {
        // start the test section (ts)
        $ts = 'unit pod check ';
        $t->header($ts);
        $pod_chk = new pod_check();
        $html = new html_base();
        $msg = new user_message();
        $lib = new library();

        $t->subheader($ts . 'answer of a page');
        $test_name = 'a page with the title of its view is fine';
        $page = $html->header(views::CALCULATOR_NAME, $msg);
        $issue = $pod_chk->page_issue(pod_check::HTTP_OK, $page, views::CALCULATOR_NAME);
        $t->assert($test_name, $issue, '');
        // e.g. a page that the pod creates in more than the response time has the loading part in front
        $test_name = '... also behind the loading part of a slow page';
        $loading = $html->loading_start(self::LOADING_DELAY, self::LOADING_SINCE, $msg);
        $slow = $loading . $html->loading_end() . $page;
        $issue = $pod_chk->page_issue(pod_check::HTTP_OK, $slow, views::CALCULATOR_NAME);
        $t->assert($test_name, $issue, '');
        // e.g. https://www.zukunft.com/http/view.php?m=2 shows only the "Collecting data" part
        $test_name = 'a page that stops after the loading part is named';
        $stopped = $loading . $html->loading_step(views::CALCULATOR_NAME);
        $issue = $pod_chk->page_issue(pod_check::HTTP_OK, $stopped, views::CALCULATOR_NAME);
        $t->assert($test_name, $issue, pod_check::ISSUE_LOADING);
        $test_name = 'an error status is named';
        $issue = $pod_chk->page_issue(self::HTTP_ERROR, $page, views::CALCULATOR_NAME);
        $expected = sprintf(pod_check::ISSUE_HTTP, self::HTTP_ERROR);
        $t->assert($test_name, $issue, $expected);
        $test_name = '... and a page without answer';
        $issue = $pod_chk->page_issue(pod_check::NO_ANSWER, '', views::CALCULATOR_NAME);
        $t->assert($test_name, $issue, pod_check::ISSUE_NO_ANSWER);
        $test_name = 'an attack that the web application firewall refuses is fine';
        $t->assert($test_name, $pod_chk->waf_issue(pod_check::HTTP_FORBIDDEN), '');
        // negative: e.g. the firewall only detects or is not loaded
        $test_name = '... but not an attack that gets a page';
        $expected = sprintf(pod_check::ISSUE_WAF, pod_check::HTTP_OK);
        $t->assert($test_name, $pod_chk->waf_issue(pod_check::HTTP_OK), $expected);
        $test_name = '... or no answer';
        $t->assert($test_name, $pod_chk->waf_issue(pod_check::NO_ANSWER), pod_check::ISSUE_NO_ANSWER);
        // e.g. outside ENV=prod a visitor of https://www.zukunft.com/http/view.php?m=8 sees the error with its sql
        $test_name = 'an internal error on the page is named with its text';
        $error_page = $page . internal_error_line(self::ERROR_FUNCTION, self::ERROR_TEXT, true);
        $issue = $pod_chk->page_issue(pod_check::HTTP_OK, $error_page, views::CALCULATOR_NAME);
        $t->assert_text_contains($test_name, $issue, self::ERROR_TEXT);
        $test_name = '... and a fatal error';
        $fatal_page = $page . pod_check::ERROR_FATAL . self::ERROR_TEXT;
        $issue = $pod_chk->page_issue(pod_check::HTTP_OK, $fatal_page, views::CALCULATOR_NAME);
        $t->assert_text_contains($test_name, $issue, self::ERROR_TEXT);
        // e.g. on zukunft.com the id of the login view is the id of another view; the name of the other view starts
        // with the expected name, so the expected name must be one part of the title
        $test_name = 'a page with the title of another view is named with its title';
        $other = $html->header(views::CALCULATOR_EDITOR_NAME, $msg);
        $issue = $pod_chk->page_issue(pod_check::HTTP_OK, $other, views::CALCULATOR_NAME);
        $t->assert_text_contains($test_name, $issue, views::CALCULATOR_EDITOR_NAME);
        $test_name = 'any title is fine if no name is expected';
        $issue = $pod_chk->page_issue(pod_check::HTTP_OK, $other, '');
        $t->assert($test_name, $issue, '');
        $test_name = '... but a page without title is named';
        $no_title = $html->forward_page(views::CALCULATOR);
        $issue = $pod_chk->page_issue(pod_check::HTTP_OK, $no_title, '');
        $t->assert($test_name, $issue, pod_check::ISSUE_NO_TITLE);

        $t->subheader($ts . 'forward page');
        $test_name = 'the forward page of a short url names the view that it opens';
        $fwd_page = $html->forward_page(views::LOGIN);
        $login_url = $html->page_url([url_var::MASK => views::LOGIN]);
        $target = $pod_chk->forward_url($fwd_page);
        $t->assert($test_name, $target, $login_url);
        // the url of a pinned view has an escaped & in the forward page
        $test_name = '... and the one of a pinned view its url';
        $pin_page = $html->forward_url_page(test_config_trees::URL_VALUE);
        $target = $pod_chk->forward_url($pin_page);
        $t->assert($test_name, $target, test_config_trees::URL_VALUE);
        // negative: e.g. a short url that is not written answers with a page of the pod
        $test_name = 'a view page has no forward url';
        $target = $pod_chk->forward_url($page);
        $t->assert($test_name, $target, '');

        $t->subheader($ts . 'http');
        // e.g. a pod that redirects from http to https
        $test_name = 'the status of the last answer after a redirect counts';
        $status = $pod_chk->status(self::HEADERS_REDIRECT);
        $t->assert($test_name, $status, pod_check::HTTP_OK);
        $test_name = '... and a request without answer has none';
        $status = $pod_chk->status(null);
        $t->assert($test_name, $status, pod_check::NO_ANSWER);
        // e.g. the short url /settings after a redirect to https
        $test_name = 'the content type of the last answer after a redirect counts';
        $content_type = $pod_chk->content_type(self::HEADERS_TYPED);
        $t->assert($test_name, $content_type, self::TYPE_HTML);
        // negative: the type of the redirect is not the one of the page, e.g. of a file without extension
        $test_name = '... and not the one of the redirect if the page has none';
        $content_type = $pod_chk->content_type(self::HEADERS_UNTYPED);
        $t->assert($test_name, $content_type, '');
        $test_name = 'a short url sent as html is fine';
        $issue = $pod_chk->type_issue(self::TYPE_HTML);
        $t->assert($test_name, $issue, '');
        // negative: e.g. /settings showed the code of its forward page on a pod with the nosniff header of the role
        $test_name = '... but one without a content type is named';
        $issue = $pod_chk->type_issue('');
        $t->assert($test_name, $issue, pod_check::ISSUE_NO_TYPE);
        $test_name = '... and one with another type';
        $issue = $pod_chk->type_issue(self::TYPE_TEXT);
        $t->assert($test_name, $issue, sprintf(pod_check::ISSUE_TYPE, self::TYPE_TEXT));
        // e.g. a page that is not cached and is created by the pod for some seconds
        $test_name = 'a page called longer than the response time target shows its progress';
        $start = 100.0;
        $now = $start + 2 * def::FALLBACK_RESPONSE_TIME_TARGET;
        $line = $pod_chk->progress_line(self::POD_PAGE, $start, $now, $start);
        $expected = sprintf(pod_check::PROGRESS, self::POD_PAGE, $now - $start);
        $t->assert($test_name, $line, $expected);
        // negative: shortly after a line no progress line interrupts the check
        $test_name = '... but not shortly after the last line';
        $last_line = $now - def::FALLBACK_RESPONSE_TIME_TARGET / 2;
        $line = $pod_chk->progress_line(self::POD_PAGE, $start, $now, $last_line);
        $t->assert($test_name, $line, '');
        $test_name = 'the url of a page is its path below the url of the pod';
        $url = $pod_chk->url(self::POD_URL, api::MAIN_SCRIPT);
        $t->assert($test_name, $url, self::POD_PAGE);
        $test_name = '... also for the url of a pod without the separator at the end';
        $url = $pod_chk->url(self::POD_URL_NO_SEP, api::MAIN_SCRIPT);
        $t->assert($test_name, $url, self::POD_PAGE);
        // negative: e.g. a pinned view of config.yaml may name a page of another server
        $test_name = '... but a complete url stays as it is';
        $url = $pod_chk->url(self::POD_URL, self::URL_ELSEWHERE);
        $t->assert($test_name, $url, self::URL_ELSEWHERE);

        $t->subheader($ts . 'view names');
        $csv = file($lib->class_csv_file_path(view::class));
        $view_names = $pod_chk->view_names($csv);
        $test_name = 'the list.csv of the views names each view by its code id';
        $t->assert($test_name, $view_names[views::START_CODE], views::START_NAME);
        // negative: a csv without code id names no view, so each view is named as without name
        $test_name = '... but a csv without code id names none';
        $no_code_header = $lib->csv_line(self::SAMPLE_HEADER_NO_CODE) . "\n";
        $no_code_row = $lib->csv_line(self::SAMPLE_ROW_NO_CODE) . "\n";
        $no_code_names = $pod_chk->view_names([$no_code_header, $no_code_row]);
        $t->assert($test_name, $no_code_names, []);
        $test_name = 'each test view has a name in the list.csv';
        $missing = $pod_chk->views_without_name($view_names);
        $t->assert($test_name, $missing, []);
        $test_name = '... but without names each test view is named';
        $missing = $pod_chk->views_without_name([]);
        $t->assert_contains($test_name, $missing, views::LOGIN);

        $t->subheader($ts . 'pages');
        $type_csv = file(files::CODE_LINK_PATH . pod_check::VIEW_TYPE_CSV . files::CSV);
        $phrase_views = $pod_chk->phrase_views($csv, $type_csv);
        $pages = $pod_chk->pages($view_names, $phrase_views);
        // e.g. the table of a phrase without a phrase opens the search with the hint to select a phrase first
        $test_name = 'a view for a phrase is checked with the name of the search, which a visitor gets without phrase';
        $table = $html->page_url([url_var::MASK => views::TABLE]);
        // includes the read of the view type csv and the build of all pages
        $t->assert($test_name, $pages[$table], $view_names[views::WORD_FIND], $t::TIMEOUT_LIMIT_FILE);
        // negative: a view of the system is no view for a phrase
        $test_name = '... but the start view is no view for a phrase';
        $is_phrase_view = in_array(views::START_CODE, $phrase_views, true);
        $t->assert_false($test_name, $is_phrase_view);
        $test_name = 'a view is checked by its code id with its name';
        $by_code = $html->page_url([url_var::MASK => views::START_CODE]);
        $t->assert($test_name, $pages[$by_code], views::START_NAME);
        // e.g. the login of zukunft.com has another id than views::LOGIN_ID
        $test_name = '... and by its id, so that a moved id is found';
        $by_id = $html->page_url([url_var::MASK => views::START_ID]);
        $t->assert($test_name, $pages[$by_id], views::START_NAME);
        // so an admin view that a pod with moved ids shows to a visitor is found
        $test_name = 'an admin view is checked with the name of the start view, which a visitor gets';
        $admin = $html->page_url([url_var::MASK => views::ADMIN_MAIN]);
        $t->assert($test_name, $pages[$admin], views::START_NAME);
        // negative: the ip block of http/view.php comes first, and config.yaml decides which page it shows
        $test_name = '... but an admin view that changes data is checked with any title';
        $user_edit = $html->page_url([url_var::MASK => views::USER_ADMIN_EDIT_ID]);
        $t->assert($test_name, $pages[$user_edit], '');
        // negative: config.yaml decides whether a visitor gets e.g. the edit view or the view of the word
        $test_name = 'a view that may be blocked for a visitor is checked with any title';
        $word_edit = $html->page_url([url_var::MASK => views::WORD_EDIT]);
        $t->assert($test_name, $pages[$word_edit], '');
        // negative: a get of the logout is an action, which the check never starts
        $test_name = 'a view whose get is an action is not called';
        $logout = $html->page_url([url_var::MASK => views::LOGOUT]);
        $t->assert_key_not_exists($test_name, $logout, $pages);
        $test_name = 'the start page of German is checked';
        $start_de = pod_check::URL_SEP . html_base::start_page_file_name(languages::TRANSLATE);
        $t->assert_key_exists($test_name, $start_de, $pages);
        // negative: US English has no translation file, so the pod has no start page of it
        $test_name = '... but none of US English';
        $start_us = pod_check::URL_SEP . html_base::start_page_file_name(languages::US_ENGLISH);
        $t->assert_key_not_exists($test_name, $start_us, $pages);

        $t->subheader($ts . 'short urls');
        $fwd_lst = $pod_chk->forward_pages([views::LOGIN => self::LOGIN_NAME]);
        $test_name = 'the short url of the login expects the page of the login view';
        $t->assert($test_name, $fwd_lst[api::LOGIN_FORWARD], self::LOGIN_NAME);
        // the title of a calculator names its phrase first
        $test_name = 'the short url of a pinned view expects the page of its phrase';
        $pv_path = pod_check::URL_SEP . test_config_trees::PV;
        $t->assert($test_name, $fwd_lst[$pv_path], triple_names::EXAMPLE_PV_INSTALLATION);
        $test_name = '... and any title for a pinned view with only a url';
        $start_path = pod_check::URL_SEP . triples::PINNED_START_VIEW;
        $t->assert($test_name, $fwd_lst[$start_path], '');
        // e.g. akw opens in German, whose phrase name only the database of the pod knows and not config.yaml
        $test_name = '... and for a pinned view of one language';
        $akw_path = pod_check::URL_SEP . test_config_trees::AKW;
        $t->assert($test_name, $fwd_lst[$akw_path], '');
        // negative: the get of the logout is an action, which the check never starts
        $test_name = 'the short url of the logout is not called';
        $t->assert_key_not_exists($test_name, api::LOGOUT_FORWARD, $fwd_lst);

        $t->subheader($ts . 'result');
        // e.g. a renamed summary line would else let every install end with "finished successfully"
        $test_name = 'the install counts the errors of the pod check like the ones of the test scripts';
        $t->assert($test_name, pod_check::SUMMARY_ERRORS, test_base::SUMMARY_TEST_ERRORS);
        // e.g. the result of the install would else have only the number of the wrong pages
        $test_name = 'a wrong page is one error, whose line starts with the keyword that the install shows';
        ob_start();
        $errors = $pod_chk->report(self::POD_PAGE, pod_check::ISSUE_NO_TITLE);
        $line = (string)ob_get_clean();
        $t->assert_true($test_name, $errors == 1);
        $t->assert($test_name, $line, 'ERROR ' . self::POD_PAGE . ': ' . pod_check::ISSUE_NO_TITLE . "\n");
        // negative: a page without an issue is not named
        $test_name = '... but a correct page has no line';
        ob_start();
        $errors = $pod_chk->report(self::POD_PAGE, '');
        $line = (string)ob_get_clean();
        $t->assert_true($test_name, $errors == 0);
        $t->assert($test_name, $line, '');
    }

}
