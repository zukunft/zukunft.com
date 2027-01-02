<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebDbObjectTest extends TestCase
{
    // the url of the main script with the view, which is named by its code id without the view cache
    private const string URL_VIEW = rest_ctrl::PATH_FIXED . rest_ctrl::URL_MAIN_SCRIPT . rest_ctrl::EXT
        . url_var::PAR . url_var::MASK . url_var::EQ;
    // the url to edit the word pi and the url to add a word, which has no id yet
    private const string URL_PI_EDIT = self::URL_VIEW . views::WORD_EDIT
        . url_var::ADD . url_var::ID . url_var::EQ . word_names::PI_ID;
    private const string URL_WORD_ADD = self::URL_VIEW . views::WORD_ADD_DETAIL;
    // the text that the base object shows instead of the user expression of a formula
    private const string MISSING_USER_EXPRESSION = 'Missing user expression';
    // the start of the error that a url to change an object without its id gets
    private const string MISSING_ID = 'Mandatory field id missing in form url array';

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        // without the view cache a url names the view by its code id
        $ui_sys = null;
        $sys = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
    }

    public function test_pre_value(): void
    {
        $test_name = 'the opening db value of a field is taken from the url';
        $dbo = $this->edited_object();
        $pre_name = $dbo->pre_value(url_var::NAME);
        $this->assertSame(word_names::PI, $pre_name, $test_name);

        $test_name = 'a field without opening db value in the url has no pre value';
        $pre_txt = $dbo->pre_value(url_var::DESCRIPTION);
        $this->assertNull($pre_txt, $test_name);
    }

    public function test_is_cleared(): void
    {
        $test_name = 'a field that the form has opened with a value and sends empty is cleared';
        $dbo = $this->edited_object();
        $is_clr = $dbo->is_cleared(url_var::NAME);
        $this->assertTrue($is_clr, $test_name);

        $test_name = 'a field that the form sends with a value is not cleared';
        $is_clr = $dbo->is_cleared(url_var::DESCRIPTION);
        $this->assertFalse($is_clr, $test_name);
    }

    public function test_url_is_add_action(): void
    {
        $test_name = 'the create action adds a new object';
        $dbo = new db_object();
        $is_add = $dbo->url_is_add_action([url_var::ACTION => url_var::CRUD_CREATE]);
        $this->assertTrue($is_add, $test_name);

        $test_name = 'an add view without action adds a new object';
        $is_add = $dbo->url_is_add_action([url_var::MASK => views::WORD_ADD_DETAIL]);
        $this->assertTrue($is_add, $test_name);

        $test_name = 'the delete action overrules the add view';
        $url_arr = [url_var::ACTION => url_var::CRUD_DELETE, url_var::MASK => views::WORD_ADD_DETAIL];
        $is_add = $dbo->url_is_add_action($url_arr);
        $this->assertFalse($is_add, $test_name);

        $test_name = 'an edit view does not add a new object';
        $is_add = $dbo->url_is_add_action([url_var::MASK => views::WORD_EDIT]);
        $this->assertFalse($is_add, $test_name);
    }

    public function test_obj_url(): void
    {
        $test_name = 'the url of the view names the object by its id';
        $wrd = new word();
        $wrd->set_id(word_names::PI_ID);
        $url = $wrd->obj_url(views::WORD_EDIT);
        $this->assertSame(self::URL_PI_EDIT, $url, $test_name);

        $test_name = 'the url for an object without id names no object';
        $wrd = new word();
        $url = $wrd->obj_url(views::WORD_ADD_DETAIL);
        $this->assertSame(self::URL_WORD_ADD, $url, $test_name);
    }

    public function test_field_change_confirm_url(): void
    {
        $test_name = 'the link to undo an exclusion keeps the old value, whose url key is a number for php';
        $wrd = new word();
        $wrd->set_id(word_names::PI_ID);
        $url_arr = [url_var::CONFIG_PART => word_names::PI];
        $url = $wrd->field_change_confirm_url(fields::FLD_EXCLUDED, url_var::FALSE, url_var::TRUE, $url_arr);
        parse_str((string)parse_url($url, PHP_URL_QUERY), $pars);
        $this->assertSame(url_var::FALSE, $pars[url_var::EXCLUDED] ?? null, $test_name);
        $this->assertSame(url_var::TRUE, $pars[url_var::PRE . url_var::EXCLUDED] ?? null, $test_name);

        $test_name = '... and the other number keys of the url';
        $this->assertSame(word_names::PI, $pars[url_var::CONFIG_PART] ?? null, $test_name);

        $test_name = 'a field without url var has no link';
        $url = $wrd->field_change_confirm_url('', url_var::FALSE, url_var::TRUE, $url_arr);
        $this->assertSame('', $url, $test_name);
    }

    public function test_plural_name(): void
    {
        $test_name = 'the plural set by the user is used';
        $wrd = new word();
        $wrd->set_name(word_names::MATH);
        $wrd->plural = word_names::MATH_PLURAL;
        $plural = $wrd->plural_name();
        $this->assertSame(word_names::MATH_PLURAL, $plural, $test_name);

        $test_name = 'without a plural of the user the default language adds the plural suffix';
        $wrd = new word();
        $wrd->set_name(word_names::PI);
        $plural = $wrd->plural_name();
        $this->assertSame(word_names::PI . languages::DEFAULT_PLURAL_SUFFIX, $plural, $test_name);

        $test_name = 'without a plural of the user another language keeps the name';
        $plural = $wrd->plural_name(languages::TRANSLATE);
        $this->assertSame(word_names::PI, $plural, $test_name);
    }

    public function test_missing_overwrite(): void
    {
        global $sys;

        $test_name = 'the plural of the base object is an error text that names the class and is logged';
        $sys = $this->busy_log_writer();
        $dbo = new db_object();
        $plural = $dbo->get_plural();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(db_object::class, $plural, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the reverse of the base object is an error text that names the class and is logged';
        $sys = $this->busy_log_writer();
        $reverse = $dbo->reverse();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(db_object::class, $reverse, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the plural reverse of the base object is an error text that names the class and is logged';
        $sys = $this->busy_log_writer();
        $rev_plural = $dbo->plural_reverse();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(db_object::class, $rev_plural, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the formula name of the base object is an error text that names the class and is logged';
        $sys = $this->busy_log_writer();
        $frm_name = $dbo->formula_name();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(db_object::class, $frm_name, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the phrase name of the base object is an error text that names the class and is logged';
        $sys = $this->busy_log_writer();
        $phr_name = $dbo->phrase_name();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(db_object::class, $phr_name, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the doi of the base object is an error text that names the class and is logged';
        $sys = $this->busy_log_writer();
        $doi = $dbo->doi();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(db_object::class, $doi, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the base object is not used and its missing usage counter is logged';
        $sys = $this->busy_log_writer();
        $usage = $dbo->get_usage();
        $err_cnt = $sys->errors;
        $this->assertSame(0, $usage, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_missing_overwrite_of_child(): void
    {
        global $sys;

        $test_name = 'a reference has no plural and logs the missing overwrite of its class';
        $sys = $this->busy_log_writer();
        $ref = new ref();
        $plural = $ref->get_plural();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(ref::class, $plural, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'a reference has no reverse and logs the missing overwrite of its class';
        $sys = $this->busy_log_writer();
        $reverse = $ref->reverse();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(ref::class, $reverse, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'a reference has no plural reverse and logs the missing overwrite of its class';
        $sys = $this->busy_log_writer();
        $rev_plural = $ref->plural_reverse();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(ref::class, $rev_plural, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'a reference has no formula name and logs the missing overwrite of its class';
        $sys = $this->busy_log_writer();
        $frm_name = $ref->formula_name();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(ref::class, $frm_name, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'a reference has no phrase name and logs the missing overwrite of its class';
        $sys = $this->busy_log_writer();
        $phr_name = $ref->phrase_name();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(ref::class, $phr_name, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'a reference has no doi and logs the missing overwrite of its class';
        $sys = $this->busy_log_writer();
        $doi = $ref->doi();
        $err_cnt = $sys->errors;
        $this->assertStringContainsString(ref::class, $doi, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_url(): void
    {
        global $sys;

        $test_name = 'the url of the base object is an error text that names the class';
        $sys = $this->busy_log_writer();
        $dbo = new db_object();
        $url = $dbo->url();
        $this->assertStringContainsString(db_object::class, $url, $test_name);

        $test_name = 'a word has no url and logs the missing overwrite';
        $sys = $this->busy_log_writer();
        $wrd = new word();
        $wrd->url();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the id of the url is the id of the object';
        $msg = new user_message();
        $dbo = new db_object();
        $dbo->url_mapper([url_var::ID => word_names::PI_ID], $msg);
        $dbo_id = $dbo->id();
        $this->assertSame(word_names::PI_ID, $dbo_id, $test_name);

        $test_name = 'the url to change an object without its id reports the missing id';
        $dbo->url_mapper([url_var::MASK => views::WORD_EDIT], $msg);
        $err_txt = $msg->get_last_message();
        $this->assertStringContainsString(self::MISSING_ID, $err_txt, $test_name);
    }

    public function test_api_par_from_url(): void
    {
        $test_name = 'the base object asks the backend for no additional api parameter';
        $dbo = new db_object();
        $api_par = $dbo->api_par_from_url([url_var::ID => word_names::PI_ID]);
        $this->assertSame([], $api_par, $test_name);

        $test_name = 'a word does not ask the backend to recalculate the entered values';
        $wrd = new word();
        $api_par = $wrd->api_par_from_url([url_var::REFRESH => url_var::REFRESH_LATEX]);
        $this->assertSame([], $api_par, $test_name);
    }

    public function test_need_all(): void
    {
        $test_name = 'the base object is calculated also if some values are missing';
        $dbo = new db_object();
        $need_all = $dbo->need_all();
        $this->assertFalse($need_all, $test_name);

        $test_name = 'a reference does not overwrite that it is calculated also if some values are missing';
        $ref = new ref();
        $need_all = $ref->need_all();
        $this->assertFalse($need_all, $test_name);
    }

    public function test_user_expression(): void
    {
        $test_name = 'the base object shows that the user expression is missing';
        $dbo = new db_object();
        $usr_exp = $dbo->user_expression();
        $this->assertSame(self::MISSING_USER_EXPRESSION, $usr_exp, $test_name);

        $test_name = 'a reference has no user expression and shows that it is missing';
        $ref = new ref();
        $usr_exp = $ref->user_expression();
        $this->assertSame(self::MISSING_USER_EXPRESSION, $usr_exp, $test_name);
    }

    public function test_sandbox_fld_order(): void
    {
        $test_name = 'the change preview of a reference starts with the external key, the first field of its form';
        $ref = new ref();
        $fld_lst = $ref->sandbox_fld_order();
        $first_fld = $fld_lst[0];
        $this->assertSame(ref_fields::FLD_EX_KEY, $first_fld, $test_name);

        $test_name = 'an object without editable url fields has no field order';
        $vrb = new verb();
        $fld_lst = $vrb->sandbox_fld_order();
        $this->assertSame([], $fld_lst, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the base object has no field that a form can post';
        $dbo = new db_object();
        $fld_map = $dbo->db_fld_to_url();
        $this->assertSame([], $fld_map, $test_name);

        $test_name = 'a verb does not overwrite the base object and has no field that a form can post';
        $vrb = new verb();
        $fld_map = $vrb->db_fld_to_url();
        $this->assertSame([], $fld_map, $test_name);
    }

    /**
     * a writer of the system log that is busy, because writing the log needs the db consts of env.php,
     * so that a logged error is only counted
     * @return object the system object with only the vars that log_err reads and writes
     */
    private function busy_log_writer(): object
    {
        return (object)[
            'log_writing' => true,
            'log_dropped' => 0,
            'echo_errors' => false,
            'errors' => 0,
            'error_texts' => [],
            'error_links' => [],
        ];
    }

    /**
     * @return db_object an object whose edit form has been opened with the name pi and sent with an empty name
     */
    private function edited_object(): db_object
    {
        $msg = new user_message(); // not reported: a fixture, whose pre values the asserts read
        $dbo = new db_object();
        $dbo->url_mapper([
            url_var::ID => word_names::PI_ID,
            url_var::NAME => '',
            url_var::PRE . url_var::NAME => word_names::PI,
            url_var::DESCRIPTION => word_names::PI_COM,
        ], $msg);
        return $dbo;
    }
}
