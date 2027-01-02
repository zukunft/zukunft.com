<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;

final class CfgSqlParTypeTest extends TestCase
{

    public function test_is_function(): void
    {
        $test_name = 'the count of a group is calculated by a sql function';
        $is_function = sql_par_type::COUNT->is_function();
        $this->assertTrue($is_function, $test_name);

        $test_name = 'an integer parameter is used in the where condition';
        $is_function = sql_par_type::INT->is_function();
        $this->assertFalse($is_function, $test_name);
    }

    public function test_is_or(): void
    {
        $test_name = 'a text or parameter connects its condition with or';
        $is_or = sql_par_type::TEXT_OR->is_or();
        $this->assertTrue($is_or, $test_name);

        $test_name = 'a text parameter connects its condition with and';
        $is_or = sql_par_type::TEXT->is_or();
        $this->assertFalse($is_or, $test_name);
    }

    public function test_is_list(): void
    {
        $test_name = 'an integer list parameter selects by a list';
        $is_list = sql_par_type::INT_LIST->is_list();
        $this->assertTrue($is_list, $test_name);

        $test_name = 'an integer parameter selects by one value';
        $is_list = sql_par_type::INT->is_list();
        $this->assertFalse($is_list, $test_name);
    }

    public function test_is_text(): void
    {
        $test_name = 'a user-specific name is a text parameter';
        $is_text = sql_par_type::TEXT_USR->is_text();
        $this->assertTrue($is_text, $test_name);

        $test_name = 'a text list is no single text parameter';
        $is_text = sql_par_type::TEXT_LIST->is_text();
        $this->assertFalse($is_text, $test_name);
    }

}
