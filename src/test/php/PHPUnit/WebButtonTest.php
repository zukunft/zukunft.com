<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\button;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the icon buttons and the buttons that add or delete a value
 */
final class WebButtonTest extends TestCase
{
    private const string HREF_GITHUB = html_base::HREF . '="' . def::LINK_GITHUB . '"';
    // a url with a scheme that a link must not have
    private const string URL_SCRIPT = 'javascript:void(0)';
    // the view and the first phrase type of a new value, as button::add_value names them in the url
    private const string MASK_VALUE_ADD = url_var::MASK . url_var::EQ . views::VALUE_ADD_DETAIL;
    private const string TYPE_MEASURE = 'type1' . url_var::EQ . phrase_types::MEASURE_ID;
    // the view that deletes a value and the page of the word mathematics to return to
    private const string MASK_VALUE_DEL = url_var::MASK . url_var::EQ . views::VALUE_DEL;
    private const array URL_MATH = [url_var::MASK => views::WORD, url_var::ID => word_names::MATH_ID];
    private const string BACK_VIEW = url_var::BACK . url_var::MASK . url_var::EQ;

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;
    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $this->previousMtr = $mtr ?? null;
        // without the request cache the user is not blocked
        $ui_sys = null;
        // a busy log writer only counts the warning of a blocked link, so that it needs no database (see log_msg),
        // the errors are counted without echo and without the types of the backend the views keep their code id
        $sys = (object)[
            'log_writing' => true,
            'log_dropped' => 0,
            'echo_errors' => false,
            'errors' => 0,
            'error_texts' => [],
            'error_links' => [],
            'typ_lst' => null,
        ];
        $this->set_id_translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        global $mtr;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
        $mtr = $this->previousMtr;
    }

    public function test_back_img(): void
    {
        $test_name = 'the back button shows the back image with a link to the url';
        $btn = new button(def::LINK_GITHUB);
        $btn_html = $btn->back_img();
        $this->assertStringContainsString(button::IMG_BACK, $btn_html, $test_name);
        $this->assertStringContainsString(self::HREF_GITHUB, $btn_html, $test_name);

        $test_name = 'the back button with a script url shows the image without link';
        global $sys;
        $btn = new button(self::URL_SCRIPT);
        $btn_html = $btn->back_img();
        $dropped = $sys->log_dropped;
        $this->assertStringNotContainsString(html_base::HREF, $btn_html, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_edit(): void
    {
        $test_name = 'the edit button shows the edit icon with the translated title';
        $btn = new button(def::LINK_GITHUB);
        $btn_html = $btn->edit(msg_id::EDIT);
        $this->assertStringContainsString(button::IMG_EDIT_FA, $btn_html, $test_name);
        $this->assertStringContainsString(msg_id::EDIT->value, $btn_html, $test_name);

        $test_name = 'the edit button with a script url shows the icon without link';
        global $sys;
        $btn = new button(self::URL_SCRIPT);
        $btn_html = $btn->edit(msg_id::EDIT);
        $dropped = $sys->log_dropped;
        $this->assertStringNotContainsString(html_base::HREF, $btn_html, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_find(): void
    {
        $test_name = 'the find button shows the find image with the translated title';
        $btn = new button(def::LINK_GITHUB);
        $btn_html = $btn->find(msg_id::FIND);
        $this->assertStringContainsString(button::IMG_FIND, $btn_html, $test_name);
        $this->assertStringContainsString(msg_id::FIND->value, $btn_html, $test_name);

        $test_name = 'the find button with a script url shows the image without link';
        global $sys;
        $btn = new button(self::URL_SCRIPT);
        $btn_html = $btn->find(msg_id::FIND);
        $dropped = $sys->log_dropped;
        $this->assertStringNotContainsString(html_base::HREF, $btn_html, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_un_filter(): void
    {
        $test_name = 'the filter off button shows the filter off image with the translated title';
        $btn = new button(def::LINK_GITHUB);
        $btn_html = $btn->un_filter(msg_id::REMOVE_FILTER);
        $this->assertStringContainsString(button::IMG_UN_FILTER, $btn_html, $test_name);
        $this->assertStringContainsString(msg_id::REMOVE_FILTER->value, $btn_html, $test_name);

        $test_name = 'the filter off button with a script url shows the image without link';
        global $sys;
        $btn = new button(self::URL_SCRIPT);
        $btn_html = $btn->un_filter(msg_id::REMOVE_FILTER);
        $dropped = $sys->log_dropped;
        $this->assertStringNotContainsString(html_base::HREF, $btn_html, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_undo(): void
    {
        $test_name = 'the undo button shows the undo image with the translated title';
        $btn = new button(def::LINK_GITHUB);
        $btn_html = $btn->undo(msg_id::UNDO);
        $this->assertStringContainsString(button::IMG_UNDO, $btn_html, $test_name);
        $this->assertStringContainsString(msg_id::UNDO->value, $btn_html, $test_name);

        $test_name = 'the undo button with a script url shows the image without link';
        global $sys;
        $btn = new button(self::URL_SCRIPT);
        $btn_html = $btn->undo(msg_id::UNDO);
        $dropped = $sys->log_dropped;
        $this->assertStringNotContainsString(html_base::HREF, $btn_html, $test_name);
        $this->assertSame(1, $dropped, $test_name);
    }

    public function test_add_value(): void
    {
        $test_name = 'the add value button opens the value add view with the phrase types of the value';
        global $ui_sys;
        $msg = new user_message();
        // the request cache for the debug level of the phrase list name
        $ui_sys = WebPhraseFixture::request_cache();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $btn = new button();
        $btn_html = $btn->add_value($phr_lst, [phrase_types::MEASURE_ID]);
        $this->assertStringContainsString(self::MASK_VALUE_ADD, $btn_html, $test_name);
        $this->assertStringContainsString(self::TYPE_MEASURE, $btn_html, $test_name);

        $test_name = 'the add value button for a phrase instead of a phrase list reports the error';
        global $sys;
        $phr = WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH);
        $btn = new button();
        $btn->add_value($phr, []);
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);
    }

    public function test_del_value(): void
    {
        $test_name = 'the delete value button opens the value delete view and returns to the calling page';
        global $ui_sys;
        $msg = new user_message();
        // the request cache for the debug level of the phrase list name
        $ui_sys = WebPhraseFixture::request_cache();
        $phr_lst = new phrase_list();
        $phr_lst->add(WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH), $msg);
        $btn = new button();
        $btn_html = $btn->del_value($phr_lst, groups::CH_2019_MIO, self::URL_MATH);
        $this->assertStringContainsString(self::MASK_VALUE_DEL, $btn_html, $test_name);
        $this->assertStringContainsString(self::BACK_VIEW, $btn_html, $test_name);

        $test_name = 'the delete value button without calling page has no way back';
        $btn = new button();
        $btn_html = $btn->del_value($phr_lst, groups::CH_2019_MIO);
        $this->assertStringNotContainsString(self::BACK_VIEW, $btn_html, $test_name);
    }

    /**
     * a translator that shows the message id, so that the test needs no translation file
     */
    private function set_id_translator(): void
    {
        global $mtr;
        $mtr = new class {
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                return $msg_id->value;
            }
        };
    }
}
