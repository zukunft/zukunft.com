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
        $typ = new type_object(7, 'sample_code', '<b>Bold</b>', '"quoted" tip');

        $this->assertSame(7, $typ->id());
        $this->assertSame('<b>Bold</b>', $typ->name());
        $this->assertSame('sample_code', $typ->get_code_id());
        $this->assertSame('"quoted" tip', $typ->description());
        $this->assertSame('"quoted" tip', $typ->get_description());
        $this->assertSame(0.0, $typ->impact());

        $tip = $typ->name_tip();
        $this->assertStringContainsString('&lt;b&gt;Bold&lt;/b&gt;', $tip);
        $this->assertStringNotContainsString('<b>Bold</b>', $tip);
        $this->assertStringContainsString('title="&quot;quoted&quot; tip"', $tip);
    }

    public function test_type_list_from_json_and_lookups(): void
    {
        $msg = new user_message();
        $typ_lst = new type_list();

        $ok = $typ_lst->set_from_json_array([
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
        $this->assertSame(1, $typ_lst->id('alpha'));
        $this->assertSame(2, $typ_lst->id_by_name('Beta'));
        $this->assertSame('Alpha', $typ_lst->name(1));
        $this->assertSame(['alpha', 'beta'], $typ_lst->code_ids());
        $this->assertSame([1 => 'Alpha', 2 => 'Beta'], $typ_lst->lst_key());
        $this->assertSame([1 => 'Alpha', 2 => 'Beta'], $typ_lst->db_id_list());
        $this->assertInstanceOf(type_object::class, $typ_lst->get(1));
        $this->assertSame('beta', $typ_lst->get_by_code_id('beta')?->get_code_id());

        $msg = new user_message();
        $typ_lst = new type_list();
        $this->assertTrue($typ_lst->set_from_json_array([
            [
                json_fields::ID => 10,
                json_fields::CODE_ID => 'wiki',
                json_fields::NAME => 'Wikipedia',
                json_fields::DESCRIPTION => 'Encyclopedia',
                json_fields::URL => 'https://en.wikipedia.org',
            ],
        ], $msg, ref_type::class));
        $ref = $typ_lst->get(10);
        $this->assertInstanceOf(ref_type::class, $ref);
        $this->assertSame('https://en.wikipedia.org', $ref->url);

        $msg = new user_message();
        $typ_lst = new type_list();
        $this->assertTrue($typ_lst->set_from_json_array([
            [
                json_fields::ID => 20,
                json_fields::CODE_ID => 'de',
                json_fields::NAME => 'German',
                json_fields::DESCRIPTION => 'Deutsch',
                json_fields::WIKI_CODE => 'de',
                json_fields::LOCAL_NAME => 'Deutsch',
                json_fields::USAGE => 2,
            ],
        ], $msg, language::class));
        $lan = $typ_lst->get(20);
        $this->assertInstanceOf(language::class, $lan);
        $this->assertSame('de', $lan->wiki_code);
        $this->assertSame('Deutsch', $lan->local_name);
        $this->assertSame(2, $lan->usage);

        $typ_lst->reset();
        $this->assertSame([], $typ_lst->lst());
        $this->assertSame([], $typ_lst->code_ids());
    }

    public function test_type_list_negative_lookups_and_duplicate_guards(): void
    {
        $msg = new user_message();
        $typ_lst = new type_list();

        $ok = $typ_lst->set_from_json_array([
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
        $this->assertCount(1, $typ_lst->lst());
        $this->assertSame('One', $typ_lst->name(5));
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $typ_lst->id('unknown'));
        $this->assertSame(0, $typ_lst->id(''));
        $this->assertSame(0, $typ_lst->id_by_name('missing'));
        $this->assertNull($typ_lst->get(null));
        $this->assertNull($typ_lst->get(0));
        $this->assertSame('', $typ_lst->name(null));
    }

    public function test_type_list_sort_by_name_with_highlighted_separator(): void
    {
        $msg = new user_message();
        $typ_lst = new type_list();

        $this->assertTrue($typ_lst->set_from_json_array([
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

        $sorted = $typ_lst->lst_key_sort_by_name(['item10']);

        $this->assertSame([
            3 => 'item10',
            0 => type_list::SELECT_SEPARATOR,
            2 => 'item1',
            1 => 'item2',
        ], $sorted);
    }
}
