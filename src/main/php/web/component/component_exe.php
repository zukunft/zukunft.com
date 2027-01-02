<?php

/*

    web/component/component_exe.php - call the functions to execute a view component
    -------------------------------

    to create the HTML code to display a component

    The main sections of this object are
    - object vars:       the variables of this word object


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

namespace Zukunft\ZukunftCom\main\php\web\component;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::COMPONENT . 'component.php';
include_once html_paths::EXECUTE . 'system_form.php';
include_once html_paths::EXECUTE . 'system_page.php';
include_once html_paths::EXECUTE . 'ui_base.php';
include_once html_paths::EXECUTE . 'ui_foaf.php';
include_once html_paths::EXECUTE . 'ui_log.php';
include_once html_paths::EXECUTE . 'ui_preview.php';
include_once html_paths::EXECUTE . 'ui_rank.php';
include_once html_paths::EXECUTE . 'ui_select.php';
include_once html_paths::EXECUTE . 'ui_im_export.php';
include_once html_paths::EXECUTE . 'ui_link.php';
include_once html_paths::EXECUTE . 'ui_list.php';
include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::LOG . 'change_log_list.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::SANDBOX . 'combine_named.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::SANDBOX . 'sandbox_list.php';
include_once html_paths::SYSTEM . 'sys_log_list.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::TYPES . 'type_object.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VALUE . 'value_list.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED_CONST . 'def.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'component_types.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';

use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_page;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_base;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_foaf;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_log;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_preview;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_rank;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_select;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_im_export;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_link;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\sandbox\combine_named;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_list;
use Zukunft\ZukunftCom\main\php\web\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;

class component_exe extends component
{

    /*
     * load
     */

    /**
     * fill the request cache with the data that this component shows, before the html of the
     * page is created, so that the creation of the html needs no backend call
     *
     * @param data_object $dto the request cache to fill
     * @param user_message $msg to report a problem of an api message to the user
     * @return void
     */
    function add_page_cache(data_object $dto, user_message $msg): void
    {
        // an offline cache e.g. of a unit test is filled upfront and has no api to ask
        if ($dto->online and $this->type_code_id($dto->typ_lst_cache, $msg) == component_types::CALC_SHEET) {
            new ui_list()->add_start_page_data($dto, $msg);
        }
    }


    /*
     * display
     */

    /**
     * create the html code of this component filled with the data from the given database object ($dbo)
     * TODO Prio 2 the html form field name should always be an url var name
     * TODO Prio 2 use the style id of the component instead of having a function parameter
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the word, triple, formula or ... object that should be shown to the user
     * @param user_message $msg to collect the messages for the user
     * @param string $form_name the name of the view which is also used for the html form name
     * @param int $msk_id the database id of the calling view
     * @param data_object|null $cfg the context used to create the view
     * @param string $pattern the selection pattern to filter a selection
     * @param bool $test_mode true to create a reproducible result e.g. by using just one phrase
     * @param array $url_arr the url parameters of the page that shows the component, so that
     *                         the links can return to the page and the "... more" tail can call
     *                         the same page with the next list size
     * @return string the html code of all view components
     */
    function dsp_entries(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        string                                                $form_name = '',
        int                                                   $msk_id = 0,
        ?data_object                                          $cfg = null,
        ?int                                                  $style_id = null,
        string                                                $pattern = '',
        bool                                                  $test_mode = false,
        array                                                 $url_arr = [],
        int|string                                            $test_form_unique_id = ''
    ): string
    {
        global $mtr;
        global $ui_sys;

        if ($dbo == null) {
            // the $dbo check and the message creation has already been done in the view level
            $this->log_debug($this->dsp_id());
        } else {
            $this->log_debug($dbo->dsp_id() . ' with the view ' . $this->dsp_id());
        }

        $result = '';

        // the given data of the admin dashboard columns and the views of the process catch, which are empty without a context
        $adm_dto = $cfg ?? new data_object();

        $form = new system_form();
        $page = new system_page();
        $base = new ui_base();
        $select = new ui_select();
        $link = new ui_link();
        $list = new ui_list();
        $foaf = new ui_foaf();
        $rank = new ui_rank();
        $port = new ui_im_export();
        $preview = new ui_preview();
        $log = new ui_log();

        // list of all possible view components
        $typ_lst = $cfg?->typ_lst_cache;
        $tc_id = $this->type_code_id($typ_lst, $msg);
        // get the style code id from the component
        $style = $this->style_code_id($typ_lst);
        // a component styled "all rows" shows every row of its list, e.g. the result chain of a
        // use case page, unless the url of the page names a list size (docs/llm/frontend.md)
        if ($style == view_styles::ALL_ROWS and !array_key_exists(url_var::DISPLAY_LIST_SIZE, $url_arr)) {
            $url_arr[url_var::DISPLAY_LIST_SIZE] = value_list::LIMIT_ALL;
        }

        // get the html code from the component
        $result .= match ($tc_id) {

            // start page - components used for the start page
            component_types::PHRASE_NAME => $base->phrase_name($dbo),
            // TODO Prio 2 use a changeable spreadsheet for the start view; until it exists this
            // component shows the values of the global problems as a table built from the data,
            // with the explanation of the config in the language of the page below its title
            //component_type::CALC_SHEET => $this->calc_sheet(),
            component_types::CALC_SHEET => $list->start_list($cfg, $msg, $url_arr,
                $list->start_intro($list->start_intro_text($ui_sys?->cfg, $msg->lan,
                    $ui_sys?->typ_lst_cache?->lan?->code_ids() ?? []))),

            // system form - components that can only be used for internal system forms
            // general form fields
            component_types::FORM_TITLE => $form->form_tile($form_name, $this->ui_msg_code_id, $dbo),
            component_types::TITLE_NAMED_EDIT => $form->title_named($dbo, $msg, def::LIMIT_RELATED_PER_VERB, $url_arr, $this->ui_msg_code_id),
            component_types::TITLE_TRIPLE_EDIT => $form->title_triple($dbo, $msg, def::LIMIT_RELATED_PER_VERB, $url_arr),
            component_types::TITLE_LINK_EDIT => $form->title_link($dbo, $msg, def::LIMIT_RELATED_PER_VERB, $url_arr),
            component_types::PHRASE_TITLE => $form->title_phrase($dbo, $msg, def::LIMIT_RELATED_PER_VERB, $url_arr),
            component_types::TITLE_FORMULA_EDIT => $form->title_formula($dbo, $msg, def::LIMIT_RELATED_PER_VERB, $url_arr),
            component_types::TITLE_VALUE_EDIT => $form->title_value($dbo, $msg, def::LIMIT_RELATED_PER_VERB, $url_arr),
            component_types::FORM_FIELD_NAME => $form->form_name($dbo, $style),
            component_types::FORM_FIELD_DESCRIPTION => $form->form_description($dbo),
            component_types::FORM_FIELD_CODE_ID => $form->form_field_code_id($dbo),
            component_types::FORM_FIELD_UI_MSG => $form->form_field_ui_msg($dbo),

            // select object fields
            component_types::FORM_SELECT_PHRASE => $form->form_phrase($dbo, $form_name, $msg, $this->code_id, $this->phrase_list_or_fallback($cfg, $msg), $test_mode),
            component_types::FORM_SELECT_PHRASES => $form->form_phrases($dbo, $form_name, $this->code_id, $this->phrase_list_or_fallback($cfg, $msg), $test_mode),
            component_types::FORM_SELECT_VERB => $form->form_verb($dbo, $form_name, $msg, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_VERBS => $form->form_verbs($dbo, $form_name, $msg, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_SOURCE => $form->form_source($dbo, $form_name, $msg, $cfg->source_list(), $pattern, $test_mode),
            component_types::FORM_SELECT_SOURCES => $form->form_sources($dbo, $form_name, $msg, $cfg->source_list(), $test_mode),
            component_types::FORM_SELECT_REF => $form->form_ref($dbo, $form_name, $msg, $cfg->ref_list(), $pattern),
            component_types::FORM_SELECT_REFS => $form->form_refs($dbo, $form_name, $msg, $cfg->ref_list()),
            component_types::FORM_REF_ROWS => $form->form_ref_rows($dbo, $form_name, $msg, $cfg, $url_arr, $test_mode),
            component_types::FORM_TRIPLE_ROWS => $form->form_triple_rows($dbo, $form_name, $cfg, $url_arr),
            component_types::FORM_SELECT_VALUE => $form->form_value($dbo, $form_name, $cfg->value_list()),
            component_types::FORM_SELECT_VALUES => $form->form_values($dbo, $form_name, $cfg->value_list()),
            component_types::FORM_SELECT_FORMULA => $form->form_formula($dbo, $form_name, $cfg->formula_list()),
            component_types::FORM_SELECT_FORMULAS => $form->form_formulas($dbo, $form_name, $cfg->formula_list()),
            component_types::FORM_SELECT_TERM => $form->form_term($dbo, $form_name, $this->code_id, $this->phrase_list_or_fallback($cfg, $msg), $test_mode),
            component_types::FORM_SELECT_TERMS => $form->form_terms($dbo, $form_name, $this->code_id, $this->phrase_list_or_fallback($cfg, $msg), $test_mode),
            component_types::FORM_SELECT_RESULT => $form->form_result($dbo, $form_name, $cfg->result_list()),
            component_types::FORM_SELECT_RESULTS => $form->form_results($dbo, $form_name, $cfg->result_list()),
            component_types::FORM_SELECT_VIEW => $form->form_view($dbo, $form_name, $msg, $select->view_list_for($dbo, $msg, $cfg)),
            component_types::FORM_SELECT_VIEWS => $form->form_views($dbo, $form_name, $msg, $select->view_list_for($dbo, $msg, $cfg)),
            component_types::FORM_SELECT_PARENT_VIEW => $form->form_parent_view($dbo, $form_name, $msg, $select->view_list_for($dbo, $msg, $cfg)),
            component_types::FORM_SELECT_CHILD_VIEW => $form->form_child_view($dbo, $form_name, $msg, $select->view_list_for($dbo, $msg, $cfg)),
            component_types::FORM_SELECT_COMPONENT => $form->form_component($dbo, $form_name, $msg, '', 1, $cfg->component_list()),
            component_types::FORM_SELECT_COMPONENTS => $form->form_components($dbo, $form_name, $msg, '', 1, $cfg->component_list()),

            // select access and protection
            component_types::FORM_SHARE_TYPE => $form->form_share_type($dbo, $form_name, $cfg->typ_lst_cache),
            component_types::FORM_PROTECTION_TYPE => $form->form_protection_type($dbo, $form_name, $cfg->typ_lst_cache),

            // select object types
            component_types::FORM_SELECT_PHRASE_TYPE => $form->form_phrase_type($dbo, $form_name, $msg, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_SOURCE_TYPE => $form->form_source_type($dbo, $form_name, $msg, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_REF_TYPE => $form->form_ref_type($dbo, $form_name, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_VALUE_TYPE => $form->form_value_type($dbo, $form_name, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_FORMULA_TYPE => $form->form_formula_type($dbo, $form_name, $msg, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_VIEW_TYPE => $form->form_view_type($dbo, $form_name, $msg, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_VIEW_STYLE => $form->form_view_style($dbo, $form_name, $msg, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_COMPONENT_TYPE => $form->form_component_type($dbo, $form_name, $msg, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_COMPONENT_STYLE => $form->form_component_style($dbo, $form_name, $msg, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_VIEW_RELATION_TYPE => $form->form_view_relation_type($dbo, $form_name, $cfg->typ_lst_cache),
            component_types::FORM_FIELD_VIEW_RELATION_START_POS => $form->form_view_relation_pos($dbo, $form_name, $cfg->typ_lst_cache),

            // select link types and priority
            component_types::FORM_SELECT_FORMULA_LINK_TYPE => $form->form_formula_link_type($dbo, $form_name, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_FORMULA_LINK_PRIORITY => $form->form_field_formula_link_priority($dbo),
            component_types::FORM_SELECT_VIEW_LINK_TYPE => $form->form_view_link_type($dbo, $form_name, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_VIEW_LINK_PRIORITY => $form->form_field_view_link_priority($dbo),
            component_types::FORM_SELECT_COMPONENT_LINK_TYPE => $form->form_component_link_type($dbo, $form_name, $cfg->typ_lst_cache),
            component_types::FORM_SELECT_COMPONENT_POS_TYPE => $form->form_component_pos_type($dbo, $form_name, $cfg->typ_lst_cache),
            component_types::FORM_FIELD_COMPONENT_LINK_ORDER_NUMBER => $form->form_field_component_link_order_number($dbo),

            // other select fields
            component_types::FORM_SELECT_VIEW_DEFAULT => $form->form_view_default($dbo, $form_name, $msg, $select->view_list_for($dbo, $msg, $cfg)),
            component_types::FORM_SELECT_FILE => $port->select_file($dbo, $form_name, $cfg),
            component_types::FORM_SELECT_FORMAT_EXPORT => $port->select_export_format($form_name, $url_arr),

            // verb only fields
            component_types::FORM_FIELD_PLURAL => $form->form_field_plural($dbo, $style),
            component_types::FORM_FIELD_REVERSE => $form->form_field_reverse($dbo, $style),
            component_types::FORM_FIELD_PLURAL_REVERSE => $form->form_field_plural_reverse($dbo, $style),
            component_types::FORM_FIELD_NAME_IN_FORMULAS => $form->form_field_name_in_formulas($dbo, $style),

            // ref only fields
            component_types::SYSTEM_SHOW_REF_TYPE => $form->show_ref_type($dbo),
            component_types::SYSTEM_SHOW_REF_KEY => $form->show_ref_key($dbo),
            component_types::SYSTEM_SHOW_REF_SOURCE => $form->show_ref_source($dbo),
            component_types::SYSTEM_SHOW_REF_URL => $form->show_ref_url($dbo),
            component_types::SHOW_REF_PHRASE => $form->show_ref_phrase($dbo),
            component_types::FORM_FIELD_EXTERNAL_KEY => $form->form_field_ref_key($dbo, $style),

            // triple only fields
            component_types::FORM_FIELD_WEIGHT => $form->form_field_weight($dbo),

            // value only fields
            component_types::FORM_FIELD_VALUE => $form->form_num_value($dbo, $style, $msg),
            component_types::FORM_FIELD_GROUP => $form->form_field_group_name($dbo),
            component_types::FORM_FIELD_GROUP_OR_PHRASES => $form->form_field_group_or_phrases($dbo, $style),
            // the cancel button is part of the phrase form, because it shares the right aligned row with the add button
            component_types::FORM_PHRASE_STEPS => $select->phrase_steps($form_name, $url_arr,
                $form->button_cancel($msk_id, $dbo, $url_arr), $msg, $cfg, $test_mode),
            component_types::FORM_VALUE_ADD_SIMPLE => $select->value_add_simple($form_name, $url_arr,
                $form->button_cancel($msk_id, $dbo, $url_arr), $msg, $cfg, $test_mode),
            component_types::FORM_PHRASE_VALUE_LINE => $select->phrase_value_line($form_name, $url_arr, $msg, $cfg, $test_mode),
            component_types::FORM_VALUE_OVERWRITE => $form->form_value_overwrite($dbo, $style),
            component_types::SYSTEM_BODY_NOT_YET_AVAILABLE => $page->not_yet_available(),
            component_types::SYSTEM_BODY_USER_JOBS => $page->user_jobs($msg, $msk_id, $test_mode),
            component_types::SYSTEM_BODY_ALL_JOBS => $page->all_jobs($msg, $msk_id, $test_mode),
            component_types::SYSTEM_BODY_CONFIG_TREE => $page->config_tree($msg, $url_arr, $test_mode),
            component_types::SYSTEM_BODY_IMPORT_PREVIEW => $page->import_preview($msg, $url_arr, $test_mode),
            component_types::FORM_WIKIDATA_ID => $page->wikidata_key_form(),
            component_types::FORM_WORD_ADD_SIMPLE => $form->form_word_add_simple($style),
            component_types::FORM_TRIPLE_ADD_SIMPLE => $form->form_triple_add_simple($style),

            // result only fields
            component_types::FORM_FIELD_SOURCE_GROUP => $form->form_field_source_group_name($dbo),
            component_types::FORM_FIELD_SOURCE_GROUP_OR_PHRASES => $form->form_field_source_group_or_phrases($dbo),

            // formulas only fields
            component_types::FORM_FIELD_FORMULA_EXPRESSION => $form->form_formula_expression($dbo, $form_name),
            component_types::FORM_FIELD_FORMULA_LATEX => $form->form_formula_latex($dbo, $form_name),
            component_types::FORM_FIELD_FORMULA_ALL_VAR_NEEDED => $form->form_formula_all_fields($dbo, $form_name),

            // for export
            component_types::FORM_FIELD_SELECTION_NAME => $form->form_field_selection_name($dbo),
            component_types::FORM_FIELD_SELECTION_DESCRIPTION => $form->form_field_selection_description($dbo),
            component_types::FORM_FIELD_SELECTION_TEXT => $form->form_field_selection_text($dbo),

            // for external links
            component_types::FORM_FIELD_URL => $form->form_field_url($dbo, $style),
            component_types::FORM_FIELD_DOI => $form->form_field_doi($dbo, $style),

            // preview of the changes if confirmed
            component_types::FORM_PREVIEW => $page->preview(
                $dbo, $msg, $this->ui_msg_code_id, $form_name, $msk_id, $cfg, $test_mode, $url_arr),

            // hidden - only used for formatting without functional behaviour
            component_types::FORM_HIDDEN_BACK => $form->form_back($msk_id, $dbo->id(), $url_arr),
            component_types::FORM_HIDDEN_STEP => $form->form_confirm($msk_id),

            // admin - components that only admin user can use
            component_types::ADMIN_FORM_FIELD_USER_NAME => $form->admin_form_username($dbo),
            component_types::ADMIN_FORM_FIELD_USER_EMAIL => $form->admin_form_user_email($dbo),
            component_types::ADMIN_FORM_FIELD_USER_PASSWORD => $form->admin_form_user_password($dbo),
            component_types::ADMIN_FORM_FIELD_USER_USES_SANDBOX => $form->admin_form_user_uses_sandbox($dbo),
            component_types::ADMIN_FORM_FIELD_LANGUAGE_SYMBOL => $form->admin_form_language_symbol($dbo),
            component_types::FIELD_LANGUAGE_SYMBOL => $form->show_language_symbol($dbo),
            component_types::SYSTEM_ADMIN_SUBTITLE => $page->admin_subtitle($msg, $adm_dto->snap_time),
            component_types::SYSTEM_ADMIN_URL_DELAY => $page->admin_url_delay($msg, $test_mode, $adm_dto->adm_sys_tim_lst),
            component_types::SYSTEM_ADMIN_LOGIN_FAILS => $page->admin_login_fails($msg, $test_mode, $adm_dto->adm_sys_log),
            component_types::SYSTEM_ADMIN_ERRORS_UNASSIGNED => $page->admin_errors_unassigned($msg, $test_mode, $adm_dto->adm_sys_log),
            component_types::SYSTEM_ADMIN_ERRORS_DELAYED_FIX => $page->admin_errors_delayed_fix($msg, $test_mode, $adm_dto->adm_sys_log),
            component_types::SYSTEM_ADMIN_JOBS_DELAYED => $page->admin_jobs_delayed($msg, $test_mode, $adm_dto->adm_job_lst, $adm_dto->snap_time),
            component_types::SYSTEM_ADMIN_USER_LOAD => $page->admin_user_load($msg, $test_mode, $adm_dto->adm_usr_log_sum_lst),
            // the list of all languages of the view "Language selection", each linked to its start page
            component_types::SELECT_LIST => $cfg->typ_lst_cache->lan->start_page_links(),
            component_types::EXPRESSION => $base->expression($dbo),
            component_types::EXPRESSION_LATEX_LINK => $base->expression_latex_link($dbo),
            component_types::EXPRESSION_LATEX_LINK_FORM => $base->expression_latex_link_form($dbo),
            component_types::EXPRESSION_LINK => $base->expression_link($dbo),

            // buttons
            component_types::FORM_BUTTON_CANCEL => $form->button_cancel($msk_id, $dbo, $url_arr),
            component_types::FORM_BUTTON_SAVE => $form->button_save(),
            component_types::FORM_BUTTON_CONFIRM => $form->button_confirm(),
            component_types::FORM_BUTTON_DEL => $form->button_del(),
            component_types::FORM_BUTTON_IMPORT => $form->button_import(),
            component_types::FORM_BUTTON_EXPORT => $form->button_export($msk_id),

            // simple close the form section
            component_types::FORM_END => $form->form_end(),

            // show changes due to a pending user change
            component_types::SYSTEM_SHOW_RESULT_DIFF => $list->result_changes($dbo),

            component_types::SYSTEM_PASTE_TABLE_CONTEXT => $preview->paste_table(),
            component_types::SYSTEM_PASTE_TABLE_BODY => $preview->table_body(),
            component_types::SYSTEM_SELECTION_TEXT => $preview->selection_text(),
            component_types::SYSTEM_TITLE_OBJECT_NAMED => $preview->popup_title(
                $form_name, $this->ui_msg_code_id, $dbo, $url_arr, $msg, $test_mode),
            component_types::FORM_CLASS => $preview->popup_class($dbo),
            component_types::FORM_CHANGES => $preview->popup_changes($msg, $url_arr, $dbo, $test_mode),
            component_types::FORM_IMPACT => $preview->popup_impact($url_arr),
            component_types::SYSTEM_SHOW_VIEW_DIFF => $preview->view_diff(),

            // fixed system pages - usage only allowed for fixed internal system pages
            component_types::SYSTEM_TITLE => $page->system_tile($this->ui_msg_code_id, $url_arr),
            component_types::SYSTEM_TITLE_WITH_OBJECT_NAME => $page->title_with_object_name($this->ui_msg_code_id, $dbo),
            component_types::SYSTEM_TITLE_FOR_PHRASE => $page->title_for_phrase($this->ui_msg_code_id, $dbo),
            component_types::SYSTEM_TEXT_EXPLAIN => $page->text_explain($this->ui_msg_code_id),
            component_types::PROCESS_CATCH_FIELDS => $page->process_catch_fields(
                $this->name(), $this->code_id, $url_arr, $dbo, $cfg, $form_name, $msg),
            // the process catch tabs and buttons link by the code id of the page that shows them
            component_types::PROCESS_CATCH_TAB => $page->process_catch_tab($this->code_id, $adm_dto->view_code_id($msk_id), $dbo, $url_arr),
            component_types::PROCESS_CATCH_BUTTON_NEXT => $page->process_catch_button_next($adm_dto->view_code_id($msk_id), $dbo),
            component_types::PROCESS_CATCH_BUTTON_BACK => $page->process_catch_button_back($adm_dto->view_code_id($msk_id), $dbo),
            // a user view e.g. of a use case has no code id, so its id names the page to show again
            component_types::PROCESS_CATCH_BUTTON_REFRESH => $page->process_catch_button_refresh(
                $this->ui_msg_code_id ?? msg_id::PROCESS_CATCH_BUTTON_REFRESH, $form_name,
                $adm_dto->view_code_id($msk_id) ?: $msk_id, $dbo, $url_arr),
            component_types::GEOLOCATOR => $page->geolocator($this->ui_msg_code_id ?? msg_id::GEOLOCATOR_LABEL, $form_name, $url_arr),
            // use case page - the title, the sections, the notes, the inputs and the sources of a page like the PV lifetime balance
            component_types::VIEW_TITLE => $page->view_title($msk_id, $cfg),
            component_types::NAME_SUB_TITLE => $this->name_sub_title(),
            component_types::DESCRIPTION_TEXT => $this->description_text(),
            component_types::DETAILS_START => $this->details_start(),
            component_types::DETAILS_END => $this->details_end(),
            component_types::VALUE_INPUT_FIELDS => $list->value_input_fields($dbo, $msg, $cfg),
            component_types::SOURCES_USED => $list->sources_used($dbo, $msg, $cfg),
            component_types::ASSUMPTION_FIELDS => $list->assumption_fields($dbo, $msg, $cfg, $form_name, $url_arr),
            component_types::FORMULA_NOTES => $list->formula_notes($dbo, $msg, $cfg),
            // calculator page - the parts are selected by the calculator triples of the page phrase
            component_types::CALCULATOR_TITLE => $page->calculator_title($dbo, $msg, $cfg),
            component_types::CALCULATOR_INPUT => $page->calculator_input(
                $dbo, $msg, $cfg, $form_name, $adm_dto->view_code_id($msk_id) ?: $msk_id, $url_arr),
            // the page of the server fills the cells of the sensitivity, because its script calculator.js does not
            component_types::CALCULATION_RESULT => $page->calculation_result($dbo, $msg, $cfg, true, $form_name),
            component_types::CALCULATOR_EDITOR => $page->calculator_editor(
                $dbo, $msg, $cfg, $url_arr, $adm_dto->view_code_id($msk_id) == views::SIMPLE_CALCULATOR_EDITOR),
            component_types::FORMULA_EDITOR => $page->formula_editor($dbo, $msg, $cfg),
            component_types::FORMULA_SELECTOR => $page->formula_editor_selector($dbo, $msg),
            component_types::FORMULA_RESULT_COMPARE => $page->formula_result_compare($dbo, $msg),
            // simple calculator page - the same with only the items that have a calculator simple triple
            component_types::SIMPLE_CALCULATOR_TITLE => $page->simple_calculator_title($dbo, $msg, $cfg),
            component_types::SIMPLE_CALCULATOR_INPUT => $page->simple_calculator_input($dbo, $msg, $cfg, $url_arr),
            component_types::SIMPLE_CALCULATION_RESULT => $page->simple_calculation_result($dbo, $msg, $cfg, $url_arr),
            // the versions of the view are offered by the edit menu of the navbar (sandbox::menu_views_ui)
            component_types::RELATED_SYSTEM_VIEW_SELECTOR => '',
            component_types::SYSTEM_BODY_ABOUT => $page->about_body(),
            component_types::SYSTEM_BODY_SETUP => $page->setup_body(),
            component_types::SYSTEM_BODY_SIGNUP => $page->signup_body($url_arr),
            component_types::SYSTEM_BODY_LOGIN => $page->login_body($url_arr),
            component_types::SYSTEM_BODY_LOGIN_ACTIVATE => $page->activate_body($url_arr),
            component_types::SYSTEM_BODY_LOGIN_RESET => $page->reset_body($url_arr),
            component_types::SYSTEM_BODY_LOGOUT => $page->logout_body($url_arr),
            component_types::SYSTEM_BODY_SEARCH => $page->body_search($msg, $url_arr),
            component_types::SYSTEM_BODY_SEARCH_FULL => $page->body_search_full(),
            component_types::SYSTEM_BODY_VALUE_DETAIL => $page->value_details($dbo, $msg, $cfg, $test_mode, $url_arr),
            component_types::SYSTEM_BODY_RESULT_EXPLAIN => $page->result_explain(),
            component_types::SYSTEM_BODY_FORMULA_TEST => $page->formula_test(),
            component_types::SYSTEM_BODY_SANDBOX => $page->sandbox($msg, $this->change_log_or_fallback($cfg), $test_mode, $url_arr),
            component_types::SYSTEM_BODY_UNDO => $page->undo(),
            component_types::SYSTEM_BODY_USER_SETTINGS => $page->user_setting(),
            component_types::SYSTEM_BODY_PROCESS => $page->process(),
            component_types::SYSTEM_BODY_PROCESS_LIST => $page->process_list(),
            component_types::SYSTEM_BODY_PROCESS_PROGRESS => $page->process_progress(),
            component_types::SYSTEM_BODY_ERROR_LOG => $page->error_log(),
            component_types::SYSTEM_BODY_ERROR_UPDATE => $page->error_update($msg),

            // internal and hidden components used for formatting
            component_types::ROW_START => $form->row_start(),
            component_types::ROW_RIGHT => $form->row_right(),
            component_types::ROW_CENTER => $form->row_center(),
            component_types::ROW_END => $form->row_end(),

            // components for user views

            // select
            component_types::SELECT_PHRASE => $select->phrase_select($dbo, $form_name, $this->phrase_list_or_fallback($cfg, $msg)),
            component_types::SELECT_VIEW => $select->view_select($dbo, $form_name, $msg, $cfg),

            // related
            component_types::SYSTEM_SUB_TITLE => $page->system_sub_tile($msg, $this->ui_msg_code_id, $dbo, $url_arr, $msk_id),
            component_types::SYSTEM_SUB_TITLE_VAR => $page->system_sub_tile_var($this->ui_msg_code_id, $dbo->usage, $this->ui_msg_code_id_vars, $this->ui_msg_value_exception, $this->ui_msg_code_id_exception),
            component_types::LIST_PARENTS_OF_WORD => $list->parents_of_word($dbo, $msg, $cfg->phrase_list()),
            component_types::LIST_CHILDREN_OF_WORD => $list->children_of_word($dbo, $msg, $cfg->phrase_list()),
            component_types::LIST_CHILD_TRIPLES => $list->child_triples($dbo, $msg, $cfg->phrase_list()),
            component_types::PHRASE_ALIASES => $list->phrase_aliases($dbo, $msg, $cfg->phrase_list()),
            component_types::PHRASE_SYMBOLS => $list->phrase_symbols($dbo, $msg, $cfg->phrase_list()),
            component_types::LIST_PHRASES_RELATED_EX_SYMBOLS => $list->phrases_related_ex_symbols($dbo, $msg, $cfg->phrase_list()),
            component_types::LIST_PHRASES_RELATED_EX_SUBTITLE => $list->phrases_related_ex_subtitle($dbo, $msg, $cfg->phrase_list(), $cfg, $test_mode, $url_arr),
            component_types::LIST_TRIPLES_OF_VERB => $list->triple_list($dbo, $msg, $cfg, $url_arr),
            component_types::LIST_VALUES_BY_TRIPLE => $list->values_by_triple($dbo, $msg, $cfg, null, $url_arr),
            component_types::LIST_VALUES_BY_SOURCE => $list->values_by_source($dbo, $msg, $cfg, null, $url_arr),
            component_types::LIST_VALUES_SIMILAR => $list->values_similar($dbo, $msg, $cfg, $style_id, $url_arr),
            component_types::LIST_RESULTS_BY_VALUE => $list->results_by_value($dbo, $msg, $cfg, $url_arr),
            component_types::LIST_VALUES_USED => $list->values_used($dbo, $msg, $style_id, $url_arr),
            component_types::LIST_FORMULAS_USED => $list->formulas_used($dbo, $msg),
            component_types::LIST_RESULTS_USED => $list->results_used($dbo, $msg, $url_arr),
            component_types::LIST_FORMULAS_OF_VERB => $list->formula_list($dbo, $msg, $cfg),
            component_types::LIST_FORMULAS_OF_PARENTS => $list->formulas_of_parents($dbo),
            component_types::LIST_PHRASES_OF_FORMULA => $list->phrases_of_formula($dbo, $msg, $cfg, $test_mode),

            // TODO Prio 1 review the components below

            // verb only -
            component_types::VERB_NAME => $base->verb_name($dbo),


            // triple only -
            component_types::TRIPLE_NAME => $base->triple_name($dbo),

            // value only -
            component_types::VALUE_NAME => $base->value_name($dbo),
            component_types::GROUP_NAME => $base->group_name($dbo),
            component_types::VALUE_NUMERIC => $base->num_value($msg, $dbo),

            // other
            component_types::FORM_TABLE_LINKED_VIEWS => $form->form_table_linked_view($dbo, $form_name, $msg, $select->view_list_for($dbo, $msg, $cfg)),


            // view only -
            component_types::SHOW_NAME => $form->show_name($dbo, $msg, $this->code_id),
            component_types::SHOW_NAME_BIG => $form->show_name_big($dbo, $msg, $this->code_id),
            component_types::SHOW_DESCRIPTION => $form->show_description($dbo),
            component_types::SHOW_PLURAL => $form->show_plural($dbo),
            component_types::SHOW_REVERSE => $form->show_reverse($dbo),
            component_types::SHOW_PLURAL_REVERSE => $form->show_plural_reverse($dbo),
            component_types::SHOW_STYLE => $form->show_style($dbo),
            component_types::SHOW_OWNER => $form->show_owner($dbo),
            component_types::VIEW_COMPONENTS => $list->view_components($dbo, $msg, $url_arr),
            component_types::VIEW_TERMS => $list->view_terms($dbo, $msg),
            component_types::SHOW_FORMULA => $form->show_formula($dbo),
            component_types::SHOW_LINKED_COMPONENT => $form->show_linked_component($dbo),
            component_types::SHOW_NAME_IN_FORMULAS => $form->show_name_in_formulas($dbo),
            component_types::SHOW_PHRASE_ROW => $form->show_row_phrase($dbo, $cfg->phrase_list()),
            component_types::SHOW_PHRASE_COL => $form->show_col_phrase($dbo, $cfg->phrase_list()),
            component_types::SHOW_PHRASE_COL_SUB => $form->show_col_sub_phrase($dbo, $cfg->phrase_list()),
            component_types::COMPONENT_VIEWS => $list->component_views($dbo, $msg),
            component_types::SHOW_LINK_TYPE => $form->show_link_type($dbo),
            component_types::SHOW_ORDER_NBR => $form->show_order_nbr($dbo),
            component_types::SHOW_WEIGHT => $form->show_weight($dbo),
            component_types::SHOW_CONDITION_FORMULA => $form->show_condition_formula($dbo),
            component_types::SHOW_SOURCE => $form->show_source($dbo, $cfg->source_list()),
            component_types::SHOW_LAST_UPDATE => $form->show_last_update($dbo),
            component_types::SHOW_IMPACT => $form->show_impact($dbo),
            component_types::SHOW_ALL_VALUES_NEEDED => $form->show_all_values_needed($dbo),
            component_types::SHOW_RESULT_VALUE => $form->show_result_value($dbo),
            component_types::SHOW_RESULT_FORMULA => $form->show_result_formula($dbo),
            component_types::SHOW_RESULT_EXPRESSION => $form->show_result_expression($dbo, $msg, $url_arr),
            component_types::SHOW_PHRASE_TYPE => $form->show_phrase_type($dbo, $msg),
            component_types::SHOW_FIELD_USAGE => $form->show_usage($dbo),
            component_types::WORD_RESULTS => $form->result($dbo),
            component_types::USED_IN_AS_TEXT => $form->used_as_text($dbo),
            component_types::USED_IN_AS_TEXT_WITH_LINK => $form->used_as_text_link($dbo),
            component_types::RANK_PHRASE => $rank->system_phrases($dbo),
            component_types::RANKING_PARAMETERS => $rank->ranking_parameters(),
            component_types::RANKING_LIST => $rank->ranking_list($msg, $dbo, $cfg),

            // name display components for admin-editable system objects
            component_types::SOURCE_NAME => $base->source_name($dbo),
            component_types::SOURCE_DOI_LINK => $form->show_source_doi($dbo),
            component_types::SOURCE_URL_LINK => $form->show_source_url($dbo),
            component_types::REFERENCE_NAME => $base->reference_name($dbo),
            component_types::LANGUAGE_NAME => $base->language_name($dbo),
            component_types::RESULTS_RELATED => $list->results_related($dbo, $msg, $cfg, $url_arr),
            component_types::PHRASES_RELATED => $list->phrases_related($msg, $this->list_phrase($dbo, $cfg, $msg, $test_mode), $cfg),
            component_types::BUTTON_REQUEST => $form->button_request($msg),
            component_types::SYSTEM_CHANGE_LOG => $log->system_change_log($dbo, $this->change_log_or_fallback($cfg), $msg, $url_arr, $test_mode),
            component_types::CHANGE_LOG_TABLE_PURE => $log->change_log_table_pure($dbo, $this->change_log_or_fallback($cfg), $msg, $test_mode),
            component_types::USER_SYSTEM_ERRORS => $log->user_system_errors($this->sys_log_or_fallback($cfg), $msg, $this->ui_msg_code_id),
            component_types::ALL_USER_OVERWRITES => $log->all_user_overwrites($dbo, $this->change_log_or_fallback($cfg), $msg, $test_mode, $this->ui_msg_code_id, $url_arr),

            // view relation only -
            component_types::SYSTEM_FIELD_PARENT_VIEW => $form->show_parent_view($dbo),
            component_types::SYSTEM_FIELD_CHILD_VIEW => $form->show_child_view($dbo),
            component_types::SHOW_FIELD_RELATION_TYPE => $form->show_link_type($dbo),
            component_types::SHOW_FIELD_START_POS => $form->show_start_pos($dbo),

            // base
            component_types::PHRASE => $this->name_tip(),
            component_types::LINK => $link->phrase_link($dbo, $form_name, $cfg->phrase_list()),

            // table
            component_types::VALUES_ALL => $base->all(),
            component_types::VALUES_RELATED => $list->values_by_word($dbo, $msg, $cfg, $style_id, $url_arr),
            component_types::VALUES_MOST_RELEVANT => $list->values_most_relevant($dbo, $msg, $cfg, $style_id, $url_arr),
            component_types::VALUES_IN_COLUMNS => $list->values_in_columns($dbo, $msg, $cfg, $url_arr),
            component_types::TABLE_WITH_RELATED_COLUMNS => $list->table_with_related_columns(
                $this->table_phrase($dbo, $cfg, $msg), $msg, $cfg, false, true, $url_arr),
            component_types::TABLE_WITH_OWN_COLUMNS => $list->table_with_related_columns(
                $this->table_phrase($dbo, $cfg, $msg), $msg, $cfg, false, true, $url_arr,
                col_ids: $this->column_ids($cfg, $msg)),
            component_types::TRIPLE_LIST => $list->triples_of_types($dbo, $this->col_phrase, $msg, $cfg, $url_arr),
            component_types::VALUE_CHART => $list->value_chart($dbo, $msg, $cfg),
            component_types::VIEW_TAB_BOX => $list->view_tab_box($dbo, $msg, $test_mode, $url_arr),
            component_types::NUMERIC_VALUE => $list->num_list(),

            // related
            component_types::LIST_REF => $list->ref_list_word($dbo, $msg, $cfg),
            component_types::LIST_VIEWS => $list->views_related($dbo, $cfg),
            component_types::LIST_RESULTS => $list->result_list($dbo, $msg, $cfg),
            component_types::LINK_LIST_WORD => $list->link_list_word($dbo, $cfg),
            component_types::FORMULAS => $list->formulas($dbo, $msg, $cfg, $test_mode, $url_arr),
            // the changeable formula list shows the same list as the formula list type;
            // TODO Prio 2 add the edit links that make the list changeable
            component_types::FORM_LIST_FORMULAS => $list->formulas($dbo, $msg, $cfg, $test_mode, $url_arr),
            // the formula results type shows the results related to the given word or term
            // like the results_related type, so the same renderer is used for both
            component_types::FORMULA_RESULTS => $list->results_related($dbo, $msg, $cfg, $url_arr),
            component_types::WORDS_DOWN => $list->child_words($dbo, $msg, $cfg->phrase_list()),
            component_types::WORDS_UP => $foaf->word_parents($dbo),

            // preview
            component_types::VIEW_AFTER_CHANGE => $preview->view_after($dbo),
            component_types::VIEW_BEFORE_CHANGE => $preview->view_before($dbo),

            // export
            component_types::JSON_EXPORT => $port->json_export(),
            component_types::XML_EXPORT => $port->xml_export(),
            component_types::CSV_EXPORT => $port->csv_export(),
            component_types::ODS_EXPORT => $port->ods_export(),

            component_types::TEXT => $this->text(),

            default => 'program code for component ' . new html_base()->esc($this->dsp_id()) . ' of component type "' . new html_base()->esc($tc_id) . '" (id ' . $this->type_id($msg) . ') missing<br>'
        };
        $this->log_debug($this->dsp_id() . ' created');

        // TODO Prio 2 review
        if (str_starts_with($result, 'program code for component')) {
            $this->log_err('program code for component ' . $this->dsp_id() . ' of component type "' . $tc_id . '" (id ' . $this->type_id($msg) . ') missing');
        }

        // a test page may stack many form parts that never share a real page; suffix this
        // part's field names/ids with the per-part counter so the stacked ids stay unique;
        // empty in production so the real url vars (name="k") are kept, one form per page
        if ($test_form_unique_id !== '') {
            $result = $this->add_test_form_unique_id($result, $test_form_unique_id);
        }

        // finally add the html style if requested
        return $result;
    }

    /**
     * suffix the name / id / for / list attributes of one rendered form part so several
     * parts stacked on one test page keep unique html ids (the for/list references move
     * with their id); used only by the multi-form test pages, never in production
     * @param string $html the rendered form part
     * @param int|string $test_form_unique_id the per-part counter from the test page
     * @return string the form part with disambiguated field identifiers
     */
    private function add_test_form_unique_id(string $html, int|string $test_form_unique_id): string
    {
        $suffix = '_' . $test_form_unique_id;
        return preg_replace('/(\s(?:name|id|for|list)=")([^"]+)(")/', '${1}${2}' . $suffix . '${3}', $html);
    }

    /**
     * the phrase whose values a table component shows: the row phrase of the component, e.g. the
     * consumption mix for the monthly mix table of a use case page, else the phrase of the page;
     * the row phrase comes from the request cache or is loaded with its values
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the object of the page
     * @param data_object|null $cfg the request cache of the page with the phrases
     * @param user_message $msg to report a problem of the load
     * @return db_object|type_object|combine_named|sandbox_list|null the phrase of the table
     */
    private function table_phrase(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        ?data_object                                          $cfg,
        user_message                                          $msg
    ): db_object|type_object|combine_named|sandbox_list|null
    {
        return $this->layout_phrase($this->row_phrase, $cfg, $msg) ?? $dbo;
    }

    /**
     * the phrase whose related phrases a list component shows: the row phrase of the component, e.g.
     * "solution" for the problem solutions of the global problem view, else the phrase of the page;
     * a test renders without a backend, so it takes the row phrase from the request cache only
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the object of the page
     * @param data_object|null $cfg the request cache of the page with the phrases
     * @param user_message $msg to report a problem of the load
     * @param bool $test_mode true to use the request cache only without a backend call
     * @return db_object|type_object|combine_named|sandbox_list|null the phrase of the list, null if the row phrase is missing
     */
    private function list_phrase(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        ?data_object                                          $cfg,
        user_message                                          $msg,
        bool                                                  $test_mode
    ): db_object|type_object|combine_named|sandbox_list|null
    {
        $result = $dbo;
        if ($this->row_phrase != null and $this->row_phrase != 0) {
            $result = null;
            if (!$test_mode or $cfg?->phr_lst->has_id($this->row_phrase)) {
                $result = $this->layout_phrase($this->row_phrase, $cfg, $msg);
            }
        }
        return $result;
    }

    /**
     * the phrase ids of the column phrases of a table component, e.g. of lifetime and annual for the
     * main results of a use case page, so that the table has its own columns instead of the system
     * column tiers that are shared by all tables, e.g. of the start page; ids, because the table
     * joins the phrases of the numbers by id (see value_list::table_by_related_columns)
     *
     * @param data_object|null $cfg the request cache of the page with the phrases
     * @param user_message $msg to report a problem of the load
     * @return array the phrase ids of the column phrases, the main column first
     */
    private function column_ids(?data_object $cfg, user_message $msg): array
    {
        $ids = [];
        foreach ([$this->col_phrase, $this->col_sub_phrase] as $id) {
            $phr = $this->layout_phrase($id, $cfg, $msg);
            if ($phr != null) {
                $ids[] = $phr->phrase()->id();
            }
        }
        return $ids;
    }

    /**
     * a layout phrase of the component, e.g. the row or a column phrase, from the request cache
     * or loaded with its values
     *
     * @param int|null $id the phrase id of the layout phrase
     * @param data_object|null $cfg the request cache of the page with the phrases
     * @param user_message $msg to report a problem of the load
     * @return word|triple|null the phrase or null if the component has no such phrase
     */
    private function layout_phrase(?int $id, ?data_object $cfg, user_message $msg): word|triple|null
    {
        $result = null;
        if ($id != null and $id != 0) {
            if ($cfg?->phr_lst->has_id($id)) {
                $result = $cfg->phr_lst->get($id)->obj();
            } elseif ($cfg?->online) {
                // a triple is a phrase with a negative id, but its own id in the api
                $result = $id < 0 ? new triple() : new word();
                $result->load_by_id_with_related(abs($id), $msg);
            }
        }
        return $result;
    }

    /**
     * @return phrase_list the request phrase list or the fallback list if the request cache has none
     */
    private function phrase_list_or_fallback(?data_object $cfg, user_message $msg): phrase_list
    {
        if ($cfg != null and $cfg->has_phrases()) {
            $result = $cfg->phrase_list();
        } else {
            $result = new phrase_list();
            $result->load_fallback($msg);
        }
        return $result;
    }

    /**
     * @return change_log_list the request change log or the fallback list if the request cache has none
     */
    private function change_log_or_fallback(?data_object $cfg): change_log_list
    {
        if ($cfg != null and $cfg->has_changes()) {
            $result = $cfg->change_log();
        } else {
            $result = new change_log_list();
            $result->load_fallback();
        }
        return $result;
    }

    /**
     * @return sys_log_list the request system log or an empty list if the request cache has none
     */
    private function sys_log_or_fallback(?data_object $cfg): sys_log_list
    {
        if ($cfg != null and $cfg->has_sys_log()) {
            $result = $cfg->sys_log_list();
        } else {
            $result = new sys_log_list();
        }
        return $result;
    }

}
