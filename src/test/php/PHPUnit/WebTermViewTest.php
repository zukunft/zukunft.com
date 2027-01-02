<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\view_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\term;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\term_view;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;

final class WebTermViewTest extends TestCase
{
    // the preselected option of a selector, which is followed by the name of the entry
    private const string SELECTED_WORD = ' selected >' . view_link_types::SELECTED_WORD_NAME;
    private const string SELECTED_MAIN_WORD = ' selected >' . view_link_types::MAIN_WORD_NAME;
    // the hidden fields with the opening value of the style (see db_object::add_pre_value)
    private const string PRE_STYLE = 'name="' . url_var::PRE . url_var::STYLE . '" value="'
        . view_styles::COL_SM_4_ID . '"';
    private const string PRE_STYLE_NONE = 'name="' . url_var::PRE . url_var::STYLE . '" value=""';
    // the names of the start view and the word city as the body of their links
    private const string START_LINK_BODY = '>' . views::START_NAME . '</' . html_base::A . '>';
    private const string CITY_LINK_BODY = '>' . word_names::CITY . '</' . html_base::A . '>';

    private mixed $ui_sys_keep = null;
    private mixed $mtr_keep = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $mtr;
        $this->ui_sys_keep = $ui_sys ?? null;
        $this->mtr_keep = $mtr ?? null;
        // the selectors label their fields in the system language
        $mtr = new Translator();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $mtr;
        $ui_sys = $this->ui_sys_keep;
        $mtr = $this->mtr_keep;
    }

    public function test_set_view(): void
    {
        $test_name = 'the view of the term link is set';
        $trm_msk = new term_view();
        $trm_msk->set_view($this->view(views::START_ID, views::START_NAME));
        $msk = $trm_msk->view();
        $msk_name = $msk?->name();
        $this->assertSame(views::START_NAME, $msk_name, $test_name);

        $test_name = 'the view of the term link is removed';
        $trm_msk->set_view(null);
        $msk = $trm_msk->view();
        $this->assertNull($msk, $test_name);
    }

    public function test_set_view_id(): void
    {
        $test_name = 'the view of the term link is set by its id';
        $trm_msk = new term_view();
        $trm_msk->set_view_id(views::START_ID);
        $msk = $trm_msk->view();
        $msk_id = $msk?->id();
        $this->assertSame(views::START_ID, $msk_id, $test_name);

        $test_name = 'a view set by its id has no name, so the term link has none';
        $trm_msk->set_view($this->view(views::START_ID, views::START_NAME));
        $trm_msk->set_term($this->term(word_names::CITY_ID, word_names::CITY));
        $trm_msk->set_view_id(views::START_ID);
        $lnk_name = $trm_msk->name();
        $this->assertSame('', $lnk_name, $test_name);
    }

    public function test_set_term(): void
    {
        $test_name = 'the term of the term link is set';
        $trm_msk = new term_view();
        $trm_msk->set_term($this->term(word_names::CITY_ID, word_names::CITY));
        $trm = $trm_msk->term_linked();
        $trm_name = $trm?->name();
        $this->assertSame(word_names::CITY, $trm_name, $test_name);

        $test_name = 'the term of the term link is removed';
        $trm_msk->set_term(null);
        $trm = $trm_msk->term_linked();
        $this->assertNull($trm, $test_name);
    }

    public function test_name_linked(): void
    {
        $test_name = 'the view and the term of a term link are both linked';
        $trm_msk = new term_view();
        $trm_msk->set_view($this->view(views::START_ID, views::START_NAME));
        $trm_msk->set_term($this->term(word_names::CITY_ID, word_names::CITY));
        $lnk_html = $trm_msk->name_linked();
        $this->assertStringContainsString(self::START_LINK_BODY, $lnk_html, $test_name);
        $this->assertStringContainsString(self::CITY_LINK_BODY, $lnk_html, $test_name);

        $test_name = 'a new term link of an add form without linked objects links nothing';
        $trm_msk = new term_view();
        $lnk_html = $trm_msk->name_linked();
        $this->assertSame('', $lnk_html, $test_name);
    }

    public function test_set_term_id(): void
    {
        $test_name = 'the term of the term link is set by its id';
        $trm_msk = new term_view();
        $trm_msk->set_term_id(word_names::CITY_ID);
        $trm = $trm_msk->term_linked();
        $trm_id = $trm?->id();
        $this->assertSame(word_names::CITY_ID, $trm_id, $test_name);

        $test_name = 'a term set by its id has no name, so the term link has none';
        $trm_msk->set_view($this->view(views::START_ID, views::START_NAME));
        $trm_msk->set_term($this->term(word_names::CITY_ID, word_names::CITY));
        $trm_msk->set_term_id(word_names::CITY_ID);
        $lnk_name = $trm_msk->name();
        $this->assertSame('', $lnk_name, $test_name);
    }

    public function test_set_type_id(): void
    {
        $test_name = 'the type id selects the view link type of the request cache';
        global $ui_sys;
        $ui_sys = $this->link_type_cache();
        $trm_msk = new term_view();
        $trm_msk->set_type_id(view_link_types::MAIN_WORD_ID);
        $lnk_typ = $trm_msk->link_type();
        $typ_code_id = $lnk_typ?->get_code_id();
        $this->assertSame(view_link_types::MAIN_WORD, $typ_code_id, $test_name);

        $test_name = 'a removed type id leaves the term link without link type';
        $trm_msk->set_type_id();
        $lnk_typ = $trm_msk->link_type();
        $this->assertNull($lnk_typ, $test_name);
    }

    public function test_link_type(): void
    {
        $test_name = 'the link type is the selected word type of the request cache';
        global $ui_sys;
        $ui_sys = $this->link_type_cache();
        $trm_msk = new term_view();
        $trm_msk->set_type_id(view_link_types::SELECTED_WORD_ID);
        $lnk_typ = $trm_msk->link_type();
        $typ_name = $lnk_typ?->name();
        $this->assertSame(view_link_types::SELECTED_WORD_NAME, $typ_name, $test_name);

        $test_name = 'a new term link uses the default type, so it has no link type';
        $trm_msk = new term_view();
        $lnk_typ = $trm_msk->link_type();
        $this->assertNull($lnk_typ, $test_name);
    }

    public function test_get_style_id(): void
    {
        $test_name = 'the style of the api message overwrites the style of the linked view';
        $msg = new user_message();
        $trm_msk = new term_view();
        $lnk_json = [json_fields::ID => test_const::LINK_ID, json_fields::STYLE => view_styles::COL_SM_4_ID];
        $trm_msk->api_mapper($lnk_json, $msg);
        $sty_id = $trm_msk->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'a term link without style keeps the style of the view';
        $trm_msk = new term_view();
        $sty_id = $trm_msk->get_style_id();
        $this->assertNull($sty_id, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the link type field is changed by the url var of the type';
        $trm_msk = new term_view();
        $fld_to_url = $trm_msk->db_fld_to_url();
        $url_key = $fld_to_url[view_fields::FLD_LINK_TYPE];
        $this->assertSame(url_var::TYPE, $url_key, $test_name);

        $test_name = 'the linked view is not changed by a url var of the term link';
        $fld_to_url = $trm_msk->db_fld_to_url();
        $this->assertArrayNotHasKey(view_fields::FLD_ID, $fld_to_url, $test_name);
    }

    public function test_view_link_type_selector(): void
    {
        $test_name = 'the link type of the term link is preselected';
        $typ_lst = $this->type_cache();
        $trm_msk = new term_view();
        $trm_msk->set_type_id(view_link_types::SELECTED_WORD_ID);
        $sel_html = $trm_msk->view_link_type_selector(views::VIEW_LINK_EDIT, $typ_lst);
        $this->assertStringContainsString(self::SELECTED_WORD, $sel_html, $test_name);

        $test_name = 'a term link without link type preselects the default link type';
        $trm_msk = new term_view();
        $sel_html = $trm_msk->view_link_type_selector(views::VIEW_LINK_ADD, $typ_lst);
        $this->assertStringContainsString(self::SELECTED_MAIN_WORD, $sel_html, $test_name);
    }

    public function test_style_selector(): void
    {
        $test_name = 'the style of the term link is preselected and sent as the opening value';
        $msg = new user_message();
        $typ_lst = $this->type_cache();
        $trm_msk = new term_view();
        $lnk_json = [json_fields::ID => test_const::LINK_ID, json_fields::STYLE => view_styles::COL_SM_4_ID];
        $trm_msk->api_mapper($lnk_json, $msg);
        $sel_html = $trm_msk->style_selector(views::VIEW_LINK_EDIT, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_STYLE, $sel_html, $test_name);

        $test_name = 'a term link without style has no opening style';
        $trm_msk = new term_view();
        $sel_html = $trm_msk->style_selector(views::VIEW_LINK_ADD, $typ_lst, $msg);
        $this->assertStringContainsString(self::PRE_STYLE_NONE, $sel_html, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the style of the term link is taken from the url';
        $msg = new user_message();
        $trm_msk = new term_view();
        $trm_msk->url_mapper([url_var::ID => test_const::LINK_ID, url_var::STYLE => view_styles::COL_SM_4_ID], $msg);
        $sty_id = $trm_msk->get_style_id();
        $this->assertSame(view_styles::COL_SM_4_ID, $sty_id, $test_name);

        $test_name = 'a url without style leaves the term link without style';
        $trm_msk = new term_view();
        $trm_msk->url_mapper([url_var::ID => test_const::LINK_ID], $msg);
        $sty_id = $trm_msk->get_style_id();
        $this->assertNull($sty_id, $test_name);
    }

    /**
     * @param int $id the id of the view
     * @param string $name the name of the view
     * @return view the view with the id and the name
     */
    private function view(int $id, string $name): view
    {
        $msk = new view();
        $msk->set_id($id);
        $msk->set_name($name);
        return $msk;
    }

    /**
     * @param int $id the id of the word
     * @param string $name the name of the word
     * @return term the word with the id and the name as a term
     */
    private function term(int $id, string $name): term
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        return $wrd->term();
    }

    /**
     * @return data_object the request cache with the view link types main word and selected word
     */
    private function link_type_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose link types the asserts read
        $typ_lst = new type_lists();
        $typ_lst->set_view_link_types([
            WebSmallFixture::type_json(
                view_link_types::MAIN_WORD_ID, view_link_types::MAIN_WORD, view_link_types::MAIN_WORD_NAME),
            WebSmallFixture::type_json(
                view_link_types::SELECTED_WORD_ID, view_link_types::SELECTED_WORD, view_link_types::SELECTED_WORD_NAME),
        ], $msg);
        $dto = new data_object();
        $dto->typ_lst_cache = $typ_lst;
        return $dto;
    }

    /**
     * @return type_lists the type cache with the view link types main word and selected word and one style
     */
    private function type_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose types the asserts of the selectors read
        $typ_lst = $this->link_type_cache()->typ_lst_cache;
        $typ_lst->set_view_styles([
            WebSmallFixture::type_json(view_styles::COL_SM_4_ID, view_styles::COL_SM_4, view_styles::COL_SM_4_NAME),
        ], $msg);
        return $typ_lst;
    }
}
