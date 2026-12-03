<?php

/*

    test/php/unit_ui/phrase_data_ui_tests.php - testing of the request cache filled from a phraseData answer
    -----------------------------------------

    the answer is the sample api/phrase_data/phrase_data_pv_install.json, so the test needs no backend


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

namespace Zukunft\ZukunftCom\test\php\unit_ui;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once html_paths::EXECUTE . 'calculator.php';
include_once html_paths::EXECUTE . 'calculator_definition_report.php';
include_once html_paths::EXECUTE . 'calculator_report.php';
include_once html_paths::EXECUTE . 'system_page.php';
include_once html_paths::EXECUTE . 'ui_list.php';
include_once html_paths::HELPER . 'config.php';
include_once html_paths::HELPER . 'data_object.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::PHRASE . 'phrase_data.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VIEW . 'view.php';
include_once html_paths::SHARED_CONST . 'files.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'api_types.php';
include_once html_paths::SHARED_TYPES . 'phrase_types.php';
include_once html_paths::SHARED_TYPES . 'verbs.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::CREATE . 'test_values.php';
include_once test_paths::CONST . 'triple_names.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\web\component\execute\calculator;
use DateTime;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator_definition_report;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator_report;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_page;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\helper\config as config_ui;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\html\pdf_writer;
use Zukunft\ZukunftCom\main\php\web\formula\formula_calc;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_data;
use Zukunft\ZukunftCom\main\php\web\result\result as result_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value_list as value_list_ui;
use Zukunft\ZukunftCom\main\php\web\word\triple as triple_ui;
use Zukunft\ZukunftCom\main\php\web\view\view;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class phrase_data_ui_tests
{

    // the id of the result that the test adds to the sample, which has no results
    const int RESULT_ID = 1;
    // a phrase name that the sample does not contain
    const string UNKNOWN_NAME = 'System Test Phrase Not In The Phrase Data';
    // a word of an answer without calculator triples
    const int NO_CALC_ID = 1;
    const string NO_CALC_NAME = 'System Test Word Without Calculator';
    // the texts of the pdf writer test and the number of rows that do not fit on one page
    const string PDF_BRACKET_TEXT = 'a (b)';
    const string PDF_HEAD = 'head';
    // the text operator of a page and the font objects that a pdf needs to show the glyph ids of a text
    const string PDF_SHOW_TEXT = ' Tj';
    const string PDF_FONT_ENCODING = '/Encoding /Identity-H';
    const string PDF_FONT_FILE = '/FontFile2';
    const int PDF_LONG_ROWS = 60;
    // the footer of the pdf writer test: the text on the left, the text in the middle, the start of the page text
    // and how often a text is repeated so that it does not fit the line
    const string PDF_FOOTER_LEFT = 'System Test Pod';
    const string PDF_FOOTER_TEXT = 'System Test Footer';
    const string PDF_FOOTER_PAGE = 'System Test Page ';
    const int PDF_FOOTER_LONG_REPEAT = 40;
    // the font of the footer texts and where the middle text of a portrait page starts, which the width of its glyphs gives
    const string PDF_FOOTER_FONT = ' /F1 7.00 Tf ';
    const string PDF_FOOTER_CENTER_POS = '263.48 18.00 Td';
    // the time of the definition pdf test, which is in the middle of its footer
    const string PDF_TIME = '2026-11-05 19:55';
    // a footer of a short word, a word that does not fit the line and a short word that would fit after the first
    const string PDF_GAP_FIRST = 'System';
    const string PDF_GAP_LONG = 'W';
    const int PDF_GAP_REPEAT = 200;
    const string PDF_GAP_LAST = 'Gap';
    // the size of an A4 portrait page and the position of the footer on the left of a page as the pdf writes them
    const string PDF_PORTRAIT_BOX = '/MediaBox [0 0 595 842]';
    const string PDF_LANDSCAPE_BOX = '/MediaBox [0 0 842 595]';
    const string PDF_FOOTER_POS = '36.00 18.00 Td';
    // a page with three main parts: two headings and a collapsed part, whose heading and the heading of a section are within it
    const string PDF_MAIN_PARTS_HTML = '<h2>System Test Main A</h2><p>System Test Text</p><h2>System Test Main B</h2>'
        . '<details><summary>System Test Main C</summary><h2>System Test Sub D</h2></details>'
        . '<section><h2>System Test Sub E</h2></section>';
    // the headings of two positions tables of the portfolio split report
    const string REPORT_FIRST_PORTFOLIO = 'First child portfolio';
    const string REPORT_SECOND_PORTFOLIO = 'Second child portfolio';
    const string REPORT_THIRD_PORTFOLIO = 'Third child portfolio';
    // the is a triple and the weight of the child that "Add child" adds, with ids that no object of the seed has, and
    // the weight of each of the three children after "Add child" (system_views_read_tests::SPLIT_CHILD_SHARE)
    const int THIRD_CHILD_LINK_ID = 99001;
    const string THIRD_CHILD_SHARE_ID = 'system_test_share_of_the_third_child';
    const float THREE_CHILDREN_SHARE = 0.23;
    // the ids of the limit values that the test of the field limits adds to the seed, which no value of the seed has
    const string LIMIT_PHRASE_ID = 'system_test_limit_of_the_phrase';
    const string LIMIT_ITEM_ID = 'system_test_limit_of_the_item';
    // the form of the fields of the test of the field limits
    const string LIMIT_FORM = 'calculator';
    // two units of the exchange rates of the portfolio split page, each the generated name of its triple
    const string RATE_UNIT_EUR = 'CHF per EUR';
    const string RATE_UNIT_SEK = 'CHF per SEK';
    // the label of an input of the box of the rates, the label of the former field per rate, the currency that the
    // portfolio split page uses and a currency whose cash has one number, as the use case names them
    const string RATE_CURRENCY_EUR = 'EUR';
    const string RATE_FIELD_LABEL = '>Exchange rate';
    const string PORTFOLIO_CURRENCY = 'CHF';
    const string RATE_CURRENCY_JPY = 'JPY';
    // the EUR rate as its input shows it, the label of the own save of the assumptions and its two triples, as the use
    // case names them
    const string RATE_EUR_SHOWN = '0.98';
    const string SAVE_FX_LABEL = 'Save FX rates';
    const array ASSUMPTIONS_SAVE_TRIPLES = ['portfolio split assumptions save', 'portfolio split assumptions save label'];
    // the hidden label var of the weight of the first child and of a rate, which joins the form of its field
    const string FIRST_CHILD_NAME_VAR = 'value="Target weight first child" form="';
    // the hidden label var of the weight of the second child, which the page has only with its target share
    const string SECOND_CHILD_NAME_VAR = 'value="Target weight second child" form="';
    // the value phrase of the children, whose number with the page phrase makes a child one of the page
    const string TARGET_SHARE = 'target share';
    const string RATE_NAME_VAR = 'value="Exchange rate" form="';
    // the line of the EUR rate of the box of the exchange rates in the definition pdf of the calculator editor
    const string REPORT_RATE_LINE = 'EUR 0.98 CHF per EUR';
    // the id of the scaled exchange rate that the test of the fields per unit adds to the seed
    const string RATE_MIO_ID = 'system_test_scaled_exchange_rate';
    // the cells of a csv line and the line, plain and with the chars that a cell is quoted for
    const array CSV_PLAIN_CELLS = ['LISP', '10', '117000'];
    const string CSV_PLAIN_LINE = 'LISP;10;117000';
    const array CSV_QUOTED_CELLS = ['Lindt; Sprüngli', 'the "PS"', "two\nlines"];
    const string CSV_QUOTED_LINE = "\"Lindt; Sprüngli\";\"the \"\"PS\"\"\";\"two\nlines\"";
    // the head line of the csv of the splitting walk and the start of its first row, as the snapshot of the page shows them
    const string CSV_WALK_HEAD = '#;Position;Original;Lot value CHF;Target first;First;Second;Parent;Cum. dev. first CHF';
    const string CSV_WALK_FIRST_ROW = '1;LISP;10;117000;';
    // the count of the first child of LISP, a result of the walk, and the stored original quantity of LISP in the walk
    const array JSON_WALK_COUNT_WORDS = [word_names::LISP, triple_names::FIRST_CHILD_PORTFOLIO, triple_names::SPLIT_COUNT];
    const string JSON_WALK_COUNT = '4';
    const array JSON_STORED_WORDS = [word_names::LISP, word_names::ORIGINAL, word_names::SHARES];
    // the number field of the price of LISP in the holdings table and its label var, both in the save form of the page
    const string HOLDING_PRICE_FIELD = 'value="117000" step="any" aria-label="LISP Price" form="' . views::CALCULATOR . '"';
    const string HOLDING_PRICE_NAME_VAR = 'value="LISP Price" form="' . views::CALCULATOR . '"';
    // a kind of stock of bank_position_csv.json that no holding of the portfolio split page is, so a class without numbers
    const string CLASS_WITHOUT_NUMBERS = 'alternative investment';
    // the format of a page of a pdf with the content that follows it and the number of pages
    const string PDF_PAGE_PATTERN = "~(/MediaBox \[[^\]]*\]).*?stream\n(.*?)\nendstream~s";
    const string PDF_PAGE_COUNT_PATTERN = '~/Count (\d+)~';
    // the headings of the splitting walk, which is on landscape pages, and of the part that follows on portrait pages
    const string REPORT_WALK = 'Splitting walk';
    const string REPORT_HOLDINGS = 'Holdings from the bank report';
    // a collapsed part with a table that is too wide for a portrait page with the normal text size
    const string PDF_WIDE_HEAD = 'System Test Wide';
    const string PDF_WIDE_CELL = 'System Test Column';
    const int PDF_WIDE_COLUMNS = 12;
    // a char beyond the latin chars, the same text with a latin char and the char in the ToUnicode map of the font
    const string PDF_SUB_TEXT = 'CO₂';
    const string PDF_SUB_LATIN = 'CO2';
    const string PDF_SUB_UNICODE = '<2082>';
    // a char that the font does not have, which the pdf shows as the missing glyph of the font
    const string PDF_MISSING_CHAR = "\u{E000}";
    const string PDF_MISSING_CODE = '<0000>';
    const string PDF_MISSING_UNICODE = '<0000> <FFFD>';
    const string PDF_MISSING_WRONG_UNICODE = '<0000> <E000>';
    // the subset names of the two font families in a pdf and a text with a char that Noto Sans does not have
    const string PDF_FONT_NOTO = '+NotoSans-Regular';
    const string PDF_FONT_DEJAVU = '+DejaVuSans ';
    const string PDF_NOTO_MISSING_START = 'a ';
    const string PDF_NOTO_MISSING_CHAR = '≈';
    const string PDF_NOTO_MISSING_END = ' b';
    // texts of the pv installation page that its definition pdf contains: the page title with the CO₂,
    // the number of an assumption with its unit and the start of the first source
    const string PV_PAGE_TITLE = 'PV lifetime CO₂ balance';
    const string PV_FIELD_NUMBER = '976 kilowatthours per kilowatt peak and year';
    const string PV_SOURCE_START = 'Stucki';
    // a value and a formula of the pv installation data as the technical setup of its definition pdf lists them
    const string PV_SETUP_VALUE = 'example PV installation, PV capacity, kWp, assumed = 10';
    const string PV_SETUP_EXPRESSION = '"PV embodied emission" = "PV embodied intensity" * "PV capacity"';
    // a page with three values, of which the first has a source that is sorted after the source of the last,
    // the source of the last has a lower case start, and the middle one has no source
    const string SORT_PAGE = 'System Test Sorted Values';
    const string SORT_SOURCE_A = 'a System Test Source';
    const string SORT_SOURCE_B = 'B System Test Source';
    const string SORT_NUM_A = '1';
    const string SORT_NUM_B = '2';
    const string SORT_NUM_NONE = '3';
    // three results of the page in the same order: by a formula sorted later, without a formula and by a formula with a lower case start
    const string SORT_FORMULA_A = 'a System Test Formula';
    const string SORT_FORMULA_B = 'B System Test Formula';
    const string SORT_RES_A = '4';
    const string SORT_RES_B = '5';
    const string SORT_RES_NONE = '6';
    // the ids of a page cache: a value with a number as id, a value with a compact key as its group id, a result with
    // the next number, the id that a value without id gets, which is above the ids of the values and of the results,
    // and the id that a result without id gets, which is above the new value
    const int CACHE_VALUE_ID = 1;
    const string CACHE_GROUP_KEY = 'f0-eu-ee-2j+3G+';
    const int CACHE_RESULT_ID = 2;
    const int CACHE_NEW_VALUE_ID = 3;
    const int CACHE_NEW_RESULT_ID = 4;
    // an id that is a number as text, which a new id must not repeat either, and the id above it
    const string CACHE_NUMBER_TEXT_ID = '5';
    const int CACHE_ABOVE_NUMBER_TEXT_ID = 6;
    // the json fields of the objects of the answer without the results
    const array OBJECT_FIELDS = [
        json_fields::WORDS,
        json_fields::TRIPLES,
        json_fields::FORMULAS,
        json_fields::SOURCES,
        json_fields::VALUES
    ];

    function run(test_cleanup $t): void
    {
        global $ui_sys;

        // start the test section (ts)
        $ts = 'unit ui phrase data ';
        $t->header($ts);

        $sample = $this->with_db_ids(json_decode(file_get_contents(test_files::PHRASE_DATA_PV_INSTALL), true));

        $t->subheader($ts . 'fill the request cache');
        $test_name = 'the sample fills the request cache without a message';
        $msg = new user_message();
        $dto = $this->filled($sample, $msg);
        $t->assert_msg($test_name, $msg);
        $test_name = '... with every word and triple as a phrase';
        $phr_count = count($sample[json_fields::WORDS]) + count($sample[json_fields::TRIPLES]);
        $t->assert($test_name, $dto->phr_lst->count(), $phr_count);
        $test_name = '... with the page triple built from its from phrase';
        $phr = $dto->phr_lst->get_by_name(triple_names::EXAMPLE_PV_INSTALLATION, $msg);
        $t->assert($test_name, $phr?->get_from()?->name() ?? '', triple_names::PV_INSTALLATION);
        // the calculator reads its tree from the phrases of the cache, so the tree is complete
        $test_name = '... so that the page phrase is a calculator';
        $t->assert_true($test_name, $phr != null and new calculator($phr, $dto->phr_lst)->is_calculator());
        $test_name = '... with every value';
        $t->assert($test_name, $dto->val_lst->count(), count($sample[json_fields::VALUES]));
        $test_name = '... every formula';
        $t->assert($test_name, $dto->frm_lst->count(), count($sample[json_fields::FORMULAS]));
        $test_name = '... and every source';
        $t->assert($test_name, $dto->src_lst->count(), count($sample[json_fields::SOURCES]));
        // the sample names the type of a triple by its code id, which the type cache knows
        $test_name = '... and the type of a triple from the type cache';
        $trp = $dto->phr_lst->get_by_name(triple_names::GRAM_PER_KWH, $msg)?->obj();
        $typ_id = $ui_sys->typ_lst_cache->phr_typ->id(phrase_types::MEASURE);
        $t->assert($test_name, $trp?->type_id($msg) ?? 0, $typ_id);

        $t->subheader($ts . 'results');
        $test_name = 'a result of the answer is added with its context and formula';
        $frm = $sample[json_fields::FORMULAS][0];
        $json = $sample;
        $json[json_fields::RESULTS] = [[
            json_fields::ID => self::RESULT_ID,
            json_fields::WORDS => [triple_names::EXAMPLE_PV_INSTALLATION],
            json_fields::FORMULA_NAME => $frm[json_fields::NAME],
            json_fields::NUMBER => 1,
            json_fields::CONTEXT => [triple_names::EXAMPLE_PV_INSTALLATION, triple_names::PV_INSTALLATION]
        ]];
        $msg = new user_message();
        $dto = $this->filled($json, $msg);
        $t->assert_msg($test_name, $msg);
        $res = $dto->res_lst->lst()[0] ?? null;
        $test_name = '... with the phrases of its context';
        $t->assert($test_name, $res?->src_grp?->phr_lst()->count() ?? 0, 2);
        $test_name = '... and the id of its formula';
        $t->assert($test_name, $res?->frm?->id() ?? 0, $frm[json_fields::ID]);
        // the page does not load the results of the selected phrase again
        $test_name = '... and the results of the selected phrase are complete';
        $sel_phr = $dto->phr_lst->get_by_name(triple_names::EXAMPLE_PV_INSTALLATION, $msg);
        $t->assert_true($test_name, $dto->has_results_of($sel_phr?->id() ?? 0));
        // negative: without a selection the results are added, but not marked as complete
        $test_name = 'the results of an answer without selection are added';
        unset($json[json_fields::SELECTION]);
        $dto = $this->filled($json, $msg);
        $t->assert($test_name, $dto->res_lst->count(), 1);
        $test_name = '... but not as the complete results of a phrase';
        $t->assert_false($test_name, $dto->has_results_of($sel_phr?->id() ?? 0));

        // negative: a name that the answer does not contain is reported and not loaded from the backend
        $t->subheader($ts . 'names that the answer does not contain');
        $test_name = 'a value with an unknown phrase is reported';
        $json = $sample;
        $json[json_fields::VALUES][0][json_fields::WORDS][] = self::UNKNOWN_NAME;
        $msg = new user_message();
        $dto = $this->filled($json, $msg);
        $t->assert_true($test_name, $msg->has_msg_id(msg_id::PHRASE_NAME_NOT_FOUND));
        $test_name = '... and named in the message';
        $t->assert_text_contains($test_name, $msg->text(), self::UNKNOWN_NAME);
        $test_name = '... but the value is kept with its known phrases';
        $t->assert($test_name, $dto->val_lst->count(), count($sample[json_fields::VALUES]));
        $test_name = 'a result of an unknown formula is reported';
        $json = $sample;
        $json[json_fields::RESULTS] = [[
            json_fields::ID => self::RESULT_ID,
            json_fields::WORDS => [triple_names::EXAMPLE_PV_INSTALLATION],
            json_fields::FORMULA_NAME => self::UNKNOWN_NAME,
            json_fields::NUMBER => 1
        ]];
        $msg = new user_message();
        $this->filled($json, $msg);
        $t->assert_true($test_name, $msg->has_msg_id(msg_id::IMPORT_TERM_NOT_FOUND));
        // the page loads no values of its own, if the answer has filled the cache completely
        $test_name = 'a complete page cache loads no values';
        $dto = $this->filled($sample, $msg);
        $dto->online = true;
        $dto->page_data_complete = true;
        $dto->load_values_of($dto->phr_lst, $msg);
        $t->assert_false($test_name, $dto->has_values_of($dto->phr_lst));
        // negative: the answer of a phrase without calculator triples gives no calculator
        $test_name = 'the answer of a phrase without calculator triples is no calculator';
        $json = [
            json_fields::SELECTION => [[json_fields::ID => self::NO_CALC_ID, json_fields::NAME => self::NO_CALC_NAME]],
            json_fields::WORDS => [[json_fields::ID => self::NO_CALC_ID, json_fields::NAME => self::NO_CALC_NAME]]
        ];
        $msg = new user_message();
        $dto = $this->filled($json, $msg);
        $phr = $dto->phr_lst->get_by_name(self::NO_CALC_NAME, $msg);
        $t->assert_false($test_name, $phr == null or new calculator($phr, $dto->phr_lst)->is_calculator());
        $t->assert_msg($test_name, $msg);
        $test_name = 'an empty answer fills nothing';
        $msg = new user_message();
        $dto = $this->filled([], $msg);
        $t->assert($test_name, $dto->phr_lst->count(), 0);
        $t->assert_msg($test_name, $msg);
        // a triple without a from phrase is valid data e.g. in USD or per km
        $test_name = 'a triple without a from phrase is no problem';
        $no_from = $sample[json_fields::TRIPLES][0];
        unset($no_from[json_fields::EX_FROM]);
        $no_from[json_fields::ID] = triple_names::IN_USD_ID;
        $no_from[json_fields::NAME] = triple_names::IN_USD;
        $json = $sample;
        $json[json_fields::TRIPLES][] = $no_from;
        $msg = new user_message();
        $dto = $this->filled($json, $msg);
        $t->assert_msg($test_name, $msg);
        $test_name = '... and it is part of the request cache';
        $no_from_phr = $dto->phr_lst->get_by_name(triple_names::IN_USD, $msg);
        $t->assert($test_name, $no_from_phr?->name() ?? '', triple_names::IN_USD);
        // negative: a from phrase that the answer does not contain is still reported
        $test_name = 'a triple with an unknown from phrase is reported';
        $no_from[json_fields::EX_FROM] = self::UNKNOWN_NAME;
        $json = $sample;
        $json[json_fields::TRIPLES][] = $no_from;
        $msg = new user_message();
        $this->filled($json, $msg);
        $t->assert_text_contains($test_name, $msg->text(), self::UNKNOWN_NAME);
        // negative: a to phrase that the answer does not contain too
        $test_name = 'a triple with an unknown to phrase is reported';
        $no_to = $sample[json_fields::TRIPLES][0];
        $no_to[json_fields::ID] = triple_names::IN_USD_ID;
        $no_to[json_fields::NAME] = triple_names::IN_USD;
        $no_to[json_fields::EX_TO] = self::UNKNOWN_NAME;
        $json = $sample;
        $json[json_fields::TRIPLES][] = $no_to;
        $msg = new user_message();
        $this->filled($json, $msg);
        $t->assert_text_contains($test_name, $msg->text(), self::UNKNOWN_NAME);

        $this->page_tests($t, $ts, $sample);
        $this->report_tests($t, $ts);
    }

    /**
     * the pdf writer and the pdf report of the portfolio split, created from a phraseData answer of the page
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function report_tests(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'pdf writer');
        $test_name = 'a pdf has the header, the end and at least one page';
        $msg = new user_message();
        $pdf = new pdf_writer($msg);
        $empty_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $empty_pdf, '%PDF-');
        $t->assert_text_contains($test_name, $empty_pdf, '/Count 1');
        $t->assert_text_contains($test_name, $empty_pdf, '%%EOF');
        $test_name = '... and the fonts without a message';
        $t->assert_msg($test_name, $msg);
        $test_name = 'a text is written as the glyph ids of the font, so that a bracket needs no escape';
        $pdf = new pdf_writer($msg);
        $pdf->text(self::PDF_BRACKET_TEXT);
        $bracket_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $bracket_pdf, $this->pdf_string(self::PDF_BRACKET_TEXT) . self::PDF_SHOW_TEXT);
        $test_name = '... with the subset of the font embedded';
        $t->assert_text_contains($test_name, $bracket_pdf, self::PDF_FONT_ENCODING);
        $t->assert_text_contains($test_name, $bracket_pdf, self::PDF_FONT_FILE);
        $test_name = 'a long table continues on the next page';
        $pdf = new pdf_writer($msg);
        $pdf->table([self::PDF_HEAD], array_fill(0, self::PDF_LONG_ROWS, ['1']), [true]);
        $t->assert_text_contains($test_name, $pdf->output(), '/Count 2');
        $test_name = 'a jpeg image is embedded';
        $pdf = new pdf_writer($msg);
        $is_jpeg = $pdf->image(file_get_contents(files::REPORT_LOGO_DEFAULT));
        $t->assert_true($test_name, $is_jpeg);
        // negative: anything else is refused, so that the report can fall back to the default logo
        $test_name = '... but no other file';
        $t->assert_false($test_name, $pdf->image(self::PDF_HEAD));
        $test_name = '... and no empty file';
        $t->assert_false($test_name, $pdf->image(''));
        $test_name = '... and no incomplete jpeg';
        $t->assert_false($test_name, $pdf->image(pdf_writer::JPEG_START));
        $test_name = 'a pdf can have portrait pages';
        $t->assert_text_contains($test_name, new pdf_writer($msg, true)->output(), self::PDF_PORTRAIT_BOX);
        // negative: landscape stays the default, e.g. for the wide tables of the calculator report
        $test_name = '... but has landscape pages by default';
        $t->assert_text_contains($test_name, new pdf_writer($msg)->output(), self::PDF_LANDSCAPE_BOX);
        // e.g. a wide table on landscape pages within a document on portrait pages
        $test_name = 'a page break can change the format of the next pages';
        $pdf = new pdf_writer($msg, true);
        $pdf->text(self::PDF_HEAD);
        $pdf->page_break(false);
        $pdf->text(self::PDF_HEAD);
        $mixed_format_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $mixed_format_pdf, self::PDF_PORTRAIT_BOX);
        $t->assert_text_contains($test_name, $mixed_format_pdf, self::PDF_LANDSCAPE_BOX);
        // negative: a page break without a format keeps the format of the current page
        $test_name = '... but a page break without a format keeps it';
        $pdf = new pdf_writer($msg, true);
        $pdf->text(self::PDF_HEAD);
        $pdf->page_break();
        $pdf->text(self::PDF_HEAD);
        $t->assert_text_not_contains($test_name, $pdf->output(), self::PDF_LANDSCAPE_BOX);
        $test_name = 'a narrow table fits a portrait page';
        $pdf = new pdf_writer($msg);
        $t->assert_true($test_name, $pdf->fits_portrait([self::PDF_HEAD], [[self::PDF_HEAD]]));
        // negative: a wide table would be scaled down on a portrait page
        $test_name = '... but not a wide table';
        $wide_row = array_fill(0, self::PDF_WIDE_COLUMNS, self::PDF_WIDE_CELL);
        $t->assert_false($test_name, $pdf->fits_portrait([], [$wide_row]));
        // the footer is written with the file, because only then the number of pages is known
        $test_name = 'each page has the footer with its number and the number of all pages';
        $pdf = new pdf_writer($msg, true);
        $pdf->set_footer(self::PDF_FOOTER_LEFT, self::PDF_FOOTER_TEXT,
            fn(int $page, int $count): string => self::PDF_FOOTER_PAGE . $page . '/' . $count);
        $pdf->table([self::PDF_HEAD], array_fill(0, 2 * self::PDF_LONG_ROWS, ['1']), [true]);
        $footer_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $footer_pdf, $this->pdf_string(self::PDF_FOOTER_PAGE . '1/2'));
        $t->assert_text_contains($test_name, $footer_pdf, $this->pdf_string(self::PDF_FOOTER_PAGE . '2/2'));
        $test_name = '... the text on the left';
        $left_txt = self::PDF_FOOTER_POS . self::PDF_FOOTER_FONT . $this->pdf_string(self::PDF_FOOTER_LEFT);
        $t->assert_text_contains($test_name, $footer_pdf, $left_txt);
        $test_name = '... and the text in the middle of the page';
        $center_txt = self::PDF_FOOTER_CENTER_POS . self::PDF_FOOTER_FONT . $this->pdf_string(self::PDF_FOOTER_TEXT);
        $t->assert_text_contains($test_name, $footer_pdf, $center_txt);
        // negative: the text in the middle is not written at the left side
        $test_name = '... and not on the left';
        $center_left_txt = self::PDF_FOOTER_POS . self::PDF_FOOTER_FONT . $this->pdf_string(self::PDF_FOOTER_TEXT);
        $t->assert_text_not_contains($test_name, $footer_pdf, $center_left_txt);
        // negative: a pdf without a footer has no footer line
        $test_name = '... but a pdf without a footer has none';
        $t->assert_text_not_contains($test_name, new pdf_writer($msg, true)->output(), self::PDF_FOOTER_POS);
        // the plain text of a pdf e.g. for a test resource of which git shows each changed line
        $test_name = 'the plain text of a pdf has the cells of a table row in one line';
        $pdf = new pdf_writer($msg, true);
        $pdf->table([self::PDF_HEAD, self::PDF_HEAD], [['1', '2']], [false, true]);
        $pdf->output();
        $head_line = self::PDF_HEAD . pdf_writer::TEXT_CELL_SEP . self::PDF_HEAD;
        $row_line = '1' . pdf_writer::TEXT_CELL_SEP . '2';
        $t->assert($test_name, $pdf->plain_text(), $head_line . "\n" . $row_line . "\n\n");
        $test_name = '... and each page its footer and an empty line';
        $pdf = new pdf_writer($msg, true);
        $pdf->set_footer(self::PDF_FOOTER_LEFT, self::PDF_FOOTER_TEXT,
            fn(int $page, int $count): string => self::PDF_FOOTER_PAGE . $page);
        $pdf->text(self::PDF_HEAD);
        $pdf->page_break();
        $pdf->text(self::PDF_HEAD);
        $pdf->output();
        $footer_line = self::PDF_FOOTER_LEFT . pdf_writer::TEXT_CELL_SEP . self::PDF_FOOTER_TEXT . pdf_writer::TEXT_CELL_SEP;
        $first_page = self::PDF_HEAD . "\n" . $footer_line . self::PDF_FOOTER_PAGE . "1\n\n";
        $second_page = self::PDF_HEAD . "\n" . $footer_line . self::PDF_FOOTER_PAGE . "2\n\n";
        $t->assert($test_name, $pdf->plain_text(), $first_page . $second_page);
        $test_name = 'a footer text in the middle that does not fit the line is shortened';
        $pdf = new pdf_writer($msg, true);
        $pdf->set_footer(self::PDF_FOOTER_LEFT, str_repeat(self::PDF_FOOTER_TEXT . ' ', self::PDF_FOOTER_LONG_REPEAT),
            fn(int $page, int $count): string => self::PDF_FOOTER_PAGE . $page);
        $short_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $short_pdf, $this->pdf_string_end(pdf_writer::FOOTER_CUT) . self::PDF_SHOW_TEXT);
        // negative: the text on the left stays complete
        $test_name = '... but not the text on the left';
        $t->assert_text_contains($test_name, $short_pdf, $left_txt);
        $test_name = 'a footer text on the left that does not fit the line is shortened';
        $pdf = new pdf_writer($msg, true);
        $pdf->set_footer(str_repeat(self::PDF_FOOTER_LEFT . ' ', self::PDF_FOOTER_LONG_REPEAT), self::PDF_FOOTER_TEXT,
            fn(int $page, int $count): string => self::PDF_FOOTER_PAGE . $page);
        $long_left_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $long_left_pdf, $this->pdf_string_end(pdf_writer::FOOTER_CUT) . self::PDF_SHOW_TEXT);
        // negative: then the line has no space for the text in the middle, which is left out and never overlaps
        $test_name = '... and leaves out the text in the middle';
        $t->assert_text_not_contains($test_name, $long_left_pdf, $this->pdf_string(self::PDF_FOOTER_TEXT));
        // negative: the words up to the first that does not fit, never a later shorter word after a gap
        $test_name = 'a shortened footer text has its words up to the first that does not fit';
        $gap_txt = self::PDF_GAP_FIRST . ' ' . str_repeat(self::PDF_GAP_LONG, self::PDF_GAP_REPEAT) . ' ' . self::PDF_GAP_LAST;
        $pdf = new pdf_writer($msg, true);
        $pdf->set_footer(self::PDF_FOOTER_LEFT, $gap_txt, fn(int $page, int $count): string => self::PDF_FOOTER_PAGE . $page);
        $gap_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $gap_pdf, $this->pdf_string(self::PDF_GAP_FIRST . pdf_writer::FOOTER_CUT));
        $test_name = '... and not a shorter word after the first that does not fit';
        $t->assert_text_not_contains($test_name, $gap_pdf, $this->pdf_string_start(self::PDF_GAP_FIRST . ' ' . self::PDF_GAP_LAST));

        // the font has the chars beyond the latin chars of the old pdf encodings, e.g. the CO₂ of a page
        $test_name = 'a char beyond the latin chars is shown with its own glyph';
        $pdf = new pdf_writer($msg);
        $pdf->text(self::PDF_SUB_TEXT);
        $sub_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $sub_pdf, $this->pdf_string(self::PDF_SUB_TEXT));
        $t->assert_text_not_contains($test_name, $sub_pdf, $this->pdf_string(self::PDF_SUB_LATIN));
        $test_name = '... that a reader can copy as the char';
        $t->assert_text_contains($test_name, $sub_pdf, self::PDF_SUB_UNICODE);
        // negative: a char that the font does not have is the missing glyph and no other char
        $test_name = '... but a char that the font does not have is shown as the missing glyph';
        $missing_code = new pdf_writer($msg)->text_code(self::PDF_MISSING_CHAR);
        $t->assert($test_name, $missing_code, self::PDF_MISSING_CODE);
        // the missing glyph stands for every char that the font does not have, so a reader copies the replacement char
        $test_name = '... which a reader copies as the replacement char';
        $pdf = new pdf_writer($msg);
        $pdf->text(self::PDF_MISSING_CHAR);
        $missing_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $missing_pdf, self::PDF_MISSING_UNICODE);
        // negative: not as the first char that the font does not have, which would be wrong for all others
        $test_name = '... and not as the char that it replaces';
        $t->assert_text_not_contains($test_name, $missing_pdf, self::PDF_MISSING_WRONG_UNICODE);

        // Noto Sans is the alternative font family, which lacks e.g. the ≈ that DejaVu Sans shows instead
        $test_name = 'a pdf can use Noto Sans';
        $pdf = new pdf_writer($msg, false, pdf_writer::FAMILY_NOTO);
        $pdf->text(self::PDF_SUB_TEXT);
        $noto_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $noto_pdf, self::PDF_FONT_NOTO);
        // negative: a text that Noto Sans can show completely embeds no other font
        $test_name = '... without the fallback font if Noto Sans has every char';
        $t->assert_text_not_contains($test_name, $noto_pdf, self::PDF_FONT_DEJAVU);
        $test_name = '... and a char that Noto Sans does not have in the fallback font DejaVu Sans';
        $pdf = new pdf_writer($msg, false, pdf_writer::FAMILY_NOTO);
        $pdf->text(self::PDF_NOTO_MISSING_START . self::PDF_NOTO_MISSING_CHAR . self::PDF_NOTO_MISSING_END);
        $mixed_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $mixed_pdf, self::PDF_FONT_NOTO);
        $t->assert_text_contains($test_name, $mixed_pdf, self::PDF_FONT_DEJAVU);
        $test_name = '... with the glyph of DejaVu Sans and not the missing glyph';
        $t->assert_text_contains($test_name, $mixed_pdf, $this->pdf_string(self::PDF_NOTO_MISSING_CHAR) . self::PDF_SHOW_TEXT);

        // each main part of a page starts on a new page, but not a part within it
        $test_name = 'each main part of the page starts on a new page of the pdf';
        $pdf = new pdf_writer($msg);
        new calculator_report()->add_html($pdf, self::PDF_MAIN_PARTS_HTML, true);
        $t->assert_text_contains($test_name, $pdf->output(), '/Count 3 ');
        // negative: without the option the parts follow each other, e.g. in the portfolio report
        $test_name = '... but not without the option';
        $pdf = new pdf_writer($msg);
        new calculator_report()->add_html($pdf, self::PDF_MAIN_PARTS_HTML);
        $t->assert_text_contains($test_name, $pdf->output(), '/Count 1 ');
        // a main part with a table that is too wide for a portrait page is on a landscape page, e.g. the splitting walk
        $test_name = 'a main part with a wide table is on a landscape page';
        $wide_cells = str_repeat('<td>' . self::PDF_WIDE_CELL . '</td>', self::PDF_WIDE_COLUMNS);
        $wide_html = self::PDF_MAIN_PARTS_HTML . '<details><summary>' . self::PDF_WIDE_HEAD . '</summary>'
            . '<table><tr>' . $wide_cells . '</tr></table></details>';
        $pdf = new pdf_writer($msg, true);
        new calculator_report()->add_html($pdf, $wide_html, true, true);
        $wide_pdf = $pdf->output();
        $t->assert_text_contains($test_name, $wide_pdf, self::PDF_LANDSCAPE_BOX);
        $test_name = '... and the other main parts on portrait pages';
        $t->assert_text_contains($test_name, $wide_pdf, self::PDF_PORTRAIT_BOX);
        // negative: without the option the report keeps the format of its pages and scales the table down
        $test_name = '... but not without the option';
        $pdf = new pdf_writer($msg, true);
        new calculator_report()->add_html($pdf, $wide_html, true);
        $t->assert_text_not_contains($test_name, $pdf->output(), self::PDF_LANDSCAPE_BOX);

        // the pdf of the calculator editor repeats the calculator page with the names of the editor fields
        $t->subheader($ts . 'calculator definition report');
        $msg = new user_message();
        $pv_json = json_decode(file_get_contents(test_files::PHRASE_DATA_PV_INSTALL), true);
        $def_pdf = new calculator_definition_report()->pdf($pv_json, new DateTime(self::PDF_TIME), $msg);
        $test_name = 'the definition pdf of the calculator editor has portrait pages';
        $t->assert_text_contains($test_name, $def_pdf, self::PDF_PORTRAIT_BOX);
        $test_name = '... the logo';
        $t->assert_text_contains($test_name, $def_pdf, '/DCTDecode');
        $test_name = '... the page title of the editor field';
        $field_name = msg_id::CALC_EDITOR_PAGE_TITLE->text() . calculator_definition_report::FIELD_END;
        $t->assert_text_contains($test_name, $def_pdf, $this->pdf_string($field_name));
        $t->assert_text_contains($test_name, $def_pdf, $this->pdf_string(self::PV_PAGE_TITLE));
        $test_name = '... the number of an input field with its unit';
        $t->assert_text_contains($test_name, $def_pdf, $this->pdf_string(self::PV_FIELD_NUMBER));
        // the box of the rates as a line per rate, because the pdf shows the numbers and no input
        $test_name = '... each rate of the box of the exchange rates';
        $ps_json = json_decode(file_get_contents(test_files::PHRASE_DATA_PORTFOLIO_SPLIT), true);
        $ps_pdf = new calculator_definition_report()->pdf($ps_json, new DateTime(self::PDF_TIME), $msg);
        $t->assert_text_contains($test_name, $ps_pdf, $this->pdf_string(self::REPORT_RATE_LINE));
        $test_name = '... the sources numbered like the references of the page';
        $source_start = calculator_report::NUMBER_START . '1' . calculator_report::NUMBER_END . self::PV_SOURCE_START;
        $t->assert_text_contains($test_name, $def_pdf, $this->pdf_string_start($source_start));
        $test_name = '... and the footer on each page';
        preg_match('~/Count (\d+)~', $def_pdf, $count_match);
        $def_pages = (int)($count_match[1] ?? 0);
        $t->assert_greater($test_name, 1, $def_pages);
        $t->assert($test_name, substr_count($def_pdf, self::PDF_FOOTER_POS), $def_pages);
        $test_name = '... with the pod that has created the pdf on the left';
        $pod_txt = self::PDF_FOOTER_POS . self::PDF_FOOTER_FONT . $this->pdf_string(POD_NAME);
        $pod_count = substr_count($def_pdf, $pod_txt);
        $t->assert($test_name, $pod_count, $def_pages);
        // negative: the time is in the middle behind the name of the page and not again in the page number on the right
        $test_name = '... and the time once per page behind the name';
        $time_txt = $this->pdf_string_end(calculator_report::FOOTER_TIME_SEPARATOR . self::PDF_TIME);
        $time_count = substr_count($def_pdf, $time_txt);
        $t->assert($test_name, $time_count, $def_pages);
        // after the page every object of the data that defines it, also the ones that the page does not show
        $test_name = 'the definition pdf ends with the technical setup';
        $t->assert_text_contains($test_name, $def_pdf, $this->pdf_string(msg_id::CALCULATOR_DEFINITION_SETUP->text()));
        $test_name = '... with each value by its phrases and its number';
        $t->assert_text_contains($test_name, $def_pdf, $this->pdf_string(self::PV_SETUP_VALUE));
        $test_name = '... and each formula with its expression';
        $t->assert_text_contains($test_name, $def_pdf, $this->pdf_string(self::PV_SETUP_EXPRESSION));
        // the values of one source are together under a heading with the name of the source, sorted without the case
        $test_name = '... with the values grouped by their source';
        $src_doc = [json_fields::SELECTION => [self::SORT_PAGE], json_fields::VALUES => [
            [json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_NUM_B, json_fields::SOURCE => self::SORT_SOURCE_B],
            [json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_NUM_NONE],
            [json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_NUM_A, json_fields::SOURCE => self::SORT_SOURCE_A]
        ], json_fields::RESULTS => [
            [json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_RES_B, json_fields::FORMULA => self::SORT_FORMULA_B],
            [json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_RES_NONE],
            [json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_RES_A, json_fields::FORMULA => self::SORT_FORMULA_A]
        ]];
        $src_pdf = new calculator_definition_report()->pdf($src_doc, new DateTime(), $msg);
        $val_a = $this->pdf_string_end(calculator_definition_report::NUMBER_SEPARATOR . self::SORT_NUM_A);
        $val_b = $this->pdf_string_end(calculator_definition_report::NUMBER_SEPARATOR . self::SORT_NUM_B);
        $val_none = $this->pdf_string_end(calculator_definition_report::NUMBER_SEPARATOR . self::SORT_NUM_NONE);
        $t->assert_text_order($test_name, $src_pdf, $val_a, $val_b);
        $test_name = '... under a heading that names the source';
        $head_a = $this->pdf_string_end(' ' . self::SORT_SOURCE_A);
        $t->assert_text_order($test_name, $src_pdf, $head_a, $val_a);
        // negative: a value without a source is not sorted before the values of a source
        $test_name = '... and the values without a source last';
        $head_none = $this->pdf_string(msg_id::CALCULATOR_DEFINITION_VALUES_NO_SOURCE->text());
        $t->assert_text_order($test_name, $src_pdf, $val_b, $head_none);
        $test_name = '... under their own heading';
        $t->assert_text_order($test_name, $src_pdf, $head_none, $val_none);
        // the results of one formula are together under a heading with the name of the formula
        $test_name = '... and the results grouped by their formula';
        $res_a = $this->pdf_string_end(calculator_definition_report::NUMBER_SEPARATOR . self::SORT_RES_A);
        $res_b = $this->pdf_string_end(calculator_definition_report::NUMBER_SEPARATOR . self::SORT_RES_B);
        $res_none = $this->pdf_string_end(calculator_definition_report::NUMBER_SEPARATOR . self::SORT_RES_NONE);
        $t->assert_text_order($test_name, $src_pdf, $res_a, $res_b);
        $test_name = '... under a heading that names the formula';
        $frm_head_a = $this->pdf_string_end(' ' . self::SORT_FORMULA_A);
        $t->assert_text_order($test_name, $src_pdf, $frm_head_a, $res_a);
        // negative: a result without a formula is not sorted before the results of a formula
        $test_name = '... and the results without a formula last';
        $frm_head_none = $this->pdf_string(msg_id::CALCULATOR_DEFINITION_RESULTS_NO_FORMULA->text());
        $t->assert_text_order($test_name, $src_pdf, $res_b, $frm_head_none);
        $test_name = '... under their own heading of the results';
        $t->assert_text_order($test_name, $src_pdf, $frm_head_none, $res_none);
        // negative: data without the calculator triples e.g. the hand made sample of the editor defines no page
        $test_name = 'the definition pdf of data without a calculator has only the technical setup';
        $sample = json_decode(file_get_contents(test_files::CALCULATOR_EDITOR_SAMPLE), true);
        $no_calc_pdf = new calculator_definition_report()->pdf($sample, new DateTime(), $msg);
        $t->assert_text_contains($test_name, $no_calc_pdf, $this->pdf_string(msg_id::CALCULATOR_DEFINITION_SETUP->text()));
        $test_name = '... and no editor field';
        $t->assert_text_not_contains($test_name, $no_calc_pdf, $this->pdf_string($field_name));

        // a value and a result of the same phrases have the same group id, so a new id that repeats the id of a
        // result would show the value instead of the result, e.g. the empty break-even of the NPP vote
        $test_name = 'the page cache keeps the group id of a value that is a compact key';
        $cache_doc = [json_fields::SELECTION => [self::SORT_PAGE], json_fields::VALUES => [
            [json_fields::ID => self::CACHE_VALUE_ID, json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_NUM_A],
            [json_fields::ID => self::CACHE_GROUP_KEY, json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_NUM_B],
            [json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_NUM_NONE]
        ], json_fields::RESULTS => [
            [json_fields::ID => self::CACHE_RESULT_ID, json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_RES_A]
        ]];
        $cache_dto = new calculator_definition_report()->page_cache($cache_doc, $msg);
        $cache_values = $cache_dto->page_data[json_fields::VALUES];
        $key_id = $cache_values[1][json_fields::ID];
        $t->assert($test_name, $key_id, self::CACHE_GROUP_KEY);
        $test_name = '... and gives a value without id the next id above the ids of the values and of the results';
        $new_id = $cache_values[2][json_fields::ID];
        $t->assert($test_name, $new_id, self::CACHE_NEW_VALUE_ID);
        // negative: an id that is a number is not replaced either
        $test_name = '... but keeps the id of a value that has a number as id';
        $int_id = $cache_values[0][json_fields::ID];
        $t->assert($test_name, $int_id, self::CACHE_VALUE_ID);
        $test_name = '... and a result without id the next id above the new value';
        $res_doc = $cache_doc;
        $res_doc[json_fields::RESULTS][] = [json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_RES_B];
        $res_dto = new calculator_definition_report()->page_cache($res_doc, $msg);
        $new_res_id = $res_dto->page_data[json_fields::RESULTS][1][json_fields::ID];
        $t->assert($test_name, $new_res_id, self::CACHE_NEW_RESULT_ID);
        $test_name = '... and a value with an empty id the next id above an id that is a number as text';
        $text_doc = [json_fields::SELECTION => [self::SORT_PAGE], json_fields::VALUES => [
            [json_fields::ID => self::CACHE_NUMBER_TEXT_ID, json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_NUM_A],
            [json_fields::ID => '', json_fields::WORDS => [self::SORT_PAGE], json_fields::NUMBER => self::SORT_NUM_B]
        ]];
        $text_dto = new calculator_definition_report()->page_cache($text_doc, $msg);
        $text_values = $text_dto->page_data[json_fields::VALUES];
        $empty_id = $text_values[1][json_fields::ID];
        $t->assert($test_name, $empty_id, self::CACHE_ABOVE_NUMBER_TEXT_ID);
        // negative: the id that is a number as text is kept as it is
        $test_name = '... but keeps the id that is a number as text';
        $text_id = $text_values[0][json_fields::ID];
        $t->assert($test_name, $text_id, self::CACHE_NUMBER_TEXT_ID);

        // a child that the save has added has no stored results, so the page copies those of the first child; the
        // seed of the current snapshot without the results of the second child must give the numbers of the full one
        $t->subheader($ts . 'results of an instance without stored results');
        $seed = $t->page_seed($t->path_file(test_paths::RESOURCE . test_paths::HTML . test_paths::USE_CASES
            . test_files::PORTFOLIO_SPLIT_CALCULATOR_JS . test_files::HTML));
        $full_msg = new user_message();
        $full_lst = $this->portfolio_numbers($seed, $full_msg);
        $part_seed = $seed;
        $part_seed[json_fields::RESULTS] = array_values(array_filter($seed[json_fields::RESULTS] ?? [],
            fn(array $res) => !in_array(triple_names::PORTFOLIO_SECOND_CHILD, $res[json_fields::WORDS] ?? [])));
        $part_msg = new user_message();
        $part_lst = $this->portfolio_numbers($part_seed, $part_msg);
        $full_nums = $this->instance_numbers($full_lst, triple_names::PORTFOLIO_SECOND_CHILD);
        $part_nums = $this->instance_numbers($part_lst, triple_names::PORTFOLIO_SECOND_CHILD);
        $test_name = 'a child without stored results gets the results of the first child';
        $t->assert($test_name, count($part_nums), count($full_nums));
        $test_name = '... with the numbers of the stored results';
        $t->assert($test_name, $this->differing_numbers($full_nums, $part_nums), []);
        $test_name = '... and each of them calculated';
        $part_missing = $part_msg->has_msg_id(msg_id::CALCULATOR_INSTANCE_RESULTS_MISSING);
        $t->assert($test_name, $part_missing, false);
        // negative: a page whose instances all have their stored results copies none
        $test_name = 'a page whose children all have stored results copies none';
        $full_copies = array_filter($full_lst->lst(), fn($val) => $val instanceof result_ui and $val->id() == 0);
        $t->assert($test_name, count($full_copies), 0);

        // the limits of a field by its input item first, because the field phrase is shared with other pages, e.g. the
        // range of the USD/CHF rate of the ABB page is no range of the DKK rate of the portfolio split page; the test
        // sets its own limits, so that it does not depend on the limits of the use cases in the seed
        $t->subheader($ts . 'field limits of an input item');
        $lim_msg = new user_message();
        $lim_seed = $seed;
        $lim_seed[json_fields::VALUES] = array_values(array_filter($seed[json_fields::VALUES] ?? [],
            fn(array $val) => !in_array(triples::FIELD_LIMIT_DOWN, $val[json_fields::WORDS] ?? [])));
        $lim_seed[json_fields::VALUES][] = [json_fields::ID => self::LIMIT_PHRASE_ID, json_fields::NUMBER => 0.6,
            json_fields::WORDS => [triple_names::EXCHANGE_RATE, triples::FIELD_LIMIT_DOWN]];
        $test_name = 'a field of an item without its own limit has the limit of its phrase';
        $phr_html = $this->assumption_fields($lim_seed, $lim_msg);
        $t->assert_text_contains($test_name, $phr_html, 'min="0.6"');
        $lim_seed[json_fields::VALUES][] = [json_fields::ID => self::LIMIT_ITEM_ID, json_fields::NUMBER => 0,
            json_fields::WORDS => [triple_names::PORTFOLIO_EXCHANGE_RATE_ITEM, triples::FIELD_LIMIT_DOWN]];
        $test_name = 'the limit of the input item comes before the limit of its phrase';
        $item_html = $this->assumption_fields($lim_seed, $lim_msg);
        $t->assert_text_contains($test_name, $item_html, 'min="0"');
        $test_name = '... so the field has not the limit of the phrase';
        $t->assert_text_not_contains($test_name, $item_html, 'min="0.6"');

        // the exchange rates rank the same and differ only by their unit, so each gets an input in the box of the rates
        $t->subheader($ts . 'a box per unit');
        $unit_msg = new user_message();
        $test_name = 'the exchange rate has an input per rate';
        $unit_html = $this->assumption_fields($seed, $unit_msg);
        $eur_id = $this->value_id_by_words($seed, [triple_names::EXCHANGE_RATE, self::RATE_UNIT_EUR]);
        $eur_label = '<label for="' . url_var::NUMERIC_VALUE . $eur_id . '">' . self::RATE_CURRENCY_EUR . '</label>';
        $t->assert_text_contains($test_name, $unit_html, $eur_label);
        $test_name = '... also of the rate that is not the first';
        $t->assert_text_contains($test_name, $unit_html, self::RATE_UNIT_SEK);
        $test_name = '... keyed by the value, because the field phrase is the same';
        $t->assert_text_contains($test_name, $unit_html, 'name="' . url_var::NUMERIC_VALUE . $eur_id . '"');
        // negative: the box replaces the fields, so the label of the item is not repeated per rate
        $test_name = '... in one box without a field per rate';
        $t->assert_text_not_contains($test_name, $unit_html, self::RATE_FIELD_LABEL);
        // negative: without results no rate is an operand, so a value with a scaling ranks the same as the rates
        $test_name = 'values that differ by another phrase than the unit keep one field';
        $mio_seed = $seed;
        $mio_seed[json_fields::RESULTS] = [];
        $mio_seed[json_fields::VALUES][] = [json_fields::ID => self::RATE_MIO_ID, json_fields::NUMBER => 0.5,
            json_fields::WORDS => [triple_names::EXCHANGE_RATE, word_names::MIO]];
        $mio_html = $this->assumption_fields($mio_seed, $unit_msg);
        $t->assert_text_not_contains($test_name, $mio_html, self::RATE_UNIT_SEK);

        // the currency of the portfolio is a selector of the currencies, which only select their phrase
        $t->subheader($ts . 'portfolio currency');
        $test_name = 'the portfolio currency is a selector with the currency of the page selected';
        $t->assert_text_contains($test_name, $unit_html, ' selected >' . self::PORTFOLIO_CURRENCY . '</option>');
        // negative: an option of a has a list takes no own number e.g. not the cash in JPY
        $test_name = '... and an option without the number of its cash';
        $t->assert_text_contains($test_name, $unit_html, ' >' . self::RATE_CURRENCY_JPY . '</option>');

        // the assumptions with their own save keyword join a form of their own, so that only their button saves them
        $t->subheader($ts . 'own save of the assumptions');
        $save_msg = new user_message();
        $test_name = 'the exchange rates join the form of the assumptions';
        $save_html = $this->calculator_input_html($seed, $save_msg);
        $asm_form = self::LIMIT_FORM . system_page::CALC_ASSUMPTION_FORM_SUFFIX;
        $eur_input = 'id="' . url_var::NUMERIC_VALUE . $eur_id . '" value="' . self::RATE_EUR_SHOWN . '" form="';
        $t->assert_text_contains($test_name, $save_html, $eur_input . $asm_form . '"');
        $test_name = '... which is the form of their own save button';
        $t->assert_text_contains($test_name, $save_html, ' id="' . $asm_form . '">');
        $test_name = '... with the label of the keyword';
        $t->assert_text_contains($test_name, $save_html, self::SAVE_FX_LABEL);
        // negative: the inputs e.g. the weights of the children stay in the form of the main save
        $test_name = '... but the inputs stay in the form of the inputs';
        $t->assert_text_contains($test_name, $save_html, self::FIRST_CHILD_NAME_VAR . self::LIMIT_FORM . '"');
        $test_name = '... which sends no rate';
        $t->assert_text_not_contains($test_name, $save_html, self::RATE_NAME_VAR . self::LIMIT_FORM . '"');
        // negative: assumptions without the keyword e.g. of the other pages join the form of the inputs
        $test_name = 'without the save keyword the rates join the form of the inputs';
        $no_save_seed = $seed;
        $no_save_seed[json_fields::TRIPLES] = array_values(array_filter($seed[json_fields::TRIPLES] ?? [],
            fn(array $trp) => !in_array($trp[json_fields::NAME] ?? '', self::ASSUMPTIONS_SAVE_TRIPLES)));
        $no_save_html = $this->calculator_input_html($no_save_seed, $save_msg);
        $t->assert_text_contains($test_name, $no_save_html, $eur_input . self::LIMIT_FORM . '"');
        $test_name = '... and have no save button of their own';
        $t->assert_text_not_contains($test_name, $no_save_html, self::SAVE_FX_LABEL);

        // the instances of a repeated input are the phrases with a number of the page, so that a case has its own
        // children: without the target share of the second child the page has no field of it (calculator::is_instance)
        $t->subheader($ts . 'instances by the numbers of the page');
        $ins_msg = new user_message();
        $no_second_seed = $seed;
        $no_second_seed[json_fields::VALUES] = array_values(array_filter($seed[json_fields::VALUES] ?? [],
            fn(array $val) => !(in_array(triple_names::PORTFOLIO_SECOND_CHILD, $val[json_fields::WORDS] ?? [])
                and in_array(self::TARGET_SHARE, $val[json_fields::WORDS] ?? []))));
        $no_second_html = $this->calculator_input_html($no_second_seed, $ins_msg);
        $test_name = 'a child without a number of the page has no field';
        $t->assert_text_not_contains($test_name, $no_second_html, self::SECOND_CHILD_NAME_VAR);
        $test_name = '... but the first child has one';
        $t->assert_text_contains($test_name, $no_second_html, self::FIRST_CHILD_NAME_VAR);
        // negative: with its target share the second child has a field
        $test_name = 'a child with a number of the page has a field';
        $t->assert_text_contains($test_name, $save_html, self::SECOND_CHILD_NAME_VAR);

        // a leaf of the is a tree without any number of the page is a class that nothing is yet, e.g. alternative
        // investment, which bank_position_csv.json declares as a kind of stock, and so no row of a table
        $t->subheader($ts . 'table rows with numbers');
        $row_msg = new user_message();
        $row_dto = $this->complete_page_cache($seed, $row_msg);
        $row_trp = $row_dto->phr_lst->get_by_name(triple_names::EXAMPLE_PORTFOLIO_SPLIT, $row_msg)?->obj();
        $row_calc = new calculator($row_trp->phrase(), $row_dto->phr_lst);
        $leaf_names = [];
        $row_names = [];
        foreach ($row_calc->items(triples::CALCULATOR_DETAIL_TABLE) as $tbl) {
            $tbl_phr = $row_calc->item_phrase($tbl);
            if ($tbl_phr != null) {
                $leaf_names = [...$leaf_names, ...array_map(fn($phr) => $phr->name(), $row_calc->row_phrases($tbl_phr))];
                $rows = new ui_list()->ranked_rows($row_calc, $tbl, $tbl_phr, $full_lst, $row_msg);
                $row_names = [...$row_names, ...array_map(fn($phr) => $phr->name(), $rows)];
            }
        }
        $test_name = 'the class without numbers is a leaf below the phrase of a table';
        $t->assert_contains($test_name, $leaf_names, self::CLASS_WITHOUT_NUMBERS);
        $test_name = '... but no row of the table';
        $t->assert_contains_not($test_name, $row_names, self::CLASS_WITHOUT_NUMBERS);
        $test_name = '... which keeps the holdings with their numbers';
        $t->assert_contains($test_name, $row_names, word_names::LISP);

        // the walk as csv for a spreadsheet: the cells as the page shows them, the numbers without format
        $t->subheader($ts . 'copy as csv');
        $test_name = 'a csv line has the cells separated by a semicolon';
        $t->assert($test_name, new ui_list()->calculator_csv_line(self::CSV_PLAIN_CELLS), self::CSV_PLAIN_LINE);
        // negative: a cell with the separator, a quote or a line break is quoted, so that it stays one cell
        $test_name = '... and a cell with a separator or a quote in quotes';
        $t->assert($test_name, new ui_list()->calculator_csv_line(self::CSV_QUOTED_CELLS), self::CSV_QUOTED_LINE);
        $test_name = 'the walk has a box with its csv';
        $csv_html = new ui_list()->calculation_detail_tables($row_calc, $row_trp, $full_lst, $row_msg, true);
        $t->assert_text_contains($test_name, $csv_html, self::CSV_WALK_HEAD);
        $test_name = '... with the numbers without format';
        $t->assert_text_contains($test_name, $csv_html, self::CSV_WALK_FIRST_ROW);
        // negative: e.g. the holdings have no triple to calculator copy, so only the json and the csv box of the walk
        $test_name = '... but no other table has one';
        $box_count = substr_count($csv_html, '<' . html_base::TEXTAREA);
        $t->assert($test_name, $box_count, 2);
        // the two copy buttons of the walk in one line on the right, both a box with the text to copy
        $test_name = 'the copy buttons of the walk are in one line';
        $copy_row = '<div class="' . styles::CALC_COPY_ACTIONS . '"><' . html_base::DETAILS;
        $t->assert_text_contains($test_name, $csv_html, $copy_row);
        // negative: no other table has copy buttons, so no other line of them
        $test_name = '... which no other table has';
        $t->assert($test_name, substr_count($csv_html, styles::CALC_COPY_ACTIONS), 1);

        // the results of the walk as zukunft.com import json, so that an import saves e.g. the counts of the children
        $t->subheader($ts . 'copy as json');
        $test_name = 'the json of the walk has the count of the first child of a holding';
        $walk_json = $this->walk_json($row_calc, $row_trp, $full_lst, $row_msg);
        $walk_doc = json_decode($walk_json, true);
        $t->assert($test_name, $this->json_value_number($walk_doc, self::JSON_WALK_COUNT_WORDS), self::JSON_WALK_COUNT);
        $test_name = '... with the page as its source';
        $t->assert($test_name, $walk_doc[json_fields::SOURCES][0][json_fields::NAME] ?? '', $row_calc->title());
        // negative: a stored value of the walk is already saved with its own source
        $test_name = '... but not the stored quantity of the holding';
        $t->assert_null($test_name, $this->json_value_number($walk_doc, self::JSON_STORED_WORDS));

        // the quantity, the price and the lot size of a holding as number fields that the save of the page sends
        $t->subheader($ts . 'number fields of a table');
        $test_name = 'the price of a holding is a number field of the save form';
        $form_html = new ui_list()->calculation_detail_tables($row_calc, $row_trp, $full_lst, $row_msg, true, views::CALCULATOR);
        $t->assert_text_contains($test_name, $form_html, self::HOLDING_PRICE_FIELD);
        $test_name = '... with the save vars that name the holding and the column';
        $t->assert_text_contains($test_name, $form_html, self::HOLDING_PRICE_NAME_VAR);
        // negative: a page without a save form e.g. the pdf report shows the number
        $test_name = '... but without a save form the price is a number';
        $t->assert_text_not_contains($test_name, $csv_html, self::HOLDING_PRICE_FIELD);

        $t->subheader($ts . 'calculator report');
        $msg = new user_message();
        $json = json_decode(file_get_contents(test_files::PHRASE_DATA_PORTFOLIO_SPLIT), true);
        $dto = $this->complete_page_cache($json, $msg);
        $trp = $dto->phr_lst->get_by_name(triple_names::EXAMPLE_PORTFOLIO_SPLIT, $msg)?->obj();
        // the steps are collected by the same run, because a report takes long to create
        $steps = [];
        $collect = function (msg_id $id) use (&$steps) {
            $steps[] = $id->value;
        };
        $report = new calculator_report()->pdf($trp, $msg, $dto, new DateTime(self::PDF_TIME), $collect);
        $report_steps = implode(',', $steps);
        $test_name = 'the report has the footer on each page';
        preg_match(self::PDF_PAGE_COUNT_PATTERN, $report, $report_match);
        $report_pages = (int)($report_match[1] ?? 0);
        $report_footers = substr_count($report, self::PDF_FOOTER_POS);
        $t->assert($test_name, $report_footers, $report_pages);
        $test_name = '... with the pod that has created the pdf on the left';
        $report_pod_count = substr_count($report, $pod_txt);
        $t->assert($test_name, $report_pod_count, $report_pages);
        // negative: the time is in the middle behind the title of the page and not again in the page number on the right
        $test_name = '... and the time once per page behind the title';
        $report_time_count = substr_count($report, $time_txt);
        $t->assert($test_name, $report_time_count, $report_pages);
        $test_name = 'the report has each portfolio on a portrait page';
        [$first_box, $first_page] = $this->pdf_page_with($report, $this->pdf_string(self::REPORT_FIRST_PORTFOLIO));
        $t->assert($test_name, $first_box, self::PDF_PORTRAIT_BOX);
        // the first portfolio follows the title on the first page, so that the first page is not only the title
        $test_name = '... and the first portfolio on the page of the title';
        $report_title = new calculator($trp->phrase(), $dto->phr_lst)->title();
        [, $title_page] = $this->pdf_page_with($report, $this->pdf_string($report_title));
        $t->assert_text_contains($test_name, $title_page, $this->pdf_string(self::REPORT_FIRST_PORTFOLIO));
        // negative: the next portfolio is not on the same page
        $test_name = '... of its own without the next portfolio';
        $t->assert_text_not_contains($test_name, $first_page, $this->pdf_string(self::REPORT_SECOND_PORTFOLIO));
        $test_name = '... and the splitting walk on a landscape page';
        [$walk_box] = $this->pdf_page_with($report, $this->pdf_string(self::REPORT_WALK));
        $t->assert($test_name, $walk_box, self::PDF_LANDSCAPE_BOX);
        // negative: the part after the walk is on portrait pages again
        $test_name = '... but the holdings on a portrait page again';
        [$holdings_box] = $this->pdf_page_with($report, $this->pdf_string(self::REPORT_HOLDINGS));
        $t->assert($test_name, $holdings_box, self::PDF_PORTRAIT_BOX);
        $test_name = 'the report has a positions table per portfolio';
        $t->assert_text_contains($test_name, $report, $this->pdf_string(self::REPORT_FIRST_PORTFOLIO));
        $t->assert_text_contains($test_name, $report, $this->pdf_string(self::REPORT_SECOND_PORTFOLIO));
        $t->assert_text_contains($test_name, $report, $this->pdf_string('Parent portfolio'));
        $test_name = '... with the name of the security';
        $t->assert_text_contains($test_name, $report, $this->pdf_string('Givaudan SA'));
        // the rate that the calculation uses, not a dated rate of another source
        $test_name = '... the exchange rate of the calculation';
        $t->assert_text_contains($test_name, $report, $this->pdf_string('0.9000'));
        $test_name = '... but not the dated exchange rate';
        $t->assert_text_not_contains($test_name, $report, $this->pdf_string('0.8300'));
        // negative: the report of the page shows the results without the assumption fields, so also without the rates
        $test_name = '... but not the box of the exchange rates';
        $t->assert_text_not_contains($test_name, $report, $this->pdf_string(self::REPORT_RATE_LINE));
        $test_name = '... the logo';
        $t->assert_text_contains($test_name, $report, '/DCTDecode');
        $test_name = '... the other results of the page';
        $t->assert_text_contains($test_name, $report, $this->pdf_string(self::REPORT_WALK));
        $test_name = '... and the formulas used';
        $t->assert_text_contains($test_name, $report, $this->pdf_string('walk target of a child'));
        // the formula expressions are long lines, which a landscape page shows with fewer line breaks
        $test_name = '... on a landscape page';
        [$frm_box] = $this->pdf_page_with($report, $this->pdf_string(msg_id::CALCULATOR_REPORT_FORMULAS->text()));
        $t->assert($test_name, $frm_box, self::PDF_LANDSCAPE_BOX);
        // negative: the sources before the formulas stay on a portrait page
        $test_name = '... but the sources before them on a portrait page';
        [$src_box] = $this->pdf_page_with($report, $this->pdf_string(msg_id::CALCULATOR_SOURCES->text()));
        $t->assert($test_name, $src_box, self::PDF_PORTRAIT_BOX);
        // the report after "Add child" with three children of 23 % each, compared with the pdf that the developer has
        // checked, so that every change of the report shows up; the seed of the snapshot has the triples of the third
        // child, the test adds its is a triple and its weight like the save of "Add child"
        $t->subheader($ts . 'report of three children');
        $test_name = 'the report of three children is the stored pdf';
        $three_msg = new user_message();
        $three_dto = $this->complete_page_cache($this->three_children_seed($seed), $three_msg);
        $three_trp = $three_dto->phr_lst->get_by_name(triple_names::EXAMPLE_PORTFOLIO_SPLIT, $three_msg)?->obj();
        $three_report = new calculator_report()->pdf($three_trp, $three_msg, $three_dto, new DateTime(self::PDF_TIME));
        $three_path = test_paths::RESOURCE . test_paths::PDF . test_files::PORTFOLIO_SPLIT_REPORT_THREE_CHILDREN
            . test_files::PDF;
        $this->assert_pdf_file($t, $test_name, $three_report, $three_path);
        $test_name = '... with a positions table of the third child';
        $t->assert_text_contains($test_name, $three_report, $this->pdf_string(self::REPORT_THIRD_PORTFOLIO));
        // negative: the stored page has two children, so its report has no third one
        $test_name = '... which the report of two children has not';
        $t->assert_text_not_contains($test_name, $report, $this->pdf_string(self::REPORT_THIRD_PORTFOLIO));

        // negative: a phrase without calculator triples has no report, so the page is shown
        $test_name = 'a phrase without calculator triples has no report';
        $no_calc_dto = $this->complete_page_cache([
            json_fields::SELECTION => [[json_fields::ID => self::NO_CALC_ID, json_fields::NAME => self::NO_CALC_NAME]],
            json_fields::WORDS => [[json_fields::ID => self::NO_CALC_ID, json_fields::NAME => self::NO_CALC_NAME]]
        ], $msg);
        $no_calc_wrd = $no_calc_dto->phr_lst->get_by_name(self::NO_CALC_NAME, $msg)?->obj();
        $no_calc_report = new calculator_report()->pdf($no_calc_wrd, $msg, $no_calc_dto, new DateTime(self::PDF_TIME));
        $t->assert($test_name, $no_calc_report, '');
        $test_name = '... and no phrase too';
        $no_phr_report = new calculator_report()->pdf(null, $msg, $no_calc_dto, new DateTime(self::PDF_TIME));
        $t->assert($test_name, $no_phr_report, '');
        $test_name = 'the report names its steps in their order';
        $t->assert($test_name, $report_steps, implode(',', [
            msg_id::CALCULATOR_REPORT_STEP_NUMBERS->value,
            msg_id::CALCULATOR_REPORT_STEP_POSITIONS->value,
            msg_id::CALCULATOR_REPORT_STEP_TABLES->value,
            msg_id::CALCULATOR_REPORT_STEP_FORMULAS->value,
            msg_id::CALCULATOR_REPORT_STEP_FILE->value]));
        $steps = [];
        new calculator_report()->pdf($no_calc_wrd, $msg, $no_calc_dto, new DateTime(self::PDF_TIME), $collect);
        $test_name = '... and a phrase without calculator triples has no step';
        $t->assert($test_name, implode(',', $steps), '');
        $test_name = 'the report file is downloaded with the name of the page';
        $t->assert($test_name, calculator_report::attachment_header('example split'), 'Content-Disposition: attachment; filename="example split.pdf"');
        $test_name = '... and a char that could break the header is replaced';
        $t->assert($test_name, calculator_report::attachment_header("a\"b\r\nc"), 'Content-Disposition: attachment; filename="a_b__c.pdf"');
        $html_base = new html_base();
        $test_name = 'a step of a frame escapes its text';
        $t->assert_text_contains($test_name, $html_base->frame_step('a <b>'), 'a &lt;b&gt;');
        $test_name = '... and hides the step before';
        $t->assert_text_contains($test_name, $html_base->frame_start($msg), html_base::CLASS_FRAME_STEP . ':has(~ .' . html_base::CLASS_FRAME_STEP . ')');
        $test_name = 'the refresh of a frame escapes the url';
        $t->assert_text_contains($test_name, $html_base->refresh('a"b'), 'url=a&quot;b"');
        $ui = new frontend();
        $url = [url_var::MASK => views::CALCULATOR_ID, url_var::ID => self::NO_CALC_ID, url_var::REPORT => url_var::TRUE];
        $ui->report_pdf = pdf_writer::JPEG_START;
        $end_html = $ui->report_end_html($url, $msg);
        $test_name = 'a created report starts its download';
        $t->assert_text_contains($test_name, $end_html, url_var::REPORT_FILE . '=' . url_var::TRUE);
        $test_name = '... by the refresh of the frame';
        $t->assert_text_contains($test_name, $end_html, 'http-equiv="refresh"');
        $test_name = '... and does not create the report again';
        $t->assert_text_not_contains($test_name, $end_html, url_var::REPORT . '=' . url_var::TRUE);
        // negative: no download of a report that has not been created
        $ui->report_pdf = '';
        global $mtr;
        $no_file_html = $ui->report_end_html($url, $msg);
        $test_name = 'a report without a file has no refresh';
        $t->assert_text_not_contains($test_name, $no_file_html, 'http-equiv="refresh"');
        $test_name = '... and says so';
        $t->assert_text_contains($test_name, $no_file_html, $mtr->txt(msg_id::CALCULATOR_REPORT_NONE));
        $test_name = '... without naming a failure';
        $t->assert_text_not_contains($test_name, $no_file_html, $mtr->txt(msg_id::CALCULATOR_REPORT_FAILED));
        $test_name = 'the report button of a page is a link to the pdf';
        $calc = new calculator($trp->phrase(), $dto->phr_lst);
        $btn_html = new ui_list()->calculator_buttons($calc, $calc->group(triples::CALCULATOR_INPUT));
        $t->assert_text_contains($test_name, $btn_html, url_var::REPORT . '=' . url_var::TRUE);
        // negative: a list without the report keyword has no link
        $test_name = '... but a list without the keyword has none';
        $no_rpt_html = new ui_list()->calculator_buttons($calc, null);
        $t->assert_text_not_contains($test_name, $no_rpt_html, url_var::REPORT . '=');
    }

    /**
     * the calculator page of the example PV installation created from the phraseData sample only:
     * the request cache is filled and marked complete like view_exe::add_calculator_data, so that
     * every label, number and source of the page comes from the json; the snapshot of the page is
     * written by the database read test (system_views_read_tests::run_pv_lifetime_balance), so this
     * test checks only the parts of the page
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @param array $sample the phraseData sample with the objects that have a database id
     */
    private function page_tests(test_cleanup $t, string $ts, array $sample): void
    {
        global $ui_sys;
        global $mtr;
        $page = new system_page();
        $list = new ui_list();

        // the browser builds the page from the json data, so the page has only the host, the data and the script
        $t->subheader($ts . 'calculator page');
        $test_name = 'the calculator page is created from the phrase data only';
        $msg = new user_message();
        $dto = $this->complete_page_cache($sample, $msg);
        $trp = $dto->phr_lst->get_by_name(triple_names::EXAMPLE_PV_INSTALLATION, $msg)?->obj();
        $body = $page->calculator_json($trp, $msg, $dto, views::CALCULATOR, views::CALCULATOR);
        $html = new html_base();
        $t->assert_text_contains($test_name, $body, $html->script_data(system_page::CALC_EDITOR_SEED_ID, $sample));
        // the host is the use case page itself, so that the page has the width of the page of the server
        $test_name = '... into the empty host with the style of a use case page';
        $t->assert_text_contains($test_name, $body, $html->div('', view_styles::USE_CASE, system_page::CALC_PAGE_HOST_ID));
        $test_name = '... without a message';
        $t->assert_msg($test_name, $msg);
        $test_name = '... with the script that builds the page';
        $t->assert_text_contains($test_name, $body, $html->script_src(files::CALCULATOR_JSON_SCRIPT));
        // the script builds the field of the name of a case and its triple with these settings
        $test_name = '... with the label of the case name';
        $t->assert_text_contains($test_name, $body, $mtr->txt(msg_id::CALCULATOR_CASE_NAME));
        $test_name = '... and the verb of the triple of a case';
        $t->assert_text_contains($test_name, $body, '"of":"' . verbs::OF . '"');
        // negative: without javascript for the calculator the page has no html of its own
        $test_name = 'a calculator page without javascript is empty';
        $cfg_keep = $ui_sys->cfg;
        $ui_sys->cfg = new config_ui(new test_values($t)->value_list_calculator_javascript_off()->api_json([api_types::INCL_PHRASES]));
        $no_js_body = $page->calculator_json($trp, $msg, $dto, views::CALCULATOR, views::CALCULATOR);
        $ui_sys->cfg = $cfg_keep;
        $t->assert($test_name, $no_js_body, '');
        // negative: a phrase without calculator triples has no calculator page, so the view shows its components
        $test_name = 'a phrase without calculator triples has no calculator page';
        $no_calc_json = [
            json_fields::SELECTION => [[json_fields::ID => self::NO_CALC_ID, json_fields::NAME => self::NO_CALC_NAME]],
            json_fields::WORDS => [[json_fields::ID => self::NO_CALC_ID, json_fields::NAME => self::NO_CALC_NAME]]
        ];
        $no_calc_dto = $this->complete_page_cache($no_calc_json, $msg);
        $no_calc_wrd = $no_calc_dto->phr_lst->get_by_name(self::NO_CALC_NAME, $msg)?->obj();
        $no_calc_body = $page->calculator_json($no_calc_wrd, $msg, $no_calc_dto, views::CALCULATOR, views::CALCULATOR);
        $t->assert($test_name, $no_calc_body, '');
        // negative: an online but complete page cache calls no api, also not for the results and
        // the sources of another phrase; every api call adds its wait (rest_call::api_call)
        $test_name = 'a complete page cache calls no api';
        $msg = new user_message();
        $dto = $this->complete_page_cache($sample, $msg);
        $dto->online = true;
        $other = $dto->phr_lst->get_by_name(triple_names::PV_INSTALLATION, $msg)?->obj();
        $wait_before = $ui_sys->api_wait;
        if ($other != null) {
            $list->calculator_numbers($other, $dto, $msg);
            $list->calculator_sources(new calculator($other->phrase(), $dto->phr_lst), $other, $msg, $dto);
        }
        $wait_after = $ui_sys->api_wait;
        $t->assert($test_name, $wait_after, $wait_before);
        // the page cache step runs twice per page, also if the answer has left the cache incomplete
        $test_name = 'a page with its answer is not filled twice';
        $msg = new user_message();
        $dto = $this->complete_page_cache($sample, $msg);
        $dto->online = true;
        $dto->page_data_complete = false;
        $frm_count = $dto->frm_lst->count();
        $msk = new view();
        $msk->code_id = views::CALCULATOR;
        $msk->add_page_cache($trp, $msg, $dto);
        $t->assert_msg($test_name, $msg);
        $test_name = '... and keeps its formulas';
        $t->assert($test_name, $dto->frm_lst->count(), $frm_count);
    }

    /**
     * @param string $text a text that a pdf shows
     * @return string the text as a complete pdf string of its glyph ids, which the normal and the bold font share e.g. "<0026>"
     */
    private function pdf_string(string $text): string
    {
        return new pdf_writer(new user_message())->text_code($text); // not reported: the fonts are checked by report_tests
    }

    /**
     * @param string $text the start of a text that a pdf shows
     * @return string the glyph ids of the text at the start of a pdf string
     */
    private function pdf_string_start(string $text): string
    {
        return substr($this->pdf_string($text), 0, -1);
    }

    /**
     * @param string $pdf a pdf file
     * @param string $code a text as the pdf shows it (pdf_string)
     * @return array the format and the content of the first page that shows the text, two empty texts if no page shows it
     */
    private function pdf_page_with(string $pdf, string $code): array
    {
        preg_match_all(self::PDF_PAGE_PATTERN, $pdf, $matches, PREG_SET_ORDER);
        $result = ['', ''];
        foreach ($matches as [, $box, $page]) {
            if ($result[1] == '' and str_contains($page, $code)) {
                $result = [$box, $page];
            }
        }
        return $result;
    }

    /**
     * @param string $text the end of a text that a pdf shows
     * @return string the glyph ids of the text at the end of a pdf string
     */
    private function pdf_string_end(string $text): string
    {
        return substr($this->pdf_string($text), 1);
    }

    /**
     * @param array $seed the data of the portfolio split page e.g. of the javascript snapshot
     * @param user_message $msg to collect the messages of the calculation
     * @return value_list_ui the values and the results of the page as the page without javascript and the report use them
     */
    private function portfolio_numbers(array $seed, user_message $msg): value_list_ui
    {
        $dto = $this->complete_page_cache($seed, $msg);
        $trp = $dto->phr_lst->get_by_name(triple_names::EXAMPLE_PORTFOLIO_SPLIT, $msg)?->obj();
        return new ui_list()->calculator_numbers($trp, $dto, $msg);
    }

    /**
     * @param array $seed the data of the portfolio split page e.g. with the limit values of a test
     * @param user_message $msg to collect the messages of the page
     * @return string the html of the assumption fields of the page e.g. of the exchange rate
     */
    private function assumption_fields(array $seed, user_message $msg): string
    {
        $dto = $this->complete_page_cache($seed, $msg);
        $trp = $dto->phr_lst->get_by_name(triple_names::EXAMPLE_PORTFOLIO_SPLIT, $msg)?->obj();
        $calc = new calculator($trp->phrase(), $dto->phr_lst);
        $items = $calc->items(triples::CALCULATOR_ASSUMPTION);
        return new ui_list()->calculator_fields($calc, $items, $trp, $msg, $dto, self::LIMIT_FORM, [], true);
    }

    /**
     * @param array $seed the data of the portfolio split page e.g. without the own save of the assumptions
     * @param user_message $msg to collect the messages of the page
     * @return string the html of the inputs and of the assumptions of the page with their save forms
     */
    private function calculator_input_html(array $seed, user_message $msg): string
    {
        $dto = $this->complete_page_cache($seed, $msg);
        $trp = $dto->phr_lst->get_by_name(triple_names::EXAMPLE_PORTFOLIO_SPLIT, $msg)?->obj();
        return new system_page()->calculator_input($trp, $msg, $dto, self::LIMIT_FORM, views::CALCULATOR, []);
    }

    /**
     * @param array $seed the data of a page
     * @param array $words the phrase names of the value e.g. exchange rate and CHF per EUR
     * @return string the id of the value of the seed with exactly these phrases, empty if the seed has none
     */
    private function value_id_by_words(array $seed, array $words): string
    {
        sort($words);
        $result = '';
        foreach ($seed[json_fields::VALUES] ?? [] as $val) {
            $val_words = $val[json_fields::WORDS] ?? [];
            sort($val_words);
            if ($val_words == $words) {
                $result = (string)($val[json_fields::ID] ?? '');
            }
        }
        return $result;
    }

    /**
     * the seed of the portfolio split page after "Add child" and its save: the is a triple of the third child and its
     * weight, and each of the three children with the same weight (calculator_json.js addInstance)
     *
     * @param array $seed the data of the portfolio split page with two children e.g. of the javascript snapshot
     * @return array the same data with three children
     */
    private function three_children_seed(array $seed): array
    {
        $result = $seed;
        $result[json_fields::TRIPLES][] = [
            json_fields::ID => self::THIRD_CHILD_LINK_ID,
            json_fields::NAME => triple_names::PORTFOLIO_THIRD_CHILD_INSTANCE,
            json_fields::EX_FROM => triple_names::PORTFOLIO_THIRD_CHILD,
            json_fields::EX_VERB => verbs::IS_NAME,
            json_fields::EX_TO => triple_names::CHILD_PORTFOLIO
        ];
        $share_words = [words::PERCENT, triple_names::EXAMPLE_PORTFOLIO_SPLIT, triple_names::TARGET_SHARE];
        foreach ($result[json_fields::VALUES] as $pos => $val) {
            $words = $val[json_fields::WORDS] ?? [];
            $is_child = (in_array(triple_names::FIRST_CHILD_PORTFOLIO, $words)
                or in_array(triple_names::PORTFOLIO_SECOND_CHILD, $words));
            if ($is_child and array_diff($share_words, $words) == []) {
                $result[json_fields::VALUES][$pos][json_fields::NUMBER] = self::THREE_CHILDREN_SHARE;
            }
        }
        $result[json_fields::VALUES][] = [
            json_fields::ID => self::THIRD_CHILD_SHARE_ID,
            json_fields::WORDS => [...$share_words, triple_names::PORTFOLIO_THIRD_CHILD],
            json_fields::NUMBER => self::THREE_CHILDREN_SHARE
        ];
        return $result;
    }

    /**
     * compare a pdf with the stored one: page by page, so that a failure shows the first page that differs as text,
     * and as bytes for the fonts and the logo; a missing or differing file is written again with
     * test_files::AUTO_UPDATE_TEST_FILES, so that the developer checks the new pdf
     *
     * @param test_cleanup $t the test environment
     * @param string $test_name the description of the test
     * @param string $pdf the created pdf
     * @param string $file_path the full path of the stored pdf
     * @return void
     */
    private function assert_pdf_file(test_cleanup $t, string $test_name, string $pdf, string $file_path): void
    {
        $expected = file_exists($file_path) ? file_get_contents($file_path) : '';
        $t->assert($test_name, $this->pdf_pages($pdf), $this->pdf_pages($expected));
        $test_name = '... with the same fonts and logo';
        $same_bytes = ($pdf === $expected);
        $t->assert($test_name, $same_bytes, true);
        if (!$same_bytes and test_files::AUTO_UPDATE_TEST_FILES) {
            $t->update_path_file($file_path, $pdf);
        }
    }

    /**
     * @param string $pdf a pdf of pdf_writer
     * @return string the size and the content of each page, a page per line block, '' for an empty file
     */
    private function pdf_pages(string $pdf): string
    {
        preg_match_all(self::PDF_PAGE_PATTERN, $pdf, $matches, PREG_SET_ORDER);
        $pages = array_map(fn(array $match) => $match[1] . "\n" . $match[2], $matches);
        return implode("\n\n", $pages);
    }

    /**
     * @param calculator $calc the calculator reader of the portfolio split page
     * @param triple_ui $trp the phrase of the page e.g. example portfolio split
     * @param value_list_ui $lst the values and the results of the page
     * @param user_message $msg to report a problem of the phrase types
     * @return string the import json of the detail table that the user can copy e.g. the split walk, empty if none
     */
    private function walk_json(calculator $calc, triple_ui $trp, value_list_ui $lst, user_message $msg): string
    {
        $result = '';
        foreach ($calc->items(triples::CALCULATOR_DETAIL_TABLE) as $tbl) {
            $tbl_phr = $calc->item_phrase($tbl);
            if ($tbl_phr != null and $calc->has_flag($tbl, triples::CALCULATOR_COPY)) {
                $result = new ui_list()->calculation_detail_json($calc, $trp, $tbl, $tbl_phr, $lst, $msg);
            }
        }
        return $result;
    }

    /**
     * @param array|null $doc the decoded import json e.g. of the split walk
     * @param array $words the phrase names of the value in any order
     * @return string|null the number of the value of the json with exactly these phrases, null if it has none
     */
    private function json_value_number(?array $doc, array $words): ?string
    {
        sort($words);
        $result = null;
        foreach ($doc[json_fields::VALUES] ?? [] as $val) {
            $val_words = $val[json_fields::WORDS] ?? [];
            sort($val_words);
            if ($val_words == $words) {
                $result = $val[json_fields::NUMBER] ?? null;
            }
        }
        return $result;
    }

    /**
     * @param value_list_ui $lst the values and the results of a page
     * @param string $name the name of an instance e.g. second child portfolio
     * @return array per result of the instance its sorted phrase names as the key and its number
     */
    private function instance_numbers(value_list_ui $lst, string $name): array
    {
        $result = [];
        foreach ($lst->lst() as $val) {
            $names = $val->phr_lst()->names();
            if ($val instanceof result_ui and in_array($name, $names)) {
                sort($names);
                $result[implode(', ', $names)] = $val->number();
            }
        }
        return $result;
    }

    /**
     * @param array $expected the numbers by their phrase names e.g. of the stored results
     * @param array $actual the numbers by their phrase names e.g. of the copied results
     * @return array the phrase names whose number differs or is missing, with both numbers
     */
    private function differing_numbers(array $expected, array $actual): array
    {
        $result = [];
        foreach ($expected as $names => $num) {
            $act = $actual[$names] ?? null;
            $is_same = ($num !== null and $act !== null and !formula_calc::differs($num, $act));
            if (!$is_same and $num !== $act) {
                $result[] = $names . ': ' . $num . ' / ' . $act;
            }
        }
        return $result;
    }

    /**
     * @param array $sample the phraseData answer of the page
     * @param user_message $msg to collect the names that the answer does not contain
     * @return data_object an offline request cache filled from the answer and marked complete like view_exe::add_calculator_data
     */
    private function complete_page_cache(array $sample, user_message $msg): data_object
    {
        global $ui_sys;
        $dto = $this->filled($sample, $msg);
        $dto->typ_lst_cache = $ui_sys->typ_lst_cache;
        $dto->page_data = $sample;
        $dto->page_data_complete = true;
        return $dto;
    }

    /**
     * the sample is the expected minimum of an answer and also lists objects that have no database
     * id yet e.g. a word added to the use case after the ids of the sample have been taken; an
     * answer of the api has an id for each object (see phrase_data_read_tests)
     *
     * @param array $sample the json of the sample
     * @return array the sample with the objects that have a database id
     */
    private function with_db_ids(array $sample): array
    {
        foreach (self::OBJECT_FIELDS as $fld) {
            $sample[$fld] = array_values(array_filter(
                $sample[$fld] ?? [], fn($obj) => array_key_exists(json_fields::ID, $obj)));
        }
        return $sample;
    }

    /**
     * @param array $json a phraseData answer
     * @param user_message $msg to collect the names that the answer does not contain
     * @return data_object a request cache without api access, filled from the answer
     */
    private function filled(array $json, user_message $msg): data_object
    {
        $dto = new data_object();
        $dto->online = false;
        new phrase_data()->fill($json, $dto, $msg);
        return $dto;
    }

}
