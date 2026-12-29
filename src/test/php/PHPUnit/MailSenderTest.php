<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\helper\mail_sender;

final class MailSenderTest extends TestCase
{

    public function test_header_safe_positive_and_negative(): void
    {
        $this->assertTrue(mail_sender::header_safe('user@example.org'));
        $this->assertTrue(mail_sender::header_safe('Welcome to zukunft.com'));
        $this->assertFalse(mail_sender::header_safe("user@example.org\r\nBcc: evil@example.org"));
        $this->assertFalse(mail_sender::header_safe("Subject\nInjected: header"));
    }

    public function test_smtp_url_selects_scheme_by_port(): void
    {
        $this->assertSame('smtps://smtp.example.org:465', mail_sender::smtp_url('smtp.example.org', 465));
        $this->assertSame('smtp://smtp.example.org:587', mail_sender::smtp_url('smtp.example.org', 587));
    }

    public function test_smtp_message_uses_crlf_headers_and_body(): void
    {
        $raw = mail_sender::smtp_message('from@example.org', 'to@example.org', 'Hello', "line1\nline2");
        $this->assertStringContainsString("From: from@example.org\r\n", $raw);
        $this->assertStringContainsString("To: to@example.org\r\n", $raw);
        $this->assertStringContainsString("\r\n\r\nline1\r\nline2\r\n", $raw);
    }

}
