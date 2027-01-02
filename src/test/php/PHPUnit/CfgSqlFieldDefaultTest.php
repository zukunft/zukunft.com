<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;

final class CfgSqlFieldDefaultTest extends TestCase
{
    // the postgres default of a field without value and the condition of a field that always needs a value
    private const string PG_DEFAULT_NULL = 'DEFAULT NULL';
    private const string PG_NOT_NULL = 'NOT NULL';

    public function test_pg_type(): void
    {
        $test_name = 'a field that may be empty is null by default';
        $pg_type = sql_field_default::NULL->pg_type();
        $this->assertSame(self::PG_DEFAULT_NULL, $pg_type, $test_name);

        $test_name = 'a field that always needs a value has no default';
        $pg_type = sql_field_default::NOT_NULL->pg_type();
        $this->assertSame(self::PG_NOT_NULL, $pg_type, $test_name);
    }

}
