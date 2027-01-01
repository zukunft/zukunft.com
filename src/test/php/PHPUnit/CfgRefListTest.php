<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgRefListTest extends TestCase
{
    // the number of entries after the same ref has been added directly twice
    private const int CNT_WITH_DUPLICATE = 2;

    private mixed $previous_sys = null;
    // the translator, which the warning about a ref that is not added needs for its text
    private mixed $previous_mtr = null;

    protected function setUp(): void
    {
        global $sys;
        global $mtr;
        $this->previous_sys = $sys ?? null;
        $this->previous_mtr = $mtr ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        global $mtr;
        $sys = $this->previous_sys;
        $mtr = $this->previous_mtr;
    }

    public function test_add_direct(): void
    {
        $test_name = 'a ref added directly is in the list';
        $usr = CfgSandboxFixture::user();
        $ref = new ref($usr);
        $ref_lst = new ref_list($usr);
        $ref_lst->add_direct($ref);
        $refs = $ref_lst->lst();
        $this->assertSame([$ref], $refs, $test_name);

        $test_name = 'the direct add does not refuse the same ref a second time';
        $ref_lst->add_direct($ref);
        $ref_cnt = $ref_lst->count();
        $this->assertSame(self::CNT_WITH_DUPLICATE, $ref_cnt, $test_name);
    }

    public function test_filter_readable_by(): void
    {
        $test_name = 'the owner may read the own private ref';
        $usr = CfgSandboxFixture::user();
        $ref = new ref($usr);
        $ref->set_share(share_types::PRIVATE);
        $ref->set_owner_id($usr->id());
        $ref_lst = new ref_list($usr);
        $ref_lst->add_direct($ref);
        $ref_lst->filter_readable_by($usr);
        $ref_cnt = $ref_lst->count();
        $this->assertSame(1, $ref_cnt, $test_name);

        $test_name = 'another user cannot read the private ref';
        $ref_lst->filter_readable_by(CfgSandboxFixture::user_ip_only());
        $ref_cnt = $ref_lst->count();
        $this->assertSame(0, $ref_cnt, $test_name);
    }

    public function test_add_by_name_type_and_key(): void
    {
        global $mtr;

        $test_name = 'a ref with phrase, type and external key is added';
        $mtr = new Translator();
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $ref_lst = new ref_list($usr);
        $is_added = $ref_lst->add_by_name_type_and_key($this->ref_pi($usr), $msg);
        $this->assertTrue($is_added, $test_name);

        $test_name = 'the same ref is added only once, but its description is kept';
        $ref = $this->ref_pi($usr);
        $ref->description = refs::PI_KEY;
        $is_added = $ref_lst->add_by_name_type_and_key($ref, $msg);
        $ref_cnt = $ref_lst->count();
        $this->assertFalse($is_added, $test_name);
        $this->assertSame(1, $ref_cnt, $test_name);
        $this->assertSame(refs::PI_KEY, $ref_lst->lst()[0]->description, $test_name);

        $test_name = '... and a ref with another external key is added';
        $ref = $this->ref_pi($usr);
        $ref->set_external_key(refs::CHANGE_NEW_KEY);
        $is_added = $ref_lst->add_by_name_type_and_key($ref, $msg);
        $this->assertTrue($is_added, $test_name);

        $test_name = 'no ref is not added';
        $is_added = $ref_lst->add_by_name_type_and_key(null, $msg);
        $this->assertFalse($is_added, $test_name);

        $test_name = 'a ref without phrase and external key is not added and reported';
        $is_added = $ref_lst->add_by_name_type_and_key(new ref($usr), $msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_added, $test_name);
        $this->assertFalse($is_ok, $test_name);
    }

    public function test_key_list(): void
    {
        $test_name = 'the key of a ref added directly is in the key list';
        $usr = CfgSandboxFixture::user();
        $ref_lst = new ref_list($usr);
        $ref_lst->add_direct($this->ref_pi($usr));
        $keys = $ref_lst->key_list();
        $key_cnt = count($keys);
        $this->assertSame(1, $key_cnt, $test_name);

        $test_name = 'the keys are updated if the refs of the list are replaced';
        $ref_lst->set_lst([]);
        $keys = $ref_lst->key_list();
        $this->assertSame([], $keys, $test_name);

        $test_name = 'an empty ref list has no keys';
        $ref_lst = new ref_list($usr);
        $keys = $ref_lst->key_list();
        $this->assertSame([], $keys, $test_name);
    }

    /**
     * @param user $usr the user of the ref
     * @return ref the wikidata ref of the word pi with all values that a ref list needs to add it
     */
    private function ref_pi(user $usr): ref
    {
        $wrd = CfgSandboxFixture::word($usr, word_names::PI_ID, word_names::PI);
        $ref = new ref($usr);
        $ref->set_phrase($wrd->phrase());
        $ref->set_predicate_id(ref_types::WIKIDATA_ID);
        $ref->set_external_key(refs::PI_KEY);
        return $ref;
    }

}
