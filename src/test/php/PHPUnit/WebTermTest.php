<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\phrase\term;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebTermTest extends TestCase
{

    public function test_obj_id(): void
    {
        $test_name = 'the object id of a term is the id of its word';
        $wrd = $this->pi_word();
        $trm = $wrd->term();
        $obj_id = $trm->obj_id();
        $this->assertSame(word_names::PI_ID, $obj_id, $test_name);

        $test_name = 'the term of a new word has the object id zero';
        $wrd = new word();
        $trm = $wrd->term();
        $obj_id = $trm->obj_id();
        $this->assertSame(0, $obj_id, $test_name);
    }

    public function test_set_id_from_obj(): void
    {
        $test_name = 'the id of a word is the object id of the term';
        $trm = new term();
        $trm->set_id_from_obj(word_names::PI_ID, word::class);
        $obj_id = $trm->obj_id();
        $this->assertSame(word_names::PI_ID, $obj_id, $test_name);

        $test_name = 'a term without object gets an object of the given class';
        $trm = new term();
        $trm->set_term_obj(null);
        $trm->set_id_from_obj(formula_names::SCALE_TO_SEC_ID, formula::class);
        $is_frm = $trm->is_formula();
        $this->assertTrue($is_frm, $test_name);

        $test_name = 'the id zero sets no object id';
        $trm = new term();
        $trm->set_id_from_obj(0, word::class);
        $obj_id = $trm->obj_id();
        $this->assertSame(0, $obj_id, $test_name);
    }

    public function test_set_obj_from_class(): void
    {
        $test_name = 'the triple class makes the term a triple';
        $trm = new term();
        $trm->set_obj_from_class(triple::class);
        $is_trp = $trm->is_triple();
        $this->assertTrue($is_trp, $test_name);

        $test_name = 'the verb class makes the term no formula';
        $trm->set_obj_from_class(verb::class);
        $is_frm = $trm->is_formula();
        $this->assertFalse($is_frm, $test_name);
    }

    public function test_set_term_obj(): void
    {
        $test_name = 'a formula set as the object makes the term a formula';
        $trm = new term();
        $trm->set_term_obj($this->scale_formula());
        $is_frm = $trm->is_formula();
        $this->assertTrue($is_frm, $test_name);

        $test_name = 'null as the object leaves the term without object';
        $trm->set_term_obj(null);
        $trm_obj = $trm->obj();
        $this->assertNull($trm_obj, $test_name);
    }

    public function test_get_word(): void
    {
        $test_name = 'the word of a word term is the word with its name';
        $wrd = $this->pi_word();
        $trm = $wrd->term();
        $wrd_name = $trm->get_word()->name();
        $this->assertSame(word_names::PI, $wrd_name, $test_name);

        $test_name = 'the word of a formula term is an empty word';
        $frm = $this->scale_formula();
        $trm = $frm->term();
        $wrd_name = $trm->get_word()->name();
        $this->assertSame('', $wrd_name, $test_name);
    }

    public function test_get_triple(): void
    {
        $test_name = 'the triple of a triple term is the triple with its name';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $trm = $trp->term();
        $trp_name = $trm->get_triple()->name();
        $this->assertSame(triple_names::CITY_ZH, $trp_name, $test_name);

        $test_name = 'the triple of a word term is an empty triple';
        $wrd = $this->pi_word();
        $trm = $wrd->term();
        $trp_name = $trm->get_triple()->name();
        $this->assertSame('', $trp_name, $test_name);
    }

    public function test_get_formula(): void
    {
        $test_name = 'the formula of a formula term is the formula with its name';
        $frm = $this->scale_formula();
        $trm = $frm->term();
        $frm_name = $trm->get_formula()->name();
        $this->assertSame(formula_names::SCALE_TO_SEC, $frm_name, $test_name);

        $test_name = 'the formula of a word term is an empty formula';
        $wrd = $this->pi_word();
        $trm = $wrd->term();
        $frm_name = $trm->get_formula()->name();
        $this->assertSame('', $frm_name, $test_name);
    }

    public function test_get_verb(): void
    {
        $test_name = 'the verb of a verb term is the verb with its name';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trm = $vrb->term();
        $vrb_name = $trm->get_verb()->name();
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);

        $test_name = 'the verb of a word term is an empty verb';
        $wrd = $this->pi_word();
        $trm = $wrd->term();
        $vrb_name = $trm->get_verb()->name();
        $this->assertSame('', $vrb_name, $test_name);
    }

    public function test_get_impact(): void
    {
        $test_name = 'the impact of a term is the impact of its word';
        $wrd = $this->pi_word();
        $wrd->impact = impacts::HIGH;
        $trm = $wrd->term();
        $impact = $trm->get_impact();
        $this->assertSame(impacts::HIGH, $impact, $test_name);

        $test_name = 'the term of a word without impact has the impact zero';
        $wrd = $this->pi_word();
        $trm = $wrd->term();
        $impact = $trm->get_impact();
        $this->assertSame(0.0, $impact, $test_name);
    }

    public function test_is_word(): void
    {
        $test_name = 'the term of a word is a word';
        $wrd = $this->pi_word();
        $trm = $wrd->term();
        $is_wrd = $trm->is_word();
        $this->assertTrue($is_wrd, $test_name);

        $test_name = 'the term of a verb is no word';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trm = $vrb->term();
        $is_wrd = $trm->is_word();
        $this->assertFalse($is_wrd, $test_name);
    }

    public function test_is_triple(): void
    {
        $test_name = 'the term of a triple is a triple';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $trm = $trp->term();
        $is_trp = $trm->is_triple();
        $this->assertTrue($is_trp, $test_name);

        $test_name = 'a term without object is no triple';
        $trm->set_term_obj(null);
        $is_trp = $trm->is_triple();
        $this->assertFalse($is_trp, $test_name);
    }

    public function test_is_formula(): void
    {
        $test_name = 'the term of a formula is a formula';
        $frm = $this->scale_formula();
        $trm = $frm->term();
        $is_frm = $trm->is_formula();
        $this->assertTrue($is_frm, $test_name);

        $test_name = 'the term of a word is no formula';
        $wrd = $this->pi_word();
        $trm = $wrd->term();
        $is_frm = $trm->is_formula();
        $this->assertFalse($is_frm, $test_name);
    }

    public function test_is_verb(): void
    {
        $test_name = 'the term of a verb is a verb';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trm = $vrb->term();
        $is_vrb = $trm->is_verb();
        $this->assertTrue($is_vrb, $test_name);

        $test_name = 'the term of a formula is no verb';
        $frm = $this->scale_formula();
        $trm = $frm->term();
        $is_vrb = $trm->is_verb();
        $this->assertFalse($is_vrb, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'a term is shown by the name of its word';
        $wrd = $this->pi_word();
        $trm = $wrd->term();
        $trm_txt = $trm->display();
        $this->assertSame(word_names::PI, $trm_txt, $test_name);

        $test_name = 'a new term shows no name';
        $trm = new term();
        $trm_txt = $trm->display();
        $this->assertSame('', $trm_txt, $test_name);
    }

    public function test_name_tip(): void
    {
        $test_name = 'the tip of a term shows the name of its word';
        $wrd = $this->pi_word();
        $trm = $wrd->term();
        $tip = $trm->name_tip();
        $this->assertStringContainsString(word_names::PI, $tip, $test_name);

        $test_name = 'the tip of a new term shows no name';
        $trm = new term();
        $tip = $trm->name_tip();
        $this->assertStringNotContainsString(word_names::PI, $tip, $test_name);
    }

    /**
     * @return word the word pi with its id and name, as the api sends it
     */
    private function pi_word(): word
    {
        $wrd = new word();
        $wrd->set_id(word_names::PI_ID);
        $wrd->set_name(word_names::PI);
        return $wrd;
    }

    /**
     * @return formula the formula that scales minutes to seconds with its id and name, as the api sends it
     */
    private function scale_formula(): formula
    {
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TO_SEC_ID);
        $frm->set_name(formula_names::SCALE_TO_SEC);
        return $frm;
    }
}
