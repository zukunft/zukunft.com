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
use stdClass;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\Config;
use Zukunft\ZukunftCom\main\php\web\helper\list_size;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class ListSizeTest extends TestCase
{
    // the configured numbers of entries of the short and the more list, which differ from the defaults
    private const int SHORT_LIST_CONFIGURED = 12;
    private const int MORE_LIST_CONFIGURED = 48;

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
        $test_name = 'without a ui sys config the default list sizes are used';
        global $ui_sys;
        $ui_sys = null;
        $msg = new user_message();
        $this->assertSame(Config::LIMIT_SHORT_LIST, list_size::short_list($msg), $test_name);
        $this->assertSame(Config::LIMIT_MORE_LIST, list_size::more_list($msg), $test_name);
    }

    public function test_reads_configured_values_from_ui_sys_cfg(): void
    {
        $test_name = 'the list sizes are read from the ui sys config';
        global $ui_sys;
        $calls = [];
        $cfg = new class ($calls, self::SHORT_LIST_CONFIGURED, self::MORE_LIST_CONFIGURED) {
            public function __construct(private array &$calls, private int $short, private int $more)
            {
            }
            public function get_by(
                array $names,
                user_message $msg,
                int|float|string|null $default = null
            ): int|float|string|null {
                $this->calls[] = [$names, $default];
                return $names[1] === words::INITIAL ? $this->short : $this->more;
            }
        };
        $ui_sys = new stdClass();
        $ui_sys->cfg = $cfg;
        $msg = new user_message();
        $this->assertSame(self::SHORT_LIST_CONFIGURED, list_size::short_list($msg), $test_name);
        $this->assertSame(self::MORE_LIST_CONFIGURED, list_size::more_list($msg), $test_name);

        $test_name = 'the config is asked with the list size names and the defaults';
        $this->assertSame([
            [[words::ENTRIES, words::INITIAL, words::SELECT], Config::LIMIT_SHORT_LIST],
            [[words::ENTRIES, words::MORE, words::SELECT], Config::LIMIT_MORE_LIST],
        ], $calls, $test_name);
    }
}
