<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

final class CfgUserLogTest extends TestCase
{
    // a fixed unix time of the end of a request, so that the result does not depend on the clock
    private const int END = 1800000000;
    // the seconds of the config, which differ from the fallback
    private const int GAP_SEC = 60;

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
        $test_name = 'a session continues with a request within the configured gap';
        global $cfg;
        $cfg = $this->config(user_log::SESSION_GAP_NAMES, self::GAP_SEC);
        $since = user_log::since(self::END)->getTimestamp();
        $this->assertSame(self::END - self::GAP_SEC, $since, $test_name);

        $test_name = 'without config the session continues within the gap of the fallback';
        $cfg = null;
        $since = user_log::since(self::END)->getTimestamp();
        $this->assertSame(self::END - def::FALLBACK_USER_LOG_SESSION_GAP, $since, $test_name);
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
