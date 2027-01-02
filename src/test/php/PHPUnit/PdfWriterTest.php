<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\web\html\pdf_font;
use Zukunft\ZukunftCom\main\php\web\html\pdf_writer;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class PdfWriterTest extends TestCase
{
    // a text and its glyph ids in DejaVu Sans, as the docblock of pdf_writer::text_code names them
    private const string TEXT_CO = 'Co';
    private const string CODE_CO = '<00260052>';
    // a chinese char, which neither DejaVu Sans nor its bold font has
    private const string TEXT_CJK = "\u{4E2D}";
    // the pdf string of the missing glyph (pdf_font::MISSING_GLYPH)
    private const string CODE_MISSING = '<0000>';
    // the latin capital A and its width in DejaVu Sans: 1401 of 2048 font units per em in 1/1000 of the font size
    private const string TEXT_A = 'A';
    private const float WIDTH_A = 684.08203125;
    // the plain text of a page with one line, which ends with the empty line after each page
    private const string PAGE_A = self::TEXT_A . "\n\n";
    // the plain text of a page without a line
    private const string PAGE_EMPTY = "\n";
    // the start of the second line of a landscape page after two half line spaces:
    // 595 points page height - 36 margin - 3 lines of 9 points * 1.35
    private const string SECOND_LINE_AFTER_SPACES = 'BT 36.00 522.55 Td';
    // the plain text of a table with a header and one row and of the same table without the header
    private const string TABLE_HEAD = word_names::KG . pdf_writer::TEXT_CELL_SEP . word_names::TONNE . "\n";
    private const string TABLE_ROW = word_names::MATH . pdf_writer::TEXT_CELL_SEP . word_names::PI . "\n";
    private const string PAGE_TABLE = self::TABLE_HEAD . self::TABLE_ROW . "\n";
    private const string PAGE_TABLE_NO_HEAD = self::TABLE_ROW . "\n";
    // a jpeg with only a frame header: after the start the length 11 and 8 bit, then the height and the width
    // in two bytes each, one color component and the end of the image
    private const string JPEG_HEAD = pdf_writer::JPEG_START . "\xC0\x00\x0B\x08";
    private const string JPEG_END = "\x01\x01\x11\x00\xFF\xD9";
    private const string PIXEL_ONE = "\x00\x01";
    private const string PIXEL_NONE = "\x00\x00";
    // a byte that is never part of an utf-8 text
    private const string TEXT_INVALID = word_names::MATH . "\xFF ";
    // the same text as the pdf shows it
    private const string TEXT_SCRUBBED = word_names::MATH . '?';
    // enough repeats for a text that is wider than the footer line
    private const int FOOTER_LONG_REPEAT = 100;

    public function test_image(): void
    {
        $test_name = 'a jpeg with a size is added';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $is_added = $pdf->image(self::JPEG_HEAD . self::PIXEL_ONE . self::PIXEL_ONE . self::JPEG_END);
        $this->assertTrue($is_added, $test_name);

        $test_name = 'a jpeg without a width is refused, because the height is scaled by the width';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $is_added = $pdf->image(self::JPEG_HEAD . self::PIXEL_ONE . self::PIXEL_NONE . self::JPEG_END);
        $this->assertFalse($is_added, $test_name);

        $test_name = 'a jpeg without a height is refused';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $is_added = $pdf->image(self::JPEG_HEAD . self::PIXEL_NONE . self::PIXEL_ONE . self::JPEG_END);
        $this->assertFalse($is_added, $test_name);
    }

    public function test_invalid_text(): void
    {
        $test_name = 'a text with an invalid byte is shown with a question mark and the text after it is unchanged';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $pdf->text(self::TEXT_INVALID);
        $pdf->text(self::TEXT_A);
        $pdf->output();
        $txt = $pdf->plain_text();
        $this->assertSame(self::TEXT_SCRUBBED . "\n" . self::PAGE_A, $txt, $test_name);

        $test_name = 'a long footer text with an invalid byte is cut behind the words that fit';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $footer = str_repeat(self::TEXT_INVALID, self::FOOTER_LONG_REPEAT);
        $pdf->set_footer($footer, '', fn(int $page, int $count): string => self::TEXT_A);
        $pdf->output();
        $txt = $pdf->plain_text();
        $this->assertStringContainsString(self::TEXT_SCRUBBED . pdf_writer::FOOTER_CUT, $txt, $test_name);
    }

    public function test_text_code(): void
    {
        $test_name = 'a text is coded as the glyph ids of the font';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $code = $pdf->text_code(self::TEXT_CO);
        $this->assertSame(self::CODE_CO, $code, $test_name);

        $test_name = 'a char that the font does not have is coded as the missing glyph';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $code = $pdf->text_code(self::TEXT_CJK);
        $this->assertSame(self::CODE_MISSING, $code, $test_name);
    }

    public function test_text_width(): void
    {
        $test_name = 'the width of a text at the size of the pdf units is the width of its glyphs';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $width = $pdf->text_width(self::TEXT_A, pdf_font::PDF_UNITS, false);
        $this->assertSame(self::WIDTH_A, $width, $test_name);

        $test_name = 'an empty text has no width';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $width = $pdf->text_width('', pdf_font::PDF_UNITS, false);
        $this->assertSame(0.0, $width, $test_name);
    }

    public function test_heading(): void
    {
        $test_name = 'a heading is a line of the page';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $pdf->heading(self::TEXT_A);
        $pdf->output();
        $txt = $pdf->plain_text();
        $this->assertSame(self::PAGE_A, $txt, $test_name);

        $test_name = 'an empty heading adds no line';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $pdf->heading('');
        $pdf->output();
        $txt = $pdf->plain_text();
        $this->assertSame(self::PAGE_EMPTY, $txt, $test_name);
    }

    public function test_space(): void
    {
        $test_name = 'two half line spaces move the next line down by one line';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $pdf->text(self::TEXT_A);
        $pdf->space();
        $pdf->space();
        $pdf->text(self::TEXT_A);
        $file = $pdf->output();
        $this->assertStringContainsString(self::SECOND_LINE_AFTER_SPACES, $file, $test_name);

        $test_name = 'a space adds no line';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $pdf->text(self::TEXT_A);
        $pdf->space();
        $pdf->output();
        $txt = $pdf->plain_text();
        $this->assertSame(self::PAGE_A, $txt, $test_name);
    }

    public function test_table(): void
    {
        $test_name = 'a table shows its header and its rows';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $pdf->table([word_names::KG, word_names::TONNE], [[word_names::MATH, word_names::PI]], [false, true]);
        $pdf->output();
        $txt = $pdf->plain_text();
        $this->assertSame(self::PAGE_TABLE, $txt, $test_name);

        $test_name = 'a table without a header shows only its rows';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $pdf->table([], [[word_names::MATH, word_names::PI]], [false, true]);
        $pdf->output();
        $txt = $pdf->plain_text();
        $this->assertSame(self::PAGE_TABLE_NO_HEAD, $txt, $test_name);
    }
}
