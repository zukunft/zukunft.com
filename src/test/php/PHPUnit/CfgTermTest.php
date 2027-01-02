<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgTermTest extends TestCase
{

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

    /**
     * @return term the term of the formula "scale minute to sec"
     */
    private function formula_term(): term
    {
        $frm = new formula(new user());
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        return new term($frm);
    }

    /**
     * @return term the term of the verb "is a"
     */
    private function verb_term(): term
    {
        $vrb = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        return new term($vrb);
    }

    public function test_get_phrase(): void
    {
        $test_name = 'the phrase of a word term is the phrase of the word';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $trm = $wrd->term();
        $phr = $trm->get_phrase();
        $this->assertSame(word_names::ZH_ID, $phr->id(), $test_name);

        $test_name = 'a verb term has no phrase';
        $trm = $this->verb_term();
        $this->assertNull($trm->get_phrase(), $test_name);
    }

    public function test_get_word(): void
    {
        $test_name = 'the word of a word term is the word';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $trm = $wrd->term();
        $this->assertSame($wrd, $trm->get_word(), $test_name);

        $test_name = 'the word of a triple term is an empty word';
        $trp = CfgPhraseFixture::linked_triple();
        $trm = $trp->term();
        $wrd = $trm->get_word();
        $this->assertSame(0, $wrd->id(), $test_name);
    }

    public function test_get_triple(): void
    {
        $test_name = 'the triple of a triple term is the triple';
        $trp = CfgPhraseFixture::linked_triple();
        $trm = $trp->term();
        $this->assertSame($trp, $trm->get_triple(), $test_name);

        $test_name = 'the triple of a word term is an empty triple';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $trm = $wrd->term();
        $trp = $trm->get_triple();
        $this->assertSame(0, $trp->id(), $test_name);
    }

    public function test_get_formula(): void
    {
        $test_name = 'the formula of a formula term is the formula';
        $trm = $this->formula_term();
        $frm = $trm->get_formula();
        $this->assertSame(formula_names::SCALE_TO_SEC, $frm->name(), $test_name);

        $test_name = 'the formula of a word term is an empty formula';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $trm = $wrd->term();
        $frm = $trm->get_formula();
        $this->assertSame(0, $frm->id(), $test_name);
    }

    public function test_get_verb(): void
    {
        $test_name = 'the verb of a verb term is the verb';
        $trm = $this->verb_term();
        $vrb = $trm->get_verb();
        $this->assertSame(verbs::IS, $vrb->code_id, $test_name);

        $test_name = 'the verb of a word term is an empty verb';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $trm = $wrd->term();
        $vrb = $trm->get_verb();
        $this->assertSame(0, $vrb->id(), $test_name);
    }

    public function test_is_formula_and_is_verb(): void
    {
        $test_name = 'a formula term is a formula and no verb';
        $trm = $this->formula_term();
        $this->assertTrue($trm->is_formula(), $test_name);
        $this->assertFalse($trm->is_verb(), $test_name);

        $test_name = 'a verb term is a verb and no formula';
        $trm = $this->verb_term();
        $this->assertTrue($trm->is_verb(), $test_name);
        $this->assertFalse($trm->is_formula(), $test_name);
    }

    public function test_is_word_and_is_triple(): void
    {
        $test_name = 'a word term is a word and no triple';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $trm = $wrd->term();
        $this->assertTrue($trm->is_word(), $test_name);
        $this->assertFalse($trm->is_triple(), $test_name);

        $test_name = 'a triple term is a triple and no word';
        $trp = CfgPhraseFixture::linked_triple();
        $trm = $trp->term();
        $this->assertTrue($trm->is_triple(), $test_name);
        $this->assertFalse($trm->is_word(), $test_name);
    }

    public function test_id_used_msg(): void
    {
        $test_name = 'the message that the name is used names the word';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $trm = $wrd->term();
        $used_txt = $trm->id_used_msg_text($wrd);
        $this->assertStringContainsString(word_names::ZH, $used_txt, $test_name);

        $test_name = 'the message that the name is used is not ok';
        $msg = $trm->id_used_msg($wrd);
        $this->assertFalse($msg->is_ok(), $test_name);

        $test_name = 'a term without id has no message text';
        $trm = new term(new user());
        $used_txt = $trm->id_used_msg_text($wrd);
        $this->assertSame('', $used_txt, $test_name);

        $test_name = 'a term without id gives an ok message';
        $msg = $trm->id_used_msg($wrd);
        $this->assertTrue($msg->is_ok(), $test_name);
    }

    public function test_set_obj_from_class(): void
    {
        $test_name = 'the formula class creates a formula';
        $trm = new term(new user());
        $trm->set_obj_from_class(formula::class);
        $this->assertTrue($trm->is_formula(), $test_name);
        $this->assertSame(formula::class, $trm->type(), $test_name);

        $test_name = 'a class that is no term falls back to a word';
        $trm->set_obj_from_class(user::class);
        $this->assertFalse($trm->is_formula(), $test_name);
        $this->assertSame(word::class, $trm->type(), $test_name);
    }

    public function test_set_id_from_obj(): void
    {
        $test_name = 'the id of a word sets the word of the term';
        $trm = new term(new user());
        $trm->set_id_from_obj(word_names::ZH_ID, word::class);
        $this->assertTrue($trm->is_word(), $test_name);
        $this->assertSame(word_names::ZH_ID, $trm->id_obj(), $test_name);

        $test_name = 'the id zero sets no object id';
        $trm = new term(new user());
        $trm->set_id_from_obj(0, word::class);
        $this->assertSame(0, $trm->id_obj(), $test_name);
    }

    public function test_code_id_and_is_valid(): void
    {
        $test_name = 'the code id of the word is the code id of the term';
        $wrd = CfgPhraseFixture::typed_word(CfgPhraseFixture::YEAR_ID, words::YEAR);
        $wrd->set_code_id_db(words::YEAR);
        $trm = $wrd->term();
        $this->assertSame(words::YEAR, $trm->code_id(), $test_name);
        $this->assertTrue($trm->is_valid(), $test_name);

        $test_name = 'a new term has no code id and is not valid';
        $trm = new term(new user());
        $this->assertNull($trm->code_id(), $test_name);
        $this->assertFalse($trm->is_valid(), $test_name);
    }

    public function test_db_ready(): void
    {
        $test_name = 'a term with a name can be added to the database';
        $msg = new user_message();
        $wrd = CfgPhraseFixture::typed_word(0, word_names::ZH);
        $trm = $wrd->term();
        $this->assertTrue($trm->db_ready($msg), $test_name);
        $this->assertTrue($trm->can_be_ready($msg), $test_name);

        $test_name = 'a term without id and name cannot be added to the database';
        $trm = new term(new user());
        $this->assertFalse($trm->db_ready($msg), $test_name);
        $msg->reset();
        $this->assertFalse($trm->can_be_ready($msg), $test_name);
    }

    public function test_is_time(): void
    {
        $test_name = 'the term of a time word is a time term';
        $msg = new user_message();
        $wrd = CfgPhraseFixture::typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019, phrase_types::TIME);
        $trm = $wrd->term();
        $this->assertTrue($trm->is_time($msg), $test_name);

        $test_name = 'a verb term is no time term';
        $trm = $this->verb_term();
        $this->assertFalse($trm->is_time($msg), $test_name);
    }

    public function test_impact_and_usage(): void
    {
        $test_name = 'the set impact and usage are returned';
        $wrd = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $trm = $wrd->term();
        $trm->set_impact(triple_names::SYSTEM_TEST_ADD_IMPACT);
        $trm->set_usage(triple_names::SYSTEM_TEST_ADD_USAGE);
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_IMPACT, $trm->get_impact(), $test_name);
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_USAGE, $trm->get_usage(), $test_name);

        $test_name = 'a usage of null is zero and an impact of null is not rated';
        $trm->set_impact(null);
        $trm->set_usage(null);
        $this->assertNull($trm->get_impact(), $test_name);
        $this->assertSame(0, $trm->get_usage(), $test_name);
    }

}
