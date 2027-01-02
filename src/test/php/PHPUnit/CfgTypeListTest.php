<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_lists;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_types;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status_list;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_statuum;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgTypeListTest extends TestCase
{

    // the system object of the request, which a test replaces by one with preloaded types
    private mixed $sys_before = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_before = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_before;
    }

    public function test_class_to_type_object(): void
    {
        $test_name = 'a type class gets an object of its class';
        $typ_lst = new type_list();
        $typ = $typ_lst->class_to_type_object(change_action::class);
        $cls = $typ::class;
        $this->assertSame(change_action::class, $cls, $test_name);

        $test_name = 'a class that is no type gets the base type object';
        $typ_lst = new type_list();
        $typ = $typ_lst->class_to_type_object(user::class);
        $cls = $typ::class;
        $this->assertSame(type_object::class, $cls, $test_name);
    }

    public function test_load_from_csv_resource(): void
    {
        $test_name = 'the change actions are read from their code link csv';
        $cng_act_lst = new change_action_list();
        $cng_act_lst->load_from_csv_resource();
        $act_id = $cng_act_lst->id(change_actions::ADD);
        $this->assertSame(change_actions::ADD_ID, $act_id, $test_name);

        $test_name = 'a list without code link csv is empty after the load';
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME, null, change_actions::ADD_ID);
        $typ_lst = new type_list(false, [$typ]);
        $typ_lst->load_from_csv_resource();
        $is_empty = $typ_lst->is_empty();
        $this->assertTrue($is_empty, $test_name);
    }

    public function test_read_from_config_csv(): void
    {
        $test_name = 'the user statuum csv fills the user status list';
        $usr_sta_lst = new user_status_list();
        $usr_sta_lst->read_from_config_csv($usr_sta_lst);
        $sta_name = $usr_sta_lst->name(user_statuum::READ_ONLY_ID);
        $this->assertSame(user_statuum::READ_ONLY_NAME, $sta_name, $test_name);

        $test_name = 'a list without code link csv is returned unchanged';
        $typ_lst = new type_list();
        $result = $typ_lst->read_from_config_csv($typ_lst);
        $is_empty = $result->is_empty();
        $this->assertTrue($is_empty, $test_name);
    }

    public function test_code_id_and_name_or_null(): void
    {
        $test_name = 'the code id of a change action is found by its id';
        $cng_act_lst = new change_action_list();
        $cng_act_lst->load_from_csv_resource();
        $code_id = $cng_act_lst->code_id(change_actions::ADD_ID);
        $this->assertSame(change_actions::ADD, $code_id, $test_name);

        $test_name = 'a change action without id has no code id';
        $code_id = $cng_act_lst->code_id(null);
        $this->assertNull($code_id, $test_name);

        $test_name = 'the name of a change action is found by its id';
        $name = $cng_act_lst->name_or_null(change_actions::ADD_ID);
        $this->assertSame(change_actions::ADD_NAME, $name, $test_name);

        $test_name = 'a change action without id has no name';
        $name = $cng_act_lst->name_or_null(null);
        $this->assertNull($name, $test_name);
    }

    public function test_view_id_list(): void
    {
        $test_name = 'the view type code ids are converted to their ids';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->msk_typ->load_dummy();
        $typ_lst = new type_list();
        $ids = $typ_lst->view_id_list([view_types::DEFAULT]);
        $this->assertSame([view_types::DEFAULT_ID], $ids, $test_name);

        // a busy log writer only counts the warning about the unknown code id, so that it needs no database
        $test_name = 'an unknown view type code id gets the not found id';
        $sys->log_writing = true;
        $ids = $typ_lst->view_id_list([word_names::PI]);
        $this->assertSame([type_list::CODE_ID_NOT_FOUND], $ids, $test_name);
    }

    public function test_component_id_list(): void
    {
        $test_name = 'the component type code ids are converted to their ids';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->cmp_typ->load_dummy();
        $typ_lst = new type_list();
        $ids = $typ_lst->component_id_list([component_types::FORM_TITLE]);
        $this->assertSame([component_types::FORM_TITLE_ID], $ids, $test_name);

        // a busy log writer only counts the warning about the unknown code id, so that it needs no database
        $test_name = 'an unknown component type code id gets the not found id';
        $sys->log_writing = true;
        $ids = $typ_lst->component_id_list([word_names::PI]);
        $this->assertSame([type_list::CODE_ID_NOT_FOUND], $ids, $test_name);
    }

    public function test_fill_view_code_ids(): void
    {
        $test_name = 'the code ids of the system views are filled from the cached types message';
        $sys_typ_lst = new type_lists();
        $msk_row = [json_fields::ID => views::WORD_ID, json_fields::CODE_ID => views::WORD];
        $sys_typ_lst->fill_view_code_ids([json_fields::LIST_SYSTEM_VIEWS => [$msk_row]]);
        $code_ids = $sys_typ_lst->view_code_ids();
        $this->assertSame([views::WORD_ID => views::WORD], $code_ids, $test_name);

        $test_name = 'a cached types message without system views has no view code ids';
        $sys_typ_lst = new type_lists();
        $sys_typ_lst->fill_view_code_ids([]);
        $code_ids = $sys_typ_lst->view_code_ids();
        $this->assertSame([], $code_ids, $test_name);
    }

    public function test_empty_lists(): void
    {
        $test_name = 'a type list without entry is named, so that the setup can report which types are missing';
        $sys_typ_lst = new type_lists();
        $phr_typ_name = library::class_to_name(phrase_types::class);
        $this->assertContains($phr_typ_name, $sys_typ_lst->empty_lists(), $test_name);

        $test_name = 'a type list with entries is not named as empty';
        $sys_typ_lst->phr_typ->load_dummy();
        $this->assertNotContains($phr_typ_name, $sys_typ_lst->empty_lists(), $test_name);
    }

    public function test_similar_message(): void
    {
        $test_name = 'without a similar type the type can be added';
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME);
        $msg = new user_message();
        $is_ok = $typ->similar_message(null, $msg);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();

        $test_name = 'a similar type that is not yet saved does not prevent the adding';
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME);
        $typ_obj = new type_object(change_actions::ADD, change_actions::ADD_NAME);
        $msg = new user_message();
        $is_ok = $typ->similar_message($typ_obj, $msg);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();

        $test_name = 'a found type that is not similar is reported';
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME);
        $typ_obj = new type_object(change_actions::UPDATE, change_actions::UPDATE, null, change_actions::ADD_ID);
        $msg = new user_message();
        $is_ok = $typ->similar_message($typ_obj, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::NOT_SIMILAR_OBJECTS, $err_id, $test_name);
        $msg->reset();

        $test_name = 'a type with the same name but another code id is reported';
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME);
        $typ_obj = new type_object(change_actions::UPDATE, change_actions::ADD_NAME, null, change_actions::ADD_ID);
        $msg = new user_message();
        $is_ok = $typ->similar_message($typ_obj, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(msg_id::NAME_ALREADY_EXISTS, $err_id, $test_name);
        $msg->reset();
    }

    public function test_has(): void
    {
        $test_name = 'a loaded change action is in the list';
        $cng_act_lst = new change_action_list();
        $cng_act_lst->load_from_csv_resource();
        $has_act = $cng_act_lst->has(change_actions::ADD_ID);
        $this->assertTrue($has_act, $test_name);

        $test_name = 'the id zero is no change action of the list';
        global $sys;
        // the miss is logged as info, which would open the database, so the busy log writer drops it
        $sys = CfgListFixture::type_cache();
        $cng_act_lst = new change_action_list();
        $cng_act_lst->load_from_csv_resource();
        $has_act = $cng_act_lst->has(0);
        $this->assertFalse($has_act, $test_name);
    }

    public function test_fill_from_api_rows(): void
    {
        $test_name = 'the types of the api rows are in the list';
        $msg = new user_message();
        $cng_act_lst = new change_action_list();
        $cng_act_lst->load_from_csv_resource();
        $rows = $cng_act_lst->api_json_array([], $msg);
        $typ_lst = new type_list();
        $filled = $typ_lst->fill_from_api_rows($rows, $msg);
        $act_id = $typ_lst->id(change_actions::ADD);
        $this->assertTrue($filled, $test_name);
        $this->assertSame(change_actions::ADD_ID, $act_id, $test_name);

        $test_name = 'without api rows the list is empty';
        $typ_lst = new type_list();
        $filled = $typ_lst->fill_from_api_rows([], $msg);
        $is_empty = $typ_lst->is_empty();
        $this->assertFalse($filled, $test_name);
        $this->assertTrue($is_empty, $test_name);
    }

}
