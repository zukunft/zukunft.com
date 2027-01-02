<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSandboxLinkNamedTest extends TestCase
{
    // the German name of the triple mathematical constant, which no const class has
    private const string MATH_CONST_DE = 'mathematische Konstante';
    // the German description of the triple mathematical constant
    private const string MATH_CONST_DE_COM = 'Eine mathematische Konstante, die sich nie ändert z.B. Pi';
    // the German plural of the triple mathematical constant
    private const string MATH_CONST_DE_PLURAL = 'mathematische Konstanten';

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

    public function test_is_named_obj(): void
    {
        $test_name = 'a triple has a name as unique key';
        $usr = CfgSandboxFixture::user();
        $trp = CfgSandboxFixture::triple($usr);
        $this->assertTrue($trp->is_named_obj(), $test_name);

        $test_name = 'a view relation has no name';
        $mrl = CfgSandboxFixture::view_relation($usr);
        $this->assertFalse($mrl->is_named_obj(), $test_name);
    }

    public function test_cloned_named(): void
    {
        $test_name = 'the clone has the new name, but the id and the linked phrases of the triple';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $trp_other = $trp->cloned_named(triple_names::MATH_CONST_GIVEN);
        $name = $trp_other->name();
        $id = $trp_other->id();
        $from_id = $trp_other->from_id();
        $this->assertSame(triple_names::MATH_CONST_GIVEN, $name, $test_name);
        $this->assertSame(triple_names::MATH_CONST_ID, $id, $test_name);
        $this->assertSame(word_names::CONST_ID, $from_id, $test_name);

        $test_name = 'the cloned triple keeps its name';
        $trp_other = $trp->cloned_named(triple_names::MATH_CONST_GIVEN);
        $name = $trp->name();
        $this->assertSame(triple_names::MATH_CONST, $name, $test_name);
    }

    public function test_name_or_null(): void
    {
        $test_name = 'the name of a named triple is its name';
        $usr = CfgSandboxFixture::user();
        $trp = CfgSandboxFixture::triple($usr);
        $name = $trp->name_or_null();
        $this->assertSame(triple_names::MATH_CONST, $name, $test_name);

        $test_name = 'an excluded triple has no name';
        $trp->exclude();
        $name = $trp->name_or_null();
        $this->assertNull($name, $test_name);

        $test_name = 'a triple without name has no name';
        $trp = new triple($usr);
        $name = $trp->name_or_null();
        $this->assertNull($name, $test_name);
    }

    public function test_no_id_but_name(): void
    {
        $test_name = 'a triple with a name but without id is found by its name';
        $usr = CfgSandboxFixture::user();
        $trp = new triple($usr);
        $trp->set_name(triple_names::MATH_CONST);
        $this->assertTrue($trp->no_id_but_name(), $test_name);

        $test_name = 'a triple with an id is found by its id';
        $trp = CfgSandboxFixture::triple($usr);
        $this->assertFalse($trp->no_id_but_name(), $test_name);
    }

    public function test_is_similar_named(): void
    {
        $test_name = 'the same triple is similar';
        $usr = CfgSandboxFixture::user();
        $trp = CfgSandboxFixture::triple($usr);
        $trp_other = CfgSandboxFixture::triple($usr);
        $this->assertTrue($trp->is_similar_named($trp_other), $test_name);

        $test_name = 'a word with the name of the triple is similar, because both are phrases';
        $wrd = new word($usr);
        $wrd->set_name(triple_names::MATH_CONST);
        $this->assertTrue($trp->is_similar_named($wrd), $test_name);

        $test_name = 'a word with another name is not similar';
        $wrd = CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH);
        $this->assertFalse($trp->is_similar_named($wrd), $test_name);

        $test_name = 'no object is not similar';
        $this->assertFalse($trp->is_similar_named(null), $test_name);
    }

    public function test_set_type_by_code_id(): void
    {
        $test_name = 'the phrase type is set by its code id';
        global $sys;
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $trp = CfgSandboxFixture::triple($usr);
        $lst = $sys->typ_lst->phr_typ;
        $typ_id = $lst->id(phrase_types::MATH_CONST);
        $is_set = $trp->set_type_by_code_id(phrase_types::MATH_CONST, $lst, msg_id::PHRASE_TYPE_NOT_FOUND, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame($typ_id, $trp->type_id, $test_name);

        $test_name = 'without a code id the phrase type is removed';
        $is_set = $trp->set_type_by_code_id(null, $lst, msg_id::PHRASE_TYPE_NOT_FOUND, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertNull($trp->type_id, $test_name);

        $test_name = 'an unknown code id is reported and removes the phrase type';
        $is_set = $trp->set_type_by_code_id(words::MATH, $lst, msg_id::PHRASE_TYPE_NOT_FOUND, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::PHRASE_TYPE_NOT_FOUND, $err_id, $test_name);
        $this->assertNull($trp->type_id, $test_name);

        $test_name = 'a user of whom only the ip is known may not set the phrase type';
        $msg = new user_message(CfgSandboxFixture::user_ip_only());
        $is_set = $trp->set_type_by_code_id(phrase_types::MATH_CONST, $lst, msg_id::PHRASE_TYPE_NOT_FOUND, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::NOT_ALLOWED_TO, $err_id, $test_name);
    }

    public function test_set_type_by_name(): void
    {
        $test_name = 'the phrase type is set by its name';
        global $sys;
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $trp = CfgSandboxFixture::triple($usr);
        $lst = $sys->typ_lst->phr_typ;
        $typ_id = $lst->id(phrase_types::MATH_CONST);
        $is_set = $trp->set_type_by_name(phrase_types::MATH_CONST_NAME, $lst, msg_id::PHRASE_TYPE_NOT_FOUND, $msg);
        $this->assertTrue($is_set, $test_name);
        $this->assertSame($typ_id, $trp->type_id, $test_name);

        $test_name = 'an unknown name is reported and removes the phrase type';
        $is_set = $trp->set_type_by_name(words::MATH, $lst, msg_id::PHRASE_TYPE_NOT_FOUND, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_set, $test_name);
        $this->assertSame(msg_id::PHRASE_TYPE_NOT_FOUND, $err_id, $test_name);
        $this->assertNull($trp->type_id, $test_name);
    }

    public function test_set_translation(): void
    {
        $test_name = 'the name and the description of a triple are set from the translation';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = self::MATH_CONST_DE;
        $trl->description = self::MATH_CONST_DE_COM;
        $trp->set_translation($trl);
        $name = $trp->name();
        $this->assertSame(self::MATH_CONST_DE, $name, $test_name);
        $this->assertSame(self::MATH_CONST_DE_COM, $trp->description, $test_name);

        $test_name = 'a translation without name keeps the name of the triple';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->description = self::MATH_CONST_DE_COM;
        $trp->set_translation($trl);
        $name = $trp->name();
        $this->assertSame(triple_names::MATH_CONST, $name, $test_name);
    }

    public function test_translation_from_row(): void
    {
        $test_name = 'the texts of a triple are read from the translation row';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $db_row = [
            language::FLD_ID => languages::TRANSLATE_ID,
            triple_fields::FLD_NAME => self::MATH_CONST_DE,
            fields::FLD_DESCRIPTION => self::MATH_CONST_DE_COM,
            triple_fields::FLD_PLURAL => self::MATH_CONST_DE_PLURAL,
        ];
        $trl = $trp->translation_from_row($db_row);
        $this->assertSame(self::MATH_CONST_DE, $trl->name, $test_name);
        $this->assertSame(self::MATH_CONST_DE_COM, $trl->description, $test_name);
        $this->assertSame(self::MATH_CONST_DE_PLURAL, $trl->plural, $test_name);

        $test_name = 'a row without name of a triple with a generated name gives a translation without name';
        $db_row[triple_fields::FLD_NAME] = null;
        $trl = $trp->translation_from_row($db_row);
        $this->assertNull($trl->name, $test_name);
    }

    public function test_translation_db_fields(): void
    {
        $test_name = 'the name, the description and the plural of a triple can be translated';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $fld_lst = $trp->translation_db_fields();
        $exp = [triple_fields::FLD_NAME, fields::FLD_DESCRIPTION, triple_fields::FLD_PLURAL];
        $this->assertSame($exp, $fld_lst, $test_name);

        $test_name = 'the linked phrases are no text, so they are not translated';
        $fld_lst = $trp->translation_db_fields();
        $this->assertNotContains(triple_fields::FLD_FROM, $fld_lst, $test_name);
    }

}
