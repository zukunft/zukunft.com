<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgTermViewListTest extends TestCase
{

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgViewFixture::system_with_types();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_term_list(): void
    {
        $test_name = 'the terms are the terms that the views are assigned to';
        $usr = new user();
        $lnk_lst = new term_view_list($usr);
        $lnk_lst->set_lst([$this->city_start_link($usr)]);
        $trm_lst = $lnk_lst->term_list();
        $names = $trm_lst->names();
        $this->assertSame([word_names::CITY], $names, $test_name);

        $test_name = 'a list without term views has no terms';
        $lnk_lst = new term_view_list($usr);
        $trm_lst = $lnk_lst->term_list();
        $names = $trm_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    /**
     * @param user $usr the user who has assigned the view to the word
     * @return term_view the start view assigned to the word "city"
     */
    private function city_start_link(user $usr): term_view
    {
        $msk = new view($usr);
        $msk->set(views::START_ID, views::START_NAME);
        $wrd = new word($usr);
        $wrd->set(word_names::CITY_ID, word_names::CITY);
        $trm_msk = new term_view($usr);
        $trm_msk->set_view($msk);
        $trm_msk->set_term($wrd->term());
        return $trm_msk;
    }

}
