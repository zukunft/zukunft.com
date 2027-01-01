<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\import\json_key_scan;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgHasUniqueKeysTest extends TestCase
{
    // the name of the import file that the message names
    private const string FILE_NAME = 'phpunit.json';
    // a json object with the name once and a json object with the name twice
    private const string JSON_UNIQUE = '{"' . json_fields::NAME . '":"' . word_names::MATH . '"}';
    private const string JSON_DOUBLE = '{"' . json_fields::NAME . '":"' . word_names::MATH . '","'
        . json_fields::NAME . '":"' . word_names::PI . '"}';

    public function test_has_unique_keys_json_key_scan(): void
    {
        $test_name = 'a json text that uses each key once per object can be imported';
        $msg = new user_message();
        $jks = new json_key_scan();
        $is_unique = $jks->has_unique_keys(self::FILE_NAME, self::JSON_UNIQUE, $msg);
        $this->assertTrue($is_unique, $test_name);

        $test_name = 'a key that is used twice in one object is reported';
        $jks = new json_key_scan();
        $is_unique = $jks->has_unique_keys(self::FILE_NAME, self::JSON_DOUBLE, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_unique, $test_name);
        $this->assertSame(msg_id::IMPORT_JSON_KEY_DOUBLE, $err_id, $test_name);
        $msg->reset();
    }

}
