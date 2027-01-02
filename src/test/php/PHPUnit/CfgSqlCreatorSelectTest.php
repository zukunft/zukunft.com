<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;

/**
 * the field setters of a select, e.g. the placeholders of the fields that a table of a union query does not have
 */
final class CfgSqlCreatorSelectTest extends TestCase
{
    // a query name for the statements that only these tests create
    private const string QUERY_NAME = 'word_phpunit';
    // the numeric placeholder of a field that the table of a union part does not have
    private const string NUM_DUMMY = ' 0 ' . sql::AS . ' ';
    // the text placeholder of an id field that the table of a postgres union part does not have
    private const string TEXT_DUMMY = " '' " . sql::AS . ' ';
    // the time placeholder of a datetime field that the table of a union part does not have
    private const string DATE_DUMMY = ' now() ' . sql::AS . ' ' . fields::FLD_LAST_UPDATE;
    // the mixed id field e.g. of the source groups, which is a text in the tables that have it
    private const string MIXED_ID = def::MIXED_ID_FIELDS[0];
    // the alias of the sub query of a group query
    private const string GROUP_ALIAS = ' ) ' . sql::AS . ' ' . sql_db::GRP_TBL;
    // the join of the user words, which a user query adds
    private const string USER_JOIN = sql::LEFT_JOIN . ' ' . change_tables::WORD_USR . ' ' . sql_db::USR_TBL;
    // the mysql geo point of a value that is taken from the standard row if the user has not changed it
    private const string GEO_USR_OR_STD = sql::CASE_MYSQL . sql_db::USR_TBL . '.' . value_fields::FLD_VALUE_GEO
        . ' ' . sql::IS_NULL . sql::THEN_MYSQL . ' ' . sql_db::STD_TBL . '.' . value_fields::FLD_VALUE_GEO;

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        // the select creation counts its time in the system cache and a log entry would open the database
        $sys = new system_object(self::class);
        $sys->log_writing = true;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_set_fields_dummy(): void
    {
        $test_name = 'a field that the table of a union part does not have is read as zero';
        $sc = $this->select_word();
        $sc->set_fields_dummy([fields::FLD_EXCLUDED]);
        $sql = $sc->sql(0, true, false);
        $this->assertStringContainsString(self::NUM_DUMMY . fields::FLD_EXCLUDED, $sql, $test_name);

        $test_name = 'without placeholder fields every field is read from the table';
        $sc = $this->select_word();
        $sc->set_fields_dummy([]);
        $sql = $sc->sql(0, true, false);
        $this->assertStringNotContainsString(self::NUM_DUMMY, $sql, $test_name);
    }

    public function test_set_fields_num_dummy(): void
    {
        $test_name = 'a numeric field that the table of a union part does not have is read as zero';
        $sc = $this->select_word();
        $sc->set_fields_num_dummy([fields::FLD_EXCLUDED]);
        $sql = $sc->sql(0, true, false);
        $this->assertStringContainsString(self::NUM_DUMMY . fields::FLD_EXCLUDED, $sql, $test_name);

        $test_name = 'a mixed id field is read as an empty text, because postgres refuses to union a number and a text';
        $sc = $this->select_word();
        $sc->set_fields_num_dummy([self::MIXED_ID]);
        $sql = $sc->sql(0, true, false);
        $this->assertStringContainsString(self::TEXT_DUMMY . self::MIXED_ID, $sql, $test_name);
    }

    public function test_set_fields_date_dummy(): void
    {
        $test_name = 'a datetime field that the table of a union part does not have is read as the current time';
        $sc = $this->select_word();
        $sc->set_fields_date_dummy([fields::FLD_LAST_UPDATE]);
        $sql = $sc->sql(0, true, false);
        $this->assertStringContainsString(self::DATE_DUMMY, $sql, $test_name);

        $test_name = 'without datetime placeholder no current time is read';
        $sc = $this->select_word();
        $sc->set_fields_date_dummy([]);
        $sql = $sc->sql(0, true, false);
        $this->assertStringNotContainsString(self::DATE_DUMMY, $sql, $test_name);
    }

    public function test_set_id_field_dummy(): void
    {
        $test_name = 'an id field that the table of a union part does not have is read as an empty text';
        $sc = $this->select_word();
        $sc->set_id_field_dummy(group_fields::FLD_ID);
        $sql = $sc->sql(0, true, false);
        $this->assertStringContainsString(self::TEXT_DUMMY . group_fields::FLD_ID, $sql, $test_name);

        $test_name = 'an empty id field name adds no placeholder';
        $sc = $this->select_word();
        $sc->set_id_field_dummy('');
        $sql = $sc->sql(0, true, false);
        $this->assertStringNotContainsString(self::TEXT_DUMMY, $sql, $test_name);
    }

    public function test_set_id_field_num_dummy(): void
    {
        $test_name = 'a numeric id field that the table of a union part does not have is read as zero';
        $sc = $this->select_word();
        $sc->set_id_field_num_dummy([group_fields::FLD_ID]);
        $sql = $sc->sql(0, true, false);
        $this->assertStringContainsString(self::NUM_DUMMY . group_fields::FLD_ID, $sql, $test_name);

        $test_name = 'an empty numeric id field name adds no placeholder';
        $sc = $this->select_word();
        $sc->set_id_field_num_dummy('');
        $sql = $sc->sql(0, true, false);
        $this->assertStringNotContainsString(self::NUM_DUMMY, $sql, $test_name);
    }

    public function test_set_id_field_usr_dummy(): void
    {
        $test_name = 'a user id field that the table of a union part does not have is read as an empty text';
        $sc = $this->select_word();
        $sc->set_id_field_usr_dummy(group_fields::FLD_ID);
        $sql = $sc->sql(0, true, false);
        $this->assertStringContainsString(self::TEXT_DUMMY . group_fields::FLD_ID, $sql, $test_name);

        $test_name = 'an empty user id field name adds no placeholder';
        $sc = $this->select_word();
        $sc->set_id_field_usr_dummy('');
        $sql = $sc->sql(0, true, false);
        $this->assertStringNotContainsString(self::TEXT_DUMMY, $sql, $test_name);
    }

    public function test_set_grp_query(): void
    {
        $test_name = 'a group query reads the rows of a sub query';
        $sc = $this->select_word();
        $sc->set_grp_query();
        $sql = $sc->sql(0, true, false);
        $this->assertStringContainsString(self::GROUP_ALIAS, $sql, $test_name);

        $test_name = 'a group query cannot be combined with a user query';
        global $sys;
        $sc = $this->select_word();
        $sc->set_usr_query();
        $sc->set_grp_query();
        $errors = $sys->errors;
        $this->assertSame(1, $errors, $test_name);
    }

    public function test_set_usr_query(): void
    {
        $test_name = 'a user query joins the user changes of the words';
        $sc = $this->select_word();
        $sc->set_usr_query();
        $sql = $sc->sql(0, true, false);
        $this->assertStringContainsString(self::USER_JOIN, $sql, $test_name);

        $test_name = 'a user query cannot be combined with a group query';
        global $sys;
        $sc = $this->select_word();
        $sc->set_grp_query();
        $sc->set_usr_query();
        $errors = $sys->errors;
        $this->assertSame(1, $errors, $test_name);
    }

    public function test_set_usr_geo_fields(): void
    {
        $test_name = 'the geo point of a value is taken from the standard row if the user has not changed it';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $sc_my->set_class(value::class);
        $sc_my->set_name(self::QUERY_NAME);
        $sc_my->set_usr_geo_fields([value_fields::FLD_VALUE_GEO]);
        $sql = $sc_my->sql(0, true, false);
        $this->assertStringContainsString(self::GEO_USR_OR_STD, $sql, $test_name);

        $test_name = 'without geo fields no geo point is read';
        $sc_my = new sql_creator(sql_db::MYSQL);
        $sc_my->set_class(value::class);
        $sc_my->set_name(self::QUERY_NAME);
        $sc_my->set_usr_geo_fields([]);
        $sql = $sc_my->sql(0, true, false);
        $this->assertStringNotContainsString(value_fields::FLD_VALUE_GEO, $sql, $test_name);
    }

    /**
     * @return sql_creator the select of the description of the words, which a test extends e.g. by a placeholder
     */
    private function select_word(): sql_creator
    {
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->set_name(self::QUERY_NAME);
        $sc->set_fields([fields::FLD_DESCRIPTION]);
        return $sc;
    }

}
