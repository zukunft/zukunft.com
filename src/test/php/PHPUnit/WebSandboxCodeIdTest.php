<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

/**
 * the code id of a frontend sandbox object, tested with a source, which maps the code id by its parent
 */
final class WebSandboxCodeIdTest extends TestCase
{
    private mixed $previousUiSys = null;
    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $ui_sys, $sys;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        // without the request cache a url names the view by its code id
        $ui_sys = null;
        // a log entry would open the database, so it is only counted
        $sys = (object)['log_writing' => true, 'log_dropped' => 0, 'typ_lst' => null];
    }

    protected function tearDown(): void
    {
        global $ui_sys, $sys;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the code id of the url is the code id of the object';
        $msg = new user_message();
        $src = new source();
        $src->url_mapper([url_var::ID => sources::SIB_ID, url_var::CODE_ID => sources::SIB_CODE], $msg);
        $code_id = $src->code_id;
        $this->assertSame(sources::SIB_CODE, $code_id, $test_name);

        $test_name = 'a form without the code id field keeps the code id';
        $src->url_mapper([url_var::ID => sources::SIB_ID], $msg);
        $code_id = $src->code_id;
        $this->assertSame(sources::SIB_CODE, $code_id, $test_name);

        $test_name = 'an emptied code id field clears the code id';
        $src->url_mapper([url_var::ID => sources::SIB_ID, url_var::CODE_ID => ''], $msg);
        $code_id = $src->code_id;
        $this->assertNull($code_id, $test_name);
    }
}
