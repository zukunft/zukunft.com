<?php

/*

    test/php/utils/json_validation.php - check the import json files against the json rules
    ----------------------------------

    the checks of coding_rule_tests that judge an import json are collected here, so that
    they can be used by the coding rule test (which asserts that no file breaks a rule) and
    by test/json_validation.php (which lists every finding per file in docs/json_findings.md)

    the folders are scanned with a directory iterator and never with a list of file consts,
    so a json file added later is checked without changing any code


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

    Copyright (c) 1995-2026 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\utils;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_IMPORT . 'convert_csv.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_IMPORT . 'json_key_scan.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'files.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'ref_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::CONST . 'word_names.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files as cfg_files;
use Zukunft\ZukunftCom\main\php\cfg\import\convert_csv;
// only the name of the import class is used (::class needs no include)
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\import\json_key_scan;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\main\php\shared\const\def as shared_def;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\word_names;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;

class json_validation
{

    // the php source of a class by its name, filled by class_source on the first request
    private array $class_src = [];

    // the file of a php class by its name, filled by class_file_list on the first request
    private array $class_files = [];

    // the fields that the mapper of a section reads by the section name, filled by section_fields
    private array $sec_fld = [];

    // the name of every const that the php code uses, filled by code_const_list on the first request
    private array $code_const = [];

    // the folders with the import json files: the data of the pod and the data used for testing
    const array SCAN_PATHS = [
        'main data' => files::MESSAGE_PATH,
        'test data' => test_paths::IMPORT,
    ];

    // the folders whose json files are not zukunft.com import files, so that the import rules
    // do not apply: the files of the inconsistency tests break a rule on purpose to test the
    // import error handling and the wikidata and wikipedia caches hold the json as received from them;
    // the converted json of test_paths::IMPORT_WIKIDATA_TO_IMPORT is checked as any other file;
    // a wikipedia table and its context are the input of convert_wikipedia_table, whose words name the
    // columns of the external table, and the format test files are compared byte by byte and never imported;
    // the warning test file has the unknown section "test" on purpose, which import_tests expects as a warning
    const array SKIP_PATHS = [
        test_paths::IMPORT_INCONSISTENCY,
        test_files::IMPORT_WARNING,
        test_paths::IMPORT_WIKIDATA_CACHE,
        test_paths::IMPORT_WIKIPEDIA_CACHE,
        test_files::IMPORT_COUNTRY_ISO_WIKI,
        test_files::IMPORT_COUNTRY_ISO_CONTEXT,
        test_files::IMPORT_CURRENCY_WIKI,
        test_files::IMPORT_CURRENCY_CONTEXT,
        test_paths::RESOURCE . test_paths::IMPORT_FORMAT_TEST,
        // the converted 0.0.2 data with the old names, which import_tests checks
        test_paths::IMPORT_V002,
    ];

    // the classes that name a json file with a const, checked to tell a file that no const names
    // from one that is only missing in an import list
    const array FILE_CONST_CLASSES = [
        'files' => cfg_files::class,
        'test_files' => test_files::class,
    ];

    // the const arrays of the json files that test/test.php and test/test_full_load.php import
    // by the file name only, so that the message path is added by the importer
    const array LOAD_LISTS_MESSAGE = [
        'files::SYSTEM_DATA_FILES' => cfg_files::SYSTEM_DATA_FILES,
        'files::POD_CONFIG_FILES_DIRECT' => cfg_files::POD_CONFIG_FILES_DIRECT,
        'files::BASE_DATA_FILES' => cfg_files::BASE_DATA_FILES,
    ];

    // the const arrays of the json files that the same two scripts import by the complete path
    const array LOAD_LISTS_PATH = [
        'files::SAMPLE_VIEW_DATA_FILES' => cfg_files::SAMPLE_VIEW_DATA_FILES,
        'files::BASE_DATA_PATH_FILES' => cfg_files::BASE_DATA_PATH_FILES,
        'files::FULL_LOAD_FILES' => cfg_files::FULL_LOAD_FILES,
        'files::USE_CASE_FILES' => cfg_files::USE_CASE_FILES,
        'files::SYSTEM_DATA_APPENDED_FILES' => cfg_files::SYSTEM_DATA_APPENDED_FILES,
        'files::USE_CASE_FILES_APPENDED' => cfg_files::USE_CASE_FILES_APPENDED,
        'files::USE_CASE_FILES_AFTER_XBRL' => cfg_files::USE_CASE_FILES_AFTER_XBRL,
        'test_files::TEST_DATA_FILES' => test_files::TEST_DATA_FILES,
        'test_files::TEST_DATA_FILES_DIRECT' => test_files::TEST_DATA_FILES_DIRECT,
        'test_files::TEST_DATA_FILES_NOT_REVIEWED' => test_files::TEST_DATA_FILES_NOT_REVIEWED,
    ];

    // the qualifier that only repeats the default, see docs/llm/json_structure.md
    const string MEASURED_VALUE = 'measured value';

    // the max length of a lower case word that can be part of a proper noun e.g. "and" or "de"
    const int CONNECTOR_LENGTH = 3;

    // the max length of the sample of a finding, so that one finding stays on one report line
    // this limit is for the report only: a comparison always uses the complete value
    const int SAMPLE_LENGTH = 120;

    // the sample of a finding is shown as it stands in the file, so no \u and no \/ escaping,
    // because the reader searches the file for the text that the finding shows
    const int SAMPLE_ENCODING = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

    // the check names used as the section names of the report
    const string CHK_SYNTAX = 'not a valid json';
    const string CHK_KEY_DOUBLE = 'key used twice in one object';
    const string CHK_MEASURED = 'measured value qualifier';
    const string CHK_SOURCE = 'value without a valid source';
    // the reasons of a value source finding, the first part of the finding key
    const string SOURCE_MISSING = 'no source';
    const string SOURCE_NOT_IN_FILE = 'source not defined in the file';
    // a value with one of these phrases is an own estimate, the output of a model or a formula, a
    // setting of an input field or states the uncertainty of another value, so it is not measured
    // data and needs no source; a range factor cannot carry "assumed", because the range formula
    // selects its target by that word
    const array SOURCE_EXEMPT_PHRASES = [
        words::ASSUMED,
        words::MODELLED,
        words::CALCULATED,
        words::CONFIDENCE,
        triples::PROBABILITY_RANGE_FACTOR,
        triples::FIELD_LIMIT_DOWN,
        triples::FIELD_LIMIT_UP,
        triples::FIELD_STEP,
        // a setting of how a page shows its numbers is no measured value
        triples::CALCULATOR_DECIMALS,
        triples::CALCULATOR_RESULT_WIDTH,
    ];
    const string CHK_NUMBER_TYPE = 'value with more than one measure unit, percent or factor phrase';
    // the phrase types that say how a number is stated, so a value has only one phrase of them
    const array NUMBER_TYPES = [phrase_types::MEASURE, phrase_types::PERCENT, phrase_types::FACTOR];
    // the sections whose entries name a number by its "words"
    const array NUMBER_SECTIONS = [
        json_fields::VALUES,
        json_fields::RESULTS,
        json_fields::CALC_VALIDATION,
    ];
    const string CHK_VERB = 'verb not defined';
    const string CHK_FIELD = 'field not read by the import';
    const string CHK_WORD_SPACE = 'word with a space';
    const string CHK_WORD_COMBINED = 'word combined of other words';
    // a hyphen joins two words like a space e.g. smoke-free
    const string WORD_HYPHEN = '-';
    // a slash, a middle dot and a dot operator join the symbols of a unit, which is the symbol of its triple, so they
    // join also upper case parts e.g. CHF/MWh, where a hyphen would be part of a proper noun
    const array WORD_JOIN_SYMBOLS = ['/', '·', '⋅'];
    // an abbreviated part of a name e.g. St. of St. Gallen or S.A. of Nestlé S.A., which is a word of its own
    const string WORD_ABBREVIATION_PATTERN = '/^([A-Z][a-z]{0,3}\.)+$/';
    // a proper noun of letters only, whose parts may all be known words e.g. South Africa
    const string WORD_PROPER_PLAIN_PATTERN = '/^[A-Za-z ]+$/';
    // a number, a date or a range whose parts a hyphen joins e.g. 2024-12-31, which is no composition of words
    const string WORD_NUMBER_PATTERN = '/^[0-9.\-]+$/';
    // a number followed by a letter joins two words e.g. CO2eq of CO2 and eq
    const string WORD_DIGIT_LETTER_PATTERN = '/[0-9][A-Za-z]/';
    // an ISIN: the country code, nine letters or digits and the check digit, which is an external key
    const string WORD_ISIN_PATTERN = '/^[A-Z]{2}[A-Z0-9]{9}[0-9]$/';
    // a letter of an ISIN counts as a number from 10 for A, so its char code minus this offset
    const int ISIN_LETTER_OFFSET = 55;
    // a name of letters and numbers only, whose parts the case and the numbers separate
    const string WORD_PLAIN_PATTERN = '/^[A-Za-z0-9]+$/';
    // the parts of a name by its case and its numbers e.g. CHF, Per and Share of CHFPerShare
    const string WORD_PART_PATTERN = '/[A-Z]+(?=[A-Z][a-z])|[A-Z]?[a-z]+|[A-Z]+|[0-9]+/';
    // a line of the exceptions file that starts with this char explains the names below it
    const string WORD_EXCEPTION_COMMENT = '#';
    // the verbs that define a meaning of a word or a symbol or say what the symbol itself is e.g. "ETH is a ISO 3166
    // Alpha-3 code", which link the word itself (bare_meaning_hits)
    const array MEANING_VERBS = [
        verbs::MUST_BE_ONE_OF_NAME,
        verbs::SYMBOL_NAME,
        verbs::CAN_BE_SYMBOL_NAME,
        verbs::IS_NAME
    ];
    const string CHK_MANDATORY_VALUE = 'child without a value that the add view asks for';
    // the verbs that make a phrase a child of a phrase, which is a row of its table e.g. "populism is a global problem"
    const array CHILD_VERBS = [verbs::IS_NAME, verbs::CAN_BE_NAME];
    const string CHK_FORWARD = 'triple uses a phrase that is defined later';
    const string CHK_TRIPLE_KEY = 'triple key used twice';
    const string CHK_NAME_DOUBLE = 'phrase name defined twice';
    const string CHK_CROSS_NAME = 'triple name with different keys across the main data';
    const string CHK_CROSS_KEY = 'triple key with different names across the main data';
    const string CHK_CROSS_DESC = 'description differs across the main data';
    const string CHK_CROSS_SOURCE = 'source with different links across the main data';
    // the fields of a source that link to the publication and must be the same in every file
    const array SOURCE_LINK_FIELDS = [json_fields::URL, json_fields::DOI];
    const string CHK_TRL_DIFF = 'translation differs across the main data';
    const string CHK_TRL_REPEAT = 'translation given by more than one file';
    const string CHK_TRL_CLASH = 'name of two objects in one language';
    const string CHK_TRL_MISSING = 'translation missing in a main language';
    // the texts of a translation that the translation checks compare (docs/llm/json_structure.md "Translations")
    const array TRL_FIELDS = [json_fields::NAME, json_fields::DESCRIPTION];
    // the keys of an object of the translation checks: its home, the first file that declares it, true if it shows its
    // English name in a language without translation, true if one of its files gives an English description, and per
    // language and field the files of each text
    const string OBJ_HOME = 'home';
    const string OBJ_PLAIN = 'plain';
    const string OBJ_DESC = 'description';
    const string OBJ_TEXTS = 'texts';
    // the English name of a group, which is identified by its phrases and not by its name
    const string OBJ_NAME = 'name';
    // in front of the phrases of a value in a finding of the missing translations
    const string SPACE_VALUE = 'value';
    // in front of the name of two groups in a finding of the translated names
    const string SPACE_GROUP = 'group';
    // the objects named per home file in the finding of the missing translations, because the file has thousands
    const int MISSING_SAMPLES = 3;
    // in front of the home file of the object in a finding of the translation checks
    const string HOME_FILE_TEXT = '; home ';
    // the import lists of the main data in the order of the db setup (sql_db::setup_db) and of the full load, so that
    // the first file that declares an object is its home (docs/llm/json_structure.md "The home file is the one imported
    // first"); a file of no list is imported last if at all
    const array IMPORT_ORDER = [
        cfg_files::SYSTEM_DATA_FILES,
        cfg_files::SAMPLE_VIEW_DATA_FILES,
        cfg_files::POD_CONFIG_FILES_DIRECT,
        cfg_files::USE_CASE_FILES,
        cfg_files::SYSTEM_DATA_APPENDED_FILES,
        cfg_files::USE_CASE_FILES_APPENDED,
        [cfg_files::XBRL_ABB_2013_FILE],
        cfg_files::USE_CASE_FILES_AFTER_XBRL,
        cfg_files::BASE_DATA_FILES,
        cfg_files::BASE_DATA_PATH_FILES,
        cfg_files::FULL_LOAD_FILES,
    ];
    const string CHK_CMP_PHRASE = 'component uses a phrase that no main data file defines';
    const string CHK_NOT_LOADED = 'json file that neither an import nor a test reads';
    const string CHK_SECTION = 'import section not covered by this check';
    const string CHK_VERSION = 'format version';

    // the name of the report part of the findings about the check itself, which belong to no
    // scanned folder, because they are about the php code and not about a json file
    const string SEC_CHECK = 'the import code';

    // the fields of a component that name a phrase, checked because an undefined name here
    // selects nothing and the component shows an empty table
    const array COMPONENT_PHRASE_FIELDS = [
        json_fields::ROW,
        json_fields::COLUMN,
        json_fields::COLUMN2,
    ];

    // the finding of a file whose top level is a list, so that the import reads nothing at all
    const string TOP_LEVEL_NO_OBJECT = 'top level: a json list and not an import object';

    // the top level lists whose entries the import merges by name, mapped to the namespace of
    // that name: a word and a triple are one phrase, while a source, a formula, a view and a
    // component each live in their own namespace, so the same name there is another database row
    const array NAMED_SECTIONS = [
        json_fields::WORDS => 'phrase',
        json_fields::TRIPLES => 'phrase',
        json_fields::SOURCES => 'source',
        json_fields::FORMULAS => 'formula',
        json_fields::VIEWS => 'view',
        json_fields::COMPONENTS => 'component',
    ];

    // the top level keys that are not a list of objects, so that they have no entry fields
    const array TOP_LEVEL_FIELDS = [
        json_fields::VERSION,
        json_fields::DATA_VERSION,
        json_fields::POD,
        json_fields::TIME,
        json_fields::SELECTION,
        json_fields::DESCRIPTION,
        json_fields::USER_NAME,
    ];

    // the class whose import mapper reads the entries of a top level list, so that the allowed
    // fields are the fields that this class and its parents really read: the field list is never
    // written down here, because a copy of it would silently age with the next mapper change
    // (see mapper_fields); an empty class name is a section whose entries are no objects e.g.
    // the names of json_fields::WORD_LIST
    const array SECTION_MAPPER = [
        json_fields::USERS => 'user',
        json_fields::LIST_VERBS => 'verb',
        json_fields::WORDS => 'word',
        json_fields::WORD_LIST => '',
        json_fields::TRIPLES => 'triple',
        json_fields::FORMULAS => 'formula',
        json_fields::SOURCES => 'source',
        json_fields::REFS => 'ref',
        json_fields::REFERENCES => 'ref',
        json_fields::PHRASE_VALUES => '',
        json_fields::VALUES => 'value',
        json_fields::VALUE_LIST => 'value_list',
        json_fields::VIEWS => 'view',
        json_fields::VIEW_RELATIONS => 'view_relation',
        json_fields::COMPONENTS => 'component',
        json_fields::CALC_VALIDATION => 'result',
        json_fields::RESULTS => 'result',
        json_fields::VIEW_VALIDATION => 'view',
        json_fields::IP_BLACKLIST => 'ip_range',
    ];

    // the functions that read the fields of one entry of a top level list, so that a field that
    // only import_obj reads (e.g. the name forms of a verb) is allowed as well
    const array MAPPER_FUNCTIONS = ['import_mapper', 'import_obj'];

    // the prefix of the const of a database field name, which a mapper uses as a json key too
    const string DB_FIELD_PREFIX = 'FLD_';

    // the folders with the php classes that the mappers use, scanned to read their source
    const array CLASS_PATHS = [paths::MODEL, paths::SHARED];

    // the folders with the php code that may name a json file, scanned for the const usages
    const array CODE_PATHS = [paths::PHP_LIB, TEST_PHP_PATH];

    // the file that only lists the file consts, so a const named there is not yet a usage
    const string FILE_CONST_FILE = 'const' . DIRECTORY_SEPARATOR . 'files.php';

    // the fields that a section may use although no mapper stores them yet, so that the todo is
    // in the code of the field and not a finding repeated for every file
    const array SECTION_FIELDS_EXTRA = [
        // see the TODO Prio 2 of json_fields::AUTHOR
        json_fields::SOURCES => [
            json_fields::AUTHOR, json_fields::PUBLISHER, json_fields::PUBLISH_DATE
        ],
        // see the TODO Prio 2 at the end of formula_map::import_mapper
        json_fields::FORMULAS => [
            json_fields::REFS
        ],
        // a view-validation entry is a page url plus the expected markdown (see
        // docs/llm/json_views.md) and not a view, but the import still maps it with
        // view::import_obj, so the two documented fields are allowed until the two TODOs
        // of the view-validation branch of import::put are done
        json_fields::VIEW_VALIDATION => [
            json_fields::URL, json_fields::RESULT
        ],
    ];


    /*
     * report
     */

    /**
     * build the markdown report of all findings of all import json files
     *
     * @param bool $update true to write the format version and the data version into the files
     *                     that have no other finding, false to only report what would change
     * @return string the markdown content for docs/json_findings.md
     */
    function md(bool $update = false): string
    {
        $find_lst = $this->findings($update);
        $file_cnt = 0;
        foreach (self::SCAN_PATHS as $path) {
            $file_cnt += count($this->json_file_list($path));
        }

        $md_txt = '# Json findings' . "\n";
        $md_txt .= "\n";
        $md_txt .= 'generated by test/json_validation.php - do not edit manually' . "\n";
        $md_txt .= "\n";
        $md_txt .= 'the import json rules are described in docs/llm/json_structure.md;'
            . ' the checks are the same as in coding_rule_tests, but listed per file here' . "\n";
        $md_txt .= "\n";
        $md_txt .= $file_cnt . ' json files checked, '
            . $this->hit_count($find_lst) . ' findings'
            . ' (' . implode(' and ', self::SKIP_PATHS) . ' are not checked, because these files'
            . ' are no zukunft.com import json or break a rule on purpose)' . "\n";

        $md_txt .= $this->section_md(self::CHK_SYNTAX, $find_lst,
            'a file that cannot be decoded is skipped by every other check,'
            . ' so it is imported as an empty message without any warning');
        $md_txt .= $this->section_md(self::CHK_KEY_DOUBLE, $find_lst,
            'json_decode keeps only the last of two equal keys of an object without any warning, so the value'
            . ' of the first key is lost e.g. a translation of the same language; the import refuses such a file'
            . ' (import_file::has_unique_keys); each line names the object as a path from the top level ($),'
            . ' the key and the line of its second use');
        $md_txt .= $this->section_md(self::CHK_MEASURED, $find_lst,
            'every value is assumed to be measured, so the qualifier only repeats the default'
            . ' while it lengthens the phrase group and needs a word or triple in every file'
            . ' that borrows it; only the deviation, the word "assumed", is worth recording');
        $md_txt .= $this->section_md(self::CHK_SOURCE, $find_lst,
            'a measured value names the source it is taken from, so that a reader can check it;'
            . ' a value with one of the phrases "' . implode('", "', self::SOURCE_EXEMPT_PHRASES) . '"'
            . ' is an own estimate, the output of a model or a formula, a setting of an input field or assesses'
            . ' the uncertainty of another value and needs none, like a value with a keyword of a table'
            . ' definition e.g. "' . triples::SYSTEM_ROW_LIMIT . '", which is a setting of the table, or a value'
            . ' template of a csv format, whose number convert_csv multiplies with a cell and writes with the'
            . ' source of the csv;'
            . ' the import resolves the source by its name within the file only (import_mapper'
            . ' reads the data object of the file), so a source that the file does not define in'
            . ' its "sources" section is reported as missing on import; the list shows the values'
            . ' that still need their source');
        $md_txt .= $this->section_md(self::CHK_NUMBER_TYPE, $find_lst,
            'a phrase of the type "' . implode('", "', self::NUMBER_TYPES) . '" says how the number'
            . ' is stated and is shown as the unit or the symbol behind it, so a value, a result'
            . ' or a calc-validation entry has only one of them; if more than one is needed, the'
            . ' combination is one triple that carries the one type e.g. "USD per tonne" (see'
            . ' docs/llm/json_structure.md); the type of a phrase is taken from the file itself'
            . ' or from the main data file that defines it; each line names the section, the'
            . ' phrases of these types and the words of the entry');
        $md_txt .= $this->section_md(self::CHK_VERB, $find_lst,
            'the import resolves a verb by an exact name match and creates the verb when the name'
            . ' is unknown (see triple::import_mapper), so a typo silently grows the shared verb'
            . ' vocabulary; a file may propose its own verb in its "verbs" section');
        $md_txt .= $this->section_md(self::CHK_FIELD, $find_lst,
            'each top level section has its own import mapper that reads a field by its'
            . ' json_fields const, so a field that the mapper of that section does not read is'
            . ' silently dropped: the data of the field is never imported and nothing is'
            . ' reported, because a key that is not read is simply not looked at; the section'
            . ' decides, so "description" is read for a word and dropped for a value; the allowed'
            . ' fields are read out of the php source of the mapper and of its parents, so this'
            . ' list never ages; checked are the top level keys and the keys of the entries of a'
            . ' top level list. a finding does not say that the file is wrong: where the export'
            . ' writes the field (e.g. "row" and "column" of a component), the file is right and'
            . ' the mapper is the side that does not read it yet');
        $md_txt .= $this->section_md(self::CHK_WORD_SPACE, $find_lst,
            'a word is the smallest reusable unit of meaning, so a name with a space usually'
            . ' hides a composition that belongs in a triple: define the single word atoms and'
            . ' join them e.g. {from: "textbook", verb: "of", to: "economics"}; an external'
            . ' proper noun (Burkina Faso) keeps its space and is not listed here, like the label of a wikidata item'
            . ' (pound sterling with the ref Q25224), a test word (System Test Word only translated) and a percent'
            . ' typed word (percent per year), because a percent typed triple is a ratio unit, which is never shown'
            . ' times 100;'
            . ' an abbreviation (St. Gallen) is a word of its own, so its name is listed;'
            . ' a hyphen (smoke-free, pre-carriage, half-life), a slash or a dot of a unit (CHF/MWh) or a number'
            . ' followed by letters (CO2eq) joins two words like a space, except a hyphen in a proper noun'
            . ' (Guinea-Bissau) or in a number or date (2024-12-31); a unit symbol, an external key and an acronym of '
            . basename(test_files::JSON_WORD_JOIN_EXCEPTIONS) . ' are accepted');
        $md_txt .= $this->section_md(self::CHK_WORD_COMBINED, $find_lst,
            'a word whose parts by case and number are all known words or verbs e.g. CHFPerShare of CHF, per and'
            . ' share, and a proper noun whose parts are all known words e.g. South Africa, is a composition that'
            . ' belongs in a triple like a word with a space; a name of '
            . basename(test_files::JSON_WORD_JOIN_EXCEPTIONS) . ' e.g. the unit symbol kWh is accepted');
        $md_txt .= $this->section_md(self::CHK_FORWARD, $find_lst,
            'the import resolves the from and the to of a triple against the phrases known at'
            . ' that point of the file, so a building block that stands below its user is not'
            . ' found: the triple gets the phrase id 0, is reported as incomplete and the whole'
            . ' file is dropped; move the building block in front of its first user');
        $md_txt .= $this->section_md(self::CHK_TRIPLE_KEY, $find_lst,
            'two triples with the same from, verb and to get the same database key, so the'
            . ' second insert fails with a database duplicate key error that only names the ids;'
            . ' if two concepts share the key, add a building block triple in between'
            . ' (docs/llm/json_structure.md "from/verb/to is unique within an import")');
        $md_txt .= $this->section_md(self::CHK_NAME_DOUBLE, $find_lst,
            'a word and a triple must never share a name and a name must be defined only once,'
            . ' because the import resolves a phrase by its name, so the second definition is'
            . ' either dropped or replaces the first one silently');
        $md_txt .= $this->section_md(self::CHK_CROSS_NAME, $find_lst,
            'the main data files are imported into the same pod, so a triple name that maps to'
            . ' different from/verb/to keys in two files is one database row fought over by two'
            . ' concepts: the import of the later file cannot create its triple, the phrase id'
            . ' stays 0 and the insert fails with a database duplicate key error');
        $md_txt .= $this->section_md(self::CHK_CROSS_KEY, $find_lst,
            'the same from/verb/to key must have the same name in every main data file, because'
            . ' the key is unique in the database, so the second name cannot be created; a'
            . ' triple without a name is not compared, because it takes the existing name');
        $md_txt .= $this->section_md(self::CHK_CROSS_DESC, $find_lst,
            'the import merges an object by its name, so the second file describes the row that'
            . ' the first file has created: a system import runs with no_upd, compares the two'
            . ' descriptions and stops the whole file with "description is ... instead of ...";'
            . ' the description belongs in the home file (the one imported first, see'
            . ' docs/llm/json_structure.md) and every other file repeats the name without it');
        $md_txt .= $this->section_md(self::CHK_TRL_DIFF, $find_lst,
            'the import merges an object by its name, so two files that give one object another name or description'
            . ' in a language leave it to the import order which text the pod shows; the translation belongs in the'
            . ' home file of the object (the one imported first, see docs/llm/json_structure.md), which each line'
            . ' names behind the texts and their files, and every other file repeats the object without it');
        $md_txt .= $this->section_md(self::CHK_TRL_REPEAT, $find_lst,
            'a translation that more than one file gives has to be changed in each of them, and a change of only one'
            . ' turns the copies into differing translations; keep it only in the home file of the object, which'
            . ' each line names behind the files, also if the home file does not have it yet');
        $md_txt .= $this->section_md(self::CHK_TRL_CLASH, $find_lst,
            'a name is unique within its language like the English name within its namespace (a word and a triple'
            . ' are one phrase, the groups named by a value are a namespace of their own), so the import refuses'
            . ' a translated name that another object already has in the language with "already has this name" and the'
            . ' import of its file fails, and if the other object comes later, a page in the language shows two objects'
            . ' with one name; an object without a translation shows its English name in the'
            . ' language, while a triple without an explicit name is not compared, because its name in a language is'
            . ' generated from the translated from and to and the verb; the names are compared as they are, and the'
            . ' words of config.yaml are no json file, so a clash with them is not found here');
        $md_txt .= $this->section_md(self::CHK_TRL_MISSING, $find_lst,
            'the json data is translated into the main languages besides English (' . implode(', ', languages::DATA_LANGUAGES)
            . '), the languages of the start pages, and an object without a translation shows its English name or'
            . ' description in a language; each line names a home file, the objects of the file that miss the name or,'
            . ' if one of their files gives an English description, the description in at least one of these'
            . ' languages, the number per language and the first ' . self::MISSING_SAMPLES . ' of them; a triple'
            . ' without an explicit name needs only the description, because its name in a language is generated, and'
            . ' a value, which is named by its phrases, is listed only for its description');
        $md_txt .= $this->section_md(self::CHK_CROSS_SOURCE, $find_lst,
            'the import merges a source by its name, so a second url or doi for the same name'
            . ' is either rejected by the system import (no_upd) or silently replaces the first'
            . ' link, and the values of the first file then point to a publication they are not'
            . ' taken from; give the second publication its own source name or use the same link');
        $md_txt .= $this->section_md(self::CHK_CMP_PHRASE, $find_lst,
            'a component selects its rows and columns by the phrase name, so a name that no file'
            . ' of the pod defines can never be resolved and the component stays empty; define'
            . ' the phrase in the file of the component (see docs/llm/json_structure.md) or use'
            . ' the name of the phrase that is meant');
        $md_txt .= $this->section_md(self::CHK_NOT_LOADED, $find_lst,
            'a json file is read either by the import, which loads the files of the const arrays'
            . ' of test/test.php and test/test_full_load.php (' . $this->load_list_names()
            . '), or by a single test that names its const itself (e.g. import_write_tests uses'
            . ' test_files::IMPORT_WORDS); a file that neither names is dead weight, because'
            . ' nothing ever reads it: add it to the matching list, use it in a test or delete it');
        $md_txt .= $this->section_md(self::CHK_SECTION, $find_lst,
            'the field check reads the allowed fields out of the mapper of the section, so it'
            . ' needs to know the mapper class of every top level key that the import reads:'
            . ' a section that is missing here is checked against no field at all and a mapper'
            . ' class that has been renamed would report every field of that section');
        $md_txt .= $this->section_md(self::CHK_VERSION, $find_lst,
            '"version" is the version of the json format and not of the data, so it is matched'
            . ' against def::PRG_VERSION ("' . def::PRG_VERSION . '"); a file that is behind is'
            . ' raised to it, a file that is ahead is only reported, because its data may need a'
            . ' newer program; the data version is the version of the content of the file and is'
            . ' raised by the author with every data change');
        return $md_txt;
    }

    /**
     * check every json file of the scanned folders
     *
     * @param bool $update true to write the version fields of the files without another finding
     * @return array map of the check name and the scanned folder to the sorted findings, so that
     *               the folder is named once in the report and not in front of every file
     */
    function findings(bool $update = false): array
    {
        $result = [];
        $exceptions = $this->word_exceptions();
        foreach (self::SCAN_PATHS as $sec => $path) {
            foreach ($this->json_file_list($path) as $file_path) {
                $this->check_file($sec, $file_path, $exceptions, $result, $update);
            }
        }
        $this->cross_file_hits($result);
        $this->cross_description_hits($result);
        $this->cross_translation_hits($result);
        $this->cross_source_hits($result);
        $this->cross_number_type_hits($result);
        $this->cross_word_combined_hits($exceptions, $result);
        $this->cross_mandatory_value_hits($result);
        $this->component_phrase_hits($result);
        $this->section_check_hits($result);
        foreach ($result as $chk => $sec_lst) {
            foreach ($sec_lst as $sec => $hits) {
                sort($hits);
                $result[$chk][$sec] = $hits;
            }
        }
        return $result;
    }

    /**
     * check that the main data files agree on the triple names and keys
     *
     * only the main data, because these files are all imported into the same pod, while the
     * test data contains alternative versions of the same scenario on purpose
     *
     * @param array $find_lst (in/out) map of the check name and the folder to the findings
     * @return void
     */
    private function cross_file_hits(array &$find_lst): void
    {
        $sec = array_key_first(self::SCAN_PATHS);
        $name_keys = [];
        $key_names = [];
        foreach ($this->json_file_list(self::SCAN_PATHS[$sec]) as $file_path) {
            $json_array = json_decode(file_get_contents($file_path), true);
            if (is_array($json_array)) {
                foreach ($json_array[json_fields::TRIPLES] ?? [] as $trp) {
                    if (is_array($trp)) {
                        $key = '"' . ($trp[json_fields::EX_FROM] ?? '') . '" "'
                            . ($trp[json_fields::EX_VERB] ?? '') . '" "'
                            . ($trp[json_fields::EX_TO] ?? '') . '"';
                        $name_keys[$this->triple_name($trp)][$key] = basename($file_path);
                        // only an explicit name is a naming claim: a triple without a name
                        // simply takes the name that the key already has on import
                        $name = $trp[json_fields::NAME] ?? '';
                        if ($name != '') {
                            $key_names[$key][$name] = basename($file_path);
                        }
                    }
                }
            }
        }
        foreach ($name_keys as $name => $keys) {
            if (count($keys) > 1) {
                $dsp = [];
                foreach ($keys as $key => $file) {
                    $dsp[] = $key . ' (' . $file . ')';
                }
                $find_lst[self::CHK_CROSS_NAME][$sec][] = '"' . $name . '" - ' . implode(' vs ', $dsp);
            }
        }
        foreach ($key_names as $key => $names) {
            if (count($names) > 1) {
                $dsp = [];
                foreach ($names as $name => $file) {
                    $dsp[] = '"' . $name . '" (' . $file . ')';
                }
                $find_lst[self::CHK_CROSS_KEY][$sec][] = $key . ' - ' . implode(' vs ', $dsp);
            }
        }
    }

    /**
     * check that the main data files agree on the description of a name
     *
     * only the main data, because these files are all imported into the same pod, while the
     * test data contains alternative versions of the same scenario on purpose
     *
     * @param array $find_lst (in/out) map of the check name and the folder to the findings
     * @return void
     */
    private function cross_description_hits(array &$find_lst): void
    {
        $sec = array_key_first(self::SCAN_PATHS);
        $name_desc = [];
        foreach ($this->json_file_list(self::SCAN_PATHS[$sec]) as $file_path) {
            $json_array = json_decode(file_get_contents($file_path), true);
            if (is_array($json_array)) {
                $this->description_by_name($json_array, basename($file_path), $name_desc);
            }
        }
        foreach ($name_desc as $space => $space_lst) {
            foreach ($space_lst as $name => $desc_lst) {
                if (count($desc_lst) > 1) {
                    $dsp = [];
                    foreach ($desc_lst as $desc => $file) {
                        $dsp[] = '"' . $this->cut($desc) . '" (' . $file . ')';
                    }
                    $find_lst[self::CHK_CROSS_DESC][$sec][] = $space . ' "' . $name . '" - '
                        . implode(' vs ', $dsp);
                }
            }
        }
    }

    /**
     * check that the main data gives each translation once and the same, that no two objects have the same name
     * in a language and which objects miss a translation in a main language
     *
     * only the main data, because these files are all imported into the same pod, while the
     * test data contains alternative versions of the same scenario on purpose
     *
     * @param array $find_lst (in/out) map of the check name and the folder to the findings
     * @return void
     */
    private function cross_translation_hits(array &$find_lst): void
    {
        $sec = array_key_first(self::SCAN_PATHS);
        $json_by_file = [];
        foreach ($this->main_files_in_import_order() as $file_path) {
            $json_array = json_decode(file_get_contents($file_path), true);
            // the path below the message folder, so that two files with the same name in two folders stay apart
            $file_name = substr($file_path, strlen(files::MESSAGE_PATH));
            if (is_array($json_array)) {
                $json_by_file[$file_name] = $json_array;
            }
        }
        foreach ($this->translation_hits($json_by_file) as $chk => $hits) {
            foreach ($hits as $hit) {
                $find_lst[$chk][$sec][] = $hit;
            }
        }
    }

    /**
     * @param array $json_by_file map of the file name to the decoded json file in the order of the import, so that the
     *                            first file that declares an object is its home
     * @return array map of the check e.g. self::CHK_TRL_DIFF to its findings: the translations that two files give
     *               differently, the ones that more than one file gives, the names that two objects have in a language
     *               and per home file the objects and the described values without a translation in a main language
     */
    function translation_hits(array $json_by_file): array
    {
        $obj_lst = [];
        $val_lst = [];
        $grp_lst = [];
        foreach ($json_by_file as $file_name => $json_array) {
            $this->add_translations($json_array, (string)$file_name, $obj_lst);
            $this->add_value_translations($json_array, (string)$file_name, $val_lst);
            $this->add_group_names($json_array, (string)$file_name, $grp_lst);
        }
        $result = [
            self::CHK_TRL_DIFF => $this->translation_diff_hits($obj_lst),
            self::CHK_TRL_REPEAT => $this->translation_repeat_hits($obj_lst),
            self::CHK_TRL_CLASH => $this->translation_clash_hits($obj_lst + $grp_lst),
            self::CHK_TRL_MISSING => $this->translation_missing_hits($obj_lst + $val_lst),
        ];
        return $result;
    }

    /**
     * a value is named by its phrases, so only its description can miss a translation; the name that a value gives its
     * group is collected by add_group_names
     *
     * @param array $json_array a decoded json file of the main data
     * @param string $file_name the name of the file for the findings
     * @param array $val_lst (in/out) the values with an English description like the objects of add_translations
     * @return void
     */
    private function add_value_translations(array $json_array, string $file_name, array &$val_lst): void
    {
        foreach ($json_array[json_fields::VALUES] ?? [] as $entry) {
            $desc = is_array($entry) ? ($entry[json_fields::DESCRIPTION] ?? '') : '';
            if (is_string($desc) and trim($desc) != '') {
                $phr_names = (array)($entry[json_fields::WORDS] ?? []);
                // the order of the phrases does not matter for the group
                sort($phr_names);
                $name = implode(', ', $phr_names);
                $val_lst[self::SPACE_VALUE][$name] ??= [
                    self::OBJ_HOME => $file_name,
                    self::OBJ_PLAIN => false,
                    self::OBJ_DESC => true,
                    self::OBJ_TEXTS => []
                ];
                $this->add_translation_texts($entry, $file_name, $val_lst[self::SPACE_VALUE][$name]);
            }
        }
    }

    /**
     * the name of a value is the name of its group, which is unique within its language
     *
     * @param array $json_array a decoded json file of the main data
     * @param string $file_name the name of the file for the findings
     * @param array $grp_lst (in/out) the groups with a name in any language like the objects of add_translations
     * @return void
     */
    private function add_group_names(array $json_array, string $file_name, array &$grp_lst): void
    {
        foreach ($json_array[json_fields::VALUES] ?? [] as $entry) {
            $name = is_array($entry) ? $this->translation_text($entry, json_fields::NAME) : '';
            $has_trl = (is_array($entry)
                and array_filter(array_column($this->translation_list($entry), json_fields::NAME)) != []);
            if ($name != '' or $has_trl) {
                $phr_names = (array)($entry[json_fields::WORDS] ?? []);
                // the order of the phrases does not matter for the group
                sort($phr_names);
                $key = implode(', ', $phr_names);
                $grp_lst[self::SPACE_GROUP][$key] ??= [
                    self::OBJ_HOME => $file_name,
                    self::OBJ_PLAIN => false,
                    self::OBJ_DESC => false,
                    self::OBJ_TEXTS => []
                ];
                // without any English name the group shows a generated name in a language
                if ($name != '') {
                    $grp_lst[self::SPACE_GROUP][$key][self::OBJ_PLAIN] = true;
                    $grp_lst[self::SPACE_GROUP][$key][self::OBJ_NAME] = $name;
                }
                $this->add_translation_texts($entry, $file_name, $grp_lst[self::SPACE_GROUP][$key]);
            }
        }
    }

    /**
     * @param array $json_array a decoded json file of the main data
     * @param string $file_name the name of the file for the findings
     * @param array $obj_lst (in/out) per namespace and name of an object its home, whether it shows its English name
     *                       in a language without translation and its texts per language and field (OBJ_* keys)
     * @return void
     */
    private function add_translations(array $json_array, string $file_name, array &$obj_lst): void
    {
        foreach (self::NAMED_SECTIONS as $sec_name => $space) {
            foreach ($json_array[$sec_name] ?? [] as $entry) {
                $name = is_array($entry) ? $this->entry_name($sec_name, $entry) : '';
                if ($name != '') {
                    $obj_lst[$space][$name] ??= $this->translation_object($sec_name, $entry, $file_name);
                    $this->add_translation_texts($entry, $file_name, $obj_lst[$space][$name]);
                }
            }
        }
    }

    /**
     * @param string $sec_name the top level list of the entry e.g. json_fields::TRIPLES
     * @param array $entry a named object of a json file e.g. a word
     * @return string the name by which the import merges the object, of a triple without a name its from, verb and to
     */
    private function entry_name(string $sec_name, array $entry): string
    {
        $result = (string)($entry[json_fields::NAME] ?? '');
        if ($sec_name == json_fields::TRIPLES) {
            $result = $this->triple_name($entry);
        }
        return $result;
    }

    /**
     * @param string $sec_name the top level list of the entry e.g. json_fields::TRIPLES
     * @param array $entry the first declaration of the object in import order
     * @param string $file_name the file of the declaration, which is the home of the object
     * @return array the object of the translation checks without texts
     */
    private function translation_object(string $sec_name, array $entry, string $file_name): array
    {
        // the name of a triple without an explicit name is generated in a language from the translated from and to
        $explicit_name = $entry[json_fields::NAME] ?? '';
        $generated = ($sec_name == json_fields::TRIPLES and $explicit_name == '');
        $result = [
            self::OBJ_HOME => $file_name,
            self::OBJ_PLAIN => !$generated,
            self::OBJ_DESC => false,
            self::OBJ_TEXTS => []
        ];
        return $result;
    }

    /**
     * @param array $entry a named object of a json file e.g. a word
     * @param string $file_name the name of the file for the findings
     * @param array $obj (in/out) the object of the translation checks that gets the texts of the entry
     * @return void
     */
    private function add_translation_texts(array $entry, string $file_name, array &$obj): void
    {
        // a description is missing in a language only if a file gives the English one, also a later file
        $desc = $entry[json_fields::DESCRIPTION] ?? '';
        if (is_string($desc) and trim($desc) != '') {
            $obj[self::OBJ_DESC] = true;
        }
        foreach ($this->translation_list($entry) as $lan => $trl) {
            foreach (self::TRL_FIELDS as $field) {
                $text = $this->translation_text($trl, $field);
                // the file as key, because an object declared twice in one file is no second file
                if ($text != '') {
                    $obj[self::OBJ_TEXTS][$lan][$field][$text][$file_name] = true;
                }
            }
        }
    }

    /**
     * @param array $entry a named object of a json file e.g. a word
     * @return array the translations of the entry per language, empty also if its translations are no list
     */
    private function translation_list(array $entry): array
    {
        $trl_lst = $entry[json_fields::TRANSLATIONS] ?? [];
        $result = is_array($trl_lst) ? $trl_lst : [];
        return $result;
    }

    /**
     * @param mixed $trl the translation of one language e.g. ["name" => "Prozent"]
     * @param string $field the text of the translation e.g. json_fields::NAME
     * @return string the text, empty if the translation does not have it or it is no text e.g. a number
     */
    private function translation_text(mixed $trl, string $field): string
    {
        $result = '';
        if (is_array($trl) and array_key_exists($field, $trl)) {
            $text = $trl[$field];
            if (is_string($text)) {
                $result = $text;
            }
        }
        return $result;
    }

    /**
     * @param array $obj_lst the objects of add_translations
     * @return array per object, language and field e.g. 'phrase "health" de description' the files of each text and
     *               the home of the object
     */
    private function translation_slots(array $obj_lst): array
    {
        $result = [];
        foreach ($obj_lst as $space => $name_lst) {
            foreach ($name_lst as $name => $obj) {
                foreach ($obj[self::OBJ_TEXTS] as $lan => $field_lst) {
                    foreach ($field_lst as $field => $text_lst) {
                        $slot = $space . ' "' . $name . '" ' . $lan . ' ' . $field;
                        $result[$slot] = [$text_lst, $obj[self::OBJ_HOME]];
                    }
                }
            }
        }
        return $result;
    }

    /**
     * @param array $obj_lst the objects of add_translations
     * @return array the findings of a translation that two files give differently, with the files of each text
     */
    private function translation_diff_hits(array $obj_lst): array
    {
        $result = [];
        foreach ($this->translation_slots($obj_lst) as $slot => [$text_lst, $home]) {
            if (count($text_lst) > 1) {
                $dsp = [];
                foreach ($text_lst as $text => $files) {
                    $file_txt = implode(', ', array_keys($files));
                    $dsp[] = '"' . $this->cut((string)$text) . '" (' . $file_txt . ')';
                }
                $result[] = $slot . ' - ' . implode(' vs ', $dsp) . self::HOME_FILE_TEXT . $home;
            }
        }
        return $result;
    }

    /**
     * @param array $obj_lst the objects of add_translations
     * @return array the findings of a translation that more than one file gives, with these files
     */
    private function translation_repeat_hits(array $obj_lst): array
    {
        $result = [];
        foreach ($this->translation_slots($obj_lst) as $slot => [$text_lst, $home]) {
            foreach ($text_lst as $text => $files) {
                if (count($files) > 1) {
                    $file_txt = implode(', ', array_keys($files));
                    $result[] = $slot . ' "' . $this->cut((string)$text) . '" - in ' . $file_txt
                        . self::HOME_FILE_TEXT . $home;
                }
            }
        }
        return $result;
    }

    /**
     * @param array $obj_lst the objects of add_translations
     * @return array the findings of a name that two objects of one namespace have in a language
     */
    private function translation_clash_hits(array $obj_lst): array
    {
        $result = [];
        foreach ($obj_lst as $space => $name_lst) {
            foreach ($this->names_in_languages($name_lst) as $lan => $lan_names) {
                foreach ($lan_names as $lan_name => $obj_dsp) {
                    if (count($obj_dsp) > 1) {
                        $result[] = $space . ' ' . $lan . ' "' . $lan_name . '" - ' . implode(' and ', $obj_dsp);
                    }
                }
            }
        }
        return $result;
    }

    /**
     * @param array $obj_lst the objects of add_translations and the values of add_value_translations
     * @return array per home file the number of its objects without a translation in a main language besides English,
     *               the number per language and the first of these objects, because a line per object would be
     *               thousands e.g. of the XBRL fileset
     */
    private function translation_missing_hits(array $obj_lst): array
    {
        $obj_cnt = [];
        $miss_cnt = [];
        $lan_cnt = [];
        $samples = [];
        foreach ($obj_lst as $space => $name_lst) {
            foreach ($name_lst as $name => $obj) {
                $home = $obj[self::OBJ_HOME];
                $obj_cnt[$home] = ($obj_cnt[$home] ?? 0) + 1;
                $missing = $this->missing_languages($obj);
                foreach ($missing as $lan) {
                    $lan_cnt[$home][$lan] = ($lan_cnt[$home][$lan] ?? 0) + 1;
                }
                if ($missing != []) {
                    $miss_cnt[$home] = ($miss_cnt[$home] ?? 0) + 1;
                    $samples[$home][] = $space . ' "' . $name . '"';
                }
            }
        }
        $result = [];
        foreach ($miss_cnt as $home => $cnt) {
            $lan_txt = [];
            // in the order of the languages and not of the first object that misses one
            foreach (array_intersect(languages::DATA_LANGUAGES, array_keys($lan_cnt[$home])) as $lan) {
                $lan_txt[] = $lan . ' ' . $lan_cnt[$home][$lan];
            }
            $cnt_txt = $cnt . ' of ' . $obj_cnt[$home] . ' objects: ' . implode(', ', $lan_txt);
            $sample_txt = implode(', ', array_slice($samples[$home], 0, self::MISSING_SAMPLES));
            $result[] = $home . ' - ' . $cnt_txt . '; e.g. ' . $sample_txt;
        }
        return $result;
    }

    /**
     * @param array $obj an object of add_translations
     * @return array the main languages besides English in which the object has no name or, if one of its files gives
     *               an English description, no description
     */
    private function missing_languages(array $obj): array
    {
        $result = [];
        foreach (languages::DATA_LANGUAGES as $lan) {
            $texts = $obj[self::OBJ_TEXTS][$lan] ?? [];
            $has_name = array_key_exists(json_fields::NAME, $texts);
            $has_desc = array_key_exists(json_fields::DESCRIPTION, $texts);
            // a triple without an explicit name gets its name in the language from the translated from and to
            $no_name = ($obj[self::OBJ_PLAIN] and !$has_name);
            $no_desc = ($obj[self::OBJ_DESC] and !$has_desc);
            if ($no_name or $no_desc) {
                $result[] = $lan;
            }
        }
        return $result;
    }

    /**
     * @param array $name_lst the objects of one namespace of add_translations by their English name
     * @return array per language with a translated name and per name in the language the objects with this name and
     *               the files that give it, also an object without a translated name, which shows its English name
     */
    private function names_in_languages(array $name_lst): array
    {
        $result = [];
        $languages = $this->name_languages($name_lst);
        foreach ($name_lst as $name => $obj) {
            foreach ($languages as $lan) {
                $trl_names = $obj[self::OBJ_TEXTS][$lan][json_fields::NAME] ?? [];
                foreach ($trl_names as $trl_name => $files) {
                    $file_txt = implode(', ', array_keys($files));
                    $result[$lan][$trl_name][$name] = '"' . $name . '" (' . $file_txt . ')';
                }
                // e.g. the word "nucleare" without an Italian name next to the Italian name "nucleare" of "nuclear"
                if ($trl_names == [] and $obj[self::OBJ_PLAIN]) {
                    $home = $obj[self::OBJ_HOME];
                    $en_name = $obj[self::OBJ_NAME] ?? $name;
                    $result[$lan][$en_name][$name] = '"' . $name . '" without translation (' . $home . ')';
                }
            }
        }
        return $result;
    }

    /**
     * @param array $name_lst the objects of one namespace of add_translations by their English name
     * @return array the languages of the translated names of the objects, because in another language every object
     *               shows its English name, which is unique
     */
    private function name_languages(array $name_lst): array
    {
        $result = [];
        foreach ($name_lst as $obj) {
            foreach ($obj[self::OBJ_TEXTS] as $lan => $field_lst) {
                if (array_key_exists(json_fields::NAME, $field_lst)) {
                    $result[$lan] = $lan;
                }
            }
        }
        return array_values($result);
    }

    /**
     * @return array the json files of the main data in the order of their import, the files of no import list at the
     *               end, so that the first file that declares an object is its home
     */
    private function main_files_in_import_order(): array
    {
        $scanned = $this->json_file_list(files::MESSAGE_PATH);
        $listed = array_intersect($this->import_order(), $scanned);
        $result = array_values(array_unique(array_merge($listed, $scanned)));
        return $result;
    }

    /**
     * @return array the paths of the files of the import lists in the order of the import (IMPORT_ORDER)
     */
    private function import_order(): array
    {
        $result = [];
        foreach (self::IMPORT_ORDER as $file_lst) {
            // e.g. files::SYSTEM_DATA_FILES names the file only, to which the import adds the message path
            $prefix = in_array($file_lst, self::LOAD_LISTS_MESSAGE, true) ? files::MESSAGE_PATH : '';
            foreach ($file_lst as $file_name) {
                $result[] = $prefix . $file_name;
            }
        }
        return $result;
    }

    /**
     * check that the main data files agree on the url and the doi of a source name
     *
     * only the main data, because these files are all imported into the same pod
     *
     * @param array $find_lst (in/out) map of the check name and the folder to the findings
     * @return void
     */
    private function cross_source_hits(array &$find_lst): void
    {
        $sec = array_key_first(self::SCAN_PATHS);
        $json_by_file = [];
        foreach ($this->json_file_list(self::SCAN_PATHS[$sec]) as $file_path) {
            $json_array = json_decode(file_get_contents($file_path), true);
            if (is_array($json_array)) {
                $json_by_file[basename($file_path)] = $json_array;
            }
        }
        foreach ($this->source_link_conflicts($json_by_file) as $hit) {
            $find_lst[self::CHK_CROSS_SOURCE][$sec][] = $hit;
        }
    }

    /**
     * check that every value, result and calc-validation entry names only one phrase of the
     * type measure unit, percent or factor
     *
     * the type of a phrase is defined once, in its home file, and every other file re-declares
     * the phrase by its name only, so the types are collected over the main data; a file can
     * define its own version of a phrase, e.g. a test file, so its own types come first
     *
     * @param array $find_lst (in/out) map of the check name and the folder to the findings
     * @return void
     */
    private function cross_number_type_hits(array &$find_lst): void
    {
        $main_sec = array_key_first(self::SCAN_PATHS);
        $main_types = $this->number_type_names($this->json_list(self::SCAN_PATHS[$main_sec]));
        foreach (self::SCAN_PATHS as $sec => $path) {
            foreach ($this->json_list($path) as $file_path => $json_array) {
                $phr_types = $this->number_type_names([$json_array]) + $main_types;
                // only the keys, because the key names the typed phrases and the words of the entry
                foreach (array_keys($this->number_type_hits($json_array, $phr_types)) as $hit) {
                    $find_lst[self::CHK_NUMBER_TYPE][$sec][] = basename($file_path) . ' - ' . $hit;
                }
            }
        }
    }

    /**
     * list the words that are combined of other words: a part can be a word of the main data, of the file itself or a
     * verb, because a test file may define its own words
     *
     * @param array $exceptions the word names that are accepted although they join other words (word_exceptions)
     * @param array $find_lst (in/out) map of the check name and the folder to the findings
     * @return void
     */
    private function cross_word_combined_hits(array $exceptions, array &$find_lst): void
    {
        $main_sec = array_key_first(self::SCAN_PATHS);
        $main_known = $this->known_word_names($this->json_list(self::SCAN_PATHS[$main_sec]));
        foreach (self::SCAN_PATHS as $sec => $path) {
            foreach ($this->json_list($path) as $file_path => $json_array) {
                $known = array_merge($main_known, $this->known_word_names([$json_array]));
                foreach (array_keys($this->word_combined_hits($json_array, $known, $exceptions)) as $hit) {
                    $find_lst[self::CHK_WORD_COMBINED][$sec][] = basename($file_path) . ' - ' . $hit;
                }
            }
        }
    }

    /**
     * list the children without a value that the add view asks for, only of the main data, because the triple that
     * makes a phrase mandatory, its children and their values are in several files of the same pod
     *
     * @param array $find_lst (in/out) map of the check name and the folder to the findings
     * @return void
     */
    private function cross_mandatory_value_hits(array &$find_lst): void
    {
        $sec = array_key_first(self::SCAN_PATHS);
        foreach ($this->mandatory_value_hits($this->json_list(self::SCAN_PATHS[$sec])) as $hit) {
            $find_lst[self::CHK_MANDATORY_VALUE][$sec][] = $hit;
        }
    }

    /**
     * @param string $path the folder with the json files
     * @return array map of the file path to the decoded json of every file that can be decoded
     */
    private function json_list(string $path): array
    {
        $result = [];
        foreach ($this->json_file_list($path) as $file_path) {
            $json_array = json_decode(file_get_contents($file_path), true);
            if (is_array($json_array)) {
                $result[$file_path] = $json_array;
            }
        }
        return $result;
    }

    /**
     * the phrases of the given files that say how a number is stated
     *
     * @param array $json_lst the decoded json files
     * @return array map of the word or triple name to its type for the types of NUMBER_TYPES
     */
    function number_type_names(array $json_lst): array
    {
        $result = [];
        foreach ($json_lst as $json_array) {
            foreach ([json_fields::WORDS, json_fields::TRIPLES] as $sec_name) {
                foreach ($json_array[$sec_name] ?? [] as $phr) {
                    $type = is_array($phr) ? ($phr[json_fields::TYPE_NAME] ?? '') : '';
                    if (in_array($type, self::NUMBER_TYPES, true)) {
                        // the name of a word is its given name like the name of a named triple
                        $result[$this->triple_name($phr)] ??= $type;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * the values, results and calc-validation entries of the given file that name more than
     * one phrase of the type measure unit, percent or factor (docs/llm/json_structure.md)
     *
     * only the "words" of an entry, because the "context" of a calc-validation entry is the
     * union of the words of several values
     *
     * @param array $json_array the decoded json file
     * @param array $phr_types map of the phrase name to its type as created by number_type_names
     * @return array map of the section, the phrases of these types and the words of the entry
     *               to the entry
     */
    function number_type_hits(array $json_array, array $phr_types): array
    {
        $hits = [];
        foreach (self::NUMBER_SECTIONS as $sec_name) {
            foreach ($json_array[$sec_name] ?? [] as $entry) {
                $phr_names = is_array($entry) ? ($entry[json_fields::WORDS] ?? []) : [];
                if (!is_array($phr_names)) {
                    $phr_names = [];
                }
                $typed = array_values(array_filter($phr_names,
                    fn($name) => is_string($name) and array_key_exists($name, $phr_types)));
                if (count($typed) > 1) {
                    $key = $sec_name
                        . ' ' . json_encode($typed, self::SAMPLE_ENCODING)
                        . ' in ' . json_encode($phr_names, self::SAMPLE_ENCODING);
                    $hits[$key] ??= $this->sample($entry);
                }
            }
        }
        return $hits;
    }

    /**
     * the source names that the given files link to more than one url or doi
     *
     * a source without a link is the correct re-declaration of a borrowed source, so only a filled
     * link is a claim and only two filled ones can disagree
     *
     * @param array $json_by_file map of the file name to the decoded json file
     * @return array one finding per source name and link field with more than one link
     */
    function source_link_conflicts(array $json_by_file): array
    {
        $links = [];
        foreach ($json_by_file as $file_name => $json_array) {
            foreach ($json_array[json_fields::SOURCES] ?? [] as $src) {
                if (is_array($src)) {
                    $name = $src[json_fields::NAME] ?? '';
                    foreach (self::SOURCE_LINK_FIELDS as $fld) {
                        $link = $src[$fld] ?? '';
                        if (is_string($link) and trim($link) != '' and $name != '') {
                            $links[$name][$fld][trim($link)] ??= $file_name;
                        }
                    }
                }
            }
        }
        $result = [];
        foreach ($links as $name => $fld_lst) {
            foreach ($fld_lst as $fld => $link_lst) {
                if (count($link_lst) > 1) {
                    $dsp = [];
                    foreach ($link_lst as $link => $file) {
                        $dsp[] = '"' . $link . '" (' . $file . ')';
                    }
                    $result[] = 'source "' . $name . '" - ' . $fld . ' ' . implode(' vs ', $dsp);
                }
            }
        }
        return $result;
    }

    /**
     * check that the row and the column phrase of a component are defined
     *
     * a component names its row and column phrase by name, so an undefined name selects nothing
     * and the component shows an empty table; only the main data, because these files are all
     * imported into the same pod, so a phrase of another file is a correct re-declaration, while
     * a name that no file of the pod defines can never be resolved
     *
     * @param array $find_lst (in/out) map of the check name and the folder to the findings
     * @return void
     */
    private function component_phrase_hits(array &$find_lst): void
    {
        $sec = array_key_first(self::SCAN_PATHS);
        $file_lst = $this->json_file_list(self::SCAN_PATHS[$sec]);
        $known = [];
        foreach ($file_lst as $file_path) {
            $json_array = json_decode(file_get_contents($file_path), true);
            if (is_array($json_array)) {
                $known = array_merge($known, $this->phrase_names($json_array));
            }
        }
        foreach ($file_lst as $file_path) {
            $json_array = json_decode(file_get_contents($file_path), true);
            if (is_array($json_array)) {
                foreach ($json_array[json_fields::COMPONENTS] ?? [] as $cmp) {
                    if (is_array($cmp)) {
                        foreach (self::COMPONENT_PHRASE_FIELDS as $fld) {
                            $name = $cmp[$fld] ?? '';
                            if ($name != '' and !in_array($name, $known)) {
                                $find_lst[self::CHK_CMP_PHRASE][$sec][] = basename($file_path)
                                    . ' - component "' . ($cmp[json_fields::NAME] ?? '')
                                    . '" - ' . $fld . ' "' . $name . '"';
                            }
                        }
                    }
                }
            }
        }
    }

    /**
     * @param array $json_array the decoded json file
     * @return array the name of every word and triple that the file defines
     */
    private function phrase_names(array $json_array): array
    {
        $result = [];
        foreach ($json_array[json_fields::WORDS] ?? [] as $wrd) {
            if (is_array($wrd)) {
                $result[] = $wrd[json_fields::NAME] ?? '';
            }
        }
        foreach ($json_array[json_fields::TRIPLES] ?? [] as $trp) {
            if (is_array($trp)) {
                $result[] = $this->triple_name($trp);
            }
        }
        return $result;
    }

    /**
     * add the descriptions of one file to the given map of the name to its descriptions
     *
     * an entry without a description is the correct re-declaration of a borrowed name, so only
     * a filled description is a claim and only two filled ones can disagree
     *
     * @param array $json_array the decoded json file
     * @param string $file_name the name of the file used to name the source of a finding
     * @param array $name_desc (in/out) map of namespace, name and description to the first file
     * @return void
     */
    private function description_by_name(array $json_array, string $file_name, array &$name_desc): void
    {
        foreach (self::NAMED_SECTIONS as $sec_name => $space) {
            foreach ($json_array[$sec_name] ?? [] as $entry) {
                if (is_array($entry)) {
                    $name = $entry[json_fields::NAME] ?? '';
                    $desc = trim($entry[json_fields::DESCRIPTION] ?? '');
                    if ($name != '' and $desc != '') {
                        $name_desc[$space][$name][$desc] ??= $file_name;
                    }
                }
            }
        }
    }

    /**
     * check one json file and add each finding to the given list
     *
     * @param string $sec the name of the scanned folder e.g. 'test data'
     * @param string $file_path the json file to check
     * @param array $exceptions the word names that are accepted although they join other words (word_exceptions)
     * @param array $find_lst (in/out) map of the check name and the folder to the findings
     * @param bool $update true to write the version fields if no other check has a finding
     * @return void
     */
    private function check_file(string $sec, string $file_path, array $exceptions, array &$find_lst, bool $update): void
    {
        $name = basename($file_path);
        $not_loaded = $this->not_loaded_reason($file_path);
        if ($not_loaded != '') {
            $find_lst[self::CHK_NOT_LOADED][$sec][] = $name . ' - ' . $not_loaded;
        }
        $json_str = file_get_contents($file_path);
        $json_array = json_decode($json_str, true);
        if (!is_array($json_array)) {
            $find_lst[self::CHK_SYNTAX][$sec][] = $name . ' - ' . json_last_error_msg();
        } else {
            $clean = true;
            // the raw text, because the decoded array has kept only the last of two equal keys
            $jks = new json_key_scan();
            foreach ($jks->duplicate_keys($json_str) as $dbl) {
                $find_lst[self::CHK_KEY_DOUBLE][$sec][] = $name . ' - ' . $dbl[json_key_scan::PATH]
                    . ' - "' . $dbl[json_key_scan::KEY] . '" in line ' . $dbl[json_key_scan::LINE];
                $clean = false;
            }
            foreach ($this->measured_value_hits($json_array) as $sec_name => $sample) {
                $find_lst[self::CHK_MEASURED][$sec][] = $name . ' (' . $sec_name . ') - ' . $sample;
                $clean = false;
            }
            // a missing source is missing data and not an outdated format, so it does not
            // block the version update of the file
            foreach ($this->value_source_hits($json_array) as $val_name => $sample) {
                $find_lst[self::CHK_SOURCE][$sec][] = $name . ' - ' . $val_name . ' - ' . $sample;
            }
            foreach ($this->verb_undefined_hits($json_array) as $verb_name => $sample) {
                $find_lst[self::CHK_VERB][$sec][] = $name . ' - "' . $verb_name . '" in ' . $sample;
                $clean = false;
            }
            foreach ($this->field_unknown_hits($json_array) as $fld_name => $sample) {
                $find_lst[self::CHK_FIELD][$sec][] = $name . ' - ' . $fld_name . ' - ' . $sample;
                $clean = false;
            }
            foreach ($this->word_space_hits($json_array) as $wrd_name => $sample) {
                $find_lst[self::CHK_WORD_SPACE][$sec][] = $name . ' - ' . $wrd_name . ' - ' . $sample;
                $clean = false;
            }
            // a joined word is split into a triple in batches, so like a missing source it does not block the version
            foreach ($this->word_join_hits($json_array, $exceptions) as $wrd_name => $sample) {
                $find_lst[self::CHK_WORD_SPACE][$sec][] = $name . ' - ' . $wrd_name . ' - ' . $sample;
            }
            foreach ($this->forward_reference_hits($json_array) as $trp_name => $sample) {
                $find_lst[self::CHK_FORWARD][$sec][] = $name . ' - ' . $trp_name . ' - ' . $sample;
                $clean = false;
            }
            foreach ($this->triple_key_hits($json_array) as $key_name => $sample) {
                $find_lst[self::CHK_TRIPLE_KEY][$sec][] = $name . ' - ' . $key_name . ' - ' . $sample;
                $clean = false;
            }
            foreach ($this->name_double_hits($json_array) as $dbl_name => $sample) {
                $find_lst[self::CHK_NAME_DOUBLE][$sec][] = $name . ' - ' . $dbl_name . ' - ' . $sample;
                $clean = false;
            }
            // the version is checked last, because a file with a finding is not yet in the
            // format of this program version, so raising its version would hide the finding
            if ($clean) {
                $hit = $this->version_hit($file_path, $json_array, $update);
                if ($hit != '') {
                    $find_lst[self::CHK_VERSION][$sec][] = $name . ' - ' . $hit;
                }
            }
        }
    }


    /*
     * check
     */

    /**
     * the places where the "measured value" qualifier can hide: as a value or calc-validation
     * qualifier and as the word or triple that such a qualifier needs
     *
     * @param array $json_array the decoded json file
     * @return array map of the section that uses the qualifier to the first entry that uses it,
     *               so that the report can show what to fix and the caller can use the keys only
     */
    function measured_value_hits(array $json_array): array
    {
        $hits = [];
        foreach ($json_array[json_fields::VALUES] ?? [] as $val) {
            if (in_array(self::MEASURED_VALUE, $val[json_fields::WORDS] ?? [], true)) {
                $hits['value'] ??= $this->sample($val);
            }
        }
        foreach ($json_array[json_fields::CALC_VALIDATION] ?? [] as $calc) {
            foreach ([json_fields::CONTEXT, json_fields::WORDS] as $fld) {
                if (in_array(self::MEASURED_VALUE, $calc[$fld] ?? [], true)) {
                    $hits['calc-validation'] ??= $this->sample($calc);
                }
            }
        }
        foreach ($json_array[json_fields::WORDS] ?? [] as $wrd) {
            if (($wrd[json_fields::NAME] ?? '') == self::MEASURED_VALUE) {
                $hits['word'] ??= $this->sample($wrd);
            }
        }
        foreach ($json_array[json_fields::TRIPLES] ?? [] as $trp) {
            foreach ([json_fields::NAME, json_fields::EX_FROM, json_fields::EX_TO] as $fld) {
                if (($trp[$fld] ?? '') == self::MEASURED_VALUE) {
                    $hits['triple'] ??= $this->sample($trp);
                }
            }
        }
        return $hits;
    }

    /**
     * the phrases that mark a value as no measured data, so that it needs no source: the own
     * estimates and settings of SOURCE_EXEMPT_PHRASES and every keyword of a table definition,
     * because a number with a table keyword e.g. "limit row (system)" is a setting of the table
     * (see triples::TABLE_KEYWORDS), which a later numeric table setting is part of without a change
     *
     * @return array the names of the phrases that exempt a value from the source check
     */
    function source_exempt_phrases(): array
    {
        return array_merge(self::SOURCE_EXEMPT_PHRASES, array_keys(triples::TABLE_KEYWORDS));
    }

    /**
     * the values of the given file that name no source or a source that the file does not define
     *
     * a measured value needs its source, while an own estimate or assessment needs none (see
     * SOURCE_EXEMPT_PHRASES)
     * (docs/llm/json_structure.md); the import resolves the source name within the file only
     *
     * @param array $json_array the decoded json file
     * @return array map of the reason and the phrase names of the value to the value entry
     */
    function value_source_hits(array $json_array): array
    {
        $src_names = [];
        foreach ($json_array[json_fields::SOURCES] ?? [] as $src) {
            if (is_array($src)) {
                $src_names[] = $src[json_fields::NAME] ?? '';
            }
        }
        $formats = $this->csv_formats($json_array);
        $hits = [];
        foreach ($json_array[json_fields::VALUES] ?? [] as $val) {
            if (is_array($val)) {
                $phr_names = $val[json_fields::WORDS] ?? [];
                if (!is_array($phr_names)) {
                    $phr_names = [];
                }
                $src_name = $val[json_fields::SOURCE_NAME] ?? '';
                $reason = '';
                if (!is_string($src_name) or $src_name == '') {
                    if (!$this->is_source_exempt($val, $phr_names, $formats)) {
                        $reason = self::SOURCE_MISSING;
                    }
                } elseif (!in_array($src_name, $src_names, true)) {
                    $reason = self::SOURCE_NOT_IN_FILE . ' "' . $src_name . '"';
                }
                if ($reason != '') {
                    $hits[$reason . ' - ' . json_encode($phr_names, self::SAMPLE_ENCODING)]
                        ??= $this->sample($val);
                }
            }
        }
        return $hits;
    }

    /**
     * @param array $val a value of the file
     * @param array $phr_names the phrase names of the value
     * @param array $formats the csv formats of the file (csv_formats)
     * @return bool true if the value needs no source: it has a phrase of source_exempt_phrases or is a value template
     *              of a csv format, whose number convert_csv multiplies with a cell and writes with the source of the csv
     */
    private function is_source_exempt(array $val, array $phr_names, array $formats): bool
    {
        $has_exempt_phrase = !empty(array_intersect($this->source_exempt_phrases(), $phr_names));
        $is_template = array_any($formats, fn(convert_csv $fmt_conv) => $fmt_conv->is_template($val));
        return $has_exempt_phrase or $is_template;
    }

    /**
     * @param array $json_array the decoded json file
     * @return array a reader of each csv format that the file defines, which is a phrase with a triple to "csv column"
     */
    private function csv_formats(array $json_array): array
    {
        $result = [];
        foreach ($json_array[json_fields::TRIPLES] ?? [] as $trp) {
            if (is_array($trp) and ($trp[json_fields::EX_TO] ?? '') == triples::CSV_COLUMN) {
                $fmt_conv = new convert_csv();
                $fmt_msg = new user_message(); // not reported: an incomplete format is found by the csv import tests, here only its value templates count
                $fmt_conv->set_format($json_array, $trp[json_fields::EX_FROM] ?? '', $fmt_msg);
                $result[] = $fmt_conv;
            }
        }
        return $result;
    }

    /**
     * the verbs that the triples of the given file use without a definition
     *
     * @param array $json_array the decoded json file
     * @return array map of the verb name that is neither in verbs.json nor proposed by the file
     *               to the first triple that uses it, see measured_value_hits
     */
    function verb_undefined_hits(array $json_array): array
    {
        $known = $this->verbs_known();
        // a file may propose its own verb, which stays private until an admin confirms it
        foreach ($json_array[json_fields::VERBS] ?? [] as $vrb) {
            $known[$vrb[json_fields::NAME] ?? ''] = true;
        }
        $unknown = [];
        foreach ($json_array[json_fields::TRIPLES] ?? [] as $trp) {
            $name = $trp[json_fields::EX_VERB] ?? '';
            if ($name != '' and !array_key_exists($name, $known)) {
                $unknown[$name] ??= $this->sample($trp);
            }
        }
        return $unknown;
    }

    /**
     * the word names of the given file that contain a space
     *
     * a word is the most atomic text of the graph, so a composition like "economics textbook"
     * belongs in a triple that joins the single word atoms (docs/llm/json_structure.md);
     * the documented exceptions are not reported: an external proper noun that is written with
     * a space in the real world and a percent typed word e.g. "percent per year"
     *
     * @param array $json_array the decoded json file
     * @return array map of the word name with a space to the first word entry that uses it
     */
    function word_space_hits(array $json_array): array
    {
        $hits = [];
        foreach ($json_array[json_fields::WORDS] ?? [] as $wrd) {
            if (is_array($wrd)) {
                $name = $wrd[json_fields::NAME] ?? '';
                if (is_string($name) and str_contains(trim($name), ' ') and !$this->keeps_space($wrd, $name)) {
                    $hits['"' . $name . '"'] ??= $this->sample($wrd);
                }
            }
        }
        return $hits;
    }

    /**
     * a word that stays one word although its name has a space: a proper noun e.g. "Burkina Faso", the label of a
     * wikidata item e.g. "pound sterling", a percent typed word, because a percent typed triple is a ratio unit that
     * is never shown times 100 (phrase::is_ratio_unit), and a test word, which is no domain concept
     *
     * @param array $wrd the word entry of the json file
     * @param string $name the name of the word with a space
     * @return bool true if the word is no composition that belongs in a triple
     */
    private function keeps_space(array $wrd, string $name): bool
    {
        $refs = (array)($wrd[json_fields::REFS] ?? []);
        $ref_types = array_column($refs, json_fields::TYPE_NAME);
        $is_external = (in_array(ref_types::WIKIDATA, $ref_types) or $this->is_proper_noun($name));
        $is_percent = ($wrd[json_fields::TYPE_NAME] ?? '') == phrase_types::PERCENT;
        $is_test = in_array($name, word_names::TEST_WORDS);
        return $is_external or $is_percent or $is_test;
    }

    /**
     * the word names of the given file that join other words by a hyphen e.g. "smoke-free" or by a number followed
     * by letters e.g. "CO2eq", which belong in a triple like a word with a space; a name with a space is left to
     * word_space_hits, and a proper noun, a number or a date joined by hyphens is no composition
     *
     * @param array $json_array the decoded json file
     * @param array $exceptions the word names that are accepted although they join other words (word_exceptions)
     * @return array map of the joined word name to the first word entry that uses it
     */
    function word_join_hits(array $json_array, array $exceptions): array
    {
        $hits = [];
        foreach ($json_array[json_fields::WORDS] ?? [] as $wrd) {
            $name = is_array($wrd) ? ($wrd[json_fields::NAME] ?? '') : '';
            if (is_string($name) and $this->is_joined($name) and $this->is_no_known_key($name, $exceptions)) {
                $hits['"' . $name . '"'] ??= $this->sample($wrd);
            }
        }
        return $hits;
    }

    /**
     * the word names of the given file whose parts by case and number are all known words or verbs e.g.
     * "CHFPerShare" of CHF, per and share, which belong in a triple like a word with a space
     *
     * @param array $json_array the decoded json file
     * @param array $known the lower case names of the words and verbs that a part can be (known_word_names)
     * @param array $exceptions the word names that are accepted although they join other words (word_exceptions)
     * @return array map of the combined word name to the first word entry that uses it
     */
    function word_combined_hits(array $json_array, array $known, array $exceptions): array
    {
        $known_map = array_flip($known);
        $hits = [];
        foreach ($json_array[json_fields::WORDS] ?? [] as $wrd) {
            $name = is_array($wrd) ? ($wrd[json_fields::NAME] ?? '') : '';
            if (is_string($name) and $this->is_combined($name, $known_map) and $this->is_no_known_key($name, $exceptions)) {
                $hits['"' . $name . '"'] ??= $this->sample($wrd);
            }
        }
        return $hits;
    }

    /**
     * the triples and values of the file that name a word with several meanings itself instead of one of its meanings
     * e.g. "European Union" = {union of Europe} instead of {union (political) of Europe}
     *
     * @param array $json_array the decoded json file
     * @param array $names the words or symbols with several meanings e.g. ["union", "Rp"]
     * @return array map of the triple name or the value to the names of the words that it links itself
     */
    function bare_meaning_hits(array $json_array, array $names): array
    {
        $hits = [];
        foreach ($json_array[json_fields::TRIPLES] ?? [] as $trp) {
            $bare = array_intersect([$trp[json_fields::EX_FROM] ?? '', $trp[json_fields::EX_TO] ?? ''], $names);
            $defines = in_array($trp[json_fields::EX_VERB] ?? '', self::MEANING_VERBS);
            if ($bare != [] and !$defines) {
                $hits[$this->triple_name($trp)] = implode(', ', $bare);
            }
        }
        foreach ($json_array[json_fields::VALUES] ?? [] as $val) {
            $bare = array_intersect($val[json_fields::WORDS] ?? [], $names);
            if ($bare != []) {
                $hits[$this->sample($val)] = implode(', ', $bare);
            }
        }
        return $hits;
    }

    /**
     * the children of a phrase without a value of a phrase that the add view asks for e.g. a global problem without its
     * potential loss, which "<<global problem> has a <potential loss>> can be mandatory add (system)" asks for
     *
     * @param array $json_lst the decoded json files that are imported into one pod
     * @return array one finding per child and missing phrase e.g. "poverty - potential loss"
     */
    function mandatory_value_hits(array $json_lst): array
    {
        $trp_lst = $this->triples_by_name($json_lst);
        $val_names = $this->value_names($json_lst);
        $hits = [];
        foreach ($this->mandatory_links($trp_lst) as $lnk) {
            $target = $lnk[json_fields::EX_TO];
            foreach ($this->child_names_of($trp_lst, $lnk[json_fields::EX_FROM]) as $child) {
                if (!$this->has_value_of($val_names, [$child, $target])) {
                    $hits[] = $child . ' - ' . $target;
                }
            }
        }
        return $hits;
    }

    /**
     * @param array $json_lst the decoded json files
     * @return array the triples of the files by their name, the first triple of a name
     */
    private function triples_by_name(array $json_lst): array
    {
        $result = [];
        foreach ($json_lst as $json_array) {
            foreach ($json_array[json_fields::TRIPLES] ?? [] as $trp) {
                if (is_array($trp)) {
                    $result[$this->triple_name($trp)] ??= $trp;
                }
            }
        }
        return $result;
    }

    /**
     * @param array $trp_lst the triples by their name (triples_by_name)
     * @return array the "has a" triples that can be triples::SYSTEM_ADD_MANDATORY e.g. {global problem has a potential loss}
     */
    private function mandatory_links(array $trp_lst): array
    {
        $result = [];
        foreach ($trp_lst as $trp) {
            $lnk = $trp_lst[$trp[json_fields::EX_FROM] ?? ''] ?? [];
            $is_mandatory = $this->is_link_to($trp, verbs::CAN_BE_NAME, triples::SYSTEM_ADD_MANDATORY);
            if ($is_mandatory and ($lnk[json_fields::EX_VERB] ?? '') == verbs::HAS_NAME) {
                $result[] = $lnk;
            }
        }
        return $result;
    }

    /**
     * @param array $trp_lst the triples by their name (triples_by_name)
     * @param string $par_name the name of the parent phrase e.g. "global problem"
     * @return array the names of the phrases that are or can be the parent e.g. "populism", each once
     */
    private function child_names_of(array $trp_lst, string $par_name): array
    {
        $result = [];
        foreach ($trp_lst as $trp) {
            $is_child = in_array($trp[json_fields::EX_VERB] ?? '', self::CHILD_VERBS);
            if ($is_child and ($trp[json_fields::EX_TO] ?? '') == $par_name) {
                $result[] = $trp[json_fields::EX_FROM] ?? '';
            }
        }
        return array_values(array_unique($result));
    }

    /**
     * @param array $trp the triple of an import json
     * @param string $verb the name of the verb e.g. "can be"
     * @param string $to the name of the to phrase e.g. "mandatory add (system)"
     * @return bool true if the triple links with the verb to the phrase
     */
    private function is_link_to(array $trp, string $verb, string $to): bool
    {
        $has_verb = (($trp[json_fields::EX_VERB] ?? '') == $verb);
        return ($has_verb and ($trp[json_fields::EX_TO] ?? '') == $to);
    }

    /**
     * the phrase names of each value of the files, also of a value-list entry, whose values are its context and the
     * entity of each number; a phrase-values entry names one phrase only, so it never names a child and another phrase
     *
     * @param array $json_lst the decoded json files
     * @return array the list of the phrase names of each value
     */
    private function value_names(array $json_lst): array
    {
        $imp = new import();
        $imp_msg = new user_message(); // not reported: the import reports a value-list entry of an unknown format
        $result = [];
        foreach ($json_lst as $json_array) {
            foreach ($json_array[json_fields::VALUES] ?? [] as $val) {
                $result[] = (array)($val[json_fields::WORDS] ?? []);
            }
            foreach ($json_array[json_fields::VALUE_LIST] ?? [] as $val_lst) {
                $context = (array)($val_lst[json_fields::CONTEXT] ?? []);
                $numbers = (array)($val_lst[json_fields::VALUES] ?? []);
                foreach ($imp->value_list_entries($numbers, $imp_msg) as [$entity, $number]) {
                    $result[] = array_merge($context, [$entity]);
                }
            }
        }
        return $result;
    }

    /**
     * @param array $val_names the phrase names of each value (value_names)
     * @param array $names the names that one value must have all e.g. "populism" and "potential loss"
     * @return bool true if at least one value has all the names
     */
    private function has_value_of(array $val_names, array $names): bool
    {
        $result = false;
        foreach ($val_names as $phr_names) {
            if (array_diff($names, $phr_names) == []) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @return array the word names of the exceptions file, which json_validation accepts although they join words
     */
    function word_exceptions(): array
    {
        $result = [];
        foreach (file(test_files::JSON_WORD_JOIN_EXCEPTIONS, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
            $name = trim($line);
            if ($name != '' and !str_starts_with($name, self::WORD_EXCEPTION_COMMENT)) {
                $result[] = $name;
            }
        }
        return $result;
    }

    /**
     * @param array $json_lst the decoded json files
     * @return array the lower case names of the words of the files and of the verbs, which a part of a word can be
     */
    function known_word_names(array $json_lst): array
    {
        $result = array_map('strtolower', array_keys($this->verbs_known()));
        foreach ($json_lst as $json_array) {
            foreach ($json_array[json_fields::WORDS] ?? [] as $wrd) {
                $name = is_array($wrd) ? ($wrd[json_fields::NAME] ?? '') : '';
                if (is_string($name) and $name != '') {
                    $result[] = strtolower($name);
                }
            }
        }
        return array_values(array_unique($result));
    }

    /**
     * @param string $name the name of a word that joins other words
     * @param array $exceptions the word names that are accepted although they join other words (word_exceptions)
     * @return bool true if the name is neither an exception nor an external key like an ISIN, so it is a finding
     */
    private function is_no_known_key(string $name, array $exceptions): bool
    {
        return !in_array($name, $exceptions, true) and !$this->is_isin($name);
    }

    /**
     * the check digit of an ISIN by the Luhn algorithm (ISO 6166) over the digits of its chars, so that only a
     * complete and valid ISIN is accepted as an external key
     *
     * @param string $name the name of a word
     * @return bool true if the name is an ISIN with a valid check digit
     */
    private function is_isin(string $name): bool
    {
        $result = false;
        if (preg_match(self::WORD_ISIN_PATTERN, $name) === 1) {
            $digits = '';
            foreach (str_split($name) as $chr) {
                $digits .= $this->isin_char_number($chr);
            }
            $sum = 0;
            foreach (array_reverse(str_split($digits)) as $pos => $dig) {
                $num = (int)$dig * ($pos % 2 + 1);
                $sum += intdiv($num, 10) + $num % 10;
            }
            $result = ($sum % 10 == 0);
        }
        return $result;
    }

    /**
     * @param string $chr one char of an ISIN
     * @return string the digit itself or the number of a letter, from 10 for A to 35 for Z
     */
    private function isin_char_number(string $chr): string
    {
        $result = $chr;
        if (!ctype_digit($chr)) {
            $result = (string)(ord($chr) - self::ISIN_LETTER_OFFSET);
        }
        return $result;
    }

    /**
     * @param string $name the name of a word without a space
     * @return bool true if a hyphen joins words that are no proper noun and no number, a slash or a dot joins the
     *              symbols of a unit, or a number is followed by letters
     */
    private function is_joined(string $name): bool
    {
        $has_space = str_contains(trim($name), ' ');
        $has_hyphen = str_contains($name, self::WORD_HYPHEN);
        $is_proper = $this->is_proper_noun(str_replace(self::WORD_HYPHEN, ' ', $name));
        $is_number = preg_match(self::WORD_NUMBER_PATTERN, $name) === 1;
        $by_hyphen = ($has_hyphen and !$is_proper and !$is_number);
        $by_symbol = array_any(self::WORD_JOIN_SYMBOLS, fn(string $chr) => str_contains($name, $chr));
        $by_number = preg_match(self::WORD_DIGIT_LETTER_PATTERN, $name) === 1;
        return !$has_space and ($by_hyphen or $by_symbol or $by_number);
    }

    /**
     * @param string $name the name of a word
     * @param array $known_map the lower case names of the known words and verbs as the keys
     * @return bool true if the name has at least two letter parts by its case and each of them is a known word or verb,
     *              so that e.g. CO2 with one letter part is no combination; a number part e.g. 28 of a bond counts;
     *              a proper noun of letters is split by its spaces too e.g. South Africa
     */
    private function is_combined(string $name, array $known_map): bool
    {
        $result = false;
        $is_plain = preg_match(self::WORD_PLAIN_PATTERN, $name) === 1;
        $is_proper_plain = (preg_match(self::WORD_PROPER_PLAIN_PATTERN, $name) === 1 and $this->is_proper_noun($name));
        if ($is_plain or $is_proper_plain) {
            preg_match_all(self::WORD_PART_PATTERN, $name, $matches);
            $letter_parts = array_filter($matches[0], fn(string $part) => !ctype_digit($part));
            $unknown = array_filter($letter_parts, fn(string $part) => !isset($known_map[strtolower($part)]));
            $result = (count($letter_parts) > 1 and $unknown == []);
        }
        return $result;
    }

    /**
     * the triples of the given file that use a phrase which the file defines only later
     *
     * the import maps the triples in the order of the file and resolves the from and the to
     * against the phrases known until then, so a forward reference gets the phrase id 0 and
     * the import of the complete file fails (docs/llm/json_structure.md)
     *
     * @param array $json_array the decoded json file
     * @return array map of the triple and the phrase used too early to the triple entry
     */
    function forward_reference_hits(array $json_array): array
    {
        // the words are imported before the triples, so all of them are known
        $known = [];
        foreach ($json_array[json_fields::WORDS] ?? [] as $wrd) {
            if (is_array($wrd)) {
                $known[$wrd[json_fields::NAME] ?? ''] = true;
            }
        }
        // every name that the file creates at all, because a phrase that the file never
        // defines is expected to come from a file that has been imported before
        $own = $known;
        foreach ($json_array[json_fields::TRIPLES] ?? [] as $trp) {
            if (is_array($trp)) {
                $own[$this->triple_name($trp)] = true;
            }
        }
        $hits = [];
        foreach ($json_array[json_fields::TRIPLES] ?? [] as $trp) {
            if (is_array($trp)) {
                foreach ([json_fields::EX_FROM, json_fields::EX_TO] as $fld) {
                    $ref = $trp[$fld] ?? '';
                    if ($ref != ''
                        and !array_key_exists($ref, $known)
                        and array_key_exists($ref, $own)) {
                        $hits['"' . $this->triple_name($trp) . '" ' . $fld . ' "' . $ref . '"']
                            ??= $this->sample($trp);
                    }
                }
                // only after the check, because a triple never uses itself
                $known[$this->triple_name($trp)] = true;
            }
        }
        return $hits;
    }

    /**
     * @param array $trp the triple entry of the import json
     * @return string the name of the triple, which is the given name or the generated name
     */
    private function triple_name(array $trp): string
    {
        $result = $trp[json_fields::NAME] ?? '';
        if ($result == '') {
            $result = trim(($trp[json_fields::EX_FROM] ?? '') . ' '
                . ($trp[json_fields::EX_VERB] ?? '') . ' '
                . ($trp[json_fields::EX_TO] ?? ''));
        }
        return $result;
    }

    /**
     * the from, verb and to combinations that the given file uses for more than one triple
     *
     * the combination is the database key of a triple, so a double gets a duplicate key error
     * from the database that only names the ids; reporting it here names the entries instead
     *
     * @param array $json_array the decoded json file
     * @return array map of the double key to the second triple entry that uses it
     */
    function triple_key_hits(array $json_array): array
    {
        $keys = [];
        $hits = [];
        foreach ($json_array[json_fields::TRIPLES] ?? [] as $trp) {
            if (is_array($trp)) {
                $key = '"' . ($trp[json_fields::EX_FROM] ?? '') . '" "'
                    . ($trp[json_fields::EX_VERB] ?? '') . '" "'
                    . ($trp[json_fields::EX_TO] ?? '') . '"';
                if (array_key_exists($key, $keys)) {
                    $hits[$key] ??= $this->sample($trp);
                }
                $keys[$key] = true;
            }
        }
        return $hits;
    }

    /**
     * the phrase names that the given file defines more than once
     *
     * the import resolves a phrase by its name, so a name that is defined as a word and as a
     * triple or by two triples with different keys is silently reduced to one of them
     *
     * @param array $json_array the decoded json file
     * @return array map of the double name to the second entry that defines it
     */
    function name_double_hits(array $json_array): array
    {
        $names = [];
        $hits = [];
        foreach ($json_array[json_fields::WORDS] ?? [] as $wrd) {
            if (is_array($wrd)) {
                $name = $wrd[json_fields::NAME] ?? '';
                if ($name != '' and array_key_exists($name, $names)) {
                    $hits['"' . $name . '"'] ??= $this->sample($wrd);
                }
                $names[$name] = true;
            }
        }
        foreach ($json_array[json_fields::TRIPLES] ?? [] as $trp) {
            if (is_array($trp)) {
                $name = $this->triple_name($trp);
                if ($name != '' and array_key_exists($name, $names)) {
                    $hits['"' . $name . '"'] ??= $this->sample($trp);
                }
                $names[$name] = true;
            }
        }
        return $hits;
    }

    /**
     * a name is treated as an external proper noun if it is written like one: it starts with an
     * upper case letter and every following word is upper case too, a short connector ("and",
     * "de"), a name with an apostrophe ("d'Ivoire") or a parenthetical of an official name
     * ("Cocos (Keeling) Islands"); a lower case start like "second (time)" is never a proper noun, and
     * neither is a name with an abbreviated part like "St. Gallen", because the abbreviation is a word
     *
     * @param string $name the word name to judge
     * @return bool true if the space of the name is expected
     */
    private function is_proper_noun(string $name): bool
    {
        $tok_lst = explode(' ', trim($name));
        $result = $this->starts_upper($tok_lst[0]);
        $bracket_depth = 0;
        foreach ($tok_lst as $pos => $tok) {
            // the qualifier in brackets of a proper noun may be lower case e.g. "Saint Martin (French part)"
            $in_bracket = ($bracket_depth > 0 or str_starts_with($tok, '('));
            $bracket_depth += substr_count($tok, '(') - substr_count($tok, ')');
            $is_connector = (strlen($tok) <= self::CONNECTOR_LENGTH or str_contains($tok, "'") or $in_bracket);
            $is_lower_part = ($pos > 0 and !$this->starts_upper($tok) and !$is_connector);
            if ($is_lower_part or preg_match(self::WORD_ABBREVIATION_PATTERN, $tok) === 1) {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * the first byte and not mb_substr, so that the check also runs where mbstring is missing;
     * a name that starts with a multi byte char is treated as upper case, which is the safe
     * default for a proper noun like "Ãlysee"
     *
     * @param string $txt the text to check
     * @return bool true if the text starts with an upper case letter
     */
    private function starts_upper(string $txt): bool
    {
        $chr = substr($txt, 0, 1);
        return $chr != '' and $chr == strtoupper($chr);
    }

    /**
     * check the format version and the data version of a file that has no other finding
     *
     * "version" names the version of the json format, so it is matched against the program
     * version; a file that is behind is raised, because the format has been migrated with the
     * program, and a file that is ahead is only reported, because its data may need a program
     * that is not yet installed (this is what msg_id::IMPORT_VERSION_NEWER warns about)
     *
     * @param string $file_path the json file to check
     * @param array $json_array the decoded json file
     * @param bool $update true to write the missing or outdated versions into the file
     * @return string the finding or an empty string if both versions are as expected
     */
    private function version_hit(string $file_path, array $json_array, bool $update): string
    {
        $lib = new library();
        $result = '';
        $version = $json_array[json_fields::VERSION] ?? '';
        $data_version = $json_array[json_fields::DATA_VERSION] ?? '';
        if ($version == '') {
            // where to add the field cannot be guessed, because the header may be missing at all
            $result = 'no "' . json_fields::VERSION . '" field';
        } elseif ($lib->prg_version_is_newer($version)) {
            $result = 'format version "' . $version . '" is newer than the program version "'
                . def::PRG_VERSION . '", so it is not changed';
        } else {
            if ($version != def::PRG_VERSION) {
                $result = 'format version "' . $version . '" raised to "' . def::PRG_VERSION . '"';
            }
            if ($data_version == '') {
                $add_txt = 'no "' . json_fields::DATA_VERSION . '" field, so "'
                    . def::DATA_VERSION_INIT . '" added';
                $result = $result == '' ? $add_txt : $result . ', ' . $add_txt;
            }
            if ($result != '' and $update) {
                $this->version_update($file_path, $version, $data_version);
            } elseif ($result != '') {
                $result .= ' (dry run)';
            }
        }
        return $result;
    }

    /**
     * write the program version as the format version into the file and add the initial data
     * version if the file has none
     *
     * only the version lines are replaced and never the complete json, because rewriting the
     * file with json_encode would reformat every line and destroy the review of the real change
     *
     * @param string $file_path the json file to update
     * @param string $version the format version that the file has now
     * @param string $data_version the data version that the file has now or an empty string
     * @return void
     */
    private function version_update(string $file_path, string $version, string $data_version): void
    {
        $txt = file_get_contents($file_path);
        $old_line = '"' . json_fields::VERSION . '": "' . $version . '"';
        $new_line = '"' . json_fields::VERSION . '": "' . def::PRG_VERSION . '"';
        if ($data_version == '') {
            $new_line .= ',' . "\n" . $this->line_indent($txt, $old_line)
                . '"' . json_fields::DATA_VERSION . '": "' . def::DATA_VERSION_INIT . '"';
        }
        // only the first hit, because a value or a source of the file may name a version too
        $pos = strpos($txt, $old_line . ',');
        if ($pos !== false) {
            $txt = substr_replace($txt, $new_line . ',', $pos, strlen($old_line) + 1);
            file_put_contents($file_path, $txt);
        }
    }

    /**
     * @param string $txt the complete file text
     * @param string $line the line content to find
     * @return string the whitespace in front of the given line content
     */
    private function line_indent(string $txt, string $line): string
    {
        $lib = new library();
        $before = $lib->str_left_of($txt, $line);
        $last_line = substr($before, strrpos($before, "\n") + 1);
        return str_repeat(' ', strlen($last_line));
    }

    /**
     * the first entry that breaks a rule, short enough for one report line
     *
     * @param array $entry the json entry e.g. the value or the triple that has the finding
     * @return string the entry as a json string, cut after SAMPLE_LENGTH chars
     */
    private function sample(array $entry): string
    {
        return $this->cut(json_encode($entry, self::SAMPLE_ENCODING));
    }

    /**
     * the entry that breaks a rule with the field that the finding names in the first place
     *
     * the field is moved to the front, because the cut of a long entry would else hide exactly
     * the field that the finding is about: the reader of e.g. 'components: "column"' would see
     * the name, the description and the type of the component, but never the column itself;
     * the order of the fields in the file is not shown, but it does not matter for any rule
     *
     * @param array $entry the json entry e.g. the value or the component that has the finding
     * @param string $fld the field of the entry that the finding names
     * @return string the entry as a json string starting with the named field
     */
    private function sample_field(array $entry, string $fld): string
    {
        $first = [$fld => $entry[$fld]];
        unset($entry[$fld]);
        return $this->cut(json_encode(array_merge($first, $entry), self::SAMPLE_ENCODING));
    }

    /**
     * the given text short enough for one report line
     *
     * the cut is used for the display of a finding only, never for a comparison and never as
     * the key of a map, because two texts that differ only behind the cut must still be found
     * (see docs/llm/structure.md "100% correct - never a shortcut")
     *
     * @param string $txt the text to show in the report
     * @return string the text cut after SAMPLE_LENGTH chars
     */
    private function cut(string $txt): string
    {
        $lib = new library();
        $result = $txt;
        if (strlen($result) > self::SAMPLE_LENGTH) {
            $result = $lib->str_left($result, self::SAMPLE_LENGTH) . ' ...';
        }
        return $result;
    }

    /**
     * the fields of the given file that the import mapper of their section does not read
     *
     * a field is read by the mapper of one section only, so the section decides: "description"
     * is read for a word and dropped for a value, because a value has no description of its own
     * (the description of a value belongs to its phrase group) and the mapper of the section
     * never looks at a key that it does not read
     *
     * checked are the top level keys and the keys of the entries of a top level list, because
     * that is where the mappers read named fields; a deeper structure can use data as keys
     * (e.g. a compact value list), which would create false positives
     *
     * @param array $json_array the decoded json file
     * @return array map of the section and the unread field to the first entry that uses it
     */
    function field_unknown_hits(array $json_array): array
    {
        $hits = [];
        if (array_is_list($json_array)) {
            // the position of an entry is no field name, so naming each of them would only
            // repeat the one thing that is wrong: the file is a list and not an import object
            $hits[self::TOP_LEVEL_NO_OBJECT] = $this->sample($json_array);
        } else {
            foreach ($json_array as $key => $value) {
                if (array_key_exists($key, self::SECTION_MAPPER)) {
                    if (is_array($value)) {
                        $this->entry_field_hits($key, $value, $this->section_fields($key), $hits);
                    }
                } elseif (!in_array($key, self::TOP_LEVEL_FIELDS)) {
                    // the entries are not checked, because a section that the import does not
                    // know is dropped as a whole, so naming its fields would repeat this finding
                    $hits['top level: "' . $key . '"'] ??= $this->sample([$key => $value]);
                }
            }
        }
        return $hits;
    }

    /**
     * add the unread fields of the entries of one top level list to the given hit list
     *
     * @param string $sec_name the name of the top level list e.g. 'values'
     * @param array $entry_lst the entries of the top level list
     * @param array $sec_fld_lst the field names that the mapper of this section reads
     * @param array $hits (in/out) map of the section and the unread field to the first sample
     * @return void
     */
    private function entry_field_hits(
        string $sec_name,
        array  $entry_lst,
        array  $sec_fld_lst,
        array  &$hits
    ): void
    {
        foreach ($entry_lst as $entry) {
            if (is_array($entry)) {
                foreach ($entry as $fld => $val) {
                    if (is_string($fld) and !in_array($fld, $sec_fld_lst)) {
                        $hits[$sec_name . ': "' . $fld . '"'] ??= $this->sample_field($entry, $fld);
                    }
                }
            }
        }
    }

    /**
     * check that this check knows every top level key of the import and the mapper of each
     *
     * without this the field check would silently pass a section that the import has added
     * (nothing knows its fields, so nothing is reported) or drop all fields of a section whose
     * mapper class has been renamed (everything is reported), so it guards the two lists that
     * are written by hand: SECTION_MAPPER and TOP_LEVEL_FIELDS
     *
     * @param array $find_lst (in/out) map of the check name and the folder to the findings
     * @return void
     */
    private function section_check_hits(array &$find_lst): void
    {
        foreach ($this->section_check_list() as $hit) {
            $find_lst[self::CHK_SECTION][self::SEC_CHECK][] = $hit;
        }
    }

    /**
     * the differences between the import and the two lists that this check writes by hand
     *
     * shared with the coding rule test, which asserts that there is none, so that a section
     * added to the import fails the test run and does not only sit in the findings report
     *
     * @return array one text per difference, empty if the check covers the import completely
     */
    function section_check_list(): array
    {
        $result = [];
        $import_lst = $this->import_section_list();
        foreach ($import_lst as $key) {
            if (!array_key_exists($key, self::SECTION_MAPPER)
                and !in_array($key, self::TOP_LEVEL_FIELDS)) {
                $result[] = '"' . $key . '" - read by ' . $this->short_name(import::class)
                    . ', but in no list of ' . $this->short_name(self::class);
            }
        }
        foreach (self::SECTION_MAPPER as $key => $class_name) {
            if (!in_array($key, $import_lst)) {
                $result[] = '"' . $key . '" - named by ' . $this->short_name(self::class)
                    . ', but not read by ' . $this->short_name(import::class);
            }
            if ($class_name != '' and $this->class_source($class_name) == '') {
                $result[] = '"' . $key . '" - the mapper class "' . $class_name
                    . '" has no php file';
            } elseif ($class_name != '' and $this->section_fields($key) == []) {
                $result[] = '"' . $key . '" - the mapper class "' . $class_name
                    . '" reads no field';
            }
        }
        return $result;
    }

    /**
     * the top level keys that the import reads
     *
     * both import loops select the part of a json by comparing the key with a json_fields const,
     * so these comparisons are the complete list of the top level keys that the import knows
     *
     * @return array the value of every json_fields const that the import compares with a key
     */
    private function import_section_list(): array
    {
        $result = [];
        $src = $this->class_source($this->short_name(import::class));
        $matches = [];
        preg_match_all('/\$key\s*==\s*json_fields::(\w+)'
            . '|key_exists\(\s*json_fields::(\w+)\s*,\s*\$json_array\s*\)/', $src, $matches,
            PREG_SET_ORDER);
        foreach ($matches as $match) {
            $const_name = $match[1] == '' ? $match[2] : $match[1];
            $value = $this->class_const_value($this->short_name(json_fields::class), $const_name);
            if ($value != '') {
                $result[] = $value;
            }
        }
        return array_unique($result);
    }

    /**
     * the json field names that the import of the given section reads
     *
     * the list is derived from the php source of the mapper, so that it cannot age: a field that
     * a mapper stops reading disappears here with the same commit
     *
     * @param string $sec the top level list e.g. 'values'
     * @return array the field names that the mapper of the section reads plus the allowed extras
     */
    private function section_fields(string $sec): array
    {
        if (!array_key_exists($sec, $this->sec_fld)) {
            $fld_lst = [];
            $class_name = self::SECTION_MAPPER[$sec] ?? '';
            if ($class_name != '') {
                $fld_lst = $this->mapper_fields($class_name);
            }
            $this->sec_fld[$sec] = array_merge($fld_lst, self::SECTION_FIELDS_EXTRA[$sec] ?? []);
        }
        return $this->sec_fld[$sec];
    }

    /**
     * the json field names that the import mapper of the given class and of its parents read
     *
     * the parents are included, because a mapper first calls the mapper of its parent
     * (word -> sandbox_code_id -> sandbox_typed -> sandbox_named -> sandbox)
     *
     * @param string $class_name the name of the class that maps one entry e.g. 'word'
     * @return array the field names that the mappers of the class chain read
     */
    private function mapper_fields(string $class_name): array
    {
        $result = [];
        $src = $this->class_source($class_name);
        while ($src != '') {
            foreach (self::MAPPER_FUNCTIONS as $fn_name) {
                $result = array_merge($result, $this->function_fields($src, $fn_name));
            }
            $class_name = $this->parent_name($src);
            $src = $class_name == '' ? '' : $this->class_source($class_name);
        }
        return array_unique($result);
    }

    /**
     * the json field names that one function of the given class source reads
     *
     * a mapper hands the complete entry to a helper of the same class (e.g. common_mapper of a
     * verb or json_mapper of a user), so the helpers that get the entry as the first parameter
     * are read as well; a helper that gets a single field (e.g. link_assigned_phrase) reads no
     * field name of its own
     *
     * @param string $src the php source of the class without the comments
     * @param string $fn_name the name of the function e.g. 'import_mapper'
     * @return array the field names that the function and its helpers read
     */
    private function function_fields(string $src, string $fn_name): array
    {
        $result = [];
        $body = $this->function_body($src, $fn_name);
        if ($body != '') {
            $result = $this->field_const_values($body);
            $matches = [];
            preg_match_all('/\$this->(\w+)\(\s*\$in_ex_json/', $body, $matches);
            foreach ($matches[1] as $helper_name) {
                $helper_body = $this->function_body($src, $helper_name);
                $result = array_merge($result, $this->field_const_values($helper_body));
            }
        }
        return $result;
    }

    /**
     * the field names that the given php code uses as a json key
     *
     * a json key is either a const of json_fields or a FLD_ const of a db field class, which
     * e.g. verb::import_obj uses, so both are resolved to the name in the json
     *
     * @param string $php_code the body of a function without the comments
     * @return array the value of every field const that the code names
     */
    private function field_const_values(string $php_code): array
    {
        $result = [];
        $matches = [];
        preg_match_all('/(\w+)::([A-Z][A-Z_0-9]*)/', $php_code, $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            $is_json_fld = $match[1] == $this->short_name(json_fields::class);
            if ($is_json_fld or str_starts_with($match[2], self::DB_FIELD_PREFIX)) {
                $value = $this->class_const_value($match[1], $match[2]);
                if ($value != '') {
                    $result[] = $value;
                }
            }
        }
        return $result;
    }

    /**
     * the php source of the given class without the comments
     *
     * the comments are removed with the php tokenizer, so that a mapper that is commented out
     * (e.g. the term, view and source of a user) does not allow a field that nothing reads
     *
     * @param string $class_name the name of the class without the namespace e.g. 'word'
     * @return string the source of the class or an empty string if no file declares it
     */
    private function class_source(string $class_name): string
    {
        if (!array_key_exists($class_name, $this->class_src)) {
            $file_path = $this->class_file_list()[$class_name] ?? '';
            $src = $file_path == '' ? '' : file_get_contents($file_path);
            $this->class_src[$class_name] = $src == '' ? '' : $this->strip_comments($src);
        }
        return $this->class_src[$class_name];
    }

    /**
     * @param string $php_code the php source of a file
     * @return string the same code without the comments
     */
    private function strip_comments(string $php_code): string
    {
        $result = '';
        foreach (token_get_all($php_code) as $token) {
            if (is_array($token)) {
                if ($token[0] != T_COMMENT and $token[0] != T_DOC_COMMENT) {
                    $result .= $token[1];
                }
            } else {
                $result .= $token;
            }
        }
        return $result;
    }

    /**
     * the file of every php class of the model and the shared code by the class name
     *
     * @return array map of the class name without the namespace to the path of its file
     */
    private function class_file_list(): array
    {
        if ($this->class_files == []) {
            foreach (self::CLASS_PATHS as $path) {
                $dir_iterator = new RecursiveDirectoryIterator($path);
                foreach (new RecursiveIteratorIterator($dir_iterator) as $file) {
                    if (str_ends_with($file->getFilename(), shared_def::FILE_PHP)) {
                        $matches = [];
                        $src = file_get_contents($file->getPathname());
                        if (preg_match('/^\s*(?:abstract\s+)?class\s+(\w+)/m', $src, $matches)) {
                            $this->class_files[$matches[1]] ??= $file->getPathname();
                        }
                    }
                }
            }
        }
        return $this->class_files;
    }

    /**
     * @param string $src the php source of a class without the comments
     * @return string the name of the parent class or an empty string if the class has no parent
     */
    private function parent_name(string $src): string
    {
        $result = '';
        $matches = [];
        if (preg_match('/^\s*(?:abstract\s+)?class\s+\w+\s+extends\s+(\w+)/m', $src, $matches)) {
            $result = $matches[1];
        }
        return $result;
    }

    /**
     * the body of one function of the given php source
     *
     * the braces are counted instead of matching the end with a regex, because the body of a
     * mapper contains blocks and a regex would stop at the first closing brace
     *
     * @param string $src the php source of a class without the comments
     * @param string $fn_name the name of the function e.g. 'import_mapper'
     * @return string the body of the function or an empty string if the class has no such function
     */
    private function function_body(string $src, string $fn_name): string
    {
        $result = '';
        $matches = [];
        if (preg_match('/function\s+' . preg_quote($fn_name, '/') . '\s*\(/', $src, $matches,
            PREG_OFFSET_CAPTURE)) {
            $start = strpos($src, '{', $matches[0][1]);
            if ($start !== false) {
                $depth = 0;
                $pos = $start;
                while ($pos < strlen($src) and ($depth > 0 or $pos == $start)) {
                    if ($src[$pos] == '{') {
                        $depth++;
                    } elseif ($src[$pos] == '}') {
                        $depth--;
                    }
                    $pos++;
                }
                $result = substr($src, $start, $pos - $start);
            }
        }
        return $result;
    }

    /**
     * @param string $class_name the name of the const class e.g. 'json_fields'
     * @param string $const_name the name of the const e.g. 'NAME'
     * @return string the value of the const or an empty string if it is not a simple text
     */
    private function class_const_value(string $class_name, string $const_name): string
    {
        $result = '';
        $matches = [];
        $pattern = '/const\s+string\s+' . preg_quote($const_name, '/') . '\s*=\s*\'([^\']*)\'\s*;/';
        if (preg_match($pattern, $this->class_source($class_name), $matches)) {
            $result = $matches[1];
        }
        return $result;
    }

    /**
     * @param string $class the class name with the namespace e.g. from ::class
     * @return string the class name without the namespace, which the php source uses
     */
    private function short_name(string $class): string
    {
        $parts = explode('\\', $class);
        return end($parts);
    }

    /**
     * @return array the verb names of src/main/resources/verbs.json as the keys
     */
    private function verbs_known(): array
    {
        $result = [];
        $verbs_json = json_decode(file_get_contents(files::VERBS), true) ?? [];
        foreach ($verbs_json[json_fields::VERBS] ?? [] as $vrb) {
            $result[$vrb[json_fields::NAME]] = true;
        }
        return $result;
    }


    /*
     * internal
     */

    /**
     * build the markdown section of one check with one sub section per scanned folder
     *
     * the folder is the sub section headline and not a prefix of every line, so that a file
     * name is not lost in a repeated 'main data: ' and a folder without a finding is silent
     *
     * @param string $chk the check name e.g. 'verb not defined'
     * @param array $find_lst map of the check name and the folder to its findings
     * @param string $explain the one line why the findings of this check matter
     * @return string the markdown section or an empty string if the check has no finding
     */
    private function section_md(string $chk, array $find_lst, string $explain): string
    {
        $sec_txt = '';
        $sec_lst = $find_lst[$chk] ?? [];
        if ($sec_lst != []) {
            $sec_txt = "\n" . '## ' . $chk . "\n" . "\n" . $explain . "\n";
            // the scan order and not the hit order, so that the report is stable
            foreach (array_keys(self::SCAN_PATHS) as $sec) {
                $sec_txt .= $this->folder_md($sec, $sec_lst[$sec] ?? []);
            }
        }
        return $sec_txt;
    }

    /**
     * @param string $sec the name of the scanned folder e.g. 'test data'
     * @param array $hits the findings of this check in this folder
     * @return string the markdown sub section or an empty string if the folder has no finding
     */
    private function folder_md(string $sec, array $hits): string
    {
        $sec_txt = '';
        if ($hits != []) {
            $row_txt = '';
            foreach ($hits as $hit) {
                $row_txt .= $hit . "\n";
            }
            $sec_txt = "\n" . '### ' . $sec . "\n" . "\n"
                . '```' . "\n" . $row_txt . '```' . "\n";
        }
        return $sec_txt;
    }

    /**
     * @param array $find_lst map of the check name to its findings
     * @return int the total number of findings of all checks
     */
    function hit_count(array $find_lst): int
    {
        $result = 0;
        foreach ($find_lst as $sec_lst) {
            foreach ($sec_lst as $hits) {
                $result += count($hits);
            }
        }
        return $result;
    }

    /**
     * the reason why nothing reads the given json file, which is either that no const names it
     * at all or that the const of the file is in no import list and used by no test
     *
     * shared with coding_rule_tests, which lets the test run fail on a file of the main data
     * that nothing reads, while the report lists the files of the test imports too
     *
     * @param string $file_path the path of a json file as the folder scan has returned it
     * @return string the reason or an empty string if an import or a test reads the file
     */
    function not_loaded_reason(string $file_path): string
    {
        $result = '';
        if (!in_array($file_path, $this->loaded_file_list())) {
            $const_name = $this->file_const_name($file_path);
            if ($const_name == '') {
                $result = 'named by no const';
            } elseif (!$this->const_used_in_code($const_name)) {
                $result = $const_name . ' is in no import list and used by no test';
            }
        }
        return $result;
    }

    /**
     * the json files that an import const array names, so that a scan of the folders can tell
     * which file no import loads; the message path is added to the lists that name the file only
     *
     * @return array the path of every json file that test/test.php or test/test_full_load.php loads
     */
    function loaded_file_list(): array
    {
        $result = [];
        foreach (self::LOAD_LISTS_MESSAGE as $file_lst) {
            foreach ($file_lst as $file_name) {
                $result[] = files::MESSAGE_PATH . $file_name;
            }
        }
        foreach (self::LOAD_LISTS_PATH as $file_lst) {
            $result = array_merge($result, $file_lst);
        }
        return $result;
    }

    /**
     * the const that names the given json file, so that the report can tell a file that no
     * const names at all from one that only misses the entry in an import list
     *
     * @param string $file_path the path of the json file as the folder scan has returned it
     * @return string the class and the name of the const or an empty string if none names the file
     */
    private function file_const_name(string $file_path): string
    {
        $result = '';
        foreach (self::FILE_CONST_CLASSES as $class_name => $class) {
            $ref = new ReflectionClass($class);
            foreach ($ref->getConstants() as $const_name => $value) {
                if (is_string($value) and $value != '') {
                    if ($this->const_names_file($value, $file_path)) {
                        $result = $class_name . '::' . $const_name;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * true if any php file besides the const class itself names the given const
     *
     * a json file that no import list names can still be loaded by a single test through its
     * own const (e.g. import_write_tests uses test_files::IMPORT_WORDS), so only a const that
     * nothing references at all marks a file that nothing reads
     *
     * @param string $const_name the class and the name of the const e.g. 'test_files::IMPORT_WORDS'
     * @return bool false if no php file uses the const
     */
    private function const_used_in_code(string $const_name): bool
    {
        if ($this->code_const == []) {
            $this->code_const = $this->code_const_list();
        }
        $parts = explode('::', $const_name);
        return in_array(end($parts), $this->code_const);
    }

    /**
     * the name of every const that the php code uses with a class prefix
     *
     * the two files.php are skipped, because a const that only its own class lists is not yet
     * used by anything; a usage always names the const with a class or self prefix
     *
     * @return array the name of every const that the php code uses
     */
    private function code_const_list(): array
    {
        $result = [];
        foreach (self::CODE_PATHS as $path) {
            $dir_iterator = new RecursiveDirectoryIterator($path);
            foreach (new RecursiveIteratorIterator($dir_iterator) as $file) {
                $file_path = $file->getPathname();
                if (str_ends_with($file->getFilename(), shared_def::FILE_PHP)
                    and !str_ends_with($file_path, self::FILE_CONST_FILE)) {
                    $matches = [];
                    preg_match_all('/::([A-Z][A-Z_0-9]+)\b/',
                        file_get_contents($file_path), $matches);
                    $result = array_merge($result, $matches[1]);
                }
            }
        }
        return array_unique($result);
    }

    /**
     * true if the given const value names the given json file
     *
     * a const holds the complete path, the path below the message folder or just the file name,
     * with or without the json extension, and the update and the undo file of an import test are
     * composed of the base const and an extension const, so all these forms are matched
     *
     * @param string $value the value of a file name const
     * @param string $file_path the path of the json file as the folder scan has returned it
     * @return bool false if the const value names another file
     */
    private function const_names_file(string $value, string $file_path): bool
    {
        $result = false;
        $base = $value;
        if (str_ends_with($base, files::JSON)) {
            $base = substr($base, 0, -strlen(files::JSON));
        }
        $names = [
            $base . files::JSON,
            $base . test_files::IMPORT_UPDATE_EXT . files::JSON,
            $base . test_files::IMPORT_UNDO_EXT . files::JSON
        ];
        foreach ($names as $name) {
            if ($file_path == $name) {
                $result = true;
            }
            if (str_ends_with($file_path, DIRECTORY_SEPARATOR . $name)) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @return string the const names of the import lists for the report description
     */
    private function load_list_names(): string
    {
        $names = array_keys(self::LOAD_LISTS_MESSAGE);
        $names = array_merge($names, array_keys(self::LOAD_LISTS_PATH));
        return implode(', ', $names);
    }

    /**
     * @param string $path the folder to scan for json import files
     * @return array the path of every json file below the given folder except the files of
     *               self::SKIP_PATHS, which are no zukunft.com import json
     */
    function json_file_list(string $path): array
    {
        $result = [];
        $dir_iterator = new RecursiveDirectoryIterator($path);
        foreach (new RecursiveIteratorIterator($dir_iterator) as $file) {
            if (str_ends_with($file->getFilename(), files::JSON)
                && !$this->is_skipped($file->getPathname())) {
                $result[] = $file->getPathname();
            }
        }
        sort($result);
        return $result;
    }

    /**
     * @param string $file_path the path of a json file as the folder scan has returned it
     * @return bool true if the file is in a folder that is not checked
     */
    private function is_skipped(string $file_path): bool
    {
        $result = false;
        foreach (self::SKIP_PATHS as $skip_path) {
            if (str_starts_with($file_path, $skip_path)) {
                $result = true;
            }
        }
        return $result;
    }

}