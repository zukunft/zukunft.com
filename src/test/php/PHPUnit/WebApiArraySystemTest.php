<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\component\component_exe;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\log\log;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\system\job;
use Zukunft\ZukunftCom\main\php\web\system\sys_log;
use Zukunft\ZukunftCom\main\php\web\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\word;

/**
 * the api arrays of the frontend log entries, jobs and lists, which the frontend sends to the backend, and the api
 * names of the frontend classes
 */
final class WebApiArraySystemTest extends TestCase
{
    // values::TIME in the atom format of the api array
    private const string TIME_ATOM = '2025-06-07T12:30:00+00:00';
    // the id of a system log entry, which has no database row in this db-free test
    private const int SYS_LOG_ID = 1;
    // the code part that has caused a system log entry
    private const string TRACE = 'sys_log_test';

    public function test_log_and_sys_log(): void
    {
        $test_name = 'a log entry of a user sends the user id';
        $msg = new user_message();
        $log_ui = $this->log(users::SYSTEM_TEST_ID);
        $api_arr = $log_ui->api_array([], $msg);
        $usr_id = $api_arr[json_fields::USER_ID];
        $time = $api_arr[json_fields::TIME];
        $this->assertSame(users::SYSTEM_TEST_ID, $usr_id, $test_name);
        $this->assertSame(self::TIME_ATOM, $time, $test_name);

        $test_name = 'a log entry without user sends no user id';
        $log_ui = $this->log(0);
        $api_arr = $log_ui->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::USER_ID, $api_arr, $test_name);

        $test_name = 'a system log entry sends its trace';
        $slg_ui = $this->sys_log();
        $slg_ui->set_trace(self::TRACE);
        $api_arr = $slg_ui->api_array([], $msg);
        $trace = $api_arr[json_fields::TRACE];
        $this->assertSame(self::TRACE, $trace, $test_name);

        $test_name = 'a system log entry without trace and solver sends neither';
        $slg_ui = $this->sys_log();
        $api_arr = $slg_ui->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::TRACE, $api_arr, $test_name);
        $this->assertArrayNotHasKey(json_fields::SOLVER, $api_arr, $test_name);

        $test_name = 'a system log list sends the api array of each entry';
        $log_lst = new sys_log_list();
        $log_lst->add($this->sys_log());
        $api_arr = $log_lst->api_array([], $msg);
        $log_ids = array_column($api_arr, json_fields::ID);
        $this->assertSame([self::SYS_LOG_ID], $log_ids, $test_name);

        $test_name = 'an empty system log list sends an empty list';
        $log_lst = new sys_log_list();
        $api_arr = $log_lst->api_array([], $msg);
        $this->assertSame([], $api_arr, $test_name);
    }

    public function test_job_and_list(): void
    {
        $test_name = 'a started job sends its start time';
        $msg = new user_message();
        $job = $this->job();
        $job->set_start_time(new DateTime(values::TIME));
        $api_arr = $job->api_array([], $msg);
        $start = $api_arr[json_fields::TIME_START];
        $this->assertSame(self::TIME_ATOM, $start, $test_name);

        $test_name = 'a job that has not yet started sends no start and no end time';
        $job = $this->job();
        $api_arr = $job->api_array([], $msg);
        $this->assertArrayNotHasKey(json_fields::TIME_START, $api_arr, $test_name);
        $this->assertArrayNotHasKey(json_fields::TIME_END, $api_arr, $test_name);

        $test_name = 'a list sends the api array of each entry';
        $src_lst = new source_list();
        $src_lst->add($this->source(), $msg);
        $api_arr = $src_lst->api_array([], $msg);
        $src_names = array_column($api_arr, json_fields::NAME);
        $this->assertSame([sources::SIB], $src_names, $test_name);

        $test_name = 'an empty list sends an empty list';
        $src_lst = new source_list();
        $api_arr = $src_lst->api_array([], $msg);
        $this->assertSame([], $api_arr, $test_name);
    }

    public function test_api_class_and_name(): void
    {
        $test_name = 'a frontend object is known to the api by its own class';
        $wrd = new word();
        $cls = $wrd->api_class();
        $this->assertSame(word::class, $cls, $test_name);

        $test_name = 'the db object base class is not replaced by a child class';
        $dbo = new db_object();
        $cls = $dbo->api_class();
        $this->assertSame(db_object::class, $cls, $test_name);

        $test_name = 'the renderer of the component pages is known to the api as component';
        $cmp = $this->component_renderer();
        $cls = $cmp->api_class();
        $this->assertSame(component::class, $cls, $test_name);

        $test_name = 'a component without renderer stays a component';
        $cmp = new component();
        $cls = $cmp->api_class();
        $this->assertSame(component::class, $cls, $test_name);

        $test_name = 'the api name of a frontend class is the name of the class';
        $rest = new rest_call();
        $api_name = $rest->class_to_api_name(word::class);
        $this->assertSame(rest_ctrl::WORD, $api_name, $test_name);

        $test_name = 'the api name of a ref is not the short class name';
        $api_name = $rest->class_to_api_name(ref::class);
        $this->assertSame(url_var::REF_API, $api_name, $test_name);
    }

    /**
     * @param int $usr_id the id of the user who has caused the log entry, 0 for none
     * @return log an open log entry at values::TIME
     */
    private function log(int $usr_id): log
    {
        $log_ui = new log();
        $log_ui->set_time(new DateTime(values::TIME));
        $log_ui->set_user_id($usr_id);
        $log_ui->set_text('');
        $log_ui->set_status(sys_log_statuum::OPEN_ID);
        return $log_ui;
    }

    /**
     * @return sys_log an open system log entry at values::TIME without trace
     */
    private function sys_log(): sys_log
    {
        $slg_ui = new sys_log();
        $slg_ui->set_id(self::SYS_LOG_ID);
        $slg_ui->set_time(new DateTime(values::TIME));
        $slg_ui->set_text('');
        $slg_ui->set_status(sys_log_statuum::OPEN_ID);
        return $slg_ui;
    }

    /**
     * @return job a new value update job requested at values::TIME that has not yet started
     */
    private function job(): job
    {
        $job = new job();
        $job->set_request_time(new DateTime(values::TIME));
        $job->set_start_time(null);
        $job->set_end_time(null);
        $job->set_user_id(users::SYSTEM_TEST_ID);
        $job->set_type(job_types::VALUE_UPDATE_ID);
        $job->set_status(job_statuum::STATUS_NEW);
        $job->set_priority(job_statuum::PRIO_HIGHEST);
        return $job;
    }

    /**
     * @return component the renderer that the frontend builds for the component pages
     */
    private function component_renderer(): component
    {
        return new component_exe();
    }

    /**
     * @return source the international system of units with its id and name
     */
    private function source(): source
    {
        $src = new source();
        $src->set_id(sources::SIB_ID);
        $src->set_name(sources::SIB);
        return $src;
    }
}
