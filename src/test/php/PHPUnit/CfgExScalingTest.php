<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgExScalingTest extends TestCase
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

    public function test_ex_scaling_word_list(): void
    {
        $test_name = 'the list without the scalings has only the other words';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_scale = CfgListFixture::list_word($usr, word_names::MIO_ID, word_names::MIO, phrase_types::SCALING);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_scale);
        $wrd_lst->ex_scaling();
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);

        $test_name = 'a list without a scaling word is unchanged without the scalings';
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi);
        $wrd_lst->ex_scaling();
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);
    }

}
