<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

final class TranslationListTest extends TestCase
{

    public function test_translation_empty_same_and_covered(): void
    {
        $empty = new translation(2);
        $this->assertTrue($empty->is_empty());

        $std = new translation(2);
        $std->name = 'Problem';
        $std->description = 'Ein Problem';

        $same = new translation(2);
        $same->name = 'Problem';
        $same->description = 'Ein Problem';

        $this->assertFalse($std->is_empty());
        $this->assertTrue($std->is_same($same));
        $this->assertFalse($std->is_same(null));
        $this->assertTrue($same->is_covered_by($std));

        $own = new translation(2);
        $own->name = 'Problem';
        $this->assertTrue($own->is_covered_by($std));

        $own->description = 'Anderer Text';
        $this->assertFalse($own->is_covered_by($std));

        $own->clear_text(json_fields::DESCRIPTION);
        $this->assertNull($own->description);
        $this->assertTrue($own->is_covered_by($std));
    }

    public function test_translation_import_and_export_json(): void
    {
        $trl = new translation(2);
        $msg = new user_message();
        $ok = $trl->import_mapper(
            [json_fields::NAME => 'Problem', json_fields::DESCRIPTION => 'Beschreibung'],
            translation::JSON_FIELDS,
            'problem',
            'de',
            $msg
        );
        $this->assertTrue($ok);
        $this->assertSame('Problem', $trl->name);
        $this->assertSame('Beschreibung', $trl->description);
        $this->assertSame(
            [json_fields::NAME => 'Problem', json_fields::DESCRIPTION => 'Beschreibung'],
            $trl->export_json($msg, translation::JSON_FIELDS)
        );
    }

    public function test_translation_list_add_get_and_seen_by_user(): void
    {
        $list = new translation_list();
        $this->assertTrue($list->is_empty());
        $this->assertNull($list->get(2));

        $owner_de = new translation(2);
        $owner_de->name = 'Owner DE';
        $owner_fr = new translation(3);
        $owner_fr->name = 'Owner FR';
        $user_de = new translation(2);
        $user_de->name = 'User DE';
        $other_de = new translation(2);
        $other_de->name = 'Other DE';

        $db_rows = [
            10 => [2 => $owner_de, 3 => $owner_fr],
            20 => [2 => $user_de],
            30 => [2 => $other_de],
        ];
        $list->add_seen_by_user($db_rows, 20, 10);

        $this->assertFalse($list->is_empty());
        $this->assertSame('User DE', $list->get(2)?->name);
        $this->assertSame('Owner FR', $list->get(3)?->name);
        $this->assertNull($list->get(4));
    }

}
