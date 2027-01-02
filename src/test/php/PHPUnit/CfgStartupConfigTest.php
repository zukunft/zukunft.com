<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\startup_config;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;

final class CfgStartupConfigTest extends TestCase
{
    // the id of the first config key word like test_words::CONFIG_KEY_ID_OFFSET, because a config key has no id const
    private const int KEY_ID_OFFSET = 900;
    // the url name of a pinned view as in PinnedPagesTest
    private const string URL_NAME = 'system_test_pinned_page';
    // a text of the start page
    private const string TEXT = 'Welcome';

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        $sys = CfgListFixture::type_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_startup_of(): void
    {
        $test_name = 'a value with one key below startup is the config value of the key';
        $msg = new user_message();
        $cfg_sta = new startup_config();
        $val = $this->config_value([triples::WELCOME_TEXT], $msg);
        $startup = $cfg_sta->startup_of([$val]);
        $this->assertSame([triples::WELCOME_TEXT => [words::SYS_CONF_VALUE => self::TEXT]], $startup, $test_name);

        $test_name = 'the fields of a pinned view are below its url name and language';
        $pin_keys = [triples::PINNED_VIEWS, self::URL_NAME, words::NAME];
        $val = $this->config_value($pin_keys, $msg);
        $val_lan = $this->config_value([...$pin_keys, languages::TRANSLATE], $msg);
        $startup = $cfg_sta->startup_of([$val, $val_lan]);
        $pin = [words::NAME => self::TEXT, languages::TRANSLATE => [words::NAME => self::TEXT]];
        $this->assertSame([triples::PINNED_VIEWS => [self::URL_NAME => $pin]], $startup, $test_name);

        $test_name = 'a value with two keys that are no pinned view is left out and logged';
        global $sys;
        $val = $this->config_value([triples::WELCOME_TEXT, triples::INTRO_LINK], $msg);
        $startup = $cfg_sta->startup_of([$val]);
        $dropped = $sys->log_dropped;
        $this->assertSame([], $startup, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    /**
     * @param array $names the names of the config key words of the value
     * @param user_message $msg the message of the test block
     * @return value_text the start page text of the given config keys
     */
    private function config_value(array $names, user_message $msg): value_text
    {
        $usr = new user();
        $wrd_lst = [];
        foreach ($names as $i => $name) {
            $wrd_lst[] = CfgListFixture::list_word($usr, self::KEY_ID_OFFSET + $i, $name);
        }
        $phr_lst = CfgListFixture::phrases_of($usr, ...$wrd_lst);
        return new value_text($usr, self::TEXT, $phr_lst->get_grp_id($msg, false));
    }

}
