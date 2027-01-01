<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_type;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the code id of each backend object that declares get_code_id or set_code_id: only a profile that passes
 * can_set_code_id sets it (docs/llm/coding.md "Users & code ids"), the normal user is told why not
 */
final class CfgCodeIdTest extends TestCase
{

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_get_code_id_of_types(): void
    {
        $test_name = 'the code id of a type is the given code id';
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME);
        $code_id = $typ->get_code_id();
        $this->assertSame(change_actions::ADD, $code_id, $test_name);

        $test_name = 'a type without code id has an empty code id';
        $typ = new type_object();
        $code_id = $typ->get_code_id();
        $this->assertSame('', $code_id, $test_name);

        $test_name = 'the code id of a verb is the given code id';
        $vrb = new verb(verbs::PART_ID, verbs::PART_NAME, verbs::PART);
        $code_id = $vrb->get_code_id();
        $this->assertSame(verbs::PART, $code_id, $test_name);

        $test_name = 'a verb without code id has an empty code id';
        $vrb = new verb();
        $code_id = $vrb->get_code_id();
        $this->assertSame('', $code_id, $test_name);

        $test_name = 'the code id of a phrase type is the given code id';
        $phr_typ = new phrase_type(phrase_types::MEASURE);
        $code_id = $phr_typ->get_code_id();
        $this->assertSame(phrase_types::MEASURE, $code_id, $test_name);

        $test_name = 'a phrase type without code id has an empty code id';
        $phr_typ = new phrase_type('');
        $code_id = $phr_typ->get_code_id();
        $this->assertSame('', $code_id, $test_name);
    }

    public function test_get_code_id_of_sandbox_objects(): void
    {
        $test_name = 'the code id of a triple is the code id from the database';
        $usr = CfgSandboxFixture::user();
        $trp = new triple($usr);
        $trp->set_code_id_db(triple_names::SYSTEM_TEST_ADD_CODE_ID);
        $code_id = $trp->get_code_id();
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_CODE_ID, $code_id, $test_name);

        $test_name = 'a triple without code id has no code id';
        $trp = new triple($usr);
        $code_id = $trp->get_code_id();
        $this->assertNull($code_id, $test_name);

        $test_name = 'the code id of a phrase is the code id of its word';
        $wrd = CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH);
        $wrd->set_code_id_db(word_names::TEST_ADD_CODE_ID);
        $phr = $wrd->phrase();
        $code_id = $phr->get_code_id();
        $this->assertSame(word_names::TEST_ADD_CODE_ID, $code_id, $test_name);

        $test_name = 'a phrase of a word without code id has no code id';
        $phr = CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH)->phrase();
        $code_id = $phr->get_code_id();
        $this->assertNull($code_id, $test_name);

        $test_name = 'a ref without code id has no code id';
        $ref = new ref($usr);
        $code_id = $ref->get_code_id();
        $this->assertNull($code_id, $test_name);
    }

    public function test_get_code_id_of_user(): void
    {
        $test_name = 'the code id of a user selects the user';
        $usr = new user();
        $usr->code_id = users::SYSTEM_TEST_CODE_ID;
        $code_id = $usr->get_code_id();
        $this->assertSame(users::SYSTEM_TEST_CODE_ID, $code_id, $test_name);

        $test_name = 'a normal user has no code id';
        $usr = new user();
        $code_id = $usr->get_code_id();
        $this->assertNull($code_id, $test_name);
    }

    public function test_get_code_id_of_link_without_code_id(): void
    {
        $test_name = 'a component link has no code id, so the request is logged as error';
        global $sys;
        $cmp_lnk = new component_link(CfgSandboxFixture::user());
        $cmp_lnk->get_code_id();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the code id of a component link is empty';
        $code_id = $cmp_lnk->get_code_id();
        $this->assertSame('', $code_id, $test_name);
    }

    public function test_set_code_id_of_type(): void
    {
        $test_name = 'a normal user can set the code id of a type without code id';
        $msg = new user_message(CfgSandboxFixture::user());
        $typ = new type_object();
        $is_set = $typ->set_code_id(change_actions::ADD, $msg);
        $code_id = $typ->get_code_id();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(change_actions::ADD, $code_id, $test_name);

        $test_name = 'a normal user cannot replace the code id of a type and is told why';
        $msg = new user_message(CfgSandboxFixture::user());
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME);
        $is_set = $typ->set_code_id(change_actions::UPDATE, $msg);
        $txt = $msg->text();
        $this->assertFalse($is_set, $test_name);
        $this->assertStringContainsString(fields::FLD_CODE_ID, $txt, $test_name);

        $test_name = 'a developer can replace the code id of a type';
        $msg = new user_message(CfgSandboxFixture::user_dev());
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME);
        $is_set = $typ->set_code_id(change_actions::UPDATE, $msg);
        $code_id = $typ->get_code_id();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(change_actions::UPDATE, $code_id, $test_name);
    }

    public function test_set_code_id_of_sandbox_objects(): void
    {
        $test_name = 'a developer can set the code id of a triple';
        $msg = new user_message(CfgSandboxFixture::user_dev());
        $trp = new triple($msg->usr);
        $is_set = $trp->set_code_id(triple_names::SYSTEM_TEST_ADD_CODE_ID, $msg);
        $code_id = $trp->get_code_id();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(triple_names::SYSTEM_TEST_ADD_CODE_ID, $code_id, $test_name);

        $test_name = 'a normal user cannot set the code id of a triple and is told why';
        $msg = new user_message(CfgSandboxFixture::user());
        $trp = new triple($msg->usr);
        $is_set = $trp->set_code_id(triple_names::SYSTEM_TEST_ADD_CODE_ID, $msg);
        $txt = $msg->text();
        $this->assertFalse($is_set, $test_name);
        $this->assertStringContainsString(fields::FLD_CODE_ID, $txt, $test_name);

        $test_name = 'a developer can set the code id of a word';
        $msg = new user_message(CfgSandboxFixture::user_dev());
        $wrd = CfgSandboxFixture::word($msg->usr, words::MATH_ID, words::MATH);
        $is_set = $wrd->set_code_id(word_names::TEST_ADD_CODE_ID, $msg);
        $code_id = $wrd->get_code_id();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(word_names::TEST_ADD_CODE_ID, $code_id, $test_name);

        $test_name = 'a normal user cannot set the code id of a word and is told why';
        $msg = new user_message(CfgSandboxFixture::user());
        $wrd = CfgSandboxFixture::word($msg->usr, words::MATH_ID, words::MATH);
        $is_set = $wrd->set_code_id(word_names::TEST_ADD_CODE_ID, $msg);
        $txt = $msg->text();
        $this->assertFalse($is_set, $test_name);
        $this->assertStringContainsString(fields::FLD_CODE_ID, $txt, $test_name);
    }

    public function test_set_code_id_of_user(): void
    {
        $test_name = 'a developer can set the code id of a user';
        $msg = new user_message(CfgSandboxFixture::user_dev());
        $usr = new user();
        $is_set = $usr->set_code_id(users::SYSTEM_TEST_CODE_ID, $msg);
        $code_id = $usr->get_code_id();
        $this->assertTrue($is_set, $test_name);
        $this->assertSame(users::SYSTEM_TEST_CODE_ID, $code_id, $test_name);

        $test_name = 'a normal user cannot set the code id of a user and is told why';
        $msg = new user_message(CfgSandboxFixture::user());
        $usr = new user();
        $is_set = $usr->set_code_id(users::SYSTEM_TEST_CODE_ID, $msg);
        $txt = $msg->text();
        $this->assertFalse($is_set, $test_name);
        $this->assertStringContainsString(fields::FLD_CODE_ID, $txt, $test_name);
    }

    public function test_set_code_id_of_link_without_code_id(): void
    {
        $test_name = 'a component link cannot have a code id, so the request is logged as error';
        global $sys;
        $msg = new user_message(CfgSandboxFixture::user_dev());
        $cmp_lnk = new component_link($msg->usr);
        $cmp_lnk->set_code_id(word_names::TEST_ADD_CODE_ID, $msg);
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'even a developer cannot set the code id of a component link and is told why';
        $msg = new user_message(CfgSandboxFixture::user_dev());
        $is_set = $cmp_lnk->set_code_id(word_names::TEST_ADD_CODE_ID, $msg);
        $is_ok = $msg->is_ok();
        $this->assertFalse($is_set, $test_name);
        $this->assertFalse($is_ok, $test_name);
    }

}
