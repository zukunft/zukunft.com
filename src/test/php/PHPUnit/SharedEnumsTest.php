<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\change_log_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\chart_types;
use Zukunft\ZukunftCom\main\php\shared\enum\messages;
use Zukunft\ZukunftCom\main\php\shared\enum\table_forms;
use Zukunft\ZukunftCom\main\php\shared\url_var;

final class SharedEnumsTest extends TestCase
{

    public function test_table_forms_by_url(): void
    {
        $this->assertSame(table_forms::TABLE, table_forms::by_url([]));
        $this->assertSame(table_forms::TABLE, table_forms::by_url([url_var::DISPLAY_LIST_AS => 'table']));
        $this->assertSame(table_forms::CHART, table_forms::by_url([url_var::DISPLAY_LIST_AS => 'chart']));
        $this->assertSame(table_forms::TABLE_AND_CHART, table_forms::by_url([url_var::DISPLAY_LIST_AS => 'table_chart']));
        $this->assertSame(table_forms::TABLE, table_forms::by_url([url_var::DISPLAY_LIST_AS => 'unknown']));
        $this->assertSame(table_forms::TABLE, table_forms::by_url([url_var::DISPLAY_LIST_AS => ['chart']]));
    }

    public function test_table_forms_messages_and_flags(): void
    {
        $this->assertSame(messages::TABLE_AS_TABLE, table_forms::TABLE->msg_id());
        $this->assertSame(messages::TABLE_AS_CHART, table_forms::CHART->msg_id());
        $this->assertSame(messages::TABLE_AS_TABLE_CHART, table_forms::TABLE_AND_CHART->msg_id());

        $this->assertSame(messages::TABLE_AS_TABLE_TIP, table_forms::TABLE->tip_msg_id());
        $this->assertSame(messages::TABLE_AS_CHART_TIP, table_forms::CHART->tip_msg_id());
        $this->assertSame(messages::TABLE_AS_TABLE_CHART_TIP, table_forms::TABLE_AND_CHART->tip_msg_id());

        $this->assertTrue(table_forms::TABLE->with_table());
        $this->assertFalse(table_forms::TABLE->with_chart());

        $this->assertFalse(table_forms::CHART->with_table());
        $this->assertTrue(table_forms::CHART->with_chart());

        $this->assertTrue(table_forms::TABLE_AND_CHART->with_table());
        $this->assertTrue(table_forms::TABLE_AND_CHART->with_chart());
    }

    public function test_chart_types_column_count(): void
    {
        $this->assertSame(1, chart_types::RANGE_BARS->column_count());
        $this->assertSame(2, chart_types::SCATTER->column_count());
        $this->assertSame(2, chart_types::LEVERAGE->column_count());
    }

    public function test_change_log_actions_is_action_column(): void
    {
        $this->assertFalse(change_log_actions::OBJECT_TYPE->is_action_column());
        $this->assertFalse(change_log_actions::GROUP_BY_TYPE->is_action_column());
        $this->assertTrue(change_log_actions::UNDO->is_action_column());
        $this->assertTrue(change_log_actions::OTHERS_LINK->is_action_column());
        $this->assertTrue(change_log_actions::OTHERS_INLINE->is_action_column());
    }

}
