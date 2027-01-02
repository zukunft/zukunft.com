<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_slow_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

final class CfgSystemTimeSlowListTest extends TestCase
{
    // a fixed unix time of the request, so that the start of the period does not depend on the clock
    private const int NOW = 1800000000;
    // the days of the config, which differ from the fallback
    private const int PERIOD_DAYS = 3;

    private mixed $cfg_keep = null;

    protected function setUp(): void
    {
        global $cfg;
        $this->cfg_keep = $cfg ?? null;
    }

    protected function tearDown(): void
    {
        global $cfg;
        $cfg = $this->cfg_keep;
    }

    public function test_since(): void
    {
        $test_name = 'the period of the slow requests starts the configured days before the request';
        global $cfg;
        $cfg = $this->config(system_time_slow_list::PERIOD_PATH, self::PERIOD_DAYS);
        $since = system_time_slow_list::since(self::NOW)->getTimestamp();
        $expected = self::NOW - self::PERIOD_DAYS * system_time_slow_list::SECONDS_PER_DAY;
        $this->assertSame($expected, $since, $test_name);

        $test_name = 'without config the period has the days of the fallback';
        $cfg = null;
        $since = system_time_slow_list::since(self::NOW)->getTimestamp();
        $expected = self::NOW - def::FALLBACK_SLOW_REQUEST_DAYS * system_time_slow_list::SECONDS_PER_DAY;
        $this->assertSame($expected, $since, $test_name);
    }

    /**
     * @param array $names the config.yaml names of the setting
     * @param float $number the value of the setting
     * @return config_numbers the config with only this setting, read from the cached config json without database
     */
    private function config(array $names, float $number): config_numbers
    {
        $phr_rows = array_map(fn(string $name) => [json_fields::NAME => $name], $names);
        $cfg = new config_numbers(new user());
        $cfg->set_cache_json([[json_fields::PHRASES => $phr_rows, json_fields::NUMBER => $number]]);
        return $cfg;
    }

}
