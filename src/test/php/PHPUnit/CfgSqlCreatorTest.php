<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_norm;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_db;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSqlCreatorTest extends TestCase
{
    // the script name that the system cache of these tests reports
    private const string SCRIPT_NAME = 'phpunit';
    // a query name for the statements that only these tests create
    private const string QUERY_NAME = 'word_phpunit';
    // the placeholder of the first parameter of a postgres and of each parameter of a mysql statement
    private const string PAR_PG = '$1';
    private const string PAR_MYSQL = '?';
    // the page part of a postgres select with the limit and the offset as the only parameters
    private const string PAGE_PG = ' LIMIT $1 OFFSET $2';
    // the number of rows and the page of a paged select that differ from the defaults
    private const int PAGE_SIZE = 10;
    private const int PAGE = 2;
    // a database dialect that the sql creator does not know
    private const string OTHER_DB_TYPE = 'oracle';
    // no real password
    private const string DUMMY_PW = 'dummy password of the unit test';
    // the field name that postgres reserves and that is used as a field name in old tables
    private const string RESERVED_PG = 'user';
    private const string RESERVED_PG_ESC = '"user"';
    // the table of the values, whose name mysql reserves
    private const string VALUES_ESC_MYSQL = '`values`';
    // the start of the foreign key part of a constraint, which sql_creator writes inline
    private const string FOREIGN_KEY = 'FOREIGN KEY';
    // the table name of the prime time value changes with the doubled extension that set_table creates for it
    private const string TIME_PRIME_TBL = 'change_values_time_prime';
    private const string TIME_PRIME_DOUBLED = 'change_values_time_prime_time_prime';
    // a database view name and its comment for the header of the view
    private const string VIEW_NAME = 'phrases';
    private const string VIEW_COM = 'the words and triples';
    // the delete of the word math by its id and the same delete as a prepared postgres statement
    private const string DELETE_BY_ID = sql::DELETE . ' ' . change_tables::WORD . ' '
        . sql::WHERE . ' ' . word_fields::FLD_ID . ' = ' . self::PAR_PG;
    private const string DELETE_BY_ID_PREPARED = sql::PREPARE . ' ' . self::QUERY_NAME
        . ' (' . sql::PG_PAR_INT . ') ' . sql::AS . ' ' . self::DELETE_BY_ID . sql::SEP;
    // the select of the name of a word by its id as a part of a union
    private const string SELECT_BY_ID = sql::SELECT . ' ' . word_fields::FLD_NAME . ' ' . sql::FROM . ' '
        . change_tables::WORD . ' ' . sql::WHERE . ' ' . word_fields::FLD_ID . ' = ' . self::PAR_PG;

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_db_type(): void
    {
        $test_name = 'the creator uses the given database dialect';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $db_type = $sc_my->db_type();
        $this->assertSame(sql_db::MYSQL, $db_type, $test_name);

        $test_name = 'the creator uses postgres if no dialect is given';
        $sc = new sql_creator();
        $db_type = $sc->db_type();
        $this->assertSame(sql_db::POSTGRES, $db_type, $test_name);
    }

    public function test_is_mysql(): void
    {
        $test_name = 'a mysql creator is mysql';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $is_mysql = $sc_my->is_MySQL();
        $this->assertTrue($is_mysql, $test_name);

        $test_name = 'a postgres creator is not mysql';
        $sc = new sql_creator();
        $is_mysql = $sc->is_MySQL();
        $this->assertFalse($is_mysql, $test_name);
    }

    public function test_get_table(): void
    {
        $test_name = 'the table of the user changes of a word is the user word table';
        $sc = new sql_creator();
        $sc->set_class(word::class, new sql_type_list([sql_type::USER]));
        $tbl = $sc->get_table();
        $this->assertSame(change_tables::WORD_USR, $tbl, $test_name);

        $test_name = 'a creator without class has no table';
        $sc = new sql_creator();
        $tbl = $sc->get_table();
        $this->assertSame('', $tbl, $test_name);
    }

    public function test_get_table_name(): void
    {
        $test_name = 'the table of a class is the plural of the class name';
        $sc = new sql_creator();
        $tbl = $sc->get_table_name(word::class);
        $this->assertSame(change_tables::WORD, $tbl, $test_name);

        $test_name = 'the table of the configuration has no plural';
        $tbl = $sc->get_table_name(config::class);
        $this->assertSame(change_tables::CONFIG, $tbl, $test_name);
    }

    public function test_fix_table_name(): void
    {
        $test_name = 'the doubled extension of the time value changes is removed';
        $sc = new sql_creator();
        $tbl = $sc->fix_table_name(self::TIME_PRIME_DOUBLED);
        $this->assertSame(self::TIME_PRIME_TBL, $tbl, $test_name);

        $test_name = 'a correct table name is not changed';
        $tbl = $sc->fix_table_name(change_tables::WORD);
        $this->assertSame(change_tables::WORD, $tbl, $test_name);
    }

    public function test_id_field_name(): void
    {
        $test_name = 'the id field of a word is the word id';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $id_fld = $sc->id_field_name();
        $this->assertSame(word_fields::FLD_ID, $id_fld, $test_name);

        $test_name = 'a creator without class has no id field';
        $sc = new sql_creator();
        $id_fld = $sc->id_field_name();
        $this->assertSame('', $id_fld, $test_name);
    }

    public function test_set_id_field(): void
    {
        $test_name = 'a given id field replaces the id field of the class';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->set_id_field(group_fields::FLD_ID);
        $id_fld = $sc->id_field_name();
        $this->assertSame(group_fields::FLD_ID, $id_fld, $test_name);

        $test_name = 'without a given id field the id field of the class is used';
        $sc->set_id_field();
        $id_fld = $sc->id_field_name();
        $this->assertSame(word_fields::FLD_ID, $id_fld, $test_name);
    }

    public function test_get_id_field_name(): void
    {
        $test_name = 'the id of the normal changes is the change id';
        $sc = new sql_creator();
        $id_fld = $sc->get_id_field_name(changes_norm::class);
        $this->assertSame(change_log::FLD_ID, $id_fld, $test_name);

        $test_name = 'the user prefix of the user profile is part of its id';
        $id_fld = $sc->get_id_field_name(user_profile::class);
        $this->assertSame(user_profile::FLD_ID, $id_fld, $test_name);
    }

    public function test_log_language(): void
    {
        $test_name = 'a translation is logged with its language';
        $sc = new sql_creator();
        $sc->set_language(languages::TRANSLATE_ID);
        $lan_id = $sc->log_language();
        $this->assertSame(languages::TRANSLATE_ID, $lan_id, $test_name);

        $test_name = 'a change of the default language is logged without language';
        $sc = new sql_creator();
        $lan_id = $sc->log_language();
        $this->assertNull($lan_id, $test_name);
    }

    public function test_add_language(): void
    {
        $test_name = 'a word in a language has the language extension';
        $sc = new sql_creator();
        $sc->set_language(languages::TRANSLATE_ID);
        $sc->set_class(word::class);
        $sc->set_name(self::QUERY_NAME);
        $ext = $sc->add_language();
        $this->assertSame(sql_creator::SEP . sql_creator::LAN, $ext, $test_name);

        $test_name = 'a component link has no language extension, because it has no text';
        $sc->set_class(component_link::class);
        $sc->set_name(self::QUERY_NAME);
        $ext = $sc->add_language();
        $this->assertSame('', $ext, $test_name);
    }

    public function test_get_sql_par_type(): void
    {
        $test_name = 'an id is an integer parameter';
        $sc = new sql_creator();
        $spt = $sc->get_sql_par_type(word_names::MATH_ID);
        $this->assertSame(sql_par_type::INT, $spt, $test_name);

        $test_name = 'the time of now is a time parameter';
        $spt = $sc->get_sql_par_type(sql::NOW);
        $this->assertSame(sql_par_type::TIME, $spt, $test_name);

        $test_name = 'a name is a text parameter';
        $spt = $sc->get_sql_par_type(word_names::MATH);
        $this->assertSame(sql_par_type::TEXT, $spt, $test_name);
    }

    public function test_add_where_par(): void
    {
        $test_name = 'add_where_par adds the id as parameter';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->add_where_par(word_fields::FLD_ID, word_names::MATH_ID, sql_par_type::INT);
        $values = $sc->par_values();
        $this->assertSame([(string)word_names::MATH_ID], $values, $test_name);

        $test_name = 'add_where_par reports a parameter without value and type and adds no parameter';
        global $sys;
        $sys = $this->system_without_log();
        $sc->set_class(word::class);
        $sc->add_where_par(word_fields::FLD_ID, null);
        $types = $sc->get_par_types();
        $errors = $sys->errors;
        $this->assertSame([], $types, $test_name);
        $this->assertSame(1, $errors, $test_name);
    }

    public function test_add_where_no_par(): void
    {
        $test_name = 'add_where_no_par returns the condition of the field';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $whr = $sc->add_where_no_par(sql_db::STD_TBL, word_fields::FLD_NAME, sql_par_type::TEXT, 0);
        $fld = $whr->fld;
        $this->assertSame(word_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'add_where_no_par adds no parameter';
        $sc->set_class(word::class);
        $sc->add_where_no_par(sql_db::STD_TBL, word_fields::FLD_NAME, sql_par_type::TEXT, 0);
        $types = $sc->get_par_types();
        $this->assertSame([], $types, $test_name);
    }

    public function test_add_where_fvt(): void
    {
        $test_name = 'add_where_fvt adds the value of each field as parameter';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_field(word_fields::FLD_ID, word_names::MATH_ID, sql_par_type::INT);
        $sc->add_where_fvt($fvt_lst);
        $values = $sc->par_values();
        $this->assertSame([(string)word_names::MATH_ID], $values, $test_name);

        $test_name = 'add_where_fvt with no field adds no parameter';
        $sc->set_class(word::class);
        $sc->add_where_fvt(new sql_par_field_list());
        $values = $sc->par_values();
        $this->assertSame([], $values, $test_name);
    }

    public function test_add_where_default_language(): void
    {
        $test_name = 'a word selects the row of the default language as a fixed value';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->add_where_default_language();
        $types = $sc->get_par_types();
        $values = $sc->par_values();
        $this->assertSame([sql_par_type::CONST], $types, $test_name);
        $this->assertSame([(string)languages::DEFAULT_ID], $values, $test_name);

        $test_name = 'a component link has no language, so no row of a language is selected';
        $sc->set_class(component_link::class);
        $sc->add_where_default_language();
        $types = $sc->get_par_types();
        $this->assertSame([], $types, $test_name);
    }

    public function test_add_usr_grp_field(): void
    {
        $test_name = 'a group field selects the user in the sub query';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->add_usr_grp_field(fields::FLD_USAGE, sql_par_type::MAX);
        $types = $sc->get_par_types();
        $this->assertSame([sql_par_type::INT_SUB], $types, $test_name);

        $test_name = 'a group field cannot be combined with a user query';
        global $sys;
        $sys = $this->system_without_log();
        $sc->set_class(word::class);
        $sc->set_usr_query();
        $sc->add_usr_grp_field(fields::FLD_USAGE, sql_par_type::MAX);
        $errors = $sys->errors;
        $this->assertSame(1, $errors, $test_name);
    }

    public function test_count_qp(): void
    {
        $test_name = 'the count of a sandbox object adds the user rows';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $qp = $sc->count_qp();
        $this->assertStringEndsWith(sql::NAME_EXT_COUNT, $qp->name, $test_name);
        $this->assertStringContainsString(sql::LEFT_JOIN . ' ' . change_tables::WORD_USR, $qp->sql, $test_name);

        $test_name = 'the count of the users has no user rows to add';
        $sc->set_class(user::class);
        $qp = $sc->count_qp();
        $this->assertStringNotContainsString(sql::LEFT_JOIN, $qp->sql, $test_name);
    }

    public function test_set_page(): void
    {
        $test_name = 'set_page adds the limit and the offset in rows as parameters';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->set_page(self::PAGE_SIZE, self::PAGE);
        $values = $sc->par_values();
        $this->assertSame([(string)self::PAGE_SIZE, (string)(self::PAGE_SIZE * self::PAGE)], $values, $test_name);

        $test_name = 'set_page uses the default limit and the first page without valid numbers';
        $sc->set_class(word::class);
        $sc->set_page(0, -self::PAGE);
        $values = $sc->par_values();
        $this->assertSame([(string)sql_db::ROW_LIMIT, (string)0], $values, $test_name);
    }

    public function test_get_page(): void
    {
        $test_name = 'the page part uses the last two parameters';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->set_page(self::PAGE_SIZE, self::PAGE);
        $page = $sc->get_page();
        $this->assertSame(self::PAGE_PG, $page, $test_name);

        $test_name = 'a select without page has no page part';
        $sc->set_class(word::class);
        $page = $sc->get_page();
        $this->assertSame('', $page, $test_name);
    }

    public function test_par_count(): void
    {
        $test_name = 'the limit and the offset are counted as parameters';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->set_page(self::PAGE_SIZE, self::PAGE);
        $count = $sc->par_count();
        $this->assertSame(2, $count, $test_name);

        $test_name = 'a fixed value is not counted as parameter';
        $sc->set_class(word::class);
        $sc->add_where_default_language();
        $count = $sc->par_count();
        $this->assertSame(0, $count, $test_name);
    }

    public function test_get_par_types(): void
    {
        $test_name = 'the type of an id parameter is integer';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->add_where(word_fields::FLD_ID, word_names::MATH_ID);
        $types = $sc->get_par_types();
        $this->assertSame([sql_par_type::INT], $types, $test_name);

        $test_name = 'a creator without condition has no parameter types';
        $sc->set_class(word::class);
        $types = $sc->get_par_types();
        $this->assertSame([], $types, $test_name);
    }

    public function test_par_values(): void
    {
        $test_name = 'the value of an id parameter is the id';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->add_where(word_fields::FLD_ID, word_names::MATH_ID);
        $values = $sc->par_values();
        $this->assertSame([(string)word_names::MATH_ID], $values, $test_name);

        $test_name = 'a creator without condition has no parameter values';
        $sc->set_class(word::class);
        $values = $sc->par_values();
        $this->assertSame([], $values, $test_name);
    }

    public function test_par_list(): void
    {
        $test_name = 'the parameter list is the list that has been set';
        $sc = new sql_creator();
        $fld_lst = new sql_field_list();
        $fld_lst->add_field(word_fields::FLD_ID, word_names::MATH_ID, sql_par_type::INT);
        $sc->set_par_list($fld_lst);
        $names = $sc->par_list()->names();
        $this->assertSame([word_fields::FLD_ID], $names, $test_name);

        $test_name = 'an empty parameter list replaces the parameters set before';
        $sc->set_par_list(new sql_field_list());
        $names = $sc->par_list()->names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_par_name(): void
    {
        $test_name = 'the first postgres parameter is numbered';
        $sc = new sql_creator();
        $par = $sc->par_name();
        $this->assertSame(self::PAR_PG, $par, $test_name);

        $test_name = 'a mysql parameter has no number';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $par = $sc_my->par_name();
        $this->assertSame(self::PAR_MYSQL, $par, $test_name);
    }

    public function test_par_type_to_postgres(): void
    {
        $test_name = 'an id list is a postgres bigint array';
        $sc = new sql_creator();
        $pg_type = $sc->par_type_to_postgres(sql_par_type::INT_LIST);
        $this->assertSame(sql::PG_PAR_INT . sql::PG_PAR_LIST, $pg_type, $test_name);

        $test_name = 'a float field is a postgres numeric';
        $pg_type = $sc->par_type_to_postgres(sql_field_type::NUMERIC_FLOAT);
        $this->assertSame(sql::PG_PAR_FLOAT, $pg_type, $test_name);

        $test_name = 'a fixed value has no postgres parameter type';
        $pg_type = $sc->par_type_to_postgres(sql_par_type::CONST);
        $this->assertSame('', $pg_type, $test_name);
    }

    public function test_par_types_to_postgres(): void
    {
        $test_name = 'each parameter type gets its postgres type';
        $sc = new sql_creator();
        $pg_types = $sc->par_types_to_postgres([sql_par_type::INT, sql_par_type::TEXT_LIST]);
        $this->assertSame([sql::PG_PAR_INT, sql::PG_PAR_TEXT . sql::PG_PAR_LIST], $pg_types, $test_name);

        $test_name = 'a fixed value and a null check have no postgres parameter type';
        $pg_types = $sc->par_types_to_postgres([sql_par_type::CONST, sql_par_type::IS_NULL]);
        $this->assertSame([], $pg_types, $test_name);
    }

    public function test_prepare_sql(): void
    {
        $test_name = 'a postgres statement with a parameter is prepared with the parameter type';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->add_where(word_fields::FLD_ID, word_names::MATH_ID);
        $sql = $sc->prepare_sql(self::DELETE_BY_ID, self::QUERY_NAME, [sql_par_type::INT]);
        $this->assertSame(self::DELETE_BY_ID_PREPARED, $sql, $test_name);

        $test_name = 'a postgres statement without parameter is prepared without parameter types';
        $sc->set_class(word::class);
        $sql = $sc->prepare_sql(self::DELETE_BY_ID, self::QUERY_NAME, []);
        $expected = sql::PREPARE . ' ' . self::QUERY_NAME . ' ' . sql::AS . ' ' . self::DELETE_BY_ID . sql::SEP;
        $this->assertSame($expected, $sql, $test_name);

        $test_name = 'a mysql statement is prepared from the text without parameter types';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $sql = $sc_my->prepare_sql(self::DELETE_BY_ID, self::QUERY_NAME, [sql_par_type::INT]);
        $this->assertStringStartsWith(sql::PREPARE . ' ' . self::QUERY_NAME . ' ' . sql::FROM, $sql, $test_name);
        $this->assertStringNotContainsString(sql::PG_PAR_INT, $sql, $test_name);
    }

    public function test_key_match(): void
    {
        $test_name = 'postgres matches a phrase key with a regular expression';
        $sc = new sql_creator();
        $match = $sc->key_match(group_fields::FLD_ID, self::PAR_PG);
        $this->assertSame(group_fields::FLD_ID . ' ' . sql::REGEXP_PG . ' ' . self::PAR_PG, $match, $test_name);

        $test_name = 'mysql matches a phrase key with the regular expression function';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $match = $sc_my->key_match(group_fields::FLD_ID, self::PAR_MYSQL);
        $this->assertStringStartsWith(sql::REGEXP_LIKE, $match, $test_name);
        $this->assertStringNotContainsString(sql::REGEXP_PG, $match, $test_name);
    }

    public function test_sql_func_start(): void
    {
        $test_name = 'a postgres function declares the new id';
        $sc = new sql_creator();
        $new_id = sql::PAR_NEW_ID_PREFIX . word_fields::FLD_ID;
        $sql = $sc->sql_func_start($new_id, new sql_type_list());
        $expected = sql::FUNCTION_NAME . ' ' . sql::FUNCTION_DECLARE . ' ' . $new_id . ' '
            . sql_field_type::INT->value . sql::SEP . ' ' . sql::FUNCTION_BEGIN;
        $this->assertSame($expected, $sql, $test_name);

        $test_name = 'a postgres function of a user table declares no new id';
        $sql = $sc->sql_func_start($new_id, new sql_type_list([sql_type::USER]));
        $this->assertSame(sql::FUNCTION_NAME . ' ' . sql::FUNCTION_BEGIN, $sql, $test_name);

        $test_name = 'a mysql function only begins';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $sql = $sc_my->sql_func_start($new_id, new sql_type_list());
        $this->assertSame(sql::FUNCTION_BEGIN_MYSQL, $sql, $test_name);
    }

    public function test_sql_func_end(): void
    {
        $test_name = 'a postgres function ends with the language';
        $sc = new sql_creator();
        $sql = $sc->sql_func_end();
        $this->assertSame(' ' . sql::FUNCTION_END, $sql, $test_name);

        $test_name = 'a mysql function ends without language';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $sql = $sc_my->sql_func_end();
        $this->assertSame(' ' . sql::FUNCTION_END_MYSQL, $sql, $test_name);
    }

    public function test_var_name_new_id(): void
    {
        $test_name = 'the new id of a word is the word id with the new prefix';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $var_name = $sc->var_name_new_id(new sql_type_list());
        $this->assertSame(sql::PAR_NEW_ID_PREFIX . word_fields::FLD_ID, $var_name, $test_name);

        $test_name = 'the user table has no new id but the given word id';
        $var_name = $sc->var_name_new_id(new sql_type_list([sql_type::USER]));
        $this->assertSame(sql::PAR_PREFIX . word_fields::FLD_ID, $var_name, $test_name);
    }

    public function test_var_name_row_id(): void
    {
        $test_name = 'the postgres row id of a new word is the new id';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $var_name = $sc->var_name_row_id(new sql_type_list());
        $this->assertSame(sql::PAR_NEW_ID_PREFIX . word_fields::FLD_ID, $var_name, $test_name);

        $test_name = 'the mysql row id of a user row is the given id';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $sc_my->set_class(word::class);
        $var_name = $sc_my->var_name_row_id(new sql_type_list([sql_type::USER]));
        $this->assertSame(sql::PAR_PREFIX . word_fields::FLD_ID, $var_name, $test_name);
    }

    public function test_sql_call(): void
    {
        $test_name = 'the postgres call is prepared with the parameter types';
        $sc = new sql_creator();
        $qp = $sc->sql_call(new sql_par(word::class), self::QUERY_NAME, $this->name_and_id());
        $types = '(' . sql::PG_PAR_TEXT . ', ' . sql::PG_PAR_INT . ')';
        $this->assertStringContainsString($types, $qp->call_sql, $test_name);
        $this->assertStringContainsString(sql::SELECT . ' ' . self::QUERY_NAME, $qp->call_sql, $test_name);

        $test_name = 'the mysql call is prepared without parameter types';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $qp = $sc_my->sql_call(new sql_par(word::class), self::QUERY_NAME, $this->name_and_id());
        $this->assertStringNotContainsString(sql::PG_PAR_INT, $qp->call_sql, $test_name);
    }

    public function test_sql_delete_translations(): void
    {
        $test_name = 'the translations are deleted from the user table';
        $sc = new sql_creator();
        $sc->set_class(word::class, new sql_type_list([sql_type::USER]));
        $sql = $sc->sql_delete_translations(word_fields::FLD_NAME, word_fields::FLD_NAME);
        $this->assertStringContainsString(sql::DELETE . ' ' . change_tables::WORD_USR, $sql, $test_name);

        $test_name = 'the row of the default language is not deleted with the translations';
        $sql = $sc->sql_delete_translations(word_fields::FLD_NAME, word_fields::FLD_NAME);
        $this->assertStringNotContainsString(language::FLD_ID . ' = ' . languages::DEFAULT_ID, $sql, $test_name);
    }

    public function test_create_sql_delete(): void
    {
        $test_name = 'a named delete by id is prepared';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->set_name(self::QUERY_NAME);
        $sql = $sc->create_sql_delete(word_fields::FLD_ID, word_names::MATH_ID);
        $this->assertSame(self::DELETE_BY_ID_PREPARED, $sql, $test_name);

        $test_name = 'a delete without name is reported and not prepared';
        global $sys;
        $sys = $this->system_without_log();
        $sc->set_class(word::class);
        $sql = $sc->create_sql_delete(word_fields::FLD_ID, word_names::MATH_ID);
        $errors = $sys->errors;
        $this->assertSame(self::DELETE_BY_ID, $sql, $test_name);
        $this->assertSame(1, $errors, $test_name);
    }

    public function test_create_sql_delete_fvt(): void
    {
        $test_name = 'a named delete by the id field is prepared';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->set_name(self::QUERY_NAME);
        $sql = $sc->create_sql_delete_fvt($this->math_id());
        $this->assertSame(self::DELETE_BY_ID_PREPARED, $sql, $test_name);

        $test_name = 'a delete by the id field without name is reported';
        global $sys;
        $sys = $this->system_without_log();
        $sc->set_class(word::class);
        $sc->create_sql_delete_fvt($this->math_id());
        $errors = $sys->errors;
        $this->assertSame(1, $errors, $test_name);
    }

    public function test_create_sql_delete_fvt_new(): void
    {
        $test_name = 'the delete of a function excludes the row if asked';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc_par_lst = new sql_type_list([sql_type::SUB, sql_type::EXCLUDE]);
        $sql = $sc->create_sql_delete_fvt_new($this->math_id(), $sc_par_lst);
        $this->assertStringStartsWith(sql::DELETE . ' ' . change_tables::WORD, $sql, $test_name);
        $this->assertStringContainsString(fields::FLD_EXCLUDED . ' = ' . sql::TRUE, $sql, $test_name);

        $test_name = 'the delete of a function without exclusion deletes the row';
        $sc->set_class(word::class);
        $sql = $sc->create_sql_delete_fvt_new($this->math_id(), new sql_type_list([sql_type::SUB]));
        $this->assertStringNotContainsString(fields::FLD_EXCLUDED, $sql, $test_name);
    }

    public function test_create_sql_insert(): void
    {
        $test_name = 'a postgres insert of a word returns the new id';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->set_name(self::QUERY_NAME);
        $sql = $sc->create_sql_insert($this->math_name());
        $insert = sql::INSERT . ' ' . sql::INTO . ' ' . change_tables::WORD . ' (' . word_fields::FLD_NAME . ')';
        $this->assertStringContainsString($insert, $sql, $test_name);
        $this->assertStringEndsWith(sql::RETURNING . ' ' . word_fields::FLD_ID . sql::SEP, $sql, $test_name);

        $test_name = 'a mysql insert of a word does not return the new id';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $sc_my->set_class(word::class);
        $sc_my->set_name(self::QUERY_NAME);
        $sql = $sc_my->create_sql_insert($this->math_name());
        $this->assertStringNotContainsString(sql::RETURNING, $sql, $test_name);

        $test_name = 'an insert without name is reported and not prepared';
        global $sys;
        $sys = $this->system_without_log();
        $sc->set_class(word::class);
        $sql = $sc->create_sql_insert($this->math_name());
        $errors = $sys->errors;
        $this->assertStringStartsWith(sql::INSERT, $sql, $test_name);
        $this->assertSame(1, $errors, $test_name);
    }

    public function test_create_sql_update(): void
    {
        $test_name = 'the update of a word has the new name and the id as parameters';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->set_name(self::QUERY_NAME);
        $sql = $sc->create_sql_update(word_fields::FLD_ID, word_names::MATH_ID, $this->math_name());
        $values = $sc->par_values();
        $prepare = sql::PREPARE . ' ' . self::QUERY_NAME . ' (' . sql::PG_PAR_TEXT . ', ' . sql::PG_PAR_INT . ') ';
        $expected = $prepare . sql::AS . ' ' . sql::UPDATE . ' ' . change_tables::WORD;
        $this->assertStringStartsWith($expected, $sql, $test_name);
        $this->assertSame([word_names::MATH, word_names::MATH_ID], $values, $test_name);

        $test_name = 'an update without name is reported';
        global $sys;
        $sys = $this->system_without_log();
        $sc->set_class(word::class);
        $sc->create_sql_update(word_fields::FLD_ID, word_names::MATH_ID, $this->math_name());
        $errors = $sys->errors;
        $this->assertSame(1, $errors, $test_name);
    }

    public function test_load_sql_not_changed(): void
    {
        $test_name = 'the check if another user has changed a word reads the default language only';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $qp = $sc->load_sql_not_changed(word_names::MATH_ID, users::SYSTEM_TEST_ID);
        $this->assertSame([(string)word_names::MATH_ID, (string)users::SYSTEM_TEST_ID], $qp->par, $test_name);
        $this->assertStringContainsString(language::FLD_ID . ' = ' . languages::DEFAULT_ID, $qp->sql, $test_name);

        $test_name = 'the check without id is reported and creates no statement';
        global $sys;
        $sys = $this->system_without_log();
        $sc->set_class(word::class);
        $qp = $sc->load_sql_not_changed(0);
        $errors = $sys->errors;
        $this->assertSame('', $qp->sql, $test_name);
        $this->assertSame(1, $errors, $test_name);
    }

    public function test_load_sql_not_changed_multi(): void
    {
        $test_name = 'the check if another user has changed a word reads the user table';
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $qp = $sc->load_sql_not_changed_multi(word_names::MATH_ID, users::SYSTEM_TEST_ID);
        $this->assertSame([(string)word_names::MATH_ID, (string)users::SYSTEM_TEST_ID], $qp->par, $test_name);
        $this->assertStringContainsString(sql::FROM . ' ' . change_tables::WORD_USR, $qp->sql, $test_name);

        $test_name = 'the check of a value table without id is reported and creates no statement';
        global $sys;
        $sys = $this->system_without_log();
        $sc->set_class(word::class);
        $qp = $sc->load_sql_not_changed_multi(0);
        $errors = $sys->errors;
        $this->assertSame('', $qp->sql, $test_name);
        $this->assertSame(1, $errors, $test_name);
    }

    public function test_sql_all(): void
    {
        $test_name = 'all rows of a class are selected in the order of the id';
        $sc = new sql_creator();
        $qp = $sc->sql_all(word::class);
        $expected = sql::FROM . ' ' . change_tables::WORD . ' ' . sql::ORDER_BY . ' ' . word_fields::FLD_ID . sql::SEP;
        $this->assertStringEndsWith($expected, $qp->sql, $test_name);

        $test_name = 'mysql prepares the select of all rows from the text';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $qp = $sc_my->sql_all(word::class);
        $this->assertStringNotContainsString(sql::AS . ' ' . sql::SELECT, $qp->sql, $test_name);
    }

    public function test_del_sql_by_user_without_log(): void
    {
        $test_name = 'the postgres delete of the rows of a user has the user id as named parameter';
        $sc = new sql_creator();
        $qp = $sc->del_sql_by_user_without_log(word::class, users::SYSTEM_TEST_ID);
        $expected = sql::WHERE . ' ' . user_db::FLD_ID . ' = ' . self::PAR_PG . sql::SEP;
        $this->assertStringEndsWith($expected, $qp->sql, $test_name);
        $this->assertSame([self::PAR_PG => (string)users::SYSTEM_TEST_ID], $qp->par, $test_name);

        $test_name = 'the mysql delete of the rows of a user has the user id as parameter without name';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $qp = $sc_my->del_sql_by_user_without_log(word::class, users::SYSTEM_TEST_ID);
        $this->assertSame([(string)users::SYSTEM_TEST_ID], $qp->par, $test_name);
    }

    public function test_del_sql_all(): void
    {
        $test_name = 'all rows of the table are deleted';
        $sc = new sql_creator();
        $qp = $sc->del_sql_all(word::class);
        $this->assertStringEndsWith(sql::DELETE . ' ' . change_tables::WORD . sql::SEP, $qp->sql, $test_name);

        $test_name = 'the delete of all rows needs no parameter';
        $qp = $sc->del_sql_all(word::class);
        $this->assertSame([], $qp->par, $test_name);
    }

    public function test_sql_par(): void
    {
        $test_name = 'the parameters of an insert are named by the class and the insert';
        $sc = new sql_creator();
        $qp = $sc->sql_par(word::class, new sql_type_list([sql_type::INSERT]));
        $this->assertStringEndsWith(sql_type::INSERT->extension(), $qp->name, $test_name);

        $test_name = 'the parameters of a select are named for the selection';
        $qp = $sc->sql_par(word::class, new sql_type_list());
        $this->assertStringEndsWith(sql::NAME_SEP . sql::NAME_BY . sql::NAME_SEP, $qp->name, $test_name);
    }

    public function test_sql_par_merge(): void
    {
        $test_name = 'merge joins two selects to a union with the parameters of both';
        $qp = $this->union_part(word_names::MATH_ID);
        $qp_union = $this->union_part(word_names::PI_ID);
        $qp->merge($qp_union);
        $this->assertSame(self::SELECT_BY_ID . ' ' . sql::UNION . ' ' . self::SELECT_BY_ID, $qp->sql, $test_name);
        $this->assertSame([word_names::MATH_ID, word_names::PI_ID], $qp->par, $test_name);

        $test_name = 'a unique merge keeps the parameter of each position once';
        $qp = $this->union_part(word_names::MATH_ID);
        $qp_union = $this->union_part(word_names::PI_ID);
        $qp->merge($qp_union, true);
        $this->assertSame([word_names::MATH_ID], $qp->par, $test_name);
    }

    public function test_get_fields(): void
    {
        $test_name = 'get_fields returns the field names of the list';
        $sc = new sql_creator();
        $fields = $sc->get_fields([[word_fields::FLD_ID, word_names::MATH_ID, sql_par_type::INT]]);
        $this->assertSame([word_fields::FLD_ID], $fields, $test_name);

        $test_name = 'get_fields of an empty list returns no field';
        $fields = $sc->get_fields([]);
        $this->assertSame([], $fields, $test_name);
    }

    public function test_get_values(): void
    {
        $test_name = 'get_values returns the values of the list';
        $sc = new sql_creator();
        $values = $sc->get_values([[word_fields::FLD_ID, word_names::MATH_ID, sql_par_type::INT]]);
        $this->assertSame([word_names::MATH_ID], $values, $test_name);

        $test_name = 'get_values of an empty list returns no value';
        $values = $sc->get_values([]);
        $this->assertSame([], $values, $test_name);
    }

    public function test_is_user(): void
    {
        $test_name = 'a list with the user type selects the values of a user';
        $sc = new sql_creator();
        $is_user = $sc->is_user([sql_type::PRIME, sql_type::USER]);
        $this->assertTrue($is_user, $test_name);

        $test_name = 'a list with only the user table type selects no user';
        $is_user = $sc->is_user([sql_type::USER_TBL]);
        $this->assertFalse($is_user, $test_name);
    }

    public function test_name_sql_esc(): void
    {
        $test_name = 'postgres escapes a reserved field name';
        $sc = new sql_creator();
        $fld = $sc->name_sql_esc(self::RESERVED_PG);
        $this->assertSame(self::RESERVED_PG_ESC, $fld, $test_name);

        $test_name = 'mysql escapes the reserved table name of the values';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $fld = $sc_my->name_sql_esc(change_tables::VALUE);
        $this->assertSame(self::VALUES_ESC_MYSQL, $fld, $test_name);

        $test_name = 'a field name that is not reserved is not escaped';
        $fld = $sc->name_sql_esc(word_fields::FLD_NAME);
        $this->assertSame(word_fields::FLD_NAME, $fld, $test_name);
    }

    public function test_sql_separator(): void
    {
        $test_name = 'the separator of the setup script parts is a comment';
        $sc = new sql_creator();
        $sep = $sc->sql_separator();
        $this->assertStringContainsString(sql_db::SETUP_COMMENT . ' ', $sep, $test_name);

        $test_name = 'the separator of the setup script parts ends no statement';
        $sep = $sc->sql_separator();
        $this->assertStringNotContainsString(sql::SEP, $sep, $test_name);
    }

    public function test_get_usr_field(): void
    {
        $test_name = 'postgres takes the user value of a field if it is set';
        $sc = new sql_creator();
        $sql = $sc->get_usr_field(word_fields::FLD_NAME);
        $this->assertStringContainsString(sql::CASE, $sql, $test_name);
        $this->assertStringEndsWith(sql::AS . ' ' . word_fields::FLD_NAME, $sql, $test_name);

        $test_name = 'mysql takes the user value of a field with the if function';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $sql = $sc_my->get_usr_field(word_fields::FLD_NAME);
        $this->assertStringContainsString(sql::CASE_MYSQL, $sql, $test_name);
        $this->assertStringNotContainsString(sql::CASE, $sql, $test_name);
    }

    public function test_create_db_role(): void
    {
        $test_name = 'a mysql role gets the password';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $sql = $sc_my->create_db_role(users::SYSTEM_TEST_CODE_ID, self::DUMMY_PW);
        $expected = sql::PASSWORD . self::DUMMY_PW . sql::PASSWORD_END . sql::SEP;
        $this->assertStringEndsWith($expected, $sql, $test_name);

        $test_name = 'a role of an unknown database is reported and gets no password';
        global $sys;
        $sys = $this->system_without_log();
        $sc = new sql_creator(self::OTHER_DB_TYPE);
        $sql = $sc->create_db_role(users::SYSTEM_TEST_CODE_ID, self::DUMMY_PW);
        $errors = $sys->errors;
        $this->assertStringNotContainsString(sql::PASSWORD, $sql, $test_name);
        $this->assertSame(1, $errors, $test_name);
    }

    public function test_sql_view_header(): void
    {
        $test_name = 'the header of a view names the view and its comment';
        $sc = new sql_creator();
        $sql = $sc->sql_view_header(self::VIEW_NAME, self::VIEW_COM);
        $this->assertStringContainsString(self::VIEW_NAME . ' (' . self::VIEW_COM . ')', $sql, $test_name);

        $test_name = 'the header of a view without comment has no comment brackets';
        $sql = $sc->sql_view_header(self::VIEW_NAME);
        $this->assertStringNotContainsString('(', $sql, $test_name);
    }

    public function test_table_create(): void
    {
        $test_name = 'the mysql table of the user words has the language as primary key';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $sc_my->set_class(word::class, new sql_type_list([sql_type::USER]));
        $fields = word_db::FLD_LST_MUST_BUT_USER_CAN_CHANGE;
        $sql = $sc_my->table_create($fields, '', word::TBL_COMMENT, word::class, true);
        $this->assertStringContainsString(sql::PRIMARY_KEY . ' (' . language::FLD_ID . ')', $sql, $test_name);

        $test_name = 'the postgres table of the user words gets the field comments but the key from the index';
        $sc = new sql_creator();
        $sc->set_class(word::class, new sql_type_list([sql_type::USER]));
        $sql = $sc->table_create($fields, '', word::TBL_COMMENT, word::class, true);
        $this->assertStringContainsString(language::FLD_ID_USR_COM, $sql, $test_name);
        $this->assertStringNotContainsString(sql::PRIMARY_KEY, $sql, $test_name);
    }

    public function test_index_create(): void
    {
        $test_name = 'the user words get an index on the language';
        $sc = new sql_creator();
        $sc->set_class(word::class, new sql_type_list([sql_type::USER]));
        $sql = $sc->index_create(word_db::FLD_LST_MUST_BUT_USER_CAN_CHANGE);
        $expected = sql::ON . ' ' . change_tables::WORD_USR . ' (' . language::FLD_ID . ')';
        $this->assertStringContainsString($expected, $sql, $test_name);

        $test_name = 'a table without index fields gets no index';
        $sql = $sc->index_create([]);
        $this->assertStringNotContainsString(sql::INDEX, $sql, $test_name);
    }

    public function test_foreign_key_create(): void
    {
        $test_name = 'the language of the user words is a foreign key';
        $sc = new sql_creator();
        $sc->set_class(word::class, new sql_type_list([sql_type::USER]));
        $sql = $sc->foreign_key_create(word_db::FLD_LST_MUST_BUT_USER_CAN_CHANGE);
        $this->assertStringContainsString(self::FOREIGN_KEY . ' (' . language::FLD_ID . ')', $sql, $test_name);

        $test_name = 'the name of a word links to no other table';
        $sc->set_class(word::class);
        $sql = $sc->foreign_key_create(word_db::FLD_LST_MUST_BE_IN_STD);
        $this->assertStringNotContainsString(self::FOREIGN_KEY, $sql, $test_name);
    }

    /**
     * @return system_object the system cache that only counts a log entry, because writing it would open the database
     */
    private function system_without_log(): system_object
    {
        $sys = new system_object(self::SCRIPT_NAME);
        $sys->log_writing = true;
        return $sys;
    }

    /**
     * @return sql_par_field_list the id of the word math
     */
    private function math_id(): sql_par_field_list
    {
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_field(word_fields::FLD_ID, word_names::MATH_ID, sql_par_type::INT);
        return $fvt_lst;
    }

    /**
     * @return sql_par_field_list the name of the word math
     */
    private function math_name(): sql_par_field_list
    {
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_field(word_fields::FLD_NAME, word_names::MATH, sql_par_type::TEXT);
        return $fvt_lst;
    }

    /**
     * @return sql_par_field_list the name and the id of the word math as the parameters of a function call
     */
    private function name_and_id(): sql_par_field_list
    {
        $par_lst_out = new sql_par_field_list();
        $par_lst_out->add_field(word_fields::FLD_NAME, word_names::MATH, sql_par_type::TEXT);
        $par_lst_out->add_field(word_fields::FLD_ID, word_names::MATH_ID, sql_par_type::INT);
        return $par_lst_out;
    }

    /**
     * @param int $id the id of the word that is the parameter
     * @return sql_par the select of the name of a word by its id as a part of a union
     */
    private function union_part(int $id): sql_par
    {
        $qp = new sql_par(word::class);
        $qp->sql = self::SELECT_BY_ID;
        $qp->par = [$id];
        return $qp;
    }

}
