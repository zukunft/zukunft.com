<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\web\log\log;

final class WebLogTest extends TestCase
{
    // the text of a system log entry
    private const string LOG_TEXT = 'database connection lost';

    public function test_set_text(): void
    {
        $test_name = 'the text of the log entry is set';
        $log_ui = new log();
        $log_ui->set_text(self::LOG_TEXT);
        $txt = $log_ui->text();
        $this->assertSame(self::LOG_TEXT, $txt, $test_name);

        $test_name = 'an empty text clears the text of the log entry';
        $log_ui->set_text('');
        $txt = $log_ui->text();
        $this->assertSame('', $txt, $test_name);
    }

    public function test_set_user_name(): void
    {
        $test_name = 'the name of the user of the log entry is set';
        $log_ui = new log();
        $log_ui->set_user_name(users::SYSTEM_TEST_NAME);
        $usr_name = $log_ui->user_name();
        $this->assertSame(users::SYSTEM_TEST_NAME, $usr_name, $test_name);

        $test_name = 'a log entry without user has no user name';
        $log_ui->set_user_name(null);
        $usr_name = $log_ui->user_name();
        $this->assertNull($usr_name, $test_name);
    }

    public function test_set_time(): void
    {
        $test_name = 'the time of the log entry is the time set';
        $log_ui = new log();
        $time = new DateTime();
        $log_ui->set_time($time);
        $log_time = $log_ui->time();
        $this->assertSame($time, $log_time, $test_name);

        $test_name = 'a time set again replaces the time of the log entry';
        $now = new DateTime();
        $log_ui->set_time($now);
        $log_time = $log_ui->time();
        $this->assertSame($now, $log_time, $test_name);
    }

    public function test_set_user_id(): void
    {
        $test_name = 'the user of the log entry is the user id set';
        $log_ui = new log();
        $log_ui->set_user_id(users::SYSTEM_TEST_ADMIN_ID);
        $usr_id = $log_ui->user_id();
        $this->assertSame(users::SYSTEM_TEST_ADMIN_ID, $usr_id, $test_name);

        $test_name = 'the user id zero marks a log entry without user';
        $log_ui->set_user_id(0);
        $usr_id = $log_ui->user_id();
        $this->assertSame(0, $usr_id, $test_name);
    }

    public function test_set_status(): void
    {
        $test_name = 'the status of the log entry is the status set';
        $log_ui = new log();
        $log_ui->set_status(sys_log_statuum::CLOSED_ID);
        $sta_id = $log_ui->status();
        $this->assertSame(sys_log_statuum::CLOSED_ID, $sta_id, $test_name);

        $test_name = 'the status zero marks a log entry without status';
        $log_ui->set_status(0);
        $sta_id = $log_ui->status();
        $this->assertSame(0, $sta_id, $test_name);
    }
}
