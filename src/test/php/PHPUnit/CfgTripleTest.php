<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgTripleTest extends TestCase
{
    // the text that get_verb_code_id returns for a triple without verb, because it has no message id
    private const string VERB_ID_ZERO = 'verb with id is zero';
    // the separator of the from, verb and to name in the link key, because link_key uses it as a literal
    private const string KEY_SEP = '|';
    // a verb id that the verb cache of the unit tests does not have
    private const int VERB_ID_MISSING = 9999;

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

    public function test_get_verb_code_id(): void
    {
        $test_name = 'the code id of the verb is returned';
        $trp = CfgPhraseFixture::linked_triple();
        $this->assertSame(verbs::IS, $trp->get_verb_code_id(), $test_name);

        $test_name = 'a triple without verb returns the missing verb text';
        $trp = new triple(new user());
        $this->assertSame(self::VERB_ID_ZERO, $trp->get_verb_code_id(), $test_name);

        $test_name = 'the text for a verb that is missing in the cache names the verb id';
        $trp = new triple(new user());
        $trp->set_verb_id(self::VERB_ID_MISSING);
        $vrb_txt = $trp->get_verb_code_id();
        $vrb_id_txt = (string)self::VERB_ID_MISSING;
        $this->assertStringContainsString($vrb_id_txt, $vrb_txt, $test_name);
    }

    public function test_get_predicate_code_id_and_name(): void
    {
        $test_name = 'the predicate code id is the code id of the verb';
        $trp = CfgPhraseFixture::linked_triple();
        $this->assertSame(verbs::IS, $trp->get_predicate_code_id(), $test_name);

        $test_name = 'a triple without verb has no predicate code id';
        $trp_no_verb = new triple(new user());
        $this->assertSame(self::VERB_ID_ZERO, $trp_no_verb->get_predicate_code_id(), $test_name);

        $test_name = 'the predicate name is the name of the verb';
        $this->assertSame(verbs::IS_NAME, $trp->predicate_name(), $test_name);

        $test_name = 'a triple without verb has an empty predicate name';
        $this->assertSame('', $trp_no_verb->predicate_name(), $test_name);
    }

    public function test_link_key(): void
    {
        $test_name = 'the link key combines the from, verb and to name';
        $trp = CfgPhraseFixture::linked_triple();
        $key = word_names::ZH . self::KEY_SEP . verbs::IS_NAME . self::KEY_SEP . word_names::CITY;
        $this->assertSame($key, $trp->link_key(), $test_name);

        $test_name = 'a triple without from and to has no link key';
        $trp = new triple(new user());
        $this->assertSame('', $trp->link_key(), $test_name);
    }

    public function test_name_ex_generated(): void
    {
        $test_name = 'the name of the triple is returned';
        $trp = CfgPhraseFixture::linked_triple(triple_names::CITY_ZH_NAME);
        $this->assertSame(triple_names::CITY_ZH_NAME, $trp->name_ex_generated(), $test_name);

        $test_name = 'an excluded triple has an empty name';
        $trp->excluded = true;
        $this->assertSame('', $trp->name_ex_generated(), $test_name);
    }

    public function test_set_name_generated_and_name_generated(): void
    {
        $test_name = 'the given generated name is used';
        $trp = CfgPhraseFixture::linked_triple(triple_names::CITY_ZH_NAME);
        $trp->set_name_generated(triple_names::CITY_ZH);
        $this->assertSame(triple_names::CITY_ZH, $trp->name_generated(), $test_name);

        $test_name = 'a missing generated name is removed and logged as info';
        global $sys;
        $trp->set_name_generated(null);
        $this->assertNull($trp->name_generated(), $test_name);
        $this->assertSame(1, $sys->log_dropped, $test_name);

        $test_name = 'an unnamed triple generates its name';
        $trp = CfgPhraseFixture::linked_triple();
        $this->assertSame(triple_names::CITY_ZH, $trp->name_generated(), $test_name);
    }

    public function test_set_names(): void
    {
        $test_name = 'an unnamed triple is named by its generated name';
        $trp = CfgPhraseFixture::linked_triple();
        $trp->set_names();
        $this->assertSame(triple_names::CITY_ZH, $trp->name(), $test_name);

        $test_name = 'a triple without from and to gets no name';
        $trp = new triple(new user());
        $trp->set_names();
        $this->assertNull($trp->name(), $test_name);
    }

    public function test_set_verb_id_and_has_verb(): void
    {
        $test_name = 'the set verb id is the verb of the triple';
        $trp = new triple(new user());
        $trp->set_verb_id(verbs::PART_ID);
        $this->assertSame(verbs::PART_ID, $trp->get_verb_id(), $test_name);
        $this->assertTrue($trp->has_verb(), $test_name);

        $test_name = 'the verb id zero removes the verb';
        $trp->set_verb_id(0);
        $this->assertFalse($trp->has_verb(), $test_name);
    }

    public function test_needs_from(): void
    {
        $test_name = 'an is a triple needs a from phrase';
        $trp = CfgPhraseFixture::linked_triple();
        $this->assertTrue($trp->needs_from(), $test_name);

        $test_name = 'an alias triple does not need a from phrase';
        $trp->set_verb_id(verbs::ALIAS_ID);
        $this->assertFalse($trp->needs_from(), $test_name);
    }

    public function test_impact_and_usage(): void
    {
        $test_name = 'the set impact is returned';
        $trp = CfgPhraseFixture::linked_triple();
        $trp->set_impact(triple_names::SYSTEM_TEST_ADD_IMPACT);
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_IMPACT, $trp->get_impact(), $test_name);

        $test_name = 'an impact of null means not yet rated';
        $trp->set_impact(null);
        $this->assertNull($trp->get_impact(), $test_name);

        $test_name = 'the set usage is returned';
        $trp->set_usage(triple_names::SYSTEM_TEST_ADD_USAGE);
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_USAGE, $trp->get_usage(), $test_name);

        $test_name = 'a usage of null means not yet counted';
        $trp->set_usage(null);
        $this->assertNull($trp->get_usage(), $test_name);
    }

    public function test_cloned_named(): void
    {
        $test_name = 'the clone has the new name and the same verb';
        $trp = CfgPhraseFixture::linked_triple(triple_names::CITY_ZH);
        $trp_2 = $trp->cloned_named(triple_names::CITY_ZH_NAME);
        $this->assertSame(triple_names::CITY_ZH_NAME, $trp_2->name(), $test_name);
        $this->assertSame(verbs::IS_ID, $trp_2->get_verb_id(), $test_name);

        $test_name = 'the clone does not rename the original';
        $trp->cloned_named(triple_names::CITY_ZH_NAME);
        $this->assertSame(triple_names::CITY_ZH, $trp->name(), $test_name);
    }

    public function test_set_link_objects(): void
    {
        $test_name = 'the from, verb and to are copied to the other triple';
        $trp = CfgPhraseFixture::linked_triple();
        $trp_2 = new triple(new user());
        $trp->set_link_objects($trp_2);
        $this->assertSame(word_names::ZH_ID, $trp_2->from_id(), $test_name);
        $this->assertSame(verbs::IS_ID, $trp_2->get_verb_id(), $test_name);
        $this->assertSame(word_names::CITY_ID, $trp_2->to_id(), $test_name);

        $test_name = 'the name is not copied to the other triple';
        $trp = CfgPhraseFixture::linked_triple(triple_names::CITY_ZH_NAME);
        $trp_2 = new triple(new user());
        $trp->set_link_objects($trp_2);
        $this->assertNull($trp_2->name(), $test_name);
    }

    public function test_translation_from_row_and_set_translation(): void
    {
        $test_name = 'the plural of the translation row is read';
        $trp = CfgPhraseFixture::linked_triple();
        $row = [
            language::FLD_ID => languages::DEFAULT_ID,
            triple_fields::FLD_NAME => triple_names::MATH_CONST,
            fields::FLD_DESCRIPTION => triple_names::MATH_CONST_COM,
            triple_fields::FLD_PLURAL => triple_names::MATH_CONST_PLURAL,
        ];
        $trl = $trp->translation_from_row($row);
        $this->assertSame(triple_names::MATH_CONST_PLURAL, $trl->plural, $test_name);
        $this->assertSame(triple_names::MATH_CONST_COM, $trl->description, $test_name);

        $test_name = 'a translation row without plural has no plural';
        $row[triple_fields::FLD_PLURAL] = null;
        $trl = $trp->translation_from_row($row);
        $this->assertNull($trl->plural, $test_name);

        $test_name = 'the name of the translation is the given name';
        $trl = new translation(languages::DEFAULT_ID);
        $trl->name = triple_names::MATH_CONST;
        $trl->plural = triple_names::MATH_CONST_PLURAL;
        $trp->set_translation($trl);
        $this->assertSame(triple_names::MATH_CONST, $trp->name_given(), $test_name);
        $this->assertSame(triple_names::MATH_CONST_PLURAL, $trp->plural, $test_name);

        $test_name = 'a translation without name removes the given name';
        $trl = new translation(languages::DEFAULT_ID);
        $trp->set_translation($trl);
        $this->assertNull($trp->name_given(), $test_name);
    }

    public function test_type_code_id_and_name(): void
    {
        $test_name = 'the code id of the type is returned';
        $msg = new user_message();
        $trp = CfgPhraseFixture::linked_triple('', phrase_types::MEASURE);
        $this->assertSame(phrase_types::MEASURE, $trp->type_code_id($msg), $test_name);

        $test_name = 'a triple without type has no code id and a warning';
        $trp_std = CfgPhraseFixture::linked_triple();
        $this->assertNull($trp_std->type_code_id($msg), $test_name);
        $this->assertStringContainsString(word_names::CITY, $msg->text(), $test_name);

        $test_name = 'the name of the type is returned';
        $this->assertSame(phrase_types::MEASURE_NAME, $trp->type_name(), $test_name);

        $test_name = 'a triple without type has an empty type name';
        $this->assertSame('', $trp_std->type_name(), $test_name);
    }

    public function test_is_type_checks(): void
    {
        $test_name = 'a triple of the type time is a time triple';
        $trp = CfgPhraseFixture::linked_triple('', phrase_types::TIME);
        $this->assertTrue($trp->is_time(), $test_name);
        $this->assertTrue($trp->is_type(phrase_types::TIME), $test_name);

        $test_name = 'a triple without type is no time triple';
        $trp_std = CfgPhraseFixture::linked_triple();
        $this->assertFalse($trp_std->is_time(), $test_name);
        $this->assertFalse($trp_std->is_type(phrase_types::TIME), $test_name);

        $test_name = 'a triple of the type time jump is a time jump';
        $trp = CfgPhraseFixture::linked_triple('', phrase_types::TIME_JUMP);
        $this->assertTrue($trp->is_time_jump(), $test_name);

        $test_name = 'a triple without type is no time jump';
        $this->assertFalse($trp_std->is_time_jump(), $test_name);

        $test_name = 'a triple of the type information is an info triple';
        $trp = CfgPhraseFixture::linked_triple('', phrase_types::INFO);
        $this->assertTrue($trp->is_info(), $test_name);

        $test_name = 'a triple without type is no info triple';
        $this->assertFalse($trp_std->is_info(), $test_name);

        $test_name = 'a triple of the type percent is a percent triple';
        $trp = CfgPhraseFixture::linked_triple('', phrase_types::PERCENT);
        $this->assertTrue($trp->is_percent(), $test_name);

        $test_name = 'a triple without type is no percent triple';
        $this->assertFalse($trp_std->is_percent(), $test_name);
    }

    public function test_is_measure_scaling_and_hidden(): void
    {
        $test_name = 'a triple of the type measure unit is a measure';
        $trp = CfgPhraseFixture::linked_triple('', phrase_types::MEASURE);
        $this->assertTrue($trp->is_measure(), $test_name);

        $test_name = 'a triple without type is no measure';
        $trp_std = CfgPhraseFixture::linked_triple();
        $this->assertFalse($trp_std->is_measure(), $test_name);

        $test_name = 'a triple of the type hidden scaling is a hidden scaling triple';
        $trp = CfgPhraseFixture::linked_triple('', phrase_types::SCALING_HIDDEN);
        $this->assertTrue($trp->is_scaling(), $test_name);
        $this->assertTrue($trp->is_hidden(), $test_name);

        $test_name = 'a triple without type is neither scaling nor hidden';
        $this->assertFalse($trp_std->is_scaling(), $test_name);
        $this->assertFalse($trp_std->is_hidden(), $test_name);

        $test_name = 'a visible scaling triple is not hidden';
        $trp = CfgPhraseFixture::linked_triple('', phrase_types::SCALING);
        $this->assertFalse($trp->is_hidden(), $test_name);
    }

    public function test_sql_fields(): void
    {
        $test_name = 'the from and to field are the phrase id fields';
        $trp = CfgPhraseFixture::linked_triple();
        $this->assertSame(triple_fields::FLD_FROM, $trp->from_field(), $test_name);
        $this->assertSame(triple_fields::FLD_TO, $trp->to_field(), $test_name);

        $test_name = 'the from field is not the to field';
        $this->assertNotSame(triple_fields::FLD_TO, $trp->from_field(), $test_name);
        $this->assertNotSame(triple_fields::FLD_FROM, $trp->to_field(), $test_name);

        $test_name = 'the type fields of a triple are the verb fields';
        $this->assertSame(verb_db::FLD_ID, $trp->type_field(), $test_name);
        $this->assertSame(verb_db::FLD_NAME, $trp->type_name_field(), $test_name);

        $test_name = 'the type id field is not the type name field';
        $this->assertNotSame(verb_db::FLD_NAME, $trp->type_field(), $test_name);
        $this->assertNotSame(verb_db::FLD_ID, $trp->type_name_field(), $test_name);
    }

}
