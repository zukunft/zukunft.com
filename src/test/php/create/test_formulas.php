<?php

/*

    test/create/test_formulas.php - create the test formula objects
    -----------------------------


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

namespace Zukunft\ZukunftCom\test\php\create;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_ELEMENT . 'element.php';
include_once paths::MODEL_ELEMENT . 'element_group.php';
include_once paths::MODEL_ELEMENT . 'element_list.php';
include_once paths::MODEL_FORMULA . 'expression.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_FORMULA . 'formula_type.php';
include_once paths::MODEL_FORMULA . 'formula_link.php';
include_once paths::MODEL_FORMULA . 'formula_link_list.php';
include_once paths::MODEL_FORMULA . 'formula_link_type.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'formula_fields.php';
include_once paths::SHARED_CONST . 'formulas.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'formula_link_types.php';
include_once paths::SHARED_TYPES . 'formula_types.php';
include_once paths::SHARED_TYPES . 'protection_types.php';
include_once paths::SHARED_TYPES . 'share_types.php';
include_once paths::SHARED . 'url_var.php';
include_once html_paths::FORMULA . 'formula.php';
include_once html_paths::FORMULA . 'formula_list.php';
include_once html_paths::FORMULA . 'formula_link_list.php';
include_once html_paths::USER . 'user_message.php';
include_once test_paths::CONST . 'formula_names.php';
include_once test_paths::CREATE . 'test_const.php';
include_once test_paths::CREATE . 'test_objects.php';
include_once test_paths::UNIT . 'sys_log_tests.php';
include_once test_paths::UTILS . 'test_lib.php';

use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_group;
use Zukunft\ZukunftCom\main\php\cfg\element\element_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\expression;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\web\formula\formula as formula_ui;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list as formula_list_ui;
use Zukunft\ZukunftCom\main\php\web\formula\formula_link_list as formula_link_list_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\test\php\unit\sys_log_tests;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\utils\test_lib;
use DateTime;


class test_formulas extends test_objects
{

    /*
     * cleanup
     */

    /**
     * delete any remaining test formulas for a clean test start
     */
    function cleanup(string $ts): void
    {
        parent::cleanup_objects($ts, formula_names::TEST_FORMULAS, new formula($this->env->usr1));

        // also clean up the triples, verbs and words used for the triples
        $t_trp = new test_triples($this->env);
        $t_trp->cleanup($ts);
    }


    /*
     * unit
     */

    /**
     * @return formula for testing of e.g. the expression calculation
     */
    function formula(): formula
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_trm = new test_terms($this->env);
        $frm = new formula($this->env->usr1);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        $frm->set_user_text(formula_names::SCALE_TO_SEC_EXP, $msg, $t_trm->term_list_time());
        $frm->set_description(formula_names::SCALE_TO_SEC_COM);
        $frm->set_latex(formula_names::SCALE_TO_SEC_LATEX);
        $frm->set_type(formula_type::CALC, new user_message($this->env->usr1));
        return $frm;
    }

    /**
     * @return array the database row of the formula for testing e.g. for the row mapper tests
     */
    function formula_row(): array
    {
        $frm = $this->formula();
        return [
            formula_fields::FLD_ID => $frm->id(),
            formula_fields::FLD_NAME => $frm->name(),
        ];
    }

    /**
     * the formulas of solution_prio.json: the three formulas that scale a number of the start
     * page table to one and the sum that turns a percent loss into global happy time points
     *
     * @return formula_list the formulas that solution_prio.json defines
     */
    function list_solution_prio(): formula_list
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_trm = new test_terms($this->env);
        $trm_lst = $t_trm->term_list_solution_prio();
        $lst = new formula_list($this->env->usr1);
        $prio_lst = [
            [formula_names::SCALE_MIO_TO_ONE_ID, formula_names::SCALE_MIO_TO_ONE, formula_names::SCALE_MIO_TO_ONE_EXP],
            [formula_names::SCALE_BIL_TO_ONE_ID, formula_names::SCALE_BIL_TO_ONE, formula_names::SCALE_BIL_TO_ONE_EXP],
            [formula_names::SCALE_TRILLION_TO_ONE_ID, formula_names::SCALE_TRILLION_TO_ONE, formula_names::SCALE_TRILLION_TO_ONE_EXP],
            [formula_names::GLOBAL_HTP_ID, formula_names::GLOBAL_HTP, formula_names::GLOBAL_HTP_EXP],
        ];
        foreach ($prio_lst as [$id, $name, $exp]) {
            $frm = new formula($this->env->usr1);
            $frm->set($id, $name);
            $frm->set_user_text($exp, $msg, $trm_lst);
            $frm->set_type(formula_type::CALC, new user_message($this->env->usr1));
            $lst->add($frm);
        }
        return $lst;
    }

    /**
     * @return formula for db write testingthat does not have a reserved name
     */
    function formula_rename(): formula
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_trm = new test_terms($this->env);
        $frm = new formula($this->env->usr1);
        $frm->set(formula_names::SCALE_HOUR_ID, formula_names::SCALE_HOUR);
        $frm->set_user_text(formula_names::SCALE_HOUR_EXP, $msg, $t_trm->term_list_time());
        $frm->set_type(formula_type::CALC, new user_message($this->env->usr1));
        return $frm;
    }

    /**
     * @return formula to scale a value from millions to one e.g. for the scaling tests
     */
    function formula_scale_mio(): formula
    {
        $frm = new formula($this->env->usr1);
        $frm->set(formula_names::SCALE_MIO_ID, formula_names::SCALE_MIO);
        $frm->ref_text = formula_names::SCALE_MIO_DB;
        $frm->set_type(formula_type::CALC, new user_message($this->env->usr1));
        return $frm;
    }

    /**
     * @return formula with only the name set to test reserving the name
     */
    function formula_name_only(): formula
    {
        $frm = new formula($this->env->usr1);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_MIO_EXP);
        $frm->ref_text = null;
        return $frm;
    }

    /**
     * @return formula where the mandatory expression is missing
     */
    function formula_incomplete(): formula
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $frm = $this->formula();
        $t_trm = new test_terms($this->env);
        $frm->set_user_text('', $msg, $t_trm->term_list_time());
        $frm->ref_text = null;
        return $frm;
    }

    /**
     * @return formula with all object variables set for complete unit testing e.g. of the sql function creation
     */
    function formula_filled(): formula
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        global $sys;
        $t_trm = new test_terms($this->env);
        $frm = new formula($this->env->usr1);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        // TODO Prio 1 activate
        //$frm->set_code_id(formula_names::SCALE_TO_SEC_CODE_ID, $this->env->usr1);
        $frm->set_user_text(formula_names::SCALE_TO_SEC_EXP, $msg, $t_trm->term_list_time());
        // TODO Prio 1 activate
        //$frm->set_owner_id($this->env->usr1->id());
        $frm->set_type(formula_type::CALC, new user_message($this->env->usr1));
        $frm->description = formula_names::SCALE_TO_SEC_COM;
        $frm->need_all_val = true;
        $frm->last_update = new DateTime(sys_log_tests::TV_TIME);
        $frm->set_view_id(views::START_ID);
        $frm->usage = test_const::DUMMY_USAGE_FORMULA;
        $frm->impact = test_const::DUMMY_IMPACT;
        $frm->exclude();
        $frm->set_share_id($sys->typ_lst->shr_typ->id(share_types::GROUP));
        $frm->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::USER));
        return $frm;
    }

    /**
     * @return formula with all fields set and a reserved test name for testing the db write function
     */
    function formula_filled_not_db_ready(): formula
    {
        $frm = $this->formula_filled();
        $frm->usr_text = '';
        $frm->ref_text = '';
        return $frm;
    }

    function formula_add(): formula
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_trm = new test_terms($this->env);
        $frm = new formula($this->env->usr1);
        $frm->set_name(formula_names::SYSTEM_TEST_ADD);
        $frm->set_user_text(formula_names::INCREASE_EXP, $msg, $t_trm->term_list_increase());
        $frm->set_type(formula_type::CALC, new user_message($this->env->usr1));
        return $frm;
    }

    /**
     * @return formula with all fields set and a reserved test name for testing the db write function
     */
    function formula_filled_add(): formula
    {
        global $sys;
        $frm = $this->formula_add();
        // TODO Prio 1 activate
        //$frm->set_code_id(formula_names::SCALE_TO_SEC_CODE_ID, $this->env->usr1);
        //$frm->set_owner_id($this->env->usr1->id());
        $frm->description = formula_names::SCALE_TO_SEC_COM;
        $frm->need_all_val = true;
        $frm->last_update = new DateTime(sys_log_tests::TV_TIME);
        $frm->set_view_id(views::START_ID);
        $frm->usage = test_const::DUMMY_USAGE_FORMULA;
        $frm->impact = test_const::DUMMY_IMPACT;
        $frm->include();
        $frm->set_share_id($sys->typ_lst->shr_typ->id(share_types::GROUP));
        $frm->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::USER));
        return $frm;
    }

    /**
     * the url of the empty add formula form, mirroring test_words::word_new_url
     * @return array the url parameters of a formula without any field set
     */
    static function formula_new_url(): array
    {
        // unlike the other objects the empty name and description are part of the formula url
        return [url_var::ID => 0, url_var::NAME => '', url_var::DESCRIPTION => ''];
    }

    /**
     * the url of the added test formula
     *
     * @return array the formula url parameters of the added test formula
     */
    static function formula_add_url(): array
    {
        return [
            url_var::ID => 0,
            url_var::NAME => formula_names::SYSTEM_TEST_ADD,
            url_var::DESCRIPTION => '',
            // the formula form posts the type as url_var::FORMULA_TYPE (see formula::url_mapper)
            url_var::FORMULA_TYPE => formula_types::CALC_ID,
            url_var::USER_EXPRESSION => formula_names::INCREASE_EXP,
        ];
    }

    /**
     * the filled formula url posted by the edit form in the second change_formula round, mirroring
     * test_triples::fill_url_array: the first round only changed the description, so the fill round
     * adds the still-missing need-all-values flag; the '8'-prefixed opening values are the state the
     * formula has after the first round, so the confirm view shows only the new flag as changed
     *
     * @param int $id the database id of the formula the workflow runs on, used as the back target
     * @return array the edit form url with every field set plus the '8'-prefixed opening values
     */
    function fill_url_array(int $id): array
    {
        $url_arr = self::formula_add_url();
        // the workflow step adds the current db id of the test formula, so drop the factory id
        unset($url_arr[url_var::ID]);
        $url_arr[url_var::DESCRIPTION] = formula_names::SYSTEM_TEST_ADD_COM;
        $url_arr[url_var::NEED_ALL] = '1';
        // fill the latex format of the expression, which is empty after the add (like the flag)
        $url_arr[url_var::LATEX] = formula_names::INCREASE_LATEX;
        $url_arr[url_var::PRE . url_var::NAME] = $url_arr[url_var::NAME];
        $url_arr[url_var::PRE . url_var::DESCRIPTION] = $url_arr[url_var::DESCRIPTION];
        $url_arr[url_var::PRE . url_var::USER_EXPRESSION] = $url_arr[url_var::USER_EXPRESSION];
        $url_arr[url_var::BACK . url_var::ID] = $id;
        return $url_arr;
    }

    /**
     * TODO Prio 2 use to_url function of the formula object (or create the to_url function if it does not yet exist),
     *      which needs a change of the rule "A test url array is built from the url_var keys" of docs/llm/coding.md
     * the new formula fields posted by the add form on save and shown again in the confirm add view,
     * mirroring test_triples::add_url_array; a formula is defined by its name and expression, and the
     * reserved 'System Test Formula' name lets a later workflow load the added formula back
     *
     * @return array the add form url parameters of the new formula
     */
    function add_url_array(): array
    {
        return [
            url_var::NAME => formula_names::SYSTEM_TEST_ADD,
            url_var::USER_EXPRESSION => formula_names::INCREASE_EXP,
            url_var::DESCRIPTION => formula_names::SYSTEM_TEST_ADD_COM,
            url_var::SHARE => share_types::PUBLIC_ID,
            url_var::PROTECTION => protection_types::NO_PROTECT_ID
        ];
    }

    /**
     * @return formula to test the "increase" calculations
     */
    function formula_increase(): formula
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_trm = new test_terms($this->env);
        $frm = new formula($this->env->usr1);
        $frm->set(formula_names::INCREASE_ID, formula_names::INCREASE);
        $frm->set_user_text(formula_names::INCREASE_EXP, $msg, $t_trm->term_list_increase());
        $frm->set_type(formula_type::CALC, new user_message($this->env->usr1));
        return $frm;
    }

    /**
     * @param bool $with_links set to true to also add the term list so the latex expression can
     *                         be shown with the term links (percent, this and prior)
     * @return formula_ui the web "increase" formula with the phrase it is assigned to ("year")
     *         and its latex, used to show the formula page title and the expression in latex
     */
    function formula_increase_ui(bool $with_links = false): formula_ui
    {
        $t_phr = new test_phrases($this->env);
        $frm = new formula_ui($this->formula_increase()->api_json());
        $frm->set_latex(formula_names::INCREASE_LATEX);
        $frm->phr_lst = $t_phr->list_increase_assigned_ui();
        if ($with_links) {
            $t_trm = new test_terms($this->env);
            $frm->trm_lst = $t_trm->term_list_increase_ui();
        }
        return $frm;
    }

    /**
     * @return formula the "definition of joule" formula joule = ( kg * metre * metre ) / ( second * second )
     */
    function formula_joule(): formula
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_trm = new test_terms($this->env);
        $frm = new formula($this->env->usr1);
        $frm->set(formula_names::JOULE_DEF_ID, formula_names::JOULE_DEF);
        $frm->set_user_text(formula_names::JOULE_DEF_EXP, $msg, $t_trm->term_list_joule());
        $frm->set_latex(formula_names::JOULE_DEF_LATEX);
        $frm->set_type(formula_type::CALC, new user_message($this->env->usr1));
        $frm->description = formula_names::JOULE_DEF_COM;
        return $frm;
    }

    /**
     * @return formula_ui the web "definition of joule" formula with its latex and term list,
     *         used to show the expression in latex format with the term links and tooltips
     */
    function formula_joule_ui(): formula_ui
    {
        $t_trm = new test_terms($this->env);
        $frm = new formula_ui($this->formula_joule()->api_json());
        $frm->set_latex(formula_names::JOULE_DEF_LATEX);
        $frm->trm_lst = $t_trm->term_list_joule_ui();
        return $frm;
    }

    /**
     * @return formula to select the actual value related to the given context
     */
    function formula_this(): formula
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        global $sys;
        $t_phr = new test_phrases($this->env);
        $frm = new formula($this->env->usr1);
        $frm->set(formula_names::THIS_ID, formula_names::THIS_NAME);
        $frm->set_user_text(formula_names::THIS_EXP, $msg, $t_phr->phrase_list_increase()->term_list());
        $frm->set_type(formula_type::THIS, new user_message($this->env->usr1));
        $frm->description = formula_names::THIS_COM;
        $frm->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::USER));
        return $frm;
    }

    /**
     * @return formula to select the last value previous the actual value related to the given context
     */
    function formula_prior(): formula
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_phr = new test_phrases($this->env);
        $frm = new formula($this->env->usr1);
        $frm->set(formula_names::PRIOR_ID, formula_names::PRIOR);
        $frm->set_user_text(formula_names::PRIOR_EXP, $msg, $t_phr->phrase_list_increase()->term_list());
        $frm->set_type(formula_type::PREV, new user_message($this->env->usr1));
        return $frm;
    }

    /**
     * @return formula to get the sum of all people living in cities
     */
    function formula_city_population(): formula
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_trm = new test_terms($this->env);
        $frm = new formula($this->env->usr1);
        $frm->set(formula_names::CITY_POPULATION_ID, formula_names::CITY_POPULATION);
        $frm->set_user_text(formula_names::CITY_POPULATION_EXP, $msg, $t_trm->term_list_increase());
        $frm->set_type(formula_type::CALC, new user_message($this->env->usr1));
        return $frm;
    }

    function formula_list_short(): formula_list
    {
        $lst = new formula_list($this->env->usr1);
        $lst->add($this->formula());
        return $lst;
    }

    /**
     * @return formula_list without any formula e.g. to test that nothing is exported
     */
    function list_empty(): formula_list
    {
        return new formula_list($this->env->usr1);
    }

    function formula_list(): formula_list
    {
        $lst = new formula_list($this->env->usr1);
        $lst->add($this->formula());
        $lst->add($this->formula_increase());
        $lst->add($this->formula_this());
        $lst->add($this->formula_prior());
        $lst->add($this->formula_city_population());
        return $lst;
    }

    /**
     * @return formula_list_ui the web formula "kg" = "tonne" * 1000 like the preloaded unit conversions
     */
    function formula_list_mass_ui(): formula_list_ui
    {
        $frm = new formula_ui();
        $frm->set_id(formula_names::SCALE_TONNE_ID);
        $frm->set_name(formula_names::SCALE_TONNE);
        $frm->set_usr_text(formula_names::SCALE_TONNE_EXP);
        $lst = new formula_list_ui();
        $lst->add($frm, new user_message_ui()); // a test builder is an entry point, so it creates the message
        return $lst;
    }

    /**
     * @return formula_list_ui the web formulas that scale a number in billion or trillion to one like the preloaded
     *                         scaling formulas of solution_prio.json
     */
    function formula_list_scaling_ui(): formula_list_ui
    {
        $lst = new formula_list_ui();
        $scl_lst = [
            [formula_names::SCALE_BIL_TO_ONE_ID, formula_names::SCALE_BIL_TO_ONE, formula_names::SCALE_BIL_TO_ONE_EXP],
            [formula_names::SCALE_TRILLION_TO_ONE_ID, formula_names::SCALE_TRILLION_TO_ONE, formula_names::SCALE_TRILLION_TO_ONE_EXP],
        ];
        foreach ($scl_lst as [$id, $name, $exp]) {
            $frm = new formula_ui();
            $frm->set_id($id);
            $frm->set_name($name);
            $frm->set_usr_text($exp);
            $lst->add($frm, new user_message_ui()); // a test builder is an entry point, so it creates the message
        }
        return $lst;
    }

    /**
     * @return formula_list_ui the web formula "annual damage in money", which calculates the
     *         potential loss of a problem of the start page from its annual share of the world GDP
     */
    function formula_list_annual_damage_ui(): formula_list_ui
    {
        $frm = new formula_ui();
        $frm->set_id(formula_names::ANNUAL_DAMAGE_ID);
        $frm->set_name(formula_names::ANNUAL_DAMAGE);
        $frm->set_usr_text(formula_names::ANNUAL_DAMAGE_EXP);
        $lst = new formula_list_ui();
        $lst->add($frm, new user_message_ui()); // a test builder is an entry point, so it creates the message
        return $lst;
    }

    function formula_list_ui(): formula_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->formula_list());
    }

    function formula_link(): formula_link
    {
        global $sys;
        $t_wrd = new test_words($this->env);
        $lnk = new formula_link($this->env->usr1);
        $lnk->set(1, $this->formula(), $t_wrd->word_minute()->phrase());
        $lnk->set_predicate_id($sys->typ_lst->frm_lnk_typ->id(formula_link_types::TIME_PERIOD));
        $lnk->order_nbr = test_const::FORMULA_LINK_ORDER_NBR;
        return $lnk;
    }

    /**
     * @return formula_link the increase formula assigned to the word "mathematics"
     *         as a sample to show the formula list on the default word page
     */
    function formula_link_increase(): formula_link
    {
        $t_wrd = new test_words($this->env);
        $lnk = new formula_link($this->env->usr1);
        $lnk->set(2, $this->formula_increase(), $t_wrd->word()->phrase());
        return $lnk;
    }

    /**
     * @return array the database row of the formula link for testing with the joined names as the list query returns it
     */
    function formula_link_row(): array
    {
        return $this->formula_link_to_row($this->formula_link());
    }

    /**
     * @return array the database row of another formula link whose joined formula name ends with a space,
     *               which the row mapper reports as an error, e.g. to test a list with a row that cannot be mapped
     */
    function formula_link_row_untrimmed(): array
    {
        $db_row = $this->formula_link_to_row($this->formula_link_increase());
        $db_row[formula_link::FLD_FORMULA_NAME_JOINED] .= ' ';
        return $db_row;
    }

    /**
     * @param formula_link $lnk the formula link that should be converted
     * @return array the database row of the link with the joined names as the list query returns it
     */
    private function formula_link_to_row(formula_link $lnk): array
    {
        return [
            formula_link::FLD_ID => $lnk->id(),
            formula_link::FLD_FROM => $lnk->formula()->id(),
            formula_link::FLD_TO => $lnk->phrase()->id(),
            formula_link::FLD_PREDICATE => $lnk->predicate_id(),
            formula_link::FLD_ORDER => $lnk->order_nbr,
            fields::FLD_DESCRIPTION => $lnk->description,
            formula_link::FLD_FORMULA_NAME_JOINED => $lnk->formula()->name(),
            formula_link::FLD_PHRASE_NAME_JOINED => $lnk->phrase()->name(),
        ];
    }

    /**
     * @return formula_link the increase formula link with the default link type set explicit
     */
    function link_default(): formula_link
    {
        global $sys;
        $lnk = $this->formula_link_increase();
        $lnk->set_predicate_id($sys->typ_lst->frm_lnk_typ->id(formula_link_types::DEFAULT));
        return $lnk;
    }

    function formula_link_add(): formula_link
    {
        $t_wrd = new test_words($this->env);
        $lnk = new formula_link($this->env->usr1);
        $lnk->set_formula($this->formula_add());
        $lnk->set_phrase($t_wrd->word_add()->phrase());
        return $lnk;
    }

    function formula_link_incomplete(): formula_link
    {
        $t_wrd = new test_words($this->env);
        $lnk = $this->formula_link();
        $lnk->set_phrase($t_wrd->word_incomplete()->phrase());
        return $lnk;
    }

    function formula_link_filled(): formula_link
    {
        global $sys;
        $lnk = $this->formula_link();
        $lnk->description = test_const::FORMULA_LINK_COM;
        $lnk->exclude();
        $lnk->set_share_id($sys->typ_lst->shr_typ->id(share_types::GROUP));
        $lnk->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::USER));
        return $lnk;
    }

    /**
     * @return formula_link with all fields set but not excluded, so that the api message carries
     *         all fields e.g. to test the formula link default page title
     */
    function formula_link_filled_included(): formula_link
    {
        $lnk = $this->formula_link_filled();
        $lnk->include();
        return $lnk;
    }

    function formula_link_filled_add(): formula_link
    {
        $t_wrd = new test_words($this->env);
        $lnk = $this->formula_link();
        $lnk->include();
        $lnk->id = 0;
        $lnk->set_formula($this->formula_filled_add());
        $lnk->set_phrase($t_wrd->word_filled_add()->phrase());
        return $lnk;
    }

    function formula_link_list(): formula_link_list
    {
        $lst = new formula_link_list($this->env->usr1);
        $lst->add_link($this->formula_link());
        $lst->add_link($this->formula_link_increase());
        return $lst;
    }

    function formula_link_list_ui(): formula_link_list_ui
    {
        $tl = new test_lib();
        $lnk_lst = $this->formula_link_list();
        return $tl->list_to_ui($lnk_lst, [api_types::INCL_PHRASES]);
    }

    /**
     * @return formula to test the sql insert via function
     */
    function formula_add_by_func(): formula
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $t_trm = new test_terms($this->env);
        $frm = new formula($this->env->usr1);
        $frm->set_name(formula_names::SYSTEM_TEST_ADD_VIA_FUNC);
        $frm->set_user_text(formula_names::INCREASE_EXP, $msg, $t_trm->term_list_increase());
        $frm->set_type(formula_type::CALC, new user_message($this->env->usr1));
        return $frm;
    }

    function expression(): expression
    {
        $t_trm = new test_terms($this->env);
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $trm_lst = $t_trm->term_list_time();
        return $this->formula()->expression($msg, $trm_lst);
    }

    function element(): element
    {
        $elm_lst = $this->element_list();
        return $elm_lst->lst()[0];
    }

    function element_list(): element_list
    {
        $t_trm = new test_terms($this->env);
        $msg = new user_message();
        $trm_lst = $t_trm->term_list_time();
        $frm = $this->formula();
        $exp = $frm->expression($msg, $trm_lst);
        $elm_lst = $exp->element_list($msg, $trm_lst);
        return $this->add_seq_number_to_element_list($elm_lst);
    }

    /**
     * @return element_group the first element group of the main test formula, which is "minute"
     */
    function element_group(): element_group
    {
        $t_trm = new test_terms($this->env);
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $trm_lst = $t_trm->term_list_time();
        $exp = $this->formula()->expression($msg, $trm_lst);
        return $exp->element_grp_lst($msg, $trm_lst)->lst()[0];
    }

    /**
     * @return formula_link_type the time period link type that can be used for all formulas
     */
    function link_type(): formula_link_type
    {
        return new formula_link_type(formula_link_types::TIME_PERIOD);
    }

    /**
     * @return formula_link_type the time period link type limited to the main test formula
     */
    function link_type_limited(): formula_link_type
    {
        $frm_lnk_typ = $this->link_type();
        $frm_lnk_typ->frm_id = formula_names::SCALE_TO_SEC_ID;
        return $frm_lnk_typ;
    }

    function add_seq_number_to_element_list(element_list $elm_lst): element_list
    {
        $id = 1;
        foreach ($elm_lst->lst() as $elm) {
            if ($elm->id() == 0) {
                $elm->id = $id++;
            }
        }
        return $elm_lst;
    }

    /*
     * formula test creation
     */

    /**
     * create a formula with random parameters for speed testing
     *
     * @param int|null $id a given sequence number to assure that the word name is unique
     * @return formula the created formula object
     */
    function random(?int $id = null): formula
    {
        global $sys;

        if ($id == null) {
            $id = $this->env->next_seq_nbr();
        }
        $test_usr = $this->env->usr1;

        $frm = new formula($test_usr);
        $frm->id = $id;
        $frm->set_name(formula_names::TEST_SPEED_PREFIX . $id);

        $type_id = rand(1, $sys->typ_lst->frm_typ->count());
        $frm->set_type_id($type_id, new user_message($test_usr));
        return $frm;
    }

}