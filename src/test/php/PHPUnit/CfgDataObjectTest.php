<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\ip_ranges;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgDataObjectTest extends TestCase
{
    // the seconds that data_object expects for the import of one word, triple and value, which it has no const for
    private const int WORD_IMPORT_TIME = 10;
    private const int TRIPLE_IMPORT_TIME = 15;
    private const int VALUE_IMPORT_TIME = 10;
    // two minutes, their seconds and a number of seconds that the formula scale minute to sec does not reproduce
    private const float MINUTES = 2.0;
    private const float SECONDS = 120.0;
    private const float SECONDS_WRONG = 121.0;

    private mixed $previous_sys = null;
    private mixed $previous_mtr = null;

    protected function setUp(): void
    {
        global $sys;
        global $mtr;
        $this->previous_sys = $sys ?? null;
        $this->previous_mtr = $mtr ?? null;
        $sys = CfgViewFixture::system_with_types();
    }

    protected function tearDown(): void
    {
        global $sys;
        global $mtr;
        $sys = $this->previous_sys;
        $mtr = $this->previous_mtr;
    }

    public function test_words(): void
    {
        $test_name = 'the first added word is the first word';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $wrd = $dto->get_first_word();
        $wrd_name = $wrd?->name();
        $this->assertSame(word_names::MATH, $wrd_name, $test_name);

        $test_name = 'an empty cache has no first word';
        $dto = new data_object(new user());
        $wrd = $dto->get_first_word();
        $this->assertNull($wrd, $test_name);

        $test_name = 'the word added after the first one is the second word';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $wrd = new word(new user());
        $wrd->set(word_names::PI_ID, word_names::PI);
        $dto->add_word($wrd, $msg);
        $wrd = $dto->get_second_word();
        $wrd_name = $wrd?->name();
        $this->assertSame(word_names::PI, $wrd_name, $test_name);

        $test_name = 'a cache with one word has no second word';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $wrd = $dto->get_second_word();
        $this->assertNull($wrd, $test_name);

        $test_name = 'a cached word is found by its name';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $wrd = $dto->get_word_by_name(word_names::MATH, $msg);
        $wrd_id = $wrd?->id();
        $this->assertSame(word_names::MATH_ID, $wrd_id, $test_name);

        $test_name = 'a word that is not cached is not found by its name';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $wrd = $dto->get_word_by_name(word_names::PI, $msg);
        $this->assertNull($wrd, $test_name);

        $test_name = 'a word is added to the cache';
        $msg = new user_message();
        $wrd = new word(new user());
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $dto = new data_object(new user());
        $dto->add_word($wrd, $msg);
        $wrd_cnt = $dto->word_list()->count();
        $this->assertSame(1, $wrd_cnt, $test_name);

        $test_name = 'the same word is added only once and the user is told';
        $msg = new user_message();
        $wrd = new word(new user());
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $dto = new data_object(new user());
        $dto->add_word($wrd, $msg);
        $dto->add_word($wrd, $msg);
        $wrd_cnt = $dto->word_list()->count();
        $txt = $msg->text();
        $this->assertSame(1, $wrd_cnt, $test_name);
        $this->assertStringContainsString(word_names::MATH, $txt, $test_name);
    }

    public function test_phrases(): void
    {
        $test_name = 'a cached word is found as a phrase by its name';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $phr = $dto->get_phrase_by_name(word_names::MATH, $msg);
        $phr_id = $phr?->id();
        $this->assertSame(word_names::MATH_ID, $phr_id, $test_name);

        $test_name = 'a phrase that is not cached is not found by its name';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $phr = $dto->get_phrase_by_name(word_names::PI, $msg);
        $this->assertNull($phr, $test_name);

        $test_name = 'a cached phrase is found by its id with its name';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $phr = $dto->get_phrase_by_id(word_names::MATH_ID, new phrase(new user()));
        $phr_name = $phr->name();
        $this->assertSame(word_names::MATH, $phr_name, $test_name);

        $test_name = 'a phrase that is not cached is the given phrase with only the id';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $phr = $dto->get_phrase_by_id(word_names::PI_ID, new phrase(new user()));
        $phr_id = $phr->id();
        $phr_name = $phr->name();
        $this->assertSame(word_names::PI_ID, $phr_id, $test_name);
        $this->assertNull($phr_name, $test_name);
    }

    public function test_terms(): void
    {
        $test_name = 'a set term list is the term list of the cache';
        $wrd = new word(new user());
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $trm_lst = new term_list(new user());
        $trm_lst->add($wrd->term());
        $dto = new data_object(new user());
        $dto->set_term_list($trm_lst);
        $trm_cnt = $dto->term_list()->count();
        $this->assertSame(1, $trm_cnt, $test_name);

        $test_name = 'a set empty term list replaces the terms of the added words';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $dto->set_term_list(new term_list(new user()));
        $trm_cnt = $dto->term_list()->count();
        $this->assertSame(0, $trm_cnt, $test_name);

        $test_name = 'a cached word is found as a term by its name';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $trm = $dto->get_term_by_name(word_names::MATH, $msg);
        $trm_name = $trm?->name();
        $this->assertSame(word_names::MATH, $trm_name, $test_name);

        $test_name = 'a term that is not cached is not found by its name';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $trm = $dto->get_term_by_name(word_names::PI, $msg);
        $this->assertNull($trm, $test_name);
    }

    public function test_verbs(): void
    {
        $test_name = 'the added verb is the first verb';
        $msg = new user_message();
        $dto = new data_object(new user());
        $dto->add_verb(new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS), $msg);
        $vrb = $dto->get_first_verb();
        $vrb_name = $vrb?->name();
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);

        $test_name = 'an empty cache has no first verb';
        $dto = new data_object(new user());
        $vrb = $dto->get_first_verb();
        $this->assertNull($vrb, $test_name);

        $test_name = 'a verb that is already cached is not added again and the user is told';
        $msg = new user_message();
        $dto = new data_object(new user());
        $dto->add_verb(new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS), $msg);
        $dto->add_verb(new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS), $msg);
        $vrb_cnt = $dto->verb_list()->count();
        $txt = $msg->text();
        $this->assertSame(1, $vrb_cnt, $test_name);
        $this->assertStringContainsString(verbs::IS_NAME, $txt, $test_name);
    }

    public function test_add_triple(): void
    {
        $test_name = 'a triple with the names of its phrases is added';
        $msg = new user_message();
        $trp = new triple(new user());
        $trp->set(0, triple_names::PI, word_names::PI, verbs::IS, word_names::MATH);
        $dto = new data_object(new user());
        $dto->add_triple($trp, $msg);
        $trp_cnt = $dto->triple_list()->count();
        $this->assertSame(1, $trp_cnt, $test_name);

        $test_name = 'a triple without its phrases is not added and the user is told';
        $msg = new user_message();
        $trp = new triple(new user());
        $trp->set_name(triple_names::PI);
        $dto = new data_object(new user());
        $dto->add_triple($trp, $msg);
        $trp_cnt = $dto->triple_list()->count();
        $is_ok = $msg->is_ok();
        $this->assertSame(0, $trp_cnt, $test_name);
        $this->assertFalse($is_ok, $test_name);

        $test_name = 'a triple known only by its name is added without the ready check';
        $msg = new user_message();
        $trp = new triple(new user());
        $trp->set_name(triple_names::PI);
        $dto = new data_object(new user());
        $dto->add_triple_without_ready_check($trp, $msg);
        $trp_cnt = $dto->triple_list()->count();
        $this->assertSame(1, $trp_cnt, $test_name);

        $test_name = 'a triple without name is not added without the ready check';
        $msg = new user_message();
        $dto = new data_object(new user());
        $dto->add_triple_without_ready_check(new triple(new user()), $msg);
        $trp_cnt = $dto->triple_list()->count();
        $this->assertSame(0, $trp_cnt, $test_name);
    }

    public function test_formulas(): void
    {
        $test_name = 'a formula known only by its name is added without the ready check';
        $msg = new user_message();
        $frm = new formula(new user());
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $dto = new data_object(new user());
        $dto->add_formula_without_ready_check($frm, $msg);
        $frm_cnt = $dto->formula_list()->count();
        $this->assertSame(1, $frm_cnt, $test_name);

        $test_name = 'a cached formula is found by its name';
        $msg = new user_message();
        $dto = $this->data_object_with_formula($msg);
        $frm = $dto->get_formula_by_name(formula_names::SCALE_TO_SEC, $msg);
        $frm_id = $frm?->id();
        $this->assertSame(formula_names::SCALE_TO_SEC_ID, $frm_id, $test_name);

        $test_name = 'a formula without name is not added without the ready check';
        $msg = new user_message();
        $dto = new data_object(new user());
        $dto->add_formula_without_ready_check(new formula(new user()), $msg);
        $frm_cnt = $dto->formula_list()->count();
        $this->assertSame(0, $frm_cnt, $test_name);

        $test_name = 'a formula that is not cached is not found by its name';
        $msg = new user_message();
        $dto = $this->data_object_with_formula($msg);
        $frm = $dto->get_formula_by_name(formula_names::SCALE_HOUR, $msg);
        $this->assertNull($frm, $test_name);

        $test_name = 'a cached formula is found by its id with its name';
        $msg = new user_message();
        $dto = $this->data_object_with_formula($msg);
        $frm = $dto->get_formula_by_id(formula_names::SCALE_TO_SEC_ID, new formula(new user()));
        $frm_name = $frm->name();
        $this->assertSame(formula_names::SCALE_TO_SEC, $frm_name, $test_name);

        $test_name = 'a formula that is not cached is the given formula with only the id';
        $msg = new user_message();
        $dto = $this->data_object_with_formula($msg);
        $frm = $dto->get_formula_by_id(formula_names::SCALE_HOUR_ID, new formula(new user()));
        $frm_id = $frm->id();
        $frm_name = $frm->name();
        $this->assertSame(formula_names::SCALE_HOUR_ID, $frm_id, $test_name);
        $this->assertNull($frm_name, $test_name);
    }

    public function test_get_source_by_name(): void
    {
        $test_name = 'a cached source is found by its name';
        $msg = new user_message();
        $src = new source(new user());
        $src->set(sources::SIB_ID, sources::SIB);
        $dto = new data_object(new user());
        $dto->add_source($src, $msg);
        $src = $dto->get_source_by_name(sources::SIB, $msg);
        $src_id = $src?->id();
        $this->assertSame(sources::SIB_ID, $src_id, $test_name);

        $test_name = 'a source that is not cached is not found by its name';
        $msg = new user_message();
        $dto = new data_object(new user());
        $src = $dto->get_source_by_name(sources::SIB, $msg);
        $this->assertNull($src, $test_name);
    }

    public function test_add_reference(): void
    {
        global $mtr;
        $test_name = 'a reference with phrase, type and external key is added';
        $msg = new user_message(new user());
        $wrd = new word(new user());
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $ref = new ref(new user());
        $ref->set(0, $wrd->phrase(), ref_types::WIKIDATA_ID, refs::MATH_KEY);
        $dto = new data_object(new user());
        $dto->add_reference($ref, $msg);
        $ref_cnt = $dto->reference_list()->count();
        $this->assertSame(1, $ref_cnt, $test_name);

        $test_name = 'a reference without phrase name is not added and the user is told';
        // the dropped reference is logged with the message text, which needs a translator
        $mtr = self::translator();
        $msg = new user_message(new user());
        $dto = new data_object(new user());
        $dto->add_reference(new ref(new user()), $msg);
        $ref_cnt = $dto->reference_list()->count();
        $is_ok = $msg->is_ok();
        $this->assertSame(0, $ref_cnt, $test_name);
        $this->assertFalse($is_ok, $test_name);
    }

    public function test_add_term_view(): void
    {
        $test_name = 'a term view with its view and term is added';
        $trm_msk = $this->term_view_start_math();
        $dto = new data_object(new user());
        $dto->add_term_view($trm_msk);
        $lnk_cnt = $dto->term_view_list()->count();
        $this->assertSame(1, $lnk_cnt, $test_name);

        $test_name = 'the same term view is added only once';
        $trm_msk = $this->term_view_start_math();
        $dto = new data_object(new user());
        $dto->add_term_view($trm_msk);
        $dto->add_term_view($trm_msk);
        $lnk_cnt = $dto->term_view_list()->count();
        $this->assertSame(1, $lnk_cnt, $test_name);
    }

    public function test_add_view_relation(): void
    {
        $test_name = 'a relation of two views is added';
        $msg = new user_message();
        $prt = new view(new user());
        $prt->set(views::START_ID, views::START_NAME);
        $cld = new view(new user());
        $cld->set(views::WORD_ID, views::WORD_NAME);
        $mrl = new view_relation(new user());
        $mrl->set(0, $prt, $cld);
        $dto = new data_object(new user());
        $dto->add_view_relation($mrl, $msg);
        $mrl_cnt = $dto->view_relation_list()->count();
        $this->assertSame(1, $mrl_cnt, $test_name);

        $test_name = 'a relation of another user than the cache user is reported';
        $msg = new user_message();
        $usr = new user();
        $usr->set(users::SYSTEM_TEST_ID, users::SYSTEM_TEST_NAME);
        $prt = new view($usr);
        $prt->set(views::START_ID, views::START_NAME);
        $cld = new view($usr);
        $cld->set(views::WORD_ID, views::WORD_NAME);
        $mrl = new view_relation($usr);
        $mrl->set(0, $prt, $cld);
        $dto = new data_object(new user());
        $dto->add_view_relation($mrl, $msg);
        $txt = $msg->text();
        $this->assertStringContainsString(users::SYSTEM_TEST_NAME, $txt, $test_name);
    }

    public function test_add_ip_range(): void
    {
        $test_name = 'an ip range is added';
        $msg = new user_message();
        $ip = $this->ip_range_test();
        $dto = new data_object(new user());
        $dto->add_ip_range($ip, $msg);
        $ip_cnt = $dto->ip_range_list()->count();
        $this->assertSame(1, $ip_cnt, $test_name);

        $test_name = 'the same ip range is added only once and the user is told';
        $msg = new user_message();
        $ip = $this->ip_range_test();
        $dto = new data_object(new user());
        $dto->add_ip_range($ip, $msg);
        $dto->add_ip_range($ip, $msg);
        $ip_cnt = $dto->ip_range_list()->count();
        $txt = $msg->text();
        $this->assertSame(1, $ip_cnt, $test_name);
        $this->assertStringContainsString(ip_ranges::TEST_START, $txt, $test_name);
    }

    public function test_add_user(): void
    {
        $test_name = 'an added user is in the user list';
        $usr = new user();
        $usr->set(users::SYSTEM_TEST_ID, users::SYSTEM_TEST_NAME);
        $dto = new data_object(new user());
        $dto->add_user($usr);
        $usr_cnt = $dto->user_list()->count();
        $this->assertSame(1, $usr_cnt, $test_name);

        $test_name = 'the same user is added only once';
        $usr = new user();
        $usr->set(users::SYSTEM_TEST_ID, users::SYSTEM_TEST_NAME);
        $dto = new data_object(new user());
        $dto->add_user($usr);
        $dto->add_user($usr);
        $usr_cnt = $dto->user_list()->count();
        $this->assertSame(1, $usr_cnt, $test_name);

        $test_name = 'a new cache has no users';
        $dto = new data_object(new user());
        $usr_cnt = $dto->user_list()->count();
        $this->assertSame(0, $usr_cnt, $test_name);
    }

    public function test_results(): void
    {
        $test_name = 'a calc validation is added to the check list';
        $dto = new data_object(new user());
        $dto->add_calc_validation(new result(new user()));
        $res_cnt = $dto->result_check_list()->count();
        $this->assertSame(1, $res_cnt, $test_name);

        $test_name = 'a calc validation is not added to the results to import';
        $dto = new data_object(new user());
        $dto->add_calc_validation(new result(new user()));
        $res_cnt = $dto->result_list()->count();
        $this->assertSame(0, $res_cnt, $test_name);

        $test_name = 'a result is added to the results to import';
        $dto = new data_object(new user());
        $dto->add_result(new result(new user()));
        $res_cnt = $dto->result_list()->count();
        $this->assertSame(1, $res_cnt, $test_name);

        $test_name = 'a result is not added to the check list';
        $dto = new data_object(new user());
        $dto->add_result(new result(new user()));
        $res_cnt = $dto->result_check_list()->count();
        $this->assertSame(0, $res_cnt, $test_name);
    }

    public function test_validate_results(): void
    {
        $test_name = 'a result that the values and the formula of the file reproduce is no failure';
        $msg = new user_message();
        $dto = $this->data_object_with_calc_validation(self::SECONDS);
        $failures = $dto->validate_results($msg);
        $this->assertSame(0, $failures, $test_name);

        $test_name = 'a result that the values and the formula of the file do not reproduce is reported';
        $dto = $this->data_object_with_calc_validation(self::SECONDS_WRONG);
        $failures = $dto->validate_results($msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(1, $failures, $test_name);
        $this->assertSame(msg_id::CALC_VALIDATION_FAILED, $err_id, $test_name);
    }

    public function test_view_list(): void
    {
        $test_name = 'a cache with a view has a view list';
        $msg = new user_message();
        $msk = new view(new user());
        $msk->set(views::START_ID, views::START_NAME);
        $dto = new data_object(new user());
        $dto->add_view($msk, $msg);
        $has_msk = $dto->has_view_list();
        $this->assertTrue($has_msk, $test_name);

        $test_name = 'a new cache has no view list';
        $dto = new data_object(new user());
        $has_msk = $dto->has_view_list();
        $this->assertFalse($has_msk, $test_name);
    }

    public function test_counts_by_table(): void
    {
        $test_name = 'the cache counts its words by the change table of the words';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $cnt_lst = $dto->counts_by_table();
        $this->assertSame([change_tables::WORD => 1], $cnt_lst, $test_name);

        $test_name = 'an empty cache counts no table';
        $dto = new data_object(new user());
        $cnt_lst = $dto->counts_by_table();
        $this->assertSame([], $cnt_lst, $test_name);
    }

    public function test_expected_import_time(): void
    {
        $test_name = 'the expected import time of one word';
        $msg = new user_message();
        $dto = $this->data_object_with_math($msg);
        $sec = $dto->expected_word_import_time();
        $this->assertSame(self::WORD_IMPORT_TIME, $sec, $test_name);

        $test_name = 'a cache without words expects no word import time';
        $dto = new data_object(new user());
        $sec = $dto->expected_word_import_time();
        $this->assertSame(0, $sec, $test_name);

        $test_name = 'the expected import time of one triple';
        $msg = new user_message();
        $trp = new triple(new user());
        $trp->set_name(triple_names::PI);
        $dto = new data_object(new user());
        $dto->add_triple_without_ready_check($trp, $msg);
        $sec = $dto->expected_triple_import_time();
        $this->assertSame(self::TRIPLE_IMPORT_TIME, $sec, $test_name);

        $test_name = 'a cache without triples expects no triple import time';
        $dto = new data_object(new user());
        $sec = $dto->expected_triple_import_time();
        $this->assertSame(0, $sec, $test_name);

        $test_name = 'the expected import time of one value';
        $dto = new data_object(new user());
        $dto->add_value(new value(new user()));
        $sec = $dto->expected_value_import_time();
        $this->assertSame(self::VALUE_IMPORT_TIME, $sec, $test_name);

        $test_name = 'a cache without values expects no value import time';
        $dto = new data_object(new user());
        $sec = $dto->expected_value_import_time();
        $this->assertSame(0, $sec, $test_name);
    }

    public function test_system_load_message(): void
    {
        $test_name = 'the load message is for the requesting user';
        $usr = new user();
        $msg = new user_message($usr);
        $dto = new data_object($usr);
        $load_msg = $dto->system_load_message($msg);
        $load_usr = $load_msg->usr;
        $this->assertSame($usr, $load_usr, $test_name);

        $test_name = 'an error of the request is not copied into the load message';
        $msg = new user_message(new user());
        $msg->add(msg_id::LOAD_FORMULA_ID, []);
        $dto = new data_object(new user());
        $load_msg = $dto->system_load_message($msg);
        $is_ok = $load_msg->is_ok();
        $this->assertTrue($is_ok, $test_name);
    }

    /**
     * @param user_message $msg to collect the problems of adding the word
     * @return data_object a cache with the word mathematics
     */
    private function data_object_with_math(user_message $msg): data_object
    {
        $wrd = new word(new user());
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $dto = new data_object(new user());
        $dto->add_word($wrd, $msg);
        return $dto;
    }

    /**
     * @param user_message $msg to collect the problems of adding the formula
     * @return data_object a cache with the formula to scale minutes to seconds
     */
    private function data_object_with_formula(user_message $msg): data_object
    {
        $frm = new formula(new user());
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $dto = new data_object(new user());
        $dto->add_formula_without_ready_check($frm, $msg);
        return $dto;
    }

    /**
     * @param float $seconds the pre-calculated seconds of the minutes that the file states
     * @return data_object a file with the minutes, the formula to scale them to seconds and the seconds to check
     */
    private function data_object_with_calc_validation(float $seconds): data_object
    {
        $usr = new user();
        $msg = new user_message(); // not reported: a helper, whose file the asserts of test_validate_results read
        $wrd = CfgFormulaFixture::word($usr, word_names::MINUTE_ID, word_names::MINUTE);
        $trp = CfgFormulaFixture::triple($usr, triple_names::SECOND_ID, triple_names::SECOND);
        $frm = new formula($usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $frm->usr_text = formula_names::SCALE_TO_SEC_EXP;
        $val = new value($usr);
        $val->set_phrase_lst(CfgFormulaFixture::phrase_list($usr, [$wrd]));
        $val->set_number(self::MINUTES);
        $res = new result($usr);
        $res->frm = $frm;
        // the context that selects the minutes for the formula
        $res->src_grp = $val->grp();
        $res->set_phrase_lst(CfgFormulaFixture::phrase_list($usr, [$trp]));
        $res->set_number($seconds);
        $dto = new data_object($usr);
        $dto->add_formula_without_ready_check($frm, $msg);
        $dto->add_value($val);
        $dto->add_calc_validation($res);
        return $dto;
    }

    /**
     * @return term_view the start view assigned to the word mathematics
     */
    private function term_view_start_math(): term_view
    {
        $msk = new view(new user());
        $msk->set(views::START_ID, views::START_NAME);
        $wrd = new word(new user());
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $trm_msk = new term_view(new user());
        $trm_msk->set(0, $msk, $wrd->term());
        return $trm_msk;
    }

    /**
     * @return ip_range the test ip range without database id
     */
    private function ip_range_test(): ip_range
    {
        $ip = new ip_range();
        $ip->from = ip_ranges::TEST_START;
        $ip->to = ip_ranges::TEST_END;
        return $ip;
    }

    /**
     * @return object a translator stub that shows the message id as the text
     */
    private static function translator(): object
    {
        return new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }

}
