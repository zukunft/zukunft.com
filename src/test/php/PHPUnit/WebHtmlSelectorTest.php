<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_selector;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the selector of an object of a list, which renders with the translator and without the request cache
 */
final class WebHtmlSelectorTest extends TestCase
{
    // the entries of the selector by their id
    private const array LIST_MATH_PI = [word_names::MATH_ID => word_names::MATH, word_names::PI_ID => word_names::PI];
    // the end of the option tag of the selected entry in front of its text
    private const string SELECTED_MATH = ' selected >' . word_names::MATH;
    private const string SELECT_END = '</select>';

    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->previousMtr = $mtr ?? null;
        $this->set_id_translator();
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->previousMtr;
    }

    public function test_display(): void
    {
        $test_name = 'the selector shows the entries with the selected one marked';
        $sel = new html_selector();
        $sel->name = url_var::NAME;
        $sel->lst = self::LIST_MATH_PI;
        $sel->selected = word_names::MATH_ID;
        $sel_html = $sel->display();
        $this->assertStringContainsString(self::SELECTED_MATH, $sel_html, $test_name);
        $this->assertStringContainsString(word_names::PI, $sel_html, $test_name);

        $test_name = 'a datalist without selection has no please select entry';
        $sel = new html_selector();
        $sel->name = url_var::NAME;
        $sel->lst = self::LIST_MATH_PI;
        $sel->type = html_selector::TYPE_DATALIST;
        $sel_html = $sel->display();
        $this->assertStringNotContainsString(msg_id::PLEASE_SELECT->value, $sel_html, $test_name);
    }

    public function test_end_selector(): void
    {
        $test_name = 'the end of a select closes the select';
        $sel = new html_selector();
        $sel_end = $sel->end_selector();
        $this->assertStringStartsWith(self::SELECT_END, $sel_end, $test_name);

        $test_name = 'the end of a datalist does not close a select';
        $sel = new html_selector();
        $sel->type = html_selector::TYPE_DATALIST;
        $sel_end = $sel->end_selector();
        $this->assertStringNotContainsString(self::SELECT_END, $sel_end, $test_name);
    }

    /**
     * a translator that shows the message id, so that the test needs no translation file
     */
    private function set_id_translator(): void
    {
        global $mtr;
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }
}
