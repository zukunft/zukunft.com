<?php

/*

    test/create/test_objects.php - base parameters for creating the test objects
    ----------------------------

    TODO Prio 2 create all test object from these classes like test_values
    TODO Prio 3 shorten the names e.g. if the phrase is most often used use the function name canton() for the phrase

    object adding, loading and testing functions

    create_* to create an object mainly used to shorten the code in unit tests
    add_* to create an object and save it in the database to prepare the testing (not used for all classes)
    load_* just load the object, but does not create the object
    test_* additional creates the object if needed and checks if it has been persistent

    * is for the name of the class, so the long name e.g. word not wrd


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
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::API_OBJECT . 'ui_config.php';
include_once paths::API_OBJECT . 'api_message.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_COMPONENT . 'component.php';
include_once paths::MODEL_COMPONENT . 'component_link.php';
include_once paths::MODEL_COMPONENT . 'component_list.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_link.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_HELPER . 'db_cache.php';
include_once paths::MODEL_HELPER . 'type_lists.php';
include_once paths::MODEL_LOG . 'change_log_list.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_REF . 'ref.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_VIEW . 'term_view.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST . 'refs.php';
include_once paths::SHARED_CONST . 'sources.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'change_fields.php';
include_once paths::SHARED_ENUM . 'foaf_direction.php';
include_once paths::SHARED_ENUM . 'source_types.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'url_var.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CREATE . 'test_pinned_ids.php';
//include_once test_paths::UNIT_WRITE . 'a_selected_test.php';
include_once test_paths::UNIT_WRITE . 'component_link_write_tests.php';
include_once test_paths::UNIT_WRITE . 'component_write_tests.php';
include_once test_paths::UNIT_WRITE . 'formula_link_write_tests.php';
include_once test_paths::UNIT_WRITE . 'formula_write_tests.php';
include_once test_paths::UNIT_WRITE . 'group_write_tests.php';
include_once test_paths::UNIT_WRITE . 'source_write_tests.php';
include_once test_paths::UNIT_WRITE . 'triple_write_tests.php';
include_once test_paths::UNIT_WRITE . 'value_write_tests.php';
include_once test_paths::UNIT_WRITE . 'view_write_tests.php';
include_once test_paths::UNIT_WRITE . 'view_relation_write_tests.php';
include_once test_paths::UNIT_WRITE . 'view_link_write_tests.php';
include_once test_paths::UNIT_WRITE . 'word_write_tests.php';
//include_once test_paths::UTILS . 'all_tests.php';
include_once test_paths::UTILS . 'test_base.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\api\ui_config;
use Zukunft\ZukunftCom\main\php\api\api_message;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\component\component_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_lists;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\source_types;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\unit_write\a_selected_test;
use Zukunft\ZukunftCom\test\php\unit_write\component_link_write_tests;
use Zukunft\ZukunftCom\test\php\unit_write\component_write_tests;
use Zukunft\ZukunftCom\test\php\unit_write\formula_link_write_tests;
use Zukunft\ZukunftCom\test\php\unit_write\formula_write_tests;
use Zukunft\ZukunftCom\test\php\unit_write\group_write_tests;
use Zukunft\ZukunftCom\test\php\unit_write\source_write_tests;
use Zukunft\ZukunftCom\test\php\unit_write\triple_write_tests;
use Zukunft\ZukunftCom\test\php\unit_write\value_write_tests;
use Zukunft\ZukunftCom\test\php\unit_write\view_link_write_tests;
use Zukunft\ZukunftCom\test\php\unit_write\view_relation_write_tests;
use Zukunft\ZukunftCom\test\php\unit_write\view_write_tests;
use Zukunft\ZukunftCom\test\php\unit_write\word_write_tests;
use Zukunft\ZukunftCom\test\php\utils\all_tests;
use Zukunft\ZukunftCom\test\php\utils\test_base;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class test_db_load
{

    /*
     * init
     */

    // use the global test environment
    private test_cleanup $env;

    // the fixed rows of each class as read by csv_recreate after the database reset,
    // so that csv_leftover_check can name the rows that the write tests have left behind
    // (also read by installation_check before the tests of an installed pod)
    private array $rows_after_reset = [];

    // the tests that the message of csv_leftover_check names
    const string TESTS_WRITE = 'write tests';
    const string TESTS_INSTALLATION = 'installation tests';

    // the classes whose rows have a change log that the leftover check can show
    // (see change_log_list::table_field_to_query_name)
    const array LOGGED_ROW_CLASSES = [
        word::class,
        triple::class,
        verb::class,
        group::class,
        value::class,
        result::class,
        formula::class,
        source::class,
        view::class,
        component::class,
        ref::class,
        user::class,
    ];

    function __construct(test_cleanup $env)
    {
        $this->env = $env;
    }


    /*
     * word
     */

    /**
     * create a simple word without database saving
     *
     * @param user_message $msg to collect the messages and with the user that should be owner (default is used if not set)
     * @param string $wrd_name the name of the word which should be loaded
     * @return word the word with the name set
     */
    function create_word(user_message $msg, string $wrd_name): word
    {
        $this->set_user($msg);
        $wrd = new word($msg->usr);
        $wrd->set_name($wrd_name);
        return $wrd;
    }

    /**
     * save a simple word in the database
     *
     * @param user_message $msg to collect the messages and with the user that should be owner (default is used if not set)
     * @param string $wrd_name the name of the word, which should be loaded
     * @param string|null $wrd_type_code_id the id of the predefined word type which the new word should have
     * @return word the word that is saved in the database by name
     */
    function add_word(
        user_message $msg,
        string       $wrd_name,
        ?string      $wrd_type_code_id = null
    ): word
    {
        global $sys;
        $this->set_user($msg);

        // add the word only if it does not yet exist
        $wrd = $this->load_word($msg, $wrd_name);
        if ($wrd->id() == 0) {
            $wrd->set_name($wrd_name);
            if (!$wrd->save($msg)) {
                log_err('add word failed due to: ' . $msg->text());
            }
        }

        // report if failed
        if ($wrd->id <= 0) {
            log_err('Cannot create word ' . $wrd_name);
        }

        // include if it has been excluded
        if ($wrd->id > 0) {
            if ($wrd->excluded) {
                $wrd->include();
                if (!$wrd->save($msg)) {
                    log_err('cannot include word ' . $wrd->dsp_id() . ' due to ' . $msg->text());
                }
            }
        }

        // set type if requested
        if ($wrd_type_code_id != null) {
            $wrd->type_id = $sys->typ_lst->phr_typ->id($wrd_type_code_id);
            if (!$wrd->save($msg)) {
                log_err('add formula failed due to: ' . $msg->text());
            }
        }

        return $wrd;
    }

    /**
     * load a word from the database
     *
     * @param user_message $msg to collect the messages and with the user that should be owner (default is used if not set)
     * @param string $wrd_name the name of the word which should be loaded
     * @param user|null $usr to load the word from the view of another user than the message user
     * @return word the word loaded from the database by name
     */
    function load_word(user_message $msg, string $wrd_name, ?user $usr = null): word
    {
        $this->set_user($msg);
        $wrd = new word($usr ?? $msg->usr);
        $wrd->load_by_name($wrd_name, $msg);
        return $wrd;
    }

    /**
     * check if a word object could have been added to the database
     *
     * @param user_message $msg to collect the test fail messages and with the user that should be owner (default is used if not set)
     * @param string $wrd_name the name of the word which should be loaded
     * @param string|null $wrd_type_code_id the id of the predefined word type which the new word should have
     * @return word the word that is saved in the database by name
     */
    function test_word(
        user_message $msg,
        string       $wrd_name,
        ?string      $wrd_type_code_id = null
    ): word
    {
        $this->set_user($msg);
        // run each test even if previous tests have failed
        $add_msg = new user_message($msg->usr);
        $wrd = $this->add_word($add_msg, $wrd_name, $wrd_type_code_id);
        $this->env->assert('test_word', $wrd->name(), $wrd_name, test_base::TIMEOUT_LIMIT_DB_MULTI);
        $msg->merge($add_msg); // collect the messages
        return $wrd;
    }


    /*
     * triple test creation
     */

    /**
     * load a triple by the linked phrase ids without creating it
     *
     * @param user_message $msg to collect the test fail messages and with the user that should be owner (default is used if not set)
     * @param string $from_name the name of child phrase
     * @param string $verb_code_id the code id of the predicate
     * @param string $to_name the name of parent phrase
     * @return triple
     */
    function load_triple(
        user_message $msg,
        string       $from_name,
        string       $verb_code_id,
        string       $to_name
    ): triple
    {
        global $sys;
        $this->set_user($msg);

        $wrd_from = $this->load_word($msg, $from_name);
        $wrd_to = $this->load_word($msg, $to_name);
        $from = $wrd_from->phrase();
        $to = $wrd_to->phrase();

        $vrb = $sys->verb($verb_code_id);

        $lnk_test = new triple($msg->usr);
        if ($from->id() > 0 and $to->id() > 0) {
            // check if the forward link exists
            $lnk_test->load_by_link_id($from->id(), $msg, $vrb->id(), $to->id());
        }
        return $lnk_test;
    }

    /**
     * create a simple triple without database saving
     *
     * @param user_message $msg to collect the messages and with the user that should be owner (default is used if not set)
     * @param string $from_name
     * @param string $verb_code_id
     * @param string $to_name
     * @param user|null $test_usr
     * @return triple
     */
    function create_triple(
        user_message $msg,
        string       $from_name,
        string       $verb_code_id,
        string       $to_name,
        ?user        $test_usr = null): triple
    {
        global $sys;
        $this->set_user($msg);

        $wrd_from = $this->create_word($msg, $from_name);
        $wrd_to = $this->create_word($msg, $to_name);
        $from = $wrd_from->phrase();
        $to = $wrd_to->phrase();

        $vrb = $sys->verb($verb_code_id);

        $lnk_test = new triple($msg->usr);
        $lnk_test->set_from($from);
        $lnk_test->set_verb($vrb);
        $lnk_test->set_to($to);
        return $lnk_test;
    }

    /**
     * check if a triple exists and if not create it if requested
     *
     * @param user_message $msg to collect the test fail messages and with the user that should be owner (default is used if not set)
     * @param string $from_name a phrase name
     * @param string $to_name a phrase name
     * @param string $target the expected name of the triple
     * @param string $name_given the name that the triple should be set to
     * @param bool $auto_create if true the related words should be created if the phrase does not exist
     * @return triple the loaded or created triple
     */
    function test_triple(
        user_message $msg,
        string $from_name,
        string $verb_code_id,
        string $to_name,
        string $target = '',
        string $name_given = '',
        bool   $auto_create = true
    ): triple
    {
        global $sys;
        $this->set_user($msg);
        // run each test even if previous tests have failed
        $add_msg = new user_message($msg->usr);

        $result = new triple($msg->usr);

        // load the phrases to link and create words if needed
        $from = $this->load_phrase($from_name, $add_msg);
        if ($from->id() == 0 and $auto_create) {
            $from = $this->add_word($add_msg, $from_name)->phrase();
        }
        if ($from->id() == 0) {
            log_err('Cannot get phrase ' . $from_name);
        }
        $to = $this->load_phrase($to_name, $add_msg);
        if ($to->id() == 0 and $auto_create) {
            $to = $this->add_word($add_msg, $to_name)->phrase();
        }
        if ($to->id() == 0) {
            log_err('Cannot get phrase ' . $to_name);
        }

        // load the verb
        $vrb = $sys->verb($verb_code_id);

        // check if the triple exists or create a new if needed
        $trp = new triple($msg->usr);
        if ($vrb == null) {
            log_err("Phrases " . $from_name . " and " . $to_name . " cannot be created");
        } else {
            if ($from->id() == 0 or $vrb->id() == 0 or $to->id() == 0) {
                log_err("Phrases " . $from_name . " and " . $to_name . " cannot be created");
            } else {
                // check if the forward link exists
                $trp->load_by_link_id($from->id(), $msg, $vrb->id(), $to->id());
                if ($trp->id() > 0) {
                    // refresh the given name if needed
                    if ($name_given <> '' and $trp->name(true) <> $name_given) {
                        $trp->name_given = $name_given;
                        $trp->set_name($name_given);
                        if (!$trp->save($msg)) {
                            log_err('save triple failed due to: ' . $msg->get_last_message());
                        }
                        $trp->load_by_id($trp->id(), $msg);
                    }
                    $result = $trp;
                } else {
                    // check if the backward link exists
                    $trp->set_from($to);
                    $trp->set_verb($vrb);
                    $trp->set_to($from);
                    $trp->set_user($msg->usr);
                    $trp->load_by_link_id($to->id(), $add_msg, $vrb->id(), $from->id());
                    $result = $trp;
                    // create the link if requested
                    if ($trp->id() <= 0 and $auto_create) {
                        $trp->set_from($from);
                        $trp->set_verb($vrb);
                        $trp->set_to($to);
                        if ($trp->name(true) <> $name_given) {
                            $trp->name_given = $name_given;
                            $trp->set_name($name_given);
                        }
                        if (!$trp->save($add_msg)) {
                            log_err('save triple failed due to: ' . $add_msg->text());
                        }
                        $trp->load_by_id($trp->id(), $add_msg);
                    }
                }
            }
        }

        // assume the target name if not given
        $result_text = '';
        if ($trp->id() > 0) {
            $result_text = $trp->name(true);
            if ($target == '') {
                $target = $trp->name(true);
            }
        }

        $this->env->assert('test_triple', $result_text, $target, test_base::TIMEOUT_LIMIT_DB);
        $msg->merge($add_msg); // collect the messages
        return $result;
    }

    function del_triple(
        user_message $msg,
        string $from_name,
                        string $verb_code_id,
                        string $to_name
    ): bool
    {
        $del_msg = new user_message($this->env->usr1); // a fresh message per try that is merged into $msg, see docs/llm/dependent-errors.md
        $trp = $this->load_triple($del_msg, $from_name, $verb_code_id, $to_name);
        $result = false;
        if ($trp->id() <> 0) {
            $trp->del($del_msg);
            $result = true;
        }
        $msg->merge($del_msg);
        return $result;
    }

    function del_triple_by_name(string $name): bool
    {
        $msg = new user_message();
        $trp = new triple($msg->usr);
        $trp->load_by_name($name, $msg);
        if ($trp->id() <> 0) {
            $trp->del(new user_message($this->env->usr1));
            return true;
        } else {
            return false;
        }
    }


    /*
     * group test creation
     */

    /**
     * load a word from the database
     *
     * @param string $grp_name the name of the group which should be loaded
     * @param user|null $test_usr if not null the user for whom the word should be created to test the user sandbox
     * @return group the group loaded from the database by name
     */
    function load_group(string $grp_name, ?user $test_usr = null): group
    {
        $msg = new user_message();
        if ($test_usr == null) {
            $test_usr = $this->env->usr1;
        }
        $grp = new group($test_usr);
        $grp->load_by_name($grp_name, $msg);
        return $grp;
    }

    /**
     * create group object based on the phrase list without using the database
     *
     * @param phrase_list $phr_lst with the phrases to identify the group
     * @param user|null $test_usr if not null the user for whom the word should be created to test the user sandbox
     * @return group the word with the name set
     */
    function create_group(phrase_list $phr_lst, ?user $test_usr = null): group
    {
        if ($test_usr == null) {
            $test_usr = $this->env->usr1;
        }
        $grp = new group($test_usr);
        $grp->set_phrase_list($phr_lst);
        return $grp;
    }

    /**
     * save the just created group object in the database
     *
     * @param array $phr_names with the phrases to identify the group
     * @param string $grp_name the group name that should be used
     * @param user|null $test_usr if not null the user for whom the word should be created to test the user sandbox
     * @return group the group that is saved in the database by name
     */
    function add_group(array $phr_names, string $grp_name, ?user $test_usr = null): group
    {
        $msg = new user_message();
        if ($test_usr == null) {
            $test_usr = $this->env->usr1;
        }
        $grp = $this->load_group($grp_name);
        if (!$grp->is_saved()) {
            $phr_lst = new phrase_list($test_usr);
            $phr_lst->load_by_names($phr_names, $msg);
            $grp = $this->create_group($phr_lst, $test_usr);
            $grp->set_name($grp_name);
            $msg = new user_message($test_usr);
            if (!$grp->save($msg)) {
                log_err('add group failed due to: ' . $msg->text());
            }
        }
        return $grp;
    }

    /**
     * check if a group object could have been added to the database
     *
     * @param array $phr_names with the phrases to identify the group
     * @param string $grp_name the group name that should be used
     * @param user|null $test_usr if not null the user for whom the word should be created to test the user sandbox
     * @return group the group that is saved in the database
     */
    function test_group(array $phr_names, string $grp_name, ?user $test_usr = null): group
    {
        $grp = $this->add_group($phr_names, $grp_name, $test_usr);
        $this->env->assert('test_group', $grp->name(), $grp_name);
        return $grp;
    }


    /*
     * formula test creation
     */

    /**
     * create a new formula e.g. for unit testing with a given type
     *
     * @param string $frm_name the name of the formula that should be created
     * @param int $id to force setting the id for unit testing
     * @param string|null $frm_type_code_id the id of the predefined formula type which the new formula should have
     * @param user|null $test_usr if not null the user for whom the formula should be created to test the user sandbox
     * @return formula the created formula object
     */
    function new_formula(string $frm_name, int $id = 0, ?string $frm_type_code_id = null, ?user $test_usr = null): formula
    {
        global $sys;

        if ($id == null) {
            $id = $this->env->next_seq_nbr();
        }
        if ($test_usr == null) {
            $test_usr = $this->env->usr1;
        }

        $frm = new formula($test_usr);
        $frm->id = $id;
        $frm->set_name($frm_name);

        if ($frm_type_code_id != null) {
            $frm->type_id = $sys->typ_lst->frm_typ->id($frm_type_code_id);
        }
        return $frm;
    }

    function load_formula(string $frm_name): formula
    {
        $msg = new user_message();
        $frm = new formula($this->env->usr1);
        $frm->load_by_name($frm_name, $msg);
        return $frm;
    }

    /**
     * get or create a formula
     */
    function add_formula(
        string       $frm_name,
        string       $frm_text,
        user_message $msg
    ): formula
    {
        $frm = $this->load_formula($frm_name);
        if ($frm->id() == 0) {
            $frm->set_name($frm_name);
        }
        // update also an existing formula if the expression differs, because returning a
        // formula with another expression than requested would silently change the test setup
        if ($frm->id() == 0 or $frm->usr_text != $frm_text) {
            // use the setter, because it marks the ref text as dirty, so that the ref text of
            // a loaded formula is regenerated and not kept based on the previous expression
            $frm->set_user_text($frm_text, $msg);
            $frm->save($msg);
            // TODO Prio 1 add this check to all add functions
            if (!$msg->is_ok()) {
                $reason = $msg->all_message_text();
                log_warning('add formula failed due to: ' . $reason);
            }
        }

        // include if it has been excluded
        if ($frm->id() > 0) {
            if ($frm->excluded) {
                $frm->include();
                if (!$frm->save($msg)) {
                    log_err('cannot include formula ' . $frm->dsp_id() . ' due to ' . $msg->text());
                }
            }
        }

        return $frm;
    }

    function test_formula(
        user_message $msg,
        string       $frm_name,
        string       $frm_text
    ): formula
    {
        $this->set_user($msg);
        // run each test even if previous tests have failed
        $add_msg = new user_message($msg->usr);
        $frm = $this->add_formula($frm_name, $frm_text, $add_msg);
        // adding the formula writes to the database, so a db timeout is used to avoid a false timeout
        $this->env->assert('formula', $frm->name(), $frm_name, $this->env::TIMEOUT_LIMIT_DB);
        $msg->merge($add_msg); // collect the messages
        return $frm;
    }


    /*
     * reference test creation
     */

    function load_ref(string $wrd_name, string $type_name, user_message $msg): ref
    {
        $wrd = $this->load_word($msg, $wrd_name);
        $phr = $wrd->phrase();

        global $sys;
        $ref = new ref($this->env->usr1);
        if ($phr->id() != 0) {
            // TODO Prio 2 check if type name is the code id or really the name
            $ref->load_by_link_ids($phr->id(), $sys->typ_lst->ref_typ->id($type_name), $msg);
        }
        return $ref;
    }

    function add_ref(
        user_message $msg,
        string       $wrd_name,
        string       $external_key,
        string       $type_name
    ): ref
    {
        global $sys;
        $wrd = $this->test_word($msg, $wrd_name);
        $phr = $wrd->phrase();
        $ref = $this->load_ref($wrd->name(), $type_name, $msg);
        if ($ref->id() == 0) {
            $ref->set_phrase($phr);
            // TODO Prio 2 check if type name is the code id or really the name
            $ref->set_predicate_id($sys->typ_lst->ref_typ->id($type_name));
            $ref->set_external_key($external_key);
            $msg = new user_message($this->env->usr1);
            if (!$ref->save($msg)) {
                log_err('add ref failed due to: ' . $msg->get_last_message());
            }
        }
        return $ref;
    }

    function test_ref(
        user_message $msg,
        string       $wrd_name,
        string       $external_key,
        string       $type_name
    ): ref
    {
        $ref = $this->add_ref($msg, $wrd_name, $external_key, $type_name);
        $target = $external_key;
        $this->env->assert('ref', $ref->get_external_key(), $target);
        return $ref;
    }

    function load_phrase(string $phr_name, user_message $msg): phrase
    {
        $phr = new phrase($this->env->usr1);
        $phr->load_by_name($phr_name, $msg);
        $phr->load_obj($msg);
        return $phr;
    }

    /**
     * test if a phrase with the given name exists, but does not create it, if it has not yet been created
     * @param string $phr_name name of the phrase to test
     * @return phrase the loaded phrase object
     */
    function test_phrase(
        string       $phr_name,
        user_message $msg
    ): phrase
    {
        $phr = $this->load_phrase($phr_name, $msg);
        $this->env->assert('phrase', $phr->name(true), $phr_name);
        return $phr;
    }

    /**
     * create a phrase list object based on an array of strings
     */
    function load_word_list(array $array_of_word_str): word_list
    {
        $msg = new user_message();
        $wrd_lst = new word_list($this->env->usr1);
        $wrd_lst->load_by_names($array_of_word_str, $msg);
        return $wrd_lst;
    }

    function test_word_list(array $array_of_word_str): word_list
    {
        $wrd_lst = $this->load_word_list($array_of_word_str);
        $target = '"' . implode('","', $array_of_word_str) . '"';
        $result = $wrd_lst->name();
        $this->env->assert(', word list', $result, $target);
        return $wrd_lst;
    }

    /**
     * create a phrase list object based on an array of strings
     */
    function load_phrase_list(array $array_of_word_str): phrase_list
    {
        $msg = new user_message();
        $phr_lst = new phrase_list($this->env->usr1);
        $phr_lst->load_by_names($array_of_word_str, $msg);
        return $phr_lst;
    }

    function test_phrase_list(array $array_of_word_str): phrase_list
    {
        $phr_lst = $this->load_phrase_list($array_of_word_str);
        $target = '"' . implode('","', $array_of_word_str) . '"';
        $result = $phr_lst->dsp_name();
        $this->env->assert(', phrase list', $result, $target);
        return $phr_lst;
    }

    /**
     * load a phrase group by the list of phrase names
     *
     * a value is named by its complete group, so a group built from a list that misses one name
     * names another value: without the test word the group of a test value is the group of the
     * seed phrases alone, and the number written to it stays on their page, because the cleanup
     * refuses to delete a value by an incomplete name (see test_objects::cleanup_objects)
     *
     * a missing name returns the empty group instead of null, so that a caller can name the group
     * in its test name without a null check and a value saved with it is refused
     *
     * @param array $array_of_phrase_str with the names of the words or triples
     * @return group the group of all given phrases or the empty group if one of them is missing
     */
    function load_phrase_group(array $array_of_phrase_str): group
    {
        $msg = new user_message(); // a test builder is an entry point, so it creates the message the conversion reports into
        $result = new group($this->env->usr1);
        $phr_lst = $this->load_phrase_list($array_of_phrase_str);
        $missing = array_diff($array_of_phrase_str, $phr_lst->names());
        $test_name = 'the phrases "' . implode('","', $array_of_phrase_str) . '" of the group exist';
        if ($this->env->assert($test_name, implode(',', $missing), '')) {
            $result = $phr_lst->get_grp_id($msg) ?? $result;
        }
        return $result;
    }

    /**
     * load a phrase group by the name
     * which can be either the name set by the users
     * or the automatically created name based on the phrases
     * @param string $phrase_group_name
     * @return group
     */
    function load_phrase_group_by_name(string $phrase_group_name): group
    {
        $msg = new user_message();
        $phr_grp = new group($this->env->usr1);
        $phr_grp->name = $phrase_group_name;
        $phr_grp->load_by_obj_vars($msg);
        return $phr_grp;
    }

    /**
     * create the phrase group of the given phrases with the given name, which is not saved (see add_group)
     * @param array $array_of_phrase_str the phrase names
     * @param string $name the name that should be shown to the user
     * @return group the phrase group object with the id of its phrases
     */
    function add_phrase_group(array $array_of_phrase_str, string $name, user_message $msg): group
    {
        $grp = new group($this->env->usr1);
        // without save, because get_by_phrase_list cannot yet save a group name (see its TODO), and the tests use
        // only the id of the phrases and the name of the object; the named group in the database is add_group
        $grp->get_by_phrase_list($this->load_phrase_list($array_of_phrase_str), $msg, $name, '', false);
        return $grp;
    }

    /**
     * delete a phrase group from the database
     * @param string $phrase_group_name the name that should be shown to the user
     * @return bool true if the phrase group has been deleted
     */
    function del_phrase_group(string $phrase_group_name): bool
    {
        $msg = new user_message($this->env->usr1);
        $phr_grp = $this->load_phrase_group_by_name($phrase_group_name);
        return $phr_grp->del($msg);
    }

    /**
     * @param user $usr the user for whom the value is loaded
     * @param int|string $id the group id of the value: the 64-bit integer of a prime group or the text key
     * @return value the loaded value
     */
    function load_value_by_id(user $usr, int|string $id): value
    {
        $msg = new user_message();
        $val = new value($this->env->usr1);
        $val->load_by_id($id, $msg);
        return $val;
    }

    function load_value(array $array_of_word_str): value
    {
        $msg = new user_message();

        // the time separation is done here until there is a phrase series value table that can be used also to time phrases
        $phr_lst = $this->load_phrase_list($array_of_word_str);
        $phr_grp = $phr_lst->get_grp_id($msg);

        $val = new value($this->env->usr1);
        if ($phr_grp == null) {
            log_warning('Cannot get phrase group for ' . $phr_lst->dsp_id());
        } else {
            $val->load_by_grp($phr_grp, $msg);
        }
        return $val;
    }

    /**
     * @param array $array_of_word_str the names of the phrases of a value
     * @return bool true if at least one name is a test row e.g. "System Test Word Share"
     */
    function has_test_word_name(array $array_of_word_str): bool
    {
        foreach ($array_of_word_str as $wrd_txt) {
            if (str_contains($wrd_txt, test_base::TEST_ROW_NAME_PART)) {
                return true;
            }
        }
        return false;
    }

    function add_value(array $array_of_word_str, float $target): value
    {
        $val = $this->load_value($array_of_word_str);
        if (!$val->is_saved()) {
            $msg = new user_message($this->env->usr1);
            $phr_lst = $this->load_phrase_list($array_of_word_str);
            $phr_grp = $phr_lst->get_grp_id($msg);

            // add missing words
            if (count($array_of_word_str) > $phr_lst->count()) {
                foreach ($array_of_word_str as $wrd_txt) {
                    $this->add_word($msg, $wrd_txt);
                }
                // retry
                $phr_lst = $this->load_phrase_list($array_of_word_str);
                $phr_grp = $phr_lst->get_grp_id($msg);
            }

            // getting the latest value if selected without time phrase should be done when reading the value
            //$time_phr = $phr_lst->time_useful();
            //$phr_lst->ex_time();

            $val = new value($this->env->usr1);
            if ($phr_grp == null) {
                log_err('Cannot get phrase group for ' . $phr_lst->dsp_id());
            } else {
                $val->set_grp($phr_grp);
            }
            $val->set_number($target);
            if (!$val->save($msg)) {
                log_err('add value failed due to: ' . $msg->get_last_message());
            } else {
                // so that the cleanup removes the value again (see test_cleanup::cleanup)
                $this->env->test_val_ids[] = $val->id();
            }
        } elseif ($this->has_test_word_name($array_of_word_str)) {
            // a value of a test word that a stopped run has left e.g. by a ^C during the xbrl write
            // tests is not added again, so it is registered also, because otherwise the cleanup keeps
            // the value and with it its test words; a value of only seed words is never registered
            $this->env->test_val_ids[] = $val->id();
        }

        return $val;
    }

    function test_value(array $array_of_word_str, float $target): value
    {
        $val = $this->add_value($array_of_word_str, $target);
        // reloaded, because the number of the added object is the one that has been set and not the one in the database
        $val_db = $this->load_value($array_of_word_str);
        $result = $val_db->get_value();
        $db_info = $val_db->is_saved() ? '' : 'no row found for user ' . $this->env->usr1->name;
        $this->env->assert(', value->load for ' . $val->name(), $result, $target,
            test_base::TIMEOUT_LIMIT_DB_MULTI, $db_info);
        return $val;
    }

    function load_value_by_phr_grp(group $phr_grp): value
    {
        $msg = new user_message();
        $val = new value($this->env->usr1);
        $val->load_by_grp($phr_grp, $msg);
        return $val;
    }

    function add_value_by_phr_grp(group $phr_grp, float $target): value
    {
        $val = $this->load_value_by_phr_grp($phr_grp);
        if (!$val->is_saved()) {
            $val->set_grp($phr_grp);
            $val->set_number($target);
            $msg = new user_message($this->env->usr1);
            if (!$val->save($msg)) {
                log_err('add value by group failed due to: ' . $msg->get_last_message());
            }
        }

        return $val;
    }

    function test_value_by_phr_grp(group $phr_grp, float $target): value
    {
        $val = $this->add_value_by_phr_grp($phr_grp, $target);
        $result = $val->number();
        $this->env->assert(', value->load for ' . $val->name(), $result, $target);
        return $val;
    }

    function del_value_by_phr_grp(group $phr_grp): bool
    {
        $val = $this->load_value_by_phr_grp($phr_grp);
        $msg = new user_message($this->env->usr1);
        return $val->del($msg);
    }


    /*
     * source test creation
     */

    function load_source(string $src_name): source
    {
        $msg = new user_message();
        $src = new source($this->env->usr1);
        $src->load_by_name($src_name, $msg);
        return $src;
    }

    function add_source(string $src_name): source
    {
        $src = $this->load_source($src_name);
        if ($src->id() == 0) {
            $src->set_name($src_name);
            $msg = new user_message($this->env->usr1);
            if (!$src->save($msg)) {
                log_err('add source failed due to: ' . $msg->get_last_message());
            }
        }
        return $src;
    }

    function test_source(string $src_name): source
    {
        $src = $this->add_source($src_name);
        $this->env->assert('source', $src->name(), $src_name);
        return $src;
    }

    /**
     * @return array json message to test if adding a new word via the api works fine
     */
    function word_put_json(user_message $msg): array
    {
        global $db_con;
        $msg_api = new api_message();
        $pod_name = $msg_api->api_site_name($db_con);
        $t_wrd = new test_words($this->env);
        $wrd = $t_wrd->word_add_via_api();
        $body_array = $wrd->api_json_array(new api_type_list([]), $msg);
        return $msg_api->api_header_array($pod_name, word::class, $this->env->usr1, $body_array);
    }

    /**
     * @return array json message to test if updating of a word via the api works fine
     */
    function word_post_json(user_message $msg): array
    {
        global $db_con;
        $msg_api = new api_message();
        $pod_name = $msg_api->api_site_name($db_con);
        $t_wrd = new test_words($this->env);
        $wrd = $t_wrd->word_update_via_api();
        $body_array = $wrd->api_json_array(new api_type_list([]), $msg);
        return $msg_api->api_header_array($pod_name, word::class, $this->env->usr1, $body_array);
    }

    /**
     * @return array json message to test if adding a new source via the api works fine
     */
    function source_put_json(user_message $msg): array
    {
        global $sys;
        global $db_con;
        $msg_api = new api_message();
        $pod_name = $msg_api->api_site_name($db_con);
        $src = new source($this->env->usr1);
        $src->set_name(sources::SYSTEM_TEST_ADD_API);
        $src->description = sources::SYSTEM_TEST_ADD_API_COM;
        $src->url = sources::SYSTEM_TEST_ADD_API_URL;
        $src->doi = sources::TEST_DOI;
        $src->type_id = $sys->typ_lst->src_typ->id(source_types::PDF);
        $body_array = $src->api_json_array(new api_type_list([]), $msg);
        return $msg_api->api_header_array($pod_name, source::class, $this->env->usr1, $body_array);
    }

    /**
     * @return array json message to test if updating of a source via the api works fine
     */
    function source_post_json(user_message $msg): array
    {
        global $db_con;
        $msg_api = new api_message();
        $pod_name = $msg_api->api_site_name($db_con);
        $src = new source($this->env->usr1);
        $src->set_name(sources::SYSTEM_TEST_UPD_API);
        $src->description = sources::SYSTEM_TEST_UPD_API_COM;
        $body_array = $src->api_json_array(new api_type_list([]), $msg);
        return $msg_api->api_header_array($pod_name, source::class, $this->env->usr1, $body_array);
    }

    /**
     * @return array json message to test if adding a new reference via the api works fine
     */
    function reference_put_json(user_message $msg): array
    {
        global $db_con;
        global $sys;
        $t_wrd = new test_words($this->env);
        $msg_api = new api_message();
        $pod_name = $msg_api->api_site_name($db_con);
        $ref = new ref($this->env->usr1);
        $ref->set_phrase($t_wrd->word()->phrase());
        $ref->set_external_key(refs::SYSTEM_TEST_API_ADD_KEY);
        $ref->description = refs::SYSTEM_TEST_API_ADD_COM;
        $ref->url = refs::SYSTEM_TEST_API_ADD_URL;
        $ref->predicate_id = $sys->typ_lst->ref_typ->id(source_types::PDF);
        $body_array = $ref->api_json_array(new api_type_list([]), $msg);
        return $msg_api->api_header_array($pod_name, ref::class, $this->env->usr1, $body_array);
    }

    /*
     * view test creation
     */

    /**
     * load a view and if the test user is set for a specific user
     */
    function load_view(string $dsp_name, ?user $test_usr = null): view
    {
        $msg = new user_message();
        if ($test_usr == null) {
            $test_usr = $this->env->usr1;
        }

        $msk = new view($test_usr);
        $msk->load_by_name($dsp_name, $msg);
        return $msk;
    }

    function add_view(string $dsp_name, user $test_usr, user_message $msg): view
    {
        $msk = $this->load_view($dsp_name, $test_usr);
        if ($msk->id() == 0) {
            $msk->set_user($test_usr);
            $msk->set_name($dsp_name);
            $msk->save($msg);
            if (!$msg->is_ok()) {
                log_err('add view failed due to: ' . $msg->get_last_message());
            }
        }
        return $msk;
    }

    function test_view(string $dsp_name, user $test_usr, user_message $msg): view
    {
        $msk = $this->add_view($dsp_name, $test_usr, $msg);
        $this->env->assert('view', $msk->name(), $dsp_name, test_base::TIMEOUT_LIMIT_DB);
        return $msk;
    }

    function del_view(string $dsp_name, user $test_usr, user_message $msg): bool
    {
        $msk = $this->load_view($dsp_name, $test_usr);
        if ($msk->id() != 0) {
            $msk->del_links($msg);
            $msk->del($msg);
        }
        return $msg->is_ok();
    }


    /*
     * component test creation
     */

    function load_component(string $cmp_name, user_message $msg, ?user $test_usr = null): component
    {
        if ($test_usr == null) {
            $test_usr = $this->env->usr1;
        }

        $cmp = new component($test_usr);
        $cmp->load_by_name($cmp_name, $msg);
        return $cmp;
    }

    function add_component(string $cmp_name, user_message $msg, user $test_usr, string $type_code_id = ''): component
    {
        global $sys;

        $cmp = $this->load_component($cmp_name, $msg, $test_usr);
        if ($cmp->id() == 0 or $cmp->id() == Null) {
            $cmp->set_user($test_usr);
            $cmp->set_name($cmp_name);
            if ($type_code_id != '') {
                $cmp->type_id = $sys->typ_lst->cmp_typ->id($type_code_id);
            }
            if (!$cmp->save($msg)) {
                log_err('add component failed due to: ' . $msg->get_last_message());
            }
        }
        return $cmp;
    }

    function test_component(
        user_message $msg,
        string       $cmp_name,
        string       $type_code_id = ''
    ): component
    {
        $this->set_user($msg);

        $cmp = $this->add_component($cmp_name, $msg, $msg->usr, $type_code_id);
        $this->env->assert('view component', $cmp->name(), $cmp_name);
        return $cmp;
    }

    function test_component_lnk(
        string $dsp_name,
        string $cmp_name,
        int    $pos
    ): component_link
    {
        $msg = new user_message($this->env->usr1);
        $msk = $this->load_view($dsp_name);
        $cmp = $this->load_component($cmp_name, $msg);
        $lnk = new component_link($this->env->usr1);
        $lnk->reset(true);
        $lnk->set_view($msk);
        $lnk->set_component($cmp);
        $lnk->order_nbr = $pos;
        $lnk->save($msg);
        $result = $msg->get_last_message();
        $target = '';
        $this->env->assert('view component link', $result, $target);
        return $lnk;
    }

    function test_component_unlink(string $dsp_name, string $cmp_name): string
    {
        $msg = new user_message($this->env->usr1);
        $msk = $this->load_view($dsp_name);
        $cmp = $this->load_component($cmp_name, $msg);
        if ($msk->id() > 0 and $cmp->id() > 0) {
            $cmp->unlink($msk, $msg);
        }
        return $msg->get_last_message();
    }

    /**
     * remove the link of a term to a view that a test has created
     *
     * a term view is a fixed row class whose expected rows after a database reset are none
     * (see def::MAIN_CLASSES and the empty unit/term_view/list.csv), so every link that a test
     * writes is removed again; the link has no name, so the linked objects of the fixture name it
     *
     * @param user_message $msg to collect the messages of the delete
     * @param term_view $trm_msk the fixture of the link that should be removed
     * @return string the message of the delete or an empty text if there is no link
     */
    function test_term_view_unlink(user_message $msg, term_view $trm_msk): string
    {
        $result = '';
        $msk_id = $trm_msk->get_view()?->id() ?? 0;
        $trm_id = $trm_msk->term()?->id() ?? 0;
        if ($msk_id > 0 and $trm_id != 0) {
            $trm_msk_db = new term_view($this->env->usr1);
            $trm_msk_db->load_by_link_id($msk_id, $msg, 0, $trm_id);
            if ($trm_msk_db->id() > 0) {
                $trm_msk_db->del($msg);
                $result = $msg->get_last_message();
            }
        }
        return $result;
    }

    function test_formula_link(string $formula_name, string $word_name, bool $auto_create = true): string
    {
        $result = '';
        $msg = new user_message($this->env->usr1);

        $frm = new formula($this->env->usr1);
        $frm->load_by_name($formula_name, $msg);
        $wrd = new word($this->env->usr1);
        $wrd->load_by_name($word_name, $msg);
        if ($frm->id() > 0 and $wrd->id() <> 0) {
            $frm_lnk = new formula_link($this->env->usr1);
            $frm_lnk->load_by_link($frm, $wrd->phrase(), $msg);
            if ($frm_lnk->id() > 0) {
                $result = $frm_lnk->formula()->name() . ' is linked to ' . $frm_lnk->phrase()->name();
                $target = $formula_name . ' is linked to ' . $word_name;
                // creating and loading the formula link writes to the database, so a db timeout is used
                $this->env->assert('formula_link', $result, $target, $this->env::TIMEOUT_LIMIT_DB);
            } else {
                if ($auto_create) {
                    $frm_lnk->set_formula($frm);
                    $frm_lnk->set_phrase($wrd->phrase());
                    $frm_lnk->save($msg);
                    if (!$msg->is_ok()) {
                        log_err('add formula link failed due to: ' . $msg->get_last_message());
                    }
                }
            }
        }
        return $result;
    }

    /**
     * check if the database rows used for unit testing are created
     * and create any missing
     *
     * @param test_cleanup $t object with the user for testing and to collect the error messages
     * @return void maybe return true if all tests are successful
     * TODO Prio 2 use a user_message object with the given user as parameter
     */
    function create_unit_test_db_entries(test_cleanup $t): void
    {
        new view_link_write_tests()->create_base_view_links($t);
    }

    /**
     * create all database entries used for the read db unit tests
     * the created database rows can be accessed by the users
     * but are not expected to be changed and cannot be changed
     * all entries should be remove once the tests are done
     *
     * to if the test db entries for the unit tests are created
     * use the ... function
     * the db rows used for unit testing does not need to be removed after testing
     *
     * @param all_tests|a_selected_test $t the test object to collect the errors and calculate the execution times
     * @return void
     */
    function create_test_db_entries(all_tests|a_selected_test $t): void
    {
        new word_write_tests()->create_test_words($t);
        new triple_write_tests()->create_test_triples($t);
        new triple_write_tests()->create_base_times($t);
        new group_write_tests()->create_test_groups($t);
        new source_write_tests()->create_test_sources($t);
        new formula_write_tests()->create_test_formulas($t);
        new formula_link_write_tests()->create_test_formula_links($t);
        new view_write_tests()->create_test_views($t);
        new component_write_tests()->create_test_components($t);
        new component_link_write_tests()->create_test_component_links($t);
        new value_write_tests()->create_test_values($t);
        $t->remember_created_rows();
    }

    /**
     * check the api test files whose content still contains database ids that are not yet fixed
     * e.g. the component ids shift as soon as a component is added to a seed view and the change
     * log ids shift with every additional change written by the setup, so these files cannot be
     * pinned like the other api test files and have to be recreated after a database reset
     *
     * updates the files only if test_files::AUTO_UPDATE_TEST_FILES is true, so that a normal run
     * just reports the difference and the developer decides if the new content is expected
     *
     * @param test_cleanup $t the test object to collect the errors and calculate the execution times
     * @param user_message $msg with the user for whom the api message should be created
     * @return bool true if all checked files match the database
     */
    function update_files_with_not_yet_fixed_db_id(test_cleanup $t, user_message $msg): bool
    {
        // start the test section (ts)
        $ts = 'db read files with not yet fixed db id ';

        $t->subheader($ts . 'api');

        // the components of a view, because the component ids shift with each added seed component
        $result = $this->update_api_list_file(
            $t, component_list::class, views::WORD_ADD_DETAIL_ID, url_var::VIEW);

        // the phrases used as the to side of the "is a" triples (see api_tests), because the
        // word ids shift with each word added to a seed imported before them e.g. a config.yaml key
        $up_par = [url_var::DIRECTION => foaf_direction::UP->value];
        if (!$this->update_api_list_file($t, phrase_list::class, verbs::IS_ID, url_var::VERB, $up_par)) {
            $result = false;
        }

        // the changes of a word, because the change log ids shift with each additional setup change
        if (!$this->update_api_chg_list_file($t, word::class, word_names::MATH_ID)) {
            $result = false;
        }

        // the changes of a single word field
        if (!$this->update_api_chg_list_file(
            $t, word::class, word_names::MATH_ID, change_fields::FLD_WORD_NAME)) {
            $result = false;
        }

        return $result;
    }

    /**
     * check one api list file and update it if the auto update flag is set
     *
     * @param test_cleanup $t the test object to collect the errors and calculate the execution times
     * @param string $class the class of the list that should be checked e.g. component_list::class
     * @param array|string $ids the database ids of the db rows that should be used for testing
     * @param string $id_fld the field name for the object id e.g. view_id
     * @param array $url_par additional url vars of the request e.g. the direction of a verb selection
     * @return bool true if the file matches the database
     */
    private function update_api_list_file(
        test_cleanup $t,
        string       $class,
        array|string $ids,
        string       $id_fld,
        array        $url_par = []
    ): bool
    {
        $result = $t->assert_api_get_list($class, $ids, $id_fld, '', false, $url_par);

        // easy one click update of the expected result if the test_files::AUTO_UPDATE_TEST_FILES flag is true
        if (!$result and test_files::AUTO_UPDATE_TEST_FILES) {
            $lib = new library();
            $created = $t->assert_result_api_get_list($class, $ids, $id_fld, $url_par);
            if ($t->api_json_usable($created)) {
                // remove the volatile fields e.g. the change time before saving, so that the
                // stored file does not change with every database reset; the compare ignores
                // the volatile fields anyway (see test_api::json_remove_volatile)
                $created = $t->json_remove_volatile($created);
                $filepath = test_paths::RESOURCE . $t->assert_parameter_api_list_filepath($class, $id_fld);
                $t->update_path_file($filepath, $lib->json_for_dev($created));
            }
        }

        return $result;
    }

    /**
     * check one api change log file and update it if the auto update flag is set
     *
     * @param test_cleanup $t the test object to collect the errors and calculate the execution times
     * @param string $class the class of the object whose changes should be checked e.g. word::class
     * @param int|string $id the database id of the object whose changes should be checked
     * @param string $fld the field name to check the changes of one field only e.g. word_name
     * @return bool true if the file matches the database
     */
    private function update_api_chg_list_file(
        test_cleanup $t,
        string       $class,
        int|string   $id,
        string       $fld = ''
    ): bool
    {
        $result = $t->assert_api_chg_list($class, $id, $fld);

        // easy one click update of the expected result if the test_files::AUTO_UPDATE_TEST_FILES flag is true
        if (!$result and test_files::AUTO_UPDATE_TEST_FILES) {
            $lib = new library();
            $created = $t->assert_result_api_chg_list($class, $id, $fld);
            if ($t->api_json_usable($created)) {
                // remove the volatile fields e.g. the change time before saving, so that the
                // stored file does not change with every database reset; the compare ignores
                // the volatile fields anyway (see test_api::json_remove_volatile)
                $created = $t->json_remove_volatile($created);
                $filepath = test_paths::RESOURCE . $t->assert_parameter_api_chg_list_filepath($class, $id, $fld);
                $t->update_path_file($filepath, $lib->json_for_dev($created));
            }
        }

        return $result;
    }

    /**
     * reload the types from the database
     * and checks if it matches the expected user interface type list received from the api
     * file api/ui_config/ui_config.json
     * and check the backend type list test
     * file src/test/resources/api/type_lists/type_lists.json
     *
     * @param all_tests $t the test object to collect the errors and calculate the execution times
     * @param user_message $msg with the user for whom the api message should be created which can differ from the session user
     * @return bool true if everything is fine and if false a repeat is suggested
     */
    function type_list_check(test_cleanup $t, user_message $msg): bool
    {
        // start the test section (ts)
        $ts = 'db read types and system views ';

        $t->subheader($ts . 'api');

        $ui_cfg = new ui_config();
        $ui_cfg->reload($msg);
        $result = $t->assert_api($ui_cfg, '', [api_types::HEADER, api_types::INCL_COMPONENTS]);

        // easy one click update of the expected result if the test_files::AUTO_UPDATE_TEST_FILES flag is true
        if (!$result and test_files::AUTO_UPDATE_TEST_FILES) {
            $created = $t->assert_result_api_get($ui_cfg, $msg, [api_types::HEADER, api_types::INCL_COMPONENTS]);
            $filepath = test_paths::RESOURCE . $t->assert_parameter_api_list_filepath($ui_cfg::class);
            $this->type_file_update($t, $created, $filepath);
        }

        // the api answers from the types cache row, which the write tests may have filled while their test words
        // existed and which a delete of a word does not outdate, so it is removed to read the current database
        new db_cache(user::system())->del_types($msg);

        // check if the list of types matches the expected json file
        // called upfront also from the reset db run because this is used for the unit tests
        $result = $t->assert_api_get_list(type_lists::class);

        // easy one click update of the expected result if the test_files::AUTO_UPDATE_TEST_FILES flag is true
        if (!$result and test_files::AUTO_UPDATE_TEST_FILES) {
            $created = $t->assert_result_api_get_list(type_lists::class);
            $filepath = test_paths::RESOURCE . $t->assert_parameter_api_list_filepath(type_lists::class);
            $this->type_file_update($t, $created, $filepath);
        }

        return $result;
    }

    /**
     * write the expected type list of the api, but never with a test word, because the preload of the system
     * phrases (data_object::load_system_phrases) takes e.g. each measure word of the database, also a test word that
     * the run has not yet removed
     *
     * @param test_cleanup $t to report a test word in the system phrases
     * @param array|null $created the api message of the type lists as created by the backend
     * @param string $filepath the expected json file e.g. type_lists.json
     * @return void
     */
    private function type_file_update(test_cleanup $t, ?array $created, string $filepath): void
    {
        $lib = new library();
        if ($t->api_json_usable($created)) {
            $test_names = $this->system_phrase_test_names($created);
            $test_name = 'the system phrases of ' . basename($filepath) . ' have no test word';
            if ($t->assert($test_name, $test_names, [])) {
                // remove the volatile fields e.g. the message timestamp before saving, so that the
                // stored file does not change with every database reset; the compare ignores
                // the volatile fields anyway (see test_api::json_remove_volatile)
                $created = $t->json_remove_volatile($created);
                $t->update_path_file($filepath, $lib->json_for_dev($created));
            }
        }
    }

    /**
     * @param array $api_json the api message of the type lists with the system phrases in its body
     * @return array the names of the system phrases that are test rows e.g. "System Test Measure Word e.g. CHF"
     */
    function system_phrase_test_names(array $api_json): array
    {
        $phrases = $api_json[json_fields::BODY][json_fields::LIST_SYSTEM_PHRASES] ?? [];
        $names = array_map('strval', array_column($phrases, json_fields::NAME));
        return array_values(array_filter($names, fn(string $name) => $this->has_test_word_name([$name])));
    }

    /**
     * check that the fixed rows of the database match the expected csv resource files after a
     * database reset and remember the rows for the leftover check after the write tests
     *
     * @param user_message $msg to collect a problem of the database read
     * @return bool true if the rows of all classes match the resource files
     */
    function csv_recreate(user_message $msg): bool
    {
        // every class is checked, so that a difference of one class does not hide the next one
        $result = true;
        foreach ($this->fixed_row_files() as $class => $csv_file_path) {
            $csv_db = $this->csv_of_class($class, $msg);
            $this->rows_after_reset[$class] = $csv_db;
            if (!$this->csv_check_of_class($class, $csv_db, $csv_file_path, $msg)) {
                $result = false;
            }
        }
        // the pinned *_ID consts of the tests after the database and the list.csv files are filled
        if (!new test_pinned_ids()->check($this->env, $this->rows_after_reset)) {
            $result = false;
        }
        return $result;
    }

    /**
     * check an installed pod without a change of its database or of a file: the pinned ids and the id and the name
     * of each row with a code id are compared with the database, and the rows are kept, so that csv_leftover_check
     * can name each row that a test of the run has changed
     *
     * @param user_message $msg to collect a problem of the database read
     * @return bool true if the pinned ids and the rows with a code id match the database
     */
    function installation_check(user_message $msg): bool
    {
        $result = true;
        foreach ($this->fixed_row_files() as $class => $csv_file_path) {
            $csv_db = $this->csv_of_class($class, $msg);
            $this->rows_after_reset[$class] = $csv_db;
            if (!$this->code_id_check_of_class($class, $csv_db, $csv_file_path)) {
                $result = false;
            }
        }
        if (!new test_pinned_ids()->check_db($this->env, $this->rows_after_reset)) {
            $result = false;
        }
        return $result;
    }

    /**
     * check that the tests have removed every row they have added and have undone every change, by
     * comparing the fixed rows with the rows that csv_recreate has read before the write tests or
     * installation_check before the installation tests, so that a row left behind is reported with
     * its content e.g. the group that a test value has created
     *
     * @param user_message $msg to collect a problem of the database read
     * @param string $tests the tests since the read of the rows, which the message of a changed row names
     * @return bool true if no test has left a row behind or changed a fixed row
     */
    function csv_leftover_check(user_message $msg, string $tests = self::TESTS_WRITE): bool
    {
        $lib = new library();
        $result = true;
        foreach ($this->rows_after_reset as $class => $rows_before) {
            $rows_after = $this->csv_of_class($class, $msg);
            // without the header line, which a class without rows does not have
            $leftover = '';
            foreach (array_diff(array_slice($rows_after, 1), array_slice($rows_before, 1)) as $row) {
                $leftover .= 'left behind: ' . rtrim($row) . $this->row_changes($class, $row, $msg) . "\n";
            }
            foreach (array_diff(array_slice($rows_before, 1), array_slice($rows_after, 1)) as $row) {
                $leftover .= 'changed or removed: ' . rtrim($row) . $this->row_changes($class, $row, $msg) . "\n";
            }
            // shown only on failure, followed by the rows e.g. "... as they were: left behind: 13,::1,..."
            $test_name = 'the ' . $tests . ' have not left the ' . $lib->class_to_name($class) . 's as they were:';
            if (!$this->env->assert_empty($test_name, $leftover)) {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * the change log entries of a leftover row, so that the message names the user and the time
     * of each write and with that the test that has left the row behind
     *
     * @param string $class the class of the row e.g. group
     * @param string $row the csv line of the row starting with the id
     * @param user_message $msg to collect a problem of the database read
     * @return string the logged changes of the row or an empty text if the class has no change log
     */
    private function row_changes(string $class, string $row, user_message $msg): string
    {
        $lib = new library();
        $result = '';
        if (in_array($class, self::LOGGED_ROW_CLASSES)) {
            $chg_lst = new change_log_list();
            // a csv cell is a text, but the row id of the change log is a number
            $id = $lib->csv_line_to_array($row)[0];
            $chg_lst->load_by_obj_fld($class, $msg, is_numeric($id) ? (int)$id : $id, $this->env->usr1);
            foreach ($chg_lst->lst() as $chg) {
                $result .= ' logged: ' . $chg->dsp();
            }
        }
        return $result;
    }

    /**
     * @return array the classes with fixed rows and the resource file with the expected rows of each
     */
    private function fixed_row_files(): array
    {
        $lib = new library();
        $files = [];
        foreach (def::MAIN_CLASSES as $class) {
            $files[$class] = $lib->class_csv_file_path($class);
        }
        // the types of a class are fixed rows like the rows above, so a type added, removed or
        // renamed by a reset is reported the same way e.g. the component types
        foreach (def::MAIN_CLASS_TYPES as $class => $type_class) {
            $files[$type_class] = $lib->class_csv_file_path($class, test_files::FIXED_DB_TYPES_CSV);
        }
        // the tables and fields of the change log are fixed rows of a class of their own
        foreach (def::FIXED_ROW_CLASSES as $class) {
            $files[$class] = $lib->class_csv_file_path($class);
        }
        return $files;
    }

    /**
     * read the fixed rows of one class from the database as csv lines
     *
     * @param string $class the class whose rows are read e.g. component_type
     * @param user_message $msg to collect a problem of the database read
     * @return array the csv lines starting with the header line
     */
    private function csv_of_class(string $class, user_message $msg): array
    {
        global $db_con;
        $lib = new library();

        $csv_db = $db_con->csv_from_class($class, $msg);
        // never write a password hash to a test resource file, so the expected file
        // created from these rows contains the sensitive fields always empty
        if ($class == user::class) {
            $csv_db = $lib->csv_clear_col($csv_db, user_db::FLD_PASSWORD);
            $csv_db = $lib->csv_clear_col($csv_db, user_db::FLD_ACTIVATION_TIMEOUT);
            $csv_db = $lib->csv_clear_col($csv_db, user_db::FLD_USES_SANDBOX);
            // the last ip of a login depends on the requests before e.g. none after reset_db.php and ::1 after the api
            // tests of test.php, so only the fixed ip of the local admin is compared
            $csv_db = $lib->csv_clear_col($csv_db, user_db::FLD_IP_ADDR, SYSTEM_ADMIN_IP);
            // a guest user is created on demand by a call from localhost with the next free id,
            // so its id depends on the calls before e.g. 13 after reset_db.php and 14 after
            // test_part.php, and it is no fixed row
            $csv_db = $lib->csv_remove_rows($csv_db, user_db::FLD_NAME, users::TEST_GUEST_NAMES);
        }
        return $csv_db;
    }

    /**
     * compare the fixed rows of one class with the expected csv resource file and report a
     * difference like any other expected file as a failed test, because a wrong row is a test
     * issue and should not stop the tests that follow; if the auto update flag is set the
     * database content becomes the new expected file, which also creates the file of a class
     * that is checked for the first time
     *
     * @param string $class the class whose rows are checked e.g. component_type
     * @param array $csv_db the csv lines of the class as read from the database
     * @param string $csv_file_path the resource file with the expected rows
     * @param user_message $msg to collect a problem of the database read
     * @return bool true if the database rows match the resource file
     */
    private function csv_check_of_class(string $class, array $csv_db, string $csv_file_path, user_message $msg): bool
    {
        $lib = new library();
        $csv_text = implode('', $csv_db);
        $test_name = 'the ' . $lib->class_to_name($class) . 's of the database match ' . $csv_file_path;
        $exists = file_exists($csv_file_path);
        if ($exists) {
            // the auto update writes the rows of the database, so it never uses the translated rows
            if (!test_files::AUTO_UPDATE_TEST_FILES) {
                $sample_users = json_decode(file_get_contents(test_files::IMPORT_V002_SAMPLE_USERS), true);
                $csv_text = implode('', $this->csv_env_neutral(
                    $class, $csv_db,
                    $this->csv_of_class(user::class, $msg),
                    file($lib->class_csv_file_path(user::class)),
                    [ADMIN_USER, CO_ADMIN_USER, USER_NAME, CO_USER_NAME],
                    array_column($sample_users[json_fields::USERS], json_fields::NAME)));
            }
            $result = $this->env->assert_file($test_name, $csv_text, $csv_file_path, test_files::CSV);
        } else {
            // a class that is checked for the first time has no expected file yet, which is reported
            // without the rows; assert_file cannot be used here, because reading the missing file
            // would log a system error and stop the tests that follow
            $result = $this->env->assert_true($test_name . ' and the expected file exists', $exists);
            if (test_files::AUTO_UPDATE_TEST_FILES) {
                $this->env->update_path_file($csv_file_path, $csv_text);
            }
        }
        return $result;
    }

    /**
     * the rows of a class as a pod with the .env of the expected files has them: the ids of the users depend on the
     * number of the users of the .env, so an owner is compared by the user name, and the users of the .env and the ip
     * of the local admin are not compared
     *
     * @param string $class the class of the rows e.g. word
     * @param array $csv_db the csv lines of the class as read from the database, starting with the header line
     * @param array $usr_db the csv lines of the users as read from the database
     * @param array $usr_file the csv lines of the expected users
     * @param array $env_names the names of the users that this pod has created from its .env
     * @param array $sample_names the names of the users of the sample data, which each pod with the test data has
     * @return array the csv lines, where an owner that no expected user is has its name instead of the id
     */
    function csv_env_neutral(
        string $class,
        array  $csv_db,
        array  $usr_db,
        array  $usr_file,
        array  $env_names,
        array  $sample_names
    ): array
    {
        $lib = new library();
        $header = $lib->csv_line_to_array($csv_db[0] ?? '');
        $owner_pos = array_search(user_db::FLD_ID, $header);
        if ($owner_pos !== false) {
            $file_ids = $this->csv_user_col($usr_file, user_db::FLD_NAME, user_db::FLD_ID);
            $names = $this->csv_user_col($usr_db, user_db::FLD_ID, user_db::FLD_NAME);
            $rows = array_slice($csv_db, 1);
            if ($class == user::class) {
                $env_names = array_diff($env_names, $sample_names);
                $rows = array_filter($rows,
                    fn(string $row) => !in_array($lib->csv_line_to_array($row)[array_search(user_db::FLD_NAME, $header)], $env_names));
            }
            foreach ($rows as $pos => $row) {
                // only the ids before the owner are split, because a later text may contain the delimiter
                $cells = explode(library::CSV_DELIMITER, $row, $owner_pos + 2);
                $name = $names[$cells[$owner_pos]] ?? '';
                if ($name != '') {
                    $cells[$owner_pos] = $file_ids[$name] ?? $name;
                    $rows[$pos] = implode(library::CSV_DELIMITER, $cells);
                }
            }
            if ($class == user::class) {
                $rows = str_replace(library::CSV_DELIMITER . SYSTEM_ADMIN_IP . library::CSV_DELIMITER,
                    library::CSV_DELIMITER . SYSTEM_ADMIN_IP_FALLBACK . library::CSV_DELIMITER, $rows);
                // the expected users that are neither fixed nor of the sample data are from the .env of another pod
                $code_ids = $this->csv_user_col($usr_file, user_db::FLD_NAME, fields::FLD_CODE_ID);
                foreach (array_slice($usr_file, 1) as $row) {
                    $name = $lib->csv_line_to_array($row)[array_search(user_db::FLD_NAME, $header)];
                    if ($code_ids[$name] == '' and !in_array($name, $sample_names)) {
                        $rows[] = $row;
                    }
                }
                usort($rows, fn(string $row, string $next) => (int)$row <=> (int)$next);
            }
            $csv_db = [$csv_db[0], ...array_values($rows)];
        }
        return $csv_db;
    }

    /**
     * @param array $csv the csv lines of the users starting with the header line
     * @param string $key_col the name of the column that selects the user e.g. user_name
     * @param string $value_col the name of the column with the value e.g. user_id
     * @return array the value of each user by the key
     */
    function csv_user_col(array $csv, string $key_col, string $value_col): array
    {
        $lib = new library();
        $rows = array_map($lib->csv_line_to_array(...), $csv);
        $header = $rows[0] ?? [];
        return array_column(
            array_slice($rows, 1), array_search($value_col, $header), array_search($key_col, $header));
    }

    /**
     * compare the id and the name of each row with a code id with the expected csv resource file, but not the other
     * rows, because a user of an installed pod may have added e.g. a word, and not the other fields, because e.g.
     * the usage of a word changes with each use
     *
     * @param string $class the class whose rows are checked e.g. view
     * @param array $csv_db the csv lines of the class as read from the database
     * @param string $csv_file_path the resource file with the expected rows
     * @return bool true if each row with a code id has the id and the name of the resource file
     */
    private function code_id_check_of_class(string $class, array $csv_db, string $csv_file_path): bool
    {
        $lib = new library();
        $test_name = 'the ' . $lib->class_to_name($class) . 's with a code id match ' . $csv_file_path . ':';
        $exists = file_exists($csv_file_path);
        if ($exists) {
            $csv_file = file($csv_file_path);
            $diff = new test_pinned_ids()->code_id_diff($csv_file, $csv_db, $class);
            $result = $this->env->assert_empty($test_name, $diff);
        } else {
            // file() of a missing file gives false instead of the lines, which code_id_diff cannot compare
            $result = $this->env->assert_true($test_name . ' and the expected file exists', $exists);
        }
        return $result;
    }


    /*
     * internal
     */

    /**
     * if missing use the default test user
     *
     * @param user_message $msg the the user that should be used to perform the tests
     * @return void
     */
    function set_user(user_message $msg): void
    {
        if ($msg->usr == null) {
            $msg->usr = $this->env->usr1;
        }
    }

}