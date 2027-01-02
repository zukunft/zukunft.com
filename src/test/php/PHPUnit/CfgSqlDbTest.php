<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSqlDbTest extends TestCase
{
    // the placeholder of the first and the second parameter of a postgres statement
    private const string PAR_PG = '$1';
    private const string PAR2_PG = '$2';
    // a query name for the statements that only these tests create
    private const string QUERY_NAME = 'word_phpunit';
    // the page part of a postgres select with the limit and the offset as the only parameters
    private const string PAGE_PG = ' LIMIT $1 OFFSET $2';
    private const string OFFSET = ' OFFSET ';
    // the number of rows and the page of a paged select that differ from the defaults
    private const int PAGE_SIZE = 10;
    private const int PAGE = 2;
    private const int PAGE_NEGATIVE = -1;
    // a database dialect that sql_db does not know
    private const string OTHER_DB_TYPE = 'oracle';
    // the table of the values, whose name mysql reserves
    private const string VALUES_ESC_MYSQL = '`values`';
    // the field name that postgres reserves and that is used as a field name in old tables
    private const string RESERVED_PG = 'user';
    private const string RESERVED_PG_ESC = '"user"';
    // a text with a quote and the same text as a mysql value without connection
    private const string TEXT_QUOTE = "it's";
    private const string TEXT_QUOTE_MYSQL = "'it\\'s'";
    // a year given as a quoted text and the same year as a number
    private const string YEAR_QUOTED = "'2021'";
    private const string YEAR = '2021';
    // a condition that is added as a constant to the sql e.g. by select_by_id_not_owner
    private const string EXCLUDED_ROWS = '(excluded <> 1 OR excluded is NULL)';
    // the conditions of a select by the id of a word, by its name and by its name and owner
    private const string WHERE_ID = ' ' . sql::WHERE . ' ' . word_fields::FLD_ID . ' = ' . self::PAR_PG;
    private const string WHERE_ID_JOIN = ' ' . sql::WHERE . ' ' . sql_db::STD_TBL . sql::TBL_SEP
        . word_fields::FLD_ID . ' = ' . self::PAR_PG;
    private const string WHERE_NAME = word_fields::FLD_NAME . ' = ' . self::PAR_PG;
    private const string WHERE_NAME_OWNER = self::WHERE_NAME . ' ' . sql::AND . ' '
        . user_db::FLD_ID . ' = ' . self::PAR2_PG;
    // the condition of a postgres select by code id that excludes the rows without code id
    private const string CODE_ID_NOT_NULL = sql::AND . ' ' . fields::FLD_CODE_ID . ' IS NOT NULL';
    // the placeholder of a mysql statement, which has no position
    private const string PAR_MYSQL = '?';
    // a field format that sql_db does not know
    private const string OTHER_FORMAT = 'xml';
    // the condition of a select by the id of a group instead of the id of the class
    private const string WHERE_GROUP_ID = ' ' . sql::WHERE . ' ' . group_fields::FLD_ID . ' = ' . self::PAR_PG;
    // the description of the user table, of the standard table and the user value that falls back to the standard
    private const string USR_DESCRIPTION = sql_db::USR_TBL . sql::TBL_SEP . fields::FLD_DESCRIPTION;
    private const string STD_DESCRIPTION = sql_db::STD_TBL . sql::TBL_SEP . fields::FLD_DESCRIPTION;
    private const string USR_OR_STD_DESCRIPTION = sql::THEN . ' ' . self::STD_DESCRIPTION . ' '
        . sql::ELSE . ' ' . self::USR_DESCRIPTION;
    // the join of the components to the component links, of their user changes and the start of a second join
    private const string JOIN_COMPONENT = sql::LEFT_JOIN . ' ' . change_tables::VIEW_COMPONENT . ' ' . sql_db::LNK_TBL
        . ' ' . sql::ON . ' ' . sql_db::STD_TBL . sql::TBL_SEP . component_fields::FLD_ID
        . ' = ' . sql_db::LNK_TBL . sql::TBL_SEP . component_fields::FLD_ID;
    private const string JOIN_COMPONENT_USR_TBL = sql::LEFT_JOIN . ' ' . change_tables::VIEW_COMPONENT_USR;
    private const string JOIN_COMPONENT_USR = self::JOIN_COMPONENT_USR_TBL . ' ' . sql_db::ULK_TBL . ' ' . sql::ON
        . ' ' . sql_db::LNK_TBL . sql::TBL_SEP . component_fields::FLD_ID
        . ' = ' . sql_db::ULK_TBL . sql::TBL_SEP . component_fields::FLD_ID;
    private const string JOIN_COMPONENT_SECOND = sql::LEFT_JOIN . ' ' . change_tables::VIEW_COMPONENT . ' '
        . sql_db::LNK2_TBL;
    // the order by the order number and the end of the select with this order
    private const string ORDER_NBR = sql::ORDER_BY . ' ' . component_link::FLD_ORDER_NBR;
    private const string ORDER_END = self::ORDER_NBR . sql::SEP;
    private const string ORDER_DESC_END = self::ORDER_NBR . ' ' . sql::ORDER_DESC . sql::SEP;
    // the start of a condition that excludes the rows of a user and the condition that excludes the owner
    private const string NOT_USER = user_db::FLD_ID . ' <> ';
    private const string NOT_OWNER = self::NOT_USER . self::PAR2_PG;

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        $sys = new system_object(self::class);
        // a log entry would open the database, so it is only counted in errors and log_dropped, which a test can read
        $sys->log_writing = true;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_retry_delay(): void
    {
        global $cfg;
        $cfg_keep = $cfg ?? null;
        $cfg = new class {
            public function get_by(array $names, int $fallback): int
            {
                return in_array(triples::START_DELAY, $names) ? 1 : 5;
            }
        };
        $test_name = 'the delay starts with the start delay, is doubled with each retry and stays below the max delay';
        $db_con = new sql_db();
        $delays = [$db_con->retry_delay(), $db_con->retry_delay(), $db_con->retry_delay(), $db_con->retry_delay()];
        $cfg = $cfg_keep;
        $this->assertSame([1, 2, 4, 4], $delays, $test_name);
    }

    public function test_add_par(): void
    {
        $test_name = 'a parameter value is used for the execution of the query';
        $db_con = new sql_db();
        $db_con->add_par(sql_par_type::TEXT, word_names::MATH);
        $pars = $db_con->get_par();
        $this->assertSame([word_names::MATH], $pars, $test_name);

        $test_name = 'a constant is part of the sql and no value for the execution';
        $db_con = new sql_db();
        $db_con->add_par(sql_par_type::CONST, self::EXCLUDED_ROWS);
        $pars = $db_con->get_par();
        $this->assertSame([], $pars, $test_name);
    }

    public function test_par_value(): void
    {
        $test_name = 'without position the value of the last parameter';
        $db_con = new sql_db();
        $db_con->add_par(sql_par_type::TEXT, word_names::MATH);
        $db_con->add_par(sql_par_type::TEXT, word_names::PI);
        $par = $db_con->par_value();
        $this->assertSame(word_names::PI, $par, $test_name);

        $test_name = 'the value of the first position is not the last value';
        $par = $db_con->par_value(1);
        $this->assertSame(word_names::MATH, $par, $test_name);
    }

    public function test_par_name(): void
    {
        $test_name = 'the postgres placeholder of the last parameter names its position';
        $db_con = new sql_db();
        $db_con->add_par(sql_par_type::TEXT, word_names::MATH);
        $db_con->add_par(sql_par_type::TEXT, word_names::PI);
        $par = $db_con->par_name();
        $this->assertSame(self::PAR2_PG, $par, $test_name);

        $test_name = 'a mysql placeholder names no position';
        $db_con = new sql_db();
        $db_con->db_type = sql_db::MYSQL;
        $db_con->add_par(sql_par_type::TEXT, word_names::MATH);
        $par = $db_con->par_name();
        $this->assertSame(self::PAR_MYSQL, $par, $test_name);
    }

    public function test_get_class(): void
    {
        $test_name = 'the class of the next query is the class set';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $class = $db_con->get_class();
        $this->assertSame(word::class, $class, $test_name);

        $test_name = 'a connection without query has no class';
        $db_con = new sql_db();
        $class = $db_con->get_class();
        $this->assertSame('', $class, $test_name);
    }

    public function test_get_name_field(): void
    {
        $test_name = 'the name field of a word is the word name';
        $db_con = new sql_db();
        $fld = $db_con->get_name_field(word::class);
        $this->assertSame(word_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'a type has the common type name and no own name field';
        $fld = $db_con->get_name_field(formula_type::class);
        $this->assertSame(fields::FLD_TYPE_NAME, $fld, $test_name);
    }

    public function test_set_id_field(): void
    {
        $test_name = 'a given id field replaces the id field of the class';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->set_id_field(group_fields::FLD_ID);
        $db_con->add_par(sql_par_type::INT, (string)word_names::MATH_ID);
        $sql = $db_con->select_all();
        $this->assertStringContainsString(self::WHERE_GROUP_ID, $sql, $test_name);

        $test_name = 'without a given id field the field given before is not used any more';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->set_id_field(group_fields::FLD_ID);
        $db_con->set_id_field();
        $db_con->add_par(sql_par_type::INT, (string)word_names::MATH_ID);
        $sql = $db_con->select_all();
        $this->assertStringNotContainsString(group_fields::FLD_ID, $sql, $test_name);
    }

    public function test_get_table_name_esc(): void
    {
        $test_name = 'the table of the values is escaped for mysql, which reserves the name';
        $db_con = new sql_db();
        $db_con->db_type = sql_db::MYSQL;
        $tbl = $db_con->get_table_name_esc(value::class);
        $this->assertSame(self::VALUES_ESC_MYSQL, $tbl, $test_name);

        $test_name = 'the table of the words is not escaped';
        $db_con = new sql_db();
        $tbl = $db_con->get_table_name_esc(word::class);
        $this->assertSame(change_tables::WORD, $tbl, $test_name);
    }

    public function test_select_all(): void
    {
        $test_name = 'the select with an id parameter selects by the id';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->add_par(sql_par_type::INT, (string)word_names::MATH_ID);
        $sql = $db_con->select_all();
        $this->assertStringContainsString(self::WHERE_ID, $sql, $test_name);

        $test_name = 'the select without parameter has no condition';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $sql = $db_con->select_all();
        $this->assertStringNotContainsString(sql::WHERE, $sql, $test_name);
    }

    public function test_select_by_code_id(): void
    {
        $test_name = 'the postgres select by code id excludes the rows without code id';
        $db_con = new sql_db();
        $db_con->set_class(view::class);
        $db_con->add_par(sql_par_type::TEXT, views::WORD);
        $sql = $db_con->select_by_code_id();
        $this->assertStringContainsString(self::CODE_ID_NOT_NULL, $sql, $test_name);

        $test_name = 'the mysql select by code id has no condition on a missing code id';
        $db_con = new sql_db();
        $db_con->db_type = sql_db::MYSQL;
        $db_con->set_class(view::class);
        $db_con->add_par(sql_par_type::TEXT, views::WORD);
        $sql = $db_con->select_by_code_id();
        $this->assertStringNotContainsString(self::CODE_ID_NOT_NULL, $sql, $test_name);
    }

    public function test_select_by_field(): void
    {
        $test_name = 'the select by the name field selects by the name';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->add_par(sql_par_type::TEXT, word_names::MATH);
        $sql = $db_con->select_by_field(word_fields::FLD_NAME);
        $this->assertStringContainsString(self::WHERE_NAME, $sql, $test_name);

        $test_name = 'the select without id returns only the given fields';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->set_fields([word_fields::FLD_PLURAL]);
        $db_con->add_par(sql_par_type::TEXT, word_names::MATH);
        $sql = $db_con->select_by_field(word_fields::FLD_NAME, false);
        $this->assertStringNotContainsString(word_fields::FLD_ID, $sql, $test_name);
    }

    public function test_select_by_field_list(): void
    {
        $test_name = 'the select by two fields combines both conditions';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->add_par(sql_par_type::TEXT, word_names::MATH);
        $db_con->add_par(sql_par_type::INT, (string)users::SYSTEM_TEST_ID);
        $sql = $db_con->select_by_field_list([word_fields::FLD_NAME, user_db::FLD_ID]);
        $this->assertStringContainsString(self::WHERE_NAME_OWNER, $sql, $test_name);

        $test_name = 'the select without field and parameter has no condition';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $sql = $db_con->select_by_field_list([]);
        $this->assertStringNotContainsString(sql::WHERE, $sql, $test_name);
    }

    public function test_select_by_id_not_owner(): void
    {
        $test_name = 'the user rows of the other users than the owner are selected';
        $db_con = new sql_db();
        $db_con->set_class(word::class, true);
        $db_con->set_name(self::QUERY_NAME);
        $sql = $db_con->select_by_id_not_owner(word_names::MATH_ID, users::SYSTEM_TEST_ID);
        $this->assertStringContainsString(self::NOT_OWNER, $sql, $test_name);

        $test_name = 'without owner the user rows of all users are selected';
        $db_con = new sql_db();
        $db_con->set_class(word::class, true);
        $db_con->set_name(self::QUERY_NAME);
        $sql = $db_con->select_by_id_not_owner(word_names::MATH_ID);
        $this->assertStringNotContainsString(self::NOT_USER, $sql, $test_name);
    }

    public function test_set_all(): void
    {
        $test_name = 'the user rows of all users are selected only by the name';
        $db_con = new sql_db();
        $db_con->set_class(word::class, true);
        $db_con->set_all();
        $whr = $db_con->set_where_name(word_names::MATH, word_fields::FLD_NAME);
        $this->assertSame(self::WHERE_NAME, $whr, $test_name);

        $test_name = 'the next query selects only the user row of the user again';
        $db_con = new sql_db();
        $db_con->set_class(word::class, true);
        $db_con->set_all();
        $db_con->set_class(word::class, true);
        $whr = $db_con->set_where_name(word_names::MATH, word_fields::FLD_NAME);
        $this->assertStringContainsString(user_db::FLD_ID, $whr, $test_name);
    }

    public function test_get_usr_field(): void
    {
        $test_name = 'the user value of a field falls back to the standard value';
        $db_con = new sql_db();
        $sql = $db_con->get_usr_field(fields::FLD_DESCRIPTION);
        $this->assertStringContainsString(self::USR_OR_STD_DESCRIPTION, $sql, $test_name);

        $test_name = 'an unknown field format is reported as an internal error';
        global $sys;
        $db_con = new sql_db();
        $sql = $db_con->get_usr_field(fields::FLD_DESCRIPTION, field_format: self::OTHER_FORMAT);
        $err_cnt = $sys->errors;
        $this->assertSame('', $sql, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_set_usr_fields(): void
    {
        $test_name = 'a user field is the user value or else the standard value';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->set_usr_fields([fields::FLD_DESCRIPTION]);
        $sql = $db_con->select_all();
        $this->assertStringContainsString(self::USR_OR_STD_DESCRIPTION, $sql, $test_name);

        $test_name = 'the user fields replace the user fields set before';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->set_usr_fields([fields::FLD_DESCRIPTION]);
        $db_con->set_usr_fields([fields::FLD_CODE_ID]);
        $sql = $db_con->select_all();
        $this->assertStringNotContainsString(fields::FLD_DESCRIPTION, $sql, $test_name);
    }

    public function test_set_usr_only_fields(): void
    {
        $test_name = 'a user only field is read from the user table';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->set_usr_only_fields([fields::FLD_DESCRIPTION]);
        $sql = $db_con->select_all();
        $this->assertStringContainsString(self::USR_DESCRIPTION, $sql, $test_name);

        $test_name = 'a user only field has no fallback to the standard value';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->set_usr_only_fields([fields::FLD_DESCRIPTION]);
        $sql = $db_con->select_all();
        $this->assertStringNotContainsString(self::STD_DESCRIPTION, $sql, $test_name);
    }

    public function test_set_join_fields(): void
    {
        $test_name = 'the fields of a joined table are read via a join of the table';
        $db_con = $this->component_links();
        $db_con->set_join_fields(component::FLD_NAMES, component::class);
        $sql = $db_con->select_all();
        $this->assertStringContainsString(self::JOIN_COMPONENT, $sql, $test_name);

        $test_name = 'the fields of a joined table are read without the user changes of the joined table';
        $db_con = $this->component_links_of_user();
        $db_con->set_join_fields(component::FLD_NAMES, component::class);
        $sql = $db_con->select_all();
        $this->assertStringNotContainsString(self::JOIN_COMPONENT_USR_TBL, $sql, $test_name);
    }

    public function test_set_join_usr_fields(): void
    {
        $test_name = 'the user fields of a joined table are read via a join of its user table';
        $db_con = $this->component_links_of_user();
        $db_con->set_join_usr_fields(component::FLD_NAMES_USR, component::class);
        $sql = $db_con->select_all();
        $this->assertStringContainsString(self::JOIN_COMPONENT_USR, $sql, $test_name);

        $test_name = 'the user fields of a table that is joined already add no second join of the table';
        $db_con = $this->component_links_of_user();
        $db_con->set_join_fields(component::FLD_NAMES, component::class);
        $db_con->set_join_usr_fields(component::FLD_NAMES_USR, component::class);
        $sql = $db_con->select_all();
        $this->assertStringNotContainsString(self::JOIN_COMPONENT_SECOND, $sql, $test_name);
    }

    public function test_set_join_usr_num_fields(): void
    {
        $test_name = 'the numeric user fields of a joined table are read via a join of its user table';
        $db_con = $this->component_links_of_user();
        $db_con->set_join_usr_num_fields(component::FLD_NAMES_NUM_USR, component::class);
        $sql = $db_con->select_all();
        $this->assertStringContainsString(self::JOIN_COMPONENT_USR, $sql, $test_name);

        $test_name = 'the numeric user fields of a table joined by the same fields add no second join';
        $db_con = $this->component_links_of_user();
        $fld_id = component_fields::FLD_ID;
        $db_con->set_join_fields(component::FLD_NAMES, component::class, $fld_id, $fld_id);
        $db_con->set_join_usr_num_fields(component::FLD_NAMES_NUM_USR, component::class, $fld_id, $fld_id);
        $sql = $db_con->select_all();
        $this->assertStringNotContainsString(self::JOIN_COMPONENT_SECOND, $sql, $test_name);
    }

    public function test_set_page_par(): void
    {
        $test_name = 'a page after the first adds the offset';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->set_page_par(self::PAGE_SIZE, self::PAGE);
        $sql = $db_con->select_all();
        $this->assertStringContainsString(self::PAGE_PG, $sql, $test_name);

        $test_name = 'a negative page is the first page without offset and with the default limit';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->set_page_par(page: self::PAGE_NEGATIVE);
        $sql = $db_con->select_all();
        $lmt = (int)$db_con->par_value();
        $this->assertStringNotContainsString(self::OFFSET, $sql, $test_name);
        $this->assertSame(sql_db::ROW_LIMIT, $lmt, $test_name);
    }

    public function test_set_order(): void
    {
        $test_name = 'the rows are ordered by the given field in the given direction';
        $db_con = $this->component_links();
        $db_con->set_order(component_link::FLD_ORDER_NBR, sql::ORDER_DESC);
        $sql = $db_con->select_all();
        $this->assertStringEndsWith(self::ORDER_DESC_END, $sql, $test_name);

        $test_name = 'the ascending direction is not added, because it is the default';
        $db_con = $this->component_links();
        $db_con->set_order(component_link::FLD_ORDER_NBR, sql::ORDER_ASC);
        $sql = $db_con->select_all();
        $this->assertStringEndsWith(self::ORDER_END, $sql, $test_name);
    }

    public function test_set_order_text(): void
    {
        $test_name = 'the given order text is added at the end of the select';
        $db_con = $this->component_links();
        $db_con->set_order_text(component_link::FLD_ORDER_NBR);
        $sql = $db_con->select_all();
        $this->assertStringEndsWith(self::ORDER_END, $sql, $test_name);

        $test_name = 'a second order text replaces the first';
        $db_con = $this->component_links();
        $db_con->set_order_text(component_link::FLD_ORDER_NBR);
        $db_con->set_order_text(fields::FLD_DESCRIPTION);
        $sql = $db_con->select_all();
        $this->assertStringNotContainsString(self::ORDER_NBR, $sql, $test_name);
    }

    public function test_set_where_id(): void
    {
        $test_name = 'the condition selects by the given id field';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $whr = $db_con->set_where_id(word_fields::FLD_ID, word_names::MATH_ID);
        $this->assertSame(self::WHERE_ID, $whr, $test_name);

        $test_name = 'the condition of a join query names the field of the standard table';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $whr = $db_con->set_where_id(word_fields::FLD_ID, word_names::MATH_ID, true);
        $this->assertSame(self::WHERE_ID_JOIN, $whr, $test_name);
    }

    public function test_set_where_name(): void
    {
        $test_name = 'the condition selects by the name';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $whr = $db_con->set_where_name(word_names::MATH, word_fields::FLD_NAME);
        $this->assertSame(self::WHERE_NAME, $whr, $test_name);

        $test_name = 'a condition without name is reported as an internal error';
        global $sys;
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $whr = $db_con->set_where_name(name_field: word_fields::FLD_NAME);
        $err_cnt = $sys->errors;
        $this->assertSame('', $whr, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_where_par(): void
    {
        $test_name = 'the condition of a text field has the text as parameter';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $whr = $db_con->where_par([word_fields::FLD_NAME], [word_names::MATH]);
        $par = $db_con->par_value();
        $this->assertSame(self::WHERE_NAME, $whr, $test_name);
        $this->assertSame(word_names::MATH, $par, $test_name);

        $test_name = 'a condition without field is reported as an internal error';
        global $sys;
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $whr = $db_con->where_par([], []);
        $err_cnt = $sys->errors;
        $this->assertSame('', $whr, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_set_join_usr_count_fields(): void
    {
        $test_name = 'the user rows of a word are counted only in the default language';
        $db_con = new sql_db();
        $db_con->set_class(word::class);
        $db_con->set_join_usr_count_fields([user_db::FLD_ID], word::class, word_names::MATH_ID);
        $db_con->set_name(self::QUERY_NAME);
        $sql = $db_con->select_by_set_id();
        $this->assertStringContainsString(language::FLD_ID, $sql, $test_name);

        $test_name = 'the user rows of a component link have no language';
        $db_con = new sql_db();
        $db_con->set_class(component_link::class);
        $db_con->set_join_usr_count_fields([user_db::FLD_ID], component_link::class, word_names::MATH_ID);
        $db_con->set_name(self::QUERY_NAME);
        $sql = $db_con->select_by_set_id();
        $this->assertStringNotContainsString(language::FLD_ID, $sql, $test_name);
    }

    public function test_connected(): void
    {
        $test_name = 'a connection with a link to the database is connected';
        $db_con = new sql_db();
        // any value but false is an open link, so that the test needs no database
        $db_con->postgres_link = true;
        $is_connected = $db_con->connected();
        $this->assertTrue($is_connected, $test_name);

        $test_name = 'a new connection is not yet connected';
        $db_con = new sql_db();
        $is_connected = $db_con->connected();
        $this->assertFalse($is_connected, $test_name);
    }

    public function test_mysqli_format(): void
    {
        $test_name = 'a text is quoted and escaped for mysql also without connection';
        $db_con = new sql_db();
        $val = $db_con->mysqli_format(self::TEXT_QUOTE, sql_db::FLD_FORMAT_TEXT);
        $this->assertSame(self::TEXT_QUOTE_MYSQL, $val, $test_name);

        $test_name = 'an empty text is null for mysql';
        $val = $db_con->mysqli_format('', sql_db::FLD_FORMAT_TEXT);
        $this->assertSame(sql::NULL_VALUE, $val, $test_name);
    }

    public function test_postgres_format(): void
    {
        $test_name = 'a quoted year is a number for postgres if the number format is forced';
        $db_con = new sql_db();
        $val = $db_con->postgres_format(self::YEAR_QUOTED, sql_db::FLD_FORMAT_VAL);
        $this->assertSame(self::YEAR, $val, $test_name);

        $test_name = 'an empty value is null for postgres';
        $val = $db_con->postgres_format('', sql_db::FLD_FORMAT_VAL);
        $this->assertSame(sql::NULL_VALUE, $val, $test_name);
    }

    public function test_sf(): void
    {
        $test_name = 'a text is formatted in the dialect of the connection';
        $db_con = new sql_db();
        $db_con->db_type = sql_db::MYSQL;
        $val = $db_con->sf(self::TEXT_QUOTE);
        $this->assertSame(self::TEXT_QUOTE_MYSQL, $val, $test_name);

        $test_name = 'an unknown dialect keeps the value and is reported as an internal error';
        global $sys;
        $db_con = new sql_db();
        $db_con->db_type = self::OTHER_DB_TYPE;
        $val = $db_con->sf(self::TEXT_QUOTE);
        $err_cnt = $sys->errors;
        $this->assertSame(self::TEXT_QUOTE, $val, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_name_sql_esc(): void
    {
        $test_name = 'postgres escapes a reserved field name';
        $db_con = new sql_db();
        $fld = $db_con->name_sql_esc(self::RESERVED_PG);
        $this->assertSame(self::RESERVED_PG_ESC, $fld, $test_name);

        $test_name = 'a field name that is not reserved is not escaped';
        $fld = $db_con->name_sql_esc(word_fields::FLD_NAME);
        $this->assertSame(word_fields::FLD_NAME, $fld, $test_name);
    }

    public function test_sql_separator_index(): void
    {
        $test_name = 'the separator of the index part names the indexes';
        $db_con = new sql_db();
        $sep = $db_con->sql_separator_index();
        $this->assertStringContainsString(sql_db::SETUP_INDEX, $sep, $test_name);

        $test_name = 'the separator of the index part does not name the foreign keys';
        $sep = $db_con->sql_separator_index();
        $this->assertStringNotContainsString(sql_db::SETUP_FOREIGN_KEY, $sep, $test_name);
    }

    public function test_sql_separator_foreign_key(): void
    {
        $test_name = 'the separator of the foreign key part names the foreign keys';
        $db_con = new sql_db();
        $sep = $db_con->sql_separator_foreign_key();
        $this->assertStringContainsString(sql_db::SETUP_FOREIGN_KEY, $sep, $test_name);

        $test_name = 'the separator of the foreign key part does not name the indexes';
        $sep = $db_con->sql_separator_foreign_key();
        $this->assertStringNotContainsString(sql_db::SETUP_INDEX, $sep, $test_name);
    }

    /**
     * @return sql_db the select of all component links without query name, so that the user is no parameter
     */
    private function component_links(): sql_db
    {
        $db_con = new sql_db();
        $db_con->set_class(component_link::class);
        $db_con->set_fields(component_link::FLD_NAMES);
        return $db_con;
    }

    /**
     * @return sql_db the select of all component links with the user changes, but without joins
     */
    private function component_links_of_user(): sql_db
    {
        $db_con = $this->component_links();
        $db_con->set_usr_num_fields(component_link::FLD_NAMES_NUM_USR);
        return $db_con;
    }

}
