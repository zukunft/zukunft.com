<?php

/*

    model/import/known_phrases.php - the words and triples of the main data that a converter uses as they are
    ------------------------------

    $knw is the suggested var name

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

include_once paths::MODEL_CONST . 'files.php';
include_once paths::SHARED_CONST . 'chars.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * a converter of external data e.g. of an XBRL fileset or a wikipedia table uses the phrases of the main data instead
 * of creating a second phrase for the same thing: a name that the main data writes with other capitals or with a
 * hyphen is the phrase of the main data e.g. "Africa" for "africa" or "low-voltage" for "low voltage", a name that the
 * main data defines as a triple is that triple e.g. "South Africa" = {south of Africa}, and a link of the main data
 * keeps its name (docs/llm/json_structure.md "Converted data uses the existing phrases")
 */
class known_phrases
{

    // the char that joins the parts of a name, which the key of the name replaces by a space e.g. of "low-voltage"
    const string PART_SEPARATOR = '-';
    const string KEY_SEPARATOR = ' ';
    // the reasons why a json file of the main data cannot be used e.g. valid json that is only a number
    const string NOT_READABLE = 'the file cannot be read';
    const string NO_IMPORT_JSON = 'the json is no object';
    // the keys of the cache file of the main data (files::CACHE_KNOWN_PHRASES)
    const string CACHE_FILES = 'files';
    const string CACHE_NAMES = 'names';
    const string CACHE_WORDS = 'words';
    const string CACHE_TRIPLES = 'triples';
    const string CACHE_LINKS = 'links';

    // the main data, read once per request, because it does not change within a request
    private static ?known_phrases $main = null;

    // the name of a word or triple of the main data by the key of the name e.g. "Africa" by "africa"
    private array $names = [];
    // the names of the words of the main data, because a name of the main data is used as it is e.g. "other" and not
    // "Other", if the main data has both
    private array $words = [];
    // the declaration of a triple of the main data by its name, the first of the main data
    private array $triples = [];
    // the given name of a triple of the main data by its link e.g. "low-voltage" by "voltage kind of low"
    private array $links = [];


    /*
     * load
     */

    /**
     * @return known_phrases the words and triples of the json files of the main data without the converted XBRL
     *                       fileset, which is the result of a converter and no source of names
     */
    static function main_data(): known_phrases
    {
        if (self::$main === null) {
            self::$main = new known_phrases();
            $cache_path = paths::CACHE . files::CACHE_KNOWN_PHRASES;
            self::$main->load_main_data(files::MESSAGE_PATH, $cache_path, [files::XBRL_ABB_2013_FILE]);
        }
        return self::$main;
    }

    /**
     * read the main data from the cache file, because reading the json files takes much longer, or else from the json
     * files, and then write the cache if every file could be read
     *
     * @param string $path the folder of the json files e.g. files::MESSAGE_PATH
     * @param string $cache_path the cache file of the words and triples of the json files
     * @param array $skip the paths of the json files that are no source of names e.g. the result of a converter
     * @return void
     */
    function load_main_data(string $path, string $cache_path, array $skip): void
    {
        $file_paths = $this->json_files($path, $skip);
        $is_cached = (!$this->is_outdated($cache_path, $file_paths) and $this->from_cache($cache_path, $file_paths));
        if (!$is_cached) {
            // the time of the data snap is taken before reading, so that a file changed while reading outdates the cache
            $snap = time();
            if ($this->add_files($file_paths)) {
                $this->write_cache($cache_path, $file_paths, $snap);
            }
        }
    }

    /**
     * @param string $path the folder of the json files e.g. files::MESSAGE_PATH
     * @param array $skip the paths of the json files that are no source of names e.g. the result of a converter
     * @return array the paths of the json files in the folder and its sub folders, sorted, so that the first
     *               definition of a name is always the same
     */
    function json_files(string $path, array $skip): array
    {
        $skip_real = array_map('realpath', $skip);
        $file_paths = [];
        $dir = new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS);
        foreach (new RecursiveIteratorIterator($dir) as $file) {
            $file_path = $file->getRealPath();
            if (is_string($file_path) and str_ends_with($file_path, files::JSON) and !in_array($file_path, $skip_real)) {
                $file_paths[] = $file_path;
            }
        }
        sort($file_paths);
        return $file_paths;
    }

    /**
     * add the words and triples of the json files; a file that cannot be read is reported to the admin, because the
     * json files of the main data are part of the program and no user can fix them
     *
     * @param array $file_paths the paths of the json files e.g. of json_files
     * @return bool true if every file has been read, so that the result can be cached
     */
    function add_files(array $file_paths): bool
    {
        $result = true;
        foreach ($file_paths as $file_path) {
            $error = $this->add_file($file_path);
            if ($error != '') {
                log_err('the main data file ' . $file_path . ' cannot be read as an import json (' . $error
                    . '), so the converters do not use its phrases until the file is fixed');
                $result = false;
            }
        }
        return $result;
    }

    /**
     * @param string $file_path the path of a json file of the main data
     * @return string the reason why the file cannot be read, or an empty string if its phrases have been added
     */
    private function add_file(string $file_path): string
    {
        $text = file_get_contents($file_path);
        if ($text === false) {
            $result = self::NOT_READABLE;
        } else {
            $result = $this->add_json_text($text);
        }
        return $result;
    }

    /**
     * @param string $text the text of an import json e.g. of math.json
     * @return string the reason why the text is no import json e.g. "Syntax error", or an empty string if its phrases
     *                have been added
     */
    function add_json_text(string $text): string
    {
        $result = '';
        $json = json_decode($text, true);
        if (is_array($json)) {
            $this->add_json($json);
        } elseif (json_last_error() == JSON_ERROR_NONE) {
            $result = self::NO_IMPORT_JSON;
        } else {
            $result = json_last_error_msg();
        }
        return $result;
    }

    /**
     * add the words and triples of an import json; a triple of the same key as a word wins, because it says more
     *
     * @param array $json the decoded import json e.g. of math.json
     * @return void
     */
    function add_json(array $json): void
    {
        if (is_array($json[json_fields::WORDS] ?? null)) {
            foreach ($json[json_fields::WORDS] as $wrd) {
                $name = $this->word_name($wrd);
                if ($name != '') {
                    $this->names[$this->key($name)] ??= $name;
                    $this->words[$name] = true;
                }
            }
        }
        if (is_array($json[json_fields::TRIPLES] ?? null)) {
            foreach ($json[json_fields::TRIPLES] as $trp) {
                if (is_array($trp) and $this->is_link($trp)) {
                    $this->add_triple($trp);
                }
            }
        }
    }

    /**
     * @param array $trp the triple of an import json with its link
     * @return void
     */
    private function add_triple(array $trp): void
    {
        $from = $trp[json_fields::EX_FROM];
        $verb = $trp[json_fields::EX_VERB];
        $to = $trp[json_fields::EX_TO];
        $declaration = [];
        $name = $trp[json_fields::NAME] ?? '';
        if ($name != '') {
            $declaration[json_fields::NAME] = $name;
            $this->links[$this->link_key($from, $verb, $to)] ??= $name;
        }
        $declaration[json_fields::EX_FROM] = $from;
        $declaration[json_fields::EX_VERB] = $verb;
        $declaration[json_fields::EX_TO] = $to;
        $trp_name = $this->declared_name($declaration);
        $key = $this->key($trp_name);
        if (!key_exists($trp_name, $this->triples)) {
            // the first triple of a key wins over a word of the key, because it says more
            if (!key_exists($this->names[$key] ?? '', $this->triples)) {
                $this->names[$key] = $trp_name;
            }
            $this->triples[$trp_name] = $declaration;
        }
    }


    /*
     * get
     */

    /**
     * @param string $name the name of a phrase of the converted data e.g. "africa"
     * @return string the name of the same phrase of the main data e.g. "Africa" or else the given name
     */
    function name_of(string $name): string
    {
        $result = $name;
        if (!$this->is_main_name($name) and $this->has($name)) {
            $result = $this->names[$this->key($name)];
        }
        return $result;
    }

    /**
     * @param string $name the name of a phrase of the converted data e.g. "middle east"
     * @return bool true if the main data has a phrase of the name, also with other capitals or a hyphen
     */
    function has(string $name): bool
    {
        $known = $this->names[$this->key($name)] ?? '';
        return $this->is_main_name($name) or ($known != '' and $this->may_stand_for($known, $name));
    }

    /**
     * @param string $name the name of a phrase of the converted data e.g. "low voltage"
     * @return array the declaration of the triple of the main data with the name e.g. {voltage kind of low} named
     *               "low-voltage", or an empty array if the main data has no triple of the name
     */
    function triple(string $name): array
    {
        return $this->triples[$this->name_of($name)] ?? [];
    }

    /**
     * @param string $name the name of a phrase e.g. "other"
     * @return bool true if the main data has a word or a triple of exactly this name, which is then used as it is
     */
    private function is_main_name(string $name): bool
    {
        return key_exists($name, $this->words) or key_exists($name, $this->triples);
    }

    /**
     * @param string $from the name of the from phrase of a triple of the converted data e.g. "voltage"
     * @param string $verb the name of the verb e.g. "kind of"
     * @param string $to the name of the to phrase e.g. "low"
     * @return string the name that the main data gives the same link e.g. "low-voltage", or an empty string
     */
    function triple_name(string $from, string $verb, string $to): string
    {
        return $this->links[$this->link_key($from, $verb, $to)] ?? '';
    }

    /**
     * add the triple of the main data and the phrases that it links to the words and triples of an import json, so that
     * the import uses the triple of the main data; a linked triple of the main data is declared the same way
     *
     * @param array $trp the declaration of the triple of the main data (triple)
     * @param array $words the words of the import json, to which the linked words are added
     * @param array $triples the triples of the import json, to which the triple and the linked triples are added
     * @param array $open the names of the triples that are being declared, so that a circular link ends
     * @return string the name of the triple e.g. "low-voltage"
     */
    function declare(array $trp, array &$words, array &$triples, array $open = []): string
    {
        $result = $this->declared_name($trp);
        $open[] = $result;
        foreach ([$trp[json_fields::EX_FROM], $trp[json_fields::EX_TO]] as $side) {
            $side_trp = $this->triple($side);
            if ($side_trp == [] or in_array($this->declared_name($side_trp), $open)) {
                $words[] = [json_fields::NAME => $side];
            } else {
                $this->declare($side_trp, $words, $triples, $open);
            }
        }
        // a triple that links the same triple twice e.g. as a name of the table and as a side is declared once
        if (!in_array($trp, $triples)) {
            $triples[] = $trp;
        }
        return $result;
    }


    /*
     * internal
     */

    /**
     * @param string $name the name of a phrase e.g. "low-voltage"
     * @return string the key that is the same for other capitals and a hyphen instead of a space e.g. "low voltage"
     */
    private function key(string $name): string
    {
        return mb_strtolower(str_replace(self::PART_SEPARATOR, self::KEY_SEPARATOR, $name));
    }

    /**
     * @param string $from the name of the from phrase
     * @param string $verb the name of the verb
     * @param string $to the name of the to phrase
     * @return string the key of the link e.g. "voltage kind of low", which is unique within the main data
     */
    private function link_key(string $from, string $verb, string $to): string
    {
        return $from . self::KEY_SEPARATOR . $verb . self::KEY_SEPARATOR . $to;
    }

    /**
     * @param array $trp the declaration of a triple
     * @return string the given name of the triple or else the name that the import generates for it
     */
    private function declared_name(array $trp): string
    {
        if (key_exists(json_fields::NAME, $trp)) {
            $result = $trp[json_fields::NAME];
        } else {
            $result = $this->generated_name($trp);
        }
        return $result;
    }

    /**
     * @param array $trp the declaration of a triple without a name
     * @return string the name that the import generates (triple::generate_name) e.g. "Zurich (canton)" for the verb
     *                "is a" and "voltage kind of low" for every other verb
     */
    private function generated_name(array $trp): string
    {
        $from = $trp[json_fields::EX_FROM];
        $verb = $trp[json_fields::EX_VERB];
        $to = $trp[json_fields::EX_TO];
        if ($verb == verbs::IS_NAME) {
            $result = $from . self::KEY_SEPARATOR . chars::BRACKET_OPEN . $to . chars::BRACKET_CLOSE;
        } else {
            $result = $this->link_key($from, $verb, $to);
        }
        return $result;
    }

    /**
     * @param mixed $wrd a word of an import json e.g. {"name": "Africa"}
     * @return string the name of the word or an empty string if the entry has no name
     */
    private function word_name(mixed $wrd): string
    {
        $result = '';
        if (is_array($wrd) and is_string($wrd[json_fields::NAME] ?? null)) {
            $result = $wrd[json_fields::NAME];
        }
        return $result;
    }

    /**
     * @param string $cache_path the cache file of the main data
     * @param array $file_paths the paths of the json files of the main data
     * @return bool true if the cache is missing or older than a json file or this class, whose rules make the cache
     */
    function is_outdated(string $cache_path, array $file_paths): bool
    {
        $result = true;
        if (file_exists($cache_path)) {
            $cache_time = filemtime($cache_path);
            if ($cache_time !== false) {
                $mtimes = [];
                foreach ([...$file_paths, __FILE__] as $path) {
                    $mtime = is_file($path) ? filemtime($path) : false;
                    $mtimes[] = ($mtime !== false) ? $mtime : PHP_INT_MAX;
                }
                $result = (max($mtimes) >= $cache_time);
            }
        }
        return $result;
    }

    /**
     * @param string $cache_path the cache file of the main data
     * @param array $file_paths the paths of the json files of the main data, which must be the files of the cache, so
     *                          that a removed or an added file outdates the cache too
     * @return bool true if the words and triples have been read from the cache
     */
    function from_cache(string $cache_path, array $file_paths): bool
    {
        $result = false;
        if (is_safe_cache_file($cache_path) and is_file($cache_path)) {
            $raw = file_get_contents($cache_path);
            $cache = ($raw !== false) ? json_decode($raw, true) : null;
            $result = (
                is_array($cache)
                and ($cache[self::CACHE_FILES] ?? []) === $file_paths
                and is_array($cache[self::CACHE_NAMES] ?? null)
                and is_array($cache[self::CACHE_WORDS] ?? null)
                and is_array($cache[self::CACHE_TRIPLES] ?? null)
                and is_array($cache[self::CACHE_LINKS] ?? null)
            );
            if ($result) {
                $this->names = $cache[self::CACHE_NAMES];
                $this->words = $cache[self::CACHE_WORDS];
                $this->triples = $cache[self::CACHE_TRIPLES];
                $this->links = $cache[self::CACHE_LINKS];
            }
        }
        return $result;
    }

    /**
     * @param string $cache_path the cache file of the main data
     * @param array $file_paths the paths of the json files that have been read
     * @param int $snap the time before the json files have been read, which is the time of the cache
     * @return void
     */
    private function write_cache(string $cache_path, array $file_paths, int $snap): void
    {
        $cache = [
            self::CACHE_FILES => $file_paths,
            self::CACHE_NAMES => $this->names,
            self::CACHE_WORDS => $this->words,
            self::CACHE_TRIPLES => $this->triples,
            self::CACHE_LINKS => $this->links,
        ];
        $text = json_encode($cache);
        $is_written = ($text !== false and is_safe_cache_file($cache_path)
            and file_put_contents($cache_path, $text, LOCK_EX) !== false);
        if ($is_written) {
            $is_written = touch($cache_path, $snap);
        }
        if (!$is_written) {
            log_err('the cache ' . $cache_path . ' of the main data cannot be written, so each converter reads the '
                . count($file_paths) . ' json files of the main data again');
        }
    }

    /**
     * @param array $trp a triple of an import json
     * @return bool true if the triple links two phrases by a verb, each given by its name
     */
    private function is_link(array $trp): bool
    {
        $parts = [$trp[json_fields::EX_FROM] ?? '', $trp[json_fields::EX_VERB] ?? '', $trp[json_fields::EX_TO] ?? ''];
        $names = array_filter($parts, fn($part) => is_string($part) and $part != '');
        return count($names) == count($parts);
    }

    /**
     * @param string $known the name of a phrase of the main data e.g. "Africa"
     * @param string $name the name of the converted data with the same key e.g. "africa"
     * @return bool true if the phrase of the main data is meant: the same name or other capitals or a hyphen, but never
     *              an abbreviation in capitals for a name in lower case e.g. "FIN" for the token "fin"
     */
    private function may_stand_for(string $known, string $name): bool
    {
        return $known == $name or $known != mb_strtoupper($known);
    }

}
