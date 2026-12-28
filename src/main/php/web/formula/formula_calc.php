<?php

/*

    web/formula/formula_calc.php - repeat the calculation of a result with the values of a page
    ----------------------------

    the frontend calculates a result from the values and results it has loaded, so that a stale
    stored result is never shown silently (docs/llm/frontend.md "The frontend calculates, a save
    job verifies"); the phrase names of the formula are replaced by the numbers of the page the
    same way as the import validation does (data_object::expression_with_values)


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

namespace Zukunft\ZukunftCom\main\php\web\formula;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::FORMULA . 'formula_list.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::RESULT . 'result.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VALUE . 'value.php';
include_once html_paths::VALUE . 'value_list.php';
include_once html_paths::SHARED_CALC . 'arithmetic.php';
include_once html_paths::SHARED_CALC . 'phrase_kinds.php';
include_once html_paths::SHARED_CALC . 'prior_operand.php';
include_once html_paths::SHARED_CONST . 'chars.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\result\result;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\shared\calc\arithmetic;
use Zukunft\ZukunftCom\main\php\shared\calc\phrase_kinds;
use Zukunft\ZukunftCom\main\php\shared\calc\prior_operand;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\library;
use WeakMap;

class formula_calc
{

    // the decimals compared, the same as the import validation (data_object::CALC_VALIDATION_DECIMALS)
    const int DECIMALS = 2;

    // the kinds of the tokens of a calculation that the browser repeats (see tokens and calculator.js)
    const string TOKEN_NUM = 'n';
    const string TOKEN_OP = 'o';
    const string TOKEN_REF = 'r';
    // one number, one char of the arithmetic or of a condition or a math function between the operands
    const string TOKEN_PATTERN = '/\G\s*(\d+(?:\.\d+)?|[-+*\/()^=&|' . chars::FUNC_ARG_SEPARATOR . ']|'
        . chars::FUNC_MIN . '|' . chars::FUNC_MAX . '|' . chars::FUNC_IF . '|' . chars::FUNC_ABS . '|' . chars::FUNC_COS . '|'
        . chars::FUNC_EXP . '|' . chars::FUNC_FLOOR . '|' . chars::FUNC_LN . '|' . chars::FUNC_LOG . '|' . chars::FUNC_ROUND . '|' . chars::FUNC_SEC . '|'
        . chars::FUNC_SIN . '|' . chars::FUNC_SQRT . '|' . chars::FUNC_SUM . '|' . chars::FUNC_COUNT . '|' . chars::FUNC_MEAN . '|'
        . chars::FUNC_LARGEST . '|' . chars::FUNC_SMALLEST . ')/';

    // per value object the value itself and its phrase names, because each operand of each
    // result is searched in all values of the page, but the phrases of a value do not change;
    // the value is kept with its names, so a new object with a reused object id is not mixed up
    private array $names_by_val = [];
    // per list of the page its values and results by phrase name with the number of changes of the list when the
    // index was built, because each operand of each result is searched in the same lists (see candidates)
    private WeakMap $index_by_lst;
    // reads the number of the previous row for an operand with the name prior
    private prior_operand $pri;
    // the kinds of the phrases of a number e.g. stock for LISP, so that a list takes the rows of a kind
    private phrase_kinds $knd;

    /**
     * @param array $prior per phrase name of the page the phrase before it in its "is follower of" chain
     * @param array $kinds per phrase name of the page the phrases that it is a kind of (phrase_kinds::with_link)
     */
    function __construct(array $prior = [], array $kinds = [])
    {
        $this->pri = new prior_operand($prior);
        $this->knd = new phrase_kinds($kinds);
        $this->index_by_lst = new WeakMap();
    }

    /**
     * compared by the difference like the import validation, because rounding each number would
     * report e.g. 0.035 and 0.034999999, which round to 0.04 and 0.03
     *
     * @param float $stored the number of the stored result
     * @param float $calculated the number calculated with the values of the page
     * @return bool true if the numbers differ by the compared decimals or more
     */
    static function differs(float $stored, float $calculated): bool
    {
        return abs($stored - $calculated) >= pow(10, -self::DECIMALS);
    }

    /**
     * repeat the calculation of a result with the values and results of the page, e.g. the
     * lifetime production from the annual production and the lifetime of the installation
     *
     * @param result $res the stored result with its formula and the phrases of the values used
     * @param value_list $val_lst the values and results of the page, the values first
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @return float|null the number calculated with the values of the page or null if the formula or a value is missing
     */
    function result(result $res, value_list $val_lst, formula_list $frm_lst): ?float
    {
        $result = null;
        $exp = $this->page_expression($res, $frm_lst);
        if ($exp !== null) {
            $txt = $this->with_numbers($exp, $res, $val_lst, fn($val) => sprintf('%.12F', $val->number()));
            if ($txt !== null) {
                $result = new arithmetic()->calc($txt);
            }
        }
        return $result;
    }

    /**
     * the result number with the numbers of the page used as they are shown in the table and below
     * it the formula expression with the term names, e.g. '"0.75" = 2.5 * 30 %' and
     * '"gain" = "loss" * "rate"' for the tooltip of the result (see result::link_title); a title
     * attribute shows plain text only, so a latex formula could not be shown formatted
     *
     * @param result $res the stored result with its formula and the phrases of the values used
     * @param value_list $val_lst the values and results of the page, the values first
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @param user_message $msg to report a problem while formatting a number
     * @return string the two lines of the expression or an empty string if the formula or a value is missing
     */
    function expression_with_numbers(result $res, value_list $val_lst, formula_list $frm_lst, user_message $msg): string
    {
        $result = '';
        $exp = $this->page_expression($res, $frm_lst);
        if ($exp !== null) {
            $usr_txt = $frm_lst->get($res->frm->id())->get_usr_text();
            $txt = $this->with_numbers($exp, $res, $val_lst, fn($val) => $val->val_formatted($msg));
            if ($txt !== null) {
                $left = chars::TERM_DELIMITER . $res->val_formatted($msg) . chars::TERM_DELIMITER . ' ';
                $result = $left . chars::CHAR_CALC . $txt . "\n" . $usr_txt;
            }
        }
        return $result;
    }

    /**
     * @param result $res a result of the page
     * @param string $phr_name the name of a phrase e.g. PV-weighted consumption mix
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @return bool true if the phrase alone is left of the = of the formula, so the result is the number of the phrase
     *              and not e.g. the emission payback, which only names the phrase as its context
     */
    function calculates_phrase(result $res, string $phr_name, formula_list $frm_lst): bool
    {
        $result = false;
        $frm_id = $res->frm?->id() ?? 0;
        if ($frm_id != 0 and $frm_lst->has_id($frm_id)) {
            $left = new library()->str_left_of($frm_lst->get($frm_id)->get_usr_text(), chars::CHAR_CALC);
            $result = (trim(str_replace(chars::TERM_DELIMITER, '', $left)) == $phr_name);
        }
        return $result;
    }

    /**
     * the calculation of a result as tokens for the browser, which repeats it when an input of a
     * calculator page changes: each operand is the html id of the value or result that the
     * calculation of this page uses for it, so the browser needs no phrase names and never runs
     * a formula text as code
     *
     * @param result $res the stored result with its formula and the phrases of the values used
     * @param value_list $val_lst the values and results of the page, the values first
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @return array|null per token its kind (TOKEN_NUM, TOKEN_OP or TOKEN_REF) and its number, char
     *                    or html id; null if the formula, an operand or the arithmetic is missing
     */
    function tokens(result $res, value_list $val_lst, formula_list $frm_lst): ?array
    {
        $result = null;
        $exp = $this->page_expression($res, $frm_lst);
        if ($exp !== null) {
            $result = $this->operand_tokens($exp, $res, $val_lst);
        }
        return $result;
    }

    /**
     * @param string $exp the right part of the formula expression with the phrase names
     * @param result $res the result with the context phrases of the values used
     * @param value_list $val_lst the values and results of the page
     * @return array|null the tokens of the expression or null if an operand or the arithmetic is missing
     */
    private function operand_tokens(string $exp, result $res, value_list $val_lst): ?array
    {
        $ctx = $res->src_grp->phr_lst()->names();
        preg_match_all($this->operand_pattern(), $exp, $found, PREG_OFFSET_CAPTURE);
        $result = $this->lists_are_plain($exp) ? [] : null;
        $pos = 0;
        foreach ($found[0] as [$operand, $start]) {
            $names = array_map('trim', explode(chars::SEPARATOR, str_replace(chars::TERM_DELIMITER, '', $operand)));
            $vals = $this->values_of($names, $ctx, $res, $val_lst, $this->is_list_argument($exp, $start));
            $between = $this->arithmetic_tokens(substr($exp, $pos, $start - $pos));
            $is_first = $this->pri->is_first($names, $ctx);
            if ($result !== null and $is_first and $between !== null) {
                // the first row has no previous row and the number 0
                $result = [...$result, ...$between, ...$this->arithmetic_tokens('0')];
            } elseif ($result !== null and $vals != [] and $between !== null) {
                $result = [...$result, ...$between];
                foreach ($vals as $key => $val) {
                    if ($key > 0) {
                        $result[] = [self::TOKEN_OP => chars::FUNC_ARG_SEPARATOR];
                    }
                    $result[] = [self::TOKEN_REF => $val->html_id()];
                }
            } else {
                $result = null;
            }
            $pos = $start + strlen($operand);
        }
        $rest = $this->arithmetic_tokens(substr($exp, $pos));
        if ($result !== null and $rest !== null) {
            $result = [...$result, ...$rest];
        } else {
            $result = null;
        }
        return $result;
    }

    /**
     * @param string $txt a part of an expression between two operands e.g. " * 1000 / "
     * @return array|null the numbers and the chars of the arithmetic as tokens or null if the text has another char
     */
    function arithmetic_tokens(string $txt): ?array
    {
        $result = [];
        $pos = 0;
        while (preg_match(self::TOKEN_PATTERN, $txt, $found, 0, $pos)) {
            $pos += strlen($found[0]);
            if (is_numeric($found[1])) {
                $result[] = [self::TOKEN_NUM => (float)$found[1]];
            } else {
                $result[] = [self::TOKEN_OP => $found[1]];
            }
        }
        if (trim(substr($txt, $pos)) != '') {
            $result = null;
        }
        return $result;
    }

    /**
     * @param result $res a result of the page with its formula and the phrases of the values used
     * @param formula_list $frm_lst the formulas of the page
     * @return string|null the right part of the expression of the formula of the result
     *                     or null if the result has no context or the page lacks its formula
     */
    private function page_expression(result $res, formula_list $frm_lst): ?string
    {
        $result = null;
        $frm_id = $res->frm?->id() ?? 0;
        if ($res->src_grp != null and $frm_id != 0 and $frm_lst->has_id($frm_id)) {
            $usr_txt = $frm_lst->get($frm_id)->get_usr_text();
            $result = new library()->str_right_of($usr_txt, chars::CHAR_CALC);
        }
        return $result;
    }

    /**
     * replace each phrase name of the expression by the number of the value or result that names
     * the phrases and belongs to the context of the result
     *
     * @param string $exp the right part of the formula expression with the phrase names
     * @param result $res the result with the context phrases of the values used
     * @param value_list $val_lst the values and results of the page
     * @param callable $number_text the text of the number of a value, precise for the calculation or formatted for the user
     * @return string|null the expression with numbers or null if a value is missing
     */
    private function with_numbers(string $exp, result $res, value_list $val_lst, callable $number_text): ?string
    {
        $ctx = $res->src_grp->phr_lst()->names();
        $missing = !$this->lists_are_plain($exp);
        $txt = preg_replace_callback($this->operand_pattern(),
            function (array $found) use ($exp, $res, $val_lst, $ctx, $number_text, &$missing): string {
                $names = array_map('trim', explode(chars::SEPARATOR, str_replace(chars::TERM_DELIMITER, '', $found[0][0])));
                $is_list = $this->is_list_argument($exp, $found[0][1]);
                $vals = $this->values_of($names, $ctx, $res, $val_lst, $is_list);
                if ($vals == []) {
                    // the first row has no previous row and the number 0, which is no missing value
                    $missing = ($missing or !$this->pri->is_first($names, $ctx));
                    return '0';
                }
                // the copy of a result for an instance without results that is not calculated yet
                // (ui_list::calculate_copies) is missing and never the number 0
                if (array_any($vals, fn($val) => $this->is_open_copy($val))) {
                    $missing = true;
                    return '0';
                }
                $nums = array_map($number_text, $vals);
                return implode(chars::FUNC_ARG_SEPARATOR, $nums);
            }, $exp, -1, $count, PREG_OFFSET_CAPTURE);
        return $missing ? null : $txt;
    }

    /**
     * @param string $exp the right part of the formula expression with the phrase names
     * @return bool true if each list function has only plain operands or numbers as arguments, the same rule as the backend
     */
    private function lists_are_plain(string $exp): bool
    {
        return arithmetic::list_args_are_plain(preg_replace($this->operand_pattern(), 'x', $exp));
    }

    /**
     * @param string $exp the right part of the formula expression with the phrase names
     * @param int $start the position of the operand in the expression
     * @return bool true if the operand is an argument of a list function and stands for all its values
     */
    private function is_list_argument(string $exp, int $start): bool
    {
        return arithmetic::is_list_argument(substr($exp, 0, $start));
    }

    /**
     * @param array $names the phrase names of one operand
     * @param array $ctx the phrase names of the context of the result
     * @param result $res the result that is calculated
     * @param value_list $val_lst the values and results of the page
     * @param bool $is_list true for an argument of a list function
     * @return array the one value or result of the operand or, in a list function, all values of it
     */
    private function values_of(array $names, array $ctx, result $res, value_list $val_lst, bool $is_list): array
    {
        [$sel_names, $sel_ctx] = $this->pri->select($names, $ctx);
        if ($is_list) {
            $result = $this->list_values($sel_names, $sel_ctx, $res, $val_lst);
        } else {
            $val = $this->value_of($sel_names, $sel_ctx, $res, $val_lst);
            $result = $val == null ? [] : [$val];
        }
        return $result;
    }

    /**
     * the same selection as the backend (formula::list_numbers): all values and results that name the operand and
     * the context or a kind of it (phrase_kinds) e.g. the walk rows of LISP for the stocks, without a second number
     * of the same fact, without a number that includes all phrases of another number of the list
     * (phrase_kinds::with_fewest_phrases) and never a result of the formula that is calculated,
     * because its stored number is the result before this calculation; a value and a result of the same phrases are
     * never both in the list, because the list keeps one number per phrase group (value_list::add_results)
     *
     * @param array $names the phrase names of one operand
     * @param array $ctx the phrase names of the context of the result
     * @param result $res the result that is calculated
     * @param value_list $val_lst the values and results of the page
     * @return array the values and results of the list
     */
    private function list_values(array $names, array $ctx, result $res, value_list $val_lst): array
    {
        $vals = [];
        $phrase_sets = [];
        $wanted = [...$names, ...$ctx];
        $excluded = array_flip(words::LIST_FUNCTION_EXCLUDED);
        foreach ($val_lst->lst() as $val) {
            if (!$this->is_same_formula($val, $res)) {
                $phr_names = $this->phrase_names($val);
                $is_excluded = array_intersect_key(array_flip($phr_names), $excluded) != [];
                if (!$is_excluded and $this->knd->has_all($phr_names, $wanted)) {
                    $vals[] = $val;
                    $phrase_sets[] = $phr_names;
                }
            }
        }
        return phrase_kinds::with_fewest_phrases($vals, $phrase_sets);
    }

    /**
     * @param value|result $val a number of the page
     * @param result $res the result that is calculated
     * @return bool true if the number is a result of the formula of the result
     */
    private function is_same_formula(value|result $val, result $res): bool
    {
        return ($val instanceof result and $val->frm?->id() == $res->frm?->id());
    }

    /**
     * @return string the pattern of one operand: a phrase name between the term delimiters,
     *                joined to the next name by the separator if one value needs several phrases
     */
    private function operand_pattern(): string
    {
        $name = preg_quote(chars::TERM_DELIMITER, '/') . '[^' . preg_quote(chars::TERM_DELIMITER, '/') . ']+'
            . preg_quote(chars::TERM_DELIMITER, '/');
        return '/' . $name . '(?:\s*' . preg_quote(chars::SEPARATOR, '/') . '\s*' . $name . ')*/';
    }

    /**
     * the context phrases of each operand of a result that has no number on the page, e.g. world,
     * GDP, trillion and EUR for the world GDP of the potential loss of a problem, so that the page
     * can load the missing values
     *
     * @param result $res the stored result with its formula and the phrases of the values used
     * @param value_list $val_lst the values and results of the page
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @return phrase_list the phrases of the missing operands; empty if the formula or the context is missing
     */
    function missing_operand_phrases(result $res, value_list $val_lst, formula_list $frm_lst): phrase_list
    {
        $result = new phrase_list();
        foreach ($this->missing_operands($res, $val_lst, $frm_lst) as $opr_lst) {
            foreach ($opr_lst->lst() as $phr) {
                $result->add_phrase($phr);
            }
        }
        return $result;
    }

    /**
     * the context phrases of each operand of a result that has no number on the page, one list per
     * operand, so that a page can see which phrases an operand names together, e.g. "potential gain"
     * and the quality word "calculated", or only the unit "EUR per tonne"
     *
     * @param result $res the stored result with its formula and the phrases of the values used
     * @param value_list $val_lst the values and results of the page
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @return phrase_list[] per missing operand its phrases; empty if the formula or the context is missing
     */
    function missing_operands(result $res, value_list $val_lst, formula_list $frm_lst): array
    {
        $result = [];
        $exp = $this->page_expression($res, $frm_lst);
        if ($exp !== null) {
            $ctx_lst = $res->src_grp->phr_lst();
            $ctx = $ctx_lst->names();
            preg_match_all($this->operand_pattern(), $exp, $found, PREG_OFFSET_CAPTURE);
            foreach ($found[0] as [$operand, $start]) {
                $names = array_map('trim', explode(chars::SEPARATOR, str_replace(chars::TERM_DELIMITER, '', $operand)));
                $vals = $this->values_of($names, $ctx, $res, $val_lst, $this->is_list_argument($exp, $start));
                if ($vals == [] and !$this->pri->is_first($names, $ctx)) {
                    $opr_lst = new phrase_list();
                    foreach ($ctx_lst->lst() as $phr) {
                        if (in_array($phr->name(), $names)) {
                            $opr_lst->add_phrase($phr);
                        }
                    }
                    if (!$opr_lst->is_empty()) {
                        $result[] = $opr_lst;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * the values and results that the calculation of a result uses, found the same way as the
     * calculation finds them, e.g. for the assumptions of a page
     *
     * @param result $res the stored result with its formula and the phrases of the values used
     * @param value_list $val_lst the values and results of the page, the values first
     * @param formula_list $frm_lst the formulas of the page with their user text
     * @return array the values and results used, each once; empty if the formula or the context is missing
     */
    function operands(result $res, value_list $val_lst, formula_list $frm_lst): array
    {
        $result = [];
        $exp = $this->page_expression($res, $frm_lst);
        if ($exp !== null) {
            $ctx = $res->src_grp->phr_lst()->names();
            preg_match_all($this->operand_pattern(), $exp, $found, PREG_OFFSET_CAPTURE);
            foreach ($found[0] as [$operand, $start]) {
                $names = array_map('trim', explode(chars::SEPARATOR, str_replace(chars::TERM_DELIMITER, '', $operand)));
                foreach ($this->values_of($names, $ctx, $res, $val_lst, $this->is_list_argument($exp, $start)) as $val) {
                    $result[$val->id()] = $val;
                }
            }
        }
        return $result;
    }

    /**
     * the first value or result of the page that names all given phrases and only phrases of
     * the context; the result that is calculated is never its own operand
     *
     * @param array $names the phrase names of one operand
     * @param array $ctx the phrase names of the context of the result
     * @param result $res the result that is calculated
     * @param value_list $val_lst the values and results of the page
     * @return value|result|null the matching value or result with the fewest phrases that neither the operand nor the
     *                           result names, because the context can hold the phrases of several operands (e.g. the
     *                           target share of a child and the one of the whole portfolio) and a number can name the
     *                           operand but be about something else (e.g. the gross avoided emission over the
     *                           lifetime); on a tie the first, so the values before the results like in the import
     *                           validation (data_object::number_by_names)
     */
    private function value_of(array $names, array $ctx, result $res, value_list $val_lst): value|result|null
    {
        $result = null;
        $fewest_foreign = PHP_INT_MAX;
        $names_set = array_flip($names);
        $ctx_set = array_flip($ctx);
        $res_set = array_flip($this->phrase_names($res));
        foreach ($this->candidates($names, $val_lst) as $val) {
            if (!$this->is_same_result($val, $res)) {
                $phr_set = array_flip($this->phrase_names($val));
                $matches = (array_diff_key($names_set, $phr_set) == [] and array_diff_key($phr_set, $ctx_set) == []);
                if ($matches) {
                    $foreign = count(array_diff_key($phr_set, $names_set, $res_set));
                    if ($foreign < $fewest_foreign) {
                        $result = $val;
                        $fewest_foreign = $foreign;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * a number is an operand only if it names every phrase of the operand, so the numbers of the phrase with the fewest
     * numbers hold every operand, in the order of the list, because value_of takes the first on a tie
     *
     * @param array $names the phrase names of one operand
     * @param value_list $val_lst the values and results of the page
     * @return array the values and results of the list that name the phrase of the operand with the fewest numbers
     */
    private function candidates(array $names, value_list $val_lst): array
    {
        $index = $this->name_index($val_lst);
        $result = null;
        foreach ($names as $name) {
            $bucket = $index[$name] ?? [];
            if ($result === null or count($bucket) < count($result)) {
                $result = $bucket;
            }
        }
        return $result ?? [];
    }

    /**
     * @param value_list $val_lst the values and results of the page
     * @return array per phrase name the values and results of the list that name it, in the order of the list; built
     *               again if the list has changed since (ListOf::changes)
     */
    private function name_index(value_list $val_lst): array
    {
        $cached = $this->index_by_lst[$val_lst] ?? null;
        if ($cached === null or $cached[0] != $val_lst->changes()) {
            $index = [];
            foreach ($val_lst->lst() as $val) {
                foreach (array_unique($this->phrase_names($val)) as $name) {
                    $index[$name][] = $val;
                }
            }
            $cached = [$val_lst->changes(), $index];
            $this->index_by_lst[$val_lst] = $cached;
        }
        return $cached[1];
    }

    /**
     * @param value|result $val a number of the page
     * @param result $res the result that is calculated
     * @return bool true if the number is the result itself: the same object, or the same database id e.g. the stored
     *              result in another list; a result without a database id, e.g. the copy of a result for an instance
     *              without results (ui_list::add_instance_results), is only itself, so the copies are operands of
     *              each other
     */
    private function is_same_result(value|result $val, result $res): bool
    {
        return $val === $res or ($this->has_db_id($res) and $val->id() == $res->id());
    }

    /**
     * @param value|result $val a number of the page
     * @return bool true if the number has a database id, so not a copy of a result (ui_list::add_instance_results)
     */
    private function has_db_id(value|result $val): bool
    {
        return $val->id() != 0 and $val->id() !== '';
    }

    /**
     * @param value|result $val a number of the page
     * @return bool true for a result without a number and without a database id, which is a copy of a result for an
     *              instance without results that is not calculated yet (ui_list::calculate_copies); a stored result
     *              without a number keeps the number 0 as an operand, as before the copies
     */
    private function is_open_copy(value|result $val): bool
    {
        return $val instanceof result and $val->number() === null and !$this->has_db_id($val);
    }

    /**
     * @param value|result $val the value or result of the page
     * @return array the names of the phrases of the value, created once per value object
     */
    private function phrase_names(value|result $val): array
    {
        $key = spl_object_id($val);
        if (!$this->has_names_of($val)) {
            $this->names_by_val[$key] = [$val, $val->phr_lst()->names()];
        }
        return $this->names_by_val[$key][1];
    }

    /**
     * @param value|result $val the value or result of the page
     * @return bool true if the phrase names of this value object are already created
     */
    private function has_names_of(value|result $val): bool
    {
        $result = false;
        $key = spl_object_id($val);
        if (array_key_exists($key, $this->names_by_val)) {
            // the same object and not a new one that got the id of a freed object
            if ($this->names_by_val[$key][0] === $val) {
                $result = true;
            }
        }
        return $result;
    }

}
