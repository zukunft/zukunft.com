<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\web\figure\figure;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;

final class WebFigureTest extends TestCase
{
    // the share price has two decimals, so the number format of the user shows it unchanged
    private const string SHARE_PRICE_TXT = '' . values::SHARE_PRICE;

    private mixed $ui_sys_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->ui_sys_keep = $ui_sys ?? null;
        // the number format reads the configuration and the phrase types of the request cache
        $ui_sys = WebPhraseFixture::request_cache();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->ui_sys_keep;
    }

    public function test_obj_id(): void
    {
        $test_name = 'the object id of a figure is the id of its value';
        $val = new value();
        $val->set_id(groups::CH_2019_MIO);
        $fig = $val->figure();
        $obj_id = $fig->obj_id();
        $this->assertSame(groups::CH_2019_MIO, $obj_id, $test_name);

        $test_name = 'a figure without a value or a result has the object id zero';
        $fig = new figure();
        $obj_id = $fig->obj_id();
        $this->assertSame(0, $obj_id, $test_name);
    }

    public function test_is_result(): void
    {
        $test_name = 'the figure of a result is a result';
        $res = new result();
        $fig = $res->figure();
        $is_res = $fig->is_result();
        $this->assertTrue($is_res, $test_name);

        $test_name = 'the figure of a value is no result';
        $val = new value();
        $fig = $val->figure();
        $is_res = $fig->is_result();
        $this->assertFalse($is_res, $test_name);

        $test_name = 'a figure without a value or a result is no result';
        $fig = new figure();
        $is_res = $fig->is_result();
        $this->assertFalse($is_res, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'a figure shows the number of its value in the format of the user';
        $msg = new user_message();
        $val = new value();
        $val->number = values::SHARE_PRICE;
        $fig = $val->figure();
        $fig_txt = $fig->display($msg);
        $this->assertSame(self::SHARE_PRICE_TXT, $fig_txt, $test_name);

        $test_name = 'the figure of a value without a number shows nothing';
        $val = new value();
        $fig = $val->figure();
        $fig_txt = $fig->display($msg);
        $this->assertSame('', $fig_txt, $test_name);
    }
}
