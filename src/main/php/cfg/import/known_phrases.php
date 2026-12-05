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
include_once paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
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
            self::$main->add_files(files::MESSAGE_PATH, [files::XBRL_ABB_2013_FILE]);
        }
        return self::$main;
    }

    /**
     * add the words and triples of the json files in the folder and its sub folders, sorted by their path, so that the
     * first definition of a name is always the same
     *
     * @param string $path the folder of the json files e.g. files::MESSAGE_PATH
     * @param array $skip the paths of the json files that are no source of names e.g. the result of a converter
     * @return void
     */
    function add_files(string $path, array $skip): void
    {
        $skip_real = array_map('realpath', $skip);
        $file_paths = [];
        $dir = new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS);
        foreach (new RecursiveIteratorIterator($dir) as $file) {
            $file_paths[] = $file->getRealPath();
        }
        sort($file_paths);
        foreach (array_diff($file_paths, $skip_real) as $file_path) {
            if (str_ends_with($file_path, files::JSON)) {
                $this->add_json(json_decode(file_get_contents($file_path), true) ?? []);
            }
        }
    }

    /**
     * add the words and triples of an import json; a triple of the same key as a word wins, because it says more
     *
     * @param array $json the decoded import json e.g. of math.json
     * @return void
     */
    function add_json(array $json): void
    {
        foreach ($json[json_fields::WORDS] ?? [] as $wrd) {
            $name = is_array($wrd) ? ($wrd[json_fields::NAME] ?? '') : '';
            if (is_string($name) and $name != '') {
                $this->names[$this->key($name)] ??= $name;
                $this->words[$name] = true;
            }
        }
        foreach ($json[json_fields::TRIPLES] ?? [] as $trp) {
            if (is_array($trp) and $this->is_link($trp)) {
                $this->add_triple($trp);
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
        return strtolower(str_replace(self::PART_SEPARATOR, self::KEY_SEPARATOR, $name));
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
     * @return string the given name of the triple or else the name of its link, which the import gives it too
     */
    private function declared_name(array $trp): string
    {
        $link = $this->link_key($trp[json_fields::EX_FROM], $trp[json_fields::EX_VERB], $trp[json_fields::EX_TO]);
        return $trp[json_fields::NAME] ?? $link;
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
        return $known == $name or $known != strtoupper($known);
    }

}
