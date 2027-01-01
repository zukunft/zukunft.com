<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\log\change_log_named;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;

final class WebChangeLogNamedTest extends TestCase
{
    // the row id of the table user_words in db_code_links/change_tables.csv, which has no const
    private const int TABLE_WORD_USR_ID = 28;
    // the id of the changed description field in the field cache of this test
    private const int FIELD_DESCRIPTION_ID = 2;
    // the code id of a changed field is the table id followed by the field name
    private const string FIELD_DESCRIPTION_CODE_ID = change_tables::WORD_ID . fields::FLD_DESCRIPTION;
    // the change texts with the message ids and the field names of the translator of this test
    private const string WHAT_DESCRIPTION_ADDED = msg_id::LOG_ADD->value . ' ' . fields::FLD_DESCRIPTION
        . ' "' . word_names::PI_COM . '"';
    private const string ENTRY_PI_ADDED = users::TEST_USER_NAME . ' ' . msg_id::LOG_ADD->value
        . ' "' . word_names::PI . '"';
    // a user-settable value with html and its change text, in which the value is escaped against stored xss
    private const string VALUE_HTML = '<b>' . word_names::PI . '</b>';
    private const string ENTRY_HTML_ADDED = msg_id::LOG_ADD->value . ' "&lt;b&gt;' . word_names::PI . '&lt;/b&gt;"';
    // the change text cut after the action and marked as cut
    private const string WHAT_CUT = msg_id::LOG_ADD->value . change_log_named::MORE_INDICATOR;
    // the fixed time of the test mode test_const::DUMMY_DATETIME in the default date format of the config
    private const string TIME_TEST_SHOWN = '26-12-2022 18:23';

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys, $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $ui_sys = (object)['cfg' => new config(), 'typ_lst_cache' => $this->change_type_cache()];
        // a translator that shows the message id, the field and the table, so that no text depends on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }

            public function text_db_field(string $fld, string $lan = ''): string
            {
                return $fld;
            }

            public function text_db_table(string $tbl, string $lan = ''): string
            {
                return $tbl;
            }
        };
    }

    protected function tearDown(): void
    {
        global $ui_sys, $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_object_type(): void
    {
        $test_name = 'a change of the user sandbox has the type of the standard object';
        $chg_ui = new change_log_named();
        $chg_ui->table_id = self::TABLE_WORD_USR_ID;
        $obj_typ = $chg_ui->object_type();
        $this->assertSame(change_tables::WORD, $obj_typ, $test_name);

        $test_name = 'a change without table has no object type';
        $chg_ui = new change_log_named();
        $obj_typ = $chg_ui->object_type();
        $this->assertSame('', $obj_typ, $test_name);
    }

    public function test_what(): void
    {
        $test_name = 'the change text names the action, the field and the new value';
        $chg_ui = $this->description_change();
        $what = $chg_ui->what(0);
        $this->assertSame(self::WHAT_DESCRIPTION_ADDED, $what, $test_name);

        $test_name = 'a change text longer than the limit is cut and marked';
        $max_chars = mb_strlen(msg_id::LOG_ADD->value);
        $what = $chg_ui->what($max_chars);
        $this->assertSame(msg_id::LOG_ADD->value . change_log_named::MORE_INDICATOR, $what, $test_name);
    }

    public function test_entry(): void
    {
        $test_name = 'the change entry names the user, the action and the new value';
        $msg = new user_message();
        $chg_ui = new change_log_named();
        $chg_ui->table_id = change_tables::WORD_ID;
        $chg_ui->usr = WebUserFixture::ip_only($msg);
        $chg_ui->new_value = word_names::PI;
        $txt = $chg_ui->entry();
        $this->assertSame(self::ENTRY_PI_ADDED, $txt, $test_name);

        $test_name = 'the html of a changed value is escaped in the change entry';
        $chg_ui = new change_log_named();
        $chg_ui->table_id = change_tables::WORD_ID;
        $chg_ui->new_value = self::VALUE_HTML;
        $txt = $chg_ui->entry();
        $this->assertSame(self::ENTRY_HTML_ADDED, $txt, $test_name);
    }

    public function test_field(): void
    {
        $test_name = 'the changed field is the field code id without the table id of the change';
        $chg_ui = $this->description_change();
        $fld = $chg_ui->field();
        $this->assertSame(fields::FLD_DESCRIPTION, $fld, $test_name);

        $test_name = 'a change without field has no changed field';
        $chg_ui = new change_log_named();
        $chg_ui->table_id = change_tables::WORD_ID;
        $fld = $chg_ui->field();
        $this->assertSame('', $fld, $test_name);
    }

    public function test_field_name(): void
    {
        $test_name = 'the field name is the translated name of the changed field';
        $chg_ui = $this->description_change();
        $fld_name = $chg_ui->field_name();
        $this->assertSame(fields::FLD_DESCRIPTION, $fld_name, $test_name);

        $test_name = 'a change without field has no field name';
        $chg_ui = new change_log_named();
        $chg_ui->table_id = change_tables::WORD_ID;
        $fld_name = $chg_ui->field_name();
        $this->assertSame('', $fld_name, $test_name);
    }

    public function test_tr(): void
    {
        $test_name = 'the row shows the new value of the change';
        $chg_ui = $this->description_change();
        $row = $chg_ui->tr();
        $this->assertStringContainsString(word_names::PI_COM, $row, $test_name);

        $test_name = 'the html of a changed value is escaped in the row';
        $chg_ui->new_value = self::VALUE_HTML;
        $row = $chg_ui->tr();
        $this->assertStringNotContainsString(self::VALUE_HTML, $row, $test_name);
    }

    public function test_tr_when_who_what(): void
    {
        $test_name = 'the what column shows the change';
        $chg_ui = $this->description_change();
        $row = $chg_ui->tr_when_who_what(0);
        $this->assertStringContainsString(self::WHAT_DESCRIPTION_ADDED, $row, $test_name);

        $test_name = 'a what column shorter than the change marks the cut';
        $max_chars = mb_strlen(msg_id::LOG_ADD->value);
        $row = $chg_ui->tr_when_who_what($max_chars);
        $this->assertStringContainsString(self::WHAT_CUT, $row, $test_name);
    }

    public function test_dsp(): void
    {
        $test_name = 'in test mode the change shows the fixed test time';
        $chg_ui = $this->description_change();
        $chg_ui->change_time = new DateTime();
        $txt = $chg_ui->dsp(true);
        $this->assertStringStartsWith(self::TIME_TEST_SHOWN, $txt, $test_name);

        $test_name = 'without test mode the change shows its own time';
        $txt = $chg_ui->dsp();
        $this->assertStringStartsNotWith(self::TIME_TEST_SHOWN, $txt, $test_name);
    }

    /**
     * @return change_log_named the change that has added the description of a word
     */
    private function description_change(): change_log_named
    {
        $chg_ui = new change_log_named();
        $chg_ui->table_id = change_tables::WORD_ID;
        $chg_ui->field_id = self::FIELD_DESCRIPTION_ID;
        $chg_ui->new_value = word_names::PI_COM;
        $chg_ui->change_time = new DateTime(test_const::DUMMY_DATETIME);
        return $chg_ui;
    }

    /**
     * @return type_lists the type cache with the word tables and the description field
     */
    private function change_type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose names the asserts of the change texts read
        $typ_lst = new type_lists();
        $typ_lst->set_change_table_list([
            WebSmallFixture::type_json(change_tables::WORD_ID, change_tables::WORD, change_tables::WORD),
            WebSmallFixture::type_json(self::TABLE_WORD_USR_ID, change_tables::WORD_USR, change_tables::WORD_USR),
        ], $msg);
        $typ_lst->set_change_field_list([
            WebSmallFixture::type_json(
                self::FIELD_DESCRIPTION_ID, self::FIELD_DESCRIPTION_CODE_ID, fields::FLD_DESCRIPTION),
        ], $msg);
        return $typ_lst;
    }
}
