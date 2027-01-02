<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgTimeUsefulTest extends TestCase
{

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

    public function test_time_useful_word_list(): void
    {
        $test_name = 'the useful time words are sorted by their name';
        $usr = new user();
        $msg = new user_message();
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $wrd_2021 = CfgListFixture::time_word($usr, word_names::YEAR_2021_ID, word_names::YEAR_2021);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_2021, $wrd_2020);
        $time_lst = $wrd_lst->time_useful($msg);
        $wrd_names = $time_lst->names();
        $this->assertSame([word_names::YEAR_2020, word_names::YEAR_2021], $wrd_names, $test_name);

        $test_name = 'an empty list has no useful time word';
        $empty_lst = CfgListFixture::words_of($usr);
        $time_lst = $empty_lst->time_useful($msg);
        $wrd_names = $time_lst->names();
        $this->assertSame([], $wrd_names, $test_name);
    }

}
