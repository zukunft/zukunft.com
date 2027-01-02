/*

    src/main/resources/script/calculator_json.js - build a calculator page in the browser from its json data
    --------------------------------------------

    the page (system_page::calculator_json) has only the empty host and the json data: the
    phraseData answer of the page phrase as the seed and the settings of the page with the number
    format, the translated texts, the save form, the names of the calculator keywords, the verbs
    and the phrase types and the unit conversions of the system formulas; every label, hint, list,
    order, unit and number of the page
    comes from the triples and values of the seed by the rules of
    web/component/execute/calculator.php and of the calculator functions of ui_list, so the page
    has the html and the styles of the calculator page of the server (docs/llm/frontend.md
    "Javascript only for the calculator")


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

'use strict';

/* build the calculator page into the host; the page of the server builds itself at the end of this file and the
   calculator editor calls it for its page preview with the edited data, so that the preview is the page itself
   @param host the element that gets the page, which has the style of the use case page
   @param seed the phraseData answer of the page phrase, for the preview with the unsaved changes of the editor
   @param settings the settings of the page (system_page::calculator_page_settings), for the preview without the save
   @param recalculateAll true to show the results that the page calculates from the start, e.g. in the preview with changed
                         values or formulas, false to show the stored results until an input changes */
function renderCalculatorPage(host, seed, settings, recalculateAll) {

    // the field of the name of a case, the api that creates a case and the url var of the page phrase, the same as url_var ID
    const CASE_FIELD_ID = 'caseName';
    // behind the field the step of a slow save of a new case until its page opens
    const CASE_STATUS_ID = 'caseStatus';
    const CASE_ROUTE = '/api/updatePut/';
    const ID_VAR = 'id';
    // the url var of the logged-in user, the same as url_var USER
    const USER_VAR = 'u';
    // the url var of a number field and of its save vars, the same as url_var NUMERIC_VALUE, GROUP, PRE, NAME and PHRASE
    const NUMBER_VAR = 'n';
    // in front of the phrase id of a selector option without a number, the same as ui_list CALC_OPTION_PHRASE
    const OPTION_PHRASE = 'phrase';
    // the header of the row number of a detail table, the same as ui_list CALC_ROW_NUMBER_HEAD
    const ROW_NUMBER_HEAD = '#';
    // the separator of the cells of a table as csv and the chars that put a cell in quotes, the same as ui_list
    // CSV_SEPARATOR and CSV_QUOTE_CHARS, and the decimals of a number of the csv, the same as html_base::number_value
    const CSV_SEPARATOR = ';';
    const CSV_QUOTE = /[;"\r\n]/;
    const CSV_DECIMALS = 12;
    // the header, the separator and the chars that put a cell in quotes of the csv of the numbers of a unit box
    // e.g. the exchange rates of "Download FX" (unitCsv): the foreign and the own currency, the pip as the 1 or 100
    // units of the foreign currency that the number is stated for, the time and the source of the rate
    const UNIT_CSV_HEAD = ['from_ccy', 'to_ccy', 'pip', 'number', 'timestamp', 'source'];
    // the time of the page data as the backend writes it e.g. 2022-12-26 18:23:45 (phrase_data::TIME_FORMAT)
    const DATA_TIME_FORMAT = /^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/;
    const UNIT_CSV_SEPARATOR = ',';
    const UNIT_CSV_QUOTE = /[,"\r\n]/;
    // the text lines of the csv box, the same as html_base TEXTAREA_ROWS
    const TEXTAREA_ROWS = 8;
    // the icon of the button to remove an instance and the instances that a field keeps, the same as ui_list CALC_REMOVE_ICON and CALC_MIN_INSTANCES
    const REMOVE_ICON = 'fas fa-times';
    const MIN_INSTANCES = 1;
    // the names of the steps of the redraw of the results, which the page measures for the profiler of the browser and
    // for the recalc times of the tests (test/php/utils/recalc_times.php)
    const MEASURE = {recalculate: 'calc recalculate', panel: 'calc result panel', readOnly: 'calc read only fields', warnings: 'calc warnings'};
    // the icon in front of the text of a button by its kind, the same as icons CALC_ADD, CALC_IMPORT, CALC_DOWNLOAD and CALC_REPORT
    const ICON = {add: 'fas fa-plus', fileImport: 'fas fa-file-import', download: 'fas fa-download', report: 'fas fa-file-pdf'};
    // the url schemes that a link of the data may use, the same as html_base LINK_SCHEMES
    const LINK_SCHEMES = ['http', 'https', 'mailto'];
    // the operand name that reads the number of the previous row, the same as phrase_types PRIOR_NAME
    const PRIOR_NAME = 'prior';
    // the word of a value of the check table, the same as words EXPECTED
    const EXPECTED_WORD = 'expected';
    // the size of a line diagram, the same as html_base DIAGRAM_*
    const DIAGRAM = {width: 760, height: 200, left: 70, right: 12, top: 12, bottom: 24, point: '2.4'};
    // the mark of a line in the legend, the same as ui_list CALC_DIAGRAM_MARK
    const DIAGRAM_MARK = '●';
    // the unit of a number field that shows a stored ratio in percent, the same as sandbox_value UNIT_PERCENT
    const UNIT_PERCENT = '%';
    // the note behind a converted number and the attribute of its tooltip, the same as sandbox_value
    // QUALITY_MARK_CONVERTED and html_base TOGGLE_TOOLTIP
    const NOTE_MARK = 'n';
    const TOOLTIP_TOGGLE = 'data-toggle="tooltip"';
    // the operators of a derived unit symbol e.g. kWh/kWp·a or kW⋅h, the same as chars DIV, UNIT_TIMES and UNIT_DIVISOR_JOIN
    const UNIT_DIV = '/';
    const UNIT_TIMES = '⋅';
    const UNIT_DIVISOR_JOIN = '·';
    const GROUP_VAR = 'g';
    const PRE_VAR = '8';
    const NAME_VAR = 'k';
    const UNIT_VAR = 'p';
    // the save of a number without a database row by its phrase ids and of the is a triple of an added instance by its
    // repeated phrase, the same as url_var PHRASE_LIST and PHRASE_TO (frontend::action_calculator_save)
    const PHRASE_LIST_VAR = 'pl';
    const PHRASE_TO_VAR = 'pt';
    // the exclude of the numbers of the page of a removed instance, the same as url_var GROUP_EXCLUDE
    const GROUP_EXCLUDE_VAR = 'gx';
    // the styles of the calculator page of the server (web/html/styles.php, view_styles::USE_CASE)
    const STYLE = {
        grid: 'grid', panel: 'panel', inputs: 'inputs', field: 'field',
        row: 'row', unit: 'unit', hint: 'hint', tag: 'tag', tagMeasured: 'tag m', tagAssumed: 'tag a',
        scroll: 'scroll', resultTable: 'result', section: 'sec', key: 'key', sub: 'sub', number: 'n', more: 'more',
        arguments: 'arguments', argumentList: 'argument-list', num: 'num', ref: 'ref', presets: 'presets', headline: 'headline', scale: 'scale', sensitivity: 'sensitivity',
        notes: 'notes', sources: 'src', select: 'form-control', check: 'check', readOnly: 'ro',
        addButton: 'btn btn-outline-primary btn-sm', removeButton: 'btn btn-outline-secondary btn-sm', imports: 'imports',
        warnings: 'warnings', warning: 'warn', actions: 'input-actions', reportFrame: 'report-frame',
        copy: 'copy', copyActions: 'copy-actions', fullWidth: 'w-100', rateBox: 'fx',
        button: 'btn btn-outline-primary', chart: 'chart', legend: 'legend', statusOk: 'pill ok', statusFail: 'pill fail',
        // the active preset and the sliders of the simple page
        active: 'active', sliders: 'inputs sliders', center: 'text-center',
        // the colours of the flagged columns, the first for a single column, the others cycling for the instances (styles::CALC_COLUMN_COLOURS)
        colours: ['col-first', 'col-1', 'col-2', 'col-3', 'col-4'],
        // the grey of a quality mark or a note behind a number (styles::STYLE_GREY)
        grey: 'grey'
    };
    // a warning ignores only the float noise of a calculation, the same as ui_list CALC_WARNING_DECIMALS
    const WARNING_DECIMALS = 12;
    // a check row ignores only the float noise of a calculation, the same as ui_list CALC_CHECK_TOLERANCE
    const CHECK_TOLERANCE = 1e-9;
    // a shown number is first rounded to these decimals, the same as number_format NOISE_DECIMALS
    const NOISE_DECIMALS = 8;
    // the decimals of a change in a cell of the sensitivity table, of a share in whole percent (ui_list SENSITIVITY_CHANGE_DECIMALS and SENSITIVITY_PERCENT_DECIMALS)
    const SENSITIVITY_CHANGE_DECIMALS = 2;
    const SENSITIVITY_PERCENT_DECIMALS = 0;
    // the suffix of the html id of a selector, the same as html_selector builds it from its name
    const SELECT_ID_SUFFIX = '_form_select';
    // between the label of a selector option and its number (ui_list::CALC_OPTION_SEP)
    const OPTION_SEP = ' — ';
    // in a hint the place of the source number and a phrase shown as its number (ui_list::CALC_HINT_SOURCE and CALC_HINT_NUMBER_PATTERN)
    const HINT_SOURCE = '[n]';
    const HINT_NUMBER_PATTERN = /\{([^{}|]+)(\|number)?\}/g;
    // a placeholder of a hint with the unit behind it and the unit as a whole term of a hint, with the quoted unit for
    // %s (ui_list::CALC_HINT_OPERAND_PATTERN and CALC_HINT_UNIT_PATTERN)
    const HINT_OPERAND_PATTERN = '\\{[^{}]*\\}(?:\\s*%s)?';
    const HINT_UNIT_PATTERN = '(?<![\\p{L}\\p{N}/·⋅])(?<![/·⋅]\\()%s(?![\\p{L}\\p{N}/·⋅])(?!\\)[/·⋅])';
    const REGEX_SPECIAL_CHARS = /[.*+?^${}()|[\]\\\/]/g;
    // a chemical formula of the format e.g. CO2, but not as a part of a longer name e.g. CO2eq, and the elements whose
    // text shows no tag, the same as html_base CHEMICAL_FORMULA_PATTERN without the entity check, because a text node
    // has no entity, and PLAIN_TEXT_ELEMENTS
    const CHEMICAL_FORMULA_PATTERN = '(?<![\\p{L}\\p{N}])(?:%s)(?![\\p{L}\\p{N}])';
    const PLAIN_TEXT_ELEMENTS = 'script, style, title, textarea, option, svg';
    // the placeholders of a text (ui_list::CALC_TEXT_PATTERN) and the style of the verdict by its state (ui_list::CALC_VERDICT_STATES)
    const TEXT_PATTERN = /\{(num|source|result):([^{}]*)\}/g;
    const VERDICT_STATES = ['yes', 'no', 'open'];
    // the attribute of a part with the name of the triple that defines it, which the calculator editor reads (PART_ATTR there)
    const PART_ATTR = 'data-part';
    // the attribute of the add button of a repeated input with the name of its item triple
    const ADD_ATTR = 'data-add';
    // the attribute of the remove button of an instance of a repeated input with the name of the instance
    const REMOVE_ATTR = 'data-remove';
    // the attribute of the download button of a list with the name of the list (downloadNumbers)
    const DOWNLOAD_ATTR = 'data-download';
    // the attribute of the import button of a list without a unit box with the name of the list, the event with the
    // name and the text of the file that the page imports, the same as use_case_cases.js IMPORT_EVENT, the files that
    // the import reads (a bank report as csv or as zukunft.com json) and the separators of the cells of a csv, of which
    // the one that splits the line into the most cells is used (importFile)
    const IMPORT_ATTR = 'data-import';
    const IMPORT_EVENT = 'calculator-import';
    const IMPORT_ACCEPT = '.csv,.json';
    const IMPORT_CSV_SEPARATORS = [',', ';'];
    // a share times this is its percent e.g. 23 for 0.23, to round a share to the decimals of a percent
    const PERCENT = 100;
    // the decimals of a percent of a split of shares for settings without them, the same as shared_config DEFAULT_HIGH_ROUND
    const DEFAULT_HIGH_ROUND = 0;
    // in front of the phrase names of a number that the page adds for a new instance, which has no database id yet
    const NEW_ID_PREFIX = 'new: ';
    // the translated texts by their message id (system_page::CALC_PAGE_TEXT_IDS)
    const TXT = {
        inputs: 'calculator_inputs', assumptions: 'calculator_assumptions', result: 'calculator_result',
        details: 'calculator_details', sources: 'calculator_sources', more: '... more',
        copy_json: 'calculator_copy_json', copy_csv: 'calculator_copy_csv', remove: 'calculator_remove',
        added_not_saved: 'calculator_added_not_saved', added_no_number: 'calculator_added_no_number',
        removed_not_saved: 'calculator_removed_not_saved',
        unsaved_lost: 'calculator_unsaved_lost',
        import_new: 'calculator_import_new', import_missing: 'calculator_import_missing',
        diagram_final: 'calculator_diagram_final',
        case_name: 'calculator_case_name', case_failed: 'calculator_case_failed',
        check_value: 'calculator_check_value', check_expected: 'calculator_check_expected',
        check_calculated: 'calculator_check_calculated', check_status: 'calculator_check_status',
        check_match: 'calculator_check_match', check_differs: 'calculator_check_differs',
        scenarios: 'calculator_scenarios', own_numbers: 'calculator_own_numbers', instead_of: 'calculator_instead_of',
        measured: 'field_tag_measured', assumed: 'field_tag_assumed', converted: 'quality_mark_converted'
    };

    if (host === null || seed === null || settings === null) {
        return;
    }
    const KW = settings.keywords || {};
    // the phrases of a value that make it a property of a field and not the number of the field (ui_list::CALC_FIELD_PROPERTIES)
    const FIELD_PROPERTIES = [KW.limit_down, KW.limit_up, KW.step, KW.confidence, KW.decimals, KW.result_width];
    const VERB = settings.verbs || {};
    // the names of the phrase types that decide the unit and the format of a number
    const PT = settings.phrase_types || {};
    // per conversion of the system formulas the unit, the other unit, its text and the factor (number_format::unit_conversions)
    const CONVERSIONS = settings.conversions || [];
    const FMT = settings.format || {};
    const TEXTS = settings.texts || {};
    const FORM = settings.form || '';
    // the form of the assumption fields, an own one if the assumptions have their own save (system_page::calculator_assumption_form)
    const ASSUMPTION_FORM = settings.assumption_form || FORM;
    // the page of a word and of a triple without the id, which a unit links to (system_page::CALC_PAGE_UNIT_URL)
    const UNIT_URL = settings.unit_url || {};
    // the places and the forms of a unit in the order in which they win (triples::CALCULATOR_UNIT_PLACES and CALCULATOR_UNIT_FORMS)
    const UNIT_PLACES = [KW.unit_in_row, KW.unit_in_each_cell, KW.unit_in_all_cells, KW.unit_in_first_cell, KW.unit_in_last_cell];
    const UNIT_FORMS = [KW.unit_long, KW.unit_middle, KW.unit_short];

    /* ------------------------------------------------------------------ */
    /* the data of the seed                                                 */
    /* ------------------------------------------------------------------ */

    // each word and triple of the seed by its name, a triple without its own name by its generated name
    const phrases = new Map();
    // the triples by the name of their from phrase, which hold the properties and the items of a phrase
    const children = new Map();
    // per result the values and results that its operands select by the kind of the search and the names of the
    // operand, because they depend only on the phrases, the numbers of the page and the walked order, not on the
    // number of a value, so that a changed number calculates the results without a search (forgetFound)
    const foundOperands = new Map();
    let followerLinksCache = null;
    const kindsCache = new Map();
    // the values and results with all phrases of a cell and the fewest other phrases by the phrases of the cell, of
    // which a cell shows the number only if they have the same number, because the numbers change with each edit
    // (cellEntry)
    const cellCandidates = new Map();
    // the start of the key of a found operand by the kind of the search, and the separator of the names of an operand
    // or of a cell in the key, which no phrase name has (foundOperand and cellEntry)
    const OPERAND_KEY = {entry: 'entry:', list: 'list:', separator: '\n'};
    // the symbol of a unit e.g. kWh/a of kilowatthours per year, and the phrase that a symbol stands for
    const symbols = new Map();
    const owners = new Map();
    // the acronym of a phrase e.g. Jan of January, the first one like calculator::acronym
    const acronyms = new Map();
    (seed.words || []).forEach(function (w) {
        phrases.set(w.name, {name: w.name, id: String(w.id), type: w.type || '', description: w.description || '', impact: Number(w.impact) || 0});
    });
    (seed.triples || []).forEach(function (t) {
        const name = t.name || generatedName(t);
        const trp = {name: name, id: '-' + t.id, type: t.type || '', from: t.from, verb: t.verb, to: t.to, description: t.description || '', impact: Number(t.impact) || 0};
        addTriple(trp);
        if (t.verb === VERB.symbol) {
            symbols.set(t.to, t.from);
            owners.set(t.from, t.to);
        }
        if (t.verb === VERB.acronym && !acronyms.has(t.to)) {
            acronyms.set(t.to, t.from);
        }
    });
    // the numbers of the page: the values first, then the results, as the server resolves an operand; the stored number
    // of a value is what the save compares with, because a redraw of a field must not take a changed number as stored
    const pool = (seed.values || []).map(function (v) {
        return {id: String(v.id), words: v.words || [], number: v.number, stored: v.number, source: v.source || '', description: v.description || ''};
    }).concat((seed.results || []).map(function (r) {
        // the stored number is kept, so that a calculation that differs from it can be reported
        return {id: String(r.id), words: r.words || [], number: r.number, stored: r.number, formula: r.formula || '', context: r.context || [], result: true};
    }));
    const sources = new Map((seed.sources || []).map(function (s) {
        return [s.name, s];
    }));
    const formulas = new Map((seed.formulas || []).map(function (f) {
        return [f.name, f];
    }));
    const page = phrases.get(((seed.selection || [])[0] || {}).name || '');
    if (page === undefined) {
        return;
    }
    const base = page.from === undefined ? null : page.from;
    // the number that each input field sets by the name of the field, which an input changes
    const inputEntries = new Map();
    // per field of an order selector true if its chosen option walks the alternative order, and the same per option value (see walksAlternative)
    const chosenOrders = new Map();
    const orderOptions = new Map();
    // the names of the sources of the page in the order of their number (see sourceNames)
    let pageSources = [];
    // per name of a number field its phrase, which a preset sets
    const inputPhrases = new Map();
    // the names of the instances that the add button of a repeated input has added, which the save adds with their
    // numbers and, if the phrase is no instance of the repeated phrase yet, with their is a triple
    const addedInstances = new Set();
    // per instance of the database that the remove button has taken from the page the repeated phrase and its numbers
    // of the page, which the save excludes (removedHint) and an add gives back (addInstance)
    const removedInstances = new Map();
    // per instance that the add button has added with a split of the shares, the shares of the instances before the
    // add and the split share, which a remove of the instance gives back (restoreShares)
    const addSplits = new Map();
    // the phrases that an input item repeats e.g. child portfolio, read once, because kinds asks for each call (isRepeated)
    let repeatedNames = null;
    // the sensitivity table calculates the page once per cell, so only while the user has it open
    let sensitivityOpen = false;
    // the positions of the last import that are only in the file or only on the page, each as the message id of its
    // text and the names, which the warnings show until the next import (importFile)
    let importNotes = [];
    // the values and results that the results of the page use (see operandValues)
    let pageOperands = new Set();
    // the results of the page phrase, whose operands are the assumptions and whose formulas are the notes of the page
    const pageResults = pool.filter(function (e) {
        return e.result && e.words.indexOf(page.name) >= 0;
    });

    /* ------------------------------------------------------------------ */
    /* helpers                                                              */
    /* ------------------------------------------------------------------ */

    /* a triple of the seed or the is a triple of a new instance by its name and by its from phrase */
    function addTriple(trp) {
        phrases.set(trp.name, trp);
        if (!children.has(trp.from)) {
            children.set(trp.from, []);
        }
        children.get(trp.from).push(trp);
        forgetFound();
    }

    /* the operands and the candidates of a cell are searched again after a change of the phrases, of the numbers of
       the page e.g. by an added child or of the walked order, because each of them may select another value or result */
    function forgetFound() {
        foundOperands.clear();
        cellCandidates.clear();
        followerLinksCache = null;
        kindsCache.clear();
    }

    /* the values or results of an operand of the result as found before or else as the search finds them */
    function foundOperand(res, key, search) {
        let found = foundOperands.get(res);
        if (found === undefined) {
            found = new Map();
            foundOperands.set(res, found);
        }
        if (!found.has(key)) {
            found.set(key, search());
        }
        return found.get(key);
    }

    /* like the backend triple::generate_name, because the other objects name a triple without its own name so */
    function generatedName(t) {
        const result = t.verb === VERB.is ? t.from + ' (' + t.to + ')' : t.from + ' ' + t.verb + ' ' + t.to;
        return result;
    }

    function esc(text) {
        const result = String(text).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        return result;
    }

    /* the url of a link of the data or '' if its scheme is not allowed e.g. javascript:, the same check as html_base::url_scheme_allowed */
    function safeUrl(url) {
        // a browser ignores the control chars and spaces e.g. of 'java\tscript:', so the check does too
        const scheme = /^([a-z][a-z0-9+.\-]*):/i.exec(String(url).replace(/[\x00-\x20\x7f]/g, ''));
        const result = scheme === null || LINK_SCHEMES.includes(scheme[1].toLowerCase()) ? String(url) : '';
        return result;
    }

    function capital(name) {
        const result = name === '' ? '' : name.charAt(0).toUpperCase() + name.slice(1);
        return result;
    }

    /* part: the name of the triple that defines the part e.g. of an argument, so that a click in the preview of the
       calculator editor selects where the part is changed; empty for a part that the editor does not change */
    function block(tag, html, style, part) {
        const cls = style ? ' class="' + style + '"' : '';
        const attr = part ? ' ' + PART_ATTR + '="' + esc(part) + '"' : '';
        const result = '<' + tag + cls + attr + '>' + html + '</' + tag + '>';
        return result;
    }

    function idOf(name) {
        const phr = phrases.get(name);
        const result = phr === undefined ? '' : phr.id;
        return result;
    }

    /* ------------------------------------------------------------------ */
    /* the phrase types of the seed, which say how a number is stated       */
    /* ------------------------------------------------------------------ */

    /* true if the phrase has the type, never for a type that the type cache does not know */
    function hasType(name, typeName) {
        const phr = phrases.get(name);
        const result = Boolean(typeName) && phr !== undefined && phr.type === typeName;
        return result;
    }

    function isMeasure(name) {
        return hasType(name, PT.measure);
    }

    function isPercent(name) {
        return hasType(name, PT.percent);
    }

    /* a ratio unit e.g. "share (ratio)" is a percent triple, whose number is never shown times 100 */
    function isRatioUnit(name) {
        const result = isPercent(name) && (phrases.get(name) || {}).from !== undefined;
        return result;
    }

    /* a unit, a scaling or a time word says how a number is stated, not what it measures (ui_list::is_marker) */
    function isMarker(name) {
        const result = [PT.measure, PT.percent, PT.scaling, PT.scaling_hidden, PT.time].some(function (typeName) {
            return hasType(name, typeName);
        });
        return result;
    }

    /* ------------------------------------------------------------------ */
    /* the reader of the calculator triples (calculator.php)                */
    /* ------------------------------------------------------------------ */

    function triplesFrom(name) {
        const result = name === null || name === undefined ? [] : (children.get(name) || []);
        return result;
    }

    /* a triple from the calculator keyword is a keyword too, also a proposed one that the page does not show yet */
    function isKeyword(name) {
        const lists = [KW.input, KW.assumption, KW.column, KW.rowgroup, KW.detail];
        const props = [KW.label, KW.hint, KW.highlight, KW.signed];
        const phr = phrases.get(name);
        // a word has no from phrase, so without the root name every word would count as a keyword
        const fromRoot = KW.root !== undefined && phr !== undefined && phr.from === KW.root;
        const result = lists.indexOf(name) >= 0 || props.indexOf(name) >= 0 || fromRoot;
        return result;
    }

    /* the triple from the phrase to the keyword e.g. "PV installation label" */
    function property(name, keyword) {
        const result = triplesFrom(name).find(function (t) {
            return t.to === keyword;
        }) || null;
        return result;
    }

    function ownText(name, keyword) {
        const prop = property(name, keyword);
        const result = prop === null || prop.description === '' ? null : prop.description;
        return result;
    }

    function group(list) {
        const result = property(page.name, list) || property(base, list);
        return result;
    }

    function items(list) {
        const grp = group(list);
        const result = grp === null ? [] : subItems(grp.name, VERB.has);
        return result;
    }

    function subItems(name, verb) {
        const result = sorted(triplesFrom(name).filter(function (t) {
            return t.verb === verb && !isKeyword(t.to);
        }), true);
        return result;
    }

    function filterOf(item) {
        const flt = subItems(item.name, VERB.with);
        const result = flt.length === 0 ? null : flt[0].to;
        return result;
    }

    function label(item, grp) {
        let result = ownText(item.name, KW.label) || ownText(item.to, KW.label);
        if (result === null && grp) {
            const other = otherPhrase(item.to, grp.to);
            if (other !== null) {
                result = ownText(other, KW.label) || capital(other);
            }
        }
        return result || capital(item.to || '');
    }

    function hint(item) {
        const result = ownText(item.name, KW.hint) || ownText(item.to, KW.hint) || '';
        return result;
    }

    function hasFlag(item, flag) {
        const result = [item.name, item.to, filterOf(item)].some(function (name) {
            return property(name, flag) !== null;
        });
        return result;
    }

    function sideResults(item) {
        const result = [];
        [item.to, filterOf(item)].forEach(function (name) {
            triplesFrom(name).forEach(function (t) {
                if (t.verb === VERB.has && !isKeyword(t.to)) {
                    result.push(t.to);
                }
            });
        });
        return result;
    }

    function phraseLabel(name) {
        const result = ownText(name, KW.label) || acronyms.get(name) || capital(name);
        return result;
    }

    /* the options of a selector phrase as [phrase name, label] */
    function options(name) {
        let result = subItems(name, VERB.has).map(function (opt) {
            return [opt.to, label(opt)];
        });
        if (result.length === 0) {
            result = kinds(name).map(function (k) {
                return [k, phraseLabel(k)];
            });
        }
        return result;
    }

    /* the phrases that are a kind of the phrase e.g. the months of a detail table; of a repeated phrase only the
       instances of the page, so that each case has its own e.g. children (calculator::kinds) */
    function kinds(name) {
        const result = allKinds(name);
        return isRepeated(name) ? result.filter(function (instance) {
            return isInstance(name, instance);
        }) : result;
    }

    /* the phrases that are a kind of the phrase by their is a triple, also those that are no instance of the page */
    function allKinds(name) {
        const result = [];
        phrases.forEach(function (p) {
            if (p.verb === VERB.is && p.to === name) {
                result.push(p.from);
            }
        });
        return sorted(result, false);
    }

    /* true if the page has a number of the instance and of the value phrase of the repeat if it has one e.g. the target
       share of the first child, or if the add button has added it, because the is a triple only says that the phrase
       can be an instance (calculator::is_instance) */
    function isInstance(name, instance) {
        const valuePhrase = repeatValuePhrase(name);
        const wanted = valuePhrase === name ? [page.name, instance] : [page.name, instance, valuePhrase];
        return addedInstances.has(instance) || pool.some(function (e) {
            return !e.result && hasAll(e, wanted);
        });
    }

    /* the is a triple of an added instance that the save adds, undefined for a phrase that is an instance already */
    function newKindLink(instance, name) {
        return triplesFrom(instance).find(function (t) {
            return t.verb === VERB.is && t.to === name && !t.id;
        });
    }

    /* the option that the page phrase uses */
    function used(names) {
        const trp = triplesFrom(page.name).find(function (t) {
            return t.verb === VERB.uses && names.indexOf(t.to) >= 0;
        });
        const result = trp === undefined ? null : trp.to;
        return result;
    }

    function chosen(name) {
        const opts = options(name).map(function (o) {
            return o[0];
        });
        const result = used(opts) || name;
        return result;
    }

    function otherPhrase(name, grpName) {
        const phr = phrases.get(name);
        let result = null;
        if (phr !== undefined && phr.from !== undefined) {
            if (phr.from === grpName) {
                result = phr.to;
            } else if (phr.to === grpName) {
                result = phr.from;
            }
        }
        return result;
    }

    /* true if the chosen option of a selector has the flag alternative order e.g. the bank statement of the walk order */
    function walksAlternative() {
        const result = Array.from(chosenOrders.values()).indexOf(true) >= 0;
        return result;
    }

    /* the chosen option of an order selector; the operands are searched again only if the page walks another order,
       because the order decides the previous row of an operand */
    function chooseOrder(field, alternative) {
        const before = walksAlternative();
        chosenOrders.set(field, alternative);
        if (walksAlternative() !== before) {
            forgetFound();
        }
    }

    /* true if the option of the selector phrase has the flag alternative order */
    function isAlternativeOption(name, opt) {
        const item = subItems(name, VERB.has).find(function (t) {
            return t.to === opt;
        });
        const result = item !== undefined && hasFlag(item, KW.alternative_order);
        return result;
    }

    /* the follower triples of a phrase: its alternative follower triples instead while the page walks the alternative order and the phrase has one */
    function followTriples(name) {
        const ofVerb = function (verb) {
            return triplesFrom(name).filter(function (t) {
                return t.verb === verb;
            });
        };
        const alternative = walksAlternative() ? ofVerb(VERB.alternative) : [];
        const result = alternative.length > 0 ? alternative : ofVerb(VERB.follow);
        return result;
    }

    /* the longest follower chain first, then the other items by their label (calculator::sorted) */
    /* the nearest phrase of the list before the phrase in its follower chain, also over phrases of other lists, null if there is none (calculator::previous_in_list) */
    function previousInList(name, keys) {
        const seen = [name];
        let cur = name;
        let result = null;
        while (cur !== null && result === null) {
            const trp = followTriples(cur).filter(function (t) {
                return seen.indexOf(t.to) < 0;
            }).pop();
            cur = trp === undefined ? null : trp.to;
            if (cur !== null && keys.indexOf(cur) >= 0) {
                result = cur;
            }
            seen.push(cur);
        }
        return result;
    }

    function sorted(list, asItems) {
        const keyOf = function (x) {
            return asItems ? x.name : x;
        };
        const keys = list.map(keyOf);
        const next = new Map();
        list.forEach(function (x) {
            followTriples(keyOf(x)).forEach(function (t) {
                if (keys.indexOf(t.to) >= 0) {
                    next.set(t.to, keyOf(x));
                }
            });
            // a row can follow a row of another kind e.g. a stock after a bond, which keeps the order of the stocks
            if (!asItems && Array.from(next.values()).indexOf(keyOf(x)) < 0) {
                const prev = previousInList(keyOf(x), keys);
                if (prev !== null) {
                    next.set(prev, keyOf(x));
                }
            }
        });
        const followers = Array.from(next.values());
        let chain = [];
        keys.forEach(function (k) {
            if (followers.indexOf(k) < 0) {
                const ids = [k];
                while (next.has(ids[ids.length - 1]) && ids.indexOf(next.get(ids[ids.length - 1])) < 0) {
                    ids.push(next.get(ids[ids.length - 1]));
                }
                if (ids.length > 1 && ids.length > chain.length) {
                    chain = ids;
                }
            }
        });
        const rest = list.filter(function (x) {
            return chain.indexOf(keyOf(x)) < 0;
        }).map(function (x) {
            const lbl = asItems ? label(x) : phraseLabel(x);
            return [lbl + ' ' + idOf(keyOf(x)), x];
        }).sort(function (a, b) {
            return a[0] < b[0] ? -1 : (a[0] > b[0] ? 1 : 0);
        }).map(function (r) {
            return r[1];
        });
        const inChain = chain.map(function (k) {
            return list[keys.indexOf(k)];
        });
        return inChain.concat(rest);
    }

    /* ------------------------------------------------------------------ */
    /* the numbers of the page by a plain match of their phrases            */
    /* ------------------------------------------------------------------ */

    function hasAll(entry, names) {
        const result = names.every(function (n) {
            return entry.words.indexOf(n) >= 0;
        });
        return result;
    }

    /* the entries of the fewest words, or null with a warning if they are not one number (ui_list::calculator_result) */
    function onlyOne(best, what) {
        const numbers = new Set(best.map(function (e) {
            return String(e.number);
        }));
        let result = best.length === 0 ? null : best[0];
        if (numbers.size > 1) {
            console.warn('the data selects several numbers for ' + what + ': ' + Array.from(numbers).join(', '));
            result = null;
        }
        return result;
    }

    /* the number of a cell: the value or result with all the phrases of the cell and the fewest other phrases */
    function cellEntry(names) {
        const wanted = names.filter(function (n) {
            return n;
        });
        const key = wanted.join(OPERAND_KEY.separator);
        if (!cellCandidates.has(key)) {
            cellCandidates.set(key, searchCellCandidates(wanted));
        }
        return onlyOne(cellCandidates.get(key), wanted.join(', '));
    }

    /* the values and results with all the phrases of the cell and the fewest other phrases */
    function searchCellCandidates(wanted) {
        let best = [];
        pool.forEach(function (e) {
            if (hasAll(e, wanted)) {
                if (best.length === 0 || e.words.length < best[0].words.length) {
                    best = [e];
                } else if (e.words.length === best[0].words.length) {
                    best.push(e);
                }
            }
        });
        return best;
    }

    /* the value of a field: the operand of a result of the page first, so that a changed field changes the results, then with the page phrase
       before a part of the page triple, then with the fewest other phrases (ui_list::calculator_value);
       onlyOneNumber true for no value if the values that rank the same have different numbers, else the first in the preferred order */
    function fieldEntry(name, onlyOneNumber) {
        const sorted = bestEntries(name);
        const result = onlyOneNumber ? onlyOne(sorted, name) : (sorted[0] || null);
        return result;
    }

    /* the values of a field that differ only by their unit e.g. the six exchange rates, each with an input in the box;
       none for a single value and for values that differ also by another phrase (ui_list::calculator_unit_values) */
    function unitEntries(name) {
        const best = bestEntries(name);
        const keys = new Set(best.map(function (e) {
            // the names without the unit as json, because a phrase name may contain any separator (ui_list::names_without_unit)
            return JSON.stringify(e.words.filter(function (w) {
                return !isMeasure(w) && !isRatioUnit(w) && !isPercent(w);
            }).sort());
        }));
        const result = best.length > 1 && keys.size === 1 ? best : [];
        return result;
    }

    /* the values of fieldEntry that rank the same, in the preferred order (ui_list::calculator_best_values) */
    function bestEntries(name) {
        const props = FIELD_PROPERTIES;
        const parts = [page.from, page.to].filter(function (p) {
            return p;
        });
        let best = [];
        let bestRank = null;
        pool.forEach(function (e) {
            const isField = !e.result && e.words.indexOf(name) >= 0 && hasFieldValuePhrases(name, e)
                && !props.some(function (p) {
                    return e.words.indexOf(p) >= 0;
                });
            if (isField) {
                const pageRank = e.words.indexOf(page.name) >= 0 ? 0 : (parts.some(function (p) {
                    return e.words.indexOf(p) >= 0;
                }) ? 1 : 2);
                const context = e.words.filter(function (w) {
                    return w !== name && !isMarker(w);
                }).length;
                const operandRank = pageOperands.has(e) ? 0 : 1;
                const rank = [operandRank, pageRank, context, e.words.length];
                const cmp = bestRank === null ? -1 : compareRank(rank, bestRank);
                if (cmp < 0) {
                    best = [e];
                    bestRank = rank;
                } else if (cmp === 0) {
                    best.push(e);
                }
            }
        });
        // e.g. the six exchange rates of the same rank, each with an input in the box (unitEntries)
        const result = sortedEntries(best);
        return result;
    }

    /* the numbers in the preferred order: the bigger impact first, then by the unit, the bigger number and the phrase names (sandbox_value::sorted) */
    function sortedEntries(entries) {
        const result = entries.slice().sort(function (a, b) {
            return impactOf(b) - impactOf(a)
                || textCompare(unitKey(a), unitKey(b))
                || Number(b.number) - Number(a.number)
                || textCompare(a.words.slice().sort().join(', '), b.words.slice().sort().join(', '));
        });
        return result;
    }

    /* the biggest impact of the phrases of a number, 0 for a phrase without one (sandbox_value::impact) */
    function impactOf(entry) {
        const result = entry.words.reduce(function (max, w) {
            return Math.max(max, (phrases.get(w) || {impact: 0}).impact);
        }, 0);
        return result;
    }

    /* -1, 0 or 1 like strcmp, because the preferred order must not depend on the language of the browser */
    function textCompare(a, b) {
        const result = a < b ? -1 : (a > b ? 1 : 0);
        return result;
    }

    function compareRank(a, b) {
        let result = 0;
        a.forEach(function (x, i) {
            if (result === 0 && x !== b[i]) {
                result = x < b[i] ? -1 : 1;
            }
        });
        return result;
    }

    /* false if a triple of the field names a phrase that the value of the field must have, which the value lacks */
    function hasFieldValuePhrases(name, entry) {
        const result = triplesFrom(name).every(function (trp) {
            const isValuePhrase = property(trp.name, KW.value_phrases) !== null;
            return !isValuePhrase || entry.words.indexOf(trp.to) >= 0;
        });
        return result;
    }

    function fieldType(name) {
        const prop = triplesFrom(name).find(function (t) {
            return t.to === KW.selector;
        });
        const result = prop === undefined ? '' : KW.selector;
        return result;
    }

    /* a limit or the step of a field e.g. the value of PV capacity and field step */
    function fieldProperty(name, prop) {
        const entry = cellEntry([name, prop]);
        const result = entry === null ? null : entry.number;
        return result;
    }

    /* a property of a field by its input item first, because the field phrase is shared with other pages, e.g. the
       range of the USD/CHF rate of the ABB page is no range of the DKK rate of the portfolio split (ui_list::item_property) */
    function itemProperty(item, name, prop) {
        const own = fieldProperty(item.name, prop);
        const result = own === null ? fieldProperty(name, prop) : own;
        return result;
    }

    /* the unit text of a number: the symbol of its measure or ratio unit, else the name of its percent word (ui_list::unit_name) */
    function unitOf(entry) {
        let result = '';
        entry.words.forEach(function (w) {
            if (result === '' && (isMeasure(w) || isRatioUnit(w) || hasType(w, PT.factor))) {
                result = unitTextOf(w);
            } else if (result === '' && isPercent(w)) {
                result = w;
            }
        });
        return scaledUnit(result, entry);
    }

    /* the name of the scaling of the number before the unit e.g. "billion $" or "billion" alone, because the number is stated in the scaling (ui_list::scaled_unit) */
    function scaledUnit(unit, entry) {
        const scaling = entry.words.find(function (w) {
            return hasType(w, PT.scaling);
        }) || '';
        const result = (scaling + ' ' + unit).trim();
        return result;
    }

    /* the unit word of a number: its measure, ratio unit or factor, null for a number without one (ui_list::unit_phrase_of) */
    function unitWordOf(entry) {
        const result = entry.words.find(function (w) {
            return isMeasure(w) || isRatioUnit(w) || hasType(w, PT.factor);
        }) || null;
        return result;
    }

    /* the symbol of a phrase e.g. "mio" of million, for a quotient or a product without an own symbol the symbols of
       its parts e.g. "kWh/kWp·a" of {{kWh per kWp} per year}, '' if it has none (phrase::symbol_name) */
    function symbolOf(name) {
        const phr = phrases.get(name) || {};
        const op = derivedOperator(name);
        let result = symbols.get(name) || '';
        if (op === UNIT_DIV && derivedOperator(phr.from) === UNIT_DIV) {
            // a unit symbol has one slash only, so the second divisor is joined by the middle dot
            result = unitTextOf(phr.from) + UNIT_DIVISOR_JOIN + unitPartText(phr.to);
        } else if (op !== '') {
            result = unitPartText(phr.from) + op + unitPartText(phr.to);
        }
        return result;
    }

    /* the operator of the symbol that is derived for a phrase: "/" for per, "⋅" for times, '' for a phrase with an own
       symbol or another phrase (phrase::derived_operator) */
    function derivedOperator(name) {
        const phr = phrases.get(name) || {};
        let result = '';
        if (!symbols.has(name) && phr.from && phr.to && phr.verb === VERB.per) {
            result = UNIT_DIV;
        } else if (!symbols.has(name) && phr.from && phr.to && phr.verb === VERB.times) {
            result = UNIT_TIMES;
        }
        return result;
    }

    /* the symbol of a unit or a scaling e.g. "tn" or "USD/a", else its name (phrase::unit_text) */
    function unitTextOf(name) {
        return symbolOf(name) || name;
    }

    /* the unit text of a part of a quotient or a product, in brackets if it is derived itself e.g. "CHF/(kW⋅h)" (phrase::unit_part_text) */
    function unitPartText(name) {
        const text = unitTextOf(name);
        const result = derivedOperator(name) === '' ? text : '(' + text + ')';
        return result;
    }

    /* write the digits of each chemical formula in the texts below the element as subscript e.g. CO2 as CO<sub>2</sub>
       like the server page; a lowered formula is no match any more (html_base::chemical_formula_subscript) */
    function lowerChemicalDigits(root) {
        const names = FMT.chemical_formulas || [];
        if (names.length > 0) {
            const quoted = names.map(function (name) {
                return name.replace(REGEX_SPECIAL_CHARS, '\\$&');
            });
            const pattern = new RegExp(CHEMICAL_FORMULA_PATTERN.replace('%s', quoted.join('|')), 'gu');
            const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
            const nodes = [];
            while (walker.nextNode()) {
                nodes.push(walker.currentNode);
            }
            nodes.filter(function (node) {
                return node.parentElement !== null && node.parentElement.closest(PLAIN_TEXT_ELEMENTS) === null;
            }).forEach(function (node) {
                const parts = node.nodeValue.split(pattern);
                const found = node.nodeValue.match(pattern) || [];
                if (found.length > 0) {
                    node.replaceWith(...parts.flatMap(function (part, i) {
                        return i < found.length ? [part, subscriptDigits(found[i])] : [part];
                    }));
                }
            });
        }
    }

    /* the name of a chemical formula with its digits as subscript e.g. CO<sub>2</sub> (html_base::digits_as_subscript) */
    function subscriptDigits(name) {
        const result = document.createDocumentFragment();
        name.split(/(\d+)/).forEach(function (part, i) {
            if (i % 2 === 1) {
                const sub = document.createElement('sub');
                sub.textContent = part;
                result.append(sub);
            } else if (part !== '') {
                result.append(part);
            }
        });
        return result;
    }

    /* the scaling and the unit in the form of the row e.g. "trillion USD per year", "tn USD per year" or "tn USD/a";
       shortText: the text of the unit in the short form if it is known already e.g. of a converted unit (ui_list::formed_unit) */
    function formedUnit(entry, unit, form, shortText) {
        const unitText = unit === null ? '' : (form === KW.unit_short ? (shortText || unitTextOf(unit)) : unit);
        const scaling = entry.words.find(function (w) {
            return hasType(w, PT.scaling);
        }) || '';
        const scalingText = scaling === '' ? '' : (form === KW.unit_long ? scaling : unitTextOf(scaling));
        return (scalingText + ' ' + unitText).trim();
    }

    /* the page of the unit phrase of a number, '' for a share or a number without unit (ui_list::unit_url) */
    function unitUrl(entry, fmt) {
        const name = isPercentEntry(entry) ? null : (fmt.unit !== null && fmt.unit !== undefined ? fmt.unit : unitWordOf(entry));
        // a converted unit e.g. tonne may have no number on the page, so its id comes with the conversion
        const converted = name !== null && fmt.id ? {id: fmt.id} : undefined;
        const phr = name === null ? undefined : (phrases.get(name) || converted);
        let result = '';
        if (phr !== undefined && phr.id.startsWith('-')) {
            result = (UNIT_URL.triple || '') + '&' + ID_VAR + '=' + phr.id.substring(1);
        } else if (phr !== undefined) {
            result = (UNIT_URL.word || '') + '&' + ID_VAR + '=' + phr.id;
        }
        // with the user like every link of the page (html_base::url_with_user)
        if (result !== '' && UNIT_URL.user > 0) {
            result += '&' + USER_VAR + '=' + UNIT_URL.user;
        }
        return result;
    }

    /* the unit keyword of the row, else of its row group, else of the page phrase or its base, '' if none has one (calculator::unit_setting) */
    function unitSetting(keywords, row, grp) {
        let result = '';
        [row, grp].forEach(function (item) {
            keywords.forEach(function (kw) {
                if (result === '' && kw && item && hasFlag(item, kw)) {
                    result = kw;
                }
            });
        });
        [page.name, base].forEach(function (name) {
            keywords.forEach(function (kw) {
                if (result === '' && kw && name !== null && property(name, kw) !== null) {
                    result = kw;
                }
            });
        });
        return result;
    }

    /* the measure unit of a number, which a column may convert e.g. kg to tonne */
    function measureOf(entry) {
        const result = entry.words.find(isMeasure) || null;
        return result;
    }

    function isPercentEntry(entry) {
        return entry.words.some(isPercent);
    }

    /* the number of a field or an option: a share with the percent decimals e.g. 0.90 (ui_list::field_decimals) */
    function fieldNumber(entry) {
        const result = isPercentEntry(entry) ? Number(entry.number).toFixed(FMT.percent_decimals) : String(entry.number);
        return result;
    }

    /* the number as a number field shows it: a share in percent e.g. 35 for the stored ratio 0.35 (ui_list::field_shown) */
    function fieldShown(num, entry) {
        const result = showsPercent(entry) ? String(parseFloat((Number(num) * 100).toFixed(12))) : String(num);
        return result;
    }

    /* true if a number field shows the number in percent, but not for a ratio unit e.g. share (ratio) (ui_list::shows_percent) */
    function showsPercent(entry) {
        return isPercentEntry(entry) && !entry.words.some(isRatioUnit);
    }

    /* the unit behind a number field (ui_list::field_unit) */
    function fieldUnit(entry) {
        return showsPercent(entry) ? UNIT_PERCENT : unitOf(entry);
    }

    /* the unit that a number field shows, the symbol of the percent phrase of a share e.g. "%/a", while the save reads % (ui_list::field_unit_text) */
    function fieldUnitText(entry) {
        const word = showsPercent(entry) ? entry.words.find(isPercent) : undefined;
        const result = (word === undefined ? '' : symbolOf(word)) || fieldUnit(entry);
        return result;
    }

    /* the number of the source of a value in the source list of the page e.g. [2] */
    function sourceRef(entry) {
        const pos = entry === null ? -1 : pageSources.indexOf(entry.source);
        const result = pos < 0 ? '' : '[' + (pos + 1) + ']';
        return result;
    }

    /* the numbers of the source of a field value, else of the values it is based on e.g. [5][6], and of a result the
       ones of its operands, because a result has no source of its own (ui_list::field_source_refs) */
    function fieldSourceRefs(name, entry) {
        const basis = entry !== null && entry.result ? resultOperands(entry) : basisEntries(name, entry);
        const refs = [sourceRef(entry)].concat(basis.map(sourceRef));
        const result = refs.filter(function (r, i) {
            return refs.indexOf(r) === i;
        }).join('');
        return result;
    }

    /* the names of the unit, scaling and percent phrases of a number in alphabetic order (sandbox_value::unit_key) */
    function unitKey(entry) {
        const result = entry.words.filter(function (w) {
            return isMeasure(w) || isPercent(w) || hasType(w, PT.scaling) || hasType(w, PT.scaling_hidden);
        }).sort().join(', ');
        return result;
    }

    /* the measured values that an assumed field value is based on: the values of the field phrase with the same unit and a
       source, but no property of the field, ordered by their phrase names (ui_list::calculator_basis_values) */
    function basisEntries(name, entry) {
        let result = [];
        if (entry !== null && !entry.result && !entry.source) {
            const unit = unitKey(entry);
            result = pool.filter(function (e) {
                const noProperty = !FIELD_PROPERTIES.some(function (p) {
                    return e.words.indexOf(p) >= 0;
                });
                return !e.result && e.source && noProperty && e.words.indexOf(name) >= 0 && unitKey(e) === unit;
            }).sort(function (a, b) {
                const keyA = a.words.slice().sort().join(', ');
                const keyB = b.words.slice().sort().join(', ');
                return keyA < keyB ? -1 : (keyA > keyB ? 1 : 0);
            });
        }
        return result;
    }

    /* the sources of the page in the order of their first use: the values of the number fields of
       the inputs and of the listed assumptions, then the operands of the results (ui_list::calculator_source_ids) */
    function sourceNames() {
        let fieldValues = [];
        items(KW.input).concat(items(KW.assumption)).forEach(function (item) {
            if (fieldType(item.to) === KW.selector) {
                const withoutOwn = !optionsAreKinds(item.to);
                fieldValues = fieldValues.concat(options(item.to).map(function (o) {
                    return optionEntry(item.to, o[0], withoutOwn);
                }).filter(hasUnit));
            } else {
                const entry = fieldEntry(item.to);
                fieldValues = fieldValues.concat([entry], unitEntries(item.to), basisEntries(item.to, entry));
            }
        });
        const result = textSources();
        fieldValues.concat(operandValues()).forEach(function (e) {
            if (e !== null && sources.has(e.source) && result.indexOf(e.source) < 0) {
                result.push(e.source);
            }
        });
        return result;
    }

    /* ------------------------------------------------------------------ */
    /* the calculation of the results from their formulas (formula_calc)    */
    /* ------------------------------------------------------------------ */

    // the terms of an expression e.g. "PV capacity" or "battery charge", "January" (formula_calc::operand_pattern)
    const OPERAND_PATTERN = /"[^"]+"(?:\s*,\s*"[^"]+")*/g;
    // one number, one char of the arithmetic or of a condition or a math function between the operands (formula_calc::TOKEN_PATTERN)
    const TOKEN_PATTERN = /\s*(\d+(?:\.\d+)?|[-+*\/()^=&|;]|min|max|if|abs|cos|exp|floor|ln|log|round|sec|sin|sqrt|sum|count|mean|largest|smallest)/y;
    // the math functions, the separator of their arguments and the power (the chars::FUNC_* and chars::POW)
    const FUNC_MIN = 'min';
    const FUNC_MAX = 'max';
    const FUNC_IF = 'if';
    const FUNC_ARG_SEPARATOR = ';';
    const POWER = '^';
    // the logarithm like arithmetic::log_number, to the base 10 if no base is given
    const LOG_NUMBER = (nums) => nums.length === 1 ? Math.log10(nums[0]) : (nums.length === 2 && nums[1] > 0 && nums[1] !== 1 ? Math.log(nums[0]) / Math.log(nums[1]) : NaN);
    // the functions of a list like arithmetic::list_number, a plain operand stands for all its values, except a second number of the same fact (words::LIST_FUNCTION_EXCLUDED)
    const LIST_NUMBER = {sum: (nums) => nums.reduce((a, b) => a + b, 0), count: (nums) => nums.length, mean: (nums) => nums.reduce((a, b) => a + b, 0) / nums.length, largest: (nums) => nums.length === 0 ? NaN : Math.max(...nums), smallest: (nums) => nums.length === 0 ? NaN : Math.min(...nums)};
    const LIST_ARGUMENT_START = /\b(?:sum|count|mean|largest|smallest)\s*\([^()]*$/;
    const LIST_ARGUMENTS_PLAIN = /\b(?:sum|count|mean|largest|smallest)\s*\(\s*(?:x|-?\d+(?:\.\d+)?)\s*(?:;\s*(?:x|-?\d+(?:\.\d+)?)\s*)*\)/g;
    const LIST_FUNCTION = /\b(?:sum|count|mean|largest|smallest)\s*\(/;
    const LIST_EXCLUDED = ['variance low (system)', 'variance high (system)', 'confidence'];
    const LIST_EXCLUDED_SET = new Set(LIST_EXCLUDED);
    // round and floor take their argument without the float noise below these decimals like arithmetic::ROUND_NOISE_DECIMALS,
    // the same decimals as an operand of a calculation; toFixed rounds the exact binary value like the php round
    const ROUND_NOISE_DECIMALS = 12;
    const WITHOUT_NOISE = (x) => Number(x.toFixed(ROUND_NOISE_DECIMALS));
    // the functions of one number like arithmetic::one_number, so also round away from zero and an angle in radian
    const ONE_NUMBER = {abs: Math.abs, cos: Math.cos, exp: Math.exp, floor: (x) => Math.floor(WITHOUT_NOISE(x)), ln: Math.log, log: Math.log10, round: (x) => Math.sign(x) * Math.round(Math.abs(WITHOUT_NOISE(x))), sec: (x) => 1 / Math.cos(x), sin: Math.sin, sqrt: Math.sqrt};
    // the char between the result and the calculation of a formula (chars::CHAR_CALC)
    const CHAR_CALC = '=';
    // the decimals of a compare, the same as formula_calc::DECIMALS
    const CALC_DECIMALS = 2;

    function operandNames(term) {
        const result = term.replace(/"/g, '').split(',').map(function (n) {
            return n.trim();
        });
        return result;
    }

    function findCalcEqual(text) {
        let result = -1;
        let inQuotes = false;
        for (let i = 0; i < text.length; i++) {
            const ch = text[i];
            if (ch === '"') {
                inQuotes = !inQuotes;
            } else if (result < 0 && !inQuotes && ch === CHAR_CALC) {
                result = i;
            }
        }
        return result;
    }

    function calculation(res) {
        const frm = formulas.get(res.formula);
        const text = frm === undefined ? '' : String(frm.expression || '');
        const pos = findCalcEqual(text);
        const result = pos < 0 || res.context.length === 0 ? '' : text.slice(pos + 1);
        return result;
    }

    /* the value or result of the operand of the result, searched only once (foundOperand) */
    function operandEntry(names, res) {
        return foundOperand(res, OPERAND_KEY.entry + names.join(OPERAND_KEY.separator), function () {
            return searchOperandEntry(names, res);
        });
    }

    /* the value or result with all names of the operand, all of whose phrases are in the context of the result,
       with the fewest phrases that neither the operand nor the result names and on a tie the first (formula_calc::value_of) */
    function searchOperandEntry(names, res) {
        const selected = priorSelect(names, res.context);
        let result = null;
        let fewestForeign = Infinity;
        pool.forEach(function (e) {
            const matches = e !== res && hasAll(e, selected.names) && e.words.every(function (w) {
                return selected.context.indexOf(w) >= 0;
            });
            const foreign = e.words.filter(function (w) {
                return selected.names.indexOf(w) < 0 && res.words.indexOf(w) < 0;
            }).length;
            if (matches && foreign < fewestForeign) {
                result = e;
                fewestForeign = foreign;
            }
        });
        return result;
    }

    /* the one phrase of the context in a follower chain for an operand with the name prior, else null (prior_operand::chain_phrase) */
    function priorChainPhrase(names, context) {
        let result = null;
        if (names.length > 1 && names.indexOf(PRIOR_NAME) >= 0) {
            const links = followerLinks();
            const found = context.filter(function (w) {
                return links.some(function (p) {
                    return p.from === w || p.to === w;
                });
            });
            const before = found.length !== 1 ? [] : links.filter(function (p) {
                return p.from === found[0];
            }).map(function (p) {
                return p.to;
            });
            // two different previous phrases make the previous row not clear (prior_operand::UNCLEAR)
            result = found.length === 1 && new Set(before).size < 2 ? found[0] : null;
        }
        return result;
    }

    /* the phrase before a phrase in its follower chain, null for the first phrase */
    function priorOf(name) {
        const trp = followerLinks().find(function (p) {
            return p.from === name;
        });
        return trp === undefined ? null : trp.to;
    }

    /* the triples of the follower chains, for a phrase with an alternative follower triple the one of the order that the page walks */
    function followerLinks() {
        if (followerLinksCache === null) {
            const chainVerbs = new Set([VERB.follow, VERB.alternative]);
            const froms = new Set(Array.from(phrases.values()).filter(function (p) {
                return p.from !== undefined && chainVerbs.has(p.verb);
            }).map(function (p) {
                return p.from;
            }));
            let result = [];
            froms.forEach(function (name) {
                result = result.concat(followTriples(name));
            });
            followerLinksCache = result;
        }
        return followerLinksCache;
    }

    /* the names and the context that select the number of an operand (prior_operand::select) */
    function priorSelect(names, context) {
        const phr = priorChainPhrase(names, context);
        const before = phr === null ? null : priorOf(phr);
        let result = {names: names, context: context};
        if (before !== null) {
            result = {
                names: names.filter(function (n) {
                    return n !== PRIOR_NAME;
                }).concat([before]),
                context: context.filter(function (w) {
                    return w !== phr;
                }).concat([before])
            };
        }
        return result;
    }

    /* true if the operand reads the previous row of the first row, which is the number 0 (prior_operand::is_first) */
    function priorIsFirst(names, context) {
        const phr = priorChainPhrase(names, context);
        return phr !== null && priorOf(phr) === null;
    }

    /* the values and results with all names of the operand and the context of the result or a kind of them e.g. the walk rows
       of LISP for the stocks, without a second number of the same fact, so a result of the phrases of a value only once,
       which the pool lists first, and never a result of the formula that is calculated, because its stored number is the
       result before this calculation (formula_calc::list_values); searched only once (foundOperand) */
    function listEntries(names, res) {
        return foundOperand(res, OPERAND_KEY.list + names.join(OPERAND_KEY.separator), function () {
            return searchListEntries(names, res);
        });
    }

    function searchListEntries(names, res) {
        const selected = priorSelect(names, res.context);
        const wanted = selected.names.concat(selected.context);
        const result = [];
        const seen = new Set();
        pool.forEach(function (e) {
            const isExcluded = e.words.some(function (w) {
                return LIST_EXCLUDED_SET.has(w);
            });
            const isOwn = e.result === true && e.formula === res.formula;
            if (!isExcluded && !isOwn && !seen.has(e.id) && hasAllKinds(e, wanted)) {
                seen.add(e.id);
                result.push(e);
            }
        });
        return withFewestPhrases(result);
    }

    /* the entries without one whose phrases include all phrases of another entry, because it is the same fact with a
       qualifier e.g. the expected count of the split agreement next to the count of the walk (phrase_kinds::with_fewest_phrases) */
    function withFewestPhrases(entries) {
        return entries.filter(function (e) {
            return !entries.some(function (other) {
                return other.words.length < e.words.length && other.words.every(function (w) {
                    return e.words.indexOf(w) >= 0;
                });
            });
        });
    }

    /* each wanted phrase is a phrase of the number or a phrase that one of them is a kind of (phrase_kinds::has_all) */
    function hasAllKinds(entry, wanted) {
        const known = withKinds(entry.words);
        const result = wanted.every(function (w) {
            return known.has(w);
        });
        return result;
    }

    /* the names and every phrase that they are a kind of over all levels, each once, so that a loop of links ends
       e.g. LISP, stock and holding (phrase_kinds::with_kinds); cached per name until forgetFound() */
    function withKinds(names) {
        const result = new Set();
        names.forEach(function (name) {
            if (!kindsCache.has(name)) {
                const one = new Set([name]);
                const open = [name];
                while (open.length > 0) {
                    (children.get(open.shift()) || []).forEach(function (t) {
                        if (t.verb === VERB.is && !one.has(t.to)) {
                            one.add(t.to);
                            open.push(t.to);
                        }
                    });
                }
                kindsCache.set(name, one);
            }
            kindsCache.get(name).forEach(function (k) {
                result.add(k);
            });
        });
        return result;
    }

    /* each list function has only plain operands or numbers as arguments (arithmetic::list_args_are_plain) */
    function listsArePlain(exp) {
        const rest = exp.replace(OPERAND_PATTERN, 'x').replace(LIST_ARGUMENTS_PLAIN, '');
        return !LIST_FUNCTION.test(rest);
    }

    /* the values and results that the results of the page use, each once */
    function operandValues() {
        const result = [];
        pageResults.forEach(function (res) {
            resultOperands(res).filter(function (e) {
                return result.indexOf(e) < 0;
            }).forEach(function (e) {
                result.push(e);
            });
        });
        return result;
    }

    /* the values and results that the calculation of one result uses, each once (formula_calc::operands) */
    function resultOperands(res) {
        const result = [];
        const exp = calculation(res);
        OPERAND_PATTERN.lastIndex = 0;
        let found = OPERAND_PATTERN.exec(exp);
        while (found !== null) {
            const names = operandNames(found[0]);
            const entry = operandEntry(names, res);
            const entries = LIST_ARGUMENT_START.test(exp.slice(0, found.index)) ? listEntries(names, res) : (entry === null ? [] : [entry]);
            entries.filter(function (e) {
                return result.indexOf(e) < 0;
            }).forEach(function (e) {
                result.push(e);
            });
            found = OPERAND_PATTERN.exec(exp);
        }
        return result;
    }

    /* the number of a result calculated with the numbers of the page, its operand results calculated first, or null if an operand is missing;
       done is null for the check of the stored results, which uses the stored numbers of the operand results like ui_list::check_results */
    function calculated(res, done, open) {
        let result = null;
        if (done !== null && done.has(res)) {
            result = done.get(res);
        } else if (!open.has(res) && calculation(res) !== '') {
            open.add(res);
            let missing = false;
            const text = calculation(res).replace(OPERAND_PATTERN, function (term, start, all) {
                if (LIST_ARGUMENT_START.test(all.slice(0, start))) {
                    // a result of the list is calculated again like one operand, so that a sum follows the walk of the inputs
                    const nums = listEntries(operandNames(term), res).map(function (e) {
                        const n = operandNumber(e, done, open);
                        if (n === null) {
                            missing = true;
                            return '0';
                        }
                        return n.toFixed(12);
                    });
                    missing = missing || nums.length === 0;
                    return nums.length === 0 ? '0' : nums.join(FUNC_ARG_SEPARATOR);
                }
                const names = operandNames(term);
                const entry = operandEntry(names, res);
                // the first row has no previous row and the number 0
                const first = entry === null && priorIsFirst(names, res.context);
                const num = first ? 0 : (entry === null ? null : operandNumber(entry, done, open));
                missing = missing || num === null;
                return num === null ? '0' : '(' + num.toFixed(12) + ')';
            });
            missing = missing || !listsArePlain(calculation(res));
            result = missing ? null : evaluate(text);
            open.delete(res);
            if (done !== null) {
                done.set(res, result);
            }
        }
        return result;
    }

    /* the number of an operand: a value as entered, a result as stored for the check or else
       calculated, and without a calculation e.g. a modelled result as stored */
    function operandNumber(entry, done, open) {
        let result = entry.number === null || entry.number === undefined ? null : Number(entry.number);
        if (entry.result) {
            const num = done === null ? null : calculated(entry, done, open);
            if (num !== null) {
                result = num;
            } else if (entry.stored === null || entry.stored === undefined) {
                result = null;
            } else {
                result = Number(entry.stored);
            }
        }
        return result;
    }

    /* the check of the page start: each result with the stored numbers of the results it uses, so
       that only a stored number that differs is replaced and reported (ui_list::check_results) */
    function checkResults() {
        const scale = Math.pow(10, CALC_DECIMALS);
        pool.filter(function (e) {
            return e.result;
        }).forEach(function (res) {
            const num = calculated(res, null, new Set());
            if (num !== null && Math.round(num * scale) !== Math.round(Number(res.stored) * scale)) {
                console.warn('the stored result ' + res.words.join(', ') + ' is ' + res.stored + ', but the page calculates ' + num);
                res.number = num;
            }
        });
    }

    /* after a changed input every result again, the results that a result uses first */
    function recalculate() {
        const done = new Map();
        pool.filter(function (e) {
            return e.result;
        }).forEach(function (res) {
            const num = calculated(res, done, new Set());
            res.number = num === null ? res.stored : num;
        });
    }

    /* the arithmetic of shared/calc/arithmetic.php: a sum of products of powers of signed numbers, brackets or a math function;
       a number that cannot be calculated is NaN, which an if function may leave out and which else makes the result no number */
    function evaluate(text) {
        const tokens = [];
        TOKEN_PATTERN.lastIndex = 0;
        let found = TOKEN_PATTERN.exec(text);
        let end = 0;
        while (found !== null) {
            tokens.push(found[1]);
            end = TOKEN_PATTERN.lastIndex;
            found = TOKEN_PATTERN.exec(text);
        }
        const state = {pos: 0, ok: text.slice(end).trim() === ''};
        const value = sum(tokens, state);
        const result = state.ok && state.pos === tokens.length && isFinite(value) ? value : null;
        return result;
    }

    function sum(tokens, state) {
        let result = product(tokens, state);
        while (tokens[state.pos] === '+' || tokens[state.pos] === '-') {
            const op = tokens[state.pos];
            state.pos++;
            const next = product(tokens, state);
            result = finiteNumber(op === '+' ? result + next : result - next);
        }
        return result;
    }

    function product(tokens, state) {
        let result = powerOf(tokens, state);
        while (tokens[state.pos] === '*' || tokens[state.pos] === '/') {
            const op = tokens[state.pos];
            state.pos++;
            const next = powerOf(tokens, state);
            result = finiteNumber(op === '*' ? result * next : result / next);
        }
        return result;
    }

    function listArguments(tokens, state) {
        const result = [sum(tokens, state)];
        while (state.ok && tokens[state.pos] === FUNC_ARG_SEPARATOR) {
            state.pos++;
            result.push(sum(tokens, state));
        }
        expectToken(tokens, state, ')');
        return result;
    }

    /* from right to left and a number keeps its sign, the same as arithmetic::power */
    function powerOf(tokens, state) {
        let result = signed(tokens, state);
        if (tokens[state.pos] === POWER) {
            state.pos++;
            result = finiteNumber(Math.pow(result, powerOf(tokens, state)));
        }
        return result;
    }

    /* NaN instead of an infinite number, because a later division would else make it a wrong zero */
    function finiteNumber(num) {
        return Number.isFinite(num) ? num : NaN;
    }

    /* two sums compared by = or a sum that is true if it is not zero; null for a part without a number */
    function compareCondition(tokens, state) {
        const left = sum(tokens, state);
        let result = left !== 0;
        let right = 0;
        if (tokens[state.pos] === '=') {
            state.pos++;
            right = sum(tokens, state);
            result = left === right;
        }
        return Number.isNaN(left) || Number.isNaN(right) ? null : result;
    }

    function andCondition(tokens, state) {
        let result = compareCondition(tokens, state);
        while (tokens[state.pos] === '&') {
            state.pos++;
            const right = compareCondition(tokens, state);
            result = result === null || right === null ? null : result && right;
        }
        return result;
    }

    function orCondition(tokens, state) {
        let result = andCondition(tokens, state);
        while (tokens[state.pos] === '|') {
            state.pos++;
            const right = andCondition(tokens, state);
            result = result === null || right === null ? null : result || right;
        }
        return result;
    }

    function expectToken(tokens, state, token) {
        state.ok = state.ok && tokens[state.pos] === token;
        state.pos++;
    }

    /* the then or the else part, only the chosen part counts like in arithmetic::if_function */
    function ifFunction(tokens, state) {
        const isTrue = orCondition(tokens, state);
        expectToken(tokens, state, FUNC_ARG_SEPARATOR);
        const thenNum = sum(tokens, state);
        expectToken(tokens, state, FUNC_ARG_SEPARATOR);
        const elseNum = sum(tokens, state);
        expectToken(tokens, state, ')');
        return isTrue === null ? NaN : (isTrue ? thenNum : elseNum);
    }

    /* the number that pick keeps of the sums separated by the argument separator up to the closing bracket */
    function pickArgument(tokens, state, pick) {
        let result = sum(tokens, state);
        while (tokens[state.pos] === FUNC_ARG_SEPARATOR) {
            state.pos++;
            result = pick(result, sum(tokens, state));
        }
        state.ok = state.ok && tokens[state.pos] === ')';
        state.pos++;
        return result;
    }

    function signed(tokens, state) {
        const token = tokens[state.pos];
        let result = NaN;
        if (token === '-' || token === '+') {
            state.pos++;
            result = token === '-' ? -signed(tokens, state) : signed(tokens, state);
        } else if (token === '(') {
            state.pos++;
            result = sum(tokens, state);
            state.ok = state.ok && tokens[state.pos] === ')';
            state.pos++;
        } else if (token === FUNC_MIN || token === FUNC_MAX) {
            state.ok = state.ok && tokens[state.pos + 1] === '(';
            state.pos += 2;
            result = pickArgument(tokens, state, token === FUNC_MIN ? Math.min : Math.max);
        } else if (token === FUNC_IF) {
            expectToken(tokens, state, FUNC_IF);
            expectToken(tokens, state, '(');
            result = ifFunction(tokens, state);
        } else if (token === 'log') {
            state.pos++;
            expectToken(tokens, state, '(');
            result = finiteNumber(LOG_NUMBER(listArguments(tokens, state)));
        } else if (token in ONE_NUMBER) {
            state.pos++;
            expectToken(tokens, state, '(');
            const arg = sum(tokens, state);
            expectToken(tokens, state, ')');
            result = finiteNumber(ONE_NUMBER[token](arg));
        } else if (token in LIST_NUMBER) {
            state.pos++;
            expectToken(tokens, state, '(');
            result = finiteNumber(LIST_NUMBER[token](listArguments(tokens, state)));
        } else if (token !== undefined && !isNaN(Number(token))) {
            state.pos++;
            result = Number(token);
        } else {
            state.ok = false;
        }
        return result;
    }

    /* ------------------------------------------------------------------ */
    /* the number format of the user                                        */
    /* ------------------------------------------------------------------ */

    function magnitude(num) {
        return Math.floor(Math.log10(num)) + 1;
    }

    /* the nearest conversion of the unit if the largest number of a group has too many or too few digits (number_format::next_unit) */
    function nextUnit(num, unit, digits) {
        const tooBig = magnitude(num) > digits;
        const tooSmall = num < 1;
        let result = null;
        CONVERSIONS.forEach(function (cnv) {
            const isUnit = cnv[0] === unit || cnv[0] === owners.get(unit);
            const shown = num * cnv[3];
            const toLarger = tooBig && cnv[3] < 1 && shown >= 1;
            const toSmaller = tooSmall && cnv[3] > 1 && magnitude(shown) <= digits;
            const nearer = result === null || Math.abs(Math.log(cnv[3])) < Math.abs(Math.log(result[3]));
            if (isUnit && (toLarger || toSmaller) && nearer) {
                result = cnv;
            }
        });
        return result;
    }

    /* the unit, its text, the factor and the decimals of a group of numbers of one unit with the digits of a precision tier (number_format::group) */
    function groupFormat(numbers, unit, digits) {
        const max = numbers.reduce(function (m, n) {
            return Math.max(m, Math.abs(Number(n)));
        }, 0);
        const result = {unit: unit, text: unit === null ? null : unitTextOf(unit), factor: 1, decimals: 0, id: null};
        if (unit !== null && max > 0) {
            let cnv = nextUnit(max, unit, digits);
            while (cnv !== null) {
                result.unit = cnv[1];
                result.text = cnv[2];
                result.factor = result.factor * cnv[3];
                // the page of the converted unit, which the page may have no number of (number_format::unit_conversions)
                result.id = cnv[4] === undefined ? null : String(cnv[4]);
                cnv = nextUnit(max * result.factor, result.unit, digits);
            }
        }
        if (max > 0) {
            result.decimals = Math.max(0, digits - magnitude(max * result.factor));
        }
        return result;
    }

    /* the number rounded half away from zero without the float noise of a calculation (number_format::text) */
    function roundedNumber(num, decimals) {
        const factor = Math.pow(10, decimals);
        const clean = Number(num.toFixed(NOISE_DECIMALS));
        // also the noise of the multiplication, so that 68.475 is 68.48 like PHP round and not 68.47 by 6847.4999...
        return Math.sign(clean) * Math.round(Number((Math.abs(clean) * factor).toFixed(NOISE_DECIMALS))) / factor;
    }

    function formatNumber(num, decimals) {
        const fixed = roundedNumber(Math.abs(Number(num)), decimals).toFixed(decimals).split('.');
        const int = thousands(fixed[0]);
        // a number that rounds to zero has no sign
        const sign = Number(num) < 0 && Number(fixed.join('.')) !== 0 ? '-' : '';
        const result = sign + int + (fixed.length > 1 ? (FMT.dec_point || '.') + fixed[1] : '');
        return result;
    }

    function thousands(int) {
        return int.replace(/\B(?=(\d{3})+(?!\d))/g, FMT.thousand_sep || "'");
    }

    /* per unit the format of the numbers of one column, so that the numbers of a unit can be compared at a glance (ui_list::calculator_formats) */
    function columnFormats(entries, withUnit, digits) {
        const byUnit = new Map();
        entries.filter(function (e) {
            return e !== null;
        }).forEach(function (e) {
            const unit = unitOf(e);
            if (!byUnit.has(unit)) {
                byUnit.set(unit, []);
            }
            byUnit.get(unit).push(e);
        });
        const result = new Map();
        byUnit.forEach(function (group, unit) {
            const nums = group.map(function (e) {
                return e.number;
            });
            result.set(unit, groupFormat(nums, withUnit ? measureOf(group[0]) : null, digits));
        });
        return result;
    }

    /* a share times 100 with the percent decimals and its symbol e.g. "49 %" (sandbox_value::val_formatted) */
    function percentText(entry, decimals) {
        const word = entry.words.find(isPercent);
        const percent = Number(entry.number) * 100;
        const num = decimals === null ? String(percentRounded(entry)) : formatNumber(percent, decimals);
        const sym = isRatioUnit(word) ? '' : symbolOf(word);
        const result = num + (sym === '' ? '' : FMT.unit_sep + sym);
        return result;
    }

    /* a share in percent rounded like a cell without the decimals of its row shows it */
    function percentRounded(entry) {
        const percent = Number(entry.number) * 100;
        // a recalculated share has all its digits, and from 10 % on the whole percent is what a reader compares;
        // a stored value keeps the percent decimals like sandbox_value::val_formatted, e.g. a bond price of 100.5 %
        const scale = Math.abs(percent) >= 10 && entry.result ? 1 : Math.pow(10, FMT.percent_decimals);
        return Math.round(percent * scale) / scale;
    }

    /* the number rounded like numberText, so that the sign of a cell is the sign of its text (ui_list::calculator_cell_shown) */
    function shownNumber(entry, formats, decimals) {
        const rowDecimals = decimals === undefined ? null : decimals;
        let result;
        if (isPercentEntry(entry) && rowDecimals === null) {
            result = percentRounded(entry);
        } else if (isPercentEntry(entry)) {
            result = roundedNumber(Number(entry.number) * 100, rowDecimals);
        } else {
            const fmt = formats.get(unitOf(entry));
            result = roundedNumber(Number(entry.number) * fmt.factor, rowDecimals === null ? fmt.decimals : rowDecimals);
        }
        return result;
    }

    /* the number in the format of its group with the unit text, which a converted group takes from the conversion */
    /* decimals: what the row sets, null or undefined for the decimals of the column (ui_list::calculator_cell_text) */
    /* form: the form of the unit that the row sets e.g. KW.unit_short, '' or undefined for the default */
    function numberText(entry, formats, withUnit, decimals, form) {
        const rowDecimals = decimals === undefined ? null : decimals;
        let result = '';
        if (isPercentEntry(entry)) {
            result = percentText(entry, rowDecimals);
        } else {
            const fmt = formats.get(unitOf(entry));
            const unit = withUnit ? cellUnit(entry, fmt, form) : '';
            result = formatNumber(Number(entry.number) * fmt.factor, rowDecimals === null ? fmt.decimals : rowDecimals) + (unit === '' ? '' : FMT.unit_sep + unit);
        }
        return result;
    }

    /* the unit behind a number: the conversion changes the measure e.g. kg to tonne, but not the scaling of the number (ui_list::calculator_cell_unit) */
    function cellUnit(entry, fmt, form) {
        let result;
        if (form) {
            // the text of a converted unit comes with the conversion, because the page may have no symbol of it e.g. t
            result = formedUnit(entry, fmt.unit !== null && fmt.unit !== undefined ? fmt.unit : unitWordOf(entry), form,
                fmt.id ? fmt.text : null);
        } else {
            result = fmt.text === null ? unitOf(entry) : scaledUnit(fmt.text, entry);
        }
        return result;
    }

    /* per column with a number that has a unit the unit in the form; a share shows its percent symbol as part of the number (ui_list::row_cell_units) */
    function rowCellUnits(cells, formats, form) {
        const result = new Map();
        cells.forEach(function (e, i) {
            if (e !== null && e.number !== null && !isPercentEntry(e)) {
                const unit = cellUnit(e, formats[i].get(unitOf(e)), form);
                if (unit !== '') {
                    result.set(i, unit);
                }
            }
        });
        return result;
    }

    /* true if the hint below the label of a row names the unit of every number of the row, so that its cells show the
       numbers without it (ui_list::hint_names_units) */
    function hintNamesUnits(text, cells, formats, form) {
        const units = Array.from(rowCellUnits(cells, formats, form).values());
        return units.length > 0 && units.every(function (unit) {
            return hintNamesUnit(text, unit);
        });
    }

    /* true if the hint names the unit as a term of its own: not only behind one of its numbers e.g. "{...} CHF x ...",
       within a placeholder or as part of a longer unit e.g. "kWh/kWp" (ui_list::hint_names_unit) */
    function hintNamesUnit(text, unit) {
        const quoted = unit.replace(REGEX_SPECIAL_CHARS, '\\$&');
        const rest = text.replace(new RegExp(HINT_OPERAND_PATTERN.replace('%s', quoted), 'gu'), '');
        return new RegExp(HINT_UNIT_PATTERN.replace('%s', quoted), 'u').test(rest);
    }

    /* which cells of a row show the unit by the place that the row sets, and per unit that the row shows below its label
       the page of its unit phrase (ui_list::row_unit_places) */
    function rowUnitPlaces(place, cells, formats, withUnit, hintText, form) {
        const units = rowCellUnits(cells, formats, form);
        const cols = Array.from(units.keys());
        const shared = new Set(units.values()).size === 1;
        const byDefault = withUnit && !hintNamesUnits(hintText, cells, formats, form);
        const cellUnits = cells.map(function (e, i) {
            let result = byDefault;
            if (place === KW.unit_in_row) {
                result = false;
            } else if (place === KW.unit_in_each_cell) {
                result = true;
            } else if (place === KW.unit_in_all_cells) {
                result = shared;
            } else if (place === KW.unit_in_first_cell) {
                result = i === cols[0];
            } else if (place === KW.unit_in_last_cell) {
                result = i === cols[cols.length - 1];
            }
            return result;
        });
        const rowUnits = new Map();
        if (place === KW.unit_in_row || (place === KW.unit_in_all_cells && !shared)) {
            units.forEach(function (unit, i) {
                if (!rowUnits.has(unit)) {
                    rowUnits.set(unit, unitUrl(cells[i], formats[i].get(unitOf(cells[i]))));
                }
            });
        }
        return {cellUnits: cellUnits, rowUnits: rowUnits};
    }

    /* the units that a row shows below its label and its hint does not name, as links if the row sets it (ui_list::row_units_html) */
    function rowUnitsHtml(rowUnits, hintText, link) {
        const parts = [];
        rowUnits.forEach(function (url, unit) {
            if (!hintNamesUnit(hintText, unit)) {
                parts.push(link && url !== '' ? '<a href="' + esc(url) + '">' + esc(unit) + '</a>' : esc(unit));
            }
        });
        return parts.length === 0 ? '' : block('span', parts.join(', '), STYLE.sub);
    }

    /* plus: true to show the sign with the plus sign, the style of the sign only for a number that does not round to zero; sub: the sub text behind the number; colour: the colour style of the column of a detail table;
       form: the form of the unit that the row sets; link: true if the unit links to the page of the unit phrase (ui_list::calculator_cell) */
    function cellHtml(entry, formats, signed, withUnit, decimals, plus, sub, colour, form, link) {
        let text = '';
        // a result of a new instance that cannot be calculated has no number, which is no zero
        if (entry !== null && entry.number !== null) {
            const fmt = isPercentEntry(entry) ? null : formats.get(unitOf(entry));
            const url = withUnit && link && fmt !== null ? unitUrl(entry, fmt) : '';
            if (url === '') {
                text = esc(numberText(entry, formats, withUnit, decimals, form));
            } else {
                // the number without the unit, because the unit is the link to its page
                text = esc(numberText(entry, formats, false, decimals)) + FMT.unit_sep
                    + '<a href="' + esc(url) + '">' + esc(cellUnit(entry, fmt, form)) + '</a>';
            }
            const shown = shownNumber(entry, formats, decimals);
            if (signed) {
                text = block('span', text, shown < 0 ? FMT.negative : FMT.positive);
            } else if (plus) {
                text = block('span', (shown > 0 ? '+' : '') + text, shown > 0 ? FMT.positive : (shown < 0 ? FMT.negative : ''));
            }
            if (sub) {
                text += block('span', esc(sub), STYLE.sub);
            }
        }
        return block('td', text, (STYLE.number + ' ' + (colour || '')).trim());
    }

    /* the decimals of the value with exactly these names and the keyword calculator decimals, null if there is none (ui_list::decimals_of) */
    function decimalsOf(names) {
        const wanted = names.concat([KW.decimals]);
        const entry = pool.find(function (e) {
            return !e.result && e.words.length === wanted.length && hasAll(e, wanted);
        });
        return entry === undefined ? null : Number(entry.number);
    }

    /* the decimals that the column phrase or its filter set for a kind of the row, else for all rows (ui_list::cell_decimals) */
    function cellDecimals(row, col) {
        const colNames = [col.to, filterOf(col)].filter(function (n) {
            return n;
        });
        let result = null;
        triplesFrom(row).filter(function (t) {
            return t.verb === VERB.is;
        }).forEach(function (t) {
            colNames.forEach(function (n) {
                result = result === null ? decimalsOf([n, t.to]) : result;
            });
        });
        colNames.forEach(function (n) {
            result = result === null ? decimalsOf([n]) : result;
        });
        return result;
    }

    /* the unit for the sub text of a column with the flag: the name of the measure and not its symbol, else the one phrase besides the row and the column (ui_list::calculator_column_unit) */
    function columnUnit(entry, row, col) {
        let result = '';
        if (col.hasUnit && entry !== null) {
            result = entry.words.find(isMeasure) || '';
            const others = entry.words.filter(function (w) {
                return w !== row && w !== col.to && w !== filterOf(col);
            });
            if (result === '' && others.length === 1) {
                result = others[0];
            }
        }
        return result;
    }

    /* ------------------------------------------------------------------ */
    /* the page                                                             */
    /* ------------------------------------------------------------------ */

    function title() {
        const lead = ownText(page.name, KW.hint) || ownText(base, KW.hint) || '';
        const result = block('header', block('h4', esc(pageLabel())) + (lead === '' ? '' : block('p', esc(lead))) + argumentsHtml(), '', page.name);
        return result;
    }

    /* the title of the page: the label of the page phrase, else of the phrase it is built from, else its name
       (calculator::title) */
    function pageLabel() {
        return ownText(page.name, KW.label) || ownText(base, KW.label) || capital(page.name);
    }

    /* the collapsed lead text and the arguments of both sides (ui_list::calculator_arguments) */
    function argumentsHtml() {
        const more = ownText(page.name, KW.more) || ownText(base, KW.more) || '';
        const moreTriple = property(page.name, KW.more) || property(base, KW.more);
        let result = more === '' ? '' : block('details', block('summary', esc(TEXTS[TXT.more])) + block('p', textHtml(more)), '', moreTriple.name);
        const grp = group(KW.argument);
        if (grp !== null) {
            const heads = (ownText(grp.name, KW.label) || '').split('|');
            const sides = [VERB.supports, VERB.limits].map(function (verb, pos) {
                const lis = items(KW.argument).filter(function (item) {
                    return (phrases.get(item.to) || {}).verb === verb;
                }).map(function (item) {
                    return block('li', block('b', esc(label(item))) + ' ' + textHtml(phrases.get(item.to).description || ''), '', item.name);
                });
                let body = block('h2', esc((heads[pos] || '').trim())) + block('ul', lis.slice(0, 1).join(''), STYLE.argumentList);
                if (lis.length > 1) {
                    body += block('details', block('summary', esc(TEXTS[TXT.more])) + block('ul', lis.slice(1).join(''), STYLE.argumentList));
                }
                return block('section', body, STYLE.panel + ' ' + (pos === 0 ? 'pro' : 'contra'));
            }).join('');
            result += block('div', sides, STYLE.arguments);
        }
        return result;
    }

    /* a text with its placeholders in the style of a number, as the number of a source and as a number of the page (ui_list::calculator_text) */
    function textHtml(text) {
        return esc(text).replace(TEXT_PATTERN, function (found, kind, arg) {
            let result = '';
            const name = arg.replace(/&amp;/g, '&').replace(/&#0?39;/g, "'");
            if (kind === 'num') {
                result = block('span', arg, STYLE.num);
            } else if (kind === 'source') {
                const pos = pageSources.indexOf(name);
                result = pos < 0 ? '' : block('span', '[' + (pos + 1) + ']', STYLE.ref);
            } else {
                const sep = name.lastIndexOf(':');
                const phrase = sep < 0 ? name : name.slice(0, sep);
                const decimals = sep < 0 ? 0 : Number(name.slice(sep + 1));
                // the number of the page first, which a value of a study with the same phrase must not hide (ui_list::calculator_text_value)
                const entry = cellEntry([page.name, phrase]) || fieldEntry(phrase);
                // a share in percent as a field shows it e.g. -8 for the upside -0.08 (ui_list::field_shown)
                result = entry === null ? '' : formatNumber(fieldShown(entry.number, entry), decimals);
            }
            return result;
        });
    }

    function hasPlaceholder(text) {
        TEXT_PATTERN.lastIndex = 0;
        return TEXT_PATTERN.test(text);
    }

    /* the names of the sources that the texts of the page name by a placeholder (calculator::text_sources) */
    function textSources() {
        // the text of the source order first, which gives the numbers of the sources e.g. of a hand made sample
        const texts = [ownText(page.name, KW.sources) || ownText(base, KW.sources) || '',
            ownText(page.name, KW.more) || ownText(base, KW.more) || ''];
        items(KW.argument).forEach(function (item) {
            texts.push((phrases.get(item.to) || {}).description || '');
        });
        items(KW.input).concat(items(KW.assumption)).forEach(function (item) {
            texts.push(hint(item));
        });
        const result = [];
        texts.join(' ').replace(/\{source:([^{}]+)\}/g, function (found, name) {
            if (result.indexOf(name) < 0 && sources.has(name)) {
                result.push(name);
            }
            return found;
        });
        return result;
    }

    /* the buttons that set several inputs at once, only here, because they need the script */
    function presets() {
        const html = items(KW.preset).map(function (item) {
            return '<button type="button" class="' + STYLE.addButton + '" data-preset="' + esc(item.to) + '" title="' + esc(hint(item)) + '" '
                + PART_ATTR + '="' + esc(item.name) + '">' + esc(label(item)) + '</button>';
        }).join('');
        return html === '' ? '' : block('div', html, STYLE.presets);
    }

    /* the state of the verdict by the numbers of its two phrases, null if one is missing */
    function verdictState(grp) {
        const phr = subItems(grp.name, VERB.with);
        let result = null;
        if (phr.length >= 2) {
            const val = fieldEntry(phr[0].to) || cellEntry([page.name, phr[0].to]);
            const limit = fieldEntry(phr[1].to) || cellEntry([page.name, phr[1].to]);
            if (val !== null && limit !== null) {
                const num = Number(val.number);
                const thr = Number(limit.number);
                result = {num: num, idx: num < -thr ? 0 : (num > thr ? 1 : 2)};
            }
        }
        return result;
    }

    /* the verdict box with its texts, the note and the meter (ui_list::calculator_verdict) */
    function verdict() {
        const grp = group(KW.verdict);
        const state = grp === null ? null : verdictState(grp);
        const states = grp === null ? [] : subItems(grp.name, VERB.has);
        let result = '';
        if (state !== null && states.length >= 3) {
            const item = states[state.idx];
            let body = block('p', block('span', textHtml(label(item)), STYLE.headline)) + block('p', textHtml(hint(item)));
            const scale = property(grp.name, KW.scale);
            const down = scale === null ? null : fieldProperty(scale.name, KW.limit_down);
            const up = scale === null ? null : fieldProperty(scale.name, KW.limit_up);
            if (down !== null && up !== null && Number(up) > Number(down)) {
                const left = Math.max(1, Math.min(99, (state.num - Number(down)) / (Number(up) - Number(down)) * 100));
                body += '<div class="meter"><div class="needle" style="left: ' + left.toFixed(1) + '%"></div></div>'
                    + block('div', scale.description.split('|').map(function (part) {
                        return block('span', esc(part.trim()));
                    }).join(''), STYLE.scale);
            }
            const note = ownText(grp.name, KW.note);
            if (note) {
                body += block('p', block('span', esc(note), STYLE.sub));
            }
            result = block('div', body, 'verdict ' + VERDICT_STATES[state.idx], item.name);
        }
        return result;
    }

    /* the table that calculates the page again per cell with the numbers of a row and a column (ui_list::calculator_sensitivity) */
    function sensitivity() {
        const grp = group(KW.sensitivity);
        const axes = grp === null ? [] : subItems(grp.name, VERB.has);
        let result = '';
        if (axes.length >= 2) {
            const rowEntry = fieldEntry(axes[0].to);
            const colEntry = fieldEntry(axes[1].to);
            const cols = subItems(axes[1].name, VERB.has);
            const cellGroup = property(grp.name, KW.cell);
            const cellItems = cellGroup === null ? [] : subItems(cellGroup.name, VERB.has);
            const verdictGroup = group(KW.verdict);
            const head = block('th', esc(label(axes[0])), '', axes[0].name) + cols.map(function (c) {
                return block('th', esc(label(c)), STYLE.number, c.name);
            }).join('');
            const body = subItems(axes[0].name, VERB.has).map(function (r) {
                const cells = cols.map(function (c) {
                    let html = '';
                    const rowLevel = cellEntry([grp.name, r.to]);
                    const colLevel = cellEntry([grp.name, c.to]);
                    if (sensitivityOpen && rowEntry !== null && colEntry !== null && rowLevel !== null && colLevel !== null) {
                        const rowNum = rowEntry.number;
                        const colNum = colEntry.number;
                        rowEntry.number = rowLevel.number;
                        colEntry.number = colLevel.number;
                        recalculate();
                        const nums = cellItems.map(function (item, pos) {
                            const entry = cellEntry([page.name, item.to]);
                            const num = entry === null ? 0 : Number(entry.number);
                            return pos === 0 ? formatNumber(num, 0) : sensitivityChange(entry, num);
                        }).join('');
                        const state = verdictGroup === null ? null : verdictState(verdictGroup);
                        const style = state === null || state.idx === 2 ? '' : (state.idx === 0 ? FMT.positive : FMT.negative);
                        html = block('span', esc(nums), style);
                        rowEntry.number = rowNum;
                        colEntry.number = colNum;
                    }
                    return block('td', html, STYLE.number);
                }).join('');
                return block('tr', block('td', esc(label(r)), '', r.name) + cells);
            }).join('');
            if (sensitivityOpen) {
                recalculate();
            }
            const text = ownText(grp.name, KW.hint);
            result = block('details', block('summary', esc(label(grp))) + block('div', table(head, body)
                + (text ? block('p', block('span', esc(text), STYLE.hint)) : ''), STYLE.more), STYLE.sensitivity, axes[0].name);
        }
        return result;
    }

    /* a change of a sensitivity cell in brackets with its sign, a share in whole percent e.g. " (-18 %)", else e.g. " (+0.25)" (ui_list::sensitivity_change) */
    function sensitivityChange(entry, num) {
        const percent = entry !== null && showsPercent(entry);
        const shown = percent ? num * 100 : num;
        const decimals = percent ? SENSITIVITY_PERCENT_DECIMALS : SENSITIVITY_CHANGE_DECIMALS;
        const text = formatNumber(shown, decimals);
        // the sign of the shown number, so that a change that rounds to zero is " (0 %)" and not " (+0 %)"
        const result = ' (' + (roundedNumber(shown, decimals) > 0 ? '+' : '') + text + (percent ? ' ' + UNIT_PERCENT : '') + ')';
        return result;
    }

    /* form: the save form that sends the var e.g. the one of the assumptions (formOf) */
    function hidden(name, value, form) {
        const result = '<input type="hidden" name="' + esc(name) + '" value="' + esc(value) + '" form="' + esc(form) + '">';
        return result;
    }

    /* the save form that the inputs of an item join: the one of the assumptions for an assumption item, so that only
       their own save sends them if they have one e.g. "Save FX rates" (system_page::calculator_assumption_form) */
    function formOf(item) {
        const grp = group(KW.assumption);
        const result = grp !== null && item.from === grp.name ? ASSUMPTION_FORM : FORM;
        return result;
    }

    /* the number of the source at the marker of the hint, else behind it (ui_list::calculator_hint) */
    function hintHtml(text, ref) {
        if (hasPlaceholder(text)) {
            return block('span', textHtml(text), STYLE.hint);
        }
        const refTxt = ref === '' ? '' : ' ' + ref;
        const mark = ' ' + HINT_SOURCE;
        const shown = esc(text);
        const txt = (shown.includes(mark) ? shown.replace(mark, refTxt) : shown + refTxt).trim();
        const result = txt === '' ? '' : block('span', txt, STYLE.hint);
        return result;
    }

    /* a number of a label or a sub text with the digits of the rough tier and at most the given decimals if it is whole (ui_list::calculator_rough_text) */
    function roughText(entry, wholeDecimals) {
        const formats = columnFormats([entry], true, FMT.rough_digits);
        const fmt = formats.get(unitOf(entry));
        const shown = Number(entry.number) * fmt.factor;
        if (Number.isInteger(shown)) {
            fmt.decimals = Math.min(fmt.decimals, wholeDecimals);
        } else {
            // no zero behind the last decimal of the number e.g. 8.3 g/kWh and not 8.30 g/kWh
            fmt.decimals = shownDecimals(shown, fmt.decimals);
        }
        return numberText(entry, formats, true);
    }

    /* the decimals of the number up to the given ones e.g. 1 for 8.3, the given ones for 8.2967 (ui_list::shown_decimals) */
    function shownDecimals(num, decimals) {
        const exact = Number(num.toFixed(NOISE_DECIMALS));
        let result = 0;
        while (result < decimals && Math.abs(Number(exact.toFixed(result)) - exact) >= Math.pow(10, -NOISE_DECIMALS)) {
            result++;
        }
        return result;
    }

    /* the hint of a row with the number of each phrase in curly brackets or an empty text if a number is missing (ui_list::calculator_hint_numbers) */
    function hintNumbers(text) {
        let missing = false;
        const result = text.replace(HINT_NUMBER_PATTERN, function (found, name, plain) {
            const entry = fieldEntry(name) || cellEntry([page.name, name]);
            missing = missing || entry === null;
            let num = '';
            if (entry !== null) {
                num = plain ? fieldNumber(entry).replace(/^\d+/, thousands) : roughText(entry, 1);
            }
            return num;
        });
        return missing ? '' : result;
    }

    /* the note "n" as a grey superscript behind a number in another unit, currency or price base than the page, with the
       description of the value that names the conversion as the tooltip, '' for another number (sandbox_value::note_mark) */
    function noteMark(entry) {
        let result = '';
        if (entry !== null && !entry.result && KW.converted && entry.words.indexOf(KW.converted) >= 0) {
            const tip = entry.description || TEXTS[TXT.converted] || '';
            result = '<sup><span class="' + STYLE.grey + '"' + titleAttr(tip) + (tip ? ' ' + TOOLTIP_TOGGLE : '') + '>'
                + NOTE_MARK + '</span></sup>';
        }
        return result;
    }

    /* measured for a value with a source, else assumed with its confidence e.g. "assumed 0.6" (ui_list::assumption_tag) */
    function tagText(entry) {
        let result = entry.source ? TEXTS[TXT.measured] : TEXTS[TXT.assumed];
        // without the unit of the value, because a confidence has its own unit e.g. percent (ui_list::names_without_unit)
        const names = entry.words.filter(function (w) {
            return !isMeasure(w) && !isRatioUnit(w) && !isPercent(w);
        });
        const conf = entry.source ? null : cellEntry(names.concat([KW.confidence]));
        if (conf !== null) {
            result += ' ' + conf.number;
        }
        return result;
    }

    /* the hidden vars that the save needs for a number field, with the stored number as the shown one, in the save form
       of the field (ui_list::calculator_save_vars) */
    function saveVars(key, entry, lbl, unit, form) {
        const shown = unit === UNIT_PERCENT ? fieldShown(entry.stored, entry) : entry.stored;
        let result = hidden(GROUP_VAR + key, entry.id, form) + hidden(PRE_VAR + NUMBER_VAR + key, shown, form) + hidden(NAME_VAR + key, lbl, form);
        if (unit !== '') {
            result += hidden(UNIT_VAR + key, unit, form);
        }
        return result;
    }

    /* the hidden vars that the save needs for a number without a database row: its phrase ids instead of a group id and
       a shown number, so that the save adds the value (frontend::calculator_new_values) */
    function newSaveVars(key, entry, lbl, unit, form) {
        const ids = entry.words.map(idOf);
        let result = hidden(PHRASE_LIST_VAR + key, ids.join(','), form) + hidden(NAME_VAR + key, lbl, form);
        if (unit !== '') {
            result += hidden(UNIT_VAR + key, unit, form);
        }
        return result;
    }

    /* the number field of an item, or for values that differ only by their unit one box with an input per value e.g. per
       exchange rate (ui_list::calculator_number_fields) */
    function numberFields(item, name, assumption) {
        const units = unitEntries(name);
        const result = units.length === 0 ? numberField(item, name, assumption) : unitBox(item, name, units);
        return result;
    }

    /* the values that differ only by their unit as one box with a label and an input per value e.g. EUR 0.98, keyed by
       the value id, because the field phrase is the same (ui_list::calculator_unit_box) */
    function unitBox(item, name, units) {
        const form = formOf(item);
        const cells = units.map(function (e) {
            const field = NUMBER_VAR + e.id;
            inputEntries.set(field, e);
            const input = '<input type="number" name="' + field + '" id="' + field + '" value="' + esc(fieldShown(e.number, e)) + '"'
                + limitAttrs(item, name, e) + ' form="' + esc(form) + '">';
            return '<label for="' + field + '">' + esc(unitBoxLabel(e)) + '</label>' + input + saveVars(e.id, e, label(item), fieldUnit(e), form);
        }).join('');
        const result = block('div', cells, STYLE.rateBox, item.name) + hintHtml(hint(item), '');
        return result;
    }

    /* the phrase that tells a value of the box apart: the to of its unit triple e.g. EUR of CHF per EUR, else the unit
       (ui_list::calculator_unit_box_label) */
    function unitBoxLabel(entry) {
        const unit = entry.words.find(isMeasure);
        const to = unit === undefined ? undefined : (phrases.get(unit) || {}).to;
        const result = to === undefined ? fieldUnit(entry) : phraseLabel(to);
        return result;
    }

    /* the limits and the step of the input of an item, else of its phrase, in the unit that the field shows (ui_list::calculator_number_input) */
    function limitAttrs(item, name, entry) {
        const result = [['min', KW.limit_down], ['max', KW.limit_up], ['step', KW.step]].map(function (l) {
            const num = itemProperty(item, name, l[1]);
            const limit = num === null || entry === null ? num : fieldShown(num, entry);
            return num === null ? '' : ' ' + l[0] + '="' + esc(limit) + '"';
        }).join('');
        return result;
    }

    /* instance and its entry only for a repeated field, which gets its own number and name behind the label */
    function numberField(item, name, assumption, instance, instanceEntry) {
        const entry = instance === undefined ? fieldEntry(name) : instanceEntry;
        const key = idOf(instance === undefined ? name : instance);
        const field = NUMBER_VAR + key;
        const lbl = instance === undefined ? label(item) : label(item) + ' ' + phraseLabel(instance);
        let text = esc(lbl);
        let hintText = hint(item);
        const tagOwn = ownText(item.name, KW.tag);
        if ((assumption || tagOwn) && entry !== null) {
            text += ' ' + block('span', esc(tagOwn || tagText(entry)), entry.source ? STYLE.tagMeasured : STYLE.tagAssumed);
            hintText = hintText || entry.description;
        }
        text += noteMark(entry);
        const limits = limitAttrs(item, name, entry);
        const shown = entry === null ? '' : fieldShown(entry.number, entry);
        const form = formOf(item);
        let input = '<input type="number" name="' + field + '" id="' + field + '" value="' + esc(shown) + '"' + limits + ' form="' + esc(form) + '">';
        if (hasFlag(item, KW.slider)) {
            const slider = property(item.name, KW.slider);
            const ownStep = slider === null ? null : fieldProperty(slider.name, KW.step);
            const step = ownStep === null || entry === null ? ownStep : fieldShown(ownStep, entry);
            const rangeLimits = step === null ? limits : limits.replace(/ step="[^"]*"/, '') + ' step="' + esc(step) + '"';
            input = '<input type="range" id="r' + field + '" data-field="' + field + '" value="' + esc(shown) + '"' + rangeLimits + '>' + input;
        }
        if (instance === undefined) {
            inputPhrases.set(field, name);
        }
        const unit = entry === null ? '' : fieldUnit(entry);
        // a number without a database row is saved by its phrases, and an added instance with its is a triple
        if (entry !== null && entry.added) {
            input += newSaveVars(key, entry, lbl, unit, form);
        } else if (entry !== null) {
            input += saveVars(key, entry, lbl, unit, form);
        }
        // the is a triple only of a phrase that is no instance yet, and the label also without a number, because the
        // save confirms the added instance with it
        if (addedInstances.has(instance) && newKindLink(instance, name) !== undefined) {
            input += hidden(PHRASE_TO_VAR + key, idOf(name), form);
            if (entry === null) {
                input += hidden(NAME_VAR + key, lbl, form);
            }
        }
        if (entry !== null) {
            inputEntries.set(field, entry);
        }
        const unitText = entry === null ? '' : fieldUnitText(entry);
        if (unitText !== '') {
            input += block('span', esc(unitText), STYLE.unit);
        }
        input += removeButton(name, instance);
        const result = block('div', '<label for="' + field + '">' + text + '</label>' + block('div', input, STYLE.row)
            + hintHtml(hintText, fieldSourceRefs(name, entry)) + addedHint(instance, entry), STYLE.field, item.name);
        return result;
    }

    /* the hint of an instance that the add button has added until the save, with the reason first if it has no number */
    function addedHint(instance, entry) {
        let text = '';
        if (addedInstances.has(instance)) {
            const noNumber = entry === null ? TEXTS[TXT.added_no_number] + ' ' : '';
            text = noNumber + TEXTS[TXT.added_not_saved];
        }
        return text === '' ? '' : block('span', esc(text), STYLE.hint);
    }

    /* the operand values of the results that no listed assumption shows, sorted by their label (ui_list::assumption_fields) */
    function operandFields(listed) {
        const fieldsByKey = [];
        operandValues().forEach(function (e) {
            const isOther = !e.result && e.words.indexOf(page.name) < 0 && !e.words.some(function (w) {
                return listed.indexOf(w) >= 0;
            });
            if (isOther) {
                const lbl = e.words.filter(function (w) {
                    return !isMarker(w);
                }).join(' ');
                fieldsByKey.push([lbl + e.id, operandField(e, lbl)]);
            }
        });
        const result = fieldsByKey.sort(function (a, b) {
            return a[0] < b[0] ? -1 : (a[0] > b[0] ? 1 : 0);
        }).map(function (f) {
            return f[1];
        }).join('');
        return result;
    }

    /* the field of an operand value with its source name as the hint (ui_list::assumption_field) */
    function operandField(entry, lbl) {
        const field = NUMBER_VAR + entry.id;
        const unit = fieldUnit(entry);
        const text = esc(lbl) + ' ' + block('span', esc(tagText(entry)), STYLE.tag);
        // an operand field is one of the assumptions (inputPanel)
        let input = '<input type="number" name="' + field + '" id="' + field + '" value="' + esc(fieldShown(entry.number, entry)) + '" form="' + esc(ASSUMPTION_FORM) + '">'
            + saveVars(entry.id, entry, lbl, unit, ASSUMPTION_FORM);
        const unitText = fieldUnitText(entry);
        if (unitText !== '') {
            input += block('span', esc(unitText), STYLE.unit);
        }
        input += hintHtml(entry.source || '', '');
        inputEntries.set(field, entry);
        return block('div', '<label for="' + field + '">' + text + '</label>' + input, STYLE.field);
    }

    /* several numbers of the option phrase are numbers of other phrases e.g. the lot value per holding, so none is the
       number of the option; withoutOwn true for an option of a has a list e.g. JPY of the portfolio currency, whose own
       value e.g. the cash in JPY is no number of the option (ui_list::calculator_option_value) */
    function optionEntry(name, option, withoutOwn) {
        return cellEntry([name, option]) || (withoutOwn ? null : fieldEntry(option, true));
    }

    /* true if the options are the phrases that are a field phrase e.g. residual mix is a replacement mix, so that an
       option is a number of the field itself (calculator::options_are_kinds) */
    function optionsAreKinds(name) {
        return subItems(name, VERB.has).length === 0;
    }

    /* true for a number with a unit, which a selector option names with its source (ui_list::calculator_option_text) */
    function hasUnit(entry) {
        return entry !== null && entry.words.some(isMeasure);
    }

    /* the label; for a number with a unit also the number and its source e.g. European residual mix — 523 g/kWh [3] */
    function optionText(text, entry) {
        let result = text;
        if (hasUnit(entry)) {
            const num = numberText(entry, columnFormats([entry], true, FMT.rough_digits), true);
            result = (text + OPTION_SEP + num + ' ' + sourceRef(entry)).trim();
        }
        return result;
    }

    /* a selector with an option of the flag alternative order is an order selector: its chosen option decides the
       follower triples of the rows and of prior (walksAlternative), starting with the option that the page uses */
    function addOrderSelector(field, name, opts, usedOpt) {
        const alternatives = opts.filter(function (o) {
            return isAlternativeOption(name, o[0]);
        }).map(function (o) {
            return o[0];
        });
        if (alternatives.length > 0) {
            opts.forEach(function (o) {
                orderOptions.set(OPTION_PHRASE + idOf(o[0]), alternatives.indexOf(o[0]) >= 0);
            });
            chooseOrder(field, alternatives.indexOf(usedOpt) >= 0);
        }
    }

    function selectorField(item, name) {
        const field = NUMBER_VAR + idOf(name);
        const domId = field + SELECT_ID_SUFFIX;
        const opts = options(name);
        const usedOpt = used(opts.map(function (o) {
            return o[0];
        }));
        addOrderSelector(field, name, opts, usedOpt);
        const withoutOwn = !optionsAreKinds(name);
        const html = opts.map(function (o) {
            const entry = optionEntry(name, o[0], withoutOwn);
            const sel = o[0] === usedOpt ? ' selected' : '';
            // the selector sets the number of the option that the page uses, which the results read
            if (entry !== null && o[0] === usedOpt) {
                inputEntries.set(field, entry);
            }
            // an option without a number selects only the phrase e.g. the walk order bank statement (ui_list::calculator_selector)
            return entry === null
                ? '<option value="' + OPTION_PHRASE + esc(idOf(o[0])) + '"' + sel + '>' + esc(o[1]) + '</option>'
                : '<option value="' + esc(fieldNumber(entry)) + '"' + sel + '>' + esc(optionText(o[1], entry)) + '</option>';
        }).join('');
        // a used option without a number: the first option with a number takes the number of the selected option (ui_list::calculator_field_value)
        const first = opts.map(function (o) {
            return optionEntry(name, o[0], withoutOwn);
        }).find(function (e) {
            return e !== null;
        });
        if (usedOpt && !inputEntries.has(field) && first !== undefined) {
            inputEntries.set(field, first);
        }
        const select = '<select class="' + STYLE.select + '" name="' + field + '" form="' + esc(formOf(item)) + '" id="' + domId + '">' + html + '</select>';
        const result = block('div', '<label for="' + domId + '">' + esc(label(item)) + '</label>' + select
            + hintHtml(hint(item), ''), STYLE.field, item.name);
        return result;
    }

    /* a number that a user cannot change e.g. the target weight of the parent, which the page calculates from the
       inputs of the children, before a value of the phrase, which may belong to another context of the data e.g. the
       system cost of the BAK chain on the NPP vote page (ui_list::calculator_read_only) */
    function readOnlyField(item, name) {
        const entry = readOnlyResult(name) || fieldEntry(name);
        const number = entry === null ? '' : roughText(entry, 1);
        let text = esc(label(item));
        // the own tag of the item e.g. measured of the trailing EPS (ui_list::read_only_tag_style)
        const tagOwn = ownText(item.name, KW.tag);
        if (tagOwn && entry !== null) {
            const tagStyle = entry.result ? STYLE.tag : (entry.source ? STYLE.tagMeasured : STYLE.tagAssumed);
            text += ' ' + block('span', esc(tagOwn), tagStyle);
        }
        const result = block('div', '<label>' + text + '</label>' + block('div', esc(number), STYLE.readOnly)
            + hintHtml(hint(item), fieldSourceRefs(name, entry)), STYLE.field, item.name);
        return result;
    }

    /* the one result with the phrase of a read only field and its field value phrases, null if there is none or several,
       because a field shows one number and never picks one by the list order (ui_list::calculator_read_only_result) */
    function readOnlyResult(name) {
        const found = pool.filter(function (e) {
            return e.result && e.words.indexOf(name) >= 0 && hasFieldValuePhrases(name, e);
        });
        const result = found.length === 1 ? found[0] : null;
        return result;
    }

    /* the read only fields again with the numbers of the inputs, because a field can show a result */
    function redrawReadOnlyFields() {
        items(KW.input).concat(items(KW.assumption)).filter(function (item) {
            return hasFlag(item, KW.read_only);
        }).forEach(function (item) {
            const field = host.querySelector('[' + PART_ATTR + '="' + CSS.escape(item.name) + '"]');
            if (field !== null) {
                field.outerHTML = readOnlyField(item, item.to);
            }
        });
    }

    /* checked is the number 1 and unchecked 0, which the hidden field sends, because a browser sends no unchecked checkbox (ui_list::calculator_checkbox) */
    function checkboxField(item, name) {
        const entry = fieldEntry(name);
        const key = idOf(name);
        const field = NUMBER_VAR + key;
        const lbl = label(item);
        const checked = entry !== null && Number(entry.number) === 1 ? ' checked' : '';
        const form = formOf(item);
        const input = hidden(field, 0, form) + '<input type="checkbox" name="' + field + '" id="' + field + '" value="1" form="' + esc(form) + '"' + checked + '>';
        const vars = entry === null ? '' : saveVars(key, entry, lbl, '', form);
        if (entry !== null) {
            inputEntries.set(field, entry);
        }
        const result = '<label class="' + STYLE.check + '">' + input + '<span>' + esc(lbl) + hintHtml(hint(item), '') + '</span></label>' + vars;
        return result;
    }

    /* the button to remove an instance, without a function so far (ui_list::calculator_remove_button) */
    function removeButton(name, instance) {
        let result = '';
        if (instance !== undefined && kinds(name).length > MIN_INSTANCES) {
            const title = esc(TEXTS[TXT.remove] + ' ' + phraseLabel(instance));
            const attr = ' ' + REMOVE_ATTR + '="' + esc(instance) + '"';
            result = '<button type="button" class="' + STYLE.removeButton + '"' + attr + ' title="' + title + '" aria-label="' + title + '"><i class="' + REMOVE_ICON + '"></i></button>';
        }
        return result;
    }

    /* a field per instance of a repeated input and the button that adds the next declared instance, disabled if none is left (ui_list::calculator_repeat) */
    function repeatFields(item, name) {
        const valuePhrase = repeatValuePhrase(name);
        const add = ownText(item.name, KW.repeat);
        const result = kinds(name).map(function (instance) {
            return numberField(item, name, false, instance, optionEntry(valuePhrase, instance));
        }).join('');
        const disabled = nextInstances(item).length === 0 ? ' disabled' : '';
        const button = '<button type="button" class="' + STYLE.addButton + '" ' + ADD_ATTR + '="' + esc(item.name) + '"' + disabled + '>' + iconText(ICON.add, add) + '</button>';
        return result + removedHint(item) + (add ? button : '');
    }

    /* the hint below the fields of a repeated input with the instances of the database that the remove button has taken
       from the page until the save, with the save vars that exclude their numbers of the page, so that they are no
       instances of the page any more; their is a triples stay for the other pages (frontend::calculator_excluded_values) */
    function removedHint(item) {
        const names = [];
        let vars = '';
        const form = formOf(item);
        removedInstances.forEach(function (removed, instance) {
            if (removed.name === item.to) {
                names.push(phraseLabel(instance));
                const ids = removed.entries.map(function (e) {
                    return e.id;
                }).join(',');
                vars += hidden(GROUP_EXCLUDE_VAR + idOf(instance), ids, form) + hidden(NAME_VAR + idOf(instance), phraseLabel(instance), form);
            }
        });
        const text = TEXTS[TXT.removed_not_saved] + ' ' + names.join(', ');
        const result = names.length === 0 ? '' : block('p', esc(text) + vars, STYLE.hint, item.name);
        return result;
    }

    /* the phrase that each instance of a repeated input has a number of e.g. the target share of a child portfolio */
    function repeatValuePhrase(name) {
        const has = subItems(name, VERB.has)[0];
        return has === undefined ? name : has.to;
    }

    /* the instances that the add button of a repeated input adds, in their order: the phrases that are an instance of
       the repeated phrase, but not of the page e.g. a child that a remove has taken, then what its repeat triple has */
    function nextInstances(item) {
        const repeat = property(item.name, KW.repeat);
        const known = kinds(item.to);
        const declared = repeat === null ? [] : subItems(repeat.name, VERB.has).map(function (t) {
            return t.to;
        });
        return Array.from(new Set(allKinds(item.to).concat(declared))).filter(function (name) {
            return known.indexOf(name) < 0;
        });
    }

    /* the add button of a repeated input makes its next instance a kind of the repeated phrase on the page, with the
       number of the new instance and the results of the first instance for it, and shows its field and its results */
    function addInstance(event) {
        const button = event.target.closest('[' + ADD_ATTR + ']');
        const item = button === null ? undefined : phrases.get(button.getAttribute(ADD_ATTR));
        const instance = item === undefined ? undefined : nextInstances(item)[0];
        if (instance !== undefined) {
            const template = kinds(item.to)[0];
            // an instance of the database that a remove has taken from the page gets its numbers back with the new
            // number, so that the save updates them instead of excluding them and adding new ones
            const removed = removedInstances.get(instance);
            const stored = removed === undefined ? undefined : removed.entries;
            const entry = newInstanceEntry(item.to, template, instance, stored, hasFlag(item, KW.source));
            if (entry === null) {
                console.warn('the first instance ' + template + ' has no number of ' + repeatValuePhrase(item.to) + ', so ' + instance + ' has none');
            }
            (stored || []).filter(function (e) {
                return e !== entry;
            }).forEach(function (e) {
                pool.push(e);
            });
            forgetFound();
            // a phrase that is no instance of the repeated phrase yet gets its is a triple, which has no database id
            // until the save adds it (numberField)
            if (allKinds(item.to).indexOf(instance) < 0) {
                const link = {from: instance, verb: VERB.is, to: item.to};
                addTriple(Object.assign({name: generatedName(link), id: '', type: '', description: '', impact: 0}, link));
            }
            if (removed === undefined) {
                addedInstances.add(instance);
            } else {
                removedInstances.delete(instance);
            }
            copyResults(template, instance);
            redrawRepeatFields(item);
            redrawResults();
        }
    }

    /* the remove button of a repeated input keeps the instances at their place, because e.g. the children are named by
       their position like in the sample: each field from the removed one on takes the number of the field behind it,
       and the last instance is taken from the page with its numbers and results, so that it is no instance and no
       column of the page any more and no sum takes them; its share goes to the other instances (restoreShares); the
       save excludes the numbers of the page of an instance of the database (removedHint), and the add button can add
       it again */
    function removeInstance(event) {
        const button = event.target.closest('[' + REMOVE_ATTR + ']');
        const field = button === null ? null : button.closest('[' + PART_ATTR + ']');
        const item = field === null ? undefined : phrases.get(field.getAttribute(PART_ATTR));
        const list = item === undefined ? [] : kinds(item.to);
        const instance = button === null ? null : button.getAttribute(REMOVE_ATTR);
        const pos = list.indexOf(instance);
        if (pos >= 0 && list.length > MIN_INSTANCES) {
            const valuePhrase = repeatValuePhrase(item.to);
            // the sum before the move, which the removed share is still part of
            const first = optionEntry(valuePhrase, list[0]);
            const isShare = first !== null && isPercentEntry(first);
            const sum = instancesSum(item.to, valuePhrase);
            for (let i = pos; i < list.length - 1; i++) {
                moveNumber(list[i + 1], list[i], valuePhrase);
            }
            const last = list[list.length - 1];
            const stored = pool.filter(function (e) {
                return !e.result && !e.added && hasAll(e, [page.name, last]);
            });
            removeEntries(last);
            if (addedInstances.has(last)) {
                addedInstances.delete(last);
            } else {
                removedInstances.set(last, {name: item.to, entries: stored});
            }
            // the share of the removed instance goes to the others, not to the parent
            if (isShare) {
                restoreShares(item.to, valuePhrase, last, sum);
            }
            redrawRepeatFields(item);
            redrawResults();
        }
    }

    /* the number of the instance behind for the instance in front, like an input of the user: an entry of the database
       keeps its id, so the save writes the new number; each instance has a number, because its numbers make it an
       instance of the page (isInstance), except an added one whose first instance has none */
    function moveNumber(from, to, valuePhrase) {
        const source = optionEntry(valuePhrase, from);
        const target = optionEntry(valuePhrase, to);
        if (source !== null && target !== null) {
            target.number = source.number;
        }
    }

    /* the numbers and results that name the phrase in their phrases or their context, taken from the page */
    function removeEntries(name) {
        [pool, pageResults].forEach(function (list) {
            for (let i = list.length - 1; i >= 0; i--) {
                if (namesPhrase(list[i], name)) {
                    list.splice(i, 1);
                }
            }
        });
        forgetFound();
        inputEntries.forEach(function (entry, field) {
            if (namesPhrase(entry, name)) {
                inputEntries.delete(field);
            }
        });
    }

    function namesPhrase(entry, name) {
        return entry.words.indexOf(name) >= 0 || (entry.context || []).indexOf(name) >= 0;
    }

    /* the number of a new instance: the number of the first instance with the new instance, or for a share the split
       of the shares of the instances, which every instance gets (splitShare); null if the first instance has none */
    function newInstanceEntry(name, template, instance, stored, withSource) {
        const valuePhrase = repeatValuePhrase(name);
        const first = optionEntry(valuePhrase, template);
        let result = null;
        if (first !== null) {
            let number = Number(first.number);
            if (isPercentEntry(first)) {
                number = splitShare(name, valuePhrase);
                // the shares before the split, which a remove of the instance gives back (restoreShares)
                const before = new Map();
                kinds(name).forEach(function (kind) {
                    const entry = optionEntry(valuePhrase, kind);
                    if (entry !== null) {
                        before.set(kind, entry.number);
                    }
                });
                addSplits.set(instance, {before: before, share: number});
                setShares(name, valuePhrase, number);
            }
            const words = replacedPhrase(first.words, template, instance);
            // the number of the database of an instance that a remove has taken from the page, which the save updates
            const own = stored === undefined ? undefined : stored.find(function (e) {
                return hasAll(e, words);
            });
            result = own || {
                id: newId(words),
                words: words,
                // mostly a direct input of the user, so the source of the first instance only with the keyword
                source: withSource ? first.source : '',
                description: first.description,
                added: true
            };
            result.number = number;
            pool.push(result);
            forgetFound();
        }
        return result;
    }

    /* the share of each instance after a new one is added: the sum of the shares of the instances divided by their new
       count, rounded down to the high round decimals of a percent, so that the rest of the rounding stays with the
       parent, e.g. 0.23 for three children of 70 % and 0.31 for the parent (ui_list::calculator_number_format) */
    function splitShare(name, valuePhrase) {
        const result = roundedShare(instancesSum(name, valuePhrase), kinds(name).length + 1);
        return result;
    }

    /* the sum of shares divided by the count, rounded down to the high round decimals of a percent, e.g. 0.23 for 0.7
       and three instances (splitShare) and 0.34 for 0.69 and two (restoreShares) */
    function roundedShare(sum, count) {
        // e.g. a page of the cache that is older than the setting
        const decimals = Number.isInteger(FMT.high_round) ? FMT.high_round : DEFAULT_HIGH_ROUND;
        const scale = PERCENT * Math.pow(10, decimals);
        // without the noise first, so that e.g. 69 % for three children is 23 % and not 22 %
        const scaled = WITHOUT_NOISE(sum / count * scale);
        const result = WITHOUT_NOISE(Math.floor(scaled) / scale);
        return result;
    }

    /* the shares of the instances that remain after a remove: if the removed instance has been added on this page and
       the others still have the share of its split, the shares from before its add e.g. 35 % and 35 % again after
       23 % each, else the sum of the shares of all instances, the removed one included, split equally over the others,
       so that the share of the parent stays about the same (removeInstance) */
    function restoreShares(name, valuePhrase, removed, sum) {
        const split = addSplits.get(removed);
        const rest = kinds(name);
        const isSplit = split !== undefined && rest.every(function (instance) {
            const entry = optionEntry(valuePhrase, instance);
            return entry === null || Number(entry.number) === split.share;
        });
        if (isSplit) {
            rest.forEach(function (instance) {
                const entry = optionEntry(valuePhrase, instance);
                if (entry !== null && split.before.has(instance)) {
                    entry.number = split.before.get(instance);
                }
            });
        } else if (rest.length > 0) {
            setShares(name, valuePhrase, roundedShare(sum, rest.length));
        }
        addSplits.delete(removed);
    }

    /* the share for every instance with a number, like an input of the user, so that the save writes the changed
       number of an instance of the database (saveVars) */
    function setShares(name, valuePhrase, share) {
        kinds(name).forEach(function (instance) {
            const entry = optionEntry(valuePhrase, instance);
            if (entry !== null) {
                entry.number = share;
            }
        });
    }

    /* the sum of the numbers of the instances of a repeated input e.g. 0.7 for two children of 35 % */
    function instancesSum(name, valuePhrase) {
        return kinds(name).reduce(function (sum, instance) {
            const entry = optionEntry(valuePhrase, instance);
            return entry === null ? sum : sum + Number(entry.number);
        }, 0);
    }

    /* the results of the first instance again for a new instance, without a stored number so that the page calculates
       them; not a result whose formula names the first instance, because that formula calculates only the first one */
    function copyResults(template, instance) {
        pool.filter(function (e) {
            return e.result && e.words.indexOf(template) >= 0 && !formulaHasOperand(e.formula, template);
        }).forEach(function (e) {
            const words = replacedPhrase(e.words, template, instance);
            const copy = {
                id: newId(words),
                words: words,
                number: null,
                stored: null,
                formula: e.formula,
                context: replacedPhrase(e.context, template, instance),
                result: true,
                added: true
            };
            pool.push(copy);
            if (pageResults.indexOf(e) >= 0) {
                pageResults.push(copy);
            }
            forgetFound();
        });
    }

    /* the results of each instance of the database without any, e.g. a child that the save has added, which nothing
       calculates in the backend: those of the first instance with results, like for an added instance (copyResults);
       true if it has copied any, because then the page calculates all results again (ui_list::add_instance_results) */
    function addMissingInstanceResults() {
        let copied = false;
        items(KW.input).filter(function (item) {
            return hasFlag(item, KW.repeat);
        }).forEach(function (item) {
            const list = kinds(item.to);
            const template = list.find(hasResults);
            list.filter(function (instance) {
                return template !== undefined && !hasResults(instance);
            }).forEach(function (instance) {
                copyResults(template, instance);
                copied = true;
            });
        });
        return copied;
    }

    /* true if a number of the page is a result of the instance */
    function hasResults(instance) {
        return pool.some(function (e) {
            return e.result && e.words.indexOf(instance) >= 0;
        });
    }

    /* true if the expression of the formula has the phrase as an operand name */
    function formulaHasOperand(formula, name) {
        const frm = formulas.get(formula);
        const expression = frm === undefined ? '' : String(frm.expression || '');
        return expression.indexOf('"' + name + '"') >= 0;
    }

    function replacedPhrase(names, from, to) {
        return names.map(function (n) {
            return n === from ? to : n;
        });
    }

    /* the id of a number of a new instance by its phrases, because a list keeps each id once (listEntries) */
    function newId(words) {
        return NEW_ID_PREFIX + words.slice().sort().join(', ');
    }

    /* the fields of a repeated input, its hint and its add button again, so that every instance shows its remove button;
       found by the part name, because a repeated input without an add text has no add button */
    function redrawRepeatFields(item) {
        const part = '[' + PART_ATTR + '="' + CSS.escape(item.name) + '"]';
        const selector = '.' + STYLE.field + part + ', .' + STYLE.hint + part + ', [' + ADD_ATTR + '="' + CSS.escape(item.name) + '"]';
        const old = Array.from(host.querySelectorAll(selector));
        if (old.length > 0) {
            old[0].insertAdjacentHTML('beforebegin', repeatFields(item, item.to));
        }
        old.forEach(function (f) {
            f.remove();
        });
        lowerChemicalDigits(host);
    }

    function fields(list, assumption) {
        const result = list.map(function (item) {
            let html = '';
            if (hasFlag(item, KW.read_only)) {
                html = readOnlyField(item, item.to);
            } else if (hasFlag(item, KW.repeat)) {
                html = repeatFields(item, item.to);
            } else if (triplesFrom(item.to).some(function (t) {
                return t.to === KW.checkbox;
            })) {
                html = checkboxField(item, item.to);
            } else if (fieldType(item.to) === KW.selector) {
                html = selectorField(item, item.to);
            } else {
                html = numberFields(item, item.to, assumption);
            }
            return html;
        }).join('');
        return result;
    }

    /* the warnings whose result of the page phrase is above zero, sorted by their text (ui_list::calculator_warnings) */
    function warningTexts() {
        const texts = [];
        phrases.forEach(function (p) {
            if (p.to === KW.warning && p.from !== undefined) {
                const entry = cellEntry([page.name, p.from]);
                if (entry !== null && Number(Number(entry.number).toFixed(WARNING_DECIMALS)) > 0) {
                    texts.push(p.description);
                }
            }
        });
        const result = Array.from(new Set(texts)).sort().map(function (text) {
            return block('div', esc(text), STYLE.warning);
        }).join('') + importNotes.map(function (note) {
            return block('div', esc((TEXTS[note.text] || '') + ' ' + note.names.join(', ')), STYLE.warning);
        }).join('');
        return result;
    }

    function inputPanel() {
        const inputs = items(KW.input);
        const assumptions = items(KW.assumption);
        let result = '';
        if (inputs.length > 0 || assumptions.length > 0) {
            const heading = ownText((group(KW.input) || {}).name, KW.label) || TEXTS[TXT.inputs];
            result = block('div', block('h2', esc(heading)) + presets() + fields(inputs, false)
                + block('div', warningTexts(), STYLE.warnings) + caseField() + buttons(group(KW.input), settings.save || ''), STYLE.inputs);
            // also the inputs with a number, whose value may lack the page phrase e.g. the share price of the ABB share,
            // but no phrase selector, whose option values e.g. the east-west yield factor stay assumptions (ui_list::calculator_number_names)
            const listed = inputs.filter(function (item) {
                return fieldType(item.to) !== KW.selector;
            }).concat(assumptions).map(function (item) {
                return item.to;
            });
            const assumed = fields(assumptions, true) + operandFields(listed) + buttons(group(KW.assumption), settings.assumption_save || '');
            if (assumed !== '') {
                const summary = ownText((group(KW.assumption) || {}).name, KW.label) || TEXTS[TXT.assumptions];
                result += block('details', block('summary', esc(summary)) + assumed);
            }
        }
        return block('aside', result, STYLE.panel);
    }

    /* the name of the case that the page shows, empty for the default case e.g. Miller family of the triple Miller family portfolio split */
    function caseName() {
        return page.verb === VERB.of ? page.to : '';
    }

    /* the field for the name of a case, only for a page that is built from another phrase, of which a case is another kind, and whose inputs have the case keyword */
    function caseField() {
        const input = '<input type="text" id="' + CASE_FIELD_ID + '" value="' + esc(caseName()) + '">';
        const inputs = group(KW.input);
        const hasCase = base !== null && inputs !== null && hasFlag(inputs, KW.case);
        return !hasCase ? '' : block('div', '<label for="' + CASE_FIELD_ID + '">' + esc(TEXTS[TXT.case_name]) + '</label>' + input, STYLE.field);
    }

    /* the updatePut message of a new case without a database id: the word of the name, the triple of the case, the triples and the values of the page with the triple of the case instead of the page phrase and with the entered numbers; the results are calculated by the backend */
    function caseMessage(name) {
        const caseTriple = name + ' ' + base;
        const pageTriples = (seed.triples || []).filter(function (t) {
            return t.from === page.name;
        }).map(function (t) {
            const tName = t.name || generatedName(t);
            return {name: tName.replace(page.name, caseTriple), from: caseTriple, verb: t.verb, to: t.to};
        });
        // the is a triple of an added instance by its from, verb and to, as the save of the page adds it (numberField)
        const instanceTriples = [];
        addedInstances.forEach(function (instance) {
            triplesFrom(instance).filter(function (t) {
                return t.verb === VERB.is && !t.id;
            }).forEach(function (t) {
                instanceTriples.push({from: t.from, verb: t.verb, to: t.to});
            });
        });
        // also the numbers of an added instance (added), and without those of a removed one, so that the case has the
        // instances of the page (isInstance)
        const values = pool.filter(function (e) {
            return !e.result && e.words.indexOf(page.name) >= 0;
        }).map(function (e) {
            const json = {
                words: e.words.map(function (w) {
                    return w === page.name ? caseTriple : w;
                }),
                number: Number(e.number)
            };
            // a source exists already, and only its id makes the new value keep the source
            if (e.source && sources.has(e.source)) {
                json.source_id = sources.get(e.source).id;
            }
            return json;
        });
        return {
            pod: seed.pod,
            type: 'updatePut',
            user_id: seed.user_id,
            user: seed.user,
            version: seed.version,
            timestamp: new Date().toISOString(),
            body: {
                words: [{name: name}],
                triples: [{name: caseTriple, from: base, verb: VERB.of, to: name}].concat(pageTriples, instanceTriples),
                values: values
            }
        };
    }

    /* show why a case has not been saved below the warnings of the inputs */
    function caseProblem(text) {
        document.getElementById(CASE_STATUS_ID)?.remove();
        const warnings = host.querySelector('div.' + STYLE.warnings);
        if (warnings !== null) {
            warnings.insertAdjacentHTML('beforeend', block('div', esc(text), STYLE.warning));
            lowerChemicalDigits(warnings);
        }
    }

    /* the step of a slow save of a new case behind its field */
    function caseStatus(text) {
        let status = document.getElementById(CASE_STATUS_ID);
        if (status === null) {
            status = document.createElement('span');
            status.id = CASE_STATUS_ID;
            document.getElementById(CASE_FIELD_ID)?.after(status);
        }
        status.textContent = ' ' + text;
    }

    /* a new case name first creates the case by the updatePut api and then opens its page, which loads the new database ids, so that the next save updates the values by the normal form */
    function saveCase(event) {
        const name = document.getElementById(CASE_FIELD_ID)?.value.trim() || '';
        // the attribute, because the property id of a form is its hidden input named id
        if (event.target.getAttribute('id') === FORM && name !== '' && name !== caseName()) {
            event.preventDefault();
            const tokenInput = event.target.querySelector('input[name="token"]');
            if (tokenInput === null) {
                caseProblem(TEXTS[TXT.case_failed]);
            } else {
                const token = tokenInput.value;
                fetch(CASE_ROUTE, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: apiStatus.headers({'Content-Type': 'application/json', 'X-CSRF-Token': token}),
                    body: JSON.stringify(caseMessage(name))
                }).then(function (response) {
                    return apiStatus.answerText(response, caseStatus).then(JSON.parse).catch(() => ({}));
                }).then(function (json) {
                    const id = json.body?.triples?.[0]?.id;
                    if (id) {
                        const url = new URL(location.href);
                        // the phrase id of a triple is negative
                        url.searchParams.set(ID_VAR, String(-id));
                        location.assign(url.toString());
                    } else {
                        caseProblem(json.message || TEXTS[TXT.case_failed]);
                    }
                }).catch(function (error) {
                    caseProblem(error.message);
                });
            }
        }
    }

    /* each save reloads the page, so a save of one form loses the changes of the other e.g. an added child after
       "Save FX rates": the user confirms the loss or keeps the page (system_page::calculator_assumption_form) */
    function confirmUnsaved(event) {
        // the attribute, because the property id of a form is its hidden input named id
        const form = event.target.getAttribute('id');
        const other = form === FORM ? ASSUMPTION_FORM : (form === ASSUMPTION_FORM ? FORM : form);
        const lost = other === form ? [] : unsavedLabels(other);
        if (lost.length > 0 && !window.confirm(TEXTS[TXT.unsaved_lost] + ' ' + lost.join(', '))) {
            event.preventDefault();
            // also without the save of a case (saveCase)
            event.stopImmediatePropagation();
        }
    }

    /* the labels of the changes that the save of the form would write, by the rule of the save: a number that differs
       from its shown number, a new number, an added and a removed instance (frontend::action_calculator_save); per
       label var of a field, whose other vars are found by their full name, so that no var whose name only starts like
       a save var counts e.g. a var that starts with the g of GROUP_EXCLUDE_VAR */
    function unsavedLabels(form) {
        const vars = new Map();
        host.querySelectorAll('[form="' + form + '"]').forEach(function (el) {
            vars.set(el.name, el);
        });
        const labels = new Set();
        vars.forEach(function (el, name) {
            const key = name.startsWith(NAME_VAR) ? name.slice(NAME_VAR.length) : null;
            if (key !== null && el.value !== '' && isUnsaved(vars, key)) {
                // e.g. the six exchange rates, which have the same label
                labels.add(el.value);
            }
        });
        const result = Array.from(labels);
        return result;
    }

    /* true if the save vars of the field key would write a change (unsavedLabels) */
    function isUnsaved(vars, key) {
        const number = sentNumber(vars.get(NUMBER_VAR + key));
        const shown = vars.get(PRE_VAR + NUMBER_VAR + key);
        const changed = shown !== undefined && number !== '' && !isNaN(Number(number)) && Number(number) !== Number(shown.value);
        const added = vars.has(PHRASE_LIST_VAR + key) && number !== '';
        const result = changed || added || vars.has(PHRASE_TO_VAR + key) || vars.has(GROUP_EXCLUDE_VAR + key);
        return result;
    }

    /* the number that the save gets of a field, '' without a field */
    function sentNumber(field) {
        let result = '';
        if (field !== undefined) {
            result = field.type === 'checkbox' ? (field.checked ? field.value : '0') : field.value;
        }
        return result;
    }

    /* the own hint of a table item below the table (ui_list::calculator_table_hint) */
    function tableHint(name) {
        const hint = ownText(name, KW.hint);
        return hint ? block('p', esc(hint), STYLE.hint) : '';
    }

    /* the table in the frame that scrolls a wide table on a phone; style the class of the table e.g. STYLE.resultTable
       (ui_list::calculator_table) */
    function table(head, rows, style) {
        const result = block('div', block('table', block('thead', block('tr', head)) + block('tbody', rows), style || ''), STYLE.scroll);
        return result;
    }

    /* the sub text of a row: its hint, else its side results with their number */
    function rowSub(row) {
        if (hasPlaceholder(hint(row))) {
            return block('span', textHtml(hint(row)), STYLE.sub);
        }
        let sub = hintNumbers(hint(row));
        if (sub === '') {
            sub = sideResults(row).map(function (side) {
                // without the filter of the row, because a side result is a number of its own (ui_list::calculation_side_context)
                const entry = cellEntry([page.name, chosen(row.to), side]);
                return entry === null ? '' : phraseLabel(side) + ' ' + numberText(entry, columnFormats([entry], true, FMT.rough_digits), true);
            }).filter(function (s) {
                return s !== '';
            }).join(', ');
        }
        const result = sub === '' ? '' : block('span', esc(sub), STYLE.sub);
        return result;
    }

    /* the result of the page whose formula has the phrase alone left of the = (formula_calc::calculates_phrase);
       a result that names the filter of the row is the number of the cells e.g. the battery effect, and with several
       results e.g. one per month a label shows no number, because it never picks one (ui_list::calculator_phrase_result) */
    function phraseResult(name, filter) {
        const found = pool.filter(function (e) {
            const frm = formulas.get(e.formula);
            const left = frm === undefined ? '' : String(frm.expression || '').split(CHAR_CALC)[0];
            const isCell = e.words.indexOf(filter) >= 0;
            return !isCell && e.words.indexOf(page.name) >= 0 && left.replaceAll('"', '').trim() === name;
        });
        return found.length === 1 ? found[0] : null;
    }

    /* the number of the row phrase after the label of a row with a filter e.g. " (128 g/kWh)" with the digits of the
       rough tier, because the number in a label is only an indication (ui_list::calculator_row_number) */
    function rowNumber(row) {
        const phr = chosen(row.to);
        const flt = filterOf(row);
        const entry = flt === null ? null : fieldEntry(phr) || phraseResult(phr, flt);
        const note = ownText(row.name, KW.number_note);
        const txt = entry === null ? '' : roughText(entry, 0);
        const result = entry === null ? '' : ' (' + txt + (note === null ? '' : ' ' + note) + ')';
        return result;
    }

    /* the columns of a table with their text, where the column of a repeated input is shown once per instance (calculator::columns) */
    function columns(list) {
        const result = [];
        list.forEach(function (c) {
            const repeated = isRepeated(c.to);
            const hasColour = hasFlag(c, KW.colour);
            const isPhrase = hasFlag(c, KW.phrase_column);
            (repeated ? kinds(c.to) : [c.to]).forEach(function (to, pos) {
                // a column can name an instance shorter e.g. First for the first child
                const short = repeated ? subItems(c.name, VERB.has).find(function (sub) {
                    return sub.to === to;
                }) : undefined;
                const text = repeated ? (short === undefined ? capital(phraseLabel(to)) : label(short)) : label(c);
                result.push({name: c.name, to: to, text: text, colour: hasColour ? columnColour(repeated, pos) : '', repeated: repeated, isPhrase: isPhrase, plus: hasFlag(c, KW.signed), hasUnit: hasFlag(c, KW.column_unit), difference: hasFlag(c, KW.difference), editable: hasFlag(c, KW.editable)});
            });
        });
        return result;
    }

    /* the colour style of a column: the first colour once, then the others cycling (calculator::column_colour) */
    function isRepeated(name) {
        if (repeatedNames === null) {
            repeatedNames = new Set(items(KW.input).filter(function (i) {
                return hasFlag(i, KW.repeat);
            }).map(function (i) {
                return i.to;
            }));
        }
        return repeatedNames.has(name);
    }

    function columnColour(repeated, pos) {
        const cycle = STYLE.colours.length - 1;
        return STYLE.colours[repeated ? 1 + pos % cycle : 0];
    }

    /* the unit if all numbers except the shares have one unit, else an empty string (ui_list::calculation_table_unit) */
    function tableUnit(rows) {
        const units = new Set();
        rows.forEach(function (r) {
            r.cells.filter(function (e) {
                return e !== null && !isPercentEntry(e);
            }).forEach(function (e) {
                units.add(unitOf(e));
            });
        });
        return units.size === 1 ? Array.from(units)[0] : '';
    }

    /* the number of a cell of the result table: of the phrase of a calculator cell, the difference of the first two columns or the row and column phrases (ui_list::calculation_table_values) */
    function resultCell(row, ctx, col, pos, cells) {
        let result = null;
        if (col.difference) {
            if (cells[0] && cells[1]) {
                result = Object.assign({}, cells[0], {number: Number(cells[0].number) - Number(cells[1].number)});
            }
        } else {
            const cell = cellItem(row, col);
            if (cell !== undefined) {
                result = cellEntry([page.name, cell.to]);
            } else {
                result = cellEntry(ctx.concat([col.to]));
                if (result === null && pos === 0) {
                    result = cellEntry(ctx);
                }
            }
        }
        return result;
    }

    /* the item of the calculator cell list of the row whose filter is the column, undefined if the row has none (calculator::cell_item) */
    function cellItem(row, col) {
        const cellGroup = property(row.name, KW.cell);
        const result = cellGroup === null ? undefined : subItems(cellGroup.name, VERB.has).find(function (item) {
            return filterOf(item) === col.to;
        });
        return result;
    }

    /* the rows of the groups with the number of each column (ui_list::calculation_table_values) */
    function resultRows(cols, grps) {
        const rows = [];
        grps.forEach(function (g) {
            subItems(g.name, VERB.has).forEach(function (r) {
                const ctx = [page.name, chosen(r.to), filterOf(r)];
                const cells = [];
                cols.forEach(function (c, i) {
                    cells.push(resultCell(r, ctx, c, i, cells));
                });
                rows.push({grp: g, row: r, ctx: ctx, cells: cells});
            });
        });
        return rows;
    }

    /* per column the formats of its numbers by their unit */
    function resultFormats(cols, rows, withUnit) {
        return cols.map(function (c, i) {
            return columnFormats(rows.map(function (r) {
                return r.cells[i];
            }), withUnit, FMT.digits);
        });
    }

    /* the decimals of a cell: of the row, else of the cell item, else of the column item
       (ui_list::calculator_cell_decimals) */
    function resultDecimals(row, col) {
        const cell = cellItem(row, col);
        const decimals = decimalsOf([row.to]);
        return decimals !== null ? decimals : decimalsOf([cell === undefined ? col.name : cell.name]);
    }

    function resultTable() {
        const cols = columns(items(KW.column));
        const grps = items(KW.rowgroup);
        let result = '';
        if (cols.length > 0 || grps.length > 0) {
            // the numbers first, so that the numbers of one column and unit share their decimals
            const rows = resultRows(cols, grps);
            // one unit of all numbers is named by the first header instead of each cell
            const unit = tableUnit(rows);
            const withUnit = unit === '';
            const head = block('th', esc(withUnit ? TEXTS[TXT.result] : unit)) + cols.map(function (c) {
                return block('th', esc(c.text), (STYLE.number + ' ' + c.colour).trim(), c.name);
            }).join('');
            const formats = resultFormats(cols, rows, withUnit);
            let body = '';
            grps.forEach(function (g) {
                body += block('tr', '<td colspan="' + (cols.length + 1) + '">' + esc(label(g)) + '</td>', STYLE.section, g.name);
                const groupSigned = hasFlag(g, KW.signed);
                rows.filter(function (r) {
                    return r.grp === g;
                }).forEach(function (r) {
                    // a flagged row shows the plus sign like a flagged column, a flagged group only the style of the sign
                    const plus = hasFlag(r.row, KW.signed);
                    const signed = groupSigned && !plus;
                    const unitForm = unitSetting(UNIT_FORMS, r.row, g);
                    const unitLink = unitSetting([KW.unit_link], r.row, g) !== '';
                    const places = rowUnitPlaces(unitSetting(UNIT_PLACES, r.row, g), r.cells, formats, withUnit, hint(r.row), unitForm);
                    const cells = r.cells.map(function (e, i) {
                        // a cell of a cell item shows the plus sign by the flag of the item, the decimals of the row else of
                        // the item or of the column item and the label of the item behind the number (ui_list::calculator_cell_plus,
                        // calculator_cell_decimals, calculator::own_label)
                        const cell = cellItem(r.row, cols[i]);
                        const cellPlus = cell === undefined ? cols[i].plus : hasFlag(cell, KW.signed);
                        const cellDecimals = resultDecimals(r.row, cols[i]);
                        const sub = cell === undefined ? '' : (ownText(cell.name, KW.label) || '');
                        return cellHtml(e, formats[i], signed && !cellPlus, places.cellUnits[i], cellDecimals, plus || cellPlus, sub,
                            '', unitForm, unitLink);
                    }).join('');
                    const first = esc(label(r.row, g) + rowNumber(r.row)) + rowSub(r.row)
                        + rowUnitsHtml(places.rowUnits, hint(r.row), unitLink);
                    body += block('tr', block('td', first) + cells, hasFlag(r.row, KW.highlight) ? STYLE.key : '', r.row.name);
                });
            });
            // the number columns of the same width e.g. each beneficiary and the total
            result = table(head, body, STYLE.resultTable);
        }
        return result;
    }

    /* the one stored value with these names that does not name the page e.g. the Swiss consumption mix of a month,
       never picked from several values (ui_list::calculator_general_value) */
    function generalEntry(names, skip, withResults) {
        const wanted = names.filter(function (n) {
            return n;
        });
        const all = pool.filter(function (e) {
            return hasAll(e, wanted) && e.words.indexOf(EXPECTED_WORD) < 0 && !(skip || []).some(function (s) {
                return e.words.indexOf(s) >= 0;
            });
        });
        const found = all.filter(function (e) {
            return !e.result;
        });
        const results = all.filter(function (e) {
            return e.result;
        });
        let result = null;
        if (found.length === 1) {
            result = found[0];
        } else if (withResults === true && results.length === 1) {
            result = results[0];
        }
        return result;
    }

    /* the phrases at the end of the is a and is part of levels below the phrase e.g. LISP is a stock is a holding (calculator::row_phrases) */
    function rowPhrases(name, seen) {
        const below = [];
        phrases.forEach(function (p) {
            if ((p.verb === VERB.is || p.verb === VERB.part) && p.to === name && seen.indexOf(p.from) < 0) {
                below.push(p.from);
            }
        });
        let result = [];
        sorted(below, false).forEach(function (kid) {
            const leaves = rowPhrases(kid, seen.concat([name]));
            result = result.concat(leaves.length === 0 ? [kid] : leaves);
        });
        return result;
    }

    /* the row phrases by the biggest number of the phrase that the table is ranked by, then by name, only the rows with a
       number of the page, because a leaf of the is a tree can be a class that nothing is yet e.g. alternative
       investment (ui_list::ranked_rows) */
    function rankedRows(tbl) {
        const result = rowPhrases(tbl.to, []).filter(function (row) {
            return pool.some(function (e) {
                return e.words.indexOf(row) >= 0;
            });
        });
        const rank = subItems(tbl.name, VERB.rank)[0];
        // the ranking orders the main follower chain, so the alternative order keeps the order of its own chain
        if (rank !== undefined && !walksAlternative()) {
            // the one stored value of the row, else its one result; a row without one number is the last row (ui_list::rank_number)
            const numberOf = function (row) {
                const results = pool.filter(function (e) {
                    return e.result && hasAll(e, [row, rank.to]);
                });
                const entry = generalEntry([row, rank.to]) || (results.length === 1 ? results[0] : null);
                return entry === null ? -Infinity : Number(entry.number);
            };
            // sort keeps the order of a tie, which is the order of the follower chain
            result.sort(function (a, b) {
                return numberOf(b) - numberOf(a) || 0;
            });
        }
        return result;
    }

    /* the phrase of a stored number with a source of the row that is a column phrase e.g. EUR (ui_list::calculator_phrase_cells) */
    function phraseCell(row, col) {
        const found = [];
        const names = kinds(col.to);
        pool.filter(function (e) {
            return !e.result && e.source && e.words.indexOf(row) >= 0;
        }).forEach(function (e) {
            e.words.filter(function (w) {
                return names.indexOf(w) >= 0;
            }).forEach(function (w) {
                found.push(w);
            });
        });
        found.sort();
        return found.length === 0 ? '' : found[0];
    }

    /* the number of a detail cell: also of the kinds of the column phrase, and without the numbers of the other single columns (ui_list::calculator_detail_values) */
    function detailCell(rowNames, col, cols, withResults) {
        const skip = cols.filter(function (c) {
            return !c.repeated && c.to !== col.to;
        }).map(function (c) {
            return c.to;
        });
        let result = null;
        (col.isPhrase ? [] : [col.to].concat(col.repeated ? [] : kinds(col.to))).forEach(function (phr) {
            const cellNames = [phr, filterOf(col)];
            result = result || cellEntry(rowNames.concat(cellNames)) || generalEntry(rowNames.slice(1).concat(cellNames), skip, withResults);
        });
        return result;
    }

    /* the buttons of a list or a detail table at their place: the report is a link to the pdf, the copy as json and as csv a box with the results as json and the table as csv and the others have no function so far; save: the html of the save button of the input list between the import and the download, which then shows two buttons per line; csv: the table as csv for the box; json: the results of the table as import json for the box (ui_list::calculator_buttons) */
    function buttons(item, save, csv, json) {
        let report = null;
        let copyHtml = '';
        if (item !== null && item !== undefined) {
            report = buttonLabel(item, KW.report);
            if (hasFlag(item, KW.copy)) {
                copyHtml = copyBox(TEXTS[TXT.copy_json], json || '') + copyBox(TEXTS[TXT.copy_csv], csv || '');
            }
        }
        const title = report ? titleAttr(buttonHint(item, KW.report)) : '';
        const link = report ? '<a href="' + esc(safeUrl(settings.report)) + '" target="' + STYLE.reportFrame + '" class="' + STYLE.button + '"' + title + '>' + iconText(ICON.report, report) + '</a>' : '';
        const frame = report ? '<iframe name="' + STYLE.reportFrame + '" class="' + STYLE.reportFrame + '" title="' + esc(report) + '"></iframe>' : '';
        // the copy buttons in one line on the right (ui_list::calculator_buttons)
        const copyRow = copyHtml === '' ? '' : block('div', copyHtml, STYLE.copyActions);
        const result = keywordButton(item, KW.file_import, ICON.fileImport) + (save || '') + keywordButton(item, KW.download, ICON.download) + link + copyRow + frame;
        return save ? block('div', result, STYLE.actions) : result;
    }

    /* the button of the keyword with its label, its icon and its hint as tooltip, '' if the item has no such button (ui_list::calculator_keyword_button) */
    function keywordButton(item, keyword, icon) {
        const hasItem = item !== null && item !== undefined;
        let attrs = '';
        if (hasItem && keyword === KW.download) {
            // the download builds the file of its list from the page (downloadNumbers)
            attrs = ' ' + DOWNLOAD_ATTR + '="' + esc(item.name) + '"';
        } else if (hasItem && keyword === KW.file_import && !hasUnitBox(item)) {
            // the import reads a file into the number fields of the page (importFile); the import of the numbers of a
            // unit box e.g. "Import FX" has no function yet
            attrs = ' ' + IMPORT_ATTR + '="' + esc(item.name) + '"';
        }
        return hasItem ? iconButton(buttonLabel(item, keyword), icon, buttonHint(item, keyword), attrs) : '';
    }

    /* true if an item of the list has a unit box e.g. the exchange rates (unitEntries) */
    function hasUnitBox(grp) {
        return [KW.input, KW.assumption].some(function (kw) {
            return group(kw)?.name === grp.name && items(kw).some(function (item) {
                return unitEntries(item.to).length > 0;
            });
        });
    }

    /* the import button opens the file dialog of the browser and sends the name and the text of the chosen file with
       IMPORT_EVENT from the button, because reading a file is asynchronous (importFile) */
    function chooseImportFile(event) {
        const button = event.target.closest('[' + IMPORT_ATTR + ']');
        if (button !== null) {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = IMPORT_ACCEPT;
            input.addEventListener('change', function () {
                const file = input.files[0];
                if (file !== undefined) {
                    file.text().then(function (text) {
                        button.dispatchEvent(new CustomEvent(IMPORT_EVENT, {bubbles: true, detail: {name: file.name, text: text}}));
                    });
                }
            });
            input.click();
        }
    }

    /* the numbers of a bank report in the number fields of the detail tables e.g. of the holdings, like typed by the
       user, so the walk is calculated again and nothing is saved until the save; the event has the name and the text
       of the file, a csv of the bank or a zukunft.com json; the positions that are only in the file or only on the page
       are named below the inputs (importNotes), because their rows are not added or removed yet */
    function importFile(event) {
        const file = event.detail || {};
        const text = String(file.text || '');
        const rows = importRows();
        const isJson = /\.json$/i.test(String(file.name || '')) || text.trim().startsWith('{');
        const found = isJson ? importJson(text, rows) : importCsv(text, rows);
        found.numbers.forEach(function (n) {
            const input = host.querySelector('[name="' + NUMBER_VAR + n.entry.id + '"]');
            if (input !== null) {
                input.value = n.shown;
                applyInput(input);
            }
        });
        const missing = Array.from(rows.keys()).filter(function (row) {
            return !found.seen.has(row);
        }).map(phraseLabel);
        importNotes = [{text: TXT.import_new, names: Array.from(found.unknown)}, {text: TXT.import_missing, names: missing}].filter(function (note) {
            return note.names.length > 0;
        });
        redrawResults();
    }

    /* per row phrase of a detail table with a number field e.g. LISP the number fields of the row, each with its column
       and the entry of its cell, in the order of the page; an extra row e.g. a total is not a position (importFile) */
    function importRows() {
        const result = new Map();
        detailItems(true).concat(detailItems(false)).forEach(function (tbl) {
            const d = detailData(tbl);
            d.rows.forEach(function (r, j) {
                const fields = d.cols.map(function (c, i) {
                    return {col: c, entry: d.cells[j][i]};
                }).filter(function (f) {
                    return isEditableCell(f.col, f.entry);
                });
                if (r[3] === tbl.name && fields.length > 0) {
                    result.set(r[1][1], (result.get(r[1][1]) || []).concat(fields));
                }
            });
        });
        return result;
    }

    /* the numbers of a csv e.g. of a bank: the head is the first line with the label of a number field e.g. "Quantity",
       the position is in the column of the row phrases e.g. "Instrument" with LISP, and a number is as the field shows
       it e.g. a bond price in percent; the rows end with an empty line, so the next table of a "Download" is not read */
    function importCsv(text, rows) {
        const result = {numbers: [], seen: new Set(), unknown: new Set()};
        const labels = new Set();
        const rowNames = new Map();
        rows.forEach(function (fields, row) {
            rowNames.set(row, row);
            rowNames.set(phraseLabel(row), row);
            fields.forEach(function (f) {
                labels.add(f.col.text.toLowerCase());
            });
        });
        let head = null;
        let separator = IMPORT_CSV_SEPARATORS[0];
        const lines = [];
        text.split(/\r?\n/).some(function (line) {
            if (head === null) {
                separator = IMPORT_CSV_SEPARATORS.reduce(function (best, sep) {
                    return csvCells(line, sep).length > csvCells(line, best).length ? sep : best;
                });
                const cells = csvCells(line, separator).map(function (c) {
                    return c.trim().toLowerCase();
                });
                head = cells.some(function (c) {
                    return labels.has(c);
                }) ? cells : null;
            } else {
                const cells = csvCells(line, separator).map(function (c) {
                    return c.trim();
                });
                if (cells.every(function (c) {
                    return c === '';
                })) {
                    return lines.length > 0;
                }
                lines.push(cells);
            }
            return false;
        });
        // the column of the positions is the first one with a row phrase of the page
        const keyCol = head === null ? -1 : head.findIndex(function (h, i) {
            return lines.some(function (cells) {
                return rowNames.has(cells[i]);
            });
        });
        lines.forEach(function (cells) {
            const key = keyCol < 0 ? '' : cells[keyCol] || '';
            const row = rowNames.get(key);
            if (row === undefined) {
                if (key !== '') {
                    result.unknown.add(key);
                }
            } else {
                result.seen.add(row);
                rows.get(row).forEach(function (f) {
                    const cell = cells[head.indexOf(f.col.text.toLowerCase())];
                    if (cell !== undefined && cell !== '' && isFinite(Number(cell))) {
                        result.numbers.push({entry: f.entry, shown: String(Number(cell))});
                    }
                });
            }
        });
        return result;
    }

    /* the numbers of a zukunft.com json e.g. of convert_portfolio_csv: a value is a number of a row, if it has the row
       phrase and the phrase of a number column or one of its kinds, as the cell has it (detailCell); a value with the
       phrase of a number column but without a row of the page names a new position by its phrases that the page does
       not know */
    function importJson(text, rows) {
        const result = {numbers: [], seen: new Set(), unknown: new Set()};
        const colPhrases = new Set();
        rows.forEach(function (fields) {
            fields.forEach(function (f) {
                [f.col.to].concat(kinds(f.col.to)).forEach(function (p) {
                    colPhrases.add(p);
                });
            });
        });
        let values = [];
        try {
            values = JSON.parse(text).values || [];
        } catch (e) {
            values = [];
        }
        values.forEach(function (v) {
            const words = v.words || [];
            const row = words.find(function (w) {
                return rows.has(w);
            });
            const hasNumber = v.number !== null && v.number !== undefined && v.number !== '' && isFinite(Number(v.number));
            if (row !== undefined) {
                result.seen.add(row);
                rows.get(row).forEach(function (f) {
                    const isCell = [f.col.to].concat(kinds(f.col.to)).some(function (p) {
                        return words.indexOf(p) >= 0 && f.entry.words.indexOf(p) >= 0;
                    });
                    if (isCell && hasNumber) {
                        result.numbers.push({entry: f.entry, shown: fieldShown(Number(v.number), f.entry)});
                    }
                });
            } else if (words.some(function (w) {
                return colPhrases.has(w);
            })) {
                words.filter(function (w) {
                    return !phrases.has(w);
                }).forEach(function (w) {
                    result.unknown.add(w);
                });
            }
        });
        return result;
    }

    /* the cells of a line of a csv, a cell in quotes with a doubled quote as one quote, the reverse of csvLine */
    function csvCells(line, separator) {
        const result = [];
        let cell = '';
        let quoted = false;
        for (let i = 0; i < line.length; i++) {
            const ch = line[i];
            if (quoted && ch === '"' && line[i + 1] === '"') {
                cell += '"';
                i++;
            } else if (ch === '"') {
                quoted = !quoted;
            } else if (!quoted && ch === separator) {
                result.push(cell);
                cell = '';
            } else {
                cell += ch;
            }
        }
        result.push(cell);
        return result;
    }

    /* the download button of a list as a csv file of the page as it is, without a save and without a reload: the
       numbers of the unit boxes of the list e.g. "Download FX", else the detail tables of the page e.g. "Download" */
    function downloadNumbers(event) {
        const button = event.target.closest('[' + DOWNLOAD_ATTR + ']');
        const grp = button === null ? undefined : phrases.get(button.getAttribute(DOWNLOAD_ATTR));
        const rates = grp === undefined ? '' : unitCsv(grp);
        const csv = grp === undefined || rates !== '' ? rates : tablesCsv();
        if (csv !== '') {
            const link = document.createElement('a');
            link.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
            link.download = (rates !== '' ? grp.name : pageLabel()) + '.csv';
            link.click();
        }
    }

    /* the numbers of the unit boxes of the items of the list as they are in the inputs, with the header UNIT_CSV_HEAD
       and a row per unit in alphabetic order e.g. "DKK,CHF,100,13.04,2022-12-26T18:23:45+01:00,bank reporting" for
       the rate 0.1304 CHF per DKK; '' if the list has no unit box */
    function unitCsv(grp) {
        const rows = [];
        [KW.input, KW.assumption].filter(function (kw) {
            return group(kw)?.name === grp.name;
        }).forEach(function (kw) {
            items(kw).forEach(function (item) {
                unitEntries(item.to).forEach(function (e) {
                    const input = host.querySelector('[name="' + NUMBER_VAR + e.id + '"]');
                    rows.push(fxRow(e, input === null ? String(e.number) : input.value));
                });
            });
        });
        rows.sort(function (a, b) {
            return textCompare(a[0], b[0]);
        });
        const lines = [UNIT_CSV_HEAD].concat(rows).map(function (r) {
            return csvLine(r, UNIT_CSV_SEPARATOR, UNIT_CSV_QUOTE);
        });
        const result = rows.length === 0 ? '' : lines.join('\n') + '\n';
        return result;
    }

    /* a row of the csv of the rates: the foreign currency is the to side of the unit e.g. DKK of CHF per DKK, the own
       currency the from side, the number the rate of the input times the pip; the source only for the stored rate,
       because a changed rate is one of the user; shown: the rate as the input shows it */
    function fxRow(entry, shown) {
        const unit = phrases.get(entry.words.find(isMeasure)) || {};
        const from = unit.to === undefined ? unitBoxLabel(entry) : unit.to;
        const pip = quotationUnit(from);
        const changed = Number(shown) !== Number(entry.stored);
        const result = [from, unit.from || '', String(pip), csvNumber({number: Number(shown) * pip}), dataTime(),
            changed ? '' : entry.source || ''];
        return result;
    }

    /* the number of units of the currency that a rate is stated for e.g. 100 for DKK, which the page data has from
       the convention of the quotation (phrase_data::add_quotation_units), 1 without it */
    function quotationUnit(ccy) {
        const qu = pool.find(function (e) {
            return !e.result && e.words.indexOf(KW.quotation_unit) >= 0 && e.words.indexOf(ccy) >= 0;
        });
        const result = qu === undefined ? 1 : Number(qu.number);
        return result;
    }

    /* the time of the page data with the offset of the browser e.g. 2022-12-26T18:23:45+01:00, the time as it is in
       another format and '' without a time */
    function dataTime() {
        const text = String(seed.time || '');
        let result = text;
        if (DATA_TIME_FORMAT.test(text)) {
            const local = text.replace(' ', 'T');
            const offset = -new Date(local).getTimezoneOffset();
            const abs = Math.abs(offset);
            const hours = String(Math.floor(abs / 60)).padStart(2, '0');
            const minutes = String(abs % 60).padStart(2, '0');
            result = local + (offset < 0 ? '-' : '+') + hours + ':' + minutes;
        }
        return result;
    }

    /* the hint of the triple from the item to the button keyword, which is the tooltip of the button, '' if none (calculator::button_hint) */
    function buttonHint(item, keyword) {
        const prop = property(item.name, keyword);
        return prop === null ? '' : ownText(prop.name, KW.hint) || '';
    }

    /* the title attribute with its leading space, '' for no tooltip (html_base::title_attr) */
    function titleAttr(title) {
        return title ? ' title="' + esc(title) + '"' : '';
    }

    /* the label of the triple from the item to the button keyword, null if the item has no such button (calculator::button_label) */
    function buttonLabel(item, keyword) {
        const prop = property(item.name, keyword);
        return prop === null ? null : ownText(prop.name, KW.label);
    }

    /* the button without a function so far with the icon of its kind, '' without a text (ui_list::calculator_icon_button) */
    function iconButton(text, icon, title, attrs) {
        return text ? '<button type="button" class="' + STYLE.button + '"' + titleAttr(title) + (attrs || '') + '>' + iconText(icon, text) + '</button>' : '';
    }

    /* the icon and the escaped text of a button or a link, like the sample pages (html_base::icon_and_text) */
    function iconText(icon, text) {
        return '<i class="' + icon + '"></i> ' + esc(text);
    }

    /* true if the numbers differ only by the float noise of a calculation (ui_list::calculator_check_same) */
    function checkSame(got, expected) {
        return Math.abs(got - expected) <= CHECK_TOLERANCE * Math.max(1, Math.abs(got), Math.abs(expected));
    }

    /* the section with a row per value with the word expected, a missing number differs (ui_list::calculator_check) */
    function checkTable() {
        const grp = group(KW.check);
        const rows = grp === null ? [] : pool.filter(function (e) {
            return !e.result && e.words.indexOf(EXPECTED_WORD) >= 0;
        }).map(function (e) {
            return {label: e.description || e.words.join(', '), exp: e};
        });
        rows.sort(function (a, b) {
            return a.label < b.label ? -1 : (a.label > b.label ? 1 : 0);
        });
        const body = rows.map(function (r) {
            const names = r.exp.words.filter(function (w) {
                return w !== EXPECTED_WORD;
            });
            const got = generalEntry(names, [], true);
            // a number that is missing differs and has no text, also an expected value without a number
            const hasExp = r.exp.number !== null;
            const hasGot = got !== null && got.number !== null;
            const same = hasGot && hasExp && checkSame(Number(got.number), Number(r.exp.number));
            const status = block('span', esc(TEXTS[same ? TXT.check_match : TXT.check_differs]), same ? STYLE.statusOk : STYLE.statusFail);
            const first = esc(r.label) + (r.exp.source ? block('span', esc(r.exp.source), STYLE.sub) : '');
            return block('tr', block('td', first)
                + block('td', hasExp ? esc(formatNumber(r.exp.number, 0)) : '', STYLE.number)
                + block('td', hasGot ? esc(formatNumber(got.number, 0)) : '', STYLE.number)
                + block('td', status, STYLE.number));
        }).join('');
        const head = block('th', esc(TEXTS[TXT.check_value])) + [TXT.check_expected, TXT.check_calculated, TXT.check_status].map(function (id) {
            return block('th', esc(TEXTS[id]), STYLE.number);
        }).join('');
        return rows.length === 0 ? '' : block('details', block('summary', esc(ownText(grp.name, KW.label) || '')) + table(head, body) + tableHint(grp.name));
    }

    /* the svg of the lines along the numbers with a line at zero and at the biggest number (html_base::line_diagram) */
    function lineDiagram(series, first, last, maxText) {
        const all = series.reduce(function (list, s) {
            return list.concat(s.nums);
        }, []);
        const max = Math.max.apply(null, [1].concat(all.map(Math.abs)));
        const half = (DIAGRAM.height - DIAGRAM.top - DIAGRAM.bottom) / 2;
        const yOf = function (num) {
            return DIAGRAM.top + half * (1 - num / max);
        };
        const xEnd = DIAGRAM.width - DIAGRAM.right;
        const lines = [max, 0, -max].map(function (num) {
            const y = yOf(num).toFixed(1);
            return '<line x1="' + DIAGRAM.left + '" x2="' + xEnd + '" y1="' + y + '" y2="' + y + '"/>';
        }).join('');
        const scale = ['+' + maxText, '0', '-' + maxText].map(function (text, k) {
            return '<text x="' + (DIAGRAM.left - 6) + '" y="' + (yOf([max, 0, -max][k]) + 4).toFixed(1) + '" text-anchor="end">' + esc(text) + '</text>';
        }).join('');
        const groups = series.map(function (s) {
            const xy = s.nums.map(function (num, k) {
                const x = DIAGRAM.left + k * (xEnd - DIAGRAM.left) / Math.max(1, s.nums.length - 1);
                return [x.toFixed(1), yOf(num).toFixed(1)];
            });
            const circles = xy.map(function (p, k) {
                return '<circle cx="' + p[0] + '" cy="' + p[1] + '" r="' + DIAGRAM.point + '"><title>' + esc(s.titles[k]) + '</title></circle>';
            }).join('');
            const points = xy.map(function (p) {
                return p.join(',');
            }).join(' ');
            return block('g', '<polyline points="' + points + '"/>' + circles, s.colour);
        }).join('');
        return '<svg viewBox="0 0 ' + DIAGRAM.width + ' ' + DIAGRAM.height + '" role="img">' + lines + scale + groups
            + '<text x="' + DIAGRAM.left + '" y="' + (DIAGRAM.height - 6) + '">' + esc(first) + '</text>'
            + '<text x="' + xEnd + '" y="' + (DIAGRAM.height - 6) + '" text-anchor="end">' + esc(last) + '</text></svg>';
    }

    /* a section with a diagram per column with the flag diagram along the rows of its table (ui_list::calculator_diagrams) */
    function diagrams() {
        let result = '';
        items(KW.detail).forEach(function (tbl) {
            subItems(tbl.name, VERB.has).forEach(function (col) {
                const title = ownText(col.name, KW.diagram);
                const lines = title ? diagramLines(col) : [];
                const rows = title ? rankedRows(tbl).filter(function (row) {
                    return lines.every(function (line) {
                        return generalEntry([row, col.to, line.filter], [], true) !== null;
                    });
                }) : [];
                if (rows.length > 1) {
                    const series = lines.map(function (line) {
                        const entries = rows.map(function (row) {
                            return generalEntry([row, col.to, line.filter], [], true);
                        });
                        const nums = entries.map(function (e) {
                            return Number(e.number);
                        });
                        const unit = unitOf(entries[entries.length - 1]);
                        const unitText = unit === '' ? '' : ' ' + unit;
                        const titles = nums.map(function (num, k) {
                            return line.text + ', ' + rows[k] + ': ' + formatNumber(num, 2) + unitText;
                        });
                        return {nums: nums, colour: line.colour, titles: titles, unitText: unitText, text: line.text};
                    });
                    const all = series.reduce(function (list, s) {
                        return list.concat(s.nums);
                    }, []);
                    const maxText = formatNumber(Math.max.apply(null, [1].concat(all.map(Math.abs))), 0);
                    const svg = lineDiagram(series, rows[0], rows[rows.length - 1], maxText);
                    const legend = series.map(function (s) {
                        const final = s.text + ' ' + TEXTS[TXT.diagram_final] + ' ' + formatNumber(s.nums[s.nums.length - 1], 2) + s.unitText;
                        return block('span', block('span', DIAGRAM_MARK, s.colour) + ' ' + esc(final));
                    }).join('');
                    result += block('details', block('summary', esc(title)) + block('div', svg, STYLE.chart) + block('div', legend, STYLE.legend));
                }
            });
        });
        return result;
    }

    /* per line of a diagram its filter, colour and label: one line per instance if the filter of the column is an instance of a repeated input (calculator::diagram_lines) */
    function diagramLines(col) {
        const flt = filterOf(col);
        let result = [{filter: flt, colour: '', text: label(col)}];
        phrases.forEach(function (p) {
            if (flt !== null && p.verb === VERB.is && p.from === flt && isRepeated(p.to)) {
                result = kinds(p.to).map(function (instance, pos) {
                    return {filter: instance, colour: columnColour(true, pos), text: capital(phraseLabel(instance))};
                });
            }
        });
        return result;
    }

    /* the section with per item the label in bold in front of the description (ui_list::calculator_notes) */
    function pageNotes() {
        const html = notesHtml();
        const summary = html === '' ? null : ownText(group(KW.note).name, KW.label);
        return !summary ? '' : block('details', block('summary', esc(summary)) + block('div', html, STYLE.notes));
    }

    function notesHtml() {
        return items(KW.note).map(function (note) {
            return block('p', block('b', esc(label(note))) + ' ' + esc(note.description), '', note.name);
        }).join('');
    }

    /* the section with the import buttons of the page, without a function so far (ui_list::calculator_imports) */
    function importSection() {
        const html = items(KW.file_import).map(function (item) {
            return iconButton(label(item), ICON.fileImport, '');
        }).join('');
        return html === '' ? '' : block('details', block('summary', esc(ownText(group(KW.file_import).name, KW.label) || '')) + block('div', html, STYLE.imports));
    }

    /* sections: true for the tables with a collapsed section of their own, false for the other tables */
    function detailTables(sections) {
        let result = '';
        detailItems(sections).forEach(function (tbl) {
            const {cols, numbered, rows, cells} = detailData(tbl);
            const head =(numbered ? block('th', ROW_NUMBER_HEAD, STYLE.number) : '') + block('th', esc(phraseLabel(tbl.to)), '', tbl.name) + cols.map(function (c) {
                return block('th', esc(c.text), (STYLE.number + ' ' + c.colour).trim(), c.name);
            }).join('');
            // the header names the unit, so a column of a detail table shares only the decimals, and a detail shows rough numbers
            const formats = cols.map(function (c, i) {
                return columnFormats(cells.map(function (row) {
                    return row[i];
                }), false, FMT.rough_digits);
            });
            const body = rows.map(function (r, j) {
                const tds = cells[j].map(function (e, i) {
                    const decimals = cellDecimals(r[1][1], cols[i]);
                    let td;
                    if (cols[i].isPhrase) {
                        td = block('td', esc(phraseCell(r[1][1], cols[i])));
                    } else if (isEditableCell(cols[i], e)) {
                        const fmtDecimals = decimals === null ? formats[i].get(unitOf(e)).decimals : decimals;
                        td = inputCell(e, r[0] + ' ' + cols[i].text, fmtDecimals, cols[i].colour);
                    } else {
                        td = cellHtml(e, formats[i], false, false, decimals, cols[i].plus, columnUnit(e, r[1][1], cols[i]), cols[i].colour);
                    }
                    return td;
                }).join('');
                const number = numbered ? block('td', String(j + 1), STYLE.number) : '';
                // a numbered table shows the hint of the row phrase e.g. the full name of a ticker (calculator::phrase_hint)
                const sub = numbered ? ownText(r[1][1], KW.hint) : '';
                return block('tr', number + block('td', esc(r[0]) + (sub ? block('span', esc(sub), STYLE.sub) : '')) + tds, r[2] ? STYLE.key : '', r[3]);
            }).join('');
            const copyable = hasFlag(tbl, KW.copy);
            const csv = copyable ? detailCsv(tbl, rows, cells, cols, numbered) : '';
            const json = copyable ? detailJson(cells, cols) : '';
            const tableHtml = table(head, body) + tableHint(tbl.name) + buttons(tbl, '', csv, json);
            result += sections
                ? block('details', block('summary', esc(label(tbl))) + tableHtml, '', tbl.name)
                : block('h2', esc(label(tbl)), '', tbl.name) + tableHtml;
        });
        return result;
    }

    /* the detail tables of the page that are in a section or not, in the order of the page */
    function detailItems(sections) {
        return items(KW.detail).filter(function (tbl) {
            return hasFlag(tbl, KW.section) === sections;
        });
    }

    /* the columns, if the rows are numbered, the rows and per row the entry of each column of a detail table with the
       numbers of the last calculation (detailTables, tablesCsv) */
    function detailData(tbl) {
        const cols = columns(subItems(tbl.name, VERB.has));
        const numbered = hasFlag(tbl, KW.row_number);
        // the last part of a row is the name of the triple that defines it: a row of the table phrase has no own
        // triple, so it names the table, and an extra row names its own triple
        const rows = rankedRows(tbl).map(function (k) {
            return [phraseLabel(k), [page.name, k], false, tbl.name];
        }).concat(subItems(tbl.name, VERB.with).map(function (x) {
            return [label(x), [page.name, x.to], hasFlag(x, KW.highlight), x.name];
        }));
        const cells = rows.map(function (r) {
            return cols.map(function (c) {
                return detailCell(r[1], c, cols, hasFlag(tbl, KW.page_independent));
            });
        });
        return {cols: cols, numbered: numbered, rows: rows, cells: cells};
    }

    /* the detail tables of the page as one csv for a spreadsheet in the order of the page: per table its label, its head
       and its rows as "Copy as CSV" has them (detailCsv), an empty line between two tables; '' without a detail table */
    function tablesCsv() {
        const tables = detailItems(true).concat(detailItems(false)).map(function (tbl) {
            const d = detailData(tbl);
            return csvLine([label(tbl)]) + '\n' + detailCsv(tbl, d.rows, d.cells, d.cols, d.numbered);
        });
        const result = tables.length === 0 ? '' : tables.join('\n\n') + '\n';
        return result;
    }

    /* true if the column is editable and the cell is a stored value with a number, because only a value is saved and a
       result is calculated of it (ui_list::is_editable_cell) */
    function isEditableCell(col, entry) {
        return col.editable === true && entry !== null && !entry.result && entry.number !== null;
    }

    /* the number field of a cell of an editable column with the save vars of its value, which is calculated again when
       the field is left (refreshResults); lbl: the row and the column label e.g. "LISP Price", which also the save
       names (ui_list::calculator_detail_input) */
    function inputCell(entry, lbl, decimals, colour) {
        const field = NUMBER_VAR + entry.id;
        const unit = fieldUnit(entry);
        const isPercent = unit === UNIT_PERCENT;
        // the decimals of the column are those of the stored ratio and not of the percent e.g. a bond price of 98.5 %
        const minDecimals = isPercent ? null : decimals;
        inputEntries.set(field, entry);
        let input = '<input type="number" name="' + esc(field) + '" id="' + esc(field) + '" value="'
            + esc(inputNumber(Number(fieldShown(entry.number, entry)), minDecimals)) + '" step="any" aria-label="'
            + esc(lbl) + '" form="' + esc(FORM) + '">';
        // the header names the unit of the column, but not that the field shows a share in percent
        if (isPercent) {
            input += block('span', esc(unit), STYLE.unit);
        }
        return block('td', input + saveVars(entry.id, entry, lbl, unit, FORM), (STYLE.number + ' ' + (colour || '')).trim());
    }

    /* the number as a number field shows it: with at least the decimals of its cell, but never rounded e.g. 350000.00
       for the cash (html_base::number_value) */
    function inputNumber(num, decimals) {
        let result = String(parseFloat(num.toFixed(12)));
        const point = result.indexOf('.');
        const own = point < 0 ? 0 : result.length - point - 1;
        if (decimals !== null && own < decimals) {
            result = num.toFixed(decimals);
        }
        return result;
    }

    /* a detail table as csv for a spreadsheet: the head and the rows as the page shows them, with the numbers without
       format, so that a spreadsheet reads them as numbers (ui_list::calculation_detail_csv) */
    function detailCsv(tbl, rows, cells, cols, numbered) {
        const head = [phraseLabel(tbl.to)].concat(cols.map(function (c) {
            return c.text;
        }));
        const lines = [csvLine(numbered ? [ROW_NUMBER_HEAD].concat(head) : head)];
        rows.forEach(function (r, j) {
            const line = [r[0]].concat(cells[j].map(function (e, i) {
                return cols[i].isPhrase ? phraseCell(r[1][1], cols[i]) : csvNumber(e);
            }));
            lines.push(csvLine(numbered ? [String(j + 1)].concat(line) : line));
        });
        const result = lines.join('\n');
        return result;
    }

    /* the results of a detail table as zukunft.com import json: one value per result with the names of its phrases and
       the title of the page as source, with the numbers that the page has calculated; a stored value is not part of
       it, because it is already saved with its own source, which the import would change (ui_list::calculation_detail_json) */
    function detailJson(cells, cols) {
        const source = pageLabel();
        const values = [];
        cells.forEach(function (row) {
            row.forEach(function (e, i) {
                if (isJsonCell(cols[i], e)) {
                    values.push({words: e.words, number: csvNumber(e), source: source});
                }
            });
        });
        const result = JSON.stringify({version: seed.version, sources: [{name: source}], values: values}, null, 4);
        return result;
    }

    /* true if the cell is a result with a number of a number column, because only a result is not saved yet
       (ui_list::is_json_cell) */
    function isJsonCell(col, entry) {
        return !col.isPhrase && entry !== null && entry !== undefined && entry.result === true
            && entry.number !== null && entry.number !== undefined;
    }

    /* the cells separated by ";", a cell with ";", '"' or a line break in quotes with each '"' doubled, so that it stays
       one cell (ui_list::calculator_csv_line); separator and quote e.g. UNIT_CSV_SEPARATOR and UNIT_CSV_QUOTE for
       another separator */
    function csvLine(cells, separator = CSV_SEPARATOR, quote = CSV_QUOTE) {
        const result = cells.map(function (cell) {
            const text = String(cell);
            return quote.test(text) ? '"' + text.replace(/"/g, '""') + '"' : text;
        }).join(separator);
        return result;
    }

    /* the number of a cell without format and with at most the decimals of the noise limit, without trailing zeros like
       html_base::number_value, e.g. 8999999.9; '' for an empty cell (ui_list::calculator_csv_number) */
    function csvNumber(entry) {
        const hasNumber = entry !== null && entry !== undefined && entry.number !== null && entry.number !== undefined;
        const result = hasNumber ? Number(entry.number).toFixed(CSV_DECIMALS).replace(/\.?0+$/, '') : '';
        return result;
    }

    /* the button of a table as csv: a collapsed box with the text, which toggleCopy copies when it is opened (ui_list::calculator_copy_box) */
    function copyBox(text, csv) {
        const area = '<textarea readonly rows="' + TEXTAREA_ROWS + '" aria-label="' + esc(text) + '" class="' + STYLE.fullWidth + '">' + esc(csv) + '</textarea>';
        // the toggle in the style of the buttons next to it, because it is the button to copy for the reader
        const result = block('details', block('summary', esc(text), STYLE.button) + area, STYLE.copy);
        return result;
    }

    /* the descriptions of the formulas of the results of the page, sorted by the formula name (ui_list::formula_notes) */
    function notes() {
        const names = new Set(pageResults.map(function (res) {
            return res.formula;
        }));
        const html = Array.from(names).sort().map(function (name) {
            const frm = formulas.get(name);
            return frm === undefined || !frm.description ? '' : block('p', block('b', esc(name)) + ' ' + esc(frm.description), '', name);
        }).join('');
        // the notes without a label are shown with the descriptions of the formulas
        const grp = group(KW.note);
        const plain = grp !== null && !ownText(grp.name, KW.label) ? notesHtml() : '';
        const result = html + plain === '' ? '' : block('div', html + plain, STYLE.notes);
        return result;
    }

    function sourceList() {
        const html = pageSources.map(function (name) {
            const src = sources.get(name);
            const url = safeUrl(src.url || '');
            const text = url !== '' ? '<a href="' + esc(url) + '">' + esc(name) + '</a>' : esc(name);
            return block('li', text, '', name);
        }).join('');
        const result = html === '' ? '' : block('div', block('h2', esc(TEXTS[TXT.sources])) + block('ol', html), STYLE.sources);
        return result;
    }

    function resultPanel() {
        const heading = ownText((group(KW.column) || {}).name, KW.label) || '';
        let result = verdict() + (heading === '' ? '' : block('h2', esc(heading))) + resultTable() + sensitivity();
        result += checkTable() + diagrams() + detailTables(true) + pageNotes() + importSection();
        // the details after the main table, so that their notes and sources include the numbers of both
        const more = detailTables(false);
        const extra = more + notes() + sourceList();
        if (extra !== '') {
            const summary = ownText((group(KW.detail) || {}).name, KW.label) || TEXTS[TXT.details];
            result += block('details', block('summary', esc(summary)) + block('div', extra, STYLE.more));
        }
        return block('section', result, STYLE.panel);
    }

    /* ------------------------------------------------------------------ */
    /* the simple page (settings.simple is the url of the full page)       */
    /* ------------------------------------------------------------------ */

    /* true if the simple page shows the item or the list (calculator::simple_items) */
    function isSimple(item) {
        return item !== null && property(item.name, KW.simple) !== null;
    }

    /* the short label of an item or a list, '' if it has none (calculator::simple_label) */
    function simpleLabel(name) {
        return ownText(name, KW.simple) || '';
    }

    /* the short text of an item or a list, '' if it has none (calculator::simple_hint) */
    function simpleHint(name) {
        const prop = property(name, KW.simple);
        return prop === null ? '' : ownText(prop.name, KW.hint) || '';
    }

    /* the title and one argument per side (system_page::simple_calculator_title) */
    function simpleTitle() {
        const name = property(page.name, KW.simple) === null ? base : page.name;
        const lead = simpleHint(name);
        const heads = simpleLabel((group(KW.argument) || {}).name).split('|');
        const sides = [VERB.supports, VERB.limits].map(function (verb, pos) {
            const lis = items(KW.argument).filter(function (item) {
                return isSimple(item) && (phrases.get(item.to) || {}).verb === verb;
            }).map(function (item) {
                const text = block('b', esc(simpleLabel(item.name))) + ' ' + textHtml(simpleHint(item.name));
                return block('li', text, '', item.name);
            }).join('');
            const body = block('h2', esc((heads[pos] || '').trim())) + block('ul', lis, STYLE.argumentList);
            return lis === '' ? '' : block('section', body, STYLE.panel + ' ' + (pos === 0 ? 'pro' : 'contra'));
        }).join('');
        return block('header', block('h4', esc(simpleLabel(name) || pageLabel()))
            + (lead === '' ? '' : block('p', esc(lead)))
            + (sides === '' ? '' : block('div', sides, STYLE.arguments)), '', page.name);
    }

    /* the inputs and the assumptions that are a number field, which a preset can set, by the name of the field with
       their item and value (ui_list::number_items) */
    function numberItems() {
        const result = new Map();
        items(KW.input).concat(items(KW.assumption)).filter(function (item) {
            return !hasFlag(item, KW.read_only) && !hasFlag(item, KW.repeat)
                && [KW.checkbox, KW.selector].indexOf(fieldType(item.to)) < 0;
        }).forEach(function (item) {
            const entry = fieldEntry(item.to);
            if (entry !== null) {
                result.set(NUMBER_VAR + idOf(item.to), {item: item, entry: entry});
            }
        });
        return result;
    }

    /* the number fields that the simple page shows, by the name of the field */
    function simpleSliders() {
        return new Map(Array.from(simpleFields).filter(function (field) {
            return isSimple(field[1].item);
        }));
    }

    /* false for a field that is shown as a number, because the browser would limit its slider to 0 to 100
       (ui_list::simple_slider) */
    function hasLimits(field) {
        return [KW.limit_down, KW.limit_up].every(function (limit) {
            return itemProperty(field.item, field.item.to, limit) !== null;
        });
    }

    /* the number of a slider with the decimals of its step or, if it has more, its own, and the unit
       (ui_list::slider_text) */
    function sliderText(field) {
        const num = Number(fieldShown(field.entry.number, field.entry));
        const step = Number(fieldShown(itemProperty(field.item, field.item.to, KW.step), field.entry));
        const decimals = Math.max(shownDecimals(num, NOISE_DECIMALS), shownDecimals(step, NOISE_DECIMALS));
        const unit = fieldUnitText(field.entry);
        return formatNumber(num, decimals) + (unit === '' ? '' : FMT.unit_sep + unit);
    }

    /* the presets as buttons, the sliders with their number behind the label and the notes (ui_list::simple_inputs) */
    function simpleInputs() {
        const active = activePreset();
        const buttons = items(KW.preset).filter(isSimple).map(function (item) {
            const isActive = item === active;
            return '<button type="button" class="' + STYLE.addButton + (isActive ? ' ' + STYLE.active : '')
                + '" data-preset="' + esc(item.to) + '" aria-pressed="' + isActive + '" '
                + PART_ATTR + '="' + esc(item.name) + '">' + esc(simpleLabel(item.name)) + '</button>';
        }).join('');
        const presets = '<div class="' + STYLE.presets + '" role="group" aria-label="'
            + esc(TEXTS[TXT.scenarios]) + '">' + buttons + '</div>';
        let sliders = '';
        simpleSliders().forEach(function (field, id) {
            const text = esc(sliderText(field));
            const name = esc(simpleLabel(field.item.name));
            let html = '<label>' + name + '</label><div class="' + STYLE.readOnly + '" id="' + id + '">' + text + '</div>';
            if (hasLimits(field)) {
                inputEntries.set(id, field.entry);
                const label = '<label for="' + id + '">' + name
                    + ' <output class="' + STYLE.num + '" for="' + id + '">' + text + '</output></label>';
                const slider = '<input type="range" name="' + id + '" id="' + id + '"'
                    + limitAttrs(field.item, field.item.to, field.entry)
                    + ' value="' + esc(fieldShown(field.entry.number, field.entry)) + '" aria-valuetext="' + text + '">';
                html = label + block('div', slider, STYLE.row);
            }
            sliders += block('div', html, STYLE.field, field.item.name);
        });
        const heading = simpleLabel((group(KW.input) || {}).name) || TEXTS[TXT.inputs];
        return sliders === '' ? '' : block('aside', block('h2', esc(heading))
            + (buttons === '' ? '' : presets)
            + block('div', sliders, STYLE.sliders) + block('div', simpleNotes(active), STYLE.notes), STYLE.panel);
    }

    /* the first simple preset whose numbers are all the numbers of the page, null if none (ui_list::active_preset) */
    function activePreset() {
        return items(KW.preset).filter(isSimple).find(function (item) {
            const numbers = presetNumbers(item.to);
            return numbers.length > 0 && numbers.every(function (n) {
                return checkSame(Number(n.entry.number), Number(n.preset.number));
            });
        }) || null;
    }

    /* per number field that the preset sets the value of the page and of the preset (ui_list::preset_values) */
    function presetNumbers(preset) {
        return Array.from(simpleFields.values()).map(function (field) {
            return {entry: field.entry, preset: cellEntry([preset, field.item.to])};
        }).filter(function (n) {
            return n.preset !== null;
        });
    }

    /* the source of the numbers and the assumptions without a slider (ui_list::simple_notes) */
    function simpleNotes(active) {
        const texts = [];
        if (active !== null) {
            texts.push(esc(simpleHint(active.name)));
        } else if (items(KW.preset).some(isSimple)) {
            texts.push(esc(Array.from(simpleSliders().values()).map(function (field) {
                return simpleLabel(field.item.name);
            }).join(', ') + ': ' + TEXTS[TXT.own_numbers]));
        }
        const grp = group(KW.assumption);
        if (grp !== null && simpleHint(grp.name) !== '') {
            texts.push(esc(simpleLabel(grp.name)) + ': ' + textHtml(simpleHint(grp.name)));
        }
        return texts.length === 0 ? '' : block('p', texts.join(' '));
    }

    /* the simple rows with both scenarios in one cell and the verdict (ui_list::simple_results) */
    function simpleResults() {
        const heading = simpleLabel((group(KW.column) || {}).name);
        // the scenario of the page and the one to compare with, but not their difference
        const cols = columns(items(KW.column)).filter(function (c) {
            return !c.difference;
        }).slice(0, 2);
        const rows = resultRows(cols, items(KW.rowgroup));
        // the numbers of all rows set the format, so that the simple page shows the numbers of the full page
        const formats = resultFormats(cols, rows, true);
        const body = rows.filter(function (r) {
            return isSimple(r.row);
        }).map(function (r) {
            const cell = block('td', esc(simpleCellText(r, cols, formats)), STYLE.number + ' ' + STYLE.num);
            return block('tr', block('td', esc(simpleLabel(r.row.name))) + cell, '', r.row.name);
        }).join('');
        return (heading === '' ? '' : block('h2', esc(heading)))
            + (body === '' ? '' : block('table', block('tbody', body))) + simpleVerdict();
    }

    /* both numbers of a row with a shared unit only once e.g. "4.5 instead of 7.5 TWh" (ui_list::simple_cell_text) */
    function simpleCellText(r, cols, formats) {
        const form = unitSetting(UNIT_FORMS, r.row, r.grp);
        const parts = [];
        r.cells.forEach(function (e, i) {
            if (e !== null && e.number !== null) {
                const decimals = resultDecimals(r.row, cols[i]);
                const number = numberText(e, formats[i], false, decimals, form);
                const withUnit = numberText(e, formats[i], true, decimals, form);
                parts.push({number: number, unit: withUnit.slice(number.length)});
            }
        });
        if (parts.length === 2 && parts[0].unit === parts[1].unit) {
            parts[0].unit = '';
        }
        return parts.map(function (part) {
            return part.number + part.unit;
        }).join(' ' + TEXTS[TXT.instead_of] + ' ');
    }

    /* the state of the verdict in one line without the meter (ui_list::simple_verdict) */
    function simpleVerdict() {
        const grp = group(KW.verdict);
        const state = isSimple(grp) ? verdictState(grp) : null;
        const states = grp === null ? [] : subItems(grp.name, VERB.has);
        return state === null || states.length < 3 ? '' : block('div', block('p', esc(simpleLabel(grp.name)))
            + block('p', esc(simpleLabel(states[state.idx].name)), STYLE.headline),
            'verdict ' + VERDICT_STATES[state.idx], grp.name);
    }

    /* the simple page with the link to the full page below the panels */
    function simplePage() {
        return simpleTitle() + block('div', simpleInputs()
            + '<section class="' + STYLE.panel + '" aria-live="polite">' + simpleResults() + '</section>', STYLE.grid)
            + block('p', '<a href="' + esc(safeUrl(settings.simple)) + '">' + esc(TEXTS[TXT.more]) + '</a>',
                STYLE.center);
    }

    /* a preset of the simple page sets also the numbers without a slider e.g. the construction time and keeps a
       number that is no step of its slider */
    function applySimplePreset(preset) {
        presetNumbers(preset).forEach(function (n) {
            n.entry.number = n.preset.number;
        });
        redrawSimplePage();
    }

    /* the changed parts only, because a new slider would end the move of the user */
    function redrawSimplePage() {
        measured(MEASURE.recalculate, recalculate);
        const panel = host.querySelector('.' + STYLE.grid + ' > section.' + STYLE.panel);
        panel.innerHTML = measured(MEASURE.panel, simpleResults);
        const active = activePreset();
        host.querySelectorAll('[data-preset]').forEach(function (button) {
            const isActive = active !== null && active.to === button.dataset.preset;
            button.classList.toggle(STYLE.active, isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });
        simpleSliders().forEach(function (field, id) {
            const input = document.getElementById(id);
            const text = sliderText(field);
            if (hasLimits(field)) {
                input.value = fieldShown(field.entry.number, field.entry);
                input.setAttribute('aria-valuetext', text);
                host.querySelector('output[for="' + id + '"]').textContent = text;
            } else {
                input.textContent = text;
            }
        });
        const notes = host.querySelector('.' + STYLE.notes);
        if (notes !== null) {
            notes.innerHTML = simpleNotes(active);
        }
        lowerChemicalDigits(host);
    }

    /* the number of an input for the calculation: the value of a checkbox stays 1 also if it is unchecked, and a number field of a share shows percent */
    function enteredNumber(input, entry) {
        let result = Number(input.value);
        if (input.type === 'checkbox') {
            result = Number(input.checked);
        } else if ((input.type === 'number' || input.type === 'range') && entry !== undefined && showsPercent(entry)) {
            result = result / 100;
        }
        return result;
    }

    /* the changed input for the next calculation; true if it has a number or chooses an order */
    function applyInput(changed) {
        let input = changed;
        // a slider and its number field show the same number
        if (input.dataset.field) {
            const number = document.getElementById(input.dataset.field);
            number.value = input.value;
            input = number;
        } else if (input.id) {
            const range = document.getElementById('r' + input.id);
            if (range !== null) {
                range.value = input.value;
            }
        }
        const entry = inputEntries.get(input.name);
        const value = enteredNumber(input, entry);
        const hasNumber = entry !== undefined && input.value !== '' && isFinite(value);
        if (hasNumber) {
            entry.number = value;
        }
        // an option of an order selector sets no number, but the order of the rows and of prior
        const isOrder = orderOptions.has(input.value);
        if (isOrder) {
            chooseOrder(input.name, orderOptions.get(input.value));
        }
        return hasNumber || isOrder;
    }

    function refreshResults(event) {
        // a field of a detail table is drawn again with the result panel, so it is calculated when the user leaves it
        // and not while the user types
        const inPanel = event.target.closest('section.' + STYLE.panel) !== null;
        const typing = event.type === 'input' && inPanel;
        if (!typing && applyInput(event.target)) {
            if (settings.simple) {
                redrawSimplePage();
            } else {
                redrawResults();
            }
        }
    }

    /* the result of the step, whose time the page adds as a performance measure with the name */
    function measured(name, step) {
        const start = performance.now();
        const result = step();
        performance.measure(name, {start: start});
        return result;
    }

    /* the result panel again with the numbers of the inputs, the open blocks staying open */
    function redrawResults() {
        const panel = host.querySelector('.' + STYLE.grid + ' > section.' + STYLE.panel);
        if (panel !== null) {
            measured(MEASURE.recalculate, recalculate);
            const open = Array.from(panel.querySelectorAll('details')).map(function (d) {
                return d.open;
            });
            panel.outerHTML = measured(MEASURE.panel, resultPanel);
            measured(MEASURE.readOnly, redrawReadOnlyFields);
            host.querySelector('div.' + STYLE.warnings).innerHTML = measured(MEASURE.warnings, warningTexts);
            host.querySelectorAll('.' + STYLE.grid + ' > section.' + STYLE.panel + ' details').forEach(function (d, i) {
                d.open = open[i] === true;
            });
            lowerChemicalDigits(host);
        }
    }

    /* a preset sets each input that has a value of the preset phrase */
    function applyPreset(event) {
        const name = event.target.dataset ? event.target.dataset.preset : undefined;
        if (name && settings.simple) {
            applySimplePreset(name);
        } else if (name) {
            let changed = false;
            inputPhrases.forEach(function (phrase, field) {
                const entry = cellEntry([name, phrase]);
                const input = document.getElementById(field);
                if (entry !== null && input !== null) {
                    input.value = fieldShown(entry.number, inputEntries.get(field) || entry);
                    changed = applyInput(input) || changed;
                }
            });
            if (changed) {
                redrawResults();
            }
        }
    }

    /* the sensitivity table gets its numbers when the user opens it; the toggle event does not bubble */
    function toggleSensitivity(event) {
        const isTable = event.target.classList.contains(STYLE.sensitivity);
        if (isTable && event.target.open !== sensitivityOpen) {
            sensitivityOpen = event.target.open;
            redrawResults();
        }
    }

    /* an opened csv box selects its text and copies it to the clipboard; if the browser blocks the copy, the selected
       text stays to copy by hand; the toggle event does not bubble */
    function toggleCopy(event) {
        const box = event.target;
        const area = box.classList.contains(STYLE.copy) && box.open ? box.querySelector('textarea') : null;
        if (area !== null) {
            area.focus();
            area.select();
            if (navigator.clipboard) {
                navigator.clipboard.writeText(area.value).catch(function () {
                    // the text stays selected for a copy by hand
                });
            }
        }
    }

    // the stored results are checked once, after an input change the page shows the numbers that it calculates
    checkResults();
    // an instance without stored results gets those of the first instance, and then the sums over all instances
    // include it, like after "Add child"
    const copied = addMissingInstanceResults();
    if (recalculateAll || copied) {
        recalculate();
    }
    pageOperands = new Set(operandValues());
    pageSources = sourceNames();
    // the host has the style of the use case page (system_page::calculator_json), so it gets only its content
    const simpleFields = settings.simple ? numberItems() : new Map();
    host.innerHTML = settings.simple ? simplePage() : title() + block('div', inputPanel() + resultPanel(), STYLE.grid);
    lowerChemicalDigits(host);
    host.addEventListener('input', refreshResults);
    host.addEventListener('change', refreshResults);
    // first, so that a save that the user keeps from losing the changes of the other form sends no case either
    host.addEventListener('submit', confirmUnsaved);
    host.addEventListener('submit', saveCase);
    host.addEventListener('click', applyPreset);
    host.addEventListener('click', addInstance);
    host.addEventListener('click', removeInstance);
    host.addEventListener('click', downloadNumbers);
    host.addEventListener('click', chooseImportFile);
    host.addEventListener(IMPORT_EVENT, importFile);
    host.addEventListener('toggle', toggleSensitivity, true);
    host.addEventListener('toggle', toggleCopy, true);

}

/* the calculator page of the server (system_page::calculator_json); the calculator editor has no host of the page */
(function () {

    // the html ids of the data, the same as the CALC_EDITOR_* and CALC_PAGE_* consts of system_page
    const HOST_ID = 'calcPage';
    const SEED_ID = 'seed';
    const SETTINGS_ID = 'calcPageSettings';
    // the name of the build of the page, which the page measures like the steps of the redraw (MEASURE)
    const PAGE_MEASURE = 'calc page build';

    /* the json of a data element, where an id beyond the safe integer of javascript e.g. the group id of a value is read as text */
    function readJson(id) {
        const element = document.getElementById(id);
        let result = null;
        if (element !== null) {
            result = JSON.parse(element.textContent.replace(/("id":\s*)(-?\d{16,})(?=\s*[,}\]])/g, '$1"$2"'));
        }
        return result;
    }

    const host = document.getElementById(HOST_ID);
    if (host !== null) {
        const start = performance.now();
        renderCalculatorPage(host, readJson(SEED_ID), readJson(SETTINGS_ID), false);
        performance.measure(PAGE_MEASURE, {start: start});
    }

})();
