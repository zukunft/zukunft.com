<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\web\figure\figure_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;

final class WebFigureListTest extends TestCase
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

    public function test_display(): void
    {
        $test_name = 'a figure list shows the numbers of its figures in the format of the user';
        $msg = new user_message();
        $val = new value();
        $val->number = values::SHARE_PRICE;
        $fig_lst = new figure_list();
        $fig_lst->add($val->figure(), $msg);
        $lst_txt = $fig_lst->display($msg);
        $this->assertSame(self::SHARE_PRICE_TXT, $lst_txt, $test_name);

        $test_name = 'an empty figure list shows nothing';
        $fig_lst = new figure_list();
        $lst_txt = $fig_lst->display($msg);
        $this->assertSame('', $lst_txt, $test_name);
    }
}
