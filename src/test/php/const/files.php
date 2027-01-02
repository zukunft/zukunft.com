<?php

/*

    test/const/files.php - names of all test resource files
    --------------------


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

namespace Zukunft\ZukunftCom\test\php\const;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;
use Zukunft\ZukunftCom\test\php\unit_read\term_read_tests;

class files
{

    /*
     * CAUTION! auto fix setting -> set always to false after mass update!
     */

    CONST bool AUTO_UPDATE_TEST_FILES = false;
    CONST bool AUTO_RE_PIN_OBJECT_ID = false;
    CONST string API_ACTUAL_SUFFIX = '_actual';

    /*
     * types and extensions
     */

    CONST string YAML = '.yaml';
    CONST string JSON = '.json';
    CONST string HTML = '.html';
    CONST string JS = '.js';
    CONST string SQL = '.sql';
    CONST string TXT = '.txt';
    CONST string MD = '.md';
    CONST string PDF = '.pdf';
    CONST string PHP = '.php';
    CONST string CSV = '.csv';
    CONST string ZIP = '.zip';
    CONST string XML = '.xml';


    /*
     * unit test files
     */

    CONST string IP_BLACKLIST = test_paths::SYSTEM . 'ip_blacklist' . self::JSON;
    // the data that api/phraseData returns at least for the example PV installation
    CONST string PHRASE_DATA_PV_INSTALL_NAME = 'phrase_data_pv_install';
    CONST string PHRASE_DATA_PV_INSTALL = test_paths::API_PHRASE_DATA_RES . self::PHRASE_DATA_PV_INSTALL_NAME . self::JSON;
    // the phrase data of the row phrase of the table editor sample; only the received json is written, as the seed of use_cases/table_editor_sample.html
    CONST string PHRASE_DATA_TABLE_EDITOR_NAME = 'phrase_data_table_editor';
    CONST string PHRASE_DATA_TABLE_EDITOR = test_paths::API_PHRASE_DATA_RES . self::PHRASE_DATA_TABLE_EDITOR_NAME . self::JSON;
    // the answers of the export api for a seed word with its related phrases and for the results of a seed formula
    CONST string EXPORT_JSON_PI = test_paths::API_JSON_RES . 'export_pi' . self::JSON;
    CONST string EXPORT_XML_PI = test_paths::API_JSON_RES . 'export_pi' . self::XML;
    CONST string EXPORT_CSV_SCALE_TO_SEC = test_paths::API_JSON_RES . 'export_scale_minute_to_sec' . self::CSV;
    // a phraseData answer of the portfolio split page for the test of its pdf report, selected by the names and not by the ids
    CONST string PHRASE_DATA_PORTFOLIO_SPLIT = test_paths::API_PHRASE_DATA_RES . 'phrase_data_portfolio_split' . self::JSON;
    // the hand made sample of the calculator editor json, which uses every proposed calculator element
    CONST string CALCULATOR_EDITOR_SAMPLE = test_paths::RESOURCE . 'web' . DIRECTORY_SEPARATOR . 'calculator_editor' . DIRECTORY_SEPARATOR . 'calculator_editor_sample' . self::JSON;
    // the calculator editor of the example PV installation, next to the hand made calculator_editor_sample.html
    CONST string CALCULATOR_EDITOR = 'calculator_editor';
    // the table editor of sector of revenue that the browser builds from its seed, next to the hand made table_editor_sample.html
    CONST string TABLE_EDITOR = 'table_editor';
    CONST string TABLE_EDITOR_SAMPLE = 'table_editor_sample';
    // the table editor of the global warming solutions of the start page: own columns, but no table parameters and many rows
    CONST string TABLE_EDITOR_GLOBAL_WARMING_SOLUTION = 'table_editor_global_warming_solution';
    // the differences of table_editor.html to the sample as a markdown prompt for an llm
    CONST string TABLE_EDITOR_DIFF = 'table_editor_diff';
    // the script builds the editor of both pages, so the compare reads both after a browser has run them
    CONST string TABLE_EDITOR_CASES = test_paths::JS . 'table_editor_cases' . self::JS;
    // the calculator page of the example PV installation that the server renders without javascript (url_var::JAVASCRIPT = 0)
    CONST string PV_LIFETIME_BALANCE_NO_JS = 'pv_lifetime_balance_no_js';
    // the calculator page of the example PV installation that the browser builds with javascript, next to pv_lifetime_balance_no_js.html
    CONST string PV_LIFETIME_BALANCE_JS = 'pv_lifetime_balance_js';
    // the hand made target layout of the PV calculator page, which no test changes; the label of a reference mix names
    // the triple CO2-eq after the words electricity and Europe like the generated page
    CONST string PV_LIFETIME_BALANCE_SAMPLE = 'pv_lifetime_balance_sample';
    // the end of the name of a hand made target page next to the page that a use case view renders
    CONST string SAMPLE_SUFFIX = '_sample';
    // the end of the name of the page that the browser builds with javascript, next to the page of the same use case
    // that the server renders e.g. pv_lifetime_balance_js
    CONST string JS_PAGE_SUFFIX = '_js';
    // the script that measures how long a page takes until it shows its results again after a changed field
    // (utils/recalc_times.php), and the end of the name of its report next to the sample e.g.
    // portfolio_split_calculator_recalc_times.md
    CONST string RECALC_TIMES = test_paths::JS . 'recalc_times' . self::JS;
    CONST string RECALC_TIMES_SUFFIX = '_recalc_times';
    // the differences of pv_lifetime_balance_no_js.html to the sample as a markdown prompt for an llm
    CONST string PV_LIFETIME_BALANCE_DIFF = 'pv_lifetime_balance_diff';
    // the input cases that a headless browser types into the sample and into pv_lifetime_balance_js.html, selected
    // by the case name as the url hash; the differences of a case are written to PV_CASE_DIFF_PREFIX + case name
    CONST string PV_LIFETIME_BALANCE_CASES = test_paths::JS . 'pv_lifetime_balance_cases' . self::JS;
    // the script of all use cases that types the CASES of a use case into a page
    CONST string USE_CASE_CASES = test_paths::JS . 'use_case_cases' . self::JS;
    CONST string PV_CASE_DIFF_PREFIX = self::PV_LIFETIME_BALANCE_DIFF . '_';
    CONST string PV_CASE_STANDARD = 'standard';
    CONST string PV_CASE_HIGH = 'high';
    CONST string PV_CASE_LOW = 'low';
    CONST string PV_CASE_MISSING_FIELD = 'missing_field';
    CONST array PV_CASES = [self::PV_CASE_STANDARD, self::PV_CASE_HIGH, self::PV_CASE_LOW];
    // the Swiss NPP vote page without javascript and as the browser builds it, the hand made sample and the report of their differences
    CONST string NPP_CH_VOTE_NO_JS = 'npp_ch_vote';
    CONST string NPP_CH_VOTE_JS = 'npp_ch_vote_js';
    CONST string NPP_CH_VOTE_SAMPLE = 'npp_ch_vote_sample';
    CONST string NPP_CH_VOTE_DIFF = 'npp_ch_vote_diff';
    // the calculator editor of the Swiss NPP vote and the report of the differences of its page preview to the page
    CONST string NPP_CH_VOTE_EDITOR = 'npp_ch_vote_editor';
    CONST string NPP_CH_VOTE_EDITOR_DIFF = 'npp_ch_vote_editor_diff';
    // the expected csv export of the table of the global warming solutions and the report of the differences of the real export
    CONST string GLOBAL_WARMING_SOLUTIONS_CSV = test_paths::EXPORT_START_PAGE . 'global_warming_solutions' . self::CSV;
    CONST string GLOBAL_WARMING_SOLUTIONS_DIFF = test_paths::EXPORT_START_PAGE . 'global_warming_solutions_diff' . self::MD;
    // the sample fills its verdict and its tables by its script, so the compare reads it after a browser has run it
    CONST string NPP_CH_VOTE_CASES = test_paths::JS . 'npp_ch_vote_cases' . self::JS;
    // ... and opens the sensitivity table, whose cells the page and the editor preview calculate only while it is open
    CONST string NPP_CH_VOTE_SENSITIVITY_CASES = test_paths::JS . 'npp_ch_vote_sensitivity_cases' . self::JS;
    // the four presets of the page as cases of the sample and of the page of the browser, reported in
    // NPP_CASE_DIFF_PREFIX + case name; the base case has the numbers that the page shows without a preset
    CONST string NPP_CASE_DIFF_PREFIX = self::NPP_CH_VOTE_DIFF . '_';
    CONST string NPP_CASE_OPTIMISTIC = 'optimistic';
    CONST string NPP_CASE_BASE = 'base';
    CONST string NPP_CASE_RECENT = 'recent';
    CONST string NPP_CASE_PESSIMISTIC = 'pessimistic';
    CONST array NPP_CASES = [self::NPP_CASE_OPTIMISTIC, self::NPP_CASE_BASE, self::NPP_CASE_RECENT,
        self::NPP_CASE_PESSIMISTIC];
    // the same for the simple page of the Swiss NPP vote, whose three presets have the names of the full page
    CONST string NPP_CH_VOTE_SIMPLE_NO_JS = 'npp_ch_vote_simple';
    CONST string NPP_CH_VOTE_SIMPLE_JS = 'npp_ch_vote_simple_js';
    CONST string NPP_CH_VOTE_SIMPLE_SAMPLE = 'npp_ch_vote_simple_sample';
    CONST string NPP_CH_VOTE_SIMPLE_DIFF = 'npp_ch_vote_simple_diff';
    CONST string NPP_CH_VOTE_SIMPLE_CASES = test_paths::JS . 'npp_ch_vote_simple_cases' . self::JS;
    CONST string NPP_SIMPLE_CASE_DIFF_PREFIX = self::NPP_CH_VOTE_SIMPLE_DIFF . '_';
    CONST array NPP_SIMPLE_CASES = [self::NPP_CASE_BASE, self::NPP_CASE_RECENT, self::NPP_CASE_PESSIMISTIC];
    // ... and its editor with the report of the differences of the page preview to the simple page
    CONST string NPP_CH_VOTE_SIMPLE_EDITOR = 'npp_ch_vote_simple_editor';
    CONST string NPP_CH_VOTE_SIMPLE_EDITOR_DIFF = 'npp_ch_vote_simple_editor_diff';
    // the calculator page of the example portfolio split that the server renders without javascript
    CONST string PORTFOLIO_SPLIT_CALCULATOR_NO_JS ='portfolio_split_calculator_no_js';
    // the same page that the browser builds with javascript from the database
    CONST string PORTFOLIO_SPLIT_CALCULATOR_JS = 'portfolio_split_calculator_js';
    CONST string PORTFOLIO_SPLIT_CALCULATOR_SAMPLE = 'portfolio_split_calculator_sample';
    // the pdf report of the same page with a third child, as the developer has checked it
    CONST string PORTFOLIO_SPLIT_REPORT_THREE_CHILDREN = 'portfolio_split_report_three_children';
    // the differences of the page without javascript to the sample as a markdown prompt for an llm
    CONST string PORTFOLIO_SPLIT_CALCULATOR_DIFF = 'portfolio_split_calculator_diff';
    // the input cases of the page that the browser builds, reported in PORTFOLIO_CASE_DIFF_PREFIX + case name
    CONST string PORTFOLIO_SPLIT_CALCULATOR_CASES = test_paths::JS . 'portfolio_split_calculator_cases' . self::JS;
    CONST string PORTFOLIO_CASE_DIFF_PREFIX = self::PORTFOLIO_SPLIT_CALCULATOR_DIFF . '_';
    CONST string PORTFOLIO_CASE_STANDARD = 'standard';
    CONST string PORTFOLIO_CASE_HIGH = 'high';
    CONST string PORTFOLIO_CASE_LOW = 'low';
    CONST string PORTFOLIO_CASE_OVER = 'over';
    CONST string PORTFOLIO_CASE_DIFFER = 'differ';
    // the cases that press the button "Add child" and then the remove button of the second child (step 2 and 3)
    CONST string PORTFOLIO_CASE_ADD_CHILD = 'add_child';
    CONST string PORTFOLIO_CASE_REMOVE_CHILD = 'remove_child';
    // the second child of the database removed, only for the save vars of the generated page, so not in PORTFOLIO_CASES
    CONST string PORTFOLIO_CASE_REMOVE_SAVED_CHILD = 'remove_saved_child';
    // the second child of the database removed and added again, only for the save vars of the generated page, so not in
    // PORTFOLIO_CASES
    CONST string PORTFOLIO_CASE_READD_SAVED_CHILD = 'readd_saved_child';
    // "Save FX rates" after "Add child" and without a change, only for the dialog of a save that loses the changes of
    // the other form, so not in PORTFOLIO_CASES
    CONST string PORTFOLIO_CASE_SAVE_FX_AFTER_ADD = 'save_fx_after_add';
    CONST string PORTFOLIO_CASE_SAVE_FX_UNCHANGED = 'save_fx_unchanged';
    // "Download FX" without and after a changed rate, only for the csv of the rates, so not in PORTFOLIO_CASES
    CONST string PORTFOLIO_CASE_DOWNLOAD_FX = 'download_fx';
    CONST string PORTFOLIO_CASE_DOWNLOAD_FX_CHANGED = 'download_fx_changed';
    // the csv of the rates of the portfolio split page as "Download FX" builds it from the page, with the currencies,
    // the pip, the time and the source of each rate
    CONST string PORTFOLIO_FX_RATES_PIP_CSV = test_paths::EXPORT . test_paths::USE_CASES . 'portfolio_split_fx_rates_pip' . self::CSV;
    // "Download" without and after a changed price of a holding, only for the csv of the tables, so not in PORTFOLIO_CASES
    CONST string PORTFOLIO_CASE_DOWNLOAD_TABLES = 'download_tables';
    CONST string PORTFOLIO_CASE_DOWNLOAD_TABLES_CHANGED = 'download_tables_changed';
    // the csv of the detail tables of the portfolio split page as "Download" builds it from the page
    CONST string PORTFOLIO_TABLES_CSV = test_paths::EXPORT . test_paths::USE_CASES . 'portfolio_split_tables' . self::CSV;
    // a new case name with and without "Add child" and after the remove of the second child, only for the updatePut
    // message of the case, so not in PORTFOLIO_CASES
    CONST string PORTFOLIO_CASE_SAVE_CASE_AFTER_ADD = 'save_case_after_add';
    CONST string PORTFOLIO_CASE_SAVE_CASE = 'save_case';
    CONST string PORTFOLIO_CASE_SAVE_CASE_AFTER_REMOVE = 'save_case_after_remove';
    // a new and the stored price of a holding in its number field of the holdings table, only for the walk calculated
    // again, so not in PORTFOLIO_CASES
    CONST string PORTFOLIO_CASE_HOLDING_PRICE = 'holding_price';
    CONST string PORTFOLIO_CASE_HOLDING_PRICE_SAME = 'holding_price_same';
    // a bank report as csv and as zukunft.com json that "Import" reads into the number fields of the holdings table,
    // only for the generated page, so not in PORTFOLIO_CASES
    CONST string PORTFOLIO_CASE_IMPORT_BANK_CSV = 'import_bank_csv';
    CONST string PORTFOLIO_CASE_IMPORT_BANK_JSON = 'import_bank_json';
    CONST array PORTFOLIO_CASES = [self::PORTFOLIO_CASE_STANDARD, self::PORTFOLIO_CASE_HIGH, self::PORTFOLIO_CASE_LOW,
        self::PORTFOLIO_CASE_OVER, self::PORTFOLIO_CASE_DIFFER, self::PORTFOLIO_CASE_ADD_CHILD,
        self::PORTFOLIO_CASE_REMOVE_CHILD];
    // the calculator page of the ABB share decision without javascript and as the browser builds it, next to the hand
    // made sample; share_buy_sell_abb.html is an older hand made copy of the sample, which no test writes
    CONST string SHARE_BUY_SELL_ABB_NO_JS = 'share_buy_sell_abb_no_js';
    CONST string SHARE_BUY_SELL_ABB_JS = 'share_buy_sell_abb_js';
    CONST string SHARE_BUY_SELL_ABB_SAMPLE = 'share_buy_sell_abb_sample';
    // the differences of the page without javascript to the sample as a markdown prompt for an llm
    CONST string SHARE_BUY_SELL_ABB_DIFF = 'share_buy_sell_abb_diff';
    // the input cases of the sample and the page that the browser builds, reported in SHARE_CASE_DIFF_PREFIX + case name;
    // the sample fills its sensitivity table by its script, so its diff reads it after a browser has run it
    CONST string SHARE_BUY_SELL_ABB_CASES = test_paths::JS . 'share_buy_sell_abb_cases' . self::JS;
    CONST string SHARE_CASE_DIFF_PREFIX = self::SHARE_BUY_SELL_ABB_DIFF . '_';
    CONST string SHARE_CASE_STANDARD = 'standard';
    CONST string SHARE_CASE_HIGH = 'high';
    CONST string SHARE_CASE_LOW = 'low';
    CONST array SHARE_CASES = [self::SHARE_CASE_STANDARD, self::SHARE_CASE_HIGH, self::SHARE_CASE_LOW];
    // the formula editor of the example PV installation in the use case folder next to the hand made
    // formula_editor_sample.html, because the view test removes every file below views_by_object that it has not written
    CONST string FORMULA_EDITOR = 'formula_editor';
    // the update put messages of the calculator editor save without the database ids, which the test adds
    CONST string UPDATE_PUT_ADD = test_paths::API_CALCULATOR_EDITOR_RES . 'update_put_add' . self::JSON;
    CONST string UPDATE_PUT_UPDATE = test_paths::API_CALCULATOR_EDITOR_RES . 'update_put_update' . self::JSON;
    CONST string UPDATE_PUT_UNDO = test_paths::API_CALCULATOR_EDITOR_RES . 'update_put_undo' . self::JSON;
    // the undo of a removed value, which includes the value again for the user; the test sets the id and the number
    CONST string UPDATE_PUT_VALUE_CLEARED_UNDO = test_paths::API_CALCULATOR_EDITOR_RES . 'update_put_value_cleared_undo' . self::JSON;
    CONST string UPDATE_PUT_WITHOUT_WORD = test_paths::API_CALCULATOR_EDITOR_RES . 'update_put_without_word' . self::JSON;
    // the user actions that a headless browser runs in a copy of the calculator editor snapshot, selected by the
    // scenario name as the url hash; the update put message that the editor sends after a scenario is compared
    // with the file UI_PUT_PREFIX + scenario name in test_paths::WEB_CALCULATOR_EDITOR_RES
    CONST string CALCULATOR_EDITOR_SCENARIOS = test_paths::JS . 'calculator_editor_scenarios' . self::JS;
    CONST string UI_PUT_PREFIX = 'update_put_';
    CONST string SCENARIO_AUTARKY_FORMULA = 'autarky_formula';
    CONST string SCENARIO_AUTARKY_FORMULA_UNCHANGED = 'autarky_formula_unchanged';
    CONST string SCENARIO_PV_CAPACITY_LABEL = 'pv_capacity_label';
    CONST string SCENARIO_PV_CAPACITY_LABEL_UNDO = 'pv_capacity_label_undo';
    CONST string SCENARIO_PV_CAPACITY_LABEL_UNDO_ALL = 'pv_capacity_label_undo_all';
    CONST string SCENARIO_PV_CAPACITY_RENAME = 'pv_capacity_rename';
    CONST string SCENARIO_PV_CAPACITY_NUMBER = 'pv_capacity_number';
    CONST string SCENARIO_PV_CAPACITY_MAXIMUM = 'pv_capacity_maximum';
    CONST string SCENARIO_PV_CAPACITY_MINIMUM_CLEARED = 'pv_capacity_minimum_cleared';
    CONST string SCENARIO_ADD_INPUT = 'add_input';
    CONST string SCENARIO_ADD_INPUT_WITHOUT_PHRASE = 'add_input_without_phrase';
    CONST string SCENARIO_REMOVE_INPUT = 'remove_input';
    CONST string SCENARIO_PV_CAPACITY_DOWN = 'pv_capacity_down';
    CONST string SCENARIO_PV_CAPACITY_UP = 'pv_capacity_up';
    CONST string SCENARIO_PV_CAPACITY_DOWN_UP = 'pv_capacity_down_up';
    CONST string SCENARIO_AUTARKY_UP = 'autarky_up';
    CONST string SCENARIO_EMBODIED_EMISSION_DOWN = 'embodied_emission_down';
    // the scenarios of the pro and contra arguments, which run in the calculator editor of the Swiss NPP vote
    CONST string SCENARIO_ARGUMENTS_COLLAPSED = 'arguments_collapsed';
    CONST string SCENARIO_ARGUMENT_TEXT = 'argument_text';
    CONST string SCENARIO_ARGUMENT_SIDE = 'argument_side';
    CONST string SCENARIO_ADD_ARGUMENT = 'add_argument';
    CONST string SCENARIO_ADD_ARGUMENT_WITHOUT_REASON = 'add_argument_without_reason';
    CONST string SCENARIO_REMOVE_ARGUMENT = 'remove_argument';
    // ... and of the lead text that the page shows collapsed below the title
    CONST string SCENARIO_MORE_TEXT = 'more_text';
    CONST string SCENARIO_MORE_TEXT_UNCHANGED = 'more_text_unchanged';
    // ... of the verdict and of the clicks in the page preview, which select where a part is changed
    CONST string SCENARIO_VERDICT_LABEL = 'verdict_label';
    CONST string SCENARIO_VERDICT_SCALE_NOTE = 'verdict_scale_note';
    CONST string SCENARIO_VERDICT_RESULT = 'verdict_result';
    CONST string SCENARIO_VERDICT_RESULT_UNCHANGED = 'verdict_result_unchanged';
    CONST string SCENARIO_VERDICT_SCALE_LIMITS = 'verdict_scale_limits';
    CONST string SCENARIO_VERDICT_SCALE_LIMITS_UNCHANGED = 'verdict_scale_limits_unchanged';
    // ... of the sensitivity table
    CONST string SCENARIO_SENSITIVITY_NUMBER = 'sensitivity_number';
    CONST string SCENARIO_SENSITIVITY_ADD_LEVEL = 'sensitivity_add_level';
    CONST string SCENARIO_SENSITIVITY_ADD_LEVEL_WITHOUT_PHRASE = 'sensitivity_add_level_without_phrase';
    CONST string SCENARIO_SENSITIVITY_CELL_HINT = 'sensitivity_cell_hint';
    // ... of the presets
    CONST string SCENARIO_PRESET_LABEL = 'preset_label';
    CONST string SCENARIO_PRESET_VALUE = 'preset_value';
    CONST string SCENARIO_PRESET_NEW_VALUE = 'preset_new_value';
    CONST string SCENARIO_PRESET_VALUE_CLEARED = 'preset_value_cleared';
    CONST string SCENARIO_ADD_PRESET = 'add_preset';
    CONST string SCENARIO_ADD_PRESET_WITHOUT_PHRASE = 'add_preset_without_phrase';
    CONST string SCENARIO_REMOVE_PRESET = 'remove_preset';
    // ... of the notes
    CONST string SCENARIO_NOTE_TEXT = 'note_text';
    CONST string SCENARIO_NOTE_TEXT_UNCHANGED = 'note_text_unchanged';
    // ... of the items of the simple page
    CONST string SCENARIO_SIMPLE_LABEL = 'simple_label';
    CONST string SCENARIO_SIMPLE_SHOW = 'simple_show';
    CONST string SCENARIO_SIMPLE_HIDE = 'simple_hide';
    CONST string SCENARIO_SIMPLE_HIDE_SHOW = 'simple_hide_show';
    // ... of the sources
    CONST string SCENARIO_SOURCE_DESCRIPTION = 'source_description';
    CONST string SCENARIO_SOURCE_RENAME = 'source_rename';
    CONST string SCENARIO_SOURCE_URL_UNCHANGED = 'source_url_unchanged';
    CONST string SCENARIO_PREVIEW_PARTS = 'preview_parts';
    // the scenarios that end with the json of the Definition tab as their message
    CONST string SCENARIO_JSON_TAB_LABEL = 'json_tab_label';
    CONST string SCENARIO_JSON_TAB = 'json_tab';
    // the scenarios that end with the posted request of the PDF tab or the state of its button as their message
    CONST string SCENARIO_PDF_TAB_LABEL = 'pdf_tab_label';
    CONST string SCENARIO_PDF_TAB_OFFLINE = 'pdf_tab_offline';
    // the scenarios that end with the login link of a refused save, for the session and for another reason
    CONST string SCENARIO_SAVE_SESSION_REFUSED = 'save_session_refused';
    CONST string SCENARIO_SAVE_REFUSED = 'save_refused';
    // the scenario that ends with the settings that the clicks on the detail table of the preview show
    CONST string SCENARIO_PREVIEW_DETAIL_PARTS = 'preview_detail_parts';
    // the scenarios that press Import and choose the json file of a page or a file that is no json
    CONST string SCENARIO_IMPORT_FILE = 'import_file';
    CONST string SCENARIO_IMPORT_NO_JSON = 'import_no_json';
    // the scenario that chooses a file whose names are wrong in any import, and the one of the editor without a pod
    CONST string SCENARIO_IMPORT_INVALID = 'import_invalid';
    CONST string SCENARIO_IMPORT_OFFLINE = 'import_offline';
    // the messages of the scenarios that the write test saves and undoes
    CONST string UPDATE_PUT_PV_CAPACITY_LABEL = test_paths::WEB_CALCULATOR_EDITOR_RES . self::UI_PUT_PREFIX . self::SCENARIO_PV_CAPACITY_LABEL . self::JSON;
    CONST string UPDATE_PUT_SOURCE_DESCRIPTION = test_paths::WEB_CALCULATOR_EDITOR_RES . self::UI_PUT_PREFIX . self::SCENARIO_SOURCE_DESCRIPTION . self::JSON;
    CONST string UPDATE_PUT_SOURCE_RENAME = test_paths::WEB_CALCULATOR_EDITOR_RES . self::UI_PUT_PREFIX . self::SCENARIO_SOURCE_RENAME . self::JSON;
    CONST string UPDATE_PUT_NOTE_TEXT = test_paths::WEB_CALCULATOR_EDITOR_RES . self::UI_PUT_PREFIX . self::SCENARIO_NOTE_TEXT . self::JSON;
    CONST string UPDATE_PUT_AUTARKY_FORMULA = test_paths::WEB_CALCULATOR_EDITOR_RES . self::UI_PUT_PREFIX . self::SCENARIO_AUTARKY_FORMULA . self::JSON;
    CONST string UPDATE_PUT_PV_CAPACITY_RENAME = test_paths::WEB_CALCULATOR_EDITOR_RES . self::UI_PUT_PREFIX . self::SCENARIO_PV_CAPACITY_RENAME . self::JSON;
    CONST string UPDATE_PUT_PV_CAPACITY_NUMBER = test_paths::WEB_CALCULATOR_EDITOR_RES . self::UI_PUT_PREFIX . self::SCENARIO_PV_CAPACITY_NUMBER . self::JSON;
    CONST string UPDATE_PUT_PV_CAPACITY_MAXIMUM = test_paths::WEB_CALCULATOR_EDITOR_RES . self::UI_PUT_PREFIX . self::SCENARIO_PV_CAPACITY_MAXIMUM . self::JSON;
    CONST string UPDATE_PUT_ADD_INPUT = test_paths::WEB_CALCULATOR_EDITOR_RES . self::UI_PUT_PREFIX . self::SCENARIO_ADD_INPUT . self::JSON;
    CONST string UPDATE_PUT_AUTARKY_UP = test_paths::WEB_CALCULATOR_EDITOR_RES . self::UI_PUT_PREFIX . self::SCENARIO_AUTARKY_UP . self::JSON;
    CONST string UPDATE_PUT_EMBODIED_EMISSION_DOWN = test_paths::WEB_CALCULATOR_EDITOR_RES . self::UI_PUT_PREFIX . self::SCENARIO_EMBODIED_EMISSION_DOWN . self::JSON;
    // the update put messages that the table editor of sector of revenue sends after an action, which the write test saves and undoes
    CONST string TABLE_SCENARIO_ADD_COLUMN = 'add_column';
    CONST string TABLE_SCENARIO_MOVE_COLUMN = 'move_column';
    CONST string TABLE_SCENARIO_REMOVE_COLUMN = 'remove_column';
    CONST string TABLE_SCENARIO_COLUMN_ORDER_RULE = 'column_order_rule';
    CONST string TABLE_SCENARIO_HEADER_ROTATE = 'header_rotate';
    CONST string TABLE_SCENARIO_ROW_LIMIT = 'row_limit';
    CONST string TABLE_SCENARIO_TITLE = 'title';
    CONST string UPDATE_PUT_TABLE_ADD_COLUMN = test_paths::WEB_RES . self::TABLE_EDITOR . DIRECTORY_SEPARATOR . self::UI_PUT_PREFIX . self::TABLE_SCENARIO_ADD_COLUMN . self::JSON;
    CONST string UPDATE_PUT_TABLE_MOVE_COLUMN = test_paths::WEB_RES . self::TABLE_EDITOR . DIRECTORY_SEPARATOR . self::UI_PUT_PREFIX . self::TABLE_SCENARIO_MOVE_COLUMN . self::JSON;
    CONST string UPDATE_PUT_TABLE_REMOVE_COLUMN = test_paths::WEB_RES . self::TABLE_EDITOR . DIRECTORY_SEPARATOR . self::UI_PUT_PREFIX . self::TABLE_SCENARIO_REMOVE_COLUMN . self::JSON;
    CONST string UPDATE_PUT_TABLE_COLUMN_ORDER_RULE = test_paths::WEB_RES . self::TABLE_EDITOR . DIRECTORY_SEPARATOR . self::UI_PUT_PREFIX . self::TABLE_SCENARIO_COLUMN_ORDER_RULE . self::JSON;
    CONST string UPDATE_PUT_TABLE_HEADER_ROTATE = test_paths::WEB_RES . self::TABLE_EDITOR . DIRECTORY_SEPARATOR . self::UI_PUT_PREFIX . self::TABLE_SCENARIO_HEADER_ROTATE . self::JSON;
    CONST string UPDATE_PUT_TABLE_ROW_LIMIT = test_paths::WEB_RES . self::TABLE_EDITOR . DIRECTORY_SEPARATOR . self::UI_PUT_PREFIX . self::TABLE_SCENARIO_ROW_LIMIT . self::JSON;
    CONST string UPDATE_PUT_TABLE_TITLE = test_paths::WEB_RES . self::TABLE_EDITOR . DIRECTORY_SEPARATOR . self::UI_PUT_PREFIX . self::TABLE_SCENARIO_TITLE . self::JSON;
    // the user actions that a headless browser runs in a copy of the table editor snapshot, selected by the scenario name as the url hash;
    // the update put message is compared with UI_PUT_PREFIX + scenario name and the exported csv with the scenario name in web/table_editor
    CONST string TABLE_EDITOR_SCENARIOS = test_paths::JS . 'table_editor_scenarios' . self::JS;
    CONST string TABLE_SCENARIO_ADD_COLUMN_TO_TIER = 'add_column_to_tier';
    CONST string TABLE_SCENARIO_ADD_COLUMN_USED = 'add_column_used';
    CONST string TABLE_SCENARIO_MOVE_COLUMN_FIRST = 'move_column_first';
    CONST string TABLE_SCENARIO_REMOVE_COLUMN_ADDED_AGAIN = 'remove_column_added_again';
    CONST string TABLE_SCENARIO_SORT_COLUMN = 'sort_column';
    CONST string TABLE_SCENARIO_SORT_LABEL = 'sort_label';
    CONST string TABLE_SCENARIO_ROW_LIMIT_BACK = 'row_limit_back';
    CONST string TABLE_SCENARIO_UNDO = 'undo';
    CONST string TABLE_SCENARIO_UNDO_ALL = 'undo_all';
    CONST string TABLE_SCENARIO_REDO = 'redo';
    CONST string TABLE_SCENARIO_REDO_AFTER_NEW_STEP = 'redo_after_new_step';
    CONST string TABLE_SCENARIO_DISCARD_UNDO = 'discard_undo';
    CONST string TABLE_SCENARIO_DISCARD = 'discard';
    CONST string TABLE_SCENARIO_EXPORT = 'export';
    CONST string TABLE_SCENARIO_EXPORT_NO_ROWS = 'export_no_rows';
    CONST string TABLE_SCENARIO_SAVE_UNCHANGED = 'save_unchanged';
    CONST string TABLE_SCENARIO_SAVE_REFUSED = 'save_refused';
    // the expected api files whose received json is written next to them e.g. as
    // phrase_data_pv_install_actual.json, to compare the two with a diff tool; the written
    // files are never committed (.gitignore) and an api test without its file here writes none
    CONST array WRITE_API_ACTUAL_FILES = [self::PHRASE_DATA_PV_INSTALL, self::PHRASE_DATA_TABLE_EDITOR];

    // the static forward pages in the docroot by their url path, which the test run rewrites
    // from the view of api::FORWARD_VIEWS (see base_ui_tests)
    CONST array FORWARD_PAGES = [
        api::LOGIN_FORWARD => test_paths::DOCROOT . api::LOGIN_FORWARD,
        api::SIGNUP_FORWARD => test_paths::DOCROOT . api::SIGNUP_FORWARD,
        api::LOGIN_ACTIVATE_FORWARD => test_paths::DOCROOT . api::LOGIN_ACTIVATE_FORWARD,
        api::LOGOUT_FORWARD => test_paths::DOCROOT . api::LOGOUT_FORWARD,
        api::FIND_FORWARD => test_paths::DOCROOT . api::FIND_FORWARD,
        api::SETTINGS_REL => test_paths::DOCROOT . api::SETTINGS_REL,
    ];
    // the folder of the static forward pages of the pinned views of config.yaml, each named by its
    // url name, which the test run rewrites from the url of config.yaml (see base_ui_tests)
    CONST string PINNED_PAGE_PATH = test_paths::DOCROOT . DIRECTORY_SEPARATOR;
    // the static start page with the links to the pinned views, which the test run rewrites, and the template of the
    // start page of each other language (start_page_file)
    CONST string START_PAGE = test_paths::DOCROOT . DIRECTORY_SEPARATOR . 'index' . self::HTML;
    // the folder of the static pages that the server shows without the php frontend e.g. the reject
    // page of a blocked ip address (see server_guard)
    CONST string OPTIONAL_PATH = test_paths::DOCROOT . DIRECTORY_SEPARATOR . 'optional' . DIRECTORY_SEPARATOR;
    // the static pages without the start page, into which the test run writes the font and the colours
    CONST array STATIC_PAGES = [
        self::OPTIONAL_PATH . 'default' . self::HTML,
        self::OPTIONAL_PATH . 'database_upgrade' . self::HTML,
        self::OPTIONAL_PATH . 'program_upgrade' . self::HTML,
        self::OPTIONAL_PATH . 'ip_reject' . self::HTML,
        self::OPTIONAL_PATH . 'user_reject' . self::HTML,
    ];
    // the allow-list of the extensionless forward pages in the docroot
    CONST string HTACCESS = test_paths::DOCROOT . DIRECTORY_SEPARATOR . '.htaccess';
    // the server admin page, which a test only runs as a copy in a temp folder (see server_admin_tests)
    CONST string SERVER_ADMIN_PAGE = test_paths::DOCROOT . DIRECTORY_SEPARATOR . 'http' . DIRECTORY_SEPARATOR
        . 'server_admin.php';
    CONST string SERVER_ADMIN_SCRIPT = test_paths::SHELL_SCRIPTS . 'server_admin.sh';
    // the install of a pod on the server itself and its twin, the main tasks of the ansible role, which import the
    // other task files of the role; both run the same scripts of the program (see install_steps_tests)
    CONST string INSTALL_SCRIPT = test_paths::SHELL_SCRIPTS . 'install.sh';
    // removes what the install has written to its list, run in a test only with commands that change nothing
    CONST string UNINSTALL_SCRIPT = test_paths::SHELL_SCRIPTS . 'uninstall.sh';
    // the update of the program by the admin page and the sudoers entry of the web user, which install.sh and
    // update.sh write by the same function
    CONST string UPDATE_SCRIPT = test_paths::SHELL_SCRIPTS . 'update.sh';
    CONST string ADMIN_SUDOERS_SCRIPT = test_paths::SHELL_SCRIPTS . 'admin_sudoers.sh';
    // the setup of the sudo rule by hand
    CONST string SERVER_ADMIN_README = test_paths::DOCROOT . DIRECTORY_SEPARATOR . 'server_admin'
        . DIRECTORY_SEPARATOR . 'README.md';
    // the collections that the role needs
    CONST string ANSIBLE_REQUIREMENTS = test_paths::DOCROOT . DIRECTORY_SEPARATOR . 'deploy' . DIRECTORY_SEPARATOR
        . 'ansible' . DIRECTORY_SEPARATOR . 'requirements.yml';
    CONST string ANSIBLE_MAIN_TASKS = test_paths::ANSIBLE_TASKS . 'main.yml';
    // the tasks of the role that install the program with the sudoers entry of the web user
    CONST string ANSIBLE_PROGRAM_TASKS = test_paths::ANSIBLE_TASKS . 'program.yml';
    // the tasks of the role for the one-time import of the users and the data of 0.0.2
    CONST string ANSIBLE_IMPORT_V002_TASKS = test_paths::ANSIBLE_TASKS . 'import_v002.yml';
    // the .env of a pod by its placeholders, the template of the .env of the role, whose vars "install.sh ansible"
    // writes from the .env (set_env.sh), and the services of the docker install
    CONST string SET_ENV_SCRIPT = test_paths::SHELL_SCRIPTS . 'set_env.sh';
    // the copy of the prod database to a test pod and its sql that removes the personal data
    CONST string COPY_PROD_DB_SCRIPT = test_paths::SHELL_SCRIPTS . 'copy_prod_db.sh';
    CONST string COPY_PROD_DB_SQL = paths::RES . paths::DB_RES_SUB . 'copy' . DIRECTORY_SEPARATOR . 'postgres'
        . DIRECTORY_SEPARATOR . 'clean_prod_copy.sql';
    CONST string ENV_EXAMPLE = test_paths::DOCROOT . DIRECTORY_SEPARATOR . '.env.example';
    CONST string ANSIBLE_ENV_TEMPLATE = test_paths::ANSIBLE_TASKS . '..' . DIRECTORY_SEPARATOR . 'templates'
        . DIRECTORY_SEPARATOR . 'env.j2';
    // the default settings of the role with the list of the packages
    CONST string ANSIBLE_DEFAULTS = test_paths::ANSIBLE_TASKS . '..' . DIRECTORY_SEPARATOR . 'defaults'
        . DIRECTORY_SEPARATOR . 'main.yml';
    // the apache rules of the role, which install.sh writes too
    CONST string ANSIBLE_APACHE_TEMPLATE = test_paths::ANSIBLE_TASKS . '..' . DIRECTORY_SEPARATOR . 'templates'
        . DIRECTORY_SEPARATOR . 'apache_zukunft.conf.j2';
    // the rules of the web application firewall of the role
    CONST string ANSIBLE_WAF_TEMPLATE = test_paths::ANSIBLE_TASKS . '..' . DIRECTORY_SEPARATOR . 'templates'
        . DIRECTORY_SEPARATOR . 'modsecurity_zukunft.conf.j2';
    // the unit of the job runner, which install.sh and the role copy to systemd
    CONST string JOB_SERVICE = test_paths::DOCROOT . DIRECTORY_SEPARATOR . 'deploy' . DIRECTORY_SEPARATOR
        . 'systemd' . DIRECTORY_SEPARATOR . 'zukunft-jobs.service';
    CONST string DOCKER_COMPOSE = test_paths::DOCROOT . DIRECTORY_SEPARATOR . 'docker-compose.yaml';
    CONST string DOCKER_APACHE_CONF = test_paths::DOCROOT . DIRECTORY_SEPARATOR . 'docker' . DIRECTORY_SEPARATOR . 'apache-config.conf';
    CONST string DOCKERFILE = test_paths::DOCROOT . DIRECTORY_SEPARATOR . 'docker' . DIRECTORY_SEPARATOR . 'Dockerfile';

    // the snapshots that no test of a run writes, but that must never be removed by the
    // cleanup of the unused test files e.g. the initial test page created before the
    // snapshots have been named by the object id
    CONST array SNAPSHOT_KEEP = [
        'word_add' . self::HTML,
    ];

    // the case names of the value page snapshots that are rendered from the test factories, because the
    // seeded database has no such value (see test_base::assert_view_by_factory)
    CONST string VIEW_CASE_NON_PRIME = 'non prime';
    CONST string VIEW_CASE_BIG = 'big';
    CONST string VIEW_CASE_TEXT = 'text';
    CONST string VIEW_CASE_GEO = 'geo';
    CONST string VIEW_CASE_SIMPLE = 'simple';
    CONST string VIEW_CASE_RELATED = 'related';
    CONST string VIEW_CASE_POPULISM_LOSS = 'populism potential loss';
    CONST string VIEW_CASE_TIME = 'time';


    /*
     * docs
     */

    CONST string DOCS_OBJECTS = test_paths::DOCS . 'code_objects_all' . self::MD;
    CONST string DOCS_FUNCTIONS = test_paths::DOCS . 'code_functions_all' . self::MD;
    CONST string DOCS_NAME_EXCEPTIONS = test_paths::DOCS . 'code_object_name_exceptions' . self::MD;
    CONST string DOCS_MSG_EXCEPTIONS = test_paths::DOCS . 'code_user_message_exceptions' . self::MD;
    CONST string DOCS_TEST_COVERAGE = test_paths::DOCS . 'code_test_coverage' . self::MD;
    CONST string DOCS_MATH = test_paths::DOCS . 'math' . self::MD;
    CONST string DOCS_TEST_DIFFERENCES = test_paths::DOCS . 'test_differences' . self::MD;
    CONST string DOCS_TEST_OBJECT_OVERVIEW = test_paths::DOCS . 'test_object_overview' . self::MD;
    // the test runners whose tests the test differences report compares
    CONST string TEST_ALL_SCRIPT = test_paths::SCRIPTS . 'test' . self::PHP;
    CONST string TEST_PART_SCRIPT = test_paths::SCRIPTS . 'test_part' . self::PHP;
    // the javascript evaluators of the math function report, started with node
    CONST string MATH_FUNCTION_REPORT_JS = test_paths::UTILS . 'math_function_report.js';
    CONST string DOCS_JSON_FINDINGS = test_paths::DOCS . 'json_findings' . self::MD;
    CONST string DOCS_PINNED_ID_FINDINGS = test_paths::DOCS . 'pinned_id_findings' . self::MD;
    // the timeouts of the last saved test run, written by bin/test_timeouts.php
    CONST string DOCS_TEST_TIMEOUTS = test_paths::DOCS . 'test_timeouts' . self::MD;
    // the cache of the known phrases of the unit test import files, which the unit test removes again
    CONST string CACHE_KNOWN_PHRASES = paths::CACHE . 'known_phrases_test' . self::JSON;
    CONST string DOCS_TRANSLATION_FINDINGS = test_paths::DOCS . 'translation_findings' . self::MD;


    /*
     * config
     */

    CONST string SYSTEM_CONFIG_SAMPLE = test_paths::RESOURCE . 'config_sample' . self::YAML;


    /*
     * api test files
     */

    CONST string TYPE_LISTS_CACHE = test_paths::API_TYPE_LIST_RES . 'type_lists' . self::JSON;
    CONST string SYS_LOG = test_paths::API_SYSTEM_RES . 'sys_log' . self::JSON;
    CONST string SYS_LOG_HTML = test_paths::WEB_SYSTEM_RES . 'sys_log' . self::HTML;
    CONST string SYS_LOG_LIST_TEST = test_paths::API_SYS_LOG_RES . 'sys_log_list_test' . self::JSON;
    CONST string SYS_LOG_LIST_HTML = test_paths::WEB_SYSTEM_RES . 'sys_log_list' . self::HTML;
    CONST string SYS_LOG_LIST_PAGE = test_paths::WEB_SYSTEM_RES . 'sys_log_list_page' . self::HTML;
    CONST string SYS_LOG_ADMIN = test_paths::WEB_SYSTEM_RES . 'sys_log_admin' . self::HTML;
    CONST string FORMULA_COUNT = test_paths::DB_RES_FORMULA . 'formula_count' . self::SQL;
    CONST string USER_COUNT = test_paths::DB_USER . 'user_count' . self::SQL;
    CONST string WORD_LIST = test_paths::EXPORT_WORD . 'word_list' . self::JSON;


    /*
     * sql
     */

    CONST string SQL_CREATE_EXT = '_create';
    CONST string SQL_INDEX_EXT = '_index';
    CONST string SQL_FOREIGN_KEY_EXT = '_foreign_key';

    /*
     * import test files
     */

    CONST string IMPORT_USERS = test_paths::IMPORT_UNIT . 'users';
    CONST string IMPORT_WORDS = test_paths::IMPORT_UNIT . 'words';
    // two test words and a test triple for the upload of the import view
    CONST string IMPORT_UPLOAD = test_paths::IMPORT_UNIT . 'upload_words';
    CONST string IMPORT_VERBS = test_paths::IMPORT_UNIT . 'verbs';
    CONST string IMPORT_TRIPLES = test_paths::IMPORT_UNIT . 'triples';
    CONST string IMPORT_SOURCES = test_paths::IMPORT_UNIT . 'sources';
    CONST string IMPORT_VALUES = test_paths::IMPORT_UNIT . 'values';
    CONST string IMPORT_PHRASE_VALUES = test_paths::IMPORT_UNIT . 'phrase_values';
    CONST string IMPORT_FORMULAS = test_paths::IMPORT_UNIT . 'formulas';
    CONST string IMPORT_VIEWS = test_paths::IMPORT_UNIT . 'views';
    CONST string IMPORT_COMPONENTS = test_paths::IMPORT_UNIT . 'components';
    CONST string IMPORT_RESULT_CALC = test_paths::IMPORT_UNIT . 'result_calc_simple';
    CONST string IMPORT_CALC_VALIDATION = test_paths::IMPORT_UNIT . 'calc_validation';
    // the same validation with an operand of several phrases e.g. the price in CHF
    CONST string IMPORT_CALC_VALIDATION_GROUP = test_paths::IMPORT_UNIT . 'calc_validation_phrase_group';
    // a validation whose operand is the result that the validation before has reproduced
    CONST string IMPORT_CALC_VALIDATION_CHAIN = test_paths::IMPORT_UNIT . 'calc_validation_chain';
    // a validation with two numbers in the context for one operand, of which a checked result has more phrases of the result
    CONST string IMPORT_CALC_VALIDATION_OPERAND_CHOICE = test_paths::IMPORT_UNIT . 'calc_validation_operand_choice';
    // a validation of a list function that sums a value and a result that the validation before has reproduced
    CONST string IMPORT_CALC_VALIDATION_LIST_RESULT = test_paths::IMPORT_UNIT . 'calc_validation_list_result';
    // a validation of a list function that sums the numbers of the kinds of a phrase of its context
    CONST string IMPORT_CALC_VALIDATION_LIST_KIND = test_paths::IMPORT_UNIT . 'calc_validation_list_kind';
    // the three sample files for the data object merge test and the expected merge result
    CONST string IMPORT_MERGE_1 = test_paths::IMPORT_UNIT . 'offline_is_better_than_online1';
    CONST string IMPORT_MERGE_2 = test_paths::IMPORT_UNIT . 'offline_is_better_than_online2';
    CONST string IMPORT_MERGE_3 = test_paths::IMPORT_UNIT . 'offline_is_better_than_online3';
    CONST string IMPORT_MERGE_RESULT = test_paths::IMPORT_UNIT . 'offline_is_better_than_online';
    CONST string IMPORT_CALC_VALIDATION_MISMATCH = test_paths::IMPORT_INCONSISTENCY . 'calc_validation_mismatch';
    CONST string IMPORT_CALC_VALIDATION_VALUE_MISSING = test_paths::IMPORT_INCONSISTENCY . 'calc_validation_value_missing';
    CONST string IMPORT_CALC_VALIDATION_GROUP_MISSING = test_paths::IMPORT_INCONSISTENCY . 'calc_validation_phrase_group_missing';
    CONST string IMPORT_CALC_VALIDATION_CHAIN_BROKEN = test_paths::IMPORT_INCONSISTENCY . 'calc_validation_chain_broken';
    CONST string IMPORT_VIEW_ROW_NOT_CLOSED = test_paths::IMPORT_INCONSISTENCY . 'view_row_not_closed';
    CONST string IMPORT_VIEW_COMPONENT_POS_DOUBLE = test_paths::IMPORT_INCONSISTENCY . 'view_component_pos_double';
    CONST string IMPORT_TRIPLE_LINK_AMBIGUOUS = test_paths::IMPORT_INCONSISTENCY . 'triple_link_ambiguous';
    CONST string IMPORT_VALUE_SOURCE_NOT_A_NAME = test_paths::IMPORT_INCONSISTENCY . 'value_source_not_a_name';
    CONST string IMPORT_REFS_NOT_A_LIST = test_paths::IMPORT_INCONSISTENCY . 'phrase_refs_not_a_list';
    CONST string IMPORT_VERSION_NEWER_TEST = test_paths::IMPORT_INCONSISTENCY . 'version_newer_test' . self::JSON;
    // a json key given twice, which the import refuses before the decode keeps only the last of the two
    CONST string IMPORT_TRANSLATION_LANGUAGE_DOUBLE = test_paths::IMPORT_INCONSISTENCY . 'translation_language_double' . self::JSON;
    // a word with a translation and one without, for the round trip of import, export and compare
    CONST string IMPORT_TRANSLATIONS = test_paths::IMPORT_UNIT . 'translations' . self::JSON;
    CONST string IMPORT_TRIPLE_LINK_RENAME_1 = test_paths::IMPORT . 'triple_link_rename_1';
    CONST string IMPORT_TRIPLE_LINK_RENAME_2 = test_paths::IMPORT . 'triple_link_rename_2';
    CONST string IMPORT_TRIPLE_DESCRIPTION_1 = test_paths::IMPORT . 'triple_description_1';
    CONST string IMPORT_TRIPLE_DESCRIPTION_2 = test_paths::IMPORT . 'triple_description_2';
    CONST string IMPORT_TRIPLE_DESCRIPTION_3 = test_paths::IMPORT . 'triple_description_3';
    CONST string IMPORT_TYPES_CACHE_SYMBOL = test_paths::IMPORT . 'types_cache_symbol';
    CONST string IMPORT_TYPES_CACHE_UNIT = test_paths::IMPORT . 'types_cache_unit';
    CONST string IMPORT_NO_UPDATE = test_paths::IMPORT . 'no_update';
    CONST string IMPORT_NO_UPDATE_CHANGED = test_paths::IMPORT . 'no_update_changed';
    CONST string IMPORT_UPDATE_EXT = '_update';
    CONST string IMPORT_UNDO_EXT = '_undo';

    CONST string IMPORT_WARNING = test_paths::IMPORT . 'warning_and_error_test' . self::JSON;

    CONST string IMPORT_COMPANIES = test_paths::IMPORT . 'companies' . self::JSON;
    CONST string IMPORT_COUNTRY_ISO = test_paths::IMPORT_WIKIPEDIA . 'country-ISO-3166' . self::JSON;
    CONST string IMPORT_COUNTRY_ISO_WIKI = test_paths::IMPORT_WIKIPEDIA . 'country-ISO-3166-wiki' . self::JSON;
    CONST string IMPORT_COUNTRY_ISO_CONTEXT = test_paths::IMPORT_WIKIPEDIA . 'country-ISO-3166-context' . self::JSON;
    CONST string IMPORT_DEMOCRACY_INDEX = test_paths::IMPORT_WIKIPEDIA . 'democracy_index_table' . self::JSON;
    CONST string IMPORT_DEMOCRACY_INDEX_TXT = test_paths::IMPORT_WIKIPEDIA . 'democracy_index_table' . self::TXT;
    CONST string IMPORT_CURRENCY_CONVERT = test_paths::IMPORT_WIKIPEDIA . 'currency-convert' . self::JSON;
    CONST string IMPORT_CURRENCY_WIKI = test_paths::IMPORT_WIKIPEDIA . 'currency-wiki' . self::JSON;
    CONST string IMPORT_CURRENCY_CONTEXT = test_paths::IMPORT_WIKIPEDIA . 'currency-context' . self::JSON;
    // declares South Africa, South Sudan and North America as the triples {south of Africa},
    // {south of Sudan} and {north of America} like the main data
    CONST string IMPORT_TRAVEL_SCORING = test_paths::IMPORT . 'travel_scoring' . self::JSON;
    CONST string IMPORT_POPULISM_FERMI_ESTIMATE = test_paths::IMPORT . 'fermi_estimates' . self::JSON;
    CONST string IMPORT_TRUE_COST_BURGER = test_paths::IMPORT . 'true_costs_burger' . self::JSON;

    CONST string IMPORT_PORTFOLIO_SPLIT_CALC = test_paths::IMPORT . 'portfolio_split_calc' . self::JSON;
    // the csv of a bank statement of the positions and the import json that convert_csv creates from it by the format of
    // the use case file bank_position_csv.json (cfg_files::BANK_POSITION_CSV_FILE): the generated sample of the request
    // and the 42 holdings of portfolio_split_calculator.json with their tickers
    CONST string IMPORT_PORTFOLIO_CSV_PATH = test_paths::IMPORT . 'portfolio_csv' . DIRECTORY_SEPARATOR;
    CONST string IMPORT_PORTFOLIO_CSV_SAMPLE = self::IMPORT_PORTFOLIO_CSV_PATH . 'bank_positions_sample' . self::CSV;
    CONST string IMPORT_PORTFOLIO_CSV_SAMPLE_JSON = self::IMPORT_PORTFOLIO_CSV_PATH . 'bank_positions_sample' . self::JSON;
    CONST string IMPORT_PORTFOLIO_CSV_SPLIT = self::IMPORT_PORTFOLIO_CSV_PATH . 'bank_positions_portfolio_split' . self::CSV;
    CONST string IMPORT_PORTFOLIO_CSV_SPLIT_JSON = self::IMPORT_PORTFOLIO_CSV_PATH . 'bank_positions_portfolio_split' . self::JSON;
    // declares Nestlé S.A. as the triple {Nestlé kind of S.A.} like portfolio_split_calculator.json
    CONST string IMPORT_PORTFOLIO_INSTRUMENTS = test_paths::IMPORT . 'portfolio_instruments' . self::JSON;
    CONST string IMPORT_PORTFOLIO_REPORT = test_paths::IMPORT . 'portfolio_report' . self::JSON;
    CONST string IMPORT_PORTFOLIO_SPLIT_PARAMETERS_SAMPLE = test_paths::IMPORT . 'portfolio_split_parameters_sample' . self::JSON;
    CONST string IMPORT_TRAVEL_SCORING_VALUE_LIST = test_paths::IMPORT . 'travel_scoring_value_list' . self::JSON;
    CONST string IMPORT_WIKI_DEMOCRACY = test_paths::IMPORT_WIKIPEDIA . 'democracy_index_table' . self::JSON;

    // remaining JSON files in test/resources/import/, in alphabetical order
    // names {voltage kind of low} "low-voltage" like share_buy_sell_abb.json, because the XBRL fileset
    // names {low and voltage} "low voltage"
    CONST string IMPORT_ABB_2013 = test_paths::IMPORT . 'ABB_2013' . self::JSON;
    CONST string IMPORT_ABB_2017 = test_paths::IMPORT . 'ABB_2017' . self::JSON;
    CONST string IMPORT_ABB_2019 = test_paths::IMPORT . 'ABB_2019' . self::JSON;
    CONST string IMPORT_BASE_TEST_DATA = test_paths::IMPORT . 'base_test_data' . self::JSON;
    CONST string IMPORT_BUS_LINE_MEILEN_USTER = test_paths::IMPORT . 'BusLineMeilenUster' . self::JSON;
    CONST string IMPORT_CAR_COSTS = test_paths::IMPORT . 'car_costs' . self::JSON;
    CONST string IMPORT_CBAM_BLUEBERRY_PACKED = test_paths::IMPORT . 'CBAM_blueberry_packed' . self::JSON;
    CONST string IMPORT_COSTS_ELECTRICITY_WIKI_DE = test_paths::IMPORT . 'costs_electricity_wiki_de' . self::JSON;
    CONST string IMPORT_COSTS_ELECTRICITY_WIKI_EN = test_paths::IMPORT . 'costs_electricity_wiki_en' . self::JSON;
    // declares St. Gallen as the triple {Gallen is a Sankt} like pv_yield_switzerland.json
    CONST string IMPORT_COVID_19 = test_paths::IMPORT . 'COVID-19' . self::JSON;
    CONST string IMPORT_ELECTRICITY_PRICES = test_paths::IMPORT . 'electricity_prices' . self::JSON;
    CONST string IMPORT_FERMI_POLARISATION_US = test_paths::IMPORT . 'fermi_polarisation_us' . self::JSON;
    // declares non-controlling as the triple {controlling kind of non} like companies.json
    CONST string IMPORT_NESN_2019 = test_paths::IMPORT . 'NESN_2019' . self::JSON;
    CONST string IMPORT_PERSONAL_CLIMATE_GAS_EMISSIONS_TIMON = test_paths::IMPORT . 'personal_climate_gas_emissions_timon' . self::JSON;
    CONST string IMPORT_PRO_CONTRA_NPP_CH = test_paths::IMPORT . 'pro_contra_npp_ch' . self::JSON;
    CONST string IMPORT_PRO_CONTRA_NPP_CH_REPUBLIC = test_paths::IMPORT . 'pro_contra_npp_ch_republic' . self::JSON;
    CONST string IMPORT_REAL_ESTATE = test_paths::IMPORT . 'real_estate' . self::JSON;
    CONST string IMPORT_REFERENCES = test_paths::IMPORT . 'references' . self::JSON;
    CONST string IMPORT_THOMY_TEST = test_paths::IMPORT . 'THOMY_test' . self::JSON;
    CONST string IMPORT_ULTIMATUM_GAME = test_paths::IMPORT . 'Ultimatum_game' . self::JSON;
    CONST string IMPORT_WORK = test_paths::IMPORT . 'work' . self::JSON;

    // json files with sample data that only the full load of test/test_full_load.php imports
    CONST string IMPORT_AI_DEMAND = test_paths::IMPORT . 'ai_demand' . self::JSON;
    CONST string IMPORT_AI_MEDIATED_COMMUNICATION = test_paths::IMPORT . 'ai_mediated_communication' . self::JSON;
    CONST string IMPORT_AI_VALUE_PER_CAPITA = test_paths::IMPORT . 'ai_value_per_capita' . self::JSON;
    CONST string IMPORT_ALMENDE = test_paths::IMPORT . 'almende' . self::JSON;
    CONST string IMPORT_ANSER_TRUST_VS_FEAR = test_paths::IMPORT . 'anser_trush_vs_fear' . self::JSON;
    CONST string IMPORT_ATTENTION_DISTRIBUTION_WEALTH_POLITICS_COMMENTS = test_paths::IMPORT . 'attention_distribution_wealth_politics_comments' . self::JSON;
    CONST string IMPORT_ATTENTION_SCARCITY_VS_FREEDOM_OF_EXPRESSION = test_paths::IMPORT . 'attention_scarcity_vs_freedom_of_expression' . self::JSON;
    CONST string IMPORT_BACKFIRE_EFFECT = test_paths::IMPORT . 'backfire_effect' . self::JSON;
    CONST string IMPORT_CAR_COLOR_INTEREST_RATE_CORRELATION = test_paths::IMPORT . 'car_color_interest_rate_correlation' . self::JSON;
    CONST string IMPORT_CARBON_LEAKAGE_EFFECT = test_paths::IMPORT . 'carbon_leakage_effect' . self::JSON;
    CONST string IMPORT_CARBON_LEAKAGE_EVIDENCE = test_paths::IMPORT . 'carbon_leakage_evidence' . self::JSON;
    // declares CO2-eq as the triple {equivalent of CO2} like the main data
    CONST string IMPORT_CBAM_ALU = test_paths::IMPORT . 'CBAM_alu' . self::JSON;
    CONST string IMPORT_CBAM_COSTS = test_paths::IMPORT . 'CBAM_costs' . self::JSON;
    // declares CO2-eq as the triple {equivalent of CO2} like the main data
    CONST string IMPORT_CBAM_PREREQUISITE = test_paths::IMPORT . 'CBAM_ prerequisite' . self::JSON;
    CONST string IMPORT_CBAM_SETUP = test_paths::IMPORT . 'CBAM_setup' . self::JSON;
    CONST string IMPORT_CH_BANKING_AND_TAX = test_paths::IMPORT . 'ch_banking_and_tax' . self::JSON;
    CONST string IMPORT_CH_NEWS_ADVERB_MARKET = test_paths::IMPORT . 'ch_news_adverb_market' . self::JSON;
    CONST string IMPORT_CLIMATE_MITIGATION_VS_DAMAGE_COSTS = test_paths::IMPORT . 'climate_mitigation_vs_damage_costs' . self::JSON;
    CONST string IMPORT_CO2_WASTE_KEZO = test_paths::IMPORT . 'co2_waste_kezo' . self::JSON;
    CONST string IMPORT_CUMULATIVE_ANTHROPOGENIC_CO2_SINCE_1850 = test_paths::IMPORT . 'cumulative_anthropogenic_co2_since_1850' . self::JSON;
    CONST string IMPORT_DEMOCRATIZATION_OF_INTERNET_ATTENTION = test_paths::IMPORT . 'democratization_of_internet_attention' . self::JSON;
    CONST string IMPORT_EU_BANKING = test_paths::IMPORT . 'eu_banking' . self::JSON;
    CONST string IMPORT_EU_SOFTWARE_SOVEREIGNTY = test_paths::IMPORT . 'eu_software_sovereignty' . self::JSON;
    CONST string IMPORT_GDU_SAMPLE = test_paths::IMPORT . 'GDU_sample' . self::JSON;
    CONST string IMPORT_HEAT_AND_CLIMATE_POLITICS = test_paths::IMPORT . 'heat_and_climate_politics' . self::JSON;
    CONST string IMPORT_INCENTIVE_AND_TRUST = test_paths::IMPORT . 'incentive_and_trust' . self::JSON;
    CONST string IMPORT_INNER_CONFLICTS = test_paths::IMPORT . 'inner_conflicts' . self::JSON;
    CONST string IMPORT_INTERNET_SOLUTION_PROBLEM_MATRIX = test_paths::IMPORT . 'internet_solution_problem_matrix' . self::JSON;
    CONST string IMPORT_LIDAR = test_paths::IMPORT . 'lidar' . self::JSON;
    // declares CO2-eq as the triple {equivalent of CO2} like the main data
    CONST string IMPORT_METHANE_CLIMATE_METRICS = test_paths::IMPORT . 'methane_climate_metrics' . self::JSON;
    CONST string IMPORT_NPP_CH_COST_CALC = test_paths::IMPORT . 'npp_ch_cost_calc' . self::JSON;
    CONST string IMPORT_OVERSTIMULATION_TO_POPULISM_EVIDENCE_CHAIN = test_paths::IMPORT . 'overstimulation_to_populism_evidence_chain' . self::JSON;
    CONST string IMPORT_POWER_DEVOLUTION_PARADOX = test_paths::IMPORT . 'power_devolution_paradox' . self::JSON;
    // the global, German and Swiss remaining carbon budgets and the EU ETS numbers for emission_cap_reduction_rate_calculator.json
    CONST string IMPORT_REMAINING_CARBON_BUDGET_GLOBAL_DE_CH = test_paths::IMPORT . 'remaining_carbon_budget_global_de_ch' . self::JSON;
    CONST string IMPORT_SWISS_LIVESTOCK_WITHOUT_IMPORT = test_paths::IMPORT . 'swiss_livestock_without_import' . self::JSON;
    CONST string IMPORT_TAX_EFFECTS = test_paths::IMPORT . 'tax_effects' . self::JSON;
    CONST string IMPORT_TRUE_COSTS_CLIMATE_CHANGE = test_paths::IMPORT . 'true_costs_climate_change' . self::JSON;
    CONST string IMPORT_WHY_ASK_WHY = test_paths::IMPORT . 'why_ask_why' . self::JSON;
    // the topics of the forum comments of the author with the studies that support or contradict them
    CONST string IMPORT_AI_CODING_ASSISTANT_PRODUCTIVITY = test_paths::IMPORT . 'ai_coding_assistant_productivity_evidence' . self::JSON;
    CONST string IMPORT_CLIMATE_DAMAGE_ATTRIBUTION_BY_WEALTH = test_paths::IMPORT . 'climate_damage_attribution_by_wealth' . self::JSON;
    CONST string IMPORT_COGNITIVE_BIAS_REPLICATION = test_paths::IMPORT . 'cognitive_bias_effect_sizes_and_replication' . self::JSON;
    CONST string IMPORT_DELPHI_AND_CROWD_FORECASTING = test_paths::IMPORT . 'delphi_and_crowd_forecasting_accuracy' . self::JSON;
    CONST string IMPORT_MISINFORMATION_INTERVENTIONS = test_paths::IMPORT . 'misinformation_interventions_effect_sizes' . self::JSON;
    CONST string IMPORT_OWN_FORUM_COMMENTS_MODERATION = test_paths::IMPORT . 'own_forum_comments_moderation_stats' . self::JSON;
    CONST string IMPORT_PRESS_CODE_ONLINE_COVERAGE = test_paths::IMPORT . 'press_code_online_coverage' . self::JSON;
    CONST string IMPORT_SOLAR_VS_HUMAN_ENERGY_USE = test_paths::IMPORT . 'solar_energy_vs_human_energy_use' . self::JSON;
    CONST string IMPORT_EDGE_FIXED_GENERATED_NAME = test_paths::IMPORT_EDGE_CASES . 'fixed_generated_name' . self::JSON;
    CONST string IMPORT_EDGE_FIXED_NAME = test_paths::IMPORT_EDGE_CASES . 'fixed_name' . self::JSON;
    CONST string IMPORT_EDGE_GENERATED_NAME = test_paths::IMPORT_EDGE_CASES . 'generated_name' . self::JSON;
    CONST string IMPORT_LEFT_RIGHT_DATA = test_paths::IMPORT_PROTECTED_TOLERANCE . 'left_right_data' . self::JSON;
    CONST string IMPORT_REPUBLIK_TEST_INIT_DE = test_paths::IMPORT_PROTECTED_TOLERANCE . 'republik_test_init_de' . self::JSON;
    CONST string IMPORT_REPUBLIK_TEST_INIT_EN = test_paths::IMPORT_PROTECTED_TOLERANCE . 'republik_test_init_en' . self::JSON;
    CONST string IMPORT_MODERATION_LATENCY_VS_SPREAD = test_paths::IMPORT_PROTECTED_TOLERANCE . 'moderation_latency_vs_spread' . self::JSON;
    CONST string IMPORT_OSTRACISM = test_paths::IMPORT_PROTECTED_TOLERANCE . 'ostracism' . self::JSON;
    CONST string IMPORT_V_DEM_SAMPLE = test_paths::IMPORT_V_DEM . 'v_dem_sample' . self::JSON;
    CONST string IMPORT_WTW_SAMPLE = test_paths::IMPORT_V_DEM . 'wtw_sample' . self::JSON;
    // the users json of the 0.0.2 sample, next to the data json of each user (import_v002_files::data_file)
    CONST string IMPORT_V002_SAMPLE_USERS = test_paths::IMPORT_V002 . 'zukunft_v0.0.2_sample_users' . self::JSON;
    // the csv with the new password hashes in the home folder of the developer, which is never part of the repository
    CONST string IMPORT_V002_USER_HASH = 'zukunft_0_0_2_data' . DIRECTORY_SEPARATOR . 'zukunft_v0.0.2_user_hash.csv';
    CONST string IMPORT_CURRENCY_WIKIPEDIA = test_paths::IMPORT_WIKIPEDIA . 'currency' . self::JSON;
    // the summary of the Zurich page with a pronunciation in the lead text for the wikipedia refresh tests
    CONST string IMPORT_WIKIPEDIA_SUMMARY_ZURICH = test_paths::IMPORT_WIKIPEDIA_CACHE . 'summary_Zurich' . self::JSON;
    // the summary of the Geneva page as wikipedia sent it on 2026-11-10, never updated by a run
    CONST string IMPORT_WIKIPEDIA_SUMMARY_GENEVA = test_paths::IMPORT_WIKIPEDIA_CACHE . 'summary_Geneva' . self::JSON;
    // the description and the wikidata reference that the live wikipedia page gives the phrase of a
    // wikipedia refresh workflow, as an import json, so that a change of the live page is reported
    CONST string IMPORT_WIKIPEDIA_REFRESH_GENEVA = test_paths::IMPORT_WIKIPEDIA . 'refresh_geneva_city' . self::JSON;
    CONST string IMPORT_WIKIPEDIA_REFRESH_HEALTH = test_paths::IMPORT_WIKIPEDIA . 'refresh_health' . self::JSON;
    // the summary of the live wikipedia page of a refresh workflow as the last run has read it, written
    // by each run that reaches wikipedia and used instead of the live page if it cannot be read
    CONST string IMPORT_WIKIPEDIA_LIVE_GENEVA = test_paths::IMPORT_WIKIPEDIA_CACHE . 'live_Geneva' . self::JSON;
    CONST string IMPORT_WIKIPEDIA_LIVE_HEALTH = test_paths::IMPORT_WIKIPEDIA_CACHE . 'live_Health' . self::JSON;
    // the json converted from the wikidata cache that can be imported into the database
    CONST string IMPORT_WIKIDATA_TO_IMPORT_Q4917 = test_paths::IMPORT_WIKIDATA_TO_IMPORT . 'import_Q4917' . self::JSON;
    // the import json that the live wikidata entity gives with the phrases of the pod, as the refresh of a wikidata
    // reference offers it, written by the last run, so that a change of the live data is reported as such
    CONST string IMPORT_WIKIDATA_REFRESH_Q72 = test_paths::IMPORT_WIKIDATA . 'refresh_Q72' . self::JSON;
    CONST string IMPORT_WIKIDATA_REFRESH_Q4917 = test_paths::IMPORT_WIKIDATA . 'refresh_Q4917' . self::JSON;

    // the raw wikidata api responses used by the wikidata converter tests, so not import json
    CONST string IMPORT_WIKIDATA_P1082 = test_paths::IMPORT_WIKIDATA_CACHE . 'P1082' . self::JSON;
    CONST string IMPORT_WIKIDATA_P2284 = test_paths::IMPORT_WIKIDATA_CACHE . 'P2284' . self::JSON;
    CONST string IMPORT_WIKIDATA_Q72 = test_paths::IMPORT_WIKIDATA_CACHE . 'Q72' . self::JSON;
    CONST string IMPORT_WIKIDATA_Q167 = test_paths::IMPORT_WIKIDATA_CACHE . 'Q167' . self::JSON;
    CONST string IMPORT_WIKIDATA_Q4916 = test_paths::IMPORT_WIKIDATA_CACHE . 'Q4916' . self::JSON;
    CONST string IMPORT_WIKIDATA_Q4917 = test_paths::IMPORT_WIKIDATA_CACHE . 'Q4917' . self::JSON;
    // the criteria "population present" and "resident population" of the Zurich population values
    CONST string IMPORT_WIKIDATA_Q56229478 = test_paths::IMPORT_WIKIDATA_CACHE . 'Q56229478' . self::JSON;
    CONST string IMPORT_WIKIDATA_Q56229488 = test_paths::IMPORT_WIKIDATA_CACHE . 'Q56229488' . self::JSON;
    // the hand made wikidata answers of the converter unit tests and their expected import json
    CONST string IMPORT_WIKIDATA_UNIT_P2284 = test_paths::IMPORT_WIKIDATA_UNIT . 'P2284' . self::JSON;
    CONST string IMPORT_WIKIDATA_UNIT_Q4917 = test_paths::IMPORT_WIKIDATA_UNIT . 'Q4917' . self::JSON;
    CONST string IMPORT_WIKIDATA_UNIT_TARGET_Q4917 = test_paths::IMPORT_WIKIDATA_UNIT . 'import_Q4917' . self::JSON;
    // three real population values of Zurich without a unit: one without a criterion and two of the same year with a criterion each
    CONST string IMPORT_WIKIDATA_UNIT_P1082 = test_paths::IMPORT_WIKIDATA_UNIT . 'P1082' . self::JSON;
    CONST string IMPORT_WIKIDATA_UNIT_Q72 = test_paths::IMPORT_WIKIDATA_UNIT . 'Q72' . self::JSON;
    CONST string IMPORT_WIKIDATA_UNIT_TARGET_Q72 = test_paths::IMPORT_WIKIDATA_UNIT . 'import_Q72' . self::JSON;
    // the targets of the two examples since the property has the reference type wikidata property, which replace
    // IMPORT_WIKIDATA_UNIT_TARGET_Q72 and IMPORT_WIKIDATA_UNIT_TARGET_Q4917, and the population of Zurich with the
    // names of the pod: the triple "Zurich (city)" for Q72 and the word "population" for P1082
    CONST string IMPORT_WIKIDATA_UNIT_TARGET_Q72_PROPERTY_TYPE = test_paths::IMPORT_WIKIDATA_UNIT . 'import_Q72_property_type' . self::JSON;
    CONST string IMPORT_WIKIDATA_UNIT_TARGET_Q4917_PROPERTY_TYPE = test_paths::IMPORT_WIKIDATA_UNIT . 'import_Q4917_property_type' . self::JSON;
    CONST string IMPORT_WIKIDATA_UNIT_TARGET_Q72_POD_NAMES = test_paths::IMPORT_WIKIDATA_UNIT . 'import_Q72_pod_names' . self::JSON;
    // a hand made Zurich with one population claim per rule of the converter and its expected import json
    CONST string IMPORT_WIKIDATA_UNIT_CLAIM_RULES = test_paths::IMPORT_WIKIDATA_UNIT . 'claim_rules' . self::JSON;
    CONST string IMPORT_WIKIDATA_UNIT_TARGET_CLAIM_RULES = test_paths::IMPORT_WIKIDATA_UNIT . 'import_claim_rules' . self::JSON;
    // the euro prices of the US dollar as values of the listed pair "EUR per USD" and as the inverse of the
    // listed reverse pair "USD per EUR", and a hand made US dollar with a price of zero that has no inverse
    CONST string IMPORT_WIKIDATA_UNIT_TARGET_Q4917_CURRENCY_PAIR = test_paths::IMPORT_WIKIDATA_UNIT . 'import_Q4917_currency_pair' . self::JSON;
    CONST string IMPORT_WIKIDATA_UNIT_TARGET_Q4917_REVERSE_PAIR = test_paths::IMPORT_WIKIDATA_UNIT . 'import_Q4917_reverse_pair' . self::JSON;
    CONST string IMPORT_WIKIDATA_UNIT_CURRENCY_PRICE_ZERO = test_paths::IMPORT_WIKIDATA_UNIT . 'currency_price_zero' . self::JSON;
    // the units and criteria of the two examples, which the converter of the unit tests reads by their id
    // from test_paths::IMPORT_WIKIDATA_UNIT, so that a live capture of the cache folder does not change them
    CONST string IMPORT_WIKIDATA_UNIT_Q4916 = test_paths::IMPORT_WIKIDATA_UNIT . 'Q4916' . self::JSON;
    CONST string IMPORT_WIKIDATA_UNIT_Q56229478 = test_paths::IMPORT_WIKIDATA_UNIT . 'Q56229478' . self::JSON;
    CONST string IMPORT_WIKIDATA_UNIT_Q56229488 = test_paths::IMPORT_WIKIDATA_UNIT . 'Q56229488' . self::JSON;
    // a hand made item without a name used as unit and as criterion; Q0 is no wikidata id
    CONST string IMPORT_WIKIDATA_UNIT_Q0 = test_paths::IMPORT_WIKIDATA_UNIT . 'Q0' . self::JSON;
    // no longer read by the converter, which reads IMPORT_WIKIDATA_UNIT_Q0 instead; kept until the developer retires it
    CONST string IMPORT_WIKIDATA_Q0 = test_paths::IMPORT_WIKIDATA_CACHE . 'Q0' . self::JSON;

    // XBRL filesets (zipped instance + taxonomy delivered by an issuer)
    CONST string IMPORT_XBRL_ABB_2013_ZIP = test_paths::IMPORT_XBRL_ZIP . 'abb-2013-xbrl_fileset-20131231' . self::ZIP;
    CONST string IMPORT_XBRL_ABB_2013_DIR = test_paths::IMPORT_XBRL . 'abb-2013-xbrl_fileset-20131231' . DIRECTORY_SEPARATOR;
    CONST string IMPORT_XBRL_ABB_2013 = self::IMPORT_XBRL_ABB_2013_DIR . 'abb-2013-xbrl_fileset-20131231' . self::JSON;
    // a hand reduced facts snippet of the ABB 2013 instance and the expected conversion
    // the json file name mirrors xbrl::FACTS_JSON_SUFFIX
    CONST string FACTS_JSON_SUFFIX = '_json';
    CONST string IMPORT_XBRL_SAMPLE_NAME = 'sample';
    CONST string IMPORT_XBRL_SAMPLE_XML = self::IMPORT_XBRL_ABB_2013_DIR . self::IMPORT_XBRL_SAMPLE_NAME . self::XML;
    CONST string IMPORT_XBRL_SAMPLE_JSON = self::IMPORT_XBRL_ABB_2013_DIR . self::IMPORT_XBRL_SAMPLE_NAME . self::FACTS_JSON_SUFFIX . self::JSON;
    CONST string IMPORT_XBRL_CONFLICT_XML = test_paths::IMPORT_XBRL . 'sample_conflict' . self::XML;
    CONST string IMPORT_XBRL_PERIOD_XML = test_paths::IMPORT_XBRL . 'sample_period' . self::XML;
    // hand made facts of a divide unit, a divide unit with a product of measures and a plain unit
    CONST string IMPORT_XBRL_UNIT_XML = test_paths::IMPORT_XBRL . 'sample_unit' . self::XML;
    CONST string IMPORT_XBRL_MISSING_NAME = 'does_not_exist';

    CONST string FIXED_DB_CSV = 'list' . self::CSV;
    // the rows of a class before the ids have been renumbered, to check that no row is lost
    CONST string FIXED_DB_UNSORTED_CSV = 'list_unsorted' . self::CSV;
    // the rows before and after the renumbering with the name instead of the id of a linked row
    CONST string FIXED_DB_UNSORTED_TEXT_REF_CSV = 'list_unsorted_with_text_ref' . self::CSV;
    CONST string FIXED_DB_SORTED_TEXT_REF_CSV = 'list_sorted_with_text_ref' . self::CSV;
    // a csv with an empty line, a quoted comma and a line with fewer values than the header
    CONST string FIXED_DB_BROKEN_CSV = 'list_broken' . self::CSV;
    // a csv file that does not exist to test the reading error
    CONST string FIXED_DB_MISSING_CSV = 'list_missing' . self::CSV;
    // the expected types of a class, stored in the folder of that class e.g. the component types
    CONST string FIXED_DB_TYPES_CSV = 'list_types' . self::CSV;

    // for the SQL formatter
    CONST string SQL_FORMAT_TEST = 'word_update_log_0022004000002_user' . self::SQL;
    CONST string SQL_FORMAT_TEST_MYSQL = 'word_update_log_0022004000002_user_mysql' . self::SQL;
    CONST string SQL_FORMAT_TEST_INSERT = 'word_insert_log_0111005000001' . self::SQL;
    CONST string SQL_FORMAT_TEST_INSERT_MYSQL = 'word_insert_log_0111005000001_mysql' . self::SQL;
    // the prepared insert statement without the change log function
    CONST string SQL_FORMAT_TEST_INSERT_PREPARED = 'source_insert_01110011000' . self::SQL;
    CONST string SQL_FORMAT_TEST_INSERT_PREPARED_MYSQL = 'source_insert_01110011000_mysql' . self::SQL;
    CONST string SQL_FORMAT_TEST_UPDATE = 'word_update_0022004000002' . self::SQL;
    CONST string SQL_FORMAT_TEST_UPDATE_MYSQL = 'word_update_0022004000002_mysql' . self::SQL;
    CONST string SQL_FORMAT_TEST_SELECT = 'word_by_id' . self::SQL;
    CONST string SQL_FORMAT_TEST_SELECT_MYSQL = 'word_by_id_mysql' . self::SQL;
    // a select that joins a second object, so that its user table alias (ul2) is longer than the
    // standard table alias (l2) and each of the two is padded with the width of its own column
    CONST string SQL_FORMAT_TEST_SELECT_JOINED = 'component_link_by_view_id' . self::SQL;
    CONST string SQL_FORMAT_TEST_SELECT_JOINED_MYSQL = 'component_link_by_view_id_mysql' . self::SQL;
    // a select with two joins, which are aligned with each other, and with the sort and the paging
    // lines of a change log query (see change::load_sql)
    CONST string SQL_FORMAT_TEST_SELECT_SORTED = 'change_by_group_name_of_grp_big' . self::SQL;
    CONST string SQL_FORMAT_TEST_SELECT_SORTED_MYSQL = 'change_by_group_name_of_grp_big_mysql' . self::SQL;
    // a select that is a union of selects, because a prime value is selected by its phrase ids
    // and therefore one sub select per value is needed (see sandbox_multi::load_sql_by_ids_union)
    CONST string SQL_FORMAT_TEST_UNION = 'value_prime_p3_by_user_list_by_ids_2' . self::SQL;
    CONST string SQL_FORMAT_TEST_UNION_MYSQL = 'value_prime_p3_by_user_list_by_ids_2_mysql' . self::SQL;
    // a union whose where conditions are bracketed or groups, which are formatted with one or part per line
    CONST string SQL_FORMAT_TEST_OR_GROUP = 'value_list_by_phr_lst_all_p5' . self::SQL;
    // a delete log function without the prepared test call and with the delete statements of the row
    CONST string SQL_FORMAT_TEST_DELETE_LOG = 'word_delete_log' . self::SQL;
    CONST string SQL_FORMAT_TEST_DELETE_LOG_MYSQL = 'word_delete_log_mysql' . self::SQL;
    CONST string SQL_FORMAT_TEST_COUNT = 'user_list_by_count_changes' . self::SQL;
    CONST string SQL_FORMAT_TEST_COUNT_MYSQL = 'user_list_by_count_changes_mysql' . self::SQL;
    CONST string SQL_FORMAT_TEST_COUNT_USER = 'user_list_by_count_user_rows' . self::SQL;
    CONST string SQL_FORMAT_TEST_COUNT_USER_MYSQL = 'user_list_by_count_user_rows_mysql' . self::SQL;
    CONST string SQL_FORMAT_TEST_SUM = 'user_log_sum_list_by_server_time' . self::SQL;
    CONST string SQL_FORMAT_TEST_SUM_MYSQL = 'user_log_sum_list_by_server_time_mysql' . self::SQL;
    CONST string SQL_FORMAT_TEST_CREATE = 'db_cache_page_create' . self::SQL;
    CONST string SQL_FORMAT_TEST_CREATE_MYSQL = 'db_cache_page_create_mysql' . self::SQL;
    // the create of a table with its user sandbox table and the column comments
    CONST string SQL_FORMAT_TEST_CREATE_USER = 'source_create' . self::SQL;

    // for the JSON formatter
    CONST string JSON_FORMAT_TEST_WORDS = 'words_compact' . self::JSON;
    CONST string JSON_FORMAT_TEST_VALUE_LIST = 'value_list_compact' . self::JSON;
    CONST string JSON_FORMAT_TEST_LONG_LINE = 'long_line_expanded' . self::JSON;
    // the word names that json_validation accepts although they join other words e.g. the unit symbol kWh
    CONST string JSON_WORD_JOIN_EXCEPTIONS = test_paths::UNIT_JSON . 'word_join_exceptions' . self::TXT;

    const array TEST_DATA_FILES = [
        self::IMPORT_POPULISM_FERMI_ESTIMATE,
        self::IMPORT_PORTFOLIO_SPLIT_CALC,
        self::IMPORT_PORTFOLIO_INSTRUMENTS,
        self::IMPORT_PORTFOLIO_REPORT,
        self::IMPORT_PORTFOLIO_SPLIT_PARAMETERS_SAMPLE,
        self::IMPORT_TRUE_COST_BURGER,
    ];

    const array TEST_DATA_FILES_NOT_REVIEWED = [
        self::IMPORT_TRAVEL_SCORING,
        self::IMPORT_TRAVEL_SCORING_VALUE_LIST,
        self::IMPORT_ABB_2013,
        self::IMPORT_ABB_2017,
        self::IMPORT_ABB_2019,
        self::IMPORT_NESN_2019,
        self::IMPORT_REAL_ESTATE,
        self::IMPORT_ULTIMATUM_GAME,
        self::IMPORT_COVID_19,
        self::IMPORT_PERSONAL_CLIMATE_GAS_EMISSIONS_TIMON,
        self::IMPORT_PRO_CONTRA_NPP_CH,
        self::IMPORT_PRO_CONTRA_NPP_CH_REPUBLIC,
        self::IMPORT_THOMY_TEST,
        self::IMPORT_BASE_TEST_DATA,
        self::IMPORT_BUS_LINE_MEILEN_USTER,
        self::IMPORT_CAR_COSTS,
        self::IMPORT_CBAM_BLUEBERRY_PACKED,
        self::IMPORT_COSTS_ELECTRICITY_WIKI_DE,
        self::IMPORT_COSTS_ELECTRICITY_WIKI_EN,
        self::IMPORT_ELECTRICITY_PRICES,
        self::IMPORT_FERMI_POLARISATION_US,
        self::IMPORT_REFERENCES,
        self::IMPORT_WORK,
        // added at the end, so that the id of the objects used by the system tests does not change
        self::IMPORT_AI_MEDIATED_COMMUNICATION,
        self::IMPORT_ALMENDE,
        self::IMPORT_ANSER_TRUST_VS_FEAR,
        self::IMPORT_CARBON_LEAKAGE_EFFECT,
        self::IMPORT_CBAM_SETUP,
        self::IMPORT_CBAM_PREREQUISITE,
        self::IMPORT_CBAM_ALU,
        self::IMPORT_CBAM_COSTS,
        self::IMPORT_CO2_WASTE_KEZO,
        self::IMPORT_EU_BANKING,
        self::IMPORT_EU_SOFTWARE_SOVEREIGNTY,
        self::IMPORT_GDU_SAMPLE,
        self::IMPORT_HEAT_AND_CLIMATE_POLITICS,
        self::IMPORT_INCENTIVE_AND_TRUST,
        self::IMPORT_INTERNET_SOLUTION_PROBLEM_MATRIX,
        self::IMPORT_METHANE_CLIMATE_METRICS,
        self::IMPORT_NPP_CH_COST_CALC,
        self::IMPORT_POWER_DEVOLUTION_PARADOX,
        self::IMPORT_TRUE_COSTS_CLIMATE_CHANGE,
        self::IMPORT_EDGE_FIXED_GENERATED_NAME,
        self::IMPORT_EDGE_FIXED_NAME,
        self::IMPORT_EDGE_GENERATED_NAME,
        self::IMPORT_REPUBLIK_TEST_INIT_DE,
        self::IMPORT_REPUBLIK_TEST_INIT_EN,
        self::IMPORT_V_DEM_SAMPLE,
        self::IMPORT_WTW_SAMPLE,
        self::IMPORT_CURRENCY_WIKIPEDIA,
        self::IMPORT_WIKIDATA_TO_IMPORT_Q4917,
        self::IMPORT_CLIMATE_MITIGATION_VS_DAMAGE_COSTS,
        self::IMPORT_XBRL_SAMPLE_JSON,
        // appended at the end, so that the id of the objects used by the system tests does not change
        self::IMPORT_AI_DEMAND,
        self::IMPORT_CAR_COLOR_INTEREST_RATE_CORRELATION,
        self::IMPORT_DEMOCRATIZATION_OF_INTERNET_ATTENTION,
        self::IMPORT_INNER_CONFLICTS,
        self::IMPORT_LEFT_RIGHT_DATA,
        self::IMPORT_SWISS_LIVESTOCK_WITHOUT_IMPORT,
        self::IMPORT_WHY_ASK_WHY,
        self::IMPORT_ATTENTION_DISTRIBUTION_WEALTH_POLITICS_COMMENTS,
        self::IMPORT_ATTENTION_SCARCITY_VS_FREEDOM_OF_EXPRESSION,
        self::IMPORT_MODERATION_LATENCY_VS_SPREAD,
        self::IMPORT_OSTRACISM,
        self::IMPORT_CUMULATIVE_ANTHROPOGENIC_CO2_SINCE_1850,
        self::IMPORT_CH_BANKING_AND_TAX,
        self::IMPORT_CH_NEWS_ADVERB_MARKET,
        self::IMPORT_BACKFIRE_EFFECT,
        self::IMPORT_TAX_EFFECTS,
        self::IMPORT_AI_VALUE_PER_CAPITA,
        self::IMPORT_OVERSTIMULATION_TO_POPULISM_EVIDENCE_CHAIN,
        self::IMPORT_CARBON_LEAKAGE_EVIDENCE,
        self::IMPORT_REMAINING_CARBON_BUDGET_GLOBAL_DE_CH,
        self::IMPORT_AI_CODING_ASSISTANT_PRODUCTIVITY,
        self::IMPORT_CLIMATE_DAMAGE_ATTRIBUTION_BY_WEALTH,
        self::IMPORT_COGNITIVE_BIAS_REPLICATION,
        self::IMPORT_DELPHI_AND_CROWD_FORECASTING,
        self::IMPORT_MISINFORMATION_INTERVENTIONS,
        self::IMPORT_OWN_FORUM_COMMENTS_MODERATION,
        self::IMPORT_PRESS_CODE_ONLINE_COVERAGE,
        self::IMPORT_SOLAR_VS_HUMAN_ENERGY_USE,
        self::IMPORT_LIDAR,
    ];


    /*
     * cleanup
     */

    // queries to check if removing of the test rows is complete
    const string CLEAN_CHECK_WORDS = test_paths::DB_CLEANUP . 'test_words.sql';
    const string CLEAN_CHECK_VERBS = test_paths::DB_CLEANUP . 'test_verbs.sql';
    const string CLEAN_CHECK_TRIPLES = test_paths::DB_CLEANUP . 'test_triples.sql';
    const string CLEAN_CHECK_SOURCES = test_paths::DB_CLEANUP . 'test_sources.sql';
    const string CLEAN_CHECK_REFS = test_paths::DB_CLEANUP . 'test_refs.sql';
    const string CLEAN_CHECK_GROUPS = test_paths::DB_CLEANUP . 'test_groups.sql';
    const string CLEAN_CHECK_FORMULAS = test_paths::DB_CLEANUP . 'test_formulas.sql';
    const string CLEAN_CHECK_VIEWS = test_paths::DB_CLEANUP . 'test_views.sql';
    const string CLEAN_CHECK_COMPONENTS = test_paths::DB_CLEANUP . 'test_components.sql';
    const string CLEAN_CHECK_CHANGES = test_paths::DB_CLEANUP . 'test_changes.sql';
    const array CLEAN_CHECKS = array(
        self::CLEAN_CHECK_WORDS,
        self::CLEAN_CHECK_VERBS,
        self::CLEAN_CHECK_TRIPLES,
        self::CLEAN_CHECK_SOURCES,
        self::CLEAN_CHECK_REFS,
        self::CLEAN_CHECK_GROUPS,
        self::CLEAN_CHECK_FORMULAS,
        self::CLEAN_CHECK_VIEWS,
        self::CLEAN_CHECK_COMPONENTS,
        self::CLEAN_CHECK_CHANGES,
    );


    /*
     * functions
     */

    /**
     * @param string $lan the code id of the language of the start page e.g. "de"
     * @return string the path of the static start page that the test run writes in the language from the template
     *                START_PAGE e.g. index_de.html, and START_PAGE itself for the default language
     */
    static function start_page_file(string $lan): string
    {
        return test_paths::DOCROOT . DIRECTORY_SEPARATOR . html_base::start_page_file_name($lan);
    }
}
