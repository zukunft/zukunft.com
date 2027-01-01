<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;

final class CfgAddValueTest extends TestCase
{

    private mixed $sys_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_add_value_data_object(): void
    {
        $test_name = 'a value without group id is added to the values of the import';
        $dto = new data_object($this->usr);
        $dto->add_value(new value($this->usr));
        $val_cnt = $dto->value_list()->count();
        $this->assertSame(1, $val_cnt, $test_name);

        $test_name = 'a value is not added to the pre-calculated results';
        $dto = new data_object($this->usr);
        $dto->add_value(new value($this->usr));
        $res_cnt = $dto->result_list()->count();
        $this->assertSame(0, $res_cnt, $test_name);
    }

}
