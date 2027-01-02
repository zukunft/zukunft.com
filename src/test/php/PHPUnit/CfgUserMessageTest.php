<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgUserMessageTest extends TestCase
{
    // an info that a process adds to explain its result
    private const string INFO_SAVED = 'the word has been saved';
    // a second info of the same process
    private const string INFO_LINKED = 'the triple has been linked';
    // the two infos as all_info_text joins them
    private const string INFO_BOTH = self::INFO_SAVED . ', ' . self::INFO_LINKED;
    // a text that reports a problem to the user
    private const string TEXT_PROBLEM = 'the word cannot be saved';
    // a warning that does not stop the process
    private const string TEXT_WARNING = 'the description is longer than expected';
    // the type of a group of messages e.g. the phrases that are missing
    private const string TYPE_MISSING = 'missing phrase';
    // the typed message with the zurich entry as all_message_text shows it
    private const string TYPE_TEXT = self::TYPE_MISSING . ': ' . word_names::ZH . '; ';
    // the url that traces the progress of a process
    private const string URL_PROGRESS = '/api/job/';
    // a checksum of an import e.g. the number of the expected values
    private const int CHECKSUM_VALUES = 7;
    // the checksum of two merged messages with CHECKSUM_VALUES each
    private const int CHECKSUM_TWICE = 14;
    // a position after the only message text
    private const int POS_AFTER_LAST = 2;

    public function test_set_ok(): void
    {
        $test_name = 'set ok clears a not ok status';
        $msg = new user_message();
        $msg->set_not_ok();
        $msg->set_ok();
        $is_ok = $msg->is_ok();
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();

        $test_name = 'set ok keeps the reported text';
        $msg = new user_message();
        $msg->add_message_text(self::TEXT_PROBLEM);
        $msg->set_ok();
        $txt = $msg->get_last_message();
        $this->assertSame(self::TEXT_PROBLEM, $txt, $test_name);
        $msg->reset();
    }

    public function test_add_info_text(): void
    {
        $test_name = 'a repeated info is shown once and keeps the message ok';
        $msg = new user_message();
        $msg->add_info_text(self::INFO_SAVED);
        $msg->add_info_text(self::INFO_LINKED);
        $msg->add_info_text(self::INFO_SAVED);
        $txt = $msg->all_info_text();
        $is_ok = $msg->is_ok();
        $this->assertSame(self::INFO_BOTH, $txt, $test_name);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();

        $test_name = 'an empty info is not added';
        $msg = new user_message();
        $msg->add_info_text('');
        $txt = $msg->all_info_text();
        $this->assertSame('', $txt, $test_name);
        $msg->reset();
    }

    public function test_add_type_message(): void
    {
        $test_name = 'a repeated typed message is shown once in its group and sets not ok';
        $msg = new user_message();
        $msg->add_type_message(word_names::ZH, self::TYPE_MISSING);
        $msg->add_type_message(word_names::ZH, self::TYPE_MISSING);
        $txt = $msg->all_message_text();
        $is_ok = $msg->is_ok();
        $this->assertSame(self::TYPE_TEXT, $txt, $test_name);
        $this->assertFalse($is_ok, $test_name);
        $msg->reset();

        $test_name = 'an empty typed message is not added and keeps the message ok';
        $msg = new user_message();
        $msg->add_type_message('', self::TYPE_MISSING);
        $has_msg = $msg->has_msg();
        $is_ok = $msg->is_ok();
        $this->assertFalse($has_msg, $test_name);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();
    }

    public function test_add_warning_text(): void
    {
        $test_name = 'a warning text sets the warning status';
        $msg = new user_message();
        $msg->add_warning_text(self::TEXT_WARNING);
        $txt = $msg->get_last_message();
        $sts = $msg->msg_status;
        $this->assertSame(self::TEXT_WARNING, $txt, $test_name);
        $this->assertSame(msg_id::WARNING, $sts, $test_name);
        $msg->reset();

        $test_name = 'a warning text does not lower a not ok status';
        $msg = new user_message();
        $msg->set_not_ok();
        $msg->add_warning_text(self::TEXT_WARNING);
        $sts = $msg->msg_status;
        $this->assertSame(msg_id::NOK, $sts, $test_name);
        $msg->reset();

        $test_name = 'an empty warning text is not added and keeps the message ok';
        $msg = new user_message();
        $msg->add_warning_text('');
        $has_msg = $msg->has_msg();
        $sts = $msg->msg_status;
        $this->assertFalse($has_msg, $test_name);
        $this->assertSame(msg_id::OK, $sts, $test_name);
        $msg->reset();
    }

    public function test_added_depending(): void
    {
        $test_name = 'a new message has added no depending object';
        $msg = new user_message();
        $added = $msg->added_depending();
        $this->assertFalse($added, $test_name);
        $msg->reset();

        $test_name = 'set added depending marks the message';
        $msg = new user_message();
        $msg->set_added_depending();
        $added = $msg->added_depending();
        $this->assertTrue($added, $test_name);
        $msg->reset();

        $test_name = 'unset added depending removes the mark';
        $msg = new user_message();
        $msg->set_added_depending();
        $msg->unset_added_depending();
        $added = $msg->added_depending();
        $this->assertFalse($added, $test_name);
        $msg->reset();

        $test_name = 'the mark of a merged message is added again after unset';
        $msg = new user_message();
        $add_msg = new user_message();
        $msg->unset_added_depending();
        $add_msg->set_added_depending();
        $msg->merge($add_msg);
        $added = $msg->added_depending();
        $this->assertTrue($added, $test_name);
        $msg->reset();
    }

    public function test_row_id(): void
    {
        $test_name = 'a message with a row id has a row';
        $msg = new user_message();
        $msg->set_db_row_id(word_names::PI_ID);
        $row_id = $msg->get_row_id();
        $has_row = $msg->has_row();
        $this->assertSame(word_names::PI_ID, $row_id, $test_name);
        $this->assertTrue($has_row, $test_name);
        $msg->reset();

        $test_name = 'a message with the row id zero has no row';
        $msg = new user_message();
        $msg->set_db_row_id(0);
        $row_id = $msg->get_row_id();
        $has_row = $msg->has_row();
        $this->assertSame(0, $row_id, $test_name);
        $this->assertFalse($has_row, $test_name);
        $msg->reset();

        $test_name = 'a message with an empty text id has no row';
        $msg = new user_message();
        $msg->set_db_row_id('');
        $has_row = $msg->has_row();
        $this->assertFalse($has_row, $test_name);
        $msg->reset();
    }

    public function test_add_list_name_id(): void
    {
        $test_name = 'the row id of an added object is listed by its name';
        $msg = new user_message();
        $row_msg = new user_message();
        $row_msg->set_db_row_id(word_names::PI_ID);
        $msg->add_list_name_id($row_msg, word_names::PI);
        $id_lst = $msg->db_row_id_lst();
        $this->assertSame([word_names::PI => word_names::PI_ID], $id_lst, $test_name);
        $msg->reset();

        $test_name = 'a row id without name is not listed';
        $msg = new user_message();
        $row_msg = new user_message();
        $row_msg->set_db_row_id(word_names::PI_ID);
        $msg->add_list_name_id($row_msg);
        $id_lst = $msg->db_row_id_lst();
        $this->assertSame([], $id_lst, $test_name);
        $msg->reset();

        $test_name = 'a message without row id adds nothing to the list';
        $msg = new user_message();
        $row_msg = new user_message();
        $msg->add_list_name_id($row_msg, word_names::PI);
        $id_lst = $msg->db_row_id_lst();
        $this->assertSame([], $id_lst, $test_name);
        $msg->reset();
    }

    public function test_url(): void
    {
        $test_name = 'the url traces the progress';
        $msg = new user_message();
        $msg->set_url(self::URL_PROGRESS);
        $url = $msg->url();
        $this->assertSame(self::URL_PROGRESS, $url, $test_name);
        $msg->reset();

        $test_name = 'an empty url replaces the trace url';
        $msg = new user_message();
        $msg->set_url(self::URL_PROGRESS);
        $msg->set_url('');
        $url = $msg->url();
        $this->assertSame('', $url, $test_name);
        $msg->reset();
    }

    public function test_checksum(): void
    {
        $test_name = 'the checksum is kept for the import validation';
        $msg = new user_message();
        $msg->set_checksum(self::CHECKSUM_VALUES);
        $chk = $msg->checksum();
        $this->assertSame(self::CHECKSUM_VALUES, $chk, $test_name);
        $msg->reset();

        $test_name = 'a new message has no checksum';
        $msg = new user_message();
        $chk = $msg->checksum();
        $this->assertNull($chk, $test_name);
        $msg->reset();

        $test_name = 'the checksums of a merge are summed';
        $msg = new user_message();
        $add_msg = new user_message();
        $msg->set_checksum(self::CHECKSUM_VALUES);
        $add_msg->set_checksum(self::CHECKSUM_VALUES);
        $msg->merge($add_msg);
        $chk = $msg->checksum();
        $this->assertSame(self::CHECKSUM_TWICE, $chk, $test_name);
        $msg->reset();

        $test_name = 'a merge without checksum keeps the checksum';
        $msg = new user_message();
        $add_msg = new user_message();
        $msg->set_checksum(self::CHECKSUM_VALUES);
        $msg->merge($add_msg);
        $chk = $msg->checksum();
        $this->assertSame(self::CHECKSUM_VALUES, $chk, $test_name);
        $msg->reset();
    }

    public function test_add_message_text(): void
    {
        $test_name = 'a repeated message text is shown once and sets not ok';
        $msg = new user_message();
        $msg->add_message_text(self::TEXT_PROBLEM);
        $msg->add_message_text(self::TEXT_PROBLEM);
        $txt_lst = $msg->get_all_messages();
        $is_ok = $msg->is_ok();
        $this->assertSame([self::TEXT_PROBLEM], $txt_lst, $test_name);
        $this->assertFalse($is_ok, $test_name);
        $msg->reset();

        $test_name = 'an empty message text is not added and keeps the message ok';
        $msg = new user_message();
        $msg->add_message_text('');
        $txt_lst = $msg->get_all_messages();
        $is_ok = $msg->is_ok();
        $this->assertSame([], $txt_lst, $test_name);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();
    }

    public function test_get_message_and_has_msg(): void
    {
        $test_name = 'the first message text is found by its position';
        $msg = new user_message();
        $msg->add_message_text(self::TEXT_PROBLEM);
        $txt = $msg->get_message(1);
        $has_msg = $msg->has_msg();
        $this->assertSame(self::TEXT_PROBLEM, $txt, $test_name);
        $this->assertTrue($has_msg, $test_name);
        $msg->reset();

        $test_name = 'a position after the last message text has no text';
        $msg = new user_message();
        $msg->add_message_text(self::TEXT_PROBLEM);
        $txt = $msg->get_message(self::POS_AFTER_LAST);
        $this->assertSame('', $txt, $test_name);
        $msg->reset();

        $test_name = 'a new message has no message';
        $msg = new user_message();
        $has_msg = $msg->has_msg();
        $this->assertFalse($has_msg, $test_name);
        $msg->reset();
    }

    public function test_merge(): void
    {
        $test_name = 'a merge adds the info, the text and the row ids';
        $msg = new user_message();
        $add_msg = new user_message();
        $row_msg = new user_message();
        $row_msg->set_db_row_id(word_names::PI_ID);
        $add_msg->add_info_text(self::INFO_SAVED);
        $add_msg->add_message_text(self::TEXT_PROBLEM);
        $add_msg->add_list_name_id($row_msg, word_names::PI);
        $msg->merge($add_msg);
        $info = $msg->all_info_text();
        $txt = $msg->get_last_message();
        $id_lst = $msg->db_row_id_lst();
        $is_ok = $msg->is_ok();
        $this->assertSame(self::INFO_SAVED, $info, $test_name);
        $this->assertSame(self::TEXT_PROBLEM, $txt, $test_name);
        $this->assertSame([word_names::PI => word_names::PI_ID], $id_lst, $test_name);
        $this->assertFalse($is_ok, $test_name);
        $msg->reset();

        $test_name = 'a merge of an empty message adds nothing and keeps the message ok';
        $msg = new user_message();
        $add_msg = new user_message();
        $msg->merge($add_msg);
        $has_msg = $msg->has_msg();
        $is_ok = $msg->is_ok();
        $this->assertFalse($has_msg, $test_name);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();
    }

    public function test_add_warning_with_vars(): void
    {
        // the test only flag keeps the log text in the message instead of writing it to the system log
        $test_name = 'a warning with vars keeps the message ok and the text for the log';
        $msg = new user_message();
        $msg->log_test_only = true;
        $msg->add_warning_with_vars(msg_id::IMPORT_SUMMARY, [msg_id::VAR_SUMMARY => word_names::ZH]);
        $is_ok = $msg->is_ok();
        $log_txt = $msg->log_test_txt;
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame(word_names::ZH, $log_txt, $test_name);
        $msg->reset();

        $test_name = 'a warning without message id adds nothing';
        $msg = new user_message();
        $msg->log_test_only = true;
        $msg->add_warning_with_vars(null, []);
        $var_lst = $msg->msg_var_lst;
        $log_txt = $msg->log_test_txt;
        $this->assertSame([], $var_lst, $test_name);
        $this->assertSame('', $log_txt, $test_name);
        $msg->reset();
    }

    public function test_api_array(): void
    {
        $test_name = 'the api array has the message ids and the status';
        $msg = new user_message();
        $msg->add_id(msg_id::NOT_SIMILAR);
        $api_json = $msg->api_array($msg);
        $id_lst = $api_json[json_fields::USER_MESSAGES];
        $sts = $api_json[json_fields::USER_MESSAGES_STATUS];
        $this->assertSame([msg_id::NOT_SIMILAR], $id_lst, $test_name);
        $this->assertSame(msg_id::NOK, $sts, $test_name);
        $msg->reset();

        $test_name = 'the api array of a message without user has no user';
        $msg = new user_message();
        $api_json = $msg->api_array($msg);
        $this->assertArrayNotHasKey(json_fields::USER, $api_json, $test_name);
        $msg->reset();
    }

}
