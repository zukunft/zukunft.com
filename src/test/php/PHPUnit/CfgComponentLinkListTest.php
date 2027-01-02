<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\views;

final class CfgComponentLinkListTest extends TestCase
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

    public function test_view_ids(): void
    {
        $test_name = 'a view that uses the component twice is listed once';
        $usr = new user();
        $lnk_lst = new component_link_list($usr);
        $lnk_lst->set_lst([$this->word_link($usr, views::WORD_ID), $this->word_link($usr, views::WORD_ID)]);
        $ids = $lnk_lst->view_ids();
        $this->assertSame([views::WORD_ID], $ids, $test_name);

        $test_name = 'a view without database id is not listed';
        $lnk_lst = new component_link_list($usr);
        $lnk_lst->set_lst([$this->word_link($usr, 0)]);
        $ids = $lnk_lst->view_ids();
        $this->assertSame([], $ids, $test_name);
    }

    /**
     * @param user $usr the user who has linked the component to the view
     * @param int $msk_id the database id of the view or 0 for a view that is not yet saved
     * @return component_link the link of the word component to the word view
     */
    private function word_link(user $usr, int $msk_id): component_link
    {
        $msk = new view($usr);
        $msk->set($msk_id, views::WORD_NAME);
        $cmp = new component($usr);
        $cmp->set(components::WORD_ID, components::WORD_NAME);
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_view($msk);
        $cmp_lnk->set_component($cmp);
        return $cmp_lnk;
    }

}
