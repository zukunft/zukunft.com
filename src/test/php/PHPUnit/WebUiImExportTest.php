<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_im_export;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebUiImExportTest extends TestCase
{
    // the url var of the view that the file selector form opens, which is the name of the form
    private const string IMPORT_VIEW = url_var::MASK . url_var::EQ . views::IMPORT;
    // the end of the option of the xml format if it is selected
    private const string XML_SELECTED = ' selected >' . url_var::EXPORT_FORMAT_XML_HUMAN . '<';

    private mixed $prev_ui_sys = null;
    private mixed $prev_mtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->prev_ui_sys = $ui_sys ?? null;
        $this->prev_mtr = $mtr ?? null;
        // without the request cache the form names no user and no language
        $ui_sys = null;
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->prev_ui_sys;
        $mtr = $this->prev_mtr;
    }

    public function test_select_file(): void
    {
        $test_name = 'the file selector posts the file to the view of the form';
        $port = new ui_im_export();
        $wrd = new word();
        $wrd->set_name(word_names::ZH);
        $sel_html = $port->select_file($wrd, views::IMPORT);
        $this->assertStringContainsString(self::IMPORT_VIEW, $sel_html, $test_name);

        $test_name = '... but without a form name to no view';
        $sel_html = $port->select_file($wrd, '');
        $this->assertStringNotContainsString(self::IMPORT_VIEW, $sel_html, $test_name);
    }

    public function test_select_export_format(): void
    {
        $test_name = 'the format of the url stays selected';
        $port = new ui_im_export();
        $sel_html = $port->select_export_format(views::EXPORT, [url_var::EXPORT_FORMAT => url_var::EXPORT_FORMAT_XML]);
        $this->assertStringContainsString(self::XML_SELECTED, $sel_html, $test_name);

        $test_name = '... but without a format of the url json is selected';
        $sel_html = $port->select_export_format(views::EXPORT, []);
        $this->assertStringNotContainsString(self::XML_SELECTED, $sel_html, $test_name);
    }
}
