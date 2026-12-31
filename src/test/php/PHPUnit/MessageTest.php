<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class MessageTest extends TestCase
{

    // the position of the severity in an entry of msg_var_lst
    private const int SEVERITY_POS = 2;
    // the number of message ids after an info id and another id have been added
    private const int ID_CNT_INFO_AND_ID = 2;
    // the host that a missing connection names e.g. the database host of a docker setup
    private const string HOST_MISSING = 'db';
    // the text of an expected error in the test log
    private const string LOG_TEST_TXT = 'expected error';

    public function test_initial_state_and_status_monotonicity(): void
    {
        $test_name = 'a new message is ok without error and hint';
        $msg = new Message();
        $this->assertTrue($msg->is_ok(), $test_name);
        $this->assertFalse($msg->is_error(), $test_name);
        $this->assertFalse($msg->is_hint(), $test_name);
        $this->assertSame(msg_id::OK, $msg->msg_status, $test_name);

        $test_name = 'a warning is not ok but no error';
        $msg->set_warning();
        $this->assertSame(msg_id::WARNING, $msg->msg_status, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
        $this->assertFalse($msg->is_error(), $test_name);

        $test_name = 'not ok overwrites a warning';
        $msg->set_not_ok();
        $this->assertSame(msg_id::NOK, $msg->msg_status, $test_name);

        $test_name = 'a warning does not lower not ok';
        $msg->set_warning();
        $this->assertSame(msg_id::NOK, $msg->msg_status, $test_name);

        $test_name = 'an error overwrites not ok';
        $msg->set_error();
        $this->assertSame(msg_id::ERROR, $msg->msg_status, $test_name);
        $this->assertTrue($msg->is_error(), $test_name);

        $test_name = 'not ok and a warning do not lower an error';
        $msg->set_not_ok();
        $msg->set_warning();
        $this->assertSame(msg_id::ERROR, $msg->msg_status, $test_name);
    }

    public function test_add_deduplication_severity_upgrade_and_hint(): void
    {
        $test_name = 'an info message is ok and a hint';
        $msg = new Message();
        $msg->add(msg_id::RELOAD, [word_names::ZH], true);
        $this->assertTrue($msg->is_ok(), $test_name);
        $this->assertTrue($msg->is_hint(), $test_name);
        $this->assertCount(1, $msg->msg_var_lst, $test_name);
        $this->assertSame(msg_id::INFO, $msg->msg_var_lst[0][self::SEVERITY_POS], $test_name);

        // adding the same message with worse severity upgrades in place without duplicating
        $test_name = 'the same message with a worse severity is upgraded in place';
        $msg->add_with_severity(msg_id::RELOAD, [word_names::ZH], msg_id::ERROR);
        $this->assertCount(1, $msg->msg_var_lst, $test_name);
        $this->assertSame(msg_id::ERROR, $msg->msg_var_lst[0][self::SEVERITY_POS], $test_name);
        $this->assertTrue($msg->is_error(), $test_name);
        $this->assertFalse($msg->is_hint(), $test_name);

        // adding a milder severity afterwards keeps ERROR
        $test_name = 'the same message with a milder severity keeps the error';
        $msg->add(msg_id::RELOAD, [word_names::ZH], true);
        $this->assertCount(1, $msg->msg_var_lst, $test_name);
        $this->assertSame(msg_id::ERROR, $msg->msg_var_lst[0][self::SEVERITY_POS], $test_name);

        $test_name = 'a reset message is ok and empty';
        $msg->reset();
        $this->assertTrue($msg->is_ok(), $test_name);
        $this->assertSame([], $msg->msg_var_lst, $test_name);
        $this->assertSame([], $msg->msg_id_lst, $test_name);
    }

    public function test_add_id_info_id_and_fallback_translation(): void
    {
        $test_name = 'a repeated info id is added once, keeps the message ok and falls back to the id text';
        $msg = new Message();
        $msg->add_info_id(msg_id::RELOAD);
        $msg->add_info_id(msg_id::RELOAD);
        $this->assertTrue($msg->is_ok(), $test_name);
        $this->assertCount(1, $msg->msg_id_lst, $test_name);
        $this->assertSame(msg_id::RELOAD->value, $msg->get_last_message_translated(), $test_name);

        $test_name = 'a repeated id is added once, sets not ok and falls back to the id text';
        $msg->add_id(msg_id::NOT_SIMILAR);
        $msg->add_id(msg_id::NOT_SIMILAR);
        $this->assertFalse($msg->is_ok(), $test_name);
        $this->assertSame(msg_id::NOK, $msg->msg_status, $test_name);
        $this->assertCount(self::ID_CNT_INFO_AND_ID, $msg->msg_id_lst, $test_name);
        $this->assertSame(msg_id::NOT_SIMILAR->value, $msg->get_last_message_translated(), $test_name);
    }

    public function test_combine_status_and_merge(): void
    {
        $test_name = 'combining with an info message keeps the status ok';
        $base = new Message();
        $info_only = new Message();
        $info_only->add(msg_id::RELOAD, [word_names::ZH], true);
        $base->combine_status($info_only);
        $this->assertTrue($base->is_ok(), $test_name);

        $test_name = 'merging an error message adds the error and the test log text';
        $err = new Message();
        $err->add_with_severity(msg_id::CONNECTION_MISSING, [self::HOST_MISSING], msg_id::ERROR);
        $err->log_test_txt = self::LOG_TEST_TXT;
        $base->merge($err);
        $this->assertTrue($base->is_error(), $test_name);
        $this->assertCount(1, $base->msg_var_lst, $test_name);
        $this->assertSame(self::LOG_TEST_TXT, $base->log_test_txt, $test_name);

        // merging a healthy message keeps the existing error status
        $test_name = 'merging an ok message keeps the error';
        $ok = new Message();
        $base->merge($ok);
        $this->assertTrue($base->is_error(), $test_name);
    }

}
