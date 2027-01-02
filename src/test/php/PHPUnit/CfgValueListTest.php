<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\value_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgValueListTest extends TestCase
{
    // a read limit that differs from the fallback, so that the test sees that the configured limit is used
    private const int READ_LIMIT = 50;

    private mixed $sys_keep = null;
    private mixed $cfg_keep = null;

    protected function setUp(): void
    {
        global $sys;
        global $cfg;
        $this->sys_keep = $sys ?? null;
        $this->cfg_keep = $cfg ?? null;
        $sys = CfgListFixture::type_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        global $cfg;
        $sys = $this->sys_keep;
        $cfg = $this->cfg_keep;
    }

    /**
     * @param user $usr the user of the value
     * @param float|null $number the number of the value or null for a value without number
     * @param word ...$words the words of the value
     * @return value the number for the words
     */
    private function value_of(user $usr, ?float $number, word ...$words): value
    {
        $msg = new user_message();
        $phr_lst = CfgListFixture::phrases_of($usr, ...$words);
        $grp = $phr_lst->get_grp_id($msg, false);
        return new value($usr, $number, $grp);
    }

    /**
     * @param int $limit the number of values that the configuration allows to read
     * @return object a configuration stub that returns the limit for each request
     */
    private function limit_cfg(int $limit): object
    {
        return new class ($limit) {
            public function __construct(private readonly int $limit)
            {
            }

            function get_by(array $phr_names, int $fallback): int
            {
                return $this->limit;
            }
        };
    }

    public function test_add_value_direct_and_has_values(): void
    {
        $test_name = 'a value is added to the list';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $val = $this->value_of($usr, values::PI_LONG, $wrd_pi);
        $val_lst = new value_list($usr);
        $val_lst->add_value_direct($val);
        $numbers = $val_lst->numbers();
        $this->assertSame([values::PI_LONG], $numbers, $test_name);

        $test_name = 'a missing value is not added';
        $empty_lst = new value_list($usr);
        $empty_lst->add_value_direct(null);
        $numbers = $empty_lst->numbers();
        $this->assertSame([], $numbers, $test_name);

        $test_name = 'a list with a value has values';
        $has_val = $val_lst->has_values();
        $this->assertTrue($has_val, $test_name);

        $test_name = 'an empty list has no values';
        $has_val = $empty_lst->has_values();
        $this->assertFalse($has_val, $test_name);
    }

    public function test_add_and_id_lst(): void
    {
        $test_name = 'a value whose id is the position of another value is added';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        // the id 1 is also the position of the second value
        $wrd_math = CfgListFixture::list_word($usr, word_names::MATH_ID, word_names::MATH);
        $val_lst = new value_list($usr);
        $val_lst->add($this->value_of($usr, values::PI_LONG, $wrd_pi));
        $val_lst->add($this->value_of($usr, values::PI_LONG, $wrd_zh));
        $added = $val_lst->add($this->value_of($usr, values::PI_LONG, $wrd_math));
        $this->assertTrue($added, $test_name);

        $test_name = 'a second value with the same id is not added';
        $added = $val_lst->add($this->value_of($usr, values::SPEED_OF_LIGHT, $wrd_math));
        $this->assertFalse($added, $test_name);

        $test_name = 'the id list has the ids of the values';
        $ids = $val_lst->id_lst();
        $this->assertSame([word_names::PI_ID, word_names::ZH_ID, word_names::MATH_ID], $ids, $test_name);

        $test_name = 'an empty list has no ids';
        $empty_lst = new value_list($usr);
        $ids = $empty_lst->id_lst();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_add_without_id(): void
    {
        $test_name = 'a value without id is refused and not reported as added';
        $usr = new user();
        $wrd_no_id = CfgListFixture::list_word($usr, 0, word_names::PI);
        $val = $this->value_of($usr, values::PI_LONG, $wrd_no_id);
        $val_lst = new value_list($usr);
        $added = $val_lst->add($val);
        $this->assertFalse($added, $test_name);

        $test_name = '... also if duplicates are allowed';
        $added = $val_lst->add($val, true);
        $this->assertFalse($added, $test_name);

        $test_name = '... and if it is added by the group name';
        $added = $val_lst->add_by_group($val);
        $this->assertFalse($added, $test_name);

        $test_name = 'a value with an id is added by the group name';
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $added = $val_lst->add_by_group($this->value_of($usr, values::PI_LONG, $wrd_pi));
        $this->assertTrue($added, $test_name);
    }

    public function test_filter_by_time_and_time_list(): void
    {
        $test_name = 'only the value of the given time remains';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_2019 = CfgListFixture::time_word($usr, word_names::YEAR_2019_ID, word_names::YEAR_2019);
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $val_lst = new value_list($usr);
        $val_lst->add($this->value_of($usr, values::PI_LONG, $wrd_pi, $wrd_2020));
        $val_lst->add($this->value_of($usr, values::SPEED_OF_LIGHT, $wrd_pi));
        $time_lst = CfgListFixture::phrases_of($usr, $wrd_2020);
        $sel_lst = $val_lst->filter_by_time($msg, $time_lst);
        $numbers = $sel_lst->numbers();
        $this->assertSame([values::PI_LONG], $numbers, $test_name);

        $test_name = 'a value of another time does not remain';
        $time_lst = CfgListFixture::phrases_of($usr, $wrd_2019);
        $sel_lst = $val_lst->filter_by_time($msg, $time_lst);
        $numbers = $sel_lst->numbers();
        $this->assertSame([], $numbers, $test_name);

        $test_name = 'the time list has the time phrases of the values';
        $time_lst = $val_lst->time_list($msg);
        $phr_names = $time_lst->names();
        $this->assertSame([word_names::YEAR_2020], $phr_names, $test_name);

        $test_name = 'values without time have an empty time list';
        $one_lst = new value_list($usr);
        $one_lst->add($this->value_of($usr, values::PI_LONG, $wrd_pi));
        $time_lst = $one_lst->time_list($msg);
        $phr_names = $time_lst->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_get_by_grp_and_remove_list(): void
    {
        $test_name = 'the value of the group is found';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $val_pi = $this->value_of($usr, values::PI_LONG, $wrd_pi, $wrd_2020);
        $val_plain = $this->value_of($usr, values::SPEED_OF_LIGHT, $wrd_pi);
        $val_lst = new value_list($usr);
        $val_lst->add($val_pi);
        $grp = $val_pi->grp();
        $val_grp = $val_lst->get_by_grp($grp);
        $this->assertSame($val_pi, $val_grp, $test_name);

        $test_name = 'a group without value in the list finds no value';
        $grp = $val_plain->grp();
        $val_grp = $val_lst->get_by_grp($grp);
        $this->assertNull($val_grp, $test_name);

        $test_name = 'the values missing in the given list remain';
        $val_lst->add($val_plain);
        $one_lst = new value_list($usr);
        $one_lst->add($val_plain);
        $sel_lst = $val_lst->remove_list($one_lst);
        $numbers = $sel_lst->numbers();
        $this->assertSame([values::PI_LONG], $numbers, $test_name);

        $test_name = 'no value remains if the given list has all values';
        $sel_lst = $val_lst->remove_list($val_lst);
        $numbers = $sel_lst->numbers();
        $this->assertSame([], $numbers, $test_name);
    }

    public function test_source_lst(): void
    {
        $test_name = 'the source of the value is in the list of sources';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $src = new source($usr);
        $src->set(sources::SIB_ID, sources::SIB);
        $val = $this->value_of($usr, values::PI_LONG, $wrd_pi);
        $val->set_source($src);
        $val_lst = new value_list($usr);
        $val_lst->add($val);
        $src_arr = $val_lst->source_lst($msg);
        $this->assertSame([$src], $src_arr, $test_name);

        $test_name = 'a value without source has no source';
        $one_lst = new value_list($usr);
        $one_lst->add($this->value_of($usr, values::SPEED_OF_LIGHT, $wrd_pi));
        $src_arr = $one_lst->source_lst($msg);
        $this->assertSame([], $src_arr, $test_name);
    }

    public function test_phrase_groups_and_common_phrases(): void
    {
        $test_name = 'each value has its phrase group';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $val_lst = new value_list($usr);
        $val_lst->add($this->value_of($usr, values::PI_LONG, $wrd_pi, $wrd_2020));
        $grp_lst = $val_lst->phrase_groups();
        $cnt = $grp_lst->count();
        $this->assertSame(1, $cnt, $test_name);

        $test_name = 'an empty list has no phrase group';
        $empty_lst = new value_list($usr);
        $grp_lst = $empty_lst->phrase_groups();
        $cnt = $grp_lst->count();
        $this->assertSame(0, $cnt, $test_name);

        $test_name = 'the common phrases are used by each value';
        $val_lst->add($this->value_of($usr, values::SPEED_OF_LIGHT, $wrd_pi));
        $phr_lst = $val_lst->common_phrases();
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);

        $test_name = 'values without a shared phrase have no common phrase';
        $all_lst = new value_list($usr);
        $all_lst->add($this->value_of($usr, values::PI_LONG, $wrd_pi));
        $all_lst->add($this->value_of($usr, values::SPEED_OF_LIGHT, $wrd_zh));
        $phr_lst = $all_lst->common_phrases();
        $phr_names = $phr_lst->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_fill_phrase_ids_by_names(): void
    {
        $test_name = 'the value gets the group id of the phrases found by the name';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_no_id = CfgListFixture::list_word($usr, 0, word_names::PI);
        $val = $this->value_of($usr, values::PI_LONG, $wrd_no_id);
        $val_lst = new value_list($usr);
        $val_lst->add_value_direct($val);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $val_lst->fill_phrase_ids_by_names($phr_lst, $msg);
        $val_id = $val->id();
        // a group of one word has the id of the word
        $this->assertSame(word_names::PI_ID, $val_id, $test_name);

        $test_name = 'a phrase that is not in the given list is reported as missing';
        $one_lst = new value_list($usr);
        $one_lst->add_value_direct($this->value_of($usr, values::PI_LONG, $wrd_no_id));
        $empty_lst = CfgListFixture::phrases_of($usr);
        $filled = $one_lst->fill_phrase_ids_by_names($empty_lst, $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($filled, $test_name);
        $this->assertSame([msg_id::PHRASE_MISSING_MSG], $msg_ids, $test_name);
    }

    public function test_recalc_ids(): void
    {
        $test_name = 'a value with a number and an id is recalculated';
        $usr = new user();
        $val = new value($usr, values::PI_LONG);
        $val->set_id(values::PI_ID);
        $val_lst = new value_list($usr);
        $val_lst->add_value_direct($val);
        $ids = $val_lst->recalc_ids();
        $this->assertSame([values::PI_ID], $ids, $test_name);

        $test_name = 'a value without number is not recalculated';
        $null_val = new value($usr);
        $null_val->set_id(values::PI_ID);
        $null_lst = new value_list($usr);
        $null_lst->add_value_direct($null_val);
        $ids = $null_lst->recalc_ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_read_limit(): void
    {
        $test_name = 'the configured number of values is read';
        global $cfg;
        $cfg = $this->limit_cfg(self::READ_LIMIT);
        $limit = value_list::read_limit();
        $this->assertSame(self::READ_LIMIT, $limit, $test_name);

        $test_name = 'without a configuration the fallback number of values is read';
        $cfg = null;
        $limit = value_list::read_limit();
        $this->assertSame(def::FALLBACK_PHRASE_VALUES_READ, $limit, $test_name);
    }

    public function test_name_lst(): void
    {
        $test_name = 'the names are the names of the value groups';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $val_lst = new value_list($usr);
        $val_lst->add($this->value_of($usr, values::PI_LONG, $wrd_pi));
        $names = $val_lst->name_lst();
        $this->assertSame([word_names::PI], $names, $test_name);

        $test_name = 'a list without values has no names';
        $empty_lst = new value_list($usr);
        $names = $empty_lst->name_lst();
        $this->assertSame([], $names, $test_name);
    }

    public function test_filter_readable_by(): void
    {
        $test_name = 'a public value is readable by another user';
        global $sys;
        // with the share types and user profiles, which the list cache of setUp does not have
        $sys = CfgFormulaFixture::system_cache();
        $usr = CfgFormulaFixture::test_user();
        $other = new user();
        $other->set(users::SYSTEM_TEST_PARTNER_ID, users::SYSTEM_TEST_PARTNER_NAME);
        $msg = new user_message($other);
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $val_lst = new value_list($usr);
        $val_lst->add($this->value_of($usr, values::PI_LONG, $wrd_pi));
        $val_lst->filter_readable_by($other, $msg);
        $val_cnt = $val_lst->count();
        $this->assertSame(1, $val_cnt, $test_name);

        $test_name = 'a private value is not readable by another user';
        $val = $this->value_of($usr, values::PI_LONG, $wrd_pi);
        $val->set_owner_id($usr->id());
        $val->set_share_id($sys->typ_lst->shr_typ->id(share_types::PRIVATE));
        $val_lst = new value_list($usr);
        $val_lst->add($val);
        $val_lst->filter_readable_by($other, $msg);
        $val_cnt = $val_lst->count();
        $this->assertSame(0, $val_cnt, $test_name);
    }

    public function test_load_sql_share_type(): void
    {
        $usr = new user();
        $usr->set(users::SYSTEM_TEST_ID, users::SYSTEM_TEST_NAME);
        $phr = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI)->phrase();
        // without the time values, which are not yet loaded by phrase, because their query names the time field twice
        foreach ([value_types::NUMBER, value_types::TEXT, value_types::GEO] as $typ) {
            $sql = new value_list($usr)->load_sql_by_phr(new sql_creator(), $phr, 0, 0, $typ)->sql;
            // the part before the first select is only the name of the prepared query
            $sql_parts = array_slice(explode('SELECT', $sql), 1);

            $test_name = 'the share type of the owner is read for a ' . $typ->value . ' value that the user has not changed';
            $this->assertStringContainsString('THEN s.share_type_id ELSE u.share_type_id END', $sql, $test_name);

            // a union uses the field names of the first table for the rows of all tables
            $test_name = 'the share type of a ' . $typ->value . ' value is at the same position for all tables';
            $positions = [];
            foreach ($sql_parts as $sql_part) {
                $fld_lst = explode(',', explode(' FROM ', $sql_part)[0]);
                $positions[] = array_keys(preg_grep('/share_type_id$/', array_map('trim', $fld_lst)));
            }
            $this->assertCount(1, $positions[0], $test_name);
            $this->assertCount(1, array_unique($positions, SORT_REGULAR), $test_name);
        }
    }

}
