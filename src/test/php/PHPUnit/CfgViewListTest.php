<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view_list;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * the views of a backend list e.g. the views assigned to the terms of a term view list
 */
final class CfgViewListTest extends TestCase
{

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

    public function test_view_list_term_view_list(): void
    {
        $test_name = 'the view assigned to the word is the view of the term view list';
        $msk = CfgSandboxFixture::view($this->usr, views::START_ID, views::START_NAME);
        $wrd = CfgSandboxFixture::word($this->usr, words::MATH_ID, words::MATH);
        $trm_msk = new term_view($this->usr);
        $trm_msk->set(0, $msk, $wrd->term());
        $lnk_lst = new term_view_list($this->usr);
        $lnk_lst->set_lst([$trm_msk]);
        $msk_lst = $lnk_lst->view_list();
        $msk_names = $msk_lst->names();
        $this->assertSame([views::START_NAME], $msk_names, $test_name);

        $test_name = 'a term view list without links has no views';
        $lnk_lst = new term_view_list($this->usr);
        $msk_lst = $lnk_lst->view_list();
        $msk_cnt = $msk_lst->count();
        $this->assertSame(0, $msk_cnt, $test_name);
    }

}
