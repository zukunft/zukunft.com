<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgIdUrlLongTest extends TestCase
{
    // the old long url form of the phrase ids of Pi and Zurich in this order
    private const string URL_PI_ZH = '&phrase1=' . word_names::PI_ID . '&phrase2=' . word_names::ZH_ID;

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

    public function test_id_url_long_phrase_list(): void
    {
        $test_name = 'each phrase id is a numbered url parameter in the order of the list';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_zh);
        $url = $phr_lst->id_url_long();
        $this->assertSame(self::URL_PI_ZH, $url, $test_name);

        $test_name = 'an empty list has no url parameter';
        $empty_lst = CfgListFixture::phrases_of($usr);
        $url = $empty_lst->id_url_long();
        $this->assertSame('', $url, $test_name);
    }

}
