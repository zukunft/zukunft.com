<?php

/*

    test/unit/system.php - unit testing of the system functions
    -------------------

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

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_LOG . 'change_field.php';
include_once paths::MODEL_LOG . 'change_table.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::MODEL_VIEW . 'term_view.php';
include_once paths::SHARED_ENUM . 'user_statuum.php';
include_once paths::SHARED_TYPES . 'component_types.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'ref_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED_CONST . 'files.php';
include_once paths::SHARED_CONST . 'refs.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once paths::SHARED_CONST . 'sources.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'language_codes.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'source_types.php';
include_once paths::SHARED_HELPER . 'Translator.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'markdown.php';
include_once html_paths::HTML . 'pinned_pages.php';
// the frontend first, because it loads the web sandbox classes in the order they need
include_once html_paths::WEB . 'frontend.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::SANDBOX . 'sandbox.php';
include_once html_paths::SANDBOX . 'sandbox_code_id.php';
include_once html_paths::SANDBOX . 'sandbox_link.php';
include_once html_paths::SANDBOX . 'sandbox_named.php';
include_once html_paths::SANDBOX . 'sandbox_typed.php';
include_once html_paths::SANDBOX . 'sandbox_value.php';
include_once test_paths::UTILS . 'code_test_coverage.php';
include_once test_paths::UTILS . 'code_user_message_exceptions.php';
include_once test_paths::UTILS . 'json_validation.php';
include_once test_paths::UTILS . 'math_function_report.php';
include_once test_paths::UTILS . 'test_cleanup.php';
include_once test_paths::UTILS . 'test_differences.php';
include_once test_paths::UTILS . 'test_object_overview.php';
include_once test_paths::UTILS . 'test_timing.php';
include_once test_paths::UTILS . 'wikidata_ref_check.php';
include_once test_paths::UNIT_WORKFLOW . 'url_test_base.php';
include_once test_paths::UNIT_WORKFLOW . 'ref_url_tests.php';
include_once test_paths::UNIT_WORKFLOW . 'signup_url_tests.php';
include_once test_paths::CREATE . 'test_db_load.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CONST . 'triple_names.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files as files_cfg;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\enum\user_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\language_codes;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\source_types;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\markdown;
use Zukunft\ZukunftCom\main\php\web\html\pinned_pages;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object as db_object_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox as sandbox_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_code_id as sandbox_code_id_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_link as sandbox_link_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_named as sandbox_named_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_typed as sandbox_typed_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_value as sandbox_value_ui;
use Zukunft\ZukunftCom\test\php\utils\code_test_coverage;
use Zukunft\ZukunftCom\test\php\utils\code_user_message_exceptions;
use Zukunft\ZukunftCom\test\php\utils\json_validation;
use Zukunft\ZukunftCom\test\php\utils\math_function_report;
use Zukunft\ZukunftCom\test\php\utils\test_base;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\utils\test_differences;
use Zukunft\ZukunftCom\test\php\utils\test_object_overview;
use Zukunft\ZukunftCom\test\php\utils\test_timing;
use Zukunft\ZukunftCom\test\php\utils\wikidata_ref_check;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\unit_workflow\ref_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\signup_url_tests;
use Zukunft\ZukunftCom\test\php\unit_workflow\url_test_base;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use ReflectionClass;
use ReflectionClassConstant;
use ReflectionMethod;

class coding_rule_tests
{

    // the app areas that can use a global var (shown in docs/code_object_name_exceptions.md)
    private const string AREA_BACKEND = 'backend';
    private const string AREA_FRONTEND = 'frontend';
    private const string AREA_BOTH = 'both';

    // the max number of chars of a line of docs/code_functions_all.md; a longer line is wrapped,
    // never cut, because the file is the complete list of the function order errors and a cut line
    // would hide the function that has to be moved (see md_wrap)
    const int MD_MAX_LINE_LEN = 120;
    // a command that no server has
    const string MISSING_COMMAND = 'zukunft_missing_command';
    // a language without a translation file and a message id that no translation file has, for the negative tests
    const string TRANSLATION_NO_FILE = 'system_test_no_file';
    const string TRANSLATION_NO_TEXT = 'system_test_no_text';
    // a welcome text that en.yaml does not have and the key of a text of the start page that config.yaml does not have,
    // which the check of the translations of the start page lists
    const string WELCOME_TEXT_CHANGED = 'Welcome to a changed zukunft.com.';
    const string START_TEXT_NEW = 'new text';
    // a markdown text with a heading in a code block, which is no heading, and its headings per level
    const array HEADING_SAMPLE = ['# Title', 'text', '```', '# a comment of a script', '```', '## Part', '  ## Indented part'];
    const array HEADING_SAMPLE_COUNTS = ['#' => 1, '##' => 2];
    const array HEADING_SAMPLE_SHORT_COUNTS = ['#' => 1, '##' => 1];
    // the start of the generated report of the missing translations (see write_translation_findings)
    const string TRANSLATION_FINDINGS_HEADER = '# Translation findings' . "\n\n"
        . 'generated by coding_rule_tests::write_translation_findings (src/test/php/unit/coding_rule_tests.php) - do not edit manually' . "\n\n"
        . 'every message needs a text in the translation file of each main language (languages::MAIN_LANGUAGES) '
        . 'and in every other translation file, '
        . 'except in the system language, which shows the message id itself, and each document of the about page '
        . 'needs a translation with the same headings per level, which src/main/resources/translations/docs.csv names' . "\n\n";
    const string TRANSLATION_FINDINGS_NONE = 'no findings';
    // the German names of the word "percent" for the tests of the translation checks of json_validation
    const string TRL_NAME_DE = 'Prozent';
    const string TRL_NAME_DE_OTHER = 'Prozentsatz';
    // the English description of the word "percent", which each main language needs a translation of
    const string TRL_DESCRIPTION = 'a number of hundredths';
    // a kind of evidence, which is no source type
    const string SOURCE_TYPE_UNKNOWN = 'meta-analysis';
    // word names for the tests of the joined word checks of json_validation
    const string WORD_HYPHEN = 'smoke-free';
    const string WORD_HYPHEN_PROPER = 'Guinea-Bissau';
    const string WORD_HYPHEN_DATE = '2024-12-31';
    const string WORD_DIGIT_LETTER = 'CO2eq';
    const string WORD_COMBINED = 'CHFPerShare';
    const array WORD_COMBINED_PARTS = ['chf', 'per', 'share'];
    const string WORD_UNIT_SYMBOL = 'kWh';
    const string WORD_WITH_PREFIX = 'pre-carriage';
    // a slash, a middle dot and a dot operator join the symbols of a unit, also between upper case parts
    const array WORD_UNIT_JOINED = ['CHF/MWh', 'kWp·a', 'kW⋅h'];
    const string WORD_ACRONYM_SLASH = 'P/E';
    const string WORD_ABBREVIATION = 'St. Gallen';
    const string WORD_PROPER = 'Burkina Faso';
    const string WORD_PROPER_COMBINED = 'South Africa';
    const array WORD_PROPER_COMBINED_PARTS = ['south', 'africa'];
    const string WORD_PROPER_BRACKET = 'Saint Martin (French part)';
    const string WORD_PROPER_LOWER_PART = 'Saint Martin french part';
    // the label of a wikidata item with a lower case part and its key, as the wikidata import of the dollar writes it
    const string WORD_WIKIDATA = 'United States dollar';
    const string WORD_WIKIDATA_KEY = 'Q4917';
    const string WORD_ISIN = 'DE000BASF111';
    const string WORD_ISIN_WRONG_CHECK_DIGIT = 'DE000BASF112';
    const string WORD_ISIN_COMBINED = 'US02209S1033';
    const array WORD_ISIN_COMBINED_PARTS = ['us', 's'];
    // the words with several meanings that the data names only by a meaning (json_word_meaning_tests)
    const array WORDS_WITH_MEANINGS = [word_names::UNION, word_names::MULTIPLE, word_names::ETH, word_names::RP];
    // a test log with three timeouts, one with a test name that contains " section ", and lines that are no timeout:
    // an ok line, a progress line, a failed test and a section header that names a timeout
    const string TIMEOUT_NAME = 'word load section by id';
    const string TIMEOUT_API_NAME = 'api get word';
    const string TIMEOUT_LOG = "000.0000 db read word \n"
        . "003.0000 ok word load, took 0.01 seconds\n"
        . "004.0000 progress: running db_read, 3.2 sec after \"timeout: word load\"\n"
        . "005.0000 timeout: " . self::TIMEOUT_NAME . ", took 4.5 of max 2 sec, section db_read: 3.1 sec"
        . " [load word: 2.5 sec, others below 0.5 sec: 0.6 sec], not_specified: 1.2 sec -> measured 4.3 / unmeasured 0.2\n"
        . "006.0000 ERROR add word view: \n"
        . "006.0000 actual: timeout: inside a failed test, took 9 of max 1 sec\n"
        . "006.0000 , took 0.1178 seconds\n"
        . "007.0000 api timeout check \n"
        . "009.0000 timeout: " . test_base::SWITCH_NAME . ", took 30.5 of max 20 sec\n"
        . "010.0000 timeout: " . self::TIMEOUT_API_NAME . ", took 3 of max 2 sec, section api: 2.9 sec\n";
    // the first timeout of TIMEOUT_LOG: section, runtime, test name, seconds, limit and the time categories with steps
    const array TIMEOUT_EXPECTED = ['db read word', 5.0, self::TIMEOUT_NAME, 4.5, 2.0, [
        'db_read' => [3.1, ['load word' => 2.5, 'others below 0.5 sec' => 0.6]],
        'not_specified' => [1.2, []]
    ]];
    // a wbgetentities answer with the item of mathematics, a page without item and an id without item
    const string WIKIDATA_ANSWER = '{"entities":{"-1":{"site":"enwiki","title":"Maths","missing":""},'
        . '"' . refs::MATH_KEY . '":{"type":"item","id":"' . refs::MATH_KEY . '",'
        . '"labels":{"en":{"language":"en","value":"' . words::MATH . '"}},'
        . '"sitelinks":{"enwiki":{"site":"enwiki","title":"' . refs::MATH_WIKIPEDIA_KEY . '","badges":[]}}},'
        . '"' . refs::CHANGE_NEW_KEY . '":{"id":"' . refs::CHANGE_NEW_KEY . '","missing":""}},"success":1}';
    // the answer of wikidata to a request with an id that is too big, which fails the whole request
    const string WIKIDATA_ERROR_ID = 'Q99999999999999';
    const string WIKIDATA_ERROR_ANSWER = '{"error":{"code":"no-such-entity","id":"' . self::WIKIDATA_ERROR_ID . '"}}';
    // a wikipedia page that redirects to the page of mathematics and the answer of wikipedia that says so
    const string WIKIPEDIA_REDIRECT = 'Maths';
    const string WIKIPEDIA_REDIRECT_ANSWER = '{"batchcomplete":"","query":{"redirects":[{"from":"'
        . self::WIKIPEDIA_REDIRECT . '","to":"' . refs::MATH_WIKIPEDIA_KEY . '"}],"pages":{}}}';
    // a wikipedia ref with an underscore and a section, and the page title that wikidata links
    const string WIKIPEDIA_SLUG = 'mathematical_constant#Pi';
    const string WIKIPEDIA_TITLE = 'Mathematical constant';
    // the seeded verbs that no code reads: a verb that is added to verbs.json without code that reads it fails
    // verb_code_read_tests, and so does a verb of this list as soon as code reads it, so that the list stays exact
    const array VERBS_WITHOUT_CODE = [
        // only used by the triples of the data, whose meaning is shown, but not calculated
        verbs::BETWEEN, verbs::BY_PARTS, verbs::CAN_HAVE, verbs::CAN_GET, verbs::SCALED, verbs::WEIGHTED,
        verbs::EXPECTED_FROM, verbs::CAN_CAUSE, verbs::INFLUENCE, verbs::REDUCES, verbs::COMPETES, verbs::ISSUE,
        verbs::EXPLAINS, verbs::EVIDENCE,
        // neither read by code nor used by the main data, they wait for their code (docs/llm/json_structure.md)
        verbs::SELECTOR, verbs::TIME_STEP, verbs::TERM_STEP, verbs::ENABLES, verbs::ADDS_TO, verbs::AIMS_TO_TRIGGER,
        verbs::LOWERS_BARRIER, verbs::USED_BY, verbs::CAN_BE_MADE_OF, verbs::CAN_BE_PACKED_IN, verbs::ANALOGOUS,
        verbs::SINGLE_ATTEMPT, verbs::TERM_NEED_STEP
    ];
    // the potential loss that the add view asks for, a global problem with its potential loss and one without
    const array MANDATORY_VALUE_SAMPLE = [
        json_fields::TRIPLES => [
            [
                json_fields::NAME => triple_names::GLOBAL_PROBLEM_LOSS,
                json_fields::EX_FROM => triple_names::GLOBAL_PROBLEM,
                json_fields::EX_VERB => verbs::HAS_NAME,
                json_fields::EX_TO => triple_names::POTENTIAL_LOSS
            ],
            [
                json_fields::EX_FROM => triple_names::GLOBAL_PROBLEM_LOSS,
                json_fields::EX_VERB => verbs::CAN_BE_NAME,
                json_fields::EX_TO => triples::SYSTEM_ADD_MANDATORY
            ],
            [
                json_fields::EX_FROM => word_names::POPULISM,
                json_fields::EX_VERB => verbs::IS_NAME,
                json_fields::EX_TO => triple_names::GLOBAL_PROBLEM
            ],
            [
                json_fields::EX_FROM => word_names::POVERTY,
                json_fields::EX_VERB => verbs::IS_NAME,
                json_fields::EX_TO => triple_names::GLOBAL_PROBLEM
            ]
        ],
        json_fields::VALUES => [
            [json_fields::WORDS => [word_names::POPULISM, triple_names::POTENTIAL_LOSS], json_fields::NUMBER => 1]
        ]
    ];

    // the text of a stub that a child class must overwrite e.g. 'name not overwritten by ' . $this::class
    const string STUB_MARK = 'not overwritten by';
    // a date of a json field formatted by a literal e.g. $vars[json_fields::TIME] = $time->format('Y-m-d')
    // instead of DateTimeInterface::ATOM or a named const, so that every json date has the same format
    const string JSON_DATE_LITERAL_PATTERN = '/\$vars\[.*->format\(\s*[\'"]/';
    // a pinned database id of a view or a verb or a list of them, but not a list of code ids e.g. views::ADD_MASKS_CODE_IDS
    const string PINNED_ID_PATTERN = '/\b(?:views?|verbs)(?:_shared)?::(?!\w*_CODE_IDS?\b)[A-Z]\w*_IDS?\b/';
    // the only functions of the production code that use pinned ids: the dummy list of the unit tests and the link that
    // the setup writes to the still empty database, whose system rows always have the pinned ids
    const array PINNED_ID_METHODS = [[verb_list::class, 'load_dummy'], [term_view::class, 'set_math_start']];
    // the creation of the bare shared message, which an http entry point replaces by the message of its layer
    const string BARE_MESSAGE_MARK = 'new Message(';
    // the file extension of a php class file e.g. of an enum class that is named like its code link csv
    const string PHP_EXT = '.php';
    // the suffixes of the consts that repeat the id, the name and the description of a code link csv row
    const string CSV_ID_SUFFIX = '_ID';
    const string CSV_NAME_SUFFIX = '_NAME';
    const string CSV_COM_SUFFIX = '_COM';
    // the value of an empty field of a code link csv e.g. a missing description
    const string CSV_NULL = 'NULL';
    // the end of the name column of a code link csv e.g. user_status_name or type_name
    const string CSV_NAME_COLUMN_SUFFIX = '_name';

    // the continuation lines of a wrapped md line start with this marker plus the indent of the
    // line that is continued, so that a wrapped line is not read as an own entry of the tree
    const string MD_WRAP_MARKER = '    ';

    // use path that does not need to be included
    const array PATH_NO_INCLUDE = [
        'PgSql\Connection',
        'Random\RandomException',
        'Zukunft\ZukunftCom\main\php\cfg\const\paths',
        'Zukunft\ZukunftCom\main\php\web\const\paths',
        'Zukunft\ZukunftCom\test\php\const\paths'
    ];

    // the web base classes of the page objects, which are never shown as a page themselves, so
    // they keep the switch icon of sandbox::HAS_EDIT_VIEW and the inherited word edit view of
    // db_object for their children e.g. word, which sets its own edit view
    const array WEB_SANDBOX_BASE_CLASSES = [
        sandbox_code_id_ui::class,
        sandbox_link_ui::class,
        sandbox_named_ui::class,
        sandbox_typed_ui::class,
        sandbox_value_ui::class,
    ];

    // a script that is not in the repo folder http/, for the positive test of the retired script links
    const string RETIRED_SCRIPT_SAMPLE = 'view_select';
    // the file types of src/ that can link to a script
    const array RETIRED_SCRIPT_FILE_TYPES = [test_files::PHP, test_files::JS, test_files::HTML, test_files::JSON];
    // the generated resources are never edited by hand: their links come from the code that the check reads
    const array RETIRED_SCRIPT_SKIP_PATHS = [test_paths::RESOURCE];

    function run(test_cleanup $t): void
    {

        // init
        $t->name = 'code_rule->';
        $t->resource_path = 'db/system/';
        $t->usr_system = $t->user_system();

        // start the test section (ts)
        $ts = 'unit code rules ';
        $t->header($ts);


        /*
         * system consistency SQL creation tests
         */

        $t->subheader($ts . 'class tree');

        // building the class / function tree over the whole source takes clearly longer than a
        // normal unit function, so a generous timeout is used to avoid a false timeout
        $test_name = 'check that the docs with all objects is updated';
        $md_txt = $this->php_class_tree();
        $obj_upd = $t->assert_file($test_name, $md_txt, test_files::DOCS_OBJECTS, '', '', $t::TIMEOUT_LIMIT_LONG);

        $test_name = 'check that the docs with all function is updated';
        $md_txt = $this->php_function_tree();
        $fnc_upd = $t->assert_file($test_name, $md_txt, test_files::DOCS_FUNCTIONS, '', '', $t::TIMEOUT_LIMIT_LONG);

        $test_name = 'check that the docs with the unit test coverage is updated';
        $md_txt = new code_test_coverage()->md();
        $t->assert_file($test_name, $md_txt, test_files::DOCS_TEST_COVERAGE, '', '', $t::TIMEOUT_LIMIT_LONG);

        $test_name = 'check that the docs with the math functions is updated';
        $mth = new math_function_report();
        if ($mth->has_node()) {
            $md_txt = $mth->md();
            $t->assert_file($test_name, $md_txt, test_files::DOCS_MATH, '', '', $t::TIMEOUT_LIMIT_LONG);
        } else {
            $t->dsp_warning('node is not installed, so the docs with the math functions are not checked');
        }
        // php always exists here, a command with this name never
        $test_name = 'an installed command is found';
        $t->assert_true($test_name, $mth->has_node(PHP_BINARY));
        $test_name = '... but not a missing one';
        $t->assert_false($test_name, $mth->has_node(self::MISSING_COMMAND));

        // the report names the evaluator without a function and the text with a different result
        $test_name = 'a function without the expected result in an evaluator is reported as missing there';
        $fnc_lst = ['+' => ['addition', '2 + 3', '5']];
        $gaps = $mth->function_gaps(['2 + 3' => ['a' => '5', 'b' => math_function_report::NO_NUMBER]], $fnc_lst);
        $t->assert($test_name, $gaps, ['+' => ['b']]);
        $test_name = '... but not if every evaluator gives the expected result';
        $gaps = $mth->function_gaps(['2 + 3' => ['a' => '5', 'b' => '5']], $fnc_lst);
        $t->assert($test_name, $gaps, []);
        $test_name = 'an edge case with a different number is reported as a difference';
        $diffs = $mth->edge_diffs(['1 / 0' => ['a' => '0', 'b' => math_function_report::NO_NUMBER]]);
        $t->assert($test_name, $diffs, ['1 / 0']);
        // negative: the same number in another notation of php and javascript is no difference
        $test_name = '... but not the same number in another notation';
        $diffs = $mth->edge_diffs(['big' => ['a' => '1e+22', 'b' => '1.0e+22'], 'small' => ['a' => '3e-5', 'b' => '0.00003']]);
        $t->assert($test_name, $diffs, []);
        $test_name = 'the functions of a formula are counted without the phrase names';
        $used = $mth->used_functions(['"a" = sqrt( "log(b)" )', '"c" = sqrt( 2 ) ^ 2']);
        $t->assert($test_name, $used, ['^' => [1, '"c" = sqrt( 2 ) ^ 2'], 'sqrt' => [2, '"a" = sqrt( "log(b)" )']]);
        // negative: a formula without a function has nothing to count
        $test_name = '... and a formula without a function is not counted';
        $t->assert($test_name, $mth->used_functions(['"a" = ( "b" + 1 ) * 2']), []);
        $test_name = 'a number is written without a zero fraction';
        $t->assert($test_name, $mth->number_text(5.0), '5');
        // negative: no number stays visible as no number and never becomes a zero
        $test_name = '... and no number as no number';
        $t->assert($test_name, $mth->number_text(null), math_function_report::NO_NUMBER);

        // each math operation has one symbol, so a formula of the data uses no second spelling
        $test_name = 'no formula of the data uses a second symbol of a math operation';
        // reads all json files of the data
        $t->assert($test_name, $mth->symbols_to_replace($mth->data_expressions()), [], $t::TIMEOUT_LIMIT_LONG);
        $test_name = 'a second symbol of a math operation is reported with the symbol to use';
        $t->assert($test_name, $mth->symbols_to_replace(['"a" = 2 × 3']), ['× instead of *: "a" = 2 × 3']);
        // negative: the symbol to use and a phrase name in quotes are not reported
        $test_name = '... but not the symbol to use';
        $t->assert($test_name, $mth->symbols_to_replace(['"a" = 2 * 3']), []);
        $test_name = '... and not a char of a phrase name';
        $t->assert($test_name, $mth->symbols_to_replace(['"a×b" = 2 * 3']), []);

        // the never called list of the coverage report counts the calls and the quoted names
        // of every function in the code, so that a function that nothing calls is listed
        $test_name = 'an object call and a static call are counted as a call of the function';
        $cov = new code_test_coverage();
        $cnt_lst = [];
        $name_lst = [];
        $cov->code_calls(['$wrd->save($msg);', 'user::system();', "\$hooks = ['reset'];", 'function load(): void'],
            $cnt_lst, $name_lst);
        $t->assert($test_name, (string)($cnt_lst['save'] ?? 0) . ',' . (string)($cnt_lst['system'] ?? 0), '1,1');
        $test_name = 'a quoted function name is counted as a name, because a callable or a property hook uses it';
        $t->assert($test_name, (string)($name_lst['reset'] ?? 0), '1');
        // negative: a declaration and a quoted name are no calls
        $test_name = 'a function declaration is not counted as a call';
        $t->assert_key_not_exists($test_name, 'load', $cnt_lst);
        $test_name = '... and a quoted name is not counted as a call either';
        $t->assert_key_not_exists($test_name, 'reset', $cnt_lst);

        // the modifier of a function can be on the line before, which must not make a private function public
        $test_name = 'a function with the private modifier on the line before is not listed as public';
        $fnc_lst = $cov->public_functions(["    private\n", "    function db_insert(): void\n", "    function save(): bool\n"]);
        $t->assert($test_name, $fnc_lst, ['save']);
        // negative: a line with other code before the function does not hide it
        $test_name = '... but a function after a line with other code stays public';
        $fnc_lst = $cov->public_functions(["    private int \$id = 0;\n", "    function load(): void\n"]);
        $t->assert($test_name, $fnc_lst, ['load']);

        // the report lists the functions without any test before the functions with too few tests
        $test_name = 'a function without a test call is listed as without any test';
        $cls_lst = ['word' => ['load', 'save']];
        $cnt_lst = ['load' => 1];
        $low_cnt = 0;
        $no_test_md = $cov->section_md('main backend', $cls_lst, $cnt_lst, [], [], true, $low_cnt);
        $t->assert_text_contains($test_name, $no_test_md, 'save - 0 unit test calls');
        $test_name = '... in a section named by the number of these functions';
        $t->assert_text_contains($test_name, $no_test_md, '1 functions of main backend have no test at all');
        // negative: a function with one test call is not listed as without any test
        $test_name = 'a function with a test call is not listed as without any test';
        $t->assert_text_not_contains($test_name, $no_test_md, 'load');
        $test_name = 'a function with too few test calls is listed as incomplete';
        $incomplete_md = $cov->section_md('main backend', $cls_lst, $cnt_lst, [], [], false, $low_cnt);
        $t->assert_text_contains($test_name, $incomplete_md, 'load - 1 unit test calls');
        $test_name = '... in a section named by the number of incomplete functions';
        $t->assert_text_contains($test_name, $incomplete_md, '1 functions of main backend have incomplete tests');
        // negative: a function without a test call is not listed as incomplete
        $test_name = 'a function without a test call is not listed as incomplete';
        $t->assert_text_not_contains($test_name, $incomplete_md, 'save');

        // the test timing report takes the time from one section header of a test log to the next
        $tim = new test_timing();
        $test_name = 'a log line is split into its runtime seconds and its text';
        $t->assert($test_name, $tim->line_parts('1463.5311 workflow start '), [1463.5311, 'workflow start']);
        // negative: a line without the timestamp of the log writer is no log line
        $test_name = '... but a line without a timestamp is no log line';
        $t->assert_null($test_name, $tim->line_parts('workflow start'));
        $test_name = 'a section header is a line with only the header text';
        $t->assert_true($test_name, $tim->is_header('db write triple delete only if not used'));
        // negative: the lines of a failed test, an update and a php warning are no header
        $test_name = '... but not the line of a failed test, an update, a timeout or a php warning';
        $no_headers = ['ERROR add triple view: ', 'updated /var/www/html/test.html', 'timeout: the table page shows',
            'PHP Warning:  unexpected NAN', '#0 /home/test.php(466): run()', 'ok word add', '{main}', '<div>table</div>'];
        $t->assert($test_name, array_values(array_filter($no_headers, fn($txt) => $tim->is_header($txt))), []);
        $log = "000.0000 Start of all zukunft.com tests \n"
            . "002.0000 unit word \n"
            . "005.0000 unit word sql read\n"
            . "006.0000 ERROR add word view: \n"
            . "006.0000 diff: 12835//+ value=\"62\">is alternative follower of\n"
            . "006.0000 actual: <!DOCTYPE html>\n"
            . "006.0000 expected: <!DOCTYPE html>\n"
            . "006.0000 , took 0.1178 seconds\n"
            . "010.0000 db write word \n"
            . "030.0000 db read word \n"
            . "031.0000 unit verb \n"
            . "040.0000 updated /var/www/html/test.html\n";
        $test_name = 'the time of a section ends at the next header, and an error block belongs to its section';
        $sec_lst = $tim->sections($log);
        $t->assert($test_name, array_map(fn($sec) => [$sec[0], $sec[1]], $sec_lst), [
            ['Start of all zukunft.com tests', 2.0], ['unit word', 3.0], ['unit word sql read', 5.0],
            ['db write word', 20.0], ['db read word', 1.0], ['unit verb', 9.0]]);
        // the groups run at the same time (test_processes), so the output of the next group starts with an earlier time
        $test_name = 'a section ends with its last line if the next group has started earlier';
        $grp_log = "010.0000 db read a\n015.0000 updated a.html\n002.0000 db read b\n008.0000 updated b.html\n020.0000 db read c\n";
        $grp_lst = $tim->sections($grp_log);
        $t->assert($test_name, array_map(fn($sec) => [$sec[0], $sec[1]], $grp_lst),
            [['db read a', 5.0], ['db read b', 18.0], ['db read c', 0.0]]);
        $test_name = 'the time of the sections is summed by the first word of the header';
        $t->assert($test_name, $tim->sums($sec_lst, 1), ['db' => 21.0, 'unit' => 17.0, 'Start' => 2.0]);
        $test_name = '... and by the first two words, the slowest first';
        $t->assert($test_name, $tim->sums($sec_lst, 2),
            ['db write' => 20.0, 'unit verb' => 9.0, 'unit word' => 8.0, 'Start of' => 2.0, 'db read' => 1.0]);
        $test_name = 'the report names the total and the slowest section';
        $tim_md = $tim->md($log, 2);
        $t->assert_text_contains($test_name, $tim_md, '| db write word | 20.0 |');
        // negative: only the given number of slowest sections is listed
        $test_name = '... but only the given number of the slowest sections';
        $t->assert_text_not_contains($test_name, $tim_md, '| db read word | 1.0 |');
        $this->test_timeouts_tests($t);
        $this->wikidata_ref_check_tests($t);

        // the test differences report lists each test call and a test call in a comment as switched off
        $test_name = 'a test call and a commented test call are listed in their order';
        $dif = new test_differences();
        $stp_lst = $dif->code_steps("<?php\nnew word_tests()->run(\$t);\n//(new verb_tests)->run_list(\$t);\n");
        $t->assert($test_name, $stp_lst, [['word_tests::run', true], ['verb_tests::run_list', false]]);
        $test_name = '... also the call of a test object held in a var and of a global test function';
        $stp_lst = $dif->code_steps("<?php\n\$msk = new view_tests();\n\$msk->run_words(\$t);\nrun_system_test(\$t);\n");
        $t->assert($test_name, $stp_lst, [['view_tests::run_words', true], ['run_system_test()', true]]);
        $test_name = '... and the call of the var that gets the result of the call';
        $stp_lst = $dif->code_steps("<?php\n\$msk = new view_tests();\n\$msk = \$msk->run_words(\$t);\n");
        $t->assert($test_name, $stp_lst, [['view_tests::run_words', true]]);
        // negative: an assert, a helper object and a test function without the run prefix are no test
        $test_name = 'an assert, a helper and a test function without the run prefix are not listed';
        $stp_lst = $dif->code_steps("<?php\n\$t->assert(\$test_name, 1, 1);\nnew test_types(\$t)->run(\$t);\nnew word_tests()->check(\$t);\n");
        $t->assert($test_name, $stp_lst, []);
        $test_name = '... and a var that gets another value is no test object any more';
        $stp_lst = $dif->code_steps("<?php\n\$msk = new view_tests();\n\$msk = \$msk->context(\$t);\n\$msk->run_words(\$t);\n");
        $t->assert($test_name, $stp_lst, []);

        // the differences compare test.php with test_part.php
        $test_name = 'a test of test.php that test_part.php does not call is missing after the previous common test';
        $full_lst = [['a::run', true], ['b::run', true], ['c::run', false]];
        $part_lst = [['a::run', false], ['c::run', true], ['d::run', false], ['a::run', true]];
        $dif_lst = $dif->differences($full_lst, $part_lst);
        $missing = $dif_lst[test_differences::MISSING];
        $t->assert($test_name, $missing, [[2, 'b::run', true, 1]]);
        $test_name = '... a test only in test_part.php is listed as not in test.php';
        $extra = $dif_lst[test_differences::EXTRA];
        $t->assert($test_name, $extra, [[3, 'd::run', false]]);
        $test_name = '... a second call is listed as called more often with the first call in test.php';
        $repeated = $dif_lst[test_differences::REPEATED];
        $t->assert($test_name, $repeated, [[4, 'a::run', true, 1]]);
        $test_name = '... and a test switched off in test.php, but on in test_part.php is listed';
        $switched_on = $dif_lst[test_differences::SWITCHED_ON];
        $t->assert($test_name, $switched_on, [[3, 2, 'c::run']]);
        $test_name = 'a test in another order is listed with both positions';
        $dif_lst = $dif->differences([['a::run', true], ['b::run', true], ['c::run', true]], [['c::run', true], ['a::run', true], ['b::run', true]]);
        $moved = $dif_lst[test_differences::MOVED];
        $t->assert($test_name, $moved, [[3, 1, 'c::run']]);
        // negative: test_part.php is expected to switch off tests, so that is no difference
        $test_name = 'the same tests in the same order with some switched off are no difference';
        $dif_lst = $dif->differences([['a::run', true], ['b::run', true]], [['a::run', true], ['b::run', false]]);
        $no_dif = [
            test_differences::MISSING => [],
            test_differences::EXTRA => [],
            test_differences::REPEATED => [],
            test_differences::MOVED => [],
            test_differences::SWITCHED_ON => [],
        ];
        $t->assert($test_name, $dif_lst, $no_dif);

        // the test object overview lists per factory type and object the plain factory, the extensions or missing
        $test_name = 'a plain factory is OK, an extension is named and a missing factory is missing';
        $ovw = new test_object_overview();
        $ok = test_object_overview::OK;
        $missing = test_object_overview::MISSING;
        $tbl = $ovw->table(['word', 'view', 'result', 'source', 'triple'],
            ['word_filled', 'source_filled', 'triple_filled', 'word_add', 'view_add', 'result_add', 'view_filled_zh', 'result_main_filled']);
        $target = [
            'add' => ['word' => $ok, 'view' => $ok, 'result' => $ok, 'source' => $missing, 'triple' => $missing],
            'filled' => ['word' => $ok, 'view' => '`view_filled_zh`', 'result' => '`result_main_filled`', 'source' => $ok, 'triple' => $ok],
        ];
        $t->assert($test_name, $tbl, $target);
        // negative: a factory belongs to the object with the longest name and a name used by few objects is no type
        $test_name = 'the add factory of the view relation is no view factory and a rare name is no type';
        $tbl = $ovw->table(['view', 'view_relation', 'word', 'source'],
            ['view_relation_add', 'word_add', 'source_add', 'view_filled', 'word_filled', 'source_filled', 'view_add_by_func', 'word_add_by_func']);
        $target = [
            'add' => ['view' => '`view_add_by_func`', 'view_relation' => $ok, 'word' => $ok, 'source' => $ok],
            'filled' => ['view' => $ok, 'view_relation' => $missing, 'word' => $ok, 'source' => $ok],
        ];
        $t->assert($test_name, $tbl, $target);

        $this->php_class_name_check($t);

        $this->php_include_tests($t, paths::MODEL);
        // TODO Prio 1 activate but take into account the const
        //$this->php_include_tests($t, paths::API);
        $this->php_include_tests($t, paths::WEB);
        $this->php_include_tests($t, test_paths::CREATE);

        $this->php_cfg_no_web_tests($t);

        $t->subheader($ts . 'error log of a missing overwrite or mapping');
        $this->stub_error_log_tests($t);
        $this->class_mapper_error_log_tests($t);

        $t->subheader($ts . 'message of the http entry points');
        $this->http_no_bare_message_tests($t);

        $t->subheader($ts . 'date format of the json fields');
        $this->json_date_format_tests($t);

        $t->subheader($ts . 'enum consts of the code link csv');
        $this->enum_csv_tests($t);

        $t->subheader($ts . 'change fields of the code link csv');
        $this->change_field_csv_tests($t);

        $t->subheader($ts . 'frontend globals');
        $this->php_web_only_allowed_globals_tests($t);

        $t->subheader($ts . 'frontend config cache');
        $this->php_web_config_from_cache_tests($t);

        $t->subheader($ts . 'frontend back url');
        $this->php_web_no_back_param_tests($t);

        $t->subheader($ts . 'frontend switch icon');
        $this->php_web_switch_edit_view_tests($t);

        $t->subheader($ts . 'requesting user on the message');
        $this->php_user_message_param_shadow_tests($t);
        $this->php_user_message_user_write_tests($t);
        $this->php_user_message_creation_tests($t);

        $t->subheader($ts . 'backend globals');
        $this->php_cfg_only_allowed_globals_tests($t);

        $t->subheader($ts . 'config.yaml consistency');
        $this->config_yaml_word_triple_tests($t);
        $this->config_yaml_theme_fallback_tests($t);
        $this->config_yaml_start_texts_translated_tests($t);

        $t->subheader($ts . 'translations');
        $missing = $this->translation_file_tests($t);
        $doc_diff = $this->doc_translation_tests($t);
        $this->write_translation_findings($t, $missing, $doc_diff);

        $t->subheader($ts . 'import json consistency');
        // TODO Prio 3 maybe switch it on as a warning
        //$this->json_no_measured_value_tests($t);
        $this->json_value_source_tests($t);
        $this->json_word_space_tests($t);
        $this->json_word_join_tests($t);
        $this->json_word_meaning_tests($t);
        $this->json_mandatory_value_tests($t);
        $this->json_value_number_type_tests($t);
        $this->json_source_link_tests($t);
        $this->json_source_type_tests($t);
        $this->json_translation_tests($t);
        $this->json_view_component_defined_tests($t);
        $this->json_section_covered_tests($t);
        $this->json_file_loaded_tests($t);
        $this->json_triple_order_tests($t);

        $t->subheader($ts . 'verb consistency');
        $this->verb_group_tests($t);
        $this->verb_code_read_tests($t);
        $this->json_verb_defined_tests($t);

        $t->subheader($ts . 'pinned ids');
        $this->php_no_pinned_id_tests($t);

        $t->subheader($ts . 'path consts');
        $this->php_path_const_tests($t);

        $t->subheader($ts . 'retired scripts');
        $this->retired_script_link_tests($t);

        $t->subheader($ts . 'workflow snapshot ids');
        $this->workflow_id_list_tests($t);

        $t->subheader($ts . 'test value registration');
        $this->test_word_name_tests($t);

        $t->subheader($ts . 'database lists of a pod with other users');
        $this->csv_env_neutral_tests($t);

    }

    /**
     * check that the rows of a pod whose .env creates fewer users match the expected rows, but not a row of another
     * owner or the row of a user that a test has left behind (see test_db_load::csv_env_neutral)
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    function csv_env_neutral_tests(test_cleanup $t): void
    {
        $t_db = new test_db_load($t);
        $local = 'zukunft.com local admin';
        $usr_header = "user_id,user_name,ip_address,description,code_id\n";
        $usr_fixed = ["1,system,,\"setup, never login\",system\n"];
        $usr_file = [$usr_header, ...$usr_fixed, '2,' . $local . ',' . SYSTEM_ADMIN_IP_FALLBACK . ",,admin\n",
            "3,admin,,,\n", "4,vr,,,\n", "5,timon,,,\n"];
        $usr_db = [$usr_header, ...$usr_fixed, '2,' . $local . ',' . SYSTEM_ADMIN_IP . ",,admin\n",
            "3,root,,,\n", "4,timon,,,\n"];
        $env_names = ['root', ''];
        $sample_names = ['timon'];
        $wrd_header = "word_id,user_id,word_name\n";
        $wrd_file = [$wrd_header, "1,1,mathematics\n", "2,5,\"a, b\"\n"];
        $wrd_db = [$wrd_header, "1,1,mathematics\n", "2,4,\"a, b\"\n"];

        $test_name = 'the users of the .env are not compared';
        $csv = $t_db->csv_env_neutral(user::class, $usr_db, $usr_db, $usr_file, $env_names, $sample_names);
        $t->assert($test_name, $csv, $usr_file);
        $test_name = '... and the owner of a word is compared by the name';
        $csv = $t_db->csv_env_neutral(word::class, $wrd_db, $usr_db, $usr_file, $env_names, $sample_names);
        $t->assert($test_name, $csv, $wrd_file);
        // negative: the owner has the id of the expected owner, but is another user
        $test_name = '... so another owner with the same id is reported';
        $usr_other = [...$usr_db, "5,other,,,\n"];
        $wrd_other = [$wrd_header, "1,1,mathematics\n", "2,5,\"a, b\"\n"];
        $csv = $t_db->csv_env_neutral(word::class, $wrd_other, $usr_other, $usr_file, $env_names, $sample_names);
        $t->assert($test_name, $csv, [$wrd_header, "1,1,mathematics\n", "2,other,\"a, b\"\n"]);
        // negative: e.g. a user that a test has left behind
        $test_name = '... and a user that is neither expected nor from the .env';
        $csv = $t_db->csv_env_neutral(user::class, $usr_other, $usr_other, $usr_file, $env_names, $sample_names);
        $t->assert($test_name, array_values(array_diff($csv, $usr_file)), ["other,other,,,\n"]);
        $test_name = '... but the rows of a class without owner stay as they are';
        $csv = $t_db->csv_env_neutral(verb::class, ["verb_id\n", "1\n"], $usr_db, $usr_file, $env_names, $sample_names);
        $t->assert($test_name, $csv, ["verb_id\n", "1\n"]);
    }

    /**
     * check that a value found by test_db_load::add_value is registered for the cleanup only if
     * it has a test word, so that a value left by a stopped run is removed, but never a seed value,
     * and that the expected type lists are never written with a test word
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    function test_word_name_tests(test_cleanup $t): void
    {
        $t_db = new test_db_load($t);

        $test_name = 'a value of test words is a test value';
        $names = [word_names::TEST_SHARE, word_names::TEST_CHF];
        $t->assert_true($test_name, $t_db->has_test_word_name($names));
        $test_name = '... also with only one test word among seed words';
        $names = [words::CH, word_names::INHABITANTS, word_names::TEST_INCREASE, words::PCT, word_names::YEAR_2020];
        $t->assert_true($test_name, $t_db->has_test_word_name($names));
        // negative: a seed value must never be registered, because the cleanup would delete it
        $test_name = 'a value of only seed words is no test value';
        $names = [words::CH, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2020];
        $t->assert_false($test_name, $t_db->has_test_word_name($names));
        $test_name = '... and nor is a value without words';
        $t->assert_false($test_name, $t_db->has_test_word_name([]));

        // the expected type lists are never written with a test word in the system phrases
        $phrases = [[json_fields::NAME => words::PCT], [json_fields::NAME => word_names::TEST_CHF]];
        $api_json = [json_fields::BODY => [json_fields::LIST_SYSTEM_PHRASES => $phrases]];
        $test_name = 'a test word in the system phrases is found';
        $t->assert($test_name, $t_db->system_phrase_test_names($api_json), [word_names::TEST_CHF]);
        $phrases = [[json_fields::NAME => words::PCT], [json_fields::NAME => word_names::MIO]];
        $api_json = [json_fields::BODY => [json_fields::LIST_SYSTEM_PHRASES => $phrases]];
        $test_name = '... but no seed system phrase';
        $t->assert($test_name, $t_db->system_phrase_test_names($api_json), []);
    }

    /**
     * check that the workflow snapshots replace the db ids also within a list of ids, because only
     * the first id of a list follows the '=', so e.g. the second phrase id of a value would change
     * the snapshot whenever the test words get other db ids (see url_test_base::normalize_ids)
     * TODO Prio 2 use existing const for the id
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    function workflow_id_list_tests(test_cleanup $t): void
    {
        $wf = new url_test_base();
        // the db ids of the two test words of a value and their fixed snapshot ids
        $norm_ids = [3271 => 999, 3272 => 997];

        $test_name = 'each known db id of a list is replaced by its fixed id';
        $t->assert($test_name, $wf->normalize_list_ids('5,3271,3272', $norm_ids), '5,999,997');
        $test_name = '... also with the url encoded separator';
        $t->assert($test_name, $wf->normalize_list_ids('3271%2C3272', $norm_ids), '999%2C997');
        $test_name = '... and the negative phrase id of a triple';
        $t->assert($test_name, $wf->normalize_list_ids('-3271,3272', [-3271 => -998]), '-998,3272');
        // negative: only a whole id is replaced, never a part of another id
        $test_name = 'an id that only contains a known db id is kept';
        $t->assert($test_name, $wf->normalize_list_ids('32712,13271', $norm_ids), '32712,13271');
        $test_name = '... and without a fixed id the db id is kept';
        $t->assert($test_name, $wf->normalize_list_ids('3271,3272', [3271 => 0]), '3271,3272');

        $test_name = 'the lists of an url, a html link and a json text are found';
        $content = 'pl=999%2C3272&n=1' . "\n"
            . '<a href="view.php?pl=3271,3272&amp;p-=999">' . "\n"
            . '"phrase_ids": "3271,3272",';
        $expected = 'pl=999%2C997&n=1' . "\n"
            . '<a href="view.php?pl=999,997&amp;p-=999">' . "\n"
            . '"phrase_ids": "999,997",';
        $t->assert($test_name, $wf->normalize_id_lists($content, $norm_ids), $expected);
        // negative: a single id is no list, so it is left to the replacement of normalize_ids
        $test_name = 'a single id is kept';
        $t->assert($test_name, $wf->normalize_id_lists('id=3271&pl=3272', $norm_ids), 'id=3271&pl=3272');

        // the db id of the test verb can be the same number as the id of the verb edit view
        $vrb_id = views::VERB_EDIT_ID;
        $test_name = 'the db id of an object field of an url is replaced by its fixed id';
        $content = 'id=' . $vrb_id . '&9id=' . $vrb_id . '&amp;8id=' . $vrb_id;
        $expected = 'id=' . verbs::TEST_ADD_ID . '&9id=' . verbs::TEST_ADD_ID . '&amp;8id=' . verbs::TEST_ADD_ID;
        $t->assert($test_name, $wf->normalize_url_id($content, $vrb_id, verbs::TEST_ADD_ID), $expected);
        // negative: a view field names a view and never the workflow object
        $test_name = '... but the same number of a view field is kept';
        $content = 'view.php?m=' . $vrb_id . '&9m=' . $vrb_id . '&amp;dm=' . $vrb_id;
        $t->assert($test_name, $wf->normalize_url_id($content, $vrb_id, verbs::TEST_ADD_ID), $content);

        // the id of the user that the signup adds can be the same number as the id of a view or a list size
        $sgn = new signup_url_tests();
        $fields = '?m=85&amp;9id=%1$s&ue=%1$s&amp;u=%1$s" <input name="u" value="%1$s"> "user_to_edit": "%1$s"';
        $test_name = 'the id of a new user is replaced in the user fields';
        $result = $sgn->normalize_id(sprintf($fields, 14), 14, users::TEST_SIGNUP_ID);
        $t->assert($test_name, $result, sprintf($fields, users::TEST_SIGNUP_ID));
        // negative: also not a part of another user id
        $test_name = '... but not in a view id, a list size or another user id';
        $content = '?m=85&amp;id=14&amp;dls=14&amp;u=142" <input name="m" value="14">';
        $t->assert($test_name, $sgn->normalize_id($content, 14, users::TEST_SIGNUP_ID), $content);

        // the id of the reference that a confirmed row adds can be the same number as the id of a triple of the page
        $ref_wf = new ref_url_tests();
        $links = 'view.php?m=' . views::JOB_ASYNC_ID . '&amp;id=%1$s" view.php?m=' . views::REF_EDIT_ID . '&amp;id=%1$s"';
        $test_name = 'the id of an added reference is replaced in the links to the reference';
        $result = $ref_wf->normalize_id(sprintf($links, 1030), 1030, refs::SYSTEM_TEST_ROW_ADD_ID);
        $t->assert($test_name, $result, sprintf($links, refs::SYSTEM_TEST_ROW_ADD_ID));
        // negative: also not a part of another reference id
        $test_name = '... but not in the link to a triple or to another reference';
        $content = 'view.php?m=' . views::TRIPLE_ID . '&amp;id=1030" view.php?m=' . views::REF_EDIT_ID . '&amp;id=10301"';
        $t->assert($test_name, $ref_wf->normalize_id($content, 1030, refs::SYSTEM_TEST_ROW_ADD_ID), $content);
        $test_name = '... and the id of the object of a reference workflow is still replaced in each object field';
        $result = $ref_wf->normalize_id('id=1030&9id=1030', 1030, refs::SYSTEM_TEST_ADD_ID);
        $t->assert($test_name, $result, 'id=' . refs::SYSTEM_TEST_ADD_ID . '&9id=' . refs::SYSTEM_TEST_ADD_ID);

        // the group id of a new value is built from the db ids of its test words, so the add value workflows
        // map it to the group id of the fixed test ids (value_url_tests::set_value_norm_id)
        $real_grp_id = 3281 * 65536 + 3280;
        $fixed_grp_id = word_names::TEST_ADD_ID * 65536 + word_names::TEST_ADD_TO_ID;
        $test_name = 'the shown new value of a workflow without fixed id gets the fixed group id';
        $map = $wf->norm_id_map($real_grp_id, 0, 0, [$real_grp_id => $fixed_grp_id]);
        $t->assert($test_name, $map[$real_grp_id] ?? 0, $fixed_grp_id);
        $test_name = '... and the object of a workflow with a fixed id gets the fixed id';
        $map = $wf->norm_id_map(3271, 3271, word_names::TEST_ADD_ID, [3271 => word_names::TEST_ADD_TO_ID]);
        $t->assert($test_name, $map[3271] ?? 0, word_names::TEST_ADD_ID);
        // negative: without a fixed id the object id is not replaced at all
        $test_name = '... but without a fixed id and no other mapping the object id is kept';
        $t->assert_false($test_name, array_key_exists($real_grp_id, $wf->norm_id_map($real_grp_id, 0, 0, [])));
    }

    /**
     * check the html snapshots; called after the tests that write the snapshots and not by run,
     * because run is part of the unit tests, which would else check the snapshots of the last run
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    function run_html_snapshots(test_cleanup $t): void
    {
        $t->name = 'code_rule->';
        $t->subheader('code rule html snapshots');
        $this->html_no_empty_link_tests($t);
        $this->html_no_double_escape_tests($t);
        $this->use_case_no_test_formula_tests($t);
        $this->html_form_balance_tests($t);
        $this->html_no_duplicate_id_tests($t);
        $this->html_cut_page_tests($t);
    }

    /**
     * check that a page that ends before its closing html tag is found, so that the test does not replace the snapshot
     * of the complete page with it, e.g. the loading frame that the pod sends if it stops at the php time limit,
     * and that the last loading step of such a page is found for the error of the test (test_base::assert_page_complete)
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    function html_cut_page_tests(test_cleanup $t): void
    {
        $end = '</' . html_base::HTML . '>';
        $page = '<' . html_base::HTML . '><' . html_base::BODY . '><p>' . words::MATH . '</p></'
            . html_base::BODY . '>' . "\n    " . $end . "\n";
        $loading = '<' . html_base::HTML . '><' . html_base::BODY . '><p>' . words::MATH . '</p>';
        $test_name = 'a page that ends before its closing html tag is cut';
        $t->assert_true($test_name, $t->html_is_cut($loading, $page));
        // negative: the complete page and a new snapshot, whose file is still empty, are written
        $test_name = 'a complete page is not cut';
        $t->assert_false($test_name, $t->html_is_cut($page, $page));
        $test_name = '... and a new snapshot is written also from a part of a page';
        $t->assert_false($test_name, $t->html_is_cut($loading, ''));
        $test_name = 'a page with its closing html tag is complete';
        $t->assert_true($test_name, $t->html_is_complete($page));
        $test_name = '... but not a page that ends before it';
        $t->assert_false($test_name, $t->html_is_complete($loading));
        // a cut page of the pod is reported with the step after which the pod has stopped
        $test_name = 'the last loading step of a cut page is found';
        $html = new html_base();
        $steps = $loading . $html->loading_step(words::MATH) . $html->loading_step(words::PERCENT);
        $step = $t->last_loading_step($steps);
        $t->assert($test_name, $step, words::PERCENT);
        $test_name = '... but none in a page without a loading step';
        $step = $t->last_loading_step($page);
        $t->assert($test_name, $step, '');
    }

    /**
     * check that no html snapshot contains an element id twice, because a label and the browser
     * find only the first element of an id; the usual cause is one selector rendered twice
     * on the same form, e.g. the view selector by two components of one view
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    function html_no_duplicate_id_tests(test_cleanup $t): void
    {
        $test_name = 'an id used twice is found';
        $t->assert($test_name, $this->duplicate_ids('<select id="d_view"></select><select id="d_view"></select>'),
            ['d_view']);
        $test_name = 'different ids are no duplicate';
        $t->assert($test_name, $this->duplicate_ids('<select id="df_view"></select><select id="dm_view"></select>'),
            []);
        // negative: a script that writes elements as text uses no id of the page
        $test_name = 'an id in the code of a script is no duplicate';
        $script_ids = $this->duplicate_ids('<script id="seed">x = \'<input id="\' + id + \'">\''
            . ' + \'<label id="\' + id + \'">\';</script>');
        $t->assert($test_name, $script_ids, []);
        $test_name = '... but the id of the script element still counts';
        $tag_ids = $this->duplicate_ids('<script id="seed"></script><div id="seed"></div>');
        $t->assert($test_name, $tag_ids, ['seed']);

        $lib = new library();
        $files_checked = 0;
        foreach ($lib->dir_files(test_paths::WEB_RES) as $html_file) {
            if (str_ends_with($html_file, test_files::HTML)) {
                $files_checked++;
                $ids = $this->duplicate_ids(file_get_contents($html_file));
                if ($ids != []) {
                    $test_name = 'no id used twice in ' . $html_file;
                    $t->assert($test_name, implode(', ', $ids), '');
                }
            }
        }
        // one summary assertion so that a clean tree also produces a visible pass
        $test_name = 'ids used twice checked in ' . $files_checked . ' html files';
        $t->assert_greater($test_name, 0, $files_checked);
    }

    /**
     * @param string $html the html code of a page or a part of it
     * @return array every element id that the html uses more than once, sorted by name
     */
    function duplicate_ids(string $html): array
    {
        preg_match_all('/\sid="([^"]+)"/', $this->without_script_code($html), $matches);
        $used = array_count_values($matches[1]);
        $result = array_keys(array_filter($used, fn(int $count) => $count > 1));
        sort($result);
        return $result;
    }

    /**
     * check that no html snapshot contains a link without a visible text, because a reader
     * cannot follow a link that shows nothing; the usual cause is a phrase without id or name,
     * which the frontend mapper turns into an empty link (see docs/llm/testing.md)
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    function html_no_empty_link_tests(test_cleanup $t): void
    {
        $test_name = 'a link with only white space inside is found';
        $t->assert($test_name, $this->empty_links('<a href="view.php?m=3">' . "\n  " . '</a>'),
            ['<a href="view.php?m=3">' . "\n  " . '</a>']);
        $test_name = 'a link with a text or an icon is no empty link';
        $t->assert($test_name, $this->empty_links(
            '<a href="view.php?m=3">loss</a><a href="view.php?m=27"><i class="fas fa-edit"></i></a>'), []);

        $lib = new library();
        $files_checked = 0;
        foreach ($lib->dir_files(test_paths::WEB_RES) as $html_file) {
            if (str_ends_with($html_file, test_files::HTML)) {
                $files_checked++;
                $links = $this->empty_links(file_get_contents($html_file));
                if ($links != []) {
                    $test_name = 'no link without text in ' . $html_file;
                    $t->assert($test_name, implode("\n", $links), '');
                }
            }
        }
        // one summary assertion so that a clean tree also produces a visible pass
        $test_name = 'links without text checked in ' . $files_checked . ' html files';
        $t->assert_greater($test_name, 0, $files_checked);
    }

    /**
     * check that no html snapshot shows an escaped text escaped again, e.g. "Krebs &amp;amp;
     * Frischknecht", which the reader sees as "Krebs &amp; Frischknecht"; the usual cause is a text
     * escaped before html_base::ref, which escapes the name of a link itself
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    function html_no_double_escape_tests(test_cleanup $t): void
    {
        $test_name = 'a text that is escaped twice is found';
        $t->assert($test_name, $this->double_escapes('<a href="view.php?m=3">Krebs &amp;amp; Frischknecht</a>'),
            ['Krebs &amp;amp;']);
        $test_name = 'a text that is escaped once is no double escape';
        $t->assert($test_name, $this->double_escapes('<a href="view.php?m=3">Krebs &amp; Frischknecht</a>'), []);

        $lib = new library();
        $files_checked = 0;
        foreach ($lib->dir_files(test_paths::WEB_RES) as $html_file) {
            if (str_ends_with($html_file, test_files::HTML)) {
                $files_checked++;
                $escapes = $this->double_escapes(file_get_contents($html_file));
                if ($escapes != []) {
                    $test_name = 'no text escaped twice in ' . $html_file;
                    $t->assert($test_name, implode("\n", $escapes), '');
                }
            }
        }
        // one summary assertion so that a clean tree also produces a visible pass
        $test_name = 'texts escaped twice checked in ' . $files_checked . ' html files';
        $t->assert_greater($test_name, 0, $files_checked);
    }

    /**
     * check that no generated use case page shows a formula of the tests, because the test rows get
     * other ids depending on the tests that have run before, so the snapshot would change between
     * two runs; the usual cause is a test formula linked to a seed phrase of the page e.g. year
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    function use_case_no_test_formula_tests(test_cleanup $t): void
    {
        $test_name = 'a page with a test formula is found';
        $t->assert($test_name, $this->test_formulas_of('{"name":"' . formula_names::SYSTEM_TEST_ADD . '"}'),
            [formula_names::SYSTEM_TEST_ADD]);
        $test_name = 'a page with only seed formulas has no test formula';
        $t->assert($test_name, $this->test_formulas_of('{"name":"' . formula_names::INCREASE . '"}'), []);

        $lib = new library();
        $files_checked = 0;
        foreach ($lib->dir_files(test_paths::RESOURCE . test_paths::HTML . test_paths::USE_CASES) as $html_file) {
            // a hand made sample is no page of the database
            $is_page = (str_ends_with($html_file, test_files::HTML)
                and !str_ends_with($html_file, test_files::SAMPLE_SUFFIX . test_files::HTML));
            if ($is_page) {
                $files_checked++;
                $found = $this->test_formulas_of(file_get_contents($html_file));
                if ($found != []) {
                    $test_name = 'no test formula in ' . $html_file;
                    $t->assert($test_name, implode(', ', $found), '');
                }
            }
        }
        // one summary assertion so that a clean tree also produces a visible pass
        $test_name = 'test formulas checked in ' . $files_checked . ' use case pages';
        $t->assert_greater($test_name, 0, $files_checked);
    }

    /**
     * @param string $html the html code of a page with its json data
     * @return array the names of the test formulas (formula_names::TEST_FORMULAS) that the page names as a json name
     */
    function test_formulas_of(string $html): array
    {
        $result = [];
        foreach (formula_names::TEST_FORMULAS as $frm_name) {
            if (str_contains($html, '"name":"' . $frm_name . '"')) {
                $result[] = $frm_name;
            }
        }
        return $result;
    }

    /**
     * @param string $html the html code of a page or a part of it
     * @return array every entity of the html whose ampersand is escaped again, with the text before it in the same element
     */
    function double_escapes(string $html): array
    {
        preg_match_all('/[^<>]{0,40}&amp;(?:amp|lt|gt|quot|#0?39);/u', $this->without_script_code($html), $matches);
        return $matches[0];
    }

    /**
     * @param string $html the html code of a page or a part of it
     * @return array every link of the html with nothing but white space between its tags
     */
    function empty_links(string $html): array
    {
        $tag = html_base::A;
        preg_match_all('/<' . $tag . '\b[^>]*>\s*<\/' . $tag . '>/', $this->without_script_code($html), $matches);
        return $matches[0];
    }

    /**
     * the html without the code inside its script elements, because a script e.g. of a raw sample page
     * writes elements as text like '<input id="' + id + '">', which are no elements of the page;
     * the script tags stay, so that the id of a script element e.g. of its json data still counts;
     * a string search and not a regex, because a lazy regex over a large json seed hits the pcre backtrack limit
     *
     * @param string $html the html code of a page or a part of it
     * @return string the html code with empty script elements
     */
    private function without_script_code(string $html): string
    {
        $open = '<' . html_base::SCRIPT;
        $close = '</' . html_base::SCRIPT . '>';
        $result = '';
        $pos = 0;
        while (($start = stripos($html, $open, $pos)) !== false) {
            $tag_end = strpos($html, '>', $start);
            if ($tag_end === false) {
                break;
            }
            $end = stripos($html, $close, $tag_end + 1);
            if ($end === false) {
                break;
            }
            $result .= substr($html, $pos, $tag_end + 1 - $pos) . $close;
            $pos = $end + strlen($close);
        }
        return $result . substr($html, $pos);
    }

    /**
     * every form of a rendered page is opened and closed once: a view that has a "form end" component
     * needs a form opening title (system_form_title) and a component that renders its own form (e.g. the
     * file selector) must not be closed again by the view, because html forms cannot nest
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function html_form_balance_tests(test_cleanup $t): void
    {
        $test_name = 'a closed form is balanced';
        $t->assert($test_name, $this->form_balance('<form id="a"><input></form>'), 0);
        $test_name = 'a form end without a form start is reported';
        $t->assert($test_name, $this->form_balance('<div></div></form>'), -1);
        $test_name = 'a form start without a form end is reported';
        $t->assert($test_name, $this->form_balance('<form><form id="b"></form>'), 1);

        $lib = new library();
        $files_checked = 0;
        foreach ($lib->dir_files(test_paths::WEB_RES) as $html_file) {
            if (str_ends_with($html_file, test_files::HTML)) {
                $files_checked++;
                $balance = $this->form_balance(file_get_contents($html_file));
                if ($balance != 0) {
                    $test_name = 'form tags balanced in ' . $html_file;
                    $t->assert($test_name, $balance, 0);
                }
            }
        }
        $test_name = 'form tags checked in ' . $files_checked . ' html files';
        $t->assert_greater($test_name, 0, $files_checked);
    }

    /**
     * @param string $html the html code of a page or a part of it
     * @return int the number of form start tags minus the number of form end tags, so 0 if balanced
     */
    function form_balance(string $html): int
    {
        $tag = html_base::FORM;
        $page = $this->without_script_code($html);
        return preg_match_all('/<' . $tag . '\b[^>]*>/', $page) - preg_match_all('/<\/' . $tag . '>/', $page);
    }

    /**
     * verify that every word / triple key used in src/main/resources/config.yaml has a matching
     * string constant in either src/main/php/shared/const/words.php or
     * src/main/php/shared/const/triples.php; structural meta keys that are read directly by
     * the config loader (tooltip-comment, sys-conf-value, source-name, source-description,
     * pod-user-config) are skipped because they are not domain words
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function config_yaml_word_triple_tests(test_cleanup $t): void
    {
        // meta keys consumed directly by the config loader; they are structural, not domain words
        $meta_keys = [
            words::TOOLTIP_COMMENT,
            words::SYS_CONF_VALUE,
            words::SYS_CONF_SOURCE,
            words::SYS_CONF_SOURCE_COM,
            words::SYS_CONF_USER,
        ];

        // collect every yaml key referenced in config.yaml (deduplicated, sorted for stable output)
        $yaml_tree = yaml_parse_file(files::CONFIG_YAML);
        $yaml_keys = [];
        if (is_array($yaml_tree)) {
            $this->collect_yaml_keys($yaml_tree, $yaml_keys, $meta_keys);
        }

        // collect every string constant value defined by words and triples for an O(1) lookup
        $word_vals = array_values(array_filter(
            new ReflectionClass(words::class)->getConstants(), 'is_string'));
        $triple_vals = array_values(array_filter(
            new ReflectionClass(triples::class)->getConstants(), 'is_string'));
        $known_names = array_flip(array_merge($word_vals, $triple_vals));
        // the block of the texts of a pinned view in a language is named by the code id that its languages list
        $pin_pag = new pinned_pages();
        foreach ($pin_pag->pinned_views_all() as $pin) {
            $known_names += array_flip($pin_pag->pin_languages($pin));
        }

        $missing = [];
        foreach (array_keys($yaml_keys) as $key) {
            if (!array_key_exists($key, $known_names)) {
                $missing[] = $key;
            }
        }
        sort($missing);

        $test_name = 'every config.yaml key has a const in words.php or triples.php';
        $t->assert($test_name, implode(', ', $missing), '');
    }

    /**
     * verify that the fallback font and colours of def.php, which the page head uses without a loaded
     * config (html_base::theme_style), are the values of config.yaml frontend.layout, so that a page
     * looks the same with and without the config; each difference is listed as "key: fallback != yaml"
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function config_yaml_theme_fallback_tests(test_cleanup $t): void
    {
        $yaml_tree = yaml_parse_file(files::CONFIG_YAML);
        $layout = $yaml_tree[words::THIS_SYSTEM][triples::SYSTEM_CONFIG][words::USER][words::DEFAULT]
            [words::FRONTEND][words::LAYOUT] ?? [];
        $colours = $layout[words::COLOURS] ?? [];
        $diff = [];
        $this->theme_fallback_diff(words::FONT, def_shared::FALLBACK_FONT, $layout[words::FONT] ?? [], $diff);
        $this->theme_fallback_diff(triples::COLOUR_MODE, (string)def_shared::FALLBACK_MODE,
            [words::SYS_CONF_VALUE => (string)($layout[triples::COLOUR_MODE][words::SYS_CONF_VALUE] ?? '')], $diff);
        $groups = [
            words::PAGE => def_shared::FALLBACK_PAGE_COLOURS,
            words::EDITOR => def_shared::FALLBACK_EDITOR_COLOURS,
            words::CHART => def_shared::FALLBACK_CHART_COLOURS,
        ];
        foreach ($groups as $group => $lst) {
            foreach ($lst as [$key, $colour, $dark_colour]) {
                $this->theme_fallback_diff($group . ' ' . $key, $colour, $colours[$group][$key] ?? [], $diff);
                $this->theme_fallback_diff($group . ' dark ' . $key, $dark_colour,
                    $colours[$group][words::DARK][$key] ?? [], $diff);
            }
        }
        $test_name = 'the fallback font and colours of def.php are the values of config.yaml';
        $t->assert($test_name, implode(', ', $diff), '');
    }

    /**
     * the check of the texts of the start page of config.yaml in a translation file: en.yaml repeats the English text
     * of config.yaml, which stays unchanged to keep the ids of the seed, so a text changed in one file only is listed,
     * and every other translation file needs a text of each, so that a start page is never partly English
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function config_yaml_start_texts_translated_tests(test_cleanup $t): void
    {
        $pin_pag = new pinned_pages();
        // the message id of a text is its config.yaml key path, so the id of a new text of the start page follows from config.yaml
        $test_name = 'the message id of the welcome text is its config.yaml key';
        $id_txt = $pin_pag->startup_msg_id([triples::WELCOME_TEXT]);
        $t->assert($test_name, $id_txt, msg_id::STARTUP_WELCOME_TEXT->value);
        // e.g. a moved yaml key would else check no text in any language
        $test_name = 'config.yaml has texts of the start page by their message id';
        $texts = $t->startup_texts_by_msg_id();
        $text_count = count($texts);
        $t->assert_greater_zero($test_name, $text_count);
        foreach ($this->translation_languages() as $lan) {
            $test_name = 'the translation of ' . $lan . ' has each text of the start page of config.yaml';
            $diff = implode(', ', $t->startup_translation_diff($texts, $lan));
            $t->assert($test_name, $diff, '');
        }
        // negative: a text of config.yaml that en.yaml does not repeat is listed
        $test_name = 'the check of the translations lists a text of config.yaml that differs from en.yaml';
        $changed = [msg_id::STARTUP_WELCOME_TEXT->value => self::WELCOME_TEXT_CHANGED];
        $diff = implode(', ', $t->startup_translation_diff($changed, languages::DEFAULT));
        $t->assert_text_contains($test_name, $diff, self::WELCOME_TEXT_CHANGED);
        // negative: e.g. a new text of the start page in config.yaml without its message id is listed
        $test_name = '... and a text without a message id';
        $id_txt = $pin_pag->startup_msg_id([self::START_TEXT_NEW]);
        $new_text = [$id_txt => self::WELCOME_TEXT_CHANGED];
        $diff = implode(', ', $t->startup_translation_diff($new_text, languages::TRANSLATE));
        $t->assert_text_contains($test_name, $diff, $id_txt);
    }

    /**
     * @param string $name the config.yaml path of the setting for the difference list
     * @param string $fallback the fallback of def.php
     * @param array $entry the config.yaml entry with the sys-conf-value
     * @param array $diff (in/out) the list of the differences
     * @return void
     */
    private function theme_fallback_diff(string $name, string $fallback, array $entry, array &$diff): void
    {
        $yaml_value = $entry[words::SYS_CONF_VALUE] ?? '';
        if ($yaml_value !== $fallback) {
            $diff[] = $name . ': ' . $fallback . ' != ' . $yaml_value;
        }
    }

    /**
     * verify that the translation file of each main language (languages::MAIN_LANGUAGES) exists and that it and
     * every other translation file has a text for every message id; the system language needs no text for a message
     * id that is the text itself, because the translator shows the id then, while another language shows
     * "translation missing"
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return array per language the message ids without a text, for the findings report
     */
    function translation_file_tests(test_cleanup $t): array
    {
        $result = [];
        $ids = array_map(fn(msg_id $id): string => $id->value, msg_id::cases());
        // e.g. the static start page of Italian is written as soon as it.yaml exists (html_base::start_page_url)
        $test_name = 'the translation check covers a language with a translation file e.g. Italian';
        $lan_lst = $this->translation_languages();
        $t->assert_contains($test_name, $lan_lst, languages::EMOTIONAL);
        // negative: a language without a translation file has no texts to check
        $test_name = '... but not a language without one e.g. US English';
        $t->assert_contains_not($test_name, $lan_lst, languages::US_ENGLISH);
        // negative: the translation file of a regional variant has only its own texts
        $test_name = '... and not a regional variant e.g. Swiss German';
        $t->assert_contains_not($test_name, $lan_lst, languages::SWISS_GERMAN);
        $test_name = '... and each main language, whose translation file must exist';
        $t->assert_contains($test_name, $lan_lst, languages::MAIN_LANGUAGES);
        foreach ($lan_lst as $lan) {
            $test_name = 'the translation of ' . $lan . ' has a text for every message';
            $result[$lan] = $this->missing_translations($lan, $ids);
            $t->assert($test_name, implode(', ', $result[$lan]), '');
        }
        // negative: a message id without a text in a language other than the system language is listed
        $test_name = '... and lists a message without a text';
        $missing = $this->missing_translations(languages::TRANSLATE, [self::TRANSLATION_NO_TEXT]);
        $t->assert($test_name, implode(', ', $missing), self::TRANSLATION_NO_TEXT);
        // negative: a language without a translation file names the missing file
        $test_name = '... and a missing translation file';
        $missing = $this->missing_translations(self::TRANSLATION_NO_FILE, $ids);
        $t->assert($test_name, implode(', ', $missing), self::TRANSLATION_NO_FILE . files::YAML);
        return $result;
    }

    /**
     * @return array the code ids of the main languages, whose translation file must exist, and of every other language
     *               with a translation file e.g. "it", whose file must have a text for every message as well, but not
     *               of a regional variant e.g. "de_ch", whose file has only its own texts (Translator::has_language_file)
     */
    private function translation_languages(): array
    {
        $file_lans = [];
        foreach (glob(files::TRANSLATION_PATH . '*' . files::YAML) as $file) {
            $lan = basename($file, files::YAML);
            if (Translator::has_language_file($lan)) {
                $file_lans[] = $lan;
            }
        }
        return array_values(array_unique([...languages::MAIN_LANGUAGES, ...$file_lans]));
    }

    /**
     * @param string $lan the code id of the language e.g. "de"
     * @param array $ids the message ids that need a text
     * @return array the message ids without a text, or the file name e.g. "de.yaml" if the language has no translation file
     */
    private function missing_translations(string $lan, array $ids): array
    {
        $file_name = $lan . files::YAML;
        $file = files::TRANSLATION_PATH . $file_name;
        $yaml = false;
        if (is_readable($file)) {
            $yaml = yaml_parse_file($file);
        }
        $texts = $yaml[Translator::MESSAGES] ?? null;
        if (!is_array($texts)) {
            $result = [$file_name];
        } elseif ($lan == language_codes::SYS) {
            $result = [];
        } else {
            $result = array_values(array_diff($ids, array_keys($texts)));
        }
        return $result;
    }

    /**
     * verify that each document of the about page (markdown::ABOUT_DOCS) and the privacy policy have a translation
     * to each language of the start pages (languages::DATA_LANGUAGES) and that each translation of
     * files::DOC_TRANSLATIONS has as many headings per level as its document, so that a reader finds the same parts
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return array the missing translations and the translations with other headings, for the findings report
     */
    function doc_translation_tests(test_cleanup $t): array
    {
        $test_name = 'a heading in a code block is not counted';
        $counts = $this->heading_counts(self::HEADING_SAMPLE);
        $t->assert($test_name, json_encode($counts), json_encode(self::HEADING_SAMPLE_COUNTS));
        // negative: a missing heading changes the counts
        $test_name = '... but a missing heading changes the counts';
        $counts = $this->heading_counts(array_slice(self::HEADING_SAMPLE, 0, -1));
        $t->assert($test_name, json_encode($counts), json_encode(self::HEADING_SAMPLE_SHORT_COUNTS));
        $translations = new markdown()->doc_translations();
        $diff = [];
        foreach ([...array_keys(markdown::ABOUT_DOCS), markdown::DOC_PRIVACY] as $doc) {
            foreach (languages::DATA_LANGUAGES as $lan) {
                if (!isset($translations[$doc][$lan])) {
                    $diff[] = $doc . markdown::DOC_EXT . ' has no translation to ' . $lan . ' in ' . basename(files::DOC_TRANSLATIONS);
                }
            }
        }
        foreach ($translations as $doc => $lan_lst) {
            foreach ($lan_lst as $translation) {
                $diff = [...$diff, ...$this->doc_heading_diff($doc, $translation)];
            }
        }
        $test_name = 'each document of the about page has a translation with the same headings';
        $t->assert($test_name, implode(', ', $diff), '');
        return $diff;
    }

    /**
     * @param string $doc the name of a document of /docs/ without the extension e.g. "concept"
     * @param string $translation the name of its translation without the extension e.g. "konzept_de"
     * @return array the problem of the translation e.g. that a file is missing or that it has other headings, empty if there is none
     */
    private function doc_heading_diff(string $doc, string $translation): array
    {
        $result = [];
        $doc_name = $doc . markdown::DOC_EXT;
        $translation_name = $translation . markdown::DOC_EXT;
        if (!is_readable(html_paths::DOCS . $doc_name)) {
            $result[] = $doc_name . ' is missing';
        } elseif (!is_readable(html_paths::DOCS . $translation_name)) {
            $result[] = $translation_name . ' is missing';
        } else {
            $counts = $this->doc_heading_counts($doc_name);
            $translated = $this->doc_heading_counts($translation_name);
            if ($counts != $translated) {
                $result[] = $doc_name . ' has the headings ' . $counts . ', but ' . $translation_name . ' ' . $translated;
            }
        }
        return $result;
    }

    /**
     * @param string $file_name the file name of a document of /docs/ e.g. "faq.md"
     * @return string the number of headings per level of the document as json e.g. '{"#":1,"##":13}'
     */
    private function doc_heading_counts(string $file_name): string
    {
        $lines = file(html_paths::DOCS . $file_name, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            $lines = [];
        }
        return json_encode($this->heading_counts($lines));
    }

    /**
     * @param array $lines the lines of a markdown document
     * @return array the number of headings per level e.g. ["#" => 1, "##" => 8], without the lines of a code block
     */
    private function heading_counts(array $lines): array
    {
        $result = [];
        $in_code = false;
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if (str_starts_with($trimmed, markdown::CODE_FENCE)) {
                $in_code = !$in_code;
            } elseif (!$in_code and preg_match(markdown::HEADING, $trimmed, $match)) {
                $result[$match[1]] = ($result[$match[1]] ?? 0) + 1;
            }
        }
        ksort($result);
        return $result;
    }

    /**
     * write the missing translations of each translation file to the generated report
     * test_files::DOCS_TRANSLATION_FINDINGS, only if the report has changed, so that an unchanged report never shows up
     * as modified
     *
     * @param test_cleanup $t the test harness that writes the file
     * @param array $missing per language the message ids without a text (translation_file_tests)
     * @param array $doc_diff the missing translations of the documents and those with other headings (doc_translation_tests)
     * @return void
     */
    function write_translation_findings(test_cleanup $t, array $missing, array $doc_diff): void
    {
        $test_name = 'a findings report without a finding says so';
        $t->assert($test_name, $this->findings_list([], self::TRANSLATION_FINDINGS_NONE), self::TRANSLATION_FINDINGS_NONE . "\n\n");
        // negative: a finding is listed with the number of the findings
        $test_name = '... but lists a finding';
        $list = $this->findings_list([self::TRANSLATION_NO_TEXT], self::TRANSLATION_FINDINGS_NONE);
        $t->assert_text_contains($test_name, $list, '- `' . self::TRANSLATION_NO_TEXT . '`');
        $md_txt = self::TRANSLATION_FINDINGS_HEADER;
        $md_txt .= '## messages' . "\n\n";
        foreach ($missing as $lan => $ids) {
            $md_txt .= '### ' . $lan . "\n\n" . $this->findings_list($ids, self::TRANSLATION_FINDINGS_NONE);
        }
        $md_txt .= '## documents' . "\n\n";
        $md_txt .= $this->findings_list($doc_diff, self::TRANSLATION_FINDINGS_NONE);
        $old_txt = '';
        if (file_exists(test_files::DOCS_TRANSLATION_FINDINGS)) {
            $old_txt = file_get_contents(test_files::DOCS_TRANSLATION_FINDINGS);
        }
        if ($old_txt !== $md_txt) {
            $t->update_path_file(test_files::DOCS_TRANSLATION_FINDINGS, $md_txt);
        }
    }

    /**
     * @param array $findings the texts of the findings e.g. the message ids without a text
     * @param string $all_fine the text if there is no finding e.g. "1963 messages have a text"
     * @return string the markdown list of the findings with their number, or the text that all is fine
     */
    private function findings_list(array $findings, string $all_fine): string
    {
        $result = $all_fine . "\n\n";
        if ($findings != []) {
            $result = count($findings) . ' findings:' . "\n\n";
            foreach ($findings as $finding) {
                $result .= '- `' . $finding . '`' . "\n";
            }
            $result .= "\n";
        }
        return $result;
    }

    /**
     * verify that no import json of src/main/resources/messages adds a "measured value" qualifier:
     * every value is assumed to be measured, so the qualifier only repeats the default while it
     * lengthens the phrase group and needs a word or triple in every file that borrows it;
     * only the deviation, the word "assumed", is worth recording (see docs/llm/json_structure.md)
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function json_no_measured_value_tests(test_cleanup $t): void
    {
        // the hit detection is shared with test/json_validation.php, which lists the findings
        // of the test imports too, while this rule check judges only the import data
        $chk = new json_validation();
        $names = [];
        foreach ($chk->json_file_list(files::MESSAGE_PATH) as $path) {
            $json_array = json_decode(file_get_contents($path), true);
            if (is_array($json_array)) {
                // only the keys, because the assertion names the file and not the sample entry
                foreach (array_keys($chk->measured_value_hits($json_array)) as $hit) {
                    $names[] = basename($path) . ' (' . $hit . ')';
                }
            }
        }
        sort($names);

        $test_name = 'no import json adds a "' . json_validation::MEASURED_VALUE . '" qualifier';
        $t->assert($test_name, implode(', ', $names), '');
    }

    /**
     * verify that no source name of the main data links to two different urls or dois, because
     * the initial import merges a source by its name, so the second link would be rejected or
     * would replace the first one; the conflict detection is shared with test/json_validation.php
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function json_source_link_tests(test_cleanup $t): void
    {
        $test_name = 'a source name with two different urls is listed';
        $chk = new json_validation();
        $src = [json_fields::NAME => sources::WIKIDATA, json_fields::URL => sources::SIB_URL];
        $src_other = [json_fields::NAME => sources::WIKIDATA, json_fields::URL => sources::BFS_ULR];
        // two file names of the main data as the keys of the files that declare the source
        $hits = $chk->source_link_conflicts([
            files::SYSTEM_VIEWS_FILE => [json_fields::SOURCES => [$src]],
            files::BASE_VIEWS_FILE => [json_fields::SOURCES => [$src_other]],
        ]);
        $t->assert($test_name, count($hits), 1);

        $test_name = 'a source name with the same url or without a url is not listed';
        $src_name_only = [json_fields::NAME => sources::WIKIDATA];
        $hits = $chk->source_link_conflicts([
            files::SYSTEM_VIEWS_FILE => [json_fields::SOURCES => [$src]],
            files::BASE_VIEWS_FILE => [json_fields::SOURCES => [$src, $src_name_only]],
        ]);
        $t->assert($test_name, $hits, []);

        $test_name = 'no source name of the main data links to two different urls or dois';
        $json_by_file = [];
        foreach ($chk->json_file_list(files::MESSAGE_PATH) as $path) {
            $json_array = json_decode(file_get_contents($path), true);
            if (is_array($json_array)) {
                $json_by_file[basename($path)] = $json_array;
            }
        }
        // reads all json files of the main data
        $t->assert($test_name, implode(', ', $chk->source_link_conflicts($json_by_file)), '', $t::TIMEOUT_LIMIT_LONG);
    }

    /**
     * verify that each source type of the import files exists, because the import would only drop an unknown type;
     * the kind of evidence e.g. "meta-analysis" is no source type and belongs to the description of the source
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function json_source_type_tests(test_cleanup $t): void
    {
        $chk = new json_validation();
        $names = [];
        foreach (json_validation::SCAN_PATHS as $sec => $path) {
            foreach ($chk->json_file_list($path) as $file_path) {
                $json = json_decode(file_get_contents($file_path), true);
                foreach ($this->unknown_source_types(is_array($json) ? $json : []) as $name) {
                    $names[] = $sec . ': ' . basename($file_path) . ' - ' . $name;
                }
            }
        }
        $test_name = 'every source type of an import json exists';
        $t->assert($test_name, implode(', ', $names), '', $t::TIMEOUT_LIMIT_LONG);
        $test_name = 'a source type can be named by its code id or by its name';
        $sources = [
            [json_fields::TYPE_NAME => source_types::XBRL],
            [json_fields::TYPE_NAME => source_types::XBRL_NAME]
        ];
        $t->assert($test_name, $this->unknown_source_types([json_fields::SOURCES => $sources]), []);
        // negative: a source without a type is valid, but not a type that does not exist
        $test_name = '... but an unknown source type is reported';
        $sources = [[json_fields::NAME => sources::WIKIDATA], [json_fields::TYPE_NAME => self::SOURCE_TYPE_UNKNOWN]];
        $t->assert($test_name, $this->unknown_source_types([json_fields::SOURCES => $sources]),
            [self::SOURCE_TYPE_UNKNOWN]);
    }

    /**
     * @param array $json_array the decoded json file
     * @return array the source types of the file that source::set_type does not find
     */
    private function unknown_source_types(array $json_array): array
    {
        global $sys;
        $typ_lst = $sys->typ_lst->src_typ;
        $types = array_column($json_array[json_fields::SOURCES] ?? [], json_fields::TYPE_NAME);
        return array_values(array_filter($types,
            fn(?string $typ) => $typ != null and !$typ_lst->has_code_id($typ) and !$typ_lst->has_name($typ)));
    }

    /**
     * verify that the translation checks of json_validation list a translation that two files give differently or
     * both, with the home file of the object, a name that two objects have in one language, because the import
     * refuses the name for the second object, and per home file the objects without a name or description in a main
     * language; the files are in import order, so the first is the home
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function json_translation_tests(test_cleanup $t): void
    {
        $chk = new json_validation();
        $home = files::SYSTEM_VIEWS_FILE;
        $later = files::BASE_VIEWS_FILE;
        $pct_de = $this->word_de(words::PERCENT, self::TRL_NAME_DE);
        $pct_de_other = $this->word_de(words::PERCENT, self::TRL_NAME_DE_OTHER);
        $pct_only = [json_fields::NAME => words::PERCENT];

        $test_name = 'a translation that two files give differently is listed';
        $hits = $chk->translation_hits([
            $home => [json_fields::WORDS => [$pct_de]],
            $later => [json_fields::WORDS => [$pct_de_other]],
        ]);
        $t->assert($test_name, count($hits[json_validation::CHK_TRL_DIFF]), 1);
        $test_name = 'a translation that two files give is listed with the home file of the object';
        $hits = $chk->translation_hits([
            $home => [json_fields::WORDS => [$pct_de]],
            $later => [json_fields::WORDS => [$pct_de]],
        ]);
        $repeat_txt = implode(', ', $hits[json_validation::CHK_TRL_REPEAT]);
        $t->assert_text_contains($test_name, $repeat_txt, json_validation::HOME_FILE_TEXT . $home);
        // negative: e.g. the translation in the home file, which every other file repeats by the name only
        $test_name = 'a translation that only one file gives is neither listed as differing nor as repeated';
        $hits = $chk->translation_hits([
            $home => [json_fields::WORDS => [$pct_de]],
            $later => [json_fields::WORDS => [$pct_only]],
        ]);
        $diff_and_repeat = array_merge($hits[json_validation::CHK_TRL_DIFF], $hits[json_validation::CHK_TRL_REPEAT]);
        $t->assert($test_name, $diff_and_repeat, []);

        $test_name = 'two objects with the same name in a language are listed';
        $fac_de = $this->word_de(words::FACTOR, self::TRL_NAME_DE);
        $hits = $chk->translation_hits([$home => [json_fields::WORDS => [$pct_de, $fac_de]]]);
        $t->assert($test_name, count($hits[json_validation::CHK_TRL_CLASH]), 1);
        // e.g. the Italian "nucleare" of "nuclear" next to the word "nucleare" without translation
        $test_name = '... also if the name of one object is its English name, because it has no translation';
        $fac_pct = $this->word_de(words::FACTOR, words::PERCENT);
        $hits = $chk->translation_hits([$home => [json_fields::WORDS => [$pct_only, $fac_pct]]]);
        $t->assert($test_name, count($hits[json_validation::CHK_TRL_CLASH]), 1);
        // negative: e.g. a source that keeps its citation in every language
        $test_name = '... but not an object whose translation is its own English name';
        $pct_pct = $this->word_de(words::PERCENT, words::PERCENT);
        $hits = $chk->translation_hits([$home => [json_fields::WORDS => [$pct_pct, $fac_de]]]);
        $t->assert($test_name, $hits[json_validation::CHK_TRL_CLASH], []);

        // the name of a value is the name of its group
        $test_name = 'two groups with the same name in a language are listed';
        $grp_pct = $this->word_de(words::PERCENT, self::TRL_NAME_DE) + [json_fields::WORDS => [words::PERCENT]];
        $grp_fac = $this->word_de(words::FACTOR, self::TRL_NAME_DE) + [json_fields::WORDS => [words::FACTOR]];
        $hits = $chk->translation_hits([$home => [json_fields::VALUES => [$grp_pct, $grp_fac]]]);
        $t->assert($test_name, count($hits[json_validation::CHK_TRL_CLASH]), 1);
        $test_name = '... also if the name of one group is its English name, because it has no translation';
        $grp_en = [json_fields::NAME => self::TRL_NAME_DE, json_fields::WORDS => [words::FACTOR]];
        $hits = $chk->translation_hits([$home => [json_fields::VALUES => [$grp_pct, $grp_en]]]);
        $t->assert($test_name, count($hits[json_validation::CHK_TRL_CLASH]), 1);
        // negative: the same group in two files, another name and the word with the name of a group are no clash
        $test_name = '... but not one group of two values, another name or a word with the name of a group';
        $grp_other = $this->word_de(words::FACTOR, self::TRL_NAME_DE_OTHER) + [json_fields::WORDS => [words::FACTOR]];
        $hits = $chk->translation_hits([
            $home => [json_fields::VALUES => [$grp_pct, $grp_other], json_fields::WORDS => [$pct_de]],
            $later => [json_fields::VALUES => [$grp_pct]],
        ]);
        $t->assert($test_name, $hits[json_validation::CHK_TRL_CLASH], []);

        // e.g. a word with only its German name misses the name in the other five main languages
        $test_name = 'an object without a name in a main language is listed by its home file';
        $hits = $chk->translation_hits([$home => [json_fields::WORDS => [$pct_de]]]);
        $missing_txt = implode(', ', $hits[json_validation::CHK_TRL_MISSING]);
        $t->assert_text_contains($test_name, $missing_txt, $home);
        $test_name = '... also without a description in a main language if it has an English description';
        $pct_all = $this->word_all_languages(words::PERCENT);
        $pct_all_desc = $pct_all + [json_fields::DESCRIPTION => self::TRL_DESCRIPTION];
        $hits = $chk->translation_hits([$home => [json_fields::WORDS => [$pct_all_desc]]]);
        $t->assert($test_name, count($hits[json_validation::CHK_TRL_MISSING]), 1);
        // negative: an object with a name in each main language and no description misses nothing
        $test_name = '... but not an object with a name in each main language';
        $hits = $chk->translation_hits([$home => [json_fields::WORDS => [$pct_all]]]);
        $t->assert($test_name, $hits[json_validation::CHK_TRL_MISSING], []);
        // negative: the name of a triple without an explicit name is generated in a language
        $test_name = '... and not a triple without an explicit name and without a description';
        $trp = [json_fields::EX_FROM => words::PERCENT, json_fields::EX_VERB => verbs::IS_NAME,
            json_fields::EX_TO => words::FACTOR];
        $hits = $chk->translation_hits([$home => [json_fields::TRIPLES => [$trp]]]);
        $t->assert($test_name, $hits[json_validation::CHK_TRL_MISSING], []);

        $test_name = 'a value with an English description that misses a main language is listed by its home file';
        $val = [json_fields::WORDS => [words::PERCENT, words::FACTOR], json_fields::NUMBER => 1];
        $val_desc = $val + [json_fields::DESCRIPTION => self::TRL_DESCRIPTION];
        $hits = $chk->translation_hits([$home => [json_fields::VALUES => [$val_desc]]]);
        $missing_txt = implode(', ', $hits[json_validation::CHK_TRL_MISSING]);
        $t->assert_text_contains($test_name, $missing_txt, $home);
        // negative: the description of the value is translated into each main language
        $test_name = '... but not if its description has a translation in each main language';
        $trl_all = array_fill_keys(languages::DATA_LANGUAGES, [json_fields::DESCRIPTION => self::TRL_DESCRIPTION]);
        $val_all = $val_desc + [json_fields::TRANSLATIONS => $trl_all];
        $hits = $chk->translation_hits([$home => [json_fields::VALUES => [$val_all]]]);
        $t->assert($test_name, $hits[json_validation::CHK_TRL_MISSING], []);
        // negative: most values have no description, so nothing is missing
        $test_name = '... and not a value without description';
        $hits = $chk->translation_hits([$home => [json_fields::VALUES => [$val]]]);
        $t->assert($test_name, $hits[json_validation::CHK_TRL_MISSING], []);
    }

    /**
     * @param string $name the English name of the word e.g. "percent"
     * @return array the json of the word with a name in each main language besides English e.g. "percent de"
     */
    private function word_all_languages(string $name): array
    {
        $trl = [];
        foreach (languages::DATA_LANGUAGES as $lan) {
            $trl[$lan] = [json_fields::NAME => $name . ' ' . $lan];
        }
        $result = [json_fields::NAME => $name, json_fields::TRANSLATIONS => $trl];
        return $result;
    }

    /**
     * @param string $name the English name of the word e.g. "percent"
     * @param string $name_de the German name of the word e.g. "Prozent"
     * @return array the json of the word with its German name
     */
    private function word_de(string $name, string $name_de): array
    {
        $trl = [language_codes::DE => [json_fields::NAME => $name_de]];
        $result = [json_fields::NAME => $name, json_fields::TRANSLATIONS => $trl];
        return $result;
    }

    /**
     * verify that the source check of json_validation lists a measured value without a source
     * and a source that the file does not define, but neither an assumed, modelled or calculated
     * value, a setting of an input field, a value template of a csv format nor a value with a defined source; asserted
     * for the use cases, while the other main data is only listed in docs/json_findings.md, because many values still
     * wait for their source
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function json_value_source_tests(test_cleanup $t): void
    {
        $test_name = 'a measured value without a source is listed';
        $chk = new json_validation();
        $phr_names = [words::YEAR];
        $val = [json_fields::WORDS => $phr_names, json_fields::NUMBER => 1];
        $hits = $chk->value_source_hits([json_fields::VALUES => [$val]]);
        $t->assert($test_name, array_keys($hits),
            [json_validation::SOURCE_MISSING . ' - ' . json_encode($phr_names, json_validation::SAMPLE_ENCODING)]);

        $test_name = 'an assumed value without a source is not listed';
        $val[json_fields::WORDS] = [words::YEAR, words::ASSUMED];
        $hits = $chk->value_source_hits([json_fields::VALUES => [$val]]);
        $t->assert($test_name, array_keys($hits), []);

        $test_name = 'a probability range factor without a source is not listed';
        $val[json_fields::WORDS] = [words::YEAR, triples::PROBABILITY_RANGE_FACTOR, triples::SYSTEM_VARIANCE_LOW];
        $hits = $chk->value_source_hits([json_fields::VALUES => [$val]]);
        $t->assert($test_name, array_keys($hits), []);

        $test_name = 'a confidence without a source is not listed';
        $val[json_fields::WORDS] = [words::YEAR, words::CONFIDENCE];
        $hits = $chk->value_source_hits([json_fields::VALUES => [$val]]);
        $t->assert($test_name, array_keys($hits), []);

        $test_name = 'a modelled value without a source is not listed';
        $val[json_fields::WORDS] = [words::YEAR, words::MODELLED];
        $hits = $chk->value_source_hits([json_fields::VALUES => [$val]]);
        $t->assert($test_name, array_keys($hits), []);

        $test_name = 'a calculated value without a source is not listed';
        $val[json_fields::WORDS] = [words::YEAR, words::CALCULATED];
        $hits = $chk->value_source_hits([json_fields::VALUES => [$val]]);
        $t->assert($test_name, array_keys($hits), []);

        foreach ([triples::FIELD_LIMIT_DOWN, triples::FIELD_LIMIT_UP, triples::FIELD_STEP] as $fld_phr) {
            $test_name = 'a ' . $fld_phr . ' of an input field without a source is not listed';
            $val[json_fields::WORDS] = [words::YEAR, $fld_phr];
            $hits = $chk->value_source_hits([json_fields::VALUES => [$val]]);
            $t->assert($test_name, array_keys($hits), []);
        }

        // the number of a table keyword is a setting of the table e.g. the row limit of table_editor_sample.json
        $test_name = 'a table setting without a source is not listed';
        $val[json_fields::WORDS] = [words::YEAR, triples::SYSTEM_ROW_LIMIT];
        $hits = $chk->value_source_hits([json_fields::VALUES => [$val]]);
        $t->assert($test_name, array_keys($hits), []);
        $test_name = '... because every table keyword exempts a value from the source check';
        $t->assert_true($test_name, in_array(triples::SYSTEM_VIEW_VERSION, $chk->source_exempt_phrases()));
        // negative: a phrase that is no table keyword and no estimate still needs a source
        $test_name = '... but a measured value next to the table setting phrases still needs a source';
        $t->assert_false($test_name, in_array(words::YEAR, $chk->source_exempt_phrases()));

        // convert_csv multiplies the number of a value template with a cell and writes it with the source of the csv
        $test_name = 'a value template of a csv format without a source is not listed';
        $fmt_arr = json_decode(file_get_contents(files_cfg::BANK_POSITION_CSV_FILE), true);
        $hits = $chk->value_source_hits($fmt_arr);
        $t->assert($test_name, array_keys($hits), []);
        // negative: a value of the format file that names no column of the csv is no template
        $test_name = '... but a measured value of the format file still needs a source';
        $fmt_arr[json_fields::VALUES] = [[json_fields::WORDS => $phr_names, json_fields::NUMBER => 1]];
        $hits = $chk->value_source_hits($fmt_arr);
        $missing_key = json_validation::SOURCE_MISSING . ' - ' . json_encode($phr_names, json_validation::SAMPLE_ENCODING);
        $t->assert($test_name, array_keys($hits), [$missing_key]);

        $test_name = 'a value with a source of the file is not listed';
        $val = [json_fields::WORDS => $phr_names, json_fields::SOURCE_NAME => sources::WIKIDATA];
        $src = [json_fields::NAME => sources::WIKIDATA];
        $hits = $chk->value_source_hits([json_fields::SOURCES => [$src], json_fields::VALUES => [$val]]);
        $t->assert($test_name, array_keys($hits), []);

        $test_name = 'a value with a source that the file does not define is listed';
        $hits = $chk->value_source_hits([json_fields::VALUES => [$val]]);
        $src_key = json_validation::SOURCE_NOT_IN_FILE . ' "' . sources::WIKIDATA . '" - '
            . json_encode($phr_names, json_validation::SAMPLE_ENCODING);
        $t->assert($test_name, array_keys($hits), [$src_key]);

        // a use case shows the source of each number, so every measured number names a study of its file
        $test_name = 'every measured value of a use case names a source of its file';
        $uc_hits = [];
        foreach ($chk->json_file_list(files_cfg::USE_CASE_PATH) as $uc_path) {
            $uc_arr = json_decode(file_get_contents($uc_path), true) ?? [];
            foreach (array_keys($chk->value_source_hits($uc_arr)) as $hit) {
                $uc_hits[] = basename($uc_path) . ': ' . $hit;
            }
        }
        $t->assert($test_name, $uc_hits, []);
        $npp_arr = json_decode(file_get_contents(files_cfg::NPP_CH_VOTE_FILE), true);
        // an assumed value is exempt from the check, so the study that an assumption rests on is asserted here
        $test_name = '... and the assumed reserve cost names the source of its cost per kW';
        $rsv_vals = array_filter($npp_arr[json_fields::VALUES], fn($val) => $val[json_fields::WORDS] ==
            [triple_names::NEW_NPP_VOTE, triple_names::RESERVE_COST, words::ASSUMED, triple_names::CHF_PER_MWH]);
        $rsv_src = array_column($rsv_vals, json_fields::SOURCE_NAME);
        $t->assert($test_name, $chk->value_source_hits([json_fields::SOURCES => $npp_arr[json_fields::SOURCES],
            json_fields::VALUES => $rsv_vals]), []);
        $test_name = '... which is one source';
        $t->assert($test_name, count($rsv_src), 1);
        // negative: a measured value of the file without its source is listed
        $test_name = '... but a measured value of the Swiss NPP vote without its source is listed';
        $npp_vals = array_values(array_filter($npp_arr[json_fields::VALUES], fn($val) => isset($val[json_fields::SOURCE_NAME])
            and !in_array(words::ASSUMED, $val[json_fields::WORDS])));
        unset($npp_vals[0][json_fields::SOURCE_NAME]);
        $t->assert($test_name, count($chk->value_source_hits([json_fields::VALUES => [$npp_vals[0]]])), 1);
    }

    /**
     * verify that no word of the main data has a space, because a composition belongs in a triple of the single
     * words, and that the check of json_validation lists a word with a space or an abbreviation, but neither a proper
     * noun nor a percent typed word, which stays a word, because a percent typed triple is a ratio unit that is never
     * shown times 100 (phrase::is_ratio_unit), nor the label of a wikidata item nor a test word
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function json_word_space_tests(test_cleanup $t): void
    {
        $test_name = 'no word of the main data has a space';
        $chk = new json_validation();
        $names = [];
        foreach ($chk->json_file_list(files::MESSAGE_PATH) as $file_path) {
            $json = json_decode(file_get_contents($file_path), true);
            $hits = is_array($json) ? $chk->word_space_hits($json) : [];
            foreach (array_keys($hits) as $name) {
                $names[] = basename($file_path) . ' - ' . $name;
            }
        }
        // reads all json files of the main data
        $t->assert($test_name, implode(', ', $names), '', $t::TIMEOUT_LIMIT_LONG);

        $test_name = 'a word with a space is listed';
        $space_name = words::PERCENT . ' ' . words::YEAR;
        $wrd = [json_fields::NAME => $space_name];
        $hits = $chk->word_space_hits([json_fields::WORDS => [$wrd]]);
        $t->assert($test_name, array_keys($hits), ['"' . $space_name . '"']);
        // negative: a percent typed word with a space is not listed
        $test_name = '... but not a percent typed word';
        $wrd[json_fields::TYPE_NAME] = phrase_types::PERCENT;
        $hits = $chk->word_space_hits([json_fields::WORDS => [$wrd]]);
        $t->assert($test_name, array_keys($hits), []);

        $test_name = 'a name with an abbreviation is listed, because the abbreviation is a word of its own';
        $hits = $chk->word_space_hits([json_fields::WORDS => [[json_fields::NAME => self::WORD_ABBREVIATION]]]);
        $t->assert($test_name, array_keys($hits), ['"' . self::WORD_ABBREVIATION . '"']);
        // negative: a proper noun keeps its space
        $test_name = '... but not a proper noun';
        $hits = $chk->word_space_hits([json_fields::WORDS => [[json_fields::NAME => self::WORD_PROPER]]]);
        $t->assert($test_name, array_keys($hits), []);
        $test_name = '... and not a proper noun with a qualifier in brackets';
        $hits = $chk->word_space_hits([json_fields::WORDS => [[json_fields::NAME => self::WORD_PROPER_BRACKET]]]);
        $t->assert($test_name, array_keys($hits), []);
        // negative: a lower case part outside the brackets is a common noun of its own
        $test_name = 'a proper noun with a lower case part is listed';
        $hits = $chk->word_space_hits([json_fields::WORDS => [[json_fields::NAME => self::WORD_PROPER_LOWER_PART]]]);
        $t->assert($test_name, array_keys($hits), ['"' . self::WORD_PROPER_LOWER_PART . '"']);

        // the label of a wikidata item names one external concept like a proper noun
        $test_name = 'a word with a wikidata ref is not listed';
        $wiki_ref = [json_fields::NAME => self::WORD_WIKIDATA_KEY, json_fields::TYPE_NAME => ref_types::WIKIDATA];
        $wrd = [json_fields::NAME => self::WORD_WIKIDATA, json_fields::REFS => [$wiki_ref]];
        $hits = $chk->word_space_hits([json_fields::WORDS => [$wrd]]);
        $t->assert($test_name, array_keys($hits), []);
        // negative: a ref of another type names no wikidata item
        $test_name = '... but a word with a wikipedia ref is listed';
        $wiki_ref[json_fields::TYPE_NAME] = ref_types::WIKIPEDIA;
        $wrd[json_fields::REFS] = [$wiki_ref];
        $hits = $chk->word_space_hits([json_fields::WORDS => [$wrd]]);
        $t->assert($test_name, array_keys($hits), ['"' . self::WORD_WIKIDATA . '"']);

        // a reserved test word is no domain concept
        $test_name = 'a test word is not listed';
        $test_wrd = [json_fields::NAME => word_names::TEST_ONLY_TRANSLATED];
        $hits = $chk->word_space_hits([json_fields::WORDS => [$test_wrd]]);
        $t->assert($test_name, array_keys($hits), []);
        // negative: the complete name is compared, so a name that only starts like a test word is listed
        $test_name = '... but a name that only starts like a test word is listed';
        $test_like = word_names::TEST_ONLY_TRANSLATED . ' ' . words::YEAR;
        $hits = $chk->word_space_hits([json_fields::WORDS => [[json_fields::NAME => $test_like]]]);
        $t->assert($test_name, array_keys($hits), ['"' . $test_like . '"']);

        $test_name = 'a converter input is no import file, so it is not checked';
        $wiki_files = $chk->json_file_list(test_paths::IMPORT_WIKIPEDIA);
        $t->assert_contains_not($test_name, $wiki_files, test_files::IMPORT_CURRENCY_WIKI);
        // negative: the converted json of the same folder is checked
        $test_name = '... but the converter output is';
        $t->assert_contains($test_name, $wiki_files, test_files::IMPORT_CURRENCY_CONVERT);
        // the warning test file has an unknown section on purpose, which import_tests expects as a warning
        $test_name = 'a file that breaks a rule on purpose is not checked';
        $import_files = $chk->json_file_list(test_paths::IMPORT);
        $t->assert_contains_not($test_name, $import_files, test_files::IMPORT_WARNING);
        // negative: the other files of its folder are checked
        $test_name = '... but the other files of its folder are';
        $t->assert_contains($test_name, $import_files, test_files::IMPORT_ELECTRICITY_PRICES);
    }

    /**
     * verify that the checks of json_validation list a word that joins other words by a hyphen, a slash or a dot, by a
     * number followed by letters, by the case of its parts or as a proper noun of known words, but neither a proper
     * noun with a hyphen, a number nor a name of the exceptions file, and that the main data has no such word
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function json_word_join_tests(test_cleanup $t): void
    {
        $test_name = 'no word of the main data is combined of other words';
        $chk = new json_validation();
        $main = [];
        foreach ($chk->json_file_list(files::MESSAGE_PATH) as $file_path) {
            $json = json_decode(file_get_contents($file_path), true);
            if (is_array($json)) {
                $main[$file_path] = $json;
            }
        }
        $known = $chk->known_word_names($main);
        $exceptions = $chk->word_exceptions();
        $names = [];
        $joined = [];
        foreach ($main as $file_path => $json) {
            foreach (array_keys($chk->word_combined_hits($json, $known, $exceptions)) as $name) {
                $names[] = basename($file_path) . ' - ' . $name;
            }
            foreach (array_keys($chk->word_join_hits($json, $exceptions)) as $name) {
                $joined[] = basename($file_path) . ' - ' . $name;
            }
        }
        // reads all json files of the main data
        $t->assert($test_name, implode(', ', $names), '', $t::TIMEOUT_LIMIT_LONG);
        $test_name = 'no word of the main data is joined by a hyphen or a number followed by letters';
        $t->assert($test_name, implode(', ', $joined), '');

        $test_name = 'a word joined by a hyphen is listed';
        $hits = $chk->word_join_hits([json_fields::WORDS => [[json_fields::NAME => self::WORD_HYPHEN]]], []);
        $t->assert($test_name, array_keys($hits), ['"' . self::WORD_HYPHEN . '"']);
        // negative: a proper noun and a date keep their hyphen
        $test_name = '... but not a proper noun with a hyphen';
        $hits = $chk->word_join_hits([json_fields::WORDS => [[json_fields::NAME => self::WORD_HYPHEN_PROPER]]], []);
        $t->assert($test_name, array_keys($hits), []);
        $test_name = '... and not a date';
        $hits = $chk->word_join_hits([json_fields::WORDS => [[json_fields::NAME => self::WORD_HYPHEN_DATE]]], []);
        $t->assert($test_name, array_keys($hits), []);

        $test_name = 'a word with a number followed by letters is listed';
        $digit_json = [json_fields::WORDS => [[json_fields::NAME => self::WORD_DIGIT_LETTER]]];
        $hits = $chk->word_join_hits($digit_json, []);
        $t->assert($test_name, array_keys($hits), ['"' . self::WORD_DIGIT_LETTER . '"']);
        // negative: a name of the exceptions file is not listed
        $test_name = '... but not if it is a known exception';
        $hits = $chk->word_join_hits($digit_json, [self::WORD_DIGIT_LETTER]);
        $t->assert($test_name, array_keys($hits), []);
        $test_name = '... and not if it is an ISIN, which is an external key';
        $hits = $chk->word_join_hits([json_fields::WORDS => [[json_fields::NAME => self::WORD_ISIN]]], []);
        $t->assert($test_name, array_keys($hits), []);
        // negative: a wrong check digit makes the name no ISIN
        $test_name = 'a name like an ISIN with a wrong check digit is listed';
        $wrong_isin_json = [json_fields::WORDS => [[json_fields::NAME => self::WORD_ISIN_WRONG_CHECK_DIGIT]]];
        $hits = $chk->word_join_hits($wrong_isin_json, []);
        $t->assert($test_name, array_keys($hits), ['"' . self::WORD_ISIN_WRONG_CHECK_DIGIT . '"']);

        $test_name = 'a word after a prefix is listed, because the prefix is a word of its own';
        $prefix_json = [json_fields::WORDS => [[json_fields::NAME => self::WORD_WITH_PREFIX]]];
        $hits = $chk->word_join_hits($prefix_json, $exceptions);
        $t->assert($test_name, array_keys($hits), ['"' . self::WORD_WITH_PREFIX . '"']);

        $test_name = 'a unit joined by a slash or a dot is listed, because it is the symbol of a triple';
        $unit_words = array_map(fn(string $name) => [json_fields::NAME => $name], self::WORD_UNIT_JOINED);
        $hits = $chk->word_join_hits([json_fields::WORDS => $unit_words], $exceptions);
        $expected = array_map(fn(string $name) => '"' . $name . '"', self::WORD_UNIT_JOINED);
        $t->assert($test_name, array_keys($hits), $expected);
        // negative: an acronym written with a slash is a name of the exceptions file
        $test_name = '... but not an acronym of the exceptions file';
        $acronym_json = [json_fields::WORDS => [[json_fields::NAME => self::WORD_ACRONYM_SLASH]]];
        $hits = $chk->word_join_hits($acronym_json, $exceptions);
        $t->assert($test_name, array_keys($hits), []);

        $test_name = 'a word combined of known words by their case is listed';
        $combined_json = [json_fields::WORDS => [[json_fields::NAME => self::WORD_COMBINED]]];
        $hits = $chk->word_combined_hits($combined_json, self::WORD_COMBINED_PARTS, []);
        $t->assert($test_name, array_keys($hits), ['"' . self::WORD_COMBINED . '"']);
        // negative: a part that is no known word makes the name no combination
        $test_name = '... but not if one part is no known word';
        $some_parts = array_slice(self::WORD_COMBINED_PARTS, 1);
        $hits = $chk->word_combined_hits($combined_json, $some_parts, []);
        $t->assert($test_name, array_keys($hits), []);
        $test_name = '... and not if it is a known exception';
        $hits = $chk->word_combined_hits($combined_json, self::WORD_COMBINED_PARTS, [self::WORD_COMBINED]);
        $t->assert($test_name, array_keys($hits), []);
        $test_name = '... and not if it is an ISIN of known words';
        $isin_json = [json_fields::WORDS => [[json_fields::NAME => self::WORD_ISIN_COMBINED]]];
        $hits = $chk->word_combined_hits($isin_json, self::WORD_ISIN_COMBINED_PARTS, []);
        $t->assert($test_name, array_keys($hits), []);

        $test_name = 'a proper noun of known words is listed';
        $proper_json = [json_fields::WORDS => [[json_fields::NAME => self::WORD_PROPER_COMBINED]]];
        $hits = $chk->word_combined_hits($proper_json, self::WORD_PROPER_COMBINED_PARTS, []);
        $t->assert($test_name, array_keys($hits), ['"' . self::WORD_PROPER_COMBINED . '"']);
        // negative: a proper noun with a part that is no known word is a name of its own
        $test_name = '... but not if one part is no known word';
        $some_parts = array_slice(self::WORD_PROPER_COMBINED_PARTS, 1);
        $hits = $chk->word_combined_hits($proper_json, $some_parts, []);
        $t->assert($test_name, array_keys($hits), []);

        $test_name = 'the exceptions file names e.g. the unit symbols';
        $t->assert_contains($test_name, $exceptions, [self::WORD_UNIT_SYMBOL, self::WORD_ACRONYM_SLASH]);
    }

    /**
     * verify that the main data names a word or a symbol with several meanings only by one of its meanings e.g.
     * "European Union" = {union (political) of Europe}, and that the check lists a triple that names the word itself
     * (docs/llm/json_structure.md "Disambiguate an ambiguous word" and "An ambiguous symbol")
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function json_word_meaning_tests(test_cleanup $t): void
    {
        $test_name = 'the main data names a word with several meanings only by one of its meanings';
        $chk = new json_validation();
        $bare = [];
        foreach ($chk->json_file_list(files::MESSAGE_PATH) as $file_path) {
            $json = json_decode(file_get_contents($file_path), true) ?? [];
            foreach ($chk->bare_meaning_hits($json, self::WORDS_WITH_MEANINGS) as $hit => $name) {
                $bare[] = basename($file_path) . ': ' . $hit . ' (' . $name . ')';
            }
        }
        // reads all json files of the main data
        $t->assert($test_name, $bare, [], $t::TIMEOUT_LIMIT_LONG);

        // negative: a triple that links the word itself is listed
        $test_name = '... and the check lists a triple that links the word itself';
        $bare_trp = [
            json_fields::EX_FROM => word_names::UNION,
            json_fields::EX_VERB => verbs::OF_NAME,
            json_fields::EX_TO => word_names::EUROPE
        ];
        $hits = $chk->bare_meaning_hits([json_fields::TRIPLES => [$bare_trp]], self::WORDS_WITH_MEANINGS);
        $t->assert($test_name, array_values($hits), [word_names::UNION]);
        $test_name = '... but not the triple that defines one of its meanings';
        $meaning_trp = [
            json_fields::EX_FROM => word_names::UNION,
            json_fields::EX_VERB => verbs::MUST_BE_ONE_OF_NAME,
            json_fields::EX_TO => word_names::POLITICAL
        ];
        $hits = $chk->bare_meaning_hits([json_fields::TRIPLES => [$meaning_trp]], self::WORDS_WITH_MEANINGS);
        $t->assert($test_name, $hits, []);
    }

    /**
     * verify that each child of a phrase in the main data has a value of each phrase that the add view asks for e.g.
     * the potential loss of each global problem, and that the check lists a child without it (triples::SYSTEM_ADD_MANDATORY)
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function json_mandatory_value_tests(test_cleanup $t): void
    {
        $test_name = 'each child in the main data has a value of each phrase that the add view asks for';
        $chk = new json_validation();
        $json_lst = [];
        foreach ($chk->json_file_list(files::MESSAGE_PATH) as $file_path) {
            $json_lst[] = json_decode(file_get_contents($file_path), true) ?? [];
        }
        // reads all json files of the main data
        $t->assert($test_name, $chk->mandatory_value_hits($json_lst), [], $t::TIMEOUT_LIMIT_LONG);

        // negative: the child without the value is listed, but not the child with the value
        $test_name = '... and the check lists a child without the value';
        $hits = $chk->mandatory_value_hits([self::MANDATORY_VALUE_SAMPLE]);
        $t->assert($test_name, $hits, [word_names::POVERTY . ' - ' . triple_names::POTENTIAL_LOSS]);
    }

    /**
     * verify that the number type check of json_validation lists a value, a result or a
     * calc-validation entry with more than one phrase of the type measure unit, percent or factor,
     * but not an entry with one such phrase; the main data is only listed in
     * docs/json_findings.md and not asserted, because many values still wait for their triple
     * (see docs/llm/json_structure.md)
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function json_value_number_type_tests(test_cleanup $t): void
    {
        $test_name = 'the phrases of the type measure unit, percent or factor are collected over the files';
        $chk = new json_validation();
        $wrd_pct = [json_fields::NAME => words::PERCENT, json_fields::TYPE_NAME => phrase_types::PERCENT];
        $wrd_fac = [json_fields::NAME => words::FACTOR, json_fields::TYPE_NAME => phrase_types::FACTOR];
        $wrd_year = [json_fields::NAME => words::YEAR, json_fields::TYPE_NAME => phrase_types::TIME];
        // a unit triple without a name is known by its generated name
        $trp_unit = [json_fields::EX_FROM => words::PERCENT, json_fields::EX_VERB => verbs::PER,
            json_fields::EX_TO => words::YEAR, json_fields::TYPE_NAME => phrase_types::MEASURE];
        $unit_name = words::PERCENT . ' ' . verbs::PER . ' ' . words::YEAR;
        $phr_types = $chk->number_type_names([
            [json_fields::WORDS => [$wrd_pct, $wrd_year]],
            [json_fields::WORDS => [$wrd_fac], json_fields::TRIPLES => [$trp_unit]],
        ]);
        $t->assert($test_name, $phr_types, [
            words::PERCENT => phrase_types::PERCENT,
            words::FACTOR => phrase_types::FACTOR,
            $unit_name => phrase_types::MEASURE,
        ]);

        $test_name = 'a value with a percent and a factor phrase is listed';
        $phr_names = [words::YEAR, words::PERCENT, words::FACTOR, words::ASSUMED];
        $val = [json_fields::WORDS => $phr_names, json_fields::NUMBER => 1];
        $hits = $chk->number_type_hits([json_fields::VALUES => [$val]], $phr_types);
        $val_key = json_fields::VALUES
            . ' ' . json_encode([words::PERCENT, words::FACTOR], json_validation::SAMPLE_ENCODING)
            . ' in ' . json_encode($phr_names, json_validation::SAMPLE_ENCODING);
        $t->assert($test_name, array_keys($hits), [$val_key]);

        $test_name = 'a calc-validation result with two such phrases is listed, its context is not checked';
        $calc = [json_fields::CONTEXT => $phr_names, json_fields::WORDS => [$unit_name, words::FACTOR]];
        $hits = $chk->number_type_hits([json_fields::CALC_VALIDATION => [$calc]], $phr_types);
        $calc_key = json_fields::CALC_VALIDATION
            . ' ' . json_encode([$unit_name, words::FACTOR], json_validation::SAMPLE_ENCODING)
            . ' in ' . json_encode([$unit_name, words::FACTOR], json_validation::SAMPLE_ENCODING);
        $t->assert($test_name, array_keys($hits), [$calc_key]);

        $test_name = 'a value with one such phrase is not listed';
        $val[json_fields::WORDS] = [words::YEAR, words::PERCENT, words::ASSUMED];
        $hits = $chk->number_type_hits([json_fields::VALUES => [$val]], $phr_types);
        $t->assert($test_name, array_keys($hits), []);

        $test_name = 'a value with a unit triple instead of its typed parts is not listed';
        $val[json_fields::WORDS] = [$unit_name, words::ASSUMED];
        $hits = $chk->number_type_hits([json_fields::VALUES => [$val]], $phr_types);
        $t->assert($test_name, array_keys($hits), []);
    }

    /**
     * verify that every verb a group array of verbs.php names is defined in verbs.json: the groups
     * (CATEGORY_VERBS, PROPERTY_VERBS, SYNONYM_VERBS, ARGUMENT_VERBS) are the coded functionality of
     * a verb, so a group entry without a verb row is a predicate that silently never matches
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function verb_group_tests(test_cleanup $t): void
    {
        $known = [];
        foreach ($this->verbs_json()[json_fields::VERBS] ?? [] as $vrb) {
            $known[$vrb[json_fields::CODE_ID]] = true;
        }
        $groups = [
            'CATEGORY_VERBS' => verbs::CATEGORY_VERBS,
            'PROPERTY_VERBS' => verbs::PROPERTY_VERBS,
            'SYNONYM_VERBS' => verbs::SYNONYM_VERBS,
            'ARGUMENT_VERBS' => verbs::ARGUMENT_VERBS,
        ];
        $missing = [];
        foreach ($groups as $name => $group) {
            foreach ($group as [$code_id, $direction]) {
                if (!array_key_exists($code_id, $known)) {
                    $missing[] = $name . ': ' . $code_id;
                }
            }
        }
        sort($missing);

        $test_name = 'every verb of a verbs.php group is defined in verbs.json';
        $t->assert($test_name, implode(', ', $missing), '');
    }

    /**
     * verify that the timeout report of a saved test log (bin/test_timeouts.php) reads each timeout line with its
     * section, test name, seconds, limit and time categories, and that no other line of the log is taken as a timeout
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function test_timeouts_tests(test_cleanup $t): void
    {
        $tim = new test_timing();
        $log = self::TIMEOUT_LOG;
        $test_name = 'a timeout line gives its section, test name, seconds, limit and time categories with their steps';
        $tmo_lst = $tim->timeouts($log);
        $t->assert($test_name, $tmo_lst[0] ?? [], self::TIMEOUT_EXPECTED);

        // negative: an ok line, a failed test, a progress line and a header that names a timeout are no timeout
        $test_name = '... but an ok line, a failed test, a progress line and a section header are no timeout';
        $names = array_column($tmo_lst, test_timing::TMO_NAME);
        $t->assert($test_name, $names, [self::TIMEOUT_NAME, test_base::SWITCH_NAME, self::TIMEOUT_API_NAME]);
        $test_name = '... and a test name that contains " section " keeps its full name';
        $t->assert($test_name, $names[0] ?? '', self::TIMEOUT_NAME);

        $test_name = 'the timeouts are sorted by the seconds over the limit';
        $slowest = array_column($tim->slowest($tmo_lst), test_timing::TMO_NAME);
        $t->assert($test_name, $slowest, [test_base::SWITCH_NAME, self::TIMEOUT_NAME, self::TIMEOUT_API_NAME]);
        $test_name = 'the seconds are summed per time category over all timeouts';
        $t->assert($test_name, $tim->category_sums($tmo_lst), ['db_read' => 3.1, 'api' => 2.9, 'not_specified' => 1.2]);
        $test_name = 'the timeouts are counted per section';
        $t->assert($test_name, $tim->section_counts($tmo_lst), ['api timeout check' => 2, 'db read word' => 1]);
        $test_name = 'the report lists the timeouts per section';
        $t->assert_text_contains($test_name, $tim->timeouts_md($log), '| api timeout check | 2 |');

        // negative: a log without a timeout gives a report that says so
        $test_name = 'a log without a timeout gives a report with no timeouts';
        $no_tmo_md = $tim->timeouts_md("000.0000 db read word \n003.0000 ok word load, took 0.01 seconds\n");
        $t->assert_text_contains($test_name, $no_tmo_md, test_timing::NO_TIMEOUTS);
    }

    /**
     * verify that the wikidata ref check (bin/wikidata_ref_check.php) collects the wikidata refs of an import json,
     * reads the items, the error and the redirects of a fixed answer and builds the request url, all offline
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function wikidata_ref_check_tests(test_cleanup $t): void
    {
        $chk = new wikidata_ref_check();
        $wiki_ref = [json_fields::NAME => refs::MATH_WIKIPEDIA_KEY, json_fields::TYPE_NAME => ref_types::WIKIPEDIA];
        $data_ref = [json_fields::NAME => refs::MATH_KEY, json_fields::TYPE_NAME => ref_types::WIKIDATA];
        $test_name = 'a phrase with a wikidata ref is compared with its wikipedia ref';
        $json = [json_fields::WORDS => [[json_fields::NAME => words::MATH, json_fields::REFS => [$wiki_ref, $data_ref]]]];
        $phr_refs = $chk->phrase_refs($json, files_cfg::MATH_FILE);
        $t->assert($test_name, $phr_refs, [[files_cfg::MATH_FILE, words::MATH, [refs::MATH_KEY], [refs::MATH_WIKIPEDIA_KEY]]]);
        $test_name = '... and without a wikipedia ref with the page of its name';
        $json = [json_fields::WORDS => [[json_fields::NAME => words::MATH, json_fields::REFS => [$data_ref]]]];
        $phr_refs = $chk->phrase_refs($json, files_cfg::MATH_FILE);
        $t->assert($test_name, $phr_refs, [[files_cfg::MATH_FILE, words::MATH, [refs::MATH_KEY], [words::MATH]]]);
        // negative: a phrase without a wikidata ref is not checked
        $test_name = '... but a phrase without a wikidata ref is not checked';
        $json = [json_fields::WORDS => [[json_fields::NAME => words::MATH, json_fields::REFS => [$wiki_ref]]]];
        $t->assert($test_name, $chk->phrase_refs($json, files_cfg::MATH_FILE), []);

        $test_name = 'a wikipedia ref is read as the page title that wikidata links';
        $t->assert($test_name, $chk->title(self::WIKIPEDIA_SLUG), self::WIKIPEDIA_TITLE);
        $test_name = '... and a phrase name with an upper case first letter';
        $t->assert($test_name, $chk->title(words::MATH), refs::MATH_WIKIPEDIA_KEY);
        $test_name = 'a wikidata item id can be asked for';
        $t->assert_true($test_name, $chk->is_id(refs::MATH_KEY));
        // negative: a key that is no item id is never sent to wikidata
        $test_name = '... but not a key that is no item id';
        $t->assert_false($test_name, $chk->is_id(refs::MATH_WIKIPEDIA_KEY));
        $test_name = 'the request url names the ids';
        $url = $chk->url(wikidata_ref_check::FIELD_IDS, [refs::MATH_KEY, refs::PI_KEY]);
        $t->assert_text_contains($test_name, $url, 'ids=' . refs::MATH_KEY . '%7C' . refs::PI_KEY);

        $test_name = 'a wikidata answer gives the label and the wikipedia page of each item';
        $items = $chk->items(self::WIKIDATA_ANSWER);
        $t->assert($test_name, $items, [refs::MATH_KEY => [words::MATH, refs::MATH_WIKIPEDIA_KEY]]);
        // negative: an error answer gives no item but its id, which the next request leaves out
        $test_name = '... but an error answer gives no item';
        $t->assert($test_name, $chk->items(self::WIKIDATA_ERROR_ANSWER), []);
        $test_name = 'an error answer names the id that has failed the request';
        $t->assert($test_name, $chk->error_id(self::WIKIDATA_ERROR_ANSWER), self::WIKIDATA_ERROR_ID);
        $test_name = '... but an answer with items names no failed id';
        $t->assert($test_name, $chk->error_id(self::WIKIDATA_ANSWER), '');
        $test_name = 'a wikipedia answer gives the target of each redirect';
        $rdr = $chk->redirects(self::WIKIPEDIA_REDIRECT_ANSWER);
        $t->assert($test_name, $rdr, [self::WIKIPEDIA_REDIRECT => refs::MATH_WIKIPEDIA_KEY]);
        $test_name = '... but an answer without a redirect gives none';
        $t->assert($test_name, $chk->redirects(self::WIKIDATA_ANSWER), []);
        $this->wikidata_ref_mismatch_tests($t);
    }

    /**
     * verify that the wikidata ref check lists a wikidata ref that is not the item of the wikipedia page of its
     * phrase and a key that is no item id, but not a ref that matches the page directly or via a redirect
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function wikidata_ref_mismatch_tests(test_cleanup $t): void
    {
        $chk = new wikidata_ref_check();
        $items = $chk->items(self::WIKIDATA_ANSWER);
        $phr_ref = [files_cfg::MATH_FILE, words::MATH, [refs::MATH_KEY], [refs::MATH_WIKIPEDIA_KEY]];
        $test_name = 'a wikidata ref that is the item of the wikipedia page is no mismatch';
        $t->assert($test_name, $chk->mismatches([$phr_ref], $items, []), []);
        $test_name = '... and neither if the wikipedia ref redirects to the page of the item';
        $rdr_ref = [files_cfg::MATH_FILE, words::MATH, [refs::MATH_KEY], [self::WIKIPEDIA_REDIRECT]];
        $rdr = [self::WIKIPEDIA_REDIRECT => refs::MATH_WIKIPEDIA_KEY];
        $t->assert($test_name, $chk->mismatches([$rdr_ref], $items, $rdr), []);
        // negative: a ref to another item and a key that is no item id are listed
        $test_name = 'a wikidata ref to another item is listed';
        $other_ref = [files_cfg::MATH_FILE, words::MATH, [refs::PI_KEY], [refs::MATH_WIKIPEDIA_KEY]];
        $lines = $chk->mismatches([$other_ref], $items, []);
        $t->assert_text_contains($test_name, implode("\n", $lines), refs::PI_KEY);
        $test_name = '... and a key that is no wikidata item id';
        $no_id_ref = [files_cfg::MATH_FILE, words::MATH, [refs::MATH_WIKIPEDIA_KEY], [refs::MATH_WIKIPEDIA_KEY]];
        $lines = $chk->mismatches([$no_id_ref], $items, []);
        $t->assert_text_contains($test_name, implode("\n", $lines), wikidata_ref_check::NO_ID);
        $test_name = 'each page is asked for once with its title';
        $t->assert($test_name, $chk->titles([$phr_ref, $other_ref, $rdr_ref]), [refs::MATH_WIKIPEDIA_KEY, self::WIKIPEDIA_REDIRECT]);
        $test_name = 'each item id is asked for once';
        $t->assert($test_name, $chk->ids([$phr_ref, $other_ref, $rdr_ref]), [refs::MATH_KEY, refs::PI_KEY]);
        // negative: a key that is no item id would fail the whole request
        $test_name = '... but not a key that is no item id';
        $t->assert($test_name, $chk->ids([$no_id_ref]), []);
        $test_name = 'the report says if all refs match';
        $t->assert_text_contains($test_name, $chk->md([]), wikidata_ref_check::NO_MISMATCH);
        $test_name = '... but not if a ref is listed';
        $t->assert_text_not_contains($test_name, $chk->md($lines), wikidata_ref_check::NO_MISMATCH);
    }

    /**
     * verify that the code reads every seeded verb except the ones of VERBS_WITHOUT_CODE, so that a verb that is seeded
     * for a function, but never coded, is found e.g. "term type needed"; a verb counts as read if the code names its
     * const or a verbs.php list that contains it, but not if only the dummy verb list of the unit tests names it
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function verb_code_read_tests(test_cleanup $t): void
    {
        $test_name = 'every seeded verb is read by code or listed as a verb without code';
        $unread = $this->unread_verbs($this->verbs_json()[json_fields::VERBS] ?? [], $this->verb_read_consts());
        $expected = self::VERBS_WITHOUT_CODE;
        sort($unread);
        sort($expected);
        $t->assert($test_name, $unread, $expected);

        // negative: a verb whose const no code names is listed
        $test_name = '... and a verb that no code reads is listed';
        $is_row = [json_fields::NAME => verbs::IS_NAME, json_fields::CODE_ID => verbs::IS];
        $selector_row = [json_fields::NAME => verbs::SELECTOR_NAME, json_fields::CODE_ID => verbs::SELECTOR];
        $t->assert($test_name, $this->unread_verbs([$is_row, $selector_row], ['IS']), [verbs::SELECTOR]);

        $test_name = '... but not a verb of a verbs.php list that the code reads';
        $symbol_row = [json_fields::NAME => verbs::SYMBOL_NAME, json_fields::CODE_ID => verbs::SYMBOL];
        $t->assert($test_name, $this->unread_verbs([$symbol_row], ['PRELOAD_VERBS']), []);
    }

    /**
     * @param array $vrb_lst the verbs of verbs.json
     * @param array $read_consts the names of the verbs.php consts that the code reads e.g. "IS_ID" or "PRELOAD_VERBS"
     * @return array the code ids of the verbs whose code id or name is neither a read const nor in a read list
     */
    private function unread_verbs(array $vrb_lst, array $read_consts): array
    {
        $read_values = [];
        foreach ($read_consts as $const_name) {
            // the id of a verb is read by the const of the code id without the suffix e.g. IS_ID by IS
            $full_name = verbs::class . '::' . preg_replace('/_ID$/', '', $const_name);
            if (defined($full_name)) {
                // a list of verbs.php holds code ids or [code id, direction] pairs
                $const_values = (array)constant($full_name);
                array_walk_recursive($const_values, function ($val) use (&$read_values) {
                    $read_values[] = $val;
                });
            }
        }
        $result = [];
        foreach ($vrb_lst as $vrb) {
            $code_id = $vrb[json_fields::CODE_ID] ?? '';
            $is_read = in_array($code_id, $read_values, true);
            if (!$is_read and !in_array($vrb[json_fields::NAME] ?? '', $read_values, true)) {
                $result[] = $code_id;
            }
        }
        return $result;
    }

    /**
     * @return array the names of the verbs.php consts that the main code names e.g. "IS" for verbs::IS, without
     *               verbs.php itself, whose lists count only if the code reads them, and without the dummy verb list
     *               of the unit tests, which names every verb
     */
    private function verb_read_consts(): array
    {
        $dummy = new ReflectionMethod(verb_list::class, 'load_dummy');
        $vrb_file = realpath(paths::SHARED_TYPES . 'verbs.php');
        $result = [];
        foreach ($this->php_file_list(paths::PHP_LIB) as $code_file) {
            $lines = file($code_file);
            if (realpath($code_file) == realpath($dummy->getFileName())) {
                $dummy_len = $dummy->getEndLine() - $dummy->getStartLine() + 1;
                array_splice($lines, $dummy->getStartLine() - 1, $dummy_len);
            }
            // verbs_shared is the name of the shared verbs in the web, which has its own verbs class
            if (realpath($code_file) != $vrb_file) {
                preg_match_all('/\bverbs(?:_shared)?::([A-Z][A-Z0-9_]*)/', implode('', $lines), $matches);
                $result = array_merge($result, $matches[1]);
            }
        }
        return array_values(array_unique($result));
    }

    /**
     * verify that every verb used by an import json is defined in verbs.json or proposed by the file
     * itself: the import resolves a verb by an exact name match and creates the verb when the name is
     * unknown (see triple::import_mapper), so a typo silently grows the shared verb vocabulary
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function json_verb_defined_tests(test_cleanup $t): void
    {
        // the hit detection is shared with test/json_validation.php, see the measured value check
        $chk = new json_validation();
        $names = [];
        foreach ($chk->json_file_list(files::MESSAGE_PATH) as $path) {
            $json_array = json_decode(file_get_contents($path), true);
            if (is_array($json_array)) {
                // only the keys, see the measured value check
                foreach (array_keys($chk->verb_undefined_hits($json_array)) as $hit) {
                    $names[] = basename($path) . ': ' . $hit;
                }
            }
        }
        sort($names);

        $test_name = 'every verb used by an import json is defined in verbs.json';
        $t->assert($test_name, implode(', ', $names), '');
    }

    /**
     * verify that an import list of test/test.php or test/test_full_load.php names every json file,
     * or that at least one test reads it by its const: a seed file that no list names is never
     * imported, so its words, values and views silently do not exist, which shows up much later as
     * a missing phrase of another file, and a test import that no test reads is dead weight that
     * still needs to be maintained with every format change
     *
     * both scanned folders are checked (json_validation::SCAN_PATHS), the main data of
     * src/main/resources/messages and the test imports of src/test/resources/import, so the
     * assertion names the same files as the report of test/json_validation.php; the files of the
     * inconsistency tests and the wikidata cache are no import json and are skipped by the scan
     *
     * to fix a reported file add it to the matching import list, use it in a test or delete it
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function json_file_loaded_tests(test_cleanup $t): void
    {
        // the reason detection is shared with test/json_validation.php, see the measured value check
        $chk = new json_validation();
        $names = [];
        foreach (json_validation::SCAN_PATHS as $sec => $path) {
            foreach ($chk->json_file_list($path) as $file_path) {
                $reason = $chk->not_loaded_reason($file_path);
                if ($reason != '') {
                    // the folder is named too, because the two folders can hold the same file name
                    $names[] = $sec . ': ' . basename($file_path) . ' - ' . $reason;
                }
            }
        }
        sort($names);

        $test_name = 'every import json is in an import list or read by a test';
        $t->assert($test_name, implode(', ', $names), '', $t::TIMEOUT_LIMIT_LONG);
    }

    /**
     * verify that a triple of an import json links only to triples defined before it in the file,
     * because the database setup saves the triples in the order of the file and stops the import
     * of the complete file with 'Cannot find word or triple', which the import check without a
     * database does not report
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function json_triple_order_tests(test_cleanup $t): void
    {
        $chk = new json_validation();
        $names = [];
        foreach (json_validation::SCAN_PATHS as $sec => $path) {
            foreach ($chk->json_file_list($path) as $file_path) {
                $json = json_decode(file_get_contents($file_path), true);
                $triples = is_array($json) ? ($json[json_fields::TRIPLES] ?? []) : [];
                foreach ($this->triple_forward_references($triples) as $name) {
                    $names[] = $sec . ': ' . basename($file_path) . ' - ' . $name;
                }
            }
        }
        sort($names);

        $test_name = 'every triple of an import json links only to triples defined before it';
        $t->assert($test_name, implode(', ', $names), '', $t::TIMEOUT_LIMIT_LONG);
        $test_name = 'a triple defined before its use is no forward reference';
        $defined_first = [
            [json_fields::NAME => 'a', json_fields::EX_FROM => 'x', json_fields::EX_TO => 'y'],
            [json_fields::NAME => 'b', json_fields::EX_FROM => 'a', json_fields::EX_TO => 'y'],
        ];
        $t->assert($test_name, $this->triple_forward_references($defined_first), []);
        // negative: both link ends are checked, e.g. the to of the first triple that fails above
        $test_name = '... but a triple defined after its use is one';
        $t->assert($test_name, $this->triple_forward_references(array_reverse($defined_first)), ['a']);
        $defined_after_to = [
            [json_fields::NAME => 'b', json_fields::EX_FROM => 'y', json_fields::EX_TO => 'a'],
            [json_fields::NAME => 'a', json_fields::EX_FROM => 'x', json_fields::EX_TO => 'y'],
        ];
        $t->assert($test_name, $this->triple_forward_references($defined_after_to), ['a']);
    }

    /**
     * @param array $triples the triples section of an import json
     * @return array the names of the triples that an earlier triple of the list links to
     */
    private function triple_forward_references(array $triples): array
    {
        $first = [];
        foreach ($triples as $pos => $trp) {
            $name = $trp[json_fields::NAME] ?? '';
            if ($name != '' and !array_key_exists($name, $first)) {
                $first[$name] = $pos;
            }
        }
        $result = [];
        foreach ($triples as $pos => $trp) {
            foreach ([json_fields::EX_FROM, json_fields::EX_TO] as $end) {
                $name = $trp[$end] ?? '';
                if (($first[$name] ?? $pos) > $pos) {
                    $result[] = $name;
                }
            }
        }
        return array_values(array_unique($result));
    }

    /**
     * verify that the field check of json_validation covers every top level section of the import:
     * the check reads the allowed fields out of the php source of the mapper of the section, so it
     * needs to know the mapper class of each section, and a section that the import has added
     * without an entry here would be checked against no field at all
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function json_section_covered_tests(test_cleanup $t): void
    {
        // the difference detection is shared with test/json_validation.php, which lists it as a
        // finding, while this rule check lets the test run fail as soon as the two drift apart
        $chk = new json_validation();
        $names = $chk->section_check_list();
        sort($names);

        $test_name = 'every import section has a mapper class in ' . json_validation::class;
        $t->assert($test_name, implode(', ', $names), '');

        // the json of a user is refused if a field is not in this list, only the direct import reads "refs"
        $test_name = 'a user may send every field that the import reads';
        $read_lst = array_merge(json_validation::TOP_LEVEL_FIELDS, array_keys(json_validation::SECTION_MAPPER));
        $t->assert($test_name, array_values(array_diff($read_lst, import::FIELDS)), [json_fields::REFS]);
        $test_name = '... and no other field';
        $t->assert($test_name, array_values(array_diff(import::FIELDS, $read_lst)), []);
    }

    /**
     * verify that every component used by a view of a view import json is defined in the components
     * block of the same file, because the import resolves a component of a view by its name within
     * the file: a view that uses a component defined only in another file stops the import of the
     * complete file with 'component with name ... missing', so e.g. base_views.json repeats the
     * definition of the system components that its views use (see docs/llm/json_views.md)
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function json_view_component_defined_tests(test_cleanup $t): void
    {
        $names = [];
        foreach ([files::SYSTEM_VIEWS, files::BASE_VIEWS] as $path) {
            $json_array = json_decode(file_get_contents($path), true);
            if (is_array($json_array)) {
                $defined = [];
                foreach ($json_array[json_fields::COMPONENTS] ?? [] as $cmp) {
                    $defined[] = $cmp[json_fields::NAME] ?? '';
                }
                foreach ($json_array[json_fields::VIEWS] ?? [] as $msk) {
                    foreach ($msk[json_fields::COMPONENTS] ?? [] as $cmp) {
                        $name = $cmp[json_fields::NAME] ?? '';
                        if ($name != '' and !in_array($name, $defined, true)) {
                            $names[] = basename($path) . ': ' . $name
                                . ' used by ' . ($msk[json_fields::CODE_ID] ?? '');
                        }
                    }
                }
            }
        }
        sort($names);

        $test_name = 'every component used by a view is defined in the same import json';
        $t->assert($test_name, implode(', ', $names), '');
    }

    /**
     * @return array the decoded src/main/resources/verbs.json
     */
    private function verbs_json(): array
    {
        return json_decode(file_get_contents(files::VERBS), true) ?? [];
    }

    /**
     * recursively walk a parsed yaml subtree and collect every string key into $keys (keyed by
     * the key value so the caller gets unique keys for free); meta keys are skipped
     *
     * @param array $data the parsed yaml subtree
     * @param array $keys (in/out) accumulator keyed by yaml key for uniqueness
     * @param array $meta_keys keys to skip because they are structural, not domain words
     * @param bool $is_data true if the keys of this subtree are names of the data e.g. the url names of the pinned views (triples::CONFIG_DATA_KEYS)
     * @return void
     */
    private function collect_yaml_keys(array $data, array &$keys, array $meta_keys, bool $is_data = false): void
    {
        foreach ($data as $key => $value) {
            if (is_string($key) and !$is_data and !in_array($key, $meta_keys, true)) {
                $keys[$key] = true;
            }
            if (is_array($value)) {
                $this->collect_yaml_keys($value, $keys, $meta_keys, in_array($key, triples::CONFIG_DATA_KEYS, true));
            }
        }
    }

    function php_class_tree(): string
    {
        $test_name = 'c';
        $class_lst = [];
        $class_lst = array_merge($class_lst, $this->php_classes(paths::MODEL, paths::MODEL_SECTION));
        $class_lst = array_merge($class_lst, $this->php_classes(paths::SHARED, paths::SHARED_SECTION));
        $class_lst = array_merge($class_lst, $this->php_classes(paths::WEB, paths::WEB_SECTION));
        $class_tree = $this->classTree($class_lst);
        $class_parents = $this->classTreeParents($class_lst);
        return $this->php_class_list_to_md($class_tree);
    }

    /**
     * check that objects are created with the suggested var name of their class
     * and keep docs/code_object_name_exceptions.md up to date with the deviations
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function php_class_name_check(test_cleanup $t): void
    {
        // scanning the whole source for the name exceptions takes clearly longer than a normal
        // unit function, so a generous timeout is used to avoid a false timeout
        $test_name = 'check that the object name exceptions doc is updated';
        $md_txt = $this->php_class_name_exceptions();
        $t->assert_file($test_name, $md_txt, test_files::DOCS_NAME_EXCEPTIONS, '', '', $t::TIMEOUT_LIMIT_LONG);
    }

    /**
     * build the markdown report of object creations that do not use the suggested var name
     * the first section lists classes that have a suggested var name but are created with
     * another name (e.g. 'word: $wrd_ge, $wrd_zh'); the second section lists the classes
     * without a suggested var name and the names used to create them; both sorted by class
     * and var name
     *
     * @return string the markdown content for docs/code_object_name_exceptions.md
     */
    private function php_class_name_exceptions(): string
    {
        $glb_lst = [];
        $glb_area_lst = [];
        $glb_add_lst = [];
        $this->php_global_vars(paths::PHP_LIB, $glb_lst, $glb_area_lst, $glb_add_lst);
        $this->php_global_vars(TEST_PHP_PATH, $glb_lst, $glb_area_lst, $glb_add_lst);
        $this->php_global_vars(paths::API, $glb_lst, $glb_area_lst, $glb_add_lst);
        $this->php_global_vars(html_paths::HTTP, $glb_lst, $glb_area_lst, $glb_add_lst);
        ksort($glb_lst, SORT_STRING);

        $suggested = $this->php_suggested_var_names(paths::PHP_LIB);
        $usage = [];
        $this->php_collect_new_usage(paths::PHP_LIB, $usage);
        $this->php_collect_new_usage(TEST_PHP_PATH, $usage);
        ksort($usage, SORT_STRING);

        $exceptions = [];
        $no_suggestion = [];
        foreach ($usage as $class => $vars) {
            sort($vars, SORT_STRING);
            if (array_key_exists($class, $suggested)) {
                $deviations = [];
                foreach ($vars as $var) {
                    if ($var != $suggested[$class]) {
                        $deviations[] = '$' . $var;
                    }
                }
                if ($deviations != []) {
                    $exceptions[] = $class . ': ' . implode(', ', $deviations);
                }
            } else {
                $names = [];
                foreach ($vars as $var) {
                    $names[] = '$' . $var;
                }
                $no_suggestion[] = $class . ': ' . implode(', ', $names);
            }
        }

        $lines = [];
        $lines[] = '# Object name exceptions';
        $lines[] = '';
        $lines[] = 'generated by coding_rule_tests::php_class_name_check - do not edit manually';
        $lines[] = '';
        $lines[] = '## global vars';
        foreach ([self::AREA_BACKEND, self::AREA_FRONTEND, self::AREA_BOTH] as $area) {
            $area_lines = [];
            foreach ($glb_lst as $var => $des_lst) {
                if ($this->php_global_var_area_group($glb_area_lst[$var]) == $area) {
                    $des_txt = $des_lst == [] ? 'description missing' : implode(' or ', $des_lst);
                    // for a var that is not clearly frontend or backend show the classes
                    // resp. scripts of the shared code that also declare it
                    $add_lst = $glb_add_lst[$var] ?? [];
                    if ($area == self::AREA_BOTH and $add_lst != []) {
                        sort($add_lst, SORT_STRING);
                        $des_txt .= ' (additional in ' . implode(', ', $add_lst) . ')';
                    }
                    $area_lines[] = '$' . $var . ': ' . $des_txt;
                }
            }
            if ($area_lines != []) {
                $lines[] = '';
                $lines[] = '### ' . $area;
                $lines[] = '';
                $lines = array_merge($lines, $area_lines);
            }
        }
        $lines[] = '';
        $lines[] = '';
        $lines[] = '## Classes with a suggested var name created with a different name';
        $lines[] = '';
        $lines = array_merge($lines, $exceptions);
        $lines[] = '';
        $lines[] = '## Classes without a suggested var name';
        $lines[] = '';
        $lines = array_merge($lines, $no_suggestion);
        return implode("\n", $lines) . "\n";
    }

    /**
     * collect all global vars declared in the code with the description from the comment behind
     * the declaration e.g. 'global $sys; // the preloaded types'; a var declared with different
     * descriptions collects all distinct descriptions; additionally the app areas that declare
     * the var are collected to show if a var is only used by the backend or the frontend
     *
     * @param string $root the directory to scan recursively for php files
     * @param array $glb_lst (in/out) map of the var name to the list of distinct descriptions
     * @param array $glb_area_lst (in/out) map of the var name to the list of app areas using it
     * @param array $glb_add_lst (in/out) map of the var name to the declaring classes resp.
     *                           scripts that are not clearly frontend or backend
     * @return void
     */
    private function php_global_vars(
        string $root,
        array  &$glb_lst,
        array  &$glb_area_lst,
        array  &$glb_add_lst
    ): void
    {
        $lib = new library();
        foreach ($this->php_file_list($root) as $file) {
            $area = $this->php_global_var_area(str_replace('//', '/', $file));
            $file_lines = explode("\n", file_get_contents($file));
            // the class name resp. the script name of a shared code file that declares the var
            $src = '';
            if ($area == self::AREA_BOTH) {
                $src = $lib->php_class_from_code($file_lines);
                if ($src == '') {
                    $src = basename($file);
                }
            }
            foreach ($file_lines as $line) {
                $found = [];
                if (preg_match('/^\s*global\s+([^;\/]+);\s*(?:\/\/\s*(.*))?$/', rtrim($line), $found)) {
                    $des = trim($found[2] ?? '');
                    $vars = array_map('trim', explode(',', $found[1]));
                    // a description behind a line that declares several vars would be ambiguous,
                    // so it is only collected if the line declares a single var
                    if (count($vars) > 1) {
                        $des = '';
                    }
                    foreach ($vars as $var_txt) {
                        if (str_starts_with($var_txt, '$')) {
                            $var = substr($var_txt, 1);
                            if (!array_key_exists($var, $glb_lst)) {
                                $glb_lst[$var] = [];
                                $glb_area_lst[$var] = [];
                            }
                            if ($des != '' and !in_array($des, $glb_lst[$var])) {
                                $glb_lst[$var][] = $des;
                            }
                            if ($area != '' and !in_array($area, $glb_area_lst[$var])) {
                                $glb_area_lst[$var][] = $area;
                            }
                            if ($src != '' and !in_array($src, $glb_add_lst[$var] ?? [])) {
                                $glb_add_lst[$var][] = $src;
                            }
                        }
                    }
                }
            }
        }
    }

    /**
     * @param array $area_lst the list of app areas that declare a global var
     * @return string backend or frontend if only that area declares the var, else both
     */
    private function php_global_var_area_group(array $area_lst): string
    {
        $result = self::AREA_BOTH;
        if ($area_lst == [self::AREA_BACKEND]) {
            $result = self::AREA_BACKEND;
        } elseif ($area_lst == [self::AREA_FRONTEND]) {
            $result = self::AREA_FRONTEND;
        }
        return $result;
    }

    /**
     * @param string $path the path of the php file with the global var declaration
     * @return string the app area of the file: backend (model and api), frontend (web and http)
     *                or both for the code shared by the areas e.g. init.php; empty for the test
     *                code, because the tests simulate both areas and would turn every var to both
     */
    private function php_global_var_area(string $path): string
    {
        $result = self::AREA_BOTH;
        if (str_starts_with($path, paths::MODEL)
            or str_starts_with($path, paths::API)
            or str_starts_with($path, paths::API_OBJECT)) {
            $result = self::AREA_BACKEND;
        } elseif (str_starts_with($path, html_paths::WEB)
            or str_starts_with($path, html_paths::HTTP)) {
            $result = self::AREA_FRONTEND;
        } elseif (str_starts_with($path, TEST_PHP_PATH)) {
            $result = '';
        }
        return $result;
    }

    /**
     * collect the suggested var name of every class that declares one in its file docblock
     * the suggestion line has the fixed format '$abbr is the suggested var name'
     *
     * @param string $root the directory to scan recursively for php class files
     * @return array map of class short name to its suggested var name (without the leading '$')
     */
    private function php_suggested_var_names(string $root): array
    {
        $suggested = [];
        foreach ($this->php_file_list($root) as $file) {
            $lines = explode("\n", file_get_contents($file));
            $class = '';
            $var = '';
            foreach ($lines as $line) {
                $line = trim($line);
                if ($class == '' and str_starts_with($line, 'class ')) {
                    $class = preg_split('/\s+/', $line)[1];
                }
                $found = [];
                if ($var == '' and preg_match('/^\$([A-Za-z_]\w*)\s+is the suggested var name/', $line, $found)) {
                    $var = $found[1];
                }
            }
            if ($class != '' and $var != '') {
                $suggested[$class] = $var;
            }
        }
        return $suggested;
    }

    /**
     * collect every '$var = new <class>' object creation under the given directory
     * a class imported with an alias (use ... as x) is resolved back to its real class name
     *
     * @param string $root the directory to scan recursively for php files
     * @param array $usage (in/out) map of class short name to the list of var names used
     * @return void
     */
    private function php_collect_new_usage(string $root, array &$usage): void
    {
        foreach ($this->php_file_list($root) as $file) {
            $code = file_get_contents($file);
            // per-file alias map e.g. 'use Zukunft\...\word as word_ui;' -> word_ui => word
            $aliases = [];
            $alias = [];
            foreach (explode("\n", $code) as $line) {
                if (preg_match('/^use\s+(.+?)\s+as\s+(\w+)\s*;/', trim($line), $alias)) {
                    $full = $alias[1];
                    $aliases[$alias[2]] = str_contains($full, '\\')
                        ? substr($full, strrpos($full, '\\') + 1)
                        : $full;
                }
            }
            // collect every '$var = new <class>(...)' creation; a chained call like
            // '$url_arr = new test_values($t)->value_new_url()' assigns the result of the call, not the object,
            // so the balanced constructor arguments must not be followed by '->'
            $hits = [];
            preg_match_all('/\$(\w+)\s*=\s*new\s+(\w+)\s*(\((?:[^()]++|(?-1))*\))(?!\s*->)/', $code, $hits, PREG_SET_ORDER);
            foreach ($hits as $hit) {
                $var = $hit[1];
                $token = $hit[2];
                // "class" is an anonymous class e.g. a database stub, which has no name to suggest a var name for
                if (in_array($token, ['self', 'static', 'parent', 'class'])) {
                    continue;
                }
                $class = array_key_exists($token, $aliases) ? $aliases[$token] : $token;
                if (!array_key_exists($class, $usage)) {
                    $usage[$class] = [];
                }
                if (!in_array($var, $usage[$class])) {
                    $usage[$class][] = $var;
                }
            }
        }
    }

    /**
     * list all php files found recursively under a directory
     * @param string $root the directory to scan
     * @return array flat list of php file paths
     */
    private function php_file_list(string $root): array
    {
        $lib = new library();
        $files = $lib->array_to_path($lib->dir_to_array($root), $root);
        $result = [];
        foreach ($files as $file) {
            if (str_ends_with($file, '.php')) {
                $result[] = $file;
            }
        }
        return $result;
    }

    /**
     * check that every stub of a function that a child class must overwrite logs an error and not only a warning,
     * because a missing overwrite is a program error that the admin has to see
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function stub_error_log_tests(test_cleanup $t): void
    {
        $stub_txt = "        \$msg = 'name " . self::STUB_MARK . " ' . \$this::class;";
        $test_name = 'a stub that logs an error is fine';
        $err_stub = ['    function name(): string', '    {', $stub_txt, '        log_err($msg);', '        return $msg;', '    }'];
        $t->assert($test_name, $this->stubs_without_error_log($err_stub), []);
        // negative: a stub that only logs a warning is reported with its line
        $test_name = '... but not a stub that only logs a warning';
        $wrn_stub = ['    function name(): string', '    {', $stub_txt, '        log_warning($msg);', '        return $msg;', '    }'];
        $t->assert($test_name, $this->stubs_without_error_log($wrn_stub), [3]);

        $missing = [];
        $files_checked = 0;
        foreach ($this->php_file_list(paths::PHP_LIB) as $code_file) {
            $files_checked++;
            foreach ($this->stubs_without_error_log(file($code_file)) as $line_nbr) {
                $missing[] = $code_file . ':' . $line_nbr;
            }
        }
        // a scanner that reads no file would else pass silently
        $test_name = 'stubs checked in ' . $files_checked . ' files';
        $t->assert_greater($test_name, 0, $files_checked);
        $test_name = 'every stub of a function that a child class must overwrite logs an error';
        $t->assert($test_name, $missing, []);
    }

    /**
     * @param array $lines the lines of a code file
     * @return array the line numbers of the stub texts whose function does not log an error
     */
    private function stubs_without_error_log(array $lines): array
    {
        $result = [];
        foreach ($lines as $pos => $line) {
            if ($this->is_stub_text($line) and !$this->logs_error_until_function_end($lines, $pos)) {
                $result[] = $pos + 1;
            }
        }
        return $result;
    }

    /**
     * @param string $line one line of a code file
     * @return bool true if the line builds the text of a stub, but not a comment or a message enum case
     */
    private function is_stub_text(string $line): bool
    {
        $code = ltrim($line);
        $is_code = (!str_starts_with($code, '*') and !str_starts_with($code, '//') and !str_starts_with($code, '.'));
        return ($is_code and str_contains($code, self::STUB_MARK));
    }

    /**
     * @param array $lines the lines of a code file
     * @param int $pos the index of the line from which the function is read until its end
     * @return bool true if the function logs an error from the given line until its end
     */
    private function logs_error_until_function_end(array $lines, int $pos): bool
    {
        $result = false;
        $is_end = false;
        for ($i = $pos; $i < count($lines) and !$is_end; $i++) {
            if (str_contains($lines[$i], 'log_err') or str_contains($lines[$i], 'add_err')) {
                $result = true;
            }
            $is_end = (rtrim($lines[$i]) == '    }');
        }
        return $result;
    }

    /**
     * check that every mapper that creates an object by the class of another object e.g. the frontend object of a
     * backend object logs an error for a class that it does not know, and does not only return false
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function class_mapper_error_log_tests(test_cleanup $t): void
    {
        $head = '        $result = match ($dbo::class) {';
        $arm = '            word::class => new word_ui(),';
        $test_name = 'a class mapper that logs an unknown class is fine';
        $log_mapper = [$head, $arm, '            default => false,', '        };', '        if (!$result) {', "            log_err('ui object missing');", '        }', '    }'];
        $t->assert($test_name, $this->class_mappers_without_error_log($log_mapper), []);
        // negative: a class mapper that only returns false for an unknown class is reported with its line
        $test_name = '... but not a class mapper that only returns false';
        $mute_mapper = [$head, $arm, '            default => false,', '        };', '        return $result;', '    }'];
        $t->assert($test_name, $this->class_mappers_without_error_log($mute_mapper), [1]);

        $missing = [];
        $files_checked = 0;
        foreach ([paths::PHP_LIB, TEST_PHP_PATH] as $root) {
            foreach ($this->php_file_list($root) as $code_file) {
                $files_checked++;
                foreach ($this->class_mappers_without_error_log(file($code_file)) as $line_nbr) {
                    $missing[] = $code_file . ':' . $line_nbr;
                }
            }
        }
        // a scanner that reads no file would else pass silently
        $test_name = 'class mappers checked in ' . $files_checked . ' files';
        $t->assert_greater($test_name, 0, $files_checked);
        $test_name = 'every mapper that creates an object by a class logs an unknown class';
        $t->assert($test_name, $missing, []);
    }

    /**
     * a match by a class whose arms return a default value e.g. a default view id is no mapper and is not reported
     * @param array $lines the lines of a code file
     * @return array the line numbers of the class matches that create objects, but do not log an unknown class
     */
    private function class_mappers_without_error_log(array $lines): array
    {
        $result = [];
        foreach ($lines as $pos => $line) {
            if ($this->is_class_mapper($lines, $pos) and !$this->logs_error_until_function_end($lines, $pos)) {
                $result[] = $pos + 1;
            }
        }
        return $result;
    }

    /**
     * @param array $lines the lines of a code file
     * @param int $pos the index of the line that may start a match by a class
     * @return bool true if the line starts a match by a class whose next line creates an object,
     *              but not a text with such a match e.g. the test lines of class_mapper_error_log_tests
     */
    private function is_class_mapper(array $lines, int $pos): bool
    {
        $code = ltrim($lines[$pos]);
        $is_class_match = (str_contains($code, 'match (') and str_contains($code, '::class)'));
        $is_class_match = ($is_class_match and !str_contains($code, "'"));
        $next_line = $lines[$pos + 1] ?? '';
        return ($is_class_match and str_contains($next_line, '=> new '));
    }

    /**
     * check that no http entry point creates the bare shared message, because the frontend shows only the messages
     * of its own message class and the backend entry points use the backend message
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function http_no_bare_message_tests(test_cleanup $t): void
    {
        $test_name = 'an entry point with the frontend message is fine';
        $ui_lines = ['$msg_ui = new user_message_ui(); // frontend entry point'];
        $t->assert($test_name, $this->bare_message_lines($ui_lines), []);
        // negative: the bare shared message is reported with its line
        $test_name = '... but not an entry point with the bare shared message';
        $bare_lines = ['$app = new frontend();', '$msg = ' . self::BARE_MESSAGE_MARK . ');'];
        $t->assert($test_name, $this->bare_message_lines($bare_lines), [2]);

        $found = [];
        $files_checked = 0;
        foreach ($this->php_file_list(html_paths::HTTP) as $code_file) {
            $files_checked++;
            foreach ($this->bare_message_lines(file($code_file)) as $line_nbr) {
                $found[] = $code_file . ':' . $line_nbr;
            }
        }
        // a scanner that reads no file would else pass silently
        $test_name = 'http entry points checked in ' . $files_checked . ' files';
        $t->assert_greater($test_name, 0, $files_checked);
        $test_name = 'no http entry point creates the bare shared message';
        $t->assert($test_name, $found, []);
    }

    /**
     * check that the production code selects a view or a verb by its code id and never by its pinned database id, because
     * a pod whose data has changed before an upgrade gives the same row another id (see docs/llm/constants.md)
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function php_no_pinned_id_tests(test_cleanup $t): void
    {
        $test_name = 'a view selected by its code id or by a list of code ids is fine';
        $code_lines = ['in_array($msk, views::ADD_MASKS_CODE_IDS, true)', '$html->view_url(views::LOGIN)', 'verbs::IS'];
        $t->assert($test_name, $this->pinned_id_lines($code_lines), []);
        // negative: a pinned id and a list of them are reported with the line
        $test_name = '... but not a pinned id of a view or a verb';
        $id_lines = ['<?php', '$id = views::WORD_EDIT_ID;', 'views_shared::ADD_MASKS_IDS', '', '$id = verbs::IS_ID;'];
        $t->assert($test_name, $this->pinned_id_lines($id_lines), [2, 3, 5]);

        $const_files = [realpath(paths::SHARED_CONST . 'views.php'), realpath(paths::SHARED_TYPES . 'verbs.php')];
        $found = [];
        $files_checked = 0;
        foreach ([paths::PHP_LIB, paths::API, html_paths::HTTP, ROOT_PATH . 'bin' . DIRECTORY_SEPARATOR] as $root) {
            foreach ($this->php_file_list($root) as $code_file) {
                if (!in_array(realpath($code_file), $const_files, true)) {
                    $files_checked++;
                    foreach ($this->pinned_id_lines($this->lines_without_pinned_methods($code_file)) as $line_nbr) {
                        $found[] = $code_file . ':' . $line_nbr;
                    }
                }
            }
        }
        // a scanner that reads no file would else pass silently
        $test_name = 'production code checked for pinned ids in ' . $files_checked . ' files';
        $t->assert_greater($test_name, 0, $files_checked);
        $test_name = 'no production code uses the pinned id of a view or a verb';
        $t->assert($test_name, $found, []);
    }

    /**
     * @param array $lines the lines of a code file
     * @return array the line numbers that use a pinned id of a view or a verb
     */
    private function pinned_id_lines(array $lines): array
    {
        $result = [];
        foreach ($lines as $pos => $line) {
            if (preg_match(self::PINNED_ID_PATTERN, $line) === 1) {
                $result[] = $pos + 1;
            }
        }
        return $result;
    }

    /**
     * @param string $code_file the path of a code file
     * @return array the lines of the file with empty lines for the functions of PINNED_ID_METHODS, which keeps the line
     *               numbers of the other lines
     */
    private function lines_without_pinned_methods(string $code_file): array
    {
        $result = file($code_file);
        foreach (self::PINNED_ID_METHODS as [$class, $name]) {
            $method = new ReflectionMethod($class, $name);
            if (realpath($method->getFileName()) == realpath($code_file)) {
                $len = $method->getEndLine() - $method->getStartLine() + 1;
                array_splice($result, $method->getStartLine() - 1, $len, array_fill(0, $len, ''));
            }
        }
        return $result;
    }

    /**
     * @param array $lines the lines of a code file
     * @return array the line numbers that create the bare shared message
     */
    private function bare_message_lines(array $lines): array
    {
        $result = [];
        foreach ($lines as $pos => $line) {
            if (str_contains($line, self::BARE_MESSAGE_MARK)) {
                $result[] = $pos + 1;
            }
        }
        return $result;
    }

    /**
     * check that every date of an api or export json field is formatted by DateTimeInterface::ATOM or a named const
     * and not by a literal, because a literal e.g. 'Y-m-d H:i:s' drops the time zone
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function json_date_format_tests(test_cleanup $t): void
    {
        $test_name = 'a json date with the atom format is fine';
        $atom_lines = ['$vars[json_fields::TIME] = $this->time?->format(DateTimeInterface::ATOM);'];
        $t->assert($test_name, $this->json_date_literal_lines($atom_lines), []);
        // negative: a literal format is reported with its line
        $test_name = '... but not a json date with a literal format';
        $literal_lines = ['$vars = [];', '$vars[json_fields::TIME] = $this->time->format(\'Y-m-d H:i:s\');'];
        $t->assert($test_name, $this->json_date_literal_lines($literal_lines), [2]);

        $found = [];
        $files_checked = 0;
        foreach ($this->php_file_list(paths::PHP_LIB) as $code_file) {
            $files_checked++;
            foreach ($this->json_date_literal_lines(file($code_file)) as $line_nbr) {
                $found[] = $code_file . ':' . $line_nbr;
            }
        }
        // a scanner that reads no file would else pass silently
        $test_name = 'json dates checked in ' . $files_checked . ' files';
        $t->assert_greater($test_name, 0, $files_checked);
        $test_name = 'no json date is formatted by a literal';
        $t->assert($test_name, $found, []);
    }

    /**
     * @param array $lines the lines of a code file
     * @return array the line numbers that format the date of a json field by a literal
     */
    private function json_date_literal_lines(array $lines): array
    {
        $result = [];
        foreach ($lines as $pos => $line) {
            if (preg_match(self::JSON_DATE_LITERAL_PATTERN, $line) === 1) {
                $result[] = $pos + 1;
            }
        }
        return $result;
    }

    /**
     * check that the id, the name and the description consts of an enum or type class match the row of the code link
     * csv with the same name, from which the database and the type lists take them, because the consts are written
     * by hand e.g. user_statuum::READ_ONLY_ID was 3 for the row 2 of "read-only"
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function enum_csv_tests(test_cleanup $t): void
    {
        $csv_lines = ['user_status_id, user_status_name, code_id, description', "2, 'read-only', 'read-only', 'no write'"];
        $consts = ['READ_ONLY' => 'read-only', 'READ_ONLY_ID' => 2, 'READ_ONLY_NAME' => 'read-only', 'READ_ONLY_COM' => 'no write'];
        $test_name = 'the consts that match their csv row are fine';
        $diffs = $this->enum_csv_differences('user_statuum', $consts, $csv_lines);
        $t->assert($test_name, $diffs, []);
        // negative: the id of another row is reported with the class, the const and both ids
        $test_name = '... but an id of another row is reported';
        $id_consts = array_merge($consts, ['READ_ONLY_ID' => 3]);
        $diffs = $this->enum_csv_differences('user_statuum', $id_consts, $csv_lines);
        $t->assert($test_name, $diffs, ['user_statuum::READ_ONLY_ID is 3, but the csv row of "read-only" has the id 2']);
        $test_name = '... and another name';
        $name_consts = array_merge($consts, ['READ_ONLY_NAME' => 'read only']);
        $diffs = $this->enum_csv_differences('user_statuum', $name_consts, $csv_lines);
        $t->assert($test_name, $diffs, ['user_statuum::READ_ONLY_NAME is "read only", but the csv has "read-only"']);
        $test_name = '... and another description';
        $com_consts = array_merge($consts, ['READ_ONLY_COM' => 'no writing']);
        $diffs = $this->enum_csv_differences('user_statuum', $com_consts, $csv_lines);
        $t->assert($test_name, $diffs, ['user_statuum::READ_ONLY_COM is "no writing", but the csv has "no write"']);
        $test_name = '... and a code id without csv row';
        $code_consts = array_merge($consts, ['READ_ONLY' => 'read-write']);
        $diffs = $this->enum_csv_differences('user_statuum', $code_consts, $csv_lines);
        $t->assert($test_name, $diffs, ['user_statuum::READ_ONLY_ID is set, but the csv has no row with the code id "read-write"']);
        // a NULL of the csv is an empty description, so only a const with a text differs from it
        $test_name = 'an empty description const matches a NULL of the csv';
        $null_lines = [$csv_lines[0], "2, 'read-only', 'read-only', NULL"];
        $null_consts = array_merge($consts, ['READ_ONLY_COM' => '']);
        $diffs = $this->enum_csv_differences('user_statuum', $null_consts, $null_lines);
        $t->assert($test_name, $diffs, []);
        $test_name = '... but a description const with a text does not';
        $diffs = $this->enum_csv_differences('user_statuum', $consts, $null_lines);
        $t->assert($test_name, $diffs, ['user_statuum::READ_ONLY_COM is "no write", but the csv has ""']);
        // a X_NAME const with its own X_NAME_ID is the code id of another row e.g. component_types::PHRASE_NAME
        $test_name = 'a name const with its own id is not compared as the name';
        $code_name_consts = array_merge($consts, ['READ_ONLY_NAME' => 'read-only-name', 'READ_ONLY_NAME_ID' => 5]);
        $code_name_lines = array_merge($csv_lines, ["5, 'read-only-name', 'read-only-name', 'no write'"]);
        $diffs = $this->enum_csv_differences('user_statuum', $code_name_consts, $code_name_lines);
        $t->assert($test_name, $diffs, []);
        $test_name = '... but as the code id of its own row';
        $code_name_consts['READ_ONLY_NAME_ID'] = 6;
        $diffs = $this->enum_csv_differences('user_statuum', $code_name_consts, $code_name_lines);
        $t->assert($test_name, $diffs, ['user_statuum::READ_ONLY_NAME_ID is 6, but the csv row of "read-only-name" has the id 5']);

        $diffs = [];
        $files_checked = 0;
        foreach (glob(files_cfg::CODE_LINK_PATH . '*' . files_cfg::CSV) as $csv_file) {
            $name = basename($csv_file, files_cfg::CSV);
            $consts = $this->enum_consts_by_name($name);
            if ($consts !== null) {
                $files_checked++;
                $diffs = array_merge($diffs, $this->enum_csv_differences($name, $consts, file($csv_file)));
            }
        }
        // a scanner that reads no file would else pass silently
        $test_name = 'enum consts checked against ' . $files_checked . ' code link csv files';
        $t->assert_greater($test_name, 0, $files_checked);
        $test_name = 'the id, name and description consts of an enum match the row of its code link csv';
        $t->assert($test_name, $diffs, []);
    }

    /**
     * the setup writes each column of a code link csv with the change log (sql_db::db_fill_code_links),
     * so every column needs its row in change_fields.csv, else the setup of an empty database fails
     * (see docs/llm/architecture.md); the change log csv files themselves are written without log
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function change_field_csv_tests(test_cleanup $t): void
    {
        $csv_head = 'phrase_type_id, type_name, scaling_factor';
        $tbl_ids = ['phrase_types' => '26'];
        $test_name = 'the columns of a code link csv with their change fields are fine';
        $missing = $this->csv_columns_without_change_field('phrase_types', $csv_head, $tbl_ids, ['26' => ['type_name', 'scaling_factor']]);
        $t->assert($test_name, $missing, []);
        $test_name = '... but a column without change field is reported';
        $missing = $this->csv_columns_without_change_field('phrase_types', $csv_head, $tbl_ids, ['26' => ['type_name']]);
        $t->assert($test_name, $missing, ['phrase_types.scaling_factor has no row in change_fields.csv']);
        $test_name = '... and a csv without change table';
        $missing = $this->csv_columns_without_change_field('phrase_types', $csv_head, [], []);
        $t->assert($test_name, $missing, ['phrase_types has no row in change_tables.csv']);

        $db_con = new sql_db();
        $log_tables = array_map(fn($cls) => $db_con->get_table_name($cls), def::LOG_CODE_LINK_FILES);
        $tbl_ids = $this->csv_column_map($db_con->get_table_name(change_table::class), change_table::FLD_NAME, change_table::FLD_ID);
        $tbl_flds = $this->change_fields_by_table($db_con->get_table_name(change_field::class));
        $missing = [];
        $files_checked = 0;
        foreach (glob(files_cfg::CODE_LINK_PATH . '*' . files_cfg::CSV) as $csv_file) {
            $name = basename($csv_file, files_cfg::CSV);
            if (!in_array($name, $log_tables)) {
                $files_checked++;
                $csv_head = file($csv_file)[0] ?? '';
                $missing = array_merge($missing, $this->csv_columns_without_change_field($name, $csv_head, $tbl_ids, $tbl_flds));
            }
        }
        // a scanner that reads no file would else pass silently
        $test_name = 'change fields checked for ' . $files_checked . ' code link csv files';
        $t->assert_greater($test_name, 0, $files_checked);
        $test_name = 'every column of a code link csv has its row in change_fields.csv';
        $t->assert($test_name, $missing, []);
    }

    /**
     * @param string $tbl_name the name of the code link csv and its table e.g. phrase_types
     * @param string $csv_head the first line of the csv with the column names, of which the first is the row id
     * @param array $tbl_ids the change table id of each table name
     * @param array $tbl_flds the field names of each change table id
     * @return array the description of each column without change field
     */
    private function csv_columns_without_change_field(string $tbl_name, string $csv_head, array $tbl_ids, array $tbl_flds): array
    {
        $result = [];
        $lib = new library();
        $tbl_id = $tbl_ids[$tbl_name] ?? null;
        if ($tbl_id === null) {
            $result[] = $tbl_name . ' has no row in change_tables.csv';
        } else {
            // the row id is not written as a change field
            $cols = array_slice($lib->array_trim($lib->csv_line_to_array($csv_head)), 1);
            foreach ($cols as $col) {
                if (!in_array($col, $tbl_flds[$tbl_id] ?? [])) {
                    $result[] = $tbl_name . '.' . $col . ' has no row in change_fields.csv';
                }
            }
        }
        return $result;
    }

    /**
     * @param string $csv_name the name of the code link csv e.g. change_tables
     * @param string $key_col the column of the keys e.g. change_table_name
     * @param string $val_col the column of the values e.g. change_table_id
     * @return array the value of each key of the csv rows
     */
    private function csv_column_map(string $csv_name, string $key_col, string $val_col): array
    {
        $result = [];
        foreach ($this->csv_column_pairs($csv_name, $key_col, $val_col) as [$key, $val]) {
            $result[$key] = $val;
        }
        return $result;
    }

    /**
     * @param string $csv_name the name of the change fields csv
     * @return array the field names of each change table id
     */
    private function change_fields_by_table(string $csv_name): array
    {
        $result = [];
        foreach ($this->csv_column_pairs($csv_name, change_field::FLD_TABLE, change_field::FLD_NAME) as [$tbl_id, $fld_name]) {
            $result[$tbl_id][] = $fld_name;
        }
        return $result;
    }

    /**
     * @param string $csv_name the name of the code link csv e.g. change_fields
     * @param string $key_col the column of the first value of each pair e.g. table_id
     * @param string $val_col the column of the second value of each pair e.g. change_field_name
     * @return array the two trimmed values of each csv row
     */
    private function csv_column_pairs(string $csv_name, string $key_col, string $val_col): array
    {
        $result = [];
        $lib = new library();
        $lines = file(files_cfg::CODE_LINK_PATH . $csv_name . files_cfg::CSV);
        $cols = $lib->array_trim($lib->csv_line_to_array($lines[0]));
        $key_pos = array_search($key_col, $cols);
        $val_pos = array_search($val_col, $cols);
        foreach (array_slice($lines, 1) as $line) {
            if (trim($line) != '') {
                // trimmed per field and not with array_trim, which drops an empty field and would move the columns
                $fields = array_map('trim', $lib->csv_line_to_array($line));
                $result[] = [$fields[$key_pos] ?? '', $fields[$val_pos] ?? ''];
            }
        }
        return $result;
    }

    /**
     * @param string $name the name of the code link csv e.g. user_statuum
     * @return array|null the consts of the enum or type class with the same name or null if there is no such class
     */
    private function enum_consts_by_name(string $name): ?array
    {
        $result = null;
        $lib = new library();
        $folders = [
            paths::SHARED_ENUM => $lib->str_left_of_last(user_statuum::class, '\\'),
            paths::SHARED_TYPES => $lib->str_left_of_last(component_types::class, '\\'),
        ];
        foreach ($folders as $path => $name_space) {
            $class_file = $path . $name . self::PHP_EXT;
            if ($result === null and file_exists($class_file)) {
                // the class is found only by the name of the csv, so it cannot be included upfront
                include_once $class_file;
                $result = new ReflectionClass($name_space . '\\' . $name)->getConstants();
            }
        }
        return $result;
    }

    /**
     * @param string $cls_name the name of the class of the consts for the report e.g. user_statuum
     * @param array $consts the consts of the class with the name as key
     * @param array $csv_lines the lines of the code link csv with the column names as the first line
     * @return array the description of each const that differs from its csv row
     */
    private function enum_csv_differences(string $cls_name, array $consts, array $csv_lines): array
    {
        $result = [];
        $lib = new library();
        $cols = $lib->array_trim($lib->csv_line_to_array($csv_lines[0]));
        $code_col = array_search(json_fields::CODE_ID, $cols);
        // e.g. the change fields have no code id, so no const can name one of their rows
        if ($code_col !== false) {
            $rows = $this->csv_rows_by_code(array_slice($csv_lines, 1), $code_col);
            foreach ($consts as $key => $code) {
                if ($this->is_csv_code_const($consts, $key)) {
                    $row = $rows[$code] ?? null;
                    $result = array_merge($result, $this->enum_const_differences($cls_name, $consts, $key, $row, $cols));
                }
            }
        }
        return $result;
    }

    /**
     * @param array $lines the data lines of a code link csv
     * @param int $code_col the position of the code id column
     * @return array the trimmed fields of each row with the code id as key
     */
    private function csv_rows_by_code(array $lines, int $code_col): array
    {
        $result = [];
        $lib = new library();
        foreach ($lines as $line) {
            if (trim($line) != '') {
                // trimmed per field and not with array_trim, which drops an empty field and would move the columns
                $fields = array_map('trim', $lib->csv_line_to_array($line));
                $result[$fields[$code_col] ?? ''] = $fields;
            }
        }
        return $result;
    }

    /**
     * @param array $consts the consts of the class with the name as key
     * @param string $key the name of a const
     * @return bool true if the const is a code id that has an id const e.g. READ_ONLY with READ_ONLY_ID
     */
    private function is_csv_code_const(array $consts, string $key): bool
    {
        $has_id = is_int($consts[$key . self::CSV_ID_SUFFIX] ?? null);
        return ($has_id and is_string($consts[$key]));
    }

    /**
     * @param string $cls_name the name of the class for the report
     * @param array $consts the consts of the class with the name as key
     * @param string $key the name of the code id const e.g. READ_ONLY
     * @param array|null $row the csv row with the code id of the const or null if the csv has none
     * @param array $cols the column names of the csv
     * @return array the description of each const of this code id that differs from the csv row
     */
    private function enum_const_differences(string $cls_name, array $consts, string $key, ?array $row, array $cols): array
    {
        $result = [];
        $code = $consts[$key];
        $id_key = $key . self::CSV_ID_SUFFIX;
        if ($row === null) {
            $result[] = $cls_name . '::' . $id_key . ' is set, but the csv has no row with the code id "' . $code . '"';
        } else {
            // the first column of each code link csv is the row id
            $id = (int)$row[0];
            if ($consts[$id_key] != $id) {
                $result[] = $cls_name . '::' . $id_key . ' is ' . $consts[$id_key]
                    . ', but the csv row of "' . $code . '" has the id ' . $id;
            }
            // a const X_NAME with its own X_NAME_ID is the code id of another row and not the name of this one
            if (!array_key_exists($key . self::CSV_NAME_SUFFIX . self::CSV_ID_SUFFIX, $consts)) {
                $name_col = $this->csv_name_column($cols);
                $result = array_merge($result, $this->enum_text_difference($cls_name, $consts, $key . self::CSV_NAME_SUFFIX, $row, $name_col));
            }
            $desc_col = array_search(fields::FLD_DESCRIPTION, $cols);
            $result = array_merge($result, $this->enum_text_difference($cls_name, $consts, $key . self::CSV_COM_SUFFIX, $row, $desc_col));
        }
        return $result;
    }

    /**
     * @param array $cols the column names of a code link csv
     * @return int|false the position of the name column e.g. user_status_name or type_name, or false if there is none
     */
    private function csv_name_column(array $cols): int|false
    {
        $result = false;
        foreach ($cols as $pos => $col) {
            if ($result === false and str_ends_with($col, self::CSV_NAME_COLUMN_SUFFIX)) {
                $result = $pos;
            }
        }
        return $result;
    }

    /**
     * @param string $cls_name the name of the class for the report
     * @param array $consts the consts of the class with the name as key
     * @param string $txt_key the name of the text const e.g. READ_ONLY_NAME
     * @param array $row the csv row of the code id
     * @param int|false $col the position of the text column or false if the csv has none
     * @return array the description of the difference or an empty array if the text matches or is not set
     */
    private function enum_text_difference(string $cls_name, array $consts, string $txt_key, array $row, int|false $col): array
    {
        $result = [];
        if ($col !== false and array_key_exists($txt_key, $consts)) {
            $csv_txt = $row[$col] ?? '';
            if ($csv_txt == self::CSV_NULL) {
                $csv_txt = '';
            }
            if ($consts[$txt_key] != $csv_txt) {
                $result[] = $cls_name . '::' . $txt_key . ' is "' . $consts[$txt_key] . '", but the csv has "' . $csv_txt . '"';
            }
        }
        return $result;
    }

    function php_function_tree(): string
    {
        $fnc_lst = [];
        // TODO Prio 2 the target class sections are
        $main_classes = array_merge(def::MAIN_CLASSES, def::MAIN_SUB_CLASSES);
        $fnc_lst = array_merge($fnc_lst, $this->php_functions(paths::MODEL, 'main backend', $main_classes));
        $fnc_lst = array_merge($fnc_lst, $this->php_functions(paths::MODEL, 'other backend', [], $main_classes));
        $fnc_lst = array_merge($fnc_lst, $this->php_functions(html_paths::WEB, 'frontend'));
        $fnc_tree = $this->functionTree($fnc_lst);
        return $this->php_function_list_to_md($fnc_tree);
    }

    private function php_class_list_to_md(array $class_tree): string
    {
        $md_txt = '# Objects' . "\n";
        $md_txt .= "\n";
        $md_txt .= '## Object structure' . "\n";
        $md_txt .= "\n";
        $md_txt .= 'the object structure is:' . "\n";
        $md_txt .= "\n";
        $md_txt .= '```' . "\n";
        $md_txt .= $this->php_class_list_to_md_row($class_tree);
        $md_txt .= '```' . "\n";
        return $md_txt;
    }

    private function php_function_list_to_md(array $fnc_lst): string
    {
        $md_txt = '# Object functions' . "\n";
        $md_txt .= "\n";
        $md_txt .= '## Functions sections' . "\n";
        $md_txt .= "\n";
        $md_txt .= $this->php_function_list_to_md_row_start($fnc_lst);
        $md_txt .= "\n";
        return $md_txt;
    }

     private function php_class_list_to_md_row(array $class_tree, string $prefix = ''): string
    {
        $md_txt = '';
        $count = count($class_tree);
        $pos = 0;
        foreach ($class_tree as $child => $info_lst) {
            $is_last = ($pos == $count - 1);
            // box-drawing connector: last child gets the corner, others a tee
            $connector = $is_last ? '└── ' : '├── ';
            if (is_string($info_lst)) {
                $md_txt .= $prefix . $connector . $child . ' - ' . $info_lst . "\n";
            } else {
                $md_txt .= $prefix . $connector . $child . "\n";
                // children of a last node align with spaces, others keep the vertical bar
                $child_prefix = $prefix . ($is_last ? '    ' : '│   ');
                $md_txt .= $this->php_class_list_to_md_row($info_lst, $child_prefix);
            }
            $pos++;
        }
        return $md_txt;
    }

    function php_function_list_to_md_row_start(array $fnc_lst): string
    {
        $md_txt = $this->php_function_list_to_md_row($fnc_lst);
        if ($md_txt != '') {
            $md_txt .= '```' . "\n";
        }
        return $md_txt;
    }

    /**
     * split one line of docs/code_functions_all.md into lines of at most MD_MAX_LINE_LEN chars,
     * because a function order error names every function of the section, which for a big class
     * is a line of thousands of chars that no editor and no diff shows in a readable way
     *
     * the line is split after a comma of the function lists whenever one is within the limit and
     * only otherwise at the limit itself, so that a function name is never torn apart; the
     * continuation lines keep the indent of the first line plus MD_WRAP_MARKER
     *
     * @param string $line the complete line including the tree indent and the trailing line break
     * @param string $intent the tree indent of the line, repeated on each continuation line
     * @return string the line or the wrapped lines, each closed with a line break
     */
    private function md_wrap(string $line, string $intent): string
    {
        $result = '';
        $rest = $line;
        // the continuation lines repeat the indent as spaces, so they have less room for the text
        $next_indent = str_repeat(' ', strlen($intent)) . self::MD_WRAP_MARKER;
        while (strlen($rest) > self::MD_MAX_LINE_LEN) {
            $cut = strrpos(substr($rest, 0, self::MD_MAX_LINE_LEN), ',');
            if ($cut === false or $cut < strlen($next_indent)) {
                // no comma within the limit, so split at the limit
                $cut = self::MD_MAX_LINE_LEN;
            } else {
                // keep the comma at the end of the line, so that the list stays readable
                $cut = $cut + 1;
            }
            $result .= substr($rest, 0, $cut) . "\n";
            $rest = $next_indent . substr($rest, $cut);
        }
        return $result . $rest . "\n";
    }

    function php_function_list_to_md_row(array $fnc_lst, string $intent = '### ', string $code_maker = ''): string
    {
        $md_txt = '';
        foreach ($fnc_lst as $child => $info_lst) {
            if (is_string($info_lst)) {
                $md_txt .= $this->md_wrap($intent . $child . ' - ' . $info_lst, $intent);
            } else {
                $before = '';
                $after = '';
                if ($intent == '### ') {
                    // close the code section
                    if ($md_txt != '') {
                        $before = '```' . "\n" . "\n";
                    }
                    $this_intent = $intent;
                    $next_intent = '+-- ';
                    // extra line after the headline
                    $after = "\n";
                } elseif ($intent == '+-- ') {
                    // open the code section
                    if ($code_maker == '') {
                        $code_maker = '```';
                        $before = $code_maker . "\n";
                    }
                    $this_intent = '\-- ';
                    $next_intent = '    ' . $this_intent;
                } else {
                    $this_intent = $intent;
                    $next_intent = '    ' . $intent;
                }
                $md_txt .= $before . $this_intent . $child . "\n" . $after;
                $md_txt .= $this->php_function_list_to_md_row($info_lst, $next_intent, $code_maker);
            }
        }
        return $md_txt;
    }

    private function php_classes(string $path, string $section): array
    {
        $lib = new library();
        $file_array = $lib->dir_to_array($path);
        $code_files = $lib->array_to_path($file_array);
        $class_lst = [];
        // create parent child class list upfront for a complete check
        foreach ($code_files as $code_file) {
            $file_path = str_replace('//', '/', $path . $code_file);
            $ctrl_code = file($path . $code_file);
            $class_info = $lib->php_code_parent($ctrl_code, $section, $file_path);
            if ($class_info != []) {
                $class_lst = array_merge($class_lst, $class_info);
            }
        }
        return $class_lst;
    }

    /**
     * check that no class in cfg uses a class from web
     * because the backend model layer must not depend on the frontend web layer
     *
     * @param test_cleanup $t
     * @return void
     */
    function php_cfg_no_web_tests(test_cleanup $t): void
    {
        $lib = new library();
        $file_array = $lib->dir_to_array(paths::MODEL);
        $code_files = $lib->array_to_path($file_array);
        $pos = 1;
        foreach ($code_files as $code_file) {
            $ctrl_code = file(paths::MODEL . $code_file);
            $use_classes = $lib->php_code_use($ctrl_code);
            foreach ($use_classes as $use) {
                $class = $use[0];
                $path = $use[1];
                if (str_contains($path, '\main\php\web\\')) {
                    $sub_path = $lib->str_right_of(paths::MODEL, '../');
                    $test_name = 'cfg must not use web class ' . $path . '\\' . $class
                        . ' in ' . $sub_path . $code_file
                        . ' (' . $pos . ' of ' . count($code_files) . ')';
                    // TODO Prio 2 remove exception
                    if ($code_file != '/log_text/text_log_functions.php'
                        and $code_file != '/helper/db_cache_page.php') {
                        $t->assert($test_name, '', $class);
                    }

                }
            }
            $pos++;
        }
    }

    /**
     * check that files in src/main/php/web/** declare no PHP global other than
     * $ui_sys and $mtr — the only frontend-scoped globals allowed by
     * docs/llm/state-and-messages.md
     *
     * each violation produces one failing assertion identifying the file, line
     * and offending name; a clean tree produces the summary assertion only, which
     * checks that at least one file has been scanned
     *
     * positive (test fires when it should): a line like "global $sys;" inside
     *     web/ flags the rule violation
     * negative (test tolerates good code): "global $ui_sys;" and "global $mtr;"
     *     in web/ pass without an assertion
     *
     * web/frontend.php is excluded for now because its deprecated direct-db
     * bootstrap (start/open_db/end/load_cache) still needs the backend globals
     * $sys/$cac/$cfg; see the TODO below
     *
     * web/init_ui.php is excluded because it is the frontend bootstrap that
     * creates the shared globals ($debug, $sys and $log_txt) for the ui scripts,
     * like init.php does for the backend scripts
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function php_web_only_allowed_globals_tests(test_cleanup $t): void
    {
        // TODO Prio 1 use the api instead of the direct database connection in
        //      web/frontend.php so the deprecated start/open_db/end/load_cache
        //      bootstrap no longer needs the backend globals ($sys/$cac/$cfg) and
        //      the 'frontend.php' exception below can be removed
        $this->php_only_allowed_globals_tests(
            $t,
            paths::WEB,
            ['ui_sys', 'mtr'],
            'web/ must declare only $ui_sys and $mtr as globals',
            ['frontend.php', 'init_ui.php']
        );
    }

    /**
     * check that no file in src/main/php/web/** creates its own config object:
     * frontend config values always come from the request cache $ui_sys->cfg,
     * which http/view.php fills once at request start (and test_lib::ui_test_cache
     * for unit tests); a freshly created config is empty, so get_by() would
     * silently return the fallback instead of the user setting
     *
     * each violation produces one failing assertion identifying the file and line;
     * a clean tree produces the summary assertion only, which checks that at least
     * one file has been scanned
     *
     * positive (test fires when it should): a line like "$cfg = new config();"
     *     inside web/ flags the rule violation
     * negative (test tolerates good code): "$cfg = $ui_sys->cfg;" in web/ passes
     *     without an assertion
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function php_web_config_from_cache_tests(test_cleanup $t): void
    {
        $lib = new library();
        $file_array = $lib->dir_to_array(paths::WEB);
        $code_files = $lib->array_to_path($file_array);
        $files_checked = 0;
        foreach ($code_files as $code_file) {
            $files_checked++;
            $ctrl_code = file(paths::WEB . $code_file);
            foreach ($ctrl_code as $line_idx => $line) {
                if (str_contains($line, 'new config(')) {
                    $test_name = 'web/ must read the user config from $ui_sys->cfg'
                        . ' but found new config() in ' . $code_file . ':' . ($line_idx + 1);
                    // the offending line is the actual result and no hit is the target
                    $t->assert($test_name, trim($line));
                }
            }
        }
        // one summary assertion so that a clean tree also produces a visible pass (see
        // php_only_allowed_globals_tests for why a silent pass would hide a scanner that reads no file)
        $test_name = 'web/ config from cache checked in ' . $files_checked . ' files';
        $t->assert_greater($test_name, 0, $files_checked);
    }

    /**
     * check that no file in src/main/php/web/** names the calling page '$back' and that no url
     * is built with the literal '&back=': the page a link should return to travels as the url
     * parameters of the calling page (array $url_arr) and is added to a url by
     * html_base::url_back / url_with_back, which prefix the parameters with url_var::BACK ('9')
     * so that frontend::url_par_from_back_part can read them back
     *
     * the old string form was never read by the frontend (the key 'back' has no url var), so a
     * hand-built '&back=' url or a $back parameter is a link that cannot return to its page
     *
     * each violation produces one failing assertion identifying the file and line; a clean tree
     * produces the summary assertion only, which checks that at least one file has been scanned
     *
     * positive (test fires when it should): a line like "function td(string $back = '')" or
     *     "'view.php?id=' . $id . '&back=' . $back" inside web/ flags the rule violation
     * negative (test tolerates good code): "function td(array $url_arr = [])" and
     *     "$html->url_back(views::WORD_ID, $id, $url_arr)" pass without an assertion;
     *     the names $back_url, $back_arr, $back_part and $back_icon are not the page parameter
     *     and are therefore not flagged
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function php_web_no_back_param_tests(test_cleanup $t): void
    {
        $lib = new library();
        $file_array = $lib->dir_to_array(paths::WEB);
        $code_files = $lib->array_to_path($file_array);
        $files_checked = 0;
        foreach ($code_files as $code_file) {
            $files_checked++;
            $ctrl_code = file(paths::WEB . $code_file);
            foreach ($ctrl_code as $line_idx => $line) {
                // '$back' as a word, so that $back_url, $back_arr, $back_part and $back_icon,
                // which name a url or an icon instead of the calling page, are not flagged
                if (preg_match('/\$back\b/', $line)) {
                    $test_name = 'web/ must name the calling page $url_arr'
                        . ' but found $back in ' . $code_file . ':' . ($line_idx + 1);
                    // the offending line is the actual result and no hit is the target
                    $t->assert($test_name, trim($line));
                }
                if (str_contains($line, '&back=')) {
                    $test_name = 'web/ must add the calling page with url_back or url_with_back'
                        . ' but found the literal &back= in ' . $code_file . ':' . ($line_idx + 1);
                    $t->assert($test_name, trim($line));
                }
            }
        }
        // one summary assertion so that a clean tree also produces a visible pass (see
        // php_only_allowed_globals_tests for why a silent pass would hide a scanner that reads no file)
        $test_name = 'web/ back url checked in ' . $files_checked . ' files';
        $t->assert_greater($test_name, 0, $files_checked);
    }

    /**
     * check that every frontend page object that offers the switch icon has an edit view of its
     * own: a class whose VIEW_EDIT is only the word edit view inherited from db_object must set
     * HAS_EDIT_VIEW to false, else the switch icon of the edit menu and of the views tab would
     * change the object as a word (see sandbox::HAS_EDIT_VIEW)
     *
     * each violation produces one failing assertion naming the class; a clean tree produces the
     * summary assertion only, which checks that at least one class has been checked
     *
     * positive (test fires when it should): a new page class without its own VIEW_EDIT and
     *     without "const bool HAS_EDIT_VIEW = false" flags the rule violation
     * negative (test tolerates good code): word with its own VIEW_EDIT and group with
     *     HAS_EDIT_VIEW = false pass; the base classes of WEB_SANDBOX_BASE_CLASSES are skipped
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function php_web_switch_edit_view_tests(test_cleanup $t): void
    {
        $classes_checked = 0;
        foreach (get_declared_classes() as $class) {
            $is_page = is_subclass_of($class, sandbox_ui::class);
            $is_base = in_array($class, self::WEB_SANDBOX_BASE_CLASSES);
            if ($is_page and !$is_base) {
                $classes_checked++;
                $edit_const = new ReflectionClassConstant($class, 'VIEW_EDIT');
                $edit_class = $edit_const->getDeclaringClass()->getName();
                if ($edit_class == db_object_ui::class and $class::HAS_EDIT_VIEW) {
                    $test_name = $class . ' has no edit view of its own, so it must set HAS_EDIT_VIEW to false';
                    // the class name is the actual result and no hit is the target
                    $t->assert($test_name, $class);
                }
            }
        }
        $test_name = 'web/ switch icon edit view checked in ' . $classes_checked . ' classes';
        $t->assert_greater($test_name, 0, $classes_checked);
    }

    /**
     * check that no function overwrites its own user_message parameter with a fresh new user_message():
     * the message is append-only, so resetting a $msg parameter silently drops every error collected so
     * far and the requesting user that lives on it (docs/llm/state-and-messages.md); 11 such shadows
     * (word/triple/source del_links, figure/group api_mapper, db_object url_mapper, sandbox save_id
     * stubs, formula_map unlink_phrase, sandbox_multi import_obj, sql_db delete) each dropped errors
     * until they were fixed
     *
     * a token parser (not a line grep) is required because a grep cannot tell a parameter shadow
     * ($msg is a user_message parameter) from a legitimate local buffer ($msg is a fresh local);
     * the guarded null-init of a *nullable* parameter is still tolerated, but no code relies on it
     * any more - a message parameter is required now (docs/llm/state-and-messages.md, "$msg is
     * never null"), and the last such init, import_convert_xbrl::build_data, became dead code when
     * its parameter stopped being nullable, so the tolerance can go with the last nullable parameter
     * listed in docs/code_user_message_exceptions.md
     *
     * each violation produces one failing assertion identifying the file and line;
     * a clean tree produces the summary assertion only
     *
     * positive (test fires when it should): "$msg = new user_message();" in a function with a
     *     "user_message $msg" parameter flags the rule violation
     * negative (test tolerates good code): a local buffer "$msg = new user_message();" (not a
     *     parameter), a default value "user_message $msg = new user_message()" in the signature, and
     *     the guarded null-init of a nullable "?user_message $msg = null" parameter all pass;
     *     a nullable parameter that needs a fallback uses a local ("$map_msg = $msg ?? new
     *     user_message();") instead of reassigning the parameter, as the three web list
     *     constructors do
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function php_user_message_param_shadow_tests(test_cleanup $t): void
    {
        // the library code below the entry points: backend model, api objects, frontend and shared
        foreach ([paths::MODEL, paths::API_OBJECT, html_paths::WEB, paths::SHARED] as $base_path) {
            $this->php_msg_shadow_scan($t, $base_path);
        }
    }

    /**
     * scan every php file under $base_path and assert one failure per user_message parameter shadow
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @param string $base_path the source dir to scan e.g. paths::MODEL
     * @return void
     */
    private function php_msg_shadow_scan(test_cleanup $t, string $base_path): void
    {
        $lib = new library();
        $code_files = $lib->array_to_path($lib->dir_to_array($base_path));
        $files_checked = 0;
        foreach ($code_files as $code_file) {
            $files_checked++;
            $lines = file($base_path . $code_file);
            $shadows = $this->msg_param_shadows(implode('', $lines), $code_file);
            foreach ($shadows as $shadow) {
                $test_name = 'a function must not overwrite its user_message parameter'
                    . ' with a fresh new user_message() (append-only), but $' . $shadow['var']
                    . ' is reset in ' . $shadow['code_file'] . ':' . $shadow['line'];
                // the offending line is the actual result and no hit is the target
                $t->assert($test_name, trim($lines[$shadow['line'] - 1]));
            }
        }
        // one summary assertion per scanned tree so that a clean tree also produces a visible pass;
        // scanning and tokenising the whole source tree takes clearly longer than a normal unit
        // function, so a generous timeout is used to avoid a false timeout as the codebase grows
        $test_name = 'user_message param shadows checked in ' . $files_checked . ' files of ' . $base_path;
        $t->assert_greater($test_name, 0, $files_checked, $t::TIMEOUT_LIMIT_LONG);
    }

    /**
     * find every function in the php source that overwrites its own user_message parameter with a
     * fresh new user_message(); every top-level and nested function is walked, a nested closure body
     * is attributed to its own scope so its parameters do not leak into the enclosing function
     *
     * @param string $src the full php source of the file
     * @param string $code_file the file path used in the violation message
     * @return array<int,array{code_file:string,line:int,var:string}> one entry per shadow found
     */
    private function msg_param_shadows(string $src, string $code_file): array
    {
        $tokens = token_get_all($src);
        $n = count($tokens);
        $out = [];
        $i = 0;
        while ($i < $n) {
            if (is_array($tokens[$i]) and $tokens[$i][0] == T_FUNCTION) {
                $open = $i + 1;
                while ($open < $n and $tokens[$open] !== '(') {
                    $open++;
                }
                $close = $open;
                $params = $this->msg_params_of($tokens, $open, $close);
                $body = $close + 1;
                while ($body < $n and $tokens[$body] !== '{' and $tokens[$body] !== ';') {
                    $body++;
                }
                if ($body < $n and $tokens[$body] === '{') {
                    $body_end = $this->brace_end($tokens, $body);
                    $this->scan_msg_shadow($tokens, $body + 1, $body_end - 1, $params, $code_file, $out);
                }
            }
            $i++;
        }
        return $out;
    }

    /**
     * parse the parameter list of a function from the '(' at $open to its matching ')'
     *
     * @param array $tokens the token_get_all output of the file
     * @param int $open the index of the opening '(' of the parameter list
     * @param int $close set by reference to the index of the matching ')'
     * @return array<string,array{is_msg:bool,nullable:bool}> the params keyed by variable name (no $),
     *         each flagged whether its type is user_message and whether it is nullable
     */
    private function msg_params_of(array $tokens, int $open, int &$close): array
    {
        $n = count($tokens);
        $name_tokens = [T_STRING, T_NAME_QUALIFIED, T_NAME_FULLY_QUALIFIED];
        $params = [];
        $depth = 0;
        $type = '';        // accumulated type text before the variable of the current segment
        $var = '';         // the parameter variable name of the current segment
        $nullable = false; // a '?' prefix or a '= null' default makes the parameter nullable
        $done = false;
        $i = $open;
        while ($i < $n and !$done) {
            $tok = $tokens[$i];
            if ($tok === '(') {
                $depth++;
            } elseif ($tok === ')') {
                $depth--;
                if ($depth == 0) {
                    $close = $i;
                    $done = true;
                }
            } elseif ($depth == 1 and $tok === ',') {
                $this->add_msg_param($params, $type, $var, $nullable);
                $type = '';
                $var = '';
                $nullable = false;
            } elseif ($depth >= 1 and is_array($tok) and $tok[0] == T_VARIABLE and $var === '') {
                $var = ltrim($tok[1], '$');
            } elseif ($depth >= 1 and is_array($tok) and in_array($tok[0], $name_tokens)) {
                if ($var === '') {
                    $type .= $tok[1];
                } elseif (strtolower($tok[1]) == 'null') {
                    $nullable = true;
                }
            } elseif ($depth >= 1 and $tok === '?' and $var === '') {
                $nullable = true;
            }
            $i++;
        }
        // add the last segment, which has no trailing comma to close it
        $this->add_msg_param($params, $type, $var, $nullable);
        return $params;
    }

    /**
     * append one parsed parameter to the param map, skipping an empty segment (e.g. a trailing comma)
     *
     * @param array $params the param map being built, keyed by variable name
     * @param string $type the accumulated type text of the segment
     * @param string $var the variable name of the segment (empty for no parameter)
     * @param bool $nullable true if the parameter is nullable
     * @return void
     */
    private function add_msg_param(array &$params, string $type, string $var, bool $nullable): void
    {
        if ($var !== '') {
            $params[$var] = [
                'is_msg' => str_contains($type, 'user_message'),
                'nullable' => $nullable
            ];
        }
    }

    /**
     * return the index of the '}' that matches the '{' at $open
     *
     * @param array $tokens the token_get_all output of the file
     * @param int $open the index of the opening '{'
     * @return int the index of the matching '}' (or the last token if unbalanced)
     */
    private function brace_end(array $tokens, int $open): int
    {
        $n = count($tokens);
        $depth = 0;
        $end = $n - 1;
        $found = false;
        $i = $open;
        while ($i < $n and !$found) {
            if ($tokens[$i] === '{') {
                $depth++;
            } elseif ($tokens[$i] === '}') {
                $depth--;
                if ($depth == 0) {
                    $end = $i;
                    $found = true;
                }
            }
            $i++;
        }
        return $end;
    }

    /**
     * return the index of the next code token at or after $i, skipping whitespace and comments
     *
     * @param array $tokens the token_get_all output of the file
     * @param int $i the start index
     * @return int the index of the next code token
     */
    private function next_code_idx(array $tokens, int $i): int
    {
        $n = count($tokens);
        $skip = [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT];
        while ($i < $n and is_array($tokens[$i]) and in_array($tokens[$i][0], $skip)) {
            $i++;
        }
        return $i;
    }

    /**
     * scan a function body (tokens $start..$end) for a "$p = new user_message(...)" assignment to one
     * of the function's user_message parameters; a nested closure body is skipped so its assignments
     * are attributed to its own scope by the outer walk in msg_param_shadows
     *
     * @param array $tokens the token_get_all output of the file
     * @param int $start the first body token index (after the opening '{')
     * @param int $end the last body token index (before the closing '}')
     * @param array $params the parameter map of the enclosing function
     * @param string $code_file the file path used in the violation entry
     * @param array $out the violation list being collected
     * @return void
     */
    private function scan_msg_shadow(
        array  $tokens,
        int    $start,
        int    $end,
        array  $params,
        string $code_file,
        array  &$out
    ): void
    {
        $i = $start;
        while ($i <= $end) {
            $tok = $tokens[$i];
            if (is_array($tok) and $tok[0] == T_FUNCTION) {
                // skip the nested closure; the outer walk visits it later with its own parameters
                $i = $this->skip_function($tokens, $i, $end);
            } else {
                if ($this->is_msg_shadow($tokens, $i, $end, $params)) {
                    $var = ltrim($tok[1], '$');
                    // the guarded null-init of a nullable parameter is the one sanctioned reset
                    $guarded = ($params[$var]['nullable']
                        && $this->has_null_guard($tokens, $start, $end, $var));
                    if (!$guarded) {
                        $out[] = ['code_file' => $code_file, 'line' => $tok[2], 'var' => $var];
                    }
                }
                $i++;
            }
        }
    }

    /**
     * return the token index just past a nested function/closure: its body if it has one, else the
     * token after its ';' (an abstract or interface method stub)
     *
     * @param array $tokens the token_get_all output of the file
     * @param int $i the index of the nested T_FUNCTION token
     * @param int $end the last token index that may be inspected
     * @return int the index just past the nested function
     */
    private function skip_function(array $tokens, int $i, int $end): int
    {
        $open = $i + 1;
        while ($open <= $end and $tokens[$open] !== '(') {
            $open++;
        }
        $close = $open;
        $this->msg_params_of($tokens, $open, $close);
        $body = $close + 1;
        while ($body <= $end and $tokens[$body] !== '{' and $tokens[$body] !== ';') {
            $body++;
        }
        $next = $body + 1;
        if ($body <= $end and $tokens[$body] === '{') {
            $next = $this->brace_end($tokens, $body) + 1;
        }
        return $next;
    }

    /**
     * true if the token at $i is a user_message parameter variable immediately assigned a
     * new user_message(...) — the shadow pattern "$p = new user_message"
     *
     * @param array $tokens the token_get_all output of the file
     * @param int $i the candidate T_VARIABLE index
     * @param int $end the last body token index
     * @param array $params the parameter map of the enclosing function
     * @return bool true if the assignment shadows a user_message parameter
     */
    private function is_msg_shadow(array $tokens, int $i, int $end, array $params): bool
    {
        $hit = false;
        $tok = $tokens[$i];
        if (is_array($tok) and $tok[0] == T_VARIABLE) {
            $var = ltrim($tok[1], '$');
            if (isset($params[$var]) and $params[$var]['is_msg']) {
                $eq = $this->next_code_idx($tokens, $i + 1);
                if ($eq <= $end and $tokens[$eq] === '=') {
                    $new = $this->next_code_idx($tokens, $eq + 1);
                    if ($new <= $end and is_array($tokens[$new]) and $tokens[$new][0] == T_NEW) {
                        $cls = $this->next_code_idx($tokens, $new + 1);
                        $name = is_array($tokens[$cls] ?? '') ? $tokens[$cls][1] : '';
                        // strip any namespace qualifier and compare the short class name
                        $short = strtolower(substr(strrchr('\\' . $name, '\\'), 1));
                        $hit = ($short == 'user_message');
                    }
                }
            }
        }
        return $hit;
    }

    /**
     * true if the function body between $start and $end guards $var against null before use
     * (a "$var == null" / "$var === null" comparison or a "$var ??" coalesce), which marks the
     * sanctioned null-init of a nullable parameter (import_convert_xbrl::build_data)
     *
     * @param array $tokens the token_get_all output of the file
     * @param int $start the first body token index
     * @param int $end the last body token index
     * @param string $var the parameter variable name to check (no $)
     * @return bool true if a null guard on $var is present
     */
    private function has_null_guard(array $tokens, int $start, int $end, string $var): bool
    {
        $guarded = false;
        $i = $start;
        while ($i <= $end) {
            $tok = $tokens[$i];
            if (is_array($tok) and $tok[0] == T_VARIABLE and ltrim($tok[1], '$') == $var) {
                $op = $this->next_code_idx($tokens, $i + 1);
                $nxt = $tokens[$op] ?? '';
                if (is_array($nxt) and in_array($nxt[0], [T_COALESCE, T_COALESCE_EQUAL])) {
                    $guarded = true;
                } elseif (is_array($nxt) and in_array($nxt[0], [T_IS_EQUAL, T_IS_IDENTICAL])) {
                    $val = $this->next_code_idx($tokens, $op + 1);
                    $null_tok = $tokens[$val] ?? '';
                    if (is_array($null_tok) and strtolower($null_tok[1]) == 'null') {
                        $guarded = true;
                    }
                }
            }
            $i++;
        }
        return $guarded;
    }

    /**
     * check that no php file below the entry points writes the requesting user onto a user_message
     * with a post-hoc $msg->usr assignment: the requesting user is set once by the entry point
     * (the http scripts and the api index.php scripts) and every function below reads it from
     * $msg->usr, never re-sets it
     * (docs/llm/state-and-messages.md, the "requesting user lives on $msg" migration); the only
     * sanctioned writers are the user_message classes themselves (skipped as a whole) and the
     * exact file and line pairs listed in MSG_USR_WRITE_SANCTIONED (the frontend login user
     * switch and the signup fallback of user::db_insert) — those exact lines are tolerated
     * while the rest of the listed files stays under the rule
     *
     * user_message variables follow the $..msg.. / $..message.. naming convention, so a
     * "$<msg>->usr =" write is the machine-detectable violation; a comment line is skipped
     *
     * each violation produces one failing assertion identifying the file and line;
     * a clean tree produces the summary assertion only
     *
     * positive (test fires when it should): "$msg->usr = $sys_usr;" below the entry points flags the
     *     rule violation
     * negative (test tolerates good code): setting the user through the constructor
     *     "$msg = new user_message($sys_usr);" passes, and a comparison "$msg->usr == ..." is not a write
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function php_user_message_user_write_tests(test_cleanup $t): void
    {
        // the library code below the entry points: backend model, api objects, frontend and shared
        foreach ([paths::MODEL, paths::API_OBJECT, html_paths::WEB, paths::SHARED] as $base_path) {
            $this->php_msg_user_write_scan($t, $base_path);
        }
    }

    /**
     * scan every php file under $base_path and assert one failure per post-hoc user_message->usr write;
     * the user_message class files are skipped and the exact sanctioned lines of
     * MSG_USR_WRITE_SANCTIONED are tolerated
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @param string $base_path the source dir to scan e.g. paths::MODEL
     * @return void
     */
    // the sanctioned post-hoc writers of the requesting user, as exact file to line pairs:
    // - the frontend login user switch (frontend::url_to_action) is the one allowed change of
    //   the requesting user after the entry point assignment
    // - the signup fallback (user::db_insert) sets the signup system user as the requester
    //   when a guest user is created based on the ip address and no requesting user is given
    // exactly these lines are tolerated while the rest of the files stays under the rule
    private const array MSG_USR_WRITE_SANCTIONED = [
        DIRECTORY_SEPARATOR . 'frontend.php' => '$msg_ui->usr = $usr_ui;',
        DIRECTORY_SEPARATOR . 'user' . DIRECTORY_SEPARATOR . 'user.php' => '$msg->usr = $usr_req;',
    ];

    private function php_msg_user_write_scan(test_cleanup $t, string $base_path): void
    {
        $lib = new library();
        $code_files = $lib->array_to_path($lib->dir_to_array($base_path));
        // a "$<var>->usr =" write where the var name carries the message convention (msg / message);
        // the negative lookahead excludes the == / === comparisons and the => arrow
        $pattern = '#\$[a-z0-9_]*(msg|message)[a-z0-9_]*->usr\s*=(?![=>])#i';
        $files_checked = 0;
        foreach ($code_files as $code_file) {
            $full = str_replace('\\', '/', $base_path . $code_file);
            // the user_message classes are the sanctioned home of the ->usr assignment
            if (str_ends_with($full, '/user_message.php') or str_ends_with($full, '/sql_message.php')) {
                continue;
            }
            $files_checked++;
            $ctrl_code = file($base_path . $code_file);
            foreach ($ctrl_code as $line_idx => $line) {
                // skip comment lines so a docblock that cites the anti-pattern is not flagged
                $head = ltrim($line);
                if ($head === '' or $head[0] === '*'
                    or str_starts_with($head, '//') or str_starts_with($head, '/*')) {
                    continue;
                }
                // tolerate only the exact sanctioned requesting user switches, nothing else
                if (array_key_exists($code_file, self::MSG_USR_WRITE_SANCTIONED)
                    and trim($line) == self::MSG_USR_WRITE_SANCTIONED[$code_file]) {
                    continue;
                }
                if (preg_match($pattern, $line)) {
                    $test_name = 'the requesting user lives on $msg from the entry point;'
                        . ' a function below must not write $msg->usr, but found one in '
                        . $code_file . ':' . ($line_idx + 1);
                    // the offending line is the actual result and no hit is the target
                    $t->assert($test_name, trim($line));
                }
            }
        }
        // one summary assertion per scanned tree so that a clean tree also produces a visible pass;
        // scanning the whole source tree takes clearly longer than a normal unit function, so a
        // generous timeout is used to avoid a false timeout as the codebase grows
        $test_name = 'user_message->usr writes checked in ' . $files_checked . ' files of ' . $base_path;
        $t->assert_greater($test_name, 0, $files_checked, $t::TIMEOUT_LIMIT_LONG);
    }

    /**
     * check that the user_message of a request is created only by the http resp. api entry point:
     * every 'new user_message(' below the entry points is an exception that needs a comment
     * explaining why a local message is needed (docs/llm/state-and-messages.md), and the still
     * unexplained ones are listed in docs/code_user_message_exceptions.md as the remaining rule
     * breaks, so a new one changes the generated doc and fails this test
     *
     * and check that a created message never gets lost: what it collects must reach the caller
     * (merged, returned, read or kept in an object field), so a message that is only filled and
     * then goes out of scope - an inline 'new user_message()' handed to a called function above all
     * - is listed as well, unless the comment behind it says that the drop is on purpose
     *
     * a list instead of one assertion per hit, because the tree still has ~180 open creations:
     * a per-hit assertion would drown the test output, while the doc keeps the work list reviewable
     * and shrinks with every threading pass (same pattern as docs/code_object_name_exceptions.md)
     *
     * positive (test fires when it should): a new unexplained '$msg = new user_message()' in cfg/
     *     adds a line to the report, so the generated markdown no longer matches the committed doc
     * negative (test tolerates good code): a creation with a comment above it counts as explained,
     *     and the entry points (http/, api/) are outside the scanned trees; a moved line number is
     *     ignored and can be refreshed with bin/code_user_message_exceptions.php
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function php_user_message_creation_tests(test_cleanup $t): void
    {
        // scanning the whole source tree takes clearly longer than a normal unit function,
        // so a generous timeout is used to avoid a false timeout as the codebase grows
        $test_name = 'check that the docs with the user_message creations is updated';
        $md_txt = new code_user_message_exceptions()->md();
        $md_file = $t->path_file(test_files::DOCS_MSG_EXCEPTIONS);
        $actual = code_user_message_exceptions::without_line_numbers($md_txt);
        $expected = code_user_message_exceptions::without_line_numbers($md_file);
        $t->assert($test_name, $actual, $expected, $t::TIMEOUT_LIMIT_LONG);
        // the auto update also refreshes the line numbers, which are no reason for an error
        if ($md_txt != $md_file and test_files::AUTO_UPDATE_TEST_FILES) {
            $t->update_path_file(test_files::DOCS_MSG_EXCEPTIONS, $md_txt);
            $t->step('updated ' . test_files::DOCS_MSG_EXCEPTIONS);
        }

        $test_name = 'a creation that only moved to another line is no difference of the report';
        $row = 'frontend: /value/value.php - $msg = new user_message();';
        $moved = 'frontend: /value/value.php:607 - $msg = new user_message();';
        $result = code_user_message_exceptions::without_line_numbers($moved);
        $t->assert($test_name, $result, $row);

        $test_name = '... but a creation in another file is';
        $other = 'frontend: /value/figure.php:607 - $msg = new user_message();';
        $result = code_user_message_exceptions::without_line_numbers($other);
        $t->assert_not($test_name, $result, $row);
    }

    /**
     * check that no php file extends a path const with an inline directory string literal:
     * every directory is a const in one of the three paths.php files (cfg / web / test) and a longer
     * path is composed from those consts (docs/llm/constants.md); only a leaf file name may stay
     * inline, so a string literal ending in '/' next to a *paths:: const is the flagged violation
     *
     * each violation produces one failing assertion identifying the file and line;
     * a clean tree produces the summary assertion only, which checks that at least
     * one file has been scanned
     *
     * positive (test fires when it should): "test_paths::HTML . 'workflow/'" flags the rule violation
     * negative (test tolerates good code): "paths::DB . 'sql_db.php'" (a leaf file name) passes, and
     *     the three const/paths.php files are skipped because they are the home of the path consts
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function php_path_const_tests(test_cleanup $t): void
    {
        // a *paths:: const concatenated with a directory literal (a quoted string ending in '/'),
        // in either order; the quote may be a single or double quote
        $const = '[a-zA-Z_]*paths::[A-Z_]+';
        $dir = '[\'"][^\'"]*/[\'"]';
        $pattern = '#' . $const . '\s*\.\s*' . $dir . '|' . $dir . '\s*\.\s*' . $const . '#';
        foreach ([paths::PHP_LIB, TEST_PHP_PATH] as $base_path) {
            $this->php_path_const_scan($t, $base_path, $pattern);
        }
    }

    /**
     * scan every php file under $base_path and assert one failure per inline directory path violation;
     * the three const/paths.php files (the allowed home of the path consts) are skipped
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @param string $base_path the source dir to scan e.g. paths::PHP_LIB
     * @param string $pattern the regex matching a *paths:: const next to an inline directory literal
     * @return void
     */
    private function php_path_const_scan(test_cleanup $t, string $base_path, string $pattern): void
    {
        $lib = new library();
        $code_files = $lib->array_to_path($lib->dir_to_array($base_path));
        $files_checked = 0;
        foreach ($code_files as $code_file) {
            if (str_ends_with(str_replace('\\', '/', $code_file), 'const/paths.php')) {
                continue;
            }
            $files_checked++;
            $ctrl_code = file($base_path . $code_file);
            foreach ($ctrl_code as $line_idx => $line) {
                // skip comment lines so a docblock that cites the anti-pattern is not flagged
                $head = ltrim($line);
                if ($head === '' or $head[0] === '*' or $head[0] === '#'
                    or str_starts_with($head, '//') or str_starts_with($head, '/*')) {
                    continue;
                }
                if (preg_match($pattern, $line)) {
                    $test_name = 'a directory must be a paths.php const, not an inline string,'
                        . ' but found one in ' . $code_file . ':' . ($line_idx + 1);
                    // the offending line is the actual result and no hit is the target
                    $t->assert($test_name, trim($line));
                }
            }
        }
        // one summary assertion per scanned tree so that a clean tree also produces a visible pass
        // (see php_only_allowed_globals_tests for why a silent pass would hide an empty scan);
        // the base path keeps the test name unique across the two calls
        // scanning the whole source tree takes clearly longer than a normal unit function,
        // so a generous timeout is used to avoid a false timeout as the codebase grows
        $test_name = 'path consts checked in ' . $files_checked . ' files of ' . $base_path;
        $t->assert_greater($test_name, 0, $files_checked, $t::TIMEOUT_LIMIT_LONG);
    }

    /**
     * check that no file of src/ links to a /http/<name>.php whose script is not in the repo folder
     * http/, so that a retired script cannot get a new caller; comments are read too, because a
     * docblock that names a retired script points the reader to a page that does not exist
     *
     * each file with such a link produces one failing assertion that names the file and the scripts;
     * a clean tree produces the summary assertion only, which checks that at least one file has been read
     *
     * positive (test fires when it should): a text with a link to a script that is not in http/
     * negative (test tolerates good code): a text with a link to the main script view of http/
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    function retired_script_link_tests(test_cleanup $t): void
    {
        $test_name = 'a link to a script of http/ is no retired script';
        $scripts = $this->http_scripts();
        $text = rest_ctrl::PATH_FIXED . rest_ctrl::URL_MAIN_SCRIPT . rest_ctrl::EXT;
        $found = $this->retired_scripts($text, $scripts);
        $t->assert($test_name, $found, []);
        $test_name = 'a link to a script that is not in http/ is found';
        $text = rest_ctrl::PATH_FIXED . self::RETIRED_SCRIPT_SAMPLE . rest_ctrl::EXT;
        $found = $this->retired_scripts($text, $scripts);
        $t->assert($test_name, $found, [self::RETIRED_SCRIPT_SAMPLE]);

        $lib = new library();
        $files_checked = 0;
        foreach ($lib->dir_files(paths::SRC) as $code_file) {
            if ($this->is_retired_script_source($code_file)) {
                $files_checked++;
                $found = $this->retired_scripts(file_get_contents($code_file), $scripts);
                if ($found != []) {
                    $test_name = 'no link to a retired http script in ' . $code_file;
                    $t->assert($test_name, implode(', ', $found), '');
                }
            }
        }
        // one summary assertion so that a clean tree also produces a visible pass;
        // reading the whole source tree takes clearly longer than a normal unit function
        $test_name = 'retired script links checked in ' . $files_checked . ' files of ' . paths::SRC;
        $t->assert_greater($test_name, 0, $files_checked, $t::TIMEOUT_LIMIT_LONG);
    }

    /**
     * @param string $text the code of a file or a part of it
     * @param array $scripts the names of the scripts in the repo folder http/ without the extension e.g. view
     * @return array the sorted names of the scripts that the text links as /http/<name>.php and that are not in $scripts
     */
    function retired_scripts(string $text, array $scripts): array
    {
        $path = preg_quote(rest_ctrl::PATH_FIXED, '#');
        $ext = preg_quote(rest_ctrl::EXT, '#');
        preg_match_all('#' . $path . '([\w/-]+)' . $ext . '#', $text, $matches);
        $linked = array_unique($matches[1]);
        $result = array_diff($linked, $scripts);
        sort($result);
        return $result;
    }

    /**
     * @return array the names of the scripts in the repo folder http/ without the extension e.g. view
     */
    private function http_scripts(): array
    {
        $result = [];
        foreach (glob(html_paths::HTTP . '*' . test_files::PHP) as $script_file) {
            $result[] = basename($script_file, test_files::PHP);
        }
        return $result;
    }

    /**
     * @param string $code_file the path of a file of src/
     * @return bool true if the file is a php, js, html or json file outside the folders that the retired script check skips
     */
    private function is_retired_script_source(string $code_file): bool
    {
        $ext = '.' . pathinfo($code_file, PATHINFO_EXTENSION);
        $result = in_array($ext, self::RETIRED_SCRIPT_FILE_TYPES);
        foreach (self::RETIRED_SCRIPT_SKIP_PATHS as $skip_path) {
            if (str_starts_with($code_file, $skip_path)) {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * check that files in src/main/php/cfg/** declare no PHP global other than
     * $sys, $db_con, $cfg, $cac, $mtr and $debug — the only backend-scoped globals
     * allowed by docs/llm/state-and-messages.md
     *
     * each violation produces one failing assertion identifying the file, line
     * and offending name; a clean tree produces the summary assertion only, which
     * checks that at least one file has been scanned
     *
     * positive (test fires when it should): a line like "global $usr;" inside
     *     cfg/ flags the rule violation
     * negative (test tolerates good code): "global $sys;", "global $db_con;",
     *     "global $cfg;", "global $cac;", "global $mtr;" and "global $debug;" in
     *     cfg/ pass without an assertion
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @return void
     */
    function php_cfg_only_allowed_globals_tests(test_cleanup $t): void
    {
        $this->php_only_allowed_globals_tests(
            $t,
            paths::MODEL,
            ['sys', 'db_con', 'cfg', 'cac', 'mtr', 'debug'],
            'cfg/ must declare only $sys, $db_con, $cfg, $cac, $mtr and $debug as globals'
        );
    }

    /**
     * shared scanner for the global-declaration coding rules: assert that no file
     * under $base_path declares a PHP global whose name is not in $allowed
     *
     * each violation produces one failing assertion identifying the file, line and
     * offending name; a clean tree produces the summary assertion only, which checks
     * that at least one file has been scanned, because otherwise a scanner that reads
     * no file would be indistinguishable from a tree without any violation
     *
     * @param test_cleanup $t the test harness used for the assertion
     * @param string $base_path the source dir to scan e.g. paths::WEB or paths::MODEL
     * @param array $allowed the permitted global names without the leading $ e.g. ['ui_sys', 'mtr']
     * @param string $rule_msg the rule description shown before the offending name e.g.
     *     'web/ must declare only $ui_sys and $mtr as globals'
     * @param array $exclude relative file paths (within $base_path) to skip e.g. ['frontend.php']
     * @return void
     */
    private function php_only_allowed_globals_tests(
        test_cleanup $t,
        string       $base_path,
        array        $allowed,
        string       $rule_msg,
        array        $exclude = []
    ): void
    {
        $lib = new library();
        $file_array = $lib->dir_to_array($base_path);
        $code_files = $lib->array_to_path($file_array);
        $files_checked = 0;
        foreach ($code_files as $code_file) {
            if (in_array(ltrim($code_file, '/\\'), $exclude, true)) {
                continue;
            }
            $files_checked++;
            $ctrl_code = file($base_path . $code_file);
            foreach ($ctrl_code as $line_idx => $line) {
                if (preg_match_all('/global\s+\$([a-zA-Z_][a-zA-Z0-9_]*)/', $line, $matches)) {
                    foreach ($matches[1] as $name) {
                        if (!in_array($name, $allowed, true)) {
                            $test_name = $rule_msg
                                . ' but found $' . $name
                                . ' in ' . $code_file . ':' . ($line_idx + 1);
                            // the offending name is the actual result and no global is the target,
                            // so the failure reports 'actual: sys, expected: ' and not the other way round
                            $t->assert($test_name, $name);
                        }
                    }
                }
            }
        }
        // one summary assertion so that a clean tree also produces a visible pass: without it a
        // scanner that reaches no file at all (a wrong base path, an empty dir_to_array) would look
        // exactly like a successful run, because a violation is the only thing that asserts above
        // scanning the whole source tree takes clearly longer than a normal unit function,
        // so a generous timeout is used to avoid a false timeout as the codebase grows
        $test_name = $rule_msg . ' checked in ' . $files_checked . ' files';
        $t->assert_greater($test_name, 0, $files_checked, $t::TIMEOUT_LIMIT_LONG);
    }

    /**
     * check if all used classes are also included once within the same file
     * TODO Prio 2 add a child parent list and make sure that a parent never includes a child object
     *      but the child always includes the parent
     *      and make sure that all not needed deactivated includes are removed
     *
     * @param test_cleanup $t
     * @param string $base_path path name of the folder with the php scripts that should be checked
     * @return void
     */
    function php_include_tests(test_cleanup $t, string $base_path): void
    {
        $lib = new library();
        $file_array = $lib->dir_to_array($base_path);
        $code_files = $lib->array_to_path($file_array);
        $pos = 1;
        foreach ($code_files as $code_file) {
            log_debug($code_file);
            $ctrl_code = file($base_path . $code_file);
            $use_classes = $lib->php_code_use($ctrl_code);
            // the use code lines sorted by name for copy and paste to code
            $use_sorted = implode("\n", $lib->php_code_use_sorted($ctrl_code));
            // the include code lines sorted by name for copy and paste to code
            $use_converted = implode("\n", $lib->php_code_use_converted($ctrl_code));
            $include_classes = $lib->php_code_include($ctrl_code);
            foreach ($use_classes as $use) {
                $class = $use[0];
                $path = $use[1];
                if ($path != '') {
                    $found = false;
                    foreach ($include_classes as $include) {
                        $class_incl = $include[0];
                        $path_incl = $include[1];
                        if ($class == $class_incl) {
                            $path_conv = $lib->php_path_convert($path);
                            // a frontend file may include a backend class via the html_paths
                            // copy of the backend path const, which has the same const name
                            // (e.g. html_paths::MODEL_HELPER for paths::MODEL_HELPER)
                            $path_alias = str_starts_with($path_conv, 'paths::')
                                ? 'html_' . $path_conv
                                : '';
                            // a main file includes a test const class via the main paths copy
                            // of the test path, because test_paths is not loaded by the api
                            // (e.g. paths::TEST_CONST for test_paths::CONST)
                            // TODO Prio 2 remove if the main code no longer uses test names
                            $path_main = str_starts_with($path_conv, 'test_paths::')
                                ? 'paths::TEST_' . $lib->str_right_of($path_conv, 'test_paths::')
                                : '';
                            if ($path_conv == $path_incl
                                or $path_alias == $path_incl
                                or $path_main == $path_incl
                                or $path_conv == '') {
                                $found = true;
                            }
                        }
                    }
                    if (!$found) {
                        if (!in_array($path . '\\' . $class, self::PATH_NO_INCLUDE)) {
                            $sub_path = $lib->str_right_of($base_path, '../');
                            $test_name = 'includes missing in ' . $path . '\\' . $class
                                . ' in ' . $sub_path . $code_file
                                . ' (' . $pos . ' of ' . count($code_files) . ')';
                            $t->assert($test_name, '', $class);
                        }
                    }
                } else {
                    log_debug($class . ' is expected to be a PHP default library');
                }
            }
            $pos++;
        }
    }

    private function classTree(array $map): array
    {
        $root = [];
        foreach ($map as $child => $info_lst) {
            $parent = $info_lst[0];
            if ($parent == '') {
                $root[$child] = $info_lst;
            }
        }
        $tree = [];
        foreach ($root as $parent => $info_lst) {
            $description = $info_lst[2];
            $children = $this->classTreeChildren($map, $parent);
            if (count($children) == 0) {
                $tree[$parent] = $description;
            } else {
                $tree[$parent] = $children;
            }
        }
        return $tree;
    }

    private function classTreeChildren(
        array  $map,
        string $opa
    ): array|string
    {
        $children = [];
        foreach ($map as $child => $info_lst) {
            $parent = $info_lst[0];
            $description = $info_lst[2];
            if ($opa == $parent) {
                $grants = $this->classTreeChildren($map, $child);
                if (count($grants) == 0) {
                    $children[$child] = $description;
                } else {
                    $children[$child] = $grants;
                }
            }
        }
        return $children;
    }

    private function classTreeParents(array $map): array
    {
        $lst = [];
        foreach ($map as $child => $info_lst) {
            $parent = $info_lst[0];
            if ($parent == '') {
                $lst[$child] = $parent;
            }
        }
        $tree = [];
        foreach ($lst as $class => $info_lst) {
            if (is_array($info_lst)) {
                $parent = $info_lst[0];
            } else {
                $parent = $info_lst;
            }
            $tree = array_merge($tree, $this->classTreeGrants($map, $class, $parent, []));
        }
        return $tree;
    }

    private function classTreeGrants(
        array  $map,
        string $class,
        string $parent,
        array  $tree
    ): array|string
    {
        if ($parent == '') {
            // if it does not have a parent just add it to the list if not yet done
            if (!in_array($class, $tree)) {
                $tree[$class] = '';
            }
        } else {
            // if it has an opa add the family tree
            if (array_key_exists($parent, $map)) {
                $opa = $map[$parent];
                $tree[$class] = $this->classTreeGrants($map, $parent, $opa, $tree);
            } else {
                if (!in_array($class, $tree)) {
                    $tree[$class] = $parent;
                }
            }
        }
        return $tree;
    }

    private function functionTree(array $map): array
    {
        /*
        $root = [];
        foreach ($map as $child => $info_lst) {
            $parent = $info_lst[0];
            if ($parent == '') {
                $root[$child] = $info_lst;
            }
        }
        $tree = [];
        foreach ($root as $parent => $info_lst) {
            $description = $info_lst[2];
            $children = $this->classTreeChildren($map, $parent);
            if (count($children) == 0) {
                $tree[$parent] = $description;
            } else {
                $tree[$parent] = $children;
            }
        }
        */
        return $map;
    }

    /**
     * check if the functions in the classes are grouped by sections
     * if the sections of all classes are in the same order
     * and if the sections are described in the class header
     * TODO Prio 2 check that all sections have a description in the header
     * TODO Prio 2 check that the sections match the order in the header
     * TODO Prio 2 check that the header section list match the general order
     * TODO Prio 2 check that no function is in an unexpected section
     *
     * @param string $base_path path name of the folder with the php scripts that should be checked
     * @param string $obj_grp_txt nae of the object group e.g. "main backend" or "html frontend"
     * @return array with the messages where the section is missing or unexpected
     */
    function php_functions(
        string $base_path,
        string $obj_grp_txt,
        array  $only_classes = [],
        array  $except_classes = []
    ): array
    {
        $lib = new library();
        $result = [];
        $all_fnc_lst = [];
        $msg_lst = [];
        $file_array = $lib->dir_to_array($base_path);
        $code_files = $lib->array_to_path($file_array);
        // loop over the code files
        foreach ($code_files as $code_file) {
            $file_msg_lst = [];
            log_debug($code_file);
            // get the function names and the sec in the code
            $ctrl_code = file($base_path . $code_file);
            $fnc_lst = $lib->php_code_function($ctrl_code);
            $namespace = $lib->php_namespace_from_code($ctrl_code);
            $class = $lib->php_class_from_code($ctrl_code);
            $class_with = $namespace . '\\' . $class;
            $use_class = true;
            if ($only_classes != []) {
                if (!in_array($class_with, $only_classes)) {
                    $use_class = false;
                }
            }
            if ($except_classes != []) {
                if (in_array($class_with, $except_classes)) {
                    $use_class = false;
                }
            }
            if ($use_class) {
                // check the mandatory function are in the correct sec
                foreach ($fnc_lst as $fnc_row) {
                    $fnc = $fnc_row['name'];
                    $sec = $fnc_row['section'];
                    $section_expected = $lib->php_expected_function_section($fnc);
                    // if a class has more than 100 lines the functions should be grouped in sections
                    if (count($ctrl_code) > 100) {
                        if ($sec == '' and $fnc != '') {
                            $file_msg_lst[$fnc] = 'section for function ' . $fnc . ' missing in ' . $code_file;
                        }
                        // check if the function is in the expected sec
                        if ($sec != $section_expected) {
                            if ($section_expected == '') {
                                if ($sec != '') {
                                    $file_msg_lst[$fnc] = 'section for function ' . $fnc
                                        . ' not yet defined that it should be ' . $sec
                                        . ' in ' . $code_file;
                                } else {
                                    $file_msg_lst[$fnc] = 'section for function ' . $fnc
                                        . ' not yet defined' . ' in ' . $code_file;
                                }
                            } else {
                                $file_msg_lst[$fnc] = 'section for function ' . $fnc
                                    . ' is expected to be ' . $section_expected . ' in ' . $code_file;
                            }
                        }
                    }
                }
                $class_result = $this->php_check_function_order_and_merge($fnc_lst, $all_fnc_lst, $class);
                if (is_string($class_result)) {
                    $file_msg_lst['order error'] = $class_result;
                } else {
                    $all_fnc_lst = $class_result;
                }
                if ($file_msg_lst != []) {
                    $msg_lst[$class] = $file_msg_lst;
                }
            }

        }

        if ($msg_lst != []) {
            $result[$obj_grp_txt . ' errors'] = $msg_lst;
        }
        $result[$obj_grp_txt] = $all_fnc_lst;

        return $result;
    }

    private function php_check_function_order_and_merge(array $fnc_lst, array $all_fnc_lst, string $class): array|string
    {
        $lib = new library();
        $msg_lst = [];

        // generate the $all_fnc_lst format
        $sec_lst = [];
        foreach ($fnc_lst as $fnc_row) {
            $fnc = $fnc_row['name'];
            $sec = $fnc_row['section'];
            $des = $fnc_row['description'];
            $class_row = [];
            $class_row[$class] = $des;
            $sec_fnc_lst = [];
            if (array_key_exists($sec, $sec_lst)) {
                $sec_fnc_lst = $sec_lst[$sec];
                if (array_key_exists($fnc, $sec_fnc_lst)) {
                    $fnc_class_lst = $sec_fnc_lst[$fnc];
                    $fnc_class_lst[] = $class_row;
                    $sec_fnc_lst[$fnc] = $fnc_class_lst;
                } else {
                    $sec_fnc_lst[$fnc] = $class_row;
                }
            } else {
                $sec_fnc_lst[$fnc] = $class_row;
            }
            $sec_lst[$sec] = $sec_fnc_lst;
        }

        // if the target list is empty just use this list
        if ($all_fnc_lst == []) {
            $all_fnc_lst = $sec_lst;
        } else {
            // ... if not add the missing functions or report an error if tne order differs
            $prev = '';
            foreach ($fnc_lst as $fnc_row) {
                $fnc = $fnc_row['name'];
                $sec = $fnc_row['section'];
                $des = $fnc_row['description'];
                $class_row = [];
                $class_row[$class] = $des;
                if (array_key_exists($sec, $all_fnc_lst)) {
                    $sec_all_fnc_lst = $all_fnc_lst[$sec];
                    $sec_all_fnc_lst_keys = array_keys($all_fnc_lst[$sec]);
                    $sec_fnc_lst = $sec_lst[$sec];
                    $sec_fnc_lst_keys = array_keys($sec_fnc_lst);
                    if ($lib->arrayCompareOrder($sec_all_fnc_lst_keys, $sec_fnc_lst_keys)) {
                        if (in_array($fnc, $sec_all_fnc_lst_keys)) {
                            // add description in other class
                            $fnc_class_lst = $sec_all_fnc_lst[$fnc];
                            $fnc_class_lst[$class] = $des;
                            $sec_all_fnc_lst[$fnc] = $fnc_class_lst;
                        } else {
                            if (in_array($prev, $sec_all_fnc_lst_keys)) {
                                $sec_all_fnc_lst = $lib->arrayAddAfter($sec_all_fnc_lst, $class_row, $prev, $fnc);
                            } else {
                                // get first match
                                $start = array_search($fnc, $sec_fnc_lst_keys);
                                $pos = $start;
                                $found = '';
                                $len = count($sec_fnc_lst_keys);
                                while ($pos < $len and $found == '') {
                                    $s_fnc = $sec_fnc_lst_keys[$pos];
                                    if (in_array($s_fnc, $sec_all_fnc_lst_keys)) {
                                        $s_pos = array_search($s_fnc, $sec_all_fnc_lst_keys);
                                        $found = $sec_all_fnc_lst_keys[$s_pos];
                                    } else {
                                        $pos++;
                                    }
                                }
                                // if match add all function before the match
                                if ($found != '') {
                                    $to_add = [];
                                    for ($p = $start; $p < $pos; $p++) {
                                        if (array_key_exists($p, $sec_fnc_lst_keys)) {
                                            $fnc_pos = $sec_fnc_lst_keys[$p];
                                            if (array_key_exists($fnc_pos, $sec_fnc_lst)) {
                                                $to_add[$pos] = $sec_fnc_lst[$fnc_pos];
                                            } else {
                                                $msg = $fnc_pos . ' is missing in ' . implode(",", $sec_fnc_lst) . ' while adding ' . implode(",", array_keys($to_add));
                                                log_err($msg);
                                            }
                                        } else {
                                            $msg = $p . ' is missing in ' . implode(",", $sec_fnc_lst_keys) . ' while adding ' . implode(",", array_keys($to_add));
                                            log_err($msg);
                                        }
                                    }
                                    $sec_all_fnc_lst = $lib->arrayAddArrayBefore($sec_all_fnc_lst, $to_add, $found);
                                } else {
                                    $sec_all_fnc_lst = $lib->arrayAddAfter($sec_all_fnc_lst, $class_row, $prev, $fnc);
                                }
                            }
                        }
                        $all_fnc_lst[$sec] = $sec_all_fnc_lst;
                    } else {
                        $diff_txt = $lib->arrayOrderDiff($sec_fnc_lst_keys, $sec_all_fnc_lst_keys);
                        // the two compared function lists are not named, because the developer
                        // reads them in the class itself and they would flood the md report
                        $order_msg = 'order of section ' . $sec . ' has difference at ' . $diff_txt;
                        // the order of a section is checked once per function of the section,
                        // so the same message is expected several times but reported only once
                        if (!in_array($order_msg, $msg_lst)) {
                            $msg_lst[] = $order_msg;
                        }
                    }
                } else {
                    $class_row = [];
                    $class_row[$class] = $des;
                    $fnc_row = [];
                    $fnc_row[$fnc] = $class_row;
                    $all_fnc_lst[$sec] = $fnc_row;
                }
                $prev = $fnc;
            }
        }

        if ($msg_lst == []) {
            return $all_fnc_lst;
        } else {
            return implode(",", $msg_lst);
        }
    }

}