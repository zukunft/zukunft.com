<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\system\access_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

final class CfgAccessLogTest extends TestCase
{
    // the access log of another web server than the one of the fallback
    private const string LOG_PATH = '/var/log/nginx/access.log';
    // a log that does not exist
    private const string LOG_MISSING = '/nonexistent/access.log';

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

    public function test_of_config(): void
    {
        $test_name = 'the access log of the config is read';
        global $cfg;
        $cfg = $this->config(access_log::PATH_NAMES, self::LOG_PATH);
        $acc_log = access_log::of_config();
        $this->assertEquals(new access_log(self::LOG_PATH), $acc_log, $test_name);

        $test_name = 'without config the access log of the fallback is read';
        $cfg = null;
        $acc_log = access_log::of_config();
        $this->assertEquals(new access_log(def::FALLBACK_ACCESS_LOG), $acc_log, $test_name);
    }

    public function test_is_readable(): void
    {
        $test_name = 'a file with read access is readable';
        $acc_log = new access_log(files::SYSTEM_CONFIG);
        $is_readable = $acc_log->is_readable();
        $this->assertTrue($is_readable, $test_name);

        $test_name = 'a log that does not exist is not readable';
        $acc_log = new access_log(self::LOG_MISSING);
        $is_readable = $acc_log->is_readable();
        $this->assertFalse($is_readable, $test_name);
    }

    /**
     * @param array $names the config.yaml names of the setting
     * @param string $text the text of the setting
     * @return config_numbers the config with only this setting, read from the cached config json without database
     */
    private function config(array $names, string $text): config_numbers
    {
        $phr_rows = array_map(fn(string $name) => [json_fields::NAME => $name], $names);
        $cfg = new config_numbers(new user());
        $cfg->set_cache_json([[json_fields::PHRASES => $phr_rows, json_fields::TEXT_VALUE => $text]]);
        return $cfg;
    }

}
