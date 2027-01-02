<?php

/*

    test/unit_write/db_cache_page_write_tests.php - db write tests for the cached html pages
    ---------------------------------------------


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

namespace Zukunft\ZukunftCom\test\php\unit_write;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'url_var.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::WEB . 'frontend.php';
include_once html_paths::HELPER . 'config.php';
include_once html_paths::USER . 'user_message.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::UNIT . 'db_cache_tests.php';
include_once test_paths::UNIT . 'sys_log_tests.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\export\phrase_data;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\helper\config as config_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\unit\db_cache_tests;
use Zukunft\ZukunftCom\test\php\unit\sys_log_tests;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use DateTime;

class db_cache_page_write_tests
{

    // test values for the cached html page write tests
    const string TV_URL = 'http://zukunft.com/test_cache_page';
    const string TV_URL_UNKNOWN = 'http://zukunft.com/test_cache_page_unknown';
    const string TV_URL_IP_USER = 'http://zukunft.com/test_cache_page_ip_user';
    const string TV_URL_USER = 'http://zukunft.com/test_cache_page_user';
    const string TV_HTML = '<html lang="en"><body>cache test</body></html>';
    const string TV_HTML_RENEWED = '<html lang="en"><body>cache test renewed</body></html>';
    const string TV_API_JSON = '{"cache_test":[1]}';
    const string TV_API_JSON_RENEWED = '{"cache_test":[2]}';

    function run(test_cleanup $t): void
    {

        // init
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db write db_cache_page ';
        $t->header($ts);

        // an url that has never been rendered returns null
        // checked via assert_true because the assert function reports a null result as an error
        $cac_page = new db_cache_page();
        $test_name = 'an unknown url returns null instead of a cached html page';
        $html = $cac_page->html_by_url(self::TV_URL_UNKNOWN, $msg);
        $t->assert_true($test_name, $html === null);

        // caching an html page for a new url creates a database row
        $test_name = 'caching an html page for a new url is saved without error';
        $t->assert_true($test_name, $cac_page->save_html(self::TV_URL, self::TV_HTML, $msg));
        $page_id = $cac_page->id();

        // the cached html page can be retrieved by the url
        $cac_check = new db_cache_page();
        $test_name = 'the cached html page is returned for the url';
        $t->assert($test_name, $cac_check->html_by_url(self::TV_URL, $msg), self::TV_HTML);

        // caching the same url again replaces the html page instead of adding a row
        $test_name = 'caching the same url again is saved without error';
        $t->assert_true($test_name, $cac_page->save_html(self::TV_URL, self::TV_HTML_RENEWED, $msg));
        $test_name = 'the renewed html page is returned for the url';
        $t->assert($test_name, $cac_check->html_by_url(self::TV_URL, $msg), self::TV_HTML_RENEWED);
        $test_name = 'the renewed html page has replaced the db row instead of adding one';
        $t->assert($test_name, $cac_check->id(), $page_id);

        // the last rendering time is remembered
        $test_name = 'the last update timestamp of the cached html page is set';
        $t->assert_true($test_name, $cac_check->last_update != null);

        // simulate the request of a user without database change permission (e.g. an ip user):
        // filling the html page cache is a system action done as the system user regardless of
        // the requesting user, so the cache row must be written even during the request of a
        // user that is not allowed to change any data
        $ui = new frontend('db_cache_page_write_tests');
        $ui->save_html_page(new db_cache_page(), self::TV_URL_IP_USER, self::TV_HTML, db_cache_page::NO_LOGIN);
        $test_name = 'the html page cache is filled even if the requesting user cannot change data';
        $t->assert($test_name, $cac_check->html_by_url(self::TV_URL_IP_USER, $msg), self::TV_HTML);

        // the cache user of the database reads only the pages without login (see db_grants_cache.sql)
        $test_name = '... and is saved as a page without login';
        $t->assert($test_name, $cac_check->usr_id, db_cache_page::NO_LOGIN);
        $test_name = 'the cached page of a user is saved with the user';
        $ui->save_html_page(new db_cache_page(), self::TV_URL_USER, self::TV_HTML, $t->usr1->id());
        $cac_check->load_by_url(self::TV_URL_USER, $msg);
        $t->assert($test_name, $cac_check->usr_id, $t->usr1->id());
        $test_name = '... but a page of an unknown user is not saved as a page without login';
        $cac_check->load_by_url(self::TV_URL, $msg);
        $t->assert_null($test_name, $cac_check->usr_id);

        // an api message is cached in the same url keyed table, keyed by the api, its parameters and the user
        $test_name = 'an api message that has not been cached returns null';
        $par = [api::JSON_LIST_PHRASE_IDS => db_cache_tests::TV_PHRASE_IDS];
        $api_key = db_cache_page::api_key(result_list::class, $par, $t->usr1->id(), languages::DEFAULT_ID);
        $t->assert_true($test_name, $cac_check->json_by_key($api_key, $msg) === null);

        $test_name = 'the cached api message is returned for the key';
        $cac_page->save_json($api_key, self::TV_API_JSON, new DateTime(), $msg);
        $t->assert($test_name, $cac_check->json_by_key($api_key, $msg), self::TV_API_JSON);

        // the age is the time when the data has started to be read, not the time of the cache write
        $test_name = 'an api message older than the max cache age is created again';
        $cac_page->save_json($api_key, self::TV_API_JSON, new DateTime(sys_log_tests::TV_TIME), $msg);
        $t->assert_true($test_name, $cac_check->json_by_key($api_key, $msg) === null);

        // the failed request is simulated by the status only, because add_err would write an error to the log
        $test_name = 'the api message of a failed request is not cached';
        $msg_fail = new user_message($t->usr1);
        $msg_fail->set_not_ok();
        $cac_page->save_json($api_key, self::TV_API_JSON_RENEWED, new DateTime(), $msg_fail);
        $t->assert_true($test_name, $cac_check->json_by_key($api_key, $msg) === null);

        // a change of a user makes the own pages of that user outdated, so they are removed and
        // rendered again on the next request (see frontend::drop_cached_pages)
        $test_name = 'the cached pages of a user are removed when the user changes data';
        $std_url = url_var::MASK . url_var::EQ . views::WORD_ID
            . url_var::ADD_ID . word_names::TEST_ADD_ID;
        $usr_url = $std_url . url_var::ADD . url_var::USER . url_var::EQ . users::SYSTEM_TEST_ID;
        // the id of the other user starts with the same digits, so the key of this page ends with
        // the user key of the test user without naming that user
        $usr_url_other = $std_url . url_var::ADD . url_var::USER . url_var::EQ
            . users::SYSTEM_TEST_ID . '9';
        $cac_page->save_html($std_url, self::TV_HTML, $msg);
        $cac_page->save_html($usr_url, self::TV_HTML, $msg);
        $cac_page->save_html($usr_url_other, self::TV_HTML, $msg);
        $cac_page->save_json($api_key, self::TV_API_JSON, new DateTime(), $msg);
        $cac_page->del_by_user(users::SYSTEM_TEST_ID, $msg);
        $t->assert_true($test_name, $cac_check->html_by_url($usr_url, $msg) === null);
        $test_name = '... and the cached api messages of the user';
        $t->assert_true($test_name, $cac_check->json_by_key($api_key, $msg) === null);
        $test_name = '... and the page of a user with a similar id is kept';
        $t->assert($test_name, $cac_check->html_by_url($usr_url_other, $msg), self::TV_HTML);
        $test_name = '... like the standard page, which the change of a user does not touch';
        $t->assert($test_name, $cac_check->html_by_url($std_url, $msg), self::TV_HTML);

        // an import changes the standard data, so the answers of the data apis are dropped
        $test_name = 'an import removes the cached answer of a data api';
        $data_key = db_cache_page::api_key(phrase_data::class, [url_var::ID => word_names::TEST_ADD_ID],
            users::SYSTEM_TEST_ID, languages::DEFAULT_ID);
        $other_key = db_cache_page::api_key(user::class, [url_var::ID => word_names::TEST_ADD_ID],
            users::SYSTEM_TEST_ID, languages::DEFAULT_ID);
        $cac_page->save_json($data_key, self::TV_API_JSON, new DateTime(), $msg);
        $cac_page->save_json($other_key, self::TV_API_JSON, new DateTime(), $msg);
        $cac_page->del_data_answers($msg);
        $t->assert_true($test_name, $cac_check->json_by_key($data_key, $msg) === null);
        // negative: the answer of an api without the imported data stays
        $test_name = '... but keeps the answer of another api';
        $t->assert($test_name, $cac_check->json_by_key($other_key, $msg), self::TV_API_JSON);

        // the value update job of a user value changes only the results of this user (job::drop_cached_data)
        $test_name = 'the job of a user value removes the cached data answer of the user';
        $usr_key_other = db_cache_page::api_key(phrase_data::class, [url_var::ID => word_names::TEST_ADD_ID],
            $t->usr2->id(), languages::DEFAULT_ID);
        $cac_page->save_json($data_key, self::TV_API_JSON, new DateTime(), $msg);
        $cac_page->save_json($usr_key_other, self::TV_API_JSON, new DateTime(), $msg);
        $cac_page->del_data_answers($msg, users::SYSTEM_TEST_ID);
        $t->assert_true($test_name, $cac_check->json_by_key($data_key, $msg) === null);
        // negative: the answer of another user stays
        $test_name = '... but keeps the answer of another user';
        $t->assert($test_name, $cac_check->json_by_key($usr_key_other, $msg), self::TV_API_JSON);

        // a change of the standard data can be shown by every page, so the complete cache is dropped
        $test_name = 'a change of the standard data removes every cached page';
        $cac_page->del_all($msg);
        $t->assert_true($test_name, $cac_check->html_by_url($std_url, $msg) === null);
        $test_name = '... including the page of a user';
        $t->assert_true($test_name, $cac_check->html_by_url($usr_url_other, $msg) === null);
        $test_name = '... and the pages of the tests above';
        $t->assert_true($test_name, $cac_check->html_by_url(self::TV_URL, $msg) === null);

        // a page is rendered with the types and views of the pod like in http/view.php, so the frontend cache is
        // loaded via the api first, else url_to_html returns only its error; the renderers read the global request
        // cache with an empty config that returns the shared defaults (like the workflow tests, see url_test_base)
        global $ui_sys;
        $ui_sys_keep = $ui_sys;
        $test_name = 'the frontend cache to render the pages of the cache tests is loaded via the api';
        $cache_msg = new user_message_ui();
        $ui->load_cache($cache_msg);
        $t->assert_msg($test_name, $cache_msg);
        if ($cache_msg->is_ok()) {
            $ui_sys = $ui->dto;
            $ui_sys->cfg = new config_ui();
            // a rendered page is remembered for the next request (frontend::url_to_html_cached), after the drop of
            // the complete cache above, so that no page of an earlier test is found; the light about page without a
            // user, so that it is the standard page of the users without login
            $test_name = 'a page rendered without a problem is cached for the next request';
            $url_arr = [url_var::MASK => views::ABOUT_ID];
            $ok_msg = new user_message_ui();
            $url_key = $ui->url_cache_key(frontend::url_with_page_language($url_arr, $ok_msg));
            // with the loaded request cache like http/view.php, because the components read their types from it
            $ui->url_to_html_cached($url_arr, $ok_msg, false, $ui->dto);
            $t->assert_true($test_name, $cac_check->html_by_url($url_key, $msg) !== null);
            // negative: a page whose rendering has reported a problem e.g. a data api answer that ran out of time
            // lacks its data, so it is not cached; the problem is simulated by the status only, because add_err
            // would write an error to the log
            $test_name = '... but not a page whose rendering has reported a problem';
            $cac_page->del_all($msg);
            $fail_msg = new user_message_ui();
            $fail_msg->set_not_ok();
            $ui->url_to_html_cached($url_arr, $fail_msg, false, $ui->dto);
            $t->assert_true($test_name, $cac_check->html_by_url($url_key, $msg) === null);
            // the next tests render their pages again
            $cac_page->del_all($msg);
        } else {
            $t->dsp_warning('the cache of a rendered page is not tested, because the frontend cache is not loaded');
        }
        // the next tests use the request cache of before
        $ui_sys = $ui_sys_keep;

    }

}
