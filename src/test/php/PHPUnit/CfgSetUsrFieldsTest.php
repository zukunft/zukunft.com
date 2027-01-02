<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\words;

final class CfgSetUsrFieldsTest extends TestCase
{
    // a query name for the statements that only these tests create
    private const string QUERY_NAME = 'word_phpunit';
    // the start of the user value of the description that falls back to the standard value
    private const string USR_DESCRIPTION = sql::CASE . ' (' . sql_db::USR_TBL . '.' . fields::FLD_DESCRIPTION . ' '
        . sql::IS_NULL . ')';

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_set_usr_fields_sql_creator(): void
    {
        $test_name = 'a user field is the user value or else the standard value';
        $sc = $this->word_by_id();
        $sc->set_usr_fields([fields::FLD_DESCRIPTION]);
        $sql = $sc->sql();
        $this->assertStringContainsString(self::USR_DESCRIPTION, $sql, $test_name);

        $test_name = 'user fields cannot be combined with a group calculation';
        global $sys;
        $sc = $this->word_by_id();
        $sc->set_grp_query();
        $sc->set_usr_fields([fields::FLD_DESCRIPTION]);
        $errors = $sys->errors;
        $this->assertSame(1, $errors, $test_name);
    }

    /**
     * @return sql_creator the select of the word math without fields
     */
    private function word_by_id(): sql_creator
    {
        $sc = new sql_creator();
        $sc->set_class(word::class);
        $sc->set_name(self::QUERY_NAME);
        $sc->add_where(word_fields::FLD_ID, words::MATH_ID);
        return $sc;
    }

}
