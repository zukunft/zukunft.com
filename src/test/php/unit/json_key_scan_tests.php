<?php

/*

    test/unit/json_key_scan_tests.php - unit testing of the duplicate key scan of a raw json text
    ---------------------------------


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

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_IMPORT . 'import_file.php';
include_once paths::MODEL_IMPORT . 'json_key_scan.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\import\import_file;
use Zukunft\ZukunftCom\main\php\cfg\import\json_key_scan;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class json_key_scan_tests
{

    // the name of the import file that the message of a duplicate key names
    const string FILE_NAME = 'translations.json';

    // the raw json texts are the input of the scan, so they are written as they stand in a file and not
    // built with json_encode, which can never write a key twice

    // a word with two translations: the key "name" is used in several objects, but only once in each
    const string JSON_UNIQUE = <<<'JSON'
{"words": [{"name": "problem", "translations": {"de": {"name": "Problem"}, "fr": {"name": "problème"}}}]}
JSON;

    // the format version twice at the top level
    const string JSON_TOP_DOUBLE = <<<'JSON'
{"version": "0.0.4", "words": [], "version": "0.0.3"}
JSON;

    // the German translation twice, the second one in line 8
    const string JSON_NESTED_DOUBLE = <<<'JSON'
{
    "words": [
        {"name": "solution"},
        {
            "name": "problem",
            "translations": {
                "de": {"name": "Problem"},
                "de": {"name": "Schwierigkeit"}
            }
        }
    ]
}
JSON;

    // the second entry of a top level list with the name twice
    const string JSON_LIST_DOUBLE = <<<'JSON'
[{"name": "solution"}, {"name": "problem", "name": "Problem"}]
JSON;

    // a string value that contains the key with escaped quotes, which is text and no key
    const string JSON_KEY_IN_STRING = <<<'JSON'
{"description": "\"de\": {\"name\": \"Problem\"}", "de": "Problem"}
JSON;

    // a key with escaped quotes twice
    const string JSON_ESCAPED_QUOTE_DOUBLE = <<<'JSON'
{"say \"hi\"": 1, "say \"hi\"": 2}
JSON;

    // a key that differs from another one only by an escaped quote
    const string JSON_ESCAPED_QUOTE_UNIQUE = <<<'JSON'
{"say \"hi\"": 1, "say hi": 2}
JSON;

    // a key that ends with an escaped backslash, so the quote after it ends the key
    const string JSON_ESCAPED_BACKSLASH_DOUBLE = <<<'JSON'
{"path\\": "c:\\", "path\\": "d:\\"}
JSON;

    // the same key once plain and once with a unicode escape, which json_decode reads as the same key
    const string JSON_UNICODE_DOUBLE = <<<'JSON'
{"de": "Problem", "\u0064e": "Schwierigkeit"}
JSON;

    // a duplicate key in a text that is no valid json, whose decode error is the cause to report
    const string JSON_INVALID = <<<'JSON'
{"de": "Problem", "de": "Schwierigkeit"
JSON;

    // the decoded keys of the duplicates above
    const string KEY_VERSION = 'version';
    const string KEY_DE = 'de';
    const string KEY_NAME = 'name';
    const string KEY_SAY_HI = 'say "hi"';
    const string KEY_PATH = 'path\\';

    // the objects of the duplicates above
    const string PATH_TOP = '$';
    const string PATH_TRANSLATIONS = '$.words[1].translations';
    const string PATH_LIST_ENTRY = '$[1]';

    // the message of the import for the duplicate of JSON_NESTED_DOUBLE
    const string MSG_NESTED_DOUBLE = 'The key "de" is used twice in the json object $.words[1].translations'
    . ' (line 8 of translations.json), so the file has not been imported, because only the last of the two'
    . ' would be read; please remove or rename one of the two keys and import again.';

    function run(test_cleanup $t): void
    {

        // init
        $jks = new json_key_scan();
        $imf = new import_file();
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'unit json key scan ';
        $t->header($ts);

        $t->subheader($ts . 'duplicate keys');

        $test_name = 'no duplicate key';
        $dbl_lst = $jks->duplicate_keys(self::JSON_UNIQUE);
        $t->assert($test_name, $dbl_lst, []);

        $test_name = 'a duplicate at the top level';
        $dbl_lst = $jks->duplicate_keys(self::JSON_TOP_DOUBLE);
        $target = [$this->hit(self::PATH_TOP, self::KEY_VERSION, 1)];
        $t->assert($test_name, $dbl_lst, $target);

        $test_name = 'a duplicate in a nested object';
        $dbl_lst = $jks->duplicate_keys(self::JSON_NESTED_DOUBLE);
        $target = [$this->hit(self::PATH_TRANSLATIONS, self::KEY_DE, 8)];
        $t->assert($test_name, $dbl_lst, $target);

        $test_name = 'a duplicate in an entry of a list';
        $dbl_lst = $jks->duplicate_keys(self::JSON_LIST_DOUBLE);
        $target = [$this->hit(self::PATH_LIST_ENTRY, self::KEY_NAME, 1)];
        $t->assert($test_name, $dbl_lst, $target);

        $test_name = 'a key inside a string value is ignored';
        $dbl_lst = $jks->duplicate_keys(self::JSON_KEY_IN_STRING);
        $t->assert($test_name, $dbl_lst, []);

        $test_name = 'a duplicate key with escaped quotes';
        $dbl_lst = $jks->duplicate_keys(self::JSON_ESCAPED_QUOTE_DOUBLE);
        $target = [$this->hit(self::PATH_TOP, self::KEY_SAY_HI, 1)];
        $t->assert($test_name, $dbl_lst, $target);

        $test_name = 'an escaped quote makes another key';
        $dbl_lst = $jks->duplicate_keys(self::JSON_ESCAPED_QUOTE_UNIQUE);
        $t->assert($test_name, $dbl_lst, []);

        $test_name = 'a duplicate key that ends with an escaped backslash';
        $dbl_lst = $jks->duplicate_keys(self::JSON_ESCAPED_BACKSLASH_DOUBLE);
        $target = [$this->hit(self::PATH_TOP, self::KEY_PATH, 1)];
        $t->assert($test_name, $dbl_lst, $target);

        $test_name = 'a duplicate key written with a unicode escape';
        $dbl_lst = $jks->duplicate_keys(self::JSON_UNICODE_DOUBLE);
        $target = [$this->hit(self::PATH_TOP, self::KEY_DE, 1)];
        $t->assert($test_name, $dbl_lst, $target);

        $test_name = 'no duplicate key of an invalid json';
        $dbl_lst = $jks->duplicate_keys(self::JSON_INVALID);
        $t->assert($test_name, $dbl_lst, []);

        $t->subheader($ts . 'import');

        $test_name = 'the import accepts unique keys';
        $result = $imf->has_unique_keys(self::FILE_NAME, self::JSON_UNIQUE, $msg);
        $t->assert_true($test_name, $result);
        $test_name = '... and reports nothing';
        $t->assert($test_name, $msg->text(), '');
        $msg->reset();

        $test_name = 'the import refuses a duplicate key';
        $result = $imf->has_unique_keys(self::FILE_NAME, self::JSON_NESTED_DOUBLE, $msg);
        $t->assert_false($test_name, $result);
        $test_name = '... and names the key and its object';
        $t->assert($test_name, $msg->text(), self::MSG_NESTED_DOUBLE);
        $msg->reset();
    }

    /**
     * @param string $path the object of the duplicate key e.g. '$.words[1].translations'
     * @param string $key the duplicate key e.g. 'de'
     * @param int $line the line of the second key
     * @return array one entry of the result of json_key_scan::duplicate_keys
     */
    private function hit(string $path, string $key, int $line): array
    {
        return [
            json_key_scan::PATH => $path,
            json_key_scan::KEY => $key,
            json_key_scan::LINE => $line,
        ];
    }

}
