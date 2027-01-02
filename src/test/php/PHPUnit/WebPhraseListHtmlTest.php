<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\word\triple_list;
use Zukunft\ZukunftCom\main\php\web\word\word_list;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the html of the phrase, word and triple lists, whose links need the url of this pod
 */
final class WebPhraseListHtmlTest extends TestCase
{
    // the plural of math as the body of its link, so that the name with the default plural suffix does not match
    private const string MATH_PLURAL_LINK_BODY = '>' . word_names::MATH_PLURAL . '<';
    // the start of a table cell, which a table without entries does not have
    private const string CELL_START = '<' . html_base::TD;

    private mixed $ui_sys_keep = null;
    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $ui_sys, $mtr;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->mtr_keep = $mtr ?? null;
        $ui_sys = WebPhraseFixture::request_cache();
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys, $mtr;
        $ui_sys = $this->ui_sys_keep;
        $mtr = $this->mtr_keep;
    }

    public function test_assigned_subtitle(): void
    {
        $test_name = 'the subtitle of a formula links the assigned phrases';
        $msg = new user_message();
        $phr_lst = $this->zurich_and_city($msg);
        $sub_html = $phr_lst->assigned_subtitle();
        $this->assertStringContainsString(word_names::CITY, $sub_html, $test_name);

        $test_name = 'the assigned phrases above the max are left out';
        $sub_html = $phr_lst->assigned_subtitle(1);
        $this->assertStringNotContainsString(word_names::CITY, $sub_html, $test_name);

        $test_name = 'a formula without assigned phrases has no subtitle';
        $empty_lst = new phrase_list();
        $sub_html = $empty_lst->assigned_subtitle();
        $this->assertSame('', $sub_html, $test_name);
    }

    public function test_category_subtitle(): void
    {
        $test_name = 'the subtitle of Zurich links the categories of its "is a" triples';
        global $ui_sys;
        $ui_sys = $this->category_verb_cache();
        $msg = new user_message();
        $phr_lst = $this->zurich_triples($msg);
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $sub_html = $phr_lst->category_subtitle($phr_zh);
        $this->assertStringContainsString(word_names::CANTON, $sub_html, $test_name);

        $test_name = 'the categories above the max are replaced by a link to all related phrases';
        $sub_html = $phr_lst->category_subtitle($phr_zh, 1);
        $this->assertStringContainsString(views::WORD_RELATED, $sub_html, $test_name);

        $test_name = 'a phrase without related phrases has no category subtitle';
        $empty_lst = new phrase_list();
        $sub_html = $empty_lst->category_subtitle($phr_zh);
        $this->assertSame('', $sub_html, $test_name);
    }

    public function test_name_link_grouped_by_verb(): void
    {
        $test_name = 'the phrases linked to city are listed below their verb';
        $msg = new user_message();
        $phr_lst = $this->zurich_triples($msg);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $grp_html = $phr_lst->name_link_grouped_by_verb($phr_city, [verbs::SYMBOL_ID], $msg);
        $this->assertStringContainsString(verbs::IS_NAME, $grp_html, $test_name);

        $test_name = 'the triples of an excluded verb are not shown';
        $grp_html = $phr_lst->name_link_grouped_by_verb($phr_city, [verbs::IS_ID], $msg);
        $this->assertSame('', $grp_html, $test_name);
    }

    public function test_name_link_list(): void
    {
        $test_name = 'the phrases are shown as links';
        $msg = new user_message();
        $phr_lst = $this->zurich_and_city($msg);
        $lnk_html = $phr_lst->name_link_list();
        $this->assertStringContainsString(word_names::CITY, $lnk_html, $test_name);

        $test_name = 'the phrases already shown in the header are left out';
        $ctx_lst = new phrase_list();
        $ctx_lst->add(WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY), $msg);
        $lnk_html = $phr_lst->name_link_list($ctx_lst);
        $this->assertStringNotContainsString(word_names::CITY, $lnk_html, $test_name);
    }

    public function test_name_link_by_impact(): void
    {
        $test_name = 'the phrases sorted by impact are shown as links';
        $msg = new user_message();
        $phr_lst = $this->zurich_and_city($msg);
        $lnk_html = $phr_lst->name_link_by_impact();
        $this->assertStringContainsString(word_names::ZH, $lnk_html, $test_name);

        $test_name = 'an empty list shows no link';
        $empty_lst = new phrase_list();
        $lnk_html = $empty_lst->name_link_by_impact();
        $this->assertSame('', $lnk_html, $test_name);
    }

    public function test_plural(): void
    {
        $test_name = 'the plural of a phrase is its own plural';
        $msg = new user_message();
        $phr_math = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr_math->obj()->plural = word_names::MATH_PLURAL;
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_math, $msg);
        $plural_html = $phr_lst->plural();
        $this->assertStringContainsString(self::MATH_PLURAL_LINK_BODY, $plural_html, $test_name);

        $test_name = 'an empty list has no plural';
        $empty_lst = new phrase_list();
        $plural_html = $empty_lst->plural();
        $this->assertSame('', $plural_html, $test_name);
    }

    public function test_symbol_links_and_symbol_phrases(): void
    {
        $test_name = 'the symbol of a scaling is linked behind the number';
        global $ui_sys;
        $msg = new user_message();
        $ui_sys->typ_lst_cache->phr_sys = $this->mio_symbol_cache($msg);
        $phr_lst = $this->million_and_math($msg);
        $sym_html = $phr_lst->symbol_links($msg);
        $this->assertStringContainsString(word_names::MIO_SHORT, $sym_html, $test_name);

        $test_name = 'a list without a phrase with a symbol has no symbol links';
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $sym_html = $phr_lst->symbol_links($msg);
        $this->assertSame('', $sym_html, $test_name);

        $test_name = 'the symbol phrases are the phrases with a symbol in the cache';
        $phr_lst = $this->million_and_math($msg);
        $sel_lst = $phr_lst->symbol_phrases($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([word_names::MIO], $phr_names, $test_name);
    }

    public function test_word_list_tbl(): void
    {
        $test_name = 'the words are shown as links in the cells of a table row';
        $msg = new user_message();
        $wrd_lst = new word_list();
        $wrd_lst->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH)->obj(), $msg);
        $tbl_html = $wrd_lst->tbl();
        $this->assertStringContainsString(word_names::ZH, $tbl_html, $test_name);

        $test_name = 'an empty word list is a table row without cells';
        $empty_lst = new word_list();
        $tbl_html = $empty_lst->tbl();
        $this->assertStringNotContainsString(self::CELL_START, $tbl_html, $test_name);
    }

    public function test_triple_list_display(): void
    {
        $test_name = 'the triples are shown as links';
        $msg = new user_message();
        $trp_lst = $this->zurich_triple_list($msg);
        $trp_html = $trp_lst->display($msg);
        $this->assertStringContainsString(triple_names::CANTON_ZURICH, $trp_html, $test_name);

        $test_name = 'the triples above the limit are left out';
        $trp_html = $trp_lst->display($msg, [], 1);
        $this->assertStringNotContainsString(triple_names::CANTON_ZURICH, $trp_html, $test_name);

        $test_name = 'an empty triple list shows nothing';
        $trp_lst = new triple_list();
        $trp_html = $trp_lst->display($msg);
        $this->assertSame('', $trp_html, $test_name);
    }

    public function test_triple_list_tbl(): void
    {
        $test_name = 'the triples are shown as links in the cells of a table row';
        $msg = new user_message();
        $trp_lst = $this->zurich_triple_list($msg);
        $tbl_html = $trp_lst->tbl($msg);
        $this->assertStringContainsString(triple_names::CITY_ZH, $tbl_html, $test_name);

        $test_name = 'an empty triple list is a table row without cells';
        $trp_lst = new triple_list();
        $tbl_html = $trp_lst->tbl($msg);
        $this->assertStringNotContainsString(self::CELL_START, $tbl_html, $test_name);
    }

    /**
     * @param user_message $msg to report a phrase that is added twice
     * @return phrase_list the words Zurich and city
     */
    private function zurich_and_city(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY), $msg);
        return $phr_lst;
    }

    /**
     * @param user_message $msg to report a phrase that is added twice
     * @return phrase_list the triples Zurich (city) and Zurich (canton) as phrases
     */
    private function zurich_triples(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list();
        foreach ($this->zurich_triple_list($msg)->lst() as $trp) {
            $phr_lst->add($trp->phrase(), $msg);
        }
        return $phr_lst;
    }

    /**
     * @param user_message $msg to report a triple that is added twice
     * @return triple_list the triples Zurich (city) and Zurich (canton) with the verb "is a"
     */
    private function zurich_triple_list(user_message $msg): triple_list
    {
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $phr_canton = WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trp_lst = new triple_list();
        $trp_lst->add(WebPhraseFixture::named_triple(
            triple_names::CITY_ZH_ID, triple_names::CITY_ZH, $phr_zh, $vrb, $phr_city), $msg);
        $trp_lst->add(WebPhraseFixture::named_triple(
            triple_names::CANTON_ZURICH_ID, triple_names::CANTON_ZURICH, $phr_zh, $vrb, $phr_canton), $msg);
        return $trp_lst;
    }

    /**
     * @param user_message $msg to report a phrase that is added twice
     * @return phrase_list the cache with the scaling million, its symbol mio and the triple that links them
     */
    private function mio_symbol_cache(user_message $msg): phrase_list
    {
        $phr_mio = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $phr_sym = WebPhraseFixture::word_phrase(
            word_names::MIO_SHORT_ID, word_names::MIO_SHORT, phrase_types::SCALING_ID);
        $vrb = WebPhraseFixture::named_verb(verbs::SYMBOL_ID, verbs::SYMBOL, verbs::SYMBOL_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::MIO_SYMBOL_ID, triple_names::MIO_SYMBOL, $phr_sym, $vrb, $phr_mio);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_mio, $msg);
        $phr_lst->add($phr_sym, $msg);
        $phr_lst->add($trp->phrase(), $msg);
        return $phr_lst;
    }

    /**
     * @param user_message $msg to report a phrase that is added twice
     * @return phrase_list the scaling million, which has a symbol, and math, which has none
     */
    private function million_and_math(user_message $msg): phrase_list
    {
        $phr_mio = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_mio, $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        return $phr_lst;
    }

    /**
     * @return data_object the request cache of the phrase fixture with every verb that a category subtitle asks for
     */
    private function category_verb_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose verbs the asserts of the category subtitle read
        $dto = WebPhraseFixture::request_cache();
        $dto->typ_lst_cache->vrb->set_from_json_array([
            WebSmallFixture::type_json(verbs::MEASURE_ID, verbs::MEASURE, verbs::MEASURE_NAME),
            WebSmallFixture::type_json(verbs::NAME_OF_ID, verbs::NAME_OF, verbs::NAME_OF_NAME),
            WebSmallFixture::type_json(verbs::KIND_OF_ID, verbs::KIND_OF, verbs::KIND_OF_NAME),
            WebSmallFixture::type_json(verbs::MUST_BE_ONE_OF_ID, verbs::MUST_BE_ONE_OF, verbs::MUST_BE_ONE_OF_NAME),
            WebSmallFixture::type_json(verbs::PART_ID, verbs::PART, verbs::PART_NAME),
            WebSmallFixture::type_json(verbs::CAN_BE_PART_OF_ID, verbs::CAN_BE_PART_OF, verbs::CAN_BE_PART_OF_NAME),
        ], $msg, verb::class);
        return $dto;
    }
}
