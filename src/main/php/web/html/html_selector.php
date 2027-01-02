<?php

/*

    web/html/html_selector.php - to select a word (or formula or verb)
    --------------------------

    $sel is the suggested var name

    this should be as easy as possible that's why it got its own class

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

    Copyright (c) 1995-2022 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\web\html;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::SHARED_ENUM . 'messages.php';

use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;

class html_selector
{
    const string TYPE_SELECT = "select";
    const string TYPE_DATALIST = "datalist";

    // the parameters
    public ?array $lst = null;      // list of objects from which the user can select
    public string $name = '';       // the HTML form field name
    public string $form = '';       // the name of the HTML form
    public msg_id $label_id = msg_id::FORM_SELECT;  // the message of for label of the HTML form that is translated to the frontend language
    public string $style = '';      // to add addition class information for the bootstrap version
    public string $attribute = '';  // to add addition attribute information for the bootstrap version e.g. display an disabled selector
    public string $tooltip = '';    // the hover text of the field, e.g. to say what a selector without a label selects
    public bool $with_label = true; // false to omit the label, e.g. for a selector inside a list row where the column says what is selected
    public bool $with_group = true; // false to omit the bootstrap form group, e.g. for a calculator field that gives the selector its layout
    public string $more_text = '';  // shown as a disabled last entry if the list is cut by a limit, so that the user knows that more entries exist
    public string $sql = '';        // to deprecate: the list should be filled by the calling object with min objects: query to select the items
    public int|string|null $selected = null;  // id of the selected object
    public string $dummy_text = ''; // text for the NULL result if allowed
    public string $type = self::TYPE_SELECT;  // the selector type

    function display(): string
    {
        global $mtr;
        $result = $this->start_selector();

        if ($this->dummy_text == '') {
            $this->dummy_text = $mtr->txt(msg_id::PLEASE_SELECT);
        }

        if ($this->selected == 0) {
            // a datalist gets no dummy entry, because the datalist options are suggested input
            // values and the 'please select' text must never be posted as an object name
            if ($this->type != self::TYPE_DATALIST) {
                $result .= '<option value="0" selected>' . htmlspecialchars($this->dummy_text, ENT_QUOTES) . '</option>';
            }
        }

        if ($this->count() > 0) {
            foreach ($this->lst as $key => $value) {
                $row_option = '';
                if ($key == $this->selected and $this->selected <> 0) {
                    $row_option = ' selected';
                }
                // the option text is a user-controlled name, so escape it before output
                $option_text = htmlspecialchars($value, ENT_QUOTES);
                if ($this->type == self::TYPE_DATALIST) {
                    // the option value is the visible name, because a datalist input shows and
                    // posts its value, so the user always sees the name and the server resolves
                    // the posted name to the id (see web/word/triple::set_phrase_by_id); the id is
                    // kept as data attribute for a future javascript based frontend; a datalist
                    // option cannot be preselected, the prefill is done via the value of the text
                    // input (see start_selector)
                    $result .= '<option ' . html_names::VALUE . '="' . $option_text . '"'
                        . ' ' . html_names::DATA_VALUE . '="' . htmlspecialchars((string)$key, ENT_QUOTES) . '"></option>';
                } else {
                    // escaped, because a key can be a text e.g. a css font family with a quoted font name
                    $result .= '<option value="' . htmlspecialchars((string)$key, ENT_QUOTES) . '" ' . $row_option . ' >' . $option_text . '</option>';
                }
            }
        }

        // a cut list ends with a hint that more entries exist; it is disabled, because it is not
        // a value the user can select (a datalist suggests values, so it gets no hint entry)
        if ($this->more_text != '' and $this->type != self::TYPE_DATALIST) {
            $result .= '<option value="0" disabled>'
                . htmlspecialchars($this->more_text, ENT_QUOTES) . '</option>';
        }

        $result .= $this->end_selector();

        return $result;
    }

    /**
     * TODO Prio 2 build the select, datalist and form group tags with html_base functions and html_names
     *      instead of the raw tags below (rule "Any paired tag" of docs/llm/coding.md)
     * @returns string the HTML code that starts a selector field
     */
    private function start_selector(): string
    {
        global $mtr;

        $html = new html_base();

        $result = '';
        // 06.11.2019: removed, check the calling functions
        /*
        if ($label == '') {
          $label == $this->name;
        }
        */
        $label = $mtr->txt($this->label_id);
        // unique, human-readable dom id: name + label enum case
        // keeps multiple selectors of the same form field name on one page from colliding on id / list attributes
        $dom_id = $this->name . '_' . strtolower($this->label_id->name);
        $esc_style = htmlspecialchars($this->style, ENT_QUOTES);
        $esc_name = htmlspecialchars($this->name, ENT_QUOTES);
        $esc_form = htmlspecialchars($this->form, ENT_QUOTES);
        $esc_dom_id = htmlspecialchars($dom_id, ENT_QUOTES);

        $tip = $this->tooltip_attribute();
        if (html_base::UI_USE_BOOTSTRAP) {
            if ($this->with_group) {
                $result .= '<div class="form-group ' . $esc_style . '">';
            }
            if ($label != "" and $this->with_label) {
                $result .= $html->label($label, $dom_id);
            }
            $bs_class = 'form-control';
            /*
            if ($this->bs_class != '') {
                $bs_class .= ' ' . $this->bs_class;
            }
            */
            if ($this->type == self::TYPE_DATALIST) {
                $result .= '<' . html_names::INPUT . ' type="' . html_base::INPUT_TEXT . '" list="' . $esc_dom_id . '_list" class="' . $bs_class . '" name="' . $esc_name . '" form="' . $esc_form . '" id="' . $esc_dom_id . '" ' . $this->attribute . $tip;
                if ($this->lst !== null and $this->selected !== null and array_key_exists($this->selected, $this->lst)) {
                    // the pre-filled value is the submitted field value (e.g. a phrase name)
                    // so escape it like every other form field value (see html_base::input)
                    $result .= ' ' . html_names::VALUE . '="' . htmlspecialchars($this->lst[$this->selected], ENT_QUOTES) . '"';
                }
                $result .= '>';
                $result .= '<datalist id="' . $esc_dom_id . '_list">';
            } else {
                if ($this->form != "") {
                    $result .= '<select class="' . $bs_class . '" name="' . $esc_name . '" form="' . $esc_form . '" id="' . $esc_dom_id . '" ' . $this->attribute . $tip . '>';
                } else {
                    $result .= '<select class="' . $bs_class . '" name="' . $esc_name . '" id="' . $esc_dom_id . '" ' . $this->attribute . $tip . '>';
                }
            }
        } else {
            if (!$this->with_label) {
                $label = '';
            }
            $result .= $label . ' <select name="' . $esc_name . '" form="' . $esc_form . '"' . $tip . '>';
        }
        return $result;
    }

    /**
     * @return string the title attribute with the hover text of the field, empty if it has none
     */
    private function tooltip_attribute(): string
    {
        $result = '';
        if ($this->tooltip != '') {
            $result = ' ' . html_base::TITLE_HTML . '="' . htmlspecialchars($this->tooltip, ENT_QUOTES) . '"';
        }
        return $result;
    }

    private function count(): int
    {
        if ($this->lst != null) {
            return count($this->lst);
        } else {
            return 0;
        }
    }

    /**
     * @returns string the HTML code to end a selector field
     */
    function end_selector(): string
    {
        if ($this->type == self::TYPE_DATALIST) {
            $result = '</datalist>';
        } else {
            $result = '</select>';
        }
        if (html_base::UI_USE_BOOTSTRAP and $this->with_group) {
            $result .= '</div>';
        }
        return $result;
    }

}
