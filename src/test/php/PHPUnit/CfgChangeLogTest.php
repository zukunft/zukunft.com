<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_norm;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgChangeLogTest extends TestCase
{
    // the time of a change in the format of the database
    private const string TIME_CHANGE = '2026-12-30 10:15:00';
    // a text that cannot be converted to a time
    private const string TIME_INVALID = 'no time';

    // the system object of the request, which a test replaces by one with preloaded types
    private mixed $sys_before = null;
    // the translator, which a test sets for the description of a change
    private mixed $mtr_before = null;

    protected function setUp(): void
    {
        global $sys;
        global $mtr;
        $this->sys_before = $sys ?? null;
        $this->mtr_before = $mtr ?? null;
    }

    protected function tearDown(): void
    {
        global $sys;
        global $mtr;
        $sys = $this->sys_before;
        $mtr = $this->mtr_before;
    }

    public function test_action(): void
    {
        $test_name = 'the action of a change is named by the preloaded action list';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->cng_act->load_dummy();
        $usr = new user(users::SYSTEM_TEST_NAME);
        $cng = new change_log($usr);
        $msg = new user_message();
        $cng->set_action(change_actions::ADD, $msg);
        $act_name = $cng->action();
        $is_ok = $msg->is_ok();
        $this->assertSame(change_actions::ADD_NAME, $act_name, $test_name);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();

        $test_name = 'a change without action has no action name';
        $cng = new change_log($usr);
        $act_name = $cng->action();
        $this->assertSame('', $act_name, $test_name);
    }

    public function test_set_field(): void
    {
        $test_name = 'a preloaded field of the table is set without database';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->cng_tbl->load_dummy();
        $sys->typ_lst->cng_fld->load_dummy();
        $usr = new user(users::SYSTEM_TEST_NAME);
        $cng = new change_log($usr);
        $msg = new user_message();
        $cng->set_table(change_tables::WORD, $msg);
        $db_changed = $cng->set_field(change_fields::FLD_WORD_NAME, $msg);
        $fld_name = $cng->field();
        $is_ok = $msg->is_ok();
        $this->assertFalse($db_changed, $test_name);
        $this->assertSame(change_fields::FLD_WORD_NAME, $fld_name, $test_name);
        $this->assertTrue($is_ok, $test_name);
        $msg->reset();

        // a busy log writer only counts the error, so that it needs no database (see log_msg)
        $test_name = 'a field without table is reported as an internal error';
        $sys->log_writing = true;
        $cng = new change_log($usr);
        $msg = new user_message();
        $db_changed = $cng->set_field(change_fields::FLD_WORD_NAME, $msg);
        $err_cnt = $sys->errors;
        $this->assertFalse($db_changed, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_time(): void
    {
        $test_name = 'the time of a change is the given time';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $cng = new change_log($usr);
        $time = new DateTime(self::TIME_CHANGE);
        $cng->set_time($time);
        $cng_time = $cng->time();
        $this->assertSame($time, $cng_time, $test_name);

        $test_name = 'the time of a change is read from a text';
        $cng = new change_log($usr);
        $cng->set_time_str(self::TIME_CHANGE);
        $cng_time = $cng->time();
        $time_txt = $cng_time->format(sql_db::DATE_FORMAT);
        $this->assertSame(self::TIME_CHANGE, $time_txt, $test_name);

        // a busy log writer only counts the error, so that it needs no database (see log_msg)
        $test_name = 'a text that is no time keeps the time and is reported as an internal error';
        global $sys;
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $cng = new change_log($usr);
        $time = new DateTime(self::TIME_CHANGE);
        $cng->set_time($time);
        $cng->set_time_str(self::TIME_INVALID);
        $cng_time = $cng->time();
        $err_cnt = $sys->errors;
        $this->assertSame($time, $cng_time, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_use_type_id(): void
    {
        $test_name = 'a change of a field with a sub table e.g. of the status uses the type id';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $log = new change($usr);
        $log->new_id = sys_log_statuum::CLOSED_ID;
        $use_id = $log->use_type_id();
        $this->assertTrue($use_id, $test_name);

        $test_name = 'a change of a text field uses no type id';
        $log = new change($usr);
        $log->new_value = word_names::PI;
        $use_id = $log->use_type_id();
        $this->assertFalse($use_id, $test_name);

        $test_name = 'the base change log uses no type id';
        global $sys;
        $sys = new system_object(self::class);
        // a busy log writer only counts the error, so that it needs no database (see log_msg)
        $sys->log_writing = true;
        $cng = new change_log($usr);
        $use_id = $cng->use_type_id();
        $this->assertFalse($use_id, $test_name);

        $test_name = 'the base change log reports that the function is not overwritten';
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $cng = new change_log($usr);
        $cng->use_type_id();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_sql_sub_type(): void
    {
        $test_name = 'a change of a field with a sub table writes the reference of the type';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $log = new change($usr);
        $log->old_id = sys_log_statuum::CLOSED_ID;
        $sub_type = $log->sql_sub_type();
        $this->assertSame(sql_type::REF, $sub_type, $test_name);

        $test_name = 'a change of a text field has no additional sql type';
        $log = new change($usr);
        $log->new_value = word_names::PI;
        $sub_type = $log->sql_sub_type();
        $this->assertSame(sql_type::NULL, $sub_type, $test_name);

        $test_name = 'the base change log has no additional sql type';
        $cng = new change_log($usr);
        $sub_type = $cng->sql_sub_type();
        $this->assertSame(sql_type::NULL, $sub_type, $test_name);
    }

    public function test_sql_type(): void
    {
        $test_name = 'a name that is set for the first time is logged as an insert';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $log = new change($usr);
        $log->new_value = word_names::PI;
        $typ = $log->sql_type();
        $this->assertSame(sql_type::INSERT, $typ, $test_name);

        $test_name = 'a renamed object is logged as an update';
        $log = new change($usr);
        $log->old_value = word_names::PI;
        $log->new_value = word_names::CIRCUMFERENCE;
        $typ = $log->sql_type();
        $this->assertSame(sql_type::UPDATE, $typ, $test_name);

        $test_name = 'a removed name is logged as a delete';
        $log = new change($usr);
        $log->old_value = word_names::PI;
        $typ = $log->sql_type();
        $this->assertSame(sql_type::DELETE, $typ, $test_name);

        $test_name = 'a removed type is logged as a delete';
        $log = new change($usr);
        $log->old_id = sys_log_statuum::CLOSED_ID;
        $typ = $log->sql_type();
        $this->assertSame(sql_type::DELETE, $typ, $test_name);
    }

    public function test_sql_type_value(): void
    {
        $test_name = 'a new value is logged as an insert';
        $usr = new user(users::SYSTEM_TEST_NAME);
        $log = new change_values_norm($usr);
        $log->new_value = word_names::PI_ID;
        $typ = $log->sql_type();
        $this->assertSame(sql_type::INSERT, $typ, $test_name);

        $test_name = 'a changed value is logged as an update';
        $log = new change_values_norm($usr);
        $log->old_value = word_names::PI_ID;
        $log->new_value = words::MATH_ID;
        $typ = $log->sql_type();
        $this->assertSame(sql_type::UPDATE, $typ, $test_name);

        $test_name = 'a removed value is logged as a delete';
        $log = new change_values_norm($usr);
        $log->old_value = word_names::PI_ID;
        $typ = $log->sql_type();
        $this->assertSame(sql_type::DELETE, $typ, $test_name);
    }

    public function test_sql_insert_link(): void
    {
        $test_name = 'the change of a link is logged with the new ids';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->cng_act->load_dummy();
        $sys->typ_lst->cng_tbl->load_dummy();
        $usr = new user(users::SYSTEM_TEST_NAME);
        $msg = new user_message();
        $log = new change_link($usr);
        $log->set_action(change_actions::ADD, $msg);
        $log->set_table(change_tables::TRIPLE, $msg);
        $log->new_from_id = word_names::CONST_ID;
        $log->new_link_id = verbs::PART_ID;
        $log->new_to_id = words::MATH_ID;
        $qp = $log->sql_insert_link(new sql_creator(), new sql_type_list(), $msg);
        $sql = $qp->sql;
        $this->assertStringContainsString(change_link::FLD_NEW_FROM_ID, $sql, $test_name);

        $test_name = 'the delete of a link is not logged with the prepared statement of an add';
        $log = new change_link($usr);
        $log->set_action(change_actions::DELETE, $msg);
        $log->set_table(change_tables::TRIPLE, $msg);
        $log->old_from_id = word_names::CONST_ID;
        $log->old_link_id = verbs::PART_ID;
        $log->old_to_id = words::MATH_ID;
        $qp = $log->sql_insert_link(new sql_creator(), new sql_type_list(), $msg);
        $qp_name = $qp->name;
        $this->assertStringEndsWith(change_link::FLD_OLD_TO_ID, $qp_name, $test_name);

        // a busy log writer only counts the warning, so that it needs no database (see log_msg)
        $test_name = 'the change of a named object has no link insert and reports the missing overwrite';
        $sys->log_writing = true;
        $cng = new change_log($usr);
        $cng->sql_insert_link(new sql_creator(), new sql_type_list(), $msg);
        $dropped = $sys->log_dropped;
        $this->assertSame(1, $dropped, $test_name);

        $test_name = 'the change of a named object creates no link sql';
        $cng = new change_log($usr);
        $qp = $cng->sql_insert_link(new sql_creator(), new sql_type_list(), $msg);
        $sql = $qp->sql;
        $this->assertSame('', $sql, $test_name);
    }

    public function test_first_msg(): void
    {
        $test_name = 'the first message describes the first change of the list';
        global $mtr;
        $mtr = new Translator();
        $usr = new user(users::SYSTEM_TEST_NAME);
        $log = new change($usr);
        $log->new_value = word_names::PI;
        $log->set_time(new DateTime(self::TIME_CHANGE));
        $chg_lst = new change_log_list();
        $chg_lst->add($log);
        $msg_txt = $chg_lst->first_msg();
        $this->assertStringContainsString(word_names::PI, $msg_txt, $test_name);

        $test_name = 'an empty list has no first message';
        $chg_lst = new change_log_list();
        $msg_txt = $chg_lst->first_msg();
        $this->assertSame('', $msg_txt, $test_name);
    }

    public function test_has_table_ids(): void
    {
        $test_name = 'each preloaded change field names its table';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->cng_tbl->load_dummy();
        $sys->typ_lst->cng_fld->load_dummy();
        $cng_fld_lst = $sys->typ_lst->cng_fld;
        $has_ids = $cng_fld_lst->has_table_ids();
        $this->assertTrue($has_ids, $test_name);

        $test_name = 'a change field without table e.g. of an old types cache json has no table id';
        $fld = new change_field(
            change_fields::FLD_WORD_NAME,
            change_fields::FLD_WORD_NAME,
            change_fields::FLD_WORD_NAME_DSP,
            change_field_list::TI_WORD_NAME);
        $cng_fld_lst = new change_field_list();
        $cng_fld_lst->add($fld);
        $has_ids = $cng_fld_lst->has_table_ids();
        $this->assertFalse($has_ids, $test_name);
    }

}
