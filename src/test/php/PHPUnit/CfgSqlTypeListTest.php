<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;

final class CfgSqlTypeListTest extends TestCase
{

    public function test_set(): void
    {
        $test_name = 'set gives the list its types';
        $sc_par_lst = new sql_type_list();
        $sc_par_lst->set([sql_type::PRIME, sql_type::USER]);
        $types = $sc_par_lst->lst;
        $this->assertSame([sql_type::PRIME, sql_type::USER], $types, $test_name);

        $test_name = 'set with no types removes the former types';
        $sc_par_lst->set([]);
        $types = $sc_par_lst->lst;
        $this->assertSame([], $types, $test_name);
    }

    public function test_remove(): void
    {
        $test_name = 'remove returns the list without the type';
        $sc_par_lst = new sql_type_list([sql_type::PRIME, sql_type::USER]);
        $par_lst = $sc_par_lst->remove(sql_type::USER);
        $types = $par_lst->lst;
        $this->assertSame([sql_type::PRIME], $types, $test_name);

        $test_name = 'remove keeps the type in the list it is called on';
        $types = $sc_par_lst->lst;
        $this->assertSame([sql_type::PRIME, sql_type::USER], $types, $test_name);

        $test_name = 'remove of a type that is not in the list changes nothing';
        $par_lst = $sc_par_lst->remove(sql_type::LOG);
        $types = $par_lst->lst;
        $this->assertSame([sql_type::PRIME, sql_type::USER], $types, $test_name);
    }

    public function test_do_log(): void
    {
        $test_name = 'a list with the log type writes the change log';
        $sc_par_lst = new sql_type_list([sql_type::UPDATE, sql_type::LOG]);
        $do_log = $sc_par_lst->do_log();
        $this->assertTrue($do_log, $test_name);

        $test_name = 'a list with the no log type writes no change log';
        $sc_par_lst = new sql_type_list([sql_type::UPDATE, sql_type::NO_LOG]);
        $do_log = $sc_par_lst->do_log();
        $this->assertFalse($do_log, $test_name);
    }

    public function test_is_prime(): void
    {
        $test_name = 'a list with the prime type selects the prime table';
        $sc_par_lst = new sql_type_list([sql_type::PRIME, sql_type::USER]);
        $is_prime = $sc_par_lst->is_prime();
        $this->assertTrue($is_prime, $test_name);

        $test_name = 'a list with the main type does not select the prime table';
        $sc_par_lst = new sql_type_list([sql_type::MAIN]);
        $is_prime = $sc_par_lst->is_prime();
        $this->assertFalse($is_prime, $test_name);
    }

    public function test_is_main(): void
    {
        $test_name = 'a list with the main type selects the main table';
        $sc_par_lst = new sql_type_list([sql_type::MAIN]);
        $is_main = $sc_par_lst->is_main();
        $this->assertTrue($is_main, $test_name);

        $test_name = 'a list with the most type does not select the main table';
        $sc_par_lst = new sql_type_list([sql_type::MOST]);
        $is_main = $sc_par_lst->is_main();
        $this->assertFalse($is_main, $test_name);
    }

    public function test_is_big(): void
    {
        $test_name = 'a list with the big type selects the big table';
        $sc_par_lst = new sql_type_list([sql_type::BIG]);
        $is_big = $sc_par_lst->is_big();
        $this->assertTrue($is_big, $test_name);

        $test_name = 'a list with the prime type does not select the big table';
        $sc_par_lst = new sql_type_list([sql_type::PRIME]);
        $is_big = $sc_par_lst->is_big();
        $this->assertFalse($is_big, $test_name);
    }

    public function test_is_standard(): void
    {
        $test_name = 'a list with the standard type saves only the value';
        $sc_par_lst = new sql_type_list([sql_type::STANDARD]);
        $is_standard = $sc_par_lst->is_standard();
        $this->assertTrue($is_standard, $test_name);

        $test_name = 'a list with the user type saves also the sandbox fields';
        $sc_par_lst = new sql_type_list([sql_type::USER]);
        $is_standard = $sc_par_lst->is_standard();
        $this->assertFalse($is_standard, $test_name);
    }

    public function test_is_geo(): void
    {
        $test_name = 'a list with the geo type uses geo points';
        $sc_par_lst = new sql_type_list([sql_type::GEO]);
        $is_geo = $sc_par_lst->is_geo();
        $this->assertTrue($is_geo, $test_name);

        $test_name = 'a list with the text type uses no geo points';
        $sc_par_lst = new sql_type_list([sql_type::TEXT]);
        $is_geo = $sc_par_lst->is_geo();
        $this->assertFalse($is_geo, $test_name);
    }

    public function test_extension(): void
    {
        $test_name = 'the extension of a list joins the extension of each type';
        $sc_par_lst = new sql_type_list([sql_type::PRIME, sql_type::USER]);
        $ext = $sc_par_lst->extension();
        $expected = sql::NAME_SEP . sql_type::PRIME->value . sql::NAME_SEP . sql_type::USER->value;
        $this->assertSame($expected, $ext, $test_name);

        $test_name = 'a list of types without name extension has no extension';
        $sc_par_lst = new sql_type_list([sql_type::NUMERIC, sql_type::LOAD]);
        $ext = $sc_par_lst->extension();
        $this->assertSame('', $ext, $test_name);
    }

    public function test_ext_value_type(): void
    {
        $test_name = 'the value type extension leaves out the user extension';
        $sc_par_lst = new sql_type_list([sql_type::TEXT, sql_type::USER]);
        $ext = $sc_par_lst->ext_value_type();
        $this->assertSame('', $ext, $test_name);

        $test_name = 'a list without value type has no value type extension';
        $sc_par_lst = new sql_type_list([sql_type::PRIME]);
        $ext = $sc_par_lst->ext_value_type();
        $this->assertSame('', $ext, $test_name);
    }

}
