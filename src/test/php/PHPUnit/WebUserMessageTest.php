<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

if (!defined('PHP_PATH')) {
    define('PHP_PATH', ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'main' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR);
}
if (!defined('WEB')) {
    define('WEB', PHP_PATH . 'web' . DIRECTORY_SEPARATOR);
}

include_once WEB . 'const/paths.php';
include_once WEB . 'user/user_message.php';

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebUserMessageTest extends TestCase
{
    // an info that the target message has already, so that a merge must not add it again
    private const string INFO_EXISTING = 'Existing info';
    // an info that only the merged message has
    private const string INFO_NEW = 'New info';
    // the html of an info
    private const string INFO_HTML = '<p>Info html</p>';
    // the html of a done action
    private const string DONE_HTML = '<p>Saved</p>';
    // the error text of a failed write
    private const string ERROR_WRITE = 'Write failed';

    public function test_merge_preserves_info_info_html_and_done_html(): void
    {
        $test_name = 'a merge adds the new info, info html and done html';
        $target = new user_message();
        $target->add_info(self::INFO_EXISTING);
        $source = new user_message();
        $source->add_info(self::INFO_EXISTING);
        $source->add_info(self::INFO_NEW);
        $source->add_info_html(self::INFO_HTML);
        $source->add_done_html(self::DONE_HTML);
        $target->merge($source);
        $this->assertTrue($target->is_ok(), $test_name);
        $this->assertTrue($target->has_info(), $test_name);
        $this->assertSame(self::INFO_NEW, $target->get_last_info(), $test_name);
        $this->assertSame(self::INFO_HTML, $target->get_last_info_html(), $test_name);
        $this->assertSame(self::DONE_HTML, $target->get_last_done_html(), $test_name);

        // Merging the same message again must not duplicate existing entries.
        $test_name = 'merging the same message again does not duplicate entries';
        $target->merge($source);
        $this->assertSame(self::INFO_NEW, $target->get_last_info(), $test_name);
        $this->assertSame(self::INFO_HTML, $target->get_last_info_html(), $test_name);
        $this->assertSame(self::DONE_HTML, $target->get_last_done_html(), $test_name);
    }

    public function test_merge_preserves_text_and_status(): void
    {
        $test_name = 'a merge keeps the error text and status of the source';
        $target = new user_message();
        $source = new user_message(null, self::ERROR_WRITE);
        $source->add_done_html(self::DONE_HTML);
        $target->merge($source);
        $this->assertFalse($target->is_ok(), $test_name);
        $this->assertSame(self::ERROR_WRITE, $target->get_message(1), $test_name);
        $this->assertSame(self::DONE_HTML, $target->get_last_done_html(), $test_name);
    }

    public function test_reset_clears_messages_and_keeps_user(): void
    {
        $test_name = 'a reset clears all messages';
        $msg = new user_message(null, self::ERROR_WRITE);
        $msg->add_info(self::INFO_NEW);
        $msg->add_info_html(self::INFO_HTML);
        $msg->add_done_html(self::DONE_HTML);
        $msg->reset();
        $this->assertTrue($msg->is_ok(), $test_name);
        $this->assertFalse($msg->has_info(), $test_name);
        $this->assertSame('', $msg->get_message(1), $test_name);
        $this->assertSame('', $msg->get_last_info(), $test_name);
        $this->assertSame('', $msg->get_last_info_html(), $test_name);
        $this->assertSame('', $msg->get_last_done_html(), $test_name);
    }
}
