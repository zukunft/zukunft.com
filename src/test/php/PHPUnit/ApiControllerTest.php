<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\api\controller;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class ApiControllerTest extends TestCase
{
    private const string API_SCRIPTS = 'api/*/index.php';
    // the api script reads the objects of the data user, who may differ from the session user
    private const string DATA_USER = '$load_usr = $usr->data_user(';
    // the read check of an object for the session user
    private const string CHECK_SESSION_USER = '->is_readable_by($usr)';
    private const string JSON_CUT = '{"name":';

    public function test_body_to_json(): void
    {
        $ctrl = new controller();
        $msg = new user_message();
        $vars = [json_fields::NAME => word_names::MATH];
        $json_str = json_encode($vars);

        $test_name = 'the json body of a write request is decoded';
        $json = $ctrl->body_to_json($json_str, $msg);
        $this->assertSame($vars, $json, $test_name);

        $test_name = 'a body of exactly the limit is accepted';
        $json = $ctrl->body_to_json(str_pad($json_str, controller::MAX_REQUEST_BYTES), $msg);
        $this->assertSame($vars, $json, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a malformed body has no fields';
        $json = $ctrl->body_to_json(self::JSON_CUT, $msg);
        $this->assertSame([], $json, $test_name);

        $test_name = 'a body of one byte more than the limit is refused and the user is told';
        $json = $ctrl->body_to_json(str_pad($json_str, controller::MAX_REQUEST_BYTES + 1), $msg);
        $msg_id = $msg->msg_var_lst[0][0];
        $this->assertSame([], $json, $test_name);
        $this->assertSame(msg_id::REQUEST_BODY_TOO_BIG, $msg_id, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_read_check_of_data_user(): void
    {
        $scripts = glob(ROOT_PATH . self::API_SCRIPTS);
        $data_user_scripts = array_filter($scripts,
            fn(string $file) => str_contains(file_get_contents($file), self::DATA_USER));

        $test_name = 'there are api scripts that load the objects of the data user';
        $this->assertNotEmpty($data_user_scripts, $test_name);

        $test_name = 'an object loaded for the data user is never checked for the session user';
        $wrong = array_filter($data_user_scripts,
            fn(string $file) => str_contains(file_get_contents($file), self::CHECK_SESSION_USER));
        $this->assertSame([], array_values($wrong), $test_name);
    }

}
