<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\helper\mail_sender;

final class UsersTest extends TestCase
{

    // the start of the sender and of the reply header of a mail
    private const string HEADER_FROM = 'From: ';
    private const string HEADER_REPLY_TO = 'Reply-To: ';

    public function test_is_system_name(): void
    {
        $test_name = 'the name of the system user is reserved';
        $is_sys = users::is_system_name(users::SYSTEM_NAME);
        $this->assertTrue($is_sys, $test_name);

        $test_name = 'the name of the visitor of the pod itself is reserved';
        $is_sys = users::is_system_name(users::LOCALHOST_NAME);
        $this->assertTrue($is_sys, $test_name);

        // a visitor must not get a system name by typing it in another case
        $test_name = 'the name of the system user in upper case is reserved';
        $name = strtoupper(users::SYSTEM_NAME);
        $is_sys = users::is_system_name($name);
        $this->assertTrue($is_sys, $test_name);

        $test_name = 'the name of a normal user is not reserved';
        $is_sys = users::is_system_name(users::TEST_SIGNUP_NAME);
        $this->assertFalse($is_sys, $test_name);
    }

    public function test_mail_header(): void
    {
        $test_name = 'the mail header names the admin as sender and for the reply';
        $hdr = users::mail_header();
        $from = self::HEADER_FROM . users::SYSTEM_ADMIN_EMAIL . mail_sender::CRLF;
        $this->assertStringStartsWith($from, $hdr, $test_name);
        $reply = self::HEADER_REPLY_TO . users::SYSTEM_ADMIN_EMAIL . mail_sender::CRLF;
        $this->assertStringContainsString($reply, $hdr, $test_name);

        // an empty line would end the header, so that the rest would be the text of the mail
        $test_name = 'the mail header has no empty line';
        $hdr = users::mail_header();
        $this->assertStringNotContainsString(mail_sender::CRLF . mail_sender::CRLF, $hdr, $test_name);
    }

}
