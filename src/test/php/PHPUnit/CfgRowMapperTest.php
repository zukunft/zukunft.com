<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure;
use Zukunft\ZukunftCom\main\php\cfg\group\group_link;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_multi;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id_user;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\change_value;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_prime;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range_db;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_db;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_level;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log_sum;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time_series;
use Zukunft\ZukunftCom\main\php\cfg\value\value_ts_data;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\result_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\ip_ranges;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_types;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;

/**
 * the row_mapper of each backend class that declares one and the row_mapper_multi of the multi id objects
 */
final class CfgRowMapperTest extends TestCase
{

    // a database time of a row, because a null time is converted with a deprecation (library::get_datetime)
    private const string TIME_ROW = '2026-12-30 10:15:00';

    private mixed $previous_sys = null;
    private mixed $previous_mtr = null;

    protected function setUp(): void
    {
        global $sys, $mtr;
        $this->previous_sys = $sys ?? null;
        $this->previous_mtr = $mtr ?? null;
        CfgSandboxFixture::set_system_cache();
        // the message of a row without id names the class in the user language
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $sys, $mtr;
        $sys = $this->previous_sys;
        $mtr = $this->previous_mtr;
    }

    public function test_row_mapper_db_object(): void
    {
        $test_name = 'the base object ends the mapping with a clean message as not modified';
        $msg = new user_message(CfgSandboxFixture::user());
        $dbo = new db_object();
        $dbo->set_modified();
        $mapped = $dbo->row_mapper([], $msg);
        $needs_upd = $dbo->needs_db_update(new db_object(), $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertFalse($needs_upd, $test_name);

        $test_name = 'the base object reports an earlier error as a failed mapping';
        $msg->add(msg_id::FAILED, []);
        $mapped = $dbo->row_mapper([], $msg);
        $this->assertFalse($mapped, $test_name);
    }

    public function test_row_mapper_seq_id(): void
    {
        $test_name = 'a type row sets the id of the type';
        $msg = new user_message(CfgSandboxFixture::user());
        $job_sta = new job_status('');
        $db_row = [job_status::FLD_ID => job_statuum::STATUS_NEW_ID];
        $mapped = $job_sta->row_mapper($db_row, $msg, job_status::FLD_ID);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(job_statuum::STATUS_NEW_ID, $job_sta->id(), $test_name);

        $test_name = 'a type row without the id field is reported with the field name';
        $db_row = [job_status::FLD_NAME => job_statuum::STATUS_NEW_NAME];
        $mapped = $job_sta->row_mapper($db_row, $msg, job_status::FLD_ID);
        $txt = $msg->text();
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $job_sta->id(), $test_name);
        $this->assertStringContainsString(job_status::FLD_ID, $txt, $test_name);
    }

    public function test_row_mapper_seq_id_user(): void
    {
        $test_name = 'an element row of the own user is mapped with its id';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $elm = new element($usr);
        $db_row = [element_db::FLD_ID => 1, user_db::FLD_ID => users::SYSTEM_TEST_ID];
        $mapped = $elm->row_mapper($db_row, $msg, element_db::FLD_ID);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(1, $elm->id(), $test_name);

        $test_name = 'an element row of another user is reported as a user mismatch';
        $msg->log_test_only = true;
        $db_row[user_db::FLD_ID] = users::SYSTEM_ID;
        $elm->row_mapper($db_row, $msg, element_db::FLD_ID);
        $this->assertStringContainsString(db_object_seq_id_user::USER_ID_MISMATCH, $msg->log_test_txt, $test_name);
    }

    public function test_row_mapper_key(): void
    {
        $test_name = 'the key object leaves the row to the mapper of its child, so not even a row with id is mapped';
        $msg = new user_message(CfgSandboxFixture::user());
        $dbo = new db_object_multi();
        $db_row = [group_fields::FLD_ID => groups::CH_2019_MIO];
        $mapped = $dbo->row_mapper($db_row, $msg, group_fields::FLD_ID);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $dbo->id(), $test_name);

        $test_name = 'the key object does not map a missing row';
        $mapped = $dbo->row_mapper(null, $msg, group_fields::FLD_ID);
        $this->assertFalse($mapped, $test_name);
    }

    public function test_row_mapper_no_id(): void
    {
        $test_name = 'the object without id leaves the row to the mapper of its child, so not even a row is mapped';
        $msg = new user_message(CfgSandboxFixture::user());
        $ts = new value_ts_data();
        $db_row = [group_fields::FLD_ID => groups::CH_2019_MIO];
        $mapped = $ts->row_mapper($db_row, $msg);
        $this->assertFalse($mapped, $test_name);

        $test_name = 'the object without id does not map a missing row';
        $mapped = $ts->row_mapper(null, $msg);
        $this->assertFalse($mapped, $test_name);
    }

    public function test_row_mapper_change_log(): void
    {
        $test_name = 'a change row of another author is mapped without a user mismatch';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $msg->log_test_only = true;
        $cng = new change_log($usr);
        $db_row = [change_log::FLD_ID => 1, user_db::FLD_ID => users::SYSTEM_ID];
        $mapped = $cng->row_mapper($db_row, $msg, change_log::FLD_ID);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(1, $cng->id(), $test_name);
        $this->assertSame('', $msg->log_test_txt, $test_name);

        $test_name = 'a missing change row is not mapped';
        $mapped = $cng->row_mapper(null, $msg, change_log::FLD_ID);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $cng->id(), $test_name);
    }

    public function test_row_mapper_change(): void
    {
        $test_name = 'the change of a word name is mapped with its new name and the table of the field';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $log = new change($usr);
        $db_row = $this->change_row(change_fields::FLD_WORD_NAME_ID);
        $db_row[change::FLD_NEW_VALUE] = words::MATH;
        $mapped = $log->row_mapper($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(words::MATH, $log->new_value, $test_name);
        $this->assertSame(change_tables::WORD_ID, $log->table_id, $test_name);

        $test_name = 'a missing field change row is not mapped';
        $mapped = $log->row_mapper(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $log->id(), $test_name);
    }

    public function test_row_mapper_change_link(): void
    {
        $test_name = 'the change of a triple is mapped with the new to phrase and the table';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $chg = new change_link($usr);
        $db_row = array_fill_keys(change_link::FLD_NAMES, null);
        $db_row[change_link::FLD_ID] = 1;
        $db_row[change_link::FLD_TIME] = self::TIME_ROW;
        $db_row[user_db::FLD_ID] = users::SYSTEM_TEST_ID;
        $db_row[user_db::FLD_NAME] = users::SYSTEM_TEST_NAME;
        $db_row[change_link::FLD_TABLE_ID] = change_tables::TRIPLE_ID;
        $db_row[change_link::FLD_NEW_TO_TEXT] = words::MATH;
        $mapped = $chg->row_mapper($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(words::MATH, $chg->new_text_to, $test_name);
        $this->assertSame(change_tables::TRIPLE_ID, $chg->table_id, $test_name);

        $test_name = 'a missing link change row is not mapped';
        $mapped = $chg->row_mapper(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $chg->id(), $test_name);
    }

    public function test_row_mapper_change_value(): void
    {
        $test_name = 'the change of a number is mapped with the new number and the value table';
        global $sys;
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $chg_val = new change_values_prime($usr);
        $val_tbl_id = $sys->typ_lst->cng_tbl->id(change_tables::VALUE);
        $val_fld_id = $sys->typ_lst->cng_fld->id($val_tbl_id . change_fields::FLD_NUMERIC_VALUE);
        $db_row = $this->change_row($val_fld_id);
        $db_row[change_value::FLD_ROW_ID] = groups::CH_2019_MIO;
        $db_row[change::FLD_NEW_VALUE] = values::CH_INHABITANTS_2019_IN_MIO;
        $mapped = $chg_val->row_mapper($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(values::CH_INHABITANTS_2019_IN_MIO, $chg_val->new_value, $test_name);
        $this->assertSame($val_tbl_id, $chg_val->table_id, $test_name);

        $test_name = 'a missing value change row is not mapped';
        $mapped = $chg_val->row_mapper(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $chg_val->id(), $test_name);
    }

    public function test_row_mapper_db_cache(): void
    {
        $test_name = 'a cache row is mapped with its type';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $cac = new db_cache($usr);
        $db_row = [db_cache_db::FLD_ID => 1, db_cache_db::FLD_TYPE => db_cache_types::SYSTEM_CONFIG_ID];
        $mapped = $cac->row_mapper($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(db_cache_types::SYSTEM_CONFIG_ID, $cac->type_id, $test_name);

        $test_name = 'a missing cache row is not mapped';
        $mapped = $cac->row_mapper(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $cac->id(), $test_name);
    }

    public function test_row_mapper_figure(): void
    {
        $test_name = 'a figure row with a positive id is mapped as the value with its number';
        global $sys;
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $fig = new figure($usr);
        $db_row = [
            figure::FLD_ID => 1,
            user_db::FLD_ID => users::SYSTEM_TEST_ID,
            value::FLD_VALUE => values::CH_INHABITANTS_2019_IN_MIO,
            source_fields::FLD_ID => null,
            fields::FLD_LAST_UPDATE => self::TIME_ROW,
        ];
        $mapped = $fig->row_mapper($db_row, $msg, '');
        $this->assertTrue($mapped, $test_name);
        $this->assertFalse($fig->is_result(), $test_name);
        $this->assertSame(values::CH_INHABITANTS_2019_IN_MIO, $fig->number(), $test_name);

        $test_name = 'a figure row with the id zero is neither a value nor a result, which is logged';
        $fig = new figure($usr);
        $db_row[figure::FLD_ID] = 0;
        $fig->row_mapper($db_row, $msg, '');
        $this->assertSame(0, $fig->obj_id(), $test_name);
        $this->assertSame(1, $sys->log_dropped, $test_name);
    }

    public function test_row_mapper_group_link(): void
    {
        $test_name = 'a group link row is mapped with the linked triple';
        $msg = new user_message(CfgSandboxFixture::user());
        $grp_lnk = new group_link();
        $db_row = [
            group_link::FLD_ID => 1,
            group_fields::FLD_ID => groups::CH_2019_MIO,
            triple_fields::FLD_ID => triple_names::MATH_CONST_ID,
        ];
        $mapped = $grp_lnk->row_mapper($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(triple_names::MATH_CONST_ID, $grp_lnk->trp_id, $test_name);

        $test_name = 'a missing group link row is not mapped';
        $mapped = $grp_lnk->row_mapper(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $grp_lnk->id(), $test_name);
    }

    public function test_row_mapper_ip_range(): void
    {
        $test_name = 'an ip range row is mapped with its start address';
        $msg = new user_message(CfgSandboxFixture::user());
        $ipr = new ip_range();
        $db_row = [
            ip_range_db::FLD_ID => 1,
            ip_range_db::FLD_FROM => ip_ranges::TEST_START,
            ip_range_db::FLD_TO => ip_ranges::TEST_END,
            ip_range_db::FLD_REASON => ip_ranges::TEST_REASON,
            ip_range_db::FLD_ACTIVE => true,
        ];
        $mapped = $ipr->row_mapper($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(ip_ranges::TEST_START, $ipr->from, $test_name);

        $test_name = 'a missing ip range row is not mapped';
        $mapped = $ipr->row_mapper(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $ipr->id(), $test_name);
    }

    public function test_row_mapper_sys_log(): void
    {
        $test_name = 'a system log row is mapped with its text and the user who has caused it';
        $msg = new user_message(CfgSandboxFixture::user());
        $slg = new sys_log();
        $db_row = [
            sys_log_db::FLD_ID => 1,
            sys_log_db::FLD_TIME => self::TIME_ROW,
            user_db::FLD_ID => users::SYSTEM_TEST_ID,
            user_db::FLD_NAME => users::SYSTEM_TEST_NAME,
            sys_log_function::FLD_ID => 1,
            sys_log_db::FLD_TRACE => '',
            sys_log_level::FLD_ID => sys_log_levels::ERROR_ID,
            sys_log_db::FLD_TIME_UPDATE => null,
            sys_log_db::FLD_TEXT => words::MATH,
            sys_log_db::FLD_DESCRIPTION => null,
            sys_log_db::FLD_SOLVER => null,
            sys_log_status::FLD_ID => sys_log_statuum::OPEN_ID,
        ];
        $mapped = $slg->row_mapper($db_row, $msg);
        $usr_id = $slg->usr->id;
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(words::MATH, $slg->log_text, $test_name);
        $this->assertSame(users::SYSTEM_TEST_ID, $usr_id, $test_name);

        $test_name = 'a missing system log row is not mapped';
        $mapped = $slg->row_mapper(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $slg->id(), $test_name);
    }

    public function test_row_mapper_term(): void
    {
        $test_name = 'a term row with an odd positive id is mapped as the word with its name';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $wrd = CfgSandboxFixture::word($usr, words::MATH_ID, words::MATH);
        $trm_id = $wrd->term()->id();
        $trm = new term($usr);
        $db_row = [term::FLD_ID => $trm_id, term::FLD_NAME => words::MATH];
        $mapped = $trm->row_mapper($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertTrue($trm->is_word(), $test_name);
        $this->assertSame(words::MATH_ID, $trm->id_obj(), $test_name);

        $test_name = 'an empty term row is reported with the id field';
        $mapped = $trm->row_mapper([], $msg);
        $txt = $msg->text();
        $this->assertFalse($mapped, $test_name);
        $this->assertStringContainsString(term::FLD_ID, $txt, $test_name);
    }

    public function test_row_mapper_user_log(): void
    {
        $test_name = 'a user log row is mapped with the number of requests';
        $msg = new user_message(CfgSandboxFixture::user());
        $usr_log = new user_log();
        $db_row = [
            user_log::FLD_ID => 1,
            user_db::FLD_ID => users::SYSTEM_TEST_ID,
            user_log::FLD_SESSION_START => self::TIME_ROW,
            user_log::FLD_REQUESTS => 1,
        ];
        $mapped = $usr_log->row_mapper($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(1, $usr_log->requests, $test_name);

        $test_name = 'a missing user log row is not mapped';
        $mapped = $usr_log->row_mapper(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $usr_log->id(), $test_name);
    }

    public function test_row_mapper_user_log_sum(): void
    {
        $test_name = 'a user log sum row with a user is mapped with the number of requests';
        $usr_log_sum = new user_log_sum();
        $db_row = [user_db::FLD_ID => users::SYSTEM_TEST_ID, user_log::FLD_REQUESTS => 1];
        $mapped = $usr_log_sum->row_mapper($db_row);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(1, $usr_log_sum->requests, $test_name);

        $test_name = 'a user log sum row without a user is not mapped';
        $mapped = $usr_log_sum->row_mapper([]);
        $this->assertFalse($mapped, $test_name);
    }

    public function test_row_mapper_user_profile(): void
    {
        $test_name = 'a user profile row is mapped with its right level';
        $msg = new user_message(CfgSandboxFixture::user());
        $usr_prf = new user_profile('');
        $db_row = [
            user_profile::FLD_ID => user_profiles::NORMAL_ID,
            user_profile::FLD_LEVEL => user_profiles::NORMAL_LEVEL,
        ];
        $mapped = $usr_prf->row_mapper($db_row, $msg);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(user_profiles::NORMAL_LEVEL, $usr_prf->right_level, $test_name);

        $test_name = 'a missing user profile row is not mapped';
        $mapped = $usr_prf->row_mapper(null, $msg);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $usr_prf->id(), $test_name);
    }

    public function test_row_mapper_multi_db_object(): void
    {
        $test_name = 'a row with a text group id sets the id of the multi id object';
        $msg = new user_message(CfgSandboxFixture::user());
        $dbo = new db_object_multi();
        $db_row = [group_fields::FLD_ID => groups::CH_2019_MIO];
        $mapped = $dbo->row_mapper_multi($db_row, $msg, '', group_fields::FLD_ID);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(groups::CH_2019_MIO, $dbo->id(), $test_name);

        $test_name = 'a row with the group id zero is not mapped, because it could never be selected again';
        $dbo = new db_object_multi();
        $db_row = [group_fields::FLD_ID => 0];
        $mapped = $dbo->row_mapper_multi($db_row, $msg, '', group_fields::FLD_ID);
        $this->assertFalse($mapped, $test_name);
        $this->assertSame(0, $dbo->id(), $test_name);
    }

    public function test_row_mapper_multi_result(): void
    {
        $test_name = 'a result row is mapped with its group id and number';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $res = new result($usr);
        $db_row = [
            result_fields::FLD_ID => groups::CH_2019_MIO,
            formula_fields::FLD_ID => formula_names::INCREASE_ID,
            sandbox_multi::FLD_VALUE => values::CH_INHABITANTS_2019_IN_MIO,
            user_db::FLD_ID => users::SYSTEM_TEST_ID,
            fields::FLD_LAST_UPDATE => self::TIME_ROW,
        ];
        $mapped = $res->row_mapper_multi($db_row, $msg, '');
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(groups::CH_2019_MIO, $res->id(), $test_name);
        $this->assertSame(values::CH_INHABITANTS_2019_IN_MIO, $res->number(), $test_name);

        $test_name = 'a missing result row leaves the result without id';
        $res = new result($usr);
        $res->row_mapper_multi(null, $msg, '');
        $this->assertSame(0, $res->id(), $test_name);
    }

    public function test_row_mapper_multi_value(): void
    {
        $test_name = 'a time series row is mapped with its group id and without the time of an earlier load';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $vts = new value_time_series($usr);
        $db_row = [group_fields::FLD_ID => groups::CH_2019_MIO];
        $mapped = $vts->row_mapper_multi($db_row, $msg, '', group_fields::FLD_ID);
        $this->assertTrue($mapped, $test_name);
        $this->assertSame(groups::CH_2019_MIO, $vts->id(), $test_name);
        $this->assertNull($vts->last_update(), $test_name);

        $test_name = 'a time series row with the group id zero is not mapped';
        $db_row = [group_fields::FLD_ID => 0];
        $mapped = $vts->row_mapper_multi($db_row, $msg, '', group_fields::FLD_ID);
        $this->assertFalse($mapped, $test_name);
    }

    /**
     * @param int $fld_id the id of the changed field, which selects the table of the change
     * @return array the database row of an add by the system test user without the new value
     */
    private function change_row(int $fld_id): array
    {
        return [
            change_log::FLD_ID => 1,
            change_log::FLD_TIME => self::TIME_ROW,
            user_db::FLD_ID => users::SYSTEM_TEST_ID,
            user_db::FLD_NAME => users::SYSTEM_TEST_NAME,
            change_log::FLD_ACTION => change_actions::ADD_ID,
            change::FLD_FIELD_ID => $fld_id,
            change_log::FLD_ROW_ID => words::MATH_ID,
            change::FLD_OLD_VALUE => null,
            change::FLD_NEW_VALUE => null,
        ];
    }

}
