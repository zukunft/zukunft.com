<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\formula_names;

final class WebFormulaListTest extends TestCase
{
    // the parts in percent formula has no fixed id in the test consts, but it needs one to be added to a list
    private const int PARTS_IN_PERCENT_ID = 1;
    // the name of the scale formula as the body of its tooltip span
    private const string SCALE_MIO_TIP_BODY = '>' . formula_names::SCALE_MIO . '<';
    // the name of the scale formula as the body of its link and the link as the body of a table cell
    private const string SCALE_MIO_LINK_BODY = '>' . formula_names::SCALE_MIO . '</' . html_base::A . '>';
    private const string SCALE_MIO_CELL = self::SCALE_MIO_LINK_BODY . '</' . html_base::TD . '>';
    // the start of a table cell
    private const string CELL_START = '<' . html_base::TD . '>';

    public function test_name_link(): void
    {
        $test_name = 'the names of the formulas are linked to their page';
        $msg = new user_message();
        $frm_lst = $this->parts_and_scale($msg);
        $lnk_html = $frm_lst->name_link();
        $this->assertStringContainsString(self::SCALE_MIO_LINK_BODY, $lnk_html, $test_name);

        $test_name = 'a list cut after the first formula by id does not link the second';
        $lnk_html = $frm_lst->name_link([], 1);
        $this->assertStringNotContainsString(self::SCALE_MIO_LINK_BODY, $lnk_html, $test_name);
    }

    public function test_tbl(): void
    {
        $test_name = 'each formula is linked in a cell of the table';
        $msg = new user_message();
        $frm_lst = $this->parts_and_scale($msg);
        $tbl_html = $frm_lst->tbl();
        $this->assertStringContainsString(self::SCALE_MIO_CELL, $tbl_html, $test_name);

        $test_name = 'the table of a list without formulas has no cell';
        $frm_lst = new formula_list();
        $tbl_html = $frm_lst->tbl();
        $this->assertStringNotContainsString(self::CELL_START, $tbl_html, $test_name);
    }

    public function test_name_tip(): void
    {
        $test_name = 'the names of the formulas are shown with their tooltips';
        $msg = new user_message();
        $frm_lst = $this->parts_and_scale($msg);
        $tip_html = $frm_lst->name_tip();
        $this->assertStringContainsString(self::SCALE_MIO_TIP_BODY, $tip_html, $test_name);

        $test_name = 'a list without formulas shows no name';
        $frm_lst = new formula_list();
        $tip_html = $frm_lst->name_tip();
        $this->assertSame('', $tip_html, $test_name);
    }

    public function test_get_by_verb(): void
    {
        $test_name = 'the formulas that use the verb "of" are found';
        $msg = new user_message();
        $frm_lst = $this->parts_and_scale($msg);
        $vrb = WebPhraseFixture::named_verb(verbs::OF_ID, verbs::OF, verbs::OF_NAME);
        $sel_lst = $frm_lst->get_by_verb($vrb, $msg);
        $ids = $sel_lst->ids();
        $this->assertSame([self::PARTS_IN_PERCENT_ID], $ids, $test_name);

        $test_name = 'no formula is found for a verb that no formula uses';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $sel_lst = $frm_lst->get_by_verb($vrb, $msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);

        $test_name = 'no formula is found without a verb';
        $sel_lst = $frm_lst->get_by_verb(null, $msg);
        $cnt = $sel_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    /**
     * @param user_message $msg to report a formula that is added twice
     * @return formula_list the parts in percent formula, which uses a verb, and the scale formula, which uses none
     */
    private function parts_and_scale(user_message $msg): formula_list
    {
        $frm_lst = new formula_list();
        $frm_lst->add($this->formula(
            self::PARTS_IN_PERCENT_ID, formula_names::PARTS_IN_PERCENT, formula_names::PARTS_IN_PERCENT_DB), $msg);
        $frm_lst->add($this->formula(
            formula_names::SCALE_MIO_ID, formula_names::SCALE_MIO, formula_names::SCALE_MIO_DB), $msg);
        return $frm_lst;
    }

    /**
     * @param int $id the database id of the formula
     * @param string $name the name of the formula
     * @param string $ref_text the formula expression with the database ids
     * @return formula the formula as the api sends it
     */
    private function formula(int $id, string $name, string $ref_text): formula
    {
        $frm = new formula();
        $frm->set_id($id);
        $frm->set_name($name);
        $frm->set_ref_text($ref_text);
        return $frm;
    }
}
