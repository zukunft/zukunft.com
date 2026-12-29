<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;

final class MessageTest extends TestCase
{

    public function test_initial_state_and_status_monotonicity(): void
    {
        $msg = new Message();
        $this->assertTrue($msg->is_ok());
        $this->assertFalse($msg->is_error());
        $this->assertFalse($msg->is_hint());
        $this->assertSame(msg_id::OK, $msg->msg_status);

        $msg->set_warning();
        $this->assertSame(msg_id::WARNING, $msg->msg_status);
        $this->assertFalse($msg->is_ok());
        $this->assertFalse($msg->is_error());

        $msg->set_not_ok();
        $this->assertSame(msg_id::NOK, $msg->msg_status);
        $msg->set_warning();
        $this->assertSame(msg_id::NOK, $msg->msg_status);

        $msg->set_error();
        $this->assertSame(msg_id::ERROR, $msg->msg_status);
        $this->assertTrue($msg->is_error());
        $msg->set_not_ok();
        $msg->set_warning();
        $this->assertSame(msg_id::ERROR, $msg->msg_status);
    }

    public function test_add_deduplication_severity_upgrade_and_hint(): void
    {
        $msg = new Message();
        $msg->add(msg_id::RELOAD, ['a'], true);
        $this->assertTrue($msg->is_ok());
        $this->assertTrue($msg->is_hint());
        $this->assertCount(1, $msg->msg_var_lst);
        $this->assertSame(msg_id::INFO, $msg->msg_var_lst[0][2]);

        // adding the same message with worse severity upgrades in place without duplicating
        $msg->add_with_severity(msg_id::RELOAD, ['a'], msg_id::ERROR);
        $this->assertCount(1, $msg->msg_var_lst);
        $this->assertSame(msg_id::ERROR, $msg->msg_var_lst[0][2]);
        $this->assertTrue($msg->is_error());
        $this->assertFalse($msg->is_hint());

        // adding a milder severity afterwards keeps ERROR
        $msg->add(msg_id::RELOAD, ['a'], true);
        $this->assertCount(1, $msg->msg_var_lst);
        $this->assertSame(msg_id::ERROR, $msg->msg_var_lst[0][2]);

        $msg->reset();
        $this->assertTrue($msg->is_ok());
        $this->assertSame([], $msg->msg_var_lst);
        $this->assertSame([], $msg->msg_id_lst);
    }

    public function test_add_id_info_id_and_fallback_translation(): void
    {
        $msg = new Message();
        $msg->add_info_id(msg_id::RELOAD);
        $msg->add_info_id(msg_id::RELOAD);
        $this->assertTrue($msg->is_ok());
        $this->assertCount(1, $msg->msg_id_lst);
        $this->assertSame(msg_id::RELOAD->value, $msg->get_last_message_translated());

        $msg->add_id(msg_id::NOT_SIMILAR);
        $msg->add_id(msg_id::NOT_SIMILAR);
        $this->assertFalse($msg->is_ok());
        $this->assertSame(msg_id::NOK, $msg->msg_status);
        $this->assertCount(2, $msg->msg_id_lst);
        $this->assertSame(msg_id::NOT_SIMILAR->value, $msg->get_last_message_translated());
    }

    public function test_combine_status_and_merge(): void
    {
        $base = new Message();
        $info_only = new Message();
        $info_only->add(msg_id::RELOAD, ['x'], true);
        $base->combine_status($info_only);
        $this->assertTrue($base->is_ok());

        $err = new Message();
        $err->add_with_severity(msg_id::CONNECTION_MISSING, ['db'], msg_id::ERROR);
        $err->log_test_txt = 'expected error';

        $base->merge($err);
        $this->assertTrue($base->is_error());
        $this->assertCount(1, $base->msg_var_lst);
        $this->assertSame('expected error', $base->log_test_txt);

        // merging a healthy message keeps the existing error status
        $ok = new Message();
        $base->merge($ok);
        $this->assertTrue($base->is_error());
    }

}
