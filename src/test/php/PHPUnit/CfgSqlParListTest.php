<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSqlParListTest extends TestCase
{
    // the start of the statement that creates the missing function and of the call of an existing function
    private const string SQL_CREATE = sql::CREATE . ' ' . sql::FUNCTION;
    private const string SQL_CALL = sql::SELECT;
    // the number of statements after two statements with different names have been added
    private const int CNT_TWO_NAMES = 2;

    public function test_with_functions_created(): void
    {
        $test_name = 'the first call of a missing function is replaced by the statement that creates it';
        $par_lst = new sql_par_list();
        $par_lst->add($this->insert(word_names::MATH, self::SQL_CALL));
        $par_lst->add($this->insert(word_names::PI, self::SQL_CALL));
        $sql_list = new sql_par_list();
        $sql_list->add($this->insert(word_names::MATH, self::SQL_CREATE));
        $result = $par_lst->with_functions_created($sql_list);
        $sql_lst = array_map(fn(sql_par $qp) => $qp->sql, $result->lst);
        $this->assertSame([self::SQL_CREATE, self::SQL_CALL], $sql_lst, $test_name);

        $test_name = 'the creation with the parameters of another object does not replace the call';
        $par_lst = new sql_par_list();
        $par_lst->add($this->insert(word_names::MATH, self::SQL_CALL));
        $sql_list = new sql_par_list();
        $sql_list->add($this->insert(word_names::PI, self::SQL_CREATE));
        $result = $par_lst->with_functions_created($sql_list);
        $sql_lst = array_map(fn(sql_par $qp) => $qp->sql, $result->lst);
        $this->assertSame([self::SQL_CALL], $sql_lst, $test_name);
    }

    public function test_sql_functions_missing(): void
    {
        $test_name = 'a function that is not in the database is missing once';
        $par_lst = new sql_par_list();
        $par_lst->add($this->insert(word_names::MATH, self::SQL_CALL));
        $par_lst->add($this->insert(word_names::PI, self::SQL_CALL));
        $result = $par_lst->sql_functions_missing([]);
        $obj_names = $result->object_names();
        $this->assertSame([word_names::MATH], $obj_names, $test_name);

        $test_name = 'a function that is in the database is not missing';
        $par_lst = new sql_par_list();
        $par_lst->add($this->insert(word_names::MATH, self::SQL_CALL));
        $result = $par_lst->sql_functions_missing($par_lst->names());
        $is_empty = $result->is_empty();
        $this->assertTrue($is_empty, $test_name);
    }

    public function test_add_by_name(): void
    {
        $test_name = 'a statement with a new name is added';
        $par_lst = new sql_par_list();
        $par_lst->add_by_name(new sql_par(word::class));
        $par_lst->add_by_name(new sql_par(triple::class));
        $cnt = count($par_lst->lst);
        $this->assertSame(self::CNT_TWO_NAMES, $cnt, $test_name);

        $test_name = 'a statement with a name that is already in the list is not added again';
        $par_lst = new sql_par_list();
        $par_lst->add_by_name(new sql_par(word::class));
        $par_lst->add_by_name(new sql_par(word::class));
        $cnt = count($par_lst->lst);
        $this->assertSame(1, $cnt, $test_name);

        $test_name = 'a missing statement is not added';
        $par_lst = new sql_par_list();
        $par_lst->add_by_name(null);
        $this->assertSame([], $par_lst->lst, $test_name);
    }

    public function test_numeric_names(): void
    {
        $test_name = 'a numeric statement name stays a string';
        $qp = $this->insert(word_names::YEAR_2019, self::SQL_CALL);
        $qp->name = word_names::YEAR_2019;
        $par_lst = new sql_par_list();
        $par_lst->add_by_name($qp);
        $names = $par_lst->names();
        $this->assertSame([word_names::YEAR_2019], $names, $test_name);

        $test_name = 'a numeric object name stays a string';
        $obj_names = $par_lst->object_names();
        $this->assertSame([word_names::YEAR_2019], $obj_names, $test_name);

        $test_name = 'a statement with the same numeric name is not added again';
        $par_lst->add_by_name($qp);
        $cnt = count($par_lst->lst);
        $this->assertSame(1, $cnt, $test_name);
    }

    /**
     * @param string $obj_name the name of the object that the statement writes
     * @param string $sql the statement e.g. the call of the function or the creation of the function
     * @return sql_par the statement of the insert function of a word
     */
    private function insert(string $obj_name, string $sql): sql_par
    {
        $qp = new sql_par(word::class, new sql_type_list([sql_type::INSERT]));
        $qp->obj_name = $obj_name;
        $qp->sql = $sql;
        return $qp;
    }

}
