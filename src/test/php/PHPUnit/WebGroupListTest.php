<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\group\group_list;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebGroupListTest extends TestCase
{
    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
        // the debug level of the request is read by the log of each group
        $ui_sys = WebPhraseFixture::request_cache();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_common_phrases(): void
    {
        $test_name = 'the common phrase of Zurich city and Zurich canton is Zurich';
        $phr_zh = WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH);
        $grp_lst = new group_list();
        $grp_lst->lst[] = $this->group_of([$phr_zh,
            WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY)]);
        $grp_lst->lst[] = $this->group_of([$phr_zh,
            WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON)]);
        $phr_lst = $grp_lst->common_phrases();
        $phr_names = $phr_lst?->names();
        $this->assertSame([word_names::ZH], $phr_names, $test_name);

        $test_name = 'groups without a shared phrase have no common phrase';
        $grp_lst = new group_list();
        $grp_lst->lst[] = $this->group_of([WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY)]);
        $grp_lst->lst[] = $this->group_of([WebPhraseFixture::word_phrase(word_names::CANTON_ID, word_names::CANTON)]);
        $phr_lst = $grp_lst->common_phrases();
        $phr_names = $phr_lst?->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    /**
     * @param phrase[] $phrases the phrases of the group
     * @return group the group of the given phrases
     */
    private function group_of(array $phrases): group
    {
        $grp = new group();
        foreach ($phrases as $phr) {
            $grp->add($phr);
        }
        return $grp;
    }
}
