<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\system_object;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_list;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\library;

final class CfgUserListTest extends TestCase
{
    // the names of the system and the admin user as name_lst shows them
    private const string NAMES_SYSTEM_ADMIN = users::SYSTEM_NAME . library::SEPARATOR . users::SYSTEM_ADMIN_NAME;

    // the system object of the request, which a test replaces by its own
    private mixed $sys_before = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_before = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_before;
    }

    /**
     * @return user_list with the system and the admin user, each with its database id as the list key
     */
    private function system_user_list(): user_list
    {
        $usr_sys = new user(users::SYSTEM_NAME, users::SYSTEM_EMAIL);
        $usr_sys->id = users::SYSTEM_ID;
        $usr_sys->code_id = users::SYSTEM_CODE_ID;
        $usr_admin = new user(users::SYSTEM_ADMIN_NAME, users::SYSTEM_ADMIN_EMAIL);
        $usr_admin->id = users::SYSTEM_ADMIN_ID;
        $usr_admin->code_id = users::SYSTEM_ADMIN_CODE_ID;
        $usr_lst = new user_list();
        $usr_lst->lst = [users::SYSTEM_ID => $usr_sys, users::SYSTEM_ADMIN_ID => $usr_admin];
        return $usr_lst;
    }

    public function test_emails(): void
    {
        $test_name = 'the emails of the users are listed';
        $usr_lst = $this->system_user_list();
        $emails = $usr_lst->emails();
        $this->assertSame([users::SYSTEM_EMAIL, users::SYSTEM_ADMIN_EMAIL], $emails, $test_name);

        $test_name = 'an empty user list has no emails';
        $usr_lst = new user_list();
        $emails = $usr_lst->emails();
        $this->assertSame([], $emails, $test_name);
    }

    public function test_get_by_id(): void
    {
        $test_name = 'a user is found by its id';
        $usr_lst = $this->system_user_list();
        $usr = $usr_lst->get_by_id(users::SYSTEM_ADMIN_ID);
        $usr_name = $usr->name;
        $this->assertSame(users::SYSTEM_ADMIN_NAME, $usr_name, $test_name);

        // a busy log writer only counts the info about the missing user, so that it needs no database
        $test_name = 'an unknown id finds no user and is logged';
        global $sys;
        $sys = new system_object(self::class);
        $sys->log_writing = true;
        $usr_lst = $this->system_user_list();
        $usr = $usr_lst->get_by_id(users::SYSTEM_TEST_ID);
        $log_cnt = $sys->log_dropped;
        $this->assertNull($usr, $test_name);
        $this->assertSame(1, $log_cnt, $test_name);
    }

    public function test_set_hash(): void
    {
        $test_name = 'the hash links the code id to the user';
        $usr_lst = $this->system_user_list();
        $usr_lst->set_hash();
        $hash = $usr_lst->code_id_hash;
        $usr = $usr_lst->get_by_code_id(users::SYSTEM_ADMIN_CODE_ID);
        $usr_name = $usr->name;
        $this->assertSame([
            users::SYSTEM_CODE_ID => users::SYSTEM_ID,
            users::SYSTEM_ADMIN_CODE_ID => users::SYSTEM_ADMIN_ID
        ], $hash, $test_name);
        $this->assertSame(users::SYSTEM_ADMIN_NAME, $usr_name, $test_name);

        $test_name = 'the hash of an empty list drops an outdated entry';
        $usr_lst = new user_list();
        $usr_lst->code_id_hash = [users::SYSTEM_CODE_ID => users::SYSTEM_ID];
        $usr_lst->set_hash();
        $hash = $usr_lst->code_id_hash;
        $this->assertSame([], $hash, $test_name);
    }

    public function test_name_lst(): void
    {
        $test_name = 'the names of the users are shown as one text';
        $usr_lst = $this->system_user_list();
        $txt = $usr_lst->name_lst();
        $this->assertSame(self::NAMES_SYSTEM_ADMIN, $txt, $test_name);

        $test_name = 'an empty user list shows no name';
        $usr_lst = new user_list();
        $txt = $usr_lst->name_lst();
        $this->assertSame('', $txt, $test_name);
    }

    public function test_load_fallback(): void
    {
        $test_name = 'the fallback list has the system and the admin user';
        global $sys;
        $sys = new system_object(self::class);
        $sys->typ_lst->usr_pro->load_dummy();
        $usr_lst = new user_list();
        $usr_lst->load_fallback();
        $names = $usr_lst->names();
        $this->assertSame([users::SYSTEM_NAME, users::SYSTEM_ADMIN_NAME], $names, $test_name);

        $test_name = 'the fallback drops the users of the list';
        $usr_test = new user(users::SYSTEM_TEST_NAME, users::SYSTEM_TEST_EMAIL);
        $usr_lst = new user_list();
        $usr_lst->lst = [users::SYSTEM_TEST_ID => $usr_test];
        $usr_lst->load_fallback();
        $names = $usr_lst->names();
        $this->assertNotContains(users::SYSTEM_TEST_NAME, $names, $test_name);
    }

}
