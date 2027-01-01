<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;

final class CfgApiArrayTest extends TestCase
{

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        // the log writing guard of the fixture drops the log entry of an invalid api json without database
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_api_array(): void
    {
        $test_name = 'the api array of a data object has the words of the object';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $dto = $this->data_object($usr);
        $dto->add_word(CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH), $msg);
        $api_arr = $dto->api_array([], $msg);
        $wrd_arr = $api_arr[json_fields::WORDS][0];
        $wrd_name = $wrd_arr[json_fields::NAME];
        $this->assertSame(words::MATH, $wrd_name, $test_name);

        $test_name = 'a data object without words has an empty word list in the api array';
        $dto = $this->data_object($usr);
        $api_arr = $dto->api_array([], $msg);
        $wrd_lst_arr = $api_arr[json_fields::WORDS];
        $this->assertSame([], $wrd_lst_arr, $test_name);
    }

    public function test_set_from_api(): void
    {
        $test_name = 'a word gets the id and the name of the api json';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $wrd = new word($usr);
        $api_json = json_encode([json_fields::ID => words::MATH_ID, json_fields::NAME => words::MATH]);
        $ok = $wrd->set_from_api($api_json, $msg);
        $wrd_name = $wrd->name();
        $this->assertTrue($ok, $test_name);
        $this->assertSame(words::MATH, $wrd_name, $test_name);

        $test_name = 'a word of an invalid api json is reported as an internal error';
        $wrd = new word($usr);
        $ok = $wrd->set_from_api('', $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($ok, $test_name);
        $this->assertContains(msg_id::INTERNAL, $msg_ids, $test_name);
        $msg->reset();

        $test_name = 'a value gets the id and the number of the api json';
        $val = new value($usr);
        $api_json = json_encode([json_fields::ID => values::E_CONST_ID, json_fields::NUMBER => values::E_CONST]);
        $ok = $val->set_from_api($api_json, $msg);
        $nbr = $val->number();
        $this->assertTrue($ok, $test_name);
        $this->assertSame(values::E_CONST, $nbr, $test_name);

        $test_name = 'a value of an invalid api json is reported as an internal error';
        $val = new value($usr);
        $ok = $val->set_from_api('', $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($ok, $test_name);
        $this->assertContains(msg_id::INTERNAL, $msg_ids, $test_name);
        $msg->reset();

        $test_name = 'a type gets the id and the name of the api json';
        $typ = new type_object();
        $api_json = json_encode([
            json_fields::ID => job_types::VALUE_UPDATE_ID,
            json_fields::NAME => job_types::VALUE_UPDATE_NAME,
        ]);
        $ok = $typ->set_from_api($api_json, $msg);
        $typ_name = $typ->name();
        $this->assertTrue($ok, $test_name);
        $this->assertSame(job_types::VALUE_UPDATE_NAME, $typ_name, $test_name);

        $test_name = 'a type of an invalid api json is reported as an internal error';
        $typ = new type_object();
        $ok = $typ->set_from_api('', $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($ok, $test_name);
        $this->assertContains(msg_id::INTERNAL, $msg_ids, $test_name);
        $msg->reset();

        $test_name = 'a user gets the id of the api json';
        $json_usr = new user();
        $api_json = json_encode([json_fields::ID => users::SYSTEM_TEST_ID]);
        $ok = $json_usr->set_from_api($api_json, $msg);
        $usr_id = $json_usr->id();
        $this->assertTrue($ok, $test_name);
        $this->assertSame(users::SYSTEM_TEST_ID, $usr_id, $test_name);

        $test_name = 'a user of an invalid api json is reported as an internal error';
        $json_usr = new user();
        $ok = $json_usr->set_from_api('', $msg);
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $this->assertFalse($ok, $test_name);
        $this->assertContains(msg_id::INTERNAL, $msg_ids, $test_name);
    }

    /**
     * @param user $usr the user who requests the data
     * @return data_object without objects, whose user list is an empty array, because the api array of a new user
     *                     list warns about the null list and of a user fails on the user message
     */
    private function data_object(user $usr): data_object
    {
        $dto = new data_object($usr);
        $dto->user_list()->lst = [];
        return $dto;
    }
}
