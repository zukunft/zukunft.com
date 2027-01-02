<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgListDbReadTest extends TestCase
{
    // the row from which a page of the list is shown
    private const int OFFSET = 20;
    // the names of the two words of the list by their database id
    private const array NAMES_BY_ID = [word_names::ZH_ID => word_names::ZH, word_names::PI_ID => word_names::PI];

    public function test_offset(): void
    {
        $test_name = 'the list starts at the offset that has been set';
        $wrd_lst = new word_list(new user());
        $wrd_lst->set_offset(self::OFFSET);
        $offset = $wrd_lst->offset();
        $this->assertSame(self::OFFSET, $offset, $test_name);

        $test_name = 'a new list starts at the first row';
        $wrd_lst = new word_list(new user());
        $offset = $wrd_lst->offset();
        $this->assertSame(0, $offset, $test_name);

        $test_name = 'the offset zero shows the list again from the first row';
        $wrd_lst = new word_list(new user());
        $wrd_lst->set_offset(self::OFFSET);
        $wrd_lst->set_offset(0);
        $offset = $wrd_lst->offset();
        $this->assertSame(0, $offset, $test_name);
    }

    public function test_lst_key(): void
    {
        $test_name = 'the names of the list are keyed by their database id';
        $usr = new user();
        $wrd_zh = CfgSandboxFixture::word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_pi = CfgSandboxFixture::word($usr, word_names::PI_ID, word_names::PI);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_zh, $wrd_pi);
        $names = $wrd_lst->lst_key();
        $this->assertSame(self::NAMES_BY_ID, $names, $test_name);

        $test_name = 'an empty list has no names';
        $wrd_lst = new word_list(new user());
        $names = $wrd_lst->lst_key();
        $this->assertSame([], $names, $test_name);
    }

}
