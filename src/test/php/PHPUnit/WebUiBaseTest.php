<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_base;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\test\php\const\formula_names;

final class WebUiBaseTest extends TestCase
{

    private mixed $prev_mtr = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->prev_mtr = $mtr ?? null;
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->prev_mtr;
    }

    public function test_expression_latex_link_form(): void
    {
        $test_name = 'the column beside the latex field shows the latex of the formula';
        $base = new ui_base();
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TO_SEC_ID);
        $frm->set_name(formula_names::SCALE_TO_SEC);
        $frm->set_latex(formula_names::SCALE_TO_SEC_LATEX);
        $col_html = $base->expression_latex_link_form($frm);
        $this->assertStringContainsString(formula_names::SCALE_TO_SEC_LATEX_NUMBER, $col_html, $test_name);

        $test_name = '... but without a formula no column is shown';
        $col_html = $base->expression_latex_link_form();
        $this->assertSame('', $col_html, $test_name);
    }
}
