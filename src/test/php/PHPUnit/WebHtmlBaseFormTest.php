<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the form elements of html_base, which render with the translator and without the request cache
 */
final class WebHtmlBaseFormTest extends TestCase
{
    // the id of a form is the code id of its view
    private const string FORM_ID = html_base::ID . '="' . views::WORD_ADD . '"';
    private const string FORM_START = '<' . html_base::FORM;
    private const string FORM_END = '</' . html_base::FORM . '>';
    private const string METHOD_POST = html_base::METHOD . '="' . html_base::METHOD_POST . '"';
    private const string TYPE_SUBMIT = html_base::TYPE . '="' . html_base::INPUT_SUBMIT . '"';
    // the start of a value attribute of a field that is pre-filled
    private const string VALUE_ATTR = ' ' . html_base::VALUE . '="';
    private const string VALUE_MATH = self::VALUE_ATTR . word_names::MATH . '"';
    // a dummy password of this test, not a real one
    private const string PASSWORD_DUMMY = 'dummy-test-password';
    private const string VALUE_PASSWORD = self::VALUE_ATTR . self::PASSWORD_DUMMY . '"';
    // the view to which a form returns is posted with the back prefix
    private const string NAME_BACK_VIEW = html_base::NAME . '="' . url_var::BACK . url_var::MASK . '"';
    private const string FORM_ATTR = ' ' . html_base::FORM . '="';
    private const string CHECKED = ' checked';
    private const string FOR_NAME = html_base::FOR . '="' . url_var::NAME . '"';
    private const string DIV_END = '</' . html_base::DIV . '>';
    private const string HREF_GITHUB = html_base::HREF . '="' . def::LINK_GITHUB . '"';
    // a url with a scheme that a link must not have
    private const string URL_SCRIPT = 'javascript:void(0)';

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
        // without the request cache the forms have no user and no language
        $ui_sys = null;
        $this->set_id_translator();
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

    public function test_form(): void
    {
        $test_name = 'the form shows the rows and the default save button';
        $html = new html_base();
        $form = $html->form(views::WORD_ADD, word_names::MATH);
        $this->assertStringContainsString(self::FORM_ID, $form, $test_name);
        $this->assertStringContainsString(word_names::MATH, $form, $test_name);
        $this->assertStringContainsString(msg_id::FORM_BUTTON_SAVE->value, $form, $test_name);

        $test_name = 'the form with a submit name has not the default save button';
        $form = $html->form(views::WORD_ADD, word_names::MATH, msg_id::ADD->value);
        $this->assertStringNotContainsString(msg_id::FORM_BUTTON_SAVE->value, $form, $test_name);
    }

    public function test_form_post(): void
    {
        $test_name = 'the post form posts its inner html code';
        $html = new html_base();
        $form = $html->form_post(views::WORD_ADD, word_names::MATH);
        $this->assertStringContainsString(self::METHOD_POST, $form, $test_name);
        $this->assertStringContainsString(word_names::MATH, $form, $test_name);

        $test_name = 'the post form without inner html code has no text';
        $form = $html->form_post(views::WORD_ADD, '');
        $this->assertStringNotContainsString(word_names::MATH, $form, $test_name);
    }

    public function test_form_simple(): void
    {
        $test_name = 'the simple form uses the given method';
        $html = new html_base();
        $form = $html->form_simple(views::WORD_ADD, html_base::METHOD_POST, word_names::MATH);
        $this->assertStringContainsString(self::METHOD_POST, $form, $test_name);
        $this->assertStringContainsString(word_names::MATH, $form, $test_name);

        $test_name = 'the simple form without inner html code has no text';
        $form = $html->form_simple(views::WORD_ADD, html_base::METHOD_POST, '');
        $this->assertStringNotContainsString(word_names::MATH, $form, $test_name);
    }

    public function test_form_text(): void
    {
        $test_name = 'the text field is pre-filled with the value';
        $html = new html_base();
        $field = $html->form_text(url_var::NAME, word_names::MATH);
        $this->assertStringContainsString(self::VALUE_MATH, $field, $test_name);

        $test_name = 'the text field without value is not pre-filled';
        $field = $html->form_text(url_var::NAME, null);
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_form_end(): void
    {
        $test_name = 'the end of a form closes it';
        $html = new html_base();
        $form_end = $html->form_end();
        $this->assertSame(self::FORM_END, $form_end, $test_name);

        $test_name = 'the end of a form does not start a form';
        $form_end = $html->form_end();
        $this->assertStringNotContainsString(self::FORM_START, $form_end, $test_name);
    }

    public function test_form_section_title(): void
    {
        $test_name = 'the section title shows the title in the section style';
        $html = new html_base();
        $title = $html->form_section_title(word_names::MATH);
        $this->assertStringContainsString(styles::FORM_SECTION_TITLE, $title, $test_name);
        $this->assertStringContainsString(word_names::MATH, $title, $test_name);

        $test_name = 'the section title without title shows no title';
        $title = $html->form_section_title('');
        $this->assertStringNotContainsString(word_names::MATH, $title, $test_name);
    }

    public function test_form_hidden(): void
    {
        $test_name = 'a field name with html code is shown as text';
        $html = new html_base();
        $hidden = $html->form_hidden('"><script>', '');
        $this->assertStringNotContainsString('<script>', $hidden, $test_name);

        $test_name = '... but the name of a url var is not changed';
        $hidden = $html->form_hidden(url_var::UNLINK_PHRASE, '');
        $this->assertStringContainsString('name="' . url_var::UNLINK_PHRASE . '"', $hidden, $test_name);
    }

    public function test_input(): void
    {
        $test_name = 'an input field with html code in the name shows it as text, also in the html id';
        $html = new html_base();
        $field = $html->input('_"><script>', msg_id::FORM_FIELD_NAME);
        $this->assertStringNotContainsString('<script>', $field, $test_name);

        $test_name = '... but the name of a url var is not changed';
        $field = $html->input(url_var::UNLINK_PHRASE, msg_id::FORM_FIELD_NAME);
        $this->assertStringContainsString('name="' . url_var::UNLINK_PHRASE . '"', $field, $test_name);
    }

    public function test_field_name_escaped(): void
    {
        $html = new html_base();
        $create = [
            'number' => fn(string $name) => $html->input_number($name, null, null, null, null),
            'checkbox' => fn(string $name) => $html->input_checkbox($name, true, views::WORD_ADD),
            'text' => fn(string $name) => $html->form_input(html_base::INPUT_TEXT, $name, '', word_names::MATH),
        ];
        foreach ($create as $type => $field_of) {
            $test_name = 'a ' . $type . ' field with html code in the name shows it as text, also in the html id';
            $field = $field_of('_"><script>');
            $this->assertStringNotContainsString('<script>', $field, $test_name);

            $test_name = '... but the name of a url var is not changed';
            $field = $field_of(url_var::UNLINK_PHRASE);
            $this->assertStringContainsString('name="' . url_var::UNLINK_PHRASE . '"', $field, $test_name);
        }
    }

    public function test_form_view_hidden(): void
    {
        $test_name = 'the view to return to is posted with the back prefix by the given form';
        $html = new html_base();
        $hidden = $html->form_view_hidden(views::WORD, views::WORD_ADD, url_var::BACK);
        $this->assertStringContainsString(self::NAME_BACK_VIEW, $hidden, $test_name);
        $this->assertStringContainsString(self::FORM_ATTR, $hidden, $test_name);

        $test_name = 'the view field inside the form names no form';
        $hidden = $html->form_view_hidden(views::WORD);
        $this->assertStringNotContainsString(self::FORM_ATTR, $hidden, $test_name);
    }

    public function test_fr(): void
    {
        $test_name = 'the form row shows the html code in the row style';
        $html = new html_base();
        $row = $html->fr(word_names::MATH);
        $this->assertStringContainsString(rest_ctrl::CLASS_FORM_ROW, $row, $test_name);
        $this->assertStringContainsString(word_names::MATH, $row, $test_name);

        $test_name = 'the form row without html code has no text';
        $row = $html->fr('');
        $this->assertStringNotContainsString(word_names::MATH, $row, $test_name);
    }

    public function test_button_submit(): void
    {
        $test_name = 'the submit button shows the text';
        $html = new html_base();
        $btn_html = $html->button_submit(msg_id::ADD->value);
        $this->assertStringContainsString(self::TYPE_SUBMIT, $btn_html, $test_name);
        $this->assertStringContainsString(msg_id::ADD->value, $btn_html, $test_name);

        $test_name = 'the submit button without text shows no text';
        $btn_html = $html->button_submit('');
        $this->assertStringNotContainsString(msg_id::ADD->value, $btn_html, $test_name);
    }

    public function test_input_password(): void
    {
        $test_name = 'the masked password field is pre-filled with the password';
        $html = new html_base();
        $show = msg_id::FORM_SHOW_PASSWORD->value;
        $field = $html->input_password(url_var::USER_PASSWORD, msg_id::FORM_NAME_PASSWORD, $show, self::PASSWORD_DUMMY);
        $this->assertStringContainsString(self::VALUE_PASSWORD, $field, $test_name);
        $this->assertStringContainsString(html_base::CLASS_PASSWORD, $field, $test_name);

        $test_name = 'the masked password field without password is not pre-filled';
        $field = $html->input_password(url_var::USER_PASSWORD, msg_id::FORM_NAME_PASSWORD, $show, null);
        $this->assertStringNotContainsString(self::VALUE_ATTR, $field, $test_name);
    }

    public function test_input_checkbox(): void
    {
        $test_name = 'the checked checkbox is shown checked';
        $html = new html_base();
        $check = $html->input_checkbox(url_var::CRUD_DELETE, true, views::WORD_ADD);
        $this->assertStringContainsString(self::CHECKED, $check, $test_name);

        $test_name = 'the unchecked checkbox is not shown checked';
        $check = $html->input_checkbox(url_var::CRUD_DELETE, false, views::WORD_ADD);
        $this->assertStringNotContainsString(self::CHECKED, $check, $test_name);
    }

    public function test_label_lan(): void
    {
        $test_name = 'the translated label points to the given field';
        $html = new html_base();
        $label = $html->label_lan(msg_id::FORM_FIELD_NAME, url_var::NAME);
        $this->assertStringContainsString(self::FOR_NAME, $label, $test_name);
        $this->assertStringContainsString(msg_id::FORM_FIELD_NAME->value, $label, $test_name);

        $test_name = 'the translated label without field points to its text';
        $label = $html->label_lan(msg_id::FORM_FIELD_NAME);
        $this->assertStringNotContainsString(self::FOR_NAME, $label, $test_name);
    }

    public function test_dsp_form_start(): void
    {
        $test_name = 'the start of the old form has the form name as id';
        $html = new html_base();
        $form = $html->dsp_form_start(views::WORD_ADD);
        $this->assertStringContainsString(self::FORM_ID, $form, $test_name);

        $test_name = 'the start of the old form without name has no form name';
        $form = $html->dsp_form_start('');
        $this->assertStringNotContainsString(views::WORD_ADD, $form, $test_name);
    }

    public function test_dsp_form_center(): void
    {
        $test_name = 'the centred form starts the container';
        $html = new html_base();
        $center = $html->dsp_form_center();
        $this->assertStringContainsString(html_base::CLASS_CONTAINER, $center, $test_name);

        $test_name = 'the start of the centred form does not close it';
        $center = $html->dsp_form_center();
        $this->assertStringNotContainsString(self::DIV_END, $center, $test_name);
    }

    public function test_dsp_form_fld_checkbox(): void
    {
        $test_name = 'the checked form checkbox shows its label';
        $html = new html_base();
        $check = $html->dsp_form_fld_checkbox(url_var::CRUD_DELETE, true, word_names::MATH);
        $this->assertStringContainsString(self::CHECKED, $check, $test_name);
        $this->assertStringContainsString(word_names::MATH, $check, $test_name);

        $test_name = 'the unchecked form checkbox without label is not checked';
        $check = $html->dsp_form_fld_checkbox(url_var::CRUD_DELETE, false, '');
        $this->assertStringNotContainsString(self::CHECKED, $check, $test_name);
    }

    public function test_dsp_btn_text(): void
    {
        $test_name = 'the text button links to the url';
        $html = new html_base();
        $btn_html = $html->dsp_btn_text(word_names::MATH, def::LINK_GITHUB);
        $this->assertStringContainsString(self::HREF_GITHUB, $btn_html, $test_name);
        $this->assertStringContainsString(word_names::MATH, $btn_html, $test_name);

        // a busy log writer only counts the warning, so that it needs no database (see log_msg)
        $test_name = 'the text button with a script url shows only the text';
        global $sys;
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $btn_html = $html->dsp_btn_text(word_names::MATH, self::URL_SCRIPT);
        $dropped = $sys->log_dropped;
        $this->assertStringNotContainsString(html_base::HREF, $btn_html, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_fieldset_disabled(): void
    {
        $test_name = 'the disabled fieldset shows the fields disabled';
        $html = new html_base();
        $fieldset = $html->fieldset_disabled(word_names::MATH);
        $this->assertStringContainsString(html_base::DISABLED, $fieldset, $test_name);
        $this->assertStringContainsString(word_names::MATH, $fieldset, $test_name);

        $test_name = 'the disabled fieldset without fields has no text';
        $fieldset = $html->fieldset_disabled('');
        $this->assertStringNotContainsString(word_names::MATH, $fieldset, $test_name);
    }

    /**
     * a translator that shows the message id, so that the test needs no translation file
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
