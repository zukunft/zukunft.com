<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\value_types;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\web\value\value;

final class WebSandboxValueTest extends TestCase
{
    // the options of the number and the text type if the selector preselects them
    private const string SELECTED_NUMBER = '<option value="' . value_types::NUMBER->value . '"  selected >';
    private const string SELECTED_TEXT = '<option value="' . value_types::TEXT->value . '"  selected >';

    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->mtr_keep = $mtr ?? null;
        // the translator names the value types and the label of the selector
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->mtr_keep;
    }

    public function test_value_type_selector(): void
    {
        $test_name = 'the value type selector preselects the number';
        $val = new value();
        $sel_html = $val->value_type_selector(views::VALUE_ADD_DETAIL, null);
        $this->assertStringContainsString(self::SELECTED_NUMBER, $sel_html, $test_name);

        $test_name = '... and not the text';
        $sel_html = $val->value_type_selector(views::VALUE_ADD_DETAIL, null);
        $this->assertStringNotContainsString(self::SELECTED_TEXT, $sel_html, $test_name);
    }
}
