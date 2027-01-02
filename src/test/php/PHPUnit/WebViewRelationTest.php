<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_relation;
use Zukunft\ZukunftCom\test\php\create\test_const;

final class WebViewRelationTest extends TestCase
{
    // the preselected option of the relation type selector, which is followed by the name of the type
    private const string SELECTED_ADD = ' selected >' . view_relation_types::ADD_NAME;
    // the names of the start and the word view as the body of their links
    private const string START_LINK_BODY = '>' . views::START_NAME . '</' . html_base::A . '>';
    private const string WORD_LINK_BODY = '>' . views::WORD_NAME . '</' . html_base::A . '>';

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

    public function test_set_parent_view(): void
    {
        $test_name = 'the parent view is set';
        $mrl = new view_relation();
        $msk = $this->view(views::START_ID, views::START_NAME);
        $mrl->set_parent_view($msk);
        $prt = $mrl->parent();
        $name = $prt?->name();
        $this->assertSame(views::START_NAME, $name, $test_name);

        $test_name = 'the parent view is removed';
        $mrl->set_parent_view(null);
        $prt = $mrl->parent();
        $this->assertNull($prt, $test_name);
    }

    public function test_set_child_view(): void
    {
        $test_name = 'the child view is set';
        $mrl = new view_relation();
        $msk = $this->view(views::WORD_ID, views::WORD_NAME);
        $mrl->set_child_view($msk);
        $cld = $mrl->child();
        $name = $cld?->name();
        $this->assertSame(views::WORD_NAME, $name, $test_name);

        $test_name = 'the child view is removed';
        $mrl->set_child_view(null);
        $cld = $mrl->child();
        $this->assertNull($cld, $test_name);
    }

    public function test_set_parent_view_id(): void
    {
        $test_name = 'the parent view is set by its id';
        $mrl = new view_relation();
        $mrl->set_parent_view_id(views::START_ID);
        $prt = $mrl->parent();
        $id = $prt?->id();
        $this->assertSame(views::START_ID, $id, $test_name);

        $test_name = 'a parent view set by its id has no name, so the relation has none';
        $mrl->set_parent_view($this->view(views::START_ID, views::START_NAME));
        $mrl->set_child_view($this->view(views::WORD_ID, views::WORD_NAME));
        $mrl->set_parent_view_id(views::START_ID);
        $name = $mrl->name();
        $this->assertSame('', $name, $test_name);
    }

    public function test_set_child_view_id(): void
    {
        $test_name = 'the child view is set by its id';
        $mrl = new view_relation();
        $mrl->set_child_view_id(views::WORD_ID);
        $cld = $mrl->child();
        $id = $cld?->id();
        $this->assertSame(views::WORD_ID, $id, $test_name);

        $test_name = 'a child view set by its id has no name, so the relation has none';
        $mrl->set_parent_view($this->view(views::START_ID, views::START_NAME));
        $mrl->set_child_view($this->view(views::WORD_ID, views::WORD_NAME));
        $mrl->set_child_view_id(views::WORD_ID);
        $name = $mrl->name();
        $this->assertSame('', $name, $test_name);
    }

    public function test_name_linked(): void
    {
        $test_name = 'the parent and the child view of a relation are both linked';
        $mrl = new view_relation();
        $mrl->set_parent_view($this->view(views::START_ID, views::START_NAME));
        $mrl->set_child_view($this->view(views::WORD_ID, views::WORD_NAME));
        $lnk_html = $mrl->name_linked();
        $this->assertStringContainsString(self::START_LINK_BODY, $lnk_html, $test_name);
        $this->assertStringContainsString(self::WORD_LINK_BODY, $lnk_html, $test_name);

        $test_name = 'a new relation of an add form without views links nothing';
        $mrl = new view_relation();
        $lnk_html = $mrl->name_linked();
        $this->assertSame('', $lnk_html, $test_name);
    }

    public function test_link_type(): void
    {
        $test_name = 'the link type of the api message is the relation type of the request cache';
        global $ui_sys;
        $ui_sys = $this->relation_type_cache();
        $msg = new user_message();
        $mrl = new view_relation();
        $mrl_json = [json_fields::ID => test_const::LINK_ID, json_fields::PREDICATE_ID => view_relation_types::ADD_ID];
        $mrl->api_mapper($mrl_json, $msg);
        $lnk_typ = $mrl->link_type();
        $typ_code_id = $lnk_typ?->get_code_id();
        $this->assertSame(view_relation_types::ADD, $typ_code_id, $test_name);

        $test_name = 'a view relation without relation type has no link type';
        $mrl = new view_relation();
        $lnk_typ = $mrl->link_type();
        $this->assertNull($lnk_typ, $test_name);
    }

    public function test_db_fld_to_url(): void
    {
        $test_name = 'the relation type field is changed by the url var of the type';
        $mrl = new view_relation();
        $fld_to_url = $mrl->db_fld_to_url();
        $url_key = $fld_to_url[view_fields::FLD_RELATION_TYPE];
        $this->assertSame(url_var::TYPE, $url_key, $test_name);

        $test_name = 'the related view is not changed by a url var of the view relation';
        $fld_to_url = $mrl->db_fld_to_url();
        $this->assertArrayNotHasKey(view_fields::FLD_ID, $fld_to_url, $test_name);
    }

    public function test_view_relation_type_selector(): void
    {
        $test_name = 'the relation type of the view relation is preselected';
        $msg = new user_message();
        $typ_lst = $this->relation_type_cache()->typ_lst_cache;
        $mrl = new view_relation();
        $mrl_json = [json_fields::ID => test_const::LINK_ID, json_fields::PREDICATE_ID => view_relation_types::ADD_ID];
        $mrl->api_mapper($mrl_json, $msg);
        $sel_html = $mrl->view_relation_type_selector(views::VIEW_RELATION_EDIT, $typ_lst);
        $this->assertStringContainsString(self::SELECTED_ADD, $sel_html, $test_name);

        $test_name = 'a view relation without relation type preselects no type';
        $mrl = new view_relation();
        $sel_html = $mrl->view_relation_type_selector(views::VIEW_RELATION_ADD, $typ_lst);
        $this->assertStringNotContainsString(self::SELECTED_ADD, $sel_html, $test_name);
    }

    public function test_url_mapper(): void
    {
        $test_name = 'the child view of the relation is taken from the url';
        $msg = new user_message();
        $mrl = new view_relation();
        $mrl->url_mapper([url_var::ID => test_const::LINK_ID, url_var::VIEW_CHILD => views::WORD_ID], $msg);
        $cld = $mrl->child();
        $id = $cld?->id();
        $this->assertSame(views::WORD_ID, $id, $test_name);

        $test_name = 'a url without child view leaves the relation without child view';
        $mrl = new view_relation();
        $mrl->url_mapper([url_var::ID => test_const::LINK_ID], $msg);
        $cld = $mrl->child();
        $this->assertNull($cld, $test_name);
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
     * @return data_object the request cache with the view relation type that adds the components
     */
    private function relation_type_cache(): data_object
    {
        $msg = new user_message(); // not reported: a fixture, whose relation type the asserts read
        $typ_lst = new type_lists();
        $typ_lst->set_view_relation_types([
            WebSmallFixture::type_json(
                view_relation_types::ADD_ID, view_relation_types::ADD, view_relation_types::ADD_NAME),
        ], $msg);
        $dto = new data_object();
        $dto->typ_lst_cache = $typ_lst;
        return $dto;
    }
}
