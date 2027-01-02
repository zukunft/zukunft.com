<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\system\language;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\user\user_type_list;

final class WebUserTypeListTest extends TestCase
{
    // the link to the edit view of German, which is named by its code id without the view cache
    private const string LINK_DE_EDIT = url_var::MASK . url_var::EQ . views::LANGUAGE_EDIT . '&amp;'
        . url_var::ID . url_var::EQ . languages::TRANSLATE_ID . '"';

    private mixed $ui_sys_keep = null;
    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->mtr_keep = $mtr ?? null;
        $ui_sys = null;
        // the add button is labelled in the system language
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->ui_sys_keep;
        $mtr = $this->mtr_keep;
    }

    public function test_list(): void
    {
        $test_name = 'each language of the list links to its edit view';
        $usr_typ_lst = $this->german();
        $lst_html = $usr_typ_lst->list(language::class);
        $this->assertStringContainsString(self::LINK_DE_EDIT, $lst_html, $test_name);

        $test_name = 'a list without languages links no language';
        $usr_typ_lst = new user_type_list();
        $lst_html = $usr_typ_lst->list(language::class);
        $this->assertStringNotContainsString(self::LINK_DE_EDIT, $lst_html, $test_name);
    }

    /**
     * @return user_type_list the language German, as the api sends it
     */
    private function german(): user_type_list
    {
        $msg = new user_message(); // not reported: a fixture, whose language the asserts of test_list read
        $usr_typ_lst = new user_type_list();
        $usr_typ_lst->set_from_json_array([[
            json_fields::ID => languages::TRANSLATE_ID,
            json_fields::CODE_ID => languages::TRANSLATE,
            json_fields::NAME => languages::TRANSLATE_NAME,
            json_fields::DESCRIPTION => languages::TRANSLATE_COM,
        ]], $msg, language::class);
        return $usr_typ_lst;
    }
}
