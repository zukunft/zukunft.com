<?php

/*

    shared/const/views.php - system views with name and id
    ----------------------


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

namespace Zukunft\ZukunftCom\main\php\shared\const;

use Zukunft\ZukunftCom\main\php\shared\url_var;

class views
{

    // code_id, database id and name of internal views used by the system
    // these views used by the program that are never supposed to be changed
    // *_CODE or * is the view / mask code id that is expected never to change
    // *_ID is the view / mask id of a new pod; test-only, because the id of the same view can differ on another pod,
    //      so production code always uses the code id (see html_base::view_for_url and url_var::view_code_id)
    // *_NAME is the name of the view if it differs from the code id
    // *_COM is the comment or description used for the tooltip

    // the id of the last system view that should be included in the unit testing
    const int MIN_TEST_ID = 1;
    const int MAX_TEST_ID = 187;

    // start and table
    const string START = 'start';
    const int START_ID = 1;
    const string START_CODE = 'entry_view';
    const string START_NAME = 'Start view';
    const string START_COM = 'A dynamic entry mask that initially shows a table for calculations with the biggest problems from the user point of view and suggestions what the user can do to solve these problems. Used also as fallback view.';
    // the values of a word/triple as a table: one column per phrase used most often within the
    // values (e.g. inhabitants and area for a city) and one row per remaining phrase combination
    // (e.g. per year), headed by the phrase title of a word or of a triple
    const string TABLE = 'table';
    const int TABLE_ID = 2;
    const string TABLE_NAME = 'Table';
    const string TABLE_COM = 'The values related to a word or triple as a table with one column per phrase used most often within the values';

    // main objects
    const string WORD = 'word_default';
    const int WORD_ID = 3;
    const string WORD_NAME = 'Word';
    const string WORD_COM = 'The default view for words';
    const string TRIPLE = 'triple_default';
    const int TRIPLE_ID = 4;
    const string VALUE = 'value_default';
    const int VALUE_DEFAULT_ID = 5;
    const string SOURCE = 'source_default';
    const int SOURCE_ID = 6;
    const string SOURCE_NAME = 'Source';
    const string REF = 'ref_default';
    const int REF_ID = 7;
    const string FORMULA = 'formula_default';
    const int FORMULA_ID = 8;
    const string RESULT = 'result_default';
    const int RESULT_ID = 9;
    const string VERB = 'verb_default';
    const int VERB_ID = 10;
    const string VERB_NAME = 'Verb';

    // login
    const string LOGIN = 'login';
    const int LOGIN_ID = 11;
    const string LOGOUT = 'logout';
    const int LOGOUT_ID = 12;
    const string SIGNUP = 'signup';
    const int SIGNUP_ID = 13;
    const string LOGIN_ACTIVATE = 'login_activate';
    const int LOGIN_ACTIVATE_ID = 14;
    const string LOGIN_RESET = 'login_reset';
    const int LOGIN_RESET_ID = 15;

    // easy data change
    // the calculator page of a phrase with the title, the inputs and the results that the
    // calculator triples of the phrase select (calculator_views.json, docs/llm/new_view_sample_pv_balance.md)
    const string CALCULATOR = 'calculator';
    const int CALCULATOR_ID = 16;
    const string CALCULATOR_NAME = 'Calculator';
    // the comparison table: the values of a word/triple as a table with the columns the system
    // column tiers define, headed by the phrase title, e.g. the use case "PV in Switzerland" with
    // the avoided emission with and without the displacement mix concept (pv_switzerland_co2.json)
    const string COMPARISON_TABLE = 'comparison_table';
    const int COMPARISON_TABLE_ID = 200;
    const string COMPARISON_TABLE_NAME = 'Comparison table';
    // the view of the use case cbam_calculator.json, selected by its name only as well
    const string CBAM_TREE_CALCULATOR_NAME = 'CBAM Part Tree Calculator';
    // the view of the use case portfolio_split_calculator.json, selected by its name only as well
    const string PORTFOLIO_SPLIT_CALCULATOR_NAME = 'Portfolio Split Calculator';
    // placeholders with a title and a phrase selector until the editors are done (editor_views.json)
    const string TABLE_EDITOR = 'table_editor';
    const int TABLE_EDITOR_ID = 194;
    const string TABLE_EDITOR_NAME = 'Table editor';
    const string CALCULATOR_EDITOR = 'calculator_editor';
    const int CALCULATOR_EDITOR_ID = 195;
    const string CALCULATOR_EDITOR_NAME = 'Calculator editor';
    // the editor of the formulas of a page phrase, appended to calculator_views.json, so that no id moves
    const string FORMULA_EDITOR = 'formula_editor';
    const int FORMULA_EDITOR_ID = 201;
    const string FORMULA_EDITOR_NAME = 'Formula editor';
    // the short version of the calculator page with the items that have a triples::CALCULATOR_SIMPLE triple
    const string SIMPLE_CALCULATOR = 'simple_calculator';
    const int SIMPLE_CALCULATOR_ID = 202;
    const string SIMPLE_CALCULATOR_NAME = 'Simple calculator';
    // the calculator editor with the simple page as its preview
    const string SIMPLE_CALCULATOR_EDITOR = 'simple_calculator_editor';
    const int SIMPLE_CALCULATOR_EDITOR_ID = 203;
    const string SIMPLE_CALCULATOR_EDITOR_NAME = 'Simple calculator editor';
    // the views that show a phrase with its calculator triples from one phraseData answer
    const array CALCULATOR_VIEWS = [self::CALCULATOR, self::SIMPLE_CALCULATOR];
    // the views whose phrase selector sends the name of the phrase that the view shows next
    // (see frontend::url_with_selected_phrase)
    const array PHRASE_SELECT_VIEWS = [self::TABLE_EDITOR, self::CALCULATOR_EDITOR, self::SIMPLE_CALCULATOR_EDITOR];
    // the views that the browser builds from json data unless the url asks for the page of the server
    const array JAVASCRIPT_PAGES = [self::CALCULATOR, self::SIMPLE_CALCULATOR, self::TABLE_EDITOR];
    // the four pages of a process catch, which guide the user of a question phrase e.g. the PV
    // calculator from one easy question to the result (process_catch_views.json)
    const string PROCESS_CATCH_START = 'process_catch_start';
    const string PROCESS_CATCH_START_NAME = 'process catch start page';
    const string PROCESS_CATCH_MAIN = 'process_catch_main';
    const string PROCESS_CATCH_MAIN_NAME = 'process catch main page';
    const string PROCESS_CATCH_DETAIL = 'process_catch_detail';
    const string PROCESS_CATCH_DETAIL_NAME = 'process catch detail page';
    const string PROCESS_CATCH_RESULT = 'process_catch_result';
    const string PROCESS_CATCH_RESULT_NAME = 'process catch result page';
    // the page that the next button of a process catch page opens
    const array PROCESS_CATCH_NEXT = [
        self::PROCESS_CATCH_START => self::PROCESS_CATCH_MAIN,
        self::PROCESS_CATCH_MAIN => self::PROCESS_CATCH_DETAIL,
        self::PROCESS_CATCH_DETAIL => self::PROCESS_CATCH_RESULT,
    ];
    // the page that the back button of a process catch page opens
    const array PROCESS_CATCH_BACK = [
        self::PROCESS_CATCH_MAIN => self::PROCESS_CATCH_START,
        self::PROCESS_CATCH_DETAIL => self::PROCESS_CATCH_MAIN,
        self::PROCESS_CATCH_RESULT => self::PROCESS_CATCH_DETAIL,
    ];
    const string VALUE_OVERWRITE = 'value_overwrite';
    const int VALUE_OVERWRITE_ID = 17;
    const string RESULT_OVERWRITE = 'result_overwrite';
    const int RESULT_OVERWRITE_ID = 18;
    const string VALUE_ADD_NO_JS = 'value_add_phrases';
    const int VALUE_ADD_NO_JS_ID = 19;
    const string VALUE_ADD = 'value_add_simple';
    const int VALUE_ADD_ID = 20;
    const string WORD_ADD = 'word_add_simple';
    const int WORD_ADD_ID = 21;
    const string TRIPLE_ADD = 'triple_add_simple';
    const int TRIPLE_ADD_ID = 22;

    // main objects with all details; the default views above will be reduced for speed and will link here
    const string WORD_DEFAULT_DETAIL = 'word_default_detail';
    const int WORD_DEFAULT_DETAIL_ID = 23;
    const string TRIPLE_DEFAULT_DETAIL = 'triple_default_detail';
    const int TRIPLE_DEFAULT_DETAIL_ID = 24;
    const string VALUE_DEFAULT_DETAIL = 'value_default_detail';
    const int VALUE_DEFAULT_DETAIL_ID = 25;
    const string SOURCE_DEFAULT_DETAIL = 'source_default_detail';
    const int SOURCE_DEFAULT_DETAIL_ID = 26;
    const string REF_DEFAULT_DETAIL = 'ref_default_detail';
    const int REF_DEFAULT_DETAIL_ID = 27;
    const string FORMULA_DEFAULT_DETAIL = 'formula_default_detail';
    const int FORMULA_DEFAULT_DETAIL_ID = 28;
    const string RESULT_DEFAULT_DETAIL = 'result_default_detail';
    const int RESULT_DEFAULT_DETAIL_ID = 29;
    const string VERB_DEFAULT_DETAIL = 'verb_default_detail';
    const int VERB_DEFAULT_DETAIL_ID = 30;

    // main objects for a range; each default and detail view gets a range variant
    const string WORD_DEFAULT_RANGE = 'word_default_range';
    const int WORD_DEFAULT_RANGE_ID = 31;
    const string TRIPLE_DEFAULT_RANGE = 'triple_default_range';
    const int TRIPLE_DEFAULT_RANGE_ID = 32;
    const string VALUE_DEFAULT_RANGE = 'value_default_range';
    const int VALUE_DEFAULT_RANGE_ID = 33;
    const string SOURCE_DEFAULT_RANGE = 'source_default_range';
    const int SOURCE_DEFAULT_RANGE_ID = 34;
    const string REF_DEFAULT_RANGE = 'ref_default_range';
    const int REF_DEFAULT_RANGE_ID = 35;
    const string FORMULA_DEFAULT_RANGE = 'formula_default_range';
    const int FORMULA_DEFAULT_RANGE_ID = 36;
    const string RESULT_DEFAULT_RANGE = 'result_default_range';
    const int RESULT_DEFAULT_RANGE_ID = 37;
    const string VERB_DEFAULT_RANGE = 'verb_default_range';
    const int VERB_DEFAULT_RANGE_ID = 38;
    const string WORD_DEFAULT_DETAIL_RANGE = 'word_default_detail_range';
    const int WORD_DEFAULT_DETAIL_RANGE_ID = 39;
    const string TRIPLE_DEFAULT_DETAIL_RANGE = 'triple_default_detail_range';
    const int TRIPLE_DEFAULT_DETAIL_RANGE_ID = 40;
    const string VALUE_DEFAULT_DETAIL_RANGE = 'value_default_detail_range';
    const int VALUE_DEFAULT_DETAIL_RANGE_ID = 41;
    const string SOURCE_DEFAULT_DETAIL_RANGE = 'source_default_detail_range';
    const int SOURCE_DEFAULT_DETAIL_RANGE_ID = 42;
    const string REF_DEFAULT_DETAIL_RANGE = 'ref_default_detail_range';
    const int REF_DEFAULT_DETAIL_RANGE_ID = 43;
    const string FORMULA_DEFAULT_DETAIL_RANGE = 'formula_default_detail_range';
    const int FORMULA_DEFAULT_DETAIL_RANGE_ID = 44;
    const string RESULT_DEFAULT_DETAIL_RANGE = 'result_default_detail_range';
    const int RESULT_DEFAULT_DETAIL_RANGE_ID = 45;
    const string VERB_DEFAULT_DETAIL_RANGE = 'verb_default_detail_range';
    const int VERB_DEFAULT_DETAIL_RANGE_ID = 46;

    // curl main objects
    const string WORD_ADD_DETAIL = 'word_add';
    const int WORD_ADD_DETAIL_ID = 47;
    const string WORD_EDIT = 'word_edit';
    const int WORD_EDIT_ID = 48;
    const string WORD_DEL = 'word_del';
    const int WORD_DEL_ID = 49;
    const string TRIPLE_ADD_DETAIL = 'triple_add';
    const int TRIPLE_ADD_DETAIL_ID = 50;
    const string TRIPLE_EDIT = 'triple_edit';
    const int TRIPLE_EDIT_ID = 51;
    const string TRIPLE_DEL = 'triple_del';
    const int TRIPLE_DEL_ID = 52;
    const string VALUE_ADD_DETAIL = 'value_add';
    const int VALUE_ADD_DETAIL_ID = 53;
    const string VALUE_EDIT = 'value_edit';
    const int VALUE_EDIT_ID = 54;
    const string VALUE_DEL = 'value_del';
    const int VALUE_DEL_ID = 55;
    const string FORMULA_ADD = 'formula_add';
    const int FORMULA_ADD_ID = 56;
    const string FORMULA_EDIT = 'formula_edit';
    const int FORMULA_EDIT_ID = 57;
    const string FORMULA_DEL = 'formula_del';
    const int FORMULA_DEL_ID = 58;
    const string FORMULA_TEST = 'formula_test';
    const int FORMULA_TEST_ID = 59;
    const string RESULT_ADD = 'result_add';
    const int RESULT_ADD_ID = 60;
    const string RESULT_EDIT = 'result_edit';
    const int RESULT_EDIT_ID = 61;
    const string RESULT_DEL = 'result_del';
    const int RESULT_DEL_ID = 62;
    const string RESULT_EXPLAIN = 'result_explain';
    const int RESULT_EXPLAIN_ID = 63;
    const string FORMULA_EXPLAIN = 'formula_explain'; // TODO Prio 2 check if needed
    const string SOURCE_ADD = 'source_add';
    const int SOURCE_ADD_ID = 64;
    const string SOURCE_EDIT = 'source_edit';
    const int SOURCE_EDIT_ID = 65;
    const string SOURCE_DEL = 'source_del';
    const int SOURCE_DEL_ID = 66;
    const string REF_ADD = 'ref_add';
    const int REF_ADD_ID = 67;
    const string REF_EDIT = 'ref_edit';
    const int REF_EDIT_ID = 68;
    const string REF_DEL = 'ref_del';
    const int REF_DEL_ID = 69;
    const string VERB_ADD = 'verb_add';
    const int VERB_ADD_ID = 70;
    const string VERB_EDIT = 'verb_edit';
    const int VERB_EDIT_ID = 71;
    const string VERB_DEL = 'verb_del';
    const int VERB_DEL_ID = 72;
    const string GROUP_ADD = 'group_add';
    const int GROUP_ADD_ID = 73;
    const string GROUP_EDIT = 'group_edit';
    const int GROUP_EDIT_ID = 74;
    const string GROUP_DEL = 'group_del';
    const int GROUP_DEL_ID = 75;

    // curl link objects
    const string FORMULA_LINK_ADD = 'formula_link_add';
    const int FORMULA_LINK_ADD_ID = 76;
    const string FORMULA_LINK_EDIT = 'formula_link_edit';
    const int FORMULA_LINK_EDIT_ID = 77;
    const string FORMULA_LINK_DEL = 'formula_link_del';
    const int FORMULA_LINK_DEL_ID = 78;
    const string FORMULA_LINK_DEFAULT = 'formula_link_default';
    const int FORMULA_LINK_DEFAULT_ID = 79;
    const string VIEW_LINK_ADD = 'view_link_add';
    const int VIEW_LINK_ADD_ID = 80;
    const string VIEW_LINK_EDIT = 'view_link_edit';
    const int VIEW_LINK_EDIT_ID = 81;
    const string VIEW_LINK_DEL = 'view_link_del';
    const int VIEW_LINK_DEL_ID = 82;
    const string TERM_VIEW_DEFAULT = 'term_view_default';
    const int TERM_VIEW_DEFAULT_ID = 83;

    // curl views
    const string VIEW_ADD = 'view_add';
    const int VIEW_ADD_ID = 84;
    const string VIEW_EDIT = 'view_edit';
    const int VIEW_EDIT_ID = 85;
    const string VIEW_DEL = 'view_del';
    const int VIEW_DEL_ID = 86;
    const string VIEW = 'view_default';
    const int VIEW_DEFAULT_ID = 87;
    const string COMPONENT_ADD = 'component_add';
    const int COMPONENT_ADD_ID = 88;
    const string COMPONENT_EDIT = 'component_edit';
    const int COMPONENT_EDIT_ID = 89;
    const string COMPONENT_DEL = 'component_del';
    const int COMPONENT_DEL_ID = 90;
    const string COMPONENT = 'component_default';
    const int COMPONENT_DEFAULT_ID = 91;
    const string COMPONENT_LINK_ADD = 'component_link_add';
    const int COMPONENT_LINK_ADD_ID = 92;
    const string COMPONENT_LINK_EDIT = 'component_link_edit';
    const int COMPONENT_LINK_EDIT_ID = 93;
    const string COMPONENT_LINK_DEL = 'component_link_del';
    const int COMPONENT_LINK_DEL_ID = 94;
    const string COMPONENT_LINK_DEFAULT = 'component_link_default';
    const int COMPONENT_LINK_DEFAULT_ID = 95;
    const string VIEW_RELATION_ADD = 'view_relation_add';
    const int VIEW_RELATION_ADD_ID = 96;
    const string VIEW_RELATION_EDIT = 'view_relation_edit';
    const int VIEW_RELATION_EDIT_ID = 97;
    const string VIEW_RELATION_DEL = 'view_relation_del';
    const int VIEW_RELATION_DEL_ID = 98;
    const string VIEW_RELATION_DEFAULT = 'view_relation_default';
    const int VIEW_RELATION_DEFAULT_ID = 99;

    // confirm
    const string CONFIRM_ADD = 'confirm_add';
    const int CONFIRM_ADD_ID = 100;
    const string CONFIRM_EDIT = 'confirm_update';
    const int CONFIRM_EDIT_ID = 101;
    const string CONFIRM_DEL = 'confirm_delete';
    const int CONFIRM_DEL_ID = 102;
    const string CONFIRM_VIEW = 'view_preview';
    const int CONFIRM_VIEWS_ID = 103;
    const string UNDO = 'undo';
    const int UNDO_ID = 104;

    // view list
    const string LIST_VIEWS = 'list_views';
    const int LIST_VIEWS_ID = 105;
    const string LIST_COMPONENTS = 'list_components';
    const int LIST_COMPONENTS_ID = 106;

    // search
    const string WORD_FIND = 'word_find';
    const int WORD_FIND_ID = 107;
    const string SEARCH_FULL = 'search_full';
    const int SEARCH_FULL_ID = 108;
    const string VALUE_FIND = 'value_find';
    const int VALUE_FIND_ID = 109;
    const string REF_FIND = 'ref_find';
    const int REF_FIND_ID = 110;
    const string FIND_DUPLICATES = 'find_duplicates';
    const int FIND_DUPLICATES_ID = 111;

    // phrase and term default
    const string PHRASE = 'phrase_default';
    const int PHRASE_ID = 112;
    const string TERM = 'term_default';
    const int TERM_ID = 113;

    // all values of a word/triple in up to four columns headed by the phrases used most often
    // within these values (e.g. inhabitants, area and elevation for a city) — the "more" link
    // target of the values list shown on the default word page
    const string PHRASE_VALUES = 'phrase_values';
    const int PHRASE_VALUES_ID = 114;
    const string PHRASE_VALUES_NAME = 'Values of a phrase';
    const string PHRASE_VALUES_COM = 'All values related to a word or triple, grouped into up to four columns by the phrases used most often within the values';

    // full list of phrases related to a word/triple — the "..." link target shown in the
    // page title when the title's truncated related-list overflows the per-verb config limit
    // (e.g. for Zurich with limit=2 the title 'Zurich (city, canton, ...)' links the '...'
    // to this view, which then renders every related triple grouped by verb)
    const string WORD_RELATED = 'word_related';
    const int WORD_RELATED_ID = 115;
    const string WORD_LOG = 'word_usage';
    const int WORD_LOG_ID = 116;
    const string WORD_LOG_COM = 'child view that groups the usage and log components of a word so that it can be added to the word edit and word del view without repeating the list';

    // explain
    const string VALUE_DETAIL = 'value_detail';
    const int VALUE_DETAIL_ID = 117;

    // sandbox
    const string SANDBOX = 'sandbox';
    const int SANDBOX_ID = 118;
    const string CHANGE_LOG_USER = 'change_log_user';
    const int CHANGE_LOG_USER_ID = 119;
    const string CHANGE_LOG_RECENT = 'change_log_recent';
    const int CHANGE_LOG_RECENT_ID = 120;
    const string OBJECT_HISTORY = 'object_history';
    const int OBJECT_HISTORY_ID = 121;
    const string CHANGE_DETAIL = 'change_detail';
    const int CHANGE_DETAIL_ID = 122;

    // user
    const string USER = 'user';
    const int USER_ID = 123;

    // configuration
    const string USER_CONFIG = 'user_config';
    const int USER_CONFIG_ID = 124;
    const string ADMIN_CONFIG = 'admin_config';
    const int ADMIN_CONFIG_ID = 125;
    const string SYSTEM_CONFIG = 'system_config';
    const int SYSTEM_CONFIG_ID = 126;

    // quarantine
    const string USER_QUARANTINE = 'user_quarantine';
    const int USER_QUARANTINE_ID = 127;
    const string ALL_QUARANTINE = 'all_quarantine';
    const int ALL_QUARANTINE_ID = 128;

    // admin
    const string ADMIN_MAIN = 'admin_main';
    const int ADMIN_MAIN_ID = 129;
    const string USER_ADMIN_ADD = 'admin_user_add';
    const int USER_ADMIN_ADD_ID = 130;
    const string USER_ADMIN_EDIT = 'admin_user_edit';
    const int USER_ADMIN_EDIT_ID = 131;
    const string USER_ADMIN_DEL = 'admin_user_del';
    const int USER_ADMIN_DEL_ID = 132;

    // error log
    const string ERROR_LOG = 'error_log';
    const int ERROR_LOG_ID = 133;
    const string ERROR_UPDATE = 'error_update';
    const int ERROR_UPDATE_ID = 134;
    const string SYS_LOG_DETAIL = 'sys_log_detail';
    const int SYS_LOG_DETAIL_ID = 135;
    const string SYSTEM_LOG = 'system_log';
    const int SYSTEM_LOG_ID = 136;

    // jobs
    const string USER_JOBS = 'user_jobs';
    const int USER_JOBS_ID = 137;
    const string ALL_JOBS = 'all_jobs';
    const int ALL_JOBS_ID = 138;
    const string JOB_DETAIL = 'job_detail';
    const int JOB_DETAIL_ID = 139;
    const string CALC_STATUS = 'calc_status';
    const int CALC_STATUS_ID = 140;
    const string JOB_ASYNC = 'job_async';
    const int JOB_ASYNC_ID = 141;
    const string JOB_CONTROL = 'job_control';
    const int JOB_CONTROL_ID = 142;
    const string JOB_CHECK = 'job_check';
    const int JOB_CHECK_ID = 143;

    // import
    const string PASTE_TABLE = 'paste_table';
    const int PASTE_TABLE_ID = 144;
    const string IMPORT = 'import';
    const int IMPORT_ID = 145;
    const string IMPORT_PREVIEW = 'import_preview';
    const int IMPORT_PREVIEW_ID = 146;
    const string IMPORT_RESULT = 'import_result';
    const int IMPORT_RESULT_ID = 147;
    const string IMPORT_URL = 'import_url';
    const int IMPORT_URL_ID = 148;
    const string IMPORT_WIKIDATA = 'import_wikidata';
    const int IMPORT_WIKIDATA_ID = 149;

    // export
    const string EXPORT = 'export_in_selected_format';
    const int EXPORT_ID = 150;
    const string EXPORT_JSON = 'export_json';
    const int EXPORT_JSON_ID = 151;
    const string EXPORT_XML = 'export_xml';
    const int EXPORT_XML_ID = 152;
    const string EXPORT_CSV = 'export_csv';
    const int EXPORT_CSV_ID = 153;
    const string EXPORT_ODS = 'export_ods';
    const int EXPORT_ODS_ID = 154;
    const string EXPORT_SELECTIONS = 'export_selections';
    const int EXPORT_SELECTIONS_ID = 155;
    const string EXPORT_OBJECT = 'export_object';
    const int EXPORT_OBJECT_ID = 156;
    const string EXPORT_READY = 'export_ready';
    const int EXPORT_READY_ID = 157;

    // language
    const string LANGUAGE_SELECT = 'language_select';
    const int LANGUAGE_SELECT_ID = 158;
    const string LANGUAGE = 'language_default';
    const int LANGUAGE_ID = 159;
    const string LIST_LANGUAGES = 'list_languages';
    const int LIST_LANGUAGES_ID = 160;
    const string PHRASE_TRANSLATIONS = 'phrase_translations';
    const int PHRASE_TRANSLATIONS_ID = 161;
    const string TRANSLATIONS_MISSING = 'translations_missing';
    const int TRANSLATIONS_MISSING_ID = 162;
    const string LANGUAGE_FORMS = 'language_forms';
    const int LANGUAGE_FORMS_ID = 163;
    const string LANGUAGE_ADD = 'language_add';
    const int LANGUAGE_ADD_ID = 164;
    const string LANGUAGE_EDIT = 'language_edit';
    const int LANGUAGE_EDIT_ID = 165;
    const string LANGUAGE_DEL = 'language_del';
    const int LANGUAGE_DEL_ID = 166;

    // fixed
    const string ABOUT = 'about';
    const int ABOUT_ID = 167;
    const string SETUP = 'setup';
    const int SETUP_ID = 168;

    // lists
    const string LIST_WORDS = 'list_words';
    const int LIST_WORDS_ID = 169;
    const string VERBS = 'verbs';
    const int VERBS_ID = 170;
    const string LIST_TRIPLES = 'list_triples';
    const int LIST_TRIPLES_ID = 171;
    const string LIST_SOURCES = 'list_sources';
    const int LIST_SOURCES_ID = 172;
    const string LIST_REFS = 'list_refs';
    const int LIST_REFS_ID = 173;
    const string LIST_FORMULAS = 'list_formulas';
    const int LIST_FORMULAS_ID = 174;

    // mainly for testing the system views
    const string COMPLETE = 'complete';
    const int COMPLETE_ID = 175;


    // base views
    // ----------
    const string BASE_UNITS = 'base_units';
    const int BASE_UNITS_ID = 176;

    // base views for users
    const string RANKING = 'ranking';
    const int RANKING_ID = 177;
    const string SCIENCE = 'science';
    const int SCIENCE_ID = 178;
    const string SCIENCE_NAME = 'show mainly related words that are relevant in sciences';
    const string HISTORIC = 'hist';
    const int HISTORIC_ID = 179;
    const string HISTORIC_NAME = 'Historic';
    const string HISTORIC_COM = 'show mainly related words that are relevant in sciences';
    const string BIOLOGICAL = 'bio';
    const int BIOLOGICAL_ID = 180;
    const string BIOLOGICAL_NAME = 'Biological';
    const string BIOLOGICAL_COM = 'show what is relevant from the biological point of view';
    const string EDUCATION = 'edu';
    const int EDUCATION_ID = 181;
    const string EDUCATION_NAME = 'Education';
    const string EDUCATION_COM = 'show mainly related words that are relevant in sciences';
    const string TOURISTIC = 'touristic';
    const int TOURISTIC_ID = 182;
    const string TOURISTIC_NAME = 'Touristic';
    const string TOURISTIC_COM = 'show mainly related words that are relevant in sciences';
    const string GRAPH = 'graph';
    const int GRAPH_ID = 183;
    const string GRAPH_NAME = 'Graph';
    const string GRAPH_COM = 'show mainly related words that are relevant in sciences';
    const string SIMPLE = 'simple';
    const int SIMPLE_ID = 184;
    const string SIMPLE_NAME = 'Simple';
    const string SIMPLE_COM = 'show mainly related words that are relevant in sciences';
    const string MATH_CONST = 'math_const';
    const int MATH_CONST_ID = 185;
    const string MATH_CONST_NAME = 'Mathematical constant';
    const string MATH_CONST_COM = 'Show all mathematical constants with their description and the main formulas';
    const string GLOBAL_PROBLEM = 'global_problem';
    const int GLOBAL_PROBLEM_ID = 186;


    /*
     * const string for system testing
     */

    // persevered view names for unit and integration tests
    // TN_* means 'test name'
    // TD_* means 'test description'
    // TC_* means 'test code id'
    // TI_* means 'test id'
    const string TEST_ADD_NAME = 'System Test View';
    const int TEST_ADD_ID = 994; // fixed snapshot id of the add workflow view (like word_names::TEST_ADD_ID)
    const string TEST_ADD_VIA_FUNC_NAME = 'System Test View added via sql function';
    const string TEST_ADD_COM = 'System Test View Description';
    const string TEST_ADD = 'System Test View Code Id';
    // the description that the change_view workflow writes in its second round
    const string TEST_DESCRIPTION_CHANGED = 'System Test View Description Changed';
    const string TEST_RENAMED_NAME = 'System Test View Renamed';
    const string TEST_COMPLETE_NAME = 'System Test View Complete';
    const string TEST_EXCLUDED_NAME = 'System Test View Excluded';
    const string TEST_TABLE_NAME = 'System Test View Table';
    // the child of the view relation write test, because both linked views are added and removed by the test
    const string TEST_CHILD_NAME = 'System Test View Child';

    // to test a system view (add word) as unit test without database
    const string TEST_FORM_NAME = 'Add word';
    const string TEST_FORM_NEW_NAME = 'Add word with details';
    const string TEST_FORM_COM = 'system form to add a word';
    const string TEST_FORM = 'word_add';
    const int TEST_FORM_ID = self::WORD_ADD_DETAIL_ID;

    // code if of views that should be checked before deployment if they are still fine with the base setup
    const string CURRENCY = 'currency'; // the default view for all currencies
    const int CURRENCY_ID = 187; // a kind of dummy id that may often change


    // TODO Prio 2 views to be created
    const string WORD_LIST = 'word_list'; //

    const string USER_ADD = 'user_add';
    const string USER_EDIT = 'user_edit';
    const string USER_DEL = 'user_del';
    const string ERR_LOG = 'error_log';
    const string ERR_UPD = 'error_update';


    const string COMPANY_RATIO_NAME = 'company ratios';
    const string NESN_2016_FS_NAME = 'Nestlé Financial Statement 2016';
    const string LINK_COM = 'System Test description for a view term link';

    // array of view names that used for testing and remove them after the test
    const array RESERVED_NAMES = array(
        self::START_NAME,
        self::TEST_ADD_NAME,
        self::TEST_ADD_VIA_FUNC_NAME,
        self::TEST_RENAMED_NAME,
        self::TEST_COMPLETE_NAME,
        self::TEST_EXCLUDED_NAME,
        self::TEST_TABLE_NAME,
        self::TEST_CHILD_NAME
    );

    // array of view names that used for db read testing and that should not be renamed
    const array FIXED_NAMES = array(
        self::START_NAME
    );

    // array of test view names create before the test
    const array STATIC_VIEWS = array(
        self::LOGIN_ID,
        self::SIGNUP_ID,
        self::START_ID,
    );

    // list of views where a logged in user is simulated to create the test view
    const array TEST_LOGIN_VIEW_IDS = array(
        self::WORD_EDIT_ID,
        self::FORMULA_DEL_ID,
    );

    // array of test view names create before the test
    const array TEST_VIEWS = array(
        self::TEST_ADD_NAME,
        self::TEST_ADD_VIA_FUNC_NAME,
        self::TEST_RENAMED_NAME,
        self::TEST_COMPLETE_NAME,
        self::TEST_EXCLUDED_NAME,
        self::TEST_TABLE_NAME,
        self::TEST_CHILD_NAME
    );

    const array TEST_VIEWS_AUTO_CREATE = array(
        self::TEST_COMPLETE_NAME,
        self::TEST_EXCLUDED_NAME,
        self::TEST_TABLE_NAME
    );

    // system masks that have a user as the main object
    const array USER_MASKS_CODE_IDS = [
        self::USER_ADMIN_ADD,
        self::USER_ADMIN_EDIT,
        self::USER_ADMIN_DEL,
        self::BASE_UNITS,
        self::USER_CONFIG,
        self::SYSTEM_CONFIG,
        self::USER_QUARANTINE,
        self::USER_JOBS,
        // a job as main object needs a show url of the unit test mapper, so the job skeleton views use the user
        self::JOB_DETAIL,
        self::CALC_STATUS,
    ];

    // system masks that handle user authentication or user profile
    const array USER_LOGIN_MASK_CODE_IDS = [
        self::SIGNUP,
        self::LOGIN,
        self::LOGIN_ACTIVATE,
        self::LOGIN_RESET,
        self::LOGOUT,
        self::USER,
    ];

    // system and base views whose page-title renderer does NOT show the category subtitle
    const array VIEWS_WITHOUT_RELATED = [
        // entry / static info
        self::START,
        self::ABOUT,
        self::SETUP,
        // authentication flow
        self::LOGIN,
        self::LOGIN_ACTIVATE,
        self::LOGIN_RESET,
        self::LOGOUT,
        self::SIGNUP,
        // language picker
        self::LANGUAGE_SELECT,
        // confirm dialogs and user-sandbox status views (no main-object subtitle)
        self::CONFIRM_ADD,
        self::CONFIRM_EDIT,
        self::CONFIRM_DEL,
        self::CONFIRM_VIEW,
        self::SANDBOX,
        self::UNDO,
    ];

    // the result views that show the values, formulas and results used for the calculation;
    // only these ask the backend for the lists (url_var::INCL_USED), because they are slow to build
    const array VIEWS_WITH_USED = [
        self::RESULT_DEFAULT_DETAIL,
        self::RESULT_DEFAULT_RANGE,
        self::RESULT_DEFAULT_DETAIL_RANGE,
    ];

    // the four versions of the default view of each main object, always in the order default,
    // detail, range and detail with range, so that the edit menu of the navbar offers the four
    // versions in this order (sandbox::menu_views_ui)
    const array DEFAULT_VIEW_VERSIONS = [
        [self::WORD, self::WORD_DEFAULT_DETAIL, self::WORD_DEFAULT_RANGE, self::WORD_DEFAULT_DETAIL_RANGE],
        [self::TRIPLE, self::TRIPLE_DEFAULT_DETAIL, self::TRIPLE_DEFAULT_RANGE, self::TRIPLE_DEFAULT_DETAIL_RANGE],
        [self::VALUE, self::VALUE_DEFAULT_DETAIL, self::VALUE_DEFAULT_RANGE, self::VALUE_DEFAULT_DETAIL_RANGE],
        [self::SOURCE, self::SOURCE_DEFAULT_DETAIL, self::SOURCE_DEFAULT_RANGE, self::SOURCE_DEFAULT_DETAIL_RANGE],
        [self::REF, self::REF_DEFAULT_DETAIL, self::REF_DEFAULT_RANGE, self::REF_DEFAULT_DETAIL_RANGE],
        [self::FORMULA, self::FORMULA_DEFAULT_DETAIL, self::FORMULA_DEFAULT_RANGE, self::FORMULA_DEFAULT_DETAIL_RANGE],
        [self::RESULT, self::RESULT_DEFAULT_DETAIL, self::RESULT_DEFAULT_RANGE, self::RESULT_DEFAULT_DETAIL_RANGE],
        [self::VERB, self::VERB_DEFAULT_DETAIL, self::VERB_DEFAULT_RANGE, self::VERB_DEFAULT_DETAIL_RANGE],
    ];

    // system masks that only admin user can see
    const array ADMIN_MASK_CODE_IDS = [
        self::USER_ADMIN_ADD,
        self::USER_ADMIN_EDIT,
        self::USER_ADMIN_DEL,
        self::ADMIN_MAIN,
        self::COMPLETE,
        self::ADMIN_CONFIG,
        self::ALL_QUARANTINE,
        self::ALL_JOBS,
        self::FIND_DUPLICATES,
        // the triples of every user use the verbs (verb::can_be_changed_by)
        self::VERB_ADD,
        self::VERB_EDIT,
        self::VERB_DEL,
    ];

    // system masks that have a word as the main object
    const array WORD_MASKS_CODE_IDS = [
        self::WORD_ADD_DETAIL,
        self::WORD_EDIT,
        self::WORD_DEL,
        self::WORD,
        self::WORD_DEFAULT_DETAIL,
        self::WORD_DEFAULT_RANGE,
        self::WORD_DEFAULT_DETAIL_RANGE,
        self::WORD_LOG,
        self::WORD_RELATED,
        self::PHRASE_VALUES,
        self::WORD_ADD,
        self::CURRENCY,
        self::LIST_WORDS,
    ];

    // system masks that have a verb as the main object
    const array VERB_MASKS_CODE_IDS = [
        self::VERB_ADD,
        self::VERB_EDIT,
        self::VERB_DEL,
        self::VERBS,
        self::VERB,
        self::VERB_DEFAULT_DETAIL,
        self::VERB_DEFAULT_RANGE,
        self::VERB_DEFAULT_DETAIL_RANGE,
    ];

    // system masks that have a triple as the main object
    const array TRIPLE_MASKS_CODE_IDS = [
        self::TRIPLE_ADD_DETAIL,
        self::TRIPLE_EDIT,
        self::TRIPLE_DEL,
        self::TRIPLE,
        self::TRIPLE_DEFAULT_DETAIL,
        self::TRIPLE_DEFAULT_RANGE,
        self::TRIPLE_DEFAULT_DETAIL_RANGE,
        self::LIST_TRIPLES,
        self::TRIPLE_ADD,
    ];

    // the default views of a word and a triple, i.e. the page that shows the phrase and not a change form
    // of it, so only there the subtitles offer to add e.g. a formula or a value for the phrase
    const array PHRASE_DEFAULT_CODE_IDS = [
        self::WORD,
        self::TRIPLE,
        self::WORD_DEFAULT_DETAIL,
        self::TRIPLE_DEFAULT_DETAIL,
        self::WORD_DEFAULT_RANGE,
        self::TRIPLE_DEFAULT_RANGE,
        self::WORD_DEFAULT_DETAIL_RANGE,
        self::TRIPLE_DEFAULT_DETAIL_RANGE,
    ];

    // default view for a phrase and the views that show a word or a triple the same way
    // e.g. the table of the reasons of global warming, which is the triple "global warming reason"
    // and the table editor, which the navbar opens with the phrase id of the table
    const array PHRASE_MASKS_CODE_IDS = [
        self::PHRASE,
        self::TERM,
        self::TABLE,
        self::CALCULATOR,
        self::SIMPLE_CALCULATOR,
        self::COMPARISON_TABLE,
        ...views::EDITOR_MASKS_CODE_IDS,
    ];

    // the editors of a phrase view, which change the database with their save e.g. the calculator editor
    const array EDITOR_MASKS_CODE_IDS = [
        self::TABLE_EDITOR,
        self::CALCULATOR_EDITOR,
        self::FORMULA_EDITOR,
        self::SIMPLE_CALCULATOR_EDITOR,
    ];

    // the code ids of the editors, which are no test views, so TEST_VIEW_IDS does not have them
    const array EDITOR_CODE_IDS = [
        self::TABLE_EDITOR_ID => self::TABLE_EDITOR,
        self::CALCULATOR_EDITOR_ID => self::CALCULATOR_EDITOR,
        self::FORMULA_EDITOR_ID => self::FORMULA_EDITOR,
        self::SIMPLE_CALCULATOR_EDITOR_ID => self::SIMPLE_CALCULATOR_EDITOR,
    ];

    // system masks that have a source as the main object
    const array SOURCE_MASKS_CODE_IDS = [
        self::SOURCE_ADD,
        self::SOURCE_EDIT,
        self::SOURCE_DEL,
        self::SOURCE,
        self::SOURCE_DEFAULT_DETAIL,
        self::SOURCE_DEFAULT_RANGE,
        self::SOURCE_DEFAULT_DETAIL_RANGE,
        self::LIST_SOURCES,
    ];

    // system masks that have a reference as the main object
    const array REF_MASKS_CODE_IDS = [
        self::REF_ADD,
        self::REF_EDIT,
        self::REF_DEL,
        self::REF,
        self::REF_DEFAULT_DETAIL,
        self::REF_DEFAULT_RANGE,
        self::REF_DEFAULT_DETAIL_RANGE,
        self::LIST_REFS,
    ];

    // system masks that have a group as the main object
    const array GROUP_MASKS_CODE_IDS = [
        self::GROUP_ADD,
        self::GROUP_EDIT,
        self::GROUP_DEL,
    ];

    // system masks that have a value as the main object
    const array VALUE_MASKS_CODE_IDS = [
        self::VALUE_ADD_DETAIL,
        self::VALUE_EDIT,
        self::VALUE_DEL,
        self::VALUE_DETAIL,
        self::VALUE,
        self::VALUE_DEFAULT_DETAIL,
        self::VALUE_DEFAULT_RANGE,
        self::VALUE_DEFAULT_DETAIL_RANGE,
        self::VALUE_ADD_NO_JS,
        self::VALUE_ADD,
        self::VALUE_OVERWRITE,
    ];

    // system masks that have a formula as the main object
    const array FORMULA_MASKS_CODE_IDS = [
        self::FORMULA_ADD,
        self::FORMULA_EDIT,
        self::FORMULA_DEL,
        self::FORMULA_TEST,
        self::FORMULA,
        self::FORMULA_DEFAULT_DETAIL,
        self::FORMULA_DEFAULT_RANGE,
        self::FORMULA_DEFAULT_DETAIL_RANGE,
        self::LIST_FORMULAS,
    ];

    // system masks that have a result as the main object
    const array RESULT_MASKS_CODE_IDS = [
        self::RESULT_ADD,
        self::RESULT_EDIT,
        self::RESULT_DEL,
        self::RESULT_EXPLAIN,
        self::RESULT,
        self::RESULT_DEFAULT_DETAIL,
        self::RESULT_DEFAULT_RANGE,
        self::RESULT_DEFAULT_DETAIL_RANGE,
        self::RESULT_OVERWRITE,
    ];

    // system masks whose main object is selected by a group id, which a url names in its short
    // form (see shared/group_id_url.php); the id of every other mask is left as it is, so that
    // a short name like "A-" is never read as a group id
    const array GROUP_ID_MASKS_CODE_IDS = [
        ...views::VALUE_MASKS_CODE_IDS,
        ...views::GROUP_MASKS_CODE_IDS,
        ...views::RESULT_MASKS_CODE_IDS,
    ];

    // system masks that have a view as the main object
    const array VIEW_MASKS_CODE_IDS = [
        self::VIEW_ADD,
        self::VIEW_EDIT,
        self::VIEW_DEL,
        self::VIEW,
        self::LIST_VIEWS,
    ];

    // system masks that have a component as the main object
    const array COMPONENT_MASKS_CODE_IDS = [
        self::COMPONENT_ADD,
        self::COMPONENT_EDIT,
        self::COMPONENT_DEL,
        self::COMPONENT,
        self::LIST_COMPONENTS,
    ];

    // system masks that have a term to view link as the main object
    const array VIEW_LINK_MASKS_CODE_IDS = [
        self::VIEW_LINK_ADD,
        self::VIEW_LINK_EDIT,
        self::VIEW_LINK_DEL,
        self::TERM_VIEW_DEFAULT,
    ];

    // system masks that have a component to view link as the main object
    const array COMPONENT_LINK_MASKS_CODE_IDS = [
        self::COMPONENT_LINK_ADD,
        self::COMPONENT_LINK_EDIT,
        self::COMPONENT_LINK_DEL,
        self::COMPONENT_LINK_DEFAULT,
    ];

    // system masks that have a phrase to formula link as the main object
    const array FORMULA_LINK_MASKS_CODE_IDS = [
        self::FORMULA_LINK_ADD,
        self::FORMULA_LINK_EDIT,
        self::FORMULA_LINK_DEL,
        self::FORMULA_LINK_DEFAULT,
    ];

    // system masks that have a view to view link as the main object
    const array VIEW_RELATION_MASKS_CODE_IDS = [
        self::VIEW_RELATION_ADD,
        self::VIEW_RELATION_EDIT,
        self::VIEW_RELATION_DEL,
        self::VIEW_RELATION_DEFAULT,
    ];

    // system masks that have a language as the main object
    const array LANGUAGE_MASKS_CODE_IDS = [
        self::LANGUAGE_ADD,
        self::LANGUAGE_EDIT,
        self::LANGUAGE_DEL,
        self::LANGUAGE,
        self::LANGUAGE_SELECT,
        self::PHRASE_TRANSLATIONS,
        self::LANGUAGE_FORMS,
        self::TRANSLATIONS_MISSING,
        self::LIST_LANGUAGES,
    ];

    // system masks that have a system batch job as the main object
    const array JOB_MASKS_CODE_IDS = [
        self::JOB_ASYNC,
        self::JOB_CONTROL,
        self::JOB_CHECK,
    ];

    // system masks that are used for all objects to confirm a change
    // sandbox is included because the user sandbox can be confirmed
    const array CONFIRM_MASKS_CODE_IDS = [
        self::CONFIRM_ADD,
        self::CONFIRM_EDIT,
        self::CONFIRM_DEL,
        self::CONFIRM_VIEW,
        self::SANDBOX,
        self::UNDO,
    ];

    // general and static system views
    // test-only, because an id can differ between the pods
    const array STATIC_VIEW_IDS = [
        self::ABOUT_ID,
        self::SETUP_ID,
    ];

    // system log views
    const array SYSTEM_LOG_VIEW_CODE_IDS = [
        self::ERROR_LOG,
        self::ERROR_UPDATE,
        self::SYSTEM_LOG,
        self::SYS_LOG_DETAIL,
    ];

    // change log views, which show the changes of the requesting user or of any user
    const array CHANGE_LOG_VIEW_CODE_IDS = [
        self::CHANGE_LOG_USER,
        self::CHANGE_LOG_RECENT,
        self::OBJECT_HISTORY,
        self::CHANGE_DETAIL,
    ];

    // system views that are using a phrase list as a context e.g. that use the phrases as preselection for search
    const array CONTEXT_VIEW_CODE_IDS = [
        self::WORD_FIND,
        self::SEARCH_FULL,
        self::PASTE_TABLE,
        self::IMPORT,
        self::EXPORT,
        self::EXPORT_JSON,
        self::EXPORT_XML,
        self::EXPORT_CSV,
        self::EXPORT_ODS,
        self::GRAPH,
        self::SIMPLE,
        self::IMPORT_PREVIEW,
        self::IMPORT_RESULT,
        self::IMPORT_URL,
        self::IMPORT_WIKIDATA,
        self::EXPORT_SELECTIONS,
        self::EXPORT_OBJECT,
        self::EXPORT_READY,
        self::VALUE_FIND,
        self::REF_FIND,
    ];

    // views that the user can change and are not used for a system process that use a single phrase as stating point
    const array CHANGEABLE_PHRASE_VIEW_CODE_IDS = [
        self::RANKING,
        self::SCIENCE,
        self::HISTORIC,
        self::BIOLOGICAL,
        self::EDUCATION,
        self::TOURISTIC,
        self::MATH_CONST,
        self::GLOBAL_PROBLEM,
    ];

    // system forms for interactive and complex object selection
    // test-only, because an id can differ between the pods
    const array SEARCH_MASKS_IDS = [
        self::WORD_FIND_ID,
        self::SEARCH_FULL_ID,
        self::LANGUAGE_SELECT_ID,
        self::VALUE_FIND_ID,
        self::REF_FIND_ID,
        self::FIND_DUPLICATES_ID,
    ];

    // system forms to im- and export a data selection
    // test-only, because an id can differ between the pods
    const array IM_EXPORT_MASKS_IDS = [
        self::PASTE_TABLE_ID,
        self::IMPORT_ID,
        self::EXPORT_ID,
        self::EXPORT_JSON_ID,
        self::EXPORT_XML_ID,
        self::EXPORT_CSV_ID,
        self::EXPORT_ODS_ID,
        self::IMPORT_PREVIEW_ID,
        self::IMPORT_RESULT_ID,
        self::IMPORT_URL_ID,
        self::IMPORT_WIKIDATA_ID,
        self::EXPORT_SELECTIONS_ID,
        self::EXPORT_OBJECT_ID,
        self::EXPORT_READY_ID,
    ];

    // the export format by the code id of the export views with a fixed format; the view EXPORT has a format selector
    // and the ods view none, because nothing exports ods yet (docs/llm/pending_prio_2.md)
    const array EXPORT_FORMATS = [
        self::EXPORT_JSON => url_var::EXPORT_FORMAT_JSON,
        self::EXPORT_XML => url_var::EXPORT_FORMAT_XML,
        self::EXPORT_CSV => url_var::EXPORT_FORMAT_CSV,
    ];

    // system masks that only used to display a sandbox object
    // test-only, because an id can differ between the pods
    // TODO Prio 1 review SETUP_ID seems to be not correct
    const array SHOW_MASKS_IDS = [
        self::START_ID,
        self::ABOUT_ID,
        self::SETUP_ID,
        self::ERROR_LOG_ID,
        self::VALUE_DETAIL_ID,
        self::RESULT_EXPLAIN_ID,
        self::SANDBOX_ID,
        self::USER_ID,
        self::ADMIN_MAIN_ID,
        self::VERBS_ID,
        self::COMPLETE_ID,
        self::BASE_UNITS_ID,
        self::WORD_ID,
        self::VERB_ID,
        self::TRIPLE_ID,
        self::SOURCE_ID,
        self::REF_ID,
        self::LANGUAGE_ID,
        self::VALUE_DEFAULT_ID,
        self::FORMULA_ID,
        self::RESULT_ID,
        self::WORD_DEFAULT_DETAIL_ID,
        self::VERB_DEFAULT_DETAIL_ID,
        self::TRIPLE_DEFAULT_DETAIL_ID,
        self::SOURCE_DEFAULT_DETAIL_ID,
        self::REF_DEFAULT_DETAIL_ID,
        self::VALUE_DEFAULT_DETAIL_ID,
        self::FORMULA_DEFAULT_DETAIL_ID,
        self::RESULT_DEFAULT_DETAIL_ID,
        self::WORD_DEFAULT_RANGE_ID,
        self::VERB_DEFAULT_RANGE_ID,
        self::TRIPLE_DEFAULT_RANGE_ID,
        self::SOURCE_DEFAULT_RANGE_ID,
        self::REF_DEFAULT_RANGE_ID,
        self::VALUE_DEFAULT_RANGE_ID,
        self::FORMULA_DEFAULT_RANGE_ID,
        self::RESULT_DEFAULT_RANGE_ID,
        self::WORD_DEFAULT_DETAIL_RANGE_ID,
        self::VERB_DEFAULT_DETAIL_RANGE_ID,
        self::TRIPLE_DEFAULT_DETAIL_RANGE_ID,
        self::SOURCE_DEFAULT_DETAIL_RANGE_ID,
        self::REF_DEFAULT_DETAIL_RANGE_ID,
        self::VALUE_DEFAULT_DETAIL_RANGE_ID,
        self::FORMULA_DEFAULT_DETAIL_RANGE_ID,
        self::RESULT_DEFAULT_DETAIL_RANGE_ID,
        self::RANKING_ID,
        self::SCIENCE_ID,
        self::HISTORIC_ID,
        self::BIOLOGICAL_ID,
        self::EDUCATION_ID,
        self::TOURISTIC_ID,
        self::GRAPH_ID,
        self::SIMPLE_ID,
        self::MATH_CONST_ID,
        self::SYSTEM_LOG_ID,
        self::GLOBAL_PROBLEM_ID,
        self::PHRASE_ID,
        self::TERM_ID,
        self::WORD_RELATED_ID,
        self::PHRASE_VALUES_ID,
        self::TABLE_ID,
        self::CALCULATOR_ID,
        self::SIMPLE_CALCULATOR_ID,
        self::COMPARISON_TABLE_ID,
        self::CURRENCY_ID,
        self::VIEW_DEFAULT_ID,
        self::COMPONENT_DEFAULT_ID,
        self::FORMULA_LINK_DEFAULT_ID,
        self::TERM_VIEW_DEFAULT_ID,
        self::COMPONENT_LINK_DEFAULT_ID,
        self::VIEW_RELATION_DEFAULT_ID,
        self::USER_CONFIG_ID,
        self::SYSTEM_CONFIG_ID,
        self::ADMIN_CONFIG_ID,
        self::USER_QUARANTINE_ID,
        self::ALL_QUARANTINE_ID,
        self::USER_JOBS_ID,
        self::ALL_JOBS_ID,
        self::PHRASE_TRANSLATIONS_ID,
        self::LANGUAGE_FORMS_ID,
        self::TRANSLATIONS_MISSING_ID,
        self::LIST_LANGUAGES_ID,
        self::SYS_LOG_DETAIL_ID,
        self::CHANGE_LOG_USER_ID,
        self::CHANGE_LOG_RECENT_ID,
        self::OBJECT_HISTORY_ID,
        self::CHANGE_DETAIL_ID,
        self::IMPORT_PREVIEW_ID,
        self::IMPORT_RESULT_ID,
        self::IMPORT_URL_ID,
        self::IMPORT_WIKIDATA_ID,
        self::EXPORT_SELECTIONS_ID,
        self::EXPORT_OBJECT_ID,
        self::EXPORT_READY_ID,
        self::JOB_DETAIL_ID,
        self::CALC_STATUS_ID,
        // shown and not searched, because the admin mask uses the user as main object
        self::FIND_DUPLICATES_ID,
        self::LIST_WORDS_ID,
        self::LIST_TRIPLES_ID,
        self::LIST_SOURCES_ID,
        self::LIST_REFS_ID,
        self::LIST_FORMULAS_ID,
        self::LIST_VIEWS_ID,
        self::LIST_COMPONENTS_ID,
    ];

    // system masks that add a sandbox object
    const array ADD_MASKS_CODE_IDS = [
        self::WORD_ADD_DETAIL,
        self::VERB_ADD,
        self::TRIPLE_ADD_DETAIL,
        self::SOURCE_ADD,
        self::REF_ADD,
        self::VALUE_ADD_DETAIL,
        self::GROUP_ADD,
        self::FORMULA_ADD,
        self::RESULT_ADD,
        self::VIEW_ADD,
        self::COMPONENT_ADD,
        self::VIEW_LINK_ADD,
        self::COMPONENT_LINK_ADD,
        self::FORMULA_LINK_ADD,
        self::VIEW_RELATION_ADD,
        self::USER_ADMIN_ADD,
        self::LANGUAGE_ADD,
        self::CONFIRM_ADD,
        self::VALUE_ADD_NO_JS,
        self::WORD_ADD,
        self::TRIPLE_ADD,
        self::VALUE_ADD,
    ];

    // system masks that change a sandbox object
    const array EDIT_MASKS_CODE_IDS = [
        self::WORD_EDIT,
        self::VERB_EDIT,
        self::TRIPLE_EDIT,
        self::SOURCE_EDIT,
        self::REF_EDIT,
        self::VALUE_EDIT,
        self::GROUP_EDIT,
        self::FORMULA_EDIT,
        self::RESULT_EDIT,
        self::VIEW_EDIT,
        self::COMPONENT_EDIT,
        self::VIEW_LINK_EDIT,
        self::COMPONENT_LINK_EDIT,
        self::FORMULA_LINK_EDIT,
        self::VIEW_RELATION_EDIT,
        self::USER_ADMIN_EDIT,
        self::LANGUAGE_EDIT,
        self::CONFIRM_EDIT,
        self::CONFIRM_VIEW,
        self::ERROR_UPDATE,
        self::VALUE_OVERWRITE,
        self::RESULT_OVERWRITE,
    ];

    // system masks that delete a sandbox object
    const array DEL_MASKS_CODE_IDS = [
        self::WORD_DEL,
        self::VERB_DEL,
        self::TRIPLE_DEL,
        self::SOURCE_DEL,
        self::REF_DEL,
        self::VALUE_DEL,
        self::GROUP_DEL,
        self::FORMULA_DEL,
        self::RESULT_DEL,
        self::VIEW_DEL,
        self::COMPONENT_DEL,
        self::VIEW_LINK_DEL,
        self::COMPONENT_LINK_DEL,
        self::FORMULA_LINK_DEL,
        self::VIEW_RELATION_DEL,
        self::USER_ADMIN_DEL,
        self::LANGUAGE_DEL,
        self::CONFIRM_DEL,
    ];

    // system masks that add, change or delete data incl. the confirm steps
    // used to block a user without login from any data change (see https://wiki.php.net/rfc/spread_operator_for_array )
    const array CHANGE_MASKS_CODE_IDS = [
        ...views::ADD_MASKS_CODE_IDS,
        ...views::EDIT_MASKS_CODE_IDS,
        ...views::DEL_MASKS_CODE_IDS,
    ];

    // system masks that should not have the standard zukunft header
    const array NO_NAVBAR_CODE_IDS = [
        self::SIGNUP,
        self::LOGIN,
    ];

    // system masks that are used to modify other system masks
    // test-only, because an id can differ between the pods
    const array SUB_MASKS_IDS = [
        self::WORD_LOG_ID,
    ];

    // system masks that change or delete a sandbox object (see https://wiki.php.net/rfc/spread_operator_for_array )
    const array EDIT_DEL_MASKS_CODE_IDS = [
        ...views::EDIT_MASKS_CODE_IDS,
        ...views::DEL_MASKS_CODE_IDS,
    ];

    // system masks that change data and are therefore blocked for a user without login
    // if this pod does not permit the changes of an ip user (see /http/view.php);
    // beside the add, edit and del masks also the process masks that change data,
    // but never the login, signup and export masks that an ip user must be able to use
    const array IP_BLOCKED_MASKS_CODE_IDS = [
        ...views::CHANGE_MASKS_CODE_IDS,
        ...views::EDITOR_MASKS_CODE_IDS,
        self::FORMULA_TEST,
        self::UNDO,
        self::PASTE_TABLE,
        self::IMPORT,
        self::JOB_ASYNC,
        self::JOB_CONTROL,
        self::JOB_CHECK,
        self::IMPORT_URL,
        self::IMPORT_WIKIDATA,
    ];

    // system masks that are used to modify other system masks
    const array PROCESS_STEP_MASKS_CODE_IDS = [
        self::SIGNUP,
        self::LOGIN,
        self::LOGIN_ACTIVATE,
        self::LOGIN_RESET,
        self::LOGOUT,
        self::SETUP,
        self::UNDO,
        self::PASTE_TABLE,
        self::IMPORT,
        self::EXPORT,
        self::EXPORT_JSON,
        self::EXPORT_XML,
        self::EXPORT_CSV,
        self::EXPORT_ODS,
        self::JOB_ASYNC,
        self::JOB_CONTROL,
        self::JOB_CHECK,
        self::FORMULA_TEST,
    ];

    // process masks whose plain view page (the form before any process step is started) may still be
    // read from and written to the html page cache; the per-session anti-csrf token is stripped and
    // restored per request by db_cache_page and the submit is a POST action that is never cached, so
    // only the static login / signup form is served from the cache (see frontend->url_cache_key)
    const array PAGE_CACHE_ALLOWED_MASKS_CODE_IDS = [
        self::LOGIN,
        self::SIGNUP,
    ];

    // views that show the live state of the pod, which a cached page would show as it has been at the
    // time of the caching, so they are never read from or written to the html page cache
    const array LIVE_MASKS_CODE_IDS = [
        self::ADMIN_MAIN,
    ];

    // system masks that trigger an action via GET (no form submission required)
    const array GET_ACTION_CODE_IDS = [
        self::LOGOUT,
        self::ERROR_UPDATE,
    ];

    // the views that select the user to show or change by url_var::USER_TO_EDIT and not by url_var::ID,
    // because url_var::USER is always the logged-in user (see url_var::id_var); the other views of a
    // user (e.g. the config, the jobs or the own changes) show the logged-in user and select no user
    const array USER_TO_EDIT_MASKS_CODE_IDS = [
        self::USER,
        self::USER_ADMIN_ADD,
        self::USER_ADMIN_EDIT,
        self::USER_ADMIN_DEL,
        // the user who sets the password with the activation link of the signup or reset mail
        self::LOGIN_ACTIVATE,
    ];

    // list of views where the id or the code is used for system testing,
    // as a map from the id to the code id for code_id_to_id and id_to_code_id;
    // test-only, because an id can differ between the pods (see url_var::view_code_id for the code id on this pod)
    const array TEST_VIEW_IDS = [
        self::START_ID => self::START_CODE,
        self::WORD_ADD_DETAIL_ID => self::WORD_ADD_DETAIL,
        self::WORD_EDIT_ID => self::WORD_EDIT,
        self::WORD_DEL_ID => self::WORD_DEL,
        self::WORD_LOG_ID => self::WORD_LOG,
        self::VERB_ADD_ID => self::VERB_ADD,
        self::VERB_EDIT_ID => self::VERB_EDIT,
        self::VERB_DEL_ID => self::VERB_DEL,
        self::TRIPLE_ADD_DETAIL_ID => self::TRIPLE_ADD_DETAIL,
        self::TRIPLE_EDIT_ID => self::TRIPLE_EDIT,
        self::TRIPLE_DEL_ID => self::TRIPLE_DEL,
        self::SOURCE_ADD_ID => self::SOURCE_ADD,
        self::SOURCE_EDIT_ID => self::SOURCE_EDIT,
        self::SOURCE_DEL_ID => self::SOURCE_DEL,
        self::REF_ADD_ID => self::REF_ADD,
        self::REF_EDIT_ID => self::REF_EDIT,
        self::REF_DEL_ID => self::REF_DEL,
        self::VALUE_ADD_DETAIL_ID => self::VALUE_ADD_DETAIL,
        self::VALUE_EDIT_ID => self::VALUE_EDIT,
        self::VALUE_DEL_ID => self::VALUE_DEL,
        self::GROUP_ADD_ID => self::GROUP_ADD,
        self::GROUP_EDIT_ID => self::GROUP_EDIT,
        self::GROUP_DEL_ID => self::GROUP_DEL,
        self::FORMULA_ADD_ID => self::FORMULA_ADD,
        self::FORMULA_EDIT_ID => self::FORMULA_EDIT,
        self::FORMULA_DEL_ID => self::FORMULA_DEL,
        self::RESULT_ADD_ID => self::RESULT_ADD,
        self::RESULT_EDIT_ID => self::RESULT_EDIT,
        self::RESULT_DEL_ID => self::RESULT_DEL,
        self::VIEW_ADD_ID => self::VIEW_ADD,
        self::VIEW_EDIT_ID => self::VIEW_EDIT,
        self::VIEW_DEL_ID => self::VIEW_DEL,
        self::COMPONENT_ADD_ID => self::COMPONENT_ADD,
        self::COMPONENT_EDIT_ID => self::COMPONENT_EDIT,
        self::COMPONENT_DEL_ID => self::COMPONENT_DEL,
        self::VIEW_LINK_ADD_ID => self::VIEW_LINK_ADD,
        self::VIEW_LINK_EDIT_ID => self::VIEW_LINK_EDIT,
        self::VIEW_LINK_DEL_ID => self::VIEW_LINK_DEL,
        self::COMPONENT_LINK_ADD_ID => self::COMPONENT_LINK_ADD,
        self::COMPONENT_LINK_EDIT_ID => self::COMPONENT_LINK_EDIT,
        self::COMPONENT_LINK_DEL_ID => self::COMPONENT_LINK_DEL,
        self::FORMULA_LINK_ADD_ID => self::FORMULA_LINK_ADD,
        self::FORMULA_LINK_EDIT_ID => self::FORMULA_LINK_EDIT,
        self::FORMULA_LINK_DEL_ID => self::FORMULA_LINK_DEL,
        self::VIEW_RELATION_ADD_ID => self::VIEW_RELATION_ADD,
        self::VIEW_RELATION_EDIT_ID => self::VIEW_RELATION_EDIT,
        self::VIEW_RELATION_DEL_ID => self::VIEW_RELATION_DEL,
        self::USER_ADMIN_ADD_ID => self::USER_ADMIN_ADD,
        self::USER_ADMIN_EDIT_ID => self::USER_ADMIN_EDIT,
        self::USER_ADMIN_DEL_ID => self::USER_ADMIN_DEL,
        self::LANGUAGE_ADD_ID => self::LANGUAGE_ADD,
        self::LANGUAGE_EDIT_ID => self::LANGUAGE_EDIT,
        self::LANGUAGE_DEL_ID => self::LANGUAGE_DEL,
        self::CONFIRM_ADD_ID => self::CONFIRM_ADD,
        self::CONFIRM_EDIT_ID => self::CONFIRM_EDIT,
        self::CONFIRM_DEL_ID => self::CONFIRM_DEL,
        self::CONFIRM_VIEWS_ID => self::CONFIRM_VIEW,
        self::ABOUT_ID => self::ABOUT,
        self::SETUP_ID => self::SETUP,
        self::SIGNUP_ID => self::SIGNUP,
        self::LOGIN_ID => self::LOGIN,
        self::LOGIN_ACTIVATE_ID => self::LOGIN_ACTIVATE,
        self::LOGIN_RESET_ID => self::LOGIN_RESET,
        self::LOGOUT_ID => self::LOGOUT,
        self::ERROR_LOG_ID => self::ERROR_LOG,
        self::ERROR_UPDATE_ID => self::ERROR_UPDATE,
        self::WORD_FIND_ID => self::WORD_FIND,
        self::SEARCH_FULL_ID => self::SEARCH_FULL,
        self::VALUE_DETAIL_ID => self::VALUE_DETAIL,
        self::RESULT_EXPLAIN_ID => self::RESULT_EXPLAIN,
        self::FORMULA_TEST_ID => self::FORMULA_TEST,
        self::SANDBOX_ID => self::SANDBOX,
        self::UNDO_ID => self::UNDO,
        self::USER_ID => self::USER,
        self::PASTE_TABLE_ID => self::PASTE_TABLE,
        self::IMPORT_ID => self::IMPORT,
        self::EXPORT_ID => self::EXPORT,
        self::EXPORT_JSON_ID => self::EXPORT_JSON,
        self::EXPORT_XML_ID => self::EXPORT_XML,
        self::EXPORT_CSV_ID => self::EXPORT_CSV,
        self::EXPORT_ODS_ID => self::EXPORT_ODS,
        self::JOB_ASYNC_ID => self::JOB_ASYNC,
        self::JOB_CONTROL_ID => self::JOB_CONTROL,
        self::JOB_CHECK_ID => self::JOB_CHECK,
        self::ADMIN_MAIN_ID => self::ADMIN_MAIN,
        self::VERBS_ID => self::VERBS,
        self::COMPLETE_ID => self::COMPLETE,
        self::VALUE_ADD_NO_JS_ID => self::VALUE_ADD_NO_JS,
        self::WORD_ADD_ID => self::WORD_ADD,
        self::TRIPLE_ADD_ID => self::TRIPLE_ADD,
        self::VALUE_ADD_ID => self::VALUE_ADD,
        self::VALUE_OVERWRITE_ID => self::VALUE_OVERWRITE,
        self::RESULT_OVERWRITE_ID => self::RESULT_OVERWRITE,
        self::USER_CONFIG_ID => self::USER_CONFIG,
        self::SYSTEM_CONFIG_ID => self::SYSTEM_CONFIG,
        self::ADMIN_CONFIG_ID => self::ADMIN_CONFIG,
        self::USER_QUARANTINE_ID => self::USER_QUARANTINE,
        self::ALL_QUARANTINE_ID => self::ALL_QUARANTINE,
        self::USER_JOBS_ID => self::USER_JOBS,
        self::ALL_JOBS_ID => self::ALL_JOBS,
        self::PHRASE_TRANSLATIONS_ID => self::PHRASE_TRANSLATIONS,
        self::LANGUAGE_FORMS_ID => self::LANGUAGE_FORMS,
        self::TRANSLATIONS_MISSING_ID => self::TRANSLATIONS_MISSING,
        self::LIST_LANGUAGES_ID => self::LIST_LANGUAGES,
        self::SYS_LOG_DETAIL_ID => self::SYS_LOG_DETAIL,
        self::CHANGE_LOG_USER_ID => self::CHANGE_LOG_USER,
        self::CHANGE_LOG_RECENT_ID => self::CHANGE_LOG_RECENT,
        self::OBJECT_HISTORY_ID => self::OBJECT_HISTORY,
        self::CHANGE_DETAIL_ID => self::CHANGE_DETAIL,
        self::IMPORT_PREVIEW_ID => self::IMPORT_PREVIEW,
        self::IMPORT_RESULT_ID => self::IMPORT_RESULT,
        self::IMPORT_URL_ID => self::IMPORT_URL,
        self::IMPORT_WIKIDATA_ID => self::IMPORT_WIKIDATA,
        self::EXPORT_SELECTIONS_ID => self::EXPORT_SELECTIONS,
        self::EXPORT_OBJECT_ID => self::EXPORT_OBJECT,
        self::EXPORT_READY_ID => self::EXPORT_READY,
        self::JOB_DETAIL_ID => self::JOB_DETAIL,
        self::CALC_STATUS_ID => self::CALC_STATUS,
        self::VALUE_FIND_ID => self::VALUE_FIND,
        self::REF_FIND_ID => self::REF_FIND,
        self::FIND_DUPLICATES_ID => self::FIND_DUPLICATES,
        self::LIST_WORDS_ID => self::LIST_WORDS,
        self::LIST_TRIPLES_ID => self::LIST_TRIPLES,
        self::LIST_SOURCES_ID => self::LIST_SOURCES,
        self::LIST_REFS_ID => self::LIST_REFS,
        self::LIST_FORMULAS_ID => self::LIST_FORMULAS,
        self::LIST_VIEWS_ID => self::LIST_VIEWS,
        self::LIST_COMPONENTS_ID => self::LIST_COMPONENTS,
        self::BASE_UNITS_ID => self::BASE_UNITS,
        self::WORD_ID => self::WORD,
        self::VERB_ID => self::VERB,
        self::TRIPLE_ID => self::TRIPLE,
        self::SOURCE_ID => self::SOURCE,
        self::REF_ID => self::REF,
        self::LANGUAGE_ID => self::LANGUAGE,
        self::VALUE_DEFAULT_ID => self::VALUE,
        self::FORMULA_ID => self::FORMULA,
        self::RESULT_ID => self::RESULT,
        self::WORD_DEFAULT_DETAIL_ID => self::WORD_DEFAULT_DETAIL,
        self::VERB_DEFAULT_DETAIL_ID => self::VERB_DEFAULT_DETAIL,
        self::TRIPLE_DEFAULT_DETAIL_ID => self::TRIPLE_DEFAULT_DETAIL,
        self::SOURCE_DEFAULT_DETAIL_ID => self::SOURCE_DEFAULT_DETAIL,
        self::REF_DEFAULT_DETAIL_ID => self::REF_DEFAULT_DETAIL,
        self::VALUE_DEFAULT_DETAIL_ID => self::VALUE_DEFAULT_DETAIL,
        self::FORMULA_DEFAULT_DETAIL_ID => self::FORMULA_DEFAULT_DETAIL,
        self::RESULT_DEFAULT_DETAIL_ID => self::RESULT_DEFAULT_DETAIL,
        self::WORD_DEFAULT_RANGE_ID => self::WORD_DEFAULT_RANGE,
        self::VERB_DEFAULT_RANGE_ID => self::VERB_DEFAULT_RANGE,
        self::TRIPLE_DEFAULT_RANGE_ID => self::TRIPLE_DEFAULT_RANGE,
        self::SOURCE_DEFAULT_RANGE_ID => self::SOURCE_DEFAULT_RANGE,
        self::REF_DEFAULT_RANGE_ID => self::REF_DEFAULT_RANGE,
        self::VALUE_DEFAULT_RANGE_ID => self::VALUE_DEFAULT_RANGE,
        self::FORMULA_DEFAULT_RANGE_ID => self::FORMULA_DEFAULT_RANGE,
        self::RESULT_DEFAULT_RANGE_ID => self::RESULT_DEFAULT_RANGE,
        self::WORD_DEFAULT_DETAIL_RANGE_ID => self::WORD_DEFAULT_DETAIL_RANGE,
        self::VERB_DEFAULT_DETAIL_RANGE_ID => self::VERB_DEFAULT_DETAIL_RANGE,
        self::TRIPLE_DEFAULT_DETAIL_RANGE_ID => self::TRIPLE_DEFAULT_DETAIL_RANGE,
        self::SOURCE_DEFAULT_DETAIL_RANGE_ID => self::SOURCE_DEFAULT_DETAIL_RANGE,
        self::REF_DEFAULT_DETAIL_RANGE_ID => self::REF_DEFAULT_DETAIL_RANGE,
        self::VALUE_DEFAULT_DETAIL_RANGE_ID => self::VALUE_DEFAULT_DETAIL_RANGE,
        self::FORMULA_DEFAULT_DETAIL_RANGE_ID => self::FORMULA_DEFAULT_DETAIL_RANGE,
        self::RESULT_DEFAULT_DETAIL_RANGE_ID => self::RESULT_DEFAULT_DETAIL_RANGE,
        self::RANKING_ID => self::RANKING,
        self::SCIENCE_ID => self::SCIENCE,
        self::HISTORIC_ID => self::HISTORIC,
        self::BIOLOGICAL_ID => self::BIOLOGICAL,
        self::EDUCATION_ID => self::EDUCATION,
        self::TOURISTIC_ID => self::TOURISTIC,
        self::GRAPH_ID => self::GRAPH,
        self::SIMPLE_ID => self::SIMPLE,
        self::MATH_CONST_ID => self::MATH_CONST,
        self::GLOBAL_PROBLEM_ID => self::GLOBAL_PROBLEM,
        self::SYSTEM_LOG_ID => self::SYSTEM_LOG,
        self::LANGUAGE_SELECT_ID => self::LANGUAGE_SELECT,
        self::PHRASE_ID => self::PHRASE,
        self::TERM_ID => self::TERM,
        self::WORD_RELATED_ID => self::WORD_RELATED,
        self::PHRASE_VALUES_ID => self::PHRASE_VALUES,
        self::TABLE_ID => self::TABLE,
        self::CALCULATOR_ID => self::CALCULATOR,
        self::SIMPLE_CALCULATOR_ID => self::SIMPLE_CALCULATOR,
        self::COMPARISON_TABLE_ID => self::COMPARISON_TABLE,
        self::CURRENCY_ID => self::CURRENCY,
        self::VIEW_DEFAULT_ID => self::VIEW,
        self::COMPONENT_DEFAULT_ID => self::COMPONENT,
        self::FORMULA_LINK_DEFAULT_ID => self::FORMULA_LINK_DEFAULT,
        self::TERM_VIEW_DEFAULT_ID => self::TERM_VIEW_DEFAULT,
        self::COMPONENT_LINK_DEFAULT_ID => self::COMPONENT_LINK_DEFAULT,
        self::VIEW_RELATION_DEFAULT_ID => self::VIEW_RELATION_DEFAULT,
    ];

    const array SYSTEM_VIEWS = [
        self::START_CODE,
        self::WORD_ADD_DETAIL,
        self::WORD_ADD,
        self::TRIPLE_ADD,
        self::WORD_EDIT,
        self::WORD_DEL,
        self::WORD_LOG,
        self::VERB_ADD,
        self::VERB_EDIT,
        self::VERB_DEL,
        self::TRIPLE_ADD_DETAIL,
        self::TRIPLE_EDIT,
        self::TRIPLE_DEL,
        self::SOURCE_ADD,
        self::SOURCE_EDIT,
        self::SOURCE_DEL,
        self::REF_ADD,
        self::REF_EDIT,
        self::REF_DEL,
        self::VALUE_ADD_DETAIL,
        self::VALUE_ADD_NO_JS,
        self::VALUE_ADD,
        self::VALUE_EDIT,
        self::VALUE_OVERWRITE,
        self::VALUE_DEL,
        self::GROUP_ADD,
        self::GROUP_EDIT,
        self::GROUP_DEL,
        self::FORMULA_ADD,
        self::FORMULA_EDIT,
        self::FORMULA_DEL,
        self::RESULT_ADD,
        self::RESULT_EDIT,
        self::RESULT_OVERWRITE,
        self::RESULT_DEL,
        self::VIEW_ADD,
        self::VIEW_EDIT,
        self::VIEW_DEL,
        self::COMPONENT_ADD,
        self::COMPONENT_EDIT,
        self::COMPONENT_DEL,
        self::VIEW_LINK_ADD,
        self::VIEW_LINK_EDIT,
        self::VIEW_LINK_DEL,
        self::COMPONENT_LINK_ADD,
        self::COMPONENT_LINK_EDIT,
        self::COMPONENT_LINK_DEL,
        self::FORMULA_LINK_ADD,
        self::FORMULA_LINK_EDIT,
        self::FORMULA_LINK_DEL,
        self::VIEW_RELATION_ADD,
        self::VIEW_RELATION_EDIT,
        self::VIEW_RELATION_DEL,
        self::USER_ADMIN_ADD,
        self::USER_ADMIN_EDIT,
        self::USER_ADMIN_DEL,
        self::LANGUAGE_ADD,
        self::LANGUAGE_EDIT,
        self::LANGUAGE_DEL,
        self::CONFIRM_ADD,
        self::CONFIRM_EDIT,
        self::CONFIRM_DEL,
        self::CONFIRM_VIEW,
        self::ABOUT,
        self::SETUP,
        self::SIGNUP,
        self::LOGIN,
        self::LOGIN_ACTIVATE,
        self::LOGIN_RESET,
        self::LOGOUT,
        self::ERROR_LOG,
        self::ERROR_UPDATE,
        self::WORD_FIND,
        self::SEARCH_FULL,
        self::VALUE_DETAIL,
        self::RESULT_EXPLAIN,
        self::FORMULA_TEST,
        self::SANDBOX,
        self::UNDO,
        self::USER,
        self::PASTE_TABLE,
        self::IMPORT,
        self::EXPORT,
        self::EXPORT_JSON,
        self::EXPORT_XML,
        self::EXPORT_CSV,
        self::EXPORT_ODS,
        self::JOB_ASYNC,
        self::JOB_CONTROL,
        self::JOB_CHECK,
        self::USER_JOBS,
        self::ALL_JOBS,
        self::USER_CONFIG,
        self::SYSTEM_CONFIG,
        self::ADMIN_CONFIG,
        self::USER_QUARANTINE,
        self::ALL_QUARANTINE,
        self::PHRASE_TRANSLATIONS,
        self::LANGUAGE_FORMS,
        self::TRANSLATIONS_MISSING,
        self::LIST_LANGUAGES,
        self::SYS_LOG_DETAIL,
        self::CHANGE_LOG_USER,
        self::CHANGE_LOG_RECENT,
        self::OBJECT_HISTORY,
        self::CHANGE_DETAIL,
        self::IMPORT_PREVIEW,
        self::IMPORT_RESULT,
        self::IMPORT_URL,
        self::IMPORT_WIKIDATA,
        self::EXPORT_SELECTIONS,
        self::EXPORT_OBJECT,
        self::EXPORT_READY,
        self::JOB_DETAIL,
        self::CALC_STATUS,
        self::VALUE_FIND,
        self::REF_FIND,
        self::FIND_DUPLICATES,
        self::LIST_WORDS,
        self::LIST_TRIPLES,
        self::LIST_SOURCES,
        self::LIST_REFS,
        self::LIST_FORMULAS,
        self::LIST_VIEWS,
        self::LIST_COMPONENTS,
        self::ADMIN_MAIN,
        self::GLOBAL_PROBLEM,
    ];

    // list of predefined user views that are fixed assigned to a word or triple
    // it should be checked during the build process that the word, triples and views exists
    // and that the result with the base setup still looks fine
    const array PHRASE_VIEWS = [
        words::CURRENCY => self::CONFIRM_MASKS_CODE_IDS
    ];


    /**
     * returns the code id of the base view that is used to show the changeable object
     * e.g. for word_edit the word view is returned
     *
     * @param string $msk_ci
     * @return string
     */
    function system_to_base(string $msk_ci): string
    {
        return match ($msk_ci) {
            self::WORD_ADD_DETAIL, self::WORD_EDIT, self::WORD_DEL => self::WORD,
            self::VERB_ADD, self::VERB_EDIT, self::VERB_DEL => self::VERB,
            self::TRIPLE_ADD_DETAIL, self::TRIPLE_EDIT, self::TRIPLE_DEL => self::TRIPLE,
            self::SOURCE_ADD, self::SOURCE_EDIT, self::SOURCE_DEL => self::SOURCE,
            self::REF_ADD, self::REF_EDIT, self::REF_DEL => self::REF,
            self::VALUE_ADD_DETAIL, self::VALUE_EDIT, self::VALUE_DEL => self::VALUE,
            //self::GROUP_ADD, self::GROUP_EDIT, self::GROUP_DEL => self::GROUP,
            self::FORMULA_ADD, self::FORMULA_EDIT, self::FORMULA_DEL => self::FORMULA,
            self::VIEW_ADD, self::VIEW_EDIT, self::VIEW_DEL => self::VIEW,
            self::COMPONENT_ADD, self::COMPONENT_EDIT, self::COMPONENT_DEL => self::COMPONENT,
            self::FORMULA_LINK_ADD, self::FORMULA_LINK_EDIT, self::FORMULA_LINK_DEL => self::FORMULA_LINK_DEFAULT,
            self::VIEW_LINK_ADD, self::VIEW_LINK_EDIT, self::VIEW_LINK_DEL => self::TERM_VIEW_DEFAULT,
            self::COMPONENT_LINK_ADD, self::COMPONENT_LINK_EDIT, self::COMPONENT_LINK_DEL => self::COMPONENT_LINK_DEFAULT,
            self::VIEW_RELATION_ADD, self::VIEW_RELATION_EDIT, self::VIEW_RELATION_DEL => self::VIEW_RELATION_DEFAULT,
            default => ''
        };
    }

    /**
     * @param string $msk_code_id the code id of a view e.g. views::WORD, the default view of a word
     * @return array the code ids of the four versions of the default view that the given view is one of
     *               e.g. the default, detail, range and detail with range view of a word, or an empty
     *               array if the view is not a version of a default view
     */
    function default_versions(string $msk_code_id): array
    {
        $result = [];
        foreach (self::DEFAULT_VIEW_VERSIONS as $versions) {
            if (in_array($msk_code_id, $versions, true)) {
                $result = $versions;
            }
        }
        return $result;
    }

    // test-only, because the id can differ between the pods (see url_var::view_id)
    function code_id_to_id(string $code_id): int
    {
        $msk_codes = array_flip(self::TEST_VIEW_IDS);
        if (array_key_exists($code_id, $msk_codes)) {
            return $msk_codes[$code_id];
        } else {
            if ($code_id != '') {
                log_err('id for view code id ' . $code_id . ' not found');
            } else {
                log_warning('view code id is empty');
            }
            return 0;
        }
    }

    // test-only, because the id can differ between the pods (see url_var::view_code_id)
    function id_to_code_id(int $id): string
    {
        $msk_ids = self::TEST_VIEW_IDS;
        if (array_key_exists($id, $msk_ids)) {
            return $msk_ids[$id];
        } else {
            log_err('code id for view id ' . $id . ' not found');
            return 0;
        }
    }

    /**
     * @param string $class the class name including the path
     * @return string the code id of the view to add the object or an empty string if no view is assigned yet
     */
    function class_to_add(string $class): string
    {
        $short = substr(strrchr($class, '\\'), 1) ?: $class;
        return match ($short) {
            'word' => self::WORD_ADD_DETAIL,
            'verb' => self::VERB_ADD,
            'triple' => self::TRIPLE_ADD_DETAIL,
            'source' => self::SOURCE_ADD,
            'ref' => self::REF_ADD,
            'value' => self::VALUE_ADD_DETAIL,
            'group' => self::GROUP_ADD,
            'formula' => self::FORMULA_ADD,
            'formula_link' => self::FORMULA_LINK_ADD,
            'result' => self::RESULT_ADD,
            'view' => self::VIEW_ADD,
            'component' => self::COMPONENT_ADD,
            'view_link' => self::VIEW_LINK_ADD,
            'component_link' => self::COMPONENT_LINK_ADD,
            'view_relation' => self::VIEW_RELATION_ADD,
            'user' => self::USER_ADMIN_ADD,
            'language' => self::LANGUAGE_ADD,
            default => ''
        };
    }

    /**
     * @param string $class the class name including the path
     * @return string the code id of the view to edit the object or an empty string if no view is assigned yet
     */
    function class_to_edit(string $class): string
    {
        $short = substr(strrchr($class, '\\'), 1) ?: $class;
        return match ($short) {
            'word' => self::WORD_EDIT,
            'verb' => self::VERB_EDIT,
            'triple' => self::TRIPLE_EDIT,
            'source' => self::SOURCE_EDIT,
            'ref' => self::REF_EDIT,
            'value' => self::VALUE_EDIT,
            'group' => self::GROUP_EDIT,
            'formula' => self::FORMULA_EDIT,
            'formula_link' => self::FORMULA_LINK_EDIT,
            'result' => self::RESULT_EDIT,
            'view' => self::VIEW_EDIT,
            'component' => self::COMPONENT_EDIT,
            'view_link' => self::VIEW_LINK_EDIT,
            'component_link' => self::COMPONENT_LINK_EDIT,
            'view_relation' => self::VIEW_RELATION_EDIT,
            'user' => self::USER_ADMIN_EDIT,
            'language' => self::LANGUAGE_EDIT,
            default => ''
        };
    }

    /**
     * @param string $class the class name including the path
     * @return string the code id of the view to delete the object or an empty string if no view is assigned yet
     */
    function class_to_del(string $class): string
    {
        $short = substr(strrchr($class, '\\'), 1) ?: $class;
        return match ($short) {
            'word' => self::WORD_DEL,
            'verb' => self::VERB_DEL,
            'triple' => self::TRIPLE_DEL,
            'source' => self::SOURCE_DEL,
            'ref' => self::REF_DEL,
            'value' => self::VALUE_DEL,
            'group' => self::GROUP_DEL,
            'formula' => self::FORMULA_DEL,
            'formula_link' => self::FORMULA_LINK_DEL,
            'result' => self::RESULT_DEL,
            'view' => self::VIEW_DEL,
            'component' => self::COMPONENT_DEL,
            'view_link' => self::VIEW_LINK_DEL,
            'component_link' => self::COMPONENT_LINK_DEL,
            'view_relation' => self::VIEW_RELATION_DEL,
            'user' => self::USER_ADMIN_DEL,
            'language' => self::LANGUAGE_DEL,
            default => ''
        };
    }

    /**
     * the mask to show the main object of a blocked change mask
     * e.g. if this pod does not allow an ip user to open the word edit mask
     *      show the word default view with the blocked message instead (see /http/view.php)
     *
     * @param string $msk_code_id the code id of the blocked change mask
     * @return string the code id of the default mask that shows the object
     *                or of the start mask for masks without an object view e.g. undo or import
     */
    function change_to_show(string $msk_code_id): string
    {
        return match ($msk_code_id) {
            self::WORD_ADD_DETAIL, self::WORD_EDIT, self::WORD_DEL => self::WORD,
            self::VERB_ADD, self::VERB_EDIT, self::VERB_DEL => self::VERB,
            self::TRIPLE_ADD_DETAIL, self::TRIPLE_EDIT, self::TRIPLE_DEL => self::TRIPLE,
            self::SOURCE_ADD, self::SOURCE_EDIT, self::SOURCE_DEL => self::SOURCE,
            self::REF_ADD, self::REF_EDIT, self::REF_DEL => self::REF,
            self::VALUE_ADD_DETAIL, self::VALUE_EDIT, self::VALUE_DEL => self::VALUE,
            self::FORMULA_ADD, self::FORMULA_EDIT, self::FORMULA_DEL, self::FORMULA_TEST => self::FORMULA,
            self::RESULT_ADD, self::RESULT_EDIT, self::RESULT_DEL => self::RESULT,
            self::LANGUAGE_ADD, self::LANGUAGE_EDIT, self::LANGUAGE_DEL => self::LANGUAGE,
            self::VIEW_ADD, self::VIEW_EDIT, self::VIEW_DEL => self::VIEW,
            self::COMPONENT_ADD, self::COMPONENT_EDIT, self::COMPONENT_DEL => self::COMPONENT,
            self::FORMULA_LINK_ADD, self::FORMULA_LINK_EDIT, self::FORMULA_LINK_DEL => self::FORMULA_LINK_DEFAULT,
            self::VIEW_LINK_ADD, self::VIEW_LINK_EDIT, self::VIEW_LINK_DEL => self::TERM_VIEW_DEFAULT,
            self::COMPONENT_LINK_ADD, self::COMPONENT_LINK_EDIT, self::COMPONENT_LINK_DEL => self::COMPONENT_LINK_DEFAULT,
            self::VIEW_RELATION_ADD, self::VIEW_RELATION_EDIT, self::VIEW_RELATION_DEL => self::VIEW_RELATION_DEFAULT,
            self::TABLE_EDITOR => self::TABLE,
            self::CALCULATOR_EDITOR, self::FORMULA_EDITOR => self::CALCULATOR,
            self::SIMPLE_CALCULATOR_EDITOR => self::SIMPLE_CALCULATOR,
            default => self::START_CODE
        };
    }

}
