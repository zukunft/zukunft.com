<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\language_codes;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_rank;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class UiRankTest extends TestCase
{
    // the english text of msg_id::RANKING_BY_IMPACT, because no const holds a translated text
    private const string RANKING_BY_IMPACT_EN = 'Ranked by the impact, the highest first';

    private mixed $prev_mtr = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->prev_mtr = $mtr ?? null;
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->prev_mtr;
    }

    public function test_system_phrases(): void
    {
        $test_name = 'the ranking text of a phrase starts with the phrase';
        $rank = new ui_rank();
        $wrd = new word();
        $wrd->set_id(word_names::ZH_ID);
        $wrd->set_name(word_names::ZH);
        $rank_txt = $rank->system_phrases($wrd);
        $this->assertStringStartsWith(word_names::ZH, $rank_txt, $test_name);

        $test_name = '... and never names another phrase';
        $wrd = new word();
        $wrd->set_id(word_names::BE_ID);
        $wrd->set_name(word_names::BE);
        $rank_txt = $rank->system_phrases($wrd);
        $this->assertStringNotContainsString(word_names::ZH, $rank_txt, $test_name);
    }

    public function test_ranking_parameters(): void
    {
        $test_name = 'the criterion of the ranking is the impact in the language of the user';
        global $mtr;
        $mtr = new Translator();
        $rank = new ui_rank();
        $rank_txt = $rank->ranking_parameters();
        $this->assertSame(self::RANKING_BY_IMPACT_EN, $rank_txt, $test_name);

        $test_name = '... so a german user does not get the english text';
        $mtr = new Translator(language_codes::DE);
        $rank_txt = $rank->ranking_parameters();
        $this->assertNotSame(self::RANKING_BY_IMPACT_EN, $rank_txt, $test_name);
    }
}
