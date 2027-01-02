<?php

/*

    test/unit/html/view.php - testing of the html frontend functions for view
    -----------------------
  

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

use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\component_list;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\term_view as term_view_ui;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\view\view_list;
use Zukunft\ZukunftCom\main\php\web\view\view_relation as view_relation_ui;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\position_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_log;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class view_ui_tests
{
    function run(test_cleanup $t, frontend $ui): void
    {
        global $mtr;
        global $ui_sys;

        $html = new html_base();
        $t_msk = new test_views($t);
        $msg = new user_message();

        $base_url = THIS_URL;
        $lan = languages::DEFAULT;
        $url_arr = [url_var::MASK => views::VIEW_EDIT_ID, url_var::ID => views::WORD_ID];

        // start the test section (ts)
        $ts = 'unit ui html view ';
        $t->header($ts);

        $msk = new view($t_msk->view()->api_json());
        $test_page = $html->text_h2('view display test');
        $test_page .= 'with tooltip: ' . $msk->name_tip() . '<br>';
        $test_page .= 'with link: ' . $msk->name_link() . '<br>';
        $test_page .= $html->text_h2('buttons');
        $test_page .= 'add button: ' . $msk->btn_add($url_arr, $base_url) . '<br>';
        $test_page .= 'edit button: ' . $msk->btn_edit($url_arr, $base_url) . '<br>';
        $test_page .= 'del button: ' . $msk->btn_del($url_arr, $base_url) . '<br>';
        $test_page .= $html->text_h2('select');
        $from_rows = $msk->view_type_selector(views::VIEW_EDIT, $ui->dto->typ_lst_cache, $msg) . '<br>';
        //$from_rows .= $msk->component_selector(views::VIEW_EDIT, '', 1) . '<br>';
        $test_page .= $html->form(views::VIEW_EDIT, $from_rows);
        $test_page .= $t->dsp_title_named_edit($msk, $msg);
        // the filled view has a non default type, share and protection, so its title shows all
        // three parts of the subtitle, which the plain view of the line above does not
        $msk_filled = new view($t_msk->view_filled_included()->api_json());
        $test_page .= $t->dsp_title_named_edit($msk_filled, $msg);

        $t->subheader($ts . 'title');

        // the view default page shows the view name as the page title and the type, the share
        // and the protection in the subtitle like the word default view (see base_views.json
        // view_default), so the api message of a view must carry these three fields
        $test_name = 'the type of a view is sent to the frontend';
        $t->assert_true($test_name, $msk_filled->type_id($msg) > 0);
        $test_name = 'the share type of a view is sent to the frontend';
        $t->assert_true($test_name, $msk_filled->share_id() > 0);
        $test_name = 'the protection type of a view is sent to the frontend';
        $t->assert_true($test_name, $msk_filled->protection_id() > 0);

        $sfm = new system_form();
        $ttl_html = $sfm->title_named($msk_filled, $msg);
        $test_name = 'the view title names the view';
        $t->assert_text_contains($test_name, $ttl_html, $msk_filled->name());
        $test_name = 'the view title links to the view edit view';
        $t->assert_text_contains($test_name, $ttl_html, url_var::MASK . '=' . views::VIEW_EDIT_ID);
        $test_name = 'the view title has a subtitle for the type, share and protection';
        $t->assert_text_contains($test_name, $ttl_html, styles::SUBTITLE);
        // a view without type, share and protection set shows no empty subtitle brackets
        $test_name = 'a view without a type shows no subtitle';
        $t->assert_text_not_contains($test_name, $sfm->title_named($msk, $msg), styles::SUBTITLE);

        $t->subheader($ts . 'api mapper');

        // the view base part of the mapper takes the display style of the api message
        $test_name = 'the view base part of the mapper sets the style';
        $msk_map = new view();
        $msk_map->api_mapper(json_decode($t_msk->view_filled_included()->api_json(), true), $msg);
        $t->assert($test_name, $msk_map->get_style_id(), view_styles::COL_SM_4_ID);
        $msg->reset();

        // the id is mandatory, because without it a save would add a new view
        $test_name = 'a view json without an id is refused';
        $t->assert_false($test_name, $msk_map->api_mapper([json_fields::NAME => views::START_NAME], $msg));
        $msg->reset();

        // the api message of a view relation carries the id of the parent view
        $test_name = 'the api mapper sets the parent view of a view relation';
        $mrl = new view_relation_ui();
        $mrl->api_mapper(json_decode($t_msk->view_relation_filled_included()->api_json(), true), $msg);
        $t->assert($test_name, $mrl->parent()?->id(), views::WORD_EDIT_ID);
        $msg->reset();

        // a view relation without a parent view in the api message has no parent view
        $test_name = 'a view relation json without a parent leaves the parent view empty';
        $mrl = new view_relation_ui();
        $mrl->api_mapper([json_fields::ID => test_const::LINK_ID], $msg);
        $t->assert_null($test_name, $mrl->parent()?->dsp_id());
        $msg->reset();

        // a page request carries the linked view with its name
        $test_name = 'the api mapper sets the view of a term view';
        $trm_msk_json = $t_msk->term_view_filled_included()->api_json([api_types::TEST_MODE, api_types::INCL_RELATED]);
        $trm_msk = new term_view_ui();
        $trm_msk->api_mapper(json_decode($trm_msk_json, true), $msg);
        $t->assert($test_name, $trm_msk->view()?->name(), views::MATH_CONST_NAME);
        $msg->reset();

        // the page request carries the linked term too
        $test_name = 'the api mapper sets the term of a term view';
        $trm_linked = $trm_msk->term_linked();
        $t->assert($test_name, $trm_linked?->id(), $t_msk->term_view()->term()->id());

        // a term view without a term in the api message has no term
        $test_name = 'a term view json without a term leaves the term empty';
        $trm_msk = new term_view_ui();
        $trm_msk->api_mapper([json_fields::ID => test_const::LINK_ID], $msg);
        $t->assert_null($test_name, $trm_msk->term_linked()?->dsp_id());
        $msg->reset();

        $t->subheader($ts . 'show fields');

        // the view default page shows the name of the display style (see base_views.json
        // view_default), so the api message of a view must carry the style id
        $test_name = 'the style of a view is sent to the frontend';
        $t->assert_true($test_name, $msk_filled->get_style_id() > 0);
        $test_name = 'the style of a view is shown with its user-readable name and its label';
        $t->assert($test_name, $sfm->show_style($msk_filled),
            $t->labeled(msg_id::FORM_SELECT_VIEW_STYLE, view_styles::COL_SM_4_NAME));
        // a view without a style shows the style label without a name and never a php warning
        $test_name = 'a view without a style shows only the style label';
        $t->assert($test_name, $sfm->show_style($msk),
            $t->labeled(msg_id::FORM_SELECT_VIEW_STYLE, ''));

        // the view default page shows the owner (the user who created the view and defines the
        // standard values), which the page url resp. the api message carries as the user name
        $test_name = 'the owner of a view is shown';
        $msk_owned = new view();
        $msk_owned->url_mapper([url_var::OWNER => users::SYSTEM_TEST_NAME], $msg);
        $t->assert($test_name, $sfm->show_owner($msk_owned), users::SYSTEM_TEST_NAME);
        $test_name = 'a view without a known owner shows an empty text';
        $t->assert($test_name, $sfm->show_owner($msk), '');

        // the confirm and the undo link of a view are built from its page url, so the url array of a
        // view carries the type in the view type url var that the view form posts and not in the
        // generic type var of the parent (see view::to_url_array), plus the style
        $test_name = 'the page url of a view carries the view type and the style';
        $msk_url_arr = $msk_filled->to_url_array($msg);
        $t->assert($test_name, $msk_url_arr[url_var::VIEW_TYPE] ?? '', $msk_filled->type_id($msg));
        $t->assert($test_name . ' and the style', $msk_url_arr[url_var::STYLE] ?? '', view_styles::COL_SM_4_ID);
        $t->assert_contains_not($test_name . ' and not the generic type', array_keys($msk_url_arr), url_var::TYPE);
        $test_name = 'the page url of a view without a type and a style has neither';
        $msk_url_arr = $msk->to_url_array($msg);
        $t->assert_contains_not($test_name, array_keys($msk_url_arr),
            [url_var::TYPE, url_var::VIEW_TYPE, url_var::STYLE]);

        $t->subheader($ts . 'view components');

        // the view default page lists the components of the shown view sorted by their position;
        // the components come from the request cache that also provides the views for the page
        // rendering itself, because the page url only carries the view id
        $list = new ui_list();
        $test_name = 'the components of the start view are listed';
        $cmp_html = $list->view_components($msk, $msg);
        $t->assert_text_contains($test_name, $cmp_html, components::WORD_NAME);
        $test_name = 'the listed components link to the component default page';
        $t->assert_text_contains($test_name, $cmp_html, url_var::MASK . '=' . views::COMPONENT_DEFAULT_ID);
        // each component is one table row with the position number, the linked name and
        // the position type name, so the page shows the layout order of the view
        $test_name = 'the position number of the first component is shown';
        $t->assert_text_contains($test_name, $cmp_html, $html->td('1'));
        $test_name = 'the position type of the first component is shown';
        $t->assert_text_contains($test_name, $cmp_html, $html->td(position_types::BELOW_NAME));
        $test_name = 'the components are sorted by their position in the view';
        $cmp_lst = $ui_sys->typ_lst_cache->get_view_by_id($msk->id())->get_component_list();
        $sorted = $cmp_lst->sorted_by_position();
        $t->assert($test_name, $sorted[0]->position <= $sorted[count($sorted) - 1]->position, true);

        // negative: a component list without components has nothing to sort
        $test_name = 'an empty component list is sorted to an empty list';
        $cmp_lst_empty = new component_list();
        $sorted_empty = $cmp_lst_empty->sorted_by_position();
        $t->assert($test_name, $sorted_empty, []);

        // a view that is not in the cache or has no components gets the no-components message
        $test_name = 'a view without components shows the no-components message';
        $msk_empty = new view($t_msk->view_add()->api_json());
        $t->assert($test_name, $list->view_components($msk_empty, $msg),
            $mtr->txt(msg_id::INFO_VIEW_HAS_NO_COMPONENTS));
        // negative: a view without components in its api message has an empty component list
        $test_name = 'a view without components has an empty component list';
        $cmp_lst_empty = $msk_empty->get_component_list();
        $t->assert($test_name, $cmp_lst_empty->count(), 0);

        // beside the position, the name and the position type each row offers the icons to change
        // or to remove the component link; the add row has no link yet, so it shows no icons
        $test_name = 'each component link offers the edit icon';
        $t->assert($test_name, substr_count($cmp_html, icons::EDIT), count($sorted));
        $test_name = 'the edit icon opens the component link edit view';
        $t->assert_text_contains($test_name, $cmp_html, url_var::MASK . '=' . views::COMPONENT_LINK_EDIT_ID);
        $test_name = 'each component link offers the delete icon';
        $t->assert($test_name, substr_count($cmp_html, icons::DEL), count($sorted));
        $test_name = 'the delete icon opens the component link delete view';
        $t->assert_text_contains($test_name, $cmp_html, url_var::MASK . '=' . views::COMPONENT_LINK_DEL_ID);

        // the last row offers every component of the frontend cache and the add action that opens
        // the confirm page which links the selected component to the shown view
        $test_name = 'the component list offers a component to select';
        $t->assert_text_contains($test_name, $cmp_html, url_var::COMPONENT);
        $test_name = 'more than one component can be selected';
        $cmp_names = $ui_sys->typ_lst_cache->msk_sys->component_names();
        $t->assert_true($test_name, count($cmp_names) > 1);
        $test_name = 'the components to select are sorted by name';
        $names = array_values($cmp_names);
        $t->assert_true($test_name, strnatcmp($names[0], $names[count($names) - 1]) <= 0);
        $test_name = 'a view list without views offers no component to select';
        $t->assert($test_name, new view_list()->component_names(), []);
        $test_name = 'the add row of the component list posts the component link add mask';
        $t->assert_text_contains($test_name, $cmp_html,
            $html->form_hidden(url_var::MASK, (string)views::COMPONENT_LINK_ADD_ID));
        $test_name = 'the add row of the component list asks to confirm the link';
        $t->assert_text_contains($test_name, $cmp_html,
            $html->form_hidden(url_var::STEP, url_var::STEP_CONFIRM));
        $test_name = 'the component list links the new component to the shown view';
        $t->assert_text_contains($test_name, $cmp_html,
            $html->form_hidden(url_var::VIEW, (string)$msk->id()));
        $test_name = 'the new component is linked behind the last component of the view';
        $t->assert_text_contains($test_name, $cmp_html,
            $html->form_hidden(url_var::POSITION, (string)($sorted[count($sorted) - 1]->position + 1)));

        // the add row has no position number yet, so the position column offers the add action as
        // a plain text like the position numbers above; the column and the add text say what is
        // selected, so the field shows no label but the short empty entry with the tooltip
        $test_name = 'the add row offers the add action instead of a position number';
        $add_html = $html->button_submit_text($mtr->txt(msg_id::ADD), views::COMPONENT_LINK_ADD);
        $t->assert_text_contains($test_name, $cmp_html, $add_html);
        $test_name = 'the add action is shown like the text around it';
        $t->assert_text_contains($test_name, $add_html, styles::TEXT_BUTTON);
        // only a button outside its form names the form it submits
        $test_name = 'an add button inside its form has no form attribute';
        $add_inline_html = $html->button_submit_text($mtr->txt(msg_id::ADD));
        $t->assert_text_not_contains($test_name, $add_inline_html, html_base::FORM . '="');
        $test_name = 'the add field shows the short empty entry';
        $t->assert_text_contains($test_name, $cmp_html, $mtr->txt(msg_id::PLEASE_SELECT_SHORT));
        $test_name = 'the add field does not show the long empty entry';
        $t->assert_text_not_contains($test_name, $cmp_html, $mtr->txt(msg_id::PLEASE_SELECT));
        $test_name = 'the add field explains what it selects';
        $t->assert_text_contains($test_name, $cmp_html, $mtr->txt(msg_id::SELECT_TO_ADD));
        $test_name = 'the add field shows no label';
        $t->assert_text_not_contains($test_name, $cmp_html, '<' . html_base::LABEL);


        // the edit menu of the navbar offers the column and form selection for a page with a value table
        $t->subheader($ts . 'value table');
        $test_name = 'the table view shows a value table';
        $msk_tbl = $ui_sys->typ_lst_cache->get_view_by_id(views::TABLE_ID);
        $shows_tbl = $msk_tbl->shows_value_table($ui_sys->typ_lst_cache, $msg);
        $t->assert_true($test_name, $shows_tbl);
        // negative: the default word view lists values, but shows no value table
        $test_name = '... but not the default word view';
        $msk_wrd = $ui_sys->typ_lst_cache->get_view_by_id(views::WORD_ID);
        $shows_tbl = $msk_wrd->shows_value_table($ui_sys->typ_lst_cache, $msg);
        $t->assert_false($test_name, $shows_tbl);

        $t->subheader($ts . 'view terms');

        // the view add and edit pages list the terms that use the view; the terms come with the
        // view of a page request, so the fixture sets them like the backend load does and the
        // api emits them under the related flag (see view::api_json_array)
        $msk_terms = new view($t_msk->view_with_terms()->api_json([api_types::TEST_MODE, api_types::INCL_RELATED]));
        $test_name = 'the terms that use a view are listed as links';
        $trm_html = $list->view_terms($msk_terms, $msg);
        $t->assert_text_contains($test_name, $trm_html, word_names::MATH);
        $test_name = '... for a triple term as well';
        $t->assert_text_contains($test_name, $trm_html, triple_names::PI_SYMBOL_NAME);

        // a new view of the add form is used by no term yet
        $test_name = 'a view without terms shows the not used message';
        $t->assert($test_name, $list->view_terms($msk_empty, $msg),
            $mtr->txt(msg_id::INFO_NOT_USED_BY_TERMS));


        $t->subheader($ts . 'view tab box');

        // the view default page shows the change log and the user overwrites in the tab box (see
        // the 'view tab box' of base_views.json); a view has no related views of its own, because
        // the components of the view are listed by the 'view components' component of the page
        $t_log = new test_log($t);
        $t_usr = new test_users();
        $msk_related = $t_msk->view_filled_included();
        $msk_related->changes_related = $t_log->log_list_view();
        // test mode so the backend emits the given list without loading it from the database
        $msk_json = json_decode($msk_related->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]), true);

        $test_name = 'the changes of a view are sent to the frontend';
        $t->assert_true($test_name, ($msk_json[json_fields::CHANGES] ?? []) != []);

        // the overwrites are read from the user sandbox table, which the test mode skips, so the
        // 'my' rows are added here like on the word and the component page
        $msk_json[json_fields::USER_OVERWRITES] = [
            [
                json_fields::FIELD => fields::FLD_DESCRIPTION,
                json_fields::USR_VALUE => 'my own text for this view',
                json_fields::STD_VALUE => views::START_COM,
            ],
        ];
        $msk_tab = new view(json_encode($msk_json));

        $test_name = 'the changes of a view reach the frontend view object';
        $t->assert_true($test_name, $msk_tab->chg_log != null and !$msk_tab->chg_log->is_empty());

        $views_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_VIEWS)) . '"';
        $log_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_LOG)) . '"';
        $my_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_MY)) . '"';
        $usr_tab_keep = $ui_sys->usr ?? null;
        // the user comes from the factory, because the my tab is only shown to a user with an id
        $ui_sys->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $tab_html = $list->view_tab_box($msk_tab, $msg, true);

        $test_name = 'the view page shows the changes tab';
        $t->assert_text_contains($test_name, $tab_html, $log_tab_ref);
        $test_name = '... with the change that added the view';
        $t->assert_text_contains($test_name, $tab_html, views::START_NAME);

        $test_name = 'the user with view overwrites sees the my tab';
        $t->assert_text_contains($test_name, $tab_html, $my_tab_ref);
        $test_name = '... with the user value and the standard value of the overwritten field';
        $t->assert_text_contains($test_name, $tab_html, 'my own text for this view');
        $t->assert_text_contains($test_name, $tab_html, views::START_COM);

        // like on the word page the undo icon links to the confirm page of the view edit view
        // that sets the field back to the standard value (see view::db_fld_to_url)
        $test_name = '... and an undo link to the confirm page for the overwritten field';
        $t->assert_text_contains($test_name, $tab_html, icons::UNDO);
        $t->assert_text_contains($test_name, $tab_html, url_var::MASK . '=' . views::VIEW_EDIT_ID);
        $t->assert_text_contains($test_name, $tab_html, url_var::STEP . '=' . url_var::STEP_CONFIRM);

        // the components of the view are shown by their own component, so the tab box of a view
        // page never has a views tab
        $test_name = 'the view page shows no views tab';
        $t->assert_text_not_contains($test_name, $tab_html, $views_tab_ref);

        $test_name = 'a view without overwrites shows no my tab';
        $msk_no_ovr = new view($t_msk->view_filled_included()->api_json());
        $t->assert_text_not_contains($test_name, $list->view_tab_box($msk_no_ovr, $msg, true), $my_tab_ref);

        $test_name = 'without a logged in user the view page shows no my tab';
        unset($ui_sys->usr);
        $t->assert_text_not_contains($test_name, $list->view_tab_box($msk_tab, $msg, true), $my_tab_ref);

        // restore the session user for the following tests
        if ($usr_tab_keep == null) {
            unset($ui_sys->usr);
        } else {
            $ui_sys->usr = $usr_tab_keep;
        }


        $t->subheader($ts . 'link title');

        // the term view default page shows the generated link name as the page title with the
        // linked view and term as links in the subtitle and the description below (see
        // base_views.json term_view_default); a page request (INCL_RELATED) carries the names of
        // the linked objects, so that the subtitle links have a text and not only a target
        $trm_msk = new term_view_ui($t_msk->term_view_filled_included()->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]));
        $ttl_html = $sfm->title_link($trm_msk, $msg);
        $test_name = 'the term view title names the linked view';
        $t->assert_text_contains($test_name, $ttl_html, views::MATH_CONST_NAME);
        $test_name = '... and the linked term';
        $t->assert_text_contains($test_name, $ttl_html, triple_names::MATH_CONST);
        $test_name = 'the term view title links to the term view edit view';
        $t->assert_text_contains($test_name, $ttl_html, url_var::MASK . '=' . views::VIEW_LINK_EDIT_ID);
        $test_name = 'the term view title has a subtitle for the share and protection';
        $t->assert_text_contains($test_name, $ttl_html, styles::SUBTITLE);
        $test_name = 'the description of a term view is sent to the frontend';
        $t->assert_true($test_name, $sfm->show_description($trm_msk) != '');

        // the page url carries only the ids of the linked objects, so the names of the subtitle
        // links come from the request cache; the term id of a word is its doubled id minus one;
        // the word name needs the word list of the request cache, so the rich test cache is used
        $test_name = 'the term view title of a page url names the linked objects';
        global $ui_sys;
        $trm_msk_url = new term_view_ui();
        $trm_msk_url->url_mapper([
            url_var::ID => test_const::LINK_ID,
            url_var::VIEW => (string)views::START_ID,
            url_var::TERM => (string)(word_names::MATH_ID * 2 - 1)
        ], $msg, $ui_sys);
        $url_html = $sfm->title_link($trm_msk_url, $msg);
        $t->assert_text_contains($test_name, $url_html, views::START_NAME);
        $t->assert_text_contains($test_name . ' and the term', $url_html, word_names::MATH);

        // a page url that names only the two linked objects carries no order number
        $test_name = 'a term view shows an empty order number';
        $t->assert($test_name, $sfm->show_order_nbr($trm_msk_url),
            $t->labeled(msg_id::SHOW_FIELD_ORDER_NBR, ''));

        // the view relation default page uses the same link title (see base_views.json
        // view_relation_default)
        $mrl = new view_relation_ui($t_msk->view_relation_filled_included()->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]));
        $ttl_html = $sfm->title_link($mrl, $msg);
        $test_name = 'the view relation title names the linked parent view';
        $t->assert_text_contains($test_name, $ttl_html, views::WORD_EDIT);
        $test_name = '... and the linked child view';
        $t->assert_text_contains($test_name, $ttl_html, views::WORD_LOG);
        $test_name = 'the view relation title links to the view relation edit view';
        $t->assert_text_contains($test_name, $ttl_html, url_var::MASK . '=' . views::VIEW_RELATION_EDIT_ID);
        $test_name = 'the view relation title has a subtitle for the share and protection';
        $t->assert_text_contains($test_name, $ttl_html, styles::SUBTITLE);
        $test_name = 'the description of a view relation is sent to the frontend';
        $t->assert_true($test_name, $sfm->show_description($mrl) != '');

        // the page url of a view relation also carries only the ids of the two linked views;
        // both are system views, so the names come from the type list cache of the page frontend
        $test_name = 'the view relation title of a page url names the linked views';
        $mrl_url = new view_relation_ui();
        $mrl_url->url_mapper([
            url_var::ID => test_const::LINK_ID,
            url_var::VIEW_PARENT => (string)views::START_ID,
            url_var::VIEW_CHILD => (string)views::WORD_ID
        ], $msg, $ui->dto);
        $url_html = $sfm->title_link($mrl_url, $msg);
        $t->assert_text_contains($test_name, $url_html, views::START_NAME);
        $t->assert_text_contains($test_name . ' and the child view', $url_html, views::WORD_NAME);

        // a fresh view relation of an add form shows no empty subtitle brackets and has an
        // empty name, never a 'objects not set' placeholder as the page title
        $test_name = 'a fresh view relation shows no subtitle';
        $mrl_new = new view_relation_ui();
        $t->assert_text_not_contains($test_name, $sfm->title_link($mrl_new, $msg), styles::SUBTITLE);
        $test_name = 'a fresh view relation has an empty name';
        $t->assert($test_name, $mrl_new->name(), '');
        $test_name = 'a fresh term view has an empty name';
        $t->assert($test_name, (new term_view_ui())->name(), '');


        $t->subheader($ts . 'link fields');

        // the term view default page shows how the term is linked to the view, with which priority
        // and in which style (see base_views.json term_view_default)
        // the default type is never sent to the frontend (see sandbox_link::api_json_array), so
        // like the style of a component the field keeps its label as long as the default applies
        $test_name = 'the term view page shows no link type for the default type';
        $t->assert($test_name, $sfm->show_link_type($trm_msk),
            $t->labeled(msg_id::SHOW_FIELD_LINK_TYPE, ''));
        $test_name = 'a fresh term view shows no link type';
        $t->assert($test_name, $sfm->show_link_type(new term_view_ui()),
            $t->labeled(msg_id::SHOW_FIELD_LINK_TYPE, ''));

        $test_name = 'the term view page shows the order number';
        $t->assert($test_name, $sfm->show_order_nbr($trm_msk),
            $t->labeled(msg_id::SHOW_FIELD_ORDER_NBR, (string)test_const::TERM_VIEW_ORDER_NBR));
        $test_name = 'the term view page shows the style that overwrites the view style';
        $t->assert($test_name, $sfm->show_style($trm_msk),
            $t->labeled(msg_id::FORM_SELECT_VIEW_STYLE, view_styles::COL_SM_8_NAME));
        $test_name = 'a fresh term view shows no style';
        $t->assert($test_name, $sfm->show_style(new term_view_ui()),
            $t->labeled(msg_id::FORM_SELECT_VIEW_STYLE, ''));

        // the undo link of the 'my' tab needs the value before the change from the page url
        $test_name = 'the page url of a term view carries the order number, style and description';
        $trm_msk_url_arr = $trm_msk->to_url_array($msg);
        $t->assert($test_name, $trm_msk_url_arr[url_var::VIEW_TERM_LINK_PRIO] ?? '',
            test_const::TERM_VIEW_ORDER_NBR);
        $t->assert($test_name . ' and the style', $trm_msk_url_arr[url_var::STYLE] ?? '',
            view_styles::COL_SM_8_ID);
        $t->assert($test_name . ' and the description', $trm_msk_url_arr[url_var::DESCRIPTION] ?? '',
            $trm_msk->get_description());
        $test_name = 'the page url of a fresh term view has none of the three';
        $trm_msk_url_arr = new term_view_ui()->to_url_array($msg);
        $t->assert_contains_not($test_name, array_keys($trm_msk_url_arr),
            [url_var::VIEW_TERM_LINK_PRIO, url_var::STYLE, url_var::DESCRIPTION]);

        $test_name = 'the term view page shows a link type that differs from the default';
        $trm_msk_sel = $t_msk->term_view_filled_included();
        $trm_msk_sel->set_predicate(view_link_types::SELECTED_WORD);
        $trm_msk_sel_ui = new term_view_ui($trm_msk_sel->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]));
        $t->assert($test_name, $sfm->show_link_type($trm_msk_sel_ui),
            $t->labeled(msg_id::SHOW_FIELD_LINK_TYPE, view_link_types::SELECTED_WORD_NAME));

        // the view relation default page additionally shows where in the parent view the
        // components of the child view are added (see base_views.json view_relation_default)
        $test_name = 'the view relation page shows no link type for the default type';
        $t->assert($test_name, $sfm->show_link_type($mrl),
            $t->labeled(msg_id::SHOW_FIELD_LINK_TYPE, ''));
        $test_name = 'the view relation page shows a relation type that differs from the default';
        $mrl_del = $t_msk->view_relation_filled_included();
        $mrl_del->set_relation_type(view_relation_types::REMOVE);
        $mrl_del_ui = new view_relation_ui($mrl_del->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]));
        $t->assert($test_name, $sfm->show_link_type($mrl_del_ui),
            $t->labeled(msg_id::SHOW_FIELD_LINK_TYPE, view_relation_types::REMOVE_NAME));

        $test_name = 'an empty relation type sets no relation type';
        $mrl_emp = $t_msk->view_relation_filled_included();
        $mrl_emp->set_relation_type('');
        $t->assert($test_name, $mrl_emp->predicate_id(), 0);

        $test_name = 'the view relation page shows the start position';
        $t->assert($test_name, $sfm->show_start_pos($mrl),
            $t->labeled(msg_id::SHOW_FIELD_START_POS, (string)$t_msk->view_relation()->start_pos));
        $test_name = 'a fresh view relation shows no start position';
        $t->assert($test_name, $sfm->show_start_pos($mrl_new),
            $t->labeled(msg_id::SHOW_FIELD_START_POS, ''));


        $t->subheader($ts . 'link select');

        // the view link add and edit form preselects the style that the link has now, so that
        // saving the form does not silently change it, and sends the same id as the opening value
        // for the confirm view (see db_object::add_pre_value); the expected html is the same
        // selector asked for the expected id, so the test does not depend on the html format
        $sty_lst = $ui_sys->typ_lst_cache->msk_sty;
        $test_name = 'the style selector preselects the style of the term view';
        $t->assert($test_name,
            $trm_msk->style_selector(views::VIEW_LINK_EDIT, $ui_sys->typ_lst_cache, $msg),
            $sty_lst->selector(views::VIEW_LINK_EDIT, view_styles::COL_SM_8_ID)
            . $html->form_hidden(url_var::PRE . url_var::STYLE, (string)view_styles::COL_SM_8_ID));
        $test_name = 'a fresh term view preselects the default style';
        $t->assert($test_name,
            (new term_view_ui())->style_selector(views::VIEW_LINK_ADD, $ui_sys->typ_lst_cache, $msg),
            $sty_lst->selector(views::VIEW_LINK_ADD, $sty_lst->default_id())
            . $html->form_hidden(url_var::PRE . url_var::STYLE, (string)$sty_lst->default_id()));


        $t->subheader($ts . 'link tab box');

        // both link default pages show the change log and the user overwrites in the tab box;
        // a link has no related views, so the tab box of a link page has no views tab
        $t_log = new test_log($t);
        $t_usr = new test_users();
        $mrl_related = $t_msk->view_relation_filled_included();
        $mrl_related->changes_related = $t_log->log_list_view_relation();
        // test mode so the backend emits the given list without loading it from the database
        $mrl_json = json_decode($mrl_related->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED]), true);

        $test_name = 'the changes of a view relation are sent to the frontend';
        $t->assert_true($test_name, ($mrl_json[json_fields::CHANGES] ?? []) != []);

        // the overwrites are read from the user sandbox table, which the test mode skips, so the
        // 'my' rows are added here like on the word and the formula link page
        $mrl_json[json_fields::USER_OVERWRITES] = [
            [
                json_fields::FIELD => fields::FLD_DESCRIPTION,
                json_fields::USR_VALUE => 'my own text for this relation',
                json_fields::STD_VALUE => 'add usage and log of a word',
            ],
        ];
        $mrl_tab = new view_relation_ui(json_encode($mrl_json));

        $usr_tab_keep = $ui_sys->usr ?? null;
        // the user comes from the factory, because the my tab is only shown to a user with an id
        $ui_sys->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $tab_html = $list->view_tab_box($mrl_tab, $msg, true);

        $test_name = 'the view relation page shows the changes tab';
        $t->assert_text_contains($test_name, $tab_html, $log_tab_ref);
        $test_name = '... with the changed start position';
        $t->assert_text_contains($test_name, $tab_html,
            (string)test_const::VIEW_RELATION_START_POS);

        $test_name = 'the user with view relation overwrites sees the my tab';
        $t->assert_text_contains($test_name, $tab_html, $my_tab_ref);
        $test_name = '... with the user value and the standard value of the overwritten field';
        $t->assert_text_contains($test_name, $tab_html, 'my own text for this relation');

        // a link has no views of its own, so the tab box of a link page never has a views tab
        $test_name = 'the view relation page shows no views tab';
        $t->assert_text_not_contains($test_name, $tab_html, $views_tab_ref);

        // restore the session user for the following tests
        if ($usr_tab_keep == null) {
            unset($ui_sys->usr);
        } else {
            $ui_sys->usr = $usr_tab_keep;
        }

        // show a view with a side-or-below group where the columns
        // are shown side by side on wide screens and stacked on small screens
        $t_wrd = new test_words($t);
        $wrd = new word($t_wrd->word()->api_json());
        $msk_cols = new view($t_msk->view_side_or_below()->api_json([api_types::INCL_COMPONENTS]));
        $cols_html = $msk_cols->show($wrd, $msg, $ui->dto, '', true);
        $test_page .= $html->text_h2('side or below columns');
        $test_page .= $cols_html;
        $t->html_page_test($test_page, 'view', 'view', $msg, $base_url, $lan);

        $t->subheader($ts . 'side or below columns');
        $test_name = 'each column limits the minimal width so that up to four fit at the wide side width';
        $t->assert_text_contains($test_name, $cols_html, 'min-width: min(700px, 100%)');
        // negative: a phone is smaller than the minimal width of a column
        $test_name = '... but never to more than the width of the screen';
        $t->assert_text_not_contains($test_name, $cols_html, 'min-width: 700px');
        $test_name = 'the first column is shown before the side-or-first-below column';
        $t->assert_text_order($test_name, $cols_html, components::COL_FIRST_NAME, components::COL_SECOND_NAME);
        $test_name = 'the side-or-below column is shown before the side-or-last-below column';
        $t->assert_text_order($test_name, $cols_html, components::COL_THIRD_NAME, components::COL_FOURTH_NAME);
        // the plain view has only a word component, because a calculated component like the
        // matrix loads and renders the start page table, which is not what these tests check
        $test_name = 'without the side or below position types no minimal width is set';
        $msk_plain = new view($t_msk->view_with_word_component()->api_json([api_types::INCL_COMPONENTS]));
        $t->assert_text_not_contains($test_name, $msk_plain->show($wrd, $msg, $ui->dto, '', true), 'min-width');

        $t->subheader($ts . 'page class');
        // the style of a view is the class of the div around its components e.g. the grid of a use case page
        $test_name = 'the view style is the page class around the components';
        $msk_plain->set_style_id(view_styles::USE_CASE_ID);
        $t->assert_text_contains($test_name, $msk_plain->show($wrd, $msg, $ui->dto, '', true),
            '<div class="' . view_styles::USE_CASE . '">');
        $test_name = 'a view without a style adds no page class';
        $msk_plain->set_style_id();
        $t->assert_text_not_contains($test_name, $msk_plain->show($wrd, $msg, $ui->dto, '', true),
            view_styles::USE_CASE);

        $t->subheader($ts . 'use case frame');
        // a use case page like the calculator shows its first row as the header and its
        // side-or-below group as one grid of the input panel beside the result panel
        $msk_uc = new view($t_msk->view_use_case()->api_json([api_types::INCL_COMPONENTS]));
        $msk_uc->set_style_id(view_styles::USE_CASE_ID);
        $uc_html = $msk_uc->show($wrd, $msg, $ui->dto, '', true);
        $test_name = 'the first row of a use case page is the header';
        $t->assert_text_order($test_name, $uc_html, '<' . html_base::HEADER . '>', components::COL_FIRST_NAME);
        $test_name = '... above the grid';
        $t->assert_text_order($test_name, $uc_html, components::COL_FIRST_NAME, '<div class="' . styles::GRID . '">');
        $test_name = 'the first column of the group is the input panel';
        $t->assert_text_order($test_name, $uc_html,
            '<' . html_base::ASIDE . ' class="' . styles::PANEL . '">', components::COL_SECOND_NAME);
        $test_name = 'the last column of the group is the result panel';
        $t->assert_text_order($test_name, $uc_html,
            '<' . html_base::SECTION . ' class="' . styles::PANEL . '">', components::COL_FOURTH_NAME);
        $test_name = '... without the bootstrap columns';
        $t->assert_text_not_contains($test_name, $uc_html, 'min-width');
        // negative: the same components without the use case style keep the bootstrap rows and columns
        $msk_uc->set_style_id();
        $plain_html = $msk_uc->show($wrd, $msg, $ui->dto, '', true);
        $test_name = 'a view without the use case style has no header';
        $t->assert_text_not_contains($test_name, $plain_html, '<' . html_base::HEADER . '>');
        $test_name = '... and no grid but the bootstrap columns';
        $t->assert_text_not_contains($test_name, $plain_html, '<div class="' . styles::GRID . '">');
        $t->assert_text_contains($test_name, $plain_html, 'min-width');


        $t->subheader($ts . 'same line');

        // a same line component continues the line of the previous component separated by a
        // middle dot, which is how the value default page shows the last update and the source;
        // the two fields are adjacent in the html, so neither of them is wrapped in an own div
        // like a combined component would be (see position_types::COMBINE)
        $msk_line = new view($t_msk->view_same_line()->api_json([api_types::INCL_COMPONENTS]));
        $test_name = 'the two fields share one line separated by a middle dot';
        $t->assert_text_contains($test_name, $msk_line->show($wrd, $msg, $ui->dto, '', true),
            components::LINE_FIRST_NAME . html_base::MIDDLE_DOT . components::LINE_SECOND_NAME);

        // a separator without a field in front of it would show a dot at the start of the line
        $test_name = 'a same line component that starts the line shows no separator';
        $msk_alone = new view($t_msk->view_same_line_alone()->api_json([api_types::INCL_COMPONENTS]));
        $t->assert_text_not_contains($test_name,
            $msk_alone->show($wrd, $msg, $ui->dto, '', true), html_base::MIDDLE_DOT);
    }

}