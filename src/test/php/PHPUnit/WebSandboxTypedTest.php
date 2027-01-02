<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the type of a frontend sandbox object, tested with a word, which maps the generic type url var by its parent
 */
final class WebSandboxTypedTest extends TestCase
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
        $test_name = 'the type of the url is the type of the object';
        $msg = new user_message();
        $wrd = new word();
        $wrd->url_mapper([url_var::ID => word_names::PI_ID, url_var::TYPE => phrase_types::MEASURE_ID], $msg);
        $typ_id = $wrd->type_id($msg);
        $this->assertSame(phrase_types::MEASURE_ID, $typ_id, $test_name);

        $test_name = 'a url without type resets the type of the object';
        $wrd->url_mapper([url_var::ID => word_names::PI_ID], $msg);
        $typ_id = $wrd->type_id($msg);
        $this->assertNull($typ_id, $test_name);
    }
}
