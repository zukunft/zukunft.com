<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\triple_list;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebTripleListTest extends TestCase
{
    // the typed triples of the test list without the time, the measure, the scaling resp. the percent triple
    private const array IDS_EX_TIME = [
        triple_names::M_PER_S_ID, triple_names::MIO_SYMBOL_ID, triple_names::PERCENT_HTP_ID, triple_names::PI_ID];
    private const array IDS_EX_MEASURE = [
        triple_names::YEAR_2020_ID, triple_names::MIO_SYMBOL_ID, triple_names::PERCENT_HTP_ID, triple_names::PI_ID];
    private const array IDS_EX_SCALING = [
        triple_names::YEAR_2020_ID, triple_names::M_PER_S_ID, triple_names::PERCENT_HTP_ID, triple_names::PI_ID];
    private const array IDS_EX_PERCENT = [
        triple_names::YEAR_2020_ID, triple_names::M_PER_S_ID, triple_names::MIO_SYMBOL_ID, triple_names::PI_ID];
    // both triples of Zurich, which use the verb "is a"
    private const array IDS_ZURICH = [triple_names::CITY_ZH_ID, triple_names::CANTON_ZURICH_ID];

    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_from_phrase_list(): void
    {
        $test_name = 'the from phrases of the triples are listed once each';
        $msg = new user_message();
        $trp_lst = $this->zurich_triples($msg);
        $phr_lst = $trp_lst->from_phrase_list($msg);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::ZH], $phr_names, $test_name);

        $test_name = 'a triple without a from phrase adds no from phrase';
        $trp_lst = new triple_list();
        $trp_lst->add(WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH), $msg);
        $phr_lst = $trp_lst->from_phrase_list($msg);
        $cnt = $phr_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_to_phrase_list(): void
    {
        $test_name = 'the to phrases of the triples are listed in the order of the triples';
        $msg = new user_message();
        $trp_lst = $this->zurich_triples($msg);
        $phr_lst = $trp_lst->to_phrase_list($msg);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::CITY, word_names::CANTON], $phr_names, $test_name);

        $test_name = 'an empty triple list has no to phrases';
        $trp_lst = new triple_list();
        $phr_lst = $trp_lst->to_phrase_list($msg);
        $cnt = $phr_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_suggested(): void
    {
        $test_name = 'an empty triple list suggests a triple without a from and a to phrase';
        $msg = new user_message();
        $trp_lst = new triple_list();
        $trp = $trp_lst->suggested($msg);
        $phr_from = $trp->get_from();
        $phr_to = $trp->get_to();
        $this->assertNull($phr_from, $test_name);
        $this->assertNull($phr_to, $test_name);
    }

    public function test_get_by_verb(): void
    {
        $test_name = 'the triples with the verb "is a" are found';
        $msg = new user_message();
        $trp_lst = $this->zurich_triples($msg);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $sel_lst = $trp_lst->get_by_verb($vrb, $msg);
        $ids = $sel_lst->ids();
        $this->assertSame(self::IDS_ZURICH, $ids, $test_name);

        $test_name = 'no triple is found for a verb that no triple uses';
        $vrb = WebPhraseFixture::named_verb(verbs::SYMBOL_ID, verbs::SYMBOL, verbs::SYMBOL_NAME);
        $sel_lst = $trp_lst->get_by_verb($vrb, $msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_time_and_measure_lst(): void
    {
        $test_name = 'the time list has only the year triple';
        global $ui_sys;
        $ui_sys = $this->time_cache();
        $msg = new user_message();
        $trp_lst = $this->typed_triples($msg);
        $sel_lst = $trp_lst->time_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([triple_names::YEAR_2020_ID], $ids, $test_name);

        $test_name = 'a list without a time triple has an empty time list';
        $sel_lst = $this->pi_only($msg)->time_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);

        $test_name = 'the measure list has only the measure triple';
        $sel_lst = $trp_lst->measure_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([triple_names::M_PER_S_ID], $ids, $test_name);

        $test_name = 'a list without a measure triple has an empty measure list';
        $sel_lst = $this->pi_only($msg)->measure_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_scaling_and_percent_lst(): void
    {
        $test_name = 'the scaling list has only the scaling triple';
        global $ui_sys;
        $ui_sys = $this->time_cache();
        $msg = new user_message();
        $trp_lst = $this->typed_triples($msg);
        $sel_lst = $trp_lst->scaling_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([triple_names::MIO_SYMBOL_ID], $ids, $test_name);

        $test_name = 'a list without a scaling triple has an empty scaling list';
        $sel_lst = $this->pi_only($msg)->scaling_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);

        $test_name = 'the percent list has only the percent triple';
        $sel_lst = $trp_lst->percent_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([triple_names::PERCENT_HTP_ID], $ids, $test_name);

        $test_name = 'a list without a percent triple has an empty percent list';
        $sel_lst = $this->pi_only($msg)->percent_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_measure_scale_lst_and_ex_measure_and_time_lst(): void
    {
        $test_name = 'the measure and scale list has the measure and the scaling triple';
        global $ui_sys;
        $ui_sys = $this->time_cache();
        $msg = new user_message();
        $trp_lst = $this->typed_triples($msg);
        $sel_lst = $trp_lst->measure_scale_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([triple_names::M_PER_S_ID, triple_names::MIO_SYMBOL_ID], $ids, $test_name);

        $test_name = 'a list without a measure and a scaling triple has an empty measure and scale list';
        $sel_lst = $this->pi_only($msg)->measure_scale_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);

        $test_name = 'without the time, measure, scaling and percent triples only the normal triple is left';
        $sel_lst = $trp_lst->ex_measure_and_time_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([triple_names::PI_ID], $ids, $test_name);

        $test_name = 'a list of only a year triple is empty without the time triples';
        $trp_lst = new triple_list();
        $trp_lst->add(WebPhraseFixture::named_triple(
            triple_names::YEAR_2020_ID, triple_names::YEAR_2020, null, null, null, phrase_types::TIME_ID), $msg);
        $sel_lst = $trp_lst->ex_measure_and_time_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_ex_time_and_ex_measure(): void
    {
        $test_name = 'the time triple is removed from the list';
        global $ui_sys;
        $ui_sys = $this->time_cache();
        $msg = new user_message();
        $trp_lst = $this->typed_triples($msg);
        $trp_lst->ex_time($msg);
        $ids = $trp_lst->ids();
        $this->assertSame(self::IDS_EX_TIME, $ids, $test_name);

        $test_name = 'a list without a time triple keeps its triples';
        $trp_lst = $this->pi_only($msg);
        $trp_lst->ex_time($msg);
        $ids = $trp_lst->ids();
        $this->assertSame([triple_names::PI_ID], $ids, $test_name);

        $test_name = 'the measure triple is removed from the list';
        $trp_lst = $this->typed_triples($msg);
        $trp_lst->ex_measure($msg);
        $ids = $trp_lst->ids();
        $this->assertSame(self::IDS_EX_MEASURE, $ids, $test_name);

        $test_name = 'a list without a measure triple keeps its triples';
        $trp_lst = $this->pi_only($msg);
        $trp_lst->ex_measure($msg);
        $ids = $trp_lst->ids();
        $this->assertSame([triple_names::PI_ID], $ids, $test_name);
    }

    public function test_ex_scaling_and_ex_percent(): void
    {
        $test_name = 'the scaling triple is removed from the list';
        global $ui_sys;
        $ui_sys = $this->time_cache();
        $msg = new user_message();
        $trp_lst = $this->typed_triples($msg);
        $trp_lst->ex_scaling($msg);
        $ids = $trp_lst->ids();
        $this->assertSame(self::IDS_EX_SCALING, $ids, $test_name);

        $test_name = 'a list without a scaling triple keeps its triples';
        $trp_lst = $this->pi_only($msg);
        $trp_lst->ex_scaling($msg);
        $ids = $trp_lst->ids();
        $this->assertSame([triple_names::PI_ID], $ids, $test_name);

        $test_name = 'the percent triple is removed from the list';
        $trp_lst = $this->typed_triples($msg);
        $trp_lst->ex_percent($msg);
        $ids = $trp_lst->ids();
        $this->assertSame(self::IDS_EX_PERCENT, $ids, $test_name);

        $test_name = 'a list without a percent triple keeps its triples';
        $trp_lst = $this->pi_only($msg);
        $trp_lst->ex_percent($msg);
        $ids = $trp_lst->ids();
        $this->assertSame([triple_names::PI_ID], $ids, $test_name);
    }

    /**
     * @param user_message $msg to report a triple that is added twice
     * @return triple_list a time, a measure, a scaling, a percent and a normal triple
     */
    private function typed_triples(user_message $msg): triple_list
    {
        $trp_lst = new triple_list();
        $trp_lst->add(WebPhraseFixture::named_triple(
            triple_names::YEAR_2020_ID, triple_names::YEAR_2020, null, null, null, phrase_types::TIME_ID), $msg);
        $trp_lst->add(WebPhraseFixture::named_triple(
            triple_names::M_PER_S_ID, triple_names::M_PER_S, null, null, null, phrase_types::MEASURE_ID), $msg);
        $trp_lst->add(WebPhraseFixture::named_triple(
            triple_names::MIO_SYMBOL_ID, triple_names::MIO_SYMBOL, null, null, null, phrase_types::SCALING_ID), $msg);
        $trp_lst->add(WebPhraseFixture::named_triple(
            triple_names::PERCENT_HTP_ID,
            triple_names::PERCENT_HTP,
            null,
            null,
            null,
            WebPhraseFixture::PERCENT_TYPE_ID
        ), $msg);
        $trp_lst->add(WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI), $msg);
        return $trp_lst;
    }

    /**
     * @param user_message $msg to report a triple that is added twice
     * @return triple_list only the triple Pi (math), which has no type
     */
    private function pi_only(user_message $msg): triple_list
    {
        $trp_lst = new triple_list();
        $trp_lst->add(WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI), $msg);
        return $trp_lst;
    }

    /**
     * @return data_object the request cache of the phrase fixture with the time type, which the fixture has not
     */
    private function time_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts of the type filters read
        $dto = WebPhraseFixture::request_cache();
        $dto->typ_lst_cache->phr_typ->set_from_json_array([
            WebSmallFixture::type_json(phrase_types::TIME_ID, phrase_types::TIME, phrase_types::TIME_NAME),
        ], $msg);
        return $dto;
    }

    /**
     * @param user_message $msg to report a triple that is added twice
     * @return triple_list the triples Zurich (city) and Zurich (canton)
     */
    private function zurich_triples(user_message $msg): triple_list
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
}
