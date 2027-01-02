<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_typed;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_cache_refresh;
use Zukunft\ZukunftCom\main\php\cfg\system\job_critical_check;
use Zukunft\ZukunftCom\main\php\cfg\system\job_db_cleanup;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status_report;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\enum\source_types;
use Zukunft\ZukunftCom\main\php\shared\enum\user_types;
use Zukunft\ZukunftCom\main\php\shared\helper\mail_sender;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;

/**
 * the code id and the name of the type of each backend object that declares type_code_id or type_name,
 * read from the types of the csv files that the system cache of the fixture holds
 */
final class CfgTypeNameTest extends TestCase
{

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_type_code_id_of_job_handlers(): void
    {
        // without admin mail address, so that no handler could send a mail
        $test_name = 'the critical check handler executes the critical check jobs';
        $job_crt = new job_critical_check(new mail_sender(), '');
        $code_id = $job_crt->type_code_id();
        $this->assertSame(job_types::CRITICAL_CHECK, $code_id, $test_name);

        $test_name = 'the critical check handler does not execute the status report';
        $code_id = $job_crt->type_code_id();
        $this->assertNotSame(job_types::STATUS_REPORT, $code_id, $test_name);

        $test_name = 'the status report handler executes the status report jobs';
        $job_rep = new job_status_report(new mail_sender(), '');
        $code_id = $job_rep->type_code_id();
        $this->assertSame(job_types::STATUS_REPORT, $code_id, $test_name);

        $test_name = 'the status report handler does not execute the critical check';
        $code_id = $job_rep->type_code_id();
        $this->assertNotSame(job_types::CRITICAL_CHECK, $code_id, $test_name);

        $test_name = 'the cleanup handler executes the db cleanup jobs';
        $job_clean = new job_db_cleanup();
        $code_id = $job_clean->type_code_id();
        $this->assertSame(job_types::DB_CLEANUP, $code_id, $test_name);

        $test_name = 'the cleanup handler does not refresh the cache';
        $code_id = $job_clean->type_code_id();
        $this->assertNotSame(job_types::CACHE_REFRESH, $code_id, $test_name);

        $test_name = 'the refresh handler executes the cache refresh jobs';
        $job_refresh = new job_cache_refresh();
        $code_id = $job_refresh->type_code_id();
        $this->assertSame(job_types::CACHE_REFRESH, $code_id, $test_name);

        $test_name = 'the refresh handler does not clean up the db';
        $code_id = $job_refresh->type_code_id();
        $this->assertNotSame(job_types::DB_CLEANUP, $code_id, $test_name);
    }

    public function test_type_code_id_of_job(): void
    {
        $test_name = 'the type code id of a job is the code id of its type';
        $usr = CfgSandboxFixture::user();
        $job = new job($usr);
        $job->set_type(job_types::VALUE_UPDATE, $usr);
        $code_id = $job->type_code_id();
        $this->assertSame(job_types::VALUE_UPDATE, $code_id, $test_name);

        $test_name = 'a job without type has an empty type code id';
        $job = new job($usr);
        $code_id = $job->type_code_id();
        $this->assertSame('', $code_id, $test_name);
    }

    public function test_type_code_id_of_source_and_formula(): void
    {
        $test_name = 'the type code id of a source is the code id of its source type';
        $usr = CfgSandboxFixture::user();
        $src = new source($usr);
        $src->type_id = source_types::XBRL_ID;
        $code_id = $src->type_code_id();
        $this->assertSame(source_types::XBRL, $code_id, $test_name);

        $test_name = 'a source without type has no type code id';
        $src = new source($usr);
        $code_id = $src->type_code_id();
        $this->assertNull($code_id, $test_name);

        $test_name = 'the type code id of a formula is the code id of its formula type';
        $frm = new formula($usr);
        $frm->type_id = formula_types::CALC_ID;
        $code_id = $frm->type_code_id();
        $this->assertSame(formula_types::CALC, $code_id, $test_name);

        $test_name = 'a formula without type has no type code id';
        $frm = new formula($usr);
        $code_id = $frm->type_code_id();
        $this->assertNull($code_id, $test_name);
    }

    public function test_type_code_id_without_overwrite(): void
    {
        $test_name = 'a typed object without own type list logs the missing overwrite as error';
        global $sys;
        $this->typed_base()->type_code_id();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_type_name_of_source_formula_and_user(): void
    {
        $test_name = 'the type name of a source is the name of its source type';
        $usr = CfgSandboxFixture::user();
        $src = new source($usr);
        $src->type_id = source_types::XBRL_ID;
        $typ_name = $src->type_name();
        $this->assertSame(source_types::XBRL_NAME, $typ_name, $test_name);

        $test_name = 'a source without type has an empty type name';
        $src = new source($usr);
        $typ_name = $src->type_name();
        $this->assertSame('', $typ_name, $test_name);

        $test_name = 'the type name of a formula is the name of its formula type';
        $frm = new formula($usr);
        $frm->type_id = formula_types::CALC_ID;
        $typ_name = $frm->type_name();
        $this->assertSame(formula_types::CALC_NAME, $typ_name, $test_name);

        $test_name = 'a formula without type has an empty type name';
        $frm = new formula($usr);
        $typ_name = $frm->type_name();
        $this->assertSame('', $typ_name, $test_name);

        $test_name = 'the type name of a user is the name of its user type';
        $usr = new user();
        $usr->type_id = user_types::VERIFIED_ID;
        $typ_name = $usr->type_name();
        $this->assertSame(user_types::VERIFIED_NAME, $typ_name, $test_name);

        $test_name = 'a user without type has no type name';
        $usr = new user();
        $typ_name = $usr->type_name();
        $this->assertNull($typ_name, $test_name);
    }

    public function test_type_name_of_value_without_overwrite(): void
    {
        $test_name = 'a value has no type, so the missing overwrite is logged as error';
        global $sys;
        $val = new value(CfgSandboxFixture::user());
        $val->type_name();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the type name of a value names the class that misses the overwrite';
        $typ_name = $val->type_name();
        $this->assertStringContainsString(value::class, $typ_name, $test_name);
    }

    public function test_type_name_of_link_without_overwrite(): void
    {
        $test_name = 'a component link has no type name, so the missing overwrite is logged as warning';
        global $sys;
        $cmp_lnk = new component_link(CfgSandboxFixture::user());
        $cmp_lnk->type_name();
        $err_cnt = $sys->errors;
        $log_cnt = $sys->log_dropped;
        $this->assertSame(0, $err_cnt, $test_name);
        $this->assertSame(1, $log_cnt, $test_name);

        $test_name = 'the type name of a component link names the class that misses the overwrite';
        $typ_name = $cmp_lnk->type_name();
        $this->assertStringContainsString(component_link::class, $typ_name, $test_name);
    }

    public function test_type_name_of_typed_base_without_overwrite(): void
    {
        $test_name = 'the typed base object has no type list, so the missing overwrite is logged as error';
        global $sys;
        $this->typed_base()->type_name();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'the type name of the typed base object names the class that misses the overwrite';
        $typ_name = $this->typed_base()->type_name();
        $this->assertStringContainsString(sandbox_typed::class, $typ_name, $test_name);
    }

    /**
     * @return sandbox_typed the base object of the typed sandbox objects, which only a child gives a type list
     */
    private function typed_base(): sandbox_typed
    {
        return new sandbox_typed(CfgSandboxFixture::user());
    }

}
