<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\phrase_data;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_db;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;

/**
 * the private word or value of the owner from the view of the owner and of another user, who may have an own number
 * the database is replaced by a connection that returns the rows of the test and remembers the writes
 */
final class CfgPrivateShareTest extends TestCase
{
    private const float OWN_NUMBER = 42.0;
    private const string LAST_UPDATE = '2027-01-01 12:00:00';
    private const string OWNER_TEXT = 'the description of the owner';
    // not a name of a system test word, because these are reserved
    private const string WORD_NAME = 'word of the owner';
    private const string READ_ERROR = 'the user row cannot be read';

    private mixed $sys_keep = null;
    private mixed $db_keep = null;
    private mixed $mtr_keep = null;
    private user $owner;
    private user $other;

    protected function setUp(): void
    {
        global $sys;
        global $db_con;
        global $mtr;
        $this->sys_keep = $sys ?? null;
        $this->db_keep = $db_con ?? null;
        $this->mtr_keep = $mtr ?? null;
        CfgSandboxFixture::set_system_cache();
        $mtr = new Translator();
        $this->owner = CfgSandboxFixture::user();
        $this->other = new user();
        $this->other->set(users::SYSTEM_TEST_NORMAL_ID, users::SYSTEM_TEST_NORMAL_NAME);
        $this->other->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::EMAIL);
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

    public function test_own_number_of_private_value(): void
    {
        $test_name = 'the other user sees the own number, but neither the source nor the share type of the owner';
        $msg = new user_message($this->other);
        $val = $this->loaded_value($this->other, share_types::PRIVATE, self::OWN_NUMBER, $msg);
        $val->grp()->description = self::OWNER_TEXT;
        $val->grp()->set_owner_id($this->owner->id());
        $this->assertSame(sources::SIB_ID, $val->source_id(), 'the loaded value has the source of the owner');
        $this->assertTrue($val->reduce_to_readable($this->other, $msg), $test_name);
        $api_json = $val->api_json_array([], $msg, $this->other);
        $this->assertSame(self::OWN_NUMBER, $api_json[json_fields::NUMBER], $test_name);
        $this->assertArrayNotHasKey(json_fields::SOURCE_ID, $api_json, $test_name);
        $this->assertArrayNotHasKey(json_fields::SHARE, $api_json, $test_name);
        $this->assertArrayNotHasKey(json_fields::DESCRIPTION, $api_json, $test_name);

        $test_name = 'a second check does not change the reduced value';
        $this->assertTrue($val->reduce_to_readable($this->other, $msg), $test_name);
        $this->assertSame(self::OWN_NUMBER, $val->get_value(), $test_name);

        $test_name = 'the other user does not see the number of the owner if only e.g. the source is an own one';
        $val = $this->loaded_value($this->other, share_types::PRIVATE, null, $msg);
        $this->assertFalse($val->reduce_to_readable($this->other, $msg), $test_name);
        $this->assertNull($val->get_value(), $test_name);

        $test_name = 'the owner sees all fields of the private value';
        $val = $this->loaded_value($this->owner, share_types::PRIVATE, null, $msg);
        $this->assertTrue($val->reduce_to_readable($this->owner, $msg), $test_name);
        $this->assertSame(values::PI_LONG, $val->get_value(), $test_name);
        $this->assertSame(sources::SIB_ID, $val->source_id(), $test_name);

        $test_name = 'the other user still sees the source of a public value';
        $val = $this->loaded_value($this->other, share_types::PUBLIC, self::OWN_NUMBER, $msg);
        $this->assertTrue($val->reduce_to_readable($this->other, $msg), $test_name);
        $this->assertSame(sources::SIB_ID, $val->source_id(), $test_name);
    }

    public function test_lists_with_private_value(): void
    {
        $test_name = 'a value list shows only the own number of the other user';
        $msg = new user_message($this->other);
        $val_lst = new value_list($this->other);
        $val_lst->add($this->loaded_value($this->other, share_types::PRIVATE, self::OWN_NUMBER, $msg));
        $val_lst->filter_readable_by($this->other, $msg);
        $this->assertSame(1, $val_lst->count(), $test_name);
        $this->assertSame(self::OWN_NUMBER, $val_lst->lst()[0]->get_value(), $test_name);
        $this->assertSame(0, $val_lst->lst()[0]->source_id(), $test_name);

        $test_name = 'a value list does not show a private value without own number';
        $val_lst = new value_list($this->other);
        $val_lst->add($this->loaded_value($this->other, share_types::PRIVATE, null, $msg));
        $val_lst->filter_readable_by($this->other, $msg);
        $this->assertSame(0, $val_lst->count(), $test_name);

        $test_name = 'a figure list shows only the own number of the other user';
        $fig_lst = new figure_list($this->other);
        $fig_lst->set_lst([$this->loaded_value($this->other, share_types::PRIVATE, self::OWN_NUMBER, $msg)->figure()]);
        $fig_lst->filter_readable_by($this->other, $msg);
        $this->assertSame(self::OWN_NUMBER, $fig_lst->lst()[0]->number(), $test_name);

        $test_name = 'a private value that is not shown is no problem to report';
        $this->assertTrue($msg->is_ok(), $test_name);
    }

    public function test_lists_report_failed_read(): void
    {
        global $db_con;

        $test_name = 'a value list without the own number names the failed read of the own number';
        $msg = new user_message($this->other);
        $val_lst = new value_list($this->other);
        $val_lst->add($this->loaded_value($this->other, share_types::PRIVATE, self::OWN_NUMBER, $msg));
        $db_con->own_row_error = self::READ_ERROR;
        $val_lst->filter_readable_by($this->other, $msg);
        $this->assertSame(0, $val_lst->count(), $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
        $this->assertStringContainsString(self::READ_ERROR, $msg->all_message_text(), $test_name);

        $test_name = '... and a figure list too';
        $msg = new user_message($this->other);
        $fig_lst = new figure_list($this->other);
        $fig_lst->set_lst([$this->loaded_value($this->other, share_types::PRIVATE, self::OWN_NUMBER, $msg)->figure()]);
        $db_con->own_row_error = self::READ_ERROR;
        $fig_lst->filter_readable_by($this->other, $msg);
        $this->assertSame(0, $fig_lst->count(), $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
        $this->assertStringContainsString(self::READ_ERROR, $msg->all_message_text(), $test_name);
    }

    public function test_save_own_number_of_private_value(): void
    {
        global $db_con;
        global $sys;
        $public_id = $sys->typ_lst->shr_typ->id(share_types::PUBLIC);

        $test_name = 'the other user can save the same number as the owner, who has it private';
        $msg = new user_message($this->other);
        $this->loaded_value($this->other, share_types::PRIVATE, null, $msg, false);
        $val = $this->new_value(values::PI_LONG);
        $val->save($msg);
        $this->assertCount(1, $db_con->value_writes(), $test_name);

        $test_name = 'the other user cannot make the value of the owner public';
        $this->loaded_value($this->other, share_types::PRIVATE, null, $msg, false);
        $val = $this->new_value(self::OWN_NUMBER);
        $val->set_share_id($public_id);
        $val->save($msg);
        $this->assertContains(self::OWN_NUMBER, $db_con->value_writes()[0]->par, $test_name);
        $this->assertStringNotContainsString(fields::FLD_SHARE, $db_con->value_writes()[0]->sql, $test_name);

        // the user row exists, because only an update logs the old number
        $test_name = 'the change log of the other user does not get the number of the owner';
        $this->loaded_value($this->other, share_types::PRIVATE, null, $msg);
        $val = $this->new_value(self::OWN_NUMBER);
        $val->save($msg);
        $this->assertContains(self::OWN_NUMBER, $db_con->value_writes()[0]->par, $test_name);
        $this->assertNotContains(values::PI_LONG, $db_con->value_writes()[0]->par, $test_name);

        $test_name = '... but if the value is public the change log names the number that the user has seen';
        $this->loaded_value($this->other, share_types::PUBLIC, null, $msg);
        $val = $this->new_value(self::OWN_NUMBER);
        $val->save($msg);
        $this->assertContains(values::PI_LONG, $db_con->value_writes()[0]->par, $test_name);
        $this->assertTrue($msg->is_ok(), $msg->all_message_text());
    }

    public function test_user_row_never_public(): void
    {
        global $sys;
        $public_id = $sys->typ_lst->shr_typ->id(share_types::PUBLIC);
        $personal_id = $sys->typ_lst->shr_typ->id(share_types::PERSONAL);
        $msg = new user_message($this->other);
        $val = $this->new_value(self::OWN_NUMBER);
        $val->set_share_id($public_id);
        $db_val = $this->new_value(self::OWN_NUMBER);
        $db_val->set_share_id($personal_id);

        $test_name = 'public is unset in the user row, so that the owner can still make the value private';
        $fvt_lst = $val->db_fields_changed($db_val, $msg, new sql_type_list([sql_type::USER]));
        $this->assertContains(fields::FLD_SHARE, $fvt_lst->names(), $test_name);
        $this->assertNull($fvt_lst->get_value(fields::FLD_SHARE), $test_name);

        $test_name = 'public is saved in the standard row of the owner';
        $fvt_lst = $val->db_fields_changed($db_val, $msg);
        $this->assertSame($public_id, $fvt_lst->get_value(fields::FLD_SHARE), $test_name);
    }

    /**
     * @param float $number the number that the other user enters
     * @return value of the other user as created from the input, so without the fields of the database
     */
    private function new_value(float $number): value
    {
        return new value($this->other, $number, CfgSandboxFixture::group($this->other, [words::MATH_ID]));
    }

    public function test_save_share_of_word(): void
    {
        global $db_con;
        global $sys;
        $public_id = $sys->typ_lst->shr_typ->id(share_types::PUBLIC);

        $test_name = 'the owner can make a private word public again';
        $wrd = $this->saved_word($this->owner, share_types::PRIVATE, $public_id);
        $this->assertTrue($wrd->is_readable_by($this->other), $test_name);
        $this->assertCount(1, $db_con->word_writes(), $test_name);
        $this->assertStringContainsString(fields::FLD_SHARE, $db_con->word_writes()[0]->sql, $test_name);

        $test_name = 'a word that is already public is not written again';
        $this->saved_word($this->owner, share_types::PUBLIC, $public_id);
        $this->assertSame([], $db_con->word_writes(), $test_name);

        $test_name = 'the other user cannot make the word of the owner public for the own view';
        $this->saved_word($this->other, share_types::PRIVATE, $public_id);
        $this->assertSame([], $db_con->word_writes(), $test_name);
    }

    public function test_phrase_data_requested_id(): void
    {
        global $db_con;
        $phd = new phrase_data();
        $by_name = [url_var::NAME => self::WORD_NAME];
        $row = $this->word_row(share_types::PRIVATE);
        $db_con = $this->connection($row, $row, []);

        $test_name = 'the owner selects the private word by the name';
        $msg = new user_message($this->owner);
        $this->assertSame(words::MATH_ID, $phd->requested_id($by_name, $msg), $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'the private word is not found by another user';
        $msg = new user_message($this->other);
        $this->assertNull($phd->requested_id($by_name, $msg), $test_name);
        $private_txt = $msg->all_message_text();
        $this->assertStringContainsString(self::WORD_NAME, $private_txt, $test_name);

        $test_name = '... with the same message as for a name that no phrase has';
        $db_con = $this->connection([], [], []);
        $msg = new user_message($this->other);
        $this->assertNull($phd->requested_id($by_name, $msg), $test_name);
        $this->assertSame($private_txt, $msg->all_message_text(), $test_name);

        $test_name = 'the id is used if the request has an id and a name';
        $msg = new user_message($this->other);
        $by_id = [url_var::ID => (string)-words::MATH_ID, url_var::NAME => self::WORD_NAME];
        $this->assertSame(-words::MATH_ID, $phd->requested_id($by_id, $msg), $test_name);

        $test_name = 'a list is neither a name nor an id';
        $this->assertSame(0, $phd->requested_id([url_var::NAME => [self::WORD_NAME]], $msg), $test_name);
        $this->assertSame(0, $phd->requested_id([url_var::ID => [(string)words::MATH_ID]], $msg), $test_name);
        $this->assertTrue($msg->is_ok(), $test_name);
    }

    /**
     * @param user $usr the user who loads the value
     * @param string $share the code id of the share type that the owner has saved
     * @param float|null $own_number the number in the user row of the other user or null for a user row without number
     * @param user_message $msg to report a problem of the load
     * @param bool $has_own false if the other user has no user row
     * @return value as loaded from the connection, which is set by this function
     */
    private function loaded_value(user $usr, string $share, ?float $own_number, user_message $msg, bool $has_own = true): value
    {
        global $sys;
        global $db_con;
        $is_other = ($usr->id() == $this->other->id());
        $val = new value($usr, null, CfgSandboxFixture::group($usr, [words::MATH_ID]));
        $std_row = array_fill_keys(value_db::FLD_NAMES_NUM_USR, null);
        $std_row[$val->id_field()[0]] = words::MATH_ID;
        $std_row[value_fields::FLD_VALUE] = values::PI_LONG;
        $std_row[source_fields::FLD_ID] = sources::SIB_ID;
        $std_row[fields::FLD_LAST_UPDATE] = self::LAST_UPDATE;
        $std_row[fields::FLD_SHARE] = $sys->typ_lst->shr_typ->id($share);
        $std_row[user_db::FLD_ID] = $this->owner->id();
        $own_row = array_fill_keys(value_fields::ALL_NAMES, null);
        $own_row[value_fields::FLD_VALUE] = $own_number;
        // the query uses the field of the owner if the user row does not have it
        $row = $std_row;
        if ($is_other and $has_own) {
            $row[value_fields::FLD_VALUE] = $own_number ?? values::PI_LONG;
            $row[sandbox::FLD_CHANGE_USER] = $usr->id();
        }
        $db_con = $this->connection($std_row, $row, $own_row);
        $val->load_by_id($val->id(), $msg);
        return $val;
    }

    /**
     * @param user $usr the user who saves the word
     * @param string $share the code id of the share type that the owner has saved
     * @param int $new_share_id the share type that the user saves
     * @return word after the save to the connection, which is set by this function
     */
    private function saved_word(user $usr, string $share, int $new_share_id): word
    {
        global $db_con;
        $msg = new user_message($usr);
        $row = $this->word_row($share);
        $db_con = $this->connection($row, $row, []);
        $wrd = new word($usr);
        $wrd->load_by_id(words::MATH_ID, $msg);
        $wrd->set_share_id($new_share_id);
        $wrd->save($msg);
        return $wrd;
    }

    /**
     * @param string $share the code id of the share type that the owner has saved
     * @return array the database row of the word of the owner
     */
    private function word_row(string $share): array
    {
        global $sys;
        $row = array_fill_keys(array_merge(word_db::FLD_NAMES, word_db::FLD_NAMES_USR, word_db::FLD_NAMES_NUM_USR), null);
        $row[word_fields::FLD_ID] = words::MATH_ID;
        $row[word_fields::FLD_NAME] = self::WORD_NAME;
        $row[fields::FLD_SHARE] = $sys->typ_lst->shr_typ->id($share);
        $row[user_db::FLD_ID] = $this->owner->id();
        return $row;
    }

    /**
     * @param array $std_row the standard row, which is the row of the owner
     * @param array $row the row as the query for the user returns it
     * @param array $own_row the fields of the user row
     * @return sql_db the connection without database, which remembers the writes
     */
    private function connection(array $std_row, array $row, array $own_row): sql_db
    {
        return new class($std_row, $row, $own_row) extends sql_db {
            private array $writes = [];
            // the message of a failed read of the user row or an empty text if the read works
            public string $own_row_error = '';

            function __construct(
                private readonly array $std_row,
                private readonly array $row,
                private readonly array $own_row
            )
            {
                parent::__construct();
            }

            function value_writes(): array
            {
                return $this->writes_of('value_');
            }

            function word_writes(): array
            {
                return $this->writes_of('word_');
            }

            // without the writes of e.g. the calculation job
            private function writes_of(string $prefix): array
            {
                return array_values(array_filter($this->writes, fn($qp) => str_starts_with($qp->name, $prefix)));
            }

            // the database users are not defined without the env file
            function use_role(string $role): void
            {
            }

            function get1(sql_par $qp, user_message $msg, string $debug_txt = ''): array|false|null
            {
                if (str_contains($qp->name, 'changer')) {
                    $result = null;
                } elseif (str_contains($qp->name, 'usr_cfg') and $this->own_row_error != '') {
                    // like sql_db, which returns false and not null if the read fails
                    $msg->add_message_text($this->own_row_error);
                    $result = false;
                } elseif (str_contains($qp->name, 'usr_cfg')) {
                    $result = $this->own_row;
                } elseif (str_starts_with($qp->name, 'source_')) {
                    $result = null;
                } elseif (str_contains($qp->name, '_norm')) {
                    $result = $this->std_row;
                } else {
                    $result = $this->row;
                }
                return $result;
            }

            function get(sql_par $qp, user_message $msg, string $debug_txt = ''): array|false
            {
                return [];
            }

            function delete(sql_par $qp, string $description, user_message $msg): bool
            {
                $this->writes[] = $qp;
                return true;
            }

            function update(sql_par $qp, string $description, user_message $msg): bool
            {
                $this->writes[] = $qp;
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
                $this->writes[] = $qp;
                return true;
            }
        };
    }
}
