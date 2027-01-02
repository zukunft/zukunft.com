<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the functions of the named sandbox list, tested with a word list and a source list
 */
final class CfgSandboxListNamedTest extends TestCase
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

    public function test_add_id_by_name(): void
    {
        $test_name = 'the word without id gets the id given for its name';
        $usr = new user();
        $wrd_zh = CfgListFixture::list_word($usr, 0, word_names::ZH);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_zh);
        $wrd_lst->add_id_by_name([word_names::ZH => word_names::ZH_ID], word::class);
        $wrd_id = $wrd_zh->id();
        $this->assertSame(word_names::ZH_ID, $wrd_id, $test_name);

        $test_name = 'a name that is not in the list is reported as not found';
        $msg = $wrd_lst->add_id_by_name([word_names::CITY => word_names::CITY_ID], word::class);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertSame([msg_id::ADDED_OBJECT_NOT_FOUND], $msg_ids, $test_name);

        $test_name = 'a name without id is reported as id missing';
        $msg = $wrd_lst->add_id_by_name([word_names::ZH => 0], word::class);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertSame([msg_id::ADDED_OBJECT_ID_MISSING], $msg_ids, $test_name);
    }

    public function test_add_obj_without_id(): void
    {
        $test_name = 'a word without id is found by its name';
        $usr = new user();
        $msg = new user_message();
        $wrd_zh = CfgListFixture::list_word($usr, 0, word_names::ZH);
        $wrd_lst = CfgListFixture::words_of($usr);
        $wrd_lst->add_obj($wrd_zh);
        $wrd = $wrd_lst->get_by_name(word_names::ZH, $msg);
        $this->assertSame($wrd_zh, $wrd, $test_name);

        $test_name = '... also if the name index has been created before';
        $wrd_city = CfgListFixture::list_word($usr, 0, word_names::CITY);
        $wrd_lst->name_pos_lst();
        $wrd_lst->add_obj($wrd_city);
        $wrd = $wrd_lst->get_by_name(word_names::CITY, $msg);
        $this->assertSame($wrd_city, $wrd, $test_name);
    }

    public function test_code_id_list(): void
    {
        $test_name = 'the code id of each source by its id';
        $usr = new user();
        $src = new source($usr);
        $src->set(sources::SIB_ID, sources::SIB);
        $src->set_code_id_db(sources::SIB_CODE);
        $src_lst = new source_list($usr);
        $src_lst->add($src);
        $code_ids = $src_lst->code_id_list();
        $this->assertSame([sources::SIB_ID => sources::SIB_CODE], $code_ids, $test_name);

        $test_name = 'a source without code id has no code id in the list';
        $src_other = new source($usr);
        $src_other->set(sources::WIKIDATA_ID, sources::WIKIDATA);
        $lst = new source_list($usr);
        $lst->add($src_other);
        $code_ids = $lst->code_id_list();
        $this->assertSame([sources::WIKIDATA_ID => null], $code_ids, $test_name);
    }

    public function test_missing_ids(): void
    {
        $test_name = 'the word without id is missing in the database';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_city = CfgListFixture::list_word($usr, 0, word_names::CITY);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_city);
        $new_lst = $wrd_lst->missing_ids($msg);
        $wrd_names = $new_lst->names();
        $this->assertSame([word_names::CITY], $wrd_names, $test_name);

        $test_name = 'no word is missing if all have an id';
        $pi_lst = CfgListFixture::words_of($usr, $wrd_pi);
        $new_lst = $pi_lst->missing_ids($msg);
        $wrd_names = $new_lst->names();
        $this->assertSame([], $wrd_names, $test_name);
    }

    public function test_name_id_list(): void
    {
        $test_name = 'the name of each word by its id';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_zh);
        $names = $wrd_lst->name_id_list();
        $names_exp = [word_names::PI_ID => word_names::PI, word_names::ZH_ID => word_names::ZH];
        $this->assertSame($names_exp, $names, $test_name);

        $test_name = 'an empty list has no names';
        $empty_lst = CfgListFixture::words_of($usr);
        $names = $empty_lst->name_id_list();
        $this->assertSame([], $names, $test_name);
    }

    public function test_select_by_name(): void
    {
        $test_name = 'only the words with the given names are selected';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_zh);
        $new_lst = $wrd_lst->select_by_name([word_names::ZH], $msg);
        $wrd_names = $new_lst->names();
        $this->assertSame([word_names::ZH], $wrd_names, $test_name);

        $test_name = 'no word is selected by a name that is not in the list';
        $new_lst = $wrd_lst->select_by_name([word_names::CITY], $msg);
        $wrd_names = $new_lst->names();
        $this->assertSame([], $wrd_names, $test_name);
    }

    public function test_set_name_pos_list(): void
    {
        $test_name = 'a word is found by the given position of its name';
        $usr = new user();
        $msg = new user_message();
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_zh);
        $wrd_lst->set_name_pos_list([word_names::ZH => 0]);
        $wrd = $wrd_lst->get_by_name(word_names::ZH, $msg);
        $wrd_name = $wrd->name();
        $this->assertSame(word_names::ZH, $wrd_name, $test_name);

        $test_name = 'a name missing in the given positions is not found';
        $wrd_lst->set_name_pos_list([]);
        $wrd = $wrd_lst->get_by_name(word_names::ZH, $msg);
        $this->assertNull($wrd, $test_name);
    }

    public function test_sort_by_name(): void
    {
        $test_name = 'the words are sorted by their name ignoring the case';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_city = CfgListFixture::list_word($usr, word_names::CITY_ID, word_names::CITY);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_zh, $wrd_pi, $wrd_city);
        $wrd_lst->sort_by_name();
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::CITY, word_names::PI, word_names::ZH], $wrd_names, $test_name);

        $test_name = 'an empty list has no names after the sort';
        $empty_lst = CfgListFixture::words_of($usr);
        $empty_lst->sort_by_name();
        $wrd_names = $empty_lst->names();
        $this->assertSame([], $wrd_names, $test_name);
    }

    public function test_filter_readable_by(): void
    {
        $test_name = 'the owner may read the own private word';
        // the share types and user profiles that decide who may read a word
        CfgSandboxFixture::set_system_cache();
        $usr = CfgSandboxFixture::user();
        $wrd_pi = CfgSandboxFixture::word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgSandboxFixture::word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_zh->set_share(share_types::PRIVATE);
        $wrd_zh->set_owner_id($usr->id());
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_zh);
        $wrd_lst->filter_readable_by($usr);
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::PI, word_names::ZH], $wrd_names, $test_name);

        $test_name = 'another user cannot read the private word';
        $wrd_lst->filter_readable_by(CfgSandboxFixture::user_ip_only());
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);
    }

    public function test_update_list(): void
    {
        $test_name = 'a source with another description than in the database is updated';
        $usr = new user();
        $msg = new user_message($usr);
        $src_lst = $this->source_list_sib($usr, sources::SIB_COM);
        $db_lst = $this->source_list_sib($usr, '');
        $upd_lst = $src_lst->update_list($db_lst, $msg);
        $src_names = $upd_lst->names();
        $this->assertSame([sources::SIB], $src_names, $test_name);

        $test_name = 'a source with the description of the database is not updated';
        $db_lst = $this->source_list_sib($usr, sources::SIB_COM);
        $upd_lst = $src_lst->update_list($db_lst, $msg);
        $src_names = $upd_lst->names();
        $this->assertSame([], $src_names, $test_name);
    }

    /**
     * @param user $usr the user who has added the source
     * @param string $description the description of the source e.g. an empty text for a source without description
     * @return source_list the list with only the source sib with the given description
     */
    private function source_list_sib(user $usr, string $description): source_list
    {
        $src = new source($usr);
        $src->set(sources::SIB_ID, sources::SIB);
        $src->set_description($description);
        $src_lst = new source_list($usr);
        $src_lst->add($src);
        return $src_lst;
    }

}
