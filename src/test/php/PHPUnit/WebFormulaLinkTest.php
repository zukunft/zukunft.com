<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebFormulaLinkTest extends TestCase
{
    // the formula link in one line, in the words of the translator of this test, which shows the message id
    private const string SCALE_TO_SEC_TO_PI = msg_id::KEY_TYPE_LINK->value . ' ' . formula_names::SCALE_TO_SEC . ' '
        . msg_id::LOG_TO->value . ' ' . word_names::PI;
    // the text of the linked names of the formula link and the formula name as the body of its link
    private const string SCALE_TO_SEC_LINKED_TO_PI = formula_names::SCALE_TO_SEC . ' ' . msg_id::LOG_TO->value . ' '
        . word_names::PI;
    private const string SCALE_TO_SEC_LINK_BODY = '>' . formula_names::SCALE_TO_SEC . '</' . html_base::A . '>';
    // the preselected options of the link type and of the formula selector
    private const string SELECTED_LINK_TYPE = '<option value="' . formula_link_types::DEFAULT_ID . '"  selected >'
        . formula_link_types::DEFAULT_NAME . '</option>';
    private const string SELECTED_SCALE_TO_SEC = '<option value="' . formula_names::SCALE_TO_SEC_ID . '"  selected >'
        . formula_names::SCALE_TO_SEC . '</option>';

    private mixed $ui_sys_keep = null;
    private mixed $mtr_keep = null;
    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $ui_sys, $mtr, $sys;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->mtr_keep = $mtr ?? null;
        $this->sys_keep = $sys ?? null;
        $ui_sys = (object)['typ_lst_cache' => $this->link_type_cache()];
        $sys = null;
        // a translator that shows the message id, so that no text depends on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }

    protected function tearDown(): void
    {
        global $ui_sys, $mtr, $sys;
        $ui_sys = $this->ui_sys_keep;
        $mtr = $this->mtr_keep;
        $sys = $this->sys_keep;
    }

    public function test_formula_link_type_selector(): void
    {
        $test_name = 'the link type of the formula link is preselected';
        $msg = new user_message();
        $frm_lnk = new formula_link();
        $frm_lnk->api_mapper([json_fields::PREDICATE_ID => formula_link_types::DEFAULT_ID], $msg);
        $sel_html = $frm_lnk->formula_link_type_selector(views::FORMULA_LINK_EDIT, $this->link_type_cache());
        $this->assertStringContainsString(self::SELECTED_LINK_TYPE, $sel_html, $test_name);

        $test_name = 'without type list the selector logs the missing cache and takes the request cache';
        global $sys;
        $sys = $this->busy_log_writer();
        $sel_html = $frm_lnk->formula_link_type_selector(views::FORMULA_LINK_EDIT, null);
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
        $this->assertStringContainsString(self::SELECTED_LINK_TYPE, $sel_html, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'a formula link is described by the formula and the phrase it is linked to';
        $frm_lnk = $this->scale_to_sec_to_pi();
        $lnk_txt = $frm_lnk->display();
        $this->assertSame(self::SCALE_TO_SEC_TO_PI, $lnk_txt, $test_name);

        $test_name = 'a new formula link names no formula';
        $frm_lnk = new formula_link();
        $lnk_txt = $frm_lnk->display();
        $this->assertStringNotContainsString(formula_names::SCALE_TO_SEC, $lnk_txt, $test_name);
    }

    public function test_name_linked(): void
    {
        $test_name = 'the formula and the phrase of a link are both linked in one line';
        $frm_lnk = $this->scale_to_sec_to_pi();
        $lnk_html = $frm_lnk->name_linked();
        $lnk_txt = strip_tags($lnk_html);
        $this->assertStringContainsString(self::SCALE_TO_SEC_LINK_BODY, $lnk_html, $test_name);
        $this->assertSame(self::SCALE_TO_SEC_LINKED_TO_PI, $lnk_txt, $test_name);

        $test_name = 'a new link of an add form without linked objects links nothing';
        $frm_lnk = new formula_link();
        $lnk_html = $frm_lnk->name_linked();
        $this->assertSame('', $lnk_html, $test_name);
    }

    public function test_formula_selector(): void
    {
        $test_name = 'the linked formula is preselected';
        $msg = new user_message();
        $frm_lst = $this->scale_and_increase($msg);
        $frm_lnk = $this->scale_to_sec_to_pi();
        $sel_html = $frm_lnk->formula_selector(views::FORMULA_LINK_EDIT, $frm_lst);
        $this->assertStringContainsString(self::SELECTED_SCALE_TO_SEC, $sel_html, $test_name);

        $test_name = 'a new link preselects the default formula and not another formula';
        $frm_lnk = new formula_link();
        $sel_html = $frm_lnk->formula_selector(views::FORMULA_LINK_EDIT, $frm_lst);
        $this->assertStringNotContainsString(self::SELECTED_SCALE_TO_SEC, $sel_html, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the formula of the url is named by the formula of the request cache';
        $msg = new user_message();
        $dto = new data_object();
        $dto->set_formula_list($this->scale_and_increase($msg));
        $frm_lnk = new formula_link();
        $frm_lnk->url_mapper([
            url_var::ACTION => url_var::CRUD_CREATE,
            url_var::FORMULA => formula_names::SCALE_TO_SEC_ID,
        ], $msg, $dto);
        $frm_name = $frm_lnk->formula_name();
        $this->assertSame(formula_names::SCALE_TO_SEC, $frm_name, $test_name);

        $test_name = 'a change url without id is reported and links no formula';
        $frm_lnk = new formula_link();
        $frm_lnk->url_mapper([
            url_var::ACTION => url_var::CRUD_UPDATE,
            url_var::FORMULA => formula_names::SCALE_TO_SEC_ID,
        ], $msg, $dto);
        $frm = $frm_lnk->formula();
        $is_ok = $msg->is_ok();
        $this->assertNull($frm, $test_name);
        $this->assertFalse($is_ok, $test_name);
        $msg->reset();
    }

    public function test_formula_name(): void
    {
        $test_name = 'the formula name of a link is the name of the linked formula';
        $frm_lnk = new formula_link();
        $frm_lnk->set_formula($this->formula_of(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC));
        $frm_name = $frm_lnk->formula_name();
        $this->assertSame(formula_names::SCALE_TO_SEC, $frm_name, $test_name);

        $test_name = 'a link without formula has no formula name';
        $frm_lnk = new formula_link();
        $frm_name = $frm_lnk->formula_name();
        $this->assertNull($frm_name, $test_name);
    }

    public function test_phrase_name(): void
    {
        $test_name = 'the phrase name of a link is the name of the linked phrase';
        $frm_lnk = new formula_link();
        $frm_lnk->set_phrase(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        $phr_name = $frm_lnk->phrase_name();
        $this->assertSame(word_names::PI, $phr_name, $test_name);

        $test_name = 'a link without phrase has an empty phrase name';
        $frm_lnk = new formula_link();
        $phr_name = $frm_lnk->phrase_name();
        $this->assertSame('', $phr_name, $test_name);
    }

    public function test_set_formula(): void
    {
        $test_name = 'the formula that is set is the formula of the link';
        $frm_lnk = new formula_link();
        $frm_lnk->set_formula($this->formula_of(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC));
        $frm_id = $frm_lnk->formula()->id();
        $this->assertSame(formula_names::SCALE_TO_SEC_ID, $frm_id, $test_name);

        $test_name = 'a second formula replaces the formula of the link';
        $frm_lnk->set_formula($this->formula_of(formula_names::SCALE_HOUR_ID, formula_names::SCALE_HOUR));
        $frm_id = $frm_lnk->formula()->id();
        $this->assertSame(formula_names::SCALE_HOUR_ID, $frm_id, $test_name);
    }

    public function test_set_phrase(): void
    {
        $test_name = 'the phrase that is set is the phrase of the link';
        $frm_lnk = new formula_link();
        $frm_lnk->set_phrase(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        $phr_id = $frm_lnk->phrase()->id();
        $this->assertSame(word_names::PI_ID, $phr_id, $test_name);

        $test_name = 'a second phrase replaces the phrase of the link';
        $frm_lnk->set_phrase(WebPhraseFixture::word_phrase(word_names::ZH_ID, word_names::ZH));
        $phr_id = $frm_lnk->phrase()->id();
        $this->assertSame(word_names::ZH_ID, $phr_id, $test_name);
    }

    public function test_link_type(): void
    {
        $test_name = 'the link type of a formula link is the type of its predicate in the type cache';
        $msg = new user_message();
        $frm_lnk = new formula_link();
        $frm_lnk->api_mapper([json_fields::PREDICATE_ID => formula_link_types::DEFAULT_ID], $msg);
        $lnk_typ_code_id = $frm_lnk->link_type()->code_id;
        $this->assertSame(formula_link_types::DEFAULT, $lnk_typ_code_id, $test_name);

        $test_name = 'a formula link without predicate has no link type';
        $frm_lnk = new formula_link();
        $lnk_typ = $frm_lnk->link_type();
        $this->assertNull($lnk_typ, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the excluded field of a formula link is posted as the excluded url var';
        $frm_lnk = new formula_link();
        $fld_map = $frm_lnk->db_fld_to_url();
        $excluded_var = $fld_map[fields::FLD_EXCLUDED];
        $this->assertSame(url_var::EXCLUDED, $excluded_var, $test_name);

        $test_name = 'the linked formula is the key of a formula link and no editable field';
        $fld_map = $frm_lnk->db_fld_to_url();
        $this->assertArrayNotHasKey(formula_fields::FLD_ID, $fld_map, $test_name);
    }

    /**
     * @param int $id the database id of the formula
     * @param string $name the name of the formula
     * @return formula the formula with its id and name, as the api sends it
     */
    private function formula_of(int $id, string $name): formula
    {
        $frm = new formula();
        $frm->set_id($id);
        $frm->set_name($name);
        return $frm;
    }

    /**
     * @return formula_link the link of the formula that scales minutes to seconds to the word pi
     */
    private function scale_to_sec_to_pi(): formula_link
    {
        $frm_lnk = new formula_link();
        $frm_lnk->set_formula($this->formula_of(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC));
        $frm_lnk->set_phrase(WebPhraseFixture::word_phrase(word_names::PI_ID, word_names::PI));
        return $frm_lnk;
    }

    /**
     * @param user_message $msg to report a formula that is added twice
     * @return formula_list the formula that scales minutes to seconds and the increase, which is the default formula
     */
    private function scale_and_increase(user_message $msg): formula_list
    {
        $frm_lst = new formula_list();
        $frm_lst->add($this->formula_of(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC), $msg);
        $frm_lst->add($this->formula_of(formula_names::INCREASE_ID, formula_names::INCREASE), $msg);
        return $frm_lst;
    }

    /**
     * a writer of the system log that is busy, because writing the log needs the db consts of env.php,
     * so that a logged error is only counted
     * @return object the system object with only the vars that log_err reads and writes
     */
    private function busy_log_writer(): object
    {
        return (object)[
            'log_writing' => true,
            'log_dropped' => 0,
            'echo_errors' => false,
            'errors' => 0,
            'error_texts' => [],
            'error_links' => [],
        ];
    }

    /**
     * @return type_lists the type cache with the default formula link type
     */
    private function link_type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose code id the assert of the link type reads
        $typ_lst = new type_lists();
        $typ_lst->set_formula_link_types([WebSmallFixture::type_json(
            formula_link_types::DEFAULT_ID, formula_link_types::DEFAULT, formula_link_types::DEFAULT_NAME)], $msg);
        return $typ_lst;
    }
}
