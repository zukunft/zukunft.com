<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * id_names of the multi key sandbox, tested on a value, because only the group overwrites it
 * the blocks of the group are in CfgGroupTest
 */
final class CfgIdNamesTest extends TestCase
{
    // the id fields of a value of two prime phrases
    private const array ID_NAMES_TWO = [phrase::FLD_ID . '_1', phrase::FLD_ID . '_2'];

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

    public function test_id_names_sandbox_multi(): void
    {
        $test_name = 'a value of two phrases has one id name per phrase';
        $val = new value($this->usr);
        $val->set_grp(CfgSandboxFixture::group($this->usr, [words::MATH_ID, word_names::PI_ID]));
        $names = $val->id_names();
        $this->assertSame(self::ID_NAMES_TWO, $names, $test_name);

        $test_name = 'a value without phrases has no id names';
        $val = new value($this->usr);
        $names = $val->id_names();
        $this->assertSame([], $names, $test_name);
    }

}
