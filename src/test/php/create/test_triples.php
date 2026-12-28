<?php

/*

    test/create/test_triples.php - create the test triple objects
    ----------------------------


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

include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::SHARED_CONST . 'impacts.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'chart_types.php';
include_once paths::SHARED_ENUM . 'table_orders.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'protection_types.php';
include_once paths::SHARED_TYPES . 'share_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'url_var.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::WORD . 'triple.php';
include_once html_paths::WORD . 'triple_list.php';
include_once test_paths::CREATE . 'test_const.php';
include_once test_paths::CREATE . 'test_verbs.php';
include_once test_paths::CONST . 'triple_names.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::UTILS . 'test_cleanup.php';
include_once test_paths::UTILS . 'test_lib.php';

use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\chart_types;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\word\triple as triple_ui;
use Zukunft\ZukunftCom\main\php\web\word\triple_list as triple_list_ui;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\utils\test_lib;

class test_triples extends test_objects
{

    /*
     * cleanup
     */

    /**
     * delete any remaining test triples for a clean test start
     */
    function cleanup(string $ts): void
    {
        global $db_con;

        parent::cleanup_objects($ts, triple_names::TEST_TRIPLES, new triple($this->env->usr1));

        // cleanup all triples that use a test verb
        new test_verbs($this->env)->cleanup_triples();

        // also clean up the words and verbs used for the triples
        $t_wrd = new test_words($this->env);
        $t_wrd->cleanup_without_created($ts);
        parent::cleanup_objects($ts, [triple_names::SYSTEM_TEST_ADD_AUTO], new verb());
    }


    /*
     * unit
     */

    /**
     * @return triple "mathematical constant" used for unit testing
     */
    function triple(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::MATH_CONST_ID, triple_names::MATH_CONST);
        $trp->description = triple_names::MATH_CONST_COM;
        $trp->set_from($t_wrd->word_const()->phrase());
        $trp->set_verb($t_vrb->verb_part());
        $trp->set_to($t_wrd->word()->phrase());
        $trp->set_type(phrase_types::MATH_CONST, new user_message($this->env->usr1));
        global $sys;
        $trp->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        return $trp;
    }

    /**
     * @param int $depth the number of triple levels e.g. 8
     * @return triple a triple whose from and to phrase is the triple one level below, down to the
     *                main test triple, like the nested concepts of an XBRL import
     */
    function triple_nested(int $depth): triple
    {
        $trp = $this->triple();
        for ($lvl = 1; $lvl < $depth; $lvl++) {
            $upper = $this->triple();
            $upper->set_from($trp->phrase());
            $upper->set_to($trp->phrase());
            $trp = $upper;
        }
        return $trp;
    }

    /**
     * @return triple "mathematical constant" used for unit testing
     */
    function triple_impact(): triple
    {
        $trp = $this->triple();
        $trp->impact = impacts::MAX;
        // the same weight as units.json sets for the db row of this triple, because the term
        // list unit test and the term list api read test share the fixture term_list.json,
        // so the in-memory twin and the db row must create the same api json
        $trp->weight = test_const::TRIPLE_WEIGHT;
        // ... and the same default view as assigned_views.json sets for the db row
        $trp->set_view_id(views::MATH_CONST_ID);
        return $trp;
    }

    /**
     * @return triple_ui the triple with the fractional weight for frontend unit testing
     *                   e.g. that the edit form shows the weight 0.5 and not an int-truncated 0
     */
    function triple_impact_ui(): triple_ui
    {
        return new triple_ui($this->triple_impact()->api_json());
    }

    /**
     * @return triple object where the most specific mandatory var is not set which is in case of a word the id and the name of the to phrase
     */
    function triple_incomplete(): triple
    {
        $t_wrd = new test_words($this->env);
        $trp = $this->triple();
        $trp->set_to($t_wrd->word_incomplete()->phrase());
        return $trp;
    }

    /**
     * TODO Prio 1
     * @return triple as it is returned at the moment via phrase list api, means without links
     */
    function triple_api(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::MATH_CONST_ID, triple_names::MATH_CONST);
        $trp->description = triple_names::MATH_CONST_COM;
        $trp->set_type(phrase_types::MATH_CONST, new user_message($this->env->usr1));
        global $sys;
        $trp->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        return $trp;
    }

    /**
     * @return triple with all fields set and a reserved test name for testing the db write function
     */
    function triple_filled_public(): triple
    {
        global $sys;
        $trp = $this->triple();
        $trp->name_given = triple_names::MATH_CONST_GIVEN;
        $trp->plural = triple_names::MATH_CONST_PLURAL;
        $trp->weight = 0.5;
        // the view with its name, because the export names the view
        $t_msk = new test_views($this->env);
        $trp->view = $t_msk->view_math();
        $trp->usage = triple_names::SYSTEM_TEST_ADD_USAGE;
        $trp->impact = impacts::MAX;
        $trp->exclude();
        $trp->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        return $trp;
    }

    /**
     * @return triple with all fields set and a reserved test name for testing the db write function
     */
    function triple_filled(): triple
    {
        global $sys;
        $trp = $this->triple_filled_public();
        $trp->set_share_id($sys->typ_lst->shr_typ->id(share_types::GROUP));
        return $trp;
    }

    /**
     * @return triple with all fields set and a reserved test name for testing the db write function
     */
    function triple_filled_included(): triple
    {
        $trp = $this->triple_filled();
        $trp->include();
        return $trp;
    }

    /**
     * @return triple with all fields set and a reserved test name for testing the db write function
     */
    function triple_filled_add_name(): triple
    {
        $t_wrd = new test_words($this->env);
        $trp = $this->triple_filled_included();
        $trp->id = 0;
        $trp->set_name(triple_names::SYSTEM_TEST_ADD);
        // overwrite the 'math const' given name of the filled base triple with the reserved test
        // given name so the workflow urls never carry seeded data
        $trp->name_given = triple_names::SYSTEM_TEST_ADD_GIVEN;
        $trp->plural = triple_names::SYSTEM_TEST_ADD_PLURAL;
        $trp->set_code_id(triple_names::SYSTEM_TEST_ADD_CODE_ID, new user_message($this->env->usr1));
        $trp->set_from($t_wrd->word_filled_add()->phrase());
        $trp->set_to($t_wrd->word_filled_add_to()->phrase());
        return $trp;
    }

    /**
     * @return triple "mathematical constant" with only the name set as it may be created by the import
     */
    function triple_name_only(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set_name(triple_names::MATH_CONST);
        return $trp;
    }

    /**
     * url array of the main test triple with the description updated
     *
     * @param int $id the database id of the changed triple, used as the '9'-prefixed back target id
     * @return array the edit form url parameters of the pending change
     */
    function change_description_url_array(int $id): array
    {
        $msg = new user_message_ui();
        // use the reserved test triple so the workflow url never carries seeded (e.g. math) data
        $trp = $this->triple_filled_add_name();
        $trp->description = 'a confirm change test description';
        $url_arr = test_mappers::object_to_url_array($trp, $msg);
        // back navigation is always a '9'-prefixed url var, never a standalone back field
        // (see docs/llm/state-and-messages.md), otherwise the url mapper reports the key as missing
        $url_arr[url_var::BACK . url_var::ID] = $id;
        return $url_arr;
    }


    /**
     * TODO Prio 2 use $t_trp->filled() as base object and a to_url function to create the array,
     *      which needs a change of the rule "A test url array is built from the url_var keys" of docs/llm/coding.md
     * the filled triple url posted by the edit form in the second change_triple round, mirroring
     * test_words::fill_url_array: the first round did not touch the weight or the phrase type, so the
     * fill round adds them; the '8'-prefixed opening db values are taken from the change url so the
     * confirm view shows no change for the already-set fields and only the two new ones
     *
     * @param int $id the database id of the triple the workflow runs on, used as the back target
     * @return array the edit form url with every field set plus the '8'-prefixed opening db values
     */
    function fill_url_array(int $id): array
    {
        $url_arr = $this->change_description_url_array($id);
        $url_arr[url_var::WEIGHT] = '1';
        $url_arr[url_var::PHRASE_TYPE] = phrase_types::NORMAL_ID;
        $url_arr[url_var::PRE . url_var::NAME] = $url_arr[url_var::NAME];
        $url_arr[url_var::PRE . url_var::DESCRIPTION] = $url_arr[url_var::DESCRIPTION];
        $url_arr[url_var::PRE . url_var::SHARE] = $url_arr[url_var::SHARE];
        $url_arr[url_var::PRE . url_var::PROTECTION] = $url_arr[url_var::PROTECTION];
        return $url_arr;
    }

    /**
     * TODO Prio 2 use to_url function of the triple object (or create the to_url function if it does not yet exist),
     *      which needs a change of the rule "A test url array is built from the url_var keys" of docs/llm/coding.md
     * the new triple fields posted by the add form on save and shown again in the confirm add view,
     * mirroring test_words::add_url_array; a triple is defined by its from phrase, verb and to phrase,
     * so those are posted instead of just a name (the reserved 'System Test Triple' name lets the
     * del_triple workflow load the added triple back)
     *
     * @return array the add form url parameters of the new triple
     */
    function add_url_array(): array
    {
        // the add form posts the phrase ids of the from and to phrases; only reserved test words are
        // used so the workflow never changes seeded data (e.g. the usage of the math words): the write
        // twin creates the two words before the workflows run, so their current db id is resolved by
        // name, and a read-only run (where the words are not written) falls back to the fixed test id;
        // two fresh test words have no triple between them in either direction, so the new triple
        // neither collides with an existing triple nor with its reverse (get_similar rejects a reverse)
        $trp = $this->triple_filled_add_name();
        $t_wrd = new test_words($this->env);
        return [
            url_var::PHRASE_FROM => $t_wrd->word_id_or_fixed(word_names::TEST_ADD, word_names::TEST_ADD_ID),
            url_var::VERB => $trp->get_verb_id(),
            url_var::PHRASE_TO => $t_wrd->word_id_or_fixed(word_names::TEST_ADD_TO, word_names::TEST_ADD_TO_ID),
            url_var::NAME => triple_names::SYSTEM_TEST_ADD,
            url_var::DESCRIPTION => triple_names::SYSTEM_TEST_ADD_COM,
            url_var::SHARE => share_types::PUBLIC_ID,
            url_var::PROTECTION => protection_types::NO_PROTECT_ID
        ];
    }

    /**
     * the invalid new triple posted by the add form on save when neither the from nor the to phrase is
     * entered, used by the add_triple_fail workflow to check that the frontend blocks a triple without a
     * from and a to phrase (see web/word/triple.php::input_valid); the name is kept so only the missing
     * phrases, not an empty name, trigger the warning
     *
     * @return array the add form url parameters of the new triple without the from, verb and to phrase
     */
    function add_missing_phrases_url_array(): array
    {
        $url_arr = $this->add_url_array();
        unset($url_arr[url_var::PHRASE_FROM]);
        unset($url_arr[url_var::VERB]);
        unset($url_arr[url_var::PHRASE_TO]);
        return $url_arr;
    }

    static function triple_add(phrase $wrd_from, verb $vrb, phrase $phr_to): triple
    {
        $trp = new triple(test_users::user_sys_test());
        $trp->set_name(triple_names::SYSTEM_TEST_ADD);
        $trp->set_from($wrd_from);
        $trp->set_verb($vrb);
        $trp->set_to($phr_to);
        return $trp;
    }

    static function triple_add_ui(): triple_ui
    {
        // link two reserved test words (with the fixed test ids) so the workflow urls built from this
        // factory never reference seeded data; use the same real verb as add_url_array, because a
        // change posted with the 'not set' verb would erase the verb of the created test triple
        $trp = self::triple_add(
            test_words::word_add()->phrase(), test_verbs::verb_part(), test_words::word_add_to()->phrase());
        return new triple_ui($trp->api_json());
    }

    /**
     * @return array the url of the empty add triple form with the 'not set' verb preselected
     */
    static function triple_new_url(): array
    {
        return [url_var::ID => 0, url_var::VERB => verbs::NOT_SET_ID];
    }

    /**
     * @return array the url of the added test triple, which links the two reserved test words
     */
    static function triple_add_url(): array
    {
        return [
            url_var::ID => 0,
            url_var::NAME => triple_names::SYSTEM_TEST_ADD,
            url_var::PHRASE_FROM => word_names::TEST_ADD_ID,
            url_var::VERB => verbs::PART_ID,
            url_var::PHRASE_TO => word_names::TEST_ADD_TO_ID,
        ];
    }

    /**
     * the test triple url with the current db ids of the from and to test words: a write run must post
     * the real word ids, because the backend cannot load the fixed test ids and would reject the save;
     * in a read-only run (where the words are not written) the fixed test ids are kept
     *
     * @return array the triple url parameters with the resolved from and to phrase ids
     */
    function triple_add_url_resolved(): array
    {
        $t_wrd = new test_words($this->env);
        $url_arr = self::triple_add_url();
        $url_arr[url_var::PHRASE_FROM]
            = $t_wrd->word_id_or_fixed(word_names::TEST_ADD, word_names::TEST_ADD_ID);
        $url_arr[url_var::PHRASE_TO]
            = $t_wrd->word_id_or_fixed(word_names::TEST_ADD_TO, word_names::TEST_ADD_TO_ID);
        return $url_arr;
    }

    /**
     * @return triple with all fields set and a reserved test name for testing the db write function
     */
    function triple_filled_add(phrase $wrd_from, verb $vrb, phrase $phr_to): triple
    {
        global $sys;
        $trp = $this->triple_add($wrd_from, $vrb, $phr_to);
        $trp->id = 0;
        $trp->include();
        $trp->set_name(triple_names::SYSTEM_TEST_ADD);
        $trp->set_code_id(triple_names::SYSTEM_TEST_ADD_CODE_ID, new user_message($this->env->usr1));
        $trp->weight = 0.5;
        $trp->set_view_id(views::MATH_CONST_ID);
        $trp->usage = triple_names::SYSTEM_TEST_ADD_USAGE;
        $trp->impact = triple_names::SYSTEM_TEST_ADD_IMPACT;
        $trp->set_share_id($sys->typ_lst->shr_typ->id(share_types::GROUP));
        $trp->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        return $trp;
    }

    /**
     * @return triple "mathematical constant" with only the link names set as it may be created by the import
     */
    function triple_link_only(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set_from($t_wrd->word_const()->phrase());
        $trp->set_verb($t_vrb->verb_part());
        $trp->set_to($t_wrd->word()->phrase());
        return $trp;
    }

    /**
     * @return triple "pi (unit symbol)" used for unit testing
     */
    function triple_pi(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::PI_SYMBOL_ID, triple_names::PI_SYMBOL_NAME);
        $trp->description = triple_names::PI_COM;
        $trp->set_from($t_wrd->word_pi_symbol()->phrase());
        $trp->set_verb($t_vrb->verb_alias());
        $trp->set_to($t_wrd->word_pi()->phrase());
        return $trp;
    }

    /**
     * @return triple "pi (math)" used for unit testing
     */
    function triple_pi_name(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::PI_ID, triple_names::PI_NAME);
        $trp->description = triple_names::PI_COM;
        $trp->set_from($t_wrd->word_pi()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($this->triple()->phrase());
        $trp->set_type(phrase_types::TRIPLE_HIDDEN, new user_message($this->env->usr1));
        return $trp;
    }

    /**
     * TODO Prio 1
     * @return triple pi as it is returned at the moment via phrase list api, means without links
     */
    function triple_pi_api(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::PI_ID, triple_names::PI_NAME);
        $trp->description = triple_names::PI_COM;
        $trp->set_type(phrase_types::TRIPLE_HIDDEN, new user_message($this->env->usr1));
        return $trp;
    }


    /*
     * si units
     */

    function second(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SECOND_ID, triple_names::SECOND);
        return $trp;
    }

    /**
     * @return triple hyperfine transition frequency of Cs for unit testing of source values
     */
    function transition_cs_133(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::TRANSITION_CS_ID, triple_names::TRANSITION_CS);
        $trp->set_from($t_trp->hyperfine_transition_frequency()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($this->cs_133()->phrase());
        return $trp;
    }

    /**
     * @return triple "Caesium-133" (Caesium kind of 133) used for unit testing
     */
    function cs_133(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CS_133_ID, triple_names::CS_133);
        $trp->description = triple_names::CS_133_COM;
        return $trp;
    }

    function hyperfine_transition_frequency(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_trp = new test_triples($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::TRANSITION_FREQUENCY_ID, triple_names::TRANSITION_FREQUENCY);
        $trp->set_from($t_trp->hyperfine_transition()->phrase());
        $trp->set_verb($t_vrb->verb_has());
        $trp->set_to($t_wrd->frequency()->phrase());
        return $trp;
    }

    function hyperfine_transition(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::HYPERFINE_TRANSITION_ID, triple_names::HYPERFINE_TRANSITION);
        $trp->set_from($t_wrd->transition()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($t_wrd->hyperfine()->phrase());
        return $trp;
    }

    /**
     * @return triple speed of light for unit testing of source values
     */
    function speed_of_light(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SPEED_OF_LIGHT_ID, triple_names::SPEED_OF_LIGHT);
        $trp->description = triple_names::SPEED_OF_LIGHT_COM;
        $trp->set_from($t_wrd->speed()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($t_wrd->light()->phrase());
        return $trp;
    }

    function meter_per_second(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::M_PER_S_ID, triple_names::M_PER_S);
        $trp->description = triple_names::M_PER_S_COM;
        $trp->set_from($t_wrd->metre()->phrase());
        $trp->set_verb($t_vrb->verb_per());
        $trp->set_to($t_wrd->second()->phrase());
        $trp->set_type(phrase_types::MEASURE, new user_message($this->env->usr1));
        return $trp;
    }

    function definition_year_1983(): triple
    {
        $t_trp = new test_triples($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::DEFINITION_YEAR_1983_ID, triple_names::DEFINITION_YEAR_1983);
        $trp->set_from($t_trp->year_1983()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_trp->definition_year()->phrase());
        $trp->set_type(phrase_types::INFO, new user_message($this->env->usr1));
        return $trp;
    }

    function definition_year_1967(): triple
    {
        $t_trp = new test_triples($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::DEFINITION_YEAR_1967_ID, triple_names::DEFINITION_YEAR_1967);
        $trp->set_from($t_trp->year_1967()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_trp->definition_year()->phrase());
        $trp->set_type(phrase_types::INFO, new user_message($this->env->usr1));
        return $trp;
    }

    function definition_year(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::DEFINITION_YEAR_ID, triple_names::DEFINITION_YEAR);
        $trp->set_from($t_wrd->word_year()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($t_wrd->definition()->phrase());
        return $trp;
    }

    function year_1983(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::YEAR_1983_ID, triple_names::YEAR_1983);
        $trp->set_from($t_wrd->word_1983()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_year()->phrase());
        return $trp;
    }

    function year_1967(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::YEAR_1967_ID, triple_names::YEAR_1967);
        $trp->set_from($t_wrd->word_1967()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_year()->phrase());
        return $trp;
    }

    /**
     * @return triple Global Warming Potential used for unit testing
     */
    function triple_global_warming(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GLOBAL_WARMING_ID, triple_names::GLOBAL_WARMING);
        $trp->set_from($t_wrd->word_global()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_warmer()->phrase());
        return $trp;
    }

    /**
     * @return triple Global Warming Potential used for unit testing
     */
    function triple_gwp(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GWP_ID, triple_names::GWP);
        $trp->set_from($this->triple_global_warming()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_potential()->phrase());
        return $trp;
    }

    /**
     * @return triple to select the system configuration
     */
    function triple_sys_config(): triple
    {
        $wrd = new triple($this->env->usr1);
        $wrd->set(triples::SYSTEM_CONFIG_ID, triples::SYSTEM_CONFIG);
        return $wrd;
    }

    /**
     * the database id is not set, because the id of a config triple depends on the import sequence
     * and the triple is only used to select a config value by name
     * @return triple to select the user without login in the config
     */
    function triple_ip_user(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set_name(triples::IP_USER);
        return $trp;
    }

    /**
     * the database id is not set, see triple_ip_user
     * @return triple to select the database change permissions in the config
     */
    function triple_database_change(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set_name(triples::DATABASE_CHANGE);
        return $trp;
    }

    /**
     * @return triple "Euler's number" (Euler name of number) used for unit testing
     *         and to test the handling of >'< in a triple name
     */
    function triple_euler_number(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::EULER_NUMBER_ID, triple_names::EULER_NUMBER);
        $trp->description = triple_names::EULER_NUMBER_COM;
        return $trp;
    }

    /**
     * @return triple "e (math const)" used for unit testing
     */
    function triple_e(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::E_ID, triple_names::E);
        $trp->description = triple_names::E_COM;
        $trp->set_from($this->triple_euler_number()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($this->triple()->phrase());
        $trp->set_type(phrase_types::TRIPLE_HIDDEN, new user_message($this->env->usr1));
        return $trp;
    }

    /**
     * @return triple "𝑒 (math)" that carries the e number value in the seeded database,
     *                like "Pi (math)" carries the pi value (see triple_pi_name)
     */
    function triple_e_name(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::E_NUM_ID, triple_names::E_NUM);
        $trp->description = triple_names::E_COM;
        $trp->set_from($this->triple_euler_number()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($this->triple()->phrase());
        $trp->set_type(phrase_types::TRIPLE_HIDDEN, new user_message($this->env->usr1));
        return $trp;
    }

    /**
     * @return triple to test the sql insert via function
     */
    function triple_add_by_func(user_message $msg): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $t_db = new test_db_load($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set_name(triple_names::SYSTEM_TEST_ADD_VIA_FUNC);
        $wrd_add_func = $t_db->load_word($msg, word_names::TEST_ADD_VIA_FUNC);
        $wrd_math = $t_db->load_word($msg, word_names::MATH);
        $trp->set_from($wrd_add_func->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($wrd_math->phrase());
        return $trp;
    }

    /**
     * @return triple "Zurich (city)" used for unit testing
     */
    function zh_city(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CITY_ZH_ID, triple_names::CITY_ZH_NAME);
        $trp->set_from($t_wrd->word_zh()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_city()->phrase());
        $trp->set_description(triple_names::CITY_ZH_COM);
        $trp->set_impact(impacts::HTP_ZH_CITY);
        return $trp;
    }

    /**
     * @return triple "Zurich (city)" with a low impact to test sort by impact
     */
    function zh_city_low_impact(): triple
    {
        $trp = $this->zh_city();
        $trp->set_impact(impacts::LOW);
        return $trp;
    }

    /**
     * @return triple "Zurich (canton)" used for unit testing
     */
    function zh_canton(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CANTON_ZURICH_ID, triple_names::CANTON_ZURICH_NAME);
        $trp->set_from($t_wrd->word_zh()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_canton()->phrase());
        $trp->set_description(triple_names::CANTON_ZURICH_COM);
        $trp->set_impact(impacts::HTP_ZH_CANTON);
        return $trp;
    }

    /**
     * @return triple "Zurich (canton)" with a medium impact to test sort by impact
     */
    function zh_canton_low_impact(): triple
    {
        $trp = $this->zh_canton();
        $trp->set_impact(impacts::MEDIUM);
        return $trp;
    }

    /**
     * @return triple "Zurich Insurance" (Zurich is a company) used for unit testing
     */
    function company_zurich(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COMPANY_ZURICH_ID, triple_names::COMPANY_ZURICH);
        $trp->set_from($t_wrd->word_zh()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_company()->phrase());
        $trp->set_impact(impacts::HTP_ZH_COMPANY);
        return $trp;
    }

    /**
     * @return triple "Zurich Insurance" with a high impact
     */
    function company_zurich_high_impact(): triple
    {
        $trp = $this->company_zurich();
        $trp->set_impact(impacts::HIGH);
        return $trp;
    }

    /**
     * @return triple "Zurich Insurance" as a stock with the market capitalisation as impact
     */
    function company_zurich_market_cap(): triple
    {
        $trp = $this->company_zurich();
        $trp->set_impact(impacts::MARKET_CAP_ZURICH_INSURANCE);
        return $trp;
    }

    /**
     * @return triple "ABB (company)" as a stock with the market capitalisation as impact
     */
    function abb_company(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COMPANY_ABB_ID, triple_names::COMPANY_ABB);
        $trp->set_from($t_wrd->word_abb()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_company()->phrase());
        $trp->set_impact(impacts::MARKET_CAP_ABB);
        return $trp;
    }

    /**
     * @return triple "Vestas SA" as a stock with the market capitalisation as impact
     */
    function vestas_company(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COMPANY_VESTAS_ID, triple_names::COMPANY_VESTAS);
        $trp->set_from($t_wrd->word_vestas()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_company()->phrase());
        $trp->set_impact(impacts::MARKET_CAP_VESTAS);
        return $trp;
    }

    /**
     * @return triple "US dollar" (dollar kind of US) used for unit testing;
     *         the currency is a triple since the split of the multi-word words
     */
    function us_dollar(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::US_DOLLAR_ID, triple_names::US_DOLLAR_NAME);
        $trp->description = triple_names::US_DOLLAR_COM;
        return $trp;
    }

    /**
     * @return triple the spelling variant "U.S. dollar" used as an alias of "US dollar"
     */
    function u_s_dollar(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::U_S_DOLLAR_ID, triple_names::U_S_DOLLAR_NAME);
        $trp->description = triple_names::US_DOLLAR_COM;
        return $trp;
    }

    /**
     * @return triple_ui the "Swiss franc" triple for frontend unit testing (e.g. as the
     *                   symbol target a CHF page-title category subtitle links to);
     *                   the *_ui suffix marks this as a frontend/UI factory per the
     *                   naming rule in docs/llm/coding.md
     */
    function swiss_franc_ui(): triple_ui
    {
        return new triple_ui($this->swiss_franc()->api_json());
    }

    /**
     * @return triple_ui "Swiss franc" with the related symbol and category phrases as loaded
     *                   with the triple from the backend e.g. to test the related phrases
     *                   shown on the default phrase page
     */
    function swiss_franc_related_ui(): triple_ui
    {
        $t_phr = new test_phrases($this->env);
        $trp = $this->swiss_franc_ui();
        $trp->phr_lst = $t_phr->list_swiss_franc_related_ui();
        return $trp;
    }

    /**
     * the frontend triple of a page request, which unlike a list entry carries the from, verb
     * and to phrases with their names, because the page links each part; a bare api_json sends
     * the from side as an id only, which arrives nameless at the frontend
     * (see web/word/triple::load_by_id_with_related)
     *
     * @param triple $trp the backend triple that the page is about
     * @return triple_ui the page object as the frontend receives it
     */
    private function page_ui(triple $trp): triple_ui
    {
        return new triple_ui($trp->api_json([api_types::INCL_PHRASES]));
    }

    /**
     * @return triple_ui the "global problem" page phrase of the global issues table, whose
     *         from side "problem" heads the row column of that table
     */
    function global_problem_ui(): triple_ui
    {
        return $this->page_ui($this->global_problem());
    }

    /**
     * @return triple_ui the "global warming" row phrase of the global issues table
     */
    function global_warming_ui(): triple_ui
    {
        return $this->page_ui($this->global_warming());
    }

    /**
     * @return triple_ui the "global warming reason" page phrase of the reasons table, whose
     *         from side "reason" heads the row column of that table
     */
    function global_warming_reason_ui(): triple_ui
    {
        return $this->page_ui($this->global_warming_reason());
    }

    /**
     * @return triple_ui the "global warming solution" page phrase of the solutions table, whose
     *         from side "solution" heads the row column of that table
     */
    function global_warming_solution_ui(): triple_ui
    {
        return $this->page_ui($this->global_warming_solution());
    }

    /**
     * @return triple_ui the "city of Zurich" page phrase of the related values table
     */
    function zh_city_ui(): triple_ui
    {
        return $this->page_ui($this->zh_city());
    }

    /**
     * @return triple_ui the "Bern (city)" triple for frontend unit testing e.g. as a page phrase
     *         without calculator triples
     */
    function triple_bern_ui(): triple_ui
    {
        return $this->page_ui($this->triple_bern());
    }

    /**
     * @return triple_ui the "Geneva (city)" triple for frontend unit testing e.g. of the wikipedia refresh
     */
    function triple_ge_ui(): triple_ui
    {
        return $this->page_ui($this->triple_ge());
    }

    /**
     * @return triple_ui the "US dollar" triple for frontend unit testing
     */
    function us_dollar_ui(): triple_ui
    {
        return new triple_ui($this->us_dollar()->api_json());
    }

    /**
     * @return triple_ui "US dollar" with the related alias, symbol and category phrases as loaded
     *                   with the triple from the backend e.g. to test the alias and symbol lines
     *                   shown on the default phrase page
     */
    function us_dollar_related_ui(): triple_ui
    {
        $t_phr = new test_phrases($this->env);
        $trp = $this->us_dollar_ui();
        $trp->phr_lst = $t_phr->list_us_dollar_related_ui();
        return $trp;
    }

    /**
     * @return triple "Swiss franc" (franc kind of Swiss) used for unit testing;
     *         the currency is a triple since the split of the multi-word words
     */
    function swiss_franc(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SWISS_FRANC_ID, triple_names::SWISS_FRANC);
        $trp->description = triple_names::SWISS_FRANC_COM;
        return $trp;
    }

    /**
     * @return triple "x is symbol for factor" of scaling.json, which defines the symbol that is
     *                shown behind a number with a factor phrase (see phrase::number_symbol)
     */
    function factor_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::FACTOR_SYMBOL_ID, triple_names::FACTOR_SYMBOL);
        $trp->set_from($t_wrd->word_factor_symbol()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($t_wrd->word_factor()->phrase());
        return $trp;
    }

    /**
     * @return triple "% is symbol for percent" of scaling.json, which defines the symbol that is
     *                shown behind a percent number (see sandbox_value::percent_symbol)
     */
    function percent_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::PERCENT_SYMBOL_ID, triple_names::PERCENT_SYMBOL);
        $trp->set_from($t_wrd->word_percent_symbol()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($t_wrd->word_percent()->phrase());
        return $trp;
    }

    /**
     * @return triple "percent HTP" (percent of HTP) of the start page problem files, the one
     *                percent phrase of a loss share of the happy time points
     */
    function percent_htp(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::PERCENT_HTP_ID, triple_names::PERCENT_HTP);
        $trp->set_from($t_wrd->word_percent()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($t_wrd->word_htp()->phrase());
        $trp->set_type(phrase_types::PERCENT, new user_message($this->env->usr1));
        return $trp;
    }

    /**
     * @return triple "share (ratio)" of pv_lifetime_balance.json, a percent unit that a field
     *                shows by its symbol "share" (see ui_list::unit_name)
     */
    function share_ratio(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SHARE_RATIO_ID, triple_names::SHARE_RATIO);
        $trp->set_from($t_wrd->word_share()->phrase());
        $trp->set_verb($t_vrb->verb_must_be_one_of());
        $trp->set_to($t_wrd->word_ratio()->phrase());
        $trp->set_type(phrase_types::PERCENT, new user_message($this->env->usr1));
        return $trp;
    }

    /**
     * @return triple "share is symbol for share (ratio)", the symbol of the share unit
     */
    function share_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SHARE_SYMBOL_ID, triple_names::SHARE_SYMBOL);
        $trp->set_from($t_wrd->word_share()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($this->share_ratio()->phrase());
        return $trp;
    }

    /**
     * @return triple "mio is symbol for million" used to test that a symbol shows the
     *         description of the word it stands for as its tooltip
     */
    function mio_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::MIO_SYMBOL_ID, triple_names::MIO_SYMBOL);
        $trp->set_from($t_wrd->word_mio_symbol()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($t_wrd->word_million()->phrase());
        return $trp;
    }

    /**
     * @return triple "m is symbol for million", the second symbol of million next to "mio"
     */
    function m_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::M_SYMBOL_ID, triple_names::M_SYMBOL);
        $trp->set_from($t_wrd->word_m_symbol()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($t_wrd->word_million()->phrase());
        return $trp;
    }

    /**
     * @return triple "€ is symbol for Euro", the symbol shown behind a number in euro
     */
    function euro_sign_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::EURO_SIGN_SYMBOL_ID, triple_names::EURO_SIGN_SYMBOL);
        $trp->set_from($t_wrd->word_euro_sign()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($t_wrd->euro()->phrase());
        return $trp;
    }

    /**
     * @return triple "CHF is symbol for Swiss franc" used for unit testing the
     *         page-title category subtitle for SYMBOL-typed related entries
     */
    function symbol_chf(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CHF_SYMBOL_ID, triple_names::CHF_SYMBOL);
        $trp->set_from($t_wrd->word_chf()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($this->swiss_franc()->phrase());
        $trp->set_impact(impacts::SYMBOL_CHF);
        return $trp;
    }

    /**
     * @return triple "Swiss franc is a currency" used for unit testing word::similar
     */
    function swiss_franc_currency(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SWISS_FRANC_CURRENCY_ID, triple_names::SWISS_FRANC_CURRENCY);
        $trp->set_from($this->swiss_franc()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->currency()->phrase());
        $trp->set_impact(impacts::CURRENCY_CHF);
        return $trp;
    }

    /**
     * @return triple "Euro is a currency" used for unit testing word::similar
     */
    function euro_currency(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::EURO_CURRENCY_ID, triple_names::EURO_CURRENCY);
        $trp->set_from($t_wrd->euro()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->currency()->phrase());
        $trp->set_impact(impacts::CURRENCY_EURO);
        return $trp;
    }

    /**
     * @return triple "EUR is symbol for Euro" - the euro equivalent of symbol_usd
     */
    function eur_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::EUR_SYMBOL_ID, triple_names::EUR_SYMBOL);
        $trp->set_from($t_wrd->word_eur()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($t_wrd->euro()->phrase());
        $trp->set_impact(impacts::SYMBOL_EUR);
        return $trp;
    }

    /**
     * @return triple "€ is alias of Euro" - the euro equivalent of alias_dollar
     */
    function euro_sign_alias(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::EURO_SIGN_ALIAS_ID, triple_names::EURO_SIGN_ALIAS);
        $trp->set_from($t_wrd->word_euro_sign()->phrase());
        $trp->set_verb($t_vrb->verb_alias());
        $trp->set_to($t_wrd->euro()->phrase());
        $trp->set_impact(impacts::ALIAS_EURO);
        return $trp;
    }

    /**
     * @return triple "in EUR" - the euro equivalent of in_usd
     */
    function in_eur(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::IN_EUR_ID, triple_names::IN_EUR);
        $trp->set_from($t_wrd->word_eur()->phrase());
        $trp->set_verb($t_vrb->verb_in());
        $trp->set_to($t_wrd->euro()->phrase());
        $trp->set_impact(impacts::IN_EUR);
        return $trp;
    }

    /**
     * @return triple "$ is alias of US dollar" used for unit testing the alias display
     */
    function alias_dollar(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::DOLLAR_ALIAS_ID, triple_names::DOLLAR_ALIAS);
        $trp->set_from($t_wrd->word_dollar()->phrase());
        $trp->set_verb($t_vrb->verb_alias());
        $trp->set_to($this->us_dollar()->phrase());
        $trp->set_impact(impacts::ALIAS_DOLLAR);
        return $trp;
    }

    /**
     * @return triple "U.S. dollar is alias of US dollar" used for unit testing the alias display
     */
    function alias_u_s_dollar(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::U_S_DOLLAR_ALIAS_ID, triple_names::U_S_DOLLAR_ALIAS);
        $trp->set_from($this->u_s_dollar()->phrase());
        $trp->set_verb($t_vrb->verb_alias());
        $trp->set_to($this->us_dollar()->phrase());
        $trp->set_impact(impacts::ALIAS_U_S_DOLLAR);
        return $trp;
    }

    /**
     * @return triple "USD is symbol for US dollar" used for unit testing the symbol display
     */
    function symbol_usd(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::USD_SYMBOL_ID, triple_names::USD_SYMBOL);
        $trp->set_from($t_wrd->word_usd()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($this->us_dollar()->phrase());
        $trp->set_impact(impacts::SYMBOL_USD);
        return $trp;
    }

    /**
     * @return triple "in USD" used for unit testing the related phrases that are not an alias or symbol
     */
    function in_usd(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::IN_USD_ID, triple_names::IN_USD);
        $trp->set_from($t_wrd->word_usd()->phrase());
        $trp->set_verb($t_vrb->verb_in());
        $trp->set_to($this->us_dollar()->phrase());
        $trp->set_impact(impacts::IN_USD);
        return $trp;
    }

    /**
     * @return triple "USD is a currency" used for unit testing word::similar
     */
    function usd_currency(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::US_DOLLAR_CURRENCY_ID, triple_names::US_DOLLAR_CURRENCY);
        $trp->set_from($this->us_dollar()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->currency()->phrase());
        $trp->set_impact(impacts::CURRENCY_USD);
        return $trp;
    }

    /**
     * @return triple "Bern (city)" used for unit testing
     */
    function triple_bern(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CITY_BE_ID, triple_names::CITY_BE);
        $trp->set_from($t_wrd->word_bern()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_city()->phrase());
        return $trp;
    }

    /**
     * @return triple "Geneva (city)" used for unit testing
     */
    function triple_ge(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CITY_GE_ID, triple_names::CITY_GE);
        $trp->set_from($t_wrd->word_ge()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_city()->phrase());
        return $trp;
    }

    /**
     * @return triple "global problem" used for start view unit testing
     */
    function global_problem(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GLOBAL_PROBLEM_ID, triple_names::GLOBAL_PROBLEM);
        $trp->set_code_id_db(triples::GLOBAL_PROBLEM_CODE_ID);
        $trp->set_from($t_wrd->word_problem()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($t_wrd->word_global()->phrase());
        return $trp;
    }

    /**
     * @return triple "global warming" used for start view unit testing
     */
    function global_warming(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GLOBAL_WARMING_ID, triple_names::GLOBAL_WARMING);
        $trp->description = triple_names::GLOBAL_WARMING_COM;
        $trp->set_from($t_wrd->word_climate()->phrase());
        $trp->set_verb($t_vrb->verb_can_get());
        $trp->set_to($t_wrd->word_warmer()->phrase());
        return $trp;
    }

    /**
     * @return triple that "global warming" "is a" "global problem" used for start view unit testing
     */
    function global_warming_problem(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GLOBAL_WARMING_PROBLEM_ID);
        $trp->set_from($this->global_warming()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($this->global_problem()->phrase());
        return $trp;
    }

    /**
     * @return triple that "global warming potential" "is a" "global warming" used for start view unit testing
     */
    function global_warming_potential(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GWP_ID);
        $trp->set_name(triple_names::GWP);
        $trp->set_from($this->global_warming()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_potential()->phrase());
        return $trp;
    }

    /**
     * @return triple that "populism" "is a" "global problem" used for start view unit testing
     */
    function populism_problem(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::POPULISM_PROBLEM_ID);
        $trp->set_from($t_wrd->word_populism()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($this->global_problem()->phrase());
        return $trp;
    }

    /**
     * @return triple that "poverty" "is a" "global problem" used for start view unit testing
     */
    function poverty_problem(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::POVERTY_PROBLEM_ID);
        $trp->set_from($t_wrd->word_poverty()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($this->global_problem()->phrase());
        return $trp;
    }

    /**
     * the links of the problems beside the first five to "global problem", so that the start
     * page can show every problem of solution_prio.json
     *
     * @return array the triples that "<problem>" "is a" "global problem"
     */
    function other_problem_links(): array
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $links = [
            [triple_names::DISINFORMATION_PROBLEM_ID, $t_wrd->word_disinformation()->phrase()],
            [triple_names::WEALTH_CONCENTRATION_PROBLEM_ID, $this->wealth_concentration()->phrase()],
            [triple_names::MARKET_POWER_PROBLEM_ID, $this->market_power()->phrase()],
            [triple_names::BIASED_INFORMATION_PROBLEM_ID, $this->biased_information()->phrase()],
            [triple_names::CITIZEN_PARTICIPATION_PROBLEM_ID, $this->citizen_participation()->phrase()],
            [triple_names::GDP_MISMEASUREMENT_PROBLEM_ID, $this->gdp_mismeasurement()->phrase()],
            [triple_names::PROPRIETARY_SOFTWARE_PROBLEM_ID, $this->proprietary_software()->phrase()],
            [triple_names::BLACK_BOX_AI_PROBLEM_ID, $this->black_box_ai()->phrase()],
        ];
        $result = [];
        foreach ($links as [$id, $problem]) {
            $trp = new triple($this->env->usr1);
            $trp->set($id);
            $trp->set_from($problem);
            $trp->set_verb($t_vrb->verb_is());
            $trp->set_to($this->global_problem()->phrase());
            $result[] = $trp;
        }
        return $result;
    }

    /**
     * @return triple "major column (system)" - the tier of the columns shown on every screen
     */
    function column_major(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_COLUMN_MAJOR_ID, triple_names::SYSTEM_COLUMN_MAJOR);
        $trp->set_code_id_db(triples::SYSTEM_COLUMN_MAJOR_CODE_ID);
        return $trp;
    }

    /**
     * @return triple "number with limits" - the field type of a number input (process_catch_fields.json)
     */
    function field_number_with_limits(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::FIELD_NUMBER_WITH_LIMITS_ID, triple_names::FIELD_NUMBER_WITH_LIMITS);
        return $trp;
    }

    /**
     * @return triple "phrase selector" - the field type of a selection of one phrase
     */
    function field_phrase_selector_type(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::FIELD_PHRASE_SELECTOR_TYPE_ID, triple_names::FIELD_PHRASE_SELECTOR_TYPE);
        return $trp;
    }

    /**
     * @return triple "field limit down" - the property phrase of the lowest number of a field
     */
    function field_limit_down(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::FIELD_LIMIT_DOWN_ID, triple_names::FIELD_LIMIT_DOWN);
        return $trp;
    }

    /**
     * @return triple "field step" - the property phrase of the increment of a field
     */
    function field_step(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::FIELD_STEP_ID, triple_names::FIELD_STEP);
        return $trp;
    }

    /**
     * @return triple "inhabitant can be number with limits" - the inhabitants as a number input
     */
    function field_inhabitants(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::FIELD_INHABITANTS_ID, triple_names::FIELD_INHABITANTS);
        $trp->set_from($t_wrd->word_inhabitant()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->field_number_with_limits()->phrase());
        return $trp;
    }

    /**
     * @return triple "city can be phrase selector" - the city as a selection of one of the cities with a value
     */
    function field_city(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::FIELD_CITY_ID, triple_names::FIELD_CITY);
        $trp->set_from($t_wrd->word_city()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->field_phrase_selector_type()->phrase());
        return $trp;
    }

    /**
     * @return triple "field value phrases" - the property phrase of the phrases of the value of a field
     */
    function field_value_phrases(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::FIELD_VALUE_PHRASES_ID, triple_names::FIELD_VALUE_PHRASES);
        return $trp;
    }

    /**
     * @return triple "inhabitants input year" - the inhabitants are entered for the year 2019
     */
    function inhabitants_input_year(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::INHABITANTS_INPUT_YEAR_ID, triple_names::INHABITANTS_INPUT_YEAR);
        $trp->set_from($t_wrd->word_inhabitant()->phrase());
        $trp->set_verb($t_vrb->verb_has());
        $trp->set_to($t_wrd->word_2019()->phrase());
        return $trp;
    }

    /**
     * @return triple "inhabitants field value phrase" - the year 2019 is a field value phrase of the inhabitants field
     */
    function inhabitants_field_value_phrase(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::INHABITANTS_FIELD_VALUE_PHRASE_ID, triple_names::INHABITANTS_FIELD_VALUE_PHRASE);
        $trp->set_from($this->inhabitants_input_year()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->field_value_phrases()->phrase());
        return $trp;
    }

    /**
     * @return triple "Zurich uses Bern" - the option of the city selector that the page phrase Zurich uses
     */
    function zh_uses_bern(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::ZH_USES_BERN_ID, triple_names::ZH_USES_BERN);
        $trp->set_from($t_wrd->word_zh()->phrase());
        $trp->set_verb($t_vrb->verb_uses());
        $trp->set_to($t_wrd->word_bern()->phrase());
        return $trp;
    }

    /**
     * the calculator of the reader test (docs/llm/new_view_sample_pv_balance.md rule 6 to 8):
     * Zurich has the inputs inhabitants, canton (follower of inhabitants) and 2019 (no order) and
     * the row group city with the rows Bern (city), built from the group phrase, and inhabitants
     * (follower of Bern) filtered by canton, which is a highlight with the side result 2020;
     * the inhabitants have a general label and hint, the canton a general and an item label
     *
     * @return triple[] the keywords and the calculator triples
     */
    function calculator_zh(): array
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $has = $t_vrb->verb_has();
        $zh = $t_wrd->word_zh()->phrase();
        $inhabitant = $t_wrd->word_inhabitant()->phrase();
        $canton = $t_wrd->word_canton()->phrase();
        $id = triple_names::CALC_FIRST_ID;
        $kw = [];
        foreach ([triples::CALCULATOR_LABEL, triples::CALCULATOR_HINT, triples::CALCULATOR_INPUT,
                     triples::CALCULATOR_ROW_GROUP, triples::CALCULATOR_HIGHLIGHT] as $name) {
            $kw[$name] = new triple($this->env->usr1);
            $kw[$name]->set($id--, $name);
        }
        $inputs = $this->calc_triple($id, triple_names::CALC_ZH_INPUTS, $zh, $has, $kw[triples::CALCULATOR_INPUT]);
        $in_inh = $this->calc_triple($id, triple_names::CALC_ZH_INPUT_INHABITANTS, $inputs->phrase(), $has, $inhabitant);
        $in_canton = $this->calc_triple($id, triple_names::CALC_ZH_INPUT_CANTON, $inputs->phrase(), $has, $canton);
        $groups = $this->calc_triple($id, 'Zurich row groups', $zh, $has, $kw[triples::CALCULATOR_ROW_GROUP]);
        $rows = $this->calc_triple($id, 'Zurich rows city', $groups->phrase(), $has, $t_wrd->word_city()->phrase());
        $row_be = $this->calc_triple($id, triple_names::CALC_ZH_ROW_BE, $rows->phrase(), $has, $this->triple_bern()->phrase());
        $row_inh = $this->calc_triple($id, triple_names::CALC_ZH_ROW_INHABITANTS, $rows->phrase(), $has, $inhabitant);
        return [
            ...array_values($kw), $inputs, $in_inh, $in_canton, $groups, $rows, $row_be, $row_inh,
            $this->calc_triple($id, 'Zurich label', $zh, $has, $kw[triples::CALCULATOR_LABEL], triple_names::CALC_ZH_LABEL_COM),
            $this->calc_triple($id, 'Zurich hint', $zh, $has, $kw[triples::CALCULATOR_HINT], triple_names::CALC_ZH_HINT_COM),
            $this->calc_triple($id, triple_names::CALC_ZH_INPUT_YEAR, $inputs->phrase(), $has, $t_wrd->word_2019()->phrase()),
            $this->calc_triple($id, 'Zurich input canton order', $in_canton->phrase(), $t_vrb->verb_follow(), $in_inh->phrase()),
            $this->calc_triple($id, 'Zurich input canton label', $in_canton->phrase(), $has, $kw[triples::CALCULATOR_LABEL], triple_names::CALC_ZH_INPUT_CANTON_LABEL_COM),
            $this->calc_triple($id, 'inhabitants label', $inhabitant, $has, $kw[triples::CALCULATOR_LABEL], triple_names::CALC_INHABITANTS_LABEL_COM),
            $this->calc_triple($id, 'inhabitants hint', $inhabitant, $has, $kw[triples::CALCULATOR_HINT], triple_names::CALC_INHABITANTS_HINT_COM),
            $this->calc_triple($id, 'canton label', $canton, $has, $kw[triples::CALCULATOR_LABEL], triple_names::CALC_CANTON_LABEL_COM),
            $this->calc_triple($id, 'canton highlight', $canton, $has, $kw[triples::CALCULATOR_HIGHLIGHT]),
            $this->calc_triple($id, 'canton side result', $canton, $has, $t_wrd->word_2020()->phrase()),
            $this->calc_triple($id, 'Zurich row inhabitants filter', $row_inh->phrase(), $t_vrb->verb_with(), $canton),
            $this->calc_triple($id, 'Zurich row inhabitants order', $row_inh->phrase(), $t_vrb->verb_follow(), $row_be->phrase()),
        ];
    }

    /**
     * the triples that the calculator input test adds to the reader test (calculator_zh): the
     * canton is a phrase selector, whose only option is its side result 2020, which the page
     * phrase Zurich (city) uses, and the inhabitants are also the only assumption of Zurich
     *
     * @return triple[] the field, the selection and the assumption triples
     */
    function calculator_zh_input(): array
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $has = $t_vrb->verb_has();
        $zh = $t_wrd->word_zh()->phrase();
        $id = triple_names::CALC_INPUT_FIRST_ID;
        $trp_kw = new triple($this->env->usr1);
        $trp_kw->set($id--, triples::CALCULATOR_ASSUMPTION);
        $assumptions = $this->calc_triple($id, 'Zurich assumptions', $zh, $has, $trp_kw);
        return [
            $trp_kw, $assumptions,
            $this->calc_triple($id, triple_names::CALC_ZH_ASSUMPTION_INHABITANTS, $assumptions->phrase(), $has, $t_wrd->word_inhabitant()->phrase()),
            $this->calc_triple($id, 'field canton', $t_wrd->word_canton()->phrase(), $t_vrb->verb_can_be(), $this->field_phrase_selector_type()),
            $this->calc_triple($id, 'Zurich (city) uses 2020', $this->zh_city()->phrase(), $t_vrb->verb_uses(), $t_wrd->word_2020()->phrase()),
        ];
    }

    /**
     * @return triple[] the keyword, the download button of the inputs with its label and its hint that the button test adds to the calculator input test
     */
    function calculator_zh_button(): array
    {
        $has = new test_verbs($this->env)->verb_has();
        $id = triple_names::CALC_BUTTON_FIRST_ID;
        $kw = new triple($this->env->usr1);
        $kw->set($id--, triples::CALCULATOR_DOWNLOAD);
        $lbl = new triple($this->env->usr1);
        $lbl->set($id--, triples::CALCULATOR_LABEL);
        $grp = null;
        $hint = null;
        foreach ($this->calculator_zh() as $trp) {
            if ($trp->get_to()?->name() == triples::CALCULATOR_INPUT) {
                $grp = $trp;
            }
            if ($trp->name() == triples::CALCULATOR_HINT) {
                $hint = $trp;
            }
        }
        $btn = $this->calc_triple($id, 'Zurich inputs download', $grp->phrase(), $has, $kw);
        $result = [$kw, $btn, $this->calc_triple($id, 'Zurich inputs download label', $btn->phrase(), $has, $lbl, triple_names::CALC_BUTTON_COM)];
        $hint_id = triple_names::CALC_BUTTON_HINT_ID;
        $result[] = $this->calc_triple($hint_id, 'Zurich inputs download hint', $btn->phrase(), $has, $hint, triple_names::CALC_BUTTON_HINT_COM);
        $case_id = triple_names::CALC_CASE_FIRST_ID;
        $kw = new triple($this->env->usr1);
        $kw->set($case_id--, triples::CALCULATOR_CASE);
        return [...$result, $kw, $this->calc_triple($case_id, 'Zurich inputs case', $grp->phrase(), $has, $kw)];
    }

    /**
     * the unit settings of the unit place test: the page shows the units short, the input group in the first
     * cell, and a row of the group in the row, in long form and as a link, which win over the group and the page
     *
     * @return array the unit keywords, the row and the triples to the keywords
     */
    function calculator_zh_unit(): array
    {
        $has = new test_verbs($this->env)->verb_has();
        $id = triple_names::CALC_UNIT_FIRST_ID;
        $kw = [];
        foreach ([triples::CALCULATOR_UNIT_SHORT, triples::CALCULATOR_UNIT_IN_FIRST_CELL, triples::CALCULATOR_UNIT_IN_ROW,
                     triples::CALCULATOR_UNIT_LONG, triples::CALCULATOR_UNIT_LINK] as $name) {
            $kw[$name] = new triple($this->env->usr1);
            $kw[$name]->set($id--, $name);
        }
        $grp = null;
        foreach ($this->calculator_zh() as $trp) {
            if ($trp->get_to()?->name() == triples::CALCULATOR_INPUT) {
                $grp = $trp;
            }
        }
        $row = new triple($this->env->usr1);
        $row->set($id--, triple_names::CALC_UNIT_ROW);
        $page = $this->zh_city()->phrase();
        return [...array_values($kw), $row,
            $this->calc_triple($id, 'Zurich unit short', $page, $has, $kw[triples::CALCULATOR_UNIT_SHORT]),
            $this->calc_triple($id, 'Zurich inputs unit in first cell', $grp->phrase(), $has, $kw[triples::CALCULATOR_UNIT_IN_FIRST_CELL]),
            $this->calc_triple($id, 'Zurich unit row in row', $row->phrase(), $has, $kw[triples::CALCULATOR_UNIT_IN_ROW]),
            $this->calc_triple($id, 'Zurich unit row long', $row->phrase(), $has, $kw[triples::CALCULATOR_UNIT_LONG]),
            $this->calc_triple($id, 'Zurich unit row link', $row->phrase(), $has, $kw[triples::CALCULATOR_UNIT_LINK])];
    }

    /**
     * the page for a decision that the test adds to the calculation result test: a lead text, two
     * supporting and one limiting argument, a preset, a slider of the inhabitants, the verdict of the
     * inhabitants with the year 2019 as threshold and its meter, a cell and a difference column and a
     * sensitivity table, and a page that is the case Bern of Zurich
     *
     * @return triple[] the keywords and the triples
     */
    function calculator_zh_decision(): array
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $has = $t_vrb->verb_has();
        $with = $t_vrb->verb_with();
        $follow = $t_vrb->verb_follow();
        $zh = $t_wrd->word_zh()->phrase();
        $be = $t_wrd->word_bern()->phrase();
        $ge = $t_wrd->word_ge()->phrase();
        $inhab = $t_wrd->word_inhabitant()->phrase();
        $y2019 = $t_wrd->word_2019()->phrase();
        $y2020 = $t_wrd->word_2020()->phrase();
        $calc = [];
        foreach ([...$this->calculator_zh(), ...$this->calculator_zh_result()] as $trp) {
            $calc[$trp->name()] = $trp;
        }
        $lbl = $calc[triples::CALCULATOR_LABEL];
        $hint = $calc[triples::CALCULATOR_HINT];
        $id = triple_names::CALC_DECISION_FIRST_ID;
        $kw = [];
        foreach ([triples::CALCULATOR_MORE, triples::CALCULATOR_ARGUMENT, triples::CALCULATOR_PRESET, triples::CALCULATOR_SLIDER,
                     triples::CALCULATOR_VERDICT, triples::CALCULATOR_SCALE, triples::CALCULATOR_NOTE, triples::CALCULATOR_CELL,
                     triples::CALCULATOR_DIFFERENCE, triples::CALCULATOR_SENSITIVITY, triples::FIELD_LIMIT_UP] as $name) {
            $kw[$name] = new triple($this->env->usr1);
            $kw[$name]->set($id--, $name);
        }
        // by a short key, so that one named list holds the triples of this large fixture
        $add = function (string $key, string $name, phrase $from, verb $vrb, triple|phrase $to, string $com = '') use (&$id, &$kw) {
            $kw[$key] = $this->calc_triple($id, $name, $from, $vrb, $to, $com);
        };
        $add('args', 'Zurich arguments', $zh, $has, $kw[triples::CALCULATOR_ARGUMENT]);
        $add('pro 1', triple_names::CALC_PRO_FIRST, $be, $t_vrb->verb_supports(), $zh, triple_names::CALC_PRO_FIRST_COM);
        $add('pro 2', triple_names::CALC_PRO_SECOND, $ge, $t_vrb->verb_supports(), $zh, triple_names::CALC_PRO_SECOND_COM);
        $add('contra', triple_names::CALC_CONTRA, $be, $t_vrb->verb_limits(), $zh, triple_names::CALC_CONTRA_COM);
        $add('arg 1', 'Zurich argument first', $kw['args']->phrase(), $has, $kw['pro 1']);
        $add('arg 2', 'Zurich argument second', $kw['args']->phrase(), $has, $kw['pro 2']);
        $add('arg 3', 'Zurich argument third', $kw['args']->phrase(), $has, $kw['contra']);
        $add('more', 'Zurich more', $zh, $has, $kw[triples::CALCULATOR_MORE], triple_names::CALC_MORE_COM);
        $add('args label', 'Zurich arguments label', $kw['args']->phrase(), $has, $lbl, triple_names::CALC_ARGUMENTS_LABEL);
        $add('arg order', 'Zurich argument second order', $kw['arg 2']->phrase(), $follow, $kw['arg 1']->phrase());
        $add('presets', 'Zurich presets', $zh, $has, $kw[triples::CALCULATOR_PRESET]);
        $add('preset', 'Zurich preset 2019', $kw['presets']->phrase(), $has, $y2019);
        $add('preset label', 'Zurich preset 2019 label', $kw['preset']->phrase(), $has, $lbl, triple_names::CALC_PRESET_LABEL);
        $add('slider', 'Zurich input inhabitants slider', $calc[triple_names::CALC_ZH_INPUT_INHABITANTS]->phrase(), $has, $kw[triples::CALCULATOR_SLIDER]);
        $add('verdict', 'Zurich verdict', $zh, $has, $kw[triples::CALCULATOR_VERDICT]);
        $vd = $kw['verdict']->phrase();
        $add('number', 'Zurich verdict number', $vd, $with, $inhab);
        $add('limit', 'Zurich verdict limit', $vd, $with, $y2019);
        $add('limit order', 'Zurich verdict limit order', $kw['limit']->phrase(), $follow, $kw['number']->phrase());
        $add('yes', 'Zurich verdict yes', $vd, $has, $be);
        $add('no', 'Zurich verdict no', $vd, $has, $ge);
        $add('open', 'Zurich verdict open', $vd, $has, $y2020);
        $add('no order', 'Zurich verdict no order', $kw['no']->phrase(), $follow, $kw['yes']->phrase());
        $add('open order', 'Zurich verdict open order', $kw['open']->phrase(), $follow, $kw['no']->phrase());
        $add('yes label', 'Zurich verdict yes label', $kw['yes']->phrase(), $has, $lbl, triple_names::CALC_VERDICT_YES);
        $add('yes hint', 'Zurich verdict yes hint', $kw['yes']->phrase(), $has, $hint, triple_names::CALC_ZH_HINT_COM);
        $add('note', 'Zurich verdict note', $vd, $has, $kw[triples::CALCULATOR_NOTE], triple_names::CALC_VERDICT_NOTE);
        $add('scale', triple_names::CALC_VERDICT_SCALE, $vd, $has, $kw[triples::CALCULATOR_SCALE], triple_names::CALC_SCALE_COM);
        $add('row cell', 'Zurich row Bern cell', $calc[triple_names::CALC_ZH_ROW_BE]->phrase(), $has, $kw[triples::CALCULATOR_CELL]);
        $add('cell', 'Zurich row Bern cell inhabitants', $kw['row cell']->phrase(), $has, $inhab);
        $add('cell column', 'Zurich row Bern cell column', $kw['cell']->phrase(), $with, $y2019);
        $add('col diff', 'Zurich column difference', $calc['Zurich result columns']->phrase(), $has, $y2020);
        $add('diff flag', 'Zurich column difference flag', $kw['col diff']->phrase(), $has, $kw[triples::CALCULATOR_DIFFERENCE]);
        $add('sens', 'Zurich sensitivity', $zh, $has, $kw[triples::CALCULATOR_SENSITIVITY]);
        $add('sens label', 'Zurich sensitivity label', $kw['sens']->phrase(), $has, $lbl, triple_names::CALC_SENSITIVITY_LABEL);
        $add('rows', 'Zurich sensitivity rows', $kw['sens']->phrase(), $has, $inhab);
        $add('cols', 'Zurich sensitivity columns', $kw['sens']->phrase(), $has, $y2019);
        $add('cols order', 'Zurich sensitivity columns order', $kw['cols']->phrase(), $follow, $kw['rows']->phrase());
        $add('row level', 'Zurich sensitivity row level', $kw['rows']->phrase(), $has, $be);
        $add('col level', 'Zurich sensitivity column level', $kw['cols']->phrase(), $has, $ge);
        $add('row label', 'Zurich sensitivity row level label', $kw['row level']->phrase(), $has, $lbl, triple_names::CALC_LEVEL_ROW_LABEL);
        $add('col label', 'Zurich sensitivity column level label', $kw['col level']->phrase(), $has, $lbl, triple_names::CALC_LEVEL_COLUMN_LABEL);
        $add('case', triple_names::CALC_CASE_PAGE, $zh, $t_vrb->verb_of(), $be);
        // the keyword of the source order and its text at the end, so that no id above moves
        $kw[triples::CALCULATOR_SOURCES] = new triple($this->env->usr1);
        $kw[triples::CALCULATOR_SOURCES]->set($id--, triples::CALCULATOR_SOURCES);
        $add('sources', 'Zurich sources', $zh, $has, $kw[triples::CALCULATOR_SOURCES], triple_names::CALC_SOURCES_COM);
        // the label of the second state with a placeholder at the end, so that no id above moves
        $add('no label', 'Zurich verdict no label', $kw['no']->phrase(), $has, $lbl, triple_names::CALC_VERDICT_NO);
        // the flag and the label of the cell of Bern and the keyword of the decimals at the end, so that no id above moves
        $kw[triples::CALCULATOR_DECIMALS] = new triple($this->env->usr1);
        $kw[triples::CALCULATOR_DECIMALS]->set($id--, triples::CALCULATOR_DECIMALS);
        $add('cell signed', 'Zurich row Bern cell inhabitants signed', $kw['cell']->phrase(), $has, $calc[triples::CALCULATOR_SIGNED]);
        $add('cell label', 'Zurich row Bern cell inhabitants label', $kw['cell']->phrase(), $has, $lbl, triple_names::CALC_CELL_NOTE);
        return array_values($kw);
    }

    /**
     * the own table of Zurich (city): the columns 2020 and 2019 in this order and the sorting by the inhabitants
     *
     * @return triple[] the keywords and the triples
     */
    function table_definition_zh(): array
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $has = $t_vrb->verb_has();
        $page = $this->zh_city()->phrase();
        $id = triple_names::TABLE_DEFINITION_FIRST_ID;
        $kw = [];
        foreach ([triples::TABLE_COLUMN, triples::TABLE_SORT] as $name) {
            $kw[$name] = new triple($this->env->usr1);
            $kw[$name]->set($id--, $name);
        }
        $add = function (string $key, string $name, phrase $from, verb $vrb, triple|phrase $to) use (&$id, &$kw) {
            $kw[$key] = $this->calc_triple($id, $name, $from, $vrb, $to);
        };
        $add('columns', 'Zurich city columns', $page, $has, $kw[triples::TABLE_COLUMN]);
        $add('2019', 'Zurich city column 2019', $kw['columns']->phrase(), $has, $t_wrd->word_2019()->phrase());
        $add('2020', 'Zurich city column 2020', $kw['columns']->phrase(), $has, $t_wrd->word_2020()->phrase());
        $add('order', 'Zurich city column 2019 order', $kw['2019']->phrase(), $t_vrb->verb_follow(), $kw['2020']->phrase());
        $add('sort', 'Zurich city sort', $page, $has, $kw[triples::TABLE_SORT]);
        $add('by', triple_names::TABLE_SORT_ORDER, $t_wrd->word_bern()->phrase(), $t_vrb->verb_of(), $t_wrd->word_inhabitant()->phrase());
        $add('sort item', 'Zurich city sort inhabitants', $kw['sort']->phrase(), $has, $kw['by']);
        return array_values($kw);
    }

    /**
     * @return triple "range bars" with the code id that selects the chart type (see chart_types)
     */
    function range_bars(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::RANGE_BARS_ID, triple_names::RANGE_BARS);
        $trp->set_code_id_db(chart_types::RANGE_BARS->value);
        return $trp;
    }

    /**
     * @return triple "scatter plot" with the code id that selects the chart type (see chart_types)
     */
    function scatter_plot(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SCATTER_PLOT_ID, triple_names::SCATTER_PLOT);
        $trp->set_code_id_db(chart_types::SCATTER->value);
        return $trp;
    }

    /**
     * @return triple "leverage plot" with the code id that selects the chart type (see chart_types)
     */
    function leverage_plot(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::LEVERAGE_PLOT_ID, triple_names::LEVERAGE_PLOT);
        $trp->set_code_id_db(chart_types::LEVERAGE->value);
        return $trp;
    }

    /**
     * @return triple "numeric descending" with the code id that selects the sort condition (see table_orders)
     */
    function numeric_descending(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::NUMERIC_DESCENDING_ID, triple_names::NUMERIC_DESCENDING);
        $trp->set_code_id_db(table_orders::NUMERIC_DESC->value);
        return $trp;
    }

    /**
     * the own table of Zurich (city) with columns that name their unit
     *
     * @param array $columns the own columns as triples or words in their order e.g. potential gain in HTP
     * @return array the page phrase, the keyword, the group, the columns, the items and their follower triples
     */
    function table_definition_units(array $columns): array
    {
        $t_vrb = new test_verbs($this->env);
        $has = $t_vrb->verb_has();
        $page = $this->zh_city();
        $id = triple_names::TABLE_OWN_COLUMNS_FIRST_ID;
        $trp = new triple($this->env->usr1);
        $trp->set($id--, triples::TABLE_COLUMN);
        $group = $this->calc_triple($id, 'Zurich city unit columns', $page->phrase(), $has, $trp);
        $result = [$page, $trp, $group];
        $prev = null;
        foreach ($columns as $col) {
            $item = $this->calc_triple($id, 'Zurich city unit column ' . $col->name(), $group->phrase(), $has, $col->phrase());
            $result = [...$result, $col, $item];
            if ($prev != null) {
                $result[] = $this->calc_triple($id, $item->name() . ' order', $item->phrase(), $t_vrb->verb_follow(), $prev);
            }
            $prev = $item;
        }
        return $result;
    }

    /**
     * @return triple[] the keyword and the group of the check table that the check test adds to the calculator input test
     */
    function calculator_zh_check(): array
    {
        $id = triple_names::CALC_CHECK_FIRST_ID;
        $kw = new triple($this->env->usr1);
        $kw->set($id--, triples::CALCULATOR_CHECK);
        $has = new test_verbs($this->env)->verb_has();
        $grp = $this->calc_triple($id, 'Zurich check', $this->zh_city()->phrase(), $has, $kw);
        $hint_id = triple_names::CALC_CHECK_HINT_FIRST_ID;
        $kw_hint = new triple($this->env->usr1);
        $kw_hint->set($hint_id--, triples::CALCULATOR_HINT);
        return [$kw, $grp, $kw_hint, $this->calc_triple($hint_id, 'Zurich check hint', $grp->phrase(), $has, $kw_hint, triple_names::CALC_CHECK_HINT)];
    }

    /**
     * @return triple[] the keyword and the warning of the inhabitants that the warning test adds to the calculator input test
     */
    function calculator_zh_warning(): array
    {
        $id = triple_names::CALC_WARNING_FIRST_ID;
        $kw = new triple($this->env->usr1);
        $kw->set($id--, triples::CALCULATOR_WARNING);
        $wrn = $this->calc_triple($id, 'inhabitants warning', new test_words($this->env)->word_inhabitant()->phrase(),
            new test_verbs($this->env)->verb_has(), $kw, triple_names::CALC_WARNING_COM);
        return [$kw, $wrn];
    }

    /**
     * the triples that the field type test adds to the calculator input test: the inhabitants are
     * read only, 2019 is a checkbox and the canton is repeated with the instance Bern
     *
     * @return triple[] the keywords and the triples of the field types
     */
    function calculator_zh_fields(): array
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $has = $t_vrb->verb_has();
        $id = triple_names::CALC_FIELDS_FIRST_ID;
        $kw = [];
        foreach ([triples::CALCULATOR_READ_ONLY, triples::CALCULATOR_CHECKBOX, triples::CALCULATOR_REPEAT, triples::CALCULATOR_COLOUR] as $name) {
            $kw[$name] = new triple($this->env->usr1);
            $kw[$name]->set($id--, $name);
        }
        $calc = [];
        foreach ($this->calculator_zh() as $trp) {
            $calc[$trp->name()] = $trp;
        }
        return [
            ...array_values($kw),
            $this->calc_triple($id, 'Zurich input inhabitants read only', $calc[triple_names::CALC_ZH_INPUT_INHABITANTS]->phrase(),
                $has, $kw[triples::CALCULATOR_READ_ONLY]),
            $this->calc_triple($id, 'Zurich input inhabitants colour', $calc[triple_names::CALC_ZH_INPUT_INHABITANTS]->phrase(),
                $has, $kw[triples::CALCULATOR_COLOUR]),
            $this->calc_triple($id, 'Zurich input canton repeat', $calc[triple_names::CALC_ZH_INPUT_CANTON]->phrase(),
                $has, $kw[triples::CALCULATOR_REPEAT], triple_names::CALC_ADD_LABEL),
            $this->calc_triple($id, 'Bern canton instance', $t_wrd->word_bern()->phrase(), $t_vrb->verb_is(), $t_wrd->word_canton()->phrase()),
            $this->calc_triple($id, 'Zurich below Bern', $t_wrd->word_zh()->phrase(), $t_vrb->verb_is(), $t_wrd->word_bern()->phrase()),
            $this->calc_triple($id, 'field 2019', $t_wrd->word_2019()->phrase(), $t_vrb->verb_can_be(), $kw[triples::CALCULATOR_CHECKBOX]),
        ];
    }

    /**
     * the field type test with an own tag of the read only inhabitants, like measured of the trailing EPS of the ABB
     * share decision; with ids of its own, so that no id of the field type test moves
     *
     * @return triple[] the triples of the field types, the keyword of the tag and the tag of the inhabitants
     */
    function calculator_zh_read_only_tag(): array
    {
        $id = triple_names::CALC_READ_ONLY_TAG_FIRST_ID;
        $kw = new triple($this->env->usr1);
        $kw->set($id--, triples::CALCULATOR_TAG);
        $calc = [];
        foreach ($this->calculator_zh() as $trp) {
            $calc[$trp->name()] = $trp;
        }
        return [
            ...$this->calculator_zh_fields(),
            $kw,
            $this->calc_triple($id, 'Zurich input inhabitants tag', $calc[triple_names::CALC_ZH_INPUT_INHABITANTS]->phrase(),
                new test_verbs($this->env)->verb_has(), $kw, triple_names::CALC_READ_ONLY_TAG),
        ];
    }

    /**
     * the field type test with Zurich as a second instance of the canton, a shorter name of Bern
     * by the repeated item and the list of the imports
     *
     * @return triple[] the triples of the field types and the added keywords and triples
     */
    function calculator_zh_instances(): array
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $has = $t_vrb->verb_has();
        $id = triple_names::CALC_INSTANCES_FIRST_ID;
        $lbl = new triple($this->env->usr1);
        $lbl->set($id--, triples::CALCULATOR_LABEL);
        $kw = new triple($this->env->usr1);
        $kw->set($id--, triples::CALCULATOR_FILE_IMPORT);
        $kw_flags = [];
        foreach ([triples::CALCULATOR_SIGNED, triples::CALCULATOR_COLUMN_UNIT, triples::CALCULATOR_HINT, triples::CALCULATOR_COLOUR] as $name) {
            $kw_flags[$name] = new triple($this->env->usr1);
            $kw_flags[$name]->set($id--, $name);
        }
        $calc = [];
        foreach ($this->calculator_zh() as $trp) {
            $calc[$trp->name()] = $trp;
        }
        $short = $this->calc_triple($id, 'Zurich input canton Bern', $calc[triple_names::CALC_ZH_INPUT_CANTON]->phrase(), $has, $t_wrd->word_bern()->phrase());
        $imports = $this->calc_triple($id, 'Zurich imports', $this->zh_city()->phrase(), $has, $kw);
        $import = $this->calc_triple($id, 'Zurich import inhabitants', $imports->phrase(), $has, $t_wrd->word_inhabitant()->phrase());
        $dia_col = $this->calc_triple($id, triple_names::CALC_DIAGRAM_COLUMN, $this->zh_city()->phrase(), $has, $t_wrd->word_inhabitant()->phrase());
        return [
            ...$this->calculator_zh_fields(),
            $lbl,
            $kw,
            ...array_values($kw_flags),
            $short,
            $imports,
            $import,
            $this->calc_triple($id, 'Zurich input canton signed', $calc[triple_names::CALC_ZH_INPUT_CANTON]->phrase(), $has, $kw_flags[triples::CALCULATOR_SIGNED]),
            $this->calc_triple($id, 'Zurich input canton unit', $calc[triple_names::CALC_ZH_INPUT_CANTON]->phrase(), $has, $kw_flags[triples::CALCULATOR_COLUMN_UNIT]),
            $this->calc_triple($id, 'Zurich input canton colour', $calc[triple_names::CALC_ZH_INPUT_CANTON]->phrase(), $has, $kw_flags[triples::CALCULATOR_COLOUR]),
            $dia_col,
            $this->calc_triple($id, 'Zurich canton diagram column filter', $dia_col->phrase(), $t_vrb->verb_with(), $t_wrd->word_bern()->phrase()),
            $this->calc_triple($id, 'Bern hint', $t_wrd->word_bern()->phrase(), $has, $kw_flags[triples::CALCULATOR_HINT], triple_names::CALC_ROW_HINT),
            $this->calc_triple($id, 'Zurich canton instance', $t_wrd->word_zh()->phrase(), $t_vrb->verb_is(), $t_wrd->word_canton()->phrase()),
            $this->calc_triple($id, 'Zurich input canton Bern label', $short->phrase(), $has, $lbl, triple_names::CALC_SHORT_LABEL),
            $this->calc_triple($id, 'Zurich imports label', $imports->phrase(), $has, $lbl, triple_names::CALC_IMPORTS_LABEL),
            $this->calc_triple($id, 'Zurich import inhabitants label', $import->phrase(), $has, $lbl, triple_names::CALC_IMPORT_LABEL),
        ];
    }

    /**
     * the triples that the calculation result test adds to the reader test (calculator_zh): the
     * result column 2019 with a label of the column group, the row group city signed, and the
     * detail table city with the column inhabitants filtered by canton and the extra row 2019
     *
     * @return triple[] the keyword, the column, the sign and the detail table triples
     */
    function calculator_zh_result(): array
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $has = $t_vrb->verb_has();
        $zh = $t_wrd->word_zh()->phrase();
        $calc = [];
        foreach ($this->calculator_zh() as $trp) {
            $calc[$trp->name()] = $trp;
        }
        $id = triple_names::CALC_RESULT_FIRST_ID;
        $kw = [];
        foreach ([triples::CALCULATOR_RESULT_COLUMN, triples::CALCULATOR_DETAIL_TABLE, triples::CALCULATOR_SIGNED] as $name) {
            $kw[$name] = new triple($this->env->usr1);
            $kw[$name]->set($id--, $name);
        }
        $cols = $this->calc_triple($id, 'Zurich result columns', $zh, $has, $kw[triples::CALCULATOR_RESULT_COLUMN]);
        $tbls = $this->calc_triple($id, 'Zurich detail tables', $zh, $has, $kw[triples::CALCULATOR_DETAIL_TABLE]);
        $tbl = $this->calc_triple($id, 'Zurich detail city', $tbls->phrase(), $has, $t_wrd->word_city()->phrase());
        $col_2019 = $this->calc_triple($id, 'Zurich column 2019', $cols->phrase(), $has, $t_wrd->word_2019()->phrase());
        $cols_label = $this->calc_triple($id, 'Zurich result columns label', $cols->phrase(), $has,
            $calc[triples::CALCULATOR_LABEL], triple_names::CALC_ZH_COLUMNS_LABEL_COM);
        $signed = $this->calc_triple($id, 'Zurich rows city signed', $calc['Zurich rows city']->phrase(), $has, $kw[triples::CALCULATOR_SIGNED]);
        $col = $this->calc_triple($id, 'Zurich detail column inhabitants', $tbl->phrase(), $has, $t_wrd->word_inhabitant()->phrase());
        return [
            ...array_values($kw), $cols, $tbls, $tbl, $col_2019, $cols_label, $signed, $col,
            $this->calc_triple($id, 'Zurich detail total', $tbl->phrase(), $t_vrb->verb_with(), $t_wrd->word_2019()->phrase()),
            // the column shows only the inhabitants of the canton, like a row of the main table with a filter
            $this->calc_triple($id, 'Zurich detail column inhabitants canton', $col->phrase(), $t_vrb->verb_with(), $t_wrd->word_canton()->phrase()),
        ];
    }

    /**
     * @return triple[] the triples of the calculation result test with a colour on the detail column and a hint on the detail table
     */
    function calculator_zh_detail_style(): array
    {
        $has = new test_verbs($this->env)->verb_has();
        $res = [];
        foreach ($this->calculator_zh_result() as $trp) {
            $res[$trp->name()] = $trp;
        }
        $id = triple_names::CALC_DETAIL_STYLE_FIRST_ID;
        $colour = new triple($this->env->usr1);
        $colour->set($id--, triples::CALCULATOR_COLOUR);
        $hint = new triple($this->env->usr1);
        $hint->set($id--, triples::CALCULATOR_HINT);
        return [
            ...array_values($res),
            $colour,
            $hint,
            $this->calc_triple($id, 'Zurich detail column inhabitants colour', $res['Zurich detail column inhabitants']->phrase(), $has, $colour),
            $this->calc_triple($id, 'Zurich detail city hint', $res['Zurich detail city']->phrase(), $has, $hint, triple_names::CALC_DETAIL_HINT),
        ];
    }

    /**
     * @return triple[] the triples of the calculation result test with the sign flag on the row inhabitants instead of on its group
     */
    function calculator_zh_signed_row(): array
    {
        $calc = [];
        foreach ($this->calculator_zh() as $trp) {
            $calc[$trp->name()] = $trp;
        }
        $result = $this->calculator_zh_result();
        foreach ($result as $trp) {
            if ($trp->name() == 'Zurich rows city signed') {
                $trp->set_from($calc[triple_names::CALC_ZH_ROW_INHABITANTS]->phrase());
            }
        }
        return $result;
    }

    /**
     * the triples that the proposed keyword test adds to the reader test (calculator_zh): the
     * calculator keyword root, the proposed keyword calculator download from it, which the page does
     * not show yet, and the triple from the inputs of Zurich to it, which is no input item
     *
     * @return triple[] the root, the proposed keyword and the triple to it
     */
    function calculator_zh_proposed(): array
    {
        $t_vrb = new test_verbs($this->env);
        $calc = [];
        foreach ($this->calculator_zh() as $trp) {
            $calc[$trp->name()] = $trp;
        }
        $id = triple_names::CALC_PROPOSED_FIRST_ID;
        $trp = new triple($this->env->usr1);
        $trp->set($id--, triple_names::CALC_PROPOSED_KEYWORD);
        $trp->set_from($this->calculator_root()->phrase());
        return [
            $this->calculator_root(), $trp,
            $this->calc_triple($id, triple_names::CALC_ZH_INPUTS_DOWNLOAD, $calc[triple_names::CALC_ZH_INPUTS]->phrase(),
                $t_vrb->verb_has(), $trp),
        ];
    }

    /**
     * @return triple[] the keyword and the short label of the inhabitants that the simple page test adds to the decision test
     */
    function calculator_zh_simple(): array
    {
        $item = array_find($this->calculator_zh(), fn(triple $trp) => $trp->name() == triple_names::CALC_ZH_INPUT_INHABITANTS);
        $id = triple_names::CALC_SIMPLE_FIRST_ID;
        $trp_kw = new triple($this->env->usr1);
        $trp_kw->set($id--, triples::CALCULATOR_SIMPLE);
        return [
            $trp_kw,
            $this->calc_triple($id, 'Zurich input inhabitants simple', $item->phrase(),
                new test_verbs($this->env)->verb_has(), $trp_kw, triple_names::CALC_SIMPLE_LABEL),
        ];
    }

    /**
     * @return triple "field limit up" - the property phrase of the highest number of a field
     */
    function field_limit_up(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CALC_SIMPLE_LIMIT_UP_ID, triples::FIELD_LIMIT_UP);
        return $trp;
    }

    /**
     * the triples that the number note test adds to the result test (calculator_zh_result): the
     * keyword calculator number note and the note of the row inhabitants, which the label of the
     * row shows behind the unit of its number
     *
     * @return triple[] the keyword and the note of the row
     */
    function calculator_zh_number_note(): array
    {
        $calc = [];
        foreach ($this->calculator_zh() as $trp) {
            $calc[$trp->name()] = $trp;
        }
        $id = triple_names::CALC_NOTE_FIRST_ID;
        $trp_kw = new triple($this->env->usr1);
        $trp_kw->set($id--, triples::CALCULATOR_NUMBER_NOTE);
        return [
            $trp_kw,
            $this->calc_triple($id, 'Zurich row inhabitants number note', $calc[triple_names::CALC_ZH_ROW_INHABITANTS]->phrase(),
                new test_verbs($this->env)->verb_has(), $trp_kw, triple_names::CALC_INHABITANTS_NOTE_COM),
        ];
    }

    /**
     * @return triple "calculator (system)" - the calculator keyword root, from which every keyword is a triple
     */
    private function calculator_root(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CALC_ROOT_ID, triples::SYSTEM_CALCULATOR);
        return $trp;
    }

    /**
     * @param int $id the id of the triple, counted down for the next triple
     * @return triple a triple of the calculator of the reader test
     */
    private function calc_triple(
        int &$id, string $name, phrase $from, verb $vrb, triple|phrase $to, string $description = ''): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set($id--, $name);
        $trp->set_from($from);
        $trp->set_verb($vrb);
        $trp->set_to($to instanceof triple ? $to->phrase() : $to);
        $trp->set_description($description);
        return $trp;
    }

    /**
     * @return triple "use javascript" - the config.yaml switch of the javascript of the html frontend
     */
    function config_use_javascript(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::USE_JAVASCRIPT_ID, triple_names::USE_JAVASCRIPT);
        return $trp;
    }

    /**
     * @return triple "for calculator" - the exception of the javascript switch for the calculator pages
     */
    function config_for_calculator(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::FOR_CALCULATOR_ID, triple_names::FOR_CALCULATOR);
        return $trp;
    }

    /**
     * @return triple "main column (system)" - the tier of the columns hidden on a small screen
     */
    function column_main(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_COLUMN_MAIN_ID, triple_names::SYSTEM_COLUMN_MAIN);
        $trp->set_code_id_db(triples::SYSTEM_COLUMN_MAIN_CODE_ID);
        return $trp;
    }

    /**
     * @return triple "minor column (system)" - the tier of the columns shown on a wide screen only
     */
    function column_minor(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_COLUMN_MINOR_ID, triple_names::SYSTEM_COLUMN_MINOR);
        $trp->set_code_id_db(triples::SYSTEM_COLUMN_MINOR_CODE_ID);
        return $trp;
    }

    /**
     * @return triple "column (system)" - the keyword the column tiers are built from
     */
    function column_system(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_COLUMN_ID, triple_names::SYSTEM_COLUMN);
        $trp->set_code_id_db(triples::SYSTEM_COLUMN_CODE_ID);
        return $trp;
    }

    /**
     * @return triple "major column (system)" with the "column (system)" it is a sub type of
     */
    function column_tier_major(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = $this->column_major();
        $trp->set_from($this->column_system()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($t_wrd->word_major()->phrase());
        return $trp;
    }

    /**
     * @return triple "minor column (system)" with the "column (system)" it is a sub type of
     */
    function column_tier_minor(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = $this->column_minor();
        $trp->set_from($this->column_system()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($t_wrd->word_minor()->phrase());
        return $trp;
    }

    /**
     * @return triple "populism solution" - the base phrase of the table editor example
     */
    function populism_solution(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::POPULISM_SOLUTION_ID, triple_names::POPULISM_SOLUTION);
        $trp->set_from($t_wrd->solution()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($t_wrd->word_populism()->phrase());
        return $trp;
    }

    /**
     * @return triple_ui "populism solution" as the page phrase of the table editor
     */
    function populism_solution_ui(): triple_ui
    {
        return $this->page_ui($this->populism_solution());
    }

    /**
     * @return triple "climate gas emissions" - the reason of global warming
     */
    function climate_gas_emissions(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CLIMATE_GAS_EMISSIONS_ID, triple_names::CLIMATE_GAS_EMISSIONS);
        return $trp;
    }

    /**
     * @return triple that "climate gas emissions" "is a" "reason", which puts it into the reason column
     */
    function climate_gas_emissions_reason(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CLIMATE_GAS_EMISSIONS_REASON_ID);
        $trp->set_from($this->climate_gas_emissions()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_reason()->phrase());
        return $trp;
    }

    /**
     * @return triple "global warming reason" - the reason of global warming, whose table page lists the reasons
     */
    function global_warming_reason(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GLOBAL_WARMING_REASON_ID, triple_names::GLOBAL_WARMING_REASON);
        $trp->set_from($t_wrd->word_reason()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($this->global_warming()->phrase());
        return $trp;
    }

    /**
     * @return triple that "climate gas emissions" "is a" "global warming reason", which lists it on the reasons page
     */
    function climate_gas_emissions_global_warming_reason(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CLIMATE_GAS_EMISSIONS_GLOBAL_WARMING_REASON_ID,
            triple_names::CLIMATE_GAS_EMISSIONS_GLOBAL_WARMING_REASON);
        $trp->set_from($this->climate_gas_emissions()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($this->global_warming_reason()->phrase());
        return $trp;
    }

    /**
     * @return triple "heat mortality" - a reason of global warming with a smaller loss than the climate gas emissions
     */
    function heat_mortality(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::HEAT_MORTALITY_ID, triple_names::HEAT_MORTALITY);
        return $trp;
    }

    /**
     * @return triple that "heat mortality" "is a" "reason", which puts it into the reason column
     */
    function heat_mortality_reason(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::HEAT_MORTALITY_REASON_ID, triple_names::HEAT_MORTALITY_REASON);
        $trp->set_from($this->heat_mortality()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_reason()->phrase());
        return $trp;
    }

    /**
     * @return triple that "heat mortality" "is a" "global warming reason", which lists it on the reasons page
     */
    function heat_mortality_global_warming_reason(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::HEAT_MORTALITY_GLOBAL_WARMING_REASON_ID,
            triple_names::HEAT_MORTALITY_GLOBAL_WARMING_REASON);
        $trp->set_from($this->heat_mortality()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($this->global_warming_reason()->phrase());
        return $trp;
    }

    /**
     * @return triple "climate adaptation" - a solution of global warming beside the reduction of the emissions
     */
    function climate_adaptation(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CLIMATE_ADAPTATION_ID, triple_names::CLIMATE_ADAPTATION);
        return $trp;
    }

    /**
     * @return triple that "climate adaptation" "is a" "solution", which puts it into the solution column
     */
    function climate_adaptation_solution(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CLIMATE_ADAPTATION_SOLUTION_ID, triple_names::CLIMATE_ADAPTATION_SOLUTION);
        $trp->set_from($this->climate_adaptation()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->solution()->phrase());
        return $trp;
    }

    /**
     * @return triple "global warming solution" - the solution of global warming, whose table page lists the solutions
     */
    function global_warming_solution(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GLOBAL_WARMING_SOLUTION_ID, triple_names::GLOBAL_WARMING_SOLUTION);
        $trp->set_from($t_wrd->solution()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($this->global_warming()->phrase());
        return $trp;
    }

    /**
     * @return triple that "reduce climate gas emissions" "is a" "global warming solution"
     */
    function reduce_emissions_global_warming_solution(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::REDUCE_EMISSIONS_GLOBAL_WARMING_SOLUTION_ID,
            triple_names::REDUCE_EMISSIONS_GLOBAL_WARMING_SOLUTION);
        $trp->set_from($this->reduce_emissions()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($this->global_warming_solution()->phrase());
        return $trp;
    }

    /**
     * @return triple that "climate adaptation" "is a" "global warming solution"
     */
    function climate_adaptation_global_warming_solution(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CLIMATE_ADAPTATION_GLOBAL_WARMING_SOLUTION_ID,
            triple_names::CLIMATE_ADAPTATION_GLOBAL_WARMING_SOLUTION);
        $trp->set_from($this->climate_adaptation()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($this->global_warming_solution()->phrase());
        return $trp;
    }

    /**
     * @param int $msk_id the id of the default view e.g. of the simple calculator, 0 for the same phrase without one
     * @return triple "global climate change cost 2026", the page phrase of the cost calculator of climate_change_costs.json
     */
    function global_climate_change_cost(int $msk_id = views::CALCULATOR_ID): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GLOBAL_CLIMATE_CHANGE_COST_ID, triple_names::GLOBAL_CLIMATE_CHANGE_COST);
        if ($msk_id != 0) {
            $trp->set_view_id($msk_id);
        }
        return $trp;
    }

    /**
     * @param int $msk_id the id of the default view of the refining phrase, 0 if it has none
     * @return triple "global warming cost calculator": "global climate change cost 2026" "refines"
     *         "global warming", so that the cost calculator explains the numbers of global warming
     */
    function global_warming_cost_calculator(int $msk_id = views::CALCULATOR_ID): triple
    {
        return $this->calculator_refines($this->global_climate_change_cost($msk_id),
            $this->global_warming(), triple_names::GLOBAL_WARMING_COST_CALCULATOR_ID,
            triple_names::GLOBAL_WARMING_COST_CALCULATOR);
    }

    /**
     * @return triple "global warming cost calculator loss": "global climate change cost 2026"
     *         "refines" "potential loss", so that the cost calculator explains only the loss of global warming
     */
    function global_warming_cost_calculator_loss(): triple
    {
        return $this->calculator_refines($this->global_climate_change_cost(),
            $this->potential_loss(), triple_names::GLOBAL_WARMING_COST_CALCULATOR_LOSS_ID,
            triple_names::GLOBAL_WARMING_COST_CALCULATOR_LOSS);
    }

    /**
     * @return triple "public CBAM calculation gain for global warming 2026", the page phrase of a
     *         calculator of the gain of a solution of global warming
     */
    function cbam_gain_calculator(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CBAM_GAIN_CALCULATOR_ID, triple_names::CBAM_GAIN_CALCULATOR);
        $trp->set_view_id(views::CALCULATOR_ID);
        return $trp;
    }

    /**
     * @return triple that the gain calculator "refines" "global warming"
     */
    function cbam_gain_calculator_problem(): triple
    {
        return $this->calculator_refines($this->cbam_gain_calculator(),
            $this->global_warming(), triple_names::CBAM_GAIN_CALCULATOR_PROBLEM_ID,
            triple_names::CBAM_GAIN_CALCULATOR_PROBLEM);
    }

    /**
     * @return triple that the gain calculator "refines" "potential gain", so that it explains only the gain of global warming
     */
    function cbam_gain_calculator_gain(): triple
    {
        return $this->calculator_refines($this->cbam_gain_calculator(),
            $this->potential_gain(), triple_names::CBAM_GAIN_CALCULATOR_GAIN_ID,
            triple_names::CBAM_GAIN_CALCULATOR_GAIN);
    }

    /**
     * @param triple $calc the page phrase with the calculator view e.g. "global climate change cost 2026"
     * @param triple $refined the phrase whose numbers the calculator explains e.g. "global warming" or "potential loss"
     * @param int $id the unit test id of the link
     * @param string $name the name of the link
     * @return triple that the calculator "refines" the given phrase
     */
    private function calculator_refines(triple $calc, triple $refined, int $id, string $name): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set($id, $name);
        $trp->set_from($calc->phrase());
        $trp->set_verb($t_vrb->verb_refines());
        $trp->set_to($refined->phrase());
        return $trp;
    }

    /**
     * @return triple "column reason" that defines "reason" as a main table column
     */
    function column_reason(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_REASON_ID, triple_names::COLUMN_REASON);
        $trp->set_from($t_wrd->word_reason()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->column_main()->phrase());
        return $trp;
    }

    /**
     * @return triple "potential loss of reason" - the loss that a reason of a problem causes
     */
    function potential_loss_of_reason(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::POTENTIAL_LOSS_OF_REASON_ID, triple_names::POTENTIAL_LOSS_OF_REASON);
        $trp->set_from($this->potential_loss()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($t_wrd->word_reason()->phrase());
        return $trp;
    }

    /**
     * @return triple "column potential loss of reason" that defines the loss of the reason as a main table column
     */
    function column_potential_loss_of_reason(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_POTENTIAL_LOSS_OF_REASON_ID, triple_names::COLUMN_POTENTIAL_LOSS_OF_REASON);
        $trp->set_from($this->potential_loss_of_reason()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->column_main()->phrase());
        return $trp;
    }

    /**
     * @return triple that puts the reason column behind the problem column and its explaining columns
     */
    function column_reason_after_problem(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_REASON_AFTER_PROBLEM_ID);
        $trp->set_from($this->column_reason()->phrase());
        $trp->set_verb($t_vrb->verb_before());
        $trp->set_to($this->column_problem()->phrase());
        return $trp;
    }

    /**
     * @return triple that puts the loss of the reason directly behind the reason column
     */
    function column_loss_of_reason_explains_reason(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_LOSS_OF_REASON_EXPLAINS_REASON_ID);
        $trp->set_from($this->column_potential_loss_of_reason()->phrase());
        $trp->set_verb($t_vrb->verb_after());
        $trp->set_to($this->column_reason()->phrase());
        return $trp;
    }

    /**
     * @return triple "chart type (system)" - the keyword the chart type tiers are built from
     */
    function chart_type(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_CHART_TYPE_ID, triple_names::SYSTEM_CHART_TYPE);
        $trp->set_code_id_db(triples::SYSTEM_CHART_TYPE_CODE_ID);
        return $trp;
    }

    /**
     * @return triple "default chart type (system)" - the tier of the charts shown if the table is shown as a chart
     */
    function chart_type_default(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_CHART_TYPE_DEFAULT_ID, triple_names::SYSTEM_CHART_TYPE_DEFAULT);
        $trp->set_code_id_db(triples::SYSTEM_CHART_TYPE_DEFAULT_CODE_ID);
        $trp->set_from($this->chart_type()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($t_wrd->word_default()->phrase());
        return $trp;
    }

    /**
     * @return triple "alternative chart type (system)" - the tier of the charts the reader can select instead
     */
    function chart_type_alternative(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_CHART_TYPE_ALTERNATIVE_ID, triple_names::SYSTEM_CHART_TYPE_ALTERNATIVE);
        $trp->set_code_id_db(triples::SYSTEM_CHART_TYPE_ALTERNATIVE_CODE_ID);
        $trp->set_from($this->chart_type()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($t_wrd->word_alternative()->phrase());
        return $trp;
    }

    /**
     * @return triple "initial effort" - the work to implement a solution the first time, an x axis of the ranking charts
     */
    function initial_effort(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::INITIAL_EFFORT_ID, triple_names::INITIAL_EFFORT);
        return $trp;
    }

    /**
     * @return triple "loss reduction" - the share of the loss of a problem that its solution avoids
     */
    function loss_reduction(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::LOSS_REDUCTION_ID, triple_names::LOSS_REDUCTION);
        return $trp;
    }

    /**
     * @return triple "reward ratio" - the avoided loss per person year of initial effort
     */
    function reward_ratio(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::REWARD_RATIO_ID, triple_names::REWARD_RATIO);
        return $trp;
    }

    /**
     * @return triple "person year" - the measure unit of the initial effort
     */
    function person_year(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::PERSON_YEAR_ID, triple_names::PERSON_YEAR);
        $trp->set_type(phrase_types::MEASURE, new user_message($this->env->usr1));
        return $trp;
    }

    /**
     * @return triple "marginal column (system)" - the tier of the columns shown by the full table only
     */
    function column_marginal(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_COLUMN_MARGINAL_ID, triple_names::SYSTEM_COLUMN_MARGINAL);
        $trp->set_code_id_db(triples::SYSTEM_COLUMN_MARGINAL_CODE_ID);
        return $trp;
    }

    /**
     * the definitions of the minor and the marginal columns of the start page ranking, as
     * solution_prio.json defines them: the loss reduction and the initial effort are minor
     * columns and the reward ratio a marginal column
     *
     * @return array the triples "column <phrase>" that link each phrase to its tier
     */
    function column_minor_and_marginal_definitions(): array
    {
        $t_vrb = new test_verbs($this->env);
        $definitions = [
            [triple_names::COLUMN_LOSS_REDUCTION_ID, triple_names::COLUMN_LOSS_REDUCTION, $this->loss_reduction(), $this->column_minor()],
            [triple_names::COLUMN_INITIAL_EFFORT_ID, triple_names::COLUMN_INITIAL_EFFORT, $this->initial_effort(), $this->column_minor()],
            [triple_names::COLUMN_REWARD_RATIO_ID, triple_names::COLUMN_REWARD_RATIO, $this->reward_ratio(), $this->column_marginal()],
        ];
        $result = [];
        foreach ($definitions as [$id, $name, $column, $tier]) {
            $trp = new triple($this->env->usr1);
            $trp->set($id, $name);
            $trp->set_from($column->phrase());
            $trp->set_verb($t_vrb->verb_can_be());
            $trp->set_to($tier->phrase());
            $result[] = $trp;
        }
        return $result;
    }

    /**
     * @return triple "range bars of potential loss" - the chart of the loss of each problem
     */
    function range_bars_of_loss(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::RANGE_BARS_OF_LOSS_ID, triple_names::RANGE_BARS_OF_LOSS);
        $trp->set_from($this->range_bars()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($this->potential_loss()->phrase());
        return $trp;
    }

    /**
     * @return triple "potential gain and initial effort" - the two columns a chart plots against each other
     */
    function gain_and_effort(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GAIN_AND_EFFORT_ID, triple_names::GAIN_AND_EFFORT);
        $trp->set_from($this->potential_gain()->phrase());
        $trp->set_verb($t_vrb->verb_and());
        $trp->set_to($this->initial_effort()->phrase());
        return $trp;
    }

    /**
     * @return triple "scatter plot of potential gain and initial effort" - the chart of the solutions
     */
    function scatter_of_gain_and_effort(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SCATTER_OF_GAIN_AND_EFFORT_ID, triple_names::SCATTER_OF_GAIN_AND_EFFORT);
        $trp->set_from($this->scatter_plot()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($this->gain_and_effort()->phrase());
        return $trp;
    }

    /**
     * @return triple that the range bars of the loss are a default chart of the ranking
     */
    function chart_range_bars_of_loss(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CHART_RANGE_BARS_OF_LOSS_ID, triple_names::CHART_RANGE_BARS_OF_LOSS);
        $trp->set_from($this->range_bars_of_loss()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->chart_type_default()->phrase());
        return $trp;
    }

    /**
     * @return triple that the scatter plot of the gain against the effort is a default chart of the ranking
     */
    function chart_scatter_of_gain_and_effort(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CHART_SCATTER_OF_GAIN_AND_EFFORT_ID, triple_names::CHART_SCATTER_OF_GAIN_AND_EFFORT);
        $trp->set_from($this->scatter_of_gain_and_effort()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->chart_type_default()->phrase());
        return $trp;
    }

    /**
     * @return triple "major chart type (system)" - the tier of the charts of a table with the major columns only
     */
    function chart_type_major(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_CHART_TYPE_MAJOR_ID, triple_names::SYSTEM_CHART_TYPE_MAJOR);
        $trp->set_code_id_db(triples::SYSTEM_CHART_TYPE_MAJOR_CODE_ID);
        $trp->set_from($this->chart_type()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($t_wrd->word_major()->phrase());
        return $trp;
    }

    /**
     * @return triple "potential gain and potential loss" - the two numbers of the leverage plot, the gain up
     */
    function gain_and_loss(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GAIN_AND_LOSS_ID, triple_names::GAIN_AND_LOSS);
        $trp->set_from($this->potential_gain()->phrase());
        $trp->set_verb($t_vrb->verb_and());
        $trp->set_to($this->potential_loss()->phrase());
        return $trp;
    }

    /**
     * @return triple "leverage plot of potential gain and potential loss" - the chart of the problems
     */
    function leverage_of_gain_and_loss(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::LEVERAGE_OF_GAIN_AND_LOSS_ID, triple_names::LEVERAGE_OF_GAIN_AND_LOSS);
        $trp->set_from($this->leverage_plot()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($this->gain_and_loss()->phrase());
        return $trp;
    }

    /**
     * @return triple that the leverage plot is the chart of the ranking with the major columns only
     */
    function chart_leverage_of_gain_and_loss(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CHART_LEVERAGE_OF_GAIN_AND_LOSS_ID, triple_names::CHART_LEVERAGE_OF_GAIN_AND_LOSS);
        $trp->set_from($this->leverage_of_gain_and_loss()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->chart_type_major()->phrase());
        return $trp;
    }

    /**
     * @return triple "sort order (system)" - the keyword of the sort order tiers
     */
    function sort_order(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_SORT_ORDER_ID, triple_names::SYSTEM_SORT_ORDER);
        $trp->set_code_id_db(triples::SYSTEM_SORT_ORDER_CODE_ID);
        return $trp;
    }

    /**
     * @return triple "default sort order (system)" - the tier of the orders used if the url names none
     */
    function sort_order_default(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_SORT_ORDER_DEFAULT_ID, triple_names::SYSTEM_SORT_ORDER_DEFAULT);
        $trp->set_code_id_db(triples::SYSTEM_SORT_ORDER_DEFAULT_CODE_ID);
        $trp->set_from($this->sort_order()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($t_wrd->word_default()->phrase());
        return $trp;
    }

    /**
     * @return triple "variance low (system)" - the tag of the lower bound of the variance of a value
     */
    function variance_low(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_VARIANCE_LOW_ID, triple_names::SYSTEM_VARIANCE_LOW);
        return $trp;
    }

    /**
     * @return triple "variance high (system)" - the tag of the upper bound of the variance of a value
     */
    function variance_high(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_VARIANCE_HIGH_ID, triple_names::SYSTEM_VARIANCE_HIGH);
        return $trp;
    }

    /**
     * @return triple "numeric descending of potential loss" - the rows by the loss, the biggest on top
     */
    function numeric_desc_of_loss(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::NUMERIC_DESC_OF_LOSS_ID, triple_names::NUMERIC_DESC_OF_LOSS);
        $trp->set_from($this->numeric_descending()->phrase());
        $trp->set_verb($t_vrb->verb_of());
        $trp->set_to($this->potential_loss()->phrase());
        return $trp;
    }

    /**
     * @return triple that the biggest loss on top is the default order of the ranking
     */
    function sort_numeric_desc_of_loss(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SORT_NUMERIC_DESC_OF_LOSS_ID, triple_names::SORT_NUMERIC_DESC_OF_LOSS);
        $trp->set_from($this->numeric_desc_of_loss()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->sort_order_default()->phrase());
        return $trp;
    }

    /**
     * @return triple "column problem (high prio)" that defines "problem" as a major table column
     */
    function column_problem(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_PROBLEM_ID, triple_names::COLUMN_PROBLEM);
        $trp->set_from($t_wrd->word_problem()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->column_major()->phrase());
        return $trp;
    }

    /**
     * @return triple "column solution (high prio) is next main column after column reason"
     */
    function column_solution_after_reason(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_SOLUTION_AFTER_REASON_ID);
        $trp->set_from($this->column_solution()->phrase());
        $trp->set_verb($t_vrb->verb_before());
        $trp->set_to($this->column_reason()->phrase());
        return $trp;
    }

    /**
     * the chain of a table without the reason column, which no import file contains
     *
     * @return triple "column solution (high prio) is next main column after column problem (high prio)"
     */
    function column_solution_after_problem(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_SOLUTION_AFTER_PROBLEM_ID);
        $trp->set_from($this->column_solution()->phrase());
        $trp->set_verb($t_vrb->verb_before());
        $trp->set_to($this->column_problem()->phrase());
        return $trp;
    }

    /**
     * the reverse of column_solution_after_problem, which no import file contains
     *
     * @return triple "column problem (high prio) is next main column after column solution (high prio)"
     */
    function column_problem_after_solution(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_PROBLEM_AFTER_SOLUTION_ID);
        $trp->set_from($this->column_problem()->phrase());
        $trp->set_verb($t_vrb->verb_before());
        $trp->set_to($this->column_solution()->phrase());
        return $trp;
    }

    /**
     * @return triple "column loss is explaining column for column problem (high prio)"
     */
    function column_loss_explains_problem(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_LOSS_EXPLAINS_PROBLEM_ID);
        $trp->set_from($this->column_loss()->phrase());
        $trp->set_verb($t_vrb->verb_after());
        $trp->set_to($this->column_problem()->phrase());
        return $trp;
    }

    /**
     * @return triple "column cost is explaining column for column problem (high prio)"
     */
    function column_cost_explains_problem(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_COST_EXPLAINS_PROBLEM_ID);
        $trp->set_from($this->column_cost()->phrase());
        $trp->set_verb($t_vrb->verb_after());
        $trp->set_to($this->column_problem()->phrase());
        return $trp;
    }

    /**
     * @return triple "column gain is explaining column for column solution (high prio)"
     */
    function column_gain_explains_solution(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_GAIN_EXPLAINS_SOLUTION_ID);
        $trp->set_from($this->column_gain()->phrase());
        $trp->set_verb($t_vrb->verb_after());
        $trp->set_to($this->column_solution()->phrase());
        return $trp;
    }

    /**
     * @return triple "column solution (high prio)" that defines "solution" as a major table column
     */
    function column_solution(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_SOLUTION_ID, triple_names::COLUMN_SOLUTION);
        $trp->set_from($t_wrd->solution()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->column_major()->phrase());
        return $trp;
    }

    /**
     * the cost column explains the loss column, so it is one tier below the columns it explains
     *
     * @return triple "column cost" that defines "cost" as a minor table column
     */
    function column_cost(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_COST_ID, triple_names::COLUMN_COST);
        $trp->set_from($t_wrd->word_cost()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->column_minor()->phrase());
        return $trp;
    }

    /**
     * @return triple "column gain" that defines "gain" as a major table column
     */
    function column_gain(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_GAIN_ID, triple_names::COLUMN_GAIN);
        $trp->set_from($t_wrd->word_gain()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->column_major()->phrase());
        return $trp;
    }

    /**
     * @return triple "column loss" that defines "loss" as a major table column
     */
    function column_loss(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_LOSS_ID, triple_names::COLUMN_LOSS);
        $trp->set_from($t_wrd->word_loss()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->column_major()->phrase());
        return $trp;
    }

    /**
     * @return triple "potential loss" - the loss that a problem can cause, the measure of the
     *         loss values of the start page (see solution_prio.json)
     */
    function potential_loss(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::POTENTIAL_LOSS_ID, triple_names::POTENTIAL_LOSS);
        $trp->set_from($t_wrd->word_loss()->phrase());
        $trp->set_verb($t_vrb->verb_kind_of());
        $trp->set_to($t_wrd->word_potential()->phrase());
        return $trp;
    }

    /**
     * @return triple "potential gain" - the gain that a solution can reach, the measure of the
     *         gain values of the start page (see solution_prio.json)
     */
    function potential_gain(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::POTENTIAL_GAIN_ID, triple_names::POTENTIAL_GAIN);
        $trp->set_from($t_wrd->word_gain()->phrase());
        $trp->set_verb($t_vrb->verb_kind_of());
        $trp->set_to($t_wrd->word_potential()->phrase());
        return $trp;
    }

    /**
     * @return triple "potential loss of a global problem" - the measure that each global problem has (editor_views.json)
     */
    function global_problem_loss(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GLOBAL_PROBLEM_LOSS_ID, triple_names::GLOBAL_PROBLEM_LOSS);
        $trp->set_from($this->global_problem()->phrase());
        $trp->set_verb($t_vrb->verb_has());
        $trp->set_to($this->potential_loss()->phrase());
        return $trp;
    }

    /**
     * @return triple "potential gain of a global problem" - the measure that each global problem can have (editor_views.json)
     */
    function global_problem_gain(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GLOBAL_PROBLEM_GAIN_ID, triple_names::GLOBAL_PROBLEM_GAIN);
        $trp->set_from($this->global_problem()->phrase());
        $trp->set_verb($t_vrb->verb_has());
        $trp->set_to($this->potential_gain()->phrase());
        return $trp;
    }

    /**
     * @return triple "mandatory add (system)" - the keyword of a phrase that the add view asks for
     */
    function add_mandatory(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_ADD_MANDATORY_ID, triple_names::SYSTEM_ADD_MANDATORY);
        $trp->set_code_id_db(triples::SYSTEM_ADD_MANDATORY_CODE_ID);
        return $trp;
    }

    /**
     * @return triple "suggested add (system)" - the keyword of a phrase that the add view offers
     */
    function add_suggested(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SYSTEM_ADD_SUGGESTED_ID, triple_names::SYSTEM_ADD_SUGGESTED);
        $trp->set_code_id_db(triples::SYSTEM_ADD_SUGGESTED_CODE_ID);
        return $trp;
    }

    /**
     * @return triple "mandatory potential loss of a global problem" - the add view asks for the potential loss
     */
    function global_problem_loss_mandatory(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GLOBAL_PROBLEM_LOSS_MANDATORY_ID, triple_names::GLOBAL_PROBLEM_LOSS_MANDATORY);
        $trp->set_from($this->global_problem_loss()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->add_mandatory()->phrase());
        return $trp;
    }

    /**
     * @return triple "suggested potential gain of a global problem" - the add view offers the potential gain
     */
    function global_problem_gain_suggested(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GLOBAL_PROBLEM_GAIN_SUGGESTED_ID, triple_names::GLOBAL_PROBLEM_GAIN_SUGGESTED);
        $trp->set_from($this->global_problem_gain()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->add_suggested()->phrase());
        return $trp;
    }

    /**
     * @return triple "gram per kWh", a unit triple typed "measure unit" like its two words, so that
     *                a table header shows it behind the "in" (see pv_switzerland_co2.json)
     */
    function gram_per_kwh(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GRAM_PER_KWH_ID, triple_names::GRAM_PER_KWH);
        $trp->set_from($t_wrd->word_gram()->phrase());
        $trp->set_verb($t_vrb->verb_per());
        $trp->set_to($t_wrd->word_kwh()->phrase());
        $trp->set_type(phrase_types::MEASURE, new user_message($this->env->usr1));
        return $trp;
    }

    /**
     * @return triple "kWh per kWp", the from of the unit "kilowatthours per kilowatt peak and year"
     */
    function kwh_per_kwp(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::KWH_PER_KWP_ID, triple_names::KWH_PER_KWP);
        $trp->set_from($t_wrd->word_kwh()->phrase());
        $trp->set_verb($t_vrb->verb_per());
        $trp->set_to($t_wrd->word_kwp()->phrase());
        return $trp;
    }

    /**
     * @return triple {{kWh per kWp} per year}, the unit of the specific yield of a PV system shown as kWh/kWp·a
     */
    function kwh_per_kwp_year(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::KWH_PER_KWP_YEAR_ID, triple_names::KWH_PER_KWP_YEAR);
        $trp->set_from($this->kwh_per_kwp()->phrase());
        $trp->set_verb($t_vrb->verb_per());
        $trp->set_to($t_wrd->word_year()->phrase());
        return $trp;
    }

    /**
     * @return triple "kWh/kWp·a is symbol for kilowatthours per kilowatt peak and year", an own symbol of a quotient
     */
    function kwh_per_kwp_year_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::KWH_PER_KWP_YEAR_SYMBOL_ID, triple_names::KWH_PER_KWP_YEAR_SYMBOL);
        $trp->set_from($t_wrd->word_kwh_per_kwp_year_symbol()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($this->kwh_per_kwp_year()->phrase());
        return $trp;
    }

    /**
     * @return triple "a is symbol for year", the symbol of the second divisor of kWh/kWp·a
     */
    function year_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::YEAR_SYMBOL_ID, triple_names::YEAR_SYMBOL);
        $trp->set_from($t_wrd->word_year_symbol()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($t_wrd->word_year()->phrase());
        return $trp;
    }

    /**
     * @return triple "year (duration unit)", the year as the unit of a duration, a qualifier of year
     */
    function year_duration_unit(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::YEAR_DURATION_UNIT_ID, triple_names::YEAR_DURATION_UNIT);
        $trp->set_from($t_wrd->word_year()->phrase());
        $trp->set_verb($t_vrb->verb_must_be_one_of());
        $trp->set_to($t_wrd->word_duration_unit()->phrase());
        return $trp;
    }

    /**
     * @return triple "a is symbol for year (duration unit)", the second meaning of the symbol a
     */
    function year_duration_unit_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::YEAR_DURATION_UNIT_SYMBOL_ID, triple_names::YEAR_DURATION_UNIT_SYMBOL);
        $trp->set_from($t_wrd->word_year_symbol()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($this->year_duration_unit()->phrase());
        return $trp;
    }

    /**
     * @return triple "a is symbol for kilowatt", an unrelated second meaning of the symbol a with a longer name
     */
    function kilowatt_a_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::KILOWATT_A_SYMBOL_ID, triple_names::KILOWATT_A_SYMBOL);
        $trp->set_from($t_wrd->word_year_symbol()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($t_wrd->word_kilowatt()->phrase());
        return $trp;
    }

    /**
     * @return triple "CHF per MWh", a quotient of two words without a symbol shown as CHF/MWh
     */
    function chf_per_mwh(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CHF_PER_MWH_ID, triple_names::CHF_PER_MWH);
        $trp->set_from($t_wrd->word_chf()->phrase());
        $trp->set_verb($t_vrb->verb_per());
        $trp->set_to($t_wrd->word_mwh()->phrase());
        return $trp;
    }

    /**
     * @return triple "kilowatt hour" = {kilowatt times hour}, a product unit
     */
    function kilowatt_hour(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::KILOWATT_HOUR_ID, triple_names::KILOWATT_HOUR);
        $trp->set_from($t_wrd->word_kilowatt()->phrase());
        $trp->set_verb($t_vrb->verb_times());
        $trp->set_to($t_wrd->word_hour()->phrase());
        return $trp;
    }

    /**
     * @return triple "kWh (unit symbol)" = {kWh is symbol for kilowatt hour}, an own symbol of a product
     */
    function kwh_symbol(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::KWH_SYMBOL_ID, triple_names::KWH_SYMBOL);
        $trp->set_from($t_wrd->word_kwh()->phrase());
        $trp->set_verb($t_vrb->verb_is_symbol());
        $trp->set_to($this->kilowatt_hour()->phrase());
        return $trp;
    }

    /**
     * @return triple "CHF per kilowatt hour", a quotient whose divisor is a product
     */
    function chf_per_kilowatt_hour(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CHF_PER_KILOWATT_HOUR_ID, triple_names::CHF_PER_KILOWATT_HOUR);
        $trp->set_from($t_wrd->word_chf()->phrase());
        $trp->set_verb($t_vrb->verb_per());
        $trp->set_to($this->kilowatt_hour()->phrase());
        return $trp;
    }

    /**
     * @return triple "column potential loss" that defines "potential loss" as a major table column,
     *                so that the simple start page shows it (see solution_prio.json)
     */
    function column_potential_loss(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_POTENTIAL_LOSS_ID, triple_names::COLUMN_POTENTIAL_LOSS);
        $trp->set_from($this->potential_loss()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->column_major()->phrase());
        return $trp;
    }

    /**
     * @return triple "column potential gain" that defines "potential gain" as a major table column
     */
    function column_potential_gain(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_POTENTIAL_GAIN_ID, triple_names::COLUMN_POTENTIAL_GAIN);
        $trp->set_from($this->potential_gain()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->column_major()->phrase());
        return $trp;
    }

    /**
     * @return triple "potential gain in EUR" - the potential gain stated in EUR, whatever the scaling
     */
    function potential_gain_in_eur(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::POTENTIAL_GAIN_IN_EUR_ID, triple_names::POTENTIAL_GAIN_IN_EUR);
        $trp->set_from($this->potential_gain()->phrase());
        $trp->set_verb($t_vrb->verb_in());
        $trp->set_to($t_wrd->word_eur()->phrase());
        return $trp;
    }

    /**
     * @return triple "potential gain in HTP" - the potential gain stated in happy time points
     */
    function potential_gain_in_htp(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::POTENTIAL_GAIN_IN_HTP_ID, triple_names::POTENTIAL_GAIN_IN_HTP);
        $trp->set_from($this->potential_gain()->phrase());
        $trp->set_verb($t_vrb->verb_in());
        $trp->set_to($t_wrd->word_htp()->phrase());
        return $trp;
    }

    /**
     * @return triple "column potential gain in EUR" that defines the potential gain in EUR as a major column
     */
    function column_potential_gain_in_eur(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_POTENTIAL_GAIN_IN_EUR_ID, triple_names::COLUMN_POTENTIAL_GAIN_IN_EUR);
        $trp->set_from($this->potential_gain_in_eur()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->column_major()->phrase());
        return $trp;
    }

    /**
     * @return triple "column potential gain in HTP" that defines the potential gain in HTP as a minor column
     */
    function column_potential_gain_in_htp(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_POTENTIAL_GAIN_IN_HTP_ID, triple_names::COLUMN_POTENTIAL_GAIN_IN_HTP);
        $trp->set_from($this->potential_gain_in_htp()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->column_minor()->phrase());
        return $trp;
    }

    /**
     * @return triple "column potential loss is explaining column for column problem (high prio)"
     */
    function column_potential_loss_explains_problem(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_POTENTIAL_LOSS_EXPLAINS_PROBLEM_ID);
        $trp->set_from($this->column_potential_loss()->phrase());
        $trp->set_verb($t_vrb->verb_after());
        $trp->set_to($this->column_problem()->phrase());
        return $trp;
    }

    /**
     * @return triple "column potential gain is explaining column for column solution (high prio)"
     */
    function column_potential_gain_explains_solution(): triple
    {
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::COLUMN_POTENTIAL_GAIN_EXPLAINS_SOLUTION_ID);
        $trp->set_from($this->column_potential_gain()->phrase());
        $trp->set_verb($t_vrb->verb_after());
        $trp->set_to($this->column_solution()->phrase());
        return $trp;
    }

    /**
     * @return triple "reduce climate gas emissions" - the solution of the global warming problem
     */
    function reduce_emissions(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::REDUCE_EMISSIONS_ID, triple_names::REDUCE_EMISSIONS);
        $trp->description = triple_names::REDUCE_EMISSIONS_COM;
        return $trp;
    }

    /**
     * @return triple "avoid wrong decisions" - the solution of the populism problem
     */
    function avoid_wrong_decisions(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::AVOID_WRONG_DECISIONS_ID, triple_names::AVOID_WRONG_DECISIONS);
        $trp->description = triple_names::AVOID_WRONG_DECISIONS_COM;
        return $trp;
    }

    /*
     * the triples that link a solution to "solution": the table asks which phrase of a row is a
     * solution, so unlike the solutions themselves these triples need their from/verb/to link
     */

    /**
     * @return triple that "reduce climate gas emissions" "is a" "solution"
     */
    function reduce_emissions_solution(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::REDUCE_EMISSIONS_SOLUTION_ID);
        $trp->set_from($this->reduce_emissions()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->solution()->phrase());
        return $trp;
    }

    /**
     * @return triple that "avoid wrong decisions" "is a" "solution"
     */
    function avoid_wrong_decisions_solution(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::AVOID_WRONG_DECISIONS_SOLUTION_ID);
        $trp->set_from($this->avoid_wrong_decisions()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->solution()->phrase());
        return $trp;
    }

    /**
     * @return triple that "research" "is a" "solution"
     */
    function research_solution(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::RESEARCH_SOLUTION_ID);
        $trp->set_from($t_wrd->word_research()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->solution()->phrase());
        return $trp;
    }

    /**
     * @return triple that "taxes" "is a" "solution"
     */
    function taxes_solution(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::TAXES_SOLUTION_ID);
        $trp->set_from($t_wrd->word_taxes()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->solution()->phrase());
        return $trp;
    }

    /**
     * @return triple that "spending" "is a" "solution"
     */
    function spending_solution(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::SPENDING_SOLUTION_ID);
        $trp->set_from($t_wrd->word_spending()->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->solution()->phrase());
        return $trp;
    }

    /**
     * @return triple that "basic income" "is a" "solution"
     */
    function basic_income_solution(): triple
    {
        return $this->solution_link($this->basic_income(), triple_names::BASIC_INCOME_SOLUTION_ID);
    }

    /**
     * @return triple that "platform regulation" "is a" "solution"
     */
    function platform_regulation_solution(): triple
    {
        return $this->solution_link($this->platform_regulation(), triple_names::PLATFORM_REGULATION_SOLUTION_ID);
    }

    /**
     * @return triple that "market share tax" "is a" "solution"
     */
    function market_share_tax_solution(): triple
    {
        return $this->solution_link($this->market_share_tax(), triple_names::MARKET_SHARE_TAX_SOLUTION_ID);
    }

    /**
     * @return triple that "Delphi method" "is a" "solution"
     */
    function delphi_method_solution(): triple
    {
        return $this->solution_link($this->delphi_method(), triple_names::DELPHI_METHOD_SOLUTION_ID);
    }

    /**
     * @return triple that "public AI" "is a" "solution"
     */
    function public_ai_solution(): triple
    {
        return $this->solution_link($this->public_ai(), triple_names::PUBLIC_AI_SOLUTION_ID);
    }

    /**
     * @return triple that "fluid democracy" "is a" "solution"
     */
    function fluid_democracy_solution(): triple
    {
        return $this->solution_link($this->fluid_democracy(), triple_names::FLUID_DEMOCRACY_SOLUTION_ID);
    }

    /**
     * @return triple that "gross domestic usage" "is a" "solution"
     */
    function gross_domestic_usage_solution(): triple
    {
        return $this->solution_link($this->gross_domestic_usage(), triple_names::GROSS_DOMESTIC_USAGE_SOLUTION_ID);
    }

    /**
     * @return triple that "free software" "is a" "solution"
     */
    function free_software_solution(): triple
    {
        return $this->solution_link($this->free_software(), triple_names::FREE_SOFTWARE_SOLUTION_ID);
    }

    /**
     * the triple that links a solution of the start page ranking to "solution", so that the
     * table can name it in the solution column of the problem row
     *
     * @param triple $solution the solution of a problem e.g. "basic income"
     * @param int $id the fixed database id of the link triple
     * @return triple that the solution "is a" "solution"
     */
    private function solution_link(triple $solution, int $id): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set($id);
        $trp->set_from($solution->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->solution()->phrase());
        return $trp;
    }

    /*
     * the problems of solution_prio.json that are a triple and the solution of each; the phrases
     * are named by id and name only, because the start page table uses them as the phrase of a
     * value and never follows the from/verb/to link (see docs/llm/testing.md)
     */

    function wealth_concentration(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::WEALTH_CONCENTRATION_ID, triple_names::WEALTH_CONCENTRATION);
        $trp->description = triple_names::WEALTH_CONCENTRATION_COM;
        return $trp;
    }

    function basic_income(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::BASIC_INCOME_ID, triple_names::BASIC_INCOME);
        $trp->description = triple_names::BASIC_INCOME_COM;
        return $trp;
    }

    function platform_regulation(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::PLATFORM_REGULATION_ID, triple_names::PLATFORM_REGULATION);
        $trp->description = triple_names::PLATFORM_REGULATION_COM;
        return $trp;
    }

    function market_power(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::MARKET_POWER_ID, triple_names::MARKET_POWER);
        $trp->description = triple_names::MARKET_POWER_COM;
        return $trp;
    }

    function market_share_tax(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::MARKET_SHARE_TAX_ID, triple_names::MARKET_SHARE_TAX);
        $trp->description = triple_names::MARKET_SHARE_TAX_COM;
        return $trp;
    }

    function biased_information(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::BIASED_INFORMATION_ID, triple_names::BIASED_INFORMATION);
        $trp->description = triple_names::BIASED_INFORMATION_COM;
        return $trp;
    }

    function delphi_method(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::DELPHI_METHOD_ID, triple_names::DELPHI_METHOD);
        $trp->description = triple_names::DELPHI_METHOD_COM;
        return $trp;
    }

    function black_box_ai(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::BLACK_BOX_AI_ID, triple_names::BLACK_BOX_AI);
        $trp->description = triple_names::BLACK_BOX_AI_COM;
        return $trp;
    }

    function public_ai(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::PUBLIC_AI_ID, triple_names::PUBLIC_AI);
        $trp->description = triple_names::PUBLIC_AI_COM;
        return $trp;
    }

    function citizen_participation(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::CITIZEN_PARTICIPATION_ID, triple_names::CITIZEN_PARTICIPATION);
        $trp->description = triple_names::CITIZEN_PARTICIPATION_COM;
        return $trp;
    }

    function fluid_democracy(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::FLUID_DEMOCRACY_ID, triple_names::FLUID_DEMOCRACY);
        $trp->description = triple_names::FLUID_DEMOCRACY_COM;
        return $trp;
    }

    function gdp_mismeasurement(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GDP_MISMEASUREMENT_ID, triple_names::GDP_MISMEASUREMENT);
        $trp->description = triple_names::GDP_MISMEASUREMENT_COM;
        return $trp;
    }

    function gross_domestic_usage(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::GROSS_DOMESTIC_USAGE_ID, triple_names::GROSS_DOMESTIC_USAGE);
        $trp->description = triple_names::GROSS_DOMESTIC_USAGE_COM;
        return $trp;
    }

    function proprietary_software(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::PROPRIETARY_SOFTWARE_ID, triple_names::PROPRIETARY_SOFTWARE);
        $trp->description = triple_names::PROPRIETARY_SOFTWARE_COM;
        return $trp;
    }

    function free_software(): triple
    {
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::FREE_SOFTWARE_ID, triple_names::FREE_SOFTWARE);
        $trp->description = triple_names::FREE_SOFTWARE_COM;
        return $trp;
    }

    /**
     * @return triple that defines that "health" "can be a" "global problem" used for start view unit testing
     */
    function potential_health_problem(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::POTENTIAL_HEALTH_PROBLEM_ID);
        $trp->set_from($t_wrd->word_health()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->global_problem()->phrase());
        return $trp;
    }

    /**
     * @return triple that defines that "education" "can be a" "global problem" used for start view unit testing
     */
    function potential_education_problem(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::POTENTIAL_EDUCATION_PROBLEM_ID);
        $trp->set_from($t_wrd->word_education()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->global_problem()->phrase());
        return $trp;
    }

    /**
     * @return triple that defines "time points"
     */
    function time_points(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::TIME_POINTS_ID, triple_names::TIME_POINTS);
        $trp->set_from($t_wrd->word_time()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($t_wrd->word_points()->phrase());
        return $trp;
    }

    /**
     * @return triple that defines the "happy time points"
     */
    function happy_time_points(): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set(triple_names::HAPPY_TIME_POINTS_ID, triple_names::HAPPY_TIME_POINTS);
        $trp->set_from($t_wrd->word_happy()->phrase());
        $trp->set_verb($t_vrb->verb_can_be());
        $trp->set_to($this->time_points()->phrase());
        return $trp;
    }

    /**
     * @return triple "mathematical constant" with the default phrase type e.g. to test that the export leaves the type out
     */
    function triple_default_type(): triple
    {
        $trp = $this->triple();
        $trp->set_type(phrase_types::NORMAL, new user_message($this->env->usr1));
        return $trp;
    }

    /**
     * @return triple_list without any triple e.g. to test that the export is empty
     */
    function list_empty(): triple_list
    {
        return new triple_list($this->env->usr1);
    }

    /**
     * @return triple_list with just one element to test the group id
     */
    function triple_list_one(): triple_list
    {
        $lst = new triple_list($this->env->usr1);
        $lst->add($this->triple_pi());
        return $lst;
    }

    /**
     * @return triple_list with only a few triples for efficient testing of the main functionalities
     */
    function triple_list_short(): triple_list
    {
        $lst = new triple_list($this->env->usr1);
        $lst->add($this->triple_filled());
        $lst->add($this->triple_pi());
        $lst->add($this->triple_gwp());
        return $lst;
    }

    /**
     * @return triple_list with many triples for testing the handling of longer lists including paging
     */
    function triple_list(): triple_list
    {
        $lst = new triple_list($this->env->usr1);
        $lst->add($this->triple_filled_included());
        $lst->add($this->triple_pi());
        $lst->add($this->zh_city());
        $lst->add($this->zh_canton());
        return $lst;
    }

    /**
     * @return triple_list with all triples for testing the handling of longer lists including paging
     */
    function triple_list_all(): triple_list
    {
        $lst = new triple_list($this->env->usr1);
        $lst->add($this->triple_filled_included());
        $lst->add($this->triple_pi());
        $lst->add($this->triple_pi_name());
        $lst->add($this->triple_e());
        $lst->add($this->global_problem());
        $lst->add($this->triple_global_warming());
        $lst->add($this->triple_gwp());
        $lst->add($this->global_warming_potential());
        $lst->add($this->populism_problem());
        $lst->add($this->poverty_problem());
        $lst->add($this->potential_health_problem());
        $lst->add($this->potential_education_problem());
        $lst->add($this->time_points());
        $lst->add($this->happy_time_points());
        $lst->add($this->zh_city());
        $lst->add($this->zh_canton());
        $lst->add($this->triple_bern());
        $lst->add($this->triple_ge());
        return $lst;
    }

    function triple_list_ui(): triple_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->triple_list_all(), [api_types::INCL_PHRASES]);
    }


    /*
     * time
     */

    function year_2019(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2019_ID, triple_names::YEAR_2019, $t_wrd->word_2019());
    }

    function year_2020(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2020_ID, triple_names::YEAR_2020, $t_wrd->word_2020());
    }

    function year_2021(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2021_ID, triple_names::YEAR_2021, $t_wrd->word_2021());
    }

    function year_2022(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2022_ID, triple_names::YEAR_2022, $t_wrd->word_2022());
    }

    function year_2023(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2023_ID, triple_names::YEAR_2023, $t_wrd->word_2023());
    }

    function year_2024(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2024_ID, triple_names::YEAR_2024, $t_wrd->word_2024());
    }

    function year_2025(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2025_ID, triple_names::YEAR_2025, $t_wrd->word_2025());
    }

    function year_2026(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2026_ID, triple_names::YEAR_2026, $t_wrd->word_2026());
    }

    function year_2027(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2027_ID, triple_names::YEAR_2027, $t_wrd->word_2027());
    }

    function year_2028(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2028_ID, triple_names::YEAR_2028, $t_wrd->word_2028());
    }

    function year_2029(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2029_ID, triple_names::YEAR_2029, $t_wrd->word_2029());
    }

    function year_2030(): triple
    {
        $t_wrd = new test_words($this->env);
        return $this->year_x(triple_names::YEAR_2030_ID, triple_names::YEAR_2030, $t_wrd->word_2030());
    }


    private function year_x(int $id, string $name, word $year): triple
    {
        $t_wrd = new test_words($this->env);
        $t_vrb = new test_verbs($this->env);
        $trp = new triple($this->env->usr1);
        $trp->set($id, $name);
        $trp->set_from($year->phrase());
        $trp->set_verb($t_vrb->verb_is());
        $trp->set_to($t_wrd->word_year()->phrase());
        return $trp;
    }

    /*
     * random
     */

    /**
     * create a triple with random parameters for speed testing
     *
     * @param int|null $id a given sequence number to assure that the triple name is unique
     * @param phrase_list $phr_lst list of the phrases created until now
     * @return triple the created triple object
     */
    function random(?int $id, phrase_list $phr_lst, test_cleanup $t): triple
    {
        global $sys;

        $t_vrb = new test_verbs($t);

        $from_id = rand(1, $phr_lst->count());
        $to_id = 1;
        if ($phr_lst->count() < 2) {
            log_err('phrase list too small for triple random');
        } elseif ($phr_lst->count() == 2) {
            if ($from_id == 1) {
                $to_id = 2;
            }
            $from_id = rand(1, $phr_lst->count());
        } else {
            $to_id = rand(1, $phr_lst->count());
            while ($from_id == $to_id) {
                $to_id = rand(1, $phr_lst->count());
            }
        }

        // make sure that from and to is not the same
        $trp = new triple($this->env->usr1);
        $trp->id = $id;
        $trp->set_from($phr_lst->get($from_id)->phrase());
        $trp->set_verb($t_vrb->random());
        $trp->set_to($phr_lst->get($to_id)->phrase());
        $trp->set_name(word_names::TEST_SPEED_PREFIX . $id);

        $type_id = rand(1, $sys->typ_lst->phr_typ->count());
        $trp->set_type_id($type_id, new user_message($this->env->usr1));
        return $trp;
    }

}