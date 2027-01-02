<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;

final class WebVerbTest extends TestCase
{
    // the ids of view_types.csv, for which view_types has only the code id
    private const int VIEW_TYPE_WORD_ID = 11;
    private const int VIEW_TYPE_VERB_ID = 12;

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_get_plural(): void
    {
        $test_name = 'the plural of a verb is the plural that the api sends';
        $msg = new user_message();
        $vrb = $this->measure_verb($msg);
        $plural = $vrb->get_plural();
        $this->assertSame(verbs::MEASURE_PLURAL, $plural, $test_name);

        $test_name = 'a verb without plural has no plural';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $plural = $vrb->get_plural();
        $this->assertNull($plural, $test_name);
    }

    public function test_reverse(): void
    {
        $test_name = 'the reverse of a verb is the reverse that the api sends';
        $msg = new user_message();
        $vrb = $this->measure_verb($msg);
        $reverse = $vrb->reverse();
        $this->assertSame(verbs::MEASURE_REVERSE, $reverse, $test_name);

        $test_name = 'a verb without reverse has no reverse';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $reverse = $vrb->reverse();
        $this->assertNull($reverse, $test_name);
    }

    public function test_plural_reverse(): void
    {
        $test_name = 'the plural of the reverse is the reverse plural that the api sends';
        $msg = new user_message();
        $vrb = $this->measure_verb($msg);
        $rev_plural = $vrb->plural_reverse();
        $this->assertSame(verbs::MEASURE_REV_PLURAL, $rev_plural, $test_name);

        $test_name = 'a verb without reverse plural has no plural of the reverse';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $rev_plural = $vrb->plural_reverse();
        $this->assertNull($rev_plural, $test_name);
    }

    public function test_formula_name(): void
    {
        $test_name = 'the formula name of a verb is the name for formulas that the api sends';
        $msg = new user_message();
        $vrb = $this->measure_verb($msg);
        $frm_name = $vrb->formula_name();
        $this->assertSame(verbs::MEASURE_NAME_FORMULA, $frm_name, $test_name);

        $test_name = 'a verb without name for formulas has no formula name';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $frm_name = $vrb->formula_name();
        $this->assertNull($frm_name, $test_name);
    }

    public function test_impact(): void
    {
        $test_name = 'the impact of a verb is the impact that the api sends';
        $msg = new user_message();
        $vrb = $this->measure_verb($msg);
        $impact = $vrb->impact();
        $this->assertSame(impacts::HIGH, $impact, $test_name);

        $test_name = 'a verb without impact has the impact zero';
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $impact = $vrb->impact();
        $this->assertSame(0.0, $impact, $test_name);
    }

    public function test_get_code_id(): void
    {
        $test_name = 'the code id of a verb is the code id that the api sends';
        $msg = new user_message();
        $vrb = $this->measure_verb($msg);
        $code_id = $vrb->get_code_id();
        $this->assertSame(verbs::MEASURE, $code_id, $test_name);

        $test_name = 'a new verb has no code id';
        $vrb = new verb();
        $code_id = $vrb->get_code_id();
        $this->assertNull($code_id, $test_name);
    }

    public function test_set_code_id(): void
    {
        $test_name = 'the code id that is set is the code id of the verb';
        $vrb = new verb();
        $vrb->set_code_id(verbs::MEASURE);
        $code_id = $vrb->get_code_id();
        $this->assertSame(verbs::MEASURE, $code_id, $test_name);

        $test_name = 'an empty code id replaces the code id of the verb';
        $vrb->set_code_id('');
        $code_id = $vrb->get_code_id();
        $this->assertSame('', $code_id, $test_name);
    }

    public function test_view_selector(): void
    {
        $test_name = 'the view selector of a verb offers the views for verbs';
        global $mtr;
        global $ui_sys;
        $mtr = new Translator();
        $msg = new user_message();
        $ui_sys = (object)['typ_lst_cache' => $this->view_type_cache($msg)];
        $msk_lst = $this->verb_and_word_views($msg);
        $vrb = WebPhraseFixture::named_verb(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $sel_html = $vrb->view_selector(views::VERB_EDIT, $msk_lst, $msg);
        $this->assertStringContainsString(views::VERB_NAME, $sel_html, $test_name);

        $test_name = 'the view selector of a verb does not offer the views for words';
        $sel_html = $vrb->view_selector(views::VERB_EDIT, $msk_lst, $msg);
        $this->assertStringNotContainsString(views::WORD_NAME, $sel_html, $test_name);
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return verb the verb "is measure type for" with all its names and an impact, as the api sends it
     */
    private function measure_verb(user_message $msg): verb
    {
        $vrb = new verb();
        $vrb->api_mapper([
            json_fields::ID => verbs::MEASURE_ID,
            json_fields::NAME => verbs::MEASURE_NAME,
            json_fields::CODE_ID => verbs::MEASURE,
            json_fields::PLURAL => verbs::MEASURE_PLURAL,
            json_fields::REVERSE => verbs::MEASURE_REVERSE,
            json_fields::REV_PLURAL => verbs::MEASURE_REV_PLURAL,
            json_fields::NAME_IN_FORMULA => verbs::MEASURE_NAME_FORMULA,
            json_fields::IMPACT => impacts::HIGH,
        ], $msg);
        return $vrb;
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return type_lists the type cache with the view types of verbs and words
     */
    private function view_type_cache(user_message $msg): type_lists
    {
        $typ_lst = new type_lists();
        // the code id as the name of the view types, which have no name const
        $typ_lst->set_view_types([
            WebSmallFixture::type_json(self::VIEW_TYPE_VERB_ID, view_types::VERB, view_types::VERB),
            WebSmallFixture::type_json(self::VIEW_TYPE_WORD_ID, view_types::WORD, view_types::WORD),
        ], $msg);
        return $typ_lst;
    }

    /**
     * @param user_message $msg to collect the problems of the api mapping
     * @return view_list the view for verbs and the word view
     */
    private function verb_and_word_views(user_message $msg): view_list
    {
        $msk_lst = new view_list();
        $msk_lst->add($this->view(views::VERB_ID, views::VERB_NAME, self::VIEW_TYPE_VERB_ID), $msg);
        $msk_lst->add($this->view(views::WORD_ID, views::WORD_NAME, self::VIEW_TYPE_WORD_ID), $msg);
        return $msk_lst;
    }

    /**
     * @param int $id the id of the view
     * @param string $name the name of the view
     * @param int $type_id the id of the view type
     * @return view the view with the id, the name and the type
     */
    private function view(int $id, string $name, int $type_id): view
    {
        $msk = new view();
        $msk->set_id($id);
        $msk->set_name($name);
        $msk->set_type_id($type_id);
        return $msk;
    }
}
