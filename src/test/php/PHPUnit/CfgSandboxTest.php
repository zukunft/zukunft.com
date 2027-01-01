<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;

final class CfgSandboxTest extends TestCase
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

    public function test_fld_id(): void
    {
        $test_name = 'the id field is named by the given class';
        $wrd = $this->word_math();
        $fld = $wrd->fld_id(word::class);
        $this->assertSame(word_fields::FLD_ID, $fld, $test_name);

        $test_name = 'the id field of another class is not taken from the word';
        $fld = $wrd->fld_id(triple::class);
        $this->assertSame(triple_fields::FLD_ID, $fld, $test_name);
    }

    public function test_fld_name(): void
    {
        $test_name = 'the name field is named by the given class';
        $wrd = $this->word_math();
        $fld = $wrd->fld_name(word::class);
        $this->assertSame(word_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'the name field of another class is not taken from the word';
        $fld = $wrd->fld_name(triple::class);
        $this->assertSame(triple_fields::FLD_NAME, $fld, $test_name);
    }

    public function test_from_field(): void
    {
        $test_name = 'the from field of a link is the field of its from phrase';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $fld = $trp->from_field();
        $this->assertSame(triple_fields::FLD_FROM, $fld, $test_name);

        $test_name = 'a word has no from field, which is logged as a missing overwrite';
        global $sys;
        $wrd = $this->word_math();
        $wrd->from_field();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_to_field(): void
    {
        $test_name = 'the to field of a link is the field of its to phrase';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $fld = $trp->to_field();
        $this->assertSame(triple_fields::FLD_TO, $fld, $test_name);

        $test_name = 'a word has no to field, which is logged as a missing overwrite';
        global $sys;
        $wrd = $this->word_math();
        $wrd->to_field();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_type_field(): void
    {
        $test_name = 'the type field of a triple is the verb';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $fld = $trp->type_field();
        $this->assertSame(verb_db::FLD_ID, $fld, $test_name);

        $test_name = 'a word has no link type field, which is logged as a missing overwrite';
        global $sys;
        $wrd = $this->word_math();
        $wrd->type_field();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_type_name_field(): void
    {
        $test_name = 'the type name field of a triple is the verb name';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $fld = $trp->type_name_field();
        $this->assertSame(verb_db::FLD_NAME, $fld, $test_name);

        $test_name = 'a word has no link type name field, which is logged as a missing overwrite';
        global $sys;
        $wrd = $this->word_math();
        $wrd->type_name_field();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_to_value(): void
    {
        $test_name = 'the to value of a ref is its external key';
        $ref = new ref(CfgSandboxFixture::user());
        $ref->set_external_key(refs::MATH_KEY);
        $key = $ref->to_value();
        $this->assertSame(refs::MATH_KEY, $key, $test_name);

        $test_name = 'a word has no to value, which is logged as a missing overwrite';
        global $sys;
        $wrd = $this->word_math();
        $wrd->to_value();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_link_key_fields(): void
    {
        $test_name = 'the from, verb and to of a triple define what it links';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $fld_lst = $trp->link_key_fields();
        $this->assertSame([triple_fields::FLD_FROM, verb_db::FLD_ID, triple_fields::FLD_TO], $fld_lst, $test_name);

        $test_name = 'the external key of a ref is a value that a user can overwrite and no link key';
        $ref = new ref(CfgSandboxFixture::user());
        $fld_lst = $ref->link_key_fields();
        $this->assertNotContains(ref_fields::FLD_EX_KEY, $fld_lst, $test_name);
    }

    public function test_is_default(): void
    {
        $test_name = 'a word without a user row is the standard';
        $wrd = $this->word_math();
        $this->assertTrue($wrd->is_default(), $test_name);

        $test_name = 'a word with a user row is not the standard';
        $wrd->usr_cfg_id = words::MATH_ID;
        $this->assertFalse($wrd->is_default(), $test_name);
    }

    public function test_is_exclusion_set(): void
    {
        $test_name = 'the exclusion of an excluded word is set';
        $wrd = $this->word_math();
        $wrd->exclude();
        $this->assertTrue($wrd->is_exclusion_set(), $test_name);

        $test_name = 'the exclusion of a new word is not set';
        $wrd = $this->word_math();
        $this->assertFalse($wrd->is_exclusion_set(), $test_name);
    }

    public function test_has_translations(): void
    {
        $test_name = 'a word with a text in another language has translations';
        $wrd = $this->word_math();
        $wrd->trl_lst = new translation_list();
        $wrd->trl_lst->add(new translation(languages::TRANSLATE_ID));
        $this->assertTrue($wrd->has_translations(), $test_name);

        $test_name = 'a word with an empty translation list has no translations';
        $wrd->trl_lst = new translation_list();
        $this->assertFalse($wrd->has_translations(), $test_name);

        $test_name = 'a new word has no translations';
        $wrd = $this->word_math();
        $this->assertFalse($wrd->has_translations(), $test_name);
    }

    public function test_is_value_obj(): void
    {
        $test_name = 'a value is a value object';
        $val = new value(CfgSandboxFixture::user());
        $this->assertTrue($val->is_value_obj(), $test_name);

        $test_name = 'a word is no value object';
        $wrd = $this->word_math();
        $this->assertFalse($wrd->is_value_obj(), $test_name);
    }

    public function test_ui_msg_code_id(): void
    {
        $test_name = 'a developer sets the message id of a component';
        $cmp = $this->component_word();
        $msg = new user_message(CfgSandboxFixture::user_dev());
        $is_set = $cmp->set_ui_msg_code_id(msg_id::PLEASE_SELECT, $msg);
        $ui_msg_id = $cmp->get_ui_msg_code_id();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(msg_id::PLEASE_SELECT, $ui_msg_id, $test_name);

        $test_name = 'a word has no message id, so the change is refused and named on the message';
        $wrd = $this->word_math();
        $is_set = $wrd->set_ui_msg_code_id(msg_id::PLEASE_SELECT, $msg);
        $ui_msg_id = $wrd->get_ui_msg_code_id();
        $txt = $msg->get_last_message();
        $this->assertFalse($is_set, $test_name);
        $this->assertNull($ui_msg_id, $test_name);
        $this->assertStringContainsString(words::MATH, $txt, $test_name);
    }

    public function test_ui_msg_code_id_vars(): void
    {
        $test_name = 'a developer sets the message id after the number of a component';
        $cmp = $this->component_word();
        $msg = new user_message(CfgSandboxFixture::user_dev());
        $is_set = $cmp->set_ui_msg_code_id_vars(msg_id::DONE, $msg);
        $ui_msg_id = $cmp->get_ui_msg_code_id_vars();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(msg_id::DONE, $ui_msg_id, $test_name);

        $test_name = 'a word has no message id after the number, so the change is refused and named on the message';
        $wrd = $this->word_math();
        $is_set = $wrd->set_ui_msg_code_id_vars(msg_id::DONE, $msg);
        $ui_msg_id = $wrd->get_ui_msg_code_id_vars();
        $txt = $msg->get_last_message();
        $this->assertFalse($is_set, $test_name);
        $this->assertNull($ui_msg_id, $test_name);
        $this->assertStringContainsString(words::MATH, $txt, $test_name);
    }

    public function test_ui_msg_code_id_exception(): void
    {
        $test_name = 'a developer sets the exception message id of a component';
        $cmp = $this->component_word();
        $msg = new user_message(CfgSandboxFixture::user_dev());
        $is_set = $cmp->set_ui_msg_code_id_exception(msg_id::ERROR_TEXT, $msg);
        $ui_msg_id = $cmp->get_ui_msg_code_id_exception();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(msg_id::ERROR_TEXT, $ui_msg_id, $test_name);

        $test_name = 'a word has no exception message id, so the change is refused and named on the message';
        $wrd = $this->word_math();
        $is_set = $wrd->set_ui_msg_code_id_exception(msg_id::ERROR_TEXT, $msg);
        $ui_msg_id = $wrd->get_ui_msg_code_id_exception();
        $txt = $msg->get_last_message();
        $this->assertFalse($is_set, $test_name);
        $this->assertNull($ui_msg_id, $test_name);
        $this->assertStringContainsString(words::MATH, $txt, $test_name);
    }

    public function test_ui_msg_value_exception(): void
    {
        $test_name = 'a developer sets zero as the value that selects the exception message of a component';
        $cmp = $this->component_word();
        $msg = new user_message(CfgSandboxFixture::user_dev());
        $is_set = $cmp->set_ui_msg_value_exception(0.0, $msg);
        $ui_val = $cmp->get_ui_msg_value_exception();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(0.0, $ui_val, $test_name);

        $test_name = 'a word has no exception value, so the change is refused and named on the message';
        $wrd = $this->word_math();
        $is_set = $wrd->set_ui_msg_value_exception(0.0, $msg);
        $ui_val = $wrd->get_ui_msg_value_exception();
        $txt = $msg->get_last_message();
        $this->assertFalse($is_set, $test_name);
        $this->assertNull($ui_val, $test_name);
        $this->assertStringContainsString(words::MATH, $txt, $test_name);
    }

    public function test_is_formula_word(): void
    {
        $test_name = 'a formula link word represents the formula with the same name';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $frm = new formula($usr);
        $frm->set(formula_names::INCREASE_ID, formula_names::INCREASE);
        $wrd = $this->word_formula_link($msg);
        $this->assertTrue($wrd->is_formula_word($frm, $msg), $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a word without the formula link type does not represent the formula with the same name';
        $wrd = new word($usr);
        $wrd->set_name(formula_names::INCREASE);
        $this->assertFalse($wrd->is_formula_word($frm, $msg), $test_name);

        $test_name = 'two formula link words with the same name are reported';
        $wrd = $this->word_formula_link($msg);
        $wrd_frm = $this->word_formula_link($msg);
        $is_same = $wrd->is_formula_word($wrd_frm, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_same, $test_name);
        $this->assertSame(msg_id::NAME_ALREADY_EXISTS, $err_id, $test_name);
    }

    public function test_set_protection(): void
    {
        $test_name = 'the protection is set by its code id';
        $wrd = $this->word_math();
        $wrd->set_protection(protection_types::ADMIN);
        $ptc_id = $wrd->protection_id();
        $this->assertSame(protection_types::ADMIN_ID, $ptc_id, $test_name);

        $test_name = 'without a code id the protection is removed';
        $wrd->set_protection(null);
        $ptc_id = $wrd->protection_id();
        $this->assertNull($ptc_id, $test_name);
    }

    public function test_protection_type_code_id(): void
    {
        $test_name = 'the protection code id is the code id of the set protection';
        $wrd = $this->word_math();
        $wrd->set_protection(protection_types::ADMIN);
        $code_id = $wrd->protection_type_code_id();
        $this->assertSame(protection_types::ADMIN, $code_id, $test_name);

        $test_name = 'a word without protection has no protection code id';
        $wrd = $this->word_math();
        $code_id = $wrd->protection_type_code_id();
        $this->assertSame('', $code_id, $test_name);
    }

    public function test_protection_type_name(): void
    {
        $test_name = 'the protection name is the name of the set protection';
        $wrd = $this->word_math();
        $wrd->set_protection(protection_types::ADMIN);
        $name = $wrd->protection_type_name();
        $this->assertSame(protection_types::ADMIN_NAME, $name, $test_name);

        $test_name = 'a word without protection shows the name of the default protection';
        $wrd = $this->word_math();
        $name = $wrd->protection_type_name();
        $this->assertSame(protection_types::NO_PROTECT_NAME, $name, $test_name);
    }

    public function test_share_type_name(): void
    {
        $test_name = 'the share name is the name of the set share type';
        $wrd = $this->word_math();
        $wrd->set_share(share_types::PERSONAL);
        $name = $wrd->share_type_name();
        $this->assertSame(share_types::PERSONAL_NAME, $name, $test_name);

        $test_name = 'a word without share type shows the name of the default public share type';
        $wrd = $this->word_math();
        $name = $wrd->share_type_name();
        $this->assertSame(share_types::PUBLIC_NAME, $name, $test_name);
    }

    public function test_log_upd_link(): void
    {
        $test_name = 'the update of a link by its owner is logged for the standard table';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $trp = CfgSandboxFixture::triple($usr);
        $trp->set_owner_id(users::SYSTEM_TEST_ID);
        $log = $trp->log_upd_link($msg);
        $tbl = $log->table();
        $this->assertSame(change_tables::TRIPLE, $tbl, $test_name);

        $test_name = 'the update of a link of another owner is logged for the user table';
        $trp = CfgSandboxFixture::triple($usr);
        $trp->set_owner_id(users::DEV_ID);
        $log = $trp->log_upd_link($msg);
        $tbl = $log->table();
        $this->assertSame(change_tables::TRIPLE_USR, $tbl, $test_name);
    }

    public function test_sql_insert_key_field(): void
    {
        $test_name = 'the base sandbox has no key field insert and reports the missing overwrite';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $sc = new sql_creator();
        $qp = new sql_par(word::class);
        $fvt_lst = new sql_par_field_list();
        new sandbox($usr)->sql_insert_key_field($sc, $qp, $fvt_lst, word_fields::FLD_ID, $msg);
        $warn_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::MISSING_FUNCTION_OVERWRITE, $warn_id, $test_name);
        $msg->reset();

        $test_name = 'the base sandbox adds no sql to the given statement';
        $qp_out = new sandbox($usr)->sql_insert_key_field($sc, $qp, $fvt_lst, word_fields::FLD_ID, $msg);
        $sql = $qp_out->sql;
        $this->assertSame('', $sql, $test_name);
    }

    public function test_db_fields_all(): void
    {
        $test_name = 'all database fields of a word include its name';
        $fields = $this->word_math()->db_fields_all();
        $this->assertContains(word_fields::FLD_NAME, $fields, $test_name);

        // the set_system_cache of setUp only counts the error, so that it needs no database (see log_msg)
        $test_name = 'the base sandbox has no database fields and reports the missing overwrite';
        global $sys;
        $fields = new sandbox(CfgSandboxFixture::user())->db_fields_all();
        $err_cnt = $sys->errors;
        $this->assertSame([], $fields, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_db_fields_changed(): void
    {
        $test_name = 'the name of a new word is a changed field';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $fld_lst = $this->word_math()->db_fields_changed(new word($usr), $msg);
        $fld_names = $fld_lst->names();
        $this->assertSame([word_fields::FLD_NAME], $fld_names, $test_name);

        $test_name = 'the base sandbox has no changed fields and reports the missing overwrite';
        $fld_lst = new sandbox($usr)->db_fields_changed(new sandbox($usr), $msg);
        $fld_names = $fld_lst->names();
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame([], $fld_names, $test_name);
        $this->assertSame(msg_id::MISSING_FUNCTION_OVERWRITE, $err_id, $test_name);
    }

    public function test_load_sql_by_name(): void
    {
        $test_name = 'a word is selected by its name';
        $qp = $this->word_math()->load_sql_by_name(new sql_creator(), words::MATH);
        $sql = $qp->sql;
        $this->assertStringContainsString(word_fields::FLD_NAME, $sql, $test_name);

        // the set_system_cache of setUp only counts the error, so that it needs no database (see log_msg)
        $test_name = 'a reference has no select by name and reports the missing overwrite';
        global $sys;
        $ref = new ref(CfgSandboxFixture::user());
        $qp = $ref->load_sql_by_name(new sql_creator(), words::MATH);
        $sql = $qp->sql;
        $err_cnt = $sys->errors;
        $this->assertSame('', $sql, $test_name);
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
     * @param user_message $msg to collect the problems of setting the phrase type
     * @return word the word of the formula increase with the formula link phrase type
     */
    private function word_formula_link(user_message $msg): word
    {
        $wrd = new word(CfgSandboxFixture::user());
        $wrd->set_name(formula_names::INCREASE);
        $wrd->set_type(phrase_types::FORMULA_LINK, $msg);
        return $wrd;
    }

    /**
     * @return component the word component of the system test user
     */
    private function component_word(): component
    {
        $cmp = new component(CfgSandboxFixture::user());
        $cmp->set(components::WORD_ID, components::WORD_NAME);
        return $cmp;
    }

}
