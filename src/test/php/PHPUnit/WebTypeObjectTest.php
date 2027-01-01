<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebTypeObjectTest extends TestCase
{
    // the list item that selects the public share type with and without its description as tooltip
    private const string ITEM_PUBLIC_TIP = '<li><a href="' . api::START_PAGE . url_var::PAR . url_var::SHARE
        . url_var::EQ . share_types::PUBLIC . '" title="' . share_types::PUBLIC_COM . '">'
        . share_types::PUBLIC_NAME . '</a></li>';
    private const string ITEM_PUBLIC = '<li><a href="' . api::START_PAGE . url_var::PAR . url_var::SHARE
        . url_var::EQ . share_types::PUBLIC . '">' . share_types::PUBLIC_NAME . '</a></li>';
    // the description of the public share type as the tooltip of its link
    private const string PUBLIC_TIP = html_base::TITLE_HTML . '="' . share_types::PUBLIC_COM . '"';

    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previousSys = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previousSys;
    }

    public function test_name_tip(): void
    {
        $test_name = 'a type without description has no tooltip';
        $typ = new type_object(share_types::PUBLIC_ID, share_types::PUBLIC, share_types::PUBLIC_NAME);
        $tip = $typ->name_tip();
        $this->assertStringNotContainsString(html_base::TITLE_HTML, $tip, $test_name);
    }

    public function test_name_link(): void
    {
        $test_name = 'the name of a type is linked with its description as tooltip';
        $typ = new type_object(
            share_types::PUBLIC_ID, share_types::PUBLIC, share_types::PUBLIC_NAME, share_types::PUBLIC_COM);
        $lnk_html = $typ->name_link();
        $this->assertStringContainsString(self::PUBLIC_TIP, $lnk_html, $test_name);

        $test_name = 'the link of a type without description has no tooltip';
        $typ = new type_object(share_types::PUBLIC_ID, share_types::PUBLIC, share_types::PUBLIC_NAME);
        $lnk_html = $typ->name_link();
        $this->assertStringNotContainsString(html_base::TITLE_HTML, $lnk_html, $test_name);
    }

    public function test_select_list_item(): void
    {
        $test_name = 'the item adds the code id of the type to the url and shows the description as tooltip';
        $typ = new type_object(
            share_types::PUBLIC_ID, share_types::PUBLIC, share_types::PUBLIC_NAME, share_types::PUBLIC_COM);
        $item = $typ->select_list_item(api::START_PAGE, url_var::SHARE);
        $this->assertSame(self::ITEM_PUBLIC_TIP, $item, $test_name);

        $test_name = 'the item of a type without description has no tooltip';
        $typ = new type_object(share_types::PUBLIC_ID, share_types::PUBLIC, share_types::PUBLIC_NAME);
        $item = $typ->select_list_item(api::START_PAGE, url_var::SHARE);
        $this->assertSame(self::ITEM_PUBLIC, $item, $test_name);
    }

    public function test_url_mapper(): void
    {
        global $sys;

        $test_name = 'the url sets the name and the code id of the type';
        $msg = new user_message();
        $typ = new type_object(
            protection_types::NO_PROTECT_ID, protection_types::NO_PROTECT, protection_types::NO_PROTECT_NAME);
        $typ->url_mapper([
            url_var::ID => share_types::PUBLIC_ID,
            url_var::NAME => share_types::PUBLIC_NAME,
            url_var::CODE_ID => share_types::PUBLIC,
            url_var::DESCRIPTION => share_types::PUBLIC_COM,
        ], $msg);
        $name = $typ->name();
        $code_id = $typ->get_code_id();
        $this->assertSame(share_types::PUBLIC_NAME, $name, $test_name);
        $this->assertSame(share_types::PUBLIC, $code_id, $test_name);

        $test_name = 'a url without name and id clears the name and logs the missing name';
        // the warning is logged, which needs the db consts of env.php, so a busy log writer drops it
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $typ->url_mapper([url_var::CODE_ID => share_types::PUBLIC], $msg);
        $name = $typ->name();
        $dropped = $sys->log_dropped;
        $this->assertSame('', $name, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_set_code_id_and_get_code_id(): void
    {
        $test_name = 'the code id of a type is the code id set';
        $typ = new type_object(phrase_types::NORMAL_ID, phrase_types::NORMAL, phrase_types::NORMAL_NAME);
        $typ->set_code_id(phrase_types::MEASURE);
        $code_id = $typ->get_code_id();
        $this->assertSame(phrase_types::MEASURE, $code_id, $test_name);

        $test_name = 'an empty code id removes the code id of the type';
        $typ->set_code_id('');
        $code_id = $typ->get_code_id();
        $this->assertSame('', $code_id, $test_name);
    }

    public function test_set_description(): void
    {
        $test_name = 'the description of a type is the description set';
        $typ = new type_object(phrase_types::NORMAL_ID, phrase_types::NORMAL, phrase_types::NORMAL_NAME);
        $typ->set_description(phrase_types::MEASURE_NAME);
        $com = $typ->description();
        $this->assertSame(phrase_types::MEASURE_NAME, $com, $test_name);

        $test_name = 'an empty description removes the description of the type';
        $typ->set_description('');
        $com = $typ->description();
        $this->assertSame('', $com, $test_name);
    }

    public function test_impact(): void
    {
        $test_name = 'a type has no impact, so a type list is ordered by name';
        $typ = new type_object(phrase_types::SCALING_ID, phrase_types::SCALING, phrase_types::SCALING_NAME);
        $impact = $typ->impact();
        $this->assertSame(0.0, $impact, $test_name);

        $test_name = '... also not the type used for the most phrases';
        $typ = new type_object(phrase_types::NORMAL_ID, phrase_types::NORMAL, phrase_types::NORMAL_NAME);
        $impact = $typ->impact();
        $this->assertSame(0.0, $impact, $test_name);
    }

    public function test_type_phrases(): void
    {
        $test_name = 'a math constant is fixed linked to the word math';
        $msg = new user_message();
        $typ = new type_object(phrase_types::NORMAL_ID, phrase_types::MATH_CONST, phrase_types::MATH_CONST_NAME);
        $phr_lst = $typ->type_phrases($msg);
        $phr_names = $phr_lst->names();
        $this->assertSame([words::MATH], $phr_names, $test_name);

        $test_name = 'a normal type is linked to no phrase';
        $typ = new type_object(phrase_types::NORMAL_ID, phrase_types::NORMAL, phrase_types::NORMAL_NAME);
        $phr_lst = $typ->type_phrases($msg);
        $cnt = $phr_lst->count();
        $this->assertSame(0, $cnt, $test_name);
    }
}
