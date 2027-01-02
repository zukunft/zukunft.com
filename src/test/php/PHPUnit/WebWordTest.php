<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebWordTest extends TestCase
{
    // the hidden field with the measure type as the opening value of the phrase type (see db_object::add_pre_value)
    private const string PRE_MEASURE_TYPE = 'name="' . url_var::PRE . url_var::PHRASE_TYPE . '" value="'
        . phrase_types::MEASURE_ID . '"';
    // the id of view_types.csv, for which view_types has only the code id
    private const int VIEW_TYPE_ENTRY_ID = 2;

    private mixed $ui_sys_keep = null;
    private mixed $mtr_keep = null;
    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        global $sys;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->mtr_keep = $mtr ?? null;
        $this->sys_keep = $sys ?? null;
        // the selectors label their fields in the system language
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        global $sys;
        $ui_sys = $this->ui_sys_keep;
        $mtr = $this->mtr_keep;
        $sys = $this->sys_keep;
    }

    public function test_math(): void
    {
        $test_name = 'the fixed word mathematics has the id and the name of the shared const';
        $wrd = new word();
        $wrd_math = $wrd->math();
        $wrd_id = $wrd_math->id();
        $wrd_name = $wrd_math->name();
        $this->assertSame(words::MATH_ID, $wrd_id, $test_name);
        $this->assertSame(words::MATH, $wrd_name, $test_name);

        $test_name = 'the word that is asked for mathematics keeps its own id and name';
        $wrd = new word();
        $wrd->set_id(word_names::ZH_ID);
        $wrd->set_name(word_names::ZH);
        $wrd->math();
        $wrd_id = $wrd->id();
        $wrd_name = $wrd->name();
        $this->assertSame(word_names::ZH_ID, $wrd_id, $test_name);
        $this->assertSame(word_names::ZH, $wrd_name, $test_name);
    }

    public function test_is_in_use(): void
    {
        $test_name = 'a word with a usage is in use';
        $wrd = $this->named_word(word_names::ZH_ID, word_names::ZH);
        $wrd->usage = 1;
        $in_use = $wrd->is_in_use();
        $this->assertTrue($in_use, $test_name);

        $test_name = 'a word that a related phrase links is in use';
        $msg = new user_message();
        $wrd = $this->named_word(word_names::ZH_ID, word_names::ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_city, $msg);
        $wrd->phr_lst = $phr_lst;
        $in_use = $wrd->is_in_use();
        $this->assertTrue($in_use, $test_name);

        $test_name = 'a word without usage and without related objects is not in use';
        $wrd = $this->named_word(word_names::ZH_ID, word_names::ZH);
        $in_use = $wrd->is_in_use();
        $this->assertFalse($in_use, $test_name);
    }

    public function test_sandbox_fld_order(): void
    {
        $test_name = 'the change preview shows the word fields in the order of the word field list';
        $wrd = new word();
        $fld_lst = $wrd->sandbox_fld_order();
        $this->assertSame(word_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'the change preview does not show the word id';
        $fld_lst = $wrd->sandbox_fld_order();
        $this->assertNotContains(word_fields::FLD_ID, $fld_lst, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the name of a word is changed by the name url var';
        $wrd = new word();
        $url_map = $wrd->db_fld_to_url();
        $url_key = $url_map[word_fields::FLD_NAME];
        $this->assertSame(url_var::NAME, $url_key, $test_name);

        $test_name = 'the id of a word is not changed by an url var';
        $url_map = $wrd->db_fld_to_url();
        $this->assertArrayNotHasKey(word_fields::FLD_ID, $url_map, $test_name);
    }

    public function test_phrase_type_selector(): void
    {
        $test_name = 'the phrase type of a word is preselected and sent as the opening value';
        global $sys;
        $msg = new user_message();
        $typ_lst = WebPhraseFixture::phrase_type_cache();
        $wrd = $this->named_word(word_names::KWH_ID, word_names::KWH);
        $wrd->set_type_id(phrase_types::MEASURE_ID);
        $sel_html = $wrd->phrase_type_selector(views::WORD_EDIT, $msg, $typ_lst);
        $this->assertStringContainsString(self::PRE_MEASURE_TYPE, $sel_html, $test_name);

        $test_name = 'without the phrase types a word has no type selector and the missing types are reported';
        $sys = $this->busy_log_writer();
        $sel_html = $wrd->phrase_type_selector(views::WORD_EDIT, $msg, new type_lists());
        $err_cnt = $sys->errors;
        $this->assertSame('', $sel_html, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_dsp_type_selector(): void
    {
        $test_name = 'the type of a normal word can be changed e.g. to a measure unit';
        global $ui_sys;
        $msg = new user_message();
        $dto = $this->formula_link_type_cache();
        $ui_sys = $dto;
        $typ_lst = $dto->typ_lst_cache;
        $wrd = $this->named_word(word_names::MATH_ID, word_names::MATH);
        $wrd->set_type_id(phrase_types::NORMAL_ID);
        $sel_html = $wrd->dsp_type_selector(views::WORD_EDIT, $msg, '', $typ_lst);
        $this->assertStringContainsString(phrase_types::MEASURE_NAME, $sel_html, $test_name);

        $test_name = 'the type of a word that links a formula is shown, but cannot be changed';
        $wrd = $this->named_word(word_names::PRIOR_ID, word_names::PRIOR_NAME);
        $wrd->set_type_id(phrase_types::FORMULA_LINK_ID);
        $sel_html = $wrd->dsp_type_selector(views::WORD_EDIT, $msg, '', $typ_lst);
        $this->assertStringNotContainsString(phrase_types::MEASURE_NAME, $sel_html, $test_name);
    }

    public function test_phrase_selector(): void
    {
        $test_name = 'the phrase selector of a word offers the phrases of the list';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY), $msg);
        $wrd = new word();
        $sel_html = $wrd->phrase_selector($phr_lst, url_var::PHRASE, views::WORD_EDIT);
        $this->assertStringContainsString(word_names::CITY, $sel_html, $test_name);

        $test_name = 'the phrase selector of an empty list offers no phrase';
        $sel_html = $wrd->phrase_selector(new phrase_list(), url_var::PHRASE, views::WORD_EDIT);
        $this->assertStringNotContainsString(word_names::CITY, $sel_html, $test_name);
    }

    public function test_view_selector(): void
    {
        $test_name = 'the view selector of a word offers the phrase views';
        global $ui_sys;
        $ui_sys = $this->view_type_cache();
        $msg = new user_message();
        $msk_lst = $this->view_list();
        $wrd = $this->named_word(word_names::MATH_ID, word_names::MATH);
        $sel_html = $wrd->view_selector(views::WORD_EDIT, $msk_lst, $msg);
        $this->assertStringContainsString(views::CALCULATOR_NAME, $sel_html, $test_name);

        $test_name = '... but not the system views';
        $sel_html = $wrd->view_selector(views::WORD_EDIT, $msk_lst, $msg);
        $this->assertStringNotContainsString(views::START_NAME, $sel_html, $test_name);
    }

    public function test_url_with_suggestions(): void
    {
        $test_name = 'the suggestions keep the url keys that are numbers for php';
        global $ui_sys;
        $msg = new user_message();
        $ui_sys = WebPhraseFixture::request_cache();
        $ui_sys->typ_lst_cache->set_ref_types([
            WebSmallFixture::type_json(ref_types::WIKIDATA_ID, ref_types::WIKIDATA, ref_types::WIKIDATA_NAME)
            + [json_fields::DESCRIPTION => null],
        ], $msg);
        $wrd = new word();
        $url_arr = [url_var::NAME => word_names::ZH, url_var::PRE . url_var::EXCLUDED => url_var::TRUE];
        $url = $wrd->url_with_suggestions($url_arr, $msg);
        $this->assertSame($url_arr, $url, $test_name);

        $test_name = '... but not the process step, because the add view is shown first';
        $url = $wrd->url_with_suggestions($url_arr + [url_var::STEP => url_var::STEP_CONFIRM], $msg);
        $this->assertSame($url_arr, $url, $test_name);
    }

    /**
     * @return data_object the request cache of WebPhraseFixture with the phrase type of the words that link formulas
     */
    private function formula_link_type_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts of the type selector read
        $dto = WebPhraseFixture::request_cache();
        $dto->typ_lst_cache->phr_typ->set_from_json_array([
            WebSmallFixture::type_json(
                phrase_types::FORMULA_LINK_ID, phrase_types::FORMULA_LINK, phrase_types::FORMULA_LINK_NAME),
        ], $msg);
        return $dto;
    }

    /**
     * @return data_object the request cache with the default view type and the entry type of the system views
     */
    private function view_type_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts of the view selector read
        $dto = WebPhraseFixture::request_cache();
        $dto->typ_lst_cache->set_view_types([
            WebSmallFixture::type_json(view_types::DEFAULT_ID, view_types::DEFAULT, view_types::DEFAULT_NAME),
            WebSmallFixture::type_json(self::VIEW_TYPE_ENTRY_ID, view_types::ENTRY, view_types::ENTRY),
        ], $msg);
        return $dto;
    }

    /**
     * @return view_list the start view, which is a system view, and the calculator, which is a phrase view
     */
    private function view_list(): view_list
    {
        $msg = new user_message(); // not reported: a fixture, whose views the asserts of the view selector read
        $msk_lst = new view_list();
        $msk_lst->add($this->typed_view(views::START_ID, views::START_NAME, self::VIEW_TYPE_ENTRY_ID), $msg);
        $msk_lst->add($this->typed_view(views::CALCULATOR_ID, views::CALCULATOR_NAME, view_types::DEFAULT_ID), $msg);
        return $msk_lst;
    }

    /**
     * @param int $id the id of the view
     * @param string $name the name of the view
     * @param int $type_id the id of the view type
     * @return view the view with the id, the name and the type
     */
    private function typed_view(int $id, string $name, int $type_id): view
    {
        $msk = new view();
        $msk->set_id($id);
        $msk->set_name($name);
        $msk->set_type_id($type_id);
        return $msk;
    }

    /**
     * a writer of the system log that is busy, because writing the log needs the db consts of env.php,
     * so it drops the log entry but counts the error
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
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @return word the word as the api sends it without related objects
     */
    private function named_word(int $id, string $name): word
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        return $wrd;
    }
}
