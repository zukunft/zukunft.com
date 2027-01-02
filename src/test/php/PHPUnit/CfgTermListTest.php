<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgTermListTest extends TestCase
{
    // the term id of the word Zurich, because the term id of a word is twice the word id minus one
    private const int ZH_TERM_ID = 589;
    // the term id of Zurich as the sql compatible text of the term ids
    private const string ZH_TERM_ID_TXT = '589';

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        $sys = CfgListFixture::type_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    /**
     * @param user $usr the user of the list
     * @return term_list the word Zurich, the triple Pi (math), the formula to scale minutes and the verb is a
     */
    private function term_list_of_each_kind(user $usr): term_list
    {
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $trp = new triple($usr);
        $trp->set(triple_names::PI_ID, triple_names::PI);
        $frm = new formula($usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $vrb = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $trm_lst = new term_list($usr);
        $trm_lst->add($wrd_zh->term());
        $trm_lst->add($trp->term());
        $trm_lst->add($frm->term());
        $trm_lst->add($vrb->term());
        return $trm_lst;
    }

    public function test_word_by_id(): void
    {
        $test_name = 'the word is found by the word id';
        $usr = new user();
        $trm_lst = $this->term_list_of_each_kind($usr);
        $wrd = $trm_lst->word_by_id(word_names::ZH_ID);
        $wrd_name = $wrd->name();
        $this->assertSame(word_names::ZH, $wrd_name, $test_name);

        $test_name = 'a word id that is not in the list finds no word';
        $wrd = $trm_lst->word_by_id(word_names::CITY_ID);
        $this->assertNull($wrd, $test_name);
    }

    public function test_triple_by_id(): void
    {
        $test_name = 'the triple is found by the triple id';
        $usr = new user();
        $trm_lst = $this->term_list_of_each_kind($usr);
        $trp = $trm_lst->triple_by_id(triple_names::PI_ID);
        $trp_name = $trp->name();
        $this->assertSame(triple_names::PI, $trp_name, $test_name);

        $test_name = 'a triple id that is not in the list finds no triple';
        $trp = $trm_lst->triple_by_id(triple_names::E_NUM_ID);
        $this->assertNull($trp, $test_name);
    }

    public function test_formula_by_id(): void
    {
        $test_name = 'the formula is found by the formula id';
        $usr = new user();
        $trm_lst = $this->term_list_of_each_kind($usr);
        $frm = $trm_lst->formula_by_id(formula_names::SCALE_TO_SEC_ID);
        $frm_name = $frm->name();
        $this->assertSame(formula_names::SCALE_TO_SEC, $frm_name, $test_name);

        $test_name = 'a formula id that is not in the list finds no formula';
        $frm = $trm_lst->formula_by_id(formula_names::SCALE_HOUR_ID);
        $this->assertNull($frm, $test_name);
    }

    public function test_verb_by_id(): void
    {
        $test_name = 'the verb is found by the verb id';
        $usr = new user();
        $trm_lst = $this->term_list_of_each_kind($usr);
        $vrb = $trm_lst->verb_by_id(verbs::IS_ID);
        $vrb_name = $vrb->name();
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);

        $test_name = 'a verb id that is not in the list finds no verb';
        $vrb = $trm_lst->verb_by_id(verbs::PART_ID);
        $this->assertNull($vrb, $test_name);
    }

    public function test_term_by_obj_id(): void
    {
        $test_name = 'the term is found by the id and the class of its object';
        $usr = new user();
        $trm_lst = $this->term_list_of_each_kind($usr);
        $trm = $trm_lst->term_by_obj_id(word_names::ZH_ID, word::class);
        $trm_name = $trm->name();
        $this->assertSame(word_names::ZH, $trm_name, $test_name);

        $test_name = 'an object id that is not in the list finds no term';
        $trm = $trm_lst->term_by_obj_id(word_names::CITY_ID, word::class);
        $this->assertNull($trm, $test_name);
    }

    public function test_term_ids_and_ids_txt(): void
    {
        $test_name = 'the term ids are the ids of the terms and not of their objects';
        $usr = new user();
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $trm_lst = new term_list($usr);
        $trm_lst->add($wrd_zh->term());
        $trm_ids = $trm_lst->term_ids();
        $ids = $trm_ids->lst;
        $this->assertSame([self::ZH_TERM_ID], $ids, $test_name);

        $test_name = 'an empty list has no term id';
        $empty_lst = new term_list($usr);
        $trm_ids = $empty_lst->term_ids();
        $ids = $trm_ids->lst;
        $this->assertSame([], $ids, $test_name);

        $test_name = 'the term ids as text';
        $ids_txt = $trm_lst->ids_txt();
        $this->assertSame(self::ZH_TERM_ID_TXT, $ids_txt, $test_name);

        $test_name = 'an empty list has an empty text of term ids';
        $ids_txt = $empty_lst->ids_txt();
        $this->assertSame('', $ids_txt, $test_name);
    }

    public function test_filter_valid(): void
    {
        $test_name = 'a term without id is removed as not valid';
        $usr = new user();
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_city = CfgListFixture::list_word($usr, 0, word_names::CITY);
        $trm_lst = new term_list($usr);
        $trm_lst->add($wrd_zh->term());
        $trm_lst->add_by_key($wrd_city->term());
        $trm_lst->filter_valid();
        $trm_names = $trm_lst->names();
        $this->assertSame([word_names::ZH], $trm_names, $test_name);

        $test_name = 'a list of terms without id is empty after the filter';
        $empty_lst = new term_list($usr);
        $empty_lst->add_by_key($wrd_city->term());
        $empty_lst->filter_valid();
        $trm_names = $empty_lst->names();
        $this->assertSame([], $trm_names, $test_name);
    }

    public function test_intersect(): void
    {
        $test_name = 'only the terms that are also in the given list remain';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $trm_lst = new term_list($usr);
        $trm_lst->add($wrd_zh->term());
        $trm_lst->add($wrd_pi->term());
        $found_lst = new term_list($usr);
        $found_lst->add($wrd_zh->term());
        $trm_lst->intersect($found_lst);
        $trm_names = $trm_lst->names();
        $this->assertSame([word_names::ZH], $trm_names, $test_name);

        $test_name = 'no term remains if the given list has none of the terms';
        $search_lst = new term_list($usr);
        $search_lst->add($wrd_pi->term());
        $trm_lst->intersect($search_lst);
        $trm_names = $trm_lst->names();
        $this->assertSame([], $trm_names, $test_name);
    }

    public function test_merge_by_name(): void
    {
        $test_name = 'a term with a new name is added by the merge';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $trm_lst = new term_list($usr);
        $trm_lst->add($wrd_zh->term());
        $trm_lst_add = new term_list($usr);
        $trm_lst_add->add($wrd_pi->term());
        $trm_lst->merge_by_name($trm_lst_add);
        $trm_names = array_values($trm_lst->names());
        $this->assertSame([word_names::PI, word_names::ZH], $trm_names, $test_name);

        $test_name = 'a term with a name of the list is not added twice';
        $trm_lst->merge_by_name($trm_lst_add);
        $trm_names = array_values($trm_lst->names());
        $this->assertSame([word_names::PI, word_names::ZH], $trm_names, $test_name);
    }

    public function test_remove(): void
    {
        $test_name = 'the terms of the given list are removed';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $trm_lst = new term_list($usr);
        $trm_lst->add($wrd_pi->term());
        $trm_lst->add($wrd_zh->term());
        $del_lst = new term_list($usr);
        $del_lst->add($wrd_zh->term());
        $trm_lst->remove($del_lst);
        $trm_names = $trm_lst->names();
        $this->assertSame([word_names::PI], $trm_names, $test_name);

        $test_name = 'an empty list to remove leaves all terms';
        $empty_lst = new term_list($usr);
        $trm_lst->remove($empty_lst);
        $trm_names = $trm_lst->names();
        $this->assertSame([word_names::PI], $trm_names, $test_name);
    }

    public function test_read_failed(): void
    {
        $test_name = 'a failed read loads no term';
        global $db_con;
        $db_keep = $db_con ?? null;
        $db_con = new CfgDbFixture([false]);
        $trm_lst = new term_list(new user());
        $is_loaded = $trm_lst->load_like(word_names::ZH, new user_message()); // not reported, only the result is tested
        $db_con = $db_keep;
        $this->assertFalse($is_loaded, $test_name);
        $this->assertTrue($trm_lst->is_empty(), $test_name);
    }

}
