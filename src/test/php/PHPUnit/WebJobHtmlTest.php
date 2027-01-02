<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_functions;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\system\sys_log;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebJobHtmlTest extends TestCase
{
    // the id of the log entry, which has no database row in this db-free test
    private const int LOG_ID = 7;
    // the time, the text and the program trace of a log entry like the backend writes it
    private const string LOG_TIME = '2024-03-01T08:00:00+00:00';
    private const string LOG_TEXT = 'the value could not be saved';
    private const string TRACE = '#0 import.php(42): import->put()';
    // the start of the link that closes a log entry
    private const string CLOSE_URL = url_var::MASK . '=' . views::ERROR_UPDATE;

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $ui_sys = (object)['typ_lst_cache' => $this->type_cache()];
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_display_admin(): void
    {
        $test_name = 'an admin can close the log entry';
        $msg = new user_message();
        $slg = $this->log_entry();
        $row_html = $slg->display_admin(WebUserFixture::admin($msg));
        $this->assertStringContainsString(self::CLOSE_URL, $row_html, $test_name);

        $test_name = 'a user who is not an admin cannot close the log entry';
        $row_html = $slg->display_admin(WebUserFixture::ip_only($msg));
        $this->assertStringNotContainsString(self::CLOSE_URL, $row_html, $test_name);
    }

    public function test_get_html(): void
    {
        $test_name = 'the row of a log entry for an admin has the link to close it';
        $msg = new user_message();
        $slg = $this->log_entry();
        $row_html = $slg->get_html($msg, WebUserFixture::admin($msg));
        $this->assertStringContainsString(self::CLOSE_URL, $row_html, $test_name);

        $test_name = 'the row of a log entry without user has no link to close it';
        $row_html = $slg->get_html($msg);
        $this->assertStringNotContainsString(self::CLOSE_URL, $row_html, $test_name);
    }

    /**
     * @return sys_log an open log entry with all fields that the rows of the admin show
     */
    private function log_entry(): sys_log
    {
        $slg = new sys_log();
        $slg->set_id(self::LOG_ID);
        $slg->set_time(new DateTime(self::LOG_TIME));
        $slg->set_user_name(users::SYSTEM_TEST_NAME);
        $slg->set_text(self::LOG_TEXT);
        $slg->set_trace(self::TRACE);
        $slg->set_function_id((string)sys_log_functions::IMPORT_BASE_CONFIG_ID);
        $slg->set_status(sys_log_statuum::OPEN_ID);
        return $slg;
    }

    /**
     * @return type_lists the type cache with the profiles, which decide who is an admin, and the open and the closed
     *                    log status
     */
    private function type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose status the close links of the asserts read
        $typ_lst = WebUserFixture::type_cache();
        $typ_lst->set_sys_log_statuum([
            WebSmallFixture::type_json(sys_log_statuum::OPEN_ID, sys_log_statuum::OPEN, sys_log_statuum::OPEN_NAME),
            WebSmallFixture::type_json(sys_log_statuum::CLOSED_ID, sys_log_statuum::CLOSED, sys_log_statuum::CLOSED),
        ], $msg);
        return $typ_lst;
    }
}
