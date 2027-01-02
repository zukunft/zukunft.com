<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgPhraseListTest extends TestCase
{

    private mixed $sys_keep = null;
    private mixed $db_con_keep = null;

    protected function setUp(): void
    {
        global $sys;
        global $db_con;
        $this->sys_keep = $sys ?? null;
        $this->db_con_keep = $db_con ?? null;
        $sys = CfgListFixture::type_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        global $db_con;
        $sys = $this->sys_keep;
        $db_con = $this->db_con_keep;
    }

    public function test_has_time_and_time_list(): void
    {
        $test_name = 'a list with a time phrase has a time';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_2020);
        $has_time = $phr_lst->has_time($msg);
        $this->assertTrue($has_time, $test_name);

        $test_name = 'a list without a time phrase has no time';
        $pi_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $has_time = $pi_lst->has_time($msg);
        $this->assertFalse($has_time, $test_name);

        $test_name = 'the time list has only the time phrases';
        $time_lst = $phr_lst->time_list($msg);
        $phr_names = $time_lst->names();
        $this->assertSame([word_names::YEAR_2020], $phr_names, $test_name);

        $test_name = 'a list without a time phrase has an empty time list';
        $time_lst = $pi_lst->time_list($msg);
        $phr_names = $time_lst->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_has_measure_measure_lst_and_ex_measure(): void
    {
        $test_name = 'a list with a measure phrase has a measure';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_chf = CfgListFixture::list_word($usr, words::CHF_ID, words::CHF, phrase_types::MEASURE);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_chf);
        $has_measure = $phr_lst->has_measure($msg);
        $this->assertTrue($has_measure, $test_name);

        $test_name = 'a list without a measure phrase has no measure';
        $pi_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $has_measure = $pi_lst->has_measure($msg);
        $this->assertFalse($has_measure, $test_name);

        $test_name = 'the measure list has only the measure phrases';
        $sel_lst = $phr_lst->measure_lst($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([words::CHF], $phr_names, $test_name);

        $test_name = 'a list without a measure phrase has an empty measure list';
        $sel_lst = $pi_lst->measure_lst($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([], $phr_names, $test_name);

        $test_name = 'the list without the measures has only the other phrases';
        $phr_lst->ex_measure($msg);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);

        $test_name = 'a list without a measure phrase is unchanged without the measures';
        $pi_lst->ex_measure($msg);
        $phr_names = $pi_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);
    }

    public function test_has_scaling_scaling_lst_and_ex_scaling(): void
    {
        $test_name = 'a list with a scaling phrase has a scaling';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_scale = CfgListFixture::list_word($usr, word_names::MIO_ID, word_names::MIO, phrase_types::SCALING);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_scale);
        $has_scaling = $phr_lst->has_scaling();
        $this->assertTrue($has_scaling, $test_name);

        $test_name = 'a list without a scaling phrase has no scaling';
        $pi_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $has_scaling = $pi_lst->has_scaling();
        $this->assertFalse($has_scaling, $test_name);

        $test_name = 'the scaling list has only the scaling phrases';
        $sel_lst = $phr_lst->scaling_lst();
        $phr_names = $sel_lst->names();
        $this->assertSame([word_names::MIO], $phr_names, $test_name);

        $test_name = 'a list without a scaling phrase has an empty scaling list';
        $sel_lst = $pi_lst->scaling_lst();
        $phr_names = $sel_lst->names();
        $this->assertSame([], $phr_names, $test_name);

        $test_name = 'the list without the scalings has only the other phrases';
        $phr_lst->ex_scaling();
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);

        $test_name = 'a list without a scaling phrase is unchanged without the scalings';
        $pi_lst->ex_scaling();
        $phr_names = $pi_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);
    }

    public function test_has_percent(): void
    {
        $test_name = 'a list with a percent phrase has a percent';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_percent = CfgListFixture::list_word($usr, words::PCT_ID, words::PCT, phrase_types::PERCENT);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_percent);
        $has_percent = $phr_lst->has_percent($msg);
        $this->assertTrue($has_percent, $test_name);

        $test_name = 'a list without a percent phrase has no percent';
        $pi_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $has_percent = $pi_lst->has_percent($msg);
        $this->assertFalse($has_percent, $test_name);
    }

    public function test_assume_time(): void
    {
        $test_name = 'the time phrase of the list is the assumed time';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_2020);
        $phr = $phr_lst->assume_time($msg);
        $phr_name = $phr->name();
        $this->assertSame(word_names::YEAR_2020, $phr_name, $test_name);

        $test_name = 'without a time phrase the time of the given terms is the assumed time';
        $pi_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $trm_lst = new term_list($usr);
        $trm_lst->add($wrd_2020->term());
        $phr = $pi_lst->assume_time($msg, $trm_lst);
        $phr_name = $phr->name();
        $this->assertSame(word_names::YEAR_2020, $phr_name, $test_name);
    }

    public function test_common(): void
    {
        $test_name = 'only the phrases that are also in the filter list remain';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_city = CfgListFixture::list_word($usr, word_names::CITY_ID, word_names::CITY);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_zh);
        $filter_lst = CfgListFixture::phrases_of($usr, $wrd_zh, $wrd_city);
        $phr_lst->common($filter_lst);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::ZH], $phr_names, $test_name);

        $test_name = 'no phrase is common if the filter list has none of the phrases';
        $pi_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $common = $pi_lst->common($filter_lst);
        $this->assertSame([], $common, $test_name);
    }

    public function test_does_contain(): void
    {
        $test_name = 'a phrase of the list is part of the list';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $phr = $wrd_pi->phrase();
        $found = $phr_lst->does_contain($phr);
        $this->assertTrue($found, $test_name);

        $test_name = 'a phrase that is not in the list is not part of the list';
        $phr_zh = $wrd_zh->phrase();
        $found = $phr_lst->does_contain($phr_zh);
        $this->assertFalse($found, $test_name);
    }

    public function test_filter_valid_and_missing_ids(): void
    {
        $test_name = 'a phrase without id is removed as not valid';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_city = CfgListFixture::list_word($usr, 0, word_names::CITY);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_city);
        $phr_lst->filter_valid();
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);

        $test_name = 'a list of phrases without id is empty after the filter';
        $new_lst = CfgListFixture::phrases_of($usr, $wrd_city);
        $new_lst->filter_valid();
        $phr_names = $new_lst->names();
        $this->assertSame([], $phr_names, $test_name);

        $test_name = 'the phrase without id is missing in the database';
        $msg = new user_message();
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_city);
        $sel_lst = $phr_lst->missing_ids($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([word_names::CITY], $phr_names, $test_name);

        $test_name = 'no phrase is missing if all have an id';
        $pi_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $sel_lst = $pi_lst->missing_ids($msg);
        $phr_names = $sel_lst->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_merge_by_name_and_get_diff(): void
    {
        $test_name = 'a phrase with a new name is added by the merge';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $zh_lst = CfgListFixture::phrases_of($usr, $wrd_zh);
        $phr_lst->merge_by_name($zh_lst);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::PI, word_names::ZH], $phr_names, $test_name);

        $test_name = 'a phrase with a name of the list is not added twice';
        $pi_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $add_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $pi_lst->merge_by_name($add_lst);
        $phr_names = $pi_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);

        $test_name = 'the diff has only the phrases that are not in the other list';
        $dif_lst = $phr_lst->get_diff($zh_lst);
        $phr_names = $dif_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);

        $test_name = 'the diff with the same phrases is empty';
        $dif_lst = $pi_lst->get_diff($pi_lst);
        $phr_names = $dif_lst->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_phrase_wrd_and_trp_ids(): void
    {
        $test_name = 'the phrase ids are sorted with the triple first';
        $usr = new user();
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $trp = new triple($usr);
        $trp->set(triple_names::PI_ID, triple_names::PI);
        $phr_lst = new phrase_list($usr);
        $phr_lst->add($wrd_zh->phrase());
        $phr_lst->add($trp->phrase());
        $phr_ids = $phr_lst->phrase_ids();
        $ids = array_values($phr_ids->lst);
        $this->assertSame([-triple_names::PI_ID, word_names::ZH_ID], $ids, $test_name);

        $test_name = 'a phrase without id has no phrase id';
        $wrd_city = CfgListFixture::list_word($usr, 0, word_names::CITY);
        $new_lst = CfgListFixture::phrases_of($usr, $wrd_city);
        $phr_ids = $new_lst->phrase_ids();
        $ids = $phr_ids->lst;
        $this->assertSame([], $ids, $test_name);

        $test_name = 'the word ids are the ids of the words only';
        $ids = $phr_lst->wrd_ids();
        $this->assertSame([word_names::ZH_ID], $ids, $test_name);

        $test_name = 'a list without a word has no word id';
        $one_lst = new phrase_list($usr);
        $one_lst->add($trp->phrase());
        $ids = $one_lst->wrd_ids();
        $this->assertSame([], $ids, $test_name);

        $test_name = 'the triple ids are the ids of the triples only';
        $ids = $phr_lst->trp_ids();
        $this->assertSame([triple_names::PI_ID], $ids, $test_name);

        $test_name = 'a list without a triple has no triple id';
        $zh_lst = CfgListFixture::phrases_of($usr, $wrd_zh);
        $ids = $zh_lst->trp_ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_is_valid(): void
    {
        $test_name = 'a list with a phrase is valid';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $is_valid = $phr_lst->is_valid();
        $this->assertTrue($is_valid, $test_name);

        $test_name = 'an empty list is not valid';
        $empty_lst = CfgListFixture::phrases_of($usr);
        $is_valid = $empty_lst->is_valid();
        $this->assertFalse($is_valid, $test_name);
    }

    public function test_max_time(): void
    {
        $test_name = 'the latest time phrase is the last time';
        $usr = new user();
        $wrd_2019 = CfgListFixture::time_word($usr, word_names::YEAR_2019_ID, word_names::YEAR_2019);
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_2020, $wrd_2019);
        $max_phr = $phr_lst->max_time();
        $phr_name = $max_phr->name();
        $this->assertSame(word_names::YEAR_2020, $phr_name, $test_name);

        $test_name = 'an empty list has a last time without id';
        $empty_lst = CfgListFixture::phrases_of($usr);
        $max_phr = $empty_lst->max_time();
        $phr_id = $max_phr->id();
        $this->assertSame(0, $phr_id, $test_name);
    }

    public function test_remove(): void
    {
        $test_name = 'the phrases of the given list are removed';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_zh);
        $phr_lst->remove(CfgListFixture::phrases_of($usr, $wrd_zh));
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);

        $test_name = 'a phrase that is not in the list removes nothing';
        $wrd_city = CfgListFixture::list_word($usr, word_names::CITY_ID, word_names::CITY);
        $pi_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $pi_lst->remove(CfgListFixture::phrases_of($usr, $wrd_city));
        $phr_names = $pi_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);
    }

    public function test_del(): void
    {
        $test_name = 'the phrase is removed from the list';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_zh);
        $phr_lst->del($wrd_pi->phrase(), $msg);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::ZH], $phr_names, $test_name);

        $test_name = '... but a phrase without id removes no other phrase without id';
        $wrd_new = CfgListFixture::list_word($usr, 0, word_names::CITY);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_new);
        $phr_lst->del(CfgListFixture::list_word($usr, 0, word_names::PI)->phrase(), $msg);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::CITY], $phr_names, $test_name);
    }

    public function test_diff_by_ids(): void
    {
        $test_name = 'several phrases are removed by the id including a triple, whose phrase id is negative';
        $usr = new user();
        $trp = new triple($usr);
        $trp->set(triple_names::PI_ID, triple_names::PI_NAME);
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_zh);
        $phr_lst->add($trp->phrase());
        $phr_lst->diff_by_ids([word_names::PI_ID, $trp->phrase()->id()]);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::ZH], $phr_names, $test_name);

        $test_name = 'an id that is not in the list removes no phrase';
        $phr_lst->diff_by_ids([word_names::CITY_ID]);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::ZH], $phr_names, $test_name);
    }

    public function test_ex_time(): void
    {
        $test_name = 'the list without the time phrases has only the other phrases';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi, $wrd_2020);
        $phr_lst->ex_time($msg);
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);

        $test_name = 'a list without a time phrase is unchanged without the times';
        $pi_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $pi_lst->ex_time($msg);
        $phr_names = $pi_lst->names();
        $this->assertSame([word_names::PI], $phr_names, $test_name);
    }

    public function test_term_list(): void
    {
        $test_name = 'each phrase is a term of the term list';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $phr_lst = CfgListFixture::phrases_of($usr, $wrd_pi);
        $trm_lst = $phr_lst->term_list();
        $trm_names = $trm_lst->names();
        $this->assertSame([word_names::PI], $trm_names, $test_name);

        $test_name = 'an empty phrase list is an empty term list';
        $empty_lst = CfgListFixture::phrases_of($usr);
        $trm_lst = $empty_lst->term_list();
        $trm_names = $trm_lst->names();
        $this->assertSame([], $trm_names, $test_name);
    }

    public function test_import_lst(): void
    {
        global $db_con;

        $test_name = 'the phrase names of a json list are added without database';
        $db_con = $this->db_con_closed();
        $usr = new user();
        $msg = new user_message();
        $phr_lst = new phrase_list($usr);
        $is_ok = $phr_lst->import_lst([word_names::ZH, word_names::CITY], $msg);
        $phr_names = $phr_lst->names();
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame([word_names::ZH, word_names::CITY], $phr_names, $test_name);
        $msg->reset();

        $test_name = 'no phrase is added after an earlier error';
        $msg->add_id(msg_id::IMPORT_UPLOAD_EMPTY);
        $phr_lst = new phrase_list($usr);
        $is_ok = $phr_lst->import_lst([word_names::ZH], $msg);
        $phr_cnt = $phr_lst->count();
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(0, $phr_cnt, $test_name);
    }

    /**
     * @return object a database connection that is not open, so that a phrase list is imported without database
     */
    private function db_con_closed(): object
    {
        return new class {
            public function is_open(): bool
            {
                return false;
            }
        };
    }

}
