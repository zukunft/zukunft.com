<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;

final class WebRefTest extends TestCase
{
    // the time zone of the pod in the page time test, so that the shown time does not depend on the test machine
    private const string PAGE_TIME_ZONE = 'UTC';
    // the dummy page time in this time zone and in the default date time format of the frontend config
    private const string PAGE_TIME_TEXT = '26-12-2022 17:23';
    // the reference of pi as shown with its source
    private const string PI_BY_SIB = sources::SIB . ' ' . refs::PI_KEY;
    // the tip of the reference of pi with its type
    private const string PI_TIP = ref_types::WIKIDATA_NAME . ' ' . refs::PI_KEY;
    // the hidden field with the opening reference type, which the confirm view compares with the selected type
    private const string PRE_WIKIDATA = 'name="' . url_var::PRE . url_var::REF_TYPE
        . '" value="' . ref_types::WIKIDATA_ID . '"';
    // the ids of view_types.csv, for which view_types has only the code id
    private const int VIEW_TYPE_WORD_ID = 11;
    private const int VIEW_TYPE_REF_ID = 15;

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;
    private mixed $previousSys = null;
    private string $previousTimeZone = '';

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        global $sys;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $this->previousSys = $sys ?? null;
        $this->previousTimeZone = date_default_timezone_get();
        $ui_sys = (object)['typ_lst_cache' => $this->ref_type_cache()];
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        global $sys;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
        $sys = $this->previousSys;
        date_default_timezone_set($this->previousTimeZone);
    }

    public function test_type_url(): void
    {
        $test_name = 'the type url of a reference is the url of its type';
        $msg = new user_message();
        $ref = new ref();
        $ref->api_mapper([json_fields::ID => refs::PI_ID, json_fields::PREDICATE_ID => ref_types::WIKIDATA_ID], $msg);
        $url = $ref->type_url();
        $this->assertSame(ref_types::WIKIDATA_ITEM_URL, $url, $test_name);

        $test_name = 'a reference without type has no type url';
        $ref = new ref();
        $url = $ref->type_url();
        $this->assertSame('', $url, $test_name);
    }

    public function test_used_url(): void
    {
        $test_name = 'the url of the reference overwrites the url of its type';
        $msg = new user_message();
        $ref = new ref();
        $ref->api_mapper([
            json_fields::ID => refs::PI_ID,
            json_fields::URL => refs::PI_URL,
            json_fields::PREDICATE_ID => ref_types::WIKIDATA_ID,
        ], $msg);
        $url = $ref->used_url();
        $this->assertSame(refs::PI_URL, $url, $test_name);

        $test_name = 'a reference without own url uses the url of its type';
        $ref = new ref();
        $ref->api_mapper([json_fields::ID => refs::PI_ID, json_fields::PREDICATE_ID => ref_types::WIKIDATA_ID], $msg);
        $url = $ref->used_url();
        $this->assertSame(ref_types::WIKIDATA_ITEM_URL, $url, $test_name);

        $test_name = 'a reference without own url and without type has no url';
        $ref = new ref();
        $url = $ref->used_url();
        $this->assertSame('', $url, $test_name);
    }

    public function test_set_phrase(): void
    {
        $test_name = 'the phrase that is set is the phrase of the reference';
        $ref = new ref();
        $ref->set_phrase(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        $phr_id = $ref->phrase()->id();
        $this->assertSame(word_names::PI_ID, $phr_id, $test_name);

        $test_name = 'a reference whose phrase is set to null has an empty phrase';
        $ref->set_phrase(null);
        $phr_id = $ref->phrase()->id();
        $this->assertSame(0, $phr_id, $test_name);
    }

    public function test_has_phrase(): void
    {
        $test_name = 'a reference of pi has the phrase pi';
        $ref = new ref();
        $ref->set_phrase(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        $phr = WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI);
        $has_phr = $ref->has_phrase($phr);
        $this->assertTrue($has_phr, $test_name);

        $test_name = 'a reference of pi has not the phrase Zurich';
        $phr = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $has_phr = $ref->has_phrase($phr);
        $this->assertFalse($has_phr, $test_name);
    }

    public function test_source_name(): void
    {
        $test_name = 'the source name of a reference is the name of the source that the api sends';
        $msg = new user_message();
        $ref = new ref();
        $src_json = [json_fields::ID => sources::SIB_ID, json_fields::NAME => sources::SIB];
        $ref->api_mapper([json_fields::ID => refs::PI_ID, json_fields::SOURCE => $src_json], $msg);
        $src_name = $ref->source_name();
        $this->assertSame(sources::SIB, $src_name, $test_name);

        $test_name = 'a reference without source has no source name';
        $ref = new ref();
        $src_name = $ref->source_name();
        $this->assertNull($src_name, $test_name);
    }

    public function test_type_name(): void
    {
        $test_name = 'the type name of a reference is the name of its type in the type cache';
        $msg = new user_message();
        $ref = new ref();
        $ref->api_mapper([json_fields::ID => refs::PI_ID, json_fields::PREDICATE_ID => ref_types::WIKIDATA_ID], $msg);
        $typ_name = $ref->type_name();
        $this->assertSame(ref_types::WIKIDATA_NAME, $typ_name, $test_name);

        $test_name = 'a reference without type has no type name';
        $ref = new ref();
        $typ_name = $ref->type_name();
        $this->assertSame('', $typ_name, $test_name);
    }

    public function test_page_time_text(): void
    {
        $test_name = 'the time of the external page is shown in the time zone of the pod';
        global $ui_sys;
        $ui_sys->cfg = new config();
        date_default_timezone_set(self::PAGE_TIME_ZONE);
        $msg = new user_message();
        $ref = new ref();
        $ref->page_time = test_const::DUMMY_DATETIME;
        $time_txt = $ref->page_time_text($msg);
        $this->assertSame(self::PAGE_TIME_TEXT, $time_txt, $test_name);

        $test_name = 'a reference without page time shows no time';
        $ref = new ref();
        $time_txt = $ref->page_time_text($msg);
        $this->assertSame('', $time_txt, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the type of a reference is posted as the reference type url var';
        $ref = new ref();
        $fld_map = $ref->db_fld_to_url();
        $typ_var = $fld_map[ref_fields::FLD_TYPE];
        $this->assertSame(url_var::REF_TYPE, $typ_var, $test_name);

        $test_name = 'the id of a reference is no editable field';
        $fld_map = $ref->db_fld_to_url();
        $this->assertArrayNotHasKey(ref_fields::FLD_ID, $fld_map, $test_name);
    }

    public function test_url(): void
    {
        $test_name = 'the url of a reference is the url that the api sends';
        $msg = new user_message();
        $ref = new ref();
        $ref->api_mapper([json_fields::ID => refs::PI_ID, json_fields::URL => refs::PI_URL], $msg);
        $url = $ref->url();
        $this->assertSame(refs::PI_URL, $url, $test_name);

        $test_name = 'a reference without own url has no url';
        $ref = new ref();
        $url = $ref->url();
        $this->assertNull($url, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'a reference is shown by its source and its external key';
        $msg = new user_message();
        $ref = new ref();
        $src_json = [json_fields::ID => sources::SIB_ID, json_fields::NAME => sources::SIB];
        $ref_json = [json_fields::ID => refs::PI_ID, json_fields::EXTERNAL_KEY => refs::PI_KEY];
        $ref->api_mapper($ref_json + [json_fields::SOURCE => $src_json], $msg);
        $ref_txt = $ref->display();
        $this->assertSame(self::PI_BY_SIB, $ref_txt, $test_name);

        $test_name = 'a reference without source names no source';
        $ref = new ref();
        $ref->api_mapper($ref_json, $msg);
        $ref_txt = $ref->display();
        $this->assertStringNotContainsString(sources::SIB, $ref_txt, $test_name);
    }

    public function test_name_tip(): void
    {
        $test_name = 'the tip of a reference names its type and its external key';
        $msg = new user_message();
        $ref = new ref();
        $ref_json = [json_fields::ID => refs::PI_ID, json_fields::EXTERNAL_KEY => refs::PI_KEY];
        $ref->api_mapper($ref_json + [json_fields::PREDICATE_ID => ref_types::WIKIDATA_ID], $msg);
        $tip = $ref->name_tip();
        $this->assertSame(self::PI_TIP, $tip, $test_name);

        $test_name = 'the tip of a reference without type names no type';
        $ref = new ref();
        $ref->api_mapper($ref_json, $msg);
        $tip = $ref->name_tip();
        $this->assertStringNotContainsString(ref_types::WIKIDATA_NAME, $tip, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the url mapper sets the url of the reference';
        $msg = new user_message();
        $ref = new ref();
        $ref->url_mapper([url_var::ID => refs::PI_ID, url_var::URL => refs::PI_URL], $msg);
        $url = $ref->url();
        $this->assertSame(refs::PI_URL, $url, $test_name);

        $test_name = 'a url without the url var leaves the url of the reference empty';
        $ref = new ref();
        $ref->url_mapper([url_var::ID => refs::PI_ID, url_var::EXTERNAL_KEY => refs::PI_KEY], $msg);
        $url = $ref->url();
        $this->assertNull($url, $test_name);
    }

    public function test_ref_type_selector(): void
    {
        $test_name = 'the type selector sends the type of the reference as the opening value';
        global $mtr;
        $mtr = new Translator();
        $msg = new user_message();
        $ref = new ref();
        $ref->api_mapper([json_fields::ID => refs::PI_ID, json_fields::PREDICATE_ID => ref_types::WIKIDATA_ID], $msg);
        $typ_lst = $this->ref_type_cache();
        $sel_html = $ref->ref_type_selector(views::REF_EDIT, $typ_lst);
        $this->assertStringContainsString(self::PRE_WIKIDATA, $sel_html, $test_name);

        // a busy log writer only counts the error, so that it needs no database (see log_msg)
        $test_name = 'a missing type list is reported as an internal error';
        global $sys;
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $ref->ref_type_selector(views::REF_EDIT, null);
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_phrase_selector(): void
    {
        $test_name = 'the phrase selector offers the suggested phrases';
        global $mtr;
        $mtr = new Translator();
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI), $msg);
        $ref = new ref();
        $sel_html = $ref->phrase_selector($phr_lst, url_var::PHRASE, views::REF_EDIT);
        $this->assertStringContainsString(word_names::PI, $sel_html, $test_name);

        $test_name = 'without suggested phrases the selector offers no phrase';
        $phr_lst = new phrase_list();
        $sel_html = $ref->phrase_selector($phr_lst, url_var::PHRASE, views::REF_EDIT);
        $this->assertStringNotContainsString(word_names::PI, $sel_html, $test_name);
    }

    public function test_view_selector(): void
    {
        $test_name = 'the view selector of a reference offers the views for references';
        global $mtr;
        $mtr = new Translator();
        $msg = new user_message();
        $msk_lst = $this->ref_and_word_views($msg);
        $ref = new ref();
        $sel_html = $ref->view_selector(views::REF_EDIT, $msk_lst, $msg);
        $this->assertStringContainsString(views::REF, $sel_html, $test_name);

        $test_name = 'the view selector of a reference does not offer the views for words';
        $sel_html = $ref->view_selector(views::REF_EDIT, $msk_lst, $msg);
        $this->assertStringNotContainsString(views::WORD_NAME, $sel_html, $test_name);
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return view_list the view for references and the word view, whose types are added to the frontend cache
     */
    private function ref_and_word_views(user_message $msg): view_list
    {
        global $ui_sys;
        // the code id as the name of the view types and of the reference view, which have no name const
        $ui_sys->typ_lst_cache->set_view_types([
            WebSmallFixture::type_json(self::VIEW_TYPE_REF_ID, view_types::REF, view_types::REF),
            WebSmallFixture::type_json(self::VIEW_TYPE_WORD_ID, view_types::WORD, view_types::WORD),
        ], $msg);
        $msk_lst = new view_list();
        $msk_lst->add($this->view(views::REF_ID, views::REF, self::VIEW_TYPE_REF_ID), $msg);
        $msk_lst->add($this->view(views::WORD_ID, views::WORD_NAME, self::VIEW_TYPE_WORD_ID), $msg);
        return $msk_lst;
    }

    /**
     * @param int $id the id of the view
     * @param string $name the name of the view
     * @param int $type_id the id of the view type
     * @return view the view with the id, the name and the type
     */
    private function view(int $id, string $name, int $type_id): view
    {
        $msk = new view();
        $msk->set_id($id);
        $msk->set_name($name);
        $msk->set_type_id($type_id);
        return $msk;
    }

    /**
     * @return type_lists the type cache with the wikidata reference type and its url
     */
    private function ref_type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose url the asserts of the type url read
        $typ_json = WebSmallFixture::type_json(ref_types::WIKIDATA_ID, ref_types::WIKIDATA, ref_types::WIKIDATA_NAME);
        $typ_json[json_fields::DESCRIPTION] = ref_types::WIKIDATA_COM;
        $typ_json[json_fields::URL] = ref_types::WIKIDATA_ITEM_URL;
        $typ_lst = new type_lists();
        $typ_lst->set_ref_types([$typ_json], $msg);
        return $typ_lst;
    }
}
