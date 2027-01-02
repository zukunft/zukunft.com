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

    // a list form that table_forms does not know
    private const string FORM_UNKNOWN = 'unknown';
    // the number of columns of a chart with one column for the x and one for the y axis
    private const int COLUMNS_XY = 2;

    public function test_table_forms_by_url(): void
    {
        $test_name = 'without list form the table is shown';
        $this->assertSame(table_forms::TABLE, table_forms::by_url([]), $test_name);

        $test_name = 'the list form table shows the table';
        $form = table_forms::by_url([url_var::DISPLAY_LIST_AS => table_forms::TABLE->value]);
        $this->assertSame(table_forms::TABLE, $form, $test_name);

        $test_name = 'the list form chart shows the chart';
        $form = table_forms::by_url([url_var::DISPLAY_LIST_AS => table_forms::CHART->value]);
        $this->assertSame(table_forms::CHART, $form, $test_name);

        $test_name = 'the list form table chart shows the table and the chart';
        $form = table_forms::by_url([url_var::DISPLAY_LIST_AS => table_forms::TABLE_AND_CHART->value]);
        $this->assertSame(table_forms::TABLE_AND_CHART, $form, $test_name);

        $test_name = 'an unknown list form shows the table';
        $form = table_forms::by_url([url_var::DISPLAY_LIST_AS => self::FORM_UNKNOWN]);
        $this->assertSame(table_forms::TABLE, $form, $test_name);
    }

    public function test_table_forms_messages_and_flags(): void
    {
        $test_name = 'each table form has its own message';
        $this->assertSame(messages::TABLE_AS_TABLE, table_forms::TABLE->msg_id(), $test_name);
        $this->assertSame(messages::TABLE_AS_CHART, table_forms::CHART->msg_id(), $test_name);
        $this->assertSame(messages::TABLE_AS_TABLE_CHART, table_forms::TABLE_AND_CHART->msg_id(), $test_name);

        $test_name = 'each table form has its own tooltip message';
        $this->assertSame(messages::TABLE_AS_TABLE_TIP, table_forms::TABLE->tip_msg_id(), $test_name);
        $this->assertSame(messages::TABLE_AS_CHART_TIP, table_forms::CHART->tip_msg_id(), $test_name);
        $this->assertSame(messages::TABLE_AS_TABLE_CHART_TIP, table_forms::TABLE_AND_CHART->tip_msg_id(), $test_name);

        $test_name = 'the table form shows the table but no chart';
        $this->assertTrue(table_forms::TABLE->with_table(), $test_name);
        $this->assertFalse(table_forms::TABLE->with_chart(), $test_name);

        $test_name = 'the chart form shows the chart but no table';
        $this->assertFalse(table_forms::CHART->with_table(), $test_name);
        $this->assertTrue(table_forms::CHART->with_chart(), $test_name);

        $test_name = 'the table and chart form shows the table and the chart';
        $this->assertTrue(table_forms::TABLE_AND_CHART->with_table(), $test_name);
        $this->assertTrue(table_forms::TABLE_AND_CHART->with_chart(), $test_name);
    }

    public function test_chart_types_column_count(): void
    {
        $test_name = 'a range bar chart needs one column';
        $this->assertSame(1, chart_types::RANGE_BARS->column_count(), $test_name);

        $test_name = 'a scatter and a leverage chart need two columns';
        $this->assertSame(self::COLUMNS_XY, chart_types::SCATTER->column_count(), $test_name);
        $this->assertSame(self::COLUMNS_XY, chart_types::LEVERAGE->column_count(), $test_name);
    }

    public function test_change_log_actions_is_action_column(): void
    {
        $test_name = 'the object type and the group by type column are no action columns';
        $this->assertFalse(change_log_actions::OBJECT_TYPE->is_action_column(), $test_name);
        $this->assertFalse(change_log_actions::GROUP_BY_TYPE->is_action_column(), $test_name);

        $test_name = 'the undo and the others columns are action columns';
        $this->assertTrue(change_log_actions::UNDO->is_action_column(), $test_name);
        $this->assertTrue(change_log_actions::OTHERS_LINK->is_action_column(), $test_name);
        $this->assertTrue(change_log_actions::OTHERS_INLINE->is_action_column(), $test_name);
    }

}
