<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_link;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebUiLinkTest extends TestCase
{
    // the name of the html form of the phrase selector
    private const string FORM = views::WORD;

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

    public function test_phrase_link(): void
    {
        $test_name = 'the phrases that might be linked are offered';
        $link = new ui_link();
        $wrd = new word();
        $wrd->set_id(word_names::ZH_ID);
        $wrd->set_name(word_names::ZH);
        $phr_lst = new phrase_list();
        $phr_lst->add_phrase(WebPhraseFixture::word_phrase(word_names::BE_ID, word_names::BE));
        $lnk_html = $link->phrase_link($wrd, self::FORM, $phr_lst);
        $this->assertStringContainsString(word_names::BE, $lnk_html, $test_name);

        $test_name = '... but without phrases none is offered';
        $lnk_html = $link->phrase_link($wrd, self::FORM, new phrase_list());
        $this->assertStringNotContainsString(word_names::BE, $lnk_html, $test_name);
    }
}
