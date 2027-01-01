<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class FrontendTest extends TestCase
{
    // the field of a calculator instance is the phrase id of the instance as a text
    private const string FIELD_MATH = '' . word_names::MATH_ID;
    // the html of an instance label and the label escaped against stored xss
    private const string LABEL_HTML = '<b>' . word_names::MATH . '</b>';
    private const string LABEL_ESCAPED = '&lt;b&gt;' . word_names::MATH . '&lt;/b&gt;';
    // the confirmations of the translator of this test, which shows the message id
    private const array ADDED_MATH = [
        msg_id::CALCULATOR_ADDED_SAVED->value,
        [msg_id::VAR_NAME => word_names::MATH],
    ];
    private const array ADDED_WITHOUT_LABEL = [
        msg_id::CALCULATOR_ADDED_SAVED->value,
        [msg_id::VAR_NAME => ''],
    ];
    private const array REMOVED_ESCAPED = [
        msg_id::CALCULATOR_REMOVED_SAVED->value,
        [msg_id::VAR_NAME => self::LABEL_ESCAPED],
    ];
    private const array REMOVED_WITHOUT_LABEL = [
        msg_id::CALCULATOR_REMOVED_SAVED->value,
        [msg_id::VAR_NAME => ''],
    ];

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // without the frontend cache the views are named by their code id
        $ui_sys = null;
        $sys = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
        $mtr = $this->previousMtr;
    }

    public function test_is_get_action(): void
    {
        $test_name = 'the logout acts on a plain get';
        $is_act = frontend::is_get_action([url_var::MASK => views::LOGOUT]);
        $this->assertTrue($is_act, $test_name);

        $test_name = 'a word view does not act on a plain get';
        $is_act = frontend::is_get_action([url_var::MASK => views::WORD]);
        $this->assertFalse($is_act, $test_name);

        $test_name = 'a url without view does not act on a plain get';
        $is_act = frontend::is_get_action([]);
        $this->assertFalse($is_act, $test_name);
    }

    public function test_url_with_word_suggestions(): void
    {
        $test_name = 'the request of the suggestions is taken from the url in the test mode';
        $ui = new frontend();
        $msg = new user_message();
        $url_arr = [url_var::MASK => views::WORD_ADD, url_var::NAME => word_names::MATH];
        $url_sug = $url_arr + [url_var::REFRESH => url_var::REFRESH_SUGGEST];
        $url = $ui->url_with_word_suggestions($url_sug, $msg, true);
        $this->assertSame($url_arr, $url, $test_name);

        $test_name = 'a url without request of the suggestions is unchanged';
        $url = $ui->url_with_word_suggestions($url_arr, $msg, false);
        $this->assertSame($url_arr, $url, $test_name);

        $test_name = 'a user who may not change gets no suggestions but the login message';
        $msg = new user_message();
        $this->set_blocked_user();
        $url = $ui->url_with_word_suggestions($url_sug, $msg, false);
        $has_msg = $msg->has_msg_id(msg_id::CHANGE_LOGIN_REQUIRED);
        $this->assertSame($url_arr, $url, $test_name);
        $this->assertTrue($has_msg, $test_name);
    }

    public function test_url_with_wikipedia_refresh(): void
    {
        $test_name = 'the wikipedia refresh of a user who may not change is answered with the login message';
        $ui = new frontend();
        $msg = new user_message();
        $this->set_blocked_user();
        $url_arr = [url_var::MASK => views::WORD, url_var::ID => word_names::MATH_ID];
        $url_ref = $url_arr + [url_var::REFRESH => url_var::REFRESH_WIKIPEDIA];
        $url = $ui->url_with_wikipedia_refresh($url_ref, $msg, false);
        $has_msg = $msg->has_msg_id(msg_id::CHANGE_LOGIN_REQUIRED);
        $this->assertSame($url_arr, $url, $test_name);
        $this->assertTrue($has_msg, $test_name);

        $test_name = 'in the test mode the url of a wikipedia refresh is unchanged';
        $url = $ui->url_with_wikipedia_refresh($url_ref, $msg, true);
        $this->assertSame($url_ref, $url, $test_name);

        $test_name = 'a url with another refresh is unchanged';
        $url_wd = $url_arr + [url_var::REFRESH => url_var::REFRESH_WIKIDATA];
        $url = $ui->url_with_wikipedia_refresh($url_wd, $msg, false);
        $this->assertSame($url_wd, $url, $test_name);
    }

    public function test_url_with_wikidata_refresh(): void
    {
        $test_name = 'the wikidata refresh of a word opens the import preview of the word';
        $ui = new frontend();
        $msg = new user_message();
        $url_arr = [url_var::MASK => views::WORD, url_var::ID => word_names::MATH_ID];
        $url_ref = $url_arr + [url_var::REFRESH => url_var::REFRESH_WIKIDATA];
        $url = $ui->url_with_wikidata_refresh($url_ref, $msg, false);
        $exp = [
            url_var::MASK => views::IMPORT_PREVIEW,
            url_var::PHRASE => word_names::MATH_ID,
            url_var::BACK . url_var::MASK => views::WORD,
            url_var::BACK . url_var::ID => word_names::MATH_ID,
        ];
        $this->assertSame($exp, $url, $test_name);

        $test_name = 'in the test mode the url of a wikidata refresh is unchanged';
        $url = $ui->url_with_wikidata_refresh($url_ref, $msg, true);
        $this->assertSame($url_ref, $url, $test_name);

        $test_name = 'the wikidata refresh of a user who may not change is answered with the login message';
        $msg = new user_message();
        $this->set_blocked_user();
        $url = $ui->url_with_wikidata_refresh($url_ref, $msg, false);
        $has_msg = $msg->has_msg_id(msg_id::CHANGE_LOGIN_REQUIRED);
        $this->assertSame($url_arr, $url, $test_name);
        $this->assertTrue($has_msg, $test_name);
    }

    public function test_calculator_added_text(): void
    {
        $test_name = 'the confirmation of an added instance names the label of the instance';
        $this->set_id_translator();
        $ui = new frontend();
        $txt_vars = $ui->calculator_added_text(
            [url_var::NAME . self::FIELD_MATH => word_names::MATH], self::FIELD_MATH);
        $this->assertSame(self::ADDED_MATH, $txt_vars, $test_name);

        $test_name = 'the confirmation of an added instance without label names no label';
        $txt_vars = $ui->calculator_added_text([], self::FIELD_MATH);
        $this->assertSame(self::ADDED_WITHOUT_LABEL, $txt_vars, $test_name);
    }

    public function test_calculator_removed_text(): void
    {
        $test_name = 'the confirmation of a removed instance names the escaped label of the instance';
        $this->set_id_translator();
        $ui = new frontend();
        $txt_vars = $ui->calculator_removed_text(
            [url_var::NAME . self::FIELD_MATH => self::LABEL_HTML], self::FIELD_MATH);
        $this->assertSame(self::REMOVED_ESCAPED, $txt_vars, $test_name);

        $test_name = 'the confirmation of a removed instance without label names no label';
        $txt_vars = $ui->calculator_removed_text([], self::FIELD_MATH);
        $this->assertSame(self::REMOVED_WITHOUT_LABEL, $txt_vars, $test_name);
    }

    public function test_get_user(): void
    {
        $test_name = 'the frontend creates a new user without database id';
        $ui = new frontend();
        $usr_id = $ui->get_user()->id();
        $this->assertSame(0, $usr_id, $test_name);

        $test_name = '... and without name';
        $usr_name = $ui->get_user()->name_or_null();
        $this->assertNull($usr_name, $test_name);
    }

    public function test_url_to_html_without_view_cache(): void
    {
        global $sys;

        // the page is then only the error text, which url_to_html_cached must not cache for the next request;
        // a page with a loaded view cache keeps its message ok (system_view_ui_tests: "the data of the start page
        // loads without a problem")
        $test_name = 'a page without a loaded view cache sets its message to not ok';
        $sys = $this->busy_log_writer();
        $msg = new user_message();
        $ui = new frontend();
        $ui->url_to_html([url_var::MASK => views::ABOUT_ID], $msg);
        $this->assertFalse($msg->is_ok(), $test_name);

        $test_name = '... and counts the missing cache as an internal error';
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);

        // the components read the types from the request cache of the page, so a loaded view cache is not enough
        $test_name = '... and also a page whose request cache has no types';
        $sys = $this->busy_log_writer();
        $msg = new user_message();
        $ui = new frontend();
        $ui->set_type_cache();
        $ui->url_to_html([url_var::MASK => views::ABOUT_ID], $msg, new data_object());
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    /**
     * a writer of the system log that is busy, because writing the log needs the db consts of env.php,
     * so it drops the log entry but counts the error; with time sections that a page render switches and
     * without the types of the backend, so that the url of a view finds no view code id
     * @return object the system object with only the vars that log_err and url_to_html read and write
     */
    private function busy_log_writer(): object
    {
        return (object)[
            'log_writing' => true,
            'log_dropped' => 0,
            'echo_errors' => false,
            'api_answer' => false,
            'errors' => 0,
            'error_texts' => [],
            'error_links' => [],
            'typ_lst' => null,
            'times' => new class {
                public function switch(string $typ = '', bool $do_snap = false): void
                {
                }
            },
        ];
    }

    /**
     * a translator that shows the message id, so that no confirmation depends on a language
     */
    private function set_id_translator(): void
    {
        global $mtr;
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }

    /**
     * a user of whom only the ip is known as the user of the request, who may not change anything
     */
    private function set_blocked_user(): void
    {
        global $ui_sys;
        $msg = new user_message();
        $typ_lst = new type_list();
        $typ_lst->set_from_json_array([
            [
                json_fields::ID => user_profiles::NORMAL_ID,
                json_fields::CODE_ID => user_profiles::IP_ONLY,
                json_fields::NAME => user_profiles::NORMAL_NAME,
            ],
        ], $msg);
        $usr = new user();
        $usr->api_mapper([json_fields::ID => 0, json_fields::PROFILE_ID => user_profiles::NORMAL_ID], $msg);
        $ui_sys = (object)['usr' => $usr, 'typ_lst_cache' => (object)['usr_pro' => $typ_lst]];
    }
}
