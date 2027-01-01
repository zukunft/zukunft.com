<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\web\html\pdf_font;
use Zukunft\ZukunftCom\main\php\web\html\pdf_writer;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class PdfFontTest extends TestCase
{
    // a font file that does not exist, so that the font cannot be read
    private const string FONT_MISSING = files::FONT_PATH . 'missing.ttf';
    // the unicode code point of the latin capital A and its glyph id in DejaVu Sans
    private const int CODE_A = 0x41;
    private const int GLYPH_A = 36;
    // the width of the A in DejaVu Sans: 1401 of 2048 font units per em in 1/1000 of the font size
    private const float WIDTH_A = 684.08203125;
    // the last glyph of DejaVu Sans, which is behind its last width (6238 widths for 6253 glyphs)
    private const int GLYPH_LAST = 6252;
    // the last width of DejaVu Sans: 1508 of 2048 font units per em
    private const float WIDTH_LAST = 736.328125;
    // a chinese char, which DejaVu Sans does not have
    private const int CODE_CJK = 0x4E2D;
    // the id of the pdf object of the descendant font, which follows the font object (see pdf_font::objects)
    private const int CID_FONT_ID = pdf_writer::OBJECT_FIRST_FONT + 1;
    // the width array of a font that shows only the A, with the width rounded to an integer
    private const string WIDTH_ARRAY_A = '/W [36 [684]]';
    // the width array of a font without a used glyph
    private const string WIDTH_ARRAY_EMPTY = '/W []';

    public function test_has_glyphs(): void
    {
        $test_name = 'a readable font file has glyphs';
        $msg = new user_message();
        $fnt = new pdf_font(files::PDF_FONT_DEJAVU, $msg);
        $has_glyphs = $fnt->has_glyphs();
        $this->assertTrue($has_glyphs, $test_name);

        $test_name = 'a missing font file has no glyphs and is reported';
        $msg = new user_message();
        // the expected error is kept on the message instead of the system log
        $msg->log_test_only = true;
        $fnt = new pdf_font(self::FONT_MISSING, $msg);
        $has_glyphs = $fnt->has_glyphs();
        $is_ok = $msg->is_ok();
        $this->assertFalse($has_glyphs, $test_name);
        $this->assertFalse($is_ok, $test_name);
        $msg->reset();
    }

    public function test_glyph_id(): void
    {
        $test_name = 'the glyph id of a char is read from the font';
        $msg = new user_message();
        $fnt = new pdf_font(files::PDF_FONT_DEJAVU, $msg);
        $gid = $fnt->glyph_id(self::CODE_A);
        $this->assertSame(self::GLYPH_A, $gid, $test_name);

        $test_name = 'a char that the font does not have is the missing glyph';
        $msg = new user_message();
        $fnt = new pdf_font(files::PDF_FONT_DEJAVU, $msg);
        $gid = $fnt->glyph_id(self::CODE_CJK);
        $this->assertSame(pdf_font::MISSING_GLYPH, $gid, $test_name);
    }

    public function test_width(): void
    {
        $test_name = 'the width of a glyph is in 1/1000 of the font size';
        $msg = new user_message();
        $fnt = new pdf_font(files::PDF_FONT_DEJAVU, $msg);
        $width = $fnt->width(self::GLYPH_A);
        $this->assertSame(self::WIDTH_A, $width, $test_name);

        $test_name = 'a glyph behind the last width of the font has the last width';
        $msg = new user_message();
        $fnt = new pdf_font(files::PDF_FONT_DEJAVU, $msg);
        $width = $fnt->width(self::GLYPH_LAST);
        $this->assertSame(self::WIDTH_LAST, $width, $test_name);

        $test_name = 'a glyph of a font that cannot be read has no width';
        $msg = new user_message();
        $msg->log_test_only = true;
        $fnt = new pdf_font(self::FONT_MISSING, $msg);
        $width = $fnt->width(self::GLYPH_A);
        $this->assertSame(0.0, $width, $test_name);
        $msg->reset();
    }

    public function test_objects(): void
    {
        $test_name = 'a font that shows the A has the pdf objects of a font with the width of the A';
        $msg = new user_message();
        $fnt = new pdf_font(files::PDF_FONT_DEJAVU, $msg);
        $obj_lst = $fnt->objects(pdf_writer::OBJECT_FIRST_FONT, [self::GLYPH_A => self::CODE_A]);
        $obj_cnt = count($obj_lst);
        $cid_fnt = $obj_lst[self::CID_FONT_ID] ?? '';
        $this->assertSame(pdf_font::OBJECT_COUNT, $obj_cnt, $test_name);
        $this->assertStringContainsString(self::WIDTH_ARRAY_A, $cid_fnt, $test_name);

        $test_name = 'a font without a used glyph has an empty width array';
        $msg = new user_message();
        $fnt = new pdf_font(files::PDF_FONT_DEJAVU, $msg);
        $obj_lst = $fnt->objects(pdf_writer::OBJECT_FIRST_FONT, []);
        $cid_fnt = $obj_lst[self::CID_FONT_ID] ?? '';
        $this->assertStringContainsString(self::WIDTH_ARRAY_EMPTY, $cid_fnt, $test_name);
    }
}
