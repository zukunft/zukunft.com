<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class TableOrdersTest extends TestCase
{

    // an order condition in the url that table_orders does not know
    private const string ORDER_UNKNOWN = 'unknown_order';

    public function test_parse_positive_and_negative(): void
    {
        $test_name = 'a positive id with a known order is parsed';
        $url_value = words::CHF_ID . table_orders::ID_SEP . table_orders::NUMERIC_DESC->value;
        $this->assertSame([words::CHF_ID, table_orders::NUMERIC_DESC], table_orders::parse($url_value), $test_name);

        $test_name = 'a negative id with a parent order is parsed';
        $url_value = -triple_names::PI_ID . table_orders::ID_SEP . table_orders::ALPHA_PARENT_ASC->value;
        $result = table_orders::parse($url_value);
        $this->assertSame([-triple_names::PI_ID, table_orders::ALPHA_PARENT_ASC], $result, $test_name);

        $test_name = 'a not numeric id is parsed as zero';
        $url_value = words::CHF . table_orders::ID_SEP . table_orders::NUMERIC_ASC->value;
        $this->assertSame([0, table_orders::NUMERIC_ASC], table_orders::parse($url_value), $test_name);

        $test_name = 'an unknown order is parsed as null';
        $url_value = words::CHF_ID . table_orders::ID_SEP . self::ORDER_UNKNOWN;
        $this->assertSame([words::CHF_ID, null], table_orders::parse($url_value), $test_name);

        $test_name = 'a missing order is parsed as null';
        $this->assertSame([words::CHF_ID, null], table_orders::parse((string)words::CHF_ID), $test_name);
    }

    public function test_url_value_and_enum_flags(): void
    {
        $test_name = 'the url value combines the id and the order';
        $url_value = words::CHF_ID . table_orders::ID_SEP . table_orders::NUMERIC_DESC->value;
        $this->assertSame($url_value, table_orders::NUMERIC_DESC->url_value(words::CHF_ID), $test_name);

        $test_name = 'the numeric orders are numeric';
        $this->assertTrue(table_orders::NUMERIC_ASC->is_numeric(), $test_name);
        $this->assertTrue(table_orders::NUMERIC_DESC->is_numeric(), $test_name);

        $test_name = 'the alpha orders are not numeric';
        $this->assertFalse(table_orders::ALPHA_ASC->is_numeric(), $test_name);
        $this->assertFalse(table_orders::ALPHA_DESC->is_numeric(), $test_name);
        $this->assertFalse(table_orders::ALPHA_PARENT_ASC->is_numeric(), $test_name);
        $this->assertFalse(table_orders::ALPHA_PARENT_DESC->is_numeric(), $test_name);

        $test_name = 'the parent orders are with parent';
        $this->assertTrue(table_orders::ALPHA_PARENT_ASC->with_parent(), $test_name);
        $this->assertTrue(table_orders::ALPHA_PARENT_DESC->with_parent(), $test_name);

        $test_name = 'the alpha and numeric orders are without parent';
        $this->assertFalse(table_orders::ALPHA_ASC->with_parent(), $test_name);
        $this->assertFalse(table_orders::NUMERIC_ASC->with_parent(), $test_name);

        $test_name = 'the desc orders are desc';
        $this->assertTrue(table_orders::NUMERIC_DESC->is_desc(), $test_name);
        $this->assertTrue(table_orders::ALPHA_DESC->is_desc(), $test_name);
        $this->assertTrue(table_orders::ALPHA_PARENT_DESC->is_desc(), $test_name);

        $test_name = 'the asc orders are not desc';
        $this->assertFalse(table_orders::NUMERIC_ASC->is_desc(), $test_name);
        $this->assertFalse(table_orders::ALPHA_ASC->is_desc(), $test_name);
        $this->assertFalse(table_orders::ALPHA_PARENT_ASC->is_desc(), $test_name);
    }

    public function test_compare_numeric_alpha_and_nulls(): void
    {
        $test_name = 'a lower number is sorted first in asc order';
        $this->assertLessThan(0, table_orders::NUMERIC_ASC->compare(values::E, values::PI), $test_name);

        $test_name = '... and last in desc order';
        $this->assertGreaterThan(0, table_orders::NUMERIC_DESC->compare(values::E, values::PI), $test_name);

        $test_name = 'equal numbers are equal';
        $this->assertSame(0, table_orders::NUMERIC_ASC->compare(values::PI, values::PI), $test_name);

        // the lower case city is before the upper case Zurich only if the case is ignored
        $test_name = 'a text is sorted by the alphabet without case in asc order';
        $this->assertLessThan(0, table_orders::ALPHA_ASC->compare(word_names::CITY, word_names::ZH), $test_name);

        $test_name = '... and reverse in desc order';
        $this->assertGreaterThan(0, table_orders::ALPHA_DESC->compare(word_names::CITY, word_names::ZH), $test_name);

        $test_name = 'texts that differ only in the case are equal';
        $result = table_orders::ALPHA_ASC->compare(ucfirst(word_names::CITY), word_names::CITY);
        $this->assertSame(0, $result, $test_name);

        // null values always sort after non-null values in both asc and desc directions
        $test_name = 'a null number is sorted after a number in asc order';
        $this->assertGreaterThan(0, table_orders::NUMERIC_ASC->compare(null, values::PI), $test_name);

        $test_name = '... and also in desc order';
        $this->assertGreaterThan(0, table_orders::NUMERIC_DESC->compare(null, values::PI), $test_name);

        $test_name = 'a text is sorted before a null text in asc order';
        $this->assertLessThan(0, table_orders::ALPHA_ASC->compare(word_names::CITY, null), $test_name);

        $test_name = '... and also in alpha desc order';
        $this->assertLessThan(0, table_orders::ALPHA_DESC->compare(word_names::CITY, null), $test_name);

        $test_name = 'two nulls are equal';
        $this->assertSame(0, table_orders::NUMERIC_ASC->compare(null, null), $test_name);
    }

}
