<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the comparison by the unique keys of the backend objects, tested once per class that declares the function
 */
final class CfgSameAndSimilarTest extends TestCase
{
    // two database ids of rows e.g. of formula elements, which no const class has
    private const int ROW_ID = 1;
    private const int ROW_OTHER_ID = 2;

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

    public function test_is_same_combined(): void
    {
        $test_name = 'the term of the same word is the same';
        $trm = $this->word_math()->term();
        $trm_other = $this->word_math()->term();
        $this->assertTrue($trm->is_same($trm_other), $test_name);

        $test_name = 'the term of another word is not the same';
        $trm_other = $this->word_pi()->term();
        $this->assertFalse($trm->is_same($trm_other), $test_name);

        $test_name = 'the phrase of the same word is the same';
        $phr = $this->word_math()->phrase();
        $phr_other = $this->word_math()->phrase();
        $this->assertTrue($phr->is_same($phr_other), $test_name);

        $test_name = 'the phrase of another word is not the same';
        $phr_other = $this->word_pi()->phrase();
        $this->assertFalse($phr->is_same($phr_other), $test_name);
    }

    public function test_is_same_link(): void
    {
        $test_name = 'a triple with the same link, name and code id is the same';
        $usr = CfgSandboxFixture::user();
        $trp = CfgSandboxFixture::triple($usr);
        $trp_other = CfgSandboxFixture::triple($usr);
        $this->assertTrue($trp->is_same($trp_other), $test_name);

        $test_name = 'a triple with another given name is not the same';
        $trp_other->set_name(triple_names::MATH_CONST_GIVEN);
        $this->assertFalse($trp->is_same($trp_other), $test_name);

        $test_name = 'a triple is not the same as a word with the same name';
        $wrd = CfgSandboxFixture::word($usr, triple_names::MATH_CONST_ID, triple_names::MATH_CONST);
        $this->assertFalse($trp->is_same($wrd), $test_name);

        $test_name = 'a link of the same views is the same';
        $mrl = CfgSandboxFixture::view_relation($usr);
        $mrl_new = CfgSandboxFixture::view_relation($usr);
        $this->assertTrue($mrl->is_same($mrl_new), $test_name);

        $test_name = 'a link without views is not the same';
        $mrl_new = new view_relation($usr);
        $this->assertFalse($mrl->is_same($mrl_new), $test_name);
    }

    public function test_is_same_named(): void
    {
        $test_name = 'the same word is the same';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $wrd = $this->word_math();
        $wrd_other = $this->word_math();
        $this->assertTrue($wrd->is_same($wrd_other), $test_name);

        $test_name = 'a formula link word is not the same as a normal word with the same name';
        $wrd_frm = $this->word_formula_link($msg);
        $wrd_other = $this->word_named(formula_names::INCREASE);
        $this->assertFalse($wrd_frm->is_same($wrd_other), $test_name);

        $test_name = 'a view with the same id and name is the same';
        $msk = CfgSandboxFixture::view($usr, views::WORD_ID, views::WORD_NAME);
        $msk_db = CfgSandboxFixture::view($usr, views::WORD_ID, views::WORD_NAME);
        $this->assertTrue($msk->is_same($msk_db), $test_name);

        $test_name = 'a view with another name is not the same';
        $msk_db = CfgSandboxFixture::view($usr, views::WORD_ID, views::TABLE_NAME);
        $this->assertFalse($msk->is_same($msk_db), $test_name);

        $test_name = 'a view with a code id is the same as the view without code id';
        $msk->set_code_id_db(views::WORD);
        $msk_db = CfgSandboxFixture::view($usr, views::WORD_ID, views::WORD_NAME);
        $this->assertTrue($msk->is_same($msk_db), $test_name);

        $test_name = 'a view with another code id is not the same';
        $msk_db->set_code_id_db(views::TABLE);
        $this->assertFalse($msk->is_same($msk_db), $test_name);

        $test_name = 'a formula is the same as its formula link word';
        $frm = $this->formula_increase();
        $wrd_frm = $this->word_formula_link($msg);
        $this->assertTrue($frm->is_same($wrd_frm), $test_name);

        $test_name = 'a formula is not the same as a normal word with the same name';
        $wrd_other = $this->word_named(formula_names::INCREASE);
        $this->assertFalse($frm->is_same($wrd_other), $test_name);
    }

    public function test_is_same_type_user_group(): void
    {
        $test_name = 'a type with the same code id and name is the same';
        $typ = new type_object(phrase_types::NORMAL, phrase_types::NORMAL_NAME, null, phrase_types::NORMAL_ID);
        $typ_obj = new type_object(phrase_types::NORMAL, phrase_types::NORMAL_NAME, null, phrase_types::NORMAL_ID);
        $this->assertTrue($typ->is_same($typ_obj), $test_name);

        $test_name = 'a type with another code id is not the same';
        $typ_obj = new type_object(phrase_types::TIME, phrase_types::NORMAL_NAME, null, phrase_types::NORMAL_ID);
        $this->assertFalse($typ->is_same($typ_obj), $test_name);

        $test_name = 'a copy of a saved user is the same';
        $usr = CfgSandboxFixture::user();
        // the creation time of a saved user, because an unsaved user gets it only for the save
        $usr->created = new DateTime();
        $msg = new user_message($usr);
        $usr_chk = clone $usr;
        $this->assertTrue($usr->is_same($usr_chk, $msg), $test_name);

        $test_name = 'a user with another email is not the same';
        $usr_chk->email = users::SYSTEM_TEST_PARTNER_EMAIL;
        $this->assertFalse($usr->is_same($usr_chk, $msg), $test_name);

        $test_name = 'a group of the same phrases is the same';
        $grp = CfgSandboxFixture::group($usr, [words::MATH_ID]);
        $grp_chk = CfgSandboxFixture::group($usr, [words::MATH_ID]);
        $this->assertTrue($grp->is_same($grp_chk), $test_name);

        $test_name = 'a group of other phrases is not the same';
        $grp_chk = CfgSandboxFixture::group($usr, [word_names::PI_ID]);
        $this->assertFalse($grp->is_same($grp_chk), $test_name);
    }

    public function test_is_similar(): void
    {
        $test_name = 'the term of a word is similar to the term of a formula with the same name';
        $trm = $this->word_named(formula_names::INCREASE)->term();
        $trm_other = $this->formula_increase()->term();
        $this->assertTrue($trm->is_similar($trm_other), $test_name);

        $test_name = 'the term of a word is not similar to the term of a verb with another name';
        $trm = $this->word_math()->term();
        $trm_other = $this->verb_is()->term();
        $this->assertFalse($trm->is_similar($trm_other), $test_name);

        $test_name = 'the phrase of the same word is similar';
        $phr = $this->word_math()->phrase();
        $phr_other = $this->word_math()->phrase();
        $this->assertTrue($phr->is_similar($phr_other), $test_name);

        $test_name = 'the phrase of a word is not similar to the phrase of a triple with another name';
        $usr = CfgSandboxFixture::user();
        $phr_other = CfgSandboxFixture::triple($usr)->phrase();
        $this->assertFalse($phr->is_similar($phr_other), $test_name);

        $test_name = 'a type with the same name is similar';
        $typ = new type_object(phrase_types::NORMAL, phrase_types::NORMAL_NAME, null, phrase_types::NORMAL_ID);
        $typ_obj = new type_object(phrase_types::TIME, phrase_types::NORMAL_NAME, null, phrase_types::TIME_ID);
        $this->assertTrue($typ->is_similar($typ_obj), $test_name);

        $test_name = 'a type with another name and code id is not similar';
        $typ_obj = new type_object(phrase_types::TIME, phrase_types::TIME_NAME, null, phrase_types::TIME_ID);
        $this->assertFalse($typ->is_similar($typ_obj), $test_name);

        $test_name = 'a triple with the same name is similar';
        $trp = CfgSandboxFixture::triple($usr);
        $trp_other = CfgSandboxFixture::triple($usr);
        $this->assertTrue($trp->is_similar($trp_other), $test_name);

        $test_name = 'a link of the same views is similar';
        $mrl = CfgSandboxFixture::view_relation($usr);
        $mrl_new = CfgSandboxFixture::view_relation($usr);
        $this->assertTrue($mrl->is_similar($mrl_new), $test_name);

        $test_name = 'a link without views is not similar to a link of views';
        $mrl_new = new view_relation($usr);
        $this->assertFalse($mrl_new->is_similar($mrl), $test_name);
    }

    public function test_is_similar_by_key(): void
    {
        $test_name = 'a copy of a user is similar';
        $usr = CfgSandboxFixture::user();
        $usr_chk = clone $usr;
        $this->assertTrue($usr->is_similar($usr_chk), $test_name);

        $test_name = 'a user with another name is not similar';
        $usr_chk->name = users::SYSTEM_TEST_PARTNER_NAME;
        $this->assertFalse($usr->is_similar($usr_chk), $test_name);

        $test_name = 'no object is not similar to a value';
        $val = new value($usr);
        $this->assertFalse($val->is_similar(null), $test_name);

        $test_name = 'a value is not similar to a word, because a value is no term';
        $wrd = $this->word_math();
        $this->assertFalse($val->is_similar($wrd), $test_name);

        $test_name = 'a view with the same code id is similar even with another name';
        $msk = CfgSandboxFixture::view($usr, views::WORD_ID, views::WORD_NAME);
        $msk->set_code_id_db(views::WORD);
        $msk_db = CfgSandboxFixture::view($usr, views::TABLE_ID, views::TABLE_NAME);
        $msk_db->set_code_id_db(views::WORD);
        $this->assertTrue($msk->is_similar($msk_db), $test_name);

        $test_name = 'a view with another name and code id is not similar';
        $msk_db->set_code_id_db(views::TABLE);
        $this->assertFalse($msk->is_similar($msk_db), $test_name);

        $test_name = 'a word is similar to a formula with the same name';
        $wrd = $this->word_named(formula_names::INCREASE);
        $frm = $this->formula_increase();
        $this->assertTrue($wrd->is_similar($frm), $test_name);

        $test_name = 'a word is not similar to a source with the same name, because a source is no term';
        $wrd = $this->word_named(sources::IPCC_AR6_SYNTHESIS);
        $src = new source($usr);
        $src->set_name(sources::IPCC_AR6_SYNTHESIS);
        $this->assertFalse($wrd->is_similar($src), $test_name);
    }

    public function test_is_same_std(): void
    {
        $test_name = 'an element without id can become any element';
        $elm = $this->element_with_id(0);
        $elm_map = $this->element_with_id(self::ROW_ID);
        $this->assertTrue($elm->is_same_std($elm_map), $test_name);

        $test_name = 'an element with another id is not the same';
        $elm = $this->element_with_id(self::ROW_OTHER_ID);
        $this->assertFalse($elm->is_same_std($elm_map), $test_name);

        $test_name = 'a sandbox object with the same id is the same';
        $sbx = $this->sandbox_with_id(self::ROW_ID);
        $sbx_chk = $this->sandbox_with_id(self::ROW_ID);
        $this->assertTrue($sbx->is_same_std($sbx_chk), $test_name);

        $test_name = 'a sandbox object with another id is not the same';
        $sbx_chk = $this->sandbox_with_id(self::ROW_OTHER_ID);
        $this->assertFalse($sbx->is_same_std($sbx_chk), $test_name);

        $test_name = 'a word with the same id and name is the same';
        $wrd = $this->word_math();
        $wrd_other = $this->word_math();
        $this->assertTrue($wrd->is_same_std($wrd_other), $test_name);

        $test_name = 'a word without id but with another name is not the same';
        $wrd_new = $this->word_named(word_names::PI);
        $this->assertFalse($wrd_new->is_same_std($wrd), $test_name);

        $test_name = 'a word with another id is not the same';
        $wrd_other = $this->word_pi();
        $this->assertFalse($wrd->is_same_std($wrd_other), $test_name);

        $test_name = 'a link of the same views is the same link';
        $usr = CfgSandboxFixture::user();
        $mrl = CfgSandboxFixture::view_relation($usr);
        $mrl_new = CfgSandboxFixture::view_relation($usr);
        $this->assertTrue($mrl->is_same_std($mrl_new), $test_name);

        $test_name = 'a link to another child view is not the same link';
        $mrl_new = $this->view_relation_of(views::WORD_ID, views::START_ID);
        $this->assertFalse($mrl->is_same_std($mrl_new), $test_name);

        $test_name = 'a link from another parent view is not the same link';
        $mrl_new = $this->view_relation_of(views::START_ID, views::TABLE_ID);
        $this->assertFalse($mrl->is_same_std($mrl_new), $test_name);
    }

    public function test_is_similar_std(): void
    {
        $test_name = 'a sandbox object without a name has no similar unique key';
        $sbx = $this->sandbox_with_id(self::ROW_ID);
        $sbx_chk = $this->sandbox_with_id(self::ROW_ID);
        $this->assertFalse($sbx->is_similar_std($sbx_chk), $test_name);
    }

    public function test_no_non_id_diff(): void
    {
        $test_name = 'a verb with the same fields has no difference to save';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $vrb = $this->verb_is();
        $vrb_is = $this->verb_is();
        $this->assertTrue($vrb->no_non_id_diff($vrb_is, $msg), $test_name);

        $test_name = 'a verb with another description has a difference to save';
        $vrb_is->set_description(verbs::IS_COM);
        $this->assertFalse($vrb->no_non_id_diff($vrb_is, $msg), $test_name);

        $test_name = 'a user with the same fields has no difference to save';
        $usr_chk = CfgSandboxFixture::user();
        $this->assertTrue($usr->no_non_id_diff($usr_chk, $msg), $test_name);

        $test_name = 'a user with another email has a difference to save';
        $usr_chk->email = users::SYSTEM_TEST_PARTNER_EMAIL;
        $this->assertFalse($usr->no_non_id_diff($usr_chk, $msg), $test_name);

        $test_name = 'a word with the same fields has no difference to save';
        $wrd = $this->word_math();
        $wrd_db = $this->word_math();
        $this->assertTrue($wrd->no_non_id_diff($wrd_db, $msg), $test_name);

        $test_name = 'a word with another description has a difference to save';
        $wrd_db->set_description(words::MATH_COM);
        $this->assertFalse($wrd->no_non_id_diff($wrd_db, $msg), $test_name);
    }

    /**
     * @return word the word mathematics of the system test user
     */
    private function word_math(): word
    {
        return CfgSandboxFixture::word(CfgSandboxFixture::user(), words::MATH_ID, words::MATH);
    }

    /**
     * @return word the word pi of the system test user
     */
    private function word_pi(): word
    {
        return CfgSandboxFixture::word(CfgSandboxFixture::user(), word_names::PI_ID, word_names::PI);
    }

    /**
     * @param string $name the name of the word that has not yet been added to the database
     * @return word a word without id and type
     */
    private function word_named(string $name): word
    {
        $wrd = new word(CfgSandboxFixture::user());
        $wrd->set_name($name);
        return $wrd;
    }

    /**
     * @param user_message $msg to collect the problems of setting the phrase type
     * @return word the word of the formula increase with the formula link phrase type
     */
    private function word_formula_link(user_message $msg): word
    {
        $wrd = $this->word_named(formula_names::INCREASE);
        $wrd->set_type(phrase_types::FORMULA_LINK, $msg);
        return $wrd;
    }

    /**
     * @return formula the formula increase that has not yet been added to the database
     */
    private function formula_increase(): formula
    {
        $frm = new formula(CfgSandboxFixture::user());
        $frm->set_name(formula_names::INCREASE);
        return $frm;
    }

    /**
     * @return verb the verb "is a"
     */
    private function verb_is(): verb
    {
        return new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
    }

    /**
     * @param int $id the database id of the element
     * @return element a formula element of the system test user
     */
    private function element_with_id(int $id): element
    {
        $elm = new element(CfgSandboxFixture::user());
        $elm->id = $id;
        return $elm;
    }

    /**
     * @param int $id the database id of the object
     * @return sandbox an object of the base class, because each child class overwrites the base function
     */
    private function sandbox_with_id(int $id): sandbox
    {
        $sbx = new class(CfgSandboxFixture::user()) extends sandbox {
        };
        $sbx->id = $id;
        return $sbx;
    }

    /**
     * @param int $parent_id the id of the parent view
     * @param int $child_id the id of the child view
     * @return view_relation the relation of two views without names
     */
    private function view_relation_of(int $parent_id, int $child_id): view_relation
    {
        $usr = CfgSandboxFixture::user();
        $mrl = new view_relation($usr);
        $mrl->set_fob(CfgSandboxFixture::view($usr, $parent_id, ''));
        $mrl->set_tob(CfgSandboxFixture::view($usr, $child_id, ''));
        return $mrl;
    }

}
