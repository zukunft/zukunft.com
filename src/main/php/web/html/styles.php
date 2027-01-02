<?php

/*

    web/html/styles.php - css class constants used for html frontend
    -------------------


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

class styles
{

    // styles used
    const string STYLE_GREY = 'grey';
    // light blue between the grey old value and the link blue to highlight a changed value
    const string STYLE_CHANGED = 'changed';
    // dark blue navbar person icon to show that a non-ip user is logged in
    const string USER_LOGGED = 'user-logged';
    // centered change preview table whose width follows the config 'side width' screen breakpoints
    const string CHANGE_PREVIEW = 'change-preview';
    // bootstrap css class to center the elements of a row e.g. the change preview of a confirm view
    const string JUSTIFY_CENTER = 'justify-content-center';
    // bootstrap css class to show the elements side by side e.g. the view name and its switch icon in the edit menu
    const string FLEX_ROW = 'd-flex';
    // the change impact line centered below the change preview table
    const string CHANGE_IMPACT = 'change-impact';
    const string STYLE_GLYPH = 'glyphicon glyphicon-pencil';
    const string STYLE_USER = 'user_specific';
    const string STYLE_RIGHT = 'right_ref';
    const string STYLE_BORDERLESS = 'borderless';
    // a borderless table with the standard zukunft.com grey text (the .grey color), used for
    // the change log table pure (see html_base::tbl and tbl_start_borderless_grey)
    const string STYLE_BORDERLESS_GREY = 'borderless_grey';
    const string TABLE_PUR = 'table';
    const string TEXT_RIGHT = 'text-right';
    // a warning or error text shown inline to the user (see html_base::dsp_err)
    const string TEXT_DANGER = 'text-danger';
    // a table column of the main tier is hidden on a small screen, one of the minor tier is
    // shown on a wide screen only and one of the marginal tier only on the widest screen
    // (see triples::SYSTEM_COLUMN_TIER_CODE_IDS)
    const string COL_MAIN = 'd-none d-md-table-cell';
    const string COL_MINOR = 'd-none d-xl-table-cell';
    const string COL_MARGINAL = 'd-none d-xxl-table-cell';
    // a table column with numbers in the color mode (see style_color.css)
    const string NUMBER = 'num';
    // a sub header inside the edit menu of the navbar e.g. "columns and values" above the column entries
    const string MENU_HEADER = 'menu-header';
    // the up / down icons behind a column header that sort the rows by the column, and the
    // icon of the order that the page shows (see style_html.css)
    const string SORT_ICON = 'sort-icon';
    const string SORT_ACTIVE = 'sort-active';
    // the charts of a table beside each other, wrapping on a narrow screen (see style_html.css)
    const string CHART_ROW = 'chart-row';
    // the input panel beside the result panels of a use case page, stacked on a phone, and the
    // frame of each panel (see view_exe::dsp_entries and the .use-case rules of style_html.css)
    const string GRID = 'grid';
    const string PANEL = 'panel';
    // the line above the charts of a table shown without the table with the header of the table
    // centred (see style_html.css)
    const string CHART_HEAD = 'chart-head';
    // bootstrap css class to center a line e.g. the phrase above a value table
    const string TEXT_CENTER = 'text-center';
    // bootstrap css class to keep a short line like 'has aliases: $, U.S. dollar' unbroken
    const string TEXT_NOWRAP = 'text-nowrap';

    // css class wrapping a page-title heading and its action icon so that they
    // are shown to the user on the same line
    const string HEADING_LINE = 'heading-line';

    // css class to render a page-title heading inline so that an action icon
    // (e.g. the rename link) is shown on the same line as the heading text
    const string HEADING_INLINE = 'heading-inline';

    // css class for an icon link inside a heading: body-text size and vertically
    // centred, so the heading stays prominent while the inline action stays unobtrusive
    const string HEADING_ICON_INLINE = 'heading-icon-inline';

    // bootstrap css classes of the title of a group of rows within a form e.g. the references of the add word
    // view: bold and with space before it, so that it separates the rows from the fields above
    const string FORM_SECTION_TITLE = 'mt-4 fw-bold';

    // css class for an add or change icon link beside a form field e.g. behind the source selector:
    // the size of the field label, so the icon is easy to hit
    const string FORM_ICON_INLINE = 'form-icon-inline';

    // css classes of the links that look like buttons or tabs on a process catch page: the next button
    // continues, the back button returns, and the selected tab is shown without a link
    const string PROCESS_CATCH_BUTTON_NEXT = 'btn btn-outline-success btn-space';
    const string PROCESS_CATCH_BUTTON_BACK = 'btn btn-outline-secondary btn-space';
    // the refresh is a submit button, which gets the btn class from html_base::button, but not the
    // col-1 of html_base::button_bs, so it is as wide as its text like the next and the back button
    const string PROCESS_CATCH_BUTTON_REFRESH = 'btn-outline-primary btn-space';
    // the save of a calculator page like the refresh, with the 1rem side padding of bootstrap, so that
    // the space left and right of the text is about the 10px padding and the half leading above and below
    const string CALC_BUTTON_SAVE = 'btn-outline-primary btn-space px-3';
    // the button that adds an instance of a repeated input of a calculator page
    const string CALC_BUTTON_ADD = 'btn-outline-primary btn-sm';
    // a preset of the server page, a link like the preset button of the browser page (calculator_json.js STYLE.addButton)
    const string CALC_PRESET = 'btn btn-outline-primary btn-sm';
    // the block of the presets below the heading of the inputs (calculator_json.js STYLE.presets)
    const string CALC_PRESETS = 'presets';
    // the preset of the simple page whose numbers the page has, and the frame of its sliders
    const string CALC_PRESET_ACTIVE = 'active';
    const string CALC_SLIDERS = 'inputs sliders';
    // a button of a list or a detail table of a calculator page e.g. download
    const string CALC_BUTTON = 'btn-outline-primary';
    // the same for a link e.g. the pdf report, and the two buttons per line of the input list (style_html.css)
    const string CALC_BUTTON_LINK = 'btn btn-outline-primary';
    const string CALC_ACTIONS = 'input-actions';
    // the button to remove an instance of a repeated input and the block of the import buttons of a calculator page
    const string CALC_BUTTON_REMOVE = 'btn-outline-secondary btn-sm';
    const string CALC_IMPORTS = 'imports';
    // the css variable with the width of the result panel that a calculator page can set (style_html.css)
    const string CALC_RESULT_WIDTH_VAR = '--calc-result-width';
    const string PROCESS_CATCH_TAB = 'nav-link d-inline-block';
    const string PROCESS_CATCH_TAB_SELECTED = 'nav-link d-inline-block active fw-bold';

    // css class for a submit button that is shown like the plain text around it, e.g. the 'add'
    // of the component list of a view, which must be a submit to send the selected component
    const string TEXT_BUTTON = 'text-button';
    // the entries of the user menu that switch to the dark or the light mode, which the css hides if the
    // browser has already this mode and the user follows the browser (see html_base::theme_switch)
    const string THEME_TO_DARK = 'theme-to-dark';
    const string THEME_TO_LIGHT = 'theme-to-light';

    // css class of a block that is hidden until the url fragment names it, e.g. the formula link
    // form that the link icon of the formula list reveals; the css-only twin of the tabs above
    const string TOGGLE_PANE = 'css-toggle-pane';
    // the url fragment that reveals the formula link form on a word or triple page
    const string FORMULA_LINK_PANE = 'formula-link';
    // the url fragment that reveals the form to define a word or triple without "is a" parent as a category
    const string DEFINE_PHRASE_PANE = 'define-phrase';

    // css class for the small category line under a page-title heading
    const string SUBTITLE = 'subtitle';

    // css classes to render a latex fraction (\frac) as html: the numerator shown above the
    // denominator with a dividing line, used by the expression_latex_link component
    const string FRAC = 'frac';
    const string FRAC_NUM = 'num';
    const string FRAC_DEN = 'den';

    // css classes for the grouped value list (value_list::list_most_relevant): the outer container,
    // a value group with its title and item list, and per value the phrase name and the number
    const string VALUE_LIST = 'value-list';
    const string VALUE_GROUP = 'value-group';
    const string VALUE_GROUP_TITLE = 'value-group-title';
    const string VALUE_ITEMS = 'value-items';
    const string VALUE_NAME = 'value-name';
    const string VALUE_NUM = 'value-num';

    // css classes for a value shown as one row (value::links_and_measure): the row container
    // and the measure/scaling part that follows the number like on a price tag
    const string VALUE_ROW = 'value-row';
    const string VALUE_UNIT = 'value-unit';
    // an input field of a use case page with its label and the unit behind the input (ui_list::input_fields)
    const string INPUT_FIELD = 'field';
    const string INPUT_UNIT = 'unit';
    // a checkbox with its label and hint, and a number that a user cannot change, of a calculator
    const string INPUT_CHECK = 'check';
    const string INPUT_READ_ONLY = 'ro';
    // the warnings below the input fields of a calculator and one warning
    const string INPUT_WARNINGS = 'warnings';
    const string INPUT_WARNING = 'warn';
    // the measured or assumed tag behind the label and the source hint below an assumption field
    const string INPUT_TAG = 'tag';
    const string INPUT_HINT = 'hint';
    // the measured and the assumed tag of a calculator assumption in their own colour
    const string INPUT_TAG_MEASURED = 'tag m';
    const string INPUT_TAG_ASSUMED = 'tag a';
    // the input and its unit on one line of a calculator field, and the frame of the inputs and
    // the save button of the calculator input (ui_list::calculator_fields)
    const string INPUT_ROW = 'row';
    const string INPUTS = 'inputs';
    // the parts of the calculation result (ui_list::calculation_table): the frame that scrolls a
    // wide table, a section row, a key row, the sub text of a row, a number cell, the sign of a
    // number, the content of the details, the formula notes and the source list
    // the colours of the flagged columns of a calculator table: the first for a single column, the others cycling for the instances
    const array CALC_COLUMN_COLOURS = ['col-first', 'col-1', 'col-2', 'col-3', 'col-4'];
    // a diagram of a calculator page with its legend, and the status of a row of the check table
    const string CALC_CHART = 'chart';
    const string CALC_LEGEND = 'legend';
    const string CALC_STATUS_OK = 'pill ok';
    const string CALC_STATUS_FAIL = 'pill fail';
    const string CALC_SCROLL = 'scroll';
    // the result table of a calculator page, whose number columns have the same width e.g. each beneficiary and the total
    const string CALC_RESULT_TABLE = 'result';
    const string CALC_SECTION = 'sec';
    const string CALC_KEY = 'key';
    const string CALC_SUB = 'sub';
    const string CALC_NUMBER = 'n';
    const string CALC_PANEL = 'panel';
    const string CALC_PRO = 'pro';
    const string CALC_CONTRA = 'contra';
    const string CALC_ARGUMENTS = 'arguments';
    const string CALC_ARGUMENT_LIST = 'argument-list';
    const string CALC_NUM = 'num';
    const string CALC_REF = 'ref';
    const string CALC_REPORT_FRAME = 'report-frame';
    // the box with a label and an input per value of a field phrase that differ only by their unit e.g. the exchange rates
    const string CALC_RATE_BOX = 'fx';
    // the collapsed box with a table as csv, without a css rule of its own, which the pdf report leaves out
    const string CALC_COPY = 'copy';
    // the copy buttons of a table e.g. "Copy as zukunft.com JSON" and "Copy as CSV" in one line on the right
    const string CALC_COPY_ACTIONS = 'copy-actions';
    // the bootstrap class of an element over the full width of its parent e.g. the text area of the csv box
    const string FULL_WIDTH = 'w-100';
    const string CALC_VERDICT = 'verdict';
    const string CALC_HEADLINE = 'headline';
    const string CALC_METER = 'meter';
    const string CALC_NEEDLE = 'needle';
    const string CALC_SCALE = 'scale';
    const string CALC_POSITIVE = 'pos';
    const string CALC_NEGATIVE = 'neg';
    const string CALC_MORE = 'more';
    // the collapsed sensitivity table, the same as STYLE.sensitivity of calculator_json.js and SENSITIVITY_STYLE of
    // calculator.js, which empties its cells after an input
    const string CALC_SENSITIVITY = 'sensitivity';
    const string CALC_NOTES = 'notes';
    const string CALC_SOURCES = 'src';
    // the host of the calculator editor, which calculator_editor.css formats
    const string CALC_EDITOR = 'editor';
    // the hosts of the formula editor, the selector and the result compare, in which formula_editor.css nests all its rules
    const string FORMULA_EDITOR = 'formula-editor';

    // the not critical entries of an admin dashboard column, which open by a click on the +/- marker
    const string ADMIN_MORE = 'admin-more';
    // one column of the admin dashboard, which limits its tables to the width of the column
    const string ADMIN_COLUMN = 'admin-column';

    // css classes of the read only tree of the system configuration (web/helper/config_tree):
    // the nested list of the keys, a node that has keys below it and the block of one search hit with its path
    const string CONFIG_TREE = 'config-tree';
    const string CONFIG_NODE = 'config-node';
    const string CONFIG_HIT = 'config-hit';
    const string CONFIG_HIT_HEAD = 'config-hit-head';
    const string CONFIG_PATH = 'config-path';
    const string CONFIG_SCOPE = 'config-scope';
    const string CONFIG_SCOPE_SHOWN = 'config-scope-shown';
    // the toolbar with the search and the scope above the tree
    const string CONFIG_TOOLBAR = 'config-toolbar';
    const string CONFIG_SEARCH = 'config-search';
    // the columns of the top level keys and the unit behind a value
    const string CONFIG_COLUMNS = 'config-columns';
    const string CONFIG_COLUMN = 'config-column';
    const string CONFIG_UNIT = 'config-unit';
    const string CONFIG_FILE_VALUE = 'config-file-value';
    // the value that a click opens to change it and its small save button
    const string CONFIG_EDIT = 'config-edit';
    const string CONFIG_SAVE = 'config-save';


}
