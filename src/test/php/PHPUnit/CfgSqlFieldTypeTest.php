<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;

final class CfgSqlFieldTypeTest extends TestCase
{
    // the postgres type of a 64-bit key with auto increase, which sql_field_type writes inline
    private const string PG_AUTO_KEY = 'BIGSERIAL';
    // the mysql type of a 64-bit key, because mysql adds the auto increase later (sql_creator::auto_increment)
    private const string MYSQL_KEY = 'bigint';
    // the mysql type of a text key, because mysql cannot use a text of variable length as a key
    private const string MYSQL_TEXT_KEY = 'char(255)';
    // the end of the text that pg_type and mysql_type return for a case without a type of the dialect
    private const string TYPE_MISSING = ' missing';

    public function test_pg_type(): void
    {
        $test_name = 'a key with auto increase is a postgres serial';
        $pg_type = sql_field_type::KEY_INT->pg_type();
        $this->assertSame(self::PG_AUTO_KEY, $pg_type, $test_name);

        $test_name = 'a key without auto increase is a plain postgres bigint';
        $pg_type = sql_field_type::KEY_INT_NO_AUTO->pg_type();
        $this->assertSame(sql::PG_PAR_INT, $pg_type, $test_name);

        $test_name = 'each field type has a postgres type';
        $missing = array_filter(
            sql_field_type::cases(),
            fn($typ) => str_ends_with($typ->pg_type(), self::TYPE_MISSING)
        );
        $this->assertSame([], $missing, $test_name);
    }

    public function test_mysql_type(): void
    {
        $test_name = 'a text key has a fixed length in mysql';
        $mysql_type = sql_field_type::KEY_TEXT->mysql_type();
        $this->assertSame(self::MYSQL_TEXT_KEY, $mysql_type, $test_name);

        $test_name = 'a key with auto increase is no serial in mysql';
        $mysql_type = sql_field_type::KEY_INT->mysql_type();
        $this->assertSame(self::MYSQL_KEY, $mysql_type, $test_name);

        $test_name = 'each field type has a mysql type';
        $missing = array_filter(
            sql_field_type::cases(),
            fn($typ) => str_ends_with($typ->mysql_type(), self::TYPE_MISSING)
        );
        $this->assertSame([], $missing, $test_name);
    }

    public function test_par_type(): void
    {
        $test_name = 'a key is given as an integer parameter';
        $par_type = sql_field_type::KEY_INT->par_type();
        $this->assertSame(sql_par_type::INT, $par_type, $test_name);

        $test_name = 'a boolean is given as a small integer parameter';
        $par_type = sql_field_type::BOOL->par_type();
        $this->assertSame(sql_par_type::INT_SMALL, $par_type, $test_name);

        $test_name = 'a name is given as a text parameter';
        $par_type = sql_field_type::NAME->par_type();
        $this->assertSame(sql_par_type::TEXT, $par_type, $test_name);
    }

    public function test_is_key(): void
    {
        $test_name = 'a 512-bit key is a key';
        $is_key = sql_field_type::KEY_512->is_key();
        $this->assertTrue($is_key, $test_name);

        $test_name = 'a part of a combined key is no key of its own';
        $is_key = sql_field_type::KEY_PART_INT->is_key();
        $this->assertFalse($is_key, $test_name);
    }

    public function test_is_auto_increment(): void
    {
        $test_name = 'a small integer key increases by itself';
        $is_auto = sql_field_type::KEY_INT_SMALL->is_auto_increment();
        $this->assertTrue($is_auto, $test_name);

        $test_name = 'a key without auto increase does not increase by itself';
        $is_auto = sql_field_type::KEY_INT_NO_AUTO->is_auto_increment();
        $this->assertFalse($is_auto, $test_name);
    }

    public function test_is_key_part(): void
    {
        $test_name = 'a text of a combined key is a key part';
        $is_part = sql_field_type::KEY_PART_TEXT->is_key_part();
        $this->assertTrue($is_part, $test_name);

        $test_name = 'a text key is no key part';
        $is_part = sql_field_type::KEY_TEXT->is_key_part();
        $this->assertFalse($is_part, $test_name);
    }

    public function test_is_unique_part(): void
    {
        $test_name = 'a small integer of a combined unique index is a unique part';
        $is_part = sql_field_type::INT_SMALL_UNIQUE_PART->is_unique_part();
        $this->assertTrue($is_part, $test_name);

        $test_name = 'a unique name is unique on its own and no unique part';
        $is_part = sql_field_type::NAME_UNIQUE->is_unique_part();
        $this->assertFalse($is_part, $test_name);
    }

    public function test_is_unique(): void
    {
        $test_name = 'a unique name is unique';
        $is_unique = sql_field_type::NAME_UNIQUE->is_unique();
        $this->assertTrue($is_unique, $test_name);

        $test_name = 'a part of a unique name is not unique on its own';
        $is_unique = sql_field_type::NAME_UNIQUE_PART->is_unique();
        $this->assertFalse($is_unique, $test_name);
    }

    public function test_is_mysql_index_by_prefix(): void
    {
        $test_name = 'mysql indexes a text by its first chars';
        $by_prefix = sql_field_type::TEXT->is_mysql_index_by_prefix();
        $this->assertTrue($by_prefix, $test_name);

        $test_name = 'mysql indexes a text key completely, because it has a fixed length';
        $by_prefix = sql_field_type::KEY_TEXT->is_mysql_index_by_prefix();
        $this->assertFalse($by_prefix, $test_name);
    }

}
