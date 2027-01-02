<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_group;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgElementGroupTest extends TestCase
{
    // the symbol of the word circumference in a reference text
    private const string CIRCUMFERENCE_SYMBOL = chars::WORD_START . word_names::CIRCUMFERENCE_ID . chars::WORD_END;
    // the symbol of the word Pi in a reference text
    private const string PI_SYMBOL = chars::WORD_START . word_names::PI_ID . chars::WORD_END;
    // the symbol of both words joined by the separator of the expression
    private const string JOINED_SYMBOL = self::CIRCUMFERENCE_SYMBOL . chars::SEPARATOR . self::PI_SYMBOL;
    // the symbol of both words joined by the default text of a group without expression
    private const string DEFAULT_SYMBOL = self::CIRCUMFERENCE_SYMBOL . element_group::JOIN_DEFAULT . self::PI_SYMBOL;

    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgFormulaFixture::system_cache();
        $this->usr = CfgFormulaFixture::test_user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_build_symbol(): void
    {
        $test_name = 'the symbol of a group is the symbol of its word';
        $msg = new Message();
        $elm_grp = new element_group();
        $elm_grp->add_obj($this->word_element(word_names::CIRCUMFERENCE_ID, word_names::CIRCUMFERENCE), true, $msg);
        $symbol = $elm_grp->build_symbol();
        $this->assertSame(self::CIRCUMFERENCE_SYMBOL, $symbol, $test_name);

        $test_name = 'a group without elements has an empty symbol';
        $elm_grp = new element_group();
        $symbol = $elm_grp->build_symbol();
        $this->assertSame('', $symbol, $test_name);
    }

    public function test_set_join(): void
    {
        $test_name = 'the join of the expression is the text between the symbols of the group';
        $msg = new Message();
        $elm_grp = new element_group();
        $elm_grp->add_obj($this->word_element(word_names::CIRCUMFERENCE_ID, word_names::CIRCUMFERENCE), true, $msg);
        $elm_grp->set_join(chars::SEPARATOR);
        $elm_grp->add_obj($this->word_element(word_names::PI_ID, word_names::PI), true, $msg);
        $symbol = $elm_grp->build_symbol();
        $this->assertSame(self::JOINED_SYMBOL, $symbol, $test_name);

        $test_name = 'a join after the last element leaves the default text between the symbols';
        $elm_grp = new element_group();
        $elm_grp->add_obj($this->word_element(word_names::CIRCUMFERENCE_ID, word_names::CIRCUMFERENCE), true, $msg);
        $elm_grp->add_obj($this->word_element(word_names::PI_ID, word_names::PI), true, $msg);
        $elm_grp->set_join(chars::SEPARATOR);
        $symbol = $elm_grp->build_symbol();
        $this->assertSame(self::DEFAULT_SYMBOL, $symbol, $test_name);
    }

    public function test_phrase_names(): void
    {
        $test_name = 'the phrase names are the names of the words of the group';
        $msg = new user_message($this->usr);
        $elm_grp = new element_group();
        $elm_grp->add_obj($this->word_element(word_names::PI_ID, word_names::PI), true, $msg);
        $names = $elm_grp->phrase_names();
        $this->assertSame([word_names::PI], $names, $test_name);

        $test_name = 'a group of the formula prior has no phrase names';
        $elm = $this->word_element(word_names::PI_ID, word_names::PI);
        $elm->obj = CfgFormulaFixture::typed_formula(
            $msg, formula_names::PRIOR_ID, formula_names::PRIOR, formula_type::PREV);
        $elm_grp = new element_group();
        $elm_grp->add_obj($elm, true, $msg);
        $names = $elm_grp->phrase_names();
        $this->assertSame([], $names, $test_name);
    }

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @return element the word with its symbol in the increase formula
     */
    private function word_element(int $id, string $name): element
    {
        $frm = new formula($this->usr);
        $frm->set(formula_names::INCREASE_ID, formula_names::INCREASE);
        $elm = new element($this->usr);
        $elm->frm = $frm;
        $elm->obj = CfgFormulaFixture::word($this->usr, $id, $name);
        $elm->symbol = chars::WORD_START . $id . chars::WORD_END;
        return $elm;
    }

}
