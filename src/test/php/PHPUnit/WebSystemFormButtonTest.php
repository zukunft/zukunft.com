<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the buttons of the system forms and the row and form tags that the system form components place around them
 */
final class WebSystemFormButtonTest extends TestCase
{
    // the name of a submit button that lets the entry point run the action of the form
    private const string SUBMIT_NAME = html_base::NAME . '="' . url_var::POST_SUBMIT . '"';
    // the hidden field of an export view with a fixed format
    private const string EXPORT_FORMAT_NAME = html_base::NAME . '="' . url_var::EXPORT_FORMAT . '"';
    // the class of a right aligned row, which html_base::row_right adds without a const
    private const string ROW_RIGHT_CLASS = 'justify-content-end';
    // the start and the end of a div and a form
    private const string DIV_START = '<' . html_base::DIV;
    private const string DIV_END = '</' . html_base::DIV . '>';
    private const string FORM_START = '<' . html_base::FORM;
    private const string FORM_END = '</' . html_base::FORM . '>';
    // the cancel link of the word edit view to the page of the word and the id part of a link
    private const string CANCEL_MATH = url_var::MASK . url_var::EQ . views::WORD_ID . '&amp;'
        . url_var::ID . url_var::EQ . word_names::MATH_ID . '"';
    private const string ID_PAR = url_var::ID . url_var::EQ;

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $ui_sys = null;
        $this->set_id_translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_form_back(): void
    {
        $test_name = 'the back target is carried by the form, but not a key that would end the html attribute';
        $html = new html_base();
        $back_key = url_var::BACK . url_var::MASK;
        $num_key = url_var::BACK . url_var::EXCLUDED;
        $list_key = url_var::BACK . url_var::ID;
        $url = [
            $back_key => views::WORD_ID,
            $num_key => url_var::TRUE,
            url_var::BACK . '"><script>' => '',
            $list_key => [word_names::MATH_ID],
        ];
        $form = new system_form()->form_back(views::WORD_EDIT_ID, word_names::MATH_ID, $url);
        $this->assertStringContainsString($html->form_hidden($back_key, (string)views::WORD_ID), $form, $test_name);
        $this->assertStringNotContainsString('script', $form, $test_name);

        $test_name = '... also if the url key is a number for php';
        $this->assertStringContainsString($html->form_hidden($num_key, url_var::TRUE), $form, $test_name);

        $test_name = '... but not a list';
        $this->assertStringNotContainsString(html_base::NAME . '="' . $list_key . '"', $form, $test_name);
    }

    public function test_button_save(): void
    {
        $test_name = 'the save button submits the form';
        $sfm = new system_form();
        $button = $sfm->button_save();
        $this->assertStringContainsString(msg_id::FORM_BUTTON_SAVE->value, $button, $test_name);
        $this->assertStringContainsString(self::SUBMIT_NAME, $button, $test_name);

        $test_name = 'the save button is not the confirm button';
        $button = $sfm->button_save();
        $this->assertStringNotContainsString(msg_id::FORM_BUTTON_CONFIRM->value, $button, $test_name);
    }

    public function test_button_confirm(): void
    {
        $test_name = 'the confirm button submits the form';
        $sfm = new system_form();
        $button = $sfm->button_confirm();
        $this->assertStringContainsString(msg_id::FORM_BUTTON_CONFIRM->value, $button, $test_name);
        $this->assertStringContainsString(self::SUBMIT_NAME, $button, $test_name);

        $test_name = 'the confirm button is not the save button';
        $button = $sfm->button_confirm();
        $this->assertStringNotContainsString(msg_id::FORM_BUTTON_SAVE->value, $button, $test_name);
    }

    public function test_button_export(): void
    {
        $test_name = 'the export button of the json export view posts the json format';
        $this->set_export_view_cache();
        $sfm = new system_form();
        $button = $sfm->button_export(views::EXPORT_JSON_ID);
        $this->assertStringContainsString(self::EXPORT_FORMAT_NAME, $button, $test_name);

        $test_name = 'the export button of the view with a format selection posts no fixed format';
        $button = $sfm->button_export(views::EXPORT_ID);
        $this->assertStringNotContainsString(self::EXPORT_FORMAT_NAME, $button, $test_name);
    }

    public function test_button_cancel(): void
    {
        $test_name = 'the cancel button of the word edit view returns to the page of the word';
        $this->set_word_view_cache();
        $sfm = new system_form();
        $wrd = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH)->obj();
        $button = $sfm->button_cancel(views::WORD_EDIT_ID, $wrd);
        $this->assertStringContainsString(msg_id::FORM_BUTTON_CANCEL->value, $button, $test_name);
        $this->assertStringContainsString(self::CANCEL_MATH, $button, $test_name);

        $test_name = 'the cancel button of the word add view without word returns to the word page without id';
        $button = $sfm->button_cancel(views::WORD_ADD_DETAIL_ID);
        $this->assertStringNotContainsString(self::ID_PAR, $button, $test_name);
    }

    public function test_row_start(): void
    {
        $test_name = 'a row uses the full width';
        $sfm = new system_form();
        $row = $sfm->row_start();
        $this->assertStringContainsString(view_styles::COL_SM_12, $row, $test_name);

        $test_name = 'a row does not center its components';
        $row = $sfm->row_start();
        $this->assertStringNotContainsString(styles::JUSTIFY_CENTER, $row, $test_name);
    }

    public function test_row_center(): void
    {
        $test_name = 'a centered row centers its components';
        $sfm = new system_form();
        $row = $sfm->row_center();
        $this->assertStringContainsString(styles::JUSTIFY_CENTER, $row, $test_name);

        $test_name = 'a centered row is opened and not closed';
        $row = $sfm->row_center();
        $this->assertStringNotContainsString(self::DIV_END, $row, $test_name);
    }

    public function test_row_right(): void
    {
        $test_name = 'a right row aligns its components to the right';
        $sfm = new system_form();
        $row = $sfm->row_right();
        $this->assertStringContainsString(self::ROW_RIGHT_CLASS, $row, $test_name);

        $test_name = 'a right row does not center its components';
        $row = $sfm->row_right();
        $this->assertStringNotContainsString(styles::JUSTIFY_CENTER, $row, $test_name);
    }

    public function test_row_end(): void
    {
        $test_name = 'the row end closes the row';
        $sfm = new system_form();
        $row = $sfm->row_end();
        $this->assertSame(self::DIV_END, $row, $test_name);

        $test_name = 'the row end opens no row';
        $row = $sfm->row_end();
        $this->assertStringNotContainsString(self::DIV_START, $row, $test_name);
    }

    public function test_form_end(): void
    {
        $test_name = 'the form end closes the form';
        $sfm = new system_form();
        $tag = $sfm->form_end();
        $this->assertSame(self::FORM_END, $tag, $test_name);

        $test_name = 'the form end opens no form';
        $tag = $sfm->form_end();
        $this->assertStringNotContainsString(self::FORM_START, $tag, $test_name);
    }

    /**
     * the frontend cache that knows the json export view, because the export button asks it for the code id
     */
    private function set_export_view_cache(): void
    {
        global $ui_sys;
        $ui_sys = new data_object();
        $ui_sys->typ_lst_cache = new type_lists();
        $ui_sys->typ_lst_cache->set_system_views([
            [json_fields::ID => views::EXPORT_JSON_ID, json_fields::CODE_ID => views::EXPORT_JSON],
        ]);
    }

    /**
     * the frontend cache that knows the views of a word, because the cancel button links the base view by its id
     */
    private function set_word_view_cache(): void
    {
        global $ui_sys;
        $ui_sys = new data_object();
        $ui_sys->typ_lst_cache = new type_lists();
        $ui_sys->typ_lst_cache->set_system_views([
            [json_fields::ID => views::WORD_ID, json_fields::CODE_ID => views::WORD],
            [json_fields::ID => views::WORD_ADD_DETAIL_ID, json_fields::CODE_ID => views::WORD_ADD_DETAIL],
            [json_fields::ID => views::WORD_EDIT_ID, json_fields::CODE_ID => views::WORD_EDIT],
        ]);
    }

    /**
     * a translator that shows the message id, so that no button text depends on a language
     */
    private function set_id_translator(): void
    {
        global $mtr;
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }
}
