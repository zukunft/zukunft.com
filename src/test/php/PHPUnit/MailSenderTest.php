<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\helper\mail_sender;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;

final class MailSenderTest extends TestCase
{

    // the subject of a mail
    private const string SUBJECT = 'Welcome to zukunft.com';
    // a mail header that an attacker adds with a line break e.g. to get a blind copy of the mail
    private const string HEADER_INJECTED = 'Bcc: evil@example.org';
    // the line end of a text before it gets the line end of the mail protocol
    private const string LF = "\n";
    // a smtp server
    private const string HOST = 'smtp.example.org';
    // the submission port of a smtp server that expects starttls
    // TODO: replace literal with SIGNUP_MAIL_PORT_FALLBACK of env.php, which the PHPUnit bootstrap does not load
    private const int PORT_STARTTLS = 587;
    // the separator between the scheme and the host of a url
    private const string URL_SCHEME_SEP = '://';
    // the separator between the host and the port of a url
    private const string URL_PORT_SEP = ':';
    // the start of the sender and of the receiver header of a mail
    private const string HEADER_FROM = 'From: ';
    private const string HEADER_TO = 'To: ';
    // the two lines of the text of a mail
    private const string LINE_1 = 'line1';
    private const string LINE_2 = 'line2';

    public function test_header_safe_positive_and_negative(): void
    {
        $test_name = 'a mail address is header safe';
        $this->assertTrue(mail_sender::header_safe(users::TEST_SIGNUP_EMAIL), $test_name);

        $test_name = 'a subject is header safe';
        $this->assertTrue(mail_sender::header_safe(self::SUBJECT), $test_name);

        $test_name = 'a mail address with an injected bcc header is not header safe';
        $txt = users::TEST_SIGNUP_EMAIL . mail_sender::CRLF . self::HEADER_INJECTED;
        $this->assertFalse(mail_sender::header_safe($txt), $test_name);

        $test_name = 'a subject with a new line and an injected header is not header safe';
        $this->assertFalse(mail_sender::header_safe(self::SUBJECT . self::LF . self::HEADER_INJECTED), $test_name);
    }

    public function test_smtp_url_selects_scheme_by_port(): void
    {
        $test_name = 'the ssl port selects the smtps scheme';
        $url = mail_sender::smtp_url(self::HOST, mail_sender::SMTP_PORT_IMPLICIT_TLS);
        $expected = mail_sender::SMTPS_SCHEME . self::URL_SCHEME_SEP . self::HOST
            . self::URL_PORT_SEP . mail_sender::SMTP_PORT_IMPLICIT_TLS;
        $this->assertSame($expected, $url, $test_name);

        $test_name = 'the submission port selects the smtp scheme';
        $url = mail_sender::smtp_url(self::HOST, self::PORT_STARTTLS);
        $expected = mail_sender::SMTP_SCHEME . self::URL_SCHEME_SEP . self::HOST
            . self::URL_PORT_SEP . self::PORT_STARTTLS;
        $this->assertSame($expected, $url, $test_name);
    }

    public function test_address_safe_positive_and_negative(): void
    {
        $this->assertTrue(mail_sender::address_safe('user@example.org'));
        $this->assertFalse(mail_sender::address_safe(''));
        $this->assertFalse(mail_sender::address_safe("user@example.org\r\nBcc: evil@example.org"));
        $this->assertFalse(mail_sender::address_safe("user@example.org\n"));
        $this->assertFalse(mail_sender::address_safe("user@example.org\0"));
        $this->assertFalse(mail_sender::address_safe('<user@example.org>'));
        $this->assertFalse(mail_sender::address_safe('user@example.org>'));
    }

    public function test_smtp_message_uses_crlf_headers_and_body(): void
    {
        $test_name = 'the message uses crlf line ends for the headers and the body';
        $body = self::LINE_1 . self::LF . self::LINE_2;
        $raw = mail_sender::smtp_message(users::SYSTEM_ADMIN_EMAIL, users::TEST_SIGNUP_EMAIL, self::SUBJECT, $body);
        $from = self::HEADER_FROM . users::SYSTEM_ADMIN_EMAIL . mail_sender::CRLF;
        $this->assertStringContainsString($from, $raw, $test_name);
        $to = self::HEADER_TO . users::TEST_SIGNUP_EMAIL . mail_sender::CRLF;
        $this->assertStringContainsString($to, $raw, $test_name);
        $text = mail_sender::CRLF . mail_sender::CRLF . self::LINE_1
            . mail_sender::CRLF . self::LINE_2 . mail_sender::CRLF;
        $this->assertStringContainsString($text, $raw, $test_name);
    }

    public function test_send_refuses_an_injected_header(): void
    {
        // a sent mail is not tested, because the test must not send a mail
        // the test only flag keeps the internal error in the message instead of writing it to the system log
        $test_name = 'a mail to an address with an injected header is refused';
        $msg = new Message();
        $msg->log_test_only = true;
        $to = users::TEST_SIGNUP_EMAIL . mail_sender::CRLF . self::HEADER_INJECTED;
        $sent = new mail_sender()->send($to, self::SUBJECT, self::LINE_1, $msg);
        $this->assertFalse($sent, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_smtp_message_normalizes_bare_cr(): void
    {
        $raw = mail_sender::smtp_message('from@example.org', 'to@example.org', 'Hello', "line1\rline2\r\nline3\nline4");
        $this->assertStringContainsString("\r\n\r\nline1\r\nline2\r\nline3\r\nline4\r\n", $raw);
    }

}
