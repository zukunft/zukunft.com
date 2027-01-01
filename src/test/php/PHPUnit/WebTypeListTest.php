<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\system\language;
use Zukunft\ZukunftCom\main\php\web\types\ref_type;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb;

final class WebTypeListTest extends TestCase
{
    // the names of the measure and the scaling type ordered by name
    private const array NAMES_BY_NAME = [phrase_types::MEASURE_NAME, phrase_types::SCALING_NAME];
    private const array NAMES_BY_NAME_WITH_ID = [
        phrase_types::MEASURE_ID => phrase_types::MEASURE_NAME,
        phrase_types::SCALING_ID => phrase_types::SCALING_NAME,
    ];
    // the verb "of" with an impact before the verb "is a" without
    private const array VERBS_BY_IMPACT = [verbs::OF_NAME, verbs::IS_NAME];
    // the name of the scaling type as the body of its link
    private const string SCALING_LINK_BODY = '>' . phrase_types::SCALING_NAME . '</' . html_base::A . '>';

    private mixed $previousSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $sys, $mtr;
        $this->previousSys = $sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // the tail of a cut list is translated
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $sys, $mtr;
        $sys = $this->previousSys;
        $mtr = $this->previousMtr;
    }

    public function test_type_object_accessors_and_name_tip_escaping(): void
    {
        $test_name = 'a type object returns the values it is created with';
        $typ = new type_object(7, 'sample_code', '<b>Bold</b>', '"quoted" tip');
        $this->assertSame(7, $typ->id(), $test_name);
        $this->assertSame('<b>Bold</b>', $typ->name(), $test_name);
        $this->assertSame('sample_code', $typ->get_code_id(), $test_name);
        $this->assertSame('"quoted" tip', $typ->description(), $test_name);
        $this->assertSame('"quoted" tip', $typ->get_description(), $test_name);
        $this->assertSame(0.0, $typ->impact(), $test_name);

        $test_name = 'the name tip escapes the html of the name and the tip';
        $tip = $typ->name_tip();
        $this->assertStringContainsString('&lt;b&gt;Bold&lt;/b&gt;', $tip, $test_name);
        $this->assertStringNotContainsString('<b>Bold</b>', $tip, $test_name);
        $this->assertStringContainsString('title="&quot;quoted&quot; tip"', $tip, $test_name);
    }

    public function test_type_list_from_json_and_lookups(): void
    {
        $test_name = 'a type list from json finds each type by its code id, id and name';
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
        $this->assertTrue($ok, $test_name);
        $this->assertSame(1, $typ_lst->id('alpha'), $test_name);
        $this->assertSame(2, $typ_lst->id_by_name('Beta'), $test_name);
        $this->assertSame('Alpha', $typ_lst->name(1), $test_name);
        $this->assertSame(['alpha', 'beta'], $typ_lst->code_ids(), $test_name);
        $this->assertSame([1 => 'Alpha', 2 => 'Beta'], $typ_lst->lst_key(), $test_name);
        $this->assertSame([1 => 'Alpha', 2 => 'Beta'], $typ_lst->db_id_list(), $test_name);
        $this->assertInstanceOf(type_object::class, $typ_lst->get(1), $test_name);
        $this->assertSame('beta', $typ_lst->get_by_code_id('beta')?->get_code_id(), $test_name);

        $test_name = '... and with the class of the ref type a ref type with its url';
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
        ], $msg, ref_type::class), $test_name);
        $ref = $typ_lst->get(10);
        $this->assertInstanceOf(ref_type::class, $ref, $test_name);
        $this->assertSame('https://en.wikipedia.org', $ref->url, $test_name);

        $test_name = '... and with the class of the language a language with its wiki code';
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
        ], $msg, language::class), $test_name);
        $lan = $typ_lst->get(20);
        $this->assertInstanceOf(language::class, $lan, $test_name);
        $this->assertSame('de', $lan->wiki_code, $test_name);
        $this->assertSame('Deutsch', $lan->local_name, $test_name);
        $this->assertSame(2, $lan->usage, $test_name);

        $test_name = 'a type list is empty after the reset';
        $typ_lst->reset();
        $this->assertSame([], $typ_lst->lst(), $test_name);
        $this->assertSame([], $typ_lst->code_ids(), $test_name);
    }

    public function test_type_list_negative_lookups_and_duplicate_guards(): void
    {
        $test_name = 'a type list from json keeps only the first type of a repeated id';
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
        $this->assertFalse($ok, $test_name);
        $this->assertCount(1, $typ_lst->lst(), $test_name);
        $this->assertSame('One', $typ_lst->name(5), $test_name);

        $test_name = 'a type list finds no type for an unknown or empty code id, name or id';
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $typ_lst->id('unknown'), $test_name);
        $this->assertSame(0, $typ_lst->id(''), $test_name);
        $this->assertSame(0, $typ_lst->id_by_name('missing'), $test_name);
        $this->assertNull($typ_lst->get(null), $test_name);
        $this->assertNull($typ_lst->get(0), $test_name);
        $this->assertSame('', $typ_lst->name(null), $test_name);
    }

    public function test_type_list_sort_by_name_with_highlighted_separator(): void
    {
        $test_name = 'a type list sorted by name shows the highlighted names first, then the separator';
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
        ], $msg), $test_name);
        $sorted = $typ_lst->lst_key_sort_by_name(['item10']);
        $this->assertSame([
            3 => 'item10',
            0 => type_list::SELECT_SEPARATOR,
            2 => 'item1',
            1 => 'item2',
        ], $sorted, $test_name);
    }

    public function test_lst_key_and_sort_by_name_without_types_or_highlights(): void
    {
        $test_name = 'an empty type list has no name by id';
        $names = new type_list()->lst_key();
        $this->assertSame([], $names, $test_name);

        $test_name = 'without highlighted names the names are sorted without separator';
        $typ_lst = $this->scaling_and_measure();
        $sorted = $typ_lst->lst_key_sort_by_name();
        $this->assertSame(self::NAMES_BY_NAME_WITH_ID, $sorted, $test_name);
    }

    public function test_get_code_id(): void
    {
        $test_name = 'the code id of a type is found by its id';
        $typ_lst = $this->scaling_and_measure();
        $code_id = $typ_lst->get_code_id(phrase_types::MEASURE_ID);
        $this->assertSame(phrase_types::MEASURE, $code_id, $test_name);

        $test_name = 'an unknown id has no code id and is logged';
        global $sys;
        // the miss is logged, which needs the db consts of env.php, so a busy log writer drops it
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $code_id = $typ_lst->get_code_id(phrase_types::NORMAL_ID);
        $dropped = $sys->log_dropped;
        $this->assertSame('', $code_id, $test_name);
        $this->assertGreaterThan(0, $dropped, $test_name);
    }

    public function test_sort_by_name(): void
    {
        $test_name = 'the types are returned in the order of their names';
        $typ_lst = $this->scaling_and_measure();
        $sorted = $typ_lst->sort_by_name();
        $names = array_map(fn(type_object $typ) => $typ->name(), $sorted);
        $this->assertSame(self::NAMES_BY_NAME, $names, $test_name);

        $test_name = 'the type list itself keeps its order';
        $typ_lst->sort_by_name();
        $first = $typ_lst->lst()[0]->name();
        $this->assertSame(phrase_types::SCALING_NAME, $first, $test_name);
    }

    public function test_sort_by_impact(): void
    {
        $test_name = 'the verb with the higher impact is first';
        $msg = new user_message();
        $typ_lst = new type_list();
        $typ_lst->set_from_json_array([
            WebSmallFixture::type_json(verbs::IS_ID, verbs::IS, verbs::IS_NAME),
            WebSmallFixture::type_json(verbs::OF_ID, verbs::OF, verbs::OF_NAME) + [json_fields::IMPACT => 1],
        ], $msg, verb::class);
        $sorted = $typ_lst->sort_by_impact();
        $names = array_map(fn(verb $vrb) => $vrb->name(), $sorted);
        $this->assertSame(self::VERBS_BY_IMPACT, $names, $test_name);

        $test_name = 'types without impact are ordered by their name';
        $typ_lst = $this->scaling_and_measure();
        $sorted = $typ_lst->sort_by_impact();
        $names = array_map(fn(type_object $typ) => $typ->name(), $sorted);
        $this->assertSame(self::NAMES_BY_NAME, $names, $test_name);
    }

    public function test_name_tip(): void
    {
        $test_name = 'the complete list shows also the name that is last by name';
        $typ_lst = $this->scaling_and_measure();
        $line = $typ_lst->name_tip(type_list::LIMIT_ALL);
        $this->assertStringContainsString(phrase_types::SCALING_NAME, $line, $test_name);

        $test_name = 'a list cut after the first entry hides the name that is last by name';
        $line = $typ_lst->name_tip(1);
        $this->assertStringNotContainsString(phrase_types::SCALING_NAME, $line, $test_name);
    }

    public function test_name_link(): void
    {
        $test_name = 'the complete list links also the name that is last by name';
        $typ_lst = $this->scaling_and_measure();
        $line = $typ_lst->name_link(type_list::LIMIT_ALL);
        $this->assertStringContainsString(self::SCALING_LINK_BODY, $line, $test_name);

        $test_name = 'a list cut after the first entry does not link the name that is last by name';
        $line = $typ_lst->name_link(1);
        $this->assertStringNotContainsString(self::SCALING_LINK_BODY, $line, $test_name);
    }

    /**
     * @return type_list the scaling and the measure type in this order, which is not the order of their names
     */
    private function scaling_and_measure(): type_list
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts read
        $typ_lst = new type_list();
        $typ_lst->set_from_json_array([
            WebSmallFixture::type_json(phrase_types::SCALING_ID, phrase_types::SCALING, phrase_types::SCALING_NAME),
            WebSmallFixture::type_json(phrase_types::MEASURE_ID, phrase_types::MEASURE, phrase_types::MEASURE_NAME),
        ], $msg);
        return $typ_lst;
    }
}
