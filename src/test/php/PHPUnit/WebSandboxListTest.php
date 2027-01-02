<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebSandboxListTest extends TestCase
{
    // the separator of the names in the pure name of a list, which name() puts in high quotes
    private const string NAME_PUR_SEPARATOR = '","';

    public function test_name_pur(): void
    {
        $test_name = 'the pure name joins the names of the list';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH), $msg);
        $name = $phr_lst->name_pur();
        $this->assertSame(word_names::PI . self::NAME_PUR_SEPARATOR . word_names::ZH, $name, $test_name);

        $test_name = 'a list without entries has an empty pure name';
        $empty_lst = new phrase_list();
        $name = $empty_lst->name_pur();
        $this->assertSame('', $name, $test_name);
    }

    public function test_set_hash_dirty(): void
    {
        $test_name = 'after set_hash_dirty a renamed entry is found by its new name';
        $msg = new user_message();
        $phr = WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI);
        $phr_lst = new phrase_list();
        $phr_lst->add($phr, $msg);
        // the first search builds the name index, which the rename below does not change
        $phr_lst->get_by_name(word_names::PI, $msg);
        $phr->set_name(word_names::ZH);
        $phr_lst->set_hash_dirty();
        $phr_found = $phr_lst->get_by_name(word_names::ZH, $msg);
        $this->assertSame($phr, $phr_found, $test_name);

        $test_name = 'after set_hash_dirty the old name of a renamed entry is not found';
        $phr_lst->set_hash_dirty();
        $phr_found = $phr_lst->get_by_name(word_names::PI, $msg);
        $this->assertNull($phr_found, $test_name);
    }
}
