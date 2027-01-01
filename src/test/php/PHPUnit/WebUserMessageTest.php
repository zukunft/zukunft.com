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
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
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

    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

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

    public function test_add_err_with_vars(): void
    {
        $test_name = 'an error with vars sets the error status and is logged with its text';
        $msg = new user_message();
        // the expected error is kept on the message instead of the system log
        $msg->log_test_only = true;
        $msg->add_err_with_vars(msg_id::API_MESSAGE, [msg_id::VAR_JSON_TEXT => self::ERROR_WRITE]);
        $is_error = $msg->is_error();
        $log_txt = $msg->log_test_txt;
        $this->assertTrue($is_error, $test_name);
        $this->assertSame(self::ERROR_WRITE, $log_txt, $test_name);
        $msg->reset();

        $test_name = 'an error without a message id keeps the message ok and adds no message';
        $msg = new user_message();
        $msg->log_test_only = true;
        $msg->add_err_with_vars(null, [msg_id::VAR_JSON_TEXT => self::ERROR_WRITE]);
        $is_ok = $msg->is_ok();
        $var_lst = $msg->get_all_var_messages();
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame([], $var_lst, $test_name);
        $msg->reset();
    }

    public function test_add_error_text(): void
    {
        $test_name = 'an error text sets the error status and is the last message';
        $msg = new user_message();
        $msg->add_error_text(self::ERROR_WRITE);
        $is_error = $msg->is_error();
        $last_txt = $msg->get_last_message();
        $this->assertTrue($is_error, $test_name);
        $this->assertSame(self::ERROR_WRITE, $last_txt, $test_name);
        $msg->reset();

        $test_name = 'an empty error text keeps the message ok and adds no message';
        $msg = new user_message();
        $msg->add_error_text('');
        $is_ok = $msg->is_ok();
        $last_txt = $msg->get_last_message();
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame('', $last_txt, $test_name);
        $msg->reset();
    }

    public function test_add_message(): void
    {
        $test_name = 'a message text marks the result as not ok and is the last message';
        $msg = new user_message();
        $msg->add_message(self::ERROR_WRITE);
        $is_ok = $msg->is_ok();
        $last_txt = $msg->get_last_message();
        $this->assertFalse($is_ok, $test_name);
        $this->assertSame(self::ERROR_WRITE, $last_txt, $test_name);
        $msg->reset();

        $test_name = 'an empty message text keeps the message ok and adds no message';
        $msg = new user_message();
        $msg->add_message('');
        $is_ok = $msg->is_ok();
        $last_txt = $msg->get_last_message();
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame('', $last_txt, $test_name);
        $msg->reset();
    }

    public function test_get_row_id(): void
    {
        $test_name = 'a new message refers to no database row';
        $msg = new user_message();
        $row_id = $msg->get_row_id();
        $this->assertSame(0, $row_id, $test_name);
        $msg->reset();

        $test_name = 'an error text does not set a database row';
        $msg = new user_message();
        $msg->add_error_text(self::ERROR_WRITE);
        $row_id = $msg->get_row_id();
        $this->assertSame(0, $row_id, $test_name);
        $msg->reset();
    }

    public function test_can_open_mask(): void
    {
        $test_name = 'a normal view can be opened without a user';
        $msg = new user_message();
        $can_open = $msg->can_open_mask(views::WORD);
        $this->assertTrue($can_open, $test_name);

        $test_name = 'an admin can open an admin mask';
        global $ui_sys;
        $ui_sys = (object)['typ_lst_cache' => WebUserFixture::type_cache()];
        $msg = new user_message();
        $msg->usr = WebUserFixture::admin($msg);
        $can_open = $msg->can_open_mask(views::ADMIN_MAIN);
        $this->assertTrue($can_open, $test_name);

        $test_name = 'an admin mask cannot be opened without a user';
        $msg = new user_message();
        $can_open = $msg->can_open_mask(views::ADMIN_MAIN);
        $this->assertFalse($can_open, $test_name);

        $test_name = 'an ip only user cannot open an admin mask';
        $msg = new user_message();
        $msg->usr = WebUserFixture::ip_only($msg);
        $can_open = $msg->can_open_mask(views::ADMIN_MAIN);
        $this->assertFalse($can_open, $test_name);
    }

    public function test_get_all_var_messages(): void
    {
        $test_name = 'a message with vars is returned with its vars and severity';
        $msg = new user_message();
        $msg->add_with_severity(msg_id::API_MESSAGE, [msg_id::VAR_JSON_TEXT => self::ERROR_WRITE], msg_id::WARNING);
        $var_lst = $msg->get_all_var_messages();
        $exp_lst = [[msg_id::API_MESSAGE, [msg_id::VAR_JSON_TEXT => self::ERROR_WRITE], msg_id::WARNING]];
        $this->assertSame($exp_lst, $var_lst, $test_name);
        $msg->reset();

        $test_name = 'an error text is no message with vars';
        $msg = new user_message();
        $msg->add_error_text(self::ERROR_WRITE);
        $var_lst = $msg->get_all_var_messages();
        $this->assertSame([], $var_lst, $test_name);
        $msg->reset();
    }
}
