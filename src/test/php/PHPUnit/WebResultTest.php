<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\formulas;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebResultTest extends TestCase
{
    // between the phrase names of a name key, which name_key joins with this literal
    private const string KEY_SEP = ', ';
    // between the phrase names and the formula name of a name key, which result::name_key adds as a literal
    private const string FORMULA_SEP = ' ';
    // the phrases Pi and Zurich in alphabetic order followed by the formula increase
    private const string KEY_PI_ZH_INCREASE =
        word_names::PI . self::KEY_SEP . word_names::ZH . self::FORMULA_SEP . formulas::INCREASE;
    // the option of the formula increase if the selector preselects it
    private const string SELECTED_INCREASE = '<option value="' . formulas::INCREASE_ID . '"  selected >';

    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->mtr_keep = $mtr ?? null;
        // the translator names the tooltip of the outdated mark and the label of the formula selector
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->mtr_keep;
    }

    public function test_formula_id(): void
    {
        $test_name = 'the formula id of a result is the id of the formula that has calculated it';
        $res = new result();
        $res->frm = $this->formula(formulas::INCREASE_ID, formulas::INCREASE);
        $frm_id = $res->formula_id();
        $this->assertSame(formulas::INCREASE_ID, $frm_id, $test_name);

        $test_name = 'a result without a formula has no formula id';
        $res = new result();
        $frm_id = $res->formula_id();
        $this->assertNull($frm_id, $test_name);
    }

    public function test_figure(): void
    {
        $test_name = 'the figure of a result holds the result';
        $res = new result();
        $fig = $res->figure();
        $fig_obj = $fig->obj();
        $this->assertSame($res, $fig_obj, $test_name);

        $test_name = 'the figure of a result without an id has no id';
        $res = new result();
        $fig = $res->figure();
        $fig_id = $fig->id();
        $this->assertSame(0, $fig_id, $test_name);
    }

    public function test_name_key(): void
    {
        $test_name = 'the name key of a result names its phrases in alphabetic order and its formula';
        $res = $this->result_zh_pi();
        $res->frm = $this->formula(formulas::INCREASE_ID, formulas::INCREASE);
        $key = $res->name_key();
        $this->assertSame(self::KEY_PI_ZH_INCREASE, $key, $test_name);

        $test_name = 'a result of another formula with the same phrases has another name key';
        $res = $this->result_zh_pi();
        $res->frm = $this->formula(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $key = $res->name_key();
        $this->assertNotSame(self::KEY_PI_ZH_INCREASE, $key, $test_name);
    }

    public function test_set_phrases_of_fields(): void
    {
        $test_name = 'a result with a source group gets the phrases and the context of the list answer';
        $res = new result();
        $res->src_grp = new group();
        $res->set_phrases_of_fields($this->phrases_of_fields());
        $phr_lst = $res->phr_lst();
        $phr_names = $phr_lst->names();
        $src_lst = $res->src_grp->phr_lst();
        $src_names = $src_lst->names();
        $this->assertSame([word_names::ZH], $phr_names, $test_name);
        $this->assertSame([word_names::CITY], $src_names, $test_name);

        $test_name = 'a result without a source group gets no context';
        $res = new result();
        $res->set_phrases_of_fields($this->phrases_of_fields());
        $src_grp = $res->src_grp;
        $this->assertNull($src_grp, $test_name);
    }

    public function test_is_id_set(): void
    {
        $test_name = 'a result with a group id has its id set';
        $res = new result();
        $res->set_id(groups::CH_2019_MIO);
        $is_set = $res->is_id_set();
        $this->assertTrue($is_set, $test_name);

        $test_name = 'a new result has no id set';
        $res = new result();
        $is_set = $res->is_id_set();
        $this->assertFalse($is_set, $test_name);
    }

    public function test_outdated_mark(): void
    {
        $test_name = 'a result whose input has been deleted is marked as outdated';
        $res = $this->result_zh_pi();
        $res->outdated = true;
        $mark_html = $res->outdated_mark();
        $this->assertStringContainsString(result::OUTDATED_MARK, $mark_html, $test_name);

        $test_name = 'a current result has no outdated mark';
        $res = $this->result_zh_pi();
        $mark_html = $res->outdated_mark();
        $this->assertSame('', $mark_html, $test_name);
    }

    public function test_btn_add(): void
    {
        $test_name = 'a result offers no add button, because a result is calculated';
        $res = $this->result_zh_pi();
        $btn_html = $res->btn_add();
        $this->assertSame('', $btn_html, $test_name);

        $test_name = 'a result without phrases offers no add button either';
        $res = new result();
        $btn_html = $res->btn_add();
        $this->assertSame('', $btn_html, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'a result is shown by the names of its phrases';
        $res = $this->result_zh_pi();
        $res_html = $res->display();
        $this->assertStringContainsString(word_names::ZH, $res_html, $test_name);

        $test_name = 'a result does not name the phrases of the header again';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH), $msg);
        $res = $this->result_zh_pi();
        $res_html = $res->display($phr_lst);
        $this->assertStringNotContainsString(word_names::ZH, $res_html, $test_name);
    }

    public function test_formula_selector(): void
    {
        $test_name = 'the formula selector preselects the formula of the result';
        $msg = new user_message();
        $frm_lst = new formula_list();
        $frm_lst->add($this->formula(formulas::INCREASE_ID, formulas::INCREASE), $msg);
        $frm_lst->add($this->formula(formula_names::PRIOR_ID, formula_names::PRIOR), $msg);
        $res = new result();
        $res->frm = $this->formula(formulas::INCREASE_ID, formulas::INCREASE);
        $sel_html = $res->formula_selector(views::RESULT_EDIT, $frm_lst);
        $this->assertStringContainsString(self::SELECTED_INCREASE, $sel_html, $test_name);

        $test_name = '... but not for a result of another formula';
        $res->frm = $this->formula(formula_names::PRIOR_ID, formula_names::PRIOR);
        $sel_html = $res->formula_selector(views::RESULT_EDIT, $frm_lst);
        $this->assertStringNotContainsString(self::SELECTED_INCREASE, $sel_html, $test_name);
    }

    /**
     * @param int $id the database id of the formula
     * @param string $name the name of the formula
     * @return formula the formula that has calculated a result
     */
    private function formula(int $id, string $name): formula
    {
        $frm = new formula();
        $frm->set_id($id);
        $frm->set_name($name);
        return $frm;
    }

    /**
     * @return result a result of the phrases Zurich and Pi, added in this order
     */
    private function result_zh_pi(): result
    {
        $res = new result();
        $res->grp->add(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH));
        $res->grp->add(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        return $res;
    }

    /**
     * @return array the phrase Zurich and the context city by json field, as a list answer names them once
     */
    private function phrases_of_fields(): array
    {
        return [
            json_fields::PHRASES => [WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH)],
            json_fields::CONTEXT => [WebPhraseFixture::word_phrase(word_names::CITY_ID, word_names::CITY)],
        ];
    }
}
