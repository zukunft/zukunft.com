<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;

/**
 * the messages for an object whose unique key is already used, tested once per class that declares the function;
 * the base sandbox class is tested with an anonymous child, because each real child class overwrites these functions
 */
final class CfgUsedIdMessageTest extends TestCase
{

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

    public function test_id_used_msg(): void
    {
        $test_name = 'a type whose name is already used is reported with the name';
        $typ = $this->type_normal();
        $typ_obj = $this->type_normal();
        $msg = $typ->id_used_msg($typ_obj);
        $err_id = $msg->msg_var_lst[0][0];
        $txt = $msg->text();
        $this->assertSame(msg_id::NAME_ALREADY_EXISTS, $err_id, $test_name);
        $this->assertStringContainsString(phrase_types::NORMAL_NAME, $txt, $test_name);

        $test_name = 'a used type name stops the add of the type';
        $msg = $typ->id_used_msg($typ_obj);
        $this->assertFalse($msg->is_ok(), $test_name);

        $test_name = 'a sandbox object whose key is already used is reported';
        $sbx = $this->sandbox_base();
        $sbx_chk = $this->sandbox_base();
        $msg = $sbx->id_used_msg($sbx_chk);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::NAME_ALREADY_EXISTS, $err_id, $test_name);

        $test_name = 'a used key stops the add of the sandbox object';
        $msg = $sbx->id_used_msg($sbx_chk);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_msg_id_already_used_of_sandbox(): void
    {
        $test_name = 'the base sandbox class has no text for a used key and names the class without it';
        $sbx = $this->sandbox_base();
        $txt = $sbx->msg_id_already_used();
        $this->assertStringContainsString(sandbox::class, $txt, $test_name);
    }

    public function test_msg_id_already_used_of_sandbox_logged(): void
    {
        $test_name = 'the missing text for a used key of the base sandbox class is logged as an error';
        global $sys;
        $sbx = $this->sandbox_base();
        $sbx->msg_id_already_used();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_msg_id_already_used_of_group(): void
    {
        $test_name = 'a group has no text for a used key and names the group class without it';
        $grp = CfgSandboxFixture::group(CfgSandboxFixture::user(), [words::MATH_ID]);
        $txt = $grp->msg_id_already_used();
        $this->assertStringContainsString(group::class, $txt, $test_name);
    }

    public function test_msg_id_already_used_of_group_logged(): void
    {
        $test_name = 'the missing text for a used key of a group is logged as an error';
        global $sys;
        $grp = CfgSandboxFixture::group(CfgSandboxFixture::user(), [words::MATH_ID]);
        $grp->msg_id_already_used();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_merged_info_message(): void
    {
        $test_name = 'the base sandbox class has no merge info and reports the missing function';
        $sbx = $this->sandbox_base();
        $msg = new user_message(CfgSandboxFixture::user());
        $sbx->merged_info_message($sbx, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::MISSING_FUNCTION_OVERWRITE, $err_id, $test_name);

        $test_name = 'the missing merge info of the base sandbox class is not ok';
        $msg = new user_message(CfgSandboxFixture::user());
        $this->assertFalse($sbx->merged_info_message($sbx, $msg), $test_name);
    }

    /**
     * @return type_object the standard phrase type as a plain type object
     */
    private function type_normal(): type_object
    {
        return new type_object(phrase_types::NORMAL, phrase_types::NORMAL_NAME, null, phrase_types::NORMAL_ID);
    }

    /**
     * @return sandbox an object of the base class, because each child class overwrites the base function
     */
    private function sandbox_base(): sandbox
    {
        return new class(CfgSandboxFixture::user()) extends sandbox {
        };
    }

}
