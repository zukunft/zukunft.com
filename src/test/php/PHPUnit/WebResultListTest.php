<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\result\result_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebResultListTest extends TestCase
{
    // e with the more relevant phrase before Pi with the higher number
    private const array IDS_BY_IMPACT = [values::E_ID, values::PI_ID];
    // without impact and unit the higher number is first
    private const array IDS_BY_NUMBER = [values::PI_ID, values::E_ID];

    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
        // the phrase types name the unit of a result, which is part of the sort order
        $ui_sys = WebPhraseFixture::request_cache();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_add_result(): void
    {
        $test_name = 'a result is added to the list';
        $res_lst = new result_list();
        $res = $this->pi_result();
        $added = $res_lst->add_result($res);
        $cnt = $res_lst->count();
        $this->assertTrue($added, $test_name);
        $this->assertSame(1, $cnt, $test_name);

        $test_name = 'a result with the same id is not added again';
        $added = $res_lst->add_result($this->pi_result());
        $cnt = $res_lst->count();
        $this->assertFalse($added, $test_name);
        $this->assertSame(1, $cnt, $test_name);
    }

    public function test_get_by_formula(): void
    {
        $test_name = 'the results calculated by the formula are found';
        $msg = new user_message();
        $res_lst = $this->pi_and_e();
        $frm = $this->formula(formula_names::INCREASE_ID, formula_names::INCREASE);
        $sel_lst = $res_lst->get_by_formula($frm, $msg);
        $ids = $sel_lst->ids();
        $this->assertSame([values::PI_ID], $ids, $test_name);

        $test_name = 'no result is found for a formula that has calculated none';
        $frm = $this->formula(formula_names::THIS_ID, formula_names::THIS_NAME);
        $sel_lst = $res_lst->get_by_formula($frm, $msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_filter(): void
    {
        $test_name = 'the results of the prior formula are selected';
        $msg = new user_message();
        $res_lst = $this->pi_and_e();
        $sel_lst = $res_lst->filter($msg, $this->formula(formula_names::PRIOR_ID, formula_names::PRIOR));
        $ids = $sel_lst->ids();
        $this->assertSame([values::E_ID], $ids, $test_name);

        $test_name = 'the results with the triple Pi are selected';
        $trp = WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI);
        $sel_lst = $res_lst->filter($msg, $trp);
        $ids = $sel_lst->ids();
        $this->assertSame([values::PI_ID], $ids, $test_name);

        $test_name = 'the results with all phrases of the value are selected';
        $val = new value();
        $val->grp->add(WebPhraseFixture::named_triple(triple_names::E_ID, triple_names::E)->phrase());
        $sel_lst = $res_lst->filter($msg, $val);
        $ids = $sel_lst->ids();
        $this->assertSame([values::E_ID], $ids, $test_name);

        $test_name = 'no result is selected by a word that is in no result';
        $wrd = new word();
        $wrd->set_id(word_names::MATH_ID);
        $wrd->set_name(word_names::MATH);
        $sel_lst = $res_lst->filter($msg, $wrd);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);

        $test_name = 'no result is selected without a filter';
        $sel_lst = $res_lst->filter($msg);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_sort_by_impact(): void
    {
        $test_name = 'the result with the more relevant phrase is first';
        $msg = new user_message();
        $res_lst = new result_list();
        $res_lst->add_result($this->calculated(values::PI_ID, values::PI,
            $this->phrase_with_impact(word_names::PI_ID, word_names::PI, 0.0),
            $this->formula(formula_names::INCREASE_ID, formula_names::INCREASE)));
        $res_lst->add_result($this->calculated(values::E_ID, values::E,
            $this->phrase_with_impact(word_names::MATH_ID, word_names::MATH, 1.0),
            $this->formula(formula_names::PRIOR_ID, formula_names::PRIOR)));
        $res_lst->sort_by_impact($msg);
        $ids = $res_lst->ids();
        $this->assertSame(self::IDS_BY_IMPACT, $ids, $test_name);

        $test_name = 'results without impact and unit are ordered by their number';
        $res_lst = new result_list();
        $res_lst->add_result($this->e_result());
        $res_lst->add_result($this->pi_result());
        $res_lst->sort_by_impact($msg);
        $ids = $res_lst->ids();
        $this->assertSame(self::IDS_BY_NUMBER, $ids, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'the result list names the phrases of its results';
        $msg = new user_message();
        $res_lst = $this->pi_and_e();
        $lst_html = $res_lst->display($msg);
        $this->assertStringContainsString(triple_names::PI, $lst_html, $test_name);

        $test_name = 'an empty result list names nothing';
        $res_lst = new result_list();
        $lst_html = $res_lst->display($msg);
        $this->assertSame('', $lst_html, $test_name);
    }

    /**
     * @return result_list the result Pi of the increase formula and the result e of the prior formula
     */
    private function pi_and_e(): result_list
    {
        $res_lst = new result_list();
        $res_lst->add_result($this->pi_result());
        $res_lst->add_result($this->e_result());
        return $res_lst;
    }

    /**
     * @return result the number Pi of the triple Pi (math) as if calculated by the increase formula
     */
    private function pi_result(): result
    {
        return $this->calculated(values::PI_ID, values::PI,
            WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI)->phrase(),
            $this->formula(formula_names::INCREASE_ID, formula_names::INCREASE));
    }

    /**
     * @return result the euler number of the triple e as if calculated by the prior formula
     */
    private function e_result(): result
    {
        return $this->calculated(values::E_ID, values::E,
            WebPhraseFixture::named_triple(triple_names::E_ID, triple_names::E)->phrase(),
            $this->formula(formula_names::PRIOR_ID, formula_names::PRIOR));
    }

    /**
     * @param int $id the group id of the result
     * @param float $number the calculated number
     * @param phrase $phr the only phrase of the result group
     * @param formula $frm the formula that has calculated the result
     * @return result the result as the api sends it
     */
    private function calculated(int $id, float $number, phrase $phr, formula $frm): result
    {
        $res = new result();
        $res->set_id($id);
        $res->number = $number;
        $res->grp->add($phr);
        $res->frm = $frm;
        return $res;
    }

    /**
     * @param int $id the database id of the formula
     * @param string $name the name of the formula
     * @return formula the formula as the api sends it
     */
    private function formula(int $id, string $name): formula
    {
        $frm = new formula();
        $frm->set_id($id);
        $frm->set_name($name);
        return $frm;
    }

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @param float $impact the system calculated relevance of the word
     * @return phrase the word with the impact as a phrase
     */
    private function phrase_with_impact(int $id, string $name, float $impact): phrase
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        $wrd->impact = $impact;
        return $wrd->phrase();
    }
}
