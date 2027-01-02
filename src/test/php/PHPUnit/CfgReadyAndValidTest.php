<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * whether a backend object may be held in a list, has been written, has a changed unique key or is unique,
 * tested once per class that declares the function
 */
final class CfgReadyAndValidTest extends TestCase
{

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_can_be_ready(): void
    {
        $test_name = 'a triple of two phrases with id can be held in a list';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $trp = CfgSandboxFixture::triple($usr);
        $this->assertTrue($trp->can_be_ready($msg), $test_name);

        $test_name = 'a triple without to phrase cannot be held in a list and the missing phrase name is reported';
        $msg = new user_message($usr);
        $trp_missing = $this->triple_without_to();
        $is_ready = $trp_missing->can_be_ready($msg);
        $this->assertFalse($is_ready, $test_name);
        $this->assertContains(msg_id::TRIPLE_PHRASE_TO_NAME_MISSING, $msg->msg_id_lst, $test_name);

        $test_name = 'a link of two views with id can be held in a list';
        $msg = new user_message($usr);
        $mrl = CfgSandboxFixture::view_relation($usr);
        $this->assertTrue($mrl->can_be_ready($msg), $test_name);

        $test_name = 'a link without views cannot be held in a list and the missing view is reported';
        $msg = new user_message($usr);
        $mrl = new view_relation($usr);
        $is_ready = $mrl->can_be_ready($msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ready, $test_name);
        $this->assertSame(msg_id::FROM_MISSING, $err_id, $test_name);

        $test_name = 'a word with a name can be held in a list';
        $msg = new user_message($usr);
        $wrd = $this->word_named(words::MATH);
        $this->assertTrue($wrd->can_be_ready($msg), $test_name);

        $test_name = 'a word without id and name cannot be held in a list and the missing name is reported';
        $msg = new user_message($usr);
        $wrd = new word($usr);
        $is_ready = $wrd->can_be_ready($msg);
        $err_id = $msg->msg_id_lst[0];
        $this->assertFalse($is_ready, $test_name);
        $this->assertSame(msg_id::ID_AND_NAME_MISSING, $err_id, $test_name);
    }

    public function test_can_be_ready_without_link(): void
    {
        $test_name = 'a formula with an expression can be held in a list';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $frm = $this->formula_scale();
        $frm->ref_text = formula_names::SCALE_TO_SEC_EXP_REF;
        $this->assertTrue($frm->can_be_ready($msg), $test_name);

        $test_name = 'a formula without expression cannot be held in a list and the missing expression is reported';
        $msg = new user_message($usr);
        $frm = $this->formula_scale();
        $is_ready = $frm->can_be_ready($msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ready, $test_name);
        $this->assertSame(msg_id::FORMULA_EXPRESSION_MISSING, $err_id, $test_name);

        $test_name = 'a verb with id can be held in a list';
        $msg = new user_message($usr);
        $vrb = $this->verb_is();
        $this->assertTrue($vrb->can_be_ready($msg), $test_name);

        $test_name = 'a verb without id and name cannot be held in a list and the missing name is reported';
        $msg = new user_message($usr);
        $vrb = new verb();
        $is_ready = $vrb->can_be_ready($msg);
        $err_id = $msg->msg_id_lst[0];
        $this->assertFalse($is_ready, $test_name);
        $this->assertSame(msg_id::ID_AND_NAME_MISSING, $err_id, $test_name);
    }

    public function test_is_valid(): void
    {
        $test_name = 'a verb with id and name has been added to the database';
        $vrb = $this->verb_is();
        $this->assertTrue($vrb->is_valid(), $test_name);

        $test_name = 'a verb without id has not been added to the database';
        $vrb = new verb(0, verbs::IS_NAME);
        $this->assertFalse($vrb->is_valid(), $test_name);

        $test_name = 'a formula with id, name and expression has been added to the database';
        $frm = $this->formula_scale();
        $frm->ref_text = formula_names::SCALE_TO_SEC_EXP_REF;
        $this->assertTrue($frm->is_valid(), $test_name);

        $test_name = 'a formula without expression is not valid';
        $frm = $this->formula_scale();
        $this->assertFalse($frm->is_valid(), $test_name);

        $test_name = 'the id of a group of a phrase is a valid group id';
        $grp_id = new group_id();
        $id = $grp_id->get_id_by_ids([words::MATH_ID]);
        $this->assertTrue($grp_id->is_valid($id), $test_name);

        $test_name = 'the id zero is no valid group id';
        $this->assertFalse($grp_id->is_valid(0), $test_name);
    }

    public function test_check(): void
    {
        $test_name = 'a triple of two phrases with id is fine';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $trp = CfgSandboxFixture::triple($usr);
        $this->assertTrue($trp->check($msg), $test_name);

        $test_name = 'a triple whose to phrase has neither id nor name is reported';
        $msg = new user_message($usr);
        $trp_missing = $this->triple_without_to();
        $is_ok = $trp_missing->check($msg);
        $err_id = $msg->msg_id_lst[0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::TRIPLE_PHRASE_TO_NAME_MISSING, $err_id, $test_name);

        $test_name = 'a verb with id is fine';
        $msg = new user_message($usr);
        $vrb = $this->verb_is();
        $this->assertTrue($vrb->check($msg), $test_name);

        $test_name = 'a verb without id whose name is not a verb is reported';
        $msg = new user_message($usr);
        $vrb = new verb(0, word_names::PI);
        $is_ok = $vrb->check($msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::VERB_MISSING, $err_id, $test_name);

        $test_name = 'a type is fine';
        $msg = new user_message($usr);
        $typ = $this->type_normal();
        $this->assertTrue($typ->check($msg), $test_name);

        $test_name = 'the check of a type does not hide an earlier problem';
        $msg = new user_message($usr);
        $msg->add_id(msg_id::ID_AND_NAME_MISSING);
        $this->assertFalse($typ->check($msg), $test_name);
    }

    public function test_is_key_updated(): void
    {
        $test_name = 'a triple with another given name has an updated key';
        $usr = CfgSandboxFixture::user();
        $trp = CfgSandboxFixture::triple($usr);
        $trp_db = CfgSandboxFixture::triple($usr);
        $trp->set_name(triple_names::MATH_CONST_GIVEN);
        $this->assertTrue($trp->is_key_updated($trp_db), $test_name);

        $test_name = 'a triple with another from phrase has an updated key';
        $trp = CfgSandboxFixture::triple($usr);
        $trp->set_from(CfgSandboxFixture::word($usr, word_names::PI_ID, word_names::PI)->phrase());
        $this->assertTrue($trp->is_key_updated($trp_db), $test_name);

        $test_name = 'a triple with the same link and name has no updated key';
        $trp = CfgSandboxFixture::triple($usr);
        $this->assertFalse($trp->is_key_updated($trp_db), $test_name);

        $test_name = 'a link to another child view has an updated key';
        $mrl = CfgSandboxFixture::view_relation($usr);
        $mrl_new = CfgSandboxFixture::view_relation($usr);
        $mrl->set_tob(CfgSandboxFixture::view($usr, views::START_ID, views::START_NAME));
        $this->assertTrue($mrl->is_key_updated($mrl_new), $test_name);

        $test_name = 'a link of the same views has no updated key';
        $mrl = CfgSandboxFixture::view_relation($usr);
        $this->assertFalse($mrl->is_key_updated($mrl_new), $test_name);

        $test_name = 'a component link at another position has an updated key';
        $cmp_lnk = $this->component_link_at(1);
        $lnk_new = $this->component_link_at(0);
        $this->assertTrue($cmp_lnk->is_key_updated($lnk_new), $test_name);

        $test_name = 'a component link at the same position has no updated key';
        $lnk_new = $this->component_link_at(1);
        $this->assertFalse($cmp_lnk->is_key_updated($lnk_new), $test_name);
    }

    public function test_is_key_updated_of_named(): void
    {
        $test_name = 'a renamed word has an updated key';
        $wrd = $this->word_math();
        $wrd_db = CfgSandboxFixture::word(CfgSandboxFixture::user(), words::MATH_ID, word_names::PI);
        $this->assertTrue($wrd->is_key_updated($wrd_db), $test_name);

        $test_name = 'a word with the same name has no updated key';
        $wrd_db = $this->word_math();
        $this->assertFalse($wrd->is_key_updated($wrd_db), $test_name);

        $test_name = 'a type with another code id has an updated key';
        $typ = $this->type_normal();
        $typ_obj = new type_object(phrase_types::TIME, phrase_types::NORMAL_NAME, null, phrase_types::NORMAL_ID);
        $this->assertTrue($typ->is_key_updated($typ_obj), $test_name);

        $test_name = 'a type with the same code id and name has no updated key';
        $typ_obj = $this->type_normal();
        $this->assertFalse($typ->is_key_updated($typ_obj), $test_name);

        $test_name = 'a user with another id has an updated key';
        $usr = CfgSandboxFixture::user();
        $usr_chk = CfgSandboxFixture::user_dev();
        $this->assertTrue($usr->is_key_updated($usr_chk), $test_name);

        $test_name = 'a user with the same id has no updated key';
        $usr_chk = CfgSandboxFixture::user();
        $this->assertFalse($usr->is_key_updated($usr_chk), $test_name);
    }

    public function test_is_id_key_updated(): void
    {
        $test_name = 'a user with another id has an updated id key';
        $usr = CfgSandboxFixture::user();
        $usr_chk = CfgSandboxFixture::user_dev();
        $this->assertTrue($usr->is_id_key_updated($usr_chk), $test_name);

        $test_name = 'a user with the same id has no updated id key';
        $usr_chk = CfgSandboxFixture::user();
        $this->assertFalse($usr->is_id_key_updated($usr_chk), $test_name);

        $test_name = 'a renamed word has no updated id key, because a rename never identifies the database row';
        $wrd = $this->word_math();
        $wrd_db = CfgSandboxFixture::word($usr, words::MATH_ID, word_names::PI);
        $this->assertFalse($wrd->is_id_key_updated($wrd_db), $test_name);

        $test_name = 'a word with another id has no updated id key';
        $wrd_db = CfgSandboxFixture::word($usr, word_names::PI_ID, words::MATH);
        $this->assertFalse($wrd->is_id_key_updated($wrd_db), $test_name);
    }

    public function test_is_unique(): void
    {
        $test_name = 'a link of two views with id is unique';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $this->assertTrue($mrl->is_unique(), $test_name);

        $test_name = 'a link without id and views is not unique';
        $mrl = new view_relation(CfgSandboxFixture::user());
        $this->assertFalse($mrl->is_unique(), $test_name);
    }

    public function test_name_or_null(): void
    {
        $test_name = 'a link has no name and names the class without it';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $txt = $mrl->name_or_null();
        $this->assertStringContainsString(view_relation::class, $txt, $test_name);
    }

    public function test_name_or_null_logged(): void
    {
        $test_name = 'the missing name of a link is logged as an error';
        global $sys;
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $mrl->name_or_null();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    /**
     * @return word the word mathematics of the system test user
     */
    private function word_math(): word
    {
        return CfgSandboxFixture::word(CfgSandboxFixture::user(), words::MATH_ID, words::MATH);
    }

    /**
     * @param string $name the name of the word that has not yet been added to the database
     * @return word a word without id
     */
    private function word_named(string $name): word
    {
        $wrd = new word(CfgSandboxFixture::user());
        $wrd->set_name($name);
        return $wrd;
    }

    /**
     * @return triple "constant" (from) "is part of" (verb) with the empty to phrase of a new triple
     */
    private function triple_without_to(): triple
    {
        $usr = CfgSandboxFixture::user();
        $trp_missing = new triple($usr);
        $trp_missing->set_from(CfgSandboxFixture::word($usr, word_names::CONST_ID, word_names::CONST_NAME)->phrase());
        $trp_missing->set_verb(new verb(verbs::PART_ID, verbs::PART_NAME, verbs::PART));
        return $trp_missing;
    }

    /**
     * @return verb the verb "is a"
     */
    private function verb_is(): verb
    {
        return new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
    }

    /**
     * @return formula the formula to scale minutes to seconds with id and name but without expression
     */
    private function formula_scale(): formula
    {
        $frm = new formula(CfgSandboxFixture::user());
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        return $frm;
    }

    /**
     * @return type_object the standard phrase type as a plain type object
     */
    private function type_normal(): type_object
    {
        return new type_object(phrase_types::NORMAL, phrase_types::NORMAL_NAME, null, phrase_types::NORMAL_ID);
    }

    /**
     * @param int $pos the order number of the component within the view
     * @return component_link the link of the word component to the word view at the given position
     */
    private function component_link_at(int $pos): component_link
    {
        $usr = CfgSandboxFixture::user();
        $cmp = new component($usr);
        $cmp->set(components::WORD_ID, components::WORD_NAME);
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_view(CfgSandboxFixture::view($usr, views::WORD_ID, views::WORD_NAME));
        $cmp_lnk->set_component($cmp);
        $cmp_lnk->order_nbr = $pos;
        return $cmp_lnk;
    }

}
