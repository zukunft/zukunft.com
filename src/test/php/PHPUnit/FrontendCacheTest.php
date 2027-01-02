<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class FrontendCacheTest extends TestCase
{
    // the seconds that the frontend has waited for the backend since the last booking
    private const float API_WAIT_SEC = 1.5;

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
    }

    public function test_set_cache(): void
    {
        $test_name = 'the given cache is used by the frontend';
        $ui = new frontend();
        $dto = new data_object();
        $ui->set_cache($dto);
        $cache_dto = $ui->dto;
        $this->assertSame($dto, $cache_dto, $test_name);

        $test_name = 'a second cache replaces the first one';
        $dto_empty = new data_object();
        $ui->set_cache($dto_empty);
        $cache_dto = $ui->dto;
        $this->assertNotSame($dto, $cache_dto, $test_name);
    }

    public function test_set_type_cache(): void
    {
        $test_name = 'a cache without types gets an empty type cache';
        $ui = new frontend();
        $ui->set_type_cache();
        $typ_lst = $ui->dto->typ_lst_cache;
        $this->assertNotNull($typ_lst, $test_name);

        $test_name = 'the types of the cache are kept';
        $typ_lst = new type_lists();
        $dto = new data_object();
        $dto->typ_lst_cache = $typ_lst;
        $ui->set_cache($dto);
        $ui->set_type_cache();
        $typ_lst_cached = $ui->dto->typ_lst_cache;
        $this->assertSame($typ_lst, $typ_lst_cached, $test_name);
    }

    public function test_start_cache(): void
    {
        $test_name = 'the cache of the request gets the language of the page';
        $ui = new frontend();
        $msg = new user_message();
        $msg->lan = languages::TRANSLATE;
        $dto = $ui->start_cache($msg);
        $lan = $dto->lan;
        $this->assertSame(languages::TRANSLATE, $lan, $test_name);

        $test_name = 'a page without language starts a cache without language';
        $msg = new user_message();
        $dto = $ui->start_cache($msg);
        $lan = $dto->lan;
        $this->assertNull($lan, $test_name);
    }

    public function test_book_times(): void
    {
        $test_name = 'the wait for the backend is booked to the time report';
        global $ui_sys;
        global $sys;
        $sys = (object)['times' => $this->time_report()];
        $ui_sys = new data_object();
        $ui_sys->api_wait = self::API_WAIT_SEC;
        frontend::book_times();
        $booked = $sys->times->booked;
        $this->assertSame([[self::API_WAIT_SEC, [], []]], $booked, $test_name);

        $test_name = 'without the cache of the request nothing is booked';
        $sys = (object)['times' => $this->time_report()];
        $ui_sys = null;
        frontend::book_times();
        $booked = $sys->times->booked;
        $this->assertSame([], $booked, $test_name);
    }

    /**
     * @return object a time report that keeps the bookings of the frontend times
     */
    private function time_report(): object
    {
        return new class {
            public array $booked = [];

            public function book_frontend(float $api_wait, array $api_steps, array $html_steps): void
            {
                $this->booked[] = [$api_wait, $api_steps, $html_steps];
            }
        };
    }
}
