<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSandboxNamedTest extends TestCase
{
    // the German name of the word mathematics, which no const class has
    private const string MATH_DE = 'Mathematik';
    // the German description of the word mathematics
    private const string MATH_DE_COM = 'Die Mathematik ist ein Wissensgebiet der Zahlen und Formeln';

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
        $test_name = 'a word has a name as unique key';
        $wrd = $this->word_math();
        $this->assertTrue($wrd->is_named_obj(), $test_name);

        $test_name = 'a view relation is identified by its linked views and not by a name';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $this->assertFalse($mrl->is_named_obj(), $test_name);
    }

    public function test_is_similar_named(): void
    {
        $test_name = 'the same word is similar';
        $wrd = $this->word_math();
        $wrd_other = $this->word_math();
        $this->assertTrue($wrd->is_similar_named($wrd_other), $test_name);

        $test_name = 'a formula link word is similar to the formula with the same name, because both are terms';
        $usr = CfgSandboxFixture::user();
        $wrd_frm = new word($usr);
        $wrd_frm->set_name(formula_names::INCREASE);
        $frm = new formula($usr);
        $frm->set(formula_names::INCREASE_ID, formula_names::INCREASE);
        $this->assertTrue($wrd_frm->is_similar_named($frm), $test_name);

        $test_name = 'a word with another name is not similar';
        $wrd_pi = CfgSandboxFixture::word($usr, word_names::PI_ID, word_names::PI);
        $this->assertFalse($wrd->is_similar_named($wrd_pi), $test_name);

        $test_name = 'a formula with another name is not similar';
        $this->assertFalse($wrd->is_similar_named($frm), $test_name);

        $test_name = 'no object is not similar';
        $this->assertFalse($wrd->is_similar_named(null), $test_name);
    }

    public function test_is_similar_std(): void
    {
        $test_name = 'a word with the same name is similar';
        $wrd = $this->word_math();
        $wrd_other = new word(CfgSandboxFixture::user());
        $wrd_other->set_name(words::MATH);
        $this->assertTrue($wrd->is_similar_std($wrd_other), $test_name);

        $test_name = 'a word with another name has another unique key';
        $wrd_pi = CfgSandboxFixture::word(CfgSandboxFixture::user(), word_names::PI_ID, word_names::PI);
        $this->assertFalse($wrd->is_similar_std($wrd_pi), $test_name);

        $test_name = 'a link has no name, so the base check finds no similar link';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $this->assertFalse($mrl->is_similar_std($mrl), $test_name);
    }

    public function test_is_valid(): void
    {
        $test_name = 'a word with id and name has been added to the database';
        $wrd = $this->word_math();
        $this->assertTrue($wrd->is_valid(), $test_name);

        $test_name = 'a word without id has not been added to the database';
        $wrd = new word(CfgSandboxFixture::user());
        $wrd->set_name(words::MATH);
        $this->assertFalse($wrd->is_valid(), $test_name);
    }

    public function test_db_ready(): void
    {
        $test_name = 'a word with a name can be added to the database';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $wrd = new word($usr);
        $wrd->set_name(words::MATH);
        $this->assertTrue($wrd->db_ready($msg), $test_name);

        $test_name = 'a word without id and name cannot be added and the missing id and name is reported';
        $wrd = new word($usr);
        $is_ready = $wrd->db_ready($msg);
        $err_id = $msg->msg_id_lst[0];
        $this->assertFalse($is_ready, $test_name);
        $this->assertSame(msg_id::ID_AND_NAME_MISSING, $err_id, $test_name);
    }

    public function test_name_or_null(): void
    {
        $test_name = 'the name of a named word is its name';
        $wrd = $this->word_math();
        $name = $wrd->name_or_null();
        $this->assertSame(words::MATH, $name, $test_name);

        $test_name = 'a word without name has no name';
        $wrd = new word(CfgSandboxFixture::user());
        $name = $wrd->name_or_null();
        $this->assertNull($name, $test_name);
    }

    public function test_no_id_but_name(): void
    {
        $test_name = 'a word with a name but without id is found by its name';
        $wrd = new word(CfgSandboxFixture::user());
        $wrd->set_name(words::MATH);
        $this->assertTrue($wrd->no_id_but_name(), $test_name);

        $test_name = 'a word with an id is found by its id';
        $wrd = $this->word_math();
        $this->assertFalse($wrd->no_id_but_name(), $test_name);

        $test_name = 'a word without id and name cannot be found by its name';
        $wrd = new word(CfgSandboxFixture::user());
        $this->assertFalse($wrd->no_id_but_name(), $test_name);
    }

    public function test_msg_id_already_used(): void
    {
        $test_name = 'the text for a name that is already used names the word';
        $wrd = $this->word_math();
        $txt = $wrd->msg_id_already_used();
        $this->assertStringContainsString(words::MATH, $txt, $test_name);

        $test_name = 'a value has no name, so the missing overwrite is logged';
        global $sys;
        $val = new value(CfgSandboxFixture::user());
        $val->msg_id_already_used();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_id_used_msg(): void
    {
        $test_name = 'a word whose name is already used is reported';
        $wrd = $this->word_math();
        $wrd_other = $this->word_math();
        $msg = $wrd->id_used_msg($wrd_other);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::NAME_ALREADY_EXISTS, $err_id, $test_name);

        $test_name = 'a used name stops the add of the word';
        $wrd_pi = CfgSandboxFixture::word(CfgSandboxFixture::user(), word_names::PI_ID, word_names::PI);
        $msg = $wrd->id_used_msg($wrd_pi);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_merged_info_message(): void
    {
        $test_name = 'the merge with the standard word of the same name is an info for the user';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $wrd = $this->word_math();
        $wrd_add = new word($usr);
        $wrd_add->set_name(words::MATH);
        $is_ok = $wrd->merged_info_message($wrd_add, $msg);
        $info_id = $msg->msg_var_lst[0][0];
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame(msg_id::MERGED_BY_NAME_WITH_STANDARD_OBJECT, $info_id, $test_name);

        $test_name = 'the merge info does not hide an earlier problem';
        $msg = new user_message($usr);
        $msg->add_id(msg_id::ID_AND_NAME_MISSING);
        $this->assertFalse($wrd->merged_info_message($wrd_add, $msg), $test_name);
    }

    public function test_set_translation(): void
    {
        $test_name = 'the name and the description of a word are set from the translation';
        $wrd = $this->word_math();
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = self::MATH_DE;
        $trl->description = self::MATH_DE_COM;
        $wrd->set_translation($trl);
        $name = $wrd->name();
        $this->assertSame(self::MATH_DE, $name, $test_name);
        $this->assertSame(self::MATH_DE_COM, $wrd->description, $test_name);

        $test_name = 'a translation without description leaves the word without description';
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = self::MATH_DE;
        $wrd->set_translation($trl);
        $this->assertNull($wrd->description, $test_name);
    }

    public function test_translation_from_row(): void
    {
        $test_name = 'the texts of a word are read from the translation row';
        $wrd = $this->word_math();
        $db_row = [
            language::FLD_ID => languages::TRANSLATE_ID,
            word_fields::FLD_NAME => self::MATH_DE,
            fields::FLD_DESCRIPTION => self::MATH_DE_COM,
            word_fields::FLD_PLURAL => self::MATH_DE,
        ];
        $trl = $wrd->translation_from_row($db_row);
        $this->assertSame(languages::TRANSLATE_ID, $trl->lan_id, $test_name);
        $this->assertSame(self::MATH_DE, $trl->name, $test_name);
        $this->assertSame(self::MATH_DE_COM, $trl->description, $test_name);

        $test_name = 'a value has no texts, so only the language is read from the row';
        $val = new value(CfgSandboxFixture::user());
        $trl = $val->translation_from_row($db_row);
        $this->assertSame(languages::TRANSLATE_ID, $trl->lan_id, $test_name);
        $this->assertNull($trl->name, $test_name);
    }

    public function test_translation_db_fields(): void
    {
        $test_name = 'the name, the description and the plural of a word can be translated';
        $wrd = $this->word_math();
        $fld_lst = $wrd->translation_db_fields();
        $exp = [word_fields::FLD_NAME, fields::FLD_DESCRIPTION, word_fields::FLD_PLURAL];
        $this->assertSame($exp, $fld_lst, $test_name);

        $test_name = 'a value has no field to translate';
        $val = new value(CfgSandboxFixture::user());
        $fld_lst = $val->translation_db_fields();
        $this->assertSame([], $fld_lst, $test_name);
    }

    /**
     * @return word the word mathematics of the system test user
     */
    private function word_math(): word
    {
        return CfgSandboxFixture::word(CfgSandboxFixture::user(), words::MATH_ID, words::MATH);
    }

}
