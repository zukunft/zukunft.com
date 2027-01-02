<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\web\word\word_list;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebWordListTest extends TestCase
{
    // the typed words of the test list without the time, the measure, the scaling resp. the percent word
    private const array IDS_EX_TIME = [word_names::KWH_ID, word_names::MIO_ID, words::PCT_ID, word_names::MATH_ID];
    private const array IDS_EX_MEASURE = [
        word_names::YEAR_2020_ID, word_names::MIO_ID, words::PCT_ID, word_names::MATH_ID];
    private const array IDS_EX_SCALING = [
        word_names::YEAR_2020_ID, word_names::KWH_ID, words::PCT_ID, word_names::MATH_ID];
    private const array IDS_EX_PERCENT = [
        word_names::YEAR_2020_ID, word_names::KWH_ID, word_names::MIO_ID, word_names::MATH_ID];

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys, $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $ui_sys = $this->time_cache();
    }

    protected function tearDown(): void
    {
        global $ui_sys, $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_has_time_and_time_lst(): void
    {
        $test_name = 'a list with a year has a time word';
        $msg = new user_message();
        $wrd_lst = $this->typed_words($msg);
        $has_time = $wrd_lst->has_time($msg);
        $this->assertTrue($has_time, $test_name);

        $test_name = 'a list without a time word has no time';
        $has_time = $this->math_only($msg)->has_time($msg);
        $this->assertFalse($has_time, $test_name);

        $test_name = 'the time list has only the year';
        $sel_lst = $wrd_lst->time_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([word_names::YEAR_2020_ID], $ids, $test_name);

        $test_name = 'a list without a time word has an empty time list';
        $sel_lst = $this->math_only($msg)->time_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_measure_scaling_and_percent_lst(): void
    {
        $test_name = 'the measure list has only the measure word';
        $msg = new user_message();
        $wrd_lst = $this->typed_words($msg);
        $sel_lst = $wrd_lst->measure_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([word_names::KWH_ID], $ids, $test_name);

        $test_name = 'a list without a measure word has an empty measure list';
        $sel_lst = $this->math_only($msg)->measure_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);

        $test_name = 'the scaling list has only the scaling word';
        $sel_lst = $wrd_lst->scaling_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([word_names::MIO_ID], $ids, $test_name);

        $test_name = 'a list without a scaling word has an empty scaling list';
        $sel_lst = $this->math_only($msg)->scaling_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);

        $test_name = 'the percent list has only the percent word';
        $sel_lst = $wrd_lst->percent_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([words::PCT_ID], $ids, $test_name);

        $test_name = 'a list without a percent word has an empty percent list';
        $sel_lst = $this->math_only($msg)->percent_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_measure_scale_lst_and_ex_measure_and_time_lst(): void
    {
        $test_name = 'the measure and scale list has the measure and the scaling word';
        $msg = new user_message();
        $wrd_lst = $this->typed_words($msg);
        $sel_lst = $wrd_lst->measure_scale_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([word_names::KWH_ID, word_names::MIO_ID], $ids, $test_name);

        $test_name = 'a list without a measure and a scaling word has an empty measure and scale list';
        $sel_lst = $this->math_only($msg)->measure_scale_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);

        $test_name = 'without the time, measure, scaling and percent words only the normal word is left';
        $sel_lst = $wrd_lst->ex_measure_and_time_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([word_names::MATH_ID], $ids, $test_name);

        $test_name = 'a list of only a year is empty without the time words';
        $wrd_lst = new word_list();
        $wrd_lst->add($this->word(word_names::YEAR_2020_ID, word_names::YEAR_2020, phrase_types::TIME_ID), $msg);
        $sel_lst = $wrd_lst->ex_measure_and_time_lst($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_ex_time_and_ex_measure(): void
    {
        $test_name = 'the time word is removed from the list';
        $msg = new user_message();
        $wrd_lst = $this->typed_words($msg);
        $wrd_lst->ex_time($msg);
        $ids = $wrd_lst->ids();
        $this->assertSame(self::IDS_EX_TIME, $ids, $test_name);

        $test_name = 'a list without a time word keeps its words';
        $wrd_lst = $this->math_only($msg);
        $wrd_lst->ex_time($msg);
        $ids = $wrd_lst->ids();
        $this->assertSame([word_names::MATH_ID], $ids, $test_name);

        $test_name = 'the measure word is removed from the list';
        $wrd_lst = $this->typed_words($msg);
        $wrd_lst->ex_measure($msg);
        $ids = $wrd_lst->ids();
        $this->assertSame(self::IDS_EX_MEASURE, $ids, $test_name);

        $test_name = 'a list without a measure word keeps its words';
        $wrd_lst = $this->math_only($msg);
        $wrd_lst->ex_measure($msg);
        $ids = $wrd_lst->ids();
        $this->assertSame([word_names::MATH_ID], $ids, $test_name);
    }

    public function test_ex_scaling_and_ex_percent(): void
    {
        $test_name = 'the scaling word is removed from the list';
        $msg = new user_message();
        $wrd_lst = $this->typed_words($msg);
        $wrd_lst->ex_scaling($msg);
        $ids = $wrd_lst->ids();
        $this->assertSame(self::IDS_EX_SCALING, $ids, $test_name);

        $test_name = 'a list without a scaling word keeps its words';
        $wrd_lst = $this->math_only($msg);
        $wrd_lst->ex_scaling($msg);
        $ids = $wrd_lst->ids();
        $this->assertSame([word_names::MATH_ID], $ids, $test_name);

        $test_name = 'the percent word is removed from the list';
        $wrd_lst = $this->typed_words($msg);
        $wrd_lst->ex_percent($msg);
        $ids = $wrd_lst->ids();
        $this->assertSame(self::IDS_EX_PERCENT, $ids, $test_name);

        $test_name = 'a list without a percent word keeps its words';
        $wrd_lst = $this->math_only($msg);
        $wrd_lst->ex_percent($msg);
        $ids = $wrd_lst->ids();
        $this->assertSame([word_names::MATH_ID], $ids, $test_name);
    }

    public function test_selector(): void
    {
        $test_name = 'the words of the list are offered to select one';
        global $mtr;
        $mtr = new Translator();
        $msg = new user_message();
        $wrd_lst = $this->math_only($msg);
        $sel_html = $wrd_lst->selector(views::WORD_LIST, word_names::MATH_ID);
        $this->assertStringContainsString(word_names::MATH, $sel_html, $test_name);

        $test_name = 'an empty list offers no word';
        $empty_lst = new word_list();
        $sel_html = $empty_lst->selector(views::WORD_LIST, word_names::MATH_ID);
        $this->assertStringNotContainsString(word_names::MATH, $sel_html, $test_name);
    }

    public function test_max_time(): void
    {
        $test_name = 'the latest time word is the last time';
        $msg = new user_message();
        $wrd_lst = new word_list();
        $wrd_lst->add($this->word(word_names::YEAR_2020_ID, word_names::YEAR_2020, phrase_types::TIME_ID), $msg);
        $wrd_lst->add($this->word(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME_ID), $msg);
        $wrd = $wrd_lst->max_time();
        $wrd_name = $wrd->name();
        $this->assertSame(word_names::YEAR_2020, $wrd_name, $test_name);

        $test_name = 'an empty list has a last time without id';
        $empty_lst = new word_list();
        $wrd = $empty_lst->max_time();
        $wrd_id = $wrd->id();
        $this->assertSame(0, $wrd_id, $test_name);
    }

    public function test_assume_time(): void
    {
        $test_name = 'the time word of the list is the assumed time';
        $msg = new user_message();
        $wrd_lst = $this->typed_words($msg);
        $phr = $wrd_lst->assume_time($msg);
        $phr_name = $phr->name();
        $this->assertSame(word_names::YEAR_2020, $phr_name, $test_name);
    }

    /**
     * @param user_message $msg to report a word that is added twice
     * @return word_list a time, a measure, a scaling, a percent and a normal word
     */
    private function typed_words(user_message $msg): word_list
    {
        $wrd_lst = new word_list();
        $wrd_lst->add($this->word(word_names::YEAR_2020_ID, word_names::YEAR_2020, phrase_types::TIME_ID), $msg);
        $wrd_lst->add($this->word(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID), $msg);
        $wrd_lst->add($this->word(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID), $msg);
        $wrd_lst->add($this->word(words::PCT_ID, words::PCT, WebPhraseFixture::PERCENT_TYPE_ID), $msg);
        $wrd_lst->add($this->word(word_names::MATH_ID, word_names::MATH), $msg);
        return $wrd_lst;
    }

    /**
     * @param user_message $msg to report a word that is added twice
     * @return word_list only the normal word math
     */
    private function math_only(user_message $msg): word_list
    {
        $wrd_lst = new word_list();
        $wrd_lst->add($this->word(word_names::MATH_ID, word_names::MATH), $msg);
        return $wrd_lst;
    }

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @param int|null $type_id the id of the phrase type in the type cache of this test, null for no type
     * @return word the word as the api sends it
     */
    private function word(int $id, string $name, ?int $type_id = null): word
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        $wrd->set_type_id($type_id);
        return $wrd;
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
}
