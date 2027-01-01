<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_norm;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSandboxMultiTest extends TestCase
{
    // the number of pi with two decimals, which is enough to have a value that differs from e
    private const float PI_SHORT = 3.14;
    // the number of e with two decimals as a value that differs from pi
    private const float E_SHORT = 2.71;

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_id_field_group(): void
    {
        $test_name = 'a value of a group that is not prime is selected by the group id';
        $val = new value(CfgSandboxFixture::user());
        $fld = $val->id_field_group();
        $this->assertSame(group_fields::FLD_ID, $fld, $test_name);

        $test_name = 'the user row of a value is also selected by the user group id';
        $exp = [group_fields::FLD_ID, sql_db::TBL_USER_PREFIX . group_fields::FLD_ID];
        $fld_lst = $val->id_field_group(true);
        $this->assertSame($exp, $fld_lst, $test_name);

        $test_name = 'the user table alone has only the user group id';
        $fld = $val->id_field_group(false, true);
        $this->assertSame(sql_db::TBL_USER_PREFIX . group_fields::FLD_ID, $fld, $test_name);
    }

    public function test_id_field_type(): void
    {
        $test_name = 'the id of a value with two phrases is a 64-bit integer';
        $usr = CfgSandboxFixture::user();
        $val = $this->value_pi($usr);
        $fld_typ = $val->id_field_type();
        $this->assertSame(sql_field_type::INT, $fld_typ, $test_name);

        $test_name = 'the id of a group with more than four phrases is a 512-bit key';
        $grp = CfgSandboxFixture::group($usr, range(1, group_id::PRIME_PHRASES_STD + 1));
        $fld_typ = $grp->id_field_type();
        $this->assertSame(sql_field_type::KEY_512, $fld_typ, $test_name);

        $test_name = 'the id of a group with more than sixteen phrases is a text';
        $grp_big = CfgSandboxFixture::group($usr, range(1, group_id::STANDARD_PHRASES + 1));
        $fld_typ = $grp_big->id_field_type();
        $this->assertSame(sql_field_type::TEXT, $fld_typ, $test_name);
    }

    public function test_id_or_lst(): void
    {
        $test_name = 'the id of a prime value are the phrase ids with the highest first and filled up with zeros';
        $usr = CfgSandboxFixture::user();
        $val = $this->value_pi($usr);
        $id_lst = $val->id_or_lst();
        $this->assertSame([word_names::PI_ID, words::MATH_ID, 0, 0], $id_lst, $test_name);

        $test_name = 'a value without group has only zeros as phrase ids';
        $val = new value($usr);
        $id_lst = $val->id_or_lst();
        $this->assertSame(array_fill(0, group_id::PRIME_PHRASES_STD, 0), $id_lst, $test_name);

        $test_name = 'the id of a group is the group id and not a list';
        $grp_id = new group_id();
        $exp = $grp_id->get_id_by_ids(range(1, group_id::PRIME_PHRASES_STD + 1));
        $grp = CfgSandboxFixture::group($usr, range(1, group_id::PRIME_PHRASES_STD + 1));
        $id = $grp->id_or_lst();
        $this->assertSame($exp, $id, $test_name);
    }

    public function test_grp_key_id(): void
    {
        $test_name = 'the table of a value is selected by the id of its group';
        $usr = CfgSandboxFixture::user();
        $grp_id = new group_id();
        $exp = $grp_id->get_id_by_ids([words::MATH_ID, word_names::PI_ID]);
        $val = $this->value_pi($usr);
        $key = $val->grp_key_id();
        $this->assertSame($exp, $key, $test_name);

        $test_name = 'a value without group has no group key';
        $val = new value($usr);
        $key = $val->grp_key_id();
        $this->assertSame(0, $key, $test_name);
    }

    public function test_is_default(): void
    {
        $test_name = 'a value without user row is the default for all users';
        $usr = CfgSandboxFixture::user();
        $val = $this->value_pi($usr);
        $this->assertTrue($val->is_default(), $test_name);

        $test_name = 'a value with a user row is not the default';
        $val->usr_cfg_id = words::MATH_ID;
        $this->assertFalse($val->is_default(), $test_name);
    }

    public function test_is_standard(): void
    {
        $test_name = 'a value that no user has changed is the standard';
        $usr = CfgSandboxFixture::user();
        $val = $this->value_pi($usr);
        $this->assertTrue($val->is_standard(), $test_name);

        $test_name = 'an excluded value is not the standard';
        $val->exclude();
        $this->assertFalse($val->is_standard(), $test_name);
    }

    public function test_is_exclusion_set(): void
    {
        $test_name = 'the exclusion of an excluded value is set';
        $val = $this->value_pi(CfgSandboxFixture::user());
        $val->exclude();
        $this->assertTrue($val->is_exclusion_set(), $test_name);

        $test_name = 'the exclusion of a value that was never excluded or included is not set';
        $val = $this->value_pi(CfgSandboxFixture::user());
        $this->assertFalse($val->is_exclusion_set(), $test_name);
    }

    public function test_set_excluded(): void
    {
        $test_name = 'the excluded flag of the database row excludes the value';
        $val = $this->value_pi(CfgSandboxFixture::user());
        $val->set_excluded(true);
        $is_excluded = $val->is_excluded();
        $this->assertTrue($is_excluded, $test_name);

        $test_name = 'an empty excluded field of the database row includes the value';
        $val->set_excluded(null);
        $is_excluded = $val->is_excluded();
        $this->assertFalse($is_excluded, $test_name);
    }

    public function test_has_translations(): void
    {
        $test_name = 'a group with a German translation has translations to save';
        $grp = CfgSandboxFixture::group(CfgSandboxFixture::user(), [words::MATH_ID, word_names::PI_ID]);
        $grp->trl_lst = new translation_list();
        $grp->trl_lst->add(new translation(languages::TRANSLATE_ID));
        $this->assertTrue($grp->has_translations(), $test_name);

        $test_name = 'a group without translations has nothing to save';
        $grp = CfgSandboxFixture::group(CfgSandboxFixture::user(), [words::MATH_ID, word_names::PI_ID]);
        $this->assertFalse($grp->has_translations(), $test_name);
    }

    public function test_is_named_obj(): void
    {
        $test_name = 'a group has a name';
        $grp = CfgSandboxFixture::group(CfgSandboxFixture::user(), [words::MATH_ID, word_names::PI_ID]);
        $this->assertTrue($grp->is_named_obj(), $test_name);

        $test_name = 'a value is identified by its group and not by a name';
        $val = $this->value_pi(CfgSandboxFixture::user());
        $this->assertFalse($val->is_named_obj(), $test_name);
    }

    public function test_fld_id(): void
    {
        $test_name = 'the id field of a group';
        $grp = CfgSandboxFixture::group(CfgSandboxFixture::user(), [words::MATH_ID, word_names::PI_ID]);
        $fld = $grp->fld_id(group::class);
        $this->assertSame(group_fields::FLD_ID, $fld, $test_name);

        $test_name = 'the id field follows the given class and not the object';
        $fld = $grp->fld_id(word::class);
        $this->assertSame(word_fields::FLD_ID, $fld, $test_name);
    }

    public function test_fld_name(): void
    {
        $test_name = 'the name field of a group';
        $grp = CfgSandboxFixture::group(CfgSandboxFixture::user(), [words::MATH_ID, word_names::PI_ID]);
        $fld = $grp->fld_name(group::class);
        $this->assertSame(group_fields::FLD_NAME, $fld, $test_name);

        $test_name = 'the name field follows the given class and not the object';
        $fld = $grp->fld_name(word::class);
        $this->assertSame(word_fields::FLD_NAME, $fld, $test_name);
    }

    public function test_db_ready(): void
    {
        $test_name = 'a value with group and user can be added to the database';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $val = $this->value_pi($usr);
        $this->assertTrue($val->db_ready($msg), $test_name);

        $test_name = 'a value without group cannot be added and the missing id is reported';
        $val = new value($usr);
        $is_ready = $val->db_ready($msg);
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertFalse($is_ready, $test_name);
        $this->assertSame(msg_id::VALUE_ID_MISSING, $err_id, $test_name);
    }

    public function test_id_used_msg(): void
    {
        $test_name = 'a value whose group is already used is reported';
        $usr = CfgSandboxFixture::user();
        $val = $this->value_pi($usr);
        $msg = $val->id_used_msg($this->value_pi($usr));
        $err_id = $msg->msg_var_lst[0][0];
        $this->assertSame(msg_id::NAME_ALREADY_EXISTS, $err_id, $test_name);

        $test_name = 'a used group stops the add of the value';
        $msg = $val->id_used_msg(new value($usr));
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_no_non_id_diff(): void
    {
        $test_name = 'a value with the same number has no difference to save';
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $val = $this->value_pi($usr);
        $std_val = $this->value_pi($usr);
        $this->assertTrue($val->no_non_id_diff($std_val, $msg), $test_name);

        $test_name = 'a value with another number has a difference to save';
        $std_val->set_number(self::E_SHORT);
        $this->assertFalse($val->no_non_id_diff($std_val, $msg), $test_name);
    }

    public function test_db_changed_sandbox_list(): void
    {
        $test_name = 'the exclusion of a value is a changed sandbox field';
        $usr = CfgSandboxFixture::user();
        $val = $this->value_pi($usr);
        $std_val = $this->value_pi($usr);
        $val->exclude();
        $fvt_lst = $val->db_changed_sandbox_list($std_val, new sql_type_list());
        $fld_lst = $fvt_lst->names();
        $this->assertSame([fields::FLD_EXCLUDED], $fld_lst, $test_name);

        $test_name = 'an unchanged value has no changed sandbox field';
        $fvt_lst = $std_val->db_changed_sandbox_list($std_val, new sql_type_list());
        $fld_lst = $fvt_lst->names();
        $this->assertSame([], $fld_lst, $test_name);
    }

    public function test_db_fields_all_sandbox(): void
    {
        $test_name = 'the sandbox fields of a value are the exclusion, the share and the protection';
        $val = $this->value_pi(CfgSandboxFixture::user());
        $exp = [fields::FLD_EXCLUDED, fields::FLD_SHARE, fields::FLD_PROTECT];
        $fld_lst = $val->db_fields_all_sandbox();
        $this->assertSame($exp, $fld_lst, $test_name);

        $test_name = 'the id of a group is no sandbox field, because a user cannot change it';
        $grp = CfgSandboxFixture::group(CfgSandboxFixture::user(), [words::MATH_ID, word_names::PI_ID]);
        $fld_lst = $grp->db_fields_all_sandbox();
        $this->assertNotContains(group_fields::FLD_ID, $fld_lst, $test_name);
    }

    public function test_row_mapper_usr(): void
    {
        $test_name = 'the share and the protection of the user row are set';
        global $sys;
        $usr = CfgSandboxFixture::user();
        $msg = new user_message($usr);
        $val = $this->value_pi($usr);
        $shr_id = $sys->typ_lst->shr_typ->id(share_types::PERSONAL);
        $db_row = [fields::FLD_SHARE => $shr_id, fields::FLD_PROTECT => protection_types::ADMIN_ID];
        $val->row_mapper_usr($db_row, $msg);
        $share_id = $val->share_id();
        $protection_id = $val->protection_id();
        $this->assertSame($shr_id, $share_id, $test_name);
        $this->assertSame(protection_types::ADMIN_ID, $protection_id, $test_name);

        $test_name = 'a user row without share and protection keeps both unset';
        $val = $this->value_pi($usr);
        $val->row_mapper_usr([], $msg);
        $share_id = $val->share_id();
        $this->assertNull($share_id, $test_name);
    }

    public function test_save_set_log_id(): void
    {
        $test_name = 'the change log of a prime value has the 64-bit id as row id';
        $usr = CfgSandboxFixture::user();
        $grp_id = new group_id();
        $exp = $grp_id->get_id_by_ids([words::MATH_ID, word_names::PI_ID]);
        $val = $this->value_pi($usr);
        $log = new change_values_prime($usr);
        $val->save_set_log_id($log);
        $this->assertSame($exp, $log->row_id, $test_name);

        $test_name = 'the change log of a value with more than four phrases has the text id as group id';
        $exp = $grp_id->get_id_by_ids(range(1, group_id::PRIME_PHRASES_STD + 1));
        $val = new value($usr);
        $val->set_grp(CfgSandboxFixture::group($usr, range(1, group_id::PRIME_PHRASES_STD + 1)));
        $log = new change_values_norm($usr);
        $val->save_set_log_id($log);
        $this->assertSame($exp, $log->group_id, $test_name);
    }

    public function test_save_set_log_id_group(): void
    {
        $test_name = 'the change log of a group with more than four phrases has the text id as group id';
        $usr = CfgSandboxFixture::user();
        $grp_id = new group_id();
        $exp = $grp_id->get_id_by_ids(range(1, group_id::PRIME_PHRASES_STD + 1));
        $grp = CfgSandboxFixture::group($usr, range(1, group_id::PRIME_PHRASES_STD + 1));
        $log = new change_values_norm($usr);
        $grp->save_set_log_id($log);
        $this->assertSame($exp, $log->group_id, $test_name);

        $test_name = 'the change log of a prime group has no group id, because the 64-bit id is the row id';
        $grp = CfgSandboxFixture::group($usr, [words::MATH_ID, word_names::PI_ID]);
        $log = new change_values_prime($usr);
        $grp->save_set_log_id($log);
        $this->assertNull($log->group_id, $test_name);
    }

    public function test_log_named_id_object(): void
    {
        $test_name = 'the change of a prime value is logged with the 64-bit key of the normal change log';
        $usr = CfgSandboxFixture::user();
        $val = $this->value_pi($usr);
        $log = $val->log_named_id_object();
        $log_class = $log::class;
        $this->assertSame(change::class, $log_class, $test_name);

        $test_name = 'the change of a value with more than four phrases is logged with the text key';
        $val = new value($usr);
        $val->set_grp(CfgSandboxFixture::group($usr, range(1, group_id::PRIME_PHRASES_STD + 1)));
        $log = $val->log_named_id_object();
        $log_class = $log::class;
        $this->assertSame(changes_norm::class, $log_class, $test_name);
    }

    public function test_log_value_object(): void
    {
        $test_name = 'the number of a prime value is logged in the prime value changes';
        $usr = CfgSandboxFixture::user();
        $val = $this->value_pi($usr);
        $log = $val->log_value_object();
        $log_class = $log::class;
        $this->assertSame(change_values_prime::class, $log_class, $test_name);

        $test_name = 'the number of a value with more than four phrases is logged in the normal value changes';
        $val = new value($usr);
        $val->set_grp(CfgSandboxFixture::group($usr, range(1, group_id::PRIME_PHRASES_STD + 1)));
        $log = $val->log_value_object();
        $log_class = $log::class;
        $this->assertSame(change_values_norm::class, $log_class, $test_name);
    }

    /**
     * @param user $usr the user who has added the value
     * @return value pi with the two decimals of PI_SHORT for the group of the words mathematics and pi
     */
    private function value_pi(user $usr): value
    {
        $val = new value($usr);
        $val->set_grp(CfgSandboxFixture::group($usr, [words::MATH_ID, word_names::PI_ID]));
        $val->set_number(self::PI_SHORT);
        return $val;
    }

}
