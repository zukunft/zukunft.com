<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

if (!defined('PHP_PATH')) {
    define('PHP_PATH', ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'main' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR);
}
if (!defined('WEB')) {
    define('WEB', PHP_PATH . 'web' . DIRECTORY_SEPARATOR);
}

include_once WEB . 'const/paths.php';
include_once WEB . 'helper/list_size.php';

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\Config;
use Zukunft\ZukunftCom\main\php\web\helper\list_size;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class ListSizeTest extends TestCase
{
    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_defaults_without_ui_sys_cfg(): void
    {
        global $ui_sys;
        $ui_sys = null;
        $msg = new user_message();

        $this->assertSame(Config::LIMIT_SHORT_LIST, list_size::short_list($msg));
        $this->assertSame(Config::LIMIT_MORE_LIST, list_size::more_list($msg));
    }

    public function test_reads_configured_values_from_ui_sys_cfg(): void
    {
        global $ui_sys;
        $calls = [];
        $cfg = new class ($calls) {
            public function __construct(private array &$calls)
            {
            }

            public function get_by(array $names, user_message $msg, int|float|string|null $default = null): int|float|string|null
            {
                $this->calls[] = ['names' => $names, 'default' => $default];
                return $names[1] === words::INITIAL ? 12 : 48;
            }
        };
        $ui_sys = (object)['cfg' => $cfg];
        $msg = new user_message();

        $this->assertSame(12, list_size::short_list($msg));
        $this->assertSame(48, list_size::more_list($msg));
        $this->assertSame([
            ['names' => [words::ENTRIES, words::INITIAL, words::SELECT], 'default' => Config::LIMIT_SHORT_LIST],
            ['names' => [words::ENTRIES, words::MORE, words::SELECT], 'default' => Config::LIMIT_MORE_LIST],
        ], $calls);
    }
}
