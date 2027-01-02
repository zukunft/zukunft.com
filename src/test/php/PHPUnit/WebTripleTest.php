<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebTripleTest extends TestCase
{
    // the hidden field with the measure type as the opening value of the phrase type (see db_object::add_pre_value)
    private const string PRE_MEASURE_TYPE = 'name="' . url_var::PRE . url_var::PHRASE_TYPE . '" value="'
        . phrase_types::MEASURE_ID . '"';
    // the id of view_types.csv, for which view_types has only the code id
    private const int VIEW_TYPE_ENTRY_ID = 2;

    private mixed $ui_sys_keep = null;
    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->mtr_keep = $mtr ?? null;
        // the selectors label their fields in the system language
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->ui_sys_keep;
        $mtr = $this->mtr_keep;
    }

    public function test_get_link_by_verb(): void
    {
        $test_name = 'a triple with another verb gives no link';
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $vrb_sym = WebPhraseFixture::named_verb(verbs::SYMBOL_ID, verbs::SYMBOL, verbs::SYMBOL_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::CITY_ZH_ID, triple_names::CITY_ZH, $phr_zh, $vrb, $phr_city);
        $lnk_html = $trp->get_link_by_verb($phr_zh, $vrb_sym, foaf_direction::DOWN);
        $this->assertNull($lnk_html, $test_name);
    }

    public function test_set_to_by_id(): void
    {
        $test_name = 'the to phrase of an id is taken with its name from the request cache';
        $msg = new user_message();
        $dto = $this->city_cache($msg);
        $trp = new triple();
        $trp->set_to_by_id(word_names::CITY_ID, $msg, $dto);
        $phr_to = $trp->get_to();
        $to_name = $phr_to->name();
        $this->assertSame(word_names::CITY, $to_name, $test_name);

        $test_name = 'the to phrase of a name that the edit form submits is taken from the request cache';
        $trp = new triple();
        $trp->set_to_by_id(word_names::CITY, $msg, $dto);
        $phr_to = $trp->get_to();
        $to_id = $phr_to->id();
        $this->assertSame(word_names::CITY_ID, $to_id, $test_name);

        $test_name = 'a negative id without a request cache sets a triple as the to phrase';
        $trp = new triple();
        $trp->set_to_by_id(-triple_names::CANTON_ZURICH_ID, $msg);
        $phr_to = $trp->get_to();
        $to_id = $phr_to->id();
        $this->assertSame(-triple_names::CANTON_ZURICH_ID, $to_id, $test_name);

        $test_name = 'the id of the named to phrase keeps the phrase with its name';
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH, null, null, $phr_city);
        $trp->set_to_by_id(word_names::CITY_ID, $msg);
        $phr_to = $trp->get_to();
        $to_name = $phr_to->name();
        $this->assertSame(word_names::CITY, $to_name, $test_name);

        $test_name = 'the id zero sets a to phrase without an id and without a name';
        $trp = new triple();
        $trp->set_to_by_id(0, $msg);
        $phr_to = $trp->get_to();
        $to_id = $phr_to->id();
        $to_name = $phr_to->name();
        $this->assertSame(0, $to_id, $test_name);
        $this->assertSame('', $to_name, $test_name);
    }

    public function test_set_verb_by_id(): void
    {
        $test_name = 'the verb of an id is a copy of the verb in the verb cache with its name';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $trp = new triple();
        $trp->set_verb_by_id(verbs::IS_ID);
        $vrb = $trp->verb;
        $vrb_name = $vrb->name();
        $cac_vrb = $this->cached_verb(verbs::IS_ID);
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);
        $this->assertNotSame($cac_vrb, $vrb, $test_name);

        $test_name = 'without a verb cache the verb has only its id and no name';
        $ui_sys = null;
        $trp = new triple();
        $trp->set_verb_by_id(verbs::IS_ID);
        $vrb = $trp->verb;
        $vrb_id = $vrb->id();
        $vrb_name = $vrb->name();
        $this->assertSame(verbs::IS_ID, $vrb_id, $test_name);
        $this->assertSame('', $vrb_name, $test_name);
    }

    public function test_is_in_use(): void
    {
        $test_name = 'a triple with a usage is in use';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $trp->usage = 1;
        $in_use = $trp->is_in_use();
        $this->assertTrue($in_use, $test_name);

        $test_name = 'a triple that a related phrase links is in use';
        $msg = new user_message();
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_city, $msg);
        $trp->phr_lst = $phr_lst;
        $in_use = $trp->is_in_use();
        $this->assertTrue($in_use, $test_name);

        $test_name = 'a triple without usage and without related objects is not in use';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $in_use = $trp->is_in_use();
        $this->assertFalse($in_use, $test_name);
    }

    public function test_sandbox_fld_order(): void
    {
        $test_name = 'the change preview shows the triple fields in the order of the triple field list';
        $trp = new triple();
        $fld_lst = $trp->sandbox_fld_order();
        $this->assertSame(triple_fields::ALL_NAMES, $fld_lst, $test_name);

        $test_name = 'the change preview does not show the triple id';
        $fld_lst = $trp->sandbox_fld_order();
        $this->assertNotContains(triple_fields::FLD_ID, $fld_lst, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the name that the user gives a triple is changed by the name url var';
        $trp = new triple();
        $url_map = $trp->db_fld_to_url();
        $url_key = $url_map[triple_fields::FLD_NAME_GIVEN];
        $this->assertSame(url_var::NAME, $url_key, $test_name);

        $test_name = 'the generated name of a triple is not changed by an url var';
        $url_map = $trp->db_fld_to_url();
        $this->assertArrayNotHasKey(triple_fields::FLD_NAME_AUTO, $url_map, $test_name);
    }

    public function test_type(): void
    {
        $test_name = 'the type of a triple is the phrase type of its type id';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $trp = WebPhraseFixture::named_triple(
            triple_names::GRAM_PER_KWH_ID, triple_names::GRAM_PER_KWH, null, null, null, phrase_types::MEASURE_ID);
        $typ = $trp->type($msg);
        $typ_code_id = $typ->code_id;
        $this->assertSame(phrase_types::MEASURE, $typ_code_id, $test_name);

        $test_name = 'a triple without a type id has no type';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $typ = $trp->type($msg);
        $this->assertNull($typ, $test_name);
    }

    public function test_has_verb(): void
    {
        $test_name = 'a triple has the verb that links its phrases';
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::CITY_ZH_ID, triple_names::CITY_ZH, $phr_zh, $vrb, $phr_city);
        $has_verb = $trp->has_verb($vrb);
        $this->assertTrue($has_verb, $test_name);

        $test_name = 'a triple does not have another verb';
        $vrb_sym = WebPhraseFixture::named_verb(verbs::SYMBOL_ID, verbs::SYMBOL, verbs::SYMBOL_NAME);
        $has_verb = $trp->has_verb($vrb_sym);
        $this->assertFalse($has_verb, $test_name);

        $test_name = 'a triple without a verb does not have any verb';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $has_verb = $trp->has_verb($vrb);
        $this->assertFalse($has_verb, $test_name);
    }

    public function test_set_to(): void
    {
        $test_name = 'the given phrase is the to phrase of the triple';
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $trp = new triple();
        $trp->set_to($phr_city);
        $phr_to = $trp->get_to();
        $to_name = $phr_to->name();
        $this->assertSame(word_names::CITY, $to_name, $test_name);

        $test_name = 'a new to phrase replaces the previous to phrase';
        $phr_canton = WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON);
        $trp->set_to($phr_canton);
        $phr_to = $trp->get_to();
        $to_name = $phr_to->name();
        $this->assertNotSame(word_names::CITY, $to_name, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'a triple is shown by its phrases and its verb';
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::CITY_ZH_ID, triple_names::CITY_ZH, $phr_zh, $vrb, $phr_city);
        $trp_txt = $trp->display();
        $this->assertStringContainsString(verbs::IS_NAME, $trp_txt, $test_name);

        $test_name = '... and not by the name that the user has given it';
        $trp_txt = $trp->display();
        $this->assertStringNotContainsString(triple_names::CITY_ZH, $trp_txt, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the name of the url is the name of the triple';
        $msg = new user_message();
        $trp = new triple();
        $trp->url_mapper([url_var::ID => triple_names::CITY_ZH_ID, url_var::NAME => triple_names::CITY_ZH], $msg);
        $trp_name = $trp->name();
        $this->assertSame(triple_names::CITY_ZH, $trp_name, $test_name);
    }

    public function test_phrase_type_selector(): void
    {
        $test_name = 'the phrase type of a triple is preselected and sent as the opening value';
        $msg = new user_message();
        $typ_lst = WebPhraseFixture::phrase_type_cache();
        $trp = WebPhraseFixture::named_triple(
            triple_names::GRAM_PER_KWH_ID, triple_names::GRAM_PER_KWH, null, null, null, phrase_types::MEASURE_ID);
        $sel_html = $trp->phrase_type_selector(views::TRIPLE_EDIT, $msg, $typ_lst);
        $this->assertStringContainsString(self::PRE_MEASURE_TYPE, $sel_html, $test_name);

        $test_name = 'a triple without a type does not preselect the measure type';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $sel_html = $trp->phrase_type_selector(views::TRIPLE_EDIT, $msg, $typ_lst);
        $this->assertStringNotContainsString(self::PRE_MEASURE_TYPE, $sel_html, $test_name);
    }

    public function test_phrase_selector(): void
    {
        $test_name = 'the phrase selector of a triple offers the phrases of the list';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY), $msg);
        $trp = new triple();
        $sel_html = $trp->phrase_selector($phr_lst, url_var::PHRASE_FROM, views::TRIPLE_EDIT);
        $this->assertStringContainsString(word_names::CITY, $sel_html, $test_name);

        $test_name = 'the phrase selector of an empty list offers no phrase';
        $sel_html = $trp->phrase_selector(new phrase_list(), url_var::PHRASE_FROM, views::TRIPLE_EDIT);
        $this->assertStringNotContainsString(word_names::CITY, $sel_html, $test_name);
    }

    public function test_view_selector(): void
    {
        $test_name = 'the view selector of a triple offers the phrase views';
        global $ui_sys;
        $ui_sys = $this->view_type_cache();
        $msg = new user_message();
        $msk_lst = $this->view_list();
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $sel_html = $trp->view_selector(views::TRIPLE_EDIT, $msk_lst, $msg);
        $this->assertStringContainsString(views::CALCULATOR_NAME, $sel_html, $test_name);

        $test_name = '... but not the system views';
        $sel_html = $trp->view_selector(views::TRIPLE_EDIT, $msk_lst, $msg);
        $this->assertStringNotContainsString(views::START_NAME, $sel_html, $test_name);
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
     * @param user_message $msg to report a phrase that is added twice
     * @return data_object the request cache of a page that shows the word city
     */
    private function city_cache(user_message $msg): data_object
    {
        $dto = new data_object();
        $dto->phr_lst->add(WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY), $msg);
        return $dto;
    }

    /**
     * @param int $id the database id of the verb
     * @return object|null the verb as the verb cache of the request holds it
     */
    private function cached_verb(int $id): ?object
    {
        global $ui_sys;
        return $ui_sys->typ_lst_cache->vrb->get($id);
    }
}
