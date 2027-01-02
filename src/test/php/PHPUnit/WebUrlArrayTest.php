<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_code_id;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_typed;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

/**
 * the url arrays of the frontend sandbox base classes and the component, which are the inverse of the url mappers
 */
final class WebUrlArrayTest extends TestCase
{

    private mixed $ui_sys_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->ui_sys_keep = $ui_sys ?? null;
        // the profiles, which decide if the user of the message may see a code id
        $ui_sys = (object)['typ_lst_cache' => WebUserFixture::type_cache()];
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->ui_sys_keep;
    }

    public function test_db_object_and_sandbox(): void
    {
        $test_name = 'the url array of a db object has its id';
        $msg = new user_message();
        $dbo = new db_object();
        $dbo->set_id(words::MATH_ID);
        $url_arr = $dbo->to_url_array($msg);
        $this->assertSame([url_var::ID => words::MATH_ID], $url_arr, $test_name);

        $test_name = 'the url array of a db object without id has the id zero';
        $dbo = new db_object();
        $url_arr = $dbo->to_url_array($msg);
        $this->assertSame([url_var::ID => 0], $url_arr, $test_name);

        $test_name = 'the url array of an excluded sandbox object has the share, the owner and the exclusion';
        $dbo = $this->sandbox_excluded();
        $url_arr = $dbo->to_url_array($msg);
        $shr_id = $url_arr[url_var::SHARE];
        $owner = $url_arr[url_var::OWNER];
        $excluded = $url_arr[url_var::EXCLUDED];
        $this->assertSame(share_types::PUBLIC_ID, $shr_id, $test_name);
        $this->assertSame(users::SYSTEM_TEST_NAME, $owner, $test_name);
        $this->assertSame(url_var::TRUE, $excluded, $test_name);

        $test_name = 'the url array of a sandbox object without owner and exclusion has neither';
        $dbo = $this->sandbox();
        $url_arr = $dbo->to_url_array($msg);
        $this->assertArrayNotHasKey(url_var::OWNER, $url_arr, $test_name);
        $this->assertArrayNotHasKey(url_var::EXCLUDED, $url_arr, $test_name);
    }

    public function test_named_and_typed(): void
    {
        $test_name = 'the url array of a named object has the name, the description and the usage';
        $msg = new user_message();
        $dbo = $this->sandbox_named();
        $dbo->usage = 1;
        $url_arr = $dbo->to_url_array($msg);
        $name = $url_arr[url_var::NAME];
        $dsc = $url_arr[url_var::DESCRIPTION];
        $usage = $url_arr[url_var::USAGE];
        $this->assertSame(words::MATH, $name, $test_name);
        $this->assertSame(words::MATH_COM, $dsc, $test_name);
        $this->assertSame(1, $usage, $test_name);

        $test_name = 'the url array of a named object without usage has no usage';
        $dbo = $this->sandbox_named();
        $url_arr = $dbo->to_url_array($msg);
        $this->assertArrayNotHasKey(url_var::USAGE, $url_arr, $test_name);

        $test_name = 'the url array of a typed object has the type';
        $dbo = $this->sandbox_typed();
        $dbo->set_type_id(phrase_types::MEASURE_ID);
        $url_arr = $dbo->to_url_array($msg);
        $typ_id = $url_arr[url_var::TYPE];
        $this->assertSame(phrase_types::MEASURE_ID, $typ_id, $test_name);

        $test_name = 'the url array of a typed object without type has no type id';
        $dbo = $this->sandbox_typed();
        $url_arr = $dbo->to_url_array($msg);
        $typ_id = $url_arr[url_var::TYPE];
        $this->assertNull($typ_id, $test_name);
    }

    public function test_code_id_and_component(): void
    {
        $test_name = 'the url array of an object with code id has the code id for an admin';
        $msg = new user_message();
        $msg_admin = new user_message(WebUserFixture::admin($msg));
        $dbo = $this->sandbox_code_id();
        $url_arr = $dbo->to_url_array($msg_admin);
        $code_id = $url_arr[url_var::CODE_ID];
        $this->assertSame(words::MATH, $code_id, $test_name);

        $test_name = 'the url array of an object with code id has no code id for a user who may not see it';
        $msg_normal = new user_message(WebUserFixture::ip_only($msg));
        $dbo = $this->sandbox_code_id();
        $url_arr = $dbo->to_url_array($msg_normal);
        $this->assertArrayNotHasKey(url_var::CODE_ID, $url_arr, $test_name);

        $test_name = 'the url array of a component has the component type and the style instead of the type';
        $cmp = new component();
        $cmp->set_type_id(component_types::FORM_TITLE_ID);
        $cmp->style_id = view_styles::COL_SM_4_ID;
        $url_arr = $cmp->to_url_array($msg);
        $typ_id = $url_arr[url_var::COMPONENT_TYPE];
        $style_id = $url_arr[url_var::STYLE];
        $this->assertSame(component_types::FORM_TITLE_ID, $typ_id, $test_name);
        $this->assertSame(view_styles::COL_SM_4_ID, $style_id, $test_name);
        $this->assertArrayNotHasKey(url_var::TYPE, $url_arr, $test_name);

        $test_name = 'the url array of a component without type and style has neither';
        $cmp = new component();
        $url_arr = $cmp->to_url_array($msg);
        $this->assertArrayNotHasKey(url_var::COMPONENT_TYPE, $url_arr, $test_name);
        $this->assertArrayNotHasKey(url_var::STYLE, $url_arr, $test_name);
    }

    /**
     * @return sandbox shared to the public, owned by the system test user and excluded
     */
    private function sandbox_excluded(): sandbox
    {
        $dbo = $this->sandbox();
        $dbo->share_id = share_types::PUBLIC_ID;
        $dbo->set_owner_name(users::SYSTEM_TEST_NAME);
        $dbo->excluded = true;
        return $dbo;
    }

    /**
     * @return sandbox the frontend sandbox base object without id, owner and user settings
     */
    private function sandbox(): sandbox
    {
        return new sandbox();
    }

    /**
     * @return sandbox_named with the name and the description of mathematics
     */
    private function sandbox_named(): sandbox_named
    {
        $dbo = $this->sandbox_named_empty();
        $dbo->set_id(words::MATH_ID);
        $dbo->set_name(words::MATH);
        $dbo->set_description(words::MATH_COM);
        return $dbo;
    }

    /**
     * @return sandbox_named the frontend named base object without name and description
     */
    private function sandbox_named_empty(): sandbox_named
    {
        return new sandbox_named();
    }

    /**
     * @return sandbox_typed the frontend typed base object without type
     */
    private function sandbox_typed(): sandbox_typed
    {
        return new sandbox_typed();
    }

    /**
     * @return sandbox_code_id with the code id of mathematics
     */
    private function sandbox_code_id(): sandbox_code_id
    {
        $dbo = $this->sandbox_code_id_empty();
        $dbo->code_id = words::MATH;
        return $dbo;
    }

    /**
     * @return sandbox_code_id the frontend code id base object without code id
     */
    private function sandbox_code_id_empty(): sandbox_code_id
    {
        return new sandbox_code_id();
    }
}
