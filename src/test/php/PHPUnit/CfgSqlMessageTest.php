<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSqlMessageTest extends TestCase
{
    // an info that a sql statement adds to explain its result
    private const string INFO_INSERTED = 'the row has been inserted';
    // a second info of the same statement
    private const string INFO_UPDATED = 'the row has been updated';
    // the two infos as all_info_text joins them
    private const string INFO_BOTH = self::INFO_INSERTED . ', ' . self::INFO_UPDATED;
    // a text that reports a failed statement
    private const string TEXT_PROBLEM = 'the row cannot be inserted';
    // a warning that does not stop the statement
    private const string TEXT_WARNING = 'the row has been inserted without description';
    // the type of a group of messages e.g. the phrases that are missing
    private const string TYPE_MISSING = 'missing phrase';
    // the typed message with the zurich entry as all_message_text shows it
    private const string TYPE_TEXT = self::TYPE_MISSING . ': ' . word_names::ZH . '; ';
    // the url that traces the progress of a process
    private const string URL_PROGRESS = '/api/job/';
    // a checksum of an import e.g. the number of the expected rows
    private const int CHECKSUM_ROWS = 5;
    // the checksum of two merged messages with CHECKSUM_ROWS each
    private const int CHECKSUM_TWICE = 10;
    // a position after the only message text
    private const int POS_AFTER_LAST = 2;

    // the system object of the request, which a test replaces by one with a busy log writer
    private mixed $sys_before = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_before = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_before;
    }

    public function test_set_ok(): void
    {
        $test_name = 'set ok clears a not ok status';
        $sql_msg = new sql_message();
        $sql_msg->set_not_ok();
        $sql_msg->set_ok();
        $is_ok = $sql_msg->is_ok();
        $this->assertTrue($is_ok, $test_name);

        $test_name = 'set ok keeps the reported text';
        $sql_msg = new sql_message();
        $sql_msg->add_message_text(self::TEXT_PROBLEM);
        $sql_msg->set_ok();
        $txt = $sql_msg->get_last_message();
        $this->assertSame(self::TEXT_PROBLEM, $txt, $test_name);
    }

    public function test_add_info_text(): void
    {
        $test_name = 'a repeated info is shown once and keeps the message ok';
        $sql_msg = new sql_message();
        $sql_msg->add_info_text(self::INFO_INSERTED);
        $sql_msg->add_info_text(self::INFO_UPDATED);
        $sql_msg->add_info_text(self::INFO_INSERTED);
        $txt = $sql_msg->all_info_text();
        $is_ok = $sql_msg->is_ok();
        $this->assertSame(self::INFO_BOTH, $txt, $test_name);
        $this->assertTrue($is_ok, $test_name);

        $test_name = 'an empty info is not added';
        $sql_msg = new sql_message();
        $sql_msg->add_info_text('');
        $txt = $sql_msg->all_info_text();
        $this->assertSame('', $txt, $test_name);
    }

    public function test_add_type_message(): void
    {
        $test_name = 'a repeated typed message is shown once in its group and sets not ok';
        $sql_msg = new sql_message();
        $sql_msg->add_type_message(word_names::ZH, self::TYPE_MISSING);
        $sql_msg->add_type_message(word_names::ZH, self::TYPE_MISSING);
        $txt = $sql_msg->all_message_text();
        $is_ok = $sql_msg->is_ok();
        $this->assertSame(self::TYPE_TEXT, $txt, $test_name);
        $this->assertFalse($is_ok, $test_name);

        $test_name = 'an empty typed message is not added and keeps the message ok';
        $sql_msg = new sql_message();
        $sql_msg->add_type_message('', self::TYPE_MISSING);
        $has_msg = $sql_msg->has_msg();
        $is_ok = $sql_msg->is_ok();
        $this->assertFalse($has_msg, $test_name);
        $this->assertTrue($is_ok, $test_name);
    }

    public function test_add_warning_text(): void
    {
        $test_name = 'a warning text sets the warning status';
        $sql_msg = new sql_message();
        $sql_msg->add_warning_text(self::TEXT_WARNING);
        $txt = $sql_msg->get_last_message();
        $sts = $sql_msg->msg_status;
        $this->assertSame(self::TEXT_WARNING, $txt, $test_name);
        $this->assertSame(msg_id::WARNING, $sts, $test_name);

        $test_name = 'a warning text does not lower a not ok status';
        $sql_msg = new sql_message();
        $sql_msg->set_not_ok();
        $sql_msg->add_warning_text(self::TEXT_WARNING);
        $sts = $sql_msg->msg_status;
        $this->assertSame(msg_id::NOK, $sts, $test_name);

        $test_name = 'an empty warning text is not added and keeps the message ok';
        $sql_msg = new sql_message();
        $sql_msg->add_warning_text('');
        $has_msg = $sql_msg->has_msg();
        $sts = $sql_msg->msg_status;
        $this->assertFalse($has_msg, $test_name);
        $this->assertSame(msg_id::OK, $sts, $test_name);
    }

    public function test_added_depending(): void
    {
        $test_name = 'a new message has added no depending object';
        $sql_msg = new sql_message();
        $added = $sql_msg->added_depending();
        $this->assertFalse($added, $test_name);

        $test_name = 'set added depending marks the message';
        $sql_msg = new sql_message();
        $sql_msg->set_added_depending();
        $added = $sql_msg->added_depending();
        $this->assertTrue($added, $test_name);

        $test_name = 'unset added depending removes the mark';
        $sql_msg = new sql_message();
        $sql_msg->set_added_depending();
        $sql_msg->unset_added_depending();
        $added = $sql_msg->added_depending();
        $this->assertFalse($added, $test_name);

        $test_name = 'the mark of a merged message is added again after unset';
        $sql_msg = new sql_message();
        $msg_sql = new sql_message();
        $sql_msg->unset_added_depending();
        $msg_sql->set_added_depending();
        $sql_msg->merge($msg_sql);
        $added = $sql_msg->added_depending();
        $this->assertTrue($added, $test_name);
    }

    public function test_row_id(): void
    {
        $test_name = 'a message with a row id has a row';
        $sql_msg = new sql_message();
        $sql_msg->set_db_row_id(word_names::PI_ID);
        $row_id = $sql_msg->get_row_id();
        $has_row = $sql_msg->has_row();
        $this->assertSame(word_names::PI_ID, $row_id, $test_name);
        $this->assertTrue($has_row, $test_name);

        $test_name = 'a message with the row id zero has no row';
        $sql_msg = new sql_message();
        $sql_msg->set_db_row_id(0);
        $row_id = $sql_msg->get_row_id();
        $has_row = $sql_msg->has_row();
        $this->assertSame(0, $row_id, $test_name);
        $this->assertFalse($has_row, $test_name);

        $test_name = 'a message with an empty text id has no row';
        $sql_msg = new sql_message();
        $sql_msg->set_db_row_id('');
        $has_row = $sql_msg->has_row();
        $this->assertFalse($has_row, $test_name);
    }

    public function test_add_list_name_id(): void
    {
        $test_name = 'the row id of an added row is listed by its name';
        $sql_msg = new sql_message();
        $msg_sql = new sql_message();
        $msg_sql->set_db_row_id(word_names::PI_ID);
        $sql_msg->add_list_name_id($msg_sql, word_names::PI);
        $id_lst = $sql_msg->db_row_id_lst();
        $this->assertSame([word_names::PI => word_names::PI_ID], $id_lst, $test_name);

        $test_name = 'a row id without name is not listed';
        $sql_msg = new sql_message();
        $msg_sql = new sql_message();
        $msg_sql->set_db_row_id(word_names::PI_ID);
        $sql_msg->add_list_name_id($msg_sql);
        $id_lst = $sql_msg->db_row_id_lst();
        $this->assertSame([], $id_lst, $test_name);

        $test_name = 'a message without row id adds nothing to the list';
        $sql_msg = new sql_message();
        $msg_sql = new sql_message();
        $sql_msg->add_list_name_id($msg_sql, word_names::PI);
        $id_lst = $sql_msg->db_row_id_lst();
        $this->assertSame([], $id_lst, $test_name);
    }

    public function test_url(): void
    {
        $test_name = 'the url traces the progress';
        $sql_msg = new sql_message();
        $sql_msg->set_url(self::URL_PROGRESS);
        $url = $sql_msg->url();
        $this->assertSame(self::URL_PROGRESS, $url, $test_name);

        $test_name = 'an empty url replaces the trace url';
        $sql_msg = new sql_message();
        $sql_msg->set_url(self::URL_PROGRESS);
        $sql_msg->set_url('');
        $url = $sql_msg->url();
        $this->assertSame('', $url, $test_name);
    }

    public function test_checksum(): void
    {
        $test_name = 'the checksum is kept for the import validation';
        $sql_msg = new sql_message();
        $sql_msg->set_checksum(self::CHECKSUM_ROWS);
        $chk = $sql_msg->checksum();
        $this->assertSame(self::CHECKSUM_ROWS, $chk, $test_name);

        $test_name = 'a new message has no checksum';
        $sql_msg = new sql_message();
        $chk = $sql_msg->checksum();
        $this->assertNull($chk, $test_name);

        $test_name = 'the checksums of a merge are summed';
        $sql_msg = new sql_message();
        $msg_sql = new sql_message();
        $sql_msg->set_checksum(self::CHECKSUM_ROWS);
        $msg_sql->set_checksum(self::CHECKSUM_ROWS);
        $sql_msg->merge($msg_sql);
        $chk = $sql_msg->checksum();
        $this->assertSame(self::CHECKSUM_TWICE, $chk, $test_name);

        $test_name = 'a merge without checksum keeps the checksum';
        $sql_msg = new sql_message();
        $msg_sql = new sql_message();
        $sql_msg->set_checksum(self::CHECKSUM_ROWS);
        $sql_msg->merge($msg_sql);
        $chk = $sql_msg->checksum();
        $this->assertSame(self::CHECKSUM_ROWS, $chk, $test_name);
    }

    public function test_add_message_text_and_get_message(): void
    {
        $test_name = 'a repeated message text is found once at the first position and sets not ok';
        $sql_msg = new sql_message();
        $sql_msg->add_message_text(self::TEXT_PROBLEM);
        $sql_msg->add_message_text(self::TEXT_PROBLEM);
        $txt = $sql_msg->get_message(1);
        $txt_after = $sql_msg->get_message(self::POS_AFTER_LAST);
        $is_ok = $sql_msg->is_ok();
        $this->assertSame(self::TEXT_PROBLEM, $txt, $test_name);
        $this->assertSame('', $txt_after, $test_name);
        $this->assertFalse($is_ok, $test_name);

        $test_name = 'an empty message text is not added and keeps the message ok';
        $sql_msg = new sql_message();
        $sql_msg->add_message_text('');
        $txt = $sql_msg->get_message(1);
        $has_msg = $sql_msg->has_msg();
        $is_ok = $sql_msg->is_ok();
        $this->assertSame('', $txt, $test_name);
        $this->assertFalse($has_msg, $test_name);
        $this->assertTrue($is_ok, $test_name);

        $test_name = 'a message with a text has a message';
        $sql_msg = new sql_message();
        $sql_msg->add_message_text(self::TEXT_PROBLEM);
        $has_msg = $sql_msg->has_msg();
        $this->assertTrue($has_msg, $test_name);
    }

    public function test_merge(): void
    {
        $test_name = 'a merge adds the info, the text and the row ids';
        $sql_msg = new sql_message();
        $msg_sql = new sql_message();
        $msg_sql->set_db_row_id(word_names::PI_ID);
        $msg_sql->add_info_text(self::INFO_INSERTED);
        $msg_sql->add_message_text(self::TEXT_PROBLEM);
        $msg_sql->add_list_name_id($msg_sql, word_names::PI);
        $sql_msg->merge($msg_sql);
        $info = $sql_msg->all_info_text();
        $txt = $sql_msg->get_last_message();
        $id_lst = $sql_msg->db_row_id_lst();
        $is_ok = $sql_msg->is_ok();
        $this->assertSame(self::INFO_INSERTED, $info, $test_name);
        $this->assertSame(self::TEXT_PROBLEM, $txt, $test_name);
        $this->assertSame([word_names::PI => word_names::PI_ID], $id_lst, $test_name);
        $this->assertFalse($is_ok, $test_name);

        $test_name = 'a merge of an empty message adds nothing and keeps the message ok';
        $sql_msg = new sql_message();
        $msg_sql = new sql_message();
        $sql_msg->merge($msg_sql);
        $has_msg = $sql_msg->has_msg();
        $is_ok = $sql_msg->is_ok();
        $this->assertFalse($has_msg, $test_name);
        $this->assertTrue($is_ok, $test_name);
    }

    public function test_add_warning_with_vars(): void
    {
        // a busy log writer only counts the warning, so that the warning needs no database (see log_msg)
        $test_name = 'a warning with vars keeps the message ok and is written to the log';
        global $sys;
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $sql_msg = new sql_message();
        $sql_msg->add_warning_with_vars(msg_id::IMPORT_SUMMARY, [msg_id::VAR_SUMMARY => word_names::ZH]);
        $is_ok = $sql_msg->is_ok();
        $log_cnt = $sys->log_dropped;
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame(1, $log_cnt, $test_name);

        $test_name = 'a warning without message id adds nothing';
        $sql_msg = new sql_message();
        $sql_msg->add_warning_with_vars(null, []);
        $var_lst = $sql_msg->msg_var_lst;
        $is_ok = $sql_msg->is_ok();
        $this->assertSame([], $var_lst, $test_name);
        $this->assertTrue($is_ok, $test_name);
    }

    public function test_api_array(): void
    {
        $test_name = 'the api array has the message ids and the status';
        $sql_msg = new sql_message();
        $msg = new user_message();
        $sql_msg->add_id(msg_id::NOT_SIMILAR);
        $api_json = $sql_msg->api_array([], $msg);
        $id_lst = $api_json[json_fields::USER_MESSAGES];
        $sts = $api_json[json_fields::USER_MESSAGES_STATUS];
        $is_ok = $msg->is_ok();
        $this->assertSame([msg_id::NOT_SIMILAR], $id_lst, $test_name);
        $this->assertSame(msg_id::NOK, $sts, $test_name);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();

        $test_name = 'the api array of a message without user has no user';
        $sql_msg = new sql_message();
        $msg = new user_message();
        $api_json = $sql_msg->api_array([], $msg);
        $is_ok = $msg->is_ok();
        $this->assertArrayNotHasKey(json_fields::USER, $api_json, $test_name);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();
    }

}
