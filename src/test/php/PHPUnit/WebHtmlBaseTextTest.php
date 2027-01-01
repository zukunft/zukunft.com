<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\html_names;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the text tags of html_base: headings, line breaks and the collapsed block, which render without any global
 */
final class WebHtmlBaseTextTest extends TestCase
{
    // the bootstrap version shows a heading one size smaller e.g. the h1 as h2
    private const string H2_MATH = '<' . html_base::H2 . '>' . word_names::MATH . '</' . html_base::H2 . '>';
    private const string H4_MATH = '<' . html_base::H4 . '>' . word_names::MATH . '</' . html_base::H4 . '>';
    private const string H5_MATH = '<' . html_base::H5 . '>' . word_names::MATH . '</' . html_base::H5 . '>';
    private const string H6_MATH = '<' . html_base::H6 . '>' . word_names::MATH . '</' . html_base::H6 . '>';
    private const string H3_GREY = html_base::CLASS_HTML . '="' . styles::STYLE_GREY . '"';
    // e.g. the exponent of a unit or the index of a variable
    private const string NUMBER = '2';
    private const string SUP_NUMBER = '<' . html_names::SUP . '>' . self::NUMBER . '</' . html_names::SUP . '>';
    private const string SUB_NUMBER = '<' . html_names::SUB . '>' . self::NUMBER . '</' . html_names::SUB . '>';
    // a line break is a void element without end tag
    private const string BR_ONE = '<' . html_base::BR . '>';
    private const string BR_TWO = self::BR_ONE . self::BR_ONE;
    private const string BR_END = '</' . html_base::BR;
    private const string SMALL_MATH = '<' . html_base::SMALL . '>' . word_names::MATH;
    // the echo writes each text in a line of its own
    private const string LINE_END = "\n";
    private const string ECHO_MATH = word_names::MATH . self::LINE_END;
    private const string DETAILS_START = '<' . html_base::DETAILS . '><' . html_base::SUMMARY . '>' . word_names::MATH;
    private const string DETAILS_END = '</' . html_base::DETAILS . '>';
    private const string SUMMARY_START = '<' . html_base::SUMMARY;

    public function test_text_h1(): void
    {
        $test_name = 'the main heading shows the title';
        $html = new html_base();
        $heading = $html->text_h1(word_names::MATH);
        $this->assertSame(self::H2_MATH, $heading, $test_name);

        $test_name = 'the main heading without title shows no title';
        $heading = $html->text_h1('');
        $this->assertStringNotContainsString(word_names::MATH, $heading, $test_name);
    }

    public function test_text_h3(): void
    {
        $test_name = 'the third heading shows the title';
        $html = new html_base();
        $heading = $html->text_h3(word_names::MATH);
        $this->assertSame(self::H5_MATH, $heading, $test_name);

        $test_name = 'the third heading without title shows no title';
        $heading = $html->text_h3('');
        $this->assertStringNotContainsString(word_names::MATH, $heading, $test_name);
    }

    public function test_dsp_text_h1(): void
    {
        $test_name = 'the old main heading shows the title';
        $html = new html_base();
        $heading = $html->dsp_text_h1(word_names::MATH);
        $this->assertSame(self::H2_MATH, $heading, $test_name);

        $test_name = 'the old main heading without title shows no title';
        $heading = $html->dsp_text_h1('');
        $this->assertStringNotContainsString(word_names::MATH, $heading, $test_name);
    }

    public function test_dsp_text_h2(): void
    {
        $test_name = 'the old second heading shows the title';
        $html = new html_base();
        $heading = $html->dsp_text_h2(word_names::MATH);
        $this->assertSame(self::H4_MATH, $heading, $test_name);

        $test_name = 'the old second heading without title shows no title';
        $heading = $html->dsp_text_h2('');
        $this->assertStringNotContainsString(word_names::MATH, $heading, $test_name);
    }

    public function test_dsp_text_h3(): void
    {
        $test_name = 'the old third heading shows the title';
        $html = new html_base();
        $heading = $html->dsp_text_h3(word_names::MATH);
        $this->assertSame(self::H6_MATH, $heading, $test_name);

        $test_name = 'the old third heading without title shows no title';
        $heading = $html->dsp_text_h3('');
        $this->assertStringNotContainsString(word_names::MATH, $heading, $test_name);
    }

    public function test_h3(): void
    {
        $test_name = 'the h3 heading has the given style';
        $heading = html_base::h3(word_names::MATH, styles::STYLE_GREY);
        $this->assertStringContainsString(self::H3_GREY, $heading, $test_name);

        $test_name = 'the h3 heading without style has no class';
        $heading = html_base::h3(word_names::MATH);
        $this->assertStringNotContainsString(html_base::CLASS_HTML, $heading, $test_name);
    }

    public function test_sup(): void
    {
        $test_name = 'the superscript shows the text';
        $html = new html_base();
        $sup = $html->sup(self::NUMBER);
        $this->assertSame(self::SUP_NUMBER, $sup, $test_name);

        $test_name = 'the superscript without text shows no text';
        $sup = $html->sup('');
        $this->assertStringNotContainsString(self::NUMBER, $sup, $test_name);
    }

    public function test_sub(): void
    {
        $test_name = 'the subscript shows the text';
        $html = new html_base();
        $sub = $html->sub(self::NUMBER);
        $this->assertSame(self::SUB_NUMBER, $sub, $test_name);

        $test_name = 'the subscript without text shows no text';
        $sub = $html->sub('');
        $this->assertStringNotContainsString(self::NUMBER, $sub, $test_name);
    }

    public function test_lf(): void
    {
        $test_name = 'the line feed is one line break';
        $html = new html_base();
        $line_feed = $html->lf();
        $this->assertSame(self::BR_ONE, $line_feed, $test_name);

        $test_name = 'the line feed has no end tag';
        $line_feed = $html->lf();
        $this->assertStringNotContainsString(self::BR_END, $line_feed, $test_name);
    }

    public function test_br2(): void
    {
        $test_name = 'the double line break is two line breaks';
        $html = new html_base();
        $breaks = $html->br2();
        $this->assertSame(self::BR_TWO, $breaks, $test_name);

        $test_name = 'the double line break has no end tag';
        $breaks = $html->br2();
        $this->assertStringNotContainsString(self::BR_END, $breaks, $test_name);
    }

    public function test_dsp_line_small(): void
    {
        $test_name = 'the explaining line shows the text small';
        $html = new html_base();
        $line = $html->dsp_line_small(word_names::MATH);
        $this->assertStringStartsWith(self::SMALL_MATH, $line, $test_name);

        $test_name = 'the explaining line without text shows no text';
        $line = $html->dsp_line_small('');
        $this->assertStringNotContainsString(word_names::MATH, $line, $test_name);
    }

    public function test_echo(): void
    {
        $test_name = 'the echo writes the text in a line';
        $html = new html_base();
        ob_start();
        $html->echo(word_names::MATH);
        $output = ob_get_clean();
        $this->assertSame(self::ECHO_MATH, $output, $test_name);

        $test_name = 'the echo of an empty text writes only the line end';
        ob_start();
        $html->echo('');
        $output = ob_get_clean();
        $this->assertSame(self::LINE_END, $output, $test_name);
    }

    public function test_details_start(): void
    {
        $test_name = 'the collapsed block starts with the summary';
        $html = new html_base();
        $details = $html->details_start(word_names::MATH);
        $this->assertStringStartsWith(self::DETAILS_START, $details, $test_name);

        $test_name = 'the collapsed block without summary shows no summary text';
        $details = $html->details_start('');
        $this->assertStringNotContainsString(word_names::MATH, $details, $test_name);
    }

    public function test_details_end(): void
    {
        $test_name = 'the end of the collapsed block closes it';
        $html = new html_base();
        $details = $html->details_end();
        $this->assertSame(self::DETAILS_END, $details, $test_name);

        $test_name = 'the end of the collapsed block has no summary';
        $details = $html->details_end();
        $this->assertStringNotContainsString(self::SUMMARY_START, $details, $test_name);
    }
}
