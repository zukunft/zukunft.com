<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebValueTest extends TestCase
{
    // between the phrase names of a unit key, which unit_key joins with this literal
    private const string KEY_SEP = ', ';
    // the measure and the scaling of the inhabitant values in alphabetic order
    private const string UNIT_KEY_INHABITANTS = word_names::INHABITANTS . self::KEY_SEP . word_names::MIO;
    // the phrase names of the inhabitants of Switzerland in alphabetic order, so the year first
    private const string NAME_KEY_CH = word_names::YEAR_2019 . self::KEY_SEP . words::CH
        . self::KEY_SEP . word_names::INHABITANTS . self::KEY_SEP . word_names::MIO;
    // the impact of the phrase of the more relevant value
    private const float IMPACT_HIGH = 0.9;
    // the value with the more relevant phrase first, although its number is smaller
    private const array NUMBERS_BY_IMPACT = [
        values::CANTON_ZH_INHABITANTS_2020_IN_MIO,
        values::CH_INHABITANTS_2019_IN_MIO,
    ];
    // the values with the same impact and unit with the bigger number first
    private const array NUMBERS_BIGGER_FIRST = [
        values::CH_INHABITANTS_2019_IN_MIO,
        values::CANTON_ZH_INHABITANTS_2020_IN_MIO,
    ];

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys, $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // without a translator a message is the english text of its message id
        $mtr = null;
        $this->set_type_cache();
    }

    protected function tearDown(): void
    {
        global $ui_sys, $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_is_null(): void
    {
        $test_name = 'a value without a number is null';
        $val = new value();
        $is_null = $val->is_null();
        $this->assertTrue($is_null, $test_name);

        $test_name = 'a value with the number zero is not null';
        $val->number = 0.0;
        $is_null = $val->is_null();
        $this->assertFalse($is_null, $test_name);
    }

    public function test_set_is_std(): void
    {
        $test_name = 'a value with a user overwrite is not the standard value';
        $val = new value();
        $val->set_is_std(false);
        $is_std = $val->is_std();
        $this->assertFalse($is_std, $test_name);

        $test_name = 'without a parameter the value is the standard value again';
        $val->set_is_std();
        $is_std = $val->is_std();
        $this->assertTrue($is_std, $test_name);
    }

    public function test_unit_key(): void
    {
        $test_name = 'the unit key names the measure and the scaling phrases in alphabetic order';
        $msg = new user_message();
        $val = $this->value_ch();
        $key = $val->unit_key($msg);
        $this->assertSame(self::UNIT_KEY_INHABITANTS, $key, $test_name);

        $test_name = 'a value without a unit phrase has an empty unit key';
        $val = $this->value_without_unit();
        $key = $val->unit_key($msg);
        $this->assertSame('', $key, $test_name);
    }

    public function test_time_phrase(): void
    {
        $test_name = 'the time phrase is the phrase of the type time';
        $msg = new user_message();
        $val = $this->value_ch();
        $phr = $val->time_phrase($msg);
        $phr_name = $phr?->name();
        $this->assertSame(word_names::YEAR_2019, $phr_name, $test_name);

        $test_name = 'a value without a time phrase has no time phrase';
        $val = $this->value_without_time();
        $phr = $val->time_phrase($msg);
        $this->assertNull($phr, $test_name);
    }

    public function test_sorted(): void
    {
        $test_name = 'the value of the more relevant phrase is shown first';
        $msg = new user_message();
        $srt_lst = value::sorted([$this->value_ch(), $this->value_zh(self::IMPACT_HIGH)], $msg);
        $nbr_lst = $this->numbers($srt_lst);
        $this->assertSame(self::NUMBERS_BY_IMPACT, $nbr_lst, $test_name);

        $test_name = 'of two values with the same impact and unit the bigger number is shown first';
        $srt_lst = value::sorted([$this->value_zh(0.0), $this->value_ch()], $msg);
        $nbr_lst = $this->numbers($srt_lst);
        $this->assertSame(self::NUMBERS_BIGGER_FIRST, $nbr_lst, $test_name);

        $test_name = 'an empty list stays empty';
        $srt_lst = value::sorted([], $msg);
        $this->assertSame([], $srt_lst, $test_name);
    }

    public function test_warning_text(): void
    {
        $test_name = 'a value with one unit has no warning';
        $msg = new user_message();
        $val = $this->value_ch();
        $wrn_txt = $val->warning_text($msg);
        $this->assertSame('', $wrn_txt, $test_name);

        $test_name = 'the warning of a value with two units names both units';
        $val->grp->add($this->phrase(words::CHF_ID, words::CHF, phrase_types::MEASURE_ID));
        $wrn_txt = $val->warning_text($msg);
        $this->assertStringContainsString(word_names::INHABITANTS, $wrn_txt, $test_name);
        $this->assertStringContainsString(words::CHF, $wrn_txt, $test_name);
    }

    public function test_figure(): void
    {
        $test_name = 'the figure of a value holds the value';
        $val = new value();
        $fig = $val->figure();
        $fig_obj = $fig->obj();
        $this->assertSame($val, $fig_obj, $test_name);

        $test_name = 'the figure of a value without an id has no id';
        $val = new value();
        $fig = $val->figure();
        $fig_id = $fig->id();
        $this->assertSame(0, $fig_id, $test_name);
    }

    public function test_match_all(): void
    {
        $test_name = 'a value matches the names of all its phrases';
        $val = $this->value_ch();
        $is_match = $val->match_all([words::CH, word_names::YEAR_2019]);
        $this->assertTrue($is_match, $test_name);

        $test_name = 'a value does not match if one name is not a name of its phrases';
        $val = $this->value_ch();
        $is_match = $val->match_all([words::CH, word_names::YEAR_2020]);
        $this->assertFalse($is_match, $test_name);
    }

    public function test_is_id_set(): void
    {
        $test_name = 'a value with a group id has its id set';
        $val = new value();
        // the id of a value is the id of its group, as the api mapper sets both
        $val->set_id(groups::CH_2019_MIO);
        $val->grp->set_id(groups::CH_2019_MIO);
        $is_set = $val->is_id_set();
        $this->assertTrue($is_set, $test_name);

        $test_name = 'a new value has no id set';
        $val = new value();
        $is_set = $val->is_id_set();
        $this->assertFalse($is_set, $test_name);
    }

    public function test_is_percent(): void
    {
        $test_name = 'a value with a phrase of the type percent is a percent value';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $msg = new user_message();
        $val = new value();
        $val->grp->add(WebPhraseFixture::word_phrase(words::PCT_ID, words::PCT, WebPhraseFixture::PERCENT_TYPE_ID));
        $is_pct = $val->is_percent($msg);
        $this->assertTrue($is_pct, $test_name);

        $test_name = 'a value without a percent phrase is no percent value';
        $val = $this->value_ch();
        $is_pct = $val->is_percent($msg);
        $this->assertFalse($is_pct, $test_name);
    }

    public function test_name_key(): void
    {
        $test_name = 'the name key of a value names its phrases in alphabetic order';
        $val = $this->value_ch();
        $key = $val->name_key();
        $this->assertSame(self::NAME_KEY_CH, $key, $test_name);

        $test_name = 'a value without phrases has an empty name key';
        $val = new value();
        $key = $val->name_key();
        $this->assertSame('', $key, $test_name);
    }

    public function test_impact(): void
    {
        $test_name = 'the impact of a value is the highest impact of its phrases';
        $val = $this->value_zh(self::IMPACT_HIGH);
        $impact = $val->impact();
        $this->assertSame(self::IMPACT_HIGH, $impact, $test_name);

        $test_name = 'a value without phrases has no impact';
        $val = new value();
        $impact = $val->impact();
        $this->assertSame(0.0, $impact, $test_name);
    }

    public function test_set_phrases_of_fields(): void
    {
        $test_name = 'a value gets the phrases that a list answer names once';
        $val = new value();
        $phr = $this->phrase(words::CH_ID, words::CH, phrase_types::NORMAL_ID);
        $val->set_phrases_of_fields([json_fields::PHRASES => [$phr]]);
        $phr_lst = $val->phr_lst();
        $phr_names = $phr_lst->names();
        $this->assertSame([words::CH], $phr_names, $test_name);

        $test_name = 'a list answer without phrases sets no phrase';
        $val = new value();
        $val->set_phrases_of_fields([]);
        $phr_lst = $val->phr_lst();
        $phr_names = $phr_lst->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the number field of a value is changed by the url var of the numeric value';
        $val = new value();
        $fld_map = $val->db_fld_to_url();
        $url_key = $fld_map[value_fields::FLD_VALUE];
        $this->assertSame(url_var::NUMERIC_VALUE, $url_key, $test_name);

        $test_name = 'the id field of a value cannot be changed by a url var';
        $val = new value();
        $fld_map = $val->db_fld_to_url();
        $this->assertArrayNotHasKey(value_fields::FLD_ID, $fld_map, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'a value is shown by the names of its phrases';
        $val = $this->value_ch();
        $val_txt = $val->display();
        $this->assertStringContainsString(words::CH, $val_txt, $test_name);

        $test_name = 'a value without phrases shows no name';
        $val = new value();
        $val_txt = $val->display();
        $this->assertSame('', $val_txt, $test_name);
    }

    public function test_name_tip(): void
    {
        $test_name = 'the name tip of a value names its phrases';
        $msg = new user_message();
        $val = $this->value_ch();
        $tip_html = $val->name_tip($msg);
        $this->assertStringContainsString(words::CH, $tip_html, $test_name);

        $test_name = 'the name tip of a value does not name the phrases of the header again';
        $phr_lst = new phrase_list();
        $phr_lst->add($this->phrase(words::CH_ID, words::CH, phrase_types::NORMAL_ID), $msg);
        $tip_html = $val->name_tip($msg, $phr_lst);
        $this->assertStringNotContainsString(words::CH, $tip_html, $test_name);
    }

    /**
     * @return value the inhabitants of Switzerland in million of 2019
     */
    private function value_ch(): value
    {
        $val = new value();
        $val->number = values::CH_INHABITANTS_2019_IN_MIO;
        $val->grp->add($this->phrase(words::CH_ID, words::CH, phrase_types::NORMAL_ID));
        $val->grp->add($this->phrase(word_names::INHABITANT_ID, word_names::INHABITANTS, phrase_types::MEASURE_ID));
        $val->grp->add($this->phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID));
        $val->grp->add($this->phrase(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME_ID));
        return $val;
    }

    /**
     * @param float $impact the impact of the phrase of the canton
     * @return value the inhabitants of the canton of Zurich in million of 2020
     */
    private function value_zh(float $impact): value
    {
        $val = new value();
        $val->number = values::CANTON_ZH_INHABITANTS_2020_IN_MIO;
        $val->grp->add($this->phrase(word_names::ZH_ID, word_names::ZH, phrase_types::NORMAL_ID, $impact));
        $val->grp->add($this->phrase(word_names::INHABITANT_ID, word_names::INHABITANTS, phrase_types::MEASURE_ID));
        $val->grp->add($this->phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID));
        $val->grp->add($this->phrase(word_names::YEAR_2020_ID, word_names::YEAR_2020, phrase_types::TIME_ID));
        return $val;
    }

    /**
     * @return value a number of Switzerland of 2019 without a unit
     */
    private function value_without_unit(): value
    {
        $val = new value();
        $val->number = values::CH_INHABITANTS_2019_IN_MIO;
        $val->grp->add($this->phrase(words::CH_ID, words::CH, phrase_types::NORMAL_ID));
        $val->grp->add($this->phrase(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME_ID));
        return $val;
    }

    /**
     * @return value the inhabitants of Switzerland in million without a time
     */
    private function value_without_time(): value
    {
        $val = new value();
        $val->number = values::CH_INHABITANTS_2019_IN_MIO;
        $val->grp->add($this->phrase(words::CH_ID, words::CH, phrase_types::NORMAL_ID));
        $val->grp->add($this->phrase(word_names::INHABITANT_ID, word_names::INHABITANTS, phrase_types::MEASURE_ID));
        return $val;
    }

    /**
     * @param int $id the id of the word
     * @param string $name the name of the word
     * @param int $type_id the id of the phrase type
     * @param float $impact the impact of the word used to sort the values
     * @return phrase the word as a phrase
     */
    private function phrase(int $id, string $name, int $type_id, float $impact = 0.0): phrase
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        $wrd->set_type_id($type_id);
        $wrd->impact = $impact;
        return $wrd->phrase();
    }

    /**
     * @param value[] $val_lst the values in the order of a list
     * @return float[] the numbers of the values in the same order
     */
    private function numbers(array $val_lst): array
    {
        return array_map(fn(value $val) => $val->number(), $val_lst);
    }

    /**
     * fill the frontend cache with the phrase types of the tests
     */
    private function set_type_cache(): void
    {
        global $ui_sys;
        $msg = new user_message(); // not reported: a helper, whose types the asserts of the type checks read
        $typ_lst = new type_lists();
        $typ_lst->set_phrase_types([
            $this->type(phrase_types::NORMAL_ID, phrase_types::NORMAL, phrase_types::NORMAL_NAME),
            $this->type(phrase_types::TIME_ID, phrase_types::TIME, phrase_types::TIME_NAME),
            $this->type(phrase_types::MEASURE_ID, phrase_types::MEASURE, phrase_types::MEASURE_NAME),
            $this->type(phrase_types::SCALING_ID, phrase_types::SCALING, phrase_types::SCALING_NAME),
        ], $msg);
        $ui_sys = (object)['cfg' => null, 'typ_lst_cache' => $typ_lst];
    }

    /**
     * @param int $id the id of the type
     * @param string $code_id the code id of the type
     * @param string $name the name of the type
     * @return array the type as the api sends it
     */
    private function type(int $id, string $code_id, string $name): array
    {
        return [
            json_fields::ID => $id,
            json_fields::CODE_ID => $code_id,
            json_fields::NAME => $name,
        ];
    }
}
