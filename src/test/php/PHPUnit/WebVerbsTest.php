<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\types\verbs as verb_types;

final class WebVerbsTest extends TestCase
{

    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->previousMtr = $mtr ?? null;
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->previousMtr;
    }

    public function test_selector(): void
    {
        $test_name = 'the verb selector offers the verbs of the cache';
        global $mtr;
        $mtr = new Translator();
        $lst = WebPhraseFixture::phrase_type_cache()->vrb;
        $sel_html = $lst->selector(views::TRIPLE_EDIT, verbs::SYMBOL_ID);
        $this->assertStringContainsString(verbs::SYMBOL_NAME, $sel_html, $test_name);

        $test_name = 'the selector of an empty verb list offers no verb';
        $lst = new verb_types();
        $sel_html = $lst->selector(views::TRIPLE_EDIT, verbs::SYMBOL_ID);
        $this->assertStringNotContainsString(verbs::SYMBOL_NAME, $sel_html, $test_name);
    }
}
