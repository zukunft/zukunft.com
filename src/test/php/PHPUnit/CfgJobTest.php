<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgJobTest extends TestCase
{

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        // the status of a job is set by its code id via the preloaded job statuum
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_set_and_get_ref_id(): void
    {
        $test_name = 'the reference of a job has the id that has been set';
        $job = new job(CfgSandboxFixture::user());
        $job->set_ref_id(refs::PI_ID);
        $ref_id = $job->get_ref_id();
        $this->assertSame(refs::PI_ID, $ref_id, $test_name);

        $test_name = 'a job whose reference has been removed has the reference id zero';
        $job = new job(CfgSandboxFixture::user());
        $job->set_ref_id(refs::PI_ID);
        $job->set_ref_id(null);
        $ref_id = $job->get_ref_id();
        $this->assertSame(0, $ref_id, $test_name);
    }

    public function test_get_source_id(): void
    {
        $test_name = 'the source of a job has the id that has been set';
        $job = new job(CfgSandboxFixture::user());
        $job->set_source_id(sources::BFS_ID);
        $src_id = $job->get_source_id();
        $this->assertSame(sources::BFS_ID, $src_id, $test_name);

        $test_name = 'a job without source has the source id zero';
        $job = new job(CfgSandboxFixture::user());
        $src_id = $job->get_source_id();
        $this->assertSame(0, $src_id, $test_name);
    }

    public function test_has_row_id(): void
    {
        $test_name = 'a job with the id of its object names its row';
        $job = new job(CfgSandboxFixture::user());
        $job->row_id = word_names::MATH_ID;
        $has_row = $job->has_row_id();
        $this->assertTrue($has_row, $test_name);

        $test_name = 'a job without the id of its object names no row';
        $job = new job(CfgSandboxFixture::user());
        $has_row = $job->has_row_id();
        $this->assertFalse($has_row, $test_name);
    }

    public function test_set_status_id(): void
    {
        $test_name = 'a user who may set types changes the status of a job';
        $job = new job(CfgSandboxFixture::user());
        $msg = new user_message(CfgSandboxFixture::user());
        $job->set_status_id($this->status_id(job_statuum::STATUS_WORKING), $msg);
        $sta_id = $job->status_id;
        $this->assertSame($this->status_id(job_statuum::STATUS_WORKING), $sta_id, $test_name);

        $test_name = 'a user without the right sets the status of a job without status once';
        $job = new job(CfgSandboxFixture::user());
        $job->status_id = null;
        $msg = new user_message(CfgSandboxFixture::user_ip_only());
        $is_set = $job->set_status_id(job_statuum::STATUS_NEW_ID, $msg);
        $this->assertTrue($is_set, $test_name);

        $test_name = 'a user without the right cannot change the status of a job';
        $job = new job(CfgSandboxFixture::user());
        $msg = new user_message(CfgSandboxFixture::user_ip_only());
        $is_set = $job->set_status_id($this->status_id(job_statuum::STATUS_WORKING), $msg);
        $is_ok = $msg->is_ok();
        $sta_id = $job->status_id;
        $this->assertFalse($is_set, $test_name);
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(job_statuum::STATUS_NEW_ID, $sta_id, $test_name);
    }

    public function test_set_working(): void
    {
        $test_name = 'a job that the caller executes itself is working';
        $job = new job(CfgSandboxFixture::user());
        $job->set_working(CfgSandboxFixture::user());
        $sta_id = $job->status_id;
        $this->assertSame($this->status_id(job_statuum::STATUS_WORKING), $sta_id, $test_name);

        $test_name = 'a user without the right to change the status does not start the job';
        $job = new job(CfgSandboxFixture::user());
        $job->set_working(CfgSandboxFixture::user_ip_only());
        $sta_id = $job->status_id;
        $this->assertSame(job_statuum::STATUS_NEW_ID, $sta_id, $test_name);
    }

    public function test_set_done(): void
    {
        $test_name = 'a job that the caller has executed itself is done';
        $job = new job(CfgSandboxFixture::user());
        $job->set_done(CfgSandboxFixture::user());
        $sta_id = $job->status_id;
        $this->assertSame($this->status_id(job_statuum::STATUS_DONE), $sta_id, $test_name);

        $test_name = 'a user without the right to change the status does not complete the job';
        $job = new job(CfgSandboxFixture::user());
        $job->set_done(CfgSandboxFixture::user_ip_only());
        $sta_id = $job->status_id;
        $this->assertSame(job_statuum::STATUS_NEW_ID, $sta_id, $test_name);
    }

    /**
     * @param string $code_id the code id of the job status e.g. job_statuum::STATUS_DONE
     * @return int the id of the status in the preloaded job statuum
     */
    private function status_id(string $code_id): int
    {
        global $sys;
        return $sys->typ_lst->job_sta->id($code_id);
    }

}
