<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\object_mapper;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time_series;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

/**
 * get_source of each backend class that declares it, tested on a child that does not overwrite it again
 */
final class CfgGetSourceTest extends TestCase
{
    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_get_source_object_mapper(): void
    {
        $test_name = 'the source of an import object is created from its json';
        $msg = new user_message($this->usr);
        $map = new object_mapper();
        $json = [json_fields::SOURCE => [json_fields::NAME => sources::SIB]];
        $src_name = $map->get_source($json, $msg)->name();
        $this->assertSame(sources::SIB, $src_name, $test_name);

        $test_name = 'a source name that is not in the import cache is reported';
        $json = [json_fields::SOURCE => sources::SIB];
        $map->get_source($json, $msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::SOURCE_MISSING_IMPORT, $err_id, $test_name);
    }

    public function test_get_source_ref(): void
    {
        $test_name = 'the source of a reference is the set source';
        $ref = new ref($this->usr);
        $ref->set_source($this->source_sib());
        $src_id = $ref->get_source()->id();
        $this->assertSame(sources::SIB_ID, $src_id, $test_name);

        $test_name = 'a new reference has no source';
        $ref = new ref($this->usr);
        $src = $ref->get_source();
        $this->assertNull($src, $test_name);
    }

    public function test_get_source_sandbox_value(): void
    {
        $test_name = 'a result has no source, because it is calculated';
        $res = new result($this->usr);
        $src = $res->get_source();
        $this->assertNull($src, $test_name);

        $test_name = 'a time series has no source of its own';
        $vts = new value_time_series($this->usr);
        $src = $vts->get_source();
        $this->assertNull($src, $test_name);
    }

    public function test_get_source_value_base(): void
    {
        $test_name = 'the source of a value is the set source';
        $val = new value($this->usr);
        $val->set_source($this->source_sib());
        $src_id = $val->get_source()->id();
        $this->assertSame(sources::SIB_ID, $src_id, $test_name);

        $test_name = 'a new value has no source';
        $val = new value($this->usr);
        $src = $val->get_source();
        $this->assertNull($src, $test_name);
    }

    /**
     * @return source the source of the SI units of the system test user
     */
    private function source_sib(): source
    {
        $src = new source($this->usr);
        $src->set(sources::SIB_ID, sources::SIB);
        return $src;
    }

}
