<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;

final class CfgSystemObjectTest extends TestCase
{
    // an error for the verb without id that is refused and one for the verb that is then not found
    private const int ERR_CNT_REFUSED_AND_MISSING = 2;

    // the system object of the request, which each test replaces by its own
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

    public function test_no_source_id(): void
    {
        $test_name = 'the source id of a value without external source is set without database';
        global $sys;
        $sys = new system_object(self::class);
        $msg = new user_message();
        $sys->set_no_source_id(sources::TRUST_ME_BRO_ID);
        $src_id = $sys->no_source_id($msg);
        $is_ok = $msg->is_ok();
        $this->assertSame(sources::TRUST_ME_BRO_ID, $src_id, $test_name);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();

        // a missing source is read only once per request, so the id zero is kept without a database read
        $test_name = 'a pod without the source keeps the id zero';
        $sys = new system_object(self::class);
        $msg = new user_message();
        $sys->set_no_source_id(0);
        $src_id = $sys->no_source_id($msg);
        $is_ok = $msg->is_ok();
        $this->assertSame(0, $src_id, $test_name);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();
    }

    public function test_system_users(): void
    {
        $test_name = 'the fallback users are the system users of the pod';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->usr_pro->load_dummy();
        $sys->sys_usr_lst->load_fallback();
        $usr_lst = $sys->system_users();
        $usr = $usr_lst->get_by_code_id(users::SYSTEM_ADMIN_CODE_ID);
        $usr_name = $usr->name;
        $this->assertSame(users::SYSTEM_ADMIN_NAME, $usr_name, $test_name);

        $test_name = 'a new system object has no system users';
        $sys = new system_object(self::class);
        $usr_lst = $sys->system_users();
        $is_empty = $usr_lst->is_empty();
        $this->assertTrue($is_empty, $test_name);
    }

    public function test_view_relation_name(): void
    {
        $test_name = 'the name of a view relation type is found by its id';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->mrl_typ->load_dummy();
        $name = $sys->view_relation_name(view_relation_types::ADD_ID);
        $this->assertSame(view_relation_types::ADD_NAME, $name, $test_name);

        $test_name = 'a view relation without type has no name';
        $name = $sys->view_relation_name(null);
        $this->assertSame('', $name, $test_name);

        // a busy log writer only counts the info about the missing type, so that it needs no database
        $test_name = 'a view relation type that is not preloaded has no name';
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $name = $sys->view_relation_name(view_relation_types::ADD_ID);
        $this->assertSame('', $name, $test_name);
    }

    public function test_view_relation_code_id(): void
    {
        $test_name = 'the code id of a view relation type is found by its id';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->mrl_typ->load_dummy();
        $code_id = $sys->view_relation_code_id(view_relation_types::ADD_ID);
        $this->assertSame(view_relation_types::ADD, $code_id, $test_name);

        $test_name = 'a view relation without type has no code id';
        $code_id = $sys->view_relation_code_id(null);
        $this->assertNull($code_id, $test_name);
    }

    public function test_view_relation_types(): void
    {
        $test_name = 'the view relation types are the preloaded list';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->mrl_typ->load_dummy();
        $mrl_lst = $sys->view_relation_types();
        $has_editor = $mrl_lst->has(view_relation_types::EDITOR_ID);
        $this->assertTrue($has_editor, $test_name);

        // a busy log writer only counts the info about the missing type, so that it needs no database
        $test_name = 'a new system object has no view relation types';
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $mrl_lst = $sys->view_relation_types();
        $has_editor = $mrl_lst->has(view_relation_types::EDITOR_ID);
        $this->assertFalse($has_editor, $test_name);
    }

    public function test_add_verb_and_verb_by_id(): void
    {
        $test_name = 'an added verb is found by its id';
        global $sys;
        $sys = new system_object(self::class);
        $vrb = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $sys->add_verb($vrb);
        $vrb_found = $sys->verb_by_id(verbs::IS_ID);
        $this->assertSame($vrb, $vrb_found, $test_name);

        // a busy log writer only counts the errors, so that they need no database (see log_msg)
        $test_name = 'a verb without id is refused and not found';
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $vrb = new verb(0, verbs::IS_NAME, verbs::IS);
        $sys->add_verb($vrb);
        $vrb_found = $sys->verb_by_id(verbs::IS_ID);
        $err_cnt = $sys->errors;
        $this->assertNull($vrb_found, $test_name);
        $this->assertSame(self::ERR_CNT_REFUSED_AND_MISSING, $err_cnt, $test_name);
    }

}
