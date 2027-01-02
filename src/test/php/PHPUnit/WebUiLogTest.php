<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_log;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list;
use Zukunft\ZukunftCom\main\php\web\log\change_log_named;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;

final class WebUiLogTest extends TestCase
{
    // the id of the changed description field in the field cache of this test
    private const int FIELD_DESCRIPTION_ID = 2;
    // the code id of a changed field is the table id followed by the field name
    private const string FIELD_DESCRIPTION_CODE_ID = change_tables::WORD_ID . fields::FLD_DESCRIPTION;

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
        $this->set_type_cache();
        // a translator that keeps the table and the field name and shows the message id, so that no text depends on
        // a language
        $mtr = new class {
            public function text_db_table(string $tbl): string
            {
                return $tbl;
            }

            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }

            public function text_db_field(string $fld, string $lan = ''): string
            {
                return $fld;
            }
        };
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

    public function test_system_change_log(): void
    {
        $test_name = 'the recent changes of a word are shown';
        $msg = new user_message();
        $log = new ui_log();
        $chg_lst = new change_log_list();
        $chg_lst->add_obj($this->pi_description_change(), true);
        $log_html = $log->system_change_log($this->word(word_names::PI_ID), $chg_lst, $msg, [], true);
        $this->assertStringContainsString(word_names::PI_COM, $log_html, $test_name);

        $test_name = '... but not the changes of another word';
        $log_html = $log->system_change_log($this->word(word_names::MATH_ID), $chg_lst, $msg, [], true);
        $this->assertSame('', $log_html, $test_name);
    }

    /**
     * @param int $id the database id of the word
     * @return word the word with only the id, which is all the filter of the change log reads
     */
    private function word(int $id): word
    {
        $wrd = new word();
        $wrd->set_id($id);
        return $wrd;
    }

    /**
     * @return change_log_named the change that has added the description of the word Pi
     */
    private function pi_description_change(): change_log_named
    {
        $chg_ui = new change_log_named();
        $chg_ui->table_id = change_tables::WORD_ID;
        $chg_ui->field_id = self::FIELD_DESCRIPTION_ID;
        $chg_ui->row_id = word_names::PI_ID;
        $chg_ui->new_value = word_names::PI_COM;
        $chg_ui->change_time = new DateTime(test_const::DUMMY_DATETIME);
        return $chg_ui;
    }

    /**
     * fill the frontend cache with the change table and the change field of the word, which the backend system cache
     * repeats, because the filter of the change log reads the table ids from it
     */
    private function set_type_cache(): void
    {
        global $ui_sys;
        global $sys;
        $msg = new user_message(); // not reported: a helper, whose types the asserts of the change log read
        $typ_lst = new type_lists();
        $typ_lst->set_change_table_list([
            WebSmallFixture::type_json(change_tables::WORD_ID, change_tables::WORD, change_tables::WORD),
        ], $msg);
        $typ_lst->set_change_field_list([
            WebSmallFixture::type_json(
                self::FIELD_DESCRIPTION_ID, self::FIELD_DESCRIPTION_CODE_ID, fields::FLD_DESCRIPTION),
        ], $msg);
        // the change time is shown in the date format of the config
        $ui_sys = (object)['cfg' => new config(), 'typ_lst_cache' => $typ_lst];
        // a log entry would open the database, so it is only counted
        $sys = (object)['typ_lst' => $typ_lst, 'log_writing' => true, 'log_dropped' => 0];
    }
}
