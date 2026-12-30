<?php

/*

    model/formula/formula.php - the main formula object for calculation
    -----------------------

    $frm is the suggested var name

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this formula object
    - construct and map: including the mapping of the db row to this formula object
    - api:               create an api array for the frontend and set the vars based on a frontend api message
    - set and get:       to capsule the vars from unexpected changes
    - preloaded:         select e.g. types from cache
    - cast:              create an api object and set the vars from an api json
    - load:              database access object (DAO) functions
    - word:              manage the related word
    - info:              functions to make code easier to read
    - assign:            to define when a formula should be used
    - result:            manage the formula results
    - calc:              manage the formula calculation
    - im- and export:    create an export object and set the vars from an import object
    - expression:        handel to single parts of a formula
    - link:              add or remove a link to a word (this is user-specific, so use the user sandbox)
    - save:              to update the formula in the database and for the user sandbox
    - del:               manage to remove from the database
    - sql write:         sql statement creation to write to the database
    - sql write fields:  field list for writing to the database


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

namespace Zukunft\ZukunftCom\main\php\cfg\formula;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_FORMULA . 'formula_map.php';
include_once paths::MODEL_ELEMENT . 'element_group.php';
include_once paths::MODEL_FORMULA . 'figure.php';
include_once paths::MODEL_FORMULA . 'figure_list.php';
include_once paths::MODEL_FORMULA . 'formula_cache.php';
include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_LOG . 'change_log_list.php';
include_once paths::MODEL_PHRASE . 'phr_ids.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_PHRASE . 'term_list.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox_related.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_list.php';
// for sandbox_related::views_assigned, which cannot include it itself
include_once paths::MODEL_VIEW . 'term_view_list.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::MODEL_VIEW . 'view_list.php';
include_once paths::SERVICE_MATH . 'calc_internal.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_CALC . 'arithmetic.php';
include_once paths::SHARED_CALC . 'phrase_kinds.php';
include_once paths::SHARED_CONST . 'chars.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'foaf_direction.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\element\element_group;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_related;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\service\math\calc_internal;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\shared\calc\arithmetic;
use Zukunft\ZukunftCom\main\php\shared\calc\phrase_kinds;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\views as views_shared;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;

class formula extends formula_map
{

    /*
     * const for the latex
     */

    // the parts of an expression or of a latex that the user can change one by one: a term (a
    // quoted name in the expression or a "\text{}" token in the latex) or a number; the term is
    // matched first and the number is the only capture group, so a number within a term name
    // e.g. "CO2" is part of the term and never a number of its own
    const string EXP_TOKEN = '\\\\text\{[^{}]*}|' . chars::TERM_DELIMITER . '[^'
    . chars::TERM_DELIMITER . ']*' . chars::TERM_DELIMITER . '|([\d.]+)';


    /*
     * object vars
     */


    // in memory-only fields
    // list of phrase that links to this formula
    public ?string $ref_text_r = '';       // the part of the formula expression that is right of the equation sign (used as a work-in-progress field for calculation)

    // the phrases this formula is assigned to; populated lazily by load_phrases_related() and
    // only emitted via api_json_array() when the api_types::INCL_RELATED flag is set, so the
    // default formula view can show the assigned phrases in the "Formula title" subtitle
    public ?phrase_list $phrases_related = null;

    // the terms named by this formula: one per "\text{...}" token of the latex and one per
    // quoted name of the expression, because the latex may use the symbol of a term (e.g. "min"
    // for "minute"); populated lazily by load_latex_terms() and emitted via api_json_array()
    // under the INCL_RELATED flag so the "expression_latex_link" and the "expression_link"
    // component can turn each token into a link to the term
    public ?term_list $latex_terms = null;

    // the views that can show this formula: its own default view or, if none is set, the system
    // default formula view; populated lazily by load_views_related() and only emitted via
    // api_json_array() under the INCL_RELATED flag, so the edit menu of the default formula
    // view can offer at least one view
    public ?view_list $views_related = null;
    // the views assigned to this formula by the import, which the edit menu of the navbar offers
    // first; populated lazily by load_views_assigned() like the views of a word
    public ?view_list $views_assigned = null;


    /*
     * construct and map
     */

    /**
     * define the settings for this formula object
     * @param user $usr the user who requested to see this formula
     */
    function __construct(user $usr)
    {
        $this->reset();
        parent::__construct($usr);
    }

    /**
     * clear the view component object values
     * @param bool $keep_user set to true to keep the original user
     * @return void
     */
    function reset(bool $keep_user = false): void
    {
        parent::reset($keep_user);

        $this->ref_text_r = '';
    }


    /*
     * latex
     */

    /**
     * take over the expression and the latex that the user has entered in the formula form and
     * recalculate the part that the user has asked to refresh, so that the form can show the
     * effect of the change before it is saved
     *
     * the terms are always resolved again, because the validated expression and the validated
     * latex beside the fields must show the terms that the entered text selects now
     *
     * @param array $url_array the api request parameters with the form values, the '8'-prefixed
     *                         value before the change and the requested refresh (url_var::REFRESH)
     * @param user_message $msg to tell the user why a change could not be applied
     * @return void
     */
    function refresh_from_url(array $url_array, user_message $msg): void
    {
        $refresh = $url_array[url_var::REFRESH] ?? '';
        if ($refresh != '') {
            if (array_key_exists(url_var::USER_EXPRESSION, $url_array)) {
                // the setter converts the entered expression to the database format at once, which
                // is the validation of the expression: the user gets the reason on the message if
                // the text names no term or cannot be read (see generate_ref_text)
                $this->set_user_text($url_array[url_var::USER_EXPRESSION], $msg);
            }
            if (array_key_exists(url_var::LATEX, $url_array)) {
                $this->set_latex($url_array[url_var::LATEX]);
            }
            if ($refresh == url_var::REFRESH_EXPRESSION) {
                $latex_pre = $url_array[url_var::PRE . url_var::LATEX] ?? '';
                $this->update_usr_text($latex_pre, $this->get_latex(), $msg);
            } elseif ($refresh == url_var::REFRESH_LATEX) {
                $this->update_latex();
            } elseif ($refresh != url_var::REFRESH_TERMS) {
                // the refresh is set by the formula form, so any other value is an internal error
                log_err_msg('unknown formula refresh request "' . $refresh . '"', $msg);
            }
            $this->load_latex_terms($msg);
        }
    }

    /**
     * create the latex format of this formula from the resolved text (usr_text): each phrase is
     * shown as its symbol (the phrase linked via the "is symbol for" verb) or, if no symbol is
     * linked, as its name; a product becomes "\cdot", a repeated factor a superscript and a
     * division a "\frac"; the result is stored in the latex object field
     * @param term_list|null $trm_lst preloaded terms to avoid database access where possible
     * @return string the created latex format that is also stored in the latex object field
     */
    function update_latex(?term_list $trm_lst = null): string
    {
        $result = '';
        if ($this->usr_text != null and $this->usr_text != '') {
            $result = $this->latex_from_usr_text($this->usr_text, $this->symbol_map($trm_lst));
            $this->set_latex($result);
        }
        return $result;
    }

    /**
     * update the user expression (usr_text) based on the change that the user has done in the
     * latex field of the formula form
     *
     * the latex shows a term by its symbol (e.g. "min" for "minute") and drops the expression
     * structure (e.g. a division becomes a "\frac"), so the latex cannot be parsed back to an
     * expression; instead only the changed latex tokens are applied: the n-th "\text{}" token of
     * the latex names the n-th quoted name of the expression and the n-th number of the latex the
     * n-th number of the expression, which is the order that update_latex creates
     *
     * a latex change that adds or removes a term or a number cannot be assigned to an expression
     * token, so nothing is changed and the user is asked to change the expression itself; the same
     * applies if the latex does not name the same terms and numbers as the expression, e.g.
     * because it has been written by hand
     *
     * a changed term is taken over as it is written in the latex, because the name behind a new
     * symbol is unknown here; the validated expression beside the field shows the user at once
     * whether the new text selects a term
     *
     * @param string $latex_pre the latex as it has been when the form has been opened
     * @param string $latex the latex as changed by the user
     * @param user_message $msg to tell the user why a latex change has not been applied
     * @return string the updated user expression that is also stored in the usr_text object field
     */
    function update_usr_text(string $latex_pre, string $latex, user_message $msg): string
    {
        $result = $this->usr_text ?? '';
        $trm_pre = $this->latex_names($latex_pre);
        $trm_new = $this->latex_names($latex);
        $nbr_pre = $this->numbers($latex_pre);
        $nbr_new = $this->numbers($latex);
        if (count($trm_pre) != count($trm_new) or count($nbr_pre) != count($nbr_new)) {
            $msg->add_finding_with_vars(msg_id::FORMULA_LATEX_CHANGE_NOT_MAPPED, []);
        } elseif (count($trm_pre) != count($this->expression_names($result))
            or count($nbr_pre) != count($this->numbers($result))) {
            $msg->add_finding_with_vars(msg_id::FORMULA_LATEX_DIFFERS_FROM_EXPRESSION, []);
        } else {
            $result = $this->apply_latex_diff($result, $trm_pre, $trm_new, $nbr_pre, $nbr_new);
            $this->usr_text = $result;
        }
        return $result;
    }

    /**
     * @param string $latex the formula in the latex format
     * @return array the text of each "\text{}" token in the order of the latex
     */
    private function latex_names(string $latex): array
    {
        preg_match_all('/\\\\text\{([^{}]*)}/', $latex, $matches);
        return $matches[1];
    }

    /**
     * @param string $text a formula in the latex or in the expression format
     * @return array the numbers in the order of the text, ignoring the numbers within a term name
     */
    private function numbers(string $text): array
    {
        preg_match_all('/' . self::EXP_TOKEN . '/', $text, $matches);
        return array_values(array_filter($matches[1], fn(string $number) => $number != ''));
    }

    /**
     * @param string $usr_text the formula expression e.g. '"second (time)" = "minute" * 60'
     * @return array the quoted term names in the order of the expression, without the quotes
     */
    private function expression_names(string $usr_text): array
    {
        $delimiter = preg_quote(chars::TERM_DELIMITER, '/');
        preg_match_all('/' . $delimiter . '([^' . $delimiter . ']*)' . $delimiter . '/', $usr_text, $matches);
        return $matches[1];
    }

    /**
     * replace the changed terms and numbers of the latex in the expression by their position
     * @param string $usr_text the formula expression that should be updated
     * @param array $trm_pre the latex term names before the change
     * @param array $trm_new the latex term names after the change
     * @param array $nbr_pre the latex numbers before the change
     * @param array $nbr_new the latex numbers after the change
     * @return string the expression with the changed terms and numbers
     */
    private function apply_latex_diff(
        string $usr_text,
        array  $trm_pre,
        array  $trm_new,
        array  $nbr_pre,
        array  $nbr_new
    ): string
    {
        $trm_pos = 0;
        $nbr_pos = 0;
        return preg_replace_callback(
            '/' . self::EXP_TOKEN . '/',
            function (array $match) use (&$trm_pos, &$nbr_pos, $trm_pre, $trm_new, $nbr_pre, $nbr_new) {
                $token = $match[0];
                // only a number token fills the capture group of EXP_TOKEN
                if (($match[1] ?? '') == '') {
                    if ($trm_new[$trm_pos] != $trm_pre[$trm_pos]) {
                        $token = chars::TERM_DELIMITER . $trm_new[$trm_pos] . chars::TERM_DELIMITER;
                    }
                    $trm_pos++;
                } else {
                    if ($nbr_new[$nbr_pos] != $nbr_pre[$nbr_pos]) {
                        $token = $nbr_new[$nbr_pos];
                    }
                    $nbr_pos++;
                }
                return $token;
            },
            $usr_text
        );
    }

    /**
     * @param term_list|null $trm_lst preloaded terms to avoid database access where possible
     * @return array the map of each expression phrase name to its symbol (the phrase linked via
     *               the "is symbol for" verb) or, if no symbol is linked, to the phrase name
     */
    private function symbol_map(?term_list $trm_lst = null): array
    {
        $map = [];
        // a local buffer, because a phrase without a symbol falls back to its name below, so the
        // lookup problems are not user relevant; threading would reach up through update_latex
        $msg = new user_message(); // not reported, see above
        $phr_lst = $this->expression($msg, $trm_lst)->phrases($msg, $trm_lst);
        foreach ($phr_lst->lst() as $phr) {
            $map[$phr->name()] = $this->phrase_symbol($phr, $msg) ?? $phr->name();
        }
        return $map;
    }

    /**
     * @param phrase $phr the phrase whose symbol should be loaded
     * @return string|null the name of the phrase that "is symbol for" the given phrase, or null
     *                     if no symbol is linked
     */
    private function phrase_symbol(phrase $phr, user_message $msg): ?string
    {
        $result = null;
        $trp_lst = new triple_list($this->get_user());
        $trp_lst->load_by_phr($phr, $msg, null, foaf_direction::BOTH);
        foreach ($trp_lst->lst() as $trp) {
            if ($trp->get_verb_code_id() == verbs::SYMBOL and $trp->get_to()?->id() == $phr->id()) {
                $result = $trp->get_from()?->name();
            }
        }
        return $result;
    }

    /**
     * convert a resolved formula text to the latex format using the given phrase symbol map
     * @param string $usr_text the resolved text e.g. '"joule" = ( "kg" * "metre" * "metre" ) / ...'
     * @param array $symbol_map the map of each phrase name to the symbol (or name) used in latex
     * @return string the latex format e.g. '\text{J} = \frac{\text{kg} \cdot \text{m}^2}{\text{s}^2}'
     */
    private function latex_from_usr_text(string $usr_text, array $symbol_map): string
    {
        // replace each quoted phrase name with its symbol wrapped in \text{}
        $text = preg_replace_callback(
            '/"([^"]*)"/',
            fn($m) => '\text{' . ($symbol_map[$m[1]] ?? $m[1]) . '}',
            $usr_text
        );
        // convert the right side of the first "=" (a fraction or a product)
        $result = $text;
        $parts = explode(' = ', $text, 2);
        if (count($parts) == 2) {
            $result = $parts[0] . ' = ' . $this->latex_side($parts[1]);
        }
        return $result;
    }

    /**
     * convert one side of an expression to latex: a division becomes a fraction, otherwise the
     * products are converted
     * @param string $part the expression side e.g. '( \text{kg} * \text{m} ) / ( \text{s} * \text{s} )'
     * @return string the latex format e.g. '\frac{\text{kg} \cdot \text{m}}{\text{s}^2}'
     */
    private function latex_side(string $part): string
    {
        $factor = '(\([^()]*\)|\\\\text\{[^}]*\}|[\d.]+)';
        $division = '/^\s*' . $factor . '\s*\/\s*' . $factor . '\s*$/';
        $result = '';
        if (preg_match($division, trim($part), $m)) {
            $result = '\frac{' . $this->latex_factor($m[1]) . '}{' . $this->latex_factor($m[2]) . '}';
        } else {
            $result = $this->latex_factor($part);
        }
        return $result;
    }

    /**
     * strip the surrounding parentheses of one factor and convert its products
     * @param string $factor e.g. '( \text{kg} * \text{m} * \text{m} )'
     * @return string the latex format e.g. '\text{kg} \cdot \text{m}^2'
     */
    private function latex_factor(string $factor): string
    {
        $inner = preg_replace('/^\(\s*(.*?)\s*\)$/', '$1', trim($factor));
        return $this->latex_product($inner);
    }

    /**
     * convert the products of an expression part: a "*" becomes "\cdot" and a repeated factor a
     * superscript e.g. '\text{m} * \text{m}' becomes '\text{m}^2'; other operators are kept
     * @param string $product the expression part e.g. '\text{kg} * \text{m} * \text{m}'
     * @return string the latex format e.g. '\text{kg} \cdot \text{m}^2'
     */
    private function latex_product(string $product): string
    {
        if (!str_contains($product, '*')) {
            return $product;
        }
        $factors = array_map('trim', explode('*', $product));
        $out = [];
        $i = 0;
        while ($i < count($factors)) {
            $count = 1;
            while ($i + $count < count($factors) and $factors[$i + $count] === $factors[$i]) {
                $count++;
            }
            if ($count > 1) {
                $out[] = $factors[$i] . '^' . $count;
            } else {
                $out[] = $factors[$i];
            }
            $i += $count;
        }
        return implode(' \cdot ', $out);
    }


    /*
     * info
     */

    function ref_exp_is_valid(user_message $msg): bool
    {
        if ($this->ref_text == null) {
            $msg->add(msg_id::EXPRESSION_REF_IS_NULL, [
                msg_id::VAR_FORMULA => $this->dsp_id()
            ]);
        } elseif ($this->ref_text == '') {
            $msg->add(msg_id::EXPRESSION_REF_IS_EMPTY, [
                msg_id::VAR_FORMULA => $this->dsp_id()
            ]);
        } elseif (strlen($this->ref_text) < expression::MIN_REF_LENGTH) {
            $msg->add(msg_id::EXPRESSION_REF_IS_EMPTY, [
                msg_id::VAR_EXPRESSION => $this->ref_text,
                msg_id::VAR_FORMULA => $this->dsp_id()
            ]);
        }
        return $msg->is_ok();
    }

    function user_exp_is_valid(user_message $msg): bool
    {
        if ($this->usr_text == null) {
            $msg->add(msg_id::EXPRESSION_USER_IS_NULL, [
                msg_id::VAR_FORMULA => $this->dsp_id()
            ]);
        } elseif ($this->usr_text == '') {
            $msg->add(msg_id::EXPRESSION_USER_IS_EMPTY, [
                msg_id::VAR_FORMULA => $this->dsp_id()
            ]);
        } elseif (strlen($this->usr_text) < expression::MIN_LENGTH) {
            $msg->add(msg_id::EXPRESSION_USER_IS_TOO_SHORT, [
                msg_id::VAR_EXPRESSION => $this->ref_text,
                msg_id::VAR_FORMULA => $this->dsp_id()
            ]);
        }
        return $msg->is_ok();
    }

    function expression_may_match(user_message $msg): bool
    {
        if (substr_count($this->ref_text, chars::TERM_START)
            + substr_count($this->ref_text, chars::TERM_END)
            > substr_count($this->usr_text, chars::TERM_DELIMITER)) {
            $msg->add(msg_id::EXPRESSION_USER_IS_TOO_SHORT, [
                msg_id::VAR_EXPRESSION => $this->ref_text,
                msg_id::VAR_FORMULA => $this->dsp_id(),
                msg_id::VAR_NAME => $this->usr_text
            ]);
        }
        return $msg->is_ok();
    }


    /*
     * predefined
     */

    /**
     * return the result of a special formula
     * e.g. "this" or "next" where the value of this or the following time word is returned
     *
     * @param phrase_list $phr_lst the phrases that select the value to use
     * @param phrase|null $time_phr the time phrase as the base for "this", "next" and "prior"
     * @param user_message $msg to collect the warnings and errors that might be shown to the user or admin
     */
    function calc_predefined(phrase_list $phr_lst, ?phrase $time_phr, user_message $msg): value
    {
        log_debug("formula->special_result (" . $this->id() . ",t" . $phr_lst->dsp_id() . ",time" . $time_phr->name() . " and user " . $this->get_user()->name . ")");
        $val = null;

        if ($this->type_id > 0) {
            log_debug("type (" . $this->type_code_id() . ")");
            if ($this->type_code_id() == formula_type::THIS) {
                $val_phr_lst = clone $phr_lst;
                $val_phr_lst->add($time_phr); // the time word should be added at the end, because ...
                log_debug("this (" . $time_phr->name() . ")");
                $val = $val_phr_lst->value_scaled($msg);
            }
            if ($this->type_code_id() == formula_type::NEXT) {
                $val_phr_lst = clone $phr_lst;
                $next_wrd = $time_phr->next($msg);
                if ($next_wrd->id() > 0) {
                    $val_phr_lst->add($next_wrd); // the time word should be added at the end, because ...
                    log_debug("next (" . $next_wrd->name() . ")");
                    $val = $val_phr_lst->value_scaled($msg);
                }
            }
            if ($this->type_code_id() == formula_type::PREV) {
                $val_phr_lst = clone $phr_lst;
                $prior_wrd = $time_phr->prior($msg);
                if ($prior_wrd->id() > 0) {
                    $val_phr_lst->add($prior_wrd->phrase()); // the time word should be added at the end, because ...
                    log_debug("prior (" . $prior_wrd->name() . ")");
                    $val = $val_phr_lst->value_scaled($msg);
                }
            }
        }

        log_debug('result: ' . $val->number());
        return $val;
    }

    /**
     * return the time word id used for the special formula results
     * e.g. "this" or "next" where the value of this or the following time word is returned
     * TODO Prio 1 move to phrase list
     */
    function special_time_phr(phrase $time_phr, user_message $msg): phrase
    {
        log_debug($this->type_code_id() . ' for ' . $time_phr->dsp_id());
        $result = $time_phr;

        if ($this->type_id > 0) {
            if ($time_phr->id() <= 0) {
                log_err('No time defined for ' . $time_phr->dsp_id() . '.', 'formula->special_time_phr');
            } else {
                if ($this->type_code_id() == formula_type::THIS) {
                    $result = $time_phr;
                }
                if ($this->type_code_id() == formula_type::NEXT) {
                    $this_wrd = $time_phr->main_word($msg);
                    $next_wrd = $this_wrd->next($msg);
                    $result = $next_wrd->phrase();
                }
                if ($this->type_code_id() == formula_type::PREV) {
                    $this_wrd = $time_phr->main_word($msg);
                    $prior_wrd = $this_wrd->prior($msg);
                    $result = $prior_wrd->phrase();
                }
            }
        }

        log_debug('got ' . $result->dsp_id());
        return $result;
    }

    /**
     * get all phrases included by a special formula element for a list of phrases
     * e.g. if the list of phrases is "2016" and "2017" and the special formulas are "prior" and "next" the result should be "2015", "2016","2017" and "2018"
     * TODO Prio 1 move to phrase list
     */
    function special_phr_lst(phrase_list $phr_lst, user_message $msg): phrase_list
    {
        log_debug('for ' . $phr_lst->dsp_id());
        $result = clone $phr_lst;

        foreach ($phr_lst->lst() as $phr) {
            // temp solution utils the real reason is found why the phrase list elements are missing the user settings
            if (!isset($phr->usr)) {
                $phr->set_user($this->get_user());
            }
            // get all special phrases
            $time_phr = $this->special_time_phr($phr, $msg);
            if (isset($time_phr)) {
                $result->add($time_phr);
                log_debug('added time ' . $time_phr->dsp_id() . ' to ' . $result->dsp_id());
            }
        }

        log_debug($result->dsp_id());
        return $result;
    }


    /*
     * assign
     */

    /**
     * lists of all words directly assigned to a formula and where the formula should be used
     * TODO Prio 1 move to phrase list
     * TODO Prio 2 rename to
     * - linked_phrases:               for the phrases directly linked       to the formula based on the user settings
     * - linked_phrases_standard:      for the phrases directly linked       to the formula based on the standard settings for new user
     * - linked_phrases_all_user:      for the phrases directly linked       to the formula for any user
     * - linked_foaf_phrases:          for the linked phrases including foaf to the formula based on the user settings
     * - linked_foaf_phrases_standard: for the linked phrases including foaf to the formula based on the standard settings for new user
     * - linked_foaf_phrases_all_user: for the linked phrases including foaf to the formula for any user
     */
    function assign_phr_glst_direct($sbx, user_message $msg): ?phrase_list
    {
        $phr_lst = null;
        $lib = new library();

        if ($this->id() > 0 and $this->get_user() != null) {
            log_debug('for formula ' . $this->dsp_id() . ' and user "' . $this->get_user()->name . '"');
            $frm_lnk_lst = new formula_link_list($this->get_user());
            $frm_lnk_lst->load_by_frm_id($this->id(), $msg);
            $phr_ids = $frm_lnk_lst->phrase_ids($sbx);

            if (count($phr_ids->lst) > 0) {
                $phr_lst = new phrase_list($this->get_user());
                $phr_lst->load_names_by_ids($phr_ids, $msg);
                log_debug("number of words " . $lib->dsp_count($phr_lst->lst()));
            }
        } else {
            log_err("The user id must be set to list the formula links.", "formula->assign_phr_glst_direct");
        }

        return $phr_lst;
    }

    /**
     * the complete list of a phrases assigned to a formula
     * TODO Prio 1 move to phrase list
     * TODO Prio 2 rename to linked_foaf_phrases_standard
     */
    function assign_phr_lst_direct(user_message $msg): ?phrase_list
    {
        return $this->assign_phr_glst_direct(false, $msg);
    }

    /**
     * the user-specific list of a phrases assigned to a formula
     * TODO Prio 1 move to phrase list
     */
    function assign_phr_ulst_direct(user_message $msg): ?phrase_list
    {
        return $this->assign_phr_glst_direct(true, $msg);
    }

    /**
     * load the phrases this formula is assigned to into the in-memory phrases_related list so
     * that api_json_array() can emit them under the INCL_RELATED flag (like word::load_phrases_related)
     */
    function load_phrases_related(user_message $msg): void
    {
        $phr_lst = $this->assign_phr_lst_direct($msg);
        if ($phr_lst == null) {
            $phr_lst = new phrase_list($this->get_user());
        }
        $this->phrases_related = $phr_lst;
    }

    /**
     * load the terms shown in the latex format into the in-memory latex_terms list so that
     * api_json_array() can emit them under the INCL_RELATED flag; each "\text{...}" token of the
     * latex is resolved to a term by its name (the symbol word or the phrase name)
     */
    function load_latex_terms(user_message $msg): void
    {
        $trm_lst = new term_list($this->get_user());
        $latex = $this->get_latex();
        if ($latex != null and $latex != '') {
            if (preg_match_all('/\\\\text\{([^{}]*)}/', $latex, $matches)) {
                $this->add_terms_by_name($trm_lst, $matches[1], $msg);
            }
        }
        // the expression names a term in full, whereas the latex may use its symbol (e.g. "min"
        // for "minute"), so the names of both are needed to link every term of the formula form
        $exp = $this->usr_text;
        if ($exp != null and $exp != '') {
            $delimiter = preg_quote(chars::TERM_DELIMITER, '/');
            if (preg_match_all('/' . $delimiter . '([^' . $delimiter . ']*)' . $delimiter . '/', $exp, $matches)) {
                $this->add_terms_by_name($trm_lst, $matches[1], $msg);
            }
        }
        $this->latex_terms = $trm_lst;
    }

    /**
     * add the terms with the given names to the list, skipping a name that is no term
     *
     * @param term_list $trm_lst the list to fill
     * @param array $names the term names found in the latex or in the expression
     * @param user_message $msg to collect any problem while loading a term
     * @return void
     */
    private function add_terms_by_name(term_list $trm_lst, array $names, user_message $msg): void
    {
        foreach ($names as $name) {
            $trm = new term($this->get_user());
            if ($trm->load_by_name($name, $msg) != 0) {
                $trm_lst->add($trm);
            }
        }
    }

    /**
     * load the views related to this formula into the in-memory views_related list so that
     * api_json_array() can emit them under the INCL_RELATED flag; currently the formula's own
     * default view, loaded by id so that it carries the name the api and frontend name_link need
     * TODO Prio 2 add the default views of the assigned phrases once the related-phrase load is not
     *      limited to the direct assignments, mirroring word::load_views_related()
     * @param user_message $msg to collect any problem while loading the views
     * @return void
     */
    function load_views_related(user_message $msg): void
    {
        $msk_lst = new view_list($this->get_user());
        if ($this->get_view_id() > 0) {
            $msk = new view($this->get_user());
            $msk->load_by_id($this->get_view_id(), $msg);
            // a view that cannot be loaded must not enter the list, because a list holding an
            // unloaded entry is not empty and would suppress the system default view fallback
            if ($msk->id() > 0) {
                $msk_lst->add($msk);
            }
        }
        // a formula without an own default view is shown with the system default formula view,
        // so the edit menu of the formula page offers at least this view
        if ($msk_lst->is_empty()) {
            $msk = new view($this->get_user());
            $msk->load_by_code_id(views_shared::FORMULA, $msg);
            if ($msk->id() > 0) {
                $msk_lst->add($msk);
            }
        }
        $this->views_related = $msk_lst;
    }

    /**
     * load the views that the import has assigned to this formula into the in-memory views_assigned
     * list, so that the edit menu of the navbar can offer them first like for a word
     *
     * @param user_message $msg to collect any problem while loading the views
     * @return void
     */
    function load_views_assigned(user_message $msg): void
    {
        $this->views_assigned = new sandbox_related()->views_assigned($this->term(), $msg);
    }

    /**
     * load the formula and, in the same call, the related view-models the default formula view
     * expects: the assigned phrases for the "Formula title" subtitle and the latex terms for the
     * "expression_latex_link" component (like word::load_by_id_with_related)
     * @param int $id the formula id to load
     * @return int the id of the loaded formula, or 0 if not found
     */
    function load_by_id_with_related(int $id, user_message $msg): int
    {
        $loaded_id = parent::load_by_id($id, $msg);
        if ($loaded_id > 0) {
            $this->load_phrases_related($msg);
            $this->load_latex_terms($msg);
        }
        return $loaded_id;
    }

    /**
     * extend the formula api message with the data that the default formula view needs;
     * only added for a page request (INCL_RELATED) of a saved formula, because a fresh
     * formula with id 0 has no related data yet
     * @param api_type_list|array $typ_lst configuration for the api message
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created
     * @return array the filled api json array
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $vars = parent::api_json_array($typ_lst, $msg, $usr);
        if ($typ_lst->incl_related() and $this->id() != 0) {
            $vars = array_merge($vars, $this->api_related_array($typ_lst, $msg, $usr));
        }
        return $vars;
    }

    /**
     * the related data of the default formula view: the assigned phrases for the "Formula title"
     * subtitle, the latex terms for the "expression_latex_link" component and the views, the
     * changes and the user overwrites for the tabs of the "view tab box" component
     * @param api_type_list $typ_lst configuration for the api message
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created
     * @return array the related entries of the api json array
     */
    private function api_related_array(api_type_list $typ_lst, user_message $msg, ?user $usr): array
    {
        $vars = [];
        if ($this->phrases_related == null and !$typ_lst->test_mode()) {
            $this->load_phrases_related($msg);
        }
        // drop the assigned phrases the requester may not read (idor); dropped before the empty
        // check, else a list of only unreadable phrases is emitted as an empty json list
        $this->phrases_related?->filter_readable_by($usr);
        if ($this->phrases_related != null and !$this->phrases_related->is_empty()) {
            // INCL_PHRASES so each assigned phrase carries its name (and description for the
            // tooltip) needed by the subtitle links, sorted by impact in the frontend
            $vars[json_fields::PHRASES_RELATED] = $this->phrases_related->api_json_array(
                new api_type_list([api_types::INCL_PHRASES]), $msg, $usr);
        }
        $vars = array_merge($vars, $this->api_latex_terms_array($typ_lst, $msg, $usr));
        $vars = array_merge($vars, $this->api_changes_array($typ_lst, $msg, $usr));
        if ($this->views_related == null and !$typ_lst->test_mode()) {
            $this->load_views_related($msg);
        }
        $vars = array_merge($vars,
            new sandbox_related()->views_array($this->views_related, $msg, $usr));
        if ($this->views_assigned == null and !$typ_lst->test_mode()) {
            $this->load_views_assigned($msg);
        }
        $vars = array_merge($vars,
            new sandbox_related()->views_assigned_array($this->views_assigned, $msg, $usr));
        return array_merge($vars, $this->api_overwrites_array($typ_lst, $msg, $usr));
    }

    /**
     * the terms of the latex for the "expression_latex_link" component, which the formula page
     * and the result page show; public, because the result page sends only these of the related data
     * @param api_type_list $typ_lst configuration for the api message
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created
     * @return array the latex terms entry of the api json array or an empty array if no term is known
     */
    function api_latex_terms_array(api_type_list $typ_lst, user_message $msg, ?user $usr): array
    {
        $vars = [];
        if ($this->latex_terms == null and !$typ_lst->test_mode()) {
            $this->load_latex_terms($msg);
        }
        // drop the latex terms the requester may not read (idor)
        $this->latex_terms?->filter_readable_by($usr);
        if ($this->latex_terms != null and !$this->latex_terms->is_empty()) {
            // INCL_PHRASES so each latex term carries its name (and description for the
            // tooltip) needed by the "expression_latex_link" component to create the links
            $vars[json_fields::LATEX_TERMS] = $this->latex_terms->api_json_array(
                new api_type_list([api_types::INCL_PHRASES]), $msg, $usr);
        }
        return $vars;
    }

    /**
     * returns a list of all words that the formula is assigned to
     * e.g. if the formula is assigned to "company" and "ABB is a company" include ABB in the word list
     * TODO Prio 1 move to phrase list
     */
    function assign_phr_glst($sbx): phrase_list
    {
        $phr_lst = new phrase_list($this->get_user());
        $lib = new library();
        // a local buffer, because the two callers assign_phr_lst / assign_phr_ulst have no message
        // TODO Prio 2 thread the message from the callers of assign_phr_lst / assign_phr_ulst
        $msg = new user_message(); // not reported, see the TODO above

        if ($this->id() > 0 and $this->get_user() != null) {
            $direct_phr_lst = $this->assign_phr_glst_direct($sbx, $msg);
            if ($direct_phr_lst != null) {
                if (!$direct_phr_lst->is_empty()) {
                    log_debug($this->dsp_id() . ' direct assigned words and triples ' . $direct_phr_lst->dsp_id());

                    //$indirect_phr_lst = $direct_phr_lst->is();
                    $indirect_phr_lst = $direct_phr_lst->are($msg);
                    log_debug('indirect assigned words and triples ' . $indirect_phr_lst->dsp_id());

                    // merge direct and indirect assigns (maybe later using phrase_list->merge)
                    $phr_ids = array_merge($direct_phr_lst->id_lst(), $indirect_phr_lst->id_lst());
                    $phr_ids = array_unique($phr_ids);

                    $phr_lst->load_by_ids((new phr_ids($phr_ids)), $msg);
                    log_debug('number of words and triples ' . $lib->dsp_count($phr_lst->lst()));
                } else {
                    log_debug('no words are assigned to ' . $this->dsp_id());
                }
            }
        } else {
            log_err('The id and user id must be set to list the formula links.', 'formula->assign_phr_glst');
        }

        return $phr_lst;
    }

    /**
     * the complete list of a phrases assigned to a formula
     * TODO Prio 1 move to phrase list
     */
    function assign_phr_lst(): phrase_list
    {
        return $this->assign_phr_glst(false);
    }

    /**
     * the user-specific list of a phrases assigned to a formula
     * TODO Prio 1 move to phrase list
     */
    function assign_phr_ulst(): phrase_list
    {
        return $this->assign_phr_glst(true);
    }


    /*
     * result
     */

    /**
     * delete all results for this formula
     * @param user_message $msg to collect the problem reports and suggested solutions for the user
     * @return bool true if all results related to this formula could be deleted
     */
    function delete_results(user_message $msg): bool
    {
        log_debug('delete_results of ' . $this->dsp_id());
        $res_lst = new result_list($this->get_user());
        $res_lst->load_by_frm($this, $msg);
        $imp = new import();
        $res_lst->db_delete_no_log($msg, $imp, result::class);
        return $msg->is_ok();
    }

    /**
     * create a result object for this formula
     *
     * @param phrase_list $phr_lst list of the phrases that describes the result
     * @param user_message $msg to report a problem of the creation of the source group
     * @return result with the value from this formula
     */
    private function create_result(phrase_list $phr_lst, user_message $msg): result
    {
        $rst = new result($this->get_user());
        $rst->frm = $this;
        $rst->ref_text = $this->ref_text_r;
        $rst->num_text = $this->ref_text_r;
        // an empty list has no group, which get_grp_id reports, so the result keeps its empty source group
        $src_grp = $phr_lst->get_grp_id($msg);
        if ($src_grp != null) {
            $rst->src_grp = $src_grp;
            $rst->src_grp->set_phrase_list(clone $phr_lst);
        }
        $rst->grp()->set_phrase_list(clone $phr_lst);
        if ($rst->last_val_update < $this->last_update) {
            $rst->last_val_update = $this->last_update;
        }
        return $rst;
    }


    /*
     * calc
     */

    /**
     * load all data needed to calculate the formula numbers into a data object
     * so that the calculation itself (to_num_new) does not need to retrieve any data
     *
     * @param phrase_list $phr_lst list of phrase used to select the value for the calculation
     * @param user_message $msg to collect the problems and solution for the user to pick
     * @param phrase_list|null $pre_phr_lst list of preloaded / cached terms
     * @return data_object the cache with the terms needed for the calculation
     */
    function load_data_for_calc(
        phrase_list  $phr_lst,
        user_message $msg,
        ?phrase_list $pre_phr_lst = null
    ): data_object
    {
        $dto = new data_object($this->get_user());

        // build the reference expression that defines which terms are needed
        $pre_trm_lst = $pre_phr_lst?->term_list();
        $exp = new expression($this);
        $exp->set_ref_text($this->ref_text, $msg, $pre_trm_lst);
        $this->ref_text_r = chars::CHAR_CALC . $exp->r_part($msg);

        // reload missing terms from the database (the data retrieval part of to_num)
        $trm_lst = $this->load_exp_terms($msg, $pre_trm_lst, $exp);
        $dto->set_term_list($trm_lst);

        return $dto;
    }

    /**
     * get the numeric results of the formula via the split path (load_data_for_calc + to_num_new);
     * this is the data retrieval and calculation replacement for to_num
     *
     * @param phrase_list $phr_lst list of phrase used to select the value for the calculation
     * @param user_message $msg to report to the user why the formula cannot be calculated
     * @param phrase_list|null $pre_phr_lst list of preloaded / cached terms
     * @param phrase_list|null $limit the phrases that the number of an operand may also have (see calc)
     * @param formula_cache|null $frm_cac the terms and the candidates of an operand read once per value update job,
     *                                    null to read them for this calculation alone
     * @return result_list all results of the formula for the given phrase list
     */
    function calc_num(
        phrase_list    $phr_lst,
        user_message   $msg,
        ?phrase_list   $pre_phr_lst = null,
        ?phrase_list   $limit = null,
        ?formula_cache $frm_cac = null
    ): result_list
    {
        if ($frm_cac === null) {
            $dto = $this->load_data_for_calc($phr_lst, $msg, $pre_phr_lst);
        } else {
            $dto = $frm_cac->calc_data($this, $msg);
        }
        return $this->to_num_new($phr_lst, $msg, $dto, $limit, $frm_cac);
    }

    /**
     * fill the formula in the reference format with numbers based on the data preloaded by load_data_for_calc;
     * this is the calculation part of to_num that does not load the terms itself
     * TODO Prio 2 move the value retrieval (element_group::figures) into load_data_for_calc as well
     *
     * @param phrase_list $phr_lst list of phrase used to select the value for the calculation
     * @param user_message $msg to collect the problems and solution for the user to pick
     * @param data_object $dto the cache filled by load_data_for_calc with the terms for the calculation
     * @param phrase_list|null $limit the phrases that the number of an operand may also have (see calc)
     * @param formula_cache|null $frm_cac the candidates of an operand read once per value update job, null to read
     *                                    them for this calculation alone
     * @return result_list all results of the formula for the given phrase list
     */
    function to_num_new(
        phrase_list    $phr_lst,
        user_message   $msg,
        data_object    $dto,
        ?phrase_list   $limit = null,
        ?formula_cache $frm_cac = null
    ): result_list
    {
        log_debug('get numbers for ' . $this->dsp_id() . ' and ' . $phr_lst->dsp_id());
        $lib = new library();

        // use the terms preloaded by load_data_for_calc
        $trm_lst = $dto->term_list();

        // create the result list and a master result object to fill with the numbers
        $res_lst = new result_list($this->get_user());
        $res_init = $this->create_result($phr_lst, $msg);

        // never a wrong number: a list function that cannot take all values of its operand gives no result
        $list_symbols = $this->list_symbols($res_init->num_text);
        if ($list_symbols === null) {
            $msg->add(msg_id::FORMULA_LIST_ARGUMENT, [msg_id::VAR_EXPRESSION => $this->usr_text]);
            return $res_lst;
        }

        // load the formula element groups e.g. "sales differentiator sector" and "Total sales"
        $exp = $this->expression($msg, $trm_lst);
        $elm_grp_lst = $exp->element_grp_lst($msg, $trm_lst);
        log_debug('in ' . $exp->ref_text_ui($msg) . ' ' . $lib->dsp_count($elm_grp_lst->lst()) . ' element groups found');

        // replace each element group symbol with the matching number(s)
        $all_elm_grp_filled = true;
        foreach ($elm_grp_lst->lst() as $elm_grp) {
            if (in_array($elm_grp->build_symbol(), $list_symbols)) {
                // a list by the limit, because its numbers are selected by all phrases of the context, e.g. the split
                // count of all children of a row by the row and split count, which the row of a result has not
                $filled = $this->fill_list_element_group($res_lst, $elm_grp, $limit ?? $phr_lst, $res_init, $msg);
            } else {
                $filled = $this->fill_element_group($res_lst, $elm_grp, $trm_lst, $phr_lst, $res_init, $msg, $limit, $frm_cac);
            }
            if (!$filled) {
                $all_elm_grp_filled = false;
            }
        }

        // switch off incomplete results and calculate the final numbers
        $this->switch_off_incomplete_results($res_lst, $phr_lst, $all_elm_grp_filled);
        $this->calc_results($res_lst, $phr_lst, $msg);

        return $res_lst;
    }

    /**
     * @param string $num_text the expression with the element symbols e.g. "=sum({w12})/count({w13})"
     * @return array|null the symbols that stand for a list; null if a list function has an argument that is no
     *                    plain operand or a symbol is also used outside, because then a list would be replaced into a calculation
     */
    function list_symbols(string $num_text): ?array
    {
        $symbol_pattern = '/\\' . chars::TERM_START . '[^' . chars::TERM_START . chars::TERM_END . ']+' . chars::TERM_END . '/';
        $is_plain = arithmetic::list_args_are_plain(preg_replace($symbol_pattern, 'x', $num_text));
        $result = null;
        if ($is_plain) {
            $names = implode('|', chars::FUNC_LIST);
            preg_match_all('/\b(?:' . $names . ')\s*\(([^()]*)\)/', $num_text, $calls);
            preg_match_all($symbol_pattern, implode(chars::FUNC_ARG_SEPARATOR, $calls[1]), $found);
            $result = $found[0];
            foreach ($result as $symbol) {
                $in_list = count(array_keys($result, $symbol));
                if (substr_count($num_text, $symbol) != $in_list) {
                    $result = null;
                }
            }
        }
        return $result;
    }

    /**
     * replace the symbol of a list function by all numbers of the list e.g. "sum({w12})" by "sum(1;2;3)":
     * the values and the results that name the operand and all phrases of the calculation context (see list_numbers)
     * @param result_list $res_lst the list of results that is updated in place with the numbers
     * @param element_group $elm_grp the element group of the operand
     * @param phrase_list $ctx_lst the calculation context used to select the values e.g. "ABB"
     * @param result $res_init the master result added as a placeholder when the result list is still empty
     * @param user_message $msg to report a list that is too long, because a cut list would be a wrong number
     * @return bool false if the operand is no phrase or the list has no number or is too long
     */
    function fill_list_element_group(
        result_list   $res_lst,
        element_group $elm_grp,
        phrase_list   $ctx_lst,
        result        $res_init,
        user_message  $msg
    ): bool
    {
        $phr_lst = clone $ctx_lst;
        $all_phrases = true;
        foreach ($elm_grp->lst() as $elm) {
            if (method_exists($elm->obj, 'phrase')) {
                $phr_lst->add($elm->obj->phrase());
            } else {
                $all_phrases = false;
            }
        }
        $val_lst = new value_list($this->get_user());
        $opr_res_lst = new result_list($this->get_user());
        $knd = new phrase_kinds();
        if ($all_phrases) {
            // a phrase with is a children e.g. stock is left out of the load, because the walk rows name LISP
            $kind_links = $this->list_kind_links($phr_lst, $msg);
            $knd = new phrase_kinds($kind_links);
            $load_lst = $this->list_load_phrases($phr_lst, $kind_links);
            $val_lst->load_by_phr_lst($load_lst, $msg, false, sql_db::ROW_MAX);
            $opr_res_lst->load_by_phrase_list($load_lst, $msg, false, sql_db::ROW_MAX);
            // the exclusion needs the names of the phrases of each number
            $val_lst->load_phrases($msg);
            $opr_res_lst->load_phrases($msg);
        }
        $nums = [];
        $updates = [];
        $has_usr_num = false;
        $wanted = array_map('strval', $phr_lst->ids());
        foreach ($this->list_numbers($val_lst, $opr_res_lst, $knd, $wanted) as $num) {
            $nums[] = $num->number();
            $updates[] = $num->last_update();
            // e.g. the split count of a child of the user in the sum of all children (fill_results_with_one_figure)
            if ($num->has_usr_cfg()) {
                $has_usr_num = true;
            }
        }
        $is_cut = (count($val_lst->lst()) >= sql_db::ROW_MAX or count($opr_res_lst->lst()) >= sql_db::ROW_MAX);
        if ($is_cut) {
            $msg->add(msg_id::FORMULA_LIST_TOO_LONG, [
                msg_id::VAR_NAME => $phr_lst->dsp_name(),
                msg_id::VAR_EXPRESSION => $this->usr_text
            ]);
        }
        $filled = ($nums != [] and !$is_cut);
        if ($filled) {
            if (count($res_lst->lst()) == 0) {
                $res_lst->add_obj($res_init);
            }
            foreach ($res_lst->lst() as $res) {
                if ($has_usr_num) {
                    $res->is_std = false;
                }
                // with all digits that a float keeps, because the text of a float has only 14 (calc_internal::number_text)
                $nums_txt = array_map(fn($num) => calc_internal::number_text($num ?? ''), $nums);
                $res->num_text = str_replace($elm_grp->symbol, implode(chars::FUNC_ARG_SEPARATOR, $nums_txt), $res->num_text);
                foreach ($updates as $update) {
                    if ($res->last_val_update < $update) {
                        $res->last_val_update = $update;
                    }
                }
            }
        }
        return $filled;
    }

    /**
     * the numbers of a list function: the values, then each result whose phrases no value has, because the value wins
     * like for one operand (element_group::add_figure), the same rule as the page (formula_calc::list_values) and the
     * import (data_object::list_numbers); a number has each wanted phrase or a kind of it e.g. the walk row of LISP
     * for the stocks; never a result of this formula, because its stored number is the result before this
     * calculation, and never a second number of the same fact (words::LIST_FUNCTION_EXCLUDED) or a number that
     * includes all phrases of another number of the list (phrase_kinds::with_fewest_phrases)
     * public only so that the unit tests can check it without a database
     *
     * @param value_list $val_lst the values loaded for the operand and the context
     * @param result_list $res_lst the results loaded for the operand and the context
     * @param phrase_kinds $knd the is a links by phrase id of the wanted phrases and their kinds
     * @param array $wanted the ids of the operand and the context phrases as text, of which each number has each or a kind of it
     * @return array the values and results whose numbers the list function takes
     */
    function list_numbers(value_list $val_lst, result_list $res_lst, phrase_kinds $knd, array $wanted): array
    {
        $nums = [];
        $grp_ids = [];
        $phrase_sets = [];
        foreach ([...$val_lst->lst(), ...$res_lst->lst()] as $num) {
            $ids = array_map('strval', $num->ids());
            if ($knd->has_all($ids, $wanted) and $this->is_list_number($num, $grp_ids)) {
                $nums[] = $num;
                $grp_ids[] = $num->grp()->id();
                $phrase_sets[] = $ids;
            }
        }
        return phrase_kinds::with_fewest_phrases($nums, $phrase_sets);
    }

    /**
     * @param value|result $num a value or a result with the operand and the context phrases
     * @param array $grp_ids the phrase groups of the numbers already in the list
     * @return bool true if the list function takes the number (see list_numbers)
     */
    private function is_list_number(value|result $num, array $grp_ids): bool
    {
        $is_excluded = array_intersect($num->phr_lst()->names(), words::LIST_FUNCTION_EXCLUDED) != [];
        $is_own = ($num instanceof result and $num->formula_id() == $this->id());
        $is_known = in_array($num->grp()->id(), $grp_ids, true);
        return (!$is_excluded and !$is_own and !$is_known and is_numeric($num->number()));
    }

    /**
     * the is a links to the phrases of a list over all levels e.g. LISP to stock and a kind of LISP to LISP,
     * read with one query per level and each phrase once, so that a loop of links in the data ends
     *
     * @param phrase_list $phr_lst the operand and the context phrases of a list function
     * @param user_message $msg to report a problem of the triple load
     * @return array per phrase id as text the ids of the phrases that it is a kind of (phrase_kinds::with_link)
     */
    private function list_kind_links(phrase_list $phr_lst, user_message $msg): array
    {
        global $sys;
        $result = [];
        $seen = $phr_lst->ids();
        $open = clone $phr_lst;
        while (!$open->is_empty()) {
            $trp_lst = new triple_list($this->get_user());
            $trp_lst->load_by_phr_lst($open, $msg, $sys->verb(verbs::IS), foaf_direction::DOWN);
            $open = new phrase_list($this->get_user());
            foreach ($trp_lst->lst() as $trp) {
                // the from and the to side of a loaded triple are phrases with the phrase id of the database row
                $from = $trp->get_from();
                $to_id = $trp->get_to()?->id() ?? 0;
                if ($from != null and $from->id() != 0 and $to_id != 0) {
                    $result = phrase_kinds::with_link($result, (string)$from->id(), (string)$to_id);
                }
                if ($from != null and $from->id() != 0 and !in_array($from->id(), $seen)) {
                    $seen[] = $from->id();
                    $open->add($from);
                }
            }
        }
        return $result;
    }

    /**
     * @param phrase_list $phr_lst the operand and the context phrases of a list function
     * @param array $kind_links the is a links to the phrases of the list (see list_kind_links)
     * @return phrase_list the phrases that every number of the list has: without a phrase that has a kind e.g. stock
     */
    private function list_load_phrases(phrase_list $phr_lst, array $kind_links): phrase_list
    {
        $kind_ids = array_merge([], ...array_values($kind_links));
        $result = new phrase_list($this->get_user());
        foreach ($phr_lst->lst() as $phr) {
            if (!in_array((string)$phr->id(), $kind_ids, true)) {
                $result->add($phr);
            }
        }
        return $result;
    }

    /**
     * replace one element group's symbol with the matching figure number(s) in the result list
     * @param result_list $res_lst the list of results that is updated in place with the filled-in numbers
     * @param element_group $elm_grp the formula element group whose symbol should be replaced by its figure(s)
     * @param term_list $trm_lst the preloaded terms used to select the figures for the element group
     * @param phrase_list $phr_lst the calculation context used to select the values e.g. "ABB"
     * @param result $res_init the master result used as a placeholder when the result list is still empty
     * @param phrase_list|null $limit the phrases that the number of an operand may also have (see calc)
     * @param formula_cache|null $frm_cac the candidates of an operand read once per value update job, null to read
     *                                    them for this element group alone
     * @return bool false if no figure was found for the element group (so a needed value is missing)
     */
    function fill_element_group(
        result_list    $res_lst,
        element_group  $elm_grp,
        term_list      $trm_lst,
        phrase_list    $phr_lst,
        result         $res_init,
        user_message   $msg,
        ?phrase_list   $limit = null,
        ?formula_cache $frm_cac = null
    ): bool
    {
        $lib = new library();
        $all_filled = true;

        // get the figures for the element group (a figure is a user value or a calculated result)
        $elm_grp->phr_lst = clone $phr_lst;
        $elm_grp->limit_lst = $limit;
        $elm_grp->frm_cac = $frm_cac;
        $elm_grp->build_symbol();
        $fig_lst = $elm_grp->figures($msg, $trm_lst);
        log_debug('figures ' . $fig_lst->dsp_id() . ' (' . $lib->dsp_count($fig_lst->lst()) . ') for ' . $elm_grp->dsp_id());

        if ($fig_lst->lst() != null) {
            if (count($fig_lst->lst()) == 1) {
                $this->fill_results_with_one_figure($res_lst, $fig_lst, $res_init);
            } elseif (count($fig_lst->lst()) > 1) {
                $this->fill_results_with_figures($res_lst, $fig_lst, $res_init);
            } else {
                log_debug('no figures found for ' . $elm_grp->dsp_id() . ' and ' . $phr_lst->dsp_id());
                $all_filled = false;
            }
        }
        return $all_filled;
    }

    /**
     * fill the single figure into each result of the list
     * @param result_list $res_lst the list of results that is updated in place with the figure number
     * @param figure_list $fig_lst the figures of the element group; here it contains exactly one figure
     * @param result $res_init the master result added as a placeholder when the result list is still empty
     */
    function fill_results_with_one_figure(result_list $res_lst, figure_list $fig_lst, result $res_init): void
    {
        // if no figure is found, use the master result as a placeholder
        if ($res_lst->lst() != null) {
            if (count($res_lst->lst()) == 0) {
                $res_lst->add_obj($res_init);
            }
        } else {
            $res_lst->add_obj($res_init);
        }
        // fill each result created by any previous number filling
        foreach ($res_lst->lst() as $res) {
            // fill each result created by any previous number filling
            if (!$res->val_missing) {
                if ($fig_lst->fig_missing and $this->need_all_val) {
                    log_debug('figure missing');
                    $res->val_missing = True;
                } else {
                    $fig = $fig_lst->lst()[0];
                    // a user value or user result makes the result user-specific (result::save)
                    if (!$fig->is_std()) {
                        $res->is_std = false;
                    }
                    $num_txt = calc_internal::number_text($fig->number() ?? '');
                    $res->num_text = str_replace($fig->get_symbol(), $num_txt, $res->num_text);
                    if ($res->last_val_update < $fig->last_update()) {
                        $res->last_val_update = $fig->last_update();
                    }
                    log_debug('one figure "' . $fig->number() . '" for "' . $fig->get_symbol() . '" in "' . $res->num_text . '"');
                }
            }
        }
    }

    /**
     * replicate the results and fill each with one of the multiple figures
     * @param result_list $res_lst the list of results that is updated in place and grown by one result per extra figure
     * @param figure_list $fig_lst the figures of the element group; here it contains more than one figure
     * @param result $res_init the master result added as a placeholder when the result list is still empty
     */
    function fill_results_with_figures(result_list $res_lst, figure_list $fig_lst, result $res_init): void
    {
        // create the result object only if at least one figure is found
        if (count($res_lst->lst()) == 0) {
            $res_lst->add_obj($res_init);
        }
        foreach ($res_lst->lst() as $res) {
            $res_master = clone $res;
            $fig_nbr = 1;
            foreach ($fig_lst->lst() as $fig) {
                if (!$res->val_missing) {
                    if ($fig_lst->fig_missing and $this->need_all_val) {
                        log_debug('figure missing');
                        $res->val_missing = True;
                    } else {
                        if ($fig_nbr == 1) {
                            $this->fill_first_figure($res, $fig);
                        } else {
                            $this->fill_next_figure($res_lst, $res, $res_master, $fig);
                        }
                        log_debug('figure "' . $fig->number() . '" for "' . $fig->get_symbol() . '" in "' . $res->num_text . '"');
                        $fig_nbr++;
                    }
                }
            }
        }
    }

    /**
     * fill the first figure into the result
     * @param result $res the result that is updated in place with the figure number and that is not standard anymore
     *                    if the figure is a number of the user (result::save)
     * @param figure $fig the figure (user value or calculated result) whose number replaces the element symbol
     */
    function fill_first_figure(result $res, figure $fig): void
    {
        // the standard result of the other users stays as it is, as for one figure (fill_results_with_one_figure)
        if (!$fig->is_std()) {
            $res->is_std = false;
        }
        $num_txt = calc_internal::number_text($fig->number() ?? '');
        $res->num_text = str_replace($fig->get_symbol(), $num_txt, $res->num_text);
        if ($res->last_val_update < $fig->last_update()) {
            $res->last_val_update = $fig->last_update();
        }
        log_debug('one figure "' . $fig->number() . '" for "' . $fig->get_symbol() . '" in "' . $res->num_text . '"');
    }

    /**
     * clone the master result and fill it with a following figure
     * @param result_list $res_lst the list of results that the new result is added to
     * @param result $res the previous result whose last value update timestamp is kept in sync with the figure
     * @param result $res_master the template result that is cloned for the new figure and stays unchanged
     * @param figure $fig the figure (user value or calculated result) whose number replaces the element symbol
     */
    function fill_next_figure(result_list $res_lst, result $res, result $res_master, figure $fig): void
    {
        // for all following result reuse the first result and fill with the next number
        $res_new = clone $res_master;
        // only the result of this figure is one of the user, the standard result of the other users stays as it is
        if (!$fig->is_std()) {
            $res_new->is_std = false;
        }
        $num_txt = calc_internal::number_text($fig->number() ?? '');
        $res_new->num_text = str_replace($fig->get_symbol(), $num_txt, $res_new->num_text);
        if ($res->last_val_update < $fig->last_update()) {
            $res->last_val_update = $fig->last_update();
        }
        log_debug('one figure "' . $fig->number() . '" for "' . $fig->get_symbol() . '" in "' . $res->num_text . '"');
        $res_lst->add_obj($res_new);
    }

    /**
     * switch off the results where a needed value is missing
     * @param result_list $res_lst the list of results that is marked as value-missing in place when incomplete
     * @param phrase_list $phr_lst the calculation context, used only for the log messages
     * @param bool $all_filled true if every element group got a figure; if false and all values are needed the results are switched off
     */
    function switch_off_incomplete_results(result_list $res_lst, phrase_list $phr_lst, bool $all_filled): void
    {
        if ($this->need_all_val) {
            log_debug('for ' . $phr_lst->dsp_id() . ' all value are needed');
            if ($all_filled) {
                log_debug('for ' . $phr_lst->dsp_id() . ' all value are filled');
            } else {
                log_debug('some needed values missing for ' . $phr_lst->dsp_id());
                foreach ($res_lst->lst() as $res) {
                    log_debug('some needed values missing for ' . $res->dsp_id() . ' so switch off');
                    $res->val_missing = True;
                }
            }
        }
    }

    /**
     * calculate the final numeric result for each result in the list
     * @param result_list $res_lst the list of results that is calculated and updated in place
     * @param phrase_list $phr_lst the calculation context passed on to each single result calculation
     * @param user_message $msg to report an expression that cannot be calculated e.g. a missing math function
     */
    function calc_results(result_list $res_lst, phrase_list $phr_lst, user_message $msg): void
    {
        if ($res_lst->lst() != null) {
            foreach ($res_lst->lst() as $res) {
                $this->calc_result($res, $phr_lst, $msg);
            }
        }
    }

    /**
     * calculate the numeric result of a single result if it needs an update
     * @param result $res the result that is parsed and updated in place with the calculated number
     * @param phrase_list $phr_lst the calculation context, used only for the log messages
     * @param user_message $msg to report an expression that cannot be calculated e.g. a missing math function
     */
    function calc_result(result $res, phrase_list $phr_lst, user_message $msg): void
    {
        // at least the formula update should be used
        if ($res->last_val_update < $this->last_update) {
            $res->last_val_update = $this->last_update;
        }
        if ($res->num_text == '') {
            log_err_msg('num text is empty nothing needs to be done, but actually this should never happen', $msg);
        } else {
            if ($res->last_val_update > $res->last_update()) {
                if ($this->result_can_calc($res)) {
                    log_debug('calculate ' . $res->num_text . ' for ' . $phr_lst->dsp_id());
                    $calc = new calc_internal();
                    $res->set_number($calc->parse($res->num_text, $msg));
                    $res->is_updated = true;
                    log_debug('the calculated ' . $this->dsp_id() . ' is ' . $res->number() . ' for ' . $res->grp()->phrase_list()->dsp_id());
                }
            }
        }
    }

    /**
     * @param result $res the result whose figures are checked for completeness
     * @return bool true if the result can be calculated (all needed numbers are available)
     */
    function result_can_calc(result $res): bool
    {
        $lib = new library();
        $can_calc = false;
        if ($this->need_all_val) {
            log_debug('calculate ' . $this->dsp_id() . ' only if all numbers are given');
            if ($res->val_missing) {
                log_debug('got some numbers for ' . $this->dsp_id() . ' and ' . $lib->dsp_array($res->phr_ids()));
            } else {
                if ($res->is_std) {
                    log_debug('got all numbers for ' . $this->dsp_id() . ' and ' . $res->name_linked() . ': ' . $res->num_text);
                } else {
                    log_debug('got all numbers for ' . $this->dsp_id() . ' and ' . $res->name_linked() . ': ' . $res->num_text . ' (user-specific)');
                }
                $can_calc = true;
            }
        } else {
            log_debug('always calculate ' . $this->dsp_id());
            $can_calc = true;
        }
        return $can_calc;
    }

    /**
     * load all missing terms from the database
     * and select the terms that are needed to select the values for the calculation
     * based on the given phrase list
     *
     * @param phrase_list $phr_lst with the calculation context
     * @param user_message $msg to collect the problems and solution for the user to pick
     * @param term_list|null $trm_lst list of terms that are already loaded
     * @return term_list list of all terms that are needed to calculate the formula
     */
    function load_all_terms(
        phrase_list  $phr_lst,
        user_message $msg,
        ?term_list   $trm_lst
    ): term_list
    {
        $trm_lst = new term_list($this->get_user());
        return $trm_lst;
    }

    /**
     * load all values for the formula calculation
     * based on the context on the given phrase list
     *
     * @param phrase_list $phr_lst with the calculation context
     * @param user_message $msg to collect the problems and solution for the user to pick
     * @param term_list|null $trm_lst list of terms that are already loaded
     * @return value_list list of all values that are needed to calculate the formula
     */
    function load_values(
        phrase_list  $phr_lst,
        user_message $msg,
        ?term_list   $trm_lst
    ): value_list
    {
        $val_lst = new value_list($this->get_user());
        return $val_lst;
    }

    // create the calculation request for one formula and one usr
    /*
    function calc_requests($phr_lst) {
    $result = array();

    $calc_request = New job;
    $calc_request->frm     = $this;
    $calc_request->usr     = $this->get_user();
    $calc_request->phr_lst = $phr_lst;
    $result[] = $calc_request;
    zu_debug('request "'.$frm->name().'" for "'.$phr_lst->name().'"');

    return $result;
    }
    */


    /**
     * calculate the result for one formula for one user
     * and save the result in the database
     * @param phrase_list $phr_lst is the context for the value retrieval, and it also contains any time words
     * the time words are only separated right before saving to the database
     * always returns an array of results
     * TODO Prio 2 check if calculation is really needed
     *      if one of the result words is a scaling word, remove all value scaling words
     *      always create a default result (for the user 0)
     * @param phrase_list|null $limit the phrases that the number of an operand may also have e.g. the stored source
     *                                group of a recalculated result (element_group::best_figure), null for the exact numbers only
     */
    function calc(phrase_list $phr_lst, user_message $msg, ?phrase_list $limit = null): ?array
    {
        $result = null;

        // check the parameters
        if (!isset($phr_lst)) {
            log_warning('The calculation context for ' . $this->dsp_id() . ' is empty.', 'formula->calc');
        } else {
            log_debug('->calc ' . $this->dsp_id() . ' for ' . $phr_lst->dsp_id());

            // data retrieval: reload the formula and calculate the numeric results
            $this->reload_if_incomplete($msg);
            $res_add_phr_lst = null;
            $has_result_phrases = false;
            $res_lst = $this->build_result_list($phr_lst, $msg, $res_add_phr_lst, $has_result_phrases, $limit);

            // data save: apply the result word rules and store the updated results
            $this->save_calc_results($res_lst, $msg, $res_add_phr_lst, $has_result_phrases);

            $result = $res_lst->lst();
        }

        log_debug('done');
        return $result;
    }

    /**
     * data retrieval: reload the formula from the database if its name or name word is not set
     */
    function reload_if_incomplete(user_message $msg): void
    {
        if ($this->name() == '' or $this->name == null) {
            if ($this->id() > 0) {
                $this->load_by_id($this->id(), $msg);
                log_info('formula ' . $this->dsp_id() . ' reloaded.', 'formula->calc');
            } else {
                log_warning('formula ' . $this->dsp_id() . ' cannot be reloaded');
            }
        }
    }

    /**
     * data retrieval and calculation: build the expression and get the numeric results via to_num
     * @param phrase_list $phr_lst the calculation context used to select the values
     * @param phrase_list|null $res_add_phr_lst set to the phrases left of the equation sign added to the result
     * @param bool $has_result_phrases set to true if the formula defines phrases to add to the result
     * @param phrase_list|null $limit the phrases that the number of an operand may also have (see calc)
     * @param formula_cache|null $frm_cac the terms and the candidates of an operand read once per value update job,
     *                                    null to read them for this calculation alone
     * @return result_list the numeric results to be saved
     */
    function build_result_list(
        phrase_list    $phr_lst,
        user_message   $msg,
        ?phrase_list   &$res_add_phr_lst,
        bool           &$has_result_phrases,
        ?phrase_list   $limit = null,
        ?formula_cache $frm_cac = null
    ): result_list
    {
        $lib = new library();

        // build the formula expression for calculating the result
        $exp = new expression($this);
        $exp->set_ref_text($this->ref_text, $msg);

        // the phrase left of the equation sign is added to the result e.g. percent for the increase formula
        $has_result_phrases = false;
        $res_lst = new result_list($this->get_user());
        if ($exp->is_valid($msg)) {
            if ($frm_cac === null) {
                $res_add_phr_lst = $exp->load_result_phrases($msg);
            } else {
                $res_add_phr_lst = $frm_cac->result_phrases($this, $msg);
            }
            if (isset($res_add_phr_lst)) {
                log_debug('use words ' . $res_add_phr_lst->dsp_id() . ' for the result');
                $has_result_phrases = true;
            }
            // use only the part right of the equation sign for the result calculation
            $this->ref_text_r = chars::CHAR_CALC . $exp->r_part($msg);
            log_debug('->calc got result words of ' . $this->ref_text_r);

            // get the list of the numeric results saved in the database
            $res_lst = $this->calc_num($phr_lst, $msg, null, $limit, $frm_cac);
            if (isset($res_add_phr_lst)) {
                log_debug($lib->dsp_count($res_lst->lst()) . ' formula results to save');
            }
        }
        return $res_lst;
    }

    /**
     * data save: store each updated and complete result of the list
     * @param result_list $res_lst the calculated results to store
     * @param phrase_list|null $res_add_phr_lst the phrases to add to each result before saving
     * @param bool $has_result_phrases passed on to result::save_if_updated
     */
    function save_calc_results(result_list $res_lst, user_message $msg, ?phrase_list $res_add_phr_lst, bool $has_result_phrases): void
    {
        if ($res_lst->lst() != null) {
            foreach ($res_lst->lst() as $res) {
                if ($res->val_missing) {
                    // check if res needs to be removed from the database
                    log_debug('some values missing for ' . $res->dsp_id());
                } else {
                    if ($res->is_updated) {
                        $this->save_calc_result($res, $res_add_phr_lst, $has_result_phrases, $msg);
                    }
                }
            }
        }
    }

    /**
     * data save: add the result words to one result and store it
     * @param result $res the calculated result that is updated and saved
     * @param phrase_list|null $res_add_phr_lst the phrases to add to the result before saving
     * @param bool $has_result_phrases passed on to result::save_if_updated
     */
    function save_calc_result(result $res, ?phrase_list $res_add_phr_lst, bool $has_result_phrases, user_message $msg): void
    {
        log_debug('formula result ' . $res->dsp_id() . ' is updated');

        // apply the result word rules and add the result phrases (calculation, no data access)
        if (isset($res_add_phr_lst)) {
            $this->apply_result_phrases($res, $res_add_phr_lst, $msg);
        }

        // add the formula name word to the result phrases (data retrieval via reload_wrd)
        $this->add_formula_name_phrase($res, $msg);

        $res->save_if_updated($msg, $has_result_phrases);
    }

    /**
     * calculation (unit testable): apply the result word rules to a result and add the result phrases;
     * e.g. for a percent result the measure and scaling words are removed and 'percent' is added
     * @param result $res the result whose phrase list is normalised and extended in place
     * @param phrase_list $res_add_phr_lst the phrases left of the equation sign that define the result
     */
    function apply_result_phrases(result $res, phrase_list $res_add_phr_lst, user_message $msg): void
    {
        log_debug('result words "' . $res_add_phr_lst->dsp_id() . '" defined for ' . $res->grp()->dsp_id());
        $res_add_wrd_lst = $res_add_phr_lst->wrd_lst_all($msg);

        // the measure words of the operands are removed before the result phrases are added, so that a unit that the
        // formula names on the left side e.g. "annual production" "TWh" stays the unit of the result: a division of
        // values with a measure word like metre or CHF gives a ratio (a simplification of the unit algebra), a
        // percent result is relative and a result phrase with a unit replaces the units of the operands
        $divides = str_contains($this->ref_text_r, chars::DIV);
        if ($divides or $res_add_wrd_lst->has_percent() or $res_add_phr_lst->has_measure($msg)) {
            $res->grp()->phrase_list()->ex_measure($msg);
            log_debug('measure words removed from ' . $res->grp()->phrase_list()->dsp_id());
        }
        // a percent result is not scaled e.g. not in millions even if the used values are
        if ($res_add_wrd_lst->has_percent()) {
            $res->grp()->phrase_list()->ex_scaling();
            log_debug('scaling words removed from ' . $res->grp()->phrase_list()->dsp_id());
        }
        // a scaling formula removes the obsolete scaling word from the source words
        if ($res_add_wrd_lst->has_scaling()) {
            $res->grp()->phrase_list()->ex_scaling();
            log_debug('scaling words removed from ' . $res->grp()->phrase_list()->dsp_id());
        }

        // add the result phrases to the result group e.g. percent for the increase formula
        foreach ($res_add_phr_lst->lst() as $frm_result_wrd) {
            $res->grp()->phrase_list()->add($frm_result_wrd);
        }
        log_debug('added words ' . $res_add_phr_lst->dsp_id() . ' to the result ' . $res->grp()->phrase_list()->dsp_id());
    }

    /**
     * the phrases that the operands of this formula read in the row before or in their own row, because the source
     * group of a result names a phrase of the context without saying in which row it is read e.g. the walk target
     * of LISP names LISP and the cumulative deviation, but reads the deviation of the row before
     *
     * @param bool $prior true for the operands that read the row before e.g. "cumulative deviation","prior", false for
     *                    the operands of the own row
     * @param user_message $msg to report a problem of the expression
     * @return array per operand the names of its words and triples, which a number of the operand has all; one entry
     *               per phrase for the operand of a list function, because its numbers may name e.g. LISP and not stock
     */
    function operand_names(bool $prior, user_message $msg): array
    {
        $trm_lst = $this->load_exp_terms($msg);
        $exp = $this->expression($msg, $trm_lst);
        $list_symbols = $this->list_symbols(chars::CHAR_CALC . $exp->r_part($msg)) ?? [];
        $result = [];
        foreach ($exp->element_grp_lst($msg, $trm_lst)->lst() as $elm_grp) {
            $names = $elm_grp->phrase_names();
            if ($elm_grp->reads_prior_row() == $prior and $names != []) {
                $is_list = in_array($elm_grp->build_symbol(), $list_symbols);
                $result = [...$result, ...($is_list ? array_chunk($names, 1) : [$names])];
            }
        }
        return $result;
    }

    /**
     * data retrieval: add the formula name word (reloaded if needed) to the result phrases
     * @param result $res the result whose phrase list gets the formula name word
     */
    function add_formula_name_phrase(result $res, user_message $msg): void
    {
        // add the formula name also to the result phrase e.g. increase
        if (is_null($this->name_phr)) {
            $this->reload_wrd($msg);
        }
        if (is_null($this->name_phr)) {
            log_warning('Cannot load word for formula ' . $this->dsp_id());
        } else {
            $res->grp()->phrase_list()->add($this->name_phr);
        }
    }

    /**
     * calculate the formula results based on a given figure list
     *
     * @param figure_list $fig_lst the value and results that should be used for the calculation
     * @return figure_list the received figure list with the additions formula results
     */
    function calc_with(figure_list $fig_lst): figure_list
    {
        return $fig_lst;
    }

    /**
     * refresh the formula expression
     *
     * @param user_message $msg to collect the problems and solution for the user to pick
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return expression the formula expression as an expression element
     */
    function expression_new(user_message $msg, ?term_list $trm_lst = null): expression
    {
        $exp = new expression($this);
        if ($this->ref_exp_is_valid($msg)
            and $this->user_exp_is_valid($msg)
            and $this->expression_may_match($msg)) {
            $exp->set_ref_and_user_text($this->ref_text, $this->usr_text);
        } else {
            $exp->set_ref_text($this->ref_text, $msg, $trm_lst);
            $exp->set_user_text($this->usr_text, $msg, $trm_lst);
        }
        return $exp;
    }

    /**
     * @return result_list a list of all formula results linked to this formula
     */
    function get_res_lst(user_message $msg): result_list
    {
        $res_lst = new result_list($this->get_user());
        $res_lst->load_by_frm($this, $msg);
        return $res_lst;
    }




    /*
     * expression
     * TODO Prio 2 probably to be replaced with expression functions
     */

    /**
     * @param string $formula the formula expression in the reference format
     * @param string $start_maker
     * @param string $end_maker
     * @return int a positive term object (e.g. word, triple, verb, or formula) id
     *             if the formula string in the database format contains a link
     */
    private function get_term_id(string $formula, string $start_maker, string $end_maker): int
    {
        $lib = new library();

        $result = 0;
        $pos_start = strpos($formula, $start_maker);
        if ($pos_start !== false) {
            $r_part = $lib->str_right_of($formula, $start_maker);
            $l_part = $lib->str_left_of($r_part, $end_maker);
            if (is_numeric($l_part)) {
                $result = $l_part;
                log_debug($result);
            }
        }

        return $result;
    }

    /**
     * get all terms used in this formula,
     * including the phrases that should be added to the result
     * @param term_list $cache with the terms already loaded
     * @return term_list list of all terms used in the formula expression
     */
    function term_list(term_list $cache, user_message $msg): term_list
    {
        $trm_lst = new term_list($this->get_user());
        $exp = $this->expression($msg, $cache);
        $elm_lst = $exp->element_list($msg, $cache);
        foreach ($elm_lst->lst() as $elm) {
            $trm_lst->add($elm->term());
        }
        $res_phr_lst = $exp->load_result_phrases($msg, $cache);
        return $trm_lst->merge($res_phr_lst->term_list());
    }

    /**
     * @param string $frm_text the formula expression in the reference format
     * @param string $start_maker
     * @param string $end_maker
     * @return array with one type of term ids from a given formula text
     */
    private function trm_ids(string $frm_text, string $start_maker, string $end_maker): array
    {
        $result = array();

        $lib = new library();

        // add term id to selection
        $new_trm_id = $this->get_term_id($frm_text, $start_maker, $end_maker);
        while ($new_trm_id > 0) {
            if (!in_array($new_trm_id, $result)) {
                $result[] = $new_trm_id;
            }
            $frm_text = $lib->str_right_of($frm_text, $start_maker . $new_trm_id . $end_maker);
            $new_trm_id = $this->get_term_id($frm_text, $start_maker, $end_maker);
        }

        log_debug($lib->dsp_array($result));
        return $result;
    }

    /**
     * @param string $frm_text the formula expression in the reference format
     * @return array with the word ids from a given formula text
     */
    function wrd_ids(string $frm_text): array
    {
        return $this->trm_ids($frm_text, chars::WORD_START, chars::WORD_END);
    }

    /**
     * @param string $frm_text the formula expression in the reference format
     * @return array with the word ids from a given formula text
     */
    function trp_ids(string $frm_text): array
    {
        return $this->trm_ids($frm_text, chars::TRIPLE_START, chars::TRIPLE_END);
    }

    /**
     * @param string $frm_text the formula expression in the reference format
     * @return array with the word ids from a given formula text
     */
    function vrb_ids(string $frm_text): array
    {
        return $this->trm_ids($frm_text, chars::VERB_START, chars::VERB_END);
    }

    /**
     * @param string $frm_text the formula expression in the reference format
     * @return array with the formula ids from a given formula text
     */
    function frm_ids(string $frm_text): array
    {
        return $this->trm_ids($frm_text, chars::FORMULA_START, chars::FORMULA_END);
    }


    /*
     * save
     */

    /**
     * check if the objects have been loaded
     * @param user_message $msg to collect the message due to missing links
     * @returns bool  false if the loading has failed
     */
    function reload_objects(user_message $msg): bool
    {
        parent::reload_objects($msg);

        // convert the formula text to db format and recreate the latex from the same user
        // expression, so a changed expression updates both derived db fields and an unchanged one
        // recreates the identical value that the change detection then leaves unchanged;
        // both fields are derived from the expression of this formula alone, so they depend on the
        // verdict of the conversion and never on an unrelated problem of the same request, which
        // would else leave the latex of a saved formula silently outdated;
        // in the language of the request, because the user has typed the names of the terms in this language
        $exp_msg = $msg->clone_reset(); // the verdict of the expression conversion, merged into $msg right away
        $this->generate_ref_text(null, $exp_msg);
        // the database keeps the user text and the latex in the default language
        if ($exp_msg->is_ok()) {
            $this->usr_text_to_default_language($exp_msg);
        }
        $msg->merge($exp_msg);
        // an expression that cannot be converted has no latex format either, so the stored latex
        // is kept and the user sees the reason of the conversion in the message above
        if ($exp_msg->is_ok()) {
            $this->update_latex();
        }

        return $msg->is_ok();
    }

    /**
     * update the database reference text based on the user text
     * TODO Prio 2 check in not the left AND the right part needs to be transformed as expression
     * TODO Prio 1 return a user message instead of a string
     *
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @param user_message $msg to enrich with problems and suggested solution
     * @return bool true if the update of the reference text was successful and otherwise the error message is added to the user_message object
     */
    function generate_ref_text(
        ?term_list   $trm_lst,
        user_message $msg
    ): bool
    {
        if ($this->usr_text != null) {
            if ($this->ref_text == '' or $this->ref_text_dirty) {
                $exp = new expression($this);
                // the names of the terms in the language of the request e.g. a formula typed in German
                $exp->set_language($msg->lan_id);
                // a local message, because the dirty flag must judge only this conversion: with
                // the shared message of the import level a formula that failed earlier in the
                // round would keep the flag of every later formula dirty
                $conv_msg = $msg->clone_reset(); // the verdict of this conversion, merged below
                $exp->set_user_text($this->usr_text, $conv_msg, $trm_lst);
                $this->ref_text = $exp->ref_text($conv_msg, $trm_lst);
                if ($conv_msg->is_ok()) {
                    $this->ref_text_dirty = false;
                    $this->usr_text_lan_id = $msg->lan_id;
                }
                $msg->merge($conv_msg);
            }
        }
        return $msg->is_ok();
    }

    /**
     * set the user text from the reference text with the names of the default language, because the database keeps
     * the user text and the latex in the default language; a user text typed in another language would else be
     * stored with the names of that language (docs/llm/dev-log/2026-12-09_language_L4e.md)
     *
     * @param user_message $msg to report a term of the reference text that cannot be read
     * @return bool true if the user text is in the default language
     */
    private function usr_text_to_default_language(user_message $msg): bool
    {
        if ($this->usr_text_lan_id != languages::DEFAULT_ID and ($this->ref_text ?? '') != '') {
            // the expression reads the terms in the default language
            $exp = new expression($this);
            $def_msg = $msg->clone_reset(); // the verdict of this conversion, merged below
            $exp->set_ref_text($this->ref_text, $def_msg);
            $def_txt = $exp->user_text($def_msg);
            if ($def_msg->is_ok() and $def_txt != '') {
                $this->usr_text = $this->with_spaces_of($this->usr_text ?? '', $def_txt);
                $this->usr_text_lan_id = languages::DEFAULT_ID;
            }
            $msg->merge($def_msg);
        }
        return $this->usr_text_lan_id == languages::DEFAULT_ID;
    }

    /**
     * update the user text based on the database reference text
     *
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return string which is empty if the update of the user text was successful and otherwise the error message that should be shown to the user
     */
    function generate_usr_text(?term_list $trm_lst = null): string
    {
        $result = '';
        // a buffer, because the get_usr_text getter chain has no caller message
        // TODO Prio 2 thread the message from the callers of get_usr_text
        $conv_msg = new user_message($this->get_user()); // not reported, see the TODO above
        $exp = new expression($this);
        $exp->set_ref_text($this->ref_text, $conv_msg, $trm_lst);
        $usr_txt = $exp->user_text($conv_msg, $trm_lst) ?? '';
        if (!$conv_msg->is_ok()) {
            $result = $conv_msg->all_message_text();
        } elseif ($usr_txt != '') {
            $this->usr_text = $usr_txt;
            $this->usr_text_lan_id = languages::DEFAULT_ID;
            $this->usr_text_dirty = false;
        }
        return $result;
    }

}