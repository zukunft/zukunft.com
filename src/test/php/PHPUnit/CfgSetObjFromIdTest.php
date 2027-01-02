<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSetObjFromIdTest extends TestCase
{
    // the term id of the word Pi, because a word has the odd positive term ids
    private const int PI_TERM_ID = word_names::PI_ID * 2 - 1;
    // the term id of the verb "is a", because a verb has the even negative term ids
    private const int IS_TERM_ID = verbs::IS_ID * -2;

    private mixed $sys_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_set_obj_from_id_phrase(): void
    {
        $test_name = 'a negative phrase id is the triple with the positive id';
        $phr = new phrase($this->usr);
        $phr->set_obj_from_id(-triple_names::CITY_ZH_ID);
        $phr_id = $phr->id();
        $this->assertSame(-triple_names::CITY_ZH_ID, $phr_id, $test_name);

        $test_name = 'the phrase id zero is reported as not expected';
        global $sys;
        $phr = new phrase($this->usr);
        $phr->set_obj_from_id(0);
        $log_cnt = $sys->log_dropped;
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_set_obj_from_id_term(): void
    {
        $test_name = 'an odd positive term id is the word with the converted id';
        $trm = new term($this->usr);
        $trm->set_obj_from_id(self::PI_TERM_ID);
        $is_wrd = $trm->is_word();
        $wrd_id = $trm->obj_id();
        $this->assertTrue($is_wrd, $test_name);
        $this->assertSame(word_names::PI_ID, $wrd_id, $test_name);

        $test_name = 'an even negative term id is a verb and no word';
        $trm = new term($this->usr);
        $trm->set_obj_from_id(self::IS_TERM_ID);
        $is_wrd = $trm->is_word();
        $this->assertFalse($is_wrd, $test_name);
    }

}
