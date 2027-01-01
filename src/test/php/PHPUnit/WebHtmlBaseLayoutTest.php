<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the layout blocks of html_base: divs, rows, the main and the nav element and the style of a component
 */
final class WebHtmlBaseLayoutTest extends TestCase
{
    // e.g. the position of a needle on a scale
    private const float PERCENT = 12.5;
    private const string LEFT_PERCENT = 'left: 12.5%';
    // the column wraps below this width
    private const int MIN_WIDTH = 200;
    private const string MIN_WIDTH_CSS = 'min(200px';
    private const string CLASS_GREY = html_base::CLASS_HTML . '="' . styles::STYLE_GREY . '"';
    // the line feed in front of a right aligned row
    private const string BR_ONE = '<' . html_base::BR . '>';
    private const string DIV_START = '<' . html_base::DIV;
    private const string DIV_END = '</' . html_base::DIV . '>';

    // the request cache of the frontend, which a test replaces by one with the view styles
    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
        $ui_sys = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_div_at(): void
    {
        $test_name = 'the positioned block is at the given percent';
        $html = new html_base();
        $block = $html->div_at(styles::STYLE_GREY, self::PERCENT);
        $this->assertStringContainsString(self::LEFT_PERCENT, $block, $test_name);
        $this->assertStringContainsString(styles::STYLE_GREY, $block, $test_name);

        $test_name = 'the positioned block without style has no style name';
        $block = $html->div_at('', self::PERCENT);
        $this->assertStringNotContainsString(styles::STYLE_GREY, $block, $test_name);
    }

    public function test_div_center(): void
    {
        $test_name = 'the centred block shows the text in the container';
        $html = new html_base();
        $block = $html->div_center(word_names::MATH);
        $this->assertStringContainsString(html_base::CLASS_CONTAINER, $block, $test_name);
        $this->assertStringContainsString(word_names::MATH, $block, $test_name);

        $test_name = 'the centred block without text shows no text';
        $block = $html->div_center('');
        $this->assertStringNotContainsString(word_names::MATH, $block, $test_name);
    }

    public function test_div_col_min_width(): void
    {
        $test_name = 'the column wraps below the minimal width';
        $html = new html_base();
        $col = $html->div_col_min_width(word_names::MATH, self::MIN_WIDTH);
        $this->assertStringContainsString(self::MIN_WIDTH_CSS, $col, $test_name);
        $this->assertStringContainsString(word_names::MATH, $col, $test_name);

        $test_name = 'the column without text shows no text';
        $col = $html->div_col_min_width('', self::MIN_WIDTH);
        $this->assertStringNotContainsString(word_names::MATH, $col, $test_name);
    }

    public function test_div_form(): void
    {
        $test_name = 'the form group has the given style';
        $html = new html_base();
        $block = $html->div_form(word_names::MATH, styles::STYLE_GREY);
        $this->assertStringContainsString(styles::STYLE_GREY, $block, $test_name);

        $test_name = 'the form group without style has no style name';
        $block = $html->div_form(word_names::MATH);
        $this->assertStringNotContainsString(styles::STYLE_GREY, $block, $test_name);
    }

    public function test_div_row(): void
    {
        $test_name = 'the row block has the given style';
        $html = new html_base();
        $block = $html->div_row(word_names::MATH, styles::STYLE_GREY);
        $this->assertStringContainsString(styles::STYLE_GREY, $block, $test_name);

        $test_name = 'the row block without style has no style name';
        $block = $html->div_row(word_names::MATH);
        $this->assertStringNotContainsString(styles::STYLE_GREY, $block, $test_name);
    }

    public function test_main(): void
    {
        $test_name = 'the main element shows the text in the main container';
        $html = new html_base();
        $main = $html->main(word_names::MATH);
        $this->assertStringContainsString(html_base::CLASS_MAIN, $main, $test_name);
        $this->assertStringContainsString(word_names::MATH, $main, $test_name);

        $test_name = 'the main element without text shows no text';
        $main = $html->main('');
        $this->assertStringNotContainsString(word_names::MATH, $main, $test_name);
    }

    public function test_nav(): void
    {
        $test_name = 'the nav element has the given style';
        $html = new html_base();
        $nav = $html->nav(word_names::MATH, styles::STYLE_GREY);
        $this->assertStringContainsString(self::CLASS_GREY, $nav, $test_name);

        $test_name = 'the nav element without style has no class';
        $nav = $html->nav(word_names::MATH);
        $this->assertStringNotContainsString(html_base::CLASS_HTML, $nav, $test_name);
    }

    public function test_row_start(): void
    {
        $test_name = 'the row starts with the full width';
        $html = new html_base();
        $row = $html->row_start();
        $this->assertStringContainsString(view_styles::COL_SM_12, $row, $test_name);

        $test_name = 'the start of a row does not close it';
        $row = $html->row_start();
        $this->assertStringNotContainsString(self::DIV_END, $row, $test_name);
    }

    public function test_row_right(): void
    {
        $test_name = 'the right aligned row starts in a new line';
        $html = new html_base();
        $row = $html->row_right();
        $this->assertStringStartsWith(self::BR_ONE, $row, $test_name);

        $test_name = 'the start of a right aligned row does not close it';
        $row = $html->row_right();
        $this->assertStringNotContainsString(self::DIV_END, $row, $test_name);
    }

    public function test_row_center(): void
    {
        $test_name = 'the centred row centres its elements';
        $html = new html_base();
        $row = $html->row_center();
        $this->assertStringContainsString(styles::JUSTIFY_CENTER, $row, $test_name);

        $test_name = 'the start of a centred row does not close it';
        $row = $html->row_center();
        $this->assertStringNotContainsString(self::DIV_END, $row, $test_name);
    }

    public function test_row_end(): void
    {
        $test_name = 'the end of a row closes the div';
        $html = new html_base();
        $row = $html->row_end();
        $this->assertSame(self::DIV_END, $row, $test_name);

        $test_name = 'the end of a row does not start a div';
        $row = $html->row_end();
        $this->assertStringNotContainsString(self::DIV_START, $row, $test_name);
    }

    public function test_add_style(): void
    {
        $test_name = 'the text gets the style of the style id';
        $this->set_style_cache();
        $html = new html_base();
        $styled = $html->add_style(word_names::MATH, view_styles::COL_SM_8_ID);
        $this->assertStringContainsString(view_styles::COL_SM_8, $styled, $test_name);
        $this->assertStringContainsString(word_names::MATH, $styled, $test_name);

        $test_name = 'the text without style id stays unchanged';
        $styled = $html->add_style(word_names::MATH);
        $this->assertSame(word_names::MATH, $styled, $test_name);
    }

    public function test_get_style_code(): void
    {
        $test_name = 'the code of a style id is the css class of the view style';
        $this->set_style_cache();
        $html = new html_base();
        $style_code = $html->get_style_code(view_styles::COL_SM_8_ID);
        $this->assertSame(view_styles::COL_SM_8, $style_code, $test_name);

        $test_name = 'without style id the style code is empty';
        $style_code = $html->get_style_code();
        $this->assertSame('', $style_code, $test_name);
    }

    /**
     * the request cache with the view style of two thirds of the width, which is not the default style
     */
    private function set_style_cache(): void
    {
        global $ui_sys;
        $msg = new user_message(); // not reported: a helper, whose style the asserts of the style tests read
        $typ_lst = new type_lists();
        $typ_lst->set_view_styles([
            WebSmallFixture::type_json(view_styles::COL_SM_8_ID, view_styles::COL_SM_8, view_styles::COL_SM_8_NAME),
        ], $msg);
        $ui_sys = (object)['typ_lst_cache' => $typ_lst];
    }
}
