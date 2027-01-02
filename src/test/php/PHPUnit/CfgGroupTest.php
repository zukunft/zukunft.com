<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgGroupTest extends TestCase
{
    // the separator of the phrase ids and names in the group texts, because group uses it as a literal
    private const string SEP = ',';
    // the number of phrases of zh_2019_list()
    private const int ZH_2019_PHRASES = 2;

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        $sys = CfgPhraseFixture::system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    /**
     * @return phrase_list the two prime phrases "Zurich" and "2019"
     */
    private function zh_2019_list(): phrase_list
    {
        $wrd_zh = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $wrd_year = CfgPhraseFixture::typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019);
        $phr_lst = new phrase_list(new user());
        $phr_lst->add($wrd_zh->phrase());
        $phr_lst->add($wrd_year->phrase());
        return $phr_lst;
    }

    /**
     * @param int $count the number of words e.g. group_id::MAIN_PHRASES_STD for a main group
     * @return phrase_list the first words of words::TEST_WORD_IDS
     */
    private function word_list_of(int $count): phrase_list
    {
        $phr_lst = new phrase_list(new user());
        $names = array_slice(words::TEST_WORD_IDS, 0, $count, true);
        foreach ($names as $id => $name) {
            $wrd = CfgPhraseFixture::typed_word($id, $name);
            $phr_lst->add($wrd->phrase());
        }
        return $phr_lst;
    }

    public function test_add_phrase_names(): void
    {
        $test_name = 'the added phrase names are the name of the group';
        $grp = new group(new user());
        $added = $grp->add_phrase_names([word_names::ZH, word_names::CITY]);
        $name = word_names::ZH . self::SEP . word_names::CITY;
        $this->assertTrue($added, $test_name);
        $this->assertSame($name, $grp->name(), $test_name);

        $test_name = 'a phrase name that the group has already is not added';
        $added = $grp->add_phrase_names([word_names::ZH]);
        $this->assertFalse($added, $test_name);

        $test_name = 'an empty list adds no phrase name';
        $added = $grp->add_phrase_names();
        $this->assertFalse($added, $test_name);
    }

    public function test_has_phrase_list(): void
    {
        $test_name = 'a group with phrases has a phrase list';
        $grp = new group(new user());
        $grp->set_phrase_list($this->zh_2019_list());
        $this->assertTrue($grp->has_phrase_list(), $test_name);

        $test_name = 'a new group has no phrase list';
        $grp = new group(new user());
        $this->assertFalse($grp->has_phrase_list(), $test_name);
    }

    public function test_set_id_from_phrase_list(): void
    {
        $test_name = 'the id of the group contains the phrase ids';
        $grp = new group(new user());
        $id = $grp->set_id_from_phrase_list($this->zh_2019_list());
        $grp_id = new group_id();
        $ids = $grp_id->get_array($id);
        $this->assertSame([word_names::ZH_ID, word_names::YEAR_2019_ID], $ids, $test_name);

        $test_name = 'the id of an empty phrase list is zero';
        $grp = new group(new user());
        $id = $grp->set_id_from_phrase_list(new phrase_list(new user()));
        $this->assertSame(0, $id, $test_name);
    }

    public function test_set_phrase_list_with_id(): void
    {
        $test_name = 'the phrases and the given id are set';
        $grp = new group(new user());
        $grp->set_phrase_list_with_id($this->zh_2019_list(), groups::CH_2019_MIO);
        $this->assertSame(groups::CH_2019_MIO, $grp->id(), $test_name);
        $this->assertTrue($grp->has_phrase_list(), $test_name);

        $test_name = 'an empty phrase list sets no phrases';
        $grp = new group(new user());
        $grp->set_phrase_list_with_id(new phrase_list(new user()), 0);
        $this->assertFalse($grp->has_phrase_list(), $test_name);
    }

    public function test_id_or_phrase_list_id(): void
    {
        $test_name = 'without id the id of the phrase list is used';
        $grp = new group(new user());
        $grp->set_phrase_list_with_id($this->zh_2019_list(), 0);
        $id = $grp->id_or_phrase_list_id();
        $grp_id = new group_id();
        $ids = $grp_id->get_array($id);
        $this->assertSame([word_names::ZH_ID, word_names::YEAR_2019_ID], $ids, $test_name);

        $test_name = 'a group without id and phrases keeps the unset id';
        $grp = new group(new user());
        $this->assertSame(0, $grp->id_or_phrase_list_id(), $test_name);
    }

    public function test_id_fvt(): void
    {
        $test_name = 'a main group has one id field';
        $msg = new user_message();
        $grp = new group(new user());
        $grp->set_phrase_list($this->word_list_of(group_id::MAIN_PHRASES_STD));
        $fvt_lst = $grp->id_fvt($msg);
        $this->assertSame([group_fields::FLD_ID], $fvt_lst->names(), $test_name);

        $test_name = 'a prime group has one id field per phrase';
        $grp = new group(new user());
        $grp->set_phrase_list($this->zh_2019_list());
        $fvt_lst = $grp->id_fvt($msg);
        $fld_cnt = count($fvt_lst->names());
        $this->assertSame(self::ZH_2019_PHRASES, $fld_cnt, $test_name);

        $test_name = 'a group without id has no id field and reports the missing id';
        $grp = new group(new user());
        $fvt_lst = $grp->id_fvt($msg);
        $this->assertSame([], $fvt_lst->names(), $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_id_fvt_main(): void
    {
        $test_name = 'the main id fields are one field per phrase';
        $msg = new user_message();
        $grp = new group(new user());
        $grp->set_phrase_list($this->word_list_of(group_id::MAIN_PHRASES_STD));
        $fvt_lst = $grp->id_fvt_main($msg);
        $fld_cnt = count($fvt_lst->names());
        $this->assertSame(group_id::MAIN_PHRASES_STD, $fld_cnt, $test_name);

        $test_name = 'a group without id has no main id field and reports the missing id';
        $grp = new group(new user());
        $fvt_lst = $grp->id_fvt_main($msg);
        $this->assertSame([], $fvt_lst->names(), $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_id_names(): void
    {
        $test_name = 'a prime group has one id name per phrase';
        $grp = new group(new user());
        $grp->set_phrase_list($this->zh_2019_list());
        $name_cnt = count($grp->id_names());
        $this->assertSame(self::ZH_2019_PHRASES, $name_cnt, $test_name);

        $test_name = 'all id names are the names of all prime slots';
        $name_cnt = count($grp->id_names(true));
        $this->assertSame(group_id::PRIME_PHRASES_STD, $name_cnt, $test_name);

        $test_name = 'a group without phrases has no id names';
        $grp = new group(new user());
        $this->assertSame([], $grp->id_names(), $test_name);
    }

    public function test_dsp_id_short_and_medium(): void
    {
        $test_name = 'the short id lists the phrase ids in the prime slots';
        $grp = new group(new user());
        $grp->set_phrase_list($this->zh_2019_list());
        $grp->set_name(groups::TN_ZH_2019);
        $ids = array_pad([word_names::ZH_ID, word_names::YEAR_2019_ID], group_id::PRIME_PHRASES_STD, null);
        $ids_txt = implode(self::SEP, $ids);
        $this->assertSame($ids_txt, $grp->dsp_id_short(), $test_name);

        $test_name = 'the medium id starts with the group name';
        $dsp_txt = $grp->dsp_id_medium();
        $this->assertStringStartsWith(groups::TN_ZH_2019, $dsp_txt, $test_name);

        $test_name = 'the short id of a group without phrases has only empty slots';
        $grp = new group(new user());
        $slots = array_fill(0, group_id::PRIME_PHRASES_STD, null);
        $slots_txt = implode(self::SEP, $slots);
        $this->assertSame($slots_txt, $grp->dsp_id_short(), $test_name);

        $test_name = 'the medium id of a group without name and phrases has only empty slots';
        $dsp_txt = $grp->dsp_id_medium();
        $this->assertStringContainsString($slots_txt, $dsp_txt, $test_name);
    }

    public function test_get_by_phrase_list(): void
    {
        $test_name = 'the given name and description are used';
        $msg = new user_message();
        $phr_lst = $this->zh_2019_list();
        $grp = new group(new user());
        $grp->get_by_phrase_list($phr_lst, $msg, groups::TN_ZH_2019, groups::ZH_CITY_INHABITANTS_COM, false);
        $this->assertSame(groups::TN_ZH_2019, $grp->name(), $test_name);
        $this->assertSame(groups::ZH_CITY_INHABITANTS_COM, $grp->get_description(), $test_name);

        $test_name = 'without name and description the generated name is used';
        $grp = new group(new user());
        $grp->get_by_phrase_list($phr_lst, $msg, '', '', false);
        $name = word_names::ZH . self::SEP . word_names::YEAR_2019;
        $this->assertSame($name, $grp->name(), $test_name);
        $this->assertNull($grp->get_description(), $test_name);
    }

    public function test_translation_from_row_and_set_translation(): void
    {
        $test_name = 'the name and description of the translation row are read';
        $grp = new group(new user());
        $row = [
            language::FLD_ID => languages::DEFAULT_ID,
            group_fields::FLD_NAME => groups::TN_ZH_2019,
            fields::FLD_DESCRIPTION => groups::ZH_CITY_INHABITANTS_COM,
        ];
        $trl = $grp->translation_from_row($row);
        $this->assertSame(groups::TN_ZH_2019, $trl->name, $test_name);
        $this->assertSame(groups::ZH_CITY_INHABITANTS_COM, $trl->description, $test_name);

        $test_name = 'a translation row without description has no description';
        $row[fields::FLD_DESCRIPTION] = null;
        $trl = $grp->translation_from_row($row);
        $this->assertNull($trl->description, $test_name);

        $test_name = 'the texts of the translation are set';
        $trl = new translation(languages::DEFAULT_ID);
        $trl->name = groups::TN_ZH_2019;
        $trl->description = groups::ZH_CITY_INHABITANTS_COM;
        $grp->set_translation($trl);
        $this->assertSame(groups::TN_ZH_2019, $grp->name(), $test_name);
        $this->assertSame(groups::ZH_CITY_INHABITANTS_COM, $grp->get_description(), $test_name);

        $test_name = 'a translation without texts removes the name and description';
        $trl = new translation(languages::DEFAULT_ID);
        $grp->set_translation($trl);
        $this->assertSame('', $grp->name(), $test_name);
        $this->assertNull($grp->get_description(), $test_name);
    }

    public function test_is_prime_and_big(): void
    {
        $test_name = 'a group of two phrases is prime and not big';
        $grp = new group(new user());
        $grp->set_phrase_list($this->zh_2019_list());
        $this->assertTrue($grp->is_prime(), $test_name);
        $this->assertFalse($grp->is_big(), $test_name);

        $test_name = 'a group of more than the standard phrases is big and not prime';
        $grp_big = new group(new user());
        $grp_big->set_phrase_list($this->word_list_of(group_id::STANDARD_PHRASES + 1));
        $this->assertTrue($grp_big->is_big(), $test_name);
        $this->assertFalse($grp_big->is_prime(), $test_name);
    }

    public function test_is_id_set(): void
    {
        $test_name = 'a group with phrases has its id set';
        $grp = new group(new user());
        $grp->set_phrase_list($this->zh_2019_list());
        $this->assertTrue($grp->is_id_set(), $test_name);

        $test_name = 'a new group has no id set';
        $grp = new group(new user());
        $this->assertFalse($grp->is_id_set(), $test_name);
    }

    public function test_saved_and_similar_check(): void
    {
        $test_name = 'a saved group needs no similar check';
        $grp = new group(new user());
        $grp->set_saved();
        $this->assertTrue($grp->is_saved(), $test_name);
        $this->assertFalse($grp->needs_similar_check(), $test_name);

        $test_name = 'a new group is not saved and needs a similar check';
        $grp = new group(new user());
        $this->assertFalse($grp->is_saved(), $test_name);
        $this->assertTrue($grp->needs_similar_check(), $test_name);

        $test_name = 'a changed description marks a saved group as not saved';
        $grp->set_saved();
        $grp->set_description(groups::ZH_CITY_INHABITANTS_COM);
        $this->assertFalse($grp->is_saved(), $test_name);
    }

    public function test_name_generated_and_add_word(): void
    {
        $test_name = 'the generated name lists the phrase names';
        $grp = new group(new user());
        $wrd_zh = CfgPhraseFixture::typed_word(word_names::ZH_ID, word_names::ZH);
        $wrd_year = CfgPhraseFixture::typed_word(word_names::YEAR_2019_ID, word_names::YEAR_2019);
        $grp->add_word($wrd_zh);
        $this->assertTrue($grp->add_word($wrd_year), $test_name);
        $name = word_names::ZH . self::SEP . word_names::YEAR_2019;
        $this->assertSame($name, $grp->name_generated(), $test_name);

        $test_name = 'a word that the group has already is not added';
        $this->assertFalse($grp->add_word($wrd_zh), $test_name);

        $test_name = 'a group without phrases has an empty generated name';
        $grp = new group(new user());
        $this->assertSame('', $grp->name_generated(), $test_name);
    }

    public function test_is_main_and_value_type(): void
    {
        $test_name = 'a group is never a main group';
        $grp = new group(new user());
        $grp->set_phrase_list($this->zh_2019_list());
        $this->assertFalse($grp->is_main(), $test_name);

        $test_name = 'a group of many phrases is no main group either';
        $grp_big = new group(new user());
        $grp_big->set_phrase_list($this->word_list_of(group_id::MAIN_PHRASES_STD));
        $this->assertFalse($grp_big->is_main(), $test_name);

        $test_name = 'the value type of a group is the default numeric type';
        $this->assertSame(sql_type::NUMERIC, $grp->value_type(), $test_name);

        $test_name = 'the value type of a group is never text';
        $this->assertNotSame(sql_type::TEXT, $grp_big->value_type(), $test_name);
    }

    public function test_export_translations(): void
    {
        global $sys;

        $test_name = 'the translated name of a group is exported by the code of its language';
        $sys->typ_lst->lan->load_dummy();
        $msg = new user_message();
        $grp = new group(new user());
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = groups::TN_ZH_2019;
        $grp->trl_lst = new translation_list();
        $grp->trl_lst->add($trl);
        $trl_json = $grp->export_translations($msg, [], false);
        $trl_name = $trl_json[languages::TRANSLATE][json_fields::NAME];
        $this->assertSame(groups::TN_ZH_2019, $trl_name, $test_name);

        $test_name = 'an export without translations has no translation of the group';
        $trl_json = $grp->export_translations($msg, [export_type::EXCL_TRANSLATIONS], false);
        $this->assertSame([], $trl_json, $test_name);
    }

}
