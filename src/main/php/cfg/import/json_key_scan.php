<?php

/*

    model/import/json_key_scan.php - find the keys that are used twice in one object of a raw json text
    ------------------------------

    $jks is the suggested var name

    json_decode keeps only the last of two equal keys of an object and reports nothing, so the value of the
    first key is lost e.g. a translation of the same language; the decoded array no longer holds the duplicate,
    so the scan reads the raw text before the decode; used by the import (import_file) and by the json check of
    the test run (json_validation)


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

namespace Zukunft\ZukunftCom\main\php\cfg\import;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_ENUM . 'messages.php';

use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;

class json_key_scan
{

    // the fields of one duplicate key of the result
    const string PATH = 'path';
    const string KEY = 'key';
    const string LINE = 'line';

    // the path of the top level object or list; a key is added with a dot and a list entry with its index
    const string ROOT = '$';
    const string PATH_KEY_SEP = '.';
    const string PATH_INDEX_START = '[';
    const string PATH_INDEX_END = ']';

    // the chars that change the state of the scan outside a string, so that all other chars are skipped at once
    const string STRUCTURE_CHARS = '{}[],"';
    // the chars that end the skip within a string: the end of the string or the start of an escape
    const string STRING_STOP_CHARS = '"\\';
    const string QUOTE = '"';
    const string ESCAPE = '\\';
    const string OBJECT_START = '{';
    const string LIST_START = '[';
    const string ENTRY_SEP = ',';
    const string LINE_END = "\n";

    // the fields of an open object or list of the scan
    const string FRAME_PATH = 'path';
    const string FRAME_IS_OBJECT = 'is_object';
    // the keys of an object that have been read so far
    const string FRAME_KEYS = 'keys';
    // the last key of an object or the index of the current entry of a list, which names the path of a child
    const string FRAME_CHILD = 'child';
    // true after the start and after each comma of an object, so that the next string is a key and not a value
    const string FRAME_EXPECT_KEY = 'expect_key';

    // the open objects and lists of the scan, the innermost last
    private array $frames = [];
    // the duplicate keys found so far
    private array $dbl_lst = [];

    /**
     * the keys that are used a second time in the same object of a json text
     * e.g. "de" in {"translations": {"de": {...}, "de": {...}}}, but not "name" in {"de": {"name": ..}, "fr": {"name": ..}}
     *
     * @param string $json_str the raw json text e.g. of an import file
     * @return array one entry per second key with the path of its object (PATH e.g. '$.words[1].translations'),
     *               the decoded key (KEY) and the line of the second key (LINE); empty for a text that is no valid
     *               json, because its decode error is the cause that is reported
     */
    function duplicate_keys(string $json_str): array
    {
        $this->frames = [];
        $this->dbl_lst = [];
        if (json_validate($json_str)) {
            $this->scan($json_str);
        }
        return $this->dbl_lst;
    }

    /**
     * report each key that is used twice in one object of a json text, so that the text is not imported
     * used by the import of a file (import_file) and of an upload (import::put_upload)
     *
     * @param string $file_name the name of the file shown to the user
     * @param string $json_str the raw json text of the file
     * @param user_message $msg to report each duplicate key with its object path and line
     * @return bool true if no key is used twice in one object
     */
    function has_unique_keys(string $file_name, string $json_str, user_message $msg): bool
    {
        $dbl_lst = $this->duplicate_keys($json_str);
        foreach ($dbl_lst as $dbl) {
            $msg->add(msg_id::IMPORT_JSON_KEY_DOUBLE, [
                msg_id::VAR_NAME => $dbl[self::KEY],
                msg_id::VAR_JSON_PART => $dbl[self::PATH],
                msg_id::VAR_ID => (string)$dbl[self::LINE],
                msg_id::VAR_FILE_NAME => $file_name
            ]);
        }
        return $dbl_lst == [];
    }

    /**
     * read the structure chars and the strings of a valid json text and skip everything else
     *
     * @param string $json_str a valid json text
     * @return void the duplicate keys are added to $this->dbl_lst
     */
    private function scan(string $json_str): void
    {
        $len = strlen($json_str);
        $pos = strcspn($json_str, self::STRUCTURE_CHARS);
        while ($pos < $len) {
            $chr = $json_str[$pos];
            if ($chr == self::QUOTE) {
                $end = $this->string_end($json_str, $pos);
                $this->read_string($json_str, $pos, $end);
                $pos = $end;
            } else {
                $this->read_structure($chr);
            }
            $pos++;
            $pos += strcspn($json_str, self::STRUCTURE_CHARS, $pos);
        }
    }

    /**
     * @param string $json_str a valid json text
     * @param int $pos the position of the quote that starts a string
     * @return int the position of the quote that ends the string
     */
    private function string_end(string $json_str, int $pos): int
    {
        $end = $pos + 1;
        $end += strcspn($json_str, self::STRING_STOP_CHARS, $end);
        // an escape covers the char after it, which may be a quote or a backslash
        while ($json_str[$end] == self::ESCAPE) {
            $end += 2;
            $end += strcspn($json_str, self::STRING_STOP_CHARS, $end);
        }
        return $end;
    }

    /**
     * remember a string that is a key of the open object and add it to the duplicates if it has been read before
     * in the same object; a string value is ignored
     *
     * @param string $json_str a valid json text
     * @param int $start the position of the quote that starts the string
     * @param int $end the position of the quote that ends the string
     * @return void
     */
    private function read_string(string $json_str, int $start, int $end): void
    {
        $top = array_key_last($this->frames);
        if ($this->is_key_expected($top)) {
            $key = $this->decoded_key(substr($json_str, $start + 1, $end - $start - 1));
            // the array key conversion of php e.g. of "1" to 1 is the same as of json_decode
            if (array_key_exists($key, $this->frames[$top][self::FRAME_KEYS])) {
                $this->dbl_lst[] = [
                    self::PATH => $this->frames[$top][self::FRAME_PATH],
                    self::KEY => $key,
                    self::LINE => substr_count($json_str, self::LINE_END, 0, $start) + 1,
                ];
            }
            $this->frames[$top][self::FRAME_KEYS][$key] = true;
            $this->frames[$top][self::FRAME_CHILD] = $key;
            $this->frames[$top][self::FRAME_EXPECT_KEY] = false;
        }
    }

    /**
     * open or close an object or a list or start the next entry
     *
     * @param string $chr one of the STRUCTURE_CHARS except the quote
     * @return void
     */
    private function read_structure(string $chr): void
    {
        $top = array_key_last($this->frames);
        if ($chr == self::OBJECT_START or $chr == self::LIST_START) {
            $this->frames[] = [
                self::FRAME_PATH => $this->child_path($top),
                self::FRAME_IS_OBJECT => $chr == self::OBJECT_START,
                self::FRAME_KEYS => [],
                self::FRAME_CHILD => 0,
                self::FRAME_EXPECT_KEY => true,
            ];
        } elseif ($chr == self::ENTRY_SEP) {
            $this->next_entry($top);
        } else {
            array_pop($this->frames);
        }
    }

    /**
     * @param int $top the position of the innermost open object or list
     * @return void
     */
    private function next_entry(int $top): void
    {
        if ($this->frames[$top][self::FRAME_IS_OBJECT]) {
            $this->frames[$top][self::FRAME_EXPECT_KEY] = true;
        } else {
            $this->frames[$top][self::FRAME_CHILD]++;
        }
    }

    /**
     * @param int|null $top the position of the innermost open object or list or null at the top level
     * @return string the path of an object or a list that starts within the given one e.g. '$.words[1]'
     */
    private function child_path(?int $top): string
    {
        if ($top === null) {
            $path = self::ROOT;
        } elseif ($this->frames[$top][self::FRAME_IS_OBJECT]) {
            $path = $this->frames[$top][self::FRAME_PATH] . self::PATH_KEY_SEP . $this->frames[$top][self::FRAME_CHILD];
        } else {
            $index = self::PATH_INDEX_START . $this->frames[$top][self::FRAME_CHILD] . self::PATH_INDEX_END;
            $path = $this->frames[$top][self::FRAME_PATH] . $index;
        }
        return $path;
    }

    /**
     * @param int|null $top the position of the innermost open object or list or null at the top level
     * @return bool true if the next string is a key of an object and not a value
     */
    private function is_key_expected(?int $top): bool
    {
        $result = false;
        if ($top !== null) {
            $result = ($this->frames[$top][self::FRAME_IS_OBJECT] and $this->frames[$top][self::FRAME_EXPECT_KEY]);
        }
        return $result;
    }

    /**
     * @param string $raw the text of a key between its quotes as it stands in the json
     * @return string the key as json_decode reads it, so that "de" and "de" are the same key
     */
    private function decoded_key(string $raw): string
    {
        $key = $raw;
        if (str_contains($raw, self::ESCAPE)) {
            $key = json_decode(self::QUOTE . $raw . self::QUOTE);
        }
        return $key;
    }

}
