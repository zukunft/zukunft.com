<?php

/*

    test/php/utils/wikidata_ref_check.php - check each wikidata ref of the import json against its wikipedia page
    -------------------------------------

    a wikidata ref that is generated instead of looked up points to an unrelated item, so this check asks
    wikidata for the item of the english wikipedia page of the phrase (its wikipedia ref, or the phrase name
    if it has none) and lists every wikidata ref that is not this item as markdown, see bin/wikidata_ref_check.php

    the parsing of a wikidata answer and the comparison are pure functions, so that they are unit tested
    offline (coding_rule_tests::wikidata_ref_check_tests); only fetch_items, fetch_redirects and request ask
    wikidata or wikipedia

    a wikipedia ref that is a redirect is compared with the item of the target page, and a wikipedia ref to a section (Hectare#Are) is compared with the item of the page, because a section has
    no item of its own, so it is listed if the wikidata ref names the concept of the section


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

include_once paths::MODEL_IMPORT . 'import_wikidata.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_TYPES . 'ref_types.php';
include_once test_paths::UTILS . 'json_validation.php';

use Zukunft\ZukunftCom\main\php\cfg\import\import_wikidata;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;

class wikidata_ref_check
{

    // the wbgetentities request for the english label and the english wikipedia page of each item
    const string API_URL = 'https://www.wikidata.org/w/api.php?action=wbgetentities&format=json&sites=enwiki'
        . '&props=labels%7Csitelinks&languages=en&sitefilter=enwiki';
    // the request for the page that a wikipedia redirect points to, because wikidata links only the page itself
    const string WIKIPEDIA_API_URL = 'https://en.wikipedia.org/w/api.php?action=query&format=json&redirects=1';
    // the url field of the item ids and of the page titles
    const string FIELD_IDS = 'ids';
    const string FIELD_TITLES = 'titles';
    const string KEY_SEPARATOR = '|';
    // wikidata answers at most 50 ids or titles per request
    const int BATCH_SIZE = 50;
    // the site and the language of the page and of the label that the check reads
    const string SITE = 'enwiki';
    const string LANGUAGE = 'en';
    // a wikidata item id e.g. Q395
    const string ID_PATTERN = '/^Q[1-9][0-9]*$/';
    // the wikipedia slug uses an underscore for a space and a hash for the start of a section
    const string SLUG_SPACE = '_';
    const string SECTION_START = '#';
    // the fields of a wbgetentities answer
    const string ANSWER_ENTITIES = 'entities';
    const string ANSWER_ID = 'id';
    const string ANSWER_MISSING = 'missing';
    const string ANSWER_ERROR = 'error';
    const string ANSWER_LABELS = 'labels';
    const string ANSWER_VALUE = 'value';
    const string ANSWER_SITELINKS = 'sitelinks';
    const string ANSWER_TITLE = 'title';
    // the fields of a wikipedia query answer with redirects
    const string ANSWER_QUERY = 'query';
    const string ANSWER_REDIRECTS = 'redirects';
    const string ANSWER_FROM = 'from';
    const string ANSWER_TO = 'to';
    // the import json sections whose entries can have refs
    const array REF_SECTIONS = [json_fields::WORDS, json_fields::TRIPLES, json_fields::FORMULAS];
    // the parts of one phrase with a wikidata ref (see phrase_refs)
    const int REF_FILE = 0;
    const int REF_PHRASE = 1;
    const int REF_IDS = 2;
    const int REF_TITLES = 3;
    // the parts of one wikidata item (see items)
    const int ITM_LABEL = 0;
    const int ITM_TITLE = 1;
    // the head and the text of the report
    const string HEADER = '# Wikidata ref mismatches' . "\n\n"
        . 'the wikidata refs of the import json that are not the item of the english wikipedia page of the phrase,'
        . ' created by bin/wikidata_ref_check.php (src/test/php/utils/wikidata_ref_check.php)' . "\n\n";
    const string NO_MISMATCH = 'no mismatches';
    const string NO_ITEM = 'no item';
    const string NO_ID = 'not a wikidata item id';

    // the requests that wikidata has not answered, listed in the report, because the check is then incomplete
    public array $failures = [];

    /**
     * @param string $path the folder of the import json files e.g. files::MESSAGE_PATH
     * @return string the markdown list of every wikidata ref that is not the item of its wikipedia page
     */
    function md_of_path(string $path): string
    {
        $phr_refs = [];
        foreach (new json_validation()->json_file_list($path) as $file_path) {
            $json = json_decode(file_get_contents($file_path), true);
            if (is_array($json)) {
                $file = substr($file_path, strlen($path));
                $phr_refs = array_merge($phr_refs, $this->phrase_refs($json, $file));
            }
        }
        // the pages first, because the item of a matching ref comes with its page
        $titles = $this->titles($phr_refs);
        $items = $this->fetch_items(self::FIELD_TITLES, $titles);
        // a page without item can be a redirect to the page that wikidata links
        $no_item = array_diff($titles, array_keys($this->title_ids($items)));
        $redirects = $this->fetch_redirects(array_values($no_item));
        $items = $items + $this->fetch_items(self::FIELD_TITLES, array_values(array_unique($redirects)));
        $ids = array_diff($this->ids($phr_refs), array_keys($items));
        $items = $items + $this->fetch_items(self::FIELD_IDS, array_values($ids));
        return $this->md($this->mismatches($phr_refs, $items, $redirects));
    }

    /**
     * @param array $phr_refs the phrases with their wikidata refs and wikipedia slugs (see phrase_refs)
     * @return array every english wikipedia page title once e.g. ['Mathematics', 'Mathematical constant']
     */
    function titles(array $phr_refs): array
    {
        $result = [];
        foreach ($phr_refs as $phr_ref) {
            foreach ($phr_ref[self::REF_TITLES] as $slug) {
                $result[] = $this->title($slug);
            }
        }
        return array_values(array_unique($result));
    }

    /**
     * @param array $phr_refs the phrases with their wikidata refs and wikipedia slugs (see phrase_refs)
     * @return array every wikidata item id once, without a key that is no item id, which cannot be asked for
     */
    function ids(array $phr_refs): array
    {
        $result = [];
        foreach ($phr_refs as $phr_ref) {
            foreach ($phr_ref[self::REF_IDS] as $id) {
                if ($this->is_id($id)) {
                    $result[] = $id;
                }
            }
        }
        return array_values(array_unique($result));
    }

    /**
     * @param array $json the decoded import json of one file
     * @param string $file the name of the file for the report e.g. math.json
     * @return array per phrase with a wikidata ref the file, the phrase name, its wikidata ids and the wikipedia
     *               slugs to compare with, which is the phrase name if the phrase has no wikipedia ref
     */
    function phrase_refs(array $json, string $file): array
    {
        $result = [];
        foreach (self::REF_SECTIONS as $section) {
            foreach ($json[$section] ?? [] as $phr) {
                $ids = $this->ref_keys($phr, ref_types::WIKIDATA);
                $titles = $this->ref_keys($phr, ref_types::WIKIPEDIA);
                $name = $this->phrase_name($phr);
                if ($titles == []) {
                    $titles = [$name];
                }
                if ($ids != []) {
                    $result[] = [$file, $name, $ids, $titles];
                }
            }
        }
        return $result;
    }

    /**
     * @param array $phr the json of a word, triple or formula
     * @param string $type the ref type e.g. wikidata
     * @return array the external keys of the refs of the type e.g. ['Q395']
     */
    private function ref_keys(array $phr, string $type): array
    {
        $result = [];
        foreach ($phr[json_fields::REFS] ?? [] as $ref) {
            if (($ref[json_fields::TYPE_NAME] ?? '') == $type) {
                $result[] = $ref[json_fields::NAME] ?? '';
            }
        }
        return $result;
    }

    /**
     * @param array $phr the json of a word, triple or formula
     * @return string the name or, for an unnamed triple, its from, verb and to
     */
    private function phrase_name(array $phr): string
    {
        $parts = [$phr[json_fields::EX_FROM] ?? '', $phr[json_fields::EX_VERB] ?? '', $phr[json_fields::EX_TO] ?? ''];
        return $phr[json_fields::NAME] ?? implode(' ', $parts);
    }

    /**
     * @param string $slug a wikipedia ref or a phrase name e.g. "mathematical_constant" or "Hectare#Are"
     * @return string the title of the english wikipedia page as wikidata stores it e.g. "Mathematical constant"
     */
    function title(string $slug): string
    {
        $page = explode(self::SECTION_START, $slug)[0];
        $page = str_replace(self::SLUG_SPACE, ' ', $page);
        return mb_strtoupper(mb_substr($page, 0, 1)) . mb_substr($page, 1);
    }

    /**
     * @param string $id the external key of a wikidata ref
     * @return bool true if the key is a wikidata item id e.g. Q395, which can be asked for
     */
    function is_id(string $id): bool
    {
        return preg_match(self::ID_PATTERN, $id) === 1;
    }

    /**
     * @param string $field self::FIELD_IDS to ask for items by id or self::FIELD_TITLES by english wikipedia page
     * @param array $keys at most self::BATCH_SIZE item ids or page titles
     * @return string the url of the wbgetentities request
     */
    function url(string $field, array $keys): string
    {
        return self::API_URL . '&' . $field . '=' . rawurlencode(implode(self::KEY_SEPARATOR, $keys));
    }

    /**
     * @param string $answer the json text of a wbgetentities answer
     * @return array the english label and the english wikipedia page by item id e.g. ['Q395' => ['mathematics',
     *               'Mathematics']], without a page or an id that wikidata does not know
     */
    function items(string $answer): array
    {
        $result = [];
        $json = json_decode($answer, true);
        foreach ($json[self::ANSWER_ENTITIES] ?? [] as $entity) {
            if (!array_key_exists(self::ANSWER_MISSING, $entity) and array_key_exists(self::ANSWER_ID, $entity)) {
                $label = $entity[self::ANSWER_LABELS][self::LANGUAGE][self::ANSWER_VALUE] ?? '';
                $title = $entity[self::ANSWER_SITELINKS][self::SITE][self::ANSWER_TITLE] ?? '';
                $result[$entity[self::ANSWER_ID]] = [$label, $title];
            }
        }
        return $result;
    }

    /**
     * @param string $answer the json text of a wbgetentities answer
     * @return string the id that an error answer names e.g. a too big id, which fails the whole request, or ''
     */
    function error_id(string $answer): string
    {
        $json = json_decode($answer, true);
        return $json[self::ANSWER_ERROR][self::ANSWER_ID] ?? '';
    }

    /**
     * @param array $items the english label and page by item id (see items)
     * @return array the item id by the title of its english wikipedia page
     */
    function title_ids(array $items): array
    {
        $result = [];
        foreach ($items as $id => $itm) {
            if ($itm[self::ITM_TITLE] != '') {
                $result[$itm[self::ITM_TITLE]] = $id;
            }
        }
        return $result;
    }

    /**
     * @param string $answer the json text of a wikipedia query answer with redirects=1
     * @return array the title of the target page by the title of the redirect e.g. ['Mitochondrion' => 'Mitochondria']
     */
    function redirects(string $answer): array
    {
        $result = [];
        $json = json_decode($answer, true);
        foreach ($json[self::ANSWER_QUERY][self::ANSWER_REDIRECTS] ?? [] as $rdr) {
            $result[$rdr[self::ANSWER_FROM]] = $rdr[self::ANSWER_TO];
        }
        return $result;
    }

    /**
     * @param array $phr_refs the phrases with their wikidata refs and wikipedia slugs (see phrase_refs)
     * @param array $items the english label and page by item id of every ref and every page (see items)
     * @param array $redirects the target page title by redirect title (see redirects)
     * @return array a markdown list line per wikidata ref that is not the item of a wikipedia page of its phrase
     */
    function mismatches(array $phr_refs, array $items, array $redirects): array
    {
        $result = [];
        $title_ids = $this->title_ids($items);
        foreach ($phr_refs as [$file, $name, $ids, $slugs]) {
            $page_ids = [];
            foreach ($slugs as $slug) {
                $title = $this->title($slug);
                $page = $redirects[$title] ?? $title;
                $page_ids[$slug] = $title_ids[$page] ?? '';
            }
            foreach ($ids as $id) {
                if (!in_array($id, $page_ids)) {
                    $result[] = '- ' . $file . ': ' . $name . ': ' . $this->ref_text($id, $items)
                        . ' but ' . $this->pages_text($page_ids, $items);
                }
            }
        }
        return $result;
    }

    /**
     * @param string $id the external key of a wikidata ref e.g. Q167
     * @param array $items the english label and page by item id (see items)
     * @return string the id with its label and page e.g. "Q167 (pi, enwiki Pi)" or why it has none
     */
    private function ref_text(string $id, array $items): string
    {
        $result = $id . ' (' . self::NO_ITEM . ')';
        if (!$this->is_id($id)) {
            $result = $id . ' (' . self::NO_ID . ')';
        } elseif (array_key_exists($id, $items)) {
            $itm = $items[$id];
            $result = $id . ' (' . $itm[self::ITM_LABEL] . ', ' . self::SITE . ' ' . $itm[self::ITM_TITLE] . ')';
        }
        return $result;
    }

    /**
     * @param array $page_ids the item id by wikipedia slug, empty if the page has no item (see mismatches)
     * @param array $items the english label and page by item id (see items)
     * @return string the item of each wikipedia page e.g. 'enwiki "Mathematics" is Q395 (mathematics)'
     */
    private function pages_text(array $page_ids, array $items): string
    {
        $texts = [];
        foreach ($page_ids as $slug => $id) {
            $item_text = self::NO_ITEM;
            if ($id != '') {
                $item_text = $id . ' (' . $items[$id][self::ITM_LABEL] . ')';
            }
            $texts[] = self::SITE . ' "' . $slug . '" is ' . $item_text;
        }
        return implode(', ', $texts);
    }

    /**
     * @param array $lines the markdown list lines of the mismatches (see mismatches)
     * @return string the markdown report with the mismatches and the requests that have failed
     */
    function md(array $lines): string
    {
        $result = self::HEADER;
        if ($lines == []) {
            $result .= self::NO_MISMATCH . "\n";
        } else {
            $result .= implode("\n", $lines) . "\n";
        }
        if ($this->failures != []) {
            $result .= "\n" . implode("\n", $this->failures) . "\n";
        }
        return $result;
    }

    /**
     * ask wikidata in batches; an id that fails the whole batch is left out and the batch is asked again
     *
     * @param string $field self::FIELD_IDS to ask for items by id or self::FIELD_TITLES by english wikipedia page
     * @param array $keys the item ids or page titles
     * @return array the english label and page by item id (see items)
     */
    function fetch_items(string $field, array $keys): array
    {
        $result = [];
        $batches = array_chunk($keys, self::BATCH_SIZE);
        while ($batches != []) {
            $batch = array_shift($batches);
            $answer = $this->request($this->url($field, $batch));
            $err_id = $this->error_id($answer);
            if ($err_id != '' and in_array($err_id, $batch)) {
                // the left out id is listed as without item by mismatches
                $rest = array_values(array_diff($batch, [$err_id]));
                if ($rest != []) {
                    $batches[] = $rest;
                }
            } elseif ($answer == '' or $err_id != '') {
                $this->failures[] = '- request failed: ' . $field . ' ' . implode(self::KEY_SEPARATOR, $batch);
            } else {
                $result = $result + $this->items($answer);
            }
        }
        return $result;
    }

    /**
     * @param array $titles the english wikipedia page titles that have no wikidata item
     * @return array the title of the target page by the title of each redirect (see redirects)
     */
    function fetch_redirects(array $titles): array
    {
        $result = [];
        foreach (array_chunk($titles, self::BATCH_SIZE) as $batch) {
            $keys = rawurlencode(implode(self::KEY_SEPARATOR, $batch));
            $answer = $this->request(self::WIKIPEDIA_API_URL . '&' . self::FIELD_TITLES . '=' . $keys);
            $result = $result + $this->redirects($answer);
        }
        return $result;
    }

    /**
     * @param string $url the wbgetentities or wikipedia query request
     * @return string the json answer of wikidata or an empty string if wikidata has not answered
     */
    private function request(string $url): string
    {
        import_wikidata::request_clear();
        $answer = @file_get_contents($url, false, import_wikidata::request_context(import_wikidata::IMPORT_TIMEOUT));
        if ($answer === false) {
            $this->failures[] = '- ' . import_wikidata::request_failure() . ': ' . $url;
            $answer = '';
        }
        return $answer;
    }

}
