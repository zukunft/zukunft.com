<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;

final class CfgSetJoinFieldsTest extends TestCase
{
    // a query name for the statements that only these tests create
    private const string QUERY_NAME = 'component_link_phpunit';
    // the join of the components to the component links
    private const string JOIN_COMPONENT = sql::LEFT_JOIN . ' ' . change_tables::VIEW_COMPONENT . ' ' . sql_db::LNK_TBL
        . ' ' . sql::ON . ' ' . sql_db::STD_TBL . '.' . component_fields::FLD_ID
        . ' = ' . sql_db::LNK_TBL . '.' . component_fields::FLD_ID;
    // the join of the user changes of the joined components
    private const string JOIN_COMPONENT_USR = sql::LEFT_JOIN . ' ' . change_tables::VIEW_COMPONENT_USR;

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

    public function test_set_join_fields_sql_creator(): void
    {
        $test_name = 'the fields of a joined table are read via a join of the table';
        $sc = $this->component_links();
        $sc->set_join_fields(component::FLD_NAMES, component::class);
        $sql = $sc->sql();
        $this->assertStringContainsString(self::JOIN_COMPONENT, $sql, $test_name);

        $test_name = 'the fields of a joined table are read without the user changes of the joined table';
        $sc = $this->component_links();
        $sc->set_usr_num_fields(component_link::FLD_NAMES_NUM_USR);
        $sc->set_join_fields(component::FLD_NAMES, component::class);
        $sql = $sc->sql();
        $this->assertStringNotContainsString(self::JOIN_COMPONENT_USR, $sql, $test_name);
    }

    /**
     * @return sql_creator the select of the component links of the word view without joins
     */
    private function component_links(): sql_creator
    {
        $sc = new sql_creator();
        $sc->set_class(component_link::class);
        $sc->set_name(self::QUERY_NAME);
        $sc->set_fields(component_link::FLD_NAMES);
        $sc->add_where(view_fields::FLD_ID, views::WORD_ID);
        return $sc;
    }

}
