<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\shared\enum\chart_types;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\table_chart;
use Zukunft\ZukunftCom\main\php\web\value\table_model;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebTableChartTest extends TestCase
{
    // the potential losses of the rows, which the range bars show
    private const float POPULISM_LOSS = 30.0;
    private const float HEALTH_LOSS = 20.0;
    // the number of log entries of a chart that cannot be drawn
    private const int ONE_FINDING = 1;

    private mixed $prev_ui_sys = null;
    private mixed $prev_sys = null;
    private mixed $prev_mtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $this->prev_ui_sys = $ui_sys ?? null;
        $this->prev_sys = $sys ?? null;
        $this->prev_mtr = $mtr ?? null;
        // the phrase types, because a number is formatted as a percent if one of its phrases is a percent
        $ui_sys = WebPhraseFixture::request_cache();
        // a log entry of a finding would open the database, so it is only counted
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $ui_sys = $this->prev_ui_sys;
        $sys = $this->prev_sys;
        $mtr = $this->prev_mtr;
    }

    public function test_svg(): void
    {
        $test_name = 'the range bars show a bar per row of the table';
        $msg = new user_message();
        $chart = new table_chart();
        $svg = $chart->svg($this->model_with_cells(), chart_types::RANGE_BARS, $msg, new phrase_list());
        $this->assertStringContainsString(word_names::POPULISM, $svg, $test_name);

        $test_name = '... but a table without a value column has no chart';
        $svg = $chart->svg(new table_model(), chart_types::RANGE_BARS, $msg, new phrase_list());
        $this->assertSame('', $svg, $test_name);

        $test_name = '... which is logged as a finding';
        global $sys;
        $sys->log_dropped = 0;
        $chart->svg(new table_model(), chart_types::RANGE_BARS, $msg, new phrase_list());
        $log_cnt = $sys->log_dropped;
        $this->assertSame(self::ONE_FINDING, $log_cnt, $test_name);
    }

    /**
     * @return table_model the loss of populism and health, populism first
     */
    private function model_with_cells(): table_model
    {
        $phr_pop = $this->phrase(word_names::POPULISM_ID, word_names::POPULISM);
        $phr_hea = $this->phrase(word_names::HEALTH_ID, word_names::HEALTH);
        $phr_los = $this->phrase(word_names::LOSS_ID, word_names::LOSS);
        $model = new table_model();
        $model->col_ids = [word_names::LOSS_ID];
        $model->col_phr = [word_names::LOSS_ID => $phr_los];
        $model->col_head = [word_names::LOSS_ID => $phr_los];
        $model->shown_keys = [word_names::POPULISM, word_names::HEALTH];
        $model->row_phr = [word_names::POPULISM => [$phr_pop], word_names::HEALTH => [$phr_hea]];
        $model->cells = [
            word_names::POPULISM => [word_names::LOSS_ID => [$this->value(self::POPULISM_LOSS, $phr_pop, $phr_los)]],
            word_names::HEALTH => [word_names::LOSS_ID => [$this->value(self::HEALTH_LOSS, $phr_hea, $phr_los)]],
        ];
        return $model;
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
     * @param int $id the phrase id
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
}
