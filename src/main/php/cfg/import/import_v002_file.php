<?php

/*

    model/import/import_v002_file.php - import a data json of zukunft.com 0.0.2 with the names of 0.0.3
    ---------------------------------

    $ivn is the suggested var name

    0.0.2 has most names with a capital letter, e.g. "Country", and has a word where the base data has a triple, e.g.
    "South Africa", so before the import
    1. a name is changed to small letters, but not a proper name, a symbol or a name that exists in the database
    2. a word that is a triple in the database is replaced by this triple

    the data json is not changed, so that a second import has the same result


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

include_once paths::MODEL_IMPORT . 'import_file.php';
include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_PHRASE . 'phr_ids.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;

class import_v002_file extends import_file
{

    // the names of the database by the json section: the words, the formulas and the link of each triple by its name
    // and the names that no name must get by the change to small letters: the verbs, the formulas of other users and
    // the units, because e.g. the company "Siemens" is not the unit "siemens"
    const string TAKEN = 'taken';
    const array NO_NAMES = [
        json_fields::WORDS => [],
        json_fields::TRIPLES => [],
        json_fields::FORMULAS => [],
        self::TAKEN => [],
    ];
    // what has a proper name: "x is a country" shows that x is a proper name
    const array PROPER_KINDS = ['country', 'region', 'company', 'canton', 'city', 'brand', 'bank', 'banks', 'currency'];
    // the proper names of 0.0.2 that no "is a" triple shows
    const array PROPER_NAMES = ['Kraft Foods', 'Daimler', 'Meilen', 'Untere Bruech 125, CH-8706 Meilen', 'Rewe',
        'Unilever', 'Somalia', 'The Gambia', 'Kyrgyz Republic', "Cote d'Ivoire"];
    // "Macau" is the German name of the base word, which cannot be saved if another word has this name
    const array RENAMED = ['Macau' => 'Macao'];
    // the words of 0.0.2 that are triples in the later loaded data files, so they are added as this triple
    const array NEW_TRIPLES = [
        'South Sudan' => [
            json_fields::EX_FROM => 'south', json_fields::EX_VERB => 'of', json_fields::EX_TO => 'Sudan'],
        'sauce hollandaise' => [
            json_fields::EX_FROM => 'sauce', json_fields::EX_VERB => verbs::KIND_OF_NAME,
            json_fields::EX_TO => 'hollandaise'],
    ];
    // a part of a name with letters and numbers and a symbol part, which keeps its capital letters e.g. "GDP" or "K"
    const string NAME_PART = "/[\p{L}\p{N}']+/u";
    const string SYMBOL_PART = '/^.{1,2}$|.\p{Lu}/u';
    // a name in the expression of a formula
    const string EXPRESSION_NAME = '/"([^"]+)"/';


    /*
     * convert
     */

    /**
     * the data json with the names of 0.0.3
     *
     * @param string $filename the data json of a user e.g. zukunft_v0.0.2_data_timon.json
     * @param user $usr the user who has created the data in 0.0.2 and now imports it
     * @param user_message $msg to report a problem of the load of the existing names
     * @return string|false the changed json text or false if the file cannot be read
     */
    protected function json_text(string $filename, user $usr, user_message $msg): string|false
    {
        $result = parent::json_text($filename, $usr, $msg);
        $json = json_decode((string)$result, true);
        // a text with a double key is not changed, because the decode has dropped a key, which json_file reports
        if (is_array($json) and $this->has_unique_keys($filename, $result, new user_message($usr))) {
            $result = json_encode($this->converted_from_db($json, $usr, $msg), JSON_UNESCAPED_UNICODE);
        }
        return $result;
    }

    /**
     * @param array $json the decoded data json
     * @param user $usr the user who imports the data json
     * @param user_message $msg to report a problem of the load of the existing names
     * @return array the data json with the names of 0.0.3 based on the names of the database
     */
    function converted_from_db(array $json, user $usr, user_message $msg): array
    {
        // first the names and their parts, because an existing part e.g. "Planck" keeps its capital letter
        $names = [
            ...$this->section_names($json, json_fields::WORDS),
            ...$this->section_names($json, json_fields::TRIPLES),
            ...$this->section_names($json, json_fields::FORMULAS),
        ];
        preg_match_all(self::NAME_PART, implode(' ', $names), $parts);
        $db = $this->db_names([...$names, ...$parts[0], ...array_map(mb_strtolower(...), $parts[0])], $usr, $msg);
        // ... and then the names in small letters
        $small = array_map(fn(string $nam) => $this->small_letters($nam, $db), $names);
        $db_small = $this->db_names([...$small, ...array_values(self::RENAMED)], $usr, $msg);
        foreach ($db_small as $sec => $sec_names) {
            // by + for the triples, because their key is the name
            $db[$sec] = $sec == json_fields::TRIPLES ? $db[$sec] + $sec_names : array_merge($db[$sec], $sec_names);
        }
        return $this->converted($json, $db);
    }

    /**
     * @param array $json the decoded data json
     * @param array $db the names of the database by the keys of NO_NAMES
     * @return array the data json with the names of 0.0.3
     */
    function converted(array $json, array $db = self::NO_NAMES): array
    {
        // a word of the database stays a word (see existing_phrase)
        $db[json_fields::TRIPLES] += self::NEW_TRIPLES;
        $trp_names = array_keys($db[json_fields::TRIPLES]);
        $phr_names = array_merge($db[json_fields::WORDS], $trp_names);
        $wrd_names = $this->section_names($json, json_fields::WORDS);
        $giv_names = $this->section_names($json, json_fields::TRIPLES);
        $frm_names = $this->section_names($json, json_fields::FORMULAS);

        // a formula and a phrase must not have the same name
        $taken = array_merge($db[self::TAKEN], $db[json_fields::FORMULAS], $frm_names);
        $proper = $this->proper_names($json);
        $names = $this->new_names([...$wrd_names, ...$giv_names], [...$phr_names, ...$proper], $taken, $db);
        $trp_lst = [];
        foreach ($json[json_fields::TRIPLES] ?? [] as $trp) {
            $old_name = $this->triple_name($trp);
            if (array_key_exists(json_fields::EX_FROM, $trp)) {
                $trp[json_fields::EX_FROM] = $names[$trp[json_fields::EX_FROM]] ?? $trp[json_fields::EX_FROM];
            }
            if (array_key_exists(json_fields::EX_TO, $trp)) {
                $trp[json_fields::EX_TO] = $names[$trp[json_fields::EX_TO]] ?? $trp[json_fields::EX_TO];
            }
            if (array_key_exists(json_fields::NAME, $trp)) {
                $trp[json_fields::NAME] = $names[$old_name];
            }
            // a later triple or a value can use the generated name
            $names[$old_name] = $this->triple_name($trp);
            $trp_lst[] = $trp;
        }
        // each formula has also a word with its name, so at a second import the small name is only this word
        $other_names = array_diff($phr_names, $db[json_fields::FORMULAS]);
        $taken = array_merge($db[self::TAKEN], $other_names, array_values($names));
        $names += $this->new_names($frm_names, [...$db[json_fields::FORMULAS], ...$proper], $taken, $db);

        $result = $this->with_phrases($json, $names, $trp_lst, $db);
        $rename = fn(string $nam) => (string)($names[$nam] ?? $nam);
        foreach ($json[json_fields::FORMULAS] ?? [] as $key => $frm) {
            $frm[json_fields::NAME] = $rename($frm[json_fields::NAME]);
            $frm[json_fields::EXPRESSION] = preg_replace_callback(
                self::EXPRESSION_NAME, fn(array $prt) => '"' . $rename($prt[1]) . '"', $frm[json_fields::EXPRESSION]);
            if (array_key_exists(json_fields::ASSIGNED_WORD, $frm)) {
                $frm[json_fields::ASSIGNED_WORD] = $rename($frm[json_fields::ASSIGNED_WORD]);
            }
            if (array_key_exists(json_fields::ASSIGNED, $frm)) {
                $frm[json_fields::ASSIGNED] = array_map($rename, $frm[json_fields::ASSIGNED]);
            }
            $result[json_fields::FORMULAS][$key] = $frm;
        }
        foreach ($json[json_fields::VALUES] ?? [] as $key => $val) {
            $result[json_fields::VALUES][$key][json_fields::WORDS] = array_map($rename, $val[json_fields::WORDS]);
        }
        return $result;
    }

    /**
     * the words and triples of the data json, where a word that is only a triple in the database is replaced by this
     * triple with its from, verb and to, because the import needs the complete link of a triple
     *
     * @param array $json the decoded data json
     * @param array $names the new name by the old name
     * @param array $trp_lst the triples of the data json with the new names
     * @param array $db the names of the database by the keys of NO_NAMES
     * @return array the data json with the changed words and triples
     */
    private function with_phrases(array $json, array $names, array $trp_lst, array $db): array
    {
        $words = [];
        $triples = [];
        foreach ($json[json_fields::WORDS] ?? [] as $wrd) {
            $name = $names[$wrd[json_fields::NAME]];
            if ($name != $wrd[json_fields::NAME] and array_key_exists(json_fields::PLURAL, $wrd)) {
                $wrd[json_fields::PLURAL] = $this->small_letters($wrd[json_fields::PLURAL], $db);
            }
            $wrd[json_fields::NAME] = $name;
            // the link needs also the words and triples that it uses
            foreach ($this->existing_phrase($name, $db) as $nam => $phr) {
                // as a string, because the name of a year is a numeric key
                $is_wrd = ((string)$nam === $name);
                if ($is_wrd) {
                    // e.g. with the refs of the user
                    $phr = array_merge($wrd, $phr);
                }
                if (array_key_exists(json_fields::EX_TO, $phr)) {
                    $triples[$nam] = $phr;
                } elseif ($is_wrd or !array_key_exists($nam, $words)) {
                    $words[$nam] = $phr;
                }
            }
        }
        $json[json_fields::WORDS] = array_values($words);
        if ($triples != [] or $trp_lst != []) {
            $json[json_fields::TRIPLES] = [...array_values($triples), ...$trp_lst];
        }
        return $json;
    }

    /**
     * @param string $name the name of a word of the data json or of a part of an existing triple
     * @param array $db the names of the database by the keys of NO_NAMES
     * @return array the json entry of the phrase by its name and before it of each phrase that its link uses
     */
    private function existing_phrase(string $name, array $db): array
    {
        $result = [];
        $trp = $db[json_fields::TRIPLES][$name] ?? null;
        if ($trp == null or in_array($name, $db[json_fields::WORDS], true)) {
            $result[$name] = [json_fields::NAME => $name];
        } else {
            // a unit triple e.g. "per kWh" has no from
            foreach ([json_fields::EX_FROM, json_fields::EX_TO] as $side) {
                if (array_key_exists($side, $trp)) {
                    // by + because the name of a year is a numeric key
                    $result += $this->existing_phrase($trp[$side], $db);
                }
            }
            // a generated name is no given name
            $result[$name] = $this->triple_name($trp) == $name ? $trp : [json_fields::NAME => $name] + $trp;
        }
        return $result;
    }


    /*
     * names
     */

    /**
     * @param array $names the names of the data json
     * @param array $keep the names that are not changed, because they exist in the database or are proper names
     * @param array $taken the names that no changed name can have
     * @param array $db the names of the database by the keys of NO_NAMES
     * @return array the new name by the old name, which is the old name if it cannot be changed
     */
    private function new_names(array $names, array $keep, array $taken, array $db): array
    {
        $keep = array_flip($keep);
        $taken = array_flip($taken);
        // two names that differ only in the case are two phrases
        $counts = array_count_values(array_map(mb_strtolower(...), $names));
        $result = [];
        foreach ($names as $name) {
            $new_name = $name;
            if (array_key_exists($name, self::RENAMED)) {
                $new_name = self::RENAMED[$name];
            } elseif (!array_key_exists($name, $keep) and $counts[mb_strtolower($name)] == 1) {
                $new_name = $this->small_letters($name, $db);
            }
            $result[$name] = array_key_exists($new_name, $taken) ? $name : $new_name;
        }
        return $result;
    }

    /**
     * @param string $name a name of 0.0.2 e.g. "GDP per Capita" or "Planck constant"
     * @param array $db the names of the database by the keys of NO_NAMES
     * @return string the name in small letters without a change of a symbol or of a proper name that the database has
     */
    private function small_letters(string $name, array $db): string
    {
        $small_part = function (array $prt) use ($db): string {
            $small = mb_strtolower($prt[0]);
            $is_proper = (in_array($prt[0], $db[json_fields::WORDS], true)
                and !in_array($small, $db[json_fields::WORDS], true));
            return ($is_proper or preg_match(self::SYMBOL_PART, $prt[0])) ? $prt[0] : $small;
        };
        return preg_replace_callback(self::NAME_PART, $small_part, $name);
    }

    /**
     * @param array $json the decoded data json
     * @return array the names that keep their capital letters e.g. "Peru", because of "Peru is a Country"
     */
    private function proper_names(array $json): array
    {
        $result = [...self::PROPER_NAMES, ...array_values(self::RENAMED)];
        foreach ($json[json_fields::TRIPLES] ?? [] as $trp) {
            if ($trp[json_fields::EX_VERB] == verbs::IS_NAME
                and in_array(mb_strtolower($trp[json_fields::EX_TO]), self::PROPER_KINDS, true)) {
                $result[] = $trp[json_fields::EX_FROM];
            }
        }
        return $result;
    }

    /**
     * @param array $trp a triple of the data json
     * @return string the given name or the generated name like triple::generate_name
     */
    private function triple_name(array $trp): string
    {
        $from = $trp[json_fields::EX_FROM] ?? '';
        $to = $trp[json_fields::EX_TO];
        $result = $from . ' ' . $trp[json_fields::EX_VERB] . ' ' . $to;
        if ($trp[json_fields::EX_VERB] == verbs::IS_NAME) {
            $result = $from . ' (' . $to . ')';
        }
        return $trp[json_fields::NAME] ?? $result;
    }

    /**
     * @param array $json the decoded data json
     * @param string $sec the json section e.g. json_fields::WORDS
     * @return array the names of the objects of the section, of the triples only the given names
     */
    private function section_names(array $json, string $sec): array
    {
        return array_column($json[$sec] ?? [], json_fields::NAME);
    }


    /*
     * load
     */

    /**
     * @param array $names the names to search in the database
     * @param user $usr the user who imports the data json
     * @param user_message $msg to report a problem of the load
     * @return array the names that exist in the database by the keys of NO_NAMES
     */
    private function db_names(array $names, user $usr, user_message $msg): array
    {
        global $sys;

        $names = array_values(array_unique($names));
        $result = self::NO_NAMES;
        foreach ($sys->typ_lst->vrb->lst() as $vrb) {
            $result[self::TAKEN][] = $vrb->name();
        }
        $wrd_lst = new word_list($usr);
        $wrd_lst->load_by_names($names, $msg);
        foreach ($wrd_lst->lst() as $wrd) {
            $result[json_fields::WORDS][] = $wrd->name();
            if ($wrd->is_measure()) {
                $result[self::TAKEN][] = $wrd->name();
            }
        }
        $frm_lst = new formula_list($usr);
        $frm_lst->load_by_names($names, $msg);
        foreach ($frm_lst->lst() as $frm) {
            $result[json_fields::FORMULAS][] = $frm->name();
            // the formula of another user with the same small name can have another expression, but the own formula is
            // from a previous import
            if ($frm->owner_id() != $usr->id()) {
                $result[self::TAKEN][] = $frm->name();
            }
        }
        $result[json_fields::TRIPLES] = $this->db_triples($names, $usr, $msg);
        return $result;
    }

    /**
     * @param array $names the names to search in the database
     * @param user $usr the user who imports the data json
     * @param user_message $msg to report a problem of the load
     * @return array the from, verb and to of each existing triple by its name, also of the triples that they use
     */
    private function db_triples(array $names, user $usr, user_message $msg): array
    {
        $result = [];
        while ($names != []) {
            $trp_lst = new triple_list($usr);
            $trp_lst->load_by_names($names, $msg);
            $ids = [];
            foreach ($trp_lst->lst() as $trp) {
                array_push($ids, $trp->from_id(), $trp->to_id());
            }
            $phr_lst = new phrase_list($usr);
            $phr_lst->load_by_ids(new phr_ids(array_values(array_unique(array_filter($ids)))), $msg);
            $phr_names = [];
            $names = [];
            foreach ($phr_lst->lst() as $phr) {
                $phr_names[$phr->id()] = $phr->name();
                // the next loop loads the triples that are not yet loaded
                if (!$phr->is_word() and !array_key_exists($phr->name(), $result)) {
                    $names[] = $phr->name();
                }
            }
            foreach ($trp_lst->lst() as $trp) {
                $result[$trp->name()] = array_filter([
                    json_fields::EX_FROM => $phr_names[$trp->from_id()] ?? '',
                    json_fields::EX_VERB => $trp->get_verb_name(),
                    json_fields::EX_TO => $phr_names[$trp->to_id()] ?? ''
                ], fn(string $nam) => $nam != '');
            }
            $names = array_values(array_diff($names, array_map(strval(...), array_keys($result))));
        }
        return $result;
    }

}
