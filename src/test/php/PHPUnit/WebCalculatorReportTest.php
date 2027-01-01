<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator_report;
use Zukunft\ZukunftCom\main\php\web\html\pdf_writer;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the footer and the logo that the calculator report adds to its pdf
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
