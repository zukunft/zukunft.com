<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;

final class CfgSqlTypeTest extends TestCase
{

    public function test_prefix(): void
    {
        $test_name = 'the user-specific query name starts with the user type';
        $prefix = sql_type::USER->prefix();
        $this->assertSame(sql_type::USER->value . sql::NAME_SEP, $prefix, $test_name);

        $test_name = 'an insert query name has no prefix';
        $prefix = sql_type::INSERT->prefix();
        $this->assertSame('', $prefix, $test_name);
    }

    public function test_extension(): void
    {
        $test_name = 'an insert query name ends with the insert type';
        $ext = sql_type::INSERT->extension();
        $this->assertSame(sql::NAME_SEP . sql_type::INSERT->value, $ext, $test_name);

        $test_name = 'the type of the values is no query name extension';
        $ext = sql_type::TEXT->extension();
        $this->assertSame('', $ext, $test_name);
    }

}
