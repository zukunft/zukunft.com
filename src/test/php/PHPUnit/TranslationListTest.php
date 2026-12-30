<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\triple_names;

final class TranslationListTest extends TestCase
{

    // a German description of the translated object
    private const string DESCRIPTION_DE = 'Beschreibung';
    // another German description, which a user sets instead of the standard description
    private const string DESCRIPTION_OTHER_DE = 'Anderer Text';
    // the German and the French name of the standard translation, which is the translation of the owner
    private const string NAME_OWNER_DE = 'Owner DE';
    private const string NAME_OWNER_FR = 'Owner FR';
    // the German name of the own translation of the user, which replaces the standard translation
    private const string NAME_USER_DE = 'User DE';
    // the German name of the own translation of another user, which the user never sees
    private const string NAME_OTHER_DE = 'Other DE';

    public function test_translation_empty_same_and_covered(): void
    {
        $test_name = 'a new translation is empty';
        $empty = new translation(languages::TRANSLATE_ID);
        $this->assertTrue($empty->is_empty(), $test_name);

        $test_name = 'a translation with texts is not empty';
        $std = new translation(languages::TRANSLATE_ID);
        $std->name = triple_names::SYSTEM_COLUMN_MAJOR_DE;
        $std->description = self::DESCRIPTION_DE;
        $same = new translation(languages::TRANSLATE_ID);
        $same->name = triple_names::SYSTEM_COLUMN_MAJOR_DE;
        $same->description = self::DESCRIPTION_DE;
        $this->assertFalse($std->is_empty(), $test_name);

        $test_name = 'translations with the same texts are the same';
        $this->assertTrue($std->is_same($same), $test_name);

        $test_name = 'a translation is not the same as null';
        $this->assertFalse($std->is_same(null), $test_name);

        $test_name = 'a translation with the same texts is covered';
        $this->assertTrue($same->is_covered_by($std), $test_name);

        $test_name = 'a translation with only the same name is covered';
        $own = new translation(languages::TRANSLATE_ID);
        $own->name = triple_names::SYSTEM_COLUMN_MAJOR_DE;
        $this->assertTrue($own->is_covered_by($std), $test_name);

        $test_name = 'a translation with another description is not covered';
        $own->description = self::DESCRIPTION_OTHER_DE;
        $this->assertFalse($own->is_covered_by($std), $test_name);

        $test_name = 'a translation with a cleared description is covered again';
        $own->clear_text(json_fields::DESCRIPTION);
        $this->assertNull($own->description, $test_name);
        $this->assertTrue($own->is_covered_by($std), $test_name);
    }

    public function test_translation_import_and_export_json(): void
    {
        $test_name = 'the json import sets the texts';
        $trl = new translation(languages::TRANSLATE_ID);
        $msg = new user_message();
        $json = [
            json_fields::NAME => triple_names::SYSTEM_COLUMN_MAJOR_DE,
            json_fields::DESCRIPTION => self::DESCRIPTION_DE
        ];
        $ok = $trl->import_mapper(
            $json,
            translation::JSON_FIELDS,
            triple_names::SYSTEM_COLUMN_MAJOR,
            languages::TRANSLATE,
            $msg
        );
        $this->assertTrue($ok, $test_name);
        $this->assertSame(triple_names::SYSTEM_COLUMN_MAJOR_DE, $trl->name, $test_name);
        $this->assertSame(self::DESCRIPTION_DE, $trl->description, $test_name);

        $test_name = 'the json export returns the imported texts';
        $result = $trl->export_json($msg, translation::JSON_FIELDS);
        $this->assertSame($json, $result, $test_name);
    }

    public function test_translation_list_add_get_and_seen_by_user(): void
    {
        $test_name = 'a new list is empty and returns no translation';
        $list = new translation_list();
        $this->assertTrue($list->is_empty(), $test_name);
        $this->assertNull($list->get(languages::TRANSLATE_ID), $test_name);

        $test_name = 'the translations seen by the user fill the list';
        $owner_de = new translation(languages::TRANSLATE_ID);
        $owner_de->name = self::NAME_OWNER_DE;
        $owner_fr = new translation(languages::NICE_ID);
        $owner_fr->name = self::NAME_OWNER_FR;
        $user_de = new translation(languages::TRANSLATE_ID);
        $user_de->name = self::NAME_USER_DE;
        $other_de = new translation(languages::TRANSLATE_ID);
        $other_de->name = self::NAME_OTHER_DE;
        $db_rows = [
            users::SYSTEM_TEST_ID => [languages::TRANSLATE_ID => $owner_de, languages::NICE_ID => $owner_fr],
            users::SYSTEM_TEST_PARTNER_ID => [languages::TRANSLATE_ID => $user_de],
            users::SYSTEM_TEST_NORMAL_ID => [languages::TRANSLATE_ID => $other_de],
        ];
        $list->add_seen_by_user($db_rows, users::SYSTEM_TEST_PARTNER_ID, users::SYSTEM_TEST_ID);
        $this->assertFalse($list->is_empty(), $test_name);

        $test_name = 'the user translation is used instead of the owner translation';
        $this->assertSame(self::NAME_USER_DE, $list->get(languages::TRANSLATE_ID)?->name, $test_name);

        $test_name = 'the owner translation is used if the user has none';
        $this->assertSame(self::NAME_OWNER_FR, $list->get(languages::NICE_ID)?->name, $test_name);

        $test_name = 'a language without translation returns null';
        $this->assertNull($list->get(languages::EMOTIONAL_ID), $test_name);
    }

}
