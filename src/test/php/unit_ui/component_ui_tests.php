<?php

/*

    test/unit/html/component.php - testing of the component display functions
    ----------------------------
  

    This file is part of zukunft.com - calc with words

    zukunft.com is free software: you can redistribute it and/or modify it
    under the terms of the GNU General Public License as
    published by the Free Software Foundation, either version 3 of
    the License, or (at your option) any later version.
    zukunft.com is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with zukunft.com. If not, see <http://www.gnu.org/licenses/agpl.html>.

    To contact the authors write to:
    Timon Zielonka <timon@zukunft.com>

    Copyright (c) 1995-2022 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\unit_ui;

use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\component_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\component\component_exe;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\component\component_link as component_link_ui;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_page;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_preview;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\test\php\create\test_components;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_log;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class component_ui_tests
{
    function run(test_cleanup $t): void
    {
        global $ui_sys;

        $html = new html_base();
        $msg = new user_message();

        $base_url = THIS_URL;
        $lan = languages::DEFAULT;
        $url_arr = [url_var::MASK => views::WORD_ID, url_var::ID => word_names::ZH_ID];

        // start the test section (ts)
        $ts = 'unit ui html component ';
        $t->header($ts);

        //$wrd_pi = new word_dsp(2, words::TN_CONST);
        $test_page = $html->text_h2('Component display test');
        /*
        $test_page .= 'with tooltip: ' . $wrd->display() . '<br>';
        $test_page .= 'with link: ' . $wrd->display_linked() . '<br>';
        $test_page .= 'del button: ' . $wrd->btn_del() . '<br>';
        $test_page .= 'table<br>';
        $test_page .= $html->tbl($wrd->th() . $wrd_pi->tr());
        $test_page .= 'del in columns: ' . $wrd->dsp_del() . '<br>';
        $test_page .= 'unlink in columns: ' . $wrd_pi->dsp_unlink($wrd->id) . '<br>';
        $test_page .= 'view header<br>';
        $test_page .= $wrd->header() . '<br>';
        */
        // this test page stacks several forms that never share a real page; pass an
        // incrementing counter so each form's field names/ids stay unique on the snapshot
        // (production renders one form per page and passes no counter -> name="k")
        $test_form_unique_id = 1;
        $cmp = new component_exe();
        $cmp->set_id(0);
        $test_page .= 'add mask<br>';
        $test_page .= $cmp->form_edit('', '', '', '', '', [], $test_form_unique_id++) . '<br>';
        $cmp = new component_exe();
        $cmp->set_id(1);
        $cmp->set_name(components::WORD_NAME);
        $cmp->description = components::WORD_COM;
        $test_page .= 'edit mask<br>';
        $test_page .= $cmp->form_edit('', '', '', '', '', [], $test_form_unique_id++) . '<br>';
        $test_page .= $t->dsp_title_named_edit($cmp, $msg);
        // the filled component has a non default type, share and protection, so its title shows
        // all three parts of the subtitle, which the hand-built component of the line above does
        // not; the included copy is used, because the api message of the excluded filled
        // component is empty
        $t_cmp = new test_components($t);
        $cmp_filled = new component($t_cmp->component_filled_included()->api_json());
        $test_page .= $t->dsp_title_named_edit($cmp_filled, $msg);
        $test_page .= $html->text_h2('buttons');
        $test_page .= 'add button: ' . $cmp->btn_add($url_arr, $base_url) . '<br>';
        $test_page .= 'edit button: ' . $cmp->btn_edit($url_arr, $base_url) . '<br>';
        $test_page .= 'del button: ' . $cmp->btn_del($url_arr, $base_url) . '<br>';
        $t->html_page_test($test_page, 'component', 'component', $msg, $base_url, $lan);

        $t->subheader($ts . 'api class');

        // the frontend builds the component_exe renderer for the component pages, which must call
        // the component api route and be named "component" to the user, not by its class name
        $test_name = 'a component renderer subclass is known to the api as a component';
        $t->assert($test_name, new component_exe()->api_class(), component::class);
        $test_name = 'an object without a renderer subclass keeps its own class';
        $t->assert($test_name, new user_ui()->api_class(), user_ui::class);

        $t->subheader($ts . 'api mapper');

        // the frontend component takes the name of the api message
        $test_name = 'the api mapper sets the name of a component';
        $cmp_map = new component();
        $cmp_map->api_mapper(json_decode($t_cmp->component()->api_json(), true), $msg);
        $t->assert($test_name, $cmp_map->name(), components::WORD_NAME);
        $msg->reset();

        // the id is mandatory, because without it a save would add a new component
        $test_name = 'a component json without an id is refused';
        $t->assert_false($test_name, $cmp_map->api_mapper([json_fields::NAME => components::WORD_NAME], $msg));
        $msg->reset();

        // a page request carries the linked view of a component link with its name
        $test_name = 'the api mapper sets the view of a component link';
        $lnk_json = $t_cmp->component_link_filled_included()->api_json([api_types::TEST_MODE, api_types::INCL_RELATED]);
        $lnk = new component_link_ui();
        $lnk->api_mapper(json_decode($lnk_json, true), $msg);
        $t->assert($test_name, $lnk->get_view()?->name(), views::START_NAME);
        $msg->reset();

        // a component link without a view in the api message has no view
        $test_name = 'a component link json without a view leaves the view empty';
        $lnk = new component_link_ui();
        $lnk->api_mapper([json_fields::ID => test_const::LINK_ID], $msg);
        $t->assert_null($test_name, $lnk->get_view()?->dsp_id());
        $msg->reset();

        $t->subheader($ts . 'title');

        // the component default page shows the component name as the page title and the type, the
        // share and the protection in the subtitle like the word default view (see base_views.json
        // component_default), so the api message of a component must carry these three fields
        $test_name = 'the type of a component is sent to the frontend';
        $t->assert_true($test_name, $cmp_filled->type_id($msg) > 0);
        $test_name = 'the share type of a component is sent to the frontend';
        $t->assert_true($test_name, $cmp_filled->share_id() > 0);
        $test_name = 'the protection type of a component is sent to the frontend';
        $t->assert_true($test_name, $cmp_filled->protection_id() > 0);

        $sfm = new system_form();
        $ttl_html = $sfm->title_named($cmp_filled, $msg);
        $test_name = 'the component title names the component';
        $t->assert_text_contains($test_name, $ttl_html, $cmp_filled->name());
        $test_name = 'the component title links to the component edit view';
        $t->assert_text_contains($test_name, $ttl_html, url_var::MASK . '=' . views::COMPONENT_EDIT_ID);
        $test_name = 'the component title has a subtitle for the type, share and protection';
        $t->assert_text_contains($test_name, $ttl_html, styles::SUBTITLE);
        // the component page is rendered by component_exe, which extends component, so the type
        // list is found for the page class as well (see type_lists::class_to_type_list)
        $test_name = 'the component subtitle names the component type';
        $t->assert_text_contains($test_name, $ttl_html,
            $ui_sys->typ_lst_cache->cmp_typ->name($cmp_filled->type_id($msg)));
        // a component without a type shows no empty subtitle brackets
        $test_name = 'a component without a type shows no subtitle';
        $cmp_plain = new component($t_cmp->component_add()->api_json());
        $t->assert_text_not_contains($test_name, $sfm->title_named($cmp_plain, $msg), styles::SUBTITLE);
        $test_name = 'the title of a component page without related phrases is no warning';
        $msg_ttl = new user_message();
        $msg_ttl->log_test_only = true;
        $sfm->title_named(new component_exe(), $msg_ttl);
        $t->assert($test_name, $msg_ttl->log_test_txt, '');
        // negative: a user is no sandbox object, so a page title of a user is not expected
        $test_name = '... but the title of an object that is not expected to have one is';
        $t->assert_log_err($test_name, fn() => $sfm->title_named(new user_ui(), $msg_ttl), 'category_subtitle', $msg_ttl);

        $t->subheader($ts . 'show name');
        $msg_ttl->log_test_only = true;
        $msg_ttl->log_test_txt = '';
        $name_html = $sfm->show_name($cmp_filled, $msg_ttl, components::SHOW_NAME)
            . $sfm->show_name_big($cmp_filled, $msg_ttl, components::SHOW_NAME_BIG);
        $test_name = 'the name components show the name of the object';
        $t->assert($test_name, $name_html, $cmp_filled->name() . html_base::h3($cmp_filled->name()));
        $test_name = '... without a warning';
        $t->assert($test_name, $msg_ttl->log_test_txt, '');
        $test_name = '... but another component without a defined name is reported';
        $t->assert_log_err($test_name, fn() => $sfm->show_name($cmp_filled, $msg_ttl, components::FORM_SAVE),
            components::FORM_SAVE, $msg_ttl);

        $t->subheader($ts . 'cancel button');
        // a confirm view has no base view, so the button returns to the back target of the url
        global $sys;
        $log_keep = $sys->log_msg_lst;
        $sys->log_msg_lst = [];
        $back_url = [url_var::BACK . url_var::MASK => views::WORD_ID, url_var::BACK . url_var::ID => word_names::ZH_ID];
        $cancel_html = $sfm->button_cancel(views::CONFIRM_EDIT_ID, null, $back_url);
        $logged = $sys->log_msg_lst;
        $sys->log_msg_lst = $log_keep;
        $test_name = 'the cancel button of a confirm view returns to the back target';
        $t->assert_text_contains($test_name, $cancel_html, url_var::MASK . url_var::EQ . views::WORD_ID);
        $test_name = '... without a warning of the missing base view';
        $t->assert($test_name, $logged, []);
        // a back target named by the code id of its view, which is no number, is kept as it is
        $test_name = '... also if the back target names its view by the code id';
        $code_back_url = [url_var::BACK . url_var::MASK => views::WORD, url_var::BACK . url_var::ID => word_names::ZH_ID];
        $code_cancel_html = $sfm->button_cancel(views::CONFIRM_EDIT_ID, null, $code_back_url);
        $t->assert_text_contains($test_name, $code_cancel_html, url_var::MASK . url_var::EQ . views::WORD);
        // negative: so not to the view 0, which would show the start page
        $test_name = '... and not to the view 0';
        $t->assert_text_not_contains($test_name, $code_cancel_html, url_var::MASK . url_var::EQ . '0');

        $t->subheader($ts . 'show fields');
        global $ui_sys;
        global $mtr;

        // the component default page shows the style, the calculation formula and the linked
        // component below each other (see base_views.json component_default); the names are
        // resolved from the request caches, because the page url only carries the ids, and each
        // field carries its label, which stays when the field has no value, because the label is
        // what tells the user that the component has this field and that it is not set
        $test_name = 'the style of a component is shown with its user-readable name and its label';
        $t->assert($test_name, $sfm->show_style($cmp_filled),
            $t->labeled(msg_id::FORM_SELECT_VIEW_STYLE, view_styles::COL_SM_4_NAME));
        $test_name = 'a component without a style shows only the style label';
        $t->assert($test_name, $sfm->show_style($cmp_plain),
            $t->labeled(msg_id::FORM_SELECT_VIEW_STYLE, ''));

        $test_name = 'the owner of a component is shown';
        $cmp_owned = new component();
        $cmp_owned->url_mapper([url_var::OWNER => users::SYSTEM_TEST_NAME], $msg);
        $t->assert($test_name, $sfm->show_owner($cmp_owned), users::SYSTEM_TEST_NAME);
        $test_name = 'a component without a known owner shows an empty text';
        $t->assert($test_name, $sfm->show_owner($cmp_plain), '');

        $test_name = 'the calculation formula of a component is shown with a link';
        $cmp_frm = new component();
        $cmp_frm->url_mapper([url_var::FORMULA => (string)formula_names::SCALE_TO_SEC_ID], $msg);
        $t->assert_text_contains($test_name, $sfm->show_formula($cmp_frm), formula_names::SCALE_TO_SEC);
        $test_name = 'the calculation formula of a component is shown with its label';
        $t->assert_text_order($test_name, $sfm->show_formula($cmp_frm),
            $mtr->txt(msg_id::FORM_SELECT_FORMULA), formula_names::SCALE_TO_SEC);
        $test_name = 'a component without a formula shows only the formula label';
        $t->assert($test_name, $sfm->show_formula($cmp_plain),
            $t->labeled(msg_id::FORM_SELECT_FORMULA, ''));

        // the confirm view gets only the ids from the url, so it resolves the formula id to the
        // formula name like the source and the view id (see ui_preview::formula_name_by_id)
        $test_name = 'the confirm view names the formula of a pending change';
        $frm_chg_url = [
            url_var::FORMULA => (string)formula_names::SCALE_TO_SEC_ID,
            url_var::PRE . url_var::FORMULA => '0'
        ];
        $frm_chg_html = new ui_preview()->popup_changes($msg, $frm_chg_url, $cmp_frm, true);
        $t->assert_text_contains($test_name, $frm_chg_html, formula_names::SCALE_TO_SEC);
        // negative: a component that had no formula shows 'not set' as the value before the change
        $test_name = '... and shows a formula that was not set as not set';
        $t->assert_text_contains($test_name, $frm_chg_html, $mtr->txt(msg_id::NOT_SET));
        $msg->reset();

        // the linked component and the type of that link belong together, so one page field shows
        // the name of the linked component with the link type name in brackets behind it
        $test_name = 'the linked component of a component is shown with its label and a link';
        $cmp_lnk_cmp = new component();
        $cmp_lnk_cmp->url_mapper([
            url_var::LINKED_COMPONENT => (string)components::SOLUTION_PRIO_TITLE_ID,
            url_var::COMPONENT_LINK_TYPE => (string)component_link_types::ALWAYS_ID], $msg);
        $t->assert_text_order($test_name, $sfm->show_linked_component($cmp_lnk_cmp),
            $mtr->txt(msg_id::SHOW_FIELD_LINKED_COMPONENT), components::SOLUTION_PRIO_TITLE_NAME);
        $test_name = 'the linked component of a component names the type of the link';
        $t->assert_text_contains($test_name, $sfm->show_linked_component($cmp_lnk_cmp),
            $ui_sys->typ_lst_cache->cmp_lnk_typ->name(component_link_types::ALWAYS_ID));
        $test_name = 'a component without a linked component shows only the label';
        $t->assert($test_name, $sfm->show_linked_component($cmp_plain),
            $t->labeled(msg_id::SHOW_FIELD_LINKED_COMPONENT, ''));

        // the components are cached as part of the system views, so the name of a component
        // known by id only is taken from the view that uses it
        $test_name = 'a component of the request cache is found by its id';
        $t->assert($test_name,
            $ui_sys->typ_lst_cache->get_component_by_id(components::SOLUTION_PRIO_TITLE_ID)?->name(),
            components::SOLUTION_PRIO_TITLE_NAME);
        $test_name = 'a component that no view uses is not in the request cache';
        $t->assert_null($test_name,
            $ui_sys->typ_lst_cache->get_component_by_id(components::COL_FIRST_ID));
        $test_name = 'a component without a linked component asks the cache for nothing';
        $t->assert_null($test_name, $ui_sys->typ_lst_cache->get_component_by_id(null));

        $test_name = 'the row phrase of a component is shown with its label and a link';
        $t->assert_text_order($test_name, $sfm->show_row_phrase($cmp_filled, $ui_sys->phr_lst),
            $mtr->txt(msg_id::FORM_SELECT_PHRASE_ROW), words::YEAR_CAP);
        $test_name = 'the column phrase of a component is shown with its label and a link';
        $t->assert_text_order($test_name, $sfm->show_col_phrase($cmp_filled, $ui_sys->phr_lst),
            $mtr->txt(msg_id::FORM_SELECT_PHRASE_COL), word_names::CANTON);
        $test_name = 'the sub column phrase of a component is shown with its label and a link';
        $t->assert_text_order($test_name, $sfm->show_col_sub_phrase($cmp_filled, $ui_sys->phr_lst),
            $mtr->txt(msg_id::FORM_SELECT_PHRASE_COL_SUB), word_names::CITY);
        $test_name = 'a component without a row phrase shows only the row phrase label';
        $t->assert($test_name, $sfm->show_row_phrase($cmp_plain, $ui_sys->phr_lst),
            $t->labeled(msg_id::FORM_SELECT_PHRASE_ROW, ''));
        $test_name = 'a component without a column phrase shows only the column phrase label';
        $t->assert($test_name, $sfm->show_col_phrase($cmp_plain, $ui_sys->phr_lst),
            $t->labeled(msg_id::FORM_SELECT_PHRASE_COL, ''));
        $test_name = 'a component without a sub column phrase shows only the sub column phrase label';
        $t->assert($test_name, $sfm->show_col_sub_phrase($cmp_plain, $ui_sys->phr_lst),
            $t->labeled(msg_id::FORM_SELECT_PHRASE_COL_SUB, ''));

        $t->subheader($ts . 'select');

        // the component add and edit form preselects the style that the component has now, so that
        // saving the form does not silently change it, and sends the same id as the opening value
        // for the confirm view (see db_object::add_pre_value); the expected html is the same
        // selector asked for the expected id, so the test does not depend on the html format
        $sty_lst = $ui_sys->typ_lst_cache->msk_sty;
        $test_name = 'the style selector preselects the style of the component';
        $t->assert($test_name,
            $cmp_filled->style_selector(views::COMPONENT_EDIT, $ui_sys->typ_lst_cache, $msg),
            $sty_lst->selector(views::COMPONENT_EDIT, view_styles::COL_SM_4_ID)
            . $html->form_hidden(url_var::PRE . url_var::STYLE, (string)view_styles::COL_SM_4_ID));
        $test_name = 'a component without a style preselects the default style';
        $t->assert($test_name,
            $cmp_plain->style_selector(views::COMPONENT_ADD, $ui_sys->typ_lst_cache, $msg),
            $sty_lst->selector(views::COMPONENT_ADD, $sty_lst->default_id())
            . $html->form_hidden(url_var::PRE . url_var::STYLE, (string)$sty_lst->default_id()));

        $t->subheader($ts . 'component views');

        // the component default page lists the views that use the component; the views come from
        // the request cache that also provides the views for the page rendering itself
        $list = new ui_list();
        $test_name = 'the views that use the component are listed';
        $views_html = $list->component_views($cmp_filled, $msg);
        $t->assert_text_contains($test_name, $views_html, views::START_NAME);
        $test_name = 'the listed views link to the view default page';
        $t->assert_text_contains($test_name, $views_html, url_var::MASK . '=' . views::VIEW_DEFAULT_ID);
        $test_name = 'an unused component shows the not used message';
        $t->assert($test_name, $list->component_views($cmp_plain, $msg),
            $mtr->txt(msg_id::INFO_NOT_USED_IN_VIEWS));


        $t->subheader($ts . 'view tab box');

        // the component default page shows the change log and the user overwrites in the tab box
        // (see the 'component tab box' of base_views.json); a component has no related views of
        // its own, because the views that use it are listed by the 'component views' component
        $t_log = new test_log($t);
        $t_usr = new test_users();
        $cmp_related = $t_cmp->component_filled_included();
        $cmp_related->changes_related = $t_log->log_list_component();
        // test mode so the backend emits the given list without loading it from the database
        $cmp_json = json_decode($cmp_related->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]), true);

        $test_name = 'the changes of a component are sent to the frontend';
        $t->assert_true($test_name, ($cmp_json[json_fields::CHANGES] ?? []) != []);

        // the overwrites are read from the user sandbox table, which the test mode skips, so the
        // 'my' rows are added here like on the word and the formula page
        $cmp_json[json_fields::USER_OVERWRITES] = [
            [
                json_fields::FIELD => fields::FLD_DESCRIPTION,
                json_fields::USR_VALUE => 'my component description',
                json_fields::STD_VALUE => components::WORD_COM,
            ],
        ];
        $cmp_tab = new component(json_encode($cmp_json));

        $test_name = 'the changes of a component reach the frontend component object';
        $t->assert_true($test_name, $cmp_tab->chg_log != null and !$cmp_tab->chg_log->is_empty());

        $views_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_VIEWS)) . '"';
        $log_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_LOG)) . '"';
        $my_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_MY)) . '"';
        $usr_tab_keep = $ui_sys->usr ?? null;
        // the user comes from the factory, because the my tab is only shown to a user with an id
        $ui_sys->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $tab_html = $list->view_tab_box($cmp_tab, $msg, true);

        $test_name = 'the component page shows the changes tab';
        $t->assert_text_contains($test_name, $tab_html, $log_tab_ref);
        $test_name = '... with the change that added the component';
        $t->assert_text_contains($test_name, $tab_html, components::WORD_NAME);

        $test_name = 'the user with component overwrites sees the my tab';
        $t->assert_text_contains($test_name, $tab_html, $my_tab_ref);
        $test_name = '... with the user value and the standard value of the overwritten field';
        $t->assert_text_contains($test_name, $tab_html, 'my component description');
        $t->assert_text_contains($test_name, $tab_html, components::WORD_COM);

        // like on the word page the undo icon links to the confirm page of the component edit view
        // that sets the field back to the standard value (see component::db_fld_to_url)
        $test_name = '... and an undo link to the confirm page for the overwritten field';
        $t->assert_text_contains($test_name, $tab_html, icons::UNDO);
        $t->assert_text_contains($test_name, $tab_html,
            url_var::MASK . '=' . views::COMPONENT_EDIT_ID);
        $t->assert_text_contains($test_name, $tab_html,
            url_var::DESCRIPTION . '=' . urlencode(components::WORD_COM));
        $t->assert_text_contains($test_name, $tab_html,
            url_var::PRE . url_var::DESCRIPTION . '=' . urlencode('my component description'));
        $t->assert_text_contains($test_name, $tab_html, url_var::STEP . '=' . url_var::STEP_CONFIRM);

        // the views that use the component are shown by their own component, so the tab box of a
        // component page never has a views tab
        $test_name = 'the component page shows no views tab';
        $t->assert_text_not_contains($test_name, $tab_html, $views_tab_ref);

        $test_name = 'a component without overwrites shows no my tab';
        $cmp_no_ovr = new component($t_cmp->component_filled_included()->api_json());
        $t->assert_text_not_contains($test_name, $list->view_tab_box($cmp_no_ovr, $msg, true), $my_tab_ref);

        $test_name = 'without a logged in user the component page shows no my tab';
        unset($ui_sys->usr);
        $t->assert_text_not_contains($test_name, $list->view_tab_box($cmp_tab, $msg, true), $my_tab_ref);

        // restore the session user for the following tests
        if ($usr_tab_keep == null) {
            unset($ui_sys->usr);
        } else {
            $ui_sys->usr = $usr_tab_keep;
        }


        $t->subheader($ts . 'link title');

        // the component link default page shows the generated link name as the page title with
        // the linked view and component as links in the subtitle (see base_views.json
        // component_link_default); a page request (INCL_RELATED) carries the names of the linked
        // objects, so that the subtitle links have a text and not only a target
        $lnk = new component_link_ui($t_cmp->component_link_filled_included()->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]));
        $ttl_html = $sfm->title_link($lnk, $msg);
        $test_name = 'the component link title names the linked view';
        $t->assert_text_contains($test_name, $ttl_html, views::START_NAME);
        $test_name = '... and the linked component';
        $t->assert_text_contains($test_name, $ttl_html, components::WORD_NAME);
        $test_name = 'the component link title links to the component link edit view';
        $t->assert_text_contains($test_name, $ttl_html, url_var::MASK . '=' . views::COMPONENT_LINK_EDIT_ID);
        $test_name = 'the component link title has a subtitle for the share and protection';
        $t->assert_text_contains($test_name, $ttl_html, styles::SUBTITLE);

        // the page url carries only the ids of the linked objects, so the names of the subtitle
        // links come from the request cache
        $test_name = 'the component link title of a page url names the linked objects';
        $lnk_url = new component_link_ui();
        $lnk_url->url_mapper([
            url_var::ID => test_const::LINK_ID,
            url_var::VIEW => (string)views::START_ID,
            url_var::COMPONENT => (string)components::WORD_ID
        ], $msg, $ui_sys);
        $url_html = $sfm->title_link($lnk_url, $msg);
        $t->assert_text_contains($test_name, $url_html, views::START_NAME);
        $t->assert_text_contains($test_name . ' and the component', $url_html, components::WORD_NAME);
        $test_name = 'an empty view of the url is no view';
        $lnk_url = new component_link_ui();
        $lnk_url->url_mapper([
            url_var::ID => test_const::LINK_ID,
            url_var::VIEW => '',
            url_var::COMPONENT => components::WORD_NAME
        ], $msg, $ui_sys);
        $t->assert($test_name, $lnk_url->get_view()?->id(), 0);
        $test_name = '... and a text is no component';
        $t->assert($test_name, $lnk_url->get_component()?->id(), 0);

        // a fresh component link of an add form shows no empty subtitle brackets and has an
        // empty name, never a 'objects not set' placeholder as the page title
        $test_name = 'a fresh component link shows no subtitle';
        $lnk_new = new component_link_ui();
        $t->assert_text_not_contains($test_name, $sfm->title_link($lnk_new, $msg), styles::SUBTITLE);
        $test_name = 'a fresh component link has an empty name';
        $t->assert($test_name, $lnk_new->name(), '');


        $t->subheader($ts . 'link fields');

        // the component link default page shows the fields that the user can change on the link
        // itself: where the component is placed within the view, in which order, with which style
        // and who owns the link (see base_views.json component_link_default); the three fields
        // stand below each other, so each carries its label
        $test_name = 'the component link page shows the position type as the link type';
        $t->assert($test_name, $sfm->show_link_type($lnk),
            $t->labeled(msg_id::SHOW_FIELD_LINK_TYPE, position_types::SIDE_NAME));
        $test_name = 'the component link page shows the order number';
        $t->assert($test_name, $sfm->show_order_nbr($lnk),
            $t->labeled(msg_id::SHOW_FIELD_ORDER_NBR, (string)$lnk->order_nbr));
        $test_name = 'the component link page shows the style that overwrites the component style';
        $t->assert($test_name, $sfm->show_style($lnk),
            $t->labeled(msg_id::FORM_SELECT_VIEW_STYLE, view_styles::COL_SM_8_NAME));

        // a fresh link has no position type and no style of its own, so the fields show their
        // label without a value instead of showing a wrong default
        $test_name = 'a fresh component link shows no link type';
        $t->assert($test_name, $sfm->show_link_type($lnk_new),
            $t->labeled(msg_id::SHOW_FIELD_LINK_TYPE, ''));
        $test_name = 'a fresh component link shows no style';
        $t->assert($test_name, $sfm->show_style($lnk_new),
            $t->labeled(msg_id::FORM_SELECT_VIEW_STYLE, ''));


        $t->subheader($ts . 'link tab box');

        // the component link default page shows the change log and the user overwrites in the tab
        // box; a link has no related views, so the tab box of a link page has no views tab
        $lnk_related = $t_cmp->component_link_filled_included();
        $lnk_related->changes_related = $t_log->log_list_component_link();
        // test mode so the backend emits the given list without loading it from the database
        $lnk_json = json_decode($lnk_related->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]), true);

        $test_name = 'the changes of a component link are sent to the frontend';
        $t->assert_true($test_name, ($lnk_json[json_fields::CHANGES] ?? []) != []);

        // the overwrites are read from the user sandbox table, which the test mode skips, so the
        // 'my' rows are added here like on the word and the formula link page
        $lnk_json[json_fields::USER_OVERWRITES] = [
            [
                json_fields::FIELD => component_link::FLD_ORDER_NBR,
                json_fields::USR_VALUE => (string)test_const::COMPONENT_LINK_ORDER_NBR,
                json_fields::STD_VALUE => '1',
            ],
        ];
        $lnk_tab = new component_link_ui(json_encode($lnk_json));

        $usr_tab_keep = $ui_sys->usr ?? null;
        // the user comes from the factory, because the my tab is only shown to a user with an id
        $ui_sys->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $tab_html = $list->view_tab_box($lnk_tab, $msg, true);

        $test_name = 'the component link page shows the changes tab';
        $t->assert_text_contains($test_name, $tab_html, $log_tab_ref);
        $test_name = '... with the changed order number';
        $t->assert_text_contains($test_name, $tab_html, (string)test_const::COMPONENT_LINK_ORDER_NBR);

        $test_name = 'the user with component link overwrites sees the my tab';
        $t->assert_text_contains($test_name, $tab_html, $my_tab_ref);

        // a link has no views of its own, so the tab box of a link page never has a views tab
        $test_name = 'the component link page shows no views tab';
        $t->assert_text_not_contains($test_name, $tab_html, $views_tab_ref);

        // restore the session user for the following tests
        if ($usr_tab_keep == null) {
            unset($ui_sys->usr);
        } else {
            $ui_sys->usr = $usr_tab_keep;
        }


        $t->subheader($ts . 'preview');

        // the component edit view shows the edited component for the sample phrase of the url, so that the
        // user sees the change on a real phrase before the save; the test mode takes the phrase from the cache
        $pre_page = new system_page();
        $pre_dto = new data_object();
        $pre_dto->online = false;
        $pre_dto->typ_lst_cache = $ui_sys->typ_lst_cache;
        $pre_dto->phr_lst = $ui_sys->phr_lst;
        // the url of the edit form also posts the id, the name and the type, which the url mapper else resets
        $cmp_pre = new component_exe($t_cmp->component()->api_json());
        $cmp_pre->url_mapper([
            url_var::ID => components::WORD_ID,
            url_var::NAME => components::WORD_NAME,
            url_var::COMPONENT_TYPE => component_types::PHRASE_NAME_ID,
            url_var::SAMPLE_PHRASE => (string)word_names::CANTON_ID
        ], $msg);
        $pre_html = $pre_page->preview($cmp_pre, $msg, msg_id::FORM_FIELD_PREVIEW_CHANGE_COMPONENTS,
            views::COMPONENT_EDIT, views::COMPONENT_EDIT_ID, $pre_dto, true, []);
        $test_name = 'the preview shows the edited component for the sample phrase';
        $t->assert_text_contains($test_name, $pre_html, word_names::CANTON);
        $test_name = '... and posts the sample phrase again with the form';
        $t->assert_text_contains($test_name, $pre_html,
            $html->form_hidden(url_var::SAMPLE_PHRASE, (string)word_names::CANTON_ID));
        $msg->reset();

        // the preview is within the edit form, so a previewed form component must not post its fields
        // e.g. the name field with the name of the sample phrase after the typed name of the component
        $cmp_form = new component_exe($t_cmp->component_rename()->api_json());
        $cmp_form->url_mapper([
            url_var::ID => components::FORM_NAME_ID,
            url_var::NAME => components::FORM_NAME_NAME,
            url_var::COMPONENT_TYPE => component_types::FORM_FIELD_NAME_ID,
            url_var::SAMPLE_PHRASE => (string)word_names::CANTON_ID
        ], $msg);
        $form_pre_html = $pre_page->preview($cmp_form, $msg, msg_id::FORM_FIELD_PREVIEW_CHANGE_COMPONENTS,
            views::COMPONENT_EDIT, views::COMPONENT_EDIT_ID, $pre_dto, true, []);
        // the title names the sample phrase too, so the field is checked by its value
        $test_name = 'the preview of a form component shows its field for the sample phrase';
        $t->assert_text_contains($test_name, $form_pre_html, html_base::VALUE . '="' . word_names::CANTON . '"');
        $test_name = '... but posts only the sample phrase';
        $t->assert($test_name, array_keys($t->posted_vars($form_pre_html)), [url_var::SAMPLE_PHRASE]);
        $test_name = '... so the save of the edited component keeps the typed name';
        $edit_html = new system_form()->form_name($cmp_form, '') . $form_pre_html;
        $t->assert($test_name, $t->posted_vars($edit_html)[url_var::NAME] ?? '', components::FORM_NAME_NAME);
        $msg->reset();

        // negative: without a sample phrase the preview says so instead of showing the component
        $test_name = 'a component edit view without a sample phrase shows the hint';
        $cmp_no_pre = new component_exe($t_cmp->component()->api_json());
        $t->assert($test_name, $pre_page->preview($cmp_no_pre, $msg, msg_id::FORM_FIELD_PREVIEW_CHANGE_COMPONENTS,
            views::COMPONENT_EDIT, views::COMPONENT_EDIT_ID, $pre_dto, true, []),
            $html->p($mtr->txt(msg_id::COMPONENT_PREVIEW_NO_SAMPLE)));
        $msg->reset();

        // negative: a sample phrase that is not found gives its own hint
        $test_name = 'a sample phrase that is not found shows the not found hint';
        $pre_dto_empty = new data_object();
        $pre_dto_empty->online = false;
        $pre_dto_empty->typ_lst_cache = $ui_sys->typ_lst_cache;
        $t->assert($test_name, $pre_page->preview($cmp_pre, $msg, msg_id::FORM_FIELD_PREVIEW_CHANGE_COMPONENTS,
            views::COMPONENT_EDIT, views::COMPONENT_EDIT_ID, $pre_dto_empty, true, []),
            $html->p($mtr->txt(msg_id::COMPONENT_PREVIEW_SAMPLE_NOT_FOUND)));
        $msg->reset();
    }

}