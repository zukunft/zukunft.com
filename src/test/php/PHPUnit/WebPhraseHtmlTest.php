<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the html of the phrases, words and triples with a link, which needs the url of this pod
 */
final class WebPhraseHtmlTest extends TestCase
{
    // the space by which html_base indents a table cell, for which it has no const
    private const string INDENT = '&nbsp;';
    // the start of a table row
    private const string ROW_START = '<' . html_base::TR;
    // the english plural that a name without a plural gets by the default suffix
    private const string ZH_PLURAL_EN = word_names::ZH . languages::DEFAULT_PLURAL_SUFFIX;
    private const string CITY_ZH_PLURAL_EN = triple_names::CITY_ZH . languages::DEFAULT_PLURAL_SUFFIX;

    private mixed $mtr_keep = null;
    private mixed $ui_sys_keep = null;

    protected function setUp(): void
    {
        global $mtr;
        global $ui_sys;
        $this->mtr_keep = $mtr ?? null;
        $this->ui_sys_keep = $ui_sys ?? null;
        // the buttons are labelled in the system language
        $mtr = new Translator();
        // without system views a link names its view by the code id
        $ui_sys = WebPhraseFixture::request_cache();
    }

    protected function tearDown(): void
    {
        global $mtr;
        global $ui_sys;
        $mtr = $this->mtr_keep;
        $ui_sys = $this->ui_sys_keep;
    }

    public function test_dsp_tbl(): void
    {
        $test_name = 'a triple phrase is shown as a complete table row';
        $phr = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH)->phrase();
        $tbl_html = $phr->dsp_tbl();
        $this->assertStringContainsString(self::ROW_START, $tbl_html, $test_name);

        $test_name = 'a word phrase is shown as a table cell and not as a row';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $tbl_html = $phr->dsp_tbl();
        $this->assertStringNotContainsString(self::ROW_START, $tbl_html, $test_name);
    }

    public function test_dsp_tbl_cell(): void
    {
        $test_name = 'a word phrase is shown as a table cell with its name';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $cell_html = $phr->dsp_tbl_cell(0);
        $this->assertStringContainsString(word_names::MATH, $cell_html, $test_name);

        $test_name = 'a triple phrase is not shown as a single table cell';
        $phr = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH)->phrase();
        $cell_html = $phr->dsp_tbl_cell(0);
        $this->assertSame('', $cell_html, $test_name);
    }

    public function test_name_link_plural(): void
    {
        $test_name = 'the plural of a phrase is the plural of its triple';
        $trp = WebPhraseFixture::named_triple(triple_names::MATH_CONST_ID, triple_names::MATH_CONST);
        $trp->plural = triple_names::MATH_CONST_PLURAL;
        $phr = $trp->phrase();
        $lnk_html = $phr->name_link_plural();
        $this->assertStringContainsString(triple_names::MATH_CONST_PLURAL, $lnk_html, $test_name);

        $test_name = 'a phrase without a plural gets no english plural suffix in another language';
        $phr = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $lnk_html = $phr->name_link_plural(languages::TRANSLATE);
        $this->assertStringNotContainsString(self::ZH_PLURAL_EN, $lnk_html, $test_name);

        $test_name = 'a word is linked with the plural that the user has set';
        $wrd = WebPhraseFixture::word_phrase(word_names::TEST_ADD_ID, word_names::TEST_ADD)->obj();
        $wrd->plural = word_names::TEST_ADD_PLURAL;
        $lnk_html = $wrd->name_link_plural();
        $this->assertStringContainsString(word_names::TEST_ADD_PLURAL, $lnk_html, $test_name);

        $test_name = 'a word without a plural gets no english plural suffix in another language';
        $wrd = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH)->obj();
        $lnk_html = $wrd->name_link_plural(languages::TRANSLATE);
        $this->assertStringNotContainsString(self::ZH_PLURAL_EN, $lnk_html, $test_name);

        $test_name = 'a triple is linked with the plural that the user has set';
        $trp = WebPhraseFixture::named_triple(triple_names::MATH_CONST_ID, triple_names::MATH_CONST);
        $trp->plural = triple_names::MATH_CONST_PLURAL;
        $lnk_html = $trp->name_link_plural();
        $this->assertStringContainsString(triple_names::MATH_CONST_PLURAL, $lnk_html, $test_name);

        $test_name = 'a triple without a plural gets no english plural suffix in another language';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $lnk_html = $trp->name_link_plural(languages::TRANSLATE);
        $this->assertStringNotContainsString(self::CITY_ZH_PLURAL_EN, $lnk_html, $test_name);
    }

    public function test_name_link_short(): void
    {
        $test_name = 'the link of a name with a qualifier shows the name without it';
        $phr = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH)->phrase();
        $lnk_html = $phr->name_link_short();
        $lnk_txt = strip_tags($lnk_html);
        $this->assertSame(word_names::ZH, $lnk_txt, $test_name);

        $test_name = 'a name without a qualifier gets no tooltip with its full name';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $lnk_html = $phr->name_link_short();
        $this->assertStringNotContainsString(html_base::TITLE_HTML, $lnk_html, $test_name);
    }

    public function test_name_link_to(): void
    {
        $test_name = 'the name of a phrase links to the page that the caller has selected';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $url = new html_base()->url_back(views::CALCULATOR, word_names::MATH_ID);
        $lnk_html = $phr->name_link_to($url);
        $this->assertStringContainsString(views::CALCULATOR, $lnk_html, $test_name);

        $test_name = '... and not to the own page of the phrase';
        $lnk_html = $phr->name_link_to($url);
        $this->assertStringNotContainsString(views::WORD, $lnk_html, $test_name);
    }

    public function test_name_link_with_tip(): void
    {
        $test_name = 'a phrase without a description shows the given tooltip';
        $phr = WebPhraseFixture::word_phrase(word_names::MIO_SHORT_ID, word_names::MIO_SHORT);
        $lnk_html = $phr->name_link_with_tip(word_names::MIO_COM);
        $this->assertStringContainsString(word_names::MIO_COM, $lnk_html, $test_name);

        $test_name = 'a phrase with a description keeps it instead of the given tooltip';
        $phr->set_description(word_names::MIO_SHORT_COM);
        $lnk_html = $phr->name_link_with_tip(word_names::MIO_COM);
        $this->assertStringNotContainsString(word_names::MIO_COM, $lnk_html, $test_name);
    }

    public function test_number_symbol(): void
    {
        $test_name = 'a scaling with a symbol in the request cache is shown by its symbol';
        global $ui_sys;
        $ui_sys = $this->mio_symbol_cache();
        $msg = new user_message();
        $phr = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $sym_html = $phr->number_symbol($msg);
        $sym_txt = strip_tags($sym_html);
        $this->assertSame(word_names::MIO_SHORT, $sym_txt, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'a phrase is linked to the phrase view';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $phr_html = $phr->display();
        $this->assertStringContainsString(views::PHRASE, $phr_html, $test_name);

        $test_name = 'a word phrase is not linked to the word view';
        $phr_html = $phr->display();
        $this->assertStringNotContainsString(views::WORD, $phr_html, $test_name);
    }

    public function test_name_link(): void
    {
        $test_name = 'a word is linked to the word view';
        $wrd = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH)->obj();
        $lnk_html = $wrd->name_link();
        $this->assertStringContainsString(views::WORD, $lnk_html, $test_name);

        $test_name = 'a word is not linked to the triple view';
        $lnk_html = $wrd->name_link();
        $this->assertStringNotContainsString(views::TRIPLE, $lnk_html, $test_name);

        $test_name = 'a triple is linked to the triple view';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $lnk_html = $trp->name_link();
        $this->assertStringContainsString(views::TRIPLE, $lnk_html, $test_name);

        $test_name = 'a triple is not linked to the word view';
        $lnk_html = $trp->name_link();
        $this->assertStringNotContainsString(views::WORD, $lnk_html, $test_name);
    }

    public function test_td(): void
    {
        $test_name = 'the table cell of a word shows its name';
        $wrd = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH)->obj();
        $cell_html = $wrd->td();
        $this->assertStringContainsString(word_names::MATH, $cell_html, $test_name);

        $test_name = 'the table cell of a word does not link the triple view';
        $cell_html = $wrd->td();
        $this->assertStringNotContainsString(views::TRIPLE, $cell_html, $test_name);

        $test_name = 'the table cell of a triple shows its name';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $cell_html = $trp->td();
        $this->assertStringContainsString(triple_names::CITY_ZH, $cell_html, $test_name);

        $test_name = 'the table cell of a triple does not link the word view';
        $cell_html = $trp->td();
        $this->assertStringNotContainsString(views::WORD, $cell_html, $test_name);
    }

    public function test_tr(): void
    {
        $test_name = 'the table row of a word shows its name';
        $wrd = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH)->obj();
        $row_html = $wrd->tr();
        $this->assertStringContainsString(word_names::MATH, $row_html, $test_name);

        $test_name = 'the table row of a word does not link the triple view';
        $row_html = $wrd->tr();
        $this->assertStringNotContainsString(views::TRIPLE, $row_html, $test_name);

        $test_name = 'the table row of a triple shows its name';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $row_html = $trp->tr();
        $this->assertStringContainsString(triple_names::CITY_ZH, $row_html, $test_name);

        $test_name = 'the table row of a triple does not link the word view';
        $row_html = $trp->tr();
        $this->assertStringNotContainsString(views::WORD, $row_html, $test_name);
    }

    public function test_th(): void
    {
        $test_name = 'the table header of a word shows its name';
        $wrd = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH)->obj();
        $head_html = $wrd->th();
        $this->assertStringContainsString(word_names::MATH, $head_html, $test_name);

        $test_name = 'the table header of a word does not link the triple view';
        $head_html = $wrd->th();
        $this->assertStringNotContainsString(views::TRIPLE, $head_html, $test_name);
    }

    public function test_triple_dsp_tbl(): void
    {
        $test_name = 'the indented table cell of a triple shows its name';
        $trp = WebPhraseFixture::named_triple(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $cell_html = $trp->dsp_tbl(1);
        $this->assertStringContainsString(triple_names::CITY_ZH, $cell_html, $test_name);

        $test_name = 'the table cell of a triple without intent is not indented';
        $cell_html = $trp->dsp_tbl(0);
        $this->assertStringNotContainsString(self::INDENT, $cell_html, $test_name);
    }

    public function test_get_link_by_verb(): void
    {
        $test_name = 'the link of a triple by its verb shows the name of the linked phrase';
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $phr_city = WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::CITY_ZH_ID, triple_names::CITY_ZH, $phr_zh, $vrb, $phr_city);
        $lnk_html = $trp->get_link_by_verb($phr_zh, $vrb, foaf_direction::DOWN);
        $lnk_txt = strip_tags($lnk_html);
        $this->assertSame(word_names::CITY, $lnk_txt, $test_name);
    }

    public function test_dsp_del(): void
    {
        $test_name = 'the delete row of a word has the button to delete the word';
        $wrd = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH)->obj();
        $row_html = $wrd->dsp_del();
        $this->assertStringContainsString(views::WORD_DEL, $row_html, $test_name);

        $test_name = '... but no button to remove a triple';
        $row_html = $wrd->dsp_del();
        $this->assertStringNotContainsString(views::TRIPLE_DEL, $row_html, $test_name);
    }

    public function test_dsp_unlink(): void
    {
        $test_name = 'the unlink row of a word has the button to remove the triple';
        $wrd = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH)->obj();
        $row_html = $wrd->dsp_unlink(triple_names::CITY_ZH_ID);
        $this->assertStringContainsString(views::TRIPLE_DEL, $row_html, $test_name);

        $test_name = '... but no button to delete the word';
        $row_html = $wrd->dsp_unlink(triple_names::CITY_ZH_ID);
        $this->assertStringNotContainsString(views::WORD_DEL, $row_html, $test_name);
    }

    public function test_btn_unlink(): void
    {
        $test_name = 'the unlink button of a word removes the triple';
        $wrd = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH)->obj();
        $btn_html = $wrd->btn_unlink(triple_names::CITY_ZH_ID);
        $this->assertStringContainsString(views::TRIPLE_DEL, $btn_html, $test_name);

        $test_name = 'the unlink button of a word does not delete the word';
        $btn_html = $wrd->btn_unlink(triple_names::CITY_ZH_ID);
        $this->assertStringNotContainsString(views::WORD_DEL, $btn_html, $test_name);
    }

    public function test_header(): void
    {
        $test_name = 'the header of a word links to the edit view to rename it';
        $msg = new user_message();
        $wrd = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH)->obj();
        $head_html = $wrd->header($msg);
        $this->assertStringContainsString(views::WORD_EDIT, $head_html, $test_name);

        $test_name = 'the header of a word without id offers no rename';
        $wrd = new word();
        $head_html = $wrd->header($msg);
        $this->assertStringNotContainsString(views::WORD_EDIT, $head_html, $test_name);
    }

    /**
     * @return data_object the request cache with the scaling million, its symbol mio and the triple that links them
     */
    private function mio_symbol_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose phrases the asserts of the number symbol read
        $phr_mio = WebPhraseFixture::word_phrase(word_names::MIO_ID, word_names::MIO, phrase_types::SCALING_ID);
        $phr_sym = WebPhraseFixture::word_phrase(
            word_names::MIO_SHORT_ID, word_names::MIO_SHORT, phrase_types::SCALING_ID);
        $vrb = WebPhraseFixture::named_verb(verbs::SYMBOL_ID, verbs::SYMBOL, verbs::SYMBOL_NAME);
        $trp = WebPhraseFixture::named_triple(
            triple_names::MIO_SYMBOL_ID, triple_names::MIO_SYMBOL, $phr_sym, $vrb, $phr_mio);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr_mio, $msg);
        $phr_lst->add($phr_sym, $msg);
        $phr_lst->add($trp->phrase(), $msg);
        $dto = WebPhraseFixture::request_cache();
        $dto->phr_lst = $phr_lst;
        return $dto;
    }
}
