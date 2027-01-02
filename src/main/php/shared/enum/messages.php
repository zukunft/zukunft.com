<?php

/*

    shared/enum/messages.php - enum of the user message ids and the text in the default language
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

    Copyright (c) 1995-2025 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\shared\enum;

use ValueError;

enum messages: string
{

    /*
     * GENERAL TARGET:
     * use the most specific const name so that the translation can be specific
     *
     * the const names start with
     * INFO_* for information only messages without a variable
     * WARN_* for warning messages without a variable
     * ERR_* for error messages without a variable
     * VAR_* for variable names or makers
     * SYSTEM_* for parts of fixed system pages
     * FORM_* for form parts used by the system
     * FORM_TITLE_* for the form title that is translated
     * FORM_SUB_TITLE_* for the form sub titles that is translated
     * FORM_FIELD_* for the test input form field label of that is translated
     * FORM_SELECT_* (ex LABEL_*) for the form field label of that is translated
     *
     * to be renamed / deprecated
     * MISSING_* to WARN_MISSING_*
     *
     *
     * the prefix naming convention for the translations is
     * page_title_* for the main titles of fixed system pages
     * form_title_* for the main titles of the system forms
     * system_title_* for subtitles of system forms that might be used also in user views
     * form_field_* for normal input fields of system forms
     * form_select_* for select input fields of system forms
     *
     * TODO Prio 2
     * - rename system_form_* to form_field_*
     *
     * the const name may have a different name order for easier code reading
     * e.g. URL_FORM_FIELD for 'form_field_url'
     * use LABEL_* const only for fallback
    */

    // the message types that defines what needs to be done next
    const int FATAL = -4;
    const int ERROR = -3;
    const int NOK = -2;
    const int WARNING = -1;
    const int INFO = 0;
    const int OK = 1;
    const int YES_NO = 2;
    const int CONFIRM_CANCEL = 3;

    // start and end maker for message id within a text to allow changing the order of vars within a message
    const string VAR_START = 'z$';
    const string VAR_END = '$z';

    // to use the var makers without
    const string VAR_ESC_START = '\z$';
    const string VAR_ESC_END = '\$z';
    const string VAR_TEMP_START = '\zTemp$';
    const string VAR_TEMP_END = '\Temp$z';
    const string VAR_TEMP_VAR = 'VarPrefix';

    // var names
    // the id of a sandbox object
    const string VAR_ID = 'VarObjId';
    // the id of the compare sandbox object
    const string VAR_ID_CHK = 'VarObjIdCheck';
    // the name of a sandbox object
    const string VAR_NAME = 'VarObjName';
    // the list of names e.g. the reserved names that should not be used
    const string VAR_NAME_LIST = 'VarObjNameList';
    // the name of the compare sandbox object
    const string VAR_NAME_CHK = 'VarObjNameCheck';
    // the database field name of a sandbox object used to report a field difference
    const string VAR_FIELD_NAME = 'VarFieldName';
    // the description of a sandbox object using dsp_id()
    const string VAR_SANDBOX_NAME = 'VarSandboxName';
    // the name of a word
    const string VAR_WORD_NAME = 'VarWordName';
    // the name of a triple
    const string VAR_TRIPLE_NAME = 'VarTripleName';
    // the name of the source object of a link
    const string VAR_NAME_FROM = 'VarFromName';
    // the name of the destination object of a link
    const string VAR_NAME_TO = 'VarToName';
    // to describe the side of a link so either from or to
    const string VAR_SIDE = 'VarToSide';
    // the name of a phrase
    const string VAR_PHRASE_NAME = 'VarPhraseName';
    // the name of a term
    const string VAR_TERM_NAME = 'VarTermName';
    // the name of a view
    const string VAR_VIEW_NAME = 'VarViewName';
    // the user/owner of an object
    const string VAR_USER = 'VarUser';
    // the user/owner of a compare object
    const string VAR_USER_CHK = 'VarUserCheck';
    // the name of a user
    const string VAR_USER_NAME = 'VarUserName';
    // the name of the pod e.g. of the admin dashboard subtitle
    const string VAR_POD_NAME = 'VarPodName';
    // a formatted date and time e.g. of the creation of a page
    const string VAR_TIME = 'VarTime';
    // the name, profile and permissions of a user
    const string VAR_USER_PROFILE = 'VarUserProfile';
    // the name of a user of a list
    const string VAR_USER_LIST_NAME = 'VarUserListName';
    // the name of a sandbox object
    const string VAR_TYPE = 'VarObjType';
    // the name of the compare sandbox object
    const string VAR_TYPE_CHK = 'VarObjTypeCheck';
    // the id of a value object
    const string VAR_VAL_ID = 'VarValueId';
    // the numeric, time, text or geo value of a value
    const string VAR_VALUE = 'VarValue';
    // the numeric, time, text or geo value of a compare value
    const string VAR_VALUE_CHK = 'VarValueCheck';
    // the real number of values
    const string VAR_VALUE_COUNT = 'VarValueCount';
    // the expected number of values
    const string VAR_VALUE_COUNT_CHK = 'VarValueCountCheck';
    // a list of values
    const string VAR_VALUE_LIST = 'VarValueList';
    // the phrase group naming of a value
    const string VAR_GROUP = 'VarGroup';
    // the phrase group naming of a compare value
    const string VAR_GROUP_CHK = 'VarGroupCheck';
    // the source of a value
    const string VAR_SOURCE = 'VarSource';
    // the source of a compare value
    const string VAR_SOURCE_CHK = 'VarSourceCheck';
    const string VAR_SYMBOL = 'VarSymbol';
    // the symbol of a compare value
    const string VAR_SYMBOL_CHK = 'VarSymbolCheck';
    const string VAR_FORMULA_CHK = 'VarFormulaCheck';
    // the name of a class
    const string VAR_CLASS_NAME = 'VarClassName';
    // the name of a function
    const string VAR_FUNCTION_NAME = 'VarFunctionName';
    // value how many times the object is referenced
    const string VAR_USAGE = 'VarUsage';
    // the search pattern used to select a list of terms, words, ...
    const string VAR_PATTERN = 'VarPattern';
    // the share permission of a sandbox object
    const string VAR_SHARE = 'VarShare';
    // the share permission of the compare sandbox object
    const string VAR_SHARE_CHK = 'VarShareCheck';
    // the change protection of a sandbox object
    const string VAR_PROTECT = 'VarProtect';
    // the change protection of the compare sandbox object
    const string VAR_PROTECT_CHK = 'VarProtectCheck';
    // the exclusion status of a sandbox object
    const string VAR_EXCLUDE = 'VarExclude';
    // the exclusion status of the compare sandbox object
    const string VAR_EXCLUDE_CHK = 'VarExcludeCheck';

    const string VAR_IMPACT = 'VarImpact';
    // the exclusion status of the compare sandbox object
    const string VAR_IMPACT_CHK = 'VarImpactCheck';
    const string VAR_JSON_TEXT = 'VarJsonText';
    const string VAR_SOURCE_NAME = 'VarSourceName';
    const string VAR_FORMULA_NAME = 'VarFormulaName';
    const string VAR_COMPONENT_NAME = 'VarComponentName';
    const string VAR_FILE_TYPE = 'VarFileType';
    const string VAR_FILE_NAME = 'VarFileName';
    const string VAR_IP_RANGE = 'VarIpRange';
    const string VAR_SUMMARY = 'VarSummary';
    const string VAR_PART = 'VarPart';
    const string VAR_REQUEST = 'VarRequest';
    const string VAR_ERROR_TEXT = 'VarErrorText';
    const string VAR_MESSAGE_ID = 'VarMsgId';
    const string VAR_LANGUAGE = 'VarLanguage';
    // the key of a url
    const string VAR_URL_KEY = 'VarUrlKey';

    // for the object main parameters created by the dsp_id function
    const string VAR_WORD = 'VarObjWord';
    const string VAR_TRIPLE = 'VarObjTriple';
    const string VAR_PHRASE = 'VarObjPhrase';
    const string VAR_FORMULA = 'VarObjFormula';
    const string VAR_TERM = 'VarObjTerm';
    const string VAR_VIEW = 'VarObjView';
    const string VAR_COMPONENT = 'VarObjComponent';
    const string VAR_EXPRESSION = 'VarObjExpression';
    const string VAR_JSON_PART = 'VarJsonPart';
    const string VAR_VERB_NAME = 'VarVerbName';
    const string VAR_COUNTER = 'VarCounter';
    const string IMPORT_SUCCESS = 'finished successful';

    // internal error
    // TODO Prio 2 use this to inform users about all internal errors
    const string VAR_LOG_LINK = 'VarLogLink';

    // technical database vars
    const string VAR_SQL = 'VarObjSQL';
    const string VAR_TRACE_LINK = 'VarObjTraceLink';
    const string VAR_SQL_REASON = 'VarObjSqlReason';

    // unique message keys
    // *_txt sample translation to test the English mapping
    case IS_RESERVED = 'is_reserved';
    case IS_RESERVED_TXT = 'is a reserved';
    case RESERVED_NAME = 'reserved_name';
    case NOT_SIMILAR = 'not_similar';
    case RELOAD = 'reload';
    // the tooltip of the refresh icon of a wikipedia reference and the problems of that refresh
    case WIKIPEDIA_REFRESH = 'wikipedia_refresh';
    case WIKIPEDIA_REF_MISSING = 'wikipedia_ref_missing';
    case WIKIPEDIA_READ_FAILED = 'wikipedia_read_failed';
    // a request to an external server e.g. wikipedia or wikidata without any answer, e.g. because the
    // pod has no internet connection or no dns server, instead of the read failed message of the page
    case CONNECTION_MISSING = 'connection_missing';
    case WIKIPEDIA_NO_DESCRIPTION = 'wikipedia_no_description';
    case WIKIPEDIA_NO_WIKIDATA = 'wikipedia_no_wikidata';
    // the info that a refresh has found nothing to update, with and without the time of the wikipedia page
    case WIKIPEDIA_IN_LINE = 'wikipedia_in_line';
    case WIKIPEDIA_IN_LINE_NO_TIME = 'wikipedia_in_line_no_time';
    // the tooltip of the refresh icon of a wikidata reference, the problems of the import preview and its parts
    case WIKIDATA_REFRESH = 'wikidata_refresh';
    case WIKIDATA_REF_MISSING = 'wikidata_ref_missing';
    case WIKIDATA_READ_FAILED = 'wikidata_read_failed';
    case WIKIDATA_PROPERTY_UNKNOWN = 'wikidata_property_unknown';
    case WIKIDATA_IN_LINE = 'wikidata_in_line';
    case WIKIDATA_IMPORTED = 'wikidata_imported';
    case WIKIDATA_NAME_USED = 'wikidata_name_used';
    case WIKIDATA_ID_FIELD = 'wikidata_id_field';
    // the suggestions of the add word button of a search (see ref_link_wikipedia::suggest_from_url)
    case CONCEPTNET_READ_FAILED = 'conceptnet_read_failed';
    case SUGGEST_WIKIPEDIA_MISSING = 'suggest_wikipedia_missing';
    case SUGGEST_PARENTS_MISSING = 'suggest_parents_missing';
    // the steps of the suggestions that the add view shows to the user
    case SUGGEST_READ_WIKIPEDIA = 'suggest_read_wikipedia';
    case SUGGEST_READ_CONCEPTNET = 'suggest_read_conceptnet';
    case SUGGEST_READ_WIKIDATA = 'suggest_read_wikidata';
    case SUGGEST_FOUND_DESCRIPTION = 'suggest_found_description';
    case SUGGEST_FOUND_WIKIDATA = 'suggest_found_wikidata';
    case SUGGEST_FOUND_PARENTS = 'suggest_found_parents';
    case SUGGEST_NO_PARENTS = 'suggest_no_parents';
    case SUGGEST_NO_ANSWER = 'suggest_no_answer';
    case IMPORT_PREVIEW_WORDS_NEW = 'import_preview_words_new';
    case IMPORT_PREVIEW_TRIPLES_NEW = 'import_preview_triples_new';
    case IMPORT_PREVIEW_VALUES_NEW = 'import_preview_values_new';
    case IMPORT_PREVIEW_VALUES_SAME = 'import_preview_values_same';
    case IMPORT_PREVIEW_VALUES_CONFLICT = 'import_preview_values_conflict';
    case IMPORT_PREVIEW_AS_USER_VALUE = 'import_preview_as_user_value';
    case IMPORT_PREVIEW_WITH_WORD = 'import_preview_with_word';
    case IMPORT_PREVIEW_PROBLEMS = 'import_preview_problems';
    case IMPORT_PREVIEW_CONFIRM = 'import_preview_confirm';
    case IMPORT_PREVIEW_CHANGED = 'import_preview_changed';
    case IMPORT_PREVIEW_SHOW = 'import_preview_show';
    // the upload of the import view (import::put_upload) and the export of a phrase selection (export::file_text)
    case IMPORT_UPLOAD_NOT_PERMITTED = 'import_upload_not_permitted';
    case IMPORT_UPLOAD_MISSING = 'import_upload_missing';
    case IMPORT_UPLOAD_NO_JSON = 'import_upload_no_json';
    case IMPORT_UPLOAD_EMPTY = 'import_upload_empty';
    case IMPORT_UPLOAD_TOO_BIG = 'import_upload_too_big';
    case IMPORT_UPLOAD_DONE = 'import_upload_done';
    // api/json PUT from a request whose user is unknown e.g. because its ip is blocked (import::put_refused)
    case IMPORT_PUT_NO_USER = 'import_put_no_user';
    // the json of api/json PUT is read only up to the import limit (import::body_refused)
    case IMPORT_BODY_TOO_BIG = 'The json to import is bigger than the import limit of '
        . self::VAR_START . self::VAR_VALUE_CHK . self::VAR_END
        . ' MB, so nothing has been imported; please split the file into smaller parts.';
    // a key used twice in one object of an import json (import_file::has_unique_keys)
    case IMPORT_JSON_KEY_DOUBLE = 'import_json_key_double';
    case EXPORT_PHRASE_MISSING = 'export_phrase_missing';
    case EXPORT_FORMAT_UNKNOWN = 'export_format_unknown';
    case EXPORT_FORMULA_MISSING = 'export_formula_missing';
    case EXPORT_FORMULA_NAME_MISSING = 'export_formula_name_missing';
    // the reference rows that the confirm of a phrase change writes too (see url_var::REF_ROW)
    case INFO_CONFIRM_REFS = 'info_confirm_refs';
    case REF_ROW_OF_OTHER_PHRASE = 'ref_row_of_other_phrase';
    case REF_ROW_TYPE_USED = 'ref_row_type_used';
    // the triple rows that the confirm of a new word adds too (see url_var::TRIPLE_ROW)
    case INFO_CONFIRM_TRIPLES = 'info_confirm_triples';
    case OF_DEFAULT = 'of_default';
    case FAILED = 'failed';
    case READ = 'read';
    case LOADED = 'loaded';
    case DONE = 'done';
    case TOTAL = 'total';
    case MORE = 'more';
    case AND_MORE = '... more';
    // the entries of the edit menu of the navbar that select the column tiers of a table to show
    // and whether each number is shown with its variance
    case TABLE_COLUMNS_MAJOR = 'table_columns_major';
    case TABLE_COLUMNS_MAIN = 'table_columns_main';
    case TABLE_COLUMNS_MINOR = 'table_columns_minor';
    case TABLE_COLUMNS_ALL = 'table_columns_all';
    // added to the entry above for the same columns with the variance of each number
    case TABLE_COLUMNS_WITH_VARIANCE = 'table_columns_with_variance';
    // the tooltips of the column tier entries, each without and with the variance
    case TABLE_COLUMNS_MAJOR_TIP = 'table_columns_major_tip';
    case TABLE_COLUMNS_MAJOR_VARIANCE_TIP = 'table_columns_major_variance_tip';
    case TABLE_COLUMNS_MAIN_TIP = 'table_columns_main_tip';
    case TABLE_COLUMNS_MAIN_VARIANCE_TIP = 'table_columns_main_variance_tip';
    case TABLE_COLUMNS_MINOR_TIP = 'table_columns_minor_tip';
    case TABLE_COLUMNS_MINOR_VARIANCE_TIP = 'table_columns_minor_variance_tip';
    case TABLE_COLUMNS_ALL_TIP = 'table_columns_all_tip';
    case TABLE_COLUMNS_ALL_VARIANCE_TIP = 'table_columns_all_variance_tip';
    // added to the tooltips above with the names of the columns of the tables of the page
    case TABLE_COLUMNS_NAMES_TIP = 'table_columns_names_tip';
    // the sub headers of the edit menu and the entries that select the form of the table (table_forms)
    case TABLE_MENU_COLUMNS = 'table_menu_columns';
    case TABLE_MENU_AS = 'table_menu_as';
    case TABLE_MENU_DESIGN = 'table_menu_design';
    case TABLE_UNMATCHED_SHOW = 'table_unmatched_show';
    case TABLE_UNMATCHED_HIDE = 'table_unmatched_hide';
    case TABLE_DESIGN_PLAIN = 'table_design_plain';
    case TABLE_DESIGN_BORDERED = 'table_design_bordered';
    case TABLE_DESIGN_UNKNOWN = 'table_design_unknown';
    case TABLE_EXPORT_CSV = 'table_export_csv';
    case TABLE_CSV_EMPTY = 'table_csv_empty';
    case TABLE_AS_TABLE = 'table_as_table';
    case TABLE_AS_CHART = 'table_as_chart';
    case TABLE_AS_TABLE_CHART = 'table_as_table_chart';
    case TABLE_AS_TABLE_TIP = 'table_as_table_tip';
    case TABLE_AS_CHART_TIP = 'table_as_chart_tip';
    case TABLE_AS_TABLE_CHART_TIP = 'table_as_table_chart_tip';
    // the tooltips of the up / down icons behind a column header that sort the rows (table_orders)
    case TABLE_SORT_UP_TIP = 'table_sort_up_tip';
    case TABLE_SORT_DOWN_TIP = 'table_sort_down_tip';
    // the tooltip of the ", ..." behind the phrase of a cell that stands for more phrases of the row
    case TABLE_MORE_PHRASES_TIP = 'table_more_phrases_tip';
    // the subtitle and the axis texts of a value table shown as a chart (see table_chart)
    case CHART_RANGE_BARS_TIP = 'chart_range_bars_tip';
    case CHART_SCATTER_TIP = 'chart_scatter_tip';
    case CHART_LOG_SCALE = 'chart_log_scale';
    case CHART_VERSUS = 'chart_versus';
    case CHART_LEVERAGE_TIP = 'chart_leverage_tip';
    case CHART_QUADRANT_HIGH = 'chart_quadrant_high';
    case CHART_QUADRANT_LOW = 'chart_quadrant_low';
    case CHART_PER = 'chart_per';
    case EXAMPLE_SHORT = 'e.g.';
    case NO_PRIVILEGES = 'cannot be changed';

    // special message id placeholders
    case ERROR_TEXT = 'error';
    case NONE = '';
    case SIDE_FROM = 'from';
    case SIDE_TO = 'linked to';
    case SIDE_PARENT = 'parent';
    case SIDE_CHILD = 'child';

    // messages with vars

    case MISSING_TRANSLATION = 'translation of "'
        . self::VAR_START . self::VAR_MESSAGE_ID . self::VAR_END
        . '" to language "'
        . self::VAR_START . self::VAR_LANGUAGE . self::VAR_END
        . '" missing ('
        . self::VAR_START . self::VAR_ERROR_TEXT . self::VAR_END
        . ')';
    case MISSING_OVERWRITE = 'internal function overwrite of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is missing in class '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . '.';
    case DIFF_ID = 'id is "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_ID_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case DIFF_NAME = 'name is "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_NAME_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_SANDBOX_NAME . self::VAR_END
        . '"';
    case DIFF_DESCRIPTION = 'description is "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_NAME_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_SANDBOX_NAME . self::VAR_END
        . '"';
    case DIFF_LANGUAGE_FORM = 'plural is "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_NAME_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_SANDBOX_NAME . self::VAR_END
        . '"';
    case DIFF_USER = 'user is "'
        . self::VAR_START . self::VAR_USER . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_USER_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case DIFF_OWNER = 'owner is "'
        . self::VAR_START . self::VAR_USER . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_USER_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case DIFF_TYPE = 'type is "'
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_TYPE_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case DIFF_SHARE = 'share permission is "'
        . self::VAR_START . self::VAR_SHARE . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_SHARE_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case DIFF_PROTECTION = 'modify protect is "'
        . self::VAR_START . self::VAR_PROTECT . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_PROTECT_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case DIFF_IMPACT = 'impact is "'
        . self::VAR_START . self::VAR_IMPACT . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_IMPACT_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    // generic field difference used by the diff_msg of the sandbox objects
    // to report a change of a field that has no dedicated message
    case DIFF_FIELD = ''
        . self::VAR_START . self::VAR_FIELD_NAME . self::VAR_END
        . ' is "'
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_VALUE_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_SANDBOX_NAME . self::VAR_END
        . '"';
    case DIFF_EXCLUSION = 'exclusion is "'
        . self::VAR_START . self::VAR_EXCLUDE . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_EXCLUDE_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case DIFF_VALUE = 'value is "'
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_VALUE_CHK . self::VAR_END
        . '" for "'
        . self::VAR_START . self::VAR_VAL_ID . self::VAR_END
        . '"';
    case DIFF_VALUE_TYPE = 'value type is "'
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_TYPE_CHK . self::VAR_END
        . '" for "'
        . self::VAR_START . self::VAR_VAL_ID . self::VAR_END
        . '"';
    case DIFF_GROUP = 'group name is "'
        . self::VAR_START . self::VAR_GROUP . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_GROUP_CHK . self::VAR_END
        . '" for "'
        . self::VAR_START . self::VAR_VAL_ID . self::VAR_END
        . '"';
    case DIFF_SOURCE = 'source is "'
        . self::VAR_START . self::VAR_SOURCE . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_SOURCE_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_VAL_ID . self::VAR_END
        . '"';
    case DIFF_SYMBOL = 'symbol is "'
        . self::VAR_START . self::VAR_SYMBOL . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_SYMBOL_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_VAL_ID . self::VAR_END
        . '"';
    case DIFF_FORMULA = 'formula is "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_FORMULA_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_SANDBOX_NAME . self::VAR_END
        . '"';
    case DIFF_CODE_ID = 'code_id is "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" instead of "'
        . self::VAR_START . self::VAR_NAME_CHK . self::VAR_END
        . '" for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_SANDBOX_NAME . self::VAR_END
        . '"';

    // the var is the text of the error without the sys_log id (log_msg)
    case INTERNAL = 'an internal system error has occurred and the admin has been informed: '
        . self::VAR_START . self::VAR_LOG_LINK . self::VAR_END;
    // like INTERNAL without a link, because the var is what log_msg returns for a warning, which is empty (log_warning_msg)
    case INTERNAL_WARNING = 'a system warning has occurred and the admin has been informed: '
        . self::VAR_START . self::VAR_LOG_LINK . self::VAR_END;
    // the line below a critical error that the log writer shows (log_msg)
    case INTERNAL_ADMIN_INFORMED = 'internal_admin_informed';
    case BACKEND_OLDER_THAN_DB = 'The zukunft.com backend is older than the database used. '
        . 'This may cause damage on the database. Please upgrade the backend program.';
    // an empty database in the prod or test environment is set up only if the .env allows it (db_check::setup_allowed)
    case DB_SETUP_OFF = 'The zukunft.com database is empty, but the setup of the database is switched off. '
        . 'Please check the database connection or set DB_SETUP=true in the .env file to create the database.';
    // the setup switches the flag off again, so that it allows one setup only (db_check::switch_setup_off)
    case DB_SETUP_NOT_SWITCHED_OFF = 'The zukunft.com database has been set up, but DB_SETUP could not be switched off '
        . 'in the .env file. Please set DB_SETUP=false by hand, so that an empty database is not set up again.';
    // a reset deletes all data, so it needs dev in the .env and in the database (db_check::reset_allowed)
    case DB_RESET_REFUSED = 'The reset of the zukunft.com database has been refused, because it deletes all data. '
        . 'It is only possible if the environment is dev in the .env file and in the config table of the database.';
    // the setup drops all tables, so it never runs on a database that has a config table or, outside dev, any table
    // (sql_db::setup_db)
    case DB_SETUP_REFUSED = 'The setup of the zukunft.com database has been refused, because the database is not empty. '
        . 'Please reset the database by hand if it should really be created again.';
    // only one process sets up the database, e.g. the install and not a page call during the install (sql_db::setup_lock)
    case DB_SETUP_RUNNING = 'The zukunft.com database is just being set up. Please try again in some minutes.';

    case LOAD_FORMULA_ID = 'unexpected formula id '
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . ' in database for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_SANDBOX_NAME . self::VAR_END
        . '"';

    case TRIM_NAME = 'trim "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case WORD_MISSING = 'word "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is missing';
    case WORD_ADDITIONAL = 'word "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is extra';
    case WORD_ID_MISSING = 'word id missing of "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '"';
    case WORD_NAME_MISSING = 'required word name missing';
    case NAME_EMPTY = 'the name of the '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' must not be empty';
    case DELETE_IN_USE = 'the '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" cannot be deleted because it is still in use';
    case TRIPLE_PHRASES_MISSING = 'the '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' cannot be added without a from and a to phrase';
    case PHRASE_NAME_NOT_FOUND = 'no word or triple found with the name "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    // e.g. a pinned view of config.yaml whose view the pod does not have, so its static page is not written
    case VIEW_NAME_NOT_FOUND = 'no view found with the name "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case TYPE_CHANGE_NOT_ALLOWED = 'changing the type of the '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' is not allowed for your user profile';
    case CODE_ID_CHANGE_NOT_ALLOWED = 'changing the code id of the '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' is not allowed for your user profile';
    case WORD_ID_ADDITIONAL = 'word id additional of "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '"';
    case WORD_NOT_SAVED = 'word "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" cannot be saved';
    case TRIPLE_MISSING = 'triple "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is missing';
    case TRIPLE_ADDITIONAL = 'triple "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is extra';
    case TRIPLE_ID_MISSING = 'triple id missing of "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '"';
    case TRIPLE_ID_ADDITIONAL = 'triple id additional of "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '"';
    case IMPORT_TRIPLE_LINK_AMBIGUOUS = 'the from/verb/to link "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is used by two triples with different names, "'
        . self::VAR_START . self::VAR_NAME_CHK . self::VAR_END
        . '" and "'
        . self::VAR_START . self::VAR_TRIPLE_NAME . self::VAR_END
        . '"; a from/verb/to link must be unique within an import file, so give one of them an '
        . 'intermediate building-block triple to make its link unique';
    case IMPORT_NOT_SAVED = 'import of '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" cannot be saved';
    case URL_KEY_MISSING = 'url key "'
        . self::VAR_START . self::VAR_URL_KEY . self::VAR_END
        . '" is missing';
    case URL_MAP_MISSING = 'url mapper for "'
        . self::VAR_START . self::VAR_URL_KEY . self::VAR_END
        . '" is missing';
    case URL_MAP_VALUE_MISSING = 'url value mapper for "'
        . self::VAR_START . self::VAR_URL_KEY . self::VAR_END
        . '" is missing in '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '.';
    case PHRASE_MISSING_MSG = 'phrase "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is missing';
    case VALUE_ID_MISSING = 'to add a value to the database at least one word must specify the value "'
        . self::VAR_START . self::VAR_VALUE . self::VAR_END;
    case SCALING_WORD_MISSING = 'to scale a value one word of '
        . self::VAR_START . self::VAR_WORD_NAME . self::VAR_END
        . ' needs to be of type scaling';
    case SCALING_USER_MISSING = 'to scale the value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' the user must be set';
    case SCALING_PHRASES_MISSING = 'to scale the value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' the phrases must be loaded by the calling function';
    case SCALING_WORDS_AMBIGUOUS = 'only one scaling word is supported, but the value has the scaling words '
        . self::VAR_START . self::VAR_NAME_LIST . self::VAR_END;
    case SCALING_FORMULA_MISSING = 'no scaling formula found for the word '
        . self::VAR_START . self::VAR_WORD_NAME . self::VAR_END;
    case SCALING_FORMULA_RESULT_INVALID = 'the result part of the scaling formula '
        . self::VAR_START . self::VAR_FORMULA_NAME . self::VAR_END
        . ' does not contain exactly one word of type scaling';
    case USER_MISSING = 'user in "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" missing';
    case FROM_MISSING = 'from of link "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" missing';
    case TO_MISSING = 'to of link "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" missing';
    case FROM_ZERO_ID = 'id of from "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is missing';
    case TO_ZERO_ID = 'id of to "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is missing';
    case ID_AND_NAME_MISSING = 'id and name missing';
    case VALUE_MISSING = 'value "'
        . self::VAR_START . self::VAR_VAL_ID . self::VAR_END
        . '" is missing';
    case VALUE_ADDITIONAL = 'value "'
        . self::VAR_START . self::VAR_VAL_ID . self::VAR_END
        . '" is extra';
    case RESULT_MISSING = 'result "'
        . self::VAR_START . self::VAR_VAL_ID . self::VAR_END
        . '" is missing';
    case RESULT_ADDITIONAL = 'result "'
        . self::VAR_START . self::VAR_VAL_ID . self::VAR_END
        . '" is extra';
    case LIST_DOUBLE_ENTRY = 'trying to add "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" which is already part of the '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' list';
    case LIST_USER_NO_MATCH = 'trying to add "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" of user '
        . self::VAR_START . self::VAR_USER_NAME . self::VAR_END
        . ' to list of user '
        . self::VAR_START . self::VAR_USER_LIST_NAME . self::VAR_END
        . ' list';
    case LIST_USER_INVALID = 'trying to add an invalid user '
        . self::VAR_START . self::VAR_USER_NAME . self::VAR_END
        . ' to list of user '
        . self::VAR_START . self::VAR_USER_LIST_NAME . self::VAR_END
        . ' list';
    case LIST_CLASS_NOT_EXPECTED = 'trying to add "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" of class '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' to the '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' list';
    case FILL_WORD_WITH_OTHER = 'word "'
        . self::VAR_START . self::VAR_WORD_NAME . self::VAR_END
        . '" cannot be filled with '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case FILL_TRIPLE_WITH_OTHER = 'triple "'
        . self::VAR_START . self::VAR_TRIPLE_NAME . self::VAR_END
        . '" cannot be filled with '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';

    case JSON_DECODE = 'error trying to decode json "'
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END
        . '"';

    case YAML_DECODE_FAILED = 'YAML decode failed of "'
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END
        . '"';
    case YAML_STRING_EMPTY = 'YAML string is empty';
    case JSON_DECODE_FAILED = 'JSON decode failed of "'
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END
        . '"';
    case JSON_STRING_EMPTY = 'JSON string is empty';
    case JSON_ORDER_POS_COMPONENT = 'Unexpected position '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' instead of '
        . self::VAR_START . self::VAR_VALUE_CHK . self::VAR_END
        . ' for component "'
        . self::VAR_START . self::VAR_COMPONENT_NAME . self::VAR_END
        . '" in view "'
        . self::VAR_START . self::VAR_VIEW_NAME . self::VAR_END
        . '"';
    case IMPORT_VERSION_NEWER = 'Import file has been created with version "'
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . '", which is newer than this, which is "'
        . self::VAR_START . self::VAR_VALUE_CHK . self::VAR_END
        . '"';
    case IMPORT_UNKNOWN_ELEMENT = 'Unknown element "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case IMPORT_SUMMARY = self::VAR_START . self::VAR_SUMMARY . self::VAR_END;
    case PHRASE_NAME_EMPTY = self::VAR_START . self::VAR_VALUE_LIST . self::VAR_END
        . ' contains an empty phrase name';

    case YAML_TOOLTIP_COMMENT_UNEXPECTED = 'yaml is not expected to start with a tooltip-comment';
    case SOURCE_DESCRIPTION_WITHOUT_NAME = 'source-description is given without source-name';
    case IMPORT_RESULT_NOT_NUMERIC = 'Import result: "'
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . '" is expected to be a number ('
        . self::VAR_START . self::VAR_GROUP . self::VAR_END
        . ')';
    case IMPORT_RESULT_SOURCE_GROUP_MISSING = 'Import result: the source group of "'
        . self::VAR_START . self::VAR_GROUP . self::VAR_END
        . '" could not be resolved and is skipped';
    case IMPORT_VALUE_NOT_NUMERIC = 'Import value: "'
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . '" is expected to be a number ('
        . self::VAR_START . self::VAR_GROUP . self::VAR_END
        . ')';
    case IMPORT_VALUE_NOT_DATETIME = 'Import value: "'
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . '" is expected to be a a datetime ('
        . self::VAR_START . self::VAR_GROUP . self::VAR_END
        . ')';
    case IMPORT_VALUE_FORMAT_NOT_KNOWN = 'Import value has an unexpected json value name "'
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END
        . '"';
    case FAILED_ADD_LOGGING_ERROR = 'Adding "'
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . '" "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" failed due to logging error';
    case USED_OBJECT_ID_AND_NAME_MISSING =
        self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" missing but it is used "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case FILL_OBJECT_ID_MISSING =
        self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" has no id but is used in fill_by_id';
    case ADDED_OBJECT_ID_MISSING =
        self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" has no id after expected to be added to the database';
    case ADDED_OBJECT_NOT_FOUND =
        self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is not found any more after expected to be added to the database';
    case OBJECT_NOT_FOUND = 'the '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' with id '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' cannot be found; it may have been deleted';
    // the answer of the backend to a form that asks it to read the entered values, e.g. the
    // validate button of the formula form: the entry cannot be used and the backend names the
    // reason, which the user needs to correct the entry (see db_object::load_by_id)
    case INPUT_VALIDATION_FAILED = 'the entry cannot be used: '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;

    case USER_IP_ADDR_MISSING = 'ip addr for user "'
        . self::VAR_START . self::VAR_USER_NAME . self::VAR_END
        . '" is missing';
    case SOURCE_MISSING_IMPORT = 'source "'
        . self::VAR_START . self::VAR_SOURCE_NAME . self::VAR_END
        . '" is missing in the import message '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case IMPORT_SOURCE_NOT_A_NAME = 'the source of a value must be the name of a source'
        . ' declared in the "sources" section of the file, but is '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case IMPORT_REF_NOT_AN_OBJECT = 'the references of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" must be a list of objects each with a name and a type'
        . ' e.g. [{"name": "Zurich", "type": "wikipedia"}], but the import file has '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case PHRASE_MISSING_IMPORT = 'phrase "'
        . self::VAR_START . self::VAR_PHRASE . self::VAR_END
        . '" is missing in the import message '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case PHRASE_CREATED = 'phrase with name "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" created';
    case FORMULA_MISSING_IMPORT = 'formula "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" is missing in the import message '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case CALC_VALIDATION_FORMULA_MISSING = 'the formula "'
        . self::VAR_START . self::VAR_FORMULA_NAME . self::VAR_END
        . '" to validate the result of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is missing in the import message';
    case CALC_VALIDATION_VALUE_MISSING = 'the value for "'
        . self::VAR_START . self::VAR_WORD_NAME . self::VAR_END
        . '" to validate the result of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is missing in the import message';
    case CALC_VALIDATION_FAILED = 'the imported result '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' does not match the result '
        . self::VAR_START . self::VAR_VALUE_CHK . self::VAR_END
        . ' calculated based on the imported values';
    // the page shows the number calculated with its own values (docs/llm/frontend.md "The frontend calculates, a save job verifies")
    case RESULT_DIFFERS_FROM_PAGE = 'the stored result '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' differs from the result '
        . self::VAR_START . self::VAR_VALUE_CHK . self::VAR_END
        . ' calculated with the values of this page, which is shown instead';
    // a measured value and its formula result of the same phrases, e.g. a GDP and the sum of its expenditure parts
    case RESULT_DIFFERS_FROM_VALUE = 'result_differs_from_value';
    // the recalculation of a stored result by a value update job (result::update)
    case RESULT_RECALC_NOT_ONE_NUMBER = 'result_recalc_not_one_number';
    // results of a value update job that use each other e.g. by a loop of the "is follower of" chain
    case RESULT_CHAIN_CYCLE = 'result_chain_cycle';
    case XBRL_FACT_VALUE_CONFLICT = 'the XBRL fact "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" for the context "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" has the conflicting values '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' and '
        . self::VAR_START . self::VAR_VALUE_CHK . self::VAR_END;
    case XBRL_NO_FACTS = 'no XBRL facts found in the given input';
    case FILE_WRITE_FAILED = 'could not write the file "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '"';
    // e.g. the template index.html of the static start pages, without which no start page is written
    case FILE_READ_FAILED = 'could not read the file "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '"';
    // e.g. the outdated short url page of a pinned view that has no target any more
    case FILE_REMOVE_FAILED = 'could not remove the file "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '"';
    // e.g. a config that could not be loaded, so the static start pages are not replaced by pages without pinned views
    case PINNED_VIEWS_NOT_FOUND = 'no pinned views found in the configuration of the pod below "system view startup"';
    case FORMULA_ID_MISSING = 'formula id is missing in the import message '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case FORMULA_JSON_MISSING = 'formula JSON is missing in the import message '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case FORMULA_EXPRESSION_MISSING = 'formula expression is missing in '
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END;
    case FORMULA_TERM_NAME_MISSING = 'no word, triple, formula or verb found for "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END . '"';
    case FORMULA_LATEX_CHANGE_NOT_MAPPED = 'the latex change adds or removes a term or a number, '
        . 'which cannot be assigned to a part of the expression, so please change the expression itself';
    case FORMULA_LATEX_DIFFERS_FROM_EXPRESSION = 'the latex does not name the same terms and numbers '
        . 'as the expression, so the latex change cannot be applied to the expression';
    case FORMULA_NAME_EQUALS_TERM = 'the formula name "'
        . self::VAR_START . self::VAR_FORMULA_NAME . self::VAR_END
        . '" is also used as a '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' name, which is not allowed because both are terms and the shared name leads to an ambiguous id assignment during the import';
    case FORMULA_CREATED = 'formula with name "'
        . self::VAR_START . self::VAR_FORMULA_NAME . self::VAR_END
        . '" created';

    case EXPRESSION_EMPTY = 'the expression of formula "'
        . self::VAR_START . self::VAR_FORMULA_NAME . self::VAR_END
        . '" is empty';
    case EXPRESSION_SYMBOL_TOO_SHORT = 'the formula expression symbol "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is too short';
    case EXPRESSION_ID_NOT_A_NUMBER = 'the formula expression id '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is no a valid integer number';
    case EXPRESSION_EQUAL_SIGN_MISSING = 'the equal sign (""=) is missing formula expression "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '"';
    case EXPRESSION_ID_NOT_VALID = 'the formula expression id '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is not valid number.';
    case EXPRESSION_SYMBOL_NOT_VALID = 'the formula expression symbol "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is not valid. only word, triple, verb and formula are expected.';
    case EXPRESSION_TERM_MISSING = 'the term "'
        . self::VAR_START . self::VAR_TERM . self::VAR_END
        . '" of formula "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" is missing';
    case EXPRESSION_REF_TEXT_DIFFERS = 'the stored reference text "'
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . '" of formula "'
        . self::VAR_START . self::VAR_FORMULA_NAME . self::VAR_END
        . '" does not match its expression "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '", so the formula should be saved again';
    case EXPRESSION_REF_IS_NULL = 'the database format of the formula expression of "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" is null';
    case EXPRESSION_REF_IS_EMPTY = 'the database format of the formula expression of "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" is empty';
    case EXPRESSION_REF_IS_TOO_SHORT = 'the database format of the formula expression "'
        . self::VAR_START . self::VAR_EXPRESSION . self::VAR_END
        . '" of "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" is too short to be a valid expression';
    case EXPRESSION_HAS_MORE_REFS_THAN_USER_TERMS = 'the database format of the formula expression "'
        . self::VAR_START . self::VAR_EXPRESSION . self::VAR_END
        . '" has more references than the  "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" is too short to be a valid expression';
    case EXPRESSION_USER_IS_NULL = 'the formula expression of "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" is null';
    case EXPRESSION_USER_IS_EMPTY = 'the formula expression of "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" is empty';
    case EXPRESSION_USER_IS_TOO_SHORT = 'the database format of formula expression "'
        . self::VAR_START . self::VAR_EXPRESSION . self::VAR_END
        . '" of formula "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" does probably not contain all terms of the formula expression "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '". Probably at least one term is not in the database any more';

    case PHRASE_TYPE_UNEXPECTED = 'it is not yet defined how "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" should be handled to '
        . self::VAR_START . self::VAR_FUNCTION_NAME . self::VAR_END;

    case TERM_MISSING_IMPORT = 'term "'
        . self::VAR_START . self::VAR_TERM . self::VAR_END
        . '" is missing in the import message '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case TERM_CREATED = 'term with name "'
        . self::VAR_START . self::VAR_TERM_NAME . self::VAR_END
        . '" created';

    case VIEW_MISSING_IMPORT = 'view "'
        . self::VAR_START . self::VAR_VIEW . self::VAR_END
        . '" is missing in the import message '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case VIEW_CREATED = 'view with name "'
        . self::VAR_START . self::VAR_VIEW_NAME . self::VAR_END
        . '" created';
    case VIEW_ROWS_NOT_CLOSED = 'the rows of the view "'
        . self::VAR_START . self::VAR_VIEW_NAME . self::VAR_END
        . '" are not balanced: a row opened with row_start, row_right or row_center is not closed with a matching row_end';
    case VIEW_COMPONENT_POS_DOUBLE = 'the component position '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' is used more than once in the view "'
        . self::VAR_START . self::VAR_VIEW_NAME . self::VAR_END
        . '"';
    case VIEW_COMPONENT_POS_MISSING = 'the component position '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' is missing in the view "'
        . self::VAR_START . self::VAR_VIEW_NAME . self::VAR_END
        . '"';

    case COMPONENT_MISSING_IMPORT = 'component "'
        . self::VAR_START . self::VAR_COMPONENT . self::VAR_END
        . '" is missing in the import message '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case COMPONENT_MISSING = 'component with name "'
        . self::VAR_START . self::VAR_COMPONENT_NAME . self::VAR_END
        . '" missing when importing json part '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case COMPONENT_CREATED = 'component with name "'
        . self::VAR_START . self::VAR_COMPONENT_NAME . self::VAR_END
        . '" created';
    case COMPONENT_ALREADY_EXISTS = 'A view component with the name "'
        . self::VAR_START . self::VAR_COMPONENT_NAME . self::VAR_END
        . '" ' . self::ALREADY_EXISTS->value . '. Please use another name.';
    case COMPONENT_DEFINED_TWICE = 'The view component with the name "'
        . self::VAR_START . self::VAR_COMPONENT_NAME . self::VAR_END
        . '" is defined more than once in the same import.';
    case FORMULA_RENAME_NOT_ALLOWED = 'formula names cannot be changed to "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '".';

    // messages with vars for import
    case IMPORT_READ_ERROR = 'error reading to decode json '
        . self::VAR_START . self::VAR_FILE_TYPE . self::VAR_END
        . ' file "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '"';
    case IMPORT_EMPTY = 'import file "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '" is empty';
    case IMPORT_DONE = self::IMPORT_SUCCESS . ' ('
        . self::VAR_START . self::VAR_SUMMARY . self::VAR_END
        . ' imported)';
    case IMPORT_FAILED = 'failed because '
        . self::VAR_START . self::VAR_SUMMARY . self::VAR_END
        . '.';
    case WIKIDATA_UNIT_LABEL_MISSING = 'a value of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is not imported, because the name of its wikidata unit "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" cannot be read';
    case WIKIDATA_CRITERION_LABEL_MISSING = 'a value of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is not imported, because the name of its wikidata criterion "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" cannot be read';
    // a wikidata claim that is not imported, named by its entity, its property, its claim id and its number
    case WIKIDATA_NO_VALUE = 'the "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" claim "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is not imported, because wikidata names no number for it e.g. because the value is unknown';
    case WIKIDATA_DEPRECATED = 'the "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" (wikidata claim "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '") is not imported, because wikidata marks it as deprecated';
    case WIKIDATA_QUALIFIER_UNKNOWN = 'the "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" (wikidata claim "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '") is not imported, because its qualifier "'
        . self::VAR_START . self::VAR_FIELD_NAME . self::VAR_END
        . '" may change what the number means';
    case WIKIDATA_TIME_TWICE = 'the "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" (wikidata claim "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '") is not imported, because it has more than one point in time';
    case WIKIDATA_TIME_UNKNOWN = 'the "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" (wikidata claim "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '") is not imported, because its point in time "'
        . self::VAR_START . self::VAR_TIME . self::VAR_END
        . '" cannot be read';
    case WIKIDATA_TIME_PRECISION = 'the "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" (wikidata claim "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '") is not imported, because its point in time "'
        . self::VAR_START . self::VAR_TIME . self::VAR_END
        . '" is less precise than a year';
    case WIKIDATA_SAME_WORDS = 'the "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" (wikidata claim "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '") is not imported, because another value has the same words "'
        . self::VAR_START . self::VAR_NAME_LIST . self::VAR_END
        . '", so the import cannot know which number is meant';
    case WIKIDATA_ID_TWICE = 'the values of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" with the wikidata id "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" are not imported, because the id is the reference of more than one phrase "'
        . self::VAR_START . self::VAR_NAME_LIST . self::VAR_END
        . '"; please keep the wikidata reference only at one of them';
    // the price of a currency in another currency is a value of the listed currency pair e.g. "EUR per USD"
    case WIKIDATA_CURRENCY_PAIR_MISSING = 'the "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" (wikidata claim "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '") is not imported, because no currency pair of it and the currency "'
        . self::VAR_START . self::VAR_NAME_TO . self::VAR_END
        . '" is listed, so the import cannot know which currency is the base; please ask the admin to add the pair';
    case WIKIDATA_CURRENCY_PRICE_ZERO = 'the "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" (wikidata claim "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '") is not imported, because a price of zero has no inverse for the listed reverse currency pair "'
        . self::VAR_START . self::VAR_TRIPLE_NAME . self::VAR_END
        . '"';
    case WIKIDATA_CURRENCY_PAIR_INVERTED = 'the "'
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . '" value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' of "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" (wikidata claim "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '") is imported as its inverse '
        . self::VAR_START . self::VAR_VALUE_CHK . self::VAR_END
        . ' of the currency pair "'
        . self::VAR_START . self::VAR_TRIPLE_NAME . self::VAR_END
        . '", because only this reverse pair is listed; the inverse is rounded to the digits of wikidata';
    // only an offline test reads the wikidata answers from a folder, so a missing file is a missing test resource
    case WIKIDATA_FIXTURE_MISSING = 'the wikidata answer of "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" is not read, because the test file "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '" is missing; please add it to the test resources';
    case CONFIG_PART = 'configuration part '
        . self::VAR_START . self::VAR_PART . self::VAR_END
        . ' cannot yet be selected';
    case API_MESSAGE_EMPTY = 'request '
        . self::VAR_START . self::VAR_REQUEST . self::VAR_END
        . ' has not returned any response';
    case API_MESSAGE = self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case LOAD_USER_CHANGES_ID_MISSING = 'mandatory '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' id missing of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' in load user changes';
    case LOAD_USER_CHANGES_MAPPING_FAILED =
        self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' mapping user changes failed of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END;
    case LOAD_STANDARD_ID_MISSING = 'mandatory '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' id missing of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' in load standard';
    case LOAD_STANDARD_MAPPING_FAILED =
        self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' mapping failed of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END;
    case MANDATORY_FIELD_MISSING = 'Mandatory field '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' missing in "'
        . self::VAR_START . self::VAR_NAME_LIST . self::VAR_END . '"';
    case MANDATORY_FIELD_NAME_MISSING = 'Mandatory field name missing in API JSON '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case MANDATORY_GROUP_ID_MISSING = 'at least one word or triple must be given to save the value '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END;
    case MANDATORY_EXPRESSION_MISSING = 'the formula '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' must have an valid expression';
    case MANDATORY_FROM_OBJECT_INVALID = 'object '
        . self::VAR_START . self::VAR_NAME_FROM . self::VAR_END
        . ' is not valid and cannot be linked to '
        . self::VAR_START . self::VAR_NAME . self::VAR_END . '"';
    case MANDATORY_TO_OBJECT_INVALID = 'object '
        . self::VAR_START . self::VAR_NAME_TO . self::VAR_END
        . ' is not valid and cannot be linked from '
        . self::VAR_START . self::VAR_NAME . self::VAR_END . '"';
    case MANDATORY_PHRASE_IN_LINK_INVALID = 'word or triple '
        . self::VAR_START . self::VAR_PHRASE_NAME . self::VAR_END
        . ' is not valid and cannot be linked to '
        . self::VAR_START . self::VAR_NAME . self::VAR_END . '"';
    case MANDATORY_FORMULA_IN_LINK_INVALID = 'formula '
        . self::VAR_START . self::VAR_FORMULA_NAME . self::VAR_END
        . ' is not valid and cannot be linked to '
        . self::VAR_START . self::VAR_NAME . self::VAR_END . '"';
    case MANDATORY_TERM_IN_LINK_INVALID = 'word, verb, triple or formula '
        . self::VAR_START . self::VAR_TERM_NAME . self::VAR_END
        . ' is not valid and cannot be linked to '
        . self::VAR_START . self::VAR_NAME . self::VAR_END . '"';
    case MANDATORY_VIEW_IN_LINK_INVALID = 'view '
        . self::VAR_START . self::VAR_VIEW_NAME . self::VAR_END
        . ' is not valid and cannot be linked to '
        . self::VAR_START . self::VAR_NAME . self::VAR_END . '"';
    case MANDATORY_COMPONENT_IN_LINK_INVALID = 'component '
        . self::VAR_START . self::VAR_COMPONENT_NAME . self::VAR_END
        . ' is not valid and cannot be linked to '
        . self::VAR_START . self::VAR_NAME . self::VAR_END . '"';
    case MANDATORY_LINK_ID_MISSING = 'the link id for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' are missing';

    case LOAD_WORD_BY_ID_FAILED = 'cannot get '
        . self::VAR_START . self::VAR_SIDE . self::VAR_END
        . ' word '
        . self::VAR_START . self::VAR_WORD . self::VAR_END
        . ' from database';
    case LOAD_WORD_BY_NAME_FAILED = 'cannot get '
        . self::VAR_START . self::VAR_SIDE . self::VAR_END
        . ' word '
        . self::VAR_START . self::VAR_WORD . self::VAR_END
        . ' by name from database';
    case LOAD_TRIPLE_BY_ID_FAILED = 'cannot get '
        . self::VAR_START . self::VAR_SIDE . self::VAR_END
        . ' triple '
        . self::VAR_START . self::VAR_WORD . self::VAR_END
        . ' from database';
    case LOAD_TRIPLE_BY_NAME_FAILED = 'cannot get '
        . self::VAR_START . self::VAR_SIDE . self::VAR_END
        . ' triple '
        . self::VAR_START . self::VAR_WORD . self::VAR_END
        . ' by name from database';
    case LOAD_PHRASE_BY_ID_FAILED = 'cannot get phrase '
        . self::VAR_START . self::VAR_PHRASE . self::VAR_END
        . ' from database';
    case LOAD_FORMULA_BY_ID_FAILED = 'cannot get formula '
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . ' from database';
    case LOAD_TERM_BY_ID_FAILED = 'cannot get term '
        . self::VAR_START . self::VAR_TERM . self::VAR_END
        . ' from database';
    case LOAD_TERM_BY_NAME_FAILED = 'cannot get term '
        . self::VAR_START . self::VAR_TERM . self::VAR_END
        . ' by name from database';
    case LOAD_VIEW_BY_ID_FAILED = 'cannot get view '
        . self::VAR_START . self::VAR_VIEW . self::VAR_END
        . ' from database';
    case LOAD_VIEW_BY_NAME_FAILED = 'cannot get view '
        . self::VAR_START . self::VAR_VIEW . self::VAR_END
        . ' by name from database';
    case LOAD_VIEW_SIDE_BY_ID_FAILED = 'cannot get '
        . self::VAR_START . self::VAR_SIDE . self::VAR_END
        . ' view '
        . self::VAR_START . self::VAR_VIEW . self::VAR_END
        . ' from database';
    case LOAD_VIEW_SIDE_BY_NAME_FAILED = 'cannot get '
        . self::VAR_START . self::VAR_SIDE . self::VAR_END
        . ' view '
        . self::VAR_START . self::VAR_VIEW . self::VAR_END
        . ' by name from database';
    case LOAD_VIEW_SIDE_NAME_MISSING = 'cannot get '
        . self::VAR_START . self::VAR_SIDE . self::VAR_END
        . ' view '
        . self::VAR_START . self::VAR_VIEW . self::VAR_END
        . ' because name and id missing';
    case LOAD_COMPONENT_BY_ID_FAILED = 'cannot get component '
        . self::VAR_START . self::VAR_COMPONENT . self::VAR_END
        . ' from database';


    case DB_SQL_TYPE_UNKNOWN = 'database type "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is not expected';
    case DB_SQL_EXE_PREPARE_ERROR = 'creating the prepared SQL statement "'
        . self::VAR_START . self::VAR_SQL . self::VAR_END
        . '" failed due to '
        . self::VAR_START . self::VAR_SQL_REASON . self::VAR_END
        . ' is not expected. this error can be traced with this link'
        . self::VAR_START . self::VAR_TRACE_LINK . self::VAR_END
        . '.';

    case PHRASE_TYPE_NOT_FOUND = 'word/triple type "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" not found';
    case SOURCE_TYPE_NOT_FOUND = 'source type "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" not found';
    case FORMULA_TYPE_NOT_FOUND = 'formula type "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" not found';
    case VIEW_TYPE_NOT_FOUND = 'view type "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" not found';
    case COMPONENT_TYPE_NOT_FOUND = 'component type "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" not found';
    case VIEW_STYLE_NOT_FOUND = 'view style "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" not found';
    case VIEW_IMPORT_ERROR = ' when importing '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case VIEW_NAME_MISSING = 'name in view missing';

    case FORM_NAME_USER_NAME = 'username';
    case FORM_NAME_USER_EMAIL = 'email';
    case FORM_NAME_USER_NAME_OR_EMAIL = 'username or email';
    case FORM_NAME_PASSWORD = 'password';
    case FORM_NAME_PASSWORD_RE = 're-type password';
    case FORM_SHOW_PASSWORD = 'show password';
    case FORM_NAME_LOGIN = 'Login';
    case PASSWORD_TOO_SHORT = 'password must be at least '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' characters';
    case PASSWORD_TOO_LONG = 'password must not exceed '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' characters';
    case PASSWORD_WRONG = 'Forgot password?';
    case PASSWORD_WRONG_TITLE = 'Request to reset the password';
    case SIGN_UP = 'Sign Up';
    case LOGIN_FAILED = 'Login failed';
    // shown at each failed login, so that it does not reveal which users of 0.0.2 exist
    case LOGIN_FAILED_UPGRADE_HINT = 'login_failed_upgrade_hint';
    case USERNAME_MISSING = 'username missing for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END;
    case USERNAME_TOO_LONG = 'username must not exceed '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' characters';
    case EMAIL_MISSING = 'email address missing for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END;
    case EMAIL_INVALID = 'email address "'
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . '" is not valid';
    case EMAIL_TOO_LONG = 'email address must not exceed '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' characters';
    case USER_NAME_NOT_FOUND = 'no user with the username '
        . self::VAR_START . self::VAR_USER_NAME . self::VAR_END
        . ' found';

    case NOT_YET_IMPLEMENTED = 'not yet implemented';
    case CHART_COLUMN_NOT_FOUND = 'the table has no value column "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" to plot';
    case CHART_COLUMNS_MISSING = 'the table has not enough value columns for the chart';
    case CALCULATOR_CELL_AMBIGUOUS = 'the calculator cell of "'
        . self::VAR_START . self::VAR_NAME_LIST . self::VAR_END
        . '" stays empty, because its phrases select the different numbers "'
        . self::VAR_START . self::VAR_VALUE_LIST . self::VAR_END
        . '" equally; add the phrase that selects one of them to the calculator triples of the cell';
    // a saved instance without stored results gets the results of the first instance (ui_list::add_instance_results)
    case CALCULATOR_INSTANCE_RESULTS_MISSING = 'the results "'
        . self::VAR_START . self::VAR_NAME_LIST . self::VAR_END
        . '" of an instance without stored results are not shown, because the page cannot calculate them from its numbers';
    case CHART_TYPE_UNKNOWN = 'the chart type "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" has no code id of a known chart type, so the chart is not shown';
    case TABLE_COLUMNS_NOT_IMPLEMENTED = 'the table with related columns is not yet implemented for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END;
    // the query of a list load has no order, so a list that fills the row limit misses a random part
    case LIST_ROW_LIMIT_REACHED = 'the list of '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' has reached the row limit of '
        . self::VAR_START . self::VAR_COUNTER . self::VAR_END
        . ' rows, so some may be missing';
    case SORT_CONDITION_UNKNOWN = 'the sort condition "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" has no code id of a known condition, so the default order is not used';
    case TABLE_ORDER_UNKNOWN = 'the rows cannot be sorted by "'
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . '", because the table has no such column or the condition is unknown, so the rows keep the impact order';
    case VALUE_UNIT_NOT_UNIQUE = 'the value has more than one unit: "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case CANNOT_ADD_TIMESTAMP = 'Cannot add timestamp "'
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . '" when importing '
        . self::VAR_START . self::VAR_ID . self::VAR_END;
    case NULL_VALUE_NOT_SAVED = 'null value for '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' not saved';
    case CANNOT_SAVE_ZERO_ID = 'cannot save the value '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' because the phrase(s) '
        . self::VAR_START . self::VAR_NAME_LIST . self::VAR_END
        . ' are not defined in the import file, so they have no database id and the '
        . 'value phrase group id stays zero; define every phrase used by the value '
        . 'as a word or triple in the same file';
    case VALUE_TIME_SERIES_LOG_REF_FAILED = 'adding the value time series reference in the system log failed';
    case VALUE_REFERENCE_LOG_REF_FAILED = 'adding the value reference in the system log failed';
    case SHARE_TYPE_NOT_EXPECTED = 'share type "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is not expected when importing '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case PROTECTION_TYPE_NOT_EXPECTED = 'protection type "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is not expected when importing '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case USER_SANDBOX_CREATION_FAILED = 'creation of user sandbox for '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' failed';
    case REMOVE_FIELD_FAILED = 'remove of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' failed';
    case DATABASE_UPDATE_FIELD_TO_VALUE_FAILED = 'update of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' to '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' failed';
    case EXCLUDING_FAILED = 'excluding of '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' failed';
    case USER_SANDBOX_TO_EXCLUDE_FAILED = 'creation of user sandbox to exclude failed';
    case INCLUDE_FOR_USER_FAILED = 'include of '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' for user failed';
    case EXCLUDING_FOR_USER_FAILED = 'excluding of '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' for user failed';
    case USER_SANDBOX_DELETE_IF_NOT_NEEDED_FAILED = 'remove of user sandbox if not needed for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' failed';
    case USER_SANDBOX_CANNOT_BE_CLEANED = ' and user sandbox cannot be cleaned';
    case FAILED_TO_DELETE_UNUSED = 'Failed to delete the unused '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END;
    case FAILED_TO_EXCLUDE_USED = 'Failed to exclude the used '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END;
    case IMPORT_COUNT_DIFF = 'import of "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '" failed because only '
        . self::VAR_START . self::VAR_VALUE_COUNT . self::VAR_END
        . ' are in the database instead of '
        . self::VAR_START . self::VAR_VALUE_COUNT_CHK . self::VAR_END
        . '.';
    case IMPORT_VALUES_MISSING = 'import of "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '" failed because these values are missing '
        . self::VAR_START . self::VAR_VALUE_LIST . self::VAR_END
        . '.';
    case IMPORT_TRIPLE_NOT_READY = 'import of "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '" failed because the triple "'
        . self::VAR_START . self::VAR_TRIPLE_NAME . self::VAR_END
        . '" is incomplete.';
    case IMPORT_COMPONENT_NOT_READY = 'import of "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '" failed because the component "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" is incomplete.';
    case IMPORT_FORMULA_NOT_READY = 'import of "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '" failed because the formula "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" is incomplete.';
    case IMPORT_FORMULA_WORD_NOT_READY = 'Word with the formula name "'
        . self::VAR_START . self::VAR_WORD_NAME . self::VAR_END
        . '" missing for id '
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '.';
    case IMPORT_FORMULA_ASSIGN_PHRASE_MISSING = 'import of "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '" failed because "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" should be assigned to formula "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" but it is not defined.';
    case IMPORT_FORMULA_ASSIGN_USE_ASSIGNED = 'import of "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '" failed because formula "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" tries to assign more than one phrase via "assigned_word"; use the "assigned" json array to assign several phrases';

    case IMPORT_FORMULA_FAILED = 'import of formula "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" failed when importing "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '"';

    case IMPORT_VALUE_COUNT_VALIDATED = 'import from "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '" validated by counting '
        . self::VAR_START . self::VAR_VALUE_COUNT . self::VAR_END
        . ' values';
    case IMPORT_FAIL_BECAUSE = 'import of "'
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END
        . '" failed because '
        . self::VAR_START . self::VAR_VALUE_LIST . self::VAR_END
        . '.';
    case IMPORT_IP_MISSING = 'mandatory '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' ip of range missing in import json part "'
        . self::VAR_START . self::VAR_IP_RANGE . self::VAR_END
        . '".';
    case IMPORT_PHRASE_NAME_EMPTY = 'an empty phrase name cannot be assigned in the import json part "'
        . self::VAR_START . self::VAR_JSON_PART . self::VAR_END
        . '".';
    case IMPORT_TERM_VIEW_DOUBLE = 'the term '
        . self::VAR_START . self::VAR_TERM_NAME . self::VAR_END
        . ' is probable assigned more than once to the view "'
        . self::VAR_START . self::VAR_VIEW_NAME . self::VAR_END
        . ' in the import json part "'
        . self::VAR_START . self::VAR_JSON_PART . self::VAR_END
        . '".';
    case IMPORT_NOT_FIND_VIEW = 'Cannot find view "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" when importing '
        . self::VAR_START . self::VAR_ID . self::VAR_END;
    case IMPORT_NOT_FIND_FORMULA = 'Cannot find formula "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" when importing '
        . self::VAR_START . self::VAR_ID . self::VAR_END;
    case FROM_NAME_NOT_EMPTY = 'from name should not be empty at "'
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END
        . '"';
    case TO_NAME_NOT_EMPTY = 'to name should not be empty at "'
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END
        . '"';
    case TRIPLE_VERB_CREATED = 'verb "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" for triple "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" created';
    case TRIPLE_VERB_MISSING = 'verb for triple "'
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . '" missing';
    case TRIPLE_VERB_NOT_FOUND = 'verb "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" not found';
    case TRIPLE_TYPE_MISSING = 'type for triple '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is missing';
    case FOR_TRIPLE = 'for triple "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '"';
    case FAILED_ADD_TRIPLE = 'Adding triple "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" failed';
    case REVERSE_ALREADY_EXISTS = 'The reverse of "'
        . self::VAR_START . self::VAR_SOURCE_NAME . self::VAR_END
        . ' '
        . self::VAR_START . self::VAR_VERB_NAME . self::VAR_END
        . ' '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" ' . self::ALREADY_EXISTS->value . '. Do you really want to create both sides?';
    case REF_ALREADY_EXISTS = 'reference  "'
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' from '
        . self::VAR_START . self::VAR_PHRASE . self::VAR_END
        . ' to '
        . self::VAR_START . self::VAR_URL_KEY . self::VAR_END
        . '" ' . self::ALREADY_EXISTS->value . '';
    case COMPONENT_LINK_ALREADY_EXISTS = 'component '
        . self::VAR_START . self::VAR_COMPONENT . self::VAR_END
        . ' is already connected to '
        . self::VAR_START . self::VAR_VIEW . self::VAR_END
        . ' as '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . '" ' . self::ALREADY_EXISTS->value . '';
    case FAILED_RELOAD_CLASS = 'Reload "'
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . '" failed';
    case FAILED_RELOAD_VALUE = 'Reload '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' '
        . self::VAR_START . self::VAR_VAL_ID . self::VAR_END
        . '" failed';
    case FAILED_RELOAD_OBJECT = 'Reload '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" failed';
    case TRIPLE_VERB_SET = 'verb for triple '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' set to '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END;
    case FAILED_SAVE_FORMULA_TRIGGER = 'saving the update trigger for formula '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' failed';
    case FAILED_ADD_FORMULA = 'Adding formula '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' failed.';
    case FORMULA_NOT_SIMILAR = 'Adding formula '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' '
        . self::VAR_START . self::VAR_VAL_ID . self::VAR_END;
    case FORMULA_TERM_MISSING = '"'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is missing in formula '
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . ' with the expression '
        . self::VAR_START . self::VAR_EXPRESSION . self::VAR_END;
    case FORMULA_FUNCTION_MISSING = 'formula_function_missing';
    case FORMULA_DIVISION_BY_ZERO = 'formula_division_by_zero';
    case FORMULA_FUNCTION_NO_NUMBER = 'formula_function_no_number';
    case FORMULA_NO_NUMBER = 'formula_no_number';
    case FORMULA_LIST_ARGUMENT = 'formula_list_argument';
    case FORMULA_LIST_TOO_LONG = 'formula_list_too_long';
    case FORMULA_WORD_RENAME_FAILED = 'formula "'
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END
        . '" cannot be renamed to '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' because ... ';
    case FORMULA_REF_EXPRESSION_MISSING = 'the reference is missing in formula '
        . self::VAR_START . self::VAR_FORMULA . self::VAR_END;

    case CANNOT_DELETE_TYPE_WITH_CODE_IS = 'the type  '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' with a link to the program code can only be delete by an administrator user';
    case ID_MISSING_FOR_DEL = 'Deleting of '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' not possible because database id is missing in '
        . self::VAR_START . self::VAR_NAME . self::VAR_END;

    case FAILED_ADD_GROUP = 'Adding group '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' failed (missing save maker).';
    case GROUP_IS_RESERVED = '"'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" '
        . self::VAR_START . self::VAR_JSON_TEXT . self::VAR_END;
    case USER_PROFILE_MISSING = 'user profile '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case PHRASE_TYPE_MISSING = 'phrase type '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case USER_STATUS_MISSING = 'user status '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    // TODO Prio 3 review: combine with VERB_MISSING_IMPORT ?
    case VERB_MISSING = 'verb '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case REFERENCE_TYPE_MISSING = 'reference type '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case VIEW_TYPE_MISSING = 'view type '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case VIEW_STYLE_MISSING = 'view style '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case COMPONENT_TYPE_MISSING = 'component type '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case COMPONENT_STYLE_MISSING = 'component style '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case FORMULA_LINK_TYPE_MISSING = 'formula link type '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case VIEW_LINK_TYPE_MISSING = 'view link type '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case COMPONENT_LINK_TYPE_MISSING = 'component link type '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case COMPONENT_POS_TYPE_MISSING = 'component position type '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case COMPONENT_LINK_STYLE_MISSING = 'component link style '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case JOB_STATUS_MISSING = 'job status '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case JOB_TYPE_MISSING = 'job type '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';

    case CACHE_STATUS_MISSING = 'cache status '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case CACHE_TYPE_MISSING = 'cache type '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';

    case SYS_LOG_TYPE_MISSING = 'system log type '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';
    case SYS_LOG_FUNCTION_MISSING = 'system log function '
        . self::VAR_START . self::VAR_TYPE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not found';

    case NO_UPDATE_PRIVILEGES =
        self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" ' . self::NO_PRIVILEGES->value . ' by user '
        . self::VAR_START . self::VAR_USER_NAME . self::VAR_END
        . ' with profile '
        . self::VAR_START . self::VAR_USER_PROFILE . self::VAR_END;

    case USER_NO_IMPORT_PRIVILEGES = 'user "'
        . self::VAR_START . self::VAR_USER_NAME . self::VAR_END
        . '" cannot be imported due to missing privileges of the requesting user '
        . self::VAR_START . self::VAR_USER_PROFILE . self::VAR_END;
    case USER_NO_ADD_PRIVILEGES = 'user "'
        . self::VAR_START . self::VAR_USER_NAME . self::VAR_END
        . '" cannot be added due to missing privileges of the requesting user '
        . self::VAR_START . self::VAR_USER_PROFILE . self::VAR_END;
    case USER_NO_UPDATE_PRIVILEGES = 'user "'
        . self::VAR_START . self::VAR_USER_NAME . self::VAR_END
        . '" cannot be updated due to missing privileges of the requesting user '
        . self::VAR_START . self::VAR_USER_PROFILE . self::VAR_END;
    case NOT_ALLOWED_TO = 'user "'
        . self::VAR_START . self::VAR_USER_NAME . self::VAR_END
        . '" with profile '
        . self::VAR_START . self::VAR_USER_PROFILE . self::VAR_END
        . ' is not permitted to update '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' of '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END;
    case USER_IS_RESERVED = 'user name "'
        . self::VAR_START . self::VAR_USER_NAME . self::VAR_END
        . '" is used by the system. Please use another name, which should not be one of these '
        . self::VAR_START . self::VAR_NAME_LIST . self::VAR_END;
    case ADMIN_MASK_DENIED = 'this view is only available for an administrator';
    case USER_CANNOT_DEL = 'user "'
        . self::VAR_START . self::VAR_USER_NAME . self::VAR_END
        . '" cannot be deleted because otherwise log entries would be lost';
    case DEFAULT_VALUES_RELOADING_FAILED = 'Reloading of the default values for '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' failed';

    case DB_INSERT_ID_MISSING = 'insert of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' does not return the expected database id';
    // reported instead of a database duplicate key error, which would only name the zero ids
    case DB_INSERT_NOT_READY = 'the '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is not added to the database, because it is not complete';
    case DB_PHRASE_MISSING = 'phrase '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is unexpected missing in database during import';
    case PHRASE_ID_AND_NAME_MISSING_IN = 'phrase id and name missing in '
        . self::VAR_START . self::VAR_NAME . self::VAR_END;
    case DB_TERM_MISSING = 'term '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is unexpected missing in database during import';


    case CONFLICT_DB_ID = 'Unexpected conflict of the database id. '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' != '
        . self::VAR_START . self::VAR_ID . self::VAR_END;

    case DB_CLEANUP_ERROR = 'There is '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" remaining in the database detected by '
        . self::VAR_START . self::VAR_FILE_NAME . self::VAR_END;

    case IMPORT_PHRASE_NOT_FOUND = 'Cannot find word or triple "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" when importing '
        . self::VAR_START . self::VAR_ID . self::VAR_END;
    case IMPORT_TERM_NOT_FOUND = 'Cannot find word, verb, triple or formula "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" when importing '
        . self::VAR_START . self::VAR_ID . self::VAR_END;

    case IMPORT_SOURCE_NOT_FOUND = 'Cannot find source "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" when importing '
        . self::VAR_START . self::VAR_ID . self::VAR_END;

    case MERGED_BY_NAME_WITH_STANDARD_OBJECT = 'A '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' with the name "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" ' . self::ALREADY_EXISTS->value . '. The '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME_CHK . self::VAR_END
        . '" created by other users is used.';
    case MERGED_BY_LINK_WITH_STANDARD_OBJECT = 'A '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' with the link "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" ' . self::ALREADY_EXISTS->value . '. The '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' "'
        . self::VAR_START . self::VAR_NAME_CHK . self::VAR_END
        . '" of created by other users is used.';
    case NAME_ALREADY_EXISTS = 'A '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' with the name "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" ' . self::ALREADY_EXISTS->value . '. Please use another '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . '.';
    case LINK_ALREADY_EXISTS = 'A '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' that links "'
        . self::VAR_START . self::VAR_NAME_FROM . self::VAR_END
        . '" to "'
        . self::VAR_START . self::VAR_NAME_TO . self::VAR_END
        . '" ' . self::ALREADY_EXISTS->value . '. Please select another '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' link.';
    case ALREADY_EXISTS = 'already exists';
    case KEY_TYPE_NAME = 'name';
    case KEY_TYPE_LINK = 'link';
    case LINK_EXTENDS = 'extends';
    case KEY_TYPE_EXTERNAL_KEY = 'external key';
    case CLASS_LIST_UNEXPECTED = 'Cannot create type for the list class '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' because no matching type has been assigned in the code';

    case CACHE_TYPE_INVALID = 'the database cache type for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is not valid';

    case CACHE_STATUS_INVALID = 'the database cache status for '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is not valid';

    case JOB_TYPE_INVALID = 'the job type for job '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is not valid';

    case JOB_ROW_MISSING = 'the database id for job '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is missing';

    case IP_RANGE_FROM_MISSING = 'the from value of the ip range '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is not valid';

    case IP_RANGE_TO_MISSING = 'the to value of the ip range '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is not valid';

    case TYPE_CODE_ID_MISSING = 'the code_id of '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' type for job '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' is missing';

    case VERB_UPDATE_FAILED = 'updating '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' to '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' for verb '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' failed';

    case VERB_ADD_FAILED = 'Adding verb '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' failed.';

    case SYS_MSG_USAGE = 'Used '
        . self::VAR_START . self::VAR_USAGE . self::VAR_END
        . ' times';

    // the singular of SYS_MSG_USAGE, because "Used 1 times" is wrong
    case SYS_MSG_USAGE_ONE = 'Used '
        . self::VAR_START . self::VAR_USAGE . self::VAR_END
        . ' time';


    case JOB_FORMULA_MISSING = 'Job '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' cannot be added, because formula is missing.';
    case JOB_WORD_MISSING = 'Job '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' cannot be added, because no words or triples are defined.';
    case JOB_ALREADY_ACTIVE = 'Job for phrases '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is already in the list of active jobs';

    case UPDATE_FAILED = 'updating '
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' to '
        . self::VAR_START . self::VAR_VALUE . self::VAR_END
        . ' for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' failed';

    case SANDBOX_NOT_SIMILAR = self::VAR_START . self::VAR_ID . self::VAR_END
        . ' seems to be not similar to '
        . self::VAR_START . self::VAR_ID_CHK . self::VAR_END;

    // for the change log
    case LOG_ADD = 'added';
    case LOG_UPDATE = 'changed';
    case LOG_DEL = 'deleted';
    case LOG_LINK = 'linked';
    case LOG_TO = 'to';
    // shown for a change of the object owner (the user_id field) instead of 'added user id'
    case LOG_SET_OWNER = 'set owner to';
    // shown after the action for a change in the user sandbox e.g. 'added user view id ""'
    case LOG_USER = 'user';
    // shown when a user sandbox change adds an empty field, i.e. removes the user overwrite for a
    // field, so 'added user view id ""' becomes 'remove user overwrite for view'
    case LOG_REMOVE_USER_OVERWRITE = 'remove user overwrite for';
    // shown after the user value of an overwrite to name the value of the shared standard object,
    // e.g. 'added user description "my text" instead of "the common text"'
    case LOG_INSTEAD_OF = 'instead of';
    // the change preview table column headers and the impact label
    case CHANGE_TBL_FIELD = 'change_tbl_field';
    case CHANGE_TBL_FROM = 'change_tbl_from';
    case CHANGE_TBL_TO = 'change_tbl_to';
    // the 'my' tab table column headers: the user value ('your') and the standard value ('instead')
    // of an overwritten field; the field column reuses CHANGE_TBL_FIELD
    case MY_TBL_YOUR = 'my_tbl_your';
    case MY_TBL_INSTEAD = 'my_tbl_instead';
    // the tooltip of the undo icon link that sets the overwritten field back to the standard value
    case MY_TBL_UNDO = 'my_tbl_undo';
    // the 'others' tab table column headers: the user that has done the overwrite and the value
    // of that user; the field and 'instead' columns reuse the my tab headers
    case OTHERS_TBL_USER = 'others_tbl_user';
    case OTHERS_TBL_VALUE = 'others_tbl_value';
    // the tooltip of the apply icon link that takes over the overwrite of another user
    case OTHERS_TBL_APPLY = 'others_tbl_apply';
    // the tooltip of the icon link of the all user overwrites column that opens the 'others' tab
    // of the changed object
    case OTHERS_TBL_SHOW = 'others_tbl_show';
    case POPUP_IMPACT = 'popup_impact';
    // the fallback unit for the impact of a change if no other impact unit is set
    case POPUP_IMPACT_UNIT_FALLBACK = 'happy_time_points';
    // shown as the impact number if the impact of the change cannot be calculated (yet)
    case POPUP_IMPACT_UNKNOWN = 'unknown';
    // the text of the link to request the recalculation of the impact of the change
    case POPUP_IMPACT_UPDATE = 'update';
    // the column headers of the change log table pure
    case CHANGE_LOG_TBL_WHEN = 'change_log_tbl_when';
    case CHANGE_LOG_TBL_WHO = 'change_log_tbl_who';
    case CHANGE_LOG_TBL_WHAT = 'change_log_tbl_what';
    // the header of the type column, which only a change log that lists more than one object has
    case CHANGE_LOG_TBL_TYPE = 'change_log_tbl_type';
    // separates the unit from the phrase of a value table column header, so that the header
    // reads like a sentence e.g. "cost in trillion EUR"
    case VALUE_TBL_UNIT = 'value_tbl_unit';

    // import
    case IMPORT_JSON = 'import';
    case COUNT = 'count';
    case LOAD = 'load';
    case DECODED = 'decoded';
    case CHECK = 'check';
    case PREPARE = 'prepare';
    case SAVE = 'save';
    case SAVE_SINGLE = 'save single';
    case SAVE_LIST = 'save list';
    case VALIDATE = 'validate';
    case PHRASE_MISSING = 'phrase missing';
    case PHRASE_MISSING_FROM = 'phrase missing from';
    case PHRASE_MISSING_TO = 'phrase missing to';
    case PHRASE_MISSING_ID = 'phrase id is zero';
    case PHRASE_ID_NOT_FOUND = 'phrase id not found';
    case TERM_ID_NOT_FOUND = 'term id not found';
    case NOT_USED_FOR_VERB = 'not used for verb';
    case NOT_USED_FOR_TRIPLES = 'not used for triples';
    case INFO_NOT_USED_FOR_FORMULAS = 'info_not_used_for_formulas';
    case INFO_NOT_USED_FOR_VALUES = 'info_not_used_for_values';
    case INFO_NOT_USED_FOR_RESULTS = 'info_not_used_for_results';
    case INFO_NO_SIMILAR_VALUES = 'info_no_similar_values';
    // shown on the result page if the calculation has used no value, formula or result of its own
    case INFO_NO_VALUES_USED = 'info_no_values_used';
    case INFO_NO_FORMULAS_USED = 'info_no_formulas_used';
    case INFO_NO_RESULTS_USED = 'info_no_results_used';
    case INFO_VIEW_HAS_NO_COMPONENTS = 'info_view_has_no_components';
    case INFO_NOT_USED_IN_VIEWS = 'info_not_used_in_views';
    case INFO_NOT_USED_BY_TERMS = 'info_not_used_by_terms';
    // shown on the search page if no word, triple, verb or formula matches the search pattern
    case INFO_NO_SEARCH_RESULT = 'info_no_search_result';
    // shown in the phrase selection of a new value if no word or triple starts with the typed chars
    case INFO_NO_PHRASE_FOR_PATTERN = 'info_no_phrase_for_pattern';
    // shown if a url field that expects a number e.g. the number of a new value gets a text
    case URL_VALUE_NOT_NUMERIC = 'url_value_not_numeric';
    // shown if a url or api field that expects a text gets a list or a field that expects an object gets a text
    case URL_VALUE_FORMAT_UNEXPECTED = 'url_value_format_unexpected';
    // shown instead of the formula selector of a phrase page if no formula can be offered
    case INFO_NO_FORMULA_TO_LINK = 'info_no_formula_to_link';
    // shown instead of the category selector of a phrase page if no category can be offered
    case INFO_NO_CATEGORY_TO_SELECT = 'info_no_category_to_select';
    // the title of the formula link confirm page
    case INFO_LINK_FORMULA_TO_PHRASE = 'info_link_formula_to_phrase';
    // the title of the confirm page section with the link that a new object gets with the same confirm
    case INFO_CONFIRM_LINK = 'info_confirm_link';
    // the text of the form that defines a phrase without an "is a" parent as one of the categories
    case INFO_DEFINE_PHRASE_AS = 'info_define_phrase_as';

    // e.g. if an import formula does not contain all needed parameters
    case FORMULA_NOT_VALID = 'formula is not valid';
    case TRIPLE_NOT_VALID = 'triple is not valid';

    // config
    case CONFIG_NOT_LOADED = 'cannot load config';
    case CONFIG_EMPTY = 'config is empty';
    case IP_LIST_EMPTY = 'ip range list is empty on import';
    case CONFIG_API_MESSAGE_EMPTY = 'config api message is empty';

    case ADD_USER_CONFIG_FAILED = 'adding of user configuration failed';

    // text to be shown in frontend
    // TODO Prio 2 add translation
    case AND_MORE_BEFORE = 'and';
    case OR = 'or';
    case SIGNUP = 'signup';
    case GO = 'go';
    case CANCEL_AND_GO = 'cancel_and_go';
    case BACK_LINK = 'back';
    case THREE_POINTS = '...';
    // shown in the confirm-change preview when a type field (share, protection, ...) has no value yet
    case NOT_SET = 'not_set';
    // the tooltips of the grey superscript behind a number that marks the value quality
    case QUALITY_MARK_ASSUMED = 'quality_mark_assumed';
    case QUALITY_MARK_NO_SOURCE = 'quality_mark_no_source';
    case QUALITY_MARK_PEER_REVIEWED = 'quality_mark_peer_reviewed';
    // the tooltip of the note of a converted number without a description (sandbox_value::note_mark)
    case QUALITY_MARK_CONVERTED = 'quality_mark_converted';
    // the last line of the tooltip of a result, because the link leads to the page of the result
    case RESULT_TOOLTIP_DETAILS = 'result_tooltip_details';
    // the tooltip of the grey "!" behind a result whose input has been deleted (result::outdated_mark)
    case RESULT_OUTDATED = 'result_outdated';
    // the tag behind the label of an assumption field: a number with a source or an estimate
    case FIELD_TAG_MEASURED = 'field_tag_measured';
    case FIELD_TAG_ASSUMED = 'field_tag_assumed';
    // the texts of the calculator editor script, which gets all messages with the prefix calc_editor_
    // (see system_page::calculator_editor_texts); the toolbar e.g. "Calculator editor for example PV installation"
    case CALC_EDITOR_FOR = 'calc_editor_for';
    case CALC_EDITOR_PHRASE_PLACEHOLDER = 'calc_editor_phrase_placeholder';
    case CALC_EDITOR_LOAD = 'calc_editor_load';
    case CALC_EDITOR_LOADING = 'calc_editor_loading';
    case CALC_EDITOR_NO_CHANGES = 'calc_editor_no_changes';
    case CALC_EDITOR_CHANGE = 'calc_editor_change';
    case CALC_EDITOR_CHANGES = 'calc_editor_changes';
    case CALC_EDITOR_WARNING = 'calc_editor_warning';
    case CALC_EDITOR_WARNINGS = 'calc_editor_warnings';
    case CALC_EDITOR_UNDO = 'calc_editor_undo';
    case CALC_EDITOR_UNDO_TIP = 'calc_editor_undo_tip';
    case CALC_EDITOR_REDO = 'calc_editor_redo';
    case CALC_EDITOR_REDO_TIP = 'calc_editor_redo_tip';
    case CALC_EDITOR_DISCARD_CHANGES = 'calc_editor_discard_changes';
    case CALC_EDITOR_DISCARD_TIP = 'calc_editor_discard_tip';
    case CALC_EDITOR_VIEW_PAGE = 'calc_editor_view_page';
    // the button that saves the loaded phraseData answer of the page phrase as a json file on the device
    case CALC_EDITOR_EXPORT = 'calc_editor_export';
    case CALC_EDITOR_EXPORT_TIP = 'calc_editor_export_tip';
    case CALC_EDITOR_EXPORTED = 'calc_editor_exported';
    // the button that imports a json file into the pod and loads its page phrase into the editor
    case CALC_EDITOR_IMPORT = 'calc_editor_import';
    case CALC_EDITOR_IMPORT_TIP = 'calc_editor_import_tip';
    case CALC_EDITOR_IMPORT_BLOCKED = 'calc_editor_import_blocked';
    case CALC_EDITOR_IMPORTING = 'calc_editor_importing';
    case CALC_EDITOR_IMPORTED = 'calc_editor_imported';
    case CALC_EDITOR_IMPORT_FAILED = 'calc_editor_import_failed';
    case CALC_EDITOR_IMPORT_NO_JSON = 'calc_editor_import_no_json';
    // the problems of a file that the editor does not send, because its names are wrong in any import (docs/json_structure.md)
    case CALC_EDITOR_IMPORT_INVALID = 'calc_editor_import_invalid';
    case CALC_EDITOR_IMPORT_WORD_TRIPLE = 'calc_editor_import_word_triple';
    // the link next to the import button to the format of the file
    case CALC_EDITOR_IMPORT_DOCS = 'calc_editor_import_docs';
    case CALC_EDITOR_IMPORT_DOCS_TIP = 'calc_editor_import_docs_tip';
    case CALC_EDITOR_SAVING = 'calc_editor_saving';
    case CALC_EDITOR_SAVE_TIP = 'calc_editor_save_tip';
    case CALC_EDITOR_CHIP_DATABASE = 'calc_editor_chip_database';
    // the three columns of the calculator editor and the tabs of the preview column
    case CALC_EDITOR_PAGE_STRUCTURE = 'calc_editor_page_structure';
    case CALC_EDITOR_ITEM_COUNT = 'calc_editor_item_count';
    case CALC_EDITOR_SETTINGS = 'calc_editor_settings';
    case CALC_EDITOR_TAB_PAGE = 'calc_editor_tab_page';
    case CALC_EDITOR_TAB_TEXTS = 'calc_editor_tab_texts';
    case CALC_EDITOR_TAB_CHANGES = 'calc_editor_tab_changes';
    // the json tab of the calculator editor and its copy
    case CALC_EDITOR_TAB_JSON = 'calc_editor_tab_json';
    case CALC_EDITOR_JSON_NOTE = 'calc_editor_json_note';
    case CALC_EDITOR_COPY = 'calc_editor_copy';
    case CALC_EDITOR_COPIED = 'calc_editor_copied';
    case CALC_EDITOR_COPY_MANUAL = 'calc_editor_copy_manual';
    // the PDF tab of the calculator editor, which the pod creates from the data of the editor
    case CALC_EDITOR_TAB_PDF = 'calc_editor_tab_pdf';
    case CALC_EDITOR_PDF_NOTE = 'calc_editor_pdf_note';
    case CALC_EDITOR_PDF_CREATE = 'calc_editor_pdf_create';
    case CALC_EDITOR_PDF_OFFLINE = 'calc_editor_pdf_offline';
    case CALC_EDITOR_PDF_CREATING = 'calc_editor_pdf_creating';
    case CALC_EDITOR_PDF_CREATED = 'calc_editor_pdf_created';
    case CALC_EDITOR_PDF_FAILED = 'calc_editor_pdf_failed';
    // the lists of a calculator page, the kinds of their items and the links to add an item
    case CALC_EDITOR_LIST_COLUMNS = 'calc_editor_list_columns';
    case CALC_EDITOR_LIST_ROWGROUPS = 'calc_editor_list_rowgroups';
    case CALC_EDITOR_LIST_DETAILS = 'calc_editor_list_details';
    case CALC_EDITOR_LIST_ARGUMENTS = 'calc_editor_list_arguments';
    case CALC_EDITOR_LIST_VERDICT = 'calc_editor_list_verdict';
    case CALC_EDITOR_LIST_SENSITIVITY = 'calc_editor_list_sensitivity';
    case CALC_EDITOR_LIST_PRESETS = 'calc_editor_list_presets';
    case CALC_EDITOR_LIST_NOTES = 'calc_editor_list_notes';
    case CALC_EDITOR_KIND_PAGE = 'calc_editor_kind_page';
    case CALC_EDITOR_KIND_INPUT = 'calc_editor_kind_input';
    case CALC_EDITOR_KIND_ASSUMPTION = 'calc_editor_kind_assumption';
    case CALC_EDITOR_KIND_COLUMN = 'calc_editor_kind_column';
    case CALC_EDITOR_KIND_ROWGROUP = 'calc_editor_kind_rowgroup';
    case CALC_EDITOR_KIND_ROW = 'calc_editor_kind_row';
    case CALC_EDITOR_KIND_FILTER = 'calc_editor_kind_filter';
    case CALC_EDITOR_KIND_DETAIL = 'calc_editor_kind_detail';
    case CALC_EDITOR_KIND_DCOL = 'calc_editor_kind_dcol';
    case CALC_EDITOR_KIND_DEXTRA = 'calc_editor_kind_dextra';
    case CALC_EDITOR_KIND_DFILTER = 'calc_editor_kind_dfilter';
    case CALC_EDITOR_KIND_SUB = 'calc_editor_kind_sub';
    case CALC_EDITOR_KIND_ARGUMENT = 'calc_editor_kind_argument';
    case CALC_EDITOR_KIND_VERDICT = 'calc_editor_kind_verdict';
    case CALC_EDITOR_KIND_SAXIS = 'calc_editor_kind_saxis';
    case CALC_EDITOR_KIND_SLEVEL = 'calc_editor_kind_slevel';
    case CALC_EDITOR_KIND_PRESET = 'calc_editor_kind_preset';
    case CALC_EDITOR_KIND_NOTE = 'calc_editor_kind_note';
    case CALC_EDITOR_ADD_INPUT = 'calc_editor_add_input';
    case CALC_EDITOR_ADD_ASSUMPTION = 'calc_editor_add_assumption';
    case CALC_EDITOR_ADD_COLUMN = 'calc_editor_add_column';
    case CALC_EDITOR_ADD_ROWGROUP = 'calc_editor_add_rowgroup';
    case CALC_EDITOR_ADD_ROW = 'calc_editor_add_row';
    case CALC_EDITOR_ADD_FILTER = 'calc_editor_add_filter';
    case CALC_EDITOR_ADD_DETAIL = 'calc_editor_add_detail';
    case CALC_EDITOR_ADD_DCOL = 'calc_editor_add_dcol';
    case CALC_EDITOR_ADD_DEXTRA = 'calc_editor_add_dextra';
    case CALC_EDITOR_ADD_ARGUMENT = 'calc_editor_add_argument';
    // the fields of a pro or contra argument: the claim triple from the reason to the claim argued about
    case CALC_EDITOR_ARGUMENT_REASON = 'calc_editor_argument_reason';
    case CALC_EDITOR_ARGUMENT_SIDE = 'calc_editor_argument_side';
    case CALC_EDITOR_ARGUMENT_PRO = 'calc_editor_argument_pro';
    case CALC_EDITOR_ARGUMENT_CONTRA = 'calc_editor_argument_contra';
    case CALC_EDITOR_ARGUMENT_TARGET = 'calc_editor_argument_target';
    case CALC_EDITOR_ARGUMENT_TEXT = 'calc_editor_argument_text';
    case CALC_EDITOR_ARGUMENT_TEXT_NOTE = 'calc_editor_argument_text_note';
    // the states of the verdict and the texts of the verdict box below them
    case CALC_EDITOR_ADD_VERDICT = 'calc_editor_add_verdict';
    case CALC_EDITOR_VERDICT_BOX = 'calc_editor_verdict_box';
    case CALC_EDITOR_VERDICT_BOX_NOTE = 'calc_editor_verdict_box_note';
    case CALC_EDITOR_VERDICT_SCALE = 'calc_editor_verdict_scale';
    case CALC_EDITOR_VERDICT_SCALE_NOTE = 'calc_editor_verdict_scale_note';
    case CALC_EDITOR_VERDICT_NOTE = 'calc_editor_verdict_note';
    case CALC_EDITOR_VERDICT_RESULT = 'calc_editor_verdict_result';
    case CALC_EDITOR_VERDICT_RESULT_NOTE = 'calc_editor_verdict_result_note';
    case CALC_EDITOR_VERDICT_THRESHOLD = 'calc_editor_verdict_threshold';
    case CALC_EDITOR_VERDICT_THRESHOLD_NOTE = 'calc_editor_verdict_threshold_note';
    case CALC_EDITOR_VERDICT_SCALE_MIN = 'calc_editor_verdict_scale_min';
    case CALC_EDITOR_VERDICT_SCALE_MAX = 'calc_editor_verdict_scale_max';
    case CALC_EDITOR_VERDICT_SCALE_LIMIT_NOTE = 'calc_editor_verdict_scale_limit_note';
    // the axes, their values and the cells of the sensitivity table
    case CALC_EDITOR_ADD_SAXIS = 'calc_editor_add_saxis';
    case CALC_EDITOR_ADD_SLEVEL = 'calc_editor_add_slevel';
    case CALC_EDITOR_SENSITIVITY_BOX = 'calc_editor_sensitivity_box';
    case CALC_EDITOR_SENSITIVITY_BOX_NOTE = 'calc_editor_sensitivity_box_note';
    case CALC_EDITOR_SENSITIVITY_HINT = 'calc_editor_sensitivity_hint';
    case CALC_EDITOR_SENSITIVITY_CELL_MAIN = 'calc_editor_sensitivity_cell_main';
    case CALC_EDITOR_SENSITIVITY_CELL_MAIN_NOTE = 'calc_editor_sensitivity_cell_main_note';
    case CALC_EDITOR_SENSITIVITY_CELL_CHANGE = 'calc_editor_sensitivity_cell_change';
    case CALC_EDITOR_SENSITIVITY_CELL_CHANGE_NOTE = 'calc_editor_sensitivity_cell_change_note';
    case CALC_EDITOR_SENSITIVITY_NUMBER = 'calc_editor_sensitivity_number';
    case CALC_EDITOR_SENSITIVITY_NUMBER_NOTE = 'calc_editor_sensitivity_number_note';
    // the buttons that set several inputs at once and the numbers that each of them sets
    case CALC_EDITOR_ADD_PRESET = 'calc_editor_add_preset';
    case CALC_EDITOR_PRESET_VALUES = 'calc_editor_preset_values';
    case CALC_EDITOR_PRESET_VALUES_NOTE = 'calc_editor_preset_values_note';
    case CALC_EDITOR_ADD_NOTE = 'calc_editor_add_note';
    case CALC_EDITOR_NOTE_TEXT = 'calc_editor_note_text';
    case CALC_EDITOR_NOTE_TEXT_NOTE = 'calc_editor_note_text_note';
    case CALC_EDITOR_LIST_SOURCES = 'calc_editor_list_sources';
    case CALC_EDITOR_KIND_SOURCE = 'calc_editor_kind_source';
    case CALC_EDITOR_SOURCE_NAME = 'calc_editor_source_name';
    case CALC_EDITOR_SOURCE_NAME_NOTE = 'calc_editor_source_name_note';
    case CALC_EDITOR_SOURCE_DESCRIPTION = 'calc_editor_source_description';
    case CALC_EDITOR_SOURCE_DESCRIPTION_NOTE = 'calc_editor_source_description_note';
    case CALC_EDITOR_SOURCE_URL = 'calc_editor_source_url';
    case CALC_EDITOR_SOURCE_DOI = 'calc_editor_source_doi';
    // where the shown label, hint or highlight of an item comes from e.g. "Empty: shows the phrase name."
    case CALC_EDITOR_FROM_ITEM = 'calc_editor_from_item';
    case CALC_EDITOR_FROM_NOTHING = 'calc_editor_from_nothing';
    case CALC_EDITOR_FROM_PHRASE_NAME = 'calc_editor_from_phrase_name';
    case CALC_EDITOR_FROM_PHRASE_LABEL = 'calc_editor_from_phrase_label';
    case CALC_EDITOR_FROM_OTHER_LABEL = 'calc_editor_from_other_label';
    case CALC_EDITOR_FROM_OTHER_NAME = 'calc_editor_from_other_name';
    case CALC_EDITOR_FROM_PHRASE_HINT = 'calc_editor_from_phrase_hint';
    case CALC_EDITOR_FROM_PHRASE = 'calc_editor_from_phrase';
    case CALC_EDITOR_FROM_FILTER_PHRASE = 'calc_editor_from_filter_phrase';
    case CALC_EDITOR_NO_PHRASE_YET = 'calc_editor_no_phrase_yet';
    // the warnings of the changes before a save
    case CALC_EDITOR_WARN_TRIPLE_TWICE = 'calc_editor_warn_triple_twice';
    case CALC_EDITOR_WARN_NAME_TWICE = 'calc_editor_warn_name_twice';
    case CALC_EDITOR_WARN_NO_PHRASE = 'calc_editor_warn_no_phrase';
    // the page structure
    case CALC_EDITOR_KEY_ROW_TIP = 'calc_editor_key_row_tip';
    case CALC_EDITOR_CHIP_KEY = 'calc_editor_chip_key';
    case CALC_EDITOR_CHIP_SIMPLE = 'calc_editor_chip_simple';
    case CALC_EDITOR_SIGN_TIP = 'calc_editor_sign_tip';
    case CALC_EDITOR_CHIP_SELECT = 'calc_editor_chip_select';
    case CALC_EDITOR_PHRASE_SELECTOR = 'calc_editor_phrase_selector';
    case CALC_EDITOR_CHIP_NEW = 'calc_editor_chip_new';
    case CALC_EDITOR_CHIP_NO_PHRASE = 'calc_editor_chip_no_phrase';
    case CALC_EDITOR_CHIP_CHANGED = 'calc_editor_chip_changed';
    case CALC_EDITOR_CHIP_SHARED = 'calc_editor_chip_shared';
    case CALC_EDITOR_MOVE_UP = 'calc_editor_move_up';
    case CALC_EDITOR_MOVE_DOWN = 'calc_editor_move_down';
    case CALC_EDITOR_REMOVE = 'calc_editor_remove';
    case CALC_EDITOR_PAGE_NODE = 'calc_editor_page_node';
    case CALC_EDITOR_LIST_EMPTY = 'calc_editor_list_empty';
    // the settings of the page
    case CALC_EDITOR_PAGE_PHRASE = 'calc_editor_page_phrase';
    case CALC_EDITOR_READ_FROM = 'calc_editor_read_from';
    case CALC_EDITOR_PAGE_TITLE = 'calc_editor_page_title';
    case CALC_EDITOR_LEAD_TEXT = 'calc_editor_lead_text';
    case CALC_EDITOR_MORE_TEXT = 'calc_editor_more_text';
    case CALC_EDITOR_MORE_TEXT_NOTE = 'calc_editor_more_text_note';
    case CALC_EDITOR_LIST_HEADINGS = 'calc_editor_list_headings';
    case CALC_EDITOR_NO_HEADING = 'calc_editor_no_heading';
    case CALC_EDITOR_LABEL_OF = 'calc_editor_label_of';
    case CALC_EDITOR_PAGE_HELP = 'calc_editor_page_help';
    // the settings of an item
    case CALC_EDITOR_PHRASE = 'calc_editor_phrase';
    case CALC_EDITOR_PHRASE_SHORT_PLACEHOLDER = 'calc_editor_phrase_short_placeholder';
    case CALC_EDITOR_NOT_IN_FILE = 'calc_editor_not_in_file';
    case CALC_EDITOR_LABEL_OWN_NOTE = 'calc_editor_label_own_note';
    case CALC_EDITOR_EMPTY_SHOWS = 'calc_editor_empty_shows';
    case CALC_EDITOR_LABEL_PAGE = 'calc_editor_label_page';
    case CALC_EDITOR_HINT_PAGE = 'calc_editor_hint_page';
    case CALC_EDITOR_ALREADY_KEY_ROW = 'calc_editor_already_key_row';
    case CALC_EDITOR_BOLD_ROW = 'calc_editor_bold_row';
    case CALC_EDITOR_KEY_ROW_PAGE = 'calc_editor_key_row_page';
    case CALC_EDITOR_SHOW_SIGN = 'calc_editor_show_sign';
    case CALC_EDITOR_SIGN_NOTE = 'calc_editor_sign_note';
    case CALC_EDITOR_SIMPLE_PAGE = 'calc_editor_simple_page';
    case CALC_EDITOR_SIMPLE_SHOW = 'calc_editor_simple_show';
    case CALC_EDITOR_SIMPLE_NOTE = 'calc_editor_simple_note';
    case CALC_EDITOR_SIMPLE_LABEL = 'calc_editor_simple_label';
    case CALC_EDITOR_SIMPLE_TEXT = 'calc_editor_simple_text';
    case CALC_EDITOR_TRIPLE_NAME = 'calc_editor_triple_name';
    case CALC_EDITOR_FOLLOWS_PHRASE = 'calc_editor_follows_phrase';
    case CALC_EDITOR_TRIPLE_NAME_NOTE = 'calc_editor_triple_name_note';
    case CALC_EDITOR_REMOVE_ITEM = 'calc_editor_remove_item';
    case CALC_EDITOR_SHOWN_NUMBER = 'calc_editor_shown_number';
    case CALC_EDITOR_VALUE_NOTE = 'calc_editor_value_note';
    // the shared settings of a phrase
    case CALC_EDITOR_PHRASE_BOX = 'calc_editor_phrase_box';
    case CALC_EDITOR_PHRASE_BOX_NOTE = 'calc_editor_phrase_box_note';
    case CALC_EDITOR_GENERAL_LABEL = 'calc_editor_general_label';
    case CALC_EDITOR_GENERAL_HINT = 'calc_editor_general_hint';
    case CALC_EDITOR_KEY_FIGURE = 'calc_editor_key_figure';
    case CALC_EDITOR_SIDE_RESULTS = 'calc_editor_side_results';
    case CALC_EDITOR_SIDE_NOTE = 'calc_editor_side_note';
    case CALC_EDITOR_SIDE_PHRASE = 'calc_editor_side_phrase';
    case CALC_EDITOR_REMOVE_SIDE = 'calc_editor_remove_side';
    case CALC_EDITOR_ADD_SIDE = 'calc_editor_add_side';
    case CALC_EDITOR_FIELD_TYPE = 'calc_editor_field_type';
    case CALC_EDITOR_TYPE_NUMBER = 'calc_editor_type_number';
    case CALC_EDITOR_TYPE_LIMITS = 'calc_editor_type_limits';
    case CALC_EDITOR_MINIMUM = 'calc_editor_minimum';
    case CALC_EDITOR_MAXIMUM = 'calc_editor_maximum';
    case CALC_EDITOR_STEP = 'calc_editor_step';
    case CALC_EDITOR_VALUE_PHRASES = 'calc_editor_value_phrases';
    case CALC_EDITOR_VALUE_PHRASES_NOTE = 'calc_editor_value_phrases_note';
    case CALC_EDITOR_VALUE_PHRASE = 'calc_editor_value_phrase';
    case CALC_EDITOR_REMOVE_VALUE_PHRASE = 'calc_editor_remove_value_phrase';
    case CALC_EDITOR_ADD_VALUE_PHRASE = 'calc_editor_add_value_phrase';
    case CALC_EDITOR_OPTIONS = 'calc_editor_options';
    case CALC_EDITOR_OPTIONS_NOTE = 'calc_editor_options_note';
    case CALC_EDITOR_OPTION_PHRASE = 'calc_editor_option_phrase';
    case CALC_EDITOR_OPTION_LABEL = 'calc_editor_option_label';
    case CALC_EDITOR_MOVE_OPTION_UP = 'calc_editor_move_option_up';
    case CALC_EDITOR_REMOVE_OPTION = 'calc_editor_remove_option';
    case CALC_EDITOR_ADD_OPTION = 'calc_editor_add_option';
    case CALC_EDITOR_OPTIONS_ISA = 'calc_editor_options_isa';
    case CALC_EDITOR_OPTIONS_ISA_NOTE = 'calc_editor_options_isa_note';
    case CALC_EDITOR_ISA_OPTION_PHRASE = 'calc_editor_isa_option_phrase';
    case CALC_EDITOR_ADD_ISA_OPTION = 'calc_editor_add_isa_option';
    case CALC_EDITOR_VALUE_BASED = 'calc_editor_value_based';
    case CALC_EDITOR_VALUE_BASED_NOTE = 'calc_editor_value_based_note';
    case CALC_EDITOR_SELECTED_ON = 'calc_editor_selected_on';
    case CALC_EDITOR_FIRST_OPTION = 'calc_editor_first_option';
    case CALC_EDITOR_USES_NOTE = 'calc_editor_uses_note';
    // the preview of the calculator page
    case CALC_EDITOR_NO_OPTIONS = 'calc_editor_no_options';
    case CALC_EDITOR_NO_VALUE = 'calc_editor_no_value';
    case CALC_EDITOR_LEGEND_CLICK = 'calc_editor_legend_click';
    case CALC_EDITOR_LEGEND_NUMBERS = 'calc_editor_legend_numbers';
    case CALC_EDITOR_NO_INPUTS = 'calc_editor_no_inputs';
    case CALC_EDITOR_NO_ASSUMPTIONS = 'calc_editor_no_assumptions';
    case CALC_EDITOR_OTHER_OPERANDS = 'calc_editor_other_operands';
    case CALC_EDITOR_NO_ROW_GROUPS = 'calc_editor_no_row_groups';
    case CALC_EDITOR_NO_ROWS = 'calc_editor_no_rows';
    case CALC_EDITOR_ROWS_NOTE = 'calc_editor_rows_note';
    case CALC_EDITOR_FORMULAS_NOTE = 'calc_editor_formulas_note';
    // the list of all texts
    case CALC_EDITOR_LIST_HEADING = 'calc_editor_list_heading';
    case CALC_EDITOR_KIND_HINT = 'calc_editor_kind_hint';
    case CALC_EDITOR_PHRASE_LABEL = 'calc_editor_phrase_label';
    case CALC_EDITOR_PHRASE_HINT = 'calc_editor_phrase_hint';
    case CALC_EDITOR_OPTION_OF = 'calc_editor_option_of';
    case CALC_EDITOR_TEXTS_INTRO = 'calc_editor_texts_intro';
    case CALC_EDITOR_TEXTS_SHARED = 'calc_editor_texts_shared';
    case CALC_EDITOR_COL_TRIPLE = 'calc_editor_col_triple';
    case CALC_EDITOR_COL_TEXT = 'calc_editor_col_text';
    // the list of the changes
    case CALC_EDITOR_CHECK_BEFORE_SAVING = 'calc_editor_check_before_saving';
    case CALC_EDITOR_NO_CHANGES_SINCE = 'calc_editor_no_changes_since';
    case CALC_EDITOR_SAVE_SENDS = 'calc_editor_save_sends';
    case CALC_EDITOR_ADDED_TRIPLES = 'calc_editor_added_triples';
    case CALC_EDITOR_CHANGED_TRIPLES = 'calc_editor_changed_triples';
    case CALC_EDITOR_REMOVED_TRIPLES = 'calc_editor_removed_triples';
    case CALC_EDITOR_VALUES = 'calc_editor_values';
    case CALC_EDITOR_NEW_WORDS = 'calc_editor_new_words';
    case CALC_EDITOR_CHANGED_FORMULAS = 'calc_editor_changed_formulas';
    case CALC_EDITOR_CHANGED_SOURCES = 'calc_editor_changed_sources';
    // the notices and toasts of the load, the save, the undo and the draft
    case CALC_EDITOR_REMOVED = 'calc_editor_removed';
    case CALC_EDITOR_DISCARDED = 'calc_editor_discarded';
    case CALC_EDITOR_POD_ANSWERED = 'calc_editor_pod_answered';
    case CALC_EDITOR_POD_UNREACHABLE = 'calc_editor_pod_unreachable';
    case CALC_EDITOR_SAVED_CHANGE = 'calc_editor_saved_change';
    case CALC_EDITOR_SAVED_CHANGES = 'calc_editor_saved_changes';
    case CALC_EDITOR_SAVE_REFUSED = 'calc_editor_save_refused';
    // shown below a refusal with the status 401 e.g. without the token of the session, with a link to the login
    case CALC_EDITOR_RELOGIN = 'calc_editor_relogin';
    case CALC_EDITOR_RELOGIN_LINK = 'calc_editor_relogin_link';
    case CALC_EDITOR_NO_ANSWER = 'calc_editor_no_answer';
    case CALC_EDITOR_OWN_VERSION = 'calc_editor_own_version';
    case CALC_EDITOR_SHARED_VERSION = 'calc_editor_shared_version';
    case CALC_EDITOR_NOT_CONFIRMED = 'calc_editor_not_confirmed';
    case CALC_EDITOR_SAVE_NOT_CONFIRMED = 'calc_editor_save_not_confirmed';
    case CALC_EDITOR_NO_LISTS = 'calc_editor_no_lists';
    case CALC_EDITOR_PHRASE_NOT_FOUND = 'calc_editor_phrase_not_found';
    // a list answer with each phrase once names a phrase id that its phrase list does not contain
    case API_PHRASE_ID_MISSING = 'api_phrase_id_missing';
    // the answer of an api call cannot be read as json, e.g. because a status line follows it
    case API_ANSWER_UNREADABLE = 'api_answer_unreadable';
    case CALC_EDITOR_VERB_UNKNOWN = 'calc_editor_verb_unknown';
    case CALC_EDITOR_READ_FAILED = 'calc_editor_read_failed';
    case CALC_EDITOR_ENTER_NAME = 'calc_editor_enter_name';
    case CALC_EDITOR_UNSAVED_LOST = 'calc_editor_unsaved_lost';
    case CALC_EDITOR_LOAD_ANYWAY = 'calc_editor_load_anyway';
    case CALC_EDITOR_CANCEL = 'calc_editor_cancel';
    case CALC_EDITOR_LOADED = 'calc_editor_loaded';
    case CALC_EDITOR_OFFLINE_ONLY = 'calc_editor_offline_only';
    case CALC_EDITOR_READING = 'calc_editor_reading';
    case CALC_EDITOR_NOT_ON_POD = 'calc_editor_not_on_pod';
    case CALC_EDITOR_READING_ID = 'calc_editor_reading_id';
    case CALC_EDITOR_UNSAVED_FROM = 'calc_editor_unsaved_from';
    case CALC_EDITOR_RESTORE = 'calc_editor_restore';
    case CALC_EDITOR_DISCARD = 'calc_editor_discard';
    case CALC_EDITOR_RESTORED = 'calc_editor_restored';
    // the texts of the formula editor script, which gets all messages with the prefix formula_editor_
    // (see system_page::formula_editor_texts); the hosts, the toolbar and the tabs
    case FORMULA_EDITOR_TITLE = 'formula_editor_title';
    case FORMULA_EDITOR_FORMULA = 'formula_editor_formula';
    case FORMULA_EDITOR_RESULTS = 'formula_editor_results';
    case FORMULA_EDITOR_FORMULAS = 'formula_editor_formulas';
    case FORMULA_EDITOR_FORMULAS_OF_PAGE = 'formula_editor_formulas_of_page';
    case FORMULA_EDITOR_PHRASE = 'formula_editor_phrase';
    case FORMULA_EDITOR_OTHER_PAGE_PLACEHOLDER = 'formula_editor_other_page_placeholder';
    case FORMULA_EDITOR_LOAD = 'formula_editor_load';
    case FORMULA_EDITOR_FILTER_PLACEHOLDER = 'formula_editor_filter_placeholder';
    case FORMULA_EDITOR_PAGE = 'formula_editor_page';
    case FORMULA_EDITOR_NO_CHANGES = 'formula_editor_no_changes';
    case FORMULA_EDITOR_DISCARD_ALL = 'formula_editor_discard_all';
    case FORMULA_EDITOR_SAVE_COUNT = 'formula_editor_save_count';
    case FORMULA_EDITOR_TAB_COMPARE = 'formula_editor_tab_compare';
    case FORMULA_EDITOR_TAB_CHANGES = 'formula_editor_tab_changes';
    // why an expression cannot be parsed
    case FORMULA_EDITOR_ERR_QUOTES_EMPTY = 'formula_editor_err_quotes_empty';
    case FORMULA_EDITOR_ERR_COMMA_JOIN = 'formula_editor_err_comma_join';
    case FORMULA_EDITOR_ERR_COMMA_PLACE = 'formula_editor_err_comma_place';
    case FORMULA_EDITOR_ERR_CHAR = 'formula_editor_err_char';
    case FORMULA_EDITOR_ERR_COMMA_END = 'formula_editor_err_comma_end';
    case FORMULA_EDITOR_ERR_NO_EQUAL = 'formula_editor_err_no_equal';
    case FORMULA_EDITOR_ERR_LEFT = 'formula_editor_err_left';
    case FORMULA_EDITOR_ERR_RIGHT = 'formula_editor_err_right';
    case FORMULA_EDITOR_ERR_ARITHMETIC = 'formula_editor_err_arithmetic';
    case FORMULA_EDITOR_ERR_COMPARE_NOTE = 'formula_editor_err_compare_note';
    // the formula list, the editor of the expression and the phrase picker
    case FORMULA_EDITOR_FORMULA_COUNT = 'formula_editor_formula_count';
    case FORMULA_EDITOR_RESULT_ONE = 'formula_editor_result_one';
    case FORMULA_EDITOR_RESULT_MANY = 'formula_editor_result_many';
    case FORMULA_EDITOR_CHIP_CHANGED = 'formula_editor_chip_changed';
    case FORMULA_EDITOR_REMOVE_NAME = 'formula_editor_remove_name';
    case FORMULA_EDITOR_REPLACE_BY = 'formula_editor_replace_by';
    case FORMULA_EDITOR_ADD_PHRASE_TO = 'formula_editor_add_phrase_to';
    case FORMULA_EDITOR_PHRASE_COUNTS = 'formula_editor_phrase_counts';
    case FORMULA_EDITOR_IN_CONTEXT = 'formula_editor_in_context';
    case FORMULA_EDITOR_MORE_PHRASES = 'formula_editor_more_phrases';
    case FORMULA_EDITOR_PHRASES_OF_OPERAND = 'formula_editor_phrases_of_operand';
    case FORMULA_EDITOR_ADD_PHRASE = 'formula_editor_add_phrase';
    case FORMULA_EDITOR_PICKER_NOTE = 'formula_editor_picker_note';
    case FORMULA_EDITOR_SEARCH_PHRASE = 'formula_editor_search_phrase';
    case FORMULA_EDITOR_NUMBER = 'formula_editor_number';
    case FORMULA_EDITOR_OPERATOR = 'formula_editor_operator';
    case FORMULA_EDITOR_EDIT_EXPRESSION = 'formula_editor_edit_expression';
    case FORMULA_EDITOR_CLICK_TOKEN = 'formula_editor_click_token';
    case FORMULA_EDITOR_INSERT_AFTER = 'formula_editor_insert_after';
    case FORMULA_EDITOR_MORE_SYMBOLS = 'formula_editor_more_symbols';
    case FORMULA_EDITOR_INS_PHRASE = 'formula_editor_ins_phrase';
    case FORMULA_EDITOR_INS_NUMBER = 'formula_editor_ins_number';
    case FORMULA_EDITOR_SELECTION = 'formula_editor_selection';
    case FORMULA_EDITOR_MOVE_LEFT = 'formula_editor_move_left';
    case FORMULA_EDITOR_MOVE_RIGHT = 'formula_editor_move_right';
    case FORMULA_EDITOR_REMOVE = 'formula_editor_remove';
    case FORMULA_EDITOR_SELECT_FORMULA = 'formula_editor_select_formula';
    case FORMULA_EDITOR_DISCARD = 'formula_editor_discard';
    case FORMULA_EDITOR_ADD_OPERAND_TIP = 'formula_editor_add_operand_tip';
    case FORMULA_EDITOR_EXPRESSION = 'formula_editor_expression';
    case FORMULA_EDITOR_EXPRESSION_TEXT = 'formula_editor_expression_text';
    case FORMULA_EDITOR_EXPRESSION_TEXT_NOTE = 'formula_editor_expression_text_note';
    // the compare of the results until now and after the save
    case FORMULA_EDITOR_NO_VALUE_NAMES = 'formula_editor_no_value_names';
    case FORMULA_EDITOR_KIND_VALUE = 'formula_editor_kind_value';
    case FORMULA_EDITOR_KIND_RESULT = 'formula_editor_kind_result';
    case FORMULA_EDITOR_OUTSIDE_TIP = 'formula_editor_outside_tip';
    case FORMULA_EDITOR_OUTSIDE = 'formula_editor_outside';
    case FORMULA_EDITOR_NOT_CALCULATED = 'formula_editor_not_calculated';
    case FORMULA_EDITOR_CHIP_SAME = 'formula_editor_chip_same';
    case FORMULA_EDITOR_CHIP_CHANGES = 'formula_editor_chip_changes';
    case FORMULA_EDITOR_CHIP_MISSING = 'formula_editor_chip_missing';
    case FORMULA_EDITOR_SELECT_COMPARE = 'formula_editor_select_compare';
    case FORMULA_EDITOR_OWN_RESULT_ONE = 'formula_editor_own_result_one';
    case FORMULA_EDITOR_OWN_RESULT_MANY = 'formula_editor_own_result_many';
    case FORMULA_EDITOR_OWN_CHANGES_ONE = 'formula_editor_own_changes_one';
    case FORMULA_EDITOR_OWN_CHANGES_MANY = 'formula_editor_own_changes_many';
    case FORMULA_EDITOR_OWN_MISSING = 'formula_editor_own_missing';
    case FORMULA_EDITOR_OTHER_CHANGES = 'formula_editor_other_changes';
    case FORMULA_EDITOR_NO_RESULT_CHANGES = 'formula_editor_no_result_changes';
    case FORMULA_EDITOR_NO_STORED_RESULT = 'formula_editor_no_stored_result';
    case FORMULA_EDITOR_USES_CHANGED = 'formula_editor_uses_changed';
    case FORMULA_EDITOR_COMPARE_NOTE = 'formula_editor_compare_note';
    case FORMULA_EDITOR_COL_RESULT = 'formula_editor_col_result';
    case FORMULA_EDITOR_UNTIL_NOW = 'formula_editor_until_now';
    case FORMULA_EDITOR_AFTER_SAVE = 'formula_editor_after_save';
    // the changes, the save, the copy and the load
    case FORMULA_EDITOR_NO_FORMULA_CHANGED = 'formula_editor_no_formula_changed';
    case FORMULA_EDITOR_ERR_FIX = 'formula_editor_err_fix';
    case FORMULA_EDITOR_FORMULA_ONE = 'formula_editor_formula_one';
    case FORMULA_EDITOR_FORMULA_MANY = 'formula_editor_formula_many';
    case FORMULA_EDITOR_PAGE_RESULTS_ONE = 'formula_editor_page_results_one';
    case FORMULA_EDITOR_PAGE_RESULTS_MANY = 'formula_editor_page_results_many';
    case FORMULA_EDITOR_UPDATE_PUT = 'formula_editor_update_put';
    case FORMULA_EDITOR_COPY = 'formula_editor_copy';
    case FORMULA_EDITOR_APPLY_LOCAL_TIP = 'formula_editor_apply_local_tip';
    case FORMULA_EDITOR_APPLY_LOCAL = 'formula_editor_apply_local';
    case FORMULA_EDITOR_SAVE_POSTS = 'formula_editor_save_posts';
    case FORMULA_EDITOR_SAVING = 'formula_editor_saving';
    case FORMULA_EDITOR_POD_ANSWERED = 'formula_editor_pod_answered';
    case FORMULA_EDITOR_SAVED = 'formula_editor_saved';
    case FORMULA_EDITOR_NOT_SAVED = 'formula_editor_not_saved';
    case FORMULA_EDITOR_CHANGED_ONE = 'formula_editor_changed_one';
    case FORMULA_EDITOR_CHANGED_MANY = 'formula_editor_changed_many';
    case FORMULA_EDITOR_INVALID_TIP = 'formula_editor_invalid_tip';
    case FORMULA_EDITOR_COPIED = 'formula_editor_copied';
    case FORMULA_EDITOR_COPY_BLOCKED = 'formula_editor_copy_blocked';
    case FORMULA_EDITOR_LOADED = 'formula_editor_loaded';
    case FORMULA_EDITOR_LOAD_FAILED = 'formula_editor_load_failed';
    case FORMULA_EDITOR_APPLIED = 'formula_editor_applied';
    // the headings of the calculator input if the calculator triples name no label, and its button
    case CALCULATOR_INPUTS = 'calculator_inputs';
    case CALCULATOR_ASSUMPTIONS = 'calculator_assumptions';
    case CALCULATOR_SAVE = 'calculator_save';
    // the confirmation of one saved number with its label, the new and the old number, or that no number has been changed
    case CALCULATOR_SAVED = 'calculator_saved';
    // the confirmation of a number without a database row, of an added instance without a number and of an instance
    // whose numbers of the page the save has excluded
    case CALCULATOR_SAVED_NEW = 'calculator_saved_new';
    case CALCULATOR_ADDED_SAVED = 'calculator_added_saved';
    case CALCULATOR_REMOVED_SAVED = 'calculator_removed_saved';
    case CALCULATOR_NOTHING_CHANGED = 'calculator_nothing_changed';
    // the first header of the result table, the default summary of the details and the sources heading
    case CALCULATOR_RESULT = 'calculator_result';
    case CALCULATOR_DETAILS = 'calculator_details';
    case CALCULATOR_SOURCES = 'calculator_sources';
    // the two copy buttons of a detail table of a calculator page
    case CALCULATOR_COPY_JSON = 'calculator_copy_json';
    case CALCULATOR_COPY_CSV = 'calculator_copy_csv';
    case CALCULATOR_DIAGRAM_FINAL = 'calculator_diagram_final';
    // the label of the field for the name of a case above the save button and the reason if the api does not name one
    case CALCULATOR_CASE_NAME = 'calculator_case_name';
    case CALCULATOR_CASE_FAILED = 'calculator_case_failed';
    case CALCULATOR_CASE_NO_JS = 'calculator_case_no_js';
    // the column headers of the target positions and the heading of the formulas of the pdf report of a calculator page
    case CALCULATOR_REPORT_QUANTITY = 'calculator_report_quantity';
    case CALCULATOR_REPORT_SECURITY = 'calculator_report_security';
    case CALCULATOR_REPORT_ISIN = 'calculator_report_isin';
    case CALCULATOR_REPORT_CURRENCY = 'calculator_report_currency';
    case CALCULATOR_REPORT_PRICE = 'calculator_report_price';
    case CALCULATOR_REPORT_FX_RATE = 'calculator_report_fx_rate';
    case CALCULATOR_REPORT_VALUE_CHF = 'calculator_report_value_chf';
    case CALCULATOR_REPORT_VALUE_EUR = 'calculator_report_value_eur';
    case CALCULATOR_REPORT_FORMULAS = 'calculator_report_formulas';
    // the pdf of the definition of a calculator, which the PDF tab of the calculator editor creates (calculator_definition_report)
    case CALCULATOR_DEFINITION_FOOTER = 'calculator_definition_footer';
    // the page number on the right of the footer, also of the portfolio split report (calculator_report::add_footer)
    case CALCULATOR_DEFINITION_PAGE = 'calculator_definition_page';
    case CALCULATOR_DEFINITION_CREATED = 'calculator_definition_created';
    case CALCULATOR_DEFINITION_NO_CALCULATOR = 'calculator_definition_no_calculator';
    // the technical setup after the page: every object of the data that defines the page
    case CALCULATOR_DEFINITION_SETUP = 'calculator_definition_setup';
    case CALCULATOR_DEFINITION_VALUES_FROM = 'calculator_definition_values_from';
    case CALCULATOR_DEFINITION_VALUES_NO_SOURCE = 'calculator_definition_values_no_source';
    case CALCULATOR_DEFINITION_RESULTS_OF = 'calculator_definition_results_of';
    case CALCULATOR_DEFINITION_RESULTS_NO_FORMULA = 'calculator_definition_results_no_formula';
    case CALCULATOR_DEFINITION_SOURCES = 'calculator_definition_sources';
    case CALCULATOR_DEFINITION_WORDS = 'calculator_definition_words';
    case CALCULATOR_DEFINITION_TRIPLES = 'calculator_definition_triples';
    // the limits of an input field in a pdf report e.g. "from 3000 to 20000, step 100"
    case CALCULATOR_REPORT_LIMITS = 'calculator_report_limits';
    // the answer of the pdf of the definition if the request has no pdf
    case CALCULATOR_DEFINITION_NO_LOGIN = 'calculator_definition_no_login';
    case CALCULATOR_DEFINITION_NO_JSON = 'calculator_definition_no_json';
    // the steps that the page shows while the pdf report is created, its result and its failure
    case CALCULATOR_REPORT_STEP_LOAD = 'calculator_report_step_load';
    case CALCULATOR_REPORT_STEP_NUMBERS = 'calculator_report_step_numbers';
    case CALCULATOR_REPORT_STEP_POSITIONS = 'calculator_report_step_positions';
    case CALCULATOR_REPORT_STEP_TABLES = 'calculator_report_step_tables';
    case CALCULATOR_REPORT_STEP_FORMULAS = 'calculator_report_step_formulas';
    case CALCULATOR_REPORT_STEP_FILE = 'calculator_report_step_file';
    case CALCULATOR_REPORT_READY = 'calculator_report_ready';
    case CALCULATOR_REPORT_FAILED = 'calculator_report_failed';
    case CALCULATOR_REPORT_NONE = 'calculator_report_none';
    // the texts of the table editor script, which gets all messages with this prefix (see system_page::table_editor_texts)
    case TABLE_EDITOR_SHOW_TABLE = 'table_editor_show_table';
    case TABLE_EDITOR_NO_JS = 'table_editor_no_js';
    case TABLE_EDITOR_REFUSED = 'table_editor_refused';
    case TABLE_EDITOR_UNREACHABLE = 'table_editor_unreachable';
    // the label of a parameter group or field of the table editor is table_editor_<key> and its hint table_editor_<key>_hint
    case TABLE_EDITOR_GROUP_COLUMNS = 'table_editor_group_columns';
    case TABLE_EDITOR_COLUMN_LEVEL = 'table_editor_column_level';
    case TABLE_EDITOR_COLUMN_MAJOR = 'table_editor_column_major';
    case TABLE_EDITOR_COLUMN_MAJOR_HINT = 'table_editor_column_major_hint';
    case TABLE_EDITOR_COLUMN_MAIN = 'table_editor_column_main';
    case TABLE_EDITOR_COLUMN_MAIN_HINT = 'table_editor_column_main_hint';
    case TABLE_EDITOR_GROUP_COLUMN_DETAILS = 'table_editor_group_column_details';
    case TABLE_EDITOR_COLUMN_MINOR = 'table_editor_column_minor';
    case TABLE_EDITOR_COLUMN_MINOR_HINT = 'table_editor_column_minor_hint';
    case TABLE_EDITOR_COLUMN_MARGINAL = 'table_editor_column_marginal';
    case TABLE_EDITOR_COLUMN_MARGINAL_HINT = 'table_editor_column_marginal_hint';
    case TABLE_EDITOR_COLUMN_ORDER_RULE = 'table_editor_column_order_rule';
    case TABLE_EDITOR_COLUMN_FROZEN = 'table_editor_column_frozen';
    case TABLE_EDITOR_HEADER_LABEL = 'table_editor_header_label';
    case TABLE_EDITOR_HEADER_SHOW_UNIT = 'table_editor_header_show_unit';
    case TABLE_EDITOR_HEADER_ROTATE = 'table_editor_header_rotate';
    case TABLE_EDITOR_COLUMN_PIVOT_PHRASE = 'table_editor_column_pivot_phrase';
    case TABLE_EDITOR_COLUMN_PIVOT_PHRASE_HINT = 'table_editor_column_pivot_phrase_hint';
    case TABLE_EDITOR_GROUP_ROWS = 'table_editor_group_rows';
    case TABLE_EDITOR_ROW_PHRASE = 'table_editor_row_phrase';
    case TABLE_EDITOR_ROW_PHRASE_HINT = 'table_editor_row_phrase_hint';
    case TABLE_EDITOR_GROUP_ROW_DETAILS = 'table_editor_group_row_details';
    case TABLE_EDITOR_ROW_VERB = 'table_editor_row_verb';
    case TABLE_EDITOR_ROW_DIRECTION = 'table_editor_row_direction';
    case TABLE_EDITOR_ROW_FILTER = 'table_editor_row_filter';
    case TABLE_EDITOR_ROW_FILTER_HINT = 'table_editor_row_filter_hint';
    case TABLE_EDITOR_ROW_ORDER = 'table_editor_row_order';
    case TABLE_EDITOR_ROW_ORDER_HINT = 'table_editor_row_order_hint';
    case TABLE_EDITOR_ROW_LIMIT = 'table_editor_row_limit';
    case TABLE_EDITOR_ROW_SHOW_ALL = 'table_editor_row_show_all';
    case TABLE_EDITOR_ROW_PAGE_SIZE = 'table_editor_row_page_size';
    case TABLE_EDITOR_ROW_EMPTY = 'table_editor_row_empty';
    case TABLE_EDITOR_ROW_LABEL_MODE = 'table_editor_row_label_mode';
    case TABLE_EDITOR_ROW_PINNED = 'table_editor_row_pinned';
    case TABLE_EDITOR_ROW_PINNED_HINT = 'table_editor_row_pinned_hint';
    case TABLE_EDITOR_GROUP_HIERARCHY = 'table_editor_group_hierarchy';
    case TABLE_EDITOR_HIERARCHY_VERB = 'table_editor_hierarchy_verb';
    case TABLE_EDITOR_HIERARCHY_EXPAND = 'table_editor_hierarchy_expand';
    case TABLE_EDITOR_HIERARCHY_MAX_DEPTH = 'table_editor_hierarchy_max_depth';
    case TABLE_EDITOR_HIERARCHY_INDENT = 'table_editor_hierarchy_indent';
    case TABLE_EDITOR_HIERARCHY_PARENT_VALUE = 'table_editor_hierarchy_parent_value';
    case TABLE_EDITOR_HIERARCHY_ORPHANS = 'table_editor_hierarchy_orphans';
    case TABLE_EDITOR_HIERARCHY_SORT_SCOPE = 'table_editor_hierarchy_sort_scope';
    case TABLE_EDITOR_GROUP_VALUES = 'table_editor_group_values';
    case TABLE_EDITOR_VALUE_FORMAT = 'table_editor_value_format';
    case TABLE_EDITOR_VALUE_FORMAT_HINT = 'table_editor_value_format_hint';
    case TABLE_EDITOR_VALUE_SCALE = 'table_editor_value_scale';
    case TABLE_EDITOR_VALUE_SCALE_ONE = 'table_editor_value_scale_one';
    case TABLE_EDITOR_VALUE_SCALE_BILLION = 'table_editor_value_scale_billion';
    case TABLE_EDITOR_VALUE_SCALE_THOUSAND = 'table_editor_value_scale_thousand';
    case TABLE_EDITOR_VALUE_UNIT = 'table_editor_value_unit';
    case TABLE_EDITOR_VALUE_MISSING = 'table_editor_value_missing';
    case TABLE_EDITOR_VALUE_DELTA = 'table_editor_value_delta';
    case TABLE_EDITOR_VALUE_SHOW_SOURCE = 'table_editor_value_show_source';
    case TABLE_EDITOR_VALUE_SHOW_CONFIDENCE = 'table_editor_value_show_confidence';
    case TABLE_EDITOR_VALUE_CONDITIONAL_STYLE = 'table_editor_value_conditional_style';
    case TABLE_EDITOR_VALUE_ALIGN = 'table_editor_value_align';
    case TABLE_EDITOR_VALUE_TIME = 'table_editor_value_time';
    case TABLE_EDITOR_VALUE_SOURCE_MODE = 'table_editor_value_source_mode';
    case TABLE_EDITOR_GROUP_AGGREGATION = 'table_editor_group_aggregation';
    case TABLE_EDITOR_TOTALS_ROW = 'table_editor_totals_row';
    case TABLE_EDITOR_TOTALS_COLUMN = 'table_editor_totals_column';
    case TABLE_EDITOR_SUBTOTALS = 'table_editor_subtotals';
    case TABLE_EDITOR_AGGREGATION_SCOPE = 'table_editor_aggregation_scope';
    case TABLE_EDITOR_GROUP_LAYOUT = 'table_editor_group_layout';
    case TABLE_EDITOR_TITLE = 'table_editor_title';
    case TABLE_EDITOR_CAPTION = 'table_editor_caption';
    case TABLE_EDITOR_DENSITY = 'table_editor_density';
    case TABLE_EDITOR_STRIPED = 'table_editor_striped';
    case TABLE_EDITOR_BORDERS = 'table_editor_borders';
    case TABLE_EDITOR_MAX_WIDTH = 'table_editor_max_width';
    case TABLE_EDITOR_MAX_WIDTH_HINT = 'table_editor_max_width_hint';
    case TABLE_EDITOR_TRANSPOSE = 'table_editor_transpose';
    case TABLE_EDITOR_RESPONSIVE_MODE = 'table_editor_responsive_mode';
    case TABLE_EDITOR_GROUP_INTERACTION = 'table_editor_group_interaction';
    case TABLE_EDITOR_SORTABLE = 'table_editor_sortable';
    case TABLE_EDITOR_SEARCHABLE = 'table_editor_searchable';
    case TABLE_EDITOR_SELECTABLE = 'table_editor_selectable';
    case TABLE_EDITOR_DRILLDOWN = 'table_editor_drilldown';
    case TABLE_EDITOR_REFRESH_MODE = 'table_editor_refresh_mode';
    case TABLE_EDITOR_GROUP_CONTEXT = 'table_editor_group_context';
    case TABLE_EDITOR_LANGUAGE = 'table_editor_language';
    case TABLE_EDITOR_TIME_REFERENCE = 'table_editor_time_reference';
    case TABLE_EDITOR_PROFILE = 'table_editor_profile';
    case TABLE_EDITOR_VIEW_OWNER = 'table_editor_view_owner';
    case TABLE_EDITOR_VIEW_SHARED = 'table_editor_view_shared';
    case TABLE_EDITOR_GROUP_EXPORT = 'table_editor_group_export';
    case TABLE_EDITOR_EXPORT_FORMATS = 'table_editor_export_formats';
    case TABLE_EDITOR_EXPORT_SCOPE = 'table_editor_export_scope';
    case TABLE_EDITOR_EXPORT_INCLUDE_SOURCES = 'table_editor_export_include_sources';
    case TABLE_EDITOR_GROUP_STATE = 'table_editor_group_state';
    case TABLE_EDITOR_PERSIST_USER_CHANGES = 'table_editor_persist_user_changes';
    case TABLE_EDITOR_VIEW_VERSION = 'table_editor_view_version';
    // the texts of the top bar, the rail, the tabs and the table of the table editor (script/table_editor.js)
    case TABLE_EDITOR_EXPORT_TIP = 'table_editor_export_tip';
    case TABLE_EDITOR_OPEN_GROUPS = 'table_editor_open_groups';
    case TABLE_EDITOR_CLOSE_GROUPS = 'table_editor_close_groups';
    case TABLE_EDITOR_RAIL_NOTE = 'table_editor_rail_note';
    case TABLE_EDITOR_TOKEN_PLACEHOLDER = 'table_editor_token_placeholder';
    case TABLE_EDITOR_TOKEN_FIND = 'table_editor_token_find';
    case TABLE_EDITOR_TOKEN_HINT = 'table_editor_token_hint';
    case TABLE_EDITOR_TOKEN_EMPTY = 'table_editor_token_empty';
    case TABLE_EDITOR_TOKEN_REMOVE = 'table_editor_token_remove';
    case TABLE_EDITOR_NO_MATCH = 'table_editor_no_match';
    case TABLE_EDITOR_TAB_TABLE = 'table_editor_tab_table';
    case TABLE_EDITOR_TAB_JSON = 'table_editor_tab_json';
    case TABLE_EDITOR_TEXTS_INTRO = 'table_editor_texts_intro';
    case TABLE_EDITOR_COL_PART = 'table_editor_col_part';
    case TABLE_EDITOR_TEXTS_COLUMN = 'table_editor_texts_column';
    case TABLE_EDITOR_TEXTS_ROW = 'table_editor_texts_row';
    case TABLE_EDITOR_CHANGED_PARAMS = 'table_editor_changed_params';
    case TABLE_EDITOR_REMOVED = 'table_editor_removed';
    case TABLE_EDITOR_JSON_NOTE = 'table_editor_json_note';
    case TABLE_EDITOR_APPLY_JSON = 'table_editor_apply_json';
    case TABLE_EDITOR_COPY = 'table_editor_copy';
    case TABLE_EDITOR_APPLIED = 'table_editor_applied';
    case TABLE_EDITOR_JSON_INVALID = 'table_editor_json_invalid';
    case TABLE_EDITOR_COPIED = 'table_editor_copied';
    case TABLE_EDITOR_COPY_MANUAL = 'table_editor_copy_manual';
    case TABLE_EDITOR_CSV_ALL_ROWS = 'table_editor_csv_all_rows';
    case TABLE_EDITOR_CSV_SOURCES = 'table_editor_csv_sources';
    case TABLE_EDITOR_NO_ROWS = 'table_editor_no_rows';
    case TABLE_EDITOR_SUM_TIP = 'table_editor_sum_tip';
    case TABLE_EDITOR_LEVEL = 'table_editor_level';
    case TABLE_EDITOR_SUBTOTAL = 'table_editor_subtotal';
    case TABLE_EDITOR_TOTAL = 'table_editor_total';
    case TABLE_EDITOR_COUNT = 'table_editor_count';
    case TABLE_EDITOR_ROW = 'table_editor_row';
    case TABLE_EDITOR_SELECT_ROW = 'table_editor_select_row';
    case TABLE_EDITOR_TOGGLE_TIP = 'table_editor_toggle_tip';
    case TABLE_EDITOR_ROWS_SHOWN = 'table_editor_rows_shown';
    case TABLE_EDITOR_META_LEVEL = 'table_editor_meta_level';
    case TABLE_EDITOR_AS_OF = 'table_editor_as_of';
    case TABLE_EDITOR_SELECTED = 'table_editor_selected';
    case TABLE_EDITOR_SEARCH_ROWS = 'table_editor_search_rows';
    case TABLE_EDITOR_EXPAND_ALL = 'table_editor_expand_all';
    case TABLE_EDITOR_COLLAPSE_ALL = 'table_editor_collapse_all';
    case TABLE_EDITOR_PREVIOUS = 'table_editor_previous';
    case TABLE_EDITOR_NEXT = 'table_editor_next';
    case TABLE_EDITOR_PAGE = 'table_editor_page';
    case TABLE_EDITOR_ROWS_HIDDEN = 'table_editor_rows_hidden';
    case TABLE_EDITOR_NUMBER_INVALID = 'table_editor_number_invalid';
    case TABLE_EDITOR_MEASURED = 'table_editor_measured';
    // in front of the name of an instance on the button that removes it from a repeated input
    case CALCULATOR_REMOVE = 'calculator_remove';
    // the hint of an instance that the add button of a repeated input has added, until the save can keep it
    case CALCULATOR_ADDED_NOT_SAVED = 'calculator_added_not_saved';
    case CALCULATOR_ADDED_NO_NUMBER = 'calculator_added_no_number';
    // in front of the names of the instances that the remove button has taken from the page but not from the database
    case CALCULATOR_REMOVED_NOT_SAVED = 'calculator_removed_not_saved';
    // in front of the labels of the changes of the other save form that a save loses, because it reloads the page
    case CALCULATOR_UNSAVED_LOST = 'calculator_unsaved_lost';
    // in front of the positions of an imported file that the page has not and of the holdings of the page that the
    // file has not, because the import changes only the numbers of the rows of the page
    case CALCULATOR_IMPORT_NEW = 'calculator_import_new';
    case CALCULATOR_IMPORT_MISSING = 'calculator_import_missing';
    // the header and the status texts of the check table of a calculator page
    case CALCULATOR_CHECK_VALUE = 'calculator_check_value';
    case CALCULATOR_CHECK_EXPECTED = 'calculator_check_expected';
    case CALCULATOR_CHECK_CALCULATED = 'calculator_check_calculated';
    case CALCULATOR_CHECK_STATUS = 'calculator_check_status';
    case CALCULATOR_CHECK_MATCH = 'calculator_check_match';
    case CALCULATOR_CHECK_DIFFERS = 'calculator_check_differs';
    // the simple calculator page: the name of its preset buttons, the text behind the labels of the sliders whose
    // numbers are of no preset and the text between the numbers of the two scenarios of a row
    case CALCULATOR_SCENARIOS = 'calculator_scenarios';
    case CALCULATOR_OWN_NUMBERS = 'calculator_own_numbers';
    case CALCULATOR_INSTEAD_OF = 'calculator_instead_of';

    // text to be shown in buttons
    case ADD = 'add';
    case EDIT = 'edit';
    case DEL = 'del';
    case YES = 'yes';
    case NO = 'no';
    case UP = 'up';
    case DOWN = 'down';
    case CLOSE = 'close';
    case SEARCH_MAIN = 'search_main';
    case WORD_ADD = 'word_add';
    case WORD_EDIT = 'word_edit';
    case WORD_DEL = 'word_del';
    case WORD_UNLINK = 'unlink_word';
    // the tooltip of the icon that removes one phrase from the phrases of a new value
    case PHRASE_REMOVE = 'phrase_remove';
    case VERB_ADD = 'verb_add';
    case VERB_EDIT = 'verb_edit';
    case VERB_DEL = 'verb_del';
    case TRIPLE_ADD = 'triple_add';
    case TRIPLE_EDIT = 'triple_edit';
    case TRIPLE_DEL = 'triple_del';
    case SOURCE_ADD = 'source_add';
    case SOURCE_EDIT = 'source_edit';
    case SOURCE_DEL = 'source_del';
    case REF_ADD = 'ref_add';
    case REF_EDIT = 'ref_edit';
    case REF_DEL = 'ref_del';
    case VALUE_ADD = 'value_add';
    // the tooltip of the greyed out value add icon of a user who cannot save a change
    case VALUE_ADD_BLOCKED = 'value_add_blocked';
    // added to the tooltip of a greyed out add or edit icon of a user without login (see html_base::change_icon)
    case CHANGE_LOGIN_REQUIRED = 'change_login_required';
    case VALUE_ADD_SIMILAR = 'value_add_similar';
    case VALUE_EDIT = 'value_edit';
    case VALUE_DEL = 'value_del';
    case FORMULA_ADD = 'formula_add';
    // the tooltip of the greyed out formula add icon of a user who cannot save a change
    case FORMULA_ADD_BLOCKED = 'formula_add_blocked';
    case FORMULA_EDIT = 'formula_edit';
    case FORMULA_DEL = 'formula_del';
    case FORMULA_LINK = 'formula_link';
    // the tooltip of the greyed out formula link icon of a user who cannot save a change
    case FORMULA_LINK_BLOCKED = 'formula_link_blocked';
    // the tooltip of the icon that opens the form to define a phrase without "is a" parent as a category
    case DEFINE_PHRASE = 'define_phrase';
    // the tooltip of the greyed out define icon of a user who cannot save a change
    case DEFINE_PHRASE_BLOCKED = 'define_phrase_blocked';
    case FORMULA_UNLINK = 'formula_unlink';
    case RESULT_EDIT = 'result_edit';
    case RESULT_DEL = 'result_del';
    case VIEW_ADD = 'view_add';
    case VIEW_EDIT = 'view_edit';
    case VIEW_DEL = 'view_del';
    case COMPONENT_ADD = 'component_add';
    case COMPONENT_EDIT = 'component_edit';
    case COMPONENT_DEL = 'component_del';
    case COMPONENT_LINK = 'component_link';
    case COMPONENT_UNLINK = 'component_unlink';
    case VIEW_LINK_ADD = 'view_link_add';
    case VIEW_LINK_EDIT = 'view_link_edit';
    case VIEW_LINK_DEL = 'view_link_del';
    case COMPONENT_LINK_ADD = 'component_link_add';
    case COMPONENT_LINK_EDIT = 'component_link_edit';
    case COMPONENT_LINK_DEL = 'component_link_del';
    case FORMULA_LINK_ADD = 'formula_link_add';
    case FORMULA_LINK_EDIT = 'formula_link_edit';
    case FORMULA_LINK_DEL = 'formula_link_del';
    case VIEW_RELATION_ADD = 'view_relation_add';
    case VIEW_RELATION_EDIT = 'view_relation_edit';
    case VIEW_RELATION_DEL = 'view_relation_del';
    case USER_ADD = 'user_add';
    case USER_EDIT = 'user_edit';
    case USER_DEL = 'user_del';
    case PLEASE_SELECT = 'please_select';
    // the empty entry of a selector that has no label to explain it, e.g. the component selector
    // at the end of the component list of a view, plus the tooltip that says what it selects
    case PLEASE_SELECT_SHORT = 'please_select_short';
    case SELECT_TO_ADD = 'select_to_add';

    /*
     * view
     */

    // messages used to translate the fixed text of views

    // view titles: form_title_*
    case FORM_TITLE_WORD_ADD = 'form_title_word_add';
    case FORM_TITLE_WORD_EDIT = 'form_title_word_edit';
    case FORM_TITLE_WORD_DEL = 'form_title_word_del';
    case FORM_TITLE_VERB_ADD = 'form_title_verb_add';
    case FORM_TITLE_VERB_EDIT = 'form_title_verb_edit';
    case FORM_TITLE_VERB_DEL = 'form_title_verb_del';
    case FORM_TRIPLE_ADD_TITLE = 'form_title_triple_add';
    case FORM_TITLE_TRIPLE_EDIT = 'form_title_triple_edit';
    case FORM_TITLE_TRIPLE_DEL = 'form_title_triple_del';
    case FORM_TITLE_SOURCE_ADD = 'form_title_source_add';
    case FORM_TITLE_SOURCE_EDIT = 'form_title_source_edit';
    case FORM_TITLE_SOURCE_DEL = 'form_title_source_del';
    case FORM_TITLE_REF_ADD = 'form_title_ref_add';
    case FORM_TITLE_REF_EDIT = 'form_title_ref_edit';
    // the ref edit title that names the linked phrase, used if the phrase name is known
    case FORM_TITLE_REF_EDIT_PHRASE = 'form_title_ref_edit_phrase';
    // the change value title with the linked phrases of the value (see system_form::form_title_text)
    case FORM_TITLE_VALUE_EDIT_PHRASE = 'form_title_value_edit_phrase';
    case FORM_TITLE_REF_DEL = 'form_title_ref_del';
    case FORM_TITLE_GROUP_ADD = 'form_title_group_add';
    case FORM_TITLE_GROUP_EDIT = 'form_title_group_edit';
    case FORM_TITLE_GROUP_DEL = 'form_title_group_del';
    case FORM_TITLE_VALUE_ADD = 'form_title_value_add';
    // the title of the form that selects the phrases of a new value step by step
    case FORM_TITLE_VALUE_ADD_PHRASES = 'form_title_value_add_phrases';
    case FORM_TITLE_VALUE_EDIT = 'form_title_value_edit';
    case FORM_TITLE_VALUE_DEL = 'form_title_value_del';
    case FORM_TITLE_FORMULA_ADD = 'form_title_formula_add';
    case FORM_TITLE_FORMULA_EDIT = 'form_title_formula_edit';
    case FORM_TITLE_FORMULA_DEL = 'form_title_formula_del';
    case FORM_TITLE_RESULT_ADD = 'form_title_result_add';
    case FORM_TITLE_RESULT_EDIT = 'form_title_result_edit';
    case FORM_TITLE_RESULT_DEL = 'form_title_result_del';
    case FORM_TITLE_VIEW_ADD = 'form_title_view_add';
    case FORM_TITLE_VIEW_EDIT = 'form_title_view_edit';
    case FORM_TITLE_VIEW_DEL = 'form_title_view_del';
    case FORM_TITLE_COMPONENT_ADD = 'form_title_component_add';
    case FORM_TITLE_COMPONENT_EDIT = 'form_title_component_edit';
    case FORM_TITLE_COMPONENT_DEL = 'form_title_component_del';
    case FORM_TITLE_VIEW_LINK_ADD = 'form_title_view_link_add';
    case FORM_TITLE_VIEW_LINK_EDIT = 'form_title_view_link_edit';
    case FORM_TITLE_VIEW_LINK_DEL = 'form_title_view_link_del';
    case FORM_TITLE_COMPONENT_LINK_ADD = 'form_title_component_link_add';
    case FORM_TITLE_COMPONENT_LINK_EDIT = 'form_title_component_link_edit';
    case FORM_TITLE_COMPONENT_LINK_DEL = 'form_title_component_link_del';
    case FORM_TITLE_VIEW_RELATION_ADD = 'form_title_view_relation_add';
    case FORM_TITLE_VIEW_RELATION_EDIT = 'form_title_view_relation_edit';
    case FORM_TITLE_VIEW_RELATION_DEL = 'form_title_view_relation_del';
    case FORM_TITLE_FORMULA_LINK_ADD = 'form_title_formula_link_add';
    case FORM_TITLE_FORMULA_LINK_EDIT = 'form_title_formula_link_edit';
    case FORM_TITLE_FORMULA_LINK_DEL = 'form_title_formula_link_del';
    case FORM_TITLE_USER_ADD_BY_ADMIN = 'form_title_admin_user_add';
    case FORM_TITLE_USER_EDIT_BY_ADMIN = 'form_title_admin_user_edit';
    case FORM_TITLE_USER_DEL_BY_ADMIN = 'form_title_admin_user_del';
    case FORM_TITLE_LANGUAGE_ADD_BY_ADMIN = 'form_title_admin_add_language';
    case FORM_TITLE_LANGUAGE_EDIT_BY_ADMIN = 'form_title_admin_edit_language';
    case FORM_TITLE_LANGUAGE_DEL_BY_ADMIN = 'form_title_admin_del_language';
    case FORM_TITLE_CONFIRM_ADD = 'form_title_confirm_add';
    case FORM_TITLE_CONFIRM_EDIT = 'form_title_confirm_edit';
    case FORM_TITLE_CONFIRM_DEL = 'form_title_confirm_del';

    // sub titles
    case FORM_SUB_TITLE_USAGE = 'system_sub_title_usage';
    case FORM_SUB_TITLE_VAR_USAGE = 'system_sub_title_var_usage';
    case FORM_SUB_TITLE_NO_USAGE = 'system_sub_title_no_usage';
    case FORM_SUB_TITLE_TRIPLES = 'system_sub_title_triples';
    case FORM_SUB_TITLE_DESCRIPTION = 'system_sub_title_description';
    case FORM_SUB_TITLE_EXPRESSION = 'system_sub_title_expression';
    case FORM_SUB_TITLE_REF = 'system_sub_title_references';
    case FORM_SUB_TITLE_VALUES = 'system_sub_title_values';
    case FORM_SUB_TITLE_RELATED_VALUES = 'system_sub_title_related_values';
    case FORM_SUB_TITLE_FORMULAS = 'system_sub_title_formulas';
    case FORM_SUB_TITLE_ASSIGNED_PHRASES = 'system_sub_title_assigned_phrases';
    case FORM_SUB_TITLE_RESULTS = 'system_sub_title_results';
    case FORM_SUB_TITLE_LOG = 'system_sub_title_log';
    case FORM_SUB_TITLE_VIEWS = 'system_sub_title_views';
    // the used by column of the view pages with the terms that use the view
    case FORM_SUB_TITLE_TERMS = 'system_sub_title_terms';
    case FORM_SUB_TITLE_COMPONENTS = 'system_sub_title_components';
    // the tab with the session user's own overwrites (the user_ table rows) of the shown object
    case FORM_SUB_TITLE_MY = 'system_sub_title_my';
    // the tab with the shared overwrites that other users have done on the shown object
    case FORM_SUB_TITLE_OTHERS = 'system_sub_title_others';

    // log, im- and export titles
    case FORM_TITLE_ERROR_LOG = 'system_title_error_log';
    case FORM_TITLE_ERROR_UPDATE = 'system_title_error_update';
    case FORM_TITLE_SEARCH = 'system_title_search';
    case FORM_TITLE_SEARCH_RESULT = 'system_title_search_result';
    // the button of a search without a result that suggests to add the pattern as a new word
    case SEARCH_ADD_WORD = 'system_search_add_word';
    // the hint of the search that is shown instead of a view of a phrase if the url names no phrase
    case SEARCH_PHRASE_FIRST = 'system_search_phrase_first';
    case FORM_TITLE_SEARCH_FULL = 'system_title_search_full';
    case FORM_TITLE_SANDBOX = 'system_title_sandbox';
    case FORM_TITLE_UNDO = 'system_title_undo';
    case FORM_PASTE_TABLE = 'system_paste_table';
    case FORM_TITLE_IMPORT = 'system_title_import';
    case FORM_TITLE_EXPORT = 'system_title_export';
    case FORM_TITLE_EXPORT_JSON = 'system_title_export_json';
    case FORM_TITLE_EXPORT_XML = 'system_title_export_xml';
    case FORM_TITLE_EXPORT_CSV = 'system_title_export_csv';
    case FORM_TITLE_EXPORT_ODS = 'system_title_export_ods';
    case FORM_TITLE_PROCESS_ASYNC = 'system_title_process_async';
    case FORM_TITLE_PROCESS_LIST = 'system_title_process_list';
    case FORM_TITLE_PROCESS = 'system_title_process';

    // admin dashboard
    case FORM_TITLE_ADMIN = 'system_title_admin';

    // fixed system page titles
    case SYSTEM_TITLE_ABOUT = 'system_title_about';
    case SYSTEM_TITLE_SETUP = 'system_title_setup';
    case SYSTEM_TITLE_TABLE_EDITOR = 'system_title_table_editor';
    case SYSTEM_TITLE_CALCULATION_EDITOR = 'system_title_calculation_editor';
    // the text of the button that shows an editor again for the phrase selected in its phrase selector
    case EDITOR_BUTTON_SHOW = 'editor_button_show';
    // the titles, the explain texts and the tabs of the four process catch pages
    case PROCESS_CATCH_TITLE_START = 'process_catch_title_start';
    case PROCESS_CATCH_TITLE_MAIN = 'process_catch_title_main';
    case PROCESS_CATCH_TITLE_DETAIL = 'process_catch_title_detail';
    case PROCESS_CATCH_TITLE_RESULT = 'process_catch_title_result';
    case PROCESS_CATCH_EXPLAIN_START = 'process_catch_explain_start';
    case PROCESS_CATCH_EXPLAIN_MAIN = 'process_catch_explain_main';
    case PROCESS_CATCH_EXPLAIN_DETAIL = 'process_catch_explain_detail';
    case PROCESS_CATCH_EXPLAIN_RESULT = 'process_catch_explain_result';
    case PROCESS_CATCH_TAB_ONE = 'process_catch_tab_one';
    case PROCESS_CATCH_TAB_TWO = 'process_catch_tab_two';
    case PROCESS_CATCH_TAB_THREE = 'process_catch_tab_three';
    case PROCESS_CATCH_TAB_FOUR = 'process_catch_tab_four';
    case PROCESS_CATCH_TAB_FIVE = 'process_catch_tab_five';
    // shown until the fields of a process catch page are read from the triples of the question phrase
    case PROCESS_CATCH_FIELDS_PENDING = 'process_catch_fields_pending';
    // the text of the button that shows a process catch page again with the changed input
    case PROCESS_CATCH_BUTTON_REFRESH = 'process_catch_button_refresh';
    // the label of the geolocator input
    case GEOLOCATOR_LABEL = 'geolocator_label';
    case SYSTEM_TITLE_SIGNUP = 'system_title_signup';
    case SIGNUP_ALPHA_NOTICE = 'signup_alpha_notice';
    case SIGNUP_DATA_WARNING = 'signup_data_warning';
    case SIGNUP_ERR_NAME_EXISTS = 'signup_err_name_exists';
    case SIGNUP_ERR_NAME_INVALID = 'signup_err_name_invalid';
    case SIGNUP_ERR_EMAIL_EMPTY = 'signup_err_email_empty';
    case SIGNUP_ERR_PW_EMPTY = 'signup_err_pw_empty';
    case SIGNUP_ERR_PW_RETYPE_EMPTY = 'signup_err_pw_retype_empty';
    case SIGNUP_ERR_PW_MISMATCH = 'signup_err_pw_mismatch';
    case SIGNUP_ERR_FAILED = 'signup_err_failed';
    case SIGNUP_ERR_WHITELIST = 'signup_err_whitelist';
    case SYSTEM_TITLE_LOGIN = 'system_title_login';
    case SYSTEM_TITLE_LOGIN_ACTIVATE = 'system_title_login_activate';
    case ACTIVATE_SUBMIT = 'activate_submit';
    case ACTIVATE_KEY_LABEL = 'activate_key_label';
    case ACTIVATE_ERR_KEY_MISMATCH = 'activate_err_key_mismatch';
    case ACTIVATE_ERR_KEY_EXPIRED = 'activate_err_key_expired';
    case ACTIVATE_ERR_MISSING_ID = 'activate_err_missing_id';
    case ACTIVATE_ERR_FAILED = 'activate_err_failed';
    case SYSTEM_TITLE_LOGIN_RESET = 'system_title_login_reset';
    case RESET_SUBMIT = 'reset_submit';
    case RESET_PROMPT = 'reset_prompt';
    case RESET_ERR_NOT_FOUND = 'reset_err_not_found';
    // neutral confirmation shown whether or not the account exists, so the reset does not reveal
    // which usernames or emails are registered (user enumeration)
    case RESET_MAIL_SENT = 'If an account exists for the given name or email, a password reset link has been sent. Please check your inbox.';
    case RESET_ERR_KEY_GEN = 'reset_err_key_gen';
    case RESET_MAIL_SUBJECT = 'reset_mail_subject';
    case RESET_MAIL_HELLO = 'reset_mail_hello';
    case RESET_MAIL_KEY_INTRO = 'reset_mail_key_intro';
    case RESET_MAIL_LINK_INTRO = 'reset_mail_link_intro';
    case RESET_MAIL_IGNORE = 'reset_mail_ignore';
    // added to RESET_MAIL_SENT for a user of 0.0.2 who has confirmed the name and the email
    case RESET_PASSWORD_NOT_MOVED = 'reset_password_not_moved';
    // the mail with the link that confirms the email address of a new account
    case SIGNUP_MAIL_SUBJECT = 'signup_mail_subject';
    case SIGNUP_MAIL_KEY_INTRO = 'signup_mail_key_intro';
    case SIGNUP_MAIL_IGNORE = 'signup_mail_ignore';
    case SIGNUP_MAIL_SENT = 'signup_mail_sent';
    case SIGNUP_MAIL_FAILED = 'signup_mail_failed';
    // the activation page confirms the email address and only optionally sets a new password
    case ACTIVATE_PASSWORD_OPTIONAL = 'activate_password_optional';
    case SYSTEM_TITLE_LOGOUT = 'system_title_logout';
    case LOGOUT_NOTICE = 'logout_notice';
    case SYSTEM_TITLE_VALUE_DETAIL = 'system_title_value_detail';
    case SYSTEM_TITLE_RESULT_EXPLAIN = 'system_title_result_explain';
    case SYSTEM_TITLE_FORMULA_TEST = 'system_title_formula_test';
    case SYSTEM_TITLE_USER_SETTINGS = 'system_title_user_settings';
    case SYSTEM_TITLE_USER_CONFIG = 'system_title_user_config';
    case SYSTEM_TITLE_SYSTEM_CONFIG = 'system_title_system_config';
    case SYSTEM_TITLE_ADMIN_CONFIG = 'system_title_admin_config';
    case SYSTEM_TITLE_USER_QUARANTINE = 'system_title_user_quarantine';
    case SYSTEM_TITLE_ALL_QUARANTINE = 'system_title_all_quarantine';
    case SYSTEM_TITLE_USER_JOBS = 'system_title_user_jobs';
    case SYSTEM_TITLE_ALL_JOBS = 'system_title_all_jobs';
    case SYSTEM_TITLE_PHRASE_TRANSLATIONS = 'system_title_phrase_translations';
    case SYSTEM_TITLE_LANGUAGE_FORMS = 'system_title_language_forms';
    case SYSTEM_TITLE_TRANSLATIONS_MISSING = 'system_title_translations_missing';
    case SYSTEM_TITLE_LIST_LANGUAGES = 'system_title_list_languages';
    case SYSTEM_TITLE_SYS_LOG_DETAIL = 'system_title_sys_log_detail';
    case SYSTEM_TITLE_CHANGE_LOG_USER = 'system_title_change_log_user';
    case SYSTEM_TITLE_CHANGE_LOG_RECENT = 'system_title_change_log_recent';
    case SYSTEM_TITLE_OBJECT_HISTORY = 'system_title_object_history';
    case SYSTEM_TITLE_CHANGE_DETAIL = 'system_title_change_detail';
    case SYSTEM_TITLE_IMPORT_PREVIEW = 'system_title_import_preview';
    case SYSTEM_TITLE_IMPORT_RESULT = 'system_title_import_result';
    case SYSTEM_TITLE_IMPORT_URL = 'system_title_import_url';
    case SYSTEM_TITLE_IMPORT_WIKIDATA = 'system_title_import_wikidata';
    case SYSTEM_TITLE_EXPORT_SELECTIONS = 'system_title_export_selections';
    case SYSTEM_TITLE_EXPORT_OBJECT = 'system_title_export_object';
    case SYSTEM_TITLE_EXPORT_READY = 'system_title_export_ready';
    case SYSTEM_TITLE_JOB_DETAIL = 'system_title_job_detail';
    case SYSTEM_TITLE_CALC_STATUS = 'system_title_calc_status';
    case SYSTEM_TITLE_VALUE_FIND = 'system_title_value_find';
    case SYSTEM_TITLE_REF_FIND = 'system_title_ref_find';
    case SYSTEM_TITLE_FIND_DUPLICATES = 'system_title_find_duplicates';
    case SYSTEM_TITLE_LIST_WORDS = 'system_title_list_words';
    case SYSTEM_TITLE_LIST_TRIPLES = 'system_title_list_triples';
    case SYSTEM_TITLE_LIST_SOURCES = 'system_title_list_sources';
    case SYSTEM_TITLE_LIST_REFS = 'system_title_list_refs';
    case SYSTEM_TITLE_LIST_FORMULAS = 'system_title_list_formulas';
    case SYSTEM_TITLE_LIST_VIEWS = 'system_title_list_views';
    case SYSTEM_TITLE_LIST_COMPONENTS = 'system_title_list_components';
    case INFO_VIEW_NOT_YET_AVAILABLE = 'info_view_not_yet_available';
    // the read only tree of the system configuration (see web/helper/config_tree)
    case CONFIG_TREE_ALL = 'config_tree_all';
    case CONFIG_TREE_MATCHES = 'config_tree_matches';
    case CONFIG_TREE_NO_MATCH = 'config_tree_no_match';
    case CONFIG_TREE_SCOPE_UNKNOWN = 'config_tree_scope_unknown';
    case CONFIG_TREE_FILE_VALUE = 'config_tree_file_value';
    case CONFIG_TREE_VALUE_SAVED = 'config_tree_value_saved';
    case CONFIG_TREE_DEFAULT_SAVED = 'config_tree_default_saved';
    // the button of an admin on the settings page that removes all cached data
    case CONFIG_CACHE_CLEAR = 'config_cache_clear';
    case CONFIG_CACHE_CLEAR_TIP = 'config_cache_clear_tip';
    case CONFIG_CACHE_CLEARED = 'config_cache_cleared';
    case CONFIG_CACHE_CLEAR_ADMIN_ONLY = 'config_cache_clear_admin_only';
    case VALUE_SET_DEFAULT_DENIED = 'value_set_default_denied';
    case CONFIG_SYSTEM_ADMIN_ONLY = 'config_system_admin_only';
    // an empty text has nothing to store and its api message would have no text, so e.g. the config could not be read
    case VALUE_TEXT_EMPTY = 'value_text_empty';
    // the database has no foreign key on the phrases of a value, so a phrase id that names no word or triple is refused before the insert
    case VALUE_PHRASE_NOT_FOUND = 'value_phrase_not_found';
    // the configured font of the pages (config.yaml frontend.layout.font) has a char that css could misread
    case CONFIG_FONT_INVALID = 'config_font_invalid';
    // the font selection of the settings page and its entries (see web/helper/config_tree::FONT_OPTIONS)
    case CONFIG_FONT_SELECT = 'config_font_select';
    case CONFIG_FONT_SANS_SERIF = 'config_font_sans_serif';
    case CONFIG_FONT_SERIF = 'config_font_serif';
    case CONFIG_FONT_MONOSPACE = 'config_font_monospace';
    case CONFIG_FONT_SYSTEM_SANS = 'config_font_system_sans';
    case CONFIG_FONT_SYSTEM_MONO = 'config_font_system_mono';
    // the selection of the light or dark colours of the settings page (see web/helper/config_tree::MODE_OPTIONS)
    case CONFIG_MODE_SELECT = 'config_mode_select';
    case CONFIG_MODE_LIGHT = 'config_mode_light';
    case CONFIG_MODE_DARK = 'config_mode_dark';
    // a configured colour of the pages or the editors (config.yaml frontend.layout.colours) that css could misread
    case CONFIG_COLOUR_INVALID = 'config_colour_invalid';
    case SYSTEM_TITLE_USER = 'system_title_user';
    case SYSTEM_TITLE_VERB = 'system_title_verb';
    // the class word in front of the object name of a page title e.g. view "Word"
    case SYSTEM_TITLE_VIEW = 'system_title_view';
    case SYSTEM_TITLE_COMPONENT = 'system_title_component';
    case TITLE_LANGUAGE_SELECT = 'title_language_select';
    case ADMIN_NO_OPEN_JOBS = 'admin_no_open_jobs';
    case ADMIN_NO_DELAYED_JOBS = 'admin_no_delayed_jobs';
    // the sections of the admin dashboard
    case ADMIN_TITLE_URL_DELAY = 'admin_title_url_delay';
    case ADMIN_TITLE_LOGIN_FAILS = 'admin_title_login_fails';
    case ADMIN_TITLE_ERRORS_UNASSIGNED = 'admin_title_errors_unassigned';
    case ADMIN_TITLE_ERRORS_DELAYED_FIX = 'admin_title_errors_delayed_fix';
    case ADMIN_TITLE_JOBS_DELAYED = 'admin_title_jobs_delayed';
    case ADMIN_TITLE_USER_LOAD = 'admin_title_user_load';
    // the admin, the pod and the creation time below the title of the admin dashboard
    case ADMIN_SUBTITLE = 'admin_subtitle';
    case ADMIN_NOT_YET_RECORDED = 'admin_not_yet_recorded';
    case ADMIN_NO_ERRORS = 'admin_no_errors';
    case ADMIN_NOT_CRITICAL = 'admin_not_critical';
    case ADMIN_NO_CRITICAL = 'admin_no_critical';
    case ADMIN_NO_SLOW_REQUESTS = 'admin_no_slow_requests';
    case ADMIN_NO_LOGIN_FAILS = 'admin_no_login_fails';
    case ADMIN_NO_USER_LOAD = 'admin_no_user_load';
    case ADMIN_HEAD_URL = 'admin_head_url';
    case ADMIN_HEAD_MILLISECONDS = 'admin_head_milliseconds';
    case ADMIN_HEAD_TIME = 'admin_head_time';
    case ADMIN_HEAD_USER_NAME = 'admin_head_user_name';
    case ADMIN_HEAD_ATTEMPTS = 'admin_head_attempts';
    case ADMIN_HEAD_LAST_TRY = 'admin_head_last_try';
    case ADMIN_HEAD_REQUESTS = 'admin_head_requests';
    case ADMIN_HEAD_UPDATES = 'admin_head_updates';
    case ADMIN_HEAD_REQUEST_MS = 'admin_head_request_ms';
    case ADMIN_HEAD_UPDATE_MS = 'admin_head_update_ms';
    // the daily status report and the mail at critical events to the admin (see job_mail)
    case STATUS_REPORT_SUBJECT = 'status_report_subject';
    case STATUS_CRITICAL_SUBJECT = 'status_critical_subject';
    case STATUS_MAIL_TITLE = 'status_mail_title';
    case STATUS_MAIL_VERSION = 'status_mail_version';
    case STATUS_MAIL_CHECK = 'status_mail_check';
    case STATUS_MAIL_NUMBER = 'status_mail_number';
    case STATUS_MAIL_LIMIT = 'status_mail_limit';
    case STATUS_MAIL_NOT_SENT = 'status_mail_not_sent';
    // the numbers of these mails (see pod_numbers)
    case STATUS_CHECKS_FAILED = 'status_checks_failed';
    case STATUS_REPAIRED_ROWS = 'status_repaired_rows';
    case STATUS_NEW_ERRORS = 'status_new_errors';
    case STATUS_FATAL_ERRORS = 'status_fatal_errors';
    case STATUS_OPEN_ERRORS = 'status_open_errors';
    case STATUS_FAILED_JOBS = 'status_failed_jobs';
    case STATUS_DELAYED_JOBS = 'status_delayed_jobs';
    case STATUS_WAITING_JOBS = 'status_waiting_jobs';
    case STATUS_CRITICAL_USERS = 'status_critical_users';
    case STATUS_SLOW_REQUESTS = 'status_slow_requests';
    case STATUS_DATABASE_SIZE = 'status_database_size';
    case STATUS_DISK_USED = 'status_disk_used';
    case STATUS_MEMORY_USED = 'status_memory_used';
    case STATUS_HOUR_REQUESTS = 'status_hour_requests';
    case STATUS_LOG_SUPPRESSED = 'status_log_suppressed';
    case STATUS_WHITELISTS_ON = 'status_whitelists_on';
    case STATUS_DB_SETUP_ON = 'status_db_setup_on';
    case STATUS_DB_CLOSED = 'status_db_closed';
    case STATUS_ACCESS_LOG_CLOSED = 'status_access_log_closed';
    case INFO_NO_JOBS = 'info_no_jobs';
    case JOB_CHANGE_NOT_PERMITTED = 'job_change_not_permitted';
    case JOB_UPGRADE_ONLY_ADMIN = 'job_upgrade_only_admin';
    case JOB_ALREADY_CLOSED = 'job_already_closed';
    case JOB_ACTION_UNKNOWN = 'job_action_unknown';
    case JOB_LIST_ALL_ONLY_ADMIN = 'job_list_all_only_admin';
    // the value of a value update job e.g. deleted after the request (job::value_of_row)
    case JOB_VALUE_MISSING = 'job_value_missing';
    // e.g. "../login", because the url name of a pinned view is the name of a file that is written into the docroot
    case PINNED_URL_NAME_INVALID = 'pinned_url_name_invalid';
    case SYS_LOG_LIST_ONLY_ADMIN = 'sys_log_list_only_admin';
    case SYSTEM_TIME_LIST_ONLY_ADMIN = 'system_time_list_only_admin';
    case USER_LOG_SUM_LIST_ONLY_ADMIN = 'user_log_sum_list_only_admin';
    case SYSTEM_BUTTON_JOB_UPGRADE = 'system_button_job_upgrade';
    case SYSTEM_BUTTON_JOB_DOWNGRADE = 'system_button_job_downgrade';
    case SYSTEM_BUTTON_JOB_CANCEL = 'system_button_job_cancel';
    case ERROR_UPDATE_PROGRAM_ISSUES = 'error_update_program_issues';
    case ERROR_UPDATE_NO_OPEN = 'error_update_no_open';
    case ERROR_UPDATE_PERMISSION_DENIED = 'error_update_permission_denied';
    case USER_SYSTEM_ERRORS = 'user_system_errors';
    case USER_SYSTEM_ERRORS_NONE = 'user_system_errors_none';
    case ALL_USER_OVERWRITES = 'all_user_overwrites';
    case ALL_USER_OVERWRITES_NONE = 'all_user_overwrites_none';
    // shown if a user without login tries to change data, but the pod does not permit that
    case CHANGE_BLOCKED_FOR_IP_USER = 'change_blocked_for_ip_user';
    // shown if the url names another user than the one of the session e.g. a link shared by another user
    case URL_USER_NOT_SESSION_USER = 'url_user_not_session_user';
    // shown if an api request is refused without a more specific reason e.g. a get to an api that only saves a post
    case REQUEST_NOT_PERMITTED = 'request_not_permitted';
    // shown if the json body of an api write is bigger than controller::MAX_REQUEST_MB
    case REQUEST_BODY_TOO_BIG = 'request_body_too_big';
    // shown if an api write is rejected because it comes from a different origin (suspected csrf)
    case CHANGE_BLOCKED_CROSS_ORIGIN = 'change_blocked_cross_origin';
    // shown if an api write is rejected because it does not carry the anti csrf token of the session e.g. after the session has expired
    case CHANGE_BLOCKED_SESSION_TOKEN = 'change_blocked_session_token';
    // shown if an update put message names another user than the one of the session e.g. a page loaded before a login
    case UPDATE_PUT_OTHER_USER = 'update_put_other_user';
    // shown if an update put stops at a problem, with the number of the changes that are not saved
    case UPDATE_PUT_SKIPPED = 'update_put_skipped';
    // shown if an object of an update put is not changed by the save, so that a lost change is never confirmed as saved
    case UPDATE_PUT_UNCHANGED = 'update_put_unchanged';
    // shown if a request sends another from, predicate or to for an existing link e.g. a triple, which is
    // never changed, because another link is another object (the do not update a link guard, docs/llm/architecture.md)
    case LINK_CHANGE_REFUSED = 'link_change_refused';

    // the start page, which ranks the global problems by the potential loss they can avoid
    case SOLUTION_PRIO_TITLE = 'solution_prio_title';
    case SOLUTION_PRIO_RANKING_TABLE = 'solution_prio_ranking_table';
    // the ranking view, which lists the related phrases of a phrase with the highest impact first
    case RANKING_BY_IMPACT = 'ranking_by_impact';

    // related phrase lines on the default word page e.g. 'has aliases: $, U.S. dollar'
    case PHRASE_HAS = 'phrase_has';
    case PHRASE_ALIAS = 'phrase_alias';
    case PHRASE_ALIASES = 'phrase_aliases';
    case PHRASE_SYMBOL = 'phrase_symbol';
    case PHRASE_SYMBOLS = 'phrase_symbols';

    // if a non admin user tries to reduce the protection level of an object
    case PROTECTION_REDUCE_DENIED = 'protection_reduce_denied';

    // if a non admin user tries to set the admin protection (or higher) on an object
    case PROTECTION_RAISE_DENIED = 'protection_raise_denied';

    // if a database row of a term misses the id that selects the word, triple, formula or verb
    case TERM_ROW_ID_MISSING = 'term_row_id_missing';

    // if the row mapper gets no database row or a row without its id, so that it cannot map it (see db_object_seq_id::row_mapper)
    case DB_ROW_ID_MISSING = 'db_row_id_missing';

    // if an import step has not been checked, because its errors would only be a consequence
    // of an error reported above, so they are not yet certain, see docs/llm/dependent-errors.md
    // always added with ok = true, because it explains a suppression instead of causing one
    case IMPORT_STEP_SKIPPED = 'import_step_skipped';

    // the problems of the csv of a bank statement of the positions (convert_csv), each naming the csv, the line and
    // the position, because the position is left out of the import json
    case IMPORT_CSV_NO_HEADER = 'import_csv_no_header';
    case IMPORT_CSV_LINE_CELLS = 'import_csv_line_cells';
    case IMPORT_CSV_UNKNOWN_KIND = 'import_csv_unknown_kind';
    case IMPORT_CSV_CELL_EMPTY = 'import_csv_cell_empty';
    case IMPORT_CSV_CELL_NOT_NUMBER = 'import_csv_cell_not_number';
    // a cell with the flag csv positive of any csv format, so the text names no column
    case IMPORT_CSV_CELL_NOT_POSITIVE = 'import_csv_cell_not_positive';
    // the problems of the definition of a csv format (convert_csv), which the author of the definition can fix
    case IMPORT_CSV_FORMAT_KEYWORD_MISSING = 'import_csv_format_keyword_missing';
    case IMPORT_CSV_TEMPLATE_NUMBERS = 'import_csv_template_numbers';

    // if a delete has only excluded the object for the user, because it is still used
    // always added with ok = true, because the exclusion is the normal answer to the delete of a used object
    case DELETE_EXCLUDED_IN_USE = 'delete_excluded_in_use';


    /*
     * form fields
     */

    // internal and hidden form fields
    case FORM_FIELD_STEP = 'form_field_step';
    case FORM_FIELD_CONFIRM = 'form_field_confirm';
    case FORM_FIELD_MASK = 'form_field_mask';
    case FORM_FIELD_ID = 'form_field_id';
    case FORM_FIELD_BACK = 'form_field_back';
    case FORM_FIELD_PATTERN = 'form_field_pattern';
    case FORM_FIELD_LANGUAGE_SYMBOL = 'form_field_language_symbol';
    case FIELD_LANGUAGE_SYMBOL = 'field_language_symbol';

    // text input form fields
    // general fields used in more than one view
    case FORM_FIELD_NAME = 'form_field_name';
    case FORM_FIELD_NAME_FORMULA = 'form_field_name_formula';
    case FORM_FIELD_NAME_COMPONENT = 'form_field_name_component';
    case FORM_FIELD_DESCRIPTION = 'form_field_description';
    case FORM_FIELD_TYPE = 'form_field_type';

    // word, triple and phrase fields
    case FORM_FIELD_WEIGHT = 'form_field_weight';
    // the label of the formula that decides if a triple is used
    case FORM_FIELD_CONDITION_FORMULA = 'form_field_condition_formula';
    case FORM_FIELD_PHRASE_LIST = 'form_field_phrase_list';

    // value and result fields
    case FORM_FIELD_VALUE = 'form_field_value';
    // the label of the user who owns the object e.g. on the value detail page
    case FORM_FIELD_OWNER = 'form_field_owner';
    case FORM_FIELD_GROUP = 'form_field_group';
    // the label of the field for the name or the first chars of a word or triple of a new value
    case FORM_FIELD_PHRASE_PATTERN = 'form_field_phrase_pattern';
    case FORM_FIELD_TEXT_VALUE = 'form_field_text_value';
    case FORM_FIELD_TIME_VALUE = 'form_field_time_value';
    case FORM_FIELD_GEO_VALUE = 'form_field_geo_value';
    case FORM_FIELD_GROUP_OR_PHRASE_LIST = 'form_field_group_or_phrase_list';
    case FORM_FIELD_SOURCE_GROUP_OR_PHRASE_LIST = 'form_field_source_group_or_phrase_list';

    // source and reference fields
    case FORM_FIELD_URL = 'form_field_url';
    case FORM_FIELD_DOI = 'form_field_doi';
    case FORM_FIELD_EXTERNAL_KEY = 'form_field_external_key';
    case FORM_FIELD_REF_DELETE = 'form_field_ref_delete';
    case FORM_FIELD_ROW_INCLUDE = 'form_field_row_include';

    // formula fields
    case FORM_FIELD_FORMULA_LINK_PRIO = 'form_field_formula_link_prio';
    case FORM_FIELD_FORMULA_EXPRESSION = 'form_field_formula_expression';
    case FORM_FIELD_FORMULA_LATEX = 'form_field_formula_latex';
    // the label of the column that shows what the entered expression or latex selects
    case FORM_FIELD_FORMULA_EXPRESSION_VALIDATED = 'form_field_formula_expression_validated';
    case FORM_FIELD_FORMULA_LATEX_VALIDATED = 'form_field_formula_latex_validated';
    case FORM_FIELD_FORMULA_ALL_VARS = 'form_field_formula_all_vars';

    // view fields
    case FORM_FIELD_VIEW_TERM_LINK_PRIO = 'form_field_view_term_link_prio';

    // export fields
    case FORM_FIELD_SELECTION_NAME = 'system_form_selection_name';
    case FORM_FIELD_SELECTION_DESCRIPTION = 'system_form_selection_description';
    case FORM_FIELD_SELECTION_TEXT = 'system_form_selection_text';

    // language form fields
    case FORM_FIELD_PLURAL = 'form_field_plural';
    case FORM_FIELD_REVERSE = 'form_field_reverse';
    case FORM_FIELD_PLURAL_REVERSE = 'form_field_plural_reverse';
    case FORM_FIELD_NAME_IN_FORMULAS = 'form_field_name_in_formulas';


    // select input form fields
    case FORM_SELECT = 'form_select'; // dummy label as fallback value for selections

    // word, verb and triple select fields
    case FORM_SELECT_WORD = 'form_select_word';
    case FORM_SELECT_VERB = 'form_select_verb';
    case FORM_SELECT_MULTI_VERBS = 'form_select_multi_verbs';

    // phrase select fields
    case FORM_SELECT_PHRASE = 'form_select_phrase';
    case FORM_SELECT_PHRASE_FROM = 'form_select_phrase_from';
    case FORM_SELECT_PHRASE_TO = 'form_select_phrase_to';
    case FORM_SELECT_MULTI_PHRASES = 'form_select_multi_phrases';
    case FORM_SELECT_PHRASE_REF = 'form_select_phrase_ref';
    case FORM_SELECT_PHRASE_ROW = 'form_select_phrase_row';
    case FORM_SELECT_PHRASE_COL = 'form_select_phrase_col';
    case FORM_SELECT_PHRASE_COL_SUB = 'form_select_phrase_col_sub';
    case FORM_SELECT_PHRASE_TYPE = 'form_select_phrase_type';

    // source and ref select fields
    case FORM_SELECT_SOURCE = 'form_select_source';
    case FORM_SELECT_MULTI_SOURCES = 'form_select_multi_sources';
    case FORM_SELECT_SOURCE_TYPE = 'form_select_source_type';
    // the groups of the source types (see group_msg_code_id in source_types.csv)
    case SOURCE_TYPE_GROUP_DOCUMENTS = 'source_type_group_documents';
    case SOURCE_TYPE_GROUP_STRUCTURED = 'source_type_group_structured';
    case SOURCE_TYPE_GROUP_DATABASE = 'source_type_group_database';
    case SOURCE_TYPE_GROUP_ACCESS = 'source_type_group_access';
    case SOURCE_TYPE_GROUP_WEB = 'source_type_group_web';
    case FORM_SELECT_REF = 'form_select_ref';
    case FORM_SELECT_MULTI_REFS = 'form_select_multi_refs';
    case FORM_REF_ROWS = 'form_ref_rows';
    case FORM_TRIPLE_ROWS = 'form_triple_rows';
    case FORM_SELECT_REF_TYPE = 'form_select_ref_type';

    // value and result select fields
    case FORM_SELECT_VALUE = 'form_select_value';
    case FORM_SELECT_MULTI_VALUES = 'form_select_multi_values';
    case FORM_SELECT_RESULT = 'form_select_result';
    case FORM_SELECT_MULTI_RESULTS = 'form_select_multi_results';

    // formula select fields
    case FORM_SELECT_FORMULA = 'form_select_formula';
    case FORM_SELECT_MULTI_FORMULAS = 'form_select_multi_formulas';
    case FORM_SELECT_FORMULA_TYPE = 'form_select_formula_type';
    case FORM_SELECT_FORMULA_LINK_TYPE = 'form_select_formula_link_type';
    case FORM_SELECT_FORMULA_LINK_PRIORITY = 'form_select_formula_link_priority';

    // term select fields
    case FORM_SELECT_TERM = 'form_select_term';
    case FORM_SELECT_MULTI_TERMS = 'form_select_multi_terms';

    // view select fields
    case FORM_SELECT_VIEW = 'form_select_view';
    case FORM_SELECT_PARENT_VIEW = 'form_select_parent_view';
    case FORM_SELECT_CHILD_VIEW = 'form_select_child_view';
    case FORM_SELECT_MULTI_VIEWS = 'form_select_multi_views';
    case FORM_SELECT_VIEW_TYPE = 'form_select_view_type';
    case FORM_SELECT_VIEW_STYLE = 'form_select_view_style';
    case FORM_SELECT_VIEW_LINK_TYPE = 'form_select_view_link_type';
    case FORM_SELECT_VIEW_LINK_PRIORITY = 'form_select_view_link_priority';
    case FORM_SELECT_VIEW_RELATION_TYPE = 'form_select_view_relation_type';
    case FORM_FIELD_VIEW_RELATION_START_POS = 'form_field_view_relation_start_pos';

    // view component select fields
    case FORM_SELECT_COMPONENT = 'form_select_component';
    case FORM_SELECT_MULTI_COMPONENTS = 'form_select_multi_components';
    case FORM_SELECT_COMPONENT_TYPE = 'form_select_component_type';
    case FORM_SELECT_COMPONENT_STYLE = 'form_select_component_style';
    case FORM_SELECT_COMPONENT_POS_TYPE = 'form_select_component_pos_type';
    case FORM_SELECT_COMPONENT_LINK_TYPE = 'form_select_component_link_type';
    case FORM_SELECT_COMPONENT_LINK_ORDER_NUMBER = 'form_select_component_link_order_number';

    // im- and export select fields
    case FORM_SELECT_FILE = 'form_select_file';
    case FORM_SELECT_EXPORT_FORMAT = 'form_select_export_format';

    // im- and export select fields
    case FORM_SELECT_LANGUAGE = 'form_select_language';
    case FORM_SELECT_LANGUAGE_FORM = 'form_select_language_form';

    // user select fields
    case FORM_FIELD_USERNAME = 'form_field_username';
    case FORM_FIELD_USER_EMAIL = 'form_field_user_email';
    case FORM_FIELD_USER_PASSWORD = 'form_field_user_password';
    case FORM_FIELD_USER_USES_SANDBOX = 'form_field_user_uses_sandbox';
    case FORM_FIELD_USER_FIRST_NAME = 'form_field_first_name';
    case FORM_FIELD_USER_LAST_NAME = 'form_field_last_name';
    case FORM_SELECT_USER_PROFILE = 'user profile';

    // job select fields
    case FORM_SELECT_JOB_TYPE = 'form_label_job_type';

    // access select fields
    case FORM_SELECT_SHARE_TYPE = 'form_select_share';
    case FORM_SELECT_PROTECTION_TYPE = 'form_select_protection';

    // labels of read only page fields whose component serves several object types, so that the
    // label of one matching form field cannot be reused (see system_form::show_field_labeled)
    case SHOW_FIELD_LINK_TYPE = 'show_field_link_type';
    case SHOW_FIELD_LINKED_COMPONENT = 'show_field_linked_component';
    case SHOW_FIELD_ORDER_NBR = 'show_field_order_nbr';
    case SHOW_FIELD_START_POS = 'show_field_start_pos';

    // TODO Prio 2 review
    case FORM_FIELD_PREVIEW_CHANGE_COMPONENTS = 'system_form_preview_change_component';
    // the hints of the component preview without a sample phrase (system_page::preview)
    case COMPONENT_PREVIEW_NO_SAMPLE = 'component_preview_no_sample';
    case COMPONENT_PREVIEW_SAMPLE_NOT_FOUND = 'component_preview_sample_not_found';
    case FORM_LINK_TABLE_VIEW = 'form_link_table_view';
    case FORM_PHRASE_TYPE_FROM = 'form_phrase_type_from';
    case FORM_PHRASE_TYPE_TO = 'form_phrase_type_to';
    case FORM_SELECT_VIEW_DEFAULT = 'form_select_view_default';
    case FORM_SELECT_VALUE_TYPE = 'form_select_value_type';
    // the options of the value type selector (see value_types::msg_id)
    case VALUE_TYPE_NUMBER = 'value_type_number';
    case VALUE_TYPE_TEXT = 'value_type_text';
    case VALUE_TYPE_TIME = 'value_type_time';
    case VALUE_TYPE_GEO = 'value_type_geo';
    case SYSTEM_PASTE_TABLE_CONTEXT = 'system_paste_table_context';
    case SYSTEM_PASTE_TABLE_BODY = 'system_paste_table_body';
    case SYSTEM_SELECTION_TEXT = 'system_selection_text';
    case SYSTEM_TITLE_OBJECT_NAMED_UPDATE = 'system_title_named_object_update';
    case SYSTEM_TITLE_OBJECT_NAMED_DELETE = 'system_title_named_object_delete';
    case SELECT_VIEW = 'select_view';

    case FORM_BUTTON_CANCEL = 'form_button_cancel';
    case FORM_BUTTON_SAVE = 'form_button_save';
    case FORM_BUTTON_CONFIRM = 'form_button_confirm';
    case FORM_BUTTON_DEL = 'form_button_del';
    // the button beside the expression and the latex field of the formula form that asks the
    // backend to read the entered text and to name the terms that it selects
    case FORM_BUTTON_VALIDATE = 'form_button_validate';
    // the tooltips of the views in the edit menu of the navbar: show the object with the view and
    // set the view as the default view of the object (see view::open_link)
    case BUTTON_VIEW_SHOW_TIP = 'button_view_show_tip';
    case BUTTON_VIEW_SWITCH_TIP = 'button_view_switch_tip';
    // the tooltip of the grey entry in the edit menu of the navbar of the view that shows the page
    case BUTTON_VIEW_USED_TIP = 'button_view_used_tip';
    case SYSTEM_BUTTON_IMPORT = 'system_button_import';
    case SYSTEM_BUTTON_EXPORT = 'system_button_export';
    // the button that links the selected object to the shown object e.g. a formula to a phrase
    case SYSTEM_BUTTON_LINK = 'system_button_link';
    // the button that opens the add view for the selected object e.g. to define a word as a category
    case SYSTEM_BUTTON_ADD = 'system_button_add';
    // the button that checks the typed word or triple and adds it to the phrases of a new value
    case SYSTEM_BUTTON_CHECK_AND_ADD = 'system_button_check_and_add';
    // the button that continues with the next step e.g. the value add form with the selected phrases
    case SYSTEM_BUTTON_NEXT = 'system_button_next';
    // the button that returns to the step before e.g. from the process catch result to the detail page
    case SYSTEM_BUTTON_BACK = 'system_button_back';
    // the button beside the phrase field of a new value that adds the named phrase or offers the matching phrases
    case SYSTEM_BUTTON_FIND_AND_NEXT = 'system_button_find_and_next';
    // the link that opens the detailed form of a simple add form e.g. the value add form with all fields
    case SYSTEM_BUTTON_MORE_DETAILS = 'system_button_more_details';
    case FORM_WORD_FLD_NAME = 'form_word_fld_name';


    case BUTTON_ADD_LANGUAGES = 'button_add_languages';

    // footer links
    case PRIVACY_POLICY = 'privacy_policy';
    case CC0 = 'cc0';
    case CC0_LICENSE = 'cc0_license';
    case PROGRAM_CODE = 'program_code';
    case AGPL3 = 'agpl3';
    case OPEN_SOURCE = 'open_source';

    // footer text fragments
    case FOOTER_DATA_LICENCE = 'footer_data_licence';
    // shown while a slow page is still being created
    case PAGE_LOADING = 'page_loading';
    // around the counted seconds of the loading text e.g. "since 3 sec"
    case PAGE_LOADING_SINCE = 'page_loading_since';
    case PAGE_LOADING_SECONDS = 'page_loading_seconds';
    // the step that a slow page is doing now, shown below the loading text (see rest_call::send_loading_step)
    case PAGE_LOADING_STEP_DATA = 'page_loading_step_data';
    case PAGE_LOADING_STEP_VALUES = 'page_loading_step_values';
    case PAGE_LOADING_STEP_RESULTS = 'page_loading_step_results';
    case PAGE_LOADING_STEP_PHRASES = 'page_loading_step_phrases';
    case PAGE_LOADING_STEP_PHRASE_DATA = 'page_loading_step_phrase_data';
    case PAGE_LOADING_STEP_VIEW = 'page_loading_step_view';
    case PAGE_LOADING_STEP_FORMULAS = 'page_loading_step_formulas';
    // the steps of the setup of a page before its view (see frontend::start_cache)
    case PAGE_LOADING_STEP_USER_DATA = 'page_loading_step_user_data';
    case PAGE_LOADING_STEP_TYPES = 'page_loading_step_types';
    case PAGE_LOADING_STEP_CONFIG = 'page_loading_step_config';
    // the creation of the html after the api calls (see rest_call::send_build_step)
    case PAGE_LOADING_STEP_BUILD = 'page_loading_step_build';
    // the step of a call for one named object e.g. the phrase data of a calculator page
    case PAGE_LOADING_STEP_DATA_OF = 'page_loading_step_data_of';
    case PAGE_LOADING_STEP_VALUES_OF = 'page_loading_step_values_of';
    case PAGE_LOADING_STEP_RESULTS_OF = 'page_loading_step_results_of';
    case PAGE_LOADING_STEP_FORMULAS_OF = 'page_loading_step_formulas_of';
    case PAGE_LOADING_STEP_PHRASES_OF = 'page_loading_step_phrases_of';
    // the steps of the creation of the html of a table or a calculator page (ui_list::MESSAGES_BY_STEP)
    case PAGE_LOADING_STEP_START_PAGE_DATA = 'page_loading_step_start_page_data';
    case PAGE_LOADING_STEP_TABLE_NUMBERS = 'page_loading_step_table_numbers';
    case PAGE_LOADING_STEP_TABLE_COLUMNS = 'page_loading_step_table_columns';
    case PAGE_LOADING_STEP_TABLE_RESULTS = 'page_loading_step_table_results';
    case PAGE_LOADING_STEP_TABLE_CHECK = 'page_loading_step_table_check';
    case PAGE_LOADING_STEP_TABLE_SOURCES = 'page_loading_step_table_sources';
    case PAGE_LOADING_STEP_TABLE_DEFINITIONS = 'page_loading_step_table_definitions';
    case PAGE_LOADING_STEP_TABLE_HTML = 'page_loading_step_table_html';
    case PAGE_LOADING_STEP_TABLE_CHARTS = 'page_loading_step_table_charts';
    case PAGE_LOADING_STEP_CALC_CHECK = 'page_loading_step_calc_check';
    case PAGE_LOADING_STEP_CALC_COPIES = 'page_loading_step_calc_copies';
    case PAGE_LOADING_STEP_CHECK_MISSING = 'page_loading_step_check_missing';
    case PAGE_LOADING_STEP_CHECK_PAGE_LIST = 'page_loading_step_check_page_list';
    case PAGE_LOADING_STEP_CHECK_CALC = 'page_loading_step_check_calc';
    case PAGE_LOADING_STEP_CHECK_EXPRESSION = 'page_loading_step_check_expression';
    case PAGE_LOADING_STEP_RECALCULATE = 'page_loading_step_recalculate';
    case PAGE_LOADING_STEP_SENSITIVITY_CHANGES = 'page_loading_step_sensitivity_changes';
    case PAGE_LOADING_STEP_SENSITIVITY_TEXT = 'page_loading_step_sensitivity_text';
    case PAGE_LOADING_STEP_SENSITIVITY_VERDICT = 'page_loading_step_sensitivity_verdict';
    case PAGE_LOADING_STEP_CALC_INPUT = 'page_loading_step_calc_input';
    case PAGE_LOADING_STEP_CALC_NUMBERS = 'page_loading_step_calc_numbers';
    case PAGE_LOADING_STEP_CALC_TABLE = 'page_loading_step_calc_table';
    case PAGE_LOADING_STEP_CALC_SENSITIVITY = 'page_loading_step_calc_sensitivity';
    case PAGE_LOADING_STEP_CALC_VERDICT = 'page_loading_step_calc_verdict';
    case PAGE_LOADING_STEP_CALC_PAGE_CHECK = 'page_loading_step_calc_page_check';
    case PAGE_LOADING_STEP_CALC_DIAGRAMS = 'page_loading_step_calc_diagrams';
    case PAGE_LOADING_STEP_CALC_DETAILS = 'page_loading_step_calc_details';
    case PAGE_LOADING_STEP_CALC_NOTES = 'page_loading_step_calc_notes';
    case PAGE_LOADING_STEP_CALC_SOURCES = 'page_loading_step_calc_sources';
    case PAGE_LOADING_STEP_CALC_SCRIPT = 'page_loading_step_calc_script';
    case PAGE_LOADING_STEP_PDF_CACHE = 'page_loading_step_pdf_cache';
    case PAGE_LOADING_STEP_PDF_LEAD = 'page_loading_step_pdf_lead';
    case PAGE_LOADING_STEP_PDF_HTML = 'page_loading_step_pdf_html';
    case PAGE_LOADING_STEP_PDF_SETUP = 'page_loading_step_pdf_setup';
    case FOOTER_LICENCE_UNLESS = 'footer_licence_unless';
    case FOOTER_OF_VERSION = 'footer_of_version';
    case FOOTER_UNDER_THE = 'footer_under_the';
    case FOOTER_LICENCE = 'footer_licence';

    // navbar text
    case NAVBAR_SEARCH = 'navbar_search';
    case NAVBAR_SEARCH_PLACEHOLDER = 'navbar_search_placeholder';
    case NAVBAR_GET_NUMBERS = 'navbar_get_numbers';
    case NAVBAR_ALTERNATIVE_VIEW = 'navbar_alternative_view';
    case NAVBAR_MORE_VIEWS_TIP = 'navbar_more_views_tip';
    // added to the tooltip above with the names of some views that the menu does not offer
    case NAVBAR_MORE_VIEWS_NAMES_TIP = 'navbar_more_views_names_tip';
    case NAVBAR_CUSTOMIZE = 'navbar_customize';
    case NAVBAR_CHANGE_VIEW = 'navbar_change_view';
    case NAVBAR_CHANGE_VIEW_TIP = 'navbar_change_view_tip';
    case NAVBAR_ADD_VIEW = 'navbar_add_view';
    case NAVBAR_ADD_VIEW_TIP = 'navbar_add_view_tip';
    // added to the tooltip above with the name of the shown object
    case NAVBAR_ADD_VIEW_FOR_TIP = 'navbar_add_view_for_tip';
    case NAVBAR_SERVER_ADMIN = 'navbar_server_admin';
    // the sub header of the im- and export entries at the end of the edit menu
    case NAVBAR_IM_EXPORT = 'navbar_im_export';
    // the sub header of the import of a json file for every user and of the users for an admin (import_items)
    case NAVBAR_IMPORT = 'navbar_import';
    case NAVBAR_IMPORT_JSON = 'navbar_import_json';
    case NAVBAR_IMPORT_USERS = 'navbar_import_users';
    case NAVBAR_LOGIN = 'navbar_login';
    case NAVBAR_SIGNUP = 'navbar_signup';
    // the switch between the dark, the light and the color mode of the user menu (see html_base::theme_switch)
    case NAVBAR_DARK_MODE = 'navbar_dark_mode';
    case NAVBAR_DARK_MODE_TIP = 'navbar_dark_mode_tip';
    case NAVBAR_LIGHT_MODE = 'navbar_light_mode';
    case NAVBAR_LIGHT_MODE_TIP = 'navbar_light_mode_tip';
    case NAVBAR_COLOR_MODE = 'navbar_color_mode';
    case NAVBAR_COLOR_MODE_TIP = 'navbar_color_mode_tip';
    case NAVBAR_SETTINGS = 'navbar_settings';
    // the job dashboard of a logged-in user (views::USER_JOBS, see system_page::user_jobs)
    case NAVBAR_JOBS = 'navbar_jobs';
    case NAVBAR_DASHBOARD = 'navbar_dashboard';
    case NAVBAR_LOGOUT = 'navbar_logout';

    // about page text
    case ABOUT_SPONSORED_BY = 'about_sponsored_by';
    case ABOUT_MAIN_IDEA = 'about_main_idea';
    case ABOUT_PAPER_DELPHI = 'about_paper_delphi';
    case ABOUT_ONCE_IMPLEMENTED = 'about_once_implemented';
    case ABOUT_PAPER_IMPERATIVE = 'about_paper_imperative';
    case ABOUT_SUPPORTS = 'about_supports';
    case ABOUT_PORTFOLIO_MGMT = 'about_portfolio_mgmt';
    case ABOUT_TREAM_DEMO = 'about_tream_demo';
    case ABOUT_GITHUB_LINK = 'about_github_link';
    // the links of the about page to the entry documents of /docs/ (see http/docs.php)
    case ABOUT_DOCS = 'about_docs';
    case ABOUT_DOC_INTRO = 'about_doc_intro';
    case ABOUT_DOC_CONCEPT = 'about_doc_concept';
    case ABOUT_DOC_FAQ = 'about_doc_faq';
    // the text before the bank account for a donation on the about page
    case ABOUT_DONATION = 'about_donation';
    // the title and text of http/docs.php if the url names no document of /docs/
    case DOC_NOT_FOUND = 'doc_not_found';
    // the tooltip of the grey edit icon of http/docs.php for a user who is no admin
    case DOC_CHANGE_ADMIN_ONLY = 'doc_change_admin_only';

    case UNDO = 'undo';
    case FIND = 'find';
    case REMOVE_FILTER = 'remove filter';
    case YES_NO_TEXT = 'yes or no';
    case UNDO_ADD = 'undo_add';
    case UNDO_EDIT = 'undo_edit';
    case UNDO_DEL = 'undo_del';

    // IP filter
    case IP_BLOCK_PRE_ADDR = 'ip_block_pre_addr';
    case IP_BLOCK_POST_ADDR = 'ip_block_post_addr';
    case IP_BLOCK_SOLUTION = 'ip_block_solution';

    // language elements to create a text
    case FOR = ' for '; // e.g. to indicate which phrases a value is assigned to
    case OF = ' of ';   // e.g. to indicate which word would be deleted
    case ASSIGNED_TO = 'assigned to'; // subheadline for the formulas of an ancestor phrase

    case TRIPLE_FROM_PHRASE_MISSING = 'triple from phrase is missing';
    case TRIPLE_PHRASE_FROM_NAME_MISSING = 'triple phrase from name is missing and id is 0';
    case TRIPLE_PHRASE_WITHOUT_DB_ID = 'triple phrase from id is 0';
    case TRIPLE_TO_PHRASE_MISSING = 'triple to phrase is missing';
    case TRIPLE_PHRASE_TO_NAME_MISSING = 'triple phrase to name is missing and id is 0';
    case FAILED_TO_DELETE_UNUSED_WORK_LINK = 'Failed to delete the unused work link';
    case FAILED_UPDATE_REF = 'Updating the reference in the log failed';
    case FAILED_UPDATE_WORK_LINK_NAME = 'Update of work link name failed';

    case FAILED_MESSAGE_EMPTY = ' failed because message file is empty of not found.';
    case FAILED_REFRESH_FORMULA = 'Refresh of the formula elements failed';

    case OBJECT_NAME_ALREADY_EXISTS = 'A '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' with the name "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" already exists. Please use another name or merge with this '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . '.';

    case MISSING_KEY =
        self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' is missing in '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END;

    /*
     * internal code errors
     */

    case MISSING_FUNCTION_OVERWRITE =
        self::VAR_START . self::VAR_FUNCTION_NAME . self::VAR_END
        . ' function is not overwritten by '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END;

    case NOT_SIMILAR_OBJECTS =
        self::VAR_START . self::VAR_NAME . self::VAR_END
        . ' not similar '
        . self::VAR_START . self::VAR_NAME_CHK . self::VAR_END;
    case FAILED_RELOAD_DEFAULT_VALUES = 'Reloading of the default values for '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' failed';

    case NAME_IS_RESERVED_FOR_CLASS = '"'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" is a reserved '
        . self::VAR_START . self::VAR_CLASS_NAME . self::VAR_END
        . ' name';

    case FAILED_ADD_REFERENCE = 'Adding reference '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' failed.';
    case FAILED_ADD_VALUE = 'Adding value '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' failed.';

    case FAILED_ADD_REFERENCE_LOG = 'Adding reference for '
        . self::VAR_START . self::VAR_ID . self::VAR_END
        . ' in the log failed.';

    case PHRASE_NOT_FOUND = 'word or triple "'
        . self::VAR_START . self::VAR_NAME . self::VAR_END
        . '" not found';
    case REFERENCE_TYPE_NOT_FOUND = 'Reference type for {VAR_TYPE_NAME} not found';
    case VAR_TYPE_NAME = 'TYPE_NAME';

    // database table names (code id from change_tables.csv), translated via Translator::text_db_table
    case SYSTEM_DB_TABLE_USERS = 'system_db_table_users';
    case SYSTEM_DB_TABLE_VALUES = 'system_db_table_values';
    case SYSTEM_DB_TABLE_USER_VALUES = 'system_db_table_user_values';
    case SYSTEM_DB_TABLE_VALUE_LINKS = 'system_db_table_value_links';
    case SYSTEM_DB_TABLE_WORDS = 'system_db_table_words';
    case SYSTEM_DB_TABLE_USER_WORDS = 'system_db_table_user_words';
    case SYSTEM_DB_TABLE_TRIPLES = 'system_db_table_triples';
    case SYSTEM_DB_TABLE_USER_TRIPLES = 'system_db_table_user_triples';
    case SYSTEM_DB_TABLE_VERBS = 'system_db_table_verbs';
    case SYSTEM_DB_TABLE_FORMULAS = 'system_db_table_formulas';
    case SYSTEM_DB_TABLE_USER_FORMULAS = 'system_db_table_user_formulas';
    case SYSTEM_DB_TABLE_FORMULA_LINKS = 'system_db_table_formula_links';
    case SYSTEM_DB_TABLE_USER_FORMULA_LINKS = 'system_db_table_user_formula_links';
    case SYSTEM_DB_TABLE_VIEWS = 'system_db_table_views';
    case SYSTEM_DB_TABLE_USER_VIEWS = 'system_db_table_user_views';
    case SYSTEM_DB_TABLE_COMPONENT_LINKS = 'system_db_table_component_links';
    case SYSTEM_DB_TABLE_USER_COMPONENT_LINKS = 'system_db_table_user_component_links';
    case SYSTEM_DB_TABLE_COMPONENTS = 'system_db_table_components';
    case SYSTEM_DB_TABLE_USER_COMPONENTS = 'system_db_table_user_components';
    case SYSTEM_DB_TABLE_SOURCES = 'system_db_table_sources';
    case SYSTEM_DB_TABLE_USER_SOURCES = 'system_db_table_user_sources';
    case SYSTEM_DB_TABLE_REFS = 'system_db_table_refs';
    case SYSTEM_DB_TABLE_IP_RANGE = 'system_db_table_ip_range';
    case SYSTEM_DB_TABLE_USER_REFS = 'system_db_table_user_refs';
    case SYSTEM_DB_TABLE_CONFIG = 'system_db_table_config';
    case SYSTEM_DB_TABLE_USER_OFFICIAL_TYPES = 'system_db_table_user_official_types';
    case SYSTEM_DB_TABLE_IP_RANGES = 'system_db_table_ip_ranges';
    case SYSTEM_DB_TABLE_PROTECTION_TYPES = 'system_db_table_protection_types';
    case SYSTEM_DB_TABLE_SHARE_TYPES = 'system_db_table_share_types';
    case SYSTEM_DB_TABLE_VALUE_TS_DATA = 'system_db_table_value_ts_data';
    case SYSTEM_DB_TABLE_SYS_LOG = 'system_db_table_sys_log';
    case SYSTEM_DB_TABLE_JOB_TYPES = 'system_db_table_job_types';
    case SYSTEM_DB_TABLE_JOB_TIMES = 'system_db_table_job_times';
    case SYSTEM_DB_TABLE_USER_PROFILES = 'system_db_table_user_profiles';
    case SYSTEM_DB_TABLE_USER_TYPES = 'system_db_table_user_types';
    case SYSTEM_DB_TABLE_POD_TYPES = 'system_db_table_pod_types';
    case SYSTEM_DB_TABLE_PODS = 'system_db_table_pods';
    case SYSTEM_DB_TABLE_POD_STATUS = 'system_db_table_pod_status';
    case SYSTEM_DB_TABLE_LANGUAGES = 'system_db_table_languages';
    case SYSTEM_DB_TABLE_LANGUAGE_FORMS = 'system_db_table_language_forms';
    case SYSTEM_DB_TABLE_GROUPS = 'system_db_table_groups';
    case SYSTEM_DB_TABLE_USER_GROUPS = 'system_db_table_user_groups';
    case SYSTEM_DB_TABLE_GROUPS_PRIME = 'system_db_table_groups_prime';
    case SYSTEM_DB_TABLE_USER_GROUPS_PRIME = 'system_db_table_user_groups_prime';
    case SYSTEM_DB_TABLE_GROUPS_BIG = 'system_db_table_groups_big';
    case SYSTEM_DB_TABLE_USER_GROUPS_BIG = 'system_db_table_user_groups_big';
    case SYSTEM_DB_TABLE_SOURCE_TYPES = 'system_db_table_source_types';
    case SYSTEM_DB_TABLE_REF_TYPES = 'system_db_table_ref_types';
    case SYSTEM_DB_TABLE_VALUES_STANDARD_PRIME = 'system_db_table_values_standard_prime';
    case SYSTEM_DB_TABLE_VALUES_STANDARD = 'system_db_table_values_standard';
    case SYSTEM_DB_TABLE_VALUES_PRIME = 'system_db_table_values_prime';
    case SYSTEM_DB_TABLE_USER_VALUES_PRIME = 'system_db_table_user_values_prime';
    case SYSTEM_DB_TABLE_VALUES_BIG = 'system_db_table_values_big';
    case SYSTEM_DB_TABLE_USER_VALUES_BIG = 'system_db_table_user_values_big';
    case SYSTEM_DB_TABLE_VALUES_TEXT_STANDARD_PRIME = 'system_db_table_values_text_standard_prime';
    case SYSTEM_DB_TABLE_VALUES_TEXT_STANDARD = 'system_db_table_values_text_standard';
    case SYSTEM_DB_TABLE_VALUES_TEXT = 'system_db_table_values_text';
    case SYSTEM_DB_TABLE_USER_VALUES_TEXT = 'system_db_table_user_values_text';
    case SYSTEM_DB_TABLE_VALUES_TEXT_PRIME = 'system_db_table_values_text_prime';
    case SYSTEM_DB_TABLE_USER_VALUES_TEXT_PRIME = 'system_db_table_user_values_text_prime';
    case SYSTEM_DB_TABLE_VALUES_TEXT_BIG = 'system_db_table_values_text_big';
    case SYSTEM_DB_TABLE_USER_VALUES_TEXT_BIG = 'system_db_table_user_values_text_big';
    case SYSTEM_DB_TABLE_VALUES_TIME_STANDARD_PRIME = 'system_db_table_values_time_standard_prime';
    case SYSTEM_DB_TABLE_VALUES_TIME_STANDARD = 'system_db_table_values_time_standard';
    case SYSTEM_DB_TABLE_VALUES_TIME = 'system_db_table_values_time';
    case SYSTEM_DB_TABLE_USER_VALUES_TIME = 'system_db_table_user_values_time';
    case SYSTEM_DB_TABLE_VALUES_TIME_PRIME = 'system_db_table_values_time_prime';
    case SYSTEM_DB_TABLE_USER_VALUES_TIME_PRIME = 'system_db_table_user_values_time_prime';
    case SYSTEM_DB_TABLE_VALUES_TIME_BIG = 'system_db_table_values_time_big';
    case SYSTEM_DB_TABLE_USER_VALUES_TIME_BIG = 'system_db_table_user_values_time_big';
    case SYSTEM_DB_TABLE_VALUES_GEO_STANDARD_PRIME = 'system_db_table_values_geo_standard_prime';
    case SYSTEM_DB_TABLE_VALUES_GEO_STANDARD = 'system_db_table_values_geo_standard';
    case SYSTEM_DB_TABLE_VALUES_GEO = 'system_db_table_values_geo';
    case SYSTEM_DB_TABLE_USER_VALUES_GEO = 'system_db_table_user_values_geo';
    case SYSTEM_DB_TABLE_VALUES_GEO_PRIME = 'system_db_table_values_geo_prime';
    case SYSTEM_DB_TABLE_USER_VALUES_GEO_PRIME = 'system_db_table_user_values_geo_prime';
    case SYSTEM_DB_TABLE_VALUES_GEO_BIG = 'system_db_table_values_geo_big';
    case SYSTEM_DB_TABLE_USER_VALUES_GEO_BIG = 'system_db_table_user_values_geo_big';
    case SYSTEM_DB_TABLE_VALUES_TIME_SERIES = 'system_db_table_values_time_series';
    case SYSTEM_DB_TABLE_USER_VALUES_TIME_SERIES = 'system_db_table_user_values_time_series';
    case SYSTEM_DB_TABLE_VALUES_TIME_SERIES_PRIME = 'system_db_table_values_time_series_prime';
    case SYSTEM_DB_TABLE_USER_VALUES_TIME_SERIES_PRIME = 'system_db_table_user_values_time_series_prime';
    case SYSTEM_DB_TABLE_VALUES_TIME_SERIES_BIG = 'system_db_table_values_time_series_big';
    case SYSTEM_DB_TABLE_USER_VALUES_TIME_SERIES_BIG = 'system_db_table_user_values_time_series_big';
    case SYSTEM_DB_TABLE_ELEMENT_TYPES = 'system_db_table_element_types';
    case SYSTEM_DB_TABLE_FORMULA_TYPES = 'system_db_table_formula_types';
    case SYSTEM_DB_TABLE_FORMULA_LINK_TYPES = 'system_db_table_formula_link_types';
    case SYSTEM_DB_TABLE_VIEW_TYPES = 'system_db_table_view_types';
    case SYSTEM_DB_TABLE_TERM_VIEWS = 'system_db_table_term_views';
    case SYSTEM_DB_TABLE_VIEW_LINK_TYPES = 'system_db_table_view_link_types';
    case SYSTEM_DB_TABLE_USER_TERM_VIEWS = 'system_db_table_user_term_views';
    case SYSTEM_DB_TABLE_COMPONENT_TYPES = 'system_db_table_component_types';
    case SYSTEM_DB_TABLE_COMPONENT_LINK_TYPES = 'system_db_table_component_link_types';
    case SYSTEM_DB_TABLE_POSITION_TYPES = 'system_db_table_position_types';
    case SYSTEM_DB_TABLE_VALUES_NORM = 'system_db_table_values_norm';
    case SYSTEM_DB_TABLE_GROUPS_NORM = 'system_db_table_groups_norm';
    case SYSTEM_DB_TABLE_CHANGE_VALUES_PRIME = 'system_db_table_change_values_prime';
    case SYSTEM_DB_TABLE_VIEW_STYLES = 'system_db_table_view_styles';
    case SYSTEM_DB_TABLE_CHANGE_VALUES_TIME_PRIME = 'system_db_table_change_values_time_prime';
    case SYSTEM_DB_TABLE_CHANGE_VALUES_TIME_NORM = 'system_db_table_change_values_time_norm';
    case SYSTEM_DB_TABLE_CHANGE_VALUES_TIME_BIG = 'system_db_table_change_values_time_big';
    case SYSTEM_DB_TABLE_CHANGE_VALUES_TEXT_PRIME = 'system_db_table_change_values_text_prime';
    case SYSTEM_DB_TABLE_CHANGE_VALUES_TEXT_NORM = 'system_db_table_change_values_text_norm';
    case SYSTEM_DB_TABLE_CHANGE_VALUES_TEXT_BIG = 'system_db_table_change_values_text_big';
    case SYSTEM_DB_TABLE_CHANGE_VALUES_GEO_PRIME = 'system_db_table_change_values_geo_prime';
    case SYSTEM_DB_TABLE_CHANGE_VALUES_GEO_NORM = 'system_db_table_change_values_geo_norm';
    case SYSTEM_DB_TABLE_CHANGE_VALUES_GEO_BIG = 'system_db_table_change_values_geo_big';
    case SYSTEM_DB_TABLE_VIEW_RELATIONS = 'system_db_table_view_relations';
    case SYSTEM_DB_TABLE_VIEW_RELATION_TYPES = 'system_db_table_view_relation_types';
    case SYSTEM_DB_TABLE_USER_VIEW_RELATIONS = 'system_db_table_user_view_relations';
    case SYSTEM_DB_TABLE_RESULTS = 'system_db_table_results';
    case SYSTEM_DB_TABLE_PHRASE_TYPES = 'system_db_table_phrase_types';
    case SYSTEM_DB_TABLE_SYS_LOG_LEVELS = 'system_db_table_sys_log_levels';
    case SYSTEM_DB_TABLE_SYS_LOG_STATUUM = 'system_db_table_sys_log_statuum';
    case SYSTEM_DB_TABLE_SYS_LOG_FUNCTIONS = 'system_db_table_sys_log_functions';
    case SYSTEM_DB_TABLE_CHANGE_ACTIONS = 'system_db_table_change_actions';
    case SYSTEM_DB_TABLE_JOB_STATUUM = 'system_db_table_job_statuum';
    case SYSTEM_DB_TABLE_SYSTEM_TIME_TYPES = 'system_db_table_system_time_types';
    case SYSTEM_DB_TABLE_USER_STATUUM = 'system_db_table_user_statuum';
    case SYSTEM_DB_TABLE_DB_CACHE_STATUUM = 'system_db_table_db_cache_statuum';
    case SYSTEM_DB_TABLE_DB_CACHE_TYPES = 'system_db_table_db_cache_types';
    case SYSTEM_DB_TABLE_DB_CACHES = 'system_db_table_db_caches';

    // database change actions (code id from change_actions.csv), translated via Translator::text_db_action
    case SYSTEM_DB_ACTION_ADD = 'system_db_action_add';
    case SYSTEM_DB_ACTION_UPDATE = 'system_db_action_update';
    case SYSTEM_DB_ACTION_DEL = 'system_db_action_del';

    // database field names (code id from change_fields.csv), translated via Translator::text_db_field
    case SYSTEM_DB_FIELD_ACTION = 'system_db_field_action';
    case SYSTEM_DB_FIELD_ACTIVATION_KEY = 'system_db_field_activation_key';
    case SYSTEM_DB_FIELD_ACTIVATION_TIMEOUT = 'system_db_field_activation_timeout';
    case SYSTEM_DB_FIELD_ALL_VALUES_NEEDED = 'system_db_field_all_values_needed';
    case SYSTEM_DB_FIELD_BASE_URL = 'system_db_field_base_url';
    case SYSTEM_DB_FIELD_CHANGE_ACTION_ID = 'system_db_field_change_action_id';
    case SYSTEM_DB_FIELD_CHARACTER_MAXIMUM_LENGTH = 'system_db_field_character_maximum_length';
    case SYSTEM_DB_FIELD_CHARACTER_OCTET_LENGTH = 'system_db_field_character_octet_length';
    case SYSTEM_DB_FIELD_CHARACTER_SET_CATALOG = 'system_db_field_character_set_catalog';
    case SYSTEM_DB_FIELD_CHARACTER_SET_NAME = 'system_db_field_character_set_name';
    case SYSTEM_DB_FIELD_CHARACTER_SET_SCHEMA = 'system_db_field_character_set_schema';
    case SYSTEM_DB_FIELD_CHECK_OPTION = 'system_db_field_check_option';
    case SYSTEM_DB_FIELD_CHILD_VIEW_ID = 'system_db_field_child_view_id';
    case SYSTEM_DB_FIELD_CODE_ID = 'system_db_field_code_id';
    case SYSTEM_DB_FIELD_COLLATION_CATALOG = 'system_db_field_collation_catalog';
    case SYSTEM_DB_FIELD_COLLATION_NAME = 'system_db_field_collation_name';
    case SYSTEM_DB_FIELD_COLLATION_SCHEMA = 'system_db_field_collation_schema';
    case SYSTEM_DB_FIELD_COLLECTION_TYPE_IDENTIFIER = 'system_db_field_collection_type_identifier';
    case SYSTEM_DB_FIELD_COMPONENT_ID = 'system_db_field_component_id';
    case SYSTEM_DB_FIELD_COMPONENT_LINK_ID = 'system_db_field_component_link_id';
    case SYSTEM_DB_FIELD_COMPONENT_LINK_TYPE_ID = 'system_db_field_component_link_type_id';
    case SYSTEM_DB_FIELD_COMPONENT_NAME = 'system_db_field_component_name';
    case SYSTEM_DB_FIELD_COMPONENT_TYPE_ID = 'system_db_field_component_type_id';
    case SYSTEM_DB_FIELD_CONDITION_FORMULA_ID = 'system_db_field_condition_formula_id';
    case SYSTEM_DB_FIELD_CONDITION_TYPE = 'system_db_field_condition_type';
    case SYSTEM_DB_FIELD_CONFIG_ID = 'system_db_field_config_id';
    case SYSTEM_DB_FIELD_CONFIG_NAME = 'system_db_field_config_name';
    case SYSTEM_DB_FIELD_CREATED = 'system_db_field_created';
    case SYSTEM_DB_FIELD_DATA = 'system_db_field_data';
    case SYSTEM_DB_FIELD_DATA_TYPE = 'system_db_field_data_type';
    case SYSTEM_DB_FIELD_DATETIME_PRECISION = 'system_db_field_datetime_precision';
    case SYSTEM_DB_FIELD_DB_CACHE_ID = 'system_db_field_db_cache_id';
    case SYSTEM_DB_FIELD_DESCRIPTION = 'system_db_field_description';
    case SYSTEM_DB_FIELD_DOI = 'system_db_field_doi';
    case SYSTEM_DB_FIELD_DOMAIN_DEFAULT = 'system_db_field_domain_default';
    case SYSTEM_DB_FIELD_DTD_IDENTIFIER = 'system_db_field_dtd_identifier';
    case SYSTEM_DB_FIELD_ELEMENT_TYPE_ID = 'system_db_field_element_type_id';
    case SYSTEM_DB_FIELD_EMAIL = 'system_db_field_email';
    case SYSTEM_DB_FIELD_EMAIL_ALTERNATIVE = 'system_db_field_email_alternative';
    case SYSTEM_DB_FIELD_EMAIL_STATUS = 'system_db_field_email_status';
    case SYSTEM_DB_FIELD_EXCLUDED = 'system_db_field_excluded';
    case SYSTEM_DB_FIELD_EXTERNAL_KEY = 'system_db_field_external_key';
    case SYSTEM_DB_FIELD_FIRST_NAME = 'system_db_field_first_name';
    case SYSTEM_DB_FIELD_FORMULA_ID = 'system_db_field_formula_id';
    case SYSTEM_DB_FIELD_FORMULA_LINK_ID = 'system_db_field_formula_link_id';
    case SYSTEM_DB_FIELD_FORMULA_LINK_TYPE_ID = 'system_db_field_formula_link_type_id';
    case SYSTEM_DB_FIELD_FORMULA_NAME = 'system_db_field_formula_name';
    case SYSTEM_DB_FIELD_FORMULA_TEXT = 'system_db_field_formula_text';
    case SYSTEM_DB_FIELD_FORMULA_TYPE_ID = 'system_db_field_formula_type_id';
    case SYSTEM_DB_FIELD_FROM_PHRASE_ID = 'system_db_field_from_phrase_id';
    case SYSTEM_DB_FIELD_GEO_STATUS_ID = 'system_db_field_geo_status_id';
    case SYSTEM_DB_FIELD_GEO_TRIPLE_ID = 'system_db_field_geo_triple_id';
    case SYSTEM_DB_FIELD_GEO_VALUE = 'system_db_field_geo_value';
    case SYSTEM_DB_FIELD_GROUP_ID = 'system_db_field_group_id';
    case SYSTEM_DB_FIELD_GROUP_MSG_CODE_ID = 'system_db_field_group_msg_code_id';
    case SYSTEM_DB_FIELD_GROUP_NAME = 'system_db_field_group_name';
    case SYSTEM_DB_FIELD_IMPACT = 'system_db_field_impact';
    case SYSTEM_DB_FIELD_INACTIVE = 'system_db_field_inactive';
    case SYSTEM_DB_FIELD_INTERVAL_PRECISION = 'system_db_field_interval_precision';
    case SYSTEM_DB_FIELD_INTERVAL_TYPE = 'system_db_field_interval_type';
    case SYSTEM_DB_FIELD_IP_ADDRESS = 'system_db_field_ip_address';
    case SYSTEM_DB_FIELD_IP_FROM = 'system_db_field_ip_from';
    case SYSTEM_DB_FIELD_IP_FROM_IP_TO = 'system_db_field_ip_from_ip_to';
    case SYSTEM_DB_FIELD_IP_RANGE_ID = 'system_db_field_ip_range_id';
    case SYSTEM_DB_FIELD_IP_RANGE_KEY = 'system_db_field_ip_range_key';
    case SYSTEM_DB_FIELD_IP_TO = 'system_db_field_ip_to';
    case SYSTEM_DB_FIELD_IS_ACTIVE = 'system_db_field_is_active';
    case SYSTEM_DB_FIELD_IS_INSERTABLE_INTO = 'system_db_field_is_insertable_into';
    case SYSTEM_DB_FIELD_IS_TRIGGER_DELETABLE = 'system_db_field_is_trigger_deletable';
    case SYSTEM_DB_FIELD_IS_TRIGGER_INSERTABLE_INTO = 'system_db_field_is_trigger_insertable_into';
    case SYSTEM_DB_FIELD_IS_TRIGGER_UPDATABLE = 'system_db_field_is_trigger_updatable';
    case SYSTEM_DB_FIELD_IS_UPDATABLE = 'system_db_field_is_updatable';
    case SYSTEM_DB_FIELD_JOB_STATUS_ID = 'system_db_field_job_status_id';
    case SYSTEM_DB_FIELD_JOB_TIME_ID = 'system_db_field_job_time_id';
    case SYSTEM_DB_FIELD_JOB_TYPE_ID = 'system_db_field_job_type_id';
    case SYSTEM_DB_FIELD_LANGUAGE_FORM_ID = 'system_db_field_language_form_id';
    case SYSTEM_DB_FIELD_LANGUAGE_FORM_NAME = 'system_db_field_language_form_name';
    case SYSTEM_DB_FIELD_LANGUAGE_ID = 'system_db_field_language_id';
    case SYSTEM_DB_FIELD_LANGUAGE_NAME = 'system_db_field_language_name';
    case SYSTEM_DB_FIELD_LAST_LOGIN = 'system_db_field_last_login';
    case SYSTEM_DB_FIELD_LAST_LOGOFF = 'system_db_field_last_logoff';
    case SYSTEM_DB_FIELD_LAST_NAME = 'system_db_field_last_name';
    case SYSTEM_DB_FIELD_LAST_UPDATE = 'system_db_field_last_update';
    case SYSTEM_DB_FIELD_LATEX = 'system_db_field_latex';
    case SYSTEM_DB_FIELD_LEVEL_NAME = 'system_db_field_level_name';
    case SYSTEM_DB_FIELD_LINKED_COMPONENT_ID = 'system_db_field_linked_component_id';
    case SYSTEM_DB_FIELD_LINK_TYPE_ID = 'system_db_field_link_type_id';
    case SYSTEM_DB_FIELD_LOCAL_NAME = 'system_db_field_local_name';
    case SYSTEM_DB_FIELD_MAXIMUM_CARDINALITY = 'system_db_field_maximum_cardinality';
    case SYSTEM_DB_FIELD_MOBILE_NUMBER = 'system_db_field_mobile_number';
    case SYSTEM_DB_FIELD_MOBILE_STATUS = 'system_db_field_mobile_status';
    case SYSTEM_DB_FIELD_NAME_GENERATED = 'system_db_field_name_generated';
    case SYSTEM_DB_FIELD_NAME_GIVEN = 'system_db_field_name_given';
    case SYSTEM_DB_FIELD_NAME_PLURAL = 'system_db_field_name_plural';
    case SYSTEM_DB_FIELD_NAME_PLURAL_REVERSE = 'system_db_field_name_plural_reverse';
    case SYSTEM_DB_FIELD_NAME_REVERSE = 'system_db_field_name_reverse';
    case SYSTEM_DB_FIELD_NAME_TRIPLE_ID = 'system_db_field_name_triple_id';
    case SYSTEM_DB_FIELD_NUMBER = 'system_db_field_number';
    case SYSTEM_DB_FIELD_NUMERIC_PRECISION = 'system_db_field_numeric_precision';
    case SYSTEM_DB_FIELD_NUMERIC_PRECISION_RADIX = 'system_db_field_numeric_precision_radix';
    case SYSTEM_DB_FIELD_NUMERIC_SCALE = 'system_db_field_numeric_scale';
    case SYSTEM_DB_FIELD_NUMERIC_VALUE = 'system_db_field_numeric_value';
    case SYSTEM_DB_FIELD_OBJECT_CATALOG = 'system_db_field_object_catalog';
    case SYSTEM_DB_FIELD_OBJECT_NAME = 'system_db_field_object_name';
    case SYSTEM_DB_FIELD_OBJECT_SCHEMA = 'system_db_field_object_schema';
    case SYSTEM_DB_FIELD_OBJECT_TYPE = 'system_db_field_object_type';
    case SYSTEM_DB_FIELD_OFFICIAL_ID = 'system_db_field_official_id';
    case SYSTEM_DB_FIELD_OFFICIAL_ID_STATUS = 'system_db_field_official_id_status';
    case SYSTEM_DB_FIELD_OFFICIAL_ID_TYPE = 'system_db_field_official_id_type';
    case SYSTEM_DB_FIELD_ORDER_NBR = 'system_db_field_order_nbr';
    case SYSTEM_DB_FIELD_PARAMETER = 'system_db_field_parameter';
    case SYSTEM_DB_FIELD_PARAM_TRIPLE_ID = 'system_db_field_param_triple_id';
    case SYSTEM_DB_FIELD_PARENT_VIEW_ID = 'system_db_field_parent_view_id';
    case SYSTEM_DB_FIELD_PASSWORD = 'system_db_field_password';
    case SYSTEM_DB_FIELD_PHRASE_ID = 'system_db_field_phrase_id';
    case SYSTEM_DB_FIELD_PHRASE_ID_1 = 'system_db_field_phrase_id_1';
    case SYSTEM_DB_FIELD_PHRASE_ID_2 = 'system_db_field_phrase_id_2';
    case SYSTEM_DB_FIELD_PHRASE_ID_3 = 'system_db_field_phrase_id_3';
    case SYSTEM_DB_FIELD_PHRASE_ID_4 = 'system_db_field_phrase_id_4';
    case SYSTEM_DB_FIELD_PHRASE_TYPE_ID = 'system_db_field_phrase_type_id';
    case SYSTEM_DB_FIELD_PLURAL = 'system_db_field_plural';
    case SYSTEM_DB_FIELD_POD_ID = 'system_db_field_pod_id';
    case SYSTEM_DB_FIELD_POD_STATUS_ID = 'system_db_field_pod_status_id';
    case SYSTEM_DB_FIELD_POD_TYPE_ID = 'system_db_field_pod_type_id';
    case SYSTEM_DB_FIELD_POD_URL = 'system_db_field_pod_url';
    case SYSTEM_DB_FIELD_POSITION_TYPE_ID = 'system_db_field_position_type_id';
    case SYSTEM_DB_FIELD_PRIORITY = 'system_db_field_priority';
    case SYSTEM_DB_FIELD_PROTECT_ID = 'system_db_field_protect_id';
    case SYSTEM_DB_FIELD_PROTECTION_TYPE_ID = 'system_db_field_protection_type_id';
    case SYSTEM_DB_FIELD_REASON = 'system_db_field_reason';
    case SYSTEM_DB_FIELD_REF_ID = 'system_db_field_ref_id';
    case SYSTEM_DB_FIELD_REF_TYPE_ID = 'system_db_field_ref_type_id';
    case SYSTEM_DB_FIELD_RESOLVED_TEXT = 'system_db_field_resolved_text';
    case SYSTEM_DB_FIELD_RIGHT_LEVEL = 'system_db_field_right_level';
    case SYSTEM_DB_FIELD_SCHEDULE = 'system_db_field_schedule';
    case SYSTEM_DB_FIELD_SCOPE_CATALOG = 'system_db_field_scope_catalog';
    case SYSTEM_DB_FIELD_SCOPE_NAME = 'system_db_field_scope_name';
    case SYSTEM_DB_FIELD_SCOPE_SCHEMA = 'system_db_field_scope_schema';
    case SYSTEM_DB_FIELD_SHARE_TYPE_ID = 'system_db_field_share_type_id';
    case SYSTEM_DB_FIELD_SOLVER_ID = 'system_db_field_solver_id';
    case SYSTEM_DB_FIELD_SOURCE_ID = 'system_db_field_source_id';
    case SYSTEM_DB_FIELD_SOURCE_NAME = 'system_db_field_source_name';
    case SYSTEM_DB_FIELD_SOURCE_TYPE_ID = 'system_db_field_source_type_id';
    case SYSTEM_DB_FIELD_START = 'system_db_field_start';
    case SYSTEM_DB_FIELD_START_POS = 'system_db_field_start_pos';
    case SYSTEM_DB_FIELD_STATUS_ID = 'system_db_field_status_id';
    case SYSTEM_DB_FIELD_STATUS_NAME = 'system_db_field_status_name';
    case SYSTEM_DB_FIELD_SYMBOL = 'system_db_field_symbol';
    case SYSTEM_DB_FIELD_SYS_LOG_DESCRIPTION = 'system_db_field_sys_log_description';
    case SYSTEM_DB_FIELD_SYS_LOG_FUNCTION_ID = 'system_db_field_sys_log_function_id';
    case SYSTEM_DB_FIELD_SYS_LOG_FUNCTION_NAME = 'system_db_field_sys_log_function_name';
    case SYSTEM_DB_FIELD_SYS_LOG_ID = 'system_db_field_sys_log_id';
    case SYSTEM_DB_FIELD_SYS_LOG_LEVEL_ID = 'system_db_field_sys_log_level_id';
    case SYSTEM_DB_FIELD_SYS_LOG_STATUS_ID = 'system_db_field_sys_log_status_id';
    case SYSTEM_DB_FIELD_SYS_LOG_TEXT = 'system_db_field_sys_log_text';
    case SYSTEM_DB_FIELD_SYS_LOG_TIME = 'system_db_field_sys_log_time';
    case SYSTEM_DB_FIELD_SYS_LOG_TRACE = 'system_db_field_sys_log_trace';
    case SYSTEM_DB_FIELD_SYS_LOG_UPDATE_TIME = 'system_db_field_sys_log_update_time';
    case SYSTEM_DB_FIELD_SYSTEM_TIME_TYPE_ID = 'system_db_field_system_time_type_id';
    case SYSTEM_DB_FIELD_TABLE_CATALOG = 'system_db_field_table_catalog';
    case SYSTEM_DB_FIELD_TABLE_NAME = 'system_db_field_table_name';
    case SYSTEM_DB_FIELD_TABLE_SCHEMA = 'system_db_field_table_schema';
    case SYSTEM_DB_FIELD_TERM_ID = 'system_db_field_term_id';
    case SYSTEM_DB_FIELD_TERM_VIEW_ID = 'system_db_field_term_view_id';
    case SYSTEM_DB_FIELD_TEXT_VALUE = 'system_db_field_text_value';
    case SYSTEM_DB_FIELD_TIME_VALUE = 'system_db_field_time_value';
    case SYSTEM_DB_FIELD_TO_PHRASE_ID = 'system_db_field_to_phrase_id';
    case SYSTEM_DB_FIELD_TRIPLE_CONDITION_ID = 'system_db_field_triple_condition_id';
    case SYSTEM_DB_FIELD_TRIPLE_ID = 'system_db_field_triple_id';
    case SYSTEM_DB_FIELD_TRIPLE_NAME = 'system_db_field_triple_name';
    case SYSTEM_DB_FIELD_TYPE_ID = 'system_db_field_type_id';
    case SYSTEM_DB_FIELD_TYPE_NAME = 'system_db_field_type_name';
    case SYSTEM_DB_FIELD_UDT_CATALOG = 'system_db_field_udt_catalog';
    case SYSTEM_DB_FIELD_UDT_NAME = 'system_db_field_udt_name';
    case SYSTEM_DB_FIELD_UDT_SCHEMA = 'system_db_field_udt_schema';
    case SYSTEM_DB_FIELD_UI_MSG_CODE_ID = 'system_db_field_ui_msg_code_id';
    case SYSTEM_DB_FIELD_UI_MSG_CODE_ID_EXCEPTION = 'system_db_field_ui_msg_code_id_exception';
    case SYSTEM_DB_FIELD_UI_MSG_CODE_ID_VARS = 'system_db_field_ui_msg_code_id_vars';
    case SYSTEM_DB_FIELD_UI_MSG_VALUE_EXCEPTION = 'system_db_field_ui_msg_value_exception';
    case SYSTEM_DB_FIELD_URL = 'system_db_field_url';
    case SYSTEM_DB_FIELD_USAGE = 'system_db_field_usage';
    case SYSTEM_DB_FIELD_USER_ID = 'system_db_field_user_id';
    case SYSTEM_DB_FIELD_USER_NAME = 'system_db_field_user_name';
    case SYSTEM_DB_FIELD_USER_OFFICIAL_TYPE_ID = 'system_db_field_user_official_type_id';
    case SYSTEM_DB_FIELD_USER_PROFILE_ID = 'system_db_field_user_profile_id';
    case SYSTEM_DB_FIELD_USER_PROFILE_NAME = 'system_db_field_user_profile_name';
    case SYSTEM_DB_FIELD_USER_STATUS_ID = 'system_db_field_user_status_id';
    case SYSTEM_DB_FIELD_USER_STATUS_NAME = 'system_db_field_user_status_name';
    case SYSTEM_DB_FIELD_USER_TYPE_ID = 'system_db_field_user_type_id';
    case SYSTEM_DB_FIELD_VAL_TIME = 'system_db_field_val_time';
    case SYSTEM_DB_FIELD_VALUE = 'system_db_field_value';
    case SYSTEM_DB_FIELD_VALUES = 'system_db_field_values';
    case SYSTEM_DB_FIELD_VALUE_TIME_SERIES_ID = 'system_db_field_value_time_series_id';
    case SYSTEM_DB_FIELD_VERB_ID = 'system_db_field_verb_id';
    case SYSTEM_DB_FIELD_VERB_NAME = 'system_db_field_verb_name';
    case SYSTEM_DB_FIELD_VIEW_DEFINITION = 'system_db_field_view_definition';
    case SYSTEM_DB_FIELD_VIEW_ID = 'system_db_field_view_id';
    case SYSTEM_DB_FIELD_VIEW_LINK_TYPE_ID = 'system_db_field_view_link_type_id';
    case SYSTEM_DB_FIELD_VIEW_NAME = 'system_db_field_view_name';
    case SYSTEM_DB_FIELD_VIEW_RELATION_ID = 'system_db_field_view_relation_id';
    case SYSTEM_DB_FIELD_VIEW_RELATION_TYPE_ID = 'system_db_field_view_relation_type_id';
    case SYSTEM_DB_FIELD_VIEW_STYLE_ID = 'system_db_field_view_style_id';
    case SYSTEM_DB_FIELD_VIEW_STYLE_NAME = 'system_db_field_view_style_name';
    case SYSTEM_DB_FIELD_VIEW_TYPE_ID = 'system_db_field_view_type_id';
    case SYSTEM_DB_FIELD_WEIGHT = 'system_db_field_weight';
    case SYSTEM_DB_FIELD_WIKIMEDIA_CODE = 'system_db_field_wikimedia_code';
    case SYSTEM_DB_FIELD_WIKIPEDIA = 'system_db_field_wikipedia';
    case SYSTEM_DB_FIELD_WORD_ID = 'system_db_field_word_id';
    case SYSTEM_DB_FIELD_WORD_ID_COL = 'system_db_field_word_id_col';
    case SYSTEM_DB_FIELD_WORD_ID_COL2 = 'system_db_field_word_id_col2';
    case SYSTEM_DB_FIELD_WORD_ID_ROW = 'system_db_field_word_id_row';
    case SYSTEM_DB_FIELD_WORD_NAME = 'system_db_field_word_name';
    case SYSTEM_DB_FIELD_WORDS = 'system_db_field_words';

    // the language of an api request (rest_ctrl::LANGUAGE) that languages.csv does not name
    case LANGUAGE_UNKNOWN = 'language_unknown';

    // verb names (verbs.json) keyed by 'verb_' . <field> . '_' . <verb code_id> with the field name,
    // name_plural, name_reverse or name_plural_reverse; a field that is empty in verbs.json has no case
    case VERB_NAME_NOT_SET = 'verb_name_not_set';
    case VERB_NAME_IS = 'verb_name_is';
    case VERB_NAME_PLURAL_IS = 'verb_name_plural_is';
    case VERB_NAME_REVERSE_IS = 'verb_name_reverse_is';
    case VERB_NAME_PLURAL_REVERSE_IS = 'verb_name_plural_reverse_is';
    case VERB_NAME_CONTAINS = 'verb_name_contains';
    case VERB_NAME_PLURAL_CONTAINS = 'verb_name_plural_contains';
    case VERB_NAME_REVERSE_CONTAINS = 'verb_name_reverse_contains';
    case VERB_NAME_PLURAL_REVERSE_CONTAINS = 'verb_name_plural_reverse_contains';
    case VERB_NAME_KIND_OF = 'verb_name_kind_of';
    case VERB_NAME_PLURAL_KIND_OF = 'verb_name_plural_kind_of';
    case VERB_NAME_REVERSE_KIND_OF = 'verb_name_reverse_kind_of';
    case VERB_NAME_PLURAL_REVERSE_KIND_OF = 'verb_name_plural_reverse_kind_of';
    case VERB_NAME_NAME_OF = 'verb_name_name_of';
    case VERB_NAME_PLURAL_NAME_OF = 'verb_name_plural_name_of';
    case VERB_NAME_REVERSE_NAME_OF = 'verb_name_reverse_name_of';
    case VERB_NAME_PLURAL_REVERSE_NAME_OF = 'verb_name_plural_reverse_name_of';
    case VERB_NAME_MUST_BE_ONE_OF = 'verb_name_must_be_one_of';
    case VERB_NAME_PLURAL_MUST_BE_ONE_OF = 'verb_name_plural_must_be_one_of';
    case VERB_NAME_CAN_BE_PART_OF = 'verb_name_can_be_part_of';
    case VERB_NAME_PLURAL_CAN_BE_PART_OF = 'verb_name_plural_can_be_part_of';
    case VERB_NAME_REVERSE_CAN_BE_PART_OF = 'verb_name_reverse_can_be_part_of';
    case VERB_NAME_PLURAL_REVERSE_CAN_BE_PART_OF = 'verb_name_plural_reverse_can_be_part_of';
    case VERB_NAME_CAN_CONTAIN = 'verb_name_can_contain';
    case VERB_NAME_PLURAL_CAN_CONTAIN = 'verb_name_plural_can_contain';
    case VERB_NAME_REVERSE_CAN_CONTAIN = 'verb_name_reverse_can_contain';
    case VERB_NAME_PLURAL_REVERSE_CAN_CONTAIN = 'verb_name_plural_reverse_can_contain';
    case VERB_NAME_SELECTOR = 'verb_name_selector';
    case VERB_NAME_PLURAL_SELECTOR = 'verb_name_plural_selector';
    case VERB_NAME_REVERSE_SELECTOR = 'verb_name_reverse_selector';
    case VERB_NAME_PLURAL_REVERSE_SELECTOR = 'verb_name_plural_reverse_selector';
    case VERB_NAME_OF = 'verb_name_of';
    case VERB_NAME_PLURAL_OF = 'verb_name_plural_of';
    case VERB_NAME_REVERSE_OF = 'verb_name_reverse_of';
    case VERB_NAME_PLURAL_REVERSE_OF = 'verb_name_plural_reverse_of';
    case VERB_NAME_IN = 'verb_name_in';
    case VERB_NAME_PLURAL_IN = 'verb_name_plural_in';
    case VERB_NAME_AND = 'verb_name_and';
    case VERB_NAME_PLURAL_AND = 'verb_name_plural_and';
    case VERB_NAME_REVERSE_AND = 'verb_name_reverse_and';
    case VERB_NAME_PLURAL_REVERSE_AND = 'verb_name_plural_reverse_and';
    case VERB_NAME_TO = 'verb_name_to';
    case VERB_NAME_PLURAL_TO = 'verb_name_plural_to';
    case VERB_NAME_ON = 'verb_name_on';
    case VERB_NAME_PLURAL_ON = 'verb_name_plural_on';
    case VERB_NAME_REVERSE_ON = 'verb_name_reverse_on';
    case VERB_NAME_PLURAL_REVERSE_ON = 'verb_name_plural_reverse_on';
    case VERB_NAME_WITH = 'verb_name_with';
    case VERB_NAME_PLURAL_WITH = 'verb_name_plural_with';
    case VERB_NAME_BETWEEN = 'verb_name_between';
    case VERB_NAME_PLURAL_BETWEEN = 'verb_name_plural_between';
    case VERB_NAME_BY_PARTS = 'verb_name_by_parts';
    case VERB_NAME_PLURAL_BY_PARTS = 'verb_name_plural_by_parts';
    case VERB_NAME_SYMBOL = 'verb_name_symbol';
    case VERB_NAME_PLURAL_SYMBOL = 'verb_name_plural_symbol';
    case VERB_NAME_REVERSE_SYMBOL = 'verb_name_reverse_symbol';
    case VERB_NAME_PLURAL_REVERSE_SYMBOL = 'verb_name_plural_reverse_symbol';
    case VERB_NAME_ALIAS = 'verb_name_alias';
    case VERB_NAME_PLURAL_ALIAS = 'verb_name_plural_alias';
    case VERB_NAME_REVERSE_ALIAS = 'verb_name_reverse_alias';
    case VERB_NAME_PLURAL_REVERSE_ALIAS = 'verb_name_plural_reverse_alias';
    case VERB_NAME_ACRONYM = 'verb_name_acronym';
    case VERB_NAME_PLURAL_ACRONYM = 'verb_name_plural_acronym';
    case VERB_NAME_REVERSE_ACRONYM = 'verb_name_reverse_acronym';
    case VERB_NAME_PLURAL_REVERSE_ACRONYM = 'verb_name_plural_reverse_acronym';
    case VERB_NAME_CAN_BE_SYMBOL = 'verb_name_can_be_symbol';
    case VERB_NAME_PLURAL_CAN_BE_SYMBOL = 'verb_name_plural_can_be_symbol';
    case VERB_NAME_REVERSE_CAN_BE_SYMBOL = 'verb_name_reverse_can_be_symbol';
    case VERB_NAME_PLURAL_REVERSE_CAN_BE_SYMBOL = 'verb_name_plural_reverse_can_be_symbol';
    case VERB_NAME_CAN_BE = 'verb_name_can_be';
    case VERB_NAME_PLURAL_CAN_BE = 'verb_name_plural_can_be';
    case VERB_NAME_REVERSE_CAN_BE = 'verb_name_reverse_can_be';
    case VERB_NAME_PLURAL_REVERSE_CAN_BE = 'verb_name_plural_reverse_can_be';
    case VERB_NAME_HAS = 'verb_name_has';
    case VERB_NAME_PLURAL_HAS = 'verb_name_plural_has';
    case VERB_NAME_REVERSE_HAS = 'verb_name_reverse_has';
    case VERB_NAME_PLURAL_REVERSE_HAS = 'verb_name_plural_reverse_has';
    case VERB_NAME_CAN = 'verb_name_can';
    case VERB_NAME_PLURAL_CAN = 'verb_name_plural_can';
    case VERB_NAME_CAN_HAVE = 'verb_name_can_have';
    case VERB_NAME_PLURAL_CAN_HAVE = 'verb_name_plural_can_have';
    case VERB_NAME_CAN_GET = 'verb_name_can_get';
    case VERB_NAME_PLURAL_CAN_GET = 'verb_name_plural_can_get';
    case VERB_NAME_PER = 'verb_name_per';
    case VERB_NAME_PLURAL_PER = 'verb_name_plural_per';
    case VERB_NAME_TIMES = 'verb_name_times';
    case VERB_NAME_PLURAL_TIMES = 'verb_name_plural_times';
    case VERB_NAME_REVERSE_TIMES = 'verb_name_reverse_times';
    case VERB_NAME_PLURAL_REVERSE_TIMES = 'verb_name_plural_reverse_times';
    case VERB_NAME_MEASURE_TYPE = 'verb_name_measure_type';
    case VERB_NAME_PLURAL_MEASURE_TYPE = 'verb_name_plural_measure_type';
    case VERB_NAME_REVERSE_MEASURE_TYPE = 'verb_name_reverse_measure_type';
    case VERB_NAME_PLURAL_REVERSE_MEASURE_TYPE = 'verb_name_plural_reverse_measure_type';
    case VERB_NAME_SCALED = 'verb_name_scaled';
    case VERB_NAME_PLURAL_SCALED = 'verb_name_plural_scaled';
    case VERB_NAME_REVERSE_SCALED = 'verb_name_reverse_scaled';
    case VERB_NAME_PLURAL_REVERSE_SCALED = 'verb_name_plural_reverse_scaled';
    case VERB_NAME_WEIGHTED = 'verb_name_weighted';
    case VERB_NAME_PLURAL_WEIGHTED = 'verb_name_plural_weighted';
    case VERB_NAME_REVERSE_WEIGHTED = 'verb_name_reverse_weighted';
    case VERB_NAME_PLURAL_REVERSE_WEIGHTED = 'verb_name_plural_reverse_weighted';
    case VERB_NAME_EXPECTED_FROM = 'verb_name_expected_from';
    case VERB_NAME_PLURAL_EXPECTED_FROM = 'verb_name_plural_expected_from';
    case VERB_NAME_REVERSE_EXPECTED_FROM = 'verb_name_reverse_expected_from';
    case VERB_NAME_PLURAL_REVERSE_EXPECTED_FROM = 'verb_name_plural_reverse_expected_from';
    case VERB_NAME_FOLLOW = 'verb_name_follow';
    case VERB_NAME_PLURAL_FOLLOW = 'verb_name_plural_follow';
    case VERB_NAME_REVERSE_FOLLOW = 'verb_name_reverse_follow';
    case VERB_NAME_PLURAL_REVERSE_FOLLOW = 'verb_name_plural_reverse_follow';
    case VERB_NAME_AFTER = 'verb_name_after';
    case VERB_NAME_PLURAL_AFTER = 'verb_name_plural_after';
    case VERB_NAME_REVERSE_AFTER = 'verb_name_reverse_after';
    case VERB_NAME_PLURAL_REVERSE_AFTER = 'verb_name_plural_reverse_after';
    case VERB_NAME_BEFORE = 'verb_name_before';
    case VERB_NAME_PLURAL_BEFORE = 'verb_name_plural_before';
    case VERB_NAME_REVERSE_BEFORE = 'verb_name_reverse_before';
    case VERB_NAME_PLURAL_REVERSE_BEFORE = 'verb_name_plural_reverse_before';
    case VERB_NAME_RANK = 'verb_name_rank';
    case VERB_NAME_PLURAL_RANK = 'verb_name_plural_rank';
    case VERB_NAME_REVERSE_RANK = 'verb_name_reverse_rank';
    case VERB_NAME_PLURAL_REVERSE_RANK = 'verb_name_plural_reverse_rank';
    case VERB_NAME_TIME_JUMP = 'verb_name_time_jump';
    case VERB_NAME_PLURAL_TIME_JUMP = 'verb_name_plural_time_jump';
    case VERB_NAME_REVERSE_TIME_JUMP = 'verb_name_reverse_time_jump';
    case VERB_NAME_PLURAL_REVERSE_TIME_JUMP = 'verb_name_plural_reverse_time_jump';
    case VERB_NAME_TERM_JUMP = 'verb_name_term_jump';
    case VERB_NAME_CAN_CAUSE = 'verb_name_can_cause';
    case VERB_NAME_PLURAL_CAN_CAUSE = 'verb_name_plural_can_cause';
    case VERB_NAME_REVERSE_CAN_CAUSE = 'verb_name_reverse_can_cause';
    case VERB_NAME_PLURAL_REVERSE_CAN_CAUSE = 'verb_name_plural_reverse_can_cause';
    case VERB_NAME_INFLUENCE = 'verb_name_influence';
    case VERB_NAME_PLURAL_INFLUENCE = 'verb_name_plural_influence';
    case VERB_NAME_REVERSE_INFLUENCE = 'verb_name_reverse_influence';
    case VERB_NAME_PLURAL_REVERSE_INFLUENCE = 'verb_name_plural_reverse_influence';
    case VERB_NAME_REDUCES = 'verb_name_reduces';
    case VERB_NAME_PLURAL_REDUCES = 'verb_name_plural_reduces';
    case VERB_NAME_REVERSE_REDUCES = 'verb_name_reverse_reduces';
    case VERB_NAME_PLURAL_REVERSE_REDUCES = 'verb_name_plural_reverse_reduces';
    case VERB_NAME_LIMITS = 'verb_name_limits';
    case VERB_NAME_PLURAL_LIMITS = 'verb_name_plural_limits';
    case VERB_NAME_REVERSE_LIMITS = 'verb_name_reverse_limits';
    case VERB_NAME_PLURAL_REVERSE_LIMITS = 'verb_name_plural_reverse_limits';
    case VERB_NAME_ENABLES = 'verb_name_enables';
    case VERB_NAME_PLURAL_ENABLES = 'verb_name_plural_enables';
    case VERB_NAME_REVERSE_ENABLES = 'verb_name_reverse_enables';
    case VERB_NAME_PLURAL_REVERSE_ENABLES = 'verb_name_plural_reverse_enables';
    case VERB_NAME_ADDS_TO = 'verb_name_adds_to';
    case VERB_NAME_PLURAL_ADDS_TO = 'verb_name_plural_adds_to';
    case VERB_NAME_REVERSE_ADDS_TO = 'verb_name_reverse_adds_to';
    case VERB_NAME_PLURAL_REVERSE_ADDS_TO = 'verb_name_plural_reverse_adds_to';
    case VERB_NAME_COMPETES = 'verb_name_competes';
    case VERB_NAME_PLURAL_COMPETES = 'verb_name_plural_competes';
    case VERB_NAME_REVERSE_COMPETES = 'verb_name_reverse_competes';
    case VERB_NAME_PLURAL_REVERSE_COMPETES = 'verb_name_plural_reverse_competes';
    case VERB_NAME_AIMS_TO_TRIGGER = 'verb_name_aims_to_trigger';
    case VERB_NAME_PLURAL_AIMS_TO_TRIGGER = 'verb_name_plural_aims_to_trigger';
    case VERB_NAME_REVERSE_AIMS_TO_TRIGGER = 'verb_name_reverse_aims_to_trigger';
    case VERB_NAME_PLURAL_REVERSE_AIMS_TO_TRIGGER = 'verb_name_plural_reverse_aims_to_trigger';
    case VERB_NAME_LOWERS_BARRIER = 'verb_name_lowers_barrier';
    case VERB_NAME_PLURAL_LOWERS_BARRIER = 'verb_name_plural_lowers_barrier';
    case VERB_NAME_REVERSE_LOWERS_BARRIER = 'verb_name_reverse_lowers_barrier';
    case VERB_NAME_PLURAL_REVERSE_LOWERS_BARRIER = 'verb_name_plural_reverse_lowers_barrier';
    case VERB_NAME_CAN_USE = 'verb_name_can_use';
    case VERB_NAME_PLURAL_CAN_USE = 'verb_name_plural_can_use';
    case VERB_NAME_REVERSE_CAN_USE = 'verb_name_reverse_can_use';
    case VERB_NAME_PLURAL_REVERSE_CAN_USE = 'verb_name_plural_reverse_can_use';
    case VERB_NAME_USES = 'verb_name_uses';
    case VERB_NAME_PLURAL_USES = 'verb_name_plural_uses';
    case VERB_NAME_REVERSE_USES = 'verb_name_reverse_uses';
    case VERB_NAME_PLURAL_REVERSE_USES = 'verb_name_plural_reverse_uses';
    case VERB_NAME_USED_BY = 'verb_name_used_by';
    case VERB_NAME_PLURAL_USED_BY = 'verb_name_plural_used_by';
    case VERB_NAME_REVERSE_USED_BY = 'verb_name_reverse_used_by';
    case VERB_NAME_PLURAL_REVERSE_USED_BY = 'verb_name_plural_reverse_used_by';
    case VERB_NAME_USED_FOR = 'verb_name_used_for';
    case VERB_NAME_PLURAL_USED_FOR = 'verb_name_plural_used_for';
    case VERB_NAME_REVERSE_USED_FOR = 'verb_name_reverse_used_for';
    case VERB_NAME_PLURAL_REVERSE_USED_FOR = 'verb_name_plural_reverse_used_for';
    case VERB_NAME_ISSUE = 'verb_name_issue';
    case VERB_NAME_PLURAL_ISSUE = 'verb_name_plural_issue';
    case VERB_NAME_REVERSE_ISSUE = 'verb_name_reverse_issue';
    case VERB_NAME_PLURAL_REVERSE_ISSUE = 'verb_name_plural_reverse_issue';
    case VERB_NAME_CAN_BE_MADE_OF = 'verb_name_can_be_made_of';
    case VERB_NAME_PLURAL_CAN_BE_MADE_OF = 'verb_name_plural_can_be_made_of';
    case VERB_NAME_REVERSE_CAN_BE_MADE_OF = 'verb_name_reverse_can_be_made_of';
    case VERB_NAME_PLURAL_REVERSE_CAN_BE_MADE_OF = 'verb_name_plural_reverse_can_be_made_of';
    case VERB_NAME_CAN_BE_PACKED_IN = 'verb_name_can_be_packed_in';
    case VERB_NAME_PLURAL_CAN_BE_PACKED_IN = 'verb_name_plural_can_be_packed_in';
    case VERB_NAME_REVERSE_CAN_BE_PACKED_IN = 'verb_name_reverse_can_be_packed_in';
    case VERB_NAME_PLURAL_REVERSE_CAN_BE_PACKED_IN = 'verb_name_plural_reverse_can_be_packed_in';
    case VERB_NAME_SUPPORTS = 'verb_name_supports';
    case VERB_NAME_PLURAL_SUPPORTS = 'verb_name_plural_supports';
    case VERB_NAME_REVERSE_SUPPORTS = 'verb_name_reverse_supports';
    case VERB_NAME_PLURAL_REVERSE_SUPPORTS = 'verb_name_plural_reverse_supports';
    case VERB_NAME_EXPLAINS = 'verb_name_explains';
    case VERB_NAME_PLURAL_EXPLAINS = 'verb_name_plural_explains';
    case VERB_NAME_REVERSE_EXPLAINS = 'verb_name_reverse_explains';
    case VERB_NAME_PLURAL_REVERSE_EXPLAINS = 'verb_name_plural_reverse_explains';
    case VERB_NAME_REFINES = 'verb_name_refines';
    case VERB_NAME_PLURAL_REFINES = 'verb_name_plural_refines';
    case VERB_NAME_REVERSE_REFINES = 'verb_name_reverse_refines';
    case VERB_NAME_PLURAL_REVERSE_REFINES = 'verb_name_plural_reverse_refines';
    case VERB_NAME_EVIDENCE = 'verb_name_evidence';
    case VERB_NAME_PLURAL_EVIDENCE = 'verb_name_plural_evidence';
    case VERB_NAME_REVERSE_EVIDENCE = 'verb_name_reverse_evidence';
    case VERB_NAME_PLURAL_REVERSE_EVIDENCE = 'verb_name_plural_reverse_evidence';
    case VERB_NAME_ANALOGOUS = 'verb_name_analogous';
    case VERB_NAME_PLURAL_ANALOGOUS = 'verb_name_plural_analogous';
    case VERB_NAME_REVERSE_ANALOGOUS = 'verb_name_reverse_analogous';
    case VERB_NAME_PLURAL_REVERSE_ANALOGOUS = 'verb_name_plural_reverse_analogous';
    case VERB_NAME_SINGLE_ATTEMPT = 'verb_name_single_attempt';
    case VERB_NAME_PLURAL_SINGLE_ATTEMPT = 'verb_name_plural_single_attempt';
    case VERB_NAME_REVERSE_SINGLE_ATTEMPT = 'verb_name_reverse_single_attempt';
    case VERB_NAME_PLURAL_REVERSE_SINGLE_ATTEMPT = 'verb_name_plural_reverse_single_attempt';
    case VERB_NAME_TERM_NEEDED = 'verb_name_term_needed';
    case VERB_NAME_ALTERNATIVE_FOLLOW = 'verb_name_alternative_follow';
    case VERB_NAME_PLURAL_ALTERNATIVE_FOLLOW = 'verb_name_plural_alternative_follow';
    case VERB_NAME_REVERSE_ALTERNATIVE_FOLLOW = 'verb_name_reverse_alternative_follow';
    case VERB_NAME_PLURAL_REVERSE_ALTERNATIVE_FOLLOW = 'verb_name_plural_reverse_alternative_follow';

    // the translations of a named object (docs/llm/json_structure.md "Translations")
    // the system log text of a name that is shown in the default language, because it has no translation
    case TRANSLATION_MISSING = 'translation_missing';
    case IMPORT_TRANSLATIONS_NOT_AN_OBJECT = 'import_translations_not_an_object';
    case IMPORT_TRANSLATION_LANGUAGE_UNKNOWN = 'import_translation_language_unknown';
    case IMPORT_TRANSLATION_DEFAULT_LANGUAGE = 'import_translation_default_language';
    case IMPORT_TRANSLATION_FIELD_NOT_ALLOWED = 'import_translation_field_not_allowed';
    case TRANSLATION_NAME_USED = 'translation_name_used';

    // the texts of the static start page of config.yaml, each by its config.yaml key below startup
    // (pinned_pages::startup_msg_id); config.yaml keeps the English text, which en.yaml repeats, so both are kept in sync;
    // the pinned views have their name and tooltip in each of their languages in config.yaml (pinned_pages::pinned_views)
    case STARTUP_WELCOME_TEXT = 'startup_welcome_text';
    case STARTUP_INTRO_LINK = 'startup_intro_link';
    case STARTUP_SEARCH_TEXT = 'startup_search_text';
    case STARTUP_LOGIN_TEXT = 'startup_login_text';

    // the labels of the static start page that are not in config.yaml (see html_base::start_labels)
    case START_PAGE_TITLE = 'start_page_title';
    // the examples are the names of the suggestions of index.html, which the search finds only by the English name
    case START_PAGE_SEARCH_PLACEHOLDER = 'start_page_search_placeholder';
    case LOGIN = 'login';

    public const array FORM_TYPE_SELECTOR_LABELS_SORT_BY_ALPHA_WITH_DEFAULT = [
        self::FORM_SELECT_PHRASE_TYPE,
        self::FORM_SELECT_FORMULA_TYPE,
        self::FORM_SELECT_FORMULA_LINK_TYPE,
        self::FORM_SELECT_VIEW,
        self::FORM_SELECT_VIEW_TYPE,
        self::FORM_SELECT_VIEW_LINK_TYPE,
        self::FORM_SELECT_VIEW_RELATION_TYPE,
        self::FORM_SELECT_COMPONENT_TYPE,
        self::FORM_SELECT_COMPONENT_LINK_TYPE,
    ];

    public const array FORM_TYPE_SELECTOR_LABELS_SORT_BY_ALPHA = [
        self::FORM_FIELD_NAME,
        self::FORM_SELECT_VERB,
        self::FORM_SELECT_SOURCE,
        self::FORM_SELECT_PHRASE,
        self::FORM_SELECT_PHRASE_FROM,
        self::FORM_SELECT_PHRASE_TO,
        self::FORM_SELECT_PHRASE_REF,
        self::FORM_SELECT_PHRASE_ROW,
        self::FORM_SELECT_PHRASE_COL,
        self::FORM_SELECT_PHRASE_COL_SUB,
        self::FORM_SELECT_FORMULA,
        self::FORM_SELECT_TERM,
        self::FORM_SELECT_VIEW,
        self::FORM_SELECT_COMPONENT,
    ];

    /**
     * @return string with the text for the user in the default language
     */
    public function text(string $lan = ''): string
    {
        global $mtr;
        if ($lan == language_codes::SYS) {
            if ($mtr->has($this)) {
                return $mtr->txt($this);
            } else {
                return $this->value;
            }
        } else {
            return $mtr->txt($this);
        }

    }

    public static function get(string $name): messages
    {
        foreach (self::cases() as $msg_id) {
            if ($name === $msg_id->value) {
                return $msg_id;
            }
        }
        throw new ValueError("$name is not a valid backing value for enum " . self::class);
    }
}
