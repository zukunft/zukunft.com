<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgTripleListTest extends TestCase
{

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

    public function test_has_values(): void
    {
        $test_name = 'a list with a triple has values';
        $usr = new user();
        $trp_lst = new triple_list($usr);
        $trp_lst->add($this->triple_pi($usr));
        $has_val = $trp_lst->has_values();
        $this->assertTrue($has_val, $test_name);

        $test_name = 'an empty list has no values';
        $trp_lst_empty = new triple_list($usr);
        $has_val = $trp_lst_empty->has_values();
        $this->assertFalse($has_val, $test_name);
    }

    public function test_missing_ids(): void
    {
        $test_name = 'the triple without id is missing in the database';
        $usr = new user();
        $msg = new user_message();
        $trp_lst = $this->triple_list_with_new($usr, $msg);
        $new_lst = $trp_lst->missing_ids($msg);
        $trp_names = $new_lst->names();
        $this->assertSame([triple_names::MATH_CONST], $trp_names, $test_name);

        $test_name = 'no triple is missing if all have an id';
        $db_lst = new triple_list($usr);
        $db_lst->add($this->triple_pi($usr));
        $new_lst = $db_lst->missing_ids($msg);
        $trp_names = $new_lst->names();
        $this->assertSame([], $trp_names, $test_name);
    }

    public function test_phrase_lst_of_names(): void
    {
        $test_name = 'a triple without id is in the phrase list by its name';
        $usr = new user();
        $msg = new user_message();
        $trp_lst = $this->triple_list_with_new($usr, $msg);
        $phr_lst = $trp_lst->phrase_lst_of_names($msg);
        $phr_names = $phr_lst->names();
        $this->assertSame([triple_names::PI, triple_names::MATH_CONST], $phr_names, $test_name);

        $test_name = 'an empty triple list is an empty phrase list';
        $trp_lst_empty = new triple_list($usr);
        $phr_lst = $trp_lst_empty->phrase_lst_of_names($msg);
        $phr_names = $phr_lst->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_sort_by_impact(): void
    {
        $test_name = 'the triple with an impact is first also with the higher id';
        $usr = new user();
        $trp2 = new triple($usr);
        $trp2->set(triple_names::CITY_ZH_ID, triple_names::CITY_ZH);
        $trp2->set_impact(triple_names::SYSTEM_TEST_ADD_IMPACT);
        $trp_lst = new triple_list($usr);
        $trp_lst->add($this->triple_pi($usr));
        $trp_lst->add($trp2);
        $trp_lst->sort_by_impact();
        $trp_ids = $trp_lst->ids();
        $this->assertSame([triple_names::CITY_ZH_ID, triple_names::PI_ID], $trp_ids, $test_name);

        $test_name = 'triples without impact are sorted by their id';
        $trp2->set_impact(null);
        $lst = new triple_list($usr);
        $lst->add($trp2);
        $lst->add($this->triple_pi($usr));
        $lst->sort_by_impact();
        $trp_ids = $lst->ids();
        $this->assertSame([triple_names::PI_ID, triple_names::CITY_ZH_ID], $trp_ids, $test_name);
    }

    public function test_get_ready(): void
    {
        $test_name = 'a triple with its linked words is ready';
        $usr = new user();
        $msg = new user_message();
        $trp_lst = new triple_list($usr);
        $trp_lst->add($this->triple_zh($usr, triple_names::CITY_ZH_ID));
        $rdy_lst = $trp_lst->get_ready($msg);
        $trp_names = $rdy_lst->names();
        $this->assertSame([triple_names::CITY_ZH], $trp_names, $test_name);

        $test_name = 'a triple without linked words is not ready and reported';
        $db_lst = new triple_list($usr);
        $db_lst->add($this->triple_pi($usr));
        $rdy_lst = $db_lst->get_ready($msg);
        $trp_names = $rdy_lst->names();
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertSame([], $trp_names, $test_name);
        $this->assertContains(msg_id::IMPORT_TRIPLE_NOT_READY, $msg_ids, $test_name);
    }

    public function test_triples_to_add_to_db(): void
    {
        $test_name = 'a triple without id but with a name is to add';
        $usr = new user();
        $msg = new user_message();
        $trp_lst = new triple_list($usr);
        $trp_lst->add_by_name_direct($this->triple_zh($usr, 0), $msg);
        $add_lst = $trp_lst->triples_to_add_to_db($msg);
        $trp_names = $add_lst->names();
        $this->assertSame([triple_names::CITY_ZH], $trp_names, $test_name);

        $test_name = 'a triple with id is not to add';
        $db_lst = new triple_list($usr);
        $db_lst->add($this->triple_zh($usr, triple_names::CITY_ZH_ID));
        $add_lst = $db_lst->triples_to_add_to_db($msg);
        $trp_names = $add_lst->names();
        $this->assertSame([], $trp_names, $test_name);
    }

    /**
     * needs the global system cache of CfgListFixture::type_cache() for the verb
     * @param user $usr the user of the triple and the words
     * @param int $id the database id of the triple or 0 for a triple that is not yet saved
     * @return triple "Zurich (city)" based on "Zurich" (from) "is a" (verb) "city" (to)
     */
    private function triple_zh(user $usr, int $id): triple
    {
        $trp = new triple($usr);
        $trp->set($id, triple_names::CITY_ZH);
        $trp->set_from(CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH)->phrase());
        $trp->set_verb_id(verbs::IS_ID);
        $trp->set_to(CfgListFixture::list_word($usr, word_names::CITY_ID, word_names::CITY)->phrase());
        return $trp;
    }

    /**
     * @param user $usr the user of the triple
     * @return triple "Pi (math)" with only the id and the name
     */
    private function triple_pi(user $usr): triple
    {
        $trp = new triple($usr);
        $trp->set(triple_names::PI_ID, triple_names::PI);
        return $trp;
    }

    /**
     * @param user $usr the user of the list and the triples
     * @param user_message $msg to collect a triple name that is in the list twice
     * @return triple_list "Pi (math)" with id and "mathematical constant" without id, which is added by its name
     */
    private function triple_list_with_new(user $usr, user_message $msg): triple_list
    {
        $trp_missing = new triple($usr);
        $trp_missing->set(0, triple_names::MATH_CONST);
        $trp_lst = new triple_list($usr);
        $trp_lst->add($this->triple_pi($usr));
        $trp_lst->add_by_name_direct($trp_missing, $msg);
        return $trp_lst;
    }

}
