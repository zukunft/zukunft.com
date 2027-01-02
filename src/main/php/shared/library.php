<?php

/*

    shared/library.php - some useful function e.g. for string handling
    ------------------

    $lib is the suggested var name

    TODO Prio 2 move the functions that use project objects to object_mapper class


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

    Copyright (c) 1995-2023 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com
  
*/

namespace Zukunft\ZukunftCom\main\php\shared;

use DateTimeInterface;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;

//include_once paths::SERVICE . 'config.php';
//include_once paths::SHARED_CONST_FIELDS . 'fields.php';
//include_once paths::SHARED_CONST_FIELDS . 'word_fields.php';
//include_once paths::SHARED_CONST_FIELDS . 'source_fields.php';
//include_once paths::SHARED_CONST_FIELDS . 'value_fields.php';
//include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';
//include_once paths::MODEL_CONST . 'def.php';
//include_once paths::MODEL_GROUP . 'group_db.php';
//include_once paths::MODEL_REF . 'source_db.php';
//include_once paths::MODEL_SYSTEM . 'sys_log_db.php';
//include_once paths::MODEL_USER . 'user_db.php';
//include_once paths::MODEL_VALUE . 'value_db.php';

use Zukunft\ZukunftCom\main\php\cfg\component\view_style;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_status;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_type;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_prime;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_type;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\protection_type;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_db;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\share_type;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status;
use Zukunft\ZukunftCom\main\php\cfg\system\session;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_db;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_level;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status_list;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user_official_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view_link_type;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_type;
use Zukunft\ZukunftCom\main\php\cfg\view\view_type;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word_db;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link_type;
use Zukunft\ZukunftCom\main\php\cfg\component\component_type;
use Zukunft\ZukunftCom\main\php\cfg\component\position_type;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_time;
use Zukunft\ZukunftCom\main\php\cfg\system\job_type;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\language_form;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table_field;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_big;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_norm;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_table;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_table_status;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_type;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_types;
use Zukunft\ZukunftCom\main\php\cfg\system\pod;
use Zukunft\ZukunftCom\main\php\cfg\system\pod_status;
use Zukunft\ZukunftCom\main\php\cfg\system\pod_type;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_type;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile;
use Zukunft\ZukunftCom\main\php\cfg\user\user_type;
use Zukunft\ZukunftCom\main\php\cfg\value\value_ts_data;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;
use Zukunft\ZukunftCom\main\php\web\verb\verb as verb_ui;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;
use Zukunft\ZukunftCom\test\php\utils\test_api;
use DateTime;
use Exception;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use stdClass;

class library
{

    const int DIFF_NUM_PRECISION = 7;

    // the opening tag of a data script e.g. the seed of an editor (html_base::script_data)
    const string JSON_SCRIPT_TAG = '/^<script\b[^>]*\btype="application\/json"[^>]*>$/i';
    // the same tag inside a page, behind which the json of the script follows (compact_json_scripts)
    const string JSON_SCRIPT_OPEN = '/<script\b[^>]*\btype="application\/json"[^>]*>/i';
    // the elements whose start and end a browser shows as a block border and not as a space, so the white space next to
    // them is only the layout of the source (html_to_markdown)
    const string MD_BLOCK_TAGS = 'html|head|body|main|nav|table|thead|tbody|tfoot|tr|th|td|caption|ul|ol|li|dl|dt|dd'
        . '|h[1-6]|p|div|br|hr|section|header|footer|article|aside|details|summary|form|fieldset|pre|blockquote';

    // to separate two string for the human-readable format
    const string SEPARATOR = ',';

    // the tables named by the singular class name, because a log is already a collection
    const array SINGULAR_TABLES = ['user_log'];

    // display array truncation thresholds
    const int DSP_ALL_DEBUG = 10;  // debug level above which all entries are shown
    const int DSP_MAX = 7;         // max entries before truncation kicks in
    const int DSP_HEAD = 3;        // entries shown at the head of a truncated array

    // the csv format used for the code link files and the expected database rows
    const string CSV_DELIMITER = ',';
    // a value that contains the delimiter is enclosed in double quotes when it is written
    const string CSV_ENCLOSURE = '"';
    // but both quotes are accepted when a csv line is read e.g. to read 'one, two and three'
    const array CSV_ENCLOSURES = ['"', "'"];
    // the first chars with which a spreadsheet starts a formula
    const string CSV_FORMULA_START = '/^[=+\-@\t\r]/';

    // the compact json format (see json_compact_format)
    const int JSON_MAX_LINE_LEN = 140; // an object or array is kept on one line up to this length
    const int JSON_INDENT = 2;         // the added spaces per level for the objects that need more lines

    // the end of the php file name in an exception trace line e.g. '#0 /path/library.php(2448): ...'
    const string PHP_TRACE_FILE_END = '.php(';
    // the sys_log function name used if no script name can be taken from the exception trace
    const string FUNCTION_UNKNOWN = 'unknown function';
    // the number of functions that an internal error names as its callers (see caller_chain)
    const int CALLER_DEPTH = 10;
    // between two callers of the caller chain e.g. "word->load@expression.php:1155 < expression->load_word@..."
    const string CALLER_SEPARATOR = ' < ';

    /*
     * internal const
     */

    const int STR_TYPE_AUTO = -1; // try to detect the type
    const int STR_TYPE_CODE = 0; // the string should be checked byte by byte
    const int STR_TYPE_PROSA = 1; // words are the critical parts
    const int STR_TYPE_JSON = 2; // check for json elements
    const int STR_TYPE_HTML = 3;

    private const string STR_DIFF_VAL = 'values';
    private const string STR_DIFF_TYP = 'type';
    private const int STR_DIFF_UNCHANGED = 0;
    private const int STR_DIFF_ADD = 1;
    private const int STR_DIFF_DEL = -1;
    private const string STR_DIFF_ADD_START = '//+';
    private const string STR_DIFF_ADD_END = '//';
    private const string STR_DIFF_DEL_START = '//-';
    private const string STR_DIFF_DEL_END = '//';
    private const int STR_DIFF_MSG_LEN = 100; // the max target length of the difference message to keep it human-readable
    private const int STR_DIFF_MATCH_LEN = 8; // the min length of a matching pattern to keep the diff human-readable
    private const int CSV_DIFF_MAX_LINES = 10; // the different lines of a csv shown by default

    // the expected minimal length of 80% of the words
    private const int STR_WORD_MIN_LEN = 2;
    // the expected maximal length of 80% of the words
    private const int STR_WORD_MAX_LEN = 20;
    private const float STR_WORD_MIN_LEN_NORMAL_IN_PCT = 0.9; // if 90% of the words have a "normal" length the text is supposed to be a text for humans


    /*
     * convert
     */

    /**
     * convert a database datetime string to a php DateTime object
     *
     * @param string|null $datetime_text the datetime as received from the database
     * @return DateTime the converted DateTime value or now()
     */
    function get_datetime(?string $datetime_text, string $obj_name = '', string $process = ''): DateTime
    {
        $result = new DateTime();
        try {
            $result = new DateTime($datetime_text);
        } catch (Exception $e) {
            $msg = 'Failed to convert the database DateTime value ' . $datetime_text;
            if ($obj_name != '') {
                $msg .= ' for ' . $obj_name;
            }
            if ($process != '') {
                $msg .= ' during ' . $process;
            }
            $msg .= ', because ' . $e;
            $msg .= ' reset to now';
            log_err($msg);
        }
        return $result;
    }

    /**
     * @param DateTime $time e.g. the time of the data snap of a cache entry
     * @return bool true if the time is before the max cache age, so the cache entry needs to be refilled
     */
    function is_older_than_cache_max_age(DateTime $time): bool
    {
        $result = true;
        $cut_time = new DateTime();
        try {
            $cut_time->modify($this->unquote(CACHE_MAX_AGE));
            $result = $time < $cut_time;
        } catch (Exception $e) {
            log_err('cannot apply the max cache age ' . CACHE_MAX_AGE . ': ' . $e->getMessage());
        }
        return $result;
    }

    /**
     * Converts a DateTime object into a URL-safe string parameter.
     *
     * @param DateTimeInterface $dateTime The date time object to convert.
     * @return string The URL-encoded date string.
     */
    function time_to_url(DateTimeInterface $dateTime): string
    {
        return urlencode($dateTime->format(DateTimeInterface::ATOM));
    }

    /**
     * convert a database boolean tiny int value to a php boolean object
     *
     * @param int|null $bool_value the value as received from the database
     * @return bool true if the database value is 1
     */
    function get_bool(?int $bool_value): bool
    {
        if ($bool_value == 1) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @return string the text of a boolean var
     */
    function dsp_bool(bool $bool_var): string
    {
        if ($bool_var) {
            $result = 'true';
        } else {
            $result = 'false';
        }
        return $result;
    }

    /**
     * recreate the term id for testing
     * @return int the id of the term witch is  (corresponding to id_obj())
     * must have the same logic as the database view and the frontend
     *
     * e.g.  1 for a word with id 1
     *  and  3 for a word with id 2
     *  and -1 for a triple with id 1
     *  and -3 for a triple with id 2
     *  and  2 for a formula with id 1
     *  and  4 for a formula with id 2
     *  and -2 for a verb with id 1
     *  and -4 for a verb with id 2
     * , -1 for a triple, 2 for a formula and -2 for a verb
     */
    function term_id(int $obj_id, string $class): int
    {
        $id = 0;
        if ($class == word::class) {
            $id = ($obj_id * 2) - 1;
        } elseif ($class == triple::class) {
            $id = ($obj_id * -2) + 1;
        } elseif ($class == verb::class) {
            $id = ($obj_id * -2);
        } elseif ($class == formula::class) {
            $id = ($obj_id * 2);
        } else {
            log_err('Unexpected class ' . $class . ' for ' . $obj_id . ' in lib.term_id()');
        }
        return $id;
    }


    /*
     * format
     */

    /**
     * @param string $string_with_multiple_spaces
     * @return string text with just single spaces
     */
    function trim(string $string_with_multiple_spaces): string
    {
        return trim(preg_replace('!\s+!', ' ', $string_with_multiple_spaces));
    }

    /**
     * @param string $string_with_multiple_spaces
     * @return string text without any single spaces
     */
    function trim_all_spaces(string $string_with_multiple_spaces): string
    {
        return trim(preg_replace('/\s+/', '', $string_with_multiple_spaces));
    }

    /**
     * @param string $string_with_new_lines
     * @return string text with just single spaces and without line feeds
     */
    function trim_lines(string $string_with_new_lines): string
    {
        return $this->trim(preg_replace('/[\n\r]/', ' ', $string_with_new_lines));
    }

    /**
     * @param string $sql_string
     * @return string text with just single spaces and all spaces removed not needed in a SQL
     */
    function trim_sql(string $sql_string): string
    {
        $result = $this->trim_lines($sql_string);
        $result = preg_replace('/\( /', '(', $result);
        $result = preg_replace('/ \)/', ')', $result);
        $result = preg_replace('/\) ;/', ');', $result);
        $result = preg_replace("/\) ';/", ")';", $result);
        return preg_replace('/, /', ',', $result);
    }

    /**
     * @param string $json_string
     * @return string text with just single spaces and all spaces removed not needed in a JSON
     */
    function trim_json(string $json_string): string
    {
        $result = $this->trim_lines($json_string);
        $result = preg_replace('/\[ {/', '[{', $result);
        $result = preg_replace('/] }/', ']}', $result);
        $result = preg_replace('/{ \[/', '{[', $result);
        $result = preg_replace('/} ]/', '}]', $result);
        $result = preg_replace('/" }/', '"}', $result);
        $result = preg_replace('/": /', '":', $result);
        $result = preg_replace('/, "/', ',"', $result);
        $result = preg_replace('/{ "/', '{"', $result);
        return preg_replace('/}, {/', '},{', $result);
    }

    /**
     * whitespace between two tags is never significant here, because format_html writes every tag
     * on its own line, so a space before a tag cannot be told apart from the indentation that
     * format_html has added; content whose exact spacing matters is kept on a single line by a
     * text-nowrap span, which format_html copies verbatim (see format_html)
     *
     * @param string $html_string
     * @return string text with just single spaces and all spaces removed not needed for HTML
     */
    function trim_html(string $html_string): string
    {
        // the json of a data script without the whitespace that format_html has added
        $result = $this->trim_lines($this->compact_json_scripts($html_string));

        // special case: replace system test winter time with daylight saving time
        $result = str_replace('2023-01-03T20:59:59+00:00', '2023-01-03T20:59:59+01:00', $result);
        $result = preg_replace('/ <td>/', '<td>', $result);
        $result = preg_replace('/ <\/td>/', '</td>', $result);
        $result = preg_replace('/ <th>/', '<th>', $result);
        $result = preg_replace('/ <\/th>/', '</th>', $result);
        $result = preg_replace('/ <tr>/', '<tr>', $result);
        $result = preg_replace('/ <\/tr>/', '</tr>', $result);
        $result = preg_replace('/> <div/', '><div', $result);
        $result = preg_replace('/> <\/div/', '></div', $result);
        $result = preg_replace('/> <table/', '><table', $result);
        $result = preg_replace('/> <\/table/', '></table', $result);
        $result = preg_replace('/> <footer/', '><footer', $result);
        $result = preg_replace('/> <\/footer/', '></footer', $result);
        $result = preg_replace('/" \/>/', '"/>', $result);
        $result = preg_replace('/" </', '"<', $result);
        $result = preg_replace('/ >/', '>', $result);
        $result = preg_replace('/ </', '<', $result);

        // remove a space directly after a tag e.g. '<td> 5' is the same as '<td>5'
        $result = preg_replace('/> /', '>', $result);

        // remove spaces not needed
        return preg_replace('/> </', '><', $result);
    }

    /**
     * @param string $html_string raw or compact HTML
     * @return string HTML with each tag on its own line and child content indented by four spaces;
     *                opening and closing tags of the same element share the same indentation level;
     *                the content of a style or script tag is text and never split at a "<",
     *                e.g. the css syntax '<integer>', and a style is written one css rule part per line
     */
    function format_html(string $html_string): string
    {
        $indent = 0;
        $tab = '    ';
        $result = '';
        $void_tags = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input',
            'link', 'meta', 'param', 'source', 'track', 'wbr'];
        // css class that marks a span whose whole subtree is kept on a single line
        $one_line = 'text-nowrap';
        // span nesting depth and buffer while collecting a one-line subtree
        $one_line_depth = 0;
        $one_line_buf = '';

        foreach ($this->html_tokens(trim($html_string)) as $token) {
            if (is_array($token)) {
                // a style or script: the opening tag, the tag name, the content and the closing tag
                [$open, $tag, $content, $close] = $token;
                $result .= str_repeat($tab, $indent) . $open . "\n";
                $raw_txt = trim($content);
                if ($raw_txt != '') {
                    if ($tag == 'style') {
                        $result .= $this->format_css($raw_txt, str_repeat($tab, $indent + 1), $tab);
                    } elseif (preg_match(self::JSON_SCRIPT_TAG, $open)) {
                        $result .= $this->format_json_text($raw_txt, str_repeat($tab, $indent + 1), $tab);
                    } else {
                        $result .= str_repeat($tab, $indent + 1) . $raw_txt . "\n";
                    }
                }
                $result .= str_repeat($tab, $indent) . $close . "\n";
                continue;
            }
            if ($one_line_depth > 0) {
                // keep the original spacing of the subtree by collecting the untrimmed tokens
                $one_line_buf .= $token;
                if (str_starts_with($token, '</span>')) {
                    $one_line_depth--;
                    if ($one_line_depth == 0) {
                        $result .= str_repeat($tab, $indent) . trim($one_line_buf) . "\n";
                        $one_line_buf = '';
                    }
                } elseif (str_starts_with($token, '<span')) {
                    $one_line_depth++;
                }
                continue;
            }
            $token = trim($token);
            if ($token === '') {
                continue;
            }
            if (preg_match('/^<\/([a-zA-Z][a-zA-Z0-9]*)/', $token)) {
                // closing tag: dedent first so it aligns with its opening tag
                $indent = max(0, $indent - 1);
                $result .= str_repeat($tab, $indent) . $token . "\n";
            } elseif (preg_match('/^<([a-zA-Z][a-zA-Z0-9]*)([\s\S]*?)>$/', $token, $m)) {
                $tag = strtolower($m[1]);
                $attrs = $m[2];
                if ($tag == 'span' and str_contains($attrs, $one_line)) {
                    // start collecting the whole subtree (incl. this opening tag) on one line
                    $one_line_depth = 1;
                    $one_line_buf = $token;
                } else {
                    $result .= str_repeat($tab, $indent) . $token . "\n";
                    if (!in_array($tag, $void_tags) && !str_ends_with(trim($attrs), '/')) {
                        $indent++;
                    }
                }
            } else {
                // text content or doctype/comment
                $result .= str_repeat($tab, $indent) . $token . "\n";
            }
        }

        return rtrim($result);
    }

    /**
     * the html split into tags and texts, with each style and script as one array token, because
     * its content is text that may contain a "<"; the end of a style or script is found by a string
     * search, so that a large seed does not exceed the backtrack limit of a regex
     *
     * @param string $html the trimmed html
     * @return array the tag and text strings and for a style or script
     *               an array of the opening tag, the lower case tag name, the content and the closing tag
     */
    private function html_tokens(string $html): array
    {
        $result = [];
        $pos = 0;
        while (preg_match('/<(style|script)\b[^>]*>/i', $html, $m, PREG_OFFSET_CAPTURE, $pos)) {
            $tag = strtolower($m[1][0]);
            $start = $m[0][1] + strlen($m[0][0]);
            $end = stripos($html, '</' . $tag, $start);
            $close_end = $end === false ? false : strpos($html, '>', $end);
            if ($close_end === false) {
                break;
            }
            $before = substr($html, $pos, $m[0][1] - $pos);
            $result = array_merge($result, $this->html_tag_tokens($before));
            $result[] = [$m[0][0], $tag, substr($html, $start, $end - $start),
                substr($html, $end, $close_end + 1 - $end)];
            $pos = $close_end + 1;
        }
        return array_merge($result, $this->html_tag_tokens(substr($html, $pos)));
    }

    /**
     * @param string $html a part of a html without a style or script
     * @return array the tag and text strings in their order
     */
    private function html_tag_tokens(string $html): array
    {
        $result = preg_split('/(<[^>]+>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        return $result === false ? [$html] : $result;
    }

    /**
     * the css of a style tag with each rule and declaration on its own line, indented by the depth
     * of its braces; a line ends only at a space after a "{", ";" or "}" outside a quote, so that
     * trim_html of the formatted css is the same as of the compact css
     * e.g. ".a {x: 1; y: 2;} .b {z: 3;}" is written as ".a {x: 1;", "y: 2;}" and ".b {z: 3;}"
     *
     * @param string $css the trimmed content of a style tag
     * @param string $start the indentation of the style tag content
     * @param string $tab the indentation of one brace level
     * @return string the css lines each ended by a new line
     */
    private function format_css(string $css, string $start, string $tab): string
    {
        $lines = [];
        $line = '';
        $depth = 0;
        // the brace depth at the start of the current line
        $line_depth = 0;
        $quote = '';
        $last = '';
        $len = strlen($css);
        for ($i = 0; $i < $len; $i++) {
            $char = $css[$i];
            if ($quote != '') {
                if ($char == $quote) {
                    $quote = '';
                }
            } elseif (ctype_space($char) and in_array($last, ['{', ';', '}'])) {
                // the space ends the line and is replaced by the new line
                $lines[] = [$line_depth, $line];
                $line = '';
                $line_depth = $depth;
                while ($i + 1 < $len and ctype_space($css[$i + 1])) {
                    $i++;
                }
                $last = '';
                continue;
            } elseif ($char == '"' or $char == "'") {
                $quote = $char;
            } elseif ($char == '{') {
                $depth++;
            } elseif ($char == '}') {
                $depth = max(0, $depth - 1);
            }
            $line .= $char;
            if (!ctype_space($char)) {
                $last = $quote == '' ? $char : '';
            }
        }
        $lines[] = [$line_depth, $line];
        $result = '';
        foreach ($lines as [$level, $txt]) {
            // a line that closes a block aligns with the line that has opened it
            if (str_starts_with($txt, '}')) {
                $level = max(0, $level - 1);
            }
            $result .= $start . str_repeat($tab, $level) . trim($txt) . "\n";
        }
        return $result;
    }

    /**
     * the json of a data script e.g. the seed of an editor with one key or value per line, indented
     * by the depth of its brackets; only whitespace outside a string is added, so that each number
     * e.g. a long id and each escape e.g. "<\/" stays as it is, and compact_json_text removes it again
     *
     * @param string $json the trimmed content of a script of type application/json
     * @param string $start the indentation of the script content
     * @param string $tab the indentation of one bracket level
     * @return string the json lines each ended by a new line
     */
    private function format_json_text(string $json, string $start, string $tab): string
    {
        $json = $this->compact_json_text($json);
        $result = $start;
        $depth = 0;
        $in_string = false;
        $len = strlen($json);
        for ($i = 0; $i < $len; $i++) {
            $char = $json[$i];
            if ($in_string) {
                $result .= $char;
                if ($char == '\\' and $i + 1 < $len) {
                    $i++;
                    $result .= $json[$i];
                } elseif ($char == '"') {
                    $in_string = false;
                }
            } elseif ($char == '"') {
                $in_string = true;
                $result .= $char;
            } elseif ($char == '{' or $char == '[') {
                $next = $json[$i + 1] ?? '';
                if (($char == '{' and $next == '}') or ($char == '[' and $next == ']')) {
                    // an empty object or list stays on one line
                    $result .= $char . $next;
                    $i++;
                } else {
                    $depth++;
                    $result .= $char . "\n" . $start . str_repeat($tab, $depth);
                }
            } elseif ($char == '}' or $char == ']') {
                $depth = max(0, $depth - 1);
                $result .= "\n" . $start . str_repeat($tab, $depth) . $char;
            } elseif ($char == ',') {
                $result .= $char . "\n" . $start . str_repeat($tab, $depth);
            } elseif ($char == ':') {
                $result .= ': ';
            } else {
                $result .= $char;
            }
        }
        return $result . "\n";
    }

    /**
     * the html with the json of each data script compacted by compact_json_text; found by a
     * string search and not by a regex over the content, which a large seed would exceed
     *
     * @param string $html a html page e.g. a snapshot formatted by format_html
     * @return string the html with each data script json without whitespace outside a string
     */
    private function compact_json_scripts(string $html): string
    {
        $result = '';
        $pos = 0;
        while (preg_match(self::JSON_SCRIPT_OPEN, $html, $m, PREG_OFFSET_CAPTURE, $pos)) {
            $start = $m[0][1] + strlen($m[0][0]);
            $end = stripos($html, '</script', $start);
            if ($end === false) {
                break;
            }
            $result .= substr($html, $pos, $start - $pos) . $this->compact_json_text(substr($html, $start, $end - $start));
            $pos = $end;
        }
        return $result . substr($html, $pos);
    }

    /**
     * @param string $json a json text e.g. formatted by format_json_text
     * @return string the json without any whitespace outside a string
     */
    function compact_json_text(string $json): string
    {
        $result = '';
        $in_string = false;
        $len = strlen($json);
        for ($i = 0; $i < $len; $i++) {
            $char = $json[$i];
            if ($in_string) {
                $result .= $char;
                if ($char == '\\' and $i + 1 < $len) {
                    $i++;
                    $result .= $json[$i];
                } elseif ($char == '"') {
                    $in_string = false;
                }
            } elseif ($char == '"') {
                $in_string = true;
                $result .= $char;
            } elseif (!ctype_space($char)) {
                $result .= $char;
            }
        }
        return $result;
    }

    /**
     * format a generated sql script so that it is easy to read and review
     * e.g. as in the test resource files of src/test/resources/db/format_test/
     * supports the postgres log functions, the mariadb log procedures,
     * the prepared insert and update statements
     * and the prepared select queries with the user sandbox case or if fields
     * a sql script that does not match any of these patterns is returned unchanged
     *
     * @param string $sql_string a generated sql script e.g. on a single line
     * @return string the formatted sql script or the unchanged input if no pattern matches
     */
    function sql_format(string $sql_string): string
    {
        $result = $sql_string;
        $sql = $this->trim($sql_string);
        // remove a trailing empty statement that e.g. the test call concatenation may add
        $sql = preg_replace('/; ?;$/', ';', $sql);
        $pg_function = '/^CREATE OR REPLACE FUNCTION (\S+) \((.+?)\) RETURNS (\w+) AS '
            . '\$\$ (DECLARE (.+?); )?BEGIN (.+) END \$\$ LANGUAGE plpgsql; '
            . '(PREPARE (\S+) \((.+?)\) AS SELECT (\S+) \((.+?)\); )?'
            . 'SELECT (\S+) \((.+)\);$/';
        $my_procedure = '/^DROP PROCEDURE IF EXISTS (\S+); CREATE PROCEDURE (\S+) \((.+?)\) '
            . 'BEGIN (.+) END; '
            . "(PREPARE (\S+) FROM 'SELECT (\S+) \((.+?)\)'; )?"
            . 'SELECT (\S+) \((.+)\);$/';
        $pg_insert = '/^PREPARE (\S+)(?: \((.+?)\))? AS (INSERT INTO .+);$/';
        $my_insert = "/^PREPARE (\S+) FROM '(INSERT INTO .+)';$/";
        $pg_update = '/^PREPARE (\S+) \((.+?)\) AS (UPDATE .+);$/';
        $my_update = "/^PREPARE (\S+) FROM '(UPDATE .+)';$/";
        $pg_select = '/^PREPARE (\S+)(?: \((.+?)\))? AS SELECT (.+?) FROM (.+);$/';
        $my_select = "/^PREPARE (\S+) FROM 'SELECT (.+?) FROM (.+)';$/";
        if (preg_match($pg_function, $sql, $prt)) {
            $result = $this->sql_format_function($prt);
        } elseif (preg_match($my_procedure, $sql, $prt)) {
            $result = $this->sql_format_procedure($prt);
        } elseif (preg_match($pg_insert, $sql, $prt)) {
            // the parameter list is optional e.g. an insert of only fixed values
            $params = ($prt[2] ?? '') != '' ? ' (' . implode(', ', $this->sql_split($prt[2])) . ')' : '';
            $result = 'PREPARE ' . $prt[1] . $params . " AS\n"
                . $this->sql_format_insert_stmt($prt[3]);
        } elseif (preg_match($my_insert, $sql, $prt)) {
            $result = 'PREPARE ' . $prt[1] . " FROM\n"
                . $this->sql_format_quoted($this->sql_format_insert_stmt($prt[2]));
        } elseif (preg_match($pg_update, $sql, $prt)) {
            $result = 'PREPARE ' . $prt[1] . ' (' . implode(', ', $this->sql_split($prt[2])) . ") AS\n"
                . $this->sql_format_update($prt[3]);
        } elseif (preg_match($my_update, $sql, $prt)) {
            $result = 'PREPARE ' . $prt[1] . " FROM\n"
                . $this->sql_format_quoted($this->sql_format_update($prt[2]));
        } elseif (preg_match($pg_select, $sql, $prt)) {
            // the parameter list is optional e.g. the count queries prepare without a parameter
            $params = ($prt[2] ?? '') != '' ? ' (' . implode(', ', $this->sql_split($prt[2])) . ')' : '';
            $result = 'PREPARE ' . $prt[1] . $params . " AS\n"
                . $this->sql_format_select_union($prt[3], $prt[4]) . ';';
        } elseif (preg_match($my_select, $sql, $prt)) {
            $body = $this->sql_format_select_union($prt[2], $prt[3]);
            // the opening quote of the mariadb query replaces part of the select indent
            $result = 'PREPARE ' . $prt[1] . " FROM\n"
                . "   '" . substr($body, 4) . "';";
        } elseif (preg_match('/^(-- -+ )?(?:-- -- .+? -- |CREATE (?:UNIQUE )?INDEX |CREATE TABLE |ALTER TABLE )/', $sql)) {
            $result = $this->sql_format_setup($sql);
        }
        return $result;
    }

    /**
     * format a table setup script the same way the existing setup sql test resource
     * files are formatted, i.e. a create table, index or foreign key / constraint
     * script (one or several statements with the matching header comment blocks):
     * a header comment block, for a CREATE TABLE one column per line with the names,
     * the types and the null clause aligned and the closing bracket on its own line,
     * for a group of COMMENT ON statements the IS aligned
     * and for an ALTER TABLE with several clauses one clause per line.
     *
     * the formatting only rearranges whitespace and never changes any token, so
     * a formatted script is always equal to the input once trim_sql is applied;
     * as a safety net the raw input is returned unchanged if the round trip fails
     *
     * @param string $sql a generated table setup script e.g. on a single line
     * @return string the formatted setup script or the unchanged input
     */
    private function sql_format_setup(string $sql): string
    {
        $input = $this->trim($sql);

        $result = '';
        $prev_kind = '';
        foreach ($this->sql_split($input, ';') as $st) {
            if ($st == '') {
                continue;
            }
            $piece = $this->sql_format_setup_stmt($st) . ';';
            $kind = $this->sql_format_setup_kind($piece);
            // a header prefixed statement always starts a new table section
            $starts_group = str_starts_with($piece, '--');
            if ($result == '') {
                $result = $piece;
            } elseif ($starts_group) {
                $result .= "\n\n" . $piece;
            } elseif ($kind == 'comment' and $prev_kind == 'comment') {
                // consecutive comments stay together
                $result .= "\n" . $piece;
            } elseif ($kind == 'index' and $prev_kind == 'index') {
                // consecutive CREATE INDEX statements stay together
                $result .= "\n" . $piece;
            } else {
                $result .= "\n\n" . $piece;
            }
            $prev_kind = $kind;
        }
        $result = $this->sql_format_align_comments($result) . "\n";

        // safety net: never change any token; keep the raw input if the reformat does not match
        // the input under the same normalization that the sql asserts use (trim_sql),
        // which e.g. ignores the spaces around brackets that only differ due to the formatting
        if ($this->trim_sql($result) != $this->trim_sql($sql)) {
            return $sql;
        }
        return $result;
    }

    /**
     * format one top level statement of a table setup script
     * i.e. split off the leading separator and '-- ... --' header comment, handle
     * the mariadb auto increment block, the CREATE TABLE and the ALTER TABLE clauses
     *
     * @param string $st one top level statement without the trailing ';'
     * @return string the formatted statement
     */
    private function sql_format_setup_stmt(string $st): string
    {
        $prefix = '';
        // a real separator line has many dashes; the '-- ... --' header has only two
        if (preg_match('/^(-- -{4,}) (.*)$/s', $st, $m)) {
            $prefix = $m[1] . "\n\n";
            $st = trim($m[2]);
        }
        // the auto increment block must be checked before the general header
        if (preg_match('/^-- -- AUTO_INCREMENT for table (\S+) -- ALTER TABLE (\S+) (MODIFY .+)$/s', $st, $m)) {
            return $prefix . "--\n-- AUTO_INCREMENT for table " . $m[1] . "\n--\n"
                . 'ALTER TABLE ' . $m[2] . "\n    " . trim($m[3]);
        }
        // the general '-- -- <header> -- <body>' block e.g. 'table structure ...',
        // 'indexes for table ...' or 'constraints for table ...';
        // a table without a statement leaves its header directly before the next one
        // e.g. 'indexes for table results_standard' before 'indexes for table results',
        // so each header gets its own block and the statement is not folded into a comment
        while (preg_match('/^-- -- (.+?) -- (.*)$/s', $st, $m)) {
            $prefix .= "--\n-- " . trim($m[1]) . "\n--\n\n";
            $st = trim($m[2]);
        }
        if (preg_match('/^CREATE TABLE /', $st)) {
            return $prefix . $this->sql_format_create_table($st);
        }
        // an ALTER TABLE with several comma separated clauses gets one clause per line
        if (preg_match('/^ALTER TABLE (\S+) (.+)$/s', $st, $m)) {
            $clauses = $this->sql_split($m[2], ',');
            if (count($clauses) > 1) {
                return $prefix . 'ALTER TABLE ' . $m[1] . "\n    " . implode(",\n    ", $clauses);
            }
            return $prefix . 'ALTER TABLE ' . $m[1] . ' ' . $m[2];
        }
        // COMMENT ON ..., a single CREATE INDEX and any other statement is kept on one line
        return $prefix . $st;
    }

    /**
     * format a single CREATE TABLE statement with one column per line, the names, the
     * types and the null clause aligned in columns and the closing bracket on its own line
     *
     * @param string $create the CREATE TABLE statement without the trailing ';'
     * @return string the formatted CREATE TABLE statement
     */
    private function sql_format_create_table(string $create): string
    {
        if (!preg_match('/^CREATE TABLE (IF NOT EXISTS )?(\S+) \((.*)$/s', $create, $m)) {
            return $create;
        }
        $if_not_exists = $m[1] ?? '';
        $table = $m[2];
        $rest = $m[3];

        // find the matching closing bracket of the column list
        $depth = 1;
        $in_quote = false;
        $len = strlen($rest);
        $cut = -1;
        for ($i = 0; $i < $len; $i++) {
            $ch = $rest[$i];
            if ($ch == "'") {
                $in_quote = !$in_quote;
            } elseif (!$in_quote) {
                if ($ch == '(') {
                    $depth++;
                } elseif ($ch == ')') {
                    $depth--;
                    if ($depth == 0) {
                        $cut = $i;
                        break;
                    }
                }
            }
        }
        if ($cut < 0) {
            return $create;
        }
        $cols_str = trim(substr($rest, 0, $cut));
        $tbl_tail = trim(substr($rest, $cut + 1)); // mariadb: ENGINE ... CHARSET ... COMMENT '...'

        // split the field definitions from the table constraints e.g. the PRIMARY KEY
        $defs = [];
        $constraints = [];
        foreach ($this->sql_split($cols_str, ',') as $c) {
            if ($c == '') {
                continue;
            }
            if (preg_match('/^(PRIMARY KEY|UNIQUE|KEY|CONSTRAINT|INDEX|FOREIGN KEY)\b/i', $c)) {
                $constraints[] = $c;
            } else {
                $defs[] = $c;
            }
        }

        // measure the column widths for the alignment
        $name_w = 0;
        $type_w = 0;
        $null_w = 0;
        $parsed = [];
        foreach ($defs as $c) {
            $sp = strpos($c, ' ');
            $name = $sp === false ? $c : substr($c, 0, $sp);
            $def = $sp === false ? '' : trim(substr($c, $sp + 1));
            $parsed[] = [$name, $def];
            $name_w = max($name_w, strlen($name));
            $sp2 = strpos($def, ' ');
            $type = $sp2 === false ? $def : substr($def, 0, $sp2);
            $after = $sp2 === false ? '' : trim(substr($def, $sp2 + 1));
            $type_w = max($type_w, strlen($type));
            if (str_starts_with($after, 'NOT NULL')) {
                $null_w = max($null_w, 8);
            } elseif (str_starts_with($after, 'DEFAULT NULL')) {
                $null_w = max($null_w, 12);
            }
        }

        // build the aligned column lines
        $lines = [];
        foreach ($parsed as [$name, $def]) {
            $sp = strpos($def, ' ');
            $type = $sp === false ? $def : substr($def, 0, $sp);
            $after = $sp === false ? '' : trim(substr($def, $sp + 1));
            $null_clause = '';
            $rem = $after;
            if (str_starts_with($after, 'NOT NULL')) {
                $null_clause = 'NOT NULL';
                $rem = trim(substr($after, 8));
            } elseif (str_starts_with($after, 'DEFAULT NULL')) {
                $null_clause = 'DEFAULT NULL';
                $rem = trim(substr($after, 12));
            }
            if ($null_clause != '') {
                $body = str_pad($type, $type_w) . ' '
                    . str_pad($null_clause, $null_w, ' ', STR_PAD_LEFT)
                    . ($rem != '' ? ' ' . $rem : '');
            } else {
                $body = str_pad($type, $type_w) . ($after != '' ? ' ' . $after : '');
            }
            $lines[] = '    ' . str_pad($name, $name_w) . ' ' . rtrim($body);
        }
        foreach ($constraints as $c) {
            $lines[] = '    ' . $c;
        }

        // the mariadb table options follow the closing bracket, one option per line
        $out = 'CREATE TABLE ' . $if_not_exists . $table . "\n(\n";
        $out .= implode(",\n", $lines) . "\n)";
        if ($tbl_tail != '') {
            if (preg_match("/^ENGINE = (\S+) DEFAULT CHARSET = (\S+) COMMENT ('.*')$/s", $tbl_tail, $em)) {
                $out .= "\n    ENGINE = " . $em[1] . "\n    DEFAULT CHARSET = " . $em[2]
                    . "\n    COMMENT " . $em[3];
            } else {
                $out .= ' ' . $tbl_tail;
            }
        }
        return $out;
    }

    /**
     * align the IS of each group of directly following COMMENT ON statements
     * so that the comment texts of one table start in the same column
     *
     * @param string $sql a formatted table setup script
     * @return string the script with the object names of each comment group padded
     */
    private function sql_format_align_comments(string $sql): string
    {
        $lines = explode("\n", $sql);
        $group = [];
        foreach ($lines as $pos => $line) {
            if (preg_match('/^(COMMENT ON (?:TABLE|COLUMN) \S+) IS (.*)$/', $line, $m)) {
                $group[$pos] = [$m[1], $m[2]];
            } else {
                $lines = $this->sql_format_align_comment_group($lines, $group);
                $group = [];
            }
        }
        $lines = $this->sql_format_align_comment_group($lines, $group);
        return implode("\n", $lines);
    }

    /**
     * pad the object names of one group of COMMENT ON statements to the longest of the group
     *
     * @param array $lines the lines of the formatted table setup script
     * @param array $group the parsed comment lines of one group keyed by the line position
     * @return array the lines with the comments of the given group aligned
     */
    private function sql_format_align_comment_group(array $lines, array $group): array
    {
        $width = 0;
        foreach ($group as [$head]) {
            $width = max($width, strlen($head));
        }
        foreach ($group as $pos => [$head, $text]) {
            $lines[$pos] = str_pad($head, $width) . ' IS ' . $text;
        }
        return $lines;
    }

    /**
     * classify a formatted statement to decide the blank lines between the statements
     *
     * @param string $piece a formatted top level statement
     * @return string the kind of the statement e.g. 'create', 'comment' or 'other'
     */
    private function sql_format_setup_kind(string $piece): string
    {
        if (str_contains($piece, 'CREATE TABLE')) {
            return 'create';
        }
        if (str_starts_with(ltrim($piece), 'COMMENT ON')) {
            return 'comment';
        }
        if (str_contains($piece, 'CREATE INDEX')) {
            return 'index';
        }
        if (str_contains($piece, 'AUTO_INCREMENT for table')) {
            return 'autoinc';
        }
        return 'other';
    }

    /**
     * format a postgres log function with the prepared test call
     *
     * @param array $prt the matched parts of the create function pattern
     * @return string the formatted postgres function script
     */
    private function sql_format_function(array $prt): string
    {
        $result = 'CREATE OR REPLACE FUNCTION ' . $prt[1] . "\n"
            . $this->sql_format_params($this->sql_split($prt[2])) . ' RETURNS ' . $prt[3] . " AS\n\$\$\n"
            . ($prt[5] != '' ? 'DECLARE ' . $prt[5] . ";\n" : '')
            . "BEGIN\n\n"
            . $this->sql_format_body($prt[6])
            . "\n\nEND\n\$\$ LANGUAGE plpgsql;\n\n";
        // a delete log script calls the function directly without the prepared test call
        if ($prt[7] != '') {
            $result .= 'PREPARE ' . $prt[8] . "\n"
                . '        (' . implode(', ', $this->sql_split($prt[9])) . ") AS\n"
                . 'SELECT ' . $prt[10] . "\n"
                . '        (' . implode(',', $this->sql_split($prt[11])) . ");\n\n";
        }
        return $result . 'SELECT ' . $prt[12] . "\n" . $this->sql_format_call_args($this->sql_split($prt[13]));
    }

    /**
     * format a mariadb log procedure with the prepared test call
     *
     * @param array $prt the matched parts of the create procedure pattern
     * @return string the formatted mariadb procedure script
     */
    private function sql_format_procedure(array $prt): string
    {
        // a delete log script calls the procedure directly and separates its parameters from the BEGIN by an empty line
        $begin = "\n\nBEGIN\n\n";
        if ($prt[5] != '') {
            $begin = "\nBEGIN\n\n";
        }
        $result = 'DROP PROCEDURE IF EXISTS ' . $prt[1] . ";\n"
            . 'CREATE PROCEDURE ' . $prt[2] . "\n"
            . $this->sql_format_params($this->sql_split($prt[3])) . $begin
            . $this->sql_format_body($prt[4])
            . "\n\nEND;\n\n";
        if ($prt[5] != '') {
            $result .= 'PREPARE ' . $prt[6] . " FROM\n"
                . "    'SELECT " . $prt[7] . ' (' . implode(',', $this->sql_split($prt[8])) . ")';\n\n";
        }
        return $result . 'SELECT ' . $prt[9] . "\n" . $this->sql_format_call_args($this->sql_split($prt[10]));
    }

    /**
     * split a sql list into its parts ignoring separators within quoted text or brackets
     *
     * @param string $sql_list the list part of a sql statement e.g. the parameters of a function
     * @param string $sep the separator char e.g. a comma for a parameter list
     * @return array the trimmed parts of the list
     */
    private function sql_split(string $sql_list, string $sep = ','): array
    {
        $result = [];
        $part = '';
        $in_quote = false;
        $depth = 0;
        foreach (str_split($sql_list) as $char) {
            if ($char == "'") {
                $in_quote = !$in_quote;
            }
            if (!$in_quote) {
                if ($char == '(') {
                    $depth++;
                } elseif ($char == ')') {
                    $depth--;
                }
            }
            if ($char == $sep and !$in_quote and $depth == 0) {
                $result[] = trim($part);
                $part = '';
            } else {
                $part .= $char;
            }
        }
        if (trim($part) != '') {
            $result[] = trim($part);
        }
        return $result;
    }

    /**
     * the number of sigil chars at the start of a sql value
     * used to align a column name with the name part of the matching value
     *
     * @param string $val a sql value e.g. '_word_id' or '@new_word_id'
     * @return int the number of leading sigil chars e.g. 1 for '_word_id'
     */
    private function sql_sigil(string $val): int
    {
        return strspn($val, '_@');
    }

    /**
     * format the parameters of a sql function with one parameter per line and the types aligned
     *
     * @param array $par_lst the parameters of the function e.g. ['_user_id bigint', ...]
     * @return string the parameter block including the brackets
     */
    private function sql_format_params(array $par_lst): string
    {
        $names = [];
        $types = [];
        foreach ($par_lst as $par) {
            $names[] = strtok($par, ' ');
            $types[] = trim(substr($par, strlen(strtok($par, ' '))));
        }
        $width = max(array_map('strlen', $names));
        $lines = [];
        foreach ($names as $i => $name) {
            $prefix = $i == 0 ? '    (' : '     ';
            $close = $i == count($names) - 1 ? ')' : ',';
            $lines[] = $prefix . str_pad($name, $width) . ' ' . $types[$i] . $close;
        }
        return implode("\n", $lines);
    }

    /**
     * format the statements of a sql log function body
     * the inserts into the same table share one column grid
     * the steps of a multi step script (e.g. an insert log that reuses the new row id)
     * are separated by blank lines
     *
     * @param string $body the single line body of the function or procedure
     * @return string the formatted body statements
     */
    private function sql_format_body(string $body): string
    {
        // parse the statements and collect the inserts by table for the grid alignment
        $parsed = [];
        $by_tbl = [];
        $multi_step = false;
        foreach ($this->sql_split($body, ';') as $stm) {
            if (preg_match('/^INSERT INTO (\S+) \((.+?)\) SELECT (.+?)( RETURNING (.+))?$/', $stm, $prt)) {
                $cols = $this->sql_split($prt[2]);
                $vals = $this->sql_split($prt[3]);
                // the grid pairs every column with its value, so a statement whose two lists
                // have a different length cannot be placed on it; like every other unexpected
                // statement of this class it is kept on a single line, which shows the broken
                // sql (e.g. an empty column name from an extra comma) as it is
                if (count($cols) != count($vals)) {
                    $parsed[] = ['type' => 'plain', 'stm' => $stm];
                } else {
                    $ins = [
                        'tbl' => $prt[1],
                        'cols' => $cols,
                        'vals' => $vals,
                        'returning' => trim($prt[5] ?? ''),
                    ];
                    $by_tbl[$prt[1]][] = $ins;
                    $parsed[] = ['type' => 'insert', 'ins' => $ins];
                    if ($ins['returning'] != '') {
                        $multi_step = true;
                    }
                }
            } elseif (preg_match('/^DELETE FROM (\S+) WHERE (.+)$/', $stm, $prt)) {
                $parsed[] = ['type' => 'delete', 'tbl' => $prt[1], 'where' => $prt[2]];
            } elseif (str_starts_with($stm, 'UPDATE ')) {
                $parsed[] = ['type' => 'update', 'stm' => $stm];
            } else {
                // e.g. 'SELECT LAST_INSERT_ID() ...' or 'RETURN new_word_id'
                $parsed[] = ['type' => 'plain', 'stm' => $stm];
                if (str_contains($stm, 'LAST_INSERT_ID')) {
                    $multi_step = true;
                }
            }
        }
        $grids = [];
        foreach ($by_tbl as $tbl => $ins_lst) {
            $grids[$tbl] = $this->sql_insert_grid($ins_lst);
        }

        // render the statements with a blank line between the steps
        $result = '';
        foreach ($parsed as $i => $stm) {
            if ($stm['type'] == 'insert') {
                [$widths, $last_start] = $grids[$stm['ins']['tbl']];
                $result .= $this->sql_format_insert($stm['ins'], $widths, $last_start);
            } elseif ($stm['type'] == 'update') {
                $result .= $this->sql_format_update($stm['stm']);
            } elseif ($stm['type'] == 'delete') {
                $result .= $this->sql_format_delete($stm['tbl'], $stm['where']);
            } else {
                $result .= '    ' . $stm['stm'] . ';';
            }
            if ($i < count($parsed) - 1) {
                $result .= ($multi_step or $parsed[$i + 1]['type'] != 'insert') ? "\n\n" : "\n";
            }
        }
        return $result;
    }

    /**
     * format a delete statement of a log function body with the keywords right aligned
     *
     * @param string $tbl the name of the table from which the rows are deleted
     * @param string $where the where condition e.g. "view_id = _view_id AND excluded = 1"
     * @return string the delete statement with one line per keyword and one line per where condition
     */
    private function sql_format_delete(string $tbl, string $where): string
    {
        $conds = explode(' AND ', $where);
        $result = "    DELETE\n      FROM " . $tbl . "\n     WHERE " . array_shift($conds);
        foreach ($conds as $cond) {
            $result .= "\n       AND " . $cond;
        }
        return $result . ';';
    }

    /**
     * compute the column grid shared by the inserts into the same table
     *
     * @param array $ins_lst the parsed insert statements of one table
     * @return array the max cell width per position and the start position of the last cell
     */
    private function sql_insert_grid(array $ins_lst): array
    {
        $widths = [];
        $last_start = 0;
        foreach ($ins_lst as $ins) {
            foreach ($ins['cols'] as $j => $col) {
                if ($j < count($ins['cols']) - 1) {
                    $val = $ins['vals'][$j];
                    $width = max($this->sql_sigil($val) + strlen($col), strlen($val)) + 1;
                    $widths[$j] = max($widths[$j] ?? 0, $width);
                }
            }
        }
        foreach ($ins_lst as $ins) {
            $pos = 0;
            for ($j = 0; $j < count($ins['cols']) - 1; $j++) {
                $pos += $widths[$j];
            }
            $last_start = max($last_start, $pos);
        }
        return [$widths, $last_start];
    }

    /**
     * format one insert statement on the shared grid of its table
     * each column name is aligned with the name part of the matching select value
     *
     * the columns and the values are pairwise, which sql_format_body has checked, so that a
     * malformed statement stays on one line there instead of reading a value that does not exist
     *
     * @param array $ins the parsed insert statement with the table, columns, values and returning part
     * @param array $widths the max cell width per position of the table grid
     * @param int $last_start the start position of the last cell of the table grid
     * @return string the insert and select lines with the matching entries in the same column
     */
    private function sql_format_insert(array $ins, array $widths, int $last_start): string
    {
        $col_line = '    INSERT INTO ' . $ins['tbl'] . ' (';
        $prefix_len = strlen($col_line);
        $val_line = str_pad('', 9) . 'SELECT' . str_pad('', $prefix_len - 15);
        $pos = 0;
        $last = count($ins['cols']) - 1;
        foreach ($ins['cols'] as $j => $col) {
            $val = $ins['vals'][$j];
            $sigil = str_pad('', $this->sql_sigil($val));
            if ($j < $last) {
                $col_line .= str_pad($sigil . $col . ',', $widths[$j]);
                $val_line .= str_pad($val . ',', $widths[$j]);
                $pos += $widths[$j];
            } else {
                $col_line .= str_pad('', $last_start - $pos) . $sigil . $col . ')';
                $val_line .= str_pad('', $last_start - $pos) . $val;
            }
        }
        $result = $col_line . "\n" . $val_line;
        if ($ins['returning'] != '') {
            $sigil_len = $this->sql_sigil($ins['vals'][$last]);
            $result .= "\n" . str_pad('      RETURNING', $prefix_len + $sigil_len) . $ins['returning'] . ';';
        } else {
            $result .= ' ;';
        }
        return $result;
    }

    /**
     * format a prepared insert statement with the field list, the value list and the
     * returning field on their own line, the keywords right aligned and the value list
     * starting in the same column as the field list
     *
     * @param string $stm a single line statement e.g. 'INSERT INTO sources (user_id) VALUES ($1) RETURNING source_id'
     * @return string the insert statement with one clause per line and the closing semicolon
     */
    private function sql_format_insert_stmt(string $stm): string
    {
        // an unexpected statement is kept on a single line
        if (!preg_match('/^INSERT INTO (\S+) \((.+?)\) VALUES \((.+?)\)(?: RETURNING (.+))?$/', $stm, $prt)) {
            return '    ' . $stm . ';';
        }
        $head = '    INSERT INTO ' . $prt[1] . ' ';
        $key_w = strlen('    INSERT INTO');
        $lines = [$head . '(' . implode(', ', $this->sql_split($prt[2])) . ')'];
        $lines[] = str_pad('VALUES', $key_w, ' ', STR_PAD_LEFT)
            . str_pad('', strlen($head) - $key_w)
            . '(' . implode(', ', $this->sql_split($prt[3])) . ')';
        if (($prt[4] ?? '') != '') {
            $lines[] = str_pad('RETURNING', $key_w, ' ', STR_PAD_LEFT) . ' ' . $prt[4];
        }
        return implode("\n", $lines) . ';';
    }

    /**
     * format an update statement with one field per line and the values aligned
     *
     * @param string $stm a single line statement e.g. 'UPDATE user_words SET word_name = _word_name WHERE ...'
     * @return string the update statement with aligned set fields and right aligned keywords
     */
    private function sql_format_update(string $stm): string
    {
        // an unexpected statement is kept on a single line
        if (!preg_match('/^UPDATE (\S+) SET (.+?) WHERE (.+)$/', $stm, $prt)) {
            return '    ' . $stm . ';';
        }
        $fields = [];
        $values = [];
        foreach ($this->sql_split($prt[2]) as $set) {
            $pair = explode('=', $set, 2);
            $fields[] = trim($pair[0]);
            $values[] = trim($pair[1]);
        }
        $width = max(array_map('strlen', $fields));
        $lines = ['    UPDATE ' . $prt[1]];
        foreach ($fields as $i => $field) {
            $prefix = $i == 0 ? '       SET ' : '           ';
            $close = $i == count($fields) - 1 ? '' : ',';
            $lines[] = $prefix . str_pad($field, $width) . ' = ' . $values[$i] . $close;
        }
        $conds = explode(' AND ', $prt[3]);
        foreach ($conds as $i => $cond) {
            $prefix = $i == 0 ? '     WHERE ' : '       AND ';
            $close = $i == count($conds) - 1 ? ';' : '';
            $lines[] = $prefix . trim($cond) . $close;
        }
        return implode("\n", $lines);
    }

    /**
     * quote a formatted mariadb statement e.g. an insert or an update
     * each line gets an extra leading space so that the statement
     * keeps its layout within the quotes
     *
     * @param string $stm a formatted statement without the quotes
     * @return string the formatted statement including the quotes
     */
    private function sql_format_quoted(string $stm): string
    {
        $lines = explode("\n", $stm);
        foreach ($lines as $i => $line) {
            if ($i == 0) {
                $lines[$i] = substr($line, 0, 4) . "'" . substr($line, 4);
            } else {
                $lines[$i] = ' ' . $line;
            }
        }
        // replace the closing semicolon with the closing quote
        return substr(implode("\n", $lines), 0, -1) . "';";
    }

    /**
     * format the arguments of the sql function test call with one argument per line
     *
     * @param array $arg_lst the call arguments e.g. ['3::bigint', "'mathematics'::text", ...]
     * @return string the argument block including the brackets and the closing semicolon
     */
    private function sql_format_call_args(array $arg_lst): string
    {
        $lines = [];
        foreach ($arg_lst as $i => $arg) {
            $prefix = $i == 0 ? '       (' : '        ';
            $close = $i == count($arg_lst) - 1 ? ');' : ',';
            $lines[] = $prefix . $arg . $close;
        }
        return implode("\n", $lines);
    }

    /**
     * format the field list of a prepared select query with one field per line
     * the user sandbox case or if fields are aligned to a common grid
     *
     * @param array $fld_lst the select fields e.g. ['s.word_id', 'CASE WHEN (u.word_name ...']
     * @return string the field lines starting with the select keyword
     */
    private function sql_format_select_fields(
        array  $fld_lst,
        string $first_prefix = '    SELECT     '
    ): string
    {
        // collect the widths of the case or if fields for the alignment
        // every user field shares one column width and every standard field another, so a field
        // is always padded with the width of its own column: padding it with the width of the
        // other column drops the separating space as soon as it is the longer one
        $case_text_u = 0; // the longest user field checked as text e.g. u.description
        $case_u = 0;      // the longest user field e.g. u.phrase_type_id
        $case_s = 0;      // the longest standard field e.g. s.phrase_type_id
        $case_pattern = "/^CASE WHEN \((\S+)( <> '')? IS (NOT TRUE|NULL)\) THEN (\S+) ELSE (\S+) END AS (\S+)$/";
        $if_pattern = '/^IF\((\S+) IS NULL, (\S+), (\S+)\) AS (\S+)$/';
        foreach ($fld_lst as $fld) {
            if (preg_match($case_pattern, $fld, $prt)) {
                if ($prt[2] != '') {
                    $case_text_u = max($case_text_u, strlen($prt[1]));
                }
                $case_u = max($case_u, strlen($prt[1]), strlen($prt[5]));
                $case_s = max($case_s, strlen($prt[4]));
            } elseif (preg_match($if_pattern, $fld, $prt)) {
                $case_u = max($case_u, strlen($prt[1]), strlen($prt[3]));
                $case_s = max($case_s, strlen($prt[2]));
            }
        }
        // the offset within the condition where the IS starts
        $is_off = max($case_text_u + 8, $case_u + 1);

        $lines = [];
        foreach ($fld_lst as $i => $fld) {
            if (preg_match($case_pattern, $fld, $prt)) {
                if ($prt[2] != '') {
                    $cond = str_pad($prt[1], $is_off - 7) . "<> ''  IS NOT TRUE";
                } else {
                    $cond = str_pad($prt[1], $is_off) . 'IS     NULL';
                }
                $line = 'CASE WHEN (' . $cond . ') THEN '
                    . str_pad($prt[4], $case_s + 1) . 'ELSE '
                    . str_pad($prt[5], $case_u + 1) . 'END AS ' . $prt[6];
            } elseif (preg_match($if_pattern, $fld, $prt)) {
                $line = 'IF(' . str_pad($prt[1], $case_u + 1) . 'IS NULL, '
                    . str_pad($prt[2] . ',', $case_s + 2)
                    . str_pad($prt[3] . ')', $case_u + 2) . 'AS ' . $prt[4];
            } else {
                $line = $fld;
            }
            $prefix = $i == 0 ? $first_prefix : str_pad('', 15);
            $lines[] = $prefix . $line;
        }
        return implode(",\n", $lines);
    }

    /**
     * split a select tail at the UNION keywords that combine the selects of the statement itself
     *
     * a UNION inside brackets belongs to a sub query e.g. the counted user tables of the user
     * change count, which has its own formatting, so only a UNION outside of all brackets splits
     *
     * @param string $tail the part of the query after the first FROM keyword
     * @return array the tail of each select of the union
     */
    private function sql_split_union(string $tail): array
    {
        $result = [];
        $needle = ' UNION SELECT ';
        $depth = 0;
        $start = 0;
        $pos = 0;
        while ($pos < strlen($tail)) {
            $chr = $tail[$pos];
            if ($chr == '(') {
                $depth++;
            }
            if ($chr == ')') {
                $depth--;
            }
            if ($depth == 0 and substr($tail, $pos, strlen($needle)) == $needle) {
                $result[] = substr($tail, $start, $pos - $start);
                $pos = $pos + strlen($needle);
                $start = $pos;
            } else {
                $pos++;
            }
        }
        $result[] = substr($tail, $start);
        return $result;
    }

    /**
     * format a select that may be a union of selects: each branch is formatted like a single
     * select and the branches are separated by an empty line with the UNION right aligned, so
     * that the fields of every branch start in the same column
     *
     * @param string $fields the fields of the first select
     * @param string $tail the part after the first FROM keyword incl. the union branches
     * @return string the formatted select, one branch after the other
     */
    private function sql_format_select_union(string $fields, string $tail): string
    {
        $branches = $this->sql_split_union($tail);
        $result = $this->sql_format_select_fields($this->sql_split($fields)) . "\n"
            . $this->sql_format_select_tail(array_shift($branches));
        foreach ($branches as $branch) {
            // the fields of a branch end at its own FROM keyword
            $from_pos = strpos($branch, ' FROM ');
            $branch_fields = substr($branch, 0, $from_pos);
            $branch_tail = substr($branch, $from_pos + strlen(' FROM '));
            $result .= "\n\n"
                . $this->sql_format_select_fields(
                    $this->sql_split($branch_fields), '  UNION SELECT ') . "\n"
                . $this->sql_format_select_tail($branch_tail);
        }
        return $result;
    }

    /**
     * format the from, join, where, order, limit and offset part of a prepared select query
     * with the keywords right aligned below the select
     *
     * @param string $tail the part of the query after the FROM keyword
     * @return string the formatted from, join, where, order, limit and offset lines
     */
    private function sql_format_select_tail(string $tail): string
    {
        // a join on a sub query (e.g. the user change count) is formatted separately
        if (str_contains($tail, ' LEFT JOIN (')) {
            return $this->sql_format_count_tail($tail);
        }
        // the paging and sorting clauses each get an own line, split from the end, because the
        // keywords follow each other in this order; the statement end (e.g. ";") rides on the
        // last clause like it rides on the last where condition
        [$rest, $offset] = $this->sql_split_clause($tail, ' OFFSET ');
        [$rest, $limit] = $this->sql_split_clause($rest, ' LIMIT ');
        [$rest, $order] = $this->sql_split_clause($rest, ' ORDER BY ');
        [$rest, $where] = $this->sql_split_clause($rest, ' WHERE ');
        $joins = explode(' LEFT JOIN ', $rest);
        $from = array_shift($joins);
        // a from part that is neither a table nor a table with an alias is not formatted further,
        // so that an unexpected select is shown unchanged instead of cut into wrong lines
        if (count(explode(' ', $from)) > 2) {
            $result = '          FROM ' . $tail;
        } else {
            $result = '          FROM ' . $from;
            $result .= $this->sql_format_joins($joins);
            if ($where != '') {
                $where_line = '         WHERE ';
                $conds = explode(' AND ', $where);
                // the OR of a bracketed where condition is right aligned to the WHERE
                $or_off = strlen($where_line) - 3;
                $result .= "\n" . $where_line . $this->sql_format_or_group($conds[0], $or_off);
                // the AND of a where condition is right aligned to the WHERE like the one of a join
                $and_off = strlen($where_line) - 4;
                for ($i = 1; $i < count($conds); $i++) {
                    $result .= "\n" . str_pad('', $and_off) . 'AND ' . $this->sql_format_or_group($conds[$i], $or_off);
                }
            }
            if ($order != '') {
                $result .= "\n      ORDER BY " . $this->sql_format_order($order);
            }
            if ($limit != '') {
                $result .= "\n         LIMIT " . $limit;
            }
            if ($offset != '') {
                $result .= "\n        OFFSET " . $offset;
            }
        }
        return $result;
    }

    /**
     * split the last clause of the given keyword from a select tail
     *
     * @param string $tail the part of the query that may end with the clause
     * @param string $keyword the clause keyword with the spaces around it e.g. " ORDER BY "
     * @return array the tail without the clause and the clause itself or an empty text
     */
    private function sql_split_clause(string $tail, string $keyword): array
    {
        $result = [$tail, ''];
        $pos = strrpos($tail, $keyword);
        if ($pos !== false) {
            $result = [substr($tail, 0, $pos), substr($tail, $pos + strlen($keyword))];
        }
        return $result;
    }

    /**
     * format the joins of a select with one join per line, the ON keywords below each other and
     * the equal signs of the join conditions in one column, so that the joins read as a table
     *
     * @param array $joins the joined tables with their alias and the on conditions
     * @return array the formatted join lines each starting with a line break
     */
    private function sql_format_joins(array $joins): string
    {
        // the widths of the two columns: the table with its alias and the left side of the condition
        $tbl_len = 0;
        $fld_len = 0;
        $join_lst = [];
        foreach ($joins as $join) {
            $on_pos = strpos($join, ' ON ');
            if ($on_pos !== false) {
                $tbl = substr($join, 0, $on_pos);
                $conds = explode(' AND ', substr($join, $on_pos + strlen(' ON ')));
                $tbl_len = max($tbl_len, strlen($tbl));
                $eq_pos = strpos($conds[0], ' = ');
                if ($eq_pos !== false) {
                    $fld_len = max($fld_len, $eq_pos);
                }
                $join_lst[] = [$tbl, $conds];
            }
        }
        $result = '';
        foreach ($join_lst as [$tbl, $conds]) {
            $join_line = '     LEFT JOIN ' . str_pad($tbl, $tbl_len) . ' ON ';
            $cond = $conds[0];
            $eq_pos = strpos($cond, ' = ');
            if ($eq_pos !== false) {
                $cond = str_pad(substr($cond, 0, $eq_pos), $fld_len) . substr($cond, $eq_pos);
            }
            $result .= "\n" . $join_line . $cond;
            // the AND of a join condition is right aligned to the ON
            $and_off = strlen($join_line) - 4;
            for ($i = 1; $i < count($conds); $i++) {
                $result .= "\n" . str_pad('', $and_off) . 'AND ' . $conds[$i];
            }
        }
        return $result;
    }

    /**
     * format the order fields of a select with one field per line and the sort direction of all
     * fields in one column, so that the direction of a field is never overlooked
     *
     * @param string $order the order fields with their direction as one comma separated text
     * @return string the order fields with a line break and the field indent between them
     */
    private function sql_format_order(string $order): string
    {
        // the width of the field column, which is the longest field name
        $fld_len = 0;
        $fld_lst = [];
        foreach (explode(', ', $order) as $fld) {
            $dir = '';
            $name = $fld;
            $dir_pos = strpos($fld, ' ');
            if ($dir_pos !== false) {
                $name = substr($fld, 0, $dir_pos);
                $dir = substr($fld, $dir_pos + 1);
            }
            $fld_len = max($fld_len, strlen($name));
            $fld_lst[] = [$name, $dir];
        }
        $lines = [];
        foreach ($fld_lst as [$name, $dir]) {
            $lines[] = $dir == '' ? $name : str_pad($name, $fld_len) . ' ' . $dir;
        }
        return implode(",\n" . str_pad('', 15), $lines);
    }

    /**
     * format a bracketed where condition of or parts with one part per line, so that every part starts in the column
     * after the opening bracket e.g. "( a ilike $1" and below "OR   a ilike $2 )"
     *
     * @param string $cond the where condition e.g. "( a ilike $1 OR a ilike $2 )"
     * @param int $or_off the number of spaces before each OR to align it right to the WHERE
     * @return string the condition with one line per or part or the unchanged condition if it is no bracketed or group
     */
    private function sql_format_or_group(string $cond, int $or_off): string
    {
        $result = $cond;
        if (str_starts_with($cond, '( ') and str_contains($cond, ' OR ')) {
            // the two spaces behind the OR match the width of the opening bracket and its space
            $or_line = "\n" . str_pad('', $or_off) . 'OR   ';
            $result = implode($or_line, explode(' OR ', $cond));
        }
        return $result;
    }

    /**
     * format the from, left join sub query, where and order part of a user change count select
     * the sub query counts the user sandbox rows per table and sums them up per user, so the
     * union of the per-table counts is shown one table per line below the wrapping sub query
     *
     * @param string $tail the part of the query after the outer FROM keyword
     * @return string the formatted from, join sub query, where and order lines
     */
    private function sql_format_count_tail(string $tail): string
    {
        // split off the outer table and the joined sub query
        $join_pos = strpos($tail, ' LEFT JOIN (');
        $outer_tbl = substr($tail, 0, $join_pos);
        [$sub, $rest] = $this->sql_paren_split(substr($tail, $join_pos + strlen(' LEFT JOIN ')));
        // the outer alias, the on condition and the optional where and order by follow the sub query
        preg_match('/^ (\S+) ON (.+?)( WHERE (.+?))?( ORDER BY (.+))?$/', $rest, $prt);
        $out_alias = $prt[1];
        $on = $prt[2];
        $where = $prt[4] ?? '';
        $order = $prt[6] ?? '';
        if (str_contains($sub, ' FROM ( ')) {
            $result = $this->sql_format_count_union($outer_tbl, $sub, $out_alias, $on);
        } else {
            // a sub query without a union e.g. the summed user log sessions is shown on one line
            $result = '          FROM ' . $outer_tbl;
            $result .= "\n" . '     LEFT JOIN (' . $sub . ') ' . $out_alias;
            $result .= "\n" . '            ON ' . $on;
        }
        if ($where != '') {
            $result .= "\n" . '         WHERE ' . $where;
        }
        if ($order != '') {
            // the paging of e.g. a top list follows the order and gets an own line per clause
            [$order, $offset] = $this->sql_split_clause($order, ' OFFSET ');
            [$order, $limit] = $this->sql_split_clause($order, ' LIMIT ');
            $result .= "\n" . '      ORDER BY ' . $order;
            if ($limit != '') {
                $result .= "\n" . '         LIMIT ' . $limit;
            }
            if ($offset != '') {
                $result .= "\n" . '        OFFSET ' . $offset;
            }
        }
        return $result;
    }

    /**
     * format the from and the left join sub query of a user change count select, which sums up
     * the union of the per-table counts, so the union is shown one table per line
     *
     * @param string $outer_tbl the outer table with its alias e.g. "users s"
     * @param string $sub the content of the joined sub query without the outer brackets
     * @param string $out_alias the alias of the joined sub query e.g. "l"
     * @param string $on the join condition
     * @return string the formatted from, join sub query and on lines
     */
    private function sql_format_count_union(string $outer_tbl, string $sub, string $out_alias, string $on): string
    {
        // split the wrapping sum sub query into its select part and the counted union
        $from_pos = strpos($sub, ' FROM ( ');
        $sum = substr($sub, strlen('SELECT '), $from_pos - strlen('SELECT '));
        [$union, $sub_rest] = $this->sql_paren_split(substr($sub, $from_pos + strlen(' FROM ')));
        preg_match('/^ (\S+) GROUP BY (.+)$/', $sub_rest, $sub_prt);
        $sub_alias = $sub_prt[1];
        $sub_group = $sub_prt[2];
        // one line per counted user table
        $branches = explode(' UNION ', $union);
        $last = count($branches) - 1;
        $result = '          FROM ' . $outer_tbl;
        $result .= "\n" . '     LEFT JOIN ( SELECT ' . $sum;
        foreach ($branches as $i => $branch) {
            $prefix = $i == 0 ? '                   FROM ( ' : '                    UNION ';
            $suffix = $i == $last ? ' ) ' . $sub_alias : '';
            $result .= "\n" . $prefix . $branch . $suffix;
        }
        $result .= "\n" . '               GROUP BY ' . $sub_group . ' ) ' . $out_alias;
        $result .= "\n" . '            ON ' . $on;
        return $result;
    }

    /**
     * split a string that starts with a '(' into the content of the first balanced
     * parenthesis pair and the remaining string after the matching ')'
     *
     * @param string $sql the string that starts with an opening parenthesis
     * @return array the trimmed inner content and the remaining string after the closing parenthesis
     */
    private function sql_paren_split(string $sql): array
    {
        $depth = 0;
        $end = -1;
        $len = strlen($sql);
        for ($i = 0; $i < $len; $i++) {
            if ($end < 0) {
                if ($sql[$i] == '(') {
                    $depth++;
                } elseif ($sql[$i] == ')') {
                    $depth--;
                    if ($depth == 0) {
                        $end = $i;
                    }
                }
            }
        }
        $inside = trim(substr($sql, 1, $end - 1));
        $rest = substr($sql, $end + 1);
        return [$inside, $rest];
    }

    /**
     * convert an HTML fragment to the plain text a user would see in the browser
     * so the result of a *_ui display function can be checked or logged in one line
     * e.g. the page title html of "Zurich" becomes
     * 'Zurich <fas fa-edit> (is a city, canton, ... / measure) (personal, admin protection)'
     * an icon is kept as a readable placeholder of its css class (e.g.
     * '<i class="fas fa-edit"></i>' -> '<fas fa-edit>'); every other tag is removed
     * and its text kept; a block tag (e.g. div, h4) becomes a single space so the
     * blocks stay separated, an inline tag (e.g. a, span) is dropped without a space
     *
     * @param string $html_string the HTML fragment e.g. the result of a *_ui display function
     * @return string the user-visible text with icons shown as '<css class>' placeholders
     */
    function html_to_text(string $html_string): string
    {
        // keep an icon as an encoded placeholder of its css class so the next
        // tag removal does not drop it e.g. '<i class="fas fa-edit">' -> '<fas fa-edit>'
        $result = preg_replace(
            '/<i\b[^>]*\bclass="([^"]*)"[^>]*>\s*<\/i>/i',
            '&lt;$1&gt;',
            $html_string
        );
        // a block tag separates its content, so replace its boundary with a space
        $block_tags = 'div|h[1-6]|p|ul|ol|li|table|thead|tbody|tr|td|th|header|footer|section|br|hr';
        $result = preg_replace('/<\/?(?:' . $block_tags . ')\b[^>]*>/i', ' ', $result);
        // an inline tag (e.g. the link around a related phrase) is dropped without a space
        $result = strip_tags($result);
        // turn entities (incl. the encoded icon placeholder) into their characters
        $result = html_entity_decode($result, ENT_QUOTES | ENT_HTML5);
        // collapse the spaces left by the removed block tags to a single space
        return $this->trim($result);
    }

    /**
     * convert an HTML fragment (e.g. the result of a view *_ui display function) to markdown
     * so an imported view can be validated against a human-readable ".md" screenshot
     *
     * unlike html_to_text this keeps the structure a plain text loses: a heading becomes the
     * matching number of '#', a table becomes a markdown table and a list item becomes a '- '
     * bullet; an icon is kept as an inline-code `css class` placeholder (valid markdown, unlike
     * the angle-bracket form of html_to_text) and every other tag is removed while its text is kept
     *
     * @param string $html_string the HTML fragment to convert
     * @return string the markdown representation of the given HTML
     */
    function html_to_markdown(string $html_string): string
    {
        // collapse the whitespace between tags so the source layout (e.g. the line breaks
        // and indentation between table rows) cannot add blank lines that break a markdown table,
        // but keep one space between two inline elements, which the browser shows e.g. between
        // the links of the unit "CO2-eq kg"
        $result = preg_replace('/>\s+</', '> <', $html_string);
        $result = preg_replace('/(<\/?(?:' . self::MD_BLOCK_TAGS . ')\b[^>]*>) (?=<)/i', '$1', $result);
        $result = preg_replace('/> (?=<\/?(?:' . self::MD_BLOCK_TAGS . ')\b)/i', '>', $result);
        // keep an icon as an inline-code placeholder of its css class so the next tag
        // removal does not drop it and the result stays valid markdown (an angle-bracket
        // placeholder would be hidden as an unknown html tag) e.g.
        // '<i class="fas fa-edit">' -> `fas fa-edit`
        $result = preg_replace(
            '/<i\b[^>]*\bclass="([^"]*)"[^>]*>\s*<\/i>/i',
            '`$1`',
            $result
        );
        // a heading becomes the matching number of markdown '#' on its own line
        $result = preg_replace_callback(
            '/<h([1-6])\b[^>]*>(.*?)<\/h\1>/is',
            function (array $m): string {
                return "\n" . str_repeat('#', (int)$m[1]) . ' ' . trim(strip_tags($m[2])) . "\n";
            },
            $result
        );
        // bold and emphasis become the matching markdown markers
        $result = preg_replace('/<(?:strong|b)\b[^>]*>(.*?)<\/(?:strong|b)>/is', '**$1**', $result);
        $result = preg_replace('/<em\b[^>]*>(.*?)<\/em>/is', '*$1*', $result);
        // each table row becomes a markdown table row, a header row adds the '---' separator
        $result = preg_replace_callback(
            '/<tr\b[^>]*>(.*?)<\/tr>/is',
            function (array $m): string {
                return $this->html_row_to_markdown($m[1]);
            },
            $result
        );
        // a list item becomes a '- ' bullet on its own line
        $result = preg_replace('/<li\b[^>]*>(.*?)<\/li>/is', "\n- $1", $result);
        // a line break or block boundary becomes a newline
        $block_tags = 'br|hr|p|div|ul|ol|section|header|footer';
        $result = preg_replace('/<\/?(?:' . $block_tags . ')\b[^>]*>/i', "\n", $result);
        // drop the remaining tags (the table wrapper and e.g. the link around a phrase)
        // without a newline so the converted table rows stay contiguous, but keep the text
        $result = strip_tags($result);
        // turn entities (incl. the encoded icon placeholder) into their characters
        $result = html_entity_decode($result, ENT_QUOTES | ENT_HTML5);
        // normalise the whitespace while keeping the markdown line structure
        return $this->trim_markdown($result);
    }

    /**
     * convert the inner HTML of one table row (between <tr> and </tr>) to a markdown table row;
     * a row that uses header cells (<th>) is followed by the markdown '---' separator row
     *
     * @param string $row_html the inner HTML of a single table row
     * @return string the markdown table row, with a separator line after a header row
     */
    private function html_row_to_markdown(string $row_html): string
    {
        $cells = [];
        $is_header = false;
        preg_match_all('/<(th|td)\b[^>]*>(.*?)<\/\1>/is', $row_html, $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            if (strtolower($match[1]) == 'th') {
                $is_header = true;
            }
            $cells[] = trim(strip_tags($match[2]));
        }
        $row = "\n| " . implode(' | ', $cells) . ' |';
        if ($is_header) {
            $row .= "\n| " . implode(' | ', array_fill(0, count($cells), '---')) . ' |';
        }
        return $row;
    }

    /**
     * normalise the whitespace of a markdown text without losing the line structure:
     * trim each line and collapse its inner spaces, then reduce a run of blank lines to one
     *
     * @param string $markdown the raw markdown that may contain volatile extra whitespace
     * @return string the markdown with a stable, minimal whitespace
     */
    private function trim_markdown(string $markdown): string
    {
        $clean = [];
        foreach (explode("\n", $markdown) as $line) {
            $clean[] = trim(preg_replace('!\h+!', ' ', $line));
        }
        $result = preg_replace('/\n{3,}/', "\n\n", implode("\n", $clean));
        return trim($result);
    }

    /**
     * replace volatile attribute values in HTML with fixed placeholders so snapshot tests stay stable
     * volatile values are attributes whose value changes on every request e.g. CSRF session tokens
     *
     * @param string $html the raw HTML that may contain volatile values
     * @param string $fixed_token replacement value for input fields with name="token"
     * @return string HTML with every token value replaced by $fixed_token
     */
    function fix_volatile_in_html(string $html, string $fixed_token): string
    {
        return preg_replace_callback(
            '/<input\b[^>]*>/i',
            function (array $m) use ($fixed_token): string {
                $tag = $m[0];
                if (preg_match('/\bname="token"/i', $tag)) {
                    $tag = preg_replace('/(\bvalue=")[^"]*(")/i', '${1}' . $fixed_token . '${2}', $tag);
                }
                return $tag;
            },
            $html
        );
    }

    function escape(string $txt_to_esc, string $chr_to_esc, string $esc_chr): string
    {
        // avoid using escaped var makers (probably not 100% correct)
        return str_replace($chr_to_esc, $esc_chr . $chr_to_esc, $txt_to_esc);
    }

    function unescape(string $txt_to_esc, string $chr_to_esc, string $esc_chr): string
    {
        // undo escaped vars
        return str_replace($esc_chr . $chr_to_esc, $chr_to_esc, $txt_to_esc);
    }

    function unquote(string $text): string
    {
        return trim($text, "\"'");
    }

    /*
     * select string part functions
     */

    /**
     * @param string $text the text from which a part should be taken e.g. "select" of "ignore start<select>end ignore"
     * @param string $maker_start e.g. "start<"
     * @param string $maker_end e.g. ">end"
     * @return string the selected text e.g. "select"
     */
    function str_between(string $text, string $maker_start, string $maker_end): string
    {
        $result = $this->str_right_of($text, $maker_start);
        return $this->str_left_of($result, $maker_end);
    }

    /**
     * @param string|null $text the text from which the left part should be taken e.g. "select" of "select>end ignore"
     * @param string|null $maker e.g. ">end"
     * @return string the selected text e.g. "select"
     */
    static function str_left_of(?string $text, ?string $maker): string
    {
        $result = "";
        if ($text == null) {
            $text = "";
        }
        if ($maker == null) {
            $maker = "";
        }
        $pos = strpos($text, $maker);
        if ($pos > 0) {
            $result = substr($text, 0, strpos($text, $maker));
        }
        return $result;
    }

    /**
     * @param string $text the text from which the maker several times e.g. "cfg\formula\formula"
     * @param string $maker e.g. "\formula"
     * @return string the text without the last maker e.g. "cfg\formula"
     */
    function str_left_of_last(string $text, string $maker): string
    {
        $result = "";
        $pos = strrpos($text, $maker);
        if ($pos > 0) {
            $result = substr($text, 0, strrpos($text, $maker));
        }
        return $result;
    }

    /**
     * @param string|null $text the text from which the right part should be taken e.g. "select" of "ignore start<select"
     * @param string|null $maker e.g. "start<"
     * @return string the selected text e.g. "select"
     */
    static function str_right_of(?string $text, ?string $maker): string
    {
        $result = "";
        if ($text == null) {
            $text = "";
        }
        if ($maker == null) {
            $maker = "";
        }
        if ($text !== $maker) {
            if (substr($text, strpos($text, $maker), strlen($maker)) === $maker) {
                $result = substr($text, strpos($text, $maker) + strlen($maker));
            }
        }
        return $result;
    }

    /**
     * @param string|null $text the text from which the right part should be taken e.g. "select" of "ignore start<select"
     *                          or the complete text if maker not found
     * @param string|null $maker e.g. "start<"
     * @return string the selected text e.g. "select"
     */
    function str_left_of_or_all(?string $text, ?string $maker): string
    {
        if ($text == null) {
            $text = "";
        }
        $result = $text;
        if ($maker == null) {
            $maker = "";
        }
        if ($result !== $maker) {
            while (str_contains($result, $maker)) {
                if (substr($result, strpos($result, $maker), strlen($maker)) === $maker) {
                    $result = substr($text, 0, strpos($text, $maker));
                }
            }
        }
        return $result;
    }

    /**
     * @param string|null $text the text from which the right part should be taken e.g. "select" of "ignore start<select"
     *                          or the complete text if maker not found
     * @param string|null $maker e.g. "start<"
     * @return string the selected text e.g. "select"
     */
    static function str_right_of_or_all(?string $text, ?string $maker): string
    {
        if ($text == null) {
            $text = "";
        }
        $result = $text;
        if ($maker == null) {
            $maker = "";
        }
        if ($result !== $maker) {
            while (str_contains($result, $maker)) {
                if (substr($result, strpos($result, $maker), strlen($maker)) === $maker) {
                    $result = substr($result, strpos($result, $maker) + strlen($maker));
                }
            }
        }
        return $result;
    }

    /*
     * string functions (to be dismissed)
     * some small string related functions to shorten code and make the code clearer
     */

    function str_left(string $text, int $pos): string
    {
        return substr($text, 0, $pos);
    }

    function str_right(string $text, int $pos): string
    {
        return substr($text, $pos * -1);
    }

    function camelize(string $input, string $separator = '_'): string
    {
        return str_replace($separator, '', ucwords($input, $separator));
    }

    function camelize_ex_1(string $input, string $separator = '_'): string
    {
        return str_replace($separator, '', lcfirst(ucwords($input, $separator)));
    }

    /**
     * @param string $text
     * @return string
     */
    function str_to_file(string $text): string
    {
        $text = str_replace('.', '', $text);
        $text = str_replace('/', '', $text);
        $text = str_replace(',', '_', $text);
        return substr($text, 0, 32);
    }

    /**
     * translated a text with a list of variables to the user interface language
     * and replace the variable names with the variable values
     *
     * @param array $msg_var_lst list with the variable names and the matching values
     * @param object|null $mtr the translator object of the back or frontend
     * @param string $lan the code id of the language of the text e.g. of the page, empty for the language of the translator
     * @return string the translated text for all messages with vars
     */
    function msg_var_text(array $msg_var_lst, object|null $mtr = null, string $lan = ''): string
    {
        $part = '';
        foreach ($msg_var_lst as $msg_var) {
            if ($part != '') {
                $part .= ', ';
            }
            if ($mtr != null) {
                $msg_txt = $mtr->txt($msg_var[0], $lan);
            } else {
                // use ->value for backed enums (e.g. messages::PASSWORD_WRONG) because PHP 8.1+ does not implicitly cast them to string
                $msg_txt = $msg_var[0] instanceof \BackedEnum ? $msg_var[0]->value : (string)$msg_var[0];
            }
            foreach ($msg_var[1] as $key => $var) {
                $msg_txt = $this->msg_var_replace($msg_txt, $key, $var);
            }
            // replace the escaped var makers
            $msg_txt = str_replace(msg_id::VAR_ESC_START, msg_id::VAR_START, $msg_txt);
            $msg_txt = str_replace(msg_id::VAR_ESC_END, msg_id::VAR_END, $msg_txt);
            $part .= $msg_txt;
        }
        return $part;
    }

    /**
     * replace one message var with the message value
     *
     * @param string $msg_txt the message text before the variable replacement
     * @param string $key the variable name
     * @param string|null $var the value to be used
     * @return string the message text after the variable replacement
     */
    function msg_var_replace(string $msg_txt, string $key, ?string $var): string
    {
        // avoid using escaped var makers (probably not 100% correct)
        $msg_txt = str_replace(
            msg_id::VAR_ESC_START . $key . msg_id::VAR_ESC_END,
            msg_id::VAR_TEMP_START . msg_id::VAR_TEMP_VAR . $key . msg_id::VAR_TEMP_END, $msg_txt);
        // replace the var
        $msg_txt = str_replace(
            msg_id::VAR_START . $key . msg_id::VAR_END,
            $var, $msg_txt);
        // undo escaped vars
        return str_replace(
            msg_id::VAR_TEMP_START . msg_id::VAR_TEMP_VAR . $key . msg_id::VAR_TEMP_END,
            msg_id::VAR_ESC_START . $key . msg_id::VAR_ESC_END, $msg_txt);
    }


    /*
     * list functions (to be replaced by standard functions if possible)
     */

    function array_flat(array $array): array
    {
        $return = array();
        array_walk_recursive($array, function ($a) use (&$return) {
            $return[] = $a;
        });
        return $return;
    }

    function array_keys_r($array): array
    {
        $keys = array_keys($array);

        foreach ($array as $sub_array)
            if (is_array($sub_array))
                $keys = array_merge($keys, $this->array_keys_r($sub_array));

        return $keys;
    }

    function array_filter_r(array $array, callable $callback): array
    {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $array[$key] = $this->array_filter_r($value, $callback);
            } else {
                if ($callback($value, $key)) {
                    unset($array[$key]);
                }
            }
        }

        return $array;
    }

    /**
     * check if the order of two array matches
     * and only return false if the short array has a different order than the long array
     * @param array $order e.g. the list of function in a section of all classes
     * @param array $compare e.g. the list of function in a section of a class
     * @return bool false if the order does not match
     */
    function arrayCompareOrder(array $order, array $compare): bool
    {
        $result = true;
        // reset the keys for both arrays to have increasing numbers as keys
        $order = array_values($order);
        $compare = array_values($compare);
        // reset the position for the previous value
        $pre = 0;
        // check if order matches
        foreach ($order as $value) {
            $pos = array_search($value, $compare);
            if ($pos !== false) {
                if ($pos < $pre) {
                    $result = false;
                } else {
                    $pre = $pos;
                }
            }
        }

        return $result;
    }

    /**
     * return the first value of an array which is in a different order in the two given array
     * @param array $order e.g. the list of function in a section of all classes
     * @param array $compare e.g. the list of function in a section of a class
     * @return string description of the first
     */
    function arrayOrderDiff(array $order, array $compare): string
    {
        $txt = '';
        // reset the keys for both arrays to have increasing numbers as keys
        $order = array_values($order);
        $compare = array_values($compare);
        // reset the position for the previous value
        $pre = 0;
        // check if order matches
        foreach ($order as $value) {
            $pos = array_search($value, $compare);
            if ($pos !== false) {
                if ($pos < $pre) {
                    // only the first difference is named, because moving that function
                    // is expected to fix the following differences as well
                    if ($txt == '') {
                        $txt = $value . ' should be before ' . $compare[$pre];
                    }
                } else {
                    $pre = $pos;
                }
            }
        }

        return $txt;
    }

    /**
     * add string to array after a string or at the end
     * @param array $lst e.g. the list of function in a section of all classes
     * @param string|array $new e.g. the function name to add
     * @param string $at e.g. the previous function name
     * @param string $new_key e.g. the previous function name
     * @return array the array with the new function added
     */
    function arrayAddAfter(array $lst, string|array $new, string $at, string $new_key = ''): array
    {
        $out = [];
        $offset = 0;
        $pos = 0;
        $added = false;
        foreach ($lst as $key => $val) {
            if (is_numeric($key) and $offset != 0) {
                $out[$key + $offset] = $val;
            } else {
                $out[$key] = $val;
            }
            if ($val == $at) {
                if (is_numeric($key) and $key == $pos) {
                    $offset = 1;
                    $out[$key + $offset] = $new;
                } else {
                    if ($new_key == '') {
                        $new_key_gen = 0;
                        while (array_key_exists($new_key, $lst)) {
                            $new_key_gen++;
                        }
                        $new_key = $new_key_gen;
                    }
                    $out[$new_key] = $new;
                }
                $added = true;
            }
            $pos++;
        }
        if (!$added) {
            if ($new_key == '') {
                $out[] = $new;
            } else {
                $out[$new_key] = $new;
            }
        }
        return $out;
    }

    /**
     * add string to array after a string or at the end
     * @param array $lst e.g. the list of function in a section of all classes
     * @param array $new e.g. the function name to add
     * @param string $before e.g. the previous function name
     * @return array the array with the new function added
     */
    function arrayAddArrayBefore(array $lst, array $new, string $before): array
    {
        $out = [];
        $offset = 0;
        $added = false;
        $new_keys = array_keys($new);
        foreach ($lst as $key => $val) {
            if (is_array($val)) {
                $test_val = $key;
            } else {
                $test_val = $val;
            }
            if ($test_val == $before) {
                if (is_numeric($key)) {
                    $offset = 1;
                    foreach ($new as $to_add) {
                        $out[] = $to_add;
                        $offset++;
                    }
                } else {
                    $pos = 0;
                    foreach ($new as $add_key => $to_add) {
                        $new_key = $new_keys[$pos];
                        if (array_key_exists($new_key, $lst)) {
                            $out_row = $lst[$new_key];
                            if (is_string($to_add)) {
                                $out_row[$add_key] = $to_add;
                            } elseif (is_array($to_add)) {
                                foreach ($to_add as $add_part_key => $add_part) {
                                    // TODO Prio 2 prevent overwrites
                                    $out_row[$add_part_key] = $add_part;
                                }
                            }
                            $out[$new_key] = $out_row;
                        } else {
                            $out[$new_key] = $to_add;
                        }
                        $pos++;
                    }
                }
                $added = true;
            }

            if (is_numeric($key) and $offset != 0) {
                $out[] = $val;
            } else {
                $out[$key] = $val;
            }
        }
        if (!$added) {
            $out = array_merge($lst, $new);
        }
        return $out;
    }

    /**
     * if an array contains an array get the first two columns and create a key / value array
     * e.g. if the original array entry ['key','value','default'] the result is 'key' => 'value'
     *
     * @param array $array an array that has an array for each entry with at least two entries
     * @return array an array with the first two columns of the array where the first is the key
     */
    function array_get_first_two_col(array $array): array
    {
        $return = [];
        foreach ($array as $row) {
            if (array_key_exists(0, $row) and array_key_exists(1, $row)) {
                $return[$row[0]] = $row[1];
            } else {
                log_err(implode(',', $array) . ' must have at least two col');
            }
        }
        return $return;
    }

    /**
     * merge two array and ignore if the key is numeric
     * @param array $array1
     * @param array $array2
     * @return array
     */
    function array_merge_by_key(array $array1, array $array2): array
    {
        $result = [];
        foreach ($array1 as $key => $value) {
            $result[$key] = $value;
        }
        foreach ($array2 as $key => $value) {
            if (!array_key_exists($key, $result)) {
                $result[$key] = $value;
            }
        }
        return $result;
    }

    /**
     * recursive count of the number of elements in an array but limited to a given level
     * @param array $json_array the array that should be analysed
     * @param int $levels the number of levels that should be taken into account (-1 or empty for unlimited levels)
     * @param int $level used for the recursive
     * @return int the number of elements
     */
    function count_recursive(array $json_array, int $levels = -1, int $level = 1): int
    {
        $result = 0;
        if ($json_array != null) {
            if ($level <= $levels or $levels == -1) {
                foreach ($json_array as $sub_array) {
                    $result++;
                    if (is_array($sub_array)) {
                        $result = $result + $this->count_recursive($sub_array, $levels, ++$level);
                    }
                }
            }
        }
        return $result;
    }

    function dsp_count(?array $in_array): int
    {
        $result = 0;
        if ($in_array != null) {
            $result = count($in_array);
        }
        return $result;
    }

    /**
     * remove all empty string entries from an array
     * @param array|null $in_array the array with empty strings or string with leading spaces
     * @return array the value comma separated or "null" if the array is empty
     */
    function array_trim(?array $in_array): array
    {
        $result = array();
        if ($in_array != null) {
            foreach ($in_array as $item) {
                if (trim($item) <> '') {
                    $result[] = trim($item);
                }
            }
        }
        return $result;
    }

    /**
     * prepare an array for an SQL statement
     * maybe needs esc of values and check of SQL injection
     *
     * @param array $in_array the array that should be formatted
     * @param string $start the start text of the SQL statement
     * @param string $end the end text of the SQL statement
     * @return string the values comma separated or "" if the array is empty
     */
    function sql_array(
        array  $in_array,
        string $start = '',
        string $end = '',
        bool   $sql_format = false): string
    {
        global $db_con;
        $result = '';
        if ($in_array != null) {
            if (count($in_array) > 0) {
                if ($sql_format) {
                    $result = $start . $db_con->sf(implode(',', $in_array)) . $end;
                } else {
                    $result = $start . implode(',', $in_array) . $end;
                }
            }
        }
        return $result;
    }

    /**
     * @return array with all entries of the list that are not in the second list
     */
    function lst_not_in(array $in_lst, array $exclude_lst): array
    {
        $lib = new library();
        $result = array();
        foreach ($in_lst as $lst_entry) {
            if (!in_array($lst_entry, $exclude_lst)) {
                $result[] = $lst_entry;
            }
        }
        return $result;
    }

    /**
     * create an url parameter text out of an id array
     * @param array $ids
     * @param string $par_name
     * @return string
     */
    function ids_to_url(array $ids, string $par_name): string
    {
        $result = "";
        foreach (array_keys($ids) as $pos) {
            $nbr = $pos + 1;
            if ($ids[$pos] <> "" or $ids[$pos] === 0) {
                $result .= "&" . $par_name . $nbr . "=" . $ids[$pos];
            }
        }
        return $result;
    }

    /**
     * @param array $ids that can contain o and null values
     * @return array with positive or negative numbers
     */
    function ids_not_empty(array $ids): array
    {
        $result = array();
        foreach ($ids as $id) {
            if ($id != null) {
                if ($id > 0) {
                    $result[] = $id;
                }
            }
        }
        return $result;
    }

    function not_msg(
        string|array|null $result,
        string|array|null $target
    ): string
    {
        $msg = '';
        if ($result == $target) {
            $msg = $result . ' should not be ' . $target;
        }
        return $msg;
    }


    /*
     * diff
     */

    /**
     * explains the difference between two strings or arrays
     * in a useful human-readable format
     *
     * @param string|array|null $result the actual value that should be checked
     * @param string|array|null $target the expected value to compare
     * @param bool $ignore_order true if the array can be resorted to find the matches
     * @return string an empty string if the actual value matches the expected
     */
    function diff_msg(
        string|array|null $result,
        string|array|null $target,
        bool              $ignore_order = true): string
    {
        if (is_string($target) and is_string($result)) {
            $msg = $this->str_diff_msg($result, $target);
        } elseif (is_array($target) and is_array($result)) {
            $msg = $this->array_explain_missing($result, $target);
            $msg .= $this->array_explain_missing($target, $result, self::STR_DIFF_DEL_START, self::STR_DIFF_DEL_END);
            if ($msg == '') {
                $msg = $this->array_diff_msg($result, $target, $ignore_order);
            }
        } elseif ($target == null and $result == null) {
            $msg = 'Both are null';
        } else {
            $msg = 'The type combination of ' . gettype($target) . ' and ' . gettype($result) . ' are not expected.';
        }
        return $msg;
    }

    /**
     * explains the difference between two csv texts line by line, because a char diff of a large csv takes hours
     * a changed order or a repeated line is only shown if no other line differs
     *
     * @param string $result the actual csv text that should be checked
     * @param string $target the expected csv text to compare
     * @param int $max_lines the number of different lines to show; all lines are compared and counted anyway
     * @return string an empty string if the actual text matches the expected
     */
    function csv_diff_msg(string $result, string $target, int $max_lines = self::CSV_DIFF_MAX_LINES): string
    {
        if ($result === $target) {
            return '';
        }
        $result_lines = explode("\n", $result);
        $target_lines = explode("\n", $target);
        $added = array_diff($result_lines, $target_lines);
        $removed = array_diff($target_lines, $result_lines);
        if ($added == [] and $removed == []) {
            $added = array_diff_assoc($result_lines, $target_lines);
            $removed = array_diff_assoc($target_lines, $result_lines);
        }

        // the removed and the added text of the same line number are one difference
        $diffs = [];
        foreach ($removed as $pos => $line) {
            $diffs[$pos] = self::STR_DIFF_DEL_START . $line . self::STR_DIFF_DEL_END;
        }
        foreach ($added as $pos => $line) {
            $diffs[$pos] = ($diffs[$pos] ?? '') . self::STR_DIFF_ADD_START . $line . self::STR_DIFF_ADD_END;
        }
        ksort($diffs);

        // the total is shown first, because the test log may cut the end of a long message
        $msg = count($diffs) . ' lines differ';
        if (count($diffs) > $max_lines) {
            $msg .= ', the first ' . $max_lines;
        }
        $shown = [];
        foreach (array_slice($diffs, 0, $max_lines, true) as $pos => $diff) {
            $shown[] = 'line ' . ($pos + 1) . ' ' . $diff;
        }
        return $msg . ': ' . implode(', ', $shown);
    }

    /**
     * explains the difference between two strings
     * in a useful human-readable format
     *
     * @param string $result the actual value that should be checked
     * @param string $target the expected value to compare
     * @return string an empty string if the actual value matches the expected
     */
    private function str_diff_msg(string $result, string $target): string
    {
        $msg = '';
        if ($result != $target) {
            if (is_numeric($result) && is_numeric($target)) {
                $result = round($result, self::DIFF_NUM_PRECISION);
                $target = round($target, self::DIFF_NUM_PRECISION);
                if ($result != $target) {
                    $msg .= 'number ' . $result . ' != ' . $target;
                    // TODO Prio 3 add this message on level info
                    // } else {
                    //    $msg = 'number ' . $result . ' ≈ ' . $target;
                }
            } else {
                if ($target == '') {
                    $msg .= 'Target is not expected to be empty ' . $result;
                } else {
                    $diff = $this->str_diff($target, $result);
                    if ($diff != '') {
                        $msg .= $diff;
                    }
                }
            }
        }
        return $msg;
    }

    /**
     * explains the difference between two arrays
     * in a useful human-readable format
     *
     * @param array $result the actual value that should be checked
     * @param array $target the expected value to compare
     * @return string an empty string if the actual value matches the expected
     */
    private function array_diff_msg(
        array $result,
        array $target,
        bool  $ignore_order = true): string
    {
        $msg = '';
        if ($ignore_order) {
            // sort only if needed
            $do_sort = false;
            $pos = 0;
            $result_keys = array_keys($result);
            $result_value = array_values($result);
            foreach ($target as $key => $value) {
                // sort is only needed
                // if the key on the same position does not match matches
                if ($result_keys[$pos] != $key) {
                    $do_sort = true;
                }
                // or the value does not match
                if ($result_value[$pos] != $value) {
                    $do_sort = true;
                }
                $pos++;
            }
            if ($do_sort) {
                sort($target);
                sort($result);
            }
        }
        // in an array each value needs to be the same
        foreach ($target as $key => $value) {
            if (array_key_exists($key, $result)) {
                if ($value != $result[$key]) {
                    // check if the diff is only the order of the items
                    $diff = $this->diff_msg($result[$key], $value);
                    if ($diff != '') {
                        $msg .= $this->str_sep($msg);
                        $msg .= 'pos  ' . $key . ': ' . $diff;
                    }
                }
            }
        }
        return $msg;
    }

    /**
     * explains which parts of the target are missing
     * in the result in a useful human-readable format
     *
     * @param string|array $result the actual result that can contain more than the target
     * @param string|array $target the part that must at least be part of the result
     * @return string an empty string if all target entries are part of the result
     */
    function explain_missing(string|array $result, string|array $target): string
    {
        if (is_array($target) and is_array($result)) {
            if ($result !== $target) {
                $msg = $this->array_explain_missing($result, $target, with_values: true);
            } else {
                $msg = '';
            }
        } elseif (is_string($target) and is_string($result)) {
            $msg = $this->str_diff_msg($result, $target);
        } else {
            $msg = 'The type combination of ' . gettype($target) . ' and ' . gettype($result) . ' are not expected.';
        }
        return $msg;
    }

    /**
     * explains which array parts of the target are missing
     * in the result in a useful human-readable format
     *
     * @param array $result the actual result that can contain more than the target
     * @param array $target the part that must at least be part of the result
     * @param string $start_maker to mark the start of the missing part
     * @param string $end_maker to mark the end of the missing part
     * @param bool $with_values true if a target entry whose key the result has with another value is reported as well;
     *                          false for diff_msg, which leaves the values to array_diff_msg, because that ignores the order
     * @return string an empty string if all target entries are part of the result
     */
    private function array_explain_missing(
        array  $result,
        array  $target,
        string $start_maker = self::STR_DIFF_ADD_START,
        string $end_maker = self::STR_DIFF_ADD_END,
        bool   $with_values = false): string
    {
        $msg = '';
        $more = 0;
        // in an array each value needs to be the same
        foreach ($target as $key => $value) {
            if (!array_key_exists($key, $result)) {
                if (strlen($msg) < self::STR_DIFF_MSG_LEN) {
                    $msg .= $this->str_sep($msg);
                    $msg .= $key . $start_maker;
                    if (is_array($value)) {
                        $msg .= json_encode($value);
                    } else {
                        $msg .= $value;
                    }
                    $msg .= $end_maker;
                } else {
                    $more++;
                }
            } elseif ($with_values and $result[$key] != $value) {
                if (is_array($result[$key]) and is_array($value)) {
                    $sub_msg = $this->array_explain_missing($result[$key], $value, $start_maker, $end_maker, true);
                } else {
                    $sub_msg = $this->str_diff_part_text($value) . ' is not ' . $this->str_diff_part_text($result[$key]);
                }
                if ($sub_msg != '') {
                    if (strlen($msg) < self::STR_DIFF_MSG_LEN) {
                        $msg .= $this->str_sep($msg);
                        $msg .= $key . ': ' . $sub_msg;
                    } else {
                        $more++;
                    }
                }
            }
        }
        if ($more > 0) {
            $msg .= ' ... and ' . $more . ' more';
        }
        return $msg;
    }

    /*
     * array
     */

    function key_num_sort(array $in_array): array
    {
        ksort($in_array);
        $num_array = [];
        $str_array = [];
        foreach ($in_array as $key => $item) {
            if (is_numeric($key)) {
                $num_array[$key] = $item;
            } else {
                $str_array[$key] = $item;
            }
        }
        return array_merge($num_array, $str_array);
    }

    function implode_recursive(string $sep, array $array): string
    {
        $ret = '';
        foreach ($array as $item) {
            if (is_array($item)) {
                $ret .= $this->implode_recursive($sep, $item) . $sep;
            } else {
                $ret .= $item . $sep;
            }
        }
        return substr($ret, 0, 0 - strlen($sep));
    }


    /*
     * env
     */


    function env_to_log(): string
    {
        $result = '';
        foreach (ENV_VARS as $var) {
            if (!in_array($var, ENV_SECRETS)) {
                if ($result != '') {
                    $result .= ', ';
                }
                $result .= $var . '=' . getenv($var);
            }
        }
        return $result;
    }


    /*
     * version
     */

    /**
     * returns true if the version to check is newer than this program version
     * used e.g. for import to allow importing of files of an older version without warning
     * a missing part counts as zero, so 0.0.3 is the same version as 0.0.3.0
     * and a release version can be compared with a version that has a build number
     * @param string $prg_version_to_check the version that should be compared with this version
     * @param string $this_version the version to compare with e.g. the release part of the code version
     * @return bool true if the version to check is newer than this version
     */
    function prg_version_is_newer(string $prg_version_to_check, string $this_version = def::PRG_VERSION): bool
    {
        $is_newer = false;
        $is_older = false;

        $this_parts = explode(".", $this_version);
        $to_check = explode(".", $prg_version_to_check);
        $part_count = max(count($this_parts), count($to_check));
        for ($i = 0; $i < $part_count and !$is_newer and !$is_older; $i++) {
            $this_part = (int)($this_parts[$i] ?? 0);
            $check_part = (int)($to_check[$i] ?? 0);
            if ($this_part < $check_part) {
                $is_newer = true;
            } elseif ($this_part > $check_part) {
                $is_older = true;
            }
        }

        return $is_newer;
    }


    /*
     * file
     */

    /**
     * get all file names of a folder and its subfolders as an array
     * @param string $dir the initial path of the root folder for the search
     * @return array with the folders and file names
     */
    function dir_to_array(string $dir): array
    {
        $result = [];
        $files = scandir($dir);
        foreach ($files as $file) {
            if (!in_array($file, array(".", ".."))) {
                if (is_dir($dir . DIRECTORY_SEPARATOR . $file)) {
                    $result[$file] = $this->dir_to_array($dir . DIRECTORY_SEPARATOR . $file);
                } else {
                    $result[] = $file;
                }
            }
        }
        return $result;
    }

    /**
     * flat the folder and file name array
     * @param array $files with the folders and file names
     * @param string $path the path of the files
     * @return array flat array with the path of the files
     */
    function array_to_path(array $files, string $path = ''): array
    {

        $result = [];
        foreach ($files as $key => $file) {
            if (is_array($file)) {
                $sub_path = $path . DIRECTORY_SEPARATOR . $key;
                $result = array_merge($result, $this->array_to_path($file, $sub_path));
            } else {
                $result[] = $path . DIRECTORY_SEPARATOR . $file;
            }
        }
        return $result;
    }

    /**
     * return all file paths found recursively under a directory
     * @param string $dir root directory to scan
     * @return array flat list of absolute file paths
     */
    function dir_files(string $dir): array
    {
        $result = [];
        $iter = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
        foreach ($iter as $file) {
            if ($file->isFile()) {
                $result[] = $file->getPathname();
            }
        }
        return $result;
    }

    /**
     * recursively delete a directory and everything inside it
     * caller-side guard: a missing directory is treated as already-removed (returns true)
     * @param string $dir absolute path of the directory to remove
     * @return bool true if the directory no longer exists when the function returns
     */
    function dir_remove(string $dir): bool
    {
        $result = true;
        if (is_link($dir)) {
            $result = unlink($dir);
        } elseif (is_dir($dir)) {
            $scanned = scandir($dir);
            if ($scanned === false) {
                $result = false;
            } else {
                $entries = array_diff($scanned, ['.', '..']);
                foreach ($entries as $entry) {
                    $path = $dir . DIRECTORY_SEPARATOR . $entry;
                    if (is_dir($path) and !is_link($path)) {
                        $this->dir_remove($path);
                    } else {
                        unlink($path);
                    }
                }
                $result = rmdir($dir);
            }
        }
        return $result;
    }

    /**
     * the name of the php script that has most likely caused a log message, taken from the first
     * line of the exception trace and used as the name and code id of the sys_log function
     *
     * the name must stay short: it is written to the sys_log_function name field, and a name that
     * does not fit makes the insert fail, which logs again and never ends (see log_msg); so if the
     * trace does not contain the project path - e.g. a deployment in another directory such as
     * /var/www/html - the file name of the first trace line is used instead of the whole trace
     *
     * @param string $trace the exception trace as created by Exception::getTraceAsString
     * @return string the script name e.g. 'src/main/php/shared/helper/Translator' or 'Translator'
     */
    static function php_function_from_exception(string $trace): string
    {
        $fnc = self::str_left_of(self::str_right_of($trace, def_shared::PROJECT_PATH), self::PHP_TRACE_FILE_END);
        if ($fnc == '') {
            $fnc = self::str_right_of_or_all(
                self::str_left_of($trace, self::PHP_TRACE_FILE_END), DIRECTORY_SEPARATOR);
        }
        if ($fnc == '') {
            $fnc = self::FUNCTION_UNKNOWN;
        }
        // a name that does not fit would make the insert of the log entry fail, and a log entry
        // that is not written is an error nobody ever sees
        return mb_substr($fnc, 0, sql_field_type::NAME_MAX_LEN);
    }

    /**
     * the functions that have called the current one, for the text of an internal error that the caller has caused,
     * because the trace of the log entry points only to the log function
     *
     * @param string $skip_class the class whose own calls are not named e.g. sql_db for its internal calls, or empty
     * @return string e.g. "word->load_by_name@expression.php:1155 < ..." with the file and line from which each
     *                function has been called, so that the caller is found without a debugger
     */
    static function caller_chain(string $skip_class = ''): string
    {
        $callers = [];
        foreach (debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS) as $frame) {
            $cls = $frame['class'] ?? '';
            $is_skipped = ($cls == self::class or ($skip_class != '' and $cls == $skip_class));
            if (!$is_skipped and count($callers) < self::CALLER_DEPTH) {
                $call_place = basename($frame['file'] ?? '') . ':' . ($frame['line'] ?? 0);
                $callers[] = self::class_to_name($cls) . '->' . $frame['function'] . '@' . $call_place;
            }
        }
        return implode(self::CALLER_SEPARATOR, $callers);
    }

    function php_code_use(array $lines): array
    {
        $result = [];
        foreach ($lines as $line) {
            if (str_starts_with($line, 'use')) {
                $class_with_path = trim($this->str_between($line, 'use', ';'));
                $class = $this->str_right_of_or_all($class_with_path, '\\');
                $path = $this->str_left_of_last($class_with_path, '\\' . $class);
                $class = $this->str_left_of_or_all($class, ' as ');
                $use = [];
                $use[] = $class;
                $use[] = $path;
                if ($class != '') {
                    $result[] = $use;
                }
            }
        }
        return $result;
    }

    /**
     * the resource file with the expected database rows of a class
     *
     * @param string $class the class whose rows are expected in the file e.g. component
     * @param string $file the file name within the folder of the class, e.g. the types of the class
     * @return string the path of the resource file e.g. unit/component/list.csv
     */
    function class_csv_file_path(string $class, string $file = test_files::FIXED_DB_CSV): string
    {
        $lib = new library();
        $name = $lib->class_to_name($class);
        $path = test_paths::UNIT_RES . $name . DIRECTORY_SEPARATOR;
        return $path . $file;
    }

    function csv_form_db_lst(array $db_lst, string $class): array
    {
        $lib = new library();
        $header = '';
        $header_lst = [];
        $csv = [];
        foreach ($db_lst as $db_row) {
            if ($header == '') {
                foreach ($db_row as $col_key => $db_col) {
                    if (!is_numeric($col_key)) {
                        if (!$lib->is_volatile_db_field($class, $col_key)) {
                            $header_lst[$col_key] = $col_key;
                        }
                    }
                }
                $header = implode(',', $header_lst);
                $csv[] = $header . "\n";
            }
            $line = $this->csv_line(array_intersect_key($db_row, $header_lst));
            // remove line feeds to make compare easier
            $line = str_replace("\n", ' ', $line);
            $csv[] = $line . "\n";
        }
        return $csv;
    }

    /**
     * clear all values of a named column in a CSV array (header + data lines)
     * e.g. to strip password hashes before comparing user CSVs in tests
     *
     * @param array $csv array of newline-terminated strings, first element is the header
     * @param string $col column name as it appears in the header
     * @param string $keep the only value that is not cleared e.g. the fixed ip of the local admin
     * @return array the CSV with the named column blanked in every data row
     */
    function csv_clear_col(array $csv, string $col, string $keep = ''): array
    {
        if (count($csv) < 2) {
            return $csv;
        }
        $header_cols = $this->csv_line_to_array($csv[0]);
        $idx = array_search($col, $header_cols);
        if ($idx === false) {
            return $csv;
        }
        $result = [$csv[0]];
        for ($i = 1; $i < count($csv); $i++) {
            $fields = $this->csv_line_to_array($csv[$i]);
            if (($fields[$idx] ?? '') !== $keep) {
                $fields[$idx] = '';
            }
            $result[] = $this->csv_line($fields) . "\n";
        }
        return $result;
    }

    /**
     * remove the rows of a csv list whose value of the given column is one of the given values
     * e.g. the guest users, which a call from localhost creates on demand with the next free id
     *
     * @param array $csv the csv lines starting with the header line
     * @param string $col the name of the column to check
     * @param array $values the values of the rows to remove
     * @return array the csv lines without the removed rows, unchanged if the column is unknown
     */
    function csv_remove_rows(array $csv, string $col, array $values): array
    {
        if (count($csv) < 2) {
            return $csv;
        }
        $header_cols = $this->csv_line_to_array($csv[0]);
        $idx = array_search($col, $header_cols);
        if ($idx === false) {
            return $csv;
        }
        $result = [$csv[0]];
        for ($i = 1; $i < count($csv); $i++) {
            $fields = $this->csv_line_to_array($csv[$i]);
            if (!in_array($fields[$idx] ?? '', $values, true)) {
                $result[] = $csv[$i];
            }
        }
        return $result;
    }

    /**
     * combine the values of one database row to a csv line
     *
     * @param array $fields the values of one row in the order of the csv header
     * @return string the csv line without the line feed
     */
    function csv_line(array $fields): string
    {
        $result = [];
        foreach ($fields as $fld) {
            $result[] = $this->csv_field($fld);
        }
        return implode(',', $result);
    }

    /**
     * encode one value for a csv line
     * a value that contains the delimiter or a quote is enclosed in double quotes
     * and a quote within the value is escaped by doubling it
     *
     * @param string|null $value the value e.g. as read from the database
     * @return string the value ready to be added to a csv line
     */
    function csv_field(?string $value): string
    {
        $result = (string)$value;
        if (str_contains($result, self::CSV_DELIMITER) or str_contains($result, self::CSV_ENCLOSURE)) {
            $quote = self::CSV_ENCLOSURE;
            $result = $quote . str_replace($quote, $quote . $quote, $result) . $quote;
        }
        return $result;
    }

    /**
     * the csv of a download e.g. of the value tables of a page or of the results of a formula
     *
     * @param array $rows per row the texts of the cells
     * @return string the csv text, where a text that a spreadsheet would run as a formula is marked as text
     */
    function csv_text(array $rows): string
    {
        $stream = fopen('php://memory', 'r+');
        foreach ($rows as $row) {
            fputcsv($stream, array_map(fn($txt) => $this->csv_safe_text($txt), $row),
                self::CSV_DELIMITER, self::CSV_ENCLOSURE, '');
        }
        rewind($stream);
        $result = stream_get_contents($stream);
        fclose($stream);
        return $result;
    }

    /**
     * @param string $txt the text of a cell e.g. a user given phrase name
     * @return string the text, with a leading apostrophe if it is no number and a spreadsheet would run it as a formula
     */
    private function csv_safe_text(string $txt): string
    {
        $is_formula = (!is_numeric($txt) and preg_match(self::CSV_FORMULA_START, $txt) === 1);
        return $is_formula ? "'" . $txt : $txt;
    }

    /**
     * split one csv line into the values
     * a value that contains the delimiter can be enclosed in single or double quotes
     * e.g. to import 'one, two and three' or "one, two and three" as one value
     * and a quote within an enclosed value is expected to be doubled
     *
     * @param string $line one line of a csv file with or without the line feed
     * @return array the values of the line without the enclosing quotes
     */
    function csv_line_to_array(string $line): array
    {
        $fields = [];
        $field = '';
        // the quote that has opened the value or empty if the value is not enclosed
        $quote = '';
        $line = rtrim($line, "\r\n");
        $pos = 0;
        while ($pos < strlen($line)) {
            $char = $line[$pos];
            if ($quote != '') {
                if ($char != $quote) {
                    $field .= $char;
                } elseif (($line[$pos + 1] ?? '') == $quote) {
                    // a doubled quote is part of the value
                    $field .= $quote;
                    $pos++;
                } else {
                    $quote = '';
                }
            } elseif ($char == self::CSV_DELIMITER) {
                $fields[] = $field;
                $field = '';
            } elseif (in_array($char, self::CSV_ENCLOSURES) and trim($field) == '') {
                // a quote encloses the value only if it is the first char of the value
                $quote = $char;
                $field = '';
            } else {
                $field .= $char;
            }
            $pos++;
        }
        $fields[] = $field;
        return $fields;
    }

    function is_volatile_db_field(string $class, string $fld): bool
    {
        $result = false;
        foreach (def::VOLATILE_DB_FIELDS as $tbl_fld) {
            if ($class == $tbl_fld[0]) {
                if ($fld == $tbl_fld[1]) {
                    $result = true;
                }
            }
        }
        return $result;
    }

    /**
     * get a list of functions used in a class with the corresponding class section
     * @param array $lines
     * @return array
     */
    function php_code_function(array $lines): array
    {
        $result = [];
        $in_comment_part = false;
        $in_doc_part = false;
        $section_name = '';
        $section_found = false;
        $description = '';
        $description_found = false;
        foreach ($lines as $line) {
            if (str_starts_with(trim($line), '/*')) {
                if (str_starts_with(trim($line), '/**')) {
                    $in_doc_part = true;
                    $description_found = false;
                } else {
                    $in_comment_part = true;
                    $section_found = false;
                }
            }
            if (str_starts_with(trim($line), '*/')) {
                if ($in_comment_part) {
                    $in_comment_part = false;
                } elseif ($in_doc_part) {
                    $in_doc_part = false;
                }
            }
            if ($in_comment_part) {
                if (str_starts_with(trim($line), '*')) {
                    if (!$section_found) {
                        $section_name = trim($this->str_right_of($line, '* '));
                        $section_found = true;
                    }
                }
            }
            if ($in_doc_part) {
                if (str_starts_with(trim($line), '*')) {
                    if (!$description_found) {
                        $description = trim($this->str_right_of($line, '* '));
                        $description_found = true;
                    }
                }
            }
            if (str_starts_with(trim($line), 'function ')) {
                $function_name = trim($this->str_between($line, 'function ', '('));
                if ($function_name != '') {
                    $fnc = [];
                    $fnc['name'] = $function_name;
                    $fnc['section'] = $section_name;
                    $fnc['description'] = $description;
                    $result[$function_name] = $fnc;
                }
            }
        }
        return $result;
    }

    function php_code_use_sorted(array $lines): array
    {
        $result = [];
        foreach ($lines as $line) {
            if (str_starts_with($line, 'use')) {
                $result[] = $line;
            }
        }
        asort($result);
        return $result;
    }

    function php_code_use_converted(array $lines): array
    {
        $result = [];
        foreach ($lines as $line) {
            if (str_starts_with($line, 'use')) {
                $class_with_path = trim($this->str_between($line, 'use', ';'));
                $class = $this->str_right_of_or_all($class_with_path, '\\');
                $path = $this->str_left_of_last($class_with_path, '\\' . $class);
                $class = $this->str_left_of_or_all($class, ' as ');
                $path_conv = $this->php_path_convert($path);
                $result[] = 'include_once ' . $path_conv . " . '" . $class . ".php';";
            }
        }
        asort($result);
        return $result;
    }

    private function php_code_get_section(string $class, array $lines): ?string
    {
        $result = null;
        $use_lines = $this->php_code_use_sorted($lines);
        foreach ($use_lines as $line) {
            if ($result === null) {
                $class_with_path = trim($this->str_between($line, 'use', ';'));
                $line_class = $this->str_right_of_or_all($class_with_path, '\\');
                if ($line_class == $class) {
                    $path = $this->str_left_of_last($class_with_path, '\\' . $class);
                    $result = $this->php_code_path_to_section($path);
                }
            }
        }
        return $result;
    }

    function php_code_include(array $lines): array
    {
        $result = [];
        foreach ($lines as $line) {
            if (str_starts_with($line, 'include_once') or str_starts_with($line, '//include_once')) {
                $class_with_path = trim($this->str_between($line, 'include_once', ';'));
                $class = $this->str_left_of_or_all($class_with_path, '.php');
                $path = trim($this->str_left_of_or_all($class, '.'));
                $class = $this->str_right_of_or_all($class, " . '");
                $include = [];
                $include[] = $class;
                $include[] = $path;
                if ($class != '') {
                    $result[] = $include;
                }
            }
        }
        return $result;
    }

    /**
     * extract the elements from a class that all zukunft.com classes should have
     * this includes the name, parent, path and description
     *
     * @param array $lines
     * @param string $section
     * @param string $file_path
     * @return array with the class_name, parent_name (both names have additional "Shared" or "Ui"),
     *               path from the header and the description
     */
    function php_code_parent(array $lines, string $section, string $file_path): array
    {
        $result = [];
        $header_line = '';
        $path = '';
        $description = '';
        $var_name = '';
        foreach ($lines as $line) {
            if ($header_line == '') {
                if (str_contains($line, '.php - ')) {
                    $header_line = $this->str_left_of_or_all($line, "\n");
                    $path = trim($this->str_left_of($header_line, '.php - '));
                    $description = $this->str_right_of($header_line, '.php - ');
                }
            }
            // pick up the suggested var name from the first comment block e.g. '$wrd'
            if ($var_name == '' and str_contains($line, 'is the suggested var name')) {
                $var_name = trim($this->str_left_of($line, 'is the suggested var name'));
            }
            if (str_starts_with($line, 'class')) {
                $class = trim($this->str_between($line, 'class', 'extends'));
                $line = $this->str_left_of_or_all($line, "\n");
                if ($class == '') {
                    $class = trim($this->str_right_of($line, 'class'));
                    $parent = '';
                } else {
                    $parent = trim($this->str_right_of($line, 'extends'));
                    $parent_section = $this->php_code_get_section($parent, $lines);
                    if ($parent_section !== null) {
                        $parent = $parent . $parent_section;
                    } else {
                        if ($section != '') {
                            $parent = $parent . $section;
                        }
                    }
                }
                if ($section != '') {
                    $class = $class . $section;
                }
                // check
                if (!str_contains($file_path, $path)) {
                    // TODO Prio 3 remove exception
                    $file_path = str_replace('cfg', 'model', $file_path);
                    if (!str_contains($file_path, $path)) {
                        log_err('class header path ' . $path . ' does not match ' . $file_path);
                    }
                }
                if ($class != '') {
                    // prefix the description with the suggested var name if the class declares one
                    $class_desc = $description;
                    if ($var_name != '') {
                        $class_desc = $var_name . ' - ' . $description;
                    }
                    $result[$class] = [$parent, $path, $class_desc];
                }
            }
        }
        return $result;
    }

    function php_class_from_code(array $lines): string
    {
        $class = '';
        foreach ($lines as $line) {
            if (str_starts_with($line, 'class')) {
                $class = trim($this->str_between($line, 'class', 'extends'));
                $line = $this->str_left_of_or_all($line, "\n");
                if ($class == '') {
                    $class = trim($this->str_right_of($line, 'class'));
                }
            }
        }
        return $class;
    }

    function php_namespace_from_code(array $lines): string
    {
        $class = '';
        foreach ($lines as $line) {
            if (str_starts_with($line, 'namespace')) {
                $class = trim($this->str_between($line, 'namespace', ';'));
            }
        }
        return $class;
    }

    private function php_code_path_to_section(string $path): string
    {
        $section = '';
        $shared_path = $this->str_right_of(paths::SHARED, paths::SRC);
        $web_path = $this->str_right_of(paths::WEB, paths::SRC);
        $path = str_replace('\\', '/', $path);
        if (str_contains($path, $shared_path)) {
            $section = paths::SHARED_SECTION;
        } elseif (str_contains($path, $web_path)) {
            $section = paths::WEB_SECTION;
        }
        return $section;
    }


    /*
     * php code
     */

    /**
     * returns the const name for the include path
     * for standard PHP libraries 'PHP' is returned
     * @param string $use_path the namespace prefix of the class
     * @return string the const name
     */
    function php_path_convert(string $use_path): string
    {
        return match ($use_path) {
            'Zukunft\ZukunftCom\main\php\api\result' => 'paths::API_RESULT',
            'Zukunft\ZukunftCom\main\php\api\word' => 'paths::API_WORD',
            'Zukunft\ZukunftCom\main\php\api\phrase' => 'API_PHRASE_PATH',
            'Zukunft\ZukunftCom\main\php\api\value' => 'API_VALUE_PATH',
            'Zukunft\ZukunftCom\main\php\api\ref' => 'API_REF_PATH',
            'Zukunft\ZukunftCom\main\php\api\user' => 'API_USER_PATH',
            'Zukunft\ZukunftCom\main\php\api\sandbox' => 'API_SANDBOX_PATH',
            'Zukunft\ZukunftCom\main\php\api\formula' => 'API_FORMULA_PATH',
            'Zukunft\ZukunftCom\main\php\api\component' => 'API_COMPONENT_PATH',
            'Zukunft\ZukunftCom\main\php\api\verb' => 'API_VERB_PATH',
            'Zukunft\ZukunftCom\main\php\api\view' => 'API_VIEW_PATH',
            'Zukunft\ZukunftCom\main\php\api\log' => 'API_LOG_PATH',
            'Zukunft\ZukunftCom\main\php\controller', 'Zukunft\ZukunftCom\main\php\api' => 'paths::API_OBJECT',
            'Zukunft\ZukunftCom\main\php\controller\system', 'Zukunft\ZukunftCom\main\php\api\system' => 'API_SYSTEM_PATH',
            'Zukunft\ZukunftCom\main\php\cfg' => 'paths::MODEL',
            'Zukunft\ZukunftCom\main\php\cfg\db' => 'paths::DB',
            'Zukunft\ZukunftCom\main\php\cfg\log' => 'paths::MODEL_LOG',
            'Zukunft\ZukunftCom\main\php\cfg\const' => 'paths::MODEL_CONST',
            'Zukunft\ZukunftCom\main\php\cfg\component' => 'paths::MODEL_COMPONENT',
            'Zukunft\ZukunftCom\main\php\cfg\component\sheet' => 'MODEL_SHEET_PATH',
            'Zukunft\ZukunftCom\main\php\cfg\system' => 'paths::MODEL_SYSTEM',
            'Zukunft\ZukunftCom\main\php\cfg\formula' => 'paths::MODEL_FORMULA',
            'Zukunft\ZukunftCom\main\php\cfg\element' => 'paths::MODEL_ELEMENT',
            'Zukunft\ZukunftCom\main\php\cfg\log_text' => 'paths::MODEL_LOG_TEXT',
            'Zukunft\ZukunftCom\main\php\cfg\result' => 'paths::MODEL_RESULT',
            'Zukunft\ZukunftCom\main\php\cfg\phrase' => 'paths::MODEL_PHRASE',
            'Zukunft\ZukunftCom\main\php\cfg\sandbox' => 'paths::MODEL_SANDBOX',
            'Zukunft\ZukunftCom\main\php\cfg\helper' => 'paths::MODEL_HELPER',
            'Zukunft\ZukunftCom\main\php\cfg\group' => 'paths::MODEL_GROUP',
            'Zukunft\ZukunftCom\main\php\cfg\user' => 'paths::MODEL_USER',
            'Zukunft\ZukunftCom\main\php\cfg\word' => 'paths::MODEL_WORD',
            'Zukunft\ZukunftCom\main\php\cfg\ref' => 'paths::MODEL_REF',
            'Zukunft\ZukunftCom\main\php\cfg\view' => 'paths::MODEL_VIEW',
            'Zukunft\ZukunftCom\main\php\cfg\value' => 'paths::MODEL_VALUE',
            'Zukunft\ZukunftCom\main\php\cfg\import' => 'paths::MODEL_IMPORT',
            'Zukunft\ZukunftCom\main\php\cfg\language' => 'paths::MODEL_LANGUAGE',
            'Zukunft\ZukunftCom\main\php\cfg\verb' => 'paths::MODEL_VERB',
            'Zukunft\ZukunftCom\main\php\cfg\export' => 'paths::EXPORT',
            'Zukunft\ZukunftCom\main\php\web' => 'html_paths::WEB',
            'Zukunft\ZukunftCom\main\php\web\html' => 'html_paths::HTML',
            'Zukunft\ZukunftCom\main\php\web\log' => 'html_paths::LOG',
            'Zukunft\ZukunftCom\main\php\web\log_text' => 'html_paths::LOG_TEXT',
            'Zukunft\ZukunftCom\main\php\web\const' => 'html_paths::CONST',
            'Zukunft\ZukunftCom\main\php\web\user' => 'html_paths::USER',
            'Zukunft\ZukunftCom\main\php\web\element' => 'html_paths::ELEMENT',
            'Zukunft\ZukunftCom\main\php\web\formula' => 'html_paths::FORMULA',
            'Zukunft\ZukunftCom\main\php\web\result' => 'html_paths::RESULT',
            'Zukunft\ZukunftCom\main\php\web\word' => 'html_paths::WORD',
            'Zukunft\ZukunftCom\main\php\web\figure' => 'html_paths::FIGURE',
            'Zukunft\ZukunftCom\main\php\web\group' => 'html_paths::GROUP',
            'Zukunft\ZukunftCom\main\php\web\phrase' => 'html_paths::PHRASE',
            'Zukunft\ZukunftCom\main\php\web\verb' => 'html_paths::VERB',
            'Zukunft\ZukunftCom\main\php\web\value' => 'html_paths::VALUE',
            'Zukunft\ZukunftCom\main\php\web\ref' => 'html_paths::REF',
            'Zukunft\ZukunftCom\main\php\web\system' => 'html_paths::SYSTEM',
            'Zukunft\ZukunftCom\main\php\web\types' => 'html_paths::TYPES',
            'Zukunft\ZukunftCom\main\php\web\helper' => 'html_paths::HELPER',
            'Zukunft\ZukunftCom\main\php\web\sandbox' => 'html_paths::SANDBOX',
            'Zukunft\ZukunftCom\main\php\web\view' => 'html_paths::VIEW',
            'Zukunft\ZukunftCom\main\php\web\component' => 'html_paths::COMPONENT',
            'Zukunft\ZukunftCom\main\php\web\component\execute' => 'html_paths::EXECUTE',
            'Zukunft\ZukunftCom\main\php\web\component\sheet' => 'html_paths::SHEET',
            'Zukunft\ZukunftCom\main\php\service' => 'paths::SERVICE',
            'Zukunft\ZukunftCom\main\php\service\math' => 'paths::SERVICE_MATH',
            'Zukunft\ZukunftCom\main\php\service\export' => 'paths::SERVICE_EXPORT',
            'Zukunft\ZukunftCom\main\php\shared' => 'paths::SHARED',
            'Zukunft\ZukunftCom\main\php\shared\calc' => 'paths::SHARED_CALC',
            'Zukunft\ZukunftCom\main\php\shared\const' => 'paths::SHARED_CONST',
            'Zukunft\ZukunftCom\main\php\shared\const\fields' => 'paths::SHARED_CONST_FIELDS',
            'Zukunft\ZukunftCom\main\php\shared\enum' => 'paths::SHARED_ENUM',
            'Zukunft\ZukunftCom\main\php\shared\helper' => 'paths::SHARED_HELPER',
            'Zukunft\ZukunftCom\main\php\shared\types' => 'paths::SHARED_TYPES',
            'Zukunft\ZukunftCom\test\php\unit_write' => 'test_paths::UNIT_WRITE',
            'Zukunft\ZukunftCom\test\php\unit' => 'test_paths::UNIT',
            'Zukunft\ZukunftCom\test\php\utils' => 'test_paths::UTILS',
            'Zukunft\ZukunftCom\test\php\const' => 'test_paths::CONST',
            default => 'missing path for ' . $use_path,
        };
    }

    /**
     * returns the main test category for a function
     * e.g.
     *
     * @param string $fnc_name the name of the function
     * @return string name of the expected test category
     */
    function php_function_to_test_category(string $fnc_name): string
    {
        $tst_cat = match ($fnc_name) {
            '__construct'
            => 'none',
            'name_field', 'all_sandbox_fields'
            => 'sql_creator',
            'to_num', 'export_json'
            => 'db_read',
            'import_mapper', 'api_json_array', 'fill'
            => 'horizontal_tests',
            'row_mapper_sandbox'
            => 'horizontal_read_tests',
            'api_mapper'
            => 'horizontal_ui_tests',
            'calc', 'import_obj',
            => 'db_write',
            default => 'unit'
        };
        if ($tst_cat == '') {
            if (str_starts_with($fnc_name, 'set')
                or str_starts_with($fnc_name, 'get_')) {
                $tst_cat = 'dismiss or unit';
            } elseif (str_starts_with($fnc_name, 'load_sql_')) {
                $tst_cat = 'unit';
            } elseif (str_starts_with($fnc_name, 'load_')
                or str_starts_with($fnc_name, 'reload_')) {
                $tst_cat = 'db_read';
            } elseif (str_starts_with($fnc_name, 'save')
                or str_starts_with($fnc_name, 'assign_')) {
                $tst_cat = 'db_write';
            }
        }
        return $tst_cat;
    }

    /**
     * get the expected class section name for a function
     * @param string $fnc_name the name of the function
     * @return string name of the expected class section
     */
    function php_expected_function_section(string $fnc_name): string
    {
        // assign the function to class sections
        $result = match ($fnc_name) {
            '__construct', 'reset', 'row_mapper_sandbox', 'row_mapper_verb',
            'api_mapper', 'import_mapper'
            => 'construct and map',
            'load_standard'
            => 'load',
            'type_code_id', 'type_name', 'type_name_or_null', 'type_id_by_code_id', 'predicate_name'
            => 'preloaded',
            'value_list', 'link_types'
            => 'related',
            'name_field', 'from_field', 'to_field', 'type_field', 'type_name_field', 'all_sandbox_fields', 'all_fields'
            => 'sql fields',
            'api_json_array', 'set_by_api_json'
            => 'api',
            'import_obj', 'export_json' => 'im- and export',
            'fill', 'move_up', 'move_down', 'move', 'add_by_name'
            => 'modify',
            'diff_msg', 'needs_db_update', 'next_nbr', 'view_ids', 'cmp_ids', 'names'
            => 'info',
            'phrase', 'phrase_list', 'term'
            => 'cast',
            'parents', 'add_child', 'children', 'is_phrases', 'is_part', 'is_mainly', 'are',
            'verb_list_up', 'verb_list_down', 'phrase_list_up', 'phrase_list_down',
            'parts', 'direct_parts', 'are_and_contains', 'next', 'prior'
            => 'foaf',
            'link', 'unlink', 'assign_phrase', 'assign_phrases'
            => 'link',
            'calc_usage', 'calc_view_id', 'view_sql'
            => 'ui support',
            'phrase_page_url'
            => 'base',
            'has_cfg', 'not_used', 'not_used_sql', 'can_change', 'not_changed', 'not_changed_sql'
            => 'sandbox',
            'can_be_ready', 'db_ready', 'check_order', 'is_valid'
            => 'check',
            'calc_predefined'
            => 'predefined',
            'get_similar', 'add_insert'
            => 'save',
            'get_ready', 'reserved_names', 'fixed_names'
            => 'save helper',
            'sql_insert', 'sql_insert_key_field'
            => 'sql write',
            'db_fields_all', 'db_fields_changed'
            => 'sql write fields',
            'dsp_id', 'assigned_msk_ids', 'name', 'name_dsp'
            => 'debug',
            'db_check', 'db_move_time_phrase_to_group'
            => 'upgrade',
            default => '',
        };

        // assign default section based on the beginning of the function name
        if ($result == '') {
            if (str_starts_with($fnc_name, 'set')
                or str_starts_with($fnc_name, 'get_')) {
                $result = 'set and get';
            } elseif (str_starts_with($fnc_name, 'load_sql')) {
                $result = 'load sql';
            } elseif (str_starts_with($fnc_name, 'load_')) {
                $result = 'load';
            } elseif (str_starts_with($fnc_name, 'reload_')) {
                $result = 'related';
            } elseif (str_starts_with($fnc_name, 'is_')) {
                $result = 'info';
            } elseif (str_starts_with($fnc_name, 'log_')) {
                $result = 'log';
            } elseif (str_starts_with($fnc_name, 'message_')) {
                $result = 'message';
            } elseif (str_starts_with($fnc_name, 'link')
                or str_starts_with($fnc_name, 'unlink')) {
                $result = 'link';
            } elseif (str_starts_with($fnc_name, 'save')) {
                $result = 'save';
            } elseif (str_starts_with($fnc_name, 'del')) {
                $result = 'del';
            } elseif (str_starts_with($fnc_name, 'db_upgrade_')) {
                $result = 'upgrade';
            }
        }
        return $result;
    }


    /*
     * display
     * to format objects as a string
     */

    /**
     * @param array|string|int|null $var_to_format
     * @return string best guess formatting of an array, string or int value for debug lines
     */
    function dsp_var(array|string|int|null $var_to_format): string
    {
        $result = '';
        $lib = new library();
        if ($var_to_format != null) {
            if (is_array($var_to_format)) {
                $result = $lib->dsp_array($var_to_format);
            } else {
                $result = $var_to_format;
            }
        }
        return $result;
    }

    /**
     * create a human-readable string from an array
     * @param array|null $in_array the array that should be formatted
     * @return string the value comma separated or "null" if the array is empty
     */
    /**
     * format an array as a human-readable comma-separated string for logging and debug output
     *
     * @param array|null $in_array the array to display; null is shown as the literal 'null'
     * @param bool $with_keys when true each entry is formatted as key=value; defaults to false (values only)
     * @return string comma-separated entries, truncated to DSP_HEAD + last when count >= DSP_MAX (or $debug) unless debug > DSP_ALL_DEBUG
     */
    static function dsp_array(?array $in_array, bool $with_keys = false): string
    {
        // distinguish an absent array from an empty one
        if ($in_array === null) {
            return 'null';
        }

        // build a flat list of formatted entries, recursing into nested arrays
        $pairs = [];
        foreach ($in_array as $key => $val) {
            $fmt = is_array($val) ? '[' . self::dsp_array($val, $with_keys) . ']' : (string)$val;
            $pairs[] = $with_keys ? $key . '=' . $fmt : $fmt;
        }

        if (count($pairs) === 0) {
            return '';
        }

        // show everything when debug is high or the array is small
        global $debug;
        $dsp_max = max($debug, self::DSP_MAX);
        if ($debug > self::DSP_ALL_DEBUG or count($pairs) < $dsp_max) {
            return implode(self::SEPARATOR, $pairs);
        }

        // truncate: first DSP_HEAD entries, ellipsis, then the last entry
        $head = implode(self::SEPARATOR, array_slice($pairs, 0, self::DSP_HEAD));
        return $head . ',...,' . end($pairs);
    }

    static function dsp_array_keys(?array $in_array): string
    {
        global $debug;

        $lib = new library();
        $result = 'null';
        if ($in_array != null) {
            $keys = array_keys($in_array);
            if ($debug > 10 or count($keys) < 7) {
                if (count($keys) > 0) {
                    $result = implode(self::SEPARATOR, $keys);
                }
            } else {
                $left = array_slice($keys, 0, 3);
                $result = implode(self::SEPARATOR, $lib->array_flat($left));
                $result .= ',...,' . end($keys);
            }
        }
        return $result;
    }

    /**
     * if useful add a comma as a separator to make a contacted text  easier to read for humans
     * @param string $msg the text as use until now
     * @return string the text with a comma if this helps to make the text easier to read
     */
    private
    function str_sep(string $msg): string
    {
        if ($msg != '') {
            return self::SEPARATOR . ' ';
        } else {
            return '';
        }

    }


    /*
     * json utils
     */

    /**
     * remove all empty field from a json
     */
    function json_clean(array $in_json): array
    {
        foreach ($in_json as &$value) {
            if (is_array($value)) {
                $value = $this->json_clean($value);
            }
        }

        return array_filter($in_json);

    }

    /**
     * format a json for compare by developers
     * @param array $data the json as array
     * @return string the formatted json
     */
    function json_for_dev(array $data): string
    {
        return json_encode($data, JSON_PRETTY_PRINT);
    }

    /**
     * format a json how "normal" humans (not developers) would like to read (if they ever want)
     * @param array $data the json as array
     * @return string the formatted json
     */
    static function json_for_humans(array $data): string
    {
        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * format a json so that it is easy to read and review
     * e.g. as in the import test resource files of src/test/resources/import/
     * unlike the standard php pretty print, which puts every single field on its own line,
     * an object or array that fits into JSON_MAX_LINE_LEN chars is kept on one line, so that
     * e.g. one word or one triple of an import file is one line and a reviewer sees one
     * object per line instead of scrolling through one field per line
     * a text that is not a json is returned unchanged, like sql_format does
     *
     * @param string $json_string a json text e.g. created by json_encode with JSON_PRETTY_PRINT
     * @return string the compact formatted json or the unchanged input if it is not a json
     */
    function json_compact_format(string $json_string): string
    {
        // decode to objects and not to arrays, because an empty php array cannot tell
        // an empty json object '{}' from an empty json list '[]'
        $data = json_decode($json_string);
        // only a json can be formatted, so e.g. an error text is returned unchanged
        if ($data === null and trim($json_string) != 'null') {
            $result = $json_string;
        } else {
            $result = $this->json_compact_part($data, 0);
        }
        return $result;
    }

    /**
     * create the compact json format of one value and all its child values
     * the recursive part of json_compact_format
     *
     * @param mixed $data the php value of a json part e.g. an array, a string or a number
     * @param int $level the nesting level of the given part used for the indent
     * @return string the compact formatted json of the given part without the leading indent
     */
    private function json_compact_part(mixed $data, int $level): string
    {
        $fields = $this->json_compact_fields($data);
        // a scalar and an empty object or list never need more than one line
        if ($fields == []) {
            $result = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } else {
            $is_list = is_array($data);
            $one_line = $this->json_compact_one_line($data);
            // keep the part on one line if it fits including the indent of the level
            if (strlen($one_line) + $level * self::JSON_INDENT <= self::JSON_MAX_LINE_LEN) {
                $result = $one_line;
            } else {
                $indent = str_repeat(' ', ($level + 1) * self::JSON_INDENT);
                $rows = [];
                foreach ($fields as $key => $val) {
                    $row = $indent;
                    if (!$is_list) {
                        $row .= $this->json_compact_key($key) . ': ';
                    }
                    $rows[] = $row . $this->json_compact_part($val, $level + 1);
                }
                $open = $is_list ? '[' : '{';
                $close = str_repeat(' ', $level * self::JSON_INDENT) . ($is_list ? ']' : '}');
                $result = $open . "\n" . implode(",\n", $rows) . "\n" . $close;
            }
        }
        return $result;
    }

    /**
     * create the one line json of an object or list with a space after each separator
     * so that it is easier to read than the json_encode default
     *
     * @param mixed $data the php value of a json object, list or scalar
     * @return string the one line json of the given part including all child parts
     */
    private function json_compact_one_line(mixed $data): string
    {
        $fields = $this->json_compact_fields($data);
        if ($fields == []) {
            $result = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } else {
            $is_list = is_array($data);
            $parts = [];
            foreach ($fields as $key => $val) {
                $part = '';
                if (!$is_list) {
                    $part = $this->json_compact_key($key) . ': ';
                }
                $parts[] = $part . $this->json_compact_one_line($val);
            }
            $open = $is_list ? '[' : '{';
            $close = $is_list ? ']' : '}';
            $result = $open . implode(', ', $parts) . $close;
        }
        return $result;
    }

    /**
     * @param mixed $data the php value of a json part
     * @return array the child fields of a json object or list and an empty array for a scalar,
     *               an empty object or an empty list, which all need no child line
     */
    private function json_compact_fields(mixed $data): array
    {
        $result = [];
        if (is_array($data)) {
            $result = $data;
        } elseif ($data instanceof stdClass) {
            $result = get_object_vars($data);
        }
        return $result;
    }

    /**
     * @param int|string $key the key of a json object field, which php casts to an int if numeric
     * @return string the json field name of the key
     */
    private function json_compact_key(int|string $key): string
    {
        return json_encode((string)$key, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private
    static function sort_array_by_class($a, $b): int
    {
        return strcmp($a[json_fields::OBJECT_CLASS], $b[json_fields::OBJECT_CLASS]);
    }

    private
    static function sort_array_by_id($a, $b): int
    {
        return $a[json_fields::ID] - $b[json_fields::ID];
    }

    private
    static function sort_by_class_and_id(?array $a): ?array
    {
        if ($a != null) {
            if (count($a) > 0) {
                if (array_key_exists(0, $a)) {
                    if (is_array($a[0])) {
                        if (array_key_exists(json_fields::OBJECT_CLASS, $a[0])) {
                            usort($a, array('Zukunft\ZukunftCom\main\php\shared\library', 'sort_array_by_class'));
                        }
                        if (array_key_exists(json_fields::ID, $a[0])) {
                            usort($a, array('Zukunft\ZukunftCom\main\php\shared\library', 'sort_array_by_id'));
                        }
                    }
                }
            }
        }
        return $a;
    }

    function is_value(string $class): bool
    {
        if ($class == value::class
            or $class == value_text::class
            or $class == value_time::class
            or $class == value_geo::class) {
            return true;
        } else {
            return false;
        }

    }

    /**
     * check if the import JSON array matches the export JSON array
     * @param array|null $json_in a JSON array that is can contain empty field
     * @param array|null $json_ex a JSON that can have other empty field than $json_in and in a different order
     * @return bool true if the JSON have the same meaning
     */
    function json_is_similar(?array $json_in, ?array $json_ex): bool
    {
        // sort multidimensional arrays by class and id if useful
        $json_in = $this->sort_by_class_and_id($json_in);
        $json_ex = $this->sort_by_class_and_id($json_ex);

        // this is for compare, so a null value is considered to be the same as an empty array
        if ($json_in == null) {
            $json_in = [];
        }
        if ($json_ex == null) {
            $json_ex = [];
        }
        // remove empty JSON fields
        $json_in_clean = json_encode($this->json_clean($json_in));
        $json_ex_clean = json_encode($this->json_clean($json_ex));
        // compare the JSON object not the array to ignore the order
        return json_decode($json_in_clean) == json_decode($json_ex_clean);

    }

    /**
     * get the diff of a multidimensional array where the sub item can ba matched by a key
     *
     * @param array $haystack the bigger array that is expected to contain all items from the needle
     * @param array $needle the smaller array that is expected to be part of the haystack array
     * @param string $key_name the key name to find the matching item in the haystack
     * @return array an empty array if all item and sub items from the needle are in the haystack
     *               or else the items of the needle that differ by their key in the needle
     *               e.g. ["body" => [1 => ["id" => 1, "text" => "setup"]]] for a list entry with the id 1
     *               that the haystack does not have
     */
    function array_recursive_diff(array $haystack, array $needle, string $key_name = sql_db::FLD_ID): array
    {
        $result = array();

        // an entry of a list is matched by its id, because the order of a list may differ,
        // and each entry by its own id, so that one entry found does not hide another one that is missing
        $by_id = ($key_name != '' and array_is_list($needle));
        foreach ($needle as $key => $value) {
            $haystack_key = $key;
            if ($by_id and is_array($value) and array_key_exists($key_name, $value)
                and (is_int($value[$key_name]) or is_string($value[$key_name]))) {
                $haystack_key = $this->array_key_by_id($haystack, $value[$key_name], $key_name);
            }
            if ($haystack_key === null or !array_key_exists($haystack_key, $haystack)) {
                $result[$key] = $value;
            } elseif (is_array($value)) {
                if (is_array($haystack[$haystack_key])) {
                    $inner_diff = $this->array_recursive_diff($haystack[$haystack_key], $value, $key_name);
                    if (count($inner_diff) > 0) {
                        $result[$key] = $inner_diff;
                    }
                } else {
                    $result[$key] = $value;
                }
            } elseif ($value != $haystack[$haystack_key]) {
                $result[$key] = $value;
            }
        }
        return $result;
    }

    /**
     * the key of the entry of a list that has the given id
     *
     * @param array $lst the list to search e.g. the entries of an api answer
     * @param int|string $id the id of the entry e.g. 1
     * @param string $key_name the name of the id field e.g. "id"
     * @return int|string|null the key of the last entry with the id or null if no entry has the id
     */
    private function array_key_by_id(array $lst, int|string $id, string $key_name): int|string|null
    {
        $result = null;
        foreach ($lst as $lst_key => $entry) {
            if (is_array($entry) and array_key_exists($key_name, $entry) and $entry[$key_name] == $id) {
                $result = $lst_key;
            }
        }
        return $result;
    }

    /**
     * check if the import JSON array matches the export JSON array
     * @param array|null $json_needle a JSON array that is can contain empty field
     * @param array|null $json_haystack a JSON that can have additional fields than $json_needle and in a different order
     * @return bool true if the JSON have the same meaning
     */
    function json_contains(?array $json_needle, ?array $json_haystack): bool
    {
        return count($this->json_missing($json_needle, $json_haystack)) == 0;
    }

    /**
     * the parts of a JSON array that another JSON array does not have e.g. to explain a failed json_contains
     * @param array|null $json_needle a JSON array that is can contain empty field
     * @param array|null $json_haystack a JSON that can have additional fields than $json_needle and in a different order
     * @return array the fields of $json_needle that are missing or different in $json_haystack
     *               e.g. the entry of a list with the id 1 that is not in the list of $json_haystack
     */
    function json_missing(?array $json_needle, ?array $json_haystack): array
    {
        // this is for compare, so a null value is considered to be the same as an empty array
        if ($json_needle == null) {
            $json_needle = [];
        }
        if ($json_haystack == null) {
            $json_haystack = [];
        }
        // remove empty JSON fields
        $json_needle_clean = $this->json_clean($json_needle);
        $json_haystack_clean = $this->json_clean($json_haystack);
        // compare the JSON object not the array to ignore the order
        return $this->array_recursive_diff($json_haystack_clean, $json_needle_clean);
    }

    /**
     * add a json at a defined node to a given json
     * @param array $target_json the json array that should be extended
     * @param array $json_to_merge the json that should be added to the target
     * @param string $node_name the name of the node where the json should be added
     * @return array the json array that contains both json
     */
    function json_merge(array $target_json, array $json_to_merge, string $node_name): array
    {
        $result = $target_json;
        $result[$node_name] = $json_to_merge;
        return $result;
    }

    /**
     * same as json_merge, but for json strings
     * @param string $target_json the json text that should be extended
     * @param string $json_to_merge the json that should be added to the target
     * @param string $node_name the name of the node where the json should be added
     * @return string the json text that contains both json
     */
    function json_merge_str(string $target_json, string $json_to_merge, string $node_name): string
    {
        $target = json_decode($target_json, true);
        $to_merge = json_decode($json_to_merge, true);
        $result = '';
        if (is_array($target) and is_array($to_merge)) {
            $result = (string)json_encode($this->json_merge($target, $to_merge, $node_name));
        }
        return $result;
    }


    /*
     * testing support
     */

    /**
     * highlight the first differences between two string
     * @param string|null $from the text to compare
     * @param string|null $to the expected text
     * @return string the first char that differs or an empty string
     */
    function str_diff(?string $from, ?string $to): string
    {
        $str_type = $this->str_type($to);
        $from_array = $this->str_split_for_humans($from, $str_type, false);
        $from_sep = $this->str_split_for_humans($from, $str_type);
        $to_array = $this->str_split_for_humans($to, $str_type, false);
        $to_sep = $this->str_split_for_humans($to, $str_type);
        $diff = $this->str_diff_list($from_array, $to_array, $from_sep, $to_sep, $str_type);
        $diff_val = $diff[self::STR_DIFF_VAL];
        $diff_typ = $diff[self::STR_DIFF_TYP];

        // if the result is expected to be long only show the differences
        $long_text = false;
        if (strlen($from) > self::STR_DIFF_MSG_LEN
            or strlen($to) > self::STR_DIFF_MSG_LEN) {
            $long_text = true;
        }

        // create the user message
        $prev_type = 0;
        $msg = '';
        $pos = 1;
        $prev_pos = 1;
        $i = 0;
        while (($i < count($diff_val) and strlen($msg) < self::STR_DIFF_MSG_LEN)) {
            $type = $diff_typ[$i];
            if ($type != $prev_type) {
                switch ($prev_type) {
                    case self::STR_DIFF_DEL:
                        $msg .= self::STR_DIFF_DEL_END;
                        break;
                    case self::STR_DIFF_ADD:
                        $msg .= self::STR_DIFF_ADD_END;
                        break;
                }
                switch ($type) {
                    case self::STR_DIFF_DEL:
                        if ($long_text and $pos != $prev_pos) {
                            $msg .= $pos;
                            $prev_pos = $pos;
                        }
                        $msg .= self::STR_DIFF_DEL_START;
                        break;
                    case self::STR_DIFF_ADD:
                        if ($long_text and $pos != $prev_pos) {
                            $msg .= $pos;
                            $prev_pos = $pos;
                        }
                        $msg .= self::STR_DIFF_ADD_START;
                        break;
                }
            }
            if ($long_text) {
                if ($type != self::STR_DIFF_UNCHANGED) {
                    $msg .= $this->str_diff_part_text($diff_val[$i]);
                }
                if ($type != self::STR_DIFF_DEL) {
                    $diff_val_used = $diff_val[$i];
                    if (is_array($diff_val_used)) {
                        $diff_val_used = $this->dsp_array($diff_val_used);
                    }
                    $pos = $pos + strlen($diff_val_used);
                }
            } else {
                $msg .= $this->str_diff_part_text($diff_val[$i]);
            }

            $prev_type = $type;
            $i++;
        }
        switch ($prev_type) {
            case self::STR_DIFF_DEL:
                $msg .= self::STR_DIFF_DEL_END;
                break;
            case self::STR_DIFF_ADD:
                $msg .= self::STR_DIFF_ADD_END;
                break;
        }

        if ($i < count($diff_val)) {
            $additional_diff = count($diff_val) - $i;
            $msg .= ' and ' . $additional_diff . ' more';
        }

        return $msg;
    }

    /**
     * array with the differences of two strings converted into arrays with "useful" parts
     *
     * @param array $from the target string converted to an array
     * @param array $to the result string converted to an array
     * @return array of array of
     *         values: a list of elements as they appear in the diff
     *           type: contains numbers. 0: unchanged, -1: removed, 1: added
     */
    private
    function str_diff_list(
        array  $from,
        array  $to,
        ?array $from_sep = null,
        ?array $to_sep = null,
        int    $str_type = self::STR_TYPE_CODE): array
    {
        if ($from_sep == null
            or count($from_sep) != count($from)
            or array_keys($from_sep) != array_keys($from)) {
            $from_sep = array_values($from);
        }
        if ($to_sep == null
            or count($to_sep) != count($to)
            or array_keys($to_sep) != array_keys($to)) {
            $to_sep = array_values($to);
        }

        $diff_part = array(); // list with the differences
        $diff_type = array(); // list with the difference type: same, add or del

        // get the array keys e.g. if the keys are not a number
        $from_keys = array_keys($from);
        $to_keys = array_keys($to);
        $from_pos = 0;
        $to_pos = 0;

        // check if the from parts are also part of to
        while ($from_pos < count($from) and $to_pos < count($to)) {
            if ($from[$from_keys[$from_pos]] == $to[$to_keys[$to_pos]]) {
                $diff_part[] = $to_sep[$to_keys[$to_pos]];
                $diff_type[] = self::STR_DIFF_UNCHANGED;
                $to_pos++;
                $from_pos++;
            } else {
                // only the same entry of both e.g. the same json key is compared part by part
                if ($this->is_same_array_entry($from, $from_keys[$from_pos], $to_keys[$to_pos])) {
                    $from_key = $from_keys[$from_pos];
                    $to_key = $to_keys[$to_pos];
                    $from_part = $from[$from_key];
                    $to_part = $to[$to_key];
                    $from_sep_part = $from_sep[$from_key];
                    $to_sep_part = $to_sep[$to_key];
                    if (!is_array($from_part)) {
                        $from_part = [$from_part];
                    }
                    if (!is_array($to_part)) {
                        $to_part = [$to_part];
                    }
                    if (!is_array($from_sep_part)) {
                        $from_sep_part = [$from_sep_part];
                    }
                    if (!is_array($to_sep_part)) {
                        $to_sep_part = [$to_sep_part];
                    }
                    $sub_diff = $this->str_diff_list(
                        $from_part,
                        $to_part,
                        $from_sep_part,
                        $to_sep_part,
                        $str_type
                    );
                    // appended in their order, because the keys of the sub diff start again at zero
                    // and would overwrite the parts before, so that a part would miss its type
                    foreach ($sub_diff[self::STR_DIFF_VAL] as $sub_pos => $sub_part) {
                        $diff_part[] = $sub_part;
                        $diff_type[] = $sub_diff[self::STR_DIFF_TYP][$sub_pos];
                    }
                    $to_pos++;
                    $from_pos++;
                } else {
                    if ($str_type == self::STR_TYPE_CODE) {
                        $from_len = min(self::STR_DIFF_MATCH_LEN, count($from) - $from_pos);
                        $search = array_slice($from, $from_pos, $from_len);
                        $match_pos = $this->str_diff_list_next_array_match($search, $to, $to_pos);
                    } else {
                        $match_pos = $this->str_diff_list_next_match($from[$from_keys[$from_pos]], $to, $to_keys, $to_pos);
                    }
                    if ($match_pos > $to_pos) {
                        for ($add_pos = $to_pos; $add_pos < $match_pos; $add_pos++) {
                            $diff_part[] = $to_sep[$to_keys[$add_pos]];
                            $diff_type[] = self::STR_DIFF_ADD;
                        }
                        $to_pos = $add_pos;
                    } elseif ($match_pos == -1) {
                        $diff_part[] = $from_sep[$from_keys[$from_pos]];
                        $diff_type[] = self::STR_DIFF_DEL;
                        $from_pos++;
                    }
                }
            }
        }

        // the from parts after the last to part are not part of to
        // and are never compared again with a to part already used
        while ($from_pos < count($from)) {
            $diff_part[] = $from_sep[$from_keys[$from_pos]];
            $diff_type[] = self::STR_DIFF_DEL;
            $from_pos++;
        }

        // add the parts extra in to at the end
        while ($to_pos < count($to)) {
            $diff_part[] = $to_sep[$to_keys[$to_pos]];
            $diff_type[] = self::STR_DIFF_ADD;
            $to_pos++;
        }


        return array(
            self::STR_DIFF_VAL => $diff_part,
            self::STR_DIFF_TYP => $diff_type);
    }

    /**
     * @param array $from the part of the target string that should be found in the $to string array
     * @param array $to the result string converted to an array
     * @param int $start_pos the staring position in the to string array
     * @return int the position of the next match in the to array or -1 if nothing found
     */
    private
    function str_diff_list_next_array_match(array $from, array $to, int $start_pos): int
    {
        $check_pos = $start_pos;
        $found_pos = -1;
        while ($check_pos < count($to) and $found_pos == -1) {
            $compare_pos = 0;
            $found = true;
            while ($compare_pos < count($from) and $found) {
                if ($check_pos + $compare_pos >= count($to)) {
                    $found = false;
                } else {
                    if ($from[$compare_pos] != $to[$check_pos + $compare_pos]) {
                        $found = false;
                    }
                }
                $compare_pos++;
            }
            if ($found) {
                $found_pos = $check_pos;
            }
            $check_pos++;
        }
        return $found_pos;
    }

    /**
     * @param string|int|float|bool|array|null $part a part of the diff e.g. a json object of a list
     * @return string the part as text for the diff message
     */
    private
    function str_diff_part_text(string|int|float|bool|array|null $part): string
    {
        if (is_array($part)) {
            $result = $this->implode_recursive(',', $part);
        } else {
            $result = (string)$part;
        }
        return $result;
    }

    /**
     * @param array $from the result string converted to an array
     * @param int|string $from_key the key of the part of the result that differs
     * @param int|string $to_key the key of the part of the target at the same position
     * @return bool true if the part of the result is an array with the same key as the part of the target
     */
    private
    function is_same_array_entry(array $from, int|string $from_key, int|string $to_key): bool
    {
        return is_array($from[$from_key]) and $from_key === $to_key;
    }

    /**
     * @param string|array|null $from the part of the target string that should be found in the $to string array e.g. a json object
     * @param array $to the result string converted to an array
     * @param array $to_keys the array keys to the to array for the case they are not integer
     * @param int $start_pos the staring position in the to string array
     * @return int the position of the next match in the to array or -1 if nothing found
     */
    private
    function str_diff_list_next_match(string|array|null $from, array $to, array $to_keys, int $start_pos): int
    {
        $check_pos = $start_pos;
        $found_pos = -1;
        if ($from != null) {
            while ($check_pos < count($to) and $found_pos == -1) {
                if ($from == $to[$to_keys[$check_pos]]) {
                    $found_pos = $check_pos;
                }
                $check_pos++;
            }
        }
        return $found_pos;
    }

    /**
     * array with the differences of two strings converted into arrays with "useful" parts
     *
     * @param array $from the target string converted to an array
     * @param array $to the result string converted to an array
     * @return array of array of
     *         values: a list of elements as they appear in the diff
     *           type: contains numbers. 0: unchanged, -1: removed, 1: added
     */
    private
    function str_diff_list_lcs(array $from, array $to): array
    {
        $diff_part = array(); // list with the differences
        $diff_type = array(); //

        $diffs = array();
        $len_f = count($from);
        $len_t = count($to);
        $len_min = min($len_f, $len_t);

        // Extract unchanged head and remove unchanged elements from both arrays.
        $head_part = array();
        $head_type = array();
        $first_changed = $len_min;
        for ($i = 0; $i < $len_min; $i++) {
            if ($from[$i] != $to[$i]) {
                $first_changed = $i;
                break;
            }
            $head_part[] = $from[$i];
            $head_type[] = 0;
        }
        $from = array_slice($from, $first_changed);
        $to = array_slice($to, $first_changed);
        $len_f -= $first_changed;
        $len_t -= $first_changed;
        $len_min -= $first_changed;

        // Extract unchanged tail and remove unchanged elements from both arrays.
        $tail_part = array();
        $tail_type = array();
        $first_changed = $len_min;
        for ($i = 1; $i <= $len_min; $i++) {
            if ($from[$len_f - $i] != $to[$len_t - $i]) {
                $first_changed = $i - 1;
                break;
            }
            $tail_part[] = $from[$len_f - $i];
            $tail_type[] = 0;
        }
        $tail_part = array_reverse($tail_part);

        $from = array_slice($from, 0, $len_f - $first_changed);
        $to = array_slice($to, 0, $len_t - $first_changed);
        $len_f -= $first_changed;
        $len_t -= $first_changed;
        $len_min -= $first_changed;

        // fill the LCS matrix with the no change default
        // create the column
        for ($pos_t = -1; $pos_t < $len_t; $pos_t++) $diffs[-1][$pos_t] = 0;
        // create the row
        for ($pos_f = -1; $pos_f < $len_f; $pos_f++) $diffs[$pos_f][-1] = 0;
        ksort($diffs[-1]);
        ksort($diffs);
        for ($pos_f = 0; $pos_f < $len_f; $pos_f++) {
            for ($pos_t = 0; $pos_t < $len_t; $pos_t++) {
                if ($from[$pos_f] == $to[$pos_t]) {
                    $ad = $diffs[$pos_f - 1][$pos_t - 1];
                    $diffs[$pos_f][$pos_t] = $ad + 1;
                } else {
                    $a1 = $diffs[$pos_f - 1][$pos_t];
                    $a2 = $diffs[$pos_f][$pos_t - 1];
                    $diffs[$pos_f][$pos_t] = max($a1, $a2);
                }
            }
        }

        // Traverse the diff matrix.
        $pos_f = $len_f - 1;
        $pos_t = $len_t - 1;
        while (($pos_f > -1) || ($pos_t > -1)) {
            if ($pos_t > -1) {
                if ($diffs[$pos_f][$pos_t - 1] == $diffs[$pos_f][$pos_t]) {
                    $diff_part[] = $to[$pos_t];
                    $diff_type[] = self::STR_DIFF_ADD;
                    $pos_t--;
                    continue;
                }
            }
            if ($pos_f > -1) {
                if ($diffs[$pos_f - 1][$pos_t] == $diffs[$pos_f][$pos_t]) {
                    $diff_part[] = $from[$pos_f];
                    $diff_type[] = self::STR_DIFF_DEL;
                    $pos_f--;
                    continue;
                }
            }
            {
                $diff_part[] = $from[$pos_f];
                $diff_type[] = self::STR_DIFF_UNCHANGED;
                $pos_f--;
                $pos_t--;
            }
        }

        $diff_part = array_reverse($diff_part);
        $diff_type = array_reverse($diff_type);

        $diff_part = array_merge($head_part, $diff_part, $tail_part);
        $diff_type = array_merge($head_type, $diff_type, $tail_type);

        return array(
            self::STR_DIFF_VAL => $diff_part,
            self::STR_DIFF_TYP => $diff_type);
    }

    /**
     * split a text string into best human-readable parts
     * works only for English at the moment
     *
     * @param string $text any string that could be a human-readable text or a technical list of chars
     * @param int $type to force to use a predefined split type
     * @param bool $with_sep false if the separators should not be included and ignored in the compare
     * @return array with the "useful" parts of the string
     */
    function str_split_for_humans(string $text, int $type = self::STR_TYPE_AUTO, bool $with_sep = true): array
    {
        if ($type == self::STR_TYPE_AUTO) {
            $type = $this->str_type($text);
        }
        if ($type == self::STR_TYPE_CODE) {
            $result = str_split($text);
        } elseif ($type == self::STR_TYPE_PROSA) {
            $result = preg_split("/[\s,]+/", $text);
            $result = $this->str_split_add_sep($text, $result, $with_sep);
        } elseif ($type == self::STR_TYPE_JSON) {
            $result = json_decode($text, true);
            // a json scalar e.g. the quoted text "sys_log" decodes to a string, which is one part
            if (!is_array($result) and $result !== null) {
                $result = [$text];
            }
        } elseif ($type == self::STR_TYPE_HTML) {
            $result = preg_split("/[\s,<>]+/", $text);
            $result = $this->str_split_add_sep($text, $result, $with_sep);
            /*
            $dom = new DOMDocument;
            $dom->loadHTML($text);
            $result = array();
            ...
            */
        } else {
            $result = str_split($text);
        }
        // TODO Prio 1
        if ($result == null) {
            return [];
        } else {
            return $result;
        }
    }

    /**
     * if requested add the separators to a split string as array
     *
     * @param string $text any string that could be a human-readable text or a technical list of chars
     * @param bool $with_sep false if the separators should not be included and ignored in the compare
     * @return array with the "useful" parts of the string
     */
    private
    function str_split_add_sep(string $text, array $result, bool $with_sep = true): array
    {
        $pos = 0;
        foreach ($result as $key => $word) {
            $start = $pos;
            $end = strpos($text, $word, $pos);
            if ($start > 0 and $end > $start) {
                if ($with_sep) {
                    $sep = substr($text, $start, $end - $start);
                } else {
                    $sep = '';
                }
                $result[$key] = $sep . $word;
            }
            $pos = $end + strlen($word);
        }
        return $result;
    }

    /**
     * classify the string text
     *
     * @param string $text any text
     * @return int the enum type of text
     */
    function str_type(string $text): int
    {
        $type = self::STR_TYPE_CODE;
        if ($this->str_is_json($text)) {
            $type = self::STR_TYPE_JSON;
        } elseif ($this->str_is_html($text)) {
            $type = self::STR_TYPE_HTML;
        } else {
            $result = preg_split("/[\s,]+/", $text);
            $normal_len_in_pct = $this->str_word_len_normal(
                $result,
                self::STR_WORD_MIN_LEN,
                self::STR_WORD_MAX_LEN);
            if ($normal_len_in_pct > self::STR_WORD_MIN_LEN_NORMAL_IN_PCT) {
                $type = self::STR_TYPE_PROSA;
            }
        }
        return $type;
    }


    /**
     * @param string $text any text that is potential a json string
     * @return bool true if the string is a valid json
     */
    function str_is_json(string $text): bool
    {
        $json = json_decode($text);
        $result = json_last_error() === JSON_ERROR_NONE;
        if ($result) {
            if ($json == '') {
                $result = false;
                // avoid handling a simple string with high-quotes as a json
            } elseif (!(str_contains($text, '[')
                or str_contains($text, '{'))) {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * @param string $text any text that is potential a html string
     * @return bool true if the string is a valid html
     */
    function str_is_html(string $text): bool
    {
        /*
        $dom = new DOMDocument;
        $dom->loadHTML($text);
        if ($dom->validate()) {
            return true;
        } else {
            return false;
        }
        */
        $start_maker = '<!DOCTYPE html>';
        if ($this->str_left($text, strlen($start_maker)) == $start_maker) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * return the percentage of words that are within a expected length range
     *
     * @param array $word_list list of words (or any text)
     * @param int $min_len the expect minimal length of a "word"
     * @param int $max_len the expect maximal length of a "word"
     * @return float the percentage of "words" within the expected length
     */
    private
    function str_word_len_normal(
        array $word_list,
        int   $min_len,
        int   $max_len
    ): float
    {
        $short_words = 0;
        $long_words = 0;
        foreach ($word_list as $word) {
            if (strlen($word) < $min_len) {
                $short_words++;
            }
            if (strlen($word) > $max_len) {
                $long_words++;
            }
        }
        return 1 - (($short_words + $long_words) / count($word_list));
    }


    /*
     * short forms for the reflection class
     */

    /**
     * remove the namespace from the class name
     * same as class_to_name but without backend exceptions
     * TODO Prio 2 make it static
     * @param string $class including the namespace
     * @return string class name without the namespace
     */
    function class_to_name_pur(string $class): string
    {
        return $this->str_right_of_or_all($class, '\\');
    }

    /**
     * remove the namespace from the class name
     * TODO Prio 2 avoid these exception
     *
     * @param string $class including the namespace
     * @return string class name without the namespace
     */
    static function class_to_name(string $class): string
    {
        $result = self::str_right_of_or_all($class, '\\');
        // TODO Prio 3 try to avoid these exceptions
        // for some lists and exceptions
        switch ($class) {
            case api_types::class;
            case component_types::class;
            case phrase_types::class;
            case protection_types::class;
            case share_types::class;
            case view_relation_types::class;
            case view_types::class;
                $result = str_replace('_types', '_type', $result);
                break;
            case sys_log_status_list::class;
                $result = str_replace('_list', '', $result);
                break;
        }
        return $result;
    }

    function class_to_resource_path(string $class): string
    {
        // TODO Prio 2 avoid and remove exception
        if ($class == source::class) {
            $class = ref::class;
        } elseif ($class == formula_link::class) {
            $class = formula::class;
        } elseif ($class == term_view::class) {
            $class = view::class;
        } elseif ($class == component_link::class) {
            $class = component::class;
        }
        $name = $this->class_to_name($class);
        return 'db/' . $name . '/';
    }

    /**
     * get the id field related to a class
     * TODO Prio 2 avoid these exception
     *
     * @param string $class including the namespace
     * @return string the name of the id field
     */
    function class_to_id_field(string $class): string
    {
        $id_fld = $this->class_to_name($class) . sql_db::FLD_EXT_ID;
        // for some lists and exceptions
        switch ($class) {
            case user_profile::class;
                $id_fld = user_profile::FLD_ID;
                break;
            case sys_log::class;
                $id_fld = sys_log_db::FLD_ID;
                break;
            case result::class:
            case value::class;
                $id_fld = group_fields::FLD_ID;
                break;
        }
        return $id_fld;
    }

    /**
     * get the predefined word e.g. used to select the system configuration values based on the given class
     *
     * @param string $class including the namespace
     * @return string the predefined word as defined in the shared words class
     */
    function class_to_word(string $class): string
    {
        $result = '';
        switch ($class) {
            case word::class;
                $result = words::WORDS;
                break;
            case triple::class;
                $result = words::TRIPLES;
                break;
            case source::class;
                $result = words::SOURCES;
                break;
            case formula::class;
                $result = words::FORMULAS;
                break;
            case element::class;
                $result = words::ELEMENTS;
                break;
            case view::class;
                $result = words::VIEWS;
                break;
            case component::class;
                $result = words::COMPONENTS;
                break;
        }
        return $result;
    }

    /**
     * get the add message id for the given class
     *
     * @param string $class including the namespace
     * @return msg_id class name without the namespace
     */
    function class_to_add_msg_id(string $class): msg_id
    {
        $msg_id = msg_id::ADD;
        switch ($class) {
            case verb_ui::class;
                $msg_id = msg_id::VERB_ADD;
                break;
        }
        return $msg_id;
    }

    /**
     * the api route folder of an object class as used in the api url, e.g. 'formulaLink' for a
     * formula_link; the reference folder is named by the full word unlike the class, so this
     * exception is mapped here once for the frontend calls and the api tests
     *
     * @param string $class including the namespace of the frontend or the backend class
     * @return string the api route folder name
     */
    function class_to_api_route(string $class): string
    {
        $name = self::class_to_name($class);
        if ($name == self::class_to_name(ref::class)) {
            $name = url_var::REF_API;
        }
        return $this->camelize_ex_1($name);
    }

    /**
     * @param array $phr_json the api json of a word or a triple e.g. of the phrase list of a list answer
     * @return int the phrase id, which is negative for a triple like the phrase ids of a value or result
     */
    static function phrase_id_of_json(array $phr_json): int
    {
        $id = (int)($phr_json[json_fields::ID] ?? 0);
        $is_triple = (($phr_json[json_fields::OBJECT_CLASS] ?? '') == json_fields::CLASS_TRIPLE);
        return $is_triple ? $id * -1 : $id;
    }

    /**
     * get the fixed api name of an object class
     * to allow changing the internal object name without changing the api
     *
     * @param string $class including the namespace
     * @return string class name without the namespace
     */
    function class_to_api_name(string $class): string
    {
        // activate to add api exceptions
        /*
        switch ($class) {
            case phrase_types::class;
                $class = json_fields::CLASS_PHRASE_TYPE;
                break;
            case sys_log_status_list::class;
                $class = json_fields::CLASS_LOG_STATUS;
                break;
        }
        */
        return $this->class_to_name_pur($class);
    }

    /**
     * get the fixed api name of an object class
     * to allow changing the internal object name without changing the api
     *
     * @param string $class including the namespace
     * @return bool true if the class is using the user sandbox
     */
    function class_is_sandbox(string $class): bool
    {
        $result = false;
        if (in_array($class, def::SANDBOX_CLASSES)) {
            $result = true;
        }
        return $result;
    }

    /**
     * get the filled test object related to the given class
     * @param string $class the given main class name
     * @return string witt the empty json for the class
     */
    function class_to_empty_json(string $class): string
    {
        return match ($class) {
            user::class,
            verb::class,
            triple::class,
            ref::class,
            formula_link::class,
            view_relation::class,
            term_view::class,
            component_link::class => test_api::JSON_ARRAY_ONLY,
            default => test_api::JSON_NAME_ONLY,
        };
    }

    /**
     * get the object class name from the fixed api name
     * to allow changing the internal object name without changing the api
     *
     * @param string $class_name the fixed class name without the namespace as used in the api
     * @return string class name without the namespace
     */
    function api_name_to_class(string $class_name): string
    {
        $result = 'api class name match missing';
        $i = 0;
        $found = false;
        while ($i < count(def::API_CLASSES) and !$found) {
            $class = def::API_CLASSES[$i];
            $api_name = $this->class_to_api_name($class);
            if ($api_name == $class_name) {
                $result = $class;
                $found = true;
            }
            $i++;
        }
        return $result;
    }

    /**
     * the single place of the exception that some tables keep the singular class name
     * @param string $tbl_name the table name with the plural extension e.g. user_logs
     * @return string the table name without the plural extension e.g. user_log, if listed in SINGULAR_TABLES
     */
    function singular_table(string $tbl_name): string
    {
        $result = $tbl_name;
        $singular = substr($tbl_name, 0, -strlen(sql_db::TABLE_EXTENSION));
        $is_plural = str_ends_with($tbl_name, sql_db::TABLE_EXTENSION);
        if ($is_plural and in_array($singular, self::SINGULAR_TABLES, true)) {
            $result = $singular;
        }
        return $result;
    }

    /**
     * remove the namespace from the class name and adds the name extension for the table
     * TODO Prio 2 check if the code_id or the name is returned and clean this up
     * @param string $class including the namespace
     * @return string class name without the namespace
     */
    function class_to_table(string $class): string
    {
        $result = $this->class_to_name($class);
        // for some lists and exceptions
        if ($class != changes_norm::class
            and $class != changes_big::class
            and $class != change_values_prime::class
            and $class != change_values_norm::class
            and $class != change_values_big::class) {
            $result .= sql_db::TABLE_EXTENSION;
        }
        // TODO Prio 2 remove these exception
        if ($result == 'values_primes') {
            $result = 'values_prime';
        }
        if ($result == 'values_bigs') {
            $result = 'values_big';
        }
        if ($result == 'values_norms') {
            $result = 'values_norm';
        }
        if ($result == 'value_times') {
            $result = 'values_time';
        }
        if ($result == 'value_texts') {
            $result = 'values_text';
        }
        if ($result == 'value_geos') {
            $result = 'values_geo';
        }
        if ($result == 'user_statuss') {
            $result = 'user_statuum';
        }
        if ($result == 'user_statuums') {
            $result = 'user_statuum';
        }
        if ($result == 'job_statuss') {
            $result = 'job_statuum';
        }
        if ($result == 'db_cache_statuss') {
            $result = 'db_cache_statuum';
        }
        if ($result == 'sys_log_statuss') {
            $result = 'sys_log_statuum';
        }
        if ($result == 'sys_log_statuums') {
            $result = 'sys_log_statuum';
        }
        if ($result == 'sys_logs') {
            $result = 'sys_log';
        }
        $result = $this->singular_table($result);
        if ($result == 'configs') {
            $result = 'config';
        }
        return $result;
    }

    /**
     * the user-readable class name translated into the user language
     * maps the class to its database table const via def::class_to_table and translates that
     * table name with the translator, e.g. word::class -> 'words' -> "Words" / "Wörter";
     * if the class has no table mapping the plain (untranslated) class name is returned
     *
     * @param string $class the complete class name including the namespace, e.g. word::class
     * @param string $lan the code id of the target language or '' for the user language
     * @return string the translated class name or the plain class name if the class has no table mapping
     */
    static function class_to_name_translated(string $class, string $lan = ''): string
    {
        global $mtr;
        $table = def::class_to_table($class);
        if ($table == '') {
            $result = self::class_to_name($class);
        } else {
            $result = $mtr->text_db_table($table, $lan);
        }
        return $result;
    }

    /**
     * get a list of table ids that are relevant for the given frontend class name
     * including table ids of used in previous versions of this program
     * @return array with the table ids that are relevant for a ui class name
     */
    function ui_class_to_table_id_list(string $class): array
    {
        global $sys;

        $result = [];

        $tbl = $this->class_to_table($class);
        $result[] = $sys->typ_lst->cng_tbl->id($tbl);
        // the changes of an object include the rows of its user sandbox (overlay) table
        // e.g. user_words for a word, so the user overwrites show on the object page and
        // are shown on the object page with the 'user' marker after the action; not every
        // class has an overlay table, so a missing user table is no error
        $usr_tbl_id = $sys->typ_lst->cng_tbl->id(change_tables::USER_PREFIX . $tbl, false);
        if ($usr_tbl_id > 0) {
            $result[] = $usr_tbl_id;
        }
        // TODO Prio 2 add a test case for a table rename
        //if ($class == word_dsp::class) {
        //    $result[] = 5;
        //}
        return $result;
    }

    /**
     * the folder where a class can be found
     * @param string $class including the namespace
     * @return string class name without the namespace
     */
    function class_to_path(string $class): string
    {
        $result = $this->class_to_name($class);
        switch ($result) {
            case $this->class_to_name(config::class):
            case $this->class_to_name(ip_range::class):
            case $this->class_to_name(session::class):
                $result = 'system';
                break;
            case $this->class_to_name(system_time_type::class):
            case $this->class_to_name(system_time::class):
                $result = $this->class_to_name(sys_log::class);
                break;
            case $this->class_to_name(job_time::class):
                $result = $this->class_to_name(job::class);
                break;
            case $this->class_to_name(change_action::class):
            case $this->class_to_name(change_table::class):
            case $this->class_to_name(change_field::class):
            case $this->class_to_name(change::class):
            case $this->class_to_name(changes_norm::class):
            case $this->class_to_name(changes_big::class):
            case $this->class_to_name(change_values_prime::class):
            case $this->class_to_name(change_values_norm::class):
            case $this->class_to_name(change_values_big::class):
            case $this->class_to_name(change_values_time_prime::class):
            case $this->class_to_name(change_values_time_norm::class):
            case $this->class_to_name(change_values_time_big::class):
            case $this->class_to_name(change_values_text_prime::class):
            case $this->class_to_name(change_values_text_norm::class):
            case $this->class_to_name(change_values_text_big::class):
            case $this->class_to_name(change_values_geo_prime::class):
            case $this->class_to_name(change_values_geo_norm::class):
            case $this->class_to_name(change_values_geo_big::class):
            case $this->class_to_name(change_link::class):
            case $this->class_to_name(change_table_field::class):
                $result = 'log';
                break;
            case $this->class_to_name(pod_type::class):
            case $this->class_to_name(pod_status::class):
                $result = $this->class_to_name(pod::class);
                break;
            case $this->class_to_name(phrase_table_status::class):
            case $this->class_to_name(phrase_table::class):
                $result = $this->class_to_name(phrase::class);
                break;
            case $this->class_to_name(language_form::class):
                $result = $this->class_to_name(language::class);
                break;
            case $this->class_to_name(value_ts_data::class):
                $result = $this->class_to_name(value::class);
                break;
            case $this->class_to_name(source::class):
                $result = $this->class_to_name(ref::class);
                break;
            case $this->class_to_name(element_type::class):
                $result = $this->class_to_name(element::class);
                break;
            case $this->class_to_name(formula_link_type::class):
            case $this->class_to_name(formula_link::class):
                $result = $this->class_to_name(formula::class);
                break;
            case $this->class_to_name(term_view::class):
                $result = $this->class_to_name(view::class);
                break;
            case $this->class_to_name(user_log::class):
                $result = $this->class_to_name(user::class);
                break;
            case $this->class_to_name(component_link_type::class):
            case $this->class_to_name(position_type::class):
            case $this->class_to_name(component_type::class):
            case $this->class_to_name(component_link::class):
                $result = $this->class_to_name(component::class);
                break;
            case $this->class_to_name(sys_log_level::class):
            case $this->class_to_name(sys_log_status::class):
            case $this->class_to_name(sys_log_function::class):
            case $this->class_to_name(job_status::class):
            case $this->class_to_name(job_type::class):
            case $this->class_to_name(db_cache_status::class):
            case $this->class_to_name(db_cache_type::class):
            case $this->class_to_name(user_profile::class):
            case $this->class_to_name(user_type::class):
            case $this->class_to_name(user_official_type::class):
            case $this->class_to_name(user_status::class):
            case $this->class_to_name(protection_type::class):
            case $this->class_to_name(share_type::class):
            case $this->class_to_name(phrase_type::class):
            case $this->class_to_name(source_type::class):
            case $this->class_to_name(ref_type::class):
            case $this->class_to_name(formula_type::class):
            case $this->class_to_name(view_type::class):
            case $this->class_to_name(view_style::class):
            case $this->class_to_name(view_link_type::class):
            case $this->class_to_name(view_relation_type::class):
                $result = 'type';
                break;
        }
        return $result;
    }

    /**
     * create a short string that indicates, which fields of all fields have been changed
     * TODO Prio 2 combine with the sql_name_shorten function
     *
     * @param sql_par_field_list $fvt_lst list of fields that have been changed
     * @param array $fld_lst_all list of all fields of the given object
     * @param user_message $msg collect the messages for the user
     * @return string the query name extension to make the query name
     */
    function sql_field_ext(
        sql_par_field_list $fvt_lst,
        array              $fld_lst_all,
        user_message       $msg
    ): string
    {
        $result = '';
        foreach ($fld_lst_all as $fld) {
            if (in_array($fld, $fvt_lst->names())) {
                $fvt = $fvt_lst->get($fld, $msg);
                if ($fvt->id == null) {
                    if ($fvt->old_id == null) {
                        if ($fvt->old == null) {
                            $result .= '1';
                        } else {
                            $result .= '2';
                        }
                    } else {
                        if ($fvt->old == null) {
                            $result .= '3';
                        } else {
                            $result .= '4';
                        }
                    }
                } else {
                    if ($fvt->old_id == null) {
                        if ($fvt->old == null) {
                            $result .= '5';
                        } else {
                            $result .= '6';
                        }
                    } else {
                        if ($fvt->old == null) {
                            $result .= '7';
                        } else {
                            $result .= '8';
                        }
                    }
                }
            } else {
                $result .= '0';
            }
        }
        return $result;
    }

    function url_array(string $url): array
    {
        $url_part = parse_url($url);
        parse_str($url_part["query"], $url_array);
        return $url_array;
    }

    /**
     * makes sure that the var text used in a url is not misused for unwanted redirections
     * @param string|null $var the text as received from the user
     * @return string the var without unwanted redirects so that it can be used as url
     */
    function filter_var(?string $var): string
    {
        $var = filter_var($var ?? '', FILTER_SANITIZE_URL);
        // allow only path with '/', but not with '//'
        if (!preg_match('#^/[^/]#', $var)) {
            // the default value as fallback
            $var = '';
        }
        return $var;
    }

    /**
     * allow to add a thirs col with the default value to the url array
     * @param string $url
     * @return array
     */
    function url_array_with(string $url): array
    {
        $url_array = $this->url_array($url);
        $array_with = [];
        foreach ($url_array as $key => $val) {
            $array_with[] = [$key, $val];
        }
        return $array_with;
    }

    /*
     * shorten a list of fields for sql query naming
     */

    /**
     * shorten the sql names e.g. because the name length of queries is limited
     * @param array $sql_names with long sql names
     * @return array with short sql names
     */
    function sql_name_shorten(array $sql_names): array
    {
        $result = [];
        foreach ($sql_names as $name) {
            $result[] = match ($name) {
                word_fields::FLD_NAME => 'wrd',
                fields::FLD_DESCRIPTION => 'des',
                phrase::FLD_TYPE => 'pty',
                value_fields::FLD_ID => 'grp',
                user_db::FLD_ID => 'usr',
                source_fields::FLD_ID => 'src',
                sandbox_multi::FLD_VALUE => 'val',
                fields::FLD_LAST_UPDATE => 'upd',
                phrase::FLD_ID . '_1',
                    phrase::FLD_ID . '_2',
                    phrase::FLD_ID . '_3',
                    phrase::FLD_ID . '_4' => '',
                default => $name
            };
        }
        return $result;
    }

}
