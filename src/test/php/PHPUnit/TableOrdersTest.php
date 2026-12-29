<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;

final class TableOrdersTest extends TestCase
{

    public function test_parse_positive_and_negative(): void
    {
        $this->assertSame([123, table_orders::NUMERIC_DESC], table_orders::parse('123.numeric_desc'));
        $this->assertSame([-45, table_orders::ALPHA_PARENT_ASC], table_orders::parse('-45.alpha_parent_asc'));

        $this->assertSame([0, table_orders::NUMERIC_ASC], table_orders::parse('abc.numeric_asc'));
        $this->assertSame([123, null], table_orders::parse('123.unknown_order'));
        $this->assertSame([123, null], table_orders::parse('123'));
    }

    public function test_url_value_and_enum_flags(): void
    {
        $this->assertSame('123.numeric_desc', table_orders::NUMERIC_DESC->url_value(123));

        $this->assertTrue(table_orders::NUMERIC_ASC->is_numeric());
        $this->assertTrue(table_orders::NUMERIC_DESC->is_numeric());
        $this->assertFalse(table_orders::ALPHA_ASC->is_numeric());
        $this->assertFalse(table_orders::ALPHA_DESC->is_numeric());
        $this->assertFalse(table_orders::ALPHA_PARENT_ASC->is_numeric());
        $this->assertFalse(table_orders::ALPHA_PARENT_DESC->is_numeric());

        $this->assertTrue(table_orders::ALPHA_PARENT_ASC->with_parent());
        $this->assertTrue(table_orders::ALPHA_PARENT_DESC->with_parent());
        $this->assertFalse(table_orders::ALPHA_ASC->with_parent());
        $this->assertFalse(table_orders::NUMERIC_ASC->with_parent());

        $this->assertTrue(table_orders::NUMERIC_DESC->is_desc());
        $this->assertTrue(table_orders::ALPHA_DESC->is_desc());
        $this->assertTrue(table_orders::ALPHA_PARENT_DESC->is_desc());
        $this->assertFalse(table_orders::NUMERIC_ASC->is_desc());
        $this->assertFalse(table_orders::ALPHA_ASC->is_desc());
        $this->assertFalse(table_orders::ALPHA_PARENT_ASC->is_desc());
    }

    public function test_compare_numeric_alpha_and_nulls(): void
    {
        $this->assertLessThan(0, table_orders::NUMERIC_ASC->compare(1.5, 2.5));
        $this->assertGreaterThan(0, table_orders::NUMERIC_DESC->compare(1.5, 2.5));
        $this->assertSame(0, table_orders::NUMERIC_ASC->compare(2.0, 2.0));

        $this->assertLessThan(0, table_orders::ALPHA_ASC->compare('apple', 'Banana'));
        $this->assertGreaterThan(0, table_orders::ALPHA_DESC->compare('apple', 'Banana'));
        $this->assertSame(0, table_orders::ALPHA_ASC->compare('Alpha', 'alpha'));

        // null values always sort after non-null values in both asc and desc directions
        $this->assertGreaterThan(0, table_orders::NUMERIC_ASC->compare(null, 1.0));
        $this->assertGreaterThan(0, table_orders::NUMERIC_DESC->compare(null, 1.0));
        $this->assertLessThan(0, table_orders::ALPHA_ASC->compare('a', null));
        $this->assertLessThan(0, table_orders::ALPHA_DESC->compare('a', null));
        $this->assertSame(0, table_orders::NUMERIC_ASC->compare(null, null));
    }

}
