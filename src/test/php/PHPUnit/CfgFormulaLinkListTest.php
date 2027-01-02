<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgFormulaLinkListTest extends TestCase
{

    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgFormulaFixture::system_cache();
        $this->usr = CfgFormulaFixture::test_user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_phrase_ids(): void
    {
        $test_name = 'the phrase ids are the phrases linked to the formula';
        $frm_lnk_lst = new formula_link_list($this->usr);
        $frm_lnk_lst->set_lst([$this->minute_link()]);
        $phr_ids = $frm_lnk_lst->phrase_ids(true);
        $ids = $phr_ids->lst;
        $this->assertSame([word_names::MINUTE_ID], $ids, $test_name);

        $test_name = 'an excluded link is left out of the user sandbox phrase ids';
        $frm_lnk = $this->minute_link();
        $frm_lnk->exclude();
        $frm_lnk_lst = new formula_link_list($this->usr);
        $frm_lnk_lst->set_lst([$frm_lnk]);
        $phr_ids = $frm_lnk_lst->phrase_ids(true);
        $ids = $phr_ids->lst;
        $this->assertSame([], $ids, $test_name);

        $test_name = 'an excluded link is included without the user sandbox';
        $phr_ids = $frm_lnk_lst->phrase_ids(false);
        $ids = $phr_ids->lst;
        $this->assertSame([word_names::MINUTE_ID], $ids, $test_name);
    }

    /**
     * @return formula_link the link of the scale formula to the word "minute"
     */
    private function minute_link(): formula_link
    {
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $wrd_minute = CfgFormulaFixture::word($this->usr, word_names::MINUTE_ID, word_names::MINUTE);
        $frm_lnk = new formula_link($this->usr);
        $frm_lnk->set_formula($frm);
        $frm_lnk->set_phrase($wrd_minute->phrase());
        return $frm_lnk;
    }

}
