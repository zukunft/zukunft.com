<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgWordListTest extends TestCase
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

    public function test_has_time_and_time_lst(): void
    {
        $test_name = 'a list with a time word has a time';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_2020);
        $has_time = $wrd_lst->has_time();
        $this->assertTrue($has_time, $test_name);

        $test_name = 'a list without a time word has no time';
        $pi_lst = CfgListFixture::words_of($usr, $wrd_pi);
        $has_time = $pi_lst->has_time();
        $this->assertFalse($has_time, $test_name);

        $test_name = 'the time list has only the time words';
        $msg = new user_message();
        $time_lst = $wrd_lst->time_lst($msg);
        $wrd_names = $time_lst->names();
        $this->assertSame([word_names::YEAR_2020], $wrd_names, $test_name);

        $test_name = 'a list without a time word has an empty time list';
        $time_lst = $pi_lst->time_lst($msg);
        $wrd_names = $time_lst->names();
        $this->assertSame([], $wrd_names, $test_name);
    }

    public function test_has_measure_measure_lst_and_ex_measure(): void
    {
        $test_name = 'a list with a measure word has a measure';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_chf = CfgListFixture::list_word($usr, words::CHF_ID, words::CHF, phrase_types::MEASURE);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_chf);
        $has_measure = $wrd_lst->has_measure();
        $this->assertTrue($has_measure, $test_name);

        $test_name = 'a list without a measure word has no measure';
        $pi_lst = CfgListFixture::words_of($usr, $wrd_pi);
        $has_measure = $pi_lst->has_measure();
        $this->assertFalse($has_measure, $test_name);

        $test_name = 'the measure list has only the measure words';
        $sel_lst = $wrd_lst->measure_lst();
        $wrd_names = $sel_lst->names();
        $this->assertSame([words::CHF], $wrd_names, $test_name);

        $test_name = 'a list without a measure word has an empty measure list';
        $sel_lst = $pi_lst->measure_lst();
        $wrd_names = $sel_lst->names();
        $this->assertSame([], $wrd_names, $test_name);

        $test_name = 'the list without the measures has only the other words';
        $wrd_lst->ex_measure();
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);

        $test_name = 'a list without a measure word is unchanged without the measures';
        $pi_lst->ex_measure();
        $wrd_names = $pi_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);
    }

    public function test_has_scaling(): void
    {
        $test_name = 'a list with a scaling word has a scaling';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_scale = CfgListFixture::list_word($usr, word_names::MIO_ID, word_names::MIO, phrase_types::SCALING);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_scale);
        $has_scaling = $wrd_lst->has_scaling();
        $this->assertTrue($has_scaling, $test_name);

        $test_name = 'a list without a scaling word has no scaling';
        $pi_lst = CfgListFixture::words_of($usr, $wrd_pi);
        $has_scaling = $pi_lst->has_scaling();
        $this->assertFalse($has_scaling, $test_name);
    }

    public function test_has_percent_percent_lst_and_ex_percent(): void
    {
        $test_name = 'a list with a percent word has a percent';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_percent = CfgListFixture::list_word($usr, words::PCT_ID, words::PCT, phrase_types::PERCENT);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_percent);
        $has_percent = $wrd_lst->has_percent();
        $this->assertTrue($has_percent, $test_name);

        $test_name = 'a list without a percent word has no percent';
        $pi_lst = CfgListFixture::words_of($usr, $wrd_pi);
        $has_percent = $pi_lst->has_percent();
        $this->assertFalse($has_percent, $test_name);

        $test_name = 'the percent list has only the percent words';
        $sel_lst = $wrd_lst->percent_lst();
        $wrd_names = $sel_lst->names();
        $this->assertSame([words::PCT], $wrd_names, $test_name);

        $test_name = 'a list without a percent word has an empty percent list';
        $sel_lst = $pi_lst->percent_lst();
        $wrd_names = $sel_lst->names();
        $this->assertSame([], $wrd_names, $test_name);

        $test_name = 'the list without the percent words has only the other words';
        $wrd_lst->ex_percent();
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);

        $test_name = 'a list without a percent word is unchanged without the percent words';
        $pi_lst->ex_percent();
        $wrd_names = $pi_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);
    }

    public function test_does_contain(): void
    {
        $test_name = 'a word of the list is part of the list';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi);
        $found = $wrd_lst->does_contain($wrd_pi);
        $this->assertTrue($found, $test_name);

        $test_name = 'a word that is not in the list is not part of the list';
        $found = $wrd_lst->does_contain($wrd_zh);
        $this->assertFalse($found, $test_name);
    }

    public function test_diff_by_ids(): void
    {
        $test_name = 'the word of the given id is removed from the list';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_zh);
        $wrd_lst->diff_by_ids([word_names::ZH_ID], $msg);
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);

        $test_name = 'several words are removed by the id';
        $wrd_city = CfgListFixture::list_word($usr, word_names::CITY_ID, word_names::CITY);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_zh, $wrd_city);
        $wrd_lst->diff_by_ids([word_names::PI_ID, word_names::ZH_ID], $msg);
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::CITY], $wrd_names, $test_name);

        $test_name = 'an id that is not in the list removes no word';
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_zh);
        $wrd_lst->diff_by_ids([word_names::CITY_ID], $msg);
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::PI, word_names::ZH], $wrd_names, $test_name);
    }

    public function test_assume_time(): void
    {
        $test_name = 'the time word of the list is the assumed time';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_2020);
        $phr = $wrd_lst->assume_time($msg);
        $phr_name = $phr->name();
        $this->assertSame(word_names::YEAR_2020, $phr_name, $test_name);

        $test_name = 'without a time word the time of the given terms is the assumed time';
        $pi_lst = CfgListFixture::words_of($usr, $wrd_pi);
        $trm_lst = new term_list($usr);
        $trm_lst->add($wrd_2020->term());
        $phr = $pi_lst->assume_time($msg, $trm_lst);
        $phr_name = $phr->name();
        $this->assertSame(word_names::YEAR_2020, $phr_name, $test_name);
    }

    public function test_max_time(): void
    {
        $test_name = 'the latest time word is the last time';
        $usr = new user();
        $wrd_2019 = CfgListFixture::time_word($usr, word_names::YEAR_2019_ID, word_names::YEAR_2019);
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_2020, $wrd_2019);
        $max_wrd = $wrd_lst->max_time();
        $wrd_name = $max_wrd->name();
        $this->assertSame(word_names::YEAR_2020, $wrd_name, $test_name);

        $test_name = 'an empty list has a last time without id';
        $empty_lst = CfgListFixture::words_of($usr);
        $max_wrd = $empty_lst->max_time();
        $wrd_id = $max_wrd->id();
        $this->assertSame(0, $wrd_id, $test_name);
    }

    public function test_phrase_lst_of_names(): void
    {
        $test_name = 'a word without id is in the phrase list by its name';
        $usr = new user();
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_city = CfgListFixture::list_word($usr, 0, word_names::CITY);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_zh, $wrd_city);
        $phr_lst = $wrd_lst->phrase_lst_of_names();
        $phr_names = $phr_lst->names();
        $this->assertSame([word_names::ZH, word_names::CITY], $phr_names, $test_name);

        $test_name = 'an empty word list is an empty phrase list';
        $empty_lst = CfgListFixture::words_of($usr);
        $phr_lst = $empty_lst->phrase_lst_of_names();
        $phr_names = $phr_lst->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_remove(): void
    {
        $test_name = 'the words of the given list are removed';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_zh);
        $wrd_lst->remove(CfgListFixture::words_of($usr, $wrd_zh));
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);

        $test_name = 'a word that is not in the list removes nothing';
        $wrd_city = CfgListFixture::list_word($usr, word_names::CITY_ID, word_names::CITY);
        $pi_lst = CfgListFixture::words_of($usr, $wrd_pi);
        $pi_lst->remove(CfgListFixture::words_of($usr, $wrd_city));
        $wrd_names = $pi_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);
    }

    public function test_ex_time(): void
    {
        $test_name = 'the list without the time words has only the other words';
        $usr = new user();
        $msg = new user_message();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_2020 = CfgListFixture::time_word($usr, word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_2020);
        $wrd_lst->ex_time($msg);
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);

        $test_name = 'a list without a time word is unchanged without the times';
        $pi_lst = CfgListFixture::words_of($usr, $wrd_pi);
        $pi_lst->ex_time($msg);
        $wrd_names = $pi_lst->names();
        $this->assertSame([word_names::PI], $wrd_names, $test_name);
    }

    public function test_filter(): void
    {
        $test_name = 'only the words that are also in the filter list remain';
        $usr = new user();
        $wrd_pi = CfgListFixture::list_word($usr, word_names::PI_ID, word_names::PI);
        $wrd_zh = CfgListFixture::list_word($usr, word_names::ZH_ID, word_names::ZH);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_pi, $wrd_zh);
        $new_lst = $wrd_lst->filter(CfgListFixture::words_of($usr, $wrd_zh));
        $wrd_names = $new_lst->names();
        $this->assertSame([word_names::ZH], $wrd_names, $test_name);

        $test_name = 'no word remains if the filter list has none of the words';
        $wrd_city = CfgListFixture::list_word($usr, word_names::CITY_ID, word_names::CITY);
        $new_lst = $wrd_lst->filter(CfgListFixture::words_of($usr, $wrd_city));
        $wrd_names = $new_lst->names();
        $this->assertSame([], $wrd_names, $test_name);
    }

    public function test_wlsort(): void
    {
        $test_name = 'the words are sorted by their name';
        $usr = new user();
        $msg = new user_message();
        $wrd_city = CfgListFixture::list_word($usr, word_names::CITY_ID, word_names::CITY);
        $wrd_canton = CfgListFixture::list_word($usr, word_names::CANTON_ID, word_names::CANTON);
        $wrd_lst = CfgListFixture::words_of($usr, $wrd_city, $wrd_canton);
        $wrd_lst->wlsort($msg);
        $wrd_names = $wrd_lst->names();
        $this->assertSame([word_names::CANTON, word_names::CITY], $wrd_names, $test_name);

        $test_name = 'an empty list has no word to sort';
        $wrd_lst = new word_list($usr);
        $sorted = $wrd_lst->wlsort($msg);
        $this->assertSame([], $sorted, $test_name);
    }

    /**
     * only the empty list, because the group of words is read from the database (see value_write_tests)
     */
    public function test_get_grp(): void
    {
        global $sys;

        $test_name = 'an empty list has no group, which is reported to the admin';
        $usr = new user();
        $msg = new user_message();
        $wrd_lst = new word_list($usr);
        $grp = $wrd_lst->get_grp($msg);
        $grp_id = $grp->id();
        $err_cnt = $sys->errors;
        $this->assertSame(0, $grp_id, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

}
