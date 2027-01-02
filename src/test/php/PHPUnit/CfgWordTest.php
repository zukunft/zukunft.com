<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgWordTest extends TestCase
{
    // the time jump test word has no id const, because only the write tests add it
    private const int TIME_JUMP_ID = 1;

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        $sys = CfgPhraseFixture::system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_update_usage(): void
    {
        $test_name = 'the usage counts the loaded related phrases';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $wrd_city = CfgPhraseFixture::typed_word(word_names::CITY_ID, word_names::CITY);
        $phr_lst = new phrase_list(new user());
        $phr_lst->add($wrd_city->phrase());
        $wrd->phrases_related = $phr_lst;
        $wrd->update_usage();
        $this->assertSame(1, $wrd->usage, $test_name);

        $test_name = 'without loaded related objects the usage is zero';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $wrd->update_usage();
        $this->assertSame(0, $wrd->usage, $test_name);
    }

    public function test_is_time_and_time_jump(): void
    {
        $test_name = 'a word of the type time is a time word';
        $wrd = CfgPhraseFixture::typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME);
        $this->assertTrue($wrd->is_time(), $test_name);

        $test_name = 'a word without type is no time word';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $this->assertFalse($wrd->is_time(), $test_name);

        $test_name = 'a word of the type time jump is a time jump';
        $wrd = CfgPhraseFixture::typed_word(self::TIME_JUMP_ID, word_names::TEST_TIME_JUMP, phrase_types::TIME_JUMP);
        $this->assertTrue($wrd->is_time_jump(), $test_name);

        $test_name = 'a time word is no time jump';
        $wrd = CfgPhraseFixture::typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME);
        $this->assertFalse($wrd->is_time_jump(), $test_name);
    }

    public function test_is_info_and_percent(): void
    {
        $test_name = 'a word of the type information is an info word';
        $wrd = CfgPhraseFixture::typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::INFO);
        $this->assertTrue($wrd->is_info(), $test_name);

        $test_name = 'a time word is no info word';
        $wrd = CfgPhraseFixture::typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME);
        $this->assertFalse($wrd->is_info(), $test_name);

        $test_name = 'a word of the type percent is a percent word';
        $wrd = CfgPhraseFixture::typed_word(words::PCT_ID, words::PCT, phrase_types::PERCENT);
        $this->assertTrue($wrd->is_percent(), $test_name);

        $test_name = 'a word without type is no percent word';
        $wrd = CfgPhraseFixture::typed_word(words::PCT_ID, words::PCT);
        $this->assertFalse($wrd->is_percent(), $test_name);
    }

    public function test_is_measure_scaling_and_type(): void
    {
        $test_name = 'a word of the type measure unit is a measure';
        $wrd = CfgPhraseFixture::typed_word(words::CHF_ID, words::CHF, phrase_types::MEASURE);
        $this->assertTrue($wrd->is_measure(), $test_name);

        $test_name = 'a scaling word is no measure';
        $wrd = CfgPhraseFixture::typed_word(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING);
        $this->assertFalse($wrd->is_measure(), $test_name);

        $test_name = 'a word of a scaling type is a scaling word';
        $wrd = CfgPhraseFixture::typed_word(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING);
        $this->assertTrue($wrd->is_scaling(), $test_name);

        $test_name = 'a measure word is no scaling word';
        $wrd = CfgPhraseFixture::typed_word(words::CHF_ID, words::CHF, phrase_types::MEASURE);
        $this->assertFalse($wrd->is_scaling(), $test_name);

        $test_name = 'a word has the type that has been set';
        $wrd = CfgPhraseFixture::typed_word(words::CHF_ID, words::CHF, phrase_types::MEASURE);
        $this->assertTrue($wrd->is_type(phrase_types::MEASURE), $test_name);

        $test_name = 'a word does not have another type';
        $this->assertFalse($wrd->is_type(phrase_types::TIME), $test_name);
    }

    public function test_type_code_id_and_names(): void
    {
        $test_name = 'the code id of the type is returned';
        $wrd = CfgPhraseFixture::typed_word(words::CHF_ID, words::CHF, phrase_types::MEASURE);
        $this->assertSame(phrase_types::MEASURE, $wrd->type_code_id(), $test_name);

        $test_name = 'a word without type has no type code id';
        $wrd_plain = CfgPhraseFixture::typed_word(words::CHF_ID, words::CHF);
        $this->assertNull($wrd_plain->type_code_id(), $test_name);

        $test_name = 'the name of the type is returned';
        $this->assertSame(phrase_types::MEASURE_NAME, $wrd->type_name(), $test_name);

        $test_name = 'a word without type has an empty type name';
        $this->assertSame('', $wrd_plain->type_name(), $test_name);

        $test_name = 'the name of the type or null is the name';
        $this->assertSame(phrase_types::MEASURE_NAME, $wrd->type_name_or_null(), $test_name);

        $test_name = 'the name of a missing type or null is null';
        $this->assertNull($wrd_plain->type_name_or_null(), $test_name);
    }

    public function test_translation_from_row(): void
    {
        $test_name = 'the plural of the translation row is read';
        $wrd = CfgPhraseFixture::typed_word(word_names::MATH_ID, word_names::MATH);
        $row = [
            language::FLD_ID => languages::DEFAULT_ID,
            word_fields::FLD_NAME => word_names::MATH,
            fields::FLD_DESCRIPTION => word_names::MATH_COM,
            word_fields::FLD_PLURAL => word_names::MATH_PLURAL,
        ];
        $trl = $wrd->translation_from_row($row);
        $this->assertSame(word_names::MATH_PLURAL, $trl->plural, $test_name);
        $this->assertSame(word_names::MATH, $trl->name, $test_name);

        $test_name = 'a translation row without plural has no plural';
        $row[word_fields::FLD_PLURAL] = null;
        $trl = $wrd->translation_from_row($row);
        $this->assertNull($trl->plural, $test_name);
    }

    public function test_set_translation(): void
    {
        $test_name = 'the plural of the translation is set';
        $wrd = CfgPhraseFixture::typed_word(word_names::MATH_ID, word_names::MATH);
        $trl = new translation(languages::DEFAULT_ID);
        $trl->name = word_names::MATH;
        $trl->plural = word_names::MATH_PLURAL;
        $wrd->set_translation($trl);
        $this->assertSame(word_names::MATH_PLURAL, $wrd->plural, $test_name);

        $test_name = 'a translation without plural removes the plural';
        $trl->plural = null;
        $wrd->set_translation($trl);
        $this->assertNull($wrd->plural, $test_name);
    }

    public function test_set_and_get_view_id(): void
    {
        $test_name = 'the remembered default view id is returned';
        $wrd = CfgPhraseFixture::typed_word(word_names::MATH_ID, word_names::MATH);
        $wrd->set_view_id(views::WORD_ID);
        $this->assertSame(views::WORD_ID, $wrd->get_view_id(), $test_name);

        $test_name = 'the view id zero means no default view';
        $wrd->set_view_id(0);
        $this->assertSame(0, $wrd->get_view_id(), $test_name);
    }

}
