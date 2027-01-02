<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_select;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\types\view_type_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebUiSelectTest extends TestCase
{
    // the id of the entry type in view_types.csv, for which view_types has only the code id
    private const int TYPE_ENTRY_ID = 2;
    // the name of the html form of the selectors
    private const string FORM = views::WORD;

    private mixed $prev_ui_sys = null;
    private mixed $prev_mtr = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->prev_ui_sys = $ui_sys ?? null;
        $this->prev_mtr = $mtr ?? null;
        $ui_sys = null;
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->prev_ui_sys;
        $mtr = $this->prev_mtr;
    }

    public function test_phrase_select(): void
    {
        $test_name = 'the phrase selector offers the phrases of the list';
        $select = new ui_select();
        $wrd = $this->word();
        $phr_lst = new phrase_list();
        $phr_lst->add_phrase(WebPhraseFixture::word_phrase(word_names::BE_ID, word_names::BE));
        $sel_html = $select->phrase_select($wrd, self::FORM, $phr_lst);
        $this->assertStringContainsString(word_names::BE, $sel_html, $test_name);

        $test_name = '... but an empty list offers no phrase';
        $sel_html = $select->phrase_select($wrd, self::FORM, new phrase_list());
        $this->assertStringNotContainsString(word_names::BE, $sel_html, $test_name);
    }

    public function test_view_select(): void
    {
        $test_name = 'the view selector offers the views of the request cache';
        $msg = new user_message();
        $this->set_view_cache();
        $select = new ui_select();
        $dto = $this->request_cache($msg);
        $sel_html = $select->view_select($this->word(), self::FORM, $msg, $dto);
        $this->assertStringContainsString(views::WORD_NAME, $sel_html, $test_name);

        $test_name = '... but not a system view';
        $sel_html = $select->view_select($this->word(), self::FORM, $msg, $dto);
        $this->assertStringNotContainsString(views::START_NAME, $sel_html, $test_name);
    }

    public function test_view_list_for(): void
    {
        $test_name = 'the views of a selector are the views of the request cache';
        $msg = new user_message();
        $select = new ui_select();
        $dto = $this->request_cache($msg);
        $msk_lst = $select->view_list_for($this->word(), $msg, $dto);
        $ids = $msk_lst->id_lst();
        $this->assertSame([views::WORD_ID, views::START_ID], $ids, $test_name);
    }

    /**
     * @return word the word Zurich, whose view is selected
     */
    private function word(): word
    {
        $wrd = new word();
        $wrd->set_id(word_names::ZH_ID);
        $wrd->set_name(word_names::ZH);
        return $wrd;
    }

    /**
     * @param user_message $msg to collect the problems of adding the views
     * @return data_object the request cache with the word view and the start view, which is a system view
     */
    private function request_cache(user_message $msg): data_object
    {
        $msk_lst = new view_list();
        $msk_lst->add($this->view(views::WORD_ID, views::WORD_NAME, view_types::DEFAULT_ID), $msg);
        $msk_lst->add($this->view(views::START_ID, views::START_NAME, self::TYPE_ENTRY_ID), $msg);
        $dto = new data_object();
        $dto->online = false;
        $dto->merge_view_list($msk_lst, $msg);
        return $dto;
    }

    /**
     * @param int $id the id of the view
     * @param string $name the name of the view
     * @param int $type_id the id of the view type
     * @return view the view with the id, the name and the type
     */
    private function view(int $id, string $name, int $type_id): view
    {
        $msk = new view();
        $msk->set_id($id);
        $msk->set_name($name);
        $msk->set_type_id($type_id);
        return $msk;
    }

    /**
     * the view types and the system view of the word, because a view names its type only by the id and the default
     * view of a word is selected by its code id
     */
    private function set_view_cache(): void
    {
        global $ui_sys;
        $msg = new user_message(); // not reported: a helper, whose types the asserts of the view selector read
        $msk_typ_lst = new view_type_list();
        $msk_typ_lst->set_from_json_array([
            WebSmallFixture::type_json(view_types::DEFAULT_ID, view_types::DEFAULT, view_types::DEFAULT_NAME),
            WebSmallFixture::type_json(self::TYPE_ENTRY_ID, view_types::ENTRY, view_types::ENTRY),
        ], $msg);
        $typ_lst = new type_lists();
        $typ_lst->msk_typ = $msk_typ_lst;
        $typ_lst->set_system_views([WebSmallFixture::type_json(views::WORD_ID, views::WORD, views::WORD_NAME)]);
        $ui_sys = new data_object();
        $ui_sys->typ_lst_cache = $typ_lst;
    }
}
