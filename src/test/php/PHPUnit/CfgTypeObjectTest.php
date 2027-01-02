<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;

final class CfgTypeObjectTest extends TestCase
{

    public function test_all_fields(): void
    {
        $test_name = 'the fields of a type are the code id and the description';
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME, null, change_actions::ADD_ID);
        $fld_names = $typ->all_fields();
        $this->assertSame(type_object::FLD_NAMES, $fld_names, $test_name);

        $test_name = 'a type has no reverse name field like a verb';
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME, null, change_actions::ADD_ID);
        $fld_names = $typ->all_fields();
        $this->assertNotContains(verb_db::FLD_REVERSE, $fld_names, $test_name);
    }

    public function test_can_delete(): void
    {
        global $sys;
        $sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $msg = new user_message(CfgSandboxFixture::user());

        $test_name = 'a user can delete a type that is not used and has no code id';
        $can_del = $this->type(null, false)->may_delete($msg);
        $this->assertTrue($can_del, $test_name);

        $test_name = '... but not a used type';
        $can_del = $this->type(null, true)->may_delete($msg);
        $this->assertFalse($can_del, $test_name);

        $test_name = '... and not a type with a code id';
        $can_del = $this->type(change_actions::ADD, false)->may_delete($msg);
        $this->assertFalse($can_del, $test_name);
        $sys = $sys_keep;
    }

    /**
     * @param string|null $code_id the code id of the type
     * @param bool $used true if e.g. a word uses the type
     * @return object a type that shows the protected check of the delete
     */
    private function type(?string $code_id, bool $used): object
    {
        $typ = new class($code_id, change_actions::ADD_NAME, null, change_actions::ADD_ID) extends type_object {
            public bool $used = false;

            public function is_used(): bool
            {
                return $this->used;
            }

            public function may_delete(user_message $msg): bool
            {
                return $this->can_delete($msg);
            }
        };
        $typ->used = $used;
        return $typ;
    }

}
