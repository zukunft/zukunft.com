<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\value\table_model;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class TableModelTest extends TestCase
{
    // the potential losses of the rows, of which populism is the bigger one, so that the numeric order changes the rows
    private const float POPULISM_LOSS = 30.0;
    private const float HEALTH_LOSS = 20.0;
    // the variance bounds and the confidence of the populism loss, which a cell shows next to its centre value
    private const float POPULISM_LOSS_LOW = 10.0;
    private const float POPULISM_LOSS_HIGH = 40.0;
    private const float POPULISM_LOSS_CONFIDENCE = 0.8;

    public function test_shown(): void
    {
        $test_name = 'a phrase is shown in the language of the page';
        $model = $this->model_in_german();
        $phr = $this->phrase_major();
        $shw = $model->shown($phr);
        $name = $shw?->name();
        $this->assertSame(triple_names::SYSTEM_COLUMN_MAJOR_DE, $name, $test_name);

        $test_name = 'a phrase without translation is shown as it is';
        $phr = $this->phrase(word_names::POPULISM_ID, word_names::POPULISM);
        $shw = $model->shown($phr);
        $name = $shw?->name();
        $this->assertSame(word_names::POPULISM, $name, $test_name);

        $test_name = 'no phrase is shown for no phrase';
        $shw = $model->shown(null);
        $this->assertNull($shw, $test_name);
    }

    public function test_shown_lst(): void
    {
        $test_name = 'each phrase of a list is shown in the language of the page';
        $model = $this->model_in_german();
        $phr_lst = [$this->phrase_major(), $this->phrase(word_names::POPULISM_ID, word_names::POPULISM)];
        $shw_lst = $model->shown_lst($phr_lst);
        $names = array_map(fn(phrase $phr) => $phr->name(), $shw_lst);
        $this->assertSame([triple_names::SYSTEM_COLUMN_MAJOR_DE, word_names::POPULISM], $names, $test_name);

        $test_name = 'an empty phrase list is shown empty';
        $shw_lst = $model->shown_lst([]);
        $this->assertSame([], $shw_lst, $test_name);
    }

    public function test_row_name(): void
    {
        $test_name = 'a row is named by its phrases in the language of the page';
        $model = $this->model_in_german();
        $row_key = implode(table_model::ROW_NAME_SEP, [triple_names::SYSTEM_COLUMN_MAJOR, word_names::POPULISM]);
        $phr_lst = [$this->phrase_major(), $this->phrase(word_names::POPULISM_ID, word_names::POPULISM)];
        $model->row_phr = [$row_key => $phr_lst];
        $row_name = $model->row_name($row_key);
        $exp = implode(table_model::ROW_NAME_SEP, [triple_names::SYSTEM_COLUMN_MAJOR_DE, word_names::POPULISM]);
        $this->assertSame($exp, $row_name, $test_name);

        $test_name = 'a row named by a group name only keeps its key';
        $model->row_phr = [word_names::HEALTH => []];
        $row_name = $model->row_name(word_names::HEALTH);
        $this->assertSame(word_names::HEALTH, $row_name, $test_name);

        $test_name = 'a row of a page in the default language is named by its key';
        $model = new table_model();
        $model->row_phr = [triple_names::SYSTEM_COLUMN_MAJOR => [$this->phrase_major()]];
        $row_name = $model->row_name(triple_names::SYSTEM_COLUMN_MAJOR);
        $this->assertSame(triple_names::SYSTEM_COLUMN_MAJOR, $row_name, $test_name);
    }

    public function test_value_col_ids(): void
    {
        $test_name = 'the value columns are the shown columns that hold a value';
        $model = $this->model_with_columns();
        $col_ids = $model->value_col_ids();
        $this->assertSame([word_names::LOSS_ID, word_names::GAIN_ID], $col_ids, $test_name);

        $test_name = 'a value column that is not shown is not listed';
        $model->col_ids = [word_names::SOLUTION_ID];
        $col_ids = $model->value_col_ids();
        $this->assertSame([], $col_ids, $test_name);
    }

    public function test_phrase_col_ids(): void
    {
        $test_name = 'the phrase columns are the shown columns that name a phrase of the row';
        $model = $this->model_with_columns();
        $col_ids = $model->phrase_col_ids();
        $this->assertSame([word_names::SOLUTION_ID], $col_ids, $test_name);

        $test_name = 'a phrase column that is not shown is not listed';
        $model->col_ids = [word_names::LOSS_ID, word_names::GAIN_ID];
        $col_ids = $model->phrase_col_ids();
        $this->assertSame([], $col_ids, $test_name);
    }

    public function test_has_column(): void
    {
        $test_name = 'the table has the column of a value';
        $model = $this->model_with_columns();
        $has_col = $model->has_column(word_names::LOSS_ID);
        $this->assertTrue($has_col, $test_name);

        $test_name = '... of a phrase of the row';
        $has_col = $model->has_column(word_names::SOLUTION_ID);
        $this->assertTrue($has_col, $test_name);

        $test_name = '... and of the row names';
        $has_col = $model->has_column(-triple_names::GLOBAL_PROBLEM_ID);
        $this->assertTrue($has_col, $test_name);

        $test_name = 'the table has no column of a phrase that no column shows';
        $has_col = $model->has_column(word_names::CLIMATE_ID);
        $this->assertFalse($has_col, $test_name);
    }

    public function test_col_id_by_phrase(): void
    {
        $test_name = 'a phrase selects the value column that lists it';
        $model = $this->model_with_columns();
        $phr = $this->phrase(word_names::POTENTIAL_ID, word_names::POTENTIAL);
        $col_id = $model->col_id_by_phrase($phr);
        $this->assertSame(word_names::LOSS_ID, $col_id, $test_name);

        $test_name = 'a phrase that no value column lists selects none';
        $phr = $this->phrase(word_names::CLIMATE_ID, word_names::CLIMATE);
        $col_id = $model->col_id_by_phrase($phr);
        $this->assertNull($col_id, $test_name);

        $test_name = 'a phrase without id selects no value column';
        $phr = $this->phrase(0, word_names::LOSS);
        $col_id = $model->col_id_by_phrase($phr);
        $this->assertNull($col_id, $test_name);
    }

    public function test_col_id_of_phrase(): void
    {
        $test_name = 'the column id of a phrase is the one of its value column';
        $model = $this->model_with_columns();
        $phr = $this->phrase(word_names::LOSS_ID, word_names::LOSS);
        $col_id = $model->col_id_of_phrase($phr);
        $this->assertSame(word_names::LOSS_ID, $col_id, $test_name);

        $test_name = '... of its phrase column';
        $phr = $this->phrase(word_names::SOLUTION_ID, word_names::SOLUTION);
        $col_id = $model->col_id_of_phrase($phr);
        $this->assertSame(word_names::SOLUTION_ID, $col_id, $test_name);

        $test_name = '... and of the row column';
        $phr = $this->phrase(-triple_names::GLOBAL_PROBLEM_ID, triple_names::GLOBAL_PROBLEM);
        $col_id = $model->col_id_of_phrase($phr);
        $this->assertSame(-triple_names::GLOBAL_PROBLEM_ID, $col_id, $test_name);

        $test_name = 'a phrase that no column shows has no column id';
        $phr = $this->phrase(word_names::CLIMATE_ID, word_names::CLIMATE);
        $col_id = $model->col_id_of_phrase($phr);
        $this->assertNull($col_id, $test_name);

        $test_name = 'the column of a phrase in a further unit is selected';
        $unit_col_id = word_names::LOSS_ID . value_list::UNIT_COLUMN_SEP . 1;
        $model->col_ids = [$unit_col_id];
        $model->col_phr = [$unit_col_id => $this->phrase(word_names::LOSS_ID, word_names::LOSS)];
        $model->col_phr_ids = [$unit_col_id => [word_names::LOSS_ID]];
        $phr = $this->phrase(word_names::LOSS_ID, word_names::LOSS);
        $col_id = $model->col_id_by_phrase($phr);
        $this->assertSame($unit_col_id, $col_id, $test_name);

        $test_name = '... but it has no column id, because it cannot be named';
        $col_id = $model->col_id_of_phrase($phr);
        $this->assertNull($col_id, $test_name);
    }

    public function test_cell_numbers(): void
    {
        $test_name = 'the numbers of a cell are sorted by their role';
        $model = $this->model_with_cells();
        [$cen, $low, $hig, $con] = $model->cell_numbers(word_names::POPULISM, word_names::LOSS_ID);
        $nums = [$cen?->number(), $low?->number(), $hig?->number(), $con?->number()];
        $exp = [
            self::POPULISM_LOSS,
            self::POPULISM_LOSS_LOW,
            self::POPULISM_LOSS_HIGH,
            self::POPULISM_LOSS_CONFIDENCE,
        ];
        $this->assertSame($exp, $nums, $test_name);

        $test_name = 'a cell without values has no numbers';
        $nums = $model->cell_numbers(word_names::POPULISM, word_names::GAIN_ID);
        $this->assertSame([null, null, null, null], $nums, $test_name);
    }

    public function test_cell_centres(): void
    {
        $test_name = 'the centres of a cell are its values without the bounds and the confidence';
        $model = $this->model_with_cells();
        $cen_lst = $model->cell_centres(word_names::POPULISM, word_names::LOSS_ID);
        $nums = array_map(fn(value $val) => $val->number(), $cen_lst);
        $this->assertSame([self::POPULISM_LOSS], $nums, $test_name);

        $test_name = 'a cell with only the bounds has no centre';
        $bnd_lst = $this->bounds(word_names::HEALTH_ID, word_names::HEALTH);
        $model->cells[word_names::HEALTH][word_names::LOSS_ID] = $bnd_lst;
        $cen_lst = $model->cell_centres(word_names::HEALTH, word_names::LOSS_ID);
        $this->assertSame([], $cen_lst, $test_name);

        $test_name = 'a cell without values has no centre';
        $cen_lst = $model->cell_centres(word_names::HEALTH, word_names::GAIN_ID);
        $this->assertSame([], $cen_lst, $test_name);
    }

    public function test_sort_rows(): void
    {
        $test_name = 'the rows are sorted by the names of the row column';
        $model = $this->model_with_cells();
        $model->orders = [[-triple_names::GLOBAL_PROBLEM_ID, table_orders::ALPHA_ASC]];
        $model->sort_rows(null);
        $row_keys = $model->shown_keys;
        $this->assertSame([word_names::HEALTH, word_names::POPULISM], $row_keys, $test_name);

        $test_name = 'the rows are sorted by the numbers of a value column';
        $model = $this->model_with_cells();
        $model->orders = [[word_names::LOSS_ID, table_orders::NUMERIC_ASC]];
        $model->sort_rows(null);
        $row_keys = $model->shown_keys;
        $this->assertSame([word_names::HEALTH, word_names::POPULISM], $row_keys, $test_name);

        $test_name = 'without an order the rows keep the impact order';
        $model = $this->model_with_cells();
        $model->sort_rows(null);
        $row_keys = $model->shown_keys;
        $this->assertSame([word_names::POPULISM, word_names::HEALTH], $row_keys, $test_name);

        $test_name = 'a row without a number is behind the rows with a number';
        $model = $this->model_with_cells();
        $model->shown_keys = [word_names::HEALTH, word_names::POPULISM];
        $model->cells[word_names::HEALTH] = [];
        $model->orders = [[word_names::LOSS_ID, table_orders::NUMERIC_ASC]];
        $model->sort_rows(null);
        $row_keys = $model->shown_keys;
        $this->assertSame([word_names::POPULISM, word_names::HEALTH], $row_keys, $test_name);

        $test_name = 'rows that are equal in the first order are sorted by the second order';
        $model = $this->model_with_cells();
        $model->cells[word_names::HEALTH] = $model->cells[word_names::POPULISM];
        $model->orders = [
            [word_names::LOSS_ID, table_orders::NUMERIC_ASC],
            [-triple_names::GLOBAL_PROBLEM_ID, table_orders::ALPHA_ASC],
        ];
        $model->sort_rows(null);
        $row_keys = $model->shown_keys;
        $this->assertSame([word_names::HEALTH, word_names::POPULISM], $row_keys, $test_name);

        $test_name = 'rows that are equal in all orders keep their order';
        $model = $this->model_with_cells();
        $model->cells[word_names::HEALTH] = $model->cells[word_names::POPULISM];
        $model->orders = [
            [word_names::LOSS_ID, table_orders::NUMERIC_ASC],
            [word_names::GAIN_ID, table_orders::NUMERIC_DESC],
        ];
        $model->sort_rows(null);
        $row_keys = $model->shown_keys;
        $this->assertSame([word_names::POPULISM, word_names::HEALTH], $row_keys, $test_name);
    }

    /**
     * @return table_model a table of a page in German, which shows the major column tier with its German name
     */
    private function model_in_german(): table_model
    {
        $model = new table_model();
        $phr_de = $this->phrase(-triple_names::SYSTEM_COLUMN_MAJOR_ID, triple_names::SYSTEM_COLUMN_MAJOR_DE);
        $model->lan_phr = [-triple_names::SYSTEM_COLUMN_MAJOR_ID => $phr_de];
        return $model;
    }

    /**
     * @return table_model a table of the global problems with the column of the row names, the column of the
     *                     solutions and the value columns of the loss and the gain
     */
    private function model_with_columns(): table_model
    {
        $model = new table_model();
        $model->row_col = $this->phrase(-triple_names::GLOBAL_PROBLEM_ID, triple_names::GLOBAL_PROBLEM);
        $model->phr_col = [word_names::SOLUTION_ID => $this->phrase(word_names::SOLUTION_ID, word_names::SOLUTION)];
        $model->col_phr = [
            word_names::LOSS_ID => $this->phrase(word_names::LOSS_ID, word_names::LOSS),
            word_names::GAIN_ID => $this->phrase(word_names::GAIN_ID, word_names::GAIN),
        ];
        // the potential loss selects the loss column too
        $model->col_phr_ids = [
            word_names::LOSS_ID => [word_names::LOSS_ID, word_names::POTENTIAL_ID],
            word_names::GAIN_ID => [word_names::GAIN_ID],
        ];
        $model->col_ids = [word_names::SOLUTION_ID, word_names::LOSS_ID, word_names::GAIN_ID];
        return $model;
    }

    /**
     * @return table_model the table of model_with_columns with the loss of populism and health, populism first
     */
    private function model_with_cells(): table_model
    {
        $model = $this->model_with_columns();
        $phr_pop = $this->phrase(word_names::POPULISM_ID, word_names::POPULISM);
        $phr_hea = $this->phrase(word_names::HEALTH_ID, word_names::HEALTH);
        $phr_los = $this->phrase(word_names::LOSS_ID, word_names::LOSS);
        $model->shown_keys = [word_names::POPULISM, word_names::HEALTH];
        $model->row_phr = [word_names::POPULISM => [$phr_pop], word_names::HEALTH => [$phr_hea]];
        $pop_cell = [
            $this->value(self::POPULISM_LOSS_LOW, $phr_pop, $phr_los, $this->phrase_variance_low()),
            $this->value(self::POPULISM_LOSS, $phr_pop, $phr_los),
            $this->value(self::POPULISM_LOSS_HIGH, $phr_pop, $phr_los, $this->phrase_variance_high()),
            $this->value(self::POPULISM_LOSS_CONFIDENCE, $phr_pop, $phr_los, $this->phrase_confidence()),
        ];
        $hea_cell = [$this->value(self::HEALTH_LOSS, $phr_hea, $phr_los)];
        $model->cells = [
            word_names::POPULISM => [word_names::LOSS_ID => $pop_cell],
            word_names::HEALTH => [word_names::LOSS_ID => $hea_cell],
        ];
        return $model;
    }

    /**
     * @param int $id the phrase id of the row
     * @param string $name the name of the row
     * @return array the low and the high bound of the loss of the row without its centre value
     */
    private function bounds(int $id, string $name): array
    {
        $phr_row = $this->phrase($id, $name);
        $phr_los = $this->phrase(word_names::LOSS_ID, word_names::LOSS);
        return [
            $this->value(self::POPULISM_LOSS_LOW, $phr_row, $phr_los, $this->phrase_variance_low()),
            $this->value(self::POPULISM_LOSS_HIGH, $phr_row, $phr_los, $this->phrase_variance_high()),
        ];
    }

    /**
     * @param float $num the number of the value
     * @param phrase ...$phr_lst the phrases of the value
     * @return value a value with the number and the phrases
     */
    private function value(float $num, phrase ...$phr_lst): value
    {
        $val = new value();
        $val->number = $num;
        foreach ($phr_lst as $phr) {
            $val->grp->add($phr);
        }
        return $val;
    }

    /**
     * @param int $id the phrase id, negative for a triple
     * @param string $name the name of the phrase
     * @return phrase the phrase with the id and the name
     */
    private function phrase(int $id, string $name): phrase
    {
        $phr = new phrase();
        $phr->set_id($id);
        $phr->set_name($name);
        return $phr;
    }

    private function phrase_major(): phrase
    {
        return $this->phrase(-triple_names::SYSTEM_COLUMN_MAJOR_ID, triple_names::SYSTEM_COLUMN_MAJOR);
    }

    private function phrase_variance_low(): phrase
    {
        return $this->phrase(-triple_names::SYSTEM_VARIANCE_LOW_ID, triple_names::SYSTEM_VARIANCE_LOW);
    }

    private function phrase_variance_high(): phrase
    {
        return $this->phrase(-triple_names::SYSTEM_VARIANCE_HIGH_ID, triple_names::SYSTEM_VARIANCE_HIGH);
    }

    private function phrase_confidence(): phrase
    {
        return $this->phrase(word_names::CONFIDENCE_ID, word_names::CONFIDENCE);
    }
}
