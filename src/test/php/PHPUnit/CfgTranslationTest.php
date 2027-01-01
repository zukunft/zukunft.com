<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link_named;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\phrase_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

/**
 * the translation functions of each backend class that declares them, tested on an object of that class
 * a plain sandbox or named link stands for its own functions, because each child overwrites them
 */
final class CfgTranslationTest extends TestCase
{
    // the German name of the word mathematics, which no const class has
    private const string MATH_DE = 'Mathematik';
    // the German description of the word mathematics, which no const class has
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

    public function test_translation_fields_of_sandbox_and_named(): void
    {
        $test_name = 'an object without texts has no json field to translate';
        $fld_lst = $this->plain_sandbox()->translation_fields();
        $this->assertSame([], $fld_lst, $test_name);

        $test_name = 'the name of an object without texts is not translated';
        $fld_lst = $this->plain_sandbox()->translation_fields();
        $this->assertNotContains(json_fields::NAME, $fld_lst, $test_name);

        $test_name = 'the name and the description of a view can be translated';
        $msk = CfgSandboxFixture::view(CfgSandboxFixture::user(), views::WORD_ID, views::WORD_NAME);
        $fld_lst = $msk->translation_fields();
        $this->assertSame(translation::JSON_FIELDS, $fld_lst, $test_name);

        $test_name = 'a view has no plural to translate';
        $fld_lst = $msk->translation_fields();
        $this->assertNotContains(json_fields::PLURAL, $fld_lst, $test_name);
    }

    public function test_translation_fields_of_links(): void
    {
        $test_name = 'only the description of a link can be translated';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $fld_lst = $mrl->translation_fields();
        $this->assertSame([json_fields::DESCRIPTION], $fld_lst, $test_name);

        $test_name = 'a link has no name to translate';
        $fld_lst = $mrl->translation_fields();
        $this->assertNotContains(json_fields::NAME, $fld_lst, $test_name);

        $test_name = 'the name and the description of a named link can be translated';
        $fld_lst = $this->plain_named_link()->translation_fields();
        $this->assertSame(translation::JSON_FIELDS, $fld_lst, $test_name);

        $test_name = 'a named link has no plural to translate';
        $fld_lst = $this->plain_named_link()->translation_fields();
        $this->assertNotContains(json_fields::PLURAL, $fld_lst, $test_name);

        $test_name = 'a triple translates also its plural';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $fld_lst = $trp->translation_fields();
        $exp = [json_fields::NAME, json_fields::DESCRIPTION, json_fields::PLURAL];
        $this->assertSame($exp, $fld_lst, $test_name);

        $test_name = 'the linked phrases of a triple are not translated';
        $fld_lst = $trp->translation_fields();
        $this->assertNotContains(json_fields::FROM, $fld_lst, $test_name);
    }

    public function test_translation_fields_of_word_group_and_value(): void
    {
        $test_name = 'a word translates also its plural';
        $wrd = $this->word_math();
        $fld_lst = $wrd->translation_fields();
        $exp = [json_fields::NAME, json_fields::DESCRIPTION, json_fields::PLURAL];
        $this->assertSame($exp, $fld_lst, $test_name);

        $test_name = 'the type of a word is not translated';
        $fld_lst = $wrd->translation_fields();
        $this->assertNotContains(json_fields::TYPE_NAME, $fld_lst, $test_name);

        $test_name = 'the name and the description of a group can be translated';
        $grp = new group(CfgSandboxFixture::user());
        $fld_lst = $grp->translation_fields();
        $this->assertSame(translation::JSON_FIELDS, $fld_lst, $test_name);

        $test_name = 'a group has no plural to translate';
        $fld_lst = $grp->translation_fields();
        $this->assertNotContains(json_fields::PLURAL, $fld_lst, $test_name);

        $test_name = 'a value has no json field to translate';
        $val = new value(CfgSandboxFixture::user());
        $fld_lst = $val->translation_fields();
        $this->assertSame([], $fld_lst, $test_name);

        $test_name = 'the number of a value is not translated';
        $fld_lst = $val->translation_fields();
        $this->assertNotContains(json_fields::NUMBER, $fld_lst, $test_name);
    }

    public function test_translation_db_fields(): void
    {
        $test_name = 'an object without texts has no database field to translate';
        $fld_lst = $this->plain_sandbox()->translation_db_fields();
        $this->assertSame([], $fld_lst, $test_name);

        $test_name = 'the description field of an object without texts is not translated';
        $fld_lst = $this->plain_sandbox()->translation_db_fields();
        $this->assertNotContains(fields::FLD_DESCRIPTION, $fld_lst, $test_name);

        $test_name = 'the name and the description field of a view can be translated';
        $msk = CfgSandboxFixture::view(CfgSandboxFixture::user(), views::WORD_ID, views::WORD_NAME);
        $fld_lst = $msk->translation_db_fields();
        $this->assertSame([view_fields::FLD_NAME, fields::FLD_DESCRIPTION], $fld_lst, $test_name);

        $test_name = 'the type field of a view is not translated';
        $fld_lst = $msk->translation_db_fields();
        $this->assertNotContains(view_fields::FLD_TYPE, $fld_lst, $test_name);

        $test_name = 'the name and the description field of a group can be translated';
        $grp = new group(CfgSandboxFixture::user());
        $fld_lst = $grp->translation_db_fields();
        $this->assertSame([group_fields::FLD_NAME, fields::FLD_DESCRIPTION], $fld_lst, $test_name);

        $test_name = 'the id field of a group is not translated';
        $fld_lst = $grp->translation_db_fields();
        $this->assertNotContains(group_fields::FLD_ID, $fld_lst, $test_name);

        $test_name = 'a value has no database field to translate';
        $val = new value(CfgSandboxFixture::user());
        $fld_lst = $val->translation_db_fields();
        $this->assertSame([], $fld_lst, $test_name);

        $test_name = 'the group name field of a value is not translated';
        $fld_lst = $val->translation_db_fields();
        $this->assertNotContains(group_fields::FLD_NAME, $fld_lst, $test_name);

        $test_name = 'the plural field of a word can be translated';
        $wrd = $this->word_math();
        $fld_lst = $wrd->translation_db_fields();
        $this->assertContains(word_fields::FLD_PLURAL, $fld_lst, $test_name);

        $test_name = 'the phrase type field of a word is not translated';
        $fld_lst = $wrd->translation_db_fields();
        $this->assertNotContains(phrase_fields::FLD_TYPE, $fld_lst, $test_name);
    }

    public function test_translation_from_row(): void
    {
        $test_name = 'an object without texts reads the language of the row';
        $db_row = [language::FLD_ID => languages::TRANSLATE_ID, fields::FLD_DESCRIPTION => self::MATH_DE_COM];
        $trl = $this->plain_sandbox()->translation_from_row($db_row);
        $this->assertSame(languages::TRANSLATE_ID, $trl->lan_id, $test_name);

        $test_name = 'an object without texts reads no description of the row';
        $trl = $this->plain_sandbox()->translation_from_row($db_row);
        $this->assertNull($trl->description, $test_name);

        $test_name = 'a value reads the language of the row';
        $val = new value(CfgSandboxFixture::user());
        $trl = $val->translation_from_row($db_row);
        $this->assertSame(languages::TRANSLATE_ID, $trl->lan_id, $test_name);

        $test_name = 'a value reads no description of the row';
        $trl = $val->translation_from_row($db_row);
        $this->assertNull($trl->description, $test_name);
    }

    public function test_set_translation(): void
    {
        $test_name = 'a translation keeps an object without texts in the default language';
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = self::MATH_DE;
        $dbo = $this->plain_sandbox();
        $dbo->set_translation($trl);
        $this->assertSame(languages::DEFAULT_ID, $dbo->lan_id, $test_name);

        $test_name = 'a translation does not turn an object without texts into a translation';
        $dbo = $this->plain_sandbox();
        $dbo->set_translation($trl);
        $is_trl = $dbo->is_translation();
        $this->assertFalse($is_trl, $test_name);

        $test_name = 'a translation keeps the number of a value';
        $val = new value(CfgSandboxFixture::user());
        $val->set_number(values::PI);
        $val->set_translation($trl);
        $num = $val->number();
        $this->assertSame(values::PI, $num, $test_name);

        $test_name = 'a translation gives a value without phrases no name';
        $val = new value(CfgSandboxFixture::user());
        $val->set_translation($trl);
        $name = $val->name();
        $this->assertSame('', $name, $test_name);
    }

    public function test_translation_log_field(): void
    {
        $test_name = 'the removal of a word translation without name is logged by its description';
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->description = self::MATH_DE_COM;
        $wrd_de = $this->word_math()->translation_object($trl);
        $fld = $wrd_de->translation_log_field();
        $this->assertSame(fields::FLD_DESCRIPTION, $fld, $test_name);

        $test_name = 'the removal of a word translation with a name is logged by its name';
        $wrd_de = $this->word_math()->translation_object($this->math_de());
        $fld = $wrd_de->translation_log_field();
        $this->assertSame(word_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'the removal of a translation of a link without name is logged by its description';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $fld = $mrl->translation_log_field();
        $this->assertSame(fields::FLD_DESCRIPTION, $fld, $test_name);

        $test_name = 'the removal of a translation of a named link is logged by its name';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $fld = $trp->translation_log_field();
        $this->assertSame(triple_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a removed row of a multi key object is logged by the name field of its child';
        $val = $this->value_with_name_field();
        $fld = $val->translation_log_field();
        $this->assertSame(group_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a value has no name field, which is logged as a missing overwrite';
        global $sys;
        $val = new value(CfgSandboxFixture::user());
        $val->translation_log_field();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_translation_log_text(): void
    {
        $test_name = 'the log of a removed word translation without name shows its description';
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->description = self::MATH_DE_COM;
        $wrd_de = $this->word_math()->translation_object($trl);
        $txt = $wrd_de->translation_log_text();
        $this->assertSame(self::MATH_DE_COM, $txt, $test_name);

        $test_name = 'the log of a removed word translation with a name shows its name';
        $wrd_de = $this->word_math()->translation_object($this->math_de());
        $txt = $wrd_de->translation_log_text();
        $this->assertSame(self::MATH_DE, $txt, $test_name);

        $test_name = 'the log of a removed link translation shows its description';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $mrl->description = views::TABLE_COM;
        $txt = $mrl->translation_log_text();
        $this->assertSame(views::TABLE_COM, $txt, $test_name);

        $test_name = 'the log of a removed link translation without description shows nothing';
        $mrl = CfgSandboxFixture::view_relation(CfgSandboxFixture::user());
        $txt = $mrl->translation_log_text();
        $this->assertNull($txt, $test_name);

        $test_name = 'the log of a removed value row shows the name of its phrases';
        $usr = CfgSandboxFixture::user();
        $val = new value($usr);
        $val->set_phrase_lst(CfgFormulaFixture::phrase_list($usr, [$this->word_math()]));
        $txt = $val->translation_log_text();
        $this->assertSame(words::MATH, $txt, $test_name);

        $test_name = 'the log of a removed value row without phrases shows an empty name';
        $val = new value(CfgSandboxFixture::user());
        $txt = $val->translation_log_text();
        $this->assertSame('', $txt, $test_name);
    }

    /**
     * @return sandbox a sandbox object without child, which has no texts to translate
     */
    private function plain_sandbox(): sandbox
    {
        return new sandbox(CfgSandboxFixture::user());
    }

    /**
     * @return sandbox_link_named a named link without child e.g. without the plural of a triple
     */
    private function plain_named_link(): sandbox_link_named
    {
        return new sandbox_link_named(CfgSandboxFixture::user());
    }

    /**
     * @return word the word mathematics of the system test user
     */
    private function word_math(): word
    {
        return CfgSandboxFixture::word(CfgSandboxFixture::user(), words::MATH_ID, words::MATH);
    }

    /**
     * @return translation the German name and description of the word mathematics
     */
    private function math_de(): translation
    {
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = self::MATH_DE;
        $trl->description = self::MATH_DE_COM;
        return $trl;
    }

    /**
     * @return value a value whose child names the group name as its name field, which no value class does
     */
    private function value_with_name_field(): value
    {
        return new class (CfgSandboxFixture::user()) extends value {
            function name_field(): string
            {
                return group_fields::FLD_NAME;
            }
        };
    }

}
