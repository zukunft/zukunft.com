<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgGroupListTest extends TestCase
{

    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgPhraseFixture::system_cache();
        $this->usr = new user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_common_phrases(): void
    {
        $test_name = 'the common phrases are the phrases of each group';
        $wrd_zh = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $wrd_city = CfgPhraseFixture::typed_word(word_names::CITY_ID, word_names::CITY);
        $wrd_pi = CfgPhraseFixture::typed_word(word_names::PI_ID, word_names::PI);
        $grp_lst = new group_list($this->usr);
        $grp_lst->add($this->group_of($wrd_zh, $wrd_city));
        $grp_lst->add($this->group_of($wrd_zh));
        $phr_lst = $grp_lst->common_phrases();
        $names = $phr_lst->names();
        $this->assertSame([word_names::ZH], $names, $test_name);

        $test_name = 'groups without a shared phrase have no common phrase';
        $grp_lst = new group_list($this->usr);
        $grp_lst->add($this->group_of($wrd_zh, $wrd_city));
        $grp_lst->add($this->group_of($wrd_pi));
        $phr_lst = $grp_lst->common_phrases();
        $names = $phr_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    /**
     * @param word ...$words the words of the group
     * @return group the group of the given words with the id of their phrases
     */
    private function group_of(word ...$words): group
    {
        $phr_lst = new phrase_list($this->usr);
        foreach ($words as $wrd) {
            $phr_lst->add($wrd->phrase());
        }
        $grp = new group($this->usr);
        $grp->set_phrase_list($phr_lst);
        return $grp;
    }

}
