<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the table tags of html_base, which render without any global
 */
final class WebHtmlBaseTableTest extends TestCase
{
    // the start and the end tag of a table
    private const string TABLE_START = '<' . html_base::TABLE;
    private const string TABLE_END = '</' . html_base::TABLE . '>';
    // the scope of a header cell of a column
    private const string SCOPE_COL = 'col';
    private const string SCOPE_ATTR = html_base::SCOPE . '="' . self::SCOPE_COL . '"';
    // a table row with the word math as its html code
    private const string ROW_MATH = '<' . html_base::TR . '>' . word_names::MATH . '</' . html_base::TR . '>';
    // a table cell without text, style and tooltip
    private const string TD_EMPTY = '<' . html_base::TD . '></' . html_base::TD . '>';
    private const string TD_TITLE = html_base::TITLE_HTML . '="' . word_names::PI . '"';
    private const string THEAD_START = '<' . html_base::THEAD . '>';
    // the bootstrap classes of the striped table and of the muted history table
    private const string CLASS_STRIPED = 'table-striped';
    private const string CLASS_MUTED = 'text-muted';
    private const string PUR_START = self::TABLE_START . ' ' . html_base::CLASS_HTML . '="table">';

    public function test_th(): void
    {
        $test_name = 'a header cell shows its text with the scope and the style';
        $html = new html_base();
        $th = $html->th(word_names::MATH, self::SCOPE_COL, styles::STYLE_GREY);
        $this->assertStringContainsString(self::SCOPE_ATTR, $th, $test_name);
        $this->assertStringContainsString(word_names::MATH, $th, $test_name);

        $test_name = 'a header cell without scope has no scope';
        $th = $html->th(word_names::MATH);
        $this->assertStringNotContainsString(html_base::SCOPE, $th, $test_name);
    }

    public function test_tr(): void
    {
        $test_name = 'a table row wraps its html code';
        $html = new html_base();
        $row = $html->tr(word_names::MATH);
        $this->assertSame(self::ROW_MATH, $row, $test_name);

        $test_name = 'an empty table row has no text';
        $row = $html->tr('');
        $this->assertStringNotContainsString(word_names::MATH, $row, $test_name);
    }

    public function test_td(): void
    {
        $test_name = 'a table cell shows its tooltip';
        $html = new html_base();
        $cell = $html->td(word_names::MATH, styles::STYLE_GREY, 0, word_names::PI);
        $this->assertStringContainsString(self::TD_TITLE, $cell, $test_name);

        $test_name = 'a table cell without text, style and tooltip is empty';
        $cell = $html->td();
        $this->assertSame(self::TD_EMPTY, $cell, $test_name);
    }

    public function test_thead(): void
    {
        $test_name = 'the header rows are wrapped in the table head';
        $html = new html_base();
        $head = $html->thead(self::ROW_MATH);
        $this->assertStringStartsWith(self::THEAD_START, $head, $test_name);
        $this->assertStringContainsString(self::ROW_MATH, $head, $test_name);

        $test_name = 'a table head without rows has no row';
        $head = $html->thead();
        $this->assertStringNotContainsString(self::ROW_MATH, $head, $test_name);
    }

    public function test_tbl(): void
    {
        $test_name = 'a half table has the half width';
        $html = new html_base();
        $tbl_html = $html->tbl(self::ROW_MATH, html_base::SIZE_HALF);
        $this->assertStringContainsString(view_styles::COL_SM_5, $tbl_html, $test_name);
        $this->assertStringContainsString(self::ROW_MATH, $tbl_html, $test_name);

        $test_name = 'a table without size has the full width';
        $tbl_html = $html->tbl(self::ROW_MATH);
        $this->assertStringNotContainsString(view_styles::COL_SM_5, $tbl_html, $test_name);
    }

    public function test_tbl_start_half(): void
    {
        $test_name = 'the start of a half table has the half width';
        $html = new html_base();
        $tbl_start = $html->tbl_start_half();
        $this->assertStringContainsString(view_styles::COL_SM_5, $tbl_start, $test_name);

        $test_name = 'the start of a half table does not close it';
        $tbl_start = $html->tbl_start_half();
        $this->assertStringNotContainsString(self::TABLE_END, $tbl_start, $test_name);
    }

    public function test_tbl_start_hist(): void
    {
        $test_name = 'the start of a history table shows the text muted';
        $html = new html_base();
        $tbl_start = $html->tbl_start_hist();
        $this->assertStringContainsString(self::CLASS_MUTED, $tbl_start, $test_name);

        $test_name = 'the start of a history table does not close it';
        $tbl_start = $html->tbl_start_hist();
        $this->assertStringNotContainsString(self::TABLE_END, $tbl_start, $test_name);
    }

    public function test_tbl_start_pur(): void
    {
        $test_name = 'the start of a pure table has only the table class';
        $html = new html_base();
        $tbl_start = $html->tbl_start_pur();
        $this->assertSame(self::PUR_START, $tbl_start, $test_name);

        $test_name = 'the start of a pure table has no stripes';
        $tbl_start = $html->tbl_start_pur();
        $this->assertStringNotContainsString(self::CLASS_STRIPED, $tbl_start, $test_name);
    }

    public function test_tbl_start_borderless_grey(): void
    {
        $test_name = 'the start of a borderless table shows the text grey';
        $html = new html_base();
        $tbl_start = $html->tbl_start_borderless_grey();
        $this->assertStringContainsString(styles::STYLE_GREY, $tbl_start, $test_name);

        $test_name = 'the start of a borderless table does not close it';
        $tbl_start = $html->tbl_start_borderless_grey();
        $this->assertStringNotContainsString(self::TABLE_END, $tbl_start, $test_name);
    }

    public function test_dsp_tbl_start(): void
    {
        $test_name = 'the start of a table is striped';
        $html = new html_base();
        $tbl_start = $html->dsp_tbl_start();
        $this->assertStringContainsString(self::CLASS_STRIPED, $tbl_start, $test_name);

        $test_name = 'the start of a table has the full width';
        $tbl_start = $html->dsp_tbl_start();
        $this->assertStringNotContainsString(view_styles::COL_SM_5, $tbl_start, $test_name);
    }

    public function test_dsp_tbl_start_half(): void
    {
        $test_name = 'the start of a half wide table has the half width';
        $html = new html_base();
        $tbl_start = $html->dsp_tbl_start_half();
        $this->assertStringContainsString(view_styles::COL_SM_5, $tbl_start, $test_name);

        $test_name = 'the start of a half wide table does not close it';
        $tbl_start = $html->dsp_tbl_start_half();
        $this->assertStringNotContainsString(self::TABLE_END, $tbl_start, $test_name);
    }

    public function test_dsp_tbl_end(): void
    {
        $test_name = 'the end of a table closes it';
        $html = new html_base();
        $tbl_end = $html->dsp_tbl_end();
        $this->assertStringStartsWith(self::TABLE_END, $tbl_end, $test_name);

        $test_name = 'the end of a table does not start a table';
        $tbl_end = $html->dsp_tbl_end();
        $this->assertStringNotContainsString(self::TABLE_START, $tbl_end, $test_name);
    }

    public function test_dsp_tbl_width(): void
    {
        $test_name = 'the width of a table is the full width';
        $html = new html_base();
        $width = $html->dsp_tbl_width();
        $this->assertSame(html_base::WIDTH_FULL, $width, $test_name);

        $test_name = 'the width of a table is not the half width';
        $width = $html->dsp_tbl_width();
        $this->assertNotSame(html_base::WIDTH_HALF, $width, $test_name);
    }

    public function test_dsp_tbl_width_half(): void
    {
        $test_name = 'the width of a half table is the half width';
        $html = new html_base();
        $width = $html->dsp_tbl_width_half();
        $this->assertSame(html_base::WIDTH_HALF, $width, $test_name);

        $test_name = 'the width of a half table is not the full width';
        $width = $html->dsp_tbl_width_half();
        $this->assertNotSame(html_base::WIDTH_FULL, $width, $test_name);
    }
}
