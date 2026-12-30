<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\system\language;
use Zukunft\ZukunftCom\main\php\web\types\ref_type;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebTypeListTest extends TestCase
{
    public function test_type_object_accessors_and_name_tip_escaping(): void
    {
        $obj = new type_object(7, 'sample_code', '<b>Bold</b>', '"quoted" tip');

        $this->assertSame(7, $obj->id());
        $this->assertSame('<b>Bold</b>', $obj->name());
        $this->assertSame('sample_code', $obj->get_code_id());
        $this->assertSame('"quoted" tip', $obj->description());
        $this->assertSame('"quoted" tip', $obj->get_description());
        $this->assertSame(0.0, $obj->impact());

        $tip = $obj->name_tip();
        $this->assertStringContainsString('&lt;b&gt;Bold&lt;/b&gt;', $tip);
        $this->assertStringNotContainsString('<b>Bold</b>', $tip);
        $this->assertStringContainsString('title="&quot;quoted&quot; tip"', $tip);
    }

    public function test_type_list_from_json_and_lookups(): void
    {
        $msg = new user_message();
        $lst = new type_list();

        $ok = $lst->set_from_json_array([
            [
                json_fields::ID => 1,
                json_fields::CODE_ID => 'alpha',
                json_fields::NAME => 'Alpha',
                json_fields::DESCRIPTION => 'First type',
            ],
            [
                json_fields::ID => 2,
                json_fields::CODE_ID => 'beta',
                json_fields::NAME => 'Beta',
            ],
        ], $msg);

        $this->assertTrue($ok);
        $this->assertSame(1, $lst->id('alpha'));
        $this->assertSame(2, $lst->id_by_name('Beta'));
        $this->assertSame('Alpha', $lst->name(1));
        $this->assertSame(['alpha', 'beta'], $lst->code_ids());
        $this->assertSame([1 => 'Alpha', 2 => 'Beta'], $lst->lst_key());
        $this->assertSame([1 => 'Alpha', 2 => 'Beta'], $lst->db_id_list());
        $this->assertInstanceOf(type_object::class, $lst->get(1));
        $this->assertSame('beta', $lst->get_by_code_id('beta')?->get_code_id());

        $ref_msg = new user_message();
        $ref_lst = new type_list();
        $this->assertTrue($ref_lst->set_from_json_array([
            [
                json_fields::ID => 10,
                json_fields::CODE_ID => 'wiki',
                json_fields::NAME => 'Wikipedia',
                json_fields::DESCRIPTION => 'Encyclopedia',
                json_fields::URL => 'https://en.wikipedia.org',
            ],
        ], $ref_msg, ref_type::class));
        $ref = $ref_lst->get(10);
        $this->assertInstanceOf(ref_type::class, $ref);
        $this->assertSame('https://en.wikipedia.org', $ref->url);

        $lan_msg = new user_message();
        $lan_lst = new type_list();
        $this->assertTrue($lan_lst->set_from_json_array([
            [
                json_fields::ID => 20,
                json_fields::CODE_ID => 'de',
                json_fields::NAME => 'German',
                json_fields::DESCRIPTION => 'Deutsch',
                json_fields::WIKI_CODE => 'de',
                json_fields::LOCAL_NAME => 'Deutsch',
                json_fields::USAGE => 2,
            ],
        ], $lan_msg, language::class));
        $lan = $lan_lst->get(20);
        $this->assertInstanceOf(language::class, $lan);
        $this->assertSame('de', $lan->wiki_code);
        $this->assertSame('Deutsch', $lan->local_name);
        $this->assertSame(2, $lan->usage);

        $lst->reset();
        $this->assertSame([], $lst->lst());
        $this->assertSame([], $lst->code_ids());
    }

    public function test_type_list_negative_lookups_and_duplicate_guards(): void
    {
        $msg = new user_message();
        $lst = new type_list();

        $ok = $lst->set_from_json_array([
            [
                json_fields::ID => 5,
                json_fields::CODE_ID => 'one',
                json_fields::NAME => 'One',
            ],
            [
                json_fields::ID => 5,
                json_fields::CODE_ID => 'one_dup',
                json_fields::NAME => 'One duplicate',
            ],
        ], $msg);

        $this->assertFalse($ok);
        $this->assertCount(1, $lst->lst());
        $this->assertSame('One', $lst->name(5));
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $lst->id('unknown'));
        $this->assertSame(0, $lst->id(''));
        $this->assertSame(0, $lst->id_by_name('missing'));
        $this->assertNull($lst->get(null));
        $this->assertNull($lst->get(0));
        $this->assertSame('', $lst->name(null));
    }

    public function test_type_list_sort_by_name_with_highlighted_separator(): void
    {
        $msg = new user_message();
        $lst = new type_list();

        $this->assertTrue($lst->set_from_json_array([
            [
                json_fields::ID => 3,
                json_fields::CODE_ID => 'i10',
                json_fields::NAME => 'item10',
            ],
            [
                json_fields::ID => 1,
                json_fields::CODE_ID => 'i2',
                json_fields::NAME => 'item2',
            ],
            [
                json_fields::ID => 2,
                json_fields::CODE_ID => 'i1',
                json_fields::NAME => 'item1',
            ],
        ], $msg));

        $sorted = $lst->lst_key_sort_by_name(['item10']);

        $this->assertSame([
            3 => 'item10',
            0 => type_list::SELECT_SEPARATOR,
            2 => 'item1',
            1 => 'item2',
        ], $sorted);
    }
}
