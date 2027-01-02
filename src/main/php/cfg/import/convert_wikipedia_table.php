<?php

/*

    model/import/convert_wikipedia_table.php - convert a wikipedia table to a
    --------------------------------------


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

    Copyright (c) 1995-2024 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\cfg\import;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_IMPORT . 'known_phrases.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'ref_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use DateTime;
use DateTimeInterface;

class convert_wikipedia_table
{

    const string KEY_TABLE_NAME = 'table_name';

    const string TABLE_START = '{| class=';
    const string TABLE_END = '|}';
    const string CLASS_NAME = '"wikitable';

    const string ROW_END = "\n";
    const string ROW_MAKER = '|-';
    const string COL_MAKER_HEADER = '!';
    const string COL_MAKER = '|';
    const string COL_MAKER_INNER = '||';
    const string NUMBER_MAKER = "'''";
    const string LINK_MAKER = "{{";
    const string LINK_FLAGDECO = "flagdeco";
    const string LINK_MONO = "mono";
    const string LINK_SORT = "sort";
    const string LINK_STYLE = "style=";
    const string LINK_MAKER_END = "}}";
    const string LINK_LONG_MAKER = "[[";
    const string LINK_LONG_MAKER_END = "]]";
    const string ITEM_IGNORE_MAKER = "rowspan";
    // a cell that fills its column also in the rows below it e.g. rowspan="2", because these rows do not repeat it
    const string ROWSPAN = '/' . self::ITEM_IGNORE_MAKER . '\s*=\s*"?(\d+)/';
    // the flag templates of wikipedia whose name is no ISO 3166 code e.g. {{ETM}} of Timor-Leste, with the ISO code
    const array FLAG_TO_ISO = ['ETM' => 'TLS'];
    const string SORT_MAKER = "sort";
    // a column name that ends with a year or a range of years in round brackets e.g. "Growth rate (2019–2022)", whose
    // years are phrases of their own (split_name)
    const string YEARS_IN_BRACKETS = '/^(.*\S)\s*\((\d{4})(?:\s*[–-]\s*(\d{4}))?\)$/u';
    // the char between the words of a column name, at which header_phrases splits it into the phrases of the main data
    const string WORD_SEPARATOR = ' ';
    // the mark of a footnote of the wikipedia table at the end of a cell e.g. "Total[lower-alpha 2]", which is no part
    // of the name
    const string FOOTNOTE = '/\s*\[lower-alpha \d+\]$/u';
    // the key of wikitable2json for the wikipedia page that a cell links to e.g. {"link": "Bolivia"}
    const string WIKI_LINK = 'link';

    /**
     * convert a wikipedia table to a zukunft.com json string
     * TODO Prio 2 review and move the parameters to a more general context
     *
     * @param string $wiki_tbl wth the wikipedia table
     * @param user $usr the user how has initiated the conversion
     * @param string $timestamp
     * @param array $context a list of phrases that describes the context of the table
     * @param string $row_name_in
     * @param int $col_of_row_name the position of the column with the row name, counted like the header e.g. 2 for the country after the region and the rank
     * @param string $col_name_in
     * @param string $col_type
     * @param int $col_start the position of the last header column before the value columns e.g. 3 for the regime type
     * @param array $source the source of every value of the table with its name, description and url, or empty if none is known
     * @return string
     */
    function convert(
        string $wiki_tbl,
        user   $usr,
        string $timestamp,
        array  $context,
        string $row_name_in,
        int    $col_of_row_name,
        string $col_name_in,
        string $col_type,
        int    $col_start,
        array  $source = []
    ): string
    {
        $table = $this->wikipedia_table_to_array($wiki_tbl);

        // init json vars
        $word_list = []; // list of simple words where only the name is added / checked
        $words = []; // list of more complex words where more than the name should be imported

        $col_names = $table[0];
        $rows = $table[1];

        // map the table to a json
        $word_list[] = $row_name_in;
        $word_list[] = $col_name_in;
        // the context phrases are used by every value of the table, so they must be defined in
        // the same import file, because the import resolves the phrases of a value only from the
        // file and a value with an unknown phrase gets no group id (see docs/llm/json_structure.md)
        foreach ($context as $context_name) {
            $word_list[] = $context_name;
        }
        foreach ($rows as $row) {
            $word_list[] = $row[$col_of_row_name];
        }
        $i = 0;
        // a header is a typed word e.g. the year 2006 and never the phrases of convert_wiki_json (header_phrases),
        // because a value list keys each number by one phrase
        foreach ($col_names as $col_name) {
            if ($i > $col_start) {
                $word = [];
                $word[json_fields::NAME] = $col_name;
                $word[json_fields::TYPE_NAME] = $col_type;
                $words[] = $word;
            }
            $i++;
        }
        $val_list = [];
        foreach ($rows as $row_in) {
            $val_row = [];
            $context_row = $context;
            $context_row[] = $row_in[$col_of_row_name];
            $val_row[json_fields::CONTEXT] = $context_row;
            if ($source != []) {
                $val_row[json_fields::SOURCE_NAME] = $source[json_fields::NAME];
            }
            $i = 0;
            $val_row_items = [];
            foreach ($row_in as $item) {
                if ($i > $col_start) {
                    $val_row_items[$col_names[$i]] = $item;
                }
                $i++;
            }
            $val_row[json_fields::VALUES] = $val_row_items;
            $val_list[] = $val_row;
        }

        // build the json with the phrases of the main data
        [$word_list, $triples] = $this->with_known_phrases($word_list, []);
        $json = $this->header($usr, $timestamp);
        $json[json_fields::SELECTION] = $context;
        $json[json_fields::WORD_LIST] = $word_list;
        $json[json_fields::WORDS] = $words;
        if ($triples != []) {
            $json[json_fields::TRIPLES] = $triples;
        }
        if ($source != []) {
            $json[json_fields::SOURCES] = [$source];
        }
        $json[json_fields::VALUE_LIST] = $val_list;

        return json_encode($json);
    }

    /**
     * convert a wikitable2json to a zukunft.com json
     * based on wikitable2json
     * TODO Prio 2 use it to compare wikipedia table with wikidata and report the differences
     * TODO Prio 2 base all assumptions on the given context
     *
     * a column name with years in brackets is split into its name and the years (split_name), e.g. "Growth rate
     * (2019–2022)" to "Growth rate", "2019" and "2022", so that the values of the column have the years as phrases;
     * the name is the phrases of the main data that it consists of (header_phrases), e.g. "growth rate"
     *
     * @param string $wiki_json wth the wikipedia table
     * @param user_message $msg with the user how has initiated the conversion
     * @param string $timestamp the timestamp of the import
     * @param int $table_nbr position of the table that should be converted
     * @param string $context a json string with a phrase list for the import context
     * @param array $context_array a list of phrases that describes the context of the table
     * @param string $row_name_wiki column name used to select the row name
     * @param string $row_name_out name for the row entry in the target json
     * @param string $col_name_wiki column name used to select the row name
     * @param string $col_name_out
     * @param array $source the source of every value of the table with its name, description and url, or empty if none is known
     * @return string
     */
    function convert_wiki_json(
        string       $wiki_json,
        user_message $msg,
        string       $timestamp,
        string       $context = '',
        array        $context_array = [],
        array        $exclude_col_names_in = [],
        int          $table_nbr = 0,
        string       $row_name_wiki = '',
        string       $row_name_out = '',
        string       $col_name_wiki = '',
        string       $col_name_out = '',
        array        $source = []
    ): string
    {
        // create context for assumptions
        $list_of_symbols = []; // if a row contains a symbol and a name they are usually linked
        $rank_names = []; // list of phrase names that indicate a columns that contains a rank with should not be included in the result
        $ignore_names = []; // list of phrase names that indicate a columns should not be included in the result
        $phr_lst = new phrase_list($msg->usr);
        if ($context != '') {
            $context_json = json_decode($context, true);
            if (is_array($context_json)) {
                $phr_lst->import_context($context_json, $msg);
                $list_of_symbols = $phr_lst->get_names_by_type(phrase_types::SYMBOL);
                $rank_names = $phr_lst->get_names_by_type(phrase_types::RANK);
                $ignore_names = $phr_lst->get_names_by_type(phrase_types::IGNORE);
            } else {
                log_err_msg('Invalid context JSON in wikipedia table converter', $msg);
            }
        }
        $exclude_col_names = array_merge($rank_names, $ignore_names);


        $wiki_json = json_decode($wiki_json, true);

        // prepare the result
        $json = $this->header($msg->usr, $timestamp);
        $word_lst = [];
        $triples = [];
        $values = [];

        // usually the first column of a table contains the "key"
        $id_column = null;

        // add the context to the result
        foreach ($context_array as $context_name) {
            $word_lst[] = $context_name;
        }

        // TODO Prio 2 remove: special cases to be deprecated
        if ($col_name_out == '') {
            $col_name_out = $col_name_wiki;
        }
        if ($col_name_out != '') {
            $word_lst[] = $context_array[1] . ' ' . $col_name_out;
        }
        if ($row_name_out != '') {
            $word_lst[] = $row_name_out;
        }

        // select the target table
        $wiki_table = $this->without_footnotes($wiki_json[$table_nbr]);

        // get the header row
        $header_row = array_shift($wiki_table);

        // select the columns to convert, each by its name without the years in brackets, by the phrases of the main
        // data of that name and with the years as words
        $col_names = [];
        $col_phrases = [];
        $col_years = [];
        $col_positions = [];
        $i = 0;
        foreach ($header_row as $col_name) {
            if (!in_array($col_name, $exclude_col_names)) {
                [$name, $years] = $this->split_name($col_name);
                $phrases = $this->header_phrases($name);
                // the row name column is named by the row entry of the target json e.g. "country"
                if ($row_name_out != '' and $col_name == $row_name_wiki) {
                    $phrases = [$row_name_out];
                }
                $word_lst = [...$word_lst, ...$phrases];
                foreach ($years as $year) {
                    $word_lst[] = [$year, [json_fields::TYPE_NAME => phrase_types::TIME]];
                }
                $col_names[$i] = $name;
                $col_phrases[$i] = $phrases;
                $col_years[$i] = $years;
                $col_positions[] = $i;
                // strict, because the first column has the position 0, which equals null
                if ($id_column === null) {
                    $id_column = $i;
                }
            }
            $i++;
        }

        $pos_row = array_search($row_name_wiki, $header_row);
        $pos_col = array_search($col_name_wiki, $header_row);

        // write the words from the rows
        foreach ($wiki_table as $wiki_row) {
            $row_key = '';
            for ($i = 0; $i < count($wiki_row); $i++) {
                if ($i === $id_column) {
                    $row_key = $wiki_row[$i];
                }
            }
            for ($i = 0; $i < count($wiki_row); $i++) {
                if (in_array($i, $col_positions)) {
                    if ($this->is_value($wiki_row[$i])) {
                        $value = [];
                        $val_words = [];
                        $val_words[] = $row_key;
                        $val_words = [...$val_words, ...$col_phrases[$i], ...$col_years[$i]];
                        if ($this->get_value_words($wiki_row[$i]) != null) {
                            $val_words[] = $this->get_value_words($wiki_row[$i]);
                        }
                        $value[json_fields::WORDS] = $val_words;
                        $value[json_fields::NUMBER] = $this->get_value($wiki_row[$i]);
                        if ($source != []) {
                            $value[json_fields::SOURCE_NAME] = $source[json_fields::NAME];
                        }
                        $values[] = $value;
                    } else {
                        $word_entry = $wiki_row[$i];
                        $word_lst[] = $word_entry;
                    }
                }
            }
        }

        // get the triples
        foreach ($wiki_table as $wiki_row) {

            // remember the row key
            $row_key = '';
            for ($i = 0; $i < count($wiki_row); $i++) {
                if ($i === $id_column) {
                    $row_key = $wiki_row[$i];
                    if (is_array($row_key)) {
                        $row_key = $row_key[0];
                    }
                }
            }

            if ($col_name_out == '') {
                for ($i = 0; $i < count($wiki_row); $i++) {

                    // create a triple only for the selected columns
                    if (in_array($i, $col_positions)) {
                        $phr_name = $wiki_row[$i];
                        if (is_array($phr_name)) {
                            $phr_name = $phr_name[0];
                        }
                        if (!$this->is_value($phr_name)) {
                            // assume that the row name has an "is a" relation to the column name
                            $trp = [];
                            $trp[json_fields::EX_FROM] = $phr_name;
                            $trp[json_fields::EX_VERB] = verbs::IS_NAME;
                            if ($row_name_out != '') {
                                $trp[json_fields::EX_TO] = $row_name_out;
                            } else {
                                $trp[json_fields::EX_TO] = $this->column_type($col_phrases[$i], $col_names[$i]);
                            }
                            $triples = $this->with_triple($triples, $trp);

                            // create other assumed relations
                            if (in_array($col_names[$i], $list_of_symbols)) {
                                $trp = [];
                                $trp[json_fields::EX_FROM] = $phr_name;
                                $trp[json_fields::EX_VERB] = verbs::SYMBOL_NAME;
                                $trp[json_fields::EX_TO] = $row_key;
                                $triples = $this->with_triple($triples, $trp);
                            }
                        }
                    }
                }
            }

            // TODO Prio 2 remove: special cases to be deprecated
            if ($col_name_out != '') {
                $trp = [];
                $row_key = $wiki_row[$pos_row];
                if (is_array($row_key)) {
                    $row_key = $row_key[0];
                }
                $trp[json_fields::EX_FROM] = $row_key;
                $trp[json_fields::EX_VERB] = verbs::IS_NAME;
                $trp[json_fields::EX_TO] = $row_name_out;
                $triples = $this->with_triple($triples, $trp);

                $trp = [];
                $trp[json_fields::EX_FROM] = $wiki_row[$pos_col];
                $trp[json_fields::EX_VERB] = verbs::IS_NAME;
                $trp[json_fields::EX_TO] = $context_array[1] . ' ' . $col_name_out;
                $triples = $this->with_triple($triples, $trp);

                $trp = [];
                $trp[json_fields::EX_FROM] = $wiki_row[$pos_col];
                $trp[json_fields::EX_VERB] = verbs::SYMBOL_NAME;
                $trp[json_fields::EX_TO] = $row_key;
                $triples = $this->with_triple($triples, $trp);
            }

        }

        // a header of several phrases is a word only if a name of its column is "is a" of it (column_type)
        $word_lst = [...$word_lst, ...array_column($triples, json_fields::EX_TO)];

        // create the json based on the word list with the phrases of the main data
        [$word_lst, $triples] = $this->with_known_phrases($word_lst, $triples);
        $words = $this->word_names_to_array($word_lst);

        if (count($words) > 0) {
            $json[json_fields::WORDS] = $words;
        }
        if (count($triples) > 0) {
            $json[json_fields::TRIPLES] = $triples;
        }
        if ($source != [] and count($values) > 0) {
            $json[json_fields::SOURCES] = [$source];
        }
        if (count($values) > 0) {
            $json[json_fields::VALUES] = $values;
        }
        return json_encode($json);
    }

    /**
     * @param array $wiki_table the rows of a wikitable2json table, each cell a text or an array with the text first
     * @return array the same rows with the footnote mark removed from each text e.g. "Total" of "Total[lower-alpha 2]",
     *               so that the words, the triples and the values name the same phrase
     */
    private function without_footnotes(array $wiki_table): array
    {
        foreach ($wiki_table as $row_pos => $wiki_row) {
            foreach ($wiki_row as $col_pos => $cell) {
                if (is_array($cell)) {
                    if (is_string($cell[0] ?? null)) {
                        $wiki_table[$row_pos][$col_pos][0] = preg_replace(self::FOOTNOTE, '', $cell[0]);
                    }
                } elseif (is_string($cell)) {
                    $wiki_table[$row_pos][$col_pos] = preg_replace(self::FOOTNOTE, '', $cell);
                }
            }
        }
        return $wiki_table;
    }

    /**
     * @param array $triples the triples of the table so far
     * @param array $trp a triple of a row e.g. {CHF is symbol for Swiss franc}
     * @return array the triples with the new one, which is left out if a part is empty, if it links a phrase to
     *               itself e.g. {Total is symbol for Total} or if the table has the same link already e.g. because the
     *               ISO code and the symbol of the Swiss franc are both CHF
     */
    private function with_triple(array $triples, array $trp): array
    {
        $from = $trp[json_fields::EX_FROM];
        $to = $trp[json_fields::EX_TO];
        if ($from != '' and $to != '' and $from !== $to and !in_array($trp, $triples, true)) {
            $triples[] = $trp;
        }
        return $triples;
    }

    /**
     * @param string|array $col_name the name of a column of the table e.g. "Growth rate (2019–2022)"
     * @return array the name without the years in brackets e.g. "Growth rate" and the years e.g. ["2019", "2022"]; a
     *               name with another text in brackets e.g. "English short name (using title case)" stays as it is,
     *               because only a year is a phrase of its own
     */
    private function split_name(string|array $col_name): array
    {
        $result = [$col_name, []];
        if (is_string($col_name) and preg_match(self::YEARS_IN_BRACKETS, $col_name, $found)) {
            $years = [$found[2]];
            if (($found[3] ?? '') != '') {
                $years[] = $found[3];
            }
            $result = [$found[1], $years];
        }
        return $result;
    }

    /**
     * @param string|array $name the name of a column without the years e.g. "Proportion of daily volume April 2019"
     * @return array the phrases of the main data that the name consists of e.g. "proportion of daily volume" and
     *               "April 2019" (known_parts), or else the name as it is, because a name with an unknown part is no
     *               composition of known phrases
     */
    private function header_phrases(string|array $name): array
    {
        $result = [$name];
        if (is_string($name)) {
            $parts = $this->known_parts(known_phrases::main_data(), explode(self::WORD_SEPARATOR, $name));
            if ($parts !== null) {
                $result = $parts;
            }
        }
        return $result;
    }

    /**
     * @param known_phrases $knw the phrases of the main data
     * @param array $tokens the parts of a name between the spaces e.g. "Proportion", "of", "daily", "volume", "April"
     * @return array|null the names of the main data of the known phrases that the tokens consist of in their order, the
     *                    longest known phrase first e.g. "growth rate" for "Growth" and "rate", an empty array for no
     *                    token, or null if a token is part of no known phrase
     */
    private function known_parts(known_phrases $knw, array $tokens): ?array
    {
        $result = null;
        if ($tokens == []) {
            $result = [];
        }
        $len = count($tokens);
        while ($result === null and $len > 0) {
            $part = implode(self::WORD_SEPARATOR, array_slice($tokens, 0, $len));
            if ($knw->has($part)) {
                $rest = $this->known_parts($knw, array_slice($tokens, $len));
                if ($rest !== null) {
                    $result = [$knw->name_of($part), ...$rest];
                }
            }
            $len--;
        }
        return $result;
    }

    /**
     * @param array $phrases the phrases of a column header (header_phrases)
     * @param string|array $name the column header without the years
     * @return string|array the one phrase that a name of the column is "is a" of: the phrase of the header, or the
     *                      header as the table writes it, if it consists of several phrases
     */
    private function column_type(array $phrases, string|array $name): string|array
    {
        $result = $name;
        if (count($phrases) == 1) {
            $result = $phrases[0];
        }
        return $result;
    }

    /**
     * use the phrases of the main data (known_phrases): a name of the table that the main data defines as a triple
     * e.g. "South Africa" is declared as that triple before the triples of the table, and a triple of the table with
     * the link of the main data gets its name e.g. "ETH (Ethiopia)"
     *
     * @param array $word_lst the names of the words of the table e.g. "South Africa"
     * @param array $triples the triples of the table e.g. {South Africa is a country}
     * @return array the names of the words and the triples of the table with the phrases of the main data
     */
    private function with_known_phrases(array $word_lst, array $triples): array
    {
        $knw = known_phrases::main_data();
        $words = [];
        $known_wrd = [];
        $known_trp = [];
        foreach ($word_lst as $entry) {
            $trp = $this->known_triple($knw, $entry);
            if ($trp == []) {
                $words[] = $entry;
            } else {
                $knw->declare($trp, $known_wrd, $known_trp);
            }
        }
        foreach ($triples as $pos => $trp) {
            $name = $this->known_link_name($knw, $trp);
            if ($name != '') {
                $triples[$pos] = [json_fields::NAME => $name] + $trp;
            }
        }
        return [array_merge($words, array_column($known_wrd, json_fields::NAME)), array_merge($known_trp, $triples)];
    }

    /**
     * @param known_phrases $knw the phrases of the main data
     * @param string|array $entry a name of the word list e.g. "South Africa" or a name with its type
     * @return array the triple of the main data with exactly this name, because the values of the table name the
     *               phrase as the table writes it
     */
    private function known_triple(known_phrases $knw, string|array $entry): array
    {
        $result = [];
        if (is_string($entry) and $knw->name_of($entry) == $entry) {
            $result = $knw->triple($entry);
        }
        return $result;
    }

    /**
     * @param known_phrases $knw the phrases of the main data
     * @param array $trp a triple of the table without a name e.g. {ETH is symbol for Ethiopia}
     * @return string the name that the main data gives the link of the triple e.g. "ETH (Ethiopia)" or an empty string
     */
    private function known_link_name(known_phrases $knw, array $trp): string
    {
        $from = $trp[json_fields::EX_FROM];
        $to = $trp[json_fields::EX_TO];
        $result = '';
        if (is_string($from) and is_string($to)) {
            $result = $knw->triple_name($from, $trp[json_fields::EX_VERB], $to);
        }
        return $result;
    }

    /**
     * create array for the json based on the word list
     * @param array $word_lst
     * @return array
     */
    private function word_names_to_array(array $word_lst): array
    {
        $words = [];
        $words_in_list = [];

        foreach ($word_lst as $word_entry) {
            $word_name = '';
            $word = [];
            if (is_array($word_entry)) {
                foreach ($word_entry as $word_part) {
                    if (is_array($word_part)) {
                        foreach ($word_part as $key => $word_part_par) {
                            if ($key == self::WIKI_LINK) {
                                // the page that the cell links to is the wikipedia reference of the word
                                $word[json_fields::REFS] = [[
                                    json_fields::NAME => str_replace(' ', '_', $word_part_par),
                                    json_fields::TYPE_NAME => ref_types::WIKIPEDIA,
                                ]];
                            } else {
                                $word[$key] = $word_part_par;
                            }
                        }
                    } else {
                        $word_name = $word_part;
                        $word[json_fields::NAME] = $word_name;
                    }
                }
            } else {
                if ($word_entry != '') {
                    if (!in_array($word_entry, $words_in_list)) {
                        $word_name = $word_entry;
                        $word[json_fields::NAME] = $word_name;
                    }
                }
            }
            if ($word_name != '') {
                if (!in_array($word_name, $words_in_list)) {
                    $words[] = $word;
                    $words_in_list[] = $word_name;
                }
            }
        }
        return $words;
    }

    /**
     * @param string|array $cell_text the text of a table cell
     * @return bool
     */
    private function is_value(string|array $cell_text): bool
    {
        if (is_array($cell_text)) {
            return false;
        } else {
            // remove percent symbol
            // TODO Prio 2 base this on the ontology / context
            $cell_text = str_replace('%', '', $cell_text);
            if (is_numeric($cell_text)) {
                return true;
            } else {
                return false;
            }
        }
    }

    /**
     * @param string|array $cell_text the text of a table cell
     * @return array|null
     */
    private function get_value_words(string|array $cell_text): array|null
    {
        if (is_array($cell_text)) {
            return null;
        } else {
            // remove percent symbol
            // TODO Prio 2 base this on the ontology / context
            if ($cell_text == '%') {
                $word = [];
                $word[json_fields::NAME] = '%';
                return $word;
            } else {
                return null;
            }
        }
    }

    /**
     * @param string|array $cell_text the text of a table cell
     * @return float|null
     */
    private function get_value(string|array $cell_text): ?float
    {
        if (is_array($cell_text)) {
            return null;
        } else {
            // remove percent symbol
            // TODO Prio 2 base this on the ontology / context
            $cell_text = str_replace('%', '', $cell_text);
            if (is_numeric($cell_text)) {
                return floatval($cell_text);
            } else {
                return null;
            }
        }
    }

    /**
     * convert a wikipedia table into an array
     * - the first array are the column headlines
     * - and the following arrays are the rows
     *   - each cell can be a string with the written value
     *   - or an array where the written value is the first entry
     *     and the
     *
     * @param string $wiki_tbl the wikipedia table as a string
     * @return array the array where the first entry is the column names and the second an array of the table rows
     */
    private function wikipedia_table_to_array(string $wiki_tbl): array
    {
        $lib = new library();
        $col_names = [];
        $rows = [];
        $row_in = [];
        $tbl_str = $lib->str_right_of($wiki_tbl, self::TABLE_START . self::CLASS_NAME);
        if ($tbl_str != '') {
            $tbl_str = $lib->str_left_of($tbl_str, self::TABLE_END);
            if ($tbl_str != '') {

                // jump over the style to the first header row
                while ($tbl_str !== '' and substr($tbl_str, 0, 1) != self::COL_MAKER_HEADER) {
                    $tbl_str = $lib->str_right_of($tbl_str, self::ROW_END);
                }

                // get the column names
                while (substr($tbl_str, 0, 1) == self::COL_MAKER_HEADER) {
                    $col_name = $lib->str_right_of($tbl_str, self::COL_MAKER_HEADER);
                    $col_name = $lib->str_left_of($col_name, self::ROW_END);
                    $col_name = $this->wikipedia_cell_to_string_or_array($col_name);
                    $col_names[] = $col_name;
                    $tbl_str = $lib->str_right_of($tbl_str, self::ROW_END);
                }

                // get the data rows, each cell at the position of its column in the header
                $spans = [];
                while ($tbl_str != '') {
                    $data_row = $lib->str_left_of($tbl_str, self::ROW_END);
                    if ($data_row == self::ROW_MAKER) {
                        // new row
                        if (count($row_in) > 0) {
                            $rows[] = $this->with_spanned_cells($row_in, $spans);
                            $row_in = [];
                        }
                        $tbl_str = $lib->str_right_of($tbl_str, self::ROW_END);
                    }
                    while (str_starts_with($tbl_str, self::COL_MAKER)
                        and !str_starts_with($tbl_str, self::ROW_MAKER)) {
                        $row_entry = $lib->str_left_of($tbl_str, self::ROW_END);
                        $row_entry = $lib->str_right_of($row_entry, self::COL_MAKER);
                        if (str_contains($row_entry, self::COL_MAKER_INNER)) {
                            $row_remaining = $row_entry;
                            while (str_contains($row_remaining, self::COL_MAKER_INNER)) {
                                $cell = $lib->str_left_of($row_remaining, self::COL_MAKER_INNER);
                                $row_in = $this->add_cell($row_in, $cell, $spans);
                                $row_remaining = $lib->str_right_of($row_remaining, self::COL_MAKER_INNER);
                            }
                            $row_in = $this->add_cell($row_in, $row_remaining, $spans);
                        } else {
                            $row_in = $this->add_cell($row_in, $row_entry, $spans);
                        }
                        $tbl_str = $lib->str_right_of($tbl_str, self::ROW_END);
                    }
                }
                // last row
                if (count($row_in) > 0) {
                    $rows[] = $this->with_spanned_cells($row_in, $spans);
                }
            }
        }
        $table = [];
        $table[] = $col_names;
        $table[] = $rows;

        return $table;
    }

    /**
     * add a cell to a row after the cells that a rowspan cell of a row above fills
     *
     * @param array $row_in the cells of the row so far
     * @param string $cell_text the wikipedia text of the cell e.g. style="text-align:left;" rowspan="2"| North America
     * @param array $spans the rowspan cells by their column position, each with the number of rows below that it still fills
     * @return array the cells of the row with the new cell, which is left out if it has no text
     */
    private function add_cell(array $row_in, string $cell_text, array &$spans): array
    {
        $row_in = $this->with_spanned_cells($row_in, $spans);
        $cell = $this->wikipedia_cell_to_string_or_array($cell_text);
        if ($cell != '') {
            $rows_below = $this->rows_below($cell_text);
            if ($rows_below > 0) {
                $spans[count($row_in)] = [$cell, $rows_below];
            }
            $row_in[] = $cell;
        }
        return $row_in;
    }

    /**
     * @param array $row_in the cells of the row so far
     * @param array $spans the rowspan cells by their column position, each with the number of rows below that it still fills
     * @return array the row with the rowspan cells of the rows above that fill the next columns
     */
    private function with_spanned_cells(array $row_in, array &$spans): array
    {
        $pos = count($row_in);
        while (key_exists($pos, $spans)) {
            $row_in[] = $spans[$pos][0];
            $spans[$pos][1]--;
            if ($spans[$pos][1] == 0) {
                unset($spans[$pos]);
            }
            $pos++;
        }
        return $row_in;
    }

    /**
     * @param string $cell_text the wikipedia text of the cell e.g. style="text-align:left;" rowspan="2"| North America
     * @return int the number of rows below that the cell fills e.g. 1 for rowspan="2" or 0 for a cell without rowspan
     */
    private function rows_below(string $cell_text): int
    {
        $result = 0;
        if (preg_match(self::ROWSPAN, $cell_text, $found)) {
            $result = (int)$found[1] - 1;
        }
        return $result;
    }

    /**
     * @param string $template the name of a wikipedia template e.g. "ETM" of the flag template {{ETM}}
     * @return string the ISO 3166 code of a flag template whose name is no ISO code e.g. "TLS" or else the name itself
     */
    private function flag_to_iso_code(string $template): string
    {
        $result = $template;
        if (key_exists($template, self::FLAG_TO_ISO)) {
            $result = self::FLAG_TO_ISO[$template];
        }
        return $result;
    }

    /**
     * get the display text from a wikipedia cell
     * @param string $in_text the text of the cell
     * @return string|array the text shown to the user or an array with triples
     */
    private function wikipedia_cell_to_string_or_array(string $in_text): string|array
    {
        $lib = new library();
        $result = '';
        $remaining = $in_text;

        // ignore styles
        if (str_contains($remaining, self::COL_MAKER)
            and str_contains($remaining, self::LINK_STYLE)) {
            $remaining = $lib->str_right_of($remaining, self::LINK_STYLE);
            $remaining = $lib->str_right_of($remaining, self::COL_MAKER);
        }

        // ignore sort
        if (str_contains($remaining, self::COL_MAKER)
            and str_contains($remaining, self::SORT_MAKER)) {
            // TODO Prio 2 get sort name
            $remaining = $lib->str_right_of($remaining, self::SORT_MAKER);
            $remaining = $lib->str_right_of($remaining, self::COL_MAKER);
            $sort_name = $lib->str_left_of($remaining, self::COL_MAKER);
            $remaining = $lib->str_right_of($remaining, self::COL_MAKER);
        }

        // get the number
        if ($lib->str_between($remaining, self::NUMBER_MAKER, self::NUMBER_MAKER) != '') {
            $number_text = $lib->str_between($remaining, self::NUMBER_MAKER, self::NUMBER_MAKER);
            $result .= $number_text;
            $remaining = $lib->str_right_of($remaining, self::NUMBER_MAKER);
            $remaining = $lib->str_right_of($remaining, self::NUMBER_MAKER);
        }

        // get the text from links
        if (str_contains($remaining, self::LINK_LONG_MAKER)
            and str_contains($remaining, self::LINK_LONG_MAKER_END)) {
            $result .= $lib->str_left_of($remaining, self::LINK_LONG_MAKER);
            $link_text = $lib->str_between($remaining, self::LINK_LONG_MAKER, self::LINK_LONG_MAKER_END);
            if (str_contains($link_text, self::COL_MAKER)) {
                $link_text = $lib->str_right_of($link_text, self::COL_MAKER);
            }
            $result .= $link_text;
            $remaining = $lib->str_right_of($remaining, self::LINK_LONG_MAKER_END);
        }
        if (str_contains($remaining, self::COL_MAKER)) {
            if (str_starts_with($remaining, self::SORT_MAKER)) {
                // TODO Prio 2 get sort name
                $remaining = $lib->str_right_of($remaining, self::LINK_MAKER);
            }
        }
        if (str_contains($remaining, self::LINK_MAKER)
            and str_contains($remaining, self::LINK_MAKER_END)) {
            $result = $lib->str_left_of($remaining, self::LINK_MAKER);
            $link_text = $lib->str_between($remaining, self::LINK_MAKER, self::LINK_MAKER_END);
            if (str_contains($link_text, self::COL_MAKER)) {
                $link_type = $lib->str_left_of($link_text, self::COL_MAKER);
                if ($link_type != self::LINK_FLAGDECO) {
                    $link_text = $lib->str_right_of($link_text, self::COL_MAKER);
                }
            }
            $result .= $this->flag_to_iso_code($link_text);
            $remaining = $lib->str_right_of($remaining, self::LINK_LONG_MAKER_END);
        }
        $result .= $remaining;
        return trim($result);
    }

    private function wikipedia_text_to_json_array(string $wiki_text, array $result): array
    {
        $lib = new library();
        if (str_contains($wiki_text, self::LINK_MAKER)) {
            $link_text = $lib->str_right_of($wiki_text, self::LINK_MAKER);
            if (str_contains($link_text, self::LINK_MAKER_END)) {
                $link_text = $lib->str_left_of($link_text, self::LINK_MAKER_END);
                $link_type = $lib->str_left_of($link_text, self::COL_MAKER);
                $link_text = $lib->str_right_of($link_text, self::COL_MAKER);
                if ($link_type == self::LINK_FLAGDECO) {
                    $link_result = [];
                    $link_result[self::LINK_FLAGDECO] = $link_text;
                    $result[] = $link_result;
                }
            }
        }
        return $result;
    }

    private function header(user $usr, string $timestamp = ''): array
    {
        $header = [];
        $header[json_fields::POD] = POD_NAME;
        $header[json_fields::VERSION] = def::PRG_VERSION;
        $header[json_fields::DATA_VERSION] = def::DATA_VERSION_INIT;
        if ($timestamp == '') {
            $header[json_fields::TIME] = (new DateTime())->format(DateTimeInterface::ATOM);
        } else {
            $header[json_fields::TIME] = $timestamp;
        }
        return $header;
    }

}
