<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\log\change_log_link;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;

final class WebChangeLogLinkTest extends TestCase
{
    // the header cells of the link column and of the field column, which only the named changes show
    private const string HEAD_LINK = '<th>link</th>';
    private const string HEAD_FIELD = '<th>field</th>';
    // the change texts of a new and of a removed link to the word Pi
    private const string LINK_TO_PI = 'link to ' . word_names::PI;
    private const string UNLINK_FROM_PI = 'unlink from ' . word_names::PI;

    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
        // the change time is shown in the date format of the config
        $ui_sys = (object)['cfg' => new config(), 'typ_lst_cache' => new type_lists()];
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_th(): void
    {
        $test_name = 'the header names the link column';
        $cng_lnk = new change_log_link();
        $head = $cng_lnk->th();
        $this->assertStringContainsString(self::HEAD_LINK, $head, $test_name);

        $test_name = 'the header of the link changes has no field column';
        $head = $cng_lnk->th();
        $this->assertStringNotContainsString(self::HEAD_FIELD, $head, $test_name);
    }

    public function test_tr(): void
    {
        $test_name = 'a new link shows the linked phrase';
        $cng_lnk = new change_log_link();
        $cng_lnk->change_time = new DateTime(test_const::DUMMY_DATETIME);
        $cng_lnk->new_value = word_names::PI;
        $row = $cng_lnk->tr();
        $this->assertStringContainsString(self::LINK_TO_PI, $row, $test_name);

        $test_name = 'a removed link shows the phrase that is no longer linked';
        $cng_lnk = new change_log_link();
        $cng_lnk->change_time = new DateTime(test_const::DUMMY_DATETIME);
        $cng_lnk->old_value = word_names::PI;
        $row = $cng_lnk->tr();
        $this->assertStringContainsString(self::UNLINK_FROM_PI, $row, $test_name);
    }
}
