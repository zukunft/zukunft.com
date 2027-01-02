<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\MapObject;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object as db_object_ui;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;

final class MapObjectTest extends TestCase
{

    // the plain text of a backend message without message id e.g. the sql error of a failed delete
    private const string SQL_ERROR = 'sql error of a failed delete';

    public function test_convert_to_db(): void
    {
        $test_name = 'a frontend user is converted to a backend user with its name';
        $usr = new user_ui();
        $usr->name = users::SYSTEM_TEST_NAME;
        $msg = new user_message();
        $map = new MapObject();
        $dbo = $map->convertToDb($usr, $msg, $msg);
        $name = $dbo->name;
        $this->assertInstanceOf(user::class, $dbo, $test_name);
        $this->assertSame(users::SYSTEM_TEST_NAME, $name, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a frontend word without the requesting user is not converted and the user is reported missing';
        $wrd = new word_ui();
        $dbo = $map->convertToDb($wrd, $msg, $msg);
        $cls = $dbo::class;
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(db_object_seq_id::class, $cls, $test_name);
        $this->assertSame(msg_id::USER_MISSING, $err_id, $test_name);
    }

    public function test_convert_to_ui(): void
    {
        $test_name = 'a backend user is converted to a frontend user with its id and name';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $usr->id = users::SYSTEM_TEST_ID;
        $msg = new user_message_ui();
        $map = new MapObject();
        $dbo_ui = $map->convertToUi($usr, $msg);
        $name = $dbo_ui->name;
        $this->assertInstanceOf(user_ui::class, $dbo_ui, $test_name);
        $this->assertSame(users::SYSTEM_TEST_ID, $dbo_ui->id(), $test_name);
        $this->assertSame(users::SYSTEM_TEST_NAME, $name, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a backend object without frontend class is converted to an empty frontend base object';
        $dbo_ui = $map->convertToUi(new db_object_seq_id(), $msg);
        $cls = $dbo_ui::class;
        $this->assertSame(db_object_ui::class, $cls, $test_name);
        $this->assertSame(0, $dbo_ui->id(), $test_name);
    }

    public function test_convert_msg_to_db(): void
    {
        $test_name = 'the error of a frontend message is converted to the backend message';
        $msg = new user_message_ui();
        $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => users::SYSTEM_TEST_NAME]);
        $map = new MapObject();
        $db_msg = $map->convertMsgToDb($msg);
        $err_id = $db_msg->msg_var_lst[0][0];
        $this->assertFalse($db_msg->is_ok(), $test_name);
        $this->assertSame(msg_id::USER_MISSING, $err_id, $test_name);

        $test_name = 'an empty frontend message is converted to an ok backend message without entry and user';
        $msg->reset();
        $db_msg = $map->convertMsgToDb($msg);
        $this->assertTrue($db_msg->is_ok(), $test_name);
        $this->assertSame([], $db_msg->msg_var_lst, $test_name);
        $this->assertNull($db_msg->usr, $test_name);
    }

    public function test_convert_msg_to_ui(): void
    {
        $test_name = 'the error and the plain text of a backend message are converted to the frontend message';
        $msg = new user_message();
        $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => users::SYSTEM_TEST_NAME]);
        $msg->add_message_text(self::SQL_ERROR);
        $map = new MapObject();
        $ui_msg = $map->convertMsgToUi($msg);
        $err_id = $ui_msg->msg_var_lst[0][0];
        $this->assertFalse($ui_msg->is_ok(), $test_name);
        $this->assertSame(msg_id::USER_MISSING, $err_id, $test_name);
        $this->assertSame([self::SQL_ERROR], $ui_msg->get_all_messages(), $test_name);

        $test_name = 'an empty backend message is converted to an ok frontend message without entry';
        $msg->reset();
        $ui_msg = $map->convertMsgToUi($msg);
        $this->assertTrue($ui_msg->is_ok(), $test_name);
        $this->assertSame([], $ui_msg->msg_var_lst, $test_name);
        $this->assertSame([], $ui_msg->get_all_messages(), $test_name);
    }

    public function test_msg_in_default_language(): void
    {
        $test_name = 'the message for the standard row is in the default language';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $msg = new user_message($usr);
        $msg->lan_id = languages::TRANSLATE_ID;
        $map = new MapObject();
        $std_msg = $map->msgInDefaultLanguage($msg);
        $this->assertSame(languages::DEFAULT_ID, $std_msg->lan_id, $test_name);
        $this->assertSame($usr, $std_msg->usr, $test_name);

        $test_name = 'the message for the standard row has no entry of the page message';
        $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => users::SYSTEM_TEST_NAME]);
        $std_msg = $map->msgInDefaultLanguage($msg);
        $this->assertSame([], $std_msg->msg_var_lst, $test_name);
    }

}
