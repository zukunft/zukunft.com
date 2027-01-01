<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_typed;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\source_types;
use Zukunft\ZukunftCom\main\php\shared\enum\user_types;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;

/**
 * the type functions of each backend class that declares them, tested on an object of that class
 */
final class CfgObjectTypeTest extends TestCase
{
    // a ref type id that ref_types.csv does not have
    private const int UNKNOWN_TYPE_ID = 999;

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

    public function test_set_type_of_source_component_and_formula(): void
    {
        $test_name = 'the source type is set by its code id';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $src = new source($usr);
        $is_set = $src->set_type(source_types::XBRL, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(source_types::XBRL_ID, $src->type_id, $test_name);

        $test_name = 'an unknown source type is reported';
        $is_set = $src->set_type(words::MATH, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::SOURCE_TYPE_NOT_FOUND, $err_id, $test_name);

        $test_name = 'the component type is set by its code id';
        $msg = new user_message($usr);
        $cmp = new component($usr);
        $is_set = $cmp->set_type(component_types::PHRASE_NAME, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(component_types::PHRASE_NAME_ID, $cmp->type_id, $test_name);

        $test_name = 'an unknown component type is reported';
        $is_set = $cmp->set_type(words::MATH, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::COMPONENT_TYPE_NOT_FOUND, $err_id, $test_name);

        $test_name = 'the formula type is set by its code id';
        $msg = new user_message($usr);
        $frm = new formula($usr);
        $is_set = $frm->set_type(formula_types::CALC, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(formula_types::CALC_ID, $frm->type_id, $test_name);

        $test_name = 'an unknown formula type is reported';
        $is_set = $frm->set_type(words::MATH, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::FORMULA_TYPE_NOT_FOUND, $err_id, $test_name);
    }

    public function test_set_type_of_view_word_and_triple(): void
    {
        $test_name = 'the view type is set by its code id';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $msk = CfgSandboxFixture::view($usr, views::WORD_ID, views::WORD_NAME);
        $is_set = $msk->set_type(view_types::DEFAULT, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(view_types::DEFAULT_ID, $msk->type_id, $test_name);

        $test_name = 'an unknown view type is reported';
        $is_set = $msk->set_type(words::MATH, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::VIEW_TYPE_NOT_FOUND, $err_id, $test_name);

        $test_name = 'the phrase type of a word is set by its code id';
        $msg = new user_message($usr);
        $wrd = $this->word_math($usr);
        $is_set = $wrd->set_type(phrase_types::MEASURE, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(phrase_types::MEASURE_ID, $wrd->type_id, $test_name);

        $test_name = 'an unknown phrase type of a word is reported';
        $is_set = $wrd->set_type(words::MATH, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::PHRASE_TYPE_NOT_FOUND, $err_id, $test_name);

        $test_name = 'the phrase type of a triple is set by its code id';
        $msg = new user_message($usr);
        $trp = CfgSandboxFixture::triple($usr);
        $is_set = $trp->set_type(phrase_types::MEASURE, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(phrase_types::MEASURE_ID, $trp->type_id, $test_name);

        $test_name = 'an unknown phrase type of a triple is reported';
        $is_set = $trp->set_type(words::MATH, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::PHRASE_TYPE_NOT_FOUND, $err_id, $test_name);
    }

    public function test_set_type_of_typed_object_user_and_job(): void
    {
        $test_name = 'a typed object without child cannot set a type';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $is_set = $this->plain_typed($usr)->set_type(phrase_types::MEASURE, $msg);
        $this->assertFalse($is_set, $test_name);

        $test_name = 'a typed object without child reports the missing overwrite';
        $msg = new user_message($usr);
        $this->plain_typed($usr)->set_type(phrase_types::MEASURE, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::MISSING_OVERWRITE, $err_id, $test_name);

        $test_name = 'the user type is set by a requesting user who may set types';
        global $sys;
        $msg = new user_message($usr);
        $imp_usr = new user();
        $imp_usr->set_type(user_types::GUEST, $msg);
        $typ_id = $sys->typ_lst->usr_typ->id(user_types::GUEST);
        $this->assertSame($typ_id, $imp_usr->type_id, $test_name);

        $test_name = 'a requesting user without the right to set types is reported';
        $msg = new user_message(CfgSandboxFixture::user_ip_only());
        $imp_usr = new user();
        $imp_usr->set_type(user_types::GUEST, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertNull($imp_usr->type_id, $test_name);
        $this->assertSame(msg_id::USER_NO_IMPORT_PRIVILEGES, $err_id, $test_name);

        $test_name = 'the job type is set by its code id';
        $msg = new user_message($usr);
        $job = new job($usr);
        $job->set_type(job_types::VALUE_UPDATE, $usr);
        $typ_id = $job->type_id($msg);
        $this->assertSame(job_types::VALUE_UPDATE_ID, $typ_id, $test_name);

        $test_name = 'a user without the right to set types cannot change the job type';
        $job->set_type(job_types::DB_CLEANUP, CfgSandboxFixture::user_ip_only());
        $typ_id = $job->type_id($msg);
        $this->assertSame(job_types::VALUE_UPDATE_ID, $typ_id, $test_name);
    }

    public function test_set_type_id(): void
    {
        $test_name = 'the job type id is set by a user who may set types';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $job = new job($usr);
        $is_set = $job->set_type_id(job_types::DB_CLEANUP_ID, $msg);
        $typ_id = $job->type_id($msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(job_types::DB_CLEANUP_ID, $typ_id, $test_name);

        $test_name = 'a user without the right to set types cannot change the job type id';
        $msg = new user_message(CfgSandboxFixture::user_ip_only());
        $is_set = $job->set_type_id(job_types::VALUE_UPDATE_ID, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::NOT_ALLOWED_TO, $err_id, $test_name);

        $test_name = 'the type id of a term is set on its word';
        $msg = new user_message($usr);
        $trm = $this->word_math($usr)->term();
        $is_set = $trm->set_type_id(phrase_types::MEASURE_ID, $msg);
        $typ_id = $trm->type_id($msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(phrase_types::MEASURE_ID, $typ_id, $test_name);

        $test_name = 'a user without the right to set types cannot set the type id of a term';
        $msg = new user_message(CfgSandboxFixture::user_ip_only());
        $is_set = $trm->set_type_id(phrase_types::MEASURE_ID, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::NOT_ALLOWED_TO, $err_id, $test_name);
    }

    public function test_set_type_id_of_triple_and_word(): void
    {
        $test_name = 'the type id of a triple is set by a user who may set types';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $trp = CfgSandboxFixture::triple($usr);
        $is_set = $trp->set_type_id(phrase_types::MEASURE_ID, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(phrase_types::MEASURE_ID, $trp->type_id, $test_name);

        $test_name = 'a user without the right to set types cannot set the type id of a triple';
        $msg = new user_message(CfgSandboxFixture::user_ip_only());
        $trp = CfgSandboxFixture::triple($usr);
        $is_set = $trp->set_type_id(phrase_types::MEASURE_ID, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::NOT_ALLOWED_TO, $err_id, $test_name);
        $this->assertNull($trp->type_id, $test_name);

        $test_name = 'the type id of a word is set by a user who may set types';
        $msg = new user_message($usr);
        $wrd = $this->word_math($usr);
        $is_set = $wrd->set_type_id(phrase_types::MEASURE_ID, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(phrase_types::MEASURE_ID, $wrd->type_id, $test_name);

        $test_name = 'a user without the right to set types cannot set the type id of a word';
        $msg = new user_message(CfgSandboxFixture::user_ip_only());
        $wrd = $this->word_math($usr);
        $is_set = $wrd->set_type_id(phrase_types::MEASURE_ID, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::NOT_ALLOWED_TO, $err_id, $test_name);
        $this->assertNull($wrd->type_id, $test_name);
    }

    public function test_set_type_by_name(): void
    {
        $test_name = 'the phrase type of a word is set by its name';
        global $sys;
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $wrd = $this->word_math($usr);
        $lst = $sys->typ_lst->phr_typ;
        $typ_id = $lst->id(phrase_types::MATH_CONST);
        $is_set = $wrd->set_type_by_name(phrase_types::MATH_CONST_NAME, $lst, msg_id::PHRASE_TYPE_NOT_FOUND, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame($typ_id, $wrd->type_id, $test_name);

        $test_name = 'an unknown phrase type name is reported and removes the type of the word';
        $is_set = $wrd->set_type_by_name(words::MATH, $lst, msg_id::PHRASE_TYPE_NOT_FOUND, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::PHRASE_TYPE_NOT_FOUND, $err_id, $test_name);
        $this->assertNull($wrd->type_id, $test_name);
    }

    public function test_type(): void
    {
        $test_name = 'the type of an element is the class of its object';
        $usr = CfgSandboxFixture::user();
        $elm = new element($usr);
        $elm->obj = $this->word_math($usr);
        $cls = $elm->type();
        $this->assertSame(word::class, $cls, $test_name);

        $test_name = 'an element without object has no type';
        $elm = new element($usr);
        $cls = $elm->type();
        $this->assertSame('', $cls, $test_name);

        $test_name = 'the type of a ref is its ref type';
        global $sys;
        $ref = new ref($usr);
        $ref->set_predicate_id($sys->typ_lst->ref_typ->id(ref_types::WIKIDATA));
        $typ = $ref->type();
        $code_id = $typ->get_code_id();
        $this->assertSame(ref_types::WIKIDATA, $code_id, $test_name);

        $test_name = 'a ref with an unknown ref type id has no type';
        $ref->set_predicate_id(self::UNKNOWN_TYPE_ID);
        $typ = $ref->type();
        $this->assertNull($typ, $test_name);

        $test_name = 'the type of a sql field is the type given for it';
        $fld_lst = new sql_field_list();
        $fld_lst->add_field(word_fields::FLD_ID, words::MATH_ID, sql_par_type::INT);
        $fld_lst->add_field(word_fields::FLD_NAME, words::MATH, sql_par_type::TEXT);
        $par_typ = $fld_lst->type(0);
        $this->assertSame(sql_par_type::INT, $par_typ, $test_name);

        $test_name = 'the type is read by the position, not taken from the first sql field';
        $par_typ = $fld_lst->type(1);
        $this->assertSame(sql_par_type::TEXT, $par_typ, $test_name);
    }

    /**
     * @param user $usr the user who has created the object
     * @return sandbox_typed a typed object without child, which cannot know its type list
     */
    private function plain_typed(user $usr): sandbox_typed
    {
        return new sandbox_typed($usr);
    }

    /**
     * @param user $usr the user who has created the word
     * @return word the word mathematics without type
     */
    private function word_math(user $usr): word
    {
        return CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH);
    }

}
