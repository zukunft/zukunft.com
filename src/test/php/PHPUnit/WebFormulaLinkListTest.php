<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link_list;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebFormulaLinkListTest extends TestCase
{
    // any id other than the id 1 of the first link, because the list refuses a second link with the same id
    private const int HOUR_LINK_ID = 2;

    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previousSys = $sys ?? null;
        // a phrase that is not in the cache is logged, which needs the db consts of env.php,
        // so a busy log writer drops the log entry
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previousSys;
    }

    public function test_get_phrase_list(): void
    {
        $test_name = 'the linked phrases are taken from the cache';
        $msg = new user_message();
        $frm_lnk_lst = $this->minute_and_hour_links($msg);
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::HOUR_ID, word_names::HOUR), $msg);
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MINUTE_ID, word_names::MINUTE), $msg);
        $sel_lst = $frm_lnk_lst->get_phrase_list($phr_lst, $msg);
        $ids = $sel_lst->ids();
        $this->assertSame([word_names::MINUTE_ID, word_names::HOUR_ID], $ids, $test_name);

        $test_name = 'a link without a phrase adds no phrase';
        $frm_lnk_lst = new formula_link_list();
        $frm_lnk_lst->add($this->link(1, $this->formula(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC),
            new phrase()), $msg);
        $sel_lst = $frm_lnk_lst->get_phrase_list($phr_lst, $msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_get_formula_list(): void
    {
        $test_name = 'the formulas linked to the phrase are taken from the cache';
        $msg = new user_message();
        $frm_lnk_lst = $this->minute_and_hour_links($msg);
        $frm_lst = new formula_list();
        $frm_lst->add($this->formula(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC), $msg);
        $frm_lst->add($this->formula(formula_names::SCALE_HOUR_ID, formula_names::SCALE_HOUR), $msg);
        $phr = WebPhraseFixture::word_phrase(word_names::MINUTE_ID, word_names::MINUTE);
        $sel_lst = $frm_lnk_lst->get_formula_list($phr, $msg, $frm_lst);
        $ids = $sel_lst->ids();
        $this->assertSame([formula_names::SCALE_TO_SEC_ID], $ids, $test_name);

        $test_name = 'a phrase without a link has no formula';
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $sel_lst = $frm_lnk_lst->get_formula_list($phr, $msg, $frm_lst);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    /**
     * @param user_message $msg to report a link that is added twice
     * @return formula_link_list the scale to sec formula linked to minute and the scale hour formula linked to hour
     */
    private function minute_and_hour_links(user_message $msg): formula_link_list
    {
        $frm_lnk_lst = new formula_link_list();
        $frm_lnk_lst->add($this->link(1,
            $this->formula(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC),
            WebPhraseFixture::word_phrase(word_names::MINUTE_ID, word_names::MINUTE)), $msg);
        $frm_lnk_lst->add($this->link(self::HOUR_LINK_ID,
            $this->formula(formula_names::SCALE_HOUR_ID, formula_names::SCALE_HOUR),
            WebPhraseFixture::word_phrase(word_names::HOUR_ID, word_names::HOUR)), $msg);
        return $frm_lnk_lst;
    }

    /**
     * @param int $id the database id of the link
     * @param formula $frm the linked formula
     * @param phrase $phr the phrase the formula is linked to
     * @return formula_link the link as the api sends it
     */
    private function link(int $id, formula $frm, phrase $phr): formula_link
    {
        $frm_lnk = new formula_link();
        $frm_lnk->set_id($id);
        $frm_lnk->set_formula($frm);
        $frm_lnk->set_phrase($phr);
        return $frm_lnk;
    }

    /**
     * @param int $id the database id of the formula
     * @param string $name the name of the formula
     * @return formula the formula as the api sends it
     */
    private function formula(int $id, string $name): formula
    {
        $frm = new formula();
        $frm->set_id($id);
        $frm->set_name($name);
        return $frm;
    }
}
