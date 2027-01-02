<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_page;
use Zukunft\ZukunftCom\main\php\web\helper\config_tree;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebSystemPageTest extends TestCase
{
    // the texts of the pages as the translator of this test shows them
    private const string ERRORS_DENIED = msg_id::ERROR_UPDATE_PERMISSION_DENIED->value;
    private const string ERRORS_NONE = msg_id::ERROR_UPDATE_NO_OPEN->value;
    private const string OVERWRITES_NONE = msg_id::ALL_USER_OVERWRITES_NONE->value;
    // the hosts that the script of the formula editor fills
    private const string SELECTOR_HOST = html_base::ID . '="' . system_page::FORMULA_SELECTOR_HOST_ID . '"';
    private const string COMPARE_HOST = html_base::ID . '="' . system_page::FORMULA_COMPARE_HOST_ID . '"';
    // the field of the wikidata id and the name of the submit of a form that writes
    private const string KEY_FIELD = html_base::NAME . '="' . url_var::EXTERNAL_KEY . '"';
    private const string SUBMIT_FIELD = html_base::NAME . '="' . url_var::POST_SUBMIT . '"';
    // a key of the configuration tree that matches the search and the start of any match
    private const string SELECT_MARKED = '<' . html_base::MARK . '>' . words::SELECT . '</' . html_base::MARK . '>';
    private const string MARK_START = '<' . html_base::MARK . '>';
    // the hidden field of the action that clears the cache of all users
    private const string CLEAR_CACHE_FIELD = html_base::NAME . '="' . url_var::ACTION . '" '
        . html_base::VALUE . '="' . url_var::ACTION_CLEAR_CACHE . '"';

    // a url key that would end the html attribute and add a script
    private const string KEY_QUOTE = '"><script>';

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // without the cache of the request a view is named by its code id and the calculator may use javascript
        $ui_sys = null;
        // a translator that shows the message id, so that no page text depends on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_title_with_object_name(): void
    {
        $test_name = 'the title names the object of the page';
        $sys_page = new system_page();
        $wrd = $this->math_word();
        $title_html = $sys_page->title_with_object_name(msg_id::SYSTEM_TITLE_USER, $wrd);
        $this->assertStringContainsString(word_names::MATH, $title_html, $test_name);

        $test_name = 'a component without the object word shows no title';
        $title_html = $sys_page->title_with_object_name(null, $wrd);
        $this->assertSame('', $title_html, $test_name);
    }

    public function test_view_title(): void
    {
        $test_name = 'the title of a page is the name of its view';
        $sys_page = new system_page();
        $dto = new data_object();
        $dto->msk = $this->word_view();
        $title_html = $sys_page->view_title(views::WORD_ID, $dto);
        $this->assertStringContainsString(views::WORD_NAME, $title_html, $test_name);

        $test_name = 'the component of another view shows no title';
        $title_html = $sys_page->view_title(views::START_ID, $dto);
        $this->assertSame('', $title_html, $test_name);
    }

    public function test_error_update(): void
    {
        $test_name = 'an admin without open errors is told that there are none';
        $msg = new user_message();
        $this->set_profile_cache();
        $sys_page = new system_page();
        $usr = WebUserFixture::admin($msg);
        $page_html = $sys_page->error_update($msg, null, $usr);
        $this->assertStringContainsString(self::ERRORS_NONE, $page_html, $test_name);

        $test_name = 'a user who is no admin is told that the errors are only for an admin';
        $usr = WebUserFixture::ip_only($msg);
        $page_html = $sys_page->error_update($msg, null, $usr);
        $this->assertStringContainsString(self::ERRORS_DENIED, $page_html, $test_name);
    }

    public function test_formula_editor_selector(): void
    {
        $test_name = 'the page of a phrase gets the host of the formula selector';
        $msg = new user_message();
        $sys_page = new system_page();
        $wrd = $this->math_word();
        $host_html = $sys_page->formula_editor_selector($wrd, $msg);
        $this->assertStringContainsString(self::SELECTOR_HOST, $host_html, $test_name);

        $test_name = 'a page without phrase gets no host of the formula selector';
        $host_html = $sys_page->formula_editor_selector(null, $msg);
        $this->assertSame('', $host_html, $test_name);
    }

    public function test_formula_result_compare(): void
    {
        $test_name = 'the page of a phrase gets the host of the result compare';
        $msg = new user_message();
        $sys_page = new system_page();
        $wrd = $this->math_word();
        $host_html = $sys_page->formula_result_compare($wrd, $msg);
        $this->assertStringContainsString(self::COMPARE_HOST, $host_html, $test_name);

        $test_name = 'a page without phrase gets no host of the result compare';
        $host_html = $sys_page->formula_result_compare(null, $msg);
        $this->assertSame('', $host_html, $test_name);
    }

    public function test_login_body(): void
    {
        $test_name = 'the login form carries the back target';
        $session = $_SESSION ?? null;
        $page_html = new system_page()->login_body($this->back_url());
        $_SESSION = $session;
        $this->assert_back_fields($page_html, $test_name);
    }

    public function test_signup_body(): void
    {
        $test_name = 'the signup form carries the back target';
        $page_html = new system_page()->signup_body($this->back_url());
        $this->assert_back_fields($page_html, $test_name);
    }

    public function test_wikidata_key_form(): void
    {
        $test_name = 'the admin enters the wikidata id of the entity to import';
        $sys_page = new system_page();
        $form_html = $sys_page->wikidata_key_form();
        $this->assertStringContainsString(self::KEY_FIELD, $form_html, $test_name);

        $test_name = 'the form only opens the preview, so it has no submit that writes';
        $form_html = $sys_page->wikidata_key_form();
        $this->assertStringNotContainsString(self::SUBMIT_FIELD, $form_html, $test_name);
    }

    public function test_import_preview(): void
    {
        $test_name = 'a url without phrase and wikidata id asks for the wikidata id';
        $msg = new user_message();
        $sys_page = new system_page();
        $prv_html = $sys_page->import_preview($msg, [], true);
        $this->assertStringContainsString(self::KEY_FIELD, $prv_html, $test_name);

        $test_name = 'a url with a wikidata id shows the preview instead of the form';
        $url_arr = [url_var::EXTERNAL_KEY => refs::ZURICH_CITY_WIKIDATA_KEY];
        $prv_html = $sys_page->import_preview($msg, $url_arr, true);
        $this->assertStringNotContainsString(self::KEY_FIELD, $prv_html, $test_name);
    }

    public function test_sandbox(): void
    {
        $test_name = 'the sandbox page without requesting user says that nothing has been changed';
        $msg = new user_message();
        $sys_page = new system_page();
        $log_lst = new change_log_list();
        $sbx_html = $sys_page->sandbox($msg, $log_lst, true, []);
        $this->assertSame(self::OVERWRITES_NONE, $sbx_html, $test_name);
    }

    public function test_api_status_script(): void
    {
        $test_name = 'a page that calls the api loads the script of the status lines';
        $sys_page = new system_page();
        $script_html = $sys_page->api_status_script();
        $this->assertStringContainsString(files::API_STATUS_SCRIPT, $script_html, $test_name);
    }

    public function test_config_tree(): void
    {
        $test_name = 'the search of the url is marked in the tree and an admin can clear the cache';
        $msg = new user_message();
        $this->set_profile_cache();
        $msg->usr = WebUserFixture::admin($msg);
        $sys_page = new system_page();
        $url_arr = [url_var::PATTERN => words::SELECT];
        $page_html = $sys_page->config_tree($msg, $url_arr, true, $this->user_tree());
        $this->assertStringContainsString(self::SELECT_MARKED, $page_html, $test_name);
        $this->assertStringContainsString(self::CLEAR_CACHE_FIELD, $page_html, $test_name);

        $test_name = 'without search and user nothing is marked and the cache cannot be cleared';
        $msg->usr = null;
        $page_html = $sys_page->config_tree($msg, [], true, $this->user_tree());
        $this->assertStringNotContainsString(self::MARK_START, $page_html, $test_name);
        $this->assertStringNotContainsString(self::CLEAR_CACHE_FIELD, $page_html, $test_name);
    }

    /**
     * @return array a url with a back var that has a text as key, a number, html code and a list as value
     */
    private function back_url(): array
    {
        return [
            url_var::BACK . url_var::MASK => views::WORD_ID,
            url_var::BACK . url_var::EXCLUDED => url_var::TRUE,
            url_var::BACK . self::KEY_QUOTE => '',
            url_var::BACK . url_var::ID => [word_names::MATH_ID],
        ];
    }

    /**
     * @param string $page_html the html code of the form that has been created with back_url
     * @param string $test_name what the form should do
     */
    private function assert_back_fields(string $page_html, string $test_name): void
    {
        $html = new html_base();
        $field = $html->form_hidden(url_var::BACK . url_var::MASK, (string)views::WORD_ID);
        $this->assertStringContainsString($field, $page_html, $test_name);
        $field = $html->form_hidden(url_var::BACK . url_var::EXCLUDED, url_var::TRUE);
        $this->assertStringContainsString($field, $page_html, $test_name . ' with a number as key');
        $this->assertStringNotContainsString(self::KEY_QUOTE, $page_html, $test_name . ' without html code');
        $this->assertStringNotContainsString(
            htmlspecialchars(self::KEY_QUOTE), $page_html, $test_name . ' without a key that is no url var');
        $list_name = html_base::NAME . '="' . url_var::BACK . url_var::ID . '"';
        $this->assertStringNotContainsString($list_name, $page_html, $test_name . ' without a list');
    }

    /**
     * @return word the word mathematics as the phrase of a page
     */
    private function math_word(): word
    {
        return WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH)->obj();
    }

    /**
     * @return config_tree the configuration tree with the user settings, which have a select key
     */
    private function user_tree(): config_tree
    {
        return new config_tree([
            [
                json_fields::NAME => words::USER,
                json_fields::CONFIG_CHILDREN => [[json_fields::NAME => words::SELECT]],
            ],
        ]);
    }

    /**
     * @return view the default view of a word as the view of the page
     */
    private function word_view(): view
    {
        $msk = new view();
        $msk->set_id(views::WORD_ID);
        $msk->set_name(views::WORD_NAME);
        return $msk;
    }

    /**
     * fill the cache of the request with the user profiles, which decide whether a user is an admin
     */
    private function set_profile_cache(): void
    {
        global $ui_sys;
        $ui_sys = (object)['typ_lst_cache' => WebUserFixture::type_cache()];
    }
}
