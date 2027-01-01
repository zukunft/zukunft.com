<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

/**
 * the header and the navbar of the page of the system log
 */
final class WebSysLogListPageTest extends TestCase
{
    private const string TITLE_LOG = 'System log';
    // the title of a header without title, as sys_log_list::get_html_header names it
    private const string TITLE_DEFAULT = 'api message';
    private const string TITLE_START = '<' . html_base::TITLE_HTML . '>';
    // the system log view as the view change list of the navbar names it
    private const string ID_SYSTEM_LOG = url_var::ID . url_var::EQ . views::SYSTEM_LOG_ID;

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // without the request cache the views are named by their code id and the page has the fallback theme
        $ui_sys = null;
        $sys = null;
        $this->set_id_translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
        $mtr = $this->previousMtr;
    }

    public function test_get_html_header(): void
    {
        $test_name = 'the header of the system log names the page by its title';
        $msg = new user_message();
        $err_lst = new sys_log_list();
        $head = $err_lst->get_html_header(self::TITLE_LOG, $msg);
        $this->assertStringContainsString(self::TITLE_START . self::TITLE_LOG, $head, $test_name);

        $test_name = 'a header without title is named as an api message';
        $head = $err_lst->get_html_header('', $msg);
        $this->assertStringContainsString(self::TITLE_START . self::TITLE_DEFAULT, $head, $test_name);
    }

    public function test_get_html_navbar(): void
    {
        $test_name = 'the navbar of the system log offers the change of the system log view';
        global $ui_sys;
        $ui_sys = WebPhraseFixture::request_cache();
        $ui_sys->typ_lst_cache->set_system_views([[
            json_fields::ID => views::SYSTEM_LOG_ID,
            json_fields::CODE_ID => views::SYSTEM_LOG,
            json_fields::NAME => self::TITLE_LOG,
        ]]);
        $err_lst = new sys_log_list();
        $nav = $err_lst->get_html_navbar();
        $this->assertStringContainsString(self::ID_SYSTEM_LOG, $nav, $test_name);

        $test_name = 'without the views of the pod the navbar cannot name the system log view';
        $ui_sys = null;
        $nav = $err_lst->get_html_navbar();
        $this->assertStringNotContainsString(self::ID_SYSTEM_LOG, $nav, $test_name);
    }

    /**
     * a translator that shows the message id, so that the test needs no translation file
     */
    private function set_id_translator(): void
    {
        global $mtr;
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }
}
