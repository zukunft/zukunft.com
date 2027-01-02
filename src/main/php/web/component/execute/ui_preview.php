<?php

/*

    web/component/execute/ui_preview.php - the html user interface components to preview object changes
    ------------------------------------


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

namespace Zukunft\ZukunftCom\main\php\web\component\execute;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::CONST . 'icons.php';
include_once html_paths::EXECUTE . 'ui_base.php';
include_once html_paths::FORMULA . 'formula.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::REF . 'source.php';
include_once html_paths::SANDBOX . 'combine_named.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::SANDBOX . 'sandbox.php';
include_once html_paths::SANDBOX . 'sandbox_link.php';
include_once html_paths::SANDBOX . 'sandbox_list.php';
include_once html_paths::SANDBOX . 'sandbox_value.php';
include_once html_paths::TYPES . 'type_object.php';
include_once html_paths::USER . 'user.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VIEW . 'view.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'word.php';
// after the triple, which loads the reference classes in the order they need
include_once html_paths::REF . 'ref.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_CONST_FIELDS . 'fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'formula_fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'ref_fields.php';
include_once html_paths::SHARED_CONST_FIELDS . 'source_fields.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'library.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\ref\ref;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\sandbox\combine_named;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class ui_preview extends ui_base
{

    /**
     * show a preview of a view if the changes are confirmed
     * e.g. if the row selection phrase of a component is changed how the view would look after the change is confirmed
     * TODO Prio 2 fill with real code
     * @return string a dummy text
     */
    function view_after(): string
    {
        return 'placeholder for the view after the change';
    }

    /**
     * show the view as miniature to compare the view with the view_after and the changes highlighted
     * TODO Prio 2 fill with real code
     * @return string a dummy text
     */
    function view_before(): string
    {
        return 'placeholder for the view before the change';
    }

    /**
     * title for the table drop zone
     * TODO Prio 2 fill with real code and maybe move
     * @return string a dummy text
     */
    function paste_table(): string
    {
        return 'placeholder for the table drop zone title';
    }

    /**
     * show a drop zone for a table file upload
     * TODO Prio 2 fill with real code and maybe move
     * @return string a dummy text
     */
    function table_body(): string
    {
        return 'placeholder for the table drop zone';
    }

    /**
     * show the description of a named selection
     * e.g. to select the data for an export might get a combination of phrases and views
     *      it should be possible to save this specific combination and save it under a name
     * TODO Prio 2 fill with real code and maybe move
     * @return string a dummy text
     */
    function selection_text(): string
    {
        return 'placeholder for the selection text';
    }

    /**
     * show the heading of a confirm popup combining the translated action, the object class and the
     * object name, e.g. 'Confirm adding word "System Test Word"' for the confirm add view; the action
     * text is selected by the component via its ui_msg_code_id (e.g. form_title_confirm_add), the class
     * is derived from the object and the name comes from the pending change url, so this single
     * component replaces the former split into popup_title, popup_class and the name form field
     *
     * this is the confirm-view analog of form_tile: it shows the heading and then opens the form, so
     * the component must be the first one of the confirm view (ahead of the hidden fields)
     *
     * a link is titled by the pending link itself, e.g. "Link formula 'PE Ratio' to phrase 'EUR'",
     * because the two linked objects are the link and a link has no name of its own
     * (see sandbox_link::link_preview)
     *
     * @param string $form_name the name of the confirm view used as the html form name
     * @param msg_id|null $ui_msg_code_id the message code id of the component using this component type
     * @param db_object|null $dbo the object that is being changed, used for the object class name
     * @param array $url_array the pending change url used for the name of the changed object
     * @param user_message $msg to report a problem while reading the names of the linked objects
     * @param bool $test_mode true to build the title without a backend call
     * @return string the html heading followed by the opening form tag
     */
    function popup_title(
        string                                                $form_name,
        ?msg_id                                               $ui_msg_code_id,
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        array                                                 $url_array,
        user_message                                          $msg,
        bool                                                  $test_mode
    ): string
    {
        global $mtr;
        $html = new html_base();
        $result = '';
        if ($ui_msg_code_id != null) {
            $title = $mtr->txt($ui_msg_code_id);
            if ($dbo != null) {
                $title .= ' ' . $this->object_name($dbo);
            }
            // a value has no name of its own, so its phrases are repeated as links like in the value page title
            if ($dbo instanceof sandbox_value) {
                $title .= ' ' . $dbo->grp->phrase_link_list();
            }
            // the confirm view object is not loaded from the db, so the name comes from the posted url
            $name = $url_array[url_var::NAME] ?? '';
            if ($name != '') {
                // the name is user input from the url and text_h2 does not escape
                $title .= ' "' . $html->esc($name) . '"';
            }
            if ($dbo instanceof sandbox_link) {
                $link_text = $dbo->link_preview($msg, $test_mode);
                if ($link_text != '') {
                    // the names of the linked objects are user input and text_h2 does not escape
                    $title = $html->esc($link_text);
                }
            }
            $result = $html->text_h2($title);
        }
        // open the confirm form after the heading (like form_tile) so the following hidden step field
        // and the confirm button submit together as one post
        $result .= $html->form_start($form_name);
        return $result;
    }

    /**
     * show the class of the object to add or change in a popup form
     * e.g. for a quick add of a word or value something like the translated 'word ' or 'value '
     * TODO Prio 2 fill with real code and maybe move
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $sbx the object shown in the popup
     *        form; the same union that dsp_entries passes, because any view object can be shown in a
     *        popup form, e.g. a user (of the user settings form) or a language (of the language form)
     * @return string the translated class name of the shown object or an empty string
     */
    function popup_class(db_object|type_object|combine_named|sandbox_list|null $sbx = null): string
    {
        $result = '';
        if ($sbx != null) {
            $result = $this->object_name($sbx);
        }
        return $result;
    }

    /**
     * the translated object name shown to the user for a page object; a db object may be a
     * renderer subclass (e.g. component_exe), so it is named by its api class (see db_object::api_class)
     *
     * @param db_object|type_object|combine_named|sandbox_list $dbo the object shown on the page
     * @return string the translated object name e.g. 'component' for a component_exe
     */
    private function object_name(db_object|type_object|combine_named|sandbox_list $dbo): string
    {
        $class = $dbo instanceof db_object ? $dbo->api_class() : $dbo::class;
        return library::class_to_name_translated($class);
    }

    /**
     * show the pending field changes as a centered three column table so the user can confirm them:
     * the field label in the first column, the old 'from' value (grey, from the '8'-prefixed url) in
     * the second and the new 'to' value (in the 'changed' color) in the third; one row per field whose
     * new url value differs from its '8'-prefixed old value. for an add mask the 'from' column is left
     * out, because a new object has no old values. the table is centered and its width follows
     * the config 'side width' screen breakpoints (8/12 very wide, 10/12 wide, 12/12 normal/small)
     *
     * @param array $url_array the parsed url with the new field values and their '8'-prefixed old values
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the object being changed; the
     *        same union that dsp_entries passes, because any view object can be shown in a popup form
     * @param bool $test_mode true to build the preview without a backend call
     * @return string the html code of the centered change table, or an empty string if nothing changed
     */
    function popup_changes(
        user_message                                          $msg,
        array                                                 $url_array = [],
        db_object|type_object|combine_named|sandbox_list|null $dbo = null,
        bool                                                  $test_mode = false
    ): string
    {
        global $mtr;
        $html = new html_base();
        // carry the pending change forward as hidden inputs so the confirm submit re-posts every edited
        // field; without this url_mapper would reset the fields not posted (e.g. the plural or the
        // share) to their default. the keys owned by the back / confirm components (the view mask, the
        // object id, the process step, the origin mask, the 7-prefixed link vars, the 6-prefixed
        // reference rows and the 9-prefixed back targets) are emitted there (see
        // system_form::form_back), so skip those; the 8-prefixed
        // old values are carried as well, so that a confirm page shown again after a failed write
        // still lists only the changed fields (the write itself never reads them)
        // a url array is expected to carry only scalar values, so report a non scalar value
        // as an internal inconsistency and drop it instead of failing with a fatal on a cast
        foreach ($url_array as $key => $val) {
            if (!is_scalar($val) and $val !== null) {
                log_err('unexpected non scalar url value for key "' . $key . '" in popup_changes');
                unset($url_array[$key]);
            }
        }
        $skip = [url_var::MASK, url_var::ID, url_var::STEP, url_var::ORIGIN_MASK];
        $hidden = '';
        foreach ($url_array as $key => $val) {
            $safe_key = (is_string($key) and preg_match('/^[A-Za-z0-9_]+$/D', $key) === 1);
            if ($safe_key
                and !in_array($key, $skip)
                and !str_starts_with($key, url_var::LINK)
                and !str_starts_with($key, url_var::REF_ROW)
                and !str_starts_with($key, url_var::TRIPLE_ROW)
                and !str_starts_with($key, url_var::BACK)) {
                $hidden .= $html->form_hidden($key, (string)$val);
            }
        }
        // an add creates the object, so it has no previous values: the 'from' column would be empty
        // in every row and is therefore left out, which makes the table a two column field / to list
        $msk_code_id = url_var::view_code_id($url_array[url_var::MASK] ?? 0);
        $ex_from = in_array($msk_code_id, views::ADD_MASKS_CODE_IDS, true);
        $rows = $this->change_rows($url_array, $dbo, $msg, $ex_from, $test_mode);
        $result = $hidden;
        if ($rows != '') {
            $head_row = $html->th($mtr->txt(msg_id::CHANGE_TBL_FIELD));
            if (!$ex_from) {
                $head_row .= $html->th($mtr->txt(msg_id::CHANGE_TBL_FROM));
            }
            $head_row .= $html->th($mtr->txt(msg_id::CHANGE_TBL_TO));
            $head = $html->thead($html->tr($head_row));
            $result .= $html->div($html->tbl($head . $rows), styles::CHANGE_PREVIEW);
        }
        $result .= $this->link_section($url_array, $dbo, $msg, $test_mode);
        // the component brings its own centered row (matching its "side" position in the confirm
        // views), so the hidden carry inputs and the preview table stay together in one row
        if ($result != '') {
            $result = $html->div_row($result, view_styles::COL_SM_12 . ' ' . styles::JUSTIFY_CENTER);
        }
        return $result;
    }

    /**
     * the section of the confirm page with the link that the same confirm button creates together
     * with the new object, e.g. the formula link to the word page that has opened the formula add
     * view (see url_var::LINK and frontend::add_link_of_new)
     *
     * @param array $url_array the pending change url with the name of the new object and the '7'-prefixed link vars
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the object being added
     * @param user_message $msg to report a problem while reading the names of the linked objects
     * @param bool $test_mode true to name the link without a backend call
     * @return string the html code of the link section, empty if no link is created with the object
     */
    private function link_section(
        array                                                 $url_array,
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        bool                                                  $test_mode
    ): string
    {
        global $mtr, $ui_sys;
        $html = new html_base();
        $result = '';
        $lnk_txt = '';
        if ($dbo instanceof formula) {
            // the confirm view object is not loaded from the db, so the name comes from the posted url
            $frm = new formula();
            $frm->set_name($url_array[url_var::NAME] ?? '');
            $lnk = $frm->link_of_new($url_array, $msg, $ui_sys);
            $lnk_txt = $lnk?->link_preview($msg, $test_mode) ?? '';
        }
        if ($lnk_txt != '') {
            $title = $html->text_h3($mtr->txt(msg_id::INFO_CONFIRM_LINK));
            $result = $html->div($title . $html->esc($lnk_txt), styles::CHANGE_PREVIEW);
        }
        // the references that the confirm of a phrase change writes too
        if ($dbo instanceof word or $dbo instanceof triple) {
            $result .= $this->ref_rows_section($url_array, $msg, $test_mode);
        }
        // the triples that the confirm of a new word adds too
        if ($dbo instanceof word) {
            $result .= $this->triple_rows_section($url_array);
        }
        return $result;
    }

    /**
     * the table of the reference rows that the same confirm button writes (see url_var::REF_ROW)
     *
     * @param array $url_array the pending change url with the '6'-prefixed rows and their '86' stored values
     * @param user_message $msg to report a problem while reading e.g. the name of a source
     * @param bool $test_mode true to build the table without a backend call
     * @return string the html code of the reference changes, empty if the confirm changes no reference
     */
    private function ref_rows_section(array $url_array, user_message $msg, bool $test_mode): string
    {
        global $mtr;
        $html = new html_base();
        $result = '';
        $pre_rows = url_var::ref_row_pre_values($url_array);
        $rows = '';
        foreach (url_var::ref_rows($url_array) as $row => $fields) {
            $rows .= $this->ref_row_changes($fields, $pre_rows[$row] ?? [], $msg, $test_mode);
        }
        if ($rows != '') {
            $title = $html->text_h3($mtr->txt(msg_id::INFO_CONFIRM_REFS));
            $head_row = $html->th($mtr->txt(msg_id::CHANGE_TBL_FIELD))
                . $html->th($mtr->txt(msg_id::CHANGE_TBL_FROM))
                . $html->th($mtr->txt(msg_id::CHANGE_TBL_TO));
            $tbl = $html->tbl($html->thead($html->tr($head_row)) . $rows);
            $result = $html->div($title . $tbl, styles::CHANGE_PREVIEW);
        }
        return $result;
    }

    /**
     * the list of the triples that the same confirm button adds with the new word (see url_var::TRIPLE_ROW)
     *
     * @param array $url_array the pending change url with the name of the word and the '5'-prefixed rows
     * @return string the html code of the added triples e.g. "Hamburg is a city", empty if the confirm adds none
     */
    private function triple_rows_section(array $url_array): string
    {
        global $mtr, $ui_sys;
        $html = new html_base();
        $result = '';
        $name = (string)($url_array[url_var::NAME] ?? '');
        $rows = '';
        foreach (url_var::triple_rows($url_array) as $fields) {
            $verb_name = $ui_sys->typ_lst_cache->vrb->name((int)($fields[url_var::VERB] ?? 0));
            $triple_txt = $name . ' ' . $verb_name . ' ' . $fields[url_var::PHRASE_TO];
            $rows .= $html->tr($html->td($html->esc($triple_txt)));
        }
        if ($rows != '') {
            $title = $html->text_h3($mtr->txt(msg_id::INFO_CONFIRM_TRIPLES));
            $result = $html->div($title . $html->tbl($rows), styles::CHANGE_PREVIEW);
        }
        return $result;
    }

    /**
     * @param array $fields the url vars of one reference row e.g. ['a' => 'u', 'l' => 279, 'ek' => 'Q71']
     * @param array $pre_fields the stored values of the reference e.g. ['ek' => 'Q72']
     * @param user_message $msg to report a problem while reading e.g. the name of a source
     * @param bool $test_mode true to build the rows without a backend call
     * @return string one table row per changed field, labelled with the reference type and the action
     */
    private function ref_row_changes(array $fields, array $pre_fields, user_message $msg, bool $test_mode): string
    {
        global $mtr;
        $action = $fields[url_var::ACTION];
        $action_txt = match ($action) {
            url_var::CRUD_CREATE => $mtr->txt(msg_id::LOG_ADD),
            url_var::CRUD_DELETE => $mtr->txt(msg_id::LOG_DEL),
            default => $mtr->txt(msg_id::LOG_UPDATE),
        };
        $type_id = (string)($fields[url_var::REF_TYPE] ?? $pre_fields[url_var::REF_TYPE] ?? '');
        $type_txt = $this->field_value(ref_fields::FLD_TYPE, $type_id, $msg, url_var::REF_TYPE, $test_mode);
        // a deleted reference shows its stored values as from and nothing as to
        $new_fields = $fields;
        if ($action == url_var::CRUD_DELETE) {
            $new_fields = [];
        }
        $flat = array_merge($new_fields, html_base::pre_url_array($pre_fields));
        $result = '';
        foreach (new ref()->db_fld_to_url() as $db_fld => $url_key) {
            if (in_array($url_key, url_var::REF_ROW_VARS)) {
                $label = $type_txt . ' ' . $action_txt . ': ' . $mtr->text_db_field($db_fld);
                $result .= $this->change_row($flat, $url_key, $label, $msg, $db_fld, false, $test_mode);
            }
        }
        return $result;
    }

    /**
     * build the change-preview rows for the pending field changes ordered by the object's db field
     * order (sandbox_fld_order) and labelled with the translated db field name (text_db_field);
     * if the object has no field order yet the legacy fixed field set is used as a fallback
     *
     * @param array $url_array the parsed url with the new field values and their '8'-prefixed old values
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the object being changed, used
     *        for the db field order and the field labels; only a db object has an own field order, for
     *        the other objects (e.g. a language) the labels are derived from the url keys
     * @param bool $ex_from true to leave out the 'from' column, e.g. for an add where there is no old value
     * @param bool $test_mode true to build the rows without a backend call
     * @return string the html table rows, one per changed field
     */
    private function change_rows(
        array                                                 $url_array,
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        bool                                                  $ex_from = false,
        bool                                                  $test_mode = false
    ): string
    {
        global $mtr;
        $rows = '';
        $order = [];
        $url_keys = [];
        if ($dbo instanceof db_object) {
            $order = $dbo->sandbox_fld_order();
            $url_keys = $dbo->db_fld_to_url();
        }
        if ($order != [] and $url_keys != []) {
            // hide the changes of the admin-only fields (the cached impact and usage numbers)
            // from users without admin, developer or system rights, like the change log does
            // (see change_log_list::filter_admin_fields); the values are still carried forward
            // as hidden inputs by popup_changes so the confirm submit never resets them
            global $ui_sys;
            $usr = $ui_sys->usr ?? null;
            $sees_admin = $usr == null ? false : $usr->sees_admin_fields();
            foreach ($order as $db_fld) {
                if (array_key_exists($db_fld, $url_keys)) {
                    if ($sees_admin or !in_array($db_fld, fields::LOG_ADMIN_ONLY)) {
                        $rows .= $this->change_row($url_array, $url_keys[$db_fld],
                            $mtr->text_db_field($db_fld), $msg, $db_fld, $ex_from, $test_mode);
                    }
                }
            }
        } else {
            // without an object field order use the human url key (e.g. 'name') as the label, because
            // without the object context the url key cannot be mapped to a real db field code id of
            // change_fields.csv and a guessed code id would trigger a missing translation error
            foreach ($this->changed_fields($url_array) as $url_key) {
                $rows .= $this->change_row($url_array, $url_key,
                    url_var::std_to_human($url_key), $msg, '', $ex_from, $test_mode);
            }
        }
        return $rows;
    }

    /**
     * list the standard url keys whose new value differs from the '8'-prefixed old value, i.e. the
     * fields the user actually changed; the keys owned by the back / confirm / crud machinery (the
     * view mask, the object id, the process step and the crud action) and the prefixed old / back
     * values are not object field changes and are therefore not counted
     *
     * @param array $url_array the parsed url with the new field values and their '8'-prefixed old values
     * @return array the standard url keys of the changed fields
     */
    private function changed_fields(array $url_array): array
    {
        $skip = [url_var::MASK, url_var::ID, url_var::STEP, url_var::ACTION, url_var::ORIGIN_MASK];
        $changed = [];
        foreach ($url_array as $key => $val) {
            if (!in_array($key, $skip)
                and !str_starts_with($key, url_var::LINK)
                and !str_starts_with($key, url_var::REF_ROW)
                and !str_starts_with($key, url_var::TRIPLE_ROW)
                and !str_starts_with($key, url_var::PRE)
                and !str_starts_with($key, url_var::BACK)
                and (string)$val != (string)($url_array[url_var::PRE . $key] ?? '')) {
                $changed[] = $key;
            }
        }
        return $changed;
    }

    /**
     * build one change-preview table row if the field's new url value differs from its '8'-prefixed old value
     *
     * @param array $url_array the parsed url with the new field values and their '8'-prefixed old values
     * @param string $url_key the url var short key that carries the field value
     * @param string $label the translated field name shown in the first column
     * @param string $db_fld the db field name, used to show the type name instead of the id for a type field
     * @param bool $ex_from true to leave out the 'from' column, e.g. for an add where there is no old value
     * @param bool $test_mode true to build the row without a backend call
     * @return string the html table row, or an empty string if the field did not change
     */
    private function change_row(
        array        $url_array,
        string       $url_key,
        string       $label,
        user_message $msg,
        string       $db_fld = '',
        bool         $ex_from = false,
        bool         $test_mode = false
    ): string
    {
        $html = new html_base();
        $result = '';
        $new = $url_array[$url_key] ?? '';
        $old = $url_array[url_var::PRE . $url_key] ?? '';
        if ($new != $old) {
            $to_text = $this->field_value($db_fld, (string)$new, $msg, $url_key, $test_mode);
            $cells = $html->td(htmlspecialchars($label, ENT_QUOTES));
            if (!$ex_from) {
                $from_text = $this->field_value($db_fld, (string)$old, $msg, $url_key, $test_mode);
                $cells .= $html->td('<span class="' . styles::STYLE_GREY . '">' . htmlspecialchars($from_text) . '</span>');
            }
            $cells .= $html->td('<span class="' . styles::STYLE_CHANGED . '">' . htmlspecialchars($to_text) . '</span>');
            $result = $html->tr($cells);
        }
        return $result;
    }

    /**
     * the display text of a single field value: for a type-id field (share, protection, phrase type, ...)
     * the type name from the request cache (or 'not set' when unset), otherwise the raw value unchanged
     *
     * @param string $db_fld the db field name whose value is shown, empty for an object without a db field order
     * @param string $value the raw url value of the field (a type id for a type field)
     * @param string $url_key the url var short key that carries the value, used to find the type list
     *                        if the db field name is unknown
     * @param bool $test_mode true to read the value without a backend call
     * @return string the value to show to the user
     */
    private function field_value(
        string       $db_fld,
        string       $value,
        user_message $msg,
        string       $url_key = '',
        bool         $test_mode = false
    ): string
    {
        global $ui_sys, $mtr;
        $result = $value;
        $type_list = $ui_sys?->typ_lst_cache?->field_to_type_list($db_fld);
        if ($type_list == null) {
            // an object without a db field order reaches this without a db field name, so fall back
            // to the url key, which names the type list just as well for the type fields that have
            // their own url var (see type_lists::url_key_to_type_list)
            $type_list = $ui_sys?->typ_lst_cache?->url_key_to_type_list($url_key);
        }
        if ($type_list != null) {
            if ($value == '' or $value == '0') {
                $result = $mtr->txt(msg_id::NOT_SET);
            } else {
                $result = $type_list->name((int)$value);
            }
        } elseif ($db_fld == source_fields::FLD_ID) {
            // the source of a value is a sandbox object like the view, so its id is resolved to the name
            $result = $this->source_name_by_id($value, $msg, $test_mode);
        } elseif ($db_fld == formula_fields::FLD_ID) {
            // the formula of a calculated component is a sandbox object like the source
            $result = $this->formula_name_by_id($value, $msg, $test_mode);
        } elseif ($db_fld == fields::FLD_VIEW) {
            // the view is a sandbox object, not a type, so resolve its id to the view name via the api
            $result = $this->view_name($value, $msg, $test_mode);
        }
        return $result;
    }

    /**
     * the display name of a source id used in the change preview: the source name from the request
     * cache or read via the api, or 'not set' when no source is selected (an empty or zero id);
     * named by the id, because ui_base::source_name shows the source of a given object
     *
     * @param string $value the raw url value of the source field (a source id)
     * @param user_message $msg to report a problem while reading the source
     * @param bool $test_mode true to name the source without a backend call
     * @return string the source name to show to the user, the id if the name cannot be read
     */
    private function source_name_by_id(string $value, user_message $msg, bool $test_mode = false): string
    {
        global $mtr, $ui_sys;
        $result = $mtr->txt(msg_id::NOT_SET);
        if ($value != '' and $value != '0') {
            // a source that is not in the request cache is read by id, which a test render never
            // does, because a snapshot must be reproducible without a backend call
            $src = $ui_sys?->source_list()->get((int)$value);
            if ($src == null and !$test_mode) {
                $src = new source();
                $src->load_by_id((int)$value, $msg);
            }
            $result = $src?->name() ?? $value;
        }
        return $result;
    }

    /**
     * the display name of a formula id used in the change preview: the formula name from the request
     * cache or read via the api, or 'not set' when no formula is selected (an empty or zero id);
     * named by the id like source_name_by_id, because the url carries only the id
     *
     * @param string $value the raw url value of the formula field (a formula id)
     * @param user_message $msg to report a problem while reading the formula
     * @param bool $test_mode true to name the formula without a backend call
     * @return string the formula name to show to the user, the id if the name cannot be read
     */
    private function formula_name_by_id(string $value, user_message $msg, bool $test_mode = false): string
    {
        global $mtr, $ui_sys;
        $result = $mtr->txt(msg_id::NOT_SET);
        if ($value != '' and $value != '0') {
            // a formula that is not in the request cache is read by id, which a test render never
            // does, because a snapshot must be reproducible without a backend call
            $frm = $ui_sys?->formula_list()->get((int)$value);
            if ($frm == null and !$test_mode) {
                $frm = new formula();
                $frm->load_by_id((int)$value, $msg);
            }
            $result = $frm?->name() ?? $value;
        }
        return $result;
    }

    /**
     * the display name of a view id used in the change preview: the view's name from the request
     * cache or read via the api, or 'not set' when no view is selected (an empty or zero id)
     *
     * @param string $value the raw url value of the view field (a view id)
     * @param user_message $msg to report a problem while reading the view
     * @param bool $test_mode true to name the view without a backend call
     * @return string the view name to show to the user, the id if the name cannot be read
     */
    private function view_name(string $value, user_message $msg, bool $test_mode = false): string
    {
        global $mtr, $ui_sys;
        $result = $mtr->txt(msg_id::NOT_SET);
        if ($value != '' and $value != '0') {
            // the request cache knows the system and the user views, so the name is normally
            // found without a backend call; a view that is in neither cache is read by id, which
            // a test render never does, because a snapshot must be reproducible without a backend
            $msk = $ui_sys?->get_view_by_id((int)$value);
            if ($msk == null and !$test_mode) {
                $msk = new view();
                $msk->load_by_id((int)$value, $msg);
            }
            $result = $msk?->name() ?? $value;
        }
        return $result;
    }

    /**
     * the 'my' tab table of the word, triple or formula page: one row per field that the session user
     * has overwritten in the user sandbox (overlay) table e.g. user_words, with the translated
     * field name, the user value ('your'), the value of the standard object ('instead') and an
     * undo icon that links to the confirm page which sets the field back to the standard value;
     * an empty string if the user is not logged in or has no overwrites, so the tab is dropped
     * (tab_box skips tabs without content); the admin-only fields (the cached usage and impact
     * numbers) are hidden from users without admin or developer rights like in the change log
     *
     * @param db_object $dbo the word, triple or formula that should be shown to the user
     * @param user_message $msg to collect the mapping errors
     * @param array $url_array the parsed url of the current page, carried into the undo links
     * @param bool $test_mode true to build the table without a backend call
     * @return string the html code of the overwrite table or an empty string if there is nothing to show
     */
    function user_overwrites_table(
        db_object    $dbo,
        user_message $msg,
        array        $url_array = [],
        bool         $test_mode = false
    ): string
    {
        global $mtr;
        global $ui_sys;
        $html = new html_base();
        $result = '';
        $usr = $ui_sys->usr ?? null;
        if ($usr != null and ($usr->id() ?? 0) > 0 and $dbo instanceof sandbox) {
            $rows = '';
            foreach ($dbo->user_overwrites as $ovr) {
                $fld = $ovr[json_fields::FIELD] ?? '';
                if ($this->shows_field($usr, $fld)) {
                    $your = $this->field_value($fld, (string)($ovr[json_fields::USR_VALUE] ?? ''), $msg, test_mode: $test_mode);
                    $instead = $this->field_value($fld, (string)($ovr[json_fields::STD_VALUE] ?? ''), $msg, test_mode: $test_mode);
                    // e.g. a null and a zero view id both resolve to 'not set', so a row that
                    // would show the same text on both sides tells the user nothing and is skipped
                    if ($your != $instead) {
                        // escape the values (user input rendered raw by the table; stored xss)
                        $rows .= $html->tr(
                            $html->td($mtr->text_db_field($fld))
                            . $html->td($html->esc($your))
                            . $html->td($html->esc($instead))
                            . $html->td($this->undo_overwrite_link($dbo, $fld, $ovr, $url_array)));
                    }
                }
            }
            if ($rows != '') {
                $head = $html->tr(
                    $html->th($mtr->txt(msg_id::CHANGE_TBL_FIELD))
                    . $html->th($mtr->txt(msg_id::MY_TBL_YOUR))
                    . $html->th($mtr->txt(msg_id::MY_TBL_INSTEAD))
                    . $html->th(''));
                $result = $html->tbl($head . $rows, styles::STYLE_BORDERLESS_GREY);
            }
        }
        return $result;
    }

    /**
     * the 'others' tab table of the word, triple or formula page: one row per field and user for the
     * shared overwrites that users other than the session user have done, with the translated
     * field name, the name of the overwriting user, the value of that user, the value of the
     * standard object ('instead') and an apply icon that links to the confirm page which takes
     * over the other user's value for the session user; an empty string if the session user is
     * not logged in or no other user has a shared overwrite, so the tab is dropped
     *
     * @param db_object $dbo the word, triple or formula that should be shown to the user
     * @param user_message $msg to collect the mapping errors
     * @param array $url_array the parsed url of the current page, carried into the apply links
     * @param bool $test_mode true to build the table without a backend call
     * @return string the html code of the overwrite table or an empty string if there is nothing to show
     */
    function other_overwrites_table(
        db_object    $dbo,
        user_message $msg,
        array        $url_array = [],
        bool         $test_mode = false
    ): string
    {
        global $mtr;
        global $ui_sys;
        $html = new html_base();
        $result = '';
        $usr = $ui_sys->usr ?? null;
        if ($usr != null and ($usr->id() ?? 0) > 0 and $dbo instanceof sandbox) {
            $rows = '';
            foreach ($dbo->other_overwrites as $ovr) {
                $fld = $ovr[json_fields::FIELD] ?? '';
                if ($this->shows_field($usr, $fld)) {
                    $val = $this->field_value($fld, (string)($ovr[json_fields::USR_VALUE] ?? ''), $msg, test_mode: $test_mode);
                    $instead = $this->field_value($fld, (string)($ovr[json_fields::STD_VALUE] ?? ''), $msg, test_mode: $test_mode);
                    // like in the my tab a row with the same text on both sides is skipped
                    if ($val != $instead) {
                        // escape the values and the user name (user input rendered raw; stored xss)
                        $rows .= $html->tr(
                            $html->td($mtr->text_db_field($fld))
                            . $html->td($html->esc((string)($ovr[json_fields::USER_NAME] ?? '')))
                            . $html->td($html->esc($val))
                            . $html->td($html->esc($instead))
                            . $html->td($this->apply_overwrite_link($dbo, $fld, $ovr, $msg, $url_array)));
                    }
                }
            }
            if ($rows != '') {
                $head = $html->tr(
                    $html->th($mtr->txt(msg_id::CHANGE_TBL_FIELD))
                    . $html->th($mtr->txt(msg_id::OTHERS_TBL_USER))
                    . $html->th($mtr->txt(msg_id::OTHERS_TBL_VALUE))
                    . $html->th($mtr->txt(msg_id::MY_TBL_INSTEAD))
                    . $html->th(''));
                $result = $html->tbl($head . $rows, styles::STYLE_BORDERLESS_GREY);
            }
        }
        return $result;
    }

    /**
     * @param user $usr the session user viewing the overwrite table
     * @param string $fld the db field name of an overwritten field
     * @return bool true if the field row is shown to the user; the admin-only fields (the cached
     *              impact and usage numbers) are hidden like in the change log
     */
    private function shows_field(user $usr, string $fld): bool
    {
        return $usr->sees_admin_fields() or !in_array($fld, fields::LOG_ADMIN_ONLY);
    }

    /**
     * the undo icon link of a 'my' tab row: opens the confirm page of the object edit view with
     * the overwritten field set back to the standard value and the user value as the '8'-prefixed
     * opening value, so confirming the shown change removes the user overwrite of the field
     *
     * @param db_object $dbo the word, triple or formula whose overwrite can be undone
     * @param string $fld the db field name of the overwritten field
     * @param array $ovr the overwrite entry with the user and the standard value
     * @param array $url_array the parsed url of the current page that is carried into the link
     * @return string the html code of the undo icon link or an empty string if no link can be built
     */
    private function undo_overwrite_link(db_object $dbo, string $fld, array $ovr, array $url_array = []): string
    {
        return $this->overwrite_confirm_link($dbo, $fld,
            (string)($ovr[json_fields::STD_VALUE] ?? ''),
            (string)($ovr[json_fields::USR_VALUE] ?? ''),
            $url_array, icons::UNDO, msg_id::MY_TBL_UNDO);
    }

    /**
     * the apply icon link of an 'others' tab row: opens the confirm page of the object edit view
     * with the field set to the other user's value and the session user's current value as the
     * '8'-prefixed opening value, so confirming the shown change takes over the other user's
     * overwrite for the session user
     *
     * @param db_object $dbo the word, triple or formula shown to the user
     * @param string $fld the db field name of the field that the other user has overwritten
     * @param array $ovr the overwrite entry with the other user's value
     * @param user_message $msg to collect the mapping errors
     * @param array $url_array the parsed url of the current page that is carried into the link
     * @return string the html code of the apply icon link or an empty string if no link can be built
     */
    private function apply_overwrite_link(db_object $dbo, string $fld, array $ovr, user_message $msg, array $url_array = []): string
    {
        $fld_var = $dbo->db_fld_to_url()[$fld] ?? '';
        $current = (string)($dbo->to_url_array($msg)[$fld_var] ?? '');
        return $this->overwrite_confirm_link($dbo, $fld,
            (string)($ovr[json_fields::USR_VALUE] ?? ''),
            $current,
            $url_array, icons::APPLY, msg_id::OTHERS_TBL_APPLY);
    }

    /**
     * an icon link to the confirm page of the object edit view that changes one field: the field
     * is set to the given new value and the given old value is the '8'-prefixed opening value, so
     * the confirm page shows exactly this one pending change; the other entries of the current
     * url are kept, so the confirm submit never resets other fields; shared by the undo link of
     * the 'my' tab and the apply link of the 'others' tab
     *
     * @param db_object $dbo the word, triple or formula shown to the user
     * @param string $fld the db field name of the field to change
     * @param string $new_val the value that confirming the change saves for the session user
     * @param string $old_val the '8'-prefixed opening value shown as the current value
     * @param array $url_array the parsed url of the current page that is carried into the link
     * @param string $icon_class the css class of the icon shown as the link
     * @param msg_id $tooltip the message id of the link tooltip
     * @return string the html code of the icon link or an empty string if no link can be built
     */
    private function overwrite_confirm_link(
        db_object $dbo,
        string    $fld,
        string    $new_val,
        string    $old_val,
        array     $url_array,
        string    $icon_class,
        msg_id    $tooltip
    ): string
    {
        global $mtr;
        $html = new html_base();
        $result = '';
        // the url building is shared with the undo icon of the all user overwrites column
        $url = $dbo->field_change_confirm_url($fld, $new_val, $old_val, $url_array);
        if ($url != '') {
            $icon = '<' . html_base::I . ' ' . html_base::CLASS_HTML . '="' . $icon_class . '"></' . html_base::I . '>';
            $result = $html->ref($url, $icon, $mtr->txt($tooltip), '', true);
        }
        return $result;
    }

    /**
     * show the impact of the pending change centered below the change table:
     * 'impact of this change in' followed by the impact unit ('happy time points' unless another
     * unit is set) and the impact number; the real impact number cannot be calculated yet, so
     * 'unknown' is shown with an update link that re-requests the page to retry the calculation
     * TODO Prio 2 calculate the real impact of the change and use the configured impact unit
     *
     * @param array $url_array the parsed url with the new field values and their '8'-prefixed old values
     * @return string the html code of the centered impact line, or an empty string if nothing changed
     */
    function popup_impact(array $url_array = []): string
    {
        global $mtr;
        $html = new html_base();
        $result = '';
        // a confirm that changes only references or adds only triples is a change too
        $has_rows = (url_var::ref_rows($url_array) != [] or url_var::triple_rows($url_array) != []);
        $has_change = ($this->changed_fields($url_array) != [] or $has_rows);
        if ($has_change) {
            $update_url = api::MAIN_SCRIPT . '?' . http_build_query($url_array);
            $line = $mtr->txt(msg_id::POPUP_IMPACT)
                . ' ' . $mtr->txt(msg_id::POPUP_IMPACT_UNIT_FALLBACK)
                . ': ' . $mtr->txt(msg_id::POPUP_IMPACT_UNKNOWN)
                . ' ' . $html->ref($update_url, $mtr->txt(msg_id::POPUP_IMPACT_UPDATE));
            $result = $html->div($line, styles::CHANGE_IMPACT);
        }
        return $result;
    }

    /**
     * show the changes in a short form in a popup
     * e.g. if a value should be changed how the results would change
     * TODO Prio 2 fill with real code and maybe move
     * @return string a dummy text
     */
    function view_diff(): string
    {
        return 'placeholder for popup diff';
    }

}
