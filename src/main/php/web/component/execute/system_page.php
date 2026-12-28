<?php

/*

    web/component/execute/system_page.php - create the html code for fixed system pages
    -------------------------------------

    to create the HTML code to display a fixed system page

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

namespace Zukunft\ZukunftCom\main\php\web\component\execute;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::COMPONENT . 'component.php';
// after component.php, because component_exe extends component and includes this file before its own class
include_once html_paths::COMPONENT . 'component_exe.php';
include_once html_paths::EXECUTE . 'calculator.php';
include_once html_paths::EXECUTE . 'system_form.php';
include_once html_paths::EXECUTE . 'ui_list.php';
include_once html_paths::EXECUTE . 'ui_log.php';
include_once html_paths::EXECUTE . 'ui_preview.php';
include_once html_paths::FORMULA . 'formula_list.php';
include_once html_paths::HELPER . 'config_tree.php';
include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HELPER . 'number_format.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'markdown.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::LOG . 'change_log_list.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::PHRASE . 'phrase_data.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::PHRASE . 'term_list.php';
include_once html_paths::SANDBOX . 'combine_named.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::SANDBOX . 'sandbox_list.php';
include_once html_paths::SYSTEM . 'job.php';
include_once html_paths::SYSTEM . 'job_list.php';
include_once html_paths::SYSTEM . 'sys_log_list.php';
include_once html_paths::SYSTEM . 'system_time_list.php';
include_once html_paths::SYSTEM . 'wikidata_import.php';
include_once html_paths::TYPES . 'type_list.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::TYPES . 'type_object.php';
include_once html_paths::USER . 'user.php';
include_once html_paths::USER . 'user_log_sum_list.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VALUE . 'value.php';
include_once html_paths::WEB . 'frontend.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::SHARED_ENUM . 'change_log_actions.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_ENUM . 'sys_log_statuum.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'library.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED_CONST . 'components.php';
include_once html_paths::SHARED_CONST . 'files.php';
include_once html_paths::SHARED_CONST . 'sources.php';
include_once html_paths::SHARED_CONST . 'triples.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_TYPES . 'component_types.php';
include_once html_paths::SHARED_TYPES . 'phrase_types.php';
include_once html_paths::SHARED_TYPES . 'verbs.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED_HELPER . 'Config.php';
include_once html_paths::SHARED_HELPER . 'Translator.php';

use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\component\component_exe;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\helper\config_tree;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\helper\number_format;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\markdown;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list;
use Zukunft\ZukunftCom\main\php\web\sandbox\combine_named;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_list;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_data;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\phrase\term_list;
use Zukunft\ZukunftCom\main\php\web\system\job;
use Zukunft\ZukunftCom\main\php\web\system\job_list;
use Zukunft\ZukunftCom\main\php\web\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\web\system\system_time_list;
use Zukunft\ZukunftCom\main\php\web\system\wikidata_import;
use Zukunft\ZukunftCom\main\php\web\user\user as user_dsp;
use Zukunft\ZukunftCom\main\php\web\user\user_log_sum_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\enum\change_log_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\helper\Config as shared_config;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use DateTime;
use DateTimeInterface;

class system_page extends component
{

    // the labels of the tabs of a process catch page; the position in the list is the tab number - 1
    // (components::PROCESS_CATCH_TAB_NBR), so the label is not a ui message of the tab component,
    // which must be unique for each component
    const array PROCESS_CATCH_TABS = [
        msg_id::PROCESS_CATCH_TAB_ONE,
        msg_id::PROCESS_CATCH_TAB_TWO,
        msg_id::PROCESS_CATCH_TAB_THREE,
        msg_id::PROCESS_CATCH_TAB_FOUR,
        msg_id::PROCESS_CATCH_TAB_FIVE,
    ];
    // the tab that a process catch page shows if the url selects none
    const int PROCESS_CATCH_TAB_DEFAULT = 1;
    // the sandbox page shows one table per object type, each overwrite with its undo and the icon to the
    // values of the other users (see ui_log::all_user_overwrites)
    const array SANDBOX_TYPES_AND_ACTIONS = [
        change_log_actions::GROUP_BY_TYPE,
        change_log_actions::UNDO,
        change_log_actions::OTHERS_LINK,
    ];
    // the system log text if the value detail component is linked to a view of another object
    const string VALUE_DETAILS_NO_VALUE = ' is not a value, so the value details cannot be shown';
    // the html ids of the hosts that the formula editor script fills (script/formula_editor.js)
    const string FORMULA_EDITOR_HOST_ID = 'formulaEditor';
    const string FORMULA_SELECTOR_HOST_ID = 'formulaSelector';
    const string FORMULA_COMPARE_HOST_ID = 'formulaCompare';
    const string FORMULA_EDITOR_TEXTS_ID = 'formulaEditorTexts';
    // the formula editor script gets all messages with this prefix (see formula_editor_texts)
    const string FORMULA_EDITOR_TEXT_PREFIX = 'formula_editor_';
    // the texts of the formula editor without the prefix
    const array FORMULA_EDITOR_TEXT_IDS = [
        msg_id::CALCULATOR_SAVE,
    ];
    // the html ids that the calculator editor script reads (script/calculator_editor.js)
    const string CALC_EDITOR_HOST_ID = 'calcEditor';
    const string CALC_EDITOR_SEED_ID = 'seed';
    const string CALC_EDITOR_TYPES_ID = 'calcEditorTypes';
    const string CALC_EDITOR_TEXTS_ID = 'calcEditorTexts';
    // the urls that the calculator editor script links to by their key, because e.g. the login url names the
    // id of the login view on this pod, which the script does not know
    const string CALC_EDITOR_LINKS_ID = 'calcEditorLinks';
    const string CALC_EDITOR_LOGIN = 'login';
    // the format of the json file, which the editor links next to its import button
    const string CALC_EDITOR_DOCS = 'docs';
    // the calculator editor script gets all messages with this prefix (see calculator_editor_texts)
    const string CALC_EDITOR_TEXT_PREFIX = 'calc_editor_';
    // the texts of the editor without the prefix, which the calculator page uses too
    const array CALC_EDITOR_TEXT_IDS = [
        msg_id::SYSTEM_TITLE_CALCULATION_EDITOR,
        msg_id::CALCULATOR_SAVE,
    ];
    // the html ids and the keys of the settings that the table editor script reads (script/table_editor.js);
    // the seed has the id of the calculator editor seed, because both are the phraseData answer of the phrase
    const string TABLE_EDITOR_HOST_ID = 'tableEditor';
    const string TABLE_EDITOR_TEXTS_ID = 'tableEditorTexts';
    const string TABLE_EDITOR_SETTINGS_ID = 'tableEditorSettings';
    // the html id of the translated texts of the status lines of a slow api call (script/api_status.js)
    const string API_STATUS_TEXTS_ID = 'apiStatusTexts';
    const string TABLE_EDITOR_VERBS = 'verbs';
    const string TABLE_EDITOR_COLUMN = 'column';
    const string TABLE_EDITOR_WORDS = 'words';
    const string TABLE_EDITOR_KEYWORDS = 'keywords';
    const string TABLE_EDITOR_URLS = 'urls';
    const string TABLE_EDITOR_PUT_ROUTE = 'updatePut';
    // the names of the verbs that the table editor links the parameters with by the key that the script reads
    const array TABLE_EDITOR_VERB_NAMES = [
        'has' => verbs::HAS_NAME,
        'follow' => verbs::FOLLOW_NAME,
        'acronym' => verbs::ACRONYM_NAME,
    ];
    // the words of a value that the table editor shows as the quality of a number by the key that the script reads
    const array TABLE_EDITOR_WORD_NAMES = [
        'assumed' => words::ASSUMED,
        'confidence' => words::CONFIDENCE,
    ];
    // the table editor script gets all messages with this prefix and the calculator editor texts of its top bar
    const string TABLE_EDITOR_TEXT_PREFIX = 'table_editor_';
    // the html ids and the keys of the settings that the calculator page script reads (script/calculator_json.js)
    const string CALC_PAGE_HOST_ID = 'calcPage';
    const string CALC_PAGE_SETTINGS_ID = 'calcPageSettings';
    const string CALC_PAGE_FORMAT = 'format';
    const string CALC_PAGE_FORM = 'form';
    const string CALC_PAGE_SAVE = 'save';
    // the form of the assumption fields and its save button, if the assumptions have their own save (calculator_assumption_form)
    const string CALC_PAGE_ASSUMPTION_FORM = 'assumption_form';
    const string CALC_PAGE_ASSUMPTION_SAVE = 'assumption_save';
    // behind the id of the save form of the inputs for the own form of the assumptions
    const string CALC_ASSUMPTION_FORM_SUFFIX = '_assumptions';
    const string CALC_PAGE_REPORT = 'report';
    // the url of the full page, which only the simple page has, so that the script shows the simple layout
    const string CALC_PAGE_SIMPLE = 'simple';
    // the page of a word and of a triple without the id, which a unit links to (ui_list::unit_url)
    const string CALC_PAGE_UNIT_URL = 'unit_url';
    const string CALC_PAGE_UNIT_URL_WORD = 'word';
    const string CALC_PAGE_UNIT_URL_TRIPLE = 'triple';
    // the logged-in user that a unit link carries like every link of the page (html_base::url_with_user), 0 for none
    const string CALC_PAGE_UNIT_URL_USER = 'user';
    const string CALC_PAGE_TEXTS = 'texts';
    const string CALC_PAGE_KEYWORDS = 'keywords';
    const string CALC_PAGE_VERBS = 'verbs';
    const string CALC_PAGE_PHRASE_TYPES = 'phrase_types';
    const string CALC_PAGE_CONVERSIONS = 'conversions';
    // the code ids of the phrase types that decide the unit and the format of a number by the key that the script reads
    const array CALC_PAGE_PHRASE_TYPE_CODE_IDS = [
        'measure' => phrase_types::MEASURE,
        'percent' => phrase_types::PERCENT,
        'scaling' => phrase_types::SCALING,
        'scaling_hidden' => phrase_types::SCALING_HIDDEN,
        'time' => phrase_types::TIME,
        'factor' => phrase_types::FACTOR,
    ];
    // the names of the calculator and field keywords by the key that the script reads
    const array CALC_PAGE_KEYWORD_NAMES = [
        // every keyword is a triple from it, so a proposed keyword is never shown as an item
        'root' => triples::SYSTEM_CALCULATOR,
        'input' => triples::CALCULATOR_INPUT,
        'assumption' => triples::CALCULATOR_ASSUMPTION,
        'column' => triples::CALCULATOR_RESULT_COLUMN,
        'rowgroup' => triples::CALCULATOR_ROW_GROUP,
        'detail' => triples::CALCULATOR_DETAIL_TABLE,
        'label' => triples::CALCULATOR_LABEL,
        'hint' => triples::CALCULATOR_HINT,
        'highlight' => triples::CALCULATOR_HIGHLIGHT,
        'signed' => triples::CALCULATOR_SIGNED,
        'number_note' => triples::CALCULATOR_NUMBER_NOTE,
        'source' => triples::CALCULATOR_SOURCE,
        'warning' => triples::CALCULATOR_WARNING,
        'colour' => triples::CALCULATOR_COLOUR,
        'file_import' => triples::CALCULATOR_FILE_IMPORT,
        'download' => triples::CALCULATOR_DOWNLOAD,
        'report' => triples::CALCULATOR_REPORT,
        'copy' => triples::CALCULATOR_COPY,
        'case' => triples::CALCULATOR_CASE,
        'note' => triples::CALCULATOR_NOTE,
        'check' => triples::CALCULATOR_CHECK,
        'diagram' => triples::CALCULATOR_DIAGRAM,
        'section' => triples::CALCULATOR_SECTION,
        'page_independent' => triples::CALCULATOR_PAGE_INDEPENDENT,
        'editable' => triples::CALCULATOR_EDITABLE,
        'alternative_order' => triples::CALCULATOR_ALTERNATIVE_ORDER,
        'row_number' => triples::CALCULATOR_ROW_NUMBER,
        'phrase_column' => triples::CALCULATOR_PHRASE_COLUMN,
        'column_unit' => triples::CALCULATOR_COLUMN_UNIT,
        'unit_in_row' => triples::CALCULATOR_UNIT_IN_ROW,
        'unit_in_each_cell' => triples::CALCULATOR_UNIT_IN_EACH_CELL,
        'unit_in_all_cells' => triples::CALCULATOR_UNIT_IN_ALL_CELLS,
        'unit_in_first_cell' => triples::CALCULATOR_UNIT_IN_FIRST_CELL,
        'unit_in_last_cell' => triples::CALCULATOR_UNIT_IN_LAST_CELL,
        'unit_long' => triples::CALCULATOR_UNIT_LONG,
        'unit_middle' => triples::CALCULATOR_UNIT_MIDDLE,
        'unit_short' => triples::CALCULATOR_UNIT_SHORT,
        'unit_link' => triples::CALCULATOR_UNIT_LINK,
        'decimals' => triples::CALCULATOR_DECIMALS,
        'result_width' => triples::CALCULATOR_RESULT_WIDTH,
        'read_only' => triples::CALCULATOR_READ_ONLY,
        'checkbox' => triples::CALCULATOR_CHECKBOX,
        'repeat' => triples::CALCULATOR_REPEAT,
        'selector' => triples::FIELD_PHRASE_SELECTOR_TYPE,
        'limit_down' => triples::FIELD_LIMIT_DOWN,
        'limit_up' => triples::FIELD_LIMIT_UP,
        'step' => triples::FIELD_STEP,
        'value_phrases' => triples::FIELD_VALUE_PHRASES,
        'confidence' => words::CONFIDENCE,
        'converted' => words::CONVERTED,
        'quotation_unit' => triples::QUOTATION_UNIT,
        'slider' => triples::CALCULATOR_SLIDER,
        'preset' => triples::CALCULATOR_PRESET,
        'tag' => triples::CALCULATOR_TAG,
        'more' => triples::CALCULATOR_MORE,
        'sources' => triples::CALCULATOR_SOURCES,
        'argument' => triples::CALCULATOR_ARGUMENT,
        'verdict' => triples::CALCULATOR_VERDICT,
        'scale' => triples::CALCULATOR_SCALE,
        'difference' => triples::CALCULATOR_DIFFERENCE,
        'cell' => triples::CALCULATOR_CELL,
        'sensitivity' => triples::CALCULATOR_SENSITIVITY,
        'simple' => triples::CALCULATOR_SIMPLE,
    ];
    // the code ids of the verbs by the key that the script reads, which gets their names from the type cache
    const array CALC_PAGE_VERB_CODE_IDS = [
        'is' => verbs::IS,
        'has' => verbs::HAS,
        'of' => verbs::OF,
        'with' => verbs::WITH,
        'uses' => verbs::USES,
        'follow' => verbs::FOLLOW,
        'alternative' => verbs::ALTERNATIVE_FOLLOW,
        'part' => verbs::PART,
        'rank' => verbs::RANK,
        'symbol' => verbs::SYMBOL,
        'acronym' => verbs::ACRONYM,
        'supports' => verbs::SUPPORTS,
        'limits' => verbs::LIMITS,
        'per' => verbs::PER,
        'times' => verbs::TIMES,
    ];
    // the translated texts of the calculator page script by their message id
    const array CALC_PAGE_TEXT_IDS = [
        msg_id::CALCULATOR_INPUTS,
        msg_id::CALCULATOR_ASSUMPTIONS,
        msg_id::CALCULATOR_RESULT,
        msg_id::CALCULATOR_DETAILS,
        msg_id::CALCULATOR_SOURCES,
        msg_id::AND_MORE,
        msg_id::CALCULATOR_COPY_JSON,
        msg_id::CALCULATOR_COPY_CSV,
        msg_id::CALCULATOR_DIAGRAM_FINAL,
        msg_id::CALCULATOR_CASE_NAME,
        msg_id::CALCULATOR_CASE_FAILED,
        msg_id::CALCULATOR_CASE_NO_JS,
        msg_id::CALCULATOR_REMOVE,
        msg_id::CALCULATOR_ADDED_NOT_SAVED,
        msg_id::CALCULATOR_ADDED_NO_NUMBER,
        msg_id::CALCULATOR_REMOVED_NOT_SAVED,
        msg_id::CALCULATOR_UNSAVED_LOST,
        msg_id::CALCULATOR_IMPORT_NEW,
        msg_id::CALCULATOR_IMPORT_MISSING,
        msg_id::CALCULATOR_CHECK_VALUE,
        msg_id::CALCULATOR_CHECK_EXPECTED,
        msg_id::CALCULATOR_CHECK_CALCULATED,
        msg_id::CALCULATOR_CHECK_STATUS,
        msg_id::CALCULATOR_CHECK_MATCH,
        msg_id::CALCULATOR_CHECK_DIFFERS,
        msg_id::CALCULATOR_SCENARIOS,
        msg_id::CALCULATOR_OWN_NUMBERS,
        msg_id::CALCULATOR_INSTEAD_OF,
        msg_id::FIELD_TAG_MEASURED,
        msg_id::FIELD_TAG_ASSUMED,
        msg_id::QUALITY_MARK_CONVERTED,
    ];

    /**
     * HTML for a page title
     * @param msg_id|null $ui_msg_code_id the message id of the text that should be shown to the user in the user-specific frontend language
     * @param array $url_array the URL params; used to add the search pattern to the search result title
     * @return string the html code to start a new form and display the tile
     */
    function system_tile(?msg_id $ui_msg_code_id = null, array $url_array = []): string
    {
        global $mtr;

        $html = new html_base();
        $result = '';
        if ($ui_msg_code_id != null) {
            // on the search page show "search results for '<pattern>*'" instead of the plain "search" title
            if ($ui_msg_code_id == msg_id::FORM_TITLE_SEARCH) {
                $result .= $html->text_h2($this->search_title($url_array));
            } else {
                $result .= $html->text_h2($mtr->txt($ui_msg_code_id));
            }
        }
        return $result;
    }

    /**
     * HTML for a page title that names the object shown on the page e.g. User "zukunft.com system test"
     * the object word comes from the message id of the component, so the same component type can title
     * the default page of any object, and the name is the name of the object the page has been called for
     *
     * @param msg_id|null $ui_msg_code_id the message id of the object word in the user-specific frontend language
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the object shown on the page
     * @return string the html code of the page title
     */
    function title_with_object_name(
        ?msg_id                                               $ui_msg_code_id = null,
        db_object|type_object|combine_named|sandbox_list|null $dbo = null
    ): string
    {
        global $mtr;

        $html = new html_base();
        $result = '';
        if ($ui_msg_code_id != null) {
            $title = $mtr->txt($ui_msg_code_id);
            if ($dbo != null) {
                // escape the user settable name, because the title is shown as raw html
                $title .= ' "' . $html->esc($dbo->name()) . '"';
            }
            $result = $html->text_h2($title);
        }
        return $result;
    }

    /**
     * HTML for a page title that names the phrase the page works on e.g. Table editor for populism solution
     *
     * @param msg_id|null $ui_msg_code_id the message id of the title in the user-specific frontend language
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page; without a name only the title is shown
     * @return string the html code of the page title
     */
    function title_for_phrase(
        ?msg_id                                               $ui_msg_code_id = null,
        db_object|type_object|combine_named|sandbox_list|null $dbo = null
    ): string
    {
        global $mtr;

        $html = new html_base();
        $result = '';
        if ($ui_msg_code_id != null) {
            $title = $mtr->txt($ui_msg_code_id);
            $name = $dbo?->name() ?? '';
            if ($name != '') {
                // escape the user settable name, because the title is shown as raw html
                $title .= $mtr->txt(msg_id::FOR) . $html->esc($name);
            }
            $result = $html->text_h2($title);
        }
        return $result;
    }

    /**
     * build the search page title; with a pattern it reads "search results for '<pattern>*'",
     * because the search finds the names that start with the pattern (sql_par_type::LIKE_R);
     * without a pattern it falls back to the plain search title
     * @param array $url_array the URL params; the pattern is read from url_var::PATTERN with the
     *                         human-readable url_var::PATTERN_HUMAN as fallback (see body_search)
     * @return string the language specific search page title
     */
    private function search_title(array $url_array): string
    {
        global $mtr;
        $lib = new library();

        $pattern = $url_array[url_var::PATTERN] ?? $url_array[url_var::PATTERN_HUMAN] ?? '';
        if ($pattern == '') {
            $title = $mtr->txt(msg_id::FORM_TITLE_SEARCH);
        } else {
            // escape the user supplied pattern before it is placed into the html title, so a
            // reflected xss like ?pattern=<script>... is shown as text instead of executed
            $html = new html_base();
            $title = $lib->msg_var_replace(
                $mtr->txt(msg_id::FORM_TITLE_SEARCH_RESULT),
                msg_id::VAR_PATTERN,
                $html->esc($pattern));
        }
        return $title;
    }

    /**
     * HTML for a subtitle
     * the formulas and the values subtitle of a word or triple page also show the icon to add a formula
     * or a value for the shown phrase (see ui_list::formula_add_link and ui_list::value_add_link)
     *
     * @param user_message $msg to report a problem of reading the config e.g. the frontend type for the add icon
     * @param msg_id|null $ui_msg_code_id the message id of the text that should be shown to the user in the user-specific frontend language
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the object of the page e.g. the word of the formulas subtitle
     * @param array $url_arr the url of the shown page as back target of the add icon
     * @param int $msk_id the database id of the shown view; only a default view of a phrase gets the add icon
     * @return string the html code to start a new form and display the subtitle
     */
    function system_sub_tile(
        user_message                                          $msg,
        ?msg_id                                               $ui_msg_code_id = null,
        db_object|type_object|combine_named|sandbox_list|null $dbo = null,
        array                                                 $url_arr = [],
        int                                                   $msk_id = 0
    ): string
    {
        global $mtr;

        $html = new html_base();
        $result = '';
        if ($ui_msg_code_id != null) {
            $result .= $html->text_h3($mtr->txt($ui_msg_code_id));
        }
        // only the default view of a word or triple offers to add, not e.g. its edit or delete form
        $msk_code_id = url_var::view_code_id($msk_id);
        if ($dbo instanceof db_object and in_array($msk_code_id, views::PHRASE_DEFAULT_CODE_IDS, true)) {
            $list = new ui_list();
            // the formulas and the values subtitle of a word or triple page offer to add one for the phrase
            $icon = match ($ui_msg_code_id) {
                msg_id::FORM_SUB_TITLE_FORMULAS => $list->formula_add_link($dbo->phrase(), $url_arr),
                msg_id::FORM_SUB_TITLE_VALUES => $list->value_add_link($dbo->phrase(), $msg, $url_arr),
                default => '',
            };
            // like the edit icon of the page title the icon stays on the line of the subtitle
            if ($icon != '') {
                $result = $html->div($result . $icon, styles::HEADING_LINE);
            }
        }
        return $result;
    }

    /**
     * HTML for a subtitle
     * @param msg_id|null $ui_msg_code_id the message id of the text that should be shown to the user in the user-specific frontend language
     * @return string the html code to start a new form and display the subtitle
     */
    function system_sub_tile_var(
        ?msg_id $ui_msg_code_id = null,
        ?int    $value_numeric = null,
        ?msg_id $ui_msg_code_id_vars = null,
        ?int    $value_exception = null,
        ?msg_id $ui_msg_code_id_exception = null
    ): string
    {
        global $mtr;
        $lib = new library();

        $html = new html_base();
        $result = '';
        if ($value_exception !== null and $value_numeric === $value_exception) {
            if ($ui_msg_code_id_exception != null) {
                $result .= $html->text_h3($mtr->txt($ui_msg_code_id_exception));
            }
        } else {
            if ($ui_msg_code_id != null) {
                $result .= $html->text_h3($mtr->txt($ui_msg_code_id));
            }
            if ($ui_msg_code_id_vars != null) {
                $msg_txt = '';

                // TODO Prio 1 move to a general function
                // by the message id, because the text of the id differs per language
                if ($ui_msg_code_id_vars == msg_id::FORM_SUB_TITLE_VAR_USAGE) {
                    // a single usage needs the singular, because "Used 1 times" is wrong
                    if ($value_numeric === 1) {
                        $msg_txt = msg_id::SYS_MSG_USAGE_ONE;
                    } else {
                        $msg_txt = msg_id::SYS_MSG_USAGE;
                    }
                    $msg_txt = $lib->msg_var_replace(
                        $mtr->txt($msg_txt),
                        msg_id::VAR_USAGE,
                        $value_numeric);
                }

                $result .= ' ' . $html->text_h3($msg_txt);
            }
        }
        return $result;
    }

    /**
     * the preview of the edited component for the sample phrase of the url (url_var::SAMPLE_PHRASE),
     * so that the user sees how the changed component shows a real phrase before the change is saved;
     * the sample phrase is posted again with the form, so that the preview stays after the confirm step
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the edited component with the sample phrase of the url
     * @param user_message $msg to report a problem of the phrase load
     * @param msg_id|null $ui_msg_code_id the message id of the preview title e.g. "Preview"
     * @param string $form_name the name of the component edit form, of which the preview is a part
     * @param int $msk_id the database id of the component edit view
     * @param data_object|null $cfg the request cache with the phrases that the test mode uses
     * @param bool $test_mode true to take the sample phrase from the request cache without a backend call
     * @param array $url_arr the url parameters of the component edit view
     * @return string the html code of the preview or the hint why no preview is shown
     */
    function preview(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?msg_id                                               $ui_msg_code_id,
        string                                                $form_name,
        int                                                   $msk_id,
        ?data_object                                          $cfg,
        bool                                                  $test_mode,
        array                                                 $url_arr
    ): string
    {
        global $mtr;

        $html = new html_base();
        // only a component has a sample phrase, which also ends the preview of the preview component
        // itself, because its second call gets the sample phrase instead of the component
        $phr_id = 0;
        if ($dbo instanceof component_exe) {
            $phr_id = (int)$dbo->sample_phrase;
        }
        $phr = $this->sample_phrase($phr_id, $msg, $cfg, $test_mode);
        if ($phr_id == 0) {
            $result = $html->p($mtr->txt(msg_id::COMPONENT_PREVIEW_NO_SAMPLE));
        } elseif ($phr == null) {
            $result = $html->p($mtr->txt(msg_id::COMPONENT_PREVIEW_SAMPLE_NOT_FOUND));
        } else {
            $result = $html->form_hidden(url_var::SAMPLE_PHRASE, (string)$phr_id);
            $result .= $this->title_for_phrase($ui_msg_code_id, $phr);
            // a system form component e.g. the name field shows a database object, so it gets the word or
            // triple of the sample phrase, and any other component the phrase itself
            $pre_obj = $phr;
            if (in_array($dbo->type_code_id($cfg?->typ_lst_cache, $msg), component_types::SYSTEM_TYPES)) {
                $pre_obj = $phr->obj() ?? $phr;
            }
            // the preview is within the edit form, so a previewed form component e.g. the name field would post
            // the name of the sample phrase after the typed name and the save would take it
            $result .= $html->fieldset_disabled($dbo->dsp_entries(
                $pre_obj, $msg, $form_name, $msk_id, $cfg, $dbo->style_id, '', $test_mode, $url_arr));
        }
        return $result;
    }

    /**
     * @param int $phr_id the id of the sample phrase of the url, 0 if the url has none
     * @param user_message $msg to report a problem of the phrase load
     * @param data_object|null $cfg the request cache with the phrases that the test mode uses
     * @param bool $test_mode true to take the phrase from the request cache without a backend call
     * @return phrase|null the sample phrase or null if the url has none or the phrase has not been found
     */
    private function sample_phrase(int $phr_id, user_message $msg, ?data_object $cfg, bool $test_mode): ?phrase
    {
        $result = null;
        if ($phr_id != 0) {
            $phr_lst = new phrase_list();
            if ($test_mode) {
                $phr_lst = $cfg?->phrase_list() ?? new phrase_list();
            } else {
                $phr_lst->load_by_ids([$phr_id], $msg);
            }
            $result = $phr_lst->get($phr_id);
        }
        return $result;
    }

    function about_body(): string
    {
        $html = new html_base();
        return $html->about_body();
    }

    // TODO Prio 2 fill the setup page without passwords: the setup runs in http/setup.php before the database and
    //      the views exist, so the page shows the admin username and the .env values that are no secret for the
    //      confirm, and a password is never shown on a web page (no pending_prio_2.md section yet)

    /**
     * request from the user the values relevant for the initial setup
     * so the main question ist that the user confirms the admin username from the .env
     * or fills the admin user if the .env file entry is empty
     */
    function setup_body(): string
    {
        return 'setup_body placeholder';
    }

    /**
     * build the signup form HTML
     *
     * @param array $url_array the POST parameters from the signup form submission; used to pre-fill fields after a validation error
     * @return string the complete signup page body HTML (without notification bar; caller renders that separately)
     */
    function signup_body(array $url_array): string
    {
        global $mtr;

        $html = new html_base();
        $usr_name = $url_array[url_var::USERNAME] ?? '';
        $email = $url_array[url_var::EMAIL] ?? '';

        $extra_hidden = $html->form_view_hidden(views::SIGNUP);
        foreach (url_var::back_par($url_array) as $key => $val) {
            $extra_hidden .= $html->form_hidden($key, $val);
        }

        $web_usr = new user_dsp();
        $form_str = $web_usr->form_signup($extra_hidden, $usr_name, $email);

        $result = $html->p($mtr->txt(msg_id::SIGNUP_ALPHA_NOTICE));
        $result .= $html->p($html->dsp_err($mtr->txt(msg_id::SIGNUP_DATA_WARNING)));
        $result .= $html->logo_flex();
        $result .= $html->br2();
        $result .= $html->div($form_str, html_base::CLASS_INPUT_SECTION);
        return $result;
    }

    function login_body(array $url_array = []): string
    {

        $html = new html_base();
        $_SESSION[url_var::SESSION_LOGGED] = false;

        // embed the login mask and any BACK-prefixed params as hidden fields so they survive the POST
        // view.php dispatches on url_var::MASK in url_to_action; without the login view the POST has no routing key and action_login is never called
        $extra_hidden = $html->form_view_hidden(views::LOGIN);
        $back_par = url_var::back_par($url_array);
        foreach ($back_par as $key => $val) {
            $extra_hidden .= $html->form_hidden($key, $val);
        }
        // a signup instead of the login returns to the same page e.g. to the static start page
        $signup_url = $html->view_url(views::SIGNUP);
        if ($back_par != []) {
            $signup_url .= url_var::ADD . http_build_query($back_par);
        }

        $web_usr = new user_dsp();
        $back_url = html_base::url_from_back($url_array);
        $form_str = $web_usr->form_login($extra_hidden, $back_url, $signup_url);

        return $html->logo_flex() . $html->br2() . $html->div($form_str, html_base::CLASS_INPUT_SECTION);
    }

    /**
     * build the account activation (password change) form HTML
     *
     * @param array $url_array the URL params; expects id and optionally key from the activation link
     * @return string the complete activation page body HTML
     */
    function activate_body(array $url_array): string
    {
        $html = new html_base();
        $usr_id = (int)($url_array[url_var::ID] ?? 0);
        $key = $url_array[url_var::POST_KEY] ?? '';

        $extra_hidden = $html->form_view_hidden(views::LOGIN_ACTIVATE);
        foreach (url_var::back_par($url_array) as $key_par => $val) {
            $extra_hidden .= $html->form_hidden($key_par, $val);
        }

        $web_usr = new user_dsp();
        $form_str = $web_usr->form_activate($extra_hidden, $usr_id, $key);

        $result = $html->logo_flex();
        $result .= $html->br2();
        $result .= $html->div($form_str, html_base::CLASS_INPUT_SECTION);
        return $result;
    }

    /**
     * build the password reset request form HTML
     *
     * @param array $url_array the URL params; back params are forwarded as hidden fields
     * @return string the complete reset page body HTML
     */
    function reset_body(array $url_array): string
    {
        global $mtr;

        $html = new html_base();

        $extra_hidden = $html->form_view_hidden(views::LOGIN_RESET);
        foreach (url_var::back_par($url_array) as $key => $val) {
            $extra_hidden .= $html->form_hidden($key, $val);
        }

        $web_usr = new user_dsp();
        $back_url = html_base::url_from_back($url_array);
        $form_str = $mtr->txt(msg_id::RESET_PROMPT) . $html->br2() . $web_usr->form_reset($extra_hidden, $back_url);

        $result = $html->logo_flex();
        $result .= $html->br2();
        $result .= $html->div($form_str, html_base::CLASS_INPUT_SECTION);
        return $result;
    }

    /**
     * HTML shown on the logout confirmation page with a button back to the last normal page seen before
     * the logout, which the logout link has set as the '9'-prefixed back target (see html_base::normal_page_array)
     * @param array $url_arr the url of the logout page with the '9'-prefixed back target
     * @return string the logout page body HTML
     */
    function logout_body(array $url_arr = []): string
    {
        global $mtr;

        $html = new html_base();
        // normalized again, because a logout url from elsewhere may point back to a change form
        $back_url = $html->page_url(html_base::normal_page_array(html_base::url_par_from_back_part($url_arr)));
        $back_btn = $html->ref($back_url, $mtr->txt(msg_id::FORM_FIELD_BACK), '',
            html_base::BS_BTN . ' ' . html_base::BS_BTN_CANCEL);
        $result = $html->logo_flex();
        $result .= $html->br2();
        $result .= $html->div($html->p($mtr->txt(msg_id::LOGOUT_NOTICE)) . $back_btn, html_base::CLASS_INPUT_SECTION);
        return $result;
    }

    /**
     * the HTML code to show the search results with words, verbs, triple, formulas
     * and allow to narrow or widen the selection
     * based on the context (foaf terms) and "fixed" selections like the type or the share or protection
     * limit the number of search and selection fields so that it matches a small screen
     *
     * @param user_message $msg with the requesting user for whom the terms are searched
     * @param array $url_array the URL params; the search pattern is read from url_var::PATTERN
     *                          (the key the navbar search form submits) and falls back to the
     *                          human-readable url_var::PATTERN_HUMAN alias, because the human->standard
     *                          url remap only runs for human mask urls (mask_id=), not for a short mask (m=)
     * @param term_list|null $trm_lst the terms matching the pattern; normally null so the list is
     *                                loaded from the backend via the api, but it can be injected
     *                                (e.g. for unit tests) to render a pre-loaded list without a backend call
     * @return string with the HTML code of the search body
     */
    function body_search(user_message $msg, array $url_array = [], ?term_list $trm_lst = null): string
    {
        $result = '';

        // the search input field is part of the navbar search form, so it is not repeated here
        $pattern = $url_array[url_var::PATTERN] ?? $url_array[url_var::PATTERN_HUMAN] ?? '';

        // show the terms (word, triple, formula or verb) that match the search pattern,
        // most relevant (highest impact) first
        if ($trm_lst === null and $pattern != '') {
            $trm_lst = new term_list();
            $trm_lst->get_by_pattern($msg, $pattern);
        }
        if ($trm_lst !== null and !$trm_lst->is_empty()) {
            $result .= $trm_lst->links_with_context($msg, $url_array);
        } elseif ($pattern != '') {
            // nothing has been found, so say so and offer to create what the user has looked for
            $result .= $this->no_search_result($pattern);
            $result .= $this->add_word_button($pattern);
        }

        return $result;
    }

    /**
     * the message of a search that has found no word, triple, verb or formula, shown above the
     * button that offers to add the search pattern as a new word
     *
     * @param string $pattern the search pattern that has not found a term
     * @return string the html code of the no result message
     */
    private function no_search_result(string $pattern): string
    {
        global $mtr;
        $lib = new library();

        $html = new html_base();
        // escape the user supplied pattern before it is placed into the html, so a reflected
        // xss like ?pattern=<script>... is shown as text instead of executed (see search_title)
        $text = $lib->msg_var_replace(
            $mtr->txt(msg_id::INFO_NO_SEARCH_RESULT),
            msg_id::VAR_PATTERN,
            $html->esc($pattern));
        return $html->div($text);
    }

    /**
     * the button of a search without a result that opens the add word workflow with the search
     * pattern as the suggested name, so that the user can add the word they have looked for without
     * typing the name again; the button asks for the suggestions of wikipedia and conceptnet, which
     * fill the add view (see frontend::url_with_word_suggestions), and without them e.g. in a test
     * render it opens the confirm page of the word with only the name
     *
     * the confirm step only shows the pending word and writes nothing, so the link needs no
     * session token, and it sets the back target itself (see frontend::url_to_action)
     *
     * @param string $pattern the search pattern that has not found a term
     * @return string the html code of the add word button
     */
    private function add_word_button(string $pattern): string
    {
        global $mtr;
        $lib = new library();

        $html = new html_base();
        $par = url_var::STEP . url_var::EQ . url_var::STEP_CONFIRM
            . url_var::ADD . url_var::NAME . url_var::EQ . urlencode($pattern)
            . url_var::ADD . url_var::REFRESH . url_var::EQ . url_var::REFRESH_SUGGEST;
        $url = $html->url_back(views::WORD_ADD_DETAIL, 0, [], $par);
        // ref escapes the pattern, which is user input reflected from the url
        $btn_text = $lib->msg_var_replace(
            $mtr->txt(msg_id::SEARCH_ADD_WORD),
            msg_id::VAR_NAME,
            $pattern);
        return $html->ref($url, $btn_text, '', html_base::CLASS_BUTTON . ' ' . html_base::BS_BTN_SUCCESS);
    }

    // TODO Prio 2 fill: the term list api (term_list::get_by_pattern) needs the filter parameters term type, share
    //      and protection, which this page adds as fields to the search of body_search (no pending_prio_2.md section yet)

    /**
     * like body_search but with all possible fields
     * @return string
     */
    function body_search_full(): string
    {
        return 'body_search_full placeholder';
    }

    // TODO Prio 2 page the change history: api/changeLogList reads url_var::LOG_PAGE into the offset of the list and
    //      change_log_list::tr_page_nav links the back and forward icon with url_var::DISPLAY_LIST_PAGE, so that the
    //      complete history and not only the configured rows can be read (no pending_prio_2.md section yet)

    /**
     * all details of one value on one page: the fields of the value, the formulas whose results depend on
     * the value, the change history and the numbers that the other users have set for the same phrases;
     * each part reuses the renderer of the value default page or of its tab box
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the value of the page
     * @param user_message $msg to report a problem of the load or an object that is no value
     * @param data_object|null $cfg the request cache with the sources and formulas that the test mode uses
     * @param bool $test_mode true to create the page from the given objects without a backend call
     * @param array $url_arr the url parameters of the page, which the links return to
     * @return string the html code of the value details
     */
    function value_details(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg,
        bool                                                  $test_mode,
        array                                                 $url_arr
    ): string
    {
        global $mtr;

        $html = new html_base();
        $result = '';
        // guarded by class, because a mis-assigned seed component must not stop the page with a fatal
        if ($dbo instanceof value) {
            $result .= $this->value_fields($dbo, $msg, $cfg, $url_arr);
            $result .= $html->text_h3($mtr->txt(msg_id::FORM_SUB_TITLE_FORMULAS));
            $result .= $this->value_formulas($dbo, $msg, $cfg, $test_mode);
            $result .= $html->text_h3($mtr->txt(msg_id::FORM_SUB_TITLE_LOG));
            $result .= new ui_log()->change_log_table_pure($dbo, new change_log_list(), $msg, $test_mode);
            $result .= $html->text_h3($mtr->txt(msg_id::FORM_SUB_TITLE_OTHERS));
            $result .= new ui_preview()->other_overwrites_table($dbo, $msg, $url_arr, $test_mode);
        } else {
            log_err_msg_ui($dbo?->dsp_id() . self::VALUE_DETAILS_NO_VALUE, $msg);
        }
        return $result;
    }

    /**
     * the fields of a value one below the other, each behind its label: the number with its quality mark,
     * the phrases with their types, the source, the share and the protection, the last update and the owner;
     * a value has no usage field, its use is the list of formulas below
     *
     * @param value $val the value of the page
     * @param user_message $msg to report a problem of the number format or the type cache
     * @param data_object|null $cfg the request cache with the sources of a value built from the url
     * @param array $url_arr the url parameters of the page, which the links return to
     * @return string the html code of the labeled fields
     */
    private function value_fields(value $val, user_message $msg, ?data_object $cfg, array $url_arr): string
    {
        global $ui_sys;

        $html = new html_base();
        $form = new system_form();
        $shr_name = $this->type_name($ui_sys?->typ_lst_cache?->shr_typ, $val->share_id());
        $ptc_name = $this->type_name($ui_sys?->typ_lst_cache?->ptc_typ, $val->protection_id());
        $fields = [
            $form->label_with_html($val->value_edit($msg, $url_arr), msg_id::FORM_FIELD_VALUE),
            $form->label_with_html($this->phrases_with_types($val, $msg), msg_id::FORM_SELECT_MULTI_PHRASES),
            $form->show_source($val, $cfg?->source_list()),
            $form->label_with_html($html->esc($shr_name), msg_id::FORM_SELECT_SHARE_TYPE),
            $form->label_with_html($html->esc($ptc_name), msg_id::FORM_SELECT_PROTECTION_TYPE),
            $form->show_last_update($val),
            $form->label_with_html($form->show_owner($val), msg_id::FORM_FIELD_OWNER),
        ];
        $result = '';
        foreach ($fields as $field) {
            // the last update of a never saved value is empty and gets no line
            if ($field != '') {
                $result .= $html->div($field);
            }
        }
        return $result;
    }

    /**
     * @param value $val the value whose phrases are shown in the order of the value name
     * @param user_message $msg to report a problem of the phrase type cache
     * @return string the linked phrases each with its type in brackets e.g. "Zurich (city)"
     */
    private function phrases_with_types(value $val, user_message $msg): string
    {
        $html = new html_base();
        $phr_typ = type_lists::phrase_types($msg);
        $parts = [];
        foreach ($val->grp->phr_lst()->lst() as $phr) {
            $part = $phr->name_link();
            $type_id = $phr->type_id($msg);
            if ($type_id !== null and $phr_typ != null) {
                $part .= ' (' . $html->esc($phr_typ->name($type_id)) . ')';
            }
            $parts[] = $part;
        }
        return implode(', ', $parts);
    }

    /**
     * @param type_list|null $typ_lst the cached type list e.g. the share types, null if the cache is not loaded
     * @param int|null $type_id the type of the object e.g. its share id, null for the default
     * @return string the name of the type or of the default type of the list if the object has none
     */
    private function type_name(?type_list $typ_lst, ?int $type_id): string
    {
        $result = '';
        if ($typ_lst != null) {
            $result = $typ_lst->name($type_id ?? $typ_lst->default_id());
        }
        return $result;
    }

    /**
     * the formulas that have calculated a result from the given value, so these are the formulas whose
     * results change if the value changes
     *
     * @param value $val the value whose results name the formulas
     * @param user_message $msg to report a problem of the formula load
     * @param data_object|null $cfg the request cache with the formulas that the test mode uses
     * @param bool $test_mode true to take the formulas from the request cache without a backend call
     * @return string the linked formula names or the message that the value is not used for formulas
     */
    private function value_formulas(value $val, user_message $msg, ?data_object $cfg, bool $test_mode): string
    {
        global $mtr;

        // the results of a value carry only the id of their formula
        $frm_ids = [];
        if ($val->results_related != null) {
            foreach ($val->results_related->lst() as $res) {
                if ($res->formula_id() != null) {
                    $frm_ids[] = $res->formula_id();
                }
            }
        }
        $frm_ids = array_values(array_unique($frm_ids));
        $frm_lst = new formula_list();
        if ($test_mode) {
            $cache = $cfg?->formula_list() ?? new formula_list();
            foreach ($cache->lst() as $frm) {
                if (in_array($frm->id(), $frm_ids)) {
                    $frm_lst->add($frm, $msg);
                }
            }
        } elseif ($frm_ids != []) {
            $frm_lst->load_by_ids($frm_ids, $msg);
        }
        // name_link sorts the formulas by impact, so the most relevant one is named first
        $result = $frm_lst->name_link();
        if ($result == '') {
            $result = $mtr->txt(msg_id::INFO_NOT_USED_FOR_FORMULAS);
        }
        return $result;
    }

    // TODO Prio 2 show the explanation of the result of the url: the api of a result answers with the formula, the
    //      source phrases and the values per element group (pending_prio_2.md "## the remaining parts of the retired
    //      http_old scripts" -> "### result explain and formula test view" -> "#### step 1: the result explain view")
    function result_explain(): string
    {
        return 'result_explain placeholder';
    }

    // TODO Prio 2 show the calculation steps of the formula of the url without saving, with the 'more details' link
    //      and the refresh button as a job (pending_prio_2.md "## the remaining parts of the retired http_old scripts"
    //      -> "### result explain and formula test view" -> "#### step 2: the formula test view")
    function formula_test(): string
    {
        return 'formula_test placeholder';
    }

    // TODO Prio 2 show all overwrites with the count per type and paging: api/changeLogList answers all rows of the
    //      user up to the max frontend list size instead of the row limit (change_log_list::load_by_user), the
    //      backend counts the user sandbox rows per table (user_list::load_sql_count_all_rows keeps the per-table
    //      counts instead of summing them) and sends them, each type group names its count and gets the back and
    //      forward icon (change_log_list::tr_page_nav) and all_user_overwrites skips its row limit for this page
    //      (pending.md "## user page")

    /**
     * the overwrites of the requesting user grouped by the type of the changed object, each with its undo,
     * so that the user sees the own sandbox and can set one overwrite back to the standard
     *
     * @param user_message $msg with the requesting user whose overwrites are shown
     * @param change_log_list $log_lst the changes of the user that the test mode shows
     * @param bool $test_mode true to show the given changes without a backend call
     * @param array $url_arr the url parameters of the page, which the undo links return to
     * @return string the html code with one table of overwrites per object type or the no-changes message
     */
    function sandbox(user_message $msg, change_log_list $log_lst, bool $test_mode, array $url_arr): string
    {
        global $mtr;

        $usr = $msg->usr;
        if ($usr == null) {
            $result = $mtr->txt(msg_id::ALL_USER_OVERWRITES_NONE);
        } else {
            if (!$test_mode) {
                $log_lst = new change_log_list();
                $log_lst->load_by_user($usr->id(), $msg);
            }
            $result = new ui_log()->all_user_overwrites(
                $usr, $log_lst, $msg, $test_mode, null, $url_arr, self::SANDBOX_TYPES_AND_ACTIONS);
        }
        return $result;
    }

    // TODO Prio 2 fill with the details of the undo page (pending_prio_2.md "## the undo and the error log page")
    function undo(): string
    {
        return 'undo placeholder';
    }

    // TODO Prio 2 show the settings form of the user of the view (web/user/user.php::form_edit) with the confirm step
    //      (pending_prio_2.md "## the remaining parts of the retired http_old scripts" -> "### user view" ->
    //      "#### step 1: the settings form of the user view")
    function user_setting(): string
    {
        return 'user_setting placeholder';
    }

    // TODO Prio 2 show the admin buttons that start the system consistency check and the recalculation of all results
    //      as jobs (pending_prio_2.md "## the remaining parts of the retired http_old scripts" -> "### the import of
    //      the system data and the recalculation of all results as admin jobs")
    function process(): string
    {
        return 'process placeholder';
    }

    // TODO Prio 2 fill with the details of the error log page (pending_prio_2.md "## the undo and the error log page")
    function error_log(): string
    {
        return 'error_log placeholder';
    }

    /**
     * render the admin error-update page body: a table of unresolved program issues an admin can
     * review and re-status; the actual sys_log status change is dispatched by the URL action handler
     * so this body only renders the data
     *
     * @param sys_log_list|null $errors pre-loaded list of unresolved program issues; when null or
     *                                  empty the "no open errors" notice is shown
     * @param user_dsp|null $usr the session user; when null or not an admin a permission notice is
     *                           rendered instead of the issue list (default-deny); the same user is
     *                           forwarded to the per-row renderer so each status-change link carries
     *                           the right context
     * @param array $url_arr the url vars of the calling page, forwarded to each row's
     *                       status-change link so navigation is preserved
     * @return string the HTML body for the error_update page
     */
    function error_update(
        user_message  $msg,
        ?sys_log_list $errors = null,
        ?user_dsp     $usr = null,
        array         $url_arr = []
    ): string
    {
        global $mtr;

        $html = new html_base();

        // default-deny: only an explicit admin sees the issue list; everyone else gets the permission notice
        if ($usr === null or !$usr->is_admin()) {
            $result = $html->text_h3($mtr->txt(msg_id::ERROR_UPDATE_PERMISSION_DENIED));
        } elseif ($errors !== null and !$errors->is_empty()) {
            $result = $html->text_h3($mtr->txt(msg_id::ERROR_UPDATE_PROGRAM_ISSUES))
                . $errors->get_html($msg, $usr, $url_arr);
        } else {
            $result = $html->text_h3($mtr->txt(msg_id::ERROR_UPDATE_NO_OPEN));
        }
        return $result;
    }

    /**
     * the body of a system view that is already part of the system views, but whose data and actions are not yet
     * implemented (see docs/llm/pending.md), so the user gets a hint instead of an empty page
     *
     * @return string the html code of the not yet available hint
     */
    function not_yet_available(): string
    {
        global $mtr;
        $html = new html_base();
        return $html->text_h3($mtr->txt(msg_id::INFO_VIEW_NOT_YET_AVAILABLE));
    }

    /**
     * the tree of the system configuration with the search and the scope of the url,
     * which also an ip user without login can see, but only a logged-in user can change for the own
     * and an admin for all users
     *
     * @param user_message $msg to report a problem of the tree or config load
     * @param array $url_arr the url vars of the page with the search (url_var::PATTERN) and the scope (url_var::CONFIG_PART)
     * @param bool $test_mode true to show the given tree without a backend call
     * @param config_tree $cft the tree to show in the test mode
     * @return string the html code of the configuration tree
     */
    function config_tree(user_message $msg, array $url_arr, bool $test_mode, config_tree $cft = new config_tree()): string
    {
        if (!$test_mode) {
            $cft->load($msg);
        }
        $pattern = (string)($url_arr[url_var::PATTERN] ?? '');
        $scope = (string)($url_arr[url_var::CONFIG_PART] ?? '');
        // the same predicate as for the own page, because a change is saved as the overwrite of the user
        $cft->can_edit = frontend::shows_personal_page($msg);
        $cft->is_admin = $this->is_admin($msg);
        return $cft->html($pattern, $scope);
    }

    /**
     * the preview of the import of the values of wikidata with the confirm that writes them, for the phrase of the
     * refresh icon of a wikidata reference (url_var::PHRASE) or for the wikidata id of the admin (url_var::EXTERNAL_KEY)
     *
     * @param user_message $msg with the requesting user to report why nothing can be imported
     * @param array $url_arr the url vars of the page with the phrase or the wikidata id and the back target
     * @param bool $test_mode true to show the given preview without a backend call, so without reading wikidata
     * @param wikidata_import $imp the preview to show in the test mode
     * @return string the html code of the preview with the confirm, or the form of the wikidata id if the url names
     *                neither a phrase nor a wikidata id
     */
    function import_preview(
        user_message    $msg,
        array           $url_arr,
        bool            $test_mode,
        wikidata_import $imp = new wikidata_import()
    ): string
    {
        // e.g. a typed url asks for the wikidata id like the admin view "Import from Wikidata"
        if (!$imp->has_item($url_arr)) {
            $result = $imp->key_form();
        } else {
            if (!$test_mode) {
                $imp->load($url_arr, $msg);
            }
            $result = $imp->html($url_arr, $msg);
        }
        return $result;
    }

    /**
     * @return string the html code of the form of the admin view "Import from Wikidata" with the wikidata id field,
     *                which opens the import preview of the entity
     */
    function wikidata_key_form(): string
    {
        return new wikidata_import()->key_form();
    }

    /**
     * the job dashboard of the requesting user: the active jobs in the order of their start and below them the last
     * ended jobs, whose number is the number of the initial entries of a list (job_list::ended_limit), with the
     * buttons to downgrade or cancel an active job
     *
     * @param user_message $msg with the requesting user to report a problem of the job load
     * @param int $msk_id the id of the shown view, so that a job button returns to this view
     * @param bool $test_mode true to show the given jobs without a backend call
     * @param job_list $jobs the jobs to show in the test mode
     * @return string the html code of the job table
     */
    function user_jobs(user_message $msg, int $msk_id, bool $test_mode, job_list $jobs = new job_list()): string
    {
        if (!$test_mode) {
            $jobs->load_by_user($msg);
        }
        return $jobs->display_dashboard($this->is_admin($msg), $msk_id, job_list::ended_limit($msg));
    }

    /**
     * the jobs of all users for an admin with the pending jobs on top and the buttons to up- or downgrade or cancel
     * a job; a user who is not an admin gets the hint that only an admin can see the jobs of all users
     *
     * @param user_message $msg with the requesting user to report a problem of the job load
     * @param int $msk_id the id of the shown view, so that a job button returns to this view
     * @param bool $test_mode true to show the given jobs without a backend call
     * @param job_list $jobs the jobs to show in the test mode
     * @return string the html code of the job table or the admin only hint
     */
    function all_jobs(user_message $msg, int $msk_id, bool $test_mode, job_list $jobs = new job_list()): string
    {
        global $mtr;
        $html = new html_base();
        if ($this->is_admin($msg)) {
            if (!$test_mode) {
                $jobs->load_all($msg);
            }
            $result = $jobs->display_with_actions(true, $msk_id);
        } else {
            $result = $html->text_h3($mtr->txt(msg_id::JOB_LIST_ALL_ONLY_ADMIN));
        }
        return $result;
    }

    /**
     * @param user_message $msg with the requesting user
     * @return bool true if the requesting user is an admin
     */
    private function is_admin(user_message $msg): bool
    {
        $result = false;
        if ($msg->usr != null) {
            $result = $msg->usr->is_admin();
        }
        return $result;
    }

    // TODO Prio 2 show the progress of the job of the url in percent, which needs the progress fields of the job
    //      (pending_prio_2.md "## the remaining parts of the retired http_old scripts" -> "### the import of the
    //      system data and the recalculation of all results as admin jobs" -> "#### step 2")
    function process_progress(): string
    {
        return 'process_progress placeholder';
    }

    // TODO Prio 2 show the admin button that creates the import job and the list of the jobs with their status, start
    //      and end time (pending_prio_2.md "## the remaining parts of the retired http_old scripts" -> "### the import
    //      of the system data and the recalculation of all results as admin jobs" -> "#### step 1")
    function process_list(): string
    {
        return 'process_list placeholder';
    }

    /*
     * admin dashboard
     *
     * each column shows its critical entries directly and the other entries behind a plus sign,
     * like a node of the settings tree, so that the admin sees at once what needs an action
     */

    /**
     * the subtitle of the admin dashboard with the requesting admin, the pod and the creation time of the page,
     * so that a printed or shared dashboard shows from where and from when the entries are
     *
     * @param user_message $msg with the requesting admin
     * @param DateTime|null $now the time of the data snap e.g. fixed by a test; null for the time of the request
     * @return string the html code of the subtitle
     */
    function admin_subtitle(user_message $msg, ?DateTime $now = null): string
    {
        global $mtr;
        global $ui_sys;
        $lib = new library();
        $html = new html_base();
        $now = $now ?? new DateTime();
        $format = $ui_sys?->cfg?->date_time_format() ?? shared_config::DEFAULT_DATE_TIME_FORMAT;
        $txt = $mtr->txt(msg_id::ADMIN_SUBTITLE);
        $txt = $lib->msg_var_replace($txt, msg_id::VAR_USER_NAME, $html->esc($msg->usr?->name() ?? ''));
        $txt = $lib->msg_var_replace($txt, msg_id::VAR_POD_NAME, $html->esc(POD_NAME));
        $txt = $lib->msg_var_replace($txt, msg_id::VAR_TIME, $now->format($format));
        return $html->text_h3($txt);
    }

    /**
     * the slowest user requests of the configured last days: a request that took at least the configured
     * warning time is critical and the other written requests are shown behind the plus sign
     *
     * @param user_message $msg with the requesting admin to report a problem of the load or the config lookup
     * @param bool $test_mode true to show the given request times without a backend call
     * @param system_time_list $times the request times to show in the test mode
     * @return string the html code of the slowest user requests of the admin dashboard
     */
    function admin_url_delay(user_message $msg, bool $test_mode, system_time_list $times = new system_time_list()): string
    {
        global $mtr;
        if (!$test_mode) {
            $times = new system_time_list();
            $times->load($msg);
        }
        $limit = system_time_list::critical_limit($msg);
        $size = sys_log_list::display_limit($msg);
        $sorted = $times->slowest_first();
        $critical = $sorted->critical(true, $limit);
        $more = $sorted->critical(false, $limit);
        return $this->admin_split(
            msg_id::ADMIN_TITLE_URL_DELAY,
            $critical->is_empty() ? '' : $critical->head($size)->display(),
            $more->is_empty() ? '' : $more->head($size)->display(),
            $more->count(),
            $mtr->txt(msg_id::ADMIN_NO_SLOW_REQUESTS));
    }

    /**
     * the users with the most server time of the configured last days: a user that has reached at least one
     * of the configured thresholds is critical and the other top users are shown behind the plus sign
     *
     * @param user_message $msg with the requesting admin to report a problem of the load or the config lookup
     * @param bool $test_mode true to show the given summed sessions without a backend call
     * @param user_log_sum_list $usr_log_sum_lst the summed sessions per user to show in the test mode
     * @return string the html code of the users with the most server time of the admin dashboard
     */
    function admin_user_load(
        user_message      $msg,
        bool              $test_mode,
        user_log_sum_list $usr_log_sum_lst = new user_log_sum_list()
    ): string
    {
        global $mtr;
        if (!$test_mode) {
            $usr_log_sum_lst = new user_log_sum_list();
            $usr_log_sum_lst->load($msg);
        }
        $limits = user_log_sum_list::critical_limits($msg);
        $sorted = $usr_log_sum_lst->most_first();
        $critical = $sorted->critical(true, $limits);
        $more = $sorted->critical(false, $limits);
        // the backend sends only the configured top users, so all of them are shown
        return $this->admin_split(
            msg_id::ADMIN_TITLE_USER_LOAD,
            $critical->is_empty() ? '' : $critical->display(),
            $more->is_empty() ? '' : $more->display(),
            $more->count(),
            $mtr->txt(msg_id::ADMIN_NO_USER_LOAD));
    }

    /**
     * the failed logins grouped by the typed name: a name with at least the configured number of failed logins
     * is critical, because it can be a brute force attack
     *
     * @param user_message $msg with the requesting admin to report a problem of the load
     * @param bool $test_mode true to show the given log entries without a backend call
     * @param sys_log_list $errors the not closed log entries to show in the test mode
     * @return string the html code of the failed logins of the admin dashboard
     */
    function admin_login_fails(user_message $msg, bool $test_mode, sys_log_list $errors = new sys_log_list()): string
    {
        global $mtr;
        if (!$test_mode) {
            // a fresh list, because the given list is shared by the columns of the page
            $errors = new sys_log_list();
            $errors->load_by_user(sys_log_list::DSP_ALL, $msg, sys_log_list::ADMIN_READ_SIZE);
        }
        log_debug('admin login fails of ' . $errors->count() . ' log entries', url_var::DEBUG_LEVEL_MAIN_STEP);
        $limit = sys_log_list::login_fail_limit($msg);
        $size = sys_log_list::display_limit($msg);
        $critical = [];
        $more = [];
        foreach ($errors->login_fail_groups() as $group) {
            if ($group[sys_log_list::GROUP_COUNT] >= $limit) {
                $critical[] = $group;
            } else {
                $more[] = $group;
            }
        }
        return $this->admin_split(
            msg_id::ADMIN_TITLE_LOGIN_FAILS,
            $this->admin_login_fail_table(array_slice($critical, 0, $size)),
            $this->admin_login_fail_table(array_slice($more, 0, $size)),
            count($more),
            $mtr->txt(msg_id::ADMIN_NO_LOGIN_FAILS));
    }

    /**
     * the new system errors without a solver, the most critical and then the newest first;
     * the failed logins have their own column
     *
     * @param user_message $msg with the requesting admin to report a problem of the load
     * @param bool $test_mode true to show the given errors without a backend call
     * @param sys_log_list $errors the not closed errors to show in the test mode
     * @return string the html code of the unassigned errors of the admin dashboard
     */
    function admin_errors_unassigned(user_message $msg, bool $test_mode, sys_log_list $errors = new sys_log_list()): string
    {
        if (!$test_mode) {
            // a fresh list, because the given list is shared by the columns of the page
            $errors = new sys_log_list();
            $errors->load_by_user(sys_log_list::DSP_ALL, $msg, sys_log_list::ADMIN_READ_SIZE);
        }
        $err_lst = $errors->login_fails(false)->filtered([sys_log_statuum::OPEN], true)->critical_first(true);
        return $this->admin_errors(msg_id::ADMIN_TITLE_ERRORS_UNASSIGNED, $err_lst, $msg);
    }

    /**
     * the system errors that a developer has taken or marked as solved but that are not yet closed,
     * the most critical and then the longest not updated first
     *
     * @param user_message $msg with the requesting admin to report a problem of the load
     * @param bool $test_mode true to show the given errors without a backend call
     * @param sys_log_list $errors the not closed errors to show in the test mode
     * @return string the html code of the pending error fixes of the admin dashboard
     */
    function admin_errors_delayed_fix(user_message $msg, bool $test_mode, sys_log_list $errors = new sys_log_list()): string
    {
        if (!$test_mode) {
            // a fresh list, because the given list is shared by the columns of the page
            $errors = new sys_log_list();
            $errors->load_by_user(sys_log_list::DSP_ALL, $msg, sys_log_list::ADMIN_READ_SIZE);
        }
        $pending = [sys_log_statuum::ASSIGNED, sys_log_statuum::RESOLVED];
        $err_lst = $errors->login_fails(false)->filtered($pending, false)->critical_first(false);
        return $this->admin_errors(msg_id::ADMIN_TITLE_ERRORS_DELAYED_FIX, $err_lst, $msg);
    }

    /**
     * the open system jobs with the longest waiting first: a job that has waited longer than the configured
     * max delay is critical
     *
     * @param user_message $msg with the requesting admin to report a problem of the job load
     * @param bool $test_mode true to show the given jobs without a backend call
     * @param job_list $jobs the jobs to show in the test mode; without an open job the column shows only
     *                       a text without a table like the other columns
     * @param DateTime|null $now the time of the data snap e.g. fixed by a test; null for the time of the request
     * @return string the HTML code of the delayed-jobs column
     */
    function admin_jobs_delayed(
        user_message $msg,
        bool         $test_mode,
        job_list     $jobs = new job_list(),
        ?DateTime    $now = null
    ): string
    {
        global $mtr;
        $html = new html_base();
        if (!$test_mode) {
            // a fresh list, because the given list is part of the page context
            $jobs = new job_list();
            $jobs->load_all($msg);
        }
        $now = $now ?? new DateTime();
        $max_delay = job_list::max_delay($msg);
        $critical = '';
        $more = '';
        $more_count = 0;
        foreach ($jobs->open_oldest_first() as $job_obj) {
            if ($job_obj->is_delayed($now, $max_delay)) {
                $critical .= $html->tr($job_obj->display());
            } else {
                $more .= $html->tr($job_obj->display());
                $more_count++;
            }
        }
        // job::header() already returns a full <tr><th>…</th></tr> row, so a fresh job instance renders the header
        $header = new job()->header();
        return $this->admin_split(
            msg_id::ADMIN_TITLE_JOBS_DELAYED,
            $critical == '' ? '' : $html->tbl($header . $critical),
            $more == '' ? '' : $html->tbl($header . $more),
            $more_count,
            $mtr->txt(msg_id::ADMIN_NO_DELAYED_JOBS));
    }

    /**
     * @param msg_id $title the headline of the section
     * @param sys_log_list $err_lst the selected and sorted errors
     * @param user_message $msg to report a problem of the config lookup
     * @return string the html code of the error column with the critical errors and the others behind a plus sign
     */
    private function admin_errors(msg_id $title, sys_log_list $err_lst, user_message $msg): string
    {
        global $mtr;
        $size = sys_log_list::display_limit($msg);
        $critical = $err_lst->critical(true);
        $more = $err_lst->critical(false);
        return $this->admin_split(
            $title,
            $critical->is_empty() ? '' : $critical->head($size)->display(),
            $more->is_empty() ? '' : $more->head($size)->display(),
            $more->count(),
            $mtr->txt(msg_id::ADMIN_NO_ERRORS));
    }

    /**
     * @param array $groups the failed logins grouped by the typed name (see sys_log_list::login_fail_groups)
     * @return string the html table of the failed logins or an empty string if there is none
     */
    private function admin_login_fail_table(array $groups): string
    {
        global $mtr;
        $html = new html_base();
        $result = '';
        if (count($groups) > 0) {
            $rows = $html->tr($html->th($mtr->txt(msg_id::ADMIN_HEAD_USER_NAME))
                . $html->th($mtr->txt(msg_id::ADMIN_HEAD_ATTEMPTS))
                . $html->th($mtr->txt(msg_id::ADMIN_HEAD_LAST_TRY)));
            foreach ($groups as $group) {
                $rows .= $html->tr($html->td($html->esc($group[sys_log_list::GROUP_NAME]))
                    . $html->td((string)$group[sys_log_list::GROUP_COUNT])
                    . $html->td($group[sys_log_list::GROUP_LAST]?->format(DateTimeInterface::ATOM) ?? ''));
            }
            $result = $html->tbl($rows);
        }
        return $result;
    }

    /**
     * one column of the admin dashboard with the critical entries shown directly and the other entries behind
     * a plus sign, which opens without javascript like a node of the settings tree
     *
     * @param msg_id $title the headline of the column
     * @param string $critical the html code of the critical entries or an empty string if there is none
     * @param string $more the html code of the not critical entries or an empty string if there is none
     * @param int $more_count the number of the not critical entries, which can be more than the shown entries
     * @param string $none the html code shown if the column has no entry at all
     * @return string the html code of the column
     */
    private function admin_split(msg_id $title, string $critical, string $more, int $more_count, string $none): string
    {
        global $mtr;
        // one debug line per finished column to see with '&debug=9' which column stops the admin page
        log_debug('admin column ' . $title->value . ' done', url_var::DEBUG_LEVEL_MAIN_STEP);
        $html = new html_base();
        $body = $critical;
        if ($body == '' and $more_count > 0) {
            $body = $mtr->txt(msg_id::ADMIN_NO_CRITICAL);
        } elseif ($body == '') {
            $body = $none;
        }
        if ($more_count > 0) {
            $summary = $more_count . ' ' . $mtr->txt(msg_id::ADMIN_NOT_CRITICAL);
            $body .= $html->details($summary, $more, styles::ADMIN_MORE);
        }
        return $this->admin_section($title, $body);
    }

    /**
     * @param msg_id $title the headline of the section
     * @param string $body the html code of the section
     * @return string the html code of one column of the admin dashboard
     */
    private function admin_section(msg_id $title, string $body): string
    {
        global $mtr;
        $html = new html_base();
        // the column limits its tables to its width, so that e.g. a long url does not widen the column
        return $html->div($html->text_h4($mtr->txt($title)) . $body, styles::ADMIN_COLUMN);
    }


    /*
     * process catch
     */

    /**
     * @param msg_id|null $ui_msg_code_id the message id of the text e.g. the explain text of a process catch page
     * @return string the translated text as a paragraph or an empty string if the component has no text
     */
    function text_explain(?msg_id $ui_msg_code_id): string
    {
        global $mtr;
        $result = '';
        if ($ui_msg_code_id != null) {
            $result = new html_base()->p($mtr->txt($ui_msg_code_id));
        }
        return $result;
    }

    /**
     * the name of the view as the page title and its description as the lead text, e.g. of a use
     * case page; the view of the page is in the request cache (see view_exe::show)
     *
     * @param int $msk_id the database id of the view that shows the component
     * @param data_object|null $cfg the request cache with the view of the page
     * @return string the html code of the title and the lead text or an empty string if the view is unknown
     */
    function view_title(int $msk_id, ?data_object $cfg): string
    {
        $result = '';
        $msk = $cfg?->msk;
        if ($msk != null and $msk->id() == $msk_id) {
            $html = new html_base();
            // the same heading as the phrase title, so the page title is bigger than its sections
            // the name and the description are user texts, so a tag in them is shown as text (stored xss)
            $result = $html->text_h2($html->esc($msk->name())) . $html->p($html->esc($msk->get_description()));
        }
        return $result;
    }

    /**
     * the title of a calculator page: the calculator label of the page phrase, or of the phrase it
     * is built from, else the phrase name, and the calculator hint as the lead text
     * (rule 6 of docs/llm/new_view_sample_pv_balance.md)
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg to report a problem of the load of the arguments
     * @param data_object|null $cfg the request cache with the calculator triples of the page
     * @return string the html code of the title or an empty string if the page has no phrase
     */
    function calculator_title(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg
    ): string
    {
        $result = '';
        if (($dbo instanceof word or $dbo instanceof triple) and $dbo->name() != '') {
            $html = new html_base();
            $calc = new calculator($dbo->phrase(), $cfg?->phr_lst ?? new phrase_list(), $cfg?->val_lst);
            // escape the user settable texts, because the title is shown as raw html;
            // a h4, because the use case style of style_html.css formats the h4 of the header
            $result = $html->block(html_base::H4, $html->esc($calc->title()));
            if ($calc->lead() != '') {
                $result .= $html->p($html->esc($calc->lead()));
            }
            if ($cfg != null) {
                $result .= new ui_list()->calculator_arguments($calc, $dbo, $cfg, $msg);
            }
        }
        return $result;
    }

    /**
     * the input panel of a calculator page (docs/llm/new_view_sample_pv_balance.md section 3.1):
     * the heading, the presets, the input fields and the save button in the inputs frame, then a collapsed
     * block with the assumptions that the calculator lists and after them the other values that
     * the results of the page use; the headings are the labels of the groups, else the default text
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg to report a problem of the load
     * @param data_object|null $cfg the request cache with the calculator triples and the values of the page
     * @param string $form_name the name of the save form that the fields join
     * @param string|int $msk_key the code id or the id of the view that the save shows again
     * @param array $url_arr the url parameters of the page with the entered numbers
     * @param bool $with_presets false for the page of a preset e.g. a scenario of the editor pdf,
     *                           which needs no link to the others
     * @return string the html code of the inputs or an empty string if the calculator has no input and no assumption
     */
    function calculator_input(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg,
        string                                                $form_name,
        string|int                                            $msk_key,
        array                                                 $url_arr,
        bool                                                  $with_presets = true
    ): string
    {
        global $mtr;
        $result = '';
        if (($dbo instanceof word or $dbo instanceof triple) and $cfg != null) {
            $html = new html_base();
            $list = new ui_list();
            $calc = new calculator($dbo->phrase(), $cfg->phr_lst, $cfg->val_lst);
            $inputs = $calc->items(triples::CALCULATOR_INPUT);
            $assumptions = $calc->items(triples::CALCULATOR_ASSUMPTION);
            if ($inputs != [] or $assumptions != []) {
                $heading = $calc->own_label($calc->group(triples::CALCULATOR_INPUT))
                    ?: $mtr->txt(msg_id::CALCULATOR_INPUTS);
                $result = $html->div($html->block(html_base::H2, $html->esc($heading))
                    . ($with_presets ? $list->calculator_presets($calc, $dbo, $cfg, $msg) : '')
                    . $list->calculator_fields($calc, $inputs, $dbo, $msg, $cfg, $form_name, $url_arr)
                    . $list->calculator_warnings($calc, $dbo, $cfg, $msg)
                    . $list->calculator_case_field($calc)
                    . $list->calculator_buttons($calc, $calc->group(triples::CALCULATOR_INPUT), $this->calculator_button_save($form_name, $msk_key, $dbo)),
                    styles::INPUTS);
                // also the inputs with a number, whose value may lack the page phrase e.g. the share price of the ABB share
                $listed = [...$list->calculator_number_names($calc, $inputs, $cfg, $msg),
                    ...array_map(fn($item) => $calc->item_phrase($item)?->name(), $assumptions)];
                $asm_form = $this->calculator_assumption_form($calc, $form_name);
                $asm_save = $this->calculator_assumption_save($calc, $form_name, $asm_form, $msk_key, $dbo);
                $fields = $list->calculator_fields($calc, $assumptions, $dbo, $msg, $cfg, $asm_form, $url_arr, true)
                    . $list->assumption_fields($dbo, $msg, $cfg, $asm_form, $url_arr, $listed)
                    . $list->calculator_buttons($calc, $calc->group(triples::CALCULATOR_ASSUMPTION), $asm_save);
                if ($fields != '') {
                    $summary = $calc->own_label($calc->group(triples::CALCULATOR_ASSUMPTION))
                        ?: $mtr->txt(msg_id::CALCULATOR_ASSUMPTIONS);
                    $result .= $html->details($html->esc($summary), $fields);
                }
            }
        }
        return $result;
    }

    /**
     * the title of the simple calculator page with the short texts of the page phrase and one argument box per side
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg to report a problem of the phrase types
     * @param data_object|null $cfg the request cache with the calculator triples of the page
     * @return string the html code of the title, with the title of the full page for a phrase without the short texts
     */
    function simple_calculator_title(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg
    ): string
    {
        $result = '';
        if (($dbo instanceof word or $dbo instanceof triple) and $dbo->name() != '' and $cfg != null) {
            $html = new html_base();
            $calc = new calculator($dbo->phrase(), $cfg->phr_lst, $cfg->val_lst);
            $page = $calc->simple_page();
            $lead = $calc->simple_hint($page);
            $result = $html->block(html_base::H4, $html->esc($calc->simple_label($page) ?: $calc->title()))
                . ($lead == '' ? '' : $html->p($html->esc($lead)))
                . new ui_list()->simple_arguments($calc, $dbo, $cfg, $msg);
        }
        return $result;
    }

    /**
     * the input panel of the simple calculator page of the server: links for the presets and the numbers of the
     * sliders, without a save (ui_list::simple_inputs)
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg to report a problem of the load
     * @param data_object|null $cfg the request cache with the calculator triples and the values of the page
     * @param array $url_arr the url parameters of the page with the numbers of a preset
     * @return string the html code of the inputs or an empty string if the simple page has none
     */
    function simple_calculator_input(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg,
        array                                                 $url_arr
    ): string
    {
        global $mtr;
        $result = '';
        if (($dbo instanceof word or $dbo instanceof triple) and $cfg != null) {
            $html = new html_base();
            $calc = new calculator($dbo->phrase(), $cfg->phr_lst, $cfg->val_lst);
            $inputs = new ui_list()->simple_inputs($calc, $dbo, $cfg, $url_arr, $msg);
            if ($inputs != '') {
                $heading = $calc->simple_label($calc->group(triples::CALCULATOR_INPUT))
                    ?: $mtr->txt(msg_id::CALCULATOR_INPUTS);
                $result = $html->block(html_base::H2, $html->esc($heading)) . $inputs;
            }
        }
        return $result;
    }

    /**
     * the result panel of the simple calculator page of the server with the link to the full page
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg to report a problem of the load or a stored result that differs
     * @param data_object|null $cfg the request cache with the calculator triples, the values and the results
     * @param array $url_arr the url parameters of the page with the numbers of a preset and url_var::JAVASCRIPT
     * @return string the html code of the results or an empty string for a phrase without a calculator
     */
    function simple_calculation_result(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg,
        array                                                 $url_arr
    ): string
    {
        global $mtr;
        $result = '';
        $calc = null;
        if (($dbo instanceof word or $dbo instanceof triple) and $cfg != null) {
            $calc = new calculator($dbo->phrase(), $cfg->phr_lst, $cfg->val_lst);
        }
        if ($calc?->is_calculator()) {
            $html = new html_base();
            $heading = $calc->simple_label($calc->group(triples::CALCULATOR_RESULT_COLUMN));
            // a user who has asked for the page of the server gets also the full page of the server
            $url = $this->calculator_url($dbo);
            if (($url_arr[url_var::JAVASCRIPT] ?? '') == url_var::FALSE) {
                $url = html_base::url_set_par($url, url_var::JAVASCRIPT, url_var::FALSE);
            }
            $more = $html->ref($url, $mtr->txt(msg_id::AND_MORE));
            $result = ($heading == '' ? '' : $html->block(html_base::H2, $html->esc($heading)))
                . new ui_list()->simple_results($calc, $dbo, $cfg, $url_arr, $msg)
                . $html->block(html_base::P, $more, styles::TEXT_CENTER);
        }
        return $result;
    }

    /**
     * @param word|triple $dbo the phrase of the page
     * @return string the url of the full calculator page of the phrase
     */
    private function calculator_url(word|triple $dbo): string
    {
        $msk = html_base::view_for_url(views::CALCULATOR);
        return new html_base()->page_url([url_var::MASK => $msk, url_var::ID => $dbo->phrase()->id()]);
    }

    /**
     * the button that saves the changed numbers of a calculator page and then shows the page again
     * (see frontend::action_calculator_save); a post form, because it changes data, which every
     * number field joins by its form attribute
     *
     * @param string $form_name the id of the form that the fields of the page join
     * @param string|int $msk_key the code id or the id of the view that the save shows again
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param string $label the text of the button e.g. "Save FX rates", '' for the translated "Save"
     * @return string the html code of the save form or an empty string if the component is shown on no page
     */
    private function calculator_button_save(
        string                                                $form_name,
        string|int                                            $msk_key,
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        string                                                $label = ''
    ): string
    {
        global $mtr;
        $result = '';
        // e.g. a preview of the component has no page to save
        if ($msk_key != '' and $msk_key != 0) {
            $html = new html_base();
            $page_vars = $html->form_hidden(url_var::MASK, (string)$msk_key);
            $page_vars .= $html->form_hidden(url_var::ID, (string)$this->process_catch_phrase_id($dbo));
            $page_vars .= $html->form_hidden(url_var::ACTION, url_var::ACTION_SAVE);
            $text = $label == '' ? $mtr->txt(msg_id::CALCULATOR_SAVE) : $label;
            // not button_bs, whose bootstrap column would cut the button to a twelfth of the form
            $button = $html->button($html->esc($text), html_base::INPUT_SUBMIT, styles::CALC_BUTTON_SAVE, url_var::POST_SUBMIT);
            $result = $html->form_post($form_name, $page_vars . $button);
        }
        return $result;
    }

    /**
     * @param calculator|null $calc the calculator reader of the page, null e.g. for the preview of the editor
     * @param string $form_name the id of the save form of the inputs, '' for a page without a save e.g. the pdf
     * @return string the id of the form that the assumption fields join: a form of their own if the assumptions have
     *                their own save button e.g. "Save FX rates", so that the save of the inputs does not send them,
     *                else the form of the inputs
     */
    private function calculator_assumption_form(?calculator $calc, string $form_name): string
    {
        $result = $form_name;
        $grp = $calc?->group(triples::CALCULATOR_ASSUMPTION);
        if ($form_name != '' and $grp != null and $calc->has_flag($grp, triples::CALCULATOR_SAVE)) {
            $result = $form_name . self::CALC_ASSUMPTION_FORM_SUFFIX;
        }
        return $result;
    }

    /**
     * @param calculator|null $calc the calculator reader of the page, null e.g. for the preview of the editor
     * @param string $form_name the id of the save form of the inputs
     * @param string $asm_form the id of the form of the assumption fields (calculator_assumption_form)
     * @param string|int $msk_key the code id or the id of the view that the save shows again
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @return string the html code of the own save form of the assumptions with the label of their save keyword e.g.
     *                "Save FX rates", '' if they join the form of the inputs
     */
    private function calculator_assumption_save(
        ?calculator                                           $calc,
        string                                                $form_name,
        string                                                $asm_form,
        string|int                                            $msk_key,
        db_object|type_object|combine_named|sandbox_list|null $dbo
    ): string
    {
        $result = '';
        if ($calc != null and $asm_form != $form_name) {
            $label = $calc->button_label($calc->group(triples::CALCULATOR_ASSUMPTION), triples::CALCULATOR_SAVE);
            $result = $this->calculator_button_save($asm_form, $msk_key, $dbo, $label);
        }
        return $result;
    }

    /**
     * the calculator editor of the page phrase (docs/llm/new_view_sample_pv_balance.md section 6):
     * the script builds the editor from the phrase data of the phrase, which the page embeds as
     * the seed, so that the editor starts without an api call; a selected formula is changed in the
     * formula editor, whose script and style are added before the script of the calculator editor,
     * so that the calculator editor can start it with its own hosts
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg with the requesting user and to report an api answer without the phrase data
     * @param data_object|null $cfg the request cache, which says if the phrase data may be read from the api
     * @param array $url_arr the url parameters of the editor page, which the login link returns to after a refused save
     * @param bool $is_simple true if the preview is the simple page (views::SIMPLE_CALCULATOR)
     * @return string the html code of the editor or an empty string if the page has no phrase or no javascript is allowed
     */
    function calculator_editor(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg,
        array                                                 $url_arr = [],
        bool                                                  $is_simple = false
    ): string
    {
        $result = '';
        $is_phrase = ($dbo instanceof word or $dbo instanceof triple);
        if ($is_phrase and $dbo->name() != '' and $this->calculator_uses_javascript($msg)) {
            $html = new html_base();
            $seed = $this->calculator_editor_seed($dbo->phrase(), $msg, $cfg);
            // the page preview is the calculator page, built by its script without a save, because a save of the preview would store a case
            $settings = $this->calculator_page_settings($dbo, null, '', '', $msg);
            if ($is_simple) {
                $settings[self::CALC_PAGE_SIMPLE] = $html->url_with_user($this->calculator_url($dbo));
            }
            // the session token, which the save of the editor sends to the api in the csrf header
            $result = $html->link_style(files::CALCULATOR_EDITOR_STYLE)
                . $html->link_style(files::FORMULA_EDITOR_STYLE)
                . $html->div('', styles::CALC_EDITOR, self::CALC_EDITOR_HOST_ID)
                . $html->form_session_token()
                . $html->script_data(self::CALC_EDITOR_SEED_ID, $seed)
                . $html->script_data(self::CALC_EDITOR_TYPES_ID, $this->calculator_editor_types($msg))
                . $html->script_data(self::CALC_EDITOR_TEXTS_ID, $this->calculator_editor_texts())
                // a save refused for the session links to the login, which returns to the editor (calculator_editor.js reloginHtml)
                . $html->script_data(self::CALC_EDITOR_LINKS_ID, [
                    self::CALC_EDITOR_LOGIN => $html->url_with_back($html->view_url(views::LOGIN), $url_arr),
                    self::CALC_EDITOR_DOCS => new markdown()->doc_url(markdown::DOC_CALCULATOR_JSON)])
                . $html->script_data(self::FORMULA_EDITOR_TEXTS_ID, $this->formula_editor_texts())
                . $html->script_data(self::CALC_PAGE_SETTINGS_ID, $settings)
                . $this->api_status_script()
                . $html->script_src(files::CALCULATOR_JSON_SCRIPT)
                . $html->script_src(files::FORMULA_EDITOR_SCRIPT)
                . $html->script_src(files::CALCULATOR_EDITOR_SCRIPT);
        }
        return $result;
    }

    /**
     * the table editor of the page phrase (docs/llm/frontend.md "The table editor"): the script builds
     * the editor and the table from the seed, so that the editor starts without an api call of the browser
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg with the requesting user and to report an api answer without the phrase data
     * @param data_object|null $cfg the request cache, which says if the phrase data may be read from the api
     * @return string the html code of the editor or an empty string if the page has no phrase or no javascript is allowed, so that the page of the server is shown
     */
    function table_editor(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg
    ): string
    {
        $result = '';
        $is_phrase = ($dbo instanceof word or $dbo instanceof triple);
        if ($is_phrase and $dbo->name() != '' and $cfg != null and $this->calculator_uses_javascript($msg)) {
            $html = new html_base();
            $seed = $this->calculator_editor_seed($dbo->phrase(), $msg, $cfg);
            // the session token, which the save of the editor sends to the api in the csrf header
            $result = $html->link_style(files::TABLE_EDITOR_STYLE)
                . $html->div('', '', self::TABLE_EDITOR_HOST_ID)
                . $html->form_session_token()
                . $html->script_data(self::CALC_EDITOR_SEED_ID, $seed)
                . $html->script_data(self::TABLE_EDITOR_TEXTS_ID, $this->table_editor_texts())
                . $html->script_data(self::TABLE_EDITOR_SETTINGS_ID, $this->table_editor_settings($dbo->phrase()))
                . $this->api_status_script()
                . $html->script_src(files::TABLE_EDITOR_SCRIPT);
        }
        return $result;
    }

    /**
     * @param phrase $phr the phrase of the page
     * @return array the names of the verbs, the own column keyword, the value words and the parameter
     *               keywords that the script links with and the urls of the save, the table and this page without javascript
     */
    private function table_editor_settings(phrase $phr): array
    {
        $html = new html_base();
        $table_url = [url_var::MASK => html_base::view_for_url(views::TABLE), url_var::ID => $phr->id()];
        $editor_url = [url_var::MASK => html_base::view_for_url(views::TABLE_EDITOR), url_var::ID => $phr->id()];
        $editor_url = $html->page_url($editor_url);
        // added afterwards, because page_url keeps only the vars that identify the page
        $no_js_url = html_base::url_set_par($editor_url, url_var::JAVASCRIPT, url_var::FALSE);
        return [
            self::TABLE_EDITOR_VERBS => self::TABLE_EDITOR_VERB_NAMES,
            self::TABLE_EDITOR_COLUMN => triples::TABLE_COLUMN,
            self::TABLE_EDITOR_WORDS => self::TABLE_EDITOR_WORD_NAMES,
            self::TABLE_EDITOR_KEYWORDS => triples::TABLE_EDITOR_KEYWORDS,
            self::TABLE_EDITOR_URLS => [
                'put' => $html->url_api(self::TABLE_EDITOR_PUT_ROUTE),
                'table' => $html->url_with_user($html->page_url($table_url)),
                'no_js' => $html->url_with_user($no_js_url),
            ],
        ];
    }

    /**
     * @return array the translated texts of the table editor by their message id: all messages with the
     *               table editor prefix and the calculator editor texts of the top bar, which both editors share
     */
    private function table_editor_texts(): array
    {
        $table_ids = $this->message_ids_by_prefix(self::TABLE_EDITOR_TEXT_PREFIX);
        $calc_ids = $this->message_ids_by_prefix(self::CALC_EDITOR_TEXT_PREFIX);
        return $this->message_texts([msg_id::SYSTEM_TITLE_TABLE_EDITOR, msg_id::CALCULATOR_SAVE, ...$calc_ids, ...$table_ids]);
    }

    /**
     * the formula editor of the page phrase: the script builds the expression of the selected formula
     * from the phrase data of the phrase with its results, which the page embeds as the seed like the
     * calculator editor, so that the editor starts without an api call; the script also fills the
     * hosts of the formula selector and the result compare if the view has these components
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg with the requesting user and to report an api answer without the phrase data
     * @param data_object|null $cfg the request cache, which says if the phrase data may be read from the api
     * @return string the html code of the editor or an empty string if the page has no phrase or no javascript is allowed
     */
    function formula_editor(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg
    ): string
    {
        $result = $this->formula_editor_host($dbo, $msg, self::FORMULA_EDITOR_HOST_ID);
        if ($result != '') {
            $html = new html_base();
            $seed = $this->calculator_editor_seed($dbo->phrase(), $msg, $cfg);
            // the session token, which the save of the editor sends to the api in the csrf header
            $result = $html->link_style(files::FORMULA_EDITOR_STYLE)
                . $result
                . $html->form_session_token()
                . $html->script_data(self::CALC_EDITOR_SEED_ID, $seed)
                . $html->script_data(self::FORMULA_EDITOR_TEXTS_ID, $this->formula_editor_texts())
                . $this->api_status_script()
                . $html->script_src(files::FORMULA_EDITOR_SCRIPT);
        }
        return $result;
    }

    /**
     * the formulas of the page phrase to select the formula that the formula editor shows;
     * the script of the formula editor fills the host, so the view needs the formula editor too;
     * not formula_selector, which is the formula select field of a component form
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg with the requesting user
     * @return string the empty host or an empty string if the page has no phrase or no javascript is allowed
     */
    function formula_editor_selector(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg
    ): string
    {
        return $this->formula_editor_host($dbo, $msg, self::FORMULA_SELECTOR_HOST_ID);
    }

    /**
     * the results of the page phrase until now against the results after the save of the formula
     * editor and the changes; the script of the formula editor fills the host
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg with the requesting user
     * @return string the empty host or an empty string if the page has no phrase or no javascript is allowed
     */
    function formula_result_compare(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg
    ): string
    {
        return $this->formula_editor_host($dbo, $msg, self::FORMULA_COMPARE_HOST_ID);
    }

    /**
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg with the requesting user
     * @param string $host_id the html id of the host e.g. FORMULA_SELECTOR_HOST_ID
     * @return string the empty host in which formula_editor.css nests its rules or an empty string
     *                if the page has no phrase or no javascript is allowed
     */
    private function formula_editor_host(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        string                                                $host_id
    ): string
    {
        $result = '';
        $is_phrase = ($dbo instanceof word or $dbo instanceof triple);
        if ($is_phrase and $dbo->name() != '' and $this->calculator_uses_javascript($msg)) {
            $html = new html_base();
            $result = $html->div('', styles::FORMULA_EDITOR, $host_id);
        }
        return $result;
    }

    /**
     * the verbs and the unit and scaling phrases of the type lists in the format of the typeLists
     * api, so that the editor finds the id of a verb and knows a unit without an api call; only these
     * with their id and name, because the whole typeLists answer is much larger than the page
     *
     * @param user_message $msg with the requesting user to read the phrase types
     * @return array the verbs and the unit phrases of the frontend type cache
     *               e.g. ["verbs" => [["id" => 2, "name" => "is a"], ...], "system_phrases" => [["id" => 28, "name" => "kg"], ...]]
     */
    private function calculator_editor_types(user_message $msg): array
    {
        global $ui_sys;
        $vrb_lst = [];
        foreach ($ui_sys?->typ_lst_cache?->vrb?->lst() ?? [] as $vrb) {
            $vrb_lst[] = [json_fields::ID => $vrb->id(), json_fields::NAME => $vrb->name()];
        }
        // keyed by the name, because the editor knows a unit by its name only
        $unit_lst = [];
        $sys_lst = $ui_sys?->typ_lst_cache?->phr_sys;
        foreach ($sys_lst?->lst() ?? [] as $phr) {
            if ($phr->is_shown_unit($msg)) {
                $unit_lst[$phr->name()] = [json_fields::ID => $phr->id(), json_fields::NAME => $phr->name()];
            }
        }
        return [
            api::JSON_LIST_VERBS => $vrb_lst,
            api::JSON_LIST_SYSTEM_PHRASES => array_values($unit_lst)
        ];
    }

    /**
     * @param phrase $phr the phrase of the page e.g. example PV installation
     * @param user_message $msg with the requesting user and to report an api answer without the phrase data
     * @param data_object|null $cfg the request cache; offline e.g. in a unit test no api is called
     * @return array the phrase data of the phrase as the phraseData api sends it, empty if offline
     */
    private function calculator_editor_seed(phrase $phr, user_message $msg, ?data_object $cfg): array
    {
        $result = [];
        if ($cfg != null and $cfg->online) {
            $phd = new phrase_data();
            $result = $this->seed_without_own_estimates($phd->load_from_walk($phr, $msg));
        }
        return $result;
    }

    /**
     * the seed without the source "my estimates", because it is only the stand-in source of a user value and
     * the page shows such a value as assumed (value::has_external_source); so the seed of the page is the same
     * with and without a value of the user
     *
     * @param array $seed the phraseData answer of the page phrase
     * @return array the answer without the source "my estimates" in the sources and in the values
     */
    function seed_without_own_estimates(array $seed): array
    {
        $names = [];
        foreach ($seed[json_fields::SOURCES] ?? [] as $key => $src) {
            if (($src[json_fields::CODE_ID] ?? '') == sources::TRUST_ME_BRO_CODE) {
                $names[] = $src[json_fields::NAME] ?? '';
                unset($seed[json_fields::SOURCES][$key]);
            }
        }
        if ($names != []) {
            $seed[json_fields::SOURCES] = array_values($seed[json_fields::SOURCES]);
            foreach ($seed[json_fields::VALUES] ?? [] as $key => $val) {
                if (in_array($val[json_fields::SOURCE] ?? '', $names)) {
                    unset($seed[json_fields::VALUES][$key][json_fields::SOURCE]);
                }
            }
        }
        return $seed;
    }

    /**
     * the result panel of a calculator page (docs/llm/new_view_sample_pv_balance.md section 3.1):
     * the label of the result columns as the heading, the main table and then a collapsed block
     * with the detail tables, the notes of the formulas and the numbered sources; the summary of
     * the block is the label of the detail tables, else the default text
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg to report a problem of the load or a stored result that differs
     * @param data_object|null $cfg the request cache with the calculator triples, the values and the results of the page
     * @param bool $filled true to calculate the cells of the sensitivity table e.g. for the server page and a pdf,
     *                     which have no script to fill them
     * @param string $form_name the save form that the number fields of an editable detail column join, '' e.g. for a
     *                          pdf, which shows the numbers
     * @return string the html code of the results or an empty string if the calculator has no result
     */
    function calculation_result(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg,
        bool                                                  $filled = false,
        string                                                $form_name = ''
    ): string
    {
        global $mtr;
        $result = '';
        $calc = null;
        if (($dbo instanceof word or $dbo instanceof triple) and $cfg != null) {
            $calc = new calculator($dbo->phrase(), $cfg->phr_lst, $cfg->val_lst);
        }
        // a phrase without calculator triples loads no result, because it shows none
        if ($calc?->is_calculator()) {
            $html = new html_base();
            $list = new ui_list();
            $lst = $list->html_step(ui_list::STEP_CALC_NUMBERS, fn() => $list->calculator_numbers($dbo, $cfg, $msg));
            $table = $list->html_step(ui_list::STEP_CALC_TABLE,
                fn() => $list->calculation_table($calc, $dbo, $lst, $cfg, $msg));
            if ($table != '') {
                $heading = $calc->own_label($calc->group(triples::CALCULATOR_RESULT_COLUMN));
                $result = ($heading == '' ? '' : $html->block(html_base::H2, $html->esc($heading))) . $table;
            }
            // the numbers of the sensitivity table only if no script fills them, because each cell calculates the
            // page again; calculator_json.js fills them, but the script of the server page (calculator.js) does not
            $sensitivity = $list->html_step(ui_list::STEP_CALC_SENSITIVITY, fn() => $filled
                ? $list->calculator_sensitivity_filled($calc, $dbo, $cfg, $lst, $msg)
                : $list->calculator_sensitivity($calc));
            $verdict = $list->html_step(ui_list::STEP_CALC_VERDICT,
                fn() => $list->calculator_verdict($calc, $dbo, $cfg, $lst, $msg));
            $result = $verdict . $result . $sensitivity;
            $result .= $list->html_step(ui_list::STEP_CALC_PAGE_CHECK, fn() => $list->calculator_check($calc, $lst, $cfg, $msg))
                . $list->html_step(ui_list::STEP_CALC_DIAGRAMS, fn() => $list->calculator_diagrams($calc, $lst, $msg))
                . $list->html_step(ui_list::STEP_CALC_DETAILS,
                    fn() => $list->calculation_detail_tables($calc, $dbo, $lst, $msg, true, $form_name))
                . $list->calculator_notes($calc)
                . $list->calculator_imports($calc);
            $notes = $list->html_step(ui_list::STEP_CALC_NOTES,
                fn() => $list->formula_notes($dbo, $msg, $cfg) . $list->calculator_notes($calc, true));
            $more = $list->html_step(ui_list::STEP_CALC_DETAILS,
                    fn() => $list->calculation_detail_tables($calc, $dbo, $lst, $msg, false, $form_name))
                . ($notes == '' ? '' : $html->div($notes, styles::CALC_NOTES))
                . $list->html_step(ui_list::STEP_CALC_SOURCES, fn() => $list->calculator_sources($calc, $dbo, $msg, $cfg));
            if ($more != '') {
                $summary = $calc->own_label($calc->group(triples::CALCULATOR_DETAIL_TABLE))
                    ?: $mtr->txt(msg_id::CALCULATOR_DETAILS);
                $result .= $html->details($html->esc($summary), $html->div($more, styles::CALC_MORE));
            }
            // the only page with javascript: it repeats the calculation when an input changes
            if ($this->calculator_uses_javascript($msg)) {
                $result .= $list->html_step(ui_list::STEP_CALC_SCRIPT, fn() => $this->calculator_page_data($cfg, $msg)
                    . $list->calculator_script($calc, $dbo, $lst, $cfg, $msg));
            }
        }
        return $result;
    }

    /**
     * the phraseData answer of the page and the verbs and units of the type cache with the html ids
     * of the editor, so that one script can build the editor preview and the calculator page
     *
     * @param data_object $cfg the request cache with the phraseData answer of the page
     * @param user_message $msg with the requesting user to read the phrase types
     * @return string the html code of the seed and of the types as json data
     */
    private function calculator_page_data(data_object $cfg, user_message $msg): string
    {
        $html = new html_base();
        return $html->script_data(self::CALC_EDITOR_SEED_ID, $this->seed_without_own_estimates($cfg->page_data))
            . $html->script_data(self::CALC_EDITOR_TYPES_ID, $this->calculator_editor_types($msg));
    }

    /**
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the object of the page
     * @param data_object|null $cfg the request cache with the values of the page
     * @return string the style with the result panel width of the calculator page, empty for the standard width
     */
    function calculator_result_width_style(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        ?data_object                                          $cfg
    ): string
    {
        $result = '';
        if (($dbo instanceof word or $dbo instanceof triple) and $cfg != null) {
            $width = new ui_list()->result_width($dbo->phrase(), $cfg->val_lst);
            if ($width > 0) {
                $rule = '.' . view_styles::USE_CASE . '{' . styles::CALC_RESULT_WIDTH_VAR . ':' . $width . 'px}';
                $result = new html_base()->block(html_base::STYLE, $rule);
            }
        }
        return $result;
    }

    /**
     * the calculator page that the browser builds from the phraseData answer of the page
     * (docs/llm/frontend.md "Javascript only for the calculator"): the empty host, the answer as the
     * seed, the verbs and units of the type cache, the settings of the page and the script; without
     * javascript for the calculator nothing, because the page has no html of its own
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg with the requesting user to read the phrase types
     * @param data_object|null $cfg the request cache with the phraseData answer of the page
     * @param string $form_name the id of the save form that the fields of the page join
     * @param string|int $msk_key the code id or the id of the view that the save shows again
     * @return string the html code of the host, the json data and the script
     */
    function calculator_json(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg,
        string                                                $form_name,
        string|int                                            $msk_key
    ): string
    {
        $result = '';
        if ($this->is_javascript_calculator($dbo, $msg, $cfg)) {
            $html = new html_base();
            $calc = new calculator($dbo->phrase(), $cfg->phr_lst, $cfg->val_lst);
            $settings = $this->calculator_page_settings($dbo, $calc, $form_name, $msk_key, $msg);
            // the host is the use case page itself, so that it has the width of the page of the server
            $result = $html->div('', view_styles::USE_CASE, self::CALC_PAGE_HOST_ID)
                . $this->calculator_page_data($cfg, $msg)
                . $html->script_data(self::CALC_PAGE_SETTINGS_ID, $settings)
                . $this->api_status_script()
                . $html->script_src(files::CALCULATOR_JSON_SCRIPT);
        }
        return $result;
    }

    /**
     * the simple calculator page that the browser builds with the script and the data of the calculator page, but
     * without a save
     *
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the phrase of the page
     * @param user_message $msg with the requesting user to read the phrase types
     * @param data_object|null $cfg the request cache with the phraseData answer of the page
     * @return string the html code of the host, the json data and the script
     */
    function simple_calculator_json(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg
    ): string
    {
        $result = '';
        if ($this->is_javascript_calculator($dbo, $msg, $cfg)) {
            $html = new html_base();
            $settings = $this->calculator_page_settings($dbo, null, '', '', $msg);
            $settings[self::CALC_PAGE_SIMPLE] = $html->url_with_user($this->calculator_url($dbo));
            $result = $html->div('', view_styles::USE_CASE_SIMPLE, self::CALC_PAGE_HOST_ID)
                . $this->calculator_page_data($cfg, $msg)
                . $html->script_data(self::CALC_PAGE_SETTINGS_ID, $settings)
                . $html->script_src(files::CALCULATOR_JSON_SCRIPT);
        }
        return $result;
    }

    /**
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the object of the page
     * @param user_message $msg to report a problem of the config value
     * @param data_object|null $cfg the request cache with the calculator triples of the page
     * @return bool true if the browser builds the page: the page shows a phrase with calculator
     *              triples and config.yaml allows javascript for the calculator
     */
    private function is_javascript_calculator(
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        user_message                                          $msg,
        ?data_object                                          $cfg
    ): bool
    {
        $result = false;
        if (($dbo instanceof word or $dbo instanceof triple) and $cfg != null) {
            $calc = new calculator($dbo->phrase(), $cfg->phr_lst, $cfg->val_lst);
            $result = ($calc->is_calculator() and $this->calculator_uses_javascript($msg));
        }
        return $result;
    }

    /**
     * @param word|triple $dbo the phrase of the page
     * @param calculator|null $calc the calculator reader of the page, null for the preview of the editor, which saves nothing
     * @param string $form_name the id of the save form that the fields of the page join
     * @param string|int $msk_key the code id or the id of the view that the save shows again
     * @param user_message $msg to report a problem of the unit lookup
     * @return array the number format of the user, the id and the html of the save form and of the
     *               own save form of the assumptions, the translated texts of the page by their
     *               message id, the names of the keywords, the verbs and the phrase types and the
     *               unit conversions of the system formulas
     */
    private function calculator_page_settings(
        word|triple  $dbo,
        ?calculator  $calc,
        string       $form_name,
        string|int   $msk_key,
        user_message $msg
    ): array
    {
        global $ui_sys;
        $asm_form = $this->calculator_assumption_form($calc, $form_name);
        return [
            self::CALC_PAGE_FORMAT => new ui_list()->calculator_number_format($msg),
            self::CALC_PAGE_FORM => $form_name,
            self::CALC_PAGE_SAVE => $this->calculator_button_save($form_name, $msk_key, $dbo),
            self::CALC_PAGE_ASSUMPTION_FORM => $asm_form,
            self::CALC_PAGE_ASSUMPTION_SAVE => $this->calculator_assumption_save($calc, $form_name, $asm_form, $msk_key, $dbo),
            self::CALC_PAGE_REPORT => new ui_list()->calculator_report_url($dbo->phrase()->id()),
            self::CALC_PAGE_TEXTS => $this->message_texts(self::CALC_PAGE_TEXT_IDS),
            self::CALC_PAGE_KEYWORDS => self::CALC_PAGE_KEYWORD_NAMES,
            self::CALC_PAGE_VERBS => $this->calculator_type_names($ui_sys?->typ_lst_cache?->vrb, self::CALC_PAGE_VERB_CODE_IDS),
            self::CALC_PAGE_PHRASE_TYPES => $this->calculator_type_names($ui_sys?->typ_lst_cache?->phr_typ, self::CALC_PAGE_PHRASE_TYPE_CODE_IDS),
            self::CALC_PAGE_CONVERSIONS => new number_format()->unit_conversions($msg),
            self::CALC_PAGE_UNIT_URL => [
                self::CALC_PAGE_UNIT_URL_WORD => new html_base()->url_back(views::WORD),
                self::CALC_PAGE_UNIT_URL_TRIPLE => new html_base()->url_back(views::TRIPLE),
                self::CALC_PAGE_UNIT_URL_USER => $ui_sys?->usr?->id_for_url() ?? 0,
            ],
        ];
    }

    /**
     * @return array the translated texts of the calculator editor by their message id: all messages with the
     *               editor prefix and the texts of the calculator page, which the preview of the editor shows too
     */
    private function calculator_editor_texts(): array
    {
        $editor_ids = $this->message_ids_by_prefix(self::CALC_EDITOR_TEXT_PREFIX);
        return $this->message_texts(array_merge(self::CALC_PAGE_TEXT_IDS, self::CALC_EDITOR_TEXT_IDS, $editor_ids));
    }

    /**
     * @return array the translated texts of the formula editor by their message id, which the formula editor
     *               view and the calculator editor, which starts the formula editor itself, embed
     */
    private function formula_editor_texts(): array
    {
        $editor_ids = $this->message_ids_by_prefix(self::FORMULA_EDITOR_TEXT_PREFIX);
        return $this->message_texts(array_merge(self::FORMULA_EDITOR_TEXT_IDS, $editor_ids));
    }

    /**
     * @param string $prefix the start of the message ids of a script e.g. self::FORMULA_EDITOR_TEXT_PREFIX
     * @return array the message ids that start with the prefix, so that a new text of a script needs no list
     */
    private function message_ids_by_prefix(string $prefix): array
    {
        return array_filter(msg_id::cases(), fn(msg_id $txt_id) => str_starts_with($txt_id->value, $prefix));
    }

    /**
     * @return string the html code that loads the script of the status lines of a slow api call with its texts,
     *                before the scripts of a page that call the api, which use it (script/api_status.js)
     */
    function api_status_script(): string
    {
        $html = new html_base();
        return $html->script_data(self::API_STATUS_TEXTS_ID, $this->message_texts([msg_id::PAGE_LOADING_SECONDS]))
            . $html->script_src(files::API_STATUS_SCRIPT);
    }

    /**
     * @param array $txt_ids the message ids of the texts that a script shows e.g. self::CALC_PAGE_TEXT_IDS
     * @return array the translated text by its message id, so that a script shows the language of the user
     */
    private function message_texts(array $txt_ids): array
    {
        global $mtr;
        $texts = [];
        foreach ($txt_ids as $txt_id) {
            $texts[$txt_id->value] = $mtr->txt($txt_id);
        }
        return $texts;
    }

    /**
     * @param type_list|null $lst the verbs or the phrase types of the type cache
     * @param array $code_ids the code ids by the key that the calculator page script reads
     * @return array the name of each type by its key, because the seed names a verb or a phrase type
     *               by its name e.g. "has a" or "measure unit"
     */
    private function calculator_type_names(?type_list $lst, array $code_ids): array
    {
        $result = [];
        foreach ($code_ids as $key => $code_id) {
            $typ = $lst?->get_by_code_id($code_id);
            $result[$key] = $typ?->name() ?? '';
        }
        return $result;
    }

    /**
     * @param user_message $msg to report a problem of the config value
     * @return bool true if config.yaml allows javascript for the calculator pages (user > default >
     *              frontend > use javascript > for calculator), the default of config.yaml if the value is missing
     */
    private function calculator_uses_javascript(user_message $msg): bool
    {
        global $ui_sys;
        $default = (int)shared_config::DEFAULT_CALCULATOR_JAVASCRIPT;
        $flag = $ui_sys?->cfg?->get_by([triples::USE_JAVASCRIPT, triples::FOR_CALCULATOR], $msg, $default) ?? $default;
        return (bool)(float)$flag;
    }

    /**
     * the input fields of a process catch page or of one of its tabs; a placeholder with the name of
     * the component until the fields are read from the field triples of the question phrase
     *
     * @param string $cmp_name the name of the component that names the page or the tab of the fields
     * @param string|null $cmp_code_id the code id of the component that names the tab of the fields
     *                                 e.g. components::PROCESS_CATCH_DETAIL_TAB_TWO_FIELDS or null on a page without tabs
     * @param array $url_arr the url vars of the page with the selected tab
     * @return string the html code of the fields or an empty string if the fields belong to a tab that is not selected
     */
    function process_catch_fields(
        string                                                $cmp_name,
        ?string                                               $cmp_code_id,
        array                                                 $url_arr,
        db_object|type_object|combine_named|sandbox_list|null $dbo = null,
        ?data_object                                          $dto = null,
        string                                                $form_name = '',
        user_message                                          $msg = new user_message()
    ): string
    {
        global $mtr;
        $result = '';
        $nbr = $this->process_catch_tab_nbr($cmp_code_id);
        // the fields of a tab are only shown if the tab is selected, so the page shows one tab at a time
        if ($nbr == 0 or $nbr == $this->process_catch_tab_selected($url_arr)) {
            $html = new html_base();
            $result = new ui_list()->input_fields($dbo, $msg, $dto, $form_name, $url_arr);
            // a page whose phrase has no field yet says so instead of showing nothing
            if ($result == '') {
                $result = $html->p($mtr->txt(msg_id::PROCESS_CATCH_FIELDS_PENDING) . ' ' . $html->esc($cmp_name));
            }
        }
        return $result;
    }

    /**
     * one tab of a process catch page: the selected tab as text and every other tab as a link to the
     * same page and question phrase with the tab selected, so the page needs no javascript
     *
     * @param string|null $cmp_code_id the code id of the tab component e.g. components::PROCESS_CATCH_DETAIL_TAB_TWO
     * @param string $msk_code_id the code id of the process catch page that shows the tab
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the question phrase of the page
     * @param array $url_arr the url vars of the page with the selected tab
     * @return string the html code of the tab or an empty string if the component names no tab
     */
    function process_catch_tab(
        ?string                                               $cmp_code_id,
        string                                                $msk_code_id,
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        array                                                 $url_arr
    ): string
    {
        global $mtr;
        $result = '';
        $nbr = $this->process_catch_tab_nbr($cmp_code_id);
        if ($nbr > 0) {
            $html = new html_base();
            $label = $mtr->txt(self::PROCESS_CATCH_TABS[$nbr - 1]);
            if ($nbr == $this->process_catch_tab_selected($url_arr)) {
                $result = $html->span($html->esc($label), styles::PROCESS_CATCH_TAB_SELECTED);
            } else {
                $url = $html->url_back_as_named($msk_code_id, $this->process_catch_phrase_id($dbo), [],
                    url_var::TAB . url_var::EQ . $nbr);
                $result = $html->ref($url, $label, '', styles::PROCESS_CATCH_TAB);
            }
        }
        return $result;
    }

    /**
     * @param string $msk_code_id the code id of the process catch page that shows the button
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the question phrase of the page
     * @return string the html code of the button that opens the next page or an empty string on the last page
     */
    function process_catch_button_next(
        string                                                $msk_code_id,
        db_object|type_object|combine_named|sandbox_list|null $dbo
    ): string
    {
        return $this->process_catch_button(views::PROCESS_CATCH_NEXT, msg_id::SYSTEM_BUTTON_NEXT,
            styles::PROCESS_CATCH_BUTTON_NEXT, $msk_code_id, $dbo);
    }

    /**
     * @param string $msk_code_id the code id of the process catch page that shows the button
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the question phrase of the page
     * @return string the html code of the button that opens the page before or an empty string on the first page
     */
    function process_catch_button_back(
        string                                                $msk_code_id,
        db_object|type_object|combine_named|sandbox_list|null $dbo
    ): string
    {
        return $this->process_catch_button(views::PROCESS_CATCH_BACK, msg_id::SYSTEM_BUTTON_BACK,
            styles::PROCESS_CATCH_BUTTON_BACK, $msk_code_id, $dbo);
    }

    /**
     * the button that shows the process catch page again with the entered values e.g. to calculate the
     * result with the changed assumptions; a form submit, because only a submit sends the inputs
     *
     * @param msg_id $label the text of the button e.g. msg_id::PROCESS_CATCH_BUTTON_REFRESH
     * @param string $form_name the id of the form that the inputs of the page join e.g. the code id of the page
     * @param string $msk_code_id the code id of the process catch page that is shown again
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the question phrase of the page
     * @param array $url_arr the url vars of the page with the selected tab, which the refresh keeps if the user has selected one
     * @return string the html code of the button or an empty string if the component is shown on no page
     */
    function process_catch_button_refresh(
        msg_id                                                $label,
        string                                                $form_name,
        string|int                                            $msk_key,
        db_object|type_object|combine_named|sandbox_list|null $dbo,
        array                                                 $url_arr
    ): string
    {
        global $mtr;
        $result = '';
        // e.g. a preview of the component has no page to show again
        if ($msk_key != '' and $msk_key != 0) {
            $html = new html_base();
            $page_vars = $html->form_hidden(url_var::MASK, (string)$msk_key);
            $page_vars .= $html->form_hidden(url_var::ID, (string)$this->process_catch_phrase_id($dbo));
            // the tab is only kept if the user has selected one, so a page without tabs gets no tab var
            if (array_key_exists(url_var::TAB, $url_arr)) {
                $page_vars .= $html->form_hidden(url_var::TAB, (string)$this->process_catch_tab_selected($url_arr));
            }
            $button = $html->button($html->esc($mtr->txt($label)), html_base::INPUT_SUBMIT,
                styles::PROCESS_CATCH_BUTTON_REFRESH);
            $result = $html->form_get($form_name, $page_vars . $button);
        }
        return $result;
    }

    /**
     * the input of a place by its name or postal code; it joins the form of the refresh button by the
     * form attribute, so the entered place is shown again after the refresh
     *
     * @param msg_id $label the label of the input e.g. msg_id::GEOLOCATOR_LABEL
     * @param string $form_name the id of the form that sends the input e.g. the code id of the page
     * @param array $url_arr the url vars of the page with the place entered before
     * @return string the html code of the place input with its label
     */
    function geolocator(msg_id $label, string $form_name, array $url_arr): string
    {
        $place = $url_arr[url_var::PLACE] ?? '';
        return new html_base()->form_field(url_var::PLACE, $label, $place, form_name: $form_name);
    }

    /**
     * the button that opens the next or the page before of a process catch for the same question phrase
     *
     * @param array $targets the page that the button opens by the code id of the page e.g. views::PROCESS_CATCH_NEXT
     * @param msg_id $label the text of the button e.g. msg_id::SYSTEM_BUTTON_NEXT
     * @param string $style the css class of the button e.g. styles::PROCESS_CATCH_BUTTON_NEXT
     * @param string $msk_code_id the code id of the process catch page that shows the button
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the question phrase of the page
     * @return string the html code of the button or an empty string if the page has no page to open
     */
    private function process_catch_button(
        array                                                 $targets,
        msg_id                                                $label,
        string                                                $style,
        string                                                $msk_code_id,
        db_object|type_object|combine_named|sandbox_list|null $dbo
    ): string
    {
        global $mtr;
        $result = '';
        // e.g. the result page has no next page, so a misplaced next button is not shown
        if (array_key_exists($msk_code_id, $targets)) {
            $html = new html_base();
            $url = $html->url_back_as_named($targets[$msk_code_id], $this->process_catch_phrase_id($dbo));
            $result = $html->ref($url, $mtr->txt($label), '', $style);
        }
        return $result;
    }

    /**
     * @param string|null $cmp_code_id the code id of a tab component or of the fields of a tab
     * @return int the number of the tab starting with 1 or 0 if the component belongs to no tab
     */
    private function process_catch_tab_nbr(?string $cmp_code_id): int
    {
        return components::PROCESS_CATCH_TAB_NBR[$cmp_code_id ?? ''] ?? 0;
    }

    /**
     * @param array $url_arr the url vars of the page
     * @return int the number of the tab that the url selects or the first tab if the url selects none or an unknown tab
     */
    private function process_catch_tab_selected(array $url_arr): int
    {
        $result = (int)($url_arr[url_var::TAB] ?? self::PROCESS_CATCH_TAB_DEFAULT);
        // e.g. an edited link with tab 9 would else hide the fields of every tab
        if ($result < 1 or $result > count(self::PROCESS_CATCH_TABS)) {
            $result = self::PROCESS_CATCH_TAB_DEFAULT;
        }
        return $result;
    }

    /**
     * @param db_object|type_object|combine_named|sandbox_list|null $dbo the question phrase of a process catch page
     * @return int the phrase id that selects the question phrase in the url, which is negative for a triple
     */
    private function process_catch_phrase_id(db_object|type_object|combine_named|sandbox_list|null $dbo): int
    {
        $result = 0;
        if ($dbo instanceof word or $dbo instanceof triple) {
            $result = $dbo->phrase()->id();
        }
        return $result;
    }

}
