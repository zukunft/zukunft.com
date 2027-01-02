<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\calc\expression;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class ExpressionTest extends TestCase
{

    // the result part and the calculation part of formula_names::SCALE_TONNE_EXP left and right of its equal sign
    private const string SCALE_TONNE_RES_PART = '"' . word_names::KG . '"';
    private const string SCALE_TONNE_R_PART = '"' . word_names::TONNE . '" * 1000';

    public function test_r_part_usr_positive_and_negative(): void
    {
        $test_name = 'the calculation part is right of the equal sign';
        $exp = new expression();
        $exp->set_ref_and_user_text(null, formula_names::SCALE_TONNE_EXP);
        $prt = $exp->r_part_usr();
        $this->assertSame(self::SCALE_TONNE_R_PART, $prt, $test_name);

        $test_name = 'a user text without an equal sign has no calculation part';
        $exp = new expression();
        $exp->set_ref_and_user_text(null, self::SCALE_TONNE_R_PART);
        $prt = $exp->r_part_usr();
        $this->assertSame('', $prt, $test_name);
    }

    public function test_res_part_usr_positive_and_negative(): void
    {
        $test_name = 'the result part is left of the equal sign';
        $exp = new expression();
        $exp->set_ref_and_user_text(null, formula_names::SCALE_TONNE_EXP);
        $prt = $exp->res_part_usr();
        $this->assertSame(self::SCALE_TONNE_RES_PART, $prt, $test_name);

        $test_name = 'a user text that starts with the equal sign has no result part';
        $exp = new expression();
        $exp->set_ref_and_user_text(null, formula_names::THIS_EXP);
        $prt = $exp->res_part_usr();
        $this->assertSame('', $prt, $test_name);

        $test_name = 'a user text without an equal sign has no result part';
        $exp = new expression();
        $exp->set_ref_and_user_text(null, self::SCALE_TONNE_R_PART);
        $prt = $exp->res_part_usr();
        $this->assertSame('', $prt, $test_name);
    }

    public function test_ref_text_positive_and_negative(): void
    {
        $test_name = 'a set reference text is returned without a conversion';
        $msg = new Message();
        $exp = new expression();
        $exp->set_ref_and_user_text(formula_names::SCALE_TO_SEC_EXP_REF, formula_names::SCALE_TO_SEC_EXP);
        $ref = $exp->ref_text($msg);
        $this->assertSame(formula_names::SCALE_TO_SEC_EXP_REF, $ref, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a user text without an equal sign has no reference text and is reported';
        $msg = new Message();
        $exp = new expression();
        $exp->set_ref_and_user_text(null, self::SCALE_TONNE_R_PART);
        $ref = $exp->ref_text($msg);
        $ids = array_column($msg->msg_var_lst, 0);
        $this->assertNull($ref, $test_name);
        $this->assertContains(msg_id::EXPRESSION_EQUAL_SIGN_MISSING, $ids, $test_name);

        $test_name = 'an expression without a text has an empty reference text';
        $msg = new Message();
        $exp = new expression();
        $ref = $exp->ref_text($msg);
        $this->assertSame('', $ref, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);
    }

}
