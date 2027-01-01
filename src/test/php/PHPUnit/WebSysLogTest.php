<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_functions;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\system\sys_log;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebSysLogTest extends TestCase
{
    // a program trace of a log entry like the backend writes it
    private const string TRACE = '#0 import.php(42): import->put()';
    // the function id zero, which names no program part
    private const string FUNCTION_ID_NONE = '0';
    // the time and the text of a log entry like the backend writes it
    private const string LOG_TIME = '2024-03-01T08:00:00+00:00';
    private const string LOG_TEXT = 'the value could not be saved';
    // the header cells, which the log table still writes as fixed english texts
    private const string HEADER_OWNER = '<' . html_base::TH . '>owner</' . html_base::TH . '>';
    private const string HEADER_TRACE = '<' . html_base::TH . '>trace</' . html_base::TH . '>';
    // the start of a data cell, which a header row never has
    private const string DATA_CELL = '<' . html_base::TD;

    public function test_trace(): void
    {
        $test_name = 'the trace is the program trace set';
        $slg = new sys_log();
        $slg->set_trace(self::TRACE);
        $trc = $slg->trace();
        $this->assertSame(self::TRACE, $trc, $test_name);

        $test_name = 'an empty trace stays empty';
        $slg->set_trace('');
        $trc = $slg->trace();
        $this->assertSame('', $trc, $test_name);
    }

    public function test_program_part(): void
    {
        $test_name = 'the program part is the function id set';
        $slg = new sys_log();
        $slg->set_function_id((string)sys_log_functions::IMPORT_BASE_CONFIG_ID);
        $prg = $slg->prg_part();
        $this->assertSame((string)sys_log_functions::IMPORT_BASE_CONFIG_ID, $prg, $test_name);

        $test_name = 'the function id zero names no program part and stays zero';
        $slg->set_function_id(self::FUNCTION_ID_NONE);
        $prg = $slg->prg_part();
        $this->assertSame(self::FUNCTION_ID_NONE, $prg, $test_name);
    }

    public function test_solver(): void
    {
        $test_name = 'the owner is the solver set';
        $slg = new sys_log();
        $slg->set_solver_id(users::SYSTEM_TEST_ADMIN_ID);
        $own_id = $slg->owner_id();
        $this->assertSame(users::SYSTEM_TEST_ADMIN_ID, $own_id, $test_name);

        $test_name = 'an entry without a solver has no owner';
        $slg->set_solver_id(null);
        $own_id = $slg->owner_id();
        $this->assertNull($own_id, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'the row of a log entry shows the user who has caused it';
        $slg = $this->log_entry();
        $slg->set_user_name(users::SYSTEM_TEST_NAME);
        $row_html = $slg->display();
        $this->assertStringContainsString(users::SYSTEM_TEST_NAME, $row_html, $test_name);

        $test_name = 'the row of a log entry without user name does not name the user';
        $slg = $this->log_entry();
        $row_html = $slg->display();
        $this->assertStringNotContainsString(users::SYSTEM_TEST_NAME, $row_html, $test_name);
    }

    public function test_header(): void
    {
        $test_name = 'the header of the log entries for users has the owner column';
        $slg = new sys_log();
        $hdr_html = $slg->header();
        $this->assertStringContainsString(self::HEADER_OWNER, $hdr_html, $test_name);

        $test_name = 'the header of the log entries for users has no trace column';
        $hdr_html = $slg->header();
        $this->assertStringNotContainsString(self::HEADER_TRACE, $hdr_html, $test_name);
    }

    public function test_header_admin(): void
    {
        $test_name = 'the header of the log entries for admins has the trace column';
        $slg = new sys_log();
        $hdr_html = $slg->header_admin();
        $this->assertStringContainsString(self::HEADER_TRACE, $hdr_html, $test_name);

        $test_name = 'the header of the log entries for admins has no data cell';
        $hdr_html = $slg->header_admin();
        $this->assertStringNotContainsString(self::DATA_CELL, $hdr_html, $test_name);
    }

    public function test_owner_name(): void
    {
        $test_name = 'the owner name is the name of the solver that the api sends';
        $msg = new user_message();
        $slg = new sys_log();
        $slg->set_solver_id(users::SYSTEM_TEST_ADMIN_ID);
        $slg->solver_name = users::SYSTEM_TEST_ADMIN_NAME;
        $own_name = $slg->owner_name($msg);
        $this->assertSame(users::SYSTEM_TEST_ADMIN_NAME, $own_name, $test_name);
    }

    /**
     * @return sys_log an open log entry of the test user with its time and text, but without the name of the user
     */
    private function log_entry(): sys_log
    {
        $slg = new sys_log();
        $slg->set_time(new DateTime(self::LOG_TIME));
        $slg->set_user_id(users::SYSTEM_TEST_ID);
        $slg->set_text(self::LOG_TEXT);
        $slg->set_status(sys_log_statuum::OPEN_ID);
        return $slg;
    }
}
