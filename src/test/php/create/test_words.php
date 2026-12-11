<?php

/*

    test/create/test_words.php - create the test word objects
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

include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::MODEL_VIEW . 'view_list.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'chart_types.php';
include_once paths::SHARED_ENUM . 'table_orders.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'protection_types.php';
include_once paths::SHARED_TYPES . 'share_types.php';
include_once paths::SHARED . 'url_var.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VIEW . 'view_list.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::WORD . 'word_list.php';
include_once test_paths::CONST . 'triple_names.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CREATE . 'test_const.php';
include_once test_paths::CREATE . 'test_views.php';
include_once test_paths::UTILS . 'test_cleanup.php';
include_once test_paths::UTILS . 'test_lib.php';

use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\enum\chart_types;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\view\view_list as view_list_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\main\php\web\word\word_list as word_list_ui;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\utils\test_lib;

class test_words extends test_objects
{

    /*
     * cleanup
     */

    /**
     * delete any remaining test words for a clean test start
     */
    function cleanup(string $ts): void
    {
        parent::cleanup_objects($ts, word_names::TEST_WORDS, new word($this->env->usr1));
    }

    /**
     * delete the remaining test words of a previous run, but not the words that create_test_db_entries has
     * just added, because their values and triples keep them in use, so del() would only hide them for the owner
     * and a phrase list by names would miss them (see word::used_by_data)
     */
    function cleanup_without_created(string $ts): void
    {
        $created = array_merge(
            word_names::TEST_WORDS_CREATE,
            word_names::TEST_WORDS_MEASURE,
            word_names::TEST_WORDS_SCALING,
            word_names::TEST_WORDS_TIME_YEAR
        );
        $names = array_values(array_diff(word_names::TEST_WORDS, $created));
        parent::cleanup_objects($ts, $names, new word($this->env->usr1));
    }


    /*
     * unit
     */

    /**
     * @return word "mathematics" as the main word for unit testing
     */
    function word(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $wrd->description = word_names::MATH_COM;
        $wrd->set_type(phrase_types::NORMAL, new user_message($this->env->usr1));
        global $sys;
        $wrd->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        return $wrd;
    }

    /**
     * @return word "mathematics" as the main word for unit testing
     */
    static function word_static(): word
    {
        $wrd = new word(test_users::user_sys_test());
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $wrd->description = word_names::MATH_COM;
        $wrd->set_type(phrase_types::NORMAL, new user_message(test_users::user_sys_test()));
        global $sys;
        $wrd->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        return $wrd;
    }

    /**
     * @return word object where the most specific mandatory var is not set which is in case of a word the id and the name
     */
    /**
     * @param string $name the name of a word that is not yet in the database
     * @return word as an import creates it before the words have been saved
     */
    function by_name(string $name): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set_name($name);
        return $wrd;
    }

    function word_incomplete(): word
    {
        $wrd = $this->word();
        $wrd->id = 0;
        $wrd->set_name(null);
        return $wrd;
    }

    /**
     * @return word_ui "mathematics" with the views that the edit menu of the navbar suggests:
     *                 the own default view "Mathematical constant", the assigned view "science"
     *                 and the parent views "Historic" and "Education", which also repeat "science"
     */
    function menu_views_ui(): word_ui
    {
        $t_msk = new test_views($this->env);
        $wrd = new word_ui($this->word()->api_json());
        $wrd->view_id = views::MATH_CONST_ID;
        // the own default view and the views of the parents as the backend sends them
        $rel_lst = new view_list($this->env->usr1);
        $rel_lst->add($t_msk->view_math());
        $rel_lst->add($t_msk->view_historic());
        $rel_lst->add($t_msk->view_education());
        $rel_lst->add($t_msk->view_science());
        $wrd->view_lst = new view_list_ui($rel_lst->api_json());
        $asg_lst = new view_list($this->env->usr1);
        $asg_lst->add($t_msk->view_science());
        $wrd->view_assigned_lst = new view_list_ui($asg_lst->api_json());
        return $wrd;
    }

    /**
     * @return word "mathematics" without the id e.g. as given by the import
     */
    function word_name_only(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set_name(word_names::MATH);
        return $wrd;
    }

    /**
     * @return word "company" with a suggested view
     */
    function word_view_set(): word
    {
        global $sys;
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::COMPANY_ID, word_names::COMPANY);
        $msk = new view($this->env->usr1);
        $msk->set(views::HISTORIC_ID);
        $wrd->view = $msk;
        $wrd->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        return $wrd;
    }

    /**
     * @return word "company" with a suggested view
     */
    function word_excluded(): word
    {
        global $sys;
        $wrd = new word($this->env->usr2);
        $wrd->set(word_names::COMPANY_ID, word_names::COMPANY);
        $wrd->exclude();
        return $wrd;
    }

    /**
     * @return word "mathematics" without the id e.g. as given by the import
     */
    function word_view_not_4_user(): word
    {
        $wrd = $this->word_view_set();
        $wrd->view = null;
        $wrd->set_protection_id(null);
        return $wrd;
    }

    /**
     * @return word "mathematics" with all object variables set for complete unit testing
     */
    function word_filled(): word
    {
        $t_msk = new test_views($this->env);
        global $sys;
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $wrd->description = word_names::MATH_COM;
        $wrd->set_type(phrase_types::SCALING, new user_message($this->env->usr1));
        $wrd->set_code_id_db(word_names::MATH);
        $wrd->plural = word_names::MATH_PLURAL;
        $wrd->view = $t_msk->view_math();
        $wrd->usage = test_const::DUMMY_USAGE_WORD;
        $wrd->impact = test_const::DUMMY_IMPACT;
        $wrd->exclude();
        $wrd->set_share_id($sys->typ_lst->shr_typ->id(share_types::GROUP));
        $wrd->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::USER));
        return $wrd;
    }

    /**
     * @return word "mathematics" with its wikidata reference e.g. to test the export of the references
     */
    function word_with_ref(): word
    {
        $t_ref = new test_refs($this->env);
        $wrd = $this->word();
        $wrd->ref_lst = [$t_ref->reference_math()];
        return $wrd;
    }

    /**
     * @return word to test the sql insert via function
     */
    static function word_add(): word
    {
        $wrd = new word(test_users::user_sys_test());
        $wrd->id = word_names::TEST_ADD_ID;
        $wrd->set_name(word_names::TEST_ADD);
        return $wrd;
    }

    /**
     * @return word the second reserved test word used e.g. as the to phrase of the test triple
     */
    static function word_add_to(): word
    {
        $wrd = new word(test_users::user_sys_test());
        $wrd->id = word_names::TEST_ADD_TO_ID;
        $wrd->set_name(word_names::TEST_ADD_TO);
        return $wrd;
    }

    /**
     * the reserved 'System Test Word' owned by the given user with the given description and without a
     * fixed id, so save() creates a fresh standard row owned by that user; used by the change-by-other-
     * user write workflow test to set up a base word with a known owner and original description
     *
     * @param user $usr the user who owns (creates) the word
     * @param string $des the description of the word
     * @return word the reserved test word for the given owner
     */
    static function add_owned(user $usr, string $des): word
    {
        $wrd = new word($usr);
        $wrd->set_name(word_names::TEST_ADD);
        $wrd->set_description($des);
        return $wrd;
    }

    /**
     * the current database id of a reserved test word, or the fixed snapshot id if the word is not
     * (yet) in the database e.g. in a read-only workflow run where nothing is written
     *
     * @param string $name the reserved name of the test word
     * @param int $fixed_id the fixed test id used in the snapshot files
     * @return int the database id of the test word or the fixed test id
     */
    function word_id_or_fixed(string $name, int $fixed_id): int
    {
        $msg = new user_message();
        $wrd = new word($this->env->usr1);
        $id = $wrd->load_by_name($name, $msg);
        if ($id == 0) {
            $id = $fixed_id;
        }
        return $id;
    }

    static function word_add_ui(): word_ui
    {
        $wrd = self::word_add();
        return new word_ui($wrd->api_json());
    }

    /**
     * @return array the page url of the math word (see word()) in the order the page sends the fields
     */
    static function math_url(): array
    {
        return [
            url_var::ID => word_names::MATH_ID,
            url_var::PROTECTION => protection_types::ADMIN_ID,
            url_var::NAME => word_names::MATH,
            url_var::DESCRIPTION => word_names::MATH_COM,
            url_var::TYPE => phrase_types::NORMAL_ID,
        ];
    }

    /**
     * @return array the url of the empty add word form, which has no id yet
     */
    static function word_new_url(): array
    {
        return [url_var::ID => 0];
    }

    /**
     * @return array the url of the added test word with its fixed snapshot id
     */
    static function word_add_url(): array
    {
        return [
            url_var::ID => word_names::TEST_ADD_ID,
            url_var::NAME => word_names::TEST_ADD,
        ];
    }


    /**
     * the url parameters posted by the 'Change word' edit form on save, used by the change_word
     * workflow test to show the pending change in the confirm change view (docs/llm/testing.md);
     * the share and protection ids are the defaults of a newly added word; the object id and the back
     * target are added by the workflow step, not here
     *
     * @return array the edit form url parameters of the pending change
     */
    function change_url_array(): array
    {
        return [
            url_var::NAME => word_names::TEST_ADD,
            url_var::DESCRIPTION => word_names::TEST_CHANGE_COM,
            url_var::PLURAL => '',
            url_var::VIEW => '0',
            url_var::SHARE => share_types::PUBLIC_ID,
            url_var::PROTECTION => protection_types::NO_PROTECT_ID,
            // the '8'-prefixed opening db values so the confirm change view can show the old value;
            // only the description differs from the new value, so the diff shows one changed row
            url_var::PRE . url_var::NAME => word_names::TEST_ADD,
            url_var::PRE . url_var::DESCRIPTION => word_names::TEST_ADD_COM,
            url_var::PRE . url_var::PLURAL => ''
        ];
    }

    /**
     * the url parameters posted by the 'Change word' edit form when every field is filled, used by the
     * change_word workflow 'fill' step to show every editable field in the confirm change view; the new
     * values come from the all-fields-filled test word, the '8'-prefixed opening values are the state the
     * word has after the first change_word round (e.g. the public share), so the confirm view shows the
     * existing value of each changed field in the 'from' column (docs/llm/state-and-messages.md); the
     * object id and the back target are added by the workflow step
     *
     * @return array the edit form url parameters with every field filled
     */
    static function fill_url_array(): array
    {
        // the fields of the all-fields-filled word (word_filled_add) with the reserved 'System Test Word'
        // name, so every editable field gets a new value without renaming the word of the workflow;
        // no id, because the workflow step adds the current db id of the test word
        return [
            url_var::NAME => word_names::TEST_ADD,
            url_var::DESCRIPTION => word_names::TEST_CHANGE_COM,
            url_var::USAGE => test_const::DUMMY_USAGE_WORD,
            url_var::TYPE => phrase_types::SCALING_ID,
            url_var::PLURAL => word_names::TEST_ADD_PLURAL,
            url_var::VIEW => views::WORD_ID,
            url_var::IMPACT => test_const::DUMMY_IMPACT,
        ];
    }

    /**
     * the url parameters posted by the 'Add word' form on save, used by the add_word workflow test to
     * show the new word in the confirm add view (docs/llm/testing.md); the new word has no id yet, so
     * unlike change_url_array there is no back target
     * TODO Prio 2 create the array based on a object
     *
     * @return array the add form url parameters of the new word
     */
    function add_url_array(): array
    {
        return [
            url_var::NAME => word_names::TEST_ADD,
            url_var::DESCRIPTION => word_names::TEST_ADD_COM,
            url_var::PLURAL => '',
            url_var::VIEW => '0',
            url_var::SHARE => share_types::PUBLIC_ID,
            url_var::PROTECTION => protection_types::NO_PROTECT_ID
        ];
    }

    /**
     * @return word with all fields set and a reserved test name for testing the db write function
     */
    function word_filled_add(): word
    {
        $t_msk = new test_views($this->env);
        $wrd = $this->word_add();
        $wrd->description = word_names::TEST_CHANGE_COM;
        $wrd->set_type(phrase_types::SCALING, new user_message($this->env->usr1));
        $wrd->set_code_id_db(word_names::TEST_ADD);
        $wrd->plural = word_names::TEST_ADD_PLURAL;
        $wrd->view = $t_msk->word();
        $wrd->usage = test_const::DUMMY_USAGE_WORD;
        $wrd->impact = test_const::DUMMY_IMPACT;
        $wrd->include();
        $wrd->id = 0;
        $wrd->set_name(word_names::TEST_ADD);
        $wrd->set_code_id_db(word_names::TEST_ADD_CODE_ID);
        // give the reserved 'System Test Word' its own name-bearing fields instead of the math word's,
        // so its change log does not read as the math word (plural "mathematics", math description)
        $wrd->plural = word_names::TEST_ADD_PLURAL;
        $wrd->description = word_names::TEST_ADD_COM;
        return $wrd;
    }

    /**
     * @return word with all fields set and another reserved test name for testing the db write function
     */
    function word_filled_add_to(): word
    {
        $wrd = $this->word_filled();
        $wrd->include();
        $wrd->id = 0;
        $wrd->set_name(word_names::TEST_ADD_TO);
        return $wrd;
    }

    /**
     * @return word to test the sql insert via function
     */
    function word_add_by_func(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set_name(word_names::TEST_ADD_VIA_FUNC);
        return $wrd;
    }

    /**
     * @return word to test the api insert call
     */
    function word_add_via_api(): word
    {
        global $sys;
        $wrd = new word($this->env->usr1);
        $wrd->set_name(word_names::TEST_ADD_API);
        $wrd->description = word_names::TEST_ADD_API_COM;
        $wrd->type_id = $sys->typ_lst->phr_typ->id(phrase_types::NORMAL);
        return $wrd;
    }

    /**
     * @return word to test the api update call
     */
    function word_update_via_api(): word
    {
        global $sys;
        $wrd = new word($this->env->usr1);
        $wrd->set_name(word_names::TEST_UPD_API);
        $wrd->description = word_names::TEST_UPD_API_COM;
        $wrd->type_id = $sys->typ_lst->phr_typ->id(phrase_types::MEASURE);
        return $wrd;
    }

    /**
     * @return word_ui the word "mathematics" for frontend unit testing
     */
    function word_dsp(): word_ui
    {
        $wrd = $this->word();
        return new word_ui($wrd->api_json());
    }

    /**
     * @return word_ui the word "CHF" (Swiss Franc currency code) for frontend
     *                unit testing — used as the canonical "is symbol for" example
     *                in the page-title category subtitle renderer tests
     */
    function chf_ui(): word_ui
    {
        $wrd = $this->word_chf();
        return new word_ui($wrd->api_json());
    }

    /**
     * @return word_ui the word "Zurich" for frontend unit testing — the canonical
     *                multi-related-entry example (city/canton/company) used by the
     *                page-title category subtitle and inline-related renderer tests
     */
    function zh_ui(): word_ui
    {
        $wrd = $this->word_zh();
        return new word_ui($wrd->api_json());
    }

    /**
     * @return word_ui "Zurich" with related phrases, a non-default type, share and protection
     *                 to test the full page-title subtitle (category, type, share and protection)
     */
    function zh_full_ui(): word_ui
    {
        global $ui_sys;
        $t_phr = new test_phrases($this->env);
        $wrd = $this->zh_ui();
        $wrd->phr_lst = $t_phr->list_zh_ui();
        $wrd->set_type(phrase_types::MEASURE, new user_message_ui());
        $wrd->share_id = $ui_sys?->typ_lst_cache?->shr_typ?->id(share_types::PERSONAL);
        $wrd->protection_id = $ui_sys?->typ_lst_cache?->ptc_typ?->id(protection_types::ADMIN);
        return $wrd;
    }

    /**
     * @return word "constant" to create the main triple for unit testing
     */
    function word_const(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::CONST_ID, word_names::CONST_NAME);
        $wrd->description = word_names::CONST_COM;
        $wrd->set_type(phrase_types::MATH_CONST, new user_message($this->env->usr1));
        global $sys;
        $wrd->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        return $wrd;
    }

    /**
     * @return word "Pi" to test the const behavior
     */
    function word_pi_symbol(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::PI_SYMBOL_ID, word_names::PI_SYMBOL);
        $wrd->description = word_names::PI_SYMBOL_COM;
        $wrd->set_type(phrase_types::MATH_CONST, new user_message($this->env->usr1));
        global $sys;
        $wrd->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        return $wrd;
    }

    /**
     * @return word "Pi" to test the const behavior
     */
    function word_pi(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::PI_ID, word_names::PI);
        $wrd->description = word_names::PI_COM;
        $wrd->set_type(phrase_types::MATH_CONST, new user_message($this->env->usr1));
        global $sys;
        $wrd->set_protection_id($sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        return $wrd;
    }

    /**
     * @return word_ui the word "Pi" as the frontend receives it e.g. as a chart column that a table does not have
     */
    function word_pi_ui(): word_ui
    {
        return new word_ui($this->word_pi()->api_json());
    }

    /**
     * @return word "circumference" to test the const behavior
     */
    function word_cf(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::CIRCUMFERENCE_ID, word_names::CIRCUMFERENCE);
        return $wrd;
    }

    /**
     * @return word "diameter" to test the const behavior
     */
    function word_diameter(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::DIAMETER_ID, word_names::DIAMETER);
        return $wrd;
    }

    /**
     * @return word "Euler's number" to test the handling of >'<
     */
    function word_e_symbol(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::E_SYMBOL_ID, word_names::E_SYMBOL);
        $wrd->set_type(phrase_types::MATH_CONST, new user_message($this->env->usr1));
        return $wrd;
    }

    /*
     * si units
     */

    function speed(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::SPEED_ID, word_names::SPEED);
        return $wrd;
    }

    function light(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::LIGHT_ID, word_names::LIGHT);
        return $wrd;
    }

    function metre(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::METRE_ID, word_names::METRE);
        return $wrd;
    }

    function joule(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::JOULE_ID, word_names::JOULE);
        $wrd->description = word_names::JOULE_COM;
        return $wrd;
    }

    function kg(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::KG_ID, word_names::KG);
        $wrd->description = word_names::KG_COM;
        return $wrd;
    }

    function tonne(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::TONNE_ID, word_names::TONNE);
        return $wrd;
    }

    function definition(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::DEFINITION_ID, word_names::DEFINITION);
        return $wrd;
    }

    function hyperfine(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::HYPERFINE_ID, word_names::HYPERFINE);
        return $wrd;
    }

    function transition(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::TRANSITION_ID, word_names::TRANSITION);
        return $wrd;
    }

    function frequency(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::FREQUENCY_ID, word_names::FREQUENCY);
        return $wrd;
    }

    function hz(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::HZ_ID, word_names::HZ);
        $wrd->set_type(phrase_types::MEASURE, new user_message($this->env->usr1));
        $wrd->set_description(word_names::HZ_COM);
        return $wrd;
    }

    function word_1967(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::YEAR_1967_ID, word_names::YEAR_1967);
        $wrd->set_type(phrase_types::TIME, new user_message($this->env->usr1));
        return $wrd;
    }

    function word_1983(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::YEAR_1983_ID, word_names::YEAR_1983);
        $wrd->set_type(phrase_types::TIME, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word year e.g. to test the table row selection
     */
    function word_year(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::YEAR_CAP_ID, words::YEAR_CAP);
        $wrd->set_type(phrase_types::TIME, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word 2019 to test creating of a year
     */
    function word_2019(): word
    {
        return $this->year_x(word_names::YEAR_2019_ID, word_names::YEAR_2019);
    }

    /**
     * @return word 2020 to test creating a year
     */
    function word_2020(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::YEAR_2020_ID, word_names::YEAR_2020);
        $wrd->set_type(phrase_types::TIME, new user_message($this->env->usr1));
        $wrd->set_description(word_names::YEAR_2020_COM);
        return $wrd;
    }

    function word_2021(): word
    {
        return $this->year_x(word_names::YEAR_2021_ID, word_names::YEAR_2021);
    }

    function word_2022(): word
    {
        return $this->year_x(word_names::YEAR_2022_ID, word_names::YEAR_2022);
    }

    function word_2023(): word
    {
        return $this->year_x(word_names::YEAR_2023_ID, word_names::YEAR_2023);
    }

    function word_2024(): word
    {
        return $this->year_x(word_names::YEAR_2024_ID, word_names::YEAR_2024);
    }

    function word_2025(): word
    {
        return $this->year_x(word_names::YEAR_2025_ID, word_names::YEAR_2025);
    }

    function word_2026(): word
    {
        return $this->year_x(word_names::YEAR_2026_ID, word_names::YEAR_2026);
    }

    function word_2027(): word
    {
        return $this->year_x(word_names::YEAR_2027_ID, word_names::YEAR_2027);
    }

    function word_2028(): word
    {
        return $this->year_x(word_names::YEAR_2028_ID, word_names::YEAR_2028);
    }

    function word_2029(): word
    {
        return $this->year_x(word_names::YEAR_2029_ID, word_names::YEAR_2029);
    }

    function word_2030(): word
    {
        return $this->year_x(word_names::YEAR_2030_ID, word_names::YEAR_2030);
    }

    /**
     * @return word of a year with the given id and name
     */
    private function year_x(int $id, string $name): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set($id, $name);
        $wrd->set_type(phrase_types::TIME, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word per cent to test percent related rules e.g. to remove measure at division
     */
    function word_percent(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::PCT_ID, words::PCT);
        $wrd->set_type(phrase_types::PERCENT, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word factor to test that a number with a factor is shown as e.g. "13.2 x"
     *              with the description of the word as the tooltip of the symbol
     */
    function word_factor(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::FACTOR_ID, words::FACTOR);
        $wrd->set_description(words::FACTOR_COM);
        $wrd->set_type(phrase_types::FACTOR, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word "x", the symbol word of the factor, which the triple of scaling.json links to
     *              the word factor (see test_triples::factor_symbol)
     */
    function word_factor_symbol(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::FACTOR_SYMBOL_ID, word_names::FACTOR_SYMBOL);
        return $wrd;
    }

    /**
     * @return word "%", the symbol word of percent, which the triple of scaling.json links to
     *              the word percent (see test_triples::percent_symbol)
     */
    function word_percent_symbol(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::PERCENT_SYMBOL_ID, word_names::PERCENT_SYMBOL);
        return $wrd;
    }

    /**
     * @return word "share", the word of the share unit and its symbol (see test_triples::share_ratio)
     */
    function word_share(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::SHARE_ID, word_names::SHARE);
        return $wrd;
    }

    /**
     * @return word "ratio", the qualifier of the share unit (see test_triples::share_ratio)
     */
    function word_ratio(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::RATIO_ID, word_names::RATIO);
        return $wrd;
    }

    /**
     * @return word of the master pod name
     */
    function word_zukunft_com(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::MASTER_POD_NAME_ID, words::MASTER_POD_NAME);
        return $wrd;
    }

    /**
     * @return word pod
     */
    function word_pod(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::POD_ID, words::POD);
        return $wrd;
    }

    /**
     * @return word launch
     */
    function word_launch(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::LAUNCH_ID, words::LAUNCH);
        return $wrd;
    }

    /**
     * @return word url
     */
    function word_url(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::URL_ID, words::URL);
        return $wrd;
    }

    /**
     * the database id is not set, because the id of a config word depends on the import sequence
     * and the word is only used to select a config value by name
     * @return word allowed
     */
    function word_allowed(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set_name(words::ALLOWED);
        return $wrd;
    }

    // the first dummy database id of the system configuration keywords for unit testing
    // a dummy id is needed, because a phrase without an id triggers a database reload on serialization
    const CONFIG_KEY_ID_OFFSET = 900;

    /**
     * @param string $name a system configuration phrase name const e.g. words::CACHE
     * @param int $id the dummy database id of the keyword, because unit tests never load from the database
     * @return word a system configuration keyword for unit testing
     */
    function word_config_key(string $name, int $id): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set($id, $name);
        return $wrd;
    }

    /**
     * @return word geo point
     */
    function word_point(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::POINT_ID, words::POINT);
        return $wrd;
    }

// TODO Prio 3 explain for each test object for which test it is used
// TODO Prio 2 rename because in the test object "$t->" the prefix dummy is not needed
    function word_this(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::THIS_ID, word_names::THIS_NAME);
        $wrd->set_type(phrase_types::THIS, new user_message($this->env->usr1));
        return $wrd;
    }

    function word_prior(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::PRIOR_ID, word_names::PRIOR_NAME);
        $wrd->set_type(phrase_types::PRIOR, new user_message($this->env->usr1));
        return $wrd;
    }

    function word_one(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::ONE_ID, word_names::ONE);
        $wrd->set_type(phrase_types::SCALING_HIDDEN, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word "one" without the scaling type to test the scaling type check
     */
    function word_one_unscaled(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::ONE_ID, word_names::ONE);
        return $wrd;
    }

    /**
     * @return word the scaling symbol "mio" as its own database row, i.e. the from side of
     *              the triple "mio is symbol for million"
     */
    function word_mio_symbol(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::MIO_SHORT_ID, word_names::MIO_SHORT);
        $wrd->set_type(phrase_types::SCALING, new user_message($this->env->usr1));
        return $wrd;
    }

    function word_math(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        return $wrd;
    }

    /**
     * @return word "m", the unit symbol of the metre, which is a symbol of million as well, so
     *              that the choice of the symbol shown behind a number can be tested
     */
    function word_m_symbol(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::M_ID, word_names::M);
        $wrd->set_type(phrase_types::MEASURE, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word "million" with the description used as the tooltip of its symbol "mio"
     */
    function word_million(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::MIO_ID, word_names::MIO);
        $wrd->description = word_names::MIO_COM;
        $wrd->set_type(phrase_types::SCALING, new user_message($this->env->usr1));
        return $wrd;
    }

    function word_mio(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::MIO_ID, word_names::MIO_SHORT);
        $wrd->set_type(phrase_types::SCALING, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word "mio" without the scaling type to test the scaling type check
     */
    function word_mio_unscaled(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::MIO_ID, word_names::MIO_SHORT);
        return $wrd;
    }

    function word_minute(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::MINUTE_ID, word_names::MINUTE);
        return $wrd;
    }

    function word_hour(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::HOUR_ID, word_names::HOUR);
        return $wrd;
    }

    function second(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::SECOND_ID, words::SECOND);
        return $wrd;
    }

    function word_ch(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::CH_ID, words::CH);
        return $wrd;
    }

    /**
     * @return word city to test the verb "is a" / "are" to get the list of cities
     */
    function word_city(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::CITY_ID, word_names::CITY);
        return $wrd;
    }

    /**
     * @return word canton to test the separation of the cantons from the cities based on the same word
     */
    function word_canton(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::CANTON_ID, word_names::CANTON);
        return $wrd;
    }

    /**
     * @return word with id and name of Zurich
     */
    function word_zh(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::ZH_ID, word_names::ZH);
        return $wrd;
    }

    /**
     * @return word with id and name of Bern
     */
    function word_bern(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::BE_ID, word_names::BE);
        return $wrd;
    }

    /**
     * @return word "loss" of the solution_prio cost values e.g. "potential loss"
     */
    function word_loss(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::LOSS_ID, word_names::LOSS);
        return $wrd;
    }

    /**
     * @return word_ui the word "loss" as the frontend receives it e.g. to select the loss column of a chart
     */
    function word_loss_ui(): word_ui
    {
        return new word_ui($this->word_loss()->api_json());
    }

    /**
     * @return word "gain" of the solution_prio gain values e.g. "potential gain"
     */
    function word_gain(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::GAIN_ID, word_names::GAIN);
        return $wrd;
    }

    /**
     * @return word_ui the word "gain" as the frontend receives it e.g. to select the gain column of a chart
     */
    function word_gain_ui(): word_ui
    {
        return new word_ui($this->word_gain()->api_json());
    }

    /**
     * @return word "cost" used e.g. as a mayor table column of the global problems
     */
    function word_cost(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::COST_ID, word_names::COST);
        return $wrd;
    }

    /**
     * @return word with id and name of Geneva
     */
    function word_ge(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::GE_ID, word_names::GE);
        return $wrd;
    }

    /**
     * @return word "expected", the word of a value of the check table of a calculator page
     */
    function word_expected(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::EXPECTED_TEST_ID, words::EXPECTED);
        return $wrd;
    }

    function word_inhabitant(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::INHABITANT_ID, word_names::INHABITANTS);
        $wrd->plural = word_names::INHABITANTS;
        return $wrd;
    }

    function word_parts(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::PARTS_ID, word_names::PARTS);
        return $wrd;
    }

    function word_total(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::TOTAL_ID, words::TOTAL_PRE);
        return $wrd;
    }

    function word_global(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::GLOBAL_ID, word_names::GLOBAL);
        return $wrd;
    }

    function word_problem(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::PROBLEM_ID, word_names::PROBLEM);
        return $wrd;
    }

    function word_potential(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::POTENTIAL_ID, word_names::POTENTIAL);
        return $wrd;
    }

    /**
     * @return word "default" that names the chart type tier shown first
     */
    function word_default(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::DEFAULT_ID, word_names::DEFAULT);
        return $wrd;
    }

    /**
     * @return word "mayor" that names the column tier and the chart type tier of the mayor columns
     */
    function word_mayor(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::MAYOR_ID, word_names::MAYOR);
        return $wrd;
    }

    /**
     * @return word "minor" that names the column tier of the columns shown on a wide screen only
     */
    function word_minor(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::MINOR_ID, word_names::MINOR);
        return $wrd;
    }

    /**
     * @return word "alternative" that names the chart type tier the reader can select instead
     */
    function word_alternative(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::ALTERNATIVE_ID, word_names::ALTERNATIVE);
        return $wrd;
    }

    /**
     * @return word "reason" that heads the column with the cause of a problem row
     */
    function word_reason(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::REASON_ID, word_names::REASON);
        return $wrd;
    }

    /**
     * @return word_ui the word "reason" as the frontend receives it
     */
    function word_reason_ui(): word_ui
    {
        return new word_ui($this->word_reason()->api_json());
    }

    function solution(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::SOLUTION_ID, word_names::SOLUTION);
        return $wrd;
    }

    function word_climate(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::CLIMATE_ID, word_names::CLIMATE);
        return $wrd;
    }

    function word_warmer(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::WARMER_ID, word_names::WARMER);
        return $wrd;
    }

    function word_health(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::HEALTH_ID, word_names::HEALTH);
        $wrd->description = word_names::HEALTH_COM;
        return $wrd;
    }

    function word_populism(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::POPULISM_ID, word_names::POPULISM);
        $wrd->description = word_names::POPULISM_COM;
        return $wrd;
    }

    function word_poverty(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::POVERTY_ID, word_names::POVERTY);
        $wrd->description = word_names::POVERTY_COM;
        return $wrd;
    }

    function word_education(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::EDUCATION_ID, word_names::EDUCATION);
        $wrd->description = word_names::EDUCATION_COM;
        return $wrd;
    }

    /**
     * @return word "human" of the "global happy time points" formula of solution_prio.json
     */
    function word_human(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::HUMAN_ID, word_names::HUMAN);
        return $wrd;
    }

    /**
     * @return word "population" of the "global happy time points" formula of solution_prio.json
     */
    function word_population(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::POPULATION_ID, word_names::POPULATION);
        return $wrd;
    }

    /**
     * @return word the qualifier of a value that is estimated instead of taken from a source
     */
    function word_assumed(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::ASSUMED_ID, word_names::ASSUMED);
        return $wrd;
    }

    /**
     * @return word the tag of the confidence that the range of a value contains the true value
     */
    function word_confidence(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::CONFIDENCE_ID, word_names::CONFIDENCE);
        return $wrd;
    }

    /*
     * the problems and solutions of solution_prio.json that are a word, not a triple
     */

    function word_disinformation(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::DISINFORMATION_ID, word_names::DISINFORMATION);
        $wrd->description = word_names::DISINFORMATION_COM;
        return $wrd;
    }

    function word_research(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::RESEARCH_ID, word_names::RESEARCH);
        $wrd->description = word_names::RESEARCH_COM;
        return $wrd;
    }

    function word_taxes(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::TAXES_ID, word_names::TAXES);
        $wrd->description = word_names::TAXES_COM;
        return $wrd;
    }

    function word_spending(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::SPENDING_ID, word_names::SPENDING);
        $wrd->description = word_names::SPENDING_COM;
        return $wrd;
    }

    function word_happy(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::HAPPY_ID, words::HAPPY);
        return $wrd;
    }

    function word_time(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::TIME_ID, words::TIME);
        return $wrd;
    }

    function word_points(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::POINTS_ID, words::POINTS);
        return $wrd;
    }

    /**
     * @return word "world", e.g. of the world GDP that the potential loss of a problem is calculated from
     */
    function word_world(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::WORLD_ID, word_names::WORLD);
        return $wrd;
    }

    /**
     * @return word "annual", e.g. of the annual share of the GDP that a problem costs
     */
    function word_annual(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::ANNUAL_ID, word_names::ANNUAL);
        return $wrd;
    }

    function word_trillion(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::TRILLION_ID, word_names::TRILLION);
        $wrd->set_type(phrase_types::SCALING, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word "gram", a measure word and the from of the unit triple "gram per kWh"
     */
    function word_gram(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::GRAM_ID, word_names::GRAM);
        $wrd->set_type(phrase_types::MEASURE, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word "CO2", a word of the type chemical formula, whose digits every page shows as subscript
     */
    function word_co2(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::CO2_ID, word_names::CO2);
        $wrd->set_type(phrase_types::CHEMICAL_FORMULA, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word "kWh", a measure word and the to of the unit triple "gram per kWh"
     */
    function word_kwh(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::KWH_ID, word_names::KWH);
        $wrd->set_type(phrase_types::MEASURE, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word "kWp", the to of the unit triple "kWh per kWp"
     */
    function word_kwp(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::KWP_ID, word_names::KWP);
        return $wrd;
    }

    /**
     * @return word "MWh", the to of the unit triple "CHF per MWh"
     */
    function word_mwh(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::MWH_ID, word_names::MWH);
        return $wrd;
    }

    /**
     * @return word "kilowatt", the from of the product unit "kilowatt hour"
     */
    function word_kilowatt(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::KILOWATT_ID, word_names::KILOWATT);
        return $wrd;
    }

    /**
     * @return word "a", the symbol of year
     */
    function word_year_symbol(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::YEAR_SYMBOL_ID, word_names::YEAR_SYMBOL);
        return $wrd;
    }

    /**
     * @return word "duration unit", the to side of the qualifier year (duration unit)
     */
    function word_duration_unit(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::DURATION_UNIT_ID, word_names::DURATION_UNIT);
        return $wrd;
    }

    /**
     * @return word "kWh/kWp·a", the own symbol of the unit "kilowatthours per kilowatt peak and year"
     */
    function word_kwh_per_kwp_year_symbol(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::KWH_PER_KWP_YEAR_SYMBOL_ID, word_names::KWH_PER_KWP_YEAR_SYMBOL);
        return $wrd;
    }

    function word_billion(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::BILLION_ID, word_names::BILLION);
        $wrd->set_type(phrase_types::SCALING, new user_message($this->env->usr1));
        return $wrd;
    }

    function word_chf(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(words::CHF_ID, words::CHF);
        return $wrd;
    }

    function euro(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::EURO_ID, word_names::EURO);
        return $wrd;
    }

    function word_eur(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::EUR_ID, word_names::EUR);
        $wrd->set_type(phrase_types::MEASURE, new user_message($this->env->usr1));
        return $wrd;
    }

    /**
     * @return word "GDP", which names what is measured and not the unit, so it is typed
     *              "measure non unit" to describe the number like a unit in a value table
     */
    function word_gdp(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::GDP_ID, word_names::GDP);
        $wrd->set_type(phrase_types::MEASURE_NON_UNIT, new user_message($this->env->usr1));
        return $wrd;
    }

    function word_usd(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::USD_ID, word_names::USD);
        return $wrd;
    }

    /**
     * @return word the dollar sign "$" used as an alias of "US dollar"
     */
    function word_dollar(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::DOLLAR_ID, word_names::DOLLAR);
        return $wrd;
    }

    /**
     * @return word the "€" euro sign word, the euro equivalent of word_dollar ("$")
     */
    function word_euro_sign(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::EURO_SIGN_ID, word_names::EURO_SIGN);
        return $wrd;
    }

    /**
     * @return word_ui the "Euro" word with its related phrases (alias, symbol, in EUR and the
     * "is a currency" triple) - the euro equivalent of us_dollar_related_ui
     */
    function euro_related_ui(): word_ui
    {
        $t_phr = new test_phrases($this->env);
        $wrd = new word_ui($this->euro()->api_json());
        $wrd->phr_lst = $t_phr->list_euro_related_ui();
        return $wrd;
    }

    /**
     * @return word_ui the "currency" word with its related phrases, used to show the
     * children (subclasses) of the word, e.g. "Euro" and "Swiss franc" are a currency
     */
    function currency_related_ui(): word_ui
    {
        $t_phr = new test_phrases($this->env);
        $wrd = new word_ui($this->currency()->api_json());
        $wrd->plural = word_names::CURRENCIES;
        $wrd->phr_lst = $t_phr->list_currency_ui();
        return $wrd;
    }

    /**
     * @return word_ui the "currency" word with a single child, used to show the
     * single-child case of the "children of word" component, e.g. "Euro is a currency"
     */
    function single_currency_related_ui(): word_ui
    {
        $t_phr = new test_phrases($this->env);
        $wrd = new word_ui($this->currency()->api_json());
        $wrd->plural = word_names::CURRENCIES;
        $wrd->phr_lst = $t_phr->list_single_currency_ui();
        return $wrd;
    }

    /**
     * @return word the "currency" word, the common parent of "Swiss franc", "Euro" and "US Dollar"
     *              used to test word::similar
     */
    function currency(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::CURRENCY_ID, word_names::CURRENCY);
        return $wrd;
    }

    function word_htp(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::HTP_ID, word_names::HTP);
        $wrd->set_type(phrase_types::MEASURE, new user_message($this->env->usr1));
        return $wrd;
    }

    function word_company(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::COMPANY_ID, word_names::COMPANY);
        return $wrd;
    }

    function word_abb(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::ABB_ID, word_names::ABB);
        return $wrd;
    }

    function word_vestas(): word
    {
        $wrd = new word($this->env->usr1);
        $wrd->set(word_names::VESTAS_ID, word_names::VESTAS);
        return $wrd;
    }

    /**
     * @return word_ui "company" with the related stock triples as loaded with the word
     *                 from the backend e.g. to test that the related phrases are sorted
     *                 by the impact which is the market capitalisation for stocks
     */
    function company_related_ui(): word_ui
    {
        $t_phr = new test_phrases($this->env);
        $wrd = new word_ui($this->word_company()->api_json());
        $wrd->phr_lst = $t_phr->list_company_related_ui();
        return $wrd;
    }

    function words_canton_zh_inhabitants(): array
    {
        return [word_names::ZH, word_names::CANTON, word_names::INHABITANTS, word_names::MIO];
    }

    /**
     * @return word_list with some basic words for unit testing
     */
    function word_list(): word_list
    {
        $lst = new word_list($this->env->usr1);
        $lst->add($this->word());
        $lst->add($this->word_const());
        $lst->add($this->word_pi_symbol());
        $lst->add($this->word_e_symbol());
        return $lst;
    }

    /**
     * @return word_list with only a word without any configuration e.g. to test that the export leaves it out
     */
    function word_list_without_cfg(): word_list
    {
        $lst = new word_list($this->env->usr1);
        $lst->add($this->word_name_only());
        return $lst;
    }

    /**
     * @return word_list with a few words for unit testing
     */
    function word_list_short(): word_list
    {
        $lst = new word_list($this->env->usr1);
        $lst->add($this->word());
        $lst->add($this->word_pi());
        return $lst;
    }

    /**
     * @return word_list with at least one word of each type for unit testing
     */
    function word_list_all_types(): word_list
    {
        $lst = new word_list($this->env->usr1);
        $lst->add($this->word());
        $lst->add($this->word_const());
        $lst->add($this->word_pi());
        $lst->add($this->word_cf());
        $lst->add($this->word_diameter());
        $lst->add($this->word_e_symbol());
        $lst->add($this->word_year());
        $lst->add($this->word_2019());
        $lst->add($this->word_2020());
        $lst->add($this->word_percent());
        $lst->add($this->word_math());
        $lst->add($this->word_one());
        $lst->add($this->word_mio());
        $lst->add($this->word_minute());
        $lst->add($this->second());
        $lst->add($this->word_ch());
        $lst->add($this->word_city());
        $lst->add($this->word_canton());
        $lst->add($this->word_zh());
        $lst->add($this->word_bern());
        $lst->add($this->word_ge());
        $lst->add($this->word_inhabitant());
        $lst->add($this->word_parts());
        $lst->add($this->word_total());
        $lst->add($this->word_problem());
        $lst->add($this->word_global());
        $lst->add($this->word_potential());
        $lst->add($this->word_climate());
        $lst->add($this->word_warmer());
        $lst->add($this->word_health());
        $lst->add($this->word_populism());
        $lst->add($this->word_poverty());
        $lst->add($this->word_education());
        $lst->add($this->word_happy());
        $lst->add($this->word_time());
        $lst->add($this->word_points());
        $lst->add($this->word_trillion());
        $lst->add($this->word_billion());
        $lst->add($this->word_chf());
        $lst->add($this->word_eur());
        $lst->add($this->word_usd());
        $lst->add($this->word_htp());
        $lst->add($this->word_company());
        $lst->add($this->word_abb());
        return $lst;
    }

    function word_list_ui(): word_list_ui
    {
        $tl = new test_lib();
        return $tl->list_to_ui($this->word_list_all_types(), [api_types::INCL_PHRASES]);
    }


    /*
     * speed tests
     */

    /**
     * create a new word with a random id e.g. for speed testing
     *
     * @param int|null $id a given sequence number to assure that the word name is unique
     * @return word the created word object
     */
    function random(?int $id = null): word
    {
        global $sys;

        if ($id == null) {
            $id = $this->env->next_seq_nbr();
        }
        $test_usr = $this->env->usr1;

        $wrd = new word($test_usr);
        $wrd->id = $id;
        $wrd->set_name(word_names::TEST_SPEED_PREFIX . $id);

        $type_id = rand(1, $sys->typ_lst->phr_typ->count());
        $wrd->set_type_id($type_id, new user_message($test_usr));
        return $wrd;
    }

}