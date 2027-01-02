/*

    src/main/resources/script/calculator.js - repeat the calculation of a calculator page in the browser
    ---------------------------------------

    the only script of the html frontend (docs/llm/frontend.md "Javascript only for the
    calculator"): when an input of a calculator page changes, the results of the page are
    calculated again with the entered numbers and the cells show the new numbers

    the page gives everything as data (ui_list::calculator_script): the numbers by their html
    id, the calculation of each result as tokens, the number that each input sets and the number
    and the format of each cell; the script never runs a formula text as code, it only evaluates
    numbers, + - * / and brackets like shared/calc/arithmetic.php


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

(function () {

    // the html id and the keys of the data, the same as the CALC_* consts of ui_list
    const DATA_ID = 'calc-data';
    // the url var of a number field and of its unit, the same as url_var NUMERIC_VALUE and PHRASE, and the unit of a field in percent, the same as sandbox_value UNIT_PERCENT
    const NUMBER_VAR = 'n';
    const UNIT_VAR = 'p';
    const UNIT_PERCENT = '%';
    // the id and the style of the warnings and the float noise that a warning ignores, the same as ui_list CALC_WARNINGS_ID, styles INPUT_WARNING and ui_list CALC_WARNING_DECIMALS
    const WARNINGS_ID = 'calc-warnings';
    const WARNING_STYLE = 'warn';
    // a shown number is first rounded to these decimals, the same as number_format NOISE_DECIMALS
    const NOISE_DECIMALS = 8;
    // the style of the sub text of a cell, the same as styles CALC_SUB
    const SUB_STYLE = 'sub';
    // a chemical formula of the format e.g. CO2, but not as a part of a longer name e.g. CO2eq, and the elements whose
    // text shows no tag, the same as html_base CHEMICAL_FORMULA_PATTERN without the entity check, because a text node
    // has no entity, and PLAIN_TEXT_ELEMENTS
    const CHEMICAL_FORMULA_PATTERN = '(?<![\\p{L}\\p{N}])(?:%s)(?![\\p{L}\\p{N}])';
    const PLAIN_TEXT_ELEMENTS = 'script, style, title, textarea, option, svg';
    // the style of the sensitivity table and of a cell with a number, the same as styles CALC_SENSITIVITY and
    // CALC_NUMBER
    const SENSITIVITY_STYLE = 'sensitivity';
    const NUMBER_STYLE = 'n';
    const WARNING_DECIMALS = 12;
    // the float noise that a check row ignores, the same as ui_list CALC_CHECK_TOLERANCE
    const CHECK_TOLERANCE = 1e-9;
    // the size of a line diagram and the suffix of its legend, the same as html_base DIAGRAM_* and ui_list CALC_DIAGRAM_LEGEND_SUFFIX
    const DIAGRAM = {width: 760, height: 200, left: 70, right: 12, top: 12, bottom: 24};
    const LEGEND_SUFFIX = '-legend';
    // the kinds of the tokens, the same as the TOKEN_* consts of formula_calc
    const TOKEN_NUM = 'n';
    const TOKEN_OP = 'o';
    const TOKEN_REF = 'r';
    // the math functions, the separator of their arguments and the power, the same as the chars::FUNC_* and chars::POW
    const FUNC_MIN = 'min';
    const FUNC_MAX = 'max';
    const FUNC_IF = 'if';
    const FUNC_ARG_SEPARATOR = ';';
    const POWER = '^';
    // the logarithm like arithmetic::log_number, to the base 10 if no base is given
    const LOG_NUMBER = (nums) => nums.length === 1 ? Math.log10(nums[0]) : (nums.length === 2 && nums[1] > 0 && nums[1] !== 1 ? Math.log(nums[0]) / Math.log(nums[1]) : NaN);
    // the functions of a list like arithmetic::list_number; formula_calc::tokens has written all values of a list as the arguments
    const LIST_NUMBER = {sum: (nums) => nums.reduce((a, b) => a + b, 0), count: (nums) => nums.length, mean: (nums) => nums.reduce((a, b) => a + b, 0) / nums.length, largest: (nums) => nums.length === 0 ? NaN : Math.max(...nums), smallest: (nums) => nums.length === 0 ? NaN : Math.min(...nums)};
    // round and floor take their argument without the float noise below these decimals like arithmetic::ROUND_NOISE_DECIMALS;
    // toFixed rounds the exact binary value like the php round, also for a large number
    const ROUND_NOISE_DECIMALS = 12;
    const WITHOUT_NOISE = (x) => Number(x.toFixed(ROUND_NOISE_DECIMALS));
    // the functions of one number like arithmetic::one_number, so also round away from zero and an angle in radian
    const ONE_NUMBER = {abs: Math.abs, cos: Math.cos, exp: Math.exp, floor: (x) => Math.floor(WITHOUT_NOISE(x)), ln: Math.log, log: Math.log10, round: (x) => Math.sign(x) * Math.round(Math.abs(WITHOUT_NOISE(x))), sec: (x) => 1 / Math.cos(x), sin: Math.sin, sqrt: Math.sqrt};

    const element = document.getElementById(DATA_ID);
    if (element === null) {
        return;
    }
    const data = JSON.parse(element.textContent);
    const chemicalNames = data.format.chemical_formulas || [];
    const chemicalPattern = chemicalNames.length > 0
        ? new RegExp(CHEMICAL_FORMULA_PATTERN.replace('%s', chemicalNames.map((name) => name.replace(/[.*+?^${}()|[\]\\\/]/g, '\\$&')).join('|')), 'gu')
        : null;

    /**
     * evaluate the tokens of one calculation with the grammar of shared/calc/arithmetic.php:
     * a sum of products of powers of signed numbers, brackets or a math function
     *
     * @param tokens the tokens of the calculation
     * @param numberOf the function that returns the number of a referenced html id or null
     * @returns the number or null if the tokens are no valid calculation, a number is missing or a division is by zero
     */
    function evaluate(tokens, numberOf) {
        let pos = 0;
        let valid = true;
        // a number that cannot be calculated e.g. a division by zero, which an if function may leave out
        let noNumber = false;

        function isOp(chars) {
            return pos < tokens.length && TOKEN_OP in tokens[pos] && chars.includes(tokens[pos][TOKEN_OP]);
        }

        function sum() {
            let result = product();
            while (valid && isOp(['+', '-'])) {
                const op = tokens[pos++][TOKEN_OP];
                const right = product();
                result = finite(op === '+' ? result + right : result - right);
            }
            return result;
        }

        function product() {
            let result = power();
            while (valid && isOp(['*', '/'])) {
                const op = tokens[pos++][TOKEN_OP];
                const right = power();
                if (op === '*') {
                    result = finite(result * right);
                } else if (right === 0) {
                    noNumber = true;
                } else {
                    result = result / right;
                }
            }
            return result;
        }

        // from right to left and a number keeps its sign, the same as arithmetic::power
        function power() {
            let result = signed();
            if (valid && isOp([POWER])) {
                pos++;
                result = finite(Math.pow(result, power()));
            }
            return result;
        }

        function finite(num) {
            noNumber = noNumber || !Number.isFinite(num);
            return num;
        }

        function signed() {
            let result;
            if (isOp(['-'])) {
                pos++;
                result = -signed();
            } else {
                if (isOp(['+'])) {
                    pos++;
                }
                result = atom();
            }
            return result;
        }

        function bracketClose() {
            if (isOp([')'])) {
                pos++;
            } else {
                valid = false;
            }
        }

        /* the number that pick keeps of the sums separated by the argument separator (chars::FUNC_ARG_SEPARATOR) */
        function pickArgument(pick) {
            let result = sum();
            while (valid && isOp([FUNC_ARG_SEPARATOR])) {
                pos++;
                result = pick(result, sum());
            }
            bracketClose();
            return result;
        }

        function listArguments() {
            const result = [sum()];
            while (valid && isOp([FUNC_ARG_SEPARATOR])) {
                pos++;
                result.push(sum());
            }
            bracketClose();
            return result;
        }

        function expect(chars) {
            valid = valid && isOp(chars);
            pos++;
        }

        // two sums compared by = or a sum that is true if it is not zero
        function compare() {
            const left = sum();
            let result = Number.isFinite(left) && left !== 0;
            if (valid && isOp(['='])) {
                pos++;
                const right = sum();
                result = Number.isFinite(left) && Number.isFinite(right) && left === right;
            }
            return result;
        }

        function andCondition() {
            let result = compare();
            while (valid && isOp(['&'])) {
                pos++;
                const right = compare();
                result = result && right;
            }
            return result;
        }

        function orCondition() {
            let result = andCondition();
            while (valid && isOp(['|'])) {
                pos++;
                const right = andCondition();
                result = result || right;
            }
            return result;
        }

        // the then or the else part, only a number of the chosen part counts like in arithmetic::if_function
        function ifFunction() {
            const isTrue = orCondition();
            expect([FUNC_ARG_SEPARATOR]);
            const noNumberBefore = noNumber;
            const thenNum = sum();
            const noThen = noNumber;
            noNumber = noNumberBefore;
            expect([FUNC_ARG_SEPARATOR]);
            const elseNum = sum();
            noNumber = isTrue ? noThen : noNumber;
            bracketClose();
            return isTrue ? thenNum : elseNum;
        }

        function atom() {
            let result = 0;
            if (isOp(['('])) {
                pos++;
                result = sum();
                bracketClose();
            } else if (isOp([FUNC_MIN, FUNC_MAX])) {
                const pick = isOp([FUNC_MIN]) ? Math.min : Math.max;
                pos++;
                expect(['(']);
                result = pickArgument(pick);
            } else if (isOp([FUNC_IF])) {
                pos++;
                expect(['(']);
                result = ifFunction();
            } else if (isOp(['log'])) {
                pos++;
                expect(['(']);
                result = finite(LOG_NUMBER(listArguments()));
            } else if (isOp(Object.keys(ONE_NUMBER))) {
                const calc = ONE_NUMBER[tokens[pos++][TOKEN_OP]];
                expect(['(']);
                const arg = sum();
                bracketClose();
                result = finite(calc(arg));
            } else if (isOp(Object.keys(LIST_NUMBER))) {
                const calc = LIST_NUMBER[tokens[pos++][TOKEN_OP]];
                expect(['(']);
                result = finite(calc(listArguments()));
            } else if (pos < tokens.length && TOKEN_NUM in tokens[pos]) {
                result = tokens[pos++][TOKEN_NUM];
            } else if (pos < tokens.length && TOKEN_REF in tokens[pos]) {
                const num = numberOf(tokens[pos++][TOKEN_REF]);
                if (num === null) {
                    noNumber = true;
                } else {
                    result = num;
                }
            } else {
                valid = false;
            }
            return result;
        }

        const result = sum();
        return valid && !noNumber && pos === tokens.length ? result : null;
    }

    /**
     * @param numbers the numbers of the page with the entered numbers
     * @returns the numbers with each result calculated again, a result that cannot be calculated keeps its number
     */
    function calculate(numbers) {
        const done = {};
        const busy = {};

        function numberOf(key) {
            let result = key in numbers ? numbers[key] : null;
            if (key in data.results && !(key in done) && !(key in busy)) {
                // a result that uses itself keeps its number instead of an endless calculation
                busy[key] = true;
                const num = evaluate(data.results[key], numberOf);
                delete busy[key];
                if (num !== null) {
                    numbers[key] = num;
                    result = num;
                }
                done[key] = true;
            }
            return result;
        }

        Object.keys(data.results).forEach(numberOf);
        return numbers;
    }

    /**
     * @param num a number
     * @param decimals the number of decimals
     * @returns the number rounded half away from zero like the php round
     */
    function round(num, decimals) {
        const factor = Math.pow(10, decimals);
        return Math.sign(num) * Math.round(Math.abs(num) * factor) / factor;
    }

    /**
     * @param num a number
     * @param decimals the number of decimals
     * @returns the number with the decimals, the decimal point and the thousand separator of the user like the php number_format
     */
    function fixed(num, decimals) {
        const rounded = round(round(num, NOISE_DECIMALS), decimals);
        const parts = Math.abs(rounded).toFixed(decimals).split('.');
        const digits = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, data.format.thousand_sep);
        const sign = rounded < 0 ? '-' : '';
        return sign + digits + (decimals > 0 ? data.format.dec_point + parts[1] : '');
    }

    /**
     * @param num the number of a cell
     * @param cell the format of the cell: the factor and the decimals of the unit that the cell shows (see web\helper\number_format)
     * @returns the text of the cell like ui_list::calculator_cell_text
     */
    function text(num, cell) {
        let result;
        if (cell.percent !== null) {
            // the decimals that the row sets are always shown, else the percent decimals of the user at most
            result = cell.percent_decimals === null
                ? String(round(num * 100, data.format.percent_decimals))
                : fixed(num * 100, cell.percent_decimals);
            if (cell.percent !== '') {
                result += data.format.unit_sep + cell.percent;
            }
        } else {
            result = fixed(num * cell.factor, cell.decimals);
        }
        // a linked unit is added as a link element by show
        if (cell.unit !== '' && !cell.unit_url) {
            result += data.format.unit_sep + cell.unit;
        }
        return result;
    }

    /**
     * @param cell the format of a cell whose unit links to the page of the unit phrase (ui_list::CALC_CELL_UNIT_URL)
     * @returns the separator and the link of the unit, which show adds behind the number
     */
    function unitLink(cell) {
        const link = document.createElement('a');
        link.href = cell.unit_url;
        link.textContent = cell.unit;
        const result = document.createDocumentFragment();
        result.append(data.format.unit_sep, link);
        return result;
    }

    /**
     * @param num the number of a cell
     * @param cell the format of the cell like for text
     * @returns the number rounded like its text, so that the sign of a cell is the sign of its text (ui_list::calculator_cell_shown)
     */
    function shownNumber(num, cell) {
        let result;
        if (cell.percent !== null) {
            result = round(num * 100, cell.percent_decimals === null ? data.format.percent_decimals : cell.percent_decimals);
        } else {
            result = round(round(num * cell.factor, NOISE_DECIMALS), cell.decimals);
        }
        return result;
    }

    /**
     * write the numbers into the cells of the page, a signed cell in the positive or negative style
     *
     * @param numbers the numbers of the page by their html id
     */
    function show(numbers) {
        Object.entries(data.cells).forEach(([id, cell]) => {
            const td = document.getElementById(id);
            if (td !== null && cell.number in numbers) {
                const num = numbers[cell.number];
                const txt = text(num, cell);
                const shown = shownNumber(num, cell);
                // the number and its unit link are in the span of a signed number, like on the server page
                const box = cell.signed || cell.plus ? document.createElement('span') : td;
                box.textContent = (cell.plus && shown > 0 ? '+' : '') + txt;
                if (cell.unit !== '' && cell.unit_url) {
                    box.appendChild(unitLink(cell));
                }
                if (box !== td) {
                    box.className = shown < 0 ? data.format.negative : (shown > 0 || !cell.plus ? data.format.positive : '');
                    td.replaceChildren(box);
                }
                if (cell.sub) {
                    const sub = document.createElement('span');
                    sub.className = SUB_STYLE;
                    sub.textContent = cell.sub;
                    td.appendChild(sub);
                }
                lowerChemicalDigits(td);
            }
        });
    }

    /**
     * write the digits of each chemical formula in the texts below the element as subscript e.g. CO2 as CO<sub>2</sub>
     * like the server page (html_base::chemical_formula_subscript); a lowered formula is no match any more
     *
     * @param root the element whose texts the script has written
     */
    function lowerChemicalDigits(root) {
        if (chemicalPattern !== null) {
            const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
            const nodes = [];
            while (walker.nextNode()) {
                nodes.push(walker.currentNode);
            }
            nodes.filter((node) => node.parentElement !== null && node.parentElement.closest(PLAIN_TEXT_ELEMENTS) === null).forEach((node) => {
                chemicalPattern.lastIndex = 0;
                const found = node.nodeValue.match(chemicalPattern);
                if (found !== null && found.length > 0) {
                    const parts = node.nodeValue.split(chemicalPattern);
                    node.replaceWith(...parts.flatMap((part, i) => i < found.length ? [part, subscriptDigits(found[i])] : [part]));
                }
            });
        }
    }

    /**
     * @param name the name of a chemical formula e.g. CO2
     * @returns the name with its digits as subscript e.g. CO<sub>2</sub> (html_base::digits_as_subscript)
     */
    function subscriptDigits(name) {
        const result = document.createDocumentFragment();
        name.split(/(\d+)/).forEach((part, i) => {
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

    /**
     * show the warnings whose number is above zero like ui_list::calculator_warnings
     *
     * @param numbers the numbers of the page by their html id
     */
    function showWarnings(numbers) {
        const host = document.getElementById(WARNINGS_ID);
        if (host !== null) {
            const shown = new Set((data.warnings || []).filter((warning) => {
                return round(numbers[warning.number] ?? 0, WARNING_DECIMALS) > 0;
            }).map((warning) => warning.text));
            host.replaceChildren(...Array.from(shown).map((warningText) => {
                const div = document.createElement('div');
                div.className = WARNING_STYLE;
                div.textContent = warningText;
                return div;
            }));
            lowerChemicalDigits(host);
        }
    }

    /**
     * show the status of the rows of the check table like ui_list::calculator_check_row
     *
     * @param numbers the numbers of the page by their html id
     */
    function showChecks(numbers) {
        (data.checks || []).forEach((check) => {
            const td = document.getElementById(check.id);
            if (td !== null) {
                const got = numbers[check.number] ?? null;
                const noise = CHECK_TOLERANCE * Math.max(1, Math.abs(got), Math.abs(check.expected));
                const status = got !== null && Math.abs(got - check.expected) <= noise ? check.match : check.differs;
                const span = document.createElement('span');
                span.className = status[1];
                span.textContent = status[0];
                td.replaceChildren(span);
            }
        });
    }

    /**
     * draw the lines of the diagrams with the new numbers like html_base::line_diagram;
     * the lines at zero and at the biggest number stay, because the numbers are scaled to them
     *
     * @param numbers the numbers of the page by their html id
     */
    function showDiagrams(numbers) {
        (data.diagrams || []).forEach((diagram) => {
            const host = document.getElementById(diagram.id);
            const lines = diagram.lines.map((line) => line.numbers.map((key) => numbers[key] ?? null));
            if (host !== null && !lines.flat().includes(null)) {
                const max = Math.max(1, ...lines.flat().map(Math.abs));
                const half = (DIAGRAM.height - DIAGRAM.top - DIAGRAM.bottom) / 2;
                const wid = DIAGRAM.width - DIAGRAM.left - DIAGRAM.right;
                const groups = host.querySelectorAll('g');
                lines.forEach((nums, pos) => {
                    if (groups[pos] === undefined) {
                        return;
                    }
                    const line = diagram.lines[pos];
                    const circles = groups[pos].querySelectorAll('circle');
                    const points = nums.map((num, k) => {
                        const x = (DIAGRAM.left + k * wid / Math.max(1, nums.length - 1)).toFixed(1);
                        const y = (DIAGRAM.top + half * (1 - num / max)).toFixed(1);
                        if (circles[k] !== undefined) {
                            circles[k].setAttribute('cx', x);
                            circles[k].setAttribute('cy', y);
                            const title = circles[k].querySelector('title');
                            if (title !== null) {
                                title.textContent = line.titles[k] + fixed(num, 2) + line.unit;
                            }
                        }
                        return x + ',' + y;
                    });
                    const polyline = groups[pos].querySelector('polyline');
                    if (polyline !== null) {
                        polyline.setAttribute('points', points.join(' '));
                    }
                    const legend = document.getElementById(diagram.id + LEGEND_SUFFIX + pos);
                    if (legend !== null) {
                        legend.textContent = line.label + fixed(nums[nums.length - 1], 2) + line.unit;
                    }
                });
                const texts = host.querySelectorAll('text');
                if (texts.length >= 3) {
                    texts[0].textContent = '+' + fixed(max, 0);
                    texts[2].textContent = '-' + fixed(max, 0);
                }
            }
        });
    }

    /**
     * @param {string} name the url var of the input
     * @returns {Element|undefined} the input, which is the last element, because the hidden field of a checkbox is in front of it
     */
    function inputOf(name) {
        const all = document.getElementsByName(name);
        return all[all.length - 1];
    }

    /**
     * @param {string} name the url var of the input
     * @returns {boolean} true if the field shows a stored ratio in percent, which its unit var says (ui_list::calculator_save_map)
     */
    function isPercentField(name) {
        const unit = document.getElementsByName(UNIT_VAR + name.slice(NUMBER_VAR.length))[0];
        return unit !== undefined && unit.value === UNIT_PERCENT;
    }

    /**
     * @param {string} name the url var of the input
     * @returns {number} the number of the input for the calculation, NaN if it has none; the value of a checkbox stays 1 also if it is unchecked
     */
    function inputNumber(name) {
        const input = inputOf(name);
        let result = NaN;
        if (input !== undefined) {
            result = input.type === 'checkbox' ? Number(input.checked) : parseFloat(input.value);
            result = isPercentField(name) ? result / 100 : result;
        }
        return result;
    }

    /**
     * empty the cells of the sensitivity table, because the server has calculated them with the stored numbers of
     * the inputs and this script does not calculate them again (system_page::calculation_result)
     */
    function clearSensitivity() {
        document.querySelectorAll('details.' + SENSITIVITY_STYLE + ' td.' + NUMBER_STYLE).forEach((cell) => {
            cell.textContent = '';
        });
    }

    /**
     * calculate the page again with the numbers of all inputs and show the results
     */
    function update() {
        const numbers = Object.assign({}, data.numbers);
        Object.entries(data.inputs).forEach(([name, key]) => {
            const num = inputNumber(name);
            if (!Number.isNaN(num)) {
                numbers[key] = num;
            }
        });
        const calculated = calculate(numbers);
        show(calculated);
        showWarnings(calculated);
        showChecks(calculated);
        showDiagrams(calculated);
        clearSensitivity();
    }

    Object.keys(data.inputs).forEach((name) => {
        const input = inputOf(name);
        if (input !== undefined) {
            input.addEventListener('input', update);
            input.addEventListener('change', update);
        }
    });

})();
