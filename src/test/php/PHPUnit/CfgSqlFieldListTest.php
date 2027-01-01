<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSqlFieldListTest extends TestCase
{
    // a position behind the last field of a list with one field
    private const int POS_AFTER_END = 5;
    // the id field and the sql function Now() as they are written in a sql statement
    private const string SQL_ID_AND_NOW = word_fields::FLD_ID . library::SEPARATOR . sql::NOW;

    public function test_add_par_field(): void
    {
        $test_name = 'a parameter field is added with its field name';
        $fld_lst = new sql_field_list();
        $fld_lst->add_par_field($this->id_field());
        $names = $fld_lst->names();
        $this->assertSame([word_fields::FLD_ID], $names, $test_name);

        $test_name = 'with named parameters the field name gets the parameter prefix';
        $fld_lst = new sql_field_list();
        $fld_lst->add_par_field($this->id_field(), new sql_type_list([sql_type::NAMED_PAR]));
        $names = $fld_lst->names();
        $this->assertSame([sql::PAR_PREFIX . word_fields::FLD_ID], $names, $test_name);
    }

    public function test_add_value(): void
    {
        $test_name = 'a value is added as a constant e.g. for the sql function Now()';
        $fld_lst = new sql_field_list();
        $fld_lst->add_value(sql::NOW);
        $types = $fld_lst->types();
        $this->assertSame([sql_par_type::CONST], $types, $test_name);

        $test_name = 'a value has no name, so the list has no parameter of that name';
        $fld_lst = new sql_field_list();
        $fld_lst->add_value(sql::NOW);
        $has_now = $fld_lst->has(sql::NOW);
        $this->assertFalse($has_now, $test_name);
    }

    public function test_names_or_const(): void
    {
        $test_name = 'a constant is named by its value';
        $fld_lst = $this->id_and_now();
        $names = $fld_lst->names_or_const();
        $this->assertSame([word_fields::FLD_ID, sql::NOW], $names, $test_name);

        $test_name = 'a list without constant has only the names';
        $fld_lst = new sql_field_list();
        $fld_lst->add_par_field($this->id_field());
        $names = $fld_lst->names_or_const();
        $this->assertSame([word_fields::FLD_ID], $names, $test_name);
    }

    public function test_has(): void
    {
        $test_name = 'a field of the list is found by its name';
        $fld_lst = $this->id_and_name();
        $has_id = $fld_lst->has(word_fields::FLD_ID);
        $this->assertTrue($has_id, $test_name);

        $test_name = 'a field that has not been added is not found';
        $fld_lst = new sql_field_list();
        $fld_lst->add_par_field($this->id_field());
        $has_name = $fld_lst->has(word_fields::FLD_NAME);
        $this->assertFalse($has_name, $test_name);
    }

    public function test_pos(): void
    {
        $test_name = 'the position of a field starts with zero';
        $fld_lst = $this->id_and_name();
        $pos = $fld_lst->pos(word_fields::FLD_NAME);
        $this->assertSame(1, $pos, $test_name);
    }

    public function test_type(): void
    {
        $test_name = 'the type of a field is the type of its parameter';
        $fld_lst = $this->id_and_now();
        $type = $fld_lst->type(0);
        $this->assertSame(sql_par_type::INT, $type, $test_name);

        $test_name = 'the type of a value is the constant and not the type of the field before';
        $fld_lst = $this->id_and_now();
        $type = $fld_lst->type(1);
        $this->assertSame(sql_par_type::CONST, $type, $test_name);
    }

    public function test_insert_field(): void
    {
        $test_name = 'a field is inserted at the given position e.g. for the order of a mysql statement';
        $fld_lst = new sql_field_list();
        $fld_lst->add_par_field($this->id_field());
        $fld_lst->insert_field(0, word_fields::FLD_NAME, word_names::MATH, sql_par_type::TEXT);
        $names = $fld_lst->names();
        $this->assertSame([word_fields::FLD_NAME, word_fields::FLD_ID], $names, $test_name);

        $test_name = 'a field inserted after the last position is added at the end';
        $fld_lst = new sql_field_list();
        $fld_lst->add_par_field($this->id_field());
        $fld_lst->insert_field(self::POS_AFTER_END, word_fields::FLD_NAME, word_names::MATH, sql_par_type::TEXT);
        $names = $fld_lst->names();
        $this->assertSame([word_fields::FLD_ID, word_fields::FLD_NAME], $names, $test_name);
    }

    public function test_sql_names(): void
    {
        $test_name = 'the sql names are the names and the constants separated by commas';
        $fld_lst = $this->id_and_now();
        $sql_names = $fld_lst->sql_names();
        $this->assertStringContainsString(self::SQL_ID_AND_NOW, $sql_names, $test_name);

        $test_name = 'an empty list has no sql names';
        $fld_lst = new sql_field_list();
        $sql_names = $fld_lst->sql_names();
        $this->assertSame('', $sql_names, $test_name);
    }

    public function test_values(): void
    {
        $test_name = 'values lists the value of each field';
        $fld_lst = $this->id_and_name();
        $values = $fld_lst->values();
        $this->assertSame([word_names::MATH_ID, word_names::MATH], $values, $test_name);

        $test_name = 'an empty list has no values';
        $fld_lst = new sql_field_list();
        $values = $fld_lst->values();
        $this->assertSame([], $values, $test_name);
    }

    /**
     * @return sql_par_field the id field of the word math
     */
    private function id_field(): sql_par_field
    {
        $fld = new sql_par_field();
        $fld->name = word_fields::FLD_ID;
        $fld->value = word_names::MATH_ID;
        $fld->type = sql_par_type::INT;
        return $fld;
    }

    /**
     * @return sql_field_list the id field of the word math and the sql function Now() as a constant
     */
    private function id_and_now(): sql_field_list
    {
        $fld_lst = new sql_field_list();
        $fld_lst->add_par_field($this->id_field());
        $fld_lst->add_value(sql::NOW);
        return $fld_lst;
    }

    /**
     * @return sql_field_list the id and the name field of the word math
     */
    private function id_and_name(): sql_field_list
    {
        $fld_lst = new sql_field_list();
        $fld_lst->add_par_field($this->id_field());
        $fld_lst->add_field(word_fields::FLD_NAME, word_names::MATH, sql_par_type::TEXT);
        return $fld_lst;
    }

}
