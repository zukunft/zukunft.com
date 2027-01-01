<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator_report;
use Zukunft\ZukunftCom\main\php\web\html\pdf_writer;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the footer and the logo that the calculator report adds to its pdf and the exchange rates of its positions
 */
final class WebCalculatorReportTest extends TestCase
{
    // when the report is created in the format of calculator_report::TIME_FORMAT
    private const string TIME = '2024-03-01 08:01';
    private const string MATH_AT_TIME = word_names::MATH . calculator_report::FOOTER_TIME_SEPARATOR . self::TIME;
    // the drawing of the image in the content of a page
    private const string IMAGE_DRAW = '/' . pdf_writer::IMAGE_NAME . ' Do';
    // a logo file that the images of the pod do not have
    private const string LOGO_MISSING = word_names::MATH . '.jpg';
    // the exchange rates of a page, of another page and of another source
    private const float RATE_EUR = 0.9;
    private const float RATE_EUR_OTHER = 0.95;
    private const float RATE_EUR_DATED = 0.83;
    private const float RATE_USD = 0.8;
    // the id of the phrase "exchange rate", which only needs to differ from the ids of the other phrases
    private const int EXCHANGE_RATE_ID = 1;

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // without the request cache no logo is configured and without translator the page text is the message id
        $ui_sys = null;
        $sys = null;
        $mtr = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
        $mtr = $this->previousMtr;
    }

    public function test_add_footer(): void
    {
        $test_name = 'the footer of each page names the pod and the report with its time';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $rpt = new calculator_report();
        $rpt->add_footer($pdf, word_names::MATH, self::TIME);
        $pdf->output();
        $txt = $pdf->plain_text();
        $this->assertStringContainsString(POD_NAME, $txt, $test_name);
        $this->assertStringContainsString(self::MATH_AT_TIME, $txt, $test_name);

        $test_name = 'a report name longer than the footer line is cut';
        $pdf = new pdf_writer($msg);
        $rpt->add_footer($pdf, word_names::EURO_COM, self::TIME);
        $pdf->output();
        $txt = $pdf->plain_text();
        $this->assertStringNotContainsString(word_names::EURO_COM, $txt, $test_name);
        $this->assertStringContainsString(pdf_writer::FOOTER_CUT, $txt, $test_name);
    }

    public function test_add_logo(): void
    {
        $test_name = 'a report without configured logo shows the logo of zukunft.com';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $rpt = new calculator_report();
        $rpt->add_logo($pdf);
        $pdf_file = $pdf->output();
        $this->assertStringContainsString(self::IMAGE_DRAW, $pdf_file, $test_name);

        // a busy log writer only counts the warning, so that it needs no database (see log_msg)
        $test_name = 'a configured logo that the pod does not have is reported';
        global $sys;
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $this->set_logo_config(self::LOGO_MISSING);
        $pdf = new pdf_writer($msg);
        $rpt->add_logo($pdf);
        $dropped = $sys->log_dropped;
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_rate(): void
    {
        $year = WebPhraseFixture::word_phrase(word_names::YEAR_2024_ID, word_names::YEAR_2024);
        $eur = $this->rate_value(1, word_names::EUR_ID, word_names::EUR, self::RATE_EUR);
        $usd = $this->rate_value(2, word_names::USD_ID, word_names::USD, self::RATE_USD);
        $dated = $this->rate_value(3, word_names::EUR_ID, word_names::EUR, self::RATE_EUR_DATED, $year);
        $eur_other = $this->rate_value(1, word_names::EUR_ID, word_names::EUR, self::RATE_EUR_OTHER);
        $rpt = new calculator_report();
        $rate = new ReflectionMethod($rpt, 'rate');

        // the dated rate is the last value, so it would win if it was used
        $test_name = 'the rate of a currency is the one without a date';
        $lst = $this->counting_list([$eur, $usd, $dated]);
        $eur_rate = $rate->invoke($rpt, calculator_report::EUR, $lst);
        $this->assertSame(self::RATE_EUR, $eur_rate, $test_name);

        $test_name = 'each currency has its own rate';
        $usd_rate = $rate->invoke($rpt, word_names::USD, $lst);
        $this->assertSame(self::RATE_USD, $usd_rate, $test_name);

        $test_name = 'the base currency has the rate one without a value';
        $base_rate = $rate->invoke($rpt, calculator_report::BASE_CURRENCY, $lst);
        $this->assertSame(1.0, $base_rate, $test_name);

        $test_name = 'the values are read only once for all positions of a page';
        $reads = $lst->reads;
        $this->assertSame(1, $reads, $test_name);

        $test_name = 'another page has its own rates';
        $lst_other = $this->counting_list([$eur_other]);
        $other_rate = $rate->invoke($rpt, calculator_report::EUR, $lst_other);
        $this->assertSame(self::RATE_EUR_OTHER, $other_rate, $test_name);

        $test_name = 'a currency without a rate has none, also if another page has it';
        $no_rate = $rate->invoke($rpt, word_names::USD, $lst_other);
        $this->assertNull($no_rate, $test_name);

        $test_name = 'a dated rate alone is not used';
        $lst_dated = $this->counting_list([$dated]);
        $dated_rate = $rate->invoke($rpt, calculator_report::EUR, $lst_dated);
        $this->assertNull($dated_rate, $test_name);

        // a clone, because it is the only new object, so php gives it the object id of the deleted page
        $test_name = 'a page with the object id of a deleted page has its own rates';
        $lst_deleted = clone $lst;
        $deleted_id = spl_object_id($lst_deleted);
        $rate->invoke($rpt, calculator_report::EUR, $lst_deleted);
        unset($lst_deleted);
        $lst_next = clone $lst_other;
        $next_id = spl_object_id($lst_next);
        $next_rate = $rate->invoke($rpt, calculator_report::EUR, $lst_next);
        $this->assertSame($deleted_id, $next_id, $test_name);
        $this->assertSame(self::RATE_EUR_OTHER, $next_rate, $test_name);
    }

    /**
     * @param int $id the group id of the value
     * @param int $currency_id the id of the phrase with the unit of the rate
     * @param string $currency the code of the currency e.g. EUR
     * @param float $number the value of one unit of the currency in the base currency
     * @param phrase|null $date the date of a rate that the calculation does not use
     * @return value the exchange rate as the api sends it
     */
    private function rate_value(int $id, int $currency_id, string $currency, float $number, ?phrase $date = null): value
    {
        $val = new value();
        $val->set_id($id);
        $val->number = $number;
        $val->grp->add(WebPhraseFixture::word_phrase(self::EXCHANGE_RATE_ID, calculator_report::EXCHANGE_RATE));
        $val->grp->add(WebPhraseFixture::word_phrase($currency_id, calculator_report::RATE_UNIT_PREFIX . $currency));
        if ($date != null) {
            $val->grp->add($date);
        }
        return $val;
    }

    /**
     * @param value[] $values the values of the page
     * @return value_list the values, which counts how often they are read
     */
    private function counting_list(array $values): value_list
    {
        $msg = new user_message(); // not reported: a fixture, whose values the asserts read
        $result = new class extends value_list {
            public int $reads = 0;

            public function lst(): array
            {
                $this->reads++;
                return parent::lst();
            }
        };
        foreach ($values as $val) {
            $result->add($val, $msg);
        }
        $result->reads = 0;
        return $result;
    }

    /**
     * a config of the request cache that names the given logo file for the report
     * @param string $file_name the configured name of the logo file
     */
    private function set_logo_config(string $file_name): void
    {
        global $ui_sys;
        $cfg = new class ($file_name) {
            public function __construct(private string $text)
            {
            }

            public function text_by(array $names, array $without = []): ?string
            {
                return $this->text;
            }
        };
        $ui_sys = (object)['cfg' => $cfg];
    }
}
