<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\formula_names;

final class CfgRefreshFromUrlTest extends TestCase
{
    // a refresh request that the formula form never sends
    private const string REFRESH_UNKNOWN = 'phpunit';

    private mixed $sys_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgFormulaFixture::system_cache();
        $this->usr = CfgFormulaFixture::test_user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    // the refresh of an expression or of a latex with terms loads the terms, which needs the database
    public function test_refresh_from_url_formula(): void
    {
        $test_name = 'the latex of the formula form is taken over on a refresh of the terms';
        $msg = new user_message($this->usr);
        $frm = CfgFormulaFixture::typed_formula(
            $msg, formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC, formula_type::CALC);
        $url_array = [
            url_var::REFRESH => url_var::REFRESH_TERMS,
            url_var::LATEX => formula_names::SCALE_TO_SEC_LATEX_NUMBER
        ];
        $frm->refresh_from_url($url_array, $msg);
        $latex = $frm->get_latex();
        $this->assertSame(formula_names::SCALE_TO_SEC_LATEX_NUMBER, $latex, $test_name);

        $test_name = 'a refresh request that the formula form never sends is an internal error';
        $frm = CfgFormulaFixture::typed_formula(
            $msg, formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC, formula_type::CALC);
        $frm->refresh_from_url([url_var::REFRESH => self::REFRESH_UNKNOWN], $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::INTERNAL, $err_id, $test_name);
        $msg->reset();
    }

}
