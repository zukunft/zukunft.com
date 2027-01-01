<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_calc;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class FormulaCalcTest extends TestCase
{
    public function test_arithmetic_tokens(): void
    {
        $test_name = 'the arithmetic between two operands is a list of tokens for the browser';
        $calc = new formula_calc();
        $tokens = $calc->arithmetic_tokens(chars::MUL . values::SAMPLE_FLOAT);
        $exp_tokens = [[formula_calc::TOKEN_OP => chars::MUL], [formula_calc::TOKEN_NUM => values::SAMPLE_FLOAT]];
        $this->assertSame($exp_tokens, $tokens, $test_name);

        $test_name = '... but a text with a phrase name has no tokens';
        $tokens = $calc->arithmetic_tokens(chars::MUL . word_names::ZH);
        $this->assertNull($tokens, $test_name);
    }

    public function test_calculates_phrase(): void
    {
        $test_name = 'a result calculates the phrase that is alone left of the equal sign of its formula';
        $msg = new user_message();
        $min = WebPhraseFixture::word_phrase(word_names::MINUTE_ID, word_names::MINUTE);
        $frm_lst = $this->formula_list($msg);
        $res = $this->stored_result($min);
        $calc = new formula_calc();
        $is_calc = $calc->calculates_phrase($res, triple_names::SECOND, $frm_lst);
        $this->assertTrue($is_calc, $test_name);

        $test_name = '... but not a phrase that is only an operand of the formula';
        $is_calc = $calc->calculates_phrase($res, word_names::MINUTE, $frm_lst);
        $this->assertFalse($is_calc, $test_name);

        $test_name = '... and nothing if the page lacks the formula of the result';
        $frm_lst = new formula_list();
        $is_calc = $calc->calculates_phrase($res, triple_names::SECOND, $frm_lst);
        $this->assertFalse($is_calc, $test_name);
    }

    public function test_operands(): void
    {
        $test_name = 'the operands of a result are the values of the page that its formula uses';
        $msg = new user_message();
        $min = WebPhraseFixture::word_phrase(word_names::MINUTE_ID, word_names::MINUTE);
        $frm_lst = $this->formula_list($msg);
        $res = $this->stored_result($min);
        $val = new value();
        $val->grp->add($min);
        $val->number = values::SAMPLE_FLOAT;
        $val_lst = new value_list();
        $val_lst->add($val, $msg);
        $calc = new formula_calc();
        $opr = $calc->operands($res, $val_lst, $frm_lst);
        $opr_vals = array_values($opr);
        $this->assertSame([$val], $opr_vals, $test_name);

        $test_name = '... but none if the page has no value of the operand';
        $val_lst = new value_list();
        $opr = $calc->operands($res, $val_lst, $frm_lst);
        $this->assertSame([], $opr, $test_name);
    }

    /**
     * @param user_message $msg to report a problem of adding the formula
     * @return formula_list the formulas of the page: the scaling of a minute to seconds with its expression
     */
    private function formula_list(user_message $msg): formula_list
    {
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TO_SEC_ID);
        $frm->set_name(formula_names::SCALE_TO_SEC);
        $frm->set_usr_text(formula_names::SCALE_TO_SEC_EXP);
        $frm_lst = new formula_list();
        $frm_lst->add($frm, $msg);
        return $frm_lst;
    }

    /**
     * @param phrase $ctx the phrase of the context of the values that the result uses
     * @return result the stored result of the scaling of a minute to seconds
     */
    private function stored_result(phrase $ctx): result
    {
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TO_SEC_ID);
        $grp = new group();
        $grp->add($ctx);
        $res = new result();
        $res->frm = $frm;
        $res->src_grp = $grp;
        return $res;
    }
}
