<?php

/*

    test/create/test_verbs.php - create the test verb objects
    --------------------------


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

namespace Zukunft\ZukunftCom\test\php\create;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_VERB . 'verb_list.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'url_var.php';
include_once html_paths::TYPES . 'verbs.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VERB . 'verb.php';
include_once test_paths::CREATE . 'test_const.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\web\types\verbs as verbs_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\verb\verb as verb_ui;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class test_verbs extends test_objects
{

    /*
     * cleanup
     */

    /**
     * delete any remaining test words for a clean test start
     */
    function cleanup(string $ts): void
    {
        // a used verb is not deleted, so first the triples of an interrupted run that use a test verb
        $this->cleanup_triples();
        parent::cleanup_objects($ts, verbs::TEST_VERBS, new verb());
    }

    /**
     * delete the triples that use a test verb e.g. "Mathematics System Test Verb pi" of the import test, which has
     * no reserved test name; by the owner, because the delete of another user is only an exclusion, whose row would
     * still block the delete of the verb
     *
     * @return void
     */
    function cleanup_triples(): void
    {
        $msg = new user_message($this->env->usr1); // not reported: a row that resists shows as remaining verb
        foreach (verbs::TEST_VERBS as $name) {
            $vrb = new verb();
            $vrb->load_by_name($name, $msg);
            if ($vrb->has_id()) {
                $trp_lst = new triple_list($this->env->usr1);
                $trp_lst->load_by_verb($vrb, $msg, true);
                foreach ($trp_lst->lst() as $trp) {
                    $this->env->del_by_owner($trp, $msg);
                }
            }
        }
    }


    /*
     * unit
     */


    /**
     * @return verb the default verb
     */
    function verb(): verb
    {
        $vrb = new verb(verbs::NOT_SET_ID, verbs::NOT_SET_NAME, verbs::NOT_SET);
        $vrb->set_description(verbs::NOT_SET_COM);
        $vrb->set_user($this->env->usr1);
        return $vrb;
    }

    static function verb_static(): verb
    {
        $vrb = new verb(verbs::NOT_SET_ID, verbs::NOT_SET_NAME, verbs::NOT_SET);
        $vrb->set_description(verbs::NOT_SET_COM);
        $vrb->set_user(test_users::user_sys_test());
        return $vrb;
    }

    static function verb_ui(): verb_ui
    {
        return new verb_ui(self::verb_static()->api_json());
    }

    /**
     * @return verb with only the name set
     */
    function verb_name_only(): verb
    {
        $vrb = new verb(0, verbs::TEST_ADD_NAME);
        $vrb->set_user($this->env->usr1);
        return $vrb;
    }

    /**
     * TODO Prio 1 used a real filled verb
     * @return verb the default verb with all vars set
     */
    function verb_filled(): verb
    {
        $vrb = new verb(verbs::NOT_SET_ID, verbs::NOT_SET_NAME, verbs::NOT_SET);
        $vrb->set_description(verbs::NOT_SET_COM);
        $vrb->set_user($this->env->usr1);
        $vrb->frm_name = verbs::NOT_SET_NAME;
        return $vrb;
    }

    /**
     * @return verb with all vars set and the reserved test name, but without id, so that a write test that fills
     *              a verb with it never changes a seed verb e.g. the verb "not set" of verb_filled
     */
    function verb_filled_add(): verb
    {
        $vrb = $this->verb_name_only();
        $vrb->set_description(verbs::TEST_ADD_COM);
        $vrb->frm_name = verbs::TEST_ADD_FORMULA_NAME;
        return $vrb;
    }

    /**
     * @return verb the test verb of the change_verb workflow with a stored reverse and without a name in formulas
     */
    function with_reverse(): verb
    {
        $vrb = $this->verb_name_only();
        $vrb->reverse = verbs::TEST_ADD_REVERSE;
        return $vrb;
    }

    function verb_add(): verb
    {
        $vrb = new verb();
        $vrb->set_name(verbs::TEST_ADD_NAME);
        $vrb->code_id = verbs::TEST_ADD_CODE_ID;
        return $vrb;
    }

    /**
     * @return verb a standard verb with user null
     */
    function verb_is(): verb
    {
        return new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
    }

    /**
     * @return verb a standard verb with more parameters set e.g. the description for tooltips
     */
    function verb_is_full(): verb
    {
        $vrb = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $vrb->set_description(verbs::IS_COM);
        return $vrb;
    }

    /**
     * @return verb the "is symbol for" verb used by symbol-relation triples (e.g. "CHF is symbol for Swiss franc")
     */
    function verb_is_symbol(): verb
    {
        return new verb(verbs::SYMBOL_ID, verbs::SYMBOL_NAME, verbs::SYMBOL);
    }

    /**
     * @return verb the "must be one of" verb of the qualifier triples (e.g. "share (ratio)")
     */
    function verb_must_be_one_of(): verb
    {
        return new verb(verbs::MUST_BE_ONE_OF_ID, verbs::MUST_BE_ONE_OF_NAME, verbs::MUST_BE_ONE_OF);
    }

    /**
     * @return verb the "in" verb used by unit prefix triples (e.g. "in USD")
     */
    function verb_in(): verb
    {
        return new verb(verbs::IN_ID, verbs::IN_NAME, verbs::IN);
    }

    /**
     * @return verb a standard verb with all fields set
     */
    function verb_is_filled(): verb
    {
        $vrb = $this->verb_is();
        $vrb->set_description(verbs::IS_COM);
        $vrb->plural = verbs::IS_PLURAL;
        $vrb->reverse = verbs::IS_REVERSE;
        $vrb->rev_plural = verbs::IS_REV_PLURAL;
        $vrb->frm_name = verbs::IS_NAME_FORMULA;
        $vrb->set_user($this->env->usr1);
        $vrb->usage = test_const::DUMMY_USAGE_VERB;
        $vrb->impact = test_const::DUMMY_IMPACT_VERB;
        return $vrb;
    }

    /**
     * @return verb that has different entries for all fields
     */
    function verb_measure(): verb
    {
        return new verb(verbs::MEASURE_ID, verbs::MEASURE_NAME, verbs::MEASURE);
    }

    /**
     * @return verb a standard verb with all fields set
     */
    function verb_measure_filled(): verb
    {
        $vrb = $this->verb_measure();
        $vrb->set_description(verbs::MEASURE_COM);
        $vrb->plural = verbs::MEASURE_PLURAL;
        $vrb->reverse = verbs::MEASURE_REVERSE;
        $vrb->rev_plural = verbs::MEASURE_REV_PLURAL;
        $vrb->frm_name = verbs::MEASURE_NAME_FORMULA;
        $vrb->set_user($this->env->usr1);
        $vrb->usage = test_const::DUMMY_USAGE_VERB;
        $vrb->impact = test_const::DUMMY_IMPACT_VERB;
        return $vrb;
    }

    /**
     * @return verb alias
     */
    function verb_alias(): verb
    {
        return new verb(verbs::ALIAS_ID, verbs::ALIAS_NAME, verbs::ALIAS);
    }

    /**
     * @return verb a standard verb with user null
     */
    static function verb_part(): verb
    {
        return new verb(verbs::PART_ID, verbs::PART_NAME, verbs::PART);
    }

    /**
     * @return verb to narrow a selection
     */
    function verb_of(): verb
    {
        $vrb = new verb(verbs::OF_ID, verbs::OF, verbs::OF);
        $vrb->set_user($this->env->usr1);
        return $vrb;
    }

    /**
     * @return verb to make a phrase more precise e.g. the calculator page phrase refines a problem
     */
    function verb_refines(): verb
    {
        $vrb = new verb(verbs::REFINES_ID, verbs::REFINES_NAME, verbs::REFINES);
        $vrb->set_user($this->env->usr1);
        return $vrb;
    }

    /**
     * @return verb to combine two phrases to a new phrase e.g. the two columns of a chart
     */
    function verb_and(): verb
    {
        $vrb = new verb(verbs::AND_ID, verbs::AND, verbs::AND);
        $vrb->set_user($this->env->usr1);
        return $vrb;
    }

    /**
     * @return verb e.g. for meter per second
     */
    function verb_per(): verb
    {
        $vrb = new verb(verbs::PER_ID, verbs::PER, verbs::PER);
        $vrb->set_user($this->env->usr1);
        return $vrb;
    }

    /**
     * @return verb e.g. for kilowatt times hour
     */
    function verb_times(): verb
    {
        $vrb = new verb(verbs::TIMES_ID, verbs::TIMES_NAME, verbs::TIMES);
        $vrb->set_user($this->env->usr1);
        return $vrb;
    }

    /**
     * @return verb that indicates a status change e.g. water can get warmer
     */
    function verb_can_get(): verb
    {
        return new verb(verbs::CAN_GET_ID, verbs::CAN_GET_NAME, verbs::CAN_GET);
    }

    /**
     * @return verb a standard verb with user null
     */
    function verb_with(): verb
    {
        $vrb = new verb(verbs::WITH_ID, verbs::WITH_NAME, verbs::WITH);
        $vrb->set_user($this->env->usr1);
        return $vrb;
    }

    /**
     * @return verb a standard verb with user null
     */
    function verb_can_be(): verb
    {
        return new verb(verbs::CAN_BE_ID, verbs::CAN_BE_NAME, verbs::CAN_BE);
    }

    function verb_has(): verb
    {
        return new verb(verbs::HAS_ID, verbs::HAS_NAME, verbs::HAS);
    }

    function verb_supports(): verb
    {
        return new verb(verbs::SUPPORTS_ID, verbs::SUPPORTS_NAME, verbs::SUPPORTS);
    }

    function verb_limits(): verb
    {
        return new verb(verbs::LIMITS_ID, verbs::LIMITS_NAME, verbs::LIMITS);
    }

    function verb_uses(): verb
    {
        return new verb(verbs::USES_ID, verbs::USES_NAME, verbs::USES);
    }

    /**
     * @return verb "is next main column after" that chains the main columns of a table
     */
    function verb_before(): verb
    {
        return new verb(verbs::BEFORE_ID, verbs::BEFORE_NAME, verbs::BEFORE);
    }

    /**
     * @return verb "is explaining column for" that places a column behind the column it explains
     */
    function verb_after(): verb
    {
        return new verb(verbs::AFTER_ID, verbs::AFTER_NAME, verbs::AFTER);
    }

    /**
     * @return verb "kind of" that assigns a sub kind to a category e.g. "potential loss"
     */
    function verb_kind_of(): verb
    {
        return new verb(verbs::KIND_OF_ID, verbs::KIND_OF_NAME, verbs::KIND_OF);
    }

    /**
     * @return verb "is follower of" that orders the items of a list e.g. the inputs of a calculator
     */
    function verb_follow(): verb
    {
        return new verb(verbs::FOLLOW_ID, verbs::FOLLOW_NAME, verbs::FOLLOW);
    }


    /*
     * list
     */

    /**
     * @return verb_list with a few verbs for unit testing
     */
    function list_short(): verb_list
    {
        $lst = new verb_list($this->env->usr1);
        $lst->add_verb($this->verb_is_full());
        $lst->add_verb(self::verb_part());
        $lst->add_verb($this->verb_measure());
        return $lst;
    }

    /**
     * @return verb_list with all system verbs e.g. to test the short, more and all list versions
     */
    function list_all(): verb_list
    {
        $lst = new verb_list($this->env->usr1);
        $lst->load_dummy();
        return $lst;
    }

    /**
     * the frontend verb type list filled like the request cache, e.g. to test the verb selector
     * @param user_message_ui $msg to report the api mapping problems of the frontend list
     * @return verbs_ui with all system verbs
     */
    function list_all_ui(user_message_ui $msg): verbs_ui
    {
        $lst = new verbs_ui();
        $lst->set_from_json_array(json_decode($this->list_all()->api_json(), true), $msg, verb_ui::class);
        return $lst;
    }

    /**
     * @return verb_list without any verb e.g. to test the empty api message
     */
    function list_empty(): verb_list
    {
        return new verb_list($this->env->usr1);
    }

    /**
     * @return verb_list with only the "is" verb e.g. to test a list with one entry
     */
    function list_one(): verb_list
    {
        $lst = new verb_list($this->env->usr1);
        $lst->add_verb($this->verb_is_full());
        return $lst;
    }


    /*
     * url
     */

    /**
     * the fields of the test verb as its edit form posts them unchanged, used by the change_verb workflow;
     * the object id, the '8'-prefixed opening values and the back target are added by the workflow
     *
     * @return array the edit form url parameters of the change workflow verb (see with_reverse)
     */
    static function edit_url(): array
    {
        return [
            url_var::NAME => verbs::TEST_ADD_NAME,
            url_var::REVERSE => verbs::TEST_ADD_REVERSE,
            url_var::NAME_IN_FORMULA => ''
        ];
    }


    /*
     * speed
     */

    /**
     * create a new verb e.g. for unit testing with a given type
     *
     * @return verb the created verb object
     */
    function random(): verb
    {
        global $sys;
        $vrb_id = rand(1, $sys->typ_lst->vrb->count());
        return $sys->typ_lst->vrb->get_by_id($vrb_id);
    }

}