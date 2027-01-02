<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgPhraseTest extends TestCase
{

    private mixed $sys_keep = null;
    private mixed $cfg_keep = null;

    protected function setUp(): void
    {
        global $sys;
        global $cfg;
        $this->sys_keep = $sys ?? null;
        $this->cfg_keep = $cfg ?? null;
        $sys = CfgPhraseFixture::system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        global $cfg;
        $sys = $this->sys_keep;
        $cfg = $this->cfg_keep;
    }

    public function test_is_year(): void
    {
        $test_name = 'the phrase year is the year';
        $wrd = CfgPhraseFixture::typed_word(CfgPhraseFixture::YEAR_ID, words::YEAR, phrase_types::TIME);
        $phr = $wrd->phrase();
        $this->assertTrue($phr->is_year(), $test_name);

        $test_name = 'a single year is not the phrase year';
        $wrd = CfgPhraseFixture::typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME);
        $phr = $wrd->phrase();
        $this->assertFalse($phr->is_year(), $test_name);
    }

    public function test_usage_and_impact(): void
    {
        $test_name = 'the set usage is returned';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $phr = $wrd->phrase();
        $phr->set_usage(triple_names::SYSTEM_TEST_ADD_USAGE);
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_USAGE, $phr->usage(), $test_name);
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_USAGE, $phr->get_usage(), $test_name);

        $test_name = 'a not yet counted usage is zero or null';
        $phr->set_usage(null);
        $this->assertSame(0, $phr->usage(), $test_name);
        $this->assertNull($phr->get_usage(), $test_name);

        $test_name = 'the set impact is returned';
        $phr->set_impact(triple_names::SYSTEM_TEST_ADD_IMPACT);
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_IMPACT, $phr->impact(), $test_name);
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_IMPACT, $phr->get_impact(), $test_name);

        $test_name = 'a not yet rated impact is zero or null';
        $phr->set_impact(null);
        $this->assertSame(0.0, $phr->impact(), $test_name);
        $this->assertNull($phr->get_impact(), $test_name);
    }

    public function test_code_id(): void
    {
        $test_name = 'the code id of the word is the code id of the phrase';
        $wrd = CfgPhraseFixture::typed_word(CfgPhraseFixture::YEAR_ID, words::YEAR, phrase_types::TIME);
        $wrd->set_code_id_db(words::YEAR);
        $phr = $wrd->phrase();
        $this->assertSame(words::YEAR, $phr->code_id(), $test_name);

        $test_name = 'a phrase of a word without code id has no code id';
        $wrd = CfgPhraseFixture::typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME);
        $phr = $wrd->phrase();
        $this->assertNull($phr->code_id(), $test_name);
    }

    public function test_from_and_to(): void
    {
        $test_name = 'the from and to of a triple phrase are set';
        $trp = CfgPhraseFixture::linked_triple();
        $phr = $trp->phrase();
        $this->assertFalse($phr->from_empty(), $test_name);
        $this->assertFalse($phr->to_empty(), $test_name);
        $this->assertSame(word_names::ZH_ID, $phr->from_id(), $test_name);
        $this->assertSame(word_names::CITY_ID, $phr->to_id(), $test_name);

        $test_name = 'the names of the from and to of a triple phrase';
        $from = $phr->fob();
        $to = $phr->tob();
        $this->assertSame(word_names::ZH, $from->name(), $test_name);
        $this->assertSame(word_names::CITY, $to->name(), $test_name);

        $test_name = 'a word phrase has neither from nor to';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $phr = $wrd->phrase();
        $this->assertTrue($phr->from_empty(), $test_name);
        $this->assertTrue($phr->to_empty(), $test_name);
        $this->assertSame(0, $phr->from_id(), $test_name);
        $this->assertSame(0, $phr->to_id(), $test_name);
        $this->assertNull($phr->fob(), $test_name);
        $this->assertNull($phr->tob(), $test_name);
    }

    public function test_is_word_and_triple(): void
    {
        $test_name = 'the phrase of a triple is a triple';
        $trp = CfgPhraseFixture::linked_triple();
        $phr = $trp->phrase();
        $this->assertTrue($phr->is_triple(), $test_name);
        $this->assertFalse($phr->is_word(), $test_name);

        $test_name = 'the phrase of a word is a word';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $phr = $wrd->phrase();
        $this->assertTrue($phr->is_word(), $test_name);
        $this->assertFalse($phr->is_triple(), $test_name);
    }

    public function test_id_obj(): void
    {
        $test_name = 'the object id of a triple phrase is the positive triple id';
        $trp = CfgPhraseFixture::linked_triple();
        $phr = $trp->phrase();
        $this->assertSame(triple_names::CITY_ZH_ID, $phr->id_obj(), $test_name);

        $test_name = 'a new phrase has the object id zero';
        $phr = new phrase(new user());
        $this->assertSame(0, $phr->id_obj(), $test_name);
    }

    public function test_set_id_from_obj(): void
    {
        $test_name = 'the id of a triple is set as negative phrase id';
        $phr = new phrase(new user());
        $phr->set_id_from_obj(triple_names::CITY_ZH_ID, triple::class);
        $this->assertTrue($phr->is_triple(), $test_name);
        $this->assertSame(-triple_names::CITY_ZH_ID, $phr->id(), $test_name);

        $test_name = 'the id of a word is not set as triple';
        $phr = new phrase(new user());
        $phr->set_id_from_obj(word_names::ZH_ID, word::class);
        $this->assertFalse($phr->is_triple(), $test_name);
        $this->assertSame(word_names::ZH_ID, $phr->id(), $test_name);
    }

    public function test_no_id_but_name_and_is_valid(): void
    {
        $test_name = 'a phrase with a name but without id';
        $wrd = CfgPhraseFixture::typed_word(0, word_names::ZH);
        $phr = $wrd->phrase();
        $this->assertTrue($phr->no_id_but_name(), $test_name);
        $this->assertFalse($phr->is_valid(), $test_name);

        $test_name = 'a phrase with id and name is valid';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $phr = $wrd->phrase();
        $this->assertFalse($phr->no_id_but_name(), $test_name);
        $this->assertTrue($phr->is_valid(), $test_name);
    }

    public function test_db_ready(): void
    {
        $test_name = 'a phrase with a name can be added to the database';
        $msg = new user_message();
        $wrd = CfgPhraseFixture::typed_word(0, word_names::ZH);
        $phr = $wrd->phrase();
        $this->assertTrue($phr->db_ready($msg), $test_name);
        $this->assertTrue($phr->can_be_ready($msg), $test_name);

        $test_name = 'a phrase without id and name cannot be added to the database';
        $phr = new phrase(new user());
        $this->assertFalse($phr->db_ready($msg), $test_name);
        $msg->reset();
        $this->assertFalse($phr->can_be_ready($msg), $test_name);
    }

    public function test_main_word(): void
    {
        $test_name = 'the main word of a word phrase is the word';
        $msg = new user_message();
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $phr = $wrd->phrase();
        $this->assertSame($wrd, $phr->main_word($msg), $test_name);

        $test_name = 'a phrase without id and name has no main word and logs the error';
        global $sys;
        $phr = new phrase(new user());
        $this->assertNull($phr->main_word($msg), $test_name);
        $this->assertSame(1, $sys->log_dropped, $test_name);
    }

    public function test_is_time_percent_scaling_and_type(): void
    {
        $test_name = 'a phrase of a time word is a time phrase';
        $msg = new user_message();
        $wrd = CfgPhraseFixture::typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME);
        $phr = $wrd->phrase();
        $this->assertTrue($phr->is_time($msg), $test_name);
        $this->assertTrue($phr->is_type(phrase_types::TIME), $test_name);

        $test_name = 'a phrase of a word without type is no time phrase';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $phr_zh = $wrd->phrase();
        $this->assertFalse($phr_zh->is_time($msg), $test_name);
        $this->assertFalse($phr_zh->is_type(phrase_types::TIME), $test_name);

        $test_name = 'a phrase of a percent word is a percent phrase';
        $wrd = CfgPhraseFixture::typed_word(words::PCT_ID, words::PCT, phrase_types::PERCENT);
        $phr = $wrd->phrase();
        $this->assertTrue($phr->is_percent($msg), $test_name);

        $test_name = 'a phrase of a word without type is no percent phrase';
        $this->assertFalse($phr_zh->is_percent($msg), $test_name);

        $test_name = 'a phrase of a scaling triple is a scaling phrase';
        $trp = CfgPhraseFixture::linked_triple('', phrase_types::SCALING);
        $phr = $trp->phrase();
        $this->assertTrue($phr->is_scaling(), $test_name);

        $test_name = 'a phrase of a word without type is no scaling phrase';
        $this->assertFalse($phr_zh->is_scaling(), $test_name);
    }

    public function test_type_name_and_code_id(): void
    {
        $test_name = 'the type of the word is the type of the phrase';
        $msg = new user_message();
        $wrd = CfgPhraseFixture::typed_word(words::CHF_ID, words::CHF, phrase_types::MEASURE);
        $phr = $wrd->phrase();
        $this->assertSame(phrase_types::MEASURE_NAME, $phr->type_name(), $test_name);
        $this->assertSame(phrase_types::MEASURE, $phr->type_code_id($msg), $test_name);

        $test_name = 'a phrase of a word without type has no type';
        $wrd = CfgPhraseFixture::typed_word(words::CHF_ID, words::CHF);
        $phr = $wrd->phrase();
        $this->assertSame('', $phr->type_name(), $test_name);
        $this->assertNull($phr->type_code_id($msg), $test_name);
    }

    /**
     * only with the symbols and aliases switched off, because else the linked phrases are read from the database
     */
    public function test_formula_selection(): void
    {
        global $cfg;

        $test_name = 'without symbols and aliases the formulas are selected by the phrase alone';
        $cfg = $this->config_without_symbols_and_aliases();
        $msg = new user_message();
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $phr = $wrd->phrase();
        $phr_lst = $phr->formula_selection($msg);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::ZH], $phr_names, $test_name);
    }

    /**
     * @return object the pod config that includes neither the formulas of the symbols nor of the aliases of a phrase
     */
    private function config_without_symbols_and_aliases(): object
    {
        return new class {
            public function symbol_formulas_included(): bool
            {
                return false;
            }

            public function alias_formulas_included(): bool
            {
                return false;
            }
        };
    }

}
