<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_db;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;

/**
 * the delete by the owner of an object that another user has changed: only a user who may read the object gets it
 * the database is replaced by a connection that returns the rows of the test and remembers the writes
 */
final class CfgSandboxDelTest extends TestCase
{
    // the names of the sql functions that write, without the digits for the changed fields
    private const string DEL_USER_ROW = 'source_delete_log_user';
    private const string DEL_SOURCE = 'source_delete_log';
    private const string NEW_OWNER = 'source_update_log';
    private const string EXCLUDE = 'source_insert_log_user';
    private const string DEL_VALUE_USER_ROW = 'value_prime_p1_delete_log_user';
    private const string DEL_VALUE_EXCLUDED = 'value_prime_p1_delete_excluded_user';
    private const string DEL_VALUE = 'value_prime_p1_delete_log';
    private const string UPDATE_VALUE = 'value_prime_p1_update_log';

    private const string LAST_UPDATE = '2027-01-01 12:00:00';

    private mixed $sys_keep = null;
    private mixed $db_keep = null;
    private mixed $mtr_keep = null;
    private user $owner;

    protected function setUp(): void
    {
        global $sys;
        global $db_con;
        global $mtr;
        $this->sys_keep = $sys ?? null;
        $this->db_keep = $db_con ?? null;
        $this->mtr_keep = $mtr ?? null;
        CfgSandboxFixture::set_system_cache();
        // for the class name in the message that the source is only excluded
        $mtr = new Translator();
        $this->owner = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        global $db_con;
        global $mtr;
        $sys = $this->sys_keep;
        $db_con = $this->db_keep;
        $mtr = $this->mtr_keep;
    }

    public function test_del_private_of_unreadable_user(): void
    {
        $test_name = 'a private source is deleted with the user row of a user who may not read it';
        $msg = new user_message($this->owner);
        $writes = $this->del_source(share_types::PRIVATE, user_profiles::EMAIL, $msg);
        $this->assertSame([self::DEL_USER_ROW, self::DEL_SOURCE], $writes, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);
    }

    public function test_del_private_of_admin(): void
    {
        $test_name = 'a private source goes to the admin who has changed it, because an admin may read it';
        $msg = new user_message($this->owner);
        $writes = $this->del_source(share_types::PRIVATE, user_profiles::ADMIN, $msg);
        $this->assertSame([self::NEW_OWNER, self::DEL_USER_ROW, self::EXCLUDE], $writes, $test_name);
    }

    public function test_del_public(): void
    {
        $test_name = 'a public source goes to any user who has changed it';
        $msg = new user_message($this->owner);
        $writes = $this->del_source(share_types::PUBLIC, user_profiles::EMAIL, $msg);
        $this->assertSame([self::NEW_OWNER, self::DEL_USER_ROW, self::EXCLUDE], $writes, $test_name);
    }

    public function test_del_private_with_user_row_left(): void
    {
        $test_name = 'a private source is neither deleted nor handed over if the user row is still there';
        $msg = new user_message($this->owner);
        $writes = $this->del_source(share_types::PRIVATE, user_profiles::EMAIL, $msg, true);
        $this->assertSame([self::DEL_USER_ROW], $writes, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_del_private_value(): void
    {
        $test_name = 'a private value is deleted with the user row of a user who may not read it';
        $msg = new user_message($this->owner);
        $writes = $this->del_value(share_types::PRIVATE, $msg);
        $this->assertSame([self::DEL_VALUE_USER_ROW, self::DEL_VALUE_EXCLUDED, self::DEL_VALUE], $writes, $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'a private value is neither deleted nor handed over if the user row is still there';
        $msg = new user_message($this->owner);
        $writes = $this->del_value(share_types::PRIVATE, $msg, true);
        $this->assertSame([self::DEL_VALUE_USER_ROW], $writes, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);

        $test_name = 'a public value goes to any user who has changed it';
        $msg = new user_message($this->owner);
        $writes = $this->del_value(share_types::PUBLIC, $msg);
        $this->assertNotContains(self::DEL_VALUE, $writes, $test_name);
    }

    public function test_del_excluded_user_rows(): void
    {
        $test_name = 'the delete of a value removes the exclusions of all users, because else a value that is added again is hidden';
        $msg = new user_message($this->owner);
        $val = $this->saved_value(share_types::PUBLIC, $msg);
        $sql = $val->sql_delete(new sql_creator(), $msg, new sql_type_list([sql_type::USER, sql_type::EXCLUDE]))->sql;
        $this->assertStringContainsString(fields::FLD_EXCLUDED . ' = 1', $sql, $test_name);
        $this->assertStringNotContainsString(user_db::FLD_ID, $sql, $test_name);
        $this->assertStringNotContainsString(source_fields::FLD_ID, $sql, $test_name);

        $test_name = '... but the delete of one user row names the user and the source';
        $sql = $val->sql_delete(new sql_creator(), $msg, new sql_type_list([sql_type::USER]))->sql;
        $this->assertStringContainsString(user_db::FLD_ID, $sql, $test_name);
        $this->assertStringContainsString(source_fields::FLD_ID, $sql, $test_name);
    }

    public function test_removed_source_of_value(): void
    {
        $test_name = 'a removed source is saved as unset, because the database has no source with the id zero';
        $msg = new user_message($this->owner);
        $db_val = $this->saved_value(share_types::PUBLIC, $msg);
        $db_val->set_source_id(sources::SIB_ID);
        $val = $this->saved_value(share_types::PUBLIC, $msg);
        $fvt_lst = $val->db_fields_changed($db_val, $msg);
        $this->assertTrue($fvt_lst->has_name(source_fields::FLD_ID), $test_name);
        $this->assertNull($fvt_lst->get_id(source_fields::FLD_ID), $test_name);
        $this->assertSame(sources::SIB_ID, $fvt_lst->get_old_id(source_fields::FLD_ID), $test_name);

        $test_name = '... but an added source is saved with its id';
        $fvt_lst = $db_val->db_fields_changed($val, $msg);
        $this->assertSame(sources::SIB_ID, $fvt_lst->get_id(source_fields::FLD_ID), $test_name);
    }

    public function test_save_share_of_value(): void
    {
        global $sys;
        global $db_con;
        $public_id = $sys->typ_lst->shr_typ->id(share_types::PUBLIC);

        $test_name = 'the owner can make a private value public again';
        $msg = new user_message($this->owner);
        $val = $this->saved_value(share_types::PRIVATE, $msg);
        $val->set_share_id($public_id);
        $val->save($msg);
        $this->assertContains(self::UPDATE_VALUE, $db_con->writes, $test_name);

        $test_name = 'a value that is already public is not written again';
        $msg = new user_message($this->owner);
        $val = $this->saved_value(share_types::PUBLIC, $msg);
        $val->set_share_id($public_id);
        $val->save($msg);
        $this->assertNotContains(self::UPDATE_VALUE, $db_con->writes, $test_name);
    }

    /**
     * @param string $share the code id of the share type of the value
     * @param user_message $msg with the owner as the requesting user
     * @param bool $is_stuck true if the user row of the other user is still there after its delete
     * @return array the writes of the delete by the owner
     */
    private function del_value(string $share, user_message $msg, bool $is_stuck = false): array
    {
        global $db_con;
        $val = $this->saved_value($share, $msg, $is_stuck);
        $val->del($msg);
        return $db_con->writes;
    }

    /**
     * @param string $share the code id of the share type of the value in the database
     * @param user_message $msg with the owner as the requesting user
     * @param bool $is_stuck true if the user row of the other user is still there after its delete
     * @return value the value of the owner as loaded from the connection without database, which is set by this function
     */
    private function saved_value(string $share, user_message $msg, bool $is_stuck = false): value
    {
        global $sys;
        global $db_con;
        $val = new value($this->owner, null, CfgSandboxFixture::group($this->owner, [words::MATH_ID]));
        $val_row = array_fill_keys(value_db::FLD_NAMES_NUM_USR, null);
        $val_row[$val->id_field()[0]] = words::MATH_ID;
        $val_row[value_fields::FLD_VALUE] = values::PI_LONG;
        $val_row[fields::FLD_LAST_UPDATE] = self::LAST_UPDATE;
        $val_row[fields::FLD_SHARE] = $sys->typ_lst->shr_typ->id($share);
        $val_row[user_db::FLD_ID] = $this->owner->id();
        $db_con = $this->connection($val_row, $this->other_user_row(user_profiles::EMAIL), $is_stuck);
        $val->load_by_id($val->id(), $msg);
        return $val;
    }

    /**
     * @param string $profile the code id of the profile of the other user
     * @return array the database row of the other user
     */
    private function other_user_row(string $profile): array
    {
        global $sys;
        return [
            user_db::FLD_ID => users::SYSTEM_TEST_NORMAL_ID,
            user_db::FLD_NAME => users::SYSTEM_TEST_NORMAL_NAME,
            user_db::FLD_PROFILE => $sys->typ_lst->usr_pro->id($profile)
        ];
    }

    /**
     * @param string $share the code id of the share type of the source
     * @param string $profile the code id of the profile of the other user who has changed the source
     * @param user_message $msg with the owner as the requesting user
     * @param bool $is_stuck true if the user row of the other user is still there after its delete
     * @return array the writes of the delete by the owner
     */
    private function del_source(string $share, string $profile, user_message $msg, bool $is_stuck = false): array
    {
        global $sys;
        global $db_con;
        $src_row = [
            source_fields::FLD_ID => sources::SIB_ID,
            source_fields::FLD_NAME => sources::SIB,
            source_fields::FLD_TYPE => null,
            fields::FLD_CODE_ID => null,
            fields::FLD_USAGE => null,
            fields::FLD_URL => null,
            fields::FLD_DOI => null,
            fields::FLD_DESCRIPTION => null,
            fields::FLD_SHARE => $sys->typ_lst->shr_typ->id($share),
            user_db::FLD_ID => $this->owner->id()
        ];
        $db_con = $this->connection($src_row, $this->other_user_row($profile), $is_stuck);
        $src = new source($this->owner);
        $src->set(sources::SIB_ID, sources::SIB);
        $src->del($msg);
        return $db_con->writes;
    }

    /**
     * @param array $src_row the row of the source or value
     * @param array $usr_row the row of the other user, who has a user row of the object until it is deleted
     * @param bool $is_stuck true if the user row is still there after its delete
     * @return sql_db the connection without database, which remembers the writes
     */
    private function connection(array $src_row, array $usr_row, bool $is_stuck): sql_db
    {
        return new class($src_row, $usr_row, $is_stuck) extends sql_db {
            public array $writes = [];
            private bool $has_usr_row = true;

            function __construct(
                private readonly array $src_row,
                private readonly array $usr_row,
                private readonly bool  $is_stuck
            )
            {
                parent::__construct();
            }

            // the database users are not defined without the env file
            function use_role(string $role): void
            {
            }

            function get1(sql_par $qp, user_message $msg, string $debug_txt = ''): array|false|null
            {
                if (str_contains($qp->name, 'changer')) {
                    $result = $this->has_usr_row ? $this->usr_row : null;
                } elseif (str_starts_with($qp->name, 'user_')) {
                    $result = $this->usr_row;
                } else {
                    $result = $this->src_row;
                }
                return $result;
            }

            function get(sql_par $qp, user_message $msg, string $debug_txt = ''): array|false
            {
                return [];
            }

            function delete(sql_par $qp, string $description, user_message $msg): bool
            {
                $this->note($qp->name);
                $this->has_usr_row = $this->is_stuck;
                return true;
            }

            function update(sql_par $qp, string $description, user_message $msg): bool
            {
                $this->note($qp->name);
                return true;
            }

            function insert(
                sql_par      $qp,
                string       $description,
                user_message $msg,
                sql_message  $sql_msg = new sql_message(),
                bool         $usr_tbl = false,
                bool         $is_val = false
            ): bool
            {
                $this->note($qp->name);
                return true;
            }

            // only the writes of the source or value and not e.g. of the last used source or the calculation job
            private function note(string $sql_name): void
            {
                if (preg_match('/^(source|value)_/', $sql_name) === 1) {
                    $this->writes[] = preg_replace('/_\d+/', '', $sql_name);
                }
            }
        };
    }
}
