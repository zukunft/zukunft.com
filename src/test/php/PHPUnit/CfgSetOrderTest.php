<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;

final class CfgSetOrderTest extends TestCase
{
    // a query name for the statements that only these tests create
    private const string QUERY_NAME = 'component_link_phpunit';
    // the end of the select of the component links by their order number
    private const string ORDER_END = sql::ORDER_BY . ' ' . component_link::FLD_ORDER_NBR . sql::SEP;
    private const string ORDER_DESC_END = sql::ORDER_BY . ' ' . component_link::FLD_ORDER_NBR . ' ' . sql::ORDER_DESC
        . sql::SEP;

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

    public function test_set_order_sql_creator(): void
    {
        $test_name = 'the rows are ordered by the given field in the given direction';
        $sc = $this->component_links();
        $sc->set_order(component_link::FLD_ORDER_NBR, sql::ORDER_DESC);
        $sql = $sc->sql();
        $this->assertStringEndsWith(self::ORDER_DESC_END, $sql, $test_name);

        $test_name = 'the ascending direction is not added, because it is the default';
        $sc = $this->component_links();
        $sc->set_order(component_link::FLD_ORDER_NBR, sql::ORDER_ASC);
        $sql = $sc->sql();
        $this->assertStringEndsWith(self::ORDER_END, $sql, $test_name);
    }

    /**
     * @return sql_creator the select of the component links of the word view without order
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
