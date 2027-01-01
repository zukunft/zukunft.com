<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebUserTest extends TestCase
{
    // a password field of an api message, which the frontend user must never hold
    private const string PASSWORD_SENT = 'not for the frontend';
    // the json field of the password, which json_fields does not name, because the api never sends it
    private const string JSON_PASSWORD = 'password';
    // the row ids of the developer and the test profile in user_profiles.csv, which have no const
    private const int PROFILE_DEV_ID = 14;
    private const int PROFILE_TEST_ID = 17;
    // the term id of the word Pi, because a word has the odd term id of twice its id minus one
    private const int PI_TERM_ID = word_names::PI_ID * 2 - 1;
    // the texts of the activation form with the message ids of the translator of this test
    private const string BUTTON_ACTIVATE = msg_id::ACTIVATE_SUBMIT->value;
    private const string ERR_ACTIVATE_NO_USER = msg_id::ACTIVATE_ERR_MISSING_ID->value;
    // the link to the page of the test user, which names the user to show by its own url var
    private const string LINK_TEST_USER = url_var::MASK . url_var::EQ . views::USER . '&amp;'
        . url_var::USER_TO_EDIT . url_var::EQ . users::TEST_USER_ID . '"';
    // the links of the login and the reset form with the message ids of the translator of this test
    private const string LINK_SIGNUP = html_base::HREF . '="' . api::SIGNUP_SCRIPT . '">' . msg_id::SIGNUP->value;
    private const string BACK_LINK = '>' . msg_id::BACK_LINK->value . '</' . html_base::A . '>';
    private const string URL_START = api::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . views::START_ID;
    private const string CANCEL_START = html_base::HREF . '="' . self::URL_START . '"' . self::BACK_LINK;
    private const string CANCEL_MAIN = html_base::HREF . '="' . api::MAIN_SCRIPT . '"' . self::BACK_LINK;

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys, $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // the profiles are read from the type cache of the request like in a page request
        $ui_sys = (object)['typ_lst_cache' => WebUserFixture::type_cache()];
        // a translator that shows the message id, so that no text of the forms depends on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }

    protected function tearDown(): void
    {
        global $ui_sys, $mtr;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
    }

    public function test_can_use_admin_masks(): void
    {
        $test_name = 'an admin may use the admin masks';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $can_use = $usr->can_use_admin_masks();
        $this->assertTrue($can_use, $test_name);

        $test_name = 'an ip only user may not use the admin masks';
        $msg = new user_message();
        $usr = WebUserFixture::ip_only($msg);
        $can_use = $usr->can_use_admin_masks();
        $this->assertFalse($can_use, $test_name);

        $test_name = 'a user without a profile may not use the admin masks';
        $usr = new user();
        $can_use = $usr->can_use_admin_masks();
        $this->assertFalse($can_use, $test_name);
    }

    public function test_profile_name(): void
    {
        $test_name = 'the profile name is the name of the profile in the type cache';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $pro_name = $usr->profile_name();
        $this->assertSame(WebUserFixture::PROFILE_ADMIN_NAME, $pro_name, $test_name);

        $test_name = 'a user without a profile has no profile name';
        $usr = new user();
        $pro_name = $usr->profile_name();
        $this->assertNull($pro_name, $test_name);
    }

    public function test_navbar_role(): void
    {
        $test_name = 'the navbar names the role of an admin';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $role = $usr->navbar_role();
        $this->assertSame(WebUserFixture::PROFILE_ADMIN_NAME, $role, $test_name);

        $test_name = 'the navbar names no role for an ip only user';
        $msg = new user_message();
        $usr = WebUserFixture::ip_only($msg);
        $role = $usr->navbar_role();
        $this->assertNull($role, $test_name);
    }

    public function test_password(): void
    {
        $test_name = 'a new frontend user has no password';
        $usr = new user();
        $pwd = $usr->password();
        $this->assertNull($pwd, $test_name);

        $test_name = 'a password of an api message is not taken by the frontend user';
        $msg = new user_message();
        $usr = new user();
        $usr->api_mapper([
            json_fields::ID => users::TEST_USER_ID,
            json_fields::NAME => users::TEST_USER_NAME,
            self::JSON_PASSWORD => self::PASSWORD_SENT,
        ], $msg);
        $pwd = $usr->password();
        $this->assertNull($pwd, $test_name);
    }

    public function test_is_admin_and_is_unique(): void
    {
        $test_name = 'a user with the admin profile is an admin';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $is_admin = $usr->is_admin();
        $this->assertTrue($is_admin, $test_name);

        $test_name = 'an ip only user is no admin';
        $usr = WebUserFixture::ip_only($msg);
        $is_admin = $usr->is_admin();
        $this->assertFalse($is_admin, $test_name);

        $test_name = 'an admin is uniquely identified';
        $usr = WebUserFixture::admin($msg);
        $is_unique = $usr->is_unique();
        $this->assertTrue($is_unique, $test_name);

        $test_name = 'an ip only user is not uniquely identified';
        $usr = WebUserFixture::ip_only($msg);
        $is_unique = $usr->is_unique();
        $this->assertFalse($is_unique, $test_name);
    }

    public function test_can_set_type_id(): void
    {
        $test_name = 'an admin may set the type of an object';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $can_set = $usr->can_set_type_id();
        $this->assertTrue($can_set, $test_name);

        $test_name = 'an ip only user may not set the type of an object';
        $usr = WebUserFixture::ip_only($msg);
        $can_set = $usr->can_set_type_id();
        $this->assertFalse($can_set, $test_name);
    }

    public function test_is_developer(): void
    {
        $test_name = 'a user with the developer profile is a developer';
        global $ui_sys;
        $ui_sys = (object)['typ_lst_cache' => $this->all_profiles()];
        $usr = $this->user_of(users::DEV_ID, users::DEV_NAME, self::PROFILE_DEV_ID);
        $is_dev = $usr->is_developer();
        $this->assertTrue($is_dev, $test_name);

        $test_name = 'an admin is no developer';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $is_dev = $usr->is_developer();
        $this->assertFalse($is_dev, $test_name);
    }

    public function test_is_system(): void
    {
        $test_name = 'a user with the system profile is a system user';
        global $ui_sys;
        $ui_sys = (object)['typ_lst_cache' => $this->all_profiles()];
        $usr = $this->user_of(users::SYSTEM_ID, users::SYSTEM_NAME, user_profiles::SYSTEM_ID);
        $is_sys = $usr->is_system();
        $this->assertTrue($is_sys, $test_name);

        $test_name = 'the system test user is displayed like a normal user, so it is no system user';
        $usr = $this->user_of(
            users::SYSTEM_TEST_ID, users::SYSTEM_TEST_NAME, self::PROFILE_TEST_ID, users::SYSTEM_TEST_CODE_ID);
        $is_sys = $usr->is_system();
        $this->assertFalse($is_sys, $test_name);

        $test_name = 'an admin is no system user';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $is_sys = $usr->is_system();
        $this->assertFalse($is_sys, $test_name);
    }

    public function test_can_set_code_id(): void
    {
        $test_name = 'a developer may set the code id of an object';
        global $ui_sys;
        $ui_sys = (object)['typ_lst_cache' => $this->all_profiles()];
        $usr = $this->user_of(users::DEV_ID, users::DEV_NAME, self::PROFILE_DEV_ID);
        $can_set = $usr->can_set_code_id();
        $this->assertTrue($can_set, $test_name);

        $test_name = 'the system test user may set the code id, because it keeps the system rights';
        $usr = $this->user_of(
            users::SYSTEM_TEST_ID, users::SYSTEM_TEST_NAME, self::PROFILE_TEST_ID, users::SYSTEM_TEST_CODE_ID);
        $can_set = $usr->can_set_code_id();
        $this->assertTrue($can_set, $test_name);

        $test_name = 'an admin may not set the code id of an object';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $can_set = $usr->can_set_code_id();
        $this->assertFalse($can_set, $test_name);
    }

    public function test_name_or_null(): void
    {
        $test_name = 'the name of a user is the name sent by the api';
        $msg = new user_message();
        $usr = WebUserFixture::admin($msg);
        $usr_name = $usr->name_or_null();
        $this->assertSame(users::SYSTEM_ADMIN_NAME, $usr_name, $test_name);

        $test_name = 'a new user has no name';
        $usr = new user();
        $usr_name = $usr->name_or_null();
        $this->assertNull($usr_name, $test_name);
    }

    public function test_last_term(): void
    {
        $test_name = 'the last term of the user is the term sent by the api';
        $msg = new user_message();
        $usr = new user();
        $usr->api_mapper([json_fields::ID => users::TEST_USER_ID, json_fields::TERM_ID => self::PI_TERM_ID], $msg);
        $trm_id = $usr->last_term()?->id();
        $this->assertSame(self::PI_TERM_ID, $trm_id, $test_name);

        $test_name = 'a user who has not yet looked at a term has no last term';
        $usr = new user();
        $trm = $usr->last_term();
        $this->assertNull($trm, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the user to edit and the username of the url are mapped';
        $msg = new user_message();
        $usr = new user();
        $url_arr = [url_var::USER_TO_EDIT => users::TEST_USER_ID, url_var::USERNAME => users::TEST_USER_NAME];
        $usr->url_mapper($url_arr, $msg);
        $usr_id = $usr->id();
        $usr_name = $usr->name_or_null();
        $this->assertSame(users::TEST_USER_ID, $usr_id, $test_name);
        $this->assertSame(users::TEST_USER_NAME, $usr_name, $test_name);

        $test_name = 'a change without the user to edit is reported and maps no username';
        $usr = new user();
        $url_arr = [url_var::ACTION => url_var::CRUD_UPDATE, url_var::USERNAME => users::TEST_USER_NAME];
        $usr->url_mapper($url_arr, $msg);
        $is_ok = $msg->is_ok();
        $usr_name = $usr->name_or_null();
        $this->assertFalse($is_ok, $test_name);
        $this->assertNull($usr_name, $test_name);
    }

    public function test_form_signup(): void
    {
        $test_name = 'a signup form shown again after an error keeps the entered username';
        $usr = new user();
        $form_html = $usr->form_signup('', users::TEST_USER_NAME);
        $this->assertStringContainsString(users::TEST_USER_NAME, $form_html, $test_name);

        $test_name = 'a new signup form has no username filled in';
        $form_html = $usr->form_signup();
        $this->assertStringNotContainsString(users::TEST_USER_NAME, $form_html, $test_name);
    }

    public function test_form_activate(): void
    {
        $test_name = 'the activation form of a user has the activation button';
        $usr = new user();
        $form_html = $usr->form_activate('', users::TEST_USER_ID);
        $this->assertStringContainsString(self::BUTTON_ACTIVATE, $form_html, $test_name);

        $test_name = 'an activation without a user shows the error instead of the form';
        $form_html = $usr->form_activate();
        $this->assertStringContainsString(self::ERR_ACTIVATE_NO_USER, $form_html, $test_name);
    }

    public function test_form_edit(): void
    {
        $test_name = 'the edit form of a user shows the username';
        $msg = new user_message();
        $usr = WebUserFixture::ip_only($msg);
        $form_html = $usr->form_edit();
        $this->assertStringContainsString(users::TEST_USER_NAME, $form_html, $test_name);

        $test_name = 'a user without id has no edit form';
        $usr = new user();
        $form_html = $usr->form_edit();
        $this->assertSame('', $form_html, $test_name);
    }

    public function test_name_link(): void
    {
        $test_name = 'the name of a user links to the page of the user';
        $msg = new user_message();
        $usr = WebUserFixture::ip_only($msg);
        $lnk_html = $usr->name_link();
        $this->assertStringContainsString(self::LINK_TEST_USER, $lnk_html, $test_name);

        $test_name = 'a user without description gets no tooltip';
        $lnk_html = $usr->name_link();
        $this->assertStringNotContainsString(html_base::TITLE_HTML, $lnk_html, $test_name);
    }

    public function test_display(): void
    {
        $test_name = 'a user is displayed as the link to the page of the user';
        $msg = new user_message();
        $usr = WebUserFixture::ip_only($msg);
        $usr_html = $usr->display();
        $this->assertStringContainsString(self::LINK_TEST_USER, $usr_html, $test_name);

        $test_name = 'the display of a user shows no description as tooltip';
        $usr->description = users::TEST_USER_COM;
        $usr_html = $usr->display();
        $this->assertStringNotContainsString(html_base::TITLE_HTML, $usr_html, $test_name);
    }

    public function test_form_login(): void
    {
        $test_name = 'the login form offers to sign up instead';
        $usr = new user();
        $form_html = $usr->form_login();
        $this->assertStringContainsString(self::LINK_SIGNUP, $form_html, $test_name);

        $test_name = 'a login form without a page to go back to offers no back link';
        $form_html = $usr->form_login();
        $this->assertStringNotContainsString(self::BACK_LINK, $form_html, $test_name);
    }

    public function test_form_reset(): void
    {
        $test_name = 'the reset form cancels back to the page that the caller has given';
        $usr = new user();
        $form_html = $usr->form_reset('', self::URL_START);
        $this->assertStringContainsString(self::CANCEL_START, $form_html, $test_name);

        $test_name = 'a reset form without a page to go back to cancels to the main page';
        $form_html = $usr->form_reset();
        $this->assertStringContainsString(self::CANCEL_MAIN, $form_html, $test_name);
    }

    /**
     * @return type_lists the profile cache of the user fixture with the developer, the test and the system profile
     */
    private function all_profiles(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose profile ids the asserts of the rights read
        $typ_lst = WebUserFixture::type_cache();
        $typ_lst->usr_pro->set_from_json_array([
            WebSmallFixture::type_json(self::PROFILE_DEV_ID, user_profiles::DEV, user_profiles::DEV),
            WebSmallFixture::type_json(self::PROFILE_TEST_ID, user_profiles::TEST, user_profiles::TEST),
            WebSmallFixture::type_json(user_profiles::SYSTEM_ID, user_profiles::SYSTEM, user_profiles::SYSTEM),
        ], $msg);
        return $typ_lst;
    }

    /**
     * @param int $id the id of the user
     * @param string $name the name of the user
     * @param int $profile_id the id of the profile that gives the user the rights
     * @param string $code_id the code id of a reserved system user or an empty text for any other user
     * @return user the user as the api sends it
     */
    private function user_of(int $id, string $name, int $profile_id, string $code_id = ''): user
    {
        $msg = new user_message(); // not reported: a fixture, whose rights the asserts read
        $usr = new user();
        $usr->api_mapper([
            json_fields::ID => $id,
            json_fields::NAME => $name,
            json_fields::PROFILE_ID => $profile_id,
            json_fields::CODE_ID => $code_id,
        ], $msg);
        return $usr;
    }
}
