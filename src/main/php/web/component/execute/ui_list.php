<?php

/*

    web/component/execute/ui_list.php - create the html for listed related to an object
    ---------------------------------

    function to create the pure HTML frontend code to display lists of objects related to a given object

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

include_once html_paths::CONST . 'icons.php';
include_once html_paths::FORMULA . 'formula.php';
include_once html_paths::FORMULA . 'formula_calc.php';
include_once html_paths::FORMULA . 'formula_link_list.php';
include_once html_paths::FORMULA . 'formula_list.php';
include_once html_paths::GROUP . 'group.php';
include_once html_paths::EXECUTE . 'calculator.php';
include_once html_paths::EXECUTE . 'ui_log.php';
include_once html_paths::HELPER . 'config.php';
include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HELPER . 'number_format.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'html_selector.php';
include_once html_paths::LOG . 'change_log_list.php';
include_once html_paths::HTML . 'list_sort.php';
include_once html_paths::HTML . 'rest_call.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::PHRASE . 'term_list.php';
include_once html_paths::REF . 'ref_list.php';
include_once html_paths::REF . 'source.php';
include_once html_paths::REF . 'source_list.php';
include_once html_paths::RESULT . 'result.php';
include_once html_paths::VALUE . 'value.php';
include_once html_paths::TYPES . 'type_object.php';
//include_once html_paths::RESULT . 'result_list.php';
include_once html_paths::USER . 'user_message.php';
//include_once html_paths::VALUE . 'value_list.php';
include_once html_paths::VERB . 'verb.php';
include_once html_paths::COMPONENT . 'component.php';
include_once html_paths::VIEW . 'view.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::SANDBOX . 'combine_named.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::SANDBOX . 'sandbox.php';
include_once html_paths::SANDBOX . 'sandbox_value.php';
include_once html_paths::SHARED_CALC . 'phrase_kinds.php';
include_once html_paths::SHARED_CALC . 'prior_operand.php';
include_once html_paths::SHARED_CONST . 'chars.php';
include_once html_paths::SHARED_CONST . 'files.php';
include_once html_paths::SHARED_HELPER . 'Config.php';
include_once html_paths::SHARED_CONST . 'triples.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::SHARED_TYPES . 'api_types.php';
include_once html_paths::SHARED_TYPES . 'verbs.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'library.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_ENUM . 'foaf_direction.php';
include_once html_paths::SHARED_ENUM . 'languages.php';
include_once html_paths::SHARED_ENUM . 'table_forms.php';

use Closure;
use Zukunft\ZukunftCom\main\php\web\component\component;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_calc;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link_list;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\group\group;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\helper\number_format;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\html_selector;
use Zukunft\ZukunftCom\main\php\web\html\list_sort;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\log\change_log_list;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\phrase\term_list;
use Zukunft\ZukunftCom\main\php\web\ref\ref_list;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\web\result\result_list;
use Zukunft\ZukunftCom\main\php\web\types\type_object;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\verb\verb;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\web\sandbox\combine_named;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\shared\calc\phrase_kinds;
use Zukunft\ZukunftCom\main\php\shared\calc\prior_operand;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Config as shared_config;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\table_forms;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;

class ui_list extends ui_base
{

    // the names of the config text value with the explanation of the start view (start_intro_text)
    const array START_INTRO_NAMES = [triples::PINNED_VIEWS, triples::PINNED_START_VIEW, words::DESCRIPTION];

    // the steps of a table with related columns, each booked with its own time next to the component type in the
    // url to html time of the time report (see data_object::html_step), so that a slow table shows its slow part
    const string STEP_START_PAGE_DATA = 'start page data';
    const string STEP_TABLE_NUMBERS = 'table numbers';
    const string STEP_TABLE_COLUMNS = 'table own columns';
    const string STEP_TABLE_RESULTS = 'table results';
    const string STEP_TABLE_CHECK = 'table result check';
    const string STEP_TABLE_SOURCES = 'table sources';
    const string STEP_TABLE_DEFINITIONS = 'table definitions';
    const string STEP_TABLE_HTML = 'table html';
    const string STEP_TABLE_CHARTS = 'table charts';
    // the steps of the numbers of a calculator page and of its report (calculator_numbers)
    const string STEP_CALC_CHECK = 'calculator result check';
    const string STEP_CALC_COPIES = 'calculator copies';
    // the parts of the result check of a table or a calculator page (check_results), so that a slow check shows
    // whether the search of the operands, the merge of the page list or the calculation takes the time
    const string STEP_CHECK_MISSING = 'result check missing operands';
    const string STEP_CHECK_PAGE_LIST = 'result check page list';
    const string STEP_CHECK_CALC = 'result check calculation';
    const string STEP_CHECK_EXPRESSION = 'result check expression';
    // the steps of a calculation with other numbers e.g. per cell of the sensitivity table or per preset, so that a
    // slow server page or pdf shows whether the new calculation, the lookup of the levels, the text or the verdict
    // of a cell takes the time
    const string STEP_RECALCULATE = 'calculator recalculation';
    const string STEP_SENSITIVITY_CHANGES = 'sensitivity changes';
    const string STEP_SENSITIVITY_TEXT = 'sensitivity text';
    const string STEP_SENSITIVITY_VERDICT = 'sensitivity verdict';
    // the parts of a calculator page (system_page::calculation_result), so that a slow page shows which part takes
    // the time; the steps above within a part are booked for themselves and not for the part
    const string STEP_CALC_INPUT = 'calculator input';
    const string STEP_CALC_NUMBERS = 'calculator numbers';
    const string STEP_CALC_TABLE = 'calculator table';
    const string STEP_CALC_SENSITIVITY = 'calculator sensitivity table';
    const string STEP_CALC_VERDICT = 'calculator verdict';
    const string STEP_CALC_PAGE_CHECK = 'calculator page check';
    const string STEP_CALC_DIAGRAMS = 'calculator diagrams';
    const string STEP_CALC_DETAILS = 'calculator detail tables';
    const string STEP_CALC_NOTES = 'calculator notes';
    const string STEP_CALC_SOURCES = 'calculator sources';
    const string STEP_CALC_SCRIPT = 'calculator script';
    // the parts of the pdf of the calculator editor (calculator_definition_report::writer) besides the page itself
    const string STEP_PDF_CACHE = 'pdf page cache';
    const string STEP_PDF_LEAD = 'pdf lead and arguments';
    const string STEP_PDF_HTML = 'pdf html conversion';
    const string STEP_PDF_SETUP = 'pdf setup';
    // the text of each step above shown to the user below the loading text (step_text)
    const array MESSAGES_BY_STEP = [
        self::STEP_START_PAGE_DATA => msg_id::PAGE_LOADING_STEP_START_PAGE_DATA,
        self::STEP_TABLE_NUMBERS => msg_id::PAGE_LOADING_STEP_TABLE_NUMBERS,
        self::STEP_TABLE_COLUMNS => msg_id::PAGE_LOADING_STEP_TABLE_COLUMNS,
        self::STEP_TABLE_RESULTS => msg_id::PAGE_LOADING_STEP_TABLE_RESULTS,
        self::STEP_TABLE_CHECK => msg_id::PAGE_LOADING_STEP_TABLE_CHECK,
        self::STEP_TABLE_SOURCES => msg_id::PAGE_LOADING_STEP_TABLE_SOURCES,
        self::STEP_TABLE_DEFINITIONS => msg_id::PAGE_LOADING_STEP_TABLE_DEFINITIONS,
        self::STEP_TABLE_HTML => msg_id::PAGE_LOADING_STEP_TABLE_HTML,
        self::STEP_TABLE_CHARTS => msg_id::PAGE_LOADING_STEP_TABLE_CHARTS,
        self::STEP_CALC_CHECK => msg_id::PAGE_LOADING_STEP_CALC_CHECK,
        self::STEP_CALC_COPIES => msg_id::PAGE_LOADING_STEP_CALC_COPIES,
        self::STEP_CHECK_MISSING => msg_id::PAGE_LOADING_STEP_CHECK_MISSING,
        self::STEP_CHECK_PAGE_LIST => msg_id::PAGE_LOADING_STEP_CHECK_PAGE_LIST,
        self::STEP_CHECK_CALC => msg_id::PAGE_LOADING_STEP_CHECK_CALC,
        self::STEP_CHECK_EXPRESSION => msg_id::PAGE_LOADING_STEP_CHECK_EXPRESSION,
        self::STEP_RECALCULATE => msg_id::PAGE_LOADING_STEP_RECALCULATE,
        self::STEP_SENSITIVITY_CHANGES => msg_id::PAGE_LOADING_STEP_SENSITIVITY_CHANGES,
        self::STEP_SENSITIVITY_TEXT => msg_id::PAGE_LOADING_STEP_SENSITIVITY_TEXT,
        self::STEP_SENSITIVITY_VERDICT => msg_id::PAGE_LOADING_STEP_SENSITIVITY_VERDICT,
        self::STEP_CALC_INPUT => msg_id::PAGE_LOADING_STEP_CALC_INPUT,
        self::STEP_CALC_NUMBERS => msg_id::PAGE_LOADING_STEP_CALC_NUMBERS,
        self::STEP_CALC_TABLE => msg_id::PAGE_LOADING_STEP_CALC_TABLE,
        self::STEP_CALC_SENSITIVITY => msg_id::PAGE_LOADING_STEP_CALC_SENSITIVITY,
        self::STEP_CALC_VERDICT => msg_id::PAGE_LOADING_STEP_CALC_VERDICT,
        self::STEP_CALC_PAGE_CHECK => msg_id::PAGE_LOADING_STEP_CALC_PAGE_CHECK,
        self::STEP_CALC_DIAGRAMS => msg_id::PAGE_LOADING_STEP_CALC_DIAGRAMS,
        self::STEP_CALC_DETAILS => msg_id::PAGE_LOADING_STEP_CALC_DETAILS,
        self::STEP_CALC_NOTES => msg_id::PAGE_LOADING_STEP_CALC_NOTES,
        self::STEP_CALC_SOURCES => msg_id::PAGE_LOADING_STEP_CALC_SOURCES,
        self::STEP_CALC_SCRIPT => msg_id::PAGE_LOADING_STEP_CALC_SCRIPT,
        self::STEP_PDF_CACHE => msg_id::PAGE_LOADING_STEP_PDF_CACHE,
        self::STEP_PDF_LEAD => msg_id::PAGE_LOADING_STEP_PDF_LEAD,
        self::STEP_PDF_HTML => msg_id::PAGE_LOADING_STEP_PDF_HTML,
        self::STEP_PDF_SETUP => msg_id::PAGE_LOADING_STEP_PDF_SETUP,
    ];

    // put between the html id of a number and the count of a cell that shows the number again,
    // e.g. the year of a detail table, so that every cell id is unique on a page
    const string CALC_CELL_REPEAT = '-';
    // between the label of a selector option and its number e.g. European residual mix — 523 g/kWh [3]
    const string CALC_OPTION_SEP = ' — ';
    // the header of the row number of a detail table
    const string CALC_ROW_NUMBER_HEAD = '#';
    // the separator of the cells of a table as csv and the chars that put a cell in quotes, the same as calculator_json.js
    const string CSV_SEPARATOR = ';';
    const string CSV_QUOTE_CHARS = ";\"\r\n";
    // the icon of the button to remove an instance of a repeated field and the instances that a field keeps
    const string CALC_REMOVE_ICON = 'fas fa-times';
    const int CALC_MIN_INSTANCES = 1;
    // a warning ignores only the float noise of a calculation e.g. 0.7 + 0.3 - 1, but no real excess
    const int CALC_WARNING_DECIMALS = 12;
    // a check row ignores only the float noise of a calculation, relative to the size of the numbers
    const float CALC_CHECK_TOLERANCE = 1e-9;
    // in front of the phrase id of a selector option without a number, so that the option value can never be read as a number
    const string CALC_OPTION_PHRASE = 'phrase';
    // in the hint of a field where the number of its source is shown; without it the number follows the hint
    const string CALC_HINT_SOURCE = '[n]';
    // the placeholders of a text, the same as calculator_json.js TEXT_PATTERN
    const string CALC_TEXT_PATTERN = '/\{(num|source|result):([^{}]*)\}/';
    // the style of the verdict by the state: below minus the threshold, above the threshold and in between
    const array CALC_VERDICT_STATES = ['yes', 'no', 'open'];
    // the style of a number of the sensitivity table by the same state and the index of the state in between
    const array CALC_VERDICT_STYLES = [styles::CALC_POSITIVE, styles::CALC_NEGATIVE, ''];
    const int CALC_VERDICT_OPEN = 2;
    // the decimals of a change in a cell of the sensitivity table, like the script of the page
    const int SENSITIVITY_CHANGE_DECIMALS = 2;
    // a change of a share in whole percent e.g. " (-18 %)", because a cell is an indication
    const int SENSITIVITY_PERCENT_DECIMALS = 0;
    // a change in a cell of the sensitivity table e.g. " (+0.25)"
    const string SENSITIVITY_CHANGE_START = ' (';
    const string SENSITIVITY_CHANGE_END = ')';
    const string SENSITIVITY_PLUS = '+';
    // in the hint of a row a phrase in curly brackets is shown as its number with the unit e.g. {PV capacity}
    // or as the plain number e.g. {yield factor|number}, so that a sub text shows the live numbers of the page
    const string CALC_HINT_NUMBER_PATTERN = '/\{([^{}|]+)(\|number)?\}/';
    // a placeholder of a hint, which is a phrase name, with the unit behind it if it has one e.g.
    // "{result:EPS 2027 estimate:2} CHF", whose unit is the unit of that operand and does not name the unit of the row;
    // %s is the quoted unit, the same as calculator_json.js HINT_OPERAND_PATTERN
    const string CALC_HINT_OPERAND_PATTERN = '/\{[^{}]*\}(?:\s*%s)?/u';
    // the unit as a whole term of a hint, not as part of a word or a longer unit e.g. "kWh" of "kWh/kWp", "kW" of
    // "kW⋅h" or of "CHF/(kW)", whose parts are joined by chars::DIV, UNIT_DIVISOR_JOIN or UNIT_TIMES and a derived part
    // is in brackets (phrase::unit_part_text); %s is the quoted unit, the same as calculator_json.js HINT_UNIT_PATTERN
    const string CALC_HINT_UNIT_PATTERN = '/(?<![\p{L}\p{N}\/·⋅])(?<![\/·⋅]\()%s(?![\p{L}\p{N}\/·⋅])(?!\)[\/·⋅])/u';
    // the html id and the keys of the calculation data of a calculator page, which the browser
    // script reads to repeat the calculation (see calculator_script and calculator.js)
    const string CALC_DATA_ID = 'calc-data';
    const string CALC_NUMBERS = 'numbers';
    const string CALC_RESULTS = 'results';
    const string CALC_INPUTS = 'inputs';
    // per field the html id of its number, its unit and decimals with the keys of a cell and the save vars of a number field
    const string CALC_FIELDS = 'fields';
    const string CALC_FIELD_SAVE = 'save';
    const string CALC_CELLS = 'cells';
    // what the script updates besides the cells; a page without them has no such key
    const string CALC_WARNINGS = 'warnings';
    const string CALC_WARNINGS_ID = 'calc-warnings';
    const string CALC_WARNING_TEXT = 'text';
    const string CALC_CHECKS = 'checks';
    const string CALC_CHECK_EXPECTED = 'expected';
    const string CALC_CHECK_STATUS_SUFFIX = '-status';
    const string CALC_CHECK_ID = 'id';
    const string CALC_CHECK_MATCH = 'match';
    const string CALC_CHECK_DIFFERS = 'differs';
    const string CALC_DIAGRAMS = 'diagrams';
    const string CALC_DIAGRAM_ID = 'calc-diagram-';
    const string CALC_DIAGRAM_LEGEND_SUFFIX = '-legend';
    // from a phrase over the group and its item to the follower triple of the item
    const int TABLE_DEFINITION_LEVELS = 3;
    // the html id of the field of the name of a case, the same in calculator_json.js
    const string CALC_CASE_FIELD_ID = 'caseName';
    const string CALC_DIAGRAM_LABEL = 'label';
    const string CALC_DIAGRAM_NUMBERS = 'numbers';
    const string CALC_DIAGRAM_LINES = 'lines';
    const string CALC_DIAGRAM_UNIT = 'unit';
    const string CALC_DIAGRAM_TITLES = 'titles';
    const string CALC_DIAGRAM_MARK = '●';
    const string CALC_DIAGRAM_TEXT_TAG = 'span';
    const string CALC_FORMAT = 'format';
    const string CALC_CELL_NUMBER = 'number';
    const string CALC_CELL_UNIT = 'unit';
    const string CALC_CELL_PERCENT = 'percent';
    const string CALC_CELL_SIGNED = 'signed';
    const string CALC_CELL_FACTOR = 'factor';
    const string CALC_CELL_DECIMALS = 'decimals';
    const string CALC_CELL_PERCENT_DECIMALS = 'percent_decimals';
    const string CALC_CELL_PLUS = 'plus';
    const string CALC_CELL_SUB = 'sub';
    // the page of the unit phrase that the unit behind the number links to, '' for a unit without a link
    const string CALC_CELL_UNIT_URL = 'unit_url';
    const string CALC_DEC_POINT = 'dec_point';
    const string CALC_UNIT_SEP = 'unit_sep';
    const string CALC_THOUSAND_SEP = 'thousand_sep';
    const string CALC_PERCENT_DECIMALS = 'percent_decimals';
    const string CALC_HIGH_ROUND = 'high_round';
    const string CALC_DIGITS = 'digits';
    const string CALC_ROUGH_DIGITS = 'rough_digits';
    // the phrases of a value that make it a property of a calculator field and not the number of the field
    const array CALC_FIELD_PROPERTIES = [triples::FIELD_LIMIT_DOWN, triples::FIELD_LIMIT_UP, triples::FIELD_STEP, words::CONFIDENCE, triples::CALCULATOR_DECIMALS, triples::CALCULATOR_RESULT_WIDTH];
    const string CALC_POSITIVE = 'positive';
    const string CALC_NEGATIVE = 'negative';
    // the names of the chemical formulas e.g. "CO2", whose digits the scripts write as subscript (view_exe)
    const string CALC_CHEMICAL_FORMULAS = 'chemical_formulas';

    // per html id of a number how often a calculator cell of this renderer has shown it (see calculator_cell_id)
    private array $cell_counts = [];
    // per calculator cell id that this renderer has written the number and the format of the cell
    private array $cell_plan = [];
    // per phrase id of a calculator page the request cache and the values and results that the results of the page use (see page_operands)
    private array $operands_by_page = [];
    // per value object the value itself and per phrase if the value has it, because each cell of a
    // calculator page searches all numbers of the page, but the phrases of a number do not change;
    // the value is kept, so that a new object with a reused object id is not mixed up
    private array $has_phrase_by_val = [];
    // per check row and per diagram of the page what the browser script updates (see calculator_script)
    private array $check_plan = [];
    private array $diagram_plan = [];

    /**
     * HTML for a list of words or triples
     * @param word|db_object $wrd the object that should be used to select the related objects e.g. the triple "canton of Zurich"
     * @param phrase_list|null $phr_lst the cached list of phrases for initial display without backend call
     * @return string the html code to start a new form and display the tile
     */
    function parents_of_word(word|db_object $wrd, user_message $msg, ?phrase_list $phr_lst = null): string
    {
        return $this->phrases($wrd->phrase(), foaf_direction::UP, $msg, $this->related_list($wrd, $phr_lst));
    }

    /**
     * HTML for a list of words or triples
     * @param word|db_object $wrd the object that should be used to select the related objects e.g. the triple "canton of Zurich"
     * @param phrase_list|null $phr_lst the cached list of phrases for initial display without backend call
     * @return string the html code to start a new form and display the tile
     */
    function children_of_word(word|db_object $wrd, user_message $msg, ?phrase_list $phr_lst = null): string
    {
        $children = $this->children($wrd, $msg, $phr_lst);
        return $this->children_html($wrd, $children);
    }

    /**
     * HTML for the children of a phrase that are words, e.g. "Euro" of the children of currency
     * @param word|db_object $wrd the phrase whose children are shown e.g. the triple "mathematical constant"
     * @param phrase_list|null $phr_lst the cached list of phrases for initial display without backend call
     * @return string the html code of the child words or an empty string if there are none
     */
    function child_words(word|db_object $wrd, user_message $msg, ?phrase_list $phr_lst = null): string
    {
        $children = $this->children($wrd, $msg, $phr_lst);
        return $this->children_html($wrd, $children->only_words($msg));
    }

    /**
     * HTML for the children of a phrase that are triples, e.g. "Swiss franc" of the children of currency
     * @param word|db_object $wrd the phrase whose children are shown e.g. the word "currency"
     * @param phrase_list|null $phr_lst the cached list of phrases for initial display without backend call
     * @return string the html code of the child triples or an empty string if there are none
     */
    function child_triples(word|db_object $wrd, user_message $msg, ?phrase_list $phr_lst = null): string
    {
        $children = $this->children($wrd, $msg, $phr_lst);
        return $this->children_html($wrd, $children->only_triples($msg));
    }

    /**
     * @param word|db_object $wrd the phrase whose children are selected
     * @param phrase_list|null $phr_lst the cached list of phrases for initial display without backend call
     * @return phrase_list the subclasses of the phrase, i.e. the phrases that "are a" this phrase
     */
    private function children(word|db_object $wrd, user_message $msg, ?phrase_list $phr_lst): phrase_list
    {
        $result = new phrase_list;
        $phr_cac = $this->related_list($wrd, $phr_lst);
        $is_vrb = $this->is_verb();
        if ($phr_cac != null and $is_vrb != null) {
            $result = $phr_cac->parents($wrd->phrase(), $msg, $is_vrb);
        }
        return $result;
    }

    /**
     * @param word|db_object $wrd the phrase whose children are shown
     * @param phrase_list $children the selected children e.g. only the words
     * @return string the html code of the children with the header or an empty string if there are no children
     */
    private function children_html(word|db_object $wrd, phrase_list $children): string
    {
        $result = '';
        $is_vrb = $this->is_verb();
        if (!$children->is_empty() and $is_vrb != null) {
            $phr = $wrd->phrase();
            $html = new html_base();
            if ($children->count() == 1) {
                // a single child reads as the full statement, e.g. "Euro is a currency";
                // name_link() is already safe html, the verb and phrase names are user input
                // rendered raw by dsp_text_h2 below, so escape them (stored xss via the name)
                $header = $children->name_link() . ' ' . $html->esc($is_vrb->name()) . ' ' . $html->esc($phr->name());
            } else {
                // several children get a header of the word plural and the verb plural,
                // e.g. "currencies are", followed by the list of the child phrases
                $plural = $wrd->get_plural();
                if ($plural == null or $plural == '') {
                    $plural = $phr->name();
                }
                $header = $html->esc($plural) . ' ' . $html->esc($is_vrb->plural_reverse());
            }
            // start with a line break and the header as an h4 subtitle, then (for several
            // children) the linked child phrases
            $result = $html->br() . $html->dsp_text_h2($header);
            if ($children->count() > 1) {
                $result .= $children->name_link();
            }
        }
        return $result;
    }

    /**
     * @return verb|null the verb "is a" of the frontend cache, which links a child to its parent
     */
    private function is_verb(): ?verb
    {
        global $ui_sys;
        return $ui_sys?->typ_lst_cache?->vrb?->get_by_code_id(verbs::IS);
    }

    /**
     * prefer the related phrases loaded together with the word or triple (api_types::INCL_RELATED)
     * over the general phrase cache so that the page shows the phrases related to this object
     *
     * @param word|db_object $wrd the object shown to the user e.g. the word "US dollar"
     * @param phrase_list|null $phr_lst the cached list of phrases given by the caller
     * @return phrase_list|null the related phrases of the object or the given cache list
     */
    private function related_list(word|phrase|db_object $wrd, ?phrase_list $phr_lst): ?phrase_list
    {
        if ($wrd::class == word::class or $wrd::class == triple::class) {
            if ($wrd->phr_lst != null) {
                $phr_lst = $wrd->phr_lst;
            }
        }
        return $phr_lst;
    }

    /**
     * HTML for the phrases that are an alias of the given phrase
     * e.g. for "US dollar" the line 'has aliases: $, U.S. dollar'
     * where "$" links to the word page and "aliases" to the verb page
     *
     * @param word|db_object $wrd the object shown to the user e.g. the word "US dollar"
     * @param phrase_list|null $phr_lst the cached list of phrases for initial display without backend call
     * @return string the html code with the alias line or an empty string if there is no alias
     */
    function phrase_aliases(word|db_object $wrd, user_message $msg, ?phrase_list $phr_lst = null): string
    {
        return $this->phrases_by_verb($wrd, verbs::ALIAS, msg_id::PHRASE_ALIAS, msg_id::PHRASE_ALIASES, $phr_lst, $msg);
    }

    /**
     * HTML for the symbols of the given phrase
     * e.g. for "US dollar" the line 'has symbol: USD'
     * where "USD" links to the word page and "symbol" to the verb page
     *
     * @param word|db_object $wrd the object shown to the user e.g. the word "US dollar"
     * @param phrase_list|null $phr_lst the cached list of phrases for initial display without backend call
     * @return string the html code with the symbol line or an empty string if there is no symbol
     */
    function phrase_symbols(word|db_object $wrd, user_message $msg, ?phrase_list $phr_lst = null): string
    {
        return $this->phrases_by_verb($wrd, verbs::SYMBOL, msg_id::PHRASE_SYMBOL, msg_id::PHRASE_SYMBOLS, $phr_lst, $msg);
    }

    /**
     * HTML for the phrases related to the given phrase excluding the alias and symbol entries
     * because these are already shown by the phrase_aliases and phrase_symbols components
     *
     * @param word|db_object $wrd the object shown to the user e.g. the word "US dollar"
     * @param phrase_list|null $phr_lst the cached list of phrases for initial display without backend call
     * @return string the html code with the remaining related phrases
     */
    function phrases_related_ex_symbols(word|db_object $wrd, user_message $msg, ?phrase_list $phr_lst = null): string
    {
        return $this->phrases_related_ex_verbs($wrd, $phr_lst, [verbs::SYMBOL, verbs::ALIAS], $msg);
    }

    /**
     * HTML for the phrases related to the given phrase excluding the alias, symbol and "is a"
     * entries, because the alias and symbol have their own components and the "is a" parents
     * are already shown in the page subtitle (e.g. on the default word page); a phrase without an
     * "is a" parent gets the form to define it as one of the categories first (see define_form)
     *
     * @param word|db_object $wrd the object shown to the user e.g. the word "US dollar"
     * @param phrase_list|null $phr_lst the cached list of phrases for initial display without backend call
     * @param data_object|null $cfg the request cache with the categories that the phrase can be defined as
     * @param bool $test_mode true to build the define form without a backend call
     * @param array $url_arr the url of the shown page as back target of the triple add view
     * @return string the html code with the define form and the remaining related phrases
     */
    function phrases_related_ex_subtitle(
        word|db_object $wrd,
        user_message   $msg,
        ?phrase_list   $phr_lst = null,
        ?data_object   $cfg = null,
        bool           $test_mode = false,
        array          $url_arr = []
    ): string
    {
        $phr_cac = $this->related_list($wrd, $phr_lst);
        $result = $this->define_form($wrd->phrase(), $phr_cac, $msg, $cfg, $test_mode, $url_arr);
        $ex_vrb_lst = [verbs::SYMBOL, verbs::ALIAS, verbs::IS];
        return $result . $this->phrases_related_ex_verbs($wrd, $phr_lst, $ex_vrb_lst, $msg, true);
    }

    /**
     * the plus icon of a word or triple that has no "is a" parent yet, which reveals the form to define
     * it as one of the categories, e.g. "define lugano as [city] add" (like the formula link icon); the
     * button opens the triple add view with the phrase, the verb "is a" and the selected category
     * preselected, so the user checks the new triple before the save
     *
     * @param phrase $phr the shown word or triple
     * @param phrase_list|null $phr_cac the related phrases of the shown phrase with its triples
     * @param user_message $msg to report a problem of the category load
     * @param data_object|null $cfg the request cache with the categories that can be selected
     * @param bool $test_mode true to build the form without a backend call
     * @param array $url_arr the url of the shown page as back target
     * @return string the html code of the icon and the hidden form, empty if the phrase has an "is a" parent
     */
    private function define_form(
        phrase       $phr,
        ?phrase_list $phr_cac,
        user_message $msg,
        ?data_object $cfg,
        bool         $test_mode,
        array        $url_arr
    ): string
    {
        global $ui_sys;

        $result = '';
        $is_vrb = $ui_sys?->typ_lst_cache?->vrb?->get_by_code_id(verbs::IS);
        // without the related phrases or the verb it is unknown whether the phrase has a parent
        if ($phr->id() != 0 and $phr_cac != null and $is_vrb != null) {
            // the "is a" triples with the phrase as from side are its parents
            if ($phr_cac->children($phr, $msg, $is_vrb)->is_empty()) {
                $pane = $this->define_pane($phr, $is_vrb, $msg, $cfg, $test_mode, $url_arr);
                $result = $this->toggle_pane(
                    styles::DEFINE_PHRASE_PANE, icons::ADD, msg_id::DEFINE_PHRASE, msg_id::DEFINE_PHRASE_BLOCKED, $pane);
            }
        }
        return $result;
    }

    /**
     * the pane that the define icon reveals: the text, the category selector and the add button, or the
     * reason why nothing can be defined, i.e. a user without login or no category to select
     *
     * @param phrase $phr the shown word or triple without an "is a" parent
     * @param verb $is_vrb the verb "is a" of the new triple
     * @param user_message $msg to report a problem of the category load
     * @param data_object|null $cfg the request cache with the categories that can be selected
     * @param bool $test_mode true to build the form without a backend call
     * @param array $url_arr the url of the shown page as back target
     * @return string the html code of the pane
     */
    private function define_pane(
        phrase       $phr,
        verb         $is_vrb,
        user_message $msg,
        ?data_object $cfg,
        bool         $test_mode,
        array        $url_arr
    ): string
    {
        global $mtr;

        $html = new html_base();
        $blocked = html_base::change_blocked();
        $ctg_lst = $cfg?->ctg_lst ?? new phrase_list();
        // a user without login cannot save the triple, so the categories are not even read; the request
        // cache is filled by the unit tests only, so outside of them the categories come from the backend
        if ($ctg_lst->is_empty() and !$test_mode and !$blocked) {
            $ctg_lst->load_by_verb($is_vrb, foaf_direction::UP, $msg);
        }
        if ($blocked) {
            $pane = $html->dsp_notification($mtr->txt(msg_id::CHANGE_BLOCKED_FOR_IP_USER));
        } elseif ($ctg_lst->is_empty()) {
            $pane = $mtr->txt(msg_id::INFO_NO_CATEGORY_TO_SELECT);
        } else {
            $lib = new library();
            $form_name = views::TRIPLE_ADD_DETAIL;
            $fields = $this->hidden_fields([
                url_var::MASK => html_base::view_for_url(views::TRIPLE_ADD_DETAIL),
                url_var::PHRASE_FROM => $phr->id(),
                url_var::VERB => $is_vrb->id()
            ], $url_arr);
            $define_txt = $mtr->txt(msg_id::INFO_DEFINE_PHRASE_AS);
            $text = $lib->msg_var_replace($define_txt, msg_id::VAR_PHRASE_NAME, $html->esc($phr->name()));
            $sel = $ctg_lst->selector($form_name, 0, url_var::PHRASE_TO, msg_id::FORM_SELECT_PHRASE_TO);
            $button = $html->form_submit($mtr->txt(msg_id::SYSTEM_BUTTON_ADD));
            $pane = $html->form_start($form_name) . $fields . $text . $sel . $button . $html->form_end();
        }
        return $pane;
    }

    /**
     * the hidden fields of a form that opens another view: the given url vars followed by the shown
     * page as '9'-prefixed back target
     *
     * @param array $url_vars the url vars that the form sends e.g. the mask and the phrase
     * @param array $url_arr the url of the shown page as back target
     * @return string the html code of the hidden fields
     */
    private function hidden_fields(array $url_vars, array $url_arr): string
    {
        $html = new html_base();
        $result = '';
        foreach ($url_vars + html_base::back_url_array($url_arr) as $key => $val) {
            $result .= $html->form_hidden($key, (string)$val);
        }
        return $result;
    }

    /**
     * HTML for the phrases related to the given phrase excluding the triples linked by the
     * verbs in $ex_vrb_lst (an empty list shows all related phrases)
     * sorted with the highest impact first e.g. for stocks the highest market capitalisation
     *
     * @param word|db_object $wrd the object shown to the user e.g. the word "US dollar"
     * @param phrase_list|null $phr_lst the cached list of phrases for initial display without backend call
     * @param array $ex_vrb_lst the code ids of the verbs whose triples should not be shown
     * @param bool $grouped true to group the phrases by verb (each verb a linked header) as on
     *                      the default word/triple page; false for a flat impact-sorted list
     * @return string the html code with the remaining related phrases
     */
    private function phrases_related_ex_verbs(
        word|phrase|db_object $wrd,
        ?phrase_list          $phr_lst,
        array                 $ex_vrb_lst,
        user_message          $msg,
        bool                  $grouped = false
    ): string
    {
        global $ui_sys;

        // the object can be a phrase directly (e.g. the related-phrases component) or a
        // word/triple that carries one
        if ($wrd::class == phrase::class) {
            $phr = $wrd;
        } else {
            $phr = $wrd->phrase();
        }
        $result = '';
        $phr_cac = $this->related_list($wrd, $phr_lst);
        $vrb_cac = $ui_sys?->typ_lst_cache?->vrb;
        if ($phr_cac != null and $vrb_cac != null) {
            $vrb_ids = [];
            foreach ($ex_vrb_lst as $vrb_code_id) {
                $vrb_ids[] = $vrb_cac->id($vrb_code_id);
            }
            if ($grouped) {
                $result = $phr_cac->name_link_grouped_by_verb($phr, $vrb_ids, $msg);
            } else {
                $result = $phr_cac->parent_triples_ex_verbs($phr, $vrb_ids, $msg)->name_link_by_impact();
            }
        }
        return $result;
    }

    /**
     * HTML for the phrases linked to the given phrase by the given verb
     * e.g. for "US dollar" and the alias verb the line 'has aliases: $, U.S. dollar'
     * where "$" links to the word page and "aliases" to the verb page
     *
     * @param word|db_object $wrd the object shown to the user e.g. the word "US dollar"
     * @param string $vrb_code_id the code id of the verb to select the related phrases
     * @param msg_id $msg_one the text for the verb link if there is one related phrase
     * @param msg_id $msg_many the text for the verb link if there are several related phrases
     * @param phrase_list|null $phr_lst the cached list of phrases for initial display without backend call
     * @return string the html code with the related phrase line or an empty string if there is none
     */
    private function phrases_by_verb(
        word|db_object $wrd,
        string         $vrb_code_id,
        msg_id         $msg_one,
        msg_id         $msg_many,
        ?phrase_list   $phr_lst,
        user_message   $msg
    ): string
    {
        global $mtr;
        global $ui_sys;

        $html = new html_base();
        $result = '';
        $vrb = $ui_sys?->typ_lst_cache?->vrb?->get_by_code_id($vrb_code_id);
        $phr_cac = $this->related_list($wrd, $phr_lst);
        if ($vrb != null and $phr_cac != null) {
            $lst = $phr_cac->parents($wrd->phrase(), $msg, $vrb);
            if (!$lst->is_empty()) {
                $msg = $msg_one;
                if ($lst->count() > 1) {
                    $msg = $msg_many;
                }
                $vrb_lnk = $html->ref($html->url_back(views::VERB, $vrb->id()), $mtr->txt($msg));
                $result = $html->span(
                    $mtr->txt(msg_id::PHRASE_HAS) . ' ' . $vrb_lnk . ': ' . $lst->name_link(),
                    styles::TEXT_NOWRAP
                );
            }
        }
        return $result;
    }

    /**
     * HTML for the list of words and triples assigned to the given formula in order of impact
     * @param formula|db_object $frm the formula whose assigned phrases should be shown
     * @param data_object|null $cac the cached formula links and phrases for a display without a backend call
     * @param bool $test_mode true to skip the api load and use only the passed cache for a reproducible result
     * @return string the html code with the linked names of the assigned phrases
     */
    function phrases_of_formula(formula|db_object $frm, user_message $msg, ?data_object $cac = null, bool $test_mode = false): string
    {
        global $ui_sys;

        $page = new system_page();
        $result = $page->system_sub_tile($msg, msg_id::FORM_SUB_TITLE_ASSIGNED_PHRASES);

        // a formula loaded for its page carries its assigned phrases directly (like a word's
        // related formulas), so use that list; otherwise fall back to the formula link cache or,
        // outside the unit tests, an api load - never the full phrase list, which is not the
        // assignment of this formula
        if ($frm::class == formula::class and $frm->phr_lst != null) {
            $phr_lst = $frm->phr_lst;
        } else {
            $lnk_lst = $cac?->frm_lnk_lst;
            $phr_lst = new phrase_list();
            // the default cache is an empty list, so an empty cache triggers the backend call
            if ($lnk_lst != null and !$lnk_lst->is_empty()) {
                $phr_lst = $lnk_lst->get_phrase_list($cac->phr_lst, $msg);
            } elseif (!$test_mode) {
                // TODO Prio 2 decide if and when a reloading via api is done
                $lnk_lst = new formula_link_list();
                $lnk_lst->load_by_formula_id($frm->id(), $msg);
                $phr_lst = $lnk_lst->get_phrase_list($cac?->phr_lst ?? new phrase_list(), $msg);
            }
        }
        // the number of phrases shown at once comes from the frontend config
        // (config.yaml "user > frontend > lists > limit > phrase list")
        if ($ui_sys?->cfg !== null) {
            $row_limit = $ui_sys->cfg->get_by(
                [triples::PHRASE_LIST, words::LIMIT, words::LISTS, words::FRONTEND, words::USER],
                $msg, config::LIMIT_NAME_LIST);
        } else {
            $row_limit = config::LIMIT_NAME_LIST;
        }
        $result .= $phr_lst->name_link([], $row_limit);
        return $result;
    }

    /**
     * the triples that use the given verb as a blank separated list of the triple names with a
     * link to each triple, used by the verb default page and the verb edit and delete pages
     *
     * TODO Prio 2 move to a component exe part class
     *
     * @param db_object|null $dbo the verb whose triples should be listed
     * @param user_message $msg to report a missing cache or an unexpected selection object
     * @param data_object|null $cfg the request cache with the preloaded triples
     * @return string the linked triple names or the message that the verb is not used for triples
     */
    function triple_list(
        ?db_object   $dbo,
        user_message $msg,
        ?data_object $cfg = null,
        array        $url_arr = [],
    ): string
    {
        global $mtr;

        $result = '';
        if ($dbo == null) {
            log_err_msg_ui('the verb is missing to select the triples of a verb', $msg);
        } elseif ($dbo::class == verb::class) {
            // a verb loaded for its page carries all its triples (see verb::load_by_id_with_related),
            // whereas the page cache holds only the triples of the shown phrases, so it would list
            // the triples of the verb that happen to be on the page and not all of them
            $trp_lst = $dbo->trp_lst;
            if ($trp_lst == null and $cfg?->trp_lst != null) {
                $trp_lst = clone $cfg->trp_lst;
                $trp_lst = $trp_lst->get_by_verb($dbo, $msg);
            }
            // without the preloaded triples the list cannot be created, and showing the not-used
            // message would tell the user that the verb has no triples, which is not known here
            if ($trp_lst == null) {
                log_err_msg_ui('the triple cache is missing to select the triples of a verb', $msg);
            } else {
                $result = $trp_lst->display($msg, $url_arr, $this->configured_link_limit($msg));
                if ($result == '') {
                    $result = $mtr->txt(msg_id::NOT_USED_FOR_TRIPLES);
                }
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to be a selection for triples', $msg);
        }
        return $result;
    }

    /**
     * the number of links shown at once, e.g. the triples that use a verb on the verb page
     * (config.yaml "user > frontend > lists > limit > link list")
     *
     * @param user_message $msg to report a problem of reading the config
     * @return int the maximum number of links to show
     */
    private function configured_link_limit(user_message $msg): int
    {
        global $ui_sys;

        $result = config::LIMIT_LINK_LIST;
        if ($ui_sys?->cfg !== null) {
            $result = (int)$ui_sys->cfg->get_by(
                [triples::LINK_LIST, words::LIMIT, words::LISTS, words::FRONTEND, words::USER],
                $msg, config::LIMIT_LINK_LIST);
        }
        return $result;
    }

    /**
     * the components of the given view as a table with one row per component showing the
     * position number, the component name with a link to the component and the position type,
     * sorted by the position in the view, used by the view default, add and edit pages
     *
     * @param db_object|null $dbo the view whose components should be listed
     * @param user_message $msg to report a missing cache or an unexpected selection object
     * @param array $url_arr the url vars of the calling page for the back link of the action icons
     * @return string the component table or the message that the view has no components
     */
    function view_components(?db_object $dbo, user_message $msg, array $url_arr = []): string
    {
        global $mtr;
        global $ui_sys;

        $result = '';
        // without the view cache the list cannot be created, and showing the no-components
        // message would tell the user that the view is empty, which is not known here
        if ($dbo == null or $ui_sys?->typ_lst_cache == null) {
            log_err_msg_ui('the view or the view cache is missing to list the components of a view', $msg);
        } elseif ($dbo::class == view::class) {
            // the shown view object of the url carries no components, so they are taken from
            // the request cache that also provides the views for the page rendering itself
            $msk = $ui_sys->typ_lst_cache->get_view_by_id($dbo->id());
            $cmp_lst = $msk?->get_component_list();
            $html = new html_base();
            $rows = '';
            $last_pos = 0;
            if ($cmp_lst == null or $cmp_lst->is_empty()) {
                $result = $mtr->txt(msg_id::INFO_VIEW_HAS_NO_COMPONENTS);
            } else {
                // the table is not cut by the configured name list limit, because the position
                // numbers are only useful if complete and the number of components of one view
                // is bounded by its layout; the position type name comes from the type cache
                $pos_typ_lst = $ui_sys->typ_lst_cache->pos_typ;
                foreach ($cmp_lst->sorted_by_position() as $cmp) {
                    $rows .= $html->tr(
                        $html->td((string)$cmp->position)
                        . $html->td($cmp->name_link([], '', views::COMPONENT))
                        . $html->td($pos_typ_lst?->name($cmp->pos_type_id) ?? '')
                        . $html->td($this->component_link_icons($cmp, $url_arr)));
                    // a component without a position does not move the end of the list
                    $last_pos = $cmp->position ?? $last_pos;
                }
            }
            // the add row follows the listed components, so the new component is linked at the end
            $rows .= $this->component_add_row($dbo, $last_pos + 1);
            if ($rows != '') {
                $result .= $html->tbl($rows, styles::STYLE_BORDERLESS_GREY);
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to be a selection for components', $msg);
        }
        return $result;
    }

    /**
     * the edit and the delete icon of one component link of a view, so that the user can change
     * e.g. the position type of the link or remove the component from the view
     *
     * @param component $cmp the component whose link to the shown view can be changed
     * @param array $url_arr the url vars of the calling page for the back link
     * @return string the html code of the two action icons, empty if the link id is not known
     */
    private function component_link_icons(component $cmp, array $url_arr = []): string
    {
        global $mtr;

        $result = '';
        // a component of a view that the api sends without the link id cannot be changed by id
        if ($cmp->link_id != 0) {
            $html = new html_base();
            $result = $html->change_icon($html->url_back(views::COMPONENT_LINK_EDIT, $cmp->link_id, $url_arr),
                    icons::EDIT, $mtr->txt(msg_id::COMPONENT_LINK_EDIT))
                . $html->icon_link(views::COMPONENT_LINK_DEL, $cmp->link_id,
                    icons::DEL, $mtr->txt(msg_id::COMPONENT_UNLINK), $url_arr);
        }
        return $result;
    }

    /**
     * the last row of the component list of a view: a component selector and the add action that
     * opens the confirm page which links the selected component to the view, so that the user can
     * extend a view from the view page instead of opening the component link add form
     *
     * the back target is not set, because the confirm step replaces it by the default page of the
     * created object (see frontend::url_to_action)
     *
     * @param view|db_object $msk the view the selected component should be linked to
     * @param int $pos the position of the new component, which is the end of the view
     * @return string the html code of the add row, empty if no component can be selected
     */
    private function component_add_row(view|db_object $msk, int $pos): string
    {
        global $mtr;
        global $ui_sys;

        $result = '';
        // every component that the frontend cache knows can be added to the view
        $cmp_names = $ui_sys?->typ_lst_cache?->msk_sys?->component_names() ?? [];
        // a view that is not yet saved cannot be linked and an empty cache has nothing to select
        if ($msk->id() != 0 and $cmp_names != []) {
            $html = new html_base();
            $form_name = views::COMPONENT_LINK_ADD;
            $fields = $html->form_view_hidden(views::COMPONENT_LINK_ADD)
                . $html->form_hidden(url_var::STEP, url_var::STEP_CONFIRM)
                . $html->form_hidden(url_var::VIEW, (string)$msk->id())
                . $html->form_hidden(url_var::POSITION, (string)$pos);
            $selector = $this->component_add_selector($form_name, $cmp_names);
            // the add text is in the position column and so outside the form of the next column
            $add_text = $html->button_submit_text($mtr->txt(msg_id::ADD), $form_name);
            $form = $html->form_start($form_name) . $fields . $selector . $html->form_end();
            $result = $html->tr($html->td($add_text) . $html->td($form) . $html->td('') . $html->td(''));
        }
        return $result;
    }

    /**
     * the selector of the components that can be added to the shown view; it is filled here and
     * not by ListBase::selector, because the components come from the view cache as a name list:
     * a component_list in the view list would include the component renderer and with it the
     * view list into itself (see the include block of component_list)
     *
     * the selector fills the table cell, which the table already sizes for the column, and the
     * column and the add text say what is selected, so the field needs no label and shows the
     * short empty entry with the tooltip instead
     *
     * @param string $form_name the form that posts the selected component
     * @param array $cmp_names the name of every selectable component keyed by its database id
     * @return string the html code of the component selector
     */
    private function component_add_selector(string $form_name, array $cmp_names): string
    {
        global $mtr;

        $sel = new html_selector();
        $sel->lst = $cmp_names;
        $sel->name = url_var::COMPONENT;
        $sel->form = $form_name;
        $sel->selected = 0;
        $sel->label_id = msg_id::FORM_SELECT_COMPONENT;
        $sel->style = view_styles::COL_SM_12;
        $sel->with_label = false;
        $sel->dummy_text = $mtr->txt(msg_id::PLEASE_SELECT_SHORT);
        $sel->tooltip = $mtr->txt(msg_id::SELECT_TO_ADD);
        return $sel->display();
    }

    /**
     * the views that use the given component as a comma separated list of the view names with
     * a link to each view, used by the component default page
     *
     * @param db_object|null $dbo the component whose views should be listed
     * @param user_message $msg to report a missing cache or an unexpected selection object
     * @return string the linked view names or the message that the component is not used in views
     */
    function component_views(?db_object $dbo, user_message $msg): string
    {
        global $mtr;
        global $ui_sys;

        $result = '';
        // without the view cache the list cannot be created, and showing the not-used
        // message would tell the user that the component is unused, which is not known here
        if ($dbo == null or $ui_sys?->typ_lst_cache?->msk_sys == null) {
            log_err_msg_ui('the component or the view cache is missing to list the views of a component', $msg);
        } elseif ($dbo instanceof component) {
            // instanceof, because the component page passes a component_exe child object
            // collect the views of the request cache that use the component, keyed and sorted
            // by name so the html order never depends on the cache order (see docs/llm/frontend.md)
            $names = [];
            foreach ($ui_sys->typ_lst_cache->msk_sys->lst() as $msk) {
                foreach ($msk->get_component_list()->lst() as $cmp) {
                    if ($cmp->id() == $dbo->id()) {
                        $names[$msk->name()] = $msk->name_link([], '', views::VIEW);
                    }
                }
            }
            if ($names == []) {
                $result = $mtr->txt(msg_id::INFO_NOT_USED_IN_VIEWS);
            } else {
                ksort($names, SORT_NATURAL);
                $row_limit = $this->configured_name_list_limit($msg);
                $result = implode(', ', array_slice(array_values($names), 0, $row_limit));
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to be a selection for views', $msg);
        }
        return $result;
    }

    /**
     * the number of names shown at once in a general name list, from the frontend config
     * (config.yaml "user > frontend > lists > limit > name list"); the shared limit of
     * view_components and component_views
     * @param user_message $msg to report a config read problem
     * @return int the maximum number of names to show
     */
    private function configured_name_list_limit(user_message $msg): int
    {
        global $ui_sys;
        $result = config::LIMIT_NAME_LIST;
        if ($ui_sys?->cfg !== null) {
            $result = (int)$ui_sys->cfg->get_by(
                [triples::NAME_LIST, words::LIMIT, words::LISTS, words::FRONTEND, words::USER],
                $msg, config::LIMIT_NAME_LIST);
        }
        return $result;
    }

    /**
     * get a list of formulas related to e.g. a verb
     * @param db_object $dbo e.g. a verb to select only the formulas where the object is used
     * @param user_message $msg to report an unexpected selection object
     * @param data_object|null $cfg the cache values used for a backend independent preselection of the formulas
     * @return string the most relevant formulas related to e.g. a verb
     */
    function formula_list(db_object $dbo, user_message $msg, ?data_object $cfg = null): string
    {
        global $mtr;

        $result = '';
        if ($dbo::class == verb::class) {
            // without the preloaded formulas the list cannot be created, and showing the not-used
            // message would tell the user that the verb has no formulas, which is not known here
            if ($cfg?->frm_lst == null) {
                log_err_msg_ui('the formula cache is missing to select the formulas of a verb', $msg);
            } else {
                $frm_lst = clone $cfg->frm_lst;
                $frm_lst = $frm_lst->get_by_verb($dbo, $msg);
                $result = $frm_lst->name_link();
                if ($result == '') {
                    $result = $mtr->txt(msg_id::NOT_USED_FOR_VERB);
                }
            }
        } elseif ($dbo::class == word::class or $dbo::class == triple::class) {
            // the word/triple carries its own related formulas from the INCL_RELATED api message
            if ($dbo->frm_lst != null) {
                $result = $dbo->frm_lst->name_link();
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to be a selection for formulas', $msg);
        }
        return $result;
    }

    /**
     * the link icon below the formula list of a word or triple and the form that it reveals: a
     * formula selector and the link button that opens the confirm page which assigns the selected
     * formula to the phrase
     *
     * the form is hidden until the icon targets it via the url fragment, so the page stays short
     * and no javascript is needed (see docs/llm/frontend.md); the form sends the shown page as
     * back target, so the user returns to it after the save (see frontend::url_to_action)
     *
     * a user who cannot save a change (see user::is_blocked) gets the icon greyed out and with
     * a tooltip that asks for a login; the icon still opens the pane, which then shows the same
     * reason that the backend would give if the link were sent anyway
     *
     * @param phrase $phr the word or triple the selected formula should be assigned to
     * @param user_message $msg to report a problem of the formula load
     * @param data_object|null $cfg the request cache with the formulas that can be selected
     * @param bool $test_mode true to build the form without a backend call
     * @param array $url_arr the url of the shown page as back target; empty to return to the new link
     * @return string the html code of the link icon and the hidden form, empty for an unsaved phrase
     */
    private function formula_link_form(
        phrase       $phr,
        user_message $msg,
        ?data_object $cfg,
        bool         $test_mode,
        array        $url_arr
    ): string
    {
        global $mtr;

        // a user without login cannot save the link, so the form is replaced by the reason and
        // the formulas are not even read
        $blocked = html_base::change_blocked();

        // the selector offers one selection list of formulas, not the few names that the list
        // above shows; if that list is full more formulas may exist, which the more entry says,
        // because the user would else silently never see them
        $size = config::LIMIT_SEARCH_LIST;
        $frm_lst = $cfg?->formula_list() ?? new formula_list();
        // the request cache is filled by the unit tests only, so outside of them the formulas
        // that can be assigned are requested from the backend (like the assigned formulas above)
        if ($frm_lst->is_empty() and !$test_mode and !$blocked) {
            $frm_lst->load_selectable($size, $msg);
        }

        $result = '';
        // a phrase that is not yet saved cannot be linked; the icon is shown even if no formula
        // can be offered, so that the page looks the same with and without the cache
        if ($phr->id() != 0) {
            $html = new html_base();
            if ($blocked) {
                $pane = $html->dsp_notification($mtr->txt(msg_id::CHANGE_BLOCKED_FOR_IP_USER));
            } elseif ($frm_lst->is_empty()) {
                // an empty selector would post a link without a formula, which can only fail, so
                // the pane says why nothing can be selected instead of a form that never saves
                $pane = $mtr->txt(msg_id::INFO_NO_FORMULA_TO_LINK);
            } else {
                $form_name = views::FORMULA_LINK_ADD;
                $fields = $this->hidden_fields([
                    url_var::MASK => html_base::view_for_url(views::FORMULA_LINK_ADD),
                    url_var::STEP => url_var::STEP_CONFIRM,
                    url_var::PHRASE => $phr->id()
                ], $url_arr);
                $sel = $frm_lst->selector_ui($form_name, 0, url_var::FORMULA,
                    msg_id::FORM_SELECT_FORMULA, view_styles::COL_SM_12);
                if ($frm_lst->count() >= $size) {
                    $sel->more_text = $mtr->txt(msg_id::PLEASE_SELECT_SHORT);
                }
                $button = $html->form_submit($mtr->txt(msg_id::SYSTEM_BUTTON_LINK));
                $pane = $html->form_start($form_name) . $fields . $sel->display()
                    . $button . $html->form_end();
            }
            $result = $this->toggle_pane(
                styles::FORMULA_LINK_PANE, icons::LINK, msg_id::FORMULA_LINK, msg_id::FORMULA_LINK_BLOCKED, $pane);
        }
        return $result;
    }

    /**
     * the boxed plus icon behind the formulas subtitle of a word or triple page that opens the formula
     * add view; the phrase travels as '7'-prefixed link var (see url_var::LINK), so the confirm page
     * of the new formula also creates its link to the phrase (see frontend::add_link_of_new)
     *
     * @param phrase $phr the word or triple the new formula should be linked to
     * @param array $url_arr the url of the shown page as back target
     * @return string the html code of the add icon, empty for an unsaved phrase
     */
    function formula_add_link(phrase $phr, array $url_arr = []): string
    {
        $result = '';
        // a phrase without a db id cannot be linked, so there is nothing to add a formula to
        if ($phr->id() != 0) {
            $html = new html_base();
            $link_part = html_base::link_url_part([url_var::PHRASE => $phr->id()]);
            $url = $html->url_back(views::FORMULA_ADD, 0, $url_arr, $link_part);
            $result = $this->change_icon($url, icons::ADD, msg_id::FORMULA_ADD, msg_id::FORMULA_ADD_BLOCKED);
        }
        return $result;
    }

    /**
     * the plus icon behind the values subtitle of a word or triple page that opens the value add view
     * with the shown phrase preset as the first phrase of the new value (see value::url_mapper); the
     * frontend type of the user decides which view adds the value (see config::value_add_view)
     *
     * @param phrase $phr the word or triple that the new value should be assigned to
     * @param user_message $msg to report a problem of reading the frontend type
     * @param array $url_arr the url of the shown page as back target
     * @return string the html code of the add icon, empty for an unsaved phrase
     */
    function value_add_link(phrase $phr, user_message $msg, array $url_arr = []): string
    {
        global $ui_sys;

        $result = '';
        // a phrase without a db id cannot be preset, so there is nothing to add a value to
        if ($phr->id() != 0) {
            $html = new html_base();
            $type = $ui_sys?->cfg?->frontend_type($msg) ?? config::DEFAULT_FRONTEND_TYPE;
            $preset = url_var::PHRASE_LIST . url_var::EQ . $phr->id();
            $url = $html->url_back(config::value_add_view($type), 0, $url_arr, $preset);
            $result = $this->change_icon($url, icons::ADD, msg_id::VALUE_ADD, msg_id::VALUE_ADD_BLOCKED);
        }
        return $result;
    }

    /**
     * an icon link that starts a change e.g. the add or the link of a formula; a user who cannot save a
     * change (see change_blocked) gets the icon greyed out with a tooltip that asks for a login, but the
     * icon stays a link, so the user who presses it gets the reason that the backend would give
     *
     * @param string $url the url or url fragment that the icon opens
     * @param string $icon the icon css class from web/const/icons.php e.g. icons::ADD
     * @param msg_id $tooltip the tooltip for a user who can save the change
     * @param msg_id $tooltip_blocked the tooltip that asks a user without login to log in
     * @return string the html code of the icon link
     */
    private function change_icon(string $url, string $icon, msg_id $tooltip, msg_id $tooltip_blocked): string
    {
        global $mtr;
        $html = new html_base();
        $style = styles::HEADING_ICON_INLINE;
        $txt = $mtr->txt($tooltip);
        if (html_base::change_blocked()) {
            $style .= ' ' . styles::STYLE_GREY;
            $txt = $mtr->txt($tooltip_blocked);
        }
        return $html->ref($url, $html->icon($icon), $txt, $style, true);
    }

    /**
     * a change icon that reveals a hidden pane via the url fragment, e.g. the formula link form or the
     * define form of a phrase, so the page stays short and no javascript is needed (see docs/llm/frontend.md)
     *
     * @param string $pane_id the css id of the pane that the icon reveals e.g. styles::FORMULA_LINK_PANE
     * @param string $icon the icon css class from web/const/icons.php e.g. icons::LINK
     * @param msg_id $tooltip the tooltip for a user who can save the change
     * @param msg_id $tooltip_blocked the tooltip that asks a user without login to log in
     * @param string $pane the html code that is shown after the icon has been pressed
     * @return string the html code of the icon and the hidden pane
     */
    private function toggle_pane(
        string $pane_id,
        string $icon,
        msg_id $tooltip,
        msg_id $tooltip_blocked,
        string $pane
    ): string
    {
        $html = new html_base();
        $icon_html = $this->change_icon('#' . $pane_id, $icon, $tooltip, $tooltip_blocked);
        return $html->div($icon_html) . $html->div($pane, styles::TOGGLE_PANE, $pane_id);
    }


    /**
     * the formulas assigned to the ancestor phrases of a word, grouped per ancestor and shown as a
     * small 'assigned to <ancestor>' subheading (the ancestor name links to its word page and shows a
     * tooltip) followed by the ancestor's formulas; empty if the word has no ancestor formulas. the
     * groups come from the word's parent_formulas, filled from the INCL_RELATED api message
     *
     * @param db_object $dbo the word whose ancestor formulas are shown
     * @return string the html code of the ancestor formula groups, e.g. below the direct formulas
     */
    function formulas_of_parents(db_object $dbo): string
    {
        global $mtr;
        $result = '';
        if ($dbo::class == word::class and $dbo->parent_formulas != null) {
            $html = new html_base();
            foreach ($dbo->parent_formulas as $grp) {
                $frm = $grp['formulas'];
                if ($frm != null and !$frm->is_empty()) {
                    // the ancestor name_link already carries the description as the title (tooltip)
                    $head = $mtr->txt(msg_id::ASSIGNED_TO) . ' ' . $grp['phrase']->name_link();
                    $result .= $html->text_h3($head);
                    $result .= $frm->name_link();
                }
            }
        }
        return $result;
    }

    /**
     * TODO Prio 1 review at least the verb part
     * @param phrase $phr
     * @param foaf_direction $dir
     * @param phrase_list|null $phr_lst
     * @return string
     */
    private function phrases(
        phrase         $phr,
        foaf_direction $dir,
        user_message   $msg,
        ?phrase_list   $phr_cac = null
    ): string
    {
        if ($phr_cac == null) {
            $phr_lst = new phrase_list();
            $phr_lst->load_related($phr, $dir, $msg);
        } else {
            //$vrb = new verb();
            //$vrb->code_id = verbs::IS;
            if ($dir == foaf_direction::UP) {
                $phr_lst = $phr_cac->parent_triples($phr, $msg);
            } elseif ($dir == foaf_direction::DOWN) {
                $phr_lst = $phr_cac->children($phr, $msg);
            } else {
                $phr_lst = $phr_cac;
            }
        }
        return $phr_lst->name_link();
    }

    /**
     * show a list of references related to the given object
     * the list is first created based on the given data object
     * but additional an update of the list is request via api
     * if the updated list is returned from the backend the list is updated
     *
     * @param db_object $dbo the word or triple shown to the user and used to select the related references
     * @param data_object|null $dto the context used to create the view
     * @return string with the html code of the external references
     */
    function ref_list_word(db_object $dbo, user_message $msg, ?data_object $dto): string
    {
        $result = '';
        $phr = null;
        if ($dbo::class == word::class) {
            $phr = $dbo->phrase();
        }
        if ($dbo::class == triple::class) {
            $phr = $dbo->phrase();
        }
        if ($phr != null) {
            $ref_lst = $this->refs_of_phrase($dbo, $msg, $dto);
            $phr_lst = new phrase_list();
            $phr_lst->add_phrase($dbo->phrase());
            $result = $ref_lst->list($msg, $phr_lst);
            // the plus icon at the end of the list is the only way to add a reference to the
            // phrase, so it is also shown if the phrase has no reference yet
            $result .= $ref_lst->add_link($phr);
        }
        // wrap the reference list in a block div so each reference name and its refresh icon
        // stay on one line; without it the bare inline elements land directly in the
        // flex-column main container and each is pushed onto its own line (same as the value list)
        if ($result != '') {
            $html = new html_base();
            $result = $html->div($result, view_styles::COL_SM_12);
        }
        return $result;
    }

    /**
     * the references of a word or triple, shown in the tab box and as the rows of its edit form
     *
     * @param word|triple $dbo the frontend word or triple whose references are selected
     * @param user_message $msg to report a reference list of the cache that cannot be selected
     * @param data_object|null $dto the request cache with the references of the page
     * @return ref_list the references of the phrase
     */
    function refs_of_phrase(word|triple $dbo, user_message $msg, ?data_object $dto): ref_list
    {
        // a word or triple loaded for its page carries its references directly (like the
        // related values and formulas); otherwise fall back to the page reference cache
        if ($dbo->ref_lst != null) {
            $ref_lst = $dbo->ref_lst;
        } elseif ($dbo->id() == 0) {
            // a new phrase e.g. of the add word view has no stored references yet
            $ref_lst = new ref_list();
        } else {
            $ref_lst = $dto->ref_list_cloned()->get_by_phrase($dbo->phrase(), $msg);
        }
        return $ref_lst;
    }

    /**
     * HTML for the views related to the given word: its own default view plus the default
     * views of its parent words; a word loaded for its page carries the list directly in
     * view_lst (filled from the INCL_RELATED api message)
     *
     * @param db_object $dbo the word that should be shown to the user
     * @param data_object|null $cfg the context used to create the view
     * @return string the html code with the linked names of the related views
     */
    function views_related(db_object $dbo, ?data_object $cfg = null): string
    {
        $result = '';
        if ($dbo::class == word::class and $dbo->view_lst != null) {
            // name_link() renders the views in a deterministic, name-sorted order
            $result = $dbo->view_lst->name_link();
        }
        return $result;
    }

    /**
     * HTML for the col-4 tab box of a sandbox object page: a "Changes" tab with the change log
     * of the object, latest first, a "My" tab with the session user's own overwrites (the user_
     * table rows e.g. of user_words), which is only shown if the user is logged in and has
     * created overwrites of this object, and an "Others" tab with the shared overwrites that
     * other users have done on this object; an empty tab is dropped; the related views are
     * offered by the edit menu of the navbar (see sandbox::menu_view_items_ui)
     *
     * @param db_object $dbo the sandbox object that should be shown to the user
     * @param user_message $msg
     * @param bool $test_mode true to create a reproducible result without a backend call
     * @param array $url_array the parsed url of the current page, carried into the my tab undo links
     * @return string the html code of the tab box or an empty string for an unsupported object
     */
    function view_tab_box(db_object $dbo, user_message $msg, bool $test_mode = false, array $url_array = []): string
    {
        global $mtr;
        $result = '';
        // guarded by class so that a mis-assigned seed component cannot fatal
        if ($dbo instanceof sandbox) {
            $html = new html_base();
            // tab 1: the change log of the word as the invisible (borderless, standard grey) table
            // with the three columns when, who and what, latest first (see ui_log)
            $log = new ui_log();
            $log_html = $log->change_log_table_pure($dbo, new change_log_list(), $msg, $test_mode);
            // tab 2: the session user's own overwrites of this object (the current user_ table
            // row values compared to the standard values); an empty string if the user is not
            // logged in or has no overwrites, which drops the tab (tab_box skips empty tabs)
            $preview = new ui_preview();
            $my_html = $preview->user_overwrites_table($dbo, $msg, $url_array, $test_mode);
            // tab 3: the shared overwrites that other users have done on this object
            $others_html = $preview->other_overwrites_table($dbo, $msg, $url_array, $test_mode);
            $result = $html->tab_box([
                $mtr->txt(msg_id::FORM_SUB_TITLE_LOG) => $log_html,
                $mtr->txt(msg_id::FORM_SUB_TITLE_MY) => $my_html,
                $mtr->txt(msg_id::FORM_SUB_TITLE_OTHERS) => $others_html,
            ]);
        } else {
            log_err($dbo::class . ' is not expected to have a change log and user overwrites');
        }
        return $result;
    }

    /**
     * the terms that use the given view as links, used by the used by column of the view add and
     * edit pages: the terms come with the view of a page request (see view::api_json_array),
     * because no frontend cache carries the term views
     *
     * @param view|db_object|null $dbo the view whose terms should be listed
     * @param user_message $msg to report an unexpected selection object
     * @return string the term links or the message that no term uses the view
     */
    function view_terms(?db_object $dbo, user_message $msg): string
    {
        global $mtr;

        $result = '';
        if ($dbo == null) {
            log_err_msg_ui('the view is missing to list the terms that use it', $msg);
        } elseif ($dbo::class == view::class) {
            // the backend leaves out an empty term list and a new view of the add form has no
            // terms yet, so a missing list is the normal "not used" state and not an error
            $trm_lst = $dbo->terms_related;
            if ($trm_lst == null or $trm_lst->is_empty()) {
                $result = $mtr->txt(msg_id::INFO_NOT_USED_BY_TERMS);
            } else {
                $result = $trm_lst->name_link([], $this->configured_name_list_limit($msg));
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to be a selection for terms', $msg);
        }
        return $result;
    }

    /**
     * @param db_object $dbo the word, triple or formula object that should be shown to the user
     * @param data_object|null $cfg the context used to create the view
     * @return string with the html code of links that can be changes
     */
    function link_list_word(db_object $dbo, ?data_object $cfg): string
    {
        // TODO Prio 2 review
        // escape the object name (user input rendered raw by the component arm; stored xss)
        $html = new html_base();
        return 'list of phrases related to ' . $html->esc($dbo->name()) . ' ';
    }

    /**
     * TODO Prio 2 move code from component_dsp_old
     * @return string a dummy text
     */
    function num_list(): string
    {
        return 'num_list component';
    }

    /**
     * HTML for the formulas assigned to the given word, triple or phrase
     * e.g. for the word "minute" the formula "scale minute to sec"
     *
     * @param word|phrase|db_object $wrd the object shown to the user e.g. the word "minute"
     * @param data_object|null $cac the cached lists for initial display without backend call
     * @param bool $test_mode true to create a reproducible result without a backend call
     * @param array $url_arr the url of the shown page, to which the link form returns after the save
     * @return string the html code with the linked names of the assigned formulas
     */
    function formulas(
        word|phrase|db_object $wrd,
        user_message          $msg,
        ?data_object          $cac = null,
        bool                  $test_mode = false,
        array                 $url_arr = []
    ): string
    {
        global $ui_sys;

        // TODO Prio 3 on the word page this formula column should also show the most relevant
        //      results and, on top, a result chart (mirroring value_chart() for the value
        //      column); a result_chart component plus a word-carried results_related list are
        //      still missing

        // the page object is a word or a triple, but the formula lookup and the link form below
        // the list need the phrase of it
        if ($wrd::class == phrase::class) {
            $phr = $wrd;
        } else {
            $phr = $wrd->phrase();
        }
        // a word loaded for its page carries its related formulas directly (like the
        // related values), so use that list; otherwise fall back to the formula link
        // cache or, outside the unit tests, an api load
        if ($wrd::class == word::class and $wrd->frm_lst != null) {
            $frm_lst = $wrd->frm_lst;
        } else {
            $lnk_lst = $cac?->frm_lnk_lst;
            $frm_lst = new formula_list();
            // the default cache is an empty list, so an empty cache triggers the backend call
            if ($lnk_lst != null and !$lnk_lst->is_empty()) {
                $frm_lst = $lnk_lst->get_formula_list($phr, $msg, $cac->frm_lst);
            } elseif (!$test_mode) {
                // TODO Prio 2 decide if and when a reloading via api is done
                $frm_lst->load_by_phr_id($phr->id(), $msg);
            }
        }
        // the number of formulas shown at once comes from the frontend config
        // (config.yaml "user > frontend > lists > limit > formula list")
        if ($ui_sys?->cfg !== null) {
            $row_limit = $ui_sys->cfg->get_by(
                [triples::FORMULA_LIST, words::LIMIT, words::LISTS, words::FRONTEND, words::USER],
                $msg, config::LIMIT_NAME_LIST);
        } else {
            $row_limit = config::LIMIT_NAME_LIST;
        }
        $result = $frm_lst->name_link([], $row_limit);
        // the link icon below the list is the only way to assign a formula to the phrase,
        // so it is also shown if the phrase has no formula yet (like the reference list)
        $result .= $this->formula_link_form($phr, $msg, $cac, $test_mode, $url_arr);
        return $result;
    }

    /**
     * HTML for a chart of the most relevant values of the given word, shown on top of the
     * value list; only rendered if the word actually has a related value
     * TODO Prio 3 replace the placeholder with a real chart of the most relevant values by
     *      impact (e.g. a bar chart rendered client side)
     *
     * @param db_object $dbo the word that should be shown to the user
     * @param data_object|null $cfg the cached lists for initial display without backend call
     * @return string the html code of the value chart or an empty string if there is no value
     */
    function value_chart(db_object $dbo, user_message $msg, ?data_object $cfg = null): string
    {
        $result = '';
        if ($dbo::class == word::class) {
            $val_lst = $this->value_related_list($dbo, $msg, $cfg);
            if ($val_lst != null and !$val_lst->is_empty()) {
                $html = new html_base();
                $result = $html->div('value chart', view_styles::COL_SM_12);
            }
        }
        return $result;
    }

    /**
     * show a list of values related to the given object
     * the list is first created based on the given data object
     * but additional an update of the list is request via api
     * if the updated list is returned from the backend the list is updated
     *
     * @param word|db_object|type_object|null $dbo the selection object for the value list e.g. if mathematics the most often use math const are shown
     * @param data_object|null $dto the data cache used to fill the value list until the backend has returned the updated list
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the html code to show the list of values
     */
    function values_by_word(
        word|db_object|type_object|null $dbo,
        user_message                    $msg,
        ?data_object                    $dto = null,
        ?int                            $style_id = null,
        array                           $url_arr = []
    ): string
    {
        $val_lst = $this->value_related_list($dbo, $msg, $dto);
        // show the grouped list (value_list::list_most_relevant) so the newest time period and the
        // phrases shared by several values are highlighted, matching this "most relevant and related
        // values" component that the default word view uses
        $phr_lst = new phrase_list();
        $phr_lst->add_phrase($dbo->phrase());
        return $this->value_list($val_lst, $phr_lst, $msg, $style_id, true, $url_arr);
    }

    /**
     * show the values related to the given object grouped for a quick overview: the newest time period
     * first, then the phrases used by several values, then the remaining values by impact (see
     * value_list::list_most_relevant and docs/llm/pending_next_launch.md)
     *
     * @param word|db_object|type_object|null $dbo the object the values are related to
     * @param data_object|null $dto the data cache used to fill the value list until the backend answers
     * @param int|null $style_id the optional list column style
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the html code to show the grouped list of values
     */
    function values_most_relevant(
        word|db_object|type_object|null $dbo,
        user_message                    $msg,
        ?data_object                    $dto = null,
        ?int                            $style_id = null,
        array                           $url_arr = []
    ): string
    {
        $val_lst = $this->value_related_list($dbo, $msg, $dto);
        $phr_lst = new phrase_list();
        $phr_lst->add_phrase($dbo->phrase());
        return $this->value_list($val_lst, $phr_lst, $msg, $style_id, true, $url_arr);
    }

    /**
     * show the values related to the given phrase in up to four columns that are shown side by side
     * on wide screens and wrap onto fewer columns as the screen gets narrower; each column is headed
     * by one of the phrases used most often within the values (e.g. inhabitants for a city)
     *
     * @param word|db_object|type_object|null $dbo the phrase the values are related to
     * @param data_object|null $dto the data cache used until the backend has returned the values
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the html code of the value columns or '' if the phrase has no values
     */
    function values_in_columns(
        word|db_object|type_object|null $dbo,
        user_message                    $msg,
        ?data_object                    $dto = null,
        array                           $url_arr = []
    ): string
    {
        $result = '';
        // guard the phrase before the value load, because value_related_list reads $dbo::class
        if ($dbo != null) {
            $val_lst = $this->value_related_list($dbo, $msg, $dto);
            // a phrase without any value shows no column at all instead of an empty row
            if ($val_lst != null) {
                $phr_lst = new phrase_list();
                $phr_lst->add_phrase($dbo->phrase());
                $with_variance = url_var::show_variance($url_arr);
                $result = $val_lst->columns_by_phrase($msg, $phr_lst, [], $with_variance);
            }
        }
        return $result;
    }

    /**
     * time one step of the creation of a table under its own name in the url to html time of the time report
     * (data_object::html_step), or just do it if there is no frontend cache e.g. in a unit test without one
     *
     * @param string $name the name of the step e.g. self::STEP_TABLE_CHECK
     * @param callable $step the function of the step
     * @return mixed the result of the step
     */
    function html_step(string $name, callable $step): mixed
    {
        global $ui_sys;
        global $mtr;
        if ($ui_sys instanceof data_object) {
            rest_call::send_build_step(self::step_text($name, $mtr));
            $result = $ui_sys->html_step($name, $step);
        } else {
            $result = $step();
        }
        return $result;
    }

    /**
     * name the step that runs again within a long loop of one step, so that the test log shows it (data_object::progress)
     *
     * @param string $name the name of the step that runs e.g. self::STEP_CALC_COPIES
     * @param Closure|null $detail returns the data that the step works on e.g. the result that is calculated, called
     *                             only for a line of the test log; null for none
     * @return void
     */
    private function step_progress(string $name, ?Closure $detail = null): void
    {
        global $ui_sys;
        if ($ui_sys instanceof data_object) {
            $ui_sys->progress($name, $detail);
        }
    }

    /**
     * @param string $name the name of a step of the creation of a table e.g. self::STEP_CALC_PAGE_CHECK
     * @param object $mtr the translator of the frontend
     * @return string the step in the language of the user e.g. "Prüfung der Rechnerseite"
     */
    static function step_text(string $name, object $mtr): string
    {
        $result = $name;
        if (array_key_exists($name, self::MESSAGES_BY_STEP)) {
            $result = $mtr->txt(self::MESSAGES_BY_STEP[$name]);
        } else {
            log_err('the step "' . $name . '" of the page creation has no text in ui_list::MESSAGES_BY_STEP');
        }
        return $result;
    }

    /**
     * show the values related to the given phrase as a table with one column per phrase used most
     * often within the values (e.g. inhabitants and area for a city) and one row per remaining
     * phrase combination (e.g. per year), so that the values of one row can be compared
     *
     * @param word|triple|db_object|type_object|null $dbo the phrase the values are related to
     * @param data_object|null $dto the data cache used until the backend has returned the values
     * @param bool $with_header true to name the phrase of the page centred above the table, false
     *                          where the page already says which phrase the table is about
     * @param bool $with_border true for the bordered standard table, false for a table without
     *                          the lines between the cells e.g. below a title that groups tables
     * @param array $url_array the url parameters of the page, so that the "... more" tail can
     *                         call the same page with the next list size
     * @param bool $col_values_only true to leave out the values that share no column phrase, so
     *                              that the table stays a grid of its columns (see value_list)
     * @param int $col_tiers the number of column tiers left out by default (see value_list)
     * @param bool $with_variance true to show the variance by default (see value_list)
     * @param bool $value_rows_only true to leave out the rows without a number (see value_list)
     * @param phrase_list|null $add_lst phrases that only the cells need, e.g. the list children
     *                                  that ", ..." counts; null if the cached phrases are enough
     * @param array $col_ids the own column phrase ids of the table, e.g. of lifetime and annual
     *                       of a use case page; empty for the system column tiers
     * @param api_type_list $typ_lst with api_types::LOAD_PER_PHRASE the missing operands are loaded with a call per phrase instead of one paged call
     * @param string $intro_html the html code of an explanation below the header and above the table or the charts
     *                           e.g. of the global problems of the start view (start_intro), '' for none
     * @return string the html code of the value table or '' if the phrase has no values
     */
    function table_with_related_columns(
        word|triple|db_object|type_object|null $dbo,
        user_message                           $msg,
        ?data_object                           $dto = null,
        bool                                   $with_header = false,
        bool                                   $with_border = true,
        array                                  $url_array = [],
        bool                                   $col_values_only = false,
        int                                    $col_tiers = value_list::COLUMN_TIERS_ALL,
        bool                                   $with_variance = true,
        bool                                   $value_rows_only = false,
        ?phrase_list                           $add_lst = null,
        array                                  $col_ids = [],
        api_type_list                          $typ_lst = new api_type_list(),
        string                                 $intro_html = ''
    ): string
    {
        $result = '';
        // guard the phrase before the value load, because value_related_list reads $dbo::class
        if ($dbo != null) {
            // only a phrase has the related values this table is built from; for any other
            // class say so instead of rendering an empty table, because the caller is a
            // component type that a view may assign to any object
            if ($dbo::class != word::class and $dbo::class != triple::class) {
                $msg->add_warning_with_vars(msg_id::TABLE_COLUMNS_NOT_IMPLEMENTED, [
                    msg_id::VAR_CLASS_NAME => library::class_to_name_translated($dbo::class),
                ]);
                return $result;
            }
            $val_lst = $this->html_step(self::STEP_TABLE_NUMBERS, fn() => $this->table_numbers($dbo, $msg, $dto));
            log_debug('values of the table loaded', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
            // the own columns of the table of the table editor; the grid of the start page has fixed columns
            if ($col_ids == [] and !$col_values_only and $dto != null) {
                $col_ids = $this->html_step(self::STEP_TABLE_COLUMNS, function () use ($dbo, $dto, $msg) {
                    $this->add_table_definition($dbo->phrase(), $dto, $msg);
                    return new calculator($dbo->phrase(), $dto->phr_lst)->table_column_ids();
                });
                log_debug('own columns of the table loaded', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
            }
            // a phrase without any value shows no table at all instead of an empty header row
            if ($val_lst != null) {
                // a calculated number of a row is a result and not a value, e.g. the reward ratio
                // of a problem, and it is shown in the same table as the measured numbers; the
                // results are added to a copy, so that the value cache of the page stays unchanged
                $tbl_lst = $this->html_step(self::STEP_TABLE_RESULTS, function () use ($dbo, $dto, $msg, $val_lst) {
                    if ($dto != null) {
                        $this->add_phrase_results($dto, $dbo->phrase(), $msg);
                        log_debug('results of the table phrase loaded', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
                    }
                    $lst = clone $val_lst;
                    $lst->add_results(
                        $this->result_related_list($dbo, $dto, $dto?->phr_lst), $msg);
                    return $lst;
                });
                log_debug('table of ' . $tbl_lst->count() . ' values and results collected', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
                $this->html_step(self::STEP_TABLE_CHECK, fn() => $this->check_results($tbl_lst, $dto, $msg, $typ_lst));
                // the api sends the phrases of the numbers in the default language, so a page in another language
                // names them by one more call with their ids; an offline cache shows what it has cached
                if ($dto != null and $dto->online and $this->is_other_language($msg->lan)) {
                    $tbl_lst->load_lan_phrases($msg);
                    log_debug('phrases of the table in the language of the page loaded', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
                }
                // the source of a value with its url or doi is the tooltip of the number
                if ($dto != null) {
                    $this->html_step(self::STEP_TABLE_SOURCES, fn() => $this->add_sources($tbl_lst->lst(), $dto, $msg));
                    log_debug('sources of the table numbers loaded', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
                }
                $phr_lst = new phrase_list();
                $phr_lst->add_phrase($dbo->phrase());
                // the system column tiers decide which phrase heads a column and in which order;
                // an empty list falls back to the impact ranking of the values themselves
                if ($dto != null) {
                    $this->html_step(self::STEP_TABLE_DEFINITIONS, function () use ($dto, $msg) {
                        $this->add_column_definitions($dto, $msg);
                        $this->add_sort_definitions($dto, $msg);
                    });
                }
                // the time of this message is mainly the merge of the definitions into the request cache
                log_debug('column and sort definitions added', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
                // own columns of the table win, so that they never show up in other tables; the columns are named by
                // the phrase id, because the api sends the numbers in the default language and the definitions in
                // the language of the page
                $col_order = $col_ids ?: ($dto?->phr_lst?->column_ids() ?? []);
                log_debug('column order of ' . count($col_order) . ' columns', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
                // the "as" entry of the edit menu says whether the rows are shown as a table,
                // as the default charts of the table or as both
                $form = table_forms::by_url($url_array);
                if ($form->with_table()) {
                    // the phrases for the cells only go into a copy taken after the definitions
                    // are loaded, so that the cache feeds no later page with them
                    $rel_lst = $dto?->phr_lst;
                    if ($add_lst != null and $rel_lst != null) {
                        $rel_lst = clone $rel_lst;
                        $rel_lst->merge($add_lst, $msg);
                    }
                    // the url of the page is handed over, so that the "... more" tail can call the
                    // same page with the next list size
                    $result = $this->html_step(self::STEP_TABLE_HTML, fn() => $tbl_lst->table_by_related_columns(
                        $msg, $phr_lst, $col_order, $with_header, $with_border, $rel_lst,
                        null, $url_array, $col_values_only, $col_tiers, $with_variance,
                        $value_rows_only, $intro_html));
                    log_debug('table of ' . $tbl_lst->count() . ' numbers created', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
                } else {
                    // without the table its header says what the charts are about, centred above
                    // the charts; the way back to the table is the edit menu of the navbar
                    $html = new html_base();
                    $head = '';
                    if ($with_header) {
                        $head = $tbl_lst->table_header_by_related_columns($msg, $phr_lst, $col_order,
                            $dto?->phr_lst, null, $url_array, $col_values_only, $value_rows_only);
                    }
                    // the explanation below the header and above the charts
                    $result = $html->div($head, styles::CHART_HEAD) . $intro_html;
                }
                if ($form->with_chart()) {
                    if ($dto != null) {
                        $this->add_chart_definitions($dto, $msg);
                    }
                    log_debug('chart definitions added', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
                    $result .= $this->html_step(self::STEP_TABLE_CHARTS, fn() => $this->table_charts($tbl_lst, $msg, $phr_lst,
                        $col_order, $dto?->phr_lst, $url_array, $col_values_only, $value_rows_only, $col_tiers));
                }
                // the column menu of the navbar is created after the views, so the names of the
                // columns of each selection are kept for its tooltips
                if ($dto != null) {
                    $dto->add_tier_names($tbl_lst->tier_names);
                    $dto->table_own_columns = ($dto->table_own_columns or $tbl_lst->own_columns);
                    $dto->add_table_csv($tbl_lst->table_csv, $dbo->name());
                }
            }
        }
        return $result;
    }

    /**
     * @param word|triple $dbo the phrase of the table
     * @param user_message $msg to report a problem of the load
     * @param data_object|null $dto the data cache
     * @return value_list|null the values of the phrase, else of the phrases linked to it e.g. "global warming reason", which has no value of its own
     */
    private function table_numbers(word|triple $dbo, user_message $msg, ?data_object $dto): ?value_list
    {
        $val_lst = $this->value_related_list($dbo, $msg, $dto, $dto?->phr_lst);
        if (($val_lst == null or $val_lst->is_empty()) and $dto != null and $dto->online) {
            $val_lst = $this->child_values($dbo->phrase(), $dto, $msg) ?? $val_lst;
        }
        return $val_lst;
    }

    /**
     * load the own columns and the own sorting of the table of a phrase into the request cache;
     * an offline cache is never filled from the api, so a unit test shows only what it has cached
     *
     * @param phrase $phr the phrase of the table
     * @param data_object $dto the request cache to fill
     * @param user_message $msg to report a problem of the api message to the user
     * @return void
     */
    private function add_table_definition(phrase $phr, data_object $dto, user_message $msg): void
    {
        $def_lst = new phrase_list();
        if ($dto->online and $def_lst->load_related_by_name($phr->name(), foaf_direction::UP, $msg, self::TABLE_DEFINITION_LEVELS)) {
            $dto->add_phrases($def_lst, $msg);
        }
    }

    /**
     * the default charts of a value table beside each other, e.g. the range bars of the loss
     * and the scatter plot of the gain against the effort of the start page ranking, or the
     * major charts if the table shows the major columns only, e.g. the leverage plot of the
     * gain against the loss of the initial start page (phrase_list::chart_definitions)
     *
     * @param value_list $tbl_lst the values of the table
     * @param user_message $msg to report a chart that the table cannot draw
     * @param phrase_list $phr_lst the phrases of the page e.g. "global problem"
     * @param array $col_order the defined column phrase ids, the most important column first
     * @param phrase_list|null $rel_lst the phrases related to the page phrase with the definitions
     * @param array $url_array the url parameters of the page that shows the charts
     * @param bool $col_values_only true to leave out the values that share no column phrase
     * @param bool $value_rows_only true to leave out the rows without a number in a shown column
     * @param int $col_tiers the column tiers left out by default, which the url of the page overrides
     * @return string the html code of the charts or '' if the table defines no chart
     */
    private function table_charts(
        value_list   $tbl_lst,
        user_message $msg,
        phrase_list  $phr_lst,
        array        $col_order,
        ?phrase_list $rel_lst,
        array        $url_array,
        bool         $col_values_only,
        bool         $value_rows_only,
        int          $col_tiers
    ): string
    {
        $html = new html_base();
        $charts = '';
        // the url names the column tiers like for the table (see value_list::table_model)
        $major_only = ((int)($url_array[url_var::DISPLAY_LIST_COLUMNS] ?? $col_tiers) == value_list::COLUMN_TIERS_EX_MAIN);
        $chart_defs = $rel_lst?->chart_definitions($msg, $major_only) ?? [];
        log_debug(count($chart_defs) . ' chart definitions selected', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
        // the table model is the same for every chart of the table and the slow part, so it is created once
        $model = null;
        if ($chart_defs != []) {
            $model = $tbl_lst->chart_model($msg, $phr_lst, $col_order, $rel_lst, null,
                $url_array, $col_values_only, $value_rows_only);
            log_debug('table model of the charts created', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
        }
        if ($model != null) {
            foreach ($chart_defs as [$type, $chart_cols]) {
                $charts .= value_list::model_to_svg($model, $type, $msg, $phr_lst, $chart_cols);
                log_debug('chart ' . $type->value . ' created', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
            }
        }
        return ($charts == '') ? '' : $html->div($charts, styles::CHART_ROW);
    }

    /**
     * add the chart definitions of the tables to the request cache if they are not yet cached
     * (like add_column_definitions)
     *
     * @param data_object $dto the request cache that gets the definitions
     * @param user_message $msg to report a problem of the api call
     * @return void
     */
    private function add_chart_definitions(data_object $dto, user_message $msg): void
    {
        if ($dto->online and $dto->phr_lst->get_by_code_id(triples::SYSTEM_CHART_TYPE_DEFAULT_CODE_ID) == null) {
            $chart_lst = new phrase_list();
            if ($chart_lst->load_chart_definitions($msg)) {
                $dto->add_phrases($chart_lst, $msg);
            }
        }
    }

    /**
     * add the default sort orders of the tables to the request cache if they are not yet cached
     * (like add_chart_definitions)
     *
     * @param data_object $dto the request cache that gets the definitions
     * @param user_message $msg to report a problem of the api call
     * @return void
     */
    private function add_sort_definitions(data_object $dto, user_message $msg): void
    {
        if ($dto->online and $dto->phr_lst->get_by_code_id(triples::SYSTEM_SORT_ORDER_DEFAULT_CODE_ID) == null) {
            $sort_lst = new phrase_list();
            if ($sort_lst->load_sort_definitions($msg)) {
                $dto->add_phrases($sort_lst, $msg);
            }
        }
    }

    /**
     * the values shown by values_by_word: a phrase loaded with its related values carries them
     * directly (e.g. the default word view), otherwise they are taken from the data cache
     *
     * @param word|triple|db_object|type_object|null $dbo the object the values are related to
     * @param data_object|null $dto the data cache used until the backend has returned the values
     * @return value_list|null the values related to the given object or null if there are none
     */
    private function value_related_list(
        word|triple|db_object|type_object|null $dbo,
        user_message                           $msg,
        ?data_object                           $dto,
        ?phrase_list                           $ctx_lst = null
    ): ?value_list
    {
        $val_lst = $dto?->val_lst?->filter($msg, $dbo, $ctx_lst);
        // a word and a triple are both loaded with their values, so both carry them directly
        if (($dbo::class == word::class or $dbo::class == triple::class) and $dbo->val_lst != null) {
            $val_lst = $dbo->val_lst;
        }
        return $val_lst;
    }

    /**
     * load the phrases linked to the given phrase into the request cache and their values
     *
     * @param phrase $phr the phrase of the page e.g. "global warming reason"
     * @param data_object $dto the request cache that gets the links
     * @param user_message $msg to report a problem of an api call
     * @return value_list|null the values of the linked phrases or null if the phrase has no linked phrase
     */
    private function child_values(phrase $phr, data_object $dto, user_message $msg): ?value_list
    {
        $result = null;
        $children = $this->child_phrases($phr, $dto, $msg);
        if (!$children->is_empty()) {
            $val_lst = new value_list();
            if ($val_lst->load_by_phr_lst($children, $msg)) {
                $result = $val_lst;
            }
        }
        return $result;
    }

    /**
     * @param phrase $phr the phrase of the page e.g. "global warming solution"
     * @param data_object $dto the request cache that gets the links
     * @param user_message $msg to report a problem of an api call
     * @return phrase_list the phrases linked to the given phrase and the linking triples, which are the rows of its table
     */
    private function child_phrases(phrase $phr, data_object $dto, user_message $msg): phrase_list
    {
        if ($dto->phr_lst->child_phrases($phr)->is_empty()) {
            $child_lst = new phrase_list();
            if ($child_lst->load_related_by_name($phr->name(), foaf_direction::DOWN, $msg)) {
                $dto->add_phrases($child_lst, $msg);
            }
        }
        // the numbers of a row can name the link, e.g. "civic education (populism solution)"
        $result = $dto->phr_lst->child_phrases($phr);
        $result->merge($dto->phr_lst->child_links($phr), $msg);
        return $result;
    }

    /**
     * add the results of the page phrase and of its rows to the request cache, e.g. the
     * production and the avoided emission of a PV installation or the gain of each global warming
     * solution, whose result names the solution but not the page phrase, so that the table shows
     * the calculated numbers next to the measured ones; the stored results are shown until the
     * frontend calculates them itself (docs/llm/frontend.md "The frontend calculates, a save job verifies")
     *
     * an offline cache is never filled from the api, like add_column_definitions, so a unit
     * test shows only the results it has cached upfront
     *
     * @param data_object $dto the request cache to fill
     * @param phrase $phr the phrase of the page
     * @param user_message $msg to report a problem of the api message to the user
     * @return void
     */
    private function add_phrase_results(data_object $dto, phrase $phr, user_message $msg): void
    {
        // the cache can hold the results of another phrase e.g. of a table on the same page
        if ($dto->online and !$dto->page_data_complete and !$dto->has_results_of($phr->id())) {
            $phr_lst = $this->child_phrases($phr, $dto, $msg);
            $phr_lst->add_phrase($phr);
            $res_lst = new result_list();
            if ($res_lst->load_by_phrase_list($phr_lst, $msg)) {
                $dto->add_results_of($phr->id(), $res_lst);
                $this->add_result_formulas($dto, $res_lst, $phr, $msg);
            }
        }
    }

    /**
     * add the formulas of the results to the request cache, so that the page can repeat the
     * calculation of the results (formula_calc); only the formulas the cache lacks are loaded
     *
     * @param data_object $dto the request cache to fill
     * @param result_list $res_lst the results of the page with the id of their formula
     * @param phrase $phr the phrase of the page, which the loading text of a slow page names
     * @param user_message $msg to report a problem of the api message to the user
     * @return void
     */
    private function add_result_formulas(data_object $dto, result_list $res_lst, phrase $phr, user_message $msg): void
    {
        $ids = [];
        foreach ($res_lst->lst() as $res) {
            $id = $res->frm?->id() ?? 0;
            if ($id != 0 and !$dto->frm_lst->has_id($id)) {
                $ids[$id] = $id;
            }
        }
        if ($ids != []) {
            $frm_lst = new formula_list();
            if ($frm_lst->load_by_ids(array_values($ids), $msg, $phr->name())) {
                $dto->frm_lst->merge($frm_lst, $msg);
            }
        }
    }

    /**
     * repeat the calculation of each result of a table with the values of the page and show the
     * calculated number in place of a stored number that differs, with a warning to the user, so
     * that a stale stored result is never shown silently (docs/llm/frontend.md "The frontend
     * calculates, a save job verifies"); a result whose formula or values the page does not have
     * keeps its stored number; the same calculation fills the expression with the numbers used
     * for the tooltip of the result; a result that uses a number that no row of the table shows,
     * e.g. the world GDP of the potential loss of a problem, is calculated with all values of the page
     *
     * @param value_list $tbl_lst the values and results of the table
     * @param data_object|null $dto the data cache of the page with the formulas of the results
     * @param user_message $msg to report a stored result that differs from the calculation
     * @param api_type_list $typ_lst with api_types::LOAD_PER_PHRASE the missing operands are loaded with a call per phrase instead of one paged call
     * @return void
     */
    private function check_results(
        value_list    $tbl_lst,
        ?data_object  $dto,
        user_message  $msg,
        api_type_list $typ_lst = new api_type_list()
    ): void
    {
        $calc = $this->page_calc($dto);
        $frm_lst = $dto?->formula_list() ?? new formula_list();
        $page_lst = null;
        if ($dto != null) {
            $this->add_missing_operand_values($tbl_lst, $dto, $calc, $frm_lst, $msg, $typ_lst);
            $page_lst = $this->html_step(self::STEP_CHECK_PAGE_LIST, fn() => $this->values_and_results($dto, $msg));
            log_debug('page list of ' . $page_lst->count() . ' values and results merged', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
        }
        $res_count = 0;
        foreach ($tbl_lst->lst() as $res) {
            if ($res instanceof result) {
                $res_count++;
                // the page list only if the table alone cannot calculate the result, and each list only once
                $ops = $tbl_lst;
                $num = $this->html_step(self::STEP_CHECK_CALC, fn() => $calc->result($res, $tbl_lst, $frm_lst));
                if ($num === null and $page_lst != null) {
                    $ops = $page_lst;
                    $num = $this->html_step(self::STEP_CHECK_CALC, fn() => $calc->result($res, $page_lst, $frm_lst));
                }
                if ($num !== null and formula_calc::differs($res->number(), $num)) {
                    $msg->add_finding_with_vars(msg_id::RESULT_DIFFERS_FROM_PAGE, [
                        msg_id::VAR_NAME => $res->name(),
                        msg_id::VAR_VALUE => $res->number(),
                        msg_id::VAR_VALUE_CHK => $num
                    ]);
                    $res->number = $num;
                }
                $res->expression_numbers = $this->html_step(self::STEP_CHECK_EXPRESSION,
                    fn() => $calc->expression_with_numbers($res, $ops, $frm_lst, $msg));
            }
        }
        log_debug($res_count . ' results of the table of ' . $tbl_lst->count() . ' numbers calculated', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
    }

    /**
     * load the values that a result of a table uses but the page lacks, e.g. the world GDP of the
     * potential loss of a problem, for all results of the table and without the units, the times
     * and the quality words (see is_marker), whose values are too many to load; by default the
     * values of all missing phrases are loaded with one paged call, which stays complete also if
     * they exceed the row limit of the backend
     *
     * @param value_list $tbl_lst the values and results of the table
     * @param data_object $dto the request cache to fill
     * @param formula_calc $calc the calculation that finds the operands of a result
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @param user_message $msg to report a problem of the api message to the user
     * @param api_type_list $typ_lst with api_types::LOAD_PER_PHRASE the missing phrases are loaded with a call per phrase instead of one paged call
     * @return void
     */
    private function add_missing_operand_values(
        value_list    $tbl_lst,
        data_object   $dto,
        formula_calc  $calc,
        formula_list  $frm_lst,
        user_message  $msg,
        api_type_list $typ_lst = new api_type_list()
    ): void
    {
        $page_lst = $this->html_step(self::STEP_CHECK_PAGE_LIST, fn() => $this->values_and_results($dto, $msg));
        [$phr_lst, $ctx_by_phr] = $this->html_step(self::STEP_CHECK_MISSING,
            fn() => $this->phrases_to_load($tbl_lst, $page_lst, $dto, $calc, $frm_lst, $msg));
        log_debug($phr_lst->count() . ' phrases of missing operands found: ' . $phr_lst->short_names(), url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
        $this->load_values_of_phrases($phr_lst, $dto, $msg, $typ_lst);
        log_debug('values of the missing operands loaded', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
        // an operand can be a result too e.g. the avoided emission of the potential gain
        $this->load_results_of_phrases($phr_lst, $ctx_by_phr, $dto, $msg);
        log_debug('results of the missing operands loaded', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
    }

    /**
     * @param value_list $tbl_lst the values and results of the table
     * @param value_list $page_lst the values and results of the page
     * @param data_object $dto the request cache with the triples of the page
     * @param formula_calc $calc the calculation that finds the operands of a result
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @param user_message $msg to report a problem of the phrases of an operand
     * @return array the phrases of the operands that the page lacks and per phrase id the phrases of every result that
     *               needs it, which its results may have at most
     */
    private function phrases_to_load(
        value_list   $tbl_lst,
        value_list   $page_lst,
        data_object  $dto,
        formula_calc $calc,
        formula_list $frm_lst,
        user_message $msg
    ): array
    {
        $phr_lst = new phrase_list();
        $ctx_by_phr = [];
        $prior_ids = $this->prior_phrase_ids($dto, $msg);
        foreach ($tbl_lst->lst() as $res) {
            if ($res instanceof result) {
                $res_ctx_ids = [...$res->src_grp->phr_lst()->ids(), ...$prior_ids];
                foreach ($calc->missing_operands($res, $page_lst, $frm_lst) as $opr_lst) {
                    foreach ($this->measured_phrases($opr_lst, $msg)->lst() as $phr) {
                        $phr_lst->add_phrase($phr);
                        $phr_id = $phr->id();
                        foreach ($res_ctx_ids as $ctx_id) {
                            $ctx_by_phr[$phr_id][$ctx_id] = $ctx_id;
                        }
                    }
                }
            }
        }
        return [$phr_lst, $ctx_by_phr];
    }

    /**
     * add the results of the given phrases to the request cache with one paged api call and only
     * within the contexts of the results that need them, because a result can only use a number
     * of its context (formula_calc::value_of), e.g. of all results of the initial effort only the
     * ones of the solutions in the rows of the table; the union of the contexts holds every phrase
     * that a needed result of any of the phrases can have, so the answer is complete for each phrase
     *
     * @param phrase_list $phr_lst the phrases whose results should be loaded
     * @param array $ctx_by_phr per phrase id the phrase ids that a needed result may have at most
     * @param data_object $dto the request cache to fill
     * @param user_message $msg to report a problem of the api message to the user
     * @return void
     */
    private function load_results_of_phrases(
        phrase_list  $phr_lst,
        array        $ctx_by_phr,
        data_object  $dto,
        user_message $msg
    ): void
    {
        if ($dto->online and !$dto->page_data_complete) {
            $todo_lst = new phrase_list();
            $ctx_ids = [];
            foreach ($phr_lst->lst() as $phr) {
                $phr_ctx_ids = array_values($ctx_by_phr[$phr->id()] ?? []);
                if (!$dto->has_results_within($phr->id(), $phr_ctx_ids)) {
                    $todo_lst->add_phrase($phr);
                    foreach ($phr_ctx_ids as $ctx_id) {
                        $ctx_ids[$ctx_id] = $ctx_id;
                    }
                }
            }
            if (!$todo_lst->is_empty()) {
                $uni_ctx_ids = array_values($ctx_ids);
                $res_lst = new result_list();
                $res_lst->load_by_phrase_list($todo_lst, $msg, $uni_ctx_ids);
                // also an empty answer is kept, so that the phrases are not asked again
                $dto->add_results_within($todo_lst->ids(), $uni_ctx_ids, $res_lst);
            }
        }
    }

    /**
     * @param data_object $dto the request cache with the triples of the page
     * @param user_message $msg to report a phrase of a "is follower of" chain that the page lacks
     * @return array the ids of the phrases that an operand "prior" can read instead of the phrase of
     *               its context (shared\calc\prior_operand), so that their results are loaded too
     */
    private function prior_phrase_ids(data_object $dto, user_message $msg): array
    {
        $result = [];
        foreach ($this->prior_names($dto) as $before) {
            if ($before != prior_operand::UNCLEAR) {
                $phr = $dto->phr_lst?->get_by_name($before, $msg);
                if ($phr != null) {
                    $result[] = $phr->id();
                }
            }
        }
        return $result;
    }

    /**
     * add the values of the given phrases to the request cache, by default with one api call that
     * loads the next page while the answer fills the row limit of the backend (ListBase::load_pages)
     *
     * @param phrase_list $phr_lst the phrases whose values should be loaded
     * @param data_object $dto the request cache to fill
     * @param user_message $msg to report a problem of the api message to the user
     * @param api_type_list $typ_lst with api_types::LOAD_PER_PHRASE the phrases are loaded with a call per phrase instead of one paged call
     * @return void
     */
    private function load_values_of_phrases(
        phrase_list   $phr_lst,
        data_object   $dto,
        user_message  $msg,
        api_type_list $typ_lst
    ): void
    {
        if ($typ_lst->load_per_phrase()) {
            foreach ($phr_lst->lst() as $phr) {
                $one_lst = new phrase_list();
                $one_lst->add_phrase($phr);
                $dto->load_values_of($one_lst, $msg);
            }
        } elseif (!$phr_lst->is_empty()) {
            $dto->load_values_of($phr_lst, $msg);
        }
    }

    /**
     * @param data_object|null $dto the request cache with the triples of the page
     * @return array per phrase name the name of the phrase before it in its "is follower of" chain (shared\calc\prior_operand)
     */
    function prior_names(?data_object $dto): array
    {
        $result = [];
        foreach ($dto?->phr_lst?->lst() ?? [] as $phr) {
            $is_follower = ($phr->is_triple() and $phr->get_verb()?->get_code_id() == verbs::FOLLOW);
            if ($is_follower and $phr->get_from() != null and $phr->get_to() != null) {
                $result = prior_operand::with_link($result, $phr->get_from()->name(), $phr->get_to()->name());
            }
        }
        return $result;
    }

    /**
     * @param data_object|null $dto the data cache of the page with the phrases
     * @return array per phrase name the names of the phrases that it is a kind of e.g. stock for LISP (shared\calc\phrase_kinds)
     */
    function kind_names(?data_object $dto): array
    {
        $result = [];
        foreach ($dto?->phr_lst?->lst() ?? [] as $phr) {
            $is_kind = ($phr->is_triple() and $phr->get_verb()?->get_code_id() == verbs::IS);
            if ($is_kind and $phr->get_from() != null and $phr->get_to() != null) {
                $result = phrase_kinds::with_link($result, $phr->get_from()->name(), $phr->get_to()->name());
            }
        }
        return $result;
    }

    /**
     * @param data_object|null $dto the data cache of the page with the phrases
     * @return formula_calc the calculation of the page with its follower chains and its "is a" links
     */
    private function page_calc(?data_object $dto): formula_calc
    {
        return new formula_calc($this->prior_names($dto), $this->kind_names($dto));
    }

    /**
     * the values of the page phrase as number input fields, e.g. the inputs of a use case page: the
     * other phrases of the value are the label, so the user sees which number is asked for, and the
     * fields are sorted by the label, because the value list has no order of its own
     *
     * @param word|triple|db_object|type_object|null $dbo the phrase of the page
     * @param user_message $msg to report a problem of the value load
     * @param data_object|null $dto the data cache of the page with the values
     * @return string the html code of the input fields or an empty string if the phrase has no value
     */
    function value_input_fields(
        word|triple|db_object|type_object|null $dbo,
        user_message                           $msg,
        ?data_object                           $dto = null
    ): string
    {
        $html = new html_base();
        $fields = [];
        foreach ($this->phrase_values($dbo, $msg, $dto) as $val) {
            $label = implode(' ', array_diff($val->phr_lst()->names(), [$dbo->phrase()->name()]));
            $fields[$label . $val->id()] = $html->form_input(
                html_base::INPUT_NUMBER, url_var::NUMERIC_VALUE . $val->id(), (string)$val->number(), $html->esc($label));
        }
        ksort($fields);
        return implode('', $fields);
    }

    /**
     * the input fields of a page (process_catch_fields.json): a phrase of the values of the page
     * phrase that is assigned a field type is a field of the page; a number field shows the number
     * of the page with the limits and the step that the values of the field phrase state, and a
     * phrase selector offers the phrases of the values of the field phrase with the one selected
     * that the page phrase uses; a number or phrase of the url wins, so the page shows the input
     * again after the refresh, and every input joins the refresh form by its form attribute
     *
     * @param word|triple|db_object|type_object|null $dbo the phrase of the page
     * @param user_message $msg to report a problem of the load
     * @param data_object|null $dto the data cache of the page with the values and the field triples
     * @param string $form_name the name of the refresh form that the fields join
     * @param array $url_arr the url parameters of the page with the entered numbers and phrases
     * @return string the html code of the fields sorted by name or an empty string if the page has no field
     */
    function input_fields(
        word|triple|db_object|type_object|null $dbo,
        user_message                           $msg,
        ?data_object                           $dto,
        string                                 $form_name,
        array                                  $url_arr
    ): string
    {
        $fields = [];
        if ($dto != null and $dbo != null) {
            $this->add_field_definitions($dto, $msg);
            $field_phr = [];
            $field_val = [];
            $field_val_phr = [];
            $linked = [];
            foreach ($this->phrase_values($dbo, $msg, $dto) as $val) {
                foreach ($val->phr_lst()->lst() as $phr) {
                    $name = $phr->name();
                    if ($this->field_type($phr, $dto, $msg) == triples::FIELD_NUMBER_WITH_LIMITS) {
                        if (!in_array($name, $linked)) {
                            $this->add_field_links($phr, $dto, $msg);
                            $linked[] = $name;
                            // after the links, because they add the field value phrases to the cache
                            $field_val_phr[$name] = $this->field_value_phrases($phr, $dto, $msg);
                        }
                        if ($this->has_field_value_phrases($val, $field_val_phr[$name], $msg)
                            and (!array_key_exists($name, $field_val)
                                or count($val->phr_lst()->lst()) < count($field_val[$name]->phr_lst()->lst()))) {
                            $field_phr[$name] = $phr;
                            $field_val[$name] = $val;
                        }
                    }
                }
            }
            foreach ($field_val as $name => $val) {
                $this->add_field_values($field_phr[$name], $dto, $msg);
                $fields[$name] = $this->number_field($field_phr[$name], $val, $dto, $form_name, $url_arr, $msg);
            }
            foreach ($this->selector_fields($dto, $msg) as $phr) {
                $this->add_field_values($phr, $dto, $msg);
                $field = $this->selector_field($phr, $dbo, $dto, $form_name, $url_arr, $msg);
                if ($field != '') {
                    $fields[$phr->name()] = $field;
                }
            }
        }
        ksort($fields);
        return implode('', $fields);
    }

    /**
     * add the field types and properties of process_catch_fields.json to the request cache, so
     * that the page knows which of its phrases are fields; an offline cache has them from its fixture
     *
     * @param data_object $dto the request cache to fill
     * @param user_message $msg to report a problem of the api message to the user
     * @return void
     */
    private function add_field_definitions(data_object $dto, user_message $msg): void
    {
        if ($dto->online and !$dto->page_data_complete
            and $dto->phr_lst->get_by_name(triples::FIELD_NUMBER_WITH_LIMITS, $msg) == null) {
            $lst = new phrase_list();
            if ($lst->load_related_by_name(triples::SYSTEM_PROCESS_CATCH_FIELD, foaf_direction::BOTH, $msg, 3)) {
                $dto->add_phrases($lst, $msg);
            }
        }
    }

    /**
     * add the triples of a field phrase and the triples of these triples to the request cache,
     * so that the field value phrases are known e.g. "household consumption input period"
     * (household consumption has a annual) that "can be field value phrases"
     *
     * @param phrase $phr the field phrase e.g. "household consumption"
     * @param data_object $dto the request cache to fill
     * @param user_message $msg to report a problem of the api message to the user
     * @return void
     */
    private function add_field_links(phrase $phr, data_object $dto, user_message $msg): void
    {
        if ($dto->online and !$dto->page_data_complete) {
            $lst = new phrase_list();
            if ($lst->load_related_by_name($phr->name(), foaf_direction::UP, $msg, 2)) {
                $dto->add_phrases($lst, $msg);
            }
        }
    }

    /**
     * add the values of a field phrase to the request cache, which state the limits and the step
     * of a number field or the phrases of a selector; loaded once per field phrase
     *
     * @param phrase $phr the field phrase e.g. "PV capacity"
     * @param data_object $dto the request cache to fill
     * @param user_message $msg to report a problem of the api message to the user
     * @return void
     */
    private function add_field_values(phrase $phr, data_object $dto, user_message $msg): void
    {
        if ($dto->val_lst->get_by_names([$phr->name()]) == null) {
            $phr_lst = new phrase_list();
            $phr_lst->add_phrase($phr);
            $dto->load_values_of($phr_lst, $msg);
        }
    }

    /**
     * @param phrase $phr a phrase of a value of the page
     * @param data_object $dto the request cache with the field triples
     * @param user_message $msg to report a problem of the cache
     * @return string the name of the field type that the phrase is assigned to, or '' if it is no field
     */
    private function field_type(phrase $phr, data_object $dto, user_message $msg): string
    {
        $result = '';
        $types = [triples::FIELD_NUMBER_WITH_LIMITS, triples::FIELD_PHRASE_SELECTOR_TYPE, triples::CALCULATOR_CHECKBOX];
        foreach ($dto->phr_lst->children($phr, $msg)->lst() as $trp) {
            $to_name = $trp->obj()?->get_to()?->name() ?? '';
            if (in_array($to_name, $types)) {
                $result = $to_name;
            }
        }
        return $result;
    }

    /**
     * the field value phrases of a field phrase, found once for all values of the field, because each search scans
     * the whole request cache twice; a field value phrase is the "to" of a triple of the field phrase that "can be"
     * a field value phrase
     *
     * @param phrase $phr the field phrase e.g. "household consumption"
     * @param data_object $dto the request cache with the field triples
     * @param user_message $msg to report a problem of the cache
     * @return phrase[] the phrases that a value of the field must have e.g. "annual", none if the field has none
     */
    function field_value_phrases(phrase $phr, data_object $dto, user_message $msg): array
    {
        $result = [];
        foreach ($dto->phr_lst->children($phr, $msg)->lst() as $trp) {
            foreach ($dto->phr_lst->children($trp, $msg)->lst() as $prop) {
                $to_name = $prop->obj()?->get_to()?->name() ?? '';
                $val_phr = $trp->obj()?->get_to();
                if ($to_name == triples::FIELD_VALUE_PHRASES and $val_phr != null) {
                    $result[] = $val_phr;
                }
            }
        }
        return $result;
    }

    /**
     * true if the value has all field value phrases of the field phrase, so that a field shows
     * the input value e.g. 4500 kWh annual and not a monthly value of the same field phrase
     *
     * @param sandbox_value $val a value of the page with the field phrase
     * @param phrase[] $field_val_phr the field value phrases of the field phrase (field_value_phrases)
     * @param user_message $msg to report a problem of a phrase type
     * @return bool true if the value has every field value phrase or if the field has none
     */
    private function has_field_value_phrases(sandbox_value $val, array $field_val_phr, user_message $msg): bool
    {
        $result = true;
        foreach ($field_val_phr as $val_phr) {
            if (!$val->has_phrase($val_phr, $msg)) {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * @param data_object $dto the request cache with the field triples
     * @param user_message $msg to report a problem of the cache
     * @return array the phrases that are assigned the phrase selector type e.g. "yield factor"
     */
    private function selector_fields(data_object $dto, user_message $msg): array
    {
        $result = [];
        $type = $dto->phr_lst->get_by_name(triples::FIELD_PHRASE_SELECTOR_TYPE, $msg);
        if ($type != null) {
            foreach ($dto->phr_lst->parents($type, $msg)->lst() as $phr) {
                $result[] = $phr;
            }
        }
        return $result;
    }

    /**
     * the number of a property of a field phrase, which a value with the field phrase and the
     * property phrase states e.g. 0.5 with "PV capacity" and "field step"
     *
     * @param phrase $phr the field phrase
     * @param string $prop_name the name of the property triple e.g. triples::FIELD_STEP
     * @param data_object $dto the request cache with the values of the field phrase
     * @return float|null the number or null if the field has no such property
     */
    private function field_property(phrase $phr, string $prop_name, data_object $dto): ?float
    {
        return $dto->val_lst->get_by_names([$phr->name(), $prop_name])?->number();
    }

    /**
     * a property of a field of a calculator page by its input item first, because the field phrase is shared with
     * other pages, e.g. the range of the USD/CHF rate of the ABB page is no range of the DKK rate of the portfolio split
     *
     * @param phrase $item the input item of the page e.g. ABB share decision assumption exchange rate
     * @param phrase $phr the field phrase e.g. exchange rate
     * @param string $prop_name the property e.g. triples::FIELD_LIMIT_DOWN
     * @param data_object $dto the request cache with the property values
     * @return float|null the number of the item and the property, else of the phrase and the property, null if none
     */
    private function item_property(phrase $item, phrase $phr, string $prop_name, data_object $dto): ?float
    {
        return $this->field_property($item, $prop_name, $dto) ?? $this->field_property($phr, $prop_name, $dto);
    }

    /**
     * a number field of the page with its label, the number of the page or of the url, the limits
     * and the step of the field and the unit of the number behind the input
     *
     * @param phrase $phr the field phrase e.g. "PV capacity"
     * @param sandbox_value $val the value of the page phrase with the field phrase
     * @param data_object $dto the request cache with the property values of the field
     * @param string $form_name the refresh form that the input joins
     * @param array $url_arr the url parameters with the entered number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the field
     */
    private function number_field(
        phrase        $phr,
        sandbox_value $val,
        data_object   $dto,
        string        $form_name,
        array         $url_arr,
        user_message  $msg
    ): string
    {
        $html = new html_base();
        $name = url_var::NUMERIC_VALUE . $phr->id();
        $num = array_key_exists($name, $url_arr) ? (float)$url_arr[$name] : $this->field_shown($val->number(), $val, $msg);
        $input = $html->input_number($name, $num,
            $this->field_shown($this->field_property($phr, triples::FIELD_LIMIT_DOWN, $dto), $val, $msg),
            $this->field_shown($this->field_property($phr, triples::FIELD_LIMIT_UP, $dto), $val, $msg),
            $this->field_shown($this->field_property($phr, triples::FIELD_STEP, $dto), $val, $msg), $form_name);
        $unit = $this->field_unit_text($val, $msg);
        if ($unit != '') {
            $input .= $html->span($html->esc($unit), styles::INPUT_UNIT);
        }
        return $html->div($html->label($html->esc($phr->name()), $name) . $input, styles::INPUT_FIELD);
    }

    /**
     * @param sandbox_value $val a value of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the symbol of the unit phrase of the value e.g. "kWh/a" or "x" of a factor, else its name, after the
     *                name of the scaling e.g. "billion $", or '' if the value has no unit
     */
    function unit_name(sandbox_value $val, user_message $msg): string
    {
        $result = '';
        foreach ($val->phr_lst()->lst() as $phr) {
            if ($result == '' and ($phr->is_measure($msg) or $phr->is_ratio_unit($msg) or $phr->is_factor($msg))) {
                $result = $phr->unit_text($msg);
            } elseif ($result == '' and $phr->is_percent($msg)) {
                // not the symbol "%" of the percent word, because the unit of a table cell is the name; a field uses field_unit
                $result = $phr->name();
            }
        }
        return $this->scaled_unit($result, $val, $msg);
    }

    /**
     * @param string $unit the unit of the number e.g. "$" or '' for a number without unit
     * @param sandbox_value $val the value or result with the phrases of the number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the name of the shown scaling of the number before the unit e.g. "billion $" or "billion" alone,
     *                because the number is stated in the scaling, else the unit
     */
    private function scaled_unit(string $unit, sandbox_value $val, user_message $msg): string
    {
        $scaling = '';
        foreach ($val->phr_lst()->lst() as $phr) {
            if ($scaling == '' and $phr->is_scaling($msg) and $phr->is_shown_unit($msg)) {
                $scaling = $phr->name();
            }
        }
        return trim($scaling . sandbox_value::UNIT_SEPARATOR . $unit);
    }

    /**
     * a phrase selector field of the page: the phrases of the values of the field phrase are the
     * options e.g. the orientations of the yield factor, and the one the page phrase uses or the
     * one of the url is selected; a selector none of whose options the page phrase uses is no
     * field of this page
     *
     * @param phrase $phr the field phrase e.g. "yield factor"
     * @param word|triple|db_object|type_object $dbo the phrase of the page
     * @param data_object $dto the request cache with the values of the field phrase and the triples of the page phrase
     * @param string $form_name the refresh form that the selector joins
     * @param array $url_arr the url parameters with the selected phrase
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the field or an empty string if the page phrase uses no option
     */
    private function selector_field(
        phrase                            $phr,
        word|triple|db_object|type_object $dbo,
        data_object                       $dto,
        string                            $form_name,
        array                             $url_arr,
        user_message                      $msg
    ): string
    {
        $result = '';
        $options = $this->selector_options($phr, $dto, $msg);
        $used = [];
        foreach ($dto->phr_lst->children($dbo->phrase(), $msg)->lst() as $trp) {
            $used[] = $trp->obj()?->get_to()?->id();
        }
        $selected = array_values(array_intersect(array_keys($options), $used))[0] ?? null;
        if ($selected !== null) {
            $html = new html_base();
            $sel = new html_selector();
            $sel->name = url_var::PHRASE . $phr->id();
            $sel->form = $form_name;
            $sel->lst = $options;
            $sel->selected = $url_arr[$sel->name] ?? $selected;
            $sel->with_label = false;
            // the label points to the id that the selector builds from its name and its label message
            $dom_id = $sel->name . '_' . strtolower($sel->label_id->name);
            $result = $html->div($html->label($html->esc($phr->name()), $dom_id) . $sel->display(), styles::INPUT_FIELD);
        }
        return $result;
    }

    /**
     * @param phrase $phr the field phrase e.g. "yield factor"
     * @param data_object $dto the request cache with the values of the field phrase
     * @param user_message $msg to report a problem of the phrase types
     * @return array the option names by phrase id: the phrases of the values of the field phrase
     *               without the field phrase and the units, sorted by name
     */
    private function selector_options(phrase $phr, data_object $dto, user_message $msg): array
    {
        $result = [];
        foreach ($dto->val_lst->lst() as $val) {
            $names = $val->phr_lst()->names();
            if (in_array($phr->name(), $names)) {
                foreach ($val->phr_lst()->lst() as $opt) {
                    $is_unit = ($opt->is_measure($msg) or $opt->is_percent($msg) or $opt->is_scaling($msg));
                    if ($opt->id() != $phr->id() and !$is_unit) {
                        $result[$opt->id()] = $opt->name();
                    }
                }
            }
        }
        asort($result);
        return $result;
    }

    /**
     * the values that the calculation of the results of the page uses, e.g. for the assumptions
     * and the sources of a use case page; the results of the page and their formulas are loaded
     * if the cache lacks them, and so are the values of the context of each result
     *
     * @param word|triple|db_object|type_object $dbo the phrase of the page
     * @param user_message $msg to report a problem of the load
     * @param data_object $dto the data cache of the page with the values, the results and the formulas
     * @param api_type_list $typ_lst with api_types::LOAD_PER_PHRASE the context of a result is loaded with a call per phrase instead of one paged call
     * @return array the values and results that the results of the page use, each once
     */
    private function operand_values(
        word|triple|db_object|type_object $dbo,
        user_message                      $msg,
        data_object                       $dto,
        api_type_list                     $typ_lst = new api_type_list()
    ): array
    {
        $result = [];
        $this->add_phrase_results($dto, $dbo->phrase(), $msg);
        $calc = $this->page_calc($dto);
        // in a fixed order, because the order of the operands is the order of their sources on the page
        foreach ($this->result_related_list($dbo, $dto, $dto->phr_lst)->sorted_by_impact($msg) as $res) {
            $this->add_context_values($res, $dto, $msg, $typ_lst);
            $operands = $calc->operands($res, $this->values_and_results($dto, $msg), $dto->formula_list());
            foreach ($operands as $val) {
                $result[$val->id()] = $val;
            }
        }
        return $result;
    }

    /**
     * complete the source of each value that knows its source only by the id (the value api
     * message carries the source id, not the name), from the source cache of the page or else
     * loaded from the backend once for all values, so that the page can show the source names
     *
     * @param array $vals the values of the page
     * @param data_object $dto the data cache of the page with the sources
     * @param user_message $msg to report a problem of the api message to the user
     * @return void
     */
    private function add_sources(array $vals, data_object $dto, user_message $msg): void
    {
        $ids = [];
        foreach ($vals as $val) {
            $id = $this->source_id_without_name($val);
            if ($id != 0 and !$dto->src_lst->has_id($id)) {
                $ids[$id] = $id;
            }
        }
        if ($ids != [] and $dto->online and !$dto->page_data_complete) {
            $src_lst = new source_list();
            if ($src_lst->load_by_ids(array_values($ids), $msg)) {
                $dto->src_lst->merge($src_lst, $msg);
            }
        }
        foreach ($vals as $val) {
            $id = $this->source_id_without_name($val);
            if ($id != 0 and $dto->src_lst->has_id($id)) {
                $val->src = $dto->src_lst->get($id);
            }
        }
    }

    /**
     * @param value|result $val a value of the page
     * @return int the id of the source of the value if the value lacks the source name, else zero
     */
    private function source_id_without_name(value|result $val): int
    {
        $id = 0;
        if ($val instanceof value and $val->src != null and ($val->src->name() ?? '') == '') {
            $id = $val->src->id() ?? 0;
        }
        return $id;
    }

    /**
     * the notes of a page: the descriptions of the formulas that calculate the results of the
     * page, each as a paragraph with the formula name in front, sorted by the name, so the notes
     * are the formula descriptions of the use case file and not a text of their own
     *
     * @param word|triple|db_object|type_object|null $dbo the phrase of the page
     * @param user_message $msg to report a problem of the load
     * @param data_object|null $dto the data cache of the page with the results and the formulas
     * @return string the html code of the notes or an empty string if no formula of the page has a description
     */
    function formula_notes(
        word|triple|db_object|type_object|null $dbo,
        user_message                           $msg,
        ?data_object                           $dto = null
    ): string
    {
        $html = new html_base();
        $notes = [];
        if ($dto != null and $dbo != null and ($dbo::class == word::class or $dbo::class == triple::class)) {
            $this->add_phrase_results($dto, $dbo->phrase(), $msg);
            foreach ($this->result_related_list($dbo, $dto, $dto->phr_lst)->lst() as $res) {
                $id = $res->frm?->id() ?? 0;
                if ($id != 0 and $dto->frm_lst->has_id($id)) {
                    $frm = $dto->frm_lst->get($id);
                    if ($frm->get_description() != '') {
                        $notes[$frm->name()] = $html->p($html->bold($frm->name()) . ' ' . $html->esc($frm->get_description()));
                    }
                }
            }
        }
        ksort($notes);
        return implode('', $notes);
    }

    /**
     * the assumptions of a page: the values that the calculation of the results of the page uses
     * and that the page phrase does not carry, e.g. the yield, the lifetime and the reference mixes
     * of the PV balance, each as a number field with the tag "measured" for a value with a source,
     * with the source as the hint, or "assumed" with the confidence that a value with the same
     * phrases and the confidence word states; an entered number of the url is shown again
     *
     * @param word|triple|db_object|type_object|null $dbo the phrase of the page
     * @param user_message $msg to report a problem of the load
     * @param data_object|null $dto the data cache of the page with the values, the results and the formulas
     * @param string $form_name the name of the refresh form that the fields join
     * @param array $url_arr the url parameters of the page with the entered numbers
     * @param array $skip the names of the phrases whose values are shown already e.g. the
     *                    inputs and the assumptions that the calculator lists
     * @param api_type_list $typ_lst with api_types::LOAD_PER_PHRASE the context of a result is loaded with a call per phrase instead of one paged call
     * @return string the html code of the fields sorted by label or an empty string if the page has no assumption
     */
    function assumption_fields(
        word|triple|db_object|type_object|null $dbo,
        user_message                           $msg,
        ?data_object                           $dto,
        string                                 $form_name,
        array                                  $url_arr,
        array                                  $skip = [],
        api_type_list                          $typ_lst = new api_type_list()
    ): string
    {
        $fields = [];
        if ($dto != null and $dbo != null and ($dbo::class == word::class or $dbo::class == triple::class)) {
            $vals = $this->operand_values($dbo, $msg, $dto, $typ_lst);
            $this->add_sources($vals, $dto, $msg);
            foreach ($vals as $val) {
                $names = $val->phr_lst()->names();
                if ($val instanceof value and !in_array($dbo->phrase()->name(), $names)
                    and array_intersect($skip, $names) == []) {
                    $label = $this->assumption_label($val, $msg);
                    $fields[$label . $val->id()] = $this->assumption_field($val, $label, $dto, $form_name, $url_arr, $msg);
                }
            }
        }
        ksort($fields);
        return implode('', $fields);
    }

    /**
     * the phrases of the items whose number a field shows, so that no assumption field repeats it e.g. the share
     * price of the ABB share decision (assumption_fields); not a phrase selector, which shows the option phrases and
     * not the numbers of their values, so that e.g. the measured east-west yield factor of the PV page stays an assumption
     *
     * @param calculator $calc the calculator of the page
     * @param array $items the input items of the calculator
     * @param data_object $dto the request cache with the field triples
     * @param user_message $msg to report a problem of the cache
     * @return array the names of the field phrases e.g. "price"
     */
    function calculator_number_names(calculator $calc, array $items, data_object $dto, user_message $msg): array
    {
        $result = [];
        foreach ($items as $item) {
            $phr = $calc->item_phrase($item);
            if ($phr != null and $this->field_type($phr, $dto, $msg) != triples::FIELD_PHRASE_SELECTOR_TYPE) {
                $result[] = $phr->name();
            }
        }
        return $result;
    }

    /**
     * add the values that a result may use to the request cache: the values of the phrases of
     * the context of the result, without the units, the times and the quality words, whose values
     * are too many to load and never an operand on their own; by default the values of all phrases
     * of the context are loaded with one paged call, which stays complete also if they exceed the
     * row limit of the backend; each phrase or context is loaded once
     *
     * @param result $res a result of the page with the phrases of the values used
     * @param data_object $dto the request cache to fill
     * @param user_message $msg to report a problem of the api message to the user
     * @param api_type_list $typ_lst with api_types::LOAD_PER_PHRASE the context is loaded with a call per phrase instead of one paged call
     * @return void
     */
    private function add_context_values(
        result        $res,
        data_object   $dto,
        user_message  $msg,
        api_type_list $typ_lst = new api_type_list()
    ): void
    {
        $ctx = $res->src_grp?->phr_lst();
        if ($ctx != null) {
            $phr_lst = new phrase_list();
            foreach ($ctx->lst() as $phr) {
                if (!$this->is_marker($phr, $msg)) {
                    $phr_lst->add_phrase($phr);
                }
            }
            $this->load_values_of_phrases($phr_lst, $dto, $msg, $typ_lst);
        }
    }

    /**
     * @param data_object $dto the request cache of the page
     * @param user_message $msg to report a problem of the merge
     * @return value_list the values of the page followed by its results, as the calculation resolves its operands
     */
    private function values_and_results(data_object $dto, user_message $msg): value_list
    {
        $lst = clone $dto->val_lst;
        $lst->add_results($dto->res_lst, $msg);
        return $lst;
    }

    /**
     * @param phrase_list $opr_lst the phrases that one missing operand names
     * @param user_message $msg to report a problem of the phrase types
     * @return phrase_list the phrases of the operand whose numbers are loaded: without the units, the times and the
     *                     quality words, whose values are too many to load, except if the operand names only such
     *                     phrases, e.g. the unit "EUR per tonne" of the social cost of carbon, which is the number itself
     */
    private function measured_phrases(phrase_list $opr_lst, user_message $msg): phrase_list
    {
        $result = new phrase_list();
        foreach ($opr_lst->lst() as $phr) {
            if (!$this->is_marker($phr, $msg)) {
                $result->add_phrase($phr);
            }
        }
        if ($result->is_empty()) {
            $result = $opr_lst;
        }
        return $result;
    }

    /**
     * @param phrase $phr a phrase of a value
     * @param user_message $msg to report a problem of the phrase types
     * @return bool true if the phrase is a unit, a scaling, a time or a quality word, which says
     *              how a number is stated but not what it measures
     */
    private function is_marker(phrase $phr, user_message $msg): bool
    {
        return $phr->is_measure($msg) or $phr->is_percent($msg) or $phr->is_scaling($msg)
            or $phr->is_time($msg) or $phr->is_quality($msg) or in_array($phr->name(), words::VALUE_MARKERS);
    }

    /**
     * @param value $val a value used by the results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the label of the assumption: the phrases of the value that say what it measures
     */
    private function assumption_label(value $val, user_message $msg): string
    {
        $names = [];
        foreach ($val->phr_lst()->lst() as $phr) {
            if (!$this->is_marker($phr, $msg)) {
                $names[] = $phr->name();
            }
        }
        return implode(' ', $names);
    }

    /**
     * an assumption as a number field with the label, the measured or assumed tag, the unit of
     * the number and the source as the hint
     *
     * @param value $val the value used by a result of the page
     * @param string $label the label of the assumption
     * @param data_object $dto the request cache with the confidence values
     * @param string $form_name the refresh form that the input joins
     * @param array $url_arr the url parameters with the entered number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the field
     */
    private function assumption_field(
        value        $val,
        string       $label,
        data_object  $dto,
        string       $form_name,
        array        $url_arr,
        user_message $msg
    ): string
    {
        $html = new html_base();
        $name = url_var::NUMERIC_VALUE . $val->id();
        $num = array_key_exists($name, $url_arr) ? (float)$url_arr[$name] : $this->field_shown($val->number(), $val, $msg);
        $text = $html->esc($label) . ' ' . $html->span($this->assumption_tag($val, $dto, $msg), styles::INPUT_TAG);
        $unit = $this->field_unit($val, $msg);
        $input = $html->input_number($name, $num, null, null, null, $form_name)
            . $this->calculator_save_vars((string)$val->id(), $val, $label, $unit, $form_name);
        $unit_text = $this->field_unit_text($val, $msg);
        if ($unit_text != '') {
            $input .= $html->span($html->esc($unit_text), styles::INPUT_UNIT);
        }
        $hint = $val->has_external_source() ? ($val->src->name() ?? '') : '';
        if ($hint != '') {
            $input .= $html->span($html->esc($hint), styles::INPUT_HINT);
        }
        return $html->div($html->label($text, $name) . $input, styles::INPUT_FIELD);
    }

    /**
     * @param value $val the value used by a result of the page
     * @param data_object $dto the request cache with the confidence values
     * @param user_message $msg to report a problem of the phrase types
     * @return string "measured" for a value with an external source, else "assumed" with the confidence if one is stated
     */
    function assumption_tag(value $val, data_object $dto, user_message $msg): string
    {
        global $mtr;
        $result = $mtr->txt(msg_id::FIELD_TAG_MEASURED);
        if (!$val->has_external_source()) {
            $result = $mtr->txt(msg_id::FIELD_TAG_ASSUMED);
            $conf = $dto->val_lst->get_by_names([...$this->names_without_unit($val, $msg), words::CONFIDENCE]);
            if ($conf != null) {
                $result .= ' ' . $conf->number();
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value $val a value of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return array the phrase names of the value without its unit, because a confidence has its own unit e.g. percent for a value in kg per kWh
     */
    private function names_without_unit(sandbox_value $val, user_message $msg): array
    {
        $result = [];
        foreach ($val->phr_lst()->lst() as $phr) {
            if (!$phr->is_measure($msg) and !$phr->is_ratio_unit($msg) and !$phr->is_percent($msg)) {
                $result[] = $phr->name();
            }
        }
        return $result;
    }

    /**
     * the fields of a calculator list (docs/llm/new_view_sample_pv_balance.md section 3.2): one
     * field per item in the order of the calculator, a phrase selector if the phrase of the item
     * is one, else a number field with the number of the item phrase; the label and the hint are
     * the calculator texts of the item or of its phrase (rule 6) and an assumption gets the
     * measured or assumed tag; an entered number of the url is shown again
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase[] $items the items of the list e.g. the inputs
     * @param word|triple $dbo the phrase of the page
     * @param user_message $msg to report a problem of the load
     * @param data_object $dto the request cache with the field triples and the values
     * @param string $form_name the refresh form that the fields join
     * @param array $url_arr the url parameters with the entered numbers
     * @param bool $assumption true for the assumptions, which show the measured or assumed tag
     * @return string the html code of the fields
     */
    function calculator_fields(
        calculator   $calc,
        array        $items,
        word|triple  $dbo,
        user_message $msg,
        data_object  $dto,
        string       $form_name,
        array        $url_arr,
        bool         $assumption = false
    ): string
    {
        $result = '';
        // the numbers of the sources of the whole page, so that a hint names the same [n] as the source list
        $src_ids = $this->calculator_source_ids($calc, $dbo, $dto, $msg);
        foreach ($items as $item) {
            $phr = $calc->item_phrase($item);
            if ($phr != null) {
                $type = $this->field_type($phr, $dto, $msg);
                if ($calc->has_flag($item, triples::CALCULATOR_READ_ONLY)) {
                    $result .= $this->calculator_read_only($calc, $item, $phr, $dbo, $dto, $src_ids, $msg);
                } elseif ($calc->has_flag($item, triples::CALCULATOR_REPEAT)) {
                    $result .= $this->calculator_repeat($calc, $item, $phr, $dbo, $dto, $form_name, $url_arr, $src_ids, $msg);
                } elseif ($type == triples::CALCULATOR_CHECKBOX) {
                    $result .= $this->calculator_checkbox($calc, $item, $phr, $dbo, $dto, $form_name, $url_arr, $msg);
                } elseif ($type == triples::FIELD_PHRASE_SELECTOR_TYPE) {
                    $result .= $this->calculator_selector($calc, $item, $phr, $dbo, $dto, $form_name, $url_arr, $src_ids, $msg);
                } else {
                    $result .= $this->calculator_number_fields($calc, $item, $phr, $dbo, $dto, $form_name, $url_arr, $assumption, $src_ids, $msg);
                }
            }
        }
        return $result;
    }

    /**
     * the number field of an item, or for values that differ only by their unit one box with an input per value e.g.
     * per exchange rate
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase $item the item of the field e.g. portfolio split assumption exchange rate
     * @param phrase $phr the phrase of the item e.g. exchange rate
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values
     * @param string $form_name the refresh form that the inputs join
     * @param array $url_arr the url parameters with the entered numbers
     * @param bool $assumption true to add the measured or assumed tag and the description of the value as the hint
     * @param array $src_ids the sources of the page in the order of their number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the fields
     */
    private function calculator_number_fields(
        calculator   $calc,
        phrase       $item,
        phrase       $phr,
        word|triple  $dbo,
        data_object  $dto,
        string       $form_name,
        array        $url_arr,
        bool         $assumption,
        array        $src_ids,
        user_message $msg
    ): string
    {
        $unit_vals = $this->calculator_unit_values($phr, $dbo, $dto, $msg);
        if ($unit_vals == []) {
            $result = $this->calculator_number($calc, $item, $phr, $dbo, $dto, $form_name, $url_arr, $assumption, $src_ids, $msg);
        } else {
            $result = $this->calculator_unit_box($calc, $item, $phr, $unit_vals, $dbo, $dto, $form_name, $url_arr, $src_ids, $msg);
        }
        return $result;
    }

    /**
     * the values of a field phrase that differ only by their unit as one box with a label and an input per value, e.g.
     * EUR 0.98 and USD 0.9 of the exchange rates, keyed by the value id, because the field phrase is the same
     * (calculator_json.js unitBox)
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase $item the item of the field e.g. portfolio split assumption exchange rate
     * @param phrase $phr the phrase of the item e.g. exchange rate
     * @param sandbox_value[] $unit_vals the values of the box (calculator_unit_values)
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values
     * @param string $form_name the refresh form that the inputs join
     * @param array $url_arr the url parameters with the entered numbers
     * @param array $src_ids the sources of the page in the order of their number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the box and the hint of the item below it
     */
    private function calculator_unit_box(
        calculator   $calc,
        phrase       $item,
        phrase       $phr,
        array        $unit_vals,
        word|triple  $dbo,
        data_object  $dto,
        string       $form_name,
        array        $url_arr,
        array        $src_ids,
        user_message $msg
    ): string
    {
        $html = new html_base();
        $cells = '';
        foreach ($unit_vals as $val) {
            $field = (string)$val->id();
            $name = url_var::NUMERIC_VALUE . $field;
            $num = array_key_exists($name, $url_arr) ? (float)$url_arr[$name] : $this->field_shown($val->number(), $val, $msg);
            $input = $this->calculator_number_input($item, $phr, $name, $num, $val, $dto, $form_name, $msg);
            $unit = $this->field_unit($val, $msg);
            $input .= $this->calculator_save_vars($field, $val, $calc->label($item), $unit, $form_name);
            $cells .= $html->label($html->esc($this->calculator_unit_box_label($calc, $val, $msg)), $name) . $input;
        }
        $hint_html = $this->calculator_field_hint($calc->hint($item), '', $dbo, $dto, $src_ids, $msg);
        return $html->div($cells, styles::CALC_RATE_BOX) . $hint_html;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param sandbox_value $val a value of the box of a field phrase (calculator_unit_box)
     * @param user_message $msg to report a problem of the phrase types
     * @return string the phrase that tells the value apart: the to of its unit triple e.g. EUR of CHF per EUR, because
     *                the from is the same for each value, else the unit e.g. kWh (calculator_json.js unitBoxLabel)
     */
    private function calculator_unit_box_label(calculator $calc, sandbox_value $val, user_message $msg): string
    {
        $to = $this->unit_phrase($val, $msg)?->get_to();
        return $to == null ? $this->field_unit($val, $msg) : $calc->phrase_label($to);
    }

    /**
     * a number field of a calculator with the input and its unit on one line
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase $item the item of the field e.g. PV installation input PV capacity
     * @param phrase $phr the phrase of the item e.g. PV capacity
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values
     * @param string $form_name the refresh form that the input joins
     * @param array $url_arr the url parameters with the entered number
     * @param bool $assumption true to add the measured or assumed tag and the description of the value as the hint
     * @param array $src_ids the sources of the page in the order of their number
     * @param user_message $msg to report a problem of the phrase types
     * @param phrase|null $instance the instance of a repeated field, which gets its own number and name behind the label
     * @return string the html code of the field
     */
    private function calculator_number(
        calculator   $calc,
        phrase       $item,
        phrase       $phr,
        word|triple  $dbo,
        data_object  $dto,
        string       $form_name,
        array        $url_arr,
        bool         $assumption,
        array        $src_ids,
        user_message $msg,
        ?phrase      $instance = null
    ): string
    {
        $html = new html_base();
        $field_phr = $instance ?? $phr;
        $field = (string)$field_phr->id();
        $val = $instance == null
            ? $this->calculator_value($phr, $dbo, $dto, $msg)
            : $this->calculator_repeat_value($calc, $phr, $instance, $dbo, $dto, $msg);
        $name = url_var::NUMERIC_VALUE . $field;
        $num = array_key_exists($name, $url_arr) ? (float)$url_arr[$name] : $this->field_shown($val?->number(), $val, $msg);
        $label = $calc->label($item);
        if ($instance != null) {
            $label .= ' ' . $calc->phrase_label($instance);
        }
        $text = $html->esc($label);
        $hint = $calc->hint($item);
        $tag = $calc->tag($item);
        if (($assumption or $tag != '') and $val instanceof value) {
            $tag_style = $val->has_external_source() ? styles::INPUT_TAG_MEASURED : styles::INPUT_TAG_ASSUMED;
            $text .= ' ' . $html->span($tag != '' ? $html->esc($tag) : $this->assumption_tag($val, $dto, $msg), $tag_style);
            if ($hint == '') {
                $hint = $val->get_description();
            }
        }
        // the note of a number in another unit, currency or price base than the page e.g. USD of 2022
        if ($val instanceof value) {
            $text .= $val->note_mark();
        }
        $input = $this->calculator_number_input($item, $phr, $name, $num, $val, $dto, $form_name, $msg);
        $unit = $val == null ? '' : $this->field_unit($val, $msg);
        if ($val != null) {
            $input .= $this->calculator_save_vars($field, $val, $label, $unit, $form_name);
        }
        $unit_text = $val == null ? '' : $this->field_unit_text($val, $msg);
        if ($unit_text != '') {
            $input .= $html->span($html->esc($unit_text), styles::INPUT_UNIT);
        }
        $input .= $this->calculator_remove_button($calc, $phr, $instance);
        $refs = $this->field_source_refs($phr, $val, $dto, $src_ids, $msg);
        $hint_html = $this->calculator_field_hint($hint, $refs, $dbo, $dto, $src_ids, $msg);
        return $html->div($html->label($text, $name) . $html->div($input, styles::INPUT_ROW) . $hint_html, styles::INPUT_FIELD);
    }

    /**
     * @param phrase $item the item of the field e.g. PV installation input PV capacity
     * @param phrase $phr the phrase of the item e.g. PV capacity
     * @param string $name the url var of the number e.g. "n2757"
     * @param float|null $num the number shown, null for an empty input
     * @param sandbox_value|null $val the value of the input, whose unit decides the shown limits e.g. a share in percent
     * @param data_object $dto the request cache with the limits
     * @param string $form_name the refresh form that the input joins
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the number input with the limits of the item, else of its phrase (item_property)
     */
    private function calculator_number_input(
        phrase         $item,
        phrase         $phr,
        string         $name,
        ?float         $num,
        ?sandbox_value $val,
        data_object    $dto,
        string         $form_name,
        user_message   $msg
    ): string
    {
        $html = new html_base();
        $min = $this->field_shown($this->item_property($item, $phr, triples::FIELD_LIMIT_DOWN, $dto), $val, $msg);
        $max = $this->field_shown($this->item_property($item, $phr, triples::FIELD_LIMIT_UP, $dto), $val, $msg);
        $step = $this->field_shown($this->item_property($item, $phr, triples::FIELD_STEP, $dto), $val, $msg);
        return $html->input_number($name, $num, $min, $max, $step, $form_name);
    }

    /**
     * @param string $hint the hint of the item e.g. "per unit of currency, bank report {source:bank report}"
     * @param string $refs the numbers of the sources of the shown value e.g. "[1]", '' for a field without them
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param array $src_ids the sources of the page in the order of their number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the hint below a number or a read only field, a text that names its sources by a
     *                placeholder without the generated source numbers e.g. the trailing EPS of the ABB share decision
     *                (calculator_json.js hintHtml)
     */
    function calculator_field_hint(
        string       $hint,
        string       $refs,
        word|triple  $dbo,
        data_object  $dto,
        array        $src_ids,
        user_message $msg
    ): string
    {
        $html = new html_base();
        $result = $this->calculator_hint($hint, $refs);
        if (preg_match(self::CALC_TEXT_PATTERN, $hint)) {
            $result = $html->span($this->calculator_text($hint, $dbo, $dto, $dto->val_lst, $src_ids, $msg), styles::INPUT_HINT);
        }
        return $result;
    }

    /**
     * a text with its placeholders: {num:text} in the style of a number, {source:name} as the number
     * of the source and {result:phrase:decimals} as the number of the phrase for the page, without decimals if they are not named
     * and a share in percent
     *
     * @param string $text the text e.g. the description of an argument
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param value_list $lst the values and results of the page
     * @param array $src_ids the sources of the page in the order of their number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the text
     */
    function calculator_text(string $text, word|triple $dbo, data_object $dto, value_list $lst, array $src_ids, user_message $msg): string
    {
        $html = new html_base();
        return preg_replace_callback(self::CALC_TEXT_PATTERN, function (array $found) use ($html, $dbo, $dto, $lst, $src_ids, $msg) {
            $arg = html_entity_decode($found[2], ENT_QUOTES);
            $result = '';
            if ($found[1] == 'num') {
                $result = $html->span($found[2], styles::CALC_NUM);
            } elseif ($found[1] == 'source') {
                $names = array_map(fn($src) => $src->name(), array_values($src_ids));
                $pos = array_search($arg, $names);
                $result = $pos === false ? '' : $html->span('[' . ($pos + 1) . ']', styles::CALC_REF);
            } else {
                $sep = strrpos($arg, ':');
                $name = $sep === false ? $arg : substr($arg, 0, $sep);
                $decimals = $sep === false ? 0 : (int)substr($arg, $sep + 1);
                $val = $this->calculator_text_value($name, $dbo, $dto, $lst, $msg);
                // a share in percent as a field shows it e.g. -8 for the upside -0.08
                $result = $val == null ? '' : $this->calculator_fixed_number($this->field_shown((float)$val->number(), $val, $msg), $decimals);
            }
            return $result;
        }, $html->esc($text));
    }

    /**
     * @param float $num the number
     * @param int $decimals the decimals to show
     * @return string the number with the thousands separator
     */
    private function calculator_fixed_number(float $num, int $decimals): string
    {
        global $ui_sys;
        $thousand_sep = $ui_sys?->cfg?->thousand_sep() ?? shared_config::DEFAULT_THOUSAND_SEP;
        return number_format($num, $decimals, '.', $thousand_sep);
    }

    /**
     * the collapsed lead text and the arguments of both sides below the title of the page
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param user_message $msg to report a problem of the load
     * @param bool $with_more false without the collapsed lead text e.g. for a pdf that shows it as the lead text
     * @return string the html code of the lead text and the arguments
     */
    function calculator_arguments(calculator $calc, word|triple $dbo, data_object $dto, user_message $msg, bool $with_more = true): string
    {
        global $mtr;
        $html = new html_base();
        $src_ids = $this->calculator_source_ids($calc, $dbo, $dto, $msg);
        $more = $mtr->txt(msg_id::AND_MORE);
        $result = '';
        $more_text = $with_more ? $this->calculator_more($calc, $dbo, $dto, $msg) : '';
        if ($more_text != '') {
            $result .= $html->details($html->esc($more), $more_text);
        }
        $heads = explode('|', $calc->own_label($calc->group(triples::CALCULATOR_ARGUMENT)));
        $sides = '';
        foreach ([true, false] as $pos => $pro) {
            $items = [];
            foreach ($calc->arguments($pro) as $item) {
                $items[] = $html->block(html_base::LI, $html->bold($html->esc($calc->label($item))) . ' '
                    . $this->calculator_text($calc->item_phrase($item)?->get_description() ?? '', $dbo, $dto, $dto->val_lst, $src_ids, $msg));
            }
            $sides .= $this->calculator_argument_side(trim($heads[$pos] ?? ''), $items, $pro, $more);
        }
        return $result . ($calc->items(triples::CALCULATOR_ARGUMENT) == [] ? '' : $html->div($sides, styles::CALC_ARGUMENTS));
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param user_message $msg to report a problem of the load
     * @return string the html code of the collapsed lead text with its numbers and references, empty if the page has none
     */
    function calculator_more(calculator $calc, word|triple $dbo, data_object $dto, user_message $msg): string
    {
        $result = '';
        if ($calc->more() != '') {
            $src_ids = $this->calculator_source_ids($calc, $dbo, $dto, $msg);
            $result = new html_base()->p($this->calculator_text($calc->more(), $dbo, $dto, $dto->val_lst, $src_ids, $msg));
        }
        return $result;
    }

    /**
     * @param string $head the heading of the side
     * @param string[] $items the html code of each list item of the side
     * @param bool $pro true for the arguments in favour
     * @param string $more the summary of the collapsed arguments
     * @return string the side with its first argument and the others collapsed
     */
    private function calculator_argument_side(string $head, array $items, bool $pro, string $more): string
    {
        $html = new html_base();
        $list = fn(array $lis) => $html->block(html_base::UL, implode('', $lis), styles::CALC_ARGUMENT_LIST);
        $others = array_slice($items, 1);
        $body = $html->block(html_base::H2, $html->esc($head)) . $list(array_slice($items, 0, 1));
        if ($others != []) {
            $body .= $html->details($html->esc($more), $list($others));
        }
        return $html->block(html_base::SECTION, $body, styles::CALC_PANEL . ' ' . ($pro ? styles::CALC_PRO : styles::CALC_CONTRA));
    }

    /**
     * the verdict box: the state that the number of the first phrase has compared with the
     * threshold, the second phrase, with its texts, the note and the meter
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param value_list $lst the values and results of the page
     * @param user_message $msg to report a problem of the load
     * @return string the html code of the verdict or an empty string if a number is missing
     */
    function calculator_verdict(calculator $calc, word|triple $dbo, data_object $dto, value_list $lst, user_message $msg): string
    {
        $html = new html_base();
        $grp = $calc->group(triples::CALCULATOR_VERDICT);
        $states = $grp == null ? [] : $calc->sub_items($grp, verbs::HAS);
        $verdict = $this->calculator_verdict_state($calc, $dbo, $dto, $lst, $msg);
        $result = '';
        if ($verdict != null and count($states) >= 3) {
            [$num, $idx] = $verdict;
            $src_ids = $this->calculator_source_ids($calc, $dbo, $dto, $msg);
            $state = $states[$idx];
            $scale = $calc->property($grp, triples::CALCULATOR_SCALE);
            $down = $scale == null ? null : $this->field_property($scale, triples::FIELD_LIMIT_DOWN, $dto);
            $up = $scale == null ? null : $this->field_property($scale, triples::FIELD_LIMIT_UP, $dto);
            $body = $html->p($html->span($this->calculator_text($calc->label($state), $dbo, $dto, $lst, $src_ids, $msg), styles::CALC_HEADLINE))
                . $html->p($this->calculator_text($calc->hint($state), $dbo, $dto, $lst, $src_ids, $msg));
            if ($scale != null and $down !== null and $up !== null and $up > $down) {
                $left = max(1, min(99, ($num - $down) / ($up - $down) * 100));
                $parts = '';
                foreach (explode('|', $scale->get_description()) as $part) {
                    $parts .= $html->span($html->esc(trim($part)));
                }
                $body .= $html->div($html->div_at(styles::CALC_NEEDLE, round($left, 1)), styles::CALC_METER) . $html->div($parts, styles::CALC_SCALE);
            }
            $note = $calc->own_text($grp, triples::CALCULATOR_NOTE);
            if ($note != null) {
                $body .= $html->p($html->span($html->esc($note), styles::CALC_SUB));
            }
            $result = $html->div($body, styles::CALC_VERDICT . ' ' . self::CALC_VERDICT_STATES[$idx]);
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param value_list $lst the values and results of the page
     * @param user_message $msg to report a problem of the load
     * @return array|null the number that the verdict compares and the index of its state: 0 below the negative threshold,
     *                    1 above the threshold and 2 within, null if the page has no verdict or a number is missing
     */
    private function calculator_verdict_state(calculator $calc, word|triple $dbo, data_object $dto, value_list $lst, user_message $msg): ?array
    {
        $grp = $calc->group(triples::CALCULATOR_VERDICT);
        $phrases = $grp == null ? [] : $calc->sub_items($grp, verbs::WITH);
        $val = count($phrases) < 2 ? null : $this->calculator_hint_value($calc->item_phrase($phrases[0])?->name() ?? '', $dbo, $dto, $lst, $msg);
        $limit = count($phrases) < 2 ? null : $this->calculator_hint_value($calc->item_phrase($phrases[1])?->name() ?? '', $dbo, $dto, $lst, $msg);
        $result = null;
        if ($val != null and $limit != null) {
            $num = (float)$val->number();
            $thr = (float)$limit->number();
            $result = [$num, $num < -$thr ? 0 : ($num > $thr ? 1 : self::CALC_VERDICT_OPEN)];
        }
        return $result;
    }

    /**
     * the sensitivity table with its rows and columns; the numbers need a calculation of the page per cell,
     * so the page leaves the cells to a script, which fills them when the user opens the table
     *
     * @param calculator $calc the calculator reader of the page
     * @return string the html code of the table or an empty string if the page has none
     */
    function calculator_sensitivity(calculator $calc): string
    {
        return $this->sensitivity_table($calc, fn(phrase $row, phrase $col): string => '');
    }

    /**
     * the sensitivity table with the numbers of each cell, e.g. for the server page and a pdf, which have no script
     * that fills them:
     * per cell the page is calculated again with the number of the row and of the column in place of
     * the numbers of their input fields, like the script of the page does (calculator_json.js sensitivity)
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param value_list $lst the values and results of the page, which have their numbers again afterward
     * @param user_message $msg to report a problem of the calculation
     * @return string the html code of the table with its numbers or an empty string if the page has none
     */
    function calculator_sensitivity_filled(calculator $calc, word|triple $dbo, data_object $dto, value_list $lst, user_message $msg): string
    {
        $grp = $calc->group(triples::CALCULATOR_SENSITIVITY);
        $axes = $grp == null ? [] : $calc->sub_items($grp, verbs::HAS);
        $result = '';
        if (count($axes) >= 2) {
            $inputs = [];
            foreach (array_slice($axes, 0, 2) as $axis) {
                $inputs[] = $this->sensitivity_input($calc, $axis, $dbo, $dto, $msg);
            }
            // one calculation for all cells, so that its index of the operands and the follower and kind links of the
            // page are built once and not again per cell; it reads the numbers when it calculates, so each cell gets
            // the numbers of its row and column
            $frm_calc = $this->page_calc($dto);
            $result = $this->sensitivity_table($calc, function (phrase $row, phrase $col)
            use ($calc, $inputs, $dbo, $dto, $lst, $frm_calc, $msg): string {
                $changes = $this->html_step(self::STEP_SENSITIVITY_CHANGES,
                    fn() => $this->sensitivity_changes($calc, $inputs, [$row, $col], $lst, $msg));
                return $this->sensitivity_cell($calc, $changes, $dbo, $dto, $lst, $msg, $frm_calc);
            });
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase $axis the row or the column item of the sensitivity table e.g. the construction cost
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param user_message $msg to report a problem of the load
     * @return sandbox_value|null the value of the input field that the axis changes, null if the page has none
     */
    private function sensitivity_input(calculator $calc, phrase $axis, word|triple $dbo, data_object $dto, user_message $msg): ?sandbox_value
    {
        $phr = $calc->item_phrase($axis);
        return $phr == null ? null : $this->calculator_value($phr, $dbo, $dto, $msg);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param array $inputs the values of the input fields of the row and of the column, null if a field is missing
     * @param phrase[] $levels the row and the column item of the cell
     * @param value_list $lst the values and results of the page with the numbers of the levels
     * @param user_message $msg to report a problem of the load
     * @return array per input field the value and the number that the cell uses for it, empty if a number is missing
     */
    private function sensitivity_changes(calculator $calc, array $inputs, array $levels, value_list $lst, user_message $msg): array
    {
        $grp = $calc->group(triples::CALCULATOR_SENSITIVITY);
        $result = [];
        foreach ($inputs as $pos => $input) {
            $level = $this->calculator_result([$grp, $calc->item_phrase($levels[$pos])], $lst, $msg);
            if ($input != null and $level != null) {
                $result[] = [$input, $level->number()];
            }
        }
        return count($result) == count($inputs) ? $result : [];
    }

    /**
     * the numbers of one cell of the sensitivity table: the page is calculated with the numbers of the levels
     * in place of the numbers of the input fields, then each number is set back
     *
     * @param calculator $calc the calculator reader of the page
     * @param array $changes per input field the value and the number of the cell, empty for an empty cell
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param value_list $lst the values and results of the page
     * @param user_message $msg to report a problem of the calculation
     * @param formula_calc $frm_calc the calculation of the page, the same for each cell of the table
     * @return string the html code of the content of the cell, coloured by the verdict that the numbers have
     */
    private function sensitivity_cell(
        calculator   $calc,
        array        $changes,
        word|triple  $dbo,
        data_object  $dto,
        value_list   $lst,
        user_message $msg,
        formula_calc $frm_calc
    ): string
    {
        $html = new html_base();
        $result = '';
        if ($changes != []) {
            $show = function () use ($calc, $dbo, $dto, $lst, $html, $msg): string {
                $text = $this->html_step(self::STEP_SENSITIVITY_TEXT,
                    fn() => $this->sensitivity_text($calc, $dbo, $lst, $msg));
                $state = $this->html_step(self::STEP_SENSITIVITY_VERDICT,
                    fn() => $this->calculator_verdict_state($calc, $dbo, $dto, $lst, $msg));
                return $html->span($html->esc($text), $this->verdict_style($state));
            };
            $result = $this->calculated_with($changes, $lst, $dto, $show, $msg, $frm_calc);
        }
        return $result;
    }

    /**
     * the page calculated with other numbers of its fields, e.g. of a cell of the sensitivity table or of a preset:
     * the results are calculated again with the numbers, shown, and then each number is set back
     *
     * @param array $changes per field the value and the number that the calculation uses for it
     * @param value_list $lst the values and results of the page, which have their numbers again afterward
     * @param data_object $dto the request cache of the page with the formulas
     * @param Closure $show gives the html code while the values and results have the calculated numbers
     * @param user_message $msg to report a problem of the calculation
     * @param formula_calc|null $frm_calc the calculation of the page if it is used again e.g. for each cell of a
     *                                    table, null to create it for this calculation only
     * @return string the html code that $show gives
     */
    private function calculated_with(
        array         $changes,
        value_list    $lst,
        data_object   $dto,
        Closure       $show,
        user_message  $msg,
        ?formula_calc $frm_calc = null
    ): string
    {
        $before = $this->numbers_before($lst, $changes);
        $this->set_numbers($changes);
        $this->html_step(self::STEP_RECALCULATE, fn() => $this->recalculate($lst, $dto, $msg, $frm_calc));
        $result = $show();
        $this->set_numbers($before);
        return $result;
    }

    /**
     * @param value_list $lst the values and results of the page
     * @param array $changes per input field the value and the number of the cell
     * @return array each value of the page and of the changes with its number now, to set it back after a calculation
     */
    private function numbers_before(value_list $lst, array $changes): array
    {
        $result = [];
        foreach ($lst->lst() as $val) {
            $result[] = [$val, $val->number];
        }
        foreach ($changes as [$input]) {
            $result[] = [$input, $input->number];
        }
        return $result;
    }

    /**
     * @param array $numbers per value the number that it gets
     */
    private function set_numbers(array $numbers): void
    {
        foreach ($numbers as [$val, $num]) {
            $val->number = $num;
        }
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param value_list $lst the values and results of the page calculated with the numbers of the cell
     * @param user_message $msg to report a problem of the load
     * @return string the results that the cell shows, the first without decimals and the others as a change e.g. "114 (-0.01)"
     */
    private function sensitivity_text(calculator $calc, word|triple $dbo, value_list $lst, user_message $msg): string
    {
        $grp = $calc->group(triples::CALCULATOR_SENSITIVITY);
        $cell_grp = $calc->property($grp, triples::CALCULATOR_CELL);
        $items = $cell_grp == null ? [] : $calc->sub_items($cell_grp, verbs::HAS);
        $fmt = new number_format();
        $fmt->decimals = 0;
        $result = '';
        foreach ($items as $pos => $item) {
            $res = $this->calculator_result([$dbo->phrase(), $calc->item_phrase($item)], $lst, $msg);
            $result .= $pos == 0 ? $fmt->text($res?->number() ?? 0) : $this->sensitivity_change($res, $msg);
        }
        return $result;
    }

    /**
     * @param sandbox_value|null $res the result of the change, null if the page has none
     * @param user_message $msg to report a problem of the phrase types
     * @return string the change in brackets with its sign, a share in whole percent e.g. " (-18 %)", else e.g. " (+0.25)"
     */
    function sensitivity_change(?sandbox_value $res, user_message $msg): string
    {
        $fmt = new number_format();
        $fmt->decimals = self::SENSITIVITY_CHANGE_DECIMALS;
        $num = $res?->number() ?? 0;
        $unit = '';
        if ($this->shows_percent($res, $msg)) {
            $fmt->decimals = self::SENSITIVITY_PERCENT_DECIMALS;
            $num = $num * 100;
            $unit = sandbox_value::UNIT_SEPARATOR . sandbox_value::UNIT_PERCENT;
        }
        // the sign of the shown number, so that a change that rounds to zero is " (0 %)" and not " (+0 %)"
        $sign = round($num, $fmt->decimals) > 0 ? self::SENSITIVITY_PLUS : '';
        return self::SENSITIVITY_CHANGE_START . $sign . $fmt->text($num) . $unit . self::SENSITIVITY_CHANGE_END;
    }

    /**
     * @param array|null $state the number and the state index of the verdict (see calculator_verdict_state)
     * @return string the style of a number by the verdict: positive below, negative above and none within the threshold
     */
    private function verdict_style(?array $state): string
    {
        $idx = $state[1] ?? self::CALC_VERDICT_OPEN;
        return self::CALC_VERDICT_STYLES[$idx];
    }

    /**
     * calculate each result of the page again with the numbers of the page, as often as a result still
     * changes, so that a result that uses another result gets its new number too
     *
     * @param value_list $lst the values and results of the page
     * @param data_object $dto the request cache with the formulas of the page
     * @param user_message $msg to report a problem of the calculation
     * @param formula_calc|null $calc the calculation of the page if it is used again, null to create it
     */
    private function recalculate(value_list $lst, data_object $dto, user_message $msg, ?formula_calc $calc = null): void
    {
        $calc = $calc ?? $this->page_calc($dto);
        $frm_lst = $dto->formula_list();
        $changed = true;
        $pass = 0;
        $calculated = 0;
        while ($changed and $pass <= count($lst->lst())) {
            $changed = false;
            foreach ($lst->lst() as $res) {
                if ($res instanceof result) {
                    $num = $calc->result($res, $lst, $frm_lst);
                    $calculated++;
                    if ($num !== null and $num !== $res->number) {
                        $res->number = $num;
                        $changed = true;
                    }
                }
            }
            $pass++;
        }
        // the passes show whether a long chain of results e.g. per year or a result that never settles takes the time
        log_debug($calculated . ' results calculated in ' . $pass . ' passes of ' . $lst->count() . ' numbers',
            url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param Closure $cell gives the html code of the content of a cell from the item of its row and of its column
     * @return string the html code of the sensitivity table or an empty string if the page has none
     */
    private function sensitivity_table(calculator $calc, Closure $cell): string
    {
        $html = new html_base();
        $grp = $calc->group(triples::CALCULATOR_SENSITIVITY);
        $axes = $grp == null ? [] : $calc->sub_items($grp, verbs::HAS);
        $result = '';
        if (count($axes) >= 2) {
            $cols = $calc->sub_items($axes[1], verbs::HAS);
            $head = $html->block(html_base::TH, $html->esc($calc->label($axes[0])));
            foreach ($cols as $col) {
                $head .= $html->block(html_base::TH, $html->esc($calc->label($col)), styles::CALC_NUMBER);
            }
            $rows = '';
            foreach ($calc->sub_items($axes[0], verbs::HAS) as $row) {
                $cells = '';
                foreach ($cols as $col) {
                    $cells .= $html->block(html_base::TD, $cell($row, $col), styles::CALC_NUMBER);
                }
                $rows .= $this->calculator_row($html->esc($calc->label($row)), $cells, false);
            }
            $hint = $calc->own_hint($grp);
            $body = $this->calculator_table($head, $rows)
                . ($hint == '' ? '' : $html->p($html->span($html->esc($hint), styles::INPUT_HINT)));
            $result = $html->details($html->esc($calc->label($grp)), $html->div($body, styles::CALC_MORE),
                styles::CALC_SENSITIVITY);
        }
        return $result;
    }

    /**
     * the button to remove an instance of a repeated field at its place, without a function so far (docs/llm/pending.md)
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase $phr the phrase of the field e.g. child portfolio
     * @param phrase|null $instance the instance of the field e.g. first child portfolio, null for a field that is not repeated
     * @return string the html code of the button or an empty string if the field needs at least this instance
     */
    function calculator_remove_button(calculator $calc, phrase $phr, ?phrase $instance): string
    {
        global $mtr;
        $html = new html_base();
        $result = '';
        if ($instance != null and count($calc->kinds($phr)) > self::CALC_MIN_INSTANCES) {
            $title = $mtr->txt(msg_id::CALCULATOR_REMOVE) . ' ' . $calc->phrase_label($instance);
            $result = $html->button_icon($html->icon(self::CALC_REMOVE_ICON), $title, styles::CALC_BUTTON_REMOVE);
        }
        return $result;
    }

    /**
     * the section with the import buttons of the page at their place, without a function so far (docs/llm/pending.md)
     *
     * @param calculator $calc the calculator reader of the page
     * @return string the html code of the section or an empty string if the page has no such list
     */
    function calculator_imports(calculator $calc): string
    {
        $html = new html_base();
        $buttons = '';
        foreach ($calc->items(triples::CALCULATOR_FILE_IMPORT) as $item) {
            $buttons .= $this->calculator_icon_button($calc->label($item), icons::CALC_IMPORT, styles::CALC_BUTTON, '');
        }
        $summary = $calc->own_label($calc->group(triples::CALCULATOR_FILE_IMPORT));
        return $buttons == '' ? '' : $html->details($html->esc($summary), $html->div($buttons, styles::CALC_IMPORTS));
    }

    /**
     * the warnings of a calculator whose result of the page phrase is above zero e.g. the excess of the target shares
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values and the results
     * @param user_message $msg to report a problem of the load
     * @return string the html code of the warnings or an empty string if no warning applies
     */
    function calculator_warnings(calculator $calc, word|triple $dbo, data_object $dto, user_message $msg): string
    {
        $html = new html_base();
        $this->add_phrase_results($dto, $dbo->phrase(), $msg);
        $lst = $this->values_and_results($dto, $msg);
        $result = '';
        foreach ($calc->warnings() as [$phr, $text]) {
            $val = $this->calculator_result([$dbo->phrase(), $phr], $lst, $msg);
            if (round((float)$val?->number(), self::CALC_WARNING_DECIMALS) > 0) {
                $result .= $html->div($html->esc($text), styles::INPUT_WARNING);
            }
        }
        // also without an active warning, because the script shows a warning after an input change
        return $calc->warnings() == [] ? '' : $html->div($result, styles::INPUT_WARNINGS, self::CALC_WARNINGS_ID);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param value_list $lst the values and the results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return array per warning of the page the html id of its number and its text
     */
    private function calculator_warning_plan(calculator $calc, word|triple $dbo, value_list $lst, user_message $msg): array
    {
        $result = [];
        foreach ($calc->warnings() as [$phr, $text]) {
            $val = $this->calculator_result([$dbo->phrase(), $phr], $lst, $msg);
            if ($val != null) {
                $result[] = [self::CALC_CELL_NUMBER => $val->html_id(), self::CALC_WARNING_TEXT => $text];
            }
        }
        return $result;
    }

    /**
     * a number of a calculator that a user cannot change e.g. the target weight of the parent
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase $item the item of the field e.g. portfolio split input parent portfolio
     * @param phrase $phr the phrase of the item e.g. parent portfolio
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values
     * @param array $src_ids the sources of the page in the order of their number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the field
     */
    private function calculator_read_only(
        calculator   $calc,
        phrase       $item,
        phrase       $phr,
        word|triple  $dbo,
        data_object  $dto,
        array        $src_ids,
        user_message $msg
    ): string
    {
        $html = new html_base();
        // a number that the page calculates e.g. the target weight of the parent as what the children leave, before a
        // value of the phrase, which may belong to another context of the data e.g. the system cost of the BAK chain
        // on the NPP vote page
        $val = $this->calculator_read_only_result($phr, $dto, $msg);
        if ($val == null) {
            $val = $this->calculator_value($phr, $dbo, $dto, $msg);
        }
        $number = $val == null ? '' : $this->calculator_rough_text($val, $msg, 1);
        $text = $html->esc($calc->label($item));
        // the own tag of the item e.g. measured of the trailing EPS, which the page calculates from the reported EPS
        $tag = $calc->tag($item);
        if ($tag != '' and $val != null) {
            $text .= ' ' . $html->span($html->esc($tag), $this->read_only_tag_style($val));
        }
        return $html->div($html->label_no_for($text)
            . $html->div($html->esc($number), styles::INPUT_READ_ONLY)
            . $this->calculator_field_hint($calc->hint($item), $this->field_source_refs($phr, $val, $dto, $src_ids, $msg),
                $dbo, $dto, $src_ids, $msg), styles::INPUT_FIELD);
    }

    /**
     * @param value|result $val the number of the read only field
     * @return string the style of its own tag: measured or assumed by the source of a value, or of a tag for a result,
     *                whose own tag says how its operands have been found
     */
    function read_only_tag_style(value|result $val): string
    {
        $result = styles::INPUT_TAG;
        if ($val instanceof value) {
            $result = $val->has_external_source() ? styles::INPUT_TAG_MEASURED : styles::INPUT_TAG_ASSUMED;
        }
        return $result;
    }

    /**
     * @param phrase $phr the phrase of the read only field e.g. parent portfolio
     * @param data_object $dto the request cache with the results and the field triples
     * @param user_message $msg to report a problem of the phrase compare
     * @return result|null the one result of the page with the phrase and the field value phrases, null if there is
     *                     none or several, because a field shows one number and never picks one by the list order
     */
    private function calculator_read_only_result(phrase $phr, data_object $dto, user_message $msg): ?result
    {
        $found = [];
        $field_val_phr = $this->field_value_phrases($phr, $dto, $msg);
        foreach ($dto->res_lst->lst() as $res) {
            if ($res->has_phrase($phr, $msg) and $this->has_field_value_phrases($res, $field_val_phr, $msg)) {
                $found[] = $res;
            }
        }
        $result = null;
        if (count($found) == 1) {
            $result = $found[0];
        }
        return $result;
    }

    /**
     * a checkbox of a calculator: checked is the number 1 and unchecked the number 0, which the
     * hidden field in front of the checkbox sends, because a browser sends no unchecked checkbox
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase $item the item of the field e.g. portfolio split input mirror
     * @param phrase $phr the phrase of the item e.g. mirror
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values
     * @param string $form_name the refresh form that the input joins
     * @param array $url_arr the url parameters with the entered number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the field
     */
    private function calculator_checkbox(
        calculator   $calc,
        phrase       $item,
        phrase       $phr,
        word|triple  $dbo,
        data_object  $dto,
        string       $form_name,
        array        $url_arr,
        user_message $msg
    ): string
    {
        $html = new html_base();
        $name = url_var::NUMERIC_VALUE . $phr->id();
        $val = $this->calculator_value($phr, $dbo, $dto, $msg);
        $num = array_key_exists($name, $url_arr) ? (float)$url_arr[$name] : $val?->number();
        $label = $calc->label($item);
        $input = $html->form_hidden($name, '0', $form_name) . $html->input_checkbox($name, $num == 1, $form_name);
        $vars = $val == null ? '' : $this->calculator_save_vars((string)$phr->id(), $val, $label, '', $form_name);
        $text = $html->esc($label) . $this->calculator_hint($calc->hint($item));
        return $html->label_no_for($input . $html->span($text), styles::INPUT_CHECK) . $vars;
    }

    /**
     * a field per instance of a repeated input e.g. the target weight of each child and the button to add an instance
     * the button has no function yet, because a new instance needs its own phrase
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase $item the item of the field e.g. portfolio split input child portfolio
     * @param phrase $phr the phrase of the item e.g. child portfolio
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values
     * @param string $form_name the refresh form that the inputs join
     * @param array $url_arr the url parameters with the entered numbers
     * @param array $src_ids the sources of the page in the order of their number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the fields and the button
     */
    private function calculator_repeat(
        calculator   $calc,
        phrase       $item,
        phrase       $phr,
        word|triple  $dbo,
        data_object  $dto,
        string       $form_name,
        array        $url_arr,
        array        $src_ids,
        user_message $msg
    ): string
    {
        $result = '';
        foreach ($calc->kinds($phr) as $instance) {
            $result .= $this->calculator_number($calc, $item, $phr, $dbo, $dto, $form_name, $url_arr, false, $src_ids, $msg, $instance);
        }
        $add = $calc->repeat_label($item);
        $result .= $this->calculator_icon_button($add, icons::CALC_ADD, styles::CALC_BUTTON_ADD, '');
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase $phr the phrase of a repeated field e.g. child portfolio
     * @param phrase $instance an instance of the field e.g. first child portfolio
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values
     * @param user_message $msg to report a problem of the cache
     * @return sandbox_value|null the value of the instance and the phrase that the repeated phrase has e.g. target share
     */
    private function calculator_repeat_value(
        calculator   $calc,
        phrase       $phr,
        phrase       $instance,
        word|triple  $dbo,
        data_object  $dto,
        user_message $msg
    ): ?sandbox_value
    {
        $has = $calc->sub_items($phr, verbs::HAS)[0] ?? null;
        $has_phr = $calc->item_phrase($has) ?? $phr;
        return $this->calculator_option_value($has_phr, $instance, $dbo, $dto, $msg);
    }

    /**
     * @param phrase $phr the phrase of the field e.g. battery production emission
     * @param sandbox_value|null $val the value that the field shows
     * @param data_object $dto the request cache with the values
     * @param array $src_ids the sources of the page in the order of their number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the numbers of the source of the field value, else of the values it is based on, e.g. "[5][6]"
     */
    private function field_source_refs(phrase $phr, ?sandbox_value $val, data_object $dto, array $src_ids, user_message $msg): string
    {
        $refs = [$this->source_ref($val, $src_ids)];
        foreach ($this->calculator_field_basis($phr, $val, $dto, $msg) as $basis) {
            $refs[] = $this->source_ref($basis, $src_ids);
        }
        return implode('', array_unique($refs));
    }

    /**
     * @param phrase $phr the phrase of the field
     * @param sandbox_value|null $val the value or the result that the field shows
     * @param data_object $dto the request cache with the values, the results and the formulas
     * @param user_message $msg to report a problem of the phrase types
     * @return array the numbers whose sources the field names: the operands of a result, because a result has no
     *               source of its own, else the measured values that an assumed value is based on
     */
    private function calculator_field_basis(phrase $phr, ?sandbox_value $val, data_object $dto, user_message $msg): array
    {
        if ($val instanceof result) {
            $calc = $this->page_calc($dto);
            $result = $calc->operands($val, $this->values_and_results($dto, $msg), $dto->formula_list());
        } else {
            $result = $this->calculator_basis_values($phr, $val, $dto, $msg);
        }
        return $result;
    }

    /**
     * the measured values that an assumed field value is based on e.g. the literature values of a
     * battery production emission: the values of the field phrase with the same unit and a source,
     * but no property of the field; a measured field value names its own source and has none;
     * ordered by their phrase names, which the calculator script has as well (calculator_json.js basisEntries)
     *
     * @param phrase $phr the phrase of the field e.g. battery production emission
     * @param sandbox_value|null $val the value that the field shows
     * @param data_object $dto the request cache with the values
     * @param user_message $msg to report a problem of the phrase types
     * @return array the values with a source that the field value is based on
     */
    private function calculator_basis_values(phrase $phr, ?sandbox_value $val, data_object $dto, user_message $msg): array
    {
        $result = [];
        if ($val instanceof value and !$val->has_external_source()) {
            $unit = $val->unit_key($msg);
            foreach ($dto->val_lst->lst() as $other) {
                if ($this->is_basis_value($other, $phr, $unit, $msg)) {
                    $result[$other->name_key()] = $other;
                }
            }
        }
        ksort($result, SORT_STRING);
        return array_values($result);
    }

    /**
     * @param sandbox_value $val a value of the request cache
     * @param phrase $phr the phrase of the field
     * @param string $unit the unit key of the field value (sandbox_value::unit_key)
     * @param user_message $msg to report a problem of the phrase types
     * @return bool true if the value has a source, the field phrase and the unit, but no property of the field
     */
    private function is_basis_value(sandbox_value $val, phrase $phr, string $unit, user_message $msg): bool
    {
        $is_measured = ($val instanceof value and $val->has_external_source());
        $no_property = array_intersect($val->phr_lst()->names(), self::CALC_FIELD_PROPERTIES) == [];
        return $is_measured and $no_property and $val->has_phrase($phr, $msg) and $val->unit_key($msg) == $unit;
    }

    /**
     * the hidden vars that the save of a calculator page needs for one number field: the group id of
     * the value that the field shows and the number of the value, so that the save writes only a
     * changed number (see frontend::calculator_changes), and the label and the unit of the field,
     * so that the save names what it has saved (see frontend::calculator_saved_text);
     * a field without them e.g. a selector is never saved
     *
     * @param string $field the url key of the field behind the number var e.g. "-2757" for "n-2757"
     * @param sandbox_value $val the value that the field shows
     * @param string $label the label of the field e.g. "System size"
     * @param string $unit the unit of the field e.g. "kWp" or an empty string for a number without unit
     * @param string $form_name the save form that the field joins
     * @return string the html code of the hidden vars
     */
    private function calculator_save_vars(
        string        $field,
        sandbox_value $val,
        string        $label,
        string        $unit,
        string        $form_name
    ): string
    {
        $html = new html_base();
        $result = '';
        foreach ($this->calculator_save_map($field, $val, $label, $unit) as $var => $var_val) {
            $result .= $html->form_hidden($var, $var_val, $form_name);
        }
        return $result;
    }

    /**
     * @param string $field the url key of the field behind the number var e.g. "-2757" for "n-2757"
     * @param sandbox_value $val the value that the field shows
     * @param string $label the label of the field e.g. "System size"
     * @param string $unit the unit of the field e.g. "kWp" or an empty string for a number without unit
     * @return array the save vars of the field by their url var (see calculator_save_vars), the
     *               group id as text, because it can be beyond the safe integer of javascript
     */
    private function calculator_save_map(string $field, sandbox_value $val, string $label, string $unit): array
    {
        $html = new html_base();
        $result = [url_var::GROUP . $field => (string)$val->id()];
        if ($val->number() !== null) {
            // the number that the field has shown, so that the save sees only what the user has changed
            $shown = $unit == sandbox_value::UNIT_PERCENT ? $val->number() * 100 : $val->number();
            $result[url_var::PRE . url_var::NUMERIC_VALUE . $field] = $html->number_value($shown);
        }
        $result[url_var::NAME . $field] = $label;
        if ($unit != '') {
            $result[url_var::PHRASE . $field] = $unit;
        }
        return $result;
    }

    /**
     * @param sandbox_value $val the value that a field shows
     * @param user_message $msg to report a problem of the phrase types
     * @return int|null the minimum decimals of the number in the field: the percent decimals of the
     *                  user for a share e.g. 0.90, null for another number, which is shown as it is
     */
    function field_decimals(sandbox_value $val, user_message $msg): ?int
    {
        global $ui_sys;
        $result = null;
        if ($val->is_percent($msg)) {
            $result = $ui_sys?->cfg?->percent_decimals() ?? shared_config::DEFAULT_PERCENT_DECIMALS;
        }
        return $result;
    }

    /**
     * @param float|null $num a number of the field e.g. its value or a limit
     * @param sandbox_value|null $val the value that the field shows
     * @param user_message $msg to report a problem of the phrase types
     * @return float|null the number as the field shows it: a share in percent e.g. 35 for the stored ratio 0.35, else the number itself
     */
    function field_shown(?float $num, ?sandbox_value $val, user_message $msg): ?float
    {
        $result = $num;
        if ($num !== null and $this->shows_percent($val, $msg)) {
            $result = $num * 100;
        }
        return $result;
    }

    /**
     * @param sandbox_value|null $val the value that a number field shows
     * @param user_message $msg to report a problem of the phrase types
     * @return bool true if the field shows the number in percent, but not for a ratio unit e.g. share (ratio), whose number is never shown times 100
     */
    private function shows_percent(?sandbox_value $val, user_message $msg): bool
    {
        $result = false;
        if ($val != null and $val->is_percent($msg)) {
            $ratio_units = array_filter($val->phr_lst()->lst(), fn($phr) => $phr->is_ratio_unit($msg));
            $result = $ratio_units == [];
        }
        return $result;
    }

    /**
     * @param sandbox_value $val the value that a number field shows
     * @param user_message $msg to report a problem of the phrase types
     * @return string the unit behind the field: % for a share, which the field shows in percent, else the unit of the value
     */
    function field_unit(sandbox_value $val, user_message $msg): string
    {
        return $this->shows_percent($val, $msg) ? sandbox_value::UNIT_PERCENT : $this->unit_name($val, $msg);
    }

    /**
     * the unit that a number field shows, which can differ from the unit that it saves (field_unit), because the save
     * reads % as the sign that the entered number is a share in percent
     *
     * @param sandbox_value $val the value that a number field shows
     * @param user_message $msg to report a problem of the phrase types
     * @return string the symbol of the percent phrase of a share e.g. "%/a" for percent per year, else the unit of the field
     */
    function field_unit_text(sandbox_value $val, user_message $msg): string
    {
        $result = $this->field_unit($val, $msg);
        if ($this->shows_percent($val, $msg) and $val->percent_symbol($msg) != '') {
            $result = $val->percent_symbol($msg);
        }
        return $result;
    }

    /**
     * a phrase selector of a calculator: the options of the field phrase (calculator::options)
     * with the number of each option as the value e.g. 0.85 for east-west, so the entered number
     * is the input of the calculation, and the option that the page phrase uses is selected; the
     * hint names no source, because an option is chosen and not measured on the page
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase $item the item of the field e.g. PV installation input yield factor
     * @param phrase $phr the field phrase e.g. yield factor
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values of the options
     * @param string $form_name the refresh form that the selector joins
     * @param array $url_arr the url parameters with the selected number
     * @param array $src_ids the sources of the page in the order of their number
     * @param user_message $msg to report a problem of the cache
     * @return string the html code of the field
     */
    private function calculator_selector(
        calculator   $calc,
        phrase       $item,
        phrase       $phr,
        word|triple  $dbo,
        data_object  $dto,
        string       $form_name,
        array        $url_arr,
        array        $src_ids,
        user_message $msg
    ): string
    {
        $html = new html_base();
        $opts = $calc->options($phr);
        $used = $calc->used(array_column($opts, 0));
        $own_value = $calc->options_are_kinds($phr);
        $sel = new html_selector();
        $sel->name = url_var::NUMERIC_VALUE . $phr->id();
        $sel->form = $form_name;
        $sel->with_label = false;
        // the field gives the selector its layout like the row of a number field
        $sel->with_group = false;
        $sel->lst = [];
        foreach ($opts as [$opt, $opt_label]) {
            $val = $this->calculator_option_value($phr, $opt, $dbo, $dto, $msg, $own_value);
            // an option without a number selects only the phrase e.g. the walk order bank statement
            $key = self::CALC_OPTION_PHRASE . $opt->id();
            $opt_text = $opt_label;
            if ($val?->number() !== null) {
                $key = $html->number_value($val->number(), $this->field_decimals($val, $msg));
                $opt_text = $this->calculator_option_text($opt_label, $val, $src_ids, $msg);
            }
            $sel->lst[$key] = $opt_text;
            if ($used?->id() == $opt->id()) {
                $sel->selected = $key;
            }
        }
        $sel->selected = $url_arr[$sel->name] ?? $sel->selected;
        // the label points to the id that the selector builds from its name and its label message
        $dom_id = $sel->name . '_' . strtolower($sel->label_id->name);
        // a selector names no source by itself, because an option is chosen and not measured on the page
        $hint_html = $this->calculator_field_hint($calc->hint($item), '', $dbo, $dto, $src_ids, $msg);
        return $html->div($html->label($html->esc($calc->label($item)), $dom_id) . $sel->display() . $hint_html,
            styles::INPUT_FIELD);
    }

    /**
     * @param phrase $phr the field phrase e.g. yield factor
     * @param phrase $opt an option of the field e.g. south
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values of the options
     * @param user_message $msg to report a problem of the cache
     * @param bool $own_value true to fall back to the value of the option itself, which only an option that is a field
     *                        phrase has (calculator::options_are_kinds), false e.g. for JPY of the portfolio currency,
     *                        whose own value e.g. the cash in JPY is no number of the option
     * @return sandbox_value|null the value of the field phrase for the option e.g. (yield factor,
     *                            south) = 1.00, else the value of the option itself e.g. (residual mix) = 523
     */
    private function calculator_option_value(
        phrase       $phr,
        phrase       $opt,
        word|triple  $dbo,
        data_object  $dto,
        user_message $msg,
        bool         $own_value = true
    ): ?sandbox_value
    {
        $names = [$phr->name(), $opt->name()];
        $matches = array_values(array_filter($dto->val_lst->lst(), fn($val) => $val->match_all($names)));
        // in the preferred order of numbers, because the backend returns the values in any order
        $result = sandbox_value::sorted($matches, $msg)[0] ?? null;
        // several numbers of the option phrase are numbers of other phrases e.g. the lot value per holding, so none is the number of the option
        if ($result == null and $own_value) {
            $result = $this->calculator_value($opt, $dbo, $dto, $msg, true);
        }
        return $result;
    }

    /**
     * @param string $label the label of the option
     * @param sandbox_value $val the value of the option
     * @param array $src_ids the sources of the page in the order of their number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the label; for a number with a unit also the number and its source, so that the user sees what is
     *                selected e.g. European residual mix — 523 g/kWh [3], but not for a plain factor or a count
     */
    function calculator_option_text(string $label, sandbox_value $val, array $src_ids, user_message $msg): string
    {
        $result = $label;
        if ($this->unit_phrase($val, $msg) != null) {
            $num_txt = $this->calculator_rough_text($val, $msg);
            $result = trim($label . self::CALC_OPTION_SEP . $num_txt . ' ' . $this->source_ref($val, $src_ids));
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase $phr a selector field e.g. replacement mix
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values of the options
     * @param user_message $msg to report a problem of the phrase types
     * @return array the values of the options that name their source (calculator_option_text)
     */
    private function calculator_option_values(calculator $calc, phrase $phr, word|triple $dbo, data_object $dto, user_message $msg): array
    {
        $result = [];
        $own_value = $calc->options_are_kinds($phr);
        foreach (array_column($calc->options($phr), 0) as $opt) {
            $val = $this->calculator_option_value($phr, $opt, $dbo, $dto, $msg, $own_value);
            if ($val != null and $this->unit_phrase($val, $msg) != null) {
                $result[] = $val;
            }
        }
        return $result;
    }

    /**
     * the sources of a calculator page in the order of their first use on the page: the values
     * of the number fields of the inputs, the options of a selector with a unit and the listed
     * assumptions in their order, then the other values that the results of the page use
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the field triples, the values and the sources
     * @param user_message $msg to report a problem of the load
     * @return array the sources by id in the order of their number
     */
    function calculator_source_ids(
        calculator   $calc,
        word|triple  $dbo,
        data_object  $dto,
        user_message $msg
    ): array
    {
        $this->add_field_definitions($dto, $msg);
        $vals = [];
        foreach ([...$calc->items(triples::CALCULATOR_INPUT), ...$calc->items(triples::CALCULATOR_ASSUMPTION)] as $item) {
            $phr = $calc->item_phrase($item);
            if ($phr != null) {
                $this->add_field_links($phr, $dto, $msg);
                $this->add_field_values($phr, $dto, $msg);
                if ($this->field_type($phr, $dto, $msg) != triples::FIELD_PHRASE_SELECTOR_TYPE) {
                    $val = $this->calculator_value($phr, $dbo, $dto, $msg);
                    $unit_vals = $this->calculator_unit_values($phr, $dbo, $dto, $msg);
                    $vals = [...$vals, $val, ...$unit_vals, ...$this->calculator_basis_values($phr, $val, $dto, $msg)];
                } else {
                    $vals = [...$vals, ...$this->calculator_option_values($calc, $phr, $dbo, $dto, $msg)];
                }
            }
        }
        $vals = [...array_filter($vals), ...array_values($this->page_operands($dbo, $dto, $msg))];
        $this->add_sources($vals, $dto, $msg);
        $result = [];
        foreach ($calc->text_sources() as $name) {
            foreach ($dto->src_lst->lst() as $src) {
                if ($src->name() == $name) {
                    $result[$src->id()] = $src;
                }
            }
        }
        foreach ($vals as $val) {
            // "my estimates" is no source of the page, because then the user is the source
            $id = ($val instanceof value and $val->has_external_source()) ? $val->src->id() : 0;
            if ($id != 0 and ($val->src->name() ?? '') != '' and !array_key_exists($id, $result)) {
                $result[$id] = $val->src;
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value|null $val the value shown by a field
     * @param array $src_ids the sources of the page in the order of their number
     * @return string the number of the source of the value e.g. [1] or an empty string if it has none
     */
    private function source_ref(?sandbox_value $val, array $src_ids): string
    {
        $id = ($val instanceof value and $val->has_external_source()) ? $val->src->id() : 0;
        $pos = array_search($id, array_keys($src_ids));
        return ($id == 0 or $pos === false) ? '' : '[' . ($pos + 1) . ']';
    }

    /**
     * the value that a calculator field shows: a value of the item phrase with the field value
     * phrases, the one that a result of the page uses first, so that a changed field changes the
     * results, then the one with the page phrase, then the one with a phrase that the page triple
     * is built from e.g. PV installation of example PV installation, so that the value of another
     * use case with the same field phrase e.g. the lifetime of a new NPP is not shown, else the one
     * with the fewest context phrases, so the general value of a use case wins over the value of a
     * place e.g. PV yield of Switzerland over the PV yield of a municipality, and else the one with
     * the fewest phrases, but never a property of the field e.g. its step or the confidence of a value
     *
     * @param phrase $phr the phrase of the field e.g. PV capacity
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values
     * @param user_message $msg to report a problem of the cache
     * @param bool $only_one true for no value if the values that rank the same have different numbers (calculator_json.js onlyOne)
     * @return sandbox_value|null the value or null if the cache has none
     */
    private function calculator_value(phrase $phr, word|triple $dbo, data_object $dto, user_message $msg, bool $only_one = false): ?sandbox_value
    {
        $best_vals = $this->calculator_best_values($phr, $dbo, $dto, $msg);
        $result = $best_vals[0] ?? null;
        if ($only_one and $best_vals != [] and !$this->is_one_number($best_vals)) {
            $result = null;
        }
        return $result;
    }

    /**
     * the values of a field phrase that differ only by their unit e.g. the six exchange rates, so that each gets an
     * input of its own in the box of the field (calculator_unit_box, calculator_json.js unitEntries)
     *
     * @param phrase $phr the phrase of the field e.g. exchange rate
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values
     * @param user_message $msg to report a problem of the cache
     * @return sandbox_value[] the values that rank the same in the preferred order, none for a single value, for values
     *                         that differ also by another phrase and for a phrase selector
     */
    private function calculator_unit_values(phrase $phr, word|triple $dbo, data_object $dto, user_message $msg): array
    {
        $result = [];
        // a selector shows its options in one field; checked here, because the field plan asks for every item
        if ($this->field_type($phr, $dto, $msg) != triples::FIELD_PHRASE_SELECTOR_TYPE) {
            $best_vals = $this->calculator_best_values($phr, $dbo, $dto, $msg);
            if (count($best_vals) > 1 and $this->differ_only_by_unit($best_vals, $msg)) {
                $result = $best_vals;
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value[] $vals the values of a field phrase that rank the same
     * @param user_message $msg to report a problem of the phrase types
     * @return bool true if the values have the same phrases apart from their unit, so that the unit tells them apart
     */
    private function differ_only_by_unit(array $vals, user_message $msg): bool
    {
        $keys = [];
        foreach ($vals as $val) {
            $names = $this->names_without_unit($val, $msg);
            sort($names, SORT_STRING);
            // json and not imploded, because a phrase name may contain any separator
            $keys[json_encode($names)] = true;
        }
        return count($keys) == 1;
    }

    /**
     * the values of calculator_value that rank the same, in the preferred order
     *
     * @param phrase $phr the phrase of the field e.g. PV capacity
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values
     * @param user_message $msg to report a problem of the cache
     * @return sandbox_value[] the values of the best rank, none if the cache has no value of the field
     */
    private function calculator_best_values(phrase $phr, word|triple $dbo, data_object $dto, user_message $msg): array
    {
        $properties = self::CALC_FIELD_PROPERTIES;
        $page_phr = $dbo->phrase();
        $page_parts = array_filter([$page_phr->get_from(), $page_phr->get_to()]);
        // before the loop, because the operands may add the values of the result context to the cache
        $operands = $this->page_operands($dbo, $dto, $msg);
        $field_val_phr = $this->field_value_phrases($phr, $dto, $msg);
        $best_vals = [];
        $best = null;
        foreach ($dto->val_lst->lst() as $val) {
            // the names only of a value of the field, because each field goes through all values of the page
            $names = $this->value_has_phrase($val, $phr, $msg) ? $val->phr_lst()->names() : [];
            if ($names != [] and array_intersect($names, $properties) == []
                and $this->has_field_value_phrases($val, $field_val_phr, $msg)) {
                $page_rank = 2;
                if ($this->value_has_phrase($val, $page_phr, $msg)) {
                    $page_rank = 0;
                } elseif (array_filter($page_parts, fn($part) => $this->value_has_phrase($val, $part, $msg)) != []) {
                    $page_rank = 1;
                }
                $operand_rank = 1;
                if (in_array($val, $operands, true)) {
                    $operand_rank = 0;
                }
                $rank = [$operand_rank, $page_rank, $this->context_count($phr, $val, $msg), count($names)];
                if ($best == null or $rank < $best) {
                    $best_vals = [$val];
                    $best = $rank;
                } elseif ($rank == $best) {
                    $best_vals[] = $val;
                }
            }
        }
        // values that rank the same are picked by the preferred order of numbers and not by the
        // order of the list, which the backend returns in any order (docs/llm/frontend.md)
        return sandbox_value::sorted($best_vals, $msg);
    }

    /**
     * the values and results that the results of the page use (operand_values), found once per
     * page phrase and request cache, because every field, option, source and row of a calculator
     * page asks for them; another request cache e.g. of another test finds them again
     *
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page with the values, the results and the formulas
     * @param user_message $msg to report a problem of the load
     * @return array the values and results that the results of the page use, each once
     */
    private function page_operands(word|triple $dbo, data_object $dto, user_message $msg): array
    {
        $key = $dbo->phrase()->id();
        if (!$this->has_operands_of($key, $dto)) {
            $this->operands_by_page[$key] = [$dto, $this->operand_values($dbo, $msg, $dto)];
        }
        return $this->operands_by_page[$key][1];
    }

    /**
     * @param int $phr_id the id of the page phrase
     * @param data_object $dto the request cache of the page
     * @return bool true if the operands of this page are already found with this request cache
     */
    private function has_operands_of(int $phr_id, data_object $dto): bool
    {
        $result = false;
        if (array_key_exists($phr_id, $this->operands_by_page)) {
            // the same object and not another request cache of the same page
            $result = $this->operands_by_page[$phr_id][0] === $dto;
        }
        return $result;
    }

    /**
     * @param phrase $phr the phrase of the field e.g. PV yield
     * @param sandbox_value $val a value of the field phrase
     * @param user_message $msg to report a problem of the phrase types
     * @return int the number of phrases of the value that narrow its context e.g. a municipality,
     *             so not the field phrase and no unit, percent, scaling or time phrase
     */
    private function context_count(phrase $phr, sandbox_value $val, user_message $msg): int
    {
        $result = 0;
        foreach ($val->phr_lst()->lst() as $val_phr) {
            if ($val_phr->id() != $phr->id() and !$val_phr->is_measure($msg) and !$val_phr->is_percent($msg)
                and !$val_phr->is_scaling($msg) and !$val_phr->is_time($msg)) {
                $result++;
            }
        }
        return $result;
    }

    /**
     * @param string $hint the hint of a calculator field
     * @param string $ref the number of the source of the shown value e.g. [1]
     * @return string the html code of the hint below the field or an empty string if there is none
     */
    function calculator_hint(string $hint, string $ref = ''): string
    {
        $html = new html_base();
        $txt = $html->esc($hint);
        $ref_txt = $ref == '' ? '' : ' ' . $ref;
        $mark = ' ' . self::CALC_HINT_SOURCE;
        if (str_contains($txt, $mark)) {
            $txt = str_replace($mark, $ref_txt, $txt);
        } else {
            $txt .= $ref_txt;
        }
        $txt = trim($txt);
        return $txt == '' ? '' : $html->span($txt, styles::INPUT_HINT);
    }

    /**
     * @param string $hint the hint of a row, which may name phrases e.g. "{PV capacity} × factor {yield factor|number}"
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the phrases and the values
     * @param value_list $lst the values and results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the hint with the numbers or an empty string if a number is missing, because half a calculation is misleading
     */
    function calculator_hint_numbers(string $hint, word|triple $dbo, data_object $dto, value_list $lst, user_message $msg): string
    {
        $missing = false;
        $result = preg_replace_callback(self::CALC_HINT_NUMBER_PATTERN, function (array $found) use ($dbo, $dto, $lst, $msg, &$missing) {
            $val = $this->calculator_hint_value($found[1], $dbo, $dto, $lst, $msg);
            $missing = ($missing or $val == null);
            return $val == null ? '' : $this->calculator_hint_number($val, count($found) > 2, $msg);
        }, $hint);
        return $missing ? '' : $result;
    }

    /**
     * @param string $name the name of a phrase of the hint
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the phrases and the values
     * @param value_list $lst the values and results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return sandbox_value|null the value that a field of the phrase would show, else the result of the page, else null
     */
    private function calculator_hint_value(string $name, word|triple $dbo, data_object $dto, value_list $lst, user_message $msg): ?sandbox_value
    {
        $result = null;
        $phr = $dto->phr_lst->get_by_name($name, $msg);
        if ($phr != null) {
            $result = $this->calculator_value($phr, $dbo, $dto, $msg);
            if ($result == null) {
                $result = $this->calculator_result([$dbo->phrase(), $phr], $lst, $msg);
            }
        }
        return $result;
    }

    /**
     * the number of a result placeholder of a text: the result of the page first, because the placeholder names a
     * number that the page calculates, which a value of a study with the same phrase must not hide (calculator_json.js textHtml)
     *
     * @param string $name the name of the phrase of the placeholder e.g. capital cost
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the phrases and the values
     * @param value_list $lst the values and results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return sandbox_value|null the number of the page with the phrase, else the value that a field of the phrase would show, else null
     */
    private function calculator_text_value(string $name, word|triple $dbo, data_object $dto, value_list $lst, user_message $msg): ?sandbox_value
    {
        $result = null;
        $phr = $dto->phr_lst->get_by_name($name, $msg);
        if ($phr != null) {
            $result = $this->calculator_result([$dbo->phrase(), $phr], $lst, $msg);
            if ($result == null) {
                $result = $this->calculator_value($phr, $dbo, $dto, $msg);
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value $val the value or result of a phrase of a hint
     * @param bool $plain true for the number as a field shows it but with the thousands separator, false for the rough number with its unit
     * @param user_message $msg to report a problem of the phrase types
     * @return string the text of the number
     */
    private function calculator_hint_number(sandbox_value $val, bool $plain, user_message $msg): string
    {
        $result = $this->calculator_rough_text($val, $msg, 1);
        if ($plain) {
            global $ui_sys;
            $thousand_sep = $ui_sys?->cfg?->thousand_sep() ?? shared_config::DEFAULT_THOUSAND_SEP;
            $number = new html_base()->number_value($val->number(), $this->field_decimals($val, $msg));
            $result = preg_replace_callback('/^\d+/',
                fn(array $int) => preg_replace('/\B(?=(\d{3})+(?!\d))/', $thousand_sep, $int[0]), $number);
        }
        return $result;
    }

    /**
     * the main table of a calculation result (docs/llm/new_view_sample_pv_balance.md section
     * 3.2): one column per result column, one section row per row group and one row per item of
     * the group in their order, with the label, the hint or else the side results as sub text,
     * the key row style of a highlight and the sign of the numbers of a signed group; a cell is
     * the result or value with the page phrase, the row phrase, its filter phrase and the column phrase;
     * the row phrase of a selector is the option that the page phrase uses e.g. residual mix
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param value_list $lst the values and the results of the page (calculator_numbers)
     * @param data_object $dto the request cache with the values and the field triples of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the table or an empty string if the calculator has no columns and no rows
     */
    function calculation_table(calculator $calc, word|triple $dbo, value_list $lst, data_object $dto, user_message $msg): string
    {
        global $mtr;
        $html = new html_base();
        $result = '';
        $cols = $calc->columns($calc->items(triples::CALCULATOR_RESULT_COLUMN));
        $grps = $calc->items(triples::CALCULATOR_ROW_GROUP);
        if ($cols != [] or $grps != []) {
            $vals = $this->calculation_table_values($calc, $dbo, $cols, $grps, $lst, $msg);
            // one unit of all numbers is named by the first header instead of each cell
            $unit = $this->calculation_table_unit($vals, $msg);
            $with_unit = $unit == '';
            $head = $html->block(html_base::TH, $html->esc($with_unit ? $mtr->txt(msg_id::CALCULATOR_RESULT) : $unit));
            foreach ($cols as [$col_label, , , $col_colour]) {
                $head .= $html->block(html_base::TH, $html->esc($col_label), trim(styles::CALC_NUMBER . ' ' . $col_colour));
            }
            $fmts = $this->calculator_formats(array_merge(...array_values($vals)), $with_unit, $this->calculator_digits(words::DEFAULT), $msg);
            $rows = '';
            foreach ($grps as $g => $grp) {
                $sec = '<' . html_base::TD . ' colspan="' . (count($cols) + 1) . '">'
                    . $html->esc($calc->label($grp)) . '</' . html_base::TD . '>';
                $rows .= $html->block(html_base::TR, $sec, styles::CALC_SECTION);
                $grp_signed = $calc->has_flag($grp, triples::CALCULATOR_SIGNED);
                foreach ($calc->sub_items($grp, verbs::HAS) as $r => $row) {
                    $ctx = $this->calculation_row_context($calc, $dbo, $row);
                    // a flagged row shows the plus sign like a flagged column, a flagged group only the style of the sign
                    $plus = $calc->has_flag($row, triples::CALCULATOR_SIGNED);
                    $signed = ($grp_signed and !$plus);
                    $unit_form = $calc->unit_form($row, $grp);
                    $unit_link = $calc->has_unit_link($row, $grp);
                    [$cell_units, $row_units] = $this->row_unit_places($calc->unit_place($row, $grp), $vals[$g][$r],
                        $fmts, $with_unit, $calc->hint($row), $unit_form, $msg);
                    $cells = '';
                    foreach ($cols as $c => $col) {
                        // the cell item of the column e.g. vs. fair sets the plus sign, the decimals and the label behind the number
                        $cell = $calc->cell_item($row, $col[calculator::COLUMN_PHRASE]);
                        $cell_plus = $this->calculator_cell_plus($calc, $cell, $col);
                        $cells .= $this->calculator_cell($vals[$g][$r][$c], $fmts[$c] ?? [], $signed and !$cell_plus,
                            $cell_units[$c] ?? false, $msg, $this->calculator_cell_decimals($calc, $row, $cell, $col, $dto->val_lst),
                            $plus or $cell_plus, $calc->own_label($cell), '', $unit_form, $unit_link);
                    }
                    $first = $html->esc($calc->label($row, $grp) . $this->calculator_row_number($calc, $row, $dbo, $dto, $msg))
                        . $this->calculator_sub($calc, $row, $dbo, $dto, $lst, $msg)
                        . $this->row_units_html($row_units, $calc->hint($row), $unit_link);
                    $rows .= $this->calculator_row($first, $cells, $calc->has_flag($row, triples::CALCULATOR_HIGHLIGHT));
                }
            }
            // the number columns of the same width e.g. each beneficiary and the total
            $result = $this->calculator_table($head, $rows, styles::CALC_RESULT_TABLE);
        }
        return $result;
    }

    /**
     * @param string $hint the hint below the label of a row of the result table e.g. "trillion USD per year; ..."
     * @param array $cells per column the number of the cell of the row or null
     * @param array $fmts per column and unit name the format of the cells (calculator_formats)
     * @param user_message $msg to report a problem of the phrase types
     * @param string $form the form of the unit that the row sets e.g. triples::CALCULATOR_UNIT_SHORT, '' for the default
     * @return bool true if the hint names the unit of every number of the row, so its cells show the numbers without it
     */
    function hint_names_units(string $hint, array $cells, array $fmts, user_message $msg, string $form = ''): bool
    {
        $units = $this->row_cell_units($cells, $fmts, $form, $msg);
        return ($units != [] and array_all($units, fn(string $unit) => $this->hint_names_unit($hint, $unit)));
    }

    /**
     * @param string $hint the hint below the label of a row of the result table e.g. "trillion USD per year; ..."
     * @param string $unit the unit of a number of the row e.g. "trillion USD"
     * @return bool true if the hint names the unit as a term of its own: not only behind one of its numbers
     *              e.g. "{...} CHF x ...", within a placeholder or as part of a longer unit e.g. "kWh/kWp"
     */
    private function hint_names_unit(string $hint, string $unit): bool
    {
        $quoted = preg_quote($unit, '/');
        $text = preg_replace(sprintf(self::CALC_HINT_OPERAND_PATTERN, $quoted), '', $hint) ?? $hint;
        return preg_match(sprintf(self::CALC_HINT_UNIT_PATTERN, $quoted), $text) === 1;
    }

    /**
     * which cells of a row of the result table show the unit of their number, by the place that the row sets
     *
     * @param string $place the place of the unit that the row sets e.g. triples::CALCULATOR_UNIT_IN_FIRST_CELL, '' for the
     *                      default: the first header names a unit of the whole table, the hint a unit of the row, else each cell
     * @param array $cells per column the number of the cell of the row or null
     * @param array $fmts per column and unit name the format of the cells (calculator_formats)
     * @param bool $with_unit false if the first header names the one unit of the table
     * @param string $hint the hint below the label of the row
     * @param string $form the form of the unit that the row sets, '' for the default
     * @param user_message $msg to report a problem of the phrase types
     * @return array per column true if the cell shows the unit, and the units that the row shows below its label
     */
    function row_unit_places(
        string       $place,
        array        $cells,
        array        $fmts,
        bool         $with_unit,
        string       $hint,
        string       $form,
        user_message $msg
    ): array
    {
        $units = $this->row_cell_units($cells, $fmts, $form, $msg);
        $shared = (count(array_unique($units)) == 1);
        $by_default = ($with_unit and !$this->hint_names_units($hint, $cells, $fmts, $msg, $form));
        $cell_units = [];
        foreach (array_keys($cells) as $c) {
            $cell_units[$c] = match ($place) {
                triples::CALCULATOR_UNIT_IN_ROW => false,
                triples::CALCULATOR_UNIT_IN_EACH_CELL => true,
                triples::CALCULATOR_UNIT_IN_ALL_CELLS => $shared,
                triples::CALCULATOR_UNIT_IN_FIRST_CELL => $c === array_key_first($units),
                triples::CALCULATOR_UNIT_IN_LAST_CELL => $c === array_key_last($units),
                default => $by_default,
            };
        }
        $in_row = ($place == triples::CALCULATOR_UNIT_IN_ROW or ($place == triples::CALCULATOR_UNIT_IN_ALL_CELLS and !$shared));
        $row_units = [];
        if ($in_row) {
            foreach (array_unique($units) as $c => $unit) {
                $row_units[$unit] = $this->unit_url($cells[$c], $fmts[$c][$this->unit_name($cells[$c], $msg)] ?? new number_format(), $msg);
            }
        }
        return [$cell_units, $row_units];
    }

    /**
     * @param array $cells per column the number of the cell of a row or null
     * @param array $fmts per column and unit name the format of the cells (calculator_formats)
     * @param string $form the form of the unit that the row sets, '' for the default
     * @param user_message $msg to report a problem of the phrase types
     * @return array per column with a number that has a unit the unit in the form; a share shows its percent symbol as
     *               part of the number, so it has none
     */
    private function row_cell_units(array $cells, array $fmts, string $form, user_message $msg): array
    {
        $result = [];
        foreach ($cells as $c => $val) {
            if ($val != null and !$val->is_null() and !$val->is_percent($msg)) {
                $fmt = $fmts[$c][$this->unit_name($val, $msg)] ?? new number_format();
                $unit = $this->calculator_cell_unit($val, $fmt, true, $msg, $form);
                if ($unit != '') {
                    $result[$c] = $unit;
                }
            }
        }
        return $result;
    }

    /**
     * @param array $row_units per unit that the row shows below its label the url of the page of its unit phrase
     * @param string $hint the hint below the label of the row, which may name the units already
     * @param bool $unit_link true if a unit links to the page of its unit phrase
     * @return string the html code of the units that the hint does not name, '' if there are none
     */
    function row_units_html(array $row_units, string $hint, bool $unit_link): string
    {
        $html = new html_base();
        $parts = [];
        foreach ($row_units as $unit => $url) {
            if (!$this->hint_names_unit($hint, (string)$unit)) {
                $parts[] = ($unit_link and $url != '') ? $html->ref($url, (string)$unit) : $html->esc((string)$unit);
            }
        }
        return $parts == [] ? '' : $html->span(implode(', ', $parts), styles::CALC_SUB);
    }

    /**
     * @param array $vals per row group, row and column the number of the cell or null (calculation_table_values)
     * @param user_message $msg to report a problem of the phrase types
     * @return string the unit if all numbers except the shares have one unit, else an empty string
     */
    function calculation_table_unit(array $vals, user_message $msg): string
    {
        $units = [];
        foreach (array_merge(...array_values($vals)) as $cells) {
            foreach ($cells as $val) {
                if ($val != null and !$val->is_null() and !$val->is_percent($msg)) {
                    $units[$this->unit_name($val, $msg)] = true;
                }
            }
        }
        return count($units) == 1 ? (string)array_key_first($units) : '';
    }

    /**
     * @param phrase|null $phr the phrase of a row of the result table or of a column of a detail table
     * @param value_list $lst the values with the property values
     * @return int|null the decimals that the phrase sets by the keyword calculator decimals, null for the decimals of the column
     */
    private function row_decimals(?phrase $phr, value_list $lst): ?int
    {
        return $phr == null ? null : $this->decimals_of([$phr], $lst);
    }

    /**
     * the decimals of a cell of the result table: of its row e.g. the P/E of the ABB share decision with one decimal,
     * else of the item that defines the cell, its calculator cell item or its column item e.g. the vs. price column;
     * the item and not its phrase, because the phrase of a column may set the decimals of a detail table e.g. original
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase $row the row item of the cell
     * @param phrase|null $cell the calculator cell item of the cell (calculator::cell_item), null for the column item
     * @param array $col the column of the cell (calculator::columns)
     * @param value_list $lst the values with the property values
     * @return int|null the decimals that the page sets, null for the decimals of the column format
     */
    function calculator_cell_decimals(calculator $calc, phrase $row, ?phrase $cell, array $col, value_list $lst): ?int
    {
        $item = $cell ?? $col[calculator::COLUMN_ITEM] ?? null;
        return $this->row_decimals($calc->item_phrase($row), $lst) ?? $this->row_decimals($item, $lst);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase|null $cell the calculator cell item of the cell (calculator::cell_item), null for the flag of the column
     * @param array $col the column of the cell (calculator::columns)
     * @return bool true if the cell shows the plus sign: a cell of a calculator cell item only by the flag of the item,
     *              because it shows another number than the column e.g. the sell threshold in the vs. price column
     */
    function calculator_cell_plus(calculator $calc, ?phrase $cell, array $col): bool
    {
        return $cell == null ? ($col[calculator::COLUMN_PLUS] ?? false) : $calc->has_flag($cell, triples::CALCULATOR_SIGNED);
    }

    /**
     * @param array $phrases the phrases that set the decimals e.g. lot value in CHF and cash
     * @param value_list $lst the values with the property values
     * @return int|null the decimals of the value with exactly these phrases and the keyword calculator decimals, null if there is none
     */
    private function decimals_of(array $phrases, value_list $lst): ?int
    {
        return $this->keyword_number($phrases, triples::CALCULATOR_DECIMALS, $lst);
    }

    /**
     * @param phrase $phr the phrase of the calculator page
     * @param value_list $lst the values with the property values
     * @return int|null the width in pixels that the page sets for its result panel, null for the standard width
     */
    function result_width(phrase $phr, value_list $lst): ?int
    {
        return $this->keyword_number([$phr], triples::CALCULATOR_RESULT_WIDTH, $lst);
    }

    /**
     * @param array $phrases the phrases that set the number e.g. lot value in CHF and cash
     * @param string $keyword the name of the calculator keyword of the number
     * @param value_list $lst the values with the property values
     * @return int|null the number of the value with exactly these phrases and the keyword, null if there is none
     */
    private function keyword_number(array $phrases, string $keyword, value_list $lst): ?int
    {
        $names = [...array_map(fn(phrase $phr) => $phr->name(), $phrases), $keyword];
        $result = null;
        foreach ($lst->lst() as $val) {
            $is_exact = ($val instanceof value and count($val->phr_lst()->names()) == count($names) and $val->match_all($names));
            if ($result === null and $is_exact) {
                $result = (int)$val->number();
            }
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase|null $row_phr the phrase of the row e.g. CHF cash
     * @param array $col the column (calculator::columns)
     * @param value_list $lst the values with the property values
     * @return int|null the decimals that the column phrase or its filter set for a kind of the row e.g. for cash, else for all rows, null for the decimals of the column
     */
    private function cell_decimals(calculator $calc, ?phrase $row_phr, array $col, value_list $lst): ?int
    {
        $col_phrases = array_filter([$col[calculator::COLUMN_PHRASE], $col[calculator::COLUMN_FILTER]]);
        $result = null;
        foreach ($row_phr == null ? [] : $calc->row_kinds($row_phr) as $kind) {
            foreach ($col_phrases as $phr) {
                $result ??= $this->decimals_of([$phr, $kind], $lst);
            }
        }
        foreach ($col_phrases as $phr) {
            $result ??= $this->decimals_of([$phr], $lst);
        }
        return $result;
    }

    /**
     * @param sandbox_value|null $val the number of a cell
     * @param phrase|null $row_phr the phrase of the row
     * @param array $col the column (calculator::columns)
     * @param user_message $msg to report a problem of the phrase types
     * @return string the unit of the number for the sub text of a column with the flag: the name of the measure e.g. EUR and not its symbol, else the one phrase besides the row and the column e.g. shares
     */
    private function calculator_column_unit(?sandbox_value $val, ?phrase $row_phr, array $col, user_message $msg): string
    {
        $result = '';
        if ($col[calculator::COLUMN_UNIT] and $val != null) {
            foreach ($val->phr_lst()->lst() as $phr) {
                if ($result == '' and $phr->is_measure($msg)) {
                    $result = $phr->name();
                }
            }
            $others = array_diff($val->phr_lst()->names(), [$row_phr?->name(), $col[calculator::COLUMN_PHRASE]?->name(), $col[calculator::COLUMN_FILTER]?->name()]);
            if ($result == '' and count($others) == 1) {
                $result = reset($others);
            }
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param array $cols the result columns of the calculation table (calculator::columns)
     * @param array $grps the row groups of the calculation table
     * @param value_list $lst the values and the results of the page (calculator_numbers)
     * @param user_message $msg to report a problem of the phrase types
     * @return array per row group, row and column the number of the cell or null, so that the format of each column is known before its cells are written
     */
    private function calculation_table_values(
        calculator   $calc,
        word|triple  $dbo,
        array        $cols,
        array        $grps,
        value_list   $lst,
        user_message $msg
    ): array
    {
        $result = [];
        foreach ($grps as $g => $grp) {
            foreach ($calc->sub_items($grp, verbs::HAS) as $r => $row) {
                $ctx = $this->calculation_row_context($calc, $dbo, $row);
                foreach ($cols as $c => [, $col_phr]) {
                    $this->step_progress(self::STEP_CALC_TABLE,
                        fn() => 'of "' . $dbo->name() . '": row "' . $row->name() . '" column ' . ($c + 1));
                    $cell_phr = $calc->cell_phrase($row, $col_phr);
                    if ($cell_phr != null) {
                        $val = $this->calculator_result([$dbo->phrase(), $cell_phr], $lst, $msg);
                    } else {
                        $val = $this->calculator_result([...$ctx, $col_phr], $lst, $msg);
                        // the first column shows the row phrase itself if no number names the column
                        if ($val == null and $c == 0) {
                            $val = $this->calculator_result($ctx, $lst, $msg);
                        }
                    }
                    if ($calc->is_difference($col_phr)) {
                        $val = $this->calculator_difference($result[$g][$r][0] ?? null, $result[$g][$r][1] ?? null);
                    }
                    $result[$g][$r][$c] = $val;
                }
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value|null $first the number of the first column
     * @param sandbox_value|null $second the number of the second column
     * @return sandbox_value|null the first minus the second number or null if one of them is missing
     */
    function calculator_difference(?sandbox_value $first, ?sandbox_value $second): ?sandbox_value
    {
        $result = null;
        if ($first != null and $second != null and !$first->is_null() and !$second->is_null()) {
            $result = clone $first;
            $result->number = (float)$first->number() - (float)$second->number();
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param phrase $row a row item of the calculation table
     * @return array the phrases that every cell of the row has: the page phrase, the chosen phrase of the row and its filter
     */
    function calculation_row_context(calculator $calc, word|triple $dbo, phrase $row): array
    {
        return [...$this->calculation_side_context($calc, $dbo, $row), $calc->filter($row)];
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param phrase $row a row item of the calculation table
     * @return array the page phrase and the chosen phrase of the row without the filter, because a side result is a
     *               number of its own e.g. the emission payback of a mix does not name the net avoided emission
     */
    function calculation_side_context(calculator $calc, word|triple $dbo, phrase $row): array
    {
        return [$dbo->phrase(), $calc->chosen($calc->item_phrase($row))];
    }

    /**
     * the formats of the number cells of a table: per column the numbers with the same unit share
     * the unit and the decimals, decided by the largest of them (see number_format)
     *
     * @param array $rows per row the number of each column or null for an empty cell
     * @param bool $with_unit true to convert the unit, false if the header names the unit, so that only the decimals are shared
     * @param int $digits the number of digits shown (calculator_digits)
     * @param user_message $msg to report a problem of the phrase types
     * @return array per column and unit name the format of the cells
     */
    private function calculator_formats(array $rows, bool $with_unit, int $digits, user_message $msg): array
    {
        $groups = [];
        foreach ($rows as $cells) {
            foreach ($cells as $c => $val) {
                if ($val != null and !$val->is_null()) {
                    $groups[$c][$this->unit_name($val, $msg)][] = $val;
                }
            }
        }
        $result = [];
        foreach ($groups as $c => $units) {
            foreach ($units as $unit_name => $vals) {
                $result[$c][$unit_name] = $this->calculator_group_format($vals, $with_unit, $digits, $msg);
            }
        }
        return $result;
    }

    /**
     * @param array $vals the values or results of a column with the same unit
     * @param bool $with_unit true to convert the unit, false to keep it
     * @param int $digits the number of digits shown, which decide the decimals and the unit conversion (calculator_digits)
     * @param user_message $msg to report a problem of the phrase types
     * @return number_format the unit and the decimals of the numbers
     */
    private function calculator_group_format(array $vals, bool $with_unit, int $digits, user_message $msg): number_format
    {
        $unit = $with_unit ? $this->unit_phrase($vals[0], $msg) : null;
        $nums = array_map(fn(sandbox_value $val) => $val->number(), $vals);
        return new number_format()->group($nums, $unit, $digits, $msg);
    }

    /**
     * @param string $tier the config.yaml key of the precision tier e.g. words::ROUGH
     * @return int the digits of the tier from the frontend config, without a loaded config its fallback
     */
    private function calculator_digits(string $tier): int
    {
        global $ui_sys;
        return $ui_sys?->cfg?->digits($tier) ?? config::DIGITS_FALLBACK[$tier];
    }

    /**
     * the detail tables of a calculation result: per table its label as the heading, the table
     * phrase as the first header, one column per sub-item, one row per phrase that is a table
     * phrase in their order e.g. January to December and an extra row per "with" sub-item e.g.
     * the year; a cell is the result or value with the page phrase, the row and the column phrase
     * and the "with" filter of the column, e.g. the unit gram per kWh
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param value_list $lst the values and the results of the page (calculator_numbers)
     * @param user_message $msg to report a problem of the phrase types
     * @param bool $sections true for the tables with a collapsed section of their own, false for the other tables
     * @param string $form_name the save form that the number fields of an editable column join, '' for a page without
     *                          a save e.g. the pdf report, which shows the numbers
     * @return string the html code of the tables or an empty string if the calculator has none
     */
    function calculation_detail_tables(
        calculator   $calc,
        word|triple  $dbo,
        value_list   $lst,
        user_message $msg,
        bool         $sections = false,
        string       $form_name = ''
    ): string
    {
        $html = new html_base();
        $result = '';
        foreach ($calc->items(triples::CALCULATOR_DETAIL_TABLE) as $tbl) {
            $tbl_phr = $calc->item_phrase($tbl);
            $this->step_progress(self::STEP_CALC_DETAILS,
                fn() => 'of "' . $dbo->name() . '": table "' . ($tbl_phr?->name() ?? '') . '"');
            if ($tbl_phr != null and $calc->has_flag($tbl, triples::CALCULATOR_SECTION) == $sections) {
                // the csv and the json only for a table that the user can copy, because they read every cell again
                $csv = '';
                $json = '';
                if ($calc->has_flag($tbl, triples::CALCULATOR_COPY)) {
                    $csv = $this->calculation_detail_csv($calc, $dbo, $tbl, $tbl_phr, $lst, $msg);
                    $json = $this->calculation_detail_json($calc, $dbo, $tbl, $tbl_phr, $lst, $msg);
                }
                $table = $this->calculation_detail_table($calc, $dbo, $tbl, $tbl_phr, $lst, $msg, $form_name)
                    . $this->calculator_table_hint($calc, $tbl)
                    . $this->calculator_buttons($calc, $tbl, '', $csv, $json);
                $label = $html->esc($calc->label($tbl));
                $result .= $sections ? $html->details($label, $table) : $html->block(html_base::H2, $label) . $table;
            }
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase|null $item the item of the table e.g. a detail table or the check list
     * @return string the html code of the own hint of the item below its table, empty if it has none
     */
    private function calculator_table_hint(calculator $calc, ?phrase $item): string
    {
        $html = new html_base();
        $hint = $calc->own_hint($item);
        return $hint == '' ? '' : $html->block(html_base::P, $html->esc($hint), styles::INPUT_HINT);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param phrase $tbl the item of the table
     * @param phrase $tbl_phr the phrase of the table e.g. split walk
     * @param value_list $lst the values and the results of the page (calculator_numbers)
     * @param user_message $msg to report a problem of the phrase types
     * @param string $form_name the save form of the number fields of an editable column, '' to show the numbers
     * @return string the html code of the table
     */
    private function calculation_detail_table(
        calculator   $calc,
        word|triple  $dbo,
        phrase       $tbl,
        phrase       $tbl_phr,
        value_list   $lst,
        user_message $msg,
        string       $form_name = ''
    ): string
    {
        $html = new html_base();
        $cols = $calc->columns($calc->sub_items($tbl, verbs::HAS));
        $numbered = $calc->has_flag($tbl, triples::CALCULATOR_ROW_NUMBER);
        $head = $numbered ? $html->block(html_base::TH, self::CALC_ROW_NUMBER_HEAD, styles::CALC_NUMBER) : '';
        $head .= $html->block(html_base::TH, $html->esc($calc->phrase_label($tbl_phr)));
        foreach ($cols as [$col_label, , , $col_colour]) {
            $head .= $html->block(html_base::TH, $html->esc($col_label), trim(styles::CALC_NUMBER . ' ' . $col_colour));
        }
        $rows = $this->calculator_detail_rows($calc, $dbo, $tbl, $tbl_phr, $lst, $msg);
        $vals = [];
        foreach ($rows as $row) {
            $vals[] = $this->calculator_detail_values($calc, $row[1], $cols, $lst, $msg, $calc->has_flag($tbl, triples::CALCULATOR_PAGE_INDEPENDENT));
        }
        // the header names the unit, so only the decimals are shared by a column, and a detail shows rough numbers
        $fmts = $this->calculator_formats($vals, false, $this->calculator_digits(words::ROUGH), $msg);
        $body = '';
        foreach ($rows as $i => $row) {
            $texts = $this->calculator_phrase_cells($calc, $row[1][1], $cols, $lst, $msg);
            $number = $numbered ? (string)($i + 1) : '';
            // a column can show more than the rough digits e.g. the target 3.5, which is rounded to the count 4 next to it
            $col_decimals = array_map(fn($col) => $this->cell_decimals($calc, $row[1][1], $col, $lst), $cols);
            $units = [];
            foreach ($cols as $c => $col) {
                $units[$c] = $this->calculator_column_unit($vals[$i][$c], $row[1][1], $col, $msg);
            }
            $sub = ($numbered and $row[1][1] != null) ? $calc->phrase_hint($row[1][1]) : '';
            $inputs = $this->calculator_detail_inputs($row[0], $vals[$i], $cols, $fmts, $col_decimals, $form_name, $msg);
            $body .= $this->calculator_detail_row($row[0], $vals[$i], $fmts, $row[2], $msg, $texts, $number, $col_decimals,
                array_column($cols, 6), $units, $sub, array_column($cols, 3), $inputs);
        }
        return $this->calculator_table($head, $body);
    }

    /**
     * @param string $row_label the label of the row e.g. LISP
     * @param array $vals per column the number of the cell of the row or null
     * @param array $cols the columns of the detail table (calculator::columns)
     * @param array $fmts per column and unit name the format of the cells (see calculator_formats)
     * @param array $col_decimals per column the decimals that its phrase sets, null for the decimals of the column
     * @param string $form_name the save form of the page, '' for a page without a save, which shows the numbers
     * @param user_message $msg to report a problem of the phrase types
     * @return array per editable column of the row the html code of its number field (calculator_detail_input)
     */
    private function calculator_detail_inputs(
        string       $row_label,
        array        $vals,
        array        $cols,
        array        $fmts,
        array        $col_decimals,
        string       $form_name,
        user_message $msg
    ): array
    {
        $result = [];
        foreach ($cols as $c => $col) {
            $val = $vals[$c];
            if ($form_name != '' and $this->is_editable_cell($col, $val)) {
                $decimals = $col_decimals[$c] ?? $fmts[$c][$this->unit_name($val, $msg)]->decimals;
                $result[$c] = $this->calculator_detail_input($val, $row_label . ' ' . $col[0], $decimals, $form_name, $msg);
            }
        }
        return $result;
    }

    /**
     * @param array $col a column of a detail table (calculator::columns)
     * @param sandbox_value|null $val the number of the cell or null
     * @return bool true if the column is editable and the cell is a stored value with a number, because only a value
     *              is saved and a result is calculated of it
     */
    private function is_editable_cell(array $col, ?sandbox_value $val): bool
    {
        return (($col[calculator::COLUMN_EDITABLE] ?? false) and $val instanceof value and $val->number() !== null);
    }

    /**
     * the number field of a cell of an editable column with the save vars of its value (calculator_json.js inputCell)
     *
     * @param sandbox_value $val the stored value of the cell e.g. the price of LISP
     * @param string $label the row and the column label e.g. "LISP Price", which also the save names
     * @param int|null $decimals the decimals of the cell, which the field shows at least and never fewer of the number
     * @param string $form_name the save form of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the field, of its unit if it shows percent and of its save vars
     */
    private function calculator_detail_input(
        sandbox_value $val,
        string        $label,
        ?int          $decimals,
        string        $form_name,
        user_message  $msg
    ): string
    {
        $html = new html_base();
        $field = (string)$val->id();
        $unit = $this->field_unit($val, $msg);
        $is_percent = ($unit == sandbox_value::UNIT_PERCENT);
        // the decimals of the column are those of the stored ratio and not of the percent e.g. a bond price of 98.5 %
        $min_decimals = $decimals;
        if ($is_percent) {
            $min_decimals = null;
        }
        $shown = $html->number_value($this->field_shown($val->number(), $val, $msg), $min_decimals);
        $result = $html->input_number_cell(url_var::NUMERIC_VALUE . $field, $shown, $label, $form_name);
        // the header names the unit of the column, but not that the field shows a share in percent
        if ($is_percent) {
            $result .= $html->span($unit, styles::INPUT_UNIT);
        }
        return $result . $this->calculator_save_vars($field, $val, $label, $unit, $form_name);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param phrase $tbl the item of the table
     * @param phrase $tbl_phr the phrase of the table e.g. split walk
     * @param value_list $lst the values and the results of the page (calculator_numbers)
     * @param user_message $msg to report a problem of the phrase types
     * @return array per row of the detail table its label, the phrases of its cells and if it is a key row
     */
    private function calculator_detail_rows(
        calculator   $calc,
        word|triple  $dbo,
        phrase       $tbl,
        phrase       $tbl_phr,
        value_list   $lst,
        user_message $msg
    ): array
    {
        $result = [];
        foreach ($this->ranked_rows($calc, $tbl, $tbl_phr, $lst, $msg) as $row_phr) {
            $result[] = [$calc->phrase_label($row_phr), [$dbo->phrase(), $row_phr], false];
        }
        foreach ($calc->sub_items($tbl, verbs::WITH) as $extra) {
            $result[] = [$calc->label($extra), [$dbo->phrase(), $calc->item_phrase($extra)],
                $calc->has_flag($extra, triples::CALCULATOR_HIGHLIGHT)];
        }
        return $result;
    }

    /**
     * a detail table as csv for a spreadsheet (calculator_json.js detailCsv): the head and the rows of the table as
     * the page shows them, with the numbers without format, so that a spreadsheet reads them as numbers
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param phrase $tbl the item of the table
     * @param phrase $tbl_phr the phrase of the table e.g. split walk
     * @param value_list $lst the values and the results of the page (calculator_numbers)
     * @param user_message $msg to report a problem of the phrase types
     * @return string the csv lines of the table
     */
    private function calculation_detail_csv(
        calculator   $calc,
        word|triple  $dbo,
        phrase       $tbl,
        phrase       $tbl_phr,
        value_list   $lst,
        user_message $msg
    ): string
    {
        $cols = $calc->columns($calc->sub_items($tbl, verbs::HAS));
        $numbered = $calc->has_flag($tbl, triples::CALCULATOR_ROW_NUMBER);
        $page_independent = $calc->has_flag($tbl, triples::CALCULATOR_PAGE_INDEPENDENT);
        $head = [$calc->phrase_label($tbl_phr), ...array_column($cols, 0)];
        $lines = [$this->calculator_csv_line($numbered ? [self::CALC_ROW_NUMBER_HEAD, ...$head] : $head)];
        foreach ($this->calculator_detail_rows($calc, $dbo, $tbl, $tbl_phr, $lst, $msg) as $i => $row) {
            $vals = $this->calculator_detail_values($calc, $row[1], $cols, $lst, $msg, $page_independent);
            $texts = $this->calculator_phrase_cells($calc, $row[1][1], $cols, $lst, $msg);
            $cells = [$row[0]];
            foreach ($vals as $c => $val) {
                $cells[] = array_key_exists($c, $texts) ? $texts[$c] : $this->calculator_csv_number($val);
            }
            $lines[] = $this->calculator_csv_line($numbered ? [(string)($i + 1), ...$cells] : $cells);
        }
        return implode("\n", $lines);
    }

    /**
     * the results of a detail table as zukunft.com import json (calculator_json.js detailJson): one value per result
     * with the names of its phrases and the title of the page as source, so that an import saves the numbers of the
     * table e.g. the counts of the walk; a stored value of the table is not part of it, because it is already saved
     * with its own source, which the import would change
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param phrase $tbl the item of the table
     * @param phrase $tbl_phr the phrase of the table e.g. split walk
     * @param value_list $lst the values and the results of the page (calculator_numbers)
     * @param user_message $msg to report a problem of the phrase types
     * @return string the import json of the results of the table
     */
    function calculation_detail_json(
        calculator   $calc,
        word|triple  $dbo,
        phrase       $tbl,
        phrase       $tbl_phr,
        value_list   $lst,
        user_message $msg
    ): string
    {
        $cols = $calc->columns($calc->sub_items($tbl, verbs::HAS));
        $page_independent = $calc->has_flag($tbl, triples::CALCULATOR_PAGE_INDEPENDENT);
        $source = $calc->title();
        $values = [];
        foreach ($this->calculator_detail_rows($calc, $dbo, $tbl, $tbl_phr, $lst, $msg) as $row) {
            $vals = $this->calculator_detail_values($calc, $row[1], $cols, $lst, $msg, $page_independent);
            foreach ($vals as $c => $val) {
                if ($this->is_json_cell($cols[$c], $val)) {
                    $values[] = [
                        json_fields::WORDS => $val->phr_lst()->names(),
                        json_fields::NUMBER => $this->calculator_csv_number($val),
                        json_fields::SOURCE_NAME => $source
                    ];
                }
            }
        }
        $doc = [
            json_fields::VERSION => SYSTEM_MINOR_VERSION,
            json_fields::SOURCES => [[json_fields::NAME => $source]],
            json_fields::VALUES => $values
        ];
        return json_encode($doc, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * @param array $col a column of a detail table (calculator::columns)
     * @param sandbox_value|null $val the number of the cell or null
     * @return bool true if the cell is a result with a number of a number column, because only a result is not saved
     *              yet (calculator_json.js isJsonCell)
     */
    private function is_json_cell(array $col, ?sandbox_value $val): bool
    {
        return (!$col[5] and $val instanceof result and $val->number() !== null);
    }

    /**
     * @param array $cells the texts of the cells of a csv line
     * @return string the cells separated by ";", a cell with ";", '"' or a line break in quotes with each '"' doubled,
     *                so that it stays one cell (calculator_json.js csvLine)
     */
    function calculator_csv_line(array $cells): string
    {
        $quoted = [];
        foreach ($cells as $cell) {
            $needs_quotes = strpbrk($cell, self::CSV_QUOTE_CHARS) !== false;
            $quoted[] = $needs_quotes ? '"' . str_replace('"', '""', $cell) . '"' : $cell;
        }
        return implode(self::CSV_SEPARATOR, $quoted);
    }

    /**
     * @param sandbox_value|null $val the number of a cell or null for an empty cell
     * @return string the number without format and with at most the decimals of the calculation noise limit e.g.
     *                8999999.9, a share as its ratio e.g. 0.35, '' for an empty cell (calculator_json.js csvNumber)
     */
    private function calculator_csv_number(?sandbox_value $val): string
    {
        $html = new html_base();
        $num = $val?->number();
        return $num === null ? '' : $html->number_value($num);
    }

    /**
     * the button of a table as csv or as json: a collapsed box with the text to select and copy, which works without
     * javascript and which calculator_json.js copies to the clipboard when it is opened
     *
     * @param string $label the text of the button e.g. "Copy as CSV"
     * @param string $text the table as csv or its results as json (calculation_detail_csv, calculation_detail_json)
     * @return string the html code of the box
     */
    private function calculator_copy_box(string $label, string $text): string
    {
        $html = new html_base();
        $area = $html->text_area_read_only($text, $label, styles::FULL_WIDTH);
        // the toggle in the style of the buttons next to it, because it is the button to copy for the reader
        return $html->details($html->esc($label), $area, styles::CALC_COPY, '', '', styles::CALC_BUTTON_LINK);
    }

    /**
     * the buttons of a list or a detail table at their place: the report is a link to the pdf and the copy as json and
     * as csv a box with the results as json and the table as csv, which all also work without javascript, and the
     * others have no function so far (docs/llm/pending.md)
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase|null $item the list or the detail table e.g. portfolio split inputs
     * @param string $save the html code of the save button of the input list between the import and the download, which then shows two buttons per line, '' for a list without it
     * @param string $csv the table as csv for the box of the copy as csv button (calculation_detail_csv)
     * @param string $json the results of the table as import json for the box of the copy as json button
     *                     (calculation_detail_json)
     * @return string the html code of the buttons or an empty string if the item has none
     */
    function calculator_buttons(
        calculator $calc,
        ?phrase    $item,
        string     $save = '',
        string     $csv = '',
        string     $json = ''
    ): string
    {
        global $mtr;
        $html = new html_base();
        $copy_html = '';
        if ($item != null and $calc->has_flag($item, triples::CALCULATOR_COPY)) {
            $copy_html = $this->calculator_copy_box($mtr->txt(msg_id::CALCULATOR_COPY_JSON), $json)
                . $this->calculator_copy_box($mtr->txt(msg_id::CALCULATOR_COPY_CSV), $csv);
        }
        $result = $this->calculator_keyword_button($calc, $item, triples::CALCULATOR_FILE_IMPORT, icons::CALC_IMPORT)
            . $save
            . $this->calculator_keyword_button($calc, $item, triples::CALCULATOR_DOWNLOAD, icons::CALC_DOWNLOAD);
        $report = $calc->button_label($item, triples::CALCULATOR_REPORT);
        if ($report != '') {
            $url = $this->calculator_report_url($calc->phrase_id());
            $title = $calc->button_hint($item, triples::CALCULATOR_REPORT);
            $result .= $html->ref_to_frame($url, $report, styles::CALC_REPORT_FRAME, styles::CALC_BUTTON_LINK, icons::CALC_REPORT, $title);
        }
        $result .= $copy_html == '' ? '' : $html->div($copy_html, styles::CALC_COPY_ACTIONS);
        if ($report != '') {
            $result .= $html->frame(styles::CALC_REPORT_FRAME, $report);
        }
        return $save == '' ? $result : $html->div($result, styles::CALC_ACTIONS);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase|null $item the list or the detail table e.g. portfolio split inputs
     * @param string $keyword the name of the button keyword e.g. triples::CALCULATOR_DOWNLOAD
     * @param string $icon the icon in front of the text by the kind of the button e.g. icons::CALC_DOWNLOAD
     * @return string the html code of the button with its label and its hint as tooltip, '' if the item has no such button
     */
    private function calculator_keyword_button(calculator $calc, ?phrase $item, string $keyword, string $icon): string
    {
        $label = $calc->button_label($item, $keyword);
        $title = $calc->button_hint($item, $keyword);
        return $this->calculator_icon_button($label, $icon, styles::CALC_BUTTON, $title);
    }

    /**
     * @param string $label the text of the button, of which an empty one has no button
     * @param string $icon the icon in front of the text by the kind of the button e.g. icons::CALC_DOWNLOAD
     * @param string $style the style of the button e.g. styles::CALC_BUTTON
     * @param string $title the tooltip of the button, '' for none
     * @return string the html code of the button without a function so far
     */
    private function calculator_icon_button(string $label, string $icon, string $style, string $title): string
    {
        $html = new html_base();
        $result = '';
        if ($label != '') {
            $result = $html->button($html->icon_and_text($icon, $label), html_base::BUTTON, $style, '', $title);
        }
        return $result;
    }

    /**
     * the field of the name of a case of the page of the server, which only shows the name, because
     * a new case is created by the updatePut api of the page that the browser builds (calculator_json.js)
     *
     * @param calculator $calc the calculator reader of the page
     * @return string the html code of the field, empty for a page that is not built from another phrase or whose inputs have no case keyword
     */
    function calculator_case_field(calculator $calc): string
    {
        global $mtr;
        $html = new html_base();
        $result = '';
        $inputs = $calc->group(triples::CALCULATOR_INPUT);
        if ($calc->has_base() and $inputs != null and $calc->has_flag($inputs, triples::CALCULATOR_CASE)) {
            $input = '<' . html_base::INPUT . ' ' . html_base::TYPE . '="' . html_base::INPUT_TEXT . '" ' . html_base::ID . '="' . self::CALC_CASE_FIELD_ID
                . '" ' . html_base::VALUE . '="' . htmlspecialchars($calc->case_name(), ENT_QUOTES)
                . '" title="' . htmlspecialchars($mtr->txt(msg_id::CALCULATOR_CASE_NO_JS), ENT_QUOTES) . '" disabled>';
            $label = $html->label($html->esc($mtr->txt(msg_id::CALCULATOR_CASE_NAME)), self::CALC_CASE_FIELD_ID);
            $result = $html->div($label . $input, styles::INPUT_FIELD);
        }
        return $result;
    }

    /**
     * the presets of the page of the server as links like buttons: the server page has no script, so a preset sends
     * the page again with its numbers in the url, which fill the number fields, and the save calculates them like a
     * number that the user enters; the browser page sets the fields at once (calculator_json.js applyPreset)
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values of the presets e.g. [bull case, EPS 2027 estimate]
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the preset links, empty if the page has no preset
     */
    function calculator_presets(calculator $calc, word|triple $dbo, data_object $dto, user_message $msg): string
    {
        $html = new html_base();
        $links = '';
        // the page url keeps only the page vars, so the numbers of each preset are added behind it
        $page_vars = [url_var::MASK => html_base::view_for_url(views::CALCULATOR), url_var::ID => $dbo->phrase()->id()];
        $page_url = $html->page_url($page_vars);
        foreach ($calc->items(triples::CALCULATOR_PRESET) as $item) {
            $preset = $calc->item_phrase($item);
            $query = $this->calculator_preset_query($calc, $preset, $dto, $html, $msg);
            $url = $page_url . $query;
            $links .= $html->ref($url, $calc->label($item), $calc->hint($item), styles::CALC_PRESET);
        }
        return $links == '' ? '' : $html->div($links, styles::CALC_PRESETS);
    }

    /**
     * the arguments of the simple page: one box per side with the short label and the short text of its arguments
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of both sides, empty if the simple page has no argument
     */
    function simple_arguments(calculator $calc, word|triple $dbo, data_object $dto, user_message $msg): string
    {
        global $mtr;
        $html = new html_base();
        $heads = explode('|', $calc->simple_label($calc->group(triples::CALCULATOR_ARGUMENT)));
        $sides = '';
        foreach ([true, false] as $pos => $pro) {
            $items = [];
            foreach ($calc->simple_items($calc->arguments($pro)) as $item) {
                $text = $this->calculator_text($calc->simple_hint($item), $dbo, $dto, $dto->val_lst, [], $msg);
                $items[] = $html->block(html_base::LI, $html->bold($calc->simple_label($item)) . ' ' . $text);
            }
            if ($items != []) {
                $sides .= $this->calculator_argument_side(
                    trim($heads[$pos] ?? ''), $items, $pro, $mtr->txt(msg_id::AND_MORE));
            }
        }
        return $sides == '' ? '' : $html->div($sides, styles::CALC_ARGUMENTS);
    }

    /**
     * the input panel of the simple page of the server: the presets as links, the sliders with the button that shows
     * the page with their numbers and the notes; the browser page needs no button (calculator_json.js simpleInputs)
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param array $url_arr the url parameters with the numbers of a preset or of the sliders
     * @param user_message $msg to report a problem of the load
     * @return string the html code of the presets, the sliders and the notes, empty if the simple page has no input
     */
    function simple_inputs(
        calculator   $calc,
        word|triple  $dbo,
        data_object  $dto,
        array        $url_arr,
        user_message $msg
    ): string
    {
        // the notes may show a result e.g. the system cost
        $this->add_phrase_results($dto, $dbo->phrase(), $msg);
        $lst = $this->values_and_results($dto, $msg);
        $draw = function () use ($calc, $dbo, $dto, $lst, $url_arr, $msg) {
            $html = new html_base();
            $fields = '';
            $labels = [];
            // by the url var, because an input and an assumption can have the same phrase
            $sliders = [];
            $hidden = [];
            foreach ($this->number_items($calc, $dto, $msg) as [$item, $phr]) {
                $name = url_var::NUMERIC_VALUE . $phr->id();
                $val = $calc->simple_items([$item]) == [] ? null : $this->calculator_value($phr, $dbo, $dto, $msg);
                if ($val != null) {
                    $label = $calc->simple_label($item);
                    $labels[] = $label;
                    $number = $html->esc($this->slider_text($item, $phr, $val, $dto, $msg));
                    $slider = $this->simple_slider($item, $phr, $name, $val, $dto, $msg);
                    if ($slider == '') {
                        $field = $html->label_no_for($html->esc($label)) . $html->div($number, styles::INPUT_READ_ONLY);
                    } else {
                        $output = $html->block(html_base::OUTPUT, $number, styles::CALC_NUM);
                        $field = $html->label($html->esc($label) . ' ' . $output, $name)
                            . $html->div($slider, styles::INPUT_ROW);
                        $sliders[$name] = $slider;
                    }
                    $fields .= $html->div($field, styles::INPUT_FIELD);
                }
                // a number of the preset without a slider e.g. the construction time stays
                if (is_numeric($url_arr[$name] ?? '')) {
                    $hidden[$name] = $html->form_hidden($name, (string)$url_arr[$name]);
                }
            }
            $result = '';
            if ($fields != '') {
                $active = $this->active_preset($calc, $dbo, $dto, $msg);
                $inputs = $html->div($fields, styles::CALC_SLIDERS);
                $others = implode('', array_diff_key($hidden, $sliders));
                $result = $this->simple_presets($calc, $active, $dbo, $dto, $msg)
                    . ($sliders == [] ? $inputs : $this->simple_form($inputs, $others, $dbo))
                    . $this->simple_notes($calc, $active, $labels, $dbo, $dto, $lst, $msg);
            }
            return $result;
        };
        return $this->simple_with_url($calc, $dbo, $dto, $lst, $url_arr, $draw, $msg);
    }

    /**
     * @param phrase $item the item of the slider e.g. new NPP input WACC
     * @param phrase $phr the phrase of the item e.g. WACC
     * @param string $name the url var of the number e.g. "n2509"
     * @param sandbox_value $val the value that the slider shows
     * @param data_object $dto the request cache with the limits and the step of the slider
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the slider, empty without a lowest and a highest number, because the browser
     *                would use 0 to 100
     */
    private function simple_slider(
        phrase        $item,
        phrase        $phr,
        string        $name,
        sandbox_value $val,
        data_object   $dto,
        user_message  $msg
    ): string
    {
        $num = (float)$this->field_shown($val->number(), $val, $msg);
        $min = $this->field_shown($this->item_property($item, $phr, triples::FIELD_LIMIT_DOWN, $dto), $val, $msg);
        $max = $this->field_shown($this->item_property($item, $phr, triples::FIELD_LIMIT_UP, $dto), $val, $msg);
        $step = $this->field_shown($this->item_property($item, $phr, triples::FIELD_STEP, $dto), $val, $msg);
        $has_limits = ($min !== null and $max !== null);
        return $has_limits ? new html_base()->input_range($name, $num, $min, $max, $step) : '';
    }

    /**
     * a get form, because the simple page saves nothing
     *
     * @param string $inputs the html code of the sliders
     * @param string $hidden the html code of the numbers of the url without a slider
     * @param word|triple $dbo the phrase of the page
     * @return string the html code of the form that shows the simple page of the server with the numbers of the sliders
     */
    private function simple_form(string $inputs, string $hidden, word|triple $dbo): string
    {
        global $mtr;
        $html = new html_base();
        $page_vars = $html->form_hidden(url_var::MASK, (string)html_base::view_for_url(views::SIMPLE_CALCULATOR))
            . $html->form_hidden(url_var::ID, (string)$dbo->phrase()->id())
            . $html->form_hidden(url_var::JAVASCRIPT, url_var::FALSE);
        $text = mb_ucfirst($mtr->txt(msg_id::PROCESS_CATCH_BUTTON_REFRESH));
        $button = $html->button($html->esc($text), html_base::INPUT_SUBMIT, styles::PROCESS_CATCH_BUTTON_REFRESH);
        return $html->form_get(views::SIMPLE_CALCULATOR, $page_vars . $hidden . $inputs . $button);
    }

    /**
     * the result panel of the simple page: one row per simple row with both scenarios in one cell and the verdict
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param array $url_arr the url parameters with the numbers of a preset
     * @param user_message $msg to report a problem of the load
     * @return string the html code of the rows and the verdict, empty if the simple page has none
     */
    function simple_results(
        calculator   $calc,
        word|triple  $dbo,
        data_object  $dto,
        array        $url_arr,
        user_message $msg
    ): string
    {
        $lst = $this->calculator_numbers($dbo, $dto, $msg);
        return $this->simple_with_url($calc, $dbo, $dto, $lst, $url_arr,
            fn() => $this->simple_table($calc, $dbo, $lst, $dto, $msg)
                . $this->simple_verdict($calc, $dbo, $dto, $lst, $msg), $msg);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param value_list $lst the values and the results of the page
     * @param array $url_arr the url parameters with the numbers of a preset, because the simple page has no save
     * @param Closure $show gives the html code of a part of the page
     * @param user_message $msg to report a problem of the calculation
     * @return string the html code that $show gives while the page has the numbers of the url
     */
    private function simple_with_url(
        calculator   $calc,
        word|triple  $dbo,
        data_object  $dto,
        value_list   $lst,
        array        $url_arr,
        Closure      $show,
        user_message $msg
    ): string
    {
        $changes = [];
        foreach ($this->number_items($calc, $dto, $msg) as [, $phr]) {
            $num = $url_arr[url_var::NUMERIC_VALUE . $phr->id()] ?? '';
            $val = is_numeric($num) ? $this->calculator_value($phr, $dbo, $dto, $msg) : null;
            if ($val != null) {
                $changes[] = [$val, $this->shows_percent($val, $msg) ? (float)$num / 100 : (float)$num];
            }
        }
        return $changes == [] ? $show() : $this->calculated_with($changes, $lst, $dto, $show, $msg);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase|null $active the preset whose numbers the page has, null for other numbers
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values of the presets
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the links to the simple page with the numbers of each preset, empty without one
     */
    private function simple_presets(
        calculator   $calc,
        ?phrase      $active,
        word|triple  $dbo,
        data_object  $dto,
        user_message $msg
    ): string
    {
        $html = new html_base();
        $msk = html_base::view_for_url(views::SIMPLE_CALCULATOR);
        $page_url = $html->page_url([url_var::MASK => $msk, url_var::ID => $dbo->phrase()->id()]);
        $links = '';
        foreach ($calc->simple_items($calc->items(triples::CALCULATOR_PRESET)) as $item) {
            $url = $page_url . $this->calculator_preset_query($calc, $calc->item_phrase($item), $dto, $html, $msg);
            $is_active = $item->id() === $active?->id();
            $style = styles::CALC_PRESET . ($is_active ? ' ' . styles::CALC_PRESET_ACTIVE : '');
            $links .= $html->ref($url, $calc->simple_label($item), '', $style);
        }
        return $links == '' ? '' : $html->div($links, styles::CALC_PRESETS);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values of the presets
     * @param user_message $msg to report a problem of the phrase types
     * @return phrase|null the first simple preset whose numbers are all the numbers of the page, null if none
     */
    private function active_preset(calculator $calc, word|triple $dbo, data_object $dto, user_message $msg): ?phrase
    {
        return array_find($calc->simple_items($calc->items(triples::CALCULATOR_PRESET)),
            function (phrase $item) use ($calc, $dbo, $dto, $msg) {
                $preset = $calc->item_phrase($item);
                $numbers = $preset == null ? [] : $this->preset_values($calc, $preset, $dto, $msg);
                return $numbers != [] and array_all($numbers, function (array $number) use ($dbo, $dto, $msg) {
                    [$phr, $val] = $number;
                    $field = $this->calculator_value($phr, $dbo, $dto, $msg);
                    return $field == null
                        or $this->calculator_check_same((float)$field->number(), (float)$val->number());
                });
            });
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase|null $active the preset whose numbers the page has, null for other numbers
     * @param string[] $labels the short labels of the sliders
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param value_list $lst the values and the results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the source of the numbers and of the assumptions without a slider
     */
    private function simple_notes(
        calculator   $calc,
        ?phrase      $active,
        array        $labels,
        word|triple  $dbo,
        data_object  $dto,
        value_list   $lst,
        user_message $msg
    ): string
    {
        global $mtr;
        $html = new html_base();
        $texts = [];
        if ($active != null) {
            $texts[] = $html->esc($calc->simple_hint($active));
        } elseif ($calc->simple_items($calc->items(triples::CALCULATOR_PRESET)) != []) {
            $texts[] = $html->esc(implode(', ', $labels) . ': ' . $mtr->txt(msg_id::CALCULATOR_OWN_NUMBERS));
        }
        $assumptions = $calc->group(triples::CALCULATOR_ASSUMPTION);
        if ($calc->simple_hint($assumptions) != '') {
            $texts[] = $html->esc($calc->simple_label($assumptions)) . ': '
                . $this->calculator_text($calc->simple_hint($assumptions), $dbo, $dto, $lst, [], $msg);
        }
        return $texts == [] ? '' : $html->div($html->p(implode(' ', $texts)), styles::CALC_NOTES);
    }

    /**
     * @param phrase $item the item of the slider e.g. new NPP input WACC
     * @param phrase $phr the phrase of the item e.g. WACC
     * @param sandbox_value $val the value that the slider shows
     * @param data_object $dto the request cache with the step of the slider
     * @param user_message $msg to report a problem of the phrase types
     * @return string the number with the decimals of the step or, if it has more, its own, and the unit e.g. "5.0 %"
     */
    private function slider_text(
        phrase        $item,
        phrase        $phr,
        sandbox_value $val,
        data_object   $dto,
        user_message  $msg
    ): string
    {
        $num = (float)$this->field_shown($val->number(), $val, $msg);
        $step = (float)$this->field_shown($this->item_property($item, $phr, triples::FIELD_STEP, $dto), $val, $msg);
        $decimals = max(array_map(
            fn(float $number) => $this->shown_decimals($number, number_format::NOISE_DECIMALS), [$num, $step]));
        $unit = $this->field_unit_text($val, $msg);
        return $this->calculator_fixed_number($num, $decimals)
            . ($unit == '' ? '' : sandbox_value::UNIT_SEPARATOR . $unit);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param value_list $lst the values and the results of the page
     * @param data_object $dto the request cache with the decimals of the rows
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the table with the numbers like on the full page, empty without a simple row
     */
    private function simple_table(
        calculator   $calc,
        word|triple  $dbo,
        value_list   $lst,
        data_object  $dto,
        user_message $msg
    ): string
    {
        $html = new html_base();
        // the scenario of the page and the one to compare with, but not their difference
        $cols = array_slice(array_values(array_filter($calc->columns($calc->items(triples::CALCULATOR_RESULT_COLUMN)),
            fn(array $col) => !$calc->is_difference($col[calculator::COLUMN_PHRASE]))), 0, 2);
        $grps = $calc->items(triples::CALCULATOR_ROW_GROUP);
        $vals = $this->calculation_table_values($calc, $dbo, $cols, $grps, $lst, $msg);
        $fmts = $this->calculator_formats(
            array_merge(...array_values($vals)), true, $this->calculator_digits(words::DEFAULT), $msg);
        $rows = '';
        foreach ($grps as $g => $grp) {
            // with the index of the row in the full table, because the numbers of all rows set the format
            foreach ($calc->simple_items($calc->sub_items($grp, verbs::HAS)) as $r => $row) {
                $decimals = [];
                foreach ($cols as $c => $col) {
                    $cell = $calc->cell_item($row, $col[calculator::COLUMN_PHRASE]);
                    $decimals[$c] = $this->calculator_cell_decimals($calc, $row, $cell, $col, $dto->val_lst);
                }
                $form = $calc->unit_form($row, $grp);
                $txt = $this->simple_cell_text($vals[$g][$r] ?? [], $fmts, $decimals, $form, $msg);
                $rows .= $html->block(html_base::TR, $html->block(html_base::TD, $html->esc($calc->simple_label($row)))
                    . $html->block(html_base::TD, $html->esc($txt), styles::CALC_NUMBER . ' ' . styles::CALC_NUM));
            }
        }
        return $rows == '' ? '' : $html->block(html_base::TABLE, $html->block(html_base::TBODY, $rows));
    }

    /**
     * @param array $cells per scenario the number of the row or null
     * @param array $fmts per scenario and unit name the format of the numbers (calculator_formats)
     * @param array $decimals per scenario the decimals that the row sets, null for the decimals of the format
     * @param string $unit_form the form of the unit that the row sets, '' for the default
     * @param user_message $msg to report a problem of the phrase types
     * @return string both numbers with a shared unit only once e.g. "4.5 instead of 7.5 TWh", or the only number
     */
    private function simple_cell_text(
        array        $cells,
        array        $fmts,
        array        $decimals,
        string       $unit_form,
        user_message $msg
    ): string
    {
        global $mtr;
        $numbers = [];
        $units = [];
        foreach ($cells as $c => $val) {
            if ($val != null and !$val->is_null()) {
                $fmt = clone $fmts[$c][$this->unit_name($val, $msg)];
                $fmt->decimals = $decimals[$c] ?? $fmt->decimals;
                $number = $this->calculator_cell_text($val, $fmt, false, $msg, $decimals[$c], $unit_form);
                $text = $this->calculator_cell_text($val, $fmt, true, $msg, $decimals[$c], $unit_form);
                $numbers[] = $number;
                $units[] = substr($text, strlen($number));
            }
        }
        if (count($units) == 2 and $units[0] == $units[1]) {
            $units[0] = '';
        }
        $texts = array_map(fn(string $number, string $unit) => $number . $unit, $numbers, $units);
        return implode(' ' . $mtr->txt(msg_id::CALCULATOR_INSTEAD_OF) . ' ', $texts);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param value_list $lst the values and the results of the page
     * @param user_message $msg to report a problem of the load
     * @return string the html code of the state in one line without the meter, empty without a simple verdict
     */
    private function simple_verdict(
        calculator   $calc,
        word|triple  $dbo,
        data_object  $dto,
        value_list   $lst,
        user_message $msg
    ): string
    {
        $html = new html_base();
        $grp = $calc->group(triples::CALCULATOR_VERDICT);
        $states = $calc->simple_label($grp) == '' ? [] : $calc->sub_items($grp, verbs::HAS);
        $verdict = $states == [] ? null : $this->calculator_verdict_state($calc, $dbo, $dto, $lst, $msg);
        $result = '';
        if ($verdict != null and count($states) >= 3) {
            [, $idx] = $verdict;
            $result = $html->div($html->p($html->esc($calc->simple_label($grp)))
                . $html->block(html_base::P, $html->esc($calc->simple_label($states[$idx])), styles::CALC_HEADLINE),
                styles::CALC_VERDICT . ' ' . self::CALC_VERDICT_STATES[$idx]);
        }
        return $result;
    }

    /**
     * a scenario of a page: the page calculated with the numbers of a preset in place of the numbers of its fields,
     * e.g. each preset of the Swiss NPP vote in the editor pdf; afterward each number has its number before again
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase $item the preset item of the page e.g. the optimistic case
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page, whose numbers are the same again afterward
     * @param Closure $show gives the html code of the page while it has the numbers of the preset
     * @param user_message $msg to report a problem of the calculation
     * @return string the html code that $show gives, empty if the preset sets no field of the page
     */
    function calculator_scenario(
        calculator   $calc,
        phrase       $item,
        word|triple  $dbo,
        data_object  $dto,
        Closure      $show,
        user_message $msg
    ): string
    {
        $result = '';
        $preset = $calc->item_phrase($item);
        $changes = [];
        if ($preset != null) {
            foreach ($this->preset_values($calc, $preset, $dto, $msg) as [$phr, $val]) {
                $field = $this->calculator_value($phr, $dbo, $dto, $msg);
                if ($field != null) {
                    $changes[] = [$field, $val->number()];
                }
            }
        }
        if ($changes != []) {
            $result = $this->calculated_with($changes, $this->values_and_results($dto, $msg), $dto, $show, $msg);
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase|null $preset the phrase of the preset e.g. bull case, null if the preset item has none
     * @param data_object $dto the request cache with the values of the preset
     * @param html_base $html the html builder of the page that formats the numbers
     * @param user_message $msg to report a problem of the phrase types
     * @return string the numbers of the preset as url vars behind the page url e.g. "&sc=0&n-5371=4.2", which ask for
     *                the page of the server, because the page of the browser does not read the numbers of the url
     */
    private function calculator_preset_query(
        calculator   $calc,
        ?phrase      $preset,
        data_object  $dto,
        html_base    $html,
        user_message $msg
    ): string
    {
        $url_vars = [url_var::JAVASCRIPT => url_var::FALSE];
        $values = $preset == null ? [] : $this->preset_values($calc, $preset, $dto, $msg);
        foreach ($values as [$phr, $val]) {
            $shown = $this->field_shown($val->number(), $val, $msg);
            $url_vars[url_var::NUMERIC_VALUE . $phr->id()] = $html->number_value($shown);
        }
        return url_var::ADD . http_build_query($url_vars);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase $preset the phrase of the preset e.g. bull case
     * @param data_object $dto the request cache with the values of the preset
     * @param user_message $msg to report a problem of the phrase types or an ambiguous number of the preset
     * @return array per number field of the inputs and the assumptions that the preset sets its phrase and the value
     *               of the preset, e.g. the construction cost and the 5'000 CHF/kW of the ETH low scenario
     */
    private function preset_values(calculator $calc, phrase $preset, data_object $dto, user_message $msg): array
    {
        $result = [];
        foreach ($this->number_items($calc, $dto, $msg) as [, $phr]) {
            // the fewest phrases like cellEntry of calculator_json.js, because a source may repeat the number
            $val = $this->calculator_result([$preset, $phr], $dto->val_lst, $msg);
            if ($val != null) {
                $result[] = [$phr, $val];
            }
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param data_object $dto the request cache with the field triples
     * @param user_message $msg to report a problem of the phrase types
     * @return array per input and assumption that is shown as a number field the item and its phrase
     */
    private function number_items(calculator $calc, data_object $dto, user_message $msg): array
    {
        $result = [];
        $items = [...$calc->items(triples::CALCULATOR_INPUT), ...$calc->items(triples::CALCULATOR_ASSUMPTION)];
        foreach ($items as $item) {
            $phr = $this->preset_field_phrase($calc, $item, $dto, $msg);
            if ($phr != null) {
                $result[] = [$item, $phr];
            }
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase $item an input or an assumption of the page
     * @param data_object $dto the request cache with the field triples
     * @param user_message $msg to report a problem of the phrase types
     * @return phrase|null the phrase of the item if it is shown as a number field (calculator_fields), which a preset
     *                     can set, null for a read only, a repeated, a checkbox or a selector field
     */
    private function preset_field_phrase(calculator $calc, phrase $item, data_object $dto, user_message $msg): ?phrase
    {
        $result = null;
        $phr = $calc->item_phrase($item);
        $type = $phr == null ? '' : $this->field_type($phr, $dto, $msg);
        if ($phr != null
            and !$calc->has_flag($item, triples::CALCULATOR_READ_ONLY)
            and !$calc->has_flag($item, triples::CALCULATOR_REPEAT)
            and $type != triples::CALCULATOR_CHECKBOX
            and $type != triples::FIELD_PHRASE_SELECTOR_TYPE) {
            $result = $phr;
        }
        return $result;
    }

    /**
     * @param int $phr_id the phrase id of the page, which is negative for a triple
     * @return string the url of the pdf report of the page with the user
     */
    function calculator_report_url(int $phr_id): string
    {
        $html = new html_base();
        $msk = html_base::view_for_url(views::CALCULATOR);
        $url = [url_var::MASK => $msk, url_var::ID => $phr_id, url_var::REPORT => url_var::TRUE];
        return $html->url_with_user($html->page_url($url));
    }

    /**
     * the check table of a calculator: a row per value with the word expected with the expected number, the number
     * with the same phrases without expected and if the two are the same; a missing number differs
     *
     * @param calculator $calc the calculator reader of the page
     * @param value_list $lst the values and the results of the page (calculator_numbers)
     * @param data_object $dto the request cache with the sources of the expected values
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the section with the table or an empty string if the page has no check
     */
    function calculator_check(calculator $calc, value_list $lst, data_object $dto, user_message $msg): string
    {
        global $mtr;
        $html = new html_base();
        $grp = $calc->group(triples::CALCULATOR_CHECK);
        // the source of an expected value is the sub text of its row
        $this->add_sources($lst->lst(), $dto, $msg);
        $rows = [];
        foreach ($grp == null ? [] : $lst->lst() as $val) {
            if ($val instanceof value and in_array(words::EXPECTED, $val->phr_lst()->names())) {
                $label = $val->get_description() ?: implode(', ', $val->phr_lst()->names());
                // with the id, because two values can have the same description
                $rows[$label . ' ' . $val->id()] = $this->calculator_check_row($label, $val, $lst, $msg);
            }
        }
        $result = '';
        if ($rows != []) {
            ksort($rows);
            $head = $html->block(html_base::TH, $html->esc($mtr->txt(msg_id::CALCULATOR_CHECK_VALUE)));
            foreach ([msg_id::CALCULATOR_CHECK_EXPECTED, msg_id::CALCULATOR_CHECK_CALCULATED, msg_id::CALCULATOR_CHECK_STATUS] as $txt_id) {
                $head .= $html->block(html_base::TH, $html->esc($mtr->txt($txt_id)), styles::CALC_NUMBER);
            }
            $table = $this->calculator_table($head, implode('', $rows)) . $this->calculator_table_hint($calc, $grp);
            $result = $html->details($html->esc($calc->own_label($grp)), $table);
        }
        return $result;
    }

    /**
     * @param string $label the label of the row
     * @param value $exp the expected value
     * @param value_list $lst the values and the results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the row of the check table
     */
    private function calculator_check_row(string $label, value $exp, value_list $lst, user_message $msg): string
    {
        global $mtr;
        $html = new html_base();
        $is_exp = fn(phrase $phr) => $phr->name() == words::EXPECTED;
        $phr_lst = $exp->phr_lst()->lst();
        $other = array_filter($phr_lst, fn(phrase $phr) => !$is_exp($phr));
        $got = $this->calculator_general_value($other, $lst, $msg, [], true);
        // a number that is missing differs and has no text, also an expected value without a number
        $got_num = $got?->number();
        $exp_num = $exp->number();
        $same = ($got_num !== null and $exp_num !== null and $this->calculator_check_same($got_num, $exp_num));
        $status = $mtr->txt($same ? msg_id::CALCULATOR_CHECK_MATCH : msg_id::CALCULATOR_CHECK_DIFFERS);
        $src = $exp->src?->name() ?? '';
        $first = $html->esc($label) . ($src == '' ? '' : $html->span($html->esc($src), styles::CALC_SUB));
        $got_txt = $got_num === null ? '' : $this->calculator_cell_text($got, new number_format(), false, $msg);
        $exp_txt = $exp_num === null ? '' : $this->calculator_cell_text($exp, new number_format(), false, $msg);
        $got_id = '';
        $status_id = '';
        if ($got_num !== null) {
            $got_id = $this->calculator_cell_id($got);
            $this->cell_plan[$got_id] = $this->calculator_cell_format($got, new number_format(), false, false, $msg);
        }
        // without an expected number the status stays the same, so the script has nothing to update
        if ($got_num !== null and $exp_num !== null) {
            $status_id = $got_id . self::CALC_CHECK_STATUS_SUFFIX;
            $this->check_plan[] = [
                self::CALC_CHECK_ID => $status_id,
                self::CALC_CELL_NUMBER => $got->html_id(),
                self::CALC_CHECK_EXPECTED => $exp_num,
                self::CALC_CHECK_MATCH => [$mtr->txt(msg_id::CALCULATOR_CHECK_MATCH), styles::CALC_STATUS_OK],
                self::CALC_CHECK_DIFFERS => [$mtr->txt(msg_id::CALCULATOR_CHECK_DIFFERS), styles::CALC_STATUS_FAIL],
            ];
        }
        $cells = $html->block(html_base::TD, $html->esc($exp_txt), styles::CALC_NUMBER)
            . $html->block(html_base::TD, $html->esc($got_txt), styles::CALC_NUMBER, $got_id)
            . $html->block(html_base::TD, $html->span($html->esc($status), $same ? styles::CALC_STATUS_OK : styles::CALC_STATUS_FAIL), styles::CALC_NUMBER, $status_id);
        return $this->calculator_row($first, $cells, false);
    }

    /**
     * @param float $got the calculated number of a check row
     * @param float $expected the expected number of the check row
     * @return bool true if the numbers differ only by the float noise of a calculation
     */
    function calculator_check_same(float $got, float $expected): bool
    {
        return abs($got - $expected) <= self::CALC_CHECK_TOLERANCE * max(1, abs($got), abs($expected));
    }

    /**
     * a section with a diagram per detail table column with the flag calculator diagram: the numbers of the column along the rows of its table
     *
     * @param calculator $calc the calculator reader of the page
     * @param value_list $lst the values and the results of the page (calculator_numbers)
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the sections or an empty string if the page has no diagram
     */
    function calculator_diagrams(calculator $calc, value_list $lst, user_message $msg): string
    {
        $result = '';
        foreach ($calc->items(triples::CALCULATOR_DETAIL_TABLE) as $tbl) {
            foreach ($calc->sub_items($tbl, verbs::HAS) as $col) {
                $title = $calc->diagram_title($col);
                $tbl_phr = $calc->item_phrase($tbl);
                if ($title != '' and $tbl_phr != null) {
                    $rows = $this->ranked_rows($calc, $tbl, $tbl_phr, $lst, $msg);
                    $result .= $this->calculator_diagram($calc, $col, $title, $rows, $lst, $msg);
                }
            }
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase $col the column with the diagram
     * @param string $title the summary of the section of the diagram
     * @param phrase[] $rows the rows of the table of the column
     * @param value_list $lst the values and the results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the section, empty with less than two rows that have a number of every line
     */
    private function calculator_diagram(calculator $calc, phrase $col, string $title, array $rows, value_list $lst, user_message $msg): string
    {
        global $mtr;
        $html = new html_base();
        $fmt = new number_format();
        $fmt->decimals = 2;
        $lines = [];
        foreach ($calc->diagram_lines($col) as [$flt, $colour, $label]) {
            $vals = [];
            foreach ($rows as $row) {
                $val = $this->calculator_general_value([$row, $calc->item_phrase($col), $flt], $lst, $msg, [], true);
                if ($val != null) {
                    $vals[$row->name()] = $val;
                }
            }
            $lines[] = [$vals, $colour, $label];
        }
        $names = array_map('strval', array_keys(array_intersect_key(...array_column($lines, 0))));
        $result = '';
        if (count($names) > 1) {
            $id = self::CALC_DIAGRAM_ID . count($this->diagram_plan);
            $svg_lines = [];
            $plan = [];
            $legend = '';
            $all = [];
            foreach ($lines as $pos => [$vals, $colour, $label]) {
                $nums = array_map(fn($name) => $vals[$name]->number(), $names);
                $all = [...$all, ...$nums];
                $unit = $this->unit_name($vals[end($names)], $msg);
                $unit_txt = $unit == '' ? '' : ' ' . $unit;
                $titles = array_map(fn($name) => $label . ', ' . $name . ': ', $names);
                $svg_lines[] = [$nums, $colour, array_map(fn($txt, $num) => $txt . $fmt->text($num) . $unit_txt, $titles, $nums)];
                $final = $label . ' ' . $mtr->txt(msg_id::CALCULATOR_DIAGRAM_FINAL) . ' ';
                $text_id = $id . self::CALC_DIAGRAM_LEGEND_SUFFIX . $pos;
                $legend .= $html->span($html->span(self::CALC_DIAGRAM_MARK, $colour) . ' '
                    . $html->block(self::CALC_DIAGRAM_TEXT_TAG, $html->esc($final . $fmt->text(end($nums)) . $unit_txt), '', $text_id));
                $plan[] = [
                    self::CALC_DIAGRAM_LABEL => $final,
                    self::CALC_DIAGRAM_UNIT => $unit_txt,
                    self::CALC_DIAGRAM_TITLES => $titles,
                    self::CALC_DIAGRAM_NUMBERS => array_map(fn($name) => $vals[$name]->html_id(), $names),
                ];
            }
            $this->diagram_plan[] = [self::CALC_CHECK_ID => $id, self::CALC_DIAGRAM_LINES => $plan];
            $max = new number_format()->text(max(1, ...array_map('abs', $all)));
            $svg = $html->line_diagram($svg_lines, $names[0], end($names), $max);
            $body = $html->div($svg, styles::CALC_CHART, $id) . $html->div($legend, styles::CALC_LEGEND);
            $result = $html->details($html->esc($title), $body);
        }
        return $result;
    }

    /**
     * the notes of a calculator: per item of the list the label in bold in front of the description
     *
     * @param calculator $calc the calculator reader of the page
     * @param bool $plain true for only the notes without a label, which are shown with the formula descriptions, false for the collapsed section of the notes with a label
     * @return string the html code of the section with the notes or an empty string if the page has none
     */
    function calculator_notes(calculator $calc, bool $plain = false): string
    {
        $html = new html_base();
        $notes = '';
        foreach ($calc->items(triples::CALCULATOR_NOTE) as $note) {
            $notes .= $html->p($html->bold($html->esc($calc->label($note))) . ' ' . $html->esc($note->get_description()));
        }
        $result = '';
        $summary = $calc->own_label($calc->group(triples::CALCULATOR_NOTE));
        if ($notes != '' and $summary == '' and $plain) {
            // without a label the notes are shown with the descriptions of the formulas
            $result = $notes;
        } elseif ($notes != '' and $summary != '' and !$plain) {
            $result = $html->details($html->esc($summary), $html->div($notes, styles::CALC_NOTES));
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase $tbl the item of the table
     * @param phrase $tbl_phr the phrase of the table e.g. split walk
     * @param value_list $lst the values and the results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return phrase[] the row phrases of the table, by the biggest number of the phrase that the table "is ranked by" if it has one, a tie in the order of the follower chain;
     *                  only the rows with a number of the page, because a leaf of the "is a" tree can be a class that
     *                  nothing is yet, e.g. alternative investment, which another file declares as a kind of stock
     */
    function ranked_rows(calculator $calc, phrase $tbl, phrase $tbl_phr, value_list $lst, user_message $msg): array
    {
        $leaves = $calc->row_phrases($tbl_phr);
        // each leaf searches all numbers of the page, so a long list of leaves names itself in the test log
        $result = array_values(array_filter($leaves, function (phrase $row) use ($lst, $msg, $tbl_phr): bool {
            $this->step_progress(self::STEP_CALC_DETAILS,
                fn() => 'table "' . $tbl_phr->name() . '": row "' . $row->name() . '"');
            return $this->has_numbers($row, $lst, $msg);
        }));
        $rank = $calc->sub_items($tbl, verbs::RANK)[0] ?? null;
        $rank_phr = $calc->item_phrase($rank);
        if ($rank_phr != null) {
            // usort keeps the order of a tie
            $ranks = array_map(fn(phrase $row) => $this->rank_number($row, $rank_phr, $lst, $msg), $result);
            // sorted by the position, because a list of the rows would mix up the rows when the numbers are sorted
            $order = array_keys($ranks);
            usort($order, fn(int $a, int $b) => $ranks[$b] <=> $ranks[$a]);
            $result = array_map(fn(int $pos) => $result[$pos], $order);
        }
        return $result;
    }

    /**
     * @param phrase $row the phrase of a row e.g. LISP
     * @param phrase $rank_phr the phrase that the table is ranked by e.g. lot value in CHF
     * @param value_list $lst the values and the results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return float the one stored value of the row, else its one result; a row without one number is the last row
     */
    function rank_number(phrase $row, phrase $rank_phr, value_list $lst, user_message $msg): float
    {
        // called per row and searches all numbers of the page twice, so it names itself in the test log
        $this->step_progress(self::STEP_CALC_DETAILS,
            fn() => 'rank of row "' . $row->name() . '" by "' . $rank_phr->name() . '"');
        $val = $this->calculator_general_value([$row, $rank_phr], $lst, $msg);
        $results = array_filter($lst->lst(), fn($res) => $res instanceof result and $this->has_all_phrases($res, [$row, $rank_phr], $msg));
        $result = $val?->number();
        if ($val == null and count($results) == 1) {
            $result = reset($results)->number();
        }
        return $result ?? -INF;
    }

    /**
     * the text of a column with the flag calculator phrase column: the phrase of a stored number with a source
     * of the row that is a column phrase, because e.g. a calculated deviation of a EUR bond is in CHF
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase|null $row_phr the phrase of the row e.g. BundDE30
     * @param array $cols the columns of the table (calculator::columns)
     * @param value_list $lst the values and the results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return array per phrase column its text e.g. EUR
     */
    function calculator_phrase_cells(calculator $calc, ?phrase $row_phr, array $cols, value_list $lst, user_message $msg): array
    {
        $result = [];
        foreach ($cols as $c => [, $col_phr, , , , $is_phrase]) {
            if ($is_phrase and $row_phr != null and $col_phr != null) {
                $kinds = array_map(fn(phrase $phr) => $phr->name(), $calc->kinds($col_phr));
                $found = [];
                foreach ($lst->lst() as $val) {
                    if ($val instanceof value and $val->has_external_source() and $this->value_has_phrase($val, $row_phr, $msg)) {
                        $found = [...$found, ...array_intersect($val->phr_lst()->names(), $kinds)];
                    }
                }
                sort($found);
                $result[$c] = $found[0] ?? '';
            }
        }
        return $result;
    }

    /**
     * the sources of a calculator page as a numbered list in the order of their first use, so
     * that the [n] of a hint names the entry of the list
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param user_message $msg to report a problem of the load
     * @param data_object $dto the request cache with the values and the sources of the page
     * @return string the html code of the sources with the heading or an empty string if no value has a source
     */
    function calculator_sources(calculator $calc, word|triple $dbo, user_message $msg, data_object $dto): string
    {
        global $mtr;
        $html = new html_base();
        $items = '';
        foreach ($this->calculator_source_ids($calc, $dbo, $dto, $msg) as $src) {
            // the link escapes the name itself
            $name = $src->name();
            $items .= $html->list_item($src->url() == null ? $html->esc($name) : $html->ref($src->url(), $name));
        }
        $result = '';
        if ($items != '') {
            $result = $html->div($html->block(html_base::H2, $html->esc($mtr->txt(msg_id::CALCULATOR_SOURCES)))
                . $html->block(html_base::OL, $items), styles::CALC_SOURCES);
        }
        return $result;
    }

    /**
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache of the page
     * @param user_message $msg to report a problem of the load or a stored result that differs
     * @return value_list the values and the results of the page, each result checked once by the
     *                    calculation of the page, so that a stored result that differs is reported once
     */
    function calculator_numbers(word|triple $dbo, data_object $dto, user_message $msg): value_list
    {
        $this->add_phrase_results($dto, $dbo->phrase(), $msg);
        $lst = $this->values_and_results($dto, $msg);
        // each calculation is a step of its own in the url to html time of the page, so that a delay can be seen
        $this->html_step(self::STEP_CALC_CHECK, fn() => $this->check_results($lst, $dto, $msg));
        $copied = $this->html_step(self::STEP_CALC_COPIES, fn() => $this->add_instance_results($dbo, $lst, $dto, $msg));
        // the results over all instances again, so that they include the results of an instance without stored ones
        if ($copied) {
            $this->html_step(self::STEP_CALC_CHECK, fn() => $this->check_results($lst, $dto, $msg));
        }
        return $lst;
    }

    /**
     * the results of each instance of a repeated input that has none, e.g. a child that the save has added, which
     * nothing calculates in the backend: the results of the first instance with results for the instance, calculated
     * with the numbers of the page, like the page script does (calculator_json.js addMissingInstanceResults)
     *
     * @param word|triple $dbo the phrase of the page
     * @param value_list $lst (in/out) the values and the results of the page, to which the copies are added
     * @param data_object $dto the request cache of the page with the formulas
     * @param user_message $msg to report a copy that the page cannot calculate
     * @return bool true if a result has been copied, so that the results over all instances are calculated again
     */
    private function add_instance_results(word|triple $dbo, value_list $lst, data_object $dto, user_message $msg): bool
    {
        $calc = new calculator($dbo->phrase(), $dto->phr_lst, $dto->val_lst);
        $frm_lst = $dto->formula_list();
        $copies = [];
        foreach ($calc->repeated_phrases() as $rep) {
            $instances = $calc->kinds($rep);
            $with_results = array_values(array_filter($instances, fn(phrase $ins) => $this->has_results($ins, $lst)));
            $template = $with_results[0] ?? null;
            foreach ($instances as $ins) {
                if ($template != null and !$this->has_results($ins, $lst)) {
                    $copies = [...$copies, ...$this->instance_results($template, $ins, $lst, $frm_lst)];
                }
            }
        }
        // only with copies, because their calculation calculates all stored results of the page again
        if ($copies != []) {
            $this->calculate_copies($copies, $lst, $dto, $frm_lst, $msg);
        }
        return $copies != [];
    }

    /**
     * @param phrase $ins an instance of a repeated input e.g. third child portfolio
     * @param value_list $lst the values and the results of the page
     * @return bool true if a result of the page names the instance
     */
    private function has_results(phrase $ins, value_list $lst): bool
    {
        return array_any($lst->lst(), fn($val) => $val instanceof result and $val->phr_lst()->has_id((string)$ins->id()));
    }

    /**
     * @param phrase $template the first instance with results e.g. first child portfolio
     * @param phrase $ins the instance without results
     * @param value_list $lst the values and the results of the page
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @return result[] the results of the template for the instance without a number and without a database id:
     *                  the instance in the phrases and in the context instead of the template, without a result whose
     *                  formula names the template (calculator_json.js copyResults)
     */
    private function instance_results(phrase $template, phrase $ins, value_list $lst, formula_list $frm_lst): array
    {
        $result = [];
        foreach ($lst->lst() as $res) {
            $of_template = ($res instanceof result and $res->phr_lst()->has_id((string)$template->id()));
            if ($of_template and !$this->formula_names($res, $template, $frm_lst)) {
                $copy = clone $res;
                $copy->set_id(0);
                $copy->number = null;
                $copy->grp = $this->replaced_group($res->grp, $template, $ins);
                $copy->src_grp = $res->src_grp == null ? null : $this->replaced_group($res->src_grp, $template, $ins);
                $result[] = $copy;
            }
        }
        return $result;
    }

    /**
     * @param result $res a result of the page
     * @param phrase $phr e.g. the first instance of a repeated input
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @return bool true if the formula of the result has the phrase as an operand name
     */
    private function formula_names(result $res, phrase $phr, formula_list $frm_lst): bool
    {
        $frm_id = $res->frm?->id() ?? 0;
        $usr_txt = $frm_lst->has_id((string)$frm_id) ? $frm_lst->get($frm_id)->get_usr_text() : '';
        return str_contains($usr_txt, chars::TERM_DELIMITER . $phr->name() . chars::TERM_DELIMITER);
    }

    /**
     * @param group $grp the phrases of a result or of its context
     * @param phrase $from the phrase that is replaced e.g. first child portfolio
     * @param phrase $to the phrase in its place e.g. third child portfolio
     * @return group a new group with the phrases of the group in their order
     */
    private function replaced_group(group $grp, phrase $from, phrase $to): group
    {
        $result = new group();
        $result->set_lst(array_map(fn(phrase $phr) => $phr->id() == $from->id() ? $to : $phr, $grp->lst()));
        return $result;
    }

    /**
     * calculate the copied results with the fresh numbers of the stored results, like the page script and the backend
     * calculate them, because a stored number can lack the float noise that decides a tie, e.g. the rounded count of
     * SCHP (decision of 2026-11-27); the fresh numbers are in a list of their own, so that the page shows the stored ones
     *
     * @param result[] $copies the copied results without a number
     * @param value_list $lst (in/out) the values and the results of the page, to which the copies are added
     * @param data_object $dto the request cache of the page with the follower chains
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @param user_message $msg to report the copies whose operands the page does not have
     * @return void
     */
    private function calculate_copies(array $copies, value_list $lst, data_object $dto, formula_list $frm_lst, user_message $msg): void
    {
        $calc = $this->page_calc($dto);
        $prior = $this->prior_names($dto);
        [$ops, $fresh, $stored] = $this->fresh_operands($lst);
        foreach ($copies as $res) {
            // in the lists before the first calculation, so that an operand selects the copy and never, while the
            // copy is not calculated yet, another number of the page e.g. the sum over all children
            $lst->add_obj($res, true);
            $ops->add_obj($res, true);
        }
        $open = [...$fresh, ...$copies];
        $count = -1;
        $rounds = 0;
        $start = microtime(true);
        // a stored result that the page cannot calculate keeps its stored number, like in the page script, which can
        // make the results that use it calculable, so the calculation is repeated until nothing changes
        while ($open != [] and count($open) != $count) {
            $count = count($open);
            $rounds++;
            $open = $this->calculated_in_rows($open, $ops, $calc, $frm_lst, $prior, $rounds);
            $open = $this->with_stored_numbers($open, $stored);
        }
        // the counts that explain the time of the step "calculator copies", e.g. many rounds or many open results
        log_debug(count($copies) . ' copies with ' . count($fresh) . ' fresh results of ' . $ops->count()
            . ' numbers calculated in ' . $rounds . ' rounds and ' . round(microtime(true) - $start, 3)
            . ' seconds, ' . count($open) . ' copies open', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
        if ($open != []) {
            $msg->add_finding_with_vars(msg_id::CALCULATOR_INSTANCE_RESULTS_MISSING, [
                msg_id::VAR_NAME_LIST => implode(', ', array_map(fn(result $res) => $res->name(), $open))
            ]);
        }
    }

    /**
     * @param value_list $lst the values and the stored results of the page
     * @return array the list of the operands of the copies: the values and a fresh copy of each stored result without
     *               a number and without a database id, so that it is a missing operand until it is calculated
     *               (formula_calc::is_open_copy); the fresh copies; and per fresh copy its database id and its stored
     *               number by its object id
     */
    private function fresh_operands(value_list $lst): array
    {
        $ops = new value_list();
        $fresh = [];
        $stored = [];
        foreach ($lst->lst() as $val) {
            if ($val instanceof result) {
                $copy = clone $val;
                $copy->set_id(0);
                $copy->number = null;
                $stored[spl_object_id($copy)] = [$val->id(), $val->number()];
                $fresh[] = $copy;
                $ops->add_obj($copy, true);
            } else {
                $ops->add_obj($val, true);
            }
        }
        return [$ops, $fresh, $stored];
    }

    /**
     * calculate results row by row in the "is follower of" chain, because a result can use another one, which is a
     * number only once it is calculated: a walk row the row before, and within a row e.g. the rounded count the target
     * quantity; so the results of a row are calculated in passes until none more, together with the results of the
     * rows before that are still open; the results without a row are calculated once before the first row, e.g. the
     * count of the children that every split count uses, and the open ones again after the last row, e.g. a sum over
     * all rows, because otherwise a row that uses such a result would wait for the last row
     *
     * @param result[] $open the results that have no number yet, already in the list of the operands
     * @param value_list $ops the values and the results that the calculation uses
     * @param formula_calc $calc the calculation of the page
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @param array $prior per phrase name the name of the phrase before it (prior_names)
     * @param int $round the number of the calculation over all copies, for the progress line of the test log
     * @return result[] the results that are still open, because one of their operands has no number yet
     */
    private function calculated_in_rows(
        array        $open,
        value_list   $ops,
        formula_calc $calc,
        formula_list $frm_lst,
        array        $prior,
        int          $round
    ): array
    {
        $by_row = [];
        foreach ($open as $res) {
            $by_row[$this->chain_depth($res, $prior)][] = $res;
        }
        // the results without a row first, so that a row never waits for one that does not use the rows
        $result = $this->calculated_open($by_row[PHP_INT_MAX] ?? [], $ops, $calc, $frm_lst, $round);
        unset($by_row[PHP_INT_MAX]);
        ksort($by_row);
        foreach ($by_row as $row_results) {
            $result = $this->calculated_open([...$result, ...$row_results], $ops, $calc, $frm_lst, $round);
        }
        return $result;
    }

    /**
     * @param result[] $open the results that are still open after a calculation
     * @param array $stored per fresh copy of a stored result its database id and its stored number by its object id
     *                      (fresh_operands)
     * @return result[] the open copies of an instance; a fresh copy of a stored result gets its stored number and its
     *                  database id back instead, so that it is an operand like the stored result, also without a number
     */
    private function with_stored_numbers(array $open, array $stored): array
    {
        $result = [];
        foreach ($open as $res) {
            $key = spl_object_id($res);
            if (array_key_exists($key, $stored)) {
                [$db_id, $number] = $stored[$key];
                $res->set_id($db_id);
                $res->number = $number;
            } else {
                $result[] = $res;
            }
        }
        return $result;
    }

    /**
     * @param result[] $open the copied results that have no number yet, already in the list of the page
     * @param value_list $lst the values and the results of the page with the copies
     * @param formula_calc $calc the calculation of the page, for which a copy without a number is a missing operand
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @param int $round the number of the calculation over all copies, for the progress line of the test log
     * @return result[] the copies that are still open, because one of their operands has no number yet
     */
    private function calculated_open(
        array        $open,
        value_list   $lst,
        formula_calc $calc,
        formula_list $frm_lst,
        int          $round
    ): array
    {
        $added = true;
        while ($open != [] and $added) {
            $added = false;
            foreach ($open as $key => $res) {
                $this->step_progress(self::STEP_CALC_COPIES, fn() => self::copies_progress($round, $res, count($open)));
                $num = $calc->result($res, $lst, $frm_lst);
                if ($num !== null) {
                    $res->number = $num;
                    unset($open[$key]);
                    $added = true;
                }
            }
        }
        return array_values($open);
    }

    /**
     * @param int $round the number of the calculation over all copies
     * @param result $res the copy that is calculated
     * @param int $open the number of copies that are still open in this pass
     * @return string the detail of the progress line of the step "calculator copies" e.g. 'round 2: "x" (14 open)'
     */
    static function copies_progress(int $round, result $res, int $open): string
    {
        return 'round ' . $round . ': "' . $res->name() . '" (' . $open . ' open)';
    }

    /**
     * @param result $res a result of the page
     * @param array $prior per phrase name the name of the phrase before it (prior_names)
     * @return int the number of rows before the row of the result in its follower chain, PHP_INT_MAX for a result
     *             without a row e.g. a sum over all rows, which uses the rows and is therefore calculated after them
     */
    private function chain_depth(result $res, array $prior): int
    {
        $result = PHP_INT_MAX;
        $names = [...$res->phr_lst()->names(), ...($res->src_grp?->phr_lst()->names() ?? [])];
        foreach ($names as $name) {
            if (array_key_exists($name, $prior) or in_array($name, $prior)) {
                $result = min($result, $this->rows_before($name, $prior));
            }
        }
        return $result;
    }

    /**
     * @param string $name the name of a row e.g. LISN
     * @param array $prior per phrase name the name of the phrase before it (prior_names)
     * @return int the number of rows before it in its follower chain, 0 for the first row
     */
    private function rows_before(string $name, array $prior): int
    {
        $result = 0;
        $seen = [$name];
        $row = $prior[$name] ?? null;
        while ($row !== null and !in_array($row, $seen)) {
            $seen[] = $row;
            $result++;
            $row = $prior[$row] ?? null;
        }
        return $result;
    }

    /**
     * the number of a calculator cell: the value or result with all the phrases of the cell and
     * the fewest other phrases; if the phrases select two different numbers equally, the shown
     * number would depend on the order of the list, so the cell stays empty and the user is told
     *
     * @param array $phrases the phrases that the number must have; null entries are ignored
     * @param value_list $lst the values and results of the page
     * @param user_message $msg to report a problem of the phrase compare or an ambiguous cell
     * @return sandbox_value|null the value or result of the cell or null if the phrases select none or not one number
     */
    function calculator_result(array $phrases, value_list $lst, user_message $msg): ?sandbox_value
    {
        $phrases = array_filter($phrases);
        $best = [];
        foreach ($lst->lst() as $val) {
            if ($this->has_all_phrases($val, $phrases, $msg)) {
                $count = count($val->phr_lst()->names());
                $best_count = count(($best[0] ?? $val)->phr_lst()->names());
                if ($best == [] or $count < $best_count) {
                    $best = [$val];
                } elseif ($count == $best_count) {
                    $best[] = $val;
                }
            }
        }
        $result = $best[0] ?? null;
        if ($result != null and !$this->is_one_number($best)) {
            $msg->add_finding_with_vars(msg_id::CALCULATOR_CELL_AMBIGUOUS, [
                msg_id::VAR_NAME_LIST => implode(', ', array_map(fn($phr) => $phr->name(), $phrases)),
                msg_id::VAR_VALUE_LIST => implode(', ', array_map(fn($val) => $val->number(), $best))]);
            $result = null;
        }
        return $result;
    }

    /**
     * @param sandbox_value $val a value or result of the page
     * @param array $phrases the phrases of a calculator cell
     * @param user_message $msg to report a problem of the phrase compare
     * @return bool true if the number has all the phrases of the cell
     */
    private function has_all_phrases(sandbox_value $val, array $phrases, user_message $msg): bool
    {
        $result = true;
        foreach ($phrases as $phr) {
            if (!$this->value_has_phrase($val, $phr, $msg)) {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * @param phrase $row a row of a table e.g. LISP
     * @param value_list $lst the values and the results of the page
     * @param user_message $msg to report a problem of the phrase compare
     * @return bool true if a value or a result of the page names the row
     */
    private function has_numbers(phrase $row, value_list $lst, user_message $msg): bool
    {
        return array_any($lst->lst(), fn(sandbox_value $val) => $this->value_has_phrase($val, $row, $msg));
    }

    /**
     * @param sandbox_value $val a value or result of the page
     * @param phrase $phr a phrase of a calculator cell
     * @param user_message $msg to report a problem of the phrase compare
     * @return bool true if the number has the phrase, compared once per value object and phrase
     */
    private function value_has_phrase(sandbox_value $val, phrase $phr, user_message $msg): bool
    {
        $key = spl_object_id($val);
        // the same object and not a new one that got the id of a freed object
        if (($this->has_phrase_by_val[$key][0] ?? null) !== $val) {
            $this->has_phrase_by_val[$key] = [$val, []];
        }
        // a phrase without an id is compared by its name, like phrase::is_same
        $phr_key = $phr->id() ?: 'name ' . $phr->name();
        if (!array_key_exists($phr_key, $this->has_phrase_by_val[$key][1])) {
            $this->has_phrase_by_val[$key][1][$phr_key] = $val->has_phrase($phr, $msg);
        }
        return $this->has_phrase_by_val[$key][1][$phr_key];
    }

    /**
     * @param array $vals the values and results that a calculator cell selects equally
     * @return bool true if they all have the same number, so the cell shows the same number whichever is taken
     */
    private function is_one_number(array $vals): bool
    {
        $numbers = array_map(fn($val) => $val->number(), $vals);
        return count(array_unique($numbers, SORT_REGULAR)) == 1;
    }

    /**
     * @param sandbox_value|null $val the number of the cell or null if the page has none
     * @param array $fmts per unit name the format of the cells of the column (see calculator_formats)
     * @param bool $signed true to show the sign of the number as the positive or negative style
     * @param bool $with_unit true to add the unit e.g. in the main table, but not in a detail table whose header names the unit
     * @param user_message $msg to report a problem of the phrase types
     * @param int|null $decimals the decimals that the row sets, null for the decimals of the column
     * @param bool $plus true to show the sign with the plus sign, the style of the sign only for a number that does not round to zero
     * @param string $sub the sub text behind the number e.g. the unit shares
     * @param string $colour the colour style of the column of a detail table, '' for none
     * @param string $unit_form the form of the unit that the row sets e.g. triples::CALCULATOR_UNIT_SHORT, '' for the default
     * @param bool $unit_link true if the unit links to the page of the unit phrase
     * @return string the html code of the number cell, empty if the page has no number
     */
    private function calculator_cell(
        ?sandbox_value $val,
        array          $fmts,
        bool           $signed,
        bool           $with_unit,
        user_message   $msg,
        ?int           $decimals = null,
        bool           $plus = false,
        string         $sub = '',
        string         $colour = '',
        string         $unit_form = '',
        bool           $unit_link = false
    ): string
    {
        $html = new html_base();
        $txt = '';
        $id = '';
        if ($val != null and !$val->is_null()) {
            $fmt = $fmts[$this->unit_name($val, $msg)];
            if ($decimals !== null) {
                $fmt = clone $fmt;
                $fmt->decimals = $decimals;
            }
            $unit_url = ($with_unit and $unit_link) ? $this->unit_url($val, $fmt, $msg) : '';
            if ($unit_url == '') {
                $txt = $html->esc($this->calculator_cell_text($val, $fmt, $with_unit, $msg, $decimals, $unit_form));
            } else {
                // the number without the unit, because the unit is the link to its page
                $unit_txt = $this->calculator_cell_unit($val, $fmt, true, $msg, $unit_form);
                $txt = $html->esc($this->calculator_cell_text($val, $fmt, false, $msg, $decimals))
                    . sandbox_value::UNIT_SEPARATOR . $html->ref($unit_url, $unit_txt);
            }
            $shown = $this->calculator_cell_shown($val, $fmt, $msg, $decimals);
            if ($signed) {
                $txt = $html->span($txt, $shown < 0 ? styles::CALC_NEGATIVE : styles::CALC_POSITIVE);
            } elseif ($plus) {
                $txt = $html->span(($shown > 0 ? '+' : '') . $txt,
                    $shown > 0 ? styles::CALC_POSITIVE : ($shown < 0 ? styles::CALC_NEGATIVE : ''));
            }
            if ($sub != '') {
                $txt .= $html->span($html->esc($sub), styles::CALC_SUB);
            }
            $id = $this->calculator_cell_id($val);
            $this->cell_plan[$id] = $this->calculator_cell_format($val, $fmt, $signed, $with_unit, $msg, $decimals, $unit_form);
            $this->cell_plan[$id][self::CALC_CELL_PLUS] = $plus;
            $this->cell_plan[$id][self::CALC_CELL_SUB] = $sub;
            // only for a linked unit, so that the plan of a page without one stays as it is
            if ($unit_url != '') {
                $this->cell_plan[$id][self::CALC_CELL_UNIT_URL] = $unit_url;
            }
        }
        return $html->block(html_base::TD, $txt, trim(styles::CALC_NUMBER . ' ' . $colour), $id);
    }

    /**
     * @param sandbox_value $val the number of the cell
     * @param number_format $fmt the unit and the decimals that the column shows the numbers of this unit with
     * @param bool $with_unit true to add the unit behind the number
     * @param user_message $msg to report a problem of the phrase types
     * @param int|null $pct_decimals the decimals of a percent that the row sets, null for the percent decimals of the user
     * @param string $unit_form the form of the unit that the row sets e.g. triples::CALCULATOR_UNIT_SHORT, '' for the default
     * @return string the text of the cell e.g. "10.5 t" for 10'482 kg in a column of tonnes
     */
    function calculator_cell_text(
        sandbox_value $val,
        number_format $fmt,
        bool          $with_unit,
        user_message  $msg,
        ?int          $pct_decimals = null,
        string        $unit_form = ''
    ): string
    {
        global $ui_sys;
        $dec_point = $ui_sys?->cfg?->dec_point() ?? shared_config::DEFAULT_DEC_POINT;
        $thousand_sep = $ui_sys?->cfg?->thousand_sep() ?? shared_config::DEFAULT_THOUSAND_SEP;
        if ($val->is_percent($msg) and $pct_decimals !== null) {
            $result = number_format($val->number() * 100, $pct_decimals, $dec_point, $thousand_sep);
            $symbol = $val->percent_symbol($msg);
            $result .= $symbol == '' ? '' : sandbox_value::UNIT_SEPARATOR . $symbol;
        } elseif ($val->is_percent($msg)) {
            // a percent is formatted with its symbol already
            $result = $val->val_formatted($msg);
        } else {
            $result = $fmt->text($val->number(), $dec_point, $thousand_sep);
            $unit = $this->calculator_cell_unit($val, $fmt, $with_unit, $msg, $unit_form);
            if ($unit != '') {
                $result .= sandbox_value::UNIT_SEPARATOR . $unit;
            }
        }
        return $result;
    }

    /**
     * the number rounded like calculator_cell_text, so that the sign of a cell is the sign of its text
     *
     * @param sandbox_value $val the number of the cell
     * @param number_format $fmt the unit and the decimals that the column shows the numbers of this unit with
     * @param user_message $msg to report a problem of the phrase types
     * @param int|null $pct_decimals the decimals of a percent that the row sets, null for the percent decimals of the user
     * @return float the number that the cell shows e.g. 0 for -0.004 with two decimals, a percent times 100
     */
    function calculator_cell_shown(sandbox_value $val, number_format $fmt, user_message $msg, ?int $pct_decimals = null): float
    {
        global $ui_sys;
        if ($val->is_percent($msg)) {
            $decimals = $pct_decimals;
            if ($decimals === null) {
                $decimals = $ui_sys->cfg->percent_decimals();
            }
            $result = round($val->number() * 100, $decimals);
        } else {
            $result = round(round($val->number() * $fmt->factor, number_format::NOISE_DECIMALS), $fmt->decimals);
        }
        return $result;
    }

    /**
     * @param sandbox_value $val the number of the cell
     * @param number_format $fmt the format of the column for the unit of the number
     * @param bool $with_unit false if the header names the unit
     * @param user_message $msg to report a problem of the phrase types
     * @param string $form the form of the unit that the row sets e.g. triples::CALCULATOR_UNIT_SHORT, '' for the default
     * @return string the unit shown behind the number e.g. "t" if the column shows the kg in tonne
     */
    private function calculator_cell_unit(sandbox_value $val, number_format $fmt, bool $with_unit, user_message $msg, string $form = ''): string
    {
        $result = '';
        if ($with_unit and $form != '') {
            $result = $this->formed_unit($val, $fmt->unit ?? $this->unit_phrase_of($val, $msg), $form, $msg);
        } elseif ($with_unit and $fmt->unit != null) {
            // the conversion changes the measure e.g. kg to tonne, but not the scaling of the number
            $result = $this->scaled_unit($fmt->unit_text($msg), $val, $msg);
        } elseif ($with_unit) {
            // a ratio unit e.g. "share" is no measure, so it is never converted
            $result = $this->unit_name($val, $msg);
        }
        return $result;
    }

    /**
     * @param sandbox_value $val a value or result of the page
     * @param phrase|null $unit the unit phrase of the number, the converted one of a column e.g. tonne
     * @param string $form the form of the unit e.g. triples::CALCULATOR_UNIT_SHORT
     * @param user_message $msg to report a problem of the phrase types
     * @return string the scaling and the unit in the form e.g. "trillion USD per year", "tn USD per year" or "tn USD/a"
     */
    function formed_unit(sandbox_value $val, ?phrase $unit, string $form, user_message $msg): string
    {
        $unit_txt = '';
        if ($unit != null) {
            // the symbol e.g. "USD/a" of a quotient without an own symbol is derived by phrase::symbol_name
            $unit_txt = $form == triples::CALCULATOR_UNIT_SHORT ? $unit->unit_text($msg) : $unit->name();
        }
        $scl_txt = '';
        $scaling = $this->scaling_phrase($val, $msg);
        if ($scaling != null) {
            $scl_txt = $form == triples::CALCULATOR_UNIT_LONG ? $scaling->name() : $scaling->unit_text($msg);
        }
        return trim($scl_txt . sandbox_value::UNIT_SEPARATOR . $unit_txt);
    }

    /**
     * @param sandbox_value $val a value or result of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return phrase|null the unit of the number: its measure, ratio unit or factor, null for a number without one
     */
    private function unit_phrase_of(sandbox_value $val, user_message $msg): ?phrase
    {
        $result = null;
        foreach ($val->phr_lst()->lst() as $phr) {
            if ($result == null and ($phr->is_measure($msg) or $phr->is_ratio_unit($msg) or $phr->is_factor($msg))) {
                $result = $phr;
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value $val a value or result of the page
     * @param number_format $fmt the format of the column, whose unit replaces the unit of a converted number
     * @param user_message $msg to report a problem of the phrase types
     * @return string the url of the page of the unit phrase of the number, '' for a share or a number without unit
     */
    private function unit_url(sandbox_value $val, number_format $fmt, user_message $msg): string
    {
        $unit = $val->is_percent($msg) ? null : ($fmt->unit ?? $this->unit_phrase_of($val, $msg));
        // with the user like html_base::ref, because calculator.js writes the link of the plan again; '' stays ''
        return new html_base()->url_with_user($unit?->phrase_page_url() ?? '');
    }

    /**
     * @param sandbox_value $val a value or result of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return phrase|null the scaling that the number is stated in e.g. trillion, null if it has none (scaled_unit)
     */
    private function scaling_phrase(sandbox_value $val, user_message $msg): ?phrase
    {
        $result = null;
        foreach ($val->phr_lst()->lst() as $phr) {
            if ($result == null and $phr->is_scaling($msg) and $phr->is_shown_unit($msg)) {
                $result = $phr;
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value $val a value or result of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return phrase|null the measure unit of the number e.g. "kg", which a column can convert, or null if it has none
     */
    private function unit_phrase(sandbox_value $val, user_message $msg): ?phrase
    {
        $result = null;
        foreach ($val->phr_lst()->lst() as $phr) {
            if ($result == null and $phr->is_measure($msg)) {
                $result = $phr;
            }
        }
        return $result;
    }

    /**
     * the id of a number cell, so that the save can compare the results of the page by their
     * group id and the browser can update the cell; an id is unique on a page, so a number that
     * a detail table shows again gets its count behind the id
     *
     * @param sandbox_value $val the value or result of the cell
     * @return string the html id e.g. "res-5-0M-06+" or "res-5-0M-06+-2" for the second cell of the number
     */
    private function calculator_cell_id(sandbox_value $val): string
    {
        $result = $val->html_id();
        $count = ($this->cell_counts[$result] ?? 0) + 1;
        $this->cell_counts[$val->html_id()] = $count;
        if ($count > 1) {
            $result .= self::CALC_CELL_REPEAT . $count;
        }
        return $result;
    }

    /**
     * @param sandbox_value $val the value or result of a cell
     * @param number_format $fmt the unit and the decimals that the column shows the number with
     * @param bool $signed true if the cell shows the sign of the number as the positive or negative style
     * @param bool $with_unit true if the cell shows the unit behind the number
     * @param user_message $msg to report a problem of the phrase types
     * @param int|null $pct_decimals the decimals of a percent that the row sets, null for the percent decimals of the user
     * @param string $unit_form the form of the unit that the row sets e.g. triples::CALCULATOR_UNIT_SHORT, '' for the default
     * @return array how the browser writes a new number into the cell like calculator_cell does
     */
    private function calculator_cell_format(
        sandbox_value $val,
        number_format $fmt,
        bool          $signed,
        bool          $with_unit,
        user_message  $msg,
        ?int          $pct_decimals = null,
        string        $unit_form = ''
    ): array
    {
        $is_percent = $val->is_percent($msg);
        $unit = '';
        if (!$is_percent) {
            $unit = $this->calculator_cell_unit($val, $fmt, $with_unit, $msg, $unit_form);
        }
        $percent = null;
        if ($is_percent) {
            $percent = $val->percent_symbol($msg);
        }
        return [
            self::CALC_CELL_NUMBER => $val->html_id(),
            self::CALC_CELL_UNIT => $unit,
            self::CALC_CELL_PERCENT => $percent,
            self::CALC_CELL_PERCENT_DECIMALS => $pct_decimals,
            self::CALC_CELL_SIGNED => $signed,
            self::CALC_CELL_FACTOR => $fmt->factor,
            self::CALC_CELL_DECIMALS => $fmt->decimals,
        ];
    }

    /**
     * the calculation of a calculator page as data and the script that repeats it in the browser
     * when an input changes (docs/llm/frontend.md "Javascript only for the calculator"): the
     * numbers of the page by their html id, the results as tokens of their formula, the number
     * that each input field and each cell shows and the number format of the user; called after
     * the tables of the page, because the cells are known only then
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param value_list $lst the values and the results of the page (calculator_numbers)
     * @param data_object $dto the request cache with the formulas and the field triples
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the data and of the script
     */
    function calculator_script(calculator $calc, word|triple $dbo, value_list $lst, data_object $dto, user_message $msg): string
    {
        $html = new html_base();
        $all_plan = $this->calculator_result_plan($lst, $dto);
        $wrn_plan = $this->calculator_warning_plan($calc, $dbo, $lst, $msg);
        // the numbers that the script shows: of the cells, the warnings and the diagrams
        $shown = [...array_values($this->cell_plan), ...$wrn_plan];
        foreach ($this->diagram_plan as $diagram) {
            foreach (array_merge(...array_column($diagram[self::CALC_DIAGRAM_LINES], self::CALC_DIAGRAM_NUMBERS)) as $num_id) {
                $shown[] = [self::CALC_CELL_NUMBER => $num_id];
            }
        }
        $res_plan = $this->calculator_needed_results($all_plan, $shown);
        $fld_plan = $this->calculator_field_plan($calc, $dbo, $dto, $msg);
        $inp_plan = $this->calculator_input_plan($dbo, $fld_plan, $dto, $msg);
        $used_ids = $this->calculator_used_ids($res_plan, $inp_plan, $shown);
        $plan = [
            self::CALC_NUMBERS => $this->calculator_number_plan($lst, $used_ids),
            self::CALC_RESULTS => $res_plan,
            self::CALC_INPUTS => $inp_plan,
            self::CALC_FIELDS => $fld_plan,
            self::CALC_CELLS => $this->cell_plan,
            self::CALC_FORMAT => $this->calculator_number_format($msg),
        ];
        foreach ([self::CALC_WARNINGS => $wrn_plan, self::CALC_CHECKS => $this->check_plan, self::CALC_DIAGRAMS => $this->diagram_plan] as $key => $part) {
            if ($part != []) {
                $plan[$key] = $part;
            }
        }
        return $html->script_data(self::CALC_DATA_ID, $plan) . $html->script_src(files::CALCULATOR_SCRIPT);
    }

    /**
     * @return array the number format of the user for the calculator scripts: the decimal point,
     *               the thousand separator, the separator before the unit, the decimals of a share,
     *               the decimals of a split of shares, the styles of a positive and a negative number and the
     *               chemical formulas whose digits the scripts lower like the server page (view_exe)
     */
    function calculator_number_format(user_message $msg): array
    {
        global $ui_sys;
        $result = [
            // without a loaded config the format of the page cells, the shared defaults
            self::CALC_DEC_POINT => $ui_sys?->cfg?->dec_point() ?? shared_config::DEFAULT_DEC_POINT,
            self::CALC_THOUSAND_SEP => $ui_sys?->cfg?->thousand_sep() ?? shared_config::DEFAULT_THOUSAND_SEP,
            self::CALC_UNIT_SEP => sandbox_value::UNIT_SEPARATOR,
            self::CALC_PERCENT_DECIMALS => $ui_sys?->cfg?->percent_decimals() ?? shared_config::DEFAULT_PERCENT_DECIMALS,
            // the decimals of a percent of the weights of the instances after an instance is added (calculator_json.js splitShare)
            self::CALC_HIGH_ROUND => $ui_sys?->cfg?->high_round() ?? shared_config::DEFAULT_HIGH_ROUND,
            // the digits that a column of numbers shows, which decide its decimals (number_format)
            self::CALC_DIGITS => $this->calculator_digits(words::DEFAULT),
            // the digits of the number in the label of a row, which is only an indication (calculator_row_number)
            self::CALC_ROUGH_DIGITS => $this->calculator_digits(words::ROUGH),
            self::CALC_POSITIVE => styles::CALC_POSITIVE,
            self::CALC_NEGATIVE => styles::CALC_NEGATIVE,
        ];
        // only with a chemical formula, so that the format of a system without one stays as it is
        $chm_names = $ui_sys?->typ_lst_cache?->phr_sys?->chemical_formula_names($msg) ?? [];
        if ($chm_names != []) {
            $result[self::CALC_CHEMICAL_FORMULAS] = $chm_names;
        }
        return $result;
    }

    /**
     * the results that the calculator script calculates: the result of each cell and the results
     * that these use, also over several steps; the request cache holds also results that no cell
     * shows e.g. of another phrase, which are left out, so that the page depends only on the
     * results that it shows
     *
     * @param array $res_plan per html id of a result the tokens of its calculation (see calculator_result_plan)
     * @param array $cell_plan per html id of a cell its number and format (see calculator_cell_format)
     * @return array the part of the result plan that the cells need, sorted by the html id
     */
    function calculator_needed_results(array $res_plan, array $cell_plan): array
    {
        $needed = [];
        $open = array_column($cell_plan, self::CALC_CELL_NUMBER);
        while ($open != []) {
            $num_id = array_pop($open);
            if ($this->calculator_is_new_result($num_id, $res_plan, $needed)) {
                $needed[$num_id] = true;
                array_push($open, ...$this->calculator_token_refs($res_plan[$num_id]));
            }
        }
        // the result plan is sorted by the html id, which the intersection keeps
        return array_intersect_key($res_plan, $needed);
    }

    /**
     * @param string $num_id the html id of a number that a cell shows or a result uses
     * @param array $res_plan per html id of a result the tokens of its calculation
     * @param array $needed the html ids of the results found so far, so that a cycle ends
     * @return bool true if the number is a result that has not been found yet
     */
    private function calculator_is_new_result(string $num_id, array $res_plan, array $needed): bool
    {
        return array_key_exists($num_id, $res_plan) and !array_key_exists($num_id, $needed);
    }

    /**
     * @param array $tokens the tokens of the calculation of one result (see formula_calc::tokens)
     * @return array the html ids of the values and results that the calculation uses
     */
    private function calculator_token_refs(array $tokens): array
    {
        $result = [];
        foreach ($tokens as $token) {
            if (array_key_exists(formula_calc::TOKEN_REF, $token)) {
                $result[] = $token[formula_calc::TOKEN_REF];
            }
        }
        return $result;
    }

    /**
     * the html ids of the numbers that the calculator script reads: each result, each operand of
     * a result, the number of each input and the number of each cell; the request cache holds
     * also values that the page does not use e.g. of a related phrase, which are left out, so
     * that the page depends only on the numbers it shows or calculates
     *
     * @param array $res_plan per html id of a result the tokens of its calculation (see calculator_result_plan)
     * @param array $inp_plan per name of an input field the html id of its number (see calculator_input_plan)
     * @param array $cell_plan per html id of a cell its number and format (see calculator_cell_format)
     * @return array the used html ids as keys
     */
    private function calculator_used_ids(array $res_plan, array $inp_plan, array $cell_plan): array
    {
        $result = [];
        foreach ($res_plan as $res_id => $tokens) {
            $result[$res_id] = true;
            foreach ($this->calculator_token_refs($tokens) as $ref_id) {
                $result[$ref_id] = true;
            }
        }
        foreach ($inp_plan as $num_id) {
            $result[$num_id] = true;
        }
        foreach ($cell_plan as $cell) {
            $result[$cell[self::CALC_CELL_NUMBER]] = true;
        }
        return $result;
    }

    /**
     * @param value_list $lst the values and the results of the page
     * @param array $used_ids the html ids of the numbers that the script reads as keys (see calculator_used_ids)
     * @return array per html id the number of the value or result, without a value that has no
     *               number or that the script does not read
     */
    private function calculator_number_plan(value_list $lst, array $used_ids): array
    {
        $result = [];
        foreach ($lst->lst() as $val) {
            if ($val->number() !== null and array_key_exists($val->html_id(), $used_ids)) {
                $result[$val->html_id()] = $val->number();
            }
        }
        // sorted by the html id, so that the page does not depend on the load order of the values
        ksort($result);
        return $result;
    }

    /**
     * @param value_list $lst the values and the results of the page
     * @param data_object $dto the request cache with the formulas of the results
     * @return array per html id of a result the tokens of its calculation, without a result that the page cannot calculate
     */
    private function calculator_result_plan(value_list $lst, data_object $dto): array
    {
        $calc = $this->page_calc($dto);
        $result = [];
        foreach ($lst->lst() as $res) {
            if ($res instanceof result) {
                $tokens = $calc->tokens($res, $lst, $dto->formula_list());
                if ($tokens !== null) {
                    $result[$res->html_id()] = $tokens;
                }
            }
        }
        // sorted by the html id, so that the page does not depend on the load order of the results
        ksort($result);
        return $result;
    }

    /**
     * the number that each input of the page sets: a number field the value that it shows, a
     * phrase selector the value of the option that the calculation of the page uses, and an
     * assumption that a result uses the value itself (see assumption_fields)
     *
     * @param word|triple $dbo the phrase of the page
     * @param array $fld_plan per name of an input field its number and format (see calculator_field_plan)
     * @param data_object $dto the request cache with the field triples and the values
     * @param user_message $msg to report a problem of the phrase types
     * @return array per name of an input field the html id of its number
     */
    private function calculator_input_plan(word|triple $dbo, array $fld_plan, data_object $dto, user_message $msg): array
    {
        $result = [];
        foreach ($this->operand_values($dbo, $msg, $dto) as $val) {
            if ($val instanceof value) {
                $result[url_var::NUMERIC_VALUE . $val->id()] = $val->html_id();
            }
        }
        foreach ($fld_plan as $name => $fld) {
            $result[$name] = $fld[self::CALC_CELL_NUMBER];
        }
        return $result;
    }

    /**
     * the number and the format of each input and assumption field, so that a page that the script
     * builds shows and saves each field like the page of the server (see calculator_number and
     * calculator_selector); none of a read only field, which shows a number but sets none
     *
     * @param calculator $calc the calculator reader of the page
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the field triples and the values
     * @param user_message $msg to report a problem of the phrase types
     * @return array per name of an input field its number and format (see calculator_field_format)
     */
    private function calculator_field_plan(calculator $calc, word|triple $dbo, data_object $dto, user_message $msg): array
    {
        $result = [];
        foreach ([...$calc->items(triples::CALCULATOR_INPUT), ...$calc->items(triples::CALCULATOR_ASSUMPTION)] as $item) {
            $phr = $calc->item_phrase($item);
            $val = null;
            $unit_vals = [];
            // a read only field sets no number and saves none (see calculator_read_only)
            if ($phr != null and !$calc->has_flag($item, triples::CALCULATOR_READ_ONLY)) {
                $val = $this->calculator_field_value($calc, $phr, $dbo, $dto, $msg);
                $unit_vals = $this->calculator_unit_values($phr, $dbo, $dto, $msg);
            }
            // keyed like the inputs of calculator_unit_box and the field of calculator_number
            foreach ($unit_vals as $unit_val) {
                $field = (string)$unit_val->id();
                $result[url_var::NUMERIC_VALUE . $field] = $this->calculator_field_format($calc, $item, $phr, $unit_val, $field, $dto, $msg);
            }
            if ($val != null and $unit_vals == []) {
                $field = (string)$phr->id();
                $result[url_var::NUMERIC_VALUE . $field] = $this->calculator_field_format($calc, $item, $phr, $val, $field, $dto, $msg);
            }
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase $item the item of the field e.g. PV installation input PV capacity
     * @param phrase $phr the phrase of the item e.g. PV capacity
     * @param sandbox_value $val the value that the field sets (see calculator_field_value)
     * @param string $field the url key of the field behind the number var e.g. "-2757" for "n-2757"
     * @param data_object $dto the request cache with the field triples
     * @param user_message $msg to report a problem of the phrase types
     * @return array the html id of the number and its decimals, and of a number field also the unit and the save vars
     */
    private function calculator_field_format(
        calculator    $calc,
        phrase        $item,
        phrase        $phr,
        sandbox_value $val,
        string        $field,
        data_object   $dto,
        user_message  $msg
    ): array
    {
        $result = [
            self::CALC_CELL_NUMBER => $val->html_id(),
            self::CALC_CELL_DECIMALS => $this->field_decimals($val, $msg),
        ];
        // a phrase selector shows no unit and is never saved as a number (see calculator_selector)
        if ($this->field_type($phr, $dto, $msg) != triples::FIELD_PHRASE_SELECTOR_TYPE) {
            $unit = $this->field_unit($val, $msg);
            $result[self::CALC_CELL_UNIT] = $unit;
            $result[self::CALC_FIELD_SAVE] = $this->calculator_save_map($field, $val, $calc->label($item), $unit);
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase $phr the field phrase e.g. yield factor
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the field triples and the values
     * @param user_message $msg to report a problem of the phrase types
     * @return sandbox_value|null the value that the field sets: the shown value of a number field or
     *                            the value of the option that the page phrase uses of a phrase selector
     */
    private function calculator_field_value(calculator $calc, phrase $phr, word|triple $dbo, data_object $dto, user_message $msg): ?sandbox_value
    {
        $result = null;
        if ($this->field_type($phr, $dto, $msg) == triples::FIELD_PHRASE_SELECTOR_TYPE) {
            $used = $calc->used(array_column($calc->options($phr), 0));
            $own_value = $calc->options_are_kinds($phr);
            if ($used != null) {
                $result = $this->calculator_option_value($phr, $used, $dbo, $dto, $msg, $own_value);
                // a used option without a number: the first option with a number takes the number of the selected option
                foreach (array_column($calc->options($phr), 0) as $opt) {
                    $result ??= $this->calculator_option_value($phr, $opt, $dbo, $dto, $msg, $own_value);
                }
            }
        } else {
            $result = $this->calculator_value($phr, $dbo, $dto, $msg);
        }
        return $result;
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param phrase $row a row of the main table
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the phrases and the values
     * @param value_list $lst the values and results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the html code of the sub text: the hint of the row with its numbers, else its side results with their number
     */
    private function calculator_sub(calculator $calc, phrase $row, word|triple $dbo, data_object $dto, value_list $lst, user_message $msg): string
    {
        $html = new html_base();
        $ctx = $this->calculation_side_context($calc, $dbo, $row);
        if (preg_match(self::CALC_TEXT_PATTERN, $calc->hint($row))) {
            $text = $this->calculator_text($calc->hint($row), $dbo, $dto, $lst, $this->calculator_source_ids($calc, $dbo, $dto, $msg), $msg);
            $result = $html->span($text, styles::CALC_SUB);
        } else {
            $sub = $this->calculator_hint_numbers($calc->hint($row), $dbo, $dto, $lst, $msg);
            if ($sub == '') {
                $parts = [];
                foreach ($calc->side_results($row) as $side) {
                    $val = $this->calculator_result([...$ctx, $side], $lst, $msg);
                    if ($val != null and !$val->is_null()) {
                        $parts[] = $calc->phrase_label($side) . ' ' . $this->calculator_rough_text($val, $msg);
                    }
                }
                $sub = implode(', ', $parts);
            }
            $result = $sub == '' ? '' : $html->span($html->esc($sub), styles::CALC_SUB);
        }
        return $result;
    }

    /**
     * the number of the row phrase after the label of a row with a filter, because its cells show
     * the numbers of the filter e.g. the net avoided emission against the consumption mix and not
     * the consumption mix itself; it is the value that a field of the row phrase would show, with
     * the digits of the rough tier, because the number in a label is only an indication
     *
     * @param calculator $calc the calculator reader of the page
     * @param phrase $row a row of the main table e.g. PV installation row saving consumption mix
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the values and the field triples of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the number with its unit in brackets e.g. " (128 g/kWh)" or an empty string
     *                for a row without filter or if the row phrase has no value
     */
    private function calculator_row_number(calculator $calc, phrase $row, word|triple $dbo, data_object $dto, user_message $msg): string
    {
        $result = '';
        $phr = $calc->chosen($calc->item_phrase($row));
        $flt = $calc->filter($row);
        if ($flt != null and $phr != null) {
            $val = $this->calculator_value($phr, $dbo, $dto, $msg);
            if ($val == null) {
                $val = $this->calculator_phrase_result($phr, $flt, $dbo, $dto, $msg);
            }
            if ($val != null and !$val->is_null()) {
                $txt = $this->calculator_rough_text($val, $msg, 0);
                $note = $calc->number_note($row);
                if ($note != '') {
                    $txt .= ' ' . $note;
                }
                $result = ' (' . $txt . ')';
            }
        }
        return $result;
    }

    /**
     * @param sandbox_value $val a number in a label or a sub text, which is only an indication
     * @param user_message $msg to report a problem of the phrase types
     * @param int|null $whole_decimals the most decimals of a whole number, because e.g. 60.0 suggests a precision that an input does not have
     * @return string the number with the digits of the rough tier and its unit e.g. "12.1 a"
     */
    private function calculator_rough_text(sandbox_value $val, user_message $msg, ?int $whole_decimals = null): string
    {
        $fmt = $this->calculator_group_format([$val], true, $this->calculator_digits(words::ROUGH), $msg);
        $shown = (float)$val->number() * $fmt->factor;
        if ($whole_decimals !== null and $shown == floor($shown)) {
            $fmt->decimals = min($fmt->decimals, $whole_decimals);
        } elseif ($shown != floor($shown)) {
            // no zero behind the last decimal of the number e.g. 8.3 g/kWh and not 8.30 g/kWh
            $fmt->decimals = $this->shown_decimals($shown, $fmt->decimals);
        }
        return $this->calculator_cell_text($val, $fmt, true, $msg);
    }

    /**
     * @param float $num the number as it is shown e.g. 8.3 in g/kWh
     * @param int $decimals the most decimals that the number is shown with e.g. 2 for three digits
     * @return int the decimals of the number up to the given ones e.g. 1 for 8.3, the given ones for 8.2967
     */
    function shown_decimals(float $num, int $decimals): int
    {
        $exact = round($num, number_format::NOISE_DECIMALS);
        $result = 0;
        while ($result < $decimals and abs(round($exact, $result) - $exact) >= pow(10, -number_format::NOISE_DECIMALS)) {
            $result++;
        }
        return $result;
    }

    /**
     * the number of a row phrase that a formula calculates instead of a stored value e.g. the PV-weighted consumption mix
     *
     * @param phrase $phr the row phrase
     * @param phrase $flt the filter of the row, because a result that names it is the number of the cells e.g. the battery effect
     * @param word|triple $dbo the phrase of the page
     * @param data_object $dto the request cache with the results and the formulas
     * @param user_message $msg to report a problem of the phrase types
     * @return sandbox_value|null the one result of the page that its formula calculates for the row phrase; null if there is
     *                            none or several e.g. one per month, because a label shows one number and never picks one
     */
    private function calculator_phrase_result(phrase $phr, phrase $flt, word|triple $dbo, data_object $dto, user_message $msg): ?sandbox_value
    {
        $calc = new formula_calc();
        $found = [];
        foreach ($dto->res_lst->lst() as $res) {
            $of_page = $res->has_phrase($dbo->phrase(), $msg);
            $is_cell = $res->has_phrase($flt, $msg);
            $of_phrase = $calc->calculates_phrase($res, $phr->name(), $dto->formula_list());
            if ($of_page and !$is_cell and $of_phrase) {
                $found[] = $res;
            }
        }
        $result = null;
        if (count($found) == 1) {
            $result = $found[0];
        }
        return $result;
    }

    /**
     * @param string $label the label of the row
     * @param array $vals per column the number of the cell or null
     * @param array $fmts per column and unit name the format of the cells (see calculator_formats)
     * @param bool $key true for a key row e.g. the year
     * @param user_message $msg to report a problem of the phrase types
     * @param array $texts per phrase column its text instead of a number (calculator_phrase_cells)
     * @param string $number the position of the row in front of its label, '' for a table without row numbers
     * @param array $col_decimals per column the decimals that its phrase sets, null for the decimals of the column
     * @param array $plus per column if it shows the plus sign
     * @param array $units per column the unit that a cell shows as sub text, '' for none
     * @param string $sub the sub text of the label e.g. the full name of a ticker
     * @param array $colours per column its colour style, '' for none
     * @param array $inputs per editable column the html code of its number field instead of the number (calculator_detail_inputs)
     * @return string the html code of the row of a detail table
     */
    private function calculator_detail_row(
        string       $label,
        array        $vals,
        array        $fmts,
        bool         $key,
        user_message $msg,
        array        $texts = [],
        string       $number = '',
        array        $col_decimals = [],
        array        $plus = [],
        array        $units = [],
        string       $sub = '',
        array        $colours = [],
        array        $inputs = []
    ): string
    {
        $html = new html_base();
        $cells = '';
        foreach ($vals as $c => $val) {
            if (array_key_exists($c, $inputs)) {
                $cells .= $html->block(html_base::TD, $inputs[$c], trim(styles::CALC_NUMBER . ' ' . ($colours[$c] ?? '')));
            } elseif (array_key_exists($c, $texts)) {
                $cells .= $html->block(html_base::TD, $html->esc($texts[$c]));
            } else {
                $cells .= $this->calculator_cell($val, $fmts[$c] ?? [], false, false, $msg, $col_decimals[$c] ?? null, $plus[$c] ?? false, $units[$c] ?? '', $colours[$c] ?? '');
            }
        }
        $first = $html->esc($label) . ($sub == '' ? '' : $html->span($html->esc($sub), styles::CALC_SUB));
        if ($number != '') {
            $cells = $html->block(html_base::TD, $first) . $cells;
            $first = $number;
        }
        return $this->calculator_row($first, $cells, $key, $number == '' ? '' : styles::CALC_NUMBER);
    }

    /**
     * @param calculator $calc the calculator reader of the page
     * @param array $ctx the phrases of the row e.g. the page phrase and the month
     * @param array $cols the columns of the detail table (calculator::columns)
     * @param value_list $lst the values and the results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @param bool $with_results true for a page independent table, whose cell also reads a result without the page phrase
     * @return array per column the number of the cell of the row or null
     */
    private function calculator_detail_values(calculator $calc, array $ctx, array $cols, value_list $lst, user_message $msg, bool $with_results = false): array
    {
        $result = [];
        $row_phr = array_slice($ctx, 1);
        // the phrases of the other single columns, so that the count of a child is not taken for its cumulative deviation
        $single = array_column(array_filter($cols, fn($col) => !$col[calculator::COLUMN_REPEATED] and $col[calculator::COLUMN_PHRASE] != null), calculator::COLUMN_PHRASE);
        foreach ($cols as $c => [, $col_phr, $col_flt, , $repeated, $is_phrase]) {
            $result[$c] = null;
            // a column also selects the kinds of its phrase e.g. the stock price and the bond price for the price
            $kinds = ($col_phr == null or $repeated) ? [] : $calc->kinds($col_phr);
            $skip = array_filter($single, fn(phrase $phr) => $phr->id() != $col_phr?->id());
            foreach ($is_phrase ? [] : [$col_phr, ...$kinds] as $cell_phr) {
                // the filter of a column e.g. the unit gram per kWh selects its numbers like the filter of a row
                $result[$c] ??= $this->calculator_result([...$ctx, $cell_phr, $col_flt], $lst, $msg)
                    ?? $this->calculator_general_value([...$row_phr, $cell_phr, $col_flt], $lst, $msg, $skip, $with_results);
            }
        }
        return $result;
    }

    /**
     * a fact that does not name the page e.g. the Swiss consumption mix of a month in the table of one PV installation;
     * only a stored value, because a result belongs to its page, and only if one value qualifies, so that a value
     * of another place is never picked by the order of the list
     *
     * @param array $phrases the phrases of the cell without the page phrase; null entries are ignored
     * @param value_list $lst the values and results of the page
     * @param user_message $msg to report a problem of the phrase compare
     * @param array $skip the phrases that the value must not have e.g. those of the other columns of a table
     * @param bool $with_results true to take the one result if no one value qualifies, for a table whose rows belong to no page
     * @return sandbox_value|null the one value with all the phrases or null if there is none or several
     */
    function calculator_general_value(array $phrases, value_list $lst, user_message $msg, array $skip = [], bool $with_results = false): ?sandbox_value
    {
        $phr_lst = array_filter($phrases);
        $found = [];
        $found_res = [];
        foreach ($lst->lst() as $val) {
            // an expected number is what the check table compares with, so it is never the fact itself
            if ($this->has_all_phrases($val, $phr_lst, $msg)
                and !in_array(words::EXPECTED, $val->phr_lst()->names())
                and array_filter($skip, fn(phrase $phr) => $this->value_has_phrase($val, $phr, $msg)) == []) {
                if ($val instanceof value) {
                    $found[] = $val;
                } else {
                    $found_res[] = $val;
                }
            }
        }
        $result = null;
        if (count($found) == 1) {
            $result = $found[0];
        } elseif ($with_results and count($found_res) == 1) {
            $result = $found_res[0];
        }
        return $result;
    }

    /**
     * @param string $first the html code of the first cell e.g. the label with the sub text
     * @param string $cells the html code of the number cells
     * @param bool $key true to show the row as a key row
     * @return string the html code of the table row
     */
    private function calculator_row(string $first, string $cells, bool $key, string $first_style = ''): string
    {
        $html = new html_base();
        return $html->block(html_base::TR, $html->block(html_base::TD, $first, $first_style) . $cells,
            $key ? styles::CALC_KEY : '');
    }

    /**
     * @param string $head the html code of the header cells
     * @param string $rows the html code of the rows
     * @param string $style the class of the table e.g. styles::CALC_RESULT_TABLE, '' for none
     * @return string the html code of the table in the frame that scrolls a wide table on a phone
     */
    private function calculator_table(string $head, string $rows, string $style = ''): string
    {
        $html = new html_base();
        return $html->div($html->block(html_base::TABLE,
            $html->block(html_base::THEAD, $html->block(html_base::TR, $head))
            . $html->block(html_base::TBODY, $rows), $style), styles::CALC_SCROLL);
    }

    /**
     * the sources of the values of the page phrase as a list with a link to the source url, e.g. the
     * sources of a use case page; each source once, sorted by name
     *
     * @param word|triple|db_object|type_object|null $dbo the phrase of the page
     * @param user_message $msg to report a problem of the value load
     * @param data_object|null $dto the data cache of the page with the values
     * @return string the html code of the source list or an empty string if no value has a source
     */
    function sources_used(
        word|triple|db_object|type_object|null $dbo,
        user_message                           $msg,
        ?data_object                           $dto = null
    ): string
    {
        $html = new html_base();
        $vals = $this->phrase_values($dbo, $msg, $dto);
        if ($dto != null and $vals != []) {
            $vals = array_merge($vals, $this->operand_values($dbo, $msg, $dto));
            $this->add_sources($vals, $dto, $msg);
        }
        $src_lst = [];
        foreach ($vals as $val) {
            // only a value has a source, a result has the formula instead
            if ($val instanceof value and $val->src != null and ($val->src->name() ?? '') != '') {
                $src_lst[$val->src->name()] = $val->src;
            }
        }
        ksort($src_lst);
        $items = '';
        foreach ($src_lst as $src) {
            // ref escapes the name itself, so only the name without url is escaped here
            $link = $src->url() == null ? $html->esc($src->name()) : $html->ref($src->url(), $src->name());
            $items .= $html->list_item($link);
        }
        $result = '';
        if ($items != '') {
            $result = $html->list_unsorted($items);
        }
        return $result;
    }

    /**
     * @param word|triple|db_object|type_object|null $dbo the object of the page
     * @param user_message $msg to report a problem of the value load
     * @param data_object|null $dto the data cache of the page with the values
     * @return array the values of the page phrase, which only a word or a triple has
     */
    private function phrase_values(
        word|triple|db_object|type_object|null $dbo,
        user_message                           $msg,
        ?data_object                           $dto
    ): array
    {
        $result = [];
        if ($dbo != null and ($dbo::class == word::class or $dbo::class == triple::class)) {
            $result = $this->value_related_list($dbo, $msg, $dto, $dto?->phr_lst)?->lst() ?? [];
        }
        return $result;
    }

    /**
     * the results shown by a value table, e.g. the reward ratio of each global problem
     *
     * a number of a child phrase belongs to the page of the parent too (like in
     * value_list::filter), e.g. a "global warming" result is shown on the "global problem"
     * page, so a result is taken if its group names the page phrase or one of its children
     *
     * @param word|triple|db_object|type_object|null $dbo the object the results are related to
     * @param data_object|null $dto the data cache that carries the results of the page
     * @param phrase_list|null $ctx_lst the phrases of the page cache with their links
     * @return result_list the results to show with the values of the given object
     */
    private function result_related_list(
        word|triple|db_object|type_object|null $dbo,
        ?data_object                           $dto,
        ?phrase_list                           $ctx_lst = null
    ): result_list
    {
        $res_lst = new result_list();
        // by id, because the api sends the phrases of a result in the default language and the page in its language
        $row_ids = $ctx_lst?->row_ids($dbo->phrase()) ?? [];
        $row_ids[] = $dbo->phrase()->id();
        $row_id_set = array_flip($row_ids);
        foreach ($dto?->res_lst?->lst() ?? [] as $res) {
            if (array_intersect_key($row_id_set, array_flip($res->grp->phr_lst()->ids())) != []) {
                $res_lst->add_result($res);
            }
        }
        return $res_lst;
    }

    /**
     * show a list of values related to the given triple
     *
     * @param triple|db_object|null $dbo the selection object for the value list e.g. if mathematics the most often use math const are shown
     * @param data_object|null $dto the data cache used to fill the value list until the backend has returned the updated list
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the html code to show the list of values
     */
    function values_by_triple(
        triple|db_object|null $dbo,
        user_message          $msg,
        ?data_object          $dto = null,
        ?int                  $style_id = null,
        array                 $url_arr = []
    ): string
    {
        $val_lst = $dto->val_lst?->filter($msg, $dbo);
        // the triple carries its own related values from the INCL_RELATED api message
        if ($dbo::class == triple::class and $dbo->val_lst != null) {
            $val_lst = $dbo->val_lst;
        }
        $phr_lst = new phrase_list();
        $phr_lst->add_phrase($dbo->phrase());
        // show the grouped list (list_most_relevant) like the default word view
        return $this->value_list($val_lst, $phr_lst, $msg, $style_id, true, $url_arr);
    }

    /**
     * the values of the same category as the given value grouped by their phrases like the
     * default word view, used by the related values column of the value default page: for pi
     * these are the other values of the mathematical constants
     *
     * the list is sorted by impact by the grouped renderer (see value_list::list_most_relevant),
     * so the most relevant similar value is shown first
     *
     * @param value|db_object|null $dbo the value whose similar values should be listed
     * @param user_message $msg to report an unexpected selection object
     * @param data_object|null $dto the data cache used if the value has not been loaded for its page
     * @param int|null $style_id the optional list column style
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the similar values or the message that the value has no similar values
     */
    function values_similar(
        value|db_object|null $dbo,
        user_message         $msg,
        ?data_object         $dto = null,
        ?int                 $style_id = null,
        array                $url_arr = []
    ): string
    {
        global $mtr;

        $result = '';
        if ($dbo == null) {
            log_err_msg_ui('the value is missing to select the similar values', $msg);
        } elseif ($dbo::class == value::class) {
            // a value loaded for its page carries its similar values (see load_values_similar),
            // whereas a value built from an url carries none, so the values of the page cache
            // that share a phrase with it are used (see value_list::filter)
            $val_lst = $dbo->values_similar;
            if ($val_lst == null and $dto?->val_lst != null) {
                $val_lst = $dto->val_lst->filter($msg, $dbo);
            }
            // without the preloaded values the list cannot be created, and showing the none-found
            // message would tell the user that the value has no similar values, which is not known here
            if ($val_lst == null) {
                log_err_msg_ui('the value cache is missing to select the similar values', $msg);
            } else {
                // the value itself is the context of the column, so its phrases are left out
                $result = $this->value_list($val_lst, $dbo->grp->phr_lst(), $msg, $style_id, true, $url_arr);
                if ($result == '') {
                    $result = $mtr->txt(msg_id::INFO_NO_SIMILAR_VALUES);
                }
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to have similar values', $msg);
        }
        return $result;
    }

    /**
     * the results that use the given value grouped like the values of a phrase, used by the
     * results column of the value default page e.g. the increase that has been calculated from
     * this value
     *
     * @param value|db_object|null $dbo the value whose results should be listed
     * @param user_message $msg to report an unexpected selection object
     * @param data_object|null $dto the data cache used if the value has not been loaded for its page
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the results of the value or the message that the value is not used for results
     */
    function results_by_value(
        value|db_object|null $dbo,
        user_message         $msg,
        ?data_object         $dto = null,
        array                $url_arr = []
    ): string
    {
        global $mtr;

        $result = '';
        if ($dbo == null) {
            log_err_msg_ui('the value is missing to select the results', $msg);
        } elseif ($dbo::class == value::class) {
            // like the similar values the results are loaded only for the value page, so a value
            // built from an url falls back to the results of the page cache that are based on
            // all phrases of the value (see result_list::filter)
            $res_lst = $dbo->results_related;
            if ($res_lst == null and $dto?->res_lst != null) {
                $res_lst = $dto->res_lst->filter($msg, $dbo);
            }
            if ($res_lst == null) {
                log_err_msg_ui('the result cache is missing to select the results', $msg);
            } else {
                // the value itself is the context of the column, so its phrases are left out
                $result = $this->result_list_grouped($res_lst, $dbo->grp->phr_lst(), $msg, $url_arr);
                if ($result == '') {
                    $result = $mtr->txt(msg_id::INFO_NOT_USED_FOR_RESULTS);
                }
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to have results', $msg);
        }
        return $result;
    }

    /**
     * the values used to calculate the given result grouped by their phrases like the default word
     * view, used by the values column of the result default page e.g. the inhabitants of a country
     * that an increase has been calculated from
     *
     * @param result|db_object|null $dbo the result whose used values should be listed
     * @param user_message $msg to report a missing list or an unexpected selection object
     * @param int|null $style_id the optional list column style
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the used values or the message that no value has been used
     */
    function values_used(
        result|db_object|null $dbo,
        user_message          $msg,
        ?int                  $style_id = null,
        array                 $url_arr = []
    ): string
    {
        global $mtr;

        $result = '';
        if ($dbo == null) {
            log_err_msg_ui('the result is missing to select the used values', $msg);
        } elseif ($dbo::class == result::class) {
            // only a page request loads the used values (see result::load_values_used), so a result
            // built from an url shows no column instead of the none-used message, which would tell
            // the user that no value has been used, which is not known here (like the formula
            // column of a word, see formula_list)
            if ($dbo->values_used != null) {
                // the result itself is the context of the column, so its phrases are left out
                $result = $this->value_list($dbo->values_used, $dbo->grp->phr_lst(), $msg, $style_id, true, $url_arr);
                if ($result == '') {
                    $result = $mtr->txt(msg_id::INFO_NO_VALUES_USED);
                }
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to use values for a calculation', $msg);
        }
        return $result;
    }

    /**
     * the formulas that have calculated the results used for the given result, used by the formulas
     * column of the result default page; the formula of the result itself is named in the title
     *
     * @param result|db_object|null $dbo the result whose used formulas should be listed
     * @param user_message $msg to report a missing list or an unexpected selection object
     * @return string the linked formula names or the message that no other formula has been used
     */
    function formulas_used(result|db_object|null $dbo, user_message $msg): string
    {
        global $mtr;

        $result = '';
        if ($dbo == null) {
            log_err_msg_ui('the result is missing to select the used formulas', $msg);
        } elseif ($dbo::class == result::class) {
            // like the used values only a page request loads the used formulas
            if ($dbo->formulas_used != null) {
                // name_link sorts the formulas by impact, so the most relevant one is named first
                $result = $dbo->formulas_used->name_link();
                if ($result == '') {
                    $result = $mtr->txt(msg_id::INFO_NO_FORMULAS_USED);
                }
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to use formulas for a calculation', $msg);
        }
        return $result;
    }

    /**
     * the results used to calculate the given result grouped like the used values, used by the
     * results column of the result default page e.g. the increase that a growth rate has been
     * calculated from
     *
     * @param result|db_object|null $dbo the result whose used results should be listed
     * @param user_message $msg to report a missing list or an unexpected selection object
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the used results or the message that no other result has been used
     */
    function results_used(result|db_object|null $dbo, user_message $msg, array $url_arr = []): string
    {
        global $mtr;

        $result = '';
        if ($dbo == null) {
            log_err_msg_ui('the result is missing to select the used results', $msg);
        } elseif ($dbo::class == result::class) {
            // like the used values only a page request loads the used results, so an url-built
            // result shows no column instead of a message about a list that is not known here
            if ($dbo->results_used != null) {
                // the result itself is the context of the column, so its phrases are left out
                $result = $this->result_list_grouped($dbo->results_used, $dbo->grp->phr_lst(), $msg, $url_arr);
                if ($result == '') {
                    $result = $mtr->txt(msg_id::INFO_NO_RESULTS_USED);
                }
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to use results for a calculation', $msg);
        }
        return $result;
    }

    /**
     * the values that name the given source grouped by their phrases like the default word view,
     * used by the source default page
     *
     * @param source|db_object|null $dbo the source whose values should be listed
     * @param user_message $msg to report a missing cache or an unexpected selection object
     * @param data_object|null $dto the data cache used to fill the value list until the backend has returned the updated list
     * @param int|null $style_id the optional list column style
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the values of the source or the message that the source is not used for values
     */
    function values_by_source(
        source|db_object|null $dbo,
        user_message          $msg,
        ?data_object          $dto = null,
        ?int                  $style_id = null,
        array                 $url_arr = []
    ): string
    {
        global $mtr;

        $result = '';
        if ($dbo == null) {
            log_err_msg_ui('the source is missing to select the values of a source', $msg);
        } elseif ($dbo::class == source::class) {
            // a source loaded for its page carries all its values (see source::load_by_id_with_related),
            // whereas the page cache holds only the values of the shown phrases, so it would list the
            // values of the source that happen to be on the page and not all of them
            $val_lst = $dbo->val_lst;
            if ($val_lst == null and $dto?->val_lst != null) {
                $val_lst = $dto->val_lst->filter($msg, $dbo);
            }
            // without the preloaded values the list cannot be created, and showing the not-used
            // message would tell the user that the source has no values, which is not known here
            if ($val_lst == null) {
                log_err_msg_ui('the value cache is missing to select the values of a source', $msg);
            } else {
                // the source is the context of the page, so no phrase is left out of the value lines
                $result = $this->value_list($val_lst, new phrase_list(), $msg, $style_id, true, $url_arr);
                if ($result == '') {
                    $result = $mtr->txt(msg_id::INFO_NOT_USED_FOR_VALUES);
                }
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to be a selection for values', $msg);
        }
        return $result;
    }

    /**
     * show a list of values related to the given object
     * the list is first created based on the given data object
     * but additional an update of the list is request via api
     * if the updated list is returned from the backend the list is updated
     *
     * @param formula|db_object|null $dbo the selection object for the value list e.g. if mathematics the most often use math const are shown
     * @param data_object|null $dto the data cache used to fill the value list until the backend has returned the updated list
     * @return string the html code to show the list of values
     */
    function results_by_word(
        formula|db_object|null $dbo,
        user_message           $msg,
        ?data_object           $dto = null,
        ?int                   $style_id = null
    ): string
    {
        $res_lst = $dto->res_lst?->filter($dbo);
        $phr_lst = new phrase_list();
        $phr_lst->add_phrase($dbo->phrase());
        return $this->result_list_by($res_lst, $phr_lst, $msg, $style_id);
    }

    /**
     * show a list of values related to the given object
     * the list is first created based on the given data object
     * but additional an update of the list is request via api
     * if the updated list is returned from the backend the list is updated
     *
     * @param value_list $val_lst
     * @param phrase_list $phr_lst
     * @param int|null $style_id id
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the html code to show the list of values
     */
    private function value_list(
        value_list   $val_lst,
        phrase_list  $phr_lst,
        user_message $msg,
        ?int         $style_id = null,
        bool         $most_relevant = false,
        array        $url_arr = []
    ): string
    {
        global $ui_sys;
        $html = new html_base();
        $style_txt = '';
        if ($style_id != null) {
            $style_txt = $ui_sys->typ_lst_cache->msk_sty->get_code_id($style_id);
        }
        $with_variance = url_var::show_variance($url_arr);
        // the "most relevant" component groups the values, the plain one just sorts them by impact
        if ($most_relevant) {
            $result = $val_lst->list_most_relevant($msg, $phr_lst, [], $style_txt, null, $with_variance);
        } else {
            $result = $val_lst->list($msg, $phr_lst, [], $style_txt, null, null, $with_variance);
        }
        // wrap the value lines in a block div so each value stays on one line;
        // as a LIST_GROUP component the related-value list is emitted without an
        // auto row, so without this block the bare inline phrases land directly
        // in the flex-column main container and every phrase is pushed onto its
        // own line
        if ($result != '') {
            $result = $html->div($result, view_styles::COL_SM_12);
        }
        return $result;
    }

    /**
     * show a list of values related to the given object
     * the list is first created based on the given data object
     * but additional an update of the list is request via api
     * if the updated list is returned from the backend the list is updated
     *
     * @param value_list $val_lst
     * @param int|null $style_id id
     * @return string the html code to show the list of values
     */
    private function value_list_unit(
        value_list   $val_lst,
        user_message $msg,
        ?int         $style_id = null
    ): string
    {
        global $ui_sys;
        $style_txt = '';
        if ($style_id != null) {
            $style_txt = $ui_sys->typ_lst_cache->msk_sty->get_code_id($style_id);
        }
        return $val_lst->list_unit($msg);
    }

    /**
     * show a list of values related to the given object
     * the list is first created based on the given data object
     * but additional an update of the list is request via api
     * if the updated list is returned from the backend the list is updated
     *
     * @param result_list $res_lst
     * @param phrase_list $phr_lst
     * @param int|null $style_id id
     * @return string the html code to show the list of values
     */
    private function result_list_by(
        result_list  $res_lst,
        phrase_list  $phr_lst,
        user_message $msg,
        ?int         $style_id = null
    ): string
    {
        global $ui_sys;
        $style_txt = '';
        if ($style_id != null) {
            $style_txt = $ui_sys->typ_lst_cache->msk_sty->get_code_id($style_id);
        }
        return $res_lst->list($msg, $phr_lst, [], $style_txt);
    }

    /**
     * the results of the given formula as a comma separated list of the result names with a
     * link to each result
     *
     * @param db_object|null $dbo the formula whose results should be listed
     * @param user_message $msg to report a missing cache or an unexpected selection object
     * @param data_object|null $cfg the request cache with the preloaded results
     * @return string the linked result names or the message that the formula has no results
     */
    function result_list(?db_object $dbo, user_message $msg, ?data_object $cfg = null): string
    {
        global $mtr;

        $result = '';
        // without the formula or the preloaded results the list cannot be created, and showing the
        // not-used message would tell the user that the formula has no results, which is not known here
        if ($dbo == null or $cfg?->res_lst == null) {
            log_err_msg_ui('the formula or the result cache is missing to select the results of a formula', $msg);
        } elseif ($dbo::class == formula::class) {
            $res_lst = clone $cfg->res_lst;
            $res_lst = $res_lst->get_by_formula($dbo, $msg);
            $result = $res_lst->name_link();
            if ($result == '') {
                $result = $mtr->txt(msg_id::INFO_NOT_USED_FOR_FORMULAS);
            }
        } else {
            log_err_msg_ui($dbo::class . ' is not expected to be a selection for results', $msg);
        }
        return $result;
    }

    /**
     * TODO Prio 2 move code from component_dsp_old
     * @return string a dummy text
     */
    function results(): string
    {
        return 'results component';
    }

    /**
     * show the results related to the given object grouped like the values of a phrase (see
     * values_most_relevant): the newest time period first, then the phrases shared by several
     * results, then the remaining results by impact, each with the unit symbols behind the number
     *
     * @param db_object|combine_named|null $dbo the term whose related results should be listed
     * @param user_message $msg to report a problem of reading the config or a symbol
     * @param data_object|null $cfg the request cache with the preloaded results
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the html code of the grouped results or '' if the cache has no result
     */
    function results_related(
        db_object|combine_named|null $dbo,
        user_message                 $msg,
        ?data_object                 $cfg = null,
        array                        $url_arr = []
    ): string
    {
        $result = '';
        if ($cfg != null and !$cfg->res_lst->is_empty()) {
            // the phrase of the page is assumed by the reader, so it is left out of the result lines
            $phr_lst = new phrase_list();
            if ($dbo::class == word::class or $dbo::class == triple::class) {
                $phr_lst->add_phrase($dbo->phrase());
            }
            $result = $this->result_list_grouped($cfg->res_lst, $phr_lst, $msg, $url_arr);
        }
        return $result;
    }

    /**
     * show a list of results grouped like the values of a phrase (see value_list): the newest time
     * period first, then the phrases shared by several results, then the rest by impact, limited
     * by the configured page size with the "... and n more" tail and the unit symbols behind the
     * number; the shared renderer of the result columns of the phrase, value and result pages
     *
     * @param result_list $res_lst the results to show
     * @param phrase_list $phr_lst the phrases assumed by the reader e.g. the phrases of the page
     * @param array $url_arr the url parameters of the page, which say whether the variance is shown
     * @return string the html code of the grouped results, '' if the list is empty
     */
    private function result_list_grouped(
        result_list  $res_lst,
        phrase_list  $phr_lst,
        user_message $msg,
        array        $url_arr = []
    ): string
    {
        $html = new html_base();
        $with_variance = url_var::show_variance($url_arr);
        $result = $res_lst->list_most_relevant($msg, $phr_lst, [], '', $with_variance);
        // the same block div as the value list, so that each result stays on one line
        if ($result != '') {
            $result = $html->div($result, view_styles::COL_SM_12);
        }
        return $result;
    }

    /**
     * the triples that point to the given type, one column per sub type of the type below its name,
     * e.g. for "column (system)" the triple "column problem (high prio)" below "major column (system)";
     * the sub types are shown side by side in up to four columns, which wrap on a narrow screen
     *
     * TODO Prio 2 list only the triples related to the phrase of the page again
     *      (phrase_list::related_triples_to); switched off, because the walk of parents_all
     *      reaches most of the graph and the page did not respond (docs/llm/pending_prio_2.md)
     *
     * @param db_object|type_object|combine_named|null $dbo the base phrase e.g. "populism solution"
     * @param int|null $typ_id the phrase id of the type e.g. of "column (system)", which is the column phrase of the component
     * @param user_message $msg to report a component without a known type
     * @param data_object|null $dto the request cache, which is filled from the api if online; null for no list
     * @param array $url_arr the url vars of the shown page as back target of the delete and the add icons
     * @return string the html code of the labelled triple lists or '' if the page shows no phrase
     */
    function triples_of_types(
        db_object|type_object|combine_named|null $dbo,
        ?int                                     $typ_id,
        user_message                             $msg,
        ?data_object                             $dto,
        array                                    $url_arr = []
    ): string
    {
        $result = '';
        // e.g. the editor opened without a phrase has nothing to list yet
        if (!($dbo instanceof word or $dbo instanceof triple) or $dbo->id() == 0 or $dto == null) {
            return $result;
        }
        if ($dto->online and $typ_id != null) {
            $this->add_triple_list_cache($typ_id, $dto, $msg);
        }
        $typ = $typ_id == null ? null : $dto->phr_lst->get($typ_id);
        if ($typ == null) {
            log_err_msg_ui('the type phrase ' . $typ_id . ' of the triple list is missing', $msg);
        } else {
            $col_lst = [];
            foreach ($dto->phr_lst->sub_types($typ, $msg) as $sub) {
                $col_lst[] = $this->triples_of_type($sub, $dto->phr_lst, $msg, $url_arr);
            }
            $result = new html_base()->div_row_wrapping_cols($col_lst, $msg);
        }
        return $result;
    }

    /**
     * the name of the type followed by its triples separated by a comma, each with a delete icon,
     * and in the next line the add icon of a new triple that points to the type
     *
     * @param phrase $typ the type phrase that the listed triples point to e.g. "major column (system)"
     * @param phrase_list $phr_lst the request cache with the triples
     * @param user_message $msg to report a problem of reading a triple of the cache
     * @param array $url_arr the url vars of the shown page as back target of the delete and the add icons
     * @return string the html code of the type name followed by the list of its triples
     */
    private function triples_of_type(phrase $typ, phrase_list $phr_lst, user_message $msg, array $url_arr): string
    {
        global $mtr;
        global $ui_sys;

        $html = new html_base();
        $trp_lst = $phr_lst->parent_triples($typ, $msg);
        $trp_lst->sort_by_name();
        $items = [];
        foreach ($trp_lst->lst() as $phr) {
            // the list has phrases, so the delete view gets the triple id and not the negative phrase id
            $items[] = $phr->name_link()
                . $html->icon_link(views::TRIPLE_DEL, $phr->obj_id(), icons::DEL, $mtr->txt(triple::MSG_DEL), $url_arr);
        }
        // the new triple is preset with the type and the verb of the listed triples
        // e.g. "can be" "major column (system)", so that the user only selects the from phrase
        $preset = [url_var::PHRASE_TO => $typ->id()];
        $vrb = $ui_sys?->typ_lst_cache?->vrb?->get_by_code_id(verbs::CAN_BE);
        if ($vrb != null) {
            $preset[url_var::VERB] = $vrb->id();
        }
        $url = $html->url_back(views::TRIPLE_ADD, 0, $url_arr, http_build_query($preset));
        $add = $html->change_icon($url, icons::ADD, $mtr->txt(msg_id::TRIPLE_ADD));
        return $html->text_h4($typ->name_link()) . $html->div(implode(', ', $items)) . $html->div($add);
    }

    /**
     * add the type of a triple list, its sub types and the triples that point to them to the request cache
     *
     * @param int $typ_id the phrase id of the type e.g. of "column (system)"
     * @param data_object $dto the request cache to fill
     * @param user_message $msg to report a problem of an api message to the user
     * @return void
     */
    private function add_triple_list_cache(int $typ_id, data_object $dto, user_message $msg): void
    {
        $typ_lst = new phrase_list();
        $typ_lst->load_by_ids([$typ_id], $msg);
        // a sub type is linked from the type and a listed triple points to the type or a sub type
        $typ_lst->load_related_by_ids($typ_lst, foaf_direction::UP, $msg);
        $typ_lst->load_related_by_ids($typ_lst, foaf_direction::DOWN, $msg);
        $dto->add_phrases($typ_lst, $msg);
    }

    /**
     * the phrases related to the given phrase with the highest impact first, e.g. the global problems
     * for the row phrase "global problem" of the component "problem definition" (component_exe::list_phrase)
     *
     * @param user_message $msg to report a problem of the related phrases
     * @param db_object|combine_named|null $dbo the phrase whose related phrases should be listed
     * @param data_object|null $cfg the context used to create the view
     * @return string the html code listing the related phrases
     */
    function phrases_related(user_message $msg, db_object|combine_named|null $dbo = null, ?data_object $cfg = null): string
    {
        $result = '';
        if ($dbo != null) {
            $result = $this->phrases_related_ex_verbs($dbo, $cfg?->phrase_list(), [], $msg);
        }
        return $result;
    }

    /**
     * @return string the html code of a sortable list
     * @deprecated the fixed start page rows are replaced by start_list, see web/html/list_sort.php
     */
    function list_sort(
        phrase       $phr,
        user_message $msg,
        data_object  $dto
    ): string
    {
        $lst = new list_sort();
        return $lst->list_sort($phr, $msg, $dto);
    }

    /**
     * the table of the start view: the values of the "global problem" phrase with one column per
     * phrase that the column tiers define, e.g. the problem, its loss, the solution and its gain
     *
     * the request cache is asked first, because it carries the phrase with its from, verb and to
     * phrases, which the table needs to head the row column by the phrase the page phrase is
     * built from ("problem" for "global problem")
     *
     * @param data_object $dto the data cache used to reduce the backend traffic
     * @param user_message $msg to collect the load warnings for the user
     * @param array $url_array the url parameters of the start page, which name the list size
     *                         that a "... more" click has raised
     * @param string $intro_html the explanation of the start view below the title of the table (start_intro), ''
     *                           for none
     * @return string the html code for the start view as a table
     */
    function start_list(
        data_object  $dto,
        user_message $msg,
        array        $url_array = [],
        string       $intro_html = ''
    ): string
    {
        // the data is loaded already by the page cache step (see view_exe::add_page_cache), so
        // this only fills what a caller without that step has not loaded
        $phr = $this->html_step(self::STEP_START_PAGE_DATA, fn() => $this->add_start_page_data($dto, $msg));
        log_debug('data of the start page loaded', url_var::DEBUG_LEVEL_COMPLEX_FUNCTION);
        $child_lst = $dto->start_lst_children ?? new phrase_list();
        // the page already says what the table is about, so it is shown without the border; the
        // ranking is a grid of the defined columns, so a measured figure of a problem that fits
        // no column stays on the page of the problem instead of adding a row here; by default
        // only the major columns with the numbers are shown and the edit menu leads to the
        // full table with every column and the variance of each number; a row whose numbers are
        // all in a column left out is no part of the ranking either, e.g. the reward ratio row
        // of a problem, so the ranking shows the rows with a number only
        return $this->table_with_related_columns($phr->obj(), $msg, $dto, true, false, $url_array,
            true, value_list::COLUMN_TIERS_EX_MAIN, false, true, $child_lst, intro_html: $intro_html);
    }

    /**
     * the explanation of the start view below the title of its table e.g. how to adjust the assumptions of the global
     * problems (start_list)
     *
     * @param string|null $text the description of the pinned view of the start view (config.yaml startup > pinned
     *                          views > problems) of the config, which an admin can change (START_INTRO_NAMES)
     * @return string the html code of the explanation as a paragraph, '' without a text
     */
    function start_intro(?string $text): string
    {
        $html = new html_base();
        return ($text ?? '') == '' ? '' : $html->p($html->esc($text));
    }

    /**
     * the explanation of the start view in the language of the page: the description of its pinned view below the
     * code id of the language (config.yaml startup > pinned views > problems > de > description), else the one of the
     * view itself
     *
     * @param config|null $cfg the frontend config of the pod with the descriptions
     * @param string|null $lan the code id of the language of the page e.g. "de", null if the url names none
     * @param array $lan_codes the code ids of the languages, whose descriptions are never the one of the view itself
     * @return string|null the text of the explanation or null if the config has none
     */
    function start_intro_text(?config $cfg, ?string $lan, array $lan_codes): ?string
    {
        $result = null;
        if ($this->is_other_language($lan)) {
            $result = $cfg?->text_by([...self::START_INTRO_NAMES, $lan]);
        }
        // the description of a language has the code id of the language as one of its names
        return $result ?? $cfg?->text_by(self::START_INTRO_NAMES, $lan_codes);
    }

    /**
     * @param string|null $lan the code id of the language of the page e.g. "de", null if the url names none
     * @return bool true if the page is in another language than the default language, whose texts the api sends
     */
    private function is_other_language(?string $lan): bool
    {
        return $lan != null and $lan != languages::DEFAULT;
    }

    /**
     * load all data of the start view table into the request cache, so that the creation of the
     * html needs no backend call: the page phrase, the values and results of its children with
     * their links and the children of the list triples; each part is loaded only once per cache
     *
     * @param data_object $dto the request cache to fill
     * @param user_message $msg to report a problem of an api message to the user
     * @return phrase the page phrase of the start view
     */
    function add_start_page_data(data_object $dto, user_message $msg): phrase
    {
        $phr = $this->start_page_phrase($dto, $msg);
        // the children are loaded last, so with them all data of the table is in the cache and
        // the checks of the other parts are not repeated for each render; without the api the
        // children cannot be loaded, so an offline cache keeps none
        if ($dto->start_lst_children == null) {
            $this->add_start_page_cache($dto, $phr, $msg);
            if ($dto->online) {
                $dto->start_lst_children = $this->start_page_children($dto, $phr, $msg);
            }
        }
        return $phr;
    }

    /**
     * the page phrase of the start view, which is "global problem", with the phrases it is
     * built from
     *
     * the row column is headed by the phrase that the page phrase is built from ("problem"), and
     * a load by name does not carry that phrase; the triples that link a problem to the page
     * phrase do, so on a cold cache the page phrase is taken from them, and it is kept in the
     * cache, so that every later component of the page finds it by its code id, which is the
     * same in every language, while the api sends the name in the language of the page
     *
     * @param data_object $dto the request cache, which gets the page phrase and its links
     * @param user_message $msg to report a problem of an api message to the user
     * @return phrase the page phrase of the start view
     */
    private function start_page_phrase(data_object $dto, user_message $msg): phrase
    {
        $result = $dto->phr_lst->get_by_code_id(triples::GLOBAL_PROBLEM_CODE_ID);
        if ($result == null) {
            $child_lst = new phrase_list();
            if ($child_lst->load_related_by_code_id(
                triples::GLOBAL_PROBLEM_CODE_ID, foaf_direction::DOWN, $msg)) {
                $dto->add_phrases($child_lst, $msg);
                // every child is a triple that links to the page phrase, so the first one
                // carries it; the sort makes the pick deterministic
                $child_lst->sort_by_impact();
                $first = $child_lst->lst()[0];
                if ($first->is_triple()) {
                    $result = $first->obj()->get_to();
                }
            }
            if ($result != null) {
                // the page phrase is no link, so it is added to the cache on its own
                $page_lst = new phrase_list();
                $page_lst->add_phrase($result);
                $dto->add_phrases($page_lst, $msg);
            }
        }
        if ($result == null) {
            // no problem is linked to the page phrase, so the table has no row, but the page
            // phrase itself is still needed to head the empty table; by name, because the phrase
            // api has no code id parameter (docs/llm/dev-log/2026-12-10_start_view_code_id.md)
            $result = new phrase();
            $result->load_by_name(triples::GLOBAL_PROBLEM, $msg);
        }
        return $result;
    }

    /**
     * TODO Prio 1 avoid this exception
     * add the phrases and the values that the table of the start view needs to the request cache
     *
     * each step is skipped if the cache already has that data, so a unit test that fills the
     * cache upfront needs no api call at all; an offline cache is never filled from the api,
     * like add_column_definitions, so the empty result list of a unit test is not filled with
     * the results of the pod, which would repeat the groups of the test values
     *
     * @param data_object $dto the request cache to fill
     * @param phrase $phr the page phrase of the start view, which is "global problem"
     * @param user_message $msg to report a problem of an api message to the user
     * @return void
     */
    private function add_start_page_cache(data_object $dto, phrase $phr, user_message $msg): void
    {
        if (!$dto->online) {
            return;
        }
        // "global problem" itself is in no value group, so the rows are the phrases that a
        // triple links to it; without those triples the table finds no value at all
        if ($dto->phr_lst->child_phrases($phr)->is_empty()) {
            $child_lst = new phrase_list();
            if ($child_lst->load_related_by_code_id(
                triples::GLOBAL_PROBLEM_CODE_ID, foaf_direction::DOWN, $msg)) {
                $dto->add_phrases($child_lst, $msg);
            }
        }
        $this->add_column_definitions($dto, $msg);
        // the values belong to the problems and not to "global problem", so they are loaded for
        // the children
        if ($dto->val_lst->is_empty()) {
            $val_lst = new value_list();
            if ($val_lst->load_by_phr_lst($dto->phr_lst->child_phrases($phr), $msg)) {
                $dto->val_lst = $val_lst;
            }
        }
        // a column of the ranking can be calculated instead of measured, e.g. the reward ratio,
        // and such a number is a result, so the results of the problems are loaded like their
        // values and shown in the same table
        if ($dto->res_lst->is_empty()) {
            $res_lst = new result_list();
            if ($res_lst->load_by_phrase_list($dto->phr_lst->child_phrases($phr), $msg)) {
                $dto->set_result_list($res_lst);
            }
        }
        // a defined column that no number carries names a phrase of the row instead of a number,
        // e.g. the solution column shows the solution of the problem row; the table recognises
        // that phrase by the triple that links it to the column, e.g. "reduce climate gas
        // emissions is a solution", so the links of every phrase of the numbers are loaded once;
        // the results are included, because a row whose numbers are all calculated names its
        // solution only in the phrases of its results
        $num_lst = clone $dto->val_lst;
        $num_lst->add_results($dto->res_lst, $msg);
        $num_phr_lst = $num_lst->phrase_list();
        if (!$num_phr_lst->is_empty() and !$this->column_links_loaded($dto)) {
            $lnk_lst = new phrase_list();
            if ($lnk_lst->load_related_by_ids($num_phr_lst, foaf_direction::UP, $msg)) {
                $dto->add_phrases($lnk_lst, $msg);
            }
        }
    }

    /**
     * the children of the list triples of the start view, e.g. every reason that "populism
     * reason" links, which names more phrases than the numbers of its row carry, so that the
     * ", ..." behind a cell counts all of them, and with the same call the triples that link to a
     * problem, e.g. "global climate change cost 2026 refines global warming", which name the
     * calculators of the row; a second call adds the links of these calculators, e.g. that the
     * same calculator refines "potential loss", so that each number opens the calculator that
     * explains it (phrase_list::calculator_url); they are kept out of the request cache,
     * because the cache also fills e.g. the phrase selectors of later pages
     *
     * @param data_object $dto the request cache with the links of the numbers of the table
     * @param phrase $phr the page phrase of the start view, whose children are the problems of the rows
     * @param user_message $msg to report a problem of an api message to the user
     * @return phrase_list the children of the list triples and of the problems with the links of the calculators, empty offline
     */
    private function start_page_children(data_object $dto, phrase $phr, user_message $msg): phrase_list
    {
        $result = new phrase_list();
        $lst_phr_lst = $dto->phr_lst->column_list_phrases($dto->phr_lst->column_ids());
        foreach ($dto->phr_lst->child_phrases($phr)->lst() as $row_phr) {
            if (!$lst_phr_lst->has_id($row_phr->id())) {
                $lst_phr_lst->add_phrase($row_phr);
            }
        }
        if ($dto->online and !$lst_phr_lst->is_empty()) {
            $result->load_related_by_ids($lst_phr_lst, foaf_direction::DOWN, $msg);
        }
        // all phrases that a calculator refines are needed to select it for a number, so the links
        // are loaded for every calculator at once; the merge skips the triples loaded already
        $calc_lst = $result->calculators();
        $calc_lnk_lst = new phrase_list();
        if (!$calc_lst->is_empty() and $calc_lnk_lst->load_related_by_ids($calc_lst, foaf_direction::UP, $msg)) {
            $result->merge($calc_lnk_lst, $msg);
        }
        return $result;
    }

    /**
     * add the column definitions of the system column tiers to the request cache, so that a
     * value table shows the defined columns in the defined order instead of falling back to
     * the impact ranking; skipped if the cache already has a definition, so a unit test that
     * fills the cache upfront needs no api call, and skipped offline, because the request
     * cache of a unit test has no api to ask
     *
     * @param data_object $dto the request cache to fill
     * @param user_message $msg to report a problem of an api message to the user
     * @return void
     */
    private function add_column_definitions(data_object $dto, user_message $msg): void
    {
        if ($dto->online and $dto->phr_lst->column_ids() == []) {
            $col_lst = new phrase_list();
            if ($col_lst->load_column_definitions($msg)) {
                $dto->add_phrases($col_lst, $msg);
            }
        }
    }

    /**
     * true if the request cache already links a phrase to a defined table column
     *
     * e.g. the triple "reduce climate gas emissions is a solution" links a solution to the
     * solution column; one such link is enough, because they are loaded for all columns at once
     *
     * @param data_object $dto the request cache to check
     * @return bool true if the links of the column phrases are already cached
     */
    private function column_links_loaded(data_object $dto): bool
    {
        $result = false;
        $col_phr_lst = $dto->phr_lst->column_phrases();
        foreach ($dto->phr_lst->column_ids() as $col_id) {
            $col_phr = $col_phr_lst[$col_id] ?? null;
            if ($col_phr != null and !$dto->phr_lst->child_phrases($col_phr)->is_empty()) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @return string the html code of the results that changes if the pending user change is confirmed
     */
    function result_changes(
        result_list|db_object $dbo
    ): string
    {
        return $dbo->display();
    }

}
