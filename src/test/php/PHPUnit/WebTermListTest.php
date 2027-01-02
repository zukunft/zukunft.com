<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\phrase\term_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebTermListTest extends TestCase
{
    // math with an impact before Pi, which is the first by name
    private const array NAMES_BY_IMPACT = [word_names::MATH, word_names::PI];
    private const array NAMES_BY_NAME = [word_names::PI, word_names::MATH];

    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previousSys = $sys ?? null;
        // a term that is not in the list is logged, which needs the db consts of env.php, so a busy log writer drops it
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previousSys;
    }

    public function test_word_by_id(): void
    {
        $test_name = 'a word is found by its word id';
        $trm_lst = $this->terms();
        $wrd = $trm_lst->word_by_id(word_names::PI_ID);
        $wrd_name = $wrd?->name();
        $this->assertSame(word_names::PI, $wrd_name, $test_name);

        $test_name = 'the id of a triple finds no word';
        $wrd = $trm_lst->word_by_id(triple_names::PI_ID);
        $this->assertNull($wrd, $test_name);
    }

    public function test_triple_by_id(): void
    {
        $test_name = 'a triple is found by its triple id';
        $trm_lst = $this->terms();
        $trp = $trm_lst->triple_by_id(triple_names::PI_ID);
        $trp_name = $trp?->name();
        $this->assertSame(triple_names::PI, $trp_name, $test_name);

        $test_name = 'the id of a word finds no triple';
        $trp = $trm_lst->triple_by_id(word_names::PI_ID);
        $this->assertNull($trp, $test_name);
    }

    public function test_formula_by_id(): void
    {
        $test_name = 'a formula is found by its formula id';
        $trm_lst = $this->terms();
        $frm = $trm_lst->formula_by_id(formula_names::SCALE_MIO_ID);
        $frm_name = $frm?->name();
        $this->assertSame(formula_names::SCALE_MIO, $frm_name, $test_name);

        $test_name = 'the id of a verb finds no formula';
        $frm = $trm_lst->formula_by_id(verbs::IS_ID);
        $this->assertNull($frm, $test_name);
    }

    public function test_verb_by_id(): void
    {
        $test_name = 'a verb is found by its verb id';
        $trm_lst = $this->terms();
        $vrb = $trm_lst->verb_by_id(verbs::IS_ID);
        $vrb_name = $vrb?->name();
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);

        $test_name = 'the id of a formula finds no verb';
        $vrb = $trm_lst->verb_by_id(formula_names::SCALE_MIO_ID);
        $this->assertNull($vrb, $test_name);
    }

    public function test_term_by_obj_id(): void
    {
        $test_name = 'a term is found by the id and the class of its object';
        $trm_lst = $this->terms();
        $trm = $trm_lst->term_by_obj_id(triple_names::PI_ID, triple::class);
        $trm_name = $trm?->name();
        $this->assertSame(triple_names::PI, $trm_name, $test_name);

        $test_name = 'the id of a triple finds no term of a word';
        $trm = $trm_lst->term_by_obj_id(triple_names::PI_ID, word::class);
        $this->assertNull($trm, $test_name);
    }

    public function test_sort_by_impact(): void
    {
        $test_name = 'the term with the higher impact is first';
        $msg = new user_message();
        $wrd = $this->word(word_names::PI_ID, word_names::PI);
        $trm_lst = new term_list();
        $trm_lst->add($wrd->term(), $msg);
        $wrd = $this->word(word_names::MATH_ID, word_names::MATH);
        $wrd->impact = 1;
        $trm_lst->add($wrd->term(), $msg);
        $trm_lst->sort_by_impact();
        $names = $trm_lst->names();
        $this->assertSame(self::NAMES_BY_IMPACT, $names, $test_name);

        $test_name = 'terms without impact are ordered by their name';
        $wrd = $this->word(word_names::MATH_ID, word_names::MATH);
        $trm_lst = new term_list();
        $trm_lst->add($wrd->term(), $msg);
        $wrd = $this->word(word_names::PI_ID, word_names::PI);
        $trm_lst->add($wrd->term(), $msg);
        $trm_lst->sort_by_impact();
        $names = $trm_lst->names();
        $this->assertSame(self::NAMES_BY_NAME, $names, $test_name);
    }

    /**
     * @return term_list the word Pi, the triple Pi (math), the formula to scale millions and the verb "is a"
     */
    private function terms(): term_list
    {
        $msg = new user_message(); // not reported: a fixture, whose terms the asserts read
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_MIO_ID);
        $frm->set_name(formula_names::SCALE_MIO);
        $trm_lst = new term_list();
        $trm_lst->add($this->word(word_names::PI_ID, word_names::PI)->term(), $msg);
        $trm_lst->add(WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI)->term(), $msg);
        $trm_lst->add($frm->term(), $msg);
        $trm_lst->add(WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME)->term(), $msg);
        return $trm_lst;
    }

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @return word the word as the api sends it
     */
    private function word(int $id, string $name): word
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        return $wrd;
    }
}
