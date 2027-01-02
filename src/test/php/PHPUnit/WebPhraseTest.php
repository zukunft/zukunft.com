<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebPhraseTest extends TestCase
{
    // the ids of the phrase types of phrase_types.csv that the type cache of WebPhraseFixture does not have
    private const int TIME_JUMP_TYPE_ID = 13;
    private const int FACTOR_TYPE_ID = 8;
    private const int NON_UNIT_TYPE_ID = 3;
    private const int HIDDEN_SCALING_TYPE_ID = 7;
    // the seed id of the word daily, which has no id const (see src/test/resources/unit/word/list.csv)
    private const int DAILY_ID = 515;
    // the seed id of this value quality triple, which has no id const (see src/test/resources/unit/triple/list.csv)
    private const int PEER_REVIEWED_ID = 330;

    private mixed $ui_sys_keep = null;
    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->sys_keep = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        $ui_sys = $this->ui_sys_keep;
        $sys = $this->sys_keep;
    }

    public function test_name_without_qualifier(): void
    {
        $test_name = 'the qualifier in brackets at the end of the name is removed';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $phr = $trp->phrase();
        $phr_name = $phr->name_without_qualifier();
        $this->assertSame(word_names::ZH, $phr_name, $test_name);

        $test_name = 'a name without a qualifier is unchanged';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr_name = $phr->name_without_qualifier();
        $this->assertSame(word_names::MATH, $phr_name, $test_name);
    }

    public function test_number_symbol(): void
    {
        $test_name = 'a phrase that is neither a factor nor a scaling nor a measure has no number symbol';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $sym_html = $phr->number_symbol($msg);
        $this->assertSame('', $sym_html, $test_name);
    }

    public function test_symbol_name(): void
    {
        $test_name = 'the symbol name of a phrase is the name of its symbol in the request cache';
        global $ui_sys;
        $ui_sys = $this->mio_symbol_cache();
        $msg = new user_message();
        $phr = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $sym_name = $phr->symbol_name($msg);
        $this->assertSame(word_names::MIO_SHORT, $sym_name, $test_name);

        $test_name = 'a quotient without an own symbol shows the names of its parts joined by the divisor';
        $phr_kwh = WebPhraseFixture::word_phrase(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID);
        $phr_kwp = WebPhraseFixture::word_phrase(word_names::KWP_ID, word_names::KWP);
        $vrb = WebPhraseFixture::named_verb(verbs::PER_ID, verbs::PER, verbs::PER_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::KWH_PER_KWP_ID, triple_names::KWH_PER_KWP, $phr_kwh, $vrb, $phr_kwp);
        $phr = $trp->phrase();
        $sym_name = $phr->symbol_name($msg);
        $this->assertSame(word_names::KWH . chars::DIV . word_names::KWP, $sym_name, $test_name);

        $test_name = 'a word without a symbol in the request cache has no symbol name';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $sym_name = $phr->symbol_name($msg);
        $this->assertSame('', $sym_name, $test_name);
    }

    public function test_symbol_owner(): void
    {
        $test_name = 'the symbol owner of a unit that is a symbol is the phrase that it stands for';
        global $ui_sys;
        $ui_sys = $this->eur_symbol_cache();
        $phr = WebPhraseFixture::word_phrase(word_names::EUR_ID, word_names::EUR, phrase_types::MEASURE_ID);
        $phr_own = $phr->symbol_owner();
        $own_name = $phr_own->name();
        $this->assertSame(word_names::EURO, $own_name, $test_name);

        $test_name = 'a phrase that is no symbol is its own symbol owner';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr_own = $phr->symbol_owner();
        $own_name = $phr_own->name();
        $this->assertSame(word_names::MATH, $own_name, $test_name);
    }

    public function test_is_type_phrase(): void
    {
        $test_name = 'a phrase of the type math constant is linked to the phrase mathematics';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $phr = WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI, WebPhraseFixture::MATH_CONST_TYPE_ID);
        $phr_math = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $is_linked = $phr->is_type_phrase($phr_math, $msg);
        $this->assertTrue($is_linked, $test_name);

        $test_name = 'a phrase that the type does not name is no type phrase';
        $phr_kwh = WebPhraseFixture::word_phrase(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID);
        $is_linked = $phr->is_type_phrase($phr_kwh, $msg);
        $this->assertFalse($is_linked, $test_name);
    }

    public function test_is_ratio_unit(): void
    {
        $test_name = 'a triple of the type percent is a ratio unit';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $typ_id = WebPhraseFixture::PERCENT_TYPE_ID;
        $trp = WebPhraseFixture::named_triple(
            triple_names::SHARE_RATIO_ID, triple_names::SHARE_RATIO, null, null, null, $typ_id);
        $phr = $trp->phrase();
        $is_ratio = $phr->is_ratio_unit($msg);
        $this->assertTrue($is_ratio, $test_name);

        $test_name = 'the percent word is no ratio unit';
        $phr = WebPhraseFixture::word_phrase(words::PCT_ID, words::PCT, $typ_id);
        $is_ratio = $phr->is_ratio_unit($msg);
        $this->assertFalse($is_ratio, $test_name);
    }

    public function test_own_view_id(): void
    {
        $test_name = 'a phrase with a phrase view as its default view is opened with that view';
        global $ui_sys;
        $ui_sys = $this->views_cache();
        $phr = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr->obj()->view_id = views::TABLE_ID;
        $msk_id = $phr->own_view_id();
        $this->assertSame(views::TABLE_ID, $msk_id, $test_name);

        $test_name = 'a default view that takes no phrase id is not used';
        $phr->obj()->view_id = views::WORD_ID;
        $msk_id = $phr->own_view_id();
        $this->assertSame(0, $msk_id, $test_name);
    }

    public function test_edit_view_id(): void
    {
        $test_name = 'a triple is changed with the triple edit view';
        global $ui_sys;
        $ui_sys = $this->views_cache();
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $phr = $trp->phrase();
        $msk_id = $phr->edit_view_id();
        $this->assertSame(views::TRIPLE_EDIT_ID, $msk_id, $test_name);

        $test_name = 'a word is not changed with the triple edit view but with the word edit view';
        $phr = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $msk_id = $phr->edit_view_id();
        $this->assertSame(views::WORD_EDIT_ID, $msk_id, $test_name);
    }

    public function test_is_time(): void
    {
        $test_name = 'a word of the type time is a time word';
        global $ui_sys;
        $ui_sys = $this->type_cache();
        $msg = new user_message();
        $wrd = $this->typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME_ID);
        $is_time = $wrd->is_time($msg);
        $this->assertTrue($is_time, $test_name);

        $test_name = 'a word of the normal type is no time word';
        $wrd = $this->typed_word(word_names::MATH_ID, word_names::MATH, phrase_types::NORMAL_ID);
        $is_time = $wrd->is_time($msg);
        $this->assertFalse($is_time, $test_name);

        $test_name = 'a triple of the type time is a time triple';
        $trp = $this->typed_triple(triple_names::YEAR_2019_ID, triple_names::YEAR_2019, phrase_types::TIME_ID);
        $is_time = $trp->is_time($msg);
        $this->assertTrue($is_time, $test_name);

        $test_name = 'a triple without a type is no time triple';
        $trp = $this->typed_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $is_time = $trp->is_time($msg);
        $this->assertFalse($is_time, $test_name);

        $test_name = 'the phrase of a time word is a time phrase';
        $phr = WebPhraseFixture::word_phrase(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME_ID);
        $is_time = $phr->is_time($msg);
        $this->assertTrue($is_time, $test_name);

        $test_name = 'the phrase of a measure word is no time phrase';
        $phr = WebPhraseFixture::word_phrase(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID);
        $is_time = $phr->is_time($msg);
        $this->assertFalse($is_time, $test_name);
    }

    public function test_is_time_jump(): void
    {
        $test_name = 'a word of the type time jump is a time jump';
        global $ui_sys;
        $ui_sys = $this->type_cache();
        $msg = new user_message();
        $wrd = $this->typed_word(self::DAILY_ID, words::DAILY, self::TIME_JUMP_TYPE_ID);
        $is_jump = $wrd->is_time_jump($msg);
        $this->assertTrue($is_jump, $test_name);

        $test_name = 'a time word is no time jump';
        $wrd = $this->typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME_ID);
        $is_jump = $wrd->is_time_jump($msg);
        $this->assertFalse($is_jump, $test_name);
    }

    public function test_is_measure(): void
    {
        $test_name = 'a word of the type measure unit is a measure';
        global $ui_sys;
        $ui_sys = $this->type_cache();
        $msg = new user_message();
        $wrd = $this->typed_word(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID);
        $is_measure = $wrd->is_measure($msg);
        $this->assertTrue($is_measure, $test_name);

        $test_name = 'a word that names what is measured is no measure unit';
        $wrd = $this->typed_word(word_names::GDP_ID, word_names::GDP, self::NON_UNIT_TYPE_ID);
        $is_measure = $wrd->is_measure($msg);
        $this->assertFalse($is_measure, $test_name);

        $test_name = 'a triple of the type measure unit is a measure';
        $trp = $this->typed_triple(triple_names::GRAM_PER_KWH_ID, triple_names::GRAM_PER_KWH, phrase_types::MEASURE_ID);
        $is_measure = $trp->is_measure($msg);
        $this->assertTrue($is_measure, $test_name);

        $test_name = 'a triple that names what is measured is no measure unit';
        $trp = $this->typed_triple(
            triple_names::WEALTH_CONCENTRATION_ID, triple_names::WEALTH_CONCENTRATION, self::NON_UNIT_TYPE_ID);
        $is_measure = $trp->is_measure($msg);
        $this->assertFalse($is_measure, $test_name);

        $test_name = 'the phrase of a measure word is a measure';
        $phr = WebPhraseFixture::word_phrase(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID);
        $is_measure = $phr->is_measure($msg);
        $this->assertTrue($is_measure, $test_name);

        $test_name = 'the phrase of a scaling word is no measure';
        $phr = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $is_measure = $phr->is_measure($msg);
        $this->assertFalse($is_measure, $test_name);
    }

    public function test_is_measure_non_unit(): void
    {
        $test_name = 'a word that names what is measured is a measure non unit';
        global $ui_sys;
        $ui_sys = $this->type_cache();
        $msg = new user_message();
        $wrd = $this->typed_word(word_names::GDP_ID, word_names::GDP, self::NON_UNIT_TYPE_ID);
        $is_non_unit = $wrd->is_measure_non_unit($msg);
        $this->assertTrue($is_non_unit, $test_name);

        $test_name = 'a unit word is no measure non unit';
        $wrd = $this->typed_word(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID);
        $is_non_unit = $wrd->is_measure_non_unit($msg);
        $this->assertFalse($is_non_unit, $test_name);

        $test_name = 'a triple that names what is measured is a measure non unit';
        $trp = $this->typed_triple(
            triple_names::WEALTH_CONCENTRATION_ID, triple_names::WEALTH_CONCENTRATION, self::NON_UNIT_TYPE_ID);
        $is_non_unit = $trp->is_measure_non_unit($msg);
        $this->assertTrue($is_non_unit, $test_name);

        $test_name = 'a unit triple is no measure non unit';
        $trp = $this->typed_triple(triple_names::GRAM_PER_KWH_ID, triple_names::GRAM_PER_KWH, phrase_types::MEASURE_ID);
        $is_non_unit = $trp->is_measure_non_unit($msg);
        $this->assertFalse($is_non_unit, $test_name);

        $test_name = 'the phrase of a word that names what is measured is a measure non unit';
        $phr = WebPhraseFixture::word_phrase(word_names::GDP_ID, word_names::GDP, self::NON_UNIT_TYPE_ID);
        $is_non_unit = $phr->is_measure_non_unit($msg);
        $this->assertTrue($is_non_unit, $test_name);

        $test_name = 'the phrase of a unit word is no measure non unit';
        $phr = WebPhraseFixture::word_phrase(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID);
        $is_non_unit = $phr->is_measure_non_unit($msg);
        $this->assertFalse($is_non_unit, $test_name);
    }

    public function test_is_info(): void
    {
        $test_name = 'a word of the type information is an info word';
        global $ui_sys;
        $ui_sys = $this->type_cache();
        $msg = new user_message();
        $wrd = $this->typed_word(word_names::DEFINITION_ID, word_names::DEFINITION, WebPhraseFixture::INFO_TYPE_ID);
        $is_info = $wrd->is_info($msg);
        $this->assertTrue($is_info, $test_name);

        $test_name = 'a word of the normal type is no info word';
        $wrd = $this->typed_word(word_names::MATH_ID, word_names::MATH, phrase_types::NORMAL_ID);
        $is_info = $wrd->is_info($msg);
        $this->assertFalse($is_info, $test_name);

        $test_name = 'a triple of the type information is an info triple';
        $trp = $this->typed_triple(
            triple_names::DEFINITION_YEAR_1967_ID, triple_names::DEFINITION_YEAR_1967, WebPhraseFixture::INFO_TYPE_ID);
        $is_info = $trp->is_info($msg);
        $this->assertTrue($is_info, $test_name);

        $test_name = 'a time triple is no info triple';
        $trp = $this->typed_triple(triple_names::YEAR_1967_ID, triple_names::YEAR_1967, phrase_types::TIME_ID);
        $is_info = $trp->is_info($msg);
        $this->assertFalse($is_info, $test_name);

        $test_name = 'the phrase of an info word is an info phrase';
        $phr = WebPhraseFixture::word_phrase(
            word_names::DEFINITION_ID, word_names::DEFINITION, WebPhraseFixture::INFO_TYPE_ID);
        $is_info = $phr->is_info($msg);
        $this->assertTrue($is_info, $test_name);

        $test_name = 'the phrase of a time word is no info phrase';
        $phr = WebPhraseFixture::word_phrase(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME_ID);
        $is_info = $phr->is_info($msg);
        $this->assertFalse($is_info, $test_name);
    }

    public function test_is_scaling(): void
    {
        $test_name = 'a word of the type scaling is a scaling word';
        global $ui_sys;
        $ui_sys = $this->type_cache();
        $msg = new user_message();
        $wrd = $this->typed_word(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $is_scaling = $wrd->is_scaling($msg);
        $this->assertTrue($is_scaling, $test_name);

        $test_name = 'a word of the hidden scaling type is a scaling word too';
        $wrd = $this->typed_word(word_names::ONE_ID, word_names::ONE, self::HIDDEN_SCALING_TYPE_ID);
        $is_scaling = $wrd->is_scaling($msg);
        $this->assertTrue($is_scaling, $test_name);

        $test_name = 'a unit word is no scaling word';
        $wrd = $this->typed_word(word_names::KWH_ID, word_names::KWH, phrase_types::MEASURE_ID);
        $is_scaling = $wrd->is_scaling($msg);
        $this->assertFalse($is_scaling, $test_name);

        $test_name = 'a triple of the type scaling is a scaling triple';
        $trp = $this->typed_triple(triple_names::MIO_SYMBOL_ID, triple_names::MIO_SYMBOL, phrase_types::SCALING_ID);
        $is_scaling = $trp->is_scaling($msg);
        $this->assertTrue($is_scaling, $test_name);

        $test_name = 'a percent triple is no scaling triple';
        $typ_id = WebPhraseFixture::PERCENT_TYPE_ID;
        $trp = $this->typed_triple(triple_names::SHARE_RATIO_ID, triple_names::SHARE_RATIO, $typ_id);
        $is_scaling = $trp->is_scaling($msg);
        $this->assertFalse($is_scaling, $test_name);

        $test_name = 'the phrase of a scaling word is a scaling phrase';
        $phr = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $is_scaling = $phr->is_scaling($msg);
        $this->assertTrue($is_scaling, $test_name);

        $test_name = 'the phrase of the percent word is no scaling phrase';
        $phr = WebPhraseFixture::word_phrase(words::PCT_ID, words::PCT, $typ_id);
        $is_scaling = $phr->is_scaling($msg);
        $this->assertFalse($is_scaling, $test_name);
    }

    public function test_is_percent(): void
    {
        $test_name = 'the percent word is a percent word';
        global $ui_sys;
        $ui_sys = $this->type_cache();
        $msg = new user_message();
        $typ_id = WebPhraseFixture::PERCENT_TYPE_ID;
        $wrd = $this->typed_word(words::PCT_ID, words::PCT, $typ_id);
        $is_percent = $wrd->is_percent($msg);
        $this->assertTrue($is_percent, $test_name);

        $test_name = 'a scaling word is no percent word';
        $wrd = $this->typed_word(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $is_percent = $wrd->is_percent($msg);
        $this->assertFalse($is_percent, $test_name);

        $test_name = 'a triple of the type percent is a percent triple';
        $trp = $this->typed_triple(triple_names::SHARE_RATIO_ID, triple_names::SHARE_RATIO, $typ_id);
        $is_percent = $trp->is_percent($msg);
        $this->assertTrue($is_percent, $test_name);

        $test_name = 'a factor triple is no percent triple';
        $trp = $this->typed_triple(
            triple_names::TARGET_PE_RATIO_ID, triple_names::TARGET_PE_RATIO, self::FACTOR_TYPE_ID);
        $is_percent = $trp->is_percent($msg);
        $this->assertFalse($is_percent, $test_name);

        $test_name = 'the phrase of the percent word is a percent phrase';
        $phr = WebPhraseFixture::word_phrase(words::PCT_ID, words::PCT, $typ_id);
        $is_percent = $phr->is_percent($msg);
        $this->assertTrue($is_percent, $test_name);

        $test_name = 'the phrase of the factor word is no percent phrase';
        $phr = WebPhraseFixture::word_phrase(words::FACTOR_ID, words::FACTOR, self::FACTOR_TYPE_ID);
        $is_percent = $phr->is_percent($msg);
        $this->assertFalse($is_percent, $test_name);
    }

    public function test_is_factor(): void
    {
        $test_name = 'the factor word is a factor';
        global $ui_sys;
        $ui_sys = $this->type_cache();
        $msg = new user_message();
        $wrd = $this->typed_word(words::FACTOR_ID, words::FACTOR, self::FACTOR_TYPE_ID);
        $is_factor = $wrd->is_factor($msg);
        $this->assertTrue($is_factor, $test_name);

        $test_name = 'the percent word is no factor';
        $typ_id = WebPhraseFixture::PERCENT_TYPE_ID;
        $wrd = $this->typed_word(words::PCT_ID, words::PCT, $typ_id);
        $is_factor = $wrd->is_factor($msg);
        $this->assertFalse($is_factor, $test_name);

        $test_name = 'a ratio of the type factor is a factor triple';
        $trp = $this->typed_triple(
            triple_names::TARGET_PE_RATIO_ID, triple_names::TARGET_PE_RATIO, self::FACTOR_TYPE_ID);
        $is_factor = $trp->is_factor($msg);
        $this->assertTrue($is_factor, $test_name);

        $test_name = 'a percent triple is no factor triple';
        $trp = $this->typed_triple(triple_names::SHARE_RATIO_ID, triple_names::SHARE_RATIO, $typ_id);
        $is_factor = $trp->is_factor($msg);
        $this->assertFalse($is_factor, $test_name);

        $test_name = 'the phrase of the factor word is a factor phrase';
        $phr = WebPhraseFixture::word_phrase(words::FACTOR_ID, words::FACTOR, self::FACTOR_TYPE_ID);
        $is_factor = $phr->is_factor($msg);
        $this->assertTrue($is_factor, $test_name);

        $test_name = 'the phrase of the percent word is no factor phrase';
        $phr = WebPhraseFixture::word_phrase(words::PCT_ID, words::PCT, $typ_id);
        $is_factor = $phr->is_factor($msg);
        $this->assertFalse($is_factor, $test_name);
    }

    public function test_is_quality(): void
    {
        $test_name = 'a value quality word is a quality';
        global $ui_sys;
        $ui_sys = $this->type_cache();
        $msg = new user_message();
        $typ_id = WebPhraseFixture::VALUE_QUALITY_TYPE_ID;
        $wrd = $this->typed_word(word_names::ASSUMED_ID, word_names::ASSUMED, $typ_id);
        $is_quality = $wrd->is_quality($msg);
        $this->assertTrue($is_quality, $test_name);

        $test_name = 'a word of the normal type is no quality';
        $wrd = $this->typed_word(word_names::MATH_ID, word_names::MATH, phrase_types::NORMAL_ID);
        $is_quality = $wrd->is_quality($msg);
        $this->assertFalse($is_quality, $test_name);

        $test_name = 'a value quality triple is a quality';
        $trp = $this->typed_triple(self::PEER_REVIEWED_ID, triple_names::PEER_REVIEWED, $typ_id);
        $is_quality = $trp->is_quality($msg);
        $this->assertTrue($is_quality, $test_name);

        $test_name = 'a triple without a type is no quality';
        $trp = $this->typed_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $is_quality = $trp->is_quality($msg);
        $this->assertFalse($is_quality, $test_name);

        $test_name = 'the phrase of a value quality word is a quality';
        $phr = WebPhraseFixture::word_phrase(word_names::ASSUMED_ID, word_names::ASSUMED, $typ_id);
        $is_quality = $phr->is_quality($msg);
        $this->assertTrue($is_quality, $test_name);

        $test_name = 'the phrase of a normal word is no quality';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH, phrase_types::NORMAL_ID);
        $is_quality = $phr->is_quality($msg);
        $this->assertFalse($is_quality, $test_name);
    }

    public function test_is_value_quality(): void
    {
        $test_name = 'the word assumed is a value quality';
        global $ui_sys;
        $ui_sys = $this->type_cache();
        $msg = new user_message();
        $typ_id = WebPhraseFixture::VALUE_QUALITY_TYPE_ID;
        $wrd = $this->typed_word(word_names::ASSUMED_ID, word_names::ASSUMED, $typ_id);
        $is_quality = $wrd->is_value_quality($msg);
        $this->assertTrue($is_quality, $test_name);

        $test_name = 'the factor word is no value quality';
        $wrd = $this->typed_word(words::FACTOR_ID, words::FACTOR, self::FACTOR_TYPE_ID);
        $is_quality = $wrd->is_value_quality($msg);
        $this->assertFalse($is_quality, $test_name);

        $test_name = 'the triple peer reviewed is a value quality';
        $trp = $this->typed_triple(self::PEER_REVIEWED_ID, triple_names::PEER_REVIEWED, $typ_id);
        $is_quality = $trp->is_value_quality($msg);
        $this->assertTrue($is_quality, $test_name);

        $test_name = 'a factor triple is no value quality';
        $trp = $this->typed_triple(
            triple_names::TARGET_PE_RATIO_ID, triple_names::TARGET_PE_RATIO, self::FACTOR_TYPE_ID);
        $is_quality = $trp->is_value_quality($msg);
        $this->assertFalse($is_quality, $test_name);

        $test_name = 'the phrase of the word assumed is a value quality';
        $phr = WebPhraseFixture::word_phrase(word_names::ASSUMED_ID, word_names::ASSUMED, $typ_id);
        $is_quality = $phr->is_value_quality($msg);
        $this->assertTrue($is_quality, $test_name);

        $test_name = 'the phrase of the factor word is no value quality';
        $phr = WebPhraseFixture::word_phrase(words::FACTOR_ID, words::FACTOR, self::FACTOR_TYPE_ID);
        $is_quality = $phr->is_value_quality($msg);
        $this->assertFalse($is_quality, $test_name);
    }

    public function test_is_hidden(): void
    {
        $test_name = 'the hidden scaling word one is hidden';
        global $ui_sys;
        $ui_sys = $this->type_cache();
        $msg = new user_message();
        $wrd = $this->typed_word(word_names::ONE_ID, word_names::ONE, self::HIDDEN_SCALING_TYPE_ID);
        $is_hidden = $wrd->is_hidden($msg);
        $this->assertTrue($is_hidden, $test_name);

        $test_name = 'a visible scaling word is not hidden';
        $wrd = $this->typed_word(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $is_hidden = $wrd->is_hidden($msg);
        $this->assertFalse($is_hidden, $test_name);

        $test_name = 'a triple of the hidden scaling type is hidden';
        $trp = $this->typed_triple(triple_names::MIO_SYMBOL_ID, triple_names::MIO_SYMBOL, self::HIDDEN_SCALING_TYPE_ID);
        $is_hidden = $trp->is_hidden($msg);
        $this->assertTrue($is_hidden, $test_name);

        $test_name = 'a triple of the visible scaling type is not hidden';
        $trp = $this->typed_triple(triple_names::MIO_SYMBOL_ID, triple_names::MIO_SYMBOL, phrase_types::SCALING_ID);
        $is_hidden = $trp->is_hidden($msg);
        $this->assertFalse($is_hidden, $test_name);
    }

    public function test_similar(): void
    {
        $test_name = 'the similar phrases of a word are the other phrases of its is a parent';
        $msg = new user_message();
        $phr_lst = $this->currency_list();
        $wrd = $this->typed_word(word_names::EURO_ID, word_names::EURO);
        $sim_lst = $wrd->similar($msg, $phr_lst);
        $sim_names = $sim_lst->names();
        $this->assertSame([triple_names::SWISS_FRANC, triple_names::US_DOLLAR_NAME], $sim_names, $test_name);

        $test_name = 'a word without an is a parent has no similar phrases';
        $wrd = $this->typed_word(word_names::CURRENCY_ID, word_names::CURRENCY);
        $sim_lst = $wrd->similar($msg, $phr_lst);
        $sim_names = $sim_lst->names();
        $this->assertSame([], $sim_names, $test_name);

        $test_name = 'the similar phrases of a triple are the other phrases of its is a parent';
        $trp = $this->typed_triple(triple_names::SWISS_FRANC_ID, triple_names::SWISS_FRANC);
        $sim_lst = $trp->similar($msg, $phr_lst);
        $sim_names = $sim_lst->names();
        $this->assertSame([word_names::EURO, triple_names::US_DOLLAR_NAME], $sim_names, $test_name);

        $test_name = 'a triple without an is a parent has no similar phrases';
        $trp = $this->typed_triple(triple_names::EURO_CURRENCY_ID, triple_names::EURO_CURRENCY);
        $sim_lst = $trp->similar($msg, $phr_lst);
        $sim_names = $sim_lst->names();
        $this->assertSame([], $sim_names, $test_name);

        $test_name = 'the similar phrases of a phrase are the other phrases of its is a parent';
        $phr = $this->typed_triple(triple_names::US_DOLLAR_ID, triple_names::US_DOLLAR_NAME)->phrase();
        $sim_lst = $phr->similar($msg, $phr_lst);
        $sim_names = $sim_lst->names();
        $this->assertSame([triple_names::SWISS_FRANC, word_names::EURO], $sim_names, $test_name);

        $test_name = 'a phrase without an is a parent has no similar phrases';
        $phr = WebPhraseFixture::word_phrase(word_names::CURRENCY_ID, word_names::CURRENCY);
        $sim_lst = $phr->similar($msg, $phr_lst);
        $sim_names = $sim_lst->names();
        $this->assertSame([], $sim_names, $test_name);
    }

    public function test_set_type(): void
    {
        $test_name = 'the type of a word is set by the code id of the type';
        global $ui_sys;
        global $sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $wrd = new word();
        $wrd->set_type(phrase_types::MEASURE, $msg);
        $typ_id = $wrd->type_id($msg);
        $this->assertSame(phrase_types::MEASURE_ID, $typ_id, $test_name);

        $test_name = 'the type of a triple is set by the code id of the type';
        $trp = new triple();
        $trp->set_type(phrase_types::MEASURE, $msg);
        $typ_id = $trp->type_id($msg);
        $this->assertSame(phrase_types::MEASURE_ID, $typ_id, $test_name);

        $test_name = 'without a type cache a word gets no type and the missing cache is reported';
        $ui_sys = null;
        $sys = $this->busy_log_writer();
        $wrd = new word();
        $wrd->set_type(phrase_types::MEASURE, $msg);
        $typ_id = $wrd->type_id($msg);
        $is_ok = $msg->is_ok();
        $this->assertNull($typ_id, $test_name);
        $this->assertFalse($is_ok, $test_name);
        $msg->reset();

        $test_name = 'without a type cache a triple gets no type and the missing cache is reported';
        $trp = new triple();
        $trp->set_type(phrase_types::MEASURE, $msg);
        $typ_id = $trp->type_id($msg);
        $is_ok = $msg->is_ok();
        $this->assertNull($typ_id, $test_name);
        $this->assertFalse($is_ok, $test_name);
    }

    public function test_get_verb(): void
    {
        $test_name = 'the verb of a triple is the verb that links its phrases';
        global $sys;
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::CITY_ZH_ID, triple_names::CITY_ZH, $phr_zh, $vrb, $phr_city);
        $trp_vrb = $trp->get_verb();
        $vrb_name = $trp_vrb->name();
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);

        $test_name = 'a triple without a verb gives an empty verb and reports the data error';
        $sys = $this->busy_log_writer();
        $trp_no_verb = $this->typed_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $trp_vrb = $trp_no_verb->get_verb();
        $vrb_name = $trp_vrb->name();
        $err_cnt = $sys->errors;
        $this->assertSame('', $vrb_name, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the verb of a triple phrase is the verb of the triple';
        $phr = $trp->phrase();
        $phr_vrb = $phr->get_verb();
        $vrb_name = $phr_vrb->name();
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);

        $test_name = 'a word phrase has no verb';
        $phr_vrb = $phr_zh->get_verb();
        $this->assertNull($phr_vrb, $test_name);
    }

    public function test_impact(): void
    {
        $test_name = 'the impact of a word is the impact that the backend has calculated';
        $wrd = $this->typed_word(word_names::ZH_ID, word_names::ZH);
        $wrd->impact = impacts::HTP_ZH_CITY;
        $wrd_impact = $wrd->impact();
        $this->assertSame(impacts::HTP_ZH_CITY, $wrd_impact, $test_name);

        $test_name = 'a word without a calculated impact has no impact';
        $wrd = $this->typed_word(word_names::MATH_ID, word_names::MATH);
        $wrd_impact = $wrd->impact();
        $this->assertSame(0.0, $wrd_impact, $test_name);

        $test_name = 'the impact of a triple is the impact that the backend has calculated';
        $trp = $this->typed_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $trp->impact = impacts::HTP_ZH_CITY;
        $trp_impact = $trp->impact();
        $this->assertSame(impacts::HTP_ZH_CITY, $trp_impact, $test_name);

        $test_name = 'a triple without a calculated impact has no impact';
        $trp = $this->typed_triple(triple_names::SWISS_FRANC_ID, triple_names::SWISS_FRANC);
        $trp_impact = $trp->impact();
        $this->assertSame(0.0, $trp_impact, $test_name);

        $test_name = 'the impact of a phrase is the impact of its word or triple';
        $wrd->impact = impacts::HIGH;
        $phr = $wrd->phrase();
        $phr_impact = $phr->impact();
        $this->assertSame(impacts::HIGH, $phr_impact, $test_name);

        $test_name = 'the phrase of a triple without a calculated impact has no impact';
        $phr = $trp->phrase();
        $phr_impact = $phr->impact();
        $this->assertSame(0.0, $phr_impact, $test_name);
    }

    public function test_get_plural(): void
    {
        $test_name = 'the plural of a word is the plural that the user has set';
        $wrd = $this->typed_word(word_names::MATH_ID, word_names::MATH);
        $wrd->plural = word_names::MATH_PLURAL;
        $plural = $wrd->get_plural();
        $this->assertSame(word_names::MATH_PLURAL, $plural, $test_name);

        $test_name = 'a word without a plural has none';
        $wrd = $this->typed_word(word_names::ZH_ID, word_names::ZH);
        $plural = $wrd->get_plural();
        $this->assertNull($plural, $test_name);

        $test_name = 'the plural of a triple is the plural that the user has set';
        $trp = $this->typed_triple(triple_names::MATH_CONST_ID, triple_names::MATH_CONST);
        $trp->plural = triple_names::MATH_CONST_PLURAL;
        $plural = $trp->get_plural();
        $this->assertSame(triple_names::MATH_CONST_PLURAL, $plural, $test_name);

        $test_name = 'a triple without a plural has none';
        $trp = $this->typed_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $plural = $trp->get_plural();
        $this->assertNull($plural, $test_name);

        $test_name = 'the plural of a phrase is the plural of its word or triple';
        $wrd = $this->typed_word(word_names::MATH_ID, word_names::MATH);
        $wrd->plural = word_names::MATH_PLURAL;
        $phr = $wrd->phrase();
        $plural = $phr->get_plural();
        $this->assertSame(word_names::MATH_PLURAL, $plural, $test_name);

        $test_name = 'the phrase of a triple without a plural has none';
        $phr = $trp->phrase();
        $plural = $phr->get_plural();
        $this->assertNull($plural, $test_name);
    }

    public function test_wrd_lst(): void
    {
        $test_name = 'the words of a triple are the words of its from and to phrase';
        $msg = new user_message();
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::CITY_ZH_ID, triple_names::CITY_ZH, $phr_zh, $vrb, $phr_city);
        $wrd_lst = $trp->wrd_lst($msg);
        $wrd_ids = $wrd_lst->ids();
        $this->assertSame([word_names::ZH_ID, word_names::CITY_ID], $wrd_ids, $test_name);

        $test_name = 'a triple without from and to phrase has no words';
        $trp_no_from = $this->typed_triple(triple_names::SWISS_FRANC_ID, triple_names::SWISS_FRANC);
        $wrd_lst = $trp_no_from->wrd_lst($msg);
        $wrd_ids = $wrd_lst->ids();
        $this->assertSame([], $wrd_ids, $test_name);

        $test_name = 'the words of a word phrase is the word itself';
        $wrd_lst = $phr_zh->wrd_lst($msg);
        $wrd_ids = $wrd_lst->ids();
        $this->assertSame([word_names::ZH_ID], $wrd_ids, $test_name);

        $test_name = 'the phrase of a triple without from and to phrase has no words';
        $phr = $trp_no_from->phrase();
        $wrd_lst = $phr->wrd_lst($msg);
        $wrd_ids = $wrd_lst->ids();
        $this->assertSame([], $wrd_ids, $test_name);
    }

    public function test_is_word_and_is_triple(): void
    {
        $test_name = 'the phrase of a word is a word';
        $phr = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $is_word = $phr->is_word();
        $this->assertTrue($is_word, $test_name);

        $test_name = 'the phrase of a triple is no word';
        $phr_trp = $this->typed_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH)->phrase();
        $is_word = $phr_trp->is_word();
        $this->assertFalse($is_word, $test_name);

        $test_name = 'the phrase of a triple is a triple';
        $is_triple = $phr_trp->is_triple();
        $this->assertTrue($is_triple, $test_name);

        $test_name = 'the phrase of a word is no triple';
        $is_triple = $phr->is_triple();
        $this->assertFalse($is_triple, $test_name);
    }

    public function test_is_same(): void
    {
        $test_name = 'two phrases with the same id are the same';
        $phr = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $is_same = $phr->is_same($phr_zh);
        $this->assertTrue($is_same, $test_name);

        $test_name = 'two phrases with different ids are not the same';
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $is_same = $phr->is_same($phr_city);
        $this->assertFalse($is_same, $test_name);

        $test_name = 'two phrases without id are the same if the names are the same';
        $phr = $this->typed_word(0, word_names::ZH)->phrase();
        $phr_zh = $this->typed_word(0, word_names::ZH)->phrase();
        $is_same = $phr->is_same($phr_zh);
        $this->assertTrue($is_same, $test_name);

        $test_name = 'two phrases without id and with different names are not the same';
        $phr_city = $this->typed_word(0, word_names::CITY)->phrase();
        $is_same = $phr->is_same($phr_city);
        $this->assertFalse($is_same, $test_name);
    }

    public function test_obj_id(): void
    {
        $test_name = 'the object id of a triple phrase is the positive id of the triple';
        $phr = $this->typed_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH)->phrase();
        $obj_id = $phr->obj_id();
        $this->assertSame(triple_names::CITY_ZH_ID, $obj_id, $test_name);

        $test_name = 'a new phrase has no object id';
        $phr = new phrase();
        $obj_id = $phr->obj_id();
        $this->assertSame(0, $obj_id, $test_name);
    }

    public function test_set_obj_id(): void
    {
        $test_name = 'the object id of a triple phrase gives the negative phrase id';
        $trp = new triple();
        $phr = $trp->phrase();
        $phr->set_obj_id(triple_names::CITY_ZH_ID);
        $phr_id = $phr->id();
        $this->assertSame(-triple_names::CITY_ZH_ID, $phr_id, $test_name);

        $test_name = 'the object id zero leaves the phrase without id';
        $phr->set_obj_id(0);
        $phr_id = $phr->id();
        $this->assertSame(0, $phr_id, $test_name);
    }

    public function test_set_description(): void
    {
        $test_name = 'the description of a phrase is the description of its word';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr->set_description(word_names::MATH_COM);
        $phr_com = $phr->get_description();
        $this->assertSame(word_names::MATH_COM, $phr_com, $test_name);

        $test_name = 'a description of null removes the description';
        $phr->set_description(null);
        $phr_com = $phr->get_description();
        $this->assertSame('', $phr_com, $test_name);
    }

    public function test_set_type_id(): void
    {
        $test_name = 'the type of a phrase is the type of its word';
        $msg = new user_message();
        $phr = WebPhraseFixture::word_phrase(word_names::KWH_ID, word_names::KWH);
        $phr->set_type_id(phrase_types::MEASURE_ID);
        $typ_id = $phr->type_id($msg);
        $this->assertSame(phrase_types::MEASURE_ID, $typ_id, $test_name);

        $test_name = 'a type of null removes the type';
        $phr->set_type_id(null);
        $typ_id = $phr->type_id($msg);
        $this->assertNull($typ_id, $test_name);
    }

    public function test_stands_for(): void
    {
        $test_name = 'a unit that is a symbol stands for the phrase that the symbol triple names';
        global $ui_sys;
        $ui_sys = $this->eur_symbol_cache();
        $phr = WebPhraseFixture::word_phrase(word_names::EUR_ID, word_names::EUR, phrase_types::MEASURE_ID);
        $phr_own = $phr->stands_for();
        $own_name = $phr_own->name();
        $this->assertSame(word_names::EURO, $own_name, $test_name);

        $test_name = 'a phrase that is no symbol stands for nothing';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr_own = $phr->stands_for();
        $this->assertNull($phr_own, $test_name);
    }

    public function test_unit_text(): void
    {
        $test_name = 'the unit text of a phrase with a symbol is the symbol';
        global $ui_sys;
        $ui_sys = $this->mio_symbol_cache();
        $msg = new user_message();
        $phr = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $unit_txt = $phr->unit_text($msg);
        $this->assertSame(word_names::MIO_SHORT, $unit_txt, $test_name);

        $test_name = 'the unit text of a phrase without a symbol is its name';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $unit_txt = $phr->unit_text($msg);
        $this->assertSame(word_names::MATH, $unit_txt, $test_name);
    }

    public function test_tooltip(): void
    {
        $test_name = 'the tooltip of a phrase that the request cache does not know is its own description';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr->set_description(word_names::MATH_COM);
        $phr_tip = $phr->tooltip($msg);
        $this->assertSame(word_names::MATH_COM, $phr_tip, $test_name);

        $test_name = 'a phrase without a description has no tooltip';
        $phr = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_tip = $phr->tooltip($msg);
        $this->assertSame('', $phr_tip, $test_name);
    }

    public function test_name_tip(): void
    {
        $test_name = 'the name of a phrase shows the description of its word as the tooltip';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr->set_description(word_names::MATH_COM);
        $tip_html = $phr->name_tip();
        $this->assertStringContainsString(word_names::MATH_COM, $tip_html, $test_name);

        $test_name = 'the name of a phrase without a description has no tooltip';
        $phr = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $tip_html = $phr->name_tip();
        $this->assertStringNotContainsString(html_base::TITLE_HTML, $tip_html, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the phrase class of the url turns the phrase into a triple with the negative phrase id';
        $msg = new user_message();
        $phr = new phrase();
        $url_arr = [
            url_var::PHRASE_CLASS => json_fields::CLASS_TRIPLE,
            url_var::ID => triple_names::CITY_ZH_ID,
            url_var::NAME => triple_names::CITY_ZH,
        ];
        $phr->url_mapper($url_arr, $msg);
        $phr_id = $phr->id();
        $this->assertSame(-triple_names::CITY_ZH_ID, $phr_id, $test_name);

        $test_name = 'a phrase without a word or triple and without the phrase class in the url reports it';
        $phr = new phrase();
        $phr->set_obj(null);
        $phr->url_mapper([url_var::ID => word_names::MATH_ID], $msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
    }

    public function test_confirm_url_of_refresh(): void
    {
        $test_name = 'the wikipedia refresh keeps the exclusion as new and old value, whose url keys are numbers for php';
        global $ui_sys;
        $msg = new user_message();
        $ui_sys = $this->views_cache();
        $ui_sys->typ_lst_cache->set_ref_types([
            WebSmallFixture::type_json(ref_types::WIKIDATA_ID, ref_types::WIKIDATA, ref_types::WIKIDATA_NAME)
            + [json_fields::DESCRIPTION => null],
        ], $msg);
        $old = $this->typed_word(word_names::MATH_ID, word_names::MATH);
        $old->excluded = true;
        $new = $this->typed_word(word_names::MATH_ID, word_names::MATH);
        $ref = new ref();
        $ref->set_id(refs::MATH_ID);
        $ref->set_predicate_id(ref_types::WIKIDATA_ID);
        $ref->set_external_key(refs::MATH_KEY);
        $new->ref_lst = new ref_list();
        $new->ref_lst->add($ref, $msg);
        $url = $old->phrase()->confirm_url_of_refresh([url_var::MASK => views::WORD_EDIT_ID], $old, $new, $msg);
        $this->assertSame(url_var::TRUE, $url[url_var::EXCLUDED] ?? null, $test_name);
        $this->assertSame(url_var::TRUE, $url[url_var::PRE . url_var::EXCLUDED] ?? null, $test_name);

        $test_name = 'the refresh of a word that is not excluded has no exclusion';
        $old->excluded = null;
        $url = $old->phrase()->confirm_url_of_refresh([url_var::MASK => views::WORD_EDIT_ID], $old, $new, $msg);
        $this->assertArrayNotHasKey(url_var::PRE . url_var::EXCLUDED, $url, $test_name);
    }

    /**
     * @return data_object the request cache with the system views that a phrase can open or be edited with
     */
    private function views_cache(): data_object
    {
        $dto = WebPhraseFixture::request_cache();
        $dto->typ_lst_cache->set_system_views([
            [json_fields::ID => views::TABLE_ID, json_fields::CODE_ID => views::TABLE],
            [json_fields::ID => views::WORD_ID, json_fields::CODE_ID => views::WORD],
            [json_fields::ID => views::WORD_EDIT_ID, json_fields::CODE_ID => views::WORD_EDIT],
            [json_fields::ID => views::TRIPLE_EDIT_ID, json_fields::CODE_ID => views::TRIPLE_EDIT],
        ]);
        return $dto;
    }

    /**
     * @return data_object the request cache with the scaling million, its symbol mio and the triple that links them
     */
    private function mio_symbol_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose phrases the asserts of the symbol read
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
        $dto = WebPhraseFixture::request_cache();
        $dto->phr_lst = $phr_lst;
        return $dto;
    }

    /**
     * @return data_object the request cache with the unit EUR, the currency Euro and the triple EUR is symbol for Euro
     */
    private function eur_symbol_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose phrases the asserts of the symbol owner read
        $phr_eur = WebPhraseFixture::word_phrase(word_names::EUR_ID, word_names::EUR, phrase_types::MEASURE_ID);
        $phr_euro = WebPhraseFixture::word_phrase(word_names::EURO_ID, word_names::EURO);
        $vrb = WebPhraseFixture::named_verb(verbs::SYMBOL_ID, verbs::SYMBOL, verbs::SYMBOL_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::EUR_SYMBOL_ID, triple_names::EUR_SYMBOL, $phr_eur, $vrb, $phr_euro);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_eur, $msg);
        $phr_lst->add($phr_euro, $msg);
        $phr_lst->add($trp->phrase(), $msg);
        $dto = WebPhraseFixture::request_cache();
        $dto->phr_lst = $phr_lst;
        return $dto;
    }

    /**
     * @return data_object the request cache of WebPhraseFixture with the phrase types that its type cache has not
     */
    private function type_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts of the type checks read
        $dto = WebPhraseFixture::request_cache();
        $phr_typ = $dto->typ_lst_cache->phr_typ;
        $phr_typ->set_from_json_array([
            WebSmallFixture::type_json(phrase_types::TIME_ID, phrase_types::TIME, phrase_types::TIME_NAME),
            WebSmallFixture::type_json(self::TIME_JUMP_TYPE_ID, phrase_types::TIME_JUMP, phrase_types::TIME_JUMP_NAME),
            WebSmallFixture::type_json(self::FACTOR_TYPE_ID, phrase_types::FACTOR, phrase_types::FACTOR_NAME),
            WebSmallFixture::type_json(
                self::NON_UNIT_TYPE_ID, phrase_types::MEASURE_NON_UNIT, phrase_types::MEASURE_NON_UNIT_NAME),
            WebSmallFixture::type_json(
                self::HIDDEN_SCALING_TYPE_ID, phrase_types::SCALING_HIDDEN, phrase_types::SCALING_HIDDEN_NAME),
        ], $msg);
        return $dto;
    }

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @param int|null $type_id the id of the phrase type in the type cache of this test, null for no type
     * @return word the word as the api sends it
     */
    private function typed_word(int $id, string $name, ?int $type_id = null): word
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        $wrd->set_type_id($type_id);
        return $wrd;
    }

    /**
     * @param int $id the database id of the triple
     * @param string $name the name of the triple
     * @param int|null $type_id the id of the phrase type in the type cache of this test, null for no type
     * @return triple the triple without phrases and verb, as the api sends a triple that a list names
     */
    private function typed_triple(int $id, string $name, ?int $type_id = null): triple
    {
        return WebPhraseFixture::named_triple($id, $name, null, null, null, $type_id);
    }

    /**
     * @return phrase_list the word currency with Swiss franc, Euro and US dollar, which are linked to it by is a
     */
    private function currency_list(): phrase_list
    {
        $msg = new user_message(); // not reported: a fixture, whose phrases the asserts of the similar phrases read
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $phr_cur = WebPhraseFixture::word_phrase(word_names::CURRENCY_ID, word_names::CURRENCY);
        $phr_chf = $this->typed_triple(triple_names::SWISS_FRANC_ID, triple_names::SWISS_FRANC)->phrase();
        $phr_eur = WebPhraseFixture::word_phrase(word_names::EURO_ID, word_names::EURO);
        $phr_usd = $this->typed_triple(triple_names::US_DOLLAR_ID, triple_names::US_DOLLAR_NAME)->phrase();
        $trp_chf = WebPhraseFixture::named_triple(
            triple_names::SWISS_FRANC_CURRENCY_ID, triple_names::SWISS_FRANC_CURRENCY, $phr_chf, $vrb, $phr_cur);
        $trp_eur = WebPhraseFixture::named_triple(
            triple_names::EURO_CURRENCY_ID, triple_names::EURO_CURRENCY, $phr_eur, $vrb, $phr_cur);
        $trp_usd = WebPhraseFixture::named_triple(
            triple_names::US_DOLLAR_CURRENCY_ID, triple_names::US_DOLLAR_CURRENCY, $phr_usd, $vrb, $phr_cur);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_cur, $msg);
        $phr_lst->add($trp_chf->phrase(), $msg);
        $phr_lst->add($phr_eur, $msg);
        $phr_lst->add($trp_eur->phrase(), $msg);
        $phr_lst->add($trp_usd->phrase(), $msg);
        return $phr_lst;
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
}
