<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\import\update_put;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;

final class CfgUpdatePutTest extends TestCase
{

    public function test_in_default_language(): void
    {
        $test_name = 'the message of the standard row uses the default language and not the one of the page';
        $msg = new user_message(new user());
        $msg->lan_id = languages::TRANSLATE_ID;
        $upd = new update_put();
        $std_msg = $upd->in_default_language($msg);
        $this->assertSame(languages::DEFAULT_ID, $std_msg->lan_id, $test_name);

        $test_name = 'the message of the standard row does not carry the error of the request';
        $msg = new user_message(new user());
        $msg->add(msg_id::IMPORT_UPLOAD_EMPTY, []);
        $upd = new update_put();
        $std_msg = $upd->in_default_language($msg);
        $is_ok = $std_msg->is_ok();
        $this->assertTrue($is_ok, $test_name);
    }

}
