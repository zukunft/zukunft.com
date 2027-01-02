<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\formulas;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\source_types;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\types\component_type_list;
use Zukunft\ZukunftCom\main\php\web\types\formula_type_list;
use Zukunft\ZukunftCom\main\php\web\types\phrase_type_list;
use Zukunft\ZukunftCom\main\php\web\types\protection;
use Zukunft\ZukunftCom\main\php\web\types\ref_type_list;
use Zukunft\ZukunftCom\main\php\web\types\share;
use Zukunft\ZukunftCom\main\php\web\types\source_type_list;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\types\user_profile;
use Zukunft\ZukunftCom\main\php\web\types\verbs as verb_types;
use Zukunft\ZukunftCom\main\php\web\types\view_link_type_list;
use Zukunft\ZukunftCom\main\php\web\types\view_style_list;
use Zukunft\ZukunftCom\main\php\web\types\view_type_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\word\word;

/**
 * the default id of each frontend list, which a selector uses if the object has no type or view of its own
 */
final class WebDefaultIdTest extends TestCase
{
    private mixed $previousUiSys = null;
    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $ui_sys, $sys;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        // the view ids come from the request cache and else from the backend cache, which a test sets
        $ui_sys = null;
        $sys = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys, $sys;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
    }

    public function test_phrase_and_verb_types(): void
    {
        $test_name = 'the default phrase type is the normal type';
        $typ_lst = $this->with_type(new phrase_type_list(), phrase_types::NORMAL);
        $def_id = $typ_lst->default_id();
        $this->assertSame(1, $def_id, $test_name);

        $test_name = 'a phrase type list without the normal type has no default';
        $def_id = new phrase_type_list()->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default verb is "is a"';
        $typ_lst = $this->with_type(new verb_types(), verbs::IS);
        $def_id = $typ_lst->default_id();
        $this->assertSame(1, $def_id, $test_name);

        $test_name = 'a verb list without "is a" has no default';
        $def_id = new verb_types()->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_formula_and_component_types(): void
    {
        $test_name = 'the default formula type is the calculation';
        $typ_lst = $this->with_type(new formula_type_list(), formula_types::CALC);
        $def_id = $typ_lst->default_id();
        $this->assertSame(1, $def_id, $test_name);

        $test_name = 'a formula type list without the calculation has no default';
        $def_id = new formula_type_list()->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default component type shows the field name';
        $typ_lst = $this->with_type(new component_type_list(), component_types::SHOW_NAME);
        $def_id = $typ_lst->default_id();
        $this->assertSame(1, $def_id, $test_name);

        $test_name = 'a component type list without the field name has no default';
        $def_id = new component_type_list()->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_source_and_ref_types(): void
    {
        $test_name = 'the default source type is the csv file';
        $typ_lst = $this->with_type(new source_type_list(), source_types::CSV);
        $def_id = $typ_lst->default_id();
        $this->assertSame(1, $def_id, $test_name);

        $test_name = 'a source type list without the csv file has no default';
        $def_id = new source_type_list()->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default ref type is wikidata';
        $typ_lst = $this->with_type(new ref_type_list(), refs::WIKIDATA_TYPE);
        $def_id = $typ_lst->default_id();
        $this->assertSame(1, $def_id, $test_name);

        $test_name = 'a ref type list without wikidata has no default';
        $def_id = new ref_type_list()->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_share_protection_and_profile(): void
    {
        $test_name = 'the default share type is public';
        $typ_lst = $this->with_type(new share(), share_types::PUBLIC);
        $def_id = $typ_lst->default_id();
        $this->assertSame(1, $def_id, $test_name);

        $test_name = 'a share type list without public has no default';
        $def_id = new share()->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default protection is no protection';
        $typ_lst = $this->with_type(new protection(), protection_types::NO_PROTECT);
        $def_id = $typ_lst->default_id();
        $this->assertSame(1, $def_id, $test_name);

        $test_name = 'a protection list without no protection has no default';
        $def_id = new protection()->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default user profile is the ip only profile';
        $typ_lst = $this->with_type(new user_profile(), user_profiles::IP_ONLY);
        $def_id = $typ_lst->default_id();
        $this->assertSame(1, $def_id, $test_name);

        $test_name = 'a profile list without the ip only profile has no default';
        $def_id = new user_profile()->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);
    }

    public function test_view_types_and_styles(): void
    {
        $test_name = 'the default view type is the default view type';
        $typ_lst = $this->with_type(new view_type_list(), view_types::DEFAULT);
        $def_id = $typ_lst->default_id();
        $this->assertSame(1, $def_id, $test_name);

        $test_name = 'a view type list without the default view type has no default';
        $def_id = new view_type_list()->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'the default view link type starts with the main word';
        $typ_lst = $this->with_type(new view_link_type_list(), view_link_types::DEFAULT);
        $def_id = $typ_lst->default_id();
        $this->assertSame(1, $def_id, $test_name);

        $test_name = 'a view link type list without the main word has no default';
        $def_id = new view_link_type_list()->default_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $def_id, $test_name);

        $test_name = 'a view style list has no default style';
        $def_id = new view_style_list()->default_id();
        $this->assertNull($def_id, $test_name);

        $test_name = '... also if it has a style with the default code id';
        $typ_lst = $this->with_type(new view_style_list(), view_types::DEFAULT);
        $def_id = $typ_lst->default_id();
        $this->assertNull($def_id, $test_name);
    }

    public function test_type_list(): void
    {
        $test_name = 'a plain type list has no default type';
        $def_id = new type_list()->default_id();
        $this->assertNull($def_id, $test_name);

        $test_name = '... also if it has a type with the default code id';
        $typ_lst = $this->with_type(new type_list(), phrase_types::DEFAULT);
        $def_id = $typ_lst->default_id();
        $this->assertNull($def_id, $test_name);
    }

    public function test_formula_list(): void
    {
        $test_name = 'the default formula of a word is the increase';
        $frm_lst = new formula_list();
        $def_id = $frm_lst->default_id(new word());
        $this->assertSame(formulas::INCREASE_ID, $def_id, $test_name);

        $test_name = 'a result has no default formula';
        $def_id = $frm_lst->default_id(new result());
        $this->assertSame(formulas::NOT_SET_ID, $def_id, $test_name);
    }

    public function test_view_list(): void
    {
        $test_name = 'the default view of a word is the word view of the pod';
        global $ui_sys;
        $ui_sys = $this->with_word_view();
        $msk_lst = new view_list();
        $def_id = $msk_lst->default_id(new word());
        $this->assertSame(views::WORD_ID, $def_id, $test_name);

        $test_name = 'without the views of the pod the default view is unknown';
        $ui_sys = null;
        $def_id = $msk_lst->default_id(new word());
        $this->assertSame(0, $def_id, $test_name);
    }

    /**
     * @param type_list $typ_lst an empty list of the type list class under test
     * @param string $code_id the code id of the only type of the list, which gets the id 1
     * @return type_list the given list with the type
     */
    private function with_type(type_list $typ_lst, string $code_id): type_list
    {
        $msg = new user_message(); // not reported: a fixture, whose id the asserts of the default read
        $typ_lst->set_from_json_array([WebSmallFixture::type_json(1, $code_id, $code_id)], $msg);
        return $typ_lst;
    }

    /**
     * @return data_object the request cache with only the word view of the pod
     */
    private function with_word_view(): data_object
    {
        $dto = new data_object();
        $dto->typ_lst_cache = new type_lists();
        $dto->typ_lst_cache->set_system_views([
            WebSmallFixture::type_json(views::WORD_ID, views::WORD, views::WORD_NAME),
        ]);
        return $dto;
    }
}
