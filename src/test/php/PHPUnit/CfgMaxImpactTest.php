<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgMaxImpactTest extends TestCase
{
    // the impact of a phrase list without any phrase impact
    private const float NO_IMPACT = 0.0;

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        $sys = CfgListFixture::type_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_max_impact_phrase_list(): void
    {
        $test_name = 'the highest phrase impact is the impact of the list';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_pi->impact = impacts::LOW;
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_zh->impact = impacts::HIGH;
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_zh);
        $impact = $phr_lst->max_impact();
        $this->assertSame(impacts::HIGH, $impact, $test_name);

        $test_name = 'a list of phrases without impact has the impact zero';
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_zh);
        $impact = $phr_lst->max_impact();
        $this->assertSame(self::NO_IMPACT, $impact, $test_name);
    }

}
