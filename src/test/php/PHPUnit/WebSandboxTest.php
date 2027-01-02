<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\component_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\component\component_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;

/**
 * the user sandbox functions of the frontend, tested with a reference and a component, which do not overwrite them
 */
final class WebSandboxTest extends TestCase
{
    // the form of the selectors
    private const string FORM = views::REF_EDIT;
    // the hidden fields of the share and the protection with the value before the change (see url_var::PRE)
    private const string PRE_SHARE_FIELD = 'name="' . url_var::PRE . url_var::SHARE . '"';
    private const string PRE_PROTECTION_FIELD = 'name="' . url_var::PRE . url_var::PROTECTION . '"';
    // the text that the component link type selector shows if the cache has no component link types
    private const string NO_LINK_TYPES = 'no component types yet defined';

    private mixed $previousUiSys = null;
    private mixed $previousMtr = null;
    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $ui_sys, $mtr, $sys;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousMtr = $mtr ?? null;
        $this->previousSys = $sys ?? null;
        $msg = new user_message(); // not reported: a fixture, whose user the asserts of the selectors read
        // the request cache with the logged-in user and the types of the selectors
        $ui_sys = (object)['usr' => WebUserFixture::ip_only($msg), 'typ_lst_cache' => $this->type_cache()];
        // a translator that shows the message id, so that no text depends on a language
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
        // a log entry would open the database, so it is only counted; without backend types a view has no code id
        $sys = (object)['log_writing' => true, 'log_dropped' => 0, 'typ_lst' => null];
    }

    protected function tearDown(): void
    {
        global $ui_sys, $mtr, $sys;
        $ui_sys = $this->previousUiSys;
        $mtr = $this->previousMtr;
        $sys = $this->previousSys;
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the share of the url is the share of the object';
        $msg = new user_message();
        $ref = new ref();
        $ref->url_mapper([url_var::ID => refs::PI_ID, url_var::SHARE => share_types::PUBLIC_ID], $msg);
        $shr_id = $ref->share_id();
        $this->assertSame(share_types::PUBLIC_ID, $shr_id, $test_name);

        $test_name = 'a url without share resets the share of the object';
        $ref->url_mapper([url_var::ID => refs::PI_ID], $msg);
        $shr_id = $ref->share_id();
        $this->assertNull($shr_id, $test_name);
    }

    public function test_share_type_selector(): void
    {
        global $ui_sys;

        $test_name = 'an object without owner offers the share types with the share before the change';
        $ref = new ref();
        $html = $ref->share_type_selector(self::FORM, $ui_sys->typ_lst_cache);
        $this->assertStringContainsString(self::PRE_SHARE_FIELD, $html, $test_name);

        $test_name = 'the object of another user offers no share types';
        $ref->set_owner_name(users::SYSTEM_ADMIN_NAME);
        $html = $ref->share_type_selector(self::FORM, $ui_sys->typ_lst_cache);
        $this->assertSame('', $html, $test_name);
    }

    public function test_protection_type_selector(): void
    {
        global $ui_sys;

        $test_name = 'an object without owner offers the protection types with the protection before the change';
        $ref = new ref();
        $html = $ref->protection_type_selector(self::FORM, $ui_sys->typ_lst_cache);
        $this->assertStringContainsString(self::PRE_PROTECTION_FIELD, $html, $test_name);

        $test_name = 'the object of another user offers no protection types';
        $ref->set_owner_name(users::SYSTEM_ADMIN_NAME);
        $html = $ref->protection_type_selector(self::FORM, $ui_sys->typ_lst_cache);
        $this->assertSame('', $html, $test_name);
    }

    public function test_component_link_type_selector(): void
    {
        global $ui_sys;

        $test_name = 'the component link types of the cache are offered';
        $ref = new ref();
        $html = $ref->component_link_type_selector(self::FORM, $ui_sys->typ_lst_cache);
        $this->assertStringContainsString(component_link_types::ALWAYS_NAME, $html, $test_name);

        $test_name = 'a cache without component link types shows that none are defined';
        $html = $ref->component_link_type_selector(self::FORM, new type_lists());
        $this->assertSame(self::NO_LINK_TYPES, $html, $test_name);
    }

    public function test_component_selector(): void
    {
        $test_name = 'the component of the list is offered';
        $msg = new user_message();
        $ref = new ref();
        $cmp_lst = $this->word_components();
        $html = $ref->component_selector(self::FORM, $msg, '', components::WORD_ID, $cmp_lst);
        $this->assertStringContainsString(components::WORD_NAME, $html, $test_name);

        $test_name = 'without a selected component the selector asks for a selection';
        $html = $ref->component_selector(self::FORM, $msg, '', 0, $cmp_lst);
        $this->assertStringContainsString(msg_id::PLEASE_SELECT->value, $html, $test_name);
    }

    public function test_view_selector(): void
    {
        $test_name = 'the own view of a component is offered';
        $msg = new user_message();
        $cmp = new component();
        $cmp->view_id = views::WORD_ID;
        $msk_lst = $this->word_views();
        $html = $cmp->view_selector(views::COMPONENT_EDIT, $msk_lst, $msg);
        $this->assertStringContainsString(views::WORD_NAME, $html, $test_name);

        $test_name = 'a component without own view and without default view asks for a selection';
        $cmp = new component();
        $html = $cmp->view_selector(views::COMPONENT_EDIT, $msk_lst, $msg);
        $this->assertStringContainsString(msg_id::PLEASE_SELECT->value, $html, $test_name);
    }

    /**
     * @return type_lists the type cache with the public share, the no protection and the always shown component link
     */
    private function type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts of the selectors read
        $typ_lst = new type_lists();
        $typ_lst->set_share_types([
            WebSmallFixture::type_json(share_types::PUBLIC_ID, share_types::PUBLIC, share_types::PUBLIC_NAME),
        ], $msg);
        $typ_lst->set_protection_types([
            WebSmallFixture::type_json(
                protection_types::NO_PROTECT_ID, protection_types::NO_PROTECT, protection_types::NO_PROTECT_NAME),
        ], $msg);
        $typ_lst->set_component_link_types([
            WebSmallFixture::type_json(
                component_link_types::ALWAYS_ID, component_link_types::ALWAYS, component_link_types::ALWAYS_NAME),
        ], $msg);
        return $typ_lst;
    }

    /**
     * @return component_list the list with the word component
     */
    private function word_components(): component_list
    {
        $msg = new user_message(); // not reported: a fixture, whose component the asserts of the selector read
        $cmp = new component();
        $cmp->set_id(components::WORD_ID);
        $cmp->set_name(components::WORD_NAME);
        $cmp_lst = new component_list();
        $cmp_lst->add($cmp, $msg);
        return $cmp_lst;
    }

    /**
     * @return view_list the list with the word view, which has no view type and is therefore no system view
     */
    private function word_views(): view_list
    {
        $msg = new user_message(); // not reported: a fixture, whose view the asserts of the selector read
        $msk = new view();
        $msk->set_id(views::WORD_ID);
        $msk->set_name(views::WORD_NAME);
        $msk_lst = new view_list();
        $msk_lst->add($msk, $msg);
        return $msk_lst;
    }
}
