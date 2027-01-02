<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * is_named_obj of each backend class that declares it, tested on a child that does not overwrite it again
 * a plain sandbox stands for its own function, because each child overwrites it
 * the first block of the named, the named link, the multi and the value class is in the sandbox class tests
 */
final class CfgIsNamedObjTest extends TestCase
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

    public function test_is_named_obj_sandbox(): void
    {
        $test_name = 'a sandbox object has a name as unique key by default';
        $dbo = $this->plain_sandbox();
        $is_named = $dbo->is_named_obj();
        $this->assertTrue($is_named, $test_name);

        $test_name = 'a sandbox object with an id keeps the name as unique key';
        $dbo->id = words::MATH_ID;
        $is_named = $dbo->is_named_obj();
        $this->assertTrue($is_named, $test_name);
    }

    public function test_is_named_obj_sandbox_named(): void
    {
        $test_name = 'a source has a name as unique key';
        $src = new source($this->usr);
        $src->set(sources::SIB_ID, sources::SIB);
        $is_named = $src->is_named_obj();
        $this->assertTrue($is_named, $test_name);
    }

    public function test_is_named_obj_sandbox_link_named(): void
    {
        $test_name = 'a triple without given name has its generated name as unique key';
        $trp = CfgPhraseFixture::linked_triple();
        $is_named = $trp->is_named_obj();
        $this->assertTrue($is_named, $test_name);
    }

    public function test_is_named_obj_sandbox_multi(): void
    {
        $test_name = 'a new group without phrases has a name as unique key';
        $grp = CfgSandboxFixture::group($this->usr, []);
        $is_named = $grp->is_named_obj();
        $this->assertTrue($is_named, $test_name);
    }

    public function test_is_named_obj_sandbox_value(): void
    {
        $test_name = 'a result is identified by its group and formula and not by a name';
        $res = new result($this->usr);
        $is_named = $res->is_named_obj();
        $this->assertFalse($is_named, $test_name);
    }

    /**
     * @return sandbox the sandbox base object, because each child class overwrites the base function
     */
    private function plain_sandbox(): sandbox
    {
        return new sandbox($this->usr);
    }

}
