<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\button;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the add, edit and delete buttons of the frontend base object, called on a word, which does not overwrite them
 */
final class WebDbObjectButtonTest extends TestCase
{
    // the links of the buttons of the word pi, whose views are named by their code id without the view cache
    private const string LINK_EDIT_PI = url_var::MASK . url_var::EQ . views::WORD_EDIT . '&amp;'
        . url_var::ID . url_var::EQ . word_names::PI_ID . '"';
    private const string LINK_DEL_PI = url_var::MASK . url_var::EQ . views::WORD_DEL . '&amp;'
        . url_var::ID . url_var::EQ . word_names::PI_ID . '"';
    private const string LINK_ADD_SIMPLE = url_var::MASK . url_var::EQ . views::WORD_ADD . '"';
    // the id part of a link and the grey style of a button that a user without login cannot use
    private const string ID_PAR = '&amp;' . url_var::ID . url_var::EQ;
    private const string GREY = html_base::CLASS_HTML . '="' . styles::STYLE_GREY . '"';

    private mixed $ui_sys_keep = null;
    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->mtr_keep = $mtr ?? null;
        $ui_sys = null;
        // the buttons are labelled in the system language
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->ui_sys_keep;
        $mtr = $this->mtr_keep;
    }

    public function test_btn_edit(): void
    {
        $test_name = 'the edit button of a word links the edit view of the word';
        $wrd = $this->pi();
        $btn_html = $wrd->btn_edit();
        $this->assertStringContainsString(self::LINK_EDIT_PI, $btn_html, $test_name);

        $test_name = 'the edit button of a user without login is grey';
        global $ui_sys;
        $ui_sys = $this->ip_user_cache();
        $btn_html = $wrd->btn_edit();
        $this->assertStringContainsString(self::GREY, $btn_html, $test_name);
    }

    public function test_btn_del(): void
    {
        $test_name = 'the delete button of a word links the delete view of the word';
        $wrd = $this->pi();
        $btn_html = $wrd->btn_del();
        $this->assertStringContainsString(self::LINK_DEL_PI, $btn_html, $test_name);

        $test_name = 'the delete button of a new word names no word';
        $wrd = new word();
        $btn_html = $wrd->btn_del();
        $this->assertStringNotContainsString(self::ID_PAR, $btn_html, $test_name);
    }

    public function test_btn_add_sbx(): void
    {
        $test_name = 'the add button links the add view that the caller has given';
        $wrd = new word();
        $btn_html = $wrd->btn_add_sbx(views::WORD_ADD, msg_id::WORD_ADD);
        $this->assertStringContainsString(self::LINK_ADD_SIMPLE, $btn_html, $test_name);

        $test_name = 'the add button of a user without login is grey';
        global $ui_sys;
        $ui_sys = $this->ip_user_cache();
        $btn_html = $wrd->btn_add_sbx(views::WORD_ADD, msg_id::WORD_ADD);
        $this->assertStringContainsString(self::GREY, $btn_html, $test_name);
    }

    public function test_btn_edit_sbx(): void
    {
        $test_name = 'the edit button shows the edit icon and links the edit view that the caller has given';
        $wrd = $this->pi();
        $btn_html = $wrd->btn_edit_sbx(views::WORD_EDIT, msg_id::WORD_EDIT);
        $this->assertStringContainsString(button::IMG_EDIT_FA, $btn_html, $test_name);
        $this->assertStringContainsString(self::LINK_EDIT_PI, $btn_html, $test_name);

        $test_name = 'the edit button that the caller has given is grey for a user without login';
        global $ui_sys;
        $ui_sys = $this->ip_user_cache();
        $btn_html = $wrd->btn_edit_sbx(views::WORD_EDIT, msg_id::WORD_EDIT);
        $this->assertStringContainsString(self::GREY, $btn_html, $test_name);
    }

    public function test_btn_del_sbx(): void
    {
        $test_name = 'the delete button shows the delete icon and links the delete view that the caller has given';
        $wrd = $this->pi();
        $btn_html = $wrd->btn_del_sbx(views::WORD_DEL, msg_id::WORD_DEL);
        $this->assertStringContainsString(button::IMG_DEL_FA, $btn_html, $test_name);
        $this->assertStringContainsString(self::LINK_DEL_PI, $btn_html, $test_name);

        $test_name = 'the delete button that the caller has given names no word for a new word';
        $wrd = new word();
        $btn_html = $wrd->btn_del_sbx(views::WORD_DEL, msg_id::WORD_DEL);
        $this->assertStringNotContainsString(self::ID_PAR, $btn_html, $test_name);
    }

    /**
     * @return word the word pi with its id and name, as the api sends it
     */
    private function pi(): word
    {
        $wrd = new word();
        $wrd->set_id(word_names::PI_ID);
        $wrd->set_name(word_names::PI);
        return $wrd;
    }

    /**
     * @return data_object the request cache of a user without login, whose profile allows no change
     */
    private function ip_user_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose user the grey checks of the asserts read
        $dto = new data_object();
        $dto->typ_lst_cache = WebUserFixture::type_cache();
        $dto->usr = WebUserFixture::ip_only($msg);
        return $dto;
    }
}
