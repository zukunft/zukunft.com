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
    public function test_merge_preserves_info_info_html_and_done_html(): void
    {
        $target = new user_message();
        $target->add_info('Existing info');

        $source = new user_message();
        $source->add_info('Existing info');
        $source->add_info('New info');
        $source->add_info_html('<p>Info html</p>');
        $source->add_done_html('<p>Saved</p>');

        $target->merge($source);

        $this->assertTrue($target->is_ok());
        $this->assertTrue($target->has_info());
        $this->assertSame('New info', $target->get_last_info());
        $this->assertSame('<p>Info html</p>', $target->get_last_info_html());
        $this->assertSame('<p>Saved</p>', $target->get_last_done_html());

        // Merging the same message again must not duplicate existing entries.
        $target->merge($source);
        $this->assertSame('New info', $target->get_last_info());
        $this->assertSame('<p>Info html</p>', $target->get_last_info_html());
        $this->assertSame('<p>Saved</p>', $target->get_last_done_html());
    }

    public function test_merge_preserves_text_and_status(): void
    {
        $target = new user_message();
        $source = new user_message(null, 'Write failed');
        $source->add_done_html('<p>First write succeeded</p>');

        $target->merge($source);

        $this->assertFalse($target->is_ok());
        $this->assertSame('Write failed', $target->get_message(1));
        $this->assertSame('<p>First write succeeded</p>', $target->get_last_done_html());
    }

    public function test_reset_clears_messages_and_keeps_user(): void
    {
        $msg = new user_message(null, 'Initial error');
        $msg->add_info('Notice');
        $msg->add_info_html('<p>HTML</p>');
        $msg->add_done_html('<p>Done</p>');

        $msg->reset();

        $this->assertTrue($msg->is_ok());
        $this->assertFalse($msg->has_info());
        $this->assertSame('', $msg->get_message(1));
        $this->assertSame('', $msg->get_last_info());
        $this->assertSame('', $msg->get_last_info_html());
        $this->assertSame('', $msg->get_last_done_html());
    }
}
