<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use DateTimeInterface;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\system\job;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebJobTest extends TestCase
{
    // the id of the job, which has no database row in this db-free test
    private const int JOB_ID = 17;
    // the times of the job in the format of the api
    private const string REQUEST_TIME = '2024-03-01T08:00:00+00:00';
    private const string START_TIME = '2024-03-01T08:05:00+00:00';
    private const string END_TIME = '2024-03-01T08:20:00+00:00';
    // the time of the data snap ten minutes resp. two hours after the request, so below resp. above the max delay
    private const string NOW_SOON = '2024-03-01T08:10:00+00:00';
    private const string NOW_LATE = '2024-03-01T10:00:00+00:00';
    // the html form name of the button that cancels the job
    private const string CANCEL_FORM = job::ACTION_FORM_PREFIX . url_var::ACTION_JOB_CANCEL . '_' . self::JOB_ID;
    // the empty header cell above the buttons of the jobs
    private const string HEADER_BUTTON_CELL = '<' . html_base::TH . '></' . html_base::TH . '>';

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $ui_sys = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_request_time(): void
    {
        $test_name = 'the request time is the time set';
        $job = $this->job();
        $job->set_request_time($this->time(self::REQUEST_TIME));
        $req_txt = $this->atom($job->request_time());
        $this->assertSame(self::REQUEST_TIME, $req_txt, $test_name);

        $test_name = 'the start of the job does not change the request time';
        $job = $this->job();
        $job->set_request_time($this->time(self::REQUEST_TIME));
        $job->set_start_time($this->time(self::START_TIME));
        $req_txt = $this->atom($job->request_time());
        $this->assertSame(self::REQUEST_TIME, $req_txt, $test_name);
    }

    public function test_start_time(): void
    {
        $test_name = 'the start time is the time set';
        $job = $this->job();
        $job->set_start_time($this->time(self::START_TIME));
        $sta_txt = $this->atom($job->start_time());
        $this->assertSame(self::START_TIME, $sta_txt, $test_name);

        $test_name = 'a waiting job has no start time';
        $job->set_start_time(null);
        $sta_tim = $job->start_time();
        $this->assertNull($sta_tim, $test_name);
    }

    public function test_end_time(): void
    {
        $test_name = 'the end time is the time set';
        $job = $this->job();
        $job->set_end_time($this->time(self::END_TIME));
        $end_txt = $this->atom($job->end_time());
        $this->assertSame(self::END_TIME, $end_txt, $test_name);

        $test_name = 'an open job has no end time';
        $job->set_end_time(null);
        $end_tim = $job->end_time();
        $this->assertNull($end_tim, $test_name);
    }

    public function test_is_open(): void
    {
        $test_name = 'a job without an end time is open';
        $job = $this->job();
        $job->set_end_time(null);
        $is_open = $job->is_open();
        $this->assertTrue($is_open, $test_name);

        $test_name = 'a job with an end time is not open';
        $job->set_end_time($this->time(self::END_TIME));
        $is_open = $job->is_open();
        $this->assertFalse($is_open, $test_name);
    }

    public function test_is_delayed(): void
    {
        $test_name = 'an open job that has waited longer than the max delay is delayed';
        $job = $this->job_requested();
        $is_delayed = $job->is_delayed($this->time(self::NOW_LATE), def::FALLBACK_JOB_MAX_DELAY);
        $this->assertTrue($is_delayed, $test_name);

        $test_name = 'an open job that has waited less than the max delay is not delayed';
        $is_delayed = $job->is_delayed($this->time(self::NOW_SOON), def::FALLBACK_JOB_MAX_DELAY);
        $this->assertFalse($is_delayed, $test_name);

        $test_name = 'an ended job is not delayed even if it has waited long';
        $job->set_end_time($this->time(self::END_TIME));
        $is_delayed = $job->is_delayed($this->time(self::NOW_LATE), def::FALLBACK_JOB_MAX_DELAY);
        $this->assertFalse($is_delayed, $test_name);
    }

    public function test_type(): void
    {
        $test_name = 'the type is the type id set';
        $job = $this->job();
        $job->set_type(job_types::VALUE_UPDATE_ID);
        $typ_id = $job->type();
        $this->assertSame(job_types::VALUE_UPDATE_ID, $typ_id, $test_name);

        $test_name = 'a job without a type has the type id zero';
        $job->set_type(0);
        $typ_id = $job->type();
        $this->assertSame(0, $typ_id, $test_name);
    }

    public function test_type_text(): void
    {
        $test_name = 'the type text is the name of the type in the cache';
        $this->set_type_cache();
        $job = $this->job();
        $job->set_type(job_types::VALUE_UPDATE_ID);
        $typ_txt = $job->type_text();
        $this->assertSame(job_types::VALUE_UPDATE_NAME, $typ_txt, $test_name);

        $test_name = 'without the type cache the type text is the type id';
        $this->clear_type_cache();
        $job->set_type(job_types::VALUE_UPDATE_ID);
        $typ_txt = $job->type_text();
        $this->assertSame((string)job_types::VALUE_UPDATE_ID, $typ_txt, $test_name);
    }

    public function test_status(): void
    {
        $test_name = 'the status is the status set';
        $job = $this->job();
        $job->set_status(job_statuum::STATUS_WAITING);
        $sta = $job->status();
        $this->assertSame(job_statuum::STATUS_WAITING, $sta, $test_name);

        $test_name = 'a job without a status has an empty status';
        $job->set_status('');
        $sta = $job->status();
        $this->assertSame('', $sta, $test_name);
    }

    public function test_status_text(): void
    {
        $test_name = 'the status text of a status id is the name of the status in the cache';
        $this->set_type_cache();
        $job = $this->job();
        $job->set_status((string)job_statuum::STATUS_NEW_ID);
        $sta_txt = $job->status_text();
        $this->assertSame(job_statuum::STATUS_NEW_NAME, $sta_txt, $test_name);

        $test_name = 'the status text of a status that is no id is the status itself';
        $job->set_status(job_statuum::STATUS_WAITING);
        $sta_txt = $job->status_text();
        $this->assertSame(job_statuum::STATUS_WAITING, $sta_txt, $test_name);
    }

    public function test_user_id(): void
    {
        $test_name = 'the user id is the id of the requesting user set';
        $job = $this->job();
        $job->set_user_id(users::SYSTEM_TEST_ID);
        $usr_id = $job->user_id();
        $this->assertSame(users::SYSTEM_TEST_ID, $usr_id, $test_name);

        $test_name = 'a job without a user has the user id zero';
        $job->set_user_id(0);
        $usr_id = $job->user_id();
        $this->assertSame(0, $usr_id, $test_name);
    }

    public function test_user_name(): void
    {
        $test_name = 'the user name is the name sent by the api';
        $job = $this->job();
        $job->user_name = users::SYSTEM_TEST_NAME;
        $usr_name = $job->user_name();
        $this->assertSame(users::SYSTEM_TEST_NAME, $usr_name, $test_name);

        $test_name = 'a job without a user name has an empty user name';
        $job = $this->job();
        $usr_name = $job->user_name();
        $this->assertSame('', $usr_name, $test_name);
    }

    public function test_priority(): void
    {
        $test_name = 'the priority is the priority set';
        $job = $this->job();
        $job->set_priority(job_statuum::PRIO_HIGHEST);
        $pri = $job->priority();
        $this->assertSame(job_statuum::PRIO_HIGHEST, $pri, $test_name);

        $test_name = 'a job without a priority has the priority zero';
        $job->set_priority(0);
        $pri = $job->priority();
        $this->assertSame(0, $pri, $test_name);
    }

    public function test_change_without_user(): void
    {
        $test_name = 'a change without a requesting user is refused and says that the user is missing';
        $msg = new user_message();
        $job = $this->job();
        $is_changed = $job->change(url_var::ACTION_JOB_CANCEL, $msg);
        $usr_missing = $msg->has_msg_id(msg_id::USER_MISSING);
        $this->assertFalse($is_changed, $test_name);
        $this->assertTrue($usr_missing, $test_name);
    }

    public function test_display_with_actions(): void
    {
        $test_name = 'an open job has the button to cancel it';
        global $mtr;
        $mtr = new Translator();
        $job = $this->job_shown();
        $job_html = $job->display_with_actions(false, views::USER_JOBS_ID);
        $this->assertStringContainsString(self::CANCEL_FORM, $job_html, $test_name);

        $test_name = 'an ended job has no button to cancel it';
        $job->set_end_time($this->time(self::END_TIME));
        $job_html = $job->display_with_actions(false, views::USER_JOBS_ID);
        $this->assertStringNotContainsString(self::CANCEL_FORM, $job_html, $test_name);
    }

    public function test_header(): void
    {
        $test_name = 'the header of the jobs with buttons has a cell above the buttons';
        $job = $this->job();
        $hdr_html = $job->header(true);
        $this->assertStringContainsString(self::HEADER_BUTTON_CELL, $hdr_html, $test_name);

        $test_name = 'the header of the jobs without buttons has no cell for them';
        $hdr_html = $job->header();
        $this->assertStringNotContainsString(self::HEADER_BUTTON_CELL, $hdr_html, $test_name);
    }

    /**
     * @return job a job with only its id
     */
    private function job(): job
    {
        $job = new job();
        $job->set_id(self::JOB_ID);
        return $job;
    }

    /**
     * @return job an open job with its request time
     */
    private function job_requested(): job
    {
        $job = $this->job();
        $job->set_request_time($this->time(self::REQUEST_TIME));
        $job->set_end_time(null);
        return $job;
    }

    /**
     * @return job an open job with all fields that its table row shows
     */
    private function job_shown(): job
    {
        $job = $this->job_requested();
        $job->set_start_time(null);
        $job->set_type(job_types::VALUE_UPDATE_ID);
        $job->set_status(job_statuum::STATUS_WAITING);
        $job->set_priority(job_statuum::PRIO_HIGHEST);
        return $job;
    }

    /**
     * @param string $iso a time in the format of the api
     * @return DateTime the time as an object
     */
    private function time(string $iso): DateTime
    {
        return new DateTime($iso);
    }

    /**
     * @param DateTime|null $tim the time to compare
     * @return string|null the time in the format of the api or null if no time is given
     */
    private function atom(?DateTime $tim): ?string
    {
        return $tim?->format(DateTimeInterface::ATOM);
    }

    /**
     * fill the frontend cache with the job type and the job status of the tests
     */
    private function set_type_cache(): void
    {
        global $ui_sys;
        $msg = new user_message(); // not reported: a helper, whose types the asserts of the job checks read
        $typ_lst = new type_lists();
        $typ_lst->set_job_types([[
            json_fields::ID => job_types::VALUE_UPDATE_ID,
            json_fields::CODE_ID => job_types::VALUE_UPDATE,
            json_fields::NAME => job_types::VALUE_UPDATE_NAME,
        ]], $msg);
        $typ_lst->set_job_statuum([[
            json_fields::ID => job_statuum::STATUS_NEW_ID,
            json_fields::CODE_ID => job_statuum::STATUS_NEW,
            json_fields::NAME => job_statuum::STATUS_NEW_NAME,
        ]], $msg);
        $ui_sys = (object)['typ_lst_cache' => $typ_lst];
    }

    /**
     * remove the frontend cache e.g. like before the first api answer
     */
    private function clear_type_cache(): void
    {
        global $ui_sys;
        $ui_sys = null;
    }
}
