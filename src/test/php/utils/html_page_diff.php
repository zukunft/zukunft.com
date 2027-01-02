<?php

/*

    test/php/utils/html_page_diff.php - compare what a generated page shows with a hand made sample page
    ---------------------------------

    $hpd is the suggested var name

    a text diff of the two files is useless, because the generated page has the frame, the
    styles and the ids of the pod, so both pages are read as the items that a reader sees: the
    title, the lead text, the headings, the input fields, the verdict, the table rows, the buttons and the
    list items of the notes and sources; the report lists what the generated page misses, what
    differs, what only the generated page has and where the order differs, as a markdown text
    that can be given to an llm as the prompt to bring the generated page closer to the sample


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

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;
use DOMXPath;

class html_page_diff
{

    // the html classes that the generated page and the sample use for the same parts
    // the separator of the numbers of the generated pages, which a number input of a sample cannot hold
    const string THOUSAND_SEP = "'";
    // the white space between two source numbers e.g. [1] [3]
    const string SOURCE_NUMBER_SPACE = '/(\[\d+\]) (?=\[\d+\])/u';
    // the white space before a punctuation mark e.g. behind a source number or a number of a sample "3.2 TWh ."
    const string PUNCTUATION_SPACE = '/ (?=[;,.:)])/u';
    // the white space after an opening bracket e.g. before a number of a snapshot "( 28 % in 2024)"
    const string BRACKET_SPACE = '/(?<=\() /u';
    // the elements that a browser shows as part of the word around them e.g. the subscript of "CO₂-eq", which the
    // snapshot puts on its own lines (library::format_html)
    const array JOINED_ELEMENTS = ['sub', 'sup'];
    const string CLASS_FIELD = 'field';
    const string CLASS_BUTTON = 'btn';
    const string CLASS_CHECK = 'check';
    const string CLASS_READ_ONLY = 'ro';
    const string CLASS_WARNING = 'warn';
    const string VALUE_CHECKED = 'checked';
    const string CLASS_TAG = 'tag';
    const string CLASS_UNIT = 'unit';
    const string CLASS_HINT = 'hint';
    const string CLASS_SECTION = 'sec';
    const string CLASS_KEY = 'key';
    const string CLASS_SUB = 'sub';
    const string CLASS_VERDICT = 'verdict';
    const string CLASS_HEADLINE = 'headline';
    const string CLASS_SCALE = 'scale';
    const string CLASS_SIMPLE = 'simple';
    const string CLASS_NOTES = 'notes';

    // the kinds of the items, which start the key of an item and name the order checks
    const string KIND_TITLE = 'title';
    const string KIND_LEAD = 'lead';
    const string KIND_HEADING = 'heading';
    const string KIND_FIELD = 'field';
    const string KIND_TABLE = 'table';
    const string KIND_SECTION = 'table section';
    const string KIND_ROW = 'row';
    const string KIND_WARNING = 'warning';
    const string KIND_VERDICT = 'verdict';
    const string KIND_BUTTON = 'button';
    const string KIND_LIST_ITEM = 'list item';
    const string KIND_NOTE = 'note';
    // the kinds whose order is compared, because the reader sees them in this order
    const array ORDER_KINDS = [self::KIND_HEADING, self::KIND_FIELD, self::KIND_SECTION, self::KIND_ROW];

    // the properties of an item
    const string PROP_TEXT = 'text';
    const string PROP_TAG = 'tag';
    const string PROP_UNIT = 'unit';
    const string PROP_HINT = 'hint';
    const string PROP_VALUE = 'value';
    const string PROP_SUB = 'sub text';
    const string PROP_BOLD = 'bold';
    const string PROP_CELLS = 'cells';

    // what the llm that gets the report should change: the generated page to match the hand made sample
    const string PROMPT_SAMPLE = 'Change the generated page %1$s so that it shows what the hand made sample'
        . ' %2$s shows: add what is missing, correct what differs and remove what only the'
        . ' generated page has, unless the sample lacks it by mistake. A number can differ for a good'
        . ' reason, because the sample calculates its numbers with its own script, so check the value'
        . ' or the formula before changing it. Fix a finding in the use case json or in the calculator'
        . ' renderer, never in the sample or in the generated snapshot.';
    // ... or the page preview of an editor to match the page that the preview shows
    const string PROMPT_PREVIEW = 'Change the page preview of the editor %1$s so that it shows what the page'
        . ' %2$s shows: add what is missing, correct what differs and remove what only the preview has.'
        . ' Both are built by calculator_json.js, the preview from the data with the changes of the editor'
        . ' (editedDoc of calculator_editor.js) and the page settings without the save, so a difference is'
        . ' in that data or in those settings, except the save, which the preview leaves out on purpose.'
        . ' Fix a finding in the editor, never in the page or in the generated snapshots.';


    /*
     * read
     */

    /**
     * @param string $html the html code of a whole page
     * @return array per item key, e.g. "field: System size", the properties of the item in the order of the page
     */
    function page_items(string $html): array
    {
        $result = [];
        $xpath = $this->xpath($html);
        if ($xpath != null) {
            $this->add_header_items($xpath, $result);
            $button_style = $this->has_class(self::CLASS_BUTTON);
            $this->add_text_items($xpath, '//main//h2 | //main//summary[not(' . $button_style . ')]', self::KIND_HEADING, $result);
            $this->add_field_items($xpath, $result);
            // only a warning that the reader sees, because the sample hides the others
            $warnings = '//main//div[' . $this->has_class(self::CLASS_WARNING) . '][not(@hidden)]';
            $this->add_text_items($xpath, $warnings, self::KIND_WARNING, $result);
            $this->add_verdict_items($xpath, $result);
            $this->add_table_items($xpath, $result);
            // a link or the toggle of a collapsed box that looks like a button is a button for the reader e.g. the pdf
            // report or copy as csv
            $buttons = '//main//button | //main//a[' . $button_style . '] | //main//summary[' . $button_style . ']';
            $this->add_text_items($xpath, $buttons, self::KIND_BUTTON, $result);
            $this->add_text_items($xpath, '//main//li', self::KIND_LIST_ITEM, $result);
            // the source and the assumptions of a simple page, which has no field and no source list for them
            $notes = '//main//div[' . $this->has_class(self::CLASS_SIMPLE) . ']'
                . '//div[' . $this->has_class(self::CLASS_NOTES) . ']/p';
            $this->add_text_items($xpath, $notes, self::KIND_NOTE, $result);
        }
        return $result;
    }

    /**
     * the part of a page as the main part of a page of its own, so that page_items reads only that part
     * e.g. the page preview of an editor without the structure tree and the settings next to it
     *
     * @param string $html the html code of a whole page
     * @param string $id the id of the element that holds the part e.g. pane
     * @return string the html page with the content of the element as its main part, empty if the page has no such element
     */
    function element_page(string $html, string $id): string
    {
        $result = '';
        $xpath = $this->xpath($html);
        $node = $xpath?->query('//*[@id="' . $id . '"]')->item(0);
        if ($node != null) {
            $inner = '';
            foreach ($node->childNodes as $child) {
                $inner .= $xpath->document->saveHTML($child);
            }
            $result = '<html><body><main>' . $inner . '</main></body></html>';
        }
        return $result;
    }

    /**
     * @param string $html the html code of a whole page
     * @return DOMXPath|null the query of the page or null if the html is empty
     */
    private function xpath(string $html): ?DOMXPath
    {
        $result = null;
        if (trim($html) != '') {
            $dom = new DOMDocument();
            // the html5 tags are unknown to libxml, which reports them but reads the page anyway
            // the previous setting is restored, so that the later tests still see the libxml warnings
            $use_errors = libxml_use_internal_errors(true);
            // the declaration makes libxml read the page as utf-8 also without a meta tag it knows
            $dom->loadHTML('<?xml encoding="utf-8"?>' . $html);
            libxml_clear_errors();
            libxml_use_internal_errors($use_errors);
            $result = new DOMXPath($dom);
        }
        return $result;
    }

    /**
     * @param DOMXPath $xpath the query of the page
     * @param array $items the items of the page to which the title and the lead text are added
     */
    private function add_header_items(DOMXPath $xpath, array &$items): void
    {
        foreach ($xpath->query('//main//header/h4') as $node) {
            $this->add_item($items, self::KIND_TITLE, [self::PROP_TEXT => $this->text($node)]);
        }
        foreach ($xpath->query('//main//header/p') as $node) {
            $this->add_item($items, self::KIND_LEAD, [self::PROP_TEXT => $this->text($node)]);
        }
    }

    /**
     * @param DOMXPath $xpath the query of the page
     * @param string $query the xpath of the nodes e.g. the buttons
     * @param string $kind the kind of the items e.g. self::KIND_BUTTON
     * @param array $items the items of the page to which an item per node is added
     */
    private function add_text_items(DOMXPath $xpath, string $query, string $kind, array &$items): void
    {
        foreach ($xpath->query($query) as $node) {
            $this->add_item($items, $kind . ': ' . $this->text($node), []);
        }
    }

    /**
     * @param DOMXPath $xpath the query of the page
     * @param array $items the items of the page to which an item per verdict box is added, named by its headline
     *                     e.g. "verdict: Undecided on cost - ...", so that another text of the same state is a difference
     */
    private function add_verdict_items(DOMXPath $xpath, array &$items): void
    {
        foreach ($xpath->query('//main//div[' . $this->has_class(self::CLASS_VERDICT) . ']') as $verdict) {
            // any tag, because the sample sets the class on the paragraph and the page on a span in it
            $headline = $this->first_text($xpath, './/*[' . $this->has_class(self::CLASS_HEADLINE) . ']', $verdict);
            $this->add_item($items, self::KIND_VERDICT . ': ' . $headline, [self::PROP_TEXT => $this->verdict_text($xpath, $verdict)]);
        }
    }

    /**
     * @param DOMXPath $xpath the query of the page
     * @param DOMNode $verdict the verdict box
     * @return string the texts of its paragraphs and of its scale separated by a bar, so that the white space
     *                between the paragraphs, which only one of the pages has, is not a difference
     */
    private function verdict_text(DOMXPath $xpath, DOMNode $verdict): string
    {
        $parts = [];
        foreach ($xpath->query('.//p | .//div[' . $this->has_class(self::CLASS_SCALE) . ']/span', $verdict) as $node) {
            $parts[] = $this->text($node);
        }
        return implode(' | ', array_filter($parts, fn(string $part) => $part != ''));
    }

    /**
     * @param DOMXPath $xpath the query of the page
     * @param array $items the items of the page to which an item per input field is added
     */
    private function add_field_items(DOMXPath $xpath, array &$items): void
    {
        foreach ($xpath->query('//main//div[' . $this->has_class(self::CLASS_FIELD) . ']') as $field) {
            $label = $xpath->query('.//label', $field)->item(0);
            $name = $label == null ? '' : $this->text_without($xpath, $label, self::CLASS_TAG);
            $this->add_item($items, self::KIND_FIELD . ': ' . $name, [
                self::PROP_TAG => $this->first_text($xpath, './/label//span[' . $this->has_class(self::CLASS_TAG) . ']', $field),
                self::PROP_UNIT => $this->first_text($xpath, './/span[' . $this->has_class(self::CLASS_UNIT) . ']', $field),
                self::PROP_HINT => $this->first_text($xpath, './/span[' . $this->has_class(self::CLASS_HINT) . ']', $field),
                self::PROP_VALUE => $this->field_value($xpath, $field),
            ]);
        }
        // a checkbox has its label around the input and its hint inside the label
        foreach ($xpath->query('//main//label[' . $this->has_class(self::CLASS_CHECK) . ']') as $label) {
            $checked = $xpath->query('.//input[@type="checkbox"][@checked]', $label)->length > 0;
            $this->add_item($items, self::KIND_FIELD . ': ' . $this->text_without($xpath, $label, self::CLASS_HINT), [
                self::PROP_HINT => $this->first_text($xpath, './/span[' . $this->has_class(self::CLASS_HINT) . ']', $label),
                self::PROP_VALUE => $checked ? self::VALUE_CHECKED : '',
            ]);
        }
    }

    /**
     * @param DOMXPath $xpath the query of the page
     * @param DOMNode $field the node of the input field
     * @return string the number of the field, the selected option of a selector or the text of a slider with its unit
     */
    private function field_value(DOMXPath $xpath, DOMNode $field): string
    {
        $result = '';
        $input = $xpath->query('.//input[@type="number"]', $field)->item(0);
        if ($input != null) {
            $result = $this->attribute($input, 'value');
        } else {
            $result = $this->first_text($xpath, './/select/option[@selected]', $field);
            if ($result == '') {
                $shown = './/output | .//div[' . $this->has_class(self::CLASS_READ_ONLY) . ']';
                $result = $this->first_text($xpath, $shown, $field);
            }
        }
        return $result;
    }

    /**
     * @param DOMXPath $xpath the query of the page
     * @param array $items the items of the page to which the header, the sections and the rows of each table are added
     */
    private function add_table_items(DOMXPath $xpath, array &$items): void
    {
        foreach ($xpath->query('//main//table') as $table) {
            $heads = [];
            foreach ($xpath->query('.//thead//th', $table) as $head) {
                $heads[] = $this->text($head);
            }
            $this->add_item($items, self::KIND_TABLE . ': ' . implode(' | ', $heads), []);
            // a row before any section row is named by the first column header e.g. "Month / Jan"
            $section = $heads[0] ?? '';
            foreach ($xpath->query('.//tbody/tr', $table) as $row) {
                $section = $this->add_row_item($xpath, $row, $section, $items);
            }
        }
    }

    /**
     * @param DOMXPath $xpath the query of the page
     * @param DOMNode $row the table row
     * @param string $section the label of the section that the row is part of
     * @param array $items the items of the page to which the section or the row is added
     * @return string the section of the next row, which is the label of this row if it starts a section
     */
    private function add_row_item(DOMXPath $xpath, DOMNode $row, string $section, array &$items): string
    {
        $result = $section;
        $cells = $xpath->query('./td', $row);
        $first = $cells->item(0);
        if ($first != null and $this->node_has_class($row, self::CLASS_SECTION)) {
            $result = $this->text($first);
            $this->add_item($items, self::KIND_SECTION . ': ' . $result, []);
        } elseif ($first != null) {
            $numbers = [];
            for ($i = 1; $i < $cells->length; $i++) {
                $numbers[] = $this->cell_text($xpath, $cells->item($i));
            }
            $label = $this->text_without($xpath, $first, self::CLASS_SUB);
            $this->add_item($items, self::KIND_ROW . ': ' . $section . ' / ' . $label, [
                self::PROP_SUB => $this->first_text($xpath, './/span[' . $this->has_class(self::CLASS_SUB) . ']', $first),
                self::PROP_BOLD => $this->node_has_class($row, self::CLASS_KEY) ? 'yes' : 'no',
                self::PROP_CELLS => implode(' | ', $numbers),
            ]);
        }
        return $result;
    }

    /**
     * add an item; a key that the page has already gets its count, because a page may show the
     * same text twice, e.g. a button in two places, and both are part of the comparison
     *
     * @param array $items the items of the page
     * @param string $key the key of the item e.g. "button: Save"
     * @param array $props the properties of the item
     */
    private function add_item(array &$items, string $key, array $props): void
    {
        $unique = $key;
        $count = 1;
        while (array_key_exists($unique, $items)) {
            $count++;
            $unique = $key . ' (' . $count . ')';
        }
        $items[$unique] = $props;
    }


    /*
     * text
     */

    /**
     * @param DOMNode $node any node of the page
     * @return string the text of the node as the reader sees it, with single spaces and without a space between two
     *                source numbers, before a punctuation mark or after an opening bracket e.g. "[1][3];", "3.2 TWh."
     *                or "(28 %", because the snapshot puts each number on its own line (library::format_html) and a
     *                sample may write a space there
     */
    private function text(DOMNode $node): string
    {
        $txt = trim(preg_replace('/\s+/u', ' ', $this->joined_text($node)));
        $txt = preg_replace(self::SOURCE_NUMBER_SPACE, '$1', $txt);
        $txt = preg_replace(self::BRACKET_SPACE, '', $txt);
        return preg_replace(self::PUNCTUATION_SPACE, '', $txt);
    }

    /**
     * @param DOMNode $node any node of the page
     * @return string the text content of the node without the white space around and within a subscript or a
     *                superscript, so that e.g. "CO", "2" and "-eq" on three lines read as "CO2-eq" like in the browser
     */
    private function joined_text(DOMNode $node): string
    {
        $copy = $node->cloneNode(true);
        if ($copy instanceof DOMElement) {
            foreach (self::JOINED_ELEMENTS as $tag) {
                foreach (iterator_to_array($copy->getElementsByTagName($tag)) as $elm) {
                    $this->trim_text_node($elm->previousSibling, false, true);
                    $this->trim_text_node($elm->firstChild, true, false);
                    $this->trim_text_node($elm->lastChild, false, true);
                    $this->trim_text_node($elm->nextSibling, true, false);
                }
            }
        }
        return $copy->textContent;
    }

    /**
     * @param DOMNode|null $node a node next to or within a subscript
     * @param bool $start true to remove the white space at the start of a text node
     * @param bool $end true to remove the white space at the end of a text node
     */
    private function trim_text_node(?DOMNode $node, bool $start, bool $end): void
    {
        if ($node instanceof DOMText) {
            $txt = $start ? preg_replace('/^\s+/u', '', $node->nodeValue) : $node->nodeValue;
            $node->nodeValue = $end ? preg_replace('/\s+$/u', '', $txt) : $txt;
        }
    }

    /**
     * @param DOMXPath $xpath the query of the page
     * @param DOMNode $cell a table cell, whose inner elements a reader sees as separate parts e.g. a number with its unit below it
     * @return string the parts of the cell with one space between them, also if the html has no white space there;
     *                a number input counts with its value and the thousand separator that a number field cannot hold
     */
    private function cell_text(DOMXPath $xpath, DOMNode $cell): string
    {
        $parts = [];
        foreach ($xpath->query('.//text() | .//input[@type="number"]', $cell) as $part) {
            $parts[] = $part->nodeName == 'input'
                ? preg_replace_callback('/^-?\d+/',
                    fn(array $int) => preg_replace('/\B(?=(\d{3})+(?!\d))/', self::THOUSAND_SEP, $int[0]),
                    $this->attribute($part, 'value'))
                : $this->text($part);
        }
        return implode(' ', array_filter($parts, fn(string $part) => $part != ''));
    }

    /**
     * @param DOMXPath $xpath the query of the page
     * @param DOMNode $node e.g. a label with a tag
     * @param string $cls the html class of the inner spans whose text is not part of the result e.g. self::CLASS_TAG
     * @return string the text of the node without the text of these spans and without the number of a slider
     */
    private function text_without(DOMXPath $xpath, DOMNode $node, string $cls): string
    {
        $copy = $node->cloneNode(true);
        $query = './/span[' . $this->has_class($cls) . '] | .//output';
        foreach (iterator_to_array($xpath->query($query, $copy)) as $span) {
            $span->parentNode->removeChild($span);
        }
        return $this->text($copy);
    }

    /**
     * @param DOMXPath $xpath the query of the page
     * @param string $query the xpath relative to the node
     * @param DOMNode $node the node from which the query starts
     * @return string the text of the first node that the query finds or an empty string
     */
    private function first_text(DOMXPath $xpath, string $query, DOMNode $node): string
    {
        $found = $xpath->query($query, $node)->item(0);
        return $found == null ? '' : $this->text($found);
    }

    /**
     * @param string $cls an html class e.g. self::CLASS_FIELD
     * @return string the xpath condition that a node has this class among others
     */
    private function has_class(string $cls): string
    {
        return 'contains(concat(" ", normalize-space(@class), " "), " ' . $cls . ' ")';
    }

    /**
     * @param DOMNode $node an element of the page
     * @param string $cls an html class e.g. self::CLASS_KEY
     * @return bool true if the element has this class
     */
    private function node_has_class(DOMNode $node, string $cls): bool
    {
        $classes = explode(' ', $this->attribute($node, 'class'));
        return in_array($cls, $classes);
    }

    /**
     * @param DOMNode $node an element of the page
     * @param string $name the name of the attribute e.g. class
     * @return string the value of the attribute or an empty string if the element has none
     */
    private function attribute(DOMNode $node, string $name): string
    {
        $result = '';
        $attr = $node->attributes?->getNamedItem($name);
        if ($attr != null) {
            $result = $attr->nodeValue;
        }
        return $result;
    }


    /*
     * report
     */

    /**
     * @param array $sample the items of the hand made sample page (page_items)
     * @param array $page the items of the generated page (page_items)
     * @param string $sample_name the file name of the sample e.g. pv_lifetime_balance_sample.html
     * @param string $page_name the file name of the generated page e.g. pv_lifetime_balance_no_js.html
     * @param string $prompt_format the task for the llm with the page name and the sample name e.g. self::PROMPT_PREVIEW
     * @return string the markdown text with the differences and the prompt for an llm
     */
    function report(
        array  $sample,
        array  $page,
        string $sample_name,
        string $page_name,
        string $prompt_format = self::PROMPT_SAMPLE
    ): string
    {
        $missing = array_keys(array_diff_key($sample, $page));
        $extra = array_keys(array_diff_key($page, $sample));
        $title = 'Differences of ' . $page_name . ' to ' . $sample_name;
        $prompt = sprintf($prompt_format, $page_name, $sample_name);
        return '# ' . $title . "\n\n" . $prompt . "\n"
            . $this->report_section('Missing in the generated page', $missing)
            . $this->report_section('Different', $this->different_lines($sample, $page))
            . $this->report_section('Only in the generated page', $extra)
            . $this->report_section('Different order', $this->order_lines($sample, $page));
    }

    /**
     * @param array $sample the items of the sample page
     * @param array $page the items of the generated page
     * @return array per property of an item that both pages have, one line with both texts
     */
    private function different_lines(array $sample, array $page): array
    {
        $result = [];
        foreach (array_intersect_key($sample, $page) as $key => $props) {
            foreach (array_keys(array_merge($props, $page[$key])) as $prop) {
                $sample_txt = $props[$prop] ?? '';
                $page_txt = $page[$key][$prop] ?? '';
                if ($sample_txt != $page_txt) {
                    $result[] = $key . ', ' . $prop . ': the sample shows "' . $sample_txt
                        . '" and the generated page "' . $page_txt . '"';
                }
            }
        }
        return $result;
    }

    /**
     * @param array $sample the items of the sample page
     * @param array $page the items of the generated page
     * @return array per kind of item, whose common items are in another order, one line with both orders
     */
    private function order_lines(array $sample, array $page): array
    {
        $result = [];
        foreach (self::ORDER_KINDS as $kind) {
            $sample_order = $this->common_keys_of_kind($sample, $page, $kind);
            $page_order = $this->common_keys_of_kind($page, $sample, $kind);
            if ($sample_order != $page_order) {
                $result[] = $kind . ': the sample shows "' . implode('", "', $sample_order)
                    . '" and the generated page "' . implode('", "', $page_order) . '"';
            }
        }
        return $result;
    }

    /**
     * @param array $items the items of one page in their order
     * @param array $other the items of the other page
     * @param string $kind the kind of the items e.g. self::KIND_FIELD
     * @return array the keys of the items of this kind that both pages have, in the order of the first page
     */
    private function common_keys_of_kind(array $items, array $other, string $kind): array
    {
        $result = [];
        foreach (array_keys($items) as $key) {
            if (str_starts_with($key, $kind . ': ') and array_key_exists($key, $other)) {
                $result[] = $key;
            }
        }
        return $result;
    }

    /**
     * @param string $title the heading of the section
     * @param array $lines the findings of the section
     * @return string the markdown of the section with the number of findings in the heading and one list entry per finding
     */
    function report_section(string $title, array $lines): string
    {
        $result = "\n" . '## ' . $title . ' (' . count($lines) . ')' . "\n";
        if ($lines != []) {
            $result .= "\n";
            foreach ($lines as $line) {
                $result .= '- ' . $line . "\n";
            }
        }
        return $result;
    }

}
