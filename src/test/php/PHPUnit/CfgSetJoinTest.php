<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;

final class CfgSetJoinTest extends TestCase
{
    // a query name for the statements that only these tests create
    private const string QUERY_NAME = 'component_link_phpunit';
    // the join of the components and of the views to the component links
    private const string JOIN_COMPONENT = sql::LEFT_JOIN . ' ' . change_tables::VIEW_COMPONENT . ' ' . sql_db::LNK_TBL
        . ' ' . sql::ON . ' ' . sql_db::STD_TBL . '.' . component_fields::FLD_ID
        . ' = ' . sql_db::LNK_TBL . '.' . component_fields::FLD_ID;
    private const string JOIN_VIEW = sql::LEFT_JOIN . ' ' . change_tables::VIEW . ' ' . sql_db::LNK_TBL
        . ' ' . sql::ON . ' ' . sql_db::STD_TBL . '.' . view_fields::FLD_ID
        . ' = ' . sql_db::LNK_TBL . '.' . view_fields::FLD_ID;

    private mixed $sys_keep = null;
    private user $usr;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_set_join_component(): void
    {
        $test_name = 'the component links are read with the fields of their component';
        $cmp = new component($this->usr);
        $sc = $cmp->set_join($this->component_links());
        $sql = $sc->sql();
        $this->assertStringContainsString(self::JOIN_COMPONENT, $sql, $test_name);

        $test_name = 'the join of the component does not join the view';
        $cmp = new component($this->usr);
        $sc = $cmp->set_join($this->component_links());
        $sql = $sc->sql();
        $this->assertStringNotContainsString(self::JOIN_VIEW, $sql, $test_name);
    }

    public function test_set_join_view(): void
    {
        $test_name = 'the component links are read with the fields of their view';
        $msk = new view($this->usr);
        $sc = $msk->set_join($this->component_links());
        $sql = $sc->sql();
        $this->assertStringContainsString(self::JOIN_VIEW, $sql, $test_name);

        $test_name = 'the join of the view does not join the component';
        $msk = new view($this->usr);
        $sc = $msk->set_join($this->component_links());
        $sql = $sc->sql();
        $this->assertStringNotContainsString(self::JOIN_COMPONENT, $sql, $test_name);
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
