<?php

/*

    test/unit/html/value.php - testing of the html frontend functions for value
    ------------------------
  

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

use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once test_paths::CREATE . 'test_words.php';
include_once test_paths::CREATE . 'test_phrases.php';

use DateTimeInterface;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value as value_db_class;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\shared\helper\MapObject;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_page;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_preview;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_select;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\shared\helper\Config as shared_config;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\ref\source as source_ui;
use Zukunft\ZukunftCom\main\php\web\ref\source_list as source_list_ui;
use Zukunft\ZukunftCom\main\php\web\result\result_list;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\results;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\value_types;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_log;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_results;
use Zukunft\ZukunftCom\test\php\create\test_refs;
use Zukunft\ZukunftCom\test\php\create\test_sources;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\utils\test_lib;

class value_ui_tests
{
    function run(test_cleanup $t): void
    {
        global $mtr;
        global $ui_sys;

        $html = new html_base();
        $t_val = new test_values($t);
        $t_wrd = new test_words($t);
        $t_phr = new test_phrases($t);
        $tl = new test_lib();
        $msg = new user_message();
        $msg_ui = new user_message_ui();

        // set once at the start for all pages of this test: the pod url for the styles
        // and the language of the page; the called functions only pass them through
        $base_url = THIS_URL;
        $lan = languages::DEFAULT;
        $url_arr = [url_var::MASK => views::WORD_ID, url_var::ID => word_names::ZH_ID];

        // start the test section (ts)
        $ts = 'unit ui value ';
        $t->header($ts);

        $t->subheader($ts . 'html');

        $val = new value($t_val->value($msg)->api_json([api_types::INCL_PHRASES]));
        $test_page = $html->text_h2('value display test');
        $test_page .= 'with name and tooltip: ' . $val->name_tip($msg_ui) . '<br>';
        $test_page .= 'with name and link: ' . $val->name_link($msg_ui) . '<br>';
        $test_page .= 'with tooltip: ' . $val->value($msg_ui) . '<br>';
        $test_page .= 'with detail link: ' . $val->value_link($msg_ui) . '<br>';
        $test_page .= 'with edit link: ' . $val->value_edit($msg_ui) . '<br>';
        // the calling page (e.g. the default word view) is passed as the return path and the
        // page phrases are excluded from the name, like in a table where the page phrase is
        // the table context and the measure is shown behind the number
        $val_zh = $t_val->people_zh_canton_mio_ui();
        $test_page .= 'with linked names and separate measure: ' . $val_zh->links_and_measure($msg_ui, $url_arr) . '<br>';
        $wrd_canton = $t_wrd->word_canton();
        $phr_lst_ex = new phrase_list_ui();
        $phr_lst_ex->add($wrd_canton->phrase(), $msg_ui);
        $test_page .= 'with linked names and separate measure (ex ' . $wrd_canton->name() . '): ' . $val_zh->links_and_measure($msg_ui, $url_arr, $phr_lst_ex) . '<br>';
        // the data object supplies the tooltips: the symbol "mio" has no description of its
        // own, so the description of the related word "million" is shown instead
        $dto = new data_object();
        $dto->phr_lst = $t_phr->list_canton_mio_cache_ui();
        $val_sym = $t_val->people_zh_canton_mio_symbol_ui();
        $test_page .= 'with the tooltips from the cache: ' . $val_sym->links_and_measure($msg_ui, $url_arr, null, $dto) . '<br>';
        $test_page .= 'with measure type: ' . $tl->ui_value($t_val->light_speed())->with_unit_and_info($msg_ui) . '<br>';
        $test_page .= $html->text_h2('buttons');
        $test_page .= 'add button: ' . $val->btn_add($url_arr, $base_url) . '<br>';
        $test_page .= 'edit button: ' . $val->btn_edit($url_arr, $base_url) . '<br>';
        $test_page .= 'del button: ' . $val->btn_del($url_arr, $base_url) . '<br>';
        $val_protected = new value($t_val->value_protected($msg)->api_json([api_types::INCL_PHRASES]));
        $test_page .= $t->dsp_title_value($val_protected, $msg_ui);
        $t->html_page_test($test_page, 'value html components', 'value', $msg_ui, $base_url, $lan);

        // the add value view presets the phrases that the url names as the phrase list, e.g. the word of
        // the page whose values subtitle has opened the view (see ui_list::value_add_link)
        $t->subheader($ts . 'phrase preset');
        $test_name = 'the phrase list of the url presets the phrase of a new value';
        // like the url of the add icon, which opens the add view without an id and without the create action
        $val = $t_val->value_add_ui();
        $val->url_mapper([
            url_var::MASK => views::VALUE_ADD_DETAIL_ID,
            url_var::PHRASE_LIST => (string)word_names::ZH_ID
        ], $msg_ui);
        $t->assert($test_name, implode(',', $val->phr_lst()->ids()), (string)word_names::ZH_ID);
        $msg_ui->reset();
        $test_name = '... but the edit view of a value without an id reports it and presets nothing';
        $val = $t_val->value_add_ui();
        $val->url_mapper([
            url_var::MASK => views::VALUE_EDIT_ID,
            url_var::PHRASE_LIST => (string)word_names::ZH_ID
        ], $msg_ui);
        $t->assert($test_name, $val->phr_lst()->count(), 0);
        $msg_ui->reset();
        $test_name = 'a url without a phrase list presets no phrase';
        $val = $t_val->value_add_ui();
        $val->url_mapper([url_var::MASK => views::VALUE_ADD_DETAIL_ID], $msg_ui);
        $t->assert($test_name, $val->phr_lst()->count(), 0);
        $test_name = 'the phrases of the url get their names from the request cache, so the title can show them';
        $cache_dto = new data_object();
        $cache_dto->phr_lst = $t_phr->list_zh_ui();
        $val = $t_val->value_add_ui();
        // the urls of the add value form carry the add view, which has no id yet (see db_object::url_is_add_action)
        $add_url = [url_var::MASK => views::VALUE_ADD_DETAIL_ID, url_var::PHRASE_LIST => (string)word_names::ZH_ID];
        $val->url_mapper($add_url, $msg_ui, $cache_dto);
        $t->assert_true($test_name, $val->has_named_phrases());
        $test_name = '... and stay unnamed without the cache';
        $val = $t_val->value_add_ui();
        $val->url_mapper($add_url, $msg_ui);
        $t->assert_false($test_name, $val->has_named_phrases());
        $test_name = '... but are still preset without the cache';
        $t->assert($test_name, implode(',', $val->phr_lst()->ids()), (string)word_names::ZH_ID);
        $test_name = 'the group name of the url is the name given to the group of the value';
        $val = $t_val->value_add_ui();
        $val->url_mapper([url_var::MASK => views::VALUE_ADD_DETAIL_ID, url_var::GROUP_NAME => groups::TN_VALUE_WORKFLOW], $msg_ui);
        $t->assert($test_name, $val->grp->name, groups::TN_VALUE_WORKFLOW);
        $test_name = '... which the group field of the form shows';
        $grp_field = new system_form()->form_field_group_or_phrases($val, '');
        $t->assert_text_contains($test_name, $grp_field, html_base::VALUE . '="' . groups::TN_VALUE_WORKFLOW . '"');
        $test_name = 'the name of the api json is the given group name, so a saved name is shown again';
        $val = new value($t_val->value($msg)->api_json([api_types::INCL_PHRASES]));
        $t->assert($test_name, $val->grp->name, groups::TN_READ);
        $test_name = '... in the group field of the change value view';
        $grp_field = new system_form()->form_field_group_or_phrases($val, '');
        $t->assert_text_contains($test_name, $grp_field, html_base::VALUE . '="' . groups::TN_READ . '"');
        $test_name = '... and links to the group of the value, which has the id of the value';
        $grp_link_par = url_var::ID . url_var::EQ . rawurlencode(group_id_url::to_url($val->id()));
        $t->assert_text_contains($test_name, $val->grp->name_link(), $grp_link_par);
        $test_name = '... and without a name in the api json the group has no given name';
        $val = new value($t_val->value_pi_math()->api_json([api_types::INCL_PHRASES]));
        $t->assert($test_name, $val->grp->name ?? '', '');
        $test_name = 'without a given group name the group field is empty and never shows the phrases';
        $val = $t_val->value_add_ui();
        $val->url_mapper($add_url, $msg_ui, $cache_dto);
        $grp_field = new system_form()->form_field_group_or_phrases($val, '');
        $t->assert_text_not_contains($test_name, $grp_field, html_base::VALUE . '="');
        $test_name = 'the description of the url is the description of the group of the value';
        $val = $t_val->value_add_ui();
        $val->url_mapper([url_var::MASK => views::VALUE_ADD_DETAIL_ID, url_var::DESCRIPTION => groups::TN_READ_COM], $msg_ui);
        $t->assert($test_name, $val->get_description(), groups::TN_READ_COM);
        $test_name = '... which is sent to the backend';
        $t->assert($test_name, $val->api_array([], $msg_ui)[json_fields::DESCRIPTION] ?? '', groups::TN_READ_COM);
        $test_name = '... and shown as a change in the confirm view';
        $t->assert($test_name, $val->db_fld_to_url()[fields::FLD_DESCRIPTION] ?? '', url_var::DESCRIPTION);
        $test_name = 'the description of the api json is shown again in the change value view';
        $desc_json = $t_val->value_pi_math()->api_json_array([api_types::INCL_PHRASES], $msg);
        $desc_json[json_fields::DESCRIPTION] = groups::TN_READ_COM;
        $val = new value(json_encode($desc_json));
        $t->assert($test_name, $val->get_description(), groups::TN_READ_COM);
        $test_name = 'the title of the confirm view repeats the phrases of the value as links like the value page';
        $val = new value($t_val->value_pi_math()->api_json([api_types::INCL_PHRASES]));
        $cfm_title = new ui_preview()->popup_title(views::CONFIRM_EDIT, msg_id::SYSTEM_TITLE_OBJECT_NAMED_UPDATE,
            $val, [], $msg_ui, true);
        $t->assert_text_contains($test_name, $cfm_title, $val->grp->phrase_link_list());

        // the frontend type of the user decides which view adds a value
        $t->subheader($ts . 'add value view');
        $test_name = 'a pure html frontend adds a value by selecting its phrases step by step';
        $pure_view = config::value_add_view(shared_config::FRONTEND_PURE_HTML);
        $t->assert($test_name, $pure_view, views::VALUE_ADD_NO_JS);
        $test_name = 'a frontend with js phrase selection adds a value in the add value form';
        $js_phr_view = config::value_add_view(shared_config::FRONTEND_HTML_JS_PHRASE);
        $t->assert($test_name, $js_phr_view, views::VALUE_ADD_DETAIL);
        $test_name = 'a full js frontend adds a value in the add value form';
        $full_js_view = config::value_add_view(shared_config::FRONTEND_FULL_JS);
        $t->assert($test_name, $full_js_view, views::VALUE_ADD_DETAIL);

        // the form that selects the phrases of a new value step by step, in the test mode with the phrases of
        // the request cache instead of the backend
        $t->subheader($ts . 'phrase steps');
        $lib = new library();
        $select = new ui_select();
        $steps_dto = new data_object();
        $steps_dto->phr_lst = $t_phr->list_zh_ui();
        $phr_city = $t_wrd->word_city()->phrase();
        $phr_canton = $t_wrd->word_canton()->phrase();
        $steps_form = views::VALUE_ADD_NO_JS;
        $cancel = new system_form()->button_cancel(views::VALUE_ADD_NO_JS_ID);
        $next_par = url_var::MASK . url_var::EQ . views::VALUE_ADD_DETAIL_ID;
        $test_name = 'the exact name of a phrase is checked and added to the phrases of the new value';
        $city_url = [url_var::PATTERN => $phr_city->name()];
        $city_html = $select->phrase_steps($steps_form, $city_url, $cancel, $msg_ui, $steps_dto, true);
        $city_field = $html->form_hidden(url_var::PHRASE_LIST, (string)$phr_city->id());
        $t->assert_text_contains($test_name, $city_html, $city_field);
        $test_name = '... and the more details link opens the value add form with the phrase';
        $t->assert_text_contains($test_name, $city_html, $next_par);
        $test_name = '... named as the link to the detailed form';
        $t->assert_text_contains($test_name, $city_html, $mtr->txt(msg_id::SYSTEM_BUTTON_MORE_DETAILS));
        $test_name = 'the find and next button only updates the phrase selection';
        $find_btn = $html->button_refresh_text($mtr->txt(msg_id::SYSTEM_BUTTON_FIND_AND_NEXT), url_var::REFRESH_PHRASES);
        $t->assert_text_contains($test_name, $city_html, $find_btn);
        $test_name = '... in a column of its own that the button fills, so the margin stays inside the column';
        $find_col = '<div class="' . html_base::BS_BTN_FIELD_COL . '"><button class="' . html_base::BS_BTN_FIELD . '"';
        $t->assert_text_contains($test_name, $city_html, $find_col);
        $t->assert_text_not_contains($test_name, $city_html, html_base::BS_BTN . ' ' . html_base::BS_ALIGN_BOTTOM);
        $test_name = '... and the number of the value can be entered directly';
        $t->assert_text_contains($test_name, $city_html, 'name="' . url_var::NUMERIC_VALUE . '"');
        $test_name = '... in the one form of the view, so a find and next posts the typed value';
        // the selectors name the form of the view, so only a form attribute of another form is a second form
        $view_form_attr = ' ' . html_base::FORM . '="' . $steps_form . '"';
        $other_forms_html = str_replace($view_form_attr, '', $city_html);
        $t->assert_text_not_contains($test_name, $other_forms_html, ' ' . html_base::FORM . '="');
        $t->assert_text_not_contains($test_name, $city_html, $html->form_end());
        $test_name = '... which the refreshed form shows again';
        $typed_steps_url = $city_url + [url_var::NUMERIC_VALUE => (string)values::SAMPLE_INT];
        $typed_steps_html = $select->phrase_steps($steps_form, $typed_steps_url, $cancel, $msg_ui, $steps_dto, true);
        $t->assert_text_contains($test_name, $typed_steps_html, 'value="' . values::SAMPLE_INT . '"');
        $test_name = '... and the more details link takes to the detailed form';
        $typed_par = url_var::NUMERIC_VALUE . url_var::EQ . values::SAMPLE_INT;
        $t->assert_text_contains($test_name, $typed_steps_html, htmlspecialchars(url_var::ADD . $typed_par));
        $test_name = '... without the default value type, but with a selected one and its url encoded value';
        $t->assert_text_not_contains($test_name, $typed_steps_html, url_var::VALUE_TYPE . url_var::EQ);
        $typed_text_url = $city_url + [url_var::VALUE_TYPE => value_types::TEXT->value, url_var::VALUE_TEXT => values::DB_TEXT];
        $typed_text_html = $select->phrase_steps($steps_form, $typed_text_url, $cancel, $msg_ui, $steps_dto, true);
        $typed_text_par = url_var::VALUE_TEXT . url_var::EQ . rawurlencode(values::DB_TEXT)
            . url_var::ADD . url_var::VALUE_TYPE . url_var::EQ . value_types::TEXT->value;
        $t->assert_text_contains($test_name, $typed_text_html, htmlspecialchars($typed_text_par));
        $test_name = '... and without a typed value the link names no value';
        $no_value_par = url_var::ADD . url_var::NUMERIC_VALUE . url_var::EQ;
        $t->assert_text_not_contains($test_name, $city_html, htmlspecialchars($no_value_par));
        $test_name = '... beside the selector of the value type with the width of a button';
        $type_sel = '<div class="form-group ' . view_styles::COL_SM_1 . '">';
        $t->assert_text_contains($test_name, $city_html, $type_sel);
        $t->assert_text_contains($test_name, $city_html, 'name="' . url_var::VALUE_TYPE . '"');
        $test_name = '... with the translated name of each value type';
        $geo_option = '<option value="' . value_types::GEO->value . '"  >' . $mtr->txt(msg_id::VALUE_TYPE_GEO);
        $t->assert_text_contains($test_name, $city_html, $geo_option);
        $test_name = 'the selected text type shows the text field instead of the number field';
        $text_url = $city_url + [url_var::VALUE_TYPE => value_types::TEXT->value];
        $text_html = $select->phrase_steps($steps_form, $text_url, $cancel, $msg_ui, $steps_dto, true);
        $t->assert_text_contains($test_name, $text_html, 'name="' . url_var::VALUE_TEXT . '"');
        $t->assert_text_not_contains($test_name, $text_html, 'name="' . url_var::NUMERIC_VALUE . '"');
        $test_name = '... and the type selector is posted with the value, so it is not repeated as a hidden field';
        $t->assert_text_not_contains($test_name, $text_html, $html->form_hidden(url_var::VALUE_TYPE, value_types::TEXT->value));
        $test_name = 'an unknown value type falls back to the number field';
        $bad_type_url = $city_url + [url_var::VALUE_TYPE => 'no type'];
        $bad_type_html = $select->phrase_steps($steps_form, $bad_type_url, $cancel, $msg_ui, $steps_dto, true);
        $t->assert_text_contains($test_name, $bad_type_html, 'name="' . url_var::NUMERIC_VALUE . '"');
        $test_name = 'the chosen phrases are shown in one left aligned line';
        $t->assert_text_contains($test_name, $city_html, 'class="' . view_styles::TEXT_LEFT . ' ' . view_styles::COL_SM_12 . '"');
        $test_name = 'cancel and add are in one right aligned row';
        $add_btn = $html->button_bs($mtr->txt(msg_id::SYSTEM_BUTTON_ADD), '', '', url_var::POST_SUBMIT);
        $t->assert_text_contains($test_name, $city_html, $html->row_right() . $cancel . $add_btn . $html->row_end());
        $test_name = 'the phrases used most often are preloaded in the one phrase field';
        $pre_html = $select->phrase_steps($steps_form, [], $cancel, $msg_ui, $steps_dto, true);
        $city_option = html_base::VALUE . '="' . $phr_city->name() . '"';
        $t->assert_text_contains($test_name, $pre_html, $city_option);
        $test_name = '... and there is no second field to select a phrase';
        $t->assert_text_not_contains($test_name, $pre_html, 'name="' . url_var::PHRASE . '"');
        $test_name = 'the first chars of several phrases offer the matching phrases to select';
        $few_url = [url_var::PATTERN => mb_substr($phr_city->name(), 0, 1)];
        $few_html = $select->phrase_steps($steps_form, $few_url, $cancel, $msg_ui, $steps_dto, true);
        $t->assert_text_contains($test_name, $few_html, $city_option);
        $test_name = 'a selected phrase is added to the phrases of the new value';
        $sel_url = [url_var::PHRASE_LIST => (string)$phr_city->id(), url_var::PHRASE => (string)$phr_canton->id()];
        $sel_html = $select->phrase_steps($steps_form, $sel_url, $cancel, $msg_ui, $steps_dto, true);
        $both_field = $html->form_hidden(url_var::PHRASE_LIST, $phr_city->id() . ',' . $phr_canton->id());
        $t->assert_text_contains($test_name, $sel_html, $both_field);
        $test_name = 'chars that no phrase starts with are reported';
        $none_pattern = 'zzz no phrase';
        $none_html = $select->phrase_steps($steps_form, [url_var::PATTERN => $none_pattern], $cancel, $msg_ui, $steps_dto, true);
        $no_match_txt = $mtr->txt(msg_id::INFO_NO_PHRASE_FOR_PATTERN);
        $no_match = $lib->msg_var_replace($no_match_txt, msg_id::VAR_PATTERN, $none_pattern);
        $t->assert_text_contains($test_name, $none_html, $no_match);
        $test_name = 'an id of the url that names no phrase is dropped';
        $bad_url = [url_var::PHRASE_LIST => (string)word_names::MATH_ID];
        $bad_html = $select->phrase_steps($steps_form, $bad_url, $cancel, $msg_ui, $steps_dto, true);
        $t->assert_text_contains($test_name, $bad_html, $html->form_hidden(url_var::PHRASE_LIST, ''));
        $test_name = '... and without a chosen phrase the detailed form can still be opened';
        $t->assert_text_contains($test_name, $bad_html, $next_par);
        $test_name = '... but without a phrase list';
        $t->assert_text_not_contains($test_name, $bad_html, url_var::PHRASE_LIST . url_var::EQ);
        $test_name = 'each chosen phrase offers a remove icon';
        $remove_par = url_var::UNLINK_PHRASE . url_var::EQ . $phr_city->id();
        $t->assert_text_contains($test_name, $city_html, $remove_par);
        $test_name = 'the remove icon drops the phrase from the phrases of the new value';
        $rem_url = [
            url_var::PHRASE_LIST => $phr_city->id() . ',' . $phr_canton->id(),
            url_var::UNLINK_PHRASE => (string)$phr_canton->id()
        ];
        $rem_html = $select->phrase_steps($steps_form, $rem_url, $cancel, $msg_ui, $steps_dto, true);
        $city_only = $html->form_hidden(url_var::PHRASE_LIST, (string)$phr_city->id());
        $t->assert_text_contains($test_name, $rem_html, $city_only);
        $test_name = 'removing a phrase that is not chosen keeps the phrases unchanged';
        $keep_url = [
            url_var::PHRASE_LIST => (string)$phr_city->id(),
            url_var::UNLINK_PHRASE => (string)$phr_canton->id()
        ];
        $keep_html = $select->phrase_steps($steps_form, $keep_url, $cancel, $msg_ui, $steps_dto, true);
        $t->assert_text_contains($test_name, $keep_html, $city_only);
        $test_name = '... and no number field';
        $t->assert_text_not_contains($test_name, $bad_html, 'name="' . url_var::NUMERIC_VALUE . '"');
        $test_name = 'without a chosen phrase the cancel button is still shown';
        $t->assert_text_contains($test_name, $bad_html, $cancel);
        $test_name = '... but no add button';
        $t->assert_text_not_contains($test_name, $bad_html, 'name="' . url_var::POST_SUBMIT . '"');

        // the simple add form writes the value with the chosen phrases without the confirm view
        $t->subheader($ts . 'simple add');
        $simple_form = views::VALUE_ADD;
        $test_name = 'the simple add form checks and adds the phrases like the phrase steps';
        $simple_html = $select->value_add_simple($simple_form, $city_url, $cancel, $msg_ui, $steps_dto, true);
        $t->assert_text_contains($test_name, $simple_html, $city_field);
        $test_name = '... has the number field';
        $t->assert_text_contains($test_name, $simple_html, 'name="' . url_var::NUMERIC_VALUE . '"');
        $test_name = '... writes via its own add mask, because a second mask would change the view of a refresh';
        $t->assert_text_not_contains($test_name, $simple_html, $html->form_hidden(url_var::MASK, (string)views::VALUE_ADD_DETAIL_ID));
        $test_name = '... without the confirm view';
        $confirmed = $html->form_hidden(url_var::STEP, url_var::STEP_CONFIRMED);
        $t->assert_text_contains($test_name, $simple_html, $confirmed);
        $test_name = '... shows the new value with its default view';
        $back_mask = $html->form_hidden(url_var::BACK . url_var::MASK, (string)views::VALUE_DEFAULT_ID);
        $t->assert_text_contains($test_name, $simple_html, $back_mask);
        $test_name = '... and the add button is a save submit';
        $t->assert_text_contains($test_name, $simple_html, 'name="' . url_var::POST_SUBMIT . '"');
        $test_name = 'the simple add form has no next button to the value add form';
        $t->assert_text_not_contains($test_name, $simple_html, $next_par);
        $test_name = 'without a chosen phrase the simple add form has no number field';
        $empty_html = $select->value_add_simple($simple_form, $bad_url, $cancel, $msg_ui, $steps_dto, true);
        $t->assert_text_not_contains($test_name, $empty_html, 'name="' . url_var::NUMERIC_VALUE . '"');
        $test_name = '... and no add button';
        $t->assert_text_not_contains($test_name, $empty_html, 'name="' . url_var::POST_SUBMIT . '"');

        // the detailed add form starts with the line of the pure add form, but as part of its own single form
        $t->subheader($ts . 'phrase value line');
        $detail_form = views::VALUE_ADD_DETAIL;
        $test_name = 'the detailed add form checks and adds the phrases like the phrase steps';
        $line_html = $select->phrase_value_line($detail_form, $city_url, $msg_ui, $steps_dto, true);
        $t->assert_text_contains($test_name, $line_html, $city_field);
        $test_name = '... with the find and next button, the value type and the value in the same line';
        $t->assert_text_contains($test_name, $line_html, $find_btn);
        $t->assert_text_contains($test_name, $line_html, 'name="' . url_var::VALUE_TYPE . '"');
        $t->assert_text_contains($test_name, $line_html, 'name="' . url_var::NUMERIC_VALUE . '"');
        $test_name = '... posted with the detailed form itself without the write vars of the pure form';
        $t->assert_text_not_contains($test_name, $line_html, $html->form_hidden(url_var::STEP, url_var::STEP_CONFIRMED));
        $test_name = '... and without the buttons of the pure form';
        $t->assert_text_not_contains($test_name, $line_html, $html->form_end());
        $t->assert_text_not_contains($test_name, $line_html, 'name="' . url_var::POST_SUBMIT . '"');
        $test_name = 'the detailed add form shows the value field also before a phrase is chosen';
        $line_empty_html = $select->phrase_value_line($detail_form, [], $msg_ui, $steps_dto, true);
        $t->assert_text_contains($test_name, $line_empty_html, 'name="' . url_var::NUMERIC_VALUE . '"');
        $test_name = 'the typed value is kept when the find and next button refreshes the detailed form';
        $typed_url = $city_url + [url_var::NUMERIC_VALUE => (string)values::SAMPLE_INT];
        $typed_html = $select->phrase_value_line($detail_form, $typed_url, $msg_ui, $steps_dto, true);
        $t->assert_text_contains($test_name, $typed_html, 'value="' . values::SAMPLE_INT . '"');

        // the value field of the change value form posts the value with the url var that url_mapper
        // reads and the opening value as the pre value, so the confirm view shows only a changed value
        $t->subheader($ts . 'value field');
        $value_form = new system_form();
        $test_name = 'the value field of the change form posts the number and its opening value';
        $val_ls = $tl->ui_value($t_val->light_speed());
        $ls_field = $value_form->form_num_value($val_ls, '', $msg_ui);
        $t->assert_text_contains($test_name, $ls_field, 'name="' . url_var::NUMERIC_VALUE . '"');
        $t->assert_text_contains($test_name, $ls_field,
            $html->form_hidden(url_var::PRE . url_var::NUMERIC_VALUE, (string)$val_ls->number()));
        $test_name = '... and never the value url var that url_mapper does not read';
        $t->assert_text_not_contains($test_name, $ls_field, 'name="' . url_var::VALUE . '"');
        $test_name = 'a re-render after a save error keeps the opening value of the url as the pre value';
        $val_ls->url_mapper([url_var::ID => $val_ls->id(),
            url_var::PRE . url_var::NUMERIC_VALUE => (string)values::SAMPLE_INT], $msg_ui);
        $ls_re_field = $value_form->form_num_value($val_ls, '', $msg_ui);
        $t->assert_text_contains($test_name, $ls_re_field,
            $html->form_hidden(url_var::PRE . url_var::NUMERIC_VALUE, (string)values::SAMPLE_INT));
        $test_name = 'the value field of a text value is the text field with its opening text';
        $val_txt = $tl->ui_value($t_val->text_value());
        $txt_field = $value_form->form_num_value($val_txt, '', $msg_ui);
        $t->assert_text_contains($test_name, $txt_field, 'name="' . url_var::VALUE_TEXT . '"');
        $t->assert_text_contains($test_name, $txt_field, $html->form_hidden(url_var::PRE . url_var::VALUE_TEXT, values::TEXT));
        $t->assert_text_not_contains($test_name, $txt_field, 'name="' . url_var::NUMERIC_VALUE . '"');

        // the confirm view lists only the changed fields and names the source instead of showing its id
        $t->subheader($ts . 'confirm change preview');
        $preview = new ui_preview();
        $val_chg = $t_val->value_form_ui($msg);
        // a test render names a source only from the request cache (see ui_preview::source_name_by_id),
        // so the source of the test is set here and not taken from what a previous test has left
        $src_lst_keep = $ui_sys->source_list();
        $ui_sys->set_source_list(new test_sources($t)->source_bfs_list_ui());
        $chg_url = [
            url_var::NUMERIC_VALUE => (string)values::SAMPLE_INT,
            url_var::PRE . url_var::NUMERIC_VALUE => (string)$val_chg->number(),
            url_var::SOURCE => '0',
            url_var::PRE . url_var::SOURCE => (string)sources::BFS_ID,
        ];
        $chg_html = $preview->popup_changes($msg_ui, $chg_url, $val_chg, true);
        $test_name = 'the confirm view shows the changed number';
        $t->assert_text_contains($test_name, $chg_html, (string)values::SAMPLE_INT);
        $test_name = '... and the removed source by its name, not by its id';
        $t->assert_text_contains($test_name, $chg_html, sources::BFS);
        $t->assert_text_contains($test_name, $chg_html, $mtr->txt(msg_id::NOT_SET));
        $test_name = 'an unchanged source is not listed as a change';
        $same_url = $chg_url;
        $same_url[url_var::SOURCE] = (string)sources::BFS_ID;
        $same_html = $preview->popup_changes($msg_ui, $same_url, $val_chg, true);
        $t->assert_text_not_contains($test_name, $same_html, $mtr->text_db_field(source_fields::FLD_ID));
        $test_name = 'the confirm page posts the old value again, so that after a failed write it still lists only the changes';
        $pre_source = $html->form_hidden(url_var::PRE . url_var::SOURCE, (string)sources::BFS_ID);
        $t->assert_text_contains($test_name, $chg_html, $pre_source);
        $ui_sys->set_source_list($src_lst_keep);

        // the overwrite form writes the changed number of the value without the confirm view
        $t->subheader($ts . 'value overwrite');
        $overwrite_form = new system_form();
        $number_field = 'name="' . url_var::NUMERIC_VALUE . '"';
        $test_name = 'the overwrite form shows the number field';
        $val_ls = $tl->ui_value($t_val->light_speed());
        $ls_html = $overwrite_form->form_value_overwrite($val_ls);
        $t->assert_text_contains($test_name, $ls_html, $number_field);
        $test_name = '... writes via the value edit mask';
        $t->assert_text_contains($test_name, $ls_html, $html->form_hidden(url_var::MASK, (string)views::VALUE_EDIT_ID));
        $test_name = '... for the shown value';
        $ls_id = (string)$val_ls->id();
        $t->assert_text_contains($test_name, $ls_html, $html->form_hidden(url_var::ID, $ls_id));
        $test_name = '... without the confirm view';
        $t->assert_text_contains($test_name, $ls_html, $html->form_hidden(url_var::STEP, url_var::STEP_CONFIRMED));
        $test_name = '... shows the value with its default view';
        $ls_back = $html->form_hidden(url_var::BACK . url_var::MASK, (string)views::VALUE_DEFAULT_ID);
        $t->assert_text_contains($test_name, $ls_html, $ls_back);
        $test_name = '... and the save button is a save submit';
        $t->assert_text_contains($test_name, $ls_html, 'name="' . url_var::POST_SUBMIT . '"');
        // the text, time and geo values show the field of their type instead of the number field
        $test_name = 'the overwrite form of a text value shows the text field';
        $val_txt = $tl->ui_value($t_val->text_value());
        $txt_html = $overwrite_form->form_value_overwrite($val_txt);
        $t->assert_text_contains($test_name, $txt_html, 'name="' . url_var::VALUE_TEXT . '"');
        $test_name = '... with the text';
        $t->assert_text_contains($test_name, $txt_html, values::TEXT);
        $test_name = '... and no number field';
        $t->assert_text_not_contains($test_name, $txt_html, $number_field);
        $test_name = 'the overwrite form of a time value shows the time field';
        $val_time = $tl->ui_value($t_val->time_value());
        $time_html = $overwrite_form->form_value_overwrite($val_time);
        $t->assert_text_contains($test_name, $time_html, 'name="' . url_var::VALUE_TIME . '"');
        $test_name = '... and no number field';
        $t->assert_text_not_contains($test_name, $time_html, $number_field);
        $test_name = 'the overwrite form of a geo value shows the geolocation field';
        $val_geo = $tl->ui_value($t_val->geo_value());
        $geo_html = $overwrite_form->form_value_overwrite($val_geo);
        $t->assert_text_contains($test_name, $geo_html, 'name="' . url_var::VALUE_GEO . '"');
        $test_name = '... with the geolocation';
        $t->assert_text_contains($test_name, $geo_html, values::GEO);
        $test_name = '... and no number field';
        $t->assert_text_not_contains($test_name, $geo_html, $number_field);
        // the typed getters return the field of the own type only, so a number value has no time and no geolocation
        $test_name = 'a time value has a time';
        $t->assert($test_name, $val_time->time_value()?->getTimestamp(), strtotime(values::TIME));
        $test_name = '... but no geolocation';
        $t->assert_null($test_name, $val_time->geo_value());
        $test_name = 'a geo value has the geolocation';
        $t->assert($test_name, $val_geo->geo_value(), values::GEO);
        $test_name = '... but no time';
        $t->assert_null($test_name, $val_geo->time_value()?->format(DateTimeInterface::ATOM));
        // the changed text, time or geolocation of the url is sent to the backend and saved with the typed value class
        $test_name = 'a changed text of the url is sent to the backend as text value';
        $map = new MapObject();
        // a change of an existing value, so the url carries its id like the change value form
        $val_txt->url_mapper([url_var::ID => $val_txt->id(), url_var::VALUE_TEXT => word_names::TEXT], $msg_ui);
        $t->assert($test_name, $val_txt->api_array([], $msg_ui)[json_fields::TEXT_VALUE], word_names::TEXT);
        $test_name = '... and saved as a text value';
        $t->assert($test_name, $map->dbObject($val_txt, $t->usr1)::class, value_text::class);
        $test_name = 'a changed time of the url is sent to the backend as time value';
        $val_time->url_mapper([url_var::ID => $val_time->id(), url_var::VALUE_TIME => values::TIME], $msg_ui);
        $time_json = $val_time->api_array([], $msg_ui)[json_fields::TIME_VALUE];
        $t->assert($test_name, strtotime($time_json), strtotime(values::TIME));
        $test_name = '... and saved as a time value';
        $t->assert($test_name, $map->dbObject($val_time, $t->usr1)::class, value_time::class);
        $test_name = 'a changed geolocation of the url is sent to the backend as geo value';
        $val_geo->url_mapper([url_var::ID => $val_geo->id(), url_var::VALUE_GEO => values::GEO], $msg_ui);
        $t->assert($test_name, $val_geo->api_array([], $msg_ui)[json_fields::GEO_VALUE], values::GEO);
        $test_name = '... and saved as a geo value';
        $t->assert($test_name, $map->dbObject($val_geo, $t->usr1)::class, value_geo::class);
        $test_name = 'a number value is still saved as a numeric value';
        $t->assert($test_name, $map->dbObject($val_ls, $t->usr1)::class, value_db_class::class);

        $t->subheader($ts . 'links and measure');
        // the speed of light value: "speed of light" names the value, "m/s" is the measure
        // shown behind the number and "1983 (year of definition)" explains it as the tooltip
        $val_ls = $tl->ui_value($t_val->light_speed());
        $lam_html = $val_ls->links_and_measure($msg_ui, $url_arr);
        $test_name = 'the name phrase is shown before the number and the measure behind it';
        $t->assert_text_order($test_name, $lam_html,
            triple_names::SPEED_OF_LIGHT, values::SPEED_OF_LIGHT_TXT, triple_names::M_PER_S);
        $test_name = 'the information only phrase explains the number as the tooltip';
        $t->assert_text_contains($test_name, $lam_html, '"' . triple_names::DEFINITION_YEAR_1983 . '"');
        $test_name = 'the calling page is kept as the return path of the number link';
        $t->assert_text_contains($test_name, $lam_html,
            url_var::BACK . url_var::MASK . '=' . views::WORD_ID);
        // negative: an excluded phrase (e.g. the column header of a table) is not repeated
        $test_name = 'an excluded phrase is not part of the name';
        $ex_lst = $val_ls->grp->phr_lst();
        $lam_ex_html = $val_ls->links_and_measure($msg_ui, $url_arr, $ex_lst);
        $t->assert_text_not_contains($test_name, $lam_ex_html, triple_names::SPEED_OF_LIGHT);
        $test_name = '... but the number is still shown';
        $t->assert_text_contains($test_name, $lam_ex_html, values::SPEED_OF_LIGHT_TXT);
        // the three parts are one row, so that the css can keep them side by side
        $test_name = 'the name, the number and the measure are wrapped in one row';
        $t->assert_text_contains($test_name, $lam_html, styles::VALUE_ROW);
        $test_name = '... with the name, the number and the measure as separate parts';
        $t->assert_text_order($test_name, $lam_html,
            styles::VALUE_NAME, styles::VALUE_NUM, styles::VALUE_UNIT);
        $test_name = 'a value without a name part shows no empty name';
        $t->assert_text_not_contains($test_name, $lam_ex_html, styles::VALUE_NAME);
        // the phrase links and their separator stay on one line, so that the html snapshot
        // does not add a line break - and with it a space - in front of the comma;
        // the canton value is used, because it has more than one phrase in the name part
        $test_name = 'the separator of the phrase links follows the link without a space';
        $t->assert_text_contains($test_name,
            $val_zh->links_and_measure($msg_ui, $url_arr), '</a>, <a ');

        // the browser tab title names only the phrase that the page heading names first, because
        // the names of all phrases of a value would fill the tab; the heading still links them all
        $t->subheader($ts . 'tab title');
        $test_name = 'the tab title names the first phrase of the heading';
        $first_link = $lib->str_left_of($val_zh->phrase_link_list($msg_ui), '</a>');
        $t->assert($test_name, $val_zh->title_name($msg_ui), $lib->html_to_text($first_link));
        $test_name = '... which is a name and not an empty text';
        $t->assert_not($test_name, $val_zh->title_name($msg_ui), '');
        $test_name = '... and no list of the phrases like the name of the value';
        $t->assert_not($test_name, $val_zh->title_name($msg_ui), $val_zh->name());
        // negative: a value without a phrase has nothing to name it
        $test_name = 'a value without phrases has an empty tab title name';
        $t->assert($test_name, new value()->title_name($msg_ui), '');

        // a factor says that the number is a multiplier, so the phrase is not named with the other
        // phrases of the value but shown as its symbol behind the number; the symbol itself is
        // data: the triple "x is symbol for factor" of scaling.json defines it
        $t->subheader($ts . 'factor');
        $val_fact = $tl->ui_value($t_val->value_factor());
        // negative: with the symbol triple in neither the preloaded nor the page phrases no symbol
        // is known, so the factor is named like any other phrase of the value and nothing is lost
        $test_name = 'without the symbol triple the factor is named with the other phrases';
        $phr_sys_keep = $ui_sys->typ_lst_cache->phr_sys;
        $phr_lst_keep = $ui_sys->phr_lst;
        $ui_sys->typ_lst_cache->phr_sys = new phrase_list_ui();
        $ui_sys->phr_lst = new phrase_list_ui();
        $t->assert_text_contains($test_name, $val_fact->name_link($msg_ui),
            '>' . words::FACTOR . '</a>');
        // the request cache of the page supplies the symbol triple
        $ui_sys->phr_lst = $t_phr->list_factor_symbol_cache_ui();
        $fact_html = $val_fact->name_link($msg_ui);
        $test_name = 'the factor phrase is not named with the other phrases of the value';
        $t->assert_text_not_contains($test_name, $fact_html, '>' . words::FACTOR . '</a>');
        $test_name = '... but shown as the symbol of the triple behind the number';
        $t->assert_text_order($test_name, $fact_html,
            $val_fact->val_formatted($msg_ui), '>' . word_names::FACTOR_SYMBOL . '</a>');
        $test_name = '... with the description of the factor as the tooltip of the symbol';
        $t->assert_text_contains($test_name, $fact_html,
            html_base::TITLE_HTML . '="' . words::FACTOR_COM . '"');
        $test_name = '... and with the link to the word factor';
        $t->assert_text_contains($test_name, $fact_html,
            url_var::ID . '=' . words::FACTOR_ID);
        $test_name = 'the other phrases of the value are still named';
        $t->assert_text_contains($test_name, $fact_html, word_names::MATH);

        // a scaling and a unit are shown as their symbols behind the number as well, so that a
        // number reads like a price tag e.g. "165'070'664 mio €"; the tooltip is the description
        // of the phrase the symbol stands for, and a unit can be a symbol itself: "EUR" stands
        // for "Euro", so the symbol of "Euro" is shown; "m" stands for million too, but it is
        // the unit of the metre, so the symbol "mio" is used
        $t->subheader($ts . 'scaling and unit symbol');
        $val_unit = $tl->ui_value($t_val->value_mio_eur());
        // negative: without the symbol triples the scaling and the unit are named as before
        $test_name = 'without the symbol triples the scaling and the unit are named with the other phrases';
        $ui_sys->phr_lst = new phrase_list_ui();
        $unit_html = $val_unit->name_link($msg_ui);
        $t->assert_text_contains($test_name, $unit_html, '>' . word_names::MIO . '</a>');
        $t->assert_text_contains($test_name, $unit_html, '>' . word_names::EUR . '</a>');
        $ui_sys->phr_lst = $t_phr->list_unit_symbol_cache_ui();
        $unit_html = $val_unit->name_link($msg_ui);
        $test_name = 'the scaling and the unit are not named with the other phrases';
        $t->assert_text_not_contains($test_name, $unit_html, '>' . word_names::MIO . '</a>');
        $t->assert_text_not_contains($test_name, $unit_html, '>' . word_names::EUR . '</a>');
        $test_name = '... but the scaling symbol follows the number';
        $t->assert_text_order($test_name, $unit_html,
            $val_unit->val_formatted($msg_ui), '>' . word_names::MIO_SHORT . '</a>');
        $test_name = '... and the unit symbol follows the scaling symbol';
        $t->assert_text_order($test_name, $unit_html,
            '>' . word_names::MIO_SHORT . '</a>', '>' . word_names::EURO_SIGN . '</a>');
        $test_name = 'a symbol that is a unit of its own is not used for the scaling';
        $t->assert_text_not_contains($test_name, $unit_html, '>' . word_names::M . '</a>');
        $test_name = 'the description of million is the tooltip of its symbol';
        $t->assert_text_contains($test_name, $unit_html,
            html_base::TITLE_HTML . '="' . word_names::MIO_COM . '"');
        $test_name = 'the description of Euro is the tooltip of the unit symbol';
        $t->assert_text_contains($test_name, $unit_html,
            html_base::TITLE_HTML . '="' . word_names::EURO_COM . '"');
        $test_name = '... which links to Euro';
        $t->assert_text_contains($test_name, $unit_html, url_var::ID . '=' . word_names::EURO_ID);
        $test_name = 'the other phrases of the value are still named';
        $t->assert_text_contains($test_name, $unit_html, '>' . word_names::MATH . '</a>');
        // an assumed number is marked by a grey superscript behind the number with its tooltip
        $test_name = 'an assumed value is marked behind the number';
        $t->assert_text_order($test_name, $unit_html,
            $val_unit->val_formatted($msg_ui), msg_id::QUALITY_MARK_ASSUMED->text());
        // negative: a value with a source and without a quality phrase has no mark
        $test_name = '... and a value with a source and without a quality has no mark';
        $t->assert($test_name, $t_val->value_page_ui($msg)->quality_mark(), '');
        // the following tests use the caches of the test setup again
        $ui_sys->typ_lst_cache->phr_sys = $phr_sys_keep;
        $ui_sys->phr_lst = $phr_lst_keep;

        $t->subheader($ts . 'tooltips from the data object');
        // the scaling symbol "mio" has no description, so without the cache it has no tooltip
        $test_name = 'without the data object the symbol has no tooltip';
        $lam_no_dto = $val_sym->links_and_measure($msg_ui, $url_arr);
        $t->assert_text_not_contains($test_name, $lam_no_dto, word_names::MIO_COM);
        // with the cache the description of the related word "million" is the symbol tooltip
        $test_name = 'the description of the related word is the tooltip of the symbol';
        $lam_dto = $val_sym->links_and_measure($msg_ui, $url_arr, null, $dto);
        $t->assert_text_contains($test_name, $lam_dto,
            html_base::TITLE_HTML . '="' . word_names::MIO_COM . '"');
        $test_name = '... and the symbol itself is still shown and linked';
        $t->assert_text_contains($test_name, $lam_dto, '>' . word_names::MIO_SHORT . '</a>');


        $t->subheader($ts . 'source selector');

        // the source field of the value add and edit form offers to add a new source and, if a
        // source is selected, to change it, so the user can create a missing source without
        // leaving the value form (see value::crud_icons and system_views.json value_edit)
        // the form value carries the source that the frontend source list offers, so the selector
        // can preselect it; the page value uses the reserved source, which is not in that list
        $t_src = new test_sources($t);
        $val_src = $t_val->value_form_ui($msg);
        $sel_html = $val_src->source_selector(views::VALUE_EDIT, $msg_ui, '', $t_src->source_list_ui());

        // without typed chars the selector offers the cached sources or else all sources of the database
        $test_name = 'the source selector keeps the sources of the request cache';
        $src_lst = $t_src->source_list_ui();
        $src_lst->load_for_selector('', $msg_ui, true);
        $t->assert($test_name, $src_lst->count(), $t_src->source_list_ui()->count());
        $test_name = '... and an empty cache stays empty in a test, because a snapshot never calls the backend';
        $src_lst = new source_list_ui();
        $src_lst->load_for_selector('', $msg_ui, true);
        $t->assert_true($test_name, $src_lst->is_empty());

        // the source of a value without external source is the user, which the user can also select
        $test_name = 'the source selector offers "my estimates"';
        $src_lst = $t_src->source_list_ui();
        $src_usr = new source_ui();
        $src_usr->set_id(sources::TRUST_ME_BRO_ID);
        $src_usr->set_name(sources::TRUST_ME_BRO);
        $src_usr->code_id = sources::TRUST_ME_BRO_CODE;
        $src_lst->add($src_usr, $msg_ui);
        $sel_usr = $src_lst->selector(views::VALUE_EDIT, 0, url_var::SOURCE, msg_id::FORM_SELECT_SOURCE);
        $t->assert_text_contains($test_name, $sel_usr, sources::TRUST_ME_BRO);
        $test_name = '... next to the external sources';
        $t->assert_text_contains($test_name, $sel_usr, sources::BFS);

        // "my estimates" means that the user is the source, so a calculator shows such a value as assumed
        // and does not list it as a source, e.g. the threshold of the NPP vote after a user changed it
        $test_name = 'a value with an external source has an external source';
        $src_ext = new source_ui();
        $src_ext->set_id(sources::BFS_ID);
        $src_ext->set_name(sources::BFS);
        $val_ext = clone $val_src;
        $val_ext->src = $src_ext;
        $t->assert_true($test_name, $val_ext->has_external_source());
        $test_name = '... so the calculator tags it measured';
        $t->assert($test_name, new ui_list()->read_only_tag_style($val_ext), styles::INPUT_TAG_MEASURED);
        // negative: the source "my estimates" is no external source
        $test_name = 'a value with the source "my estimates" has no external source';
        $val_est = clone $val_src;
        $val_est->src = $src_usr;
        $t->assert_false($test_name, $val_est->has_external_source());
        $test_name = '... so the calculator tags it assumed';
        $t->assert($test_name, new ui_list()->read_only_tag_style($val_est), styles::INPUT_TAG_ASSUMED);
        $test_name = '... like a value without source';
        $val_none = clone $val_src;
        $val_none->src = null;
        $t->assert_false($test_name, $val_none->has_external_source());

        // the seed of a calculator page is the same with and without a value of the user, e.g. the NPP threshold
        $test_name = 'the calculator seed drops the source "my estimates"';
        $seed = [
            json_fields::SOURCES => [
                [json_fields::ID => sources::TRUST_ME_BRO_ID, json_fields::NAME => sources::TRUST_ME_BRO,
                    json_fields::CODE_ID => sources::TRUST_ME_BRO_CODE],
                [json_fields::ID => sources::BFS_ID, json_fields::NAME => sources::BFS]
            ],
            json_fields::VALUES => [
                [json_fields::ID => 1, json_fields::SOURCE => sources::TRUST_ME_BRO, json_fields::NUMBER => 0.3],
                [json_fields::ID => 2, json_fields::SOURCE => sources::BFS, json_fields::NUMBER => 40]
            ]
        ];
        $seed_clean = new system_page()->seed_without_own_estimates($seed);
        $t->assert($test_name, array_column($seed_clean[json_fields::SOURCES], json_fields::NAME), [sources::BFS]);
        $test_name = '... and from the value of the user, which is assumed';
        $t->assert_false($test_name, array_key_exists(json_fields::SOURCE, $seed_clean[json_fields::VALUES][0]));
        // negative: an external source stays, also in its value
        $test_name = '... but keeps the external source of a value';
        $t->assert($test_name, $seed_clean[json_fields::VALUES][1][json_fields::SOURCE], sources::BFS);
        $test_name = '... and a seed without "my estimates" is unchanged';
        $seed_ext = [json_fields::SOURCES => [$seed[json_fields::SOURCES][1]], json_fields::VALUES => [$seed[json_fields::VALUES][1]]];
        $t->assert($test_name, new system_page()->seed_without_own_estimates($seed_ext), $seed_ext);

        $test_name = 'the source selector links to the add source view';
        $t->assert_text_contains($test_name, $sel_html, url_var::MASK . '=' . views::SOURCE_ADD_ID);
        $test_name = '... with the add icon';
        $t->assert_text_contains($test_name, $sel_html, icons::ADD);
        $test_name = '... in the same line as the selector, which uses 11/12 of the width';
        $t->assert_text_contains($test_name, $sel_html, '<div class="form-group ' . view_styles::COL_SM_11 . '">');
        $t->assert_text_contains($test_name, $sel_html, 'class="' . view_styles::COL_SM_1 . ' ' . html_base::BS_ALIGN_BOTTOM . '"');

        // the change icon targets the selected source, not the value itself
        $test_name = 'the source selector links to the edit view of the selected source';
        $t->assert_text_contains($test_name, $sel_html,
            url_var::MASK . '=' . views::SOURCE_EDIT_ID . '&amp;id=' . sources::BFS_ID);
        $test_name = '... and preselects the source of the value';
        $t->assert_text_contains($test_name, $sel_html,
            '<option value="' . sources::BFS_ID . '"  selected >');
        $test_name = '... and sends the opening source as the pre value, so the confirm view shows only a changed source';
        $t->assert_text_contains($test_name, $sel_html,
            $html->form_hidden(url_var::PRE . url_var::SOURCE, (string)sources::BFS_ID));

        // a value without a source has nothing to change, so only the add icon is shown
        $val_no_src = new value($t_val->value($msg)->api_json([api_types::INCL_PHRASES]));
        $sel_no_src = $val_no_src->source_selector(views::VALUE_EDIT, $msg_ui, '', $t_src->source_list_ui());
        $test_name = 'a value without a source shows no edit source link';
        $t->assert_text_not_contains($test_name, $sel_no_src,
            url_var::MASK . '=' . views::SOURCE_EDIT_ID);
        $test_name = '... but still offers to add a source';
        $t->assert_text_contains($test_name, $sel_no_src, url_var::MASK . '=' . views::SOURCE_ADD_ID);
        $test_name = '... and sends no source as the pre value';
        $t->assert_text_contains($test_name, $sel_no_src, $html->form_hidden(url_var::PRE . url_var::SOURCE, '0'));

        // a value without a source preselects the last used source of the user (see user::save_last_used)
        $t_usr = new test_users();
        $msg_last = new user_message_ui($t_usr->user_last_used_ui());
        $last_selected = '<option value="' . sources::SIB_ID . '"  selected >';
        $test_name = 'a new value preselects the last used source of the user';
        $sel_new = new value()->source_selector(views::VALUE_ADD, $msg_last, '', $t_src->source_list_ui());
        $t->assert_text_contains($test_name, $sel_new, $last_selected);
        $test_name = '... and sends no source as the pre value, so the confirm view shows the preselected source';
        $t->assert_text_contains($test_name, $sel_new, $html->form_hidden(url_var::PRE . url_var::SOURCE, '0'));
        // negative: a value with its own source keeps it
        $test_name = 'a value with a source keeps its source instead of the last used one';
        $sel_own = $val_src->source_selector(views::VALUE_EDIT, $msg_last, '', $t_src->source_list_ui());
        $t->assert_text_not_contains($test_name, $sel_own, $last_selected);
        // negative: a user without a last used source gets no source preselected
        $test_name = 'a user without a last used source gets the please select entry';
        $sel_none = new value()->source_selector(views::VALUE_ADD, $msg_ui, '', $t_src->source_list_ui());
        $t->assert_text_not_contains($test_name, $sel_none, $last_selected);

        // the reference selector has the same layout as the source selector and offers the references of
        // the frontend cache instead of an always empty list
        $t_ref = new test_refs($t);
        $ref_lst = $t_ref->ref_list_math_ui();
        $val_city = new value($t_val->value_for_phrases([$t_wrd->word_city()->phrase()])->api_json([api_types::INCL_PHRASES]));
        $ref_html = $val_city->ref_selector(views::VALUE_EDIT, $msg_ui, '', $ref_lst);
        $test_name = 'the reference selector offers the references of the frontend cache';
        $t->assert_text_contains($test_name, $ref_html, '<option value="' . array_values($ref_lst->lst())[0]->id() . '"');
        $test_name = '... with 11/12 of the width like the source selector';
        $t->assert_text_contains($test_name, $ref_html, '<div class="form-group ' . view_styles::COL_SM_11 . '">');
        $test_name = '... and the icon to add a reference with the size of the field label';
        $t->assert_text_contains($test_name, $ref_html, url_var::MASK . '=' . views::REF_ADD_ID);
        $t->assert_text_contains($test_name, $ref_html, 'class="' . styles::FORM_ICON_INLINE . '"');
        $test_name = '... but no change icon, because no phrase of the value has a reference';
        $t->assert_text_not_contains($test_name, $ref_html, url_var::MASK . '=' . views::REF_EDIT_ID);
        // a value has no reference of its own, so the reference of one of its phrases is preselected
        $val_pi = new value($t_val->value_for_phrases([$t_wrd->word_pi()->phrase()])->api_json([api_types::INCL_PHRASES]));
        $ref_pi_html = $val_pi->ref_selector(views::VALUE_EDIT, $msg_ui, '', $ref_lst);
        $test_name = 'the reference of a phrase of the value is preselected';
        $t->assert_text_contains($test_name, $ref_pi_html, '<option value="' . refs::PI_ID . '"  selected >');
        $test_name = '... and can be changed with the change icon';
        $t->assert_text_contains($test_name, $ref_pi_html,
            url_var::MASK . '=' . views::REF_EDIT_ID . '&amp;id=' . refs::PI_ID);


        $t->subheader($ts . 'show source');

        // a value built from a url carries only the source id, so the value page names the source
        // from the frontend cache; without this the page would show no source at all
        // (see system_form::show_source and base_views.json value_default)
        $sfm = new system_form();
        $val_src_id = $t_val->value_source_by_id_ui($msg);
        $test_name = 'the source known by id only is named from the frontend cache';
        $t->assert_text_contains($test_name, $sfm->show_source($val_src_id, $t_src->source_list_ui()),
            sources::BFS);

        // without the cache the id cannot be resolved, so the source line shows only its label
        // and never a half filled source name
        $test_name = 'without the cache the source known by id only is not named';
        $t->assert($test_name, $sfm->show_source($val_src_id),
            $t->labeled(msg_id::FORM_SELECT_SOURCE, ''));

        // the api sends the source with its name for a page request, so no cache is needed
        $test_name = 'the source sent by the api is shown without the cache';
        $t->assert_text_contains($test_name,
            $sfm->show_source($t_val->value_form_ui(new user_message($t->usr1))), sources::BFS);
        // negative: see value::api_json_array; not with usr2, who is a system user in a run with the database
        $test_name = '... but the name of a source that is not public is not sent to another user';
        $t->assert($test_name, $sfm->show_source($t_val->value_form_ui(new user_message($t->usr_normal))),
            $t->labeled(msg_id::FORM_SELECT_SOURCE, ''));

        // a value without any source shows the source label without a name
        $test_name = 'a value without a source shows only the source label';
        $t->assert($test_name, $sfm->show_source($val_no_src),
            $t->labeled(msg_id::FORM_SELECT_SOURCE, ''));


        $t->subheader($ts . 'similar values and results');

        // the value default page shows the values that share a phrase with the shown value in one
        // column and the results that use it in the next (see base_views.json value_default)
        $val_rel = $t_val->value_page_related_ui($msg);
        $lst_ui = new ui_list();
        $sim_html = $lst_ui->values_similar($val_rel, $msg_ui);

        $test_name = 'the similar values of pi list the other mathematical constants';
        $t->assert_text_contains($test_name, $sim_html, triple_names::E);

        // a value is never listed among its own similar values (see value_list::remove)
        $test_name = 'pi is not listed among its own similar values';
        $t->assert_text_not_contains($test_name, $sim_html, word_names::PI_SYMBOL);

        // the results column lists the results that use the value like a value list, each with
        // its phrase and its formatted number
        $test_name = 'the results of a value are shown with their phrase and their number';
        $res_html = $lst_ui->results_by_value($val_rel, $msg_ui);
        $t->assert_text_order($test_name, $res_html, word_names::MATH, results::TV_INT_FORM);

        // a value that is not used for results says so instead of showing an empty table
        $val_no_res = $t_val->value_page_ui($msg);
        $val_no_res->results_related = new result_list();
        $test_name = 'a value without results shows the not used message';
        $t->assert($test_name, $lst_ui->results_by_value($val_no_res, $msg_ui),
            $mtr->txt(msg_id::INFO_NOT_USED_FOR_RESULTS));

        // a value built from an url carries no similar values (only a page request loads them),
        // so the values of the page cache that share a phrase with it are shown instead; the
        // zurich values share the phrases zurich, inhabitants and 2019, so they are similar
        $val_url = $tl->ui_value($t_val->people_zh());
        $dto_sim = new data_object();
        // INCL_PHRASES so each cached value carries its group phrases, which the filter compares
        $dto_sim->val_lst = $tl->list_to_ui($t_val->value_list_zh(), [api_types::INCL_PHRASES]);
        $sim_cache_html = $lst_ui->values_similar($val_url, $msg_ui, $dto_sim);

        // the phrases of the shown value are the context of the column and left out of the lines,
        // so the canton value is named by the phrases that the shown value does not have
        $test_name = 'without the loaded list the similar values come from the page cache';
        $t->assert_text_contains($test_name, $sim_cache_html, word_names::CANTON);

        // the shown value is never similar to itself, so the cache keeps every value but that one;
        // the rendered lines cannot show this, because the phrases of the shown value are the
        // context of the column and are left out of every line
        $sim_lst = $dto_sim->val_lst->filter($msg_ui, $val_url);
        $test_name = '... and the shown value itself is not among them';
        $t->assert($test_name, $sim_lst->count(), $dto_sim->val_lst->count() - 1);

        // a value built from an url carries no results either, so the results of the page cache
        // that are based on all phrases of the value are shown instead; the cache holds the
        // result of the math phrase and the result of the percent phrase
        $t_res = new test_results($t);
        $dto_res = new data_object();
        // INCL_PHRASES so each cached result carries its group phrases, which the filter compares
        $dto_res->res_lst = new result_list(
            $t_res->result_list()->api_json([api_types::TEST_MODE, api_types::INCL_PHRASES]));

        // the math phrase of the shown value is the context of the column and left out of the
        // lines, so the result is recognised by its number
        $val_math = $tl->ui_value($t_val->value_for_phrases([$t_wrd->word()->phrase()]));
        $test_name = 'without the loaded list the results come from the page cache';
        $t->assert_text_contains($test_name,
            $lst_ui->results_by_value($val_math, $msg_ui, $dto_res), results::TV_INT_FORM);

        // the cache holds the results of the whole page, so a value that no cached result is
        // based on shows the not used message and never another value's results
        $test_name = '... and only the results that are based on the shown value';
        $t->assert($test_name,
            $lst_ui->results_by_value($tl->ui_value($t_val->value_pi()), $msg_ui, $dto_res),
            $mtr->txt(msg_id::INFO_NOT_USED_FOR_RESULTS));


        $t->subheader($ts . 'value detail');

        // the value detail page shows the fields of the value, the formulas whose results use it, the change
        // history and the numbers of the other users; the test mode takes the formulas from the cache
        $t_frm = new test_formulas($t);
        $page = new system_page();
        $dto_frm = new data_object();
        $dto_frm->frm_lst = $t_frm->formula_list_ui();
        $val_frm = $t_val->value_page_formula_ui($msg);
        $dtl_html = $page->value_details($val_frm, $msg_ui, $dto_frm, true, []);
        $test_name = 'the value detail page names the formula whose result uses the value';
        $t->assert_text_contains($test_name, $dtl_html, formula_names::SCALE_TO_SEC);
        $test_name = '... and shows the number of the value with its label';
        $t->assert_text_contains($test_name, $dtl_html, $mtr->txt(msg_id::FORM_FIELD_VALUE));
        $test_name = '... and the phrases of the value';
        $t->assert_text_order($test_name, $dtl_html,
            $mtr->txt(msg_id::FORM_SELECT_MULTI_PHRASES), word_names::PI_SYMBOL);
        $test_name = '... and the share and the protection, also if they are the default';
        $t->assert_text_order($test_name, $dtl_html,
            $mtr->txt(msg_id::FORM_SELECT_SHARE_TYPE), $mtr->txt(msg_id::FORM_SELECT_PROTECTION_TYPE));
        $test_name = '... and the owner';
        $t->assert_text_contains($test_name, $dtl_html, $mtr->txt(msg_id::FORM_FIELD_OWNER));
        $test_name = '... and the change history and the values of the other users';
        $t->assert_text_order($test_name, $dtl_html,
            $mtr->txt(msg_id::FORM_SUB_TITLE_LOG), $mtr->txt(msg_id::FORM_SUB_TITLE_OTHERS));
        $msg_ui->reset();

        // negative: a value whose results have no formula is not used for formulas
        $test_name = 'a value without a formula result says that it is not used for formulas';
        $t->assert_text_contains($test_name,
            $page->value_details($val_rel, $msg_ui, $dto_frm, true, []),
            $mtr->txt(msg_id::INFO_NOT_USED_FOR_FORMULAS));
        $msg_ui->reset();

        // negative: an object that is no value shows no details and reports why
        $test_name = 'the value detail page of a word reports that it is no value';
        $wrd_no_val = $t_wrd->zh_ui();
        $call = fn() => $page->value_details($wrd_no_val, $msg_ui, $dto_frm, true, []);
        $t->assert_log_err($test_name, $call, system_page::VALUE_DETAILS_NO_VALUE, $msg_ui);
        $msg_ui->reset();


        $t->subheader($ts . 'view tab box');

        // the value default page shows the views that can show a value, the change log and the
        // user overwrites in the tab box (see the 'value tab box' of base_views.json)
        $t_msk = new test_views($t);
        $t_log = new test_log($t);
        $t_usr = new test_users();
        $list = new ui_list();
        $val_related = $t_val->value($msg);
        $val_related->views_related = $t_msk->view_list_word();
        $val_related->changes_related = $t_log->log_list_value();
        // test mode so the backend emits the two given lists without loading them from the database;
        // INCL_PHRASES like a page request, because the value is named by its phrases and the views
        // tab names the value in the tooltips
        $val_json = json_decode($val_related->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED, api_types::INCL_PHRASES], $msg), true);

        $test_name = 'the views of a value are sent to the frontend';
        $t->assert_true($test_name, ($val_json[json_fields::VIEWS] ?? []) != []);
        $test_name = 'the changes of a value are sent to the frontend';
        $t->assert_true($test_name, ($val_json[json_fields::CHANGES] ?? []) != []);

        // the overwrites are read from the user sandbox table, which the test mode skips, so the
        // 'my' rows are added here like on the word and the formula page
        $val_json[json_fields::USER_OVERWRITES] = [
            [
                json_fields::FIELD => value_fields::FLD_VALUE,
                json_fields::USR_VALUE => (string)values::SAMPLE_INT,
                json_fields::STD_VALUE => (string)values::PI_SHORT,
            ],
        ];
        $val_tab = new value(json_encode($val_json));

        $test_name = 'the views of a value reach the frontend value object';
        $t->assert_true($test_name, $val_tab->view_lst != null and !$val_tab->view_lst->is_empty());
        $test_name = 'the changes of a value reach the frontend value object';
        $t->assert_true($test_name, $val_tab->chg_log != null and !$val_tab->chg_log->is_empty());

        $views_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_VIEWS)) . '"';
        $log_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_LOG)) . '"';
        $my_tab_ref = 'href="#' . strtolower($mtr->txt(msg_id::FORM_SUB_TITLE_MY)) . '"';
        $usr_tab_keep = $ui_sys->usr ?? null;
        // the user comes from the factory, because the my tab is only shown to a user with an id
        $ui_sys->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $tab_html = $list->view_tab_box($val_tab, $msg_ui, true);

        // the views of the value are offered by the edit menu of the navbar, so the page has no views tab
        $test_name = 'the value page shows no views tab';
        $t->assert_text_not_contains($test_name, $tab_html, $views_tab_ref);
        $test_name = '... but the edit menu offers a view that can show the value';
        $menu_html = $val_tab->menu_view_items_ui($val_tab->view_lst);
        $t->assert_text_contains($test_name, $menu_html, views::SCIENCE);
        // the switch button must open the edit view of the shown object, so on a value page the
        // value edit view and never the word edit view (see view::switch_link)
        $test_name = '... with a switch button that opens the value edit view';
        $t->assert_text_contains($test_name, $menu_html, url_var::MASK . '=' . views::VALUE_EDIT_ID);
        // the switch preselects the view as the default view of the value in the edit form, so the
        // switch is a one-click action, and it is an icon with the view and the value in the tooltip
        // the escaped url separator in front keeps 'd=' apart from the 'id=' of the object
        $test_name = '... which preselects the view as the default view of the value';
        $t->assert_text_contains($test_name, $menu_html, '&amp;' . url_var::VIEW . url_var::EQ);
        $test_name = '... shown as a switch icon';
        $t->assert_text_contains($test_name, $menu_html, icons::VIEW_SWITCH);
        // the tooltips name the value and the view; the link builder escapes the tooltip, so the
        // expected text is escaped the same way (the quotes around the names become entities)
        $test_name = 'the value of the edit menu carries its name for the tooltips';
        $t->assert_true($test_name, $val_tab->name() != '');
        $test_name = '... with the value and the view name in the switch tooltip';
        $t->assert_text_contains($test_name, $menu_html, htmlspecialchars(
            "adjust '" . $val_tab->name() . "' so that it is always shown with the '" . views::SCIENCE . "' view", ENT_QUOTES));
        // the view name itself links to the value shown with that view
        $test_name = '... and the view name links to the value shown with the view';
        $t->assert_text_contains($test_name, $menu_html, htmlspecialchars(
            "show '" . $val_tab->name() . "' with the '" . views::SCIENCE . "' view", ENT_QUOTES) . '">' . views::SCIENCE . '</a>');
        // negative: the view itself is changed by the "change this view" entry of the navbar
        $test_name = '... but no edit icon that opens the edit form of the view';
        $t->assert_text_not_contains($test_name, $menu_html, url_var::MASK . '=' . views::VIEW_EDIT_ID);

        $test_name = 'the value page shows the changes tab';
        $t->assert_text_contains($test_name, $tab_html, $log_tab_ref);
        $test_name = '... with the change that added the value';
        $t->assert_text_contains($test_name, $tab_html, (string)values::PI_SHORT);

        $test_name = 'the user with value overwrites sees the my tab';
        $t->assert_text_contains($test_name, $tab_html, $my_tab_ref);
        $test_name = '... with the your and instead columns';
        $t->assert_text_contains($test_name, $tab_html, $mtr->txt(msg_id::MY_TBL_YOUR));
        $t->assert_text_contains($test_name, $tab_html, $mtr->txt(msg_id::MY_TBL_INSTEAD));
        $test_name = '... and the translated name of the overwritten field';
        $t->assert_text_contains($test_name, $tab_html, $mtr->text_db_field(value_fields::FLD_VALUE));

        // like on the word page the undo icon links to the confirm page of the value edit view
        // that sets the field back to the standard value (see value::db_fld_to_url)
        $test_name = '... and an undo link to the confirm page for the overwritten field';
        $t->assert_text_contains($test_name, $tab_html, icons::UNDO);
        $t->assert_text_contains($test_name, $tab_html,
            url_var::NUMERIC_VALUE . '=' . values::PI_SHORT);
        $t->assert_text_contains($test_name, $tab_html,
            url_var::PRE . url_var::NUMERIC_VALUE . '=' . values::SAMPLE_INT);
        $t->assert_text_contains($test_name, $tab_html, url_var::STEP . '=' . url_var::STEP_CONFIRM);

        // a value loaded without the related data has no my tab
        $val_plain = new value($t_val->value($msg)->api_json());
        $plain_html = $list->view_tab_box($val_plain, $msg_ui, true);
        $test_name = 'a value without overwrites shows no my tab';
        $t->assert_text_not_contains($test_name, $plain_html, $my_tab_ref);

        $test_name = 'without a logged in user the value page shows no my tab';
        unset($ui_sys->usr);
        $t->assert_text_not_contains($test_name, $list->view_tab_box($val_tab, $msg_ui, true), $my_tab_ref);

        // restore the session user for the following tests
        if ($usr_tab_keep == null) {
            unset($ui_sys->usr);
        } else {
            $ui_sys->usr = $usr_tab_keep;
        }


        $t->subheader($ts . 'api mapper');
        // the sandbox value part maps the number and the phrases that all values and results have
        $test_name = 'the sandbox value part of the mapper sets the number of the value';
        $val_ui_map = new value();
        $val_json = json_decode($t_val->value_pi()->api_json([api_types::INCL_PHRASES], $msg), true);
        $val_ui_map->api_mapper($val_json, $msg_ui);
        $t->assert($test_name, $val_ui_map->number(), values::PI);
        $msg_ui->reset();
        $test_name = 'the sandbox value part of the mapper reports a value without phrases';
        $val_ui_map = new value();
        $api_json = [json_fields::ID => values::PI_SYMBOL_ID, json_fields::NUMBER => values::PI];
        $t->assert_false($test_name, $val_ui_map->api_mapper($api_json, $msg_ui));
        $msg_ui->reset();
        $test_name = 'the source id of the api json is the source of the value';
        $val_json[json_fields::SOURCE_ID] = sources::BFS_ID;
        $val_ui_map = new value();
        $val_ui_map->api_mapper($val_json, $msg_ui);
        $t->assert($test_name, $val_ui_map->source_id(), sources::BFS_ID);
        $msg_ui->reset();
        $test_name = 'the mapper reports a value without id';
        unset($val_json[json_fields::ID]);
        $val_ui_map = new value();
        $t->assert_false($test_name, $val_ui_map->api_mapper($val_json, $msg_ui));
        $msg_ui->reset();


        // TODO Prio 2 review


        // start the test section (ts)
        $ts = 'unit ui html value ';
        $t->header($ts);

        /*
        // prepare the frontend testing
        $phr_lst_added = new phrase_list($t->usr1);
        $phr_lst_added->add_name(words::TN_INHABITANTS);
        $phr_lst_added->add_name(words::TN_MIO);
        $phr_lst_added->add_name(words::TN_2020);
        $phr_lst_ch = clone $phr_lst_added;
        $phr_lst_ch->add_name(words::TN_CH);
        $phr_lst_added->add_name(words::TN_RENAMED);
        $val_added = new value($t->usr1);
        $val_added->load_by_grp($phr_lst_added->get_grp_id($msg));
        $val_ch = new value($t->usr1);
        $val_ch->load_by_grp($phr_lst_ch->get_grp_id($msg));


        $t->subheader($ts . 'Test the value list class (classes/value_list.php)');

        // check the database consistency for all values
        $val_lst = new value_list($t->usr1);
        $result = $val_lst->check_all();
        $target = '';
        $t->assert('value_list->check_all', $result, $target, $t::TIMEOUT_LIMIT_DB);

        // test get a single value from a value list by group and time
        // get all value for Switzerland
        $wrd = new word($t->usr1);
        $wrd->load_by_name(words::TN_CH);
        $val_lst = $wrd->val_lst();
        // build the phrase list to select the value sales for 2014
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(words::TN_CH, words::TN_INHABITANTS, words::TN_MIO, words::TN_2020));
        $wrd_time = $wrd_lst->assume_time();
        $grp = $wrd_lst->get_grp();
        $result = $grp->id();
        $target = '2116';
        $t->assert('word_list->get_grp for ' . $wrd_lst->dsp_id(), $result, $target, $t::TIMEOUT_LIMIT_DB);
        $val = $val_lst->get_by_grp($grp, $wrd_time);
        if ($val != null) {
            $result = $val->number();
        }
        $target = values::TV_CH_INHABITANTS_2020_IN_MIO;
        $t->assert('value_list->get_by_grp for ' . $wrd_lst->dsp_id(), $result, $target, $t::TIMEOUT_LIMIT_DB);

        // ... get all times of the Switzerland values
        $time_lst = $val_lst->time_list();
        $wrd_2014 = new word($t->usr1);
        $wrd_2014->load_by_name(words::TN_2014);
        if ($time_lst->does_contain($wrd_2014)) {
            $result = true;
        } else {
            $result = false;
        }
        $t->assert('value_list->time_lst is ' . $time_lst->dsp_name() . ', which includes ' . $wrd_2014->name(), $result, true, $t::TIMEOUT_LIMIT_DB);

        // ... and filter by times
        $time_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(words::TN_2019, words::TN_2021));
        $used_value_lst = $val_lst->filter_by_time($time_lst);
        $used_time_lst = $used_value_lst->time_list();
        if ($time_lst->does_contain($wrd_2014)) {
            $result = true;
        } else {
            $result = false;
        }
        $t->assert('value_list->time_lst is ' . $used_time_lst->dsp_name() . ', which does not include ' . $wrd_2014->name(), $result, true);

        // ... but not 2020
        $wrd_2020 = new word($t->usr1);
        $wrd_2020->load_by_name(words::TN_2020);
        if ($time_lst->does_contain($wrd_2020)) {
            $result = true;
        } else {
            $result = false;
        }
        $t->assert('value_list->filter_by_phrase_lst is ' . $used_time_lst->dsp_name() . ', but includes ' . $wrd_2020->name(), $result, true);

        // ... and filter by phrases
        $sector_lst = new word_list($t->usr1);
        $sector_lst->load_by_names(array('Low Voltage Products', 'Power Products'));
        $phr_lst = $sector_lst->phrase_lst();
        $used_value_lst = $val_lst->filter_by_phrase_lst($phr_lst);
        $used_phr_lst = $used_value_lst->phr_lst();
        $wrd_auto = new word($t->usr1);
        $wrd_auto->load_by_name('Discrete Automation and Motion');
        if ($used_phr_lst->does_contain($wrd_auto)) {
            $result = true;
        } else {
            $result = false;
        }
        $t->assert('value_list->filter_by_phrase_lst is ' . $used_phr_lst->dsp_name() . ', which does not include ' . $wrd_auto->name(), $result, true);

        // ... but not 2016
        $wrd_power = new word($t->usr1);
        $wrd_power->load_by_name('Power Products');
        if ($used_phr_lst->does_contain($wrd_power)) {
            $result = true;
        } else {
            $result = false;
        }
        $t->assert('value_list->filter_by_phrase_lst is ' . $used_phr_lst->dsp_name() . ', but includes ' . $wrd_power->name(), $result, true);


        $t->subheader($ts . 'Test the value list display class (classes/value_list_display.php)');

        // test the value table
        $wrd = new word($t->usr1);
        $wrd->load_by_name('Nestlé');
        $wrd_col = new word($t->usr1);
        $wrd_col->load_by_name(words::TN_CASH_FLOW);
        $val_lst = new value_list_dsp();
        // TODO Prio 2 review
        //$val_lst->set_phr($wrd->phrase());
        $result = $val_lst->dsp_table($wrd_col, [url_var::MASK => views::PHRASE_ID, url_var::ID => $wrd->id()], $msg_ui);
        $target = values::TV_NESN_SALES_2016_FORMATTED;
        $t->dsp_contains(', value_list_dsp->dsp_table for "' . $wrd->name() . '" (' . $result . ') contains ' . $target, $target, $result, $t::TIMEOUT_LIMIT_PAGE_LONG);
        //$result = $val_lst->dsp_table($wrd_col, $wrd->id);
        //$target = zuv_table ($wrd->id, $wrd_col->id, $t->usr1->id());
        //$t->assert('value_list_dsp->dsp_table for "'.$wrd->name.'"', $result, $target, $t::TIMEOUT_LIMIT_DB);
        */

    }

}