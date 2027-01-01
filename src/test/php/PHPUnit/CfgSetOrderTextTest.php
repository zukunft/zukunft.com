<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;

final class CfgSetOrderTextTest extends TestCase
{
    // a query name for the statements that only these tests create
    private const string QUERY_NAME = 'component_link_phpunit';
    // the order by the order number and the end of the select with this order
    private const string ORDER_NBR = sql::ORDER_BY . ' ' . component_link::FLD_ORDER_NBR;
    private const string ORDER_END = self::ORDER_NBR . sql::SEP;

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

    public function test_set_order_text_sql_creator(): void
    {
        $test_name = 'the given order text is added at the end of the select';
        $sc = $this->component_links();
        $sc->set_order_text(component_link::FLD_ORDER_NBR);
        $sql = $sc->sql();
        $this->assertStringEndsWith(self::ORDER_END, $sql, $test_name);

        $test_name = 'a second order text replaces the first';
        $sc = $this->component_links();
        $sc->set_order_text(component_link::FLD_ORDER_NBR);
        $sc->set_order_text(fields::FLD_DESCRIPTION);
        $sql = $sc->sql();
        $this->assertStringNotContainsString(self::ORDER_NBR, $sql, $test_name);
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
