<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\system\sys_log;
use Zukunft\ZukunftCom\main\php\web\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebSysLogListTest extends TestCase
{
    // the ids of the log entries, which have no database row in this db-free test
    private const int WARNING_OLD_ID = 1;
    private const int FATAL_ID = 2;
    private const int NO_LEVEL_ID = 3;
    private const int ERROR_ID = 4;
    private const int WARNING_NEW_ID = 5;
    // the log times of the entries one minute apart, so that the order of each list is clear
    private const string MINUTE_1 = '2024-03-01T08:01:00+00:00';
    private const string MINUTE_2 = '2024-03-01T08:02:00+00:00';
    private const string MINUTE_3 = '2024-03-01T08:03:00+00:00';
    private const string MINUTE_4 = '2024-03-01T08:04:00+00:00';
    private const string MINUTE_5 = '2024-03-01T08:05:00+00:00';
    private const string MINUTE_6 = '2024-03-01T08:06:00+00:00';
    // the most critical level first and the newest warning before the older one
    private const array CRITICAL_NEWEST_FIRST = [
        self::FATAL_ID,
        self::ERROR_ID,
        self::WARNING_NEW_ID,
        self::WARNING_OLD_ID,
        self::NO_LEVEL_ID,
    ];
    // the most critical level first and the longest not updated warning before the other
    private const array CRITICAL_OLDEST_FIRST = [
        self::FATAL_ID,
        self::ERROR_ID,
        self::WARNING_OLD_ID,
        self::WARNING_NEW_ID,
        self::NO_LEVEL_ID,
    ];
    // the open and the assigned entries in the order of the list
    private const array OPEN_OR_ASSIGNED = [
        self::WARNING_OLD_ID,
        self::FATAL_ID,
        self::ERROR_ID,
        self::WARNING_NEW_ID,
    ];
    // the open and the assigned entries without the fatal error, which has a solver
    private const array OPEN_OR_ASSIGNED_FREE = [
        self::WARNING_OLD_ID,
        self::ERROR_ID,
        self::WARNING_NEW_ID,
    ];
    // the configured number of system errors shown at once, which differs from the default
    private const int DISPLAY_LIMIT_CONFIGURED = 25;
    // the fatal error and the error in the order of the list
    private const array CRITICAL = [self::FATAL_ID, self::ERROR_ID];
    // the warnings and the entry without level in the order of the list
    private const array NOT_CRITICAL = [self::WARNING_OLD_ID, self::NO_LEVEL_ID, self::WARNING_NEW_ID];
    // the number of entries kept by the head of the list, which is less than all entries
    private const int HEAD_LIMIT = 2;
    // the first two entries of the list
    private const array FIRST_TWO = [self::WARNING_OLD_ID, self::FATAL_ID];
    // the text, the trace and the id of the program part of the entry that the tables show
    private const string LOG_TEXT = 'the log text of the table';
    private const string LOG_TRACE = 'the trace of the table';
    private const string FUNCTION_ID = '5';
    // the start of a header cell, which only a table with entries has
    private const string TH_TAG = '<' . html_base::TH;

    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
        $ui_sys = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_critical_first(): void
    {
        $test_name = 'the most critical entries first and within a level the newest first';
        $msg = new user_message();
        $this->set_type_cache();
        $err_lst = $this->entries();
        $srt_lst = $err_lst->critical_first(true);
        $ids = $this->ids($srt_lst, $msg);
        $this->assertSame(self::CRITICAL_NEWEST_FIRST, $ids, $test_name);

        $test_name = 'the most critical entries first and within a level the longest not updated first';
        $srt_lst = $err_lst->critical_first(false);
        $ids = $this->ids($srt_lst, $msg);
        $this->assertSame(self::CRITICAL_OLDEST_FIRST, $ids, $test_name);

        $test_name = 'a recent update moves the older warning behind the newer one';
        $err_lst = $this->entries(self::MINUTE_6);
        $srt_lst = $err_lst->critical_first(false);
        $ids = $this->ids($srt_lst, $msg);
        $this->assertSame(self::CRITICAL_NEWEST_FIRST, $ids, $test_name);
    }

    public function test_filtered(): void
    {
        $test_name = 'the filter keeps the entries with one of the given statuum';
        $msg = new user_message();
        $this->set_type_cache();
        $err_lst = $this->entries();
        $flt_lst = $err_lst->filtered([sys_log_statuum::OPEN, sys_log_statuum::ASSIGNED], false);
        $ids = $this->ids($flt_lst, $msg);
        $this->assertSame(self::OPEN_OR_ASSIGNED, $ids, $test_name);

        $test_name = 'the filter of the unassigned entries drops the entries with a solver';
        $flt_lst = $err_lst->filtered([sys_log_statuum::OPEN, sys_log_statuum::ASSIGNED], true);
        $ids = $this->ids($flt_lst, $msg);
        $this->assertSame(self::OPEN_OR_ASSIGNED_FREE, $ids, $test_name);

        $test_name = 'the filter by a status that no entry has keeps no entry';
        $flt_lst = $err_lst->filtered([sys_log_statuum::RESOLVED], false);
        $cnt = $flt_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_display_limit(): void
    {
        $test_name = 'without a config the default number of system errors is shown';
        $msg = new user_message();
        $lim = sys_log_list::display_limit($msg);
        $this->assertSame(def::FALLBACK_USER_ERRORS, $lim, $test_name);

        $test_name = 'the number of system errors shown is read from the config';
        $this->set_config(
            [triples::SYSTEM_ERRORS, words::LIMIT, words::LISTS, words::FRONTEND, words::USER],
            self::DISPLAY_LIMIT_CONFIGURED);
        $lim = sys_log_list::display_limit($msg);
        $this->assertSame(self::DISPLAY_LIMIT_CONFIGURED, $lim, $test_name);
    }

    public function test_critical(): void
    {
        $test_name = 'the fatal errors and the errors are critical';
        $msg = new user_message();
        $this->set_type_cache();
        $err_lst = $this->entries();
        $flt_lst = $err_lst->critical(true);
        $ids = $this->ids($flt_lst, $msg);
        $this->assertSame(self::CRITICAL, $ids, $test_name);

        $test_name = 'the warnings and the entries without level are not critical';
        $flt_lst = $err_lst->critical(false);
        $ids = $this->ids($flt_lst, $msg);
        $this->assertSame(self::NOT_CRITICAL, $ids, $test_name);
    }

    public function test_head(): void
    {
        $test_name = 'only the first entries are kept';
        $msg = new user_message();
        $err_lst = $this->entries();
        $head_lst = $err_lst->head(self::HEAD_LIMIT);
        $ids = $this->ids($head_lst, $msg);
        $this->assertSame(self::FIRST_TWO, $ids, $test_name);

        $test_name = 'a limit of zero keeps no entry';
        $head_lst = $err_lst->head(0);
        $is_empty = $head_lst->is_empty();
        $this->assertTrue($is_empty, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'the table of a user shows the text of an entry';
        $err_lst = $this->described_entries();
        $tbl_html = $err_lst->display();
        $this->assertStringContainsString(self::LOG_TEXT, $tbl_html, $test_name);

        $test_name = 'the table of a list without entries has no header';
        $err_lst = new sys_log_list();
        $tbl_html = $err_lst->display();
        $this->assertStringNotContainsString(self::TH_TAG, $tbl_html, $test_name);
    }

    public function test_display_admin(): void
    {
        $test_name = 'the table of the admin view shows the trace of an entry';
        $msg = new user_message();
        $this->set_type_cache();
        $usr = WebUserFixture::ip_only($msg);
        $err_lst = $this->described_entries();
        $tbl_html = $err_lst->display_admin($usr);
        $this->assertStringContainsString(self::LOG_TRACE, $tbl_html, $test_name);

        $test_name = 'a user who is no admin gets no link that closes the entry';
        $tbl_html = $err_lst->display_admin($usr);
        $this->assertStringNotContainsString(views::ERROR_UPDATE, $tbl_html, $test_name);
    }

    /**
     * @param string|null $old_warning_update the time of the last update of the older warning or null if not updated
     * @return sys_log_list the log entries of the tests in the order of their log time
     */
    private function entries(?string $old_warning_update = null): sys_log_list
    {
        $wrn_old = $this->entry(self::WARNING_OLD_ID, sys_log_levels::WARNING_ID, self::MINUTE_1);
        if ($old_warning_update !== null) {
            $wrn_old->update_time = new DateTime($old_warning_update);
        }
        $err_ftl = $this->entry(self::FATAL_ID, sys_log_levels::FATAL_ID, self::MINUTE_2, sys_log_statuum::ASSIGNED_ID);
        $err_ftl->set_solver_id(users::SYSTEM_TEST_ADMIN_ID);
        $err_lst = new sys_log_list();
        $err_lst->add($wrn_old);
        $err_lst->add($err_ftl);
        $err_lst->add($this->entry(self::NO_LEVEL_ID, null, self::MINUTE_3, sys_log_statuum::CLOSED_ID));
        $err_lst->add($this->entry(self::ERROR_ID, sys_log_levels::ERROR_ID, self::MINUTE_4));
        $err_lst->add($this->entry(self::WARNING_NEW_ID, sys_log_levels::WARNING_ID, self::MINUTE_5));
        return $err_lst;
    }

    /**
     * @return sys_log_list one error with the text, the trace and the program part that the tables show
     */
    private function described_entries(): sys_log_list
    {
        $slg = $this->entry(self::ERROR_ID, sys_log_levels::ERROR_ID, self::MINUTE_1);
        $slg->set_text(self::LOG_TEXT);
        $slg->set_trace(self::LOG_TRACE);
        $slg->set_function_id(self::FUNCTION_ID);
        $err_lst = new sys_log_list();
        $err_lst->add($slg);
        return $err_lst;
    }

    /**
     * @param int $id the id of the log entry
     * @param int|null $level_id the id of the log level or null if the level is not set
     * @param string $time the log time
     * @param int $status_id the id of the status
     * @return sys_log the log entry with the fields that the order, the filter and the api array need
     */
    private function entry(
        int $id,
        ?int $level_id,
        string $time,
        int $status_id = sys_log_statuum::OPEN_ID
    ): sys_log {
        $slg = new sys_log();
        $slg->set_id($id);
        $slg->level_id = $level_id;
        $slg->set_time(new DateTime($time));
        $slg->log_time = new DateTime($time);
        $slg->set_text('');
        $slg->set_status($status_id);
        $slg->status_id = $status_id;
        return $slg;
    }

    /**
     * @param sys_log_list $err_lst the log entries in the order of a list
     * @param user_message $msg to report a problem of the api array
     * @return int[] the ids of the log entries in the same order
     */
    private function ids(sys_log_list $err_lst, user_message $msg): array
    {
        return array_column($err_lst->api_array([], $msg), json_fields::ID);
    }

    /**
     * fill the frontend cache with the log levels, the log statuum and the user profiles of the tests
     */
    private function set_type_cache(): void
    {
        global $ui_sys;
        $msg = new user_message(); // not reported: a helper, whose types the asserts of the log checks read
        $typ_lst = WebUserFixture::type_cache();
        $typ_lst->set_sys_log_levels([
            $this->type(sys_log_levels::WARNING_ID, sys_log_levels::WARNING, sys_log_levels::WARNING_NAME),
            $this->type(sys_log_levels::ERROR_ID, sys_log_levels::ERROR, sys_log_levels::ERROR_NAME),
            $this->type(sys_log_levels::FATAL_ID, sys_log_levels::FATAL, sys_log_levels::FATAL),
        ], $msg);
        $typ_lst->set_sys_log_statuum([
            $this->type(sys_log_statuum::OPEN_ID, sys_log_statuum::OPEN, sys_log_statuum::OPEN_NAME),
            $this->type(sys_log_statuum::ASSIGNED_ID, sys_log_statuum::ASSIGNED, sys_log_statuum::ASSIGNED),
            $this->type(sys_log_statuum::RESOLVED_ID, sys_log_statuum::RESOLVED, sys_log_statuum::RESOLVED),
            $this->type(sys_log_statuum::CLOSED_ID, sys_log_statuum::CLOSED, sys_log_statuum::CLOSED),
        ], $msg);
        $ui_sys = (object)['cfg' => null, 'typ_lst_cache' => $typ_lst];
    }

    /**
     * @param int $id the id of the type
     * @param string $code_id the code id of the type
     * @param string $name the name of the type
     * @return array the type as the api sends it
     */
    private function type(int $id, string $code_id, string $name): array
    {
        return [
            json_fields::ID => $id,
            json_fields::CODE_ID => $code_id,
            json_fields::NAME => $name,
        ];
    }

    /**
     * set a frontend config that has a value only for the given names, so that a lookup by other names gets the default
     * @param array $names the names of the config value
     * @param int $value the configured value
     */
    private function set_config(array $names, int $value): void
    {
        global $ui_sys;
        $cfg = new class ($names, $value) {
            public function __construct(private array $names, private int $value)
            {
            }

            public function get_by(
                array $names,
                user_message $msg,
                int|float|string|null $default = null
            ): int|float|string|null {
                return $names === $this->names ? $this->value : $default;
            }
        };
        $ui_sys = (object)['cfg' => $cfg];
    }
}
